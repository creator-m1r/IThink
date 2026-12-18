<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — SpatialEntity record (§4.1).
 */
final class SpatialEntity
{
    public function __construct(
        public readonly string $spatial_entity_id,
        public readonly string $version,
        public readonly string $entity_id,
        public readonly SpatialKind $spatial_kind,
        public readonly ?string $geometry_reference,
        public readonly ?string $topology_reference,
        public readonly string $semantic_class,
        public readonly string $coordinate_frame,
        public readonly array $spatial_extent,
        public readonly string $valid_time_interval,
        public readonly string $source,
        public readonly float $confidence,
        public readonly string $lifecycle_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'spatial_entity_id' => $this->spatial_entity_id,
            'version' => $this->version,
            'entity_id' => $this->entity_id,
            'spatial_kind' => $this->spatial_kind->value,
            'geometry_reference' => $this->geometry_reference,
            'topology_reference' => $this->topology_reference,
            'semantic_class' => $this->semantic_class,
            'coordinate_frame' => $this->coordinate_frame,
            'spatial_extent' => $this->spatial_extent,
            'valid_time_interval' => $this->valid_time_interval,
            'source' => $this->source,
            'confidence' => $this->confidence,
            'lifecycle_status' => $this->lifecycle_status,
        ];
    }
}
