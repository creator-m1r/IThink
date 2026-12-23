<?php
declare(strict_types=1);

/** AL-273-05 — Cross-process WAL snapshot and checkpoint verification. */
require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptSnapshotReader;

foreach (['pdo_sqlite', 'pcntl'] as $extension) {
    if (!extension_loaded($extension)) {
        throw new RuntimeException('AL27305_TEST_PREREQUISITE_MISSING:' . $extension);
    }
}
$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-05 FAIL: ' . $message);
    }
};
$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
if (!is_string($schema) || trim($schema) === '') {
    throw new RuntimeException('AL27305_MEMORY_SCHEMA_UNAVAILABLE');
}
$directory = sys_get_temp_dir() . '/ithink-al27305-wal-' . bin2hex(random_bytes(8));
if (!mkdir($directory, 0700)) {
    throw new RuntimeException('AL27305_TEMP_DIRECTORY_CREATE_FAILED');
}
$databasePath = $directory . '/memory.sqlite';
$readyPath = $directory . '/reader-ready.json';
$releasePath = $directory . '/reader-release';
$resultPath = $directory . '/reader-result.json';
$childPid = null;
$childReaped = false;
$waitForFile = static function (string $path, int $timeoutMs = 10000): void {
    $deadline = microtime(true) + ($timeoutMs / 1000);
    while (!is_file($path)) {
        if (microtime(true) >= $deadline) {
            throw new RuntimeException('AL27305_COORDINATION_TIMEOUT:' . basename($path));
        }
        usleep(10000);
    }
};

try {
    // All fixture handles are closed before fork. Each process opens its own PDO.
    $setupPdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $setupPdo->exec($schema);
    $mode = strtoupper((string) $setupPdo->query('PRAGMA journal_mode=WAL')->fetchColumn());
    if ($mode !== 'WAL') {
        throw new RuntimeException('AL27305_WAL_MODE_NOT_AVAILABLE:' . $mode);
    }
    $setupPdo->exec('PRAGMA synchronous=FULL');
    $setupPdo->exec('PRAGMA foreign_keys=ON');
    $memory = new MemoryRepository($setupPdo);
    $participantIds = [];
    $participantHashes = [];
    $expectedEvents = [];

    for ($i = 1; $i <= 3; $i++) {
        $id = 'participant-al27305-' . $i;
        $participantIds[] = $id;
        $before = ['state' => 'before', 'participant' => $i, 'revision' => 1];
        $after = ['state' => 'committed', 'participant' => $i, 'revision' => 2];
        $memory->storeRecord([
            'record_id' => $id,
            'namespace' => 'al27305/participants',
            'record_type' => 'recovery_participant',
            'logical_key' => $id,
            'title' => 'AL-273-05 participant ' . $i,
            'content' => $before,
            'created_by' => 'fixture:al27305',
            'change_reason' => 'AL27305_INITIAL',
        ]);
        $reason = 'AL27305_CAS_' . $i;
        $actor = 'fixture:al27305-writer';
        $cas = $memory->compareAndSwapRecord($id, 1, $after, $reason, $actor);
        if (($cas['status'] ?? null) !== 'CAS_UPDATED') {
            throw new RuntimeException('AL27305_FIXTURE_CAS_FAILED:' . $id);
        }
        $hash = hash('sha256', MemoryRepository::encodeCanonical($after));
        $participantHashes[$id] = $hash;
        $expectedEvents[] = [
            'event_type' => 'MEMORY_RECORD_CAS_REVISED',
            'entity_type' => 'memory_record',
            'entity_id' => $id,
            'actor_id' => $actor,
            'reason' => $reason,
            'payload' => [
                'expected_version' => 1,
                'new_version' => 2,
                'content_hash' => $hash,
            ],
        ];
        $assert(($cas['observed_version'] ?? null) === 2, 'fixture CAS must create revision 2 for ' . $id);
    }

    $receiptId = 'receipt-al27305-001';
    $receiptContent = [
        'operation_id' => 'operation-al27305-001',
        'outcome' => 'COMMITTED',
        'participant_ids' => $participantIds,
    ];
    $receiptHash = hash('sha256', MemoryRepository::encodeCanonical($receiptContent));
    $memory->storeRecord([
        'record_id' => $receiptId,
        'namespace' => 'al27305/receipts',
        'record_type' => 'recovery_receipt',
        'logical_key' => 'operation-al27305-001',
        'title' => 'AL-273-05 Receipt',
        'content' => $receiptContent,
        'created_by' => 'fixture:al27305-writer',
        'change_reason' => 'AL27305_RECEIPT_CREATED',
    ]);
    unset($memory, $setupPdo);

    $manifest = [
        'expected_receipt' => [
            'record_id' => $receiptId,
            'version_no' => 1,
            'content_hash' => $receiptHash,
        ],
        'participants' => array_map(
            static fn (string $id): array => [
                'record_id' => $id,
                'before_version' => 1,
                'after_version' => 2,
            ],
            $participantIds
        ),
        'expected_events' => $expectedEvents,
    ];

    $childPid = pcntl_fork();
    if ($childPid === -1) {
        throw new RuntimeException('AL27305_READER_FORK_FAILED');
    }
    if ($childPid === 0) {
        try {
            $reader = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $reader->exec('PRAGMA busy_timeout=5000');
            $reader->beginTransaction();
            $first = (int) $reader->query(
                "SELECT current_version FROM memory_records WHERE record_id='participant-al27305-1'"
            )->fetchColumn();
            file_put_contents($readyPath, json_encode(['version' => $first], JSON_THROW_ON_ERROR), LOCK_EX);

            $deadline = microtime(true) + 15.0;
            while (!is_file($releasePath)) {
                if (microtime(true) >= $deadline) {
                    throw new RuntimeException('AL27305_READER_RELEASE_TIMEOUT');
                }
                usleep(10000);
            }
            $second = (int) $reader->query(
                "SELECT current_version FROM memory_records WHERE record_id='participant-al27305-1'"
            )->fetchColumn();
            $reader->commit();
            file_put_contents($resultPath, json_encode([
                'first_version' => $first,
                'second_version' => $second,
                'transaction_closed' => !$reader->inTransaction(),
            ], JSON_THROW_ON_ERROR), LOCK_EX);
            exit(0);
        } catch (Throwable $error) {
            file_put_contents($resultPath, json_encode(['error' => $error->getMessage()], JSON_THROW_ON_ERROR), LOCK_EX);
            exit(2);
        }
    }

    $waitForFile($readyPath);
    $ready = json_decode((string) file_get_contents($readyPath), true, 512, JSON_THROW_ON_ERROR);
    $assert(($ready['version'] ?? null) === 2, 'reader must pin revision 2 before concurrent writer starts');

    $writerPdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $writerPdo->exec('PRAGMA busy_timeout=5000');
    $writerPdo->exec('PRAGMA synchronous=FULL');
    $writer = new MemoryRepository($writerPdo);
    $newContent = ['state' => 'later-head', 'participant' => 1, 'revision' => 3];
    $advance = $writer->compareAndSwapRecord(
        $participantIds[0],
        2,
        $newContent,
        'AL27305_CONCURRENT_ADVANCE',
        'fixture:al27305-concurrent-writer'
    );
    $assert(($advance['status'] ?? null) === 'CAS_UPDATED' && ($advance['observed_version'] ?? null) === 3,
        'independent writer must commit revision 3 while reader holds revision-2 snapshot');

    $checkpoint = $writerPdo->query('PRAGMA wal_checkpoint(TRUNCATE)')->fetch(PDO::FETCH_ASSOC);
    $checkpointBusy = (int) ($checkpoint['busy'] ?? $checkpoint[0] ?? -1);
    $assert($checkpointBusy === 1,
        'TRUNCATE checkpoint must report busy while the older reader snapshot is active');

    file_put_contents($releasePath, 'release', LOCK_EX);
    pcntl_waitpid($childPid, $childStatus);
    $childReaped = true;
    $assert(pcntl_wifexited($childStatus) && pcntl_wexitstatus($childStatus) === 0,
        'independent reader process must exit successfully');
    $readerResult = json_decode((string) file_get_contents($resultPath), true, 512, JSON_THROW_ON_ERROR);
    $assert(($readerResult['first_version'] ?? null) === 2
        && ($readerResult['second_version'] ?? null) === 2
        && ($readerResult['transaction_closed'] ?? false) === true,
        'reader must observe the same pinned revision before and after the concurrent commit');

    $checkpointAfterRelease = $writerPdo->query('PRAGMA wal_checkpoint(TRUNCATE)')->fetch(PDO::FETCH_ASSOC);
    $checkpointAfterBusy = (int) ($checkpointAfterRelease['busy'] ?? $checkpointAfterRelease[0] ?? -1);
    $assert($checkpointAfterBusy === 0,
        'TRUNCATE checkpoint must complete after the reader transaction closes');

    $integrity = (string) $writerPdo->query('PRAGMA integrity_check')->fetchColumn();
    $assert($integrity === 'ok', 'SQLite integrity_check must report ok after concurrent access and checkpoint');

    unset($writer, $writerPdo);
    $snapshotPdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $snapshot = RecoveryReceiptSnapshotReader::read($snapshotPdo, 'al27305:wal-concurrency-fixture', $manifest);
    $assert(($snapshot['consistent'] ?? false) === true, 'production snapshot reader must return a consistent snapshot');
    $assert(count($snapshot['observed_events'] ?? []) === 3,
        'one snapshot must preserve all three independently matched expected event candidates');
    foreach ($participantIds as $index => $id) {
        $participant = $snapshot['participants'][$index] ?? [];
        $expectedHead = $index === 0 ? 3 : 2;
        $assert(($participant['exact_version']['version_no'] ?? null) === 2,
            'historical committed revision 2 must remain available for ' . $id);
        $assert(($participant['current_version'] ?? null) === $expectedHead,
            'current head must be independently reported for ' . $id);
        $assert(($participant['exact_version']['content_hash'] ?? null) === $participantHashes[$id],
            'historical revision hash must remain unchanged for ' . $id);
    }
    $assert(($snapshot['receipt']['content_hash'] ?? null) === $receiptHash,
        'receipt content hash must remain exact after checkpoint and reopen');

    echo 'AL-273-05 AUTHORED_ASSERTIONS=' . $assertions . PHP_EOL;
    echo 'AL-273-05 STATUS=AUTHORED_NOT_EXECUTED' . PHP_EOL;
} finally {
    if ($childPid !== null && !$childReaped) {
        @file_put_contents($releasePath, 'release', LOCK_EX);
        // Reap the child before deleting its coordination files or database.
        // The child's own bounded wait prevents an unbounded normal-path stall.
        @pcntl_waitpid($childPid, $ignoredStatus);
    }
    foreach ([$readyPath, $releasePath, $resultPath, $databasePath, $databasePath . '-wal', $databasePath . '-shm'] as $path) {
        if (is_file($path)) {
            @unlink($path);
        }
    }
    if (is_dir($directory)) {
        @rmdir($directory);
    }
}
