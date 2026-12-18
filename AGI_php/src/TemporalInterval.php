<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — TemporalInterval record (§6.1).
 */
final class TemporalInterval
{
    public function __construct(
        public readonly string $start,
        public readonly string $end,
        public readonly string $boundary_semantics,
        public readonly string $clock_id,
        public readonly string $uncertainty,
        public readonly string $duration,
        public readonly string $validity_type,
    ) {
    }

    public function toArray(): array
    {
        return [
            'start' => $this->start,
            'end' => $this->end,
            'boundary_semantics' => $this->boundary_semantics,
            'clock_id' => $this->clock_id,
            'uncertainty' => $this->uncertainty,
            'duration' => $this->duration,
            'validity_type' => $this->validity_type,
        ];
    }
}
