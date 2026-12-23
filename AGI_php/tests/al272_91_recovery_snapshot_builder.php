<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AdmissionRecoverySnapshotBuilder;
use IThink\AgiPhp\Analysis\OwnerInFlightConcurrencyGateService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27291Assert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-91 FAIL: ' . $message);
    }
}

$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
al27291Assert(is_string($schema) && $schema !== '', 'canonical Memory Core schema must be readable');

$directory = sys_get_temp_dir() . '/ithink-al27291-' . bin2hex(random_bytes(8));
al27291Assert(mkdir($directory, 0700), 'temporary test directory creation failed');
$databasePath = $directory . '/memory.sqlite';

try {
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA journal_mode = DELETE');
    $pdo->exec('PRAGMA synchronous = FULL');
    $pdo->exec($schema);
    $memory = new MemoryRepository($pdo);
    $builder = new AdmissionRecoverySnapshotBuilder($memory);

    $missing = $builder->build('owner-missing');
    al27291Assert(($missing['status'] ?? null) === 'NO_GATE_TO_INSPECT', 'missing gate must remain read-only no-op');
    al27291Assert(($missing['mutation'] ?? null) === 'NOT_PERFORMED', 'missing gate inspection must not mutate');

    $ownerId = 'owner-test';
    $requestId = 'r-' . hash('sha256', 'al27291-read-only-snapshot');
    $gate = new OwnerInFlightConcurrencyGateService($memory);
    $acquired = $gate->acquire(
        $ownerId,
        $requestId,
        'worker-test',
        'al27291-test',
        '2026-12-22T00:00:00Z'
    );
    al27291Assert(($acquired['permitted'] ?? false) === true, 'fixture gate must be acquired');

    $before = $gate->inspect($ownerId);
    $snapshot = $builder->build($ownerId);
    $after = $gate->inspect($ownerId);

    al27291Assert(($snapshot['status'] ?? null) === 'READ_ONLY_RECOVERY_SNAPSHOT_BUILT', 'snapshot should be built');
    al27291Assert(($snapshot['snapshot']['gate_status'] ?? null) === 'HELD', 'gate must remain HELD in snapshot');
    al27291Assert(($snapshot['snapshot']['phase'] ?? null) === 'GATE_ACQUIRED', 'exact gate phase must be retained');
    al27291Assert(($snapshot['snapshot']['attempt_intent_state'] ?? null) === 'ABSENT', 'no attempt intent should be represented as ABSENT before intent phase');
    al27291Assert(($snapshot['snapshot']['supervisor_evidence_verified'] ?? null) === false, 'builder must not accept caller-forged supervisor booleans');
    al27291Assert(($snapshot['snapshot']['human_approval'] ?? null) === false, 'builder must not accept caller-forged human approval');
    al27291Assert(($snapshot['classification']['decision'] ?? null) === 'HOLD_FOR_PRE_DISPATCH_ATTESTATION', 'pre-dispatch gate without attestations must remain held');
    al27291Assert(($snapshot['network_call'] ?? null) === 'NOT_PERFORMED', 'builder must not perform network calls');
    al27291Assert(($snapshot['mutation'] ?? null) === 'NOT_PERFORMED', 'builder must not mutate Memory Core');
    al27291Assert(($snapshot['adapter_capability'] ?? null) === 'ABSENT', 'builder must not possess adapter capability');
    al27291Assert(($before['record_version'] ?? null) === ($after['record_version'] ?? null), 'builder must not append gate versions');
    al27291Assert(($before['journal_head_hash'] ?? null) === ($after['journal_head_hash'] ?? null), 'builder must not alter gate journal');

    $threw = false;
    try {
        $builder->build('X');
    } catch (InvalidArgumentException) {
        $threw = true;
    }
    al27291Assert($threw, 'invalid owner identity must be rejected');

    echo json_encode([
        'status' => 'AUTHORED_ASSERTIONS_PASS',
        'experiment' => 'AL-272-91-READ-ONLY-SNAPSHOT-BUILDER',
        'assertion_count' => 16,
        'runtime_execution' => 'NOT_RUN',
        'network_call' => 'NOT_PERFORMED',
        'memory_mutation' => 'NOT_PERFORMED',
    ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} finally {
    unset($memory, $pdo);
    foreach ([$databasePath, $databasePath . '-journal', $databasePath . '-wal', $databasePath . '-shm'] as $path) {
        @unlink($path);
    }
    @rmdir($directory);
}
