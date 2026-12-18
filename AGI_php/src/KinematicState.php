<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — KinematicState record (§7.2).
 */
final class KinematicState
{
    public function __construct(
        public readonly Pose $pose,
        public readonly array $linear_velocity,
        public readonly array $angular_velocity,
        public readonly array $linear_acceleration,
        public readonly array $angular_acceleration,
        public readonly string $reference_frame,
        public readonly string $timestamp,
        public readonly string $uncertainty_or_covariance,
        public readonly string $estimation_method,
    ) {
    }

    public function toArray(): array
    {
        return [
            'pose' => $this->pose->toArray(),
            'linear_velocity' => $this->linear_velocity,
            'angular_velocity' => $this->angular_velocity,
            'linear_acceleration' => $this->linear_acceleration,
            'angular_acceleration' => $this->angular_acceleration,
            'reference_frame' => $this->reference_frame,
            'timestamp' => $this->timestamp,
            'uncertainty_or_covariance' => $this->uncertainty_or_covariance,
            'estimation_method' => $this->estimation_method,
        ];
    }
}
