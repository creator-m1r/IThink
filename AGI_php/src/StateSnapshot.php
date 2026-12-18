<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — StateSnapshot record (level 2 of world model).
 */
final class StateSnapshot
{
    public function __construct(
        public readonly string $state_id,
        public readonly string $entity_id,
        public readonly string $timestamp_or_interval,
        public readonly array $state_variables,
        public readonly array $units_types,
        public readonly string $status,
        public readonly string $uncertainty_representation,
        public readonly array $initial_boundary_conditions,
        public readonly string $source_sensor_provenance,
        public readonly string $model_version,
        public readonly string $validity_interval,
    ) {
    }

    public function toArray(): array
    {
        return [
            'state_id' => $this->state_id,
            'entity_id' => $this->entity_id,
            'timestamp_or_interval' => $this->timestamp_or_interval,
            'state_variables' => $this->state_variables,
            'units_types' => $this->units_types,
            'status' => $this->status,
            'uncertainty_representation' => $this->uncertainty_representation,
            'initial_boundary_conditions' => $this->initial_boundary_conditions,
            'source_sensor_provenance' => $this->source_sensor_provenance,
            'model_version' => $this->model_version,
            'validity_interval' => $this->validity_interval,
        ];
    }
}
