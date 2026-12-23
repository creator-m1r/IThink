<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\EnvironmentManifestBuilder;
use IThink\AgiPhp\ExecutionRecordValidator;
use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\ReplayPlanValidator;
use IThink\AgiPhp\ReproducibilityEvidenceVerifier;
use IThink\AgiPhp\ReproductionComparator;

function al186EvidenceCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 EVIDENCE FAIL: ' . $message);
    }
}

$hash = static fn(string $value): string => hash('sha256', $value);
$inputBytes = "fixed experiment input\n";
$outputBytes = "{\"measurements\":{\"maximum_absolute_output_error\":{\"value\":0.0002,\"unit\":\"dimensionless\"}}}\n";
$logBytes = "completed\n";
$workflowDigest = null;

$builder = new EnvironmentManifestBuilder();
$originalManifest = $builder->capture('ENV-EVIDENCE-ORIGINAL');
$replayManifest = $builder->capture('ENV-EVIDENCE-REPLAY');
$manifestDigest = static fn(array $manifest): string => hash('sha256', ReplayPlanValidator::canonicalJson($manifest));

$workflow = [
    'schema_id' => 'ithink.workflow-definition',
    'schema_version' => '1.0.0',
    'workflow_id' => 'WF-EVIDENCE-001',
    'revision' => '1',
    'definition_sha256' => null,
    'runner' => ['id' => 'runner:php-cli', 'version' => '8.3'],
    'steps' => [[
        'step_id' => 'STEP-001',
        'order' => 1,
        'argv' => ['/usr/bin/php', 'analyze.php'],
        'working_directory' => '/workspace',
        'timeout_seconds' => 60,
        'retry' => ['max_attempts' => 0],
    ]],
    'inputs' => [['artifact_id' => 'ART-INPUT-001']],
    'outputs' => [['artifact_id' => 'ART-OUTPUT-001']],
    'parameters' => ['seed' => 7],
    'network_policy' => ['mode' => 'DISABLED', 'allowlist' => []],
    'side_effects' => [],
    'safety' => ['approval_required' => true],
];
$workflowDigestPayload = $workflow;
unset($workflowDigestPayload['definition_sha256']);
$workflowDigest = hash('sha256', ReplayPlanValidator::canonicalJson($workflowDigestPayload));
$workflow['definition_sha256'] = $workflowDigest;

$events = [];
$previous = ExperimentEventLedger::GENESIS_HASH;
$appendEvent = static function (string $id, int $sequence, string $type, string $at, array $payload) use (&$events, &$previous, $hash): array {
    $event = [
        'format_version' => 1,
        'event_id' => $id,
        'experiment_id' => 'EXP-EVIDENCE-001',
        'sequence' => $sequence,
        'event_type' => $type,
        'occurred_at' => $at,
        'recorded_at' => $at,
        'actor_id' => 'actor:test',
        'reason' => 'deterministic test fixture',
        'payload' => (object) $payload,
        'artifact_refs' => [],
        'previous_event_hash' => $previous,
    ];
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
    $events[] = $event;
    return $event;
};

$event1 = $appendEvent('EV-EXP-REGISTERED', 1, 'EXPERIMENT_REGISTERED', '2026-12-22T10:00:00Z', []);
$event2 = $appendEvent('EV-ORIGINAL-START', 2, 'RUN_STARTED', '2026-12-22T10:01:00Z', ['run_id' => 'RUN-ORIGINAL-001']);
$event3 = $appendEvent('EV-ORIGINAL-COMPLETE', 3, 'RUN_COMPLETED', '2026-12-22T10:02:00Z', ['run_id' => 'RUN-ORIGINAL-001']);

$recordBase = [
    'schema_id' => 'ithink.execution-record',
    'schema_version' => '1.0.0',
    'experiment_id' => 'EXP-EVIDENCE-001',
    'attempt_number' => 1,
    'workflow_id' => 'WF-EVIDENCE-001',
    'workflow_revision' => '1',
    'workflow_sha256' => $workflowDigest,
    'started_at' => '2026-12-22T10:01:00Z',
    'ended_at' => '2026-12-22T10:02:00Z',
    'duration_monotonic_ns' => 1000000000,
    'clock_source' => 'CLOCK_MONOTONIC',
    'clock_uncertainty_ns' => 1000,
    'runner' => ['id' => 'runner:php-cli', 'version' => '8.3'],
    'run_status' => 'SUCCEEDED',
    'termination' => ['reason' => 'COMPLETED', 'exit_code' => 0],
    'inputs' => [[
        'artifact_id' => 'ART-INPUT-001',
        'sha256' => $hash($inputBytes),
        'byte_length' => strlen($inputBytes),
        'role' => 'INPUT_DATA',
    ]],
    'resolved_parameters' => ['seed' => 7],
    'step_records' => [[
        'step_id' => 'STEP-001',
        'order' => 1,
        'status' => 'SUCCEEDED',
        'argv' => ['/usr/bin/php', 'analyze.php'],
        'exit_code' => 0,
        'started_at' => '2026-12-22T10:01:00Z',
        'ended_at' => '2026-12-22T10:01:01Z',
    ]],
    'outputs' => [[
        'artifact_id' => 'ART-OUTPUT-ORIGINAL-001',
        'sha256' => $hash($outputBytes),
        'byte_length' => strlen($outputBytes),
        'role' => 'RESULT_DATA',
    ]],
    'log_artifacts' => [[
        'artifact_id' => 'ART-LOG-001',
        'sha256' => $hash($logBytes),
        'byte_length' => strlen($logBytes),
        'role' => 'STDOUT_LOG',
    ]],
    'resource_observations' => [],
    'warnings' => [],
    'deviations' => [],
    'missing_observations' => [],
    'package_id' => 'PKG-EVIDENCE-001',
];

$originalRecord = $recordBase;
$originalRecord['record_id'] = 'REC-ORIGINAL-001';
$originalRecord['run_id'] = 'RUN-ORIGINAL-001';
$originalRecord['run_role'] = 'ORIGINAL';
$originalRecord['parent_run_id'] = null;
$originalRecord['environment_id'] = 'ENV-EVIDENCE-ORIGINAL';
$originalRecord['environment_manifest_sha256'] = $manifestDigest($originalManifest);
$originalRecord['event_refs'] = [
    ['event_id' => $event2['event_id'], 'event_hash' => $event2['event_hash']],
    ['event_id' => $event3['event_id'], 'event_hash' => $event3['event_hash']],
];
$originalRecord['al182_head_hash'] = $event3['event_hash'];
$originalRecord = ExecutionRecordValidator::seal($originalRecord);

$comparatorProfile = ReproductionComparator::sealProfile([
    'comparator_id' => 'CMP-OUTPUT-SHA',
    'version' => '1.0.0',
    'algorithm' => 'SHA256',
]);
$acceptanceProfile = ReproductionComparator::sealProfile([
    'comparator_id' => 'CMP-ACCEPT-NUMERIC',
    'version' => '1.0.0',
    'algorithm' => 'NUMERIC_TOLERANCE',
    'unit' => 'dimensionless',
    'tolerance' => 0.0,
    'uncertainty_model' => 'NONE',
]);

$plan = [
    'schema_id' => 'ithink.replay-plan',
    'schema_version' => '1.1.0',
    'plan_id' => 'RP-EVIDENCE-001',
    'revision' => 1,
    'experiment_id' => 'EXP-EVIDENCE-001',
    'created_at' => '2026-12-22T10:03:00Z',
    'created_by' => 'actor:test',
    'status' => 'SEALED',
    'target_original_run_id' => 'RUN-ORIGINAL-001',
    'target_original_record_sha256' => $originalRecord['record_sha256'],
    'workflow_id' => 'WF-EVIDENCE-001',
    'workflow_revision' => '1',
    'workflow_sha256' => $workflowDigest,
    'required_inputs' => [[
        'artifact_id' => 'ART-INPUT-001',
        'sha256' => $hash($inputBytes),
        'byte_length' => strlen($inputBytes),
        'role' => 'INPUT_DATA',
    ]],
    'required_matches' => [[
        'criterion_id' => 'MATCH-OUTPUT-001',
        'subject_path' => '/outputs/0',
        'comparator' => 'SHA256',
        'expected_value' => $hash($outputBytes),
        'rationale' => 'The result artifact must be byte-identical.',
    ]],
    'allowed_differences' => [[
        'difference_id' => 'DIFF-RUNTIME',
        'subject_path' => '/duration_monotonic_ns',
        'expected_variation' => ['kind' => 'NON_EQUAL'],
        'reason' => 'Runtime varies across hosts.',
        'scope' => 'Duration only.',
        'handling' => 'Report without waiving output comparison.',
    ]],
    'environment_requirements' => [[
        'dimension' => 'host_identity',
        'required_assessment' => 'UNKNOWN',
        'allow_unknown' => true,
        'rationale' => 'This same-host harness deliberately accepts unknown physical identity and does not claim independent hardware.',
    ]],
    'acceptance_criteria' => [[
        'criterion_id' => 'AC-OUTPUT-001',
        'metric' => 'maximum_absolute_output_error',
        'operator' => 'LTE',
        'threshold' => 0.001,
        'unit' => 'dimensionless',
        'rationale' => 'Predeclared maximum output error bound.',
        'comparator_id' => 'CMP-ACCEPT-NUMERIC',
        'comparator_version' => '1.0.0',
        'comparator_sha256' => $acceptanceProfile['sha256'],
        'uncertainty_model' => 'NONE',
        'measurement_binding' => [
            'original' => ['artifact_id' => 'ART-OUTPUT-ORIGINAL-001', 'json_pointer' => '/measurements/maximum_absolute_output_error'],
            'replay' => ['artifact_id' => 'ART-OUTPUT-REPLAY-001', 'json_pointer' => '/measurements/maximum_absolute_output_error'],
        ],
    ]],
    'nondeterminism' => [[
        'field_path' => '/duration_monotonic_ns',
        'source' => 'host scheduling',
        'method' => 'duration observation',
        'seed_policy' => 'not applicable',
        'comparison_method' => 'report only',
        'rationale' => 'Execution duration is not deterministic.',
    ]],
    'execution_constraints' => [
        'timeout_seconds' => 60,
        'max_attempts' => 1,
        'network_policy' => 'DENY',
        'side_effects_allowed' => false,
        'resource_constraints' => ['max_memory_bytes' => 1048576],
    ],
    'stop_conditions' => ['Stop on any input digest mismatch.'],
    'comparator_profiles' => [$comparatorProfile, $acceptanceProfile],
    'event_refs' => [[
        'event_id' => $event3['event_id'],
        'event_hash' => $event3['event_hash'],
    ]],
    'supersedes' => null,
];
$plan = ReplayPlanValidator::seal($plan);

$event4 = $appendEvent('EV-PLAN-SEALED', 4, 'ACTION_RECORDED', '2026-12-22T10:03:00Z', [
    'evidence_kind' => 'REPLAY_PLAN_SEALED',
    'plan_id' => $plan['plan_id'],
    'plan_sha256' => $plan['plan_sha256'],
]);
$event5 = $appendEvent('EV-REPLAY-START', 5, 'RUN_STARTED', '2026-12-22T10:04:00Z', ['run_id' => 'RUN-REPLAY-001']);
$event6 = $appendEvent('EV-REPLAY-COMPLETE', 6, 'RUN_COMPLETED', '2026-12-22T10:05:00Z', ['run_id' => 'RUN-REPLAY-001']);

$replayRecord = $recordBase;
$replayRecord['record_id'] = 'REC-REPLAY-001';
$replayRecord['run_id'] = 'RUN-REPLAY-001';
$replayRecord['run_role'] = 'REPLAY';
$replayRecord['attempt_number'] = 2;
$replayRecord['parent_run_id'] = 'RUN-ORIGINAL-001';
$replayRecord['outputs'][0]['artifact_id'] = 'ART-OUTPUT-REPLAY-001';
$replayRecord['environment_id'] = 'ENV-EVIDENCE-REPLAY';
$replayRecord['environment_manifest_sha256'] = $manifestDigest($replayManifest);
$replayRecord['started_at'] = '2026-12-22T10:04:00Z';
$replayRecord['ended_at'] = '2026-12-22T10:05:00Z';
$replayRecord['event_refs'] = [
    ['event_id' => $event5['event_id'], 'event_hash' => $event5['event_hash']],
    ['event_id' => $event6['event_id'], 'event_hash' => $event6['event_hash']],
];
$replayRecord['al182_head_hash'] = $event6['event_hash'];
$replayRecord = ExecutionRecordValidator::seal($replayRecord);

$bundle = [
    'original_record' => $originalRecord,
    'replay_record' => $replayRecord,
    'original_manifest' => $originalManifest,
    'replay_manifest' => $replayManifest,
    'workflow' => $workflow,
    'replay_plan' => $plan,
    'al182_events' => $events,
    'al182_head_hash' => $event6['event_hash'],
    'artifact_bytes' => [
        'ART-INPUT-001' => $inputBytes,
        'ART-OUTPUT-ORIGINAL-001' => $outputBytes,
        'ART-OUTPUT-REPLAY-001' => $outputBytes,
        'ART-LOG-001' => $logBytes,
    ],
];

$preparationBundle = [
    'original_record' => $originalRecord,
    'original_manifest' => $originalManifest,
    'workflow' => $workflow,
    'replay_plan' => $plan,
    'al182_events' => array_slice($events, 0, 4),
    'al182_head_hash' => $event4['event_hash'],
    'artifact_bytes' => [
        'ART-INPUT-001' => $inputBytes,
        'ART-OUTPUT-ORIGINAL-001' => $outputBytes,
        'ART-LOG-001' => $logBytes,
    ],
];
$preparation = new \IThink\AgiPhp\IndependentReplayPreparation();
$prepared = $preparation->prepare($preparationBundle);
al186EvidenceCheck(
    $prepared['status'] === 'AL255_REPLAY_REQUEST_READY',
    'AL-255 prepares a sealed portable request from original evidence before replay starts'
);
al186EvidenceCheck(
    $prepared['claims']['workflow_executed'] === false
        && $prepared['claims']['execution_authorized'] === false
        && $prepared['claims']['replay_attempted'] === false,
    'AL-255 readiness never claims execution or authorizes a process'
);
al186EvidenceCheck(
    $preparation->verifyRequest($prepared['request'], $preparationBundle)['status'] === 'AL255_REPLAY_REQUEST_VERIFIED',
    'AL-255 request is independently rebound to exact source records and input bytes'
);
$tamperedPreparation = $preparationBundle;
$tamperedPreparation['artifact_bytes']['ART-INPUT-001'] = 'tampered preparation input';
al186EvidenceCheck(
    $preparation->prepare($tamperedPreparation)['status'] === 'AL255_SOURCE_ARTIFACT_INTEGRITY_MISMATCH',
    'AL-255 refuses a source input whose bytes differ from the sealed plan'
);
$alreadyStartedPreparation = $preparationBundle;
$alreadyStartedPreparation['al182_events'] = $events;
$alreadyStartedPreparation['al182_head_hash'] = $event6['event_hash'];
al186EvidenceCheck(
    $preparation->prepare($alreadyStartedPreparation)['status'] === 'AL255_REPLAY_ALREADY_STARTED',
    'AL-255 refuses to prepare a plan after replay has already started'
);
$reorderedPreparation = $preparationBundle;
$reorderedPreparation['artifact_bytes'] = array_reverse($reorderedPreparation['artifact_bytes'], true);
$reorderedPrepared = $preparation->prepare($reorderedPreparation);
al186EvidenceCheck(
    $reorderedPrepared['status'] === 'AL255_REPLAY_REQUEST_READY'
        && $reorderedPrepared['request_sha256'] === $prepared['request_sha256'],
    'AL-255 request digest is invariant to associative artifact map order'
);
$missingBaselineOutput = $preparationBundle;
unset($missingBaselineOutput['artifact_bytes']['ART-OUTPUT-ORIGINAL-001']);
al186EvidenceCheck(
    $preparation->prepare($missingBaselineOutput)['status'] === 'AL255_SOURCE_ARTIFACT_CLOSURE_MISMATCH',
    'AL-255 requires original output bytes for later independent comparison'
);
$extraPreparationArtifact = $preparationBundle;
$extraPreparationArtifact['artifact_bytes']['UNPLANNED-EXTRA'] = 'extra';
al186EvidenceCheck(
    $preparation->prepare($extraPreparationArtifact)['status'] === 'AL255_SOURCE_ARTIFACT_CLOSURE_MISMATCH',
    'AL-255 rejects artifact bytes outside the exact original-run closure'
);

$tamperedRequest = $prepared['request'];
$tamperedRequest['workflow']['steps'][0]['argv'][0] = '/tmp/other-executable';
al186EvidenceCheck(
    $preparation->verifyRequest($tamperedRequest, $preparationBundle)['status'] === 'AL255_REQUEST_DIGEST_MISMATCH',
    'AL-255 detects post-seal mutation of the portable replay request'
);

$targetManifest = $builder->capture('ENV-AL256-TARGET');
$setObserved = static function (array &$manifest, string $path, mixed $value): void {
    $parts = explode('.', $path);
    $last = array_pop($parts);
    $cursor =& $manifest;
    foreach ($parts as $part) {
        $cursor =& $cursor[$part];
    }
    $cursor[$last] = [
        'value' => $value,
        'status' => 'OBSERVED',
        'source' => 'fixture:al256-target',
        'observed_at' => '2026-12-22T12:00:00Z',
    ];
};
$setObserved($targetManifest, 'runtime.language', 'PHP');
$setObserved($targetManifest, 'runtime.interpreter_version', '8.3.12');
$setObserved($targetManifest, 'runtime.sapi', 'cli');
$setObserved($targetManifest, 'resource_limits.process_memory_limit_bytes', 2097152);
$admissionGate = new \IThink\AgiPhp\ReplayNodeAdmissionGate();
$admission = $admissionGate->assess([
    'request' => $prepared['request'],
    'source_bundle' => $preparationBundle,
    'target_manifest' => $targetManifest,
]);
al186EvidenceCheck(
    $admission['admission_status'] === 'HUMAN_REVIEW_REQUIRED'
        && $admission['compatibility']['status'] === 'COMPATIBLE',
    'AL-256 admits a compatible target only to human review'
);
al186EvidenceCheck(
    $admission['independence_gate'] === 'PASS_WITH_DECLARED_UNKNOWN_POLICY'
        && $admission['independence']['claims']['physical_host_independence_proven'] === false,
    'AL-256 preserves explicitly allowed unknown host identity without claiming physical independence'
);
al186EvidenceCheck(
    $admission['human_approval']['authorization_granted'] === false
        && $admission['claims']['workflow_executed'] === false
        && $admission['approval_request']['execution_authorized'] === false,
    'AL-256 review request never grants authorization or executes workflow'
);
$admissionDigest = $admission['report_sha256'];
$admissionBody = $admission;
unset($admissionBody['report_sha256']);
al186EvidenceCheck(
    hash_equals($admissionDigest, hash('sha256', ReplayPlanValidator::canonicalJson($admissionBody))),
    'AL-256 report self-digest verifies over the complete report body'
);
$repeatedAdmission = $admissionGate->assess([
    'request' => $prepared['request'],
    'source_bundle' => $preparationBundle,
    'target_manifest' => $targetManifest,
]);
al186EvidenceCheck(
    $repeatedAdmission['report_sha256'] === $admission['report_sha256'],
    'AL-256 admission report is deterministic for identical request and target evidence'
);
$incompatibleTarget = $targetManifest;
$setObserved($incompatibleTarget, 'runtime.interpreter_version', '8.4.0');
$incompatibleAdmission = $admissionGate->assess([
    'request' => $prepared['request'],
    'source_bundle' => $preparationBundle,
    'target_manifest' => $incompatibleTarget,
]);
al186EvidenceCheck(
    $incompatibleAdmission['admission_status'] === 'HOLD'
        && $incompatibleAdmission['compatibility']['runner']['status'] === 'INCOMPATIBLE',
    'AL-256 holds a target whose PHP runner major/minor version differs'
);

$unknownResourceTarget = $targetManifest;
$unknownResourceTarget['resource_limits']['process_memory_limit_bytes'] = [
    'value' => null,
    'status' => 'UNKNOWN',
];
$unknownResourceAdmission = $admissionGate->assess([
    'request' => $prepared['request'],
    'source_bundle' => $preparationBundle,
    'target_manifest' => $unknownResourceTarget,
]);
al186EvidenceCheck(
    $unknownResourceAdmission['admission_status'] === 'HOLD'
        && $unknownResourceAdmission['compatibility']['resources']['status'] === 'UNKNOWN',
    'AL-256 holds admission when process memory limit is not observed'
);
$tamperedAdmissionRequest = $prepared['request'];
$tamperedAdmissionRequest['workflow']['runner']['version'] = '8.4';
$tamperedAdmission = $admissionGate->assess([
    'request' => $tamperedAdmissionRequest,
    'source_bundle' => $preparationBundle,
    'target_manifest' => $targetManifest,
]);
al186EvidenceCheck(
    $tamperedAdmission['status'] === 'AL256_ADMISSION_REJECTED'
        && $tamperedAdmission['error'] === 'AL256_SOURCE_REQUEST_NOT_VERIFIED',
    'AL-256 rejects a request whose source-bound workflow was modified'
);

$verifier = new ReproducibilityEvidenceVerifier();
$report = $verifier->verify($bundle);
al186EvidenceCheck($report['status'] === 'REPRODUCIBILITY_EVIDENCE_COMPLETE', 'structurally linked evidence and acceptance criteria are completely evaluated');
al186EvidenceCheck($report['checks']['original_record_valid'] === true, 'original execution record validates');
al186EvidenceCheck($report['checks']['replay_record_valid'] === true, 'replay execution record validates');
al186EvidenceCheck($report['checks']['original_manifest_valid'] === true, 'original environment manifest validates');
al186EvidenceCheck($report['checks']['replay_manifest_valid'] === true, 'replay environment manifest validates');
al186EvidenceCheck($report['checks']['workflow_valid'] === true, 'workflow definition validates');
al186EvidenceCheck($report['checks']['workflow_definition_digest_valid'] === true, 'workflow canonical digest matches the complete frozen definition');
$changedWorkflow = $bundle;
$changedWorkflow['workflow']['steps'][0]['argv'][0] = '/usr/bin/replaced-php';
$changedWorkflowReport = $verifier->verify($changedWorkflow);
al186EvidenceCheck(
    in_array('WORKFLOW_DEFINITION_DIGEST_MISMATCH', array_column($changedWorkflowReport['issues'], 'code'), true),
    'workflow mutation is detected even when its schema remains valid'
);

$missingReplayInput = $bundle;
$missingReplayInput['replay_record']['inputs'] = [];
$missingReplayInput['replay_record'] = ExecutionRecordValidator::seal(array_diff_key($missingReplayInput['replay_record'], ['record_sha256' => true]));
$missingReplayInputReport = $verifier->verify($missingReplayInput);
al186EvidenceCheck(
    in_array('PLAN_REQUIRED_INPUT_NOT_USED_BY_BOTH_RUNS', array_column($missingReplayInputReport['issues'], 'code'), true),
    'a required input omitted from replay record is rejected'
);
$unplannedBytes = "unregistered extra input\n";
$unplannedInput = $bundle;
$unplannedInput['replay_record']['inputs'][] = [
    'artifact_id' => 'ART-UNPLANNED-001',
    'sha256' => $hash($unplannedBytes),
    'byte_length' => strlen($unplannedBytes),
    'role' => 'AUXILIARY_INPUT',
];
$unplannedInput['replay_record'] = ExecutionRecordValidator::seal(array_diff_key($unplannedInput['replay_record'], ['record_sha256' => true]));
$unplannedInput['artifact_bytes']['ART-UNPLANNED-001'] = $unplannedBytes;
$unplannedInputReport = $verifier->verify($unplannedInput);
al186EvidenceCheck(
    in_array('UNPLANNED_INPUT_ARTIFACT', array_column($unplannedInputReport['issues'], 'code'), true),
    'additional replay input not preregistered in the plan is rejected'
);


al186EvidenceCheck($report['checks']['replay_plan_valid'] === true, 'sealed replay plan validates');
al186EvidenceCheck($report['checks']['record_links_valid'] === true, 'run, experiment, workflow and environment references agree');
al186EvidenceCheck($report['checks']['manifest_digests_valid'] === true, 'manifest digests are recalculated and match records');
al186EvidenceCheck($report['checks']['artifact_bytes_verified'] === true, 'all referenced input, output and log bytes match digest and length');
al186EvidenceCheck($report['checks']['al182_history_valid'] === true, 'complete exported AL-182 chain verifies against its head');
al186EvidenceCheck($report['checks']['plan_event_references_valid'] === true, 'plan event references resolve into the exported history');
al186EvidenceCheck($report['checks']['record_event_references_valid'] === true, 'both run event references resolve into the exported history');
al186EvidenceCheck($report['checks']['original_record_head_matches_event_refs'] === true, 'original record head hash matches its terminal referenced AL-182 event');
al186EvidenceCheck($report['checks']['replay_record_head_matches_event_refs'] === true, 'replay record head hash matches its terminal referenced AL-182 event');
al186EvidenceCheck($report['checks']['environment_requirements_satisfied'] === true, 'declared explicit allowance for unknown host identity is evaluated');
al186EvidenceCheck($report['environment_independence']['requirements']['items'][0]['status'] === 'EXPLICITLY_ALLOWED_UNKNOWN', 'unknown host identity is accepted only through an explicit preregistered allowance');
al186EvidenceCheck($report['environment_independence']['claims']['physical_host_independence_proven'] === false, 'explicitly allowed unknown host identity never proves physical independence');


al186EvidenceCheck($report['checks']['plan_created_after_original'] === true, 'plan registration occurs after original completion');
al186EvidenceCheck($report['checks']['plan_preregistered_before_replay'] === true, 'plan registration occurs before replay start');
al186EvidenceCheck($report['required_match_comparisons']['status'] === 'ALL_MATCHED', 'required output bytes compare successfully');
al186EvidenceCheck($report['acceptance_criteria']['status'] === 'ALL_PASSED', 'acceptance criteria are evaluated against the pinned output measurement');
al186EvidenceCheck($report['claims']['reproduction_established'] === true, 'bounded reproduction claim is made only after all declared acceptance criteria pass');
al186EvidenceCheck($report['claims']['event_exporter_authenticated'] === false, 'valid chain does not authenticate its exporter');

$badBytes = $bundle;
$badBytes['artifact_bytes']['ART-OUTPUT-REPLAY-001'] = 'tampered output';
$badBytesReport = $verifier->verify($badBytes);
al186EvidenceCheck($badBytesReport['checks']['artifact_bytes_verified'] === false, 'tampered output bytes are detected');
al186EvidenceCheck(
    in_array('ARTIFACT_BYTE_INTEGRITY_MISMATCH', array_column($badBytesReport['issues'], 'code'), true),
    'tampered artifact produces a specific integrity issue'
);

$badHead = $bundle;
$badHead['al182_head_hash'] = str_repeat('f', 64);
$badHeadReport = $verifier->verify($badHead);
al186EvidenceCheck($badHeadReport['checks']['al182_history_valid'] === false, 'wrong AL-182 checkpoint invalidates the exported chain');
$badRecordHead = $bundle;
$badRecordHead['replay_record']['al182_head_hash'] = str_repeat('a', 64);
$badRecordHead['replay_record'] = ExecutionRecordValidator::seal(array_diff_key($badRecordHead['replay_record'], ['record_sha256' => true]));
$badRecordHeadReport = $verifier->verify($badRecordHead);
al186EvidenceCheck($badRecordHeadReport['checks']['replay_record_head_matches_event_refs'] === false, 'record head hash must match the terminal event referenced by that run');


$latePlanEvents = $bundle;
foreach ($latePlanEvents['al182_events'] as &$event) {
    if ($event['event_id'] === 'EV-PLAN-SEALED') {
        $event['occurred_at'] = '2026-12-22T10:04:30Z';
        unset($event['event_hash']);
        $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    }
}
unset($event);
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($latePlanEvents['al182_events'] as &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$latePlanEvents['al182_head_hash'] = $previous;
$latePlanEventsReport = $verifier->verify($latePlanEvents);
al186EvidenceCheck($latePlanEventsReport['checks']['plan_preregistered_before_replay'] === false, 'plan registered after replay start is not preregistered');
al186EvidenceCheck(
    in_array('PLAN_NOT_PREREGISTERED_BEFORE_REPLAY', array_column($latePlanEventsReport['issues'], 'code'), true),
    'late plan registration produces a chronology issue'
);

$missingBundle = $verifier->verify(['original_record' => $originalRecord]);
al186EvidenceCheck($missingBundle['status'] === 'REPRODUCIBILITY_EVIDENCE_INCOMPLETE', 'missing evidence components produce an explicit incomplete report');
al186EvidenceCheck($missingBundle['claims']['reproduction_established'] === false, 'incomplete bundle cannot establish reproduction');

echo "AL-186/AL-255/AL-256 reproducibility, preparation and admission harness: 53 assertions authored.\n";
