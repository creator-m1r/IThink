<?php
declare(strict_types=1);

/**
 * SQLite engine-level crash worker.
 *
 * The worker uses direct SQL inside one PDO transaction so its filesystem
 * checkpoint is explicitly test-harness IPC, not a side effect inside
 * MemoryRepository::transaction()'s local-only callback contract.
 */

if (($argv[1] ?? '') !== '--worker' || count($argv) !== 5) {
    fwrite(STDERR, "USAGE: worker --worker DB_PATH MODE MARKER_PATH\n");
    exit(64);
}

[, , $databasePath, $mode, $markerPath] = $argv;
if (!in_array($mode, ['AFTER_FIRST_WRITE', 'AFTER_ALL_WRITES_BEFORE_COMMIT', 'AFTER_COMMIT_BEFORE_ACK'], true)) {
    fwrite(STDERR, "INVALID_MODE\n");
    exit(64);
}

function al27293CanonicalJson(array $value): string
{
    $sort = static function (array &$item) use (&$sort): void {
        if (array_is_list($item)) {
            foreach ($item as &$child) {
                if (is_array($child)) {
                    $sort($child);
                }
            }
            unset($child);
            return;
        }
        ksort($item, SORT_STRING);
        foreach ($item as &$child) {
            if (is_array($child)) {
                $sort($child);
            }
        }
        unset($child);
    };
    $sort($value);
    return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}

function al27293InsertEvent(PDO $pdo, string $eventId, string $eventType, string $entityType, string $entityId, string $reason, array $payload): void
{
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $payloadJson = al27293CanonicalJson($payload);
    $stmt = $pdo->prepare(
        'INSERT INTO memory_events (event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
         VALUES (:event_id,:event_type,:entity_type,:entity_id,:occurred_at,:actor_id,:reason,:payload_json,:payload_hash)'
    );
    $stmt->execute([
        ':event_id' => $eventId,
        ':event_type' => $eventType,
        ':entity_type' => $entityType,
        ':entity_id' => $entityId,
        ':occurred_at' => $now,
        ':actor_id' => 'al27293-sqlite-crash-worker',
        ':reason' => $reason,
        ':payload_json' => $payloadJson,
        ':payload_hash' => hash('sha256', $payloadJson),
    ]);
}

function al27293WriteRevision(PDO $pdo, string $recordId, array $content, string $reason): void
{
    $query = $pdo->prepare('SELECT current_version,lifecycle_status FROM memory_records WHERE record_id=:id');
    $query->execute([':id' => $recordId]);
    $record = $query->fetch(PDO::FETCH_ASSOC);
    if (!is_array($record) || (int) $record['current_version'] !== 1) {
        throw new RuntimeException('CRASH_FIXTURE_RECORD_NOT_AT_EXPECTED_VERSION:' . $recordId);
    }

    $now = gmdate('Y-m-d\TH:i:s\Z');
    $contentJson = al27293CanonicalJson($content);
    $contentHash = hash('sha256', $contentJson);
    $insert = $pdo->prepare(
        'INSERT INTO memory_record_versions (record_id,version_no,content_json,content_hash,lifecycle_status,created_at,created_by,change_reason)
         VALUES (:id,2,:content,:hash,:status,:created,:actor,:reason)'
    );
    $insert->execute([
        ':id' => $recordId,
        ':content' => $contentJson,
        ':hash' => $contentHash,
        ':status' => $record['lifecycle_status'],
        ':created' => $now,
        ':actor' => 'al27293-sqlite-crash-worker',
        ':reason' => $reason,
    ]);

    $update = $pdo->prepare('UPDATE memory_records SET current_version=2 WHERE record_id=:id AND current_version=1');
    $update->execute([':id' => $recordId]);
    if ($update->rowCount() !== 1) {
        throw new RuntimeException('CRASH_FIXTURE_CAS_CONDITIONAL_UPDATE_FAILED:' . $recordId);
    }

    al27293InsertEvent($pdo, 'al27293-event-' . $recordId, 'MEMORY_RECORD_CAS_REVISED', 'memory_record', $recordId, $reason, [
        'expected_version' => 1,
        'new_version' => 2,
        'content_hash' => $contentHash,
    ]);
}

function al27293WriteReceipt(PDO $pdo, string $scenario): void
{
    $namespaceKey = 'al27293/receipts';
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $namespace = $pdo->prepare(
        'INSERT OR IGNORE INTO memory_namespaces (namespace_key,description,created_at) VALUES (:key,:description,:created)'
    );
    $namespace->execute([':key' => $namespaceKey, ':description' => 'AL-272-93 crash fixture receipts', ':created' => $now]);
    $lookup = $pdo->prepare('SELECT namespace_id FROM memory_namespaces WHERE namespace_key=:key');
    $lookup->execute([':key' => $namespaceKey]);
    $namespaceId = $lookup->fetchColumn();
    if ($namespaceId === false) {
        throw new RuntimeException('CRASH_RECEIPT_NAMESPACE_MISSING');
    }

    $content = [
        'record_a_expected_version' => 2,
        'record_b_expected_version' => 2,
        'scenario' => $scenario,
        'external_replay' => 'FORBIDDEN',
    ];
    $contentJson = al27293CanonicalJson($content);
    $contentHash = hash('sha256', $contentJson);
    $record = $pdo->prepare(
        'INSERT INTO memory_records (record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status,created_at,created_by)
         VALUES (:id,:namespace,:type,:key,:title,1,:status,:created,:actor)'
    );
    $record->execute([
        ':id' => 'crash-recovery-receipt',
        ':namespace' => $namespaceId,
        ':type' => 'crash_recovery_receipt_test',
        ':key' => 'crash-receipt',
        ':title' => 'AL-272-93 crash recovery receipt',
        ':status' => 'candidate',
        ':created' => $now,
        ':actor' => 'al27293-sqlite-crash-worker',
    ]);
    $version = $pdo->prepare(
        'INSERT INTO memory_record_versions (record_id,version_no,content_json,content_hash,lifecycle_status,created_at,created_by,change_reason)
         VALUES (:id,1,:content,:hash,:status,:created,:actor,:reason)'
    );
    $version->execute([
        ':id' => 'crash-recovery-receipt',
        ':content' => $contentJson,
        ':hash' => $contentHash,
        ':status' => 'candidate',
        ':created' => $now,
        ':actor' => 'al27293-sqlite-crash-worker',
        ':reason' => 'AL27293_CRASH_RECOVERY_FIXTURE',
    ]);
    al27293InsertEvent($pdo, 'al27293-event-receipt', 'MEMORY_RECORD_CREATED', 'memory_record', 'crash-recovery-receipt', 'AL27293_CRASH_RECOVERY_FIXTURE', [
        'record_type' => 'crash_recovery_receipt_test',
        'content_hash' => $contentHash,
    ]);
}

function al27293MarkerAndWait(string $markerPath, string $phase, string $journalMode, int $synchronous): never
{
    $payload = json_encode([
        'phase' => $phase,
        'pid' => getmypid(),
        'database_path' => realpath(dirname($markerPath) . '/memory.sqlite'),
        'journal_mode' => $journalMode,
        'synchronous' => $synchronous,
        'marker_created_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    $temporaryPath = $markerPath . '.tmp.' . getmypid();
    if (file_put_contents($temporaryPath, $payload, LOCK_EX) === false
        || !rename($temporaryPath, $markerPath)) {
        @unlink($temporaryPath);
        throw new RuntimeException('CRASH_PHASE_MARKER_ATOMIC_PUBLISH_FAILED');
    }
    while (true) {
        usleep(100000);
    }
}

try {
    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA synchronous = FULL');
    $journalMode = strtoupper((string) $pdo->query('PRAGMA journal_mode')->fetchColumn());
    $synchronous = (int) $pdo->query('PRAGMA synchronous')->fetchColumn();
    $pdo->beginTransaction();

    al27293WriteRevision($pdo, 'crash-record-a', ['value' => 2, 'recovery_test' => 'committed'], 'AL27293_CRASH_FIXTURE_A');

    if ($mode === 'AFTER_FIRST_WRITE') {
        al27293MarkerAndWait($markerPath, 'FIRST_WRITE_STAGED_INSIDE_UNCOMMITTED_SQLITE_TRANSACTION', $journalMode, $synchronous);
    }

    al27293WriteRevision($pdo, 'crash-record-b', ['value' => 2, 'recovery_test' => 'committed'], 'AL27293_CRASH_FIXTURE_B');
    al27293WriteReceipt($pdo, $mode);

    if ($mode === 'AFTER_ALL_WRITES_BEFORE_COMMIT') {
        al27293MarkerAndWait($markerPath, 'ALL_WRITES_AND_RECEIPT_STAGED_BEFORE_SQLITE_COMMIT', $journalMode, $synchronous);
    }

    $pdo->commit();

    if ($mode === 'AFTER_COMMIT_BEFORE_ACK') {
        al27293MarkerAndWait($markerPath, 'SQLITE_COMMIT_RETURNED_BEFORE_CALLER_ACKNOWLEDGEMENT', $journalMode, $synchronous);
    }

    fwrite(STDOUT, json_encode(['status' => 'WORKER_COMPLETED', 'mode' => $mode, 'pid' => getmypid()], JSON_THROW_ON_ERROR) . PHP_EOL);
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ':' . $error->getMessage() . PHP_EOL);
    exit(1);
}
