<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Experiment plan record.
 */
final class ExperimentPlan
{
    public function __construct(
        public readonly string $experiment_id,
        public readonly string $version,
        public readonly string $question_id,
        public readonly string $hypothesis_set_version,
        public readonly string $objective,
        public readonly array $design_variables,
        public readonly array $controls,
        public readonly string $treatment_or_intervention,
        public readonly array $independent_variables,
        public readonly array $dependent_variables,
        public readonly array $nuisance_variables,
        public readonly string $sample_instance_selection,
        public readonly string $randomization_or_blocking,
        public readonly int $repetitions,
        public readonly string $measurement_protocol,
        public readonly array $expected_outcomes_under_each_hypothesis,
        public readonly string $analysis_plan,
        public readonly array $stopping_rules,
        public readonly string $resource_estimate,
        public readonly string $safety_environmental_constraints,
        public readonly string $authorization_requirements,
        public readonly string $reproducibility_package,
        public readonly array $rollback_or_abort_conditions,
    ) {
    }

    public function toArray(): array
    {
        return [
            'experiment_id' => $this->experiment_id,
            'version' => $this->version,
            'question_id' => $this->question_id,
            'hypothesis_set_version' => $this->hypothesis_set_version,
            'objective' => $this->objective,
            'design_variables' => $this->design_variables,
            'controls' => $this->controls,
            'treatment_or_intervention' => $this->treatment_or_intervention,
            'independent_variables' => $this->independent_variables,
            'dependent_variables' => $this->dependent_variables,
            'nuisance_variables' => $this->nuisance_variables,
            'sample_instance_selection' => $this->sample_instance_selection,
            'randomization_or_blocking' => $this->randomization_or_blocking,
            'repetitions' => $this->repetitions,
            'measurement_protocol' => $this->measurement_protocol,
            'expected_outcomes_under_each_hypothesis' => $this->expected_outcomes_under_each_hypothesis,
            'analysis_plan' => $this->analysis_plan,
            'stopping_rules' => $this->stopping_rules,
            'resource_estimate' => $this->resource_estimate,
            'safety_environmental_constraints' => $this->safety_environmental_constraints,
            'authorization_requirements' => $this->authorization_requirements,
            'reproducibility_package' => $this->reproducibility_package,
            'rollback_or_abort_conditions' => $this->rollback_or_abort_conditions,
        ];
    }
}