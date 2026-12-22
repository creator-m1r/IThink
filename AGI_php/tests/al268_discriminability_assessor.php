<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123DiscriminabilityAssessor;

function al268Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-268 TEST FAIL: ' . $message);
    }
}
function al268Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al268Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-268 TEST FAIL: ' . $message . ' (no exception)');
}
function al268Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-268 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al268Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al268Canonical($value));
    return $value;
}

$map = [
    'format' => 'ithink.al123-pairwise-prediction-map/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-266',
    'source_intake' => ['packet_sha256' => str_repeat('a', 64)],
    'status' => 'MAPPED_COMPARABLE_PREDICTIONS_NOT_SCIENTIFIC_VERDICT',
    'hypothesis_count' => 2,
    'prediction_count' => 2,
    'typed_predictions' => [
        ['prediction_id' => 'P-A', 'hypothesis_id' => 'H-A', 'variable_id' => 'Y', 'outcome_id' => 'OUT-Y', 'conditions' => ['temperature' => '20C'], 'operator' => 'INTERVAL', 'value' => ['lower' => 1.0, 'upper' => 2.0], 'unit' => 'unit-Y', 'time_window' => 'T-1', 'uncertainty' => null],
        ['prediction_id' => 'P-B', 'hypothesis_id' => 'H-B', 'variable_id' => 'Y', 'outcome_id' => 'OUT-Y', 'conditions' => ['temperature' => '20C'], 'operator' => 'INTERVAL', 'value' => ['lower' => 5.0, 'upper' => 6.0], 'unit' => 'unit-Y', 'time_window' => 'T-1', 'uncertainty' => null],
    ],
    'hypothesis_pairs' => [[
        'left_hypothesis' => ['id' => 'H-A', 'version' => '1'],
        'right_hypothesis' => ['id' => 'H-B', 'version' => '2'],
        'status' => 'COMPARISONS_AVAILABLE',
        'prediction_comparisons' => [],
    ]],
];
$map = al268Seal($map, 'map_sha256');
$space = [
    'format' => 'ithink.al123-experiment-candidate-space/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-267',
    'parent_intake' => ['packet_sha256' => str_repeat('a', 64)],
    'parent_prediction_map' => ['format' => $map['format'], 'map_sha256' => $map['map_sha256'], 'status' => $map['status']],
    'status' => 'CANDIDATE_SPACE_COMPILED_NOT_DISCRIMINABILITY_ASSESSED',
    'search_coverage' => ['search_id' => 'S-268', 'scope_description' => 'fixture', 'searched_candidate_families' => ['SIMULATION'], 'excluded_candidate_families' => [], 'search_limitations' => ['fixture only']],
    'search_coverage_boundary' => 'DECLARED_SCOPE_ONLY',
    'hypothesis_scope' => [['hypothesis_id' => 'H-A', 'version' => '1'], ['hypothesis_id' => 'H-B', 'version' => '2']],
    'candidate_count' => 1,
    'summary' => ['available_count' => 1, 'unavailable_count' => 0, 'unknown_availability_count' => 0, 'incomplete_declaration_count' => 0],
    'candidates' => [['candidate_id' => 'C-1', 'candidate_kind' => 'SIMULATION']],
    'epistemic_boundaries' => ['experiment_selected' => false, 'authorization_granted' => false, 'execution_performed' => false, 'knowledge_promoted' => false],
];
$space = al268Seal($space, 'candidate_space_sha256');

$contract = [
    'variable_id' => 'Y',
    'outcome_id' => 'OUT-Y',
    'unit' => 'unit-Y',
    'time_window' => 'T-1',
    'conditions' => ['temperature' => '20C'],
    'instrument_resolution' => 0.5,
    'measurement_error_offsets' => ['lower' => -0.1, 'upper' => 0.1],
    'selection_status' => 'ASSESSED_NO_BLOCKING_SELECTION',
    'causal_path_status' => 'NOT_APPLICABLE_NON_CAUSAL_CLAIM',
    'instrument_calibration_ref' => 'CAL-REF-01',
    'sampling_model_ref' => 'SAMPLE-REF-01',
];
$assessor = new AL123DiscriminabilityAssessor();
$result = $assessor->assess($space, $map, ['C-1' => $contract]);
$pair = $result['candidate_assessments'][0]['pair_results'][0];
al268Check($result['format'] === 'ithink.al123-discriminability-assessment/1', 'output format');
al268Check($result['algorithm_id'] === 'AL-AR04-268', 'algorithm identity');
al268Check($result['status'] === 'CONDITIONAL_NUMERIC_DISCRIMINABILITY_ASSESSMENT_ONLY', 'scope-limited top-level status');
al268Check($result['candidate_assessments'][0]['candidate_id'] === 'C-1', 'candidate identity preserved');
al268Check($pair['left_hypothesis_id'] === 'H-A' && $pair['right_hypothesis_id'] === 'H-B', 'AL-266 pair IDs mapped correctly');
al268Check($pair['left_prediction_ids'] === ['P-A'] && $pair['right_prediction_ids'] === ['P-B'], 'prediction references preserved');
al268Check($pair['status'] === 'SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL', 'disjoint ranges beyond resolution are separable');
al268Check($pair['numeric_comparisons'][0]['left_observable_interval'] === [0.9, 2.1], 'measurement error expands left interval');
al268Check($pair['numeric_comparisons'][0]['right_observable_interval'] === [4.9, 6.1], 'measurement error expands right interval');
al268Check(abs($pair['numeric_comparisons'][0]['minimum_gap'] - 2.8) < 1.0e-9, 'minimum gap is explicit');
al268Check($pair['numeric_comparisons'][0]['instrument_resolution'] === 0.5, 'instrument resolution preserved');
al268Check($result['epistemic_boundaries']['experiment_selection'] === false, 'no candidate selection');
al268Check($result['epistemic_boundaries']['authorization_granted'] === false, 'no authorization');
al268Check($result['epistemic_boundaries']['execution_performed'] === false, 'no execution');
al268Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge promotion');
$again = $assessor->assess($space, $map, ['C-1' => $contract]);
al268Check($again['assessment_sha256'] === $result['assessment_sha256'], 'deterministic assessment digest');

$overlapMap = $map;
$overlapMap['typed_predictions'][1]['value'] = ['lower' => 1.5, 'upper' => 3.0];
$overlapMap = al268Seal($overlapMap, 'map_sha256');
$overlapSpace = $space;
$overlapSpace['parent_prediction_map']['map_sha256'] = $overlapMap['map_sha256'];
$overlapSpace = al268Seal($overlapSpace, 'candidate_space_sha256');
$overlap = $assessor->assess($overlapSpace, $overlapMap, ['C-1' => $contract]);
al268Check($overlap['candidate_assessments'][0]['pair_results'][0]['status'] === 'OVERLAPPING_OBSERVABLE_RANGES', 'overlap remains non-discriminating');

$resolutionMap = $map;
$resolutionMap['typed_predictions'][1]['value'] = ['lower' => 2.5, 'upper' => 3.0];
$resolutionMap = al268Seal($resolutionMap, 'map_sha256');
$resolutionSpace = $space;
$resolutionSpace['parent_prediction_map']['map_sha256'] = $resolutionMap['map_sha256'];
$resolutionSpace = al268Seal($resolutionSpace, 'candidate_space_sha256');
$resolutionContract = $contract;
$resolutionContract['instrument_resolution'] = 0.5;
$resolution = $assessor->assess($resolutionSpace, $resolutionMap, ['C-1' => $resolutionContract]);
al268Check($resolution['candidate_assessments'][0]['pair_results'][0]['status'] === 'INDETERMINATE', 'gap no larger than instrument resolution is indeterminate');

$unknownSelection = $contract;
$unknownSelection['selection_status'] = 'UNKNOWN';
$selection = $assessor->assess($space, $map, ['C-1' => $unknownSelection]);
al268Check($selection['candidate_assessments'][0]['pair_results'][0]['reason'] === 'SELECTION_MECHANISM_NOT_CLEARED', 'unknown selection mechanism blocks separability claim');
$blockedPath = $contract;
$blockedPath['causal_path_status'] = 'PATH_POSSIBLY_BLOCKED';
$causal = $assessor->assess($space, $map, ['C-1' => $blockedPath]);
al268Check($causal['candidate_assessments'][0]['pair_results'][0]['reason'] === 'CAUSAL_PATH_STATUS_NOT_CLEARED', 'possibly blocked causal path blocks causal separability claim');

$missing = $assessor->assess($space, $map, []);
al268Check($missing['candidate_assessments'][0]['status'] === 'NOT_ASSESSED_MISSING_MEASUREMENT_CONTRACT', 'missing contract is explicit');
$badConditions = $contract;
$badConditions['conditions'] = ['temperature' => '30C'];
$conditionResult = $assessor->assess($space, $map, ['C-1' => $badConditions]);
al268Check($conditionResult['candidate_assessments'][0]['pair_results'][0]['status'] === 'NOT_ASSESSED', 'condition mismatch does not get relaxed');
$unsupportedMap = $map;
$unsupportedMap['typed_predictions'][0]['operator'] = 'GT';
$unsupportedMap = al268Seal($unsupportedMap, 'map_sha256');
$unsupportedSpace = $space;
$unsupportedSpace['parent_prediction_map']['map_sha256'] = $unsupportedMap['map_sha256'];
$unsupportedSpace = al268Seal($unsupportedSpace, 'candidate_space_sha256');
$unsupported = $assessor->assess($unsupportedSpace, $unsupportedMap, ['C-1' => $contract]);
al268Check($unsupported['candidate_assessments'][0]['pair_results'][0]['status'] === 'INDETERMINATE', 'unsupported operator remains indeterminate');

al268Rejects(static fn () => $assessor->assess(array_merge($space, ['candidate_space_sha256' => str_repeat('0', 64)]), $map, ['C-1' => $contract]), 'tampered candidate space rejected', 'AL268_SPACE_DIGEST_MISMATCH');
al268Rejects(static fn () => $assessor->assess($space, array_merge($map, ['map_sha256' => str_repeat('0', 64)]), ['C-1' => $contract]), 'tampered prediction map rejected', 'AL268_MAP_DIGEST_MISMATCH');
$wrongParent = $space;
$wrongParent['parent_prediction_map']['map_sha256'] = str_repeat('f', 64);
$wrongParent = al268Seal($wrongParent, 'candidate_space_sha256');
al268Rejects(static fn () => $assessor->assess($wrongParent, $map, ['C-1' => $contract]), 'wrong map provenance rejected', 'AL268_PARENT_PROVENANCE_OR_STRUCTURE_INVALID');
$missingField = $contract;
unset($missingField['instrument_resolution']);
al268Rejects(static fn () => $assessor->assess($space, $map, ['C-1' => $missingField]), 'missing instrument resolution rejected', 'AL268_CONTRACT_FIELD_REQUIRED_INSTRUMENT_RESOLUTION');
$reversed = $contract;
$reversed['measurement_error_offsets'] = ['lower' => 0.2, 'upper' => -0.2];
al268Rejects(static fn () => $assessor->assess($space, $map, ['C-1' => $reversed]), 'reversed measurement error offsets rejected', 'AL268_MEASUREMENT_ERROR_OFFSETS_REVERSED');
$negative = $contract;
$negative['instrument_resolution'] = -1;
al268Rejects(static fn () => $assessor->assess($space, $map, ['C-1' => $negative]), 'negative instrument resolution rejected', 'AL268_INSTRUMENT_RESOLUTION_NEGATIVE');
$badSelection = $contract;
$badSelection['selection_status'] = 'GOOD';
al268Rejects(static fn () => $assessor->assess($space, $map, ['C-1' => $badSelection]), 'unknown selection enum rejected', 'AL268_SELECTION_STATUS_INVALID');
$badCausal = $contract;
$badCausal['causal_path_status'] = 'OK';
al268Rejects(static fn () => $assessor->assess($space, $map, ['C-1' => $badCausal]), 'unknown causal-path enum rejected', 'AL268_CAUSAL_PATH_STATUS_INVALID');

echo "AL-268 discriminability assessor harness: 32 assertions authored; NOT RUN.\n";
