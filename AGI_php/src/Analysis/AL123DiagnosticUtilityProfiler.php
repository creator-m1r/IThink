<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-269 — deterministic, declared pair-coverage utility profile.
 *
 * This component does not estimate probabilities, entropy, expected information
 * gain, monetary value, or a scalar net utility. Pair weights are explicit
 * decision-relevance weights, never priors or likelihoods.
 */
final class AL123DiagnosticUtilityProfiler
{
    private const SPACE_FORMAT = 'ithink.al123-experiment-candidate-space/1';
    private const DISCRIMINABILITY_FORMAT = 'ithink.al123-discriminability-assessment/1';
    private const OUTPUT_FORMAT = 'ithink.al123-diagnostic-utility-profile/1';

    /**
     * @param array<string,mixed> $candidateSpace AL-267 candidate space.
     * @param array<string,mixed> $discriminability AL-268 result.
     * @param array<string,mixed> $decisionContract Explicit decision relevance weights.
     * @return array<string,mixed>
     */
    public function profile(array $candidateSpace, array $discriminability, array $predictionMap, array $decisionContract): array
    {
        $this->verifyParents($candidateSpace, $discriminability, $predictionMap);
        $contract = $this->validateDecisionContract($decisionContract);
        $pairIndex = $this->buildPairIndex($predictionMap['hypothesis_pairs']);
        $expectedPairIds = array_keys($pairIndex);
        sort($expectedPairIds, SORT_STRING);
        $weightIds = array_keys($contract['pair_relevance_weights']);
        sort($weightIds, SORT_STRING);
        if ($expectedPairIds !== $weightIds) {
            throw new InvalidArgumentException('AL269_PAIR_WEIGHT_COVERAGE_MUST_MATCH_EXACT_PAIR_UNIVERSE');
        }

        $totalWeight = array_sum($contract['pair_relevance_weights']);
        if (!is_finite($totalWeight) || $totalWeight <= 0.0) {
            throw new InvalidArgumentException('AL269_TOTAL_PAIR_RELEVANCE_WEIGHT_MUST_BE_POSITIVE');
        }

        $assessmentByCandidate = [];
        foreach ($discriminability['candidate_assessments'] as $item) {
            $id = $item['candidate_id'] ?? null;
            if (!is_array($item) || !is_string($id) || $id === '' || isset($assessmentByCandidate[$id])
                || !is_array($item['pair_results'] ?? null) || !array_is_list($item['pair_results'])) {
                throw new InvalidArgumentException('AL269_DUPLICATE_OR_INVALID_ASSESSMENT_CANDIDATE_ID');
            }
            $assessmentByCandidate[$id] = $item;
        }

        $candidateIds = [];
        foreach ($candidateSpace['candidates'] as $candidate) {
            $candidateId = $candidate['candidate_id'] ?? null;
            if (!is_array($candidate) || !is_string($candidateId) || $candidateId === '' || isset($candidateIds[$candidateId])) {
                throw new InvalidArgumentException('AL269_DUPLICATE_OR_INVALID_CANDIDATE_ID');
            }
            $candidateIds[$candidateId] = true;
        }
        if (array_diff_key($assessmentByCandidate, $candidateIds) !== []
            || array_diff_key($candidateIds, $assessmentByCandidate) !== []) {
            throw new InvalidArgumentException('AL269_CANDIDATE_ASSESSMENT_SET_MISMATCH');
        }

        $profiles = [];
        foreach ($candidateSpace['candidates'] as $candidate) {
            $candidateId = $candidate['candidate_id'];
            $assessment = $assessmentByCandidate[$candidateId] ?? null;
            if (!is_array($assessment)) {
                throw new InvalidArgumentException('AL269_DISCRIMINABILITY_CANDIDATE_MISSING');
            }
            $covered = [];
            $uncovered = [];
            $indeterminate = [];
            $notAssessed = [];
            $coveredWeight = 0.0;
            $uncoveredWeight = 0.0;
            $indeterminateWeight = 0.0;
            $notAssessedWeight = 0.0;
            $seen = [];

            foreach ($assessment['pair_results'] ?? [] as $pairResult) {
                $pairId = $this->pairIdFromResult($pairResult, $pairIndex);
                if (isset($seen[$pairId])) {
                    throw new InvalidArgumentException('AL269_DUPLICATE_PAIR_RESULT');
                }
                $seen[$pairId] = true;
                $weight = $contract['pair_relevance_weights'][$pairId];
                $status = $pairResult['status'] ?? null;
                $record = [
                    'pair_id' => $pairId,
                    'left_hypothesis_id' => $pairResult['left_hypothesis_id'],
                    'left_hypothesis_version' => $pairIndex[$pairId]['left_hypothesis_version'],
                    'right_hypothesis_id' => $pairResult['right_hypothesis_id'],
                    'right_hypothesis_version' => $pairIndex[$pairId]['right_hypothesis_version'],
                    'decision_relevance_weight' => $weight,
                    'discriminability_status' => $status,
                ];
                if ($status === 'SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL') {
                    $covered[] = $record;
                    $coveredWeight += $weight;
                } elseif ($status === 'OVERLAPPING_OBSERVABLE_RANGES') {
                    $uncovered[] = $record;
                    $uncoveredWeight += $weight;
                } elseif ($status === 'INDETERMINATE') {
                    $indeterminate[] = $record;
                    $indeterminateWeight += $weight;
                } elseif ($status === 'NOT_ASSESSED') {
                    $notAssessed[] = $record;
                    $notAssessedWeight += $weight;
                } else {
                    throw new InvalidArgumentException('AL269_UNKNOWN_DISCRIMINABILITY_STATUS');
                }
            }

            foreach ($expectedPairIds as $pairId) {
                if (!isset($seen[$pairId])) {
                    $notAssessed[] = [
                        'pair_id' => $pairId,
                        'left_hypothesis_id' => $pairIndex[$pairId]['left_hypothesis_id'],
                        'left_hypothesis_version' => $pairIndex[$pairId]['left_hypothesis_version'],
                        'right_hypothesis_id' => $pairIndex[$pairId]['right_hypothesis_id'],
                        'right_hypothesis_version' => $pairIndex[$pairId]['right_hypothesis_version'],
                        'decision_relevance_weight' => $contract['pair_relevance_weights'][$pairId],
                        'discriminability_status' => 'NOT_ASSESSED',
                        'reason' => 'PAIR_RESULT_MISSING_FROM_AL268_OUTPUT',
                    ];
                    $notAssessedWeight += $contract['pair_relevance_weights'][$pairId];
                }
            }

            foreach ([$covered, $uncovered, $indeterminate, $notAssessed] as &$partition) {
                usort($partition, static fn (array $a, array $b): int => strcmp($a['pair_id'], $b['pair_id']));
            }
            unset($partition);
            // Re-sum in stable pair-ID order, independent of provider result order.
            $coveredWeight = array_sum(array_column($covered, 'decision_relevance_weight'));
            $uncoveredWeight = array_sum(array_column($uncovered, 'decision_relevance_weight'));
            $indeterminateWeight = array_sum(array_column($indeterminate, 'decision_relevance_weight'));
            $notAssessedWeight = array_sum(array_column($notAssessed, 'decision_relevance_weight'));
            $coverageRatio = $coveredWeight / $totalWeight;
            $unresolvedWeight = $indeterminateWeight + $notAssessedWeight;
            $utilityStatus = $unresolvedWeight > 0.0
                ? 'PARTIALLY_UNRESOLVED_DECLARED_PAIR_COVERAGE'
                : ($uncoveredWeight > 0.0
                    ? 'DECLARED_PAIR_COVERAGE_HAS_NON_DISCRIMINATING_PAIRS'
                    : 'ALL_DECLARED_PAIR_WEIGHT_COVERED_WITHIN_AL268_MODEL');

            $profiles[] = [
                'candidate_id' => $candidateId,
                'diagnostic_utility_status' => $utilityStatus,
                'declared_pair_weight_total' => $totalWeight,
                'separable_pair_weight' => $coveredWeight,
                'overlapping_pair_weight' => $uncoveredWeight,
                'indeterminate_pair_weight' => $indeterminateWeight,
                'not_assessed_pair_weight' => $notAssessedWeight,
                'weighted_pair_coverage_ratio' => $coverageRatio,
                'separable_pairs' => $covered,
                'non_discriminating_pairs' => $uncovered,
                'indeterminate_pairs' => $indeterminate,
                'not_assessed_pairs' => $notAssessed,
                'candidate_operational_constraints' => [
                    'availability' => $candidate['availability'] ?? 'UNKNOWN',
                    'permission_state' => $candidate['permission_state'] ?? 'NOT_ASSESSED',
                    'required_permissions' => $candidate['required_permissions'] ?? [],
                    'safety_state' => $candidate['safety_state'] ?? 'UNKNOWN',
                    'resource_requirements' => $candidate['resource_requirements'] ?? [],
                    'reversibility' => $candidate['reversibility'] ?? ['status' => 'UNKNOWN'],
                ],
                'resource_cost_comparison' => 'NOT_COMPUTED; RESOURCE_REQUIREMENTS_PRESERVED_AS_DECLARED',
                'actionability' => 'NOT_ASSESSED; THIS_PROFILE_DOES_NOT_GRANT_PERMISSION',
            ];
        }

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-269',
            'parent_candidate_space' => [
                'format' => $candidateSpace['format'],
                'candidate_space_sha256' => $candidateSpace['candidate_space_sha256'],
            ],
            'parent_discriminability_assessment' => [
                'format' => $discriminability['format'],
                'assessment_sha256' => $discriminability['assessment_sha256'],
            ],
            'decision_contract' => $contract,
            'utility_model' => [
                'type' => 'DETERMINISTIC_WEIGHTED_PAIR_COVERAGE',
                'weights_interpretation' => 'DECLARED_DECISION_RELEVANCE_ONLY; NOT PROBABILITIES OR PRIORS',
                'coverage_ratio_interpretation' => 'SHARE_OF_DECLARED_PAIR_RELEVANCE_WEIGHT_WITH_SEPARABLE_STATUS_UNDER_AL268',
                'expected_information_gain' => 'NOT_COMPUTED',
                'entropy' => 'NOT_COMPUTED',
                'posterior_probability' => 'NOT_COMPUTED',
                'monetary_utility' => 'NOT_COMPUTED',
                'cost_effectiveness' => 'NOT_COMPUTED',
                'scalar_net_utility' => 'NOT_COMPUTED',
            ],
            'candidate_profiles' => $profiles,
            'epistemic_boundaries' => [
                'candidate_ranking' => 'NOT_PERFORMED',
                'experiment_selection' => false,
                'model_adequacy' => 'NOT_ASSESSED',
                'open_world_hypothesis_completeness' => 'NOT_ESTABLISHED',
                'hypothesis_truth' => 'NOT_ASSESSED',
                'authorization_granted' => false,
                'execution_performed' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $result['utility_profile_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    /** @param array<string,mixed> $space @param array<string,mixed> $assessment */
    private function verifyParents(array $space, array $assessment, array $predictionMap): void
    {
        if (($space['format'] ?? null) !== self::SPACE_FORMAT
            || ($assessment['format'] ?? null) !== self::DISCRIMINABILITY_FORMAT
            || ($assessment['algorithm_id'] ?? null) !== 'AL-AR04-268'
            || ($predictionMap['format'] ?? null) !== 'ithink.al123-pairwise-prediction-map/1'
            || ($predictionMap['algorithm_id'] ?? null) !== 'AL-AR04-266') {
            throw new InvalidArgumentException('AL269_PARENT_FORMAT_INVALID');
        }
        $this->verifyDigest($space, 'candidate_space_sha256', 'SPACE');
        $this->verifyDigest($assessment, 'assessment_sha256', 'ASSESSMENT');
        $this->verifyDigest($predictionMap, 'map_sha256', 'MAP');
        if (($assessment['parent_candidate_space']['candidate_space_sha256'] ?? null) !== $space['candidate_space_sha256']
            || ($assessment['parent_prediction_map']['map_sha256'] ?? null) !== $predictionMap['map_sha256']
            || ($space['parent_prediction_map']['map_sha256'] ?? null) !== $predictionMap['map_sha256']
            || !is_array($predictionMap['hypothesis_pairs'] ?? null)
            || !array_is_list($predictionMap['hypothesis_pairs'])
            || !is_array($space['candidates'] ?? null)
            || !array_is_list($space['candidates'])
            || !is_array($assessment['candidate_assessments'] ?? null)
            || !array_is_list($assessment['candidate_assessments'])) {
            throw new InvalidArgumentException('AL269_PARENT_PROVENANCE_OR_STRUCTURE_INVALID');
        }
    }

    /** @param array<string,mixed> $parent */
    private function verifyDigest(array $parent, string $field, string $label): void
    {
        $digest = $parent[$field] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL269_' . $label . '_DIGEST_INVALID');
        }
        $without = $parent;
        unset($without[$field]);
        if (!hash_equals(hash('sha256', $this->canonicalJson($without)), $digest)) {
            throw new InvalidArgumentException('AL269_' . $label . '_DIGEST_MISMATCH');
        }
    }

    /** @param array<string,mixed> $contract @return array<string,mixed> */
    private function validateDecisionContract(array $contract): array
    {
        foreach (['decision_context_id', 'decision_context_description', 'weight_basis_ref', 'pair_relevance_weights'] as $field) {
            if (!array_key_exists($field, $contract)) {
                throw new InvalidArgumentException('AL269_DECISION_CONTRACT_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        foreach (['decision_context_id', 'decision_context_description', 'weight_basis_ref'] as $field) {
            if (!is_string($contract[$field]) || trim($contract[$field]) === '') {
                throw new InvalidArgumentException('AL269_DECISION_CONTRACT_FIELD_INVALID_' . strtoupper($field));
            }
        }
        if (!is_array($contract['pair_relevance_weights']) || $contract['pair_relevance_weights'] === []) {
            throw new InvalidArgumentException('AL269_PAIR_RELEVANCE_WEIGHTS_REQUIRED');
        }
        $weights = [];
        foreach ($contract['pair_relevance_weights'] as $pairId => $weight) {
            if (!is_string($pairId) || !preg_match('/^PAIR-[a-f0-9]{24}$/D', $pairId)) {
                throw new InvalidArgumentException('AL269_PAIR_WEIGHT_ID_INVALID');
            }
            if ((!is_int($weight) && !is_float($weight)) || !is_finite((float) $weight) || $weight <= 0) {
                throw new InvalidArgumentException('AL269_PAIR_WEIGHT_MUST_BE_FINITE_POSITIVE');
            }
            $weights[$pairId] = (float) $weight;
        }
        ksort($weights, SORT_STRING);
        return [
            'decision_context_id' => $contract['decision_context_id'],
            'decision_context_description' => $contract['decision_context_description'],
            'weight_basis_ref' => $contract['weight_basis_ref'],
            'pair_relevance_weights' => $weights,
            'weights_are_probabilities' => false,
            'weight_normalization' => 'NOT_REQUIRED; RATIO_IS_SCALE_INVARIANT',
        ];
    }

    /** @param list<array<string,mixed>> $assessments @return array<string,array<string,string>> */
    private function buildPairIndex(array $pairs): array
    {
        $index = [];
        foreach ($pairs as $pair) {
            $left = $pair['left_hypothesis']['id'] ?? null;
            $right = $pair['right_hypothesis']['id'] ?? null;
            $leftVersion = $pair['left_hypothesis']['version'] ?? null;
            $rightVersion = $pair['right_hypothesis']['version'] ?? null;
            if (!is_string($left) || !is_string($right) || !is_string($leftVersion) || !is_string($rightVersion)
                || $left === '' || $right === '' || $left === $right || $leftVersion === '' || $rightVersion === '') {
                throw new InvalidArgumentException('AL269_HYPOTHESIS_PAIR_IDENTITY_INVALID');
            }
            $id = $this->pairId($left, $leftVersion, $right, $rightVersion);
            if (isset($index[$id])) {
                throw new InvalidArgumentException('AL269_DUPLICATE_HYPOTHESIS_PAIR');
            }
            $index[$id] = [
                'left_hypothesis_id' => $left, 'left_hypothesis_version' => $leftVersion,
                'right_hypothesis_id' => $right, 'right_hypothesis_version' => $rightVersion,
            ];
        }
        if ($index === []) {
            throw new InvalidArgumentException('AL269_HYPOTHESIS_PAIR_UNIVERSE_EMPTY');
        }
        ksort($index, SORT_STRING);
        return $index;
    }

    /** @param array<string,mixed> $pair @param array<string,array<string,string>> $index */
    private function pairIdFromResult(array $pair, array $index): string
    {
        $left = $pair['left_hypothesis_id'] ?? null;
        $right = $pair['right_hypothesis_id'] ?? null;
        if (!is_string($left) || !is_string($right)) {
            throw new InvalidArgumentException('AL269_PAIR_RESULT_IDENTITY_INVALID');
        }
        $matches = [];
        foreach ($index as $id => $identity) {
            if ($identity['left_hypothesis_id'] === $left && $identity['right_hypothesis_id'] === $right) $matches[] = $id;
        }
        if (count($matches) !== 1) {
            throw new InvalidArgumentException('AL269_PAIR_RESULT_OUTSIDE_OR_AMBIGUOUS_PARENT_UNIVERSE');
        }
        $id = $matches[0];
        if (!isset($index[$id]) || $index[$id]['left_hypothesis_id'] !== $left || $index[$id]['right_hypothesis_id'] !== $right) {
            throw new InvalidArgumentException('AL269_PAIR_RESULT_OUTSIDE_PARENT_UNIVERSE');
        }
        return $id;
    }

    private function pairId(string $left, string $leftVersion, string $right, string $rightVersion): string
    {
        return 'PAIR-' . substr(hash('sha256', $left . '@' . $leftVersion . "\0" . $right . '@' . $rightVersion), 0, 24);
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL269_CANONICAL_JSON_FAILED');
        }
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $child) {
            $value[$key] = $this->sortRecursively($child);
        }
        return $value;
    }
}
