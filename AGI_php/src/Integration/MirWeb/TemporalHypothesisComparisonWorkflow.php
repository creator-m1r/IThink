<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Integration\\MirWeb;

use InvalidArgumentException;

/**
 * Explicit single-pair orchestration for temporal hypothesis comparison.
 *
 * The engine remains pure. This workflow binds its canonical comparison sides
 * back to the exact caller-supplied source snapshots and persists one complete
 * comparison through the append-only SQLite repository.
 */
final class TemporalHypothesisComparisonWorkflow
{
    private const FORMAT = 'ithink-temporal-hypothesis-comparison-workflow/1';

    public function __construct(
        private readonly TemporalHypothesisComparisonEngine $engine,
        private readonly TemporalHypothesisComparisonSqliteRepository $repository
    ) {
    }

    /**
     * Compare one explicitly selected pair and persist it with exact snapshots.
     *
     * A single pair is intentional: no batch can partially persist several
     * comparisons while appearing to be one atomic workflow operation.
     *
     * @param array<string,mixed> $hypothesisSet
     * @param list<array<string,mixed>> $assertions
     * @param list<array<string,mixed>> $events
     * @param list<string> $requiredEvidenceClasses
     * @return array<string,mixed>
     */
    public function compareAndRecord(
        array $hypothesisSet,
        array $assertions,
        array $events,
        string $leftHypothesisId,
        string $rightHypothesisId,
        string $recordedAt,
        array $requiredEvidenceClasses = []
    ): array {
        if (trim($leftHypothesisId) === '' || trim($rightHypothesisId) === ''
            || $leftHypothesisId === $rightHypothesisId) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_PAIR_INVALID.');
        }
        if (($hypothesisSet['format'] ?? null) !== 'ithink-temporal-state-hypotheses/1'
            || !isset($hypothesisSet['hypotheses']) || !is_array($hypothesisSet['hypotheses'])) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_HYPOTHESIS_SET_INVALID.');
        }

        $sourceById = [];
        foreach ($hypothesisSet['hypotheses'] as $sourceSnapshot) {
            if (!is_array($sourceSnapshot)
                || !isset($sourceSnapshot['hypothesis_id'])
                || !is_string($sourceSnapshot['hypothesis_id'])
                || trim($sourceSnapshot['hypothesis_id']) === ''
                || isset($sourceById[$sourceSnapshot['hypothesis_id']])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_SOURCE_ID_INVALID_OR_DUPLICATE.');
            }
            $sourceById[$sourceSnapshot['hypothesis_id']] = $sourceSnapshot;
        }
        if (!isset($sourceById[$leftHypothesisId], $sourceById[$rightHypothesisId])) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_SOURCE_HYPOTHESIS_MISSING.');
        }

        $engineResult = $this->engine->compare(
            $hypothesisSet,
            $assertions,
            $events,
            [[
                'left_hypothesis_id' => $leftHypothesisId,
                'right_hypothesis_id' => $rightHypothesisId,
            ]],
            $requiredEvidenceClasses
        );
        if (($engineResult['comparison_count'] ?? null) !== 1
            || !isset($engineResult['comparisons'][0])
            || !is_array($engineResult['comparisons'][0])) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_EXPECTED_EXACTLY_ONE_RESULT.');
        }

        $comparison = $engineResult['comparisons'][0];
        $canonicalLeftId = $comparison['left_hypothesis_id'] ?? null;
        $canonicalRightId = $comparison['right_hypothesis_id'] ?? null;
        if (!is_string($canonicalLeftId) || !is_string($canonicalRightId)
            || !isset($sourceById[$canonicalLeftId], $sourceById[$canonicalRightId])) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_WORKFLOW_CANONICAL_SOURCE_BINDING_FAILED.');
        }

        // The engine canonicalizes pair orientation by hypothesis ID. Never
        // persist caller-order snapshots against canonical comparison fields.
        $leftSnapshot = $sourceById[$canonicalLeftId];
        $rightSnapshot = $sourceById[$canonicalRightId];
        $persistence = $this->repository->recordComparison(
            $comparison,
            $leftSnapshot,
            $rightSnapshot,
            $recordedAt
        );

        return [
            'format' => self::FORMAT,
            'workflow_status' => $persistence['status'] === 'RECORDED'
                ? 'COMPARISON_COMPUTED_AND_HISTORY_RECORDED'
                : 'COMPARISON_COMPUTED_AND_IDENTICAL_HISTORY_CONFIRMED',
            'comparison' => $comparison,
            'persistence' => $persistence,
            'human_evaluation' => 'NOT_APPENDED',
            'human_evaluation_requires_explicit_separate_call' => true,
            'winner_selection' => 'PROHIBITED',
            'automatic_fact_promotion' => false,
            'source_hypothesis_mutation' => false,
        ];
    }
}
