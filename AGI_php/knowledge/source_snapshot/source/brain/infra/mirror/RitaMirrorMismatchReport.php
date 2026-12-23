<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSampledVerify.php';

/**
 * Разбор расхождений зеркала памяти Риты: для каждого объекта, найденного сверкой,
 * показывает ожидание из manifest, фактическое состояние файла, время изменения, источник
 * и версии, а для наборов — какие записи изменились, добавились или пропали.
 *
 * Что важно и чего здесь нет:
 *   - hash подтверждает целостность относительно ожидания (manifest), а не истинность
 *     факта; обе версии остаются на диске, «правда» автоматически не выбирается;
 *   - записи сравниваются с ближайшей предыдущей ревизией, а не с manifest: manifest
 *     хранит hash целого объекта, восстановить из него эталонные записи нельзя;
 *   - значения записей, содержимое payload и абсолютные пути не выводятся — только
 *     идентификаторы объектов, имена полей, позиции записей, размеры, hash и время.
 *
 *   new RitaMirrorMismatchReport($root)->fromVerification($verifyResult);
 *
 * Вход — результат RitaMirrorSampledVerify::verify(); каталог цели тот же.
 */
final class RitaMirrorMismatchReport
{
    public const SCHEMA = 'rita-mirror-diff/1';
    /** Сколько ключей записей показывать в каждой категории; полное число — в counts. */
    public const MAX_KEYS = 50;
    private const MANIFESTS = ['rita-mirror/1', 'rita-mirror-set/1'];

    public function __construct(private string $root)
    {
    }

    /**
     * @param array<string,mixed> $verification результат сверки
     * @return array<string,mixed>
     */
    public function fromVerification(array $verification, ?int $now = null): array
    {
        $now ??= time();
        $result = (string)($verification['result'] ?? '');
        $reason = isset($verification['reasonCode']) ? (string)$verification['reasonCode'] : null;
        $report = [
            'schemaVersion' => self::SCHEMA,
            'at' => $now,
            'result' => 'no-data',
            'reasonCode' => $reason,
            'dataAvailable' => false,
            'mode' => $verification['mode'] ?? null,
            'source' => null,
            'revision' => null,
            'objects' => [],
            'counts' => [
                'objects' => 0,
                'changedObjects' => 0,
                'missingObjects' => 0,
                'recordsChanged' => 0,
                'recordsAdded' => 0,
                'recordsRemoved' => 0,
                'recordsUnknown' => 0,
            ],
            'notes' => [],
        ];
        if (!in_array($result, ['match', 'mismatch', 'unavailable'], true)) {
            $report['notes'][] = 'Сверка не дала пригодного результата: разбор не построен.';
            return $report;
        }
        // Недоступность сверки не превращается в «данных нет»: причина сохраняется.
        $report['result'] = $result === 'unavailable' ? 'unavailable' : 'no-data';
        if (!is_dir($this->root)) {
            $report['notes'][] = 'Каталог цели недоступен — данных для разбора нет.';
            return $report;
        }
        $currentFile = $this->root . '/current.json';
        if (!is_file($currentFile)) {
            $report['notes'][] = 'Нет current.json — данных ревизии для разбора нет.';
            return $report;
        }
        try {
            $current = $this->readJson($currentFile);
        } catch (Throwable) {
            $report['notes'][] = 'current.json не читается — разбор невозможен.';
            return $report;
        }
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!self::validId($epoch) || !self::validSequence($sequence)) {
            $report['notes'][] = 'Номер ревизии в current.json недопустим — разбор невозможен.';
            return $report;
        }
        $base = $this->root . '/revisions/' . $epoch . '/' . $sequence;
        $manifest = null;
        try {
            $manifest = $this->readJson($base . '/manifest.json');
        } catch (Throwable) {
            $report['notes'][] = 'Manifest текущей ревизии недоступен — известны только фактические файлы.';
        }
        $entries = [];
        $source = null;
        $revision = ['epoch' => $epoch, 'sequence' => $sequence, 'timestamp' => null];
        if ($manifest !== null && $this->manifestUsable($manifest, $epoch, $sequence)) {
            $revision['timestamp'] = self::normalizeTime($manifest['timestamp'] ?? null);
            $source = [
                'id' => (string)($manifest['source']['id'] ?? ''),
                'scope' => (string)($manifest['source']['scope'] ?? ''),
                'version' => (string)($manifest['source']['version'] ?? 'unknown'),
                'revisionSchema' => (string)($manifest['schemaVersion'] ?? ''),
            ];
            foreach ($manifest['objects'] as $object) {
                $entries[(string)$object['id']] = [
                    'size' => (string)$object['size'],
                    'hash' => (string)$object['hash'],
                ];
            }
            $report['dataAvailable'] = true;
        }
        $report['source'] = $source;
        $report['revision'] = $revision;

        if ($result === 'match') {
            $report['result'] = 'match';
            $report['notes'][] = 'Сверка не нашла расхождений среди проверенных объектов; разбирать нечего.';
            return $report;
        }
        if ($manifest === null || !$report['dataAvailable']) {
            // Разбор сам не смог прочитать ожидание; сохраняем исходную причину сверки.
            $report['result'] = $result === 'unavailable' ? 'unavailable' : 'no-data';
            $report['reasonCode'] = $reason ?? 'manifest-missing';
            $report['notes'][] = 'Ожидание из manifest недоступно: перечислены только фактические данные там, где они есть.';
            $diverging = $this->divergingIds($verification);
            foreach ($diverging as $id) {
                $report['objects'][] = $this->objectReport($epoch, $sequence, $id, null, $verification);
            }
            $report['counts']['objects'] = count($report['objects']);
            return $report;
        }

        foreach ($this->divergingIds($verification) as $id) {
            $report['objects'][] = $this->objectReport($epoch, $sequence, $id, $entries[$id] ?? null, $verification);
        }
        $report['result'] = $result;
        foreach ($report['objects'] as $object) {
            $reasonCode = $object['reasonCode'];
            if ($reasonCode === 'object-missing') $report['counts']['missingObjects']++;
            else $report['counts']['changedObjects']++;
            $records = $object['records'];
            if (($records['available'] ?? false) === true) {
                $report['counts']['recordsChanged'] += (int)($records['changedCount'] ?? 0);
                $report['counts']['recordsAdded'] += (int)($records['addedCount'] ?? 0);
                $report['counts']['recordsRemoved'] += (int)($records['removedCount'] ?? 0);
            } elseif ($object['actual'] !== null) {
                $report['counts']['recordsUnknown']++;
            }
        }
        $report['counts']['objects'] = count($report['objects']);
        if ($report['objects'] === []) {
            $report['notes'][] = 'Сверка сообщила расхождение, но не назвала объект: подробностей нет.';
        }
        $report['notes'][] = 'Hash подтверждает целостность относительно ожидания, а не истинность факта; обе версии остаются на диске.';
        $report['notes'][] = 'Записи сравниваются с ближайшей предыдущей ревизией: эталонных записей в manifest нет.';
        $report['notes'][] = 'Целостность предыдущей ревизии в этом отчёте отдельно не проверялась.';
        $report['notes'][] = 'Время изменения — файловая метка каталога цели; её можно подделать, это не доказательство.';
        return $report;
    }

    /**
     * Объекты, о которых сверка сообщила расхождение или недоступность.
     * @param array<string,mixed> $verification
     * @return list<string>
     */
    private function divergingIds(array $verification): array
    {
        $ids = [];
        foreach (['mismatches', 'unavailable'] as $key) {
            foreach (is_array($verification[$key] ?? null) ? $verification[$key] : [] as $row) {
                $id = is_array($row) ? (string)($row['id'] ?? '') : '';
                if (self::validId($id) && !in_array($id, $ids, true)) $ids[] = $id;
            }
        }
        sort($ids, SORT_STRING);
        return $ids;
    }

    /**
     * @param array{size:string,hash:string}|null $expected
     * @return array<string,mixed>
     */
    private function objectReport(string $epoch, string $sequence, string $id, ?array $expected, array $verification): array
    {
        $expectedMeta = null;
        if ($expected !== null) {
            $expectedMeta = ['size' => $expected['size'], 'hash' => $expected['hash']];
        }
        $file = $this->root . '/revisions/' . $epoch . '/' . $sequence . '/objects/' . $id;
        $bytes = is_file($file) ? @file_get_contents($file) : false;
        $actual = null;
        if ($bytes !== false) {
            $mtime = @filemtime($file);
            $actual = [
                'size' => (string)strlen($bytes),
                'hash' => self::hashBytes($bytes),
                'modifiedAt' => $mtime === false ? null : gmdate('Y-m-d\TH:i:s', $mtime) . 'Z',
                'modifiedAtUnix' => $mtime === false ? null : $mtime,
            ];
        }
        $reasonCode = 'object-missing';
        foreach (['mismatches', 'unavailable'] as $key) {
            foreach (is_array($verification[$key] ?? null) ? $verification[$key] : [] as $row) {
                if (is_array($row) && (string)($row['id'] ?? '') === $id) {
                    $reasonCode = (string)($row['reasonCode'] ?? $reasonCode);
                    break 2;
                }
            }
        }
        $baseline = $this->baseline($epoch, $sequence, $id);
        $actualRecords = $this->records($bytes === false ? null : $bytes);
        $baselineRecords = $baseline === null ? null : $this->records($baseline['bytes']);
        $records = $this->compareRecords($baselineRecords, $actualRecords, $baseline === null);
        return [
            'id' => $id,
            'reasonCode' => $reasonCode,
            'expected' => $expectedMeta,
            'actual' => $actual,
            'baseline' => $baseline === null ? null : [
                'revision' => $baseline['revision'],
                'source' => $baseline['source'],
                'timestamp' => $baseline['timestamp'],
                'size' => (string)strlen($baseline['bytes']),
                'hash' => self::hashBytes($baseline['bytes']),
            ],
            'records' => $records,
        ];
    }

    /**
     * Ближайшая предыдущая ревизия той же эпохи, где есть этот объект.
     * @return array{bytes:string,revision:array<string,string>,source:?array<string,string>,timestamp:?string}|null
     */
    private function baseline(string $epoch, string $sequence, string $id): ?array
    {
        $dir = $this->root . '/revisions/' . $epoch;
        if (!is_dir($dir)) return null;
        $sequences = [];
        foreach (scandir($dir) ?: [] as $name) {
            if (self::validSequence($name) && self::compareSequence($name, $sequence) < 0) $sequences[] = $name;
        }
        usort($sequences, fn(string $a, string $b): int => self::compareSequence($b, $a));
        foreach ($sequences as $candidate) {
            $file = $dir . '/' . $candidate . '/objects/' . $id;
            if (!is_file($file)) continue;
            $bytes = @file_get_contents($file);
            if ($bytes === false) continue;
            $manifest = null;
            try {
                $manifest = $this->readJson($dir . '/' . $candidate . '/manifest.json');
            } catch (Throwable) {
            }
            $usable = $manifest !== null && $this->manifestUsable($manifest, $epoch, $candidate);
            return [
                'bytes' => $bytes,
                'revision' => ['epoch' => $epoch, 'sequence' => $candidate],
                'source' => $usable ? [
                    'id' => (string)($manifest['source']['id'] ?? ''),
                    'scope' => (string)($manifest['source']['scope'] ?? ''),
                    'version' => (string)($manifest['source']['version'] ?? 'unknown'),
                    'revisionSchema' => (string)($manifest['schemaVersion'] ?? ''),
                ] : null,
                'timestamp' => $usable ? self::normalizeTime($manifest['timestamp'] ?? null) : null,
            ];
        }
        return null;
    }

    /**
     * Разбор payload на записи. Ключи — имена полей для словаря и позиции `#N` для
     * списка; значения не сохраняются, только hash записи.
     * @return array{available:bool,reason:?string,kind:?string,count:int,hashes:array<string,string>}
     */
    private function records(?string $bytes): array
    {
        $out = ['available' => false, 'reason' => null, 'kind' => null, 'count' => 0, 'hashes' => []];
        if ($bytes === null) {
            $out['reason'] = 'object-missing';
            return $out;
        }
        try {
            $value = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            $out['reason'] = 'payload-unreadable';
            return $out;
        }
        if (!is_array($value)) {
            $out['reason'] = 'not-records';
            return $out;
        }
        $list = array_is_list($value);
        $out['kind'] = $list ? 'list' : 'map';
        foreach ($value as $key => $item) {
            $recordKey = $list ? '#' . (string)$key : (string)$key;
            $out['hashes'][$recordKey] = hash('sha256', self::canonicalJson($item));
        }
        $out['count'] = count($out['hashes']);
        $out['available'] = true;
        return $out;
    }

    /**
     * @param array{available:bool,reason:?string,kind:?string,count:int,hashes:array<string,string>}|null $baseline
     * @param array{available:bool,reason:?string,kind:?string,count:int,hashes:array<string,string>} $actual
     * @return array<string,mixed>
     */
    private function compareRecords(?array $baseline, array $actual, bool $noBaseline): array
    {
        if ($noBaseline) {
            return ['available' => false, 'reason' => 'no-baseline', 'changed' => [], 'added' => [], 'removed' => [], 'changedCount' => 0, 'addedCount' => 0, 'removedCount' => 0, 'truncated' => false];
        }
        if ($baseline === null || !$baseline['available'] || !$actual['available']) {
            $reason = $actual['reason'] ?? ($baseline['reason'] ?? 'records-unavailable');
            return ['available' => false, 'reason' => $reason, 'changed' => [], 'added' => [], 'removed' => [], 'changedCount' => 0, 'addedCount' => 0, 'removedCount' => 0, 'truncated' => false];
        }
        $changed = [];
        $added = [];
        $removed = [];
        foreach ($actual['hashes'] as $key => $hash) {
            if (!array_key_exists($key, $baseline['hashes'])) $added[] = $key;
            elseif (!hash_equals($baseline['hashes'][$key], $hash)) $changed[] = $key;
        }
        foreach ($baseline['hashes'] as $key => $hash) {
            if (!array_key_exists($key, $actual['hashes'])) $removed[] = $key;
        }
        sort($changed, SORT_STRING);
        sort($added, SORT_STRING);
        sort($removed, SORT_STRING);
        $truncated = count($changed) > self::MAX_KEYS || count($added) > self::MAX_KEYS || count($removed) > self::MAX_KEYS;
        return [
            'available' => true,
            'reason' => null,
            'kind' => $actual['kind'],
            'baselineCount' => $baseline['count'],
            'actualCount' => $actual['count'],
            'changed' => array_slice($changed, 0, self::MAX_KEYS),
            'added' => array_slice($added, 0, self::MAX_KEYS),
            'removed' => array_slice($removed, 0, self::MAX_KEYS),
            'changedCount' => count($changed),
            'addedCount' => count($added),
            'removedCount' => count($removed),
            'truncated' => $truncated,
            'limit' => self::MAX_KEYS,
        ];
    }

    /**
     * @param array<string,mixed> $manifest
     */
    private function manifestUsable(array $manifest, string $epoch, string $sequence): bool
    {
        if (!in_array($manifest['schemaVersion'] ?? null, self::MANIFESTS, true)) return false;
        if (($manifest['revision']['epoch'] ?? null) !== $epoch) return false;
        if ((string)($manifest['revision']['sequence'] ?? '') !== $sequence) return false;
        if (!is_array($manifest['objects'] ?? null) || count($manifest['objects']) === 0) return false;
        foreach ($manifest['objects'] as $object) {
            if (!is_array($object) || !self::validId($object['id'] ?? null)) return false;
            if (preg_match('/^[0-9]{1,20}$/', (string)($object['size'] ?? '')) !== 1) return false;
            if (preg_match('/^sha256:[a-f0-9]{64}$/', (string)($object['hash'] ?? '')) !== 1) return false;
        }
        return true;
    }

    private static function hashBytes(string $bytes): string
    {
        return 'sha256:' . hash('sha256', $bytes);
    }

    private static function validId(mixed $id): bool
    {
        return is_string($id) && $id !== '.' && $id !== '..' && preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) === 1;
    }

    private static function validSequence(mixed $sequence): bool
    {
        return is_string($sequence) && preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) === 1;
    }

    /** Сравнение номеров ревизий как чисел без переполнения. */
    private static function compareSequence(string $a, string $b): int
    {
        $a = ltrim($a, '0');
        $b = ltrim($b, '0');
        if ($a === '') $a = '0';
        if ($b === '') $b = '0';
        if (strlen($a) !== strlen($b)) return strlen($a) < strlen($b) ? -1 : 1;
        $cmp = strcmp($a, $b);
        return $cmp < 0 ? -1 : ($cmp > 0 ? 1 : 0);
    }

    private static function normalizeTime(mixed $value): ?string
    {
        $text = is_string($value) ? trim($value) : '';
        if ($text === '') return null;
        return preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}T[0-9]{2}:[0-9]{2}:[0-9]{2}(\.[0-9]{1,6})?Z$/', $text) === 1 ? $text : null;
    }

    private static function canonicalJson(mixed $value): string
    {
        $sort = function (mixed $v) use (&$sort): mixed {
            if (!is_array($v)) return $v;
            if (array_is_list($v)) return array_map($sort, $v);
            $keys = array_keys($v);
            sort($keys, SORT_STRING);
            $out = [];
            foreach ($keys as $key) $out[$key] = $sort($v[$key]);
            return $out;
        };
        return json_encode($sort($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /** @return array<string,mixed> */
    private function readJson(string $file): array
    {
        $bytes = @file_get_contents($file);
        if ($bytes === false) throw new RuntimeException('Файл недоступен.');
        $data = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) throw new RuntimeException('Неверный вид JSON.');
        return $data;
    }
}
