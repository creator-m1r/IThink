<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123PairwisePredictionMapper;

function al266Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-266 TEST FAIL: ' . $message);
    }
}

function al266Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al266Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-266 TEST FAIL: ' . $message . ' (no exception)');
}

function al266Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) {
            return $item;
        }
        if (!array_is_list($item)) {
            ksort($item, SORT_STRING);
        }
        foreach ($item as $key => $child) {
            $item[$key] = $sort($child);
        }
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) {
        throw new RuntimeException('AL-266 TEST FIXTURE CANONICALIZATION FAILED');
    }
    return $json;
}

$intake = [
    'format' => 'ithink.al231-disagreement-research-intake/1',
    'source_matrix' => [
        'matrix_id' => 'M-266',
        'matrix_version' => '7',
        'decision' => 'NO_HYPOTHESIS_SELECTED',
    ],
    'hypotheses' => [
        ['hypothesis_id' => 'H-A', 'version' => '3', 'predictions' => ['Y rises']],
        ['hypothesis_id' => 'H-B', 'version' => '4', 'predictions' => ['Y stays']],
    ],
    'al123_handoff' => ['algorithm_id' => 'AL-AR04-123'],
];
$context = [
    'measurement_units_and_timebase' => ['unit_registry' => 'U-1', 'timebase' => 'T-1'],
    'measurement_and_selection_mechanisms' => ['measurement_model' => 'MM-1', 'selection_model' => 'SM-1'],
    'outcome_space' => ['Y' => ['minimum' => 0, 'maximum' => 100]],
    'context_and_applicability' => ['population' => 'P-1', 'setting' => 'S-1'],
];
$predictions = [
    [
        'prediction_id' => 'P-A', 'hypothesis_id' => 'H-A',
        'variable_id' => 'Y', 'outcome_id' => 'OUTCOME-Y',
        'conditions' => ['intervention' => 'I-1', 'environment' => 'E-0'],
        'operator' => 'INTERVAL', 'value' => ['lower' => 8, 'upper' => 12],
        'unit' => 'UNIT-Y', 'time_window' => 'T+24H',
        'uncertainty' => ['lower' => -1, 'upper' => 1],
        'measurement_model_ref' => 'MM-1', 'selection_model_ref' => 'SM-1',
        'assumptions' => ['calibration valid'],
    ],
    [
        'prediction_id' => 'P-B', 'hypothesis_id' => 'H-B',
        'variable_id' => 'Y', 'outcome_id' => 'OUTCOME-Y',
        'conditions' => ['intervention' => 'I-1', 'environment' => 'E-0'],
        'operator' => 'INTERVAL', 'value' => ['lower' => 20, 'upper' => 24],
        'unit' => 'UNIT-Y', 'time_window' => 'T+24H',
        'uncertainty' => ['lower' => -1, 'upper' => 1],
        'measurement_model_ref' => 'MM-1', 'selection_model_ref' => 'SM-1',
        'assumptions' => ['calibration valid'],
    ],
];
$intake['packet_sha256'] = hash('sha256', al266Canonical($intake));
$mapper = new AL123PairwisePredictionMapper();
$result = $mapper->map($intake, $predictions, $context);
al266Check($result['format'] === 'ithink.al123-pairwise-prediction-map/1', 'output contract is versioned');
al266Check($result['algorithm_id'] === 'AL-AR04-266', 'algorithm identity is explicit');
al266Check($result['hypothesis_count'] === 2, 'both hypotheses are retained');
al266Check($result['prediction_count'] === 2, 'both typed predictions are retained');
al266Check($result['typed_predictions'][0]['measurement_model_ref'] === 'MM-1', 'measurement-model references are retained in the normalized input ledger');
al266Check($result['typed_predictions'][0]['assumptions'] === ['calibration valid'], 'prediction assumptions are retained without rewriting');
al266Check($result['status'] === 'MAPPED_COMPARABLE_PREDICTIONS_NOT_SCIENTIFIC_VERDICT', 'complete comparability is not presented as a scientific verdict');
al266Check($result['comparison_summary']['comparable_count'] === 1, 'comparable pair count is explicit');
al266Check($result['hypothesis_pairs'][0]['left_hypothesis']['version'] === '3', 'left hypothesis version is preserved');
al266Check($result['hypothesis_pairs'][0]['right_hypothesis']['version'] === '4', 'right hypothesis version is preserved');
$comparison = $result['hypothesis_pairs'][0]['prediction_comparisons'][0];
al266Check($comparison['comparability'] === 'COMPARABLE', 'matching variable, unit, time and conditions are comparable');
al266Check($comparison['relation'] === 'DISJOINT_DECLARED_INTERVALS', 'non-overlapping uncertainty envelopes are identified');
al266Check($comparison['left_interval'] === [7.0, 13.0], 'left uncertainty envelope is preserved as an interval');
al266Check($comparison['right_interval'] === [19.0, 25.0], 'right uncertainty envelope is preserved as an interval');
al266Check($result['epistemic_boundaries']['experiment_selection'] === 'NOT_PERFORMED', 'no experiment is selected');
al266Check($result['epistemic_boundaries']['causal_inference'] === 'NOT_PERFORMED', 'no causal inference is claimed');
al266Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge is promoted');
$again = $mapper->map($intake, $predictions, $context);
al266Check($again['map_sha256'] === $result['map_sha256'], 'identical explicit inputs yield deterministic digest');

$overlap = $predictions;
$overlap[1]['value'] = ['lower' => 12, 'upper' => 16];
$overlapResult = $mapper->map($intake, $overlap, $context);
al266Check($overlapResult['hypothesis_pairs'][0]['prediction_comparisons'][0]['relation'] === 'OVERLAPPING_DECLARED_INTERVALS', 'overlapping intervals remain explicitly overlapping');

$conditionMismatch = $predictions;
$conditionMismatch[1]['conditions']['environment'] = 'E-1';
$conditionResult = $mapper->map($intake, $conditionMismatch, $context);
al266Check($conditionResult['hypothesis_pairs'][0]['prediction_comparisons'][0]['comparability'] === 'INCOMPARABLE', 'different conditions are not compared as if identical');
al266Check($conditionResult['hypothesis_pairs'][0]['prediction_comparisons'][0]['reason'] === 'CONDITION_SETS_NOT_IDENTICAL', 'condition mismatch reason is explicit');

$unitMismatch = $predictions;
$unitMismatch[1]['unit'] = 'UNIT-Z';
$unitResult = $mapper->map($intake, $unitMismatch, $context);
al266Check($unitResult['hypothesis_pairs'][0]['prediction_comparisons'][0]['reason'] === 'FIELD_MISMATCH_UNIT', 'different units are not silently converted');

$missing = $mapper->map($intake, [$predictions[0]], $context);
al266Check($missing['status'] === 'INCOMPLETE_OPERATIONALIZATION', 'missing hypothesis predictions block completeness');
al266Check($missing['missing_hypothesis_operationalizations'] === ['H-B'], 'missing hypothesis is named exactly');

$noContext = $mapper->map($intake, $predictions, []);
al266Check(count($noContext['missing_measurement_context']) === 4, 'missing measurement context is enumerated');

al266Rejects(
    static fn () => $mapper->map($intake, array_merge($predictions, [$predictions[0]]), $context),
    'duplicate prediction IDs are rejected',
    'AL266_DUPLICATE_PREDICTION_ID'
);
$unknownHypothesis = $predictions;
$unknownHypothesis[0]['hypothesis_id'] = 'H-UNKNOWN';
al266Rejects(
    static fn () => $mapper->map($intake, $unknownHypothesis, $context),
    'predictions for unknown hypotheses are rejected',
    'AL266_PREDICTION_REFERENCES_UNKNOWN_HYPOTHESIS'
);
$reversed = $predictions;
$reversed[0]['value'] = ['lower' => 9, 'upper' => 2];
al266Rejects(
    static fn () => $mapper->map($intake, $reversed, $context),
    'reversed interval bounds are rejected',
    'AL266_INTERVAL_BOUNDS_REVERSED'
);
$malformed = $predictions;
unset($malformed[0]['unit']);
al266Rejects(
    static fn () => $mapper->map($intake, $malformed, $context),
    'missing units are rejected',
    'AL266_PREDICTION_FIELD_REQUIRED_UNIT'
);
$tamperedIntake = $intake;
$tamperedIntake['hypotheses'][0]['statement'] = 'Changed after packet digest creation.';
al266Rejects(
    static fn () => $mapper->map($tamperedIntake, $predictions, $context),
    'tampered AL-265 packet is rejected before mapping',
    'AL266_AL265_PACKET_DIGEST_MISMATCH'
);

echo "AL-266 pairwise prediction mapper harness: 31 assertions authored; NOT RUN.\n";
