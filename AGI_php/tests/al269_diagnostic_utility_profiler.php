<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123DiagnosticUtilityProfiler;

function al269Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-269 TEST FAIL: ' . $message);
}
function al269Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al269Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-269 TEST FAIL: ' . $message . ' (no exception)');
}
function al269Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-269 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al269Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al269Canonical($value));
    return $value;
}

$pairId = 'PAIR-' . substr(hash('sha256', 'H-A@3' . "\0" . 'H-B@7'), 0, 24);
$map = [
    'format' => 'ithink.al123-pairwise-prediction-map/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-266',
    'hypothesis_pairs' => [[
        'left_hypothesis' => ['id' => 'H-A', 'version' => '3'],
        'right_hypothesis' => ['id' => 'H-B', 'version' => '7'],
        'status' => 'COMPARISONS_AVAILABLE',
        'prediction_comparisons' => [],
    ]],
    'typed_predictions' => [],
];
$map = al269Seal($map, 'map_sha256');
$space = [
    'format' => 'ithink.al123-experiment-candidate-space/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-267',
    'parent_prediction_map' => ['map_sha256' => $map['map_sha256']],
    'candidates' => [[
        'candidate_id' => 'C-1',
        'candidate_kind' => 'SIMULATION',
        'availability' => 'AVAILABLE',
        'permission_state' => 'NOT_REQUIRED_DECLARED',
        'required_permissions' => [],
        'safety_state' => 'REVIEWED_PERMITTED',
        'resource_requirements' => ['compute_hours' => 4],
        'reversibility' => ['status' => 'REVERSIBLE'],
    ]],
];
$space = al269Seal($space, 'candidate_space_sha256');
$assessment = [
    'format' => 'ithink.al123-discriminability-assessment/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-268',
    'parent_candidate_space' => ['candidate_space_sha256' => $space['candidate_space_sha256']],
    'parent_prediction_map' => ['map_sha256' => $map['map_sha256']],
    'candidate_assessments' => [[
        'candidate_id' => 'C-1',
        'status' => 'ALL_ASSESSED_PAIRS_SEPARABLE_WITHIN_DECLARED_MODEL',
        'pair_results' => [[
            'left_hypothesis_id' => 'H-A',
            'right_hypothesis_id' => 'H-B',
            'status' => 'SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL',
        ]],
    ]],
];
$assessment = al269Seal($assessment, 'assessment_sha256');
$contract = [
    'decision_context_id' => 'DECISION-1',
    'decision_context_description' => 'Prioritize discrimination between the two declared hypotheses',
    'weight_basis_ref' => 'REVIEW-BOARD-CRITERIA-1',
    'pair_relevance_weights' => [$pairId => 4.0],
];
$profiler = new AL123DiagnosticUtilityProfiler();
$result = $profiler->profile($space, $assessment, $map, $contract);
$profile = $result['candidate_profiles'][0];

al269Check($result['format'] === 'ithink.al123-diagnostic-utility-profile/1', 'output format');
al269Check($result['algorithm_id'] === 'AL-AR04-269', 'algorithm identity');
al269Check($result['utility_model']['type'] === 'DETERMINISTIC_WEIGHTED_PAIR_COVERAGE', 'declared utility model');
al269Check($result['utility_model']['weights_interpretation'] === 'DECLARED_DECISION_RELEVANCE_ONLY; NOT PROBABILITIES OR PRIORS', 'weights are not probabilities');
al269Check($profile['candidate_id'] === 'C-1', 'candidate identity preserved');
al269Check($profile['diagnostic_utility_status'] === 'ALL_DECLARED_PAIR_WEIGHT_COVERED_WITHIN_AL268_MODEL', 'all pair weight covered');
al269Check($profile['declared_pair_weight_total'] === 4.0, 'total pair weight');
al269Check($profile['separable_pair_weight'] === 4.0, 'separable pair weight');
al269Check($profile['overlapping_pair_weight'] === 0.0, 'overlapping pair weight');
al269Check($profile['indeterminate_pair_weight'] === 0.0, 'indeterminate pair weight');
al269Check($profile['not_assessed_pair_weight'] === 0.0, 'not-assessed pair weight');
al269Check($profile['weighted_pair_coverage_ratio'] === 1.0, 'coverage ratio');
al269Check($profile['separable_pairs'][0]['pair_id'] === $pairId, 'pair ID pins exact hypothesis versions');
al269Check($profile['separable_pairs'][0]['left_hypothesis_version'] === '3', 'left hypothesis version preserved');
al269Check($profile['separable_pairs'][0]['right_hypothesis_version'] === '7', 'right hypothesis version preserved');
al269Check($profile['separable_pairs'][0]['decision_relevance_weight'] === 4.0, 'declared pair weight preserved');
al269Check($profile['candidate_operational_constraints']['resource_requirements']['compute_hours'] === 4, 'resource requirements preserved');
al269Check($profile['candidate_operational_constraints']['availability'] === 'AVAILABLE', 'availability preserved');
al269Check($profile['candidate_operational_constraints']['permission_state'] === 'NOT_REQUIRED_DECLARED', 'permission state preserved');
al269Check($profile['candidate_operational_constraints']['safety_state'] === 'REVIEWED_PERMITTED', 'safety state preserved without granting action');
al269Check($profile['resource_cost_comparison'] === 'NOT_COMPUTED; RESOURCE_REQUIREMENTS_PRESERVED_AS_DECLARED', 'no invented cost comparison');
al269Check($result['utility_model']['expected_information_gain'] === 'NOT_COMPUTED', 'no expected information gain without probability model');
al269Check($result['utility_model']['entropy'] === 'NOT_COMPUTED', 'no entropy without probability model');
al269Check($result['utility_model']['scalar_net_utility'] === 'NOT_COMPUTED', 'no scalar net utility');
al269Check($result['epistemic_boundaries']['experiment_selection'] === false, 'no experiment selection');
al269Check($result['epistemic_boundaries']['authorization_granted'] === false, 'no authorization');
al269Check($result['epistemic_boundaries']['execution_performed'] === false, 'no execution');
al269Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge promotion');
$again = $profiler->profile($space, $assessment, $map, $contract);
al269Check($again['utility_profile_sha256'] === $result['utility_profile_sha256'], 'deterministic output digest');

$overlapAssessment = $assessment;
$overlapAssessment['candidate_assessments'][0]['pair_results'][0]['status'] = 'OVERLAPPING_OBSERVABLE_RANGES';
$overlapAssessment = al269Seal($overlapAssessment, 'assessment_sha256');
$overlap = $profiler->profile($space, $overlapAssessment, $map, $contract);
al269Check($overlap['candidate_profiles'][0]['diagnostic_utility_status'] === 'DECLARED_PAIR_COVERAGE_HAS_NON_DISCRIMINATING_PAIRS', 'overlap remains uncovered');

$indeterminateAssessment = $assessment;
$indeterminateAssessment['candidate_assessments'][0]['pair_results'][0]['status'] = 'INDETERMINATE';
$indeterminateAssessment = al269Seal($indeterminateAssessment, 'assessment_sha256');
$indeterminate = $profiler->profile($space, $indeterminateAssessment, $map, $contract);
al269Check($indeterminate['candidate_profiles'][0]['diagnostic_utility_status'] === 'PARTIALLY_UNRESOLVED_DECLARED_PAIR_COVERAGE', 'indeterminate remains unresolved');

$missingAssessment = $assessment;
$missingAssessment['candidate_assessments'][0]['pair_results'] = [];
$missingAssessment = al269Seal($missingAssessment, 'assessment_sha256');
$missing = $profiler->profile($space, $missingAssessment, $map, $contract);
al269Check($missing['candidate_profiles'][0]['not_assessed_pair_weight'] === 4.0, 'missing pair is not treated as covered');

$scaled = $contract;
$scaled['pair_relevance_weights'][$pairId] = 40.0;
$scaledResult = $profiler->profile($space, $assessment, $map, $scaled);
al269Check($scaledResult['candidate_profiles'][0]['weighted_pair_coverage_ratio'] === 1.0, 'coverage ratio scale invariant');

$unavailableSpace = $space;
$unavailableSpace['candidates'][0]['availability'] = 'UNAVAILABLE';
$unavailableSpace = al269Seal($unavailableSpace, 'candidate_space_sha256');
$unavailableAssessment = $assessment;
$unavailableAssessment['parent_candidate_space']['candidate_space_sha256'] = $unavailableSpace['candidate_space_sha256'];
$unavailableAssessment = al269Seal($unavailableAssessment, 'assessment_sha256');
$unavailable = $profiler->profile($unavailableSpace, $unavailableAssessment, $map, $contract);
al269Check($unavailable['candidate_profiles'][0]['weighted_pair_coverage_ratio'] === 1.0, 'diagnostic utility kept distinct from operational availability');

$wrongWeights = $contract;
$wrongWeights['pair_relevance_weights'] = ['PAIR-' . str_repeat('0', 24) => 4.0];
al269Rejects(static fn () => $profiler->profile($space, $assessment, $map, $wrongWeights), 'unknown pair weight rejected', 'AL269_PAIR_WEIGHT_COVERAGE_MUST_MATCH_EXACT_PAIR_UNIVERSE');
$zeroWeight = $contract;
$zeroWeight['pair_relevance_weights'][$pairId] = 0;
al269Rejects(static fn () => $profiler->profile($space, $assessment, $map, $zeroWeight), 'zero weight rejected', 'AL269_PAIR_WEIGHT_MUST_BE_FINITE_POSITIVE');
$nanWeight = $contract;
$nanWeight['pair_relevance_weights'][$pairId] = INF;
al269Rejects(static fn () => $profiler->profile($space, $assessment, $map, $nanWeight), 'infinite weight rejected', 'AL269_PAIR_WEIGHT_MUST_BE_FINITE_POSITIVE');
$missingContext = $contract;
unset($missingContext['decision_context_id']);
al269Rejects(static fn () => $profiler->profile($space, $assessment, $map, $missingContext), 'missing decision context rejected', 'AL269_DECISION_CONTRACT_FIELD_REQUIRED_DECISION_CONTEXT_ID');
$badMap = $map;
$badMap['map_sha256'] = str_repeat('0', 64);
al269Rejects(static fn () => $profiler->profile($space, $assessment, $badMap, $contract), 'tampered prediction map rejected', 'AL269_MAP_DIGEST_MISMATCH');
$badSpace = $space;
$badSpace['candidate_space_sha256'] = str_repeat('0', 64);
al269Rejects(static fn () => $profiler->profile($badSpace, $assessment, $map, $contract), 'tampered candidate space rejected', 'AL269_SPACE_DIGEST_MISMATCH');
$badAssessment = $assessment;
$badAssessment['assessment_sha256'] = str_repeat('0', 64);
al269Rejects(static fn () => $profiler->profile($space, $badAssessment, $map, $contract), 'tampered assessment rejected', 'AL269_ASSESSMENT_DIGEST_MISMATCH');
$badLink = $assessment;
$badLink['parent_prediction_map']['map_sha256'] = str_repeat('f', 64);
$badLink = al269Seal($badLink, 'assessment_sha256');
al269Rejects(static fn () => $profiler->profile($space, $badLink, $map, $contract), 'assessment map provenance mismatch rejected', 'AL269_PARENT_PROVENANCE_OR_STRUCTURE_INVALID');
$extraCandidateAssessment = $assessment;
$extraCandidateAssessment['candidate_assessments'][] = ['candidate_id' => 'C-EXTRA', 'pair_results' => []];
$extraCandidateAssessment = al269Seal($extraCandidateAssessment, 'assessment_sha256');
al269Rejects(static fn () => $profiler->profile($space, $extraCandidateAssessment, $map, $contract), 'extra assessment candidate rejected', 'AL269_CANDIDATE_ASSESSMENT_SET_MISMATCH');

echo "AL-269 diagnostic utility profiler harness: 43 assertions authored; NOT RUN.\n";
