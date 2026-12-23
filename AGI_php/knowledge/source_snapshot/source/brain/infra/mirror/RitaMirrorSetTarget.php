<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorAccess.php';
require_once __DIR__ . '/RitaMirrorCipher.php';
require_once __DIR__ . '/RitaMirrorMask.php';
require_once __DIR__ . '/RitaMirrorBudget.php';

/**
 * Набор объектов зеркала памяти Риты: manifest `rita-mirror-set/1` с перечнем объектов.
 * В отличие от минимальной цели `RitaMirrorScheduleTarget` (один объект `snapshot`),
 * здесь большой снимок делится на именованные объекты, поэтому сверку можно проводить
 * выборочно. Это одна цель репликации, а не резервная копия и не доказательство
 * независимости носителей.
 *
 *   fromSnapshot($snapshot) — разложить снимок Риты на объекты (таблица — отдельный объект).
 *   replicate($objects, $now, $version) — атомарно записать ревизию и manifest, прежние не затирать.
 *   verify($options)        — полная или выборочная сверка через RitaMirrorSampledVerify.
 */
final class RitaMirrorSetTarget
{
    private RitaMirrorSampledVerify $verifier;
    private ?RitaMirrorCipher $cipher;
    private ?string $token;

    public function __construct(
        private string $root,
        private string $sourceId = 'rita-server',
        private string $scope = 'server-memory',
        private string $epoch = 'epoch-1',
        ?RitaMirrorCipher $cipher = null,
        ?string $token = null,
    ) {
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $sourceId) || $sourceId === '.' || $sourceId === '..') throw new InvalidArgumentException('Недопустимый source id.');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) || $epoch === '.' || $epoch === '..') throw new InvalidArgumentException('Недопустимая эпоха.');
        $this->verifier = new RitaMirrorSampledVerify();
        $this->cipher = $cipher ?? RitaMirrorCipher::fromEnv();
        $this->token = $token ?? (RitaMirrorAccess::required($root) ? RitaMirrorAccess::tokenFromEnv() : null);
    }

    public function root(): string { return $this->root; }

    /**
     * Таблицы снимка становятся отдельными объектами `table.<имя>`, остальные верхние
     * ключи — объектами с тем же именем. Так выборка проверяет часть базы знаний, а не
     * один огромный JSON.
     *
     * По умолчанию персональные и секретные поля заменяются маркером (`RitaMirrorMask`):
     * зеркало хранит знания, но не открытые почту, телефон, снимок или токен. Отключить
     * маскирование можно только явно — `mask: false` — для цели, где утечка допустима
     * по договору; на настоящем пути (рабочий процесс и CLI) используется умолчание.
     *
     * @return array<string,array>
     */
    public static function fromSnapshot(array $snapshot, bool $mask = true): array
    {
        if ($mask) $snapshot = RitaMirrorMask::maskSnapshot($snapshot)['snapshot'];
        $objects = [];
        $valid = static fn(mixed $id): bool => is_string($id) && $id !== '.' && $id !== '..' && preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) === 1;
        foreach ($snapshot as $key => $value) {
            if ($key === 'tables' && is_array($value)) {
                foreach ($value as $table => $rows) {
                    $id = 'table.' . (string)$table;
                    if ($valid($id)) $objects[$id] = $rows;
                }
                continue;
            }
            if ($valid($key)) $objects[(string)$key] = $value;
        }
        if ($objects === []) $objects['snapshot'] = $snapshot;
        ksort($objects, SORT_STRING);
        return $objects;
    }

    private static function canonicalJson(mixed $value): string
    {
        // Снимок вырос (таблицы проектирования): разбор не должен упираться в 128 МБ.
        if ((int)ini_get('memory_limit') > 0 && (int)ini_get('memory_limit') < 512) ini_set('memory_limit', '512M');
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

    /**
     * Отпечаток набора без записи: тот же корневой hash, который попадёт в manifest
     * после `replicate()`. Нужен бутстрапу, чтобы сравнить два чтения источника и
     * понять, изменилось ли содержимое на стыке.
     *
     * @param array<string,mixed> $objects
     */
    public static function fingerprint(array $objects): string
    {
        $entries = [];
        foreach ($objects as $id => $value) {
            $payload = self::canonicalJson($value);
            $entries[] = ['id' => (string)$id, 'size' => strlen($payload), 'hash' => self::hashBytes($payload)];
        }
        return RitaMirrorSampledVerify::rootHash($entries);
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
        if (!is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) throw new RuntimeException('Не удалось создать каталог цели.');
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
     * Записать набор. Повтор с тем же содержимым не создаёт новую ревизию.
     *
     * Стоимость ограничивается бюджетом (`maxObjects`, `maxBytes`, `maxObjectBytes`,
     * `maxSeconds`; пределы можно задать опциями или окружением `MIR_RITA_MIRROR_SNAPSHOT_*`).
     * При превышении снимок отклоняется до записи (`status=rejected`), рабочий процесс не
     * зависает на огромном наборе. Измеренная стоимость возвращается в `cost`.
     *
     * @param array<string,mixed> $objects
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public function replicate(array $objects, ?int $now = null, ?string $sourceVersion = null, array $options = []): array
    {
        $now ??= time();
        $budget = new RitaMirrorBudget(
            RitaMirrorBudget::resolve($options, 'MIR_RITA_MIRROR_SNAPSHOT_', ['maxSeconds' => RitaMirrorBudget::DEFAULT_SNAPSHOT_SECONDS]),
            is_callable($options['clock'] ?? null) ? $options['clock'] : null,
        );
        $normalized = [];
        foreach ($objects as $id => $value) {
            $id = (string)$id;
            if ($id === '.' || $id === '..' || preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) !== 1) throw new InvalidArgumentException('Недопустимый идентификатор объекта.');
            if (isset($normalized[$id])) throw new InvalidArgumentException('Повторяющийся идентификатор объекта.');
            $normalized[$id] = $value;
        }
        if ($normalized === []) throw new InvalidArgumentException('Набор объектов пуст.');
        ksort($normalized, SORT_STRING);
        if ($budget->limits()['maxObjects'] > 0 && count($normalized) > $budget->limits()['maxObjects']) {
            $budget->note('max-objects');
            return $this->rejected('snapshot-objects-limit', $budget, 0);
        }
        RitaMirrorAccess::assertAuthorized($this->root, $this->token);
        $entries = [];
        $bytes = [];
        foreach ($normalized as $id => $value) {
            if ($budget->timeLimitReached()) {
                $budget->note('max-seconds');
                return $this->rejected('snapshot-time-limit', $budget, count($entries));
            }
            $payload = self::canonicalJson($value);
            $plainSize = strlen($payload);
            if ($budget->objectTooLarge($plainSize)) {
                $budget->note('max-object-bytes');
                return $this->rejected('snapshot-object-too-large', $budget, count($entries));
            }
            if ($budget->bytesLimitReached($plainSize)) {
                $budget->note('max-bytes');
                return $this->rejected('snapshot-bytes-limit', $budget, count($entries));
            }
            $budget->addObject();
            $entry = ['id' => $id, 'size' => (string)strlen($payload), 'hash' => self::hashBytes($payload)];
            if ($this->cipher === null) {
                $bytes[$id] = $payload;
                $budget->addBytes(strlen($payload));
            } else {
                $stored = $this->cipher->encrypt($payload);
                $bytes[$id] = $stored;
                $entry['encryption'] = [
                    'algorithm' => $this->cipher->algorithm(),
                    'storedSize' => (string)strlen($stored),
                    'storedHash' => self::hashBytes($stored),
                ];
                $budget->addBytes(strlen($stored));
            }
            if ($budget->bytesLimitReached()) {
                $budget->note('max-bytes');
                return $this->rejected('snapshot-bytes-limit', $budget, count($entries));
            }
            $entries[] = $entry;
        }
        $rootHash = RitaMirrorSampledVerify::rootHash($entries);
        $sourceVersion ??= 'unknown';
        $keyId = $this->cipher?->keyId();
        $current = $this->current();
        if (($current['hash'] ?? null) === $rootHash
            && ($current['version'] ?? null) === $sourceVersion
            && (array_key_exists('encryption', $current) ? $current['encryption'] : null) === $keyId) {
            return ['status' => 'unchanged', 'reasonCode' => null, 'epoch' => (string)$current['epoch'], 'sequence' => (string)$current['sequence'], 'hash' => $rootHash, 'objectCount' => count($entries), 'cost' => $budget->report()];
        }
        $sequence = $this->nextSequence($current);
        $masking = RitaMirrorMask::inspect($normalized);
        $manifest = [
            'schemaVersion' => 'rita-mirror-set/1',
            'source' => ['id' => $this->sourceId, 'scope' => $this->scope, 'version' => $sourceVersion],
            'revision' => ['epoch' => $this->epoch, 'sequence' => (string)$sequence],
            'timestamp' => gmdate('Y-m-d\TH:i:s', $now) . '.000Z',
            'hash' => $rootHash,
            'objects' => $entries,
            'status' => 'complete',
            'masking' => [
                'policy' => RitaMirrorMask::SCHEMA,
                'sensitiveFields' => $masking['fields'],
                'maskedValues' => $masking['maskedValues'],
            ],
        ];
        if ($this->cipher !== null) {
            $manifest['encryption'] = ['algorithm' => $this->cipher->algorithm(), 'keyId' => $this->cipher->keyId()];
        }
        $manifestBytes = json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $dir = $this->directory($this->root . '/revisions/' . $this->epoch);
        $tmp = $dir . '/.tmp-' . bin2hex(random_bytes(8));
        $objectsDir = $this->directory($tmp . '/objects');
        foreach ($bytes as $id => $payload) self::atomicWrite($objectsDir . '/' . $id, $payload);
        self::atomicWrite($tmp . '/manifest.json', $manifestBytes);
        $final = $dir . '/' . $sequence;
        if (is_dir($final)) { self::remove($tmp); throw new RuntimeException('Ревизия уже существует.'); }
        if (!rename($tmp, $final)) { self::remove($tmp); throw new RuntimeException('Не удалось опубликовать ревизию.'); }
        self::atomicWrite($this->root . '/current.json', json_encode(['epoch' => $this->epoch, 'sequence' => (string)$sequence, 'hash' => $rootHash, 'version' => $sourceVersion, 'encryption' => $keyId], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
        RitaMirrorJournal::append($this->root, [
            'epoch' => $this->epoch,
            'sequence' => (string)$sequence,
            'timestamp' => $now,
            'hash' => $rootHash,
            'objectCount' => count($entries),
            'size' => array_sum(array_map(static fn(array $entry): int => (int)$entry['size'], $entries)),
        ]);
        return ['status' => 'complete', 'reasonCode' => null, 'epoch' => $this->epoch, 'sequence' => (string)$sequence, 'hash' => $rootHash, 'objectCount' => count($entries), 'cost' => $budget->report()];
    }

    /**
     * Отклонённый снимок: предела достигли до записи, поэтому ни ревизия, ни current.json
     * не появляются. Возвращаются причина и измеренная стоимость, без путей и payload.
     *
     * @return array<string,mixed>
     */
    private function rejected(string $reason, RitaMirrorBudget $budget, int $objects): array
    {
        $current = $this->current();
        return [
            'status' => 'rejected',
            'reasonCode' => $reason,
            'epoch' => (string)($current['epoch'] ?? $this->epoch),
            'sequence' => (string)($current['sequence'] ?? ''),
            'hash' => null,
            'objectCount' => $objects,
            'cost' => $budget->report(),
        ];
    }

    /**
     * Сверка набора: по умолчанию полная (mode=auto и набор мал), для больших — выборка.
     * @param array{mode?:string,sampleSize?:int,seed?:string} $options
     * @return array<string,mixed>
     */
    public function verify(array $options = []): array
    {
        $options['sourceId'] = $this->sourceId;
        $options['scope'] = $this->scope;
        if ($this->token !== null && !array_key_exists('token', $options)) $options['token'] = $this->token;
        return $this->verifier->verify($this->root, $options);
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
