<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Transform record (§5.2).
 */
final class Transform
{
    public function __construct(
        public readonly string $source_frame,
        public readonly string $target_frame,
        public readonly string $transform_type,
        public readonly string $rotation_representation,
        public readonly array $translation,
        public readonly ?float $scale,
        public readonly string $timestamp_or_valid_interval,
        public readonly string $covariance_or_uncertainty,
        public readonly string $calibration_version,
        public readonly string $composition_lineage,
    ) {
    }

    public function toArray(): array
    {
        return [
            'source_frame' => $this->source_frame,
            'target_frame' => $this->target_frame,
            'transform_type' => $this->transform_type,
            'rotation_representation' => $this->rotation_representation,
            'translation' => $this->translation,
            'scale' => $this->scale,
            'timestamp_or_valid_interval' => $this->timestamp_or_valid_interval,
            'covariance_or_uncertainty' => $this->covariance_or_uncertainty,
            'calibration_version' => $this->calibration_version,
            'composition_lineage' => $this->composition_lineage,
        ];
    }
}
