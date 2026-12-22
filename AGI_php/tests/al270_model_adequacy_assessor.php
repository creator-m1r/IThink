<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123ModelAdequacyAssessor;

function al270Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-270 TEST FAIL: ' . $message);
}
function al270Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al270Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-270 TEST FAIL: ' . $message . ' (no exception)');
}
function al270Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-270 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al270Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al270Canonical($value));
    return $value;
}

$utility = [
    'format' => 'ithink.al123-diagnostic-utility-profile/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-269',
    'candidate_profiles' => [['candidate_id' => 'C-1', 'weighted_pair_coverage_ratio' => 1.0]],
];
$utility = al270Seal($utility, 'utility_profile_sha256');
$contract = [
    'assessment_id' => 'ASSESS-1',
    'assessment_version' => '1',
    'model_set_id' => 'MODEL-SET-1',
    'model_set_version' => '4',
    'world_assumption' => 'OPEN_WORLD',
    'assessment_basis_refs' => ['AL041-REVIEW-1', 'AL86-DIAGNOSIS-2'],
];
$basePrediction = [
    'candidate_id' => 'C-1',
    'model_set_id' => 'MODEL-SET-1',
    'model_set_version' => '4',
    'model_version' => 'M-1',
    'variable_id' => 'V-TEMP',
    'outcome_id' => 'O-TEMP',
    'unit' => 'degC',
    'time_window' => 'T-10S',
    'conditions' => ['load' => 'NOMINAL'],
    'applicability_status' => 'WITHIN_DECLARED_SCOPE',
];
$predictions = [
    array_replace($basePrediction, [
        'prediction_id' => 'P-A', 'hypothesis_id' => 'H-A', 'hypothesis_version' => '1',
        'prediction_ref' => 'MODEL-REF-A', 'predicted_interval' => ['lower' => 8.0, 'upper' => 12.0],
    ]),
    array_replace($basePrediction, [
        'prediction_id' => 'P-B', 'hypothesis_id' => 'H-B', 'hypothesis_version' => '2',
        'model_version' => 'M-2', 'prediction_ref' => 'MODEL-REF-B', 'predicted_interval' => ['lower' => 20.0, 'upper' => 22.0],
    ]),
];
$observation = [
    'observation_id' => 'OBS-1',
    'candidate_id' => 'C-1',
    'variable_id' => 'V-TEMP',
    'outcome_id' => 'O-TEMP',
    'unit' => 'degC',
    'time_window' => 'T-10S',
    'conditions' => ['load' => 'NOMINAL'],
    'observed_interval' => ['lower' => 9.0, 'upper' => 11.0],
    'comparability_status' => 'ASSESSED_COMPARABLE',
    'measurement_status' => 'VERIFIED_VALID',
    'selection_status' => 'ASSESSED_NO_BLOCKING_SELECTION',
    'scenario_status' => 'ASSESSED_MATCH',
    'evidence_refs' => ['OBS-EVIDENCE-1'],
];
$assessor = new AL123ModelAdequacyAssessor();
$result = $assessor->assess($utility, [$observation], $predictions, $contract);
$item = $result['observation_results'][0];
$candidate = $result['candidate_results'][0];

al270Check($result['format'] === 'ithink.al123-model-adequacy-assessment/1', 'output format');
al270Check($result['algorithm_id'] === 'AL-AR04-270', 'algorithm identity');
al270Check($result['assessment_contract']['world_assumption'] === 'OPEN_WORLD', 'open-world contract preserved');
al270Check($result['assessment_contract']['model_set_version'] === '4', 'model-set version preserved');
al270Check($item['status'] === 'AT_LEAST_ONE_MODEL_COMPATIBLE', 'intersecting interval is compatible');
al270Check($item['compatible_prediction_ids'] === ['P-A'], 'compatible prediction identified');
al270Check($item['incompatible_prediction_ids'] === ['P-B'], 'incompatible prediction identified');
al270Check($item['matched_prediction_records'][0]['hypothesis_version'] === '1', 'hypothesis version preserved');
al270Check($item['matched_prediction_records'][0]['prediction_ref'] === 'MODEL-REF-A', 'prediction provenance preserved');
al270Check($item['observed_interval']['lower'] === 9.0, 'observation interval preserved');
al270Check($candidate['compatible_observation_count'] === 1, 'candidate compatible count');
al270Check($candidate['unexplained_observation_count'] === 0, 'candidate unexplained count');
al270Check($result['epistemic_boundaries']['statistical_goodness_of_fit'] === 'NOT_COMPUTED', 'no statistical goodness of fit');
al270Check($result['epistemic_boundaries']['causal_attribution'] === 'NOT_PERFORMED', 'no causal attribution');
al270Check($result['epistemic_boundaries']['hypothesis_falsification'] === 'NOT_PERFORMED', 'no automatic falsification');
al270Check($result['epistemic_boundaries']['open_world_completeness'] === 'NOT_ESTABLISHED', 'open-world completeness not claimed');
al270Check($result['epistemic_boundaries']['active_model_mutation'] === false, 'no active model mutation');
al270Check($result['epistemic_boundaries']['knowledge_promotion'] === false, 'no knowledge promotion');
$again = $assessor->assess($utility, [$observation], $predictions, $contract);
al270Check($again['assessment_sha256'] === $result['assessment_sha256'], 'deterministic digest');
$reordered = $assessor->assess($utility, [$observation], array_reverse($predictions), $contract);
al270Check($reordered['assessment_sha256'] === $result['assessment_sha256'], 'input order does not change canonical result');
al270Check($result['input_manifest']['observation_count'] === 1, 'observation manifest count');
al270Check($result['input_manifest']['model_prediction_count'] === 2, 'prediction manifest count');
al270Check(strlen($result['input_manifest']['observation_set_sha256']) === 64, 'observation manifest digest');
al270Check(strlen($result['input_manifest']['model_prediction_set_sha256']) === 64, 'prediction manifest digest');
$touchingObservation = $observation;
$touchingObservation['observed_interval'] = ['lower' => 12.0, 'upper' => 13.0];
al270Check($assessor->assess($utility, [$touchingObservation], [$predictions[0]], $contract)['observation_results'][0]['status'] === 'AT_LEAST_ONE_MODEL_COMPATIBLE', 'touching interval boundaries are compatible');
$emptyObservationSet = $assessor->assess($utility, [], $predictions, $contract);
al270Check($emptyObservationSet['candidate_results'][0]['status'] === 'NOT_ASSESSED_NO_OBSERVATIONS', 'empty observation set remains unassessed');

$unexplainedObservation = $observation;
$unexplainedObservation['observation_id'] = 'OBS-2';
$unexplainedObservation['observed_interval'] = ['lower' => 14.0, 'upper' => 16.0];
$unexplained = $assessor->assess($utility, [$unexplainedObservation], $predictions, $contract);
al270Check($unexplained['observation_results'][0]['status'] === 'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS', 'all in-scope envelopes disjoint');
al270Check($unexplained['candidate_results'][0]['status'] === 'MODEL_SET_COVERAGE_GAP_DETECTED', 'candidate coverage gap surfaced');
al270Check($unexplained['observation_results'][0]['reason'] === 'OBSERVED_INTERVAL_DISJOINT_FROM_EVERY_MATCHED_IN_SCOPE_PREDICTION', 'gap reason explicit');

$measurementDefect = $observation;
$measurementDefect['measurement_status'] = 'DEFECT_CONFIRMED';
al270Check($assessor->assess($utility, [$measurementDefect], $predictions, $contract)['observation_results'][0]['status'] === 'BLOCKED_MEASUREMENT_DEFECT', 'measurement defect blocks model attribution');
$selectionBlocked = $observation;
$selectionBlocked['selection_status'] = 'BLOCKING_SELECTION_CONFIRMED';
al270Check($assessor->assess($utility, [$selectionBlocked], $predictions, $contract)['observation_results'][0]['status'] === 'BLOCKED_SELECTION', 'selection issue blocks model attribution');
$scenarioDeviation = $observation;
$scenarioDeviation['scenario_status'] = 'DEVIATION_CONFIRMED';
al270Check($assessor->assess($utility, [$scenarioDeviation], $predictions, $contract)['observation_results'][0]['status'] === 'BLOCKED_SCENARIO_DEVIATION', 'scenario deviation is not model error');
$nonComparable = $observation;
$nonComparable['comparability_status'] = 'NOT_COMPARABLE';
al270Check($assessor->assess($utility, [$nonComparable], $predictions, $contract)['observation_results'][0]['status'] === 'BLOCKED_NON_COMPARABLE', 'non-comparable observation blocked');
$unknownMeasurement = $observation;
$unknownMeasurement['measurement_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$unknownMeasurement], $predictions, $contract)['observation_results'][0]['status'] === 'INDETERMINATE_MEASUREMENT', 'unknown measurement remains unknown');
$unknownSelection = $observation;
$unknownSelection['selection_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$unknownSelection], $predictions, $contract)['observation_results'][0]['status'] === 'INDETERMINATE_SELECTION', 'unknown selection remains unknown');
$unknownScenario = $observation;
$unknownScenario['scenario_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$unknownScenario], $predictions, $contract)['observation_results'][0]['status'] === 'INDETERMINATE_SCENARIO', 'unknown scenario remains unknown');
$unknownContext = $observation;
$unknownContext['comparability_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$unknownContext], $predictions, $contract)['observation_results'][0]['status'] === 'INDETERMINATE_CONTEXT', 'unknown context remains unknown');

$outside = $predictions;
$outside[0]['applicability_status'] = 'OUTSIDE_DECLARED_SCOPE';
$outside[1]['applicability_status'] = 'OUTSIDE_DECLARED_SCOPE';
al270Check($assessor->assess($utility, [$observation], $outside, $contract)['observation_results'][0]['status'] === 'OUTSIDE_DECLARED_APPLICABILITY', 'outside scope not counted as model failure');
$unknownScope = $predictions;
$unknownScope[0]['applicability_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$observation], $unknownScope, $contract)['observation_results'][0]['status'] === 'AT_LEAST_ONE_MODEL_COMPATIBLE', 'one compatible model remains compatible');
$onlyUnknownScope = [$predictions[0]];
$onlyUnknownScope[0]['applicability_status'] = 'UNKNOWN';
al270Check($assessor->assess($utility, [$unexplainedObservation], $onlyUnknownScope, $contract)['observation_results'][0]['status'] === 'INDETERMINATE_MODEL_APPLICABILITY', 'unknown model scope blocks negative conclusion');

$noMatch = $observation;
$noMatch['conditions'] = ['load' => 'HIGH'];
al270Check($assessor->assess($utility, [$noMatch], $predictions, $contract)['observation_results'][0]['status'] === 'NOT_ASSESSED_NO_MATCHING_PREDICTIONS', 'different conditions do not fuzzy-match');
$unitMismatch = $observation;
$unitMismatch['unit'] = 'K';
al270Check($assessor->assess($utility, [$unitMismatch], $predictions, $contract)['observation_results'][0]['status'] === 'NOT_ASSESSED_NO_MATCHING_PREDICTIONS', 'units are exact and not auto-converted');
$timeMismatch = $observation;
$timeMismatch['time_window'] = 'T-1M';
al270Check($assessor->assess($utility, [$timeMismatch], $predictions, $contract)['observation_results'][0]['status'] === 'NOT_ASSESSED_NO_MATCHING_PREDICTIONS', 'time windows are exact');

$duplicateObservation = [$observation, $observation];
al270Rejects(static fn () => $assessor->assess($utility, $duplicateObservation, $predictions, $contract), 'duplicate observation rejected', 'AL270_OBSERVATION_ID_INVALID_OR_DUPLICATE');
$duplicatePrediction = [$predictions[0], $predictions[0]];
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $duplicatePrediction, $contract), 'duplicate prediction rejected', 'AL270_DUPLICATE_PREDICTION_ID');
$badParent = $utility;
$badParent['utility_profile_sha256'] = str_repeat('0', 64);
al270Rejects(static fn () => $assessor->assess($badParent, [$observation], $predictions, $contract), 'tampered parent rejected', 'AL270_PARENT_DIGEST_MISMATCH');
$badWorld = $contract;
$badWorld['world_assumption'] = 'CLOSED_WORLD';
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $predictions, $badWorld), 'closed-world assumption rejected', 'AL270_CLOSED_WORLD_ASSUMPTION_FORBIDDEN');
$badVersion = $predictions;
$badVersion[0]['model_set_version'] = '5';
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $badVersion, $contract), 'model-set version mismatch rejected', 'AL270_PREDICTION_MODEL_SET_VERSION_MISMATCH');
$badCandidate = $predictions;
$badCandidate[0]['candidate_id'] = 'C-UNKNOWN';
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $badCandidate, $contract), 'prediction candidate outside parent rejected', 'AL270_PREDICTION_CANDIDATE_OUTSIDE_PARENT');
$badInterval = $predictions;
$badInterval[0]['predicted_interval'] = ['lower' => 12.0, 'upper' => 8.0];
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $badInterval, $contract), 'reversed prediction interval rejected', 'AL270_PREDICTED_INTERVAL_INVALID');
$badObservationInterval = $observation;
$badObservationInterval['observed_interval'] = ['lower' => NAN, 'upper' => 12.0];
al270Rejects(static fn () => $assessor->assess($utility, [$badObservationInterval], $predictions, $contract), 'non-finite observation interval rejected', 'AL270_OBSERVED_INTERVAL_INVALID');
$missingEvidence = $observation;
unset($missingEvidence['evidence_refs']);
al270Rejects(static fn () => $assessor->assess($utility, [$missingEvidence], $predictions, $contract), 'observation evidence refs required', 'AL270_OBSERVATION_EVIDENCE_REFS_REQUIRED');
$missingBasis = $contract;
unset($missingBasis['assessment_basis_refs']);
al270Rejects(static fn () => $assessor->assess($utility, [$observation], $predictions, $missingBasis), 'assessment basis required', 'AL270_ASSESSMENT_BASIS_REFS_REQUIRED');

echo "AL-270 model adequacy assessor harness: 54 assertions authored; NOT RUN.\n";
