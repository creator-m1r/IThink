<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Trajectory record (§7.3).
 */
final class Trajectory
{
    /**
     * @param array<int,string> $ordered_pose_samples
     * @param array<int,string> $time_model
     */
    public function __construct(
        public readonly string $trajectory_id,
        public readonly string $version,
        public readonly string $entity_id,
        public readonly array $ordered_pose_samples,
        public readonly array $time_model,
        public readonly string $interpolation_method,
        public readonly string $extrapolation_policy,
        public readonly string $frame,
        public readonly array $uncertainty_envelope,
        public readonly array $constraints,
        public readonly array $status_labels,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'trajectory_id' => $this->trajectory_id,
            'version' => $this->version,
            'entity_id' => $this->entity_id,
            'ordered_pose_samples' => $this->ordered_pose_samples,
            'time_model' => $this->time_model,
            'interpolation_method' => $this->interpolation_method,
            'extrapolation_policy' => $this->extrapolation_policy,
            'frame' => $this->frame,
            'uncertainty_envelope' => $this->uncertainty_envelope,
            'constraints' => $this->constraints,
            'status_labels' => $this->status_labels,
            'provenance' => $this->provenance,
        ];
    }
}
