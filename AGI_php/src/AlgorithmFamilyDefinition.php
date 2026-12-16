<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Algorithm family definition.
 */
final class AlgorithmFamilyDefinition
{
    public function __construct(
        public readonly string $family_id,
        public readonly string $version,
        public readonly string $meta_abstraction_id,
        public readonly array $allowed_parameter_domain,
        public readonly array $parameter_constraints,
        public readonly string $member_generation_rule,
        public readonly string $family_level_invariant,
        public readonly array $member_level_contracts,
        public readonly array $excluded_members,
        public readonly string $completeness_status,
        public readonly array $equivalence_relation,
        public readonly array $proof_evidence,
        public readonly string $cardinality_status,
    ) {
    }
}