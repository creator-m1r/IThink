<?php
declare(strict_types=1);

/**
 * Бюджет стоимости снимка и сверки зеркала памяти Риты. Считает прочитанные байты,
 * обработанные объекты и прошедшее время, а при достижении предела говорит, какой
 * именно предел сработал. Нужен, чтобы большой набор не занимал рабочий процесс
 * бесконечно: сверка прекращается частично, а снимок отклоняется до записи.
 *
 * Пределы (`0` — без предела):
 *   maxObjects      — сколько объектов разрешено обработать;
 *   maxBytes        — сколько байтов разрешено прочитать или записать;
 *   maxObjectBytes  — предел одного объекта (крупный объект пропускается сверкой);
 *   maxSeconds      — предел прошедшего времени.
 *
 * Часы можно подменить (`clock`), чтобы проверять предел времени без ожидания.
 * Это ограничение стоимости, а не доказательство целостности или независимости носителя.
 */
final class RitaMirrorBudget
{
    public const SCHEMA = 'rita-mirror-budget/1';
    public const LIMIT_KEYS = ['maxObjects', 'maxBytes', 'maxObjectBytes', 'maxSeconds'];
    public const DEFAULT_VERIFY_SECONDS = 30.0;
    public const DEFAULT_SNAPSHOT_SECONDS = 30.0;

    /** @var array{maxObjects:int,maxBytes:int,maxObjectBytes:int,maxSeconds:float} */
    private array $limits;
    private int $bytes = 0;
    private int $objects = 0;
    private ?string $reason = null;
    private float $startedAt;
    /** @var callable():float */
    private $clock;

    /** @param array<string,mixed> $limits */
    public function __construct(array $limits = [], ?callable $clock = null)
    {
        $this->limits = [
            'maxObjects' => max(0, (int)($limits['maxObjects'] ?? 0)),
            'maxBytes' => max(0, (int)($limits['maxBytes'] ?? 0)),
            'maxObjectBytes' => max(0, (int)($limits['maxObjectBytes'] ?? 0)),
            'maxSeconds' => max(0.0, (float)($limits['maxSeconds'] ?? 0)),
        ];
        $this->clock = $clock ?? static fn(): float => hrtime(true) / 1e9;
        $this->startedAt = ($this->clock)();
    }

    /**
     * Пределы из окружения с префиксом, например `MIR_RITA_MIRROR_VERIFY_`:
     * `_MAX_OBJECTS`, `_MAX_BYTES`, `_MAX_OBJECT_BYTES`, `_MAX_SECONDS`.
     * Пустое значение не задаёт предел; по умолчанию действует только предел времени.
     *
     * @param array<string,mixed> $defaults
     * @return array<string,mixed>
     */
    public static function policyFromEnv(string $prefix, array $defaults = []): array
    {
        $suffixes = [
            'maxObjects' => 'MAX_OBJECTS',
            'maxBytes' => 'MAX_BYTES',
            'maxObjectBytes' => 'MAX_OBJECT_BYTES',
            'maxSeconds' => 'MAX_SECONDS',
        ];
        $out = $defaults;
        foreach ($suffixes as $key => $suffix) {
            $value = getenv($prefix . $suffix);
            if ($value !== false && trim($value) !== '') $out[$key] = trim($value);
        }
        return $out;
    }

    /**
     * Наложить явные пределы из опций на политику окружения.
     *
     * @param array<string,mixed> $options
     * @param array<string,mixed> $defaults
     * @return array<string,mixed>
     */
    public static function resolve(array $options, string $prefix, array $defaults = []): array
    {
        $policy = self::policyFromEnv($prefix, $defaults);
        foreach (['limits', 'budget'] as $group) {
            if (!is_array($options[$group] ?? null)) continue;
            foreach (self::LIMIT_KEYS as $key) {
                if (array_key_exists($key, $options[$group])) $policy[$key] = $options[$group][$key];
            }
        }
        foreach (self::LIMIT_KEYS as $key) {
            if (array_key_exists($key, $options)) $policy[$key] = $options[$key];
        }
        return $policy;
    }

    public function elapsed(): float
    {
        return max(0.0, ($this->clock)() - $this->startedAt);
    }

    public function elapsedMs(): int
    {
        return (int)round($this->elapsed() * 1000);
    }

    public function bytes(): int
    {
        return $this->bytes;
    }

    public function objects(): int
    {
        return $this->objects;
    }

    public function addBytes(int $bytes): void
    {
        $this->bytes += max(0, $bytes);
    }

    public function addObject(): void
    {
        $this->objects++;
    }

    /** @return array{maxObjects:int,maxBytes:int,maxObjectBytes:int,maxSeconds:float} */
    public function limits(): array
    {
        return $this->limits;
    }

    public function timeLimitReached(): bool
    {
        return $this->limits['maxSeconds'] > 0.0 && $this->elapsed() >= $this->limits['maxSeconds'];
    }

    public function objectsLimitReached(): bool
    {
        return $this->limits['maxObjects'] > 0 && $this->objects >= $this->limits['maxObjects'];
    }

    public function bytesLimitReached(int $extra = 0): bool
    {
        return $this->limits['maxBytes'] > 0 && $this->bytes + max(0, $extra) > $this->limits['maxBytes'];
    }

    public function objectTooLarge(int $size): bool
    {
        return $this->limits['maxObjectBytes'] > 0 && $size > $this->limits['maxObjectBytes'];
    }

    /**
     * Проверить пределы перед следующим объектом. Возвращает причину останова или null.
     * `max-object-bytes` относится к одному объекту; остальные причины останавливают работу.
     */
    public function checkNext(int $size = 0): ?string
    {
        $reason = null;
        if ($this->timeLimitReached()) $reason = 'max-seconds';
        elseif ($this->objectsLimitReached()) $reason = 'max-objects';
        elseif ($this->bytesLimitReached($size)) $reason = 'max-bytes';
        elseif ($this->objectTooLarge($size)) $reason = 'max-object-bytes';
        if ($reason !== null) $this->note($reason);
        return $reason;
    }

    /** Запомнить причину останова; первая причина не перезаписывается. */
    public function note(string $reason): void
    {
        $reason = preg_replace('/[^a-z0-9-]+/', '', strtolower($reason)) ?? '';
        if ($reason === '') return;
        $this->reason ??= substr($reason, 0, 64);
    }

    public function limited(): bool
    {
        return $this->reason !== null;
    }

    public function reason(): ?string
    {
        return $this->reason;
    }

    /** @return array<string,mixed> */
    public function report(): array
    {
        return [
            'schemaVersion' => self::SCHEMA,
            'limits' => $this->limits,
            'used' => [
                'objects' => $this->objects,
                'bytes' => $this->bytes,
                'elapsedMs' => $this->elapsedMs(),
            ],
            'limited' => $this->limited(),
            'reason' => $this->reason,
        ];
    }
}
