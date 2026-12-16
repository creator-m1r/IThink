<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Computational problem record.
 */
final class ComputationalProblem
{
    public function __construct(
        public readonly string $problem_id,
        public readonly string $version,
        public readonly string $input_domain,
        public readonly string $output_domain,
        public readonly string $relation_or_objective,
        public readonly array $valid_input_constraints,
        public readonly string $correctness_condition,
        public readonly string $optimization_objective,
        public readonly string $resource_metric,
        public readonly string $input_size_definition,
        public readonly string $model_id,
        public readonly string $environment,
        public readonly string $oracle_id,
        public readonly array $known_bounds,
        public readonly array $unresolved_assumptions,
    ) {
    }
}