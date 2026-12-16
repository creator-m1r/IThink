<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Research conclusion record.
 */
final class ResearchConclusion
{
    public function __construct(
        public readonly string $conclusion_id,
        public readonly string $version,
        public readonly string $question_id,
        public readonly array $hypothesis_versions,
        public readonly array $evidence_set,
        public readonly string $analysis_method,
        public readonly string $result,
        public readonly string $uncertainty,
        public readonly string $scope,
        public readonly array $limitations,
        public readonly array $alternative_explanations,
        public readonly string $independent_review,
        public readonly string $reproducibility_status,
        public readonly string $knowledge_update_proposal,
        public readonly array $unresolved_issues,
    ) {
    }

    public function toArray(): array
    {
        return [
            'conclusion_id' => $this->conclusion_id,
            'version' => $this->version,
            'question_id' => $this->question_id,
            'hypothesis_versions' => $this->hypothesis_versions,
            'evidence_set' => $this->evidence_set,
            'analysis_method' => $this->analysis_method,
            'result' => $this->result,
            'uncertainty' => $this->uncertainty,
            'scope' => $this->scope,
            'limitations' => $this->limitations,
            'alternative_explanations' => $this->alternative_explanations,
            'independent_review' => $this->independent_review,
            'reproducibility_status' => $this->reproducibility_status,
            'knowledge_update_proposal' => $this->knowledge_update_proposal,
            'unresolved_issues' => $this->unresolved_issues,
        ];
    }
}