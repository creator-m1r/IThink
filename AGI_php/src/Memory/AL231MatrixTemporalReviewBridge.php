<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\Integration\MirWeb\TemporalHypothesisComparisonSqliteRepository;
use IThink\AgiPhp\Integration\MirWeb\TemporalHypothesisReviewWorkflow;
use InvalidArgumentException;

/**
 * AL-264 pairwise review projection over the existing append-only temporal
 * comparison/evaluation repository.
 *
 * An N-hypothesis matrix becomes N*(N-1)/2 pairwise review cases. Each case
 * points back to the exact parent AL-231 matrix snapshot. Human decisions are
 * appended by the existing workflow; this bridge never authenticates reviewers
 * or interprets a decision as a scientific verdict.
 */
final class AL231MatrixTemporalReviewBridge
{
    private const COMPARISON_FORMAT = 'ithink-temporal-hypothesis-comparisons/1';

    public function __construct(
        private readonly AL231MatrixMemoryBridge $matrixMemory,
        private readonly TemporalHypothesisComparisonSqliteRepository $repository,
        private readonly TemporalHypothesisReviewWorkflow $workflow
    ) {
    }

    /**
     * @param array<string,mixed> $report Complete AL-231 report.
     * @return list<array<string,mixed>>
     */
    public function registerPairwiseReviewCases(
        string $matrixId,
        array $report,
        string $recordedAt
    ): array {
        $matrixId = $this->required($matrixId, 'matrixId');
        $this->validateReport($report);
        $parentSnapshot = $this->matrixMemory->readVerifiedSnapshot($matrixId, $report['matrix_version']);
        if ($parentSnapshot === null
            || HypothesisMemoryRepository::encode($parentSnapshot['report'] ?? []) !== HypothesisMemoryRepository::encode($report)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_REQUIRES_EXACT_PERSISTED_PARENT_MATRIX');
        }
        $hypotheses = $report['hypotheses'];
        $evidenceRefs = array_values(array_unique(array_column($report['evidence'], 'id')));
        sort($evidenceRefs, SORT_STRING);
        $cases = [];

        for ($leftIndex = 0; $leftIndex < count($hypotheses); $leftIndex++) {
            for ($rightIndex = $leftIndex + 1; $rightIndex < count($hypotheses); $rightIndex++) {
                $left = $this->reviewSnapshot($matrixId, $report['matrix_version'], $hypotheses[$leftIndex]);
                $right = $this->reviewSnapshot($matrixId, $report['matrix_version'], $hypotheses[$rightIndex]);
                $leftId = $left['hypothesis_id'];
                $rightId = $right['hypothesis_id'];
                $comparisonId = 'AL231-PAIR-' . hash(
                    'sha256',
                    $matrixId . '|' . $report['matrix_version'] . '|' . $leftId . '|' . $rightId
                );
                $comparison = [
                    'format' => self::COMPARISON_FORMAT,
                    'comparison_id' => $comparisonId,
                    'left_hypothesis_id' => $leftId,
                    'right_hypothesis_id' => $rightId,
                    'status' => 'PENDING_HUMAN_REVIEW',
                    'left_hypothesis_snapshot_sha256' => hash('sha256', $this->canonicalJson($left)),
                    'right_hypothesis_snapshot_sha256' => hash('sha256', $this->canonicalJson($right)),
                    'parent_matrix_id' => $matrixId,
                    'parent_matrix_version' => $report['matrix_version'],
                    'parent_analysis_contract' => 'AL-AR04-231',
                    'matrix_evidence_refs' => $evidenceRefs,
                    'review_scope' => 'PAIRWISE_ONLY_NOT_GLOBAL_MATRIX_VERDICT',
                ];
                $persistence = $this->repository->recordComparison($comparison, $left, $right, $recordedAt);
                $cases[] = [
                    'comparison_id' => $comparisonId,
                    'left_hypothesis_id' => $leftId,
                    'right_hypothesis_id' => $rightId,
                    'comparison_sha256' => $persistence['comparison_sha256'],
                    'persistence_status' => $persistence['status'],
                    'parent_matrix_id' => $matrixId,
                    'parent_matrix_version' => $report['matrix_version'],
                ];
            }
        }
        return $cases;
    }

    /**
     * Append a human decision through the existing review workflow.
     *
     * @param list<string> $evidenceRefs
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
        $comparison = $this->repository->findComparison($this->required($comparisonId, 'comparisonId'));
        if ($comparison === null) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_CASE_NOT_FOUND');
        }
        $record = $comparison['comparison'] ?? null;
        if (!is_array($record)
            || ($record['parent_analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($record['review_scope'] ?? null) !== 'PAIRWISE_ONLY_NOT_GLOBAL_MATRIX_VERDICT'
            || !is_array($record['matrix_evidence_refs'] ?? null)
            || !array_is_list($record['matrix_evidence_refs'])) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_CASE_ENVELOPE_INVALID');
        }
        $parentMatrixId = $record['parent_matrix_id'] ?? null;
        $parentMatrixVersion = $record['parent_matrix_version'] ?? null;
        if (!is_string($parentMatrixId) || !is_string($parentMatrixVersion)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_PARENT_MATRIX_REFERENCE_INVALID');
        }
        $parentSnapshot = $this->matrixMemory->readVerifiedSnapshot($parentMatrixId, $parentMatrixVersion);
        if ($parentSnapshot === null) {
            throw new InvalidArgumentException('AL264_PAIRWISE_PARENT_MATRIX_NOT_FOUND');
        }
        $actualEvidenceRefs = array_values(array_unique(array_column($parentSnapshot['report']['evidence'] ?? [], 'id')));
        sort($actualEvidenceRefs, SORT_STRING);
        $declaredEvidenceRefs = $record['matrix_evidence_refs'];
        sort($declaredEvidenceRefs, SORT_STRING);
        if ($actualEvidenceRefs !== $declaredEvidenceRefs) {
            throw new InvalidArgumentException('AL264_PAIRWISE_EVIDENCE_SCOPE_MISMATCH');
        }
        $allowed = array_fill_keys($actualEvidenceRefs, true);
        foreach ($evidenceRefs as $reference) {
            if (!is_string($reference) || !isset($allowed[$reference])) {
                throw new InvalidArgumentException('AL264_REVIEW_EVIDENCE_OUTSIDE_PARENT_MATRIX');
            }
        }
        return $this->workflow->submitDecision(
            $evaluationId,
            $comparisonId,
            $reviewerRef,
            $decision,
            $rationale,
            $evidenceRefs,
            $recordedAt,
            $subjectHypothesisId
        );
    }

    /**
     * Read and verify that a persisted pairwise case is an exact projection of
     * the named immutable AL-231 parent matrix.
     *
     * @return array<string,mixed>
     */
    public function readVerifiedPairwiseCase(string $comparisonId): array
    {
        $comparisonId = $this->required($comparisonId, 'comparisonId');
        $stored = $this->repository->findComparison($comparisonId);
        if ($stored === null) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_CASE_NOT_FOUND');
        }
        $record = $stored['comparison'] ?? null;
        if (!is_array($record)
            || ($stored['comparison_format'] ?? null) !== self::COMPARISON_FORMAT
            || ($record['format'] ?? null) !== self::COMPARISON_FORMAT
            || ($record['comparison_id'] ?? null) !== $comparisonId
            || ($record['parent_analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($record['review_scope'] ?? null) !== 'PAIRWISE_ONLY_NOT_GLOBAL_MATRIX_VERDICT'
            || !is_string($record['parent_matrix_id'] ?? null)
            || !is_string($record['parent_matrix_version'] ?? null)
            || !is_string($record['left_hypothesis_id'] ?? null)
            || !is_string($record['right_hypothesis_id'] ?? null)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_CASE_ENVELOPE_INVALID');
        }
        $matrixId = $record['parent_matrix_id'];
        $matrixVersion = $record['parent_matrix_version'];
        $parent = $this->matrixMemory->readVerifiedSnapshot($matrixId, $matrixVersion);
        if ($parent === null) {
            throw new InvalidArgumentException('AL264_PAIRWISE_PARENT_MATRIX_NOT_FOUND');
        }
        $report = $parent['report'] ?? null;
        if (!is_array($report) || !is_array($report['hypotheses'] ?? null) || !is_array($report['evidence'] ?? null)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_PARENT_MATRIX_CONTENT_INVALID');
        }
        $hypothesisIndex = [];
        foreach ($report['hypotheses'] as $hypothesis) {
            if (is_array($hypothesis) && is_string($hypothesis['id'] ?? null)) {
                $hypothesisIndex[$hypothesis['id']] = $hypothesis;
            }
        }
        $leftId = $record['left_hypothesis_id'];
        $rightId = $record['right_hypothesis_id'];
        if ($leftId === $rightId || !isset($hypothesisIndex[$leftId], $hypothesisIndex[$rightId])) {
            throw new InvalidArgumentException('AL264_PAIRWISE_HYPOTHESIS_NOT_IN_PARENT_MATRIX');
        }
        $expectedId = 'AL231-PAIR-' . hash('sha256', $matrixId . '|' . $matrixVersion . '|' . $leftId . '|' . $rightId);
        if (!hash_equals($expectedId, $comparisonId)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_CASE_ID_PARENT_BINDING_MISMATCH');
        }
        $left = $this->reviewSnapshot($matrixId, $matrixVersion, $hypothesisIndex[$leftId]);
        $right = $this->reviewSnapshot($matrixId, $matrixVersion, $hypothesisIndex[$rightId]);
        if (!hash_equals((string) ($record['left_hypothesis_snapshot_sha256'] ?? ''), hash('sha256', $this->canonicalJson($left)))
            || !hash_equals((string) ($record['right_hypothesis_snapshot_sha256'] ?? ''), hash('sha256', $this->canonicalJson($right)))) {
            throw new InvalidArgumentException('AL264_PAIRWISE_SNAPSHOT_PARENT_BINDING_MISMATCH');
        }
        $storedSnapshots = $stored['snapshots'] ?? null;
        if (!is_array($storedSnapshots) || count($storedSnapshots) !== 2) {
            throw new InvalidArgumentException('AL264_PAIRWISE_SNAPSHOT_SET_INVALID');
        }
        $snapshotBySide = [];
        foreach ($storedSnapshots as $item) {
            if (!is_array($item) || !is_string($item['side'] ?? null) || isset($snapshotBySide[$item['side']])) {
                throw new InvalidArgumentException('AL264_PAIRWISE_SNAPSHOT_SIDE_INVALID');
            }
            $snapshotBySide[$item['side']] = $item;
        }
        foreach (['LEFT' => [$leftId, $left], 'RIGHT' => [$rightId, $right]] as $side => [$expectedHypothesisId, $expectedSnapshot]) {
            $item = $snapshotBySide[$side] ?? null;
            if (!is_array($item)
                || !is_array($item['hypothesis'] ?? null)
                || ($item['hypothesis_id'] ?? null) !== $expectedHypothesisId
                || HypothesisMemoryRepository::encode($item['hypothesis']) !== HypothesisMemoryRepository::encode($expectedSnapshot)
                || !hash_equals(hash('sha256', $this->canonicalJson($expectedSnapshot)), (string) ($item['snapshot_sha256'] ?? ''))) {
                throw new InvalidArgumentException('AL264_PAIRWISE_SNAPSHOT_DOES_NOT_MATCH_PARENT_MATRIX');
            }
        }
        $actualEvidenceRefs = array_values(array_unique(array_column($report['evidence'], 'id')));
        sort($actualEvidenceRefs, SORT_STRING);
        $declaredEvidenceRefs = $record['matrix_evidence_refs'] ?? null;
        if (!is_array($declaredEvidenceRefs) || !array_is_list($declaredEvidenceRefs)) {
            throw new InvalidArgumentException('AL264_PAIRWISE_EVIDENCE_SCOPE_INVALID');
        }
        sort($declaredEvidenceRefs, SORT_STRING);
        if ($actualEvidenceRefs !== $declaredEvidenceRefs) {
            throw new InvalidArgumentException('AL264_PAIRWISE_EVIDENCE_SCOPE_MISMATCH');
        }
        return [
            'comparison_id' => $comparisonId,
            'comparison_sha256' => $stored['comparison_sha256'],
            'parent_matrix_id' => $matrixId,
            'parent_matrix_version' => $matrixVersion,
            'left_hypothesis_id' => $leftId,
            'right_hypothesis_id' => $rightId,
            'evidence_refs' => $actualEvidenceRefs,
        ];
    }

    /** @return list<array<string,mixed>> */
    public function readDecisionHistory(string $comparisonId): array
    {
        return $this->workflow->readHistory($this->required($comparisonId, 'comparisonId'));
    }

    /** @param array<string,mixed> $report */
    private function validateReport(array $report): void
    {
        if (($report['analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($report['decision'] ?? null) !== 'NO_HYPOTHESIS_SELECTED'
            || !is_string($report['matrix_version'] ?? null)
            || trim($report['matrix_version']) === ''
            || !is_array($report['hypotheses'] ?? null)
            || !array_is_list($report['hypotheses'])
            || count($report['hypotheses']) < 2
            || !is_array($report['evidence'] ?? null)
            || !array_is_list($report['evidence'])
            || $report['evidence'] === []) {
            throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_REQUIRES_COMPLETE_AL231_MATRIX_ENVELOPE');
        }
        foreach ($report['evidence'] as $item) {
            if (!is_array($item) || !is_string($item['id'] ?? null) || trim($item['id']) === '') {
                throw new InvalidArgumentException('AL264_PAIRWISE_REVIEW_EVIDENCE_REFERENCE_INVALID');
            }
        }
    }

    /** @param array<string,mixed> $hypothesis
     *  @return array<string,mixed>
     */
    private function reviewSnapshot(string $matrixId, string $matrixVersion, array $hypothesis): array
    {
        foreach (['id', 'version', 'statement', 'scope', 'predictions', 'falsifiers'] as $field) {
            if (!array_key_exists($field, $hypothesis)) {
                throw new InvalidArgumentException('AL264_PAIRWISE_HYPOTHESIS_FIELD_REQUIRED:' . $field);
            }
        }
        return [
            'hypothesis_id' => $this->required($hypothesis['id'], 'hypothesis id'),
            'version' => $this->required($hypothesis['version'], 'hypothesis version'),
            'statement' => $this->required($hypothesis['statement'], 'hypothesis statement'),
            'scope' => $hypothesis['scope'],
            'assumptions' => $hypothesis['assumptions'] ?? [],
            'predictions' => $hypothesis['predictions'],
            'falsifiers' => $hypothesis['falsifiers'],
            'parent_matrix_id' => $matrixId,
            'parent_matrix_version' => $matrixVersion,
        ];
    }

    private function canonicalJson(mixed $value): string
    {
        $normalized = $this->normalize($value);
        return json_encode(
            $normalized,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('AL264_REVIEW_SNAPSHOT_REQUIRES_SCALAR_OR_ARRAY_VALUES');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn (mixed $item): mixed => $this->normalize($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->normalize($item);
        }
        return $value;
    }

    private function required(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException('AL264_REQUIRED_TEXT:' . $field);
        }
        return $value;
    }
}
