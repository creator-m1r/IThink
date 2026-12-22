<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123ExperimentCandidateSpaceCompiler;

function al267Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-267 TEST FAIL: ' . $message);
    }
}

function al267Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al267Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-267 TEST FAIL: ' . $message . ' (no exception)');
}

function al267Canonical(mixed $value): string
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
        throw new RuntimeException('AL-267 FIXTURE CANONICALIZATION FAILED');
    }
    return $json;
}

$intake = [
    'format' => 'ithink.al231-disagreement-research-intake/1',
    'source_matrix' => ['matrix_id' => 'M-267', 'matrix_version' => '2', 'decision' => 'NO_HYPOTHESIS_SELECTED'],
    'hypotheses' => [
        ['hypothesis_id' => 'H-A', 'version' => '1'],
        ['hypothesis_id' => 'H-B', 'version' => '2'],
    ],
    'al123_handoff' => ['algorithm_id' => 'AL-AR04-123'],
];
$intake['packet_sha256'] = hash('sha256', al267Canonical($intake));

$predictionMap = [
    'format' => 'ithink.al123-pairwise-prediction-map/1',
    'algorithm_id' => 'AL-AR04-266',
    'source_intake' => ['packet_sha256' => $intake['packet_sha256']],
    'status' => 'MAPPED_COMPARABLE_PREDICTIONS_NOT_SCIENTIFIC_VERDICT',
    'hypothesis_pairs' => [],
    'typed_predictions' => [],
];
$predictionMap['map_sha256'] = hash('sha256', al267Canonical($predictionMap));

$coverage = [
    'search_id' => 'SEARCH-267-01',
    'scope_description' => 'Candidate families considered for the declared laboratory question.',
    'searched_candidate_families' => ['repeat observation', 'independent measurement', 'simulation'],
    'excluded_candidate_families' => ['physical intervention pending authorization'],
    'search_limitations' => ['No equipment inventory was connected.'],
];
$candidate = [
    'candidate_id' => 'C-SIM-01',
    'candidate_kind' => 'SIMULATION',
    'goal' => 'Check internal consistency of two declared models.',
    'operation' => 'Run both models under the same explicitly declared parameter grid.',
    'conditions' => ['environment' => 'SIMULATED', 'parameter_grid' => 'GRID-01'],
    'measured_outputs' => ['predicted_outcome_Y'],
    'possible_outcomes' => ['Y_LOW', 'Y_HIGH', 'INVALID', 'OUT_OF_MODEL'],
    'resource_requirements' => ['compute' => 'CPU', 'time_budget' => '2h'],
    'required_permissions' => [],
    'permission_state' => 'NOT_REQUIRED_DECLARED',
    'availability' => 'AVAILABLE',
    'unavailability_reasons' => [],
    'safety_state' => 'REVIEWED_PERMITTED',
    'reversibility' => ['status' => 'REVERSIBLE_SIMULATION'],
    'search_basis' => ['source' => 'declared research question', 'method' => 'candidate family enumeration'],
    'source_refs' => ['AL-123-03'],
    'notes' => ['Simulation is not a physical experiment.'],
];

$compiler = new AL123ExperimentCandidateSpaceCompiler();
$result = $compiler->compile($intake, $predictionMap, [$candidate], $coverage);
al267Check($result['format'] === 'ithink.al123-experiment-candidate-space/1', 'output format is versioned');
al267Check($result['algorithm_id'] === 'AL-AR04-267', 'algorithm identity is explicit');
al267Check($result['status'] === 'CANDIDATE_SPACE_COMPILED_NOT_DISCRIMINABILITY_ASSESSED', 'compiled set is not confused with discriminability assessment');
al267Check($result['candidate_count'] === 1, 'candidate count is explicit');
al267Check($result['summary']['available_count'] === 1, 'availability count is explicit');
al267Check($result['candidates'][0]['candidate_id'] === 'C-SIM-01', 'candidate identity is preserved');
al267Check($result['candidates'][0]['candidate_kind'] === 'SIMULATION', 'simulation kind is preserved');
al267Check($result['candidates'][0]['hypothesis_scope'][1]['version'] === '2', 'hypothesis versions are pinned');
al267Check($result['candidates'][0]['prediction_map_ref']['map_sha256'] === $predictionMap['map_sha256'], 'parent AL-266 map is referenced');
al267Check($result['candidates'][0]['candidate_completeness']['status'] === 'COMPLETE_DECLARATION', 'complete declaration is distinguished');
al267Check($result['epistemic_boundaries']['experiment_selected'] === false, 'no experiment is selected');
al267Check($result['epistemic_boundaries']['authorization_granted'] === false, 'no authorization is granted');
al267Check($result['epistemic_boundaries']['execution_performed'] === false, 'no action is executed');
$again = $compiler->compile($intake, $predictionMap, [$candidate], $coverage);
al267Check($again['candidate_space_sha256'] === $result['candidate_space_sha256'], 'identical inputs produce deterministic digest');

$unavailable = $candidate;
$unavailable['candidate_id'] = 'C-INTERVENTION-UNAVAILABLE';
$unavailable['candidate_kind'] = 'CONTROLLED_INTERVENTION';
$unavailable['availability'] = 'UNAVAILABLE';
$unavailable['unavailability_reasons'] = ['No external authorization is present.'];
$unavailable['permission_state'] = 'REQUIRED_NOT_GRANTED';
$unavailable['safety_state'] = 'REVIEW_REQUIRED';
$unavailable['required_permissions'] = ['AUTH-OWNER-01'];
$unavailableResult = $compiler->compile($intake, $predictionMap, [$unavailable], $coverage);
al267Check($unavailableResult['summary']['unavailable_count'] === 1, 'unavailable candidate is retained, not discarded');
al267Check($unavailableResult['candidates'][0]['unavailability_reasons'][0] === 'No external authorization is present.', 'unavailability reason is retained');

$unknown = $candidate;
$unknown['candidate_id'] = 'C-UNKNOWN-01';
$unknown['availability'] = 'UNKNOWN';
$unknown['safety_state'] = 'UNKNOWN';
$unknown['permission_state'] = 'NOT_ASSESSED';
$unknown['required_permissions'] = [];
$unknownResult = $compiler->compile($intake, $predictionMap, [$unknown], $coverage);
al267Check($unknownResult['status'] === 'CANDIDATE_SPACE_INCOMPLETE', 'unknown availability blocks completeness');
al267Check($unknownResult['summary']['unknown_availability_count'] === 1, 'unknown availability is counted separately');
al267Check($unknownResult['candidates'][0]['candidate_completeness']['status'] === 'INCOMPLETE_DECLARATION', 'unknown safety and permission states remain incomplete');

al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, [$candidate, $candidate], $coverage),
    'duplicate candidate IDs are rejected',
    'AL267_DUPLICATE_CANDIDATE_ID'
);
al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, ['not-a-structured-candidate'], $coverage),
    'non-structured candidate proposals are rejected',
    'AL267_CANDIDATE_PROPOSAL_MUST_BE_STRUCTURED'
);
$badCoverage = $coverage;
unset($badCoverage['search_limitations']);
al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, [$candidate], $badCoverage),
    'missing search limitations are rejected',
    'AL267_SEARCH_COVERAGE_FIELD_REQUIRED_SEARCH_LIMITATIONS'
);
$badUnavailable = $unavailable;
$badUnavailable['unavailability_reasons'] = [];
al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, [$badUnavailable], $coverage),
    'unavailable candidate without a reason is rejected',
    'AL267_UNAVAILABLE_CANDIDATE_REASON_REQUIRED'
);
$badIntervention = $candidate;
$badIntervention['candidate_kind'] = 'CONTROLLED_INTERVENTION';
al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, [$badIntervention], $coverage),
    'controlled intervention cannot self-declare that permission is unnecessary',
    'AL267_CONTROLLED_INTERVENTION_CANNOT_SELF_DECLARE_NO_PERMISSION'
);
$missingPermissionRef = $unavailable;
$missingPermissionRef['required_permissions'] = [];
al267Rejects(
    static fn () => $compiler->compile($intake, $predictionMap, [$missingPermissionRef], $coverage),
    'explicit permission state requires a permission reference',
    'AL267_PERMISSION_STATE_WITHOUT_PERMISSION_REFERENCE'
);
$tamperedIntake = $intake;
$tamperedIntake['hypotheses'][0]['version'] = 'tampered';
al267Rejects(
    static fn () => $compiler->compile($tamperedIntake, $predictionMap, [$candidate], $coverage),
    'tampered AL-265 packet is rejected',
    'AL267_AL265_PACKET_DIGEST_MISMATCH'
);
$tamperedMap = $predictionMap;
$tamperedMap['status'] = 'SELECTED';
al267Rejects(
    static fn () => $compiler->compile($intake, $tamperedMap, [$candidate], $coverage),
    'tampered AL-266 map is rejected',
    'AL267_AL266_MAP_DIGEST_MISMATCH'
);
$wrongParentMap = $predictionMap;
$wrongParentMap['source_intake']['packet_sha256'] = str_repeat('b', 64);
$wrongParentMap['map_sha256'] = hash('sha256', al267Canonical(array_diff_key($wrongParentMap, ['map_sha256' => true])));
al267Rejects(
    static fn () => $compiler->compile($intake, $wrongParentMap, [$candidate], $coverage),
    'map from another intake is rejected',
    'AL267_INTAKE_MAP_PROVENANCE_MISMATCH'
);

echo "AL-267 experiment candidate space harness: 29 assertions authored; NOT RUN.\n";
