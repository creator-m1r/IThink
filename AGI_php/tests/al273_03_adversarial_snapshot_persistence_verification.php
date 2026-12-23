<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptReconciler;
use IThink\AgiPhp\Memory\RecoveryReceiptSnapshotReader;

if (!extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('AL27303_TEST_PREREQUISITE_MISSING:pdo_sqlite');
}

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-03 FAIL: ' . $message);
    }
};
$expectException = static function (callable $action, string $message) use ($assert): void {
    try {
        $action();
    } catch (Throwable) {
        $assert(true, $message);
        return;
    }
    $assert(false, $message . ' (expected failure did not occur)');
};

$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
if (!is_string($schema) || trim($schema) === '') {
    throw new RuntimeException('AL27303_MEMORY_SCHEMA_UNAVAILABLE');
}
$directory = sys_get_temp_dir() . '/ithink-al27303-' . bin2hex(random_bytes(8));
if (!mkdir($directory, 0700)) {
    throw new RuntimeException('AL27303_TEMP_DIRECTORY_CREATE_FAILED');
}
$databasePath = $directory . '/memory.sqlite';
$databaseIdentity = 'al27303:wal-persistence-fixture';
$participantId = 'participant-al27303-001';
$receiptId = 'receipt-al27303-001';
$actor = 'fixture:al27303-writer';
$reason = 'AL27303_PARTICIPANT_CAS';
$beforeContent = ['state' => 'before', 'revision' => 1];
$afterContent = ['state' => 'committed', 'revision' => 2];
$afterHash = hash('sha256', MemoryRepository::encodeCanonical($afterContent));
$receiptContent = ['operation_id' => 'operation-al27303-001', 'outcome' => 'COMMITTED'];
$receiptHash = hash('sha256', MemoryRepository::encodeCanonical($receiptContent));

try {
    $writer = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $journalMode = strtoupper((string) $writer->query('PRAGMA journal_mode = WAL')->fetchColumn());
    if ($journalMode !== 'WAL') {
        throw new RuntimeException('AL27303_WAL_MODE_UNAVAILABLE:' . $journalMode);
    }
    $writer->exec('PRAGMA synchronous = FULL');
    $writer->exec('PRAGMA foreign_keys = ON');
    $writer->exec($schema);
    $memory = new MemoryRepository($writer);
    $memory->storeRecord([
        'record_id' => $participantId,
        'namespace' => 'al27303/participants',
        'record_type' => 'recovery_participant',
        'logical_key' => $participantId,
        'title' => 'AL-273-03 participant',
        'content' => $beforeContent,
        'created_by' => 'fixture:initializer',
        'change_reason' => 'AL27303_INITIAL',
    ]);
    $cas = $memory->compareAndSwapRecord($participantId, 1, $afterContent, $reason, $actor);
    $memory->storeRecord([
        'record_id' => $receiptId,
        'namespace' => 'al27303/receipts',
        'record_type' => 'recovery_receipt',
        'logical_key' => 'operation-al27303-001',
        'title' => 'AL-273-03 Receipt',
        'content' => $receiptContent,
        'created_by' => $actor,
        'change_reason' => 'AL27303_RECEIPT_CREATED',
    ]);
    unset($memory);
    $assert(($cas['observed_version'] ?? null) === 2, 'CAS must create exact participant revision 2');

    $expectedEventPayload = [
        'expected_version' => 1,
        'new_version' => 2,
        'content_hash' => $afterHash,
    ];
    $manifest = [
        'expected_receipt' => [
            'record_id' => $receiptId,
            'version_no' => 1,
            'content_hash' => $receiptHash,
        ],
        'participants' => [[
            'record_id' => $participantId,
            'before_version' => 1,
            'after_version' => 2,
        ]],
        'expected_events' => [[
            'event_type' => 'MEMORY_RECORD_CAS_REVISED',
            'entity_type' => 'memory_record',
            'entity_id' => $participantId,
            'actor_id' => $actor,
            'reason' => $reason,
            'payload' => $expectedEventPayload,
        ]],
    ];

    // Repeated WAL close/reopen cycles must preserve immutable historical
    // versions, the current head, Receipt, and event rows.
    for ($cycle = 1; $cycle <= 4; $cycle++) {
        $writer->query('PRAGMA wal_checkpoint(FULL)')->fetchAll();
        unset($writer);
        $writer = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $writer->exec('PRAGMA foreign_keys = ON');
        $integrity = (string) $writer->query('PRAGMA integrity_check')->fetchColumn();
        $assert($integrity === 'ok', 'WAL integrity_check must pass after reopen cycle ' . $cycle);
        $head = (int) $writer->query("SELECT current_version FROM memory_records WHERE record_id='" . $participantId . "'")->fetchColumn();
        $assert($head === 2, 'participant head must survive WAL reopen cycle ' . $cycle);
        $exactHash = (string) $writer->query("SELECT content_hash FROM memory_record_versions WHERE record_id='" . $participantId . "' AND version_no=2")->fetchColumn();
        $assert(hash_equals($afterHash, $exactHash), 'immutable participant revision hash must survive WAL reopen cycle ' . $cycle);
    }

    $readSnapshot = static function (string $path, string $identity, array $manifest): array {
        $readerPdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        return RecoveryReceiptSnapshotReader::read($readerPdo, $identity, $manifest);
    };
    $snapshot = $readSnapshot($databasePath, $databaseIdentity, $manifest);
    $result = RecoveryReceiptReconciler::reconcile($snapshot);
    $assert(($result['status'] ?? null) === 'COMMIT_CONFIRMED', 'baseline snapshot must confirm exact Receipt, participant revision and event');
    $assert(($result['participant_state'] ?? null) === 'ALL_EXACT_REVISIONS_HASH_VERIFIED', 'baseline participant state must identify exact after revision');
    $assert(($result['verified_participants'][0]['version_no'] ?? null) === 2, 'verified revision must be version 2');
    $assert(($result['verified_participants'][0]['current_version'] ?? null) === 2, 'current head must equal committed revision in baseline');

    // A later legitimate revision must not be mistaken for the original
    // committed revision. The historical v2 hash and CAS event remain the
    // evidence; the current head is explicitly reported as v3.
    $writer->exec('PRAGMA query_only = OFF');
    $memory = new MemoryRepository($writer);
    $later = ['state' => 'later', 'revision' => 3];
    $memory->reviseRecord($participantId, $later, 'AL27303_LATER_REVISION', 'fixture:later-writer');
    unset($memory);
    $advancedSnapshot = $readSnapshot($databasePath, $databaseIdentity . ':advanced', $manifest);
    $advanced = RecoveryReceiptReconciler::reconcile($advancedSnapshot);
    $assert(($advanced['status'] ?? null) === 'COMMIT_CONFIRMED', 'later head must not erase proof of the exact historical committed revision');
    $assert(($advanced['participant_state'] ?? null) === 'ALL_EXACT_REVISIONS_HASH_VERIFIED_WITH_LATER_HEAD_ADVANCEMENT', 'later head must be explicitly classified');
    $assert(($advanced['verified_participants'][0]['version_no'] ?? null) === 2, 'the commit evidence must still point to historical revision 2');
    $assert(($advanced['verified_participants'][0]['current_version'] ?? null) === 3, 'the current head must be separately exposed as revision 3');
    $assert(($advanced['verified_participants'][0]['head_advanced_after_commit'] ?? null) === true, 'later advancement flag must be explicit');

    // A second physical event with a distinct ID but identical descriptor and
    // payload is ambiguity, not a match to be silently deduplicated.
    $eventRow = $writer->query(
        "SELECT event_type,entity_type,entity_id,actor_id,reason,payload_json,payload_hash,occurred_at FROM memory_events WHERE event_type='MEMORY_RECORD_CAS_REVISED' AND entity_id='" . $participantId . "'"
    )->fetch(PDO::FETCH_ASSOC);
    if (!is_array($eventRow)) {
        throw new RuntimeException('AL27303_EXPECTED_CAS_EVENT_MISSING');
    }
    $insertDuplicate = $writer->prepare(
        'INSERT INTO memory_events(event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
         VALUES(:id,:type,:entity_type,:entity_id,:occurred,:actor,:reason,:payload,:hash)'
    );
    $insertDuplicate->execute([
        ':id' => 'event-al27303-duplicate',
        ':type' => $eventRow['event_type'],
        ':entity_type' => $eventRow['entity_type'],
        ':entity_id' => $eventRow['entity_id'],
        ':occurred' => $eventRow['occurred_at'],
        ':actor' => $eventRow['actor_id'],
        ':reason' => $eventRow['reason'],
        ':payload' => $eventRow['payload_json'],
        ':hash' => $eventRow['payload_hash'],
    ]);
    $duplicateSnapshot = $readSnapshot($databasePath, $databaseIdentity . ':duplicate', $manifest);
    $duplicate = RecoveryReceiptReconciler::reconcile($duplicateSnapshot);
    $assert(($duplicate['status'] ?? null) === 'COMMIT_PARTIAL_OR_CORRUPT', 'duplicate physical event candidates must be classified as corrupt');
    $assert(in_array('RECEIPT_PRESENT_BUT_EXPECTED_EVENT_SET_INCOMPLETE_OR_AMBIGUOUS', $duplicate['reasons'] ?? [], true), 'duplicate candidate must preserve explicit ambiguity reason');

    // Restore a clean fixture from a second database file for payload-hash
    // corruption so the two adversarial mutations remain independent.
    $cleanPath = $directory . '/clean.sqlite';
    $cleanWriter = new PDO('sqlite:' . $cleanPath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $cleanWriter->exec('PRAGMA journal_mode = WAL');
    $cleanWriter->exec('PRAGMA synchronous = FULL');
    $cleanWriter->exec('PRAGMA foreign_keys = ON');
    $cleanWriter->exec($schema);
    $cleanMemory = new MemoryRepository($cleanWriter);
    $cleanMemory->storeRecord([
        'record_id' => $participantId, 'namespace' => 'al27303/participants',
        'record_type' => 'recovery_participant', 'logical_key' => $participantId,
        'title' => 'AL-273-03 participant', 'content' => $beforeContent,
        'created_by' => 'fixture:initializer', 'change_reason' => 'AL27303_INITIAL',
    ]);
    $cleanMemory->compareAndSwapRecord($participantId, 1, $afterContent, $reason, $actor);
    $cleanMemory->storeRecord([
        'record_id' => $receiptId, 'namespace' => 'al27303/receipts',
        'record_type' => 'recovery_receipt', 'logical_key' => 'operation-al27303-001',
        'title' => 'AL-273-03 Receipt', 'content' => $receiptContent,
        'created_by' => $actor, 'change_reason' => 'AL27303_RECEIPT_CREATED',
    ]);
    unset($cleanMemory);
    $cleanEvent = $cleanWriter->query(
        "SELECT event_type,entity_type,entity_id,actor_id,reason,payload_json,occurred_at FROM memory_events WHERE event_type='MEMORY_RECORD_CAS_REVISED' AND entity_id='" . $participantId . "'"
    )->fetch(PDO::FETCH_ASSOC);
    if (!is_array($cleanEvent)) {
        throw new RuntimeException('AL27303_CLEAN_CAS_EVENT_MISSING');
    }
    $insertCorruptEvent = $cleanWriter->prepare(
        'INSERT INTO memory_events(event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
         VALUES(:id,:type,:entity_type,:entity_id,:occurred,:actor,:reason,:payload,:hash)'
    );
    $insertCorruptEvent->execute([
        ':id' => 'event-al27303-corrupt-hash',
        ':type' => $cleanEvent['event_type'],
        ':entity_type' => $cleanEvent['entity_type'],
        ':entity_id' => $cleanEvent['entity_id'],
        ':occurred' => $cleanEvent['occurred_at'],
        ':actor' => $cleanEvent['actor_id'],
        ':reason' => $cleanEvent['reason'],
        ':payload' => $cleanEvent['payload_json'],
        ':hash' => str_repeat('f', 64),
    ]);
    $corruptSnapshot = $readSnapshot($cleanPath, $databaseIdentity . ':bad-event-hash', $manifest);
    $corrupt = RecoveryReceiptReconciler::reconcile($corruptSnapshot);
    $assert(($corrupt['status'] ?? null) === 'COMMIT_PARTIAL_OR_CORRUPT', 'event payload hash substitution must be classified as corrupt');
    $assert(in_array('OBSERVED_EVENT_PAYLOAD_HASH_MISMATCH', $corrupt['reasons'] ?? [], true), 'payload hash mismatch reason must be explicit');

    // A failed read of the event table must throw from the reader. It must not
    // be converted into a fabricated empty event list.
    $brokenPath = $directory . '/broken.sqlite';
    $brokenWriter = new PDO('sqlite:' . $brokenPath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $brokenWriter->exec($schema);
    $brokenWriter->exec('DROP TABLE memory_events');
    unset($brokenWriter);
    $expectException(
        static fn() => $readSnapshot($brokenPath, $databaseIdentity . ':missing-events', $manifest),
        'missing event table must fail snapshot acquisition rather than return an empty observation'
    );

    $writer->exec('PRAGMA wal_checkpoint(TRUNCATE)');
    $finalIntegrity = (string) $writer->query('PRAGMA integrity_check')->fetchColumn();
    $assert($finalIntegrity === 'ok', 'final WAL integrity check must pass');
    $writer->exec('PRAGMA query_only = ON');

    echo json_encode([
        'test' => 'AL-273-03 Adversarial Snapshot and Persistence Verification',
        'status' => 'AUTHORED_NOT_EXECUTED',
        'assertions' => $assertions,
        'wal_reopen_cycles' => 4,
        'covered' => [
            'exact_historical_revision_and_current_head_separation',
            'later_participant_revision',
            'duplicate_physical_event_candidates',
            'event_payload_hash_corruption',
            'wal_checkpoint_and_reopen',
            'snapshot_event_table_read_failure',
        ],
        'execution_authorized' => false,
        'automatic_replay' => 'FORBIDDEN',
        'release_authority' => 'NONE',
        'runtime_execution' => 'NOT_RUN',
        'ci' => 'NOT_INVOKED',
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} finally {
    unset($writer);
    foreach (glob($directory . '/*') ?: [] as $file) {
        @unlink($file);
    }
    @rmdir($directory);
}
