<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Adapter boundary for existing scientific assessment algorithms.
 *
 * Implementations MUST delegate to the designated AL-AR04/AL algorithms
 * rather than replacing them with a generic score. The adapter returns a
 * structured assessment; it does not receive authority to promote knowledge.
 */
interface ScientificClaimAssessmentProvider
{
    /**
     * @param array<string,mixed> $claim
     * @param array<string,mixed> $context
     * @return array<string,mixed>
     */
    public function assessDimension(
        string $dimension,
        array $claim,
        array $context
    ): array;
}
