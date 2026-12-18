<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — SpatialMeasurement record (§9).
 */
final class SpatialMeasurement
{
    public function __construct(
        public readonly string $sensor_id,
        public readonly string $sensor_frame,
        public readonly string $acquisition_timestamp,
        public readonly string $calibration,
        public readonly string $raw_observation_reference,
        public readonly string $measurement_type,
        public readonly string $resolution,
        public readonly string $noise_or_error_model,
        public readonly string $occlusion_or_missingness,
        public readonly float $confidence,
        public readonly string $transformation_lineage,
    ) {
    }

    public function toArray(): array
    {
        return [
            'sensor_id' => $this->sensor_id,
            'sensor_frame' => $this->sensor_frame,
            'acquisition_timestamp' => $this->acquisition_timestamp,
            'calibration' => $this->calibration,
            'raw_observation_reference' => $this->raw_observation_reference,
            'measurement_type' => $this->measurement_type,
            'resolution' => $this->resolution,
            'noise_or_error_model' => $this->noise_or_error_model,
            'occlusion_or_missingness' => $this->occlusion_or_missingness,
            'confidence' => $this->confidence,
            'transformation_lineage' => $this->transformation_lineage,
        ];
    }
}
