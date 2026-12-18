<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — PerspectiveRecord.
 */
final class PerspectiveRecord
{
    public function __construct(
        public readonly string $perspective_id,
        public readonly string $version,
        public readonly string $observer_id,
        public readonly string $target_entity_or_region_or_event,
        public readonly string $spatial_frame_and_pose,
        public readonly string $temporal_window,
        public readonly string $observation_modality,
        public readonly string $field_of_view_coverage,
        public readonly string $environmental_conditions,
        public readonly string $access_scope,
        public readonly string $transformation_pipeline,
        public readonly array $assumptions,
        public readonly string $uncertainty_profile,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'perspective_id' => $this->perspective_id,
            'version' => $this->version,
            'observer_id' => $this->observer_id,
            'target_entity_or_region_or_event' => $this->target_entity_or_region_or_event,
            'spatial_frame_and_pose' => $this->spatial_frame_and_pose,
            'temporal_window' => $this->temporal_window,
            'observation_modality' => $this->observation_modality,
            'field_of_view_coverage' => $this->field_of_view_coverage,
            'environmental_conditions' => $this->environmental_conditions,
            'access_scope' => $this->access_scope,
            'transformation_pipeline' => $this->transformation_pipeline,
            'assumptions' => $this->assumptions,
            'uncertainty_profile' => $this->uncertainty_profile,
            'provenance' => $this->provenance,
        ];
    }
}