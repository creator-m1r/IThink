<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — PerspectiveConflict record (§10).
 */
final class PerspectiveConflict
{
    public function __construct(
        public readonly string $conflict_id,
        public readonly array $claims_and_observations_involved,
        public readonly array $time_frame_alignment,
        public readonly string $target_identity_status,
        public readonly array $source_dependency_analysis,
        public readonly array $candidate_explanations,
        public readonly string $severity,
        public readonly array $evidence_for_each_explanation,
        public readonly string $resolution_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'conflict_id' => $this->conflict_id,
            'claims_and_observations_involved' => $this->claims_and_observations_involved,
            'time_frame_alignment' => $this->time_frame_alignment,
            'target_identity_status' => $this->target_identity_status,
            'source_dependency_analysis' => $this->source_dependency_analysis,
            'candidate_explanations' => $this->candidate_explanations,
            'severity' => $this->severity,
            'evidence_for_each_explanation' => $this->evidence_for_each_explanation,
            'resolution_status' => $this->resolution_status,
        ];
    }
}