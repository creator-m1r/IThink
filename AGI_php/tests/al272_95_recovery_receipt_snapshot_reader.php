<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptReconciler;
use IThink\AgiPhp\Memory\RecoveryReceiptSnapshotReader;

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-95 FAIL: ' . $message);
    }
};
$hash = static fn(array $value): string => hash('sha256', MemoryRepository::encodeCanonical($value));
$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema)) {
    throw new RuntimeException('AL-272-95 SCHEMA_FILE_UNREADABLE');
}

$receiptContent = [
    'transaction_id' => 'al27295-transaction-001',
    'operation' => 'AL27295_FIXTURE',
    'participants' => ['record-a@2', 'record-b@2'],
    'external_replay' => 'FORBIDDEN',
];
$receiptHash = $hash($receiptContent);
$contentA = ['value' => 'A2'];
$contentB = ['value' => 'B2'];

$events = [
    [
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'record-a',
        'actor_id' => 'al27295-test',
        'reason' => 'AL27295_A',
        'payload' => ['expected_version' => 1, 'new_version' => 2, 'content_hash' => $hash($contentA)],
    ],
    [
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => 'record-b',
        'actor_id' => 'al27295-test',
        'reason' => 'AL27295_B',
        'payload' => ['expected_version' => 1, 'new_version' => 2, 'content_hash' => $hash($contentB)],
    ],
    [
        'event_type' => 'MEMORY_RECORD_CREATED',
        'entity_type' => 'memory_record',
        'entity_id' => 'receipt-001',
        'actor_id' => 'al27295-test',
        'reason' => 'AL27295_RECEIPT',
        'payload' => ['record_type' => 'recovery_receipt', 'content_hash' => $receiptHash],
    ],
];

$manifest = [
    'expected_receipt' => [
        'record_id' => 'receipt-001',
        'version_no' => 1,
        'content_hash' => $receiptHash,
    ],
    'participants' => [
        ['record_id' => 'record-a', 'before_version' => 1, 'after_version' => 2],
        ['record_id' => 'record-b', 'before_version' => 1, 'after_version' => 2],
    ],
    'expected_events' => $events,
];

$makeDatabase = static function (string $state) use ($schema, $receiptContent, $receiptHash, $contentA, $contentB, $events, $hash): PDO {
    $pdo = new PDO('sqlite::memory:', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec($schema);
    $pdo->exec("INSERT INTO memory_namespaces(namespace_key,description,created_at) VALUES('al27295','AL-272-95 test','2026-12-22T00:00:00Z')");
    $namespaceId = (int) $pdo->lastInsertId();

    $insertRecord = $pdo->prepare(
        'INSERT INTO memory_records(record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status,created_at,created_by)
         VALUES(:id,:namespace,:type,:key,:title,:version,:status,:created,:actor)'
    );
    $insertVersion = $pdo->prepare(
        'INSERT INTO memory_record_versions(record_id,version_no,content_json,content_hash,lifecycle_status,created_at,created_by,change_reason)
         VALUES(:id,:version,:json,:hash,:status,:created,:actor,:reason)'
    );
    $writeRecord = static function (string $id, array $content, int $current, int $afterVersion, string $reason) use ($insertRecord, $insertVersion, $namespaceId, $hash): void {
        $insertRecord->execute([
            ':id' => $id, ':namespace' => $namespaceId, ':type' => 'recovery_test',
            ':key' => $id, ':title' => $id, ':version' => $current,
            ':status' => 'active', ':created' => '2026-12-22T00:00:00Z', ':actor' => 'al27295-test',
        ]);
        $insertVersion->execute([
            ':id' => $id, ':version' => 1, ':json' => MemoryRepository::encodeCanonical(['value' => 'before']),
            ':hash' => $hash(['value' => 'before']), ':status' => 'active',
            ':created' => '2026-12-22T00:00:00Z', ':actor' => 'al27295-test', ':reason' => 'fixture_before',
        ]);
        if ($afterVersion === 2) {
            $insertVersion->execute([
                ':id' => $id, ':version' => 2, ':json' => MemoryRepository::encodeCanonical($content),
                ':hash' => $hash($content), ':status' => 'active',
                ':created' => '2026-12-22T00:00:01Z', ':actor' => 'al27295-test', ':reason' => $reason,
            ]);
        }
    };

    if ($state === 'committed') {
        $writeRecord('record-a', $contentA, 2, 2, 'AL27295_A');
        $writeRecord('record-b', $contentB, 2, 2, 'AL27295_B');
        $writeRecord('receipt-001', $receiptContent, 1, 0, 'AL27295_RECEIPT');
    } elseif ($state === 'not_observed' || $state === 'event_without_commit') {
        $writeRecord('record-a', $contentA, 1, 1, 'AL27295_A');
        $writeRecord('record-b', $contentB, 1, 1, 'AL27295_B');
    } else {
        throw new RuntimeException('AL-272-95 UNKNOWN_FIXTURE_STATE');
    }

    $insertEvent = $pdo->prepare(
        'INSERT INTO memory_events(event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
         VALUES(:id,:type,:entity_type,:entity_id,:at,:actor,:reason,:payload,:hash)'
    );
    if ($state === 'committed') {
        foreach ($events as $index => $event) {
            $payloadJson = MemoryRepository::encodeCanonical($event['payload']);
            $insertEvent->execute([
                ':id' => 'al27295-event-' . ($index + 1),
                ':type' => $event['event_type'], ':entity_type' => $event['entity_type'],
                ':entity_id' => $event['entity_id'], ':at' => '2026-12-22T00:00:02Z',
                ':actor' => $event['actor_id'], ':reason' => $event['reason'],
                ':payload' => $payloadJson, ':hash' => hash('sha256', $payloadJson),
            ]);
        }
    } elseif ($state === 'event_without_commit') {
        $wrongPayload = ['expected_version' => 1, 'new_version' => 2, 'content_hash' => str_repeat('0', 64)];
        $payloadJson = MemoryRepository::encodeCanonical($wrongPayload);
        $insertEvent->execute([
            ':id' => 'al27295-event-near-match',
            ':type' => $events[0]['event_type'], ':entity_type' => $events[0]['entity_type'],
            ':entity_id' => $events[0]['entity_id'], ':at' => '2026-12-22T00:00:02Z',
            ':actor' => $events[0]['actor_id'], ':reason' => $events[0]['reason'],
            ':payload' => $payloadJson, ':hash' => hash('sha256', $payloadJson),
        ]);
    }

    return $pdo;
};

$pdo = $makeDatabase('committed');
$snapshot = RecoveryReceiptSnapshotReader::read($pdo, 'sqlite-memory:al27295-committed', $manifest);
$assert($snapshot['consistent'] === true, 'reader must mark snapshot consistent only after read transaction closes');
$assert($snapshot['snapshot_id'] !== '', 'snapshot must have deterministic non-empty identity');
$assert($snapshot['database_identity'] === 'sqlite-memory:al27295-committed', 'database identity must be carried through');
$assert($snapshot['receipt']['record_id'] === 'receipt-001', 'exact receipt identity must be read');
$assert(count($snapshot['participants']) === 2, 'both participant heads must be read');
$assert($snapshot['participants'][0]['exact_version']['version_no'] === 2, 'exact immutable participant version must be read');
$assert(count($snapshot['observed_events']) === 3, 'all matching expected event candidates must be read');
$assert((int) $pdo->query('PRAGMA query_only')->fetchColumn() === 1, 'reader must enforce query_only on its dedicated connection');
$assert($pdo->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION, 'reader must enforce exception mode for query failures');
$assert(!$pdo->inTransaction(), 'reader must close the read transaction before returning');
$writeBlocked = false;
try {
    $pdo->exec("UPDATE memory_records SET title='forbidden' WHERE record_id='record-a'");
} catch (Throwable) {
    $writeBlocked = true;
}
$assert($writeBlocked, 'query-only connection must reject write attempts');
$pdoRepeat = $makeDatabase('committed');
$repeatSnapshot = RecoveryReceiptSnapshotReader::read($pdoRepeat, 'sqlite-memory:al27295-committed', $manifest);
$assert($repeatSnapshot['snapshot_id'] === $snapshot['snapshot_id'], 'identical evidence and database identity must produce the same snapshot ID');
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($result['status'] === 'COMMIT_CONFIRMED', 'reader snapshot must reconcile as confirmed');

$pdo = $makeDatabase('not_observed');
$snapshot = RecoveryReceiptSnapshotReader::read($pdo, 'sqlite-memory:al27295-absent', $manifest);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert($snapshot['receipt'] === null, 'absent receipt must be represented explicitly');
$assert($snapshot['observed_events'] === [], 'no matching events must produce an empty event set');
$assert($result['status'] === 'COMMIT_NOT_OBSERVED', 'no effects in a consistent snapshot must classify not observed');

$pdo = $makeDatabase('event_without_commit');
$snapshot = RecoveryReceiptSnapshotReader::read($pdo, 'sqlite-memory:al27295-near-event', $manifest);
$result = RecoveryReceiptReconciler::reconcile($snapshot);
$assert(count($snapshot['observed_events']) === 1, 'near-match event must not be silently filtered out');
$assert($result['status'] === 'COMMIT_PARTIAL_OR_CORRUPT', 'observed event with mismatching payload must not classify as not observed');

$pdo = $makeDatabase('committed');
$pdo->beginTransaction();
$thrown = false;
try {
    RecoveryReceiptSnapshotReader::read($pdo, 'sqlite-memory:external-transaction', $manifest);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_SNAPSHOT_EXTERNAL_TRANSACTION_FORBIDDEN';
}
$assert($thrown, 'reader must reject an externally managed transaction');
$pdo->rollBack();
$invalidManifest = $manifest;
$invalidManifest['participants'][] = ['record_id' => 'receipt-001', 'before_version' => 1, 'after_version' => 2];
$thrown = false;
try {
    RecoveryReceiptSnapshotReader::read($makeDatabase('committed'), 'sqlite-memory:invalid-manifest', $invalidManifest);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_SNAPSHOT_RECEIPT_CANNOT_BE_A_PARTICIPANT';
}
$assert($thrown, 'receipt record must not also appear as a participant');
$oversizedManifest = $manifest;
$oversizedManifest['expected_events'] = array_fill(0, 1001, $events[0]);
$thrown = false;
try {
    RecoveryReceiptSnapshotReader::read($makeDatabase('committed'), 'sqlite-memory:oversized-manifest', $oversizedManifest);
} catch (Throwable $error) {
    $thrown = $error->getMessage() === 'RECOVERY_SNAPSHOT_EVENT_MANIFEST_INVALID';
}
$assert($thrown, 'event manifest must be bounded before database reads');

echo json_encode([
    'test' => 'AL-272-95 Recovery Receipt Snapshot Reader',
    'status' => 'PASS',
    'assertions' => $assertions,
    'runtime_execution' => 'EXECUTED',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
