<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — Entity record (level 1 of world model).
 */
enum EntityLifecycleState: string
{
    case ACTIVE = 'ACTIVE';
    case PENDING = 'PENDING';
    case MERGED = 'MERGED';
    case REMOVED = 'REMOVED';
}

final class Entity
{
    public function __construct(
        public readonly string $entity_id,
        public readonly string $version,
        public readonly string $entity_type,
        public readonly string $identity_scope,
        public readonly array $parent_child_relations,
        public readonly array $composition_relations,
        public readonly string $temporal_validity,
        public readonly ?array $spatial_frame,
        public readonly string $provenance,
        public readonly float $confidence,
        public readonly string $lifecycle_state,
    ) {
    }

    public function toArray(): array
    {
        return [
            'entity_id' => $this->entity_id,
            'version' => $this->version,
            'entity_type' => $this->entity_type,
            'identity_scope' => $this->identity_scope,
            'parent_child_relations' => $this->parent_child_relations,
            'composition_relations' => $this->composition_relations,
            'temporal_validity' => $this->temporal_validity,
            'spatial_frame' => $this->spatial_frame,
            'provenance' => $this->provenance,
            'confidence' => $this->confidence,
            'lifecycle_state' => $this->lifecycle_state,
        ];
    }
}
