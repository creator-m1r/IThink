<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDOException;
use RuntimeException;
use Throwable;

/**
 * AL-264 — version-pinned bridge from AL-231 reports into the existing
 * append-only HypothesisMemoryRepository.
 *
 * This class does not create evidence or hypothesis records. They must already
 * exist in the canonical memory repository under the exact identities and
 * versions referenced by the AL-231 report. It stores the complete report and
 * all matrix cells using the existing immutable tables and event ledger.
 */
final class AL231MatrixMemoryBridge
{
    public const BRIDGE_VERSION = '1.0.0';

    public function __construct(
        private readonly HypothesisMemoryRepository $memory
    ) {
    }

    /**
     * @param array<string,mixed> $report Complete AL-231 analyzer report.
     * @param array<string,mixed> $canonicalEvidenceBundle AL-261 evidence bundle.
     * @return array<string,mixed>
     */
    public function persistSnapshot(
        string $matrixId,
        array $report,
        array $canonicalEvidenceBundle,
        string $actor
    ): array {
        $matrixId = $this->required($matrixId, 'matrixId');
        $actor = $this->required($actor, 'actor');
        $this->validateReportEnvelope($report);
        $bundleIndex = $this->indexCanonicalEvidence($canonicalEvidenceBundle);
        $this->validateHypothesisPins($report['hypotheses']);
        $this->validateEvidencePins($report['evidence'], $bundleIndex);
        $this->validateMatrixStructure($report);

        $expectedHash = hash('sha256', HypothesisMemoryRepository::encode($report));
        $matrixVersion = $report['matrix_version'];

        $existing = $this->memory->getMatrixSnapshot($matrixId, $matrixVersion);
        if ($existing !== null) {
            return $this->verifiedExisting($existing, $expectedHash, $matrixId, $matrixVersion);
        }

        try {
            $stored = $this->memory->storeMatrixSnapshot($matrixId, $report, $actor);
        } catch (PDOException $error) {
            // A concurrent writer may have inserted the immutable snapshot after
            // the read-before-write. Accept only byte-equivalent canonical content.
            $raced = $this->memory->getMatrixSnapshot($matrixId, $matrixVersion);
            if ($raced !== null) {
                return $this->verifiedExisting($raced, $expectedHash, $matrixId, $matrixVersion);
            }
            throw $error;
        } catch (Throwable $error) {
            throw $error;
        }

        $readBack = $this->memory->getMatrixSnapshot($matrixId, $matrixVersion);
        if ($readBack === null) {
            throw new RuntimeException('AL264_SNAPSHOT_READBACK_MISSING');
        }
        $result = $this->verifiedExisting($readBack, $expectedHash, $matrixId, $matrixVersion);
        $result['status'] = 'PERSISTED';
        $result['created_by'] = $stored['created_by'] ?? $actor;
        return $result;
    }

    /**
     * Extract the validated AL-231 artifact from a complete AL-261 report and
     * persist it through the same canonical bridge.
     *
     * @param array<string,mixed> $claimAssessment
     * @return array<string,mixed>
     */
    public function persistFromClaimAssessment(
        string $matrixId,
        array $claimAssessment,
        string $actor
    ): array {
        if (($claimAssessment['schema_id'] ?? null) !== 'ithink.independent-scientific-claim-assessment'
            || ($claimAssessment['schema_version'] ?? null) !== '1.0.0'
            || !in_array($claimAssessment['verdict'] ?? null, [
                'SUPPORTED_WITHIN_DECLARED_SCOPE', 'SUPPORTED_WITH_LIMITATIONS',
                'INSUFFICIENT_SUPPORT', 'INCONCLUSIVE', 'INVALID_EVIDENCE',
            ], true)
            || !is_string($claimAssessment['report_sha256'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/D', $claimAssessment['report_sha256']) !== 1
            || !is_array($claimAssessment['claims'] ?? null)
            || ($claimAssessment['claims']['claim_truth_established'] ?? null) !== false
            || ($claimAssessment['claims']['knowledge_promoted'] ?? null) !== false
            || ($claimAssessment['claims']['authorization_granted'] ?? null) !== false
            || ($claimAssessment['claims']['execution_performed'] ?? null) !== false
            || !is_array($claimAssessment['evidence'] ?? null)) {
            throw new InvalidArgumentException('AL264_AL261_ASSESSMENT_ENVELOPE_INVALID');
        }
        $assessmentCopy = $claimAssessment;
        unset($assessmentCopy['report_sha256']);
        $expectedAssessmentDigest = hash('sha256', ReplayPlanValidator::canonicalJson($assessmentCopy));
        if (!hash_equals($expectedAssessmentDigest, $claimAssessment['report_sha256'])) {
            throw new InvalidArgumentException('AL264_AL261_ASSESSMENT_DIGEST_MISMATCH');
        }
        $dimensionAssessments = $claimAssessment['evidence']['dimension_assessments'] ?? null;
        $bundle = $claimAssessment['evidence']['evidence_bundle'] ?? null;
        if (!is_array($dimensionAssessments) || !array_is_list($dimensionAssessments) || !is_array($bundle)) {
            throw new InvalidArgumentException('AL264_AL261_DIMENSION_ASSESSMENTS_OR_BUNDLE_MISSING');
        }
        $matches = [];
        foreach ($dimensionAssessments as $dimensionAssessment) {
            if (is_array($dimensionAssessment)
                && ($dimensionAssessment['dimension'] ?? null) === 'competing_explanations_and_falsifiers') {
                $matches[] = $dimensionAssessment;
            }
        }
        if (count($matches) !== 1) {
            throw new InvalidArgumentException('AL264_AL231_DIMENSION_ARTIFACT_MUST_BE_UNIQUE');
        }
        $dimensionAssessment = $matches[0];
        if (($dimensionAssessment['provider_id'] ?? null) !== 'AL-AR04-231'
            || ($dimensionAssessment['provider_version'] ?? null) !== '1.0.0'
            || !in_array($dimensionAssessment['status'] ?? null, ['CONCERN', 'INDETERMINATE'], true)
            || !is_array($dimensionAssessment['algorithm_artifacts'] ?? null)
            || !is_array($dimensionAssessment['algorithm_artifacts']['al231_matrix_report'] ?? null)) {
            throw new InvalidArgumentException('AL264_AL231_NORMALIZED_ARTIFACT_MISSING_OR_UNTRUSTED');
        }
        return $this->persistSnapshot(
            $matrixId,
            $dimensionAssessment['algorithm_artifacts']['al231_matrix_report'],
            $bundle,
            $actor
        );
    }

    /**
     * Read an immutable snapshot and verify its canonical content hash.
     * This is a read operation; it never rewinds or changes memory history.
     *
     * @return array<string,mixed>|null
     */
    public function readVerifiedSnapshot(string $matrixId, string $matrixVersion): ?array
    {
        $matrixId = $this->required($matrixId, 'matrixId');
        $matrixVersion = $this->required($matrixVersion, 'matrixVersion');
        $snapshot = $this->memory->getMatrixSnapshot($matrixId, $matrixVersion);
        if ($snapshot === null) {
            return null;
        }
        $report = $snapshot['report'] ?? null;
        if (!is_array($report)) {
            throw new RuntimeException('AL264_STORED_REPORT_INVALID');
        }
        $this->validateReportEnvelope($report);
        $this->validateMatrixStructure($report);
        if (($report['matrix_version'] ?? null) !== $matrixVersion) {
            throw new RuntimeException('AL264_STORED_REPORT_VERSION_MISMATCH');
        }
        $expectedHash = hash('sha256', HypothesisMemoryRepository::encode($report));
        return $this->verifiedExisting($snapshot, $expectedHash, $matrixId, $matrixVersion);
    }

    /** @param array<string,mixed> $report */
    private function validateReportEnvelope(array $report): void
    {
        if (($report['analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($report['analysis_version'] ?? null) !== '1.0.0'
            || !is_string($report['matrix_version'] ?? null)
            || trim($report['matrix_version']) === ''
            || ($report['execution_authorized'] ?? null) !== false
            || ($report['decision'] ?? null) !== 'NO_HYPOTHESIS_SELECTED'
            || ($report['ranking'] ?? null) !== null
            || ($report['probabilities'] ?? null) !== null) {
            throw new InvalidArgumentException('AL264_REPORT_ENVELOPE_OR_EPISTEMIC_BOUNDARY_INVALID');
        }
        foreach ([
            'hypotheses', 'evidence', 'relations', 'matrix', 'hypothesis_profiles',
            'diagnostic_contradictions', 'missing_cells', 'unknown_cells',
            'coding_disagreements', 'limitations',
        ] as $field) {
            if (!is_array($report[$field] ?? null) || !array_is_list($report[$field])) {
                throw new InvalidArgumentException('AL264_REPORT_LIST_REQUIRED:' . $field);
            }
        }
        if (!is_array($report['source_independence_groups'] ?? null)) {
            throw new InvalidArgumentException('AL264_SOURCE_INDEPENDENCE_GROUP_MAP_REQUIRED');
        }
        foreach ($report['source_independence_groups'] as $group => $members) {
            if (!is_string($group) || trim($group) === ''
                || !is_array($members) || !array_is_list($members)) {
                throw new InvalidArgumentException('AL264_SOURCE_INDEPENDENCE_GROUP_ENTRY_INVALID');
            }
            foreach ($members as $evidenceId) {
                if (!is_string($evidenceId) || trim($evidenceId) === '') {
                    throw new InvalidArgumentException('AL264_SOURCE_INDEPENDENCE_MEMBER_INVALID');
                }
            }
        }
        if (!in_array($report['status'] ?? null, [
            'COMPLETE_WITH_UNRESOLVED_MATRIX_CELLS',
            'COMPLETE_CODED_MATRIX_REQUIRES_HUMAN_INTERPRETATION',
        ], true)
            || !is_bool($report['all_hypotheses_have_verified_contradictions'] ?? null)
            || !is_bool($report['new_hypothesis_branch_recommended'] ?? null)) {
            throw new InvalidArgumentException('AL264_REPORT_STATUS_OR_BOOLEAN_FIELDS_INVALID');
        }
        if (count($report['hypotheses']) < 2 || $report['evidence'] === [] || $report['matrix'] === []) {
            throw new InvalidArgumentException('AL264_REPORT_REQUIRES_COMPETING_HYPOTHESES_AND_EVIDENCE');
        }
    }

    /**
     * @param array<string,mixed> $bundle
     * @return array<string,array<string,mixed>>
     */
    private function indexCanonicalEvidence(array $bundle): array
    {
        $items = $bundle['evidence_items'] ?? null;
        if (!is_array($items) || !array_is_list($items)) {
            throw new InvalidArgumentException('AL264_CANONICAL_EVIDENCE_ITEMS_REQUIRED');
        }
        $index = [];
        foreach ($items as $item) {
            if (!is_array($item)
                || !is_string($item['evidence_id'] ?? null) || trim($item['evidence_id']) === ''
                || !is_string($item['version'] ?? null) || trim($item['version']) === ''
                || !is_string($item['evidence_status'] ?? null)
                || !is_string($item['provenance_ref'] ?? null)
                || !is_string($item['source_independence_group'] ?? null)) {
                throw new InvalidArgumentException('AL264_CANONICAL_EVIDENCE_ITEM_INVALID');
            }
            $reference = $item['evidence_id'] . '@' . $item['version'];
            if (isset($index[$reference])) {
                throw new InvalidArgumentException('AL264_DUPLICATE_CANONICAL_EVIDENCE_REFERENCE:' . $reference);
            }
            $index[$reference] = $item;
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $hypotheses */
    private function validateHypothesisPins(array $hypotheses): void
    {
        $seen = [];
        foreach ($hypotheses as $hypothesis) {
            if (!is_array($hypothesis)
                || !is_string($hypothesis['id'] ?? null)
                || !is_string($hypothesis['version'] ?? null)
                || preg_match('/^[1-9][0-9]*$/D', $hypothesis['version']) !== 1) {
                throw new InvalidArgumentException('AL264_HYPOTHESIS_VERSION_MUST_MAP_TO_EXISTING_INTEGER_MEMORY_VERSION');
            }
            if (isset($seen[$hypothesis['id']])) {
                throw new InvalidArgumentException('AL264_DUPLICATE_HYPOTHESIS_ID:' . $hypothesis['id']);
            }
            $seen[$hypothesis['id']] = true;
            $version = (int) $hypothesis['version'];
            if ((string) $version !== $hypothesis['version']) {
                throw new InvalidArgumentException('AL264_HYPOTHESIS_VERSION_OUT_OF_RANGE');
            }
            $stored = $this->memory->getHypothesis($hypothesis['id'], $version);
            if ($stored === null) {
                throw new InvalidArgumentException('AL264_UNKNOWN_HYPOTHESIS_VERSION:' . $hypothesis['id'] . '@' . $hypothesis['version']);
            }
            $content = $stored['content'] ?? null;
            if (!is_array($content)
                || ($content['hypothesis_id'] ?? null) !== $hypothesis['id']
                || ($content['statement'] ?? null) !== ($hypothesis['statement'] ?? null)
                || ($content['scope'] ?? null) !== ($hypothesis['scope'] ?? null)
                || ($content['predictions'] ?? null) !== ($hypothesis['predictions'] ?? null)
                || ($content['falsifiers'] ?? null) !== ($hypothesis['falsifiers'] ?? null)
                || ($content['assumptions'] ?? []) !== ($hypothesis['assumptions'] ?? [])) {
                throw new InvalidArgumentException('AL264_HYPOTHESIS_SNAPSHOT_CONTENT_MISMATCH:' . $hypothesis['id']);
            }
        }
    }

    /**
     * @param list<array<string,mixed>> $evidence
     * @param array<string,array<string,mixed>> $bundleIndex
     */
    private function validateEvidencePins(array $evidence, array $bundleIndex): void
    {
        $seen = [];
        foreach ($evidence as $item) {
            if (!is_array($item) || !is_string($item['id'] ?? null) || trim($item['id']) === '') {
                throw new InvalidArgumentException('AL264_MATRIX_EVIDENCE_ID_REQUIRED');
            }
            $reference = $item['id'];
            if (isset($seen[$reference])) {
                throw new InvalidArgumentException('AL264_DUPLICATE_MATRIX_EVIDENCE_ID:' . $reference);
            }
            $seen[$reference] = true;
            $canonical = $bundleIndex[$reference] ?? null;
            if ($canonical === null) {
                throw new InvalidArgumentException('AL264_MATRIX_EVIDENCE_NOT_IN_CANONICAL_BUNDLE:' . $reference);
            }
            if (($item['review_status'] ?? null) !== $canonical['evidence_status']
                || ($item['source_ref'] ?? null) !== $canonical['provenance_ref']
                || ($item['source_independence_group'] ?? null) !== $canonical['source_independence_group']) {
                throw new InvalidArgumentException('AL264_MATRIX_EVIDENCE_AUTHORITY_FIELDS_MISMATCH:' . $reference);
            }
            $stored = $this->memory->getEvidence($reference);
            if ($stored === null) {
                throw new InvalidArgumentException('AL264_VERSIONED_EVIDENCE_NOT_REGISTERED_IN_MEMORY:' . $reference);
            }
            foreach (['description', 'review_status', 'observation_state', 'source_ref', 'source_independence_group'] as $field) {
                if (($stored[$field] ?? null) !== ($item[$field] ?? null)) {
                    throw new InvalidArgumentException('AL264_STORED_EVIDENCE_MISMATCH:' . $reference . ':' . $field);
                }
            }
        }
    }

    /**
     * @param array<string,mixed> $report
     */
    private function validateMatrixStructure(array $report): void
    {
        $hypothesisIds = [];
        foreach ($report['hypotheses'] as $hypothesis) {
            $hypothesisIds[$hypothesis['id']] = true;
        }
        $evidenceIds = [];
        foreach ($report['evidence'] as $evidence) {
            $evidenceIds[$evidence['id']] = true;
        }
        $rowEvidenceIds = [];
        $matrixAssignments = [];
        $relationIds = [];
        foreach ($report['matrix'] as $row) {
            if (!is_array($row) || !is_array($row['evidence'] ?? null)
                || !is_string($row['evidence']['id'] ?? null)
                || !is_array($row['cells'] ?? null) || !array_is_list($row['cells'])) {
                throw new InvalidArgumentException('AL264_MATRIX_ROW_OR_CELL_LIST_INVALID');
            }
            $evidenceId = $row['evidence']['id'];
            if (!isset($evidenceIds[$evidenceId]) || isset($rowEvidenceIds[$evidenceId])) {
                throw new InvalidArgumentException('AL264_MATRIX_ROW_EVIDENCE_REFERENCE_INVALID:' . $evidenceId);
            }
            $rowEvidenceIds[$evidenceId] = true;
            $cellHypotheses = [];
            foreach ($row['cells'] as $cell) {
                if (!is_array($cell) || !is_string($cell['hypothesis_id'] ?? null)
                    || !isset($hypothesisIds[$cell['hypothesis_id']])
                    || !is_string($cell['status'] ?? null)
                    || !is_array($cell['assignments'] ?? null) || !array_is_list($cell['assignments'])) {
                    throw new InvalidArgumentException('AL264_MATRIX_CELL_SHAPE_INVALID');
                }
                $hypothesisId = $cell['hypothesis_id'];
                if (isset($cellHypotheses[$hypothesisId])) {
                    throw new InvalidArgumentException('AL264_DUPLICATE_MATRIX_CELL:' . $evidenceId . ':' . $hypothesisId);
                }
                $cellHypotheses[$hypothesisId] = true;
                foreach ($cell['assignments'] as $assignment) {
                    if (!is_array($assignment)
                        || !is_string($assignment['id'] ?? null) || trim($assignment['id']) === ''
                        || !is_string($assignment['hypothesis_id'] ?? null)
                        || $assignment['hypothesis_id'] !== $hypothesisId
                        || !is_string($assignment['evidence_id'] ?? null)
                        || $assignment['evidence_id'] !== $evidenceId
                        || !in_array($assignment['relation'] ?? null, ['CONSISTENT', 'INCONSISTENT', 'NEUTRAL', 'NOT_APPLICABLE', 'UNKNOWN'], true)
                        || !in_array($assignment['diagnosticity'] ?? null, ['HIGH', 'MEDIUM', 'LOW', 'UNKNOWN'], true)
                        || !is_string($assignment['rationale'] ?? null) || trim($assignment['rationale']) === ''
                        || !is_string($assignment['coder_id'] ?? null) || trim($assignment['coder_id']) === ''
                        || !is_array($assignment['assumptions'] ?? null)) {
                        throw new InvalidArgumentException('AL264_MATRIX_ASSIGNMENT_INVALID');
                    }
                    if (isset($relationIds[$assignment['id']])) {
                        throw new InvalidArgumentException('AL264_DUPLICATE_MATRIX_RELATION_ID:' . $assignment['id']);
                    }
                    $relationIds[$assignment['id']] = true;
                    $matrixAssignments[] = $assignment;
                }
            }
            if (count($cellHypotheses) !== count($hypothesisIds)) {
                throw new InvalidArgumentException('AL264_MATRIX_ROW_DOES_NOT_COVER_EVERY_HYPOTHESIS:' . $evidenceId);
            }
        }
        if (count($rowEvidenceIds) !== count($evidenceIds)) {
            throw new InvalidArgumentException('AL264_MATRIX_DOES_NOT_COVER_EVERY_EVIDENCE_ITEM');
        }
        $declaredRelations = $report['relations'];
        foreach ($declaredRelations as $relation) {
            if (!is_array($relation) || !is_string($relation['id'] ?? null) || trim($relation['id']) === '') {
                throw new InvalidArgumentException('AL264_DECLARED_RELATION_INVALID');
            }
        }
        usort($matrixAssignments, static fn (array $a, array $b): int => $a['id'] <=> $b['id']);
        usort($declaredRelations, static fn (array $a, array $b): int => $a['id'] <=> $b['id']);
        if (HypothesisMemoryRepository::encode($matrixAssignments) !== HypothesisMemoryRepository::encode($declaredRelations)) {
            throw new InvalidArgumentException('AL264_MATRIX_ASSIGNMENTS_DIFFER_FROM_DECLARED_RELATIONS');
        }
    }

    /** @param array<string,mixed> $snapshot
     *  @return array<string,mixed>
     */
    private function verifiedExisting(
        array $snapshot,
        string $expectedHash,
        string $matrixId,
        string $matrixVersion
    ): array {
        if (($snapshot['matrix_id'] ?? null) !== $matrixId
            || ($snapshot['matrix_version'] ?? null) !== $matrixVersion
            || !is_string($snapshot['content_hash'] ?? null)
            || !hash_equals($expectedHash, $snapshot['content_hash'])) {
            throw new RuntimeException('AL264_IMMUTABLE_SNAPSHOT_ID_COLLISION_OR_CONTENT_HASH_MISMATCH');
        }
        $report = $snapshot['report'] ?? null;
        if (!is_array($report)
            || ($report['analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($report['matrix_version'] ?? null) !== $matrixVersion) {
            throw new RuntimeException('AL264_STORED_REPORT_IDENTITY_MISMATCH');
        }
        $this->validateReportEnvelope($report);
        $this->validateMatrixStructure($report);
        $cells = $snapshot['cells'] ?? null;
        if (!is_array($cells) || !array_is_list($cells)) {
            throw new RuntimeException('AL264_MATRIX_CELL_READBACK_INVALID');
        }
        $expectedCells = [];
        foreach (($report['matrix'] ?? []) as $row) {
            if (!is_array($row) || !is_array($row['evidence'] ?? null) || !is_array($row['cells'] ?? null)) {
                throw new RuntimeException('AL264_STORED_MATRIX_ROW_INVALID');
            }
            $evidenceId = $row['evidence']['id'] ?? null;
            if (!is_string($evidenceId) || trim($evidenceId) === '') {
                throw new RuntimeException('AL264_STORED_MATRIX_EVIDENCE_ID_INVALID');
            }
            foreach ($row['cells'] as $cell) {
                if (!is_array($cell) || !is_string($cell['hypothesis_id'] ?? null)) {
                    throw new RuntimeException('AL264_STORED_MATRIX_CELL_INVALID');
                }
                $key = $evidenceId . '|' . $cell['hypothesis_id'];
                if (isset($expectedCells[$key])) {
                    throw new RuntimeException('AL264_DUPLICATE_MATRIX_CELL_IN_REPORT');
                }
                $expectedCells[$key] = [
                    'status' => $cell['status'] ?? null,
                    'assignments' => $cell['assignments'] ?? [],
                ];
            }
        }
        $storedCells = [];
        foreach ($cells as $cell) {
            if (!is_array($cell) || !is_string($cell['evidence_id'] ?? null)
                || !is_string($cell['hypothesis_id'] ?? null)) {
                throw new RuntimeException('AL264_MATRIX_CELL_READBACK_INVALID');
            }
            $key = $cell['evidence_id'] . '|' . $cell['hypothesis_id'];
            if (isset($storedCells[$key])) {
                throw new RuntimeException('AL264_DUPLICATE_MATRIX_CELL_IN_STORAGE');
            }
            $storedCells[$key] = [
                'status' => $cell['cell_status'] ?? null,
                'assignments' => $cell['assignments'] ?? [],
            ];
        }
        if (HypothesisMemoryRepository::encode($expectedCells) !== HypothesisMemoryRepository::encode($storedCells)) {
            throw new RuntimeException('AL264_MATRIX_CELL_READBACK_CONTENT_MISMATCH');
        }
        return [
            'status' => 'ALREADY_PERSISTED_IDENTICALLY',
            'matrix_id' => $matrixId,
            'matrix_version' => $matrixVersion,
            'content_hash' => $snapshot['content_hash'],
            'cell_count' => count($cells),
            'report' => $snapshot['report'] ?? null,
            'cells' => $cells,
            'history_mutated' => false,
            'hypothesis_promoted' => false,
            'winner_selected' => false,
            'experiment_executed' => false,
        ];
    }

    private function required(string $value, string $field): string
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException('AL264_REQUIRED_FIELD:' . $field);
        }
        return $value;
    }
}
