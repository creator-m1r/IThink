<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AdmissionCrashBoundaryClassifier;

function al27290Assert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-90 FAIL: ' . $message);
    }
}

function al27290Snapshot(array $overrides = []): array
{
    return array_replace([
        'gate_integrity_verified' => true,
        'gate_status' => 'HELD',
        'phase' => 'GATE_ACQUIRED',
        'attempt_intent_state' => 'ABSENT',
        'dispatch_state' => 'NOT_STARTED',
        'outcome_state' => 'ABSENT',
        'circuit_outcome_state' => 'ABSENT',
        'circuit_state' => 'CLOSED',
        'supervisor_evidence_verified' => false,
        'exact_gate_revision_bound' => false,
        'process_scope_complete' => false,
        'no_dispatch_capable_children' => false,
        'human_approval' => false,
    ], $overrides);
}

$classifier = new AdmissionCrashBoundaryClassifier();
$cases = [
    'gate_integrity_failure' => [
        ['gate_integrity_verified' => false],
        'STOP_AND_PRESERVE_GATE',
    ],
    'no_active_gate' => [
        ['gate_status' => 'FREE'],
        'NO_AUTOMATIC_RECOVERY',
    ],
    'invalid_intent' => [
        ['attempt_intent_state' => 'INVALID'],
        'STOP_AND_PRESERVE_GATE',
    ],
    'invalid_outcome' => [
        ['outcome_state' => 'INVALID'],
        'STOP_AND_PRESERVE_GATE',
    ],
    'intent_without_outcome_even_without_dispatch_checkpoint' => [
        ['attempt_intent_state' => 'VERIFIED', 'dispatch_state' => 'NOT_STARTED'],
        'QUARANTINE_UNKNOWN_REMOTE_OUTCOME',
    ],
    'intent_without_outcome_after_dispatch' => [
        ['phase' => 'REMOTE_CALL_STARTED', 'attempt_intent_state' => 'VERIFIED', 'dispatch_state' => 'STARTED'],
        'QUARANTINE_UNKNOWN_REMOTE_OUTCOME',
    ],
    'unknown_evidence' => [
        ['attempt_intent_state' => 'UNKNOWN'],
        'STOP_AND_PRESERVE_GATE',
    ],
    'pre_dispatch_without_supervisor_proof' => [
        ['phase' => 'BUDGET_RESERVED'],
        'HOLD_FOR_PRE_DISPATCH_ATTESTATION',
    ],
    'pre_dispatch_without_human_approval' => [
        [
            'phase' => 'BUDGET_RESERVED',
            'supervisor_evidence_verified' => true,
            'exact_gate_revision_bound' => true,
            'process_scope_complete' => true,
            'no_dispatch_capable_children' => true,
            'human_approval' => false,
        ],
        'HOLD_FOR_PRE_DISPATCH_ATTESTATION',
    ],
    'pre_dispatch_with_complete_evidence_and_approval' => [
        [
            'phase' => 'BUDGET_RESERVED',
            'supervisor_evidence_verified' => true,
            'exact_gate_revision_bound' => true,
            'process_scope_complete' => true,
            'no_dispatch_capable_children' => true,
            'human_approval' => true,
        ],
        'PRE_DISPATCH_ABANDONMENT_ELIGIBLE',
    ],
    'half_open_probe_not_auto_cancelled' => [
        [
            'phase' => 'CIRCUIT_AUTHORIZATION_STARTED',
            'circuit_state' => 'HALF_OPEN',
            'supervisor_evidence_verified' => true,
            'exact_gate_revision_bound' => true,
            'process_scope_complete' => true,
            'no_dispatch_capable_children' => true,
            'human_approval' => true,
        ],
        'HOLD_FOR_CIRCUIT_RECONCILIATION',
    ],
    'verified_outcome_local_only' => [
        [
            'phase' => 'ATTEMPT_OUTCOME_COMMITTED',
            'attempt_intent_state' => 'VERIFIED',
            'dispatch_state' => 'STARTED',
            'outcome_state' => 'VERIFIED',
            'circuit_outcome_state' => 'ABSENT',
        ],
        'RECONCILE_LOCAL_BOOKKEEPING_ONLY',
    ],
    'already_reconciled_outcome' => [
        [
            'phase' => 'CIRCUIT_OUTCOME_RECORDED',
            'attempt_intent_state' => 'VERIFIED',
            'dispatch_state' => 'STARTED',
            'outcome_state' => 'VERIFIED',
            'circuit_outcome_state' => 'VERIFIED',
        ],
        'VERIFY_RELEASE_PRECONDITIONS',
    ],
    'outcome_without_dispatch' => [
        [
            'phase' => 'ATTEMPT_OUTCOME_COMMITTED',
            'attempt_intent_state' => 'VERIFIED',
            'dispatch_state' => 'NOT_STARTED',
            'outcome_state' => 'VERIFIED',
        ],
        'STOP_AND_PRESERVE_GATE',
    ],
    'circuit_ledger_conflict' => [
        [
            'phase' => 'ATTEMPT_OUTCOME_COMMITTED',
            'attempt_intent_state' => 'VERIFIED',
            'dispatch_state' => 'STARTED',
            'outcome_state' => 'VERIFIED',
            'circuit_outcome_state' => 'CONFLICT',
        ],
        'STOP_AND_PRESERVE_GATE',
    ],
    'phase_dispatch_contradiction' => [
        ['phase' => 'REMOTE_CALL_STARTED', 'dispatch_state' => 'NOT_STARTED'],
        'STOP_AND_PRESERVE_GATE',
    ],
];

foreach ($cases as $name => [$overrides, $expected]) {
    $result = $classifier->classify(al27290Snapshot($overrides));
    al27290Assert(($result['decision'] ?? null) === $expected, $name . ': expected ' . $expected . ', got ' . ($result['decision'] ?? 'missing'));
    al27290Assert(($result['network_call'] ?? null) === 'NOT_PERFORMED', $name . ': classifier must never perform network I/O');
    al27290Assert(($result['automatic_replay'] ?? null) === 'FORBIDDEN', $name . ': automatic replay must remain forbidden');
}

$threw = false;
try {
    $invalid = al27290Snapshot();
    unset($invalid['human_approval']);
    $classifier->classify($invalid);
} catch (InvalidArgumentException) {
    $threw = true;
}
al27290Assert($threw, 'missing snapshot field must be rejected');

$threw = false;
try {
    $invalid = al27290Snapshot(['human_approval' => 'yes']);
    $classifier->classify($invalid);
} catch (InvalidArgumentException) {
    $threw = true;
}
al27290Assert($threw, 'non-boolean approval must be rejected');

echo json_encode([
    'status' => 'AUTHORED_ASSERTIONS_PASS',
    'experiment' => 'AL-272-90-CLASSIFIER-CONTRACT',
    'assertion_count' => count($cases) + 2,
    'runtime_execution' => 'NOT_RUN',
    'network_call' => 'NOT_PERFORMED',
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
