<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Integration\\MirWeb;

use InvalidArgumentException;

/**
 * Explicit human-review boundary for persisted temporal hypothesis comparisons.
 *
 * Reviewer identity is an opaque reference only. Authentication, authorization,
 * signature verification and evidence dereferencing belong to an outer layer.
 */
final class TemporalHypothesisReviewWorkflow
{
    private const FORMAT = 'ithink-temporal-hypothesis-review-workflow/1';
    private const DECISIONS = [
        'SUPPORTS',
        'CHALLENGES',
        'NEEDS_MORE_EVIDENCE',
        'DEFERRED',
        'WITHDRAWN',
    ];

    public function __construct(
        private readonly TemporalHypothesisComparisonSqliteRepository $repository
    ) {
    }

    /**
     * Append one explicit human decision to an existing comparison.
     *
     * @param list<string> $evidenceRefs Opaque references; not dereferenced here.
     * @return array<string,mixed>
     */
    public function submitDecision(
        string $evaluationId,
        string $comparisonId,
        string $reviewerRef,
        string $decision,
        string $rationale,
        array $evidenceRefs,
        string $recordedAt,
        ?string $subjectHypothesisId = null
    ): array {
        foreach ([
            'evaluation_id' => $evaluationId,
            'comparison_id' => $comparisonId,
            'reviewer_ref' => $reviewerRef,
            'rationale' => $rationale,
        ] as $field => $value) {
            if (trim($value) === '') {
                throw new InvalidArgumentException('TEMPORAL_REVIEW_FIELD_REQUIRED: ' . $field);
            }
        }
        if (!in_array($decision, self::DECISIONS, true)) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_DECISION_INVALID.');
        }
        if (in_array($decision, ['SUPPORTS', 'CHALLENGES'], true)) {
            if ($subjectHypothesisId === null || trim($subjectHypothesisId) === '') {
                throw new InvalidArgumentException('TEMPORAL_REVIEW_SUBJECT_REQUIRED.');
            }
            if ($evidenceRefs === []) {
                throw new InvalidArgumentException('TEMPORAL_REVIEW_EVIDENCE_REQUIRED_FOR_POSITIONAL_DECISION.');
            }
        }
        if ($subjectHypothesisId !== null && trim($subjectHypothesisId) === '') {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_SUBJECT_INVALID.');
        }
        foreach ($evidenceRefs as $reference) {
            if (!is_string($reference) || trim($reference) === '') {
                throw new InvalidArgumentException('TEMPORAL_REVIEW_EVIDENCE_REFERENCE_INVALID.');
            }
        }

        $storedComparison = $this->repository->findComparison($comparisonId);
        if ($storedComparison === null) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_COMPARISON_NOT_FOUND.');
        }

        $knownHypothesisIds = [];
        foreach ($storedComparison['snapshots'] as $snapshot) {
            if (isset($snapshot['hypothesis_id']) && is_string($snapshot['hypothesis_id'])) {
                $knownHypothesisIds[$snapshot['hypothesis_id']] = true;
            }
        }
        if (count($knownHypothesisIds) !== 2) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_COMPARISON_SNAPSHOT_SET_INVALID.');
        }
        if ($subjectHypothesisId !== null && !isset($knownHypothesisIds[$subjectHypothesisId])) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_SUBJECT_NOT_IN_COMPARISON.');
        }

        $persistence = $this->repository->appendEvaluation(
            $evaluationId,
            $comparisonId,
            $reviewerRef,
            $decision,
            $rationale,
            $evidenceRefs,
            $recordedAt,
            $subjectHypothesisId
        );

        return [
            'format' => self::FORMAT,
            'workflow_status' => $persistence['status'] === 'APPENDED'
                ? 'HUMAN_REVIEW_EVENT_APPENDED'
                : 'IDENTICAL_HUMAN_REVIEW_EVENT_ALREADY_PRESENT',
            'comparison_id' => $comparisonId,
            'evaluation' => [
                'evaluation_id' => $evaluationId,
                'reviewer_ref' => $reviewerRef,
                'decision' => $decision,
                'subject_hypothesis_id' => $subjectHypothesisId,
                'rationale' => $rationale,
                'evidence_refs' => array_values(array_unique($evidenceRefs)),
                'recorded_at' => $recordedAt,
            ],
            'persistence' => $persistence,
            'reviewer_authentication' => 'NOT_PERFORMED_BY_THIS_COMPONENT',
            'evidence_reference_verification' => 'NOT_PERFORMED_OPAQUE_REFERENCES_ONLY',
            'truth_determination' => 'NOT_PERFORMED',
            'hypothesis_promotion' => 'PROHIBITED',
            'winner_selection' => 'PROHIBITED',
        ];
    }

    /**
     * Read the append-only review log; insertion order is not causal order.
     *
     * @return list<array<string,mixed>>
     */
    public function readHistory(string $comparisonId): array
    {
        if (trim($comparisonId) === '') {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_COMPARISON_ID_REQUIRED.');
        }
        if ($this->repository->findComparison($comparisonId) === null) {
            throw new InvalidArgumentException('TEMPORAL_REVIEW_COMPARISON_NOT_FOUND.');
        }
        return $this->repository->listEvaluations($comparisonId);
    }
}
