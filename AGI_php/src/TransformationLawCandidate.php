<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Transformation law candidate.
 */
final class TransformationLawCandidate
{
    public function __construct(
        public readonly string $law_id,
        public readonly string $version,
        public readonly string $left_expression,
        public readonly string $right_expression,
        public readonly array $domain_and_types,
        public readonly array $preconditions,
        public readonly array $preserved_observables,
        public readonly string $state_effect_conditions,
        public readonly string $proof_sketch,
        public readonly array $counterexamples,
        public readonly string $source_derivation,
        public readonly string $verifier,
        public readonly string $evidence_class,
        public readonly string $applicability_scope,
        public readonly string $status,
    ) {
    }
}