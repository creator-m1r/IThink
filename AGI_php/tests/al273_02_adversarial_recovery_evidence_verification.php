<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/fixtures/al273_02_signed_recovery_fixture.php';

use IThink\AgiPhp\Memory\RecoveryReceiptCommitmentProtocol;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestProvenanceVerifier;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestRegistry;

if (!extension_loaded('pdo_sqlite') || !extension_loaded('sodium')) {
    throw new RuntimeException('AL27302_TEST_PREREQUISITE_MISSING:pdo_sqlite,sodium');
}

$fixture = al27302CreateSignedFixture();
$pdo = $fixture['pdo'];
$contract = $fixture['contract'];
$claims = $fixture['claims'];
$rootPublic = $fixture['root_public'];
$experimentId = $fixture['experiment_id'];
$registered = $fixture['registered'];

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-02 FAIL: ' . $message);
    }
};
$expectFailure = static function (callable $action, string $expectedCode, string $message) use ($assert): void {
    try {
        $action();
    } catch (Throwable $error) {
        $assert($error->getMessage() === $expectedCode, $message . ' (unexpected failure code: ' . $error->getMessage() . ')');
        return;
    }
    $assert(false, $message . ' (tampering was accepted)');
};

$resolved = RecoveryReceiptManifestRegistry::assertRegistered(
    $pdo,
    $experimentId,
    $contract['contract_id'],
    $contract['contract_hash'],
    $contract['operation_id']
);
$assert(($resolved['contract'] ?? null) === $contract, 'untampered exact registration must resolve');

$expectFailure(
    static fn() => RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo, $experimentId, $contract['contract_id'], str_repeat('f', 64), $contract['operation_id']
    ),
    'AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH',
    'substituted contract hash must be rejected'
);

$expectFailure(
    static fn() => RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo, $experimentId, $contract['contract_id'], $contract['contract_hash'], 'operation-substituted'
    ),
    'AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH',
    'substituted operation identity must be rejected'
);

$changedClaims = $claims;
$changedClaims['participants'][0]['expected_content_hash'] = str_repeat('f', 64);
$changedContract = RecoveryReceiptManifestContract::create($changedClaims);
$expectFailure(
    static fn() => RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo,
        $experimentId,
        $changedContract['contract_id'],
        $changedContract['contract_hash'],
        $changedContract['operation_id']
    ),
    'AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH',
    'a validly resealed but unregistered contract must not replace the registered contract'
);

// Corrupt the mutable head checkpoint, verify that the hash chain no longer
// authenticates the local history, then restore the exact original checkpoint.
$pdo->exec('PRAGMA query_only = OFF');
$headQuery = $pdo->prepare('SELECT head_hash FROM memory_experiment_event_heads WHERE experiment_id = :id');
$headQuery->execute([':id' => $experimentId]);
$originalHead = (string) $headQuery->fetchColumn();
$assert(preg_match('/\A[a-f0-9]{64}\z/', $originalHead) === 1, 'fixture must expose a valid original AL-182 head hash');
$headUpdate = $pdo->prepare('UPDATE memory_experiment_event_heads SET head_hash = :hash WHERE experiment_id = :id');
$headUpdate->execute([':hash' => str_repeat('f', 64), ':id' => $experimentId]);
$expectFailure(
    static fn() => RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo, $experimentId, $contract['contract_id'], $contract['contract_hash'], $contract['operation_id']
    ),
    'AL27298_LEDGER_INTEGRITY_NOT_VERIFIED',
    'altered AL-182 head checkpoint must invalidate registration lookup'
);
$headUpdate->execute([':hash' => $originalHead, ':id' => $experimentId]);
$resolvedAgain = RecoveryReceiptManifestRegistry::assertRegistered(
    $pdo,
    $experimentId,
    $contract['contract_id'],
    $contract['contract_hash'],
    $contract['operation_id']
);
$assert(($resolvedAgain['status'] ?? null) === 'AL27298_REGISTERED_CONTRACT_VERIFIED', 'restoring the exact checkpoint must restore local consistency');

$intent = RecoveryReceiptCommitmentProtocol::createIntentCommitment($claims);
$sealedReceipt = RecoveryReceiptCommitmentProtocol::sealReceiptContent([
    'operation_id' => $contract['operation_id'],
    'outcome' => 'COMMITTED',
    'details' => ['participant_count' => 1],
], $intent);
$verifiedReceipt = RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
    $sealedReceipt['content'],
    $sealedReceipt['content_hash'],
    $intent
);
$assert(($verifiedReceipt['valid'] ?? false) === true, 'original Receipt binding and canonical hash must verify');

$tamperedReceipt = $sealedReceipt['content'];
$tamperedReceipt['details']['participant_count'] = 2;
$expectFailure(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
        $tamperedReceipt, $sealedReceipt['content_hash'], $intent
    ),
    'AL27299_RECEIPT_CONTENT_HASH_MISMATCH',
    'Receipt mutation with stale committed hash must be rejected'
);

$tamperedBinding = $sealedReceipt['content'];
$tamperedBinding['receipt_binding']['intent_hash'] = str_repeat('a', 64);
$expectFailure(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
        $tamperedBinding,
        hash('sha256', IThink\AgiPhp\Memory\MemoryRepository::encodeCanonical($tamperedBinding)),
        $intent
    ),
    'AL27299_RECEIPT_INTENT_BINDING_MISMATCH',
    'Receipt binding substitution must be rejected even when attacker recomputes content hash'
);

$proof = [
    'ledger_id' => $experimentId,
    'registration_event_id' => $registered['event_id'],
    'registration_event_hash' => $registered['event_hash'],
    'contract_id' => $contract['contract_id'],
    'contract_hash' => $contract['contract_hash'],
    'operation_id' => $contract['operation_id'],
];
$proofResult = RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($proof, $contract);
$assert(($proofResult['valid'] ?? false) === true, 'exact registration proof must verify structurally');
$badProof = $proof;
$badProof['operation_id'] = 'operation-forged';
$expectFailure(
    static fn() => RecoveryReceiptCommitmentProtocol::verifyRegistrationProof($badProof, $contract),
    'AL27299_REGISTRATION_PROOF_BINDING_MISMATCH',
    'registration proof operation substitution must be rejected'
);

$wrongOriginClaims = $claims;
$wrongOriginClaims['contract_id'] = str_repeat('d', 32);
$wrongOriginClaims['origin']['content_hash'] = str_repeat('e', 64);
$wrongOriginContract = RecoveryReceiptManifestContract::create($wrongOriginClaims);
$expectFailure(
    static fn() => RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo, 'sqlite-al27298-test-db', $wrongOriginContract, base64_encode($rootPublic)
    ),
    'RECOVERY_PROVENANCE_ORIGIN_CONTENT_HASH_MISMATCH',
    'origin digest substitution must be rejected'
);

$pdo->exec('PRAGMA query_only = OFF');
$wrongApprovalClaims = $claims;
$wrongApprovalClaims['contract_id'] = str_repeat('d', 32);
$wrongApprovalClaims['human_approval']['event_hash'] = str_repeat('f', 64);
$wrongApprovalContract = RecoveryReceiptManifestContract::create($wrongApprovalClaims);
$expectFailure(
    static fn() => RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo, 'sqlite-al27298-test-db', $wrongApprovalContract, base64_encode($rootPublic)
    ),
    'RECOVERY_PROVENANCE_APPROVAL_BINDING_MISMATCH:event_hash',
    'approval event substitution must be rejected'
);

$duplicateParticipantClaims = $claims;
$duplicateParticipantClaims['participants'][] = $duplicateParticipantClaims['participants'][0];
$expectFailure(
    static fn() => RecoveryReceiptManifestContract::create($duplicateParticipantClaims),
    'RECOVERY_MANIFEST_RECORD_IDENTITY_OVERLAP:participant',
    'duplicate participant identity must be rejected during contract sealing'
);

$duplicateEventClaims = $claims;
$duplicateEventClaims['expected_events'][] = $duplicateEventClaims['expected_events'][0];
$expectFailure(
    static fn() => RecoveryReceiptManifestContract::create($duplicateEventClaims),
    'RECOVERY_MANIFEST_EVENT_IDENTITY_DUPLICATED',
    'duplicate expected event descriptor must be rejected during contract sealing'
);

$overlapReceiptClaims = $claims;
$overlapReceiptClaims['expected_receipt']['record_id'] = $overlapReceiptClaims['participants'][0]['record_id'];
$expectFailure(
    static fn() => RecoveryReceiptManifestContract::create($overlapReceiptClaims),
    'RECOVERY_MANIFEST_RECORD_IDENTITY_OVERLAP:receipt',
    'Receipt and participant identity overlap must be rejected'
);

$pdo->exec('PRAGMA query_only = ON');

echo json_encode([
    'test' => 'AL-273-02 Adversarial Recovery Evidence Verification',
    'status' => 'AUTHORED_NOT_EXECUTED',
    'assertions' => $assertions,
    'cases' => [
        'exact_registration_resolution' => true,
        'contract_hash_substitution' => true,
        'operation_identity_substitution' => true,
        'validly_resealed_unregistered_contract' => true,
        'ledger_head_checkpoint_tampering_and_restore' => true,
        'receipt_content_mutation' => true,
        'receipt_binding_mutation_with_recomputed_hash' => true,
        'registration_proof_substitution' => true,
        'origin_digest_substitution' => true,
        'approval_event_substitution' => true,
    ],
    'not_covered_yet' => [
        'persistent_database_truncation_with_external_checkpoint',
        'committed_snapshot_participant_advance',
        'duplicate_memory_event_candidates',
        'WAL_reopen_cycles',
        'fault_injection_at_each_snapshot_query',
    ],
    'runtime_execution' => 'NOT_RUN',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
