<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ReplayPlanValidator;
use IThink\AgiPhp\ReproductionComparator;

function al186ReplayCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 REPLAY FAIL: ' . $message);
    }
}

$hash = static fn(string $value): string => hash('sha256', $value);
$comparatorProfile = ReproductionComparator::sealProfile([
    'comparator_id' => 'CMP-NUMERIC',
    'version' => '1.0.0',
    'algorithm' => 'NUMERIC_TOLERANCE',
    'unit' => 'dimensionless',
    'tolerance' => 0.001,
    'uncertainty_model' => 'NONE',
]);
$plan = [
    'schema_id' => 'ithink.replay-plan',
    'schema_version' => '1.1.0',
    'plan_id' => 'RP-186-001',
    'revision' => 1,
    'experiment_id' => 'EXP-186-001',
    'created_at' => '2026-12-22T11:00:00Z',
    'created_by' => 'researcher:test',
    'status' => 'SEALED',
    'target_original_run_id' => 'RUN-ORIGINAL-001',
    'target_original_record_sha256' => $hash('original execution record'),
    'workflow_id' => 'WF-186-001',
    'workflow_revision' => '1',
    'workflow_sha256' => $hash('workflow definition'),
    'required_inputs' => [[
        'artifact_id' => 'ART-INPUT-001',
        'sha256' => $hash("immutable input\n"),
        'byte_length' => 16,
        'role' => 'INPUT_DATA',
    ]],
    'required_matches' => [[
        'criterion_id' => 'MATCH-OUTPUT-SHA',
        'subject_path' => '/outputs/result/sha256',
        'comparator' => 'SHA256',
        'expected_value' => $hash('expected result'),
        'rationale' => 'This deterministic artifact must remain byte-identical.',
    ]],
    'allowed_differences' => [[
        'difference_id' => 'DIFF-EXECUTION-TIME',
        'subject_path' => '/metrics/elapsed_ns',
        'expected_variation' => ['kind' => 'NON_EQUAL', 'maximum_relative_delta' => 0.15],
        'reason' => 'Wall-clock performance varies across independent hosts.',
        'scope' => 'Elapsed execution time only; output values are not covered.',
        'handling' => 'Report the measured delta and do not use it to waive output criteria.',
    ]],
    'environment_requirements' => [[
        'dimension' => 'host_identity',
        'required_assessment' => 'INDEPENDENT',
        'rationale' => 'The replay must execute on a separately administered host.',
    ], [
        'dimension' => 'workflow_implementation',
        'required_assessment' => 'SHARED',
        'rationale' => 'The exact same immutable workflow revision is intentionally reused.',
    ]],
    'acceptance_criteria' => [[
        'criterion_id' => 'AC-OUTPUT-ERROR',
        'metric' => 'maximum_absolute_output_error',
        'operator' => 'LTE',
        'threshold' => 0.001,
        'unit' => 'dimensionless',
        'rationale' => 'Predeclared tolerance from the measurement protocol.',
        'comparator_id' => 'CMP-NUMERIC',
        'comparator_version' => '1.0.0',
        'comparator_sha256' => $comparatorProfile['sha256'],
        'uncertainty_model' => 'NONE',
        'measurement_binding' => [
            'original' => ['artifact_id' => 'ART-OUTPUT-ORIGINAL-001', 'json_pointer' => '/measurements/maximum_absolute_output_error'],
            'replay' => ['artifact_id' => 'ART-OUTPUT-REPLAY-001', 'json_pointer' => '/measurements/maximum_absolute_output_error'],
        ],
    ]],
    'nondeterminism' => [[
        'field_path' => '/metrics/elapsed_ns',
        'source' => 'host scheduling and hardware performance variation',
        'method' => 'performance measurement',
        'seed_policy' => 'not applicable; non-stochastic field',
        'comparison_method' => 'relative delta with declared upper bound',
        'rationale' => 'Execution time is not a deterministic output.',
    ]],
    'execution_constraints' => [
        'timeout_seconds' => 600,
        'max_attempts' => 1,
        'network_policy' => 'DENY',
        'side_effects_allowed' => false,
        'resource_constraints' => ['max_memory_bytes' => 1073741824],
    ],
    'stop_conditions' => [
        'Stop if any required input digest differs.',
        'Stop if an unapproved external side effect is detected.',
        'Stop if the runner reports an integrity failure.',
    ],
    'comparator_profiles' => [$comparatorProfile],
    'event_refs' => [[
        'event_id' => 'EV-PLAN-REGISTERED',
        'event_hash' => $hash('event plan registered'),
    ]],
    'supersedes' => null,
];

$validator = new ReplayPlanValidator();
$sealed = ReplayPlanValidator::seal($plan);
$valid = $validator->validate($sealed);
al186ReplayCheck($valid['status'] === 'AL186_REPLAY_PLAN_VALID', 'sealed replay plan is structurally valid');
al186ReplayCheck($valid['issue_count'] === 0, 'valid plan has no issues');
al186ReplayCheck($valid['claims']['plan_digest_verified'] === true, 'canonical plan digest is verified');
al186ReplayCheck($valid['claims']['plan_temporal_preregistration_verified'] === false, 'self-digest does not prove preregistration time');
al186ReplayCheck($valid['claims']['author_authenticated'] === false, 'plan identity does not authenticate author');
al186ReplayCheck($valid['claims']['reproduction_established'] === false, 'a plan does not establish a future reproduction');
$sameArtifactBinding = $sealed;
$sameArtifactBinding['acceptance_criteria'][0]['measurement_binding']['replay']['artifact_id'] = 'ART-OUTPUT-ORIGINAL-001';
$sameArtifactBinding = ReplayPlanValidator::seal($sameArtifactBinding);
al186ReplayCheck(
    in_array('MEASUREMENT_ARTIFACT_IDS_MUST_BE_DISTINCT', array_column($validator->validate($sameArtifactBinding)['issues'], 'code'), true),
    'original and replay measurements cannot alias one artifact instance'
);

$missingMeasurementBinding = $sealed;
unset($missingMeasurementBinding['acceptance_criteria'][0]['measurement_binding']);
$missingMeasurementBinding = ReplayPlanValidator::seal($missingMeasurementBinding);
al186ReplayCheck(
    in_array('MEASUREMENT_BINDING_INVALID', array_column($validator->validate($missingMeasurementBinding)['issues'], 'code'), true),
    'acceptance criterion cannot rely on an unbound metric label'
);
$invalidMeasurementPointer = $sealed;
$invalidMeasurementPointer['acceptance_criteria'][0]['measurement_binding']['replay']['json_pointer'] = 'metrics/value';
$invalidMeasurementPointer = ReplayPlanValidator::seal($invalidMeasurementPointer);
al186ReplayCheck(
    in_array('MEASUREMENT_JSON_POINTER_INVALID', array_column($validator->validate($invalidMeasurementPointer)['issues'], 'code'), true),
    'measurement binding requires a valid absolute JSON Pointer'
);


$tampered = $sealed;
$tampered['acceptance_criteria'][0]['threshold'] = 0.5;
al186ReplayCheck(
    in_array('PLAN_DIGEST_MISMATCH', array_column($validator->validate($tampered)['issues'], 'code'), true),
    'post-seal acceptance threshold mutation is detected'
);

$badDigest = $sealed;
$badDigest['plan_sha256'] = str_repeat('f', 64);
al186ReplayCheck(
    in_array('PLAN_DIGEST_MISMATCH', array_column($validator->validate($badDigest)['issues'], 'code'), true),
    'incorrect plan digest is rejected'
);
$invalidUtf8 = $sealed;
$invalidUtf8['created_by'] = "\\xB1";
al186ReplayCheck(
    in_array('PLAN_CANONICALIZATION_FAILED', array_column($validator->validate($invalidUtf8)['issues'], 'code'), true),
    'invalid UTF-8 cannot crash canonical digest validation'
);


$draft = $plan;
$draft['status'] = 'DRAFT';
al186ReplayCheck(
    in_array('PLAN_MUST_BE_SEALED', array_column($validator->validate(ReplayPlanValidator::seal($draft))['issues'], 'code'), true),
    'draft plan cannot be used as a preregistered plan'
);
al186ReplayCheck(
    $validator->validate(ReplayPlanValidator::seal($draft))['claims']['plan_digest_verified'] === true,
    'a correctly sealed but semantically invalid draft still has an independently valid digest'
);


$badRevision = $plan;
$badRevision['revision'] = 0;
al186ReplayCheck(
    in_array('REVISION_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badRevision))['issues'], 'code'), true),
    'revision must be a positive integer'
);

$firstWithParent = $plan;
$firstWithParent['supersedes'] = ['plan_id' => 'RP-186-001', 'revision' => 0, 'plan_sha256' => $hash('old')];
al186ReplayCheck(
    in_array('FIRST_REVISION_CANNOT_SUPERSEDE', array_column($validator->validate(ReplayPlanValidator::seal($firstWithParent))['issues'], 'code'), true),
    'first revision cannot supersede a prior revision'
);

$secondRevision = $plan;
$secondRevision['revision'] = 2;
$secondRevision['supersedes'] = [
    'plan_id' => 'RP-186-001',
    'revision' => 1,
    'plan_sha256' => $sealed['plan_sha256'],
];
al186ReplayCheck(
    $validator->validate(ReplayPlanValidator::seal($secondRevision))['status'] === 'AL186_REPLAY_PLAN_VALID',
    'new revision explicitly links to the previous immutable plan digest'
);

$badSupersedes = $secondRevision;
$badSupersedes['supersedes']['revision'] = 3;
al186ReplayCheck(
    in_array('SUPERSEDES_REFERENCE_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badSupersedes))['issues'], 'code'), true),
    'revision cannot point to a non-preceding revision'
);

$badOriginalDigest = $plan;
$badOriginalDigest['target_original_record_sha256'] = 'not-a-digest';
al186ReplayCheck(
    in_array('ORIGINAL_RECORD_DIGEST_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badOriginalDigest))['issues'], 'code'), true),
    'target original execution record must be pinned by SHA-256'
);

$emptyInputs = $plan;
$emptyInputs['required_inputs'] = [];
al186ReplayCheck(
    in_array('REQUIRED_INPUTS_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($emptyInputs))['issues'], 'code'), true),
    'required inputs cannot be silently omitted'
);

$badInputDigest = $plan;
$badInputDigest['required_inputs'][0]['sha256'] = 'invalid';
al186ReplayCheck(
    in_array('INPUT_ARTIFACT_DIGEST_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badInputDigest))['issues'], 'code'), true),
    'input artifact digest must be valid'
);

$emptyMatches = $plan;
$emptyMatches['required_matches'] = [];
al186ReplayCheck(
    in_array('REQUIRED_MATCHES_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($emptyMatches))['issues'], 'code'), true),
    'plan must declare at least one required comparison'
);

$badPointer = $plan;
$badPointer['required_matches'][0]['subject_path'] = '/outputs/~2name';
al186ReplayCheck(
    in_array('SUBJECT_PATH_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badPointer))['issues'], 'code'), true),
    'JSON Pointer escape syntax is validated'
);

$badExpectedDigest = $plan;
$badExpectedDigest['required_matches'][0]['expected_value'] = 'not-a-digest';
al186ReplayCheck(
    in_array('MATCH_EXPECTED_DIGEST_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badExpectedDigest))['issues'], 'code'), true),
    'SHA256 comparison requires an expected digest'
);

$missingMatchRationale = $plan;
$missingMatchRationale['required_matches'][0]['rationale'] = '';
al186ReplayCheck(
    in_array('MATCH_RATIONALE_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($missingMatchRationale))['issues'], 'code'), true),
    'every required match must explain its scientific or operational rationale'
);

$badAllowedDifference = $plan;
$badAllowedDifference['allowed_differences'][0]['handling'] = '';
al186ReplayCheck(
    in_array('ALLOWED_DIFFERENCE_EXPLANATION_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($badAllowedDifference))['issues'], 'code'), true),
    'every allowed difference must state how it is handled'
);

$badEnvironmentRequirement = $plan;
$badEnvironmentRequirement['environment_requirements'][0]['required_assessment'] = 'UNKNOWN';
al186ReplayCheck(
    in_array('UNKNOWN_ENVIRONMENT_REQUIRES_EXPLICIT_ALLOWANCE', array_column($validator->validate(ReplayPlanValidator::seal($badEnvironmentRequirement))['issues'], 'code'), true),
    'unknown required environment dimensions need explicit allowance'
);

$badAcceptance = $plan;
$badAcceptance['acceptance_criteria'][0]['operator'] = 'ABS_DIFF_LTE';
$badAcceptance['acceptance_criteria'][0]['threshold'] = -0.01;
al186ReplayCheck(
    in_array('NUMERIC_THRESHOLD_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($badAcceptance))['issues'], 'code'), true),
    'numeric tolerance cannot be negative'
);

$missingUncertainty = $plan;
$missingUncertainty['acceptance_criteria'][0]['uncertainty_model'] = '';
al186ReplayCheck(
    in_array('UNCERTAINTY_MODEL_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($missingUncertainty))['issues'], 'code'), true),
    'acceptance criterion must state uncertainty model'
);

$missingComparator = $plan;
$missingComparator['acceptance_criteria'][0]['comparator_sha256'] = 'invalid';
al186ReplayCheck(
    in_array('COMPARATOR_DIGEST_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($missingComparator))['issues'], 'code'), true),
    'acceptance criterion pins exact comparator implementation'
);

$emptyNondeterminism = $plan;
$emptyNondeterminism['nondeterminism'] = [];
al186ReplayCheck(
    $validator->validate(ReplayPlanValidator::seal($emptyNondeterminism))['status'] === 'AL186_REPLAY_PLAN_VALID',
    'deterministic plan explicitly represents no declared nondeterministic fields'
);

$badNondeterminism = $plan;
$badNondeterminism['nondeterminism'][0]['seed_policy'] = '';
al186ReplayCheck(
    in_array('NONDETERMINISM_METADATA_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($badNondeterminism))['issues'], 'code'), true),
    'nondeterminism declaration requires seed and comparison policies'
);

$badTimeout = $plan;
$badTimeout['execution_constraints']['timeout_seconds'] = 0;
al186ReplayCheck(
    in_array('TIMEOUT_SECONDS_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($badTimeout))['issues'], 'code'), true),
    'execution timeout must be positive'
);

$unsafeNetwork = $plan;
$unsafeNetwork['execution_constraints']['network_policy'] = 'OPEN';
al186ReplayCheck(
    in_array('NETWORK_POLICY_INVALID', array_column($validator->validate(ReplayPlanValidator::seal($unsafeNetwork))['issues'], 'code'), true),
    'network policy must use an explicit enumerated mode'
);

$missingStop = $plan;
$missingStop['stop_conditions'] = [];
al186ReplayCheck(
    in_array('STOP_CONDITIONS_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($missingStop))['issues'], 'code'), true),
    'replay plan must define stop conditions'
);

$missingComparatorProfile = $plan;
$missingComparatorProfile['comparator_profiles'] = [];
al186ReplayCheck(
    in_array('COMPARATOR_PROFILES_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($missingComparatorProfile))['issues'], 'code'), true),
    'comparator implementations must be pinned before replay'
);

$duplicateEvent = $plan;
$duplicateEvent['event_refs'][] = $duplicateEvent['event_refs'][0];
al186ReplayCheck(
    in_array('EVENT_REF_DUPLICATE', array_column($validator->validate(ReplayPlanValidator::seal($duplicateEvent))['issues'], 'code'), true),
    'duplicate preregistration event references are rejected'
);

$missingEvent = $plan;
$missingEvent['event_refs'] = [];
al186ReplayCheck(
    in_array('EVENT_REFS_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($missingEvent))['issues'], 'code'), true),
    'plan must link to its AL-182 preregistration event'
);
$unregisteredComparator = $plan;
$unregisteredComparator['acceptance_criteria'][0]['comparator_id'] = 'CMP-OTHER';
al186ReplayCheck(
    in_array('ACCEPTANCE_COMPARATOR_PROFILE_NOT_PINNED', array_column($validator->validate(ReplayPlanValidator::seal($unregisteredComparator))['issues'], 'code'), true),
    'acceptance criteria must reference the exact registered comparator profile'
);
$badProfileDigest = $plan;
$badProfileDigest['comparator_profiles'][0]['sha256'] = str_repeat('f', 64);
al186ReplayCheck(
    in_array('COMPARATOR_PROFILE_DIGEST_MISMATCH', array_column($validator->validate(ReplayPlanValidator::seal($badProfileDigest))['issues'], 'code'), true),
    'comparator profile digest must authenticate its complete canonical configuration'
);

$missingProfileAlgorithm = $plan;
unset($missingProfileAlgorithm['comparator_profiles'][0]['algorithm']);
$missingProfileAlgorithm['comparator_profiles'][0] = ReproductionComparator::sealProfile($missingProfileAlgorithm['comparator_profiles'][0]);
al186ReplayCheck(
    in_array('COMPARATOR_ALGORITHM_UNSUPPORTED', array_column($validator->validate(ReplayPlanValidator::seal($missingProfileAlgorithm))['issues'], 'code'), true),
    'comparator profile must declare an implemented algorithm'
);


$overlappingPath = $plan;
$overlappingPath['allowed_differences'][0]['subject_path'] = '/outputs/result/sha256';
al186ReplayCheck(
    in_array('PATH_CANNOT_BE_REQUIRED_AND_ALLOWED_DIFFERENCE', array_column($validator->validate(ReplayPlanValidator::seal($overlappingPath))['issues'], 'code'), true),
    'one field cannot be both required-identical and an allowed difference'
);

$unapprovedNondeterminism = $plan;
$unapprovedNondeterminism['nondeterminism'][0]['field_path'] = '/random/unregistered';
al186ReplayCheck(
    in_array('NONDETERMINISM_MUST_HAVE_ALLOWED_DIFFERENCE', array_column($validator->validate(ReplayPlanValidator::seal($unapprovedNondeterminism))['issues'], 'code'), true),
    'nondeterministic field must be explicitly covered by an allowed-difference rule'
);

$badThresholdType = $plan;
$badThresholdType['acceptance_criteria'][0]['operator'] = 'LTE';
$badThresholdType['acceptance_criteria'][0]['threshold'] = ['value' => 1];
al186ReplayCheck(
    in_array('NUMERIC_THRESHOLD_REQUIRED', array_column($validator->validate(ReplayPlanValidator::seal($badThresholdType))['issues'], 'code'), true),
    'numeric operators reject structured nonnumeric thresholds'
);
$validSetCriterion = $plan;
$validSetCriterion['acceptance_criteria'][0]['operator'] = 'IN_SET';
$validSetCriterion['acceptance_criteria'][0]['threshold'] = [0, 1];
$validSetCriterion['comparator_profiles'][0]['tolerance'] = 0.0;
$validSetCriterion['comparator_profiles'][0] = ReproductionComparator::sealProfile(array_diff_key($validSetCriterion['comparator_profiles'][0], ['sha256' => true]));
$validSetCriterion['acceptance_criteria'][0]['comparator_sha256'] = $validSetCriterion['comparator_profiles'][0]['sha256'];
al186ReplayCheck(
    $validator->validate(ReplayPlanValidator::seal($validSetCriterion))['status'] === 'AL186_REPLAY_PLAN_VALID',
    'IN_SET acceptance criterion accepts a nonempty explicit numeric allowed-value list'
);
$signedLowerBound = $plan;
$signedLowerBound['acceptance_criteria'][0]['operator'] = 'GTE';
$signedLowerBound['acceptance_criteria'][0]['threshold'] = -1;
$signedLowerBound['comparator_profiles'][0]['tolerance'] = 0.0;
$signedLowerBound['comparator_profiles'][0] = ReproductionComparator::sealProfile(array_diff_key($signedLowerBound['comparator_profiles'][0], ['sha256' => true]));
$signedLowerBound['acceptance_criteria'][0]['comparator_sha256'] = $signedLowerBound['comparator_profiles'][0]['sha256'];
al186ReplayCheck(
    $validator->validate(ReplayPlanValidator::seal($signedLowerBound))['status'] === 'AL186_REPLAY_PLAN_VALID',
    'LTE/GTE accept finite signed thresholds while difference tolerances remain non-negative'
);


$emptySetCriterion = $validSetCriterion;
$emptySetCriterion['acceptance_criteria'][0]['threshold'] = [];
al186ReplayCheck(
    in_array('IN_SET_REQUIRES_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($emptySetCriterion))['issues'], 'code'), true),
    'IN_SET acceptance criterion cannot use an empty allowed-value list'
);
$malformedProfiles = $plan;
$malformedProfiles['comparator_profiles'] = 'not-an-array';
al186ReplayCheck(
    in_array('COMPARATOR_PROFILES_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ReplayPlanValidator::seal($malformedProfiles))['issues'], 'code'), true),
    'malformed comparator profile container is rejected safely'
);




echo "AL-186 replay plan harness: 48 assertions authored.\n";
