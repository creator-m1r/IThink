<?php
declare(strict_types=1);

/**
 * AL-272-89 crash-boundary test:
 * kill an independent worker immediately after durable gate acquisition,
 * then verify that the gate remains HELD and is not automatically released.
 *
 * Unix/POSIX test only. No external adapter or network call is performed.
 *
 * Usage:
 *   php al272_89_crash_after_gate_acquire.php
 */

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\OwnerInFlightConcurrencyGateService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27289CrashAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-89 CRASH TEST FAIL: ' . $message);
    }
}

if (($argv[1] ?? '') === '--worker') {
    if (count($argv) !== 4) {
        fwrite(STDERR, "WORKER_USAGE_INVALID\n");
        exit(64);
    }
    [, , $databasePath, $barrierPath] = $argv;
    $readyPath = $barrierPath . '.ready';
    if (file_put_contents($readyPath, (string) getmypid(), LOCK_EX) === false) {
        throw new RuntimeException('READY_MARKER_WRITE_FAILED');
    }
    $deadline = microtime(true) + 15.0;
    while (!is_file($barrierPath)) {
        if (microtime(true) >= $deadline) {
            throw new RuntimeException('CRASH_TEST_BARRIER_TIMEOUT');
        }
        usleep(1000);
    }
    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 2,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 2000');
    $gate = new OwnerInFlightConcurrencyGateService(new MemoryRepository($pdo));
    $result = $gate->acquire(
        'owner-crash-check',
        'r-' . hash('sha256', 'al27289-crash-after-acquire'),
        'worker-crash-check',
        'al27289-crash-test',
        gmdate('Y-m-d\TH:i:s\Z')
    );
    echo json_encode($result, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    fflush(STDOUT);
    // Parent sends SIGKILL after reading the durable acquisition result.
    while (true) {
        usleep(100000);
    }
}

if (PHP_OS_FAMILY === 'Windows') {
    throw new RuntimeException('UNSUPPORTED_TEST_PLATFORM: POSIX SIGKILL is required');
}
if (!function_exists('proc_open')) {
    throw new RuntimeException('PROC_OPEN_UNAVAILABLE');
}

$root = dirname(__DIR__, 2);
$schemaPath = $root . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
al27289CrashAssert(is_string($schema) && $schema !== '', 'canonical Memory Core schema unavailable');

$directory = sys_get_temp_dir() . '/ithink-al27289-crash-' . bin2hex(random_bytes(8));
al27289CrashAssert(mkdir($directory, 0700), 'temporary directory creation failed');
$databasePath = $directory . '/memory.sqlite';
$barrierPath = $directory . '/release.barrier';
$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA journal_mode = DELETE');
$pdo->exec('PRAGMA synchronous = FULL');
$pdo->exec($schema);
unset($pdo);

$process = null;
$pipes = [];
try {
    $process = proc_open(
        [PHP_BINARY, __FILE__, '--worker', $databasePath, $barrierPath],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
        $root
    );
    al27289CrashAssert(is_resource($process), 'crash worker failed to start');
    fclose($pipes[0]);
    stream_set_blocking($pipes[1], true);
    stream_set_blocking($pipes[2], true);

    $readyDeadline = microtime(true) + 15.0;
    while (!is_file($barrierPath . '.ready')) {
        if (microtime(true) >= $readyDeadline) {
            throw new RuntimeException('CRASH_WORKER_READY_TIMEOUT');
        }
        usleep(1000);
    }
    al27289CrashAssert(file_put_contents($barrierPath, "release\n", LOCK_EX) !== false, 'barrier release failed');

    $read = [$pipes[1]];
    $write = [];
    $except = [];
    $readable = stream_select($read, $write, $except, 15);
    al27289CrashAssert($readable === 1, 'worker did not report acquisition before deadline');
    $line = fgets($pipes[1]);
    $acquisition = json_decode(trim((string) $line), true);
    al27289CrashAssert(is_array($acquisition), 'worker acquisition result is invalid JSON');
    al27289CrashAssert(($acquisition['status'] ?? null) === 'OWNER_GATE_ACQUIRED', 'worker did not durably acquire gate');
    al27289CrashAssert(($acquisition['permitted'] ?? false) === true, 'worker acquisition was not permitted');

    // Simulate an abrupt process loss after acquisition and before normal release.
    proc_terminate($process, 9);
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($process);
    $process = null;

    $verifyPdo = new PDO('sqlite:' . $databasePath);
    $inspection = (new OwnerInFlightConcurrencyGateService(new MemoryRepository($verifyPdo)))
        ->inspect('owner-crash-check');
    al27289CrashAssert(($inspection['status'] ?? null) === 'GATE_STATE_VERIFIED', 'gate journal failed verification after worker death');
    al27289CrashAssert(($inspection['gate_status'] ?? null) === 'HELD', 'gate was incorrectly released after worker death');
    al27289CrashAssert(($inspection['operation_id'] ?? null) === ('r-' . hash('sha256', 'al27289-crash-after-acquire')), 'gate owner changed after worker death');
    al27289CrashAssert((int) ($inspection['fencing_token'] ?? 0) === 1, 'fencing generation changed after worker death');

    echo json_encode([
        'experiment' => 'EXP-213-CRASH-AFTER-GATE-ACQUIRE',
        'status' => 'PASS',
        'worker_termination' => 'SIGKILL_AFTER_DURABLE_ACQUIRE',
        'gate_after_restart' => $inspection['gate_status'],
        'fencing_token' => $inspection['fencing_token'],
        'automatic_release' => 'FORBIDDEN_AND_NOT_OBSERVED',
        'network_call' => 'NOT_PERFORMED',
    ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} finally {
    if (is_resource($process)) {
        @proc_terminate($process, 9);
        @proc_close($process);
    }
    foreach ([$barrierPath, $barrierPath . '.ready', $databasePath, $databasePath . '-journal', $databasePath . '-wal', $databasePath . '-shm'] as $path) {
        @unlink($path);
    }
    @rmdir($directory);
}
