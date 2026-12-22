<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExecutionRecordValidator;

function al186ExecutionCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 EXECUTION FAIL: ' . $message);
    }
}

$inputBytes = "immutable input\n";
$outputBytes = "computed output\n";
$logBytes = "run completed\n";
$record = [
    'schema_id' => 'ithink.execution-record',
    'schema_version' => '1.0.0',
    'record_id' => 'EXEC-REC-001',
    'run_id' => 'RUN-ORIGINAL-001',
    'experiment_id' => 'EXP-186-001',
    'attempt_number' => 1,
    'run_role' => 'ORIGINAL',
    'parent_run_id' => null,
    'workflow_id' => 'WF-186-001',
    'workflow_revision' => '1',
    'workflow_sha256' => hash('sha256', 'workflow definition'),
    'environment_id' => 'ENV-186-001',
    'environment_manifest_sha256' => hash('sha256', 'environment manifest'),
    'started_at' => '2026-12-22T10:00:00.000Z',
    'ended_at' => '2026-12-22T10:00:03.500Z',
    'duration_monotonic_ns' => 3500000000,
    'clock_source' => 'CLOCK_MONOTONIC',
    'clock_uncertainty_ns' => 1000000,
    'runner' => ['id' => 'runner:test-php', 'version' => '8.3.0'],
    'run_status' => 'SUCCEEDED',
    'termination' => ['reason' => 'COMPLETED', 'exit_code' => 0],
    'inputs' => [[
        'artifact_id' => 'ART-INPUT-001',
        'sha256' => hash('sha256', $inputBytes),
        'sha512' => hash('sha512', $inputBytes),
        'byte_length' => strlen($inputBytes),
        'role' => 'INPUT_DATA',
    ]],
    'resolved_parameters' => ['seed' => 42, 'mode' => 'deterministic'],
    'step_records' => [[
        'step_id' => 'STEP-001',
        'order' => 1,
        'status' => 'SUCCEEDED',
        'argv' => ['/usr/bin/php', 'analyze.php', '--input', 'input.dat'],
        'exit_code' => 0,
        'started_at' => '2026-12-22T10:00:00.100Z',
        'ended_at' => '2026-12-22T10:00:03.400Z',
    ]],
    'outputs' => [[
        'artifact_id' => 'ART-OUTPUT-001',
        'sha256' => hash('sha256', $outputBytes),
        'byte_length' => strlen($outputBytes),
        'role' => 'RESULT_DATA',
    ]],
    'log_artifacts' => [[
        'artifact_id' => 'ART-LOG-001',
        'sha256' => hash('sha256', $logBytes),
        'byte_length' => strlen($logBytes),
        'role' => 'STDOUT_LOG',
    ]],
    'resource_observations' => [
        'peak_memory_bytes' => ['value' => 1048576, 'unit' => 'byte', 'status' => 'OBSERVED'],
        'cpu_time_ns' => ['value' => 1200000000, 'unit' => 'nanosecond', 'status' => 'OBSERVED'],
    ],
    'warnings' => [],
    'deviations' => [],
    'missing_observations' => [],
    'event_refs' => [[
        'event_id' => 'EV-186-START',
        'event_hash' => hash('sha256', 'event-start'),
    ], [
        'event_id' => 'EV-186-COMPLETE',
        'event_hash' => hash('sha256', 'event-complete'),
    ]],
    'al182_head_hash' => hash('sha256', 'al182-head'),
    'package_id' => 'EXP-186-001-v1',
];

$validator = new ExecutionRecordValidator();
$sealed = ExecutionRecordValidator::seal($record);
$valid = $validator->validate($sealed);
al186ExecutionCheck($valid['status'] === 'AL186_EXECUTION_RECORD_VALID', 'sealed original execution record is valid');
al186ExecutionCheck($valid['issue_count'] === 0, 'valid record has no structural issues');
al186ExecutionCheck($valid['claims']['execution_authenticity_verified'] === false, 'record digest does not authenticate execution');
al186ExecutionCheck($valid['claims']['artifact_bytes_verified'] === false, 'artifact references do not verify external bytes');
al186ExecutionCheck($valid['claims']['reproduction_established'] === false, 'one original run does not establish reproduction');
al186ExecutionCheck($valid['claims']['scientific_validity_verified'] === false, 'execution record does not establish scientific validity');
$emptyEvents = $record;
$emptyEvents['event_refs'] = [];
al186ExecutionCheck(
    in_array('EVENT_REFERENCES_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ExecutionRecordValidator::seal($emptyEvents))['issues'], 'code'), true),
    'execution record must link to AL-182 events'
);

$emptySteps = $record;
$emptySteps['step_records'] = [];
al186ExecutionCheck(
    in_array('STEP_RECORDS_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate(ExecutionRecordValidator::seal($emptySteps))['issues'], 'code'), true),
    'execution record must preserve the workflow step history'
);

$successfulRunWithFailure = $record;
$successfulRunWithFailure['step_records'][0]['status'] = 'FAILED';
al186ExecutionCheck(
    in_array('SUCCESS_RUN_CONTAINS_FAILED_STEP', array_column($validator->validate(ExecutionRecordValidator::seal($successfulRunWithFailure))['issues'], 'code'), true),
    'successful run cannot contain a failed or timed-out step'
);


$tampered = $sealed;
$tampered['resolved_parameters']['seed'] = 99;
$tamperedResult = $validator->validate($tampered);
al186ExecutionCheck(
    in_array('RECORD_DIGEST_MISMATCH', array_column($tamperedResult['issues'], 'code'), true),
    'mutation after sealing is detected'
);

$badDigest = $sealed;
$badDigest['record_sha256'] = str_repeat('f', 64);
al186ExecutionCheck(
    in_array('RECORD_DIGEST_MISMATCH', array_column($validator->validate($badDigest)['issues'], 'code'), true),
    'incorrect record digest is rejected'
);

$badAttempt = $record;
$badAttempt['attempt_number'] = 0;
al186ExecutionCheck(
    in_array('ATTEMPT_NUMBER_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badAttempt))['issues'], 'code'), true),
    'attempt number must be positive'
);

$originalParent = $record;
$originalParent['parent_run_id'] = 'RUN-OLDER';
al186ExecutionCheck(
    in_array('ORIGINAL_PARENT_MUST_BE_NULL', array_column($validator->validate(ExecutionRecordValidator::seal($originalParent))['issues'], 'code'), true),
    'original run cannot claim a parent run'
);

$replay = $record;
$replay['record_id'] = 'EXEC-REC-REPLAY-001';
$replay['run_id'] = 'RUN-REPLAY-001';
$replay['run_role'] = 'REPLAY';
$replay['attempt_number'] = 2;
$replay['parent_run_id'] = 'RUN-ORIGINAL-001';
al186ExecutionCheck(
    $validator->validate(ExecutionRecordValidator::seal($replay))['status'] === 'AL186_EXECUTION_RECORD_VALID',
    'replay run remains a separate record linked to its original'
);

$replayWithoutParent = $replay;
$replayWithoutParent['parent_run_id'] = null;
al186ExecutionCheck(
    in_array('REPLAY_PARENT_REQUIRED', array_column($validator->validate(ExecutionRecordValidator::seal($replayWithoutParent))['issues'], 'code'), true),
    'replay requires an explicit parent run'
);

$selfParent = $replay;
$selfParent['parent_run_id'] = 'RUN-REPLAY-001';
al186ExecutionCheck(
    in_array('RUN_CANNOT_BE_OWN_PARENT', array_column($validator->validate(ExecutionRecordValidator::seal($selfParent))['issues'], 'code'), true),
    'run cannot reference itself as parent'
);

$badWorkflowDigest = $record;
$badWorkflowDigest['workflow_sha256'] = 'not-a-digest';
al186ExecutionCheck(
    in_array('DIGEST_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badWorkflowDigest))['issues'], 'code'), true),
    'workflow digest must be SHA-256'
);

$badTime = $record;
$badTime['ended_at'] = '2026-12-22T09:59:59Z';
al186ExecutionCheck(
    in_array('END_BEFORE_START', array_column($validator->validate(ExecutionRecordValidator::seal($badTime))['issues'], 'code'), true),
    'end timestamp cannot precede start timestamp'
);
$invalidCalendarDate = $record;
$invalidCalendarDate['started_at'] = '2026-02-31T10:00:00Z';
al186ExecutionCheck(
    in_array('START_TIMESTAMP_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($invalidCalendarDate))['issues'], 'code'), true),
    'calendar-invalid timestamp is rejected rather than normalized'
);

$badStepTime = $record;
$badStepTime['step_records'][0]['started_at'] = '2026-12-22T10:00:03Z';
$badStepTime['step_records'][0]['ended_at'] = '2026-12-22T10:00:02Z';
al186ExecutionCheck(
    in_array('STEP_END_BEFORE_START', array_column($validator->validate(ExecutionRecordValidator::seal($badStepTime))['issues'], 'code'), true),
    'step end timestamp cannot precede step start timestamp'
);


$badDuration = $record;
$badDuration['duration_monotonic_ns'] = -1;
al186ExecutionCheck(
    in_array('MONOTONIC_DURATION_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badDuration))['issues'], 'code'), true),
    'monotonic duration cannot be negative'
);

$badSuccess = $record;
$badSuccess['termination']['exit_code'] = 2;
al186ExecutionCheck(
    in_array('COMPLETED_REQUIRES_ZERO_EXIT_CODE', array_column($validator->validate(ExecutionRecordValidator::seal($badSuccess))['issues'], 'code'), true),
    'completed process requires zero exit code'
);

$badSignal = $record;
$badSignal['termination'] = ['reason' => 'SIGNAL', 'exit_code' => 143];
al186ExecutionCheck(
    in_array('SIGNAL_NUMBER_REQUIRED', array_column($validator->validate(ExecutionRecordValidator::seal($badSignal))['issues'], 'code'), true),
    'signal termination requires a signal number'
);

$badStatus = $record;
$badStatus['run_status'] = 'ABORTED';
al186ExecutionCheck(
    in_array('ABORTED_STATUS_TERMINATION_MISMATCH', array_column($validator->validate(ExecutionRecordValidator::seal($badStatus))['issues'], 'code'), true),
    'aborted run status must agree with termination reason'
);

$duplicateArtifact = $record;
$duplicateArtifact['inputs'][] = $duplicateArtifact['inputs'][0];
al186ExecutionCheck(
    in_array('ARTIFACT_ID_DUPLICATE', array_column($validator->validate(ExecutionRecordValidator::seal($duplicateArtifact))['issues'], 'code'), true),
    'duplicate artifact IDs within one role are rejected'
);

$badArtifactLength = $record;
$badArtifactLength['outputs'][0]['byte_length'] = -4;
al186ExecutionCheck(
    in_array('ARTIFACT_BYTE_LENGTH_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badArtifactLength))['issues'], 'code'), true),
    'negative artifact byte length is rejected'
);

$badStepOrder = $record;
$badStepOrder['step_records'][0]['order'] = 2;
al186ExecutionCheck(
    in_array('STEP_ORDER_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badStepOrder))['issues'], 'code'), true),
    'step execution order is explicit and contiguous'
);

$badStepArgv = $record;
$badStepArgv['step_records'][0]['argv'] = ['php', "script.php\0"];
al186ExecutionCheck(
    in_array('STEP_ARGV_ELEMENT_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badStepArgv))['issues'], 'code'), true),
    'step argv rejects NUL bytes'
);

$duplicateStep = $record;
$duplicateStep['step_records'][] = $duplicateStep['step_records'][0];
al186ExecutionCheck(
    in_array('STEP_ID_DUPLICATE', array_column($validator->validate(ExecutionRecordValidator::seal($duplicateStep))['issues'], 'code'), true),
    'duplicate step IDs are rejected'
);

$duplicateEvent = $record;
$duplicateEvent['event_refs'][] = $duplicateEvent['event_refs'][0];
al186ExecutionCheck(
    in_array('EVENT_REFERENCE_DUPLICATE', array_column($validator->validate(ExecutionRecordValidator::seal($duplicateEvent))['issues'], 'code'), true),
    'duplicate AL-182 event references are rejected'
);

$badEventHash = $record;
$badEventHash['event_refs'][0]['event_hash'] = 'invalid';
al186ExecutionCheck(
    in_array('EVENT_REFERENCE_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badEventHash))['issues'], 'code'), true),
    'AL-182 event references require a valid event digest'
);

$badHead = $record;
$badHead['al182_head_hash'] = 'invalid';
al186ExecutionCheck(
    in_array('DIGEST_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badHead))['issues'], 'code'), true),
    'execution record must pin a valid AL-182 head digest'
);

$missingLogs = $record;
$missingLogs['log_artifacts'] = [];
al186ExecutionCheck(
    $validator->validate(ExecutionRecordValidator::seal($missingLogs))['status'] === 'AL186_EXECUTION_RECORD_VALID',
    'absence of logs is represented as an empty list rather than silently fabricated'
);

$badRecordId = $record;
$badRecordId['record_id'] = '';
al186ExecutionCheck(
    in_array('IDENTIFIER_INVALID', array_column($validator->validate(ExecutionRecordValidator::seal($badRecordId))['issues'], 'code'), true),
    'empty execution record identity is rejected'
);

echo "AL-186 execution record harness: 34 assertions authored.\n";
