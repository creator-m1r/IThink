<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123LatentFactorResearchIntakeCompiler;

function al271Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-271 TEST FAIL: ' . $message);
}
function al271Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al271Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-271 TEST FAIL: ' . $message . ' (no exception)');
}
function al271Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-271 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al271Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al271Canonical($value));
    return $value;
}
function al271Audit(): array
{
    $classes = [
        'measurement_artifact',
        'selection_bias',
        'source_dependence',
        'regime_mixture_or_shift',
        'known_functional_form_or_interaction',
        'parameter_mismatch',
        'stochastic_variation_or_multiple_search',
    ];
    $items = [];
    foreach ($classes as $class) {
        $items[] = [
            'alternative_class' => $class,
            'status' => 'ASSESSED_ABSENT',
            'evidence_refs' => ['EVIDENCE-' . strtoupper($class)],
            'review_ref' => 'REVIEW-' . strtoupper($class),
        ];
    }
    return ['audit_id' => 'AUDIT-1', 'audit_version' => '3', 'alternative_audits' => $items];
}
function al271Protocol(): array
{
    return [
        'protocol_id' => 'HOLDOUT-1',
        'protocol_version' => '2',
        'residual_baseline_status' => 'VERIFIED_PREDECLARED',
        'holdout_frozen_before_candidate_generation' => true,
        'candidate_generation_used_holdout' => false,
        'holdout_refs' => ['HOLDOUT-REF-1'],
    ];
}
function al271Observation(string $id, string $variable, string $status = 'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS'): array
{
    return [
        'observation_id' => $id,
        'candidate_id' => 'C-1',
        'variable_id' => $variable,
        'outcome_id' => 'OUT-' . $variable,
        'unit' => 'unit-' . $variable,
        'time_window' => 'WINDOW-10',
        'conditions' => ['regime' => 'NOMINAL', 'load' => 3],
        'observed_interval' => ['lower' => 10.0, 'upper' => 12.0],
        'comparability_status' => 'ASSESSED_COMPARABLE',
        'measurement_status' => 'VERIFIED_VALID',
        'selection_status' => 'ASSESSED_NO_BLOCKING_SELECTION',
        'scenario_status' => 'ASSESSED_MATCH',
        'evidence_refs' => ['OBS-E-' . $id],
        '_parent_status' => $status,
    ];
}
$observations = [
    al271Observation('OBS-A', 'TEMP'),
    al271Observation('OBS-B', 'PRESSURE'),
    al271Observation('OBS-C', 'FLOW', 'AT_LEAST_ONE_MODEL_COMPATIBLE'),
];
$parentRows = [];
foreach ($observations as $observation) {
    $parentRows[] = [
        'observation_id' => $observation['observation_id'],
        'candidate_id' => $observation['candidate_id'],
        'status' => $observation['_parent_status'],
    ];
    unset($observation['_parent_status']);
}
$cleanObservations = $observations;
foreach ($cleanObservations as &$observation) unset($observation['_parent_status']);
unset($observation);
$predictions = [
    ['prediction_id' => 'P-1', 'model_set_id' => 'MODEL-1', 'model_set_version' => '5', 'prediction_ref' => 'P-REF-1'],
];
$parent = [
    'format' => 'ithink.al123-model-adequacy-assessment/1',
    'schema_version' => '1.0.0',
    'algorithm_id' => 'AL-AR04-270',
    'assessment_contract' => ['world_assumption' => 'OPEN_WORLD', 'model_set_id' => 'MODEL-1', 'model_set_version' => '5'],
    'input_manifest' => [
        'observation_set_sha256' => hash('sha256', al271Canonical($cleanObservations)),
        'model_prediction_set_sha256' => hash('sha256', al271Canonical($predictions)),
        'observation_count' => count($cleanObservations),
        'model_prediction_count' => count($predictions),
    ],
    'observation_results' => $parentRows,
    'candidate_results' => [['candidate_id' => 'C-1', 'status' => 'MODEL_SET_COVERAGE_GAP_DETECTED']],
];
$parent = al271Seal($parent, 'assessment_sha256');
$compiler = new AL123LatentFactorResearchIntakeCompiler();
$audit = al271Audit();
$protocol = al271Protocol();

$result = $compiler->compile($parent, $cleanObservations, $predictions, $audit, $protocol);
al271Check($result['format'] === 'ithink.al123-latent-factor-research-intake/1', 'output format');
al271Check($result['algorithm_id'] === 'AL-AR04-271', 'algorithm identity');
al271Check($result['coverage_gap_observation_count'] === 2, 'only AL-270 coverage gaps enter intake');
al271Check($result['intake_case_count'] === 1, 'same exact context groups into one intake case');
$case = $result['intake_cases'][0];
al271Check($case['status'] === 'READY_FOR_AL122_REVIEW_ONLY', 'fully audited case is routed for AL-122 review');
al271Check($case['pattern_class'] === 'CO_OCCURRING_MULTI_DIMENSIONAL_COVERAGE_GAP', 'multiple observed dimensions are preserved');
al271Check($case['observation_ids'] === ['OBS-A', 'OBS-B'], 'only gap observation IDs included');
al271Check(count($case['observed_dimensions']) === 2, 'distinct variable dimensions retained');
al271Check($case['candidate_generation_performed'] === false, 'no latent candidate generated');
al271Check($case['latent_variable_entity_created'] === false, 'no latent entity created');
al271Check($case['causal_edges_created'] === false, 'no causal edges created');
al271Check($case['latent_factor_status'] === 'NOT_ESTABLISHED_BY_AL270_COVERAGE_GAP', 'coverage gap is not latent-factor evidence');
al271Check($case['required_next_competence'] === 'AL-122-07_08_LATENT_COMMON_FACTOR_CANDIDATE_AND_MODEL_COMPARISON', 'routes to existing AL-122-07/08');
al271Check($case['required_parallel_review'] === ['AL-130', 'AL-131', 'AL-041'], 'parallel reviews retained');
al271Check($result['routing']['latent_factor_candidate_discovery'] === 'AL-122-07_08_REVIEW_REQUIRED', 'candidate discovery routes to actual AL-122 owner');
al271Check($result['routing']['dynamic_state_estimation'] === 'AL-164_ONLY_AFTER_CANDIDATE_REGISTRATION_AND_MODEL_CONTRACT', 'AL-164 is downstream only after model contract');
al271Check($result['routing']['measurement_construct_validity'] === 'AL-210_WHEN_MULTI_METHOD_CONSTRUCT_CLAIMED', 'AL-210 owns multi-method construct validity');
al271Check($case['holdout_protocol']['candidate_generation_used_holdout'] === false, 'holdout exclusion preserved');
al271Check($case['limitations'][1] === 'CO_OCCURRENCE_IS_NOT_COVARIANCE_OR_CAUSAL_DEPENDENCE', 'co-occurrence boundary explicit');
al271Check($result['epistemic_boundaries']['latent_factor_exists'] === 'NOT_ESTABLISHED', 'latent factor existence not claimed');
al271Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge promotion');
$again = $compiler->compile($parent, $cleanObservations, $predictions, $audit, $protocol);
al271Check($again['intake_sha256'] === $result['intake_sha256'], 'deterministic intake digest');
$reordered = $compiler->compile($parent, array_reverse($cleanObservations), $predictions, $audit, $protocol);
al271Check($reordered['intake_sha256'] === $result['intake_sha256'], 'observation order does not change canonical intake');

$unknownAudit = $audit;
$unknownAudit['alternative_audits'][0]['status'] = 'UNKNOWN';
$unknownAudit['alternative_audits'][0]['evidence_refs'] = [];
$unknownResult = $compiler->compile($parent, $cleanObservations, $predictions, $unknownAudit, $protocol);
al271Check($unknownResult['intake_cases'][0]['status'] === 'BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT', 'unknown alternative blocks AL-122 readiness');
$notAssessedAudit = $audit;
$notAssessedAudit['alternative_audits'][2]['status'] = 'NOT_ASSESSED';
$notAssessedAudit['alternative_audits'][2]['evidence_refs'] = [];
al271Check($compiler->compile($parent, $cleanObservations, $predictions, $notAssessedAudit, $protocol)['intake_cases'][0]['status'] === 'BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT', 'unassessed source dependence blocks readiness');
$presentAudit = $audit;
$presentAudit['alternative_audits'][0]['status'] = 'ASSESSED_PRESENT';
al271Check($compiler->compile($parent, $cleanObservations, $predictions, $presentAudit, $protocol)['intake_cases'][0]['status'] === 'BLOCKED_ALTERNATIVE_EXPLANATION_PRESENT', 'present measurement artifact blocks latent-factor routing');
$badBaseline = al271Protocol();
$badBaseline['residual_baseline_status'] = 'NOT_ESTABLISHED';
al271Check($compiler->compile($parent, $cleanObservations, $predictions, $audit, $badBaseline)['intake_cases'][0]['status'] === 'BLOCKED_RESIDUAL_BASELINE_NOT_ESTABLISHED', 'unverified residual baseline blocks readiness');
$holdoutLeak = al271Protocol();
$holdoutLeak['candidate_generation_used_holdout'] = true;
al271Check($compiler->compile($parent, $cleanObservations, $predictions, $audit, $holdoutLeak)['intake_cases'][0]['status'] === 'BLOCKED_HOLDOUT_PROTOCOL_INVALID', 'holdout leakage blocks readiness');
$notFrozen = al271Protocol();
$notFrozen['holdout_frozen_before_candidate_generation'] = false;
al271Check($compiler->compile($parent, $cleanObservations, $predictions, $audit, $notFrozen)['intake_cases'][0]['status'] === 'BLOCKED_HOLDOUT_PROTOCOL_INVALID', 'unfrozen holdout blocks readiness');

$single = [$cleanObservations[0]];
$singleParent = $parent;
$singleParent['input_manifest']['observation_set_sha256'] = hash('sha256', al271Canonical($single));
$singleParent['input_manifest']['observation_count'] = 1;
$singleParent['observation_results'] = [$parentRows[0]];
$singleParent = al271Seal($singleParent, 'assessment_sha256');
al271Check($compiler->compile($singleParent, $single, $predictions, $audit, $protocol)['intake_cases'][0]['pattern_class'] === 'SINGLE_DIMENSION_COVERAGE_GAP', 'single variable gap not overgeneralized');

$differentContext = $cleanObservations;
$differentContext[1]['conditions'] = ['regime' => 'HIGH', 'load' => 3];
$differentParent = $parent;
$differentParent['input_manifest']['observation_set_sha256'] = hash('sha256', al271Canonical($differentContext));
$differentParent = al271Seal($differentParent, 'assessment_sha256');
al271Check($compiler->compile($differentParent, $differentContext, $predictions, $audit, $protocol)['intake_case_count'] === 2, 'different exact contexts do not merge');
$differentTime = $cleanObservations;
$differentTime[1]['time_window'] = 'WINDOW-20';
$differentTimeParent = $parent;
$differentTimeParent['input_manifest']['observation_set_sha256'] = hash('sha256', al271Canonical($differentTime));
$differentTimeParent = al271Seal($differentTimeParent, 'assessment_sha256');
al271Check($compiler->compile($differentTimeParent, $differentTime, $predictions, $audit, $protocol)['intake_case_count'] === 2, 'different time windows do not merge');

$badDigest = $parent;
$badDigest['assessment_sha256'] = str_repeat('0', 64);
al271Rejects(static fn () => $compiler->compile($badDigest, $cleanObservations, $predictions, $audit, $protocol), 'tampered AL-270 digest rejected', 'AL271_PARENT_DIGEST_MISMATCH');
$badManifest = $parent;
$badManifest['input_manifest']['observation_set_sha256'] = str_repeat('0', 64);
$badManifest = al271Seal($badManifest, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($badManifest, $cleanObservations, $predictions, $audit, $protocol), 'tampered observation manifest rejected', 'AL271_PARENT_INPUT_MANIFEST_MISMATCH');
$badPredictionManifest = $parent;
$badPredictionManifest['input_manifest']['model_prediction_set_sha256'] = str_repeat('0', 64);
$badPredictionManifest = al271Seal($badPredictionManifest, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($badPredictionManifest, $cleanObservations, $predictions, $audit, $protocol), 'tampered prediction manifest rejected', 'AL271_PARENT_INPUT_MANIFEST_MISMATCH');
$missingResult = $parent;
$missingResult['observation_results'] = [$parentRows[0]];
$missingResult = al271Seal($missingResult, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($missingResult, $cleanObservations, $predictions, $audit, $protocol), 'incomplete parent observation coverage rejected', 'AL271_PARENT_OBSERVATION_COVERAGE_INCOMPLETE');
$duplicateObservation = [$cleanObservations[0], $cleanObservations[0]];
$dupParent = $parent;
$dupParent['input_manifest']['observation_set_sha256'] = hash('sha256', al271Canonical($duplicateObservation));
$dupParent['input_manifest']['observation_count'] = 2;
$dupParent['observation_results'] = [$parentRows[0], $parentRows[0]];
$dupParent = al271Seal($dupParent, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($dupParent, $duplicateObservation, $predictions, $audit, $protocol), 'duplicate observation IDs rejected', 'AL271_DUPLICATE_OBSERVATION_ID');
$wrongCandidate = $parent;
$wrongCandidate['observation_results'][0]['candidate_id'] = 'C-OTHER';
$wrongCandidate = al271Seal($wrongCandidate, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($wrongCandidate, $cleanObservations, $predictions, $audit, $protocol), 'parent candidate mismatch rejected', 'AL271_PARENT_OBSERVATION_CANDIDATE_MISMATCH');
$badFormat = $parent;
$badFormat['format'] = 'wrong';
$badFormat = al271Seal($badFormat, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($badFormat, $cleanObservations, $predictions, $audit, $protocol), 'wrong parent format rejected', 'AL271_PARENT_ASSESSMENT_INVALID');
$closedWorld = $parent;
$closedWorld['assessment_contract']['world_assumption'] = 'CLOSED_WORLD';
$closedWorld = al271Seal($closedWorld, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($closedWorld, $cleanObservations, $predictions, $audit, $protocol), 'closed-world parent rejected', 'AL271_PARENT_NOT_OPEN_WORLD');
$missingAudit = $audit;
array_pop($missingAudit['alternative_audits']);
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $missingAudit, $protocol), 'missing alternative audit rejected', 'AL271_ALTERNATIVE_AUDIT_CLASS_MISSING_STOCHASTIC_VARIATION_OR_MULTIPLE_SEARCH');
$duplicateAudit = $audit;
$duplicateAudit['alternative_audits'][] = $duplicateAudit['alternative_audits'][0];
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $duplicateAudit, $protocol), 'duplicate alternative audit rejected', 'AL271_ALTERNATIVE_AUDIT_ID_INVALID_OR_DUPLICATE');
$missingReview = $audit;
$missingReview['alternative_audits'][0]['review_ref'] = '';
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $missingReview, $protocol), 'review reference required for assessed alternative', 'AL271_ASSESSED_ALTERNATIVE_REQUIRES_REVIEW_REF');
$missingEvidence = $audit;
$missingEvidence['alternative_audits'][0]['evidence_refs'] = [];
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $missingEvidence, $protocol), 'evidence required for assessed alternative', 'AL271_ASSESSED_ALTERNATIVE_REQUIRES_EVIDENCE');
$badAuditStatus = $audit;
$badAuditStatus['alternative_audits'][0]['status'] = 'MAYBE';
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $badAuditStatus, $protocol), 'invalid alternative status rejected', 'AL271_ALTERNATIVE_AUDIT_STATUS_INVALID');
$badHoldout = $protocol;
$badHoldout['candidate_generation_used_holdout'] = 'false';
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $audit, $badHoldout), 'non-boolean holdout flag rejected', 'AL271_HOLDOUT_FLAG_REQUIRED_CANDIDATE_GENERATION_USED_HOLDOUT');
$missingHoldoutRef = $protocol;
$missingHoldoutRef['holdout_refs'] = [];
al271Rejects(static fn () => $compiler->compile($parent, $cleanObservations, $predictions, $audit, $missingHoldoutRef), 'holdout references required', 'AL271_HOLDOUT_REFS_REQUIRED');
$badGrouping = $cleanObservations;
unset($badGrouping[0]['time_window']);
$badGroupingParent = $parent;
$badGroupingParent['input_manifest']['observation_set_sha256'] = hash('sha256', al271Canonical($badGrouping));
$badGroupingParent = al271Seal($badGroupingParent, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($badGroupingParent, $badGrouping, $predictions, $audit, $protocol), 'missing grouping field rejected', 'AL271_GROUPING_FIELD_REQUIRED_TIME_WINDOW');

$noGapRows = [
    ['observation_id' => 'OBS-A', 'candidate_id' => 'C-1', 'status' => 'AT_LEAST_ONE_MODEL_COMPATIBLE'],
    ['observation_id' => 'OBS-B', 'candidate_id' => 'C-1', 'status' => 'AT_LEAST_ONE_MODEL_COMPATIBLE'],
    ['observation_id' => 'OBS-C', 'candidate_id' => 'C-1', 'status' => 'AT_LEAST_ONE_MODEL_COMPATIBLE'],
];
$noGapParent = $parent;
$noGapParent['observation_results'] = $noGapRows;
$noGapParent = al271Seal($noGapParent, 'assessment_sha256');
al271Check($compiler->compile($noGapParent, $cleanObservations, $predictions, $audit, $protocol)['intake_case_count'] === 0, 'no gap observations create no latent intake cases');

$assocObservations = ['first' => $cleanObservations[0]];
al271Rejects(static fn () => $compiler->compile($parent, $assocObservations, $predictions, $audit, $protocol), 'associative observation collection rejected', 'AL271_ORIGINAL_INPUTS_MUST_BE_LISTS');
$badOriginalObservation = $cleanObservations;
unset($badOriginalObservation[0]['observation_id']);
al271Rejects(static fn () => $compiler->compile($parent, $badOriginalObservation, $predictions, $audit, $protocol), 'original observation without ID rejected', 'AL271_ORIGINAL_OBSERVATION_ID_INVALID');
$duplicatePredictions = [$predictions[0], $predictions[0]];
$dupPredictionParent = $parent;
$dupPredictionParent['input_manifest']['model_prediction_set_sha256'] = hash('sha256', al271Canonical($duplicatePredictions));
$dupPredictionParent['input_manifest']['model_prediction_count'] = 2;
$dupPredictionParent = al271Seal($dupPredictionParent, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($dupPredictionParent, $cleanObservations, $duplicatePredictions, $audit, $protocol), 'duplicate original prediction IDs rejected', 'AL271_DUPLICATE_ORIGINAL_PREDICTION_ID');
$invalidParentStatus = $parent;
$invalidParentStatus['observation_results'][0]['status'] = 'LATENT_FACTOR_PROVEN';
$invalidParentStatus = al271Seal($invalidParentStatus, 'assessment_sha256');
al271Rejects(static fn () => $compiler->compile($invalidParentStatus, $cleanObservations, $predictions, $audit, $protocol), 'unknown AL-270 parent status rejected', 'AL271_PARENT_OBSERVATION_STATUS_INVALID');

echo "AL-271 latent-factor research intake harness: 54 assertions authored; NOT RUN.\n";
