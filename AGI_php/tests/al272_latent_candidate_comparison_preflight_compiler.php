<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL123LatentCandidateComparisonPreflightCompiler;

function al272Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272 TEST FAIL: ' . $message);
}
function al272Rejects(callable $operation, string $message, string $fragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al272Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-272 TEST FAIL: ' . $message . ' (no exception)');
}
function al272Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-272 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al272Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al272Canonical($value));
    return $value;
}
function al272Fixture(): array
{
    $case = [
        'intake_case_id' => 'LFC-INTAKE-001',
        'status' => 'READY_FOR_AL122_REVIEW_ONLY',
        'latent_factor_status' => 'NOT_ESTABLISHED_BY_AL270_COVERAGE_GAP',
        'candidate_id' => 'C-1',
        'observation_ids' => ['O-1', 'O-2', 'O-3', 'O-4'],
        'observed_dimensions' => [
            ['variable_id' => 'TEMP', 'outcome_id' => 'OUT-T', 'unit' => 'degC'],
            ['variable_id' => 'PRESSURE', 'outcome_id' => 'OUT-P', 'unit' => 'kPa'],
        ],
    ];
    $intake = [
        'format' => 'ithink.al123-latent-factor-research-intake/1',
        'schema_version' => '1.0.0',
        'algorithm_id' => 'AL-AR04-271',
        'intake_cases' => [$case],
        'intake_case_count' => 1,
    ];
    $intake = al272Seal($intake, 'intake_sha256');

    $records = [
        ['residual_id' => 'R-1', 'observation_id' => 'O-1', 'variable_id' => 'TEMP', 'unit' => 'degC', 'time_key' => 'T1', 'time_order' => 1.0, 'value' => 1.2, 'formula_ref' => 'FORMULA-1', 'evidence_refs' => ['R-E1']],
        ['residual_id' => 'R-2', 'observation_id' => 'O-2', 'variable_id' => 'TEMP', 'unit' => 'degC', 'time_key' => 'T2', 'time_order' => 2.0, 'value' => 1.4, 'formula_ref' => 'FORMULA-1', 'evidence_refs' => ['R-E2']],
        ['residual_id' => 'R-3', 'observation_id' => 'O-3', 'variable_id' => 'PRESSURE', 'unit' => 'kPa', 'time_key' => 'T1', 'time_order' => 1.0, 'value' => 3.2, 'formula_ref' => 'FORMULA-1', 'evidence_refs' => ['R-E3']],
        ['residual_id' => 'R-4', 'observation_id' => 'O-4', 'variable_id' => 'PRESSURE', 'unit' => 'kPa', 'time_key' => 'T2', 'time_order' => 2.0, 'value' => 3.4, 'formula_ref' => 'FORMULA-1', 'evidence_refs' => ['R-E4']],
    ];
    $sortedRecords = $records;
    usort($sortedRecords, static fn (array $a, array $b): int => strcmp($a['residual_id'], $b['residual_id']));
    $residual = [
        'evidence_id' => 'RESIDUAL-EVIDENCE-1',
        'evidence_version' => '1',
        'case_id' => $case['intake_case_id'],
        'residual_status' => 'VERIFIED_REPRODUCIBLE',
        'residual_pattern_status' => 'ASSESSED_PATTERN',
        'common_dependence_status' => 'ASSESSED_SHARED_DEPENDENCE',
        'measurement_audit_status' => 'ASSESSED_NO_BLOCKING_ARTIFACT',
        'selection_audit_status' => 'ASSESSED_NO_BLOCKING_SELECTION',
        'residual_set_sha256' => hash('sha256', al272Canonical($sortedRecords)),
        'residual_formula_ref' => 'FORMULA-1',
        'baseline_model_id' => 'BASE-MODEL',
        'baseline_model_version' => '3',
        'noise_baseline_ref' => 'NOISE-BASELINE',
        'residual_feature_report_ref' => 'FEATURE-REPORT',
        'common_dependence_assessment_ref' => 'DEPENDENCE-REPORT',
        'measurement_audit_ref' => 'MEASUREMENT-AUDIT',
        'selection_audit_ref' => 'SELECTION-AUDIT',
        'raw_forecast_refs' => ['FORECAST-1'],
        'raw_observation_refs' => ['OBSERVATION-SNAPSHOT-1'],
        'domain_context_refs' => ['DOMAIN-CONTEXT-1'],
        'residual_records' => $records,
    ];

    $candidate = [
        'candidate_id' => 'LF-1',
        'candidate_version' => '1',
        'candidate_type' => 'PHYSICAL',
        'representation_kind' => 'MATHEMATICAL_LATENT_VARIABLE',
        'candidate_statement' => 'An unobserved process-load factor may contribute to both temperature and pressure residual structure.',
        'target_variable_ids' => ['TEMP', 'PRESSURE'],
        'derivation_trace_ref' => 'DERIVATION-TRACE-1',
        'domain_basis_refs' => ['DOMAIN-BASIS-1'],
        'evidence_refs' => ['CANDIDATE-EVIDENCE-1'],
        'temporal_relation' => 'TIME_POSITION_UNKNOWN',
        'temporal_evidence_ref' => 'TEMPORAL-EVIDENCE-1',
        'proposed_influence_paths' => [
            ['target_variable_id' => 'TEMP', 'path_statement' => 'candidate -> temperature response', 'path_basis_ref' => 'PATH-TEMP'],
            ['target_variable_id' => 'PRESSURE', 'path_statement' => 'candidate -> pressure response', 'path_basis_ref' => 'PATH-PRESSURE'],
        ],
        'assumptions' => [
            ['assumption_id' => 'A-1', 'statement' => 'The two target channels are measured in a comparable operating context.', 'evidence_refs' => ['ASSUMPTION-EVIDENCE-1']],
        ],
        'falsifiable_implications' => [
            ['implication_id' => 'IMP-1', 'target_variable_id' => 'TEMP', 'expected_relation' => 'INCREASE', 'falsification_condition' => 'A preregistered independent test shows no predicted temperature response.', 'observable_outcome_ref' => 'OUTCOME-TEMP'],
            ['implication_id' => 'IMP-2', 'target_variable_id' => 'PRESSURE', 'expected_relation' => 'INCREASE', 'falsification_condition' => 'A preregistered independent test shows no predicted pressure response.', 'observable_outcome_ref' => 'OUTCOME-PRESSURE'],
        ],
    ];
    $common = [
        'target_id' => 'TARGET-1',
        'model_class_ref' => 'MODEL-CLASS-1',
        'preprocessing_ref' => 'PREPROCESSING-1',
        'loss_ref' => 'LOSS-1',
        'residual_set_sha256' => $residual['residual_set_sha256'],
        'observed_variable_ids' => ['TEMP', 'PRESSURE'],
        'parameter_constraints_ref' => 'PARAMETER-CONSTRAINTS',
        'assumption_refs' => ['MODEL-ASSUMPTION-1'],
    ];
    $protocol = [
        'protocol_id' => 'COMPARE-1',
        'protocol_version' => '1',
        'target_id' => 'TARGET-1',
        'model_class_ref' => 'MODEL-CLASS-1',
        'preprocessing_ref' => 'PREPROCESSING-1',
        'loss_ref' => 'LOSS-1',
        'preregistration_ref' => 'PREREG-1',
        'split_manifest_ref' => 'SPLIT-MANIFEST-1',
        'overlap_audit_ref' => 'OVERLAP-AUDIT-1',
        'residual_set_sha256' => $residual['residual_set_sha256'],
        'preregistered_before_comparison' => true,
        'candidate_generation_used_holdout' => false,
        'holdout_frozen_before_candidate_generation' => true,
        'holdout_sealed_until_final_evaluation' => true,
        'baseline_model' => array_replace($common, [
            'model_id' => 'BASE-MODEL',
            'model_version' => '3',
            'contains_latent_factor' => false,
            'candidate_ids' => [],
        ]),
        'candidate_models' => [
            array_replace($common, [
                'model_id' => 'LATENT-MODEL-1',
                'model_version' => '1',
                'contains_latent_factor' => true,
                'candidate_ids' => ['LF-1'],
            ]),
        ],
        'comparison_criteria' => [
            [
                'criterion_id' => 'CRIT-MDL',
                'method' => 'MDL',
                'method_spec_ref' => 'MDL-SPEC',
                'intended_interpretation' => 'Compare declared description lengths under this fixed encoding and complexity penalty.',
                'assumption_refs' => ['MDL-ASSUMPTION'],
                'encoding_ref' => 'ENCODING-1',
                'complexity_penalty_ref' => 'COMPLEXITY-PENALTY-1',
            ],
            [
                'criterion_id' => 'CRIT-CV',
                'method' => 'CROSS_VALIDATION',
                'method_spec_ref' => 'CV-SPEC',
                'intended_interpretation' => 'Compare out-of-sample predictive performance under the preregistered split.',
                'assumption_refs' => ['CV-ASSUMPTION'],
                'evaluation_metric_ref' => 'METRIC-1',
                'split_strategy_ref' => 'SPLIT-STRATEGY-1',
            ],
        ],
    ];
    return [$intake, $case['intake_case_id'], $residual, [$candidate], $protocol];
}

[$intake, $caseId, $residual, $candidates, $protocol] = al272Fixture();
$compiler = new AL123LatentCandidateComparisonPreflightCompiler();
$result = $compiler->compile($intake, $caseId, $residual, $candidates, $protocol);
al272Check($result['format'] === 'ithink.al123-latent-candidate-comparison-preflight/1', 'output format');
al272Check($result['algorithm_id'] === 'AL-AR04-272', 'algorithm identity');
al272Check($result['stage'] === 'AL-122-07_08_TYPED_CANDIDATE_AND_COMPARISON_PREFLIGHT', 'stage identity');
al272Check($result['preflight_status'] === 'READY_FOR_GOVERNED_AL122_07_08_REVIEW', 'ready status');
al272Check($result['execution_status'] === 'NOT_EXECUTED', 'no execution claimed');
al272Check($result['comparison_status'] === 'NOT_COMPUTED', 'no comparison score computed');
al272Check($result['candidate_status'] === 'PROPOSAL_ONLY', 'candidate remains proposal');
al272Check($result['candidate_count'] === 1, 'candidate count');
al272Check($result['candidate_model_count'] === 1, 'candidate model count');
al272Check($result['candidate_ids'] === ['LF-1'], 'candidate identity retained');
al272Check($result['candidate_model_ids'] === ['LATENT-MODEL-1'], 'candidate model identity retained');
al272Check($result['residual_evidence']['residual_count'] === 4, 'residual record count');
al272Check($result['residual_evidence']['variable_ids'] === ['PRESSURE', 'TEMP'], 'variable IDs canonicalized');
al272Check($result['residual_evidence']['residual_ids'] === ['R-1', 'R-2', 'R-3', 'R-4'], 'residual IDs canonicalized');
al272Check($result['residual_evidence']['scientific_dependence_verdict'] === 'NOT_REASSESSED_BY_AL272', 'dependence verdict not recomputed');
al272Check($result['candidate_registry'][0]['representation_kind'] === 'MATHEMATICAL_LATENT_VARIABLE', 'mathematical factor distinguished from entity');
al272Check($result['candidate_registry'][0]['ontological_commitment'] === 'NOT_ESTABLISHED', 'no ontological commitment');
al272Check($result['candidate_registry'][0]['status'] === 'PROPOSAL_ONLY', 'candidate proposal status');
al272Check(count($result['candidate_registry'][0]['falsifiable_implications']) === 2, 'falsifiable implications retained');
al272Check(count($result['candidate_registry'][0]['proposed_influence_paths']) === 2, 'paths to all target variables retained');
al272Check($result['comparison_protocol']['baseline_model']['contains_latent_factor'] === false, 'no-latent baseline preserved');
al272Check($result['comparison_protocol']['candidate_models'][0]['contains_latent_factor'] === true, 'latent candidate model preserved');
al272Check($result['comparison_protocol']['comparison_criteria'][0]['method'] === 'MDL', 'MDL criterion retained');
al272Check($result['comparison_protocol']['comparison_criteria'][0]['method_parameters']['encoding_ref'] === 'ENCODING-1', 'MDL encoding requirement retained');
al272Check($result['comparison_protocol']['comparison_criteria'][1]['method'] === 'CROSS_VALIDATION', 'cross-validation criterion retained');
al272Check($result['comparison_protocol']['holdout_controls']['candidate_generation_used_holdout'] === false, 'holdout not used for candidate generation');
al272Check($result['epistemic_boundaries']['latent_factor_discovered'] === false, 'no factor discovery claim');
al272Check($result['epistemic_boundaries']['model_fitted'] === false, 'no model fit claim');
al272Check($result['epistemic_boundaries']['comparison_score_computed'] === false, 'no score claim');
al272Check($result['epistemic_boundaries']['models_ranked'] === false, 'no model ranking claim');
al272Check($result['epistemic_boundaries']['experiment_selected'] === false, 'no experiment selected');
al272Check($result['epistemic_boundaries']['authorization_granted'] === false, 'no authorization granted');
al272Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge promotion');
al272Check($result['required_reviews'][0] === 'AL-122-07_CANDIDATE_AND_CAUSAL_ALTERNATIVE_REVIEW', 'AL-122-07 review required');
al272Check($result['conditional_downstream']['AL-164'] === 'ONLY_AFTER_CANDIDATE_AND_OBSERVATION_TRANSITION_MODEL_CONTRACT_EXIST', 'AL-164 downstream boundary');
al272Check($result['conditional_downstream']['AL-210'] === 'WHEN_SHARED_MULTI_METHOD_MEASUREMENT_CONSTRUCT_IS_CLAIMED', 'AL-210 downstream boundary');
$again = $compiler->compile($intake, $caseId, $residual, $candidates, $protocol);
al272Check($again['preflight_sha256'] === $result['preflight_sha256'], 'deterministic preflight digest');
[$intake2, $caseId2, $residual2, $candidates2, $protocol2] = al272Fixture();
$residual2['residual_records'] = array_reverse($residual2['residual_records']);
$candidates2 = array_reverse($candidates2);
$reordered = $compiler->compile($intake2, $caseId2, $residual2, $candidates2, $protocol2);
al272Check($reordered['preflight_sha256'] === $result['preflight_sha256'], 'residual input order does not alter canonical digest');

[$i,$id,$r,$c,$p] = al272Fixture();
$bad = $i; $bad['intake_sha256'] = str_repeat('0',64);
al272Rejects(static fn() => $compiler->compile($bad,$id,$r,$c,$p), 'tampered intake digest rejected', 'AL272_PARENT_INTAKE_DIGEST_MISMATCH');
al272Rejects(static fn() => $compiler->compile($i,'MISSING',$r,$c,$p), 'unknown intake case rejected', 'AL272_INTAKE_CASE_NOT_FOUND');
$notReady=$i; $notReady['intake_cases'][0]['status']='BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT'; $notReady=al272Seal($notReady,'intake_sha256');
al272Rejects(static fn() => $compiler->compile($notReady,$id,$r,$c,$p), 'blocked intake case rejected', 'AL272_INTAKE_CASE_NOT_READY_FOR_AL122');
$badEpistemic=$i; $badEpistemic['intake_cases'][0]['latent_factor_status']='ESTABLISHED'; $badEpistemic=al272Seal($badEpistemic,'intake_sha256');
al272Rejects(static fn() => $compiler->compile($badEpistemic,$id,$r,$c,$p), 'invalid parent epistemic status rejected', 'AL272_INTAKE_EPISTEMIC_STATUS_INVALID');
$badResidual=$r; $badResidual['residual_status']='UNKNOWN';
al272Rejects(static fn() => $compiler->compile($i,$id,$badResidual,$c,$p), 'unverified residuals rejected', 'AL272_RESIDUALS_NOT_VERIFIED_REPRODUCIBLE');
$unknownPattern=$r; $unknownPattern['residual_pattern_status']='UNKNOWN';
al272Rejects(static fn() => $compiler->compile($i,$id,$unknownPattern,$c,$p), 'unknown residual pattern rejected', 'AL272_RESIDUAL_PATTERN_NOT_ASSESSED_OR_ABSENT');
$noDependence=$r; $noDependence['common_dependence_status']='UNKNOWN';
al272Rejects(static fn() => $compiler->compile($i,$id,$noDependence,$c,$p), 'unassessed common dependence rejected', 'AL272_COMMON_DEPENDENCE_NOT_ESTABLISHED_FOR_CANDIDATE_INTAKE');
$measurementBlocked=$r; $measurementBlocked['measurement_audit_status']='ASSESSED_PRESENT';
al272Rejects(static fn() => $compiler->compile($i,$id,$measurementBlocked,$c,$p), 'measurement artifact not cleared rejected', 'AL272_MEASUREMENT_OR_SELECTION_AUDIT_NOT_CLEARED');
$selectionBlocked=$r; $selectionBlocked['selection_audit_status']='UNKNOWN';
al272Rejects(static fn() => $compiler->compile($i,$id,$selectionBlocked,$c,$p), 'selection audit not cleared rejected', 'AL272_MEASUREMENT_OR_SELECTION_AUDIT_NOT_CLEARED');
$duplicateResidual=$r; $duplicateResidual['residual_records'][]=$duplicateResidual['residual_records'][0];
al272Rejects(static fn() => $compiler->compile($i,$id,$duplicateResidual,$c,$p), 'duplicate residual ID rejected', 'AL272_DUPLICATE_RESIDUAL_ID');
$outsideResidual=$r; $outsideResidual['residual_records'][0]['observation_id']='OUTSIDE';
al272Rejects(static fn() => $compiler->compile($i,$id,$outsideResidual,$c,$p), 'residual outside intake rejected', 'AL272_RESIDUAL_OBSERVATION_OUTSIDE_INTAKE');
$unitMismatch=$r; $unitMismatch['residual_records'][0]['unit']='K';
al272Rejects(static fn() => $compiler->compile($i,$id,$unitMismatch,$c,$p), 'residual unit mismatch rejected', 'AL272_RESIDUAL_VARIABLE_OR_UNIT_MISMATCH');
$missingTime=$r; unset($missingTime['residual_records'][0]['time_order']);
al272Rejects(static fn() => $compiler->compile($i,$id,$missingTime,$c,$p), 'missing residual time order rejected', 'AL272_RESIDUAL_TIME_ORDER_REQUIRED');
$nanValue=$r; $nanValue['residual_records'][0]['value']=NAN;
al272Rejects(static fn() => $compiler->compile($i,$id,$nanValue,$c,$p), 'nonfinite residual value rejected', 'AL272_RESIDUAL_VALUE_INVALID');
$wrongFormula=$r; $wrongFormula['residual_records'][0]['formula_ref']='OTHER';
al272Rejects(static fn() => $compiler->compile($i,$id,$wrongFormula,$c,$p), 'residual formula mismatch rejected', 'AL272_RESIDUAL_FORMULA_REF_MISMATCH');
$badResidualDigest=$r; $badResidualDigest['residual_set_sha256']=str_repeat('0',64);
al272Rejects(static fn() => $compiler->compile($i,$id,$badResidualDigest,$c,$p), 'residual set digest mismatch rejected', 'AL272_RESIDUAL_SET_DIGEST_MISMATCH');
$missingForecast=$r; $missingForecast['raw_forecast_refs']=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$missingForecast,$c,$p), 'raw forecast refs required', 'AL272_RAW_FORECAST_REFS_REQUIRED');
$emptyCandidates=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$emptyCandidates,$p), 'candidate registry required', 'AL272_CANDIDATE_REGISTRY_REQUIRED');
$duplicateCandidate=[$c[0],$c[0]];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicateCandidate,$p), 'duplicate candidate ID rejected', 'AL272_DUPLICATE_CANDIDATE_ID');
$badCandidate=$c; $badCandidate[0]['candidate_type']='MAGICAL';
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$badCandidate,$p), 'invalid candidate type rejected', 'AL272_CANDIDATE_ENUM_INVALID');
$oneTarget=$c; $oneTarget[0]['target_variable_ids']=['TEMP'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$oneTarget,$p), 'one-variable factor rejected', 'AL272_CANDIDATE_REQUIRES_TWO_TARGET_VARIABLES');
$outsideTarget=$c; $outsideTarget[0]['target_variable_ids']=['TEMP','HUMIDITY'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$outsideTarget,$p), 'target outside residual set rejected', 'AL272_CANDIDATE_TARGET_OUTSIDE_RESIDUAL_SET');
$missingDomain=$c; $missingDomain[0]['domain_basis_refs']=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$missingDomain,$p), 'domain basis required', 'AL272_CANDIDATE_DOMAIN_BASIS_REQUIRED');
$missingAssumptions=$c; $missingAssumptions[0]['assumptions']=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$missingAssumptions,$p), 'candidate assumptions required', 'AL272_CANDIDATE_ASSUMPTIONS_REQUIRED');
$missingPath=$c; $missingPath[0]['proposed_influence_paths']=[$missingPath[0]['proposed_influence_paths'][0]];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$missingPath,$p), 'influence path coverage required', 'AL272_CANDIDATE_INFLUENCE_PATHS_REQUIRED');
$missingImplication=$c; $missingImplication[0]['falsifiable_implications']=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$missingImplication,$p), 'falsifiable implication required', 'AL272_CANDIDATE_FALSIFIABLE_IMPLICATIONS_REQUIRED');
$noModels=$p; $noModels['candidate_models']=[];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$noModels), 'candidate model required', 'AL272_CANDIDATE_MODELS_REQUIRED');
$latentBaseline=$p; $latentBaseline['baseline_model']['contains_latent_factor']=true;
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$latentBaseline), 'baseline must not contain latent factor', 'AL272_BASELINE_MUST_HAVE_NO_LATENT_FACTOR');
$holdoutLeak=$p; $holdoutLeak['candidate_generation_used_holdout']=true;
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$holdoutLeak), 'holdout leakage rejected', 'AL272_COMPARISON_PREREGISTRATION_OR_HOLDOUT_INVALID');
$unregistered=$p; $unregistered['preregistered_before_comparison']=false;
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$unregistered), 'unregistered comparison rejected', 'AL272_COMPARISON_PREREGISTRATION_OR_HOLDOUT_INVALID');
$wrongTarget=$p; $wrongTarget['candidate_models'][0]['target_id']='OTHER';
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$wrongTarget), 'candidate model target mismatch rejected', 'AL272_MODELS_NOT_COMPARABLE_ON_COMMON_TARGET_AND_DATA');
$missingCandidateCoverage=$p; $missingCandidateCoverage['candidate_models'][0]['candidate_ids']=['UNKNOWN'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$missingCandidateCoverage), 'unknown candidate model reference rejected', 'AL272_MODEL_REFERENCES_UNKNOWN_CANDIDATE');
$missingMdlEncoding=$p; unset($missingMdlEncoding['comparison_criteria'][0]['encoding_ref']);
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$missingMdlEncoding), 'MDL encoding declaration required', 'AL272_MDL_ENCODING_REF_REQUIRED');
$missingBayesPrior=$p; $missingBayesPrior['comparison_criteria'][]=['criterion_id'=>'BAYES','method'=>'BAYESIAN_SCORE','method_spec_ref'=>'BAYES-SPEC','intended_interpretation'=>'Bayesian comparison','assumption_refs'=>['BAYES-A'],'likelihood_ref'=>'LIKELIHOOD'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$missingBayesPrior), 'Bayesian prior declaration required', 'AL272_BAYESIAN_PRIOR_REF_REQUIRED');
$wrongMethod=$p; $wrongMethod['comparison_criteria'][0]['method']='UNDECLARED';
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$wrongMethod), 'unknown comparison method rejected', 'AL272_COMPARISON_CRITERION_INVALID');

$duplicateAssumption=$c; $duplicateAssumption[0]['assumptions'][]=$duplicateAssumption[0]['assumptions'][0];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicateAssumption,$p), 'duplicate candidate assumption ID rejected', 'AL272_DUPLICATE_CANDIDATE_ASSUMPTION_ID');
$duplicateImplication=$c; $duplicateImplication[0]['falsifiable_implications'][]=$duplicateImplication[0]['falsifiable_implications'][0];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicateImplication,$p), 'duplicate candidate implication ID rejected', 'AL272_DUPLICATE_CANDIDATE_IMPLICATION_ID');
$duplicateModelCandidate=$p; $duplicateModelCandidate['candidate_models'][0]['candidate_ids']=['LF-1','LF-1'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$c,$duplicateModelCandidate), 'duplicate model candidate binding rejected', 'AL272_DUPLICATE_MODEL_CANDIDATE_ID');

$duplicateTarget=$c; $duplicateTarget[0]['target_variable_ids']=['TEMP','TEMP','PRESSURE'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicateTarget,$p), 'duplicate candidate target variable rejected', 'AL272_DUPLICATE_REFERENCE_IN_LIST');
$duplicatePathTarget=$c; $duplicatePathTarget[0]['proposed_influence_paths'][]=$duplicatePathTarget[0]['proposed_influence_paths'][0];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicatePathTarget,$p), 'duplicate influence path target rejected', 'AL272_DUPLICATE_CANDIDATE_INFLUENCE_TARGET');

$duplicateTarget=$c; $duplicateTarget[0]['target_variable_ids']=['TEMP','TEMP','PRESSURE'];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicateTarget,$p), 'duplicate candidate target variable rejected', 'AL272_DUPLICATE_REFERENCE_IN_LIST');
$duplicatePathTarget=$c; $duplicatePathTarget[0]['proposed_influence_paths'][]=$duplicatePathTarget[0]['proposed_influence_paths'][0];
al272Rejects(static fn() => $compiler->compile($i,$id,$r,$duplicatePathTarget,$p), 'duplicate influence path target rejected', 'AL272_DUPLICATE_CANDIDATE_INFLUENCE_TARGET');

echo "AL-272 latent candidate comparison preflight harness: 81 assertions authored; NOT RUN.\\n";
