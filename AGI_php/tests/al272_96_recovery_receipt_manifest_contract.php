<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;
use RuntimeException;
use Throwable;

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-96 FAIL: ' . $message);
    }
};
$hash = static fn(array $value): string => hash('sha256', MemoryRepository::encodeCanonical($value));

$participantA = ['record_id' => 'record-a', 'before_version' => 4, 'after_version' => 5, 'expected_content_hash' => $hash(['value' => 'A5'])];
$participantB = ['record_id' => 'record-b', 'before_version' => 9, 'after_version' => 10, 'expected_content_hash' => $hash(['value' => 'B10'])];
$eventA = [
    'event_type' => 'MEMORY_RECORD_CAS_REVISED',
    'entity_type' => 'memory_record',
    'entity_id' => 'record-a',
    'actor_id' => 'operator-17',
    'reason' => 'AL27296_A',
    'payload' => ['expected_version' => 4, 'new_version' => 5, 'content_hash' => $participantA['expected_content_hash']],
];
$eventB = [
    'event_type' => 'MEMORY_RECORD_CAS_REVISED',
    'entity_type' => 'memory_record',
    'entity_id' => 'record-b',
    'actor_id' => 'operator-17',
    'reason' => 'AL27296_B',
    'payload' => ['expected_version' => 9, 'new_version' => 10, 'content_hash' => $participantB['expected_content_hash']],
];

$claims = [
    'contract_id' => str_repeat('a', 32),
    'operation_id' => 'operation-al27296-001',
    'created_at' => '2026-12-22T00:00:00Z',
    'origin' => [
        'record_id' => 'operation-plan-001',
        'version_no' => 3,
        'content_hash' => $hash(['plan' => 'immutable-origin']),
    ],
    'human_approval' => [
        'ledger_id' => 'experiment-ledger-01',
        'event_id' => 'approval-event-01',
        'event_hash' => str_repeat('b', 64),
        'decision_id' => str_repeat('c', 32),
        'decision' => 'APPROVE',
        'approval_status' => 'APPROVED_REVOCATION_UNCHECKED',
        'subject_id' => 'human-subject-17',
        'approval_record_hash' => str_repeat('d', 64),
        'execution_authorized' => false,
    ],
    'expected_receipt' => [
        'record_id' => 'receipt-al27296-001',
        'version_no' => 1,
        'content_hash' => $hash(['receipt' => 'bound-to-manifest']),
    ],
    'participants' => [$participantA, $participantB],
    'expected_events' => [$eventA, $eventB],
];

$contract = RecoveryReceiptManifestContract::create($claims);
$validation = RecoveryReceiptManifestContract::validate($contract);
$assert($validation['valid'] === true, 'created contract must validate');
$assert($validation['contract_id'] === $claims['contract_id'], 'contract identity must remain exact');
$assert($validation['operation_id'] === $claims['operation_id'], 'operation identity must remain exact');
$assert(strlen($contract['contract_hash']) === 64, 'contract hash must be SHA-256');
$assert($contract['schema_id'] === RecoveryReceiptManifestContract::SCHEMA_ID, 'schema identifier must be fixed');
$assert($contract['schema_version'] === '1.0.0', 'schema version must be explicit');

$readerManifest = RecoveryReceiptManifestContract::toReaderManifest($contract);
$assert(array_keys($readerManifest) === ['expected_receipt', 'participants', 'expected_events'], 'reader manifest must use exact AL-272-95 top-level shape');
$assert(count($readerManifest['participants']) === 2, 'reader manifest must preserve all participants');
$assert(!array_key_exists('expected_content_hash', $readerManifest['participants'][0]), 'reader adapter must not silently alter AL-272-95 participant schema');
$assert($readerManifest['expected_events'] === $claims['expected_events'], 'reader manifest must preserve exact event descriptors');

$binding = RecoveryReceiptManifestContract::receiptBinding($contract);
$assert($binding['manifest_contract_id'] === $contract['contract_id'], 'receipt binding must carry contract identity');
$assert($binding['manifest_contract_hash'] === $contract['contract_hash'], 'receipt binding must carry sealed contract hash');
$assert($binding['human_approval_event_hash'] === $claims['human_approval']['event_hash'], 'receipt binding must carry exact approval event hash');
$assert($binding['origin_content_hash'] === $claims['origin']['content_hash'], 'receipt binding must carry exact origin hash');

$snapshot = [
    'snapshot_id' => 'snapshot-al27296-001',
    'database_identity' => 'sqlite-test-database-01',
    'consistent' => true,
    'expected_receipt' => $claims['expected_receipt'],
    'participants' => [
        ['record_id' => 'record-b', 'before_version' => 9, 'after_version' => 10, 'current_version' => 10, 'exact_version' => ['version_no' => 10, 'content_hash' => $participantB['expected_content_hash'], 'content' => ['value' => 'B10']]],
        ['record_id' => 'record-a', 'before_version' => 4, 'after_version' => 5, 'current_version' => 5, 'exact_version' => ['version_no' => 5, 'content_hash' => $participantA['expected_content_hash'], 'content' => ['value' => 'A5']]],
    ],
    'expected_events' => [$eventA, $eventB],
];
$evidence = RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $snapshot);
$assert($evidence['valid'] === true, 'snapshot evidence must validate against contract');
$assert($evidence['verified_participant_count'] === 2, 'all exact participant hashes must be verified independent of order');
$assert($evidence['verified_event_count'] === 2, 'all expected event descriptors must be preserved');

$tampered = $contract;
$tampered['participants'][0]['expected_content_hash'] = str_repeat('e', 64);
$thrown = false;
try {
    RecoveryReceiptManifestContract::validate($tampered);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_CONTRACT_HASH_MISMATCH';
}
$assert($thrown, 'post-seal contract mutation must fail hash validation');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['human_approval' => array_merge($claims['human_approval'], ['execution_authorized' => true])]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_HUMAN_APPROVAL_NOT_ACCEPTABLE';
}
$assert($thrown, 'human approval reference must never imply execution authorization');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['participants' => [$participantA, array_merge($participantB, ['record_id' => 'receipt-al27296-001'])]]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_RECORD_IDENTITY_OVERLAP:receipt';
}
$assert($thrown, 'receipt record cannot also be a participant');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['participants' => [$participantA, $participantA]]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_RECORD_IDENTITY_OVERLAP:participant';
}
$assert($thrown, 'duplicate participant identity must be rejected');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['expected_events' => [$eventA, $eventA]]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_EVENT_IDENTITY_DUPLICATED';
}
$assert($thrown, 'duplicate expected event identity must be rejected');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['created_at' => '2026-12-22T00:00:00+00:00']));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_CREATED_AT_INVALID';
}
$assert($thrown, 'contract creation time must use canonical UTC representation');

$badSnapshot = $snapshot;
$badSnapshot['participants'][0]['exact_version']['content_hash'] = str_repeat('f', 64);
$thrown = false;
try {
    RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $badSnapshot);
} catch (Throwable $error) {
    $thrown = str_starts_with($error->getMessage(), 'RECOVERY_MANIFEST_EXPECTED_PARTICIPANT_HASH_MISMATCH:');
}
$assert($thrown, 'observed historical revision must match the precommitted content hash');

$badSnapshot = $snapshot;
$badSnapshot['expected_events'][0]['reason'] = 'altered-after-contract';
$thrown = false;
try {
    RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $badSnapshot);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_SNAPSHOT_EVENT_MANIFEST_MISMATCH';
}
$assert($thrown, 'snapshot event manifest must be identical to sealed contract');

$badSnapshot = $snapshot;
$badSnapshot['participants'][1]['exact_version']['content'] = ['value' => 'tampered'];
$thrown = false;
try {
    RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $badSnapshot);
} catch (Throwable $error) {
    $thrown = str_starts_with($error->getMessage(), 'RECOVERY_MANIFEST_OBSERVED_PARTICIPANT_CONTENT_MISMATCH:');
}
$assert($thrown, 'stored historical content must hash to precommitted participant digest');

$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, ['expected_events' => array_fill(0, 1001, $eventA)]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_EVENTS_INVALID';
}
$assert($thrown, 'event manifest must be bounded before sealing');


$thrown = false;
try {
    RecoveryReceiptManifestContract::create(array_merge($claims, [
        'origin' => array_merge($claims['origin'], ['record_id' => 'receipt-al27296-001']),
    ]));
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_ORIGIN_RECEIPT_IDENTITY_OVERLAP';
}
$assert($thrown, 'origin record cannot be the receipt record');

$badSnapshot = $snapshot;
$badSnapshot['consistent'] = false;
$thrown = false;
try {
    RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $badSnapshot);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_MANIFEST_SNAPSHOT_IDENTITY_OR_CONSISTENCY_INVALID';
}
$assert($thrown, 'contract evidence verification requires an identified consistent snapshot');

echo json_encode([
    'test' => 'AL-272-96 Recovery Receipt Manifest Contract',
    'status' => 'AUTHORED_NOT_EXECUTED',
    'assertions' => $assertions,
    'runtime_execution' => 'NOT_RUN',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
