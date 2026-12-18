<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — CounterfactualScenario record (section 6.2).
 */
final class CounterfactualScenario
{
    public function __construct(
        public readonly string $scenario_id,
        public readonly string $version,
        public readonly string $factual_context_id,
        public readonly string $baseline_model_id,
        public readonly array $intervention_set,
        public readonly array $variables_held_fixed,
        public readonly array $variables_allowed_to_change,
        public readonly string $exogenous_context_policy,
        public readonly string $temporal_horizon,
        public readonly array $predicted_trajectory,
        public readonly array $uncertainty,
        public readonly string $comparison_target,
        public readonly array $model_assumptions,
        public readonly string $identification_status,
        public readonly string $scope,
        public readonly array $audit_trail,
    ) {
    }

    public function toArray(): array
    {
        return [
            'scenario_id' => $this->scenario_id,
            'version' => $this->version,
            'factual_context_id' => $this->factual_context_id,
            'baseline_model_id' => $this->baseline_model_id,
            'intervention_set' => $this->intervention_set,
            'variables_held_fixed' => $this->variables_held_fixed,
            'variables_allowed_to_change' => $this->variables_allowed_to_change,
            'exogenous_context_policy' => $this->exogenous_context_policy,
            'temporal_horizon' => $this->temporal_horizon,
            'predicted_trajectory' => $this->predicted_trajectory,
            'uncertainty' => $this->uncertainty,
            'comparison_target' => $this->comparison_target,
            'model_assumptions' => $this->model_assumptions,
            'identification_status' => $this->identification_status,
            'scope' => $this->scope,
            'audit_trail' => $this->audit_trail,
        ];
    }
}
