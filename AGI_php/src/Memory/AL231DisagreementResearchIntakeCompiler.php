<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-265 — deterministic disagreement decomposition and AL-123 intake compiler.
 *
 * This component preserves reviewer and coder observations as separate records.
 * It does not interpret rationale semantics, determine truth, vote, rank
 * hypotheses, select experiments, authorize actions, or invoke AL-123.
 */
final class AL231DisagreementResearchIntakeCompiler
{
    private const FORMAT = 'ithink.al231-disagreement-research-intake/1';

    private const AL123_REQUIRED_INPUTS = [
        'research_goal',
        'model_predictions',
        'available_experiment_candidates',
        'measurement_and_selection_mechanisms',
        'measurement_units_and_timebase',
        'outcome_space',
        'resource_budget',
        'safety_and_authority_constraints',
        'predeclared_quality_criteria',
        'context_and_applicability',
    ];

    public function __construct(
        private readonly AL231MatrixMemoryBridge $matrixMemory,
        private readonly AL231MatrixTemporalReviewBridge $reviewBridge
    ) {
    }

    /**
     * @param list<string> $comparisonIds All pairwise case IDs for the matrix.
     * @param array<string,mixed> $al123Context Only explicitly supplied AL-123 inputs.
     * @return array<string,mixed>
     */
    public function compile(
        string $matrixId,
        string $matrixVersion,
        array $comparisonIds,
        array $al123Context = []
    ): array {
        $matrixId = $this->required($matrixId, 'matrixId');
        $matrixVersion = $this->required($matrixVersion, 'matrixVersion');
        $snapshot = $this->matrixMemory->readVerifiedSnapshot($matrixId, $matrixVersion);
        if ($snapshot === null) {
            throw new InvalidArgumentException('AL265_PARENT_MATRIX_NOT_FOUND');
        }
        $report = $snapshot['report'] ?? null;
        if (!is_array($report)
            || ($report['analysis_contract'] ?? null) !== 'AL-AR04-231'
            || ($report['matrix_version'] ?? null) !== $matrixVersion
            || ($report['decision'] ?? null) !== 'NO_HYPOTHESIS_SELECTED') {
            throw new InvalidArgumentException('AL265_PARENT_MATRIX_ENVELOPE_INVALID');
        }

        $expectedCasePairs = $this->expectedComparisonPairs($matrixId, $matrixVersion, $report['hypotheses']);
        $expectedCases = array_keys($expectedCasePairs);
        $providedCases = $this->validateComparisonIds($comparisonIds);
        $expectedSorted = $expectedCases;
        $providedSorted = $providedCases;
        sort($expectedSorted, SORT_STRING);
        sort($providedSorted, SORT_STRING);
        if ($expectedSorted !== $providedSorted) {
            throw new InvalidArgumentException('AL265_PAIRWISE_CASE_SET_MUST_COVER_EXACT_PARENT_MATRIX');
        }

        $issues = [];
        $historyByComparison = [];
        foreach ($expectedCases as $comparisonId) {
            // Verify the stored case's parent matrix binding, both immutable
            // hypothesis snapshots, and evidence scope before reading events.
            $verifiedCase = $this->reviewBridge->readVerifiedPairwiseCase($comparisonId);
            if (($verifiedCase['parent_matrix_id'] ?? null) !== $matrixId
                || ($verifiedCase['parent_matrix_version'] ?? null) !== $matrixVersion
                || ($verifiedCase['left_hypothesis_id'] ?? null) !== $expectedCasePairs[$comparisonId]['left']
                || ($verifiedCase['right_hypothesis_id'] ?? null) !== $expectedCasePairs[$comparisonId]['right']) {
                throw new InvalidArgumentException('AL265_PAIRWISE_CASE_PARENT_BINDING_MISMATCH');
            }
            // readHistory verifies every append-only event's canonical digest.
            $history = $this->reviewBridge->readDecisionHistory($comparisonId);
            $historyByComparison[$comparisonId] = $history;
            $this->collectReviewIssues(
                $issues,
                $comparisonId,
                $expectedCasePairs[$comparisonId],
                $history
            );
        }

        $this->collectMatrixIssues($issues, $report);
        $this->sortIssues($issues);

        $missingInputs = [];
        foreach (self::AL123_REQUIRED_INPUTS as $field) {
            if (!$this->hasSuppliedValue($al123Context[$field] ?? null)) {
                $missingInputs[] = $field;
            }
        }

        $hypotheses = [];
        foreach ($report['hypotheses'] as $hypothesis) {
            $hypotheses[] = [
                'hypothesis_id' => $hypothesis['id'],
                'version' => $hypothesis['version'],
                'statement' => $hypothesis['statement'],
                'scope' => $hypothesis['scope'],
                'assumptions' => $hypothesis['assumptions'] ?? [],
                'predictions' => $hypothesis['predictions'],
                'falsifiers' => $hypothesis['falsifiers'],
                'operationalization_status' => $hypothesis['operationalization_status'] ?? 'UNKNOWN',
            ];
        }

        $reviewEvents = [];
        foreach ($historyByComparison as $comparisonId => $history) {
            foreach ($history as $event) {
                $reviewEvents[] = [
                    'comparison_id' => $comparisonId,
                    'evaluation_id' => $event['evaluation_id'],
                    'reviewer_ref' => $event['reviewer_ref'],
                    'decision' => $event['decision'],
                    'subject_hypothesis_id' => $event['subject_hypothesis_id'],
                    'rationale' => $event['rationale'],
                    'evidence_refs' => $event['evidence_refs'],
                    'evaluation_sha256' => $event['evaluation_sha256'],
                    'recorded_at' => $event['recorded_at'],
                ];
            }
        }

        $packet = [
            'format' => self::FORMAT,
            'schema_version' => '1.0.0',
            'source_matrix' => [
                'matrix_id' => $matrixId,
                'matrix_version' => $matrixVersion,
                'analysis_contract' => 'AL-AR04-231',
                'analysis_version' => $report['analysis_version'] ?? null,
                'decision' => 'NO_HYPOTHESIS_SELECTED',
                'matrix_status' => $report['status'] ?? 'UNKNOWN',
                'evidence_refs' => array_values(array_map(
                    static fn (array $item): string => $item['id'],
                    $report['evidence']
                )),
                'source_independence_groups' => $report['source_independence_groups'] ?? [],
            ],
            'hypotheses' => $hypotheses,
            'evidence_records' => $report['evidence'],
            'coded_relations' => $report['relations'],
            'pairwise_review_case_ids' => $expectedCases,
            'review_events' => $reviewEvents,
            'disagreement_items' => $issues,
            'research_questions' => $this->researchQuestions($issues, $hypotheses),
            'al123_handoff' => [
                'algorithm_id' => 'AL-AR04-123',
                'handoff_status' => $missingInputs === []
                    ? 'READY_FOR_AL123_REVIEW'
                    : 'BLOCKED_MISSING_INPUTS',
                'execution_status' => 'AL123_NOT_INVOKED',
                'provided_context' => $al123Context,
                'missing_required_inputs' => $missingInputs,
                'intake_contract' => [
                    'research_goal' => 'Resolve explicitly recorded disagreement or missing evidence without treating reviewer agreement as truth.',
                    'hypothesis_set' => $hypotheses,
                    'source_evidence_refs' => array_values(array_map(
                        static fn (array $item): string => $item['id'],
                        $report['evidence']
                    )),
                    'pairwise_prediction_requirements' => $this->predictionRequirements($hypotheses),
                    'candidate_generation_owner' => 'AL-AR04-123-03',
                    'discriminability_owner' => 'AL-AR04-123-04',
                    'model_adequacy_owner' => 'AL-AR04-123-06',
                    'robust_ranking_owner' => 'AL-AR04-123-07',
                    'safety_gate_owner' => 'AL-AR04-123-08',
                ],
            ],
            'epistemic_boundaries' => [
                'reviewer_authentication' => 'NOT_PERFORMED',
                'rationale_semantic_interpretation' => 'NOT_PERFORMED',
                'reviewer_vote_or_consensus' => 'NOT_COMPUTED',
                'hypothesis_truth_determination' => 'NOT_PERFORMED',
                'hypothesis_ranking' => 'NOT_PERFORMED',
                'experiment_selection' => 'NOT_PERFORMED',
                'protocol_registration' => 'NOT_PERFORMED',
                'authorization_granted' => false,
                'execution_performed' => false,
                'knowledge_promoted' => false,
                'world_model_modified' => false,
            ],
        ];
        $packet['packet_sha256'] = hash('sha256', $this->canonicalJson($packet));
        return $packet;
    }

    /**
     * @param list<array<string,mixed>> $hypotheses
     * @return array<string,array{left:string,right:string}>
     */
    private function expectedComparisonPairs(string $matrixId, string $matrixVersion, array $hypotheses): array
    {
        $pairs = [];
        for ($i = 0; $i < count($hypotheses); $i++) {
            for ($j = $i + 1; $j < count($hypotheses); $j++) {
                $left = $hypotheses[$i]['id'] ?? null;
                $right = $hypotheses[$j]['id'] ?? null;
                if (!is_string($left) || !is_string($right)) {
                    throw new InvalidArgumentException('AL265_HYPOTHESIS_ID_INVALID');
                }
                $id = 'AL231-PAIR-' . hash('sha256', $matrixId . '|' . $matrixVersion . '|' . $left . '|' . $right);
                $pairs[$id] = ['left' => $left, 'right' => $right];
            }
        }
        return $pairs;
    }

    /** @param list<string> $comparisonIds @return list<string> */
    private function validateComparisonIds(array $comparisonIds): array
    {
        if (!array_is_list($comparisonIds)) {
            throw new InvalidArgumentException('AL265_COMPARISON_IDS_MUST_BE_A_LIST');
        }
        $seen = [];
        foreach ($comparisonIds as $id) {
            if (!is_string($id) || trim($id) === '' || isset($seen[$id])) {
                throw new InvalidArgumentException('AL265_COMPARISON_ID_INVALID_OR_DUPLICATED');
            }
            $seen[$id] = true;
        }
        return $comparisonIds;
    }

    /**
     * @param array<string,array<string,mixed>> $issues
     * @param array{left:string,right:string} $pair
     * @param list<array<string,mixed>> $history
     */
    private function collectReviewIssues(
        array &$issues,
        string $comparisonId,
        array $pair,
        array $history
    ): void {
        $leftStances = [];
        $rightStances = [];
        foreach ($history as $event) {
            $decision = $event['decision'] ?? null;
            $subject = $event['subject_hypothesis_id'] ?? null;
            if (!in_array($decision, ['SUPPORTS', 'CHALLENGES'], true) || !is_string($subject)) {
                continue;
            }
            if ($subject === $pair['left']) {
                $side = $decision === 'SUPPORTS' ? 'LEFT' : 'RIGHT';
            } elseif ($subject === $pair['right']) {
                $side = $decision === 'SUPPORTS' ? 'RIGHT' : 'LEFT';
            } else {
                throw new InvalidArgumentException('AL265_REVIEW_EVENT_SUBJECT_OUTSIDE_EXPECTED_PAIR');
            }
            if ($side === 'LEFT') {
                $leftStances[] = $event['evaluation_id'];
            } else {
                $rightStances[] = $event['evaluation_id'];
            }
        }

        // Opposing pairwise positions are reported as a request for contextual
        // review, never as a vote, majority, consensus, or scientific verdict.
        if ($leftStances !== [] && $rightStances !== []) {
            $this->addIssue($issues, 'PAIRWISE_REVIEW_POSITION_DIVERGENCE', [
                'comparison_id' => $comparisonId,
                'left_hypothesis_id' => $pair['left'],
                'right_hypothesis_id' => $pair['right'],
                'left_position_evaluation_ids' => $leftStances,
                'right_position_evaluation_ids' => $rightStances,
                'source' => 'APPEND_ONLY_HUMAN_REVIEW_HISTORY',
            ]);
        }
        if ($history === []) {
            $this->addIssue($issues, 'PAIRWISE_REVIEW_NOT_YET_RECORDED', [
                'comparison_id' => $comparisonId,
                'left_hypothesis_id' => $pair['left'],
                'right_hypothesis_id' => $pair['right'],
                'source' => 'APPEND_ONLY_HUMAN_REVIEW_HISTORY',
            ]);
        }
        foreach ($history as $event) {
            if (($event['decision'] ?? null) === 'NEEDS_MORE_EVIDENCE') {
                $this->addIssue($issues, 'REVIEWER_REQUESTED_MORE_EVIDENCE', [
                    'comparison_id' => $comparisonId,
                    'evaluation_id' => $event['evaluation_id'],
                    'reviewer_ref' => $event['reviewer_ref'],
                    'evidence_refs' => $event['evidence_refs'],
                    'rationale' => $event['rationale'],
                ]);
            } elseif (($event['decision'] ?? null) === 'DEFERRED') {
                $this->addIssue($issues, 'PAIRWISE_REVIEW_DEFERRED', [
                    'comparison_id' => $comparisonId,
                    'evaluation_id' => $event['evaluation_id'],
                    'reviewer_ref' => $event['reviewer_ref'],
                    'rationale' => $event['rationale'],
                ]);
            }
        }
    }

    /** @param array<string,array<string,mixed>> $issues @param array<string,mixed> $report */
    private function collectMatrixIssues(array &$issues, array $report): void
    {
        foreach ($report['coding_disagreements'] as $item) {
            $this->addIssue($issues, 'RELATION_CODING_DISAGREEMENT', $item);
        }
        foreach ($report['missing_cells'] as $item) {
            $this->addIssue($issues, 'MISSING_MATRIX_CODING', $item);
        }
        foreach ($report['unknown_cells'] as $item) {
            $this->addIssue($issues, 'UNKNOWN_MATRIX_CODING', $item);
        }

        foreach ($report['matrix'] as $row) {
            foreach ($row['cells'] as $cell) {
                $diagnosticity = [];
                foreach ($cell['assignments'] as $assignment) {
                    $diagnosticity[$assignment['diagnosticity']] = true;
                }
                if (count($diagnosticity) > 1) {
                    $values = array_keys($diagnosticity);
                    sort($values, SORT_STRING);
                    $this->addIssue($issues, 'DIAGNOSTICITY_CODING_DISAGREEMENT', [
                        'evidence_id' => $row['evidence']['id'],
                        'hypothesis_id' => $cell['hypothesis_id'],
                        'diagnosticity_values' => $values,
                        'assignment_ids' => array_column($cell['assignments'], 'id'),
                    ]);
                }
            }
        }

        foreach ($report['evidence'] as $evidence) {
            if (($evidence['review_status'] ?? null) !== 'VERIFIED') {
                $this->addIssue($issues, 'EVIDENCE_VERIFICATION_INCOMPLETE', [
                    'evidence_id' => $evidence['id'],
                    'review_status' => $evidence['review_status'] ?? 'UNKNOWN',
                    'source_ref' => $evidence['source_ref'] ?? null,
                ]);
            }
        }
        foreach ($report['hypotheses'] as $hypothesis) {
            if (($hypothesis['operationalization_status'] ?? null) !== 'OPERATIONALIZED') {
                $this->addIssue($issues, 'HYPOTHESIS_NOT_OPERATIONALIZED', [
                    'hypothesis_id' => $hypothesis['id'],
                    'version' => $hypothesis['version'],
                    'predictions' => $hypothesis['predictions'] ?? [],
                    'falsifiers' => $hypothesis['falsifiers'] ?? [],
                ]);
            }
        }
    }

    /** @param array<string,array<string,mixed>> $issues */
    private function addIssue(array &$issues, string $type, array $details): void
    {
        $normalized = $this->normalize($details);
        $key = $type . ':' . $this->canonicalJson($normalized);
        $id = 'AL265-ISSUE-' . hash('sha256', $key);
        $issues[$id] = [
            'issue_id' => $id,
            'issue_type' => $type,
            'details' => $normalized,
        ];
    }

    /** @param array<string,array<string,mixed>> $issues */
    private function sortIssues(array &$issues): void
    {
        ksort($issues, SORT_STRING);
        $issues = array_values($issues);
    }

    /** @param list<array<string,mixed>> $issues @param list<array<string,mixed>> $hypotheses */
    private function researchQuestions(array $issues, array $hypotheses): array
    {
        $types = [];
        foreach ($issues as $issue) {
            $types[$issue['issue_type']] = true;
        }
        $questions = [];
        $map = [
            'RELATION_CODING_DISAGREEMENT' => 'Which operational coding rule and evidence feature explain the different reviewer relation assignments?',
            'DIAGNOSTICITY_CODING_DISAGREEMENT' => 'Which predeclared diagnosticity criterion explains the different assessments of how strongly this evidence distinguishes the hypothesis?',
            'PAIRWISE_REVIEW_POSITION_DIVERGENCE' => 'Which explicit prediction, assumption, scope condition, evidence subset, or falsifier explains the divergent positions recorded for this pair?',
            'MISSING_MATRIX_CODING' => 'What prevents a reviewer from coding this evidence against this hypothesis, and is the observation available and measurable?',
            'UNKNOWN_MATRIX_CODING' => 'Which missing information or measurement limitation prevents a determinate relation assignment?',
            'EVIDENCE_VERIFICATION_INCOMPLETE' => 'What provenance, integrity, calibration, or independent verification is still required for this evidence?',
            'HYPOTHESIS_NOT_OPERATIONALIZED' => 'Which observable prediction and falsification condition must be specified before experimental discrimination is possible?',
            'REVIEWER_REQUESTED_MORE_EVIDENCE' => 'What additional observation would address the recorded evidence request, and what competing outcomes are predicted?',
            'PAIRWISE_REVIEW_DEFERRED' => 'Which unresolved prerequisite must be satisfied before this pairwise review can continue?',
            'PAIRWISE_REVIEW_NOT_YET_RECORDED' => 'Is an independent pairwise review required, and which reviewer qualification and evidence scope should govern it?',
        ];
        foreach ($map as $type => $question) {
            if (isset($types[$type])) {
                $questions[] = ['trigger_issue_type' => $type, 'question' => $question];
            }
        }
        if ($questions === []) {
            $questions[] = [
                'trigger_issue_type' => 'NO_UNRESOLVED_DISAGREEMENT_DETECTED',
                'question' => 'Do the current hypotheses still make distinct, testable predictions under a common measurement and context model?',
            ];
        }
        return $questions;
    }

    /** @param list<array<string,mixed>> $hypotheses */
    private function predictionRequirements(array $hypotheses): array
    {
        $requirements = [];
        for ($i = 0; $i < count($hypotheses); $i++) {
            for ($j = $i + 1; $j < count($hypotheses); $j++) {
                $requirements[] = [
                    'left_hypothesis_id' => $hypotheses[$i]['id'],
                    'left_version' => $hypotheses[$i]['version'],
                    'right_hypothesis_id' => $hypotheses[$j]['id'],
                    'right_version' => $hypotheses[$j]['version'],
                    'left_predictions' => $hypotheses[$i]['predictions'],
                    'right_predictions' => $hypotheses[$j]['predictions'],
                    'left_falsifiers' => $hypotheses[$i]['falsifiers'],
                    'right_falsifiers' => $hypotheses[$j]['falsifiers'],
                    'status' => 'PREDICTION_MAPPING_REQUIRED_BY_AL123_02',
                ];
            }
        }
        return $requirements;
    }

    private function hasSuppliedValue(mixed $value): bool
    {
        if (is_string($value)) {
            return trim($value) !== '';
        }
        return is_array($value) && $value !== [];
    }

    private function required(string $value, string $field): string
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException('AL265_REQUIRED_FIELD:' . $field);
        }
        return $value;
    }

    private function canonicalJson(mixed $value): string
    {
        return json_encode(
            $this->normalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('AL265_CANONICAL_VALUE_MUST_BE_ARRAY_OR_SCALAR');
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
}
