<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — SelfAssessmentEstimator record (§5.7).
 * A forecast/assessment of success probability, NOT a verdict.
 * Must be compared against later outcomes to verify calibration (§12 invariant 17).
 * Self-report is never independent evidence (§12 invariant 15).
 */
final class SelfAssessmentEstimator
{
    public function __construct(
        public readonly string $assessment_id,
        public readonly string $assessed_claim_capability_result,
        public readonly string $evidence_available_at_assessment_time,
        public readonly string $estimator_method_version,
        public readonly string $predicted_success_probability_ordinal_status,
        public readonly string $uncertainty_interval,
        public readonly array $known_limitations,
        public readonly array $competing_explanations,
        public readonly string $calibration_cohort,
        public readonly ?string $later_outcome,
        public readonly string $calibration_update_lineage,
    ) {
    }

    public function toArray(): array
    {
        return [
            'assessment_id' => $this->assessment_id,
            'assessed_claim_capability_result' => $this->assessed_claim_capability_result,
            'evidence_available_at_assessment_time' => $this->evidence_available_at_assessment_time,
            'estimator_method_version' => $this->estimator_method_version,
            'predicted_success_probability_ordinal_status' => $this->predicted_success_probability_ordinal_status,
            'uncertainty_interval' => $this->uncertainty_interval,
            'known_limitations' => $this->known_limitations,
            'competing_explanations' => $this->competing_explanations,
            'calibration_cohort' => $this->calibration_cohort,
            'later_outcome' => $this->later_outcome,
            'calibration_update_lineage' => $this->calibration_update_lineage,
        ];
    }
}
