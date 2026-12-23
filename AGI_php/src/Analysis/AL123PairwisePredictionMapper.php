<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-266 — explicit pairwise prediction mapping.
 *
 * The mapper does not extract scientific predictions from prose. It accepts
 * typed, reviewer/owner supplied operationalizations and compares only records
 * with explicitly compatible variable, outcome, condition, unit and timebase.
 * Unsupported or absent semantics remain UNKNOWN/INCOMPARABLE.
 */
final class AL123PairwisePredictionMapper
{
    private const INPUT_FORMAT = 'ithink.al231-disagreement-research-intake/1';
    private const OUTPUT_FORMAT = 'ithink.al123-pairwise-prediction-map/1';
    private const OPERATORS = ['EQ', 'GT', 'GTE', 'LT', 'LTE', 'INTERVAL', 'CATEGORICAL'];
    private const REQUIRED_CONTEXT = [
        'measurement_units_and_timebase',
        'measurement_and_selection_mechanisms',
        'outcome_space',
        'context_and_applicability',
    ];

    /**
     * @param array<string,mixed> $intake AL-265 immutable intake packet.
     * @param list<array<string,mixed>> $operationalizations Explicit typed predictions.
     * @param array<string,mixed> $measurementContext Explicit measurement semantics.
     * @return array<string,mixed>
     */
    public function map(
        array $intake,
        array $operationalizations,
        array $measurementContext
    ): array {
        if (($intake['format'] ?? null) !== self::INPUT_FORMAT
            || ($intake['al123_handoff']['algorithm_id'] ?? null) !== 'AL-AR04-123'
            || ($intake['source_matrix']['decision'] ?? null) !== 'NO_HYPOTHESIS_SELECTED') {
            throw new InvalidArgumentException('AL266_INVALID_AL265_INTAKE_PACKET');
        }
        $packetDigest = $intake['packet_sha256'] ?? null;
        if (!is_string($packetDigest) || preg_match('/^[a-f0-9]{64}$/D', $packetDigest) !== 1) {
            throw new InvalidArgumentException('AL266_AL265_PACKET_DIGEST_INVALID');
        }
        $packetWithoutDigest = $intake;
        unset($packetWithoutDigest['packet_sha256']);
        $expectedPacketDigest = hash('sha256', $this->canonicalJson($packetWithoutDigest));
        if (!hash_equals($expectedPacketDigest, $packetDigest)) {
            throw new InvalidArgumentException('AL266_AL265_PACKET_DIGEST_MISMATCH');
        }
        if (!array_is_list($operationalizations)) {
            throw new InvalidArgumentException('AL266_OPERATIONALIZATIONS_MUST_BE_LIST');
        }

        $hypotheses = $intake['hypotheses'] ?? null;
        if (!is_array($hypotheses) || count($hypotheses) < 2) {
            throw new InvalidArgumentException('AL266_AT_LEAST_TWO_HYPOTHESES_REQUIRED');
        }
        $hypothesisIndex = [];
        foreach ($hypotheses as $hypothesis) {
            if (!is_array($hypothesis) || !is_string($hypothesis['hypothesis_id'] ?? null)
                || !is_string($hypothesis['version'] ?? null)) {
                throw new InvalidArgumentException('AL266_HYPOTHESIS_IDENTITY_INVALID');
            }
            if (isset($hypothesisIndex[$hypothesis['hypothesis_id']])) {
                throw new InvalidArgumentException('AL266_DUPLICATE_HYPOTHESIS_ID');
            }
            $hypothesisIndex[$hypothesis['hypothesis_id']] = $hypothesis;
        }

        $normalized = [];
        $seenPredictionIds = [];
        foreach ($operationalizations as $index => $item) {
            $prediction = $this->validatePrediction($item, $index, $hypothesisIndex);
            if (isset($seenPredictionIds[$prediction['prediction_id']])) {
                throw new InvalidArgumentException('AL266_DUPLICATE_PREDICTION_ID');
            }
            $seenPredictionIds[$prediction['prediction_id']] = true;
            $normalized[$prediction['hypothesis_id']][] = $prediction;
        }

        $missingHypotheses = [];
        foreach ($hypothesisIndex as $id => $_) {
            if (empty($normalized[$id])) {
                $missingHypotheses[] = $id;
            }
        }

        $missingContext = [];
        foreach (self::REQUIRED_CONTEXT as $field) {
            if (!$this->hasValue($measurementContext[$field] ?? null)) {
                $missingContext[] = $field;
            }
        }

        $normalizedPredictions = [];
        foreach ($hypothesisIndex as $hypothesisId => $_hypothesis) {
            foreach ($normalized[$hypothesisId] ?? [] as $prediction) {
                $normalizedPredictions[] = $prediction;
            }
        }

        $pairs = [];
        $ids = array_keys($hypothesisIndex);
        for ($i = 0; $i < count($ids); $i++) {
            for ($j = $i + 1; $j < count($ids); $j++) {
                $leftId = $ids[$i];
                $rightId = $ids[$j];
                $pairs[] = $this->compareHypothesisPair(
                    $hypothesisIndex[$leftId],
                    $hypothesisIndex[$rightId],
                    $normalized[$leftId] ?? [],
                    $normalized[$rightId] ?? []
                );
            }
        }

        $allComparisons = [];
        foreach ($pairs as $pair) {
            foreach ($pair['prediction_comparisons'] as $comparison) {
                $allComparisons[] = $comparison;
            }
        }
        $hasUnresolved = $allComparisons === [];
        foreach ($allComparisons as $comparison) {
            if (($comparison['comparability'] ?? null) !== 'COMPARABLE') {
                $hasUnresolved = true;
                break;
            }
        }
        $status = $missingHypotheses !== [] || $missingContext !== []
            ? 'INCOMPLETE_OPERATIONALIZATION'
            : ($hasUnresolved
                ? 'MAPPED_WITH_UNRESOLVED_COMPARABILITY'
                : 'MAPPED_COMPARABLE_PREDICTIONS_NOT_SCIENTIFIC_VERDICT');

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-266',
            'source_intake' => [
                'packet_sha256' => $intake['packet_sha256'] ?? null,
                'matrix_id' => $intake['source_matrix']['matrix_id'] ?? null,
                'matrix_version' => $intake['source_matrix']['matrix_version'] ?? null,
            ],
            'status' => $status,
            'hypothesis_count' => count($hypothesisIndex),
            'prediction_count' => count($operationalizations),
            'typed_predictions' => $normalizedPredictions,
            'missing_hypothesis_operationalizations' => $missingHypotheses,
            'missing_measurement_context' => $missingContext,
            'measurement_context' => $measurementContext,
            'hypothesis_pairs' => $pairs,
            'comparison_summary' => [
                'comparison_count' => count($allComparisons),
                'comparable_count' => count(array_filter($allComparisons, static fn (array $item): bool => ($item['comparability'] ?? null) === 'COMPARABLE')),
                'incomparable_count' => count(array_filter($allComparisons, static fn (array $item): bool => ($item['comparability'] ?? null) === 'INCOMPARABLE')),
                'insufficient_count' => count(array_filter($allComparisons, static fn (array $item): bool => ($item['comparability'] ?? null) === 'INSUFFICIENT')),
            ],
            'epistemic_boundaries' => [
                'natural_language_prediction_extraction' => 'NOT_PERFORMED',
                'untyped_prediction_inference' => 'NOT_PERFORMED',
                'uncertainty_defaulting' => 'NOT_PERFORMED',
                'hypothesis_ranking' => 'NOT_PERFORMED',
                'experiment_selection' => 'NOT_PERFORMED',
                'causal_inference' => 'NOT_PERFORMED',
                'authorization_granted' => false,
                'execution_performed' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $result['map_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    /** @param array<string,mixed> $item @param array<string,array<string,mixed>> $hypotheses
     *  @return array<string,mixed>
     */
    private function validatePrediction(array $item, int $index, array $hypotheses): array
    {
        foreach (['prediction_id', 'hypothesis_id', 'variable_id', 'outcome_id', 'unit', 'time_window', 'operator'] as $field) {
            if (!is_string($item[$field] ?? null) || trim($item[$field]) === '') {
                throw new InvalidArgumentException('AL266_PREDICTION_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        if (!isset($hypotheses[$item['hypothesis_id']])) {
            throw new InvalidArgumentException('AL266_PREDICTION_REFERENCES_UNKNOWN_HYPOTHESIS');
        }
        if (!in_array($item['operator'], self::OPERATORS, true)) {
            throw new InvalidArgumentException('AL266_UNSUPPORTED_PREDICTION_OPERATOR');
        }
        if (!is_array($item['conditions'] ?? null) || !is_array($item['value'] ?? null)) {
            throw new InvalidArgumentException('AL266_TYPED_CONDITIONS_AND_VALUE_REQUIRED');
        }
        if ($item['conditions'] === [] || $item['value'] === []) {
            throw new InvalidArgumentException('AL266_EMPTY_CONDITIONS_OR_VALUE');
        }
        if ($item['operator'] === 'INTERVAL') {
            $this->finiteNumber($item['value']['lower'] ?? null, 'lower');
            $this->finiteNumber($item['value']['upper'] ?? null, 'upper');
            if ($item['value']['lower'] > $item['value']['upper']) {
                throw new InvalidArgumentException('AL266_INTERVAL_BOUNDS_REVERSED');
            }
        } elseif ($item['operator'] === 'CATEGORICAL') {
            if (!is_array($item['value']['categories'] ?? null)
                || !array_is_list($item['value']['categories'])
                || $item['value']['categories'] === []) {
                throw new InvalidArgumentException('AL266_CATEGORICAL_VALUES_REQUIRED');
            }
            foreach ($item['value']['categories'] as $category) {
                if (!is_string($category) || trim($category) === '') {
                    throw new InvalidArgumentException('AL266_CATEGORICAL_VALUE_INVALID');
                }
            }
        } else {
            $this->finiteNumber($item['value']['value'] ?? null, 'value');
        }

        $uncertainty = $item['uncertainty'] ?? null;
        if ($uncertainty !== null) {
            if (!is_array($uncertainty)) {
                throw new InvalidArgumentException('AL266_UNCERTAINTY_MUST_BE_STRUCTURED');
            }
            $this->finiteNumber($uncertainty['lower'] ?? null, 'uncertainty.lower');
            $this->finiteNumber($uncertainty['upper'] ?? null, 'uncertainty.upper');
            if ($uncertainty['lower'] > $uncertainty['upper']) {
                throw new InvalidArgumentException('AL266_UNCERTAINTY_BOUNDS_REVERSED');
            }
        }

        return [
            'prediction_id' => $item['prediction_id'],
            'hypothesis_id' => $item['hypothesis_id'],
            'hypothesis_version' => $hypotheses[$item['hypothesis_id']]['version'],
            'variable_id' => $item['variable_id'],
            'outcome_id' => $item['outcome_id'],
            'conditions' => $item['conditions'],
            'operator' => $item['operator'],
            'value' => $item['value'],
            'unit' => $item['unit'],
            'time_window' => $item['time_window'],
            'uncertainty' => $uncertainty,
            'measurement_model_ref' => $item['measurement_model_ref'] ?? null,
            'selection_model_ref' => $item['selection_model_ref'] ?? null,
            'assumptions' => $item['assumptions'] ?? [],
        ];
    }

    /** @param array<string,mixed> $left @param array<string,mixed> $right
     *  @param list<array<string,mixed>> $leftPredictions @param list<array<string,mixed>> $rightPredictions
     *  @return array<string,mixed>
     */
    private function compareHypothesisPair(array $left, array $right, array $leftPredictions, array $rightPredictions): array
    {
        $comparisons = [];
        foreach ($leftPredictions as $lp) {
            foreach ($rightPredictions as $rp) {
                $comparisons[] = $this->comparePredictionPair($lp, $rp);
            }
        }
        if ($comparisons === []) {
            $pairStatus = 'NO_TYPED_PREDICTIONS';
        } else {
            $statuses = array_column($comparisons, 'comparability');
            $pairStatus = in_array('INCOMPARABLE', $statuses, true)
                || in_array('INSUFFICIENT', $statuses, true)
                ? 'MIXED_OR_INCOMPLETE'
                : 'COMPARISONS_AVAILABLE';
        }
        return [
            'left_hypothesis' => ['id' => $left['hypothesis_id'], 'version' => $left['version']],
            'right_hypothesis' => ['id' => $right['hypothesis_id'], 'version' => $right['version']],
            'status' => $pairStatus,
            'prediction_comparisons' => $comparisons,
        ];
    }

    /** @param array<string,mixed> $left @param array<string,mixed> $right
     *  @return array<string,mixed>
     */
    private function comparePredictionPair(array $left, array $right): array
    {
        $shared = [];
        foreach (['variable_id', 'outcome_id', 'unit', 'time_window'] as $field) {
            if ($left[$field] !== $right[$field]) {
                return [
                    'left_prediction_id' => $left['prediction_id'],
                    'right_prediction_id' => $right['prediction_id'],
                    'comparability' => 'INCOMPARABLE',
                    'reason' => 'FIELD_MISMATCH_' . strtoupper($field),
                ];
            }
            $shared[$field] = $left[$field];
        }
        if ($this->canonicalJson($left['conditions']) !== $this->canonicalJson($right['conditions'])) {
            return [
                'left_prediction_id' => $left['prediction_id'],
                'right_prediction_id' => $right['prediction_id'],
                'shared_dimensions' => $shared,
                'comparability' => 'INCOMPARABLE',
                'reason' => 'CONDITION_SETS_NOT_IDENTICAL',
            ];
        }
        $relation = $this->compareValues($left, $right);
        return [
            'left_prediction_id' => $left['prediction_id'],
            'right_prediction_id' => $right['prediction_id'],
            'shared_dimensions' => $shared,
            'conditions' => $left['conditions'],
            'comparability' => $relation['comparability'],
            'relation' => $relation['relation'],
            'uncertainty_treatment' => $relation['uncertainty_treatment'],
            'left_interval' => $relation['left_interval'],
            'right_interval' => $relation['right_interval'],
            'reason' => $relation['reason'],
        ];
    }

    /** @param array<string,mixed> $left @param array<string,mixed> $right
     *  @return array<string,mixed>
     */
    private function compareValues(array $left, array $right): array
    {
        $li = $this->predictionInterval($left);
        $ri = $this->predictionInterval($right);
        if ($li === null || $ri === null) {
            return [
                'comparability' => 'INSUFFICIENT',
                'relation' => 'UNKNOWN',
                'uncertainty_treatment' => 'NOT_SPECIFIED',
                'left_interval' => $li,
                'right_interval' => $ri,
                'reason' => 'CATEGORICAL_OR_UNSUPPORTED_OPERATOR_REQUIRES_SEPARATE_COMPARATOR',
            ];
        }
        if ($left['uncertainty'] !== null) {
            $li = [$li[0] + $left['uncertainty']['lower'], $li[1] + $left['uncertainty']['upper']];
        }
        if ($right['uncertainty'] !== null) {
            $ri = [$ri[0] + $right['uncertainty']['lower'], $ri[1] + $right['uncertainty']['upper']];
        }
        $overlap = max($li[0], $ri[0]) <= min($li[1], $ri[1]);
        if ($li[0] === $ri[0] && $li[1] === $ri[1]) {
            $relation = 'IDENTICAL_DECLARED_INTERVALS';
        } elseif (!$overlap) {
            $relation = 'DISJOINT_DECLARED_INTERVALS';
        } else {
            $relation = 'OVERLAPPING_DECLARED_INTERVALS';
        }
        return [
            'comparability' => 'COMPARABLE',
            'relation' => $relation,
            'uncertainty_treatment' => 'INTERVAL_ENVELOPE; NOT A PROBABILITY DISTRIBUTION',
            'left_interval' => $li,
            'right_interval' => $ri,
            'reason' => 'INTERVAL_RELATION_ONLY; SCIENTIFIC_INTERPRETATION_REQUIRES_AL123_REVIEW',
        ];
    }

    /** @param array<string,mixed> $prediction @return array{0:float,1:float}|null */
    private function predictionInterval(array $prediction): ?array
    {
        $value = $prediction['value'];
        return match ($prediction['operator']) {
            'EQ' => [(float) $value['value'], (float) $value['value']],
            'INTERVAL' => [(float) $value['lower'], (float) $value['upper']],
            'GT', 'GTE', 'LT', 'LTE', 'CATEGORICAL' => null,
            default => null,
        };
    }

    private function finiteNumber(mixed $value, string $field): void
    {
        if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
            throw new InvalidArgumentException('AL266_FINITE_NUMERIC_' . strtoupper(str_replace('.', '_', $field)) . '_REQUIRED');
        }
    }

    private function hasValue(mixed $value): bool
    {
        return $value !== null && $value !== '' && $value !== [];
    }

    private function canonicalJson(mixed $value): string
    {
        $normalized = $this->sortRecursively($value);
        $json = json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL266_CANONICAL_JSON_ENCODING_FAILED');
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
