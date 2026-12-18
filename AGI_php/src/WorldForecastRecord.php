<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — WorldForecastRecord record (section 9.1).
 */
final class WorldForecastRecord
{
    public function __construct(
        public readonly string $forecast_id,
        public readonly string $model_id,
        public readonly string $model_version,
        public readonly array $initial_state_snapshot,
        public readonly array $input_action_sequence,
        public readonly array $exogenous_assumptions,
        public readonly string $horizon,
        public readonly array $predicted_state_trajectory,
        public readonly array $predicted_observables,
        public readonly array $uncertainty_intervals_distributions,
        public readonly array $constraints,
        public readonly string $numerical_solver_version,
        public readonly string $runtime_resource_budget,
        public readonly string $calibration_status,
        public readonly string $validity_domain,
    ) {
    }

    public function toArray(): array
    {
        return [
            'forecast_id' => $this->forecast_id,
            'model_id' => $this->model_id,
            'model_version' => $this->model_version,
            'initial_state_snapshot' => $this->initial_state_snapshot,
            'input_action_sequence' => $this->input_action_sequence,
            'exogenous_assumptions' => $this->exogenous_assumptions,
            'horizon' => $this->horizon,
            'predicted_state_trajectory' => $this->predicted_state_trajectory,
            'predicted_observables' => $this->predicted_observables,
            'uncertainty_intervals_distributions' => $this->uncertainty_intervals_distributions,
            'constraints' => $this->constraints,
            'numerical_solver_version' => $this->numerical_solver_version,
            'runtime_resource_budget' => $this->runtime_resource_budget,
            'calibration_status' => $this->calibration_status,
            'validity_domain' => $this->validity_domain,
        ];
    }
}
