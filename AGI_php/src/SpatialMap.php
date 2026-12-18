<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — SpatialMap record (§10).
 */
final class SpatialMap
{
    /**
     * @param array<string,string> $representations
     */
    public function __construct(
        public readonly string $map_id,
        public readonly string $version,
        public readonly array $representations,
        public readonly string $coordinate_frame,
        public readonly string $valid_time_interval,
        public readonly string $source,
    ) {
    }

    public function toArray(): array
    {
        return [
            'map_id' => $this->map_id,
            'version' => $this->version,
            'representations' => $this->representations,
            'coordinate_frame' => $this->coordinate_frame,
            'valid_time_interval' => $this->valid_time_interval,
            'source' => $this->source,
        ];
    }
}
