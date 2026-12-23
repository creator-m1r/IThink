<?php
declare(strict_types=1);

/**
 * AL-272-93 process-crash recovery harness.
 *
 * Usage:
 *   php al272_93_memory_crash_recovery.php [DELETE|WAL]
 *
 * Each scenario starts a real child PHP process and kills it with signal 9
 * after a deterministic marker. The parent then opens the same SQLite file
 * and verifies the committed database state from a fresh connection.
 */

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;

function al27293Assert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-93 FAIL: ' . $message);
    }
}

function al27293Record(string $id): array
{
    return [
        'record_id' => $id,
        'namespace' => 'al27293/fixtures',
        'record_type' => 'crash_recovery_fixture',
        'logical_key' => $id,
        'title' => 'AL-272-93 fixture ' . $id,
        'content' => ['value' => 1, 'recovery_test' => 'initial'],
        'created_by' => 'al27293-parent',
        'change_reason' => 'AL27293_INITIAL_FIXTURE',
    ];
}

function al27293RunScenario(string $mode, string $journalMode): array
{
    $root = dirname(__DIR__, 2);
    $schemaPath = $root . '/database/schema/001_memory_core.sql';
    $schema = file_get_contents($schemaPath);
    al27293Assert(is_string($schema) && $schema !== '', 'canonical Memory Core schema is unavailable');
    al27293Assert(function_exists('proc_open'), 'proc_open is unavailable');
    al27293Assert(function_exists('proc_terminate'), 'proc_terminate is unavailable');
    al27293Assert(PHP_OS_FAMILY !== 'Windows', 'SIGKILL-style process termination requires POSIX signal semantics');

    $directory = sys_get_temp_dir() . '/ithink-al27293-' . bin2hex(random_bytes(8));
    al27293Assert(mkdir($directory, 0700), 'temporary directory creation failed');
    $databasePath = $directory . '/memory.sqlite';
    $markerPath = $directory . '/phase.marker';
    $workerPath = __DIR__ . '/al272_93_memory_crash_worker.php';
    $process = null;
    $pipes = [];

    try {
        $pdo = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $actualMode = strtoupper((string) $pdo->query('PRAGMA journal_mode = ' . $journalMode)->fetchColumn());
        al27293Assert($actualMode === $journalMode, 'requested journal mode unavailable: ' . $journalMode . '; observed ' . $actualMode);
        $pdo->exec('PRAGMA synchronous = FULL');
        $pdo->exec('PRAGMA busy_timeout = 5000');
        $pdo->exec($schema);
        $memory = new MemoryRepository($pdo);
        $memory->storeRecord(al27293Record('crash-record-a'));
        $memory->storeRecord(al27293Record('crash-record-b'));
        $initialEvents = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();
        al27293Assert($initialEvents === 2, 'fixture must begin with exactly two creation events');
        unset($memory, $pdo);

        $canonicalPath = realpath($databasePath);
        al27293Assert(is_string($canonicalPath), 'database canonical path unavailable');
        $command = [PHP_BINARY, $workerPath, '--worker', $canonicalPath, $mode, $markerPath];
        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = proc_open($command, $descriptorSpec, $pipes, $root);
        al27293Assert(is_resource($process), 'crash worker failed to start');
        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $deadline = microtime(true) + 20.0;
        while (!is_file($markerPath)) {
            $status = proc_get_status($process);
            if (!($status['running'] ?? false)) {
                $stdout = stream_get_contents($pipes[1]);
                $stderr = stream_get_contents($pipes[2]);
                throw new RuntimeException('WORKER_EXITED_BEFORE_CRASH_MARKER stdout=' . $stdout . ' stderr=' . $stderr);
            }
            if (microtime(true) >= $deadline) {
                throw new RuntimeException('CRASH_MARKER_TIMEOUT:' . $mode);
            }
            usleep(1000);
        }

        $workerStatusAtCheckpoint = proc_get_status($process);
        al27293Assert(($workerStatusAtCheckpoint['running'] ?? false) === true, 'worker must still be blocked at the requested crash checkpoint');
        $markerJson = file_get_contents($markerPath);
        $marker = json_decode((string) $markerJson, true, 512, JSON_THROW_ON_ERROR);
        al27293Assert(($marker['pid'] ?? null) === proc_get_status($process)['pid'], 'marker PID does not match child process');
        al27293Assert(($marker['database_path'] ?? null) === $canonicalPath, 'worker marker database identity mismatch');
        al27293Assert(($marker['journal_mode'] ?? null) === $journalMode, 'worker observed a different SQLite journal mode');
        al27293Assert(($marker['synchronous'] ?? null) === 2, 'worker did not observe SQLite synchronous=FULL (2)');

        $phaseExpected = [
            'AFTER_FIRST_WRITE' => 'FIRST_WRITE_STAGED_INSIDE_UNCOMMITTED_SQLITE_TRANSACTION',
            'AFTER_ALL_WRITES_BEFORE_COMMIT' => 'ALL_WRITES_AND_RECEIPT_STAGED_BEFORE_SQLITE_COMMIT',
            'AFTER_COMMIT_BEFORE_ACK' => 'SQLITE_COMMIT_RETURNED_BEFORE_CALLER_ACKNOWLEDGEMENT',
        ];
        al27293Assert(($marker['phase'] ?? null) === $phaseExpected[$mode], 'worker reached an unexpected crash phase');

        // Signal 9 prevents PHP shutdown handlers or finally blocks from
        // gracefully changing the transaction outcome.
        al27293Assert(proc_terminate($process, 9), 'SIGKILL-equivalent process termination failed');
        $closeCode = proc_close($process);
        $process = null;
        fclose($pipes[1]);
        fclose($pipes[2]);

        $verifyPdo = new PDO('sqlite:' . $canonicalPath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $verifyPdo->exec('PRAGMA busy_timeout = 5000');
        $integrity = (string) $verifyPdo->query('PRAGMA integrity_check')->fetchColumn();
        al27293Assert($integrity === 'ok', 'SQLite integrity_check failed after worker termination: ' . $integrity);
        $verify = new MemoryRepository($verifyPdo);

        $recordA = $verify->getRecord('crash-record-a');
        $recordB = $verify->getRecord('crash-record-b');
        $receipt = $verify->getRecord('crash-recovery-receipt');
        $eventCount = (int) $verifyPdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();

        if ($mode === 'AFTER_COMMIT_BEFORE_ACK') {
            al27293Assert((int) $recordA['current_version'] === 2, 'committed first record revision is missing');
            al27293Assert((int) $recordB['current_version'] === 2, 'committed second record revision is missing');
            al27293Assert(($recordA['content']['value'] ?? null) === 2, 'committed first record content mismatch');
            al27293Assert(($recordB['content']['value'] ?? null) === 2, 'committed second record content mismatch');
            $expectedContentHash = hash('sha256', MemoryRepository::encodeCanonical(['value' => 2, 'recovery_test' => 'committed']));
            al27293Assert(($recordA['content_hash'] ?? null) === $expectedContentHash, 'committed first revision content hash mismatch');
            al27293Assert(($recordB['content_hash'] ?? null) === $expectedContentHash, 'committed second revision content hash mismatch');
            al27293Assert($verify->getRecord('crash-record-a', 2) !== null, 'exact committed revision A cannot be loaded');
            al27293Assert($verify->getRecord('crash-record-b', 2) !== null, 'exact committed revision B cannot be loaded');
            al27293Assert($receipt !== null && (int) $receipt['version_no'] === 1, 'committed recovery receipt is missing');
            al27293Assert(($receipt['content']['external_replay'] ?? null) === 'FORBIDDEN', 'receipt replay prohibition missing');
            al27293Assert($eventCount === 5, 'expected two fixture events plus two CAS events and one receipt event');
            $expectedOutcome = 'COMMIT_DURABLE_ACK_UNKNOWN';
        } else {
            al27293Assert((int) $recordA['current_version'] === 1, 'uncommitted first record revision survived process kill');
            al27293Assert((int) $recordB['current_version'] === 1, 'uncommitted second record revision survived process kill');
            al27293Assert(($recordA['content']['value'] ?? null) === 1, 'first fixture content changed despite uncommitted transaction');
            al27293Assert(($recordB['content']['value'] ?? null) === 1, 'second fixture content changed despite uncommitted transaction');
            al27293Assert($verify->getRecord('crash-record-a', 2) === null, 'uncommitted exact revision A survived process kill');
            al27293Assert($verify->getRecord('crash-record-b', 2) === null, 'uncommitted exact revision B survived process kill');
            al27293Assert($receipt === null, 'uncommitted receipt survived process kill');
            al27293Assert($eventCount === 2, 'uncommitted events survived process kill');
            $expectedOutcome = 'UNCOMMITTED_TRANSACTION_ROLLED_BACK';
        }

        $sqliteVersion = (string) $verifyPdo->query('SELECT sqlite_version()')->fetchColumn();
        $pdoClientVersion = $verifyPdo->getAttribute(PDO::ATTR_CLIENT_VERSION);
        unset($verify, $verifyPdo);
        return [
            'scenario' => $mode,
            'journal_mode' => $journalMode,
            'observed_phase' => $marker['phase'],
            'worker_pid' => $marker['pid'],
            'worker_synchronous' => $marker['synchronous'],
            'worker_close_code' => $closeCode,
            'expected_outcome' => $expectedOutcome,
            'observed_outcome' => 'VERIFIED_BY_FRESH_CONNECTION',
            'sqlite_integrity' => $integrity,
            'php_version' => PHP_VERSION,
            'sqlite_version' => $sqliteVersion,
            'pdo_client_version' => $pdoClientVersion,
            'os_family' => PHP_OS_FAMILY,
            'source_revision' => getenv('GITHUB_SHA') ?: null,
            'event_count' => $eventCount,
            'external_adapter_calls' => 'NOT_PERFORMED',
            'automatic_replay' => 'FORBIDDEN',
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
        foreach ([$markerPath, $databasePath, $databasePath . '-journal', $databasePath . '-wal', $databasePath . '-shm'] as $file) {
            @unlink($file);
        }
        foreach (glob($markerPath . '.tmp.*') ?: [] as $temporaryMarker) {
            @unlink($temporaryMarker);
        }
        @rmdir($directory);
    }
}

$journalMode = strtoupper($argv[1] ?? 'DELETE');
al27293Assert(in_array($journalMode, ['DELETE', 'WAL'], true), 'journal mode must be DELETE or WAL');

$modes = ['AFTER_FIRST_WRITE', 'AFTER_ALL_WRITES_BEFORE_COMMIT', 'AFTER_COMMIT_BEFORE_ACK'];
$results = [];
foreach ($modes as $mode) {
    $results[] = al27293RunScenario($mode, $journalMode);
}

echo json_encode([
    'experiment' => 'EXP-217',
    'status' => 'PASS',
    'journal_mode' => $journalMode,
    'scenario_count' => count($results),
    'results' => $results,
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
