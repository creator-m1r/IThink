<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — TemporalInstant record (§6.1).
 */
final class TemporalInstant
{
    public function __construct(
        public readonly string $clock_id,
        public readonly string $timestamp,
        public readonly string $time_scale,
        public readonly string $epoch_reference,
        public readonly string $offset_estimate,
        public readonly string $uncertainty,
        public readonly string $source,
    ) {
    }

    public function toArray(): array
    {
        return [
            'clock_id' => $this->clock_id,
            'timestamp' => $this->timestamp,
            'time_scale' => $this->time_scale,
            'epoch_reference' => $this->epoch_reference,
            'offset_estimate' => $this->offset_estimate,
            'uncertainty' => $this->uncertainty,
            'source' => $this->source,
        ];
    }
}
