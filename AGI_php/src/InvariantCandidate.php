<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Invariant candidate.
 */
final class InvariantCandidate
{
    public function __construct(
        public readonly string $invariant_id,
        public readonly string $state_property_predicate,
        public readonly string $transition_relation,
        public readonly string $initialization_condition,
        public readonly string $preservation_obligation,
        public readonly array $domain_restrictions,
        public readonly array $proof_evidence,
        public readonly array $dependency_laws,
    ) {
    }
}