<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorSampledVerify.php';

/**
 * Восстановление зеркала памяти Риты на момент времени или на конкретную ревизию
 * по журналу цели.
 *
 * Сначала строится точка: из журнала (и manifest ревизий на диске) выбирается
 * последняя ревизия не позже заданного времени либо указанная ревизия. Точка
 * считается достижимой, только если такая ревизия существует. Затем выбранная
 * ревизия полностью сверяется по manifest и точным байтам — до переключения.
 * `current.json` переписывается атомарно только после успешной сверки; испорченная
 * или конфликтующая ревизия не выбирается, обе версии сохраняются, «правда» не
 * подменяется. Для точки по времени при порче последней ревизии выбирается
 * предыдущая валидная; отсутствующая точка и отсутствие валидных ревизий дают
 * неуспех без переключения.
 *
 * Это восстановление внутри той же цели, а не резервная копия: журнал и ревизии
 * лежат на одном носителе, hash подтверждает целостность относительно manifest,
 * но не независимость носителя и не истинность фактов. В отчёт не попадают
 * абсолютные пути, значения payload и секреты.
 *
 *   $restore = new RitaMirrorPointRestore($root);
 *   $plan    = $restore->plan(['at' => 1700000050]);       // или ['epoch'=>…,'sequence'=>…]
 *   $report  = $restore->restore(['at' => 1700000050]);    // сверка и переключение
 */
final class RitaMirrorPointRestore
{
    public const SCHEMA = 'rita-mirror-point-restore/1';
    public const PLAN_SCHEMA = 'rita-mirror-point/1';

    public function __construct(
        private string $root,
        private ?string $sourceId = null,
        private ?string $scope = null,
    ) {
        if (trim($root) === '') throw new InvalidArgumentException('Не указан каталог цели.');
    }

    public function root(): string { return $this->root; }

    /** @return array<string,mixed> */
    public function journal(): array
    {
        return (new RitaMirrorJournal($this->root))->timeline();
    }

    /**
     * Построить точку восстановления без записи. Опции:
     *   at       — момент времени (unix, секунды), выбирается последняя ревизия не позже;
     *   epoch, sequence — точная ревизия (оба обязательны в паре или sequence при текущей эпохе).
     *
     * @param array{at?:int|string,epoch?:string,sequence?:int|string} $options
     * @return array<string,mixed>
     */
    public function plan(array $options = []): array
    {
        $timeline = $this->journal();
        $entries = $timeline['entries'];
        $explicit = $this->explicitPoint($options, $entries);
        $point = $this->point($options, $explicit);

        $report = [
            'schemaVersion' => self::PLAN_SCHEMA,
            'status' => 'not-reachable',
            'reachable' => false,
            'reasonCode' => null,
            'point' => $point['value'],
            'selected' => null,
            'skipped' => [],
            'verified' => null,
            'journal' => [
                'present' => $timeline['present'],
                'entries' => $timeline['count'],
                'legacyEntries' => count(array_filter($entries, static fn(array $e): bool => ($e['source'] ?? '') === 'manifest')),
                'invalidLines' => $timeline['invalidLines'],
            ],
            'conflicts' => $timeline['conflicts'],
        ];
        if ($point['error'] !== null) {
            $report['status'] = $point['error']['status'];
            $report['reasonCode'] = $point['error']['reasonCode'];
            return $report;
        }
        if ($entries === []) {
            $report['status'] = 'journal-empty';
            $report['reasonCode'] = 'journal-empty';
            return $report;
        }

        if ($explicit !== null) {
            $candidates = [$explicit];
        } else {
            $at = (int)$point['value']['at'];
            $beforeOrAt = array_values(array_filter($entries, static fn(array $e): bool => is_int($e['timestamp'] ?? null) && (int)$e['timestamp'] <= $at));
            if ($beforeOrAt === []) {
                $report['status'] = 'not-reachable';
                $report['reasonCode'] = 'point-before-first';
                return $report;
            }
            // Перебираем все ревизии не позже точки, от новой к старой: недоступная,
            // конфликтная или испорченная попадает в skipped с причиной, а не исчезает.
            $candidates = array_reverse($beforeOrAt);
        }

        foreach ($candidates as $entry) {
            $verification = $this->verifyRevision($entry);
            if (($entry['conflict'] ?? false) === true) {
                $verification = ['result' => 'mismatch', 'reasonCode' => 'journal-conflict'] + $verification;
            }
            if ($verification['result'] === 'match') {
                $report['status'] = 'reachable';
                $report['reachable'] = true;
                $report['reasonCode'] = null;
                $report['selected'] = $this->selection($entry, $verification);
                $report['verified'] = $verification;
                return $report;
            }
            $report['skipped'][] = [
                'epoch' => (string)$entry['epoch'],
                'sequence' => (string)$entry['sequence'],
                'timestamp' => is_int($entry['timestamp'] ?? null) ? $entry['timestamp'] : null,
                'hash' => $entry['hash'] ?? null,
                'reasonCode' => (string)($verification['reasonCode'] ?? 'integrity-mismatch'),
            ];
        }

        $report['status'] = 'integrity-failed';
        $report['reasonCode'] = $report['skipped'] === [] ? 'no-usable-revision' : (string)$report['skipped'][0]['reasonCode'];
        return $report;
    }

    /**
     * Восстановить точку: построить план, сверить выбранную ревизию до переключения
     * и только затем атомарно заменить `current.json`.
     *
     * @param array{at?:int|string,epoch?:string,sequence?:int|string} $options
     * @return array<string,mixed>
     */
    public function restore(array $options = []): array
    {
        $plan = $this->plan($options);
        $before = $this->current();
        $report = [
            'schemaVersion' => self::SCHEMA,
            'status' => 'not-reachable',
            'ok' => false,
            'reasonCode' => $plan['reasonCode'],
            'point' => $plan['point'],
            'selected' => $plan['selected'],
            'skipped' => $plan['skipped'],
            'verified' => $plan['verified'],
            'journal' => $plan['journal'],
            'conflicts' => $plan['conflicts'],
            'before' => $before,
            'after' => $before,
            'switch' => ['performed' => false, 'code' => 'not-performed'],
            'postVerify' => null,
        ];
        if ($plan['reachable'] !== true || !is_array($plan['selected'])) {
            $report['status'] = in_array($plan['status'], ['integrity-failed', 'invalid-target'], true) ? $plan['status'] : 'not-reachable';
            return $report;
        }

        $selected = $plan['selected'];
        if ($before !== null
            && $before['epoch'] === $selected['epoch']
            && $before['sequence'] === $selected['sequence']
            && hash_equals((string)$before['hash'], (string)$selected['hash'])) {
            $report['status'] = 'restored';
            $report['ok'] = true;
            $report['switch'] = ['performed' => false, 'code' => 'already-current'];
            $report['postVerify'] = $this->postVerify($selected);
            $report['after'] = $this->current();
            if (($report['postVerify']['result'] ?? null) !== 'match') {
                $report['status'] = 'switch-failed';
                $report['ok'] = false;
                $report['reasonCode'] = 'post-switch-verify-failed';
            }
            return $report;
        }

        try {
            $this->writeCurrent($selected);
            $report['switch'] = ['performed' => true, 'code' => null];
        } catch (Throwable) {
            $report['status'] = 'switch-failed';
            $report['reasonCode'] = 'current-write-failed';
            $report['after'] = $this->current();
            return $report;
        }

        $report['after'] = $this->current();
        $report['postVerify'] = $this->postVerify($selected);
        if (($report['postVerify']['result'] ?? null) === 'match'
            && ($report['after']['epoch'] ?? null) === $selected['epoch']
            && (string)($report['after']['sequence'] ?? '') === (string)$selected['sequence']
            && hash_equals((string)($report['after']['hash'] ?? ''), (string)$selected['hash'])) {
            $report['status'] = 'restored';
            $report['ok'] = true;
            $report['reasonCode'] = null;
            return $report;
        }
        $report['status'] = 'switch-failed';
        $report['reasonCode'] = (string)($report['postVerify']['reasonCode'] ?? 'post-switch-verify-failed');
        return $report;
    }

    /**
     * Полная сверка конкретной ревизии по её manifest и точным байтам. Сверка идёт до
     * переключения, поэтому не зависит от текущего `current.json`.
     *
     * @param array<string,mixed> $entry
     * @return array<string,mixed>
     */
    public function verifyRevision(array $entry): array
    {
        $epoch = (string)($entry['epoch'] ?? '');
        $sequence = (string)($entry['sequence'] ?? '');
        $empty = ['result' => 'unavailable', 'reasonCode' => 'revision-missing', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null, 'totalObjects' => 0, 'checkedObjects' => 0, 'version' => null];
        if (preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) !== 1 || $epoch === '.' || $epoch === '..'
            || preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1) {
            return ['reasonCode' => 'invalid-revision'] + $empty;
        }
        try {
            $token = RitaMirrorAccess::required($this->root) ? RitaMirrorAccess::tokenFromEnv() : null;
            if (!RitaMirrorAccess::authorize($this->root, $token)) {
                return ['reasonCode' => 'access-denied'] + $empty;
            }
        } catch (Throwable) {
            return ['reasonCode' => 'access-config-invalid'] + $empty;
        }
        $base = rtrim($this->root, '/') . '/revisions/' . $epoch . '/' . $sequence;
        if (!is_dir($base)) return $empty;
        $bytes = @file_get_contents($base . '/manifest.json');
        if ($bytes === false) return ['reasonCode' => 'manifest-missing'] + $empty;
        try {
            $manifest = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return ['reasonCode' => 'manifest-unreadable'] + $empty;
        }
        if (!is_array($manifest)
            || !in_array($manifest['schemaVersion'] ?? null, RitaMirrorSampledVerify::MANIFESTS, true)
            || ($manifest['revision']['epoch'] ?? null) !== $epoch
            || (string)($manifest['revision']['sequence'] ?? '') !== $sequence
            || !is_array($manifest['objects'] ?? null)
            || count($manifest['objects']) === 0) {
            return ['reasonCode' => 'invalid-manifest'] + $empty;
        }
        $source = is_array($manifest['source'] ?? null) ? $manifest['source'] : [];
        if (($this->sourceId !== null && (string)($source['id'] ?? '') !== $this->sourceId)
            || ($this->scope !== null && (string)($source['scope'] ?? '') !== $this->scope)) {
            return ['reasonCode' => 'invalid-manifest'] + $empty;
        }
        $manifestEncryption = $manifest['encryption'] ?? null;
        if ($manifestEncryption !== null && (!is_array($manifestEncryption)
            || ($manifestEncryption['algorithm'] ?? null) !== RitaMirrorCipher::ALGORITHM
            || !is_string($manifestEncryption['keyId'] ?? null)
            || preg_match('/^sha256:[a-f0-9]{64}$/', $manifestEncryption['keyId']) !== 1)) {
            return ['reasonCode' => 'invalid-manifest'] + $empty;
        }
        $cipher = null;
        if ($manifestEncryption !== null) {
            try {
                $cipher = RitaMirrorCipher::fromEnv();
            } catch (Throwable) {
                return ['reasonCode' => 'key-invalid'] + $empty;
            }
            if ($cipher === null) return ['reasonCode' => 'key-required'] + $empty;
            if (!hash_equals((string)$manifestEncryption['keyId'], $cipher->keyId())) {
                return ['reasonCode' => 'key-mismatch'] + $empty;
            }
        }
        $entries = [];
        $size = 0;
        foreach ($manifest['objects'] as $object) {
            $id = is_array($object) ? ($object['id'] ?? null) : null;
            $objectSize = is_array($object) ? (string)($object['size'] ?? '') : '';
            $objectHash = is_array($object) ? (string)($object['hash'] ?? '') : '';
            if (!is_string($id) || preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) !== 1 || $id === '.' || $id === '..'
                || preg_match('/^[0-9]{1,20}$/', $objectSize) !== 1
                || preg_match('/^sha256:[a-f0-9]{64}$/', $objectHash) !== 1
                || isset($entries[$id])) {
                return ['reasonCode' => 'invalid-manifest'] + $empty;
            }
            $encryption = is_array($object) ? ($object['encryption'] ?? null) : null;
            if ($encryption !== null) {
                if (!is_array($encryption)
                    || ($encryption['algorithm'] ?? null) !== RitaMirrorCipher::ALGORITHM
                    || preg_match('/^[0-9]{1,20}$/', (string)($encryption['storedSize'] ?? '')) !== 1
                    || preg_match('/^sha256:[a-f0-9]{64}$/', (string)($encryption['storedHash'] ?? '')) !== 1
                    || $manifestEncryption === null) {
                    return ['reasonCode' => 'invalid-manifest'] + $empty;
                }
                $entries[$id] = [
                    'id' => $id,
                    'size' => $objectSize,
                    'hash' => $objectHash,
                    'encrypted' => true,
                    'storedSize' => (string)$encryption['storedSize'],
                    'storedHash' => (string)$encryption['storedHash'],
                ];
            } else {
                if ($manifestEncryption !== null) return ['reasonCode' => 'invalid-manifest'] + $empty;
                $entries[$id] = ['id' => $id, 'size' => $objectSize, 'hash' => $objectHash, 'encrypted' => false];
            }
            $size += (int)$objectSize;
        }
        ksort($entries, SORT_STRING);
        $entries = array_values($entries);
        $rootHash = RitaMirrorSampledVerify::rootHash($entries);
        if (!hash_equals($rootHash, (string)($manifest['hash'] ?? ''))) {
            return ['result' => 'mismatch', 'reasonCode' => 'manifest-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null, 'totalObjects' => count($entries), 'checkedObjects' => 0, 'version' => $source['version'] ?? null];
        }
        if (($entry['source'] ?? '') === 'journal'
            && ((string)($entry['hash'] ?? '') !== $rootHash || (int)($entry['objectCount'] ?? 0) !== count($entries))) {
            return ['result' => 'mismatch', 'reasonCode' => 'journal-manifest-conflict', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $rootHash, 'totalObjects' => count($entries), 'checkedObjects' => 0, 'version' => $source['version'] ?? null];
        }
        $checked = 0;
        foreach ($entries as $object) {
            $payload = @file_get_contents($base . '/objects/' . $object['id']);
            if ($payload === false) {
                return ['result' => 'unavailable', 'reasonCode' => 'object-missing', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $rootHash, 'totalObjects' => count($entries), 'checkedObjects' => $checked, 'version' => $source['version'] ?? null];
            }
            $plain = $payload;
            if ($object['encrypted'] === true) {
                if ((string)strlen($payload) !== (string)$object['storedSize']
                    || !hash_equals((string)$object['storedHash'], 'sha256:' . hash('sha256', $payload))) {
                    return ['result' => 'mismatch', 'reasonCode' => 'stored-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $rootHash, 'totalObjects' => count($entries), 'checkedObjects' => $checked, 'version' => $source['version'] ?? null];
                }
                try {
                    $plain = $cipher->decrypt($payload);
                } catch (Throwable) {
                    return ['result' => 'mismatch', 'reasonCode' => 'decryption-failed', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $rootHash, 'totalObjects' => count($entries), 'checkedObjects' => $checked, 'version' => $source['version'] ?? null];
                }
            }
            if ((string)strlen($plain) !== (string)$object['size']
                || !hash_equals((string)$object['hash'], 'sha256:' . hash('sha256', $plain))) {
                return ['result' => 'mismatch', 'reasonCode' => 'payload-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $rootHash, 'totalObjects' => count($entries), 'checkedObjects' => $checked, 'version' => $source['version'] ?? null];
            }
            $checked++;
        }
        return [
            'result' => 'match',
            'reasonCode' => null,
            'epoch' => $epoch,
            'sequence' => $sequence,
            'hash' => $rootHash,
            'totalObjects' => count($entries),
            'checkedObjects' => $checked,
            'size' => $size,
            'encryption' => $manifestEncryption['keyId'] ?? null,
            'version' => is_string($source['version'] ?? null) ? (string)$source['version'] : null,
        ];
    }

    /**
     * Точная ревизия из опций, если указана. `sequence` без `epoch` берёт текущую эпоху.
     *
     * @param array{at?:int|string,epoch?:string,sequence?:int|string} $options
     * @param list<array<string,mixed>> $entries
     * @return array<string,mixed>|null
     */
    private function explicitPoint(array $options, array $entries): ?array
    {
        if (!array_key_exists('epoch', $options) && !array_key_exists('sequence', $options)) return null;
        $epoch = array_key_exists('epoch', $options) ? (string)$options['epoch'] : (string)($this->current()['epoch'] ?? '');
        $sequence = array_key_exists('sequence', $options) ? (string)$options['sequence'] : '';
        foreach ($entries as $entry) {
            if ((string)$entry['epoch'] === $epoch && (string)$entry['sequence'] === $sequence) return $entry;
        }
        return [
            'epoch' => $epoch,
            'sequence' => $sequence,
            'timestamp' => null,
            'hash' => null,
            'objectCount' => 0,
            'available' => false,
            'conflict' => false,
            'source' => 'manifest',
            'missing' => true,
        ];
    }

    /**
     * @param array{at?:int|string,epoch?:string,sequence?:int|string} $options
     * @param array<string,mixed>|null $explicit
     * @return array{value:array<string,mixed>,error:?array{status:string,reasonCode:string}}
     */
    private function point(array $options, ?array $explicit): array
    {
        if ($explicit !== null) {
            $value = ['type' => 'revision', 'at' => null, 'epoch' => (string)$explicit['epoch'], 'sequence' => (string)$explicit['sequence']];
            if (($explicit['missing'] ?? false) === true) {
                return ['value' => $value, 'error' => ['status' => 'not-reachable', 'reasonCode' => 'revision-missing']];
            }
            if (($explicit['conflict'] ?? false) === true) {
                return ['value' => $value, 'error' => ['status' => 'integrity-failed', 'reasonCode' => 'journal-conflict']];
            }
            if (($explicit['available'] ?? false) !== true) {
                return ['value' => $value, 'error' => ['status' => 'integrity-failed', 'reasonCode' => 'revision-unavailable']];
            }
            return ['value' => $value, 'error' => null];
        }
        if (!array_key_exists('at', $options)) {
            return ['value' => ['type' => 'time', 'at' => null, 'epoch' => null, 'sequence' => null], 'error' => ['status' => 'invalid-target', 'reasonCode' => 'point-required']];
        }
        $raw = $options['at'];
        if (!is_int($raw) && !(is_string($raw) && preg_match('/^[0-9]{1,20}$/', $raw) === 1)) {
            return ['value' => ['type' => 'time', 'at' => null, 'epoch' => null, 'sequence' => null], 'error' => ['status' => 'invalid-target', 'reasonCode' => 'invalid-point']];
        }
        $at = max(0, (int)$raw);
        return ['value' => ['type' => 'time', 'at' => $at, 'epoch' => null, 'sequence' => null], 'error' => null];
    }

    /** @return array<string,mixed>|null */
    private function current(): ?array
    {
        $bytes = @file_get_contents(rtrim($this->root, '/') . '/current.json');
        if ($bytes === false) return null;
        $row = json_decode($bytes, true);
        if (!is_array($row)) return null;
        $epoch = (string)($row['epoch'] ?? '');
        $sequence = (string)($row['sequence'] ?? '');
        $hash = (string)($row['hash'] ?? '');
        if (preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) !== 1
            || preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1
            || preg_match('/^sha256:[a-f0-9]{64}$/', $hash) !== 1) {
            return null;
        }
        return [
            'epoch' => $epoch,
            'sequence' => $sequence,
            'hash' => $hash,
            'version' => is_string($row['version'] ?? null) ? (string)$row['version'] : null,
            'encryption' => is_string($row['encryption'] ?? null) ? (string)$row['encryption'] : null,
        ];
    }

    /** @param array<string,mixed> $selected */
    private function writeCurrent(array $selected): void
    {
        $state = [
            'epoch' => (string)$selected['epoch'],
            'sequence' => (string)$selected['sequence'],
            'hash' => (string)$selected['hash'],
            'version' => (string)($selected['version'] ?? 'unknown'),
            'encryption' => is_string($selected['encryption'] ?? null) ? (string)$selected['encryption'] : null,
        ];
        $bytes = json_encode($state, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $file = rtrim($this->root, '/') . '/current.json';
        $tmp = $file . '.tmp-' . bin2hex(random_bytes(6));
        if (@file_put_contents($tmp, $bytes) !== strlen($bytes)) { @unlink($tmp); throw new RuntimeException('Не удалось записать состояние цели.'); }
        @chmod($tmp, 0600);
        if (!@rename($tmp, $file)) { @unlink($tmp); throw new RuntimeException('Не удалось опубликовать состояние цели.'); }
    }

    /** @param array<string,mixed> $selected */
    private function postVerify(array $selected): array
    {
        $result = (new RitaMirrorSampledVerify())->verify($this->root, ['mode' => 'full']);
        return [
            'result' => $result['result'] ?? 'unavailable',
            'reasonCode' => $result['reasonCode'] ?? null,
            'epoch' => $result['epoch'] ?? null,
            'sequence' => $result['sequence'] ?? null,
            'hash' => $result['hash'] ?? null,
            'totalObjects' => (int)($result['totalObjects'] ?? 0),
            'checkedObjects' => (int)($result['checkedObjects'] ?? 0),
            'matchesSelected' => ($result['result'] ?? null) === 'match'
                && (string)($result['epoch'] ?? '') === (string)$selected['epoch']
                && (string)($result['sequence'] ?? '') === (string)$selected['sequence']
                && hash_equals((string)($result['hash'] ?? ''), (string)$selected['hash']),
        ];
    }

    /**
     * @param array<string,mixed> $entry
     * @param array<string,mixed> $verification
     * @return array<string,mixed>
     */
    private function selection(array $entry, array $verification): array
    {
        return [
            'epoch' => (string)$entry['epoch'],
            'sequence' => (string)$entry['sequence'],
            'timestamp' => is_int($entry['timestamp'] ?? null) ? $entry['timestamp'] : null,
            'hash' => (string)$verification['hash'],
            'objectCount' => (int)$verification['totalObjects'],
            'encryption' => $verification['encryption'] ?? null,
            'version' => $verification['version'] ?? null,
            'source' => (string)($entry['source'] ?? 'manifest'),
        ];
    }
}
