<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Independent trust adapter for the AL-260 report envelope.
 *
 * Recomputing a self-reported SHA-256 digest proves only internal consistency
 * of the supplied bytes. This adapter must verify the report's external
 * provenance/attestation and bind the attestation to the exact report digest.
 */
interface ScientificReproductionReportVerifier
{
    /** @param array<string,mixed> $report
     *  @param array<string,mixed> $attestation
     *  @return array<string,mixed>
     */
    public function verifyReport(array $report, array $attestation): array;
}
