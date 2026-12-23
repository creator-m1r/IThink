<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\OwnerCircuitBreakerStateService;
use IThink\AgiPhp\Analysis\OwnerInFlightConcurrencyGateService;
use IThink\AgiPhp\Analysis\OwnerResolutionAdmissionReconciliationService;
use IThink\AgiPhp\Analysis\BoundedResolutionAttemptController;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27288Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-88 TEST FAIL: ' . $message);
}

$schemaPath88 = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema88 = file_get_contents($schemaPath88);
if (!is_string($schema88) || $schema88 === '') throw new RuntimeException('AL-272-88 TEST FAIL: schema unavailable');
$pdo88 = new PDO('sqlite::memory:');
$pdo88->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo88->exec($schema88);
$memory88 = new MemoryRepository($pdo88);
$gate88 = new OwnerInFlightConcurrencyGateService($memory88);
$circuits88 = new OwnerCircuitBreakerStateService($memory88);
$reconcile88 = new OwnerResolutionAdmissionReconciliationService($memory88);
$now88 = '2026-12-22T17:00:00Z';
$reqA88 = 'r-' . hash('sha256', 'al27288-owner-a-request-a');
$reqB88 = 'r-' . hash('sha256', 'al27288-owner-a-request-b');

$first88 = $gate88->acquire('owner-alpha', $reqA88, 'worker-a', 'al27288-test', $now88);
al27288Check($first88['permitted'] === true && $first88['fencing_token'] === 1, 'first worker obtains owner gate and monotonic fence 1');
$blocked88 = $gate88->acquire('owner-alpha', $reqB88, 'worker-b', 'al27288-test', $now88);
al27288Check($blocked88['status'] === 'OWNER_ALREADY_IN_FLIGHT', 'second campaign cannot overlap same owner');
al27288Check($blocked88['active_request_id'] === $reqA88, 'gate identifies active operation without substituting owner');
$staleTransition88 = $gate88->transition(
    'owner-alpha', $reqA88, 99, 'GATE_ACQUIRED', 'BUDGET_RESERVED', [], 'al27288-test', $now88
);
al27288Check($staleTransition88['status'] === 'GATE_FENCING_TOKEN_OR_OWNER_MISMATCH', 'stale fencing token cannot advance gate');
$unsafeRelease88 = $gate88->release('owner-alpha', $reqA88, 1, 'al27288-test', $now88);
al27288Check($unsafeRelease88['released'] === false, 'gate cannot release before outcome or explicit pre-dispatch resolution');

$budgetPhase88 = $gate88->transition(
    'owner-alpha', $reqA88, 1, 'GATE_ACQUIRED', 'BUDGET_RESERVED', ['reservation_id' => 'notional'], 'al27288-test', $now88
);
al27288Check($budgetPhase88['status'] === 'GATE_PHASE_RECORDED', 'CAS transition records budget phase');
$circuitStart88 = $gate88->transition(
    'owner-alpha', $reqA88, 1, 'BUDGET_RESERVED', 'CIRCUIT_AUTHORIZATION_STARTED', [], 'al27288-test', $now88
);
al27288Check($circuitStart88['status'] === 'GATE_PHASE_RECORDED', 'circuit authorization intent is distinct from committed permission');
$circuitPhase88 = $gate88->transition(
    'owner-alpha', $reqA88, 1, 'CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED', [], 'al27288-test', $now88
);
al27288Check($circuitPhase88['status'] === 'GATE_PHASE_RECORDED', 'CAS transition records circuit admission phase');
$circuits88->authorize('owner-alpha', $reqA88, 'al27288-test', $now88);

$evidence88 = [
    'worker_terminated' => true,
    'dispatch_absence_verified' => true,
    'termination_reference' => 'supervisor-ticket-AL27288-001',
];
$preDispatch88 = $reconcile88->confirmPreDispatchAbandonment(
    'owner-alpha', 'al27288-supervisor', $now88, $evidence88
);
al27288Check($preDispatch88['released'] === true, 'human attestation releases only a verified pre-dispatch gate');
$cancelledPermitRepeat88 = $circuits88->cancelUnusedAuthorization(
    'owner-alpha', $reqA88, 'al27288-supervisor', 'idempotency check after pre-dispatch release', $now88
);
al27288Check($cancelledPermitRepeat88['cancelled'] === true && $cancelledPermitRepeat88['no_op'] === true, 'unused CLOSED permit cancellation is idempotent after reconciliation');
$afterRelease88 = $gate88->inspect('owner-alpha');
al27288Check($afterRelease88['gate_status'] === 'FREE', 'released gate returns to FREE');
$secondAcquire88 = $gate88->acquire('owner-alpha', $reqB88, 'worker-b', 'al27288-test', $now88);
al27288Check($secondAcquire88['permitted'] === true && $secondAcquire88['fencing_token'] === 2, 'new acquisition increments fencing generation');

$quarantine88 = $gate88->quarantine(
    'owner-alpha', $reqB88, 2, 'simulated worker interruption after dispatch', 'al27288-test', $now88
);
al27288Check($quarantine88['quarantined'] === true, 'ambiguous operation enters quarantine');
$blockedQuarantine88 = $gate88->acquire('owner-alpha', $reqA88, 'worker-c', 'al27288-test', $now88);
al27288Check($blockedQuarantine88['status'] === 'OWNER_GATE_QUARANTINED', 'quarantined owner cannot be automatically taken over');
$noExpiry88 = $gate88->inspect('owner-alpha');
al27288Check($noExpiry88['automatic_expiry_release'] === 'FORBIDDEN', 'wall-clock expiry never silently releases in-flight authority');

$staleCasRecord88 = $memory88->getRecord($first88['record_id']);
$staleCas88 = $memory88->compareAndSwapRecord(
    $first88['record_id'], 1, $staleCasRecord88['content'], 'stale_test_cas', 'al27288-test', null, $now88
);
al27288Check($staleCas88['status'] === 'CAS_VERSION_CONFLICT', 'Memory Core compare-and-swap rejects stale observed revision');

$reqCorrupt88 = 'r-' . hash('sha256', 'al27288-corrupt-owner');
$corruptGate88 = $gate88->acquire('owner-corrupt', $reqCorrupt88, 'worker-corrupt', 'al27288-test', $now88);
$corruptRecord88 = $memory88->getRecord($corruptGate88['record_id'], 1);
$corruptContent88 = $corruptRecord88['content'];
$corruptContent88['last_event']['previous_hash'] = str_repeat('f', 64);
$eventForHash88 = $corruptContent88['last_event'];
unset($eventForHash88['event_hash']);
$corruptEventHash88 = hash('sha256', MemoryRepository::encodeCanonical($eventForHash88));
$corruptContent88['last_event']['event_hash'] = $corruptEventHash88;
$corruptContent88['journal_head_hash'] = $corruptEventHash88;
$corruptJson88 = MemoryRepository::encodeCanonical($corruptContent88);
$corruptUpdate88 = $pdo88->prepare('UPDATE memory_record_versions SET content_json=:json,content_hash=:hash WHERE record_id=:id AND version_no=1');
$corruptUpdate88->execute([
    ':json' => $corruptJson88,
    ':hash' => hash('sha256', $corruptJson88),
    ':id' => $corruptGate88['record_id'],
]);
$corruptInspection88 = $gate88->inspect('owner-corrupt');
al27288Check($corruptInspection88['status'] === 'GATE_INTEGRITY_FAILURE', 'gate rejects a rehashed but broken predecessor event chain');

$reqNamespace88 = 'r-' . hash('sha256', 'al27288-namespace-owner');
$namespaceGate88 = $gate88->acquire('owner-namespace', $reqNamespace88, 'worker-namespace', 'al27288-test', $now88);
$namespaceId88 = $memory88->getRecord($namespaceGate88['record_id'], 1)['namespace_id'];
$renameNamespace88 = $pdo88->prepare('UPDATE memory_namespaces SET namespace_key=:key WHERE namespace_id=:id');
$renameNamespace88->execute([':key' => 'analysis/tampered_owner_namespace', ':id' => $namespaceId88]);
$namespaceInspection88 = $gate88->inspect('owner-namespace');
al27288Check($namespaceInspection88['status'] === 'GATE_INTEGRITY_FAILURE', 'gate rejects owner namespace substitution');

$reqR88 = 'r-' . hash('sha256', 'al27288-reconcile-request');
$gateR88 = $gate88->acquire('owner-reconcile', $reqR88, 'worker-reconcile', 'al27288-test', $now88);
al27288Check($gateR88['permitted'] === true, 'independent owner has independent gate');
$intentId88 = 'ORAI-' . hash('sha256', 'fixture-intent-88');
$outcomeId88 = 'ORAO-' . hash('sha256', $intentId88);
$gate88->transition('owner-reconcile', $reqR88, 1, 'GATE_ACQUIRED', 'BUDGET_RESERVED', [], 'al27288-test', $now88);
$gate88->transition('owner-reconcile', $reqR88, 1, 'BUDGET_RESERVED', 'CIRCUIT_AUTHORIZATION_STARTED', [], 'al27288-test', $now88);
$gate88->transition(
    'owner-reconcile', $reqR88, 1, 'CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED',
    ['attempt_intent_id' => $intentId88, 'attempt_outcome_id' => $outcomeId88],
    'al27288-test', $now88
);
$circuits88->authorize('owner-reconcile', $reqR88, 'al27288-test', $now88);
$gate88->transition('owner-reconcile', $reqR88, 1, 'CIRCUIT_AUTHORIZED', 'ATTEMPT_INTENT_COMMITTED', [
    'attempt_intent_id' => $intentId88, 'attempt_outcome_id' => $outcomeId88,
], 'al27288-test', $now88);
$gate88->transition('owner-reconcile', $reqR88, 1, 'ATTEMPT_INTENT_COMMITTED', 'REMOTE_CALL_STARTED', [], 'al27288-test', $now88);
$gate88->transition('owner-reconcile', $reqR88, 1, 'REMOTE_CALL_STARTED', 'ATTEMPT_OUTCOME_COMMITTED', [], 'al27288-test', $now88);

$intentContent88 = [
    'campaign_key' => hash('sha256', 'campaign-88'),
    'intent_id' => $intentId88,
    'attempt_no' => 1,
    'object_ref' => ['owner_id' => 'owner-reconcile', 'object_type' => 'derived_insight_dossier', 'stable_id' => 'DID-88', 'revision_id' => 1],
    'expected_content_hash' => str_repeat('a', 64),
];
$outcomeContent88 = [
    'campaign_key' => $intentContent88['campaign_key'],
    'intent_id' => $intentId88,
    'attempt_no' => 1,
    'object_ref' => $intentContent88['object_ref'],
    'expected_content_hash' => $intentContent88['expected_content_hash'],
    'decision' => 'SUCCEEDED',
    'diagnostic_code' => null,
];
$memory88->storeRecord([
    'record_id' => $intentId88, 'namespace' => BoundedResolutionAttemptController::MEMORY_NAMESPACE,
    'record_type' => BoundedResolutionAttemptController::INTENT_TYPE, 'logical_key' => 'fixture-intent-88',
    'title' => 'AL-272-88 fixture attempt intent', 'content' => $intentContent88,
    'status' => 'candidate', 'created_by' => 'al27288-test', 'created_at' => $now88,
]);
$memory88->storeRecord([
    'record_id' => $outcomeId88, 'namespace' => BoundedResolutionAttemptController::MEMORY_NAMESPACE,
    'record_type' => BoundedResolutionAttemptController::OUTCOME_TYPE, 'logical_key' => 'fixture-outcome-88',
    'title' => 'AL-272-88 fixture attempt outcome', 'content' => $outcomeContent88,
    'status' => 'candidate', 'created_by' => 'al27288-test', 'created_at' => $now88,
]);
$gate88->quarantine('owner-reconcile', $reqR88, 1, 'simulated crash after outcome commit', 'al27288-test', $now88);
$reconciled88 = $reconcile88->reconcile('owner-reconcile', 'al27288-reconciler', $now88);
al27288Check($reconciled88['status'] === 'ADMISSION_TRANSACTION_RECONCILED', 'verified immutable outcome completes circuit bookkeeping and releases gate');
al27288Check($reconciled88['network_call'] === 'NOT_PERFORMED', 'reconciliation never repeats remote read');
al27288Check($gate88->inspect('owner-reconcile')['gate_status'] === 'FREE', 'reconciled owner gate is released');
al27288Check($circuits88->hasRecordedOutcome('owner-reconcile', $reqR88), 'circuit outcome is recorded exactly once');

$reqUnknown88 = 'r-' . hash('sha256', 'al27288-unknown-request');
$gateUnknown88 = $gate88->acquire('owner-unknown', $reqUnknown88, 'worker-unknown', 'al27288-test', $now88);
$intentUnknown88 = 'ORAI-' . hash('sha256', 'unknown-intent-88');
$outcomeUnknown88 = 'ORAO-' . hash('sha256', $intentUnknown88);
$gate88->transition('owner-unknown', $reqUnknown88, 1, 'GATE_ACQUIRED', 'BUDGET_RESERVED', [], 'al27288-test', $now88);
$gate88->transition('owner-unknown', $reqUnknown88, 1, 'BUDGET_RESERVED', 'CIRCUIT_AUTHORIZATION_STARTED', [], 'al27288-test', $now88);
$gate88->transition('owner-unknown', $reqUnknown88, 1, 'CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED', [
    'attempt_intent_id' => $intentUnknown88, 'attempt_outcome_id' => $outcomeUnknown88,
], 'al27288-test', $now88);
$gate88->transition('owner-unknown', $reqUnknown88, 1, 'CIRCUIT_AUTHORIZED', 'ATTEMPT_INTENT_COMMITTED', [
    'attempt_intent_id' => $intentUnknown88, 'attempt_outcome_id' => $outcomeUnknown88,
], 'al27288-test', $now88);
$memory88->storeRecord([
    'record_id' => $intentUnknown88, 'namespace' => BoundedResolutionAttemptController::MEMORY_NAMESPACE,
    'record_type' => BoundedResolutionAttemptController::INTENT_TYPE, 'logical_key' => 'fixture-unknown-intent',
    'title' => 'AL-272-88 unknown outcome intent', 'content' => ['intent_id' => $intentUnknown88],
    'status' => 'candidate', 'created_by' => 'al27288-test', 'created_at' => $now88,
]);
$unknown88 = $reconcile88->reconcile('owner-unknown', 'al27288-reconciler', $now88);
al27288Check($unknown88['status'] === 'REMOTE_OUTCOME_UNKNOWN_OWNER_QUARANTINED', 'intent without outcome remains quarantined');
al27288Check($unknown88['automatic_replay'] === 'FORBIDDEN', 'unknown remote outcome never replays automatically');
al27288Check($gate88->inspect('owner-unknown')['gate_status'] === 'QUARANTINED', 'unknown remote outcome keeps owner unavailable');

echo "AL-272-88 Owner In-Flight Gate and Reconciliation: PASS (26 assertions)\n";
