<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptCommitmentProtocol;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-99 FAIL: ' . $message);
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

$contractId = str_repeat('d', 32);
$claims = [
    'contract_id' => $contractId,
    'operation_id' => 'operation-al27299-001',
    'created_at' => '2026-12-22T00:00:00Z',
    'origin' => [
        'record_id' => 'origin-al27299-001',
        'version_no' => 1,
        'content_hash' => hash('sha256', 'origin'),
    ],
    'human_approval' => [
        'ledger_id' => 'EXP-AL27299-001',
        'event_id' => 'approval-event-al27299',
        'event_hash' => hash('sha256', 'approval-event'),
        'decision_id' => str_repeat('a', 32),
        'decision' => 'APPROVE',
        'approval_status' => 'APPROVED_REVOCATION_UNCHECKED',
        'subject_id' => 'person:reviewer',
        'approval_record_hash' => hash('sha256', 'approval-record'),
        'execution_authorized' => false,
    ],
    'expected_receipt' => [
        'record_id' => 'receipt-al27299-001',
        'version_no' => 1,
    ],
    'participants' => [[
        'record_id' => 'participant-al27299-001',
        'before_version' => 1,
        'after_version' => 2,
        'expected_content_hash' => hash('sha256', 'participant-after'),
    ]],
    'expected_events' => [[
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'participant-al27299-001',
        'actor_id' => 'fixture:operator',
        'reason' => 'AL27299_FIXTURE',
        'payload' => [
            'expected_version' => 1,
            'new_version' => 2,
            'content_hash' => hash('sha256', 'participant-after'),
        ],
    ]],
];

$intent = RecoveryReceiptCommitmentProtocol::createIntentCommitment($claims);
$assert($intent['registration_event_id'] === 'RECOVERY-MANIFEST-' . $contractId, 'registration event ID must be deterministically derivable before final contract sealing');
$assert(strlen($intent['intent_hash']) === 64, 'pre-receipt intent commitment must be SHA-256');

$receiptBase = [
    'receipt_type' => 'MEMORY_ATOMIC_OPERATION',
    'operation_id' => $claims['operation_id'],
    'participant_results' => [[
        'record_id' => 'participant-al27299-001',
        'version_no' => 2,
        'content_hash' => hash('sha256', 'participant-after'),
    ]],
];
$sealedReceipt = RecoveryReceiptCommitmentProtocol::sealReceiptContent($receiptBase, $intent);
$binding = $sealedReceipt['content']['receipt_binding'];
$assert(($binding['contract_id'] ?? null) === $contractId, 'Receipt content must bind contract ID');
$assert(($binding['intent_hash'] ?? null) === $intent['intent_hash'], 'Receipt content must bind pre-receipt intent hash');
$assert(($binding['registration_event_id'] ?? null) === $intent['registration_event_id'], 'Receipt content must bind deterministic registration event ID');
$assert(!array_key_exists('contract_hash', $binding), 'Receipt content must not contain final contract hash and create a cycle');
$assert(!array_key_exists('registration_event_hash', $binding), 'Receipt content must not contain future registration event hash and create a cycle');

$verifiedReceipt = RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
    $sealedReceipt['content'],
    $sealedReceipt['content_hash'],
    $intent
);
$assert(($verifiedReceipt['valid'] ?? false) === true, 'Receipt binding and canonical hash must verify');

$mutatedReceipt = $sealedReceipt['content'];
$mutatedReceipt['participant_results'][0]['version_no'] = 3;
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyReceiptContent($mutatedReceipt, $sealedReceipt['content_hash'], $intent),
    'AL27299_RECEIPT_CONTENT_HASH_MISMATCH'
), 'Receipt content mutation must be rejected');

$wrongIntent = $intent;
$wrongIntent['intent_hash'] = str_repeat('f', 64);
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyReceiptContent($sealedReceipt['content'], $sealedReceipt['content_hash'], $wrongIntent),
    'AL27299_INTENT_COMMITMENT_INVALID'
), 'mutated intent commitment must be rejected');

$overrideRejected = $throws(
    static fn() => RecoveryReceiptCommitmentProtocol::bindReceiptContent(['receipt_binding' => ['caller' => 'override']], $intent),
    'AL27299_RECEIPT_BINDING_RESERVED_FIELD'
);
$assert($overrideRejected, 'caller must not override reserved receipt binding');

$finalClaims = $claims;
$finalClaims['expected_receipt']['content_hash'] = $sealedReceipt['content_hash'];
$contract = RecoveryReceiptManifestContract::create($finalClaims);
$rebuiltIntent = RecoveryReceiptCommitmentProtocol::rebuildIntentCommitment($contract);
$assert($rebuiltIntent['intent_hash'] === $intent['intent_hash'], 'final contract must reproduce the pre-receipt intent hash');

$proof = [
    'ledger_id' => 'EXP-AL27299-001',
    'registration_event_id' => $intent['registration_event_id'],
    'registration_event_hash' => hash('sha256', 'AL182 registration event'),
    'contract_id' => $contract['contract_id'],
    'contract_hash' => $contract['contract_hash'],
    'operation_id' => $contract['operation_id'],
];
$verifiedProof = RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($proof, $contract);
$assert(($verifiedProof['valid'] ?? false) === true, 'external AL-182 proof must bind final contract identity and hash');
$assert($verifiedProof['registration_event_hash'] === $proof['registration_event_hash'], 'registration event hash must remain available as external proof');

$wrongProof = $proof;
$wrongProof['ledger_id'] = 'EXP-AL27299-OTHER';
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($wrongProof, $contract),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH'
), 'registration proof must belong to the contract approval ledger');

$wrongProof = $proof;
$wrongProof['registration_event_id'] .= '-SUBSTITUTED';
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($wrongProof, $contract),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH'
), 'substituted registration event ID must be rejected');

$wrongProof = $proof;
$wrongProof['contract_hash'] = str_repeat('f', 64);
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($wrongProof, $contract),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH'
), 'substituted final contract hash must be rejected');

$wrongProof = $proof;
$wrongProof['operation_id'] = 'another-operation';
$assert($throws(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($wrongProof, $contract),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH'
), 'substituted operation ID must be rejected');

echo 'AL-272-99 PASS assertions=' . $assertions . PHP_EOL;
