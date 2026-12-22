<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Adapter boundary for one existing, versioned IThink scientific algorithm.
 *
 * Adapters are integration shims, not replacement scientific algorithms.
 * They must preserve the delegated algorithm's findings, evidence lineage,
 * assumptions, uncertainty, limitations and negative results.
 */
interface ScientificAssessmentAlgorithmAdapter
{
    public function algorithmId(): string;

    public function algorithmVersion(): string;

    /** @return list<string> Required keys in AL-261 assessment context. */
    public function requiredContextKeys(): array;

    /**
     * @param array<string,mixed> $claim
     * @param array<string,mixed> $context
     * @return array<string,mixed> AL-261 dimension result without provider identity
     */
    public function assess(array $claim, array $context): array;
}
