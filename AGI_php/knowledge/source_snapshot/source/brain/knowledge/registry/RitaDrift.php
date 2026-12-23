<?php
declare(strict_types=1);

require_once __DIR__ . '/../../api/RitaHandlers.php';
require_once __DIR__ . '/../../infra/RitaSecrets.php';
require_once __DIR__ . '/../../infra/RitaErrors.php';

/**
 * Обнаружение расхождений (drift) доверенных артефактов Риты (этап 43 админ-панели).
 *
 * Manifest — зафиксированное доверие к файлу: kind (artifact | handler), name, version, файл относительно корня,
 * sha256 содержимого, состояние (draft | active | retired), источник, автор и время. Проверка сравнивает запись
 * с настоящим файлом и (для handler) с живой инвентаризацией публичных методов:
 *
 *   register()    — зафиксировать manifest; активным он становится только при совпадении hash с файлом;
 *   report()      — состояние активных доверенных артефактов: ok | drift, причины и фактические hash;
 *   scan()        — сверка записей выбранного состояния без записи (для плановой проверки целостности);
 *   one()         — один manifest с проверкой;
 *   activate()    — сделать manifest активным; при drift — 409 без изменения состояния;
 *   rebaseline()  — явно принять текущий файл как новую версию (hash, версия, источник, автор в журнале);
 *   retire()      — отозвать доверие;
 *   history()     — журнал manifest.
 *
 * Файл из записи не исполняется: читается только hash. Путь обязан быть относительным, без «..» и вне
 * разрешённых каталогов; символьная ссылка за пределы корня отвергается. Имя класса-обработчика берётся только из
 * доверенного списка RitaHandlers::CLASSES.
 */
final class RitaDrift
{
    public const KINDS = ['artifact', 'handler'];
    public const STATES = ['draft', 'active', 'retired'];

    /** Каталоги, содержимое которых можно объявлять доверенным. Остальное (секреты, данные, чужие файлы) — нельзя. */
    private const ALLOWED = ['Rita/brain/', 'rita/', 'Rita/js/', 'scripts/', 'tests/fixtures/'];

    public function __construct(private PDO $pdo, private string $root) {}

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function text(mixed $v, int $max): string { return mb_substr(trim((string)($v ?? '')), 0, $max); }
    private static function bad(string $msg): never { throw RitaErrors::problem('VALIDATION_ERROR', $msg); }

    private function row(string $sql, array $args = []): ?array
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

    private function log(string $action, string $subject, array $detail, string $author): void
    {
        $this->pdo->prepare('INSERT INTO rita_manifest_log (id, at, action, subject, detail, author) VALUES (:id, :at, :a, :s, :d, :u)')
            ->execute(['id' => self::id('mlog'), 'at' => gmdate('c'), 'a' => $action, 's' => mb_substr($subject, 0, 60),
                'd' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'u' => $author]);
    }

    /** Путь относительно корня: без абсолютных путей, «..», нулевых байт и чужих каталогов. */
    private function normalize(string $file): string
    {
        $file = trim($file);
        if ($file === '' || str_contains($file, "\0")) self::bad('file: путь относительно корня репозитория');
        $file = str_replace('\\', '/', $file);
        if (str_starts_with($file, '/') || preg_match('#^[A-Za-z]:#', $file)) self::bad('file: только относительный путь');
        $parts = [];
        foreach (explode('/', $file) as $part) {
            if ($part === '' || $part === '.') continue;
            if ($part === '..') self::bad('file: «..» в пути запрещены');
            $parts[] = $part;
        }
        $norm = implode('/', $parts);
        if ($norm === '') self::bad('file: пустой путь');
        $allowed = false;
        foreach (self::ALLOWED as $prefix) if (str_starts_with($norm, $prefix)) { $allowed = true; break; }
        if (!$allowed) self::bad('file: доверенными можно объявлять только Rita/brain, rita, Rita/js, scripts и tests/fixtures');
        $full = $this->root . '/' . $norm;
        if (is_file($full)) {
            $real = realpath($full);
            $base = rtrim((string)realpath($this->root), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
            if ($real === false || !str_starts_with($real, $base)) self::bad('file: путь выходит за корень репозитория');
        }
        return $norm;
    }

    /** Живой файл: существует ли, читается ли и какой у него sha256. */
    private function actual(string $norm): array
    {
        $full = $this->root . '/' . $norm;
        if (!is_file($full)) return ['file' => $norm, 'exists' => false, 'readable' => false, 'hash' => null];
        $hash = is_readable($full) ? hash_file('sha256', $full) : false;
        return ['file' => $norm, 'exists' => true, 'readable' => $hash !== false, 'hash' => $hash === false ? null : $hash];
    }

    /** Обработчик из manifest есть среди публичных методов доверенных классов (живая инвентаризация). */
    private static function handlerExists(string $name): bool
    {
        if (!preg_match('/^([A-Za-z_][A-Za-z0-9_]*)::([A-Za-z_][A-Za-z0-9_]*)$/', $name, $m)) return false;
        if (!in_array($m[1], RitaHandlers::CLASSES, true)) return false;
        foreach (RitaHandlers::inventory()['classes'] as $class) {
            if ($class['class'] !== $m[1]) continue;
            foreach ($class['methods'] as $method) if ($method['name'] === $m[2]) return true;
        }
        return false;
    }

    private static function view(array $r): array
    {
        return [
            'id' => $r['id'], 'kind' => $r['kind'], 'name' => $r['name'], 'version' => $r['version'],
            'file' => $r['file'], 'hash' => $r['hash'], 'state' => $r['state'], 'source' => $r['source'],
            'author' => $r['author'], 'at' => $r['at'], 'updatedAt' => $r['updated_at'],
        ];
    }

    /** Сверка manifest с настоящим файлом и (для handler) с живой инвентаризацией. */
    private function analyze(array $row): array
    {
        $reasons = [];
        $actual = null;
        try {
            $norm = $this->normalize($row['file']);
            $actual = $this->actual($norm);
            if (!$actual['exists']) $reasons[] = ['code' => 'file-missing', 'file' => $norm];
            elseif (!$actual['readable'] || $actual['hash'] === null) $reasons[] = ['code' => 'file-unreadable', 'file' => $norm];
            elseif (!hash_equals($row['hash'], $actual['hash'])) {
                $reasons[] = ['code' => 'hash-mismatch', 'file' => $norm, 'recordedHash' => $row['hash'], 'actualHash' => $actual['hash']];
            }
        } catch (MirProblem) {
            $reasons[] = ['code' => 'file-invalid', 'file' => $row['file']];
        }
        if ($row['kind'] === 'handler' && !self::handlerExists((string)$row['name'])) {
            $reasons[] = ['code' => 'handler-missing', 'handler' => $row['name']];
        }
        $ok = $reasons === [];
        return RitaSecrets::mask([
            'id' => $row['id'], 'kind' => $row['kind'], 'name' => $row['name'], 'version' => $row['version'],
            'file' => $row['file'], 'hash' => $row['hash'], 'state' => $row['state'], 'source' => $row['source'],
            'author' => $row['author'], 'at' => $row['at'], 'updatedAt' => $row['updated_at'],
            'status' => $ok ? 'ok' : 'drift',
            'verified' => $ok,
            'trusted' => $row['state'] === 'active' && $ok,
            'actual' => $actual,
            'reasons' => $reasons,
        ]);
    }

    public function listManifests(?string $kind = null, ?string $state = null, int $limit = 200): array
    {
        $limit = max(1, min(1000, $limit));
        $where = []; $args = [];
        if ($kind !== null && $kind !== '') {
            if (!in_array($kind, self::KINDS, true)) self::bad('kind: artifact | handler');
            $where[] = 'kind = :kind'; $args['kind'] = $kind;
        }
        if ($state !== null && $state !== '') {
            if (!in_array($state, self::STATES, true)) self::bad('state: draft | active | retired');
            $where[] = 'state = :state'; $args['state'] = $state;
        }
        $sql = 'SELECT * FROM rita_manifest' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY at DESC, id LIMIT {$limit}";
        $items = array_map(fn(array $r): array => $this->analyze($r), $this->all($sql, $args));
        return ['format' => 'rita-manifests/1', 'source' => 'manifest', 'readOnly' => true,
            'manifests' => $items, 'counts' => ['manifests' => count($items), 'drift' => count(array_filter($items, static fn(array $i): bool => $i['status'] === 'drift'))]];
    }

    /** Состояние активных доверенных артефактов: совпадает с manifest или drift с причинами. */
    public function report(string $state = 'active'): array
    {
        if (!in_array($state, self::STATES, true)) self::bad('state: draft | active | retired');
        $row = $this->all('SELECT * FROM rita_manifest WHERE state = :s ORDER BY at DESC, id', ['s' => $state]);
        $items = array_map(fn(array $r): array => $this->analyze($r), $row);
        $drift = array_values(array_filter($items, static fn(array $i): bool => $i['status'] === 'drift'));
        $activeDrift = count(array_filter($this->all('SELECT * FROM rita_manifest WHERE state = :s', ['s' => 'active']), function (array $r): bool {
            return $this->analyze($r)['status'] === 'drift';
        }));
        return [
            'format' => 'rita-drift/1', 'source' => 'manifest', 'readOnly' => true, 'state' => $state,
            'status' => $drift === [] ? 'ok' : 'drift',
            'counts' => ['checked' => count($items), 'ok' => count($items) - count($drift), 'drift' => count($drift), 'activeDrift' => $activeDrift],
            'activeDrift' => $activeDrift,
            'manifests' => $items,
            'drift' => $drift,
        ];
    }

    /**
     * Сверка записей реестра выбранного состояния (active | draft | retired | all) без записи результата.
     * Используется плановой проверкой целостности (RitaIntegrity.php); возвращает те же элементы, что report().
     */
    public function scan(string $scope = 'active'): array
    {
        if ($scope !== 'all' && !in_array($scope, self::STATES, true)) self::bad('scope: active | draft | retired | all');
        $rows = $scope === 'all'
            ? $this->all('SELECT * FROM rita_manifest ORDER BY kind, name, id')
            : $this->all('SELECT * FROM rita_manifest WHERE state = :s ORDER BY kind, name, id', ['s' => $scope]);
        return array_map(fn(array $r): array => $this->analyze($r), $rows);
    }

    public function one(string $id): array
    {
        $row = $this->row('SELECT * FROM rita_manifest WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такого manifest нет.');
        return $this->analyze($row);
    }

    /** Новый manifest { kind?, name, version, file, hash?, state?, source }. Активным — только при совпадении hash. */
    public function register(array $in, string $author): array
    {
        $kind = self::text($in['kind'] ?? 'artifact', 16);
        if (!in_array($kind, self::KINDS, true)) self::bad('kind: artifact | handler');
        $name = self::text($in['name'] ?? '', 160);
        if (!preg_match('/^[A-Za-zА-Яа-яЁё0-9_][A-Za-zА-Яа-яЁё0-9 ._\/:-]{0,159}$/u', $name)) self::bad('name: имя артефакта или Class::method');
        if ($kind === 'handler' && !preg_match('/^[A-Za-z_][A-Za-z0-9_]*::[A-Za-z_][A-Za-z0-9_]*$/', $name)) self::bad('handler: имя вида Класс::метод');
        if ($kind === 'handler' && !in_array(explode('::', $name)[0], RitaHandlers::CLASSES, true)) self::bad('handler: класс не из доверенного списка');
        $version = self::text($in['version'] ?? '', 40);
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,39}$/', $version)) self::bad('version: версия вида 1.4.0');
        $file = $this->normalize(self::text($in['file'] ?? '', 300));
        $state = isset($in['state']) && $in['state'] !== '' ? self::text($in['state'], 16) : 'draft';
        if (!in_array($state, self::STATES, true)) self::bad('state: draft | active | retired');
        $source = self::text($in['source'] ?? '', 300);
        if ($source === '') self::bad('source: откуда взят доверенный артефакт');
        $actual = $this->actual($file);
        $hash = self::text($in['hash'] ?? '', 64);
        if ($hash !== '' && !preg_match('/^[a-f0-9]{64}$/', $hash)) self::bad('hash: 64 шестнадцатеричных знака sha256');
        if ($hash === '') {
            if ($actual['hash'] === null) self::bad('hash: файла нет — укажите ожидаемый sha256 вручную');
            $hash = $actual['hash'];
        }
        if ($this->row('SELECT id FROM rita_manifest WHERE kind = :k AND name = :n', ['k' => $kind, 'n' => $name]) !== null) {
            throw RitaErrors::problem('MANIFEST_EXISTS', 'Manifest этого артефакта уже зафиксирован.');
        }
        $at = gmdate('c');
        $row = ['id' => self::id('man'), 'kind' => $kind, 'name' => $name, 'version' => $version, 'file' => $file, 'hash' => $hash,
            'state' => $state, 'source' => $source, 'author' => $author, 'at' => $at, 'updated_at' => $at];
        $analysis = $this->analyze($row);
        if ($state === 'active' && !$analysis['verified']) {
            throw RitaErrors::problem('MANIFEST_DRIFT', 'Нельзя активировать manifest: артефакт не совпадает с зафиксированным hash.', ['drift' => $analysis]);
        }
        $this->pdo->prepare('INSERT INTO rita_manifest (id, kind, name, version, file, hash, state, source, author, at, updated_at)
            VALUES (:id, :kind, :name, :version, :file, :hash, :state, :source, :author, :at, :updated_at)')->execute($row);
        $this->log('register', $row['id'], ['kind' => $kind, 'name' => $name, 'version' => $version, 'file' => $file,
            'hash' => $hash, 'state' => $state, 'source' => $source, 'actualHash' => $actual['hash'], 'verified' => $analysis['verified']], $author);
        return ['ok' => true, 'manifest' => $this->analyze($row)];
    }

    /** Активировать manifest можно только при совпадении: иначе 409, состояние не меняется. */
    public function activate(string $id, string $author): array
    {
        $row = $this->row('SELECT * FROM rita_manifest WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такого manifest нет.');
        $analysis = $this->analyze($row);
        if (!$analysis['verified']) {
            throw RitaErrors::problem('MANIFEST_DRIFT', 'Активация остановлена: артефакт расходится с manifest.', ['drift' => $analysis]);
        }
        if ($row['state'] === 'active') return ['ok' => true, 'applied' => false, 'manifest' => $analysis];
        $at = gmdate('c');
        $this->pdo->prepare('UPDATE rita_manifest SET state = :s, updated_at = :at WHERE id = :id')
            ->execute(['s' => 'active', 'at' => $at, 'id' => $id]);
        $this->log('activate', $id, ['from' => $row['state'], 'to' => 'active', 'hash' => $row['hash'],
            'version' => $row['version'], 'file' => $row['file'], 'source' => $row['source'], 'actualHash' => $analysis['actual']['hash'] ?? null], $author);
        $row['state'] = 'active'; $row['updated_at'] = $at;
        return ['ok' => true, 'applied' => true, 'manifest' => $this->analyze($row)];
    }

    /** Явно принять текущий файл за новую версию: { version, source?, note? }. Это не молчаливая активация. */
    public function rebaseline(string $id, array $in, string $author): array
    {
        $row = $this->row('SELECT * FROM rita_manifest WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такого manifest нет.');
        $version = self::text($in['version'] ?? '', 40);
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,39}$/', $version)) self::bad('version: новая версия вида 1.4.1');
        $actual = $this->actual((string)$row['file']);
        if (!$actual['exists'] || !$actual['readable'] || $actual['hash'] === null) {
            throw RitaErrors::problem('VALIDATION_ERROR', 'Файла нет или он не читается — нечего фиксировать.');
        }
        $source = array_key_exists('source', $in) ? self::text($in['source'], 300) : (string)$row['source'];
        if ($source === '') self::bad('source: откуда новая версия');
        $note = self::text($in['note'] ?? '', 400);
        $at = gmdate('c');
        $this->pdo->prepare('UPDATE rita_manifest SET hash = :h, version = :v, source = :src, state = \'active\', updated_at = :at WHERE id = :id')
            ->execute(['h' => $actual['hash'], 'v' => $version, 'src' => $source, 'at' => $at, 'id' => $id]);
        $this->log('rebaseline', $id, ['fromHash' => $row['hash'], 'toHash' => $actual['hash'], 'fromVersion' => $row['version'],
            'toVersion' => $version, 'file' => $row['file'], 'source' => $source, 'note' => $note, 'from' => $row['state'], 'to' => 'active'], $author);
        $row['hash'] = $actual['hash']; $row['version'] = $version; $row['source'] = $source; $row['state'] = 'active'; $row['updated_at'] = $at;
        return ['ok' => true, 'manifest' => $this->analyze($row)];
    }

    public function retire(string $id, string $author): array
    {
        $row = $this->row('SELECT * FROM rita_manifest WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такого manifest нет.');
        if ($row['state'] === 'retired') return ['ok' => true, 'applied' => false, 'manifest' => $this->analyze($row)];
        $at = gmdate('c');
        $this->pdo->prepare('UPDATE rita_manifest SET state = \'retired\', updated_at = :at WHERE id = :id')->execute(['at' => $at, 'id' => $id]);
        $this->log('retire', $id, ['from' => $row['state'], 'to' => 'retired', 'hash' => $row['hash'], 'version' => $row['version'],
            'file' => $row['file'], 'source' => $row['source']], $author);
        $row['state'] = 'retired'; $row['updated_at'] = $at;
        return ['ok' => true, 'applied' => true, 'manifest' => $this->analyze($row)];
    }

    public function history(string $id, int $limit = 100): array
    {
        if ($this->row('SELECT id FROM rita_manifest WHERE id = :id', ['id' => $id]) === null) {
            throw RitaErrors::problem('NOT_FOUND', 'Такого manifest нет.');
        }
        $limit = max(1, min(500, $limit));
        $rows = $this->all("SELECT at, action, subject, detail, author FROM rita_manifest_log WHERE subject = :id ORDER BY at DESC, id DESC LIMIT {$limit}", ['id' => $id]);
        return RitaSecrets::mask(['format' => 'rita-manifest-log/1', 'log' => array_map(static function (array $r): array {
            $r['detail'] = $r['detail'] !== null && str_starts_with((string)$r['detail'], '{') ? json_decode((string)$r['detail'], true) : $r['detail'];
            return $r;
        }, $rows)]);
    }
}
