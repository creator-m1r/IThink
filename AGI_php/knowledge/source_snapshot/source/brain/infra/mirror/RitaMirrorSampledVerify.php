<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorAccess.php';
require_once __DIR__ . '/RitaMirrorCipher.php';
require_once __DIR__ . '/RitaMirrorBudget.php';

/**
 * Полная и выборочная сверка зеркала памяти Риты по manifest `rita-mirror/1` или
 * `rita-mirror-set/1`. Выборка больших наборов детерминирована: объекты ранжируются
 * SHA-256 по seed, поэтому при одних и тех же байтах и seed проверяется тот же набор.
 * Seed по умолчанию — hash текущей ревизии из manifest: повторная сверка без изменений
 * проверяет те же объекты, а новое содержимое меняет выборку.
 *
 * Результат различает:
 *   match        — проверенные объекты совпали с manifest;
 *   mismatch     — найденное расхождение (размер или hash объекта, manifest, current);
 *   unavailable  — узел или его часть недоступны (нет каталога, manifest или объекта).
 *
 * Выборка не заменяет полную сверку: она проверяет подмножество и прямо сообщает,
 * сколько объектов проверено. Hash подтверждает целостность относительно ожидания, а не
 * истинность факта; при расхождении обе версии не перезаписываются.
 */
final class RitaMirrorSampledVerify
{
    public const SCHEMA = 'rita-mirror-verify/1';
    public const MANIFESTS = ['rita-mirror/1', 'rita-mirror-set/1'];
    public const DEFAULT_SAMPLE_SIZE = 32;

    private static function hashBytes(string $bytes): string
    {
        return 'sha256:' . hash('sha256', $bytes);
    }

    private static function validId(mixed $id): bool
    {
        return is_string($id) && $id !== '.' && $id !== '..' && preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) === 1;
    }

    private static function readJson(string $file): array
    {
        $bytes = @file_get_contents($file);
        if ($bytes === false) throw new RuntimeException('Файл недоступен.');
        $data = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) throw new RuntimeException('Неверный вид JSON.');
        return $data;
    }

    /**
     * Детерминированный выбор: SHA-256(seed + объект) как псевдослучайный ранг.
     * Одинаковые seed и список дают одинаковый набор на любой машине и версии PHP.
     *
     * @param list<string> $ids
     * @return list<string>
     */
    public static function select(array $ids, int $size, string $seed): array
    {
        $ids = array_values(array_unique(array_filter($ids, fn(mixed $id): bool => self::validId($id))));
        sort($ids, SORT_STRING);
        $size = max(0, $size);
        if ($size >= count($ids)) return $ids;
        if ($size === 0) return [];
        $ranked = [];
        foreach ($ids as $id) $ranked[] = ['id' => $id, 'rank' => hash('sha256', $seed . "\0" . $id)];
        usort($ranked, static function (array $a, array $b): int {
            $cmp = strcmp($a['rank'], $b['rank']);
            return $cmp !== 0 ? $cmp : strcmp($a['id'], $b['id']);
        });
        $chosen = array_map(static fn(array $row): string => $row['id'], array_slice($ranked, 0, $size));
        sort($chosen, SORT_STRING);
        return $chosen;
    }

    /**
     * Корневой hash набора: строки `<id> <size> <hash>` в порядке id. Для одного объекта
     * совпадает с manifest `rita-mirror/1` (id `snapshot`).
     *
     * @param list<array{id:string,size:string|int,hash:string}> $objects
     */
    public static function rootHash(array $objects): string
    {
        usort($objects, static fn(array $a, array $b): int => strcmp((string)$a['id'], (string)$b['id']));
        $lines = '';
        foreach ($objects as $object) $lines .= $object['id'] . ' ' . (string)$object['size'] . ' ' . $object['hash'] . "\n";
        return self::hashBytes($lines);
    }

    /**
     * Сверить цель. Опции:
     *   mode       — auto | full | sample (auto: выборка только если объектов больше sampleSize);
     *   sampleSize — сколько объектов проверять в режиме sample;
     *   seed       — строка выборки; пусто — hash ревизии;
     *   sourceId, scope — ожидаемые источник и область из manifest (необязательно);
     *   token      — токен доступа к защищённой цели (по умолчанию из окружения).
     *
     * @param array{mode?:string,sampleSize?:int,seed?:string,sourceId?:string,scope?:string,token?:string} $options
     * @return array<string,mixed>
     */
    public function verify(string $root, array $options = []): array
    {
        $mode = in_array(($options['mode'] ?? 'auto'), ['auto', 'full', 'sample'], true) ? (string)($options['mode'] ?? 'auto') : 'auto';
        $size = max(1, (int)($options['sampleSize'] ?? self::DEFAULT_SAMPLE_SIZE));
        $seedOption = trim((string)($options['seed'] ?? ''));
        $budget = new RitaMirrorBudget(
            RitaMirrorBudget::resolve($options, 'MIR_RITA_MIRROR_VERIFY_', ['maxSeconds' => RitaMirrorBudget::DEFAULT_VERIFY_SECONDS]),
            is_callable($options['clock'] ?? null) ? $options['clock'] : null,
        );

        if (!is_dir($root)) return $this->result('unavailable', 'root-unavailable', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
        try {
            $token = array_key_exists('token', $options)
                ? (string)$options['token']
                : (RitaMirrorAccess::required($root) ? RitaMirrorAccess::tokenFromEnv() : null);
            if (!RitaMirrorAccess::authorize($root, $token)) {
                return $this->result('unavailable', 'access-denied', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
            }
        } catch (Throwable) {
            return $this->result('unavailable', 'access-config-invalid', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
        }
        $currentFile = $root . '/current.json';
        if (!is_file($currentFile)) return $this->result('unavailable', 'no-snapshot', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
        try {
            $current = self::readJson($currentFile);
        } catch (Throwable) {
            return $this->result('unavailable', 'current-unreadable', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
        }
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!self::validId($epoch) || preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1) {
            return $this->result('mismatch', 'invalid-current', $mode, $seedOption, 0, 0, [], [], [], null, null, null, $budget);
        }
        $base = $root . '/revisions/' . $epoch . '/' . $sequence;
        if (!is_dir($base)) return $this->result('unavailable', 'revision-missing', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        try {
            $manifest = self::readJson($base . '/manifest.json');
        } catch (Throwable) {
            return $this->result('unavailable', 'manifest-missing', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        }
        if (!in_array($manifest['schemaVersion'] ?? null, self::MANIFESTS, true)
            || ($manifest['revision']['epoch'] ?? null) !== $epoch
            || (string)($manifest['revision']['sequence'] ?? '') !== $sequence
            || !is_array($manifest['objects'] ?? null) || count($manifest['objects']) === 0) {
            return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        }
        $source = is_array($manifest['source'] ?? null) ? $manifest['source'] : [];
        if (isset($options['sourceId']) && (string)($source['id'] ?? '') !== (string)$options['sourceId']) {
            return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        }
        if (isset($options['scope']) && (string)($source['scope'] ?? '') !== (string)$options['scope']) {
            return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        }

        $manifestEncryption = $manifest['encryption'] ?? null;
        if ($manifestEncryption !== null && (!is_array($manifestEncryption)
            || ($manifestEncryption['algorithm'] ?? null) !== RitaMirrorCipher::ALGORITHM
            || !is_string($manifestEncryption['keyId'] ?? null)
            || preg_match('/^sha256:[a-f0-9]{64}$/', $manifestEncryption['keyId']) !== 1)) {
            return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
        }
        $cipher = null;
        if ($manifestEncryption !== null) {
            try {
                $cipher = RitaMirrorCipher::fromEnv();
            } catch (Throwable) {
                return $this->result('unavailable', 'key-invalid', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
            if ($cipher === null) {
                return $this->result('unavailable', 'key-required', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
            if (!hash_equals((string)$manifestEncryption['keyId'], $cipher->keyId())) {
                return $this->result('unavailable', 'key-mismatch', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
        }

        $entries = [];
        foreach ($manifest['objects'] as $object) {
            if (!is_array($object) || !self::validId($object['id'] ?? null)) {
                return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
            $id = (string)$object['id'];
            $objectSize = (string)($object['size'] ?? '');
            $objectHash = (string)($object['hash'] ?? '');
            if ($objectSize === '' || preg_match('/^[0-9]{1,20}$/', $objectSize) !== 1 || preg_match('/^sha256:[a-f0-9]{64}$/', $objectHash) !== 1) {
                return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
            if (isset($entries[$id])) return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            $encryption = $object['encryption'] ?? null;
            if ($encryption !== null) {
                if (!is_array($encryption)
                    || ($encryption['algorithm'] ?? null) !== RitaMirrorCipher::ALGORITHM
                    || preg_match('/^[0-9]{1,20}$/', (string)($encryption['storedSize'] ?? '')) !== 1
                    || preg_match('/^sha256:[a-f0-9]{64}$/', (string)($encryption['storedHash'] ?? '')) !== 1
                    || $manifestEncryption === null) {
                    return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
                }
                $entries[$id] = [
                    'id' => $id,
                    'size' => $objectSize,
                    'hash' => $objectHash,
                    'encrypted' => true,
                    'storedSize' => (string)$encryption['storedSize'],
                    'storedHash' => (string)$encryption['storedHash'],
                ];
                continue;
            }
            if ($manifestEncryption !== null) {
                return $this->result('mismatch', 'invalid-manifest', $mode, $seedOption, 0, 0, [], [], [], $epoch, $sequence, null, $budget);
            }
            $entries[$id] = ['id' => $id, 'size' => $objectSize, 'hash' => $objectHash, 'encrypted' => false];
        }
        ksort($entries, SORT_STRING);
        $entries = array_values($entries);
        $rootHash = self::rootHash($entries);
        if (!hash_equals($rootHash, (string)($manifest['hash'] ?? ''))) {
            return $this->result('mismatch', 'manifest-hash-mismatch', $mode, $seedOption, count($entries), 0, [], [], [], $epoch, $sequence, null, $budget);
        }
        if (!hash_equals($rootHash, (string)($current['hash'] ?? ''))) {
            return $this->result('mismatch', 'current-hash-mismatch', $mode, $seedOption, count($entries), 0, [], [], [], $epoch, $sequence, null, $budget);
        }

        $seed = $seedOption !== '' ? $seedOption : $rootHash;
        $total = count($entries);
        $byId = [];
        foreach ($entries as $entry) $byId[$entry['id']] = $entry;
        $ids = array_keys($byId);
        $checkAll = $mode === 'full' || ($mode === 'auto' && $total <= $size);
        $checkedIds = $checkAll ? $ids : self::select($ids, $size, $seed);
        $objectLimit = $budget->limits()['maxObjects'];
        if ($objectLimit > 0 && count($checkedIds) > $objectLimit) {
            // Предел числа объектов соблюдается детерминированно: тот же seed — тот же поднабор.
            $checkedIds = self::select($checkedIds, $objectLimit, $seed);
            $budget->note('max-objects');
        }
        $checked = [];
        $mismatches = [];
        $unavailable = [];
        $skipped = [];
        foreach ($checkedIds as $id) {
            $entry = $byId[$id];
            $expected = $entry['encrypted'] === true ? (int)$entry['storedSize'] : (int)$entry['size'];
            $stop = $budget->checkNext($expected);
            if ($stop === 'max-object-bytes') {
                $skipped[] = ['id' => $id, 'reasonCode' => 'object-too-large'];
                continue;
            }
            if ($stop !== null) break;
            $budget->addObject();
            $read = $this->readBudgeted($base . '/objects/' . $id, $expected, $budget);
            if ($read['status'] === 'missing') {
                $unavailable[] = ['id' => $id, 'reasonCode' => 'object-missing'];
                continue;
            }
            if ($read['status'] === 'limited') {
                $skipped[] = ['id' => $id, 'reasonCode' => 'budget-exceeded'];
                break;
            }
            $bytes = $read['bytes'];
            $plain = $bytes;
            if ($entry['encrypted'] === true) {
                if ((string)strlen($bytes) !== (string)$entry['storedSize']
                    || !hash_equals((string)$entry['storedHash'], self::hashBytes($bytes))) {
                    $mismatches[] = ['id' => $id, 'reasonCode' => 'stored-hash-mismatch'];
                    continue;
                }
                try {
                    $plain = $cipher->decrypt($bytes);
                } catch (Throwable) {
                    $mismatches[] = ['id' => $id, 'reasonCode' => 'decryption-failed'];
                    continue;
                }
            }
            if ((string)strlen($plain) !== (string)$entry['size']) {
                $mismatches[] = ['id' => $id, 'reasonCode' => 'payload-hash-mismatch'];
                continue;
            }
            if (!hash_equals((string)$entry['hash'], self::hashBytes($plain))) {
                $mismatches[] = ['id' => $id, 'reasonCode' => 'payload-hash-mismatch'];
                continue;
            }
            $checked[] = $id;
        }
        $result = $mismatches !== [] ? 'mismatch' : ($unavailable !== [] ? 'unavailable' : 'match');
        $reason = $mismatches !== [] ? $mismatches[0]['reasonCode'] : ($unavailable !== [] ? $unavailable[0]['reasonCode'] : null);
        $effective = count($checkedIds) < $total ? 'sample' : 'full';
        $attempted = count($checked) + count($mismatches) + count($unavailable);
        return $this->result($result, $reason, $effective, $seed, $total, $attempted, $checked, $mismatches, $unavailable, $epoch, $sequence, $rootHash, $budget, $skipped);
    }

    /**
     * Прочитать объект порциями, не выходя за бюджет по времени и байтам. Крупный объект
     * читается до ожидаемого размера плюс один байт, чтобы обнаружить расхождение, а не
     * тянуть весь повреждённый файл в память.
     *
     * @return array{status:string,bytes:string}
     */
    private function readBudgeted(string $file, int $expectedSize, RitaMirrorBudget $budget): array
    {
        $handle = @fopen($file, 'rb');
        if ($handle === false) return ['status' => 'missing', 'bytes' => ''];
        $bytes = '';
        $chunkSize = 1 << 20;
        $cap = max(1, $expectedSize + 1);
        try {
            while (strlen($bytes) < $cap) {
                if ($budget->timeLimitReached()) {
                    $budget->note('max-seconds');
                    return ['status' => 'limited', 'bytes' => $bytes];
                }
                $chunk = fread($handle, max(1, min($chunkSize, $cap - strlen($bytes))));
                if ($chunk === false) return ['status' => 'missing', 'bytes' => $bytes];
                if ($chunk === '') break;
                if ($budget->bytesLimitReached(strlen($chunk))) {
                    $budget->note('max-bytes');
                    return ['status' => 'limited', 'bytes' => $bytes];
                }
                $bytes .= $chunk;
                $budget->addBytes(strlen($chunk));
            }
        } finally {
            fclose($handle);
        }
        return ['status' => 'ok', 'bytes' => $bytes];
    }

    /**
     * @param list<string> $checked
     * @param list<array{id:string,reasonCode:string}> $mismatches
     * @param list<array{id:string,reasonCode:string}> $unavailable
     * @param list<array{id:string,reasonCode:string}> $skipped
     * @return array<string,mixed>
     */
    private function result(
        string $result,
        ?string $reason,
        string $mode,
        string $seed,
        int $totalObjects,
        int $checkedObjects,
        array $checked,
        array $mismatches,
        array $unavailable,
        ?string $epoch,
        ?string $sequence,
        ?string $hash = null,
        ?RitaMirrorBudget $budget = null,
        array $skipped = [],
    ): array {
        $limited = $budget?->limited() ?? false;
        $partial = $limited || ($totalObjects > 0 && $checkedObjects < $totalObjects);
        return [
            'schemaVersion' => self::SCHEMA,
            'result' => $result,
            'reasonCode' => $reason,
            'mode' => $mode === 'sample' ? 'sample' : 'full',
            'seed' => $seed === '' ? null : $seed,
            'totalObjects' => $totalObjects,
            'checkedObjects' => $checkedObjects,
            'checked' => $checked,
            'mismatches' => $mismatches,
            'unavailable' => $unavailable,
            'nodeAvailable' => !in_array($reason, ['root-unavailable', 'no-snapshot', 'current-unreadable', 'revision-missing', 'manifest-missing', 'access-denied', 'access-config-invalid', 'key-required', 'key-mismatch', 'key-invalid'], true),
            'epoch' => $epoch,
            'sequence' => $sequence,
            'hash' => $hash,
            'skipped' => $skipped,
            'bytesRead' => $budget?->bytes() ?? 0,
            'elapsedMs' => $budget?->elapsedMs() ?? 0,
            'limited' => $limited,
            'limitReason' => $budget?->reason(),
            'partial' => $partial,
            'complete' => !$partial,
            'cost' => $budget?->report() ?? [
                'schemaVersion' => RitaMirrorBudget::SCHEMA,
                'limits' => [],
                'used' => ['objects' => 0, 'bytes' => 0, 'elapsedMs' => 0],
                'limited' => false,
                'reason' => null,
            ],
        ];
    }
}
