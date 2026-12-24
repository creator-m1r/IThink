<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\CycleCheckpointProtocol;

function al560Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL560 CHECKPOINT TEST FAIL: ' . $message);
    }
}

$protocol = new CycleCheckpointProtocol();
$payload = [
    'state' => ['cycle' => 4, 'stage' => 'VERIFICATION'],
    'trace_refs' => ['trace:001', 'trace:002'],
];
$digest = $protocol->digestPayload($payload);
$checkpoint = [
    'system_identity' => 'ithink:system:primary',
    'cycle_id' => 'cycle:2026-12-24:001',
    'checkpoint_id' => 'checkpoint:001',
    'stage' => 'VERIFICATION',
    'lifecycle_state' => 'INTERRUPTED',
    'state_version' => 17,
    'sequence' => 3,
    'policy_versions' => ['decision-policy' => '4', 'memory-contract' => '2'],
    'payload' => $payload,
    'payload_digest' => $digest,
    'checkpoint_digest' => str_repeat('a', 64),
    'previous_checkpoint_digest' => str_repeat('b', 64),
    'pending_operation_ids' => [],
    'provenance_refs' => ['trace:001', 'snapshot:017'],
];
$request = [
    'system_identity' => $checkpoint['system_identity'],
    'cycle_id' => $checkpoint['cycle_id'],
    'expected_state_version' => 17,
    'current_policy_versions' => ['memory-contract' => '2', 'decision-policy' => '4'],
    'authorization_context_fresh' => true,
    'integrity_verified' => true,
    'verified_checkpoint_digest' => $checkpoint['checkpoint_digest'],
];

$valid = $protocol->assessResume($checkpoint, $request);
al560Check($valid['status'] === 'ADMISSIBLE', 'valid checkpoint is admitted');
al560Check($valid['may_restore_working_state'] === true, 'admission permits state restoration');
al560Check($valid['may_replay_pending_operations'] === false, 'admission never replays pending operations');
al560Check($valid['may_perform_external_effects'] === false, 'admission never performs external effects');

$reordered = $payload;
$reordered['trace_refs'] = ['trace:001', 'trace:002'];
$reordered['state'] = ['stage' => 'VERIFICATION', 'cycle' => 4];
al560Check($protocol->digestPayload($payload) === $protocol->digestPayload($reordered), 'map key order is canonicalized');

$bad = $request;
$bad['system_identity'] = 'ithink:system:other';
al560Check($protocol->assessResume($checkpoint, $bad)['status'] === 'IDENTITY_MISMATCH', 'identity mismatch is rejected');

$bad = $request;
$bad['expected_state_version'] = 18;
al560Check($protocol->assessResume($checkpoint, $bad)['status'] === 'STATE_VERSION_CONFLICT', 'state version conflict is rejected');

$bad = $request;
$bad['current_policy_versions']['decision-policy'] = '5';
al560Check($protocol->assessResume($checkpoint, $bad)['status'] === 'POLICY_REVALIDATION_REQUIRED', 'policy drift requires revalidation');

$bad = $request;
$bad['authorization_context_fresh'] = false;
al560Check($protocol->assessResume($checkpoint, $bad)['status'] === 'AUTHORIZATION_REFRESH_REQUIRED', 'stale authorization is rejected');

$bad = $request;
$bad['integrity_verified'] = false;
al560Check($protocol->assessResume($checkpoint, $bad)['status'] === 'INVALID_CHECKPOINT', 'unverified checkpoint integrity is rejected');

$pending = $checkpoint;
$pending['pending_operation_ids'] = ['operation:uncertain'];
al560Check($protocol->assessResume($pending, $request)['status'] === 'PENDING_OPERATION_RECONCILIATION_REQUIRED', 'uncertain operation requires reconciliation');

$terminal = $checkpoint;
$terminal['lifecycle_state'] = 'COMPLETE';
al560Check($protocol->assessResume($terminal, $request)['status'] === 'TERMINAL_CHECKPOINT', 'terminal checkpoint cannot resume');

$malformed = $checkpoint;
$malformed['payload_digest'] = 'not-a-digest';
al560Check($protocol->assessResume($malformed, $request)['status'] === 'INVALID_CHECKPOINT', 'malformed digest is rejected');

$badReferences = $checkpoint;
$badReferences['provenance_refs'] = [''];
al560Check($protocol->assessResume($badReferences, $request)['status'] === 'INVALID_CHECKPOINT', 'empty provenance reference is rejected');

$badPolicy = $checkpoint;
$badPolicy['policy_versions'] = ['decision-policy' => ''];
al560Check($protocol->assessResume($badPolicy, $request)['status'] === 'INVALID_CHECKPOINT', 'empty policy version is rejected');

echo "AL560 cycle checkpoint protocol: PASS (12 assertions)\n";
