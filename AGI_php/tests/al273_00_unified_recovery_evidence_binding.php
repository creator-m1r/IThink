<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptCommitmentProtocol;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;
use IThink\AgiPhp\Memory\UnifiedRecoveryEvidenceBinding;

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-00 FAIL: ' . $message);
    }
};
$throws = static function (callable $call, string $expectedCode): bool {
    try {
        $call();
    } catch (Throwable $error) {
        return $error->getMessage() === $expectedCode;
    }
    return false;
};

$participantContent = ['temperature' => 21.5, 'status' => 'verified'];
$participantHash = hash('sha256', MemoryRepository::encodeCanonical($participantContent));
$claims = [
    'contract_id' => str_repeat('e', 32),
    'operation_id' => 'operation-al27300-001',
    'created_at' => '2026-12-22T00:00:00Z',
    'origin' => [
        'record_id' => 'origin-al27300-001',
        'version_no' => 4,
        'content_hash' => hash('sha256', 'origin-revision-four'),
    ],
    'human_approval' => [
        'ledger_id' => 'EXP-AL27300-001',
        'event_id' => 'approval-event-al27300',
        'event_hash' => hash('sha256', 'approval-event'),
        'decision_id' => str_repeat('a', 32),
        'decision' => 'APPROVE',
        'approval_status' => 'APPROVED_REVOCATION_UNCHECKED',
        'subject_id' => 'person:reviewer',
        'approval_record_hash' => hash('sha256', 'approval-record'),
        'execution_authorized' => false,
    ],
    'expected_receipt' => [
        'record_id' => 'receipt-al27300-001',
        'version_no' => 1,
    ],
    'participants' => [[
        'record_id' => 'participant-al27300-001',
        'before_version' => 7,
        'after_version' => 8,
        'expected_content_hash' => $participantHash,
    ]],
    'expected_events' => [[
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'participant-al27300-001',
        'actor_id' => 'fixture:operator',
        'reason' => 'AL27300_FIXTURE',
        'payload' => ['new_version' => 8, 'content_hash' => $participantHash],
    ]],
];

$intent = RecoveryReceiptCommitmentProtocol::createIntentCommitment($claims);
$receiptContent = RecoveryReceiptCommitmentProtocol::bindReceiptContent([
    'operation_id' => $claims['operation_id'],
    'outcome' => 'COMMITTED',
    'participant_results' => [[
        'record_id' => 'participant-al27300-001',
        'version_no' => 8,
        'content_hash' => $participantHash,
    ]],
], $intent);
$receiptHash = hash('sha256', MemoryRepository::encodeCanonical($receiptContent));
$claims['expected_receipt']['content_hash'] = $receiptHash;
$contract = RecoveryReceiptManifestContract::create($claims);

$registration = [
    'status' => 'AL27298_REGISTERED_CONTRACT_VERIFIED',
    'ledger_id' => 'EXP-AL27300-001',
    'registration_event_id' => $intent['registration_event_id'],
    'registration_event_hash' => hash('sha256', 'registered-event-hash'),
    'registration_sequence' => 19,
    'contract_id' => $contract['contract_id'],
    'contract_hash' => $contract['contract_hash'],
    'operation_id' => $contract['operation_id'],
    'contract' => $contract,
    'execution_authorized' => false,
    'automatic_replay' => 'FORBIDDEN',
    'release_authority' => 'NONE',
];

$rebuiltIntent = UnifiedRecoveryEvidenceBinding::verifyRegisteredIntent($registration);
$assert($rebuiltIntent['intent_hash'] === $intent['intent_hash'], 'registered contract must reproduce exact pre-Receipt intent');
$assert($rebuiltIntent['registration_event_id'] === $registration['registration_event_id'], 'registered proof must preserve deterministic AL-182 event identity');

$snapshot = [
    'snapshot_id' => hash('sha256', 'snapshot-al27300'),
    'database_identity' => 'memory-core-fixture-al27300',
    'consistent' => true,
    'expected_receipt' => $contract['expected_receipt'],
    'receipt' => [
        'record_id' => $contract['expected_receipt']['record_id'],
        'version_no' => $contract['expected_receipt']['version_no'],
        'content_hash' => $receiptHash,
        'content' => $receiptContent,
    ],
    'participants' => [[
        'record_id' => 'participant-al27300-001',
        'before_version' => 7,
        'after_version' => 8,
        'exact_version' => [
            'version_no' => 8,
            'content_hash' => $participantHash,
            'content' => $participantContent,
        ],
    ]],
    'expected_events' => $contract['expected_events'],
    'observed_events' => [],
];

$evidence = UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $snapshot);
$assert(($evidence['valid'] ?? false) === true, 'exact registered intent and Receipt snapshot must bind');
$assert($evidence['contract_hash'] === $contract['contract_hash'], 'evidence must expose exact final contract hash');
$assert($evidence['intent_hash'] === $intent['intent_hash'], 'evidence must expose reconstructed intent hash');
$assert($evidence['receipt_content_hash'] === $receiptHash, 'evidence must expose exact Receipt content hash');
$assert($evidence['verified_participant_count'] === 1, 'contract participant evidence must be verified');
$assert($evidence['verified_event_count'] === 1, 'contract expected event manifest must be verified');

$mutatedRegistration = $registration;
$mutatedRegistration['registration_event_id'] .= '-SUBSTITUTED';
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyRegisteredIntent($mutatedRegistration),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH'
), 'substituted registration event ID must be rejected');

$mutatedRegistration = $registration;
$mutatedRegistration['contract_hash'] = str_repeat('f', 64);
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyRegisteredIntent($mutatedRegistration),
    'AL27300_REGISTRATION_CONTRACT_IDENTITY_MISMATCH'
), 'substituted registered contract hash must be rejected');

$mutatedRegistration = $registration;
$mutatedRegistration['execution_authorized'] = true;
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyRegisteredIntent($mutatedRegistration),
    'AL27300_REGISTRATION_RESULT_INVALID'
), 'registration must never be promoted into execution authorization');

$wrongIntent = $rebuiltIntent;
$wrongIntent['intent_hash'] = str_repeat('f', 64);
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $wrongIntent, $snapshot),
    'AL27300_INTENT_CONTRACT_MISMATCH'
), 'Receipt verifier must independently bind intent commitment to final contract');

$mutatedSnapshot = $snapshot;
$mutatedSnapshot['receipt']['content']['participant_results'][0]['version_no'] = 9;
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $mutatedSnapshot),
    'AL27299_RECEIPT_CONTENT_HASH_MISMATCH'
), 'Receipt content mutation must be rejected');

$mutatedSnapshot = $snapshot;
$mutatedSnapshot['receipt']['content']['receipt_binding']['intent_hash'] = str_repeat('f', 64);
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $mutatedSnapshot),
    'AL27299_RECEIPT_INTENT_BINDING_MISMATCH'
), 'substituted intent binding must be rejected');

$mutatedSnapshot = $snapshot;
$mutatedSnapshot['receipt']['record_id'] = 'another-receipt';
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $mutatedSnapshot),
    'AL27300_RECEIPT_IDENTITY_OR_HASH_MISMATCH'
), 'substituted Receipt identity must be rejected');

$mutatedSnapshot = $snapshot;
$mutatedSnapshot['participants'][0]['exact_version']['content']['temperature'] = 99;
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $mutatedSnapshot),
    'RECOVERY_MANIFEST_OBSERVED_PARTICIPANT_CONTENT_MISMATCH:participant-al27300-001'
), 'substituted participant revision must be rejected');

$mutatedSnapshot = $snapshot;
$mutatedSnapshot['expected_events'][0]['payload']['new_version'] = 99;
$assert($throws(
    static fn() => UnifiedRecoveryEvidenceBinding::verifyCommittedSnapshot($contract, $rebuiltIntent, $mutatedSnapshot),
    'RECOVERY_MANIFEST_SNAPSHOT_EVENT_MANIFEST_MISMATCH'
), 'substituted expected event descriptor must be rejected');

echo 'AL-273-00 PASS assertions=' . $assertions . PHP_EOL;
