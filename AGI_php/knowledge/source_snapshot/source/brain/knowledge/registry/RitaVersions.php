<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaSecrets.php';
require_once __DIR__ . '/../../infra/RitaErrors.php';

/**
 * Реестр версий и связей Риты (этап 42 админ-панели): какие алгоритмы, настройки и зависимости затрагивает
 * изменение или откат конкретной версии. Ответ строится только по таблицам реестра (rita_version,
 * rita_version_link), без догадок по именам и без исполнения кода из базы.
 *
 *   listVersions()            — версии { kind: algorithm | setting, name, label, state } страницами (limit/offset)
 *   create()                  — новая версия: hash, источник, автор и запись в журнал
 *   listLinks()               — связи «зависит от» с признаком критичности и состоянием, страницами
 *   link()                    — связь from → to; to может отсутствовать (тогда это незакрытая зависимость)
 *   updateLink()              — закрыть или открыть связь (после сверки зависимого)
 *   impact()                  — влияние версии: зависимые алгоритмы и настройки по цепочке, прямые зависимости,
 *                               отсутствующие узлы и причины, запрещающие изменение; обход ограничен по числу
 *                               узлов, времени и глубине, показ зависимых — страницами (limit/offset)
 *   change()                  — активация, откат или отзыв версии; при незакрытой критичной зависимости — 409,
 *                               при устаревшем expectedHash / If-Match — 409 VERSION_CONFLICT без записи
 *
 * Изменение состояния всегда пишет hash, источник, автора и строку в rita_version_log. Активацией считается
 * только состояние active, выставленное этим серверным путём; тело запроса не задаёт автора.
 * Конкурентная работа: перед изменением администратор подтверждает hash показанной ему версии (expectedHash или
 * If-Match). UPDATE идёт с условием WHERE hash = подтверждённый, поэтому при одновременной правке второй запрос
 * получает 409 и ничего не перезаписывает — чужая работа остаётся.
 *
 * Большой граф: обход идёт по индексам (to_id/from_id) запросами уровнями, а не загрузкой всех таблиц в память.
 * Есть предел числа узлов (MAX_NODES), времени (MAX_SECONDS) и глубины (MAX_DEPTH). Если предел числа узлов или
 * времени достигнут раньше, чем обойдён весь граф, ответ помечается truncated, а изменение запрещается: неполный
 * анализ не может разрешить правку. Показ зависимых, зависимостей, missing и blocking — страницами; общие
 * количества считаются по всему пройденному графу.
 */
final class RitaVersions
{
    public const KINDS = ['algorithm', 'setting'];
    public const STATES = ['draft', 'active', 'retired'];
    public const LINK_KINDS = ['depends', 'uses', 'extends'];

    private const MAX_DEPTH = 32;
    /** Предел узлов цепочки влияния: дальше ответ считается неполным и правка запрещается. */
    private const MAX_NODES = 5000;
    /** Предел времени обхода, секунды: медленный большой граф не должен подвешивать запрос. */
    private const MAX_SECONDS = 5.0;
    /** Пределы страниц: версии — 1000, связи — 2000, показ влияния — 200 по умолчанию и 2000 максимум. */
    private const MAX_VERSIONS_PAGE = 1000;
    private const MAX_LINKS_PAGE = 2000;
    private const IMPACT_PAGE = 200;
    private const MAX_IMPACT_PAGE = 2000;
    /** Пределы служебных списков влияния (зависимости, missing, blocking) — чтобы ответ не разрастался. */
    private const MAX_IMPACT_LIST = 500;

    public function __construct(private PDO $pdo) {}

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function text(mixed $v, int $max): string { return mb_substr(trim((string)($v ?? '')), 0, $max); }
    private static function bad(string $msg): never { throw RitaErrors::problem('VALIDATION_ERROR', $msg); }

    /**
     * Hash версии, которую администратор видел перед правкой: из тела (expectedHash), из заголовка If-Match
     * (weak-тег W/ и кавычки допускаются) или null, если подтверждения нет.
     */
    private static function expectedHash(array $in, ?string $ifMatch): ?string
    {
        $raw = null;
        if (isset($in['expectedHash']) && is_scalar($in['expectedHash']) && (string)$in['expectedHash'] !== '') $raw = (string)$in['expectedHash'];
        elseif (isset($in['expected_hash']) && is_scalar($in['expected_hash']) && (string)$in['expected_hash'] !== '') $raw = (string)$in['expected_hash'];
        elseif ($ifMatch !== null && trim($ifMatch) !== '') $raw = $ifMatch;
        if ($raw === null) return null;
        $raw = trim($raw);
        if (str_starts_with($raw, 'W/')) $raw = substr($raw, 2);
        $raw = trim($raw, '"');
        if ($raw === '' || $raw === '*') return null;
        if (!preg_match('/^[A-Fa-f0-9]{8,64}$/', $raw)) {
            self::bad('expectedHash / If-Match: 8–64 шестнадцатеричных знака hash показанной версии');
        }
        return strtolower($raw);
    }

    /** Конфликт одновременной правки: ничего не записано, отдаём актуальную версию для повтора. */
    private static function conflict(array $current, string $expected): never
    {
        throw RitaErrors::problem('VERSION_CONFLICT',
            'Версию уже изменил другой администратор. Твоё изменение не применено, чужая работа сохранена — открой актуальную версию и повтори.',
            ['expectedHash' => $expected, 'currentHash' => $current['hash'], 'current' => self::view($current)]);
    }

    private function one(string $sql, array $args = []): ?array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r === false ? null : $r;
    }

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    private function scalar(string $sql, array $args = []): int
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return (int)$s->fetchColumn();
    }

    /** Части IN (...) не длиннее лимита параметров SQLite; значения всегда идут параметрами. */
    private static function chunks(array $ids, int $size = 400): array
    {
        return array_chunk(array_values(array_unique(array_map('strval', $ids))), $size);
    }

    private static function placeholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }

    /**
     * Связи, входящие в указанные узлы (to_id), сгруппированные по цели и в устойчивом порядке at, id.
     * Индекс rita_version_link(to_id, at, id) делает это чтением по ключу, а не сканом всей таблицы.
     */
    private function incoming(array $ids): array
    {
        $out = [];
        foreach (self::chunks($ids) as $chunk) {
            $s = $this->pdo->prepare('SELECT id, from_id, to_id, kind, critical, state FROM rita_version_link WHERE to_id IN (' . self::placeholders($chunk) . ') ORDER BY at, id');
            $s->execute($chunk);
            foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $r) $out[(string)$r['to_id']][] = $r;
        }
        return $out;
    }

    /** Версии по идентификаторам — только нужные узлы, без чтения всей таблицы. */
    private function versionsById(array $ids): array
    {
        $out = [];
        foreach (self::chunks($ids) as $chunk) {
            foreach ($this->all('SELECT * FROM rita_version WHERE id IN (' . self::placeholders($chunk) . ')', $chunk) as $r) {
                $out[(string)$r['id']] = $r;
            }
        }
        return $out;
    }

    private function log(string $action, ?string $subject, array $detail, string $author): void
    {
        $this->pdo->prepare('INSERT INTO rita_version_log (id, at, action, subject, detail, author) VALUES (:id, :at, :a, :s, :d, :u)')
            ->execute(['id' => self::id('vlog'), 'at' => gmdate('c'), 'a' => $action,
                's' => $subject !== null ? mb_substr($subject, 0, 60) : null,
                'd' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'u' => $author]);
    }

    private static function view(array $r): array
    {
        return RitaSecrets::mask([
            'id' => $r['id'], 'kind' => $r['kind'], 'name' => $r['name'], 'label' => $r['label'],
            'state' => $r['state'], 'hash' => $r['hash'], 'source' => $r['source'], 'author' => $r['author'],
            'at' => $r['at'], 'updatedAt' => $r['updated_at'],
        ]);
    }

    private static function linkView(array $r): array
    {
        return RitaSecrets::mask([
            'id' => $r['id'], 'from' => $r['from_id'], 'to' => $r['to_id'], 'kind' => $r['kind'],
            'critical' => (bool)$r['critical'], 'state' => $r['state'], 'note' => $r['note'],
            'author' => $r['author'], 'at' => $r['at'],
        ]);
    }

    public function listVersions(?string $kind = null, ?string $state = null, int $limit = 200, int $offset = 0): array
    {
        $limit = max(1, min(self::MAX_VERSIONS_PAGE, $limit));
        $offset = max(0, $offset);
        $where = []; $args = [];
        if ($kind !== null && $kind !== '') {
            if (!in_array($kind, self::KINDS, true)) self::bad('kind: algorithm | setting');
            $where[] = 'kind = :kind'; $args['kind'] = $kind;
        }
        if ($state !== null && $state !== '') {
            if (!in_array($state, self::STATES, true)) self::bad('state: draft | active | retired');
            $where[] = 'state = :state'; $args['state'] = $state;
        }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = $this->scalar('SELECT COUNT(*) FROM rita_version' . $whereSql, $args);
        $rows = $this->all('SELECT * FROM rita_version' . $whereSql . " ORDER BY at DESC, id LIMIT {$limit} OFFSET {$offset}", $args);
        return ['format' => 'rita-versions/1', 'versions' => array_map([self::class, 'view'], $rows),
            'total' => $total, 'count' => count($rows), 'limit' => $limit, 'offset' => $offset];
    }

    /** Новая версия { kind, name, label, state?, hash?, source }. hash по умолчанию — от содержимого записи. */
    public function create(array $in, string $author): array
    {
        $kind = self::text($in['kind'] ?? '', 16);
        if (!in_array($kind, self::KINDS, true)) self::bad('kind: algorithm | setting');
        $name = self::text($in['name'] ?? '', 160);
        if (!preg_match('/^[A-Za-zА-Яа-яЁё0-9][A-Za-zА-Яа-яЁё0-9 ._\/-]{0,159}$/u', $name)) self::bad('name: буквы, цифры, точка, дефис, подчёркивание или косая черта');
        $label = self::text($in['label'] ?? '', 40);
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,39}$/', $label)) self::bad('label: версия вида 1.4.0');
        $state = isset($in['state']) && $in['state'] !== '' ? self::text($in['state'], 16) : 'draft';
        if (!in_array($state, self::STATES, true)) self::bad('state: draft | active | retired');
        $source = self::text($in['source'] ?? '', 300);
        if ($source === '') self::bad('source: откуда версия (файл, коммит, правило)');
        $hash = self::text($in['hash'] ?? '', 64);
        if ($hash !== '' && !preg_match('/^[A-Fa-f0-9]{8,64}$/', $hash)) self::bad('hash: 8–64 шестнадцатеричных знака');
        if ($hash === '') $hash = hash('sha256', implode(':', [$kind, $name, $label, $source]));
        if ($this->one('SELECT id FROM rita_version WHERE kind = :k AND name = :n AND label = :l', ['k' => $kind, 'n' => $name, 'l' => $label]) !== null) {
            throw RitaErrors::problem('VERSION_EXISTS', 'Такая версия уже есть в реестре.');
        }
        $at = gmdate('c');
        $id = self::id('ver');
        $row = ['id' => $id, 'kind' => $kind, 'name' => $name, 'label' => $label, 'state' => $state, 'hash' => $hash,
            'source' => $source, 'author' => $author, 'at' => $at, 'updated_at' => $at];
        $this->pdo->prepare('INSERT INTO rita_version (id, kind, name, label, state, hash, source, author, at, updated_at)
            VALUES (:id, :kind, :name, :label, :state, :hash, :source, :author, :at, :updated_at)')->execute($row);
        $this->log('create', $id, ['kind' => $kind, 'name' => $name, 'label' => $label, 'state' => $state, 'hash' => $hash, 'source' => $source], $author);
        return ['ok' => true, 'version' => self::view($row)];
    }

    public function listLinks(?string $from = null, ?string $to = null, int $limit = 500, int $offset = 0): array
    {
        $limit = max(1, min(self::MAX_LINKS_PAGE, $limit));
        $offset = max(0, $offset);
        $where = []; $args = [];
        if ($from !== null && $from !== '') { $where[] = 'from_id = :f'; $args['f'] = self::text($from, 60); }
        if ($to !== null && $to !== '') { $where[] = 'to_id = :t'; $args['t'] = self::text($to, 60); }
        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = $this->scalar('SELECT COUNT(*) FROM rita_version_link' . $whereSql, $args);
        $rows = $this->all('SELECT * FROM rita_version_link' . $whereSql . " ORDER BY at DESC, id LIMIT {$limit} OFFSET {$offset}", $args);
        return ['format' => 'rita-version-links/1', 'links' => array_map([self::class, 'linkView'], $rows),
            'total' => $total, 'count' => count($rows), 'limit' => $limit, 'offset' => $offset];
    }

    /**
     * Связь { from, to, kind?, critical?, state?, note? }. from обязана быть в реестре; to может отсутствовать —
     * это честная незакрытая зависимость, которую impact покажет как missing, а изменение заблокирует.
     */
    public function link(array $in, string $author): array
    {
        $from = self::text($in['from'] ?? '', 60);
        $to = self::text($in['to'] ?? '', 60);
        if ($from === '' || $to === '') self::bad('from и to: идентификаторы версий');
        if ($from === $to) self::bad('Версия не может зависеть от себя.');
        if ($this->one('SELECT id FROM rita_version WHERE id = :id', ['id' => $from]) === null) {
            throw RitaErrors::problem('NOT_FOUND', 'Версии from нет в реестре.');
        }
        $kind = isset($in['kind']) && $in['kind'] !== '' ? self::text($in['kind'], 16) : 'depends';
        if (!in_array($kind, self::LINK_KINDS, true)) self::bad('kind: depends | uses | extends');
        $critical = !empty($in['critical']);
        $state = isset($in['state']) && $in['state'] !== '' ? self::text($in['state'], 16) : 'open';
        if (!in_array($state, ['open', 'closed'], true)) self::bad('state: open | closed');
        $note = self::text($in['note'] ?? '', 400);
        if ($this->one('SELECT id FROM rita_version_link WHERE from_id = :f AND to_id = :t AND kind = :k', ['f' => $from, 't' => $to, 'k' => $kind]) !== null) {
            throw RitaErrors::problem('LINK_EXISTS', 'Такая связь уже есть в реестре.');
        }
        $id = self::id('lnk');
        $row = ['id' => $id, 'from_id' => $from, 'to_id' => $to, 'kind' => $kind, 'critical' => $critical ? 1 : 0,
            'state' => $state, 'note' => $note !== '' ? $note : null, 'author' => $author, 'at' => gmdate('c')];
        $this->pdo->prepare('INSERT INTO rita_version_link (id, from_id, to_id, kind, critical, state, note, author, at)
            VALUES (:id, :from_id, :to_id, :kind, :critical, :state, :note, :author, :at)')->execute($row);
        $this->log('link', $from, ['to' => $to, 'kind' => $kind, 'critical' => $critical, 'state' => $state,
            'hash' => hash('sha256', implode(':', [$from, $to, $kind, $critical ? '1' : '0', $state]))], $author);
        return ['ok' => true, 'link' => self::linkView($row)];
    }

    /** Закрыть или снова открыть связь: { state: open | closed, note? }. */
    public function updateLink(string $id, array $in, string $author): array
    {
        $row = $this->one('SELECT * FROM rita_version_link WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такой связи нет.');
        $state = self::text($in['state'] ?? '', 16);
        if (!in_array($state, ['open', 'closed'], true)) self::bad('state: open | closed');
        $note = array_key_exists('note', $in) ? self::text($in['note'], 400) : $row['note'];
        $this->pdo->prepare('UPDATE rita_version_link SET state = :s, note = :n WHERE id = :id')
            ->execute(['s' => $state, 'n' => $note !== '' ? $note : null, 'id' => $id]);
        $this->log('link-state', $row['from_id'], ['link' => $id, 'to' => $row['to_id'], 'from' => $row['state'], 'to_state' => $state,
            'hash' => hash('sha256', implode(':', [$id, $row['state'], $state, gmdate('c')]))], $author);
        $row['state'] = $state; $row['note'] = $note !== '' ? $note : null;
        return ['ok' => true, 'link' => self::linkView($row)];
    }

    /** Журнал версии: создание, связи и изменения состояния с hash, источником и автором. */
    public function history(string $id, int $limit = 100): array
    {
        if ($this->one('SELECT id FROM rita_version WHERE id = :id', ['id' => $id]) === null) {
            throw RitaErrors::problem('NOT_FOUND', 'Такой версии нет в реестре.');
        }
        $limit = max(1, min(500, $limit));
        $rows = $this->all("SELECT at, action, subject, detail, author FROM rita_version_log WHERE subject = :id ORDER BY at DESC, id DESC LIMIT {$limit}", ['id' => $id]);
        return RitaSecrets::mask(['format' => 'rita-version-log/1', 'log' => array_map(static function (array $r): array {
            $r['detail'] = $r['detail'] !== null && str_starts_with((string)$r['detail'], '{') ? json_decode((string)$r['detail'], true) : $r['detail'];
            return $r;
        }, $rows)]);
    }

    /**
     * Влияние версии по реестру связей: прямые зависимости, цепочка зависимых (алгоритмы и настройки отдельно),
     * отсутствующие узлы и блокировки изменения. Только чтение.
     */
    public function impact(string $id, array $opts = []): array
    {
        $started = microtime(true);
        $target = $this->one('SELECT * FROM rita_version WHERE id = :id', ['id' => $id]);
        if ($target === null) throw RitaErrors::problem('NOT_FOUND', 'Такой версии нет в реестре.');
        $limit = max(1, min(self::MAX_IMPACT_PAGE, (int)($opts['limit'] ?? self::IMPACT_PAGE)));
        $offset = max(0, (int)($opts['offset'] ?? 0));
        $maxDepth = max(1, min(self::MAX_DEPTH, (int)($opts['depth'] ?? self::MAX_DEPTH)));

        // Цепочка зависимых: обход уровнями по обратным связям (to → from), без повторов и зацикливания.
        // Каждый уровень — запрос по индексу to_id; вся таблица связей и версий в память не читается.
        $reached = []; // id => ['depth', 'path', 'via']
        $seen = [$id => true];
        $pathOf = [$id => [$id]];
        $frontier = [$id];
        $depth = 0;
        $truncated = false;
        while ($frontier && $depth < $maxDepth) {
            if (microtime(true) - $started > self::MAX_SECONDS) { $truncated = true; break; }
            $incoming = $this->incoming($frontier);
            $next = [];
            foreach ($frontier as $to) {
                foreach ($incoming[$to] ?? [] as $l) {
                    $from = (string)$l['from_id'];
                    if (isset($seen[$from])) continue;
                    if (count($reached) >= self::MAX_NODES) { $truncated = true; break 3; }
                    $seen[$from] = true;
                    $path = [...$pathOf[$to], $from];
                    $pathOf[$from] = $path;
                    $reached[$from] = [
                        'depth' => $depth + 1, 'path' => $path,
                        'via' => ['link' => $l['id'], 'kind' => $l['kind'], 'critical' => (bool)$l['critical'], 'state' => $l['state']],
                    ];
                    $next[] = $from;
                }
            }
            $frontier = $next;
            $depth++;
        }

        $outgoing = $this->all('SELECT * FROM rita_version_link WHERE from_id = :id ORDER BY at, id', ['id' => $id]);

        // Блокировки считаются по всему пройденному графу, а не по показанной странице: ограничение показа не может
        // разрешить правку. Незакрытые критичные связи, ведущие в затронутую цепочку, — по индексу to_id.
        $blockRows = [];
        foreach (self::chunks(array_keys($seen)) as $chunk) {
            $s = $this->pdo->prepare('SELECT * FROM rita_version_link WHERE critical = 1 AND state <> \'closed\' AND to_id IN (' . self::placeholders($chunk) . ') ORDER BY at, id');
            $s->execute($chunk);
            foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $r) $blockRows[] = $r;
        }
        if (microtime(true) - $started > self::MAX_SECONDS) $truncated = true;

        // Только нужные версии: цель, пройденные зависимые, цели прямых зависимостей и участники блокировок.
        $need = array_keys($seen);
        foreach ($outgoing as $l) $need[] = (string)$l['to_id'];
        foreach ($blockRows as $l) { $need[] = (string)$l['from_id']; $need[] = (string)$l['to_id']; }
        $byId = $this->versionsById($need);

        $dependents = [];
        foreach ($reached as $next => $r) {
            $v = $byId[$next] ?? null;
            $dependents[] = [
                'id' => $next,
                'kind' => $v['kind'] ?? null,
                'name' => $v['name'] ?? null,
                'label' => $v['label'] ?? null,
                'state' => $v['state'] ?? null,
                'missing' => $v === null,
                'depth' => $r['depth'],
                'path' => $r['path'],
                'via' => $r['via'],
            ];
        }
        // Устойчивый порядок: глубина, вид, имя и id как последнее различие при одинаковых именах.
        usort($dependents, static fn(array $a, array $b): int => [$a['depth'], $a['kind'] ?? '', $a['name'] ?? '', $a['id']] <=> [$b['depth'], $b['kind'] ?? '', $b['name'] ?? '', $b['id']]);
        $algorithms = array_values(array_filter($dependents, static fn(array $d): bool => $d['kind'] === 'algorithm'));
        $settings = array_values(array_filter($dependents, static fn(array $d): bool => $d['kind'] === 'setting'));

        $dependencies = [];
        $missing = [];
        foreach ($outgoing as $l) {
            $v = $byId[$l['to_id']] ?? null;
            $dependencies[] = [
                'link' => $l['id'], 'to' => $l['to_id'], 'kind' => $l['kind'], 'critical' => (bool)$l['critical'],
                'state' => $l['state'], 'missing' => $v === null,
                'name' => $v['name'] ?? null, 'label' => $v['label'] ?? null, 'versionKind' => $v['kind'] ?? null,
                'versionState' => $v['state'] ?? null,
            ];
            if ($v === null) $missing[] = ['from' => $id, 'to' => $l['to_id'], 'link' => $l['id'], 'critical' => (bool)$l['critical'], 'reason' => 'missing'];
        }

        // Блокировки: критичная незакрытая связь в затронутой цепочке; своя критичная зависимость отсутствует,
        // отозвана или ещё не закрыта.
        $blocking = [];
        foreach ($blockRows as $l) {
            $blocking[] = [
                'reason' => 'critical-dependency-open', 'link' => $l['id'], 'from' => $l['from_id'],
                'to' => $l['to_id'], 'critical' => true, 'state' => $l['state'],
                'fromName' => $byId[$l['from_id']]['name'] ?? null, 'toName' => $byId[$l['to_id']]['name'] ?? null,
            ];
        }
        foreach ($outgoing as $l) {
            if (!$l['critical']) continue;
            $v = $byId[$l['to_id']] ?? null;
            if ($v === null) {
                $blocking[] = ['reason' => 'missing-critical-dependency', 'link' => $l['id'], 'from' => $id, 'to' => $l['to_id'], 'critical' => true, 'state' => $l['state']];
            } elseif ($l['state'] !== 'closed') {
                $blocking[] = ['reason' => 'critical-dependency-open', 'link' => $l['id'], 'from' => $id, 'to' => $l['to_id'],
                    'critical' => true, 'state' => $l['state'], 'toName' => $v['name']];
            }
            if ($v !== null && $v['state'] !== 'active') {
                $blocking[] = ['reason' => 'critical-dependency-inactive', 'link' => $l['id'], 'from' => $id, 'to' => $l['to_id'],
                    'critical' => true, 'state' => $l['state'], 'toName' => $v['name'], 'toState' => $v['state']];
            }
        }
        $unique = [];
        foreach ($blocking as $b) $unique[$b['reason'] . ':' . $b['link']] = $b;
        $blocking = array_values($unique);
        // Неполный обход (предел узлов или времени) не может разрешить изменение: невидимая часть графа может
        // содержать критичную открытую связь.
        if ($truncated) {
            $blocking[] = ['reason' => 'analysis-truncated', 'link' => null, 'from' => $id, 'to' => null,
                'critical' => false, 'state' => null, 'nodes' => self::MAX_NODES, 'seconds' => self::MAX_SECONDS];
        }

        $dependentsTotal = count($dependents);
        $algorithmsTotal = count($algorithms);
        $settingsTotal = count($settings);
        $dependenciesTotal = count($dependencies);
        $missingTotal = count($missing);
        $blockingTotal = count($blocking);

        // Показ — страницами и с пределом служебных списков; общие количества остаются по всему пройденному графу.
        $page = array_slice($dependents, $offset, $limit);
        $shownAlgorithms = array_values(array_filter($page, static fn(array $d): bool => $d['kind'] === 'algorithm'));
        $shownSettings = array_values(array_filter($page, static fn(array $d): bool => $d['kind'] === 'setting'));

        return RitaSecrets::mask([
            'format' => 'rita-version-impact/1',
            'source' => 'registry',
            'readOnly' => true,
            'version' => self::view($target),
            'algorithms' => $shownAlgorithms,
            'settings' => $shownSettings,
            'dependents' => $page,
            'dependencies' => array_slice($dependencies, 0, self::MAX_IMPACT_LIST),
            'missing' => array_slice($missing, 0, self::MAX_IMPACT_LIST),
            'blocking' => array_slice($blocking, 0, self::MAX_IMPACT_LIST),
            'canChange' => $blocking === [],
            'truncated' => $truncated,
            'analysisComplete' => !$truncated,
            'limit' => $limit, 'offset' => $offset, 'depth' => $maxDepth,
            'counts' => [
                'dependents' => $dependentsTotal, 'algorithms' => $algorithmsTotal, 'settings' => $settingsTotal,
                'dependencies' => $dependenciesTotal, 'missing' => $missingTotal, 'blocking' => $blockingTotal,
            ],
            'returned' => [
                'dependents' => count($page), 'algorithms' => count($shownAlgorithms), 'settings' => count($shownSettings),
                'dependencies' => min($dependenciesTotal, self::MAX_IMPACT_LIST),
                'missing' => min($missingTotal, self::MAX_IMPACT_LIST),
                'blocking' => min($blockingTotal, self::MAX_IMPACT_LIST),
            ],
        ]);
    }

    /**
     * Изменить состояние версии: { action: activate | retire | rollback, dryRun?, expectedHash? }.
     * activate → active, retire → retired, rollback → draft. При незакрытой критичной зависимости — 409
     * с готовым анализом влияния в details. dryRun возвращает анализ, ничего не меняя.
     *
     * Для настоящего изменения нужен expectedHash (или заголовок If-Match) — hash версии, которую администратор
     * видел. Он сравнивается с текущим и входит в UPDATE ... WHERE hash = :prev, поэтому две одновременные правки
     * одной версии дают один успех и один 409 VERSION_CONFLICT. Второй запрос ничего не пишет и получает
     * details.current — актуальную версию для показа и повтора.
     */
    public function change(string $id, array $in, string $author, ?string $ifMatch = null): array
    {
        $target = $this->one('SELECT * FROM rita_version WHERE id = :id', ['id' => $id]);
        if ($target === null) throw RitaErrors::problem('NOT_FOUND', 'Такой версии нет в реестре.');
        $action = self::text($in['action'] ?? '', 16);
        if (!in_array($action, ['activate', 'retire', 'rollback'], true)) self::bad('action: activate | retire | rollback');
        $next = ['activate' => 'active', 'retire' => 'retired', 'rollback' => 'draft'][$action];
        $expected = self::expectedHash($in, $ifMatch);
        if (!empty($in['dryRun'])) {
            $impact = $this->impact($id);
            $stale = $expected !== null && !hash_equals(strtolower((string)$target['hash']), $expected);
            return ['ok' => true, 'applied' => false, 'runtimeApplied' => false, 'scope' => 'registry', 'canChange' => $impact['canChange'] && !$stale,
                'conflict' => $stale, 'expectedHash' => $expected, 'version' => self::view($target), 'impact' => $impact];
        }
        if ($expected === null) {
            self::bad('expectedHash: укажите hash показанной версии (он же заголовок If-Match), чтобы не потерять чужую правку');
        }
        if (!hash_equals(strtolower((string)$target['hash']), $expected)) self::conflict($target, $expected);
        $impact = $this->impact($id);
        if (!$impact['canChange']) {
            $tooLarge = (bool)array_filter($impact['blocking'], static fn(array $b): bool => ($b['reason'] ?? '') === 'analysis-truncated');
            throw RitaErrors::problem('VERSION_IMPACT_BLOCKED',
                $tooLarge
                    ? 'Версию нельзя изменить: граф влияния слишком велик, анализ неполон — сначала уменьши цепочку зависимостей.'
                    : 'Версию нельзя изменить: незакрытая критичная зависимость.',
                ['impact' => $impact]);
        }
        $at = gmdate('c');
        $hash = hash('sha256', implode(':', [$target['hash'], $action, $next, $at]));
        // Условие по hash делает проверку и запись атомарными: между чтением и UPDATE версию мог изменить другой
        // администратор — тогда строка не обновится и мы честно отдаём конфликт.
        $update = $this->pdo->prepare('UPDATE rita_version SET state = :s, hash = :h, author = :a, updated_at = :at WHERE id = :id AND hash = :prev');
        $update->execute(['s' => $next, 'h' => $hash, 'a' => $author, 'at' => $at, 'id' => $id, 'prev' => $target['hash']]);
        if ($update->rowCount() !== 1) {
            $current = $this->one('SELECT * FROM rita_version WHERE id = :id', ['id' => $id]);
            if ($current === null) throw RitaErrors::problem('NOT_FOUND', 'Такой версии нет в реестре.');
            self::conflict($current, $target['hash']);
        }
        $this->log('change', $id, ['action' => $action, 'from' => $target['state'], 'to' => $next, 'hash' => $hash,
            'source' => $target['source'], 'previousHash' => $target['hash'], 'expectedHash' => $expected], $author);
        $row = $this->one('SELECT * FROM rita_version WHERE id = :id', ['id' => $id]);
        return RitaSecrets::mask(['ok' => true, 'applied' => true, 'runtimeApplied' => false, 'scope' => 'registry', 'canChange' => true, 'previousHash' => $target['hash'],
            'version' => self::view($row), 'impact' => $impact]);
    }
}
