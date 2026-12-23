<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorAccess.php';
require_once __DIR__ . '/RitaMirrorMask.php';
require_once __DIR__ . '/RitaMirrorBudget.php';

/**
 * Минимальная цель расписания: снимок памяти и его сверка по manifest `rita-mirror/1`.
 * Это одна цель репликации, а не резервная копия и не доказательство независимости носителей.
 * Формат manifest совпадает с договором этапа 02; полный слой зеркала появится отдельно.
 *
 *   replicate($snapshot, $now) — атомарно записать новый снимок и manifest, прежние не затирать.
 *   verify()                   — пересчитать hash точных байтов и сравнить с manifest.
 */
final class RitaMirrorScheduleTarget
{
    public function __construct(
        private string $root,
        private string $sourceId = 'rita-server',
        private string $scope = 'server-memory',
        private string $epoch = 'epoch-1',
    ) {
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $sourceId) || $sourceId === '.' || $sourceId === '..') throw new InvalidArgumentException('Недопустимый source id.');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) || $epoch === '.' || $epoch === '..') throw new InvalidArgumentException('Недопустимая эпоха.');
    }

    public function root(): string { return $this->root; }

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

    private static function hashBytes(string $bytes): string
    {
        return 'sha256:' . hash('sha256', $bytes);
    }

    private static function readJson(string $file): array
    {
        $bytes = @file_get_contents($file);
        if ($bytes === false) throw new RuntimeException('Файл manifest недоступен.');
        $data = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) throw new RuntimeException('Manifest имеет неверный вид.');
        return $data;
    }

    private function directory(string $path): string
    {
        if (!is_dir($path) && !mkdir($path, 0700, true) && !is_dir($path)) throw new RuntimeException('Не удалось создать каталог цели.');
        return $path;
    }

    private static function atomicWrite(string $file, string $bytes): void
    {
        $tmp = $file . '.tmp-' . bin2hex(random_bytes(6));
        if (file_put_contents($tmp, $bytes) !== strlen($bytes)) { @unlink($tmp); throw new RuntimeException('Не удалось записать файл цели.'); }
        @chmod($tmp, 0600);
        if (!rename($tmp, $file)) { @unlink($tmp); throw new RuntimeException('Не удалось опубликовать файл цели.'); }
    }

    private function current(): ?array
    {
        $file = $this->root . '/current.json';
        if (!is_file($file)) return null;
        try { return self::readJson($file); } catch (Throwable) { return null; }
    }

    private function nextSequence(?array $current): int
    {
        $max = (int)($current['sequence'] ?? 0);
        $dir = $this->root . '/revisions/' . $this->epoch;
        foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $name) {
            if (preg_match('/^[1-9][0-9]{0,19}$/', $name)) $max = max($max, (int)$name);
        }
        return $max + 1;
    }

    /**
     * Записать снимок. Повтор с тем же содержимым не создаёт новую ревизию.
     *
     * Стоимость ограничивается бюджетом (`maxBytes`, `maxObjectBytes`, `maxSeconds`;
     * опции или окружение `MIR_RITA_MIRROR_SNAPSHOT_*`). Превышение отклоняет снимок до
     * записи, а измеренная стоимость возвращается в `cost`.
     *
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public function replicate(array $snapshot, ?int $now = null, ?string $sourceVersion = null, array $options = []): array
    {
        $now ??= time();
        $budget = new RitaMirrorBudget(
            RitaMirrorBudget::resolve($options, 'MIR_RITA_MIRROR_SNAPSHOT_', ['maxSeconds' => RitaMirrorBudget::DEFAULT_SNAPSHOT_SECONDS]),
            is_callable($options['clock'] ?? null) ? $options['clock'] : null,
        );
        if ($budget->timeLimitReached()) {
            $budget->note('max-seconds');
            return $this->rejected('snapshot-time-limit', $budget);
        }
        RitaMirrorAccess::assertAuthorized($this->root, RitaMirrorAccess::required($this->root) ? RitaMirrorAccess::tokenFromEnv() : null);
        $masked = RitaMirrorMask::maskSnapshot($snapshot);
        $snapshot = $masked['snapshot'];
        $bytes = self::canonicalJson($snapshot);
        $objectHash = self::hashBytes($bytes);
        $size = (string)strlen($bytes);
        $budget->addObject();
        $budget->addBytes(strlen($bytes));
        if ($budget->objectTooLarge(strlen($bytes))) {
            $budget->note('max-object-bytes');
            return $this->rejected('snapshot-object-too-large', $budget);
        }
        if ($budget->bytesLimitReached() || $budget->timeLimitReached()) {
            $budget->note($budget->timeLimitReached() ? 'max-seconds' : 'max-bytes');
            return $this->rejected($budget->reason() === 'max-seconds' ? 'snapshot-time-limit' : 'snapshot-bytes-limit', $budget);
        }
        $rootLine = 'snapshot ' . $size . ' ' . $objectHash . "\n";
        $rootHash = self::hashBytes($rootLine);
        $sourceVersion ??= 'unknown';
        $current = $this->current();
        if (($current['hash'] ?? null) === $rootHash && ($current['version'] ?? null) === $sourceVersion) {
            return ['status' => 'unchanged', 'reasonCode' => null, 'epoch' => (string)$current['epoch'], 'sequence' => (string)$current['sequence'], 'hash' => $rootHash, 'objectCount' => 1, 'cost' => $budget->report()];
        }
        $sequence = $this->nextSequence($current);
        $manifest = [
            'schemaVersion' => 'rita-mirror/1',
            'source' => ['id' => $this->sourceId, 'scope' => $this->scope, 'version' => $sourceVersion],
            'revision' => ['epoch' => $this->epoch, 'sequence' => (string)$sequence],
            'timestamp' => gmdate('Y-m-d\TH:i:s', $now) . '.000Z',
            'hash' => $rootHash,
            'objects' => [['id' => 'snapshot', 'size' => $size, 'hash' => $objectHash]],
            'status' => 'complete',
            'masking' => [
                'policy' => RitaMirrorMask::SCHEMA,
                'sensitiveFields' => $masked['fields'],
                'maskedValues' => $masked['maskedValues'],
            ],
        ];
        $manifestBytes = json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $dir = $this->directory($this->root . '/revisions/' . $this->epoch);
        $tmp = $dir . '/.tmp-' . bin2hex(random_bytes(8));
        $this->directory($tmp . '/objects');
        self::atomicWrite($tmp . '/objects/snapshot', $bytes);
        self::atomicWrite($tmp . '/manifest.json', $manifestBytes);
        $final = $dir . '/' . $sequence;
        if (is_dir($final)) { self::remove($tmp); throw new RuntimeException('Ревизия уже существует.'); }
        if (!rename($tmp, $final)) { self::remove($tmp); throw new RuntimeException('Не удалось опубликовать ревизию.'); }
        self::atomicWrite($this->root . '/current.json', json_encode(['epoch' => $this->epoch, 'sequence' => (string)$sequence, 'hash' => $rootHash, 'version' => $sourceVersion], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
        RitaMirrorJournal::append($this->root, [
            'epoch' => $this->epoch,
            'sequence' => (string)$sequence,
            'timestamp' => $now,
            'hash' => $rootHash,
            'objectCount' => 1,
            'size' => strlen($bytes),
        ]);
        return ['status' => 'complete', 'reasonCode' => null, 'epoch' => $this->epoch, 'sequence' => (string)$sequence, 'hash' => $rootHash, 'objectCount' => 1, 'cost' => $budget->report()];
    }

    /** @return array<string,mixed> */
    private function rejected(string $reason, RitaMirrorBudget $budget): array
    {
        $current = $this->current();
        return [
            'status' => 'rejected',
            'reasonCode' => $reason,
            'epoch' => (string)($current['epoch'] ?? $this->epoch),
            'sequence' => (string)($current['sequence'] ?? ''),
            'hash' => null,
            'objectCount' => 0,
            'cost' => $budget->report(),
        ];
    }

    /**
     * Сверить текущую ревизию по manifest и точным байтам.
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public function verify(array $options = []): array
    {
        try {
            $token = RitaMirrorAccess::required($this->root) ? RitaMirrorAccess::tokenFromEnv() : null;
            if (!RitaMirrorAccess::authorize($this->root, $token)) {
                return ['result' => 'unavailable', 'reasonCode' => 'access-denied', 'epoch' => null, 'sequence' => null, 'hash' => null];
            }
        } catch (Throwable) {
            return ['result' => 'unavailable', 'reasonCode' => 'access-config-invalid', 'epoch' => null, 'sequence' => null, 'hash' => null];
        }
        $current = $this->current();
        if ($current === null) return ['result' => 'unavailable', 'reasonCode' => 'no-snapshot', 'epoch' => null, 'sequence' => null, 'hash' => null];
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) || !preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence)) {
            return ['result' => 'mismatch', 'reasonCode' => 'invalid-current', 'epoch' => null, 'sequence' => null, 'hash' => null];
        }
        $base = $this->root . '/revisions/' . $epoch . '/' . $sequence;
        try { $manifest = self::readJson($base . '/manifest.json'); }
        catch (Throwable) { return ['result' => 'unavailable', 'reasonCode' => 'manifest-missing', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null]; }
        $objects = $manifest['objects'] ?? null;
        if (($manifest['schemaVersion'] ?? null) !== 'rita-mirror/1'
            || ($manifest['source']['id'] ?? null) !== $this->sourceId
            || ($manifest['source']['scope'] ?? null) !== $this->scope
            || ($manifest['revision']['epoch'] ?? null) !== $epoch
            || (string)($manifest['revision']['sequence'] ?? '') !== $sequence
            || !is_array($objects) || count($objects) !== 1 || ($objects[0]['id'] ?? null) !== 'snapshot') {
            return ['result' => 'mismatch', 'reasonCode' => 'invalid-manifest', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null];
        }
        $size = (string)($objects[0]['size'] ?? '');
        $objectHash = (string)($objects[0]['hash'] ?? '');
        if (!preg_match('/^[0-9]{1,20}$/', $size) || !preg_match('/^sha256:[a-f0-9]{64}$/', $objectHash)) {
            return ['result' => 'mismatch', 'reasonCode' => 'invalid-manifest', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null];
        }
        $bytes = @file_get_contents($base . '/objects/snapshot');
        if ($bytes === false) return ['result' => 'unavailable', 'reasonCode' => 'object-missing', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => null];
        if ((string)strlen($bytes) !== $size || self::hashBytes($bytes) !== $objectHash) {
            return ['result' => 'mismatch', 'reasonCode' => 'payload-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $objectHash];
        }
        $expectedRoot = self::hashBytes('snapshot ' . $size . ' ' . $objectHash . "\n");
        if (!hash_equals($expectedRoot, (string)($manifest['hash'] ?? ''))) {
            return ['result' => 'mismatch', 'reasonCode' => 'manifest-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $objectHash];
        }
        if (!hash_equals($expectedRoot, (string)($current['hash'] ?? ''))) {
            return ['result' => 'mismatch', 'reasonCode' => 'current-hash-mismatch', 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $objectHash];
        }
        return ['result' => 'match', 'reasonCode' => null, 'epoch' => $epoch, 'sequence' => $sequence, 'hash' => $objectHash];
    }

    private static function remove(string $path): void
    {
        if (!is_dir($path) || is_link($path)) return;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
            if ($entry->isDir() && !$entry->isLink()) rmdir($entry->getPathname()); else unlink($entry->getPathname());
        }
        rmdir($path);
    }
}
