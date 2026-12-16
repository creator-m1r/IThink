<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Complexity bound candidate.
 */
final class ComplexityBoundCandidate
{
    public function __construct(
        public readonly string $problem_id,
        public readonly string $model_id,
        public readonly string $input_size_definition,
        public readonly BoundKind $bound_kind,
        public readonly string $asymptotic_expression,
        public readonly array $constants_thresholds,
        public readonly array $assumptions,
        public readonly string $algorithm_or_adversary_construction,
        public readonly string $proof_method,
        public readonly string $proof_artifact,
        public readonly string $independent_verifier,
        public readonly string $theorem_scope,
        public readonly array $open_gaps,
    ) {
    }
}