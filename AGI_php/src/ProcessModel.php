<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — ProcessModel record (level 3 of world model).
 */
final class ProcessModel
{
    public function __construct(
        public readonly string $process_id,
        public readonly string $version,
        public readonly array $participants,
        public readonly array $preconditions,
        public readonly array $enabling_conditions,
        public readonly array $inhibiting_conditions,
        public readonly array $inputs,
        public readonly array $outputs,
        public readonly string $transition_mechanism,
        public readonly string $temporal_scale,
        public readonly string $spatial_scale,
        public readonly array $conservation_constraint_laws,
        public readonly string $stochastic_deterministic_status,
        public readonly array $resource_energy_material_flows,
        public readonly array $termination_steady_state_conditions,
        public readonly string $scope_evidence,
    ) {
    }

    public function toArray(): array
    {
        return [
            'process_id' => $this->process_id,
            'version' => $this->version,
            'participants' => $this->participants,
            'preconditions' => $this->preconditions,
            'enabling_inhibiting_conditions' => $this->enabling_inhibiting_conditions,
            'inputs' => $this->inputs,
            'outputs' => $this->outputs,
            'transition_mechanism' => $this->transition_mechanism,
            'temporal_scale' => $this->temporal_scale,
            'spatial_scale' => $this->spatial_scale,
            'conservation_constraint_laws' => $this->conservation_constraint_laws,
            'stochastic_deterministic_status' => $this->stochastic_deterministic_status,
            'resource_energy_material_flows' => $this->resource_energy_material_flows,
            'termination_steady_state_conditions' => $this->termination_steady_state_conditions,
            'scope_evidence' => $this->scope_evidence,
        ];
    }
}
