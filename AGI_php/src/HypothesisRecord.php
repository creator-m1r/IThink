<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Hypothesis record.
 */
final class HypothesisRecord
{
    public function __construct(
        public readonly string $hypothesis_id,
        public readonly string $version,
        public readonly string $proposition,
        public readonly string $formalization,
        public readonly array $scope,
        public readonly array $assumptions,
        public readonly array $supporting_evidence,
        public readonly array $conflicting_evidence,
        public readonly array $derivation_trace,
        public readonly array $predictions,
        public readonly array $falsifiers,
        public readonly string $uncertainty_status,
        public readonly string $novelty_status,
        public readonly string $testability,
        public readonly array $dependency_graph,
        public readonly string $owner_component,
        public readonly string $review_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'hypothesis_id' => $this->hypothesis_id,
            'version' => $this->version,
            'proposition' => $this->proposition,
            'formalization' => $this->formalization,
            'scope' => $this->scope,
            'assumptions' => $this->assumptions,
            'supporting_evidence' => $this->supporting_evidence,
            'conflicting_evidence' => $this->conflicting_evidence,
            'derivation_trace' => $this->derivation_trace,
            'predictions' => $this->predictions,
            'falsifiers' => $this->falsifiers,
            'uncertainty_status' => $this->uncertainty_status,
            'novelty_status' => $this->novelty_status,
            'testability' => $this->testability,
            'dependency_graph' => $this->dependency_graph,
            'owner_component' => $this->owner_component,
            'review_status' => $this->review_status,
        ];
    }
}