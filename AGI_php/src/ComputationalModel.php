<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Computational model record.
 */
final class ComputationalModel
{
    public function __construct(
        public readonly string $model_id,
        public readonly string $version,
        public readonly array $primitive_operations,
        public readonly array $operation_costs,
        public readonly string $memory_model,
        public readonly string $parallelism_model,
        public readonly string $precision,
        public readonly string $input_output_representation,
        public readonly string $uniformity_assumptions,
        public readonly string $randomization_assumptions,
        public readonly string $communication_storage_assumptions,
        public readonly string $allowed_side_effects,
        public readonly string $observability,
        public readonly string $model_scope,
    ) {
    }
}