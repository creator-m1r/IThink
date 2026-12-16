<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Algorithmic principle candidate.
 */
final class AlgorithmicPrincipleCandidate
{
    public function __construct(
        public readonly string $canonical_definition,
        public readonly string $operational_interpretation,
        public readonly array $affected_problem_classes,
        public readonly array $prerequisites,
        public readonly array $derived_laws,
        public readonly array $counterexamples,
        public readonly array $algorithm_families,
        public readonly string $complexity_consequences,
        public readonly array $proof_evidence_links,
        public readonly array $unresolved_questions,
        public readonly string $version,
        public readonly string $admission_status,
    ) {
    }
}