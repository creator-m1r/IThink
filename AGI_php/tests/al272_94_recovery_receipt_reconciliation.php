<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptReconciler;

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-94 FAIL: ' . $message);
    }
};

$hash = static fn(array $value): string => hash('sha256', MemoryRepository::encodeCanonical($value));

$expectedReceiptContent = [
    'transaction_id' => 'recovery-tx-001',
    'operation' => 'AL27294_FIXTURE',
    'external_replay' => 'FORBIDDEN',
    'participants' => ['record-a@2', 'record-b@2'],
];
$receiptHash = $hash($expectedReceiptContent);

$expectedEvents = [
    [
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'record-a',
        'actor_id' => 'al27294-test',
        'reason' => 'AL27294_FIXTURE_A',
        'payload' => ['expected_version' => 1, 'new_version' => 2, 'content_hash' => $hash(['value' => 'A2'])],
    ],
    [
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'record-b',
        'actor_id' => 'al27294-test',
        'reason' => 'AL27294_FIXTURE_B',
        'payload' => ['expected_version' => 1, 'new_version' => 2, 'content_hash' => $hash(['value' => 'B2'])],
    ],
    [
        'event_type' => 'MEMORY_RECORD_CREATED',
        'entity_type' => 'memory_record',
        'entity_id' => 'receipt-001',
        'actor_id' => 'al27294-test',
        'reason' => 'AL27294_RECEIPT',
        'payload' => ['record_type' => 'recovery_receipt', 'content_hash' => $receiptHash],
    ],
];

$observedEvents = [];
foreach ($expectedEvents as $index => $event) {
    $observedEvents[] = $event + [
        'event_id' => 'event-' . ($index + 1),
        'payload_hash' => $hash($event['payload']),
    ];
}

$makeSnapshot = static function () use ($expectedReceiptContent, $receiptHash, $expectedEvents, $observedEvents): array {
    $contentA = ['value' => 'A2'];
    $contentB = ['value' => 'B2'];
    return [
        'snapshot_id' => 'snapshot-001',
        'database_identity' => 'test-db-sha256:fixture-001',
        'consistent' => true,
        'expected_receipt' => [
            'record_id' => 'receipt-001',
            'version_no' => 1,
            'content_hash' => $receiptHash,
        ],
        'receipt' => [
            'record_id' => 'receipt-001',
            'version_no' => 1,
            'content_hash' => $receiptHash,
            'content' => $expectedReceiptContent,
        ],
        'participants' => [
            [
                'record_id' => 'record-a',
                'before_version' => 1,
                'after_version' => 2,
                'current_version' => 2,
                'exact_version' => ['version_no' => 2, 'content_hash' => $hash($contentA), 'content' => $contentA],
            ],
            [
                'record_id' => 'record-b',
                'before_version' => 1,
                'after_version' => 2,
                'current_version' => 2,
                'exact_version' => ['version_no' => 2, 'content_hash' => $hash($contentB), 'content' => $contentB],
            ],
        ],
        'expected_events' => $expectedEvents,
        'observed_events' => $observedEvents,
    ];
};

$snapshot = $makeSnapshot();
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_CONFIRMED', 'complete receipt, participant, and event set must confirm commit');
$assert($result['verified_event_count'] === 3, 'all three expected events must be verified');
$assert(count($result['verified_participants']) === 2, 'both exact participant revisions must be reported');
$assert($result['automatic_replay'] === 'FORBIDDEN', 'automatic replay must always remain forbidden');
$assert($result['release_authority'] === 'NONE', 'reconciliation must never grant release authority');
$assert($result['database_identity'] === 'test-db-sha256:fixture-001', 'database identity must remain attached to the result');

$snapshot = $makeSnapshot();
$snapshot['receipt'] = null;
foreach ($snapshot['participants'] as &$participant) {
    $participant['current_version'] = 1;
    $participant['exact_version'] = null;
}
unset($participant);
$snapshot['observed_events'] = [];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_NOT_OBSERVED', 'no receipt and no local effects in a consistent snapshot must be not observed');

$snapshot = $makeSnapshot();
$snapshot['receipt'] = null;
$snapshot['observed_events'] = [];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'advanced participant without receipt must be partial/corrupt');
$assert($result['automatic_replay'] === 'FORBIDDEN' && $result['release_authority'] === 'NONE', 'partial/corrupt result must never authorize replay or release');

$snapshot = $makeSnapshot();
$snapshot['receipt'] = null;
$snapshot['participants'][1]['exact_version'] = null;
$snapshot['participants'][1]['current_version'] = 1;
$snapshot['observed_events'] = [];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'one missing participant revision with another advanced must be partial/corrupt');

$snapshot = $makeSnapshot();
$snapshot['participants'][1]['exact_version'] = null;
$snapshot['participants'][1]['current_version'] = 1;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'receipt with missing exact participant revision must be partial/corrupt');

$snapshot = $makeSnapshot();
$snapshot['receipt']['content_hash'] = str_repeat('0', 64);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'receipt hash mismatch must be corruption');

$snapshot = $makeSnapshot();
$snapshot['receipt']['content']['operation'] = 'TAMPERED';
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'receipt content tampering without matching hash must be corruption');

$snapshot = $makeSnapshot();
$snapshot['participants'][0]['exact_version']['content_hash'] = str_repeat('0', 64);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'participant hash mismatch must be corruption');

$snapshot = $makeSnapshot();
$snapshot['observed_events'][0]['payload_hash'] = str_repeat('0', 64);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'event payload hash mismatch must be corruption');

$snapshot = $makeSnapshot();
array_pop($snapshot['observed_events']);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'missing expected event must be partial/corrupt');

$snapshot = $makeSnapshot();
$snapshot['observed_events'][1]['event_id'] = $snapshot['observed_events'][0]['event_id'];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'duplicate event identity must be corruption');

$snapshot = $makeSnapshot();
$snapshot['observed_events'][] = $snapshot['observed_events'][0];
$snapshot['observed_events'][3]['event_id'] = 'event-duplicate';
$snapshot['receipt'] = null;
$snapshot['participants'][0]['current_version'] = 1;
$snapshot['participants'][0]['exact_version'] = null;
$snapshot['participants'][1]['current_version'] = 1;
$snapshot['participants'][1]['exact_version'] = null;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'ambiguous duplicate expected events must not look like no commit');

$snapshot = $makeSnapshot();
$snapshot['consistent'] = false;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_UNKNOWN', 'inconsistent read snapshot must remain unknown');
$assert($result['automatic_replay'] === 'FORBIDDEN' && $result['release_authority'] === 'NONE', 'unknown result must never authorize replay or release');

$snapshot = $makeSnapshot();
$snapshot['unexpected'] = 'must not be silently ignored';
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_UNKNOWN', 'unknown snapshot keys must fail closed');

$snapshot = $makeSnapshot();
$snapshot['expected_receipt']['content_hash'] = 'not-a-hash';
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_UNKNOWN', 'malformed expected receipt hash must remain unknown');

$snapshot = $makeSnapshot();
$snapshot['receipt']['version_no'] = 2;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'receipt version identity mismatch must be corruption');

$snapshot = $makeSnapshot();
$snapshot['participants'][0]['current_version'] = 3;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_CONFIRMED', 'later current version must not invalidate an exact immutable historical revision');

$snapshot = $makeSnapshot();
$snapshot['receipt'] = null;
$snapshot['observed_events'] = [$observedEvents[0]];
foreach ($snapshot['participants'] as &$participant) {
    $participant['current_version'] = 1;
    $participant['exact_version'] = null;
}
unset($participant);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'an expected event without receipt or revisions must be partial/corrupt');

$snapshot = $makeSnapshot();
$snapshot['participants'][0]['after_version'] = 3;
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_UNKNOWN', 'non-adjacent participant transition must remain unknown');

$snapshot = $makeSnapshot();
$snapshot['expected_events'] = [];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_UNKNOWN', 'missing expected event manifest must remain unknown');

$snapshot = $makeSnapshot();
$snapshot['participants'][0]['record_id'] = $snapshot['participants'][1]['record_id'];
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'duplicate participant identity must be corruption');

echo json_encode([
    'test' => 'AL-272-94 Recovery Receipt Reconciliation',
    'status' => 'PASS',
    'assertions' => $assertions,
    'runtime_execution' => 'EXECUTED',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
