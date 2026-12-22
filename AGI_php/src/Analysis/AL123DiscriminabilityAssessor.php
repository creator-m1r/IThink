<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-268 — AL-123-04 discriminability assessment.
 *
 * Computes only numeric interval separability under an explicit, candidate-
 * specific measurement contract. It does not infer a measurement model,
 * causal structure, selection mechanism, or scientific verdict.
 */
final class AL123DiscriminabilityAssessor
{
    private const MAP_FORMAT = 'ithink.al123-pairwise-prediction-map/1';
    private const SPACE_FORMAT = 'ithink.al123-experiment-candidate-space/1';
    private const OUTPUT_FORMAT = 'ithink.al123-discriminability-assessment/1';

    /**
     * @param array<string,mixed> $candidateSpace AL-267 output.
     * @param array<string,mixed> $predictionMap AL-266 output.
     * @param array<string,array<string,mixed>> $measurementContracts keyed by candidate_id.
     * @return array<string,mixed>
     */
    public function assess(array $candidateSpace, array $predictionMap, array $measurementContracts): array
    {
        $this->verifyParent($candidateSpace, $predictionMap);
        if (!is_array($measurementContracts)) {
            throw new InvalidArgumentException('AL268_MEASUREMENT_CONTRACTS_MUST_BE_MAP');
        }

        $results = [];
        foreach ($candidateSpace['candidates'] as $candidate) {
            $candidateId = $candidate['candidate_id'] ?? null;
            if (!is_string($candidateId) || $candidateId === '') {
                throw new InvalidArgumentException('AL268_CANDIDATE_ID_INVALID');
            }
            if (!array_key_exists($candidateId, $measurementContracts)) {
                $results[] = [
                    'candidate_id' => $candidateId,
                    'status' => 'NOT_ASSESSED_MISSING_MEASUREMENT_CONTRACT',
                    'pair_results' => [],
                ];
                continue;
            }
            $contract = $measurementContracts[$candidateId];
            if (!is_array($contract)) {
                throw new InvalidArgumentException('AL268_MEASUREMENT_CONTRACT_MUST_BE_STRUCTURED');
            }
            $validated = $this->validateContract($contract);
            $pairs = [];
            foreach ($predictionMap['hypothesis_pairs'] as $pair) {
                $pairs[] = $this->assessPair($pair, $predictionMap['typed_predictions'], $validated);
            }
            $states = array_column($pairs, 'status');
            $status = $pairs === []
                ? 'NOT_ASSESSED_NO_HYPOTHESIS_PAIRS'
                : (in_array('INDETERMINATE', $states, true)
                    || in_array('NOT_ASSESSED', $states, true)
                    ? 'PARTIALLY_OR_FULLY_INDETERMINATE'
                    : (in_array('OVERLAPPING_OBSERVABLE_RANGES', $states, true)
                        ? 'CONTAINS_NON_DISCRIMINATING_PAIRS'
                        : 'ALL_ASSESSED_PAIRS_SEPARABLE_WITHIN_DECLARED_MODEL'));
            $results[] = [
                'candidate_id' => $candidateId,
                'status' => $status,
                'measurement_contract' => $validated,
                'pair_results' => $pairs,
            ];
        }

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-268',
            'parent_candidate_space' => [
                'format' => $candidateSpace['format'],
                'candidate_space_sha256' => $candidateSpace['candidate_space_sha256'],
            ],
            'parent_prediction_map' => [
                'format' => $predictionMap['format'],
                'map_sha256' => $predictionMap['map_sha256'],
            ],
            'status' => 'CONDITIONAL_NUMERIC_DISCRIMINABILITY_ASSESSMENT_ONLY',
            'candidate_assessments' => $results,
            'epistemic_boundaries' => [
                'assessment_scope' => 'NUMERIC_INTERVALS_UNDER_EXPLICIT_MEASUREMENT_CONTRACT_ONLY',
                'probability_or_statistical_power' => 'NOT_COMPUTED',
                'sampling_bias' => 'NOT_ESTIMATED; EXPLICIT_SELECTION_STATUS_REQUIRED',
                'causal_identification' => 'NOT_ESTABLISHED; EXPLICIT_CAUSAL_PATH_STATUS_REQUIRED',
                'instrument_calibration' => 'NOT_VERIFIED',
                'hypothesis_truth' => 'NOT_ASSESSED',
                'candidate_ranking' => 'NOT_PERFORMED',
                'experiment_selection' => false,
                'authorization_granted' => false,
                'execution_performed' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $result['assessment_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    /** @param array<string,mixed> $space @param array<string,mixed> $map */
    private function verifyParent(array $space, array $map): void
    {
        if (($space['format'] ?? null) !== self::SPACE_FORMAT
            || ($map['format'] ?? null) !== self::MAP_FORMAT
            || ($map['algorithm_id'] ?? null) !== 'AL-AR04-266') {
            throw new InvalidArgumentException('AL268_PARENT_FORMAT_INVALID');
        }
        foreach ([['space', $space, 'candidate_space_sha256'], ['map', $map, 'map_sha256']] as [$label, $parent, $field]) {
            $digest = $parent[$field] ?? null;
            if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
                throw new InvalidArgumentException('AL268_' . strtoupper($label) . '_DIGEST_INVALID');
            }
            $without = $parent;
            unset($without[$field]);
            if (!hash_equals(hash('sha256', $this->canonicalJson($without)), $digest)) {
                throw new InvalidArgumentException('AL268_' . strtoupper($label) . '_DIGEST_MISMATCH');
            }
        }
        if (($space['parent_prediction_map']['map_sha256'] ?? null) !== $map['map_sha256']
            || !is_array($space['candidates'] ?? null)
            || !array_is_list($space['candidates'])
            || !is_array($map['typed_predictions'] ?? null)
            || !is_array($map['hypothesis_pairs'] ?? null)) {
            throw new InvalidArgumentException('AL268_PARENT_PROVENANCE_OR_STRUCTURE_INVALID');
        }
    }

    /** @param array<string,mixed> $contract @return array<string,mixed> */
    private function validateContract(array $contract): array
    {
        foreach (['variable_id', 'outcome_id', 'unit', 'time_window', 'conditions', 'instrument_resolution', 'measurement_error_offsets', 'selection_status', 'causal_path_status'] as $field) {
            if (!array_key_exists($field, $contract)) {
                throw new InvalidArgumentException('AL268_CONTRACT_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        foreach (['variable_id', 'outcome_id', 'unit', 'time_window'] as $field) {
            if (!is_string($contract[$field]) || trim($contract[$field]) === '') {
                throw new InvalidArgumentException('AL268_CONTRACT_FIELD_INVALID_' . strtoupper($field));
            }
        }
        if (!is_array($contract['conditions']) || $contract['conditions'] === []) {
            throw new InvalidArgumentException('AL268_CONDITIONS_REQUIRED');
        }
        $this->finiteNumber($contract['instrument_resolution'], 'instrument_resolution');
        if ($contract['instrument_resolution'] < 0) {
            throw new InvalidArgumentException('AL268_INSTRUMENT_RESOLUTION_NEGATIVE');
        }
        $offsets = $contract['measurement_error_offsets'];
        if (!is_array($offsets)
            || !array_key_exists('lower', $offsets)
            || !array_key_exists('upper', $offsets)) {
            throw new InvalidArgumentException('AL268_MEASUREMENT_ERROR_OFFSETS_INVALID');
        }
        $this->finiteNumber($offsets['lower'], 'measurement_error_lower');
        $this->finiteNumber($offsets['upper'], 'measurement_error_upper');
        if ($offsets['lower'] > $offsets['upper']) {
            throw new InvalidArgumentException('AL268_MEASUREMENT_ERROR_OFFSETS_REVERSED');
        }
        if (!in_array($contract['selection_status'], ['ASSESSED_NO_BLOCKING_SELECTION', 'SELECTION_MECHANISM_POSSIBLY_BLOCKING', 'UNKNOWN'], true)) {
            throw new InvalidArgumentException('AL268_SELECTION_STATUS_INVALID');
        }
        if (!in_array($contract['causal_path_status'], ['NOT_APPLICABLE_NON_CAUSAL_CLAIM', 'ASSESSED_PATH_PRESERVED', 'PATH_POSSIBLY_BLOCKED', 'UNKNOWN'], true)) {
            throw new InvalidArgumentException('AL268_CAUSAL_PATH_STATUS_INVALID');
        }
        return [
            'variable_id' => $contract['variable_id'],
            'outcome_id' => $contract['outcome_id'],
            'unit' => $contract['unit'],
            'time_window' => $contract['time_window'],
            'conditions' => $contract['conditions'],
            'instrument_resolution' => (float) $contract['instrument_resolution'],
            'measurement_error_offsets' => [
                'lower' => (float) $offsets['lower'],
                'upper' => (float) $offsets['upper'],
            ],
            'selection_status' => $contract['selection_status'],
            'causal_path_status' => $contract['causal_path_status'],
            'instrument_calibration_ref' => $contract['instrument_calibration_ref'] ?? null,
            'sampling_model_ref' => $contract['sampling_model_ref'] ?? null,
            'causal_model_ref' => $contract['causal_model_ref'] ?? null,
        ];
    }

    /** @param array<string,mixed> $pair @param list<array<string,mixed>> $predictions @param array<string,mixed> $contract */
    private function assessPair(array $pair, array $predictions, array $contract): array
    {
        $left = $this->findPrediction($predictions, $pair['left_hypothesis']['hypothesis_id'] ?? null, $contract);
        $right = $this->findPrediction($predictions, $pair['right_hypothesis']['hypothesis_id'] ?? null, $contract);
        $base = [
            'left_hypothesis_id' => $pair['left_hypothesis']['hypothesis_id'] ?? null,
            'right_hypothesis_id' => $pair['right_hypothesis']['hypothesis_id'] ?? null,
            'left_prediction_ids' => array_column($left, 'prediction_id'),
            'right_prediction_ids' => array_column($right, 'prediction_id'),
        ];
        if ($left === [] || $right === []) {
            return $base + ['status' => 'NOT_ASSESSED', 'reason' => 'NO_PREDICTIONS_MATCH_CANDIDATE_MEASUREMENT_CONTRACT'];
        }
        $comparisons = [];
        foreach ($left as $lp) {
            foreach ($right as $rp) {
                $li = $this->observableInterval($lp, $contract['measurement_error_offsets']);
                $ri = $this->observableInterval($rp, $contract['measurement_error_offsets']);
                if ($li === null || $ri === null) {
                    $comparisons[] = ['status' => 'INDETERMINATE', 'reason' => 'NON_NUMERIC_OR_UNSUPPORTED_PREDICTION_OPERATOR'];
                    continue;
                }
                $overlap = max($li[0], $ri[0]) <= min($li[1], $ri[1]);
                if ($overlap) {
                    $comparisons[] = [
                        'status' => 'OVERLAPPING_OBSERVABLE_RANGES',
                        'left_observable_interval' => $li,
                        'right_observable_interval' => $ri,
                        'minimum_gap' => 0.0,
                        'instrument_resolution' => $contract['instrument_resolution'],
                    ];
                    continue;
                }
                $gap = $li[1] < $ri[0] ? $ri[0] - $li[1] : $li[0] - $ri[1];
                $comparisons[] = [
                    'status' => $gap > $contract['instrument_resolution']
                        ? 'SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL'
                        : 'INDETERMINATE_AT_DECLARED_INSTRUMENT_RESOLUTION',
                    'left_observable_interval' => $li,
                    'right_observable_interval' => $ri,
                    'minimum_gap' => $gap,
                    'instrument_resolution' => $contract['instrument_resolution'],
                ];
            }
        }
        $statuses = array_column($comparisons, 'status');
        if ($contract['selection_status'] !== 'ASSESSED_NO_BLOCKING_SELECTION') {
            return $base + [
                'status' => 'INDETERMINATE',
                'reason' => 'SELECTION_MECHANISM_NOT_CLEARED',
                'numeric_comparisons' => $comparisons,
            ];
        }
        if (!in_array($contract['causal_path_status'], ['ASSESSED_PATH_PRESERVED', 'NOT_APPLICABLE_NON_CAUSAL_CLAIM'], true)) {
            return $base + [
                'status' => 'INDETERMINATE',
                'reason' => 'CAUSAL_PATH_STATUS_NOT_CLEARED',
                'numeric_comparisons' => $comparisons,
            ];
        }
        if (in_array('INDETERMINATE', $statuses, true)
            || in_array('INDETERMINATE_AT_DECLARED_INSTRUMENT_RESOLUTION', $statuses, true)) {
            $status = 'INDETERMINATE';
        } elseif (in_array('OVERLAPPING_OBSERVABLE_RANGES', $statuses, true)) {
            $status = 'OVERLAPPING_OBSERVABLE_RANGES';
        } else {
            $status = 'SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL';
        }
        return $base + ['status' => $status, 'numeric_comparisons' => $comparisons];
    }

    /** @param list<array<string,mixed>> $predictions @return list<array<string,mixed>> */
    private function findPrediction(array $predictions, mixed $hypothesisId, array $contract): array
    {
        $matches = [];
        foreach ($predictions as $prediction) {
            if (($prediction['hypothesis_id'] ?? null) !== $hypothesisId
                || ($prediction['variable_id'] ?? null) !== $contract['variable_id']
                || ($prediction['outcome_id'] ?? null) !== $contract['outcome_id']
                || ($prediction['unit'] ?? null) !== $contract['unit']
                || ($prediction['time_window'] ?? null) !== $contract['time_window']
                || $this->canonicalJson($prediction['conditions'] ?? null) !== $this->canonicalJson($contract['conditions'])) {
                continue;
            }
            $matches[] = $prediction;
        }
        return $matches;
    }

    /** @param array<string,mixed> $prediction @param array{lower:float,upper:float} $error @return array{0:float,1:float}|null */
    private function observableInterval(array $prediction, array $error): ?array
    {
        $value = $prediction['value'] ?? null;
        if (!is_array($value)) {
            return null;
        }
        if (($prediction['operator'] ?? null) === 'EQ' && is_numeric($value['value'] ?? null)) {
            $lower = (float) $value['value'];
            $upper = $lower;
        } elseif (($prediction['operator'] ?? null) === 'INTERVAL'
            && is_numeric($value['lower'] ?? null) && is_numeric($value['upper'] ?? null)) {
            $lower = (float) $value['lower'];
            $upper = (float) $value['upper'];
        } else {
            return null;
        }
        $uncertainty = $prediction['uncertainty'] ?? null;
        if (is_array($uncertainty)) {
            if (!is_numeric($uncertainty['lower'] ?? null) || !is_numeric($uncertainty['upper'] ?? null)) {
                return null;
            }
            $lower += (float) $uncertainty['lower'];
            $upper += (float) $uncertainty['upper'];
        }
        return [
            $lower + $error['lower'],
            $upper + $error['upper'],
        ];
    }

    private function finiteNumber(mixed $value, string $field): void
    {
        if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
            throw new InvalidArgumentException('AL268_FINITE_NUMBER_REQUIRED_' . strtoupper($field));
        }
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL268_CANONICAL_JSON_FAILED');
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
