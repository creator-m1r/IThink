<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Independent preregistration witness verifier for confirmatory assessments.
 * A local freeze flag or a self-computed digest is not trusted as proof of
 * pre-result registration.
 */
interface ScientificAssessmentPlanVerifier
{
    /** @param array<string,mixed> $plan
     *  @param array<string,mixed> $attestation
     *  @return array<string,mixed>
     */
    public function verifyPlan(array $plan, array $attestation): array;
}
