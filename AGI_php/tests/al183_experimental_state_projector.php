<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExperimentalStateProjector;

function al183Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-183 FAIL: ' . $message);
    }
}

function al183Event(
    int $sequence,
    string $eventId,
    string $type,
    array $payload = [],
    array $artifactRefs = [],
    string $occurredAt = '2026-12-22T10:00:00Z',
    string $experimentId = 'EXP-183-01'
): object {
    return json_decode(json_encode([
        'format_version' => 1,
        'event_id' => $eventId,
        'experiment_id' => $experimentId,
        'sequence' => $sequence,
        'event_type' => $type,
        'occurred_at' => $occurredAt,
        'recorded_at' => '2026-12-22T10:00:01Z',
        'actor_id' => 'test:actor',
        'reason' => 'AL-183 deterministic test fixture',
        'payload' => (object) $payload,
        'artifact_refs' => $artifactRefs,
        'previous_event_hash' => str_repeat('0', 64),
        'event_hash' => str_repeat('a', 64),
    ], JSON_THROW_ON_ERROR), false, 512, JSON_THROW_ON_ERROR);
}

$projector = new ExperimentalStateProjector();
$protocol = ['id' => 'P-183', 'version' => '4'];
$hypothesis = ['id' => 'H-183', 'version' => '2'];
$artifact = [[
    'artifact_id' => 'ART-183-01',
    'sha256' => hash('sha256', 'raw data'),
    'media_type' => 'text/plain',
    'byte_length' => 8,
    'locator' => 'artifact-store://ART-183-01',
    'role' => 'RAW_INSTRUMENT_OUTPUT',
]];

$events = [
    al183Event(1, 'E-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol]),
    al183Event(2, 'E-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')]),
    al183Event(3, 'E-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-01', 'decision' => 'APPROVED', 'run_id' => 'RUN-01',
        'protocol_ref' => $protocol, 'scope' => 'Controlled test on rig 1',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => '2026-12-22T12:00:00Z',
    ]),
    al183Event(4, 'E-004', 'RUN_STARTED', ['run_id' => 'RUN-01', 'authorization_id' => 'AUTH-01']),
    al183Event(5, 'E-005', 'RAW_ARTIFACT_REGISTERED', ['run_id' => 'RUN-01'], $artifact),
    al183Event(6, 'E-006', 'MEASUREMENT_CAPTURED', ['run_id' => 'RUN-01', 'measurement' => 'm1']),
    al183Event(7, 'E-007', 'DEVIATION_RECORDED', ['run_id' => 'RUN-01', 'planned' => 20, 'observed' => 21]),
    al183Event(8, 'E-008', 'DEVIATION_ASSESSMENT_RECORDED', [
        'run_id' => 'RUN-01', 'deviation_event_id' => 'E-007',
        'assessment_status' => 'ASSESSED_WITH_LIMITATION',
        'rationale' => 'Temperature excursion is bounded and included in analysis limitations',
        'reviewer_id' => 'reviewer:deviation-01',
    ]),
    al183Event(9, 'E-009', 'RUN_COMPLETED', ['run_id' => 'RUN-01']),
    al183Event(10, 'E-010', 'ANALYSIS_EXECUTED', [
        'run_id' => 'RUN-01', 'analysis_id' => 'AN-01', 'analysis_version' => '1',
        'input_artifact_ids' => ['ART-183-01'],
    ]),
    al183Event(11, 'E-011', 'RESULT_CLASSIFIED', [
        'run_id' => 'RUN-01', 'analysis_event_id' => 'E-010',
        'classification' => 'INCONCLUSIVE', 'uncertainty' => 'Measurement uncertainty not bounded',
        'limitations' => ['single sample', 'temperature deviation assessed with limitation'],
    ]),
    al183Event(12, 'E-012', 'HYPOTHESIS_REVIEW_REQUESTED', [
        'review_request_id' => 'REV-01', 'hypothesis_ref' => $hypothesis, 'result_event_ids' => ['E-011'],
    ]),
    al183Event(13, 'E-013', 'REVIEW_DECISION_RECORDED', [
        'review_request_id' => 'REV-01', 'decision' => 'INSUFFICIENT_EVIDENCE',
        'rationale' => 'Replication is required', 'reviewer_id' => 'reviewer:01',
    ]),
    al183Event(14, 'E-014', 'DEPENDENCY_RECHECK_REQUESTED', [
        'review_request_id' => 'REV-01', 'root_hypothesis_ref' => $hypothesis, 'reason' => 'Review completed',
    ]),
    al183Event(15, 'E-015', 'CORRECTION_APPENDED', [
        'corrects_event_id' => 'E-007', 'correction_reason' => 'Clarify the impact assessment',
        'corrected_fields' => ['impact_assessment'],
    ], [], '2026-12-22T09:59:00Z'),
    al183Event(16, 'E-016', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-02', 'decision' => 'APPROVED', 'run_id' => 'RUN-02',
        'protocol_ref' => $protocol, 'scope' => 'Independent repeat on rig 1',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ]),
    al183Event(17, 'E-017', 'RUN_STARTED', ['run_id' => 'RUN-02', 'authorization_id' => 'AUTH-02']),
    al183Event(18, 'E-018', 'RUN_ABORTED', ['run_id' => 'RUN-02', 'abort_reason' => 'Safety interlock triggered']),
];

$sourceHeadHash = hash('sha256', 'verified event-log head fixture');
$report = $projector->project($events, $sourceHeadHash);
al183Check($report['status'] === 'AL183_STATE_VALID', 'valid multi-run lifecycle is accepted');
al183Check($report['state'] === 'REVIEWED', 'completed run remains distinct from separately aborted run and closed review is represented');
al183Check($report['run_states'] === ['RUN-01' => 'COMPLETED', 'RUN-02' => 'ABORTED'], 'runs are isolated by run_id');
al183Check($report['analysis_count'] === 1 && $report['result_count'] === 1, 'analysis and result counts are projected');
al183Check($report['closed_review_request_ids'] === ['REV-01'], 'review request is closed by one decision');
al183Check($report['pending_deviation_run_ids'] === [], 'explicit assessment closes the deviation review prerequisite');
al183Check($report['corrections'] === ['E-015' => 'E-007'], 'correction links to prior event without rewriting it');
al183Check(count($report['warnings']) === 1 && $report['warnings'][0]['code'] === 'TIMESTAMP_ORDER_CONFLICT', 'backdated occurred_at is warning only');
al183Check($report['authorization_granted'] === false && $report['experiment_executed'] === false && $report['hypothesis_promoted'] === false, 'projection never authorizes, executes or promotes');
al183Check($report['source_head_hash'] === $sourceHeadHash, 'projection report is pinned to the supplied verified event-log head');
al183Check(
    json_encode($report, JSON_THROW_ON_ERROR) === json_encode($projector->project($events, $sourceHeadHash), JSON_THROW_ON_ERROR),
    'replaying the same history is deterministic'
);

$unauthorized = [
    al183Event(1, 'U-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-02'),
    al183Event(2, 'U-002', 'RUN_STARTED', ['run_id' => 'RUN-X', 'authorization_id' => 'MISSING'], [], '2026-12-22T10:01:00Z', 'EXP-183-02'),
];
$unauthorizedReport = $projector->project($unauthorized);
al183Check($unauthorizedReport['status'] === 'AL183_SEQUENCE_INVALID', 'run without frozen protocol and authorization is rejected');
al183Check($unauthorizedReport['violations'][0]['code'] === 'RUN_START_PREREQUISITE_FAILED', 'unauthorized transition has explicit violation code');
al183Check($unauthorizedReport['run_states'] === [], 'rejected transition does not create a run');

$wrongProtocol = [
    al183Event(1, 'P-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-03'),
    al183Event(2, 'P-002', 'PROTOCOL_FROZEN', ['protocol_ref' => ['id' => 'P-OTHER', 'version' => '4'], 'protocol_digest' => hash('sha256', 'wrong')], [], '2026-12-22T10:01:00Z', 'EXP-183-03'),
];
al183Check($projector->project($wrongProtocol)['violations'][0]['code'] === 'PROTOCOL_FREEZE_INVALID', 'different protocol version cannot be frozen');

$analysisBeforeComplete = [
    al183Event(1, 'A-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-04'),
    al183Event(2, 'A-002', 'ANALYSIS_EXECUTED', [
        'run_id' => 'RUN-MISSING', 'analysis_id' => 'AN-X', 'analysis_version' => '1',
        'input_artifact_ids' => ['ART-X'],
    ], [], '2026-12-22T10:01:00Z', 'EXP-183-04'),
];
al183Check($projector->project($analysisBeforeComplete)['violations'][0]['code'] === 'ANALYSIS_PREREQUISITE_INVALID', 'analysis before a completed run is rejected');

$badTerminal = [
    al183Event(1, 'T-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-05'),
    al183Event(2, 'T-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-05'),
    al183Event(3, 'T-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-T', 'decision' => 'APPROVED', 'run_id' => 'RUN-T',
        'protocol_ref' => $protocol, 'scope' => 'Test scope',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-05'),
    al183Event(4, 'T-004', 'RUN_STARTED', ['run_id' => 'RUN-T', 'authorization_id' => 'AUTH-T'], [], '2026-12-22T10:03:00Z', 'EXP-183-05'),
    al183Event(5, 'T-005', 'RUN_COMPLETED', ['run_id' => 'RUN-T'], [], '2026-12-22T10:04:00Z', 'EXP-183-05'),
    al183Event(6, 'T-006', 'RUN_ABORTED', ['run_id' => 'RUN-T', 'abort_reason' => 'late abort'], [], '2026-12-22T10:05:00Z', 'EXP-183-05'),
];
al183Check($projector->project($badTerminal)['violations'][0]['code'] === 'RUN_TERMINAL_TRANSITION_INVALID', 'second terminal event is rejected');

$duplicate = $events;
$duplicate[] = al183Event(19, 'E-018', 'ACTION_RECORDED', ['run_id' => 'RUN-02'], [], '2026-12-22T10:20:00Z');
al183Check($projector->project($duplicate)['violations'][0]['code'] === 'DUPLICATE_EVENT_ID', 'duplicate event IDs are rejected');

$denied = [
    al183Event(1, 'D-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-06'),
    al183Event(2, 'D-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-06'),
    al183Event(3, 'D-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-D', 'decision' => 'DENIED', 'run_id' => 'RUN-D',
        'protocol_ref' => $protocol, 'scope' => 'Denied test scope',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-06'),
    al183Event(4, 'D-004', 'RUN_STARTED', ['run_id' => 'RUN-D', 'authorization_id' => 'AUTH-D'], [], '2026-12-22T10:03:00Z', 'EXP-183-06'),
];
al183Check($projector->project($denied)['violations'][0]['code'] === 'RUN_START_PREREQUISITE_FAILED', 'DENIED authorization cannot satisfy run prerequisite');

$expired = [
    al183Event(1, 'X-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-07'),
    al183Event(2, 'X-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-07'),
    al183Event(3, 'X-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-X', 'decision' => 'APPROVED', 'run_id' => 'RUN-X',
        'protocol_ref' => $protocol, 'scope' => 'Expired authorization test',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => '2026-12-22T09:30:00Z',
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-07'),
    al183Event(4, 'X-004', 'RUN_STARTED', ['run_id' => 'RUN-X', 'authorization_id' => 'AUTH-X'], [], '2026-12-22T10:03:00Z', 'EXP-183-07'),
];
al183Check($projector->project($expired)['violations'][0]['code'] === 'RUN_START_PREREQUISITE_FAILED', 'expired authorization cannot start a run');

$badArtifactProjection = [
    al183Event(1, 'B-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-08'),
    al183Event(2, 'B-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-08'),
    al183Event(3, 'B-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-B', 'decision' => 'APPROVED', 'run_id' => 'RUN-B',
        'protocol_ref' => $protocol, 'scope' => 'Artifact validation test',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-08'),
    al183Event(4, 'B-004', 'RUN_STARTED', ['run_id' => 'RUN-B', 'authorization_id' => 'AUTH-B'], [], '2026-12-22T10:03:00Z', 'EXP-183-08'),
    al183Event(5, 'B-005', 'RAW_ARTIFACT_REGISTERED', ['run_id' => 'RUN-B'], [], '2026-12-22T10:04:00Z', 'EXP-183-08'),
    al183Event(6, 'B-006', 'RUN_COMPLETED', ['run_id' => 'RUN-B'], [], '2026-12-22T10:05:00Z', 'EXP-183-08'),
    al183Event(7, 'B-007', 'ANALYSIS_EXECUTED', [
        'run_id' => 'RUN-B', 'analysis_id' => 'AN-B', 'analysis_version' => '1',
        'input_artifact_ids' => ['ART-NOT-REGISTERED'],
    ], [], '2026-12-22T10:06:00Z', 'EXP-183-08'),
];
$badArtifactReport = $projector->project($badArtifactProjection);
al183Check($badArtifactReport['violations'][0]['code'] === 'RAW_ARTIFACT_REFERENCE_MISSING', 'raw artifact event without artifact ref is rejected');
al183Check($badArtifactReport['analysis_count'] === 0, 'invalid artifact event cannot leak into projected artifact state');

$unresolvedDeviation = [
    al183Event(1, 'V-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-09'),
    al183Event(2, 'V-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-09'),
    al183Event(3, 'V-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-V', 'decision' => 'APPROVED', 'run_id' => 'RUN-V',
        'protocol_ref' => $protocol, 'scope' => 'Deviation gate test',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-09'),
    al183Event(4, 'V-004', 'RUN_STARTED', ['run_id' => 'RUN-V', 'authorization_id' => 'AUTH-V'], [], '2026-12-22T10:03:00Z', 'EXP-183-09'),
    al183Event(5, 'V-005', 'DEVIATION_RECORDED', ['run_id' => 'RUN-V'], [], '2026-12-22T10:04:00Z', 'EXP-183-09'),
    al183Event(6, 'V-006', 'RUN_COMPLETED', ['run_id' => 'RUN-V'], [], '2026-12-22T10:05:00Z', 'EXP-183-09'),
];
$unresolvedReport = $projector->project($unresolvedDeviation);
al183Check($unresolvedReport['violations'][0]['code'] === 'RUN_COMPLETION_BLOCKED_BY_UNASSESSED_DEVIATION', 'run completion is blocked while a deviation remains unassessed');
al183Check($unresolvedReport['run_states']['RUN-V'] === 'RUNNING', 'blocked completion leaves the run projection active');

$reassessedDeviation = array_slice($unresolvedDeviation, 0, 5);
$reassessedDeviation[] = al183Event(6, 'V-006', 'DEVIATION_ASSESSMENT_RECORDED', [
    'run_id' => 'RUN-V', 'deviation_event_id' => 'V-005',
    'assessment_status' => 'UNRESOLVED',
    'rationale' => 'Additional instrument metadata is pending',
    'reviewer_id' => 'reviewer:pending',
], [], '2026-12-22T10:05:00Z', 'EXP-183-09');
$reassessedDeviation[] = al183Event(7, 'V-007', 'DEVIATION_ASSESSMENT_RECORDED', [
    'run_id' => 'RUN-V', 'deviation_event_id' => 'V-005',
    'assessment_status' => 'ASSESSED_NO_MATERIAL_IMPACT',
    'rationale' => 'Additional metadata resolves the uncertainty',
    'reviewer_id' => 'reviewer:final',
], [], '2026-12-22T10:06:00Z', 'EXP-183-09');
$reassessedDeviation[] = al183Event(8, 'V-008', 'RUN_COMPLETED', ['run_id' => 'RUN-V'], [], '2026-12-22T10:07:00Z', 'EXP-183-09');
$reassessedReport = $projector->project($reassessedDeviation);
al183Check($reassessedReport['status'] === 'AL183_STATE_VALID', 'an unresolved deviation can later receive a final assessment');
al183Check($reassessedReport['run_states']['RUN-V'] === 'COMPLETED', 'run may complete after every deviation receives a final assessment');

$invalidatingDeviation = [
    al183Event(1, 'I-001', 'EXPERIMENT_REGISTERED', ['hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol], [], '2026-12-22T10:00:00Z', 'EXP-183-10'),
    al183Event(2, 'I-002', 'PROTOCOL_FROZEN', ['protocol_ref' => $protocol, 'protocol_digest' => hash('sha256', 'protocol-v4')], [], '2026-12-22T10:01:00Z', 'EXP-183-10'),
    al183Event(3, 'I-003', 'AUTHORIZATION_RECORDED', [
        'authorization_id' => 'AUTH-I', 'decision' => 'APPROVED', 'run_id' => 'RUN-I',
        'protocol_ref' => $protocol, 'scope' => 'Invalidating deviation test',
        'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
    ], [], '2026-12-22T10:02:00Z', 'EXP-183-10'),
    al183Event(4, 'I-004', 'RUN_STARTED', ['run_id' => 'RUN-I', 'authorization_id' => 'AUTH-I'], [], '2026-12-22T10:03:00Z', 'EXP-183-10'),
    al183Event(5, 'I-005', 'DEVIATION_RECORDED', ['run_id' => 'RUN-I'], [], '2026-12-22T10:04:00Z', 'EXP-183-10'),
    al183Event(6, 'I-006', 'DEVIATION_ASSESSMENT_RECORDED', [
        'run_id' => 'RUN-I', 'deviation_event_id' => 'I-005',
        'assessment_status' => 'INVALIDATES_RUN',
        'rationale' => 'Deviation invalidates the run conditions',
        'reviewer_id' => 'reviewer:invalidating',
    ], [], '2026-12-22T10:05:00Z', 'EXP-183-10'),
    al183Event(7, 'I-007', 'RUN_COMPLETED', ['run_id' => 'RUN-I'], [], '2026-12-22T10:06:00Z', 'EXP-183-10'),
    al183Event(8, 'I-008', 'RUN_ABORTED', ['run_id' => 'RUN-I', 'abort_reason' => 'Run invalidated by assessed deviation'], [], '2026-12-22T10:07:00Z', 'EXP-183-10'),
];
$invalidatingReport = $projector->project($invalidatingDeviation);
al183Check($invalidatingReport['violations'][0]['code'] === 'RUN_COMPLETION_BLOCKED_BY_INVALIDATING_DEVIATION', 'an invalidated run cannot be marked completed');
al183Check($invalidatingReport['run_states']['RUN-I'] === 'ABORTED', 'an invalidated run can be explicitly aborted');
al183Check($invalidatingReport['invalidated_run_ids'] === ['RUN-I'], 'invalidating deviation remains visible after abort');

$invalidHead = $projector->project($events, 'not-a-sha256');
al183Check($invalidHead['violations'][0]['code'] === 'SOURCE_HEAD_HASH_INVALID', 'invalid source head hash is rejected');

$empty = $projector->project([]);
al183Check($empty['state'] === 'INVALID_SEQUENCE' && $empty['violations'][0]['code'] === 'EMPTY_EVENT_HISTORY', 'empty history is rejected');

echo "PASS: AL-183 experimental state projector checks\n";
