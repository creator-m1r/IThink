<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptCommitmentProtocol;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;
use IThink\AgiPhp\Memory\RecoveryReceiptManifestRegistry;
use IThink\AgiPhp\Memory\UnifiedRecoveryEvidenceBinding;

if (!extension_loaded('pdo_sqlite') || !extension_loaded('sodium')) {
    throw new RuntimeException('AL27301_TEST_PREREQUISITE_MISSING:pdo_sqlite,sodium');
}
if (PHP_OS_FAMILY === 'Windows' || !function_exists('proc_open') || !function_exists('proc_terminate')) {
    throw new RuntimeException('AL27301_TEST_PREREQUISITE_MISSING:POSIX_PROCESS_CONTROL');
}

// Reuse the previously verified signed-origin / AL-257 approval fixture.
// Its connection and key material are intentionally retained in this process.
ob_start();
require __DIR__ . '/al272_98_recovery_manifest_immutable_registration.php';
$priorFixtureOutput = ob_get_clean();

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-01 FAIL: ' . $message);
    }
};
$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
if (!is_string($schema) || trim($schema) === '') {
    throw new RuntimeException('AL27301_MEMORY_SCHEMA_UNAVAILABLE');
}

$participantId = 'participant-al27301-001';
$receiptId = 'receipt-al27301-001';
$participantActor = 'fixture:participant-writer';
$participantReason = 'AL27301_PARTICIPANT_REVISION';
$receiptActor = 'fixture:receipt-writer';
$receiptReason = 'AL27301_RECEIPT_CREATED';
$participantContent = ['state' => 'committed', 'value' => 2];
$participantHash = hash('sha256', MemoryRepository::encodeCanonical($participantContent));
$operationId = 'operation-al27301-001';
$contractId = str_repeat('e', 32);

$claims = $claims;
$claims['contract_id'] = $contractId;
$claims['operation_id'] = $operationId;
$claims['expected_receipt'] = ['record_id' => $receiptId, 'version_no' => 1];
$claims['participants'] = [[
    'record_id' => $participantId,
    'before_version' => 1,
    'after_version' => 2,
    'expected_content_hash' => $participantHash,
]];
$claims['expected_events'] = [
    [
        'event_type' => 'MEMORY_RECORD_CAS_REVISED',
        'entity_type' => 'memory_record',
        'entity_id' => $participantId,
        'actor_id' => $participantActor,
        'reason' => $participantReason,
        'payload' => [
            'expected_version' => 1,
            'new_version' => 2,
            'content_hash' => $participantHash,
        ],
    ],
    [
        'event_type' => 'MEMORY_RECORD_CREATED',
        'entity_type' => 'memory_record',
        'entity_id' => $receiptId,
        'actor_id' => $receiptActor,
        'reason' => $receiptReason,
        'payload' => [
            'record_type' => 'recovery_receipt',
            'content_hash' => null,
        ],
    ],
];

$intent = RecoveryReceiptCommitmentProtocol::createIntentCommitment($claims);
$receiptBase = [
    'operation_id' => $operationId,
    'outcome' => 'COMMITTED',
    'participant_results' => [[
        'record_id' => $participantId,
        'version_no' => 2,
        'content_hash' => $participantHash,
    ]],
];
$sealedReceipt = RecoveryReceiptCommitmentProtocol::sealReceiptContent($receiptBase, $intent);
$claims['expected_receipt']['content_hash'] = $sealedReceipt['content_hash'];
$claims['expected_events'][1]['payload']['content_hash'] = $sealedReceipt['content_hash'];
$contract = RecoveryReceiptManifestContract::create($claims);

// The registration is real: the same AL-182 database and the signed approval
// fixture are checked by the production provenance verifier and registry.
$pdo->exec('PRAGMA query_only = OFF');
$registered = RecoveryReceiptManifestRegistry::register(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic),
    'fixture:al27301-registrar',
    'Register AL-273-01 intent before synthetic persistence fixture',
    $now->modify('+10 seconds')->format('Y-m-d\TH:i:s\Z')
);
$assert(($registered['contract_hash'] ?? null) === $contract['contract_hash'], 'real AL-182 registration must bind final contract hash');
$assert(($registered['execution_authorized'] ?? null) === false, 'registration must remain non-authorizing');

$receiptRecord = [
    'record_id' => $receiptId,
    'namespace' => 'al27301/receipts',
    'record_type' => 'recovery_receipt',
    'logical_key' => $operationId,
    'title' => 'AL-273-01 committed recovery Receipt',
    'content' => $sealedReceipt['content'],
    'created_by' => $receiptActor,
    'change_reason' => $receiptReason,
];

$config = [
    'participant_id' => $participantId,
    'participant_content' => $participantContent,
    'participant_reason' => $participantReason,
    'participant_actor' => $participantActor,
    'receipt' => $receiptRecord,
];

$createSnapshotDatabase = static function (string $path, string $journalMode) use ($schema, $participantId): PDO {
    $pdo = new PDO('sqlite:' . $path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $actual = strtoupper((string) $pdo->query('PRAGMA journal_mode = ' . $journalMode)->fetchColumn());
    if ($actual !== $journalMode) {
        throw new RuntimeException('AL27301_JOURNAL_MODE_UNAVAILABLE:' . $journalMode . ':' . $actual);
    }
    $pdo->exec('PRAGMA synchronous = FULL');
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec($schema);
    $memory = new MemoryRepository($pdo);
    $memory->storeRecord([
        'record_id' => $participantId,
        'namespace' => 'al27301/participants',
        'record_type' => 'recovery_participant',
        'logical_key' => $participantId,
        'title' => 'AL-273-01 participant',
        'content' => ['state' => 'before', 'value' => 1],
        'created_by' => 'fixture:initializer',
        'change_reason' => 'AL27301_INITIAL_STATE',
    ]);
    unset($memory);
    return $pdo;
};

$reconcileFile = static function (PDO $ledgerPdo, string $databasePath, string $databaseIdentity) use ($contract): array {
    $snapshotPdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $result = UnifiedRecoveryEvidenceBinding::reconcile(
        $ledgerPdo,
        $snapshotPdo,
        'EXP-AL27298-001',
        $contract['contract_id'],
        $contract['contract_hash'],
        $contract['operation_id'],
        $databaseIdentity
    );
    unset($snapshotPdo);
    return $result;
};

$runCrashScenario = static function (string $journalMode, string $mode) use (
    $root, $schema, $participantId, $participantContent, $config, $reconcileFile, $pdo, $assert
): array {
    $directory = sys_get_temp_dir() . '/ithink-al27301-' . bin2hex(random_bytes(8));
    if (!mkdir($directory, 0700)) {
        throw new RuntimeException('AL27301_TEMP_DIRECTORY_CREATE_FAILED');
    }
    $databasePath = $directory . '/memory.sqlite';
    $markerPath = $directory . '/phase.marker';
    $configPath = $directory . '/worker-config.json';
    $workerPath = __DIR__ . '/al273_01_recovery_crash_worker.php';
    $process = null;
    $pipes = [];
    try {
        $initializer = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $actualMode = strtoupper((string) $initializer->query('PRAGMA journal_mode = ' . $journalMode)->fetchColumn());
        if ($actualMode !== $journalMode) {
            throw new RuntimeException('AL27301_JOURNAL_MODE_UNAVAILABLE:' . $journalMode);
        }
        $initializer->exec('PRAGMA synchronous = FULL');
        $initializer->exec('PRAGMA foreign_keys = ON');
        $initializer->exec($schema);
        $memory = new MemoryRepository($initializer);
        $memory->storeRecord([
            'record_id' => $participantId,
            'namespace' => 'al27301/participants',
            'record_type' => 'recovery_participant',
            'logical_key' => $participantId,
            'title' => 'AL-273-01 participant',
            'content' => ['state' => 'before', 'value' => 1],
            'created_by' => 'fixture:initializer',
            'change_reason' => 'AL27301_INITIAL_STATE',
        ]);
        unset($memory, $initializer);

        file_put_contents($configPath, json_encode($config, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        $command = [PHP_BINARY, $workerPath, '--worker', $databasePath, $mode, $markerPath, $configPath];
        $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $root);
        if (!is_resource($process)) {
            throw new RuntimeException('AL27301_WORKER_START_FAILED');
        }
        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $deadline = microtime(true) + 20.0;
        while (!is_file($markerPath)) {
            $status = proc_get_status($process);
            if (!($status['running'] ?? false)) {
                $stdout = stream_get_contents($pipes[1]);
                $stderr = stream_get_contents($pipes[2]);
                throw new RuntimeException('AL27301_WORKER_EXITED_BEFORE_MARKER stdout=' . $stdout . ' stderr=' . $stderr);
            }
            if (microtime(true) >= $deadline) {
                throw new RuntimeException('AL27301_CRASH_MARKER_TIMEOUT:' . $mode);
            }
            usleep(1000);
        }

        $marker = json_decode((string) file_get_contents($markerPath), true, 512, JSON_THROW_ON_ERROR);
        $assert(($marker['phase'] ?? null) === $mode, 'worker must stop at exact requested crash phase');
        $assert(($marker['database_path'] ?? null) === realpath($databasePath), 'worker marker must identify exact database');
        $assert(($marker['pid'] ?? null) === proc_get_status($process)['pid'], 'worker marker PID must match child process');

        if (!proc_terminate($process, 9)) {
            throw new RuntimeException('AL27301_WORKER_KILL_FAILED');
        }
        proc_close($process);
        $process = null;
        fclose($pipes[1]);
        fclose($pipes[2]);

        $verifyPdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $integrity = (string) $verifyPdo->query('PRAGMA integrity_check')->fetchColumn();
        $assert($integrity === 'ok', 'SQLite integrity_check must pass after process kill');
        unset($verifyPdo);

        $result = $reconcileFile($pdo, $databasePath, 'al27301:' . $journalMode . ':' . $mode);
        $expected = $mode === 'AFTER_COMMIT_BEFORE_ACK' ? 'COMMIT_CONFIRMED' : 'COMMIT_NOT_OBSERVED';
        $assert(($result['status'] ?? null) === $expected, 'unified reconciliation must classify ' . $mode . ' as ' . $expected);
        $assert(($result['execution_authorized'] ?? null) === false, 'recovery must never grant execution authorization');
        $assert(($result['automatic_replay'] ?? null) === 'FORBIDDEN', 'recovery must never permit automatic replay');

        return [
            'journal_mode' => $journalMode,
            'crash_phase' => $mode,
            'expected_status' => $expected,
            'observed_status' => $result['status'],
            'sqlite_integrity' => $integrity,
            'snapshot_id' => $result['snapshot_id'],
        ];
    } finally {
        if (is_resource($process)) {
            @proc_terminate($process, 9);
            @proc_close($process);
        }
        foreach ($pipes as $pipe) {
            if (is_resource($pipe)) {
                @fclose($pipe);
            }
        }
        foreach ([$markerPath, $configPath, $databasePath, $databasePath . '-journal', $databasePath . '-wal', $databasePath . '-shm'] as $file) {
            @unlink($file);
        }
        foreach (glob($markerPath . '.tmp.*') ?: [] as $temporary) {
            @unlink($temporary);
        }
        @rmdir($directory);
    }
};

$crashResults = [];
foreach (['DELETE', 'WAL'] as $journalMode) {
    foreach (['AFTER_FIRST_WRITE', 'AFTER_ALL_WRITES_BEFORE_COMMIT', 'AFTER_COMMIT_BEFORE_ACK'] as $mode) {
        $crashResults[] = $runCrashScenario($journalMode, $mode);
    }
}

// A committed partial state is distinguishable from a clean rollback.
$partialDirectory = sys_get_temp_dir() . '/ithink-al27301-partial-' . bin2hex(random_bytes(8));
mkdir($partialDirectory, 0700);
$partialPath = $partialDirectory . '/memory.sqlite';
$partialPdo = $createSnapshotDatabase($partialPath, 'DELETE');
$partialMemory = new MemoryRepository($partialPdo);
$partialMemory->compareAndSwapRecord(
    $participantId,
    1,
    $participantContent,
    $participantReason,
    $participantActor
);
unset($partialMemory, $partialPdo);
$partial = $reconcileFile($pdo, $partialPath, 'al27301:partial');
$assert(($partial['status'] ?? null) === 'COMMIT_PARTIAL_OR_CORRUPT', 'participant revision without Receipt must be partial/corrupt');
$assert(($partial['reconciliation']['receipt_state'] ?? null) === 'ABSENT', 'partial fixture must explicitly report absent Receipt');
foreach ([$partialPath, $partialPath . '-journal', $partialPath . '-wal', $partialPath . '-shm'] as $file) {
    @unlink($file);
}
@rmdir($partialDirectory);

// A failed snapshot acquisition is uncertainty, not a negative observation.
$unknownPdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$unknown = UnifiedRecoveryEvidenceBinding::reconcile(
    $pdo,
    $unknownPdo,
    'EXP-AL27298-001',
    $contract['contract_id'],
    $contract['contract_hash'],
    $contract['operation_id'],
    'al27301:missing-schema'
);
$assert(($unknown['status'] ?? null) === 'COMMIT_UNKNOWN', 'snapshot read failure must remain unknown');
$assert(($unknown['evidence_binding_status'] ?? null) === 'SNAPSHOT_READ_FAILED', 'unknown result must explain snapshot acquisition failure');
$assert(($unknown['execution_authorized'] ?? null) === false, 'unknown result must not grant execution authorization');
$assert(($unknown['automatic_replay'] ?? null) === 'FORBIDDEN', 'unknown result must forbid automatic replay');

echo json_encode([
    'test' => 'AL-273-01 End-to-End Recovery Evidence Integration',
    'status' => 'AUTHORED_NOT_EXECUTED',
    'assertions' => $assertions,
    'crash_scenarios' => count($crashResults),
    'crash_results' => $crashResults,
    'classification_coverage' => [
        'COMMIT_CONFIRMED' => true,
        'COMMIT_NOT_OBSERVED' => true,
        'COMMIT_PARTIAL_OR_CORRUPT' => true,
        'COMMIT_UNKNOWN' => true,
    ],
    'prior_fixture' => 'AL-272-98_SIGNED_PROVENANCE_AND_REGISTRATION',
    'runtime_execution' => 'NOT_RUN',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
