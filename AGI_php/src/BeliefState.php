<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — BeliefState record (§8).
 * Versiонируемое состояние оценок системы о возможных состояниях мира, включая вероятности/интервалы/множества альтернатив, происхождение и ограничения.
 */
final class BeliefState
{
    public function __construct(
        public readonly string $belief_id,
        public readonly string $version,
        public readonly string $target_variable_entity_claim,
        public readonly array $hypothesis_alternatives,
        public readonly string $distribution_interval_bounds_set,
        public readonly array $uncertainty_decomposition,
        public readonly array $supporting_evidence,
        public readonly array $contradicting_evidence,
        public readonly array $model_assumption_references,
        public readonly string $validity_domain,
        public readonly string $temporal_scope,
        public readonly string $calibration_status,
        public readonly string $confidence_semantics,
        public readonly array $unresolved_questions,
        public readonly string $update_lineage,
    ) {
    }

    public function toArray(): array
    {
        return [
            'belief_id' => $this->belief_id,
            'version' => $this->version,
            'target_variable_entity_claim' => $this->target_variable_entity_claim,
            'hypothesis_alternatives' => $this->hypothesis_alternatives,
            'distribution_interval_bounds_set' => $this->distribution_interval_bounds_set,
            'uncertainty_decomposition' => $this->uncertainty_decomposition,
            'supporting_evidence' => $this->supporting_evidence,
            'contradicting_evidence' => $this->contradicting_evidence,
            'model_assumption_references' => $this->model_assumption_references,
            'validity_domain' => $this->validity_domain,
            'temporal_scope' => $this->temporal_scope,
            'calibration_status' => $this->calibration_status,
            'confidence_semantics' => $this->confidence_semantics,
            'unresolved_questions' => $this->unresolved_questions,
            'update_lineage' => $this->update_lineage,
        ];
    }
}