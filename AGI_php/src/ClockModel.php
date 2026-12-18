<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — ClockModel record (§6.3).
 */
final class ClockModel
{
    public function __construct(
        public readonly string $clock_id,
        public readonly string $offset,
        public readonly string $drift,
        public readonly string $synchronization_method,
        public readonly string $uncertainty,
        public readonly string $calibration_time,
        public readonly string $validity_interval,
        public readonly string $failure_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'clock_id' => $this->clock_id,
            'offset' => $this->offset,
            'drift' => $this->drift,
            'synchronization_method' => $this->synchronization_method,
            'uncertainty' => $this->uncertainty,
            'calibration_time' => $this->calibration_time,
            'validity_interval' => $this->validity_interval,
            'failure_status' => $this->failure_status,
        ];
    }
}
