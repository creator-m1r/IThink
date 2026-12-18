<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — EvidenceRecord.
 */
final class EvidenceRecord
{
    public function __construct(
        public readonly string $evidence_id,
        public readonly string $version,
        public readonly array $source_observation_references,
        public readonly array $supported_contradicted_claim_references,
        public readonly string $evidence_role,
        public readonly array $source_independence_group,
        public readonly array $transformations_and_derivations,
        public readonly array $scope_and_applicability,
        public readonly array $temporal_spatial_validity,
        public readonly array $quality_assessment,
        public readonly array $uncertainty,
        public readonly array $alternative_interpretations,
        public readonly string $verifier,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'evidence_id' => $this->evidence_id,
            'version' => $this->version,
            'source_observation_references' => $this->source_observation_references,
            'supported_contradicted_claim_references' => $this->supported_contradicted_claim_references,
            'evidence_role' => $this->evidence_role,
            'source_independence_group' => $this->source_independence_group,
            'transformations_and_derivations' => $this->transformations_and_derivations,
            'scope_and_applicability' => $this->scope_and_applicability,
            'temporal_spatial_validity' => $this->temporal_spatial_validity,
            'quality_assessment' => $this->quality_assessment,
            'uncertainty' => $this->uncertainty,
            'alternative_interpretations' => $this->alternative_interpretations,
            'verifier' => $this->verifier,
            'provenance' => $this->provenance,
        ];
    }
}