<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — CoordinateFrame record (§5.1).
 */
final class CoordinateFrame
{
    public function __construct(
        public readonly string $frame_id,
        public readonly string $version,
        public readonly string $parent_frame_id,
        public readonly string $frame_kind,
        public readonly string $handedness,
        public readonly string $axis_convention,
        public readonly string $origin_definition,
        public readonly string $unit_system,
        public readonly string $dimensionality,
        public readonly string $valid_time_interval,
        public readonly string $calibration_reference,
        public readonly string $uncertainty,
        public readonly string $source,
    ) {
    }

    public function toArray(): array
    {
        return [
            'frame_id' => $this->frame_id,
            'version' => $this->version,
            'parent_frame_id' => $this->parent_frame_id,
            'frame_kind' => $this->frame_kind,
            'handedness' => $this->handedness,
            'axis_convention' => $this->axis_convention,
            'origin_definition' => $this->origin_definition,
            'unit_system' => $this->unit_system,
            'dimensionality' => $this->dimensionality,
            'valid_time_interval' => $this->valid_time_interval,
            'calibration_reference' => $this->calibration_reference,
            'uncertainty' => $this->uncertainty,
            'source' => $this->source,
        ];
    }
}
