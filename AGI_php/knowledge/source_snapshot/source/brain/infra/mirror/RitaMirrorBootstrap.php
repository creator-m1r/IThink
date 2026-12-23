<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSetTarget.php';
require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorSampledVerify.php';

/**
 * Быстрый первичный бутстрап зеркала памяти Риты: снимок и граница журнала.
 *
 * Начальная загрузка большого зеркала не должна терять записи, сделанные в источнике
 * во время выгрузки. Бутстрап читает снимок, публикует его одной ревизией, затем ещё раз
 * читает источник и сравнивает отпечаток набора. Если содержимое изменилось, публикуется
 * следующая ревизия, и так до двух одинаковых чтений подряд. В `bootstrap.json` пишется
 * граница: отпечаток набора, версия источника и ревизия цели, на которой загрузка
 * завершилась. Записи после этой границы забирает обычная репликация.
 *
 * Повтор идемпотентен: неизменённый источник не создаёт новую ревизию, а отчёт получает
 * `status=unchanged`. Прерывание безопасно: ревизии публикуются атомарно, маркер границы
 * пишется только после стабилизации, поэтому повторный запуск продолжает с целой цели.
 * Промежуточные `.tmp-*` от прерванной публикации не считаются ревизиями.
 *
 * Это не резервная копия и не доказательство независимости носителя. Граница — отпечаток
 * содержимого и версия снимка; настоящего журнала изменений источника (последовательности
 * этапов 05–09) в этом рабочем дереве нет, поэтому догон идёт повторным чтением снимка,
 * а не потоком записей.
 *
 *   $bootstrap = new RitaMirrorBootstrap($root);
 *   $report = $bootstrap->run(
 *       fn(): array => RitaEngine::fromEnv($pdo)->snapshot(),
 *       fn(array $objects, int $at, array $options): array => $targets->replicate($objects, $at, null, $options),
 *       ['now' => time()],
 *   );
 */
final class RitaMirrorBootstrap
{
    public const SCHEMA = 'rita-mirror-bootstrap/1';
    public const FILE = 'bootstrap.json';
    public const DEFAULT_MAX_ROUNDS = 8;

    public function __construct(
        private string $root,
        private string $sourceId = 'rita-server',
        private string $scope = 'server-memory',
    ) {
        if (trim($root) === '') throw new InvalidArgumentException('Не указан каталог цели.');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $sourceId) || $sourceId === '.' || $sourceId === '..') throw new InvalidArgumentException('Недопустимый source id.');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $scope) || $scope === '.' || $scope === '..') throw new InvalidArgumentException('Недопустимая область.');
    }

    public function root(): string { return $this->root; }

    public function file(): string { return rtrim($this->root, '/') . '/' . self::FILE; }

    /** Прочитать маркер границы; испорченный или отсутствующий файл — `null`. */
    public function marker(): ?array
    {
        $bytes = @file_get_contents($this->file());
        if ($bytes === false) return null;
        $data = json_decode($bytes, true, 512);
        if (!is_array($data) || ($data['schemaVersion'] ?? null) !== self::SCHEMA) return null;
        return $data;
    }

    /**
     * Выполнить первичную загрузку.
     *
     * Опции:
     *   now          — время ревизий (unix);
     *   maxRounds    — сколько раз перечитывать источник после первой публикации;
     *   mask         — маскировать чувствительные поля (по умолчанию да);
     *   writerOptions — пределы стоимости, передаются записи;
     *   afterSnapshot(pass) — наблюдение после чтения источника (испытания);
     *   afterPublish(round, result) — наблюдение после публикации (испытания).
     *
     * @param callable(): array $snapshot — чтение снимка источника;
     * @param callable(array<string,mixed>, int, array<string,mixed>): array $writer — запись набора в цель;
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public function run(callable $snapshot, callable $writer, array $options = []): array
    {
        $now = array_key_exists('now', $options) ? (int)$options['now'] : time();
        $maxRounds = max(1, (int)($options['maxRounds'] ?? self::DEFAULT_MAX_ROUNDS));
        $mask = ($options['mask'] ?? true) !== false;
        $writerOptions = is_array($options['writerOptions'] ?? null) ? $options['writerOptions'] : [];
        $afterSnapshot = is_callable($options['afterSnapshot'] ?? null) ? $options['afterSnapshot'] : null;
        $afterPublish = is_callable($options['afterPublish'] ?? null) ? $options['afterPublish'] : null;
        $before = $this->marker();
        $startedAt = gmdate('Y-m-d\TH:i:s', $now) . '.000Z';
        $passes = 0;
        $writes = 0;
        $publishes = [];
        $sourceVersion = null;
        $target = null;

        $read = static function () use ($snapshot, $mask): array {
            $raw = $snapshot();
            if (!is_array($raw)) throw new RuntimeException('Снимок источника имеет неверный вид.');
            $objects = RitaMirrorSetTarget::fromSnapshot($raw, $mask);
            return ['snapshot' => $raw, 'objects' => $objects, 'token' => RitaMirrorSetTarget::fingerprint($objects)];
        };

        $data = $read();
        $passes++;
        if ($afterSnapshot !== null) $afterSnapshot(1);
        $boundary = $data['token'];
        $sourceVersion = self::sourceVersion($data['snapshot']);
        $result = $writer($data['objects'], $now, $writerOptions);
        $published = $this->accept($result);
        if ($published === null) {
            return $this->report('write-failed', false, 'target-write-failed', $before, null, $boundary, $sourceVersion, $passes, $writes, $publishes, $startedAt, $result);
        }
        $writes += $published;
        $target = self::targetOf($result);
        $publishes[] = self::publishLabel(1, $result, $boundary);
        if ($afterPublish !== null) $afterPublish(1, $result);

        $stable = false;
        for ($round = 2; $round <= $maxRounds + 1; $round++) {
            $next = $read();
            $passes++;
            if ($next['token'] === $boundary) {
                $stable = true;
                break;
            }
            if ($afterSnapshot !== null) $afterSnapshot($round);
            $boundary = $next['token'];
            $sourceVersion = self::sourceVersion($next['snapshot']);
            $result = $writer($next['objects'], $now + $round - 1, $writerOptions);
            $published = $this->accept($result);
            if ($published === null) {
                return $this->report('write-failed', false, 'target-write-failed', $before, $target, $boundary, $sourceVersion, $passes, $writes, $publishes, $startedAt, $result);
            }
            $writes += $published;
            $target = self::targetOf($result);
            $publishes[] = self::publishLabel($round, $result, $boundary);
            if ($afterPublish !== null) $afterPublish($round, $result);
        }

        if (!$stable) {
            return $this->report('unstable', false, 'source-kept-changing', $before, $target, $boundary, $sourceVersion, $passes, $writes, $publishes, $startedAt, null);
        }

        $journal = (new RitaMirrorJournal($this->root))->timeline();
        $confirmedAt = gmdate('Y-m-d\TH:i:s', $now + $passes - 1) . '.000Z';
        $marker = [
            'schemaVersion' => self::SCHEMA,
            'status' => 'complete',
            'source' => ['id' => $this->sourceId, 'scope' => $this->scope],
            'boundary' => [
                'token' => $boundary,
                'sourceVersion' => $sourceVersion,
                'epoch' => $target['epoch'] ?? null,
                'sequence' => $target['sequence'] ?? null,
                'hash' => $target['hash'] ?? null,
                'capturedAt' => $confirmedAt,
            ],
            'target' => $target,
            'passes' => $passes,
            'published' => $writes,
            'journal' => ['present' => $journal['present'], 'entries' => $journal['count']],
            'completedAt' => $confirmedAt,
        ];
        $unchanged = $writes === 0
            && $before !== null
            && ($before['status'] ?? null) === 'complete'
            && (string)($before['boundary']['token'] ?? '') === $boundary
            && (string)($before['target']['hash'] ?? '') === (string)($target['hash'] ?? '');
        $markerWritten = false;
        if (!$unchanged || $before === null) {
            $this->writeMarker($marker);
            $markerWritten = true;
        }
        return $this->report($unchanged ? 'unchanged' : 'complete', true, null, $before, $target, $boundary, $sourceVersion, $passes, $writes, $publishes, $startedAt, null, $markerWritten, $journal, $marker['completedAt']);
    }

    /** @return int|null число опубликованных ревизий или `null`, если запись не удалась */
    private function accept(array $result): ?int
    {
        $status = (string)($result['status'] ?? '');
        if ($status === 'complete') return 1;
        if ($status === 'unchanged') return 0;
        return null;
    }

    private static function sourceVersion(array $snapshot): ?string
    {
        $version = $snapshot['version'] ?? null;
        if (is_string($version) && $version !== '') return mb_substr($version, 0, 128);
        if (is_int($version)) return (string)$version;
        return null;
    }

    /** @return array<string,mixed> */
    private static function targetOf(array $result): array
    {
        return [
            'epoch' => is_string($result['epoch'] ?? null) ? $result['epoch'] : null,
            'sequence' => is_string($result['sequence'] ?? null) ? $result['sequence'] : null,
            'hash' => is_string($result['hash'] ?? null) ? $result['hash'] : null,
            'objectCount' => (int)($result['objectCount'] ?? 0),
            'status' => (string)($result['status'] ?? ''),
            'totalTargets' => (int)($result['totalTargets'] ?? 1),
            'replicatedTargets' => (int)($result['replicatedTargets'] ?? 1),
        ];
    }

    /** @return array<string,mixed> */
    private static function publishLabel(int $round, array $result, string $boundary): array
    {
        return [
            'stage' => $round === 1 ? 'snapshot' : 'catch-up',
            'round' => $round,
            'status' => (string)($result['status'] ?? ''),
            'sequence' => is_string($result['sequence'] ?? null) ? $result['sequence'] : null,
            'hash' => $boundary,
            'objectCount' => (int)($result['objectCount'] ?? 0),
        ];
    }

    private function writeMarker(array $marker): void
    {
        $dir = rtrim($this->root, '/');
        if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('Не удалось создать каталог цели.');
        $bytes = json_encode($marker, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $tmp = $dir . '/' . self::FILE . '.tmp-' . bin2hex(random_bytes(6));
        if (@file_put_contents($tmp, $bytes) !== strlen($bytes)) { @unlink($tmp); throw new RuntimeException('Не удалось записать границу бутстрапа.'); }
        @chmod($tmp, 0600);
        if (!@rename($tmp, $dir . '/' . self::FILE)) { @unlink($tmp); throw new RuntimeException('Не удалось опубликовать границу бутстрапа.'); }
    }

    /** @return array<string,mixed> */
    private function report(
        string $status,
        bool $ok,
        ?string $reason,
        ?array $before,
        ?array $target,
        string $boundary,
        ?string $sourceVersion,
        int $passes,
        int $writes,
        array $publishes,
        string $startedAt,
        ?array $failedResult,
        bool $markerWritten = false,
        ?array $journal = null,
        ?string $completedAt = null,
    ): array {
        return [
            'schemaVersion' => self::SCHEMA,
            'status' => $status,
            'ok' => $ok,
            'reasonCode' => $reason,
            'source' => ['id' => $this->sourceId, 'scope' => $this->scope],
            'boundary' => [
                'token' => $boundary,
                'sourceVersion' => $sourceVersion,
                'epoch' => $target['epoch'] ?? null,
                'sequence' => $target['sequence'] ?? null,
                'hash' => $target['hash'] ?? null,
                'capturedAt' => $startedAt,
            ],
            'target' => $target,
            'previous' => $before === null ? null : [
                'boundary' => $before['boundary']['token'] ?? null,
                'sequence' => $before['boundary']['sequence'] ?? null,
                'hash' => $before['boundary']['hash'] ?? null,
            ],
            'passes' => $passes,
            'published' => $writes,
            'publishes' => $publishes,
            'journal' => $journal === null ? null : ['present' => $journal['present'], 'entries' => $journal['count']],
            'markerWritten' => $markerWritten,
            'writeStatus' => $failedResult === null ? null : (string)($failedResult['status'] ?? 'failed'),
            'writeReason' => $failedResult === null ? null : ($failedResult['reasonCode'] ?? null),
            'startedAt' => $startedAt,
            'completedAt' => $completedAt,
            'notes' => [
                'Граница — отпечаток снимка и версия источника, а не последовательность журнала СУБД.',
                'После границы изменения забирает обычная репликация; бутстрап не заменяет резервную копию.',
            ],
        ];
    }
}
