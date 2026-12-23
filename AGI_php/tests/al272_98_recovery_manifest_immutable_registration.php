<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\HumanApprovalRecord;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestProvenanceVerifier;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestRegistry;
use IThink\AgiPhp\ReplayPlanValidator;

if (!extension_loaded('sodium') || !extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('AL27298_TEST_PREREQUISITE_MISSING:sodium,pdo_sqlite');
}

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-98 FAIL: ' . $message);
    }
};
$hash = static fn(array $value): string => hash('sha256', MemoryRepository::encodeCanonical($value));

$memorySchema = file_get_contents(__DIR__ . '/../../database/schema/001_memory_core.sql');
$ledgerSchema = file_get_contents(__DIR__ . '/../../database/schema/009_experiment_event_ledger.sql');
if (!is_string($memorySchema) || trim($memorySchema) === ''
    || !is_string($ledgerSchema) || trim($ledgerSchema) === '') {
    throw new RuntimeException('AL27298_TEST_SCHEMA_MISSING');
}

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($memorySchema);
$pdo->exec($ledgerSchema);

$memory = new MemoryRepository($pdo);
$originContent = [
    'operation_plan' => 'AL27298_SYNTHETIC_ORIGIN',
    'operation_id' => 'operation-al27298-001',
    'intent' => ['record-a' => ['from' => 1, 'to' => 2]],
];
$origin = $memory->storeRecord([
    'record_id' => 'origin-al27298-001',
    'namespace' => 'provenance-fixtures',
    'record_type' => 'operation_plan',
    'logical_key' => 'operation-al27298-001',
    'title' => 'Synthetic AL-272-98 operation origin',
    'content' => $originContent,
    'created_by' => 'fixture',
    'change_reason' => 'AL27298_SYNTHETIC_FIXTURE',
]);
$originHash = $hash($originContent);
$assert(($origin['record_id'] ?? null) === 'origin-al27298-001', 'origin fixture must be stored');
$assert(($origin['content_hash'] ?? null) === $originHash, 'origin fixture hash must use Memory Core canonical content');

$ledger = new ExperimentEventLedger($pdo);
$experimentId = 'EXP-AL27298-001';
$now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
$nowText = $now->format('Y-m-d\TH:i:s\Z');
$created = $ledger->createExperiment(
    $experimentId,
    $now->modify('-60 seconds')->format('Y-m-d\TH:i:s\Z'),
    'fixture:system',
    'Create AL-272-98 provenance fixture',
    ['id' => 'HYP-AL27298-001', 'version' => '1'],
    ['id' => 'PROTOCOL-AL27298-001', 'version' => '1'],
    'EV-AL27298-REGISTERED'
);
$assert(($created['status'] ?? null) === 'AL182_EXPERIMENT_CREATED', 'AL-182 fixture stream must be created');

$workflow = ['workflow_id' => 'WF-AL27298-001', 'definition_sha256' => hash('sha256', 'workflow-al27298')];
$request = [
    'schema_id' => 'ithink.independent-replay-request',
    'schema_version' => '1.0.0',
    'request_id' => 'IRR-AL27298-001',
    'experiment_id' => $experimentId,
    'human_approval_required' => true,
    'workflow' => $workflow,
    'original_record' => [
        'workflow_id' => $workflow['workflow_id'],
        'workflow_sha256' => $workflow['definition_sha256'],
    ],
    'execution_authorized' => false,
    'workflow_executed' => false,
    'replay_attempted' => false,
];
$request['request_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($request));
$targetHash = hash('sha256', 'target-manifest-al27298');
$report = [
    'schema_id' => 'ithink.replay-node-admission',
    'schema_version' => '1.0.0',
    'gate_version' => 'AL-256-PHP-0.1.0',
    'status' => 'AL256_ADMISSION_ASSESSED',
    'request_sha256' => $request['request_sha256'],
    'target_environment_id' => 'ENV-AL27298',
    'target_manifest_sha256' => $targetHash,
    'admission_status' => 'HUMAN_REVIEW_REQUIRED',
    'human_approval' => ['required' => true, 'decision' => 'NOT_RECORDED', 'authorization_granted' => false, 'signature_verified' => false],
    'approval_request' => [
        'schema_id' => 'ithink.replay-human-review-request',
        'schema_version' => '1.0.0',
        'request_sha256' => $request['request_sha256'],
        'target_environment_id' => 'ENV-AL27298',
        'target_manifest_sha256' => $targetHash,
        'allowed_decisions' => ['APPROVE', 'REJECT', 'REQUEST_MORE_EVIDENCE'],
        'execution_authorized' => false,
    ],
    'claims' => [
        'source_request_reverified' => true,
        'workflow_executed' => false,
        'human_authorization_granted' => false,
        'reproduction_established' => false,
    ],
];
$report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));

$rootPair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootPair);
$rootPublic = sodium_crypto_sign_publickey($rootPair);
$signerPair = sodium_crypto_sign_keypair();
$signerSecret = sodium_crypto_sign_secretkey($signerPair);
$signerPublic = sodium_crypto_sign_publickey($signerPair);
$certificateClaims = [
    'schema_id' => 'ithink.human-approval-certificate',
    'schema_version' => '1.0.0',
    'certificate_id' => 'CERT-AL27298-001',
    'subject_id' => 'person:reviewer-al27298',
    'key_id' => 'key:reviewer-al27298',
    'public_key_base64' => base64_encode($signerPublic),
    'roles' => ['REPLAY_APPROVER'],
    'permissions' => ['ithink.replay.approve'],
    'allowed_experiment_ids' => [$experimentId],
    'allowed_workflow_ids' => [$workflow['workflow_id']],
    'allowed_target_environment_ids' => ['ENV-AL27298'],
    'valid_from' => $now->modify('-60 seconds')->format('Y-m-d\TH:i:s\Z'),
    'valid_until' => $now->modify('+3600 seconds')->format('Y-m-d\TH:i:s\Z'),
];
$certificate = [
    'claims' => $certificateClaims,
    'signature_base64' => base64_encode(sodium_crypto_sign_detached(
        ReplayPlanValidator::canonicalJson($certificateClaims),
        $rootSecret
    )),
];
$decisionId = str_repeat('a', 32);
$decisionClaims = [
    'schema_id' => 'ithink.human-replay-decision',
    'schema_version' => '1.0.0',
    'decision_id' => $decisionId,
    'subject_id' => $certificateClaims['subject_id'],
    'key_id' => $certificateClaims['key_id'],
    'decision' => 'APPROVE',
    'issued_at' => $nowText,
    'expires_at' => $now->modify('+300 seconds')->format('Y-m-d\TH:i:s\Z'),
    'nonce' => bin2hex(random_bytes(32)),
    'reason' => 'Synthetic AL-272-98 approval fixture',
    'request_sha256' => $request['request_sha256'],
    'admission_report_sha256' => $report['report_sha256'],
    'target_manifest_sha256' => $targetHash,
    'target_environment_id' => 'ENV-AL27298',
    'experiment_id' => $experimentId,
    'workflow_id' => $workflow['workflow_id'],
    'workflow_sha256' => $workflow['definition_sha256'],
    'action' => 'INDEPENDENT_REPLAY_ONCE',
    'max_attempts' => 1,
];
$decisionEnvelope = [
    'claims' => $decisionClaims,
    'signature_base64' => base64_encode(sodium_crypto_sign_detached(
        ReplayPlanValidator::canonicalJson($decisionClaims),
        $signerSecret
    )),
];
$approvalRecorder = new HumanApprovalRecord($ledger, base64_encode($rootPublic));
$recorded = $approvalRecorder->verifyAndRecord([
    'admission_report' => $report,
    'replay_request' => $request,
    'signer_certificate' => $certificate,
    'decision_envelope' => $decisionEnvelope,
]);
$assert(($recorded['status'] ?? null) === 'AL257_HUMAN_DECISION_RECORDED', 'AL-257 must record the synthetic signed decision');
$assert(($recorded['execution_authorized'] ?? null) === false, 'AL-257 approval must not authorize execution');

$participantContent = ['planned_result' => 'revision-2'];
$participantHash = $hash($participantContent);
$claims = [
    'contract_id' => str_repeat('b', 32),
    'operation_id' => 'operation-al27298-001',
    'created_at' => $nowText,
    'origin' => [
        'record_id' => 'origin-al27298-001',
        'version_no' => 1,
        'content_hash' => $originHash,
    ],
    'human_approval' => [
        'ledger_id' => $experimentId,
        'event_id' => $decisionId,
        'event_hash' => $recorded['event']['event_hash'],
        'decision_id' => $decisionId,
        'decision' => 'APPROVE',
        'approval_status' => 'APPROVED_REVOCATION_UNCHECKED',
        'subject_id' => $certificateClaims['subject_id'],
        'approval_record_hash' => $recorded['approval_record_sha256'],
        'execution_authorized' => false,
    ],
    'expected_receipt' => [
        'record_id' => 'receipt-al27298-001',
        'version_no' => 1,
        'content_hash' => hash('sha256', 'receipt-content-fixture'),
    ],
    'participants' => [[
        'record_id' => 'participant-al27298-001',
        'before_version' => 1,
        'after_version' => 2,
        'expected_content_hash' => $participantHash,
    ]],
    'expected_events' => [[
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'participant-al27298-001',
        'actor_id' => 'fixture:operator',
        'reason' => 'AL27298_FIXTURE',
        'payload' => ['expected_version' => 1, 'new_version' => 2, 'content_hash' => $participantHash],
    ]],
];
$contract = RecoveryReceiptManifestContract::create($claims);
$verified = RecoveryReceiptManifestProvenanceVerifier::verify(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic)
);

$assert(($verified['status'] ?? null) === 'PROVENANCE_CRYPTOGRAPHIC_BINDINGS_VERIFIED_SCOPE_REVOCATION_AND_TRUSTED_TIME_PENDING', 'origin and signed approval provenance must be verified');
$assert(($verified['origin']['exact_revision_verified'] ?? null) === true, 'exact origin revision must be verified');
$assert(($verified['human_approval']['certificate_signature_verified'] ?? null) === true, 'root certificate signature must be reverified');
$assert(($verified['human_approval']['decision_signature_verified'] ?? null) === true, 'human decision signature must be reverified');
$assert(($verified['human_approval']['event_ledger_integrity_verified_local'] ?? null) === true, 'AL-182 local hash chain must be verified');
$assert(($verified['human_approval']['approval_scope_reexecution'] ?? null) === 'NOT_VERIFIED_ORIGINAL_AL255_AL256_BUNDLES_NOT_PRESENT', 'scope re-execution must remain explicitly unverified');
$assert(($verified['human_approval']['certificate_revocation_status'] ?? null) === 'UNKNOWN_NOT_CHECKED', 'missing certificate revocation service must remain unknown');
$assert(($verified['execution_authorized'] ?? null) === false, 'provenance verification must never authorize execution');
$assert(($verified['automatic_replay'] ?? null) === 'FORBIDDEN', 'provenance verification must never replay automatically');
$assert(($verified['release_authority'] ?? null) === 'NONE', 'provenance verification must never grant release authority');
$assert((int) $pdo->query('PRAGMA query_only')->fetchColumn() === 1, 'verifier must leave its dedicated connection read-only');



$pdo->exec('PRAGMA query_only = OFF');
$registered = RecoveryReceiptManifestRegistry::register(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic),
    'fixture:manifest-registrar',
    'Register sealed recovery manifest before any operation execution',
    $now->modify('+1 seconds')->format('Y-m-d\TH:i:s\Z')
);
$assert(($registered['status'] ?? null) === RecoveryReceiptManifestRegistry::STATUS_REGISTERED, 'manifest must be appended to AL-182 before execution');
$assert(($registered['contract_hash'] ?? null) === $contract['contract_hash'], 'registration must bind exact contract hash');
$assert(($registered['execution_authorized'] ?? null) === false, 'registration must not authorize execution');

$resolved = RecoveryReceiptManifestRegistry::assertRegistered(
    $pdo,
    $experimentId,
    $contract['contract_id'],
    $contract['contract_hash'],
    $contract['operation_id']
);
$assert(($resolved['status'] ?? null) === 'AL27298_REGISTERED_CONTRACT_VERIFIED', 'executor lookup must resolve exact registered contract');
$assert($resolved['contract'] === $contract, 'executor lookup must return exact registered contract structure');
$assert(($resolved['release_authority'] ?? 'NONE') === 'NONE', 'registration lookup must not grant release authority');

$registeredAgain = RecoveryReceiptManifestRegistry::register(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic),
    'fixture:manifest-registrar',
    'Idempotent registration retry',
    $now->modify('+2 seconds')->format('Y-m-d\TH:i:s\Z')
);
$assert(($registeredAgain['status'] ?? null) === RecoveryReceiptManifestRegistry::STATUS_ALREADY_REGISTERED, 'same contract registration must be idempotent');
$assert(($registeredAgain['event_hash'] ?? null) === ($registered['event_hash'] ?? null), 'idempotent registration must preserve original event identity');


$duplicateOperationClaims = $claims;
$duplicateOperationClaims['contract_id'] = str_repeat('c', 32);
$duplicateOperationContract = RecoveryReceiptManifestContract::create($duplicateOperationClaims);
$duplicateOperationRejected = false;
try {
    RecoveryReceiptManifestRegistry::register(
        $pdo,
        'sqlite-al27298-test-db',
        $duplicateOperationContract,
        base64_encode($rootPublic),
        'fixture:manifest-registrar',
        'Attempt duplicate operation identity',
        $now->modify('+3 seconds')->format('Y-m-d\TH:i:s\Z')
    );
} catch (Throwable $error) {
    $duplicateOperationRejected = $error->getMessage() === 'AL27298_CONTRACT_ID_OR_OPERATION_ID_ALREADY_BOUND';
}
$assert($duplicateOperationRejected, 'a different contract must not register the same operation_id');

$wrongHashRejected = false;
try {
    RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo,
        $experimentId,
        $contract['contract_id'],
        str_repeat('f', 64),
        $contract['operation_id']
    );
} catch (Throwable $error) {
    $wrongHashRejected = $error->getMessage() === 'AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH';
}
$assert($wrongHashRejected, 'executor lookup must reject a substituted contract hash');


$eventUpdateRejected = false;
try {
    $updateEvent = $pdo->prepare('UPDATE memory_experiment_events SET event_json = event_json WHERE event_id = :id');
    $updateEvent->execute([':id' => $registered['event_id']]);
} catch (Throwable) {
    $eventUpdateRejected = true;
}
$assert($eventUpdateRejected, 'AL-182 registration event must reject UPDATE');

$eventDeleteRejected = false;
try {
    $deleteEvent = $pdo->prepare('DELETE FROM memory_experiment_events WHERE event_id = :id');
    $deleteEvent->execute([':id' => $registered['event_id']]);
} catch (Throwable) {
    $eventDeleteRejected = true;
}
$assert($eventDeleteRejected, 'AL-182 registration event must reject DELETE');

$duplicateContractClaims = $claims;
$duplicateContractClaims['operation_id'] = 'operation-al27298-other';
$duplicateContractContract = RecoveryReceiptManifestContract::create($duplicateContractClaims);
$duplicateContractRejected = false;
try {
    RecoveryReceiptManifestRegistry::register(
        $pdo,
        'sqlite-al27298-test-db',
        $duplicateContractContract,
        base64_encode($rootPublic),
        'fixture:manifest-registrar',
        'Attempt duplicate contract identity',
        $now->modify('+4 seconds')->format('Y-m-d\TH:i:s\Z')
    );
} catch (Throwable $error) {
    $duplicateContractRejected = $error->getMessage() === 'AL27298_CONTRACT_ID_OR_OPERATION_ID_ALREADY_BOUND';
}
$assert($duplicateContractRejected, 'a different operation must not reuse a registered contract_id');

$pdo->exec('PRAGMA query_only = OFF');
$wrongEventClaims = $claims;
$wrongEventClaims['contract_id'] = str_repeat('c', 32);
$wrongEventClaims['human_approval']['event_hash'] = str_repeat('f', 64);
$wrongEventContract = RecoveryReceiptManifestContract::create($wrongEventClaims);
$wrongEventRejected = false;
try {
    RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo,
        'sqlite-al27298-test-db',
        $wrongEventContract,
        base64_encode($rootPublic)
    );
} catch (Throwable $error) {
    $wrongEventRejected = $error->getMessage() === 'RECOVERY_PROVENANCE_APPROVAL_BINDING_MISMATCH:event_hash';
}
$assert($wrongEventRejected, 'manifest must reject a different AL-182 approval event hash');

$pdo->exec('PRAGMA query_only = OFF');
$wrongOriginClaims = $claims;
$wrongOriginClaims['contract_id'] = str_repeat('d', 32);
$wrongOriginClaims['origin']['content_hash'] = str_repeat('e', 64);
$wrongOriginContract = RecoveryReceiptManifestContract::create($wrongOriginClaims);
$wrongOriginRejected = false;
try {
    RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo,
        'sqlite-al27298-test-db',
        $wrongOriginContract,
        base64_encode($rootPublic)
    );
} catch (Throwable $error) {
    $wrongOriginRejected = $error->getMessage() === 'RECOVERY_PROVENANCE_ORIGIN_CONTENT_HASH_MISMATCH';
}
$assert($wrongOriginRejected, 'manifest must reject an altered immutable origin digest');

echo json_encode([
    'test' => 'AL-272-98 Recovery Manifest Immutable Registration',
    'status' => 'AUTHORED_NOT_EXECUTED',
    'assertions' => $assertions,
    'runtime_execution' => 'NOT_RUN',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
