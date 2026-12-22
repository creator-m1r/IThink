<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExperimentEventLedger;

function al182Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-182 FAIL: ' . $message);
    }
}

if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    fwrite(STDERR, "AL-182 FAIL: pdo_sqlite driver is required; skipping is prohibited.\n");
    exit(1);
}

$pdo = new PDO('sqlite::memory:');
$schemaPath = dirname(__DIR__, 2) . '/database/schema/009_experiment_event_ledger.sql';
$sql = file_get_contents($schemaPath);
if (!is_string($sql) || trim($sql) === '') {
    throw new RuntimeException('AL-182 SQL schema migration is missing or unreadable.');
}
$pdo->exec($sql);
$ledger = new ExperimentEventLedger($pdo);

$hypothesis = ['id' => 'H-ROT-01', 'version' => '2'];
$protocol = ['id' => 'EXP-ROT-01', 'version' => '1'];
$created = $ledger->createExperiment(
    'EXP-ROT-01', '2026-12-22T10:00:00Z', 'researcher:test',
    'Register a controlled laboratory run.', $hypothesis, $protocol, 'EV-001'
);
al182Check($created['status'] === 'AL182_EXPERIMENT_CREATED', 'experiment registration appends genesis event');
al182Check($created['execution_performed'] === false && $created['authorization_granted'] === false, 'registration cannot execute or authorize');
$head = $created['head_hash'];

$rawBytes = "instrument raw bytes\n";
$artifact = [
    'artifact_id' => 'ART-RAW-001',
    'sha256' => hash('sha256', $rawBytes),
    'media_type' => 'text/plain',
    'byte_length' => strlen($rawBytes),
    'locator' => 'artifact-store://experiment/ART-RAW-001',
    'role' => 'RAW_INSTRUMENT_OUTPUT',
];
$appended = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-002', 'RAW_ARTIFACT_REGISTERED',
    '2026-12-22T10:05:00Z', '2026-12-22T10:05:01Z',
    'instrument:rig-01', 'Register unmodified instrument output.',
    ['capture_mode' => 'direct', 'calibration_ref' => 'CAL-07'], [$artifact]
);
al182Check($appended['status'] === 'AL182_EVENT_APPENDED', 'raw artifact event appended');
$head = $appended['head_hash'];

$deviation = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-003', 'DEVIATION_RECORDED',
    '2026-12-22T10:06:00Z', '2026-12-22T10:06:02Z',
    'operator:test', 'Record an unexpected environmental deviation.',
    ['planned' => '20.0 C', 'observed' => '21.4 C', 'impact_assessment' => 'PENDING'],
    []
);
al182Check($deviation['status'] === 'AL182_EVENT_APPENDED', 'deviation is appended, not substituted for plan');
$head = $deviation['head_hash'];

$correction = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-004', 'CORRECTION_APPENDED',
    '2026-12-22T10:07:00Z', '2026-12-22T10:07:01Z',
    'reviewer:test', 'Append a correction while preserving the original event.',
    ['corrects_event_id' => 'EV-003', 'corrected_field' => 'impact_assessment', 'new_value' => 'NO_DIRECT_EFFECT_ESTABLISHED'],
    []
);
al182Check($correction['status'] === 'AL182_EVENT_APPENDED', 'correction is a new event linked to prior event');
$head = $correction['head_hash'];

$assessment = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-005', 'DEVIATION_ASSESSMENT_RECORDED',
    '2026-12-22T10:07:30Z', '2026-12-22T10:07:31Z',
    'reviewer:test', 'Record a separate formal assessment of the deviation.',
    ['run_id' => 'RUN-01', 'deviation_event_id' => 'EV-003', 'assessment_status' => 'ASSESSED_WITH_LIMITATION'],
    []
);
al182Check($assessment['status'] === 'AL182_EVENT_APPENDED', 'explicit deviation assessment event is accepted by the ledger');
$head = $assessment['head_hash'];

$derivedBytes = "derived result bytes\\n";
$derivedRef = [
    'artifact_id' => 'ART-DERIVED-001',
    'sha256' => hash('sha256', $derivedBytes),
    'media_type' => 'text/plain',
    'byte_length' => strlen($derivedBytes),
    'locator' => 'artifact-store://experiment/ART-DERIVED-001',
    'role' => 'DERIVED_ANALYSIS_OUTPUT',
    'source_artifact_ids' => ['ART-RAW-001'],
    'derivation' => [
        'software_ref' => ['id' => 'ANALYZER', 'version' => '2.0'],
        'workflow_ref' => ['id' => 'WORKFLOW-01', 'version' => '1'],
        'parameters_sha256' => hash('sha256', 'analysis-parameters'),
        'created_by_event_id' => 'EV-006',
    ],
];
$derivedEvent = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-006', 'ANALYSIS_EXECUTED',
    '2026-12-22T10:08:00Z', '2026-12-22T10:08:01Z',
    'analyst:test', 'Register a derived output with explicit lineage.',
    ['run_id' => 'RUN-01', 'analysis_id' => 'ANALYSIS-01', 'analysis_version' => '2.0'],
    [$derivedRef]
);
al182Check($derivedEvent['status'] === 'AL182_EVENT_APPENDED', 'artifact refs preserve optional source and derivation metadata');
$head = $derivedEvent['head_hash'];

$stale = $ledger->appendEvent(
    'EXP-ROT-01', $created['head_hash'], 'EV-007', 'OBSERVATION_CAPTURED',
    '2026-12-22T10:08:00Z', '2026-12-22T10:08:01Z',
    'observer:test', 'Stale writer must not create a fork.',
    ['observation' => 'x'], []
);
al182Check($stale['status'] === 'AL182_STALE_HEAD_REJECTED', 'stale expected head is rejected');

$badArtifact = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-008', 'RAW_ARTIFACT_REGISTERED',
    '2026-12-22T10:09:00Z', '2026-12-22T10:09:01Z',
    'instrument:rig-01', 'Malformed digest must be rejected.',
    ['capture_mode' => 'direct'],
    [['artifact_id' => 'ART-BAD', 'sha256' => 'not-a-digest', 'media_type' => 'text/plain', 'byte_length' => 1, 'locator' => 'local://bad', 'role' => 'RAW']]
);
al182Check($badArtifact['status'] === 'AL182_APPEND_INPUT_INVALID', 'malformed artifact reference is rejected');

$badParents = $derivedRef;
$badParents['artifact_id'] = 'ART-BAD-PARENTS';
$badParents['source_artifact_ids'] = ['ART-RAW-001', 'ART-RAW-001'];
$badParentsResult = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-009', 'ANALYSIS_EXECUTED',
    '2026-12-22T10:10:00Z', '2026-12-22T10:10:01Z',
    'analyst:test', 'Reject duplicated parent references.',
    ['run_id' => 'RUN-01'], [$badParents]
);
al182Check($badParentsResult['status'] === 'AL182_APPEND_INPUT_INVALID', 'duplicate source artifact IDs are rejected by AL-182');

$badDerivation = $derivedRef;
$badDerivation['artifact_id'] = 'ART-BAD-DERIVATION';
$badDerivation['derivation'] = ['not-an-object-member'];
$badDerivationResult = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-010', 'ANALYSIS_EXECUTED',
    '2026-12-22T10:11:00Z', '2026-12-22T10:11:01Z',
    'analyst:test', 'Reject list-shaped derivation metadata.',
    ['run_id' => 'RUN-01'], [$badDerivation]
);
al182Check($badDerivationResult['status'] === 'AL182_APPEND_INPUT_INVALID', 'derivation metadata must be an associative object');

$integrity = $ledger->verifyIntegrity('EXP-ROT-01');
al182Check($integrity['status'] === 'AL182_INTEGRITY_VERIFIED_LOCAL', 'full event chain verifies');
al182Check($integrity['event_count'] === 6, 'six events exist after stale and malformed appends were rejected');
al182Check($integrity['external_checkpoint_verified'] === false && $integrity['scientific_validity_established'] === false, 'local integrity is not overstated as external trust or scientific validity');

$events = $ledger->loadEvents('EXP-ROT-01');
al182Check($events['event_count'] === 6, 'events can be reconstructed in sequence');
$exportedHistory = ExperimentEventLedger::verifyExportedHistory($events['events'], $integrity['head_hash'], 'EXP-ROT-01');
al182Check($exportedHistory['status'] === 'AL182_EXPORTED_HISTORY_VERIFIED', 'detached event history verifies against its recorded AL-182 head');
$alteredExport = array_map(static fn(object $event): object => clone $event, $events['events']);
$alteredExport[1]->reason = 'Altered after export.';
$alteredReport = ExperimentEventLedger::verifyExportedHistory($alteredExport, $integrity['head_hash'], 'EXP-ROT-01');
al182Check($alteredReport['status'] === 'AL182_EXPORTED_HISTORY_INVALID', 'detached event history detects post-export modification');
al182Check($events['events'][1]->artifact_refs[0]->sha256 === hash('sha256', $rawBytes), 'raw artifact digest survives round trip');
al182Check($events['events'][2]->event_type === 'DEVIATION_RECORDED', 'deviation remains visible after later correction');
al182Check($events['events'][3]->payload->corrects_event_id === 'EV-003', 'correction explicitly points to original event');
al182Check($events['events'][4]->event_type === 'DEVIATION_ASSESSMENT_RECORDED', 'explicit deviation assessment event survives ledger replay');
al182Check($events['events'][5]->artifact_refs[0]->source_artifact_ids[0] === 'ART-RAW-001', 'derived artifact parent reference survives ledger round trip');
al182Check($events['events'][5]->artifact_refs[0]->derivation->software_ref->version === '2.0', 'versioned derivation metadata survives ledger round trip');

$updateRejected = false;
try {
    $pdo->exec("UPDATE memory_experiment_events SET event_type='RUN_COMPLETED' WHERE event_id='EV-003'");
} catch (PDOException) {
    $updateRejected = true;
}
al182Check($updateRejected, 'SQL trigger rejects event update');

$deleteRejected = false;
try {
    $pdo->exec("DELETE FROM memory_experiment_events WHERE event_id='EV-003'");
} catch (PDOException) {
    $deleteRejected = true;
}
al182Check($deleteRejected, 'SQL trigger rejects event deletion');

$pdo->exec(
    "CREATE TRIGGER reject_al182_head_update BEFORE UPDATE ON memory_experiment_event_heads
     WHEN NEW.experiment_id='EXP-ROT-01'
     BEGIN SELECT RAISE(ABORT, 'injected head update failure'); END"
);
$atomicFailure = $ledger->appendEvent(
    'EXP-ROT-01', $head, 'EV-ROLLBACK', 'RUN_STARTED',
    '2026-12-22T10:10:00Z', '2026-12-22T10:10:01Z',
    'operator:test', 'Fault injection must rollback the event insert.',
    ['run' => 'rollback-check'], []
);
al182Check($atomicFailure['status'] === 'AL182_APPEND_REJECTED', 'head update failure rejects the append');
$pdo->exec("DROP TRIGGER reject_al182_head_update");
$afterRollback = $ledger->verifyIntegrity('EXP-ROT-01');
al182Check($afterRollback['status'] === 'AL182_INTEGRITY_VERIFIED_LOCAL' && $afterRollback['event_count'] === 5, 'failed head update rolls back the inserted event');

$headDeleteRejected = false;
try {
    $pdo->exec("DELETE FROM memory_experiment_event_heads WHERE experiment_id='EXP-ROT-01'");
} catch (PDOException) {
    $headDeleteRejected = true;
}
al182Check($headDeleteRejected, 'SQL trigger rejects experiment head deletion');

$corruptPdo = new PDO('sqlite::memory:');
$corruptPdo->exec($sql);
$corruptLedger = new ExperimentEventLedger($corruptPdo);
$corruptCreated = $corruptLedger->createExperiment(
    'EXP-CORRUPT', '2026-12-22T11:00:00Z', 'researcher:test',
    'Create corruption fixture.', $hypothesis, $protocol, 'CORR-001'
);
$corruptHead = $corruptCreated['head_hash'];
$corruptLedger->appendEvent(
    'EXP-CORRUPT', $corruptHead, 'CORR-002', 'OBSERVATION_CAPTURED',
    '2026-12-22T11:01:00Z', '2026-12-22T11:01:01Z',
    'observer:test', 'Create event to tamper with in test fixture.',
    ['value' => 5], []
);
$corruptPdo->exec("DROP TRIGGER memory_experiment_events_no_update");
$corruptPdo->exec("UPDATE memory_experiment_events SET event_type='RUN_COMPLETED' WHERE event_id='CORR-002'");
$corruptIntegrity = $corruptLedger->verifyIntegrity('EXP-CORRUPT');
al182Check($corruptIntegrity['status'] === 'AL182_INTEGRITY_FAILED', 'hash chain detects event row tampering after trigger bypass');

echo "PASS: AL-182 experiment event ledger checks\n";
