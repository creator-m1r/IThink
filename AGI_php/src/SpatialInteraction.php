<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — SpatialInteraction record (§8).
 */
final class SpatialInteraction
{
    public function __construct(
        public readonly array $participants,
        public readonly string $interaction_type,
        public readonly array $contact_geometry,
        public readonly string $temporal_interval,
        public readonly array $relative_pose,
        public readonly ?string $force_constraint_data,
        public readonly string $interaction_mechanism,
        public readonly string $evidence_class,
        public readonly string $uncertainty,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'participants' => $this->participants,
            'interaction_type' => $this->interaction_type,
            'contact_geometry' => $this->contact_geometry,
            'temporal_interval' => $this->temporal_interval,
            'relative_pose' => $this->relative_pose,
            'force_constraint_data' => $this->force_constraint_data,
            'interaction_mechanism' => $this->interaction_mechanism,
            'evidence_class' => $this->evidence_class,
            'uncertainty' => $this->uncertainty,
            'provenance' => $this->provenance,
        ];
    }
}
