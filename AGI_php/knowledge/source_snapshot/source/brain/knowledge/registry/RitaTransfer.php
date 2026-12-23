<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaVersions.php';
require_once __DIR__ . '/../../infra/RitaSecrets.php';
require_once __DIR__ . '/../../infra/RitaErrors.php';

/**
 * Экспорт и импорт реестра Риты (этап 46 админ-панели): алгоритмы и настройки (rita_version) вместе с их
 * состояниями и зависимостями (rita_version_link) выгружаются одним версионированным JSON-файлом и
 * загружаются обратно с проверкой схемы и hash.
 *
 *   export()                    — файл { format, schemaVersion, exportedAt, counts, versions, links, hash }
 *   import({ document, mode?, policy? }, author)
 *                               — проверка (mode=validate) или загрузка (mode=apply);
 *                                 policy=skip (по умолчанию) не трогает уже существующие записи,
 *                                 policy=overwrite — явное решение перезаписать и более новые данные.
 *
 * Файл — только данные: PHP, обработчики и файлы не исполняются, в базу попадают метаданные реестра.
 * hash — sha256 канонического содержимого (schemaVersion, versions, links); он ловит испорченный или
 * обрезанный файл, но не является подписью. Импорт идёт одной транзакцией: при ошибке не остаётся половины.
 * Каждая вставка и перезапись пишется в rita_version_log с hash, источником, автором и импортом.
 */
final class RitaTransfer
{
    public const FORMAT = 'rita-registry/1';
    public const SCHEMA_VERSION = 1;
    public const SUPPORTED_SCHEMA = [1];
    public const MODES = ['validate', 'apply'];
    public const POLICIES = ['skip', 'overwrite'];
    public const MAX_RECORDS = 20000;

    private const ID_PATTERN = '/^[A-Za-z0-9_-]{6,60}$/';
    private const HASH_PATTERN = '/^[A-Fa-f0-9]{8,64}$/';
    private const NAME_PATTERN = '/^[A-Za-zА-Яа-яЁё0-9][A-Za-zА-Яа-яЁё0-9 ._\/-]{0,159}$/u';
    private const LABEL_PATTERN = '/^[A-Za-z0-9][A-Za-z0-9._+-]{0,39}$/';

    public function __construct(private PDO $pdo) {}

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function text(mixed $v, int $max): string { return mb_substr(trim((string)($v ?? '')), 0, $max); }
    private static function bad(string $msg, string $code = 'VALIDATION_ERROR', array $details = []): never
    {
        throw RitaErrors::problem($code, $msg, $details, 422);
    }

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    private function row(string $sql, array $args = []): ?array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r === false ? null : $r;
    }

    private function log(string $action, ?string $subject, array $detail, string $author): void
    {
        $this->pdo->prepare('INSERT INTO rita_version_log (id, at, action, subject, detail, author) VALUES (:id, :at, :a, :s, :d, :u)')
            ->execute(['id' => self::id('vlog'), 'at' => gmdate('c'), 'a' => $action,
                's' => $subject !== null ? mb_substr($subject, 0, 60) : null,
                'd' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'u' => $author]);
    }

    private static function versionRecord(array $r): array
    {
        return [
            'id' => (string)$r['id'], 'kind' => (string)$r['kind'], 'name' => (string)$r['name'],
            'label' => (string)$r['label'], 'state' => (string)$r['state'], 'hash' => (string)$r['hash'],
            'source' => (string)$r['source'], 'author' => (string)$r['author'],
            'at' => (string)$r['at'], 'updatedAt' => (string)($r['updatedAt'] ?? $r['updated_at'] ?? $r['at']),
        ];
    }

    private static function linkRecord(array $r): array
    {
        return [
            'id' => (string)$r['id'], 'from' => (string)($r['from'] ?? $r['from_id'] ?? ''),
            'to' => (string)($r['to'] ?? $r['to_id'] ?? ''),
            'kind' => (string)$r['kind'], 'critical' => (bool)$r['critical'], 'state' => (string)$r['state'],
            'note' => $r['note'] === null || $r['note'] === '' ? null : (string)$r['note'],
            'author' => (string)$r['author'], 'at' => (string)$r['at'],
        ];
    }

    private static function sortById(array $rows): array
    {
        usort($rows, static fn(array $a, array $b): int => strcmp((string)$a['id'], (string)$b['id']));
        return $rows;
    }

    /** Каноническое содержимое файла: только схема и записи, без времени выгрузки и счётчиков. */
    private static function payload(int $schema, array $versions, array $links): array
    {
        return [
            'schemaVersion' => $schema,
            'versions' => self::sortById($versions),
            'links' => self::sortById($links),
        ];
    }

    private static function digest(int $schema, array $versions, array $links): string
    {
        return hash('sha256', (string)json_encode(self::payload($schema, $versions, $links),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /** Выгрузка реестра: версии алгоритмов и настроек, связи-зависимости и их состояния. Только чтение. */
    public function export(): array
    {
        // Секреты и абсолютные пути маскируются до расчёта hash: в файл наружу они не попадают, а hash по-прежнему
        // считается от того, что реально выгружено, поэтому импорт и повторная выгрузка сходятся.
        $versions = RitaSecrets::mask(self::sortById(array_map([self::class, 'versionRecord'],
            $this->all('SELECT * FROM rita_version ORDER BY id'))));
        $links = RitaSecrets::mask(self::sortById(array_map([self::class, 'linkRecord'],
            $this->all('SELECT * FROM rita_version_link ORDER BY id'))));
        return [
            'format' => self::FORMAT,
            'schemaVersion' => self::SCHEMA_VERSION,
            'exportedAt' => gmdate('c'),
            'source' => 'registry',
            'counts' => ['versions' => count($versions), 'links' => count($links)],
            'versions' => $versions,
            'links' => $links,
            'hash' => self::digest(self::SCHEMA_VERSION, $versions, $links),
        ];
    }

    private static function isList(array $a): bool
    {
        $i = 0;
        foreach ($a as $k => $_) { if ($k !== $i) return false; $i++; }
        return true;
    }

    private static function decodeDocument(mixed $raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (!is_array($decoded)) self::bad('Файл реестра повреждён: это не JSON-объект.', 'EXPORT_CORRUPTED');
            $raw = $decoded;
        }
        if (!is_array($raw) || ($raw !== [] && self::isList($raw))) {
            self::bad('Файл реестра повреждён: ожидается JSON-объект { format, schemaVersion, versions, links, hash }.', 'EXPORT_CORRUPTED');
        }
        return $raw;
    }

    /** @return array{versions: array, links: array, issues: array, hash: string, schema: int} */
    private function parse(array $doc): array
    {
        $format = self::text($doc['format'] ?? '', 60);
        if ($format !== self::FORMAT) self::bad('Не файл реестра: format должен быть ' . self::FORMAT . '.', 'EXPORT_CORRUPTED');

        $schemaRaw = $doc['schemaVersion'] ?? null;
        if (!is_int($schemaRaw) && !(is_string($schemaRaw) && ctype_digit($schemaRaw))) {
            self::bad('Файл реестра повреждён: не указана версия схемы.', 'EXPORT_CORRUPTED');
        }
        $schema = (int)$schemaRaw;
        if (!in_array($schema, self::SUPPORTED_SCHEMA, true)) {
            self::bad('Несовместимая версия схемы реестра: ' . $schema . '. Поддерживаются: ' . implode(', ', self::SUPPORTED_SCHEMA) . '.',
                'SCHEMA_UNSUPPORTED', ['received' => $schema, 'supported' => self::SUPPORTED_SCHEMA]);
        }

        $versionsRaw = $doc['versions'] ?? null;
        $linksRaw = $doc['links'] ?? null;
        if (!is_array($versionsRaw) || !self::isList($versionsRaw) || !is_array($linksRaw) || !self::isList($linksRaw)) {
            self::bad('Файл реестра повреждён: versions и links должны быть списками.', 'EXPORT_CORRUPTED');
        }
        if (count($versionsRaw) > self::MAX_RECORDS || count($linksRaw) > self::MAX_RECORDS) {
            self::bad('Файл реестра слишком большой: не более ' . self::MAX_RECORDS . ' записей каждого вида.');
        }

        $issues = [];
        $versions = [];
        $seenVersions = [];
        foreach ($versionsRaw as $i => $raw) {
            $v = $this->parseVersion($i, $raw, $issues);
            if ($v === null) continue;
            if (isset($seenVersions[$v['id']])) { $issues[] = ['list' => 'versions', 'index' => $i, 'code' => 'DUPLICATE_ID', 'message' => 'Повтор ' . $v['id'] . '.']; continue; }
            $seenVersions[$v['id']] = true;
            $versions[] = $v;
        }
        $links = [];
        $seenLinks = [];
        $seenTriples = [];
        foreach ($linksRaw as $i => $raw) {
            $l = $this->parseLink($i, $raw, $issues);
            if ($l === null) continue;
            if (isset($seenLinks[$l['id']])) { $issues[] = ['list' => 'links', 'index' => $i, 'code' => 'DUPLICATE_ID', 'message' => 'Повтор ' . $l['id'] . '.']; continue; }
            $seenLinks[$l['id']] = true;
            if (!isset($seenVersions[$l['from']])) {
                $issues[] = ['list' => 'links', 'index' => $i, 'code' => 'LINK_SOURCE_MISSING', 'message' => 'В файле нет версии from ' . $l['from'] . '.'];
                continue;
            }
            $triple = $l['from'] . ':' . $l['to'] . ':' . $l['kind'];
            if (isset($seenTriples[$triple])) { $issues[] = ['list' => 'links', 'index' => $i, 'code' => 'DUPLICATE_LINK', 'message' => 'Повтор связи ' . $triple . '.']; continue; }
            $seenTriples[$triple] = true;
            $links[] = $l;
        }
        if ($issues !== []) {
            self::bad('Файл реестра не прошёл проверку записей: ' . count($issues) . ' ошибок. Ничего не изменено.',
                'EXPORT_INVALID', ['issues' => $issues]);
        }

        $hash = self::text($doc['hash'] ?? '', 64);
        if (!preg_match('/^[a-f0-9]{64}$/', $hash)) {
            self::bad('Файл реестра повреждён: hash должен быть sha256 из 64 шестнадцатеричных знаков.', 'EXPORT_CORRUPTED');
        }
        $actual = self::digest($schema, $versions, $links);
        if (!hash_equals($actual, $hash)) {
            self::bad('Файл реестра повреждён: hash не совпадает с содержимым. Импорт отменён.',
                'HASH_MISMATCH', ['expected' => $hash, 'actual' => $actual]);
        }
        return ['versions' => $versions, 'links' => $links, 'issues' => [], 'hash' => $actual, 'schema' => $schema];
    }

    private function parseVersion(int $i, mixed $raw, array &$issues): ?array
    {
        if (!is_array($raw) || ($raw !== [] && self::isList($raw))) {
            $issues[] = ['list' => 'versions', 'index' => $i, 'code' => 'ITEM_INVALID', 'message' => 'Запись должна быть объектом.'];
            return null;
        }
        $id = self::text($raw['id'] ?? '', 60);
        $kind = self::text($raw['kind'] ?? '', 16);
        $name = self::text($raw['name'] ?? '', 160);
        $label = self::text($raw['label'] ?? '', 40);
        $state = self::text($raw['state'] ?? '', 16);
        $hash = self::text($raw['hash'] ?? '', 64);
        $source = self::text($raw['source'] ?? '', 300);
        $author = self::text($raw['author'] ?? '', 160);
        $at = self::text($raw['at'] ?? '', 40);
        $updatedAt = self::text($raw['updatedAt'] ?? '', 40);
        $problem = null;
        if (!preg_match(self::ID_PATTERN, $id)) $problem = 'id: идентификатор вида ver-…';
        elseif (!in_array($kind, RitaVersions::KINDS, true)) $problem = 'kind: algorithm | setting';
        elseif (!preg_match(self::NAME_PATTERN, $name)) $problem = 'name: имя алгоритма или настройки';
        elseif (!preg_match(self::LABEL_PATTERN, $label)) $problem = 'label: версия вида 1.4.0';
        elseif (!in_array($state, RitaVersions::STATES, true)) $problem = 'state: draft | active | retired';
        elseif (!preg_match(self::HASH_PATTERN, $hash)) $problem = 'hash: 8–64 шестнадцатеричных знака';
        elseif ($source === '') $problem = 'source: откуда запись';
        elseif ($author === '') $problem = 'author: автор записи';
        elseif ($at === '' || $updatedAt === '') $problem = 'at и updatedAt: время записи';
        if ($problem !== null) {
            $issues[] = ['list' => 'versions', 'index' => $i, 'code' => 'ITEM_INVALID', 'message' => $problem, 'id' => $id !== '' ? $id : null];
            return null;
        }
        return self::versionRecord(['id' => $id, 'kind' => $kind, 'name' => $name, 'label' => $label, 'state' => $state,
            'hash' => $hash, 'source' => $source, 'author' => $author, 'at' => $at, 'updatedAt' => $updatedAt]);
    }

    private function parseLink(int $i, mixed $raw, array &$issues): ?array
    {
        if (!is_array($raw) || ($raw !== [] && self::isList($raw))) {
            $issues[] = ['list' => 'links', 'index' => $i, 'code' => 'ITEM_INVALID', 'message' => 'Запись должна быть объектом.'];
            return null;
        }
        $id = self::text($raw['id'] ?? '', 60);
        $from = self::text($raw['from'] ?? '', 60);
        $to = self::text($raw['to'] ?? '', 60);
        $kind = self::text($raw['kind'] ?? '', 16);
        $state = self::text($raw['state'] ?? '', 16);
        $note = $raw['note'] ?? null;
        $author = self::text($raw['author'] ?? '', 160);
        $at = self::text($raw['at'] ?? '', 40);
        $criticalRaw = $raw['critical'] ?? null;
        $problem = null;
        if (!preg_match(self::ID_PATTERN, $id)) $problem = 'id: идентификатор вида lnk-…';
        elseif (!preg_match(self::ID_PATTERN, $from) || !preg_match(self::ID_PATTERN, $to)) $problem = 'from и to: идентификаторы версий';
        elseif (!in_array($kind, RitaVersions::LINK_KINDS, true)) $problem = 'kind: depends | uses | extends';
        elseif (!in_array($state, ['open', 'closed'], true)) $problem = 'state: open | closed';
        elseif (!is_bool($criticalRaw) && !in_array($criticalRaw, [0, 1, '0', '1'], true)) $problem = 'critical: true | false';
        elseif ($note !== null && !is_string($note)) $problem = 'note: строка или null';
        elseif (mb_strlen((string)($note ?? '')) > 400) $problem = 'note: не длиннее 400 знаков';
        elseif ($author === '') $problem = 'author: автор связи';
        elseif ($at === '') $problem = 'at: время связи';
        if ($problem !== null) {
            $issues[] = ['list' => 'links', 'index' => $i, 'code' => 'ITEM_INVALID', 'message' => $problem, 'id' => $id !== '' ? $id : null];
            return null;
        }
        return self::linkRecord(['id' => $id, 'from' => $from, 'to' => $to, 'kind' => $kind,
            'critical' => (bool)$criticalRaw, 'state' => $state, 'note' => $note, 'author' => $author, 'at' => $at]);
    }

    private static function emptyChanges(): array
    {
        return ['inserted' => [], 'overwritten' => [], 'overwrittenNewer' => [], 'skipped' => [], 'missingTargets' => []];
    }

    /**
     * Существующая запись новее выгруженной. Секунды мало: правка в ту же секунду, что и выгрузка, отличается
     * содержимым (hash, состояние связи), и молча считать её «такой же» нельзя — иначе отчёт скажет «новее: 0»,
     * хотя банк уже ушёл вперёд. Поведение policy=skip при этом не меняется: существующая запись всё равно
     * сохраняется, уточняется только признак newer и счётчик newerKept.
     */
    private static function newerThan(?string $existingAt, ?string $incomingAt, bool $different): bool
    {
        $e = strtotime((string)$existingAt);
        $i = strtotime((string)$incomingAt);
        if ($e === false || $i === false) return (string)$existingAt > (string)$incomingAt;
        if ($e !== $i) return $e > $i;
        return $different;
    }

    private static function add(&$changes, string $bucket, array $item): void { $changes[$bucket][] = $item; }

    /**
     * Импорт файла реестра. mode=validate только проверяет и показывает план; mode=apply пишет одной транзакцией.
     * policy=skip (по умолчанию) сохраняет любые уже существующие записи; overwrite — явное решение перезаписать,
     * в том числе более новые, и такие случаи отдельно видны в отчёте.
     */
    public function import(array $in, string $author): array
    {
        $mode = self::text($in['mode'] ?? 'validate', 16);
        if (!in_array($mode, self::MODES, true)) self::bad('mode: validate | apply');
        $policy = self::text($in['policy'] ?? 'skip', 16);
        if (!in_array($policy, self::POLICIES, true)) self::bad('policy: skip | overwrite');
        $doc = self::decodeDocument(array_key_exists('document', $in) ? $in['document'] : $in);
        $parsed = $this->parse($doc);

        $importId = self::id('imp');
        $versions = $this->planVersions($parsed['versions'], $policy);
        $links = $this->planLinks($parsed['links'], $policy, $parsed['versions']);
        $report = $this->report($mode, $policy, $importId, $parsed, $versions, $links, false);

        if ($mode === 'validate') return $report;

        $own = !$this->pdo->inTransaction();
        if ($own) $this->pdo->beginTransaction();
        else $this->pdo->exec('SAVEPOINT rita_import');
        try {
            $this->applyVersions($versions, $parsed['versions'], $importId, $policy, $author);
            $this->applyLinks($links, $parsed['links'], $importId, $policy, $author);
            $report = $this->report($mode, $policy, $importId, $parsed, $versions, $links, true);
            $this->log('import', $importId, [
                'schemaVersion' => $parsed['schema'], 'policy' => $policy, 'hash' => $parsed['hash'],
                'counts' => $report['counts'],
            ], $author);
            if ($own) $this->pdo->commit();
            else $this->pdo->exec('RELEASE SAVEPOINT rita_import');
        } catch (Throwable $e) {
            if ($own) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            } else {
                $this->pdo->exec('ROLLBACK TO SAVEPOINT rita_import');
                $this->pdo->exec('RELEASE SAVEPOINT rita_import');
            }
            throw $e;
        }
        return $report;
    }

    /** План по версиям: вставить новую, сохранить существующую или (явно) перезаписать. */
    private function planVersions(array $incoming, string $policy): array
    {
        $plan = [];
        foreach ($incoming as $v) {
            $existing = $this->row('SELECT * FROM rita_version WHERE id = :id', ['id' => $v['id']]);
            $item = ['id' => $v['id'], 'incoming' => $v, 'existing' => $existing, 'action' => 'insert',
                'reason' => null, 'newer' => false];
            if ($existing !== null) {
                $item['newer'] = self::newerThan((string)$existing['updated_at'], (string)$v['updatedAt'],
                    (string)$existing['hash'] !== (string)$v['hash']);
                if ($policy === 'overwrite') {
                    $item['action'] = 'overwrite';
                } else {
                    $item['action'] = 'skip';
                    $item['reason'] = $item['newer'] ? 'existing-newer' : 'exists';
                }
            } else {
                $key = $this->row('SELECT id FROM rita_version WHERE kind = :k AND name = :n AND label = :l',
                    ['k' => $v['kind'], 'n' => $v['name'], 'l' => $v['label']]);
                if ($key !== null) {
                    $item['action'] = 'skip';
                    $item['reason'] = 'duplicate-name';
                    $item['duplicateOf'] = $key['id'];
                }
            }
            $plan[] = $item;
        }
        return $plan;
    }

    /** План по связям: повтор id или той же связи (from,to,kind) не создаётся второй раз. */
    private function planLinks(array $incoming, string $policy, array $versions): array
    {
        $present = [];
        foreach ($this->all('SELECT id FROM rita_version') as $row) $present[(string)$row['id']] = true;
        foreach ($versions as $v) $present[$v['id']] = true;
        $plan = [];
        foreach ($incoming as $l) {
            $existing = $this->row('SELECT * FROM rita_version_link WHERE id = :id', ['id' => $l['id']]);
            $item = ['id' => $l['id'], 'incoming' => $l, 'existing' => $existing, 'action' => 'insert',
                'reason' => null, 'newer' => false, 'missingTarget' => !isset($present[$l['to']])];
            if ($existing !== null) {
                $different = (string)$existing['kind'] !== (string)$l['kind']
                    || (int)(bool)$existing['critical'] !== (int)(bool)$l['critical']
                    || (string)$existing['state'] !== (string)$l['state']
                    || (string)($existing['note'] ?? '') !== (string)($l['note'] ?? '');
                $item['newer'] = self::newerThan((string)$existing['at'], (string)$l['at'], $different);
                if ($policy === 'overwrite') {
                    $item['action'] = 'overwrite';
                } else {
                    $item['action'] = 'skip';
                    $item['reason'] = $item['newer'] ? 'existing-newer' : 'exists';
                }
            } else {
                $triple = $this->row('SELECT id FROM rita_version_link WHERE from_id = :f AND to_id = :t AND kind = :k',
                    ['f' => $l['from'], 't' => $l['to'], 'k' => $l['kind']]);
                if ($triple !== null) {
                    $item['action'] = 'skip';
                    $item['reason'] = 'duplicate-link';
                    $item['duplicateOf'] = $triple['id'];
                }
            }
            $plan[] = $item;
        }
        return $plan;
    }

    private static function changesOf(array $plan): array
    {
        $changes = self::emptyChanges();
        foreach ($plan as $item) {
            if ($item['action'] === 'insert') self::add($changes, 'inserted', ['id' => $item['id']]);
            elseif ($item['action'] === 'overwrite') {
                self::add($changes, 'overwritten', ['id' => $item['id']]);
                if ($item['newer']) self::add($changes, 'overwrittenNewer', ['id' => $item['id']]);
            } else self::add($changes, 'skipped', ['id' => $item['id'], 'reason' => $item['reason']] + (isset($item['duplicateOf']) ? ['duplicateOf' => $item['duplicateOf']] : []));
            if ($item['action'] === 'insert' && !empty($item['missingTarget'])) self::add($changes, 'missingTargets', ['link' => $item['id'], 'to' => $item['incoming']['to']]);
        }
        return $changes;
    }

    private function report(string $mode, string $policy, string $importId, array $parsed, array $versionPlan, array $linkPlan, bool $applied): array
    {
        $versions = self::changesOf($versionPlan);
        $links = self::changesOf($linkPlan);
        $counts = [
            'versions' => count($parsed['versions']), 'links' => count($parsed['links']),
            'inserted' => count($versions['inserted']) + count($links['inserted']),
            'overwritten' => count($versions['overwritten']) + count($links['overwritten']),
            'overwrittenNewer' => count($versions['overwrittenNewer']) + count($links['overwrittenNewer']),
            'skipped' => count($versions['skipped']) + count($links['skipped']),
            'newerKept' => count(array_filter(array_merge($versions['skipped'], $links['skipped']),
                static fn(array $s): bool => $s['reason'] === 'existing-newer')),
            'missingTargets' => count($links['missingTargets']),
        ];
        return [
            'format' => 'rita-registry-import/1',
            'mode' => $mode,
            'policy' => $policy,
            'readOnly' => $mode === 'validate',
            'valid' => true,
            'applied' => $applied,
            'schemaVersion' => $parsed['schema'],
            'importId' => $mode === 'apply' ? $importId : null,
            'integrity' => ['status' => 'ok', 'hash' => $parsed['hash']],
            'counts' => $counts,
            'versions' => $versions,
            'links' => $links,
        ];
    }

    private function applyVersions(array $plan, array $incoming, string $importId, string $policy, string $author): void
    {
        $byId = [];
        foreach ($incoming as $v) $byId[$v['id']] = $v;
        $sql = 'INSERT INTO rita_version (id, kind, name, label, state, hash, source, author, at, updated_at)
            VALUES (:id, :kind, :name, :label, :state, :hash, :source, :author, :at, :updated_at)';
        $upd = 'UPDATE rita_version SET kind = :kind, name = :name, label = :label, state = :state, hash = :hash,
            source = :source, author = :author, at = :at, updated_at = :updated_at WHERE id = :id';
        foreach ($plan as $item) {
            if ($item['action'] === 'skip') continue;
            $v = $byId[$item['id']];
            $args = ['id' => $v['id'], 'kind' => $v['kind'], 'name' => $v['name'], 'label' => $v['label'],
                'state' => $v['state'], 'hash' => $v['hash'], 'source' => $v['source'], 'author' => $v['author'],
                'at' => $v['at'], 'updated_at' => $v['updatedAt']];
            $this->pdo->prepare($item['action'] === 'insert' ? $sql : $upd)->execute($args);
            $from = $item['existing'] === null ? null
                : ['state' => $item['existing']['state'], 'hash' => $item['existing']['hash']];
            $this->log('import', $v['id'], [
                'importId' => $importId, 'action' => $item['action'], 'from' => $from,
                'to' => ['state' => $v['state'], 'hash' => $v['hash']], 'source' => $v['source'],
                'policy' => $policy, 'newerExisting' => $item['newer'],
            ], $author);
        }
    }

    private function applyLinks(array $plan, array $incoming, string $importId, string $policy, string $author): void
    {
        $byId = [];
        foreach ($incoming as $l) $byId[$l['id']] = $l;
        $sql = 'INSERT INTO rita_version_link (id, from_id, to_id, kind, critical, state, note, author, at)
            VALUES (:id, :from_id, :to_id, :kind, :critical, :state, :note, :author, :at)';
        $upd = 'UPDATE rita_version_link SET from_id = :from_id, to_id = :to_id, kind = :kind, critical = :critical,
            state = :state, note = :note, author = :author, at = :at WHERE id = :id';
        foreach ($plan as $item) {
            if ($item['action'] === 'skip') continue;
            $l = $byId[$item['id']];
            $args = ['id' => $l['id'], 'from_id' => $l['from'], 'to_id' => $l['to'], 'kind' => $l['kind'],
                'critical' => $l['critical'] ? 1 : 0, 'state' => $l['state'], 'note' => $l['note'],
                'author' => $l['author'], 'at' => $l['at']];
            $this->pdo->prepare($item['action'] === 'insert' ? $sql : $upd)->execute($args);
            $from = $item['existing'] === null ? null
                : ['state' => $item['existing']['state'], 'critical' => (bool)$item['existing']['critical']];
            $this->log('import-link', $l['from'], [
                'importId' => $importId, 'link' => $l['id'], 'action' => $item['action'], 'from' => $from,
                'to' => ['state' => $l['state'], 'critical' => $l['critical']], 'source' => 'registry-import',
                'policy' => $policy, 'newerExisting' => $item['newer'],
            ], $author);
        }
    }
}
