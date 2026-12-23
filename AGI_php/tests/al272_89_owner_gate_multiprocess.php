<?php
declare(strict_types=1);

/**
 * AL-272-89 same-host, same-file multi-process integration harness.
 *
 * Usage:
 *   php al272_89_owner_gate_multiprocess.php [2,4,8,16,32]
 *
 * This test harness deliberately uses independent PHP processes and a
 * persistent SQLite file. It does not invoke an external adapter.
 */

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;

function al27289Assert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-89 FAIL: ' . $message);
    }
}

function al27289Run(int $workerCount, string $requestedJournalMode): array
{
    $requestedJournalMode = strtoupper($requestedJournalMode);
    al27289Assert(in_array($requestedJournalMode, ['DELETE', 'WAL'], true), 'journal mode must be DELETE or WAL');
    if ($workerCount < 2 || $workerCount > 32) {
        throw new InvalidArgumentException('Worker count must be between 2 and 32');
    }
    if (!function_exists('proc_open')) {
        throw new RuntimeException('PROC_OPEN_UNAVAILABLE');
    }

    $root = dirname(__DIR__, 2);
    $schemaPath = $root . '/database/schema/001_memory_core.sql';
    $schema = file_get_contents($schemaPath);
    al27289Assert(is_string($schema) && $schema !== '', 'canonical Memory Core schema is unavailable');

    $directory = sys_get_temp_dir() . '/ithink-al27289-' . bin2hex(random_bytes(8));
    al27289Assert(mkdir($directory, 0700), 'temporary test directory creation failed');
    $databasePath = $directory . '/memory.sqlite';
    $barrierPath = $directory . '/release.barrier';
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $actualJournalMode = strtoupper((string) $pdo->query('PRAGMA journal_mode = ' . $requestedJournalMode)->fetchColumn());
    al27289Assert($actualJournalMode === $requestedJournalMode, 'requested journal mode unavailable: ' . $requestedJournalMode . '; observed ' . $actualJournalMode);
    $pdo->exec('PRAGMA synchronous = FULL');
    $pdo->exec($schema);
    unset($pdo);

    $canonicalPath = realpath($databasePath);
    al27289Assert(is_string($canonicalPath), 'database canonical path is unavailable');
    $parentStat = stat($canonicalPath);
    al27289Assert(is_array($parentStat), 'database identity is unavailable');
    $parentIdentity = [(int) $parentStat['dev'], (int) $parentStat['ino']];

    $ownerId = 'owner-multiprocess';
    $processes = [];
    $pipesByWorker = [];
    $workerPath = __DIR__ . '/al272_89_owner_gate_worker.php';

    try {
        for ($index = 0; $index < $workerCount; $index++) {
            $workerId = 'worker-' . str_pad((string) $index, 2, '0', STR_PAD_LEFT);
            $requestId = 'r-' . hash('sha256', 'al27289:' . $workerCount . ':' . $workerId);
            $command = [
                PHP_BINARY, $workerPath, '--worker', $canonicalPath,
                $ownerId, $workerId, $requestId, $barrierPath, $directory . '/' . $workerId . '.ready',
            ];
            $descriptorSpec = [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ];
            $pipes = [];
            $process = proc_open($command, $descriptorSpec, $pipes, $root);
            al27289Assert(is_resource($process), 'worker process failed to start: ' . $workerId);
            fclose($pipes[0]);
            stream_set_blocking($pipes[1], true);
            stream_set_blocking($pipes[2], true);
            $processes[$workerId] = $process;
            $pipesByWorker[$workerId] = [$pipes[1], $pipes[2], $requestId];
        }

        // Wait until every independent process has reached the barrier.
        $readyDeadline = microtime(true) + 15.0;
        while (count(glob($directory . '/*.ready') ?: []) < $workerCount) {
            if (microtime(true) >= $readyDeadline) {
                throw new RuntimeException('WORKER_READY_BARRIER_TIMEOUT');
            }
            usleep(1000);
        }
        al27289Assert(file_put_contents($barrierPath, "release\\n", LOCK_EX) !== false, 'barrier release failed');

        $results = [];
        foreach ($processes as $workerId => $process) {
            [$stdout, $stderr, $requestId] = $pipesByWorker[$workerId];
            $output = stream_get_contents($stdout);
            $errorOutput = stream_get_contents($stderr);
            fclose($stdout);
            fclose($stderr);
            $exitCode = proc_close($process);
            $decoded = json_decode(trim((string) $output), true);
            al27289Assert(is_array($decoded), 'worker emitted invalid JSON: ' . $workerId . ' stderr=' . $errorOutput);
            al27289Assert($exitCode === 0, 'worker failed: ' . $workerId . ' stderr=' . $errorOutput);
            al27289Assert(($decoded['request_id'] ?? null) === $requestId, 'worker request identity mismatch');
            al27289Assert(($decoded['database_path'] ?? null) === $canonicalPath, 'worker opened a different canonical database path');
            al27289Assert(($decoded['journal_mode'] ?? null) === $requestedJournalMode, 'worker observed a different SQLite journal mode');
            $identity = $decoded['database_identity'] ?? [];
            al27289Assert(
                [(int) ($identity['device'] ?? -1), (int) ($identity['inode'] ?? -1)] === $parentIdentity,
                'worker opened a different database device/inode'
            );
            $results[] = $decoded;
        }

        $permitted = array_values(array_filter(
            $results,
            static fn(array $item): bool => ($item['result']['permitted'] ?? false) === true
        ));
        al27289Assert(count($permitted) === 1, 'expected exactly one admitted worker; observed ' . count($permitted));

        foreach ($results as $item) {
            $result = $item['result'] ?? [];
            if (($result['permitted'] ?? false) !== true) {
                al27289Assert(
                    in_array($result['status'] ?? null, [
                        'OWNER_ALREADY_IN_FLIGHT',
                        'OWNER_GATE_ACQUIRE_RACE_LOST',
                        'GATE_INITIALIZATION_RACE_REQUIRES_REINSPECTION',
                        'SQLITE_CONTENTION_FAIL_CLOSED',
                    ], true),
                    'losing worker did not fail closed: ' . ($result['status'] ?? 'missing status')
                );
            }
        }

        $verifyPdo = new PDO('sqlite:' . $canonicalPath);
        $memory = new MemoryRepository($verifyPdo);
        // Record ID is intentionally derived by the service; verify through the public gate API.
        $inspection = (new \IThink\AgiPhp\Analysis\OwnerInFlightConcurrencyGateService($memory))
            ->inspect($ownerId);
        al27289Assert(($inspection['status'] ?? null) === 'GATE_STATE_VERIFIED', 'final gate journal failed verification');
        al27289Assert(($inspection['gate_status'] ?? null) === 'HELD', 'winning gate must remain held; harness must not release it');
        al27289Assert((int) ($inspection['fencing_token'] ?? 0) === 1, 'exactly one fencing generation must be consumed');
        al27289Assert(($inspection['operation_id'] ?? null) === ($permitted[0]['request_id'] ?? null), 'gate owner operation does not match sole winner');

        return [
            'status' => 'PASS',
            'worker_count' => $workerCount,
            'admitted_count' => count($permitted),
            'blocked_count' => $workerCount - count($permitted),
            'journal_mode' => $requestedJournalMode,
            'database_path' => $canonicalPath,
            'database_identity' => ['device' => $parentIdentity[0], 'inode' => $parentIdentity[1]],
            'fencing_token' => $inspection['fencing_token'],
            'winner_worker_id' => $permitted[0]['worker_id'],
            'network_call' => 'NOT_PERFORMED',
        ];
    } finally {
        foreach ($processes as $process) {
            if (is_resource($process)) {
                @proc_terminate($process);
                @proc_close($process);
            }
        }
        // Keep the database and result evidence when AL27289_KEEP_ARTIFACTS=1.
        if (getenv('AL27289_KEEP_ARTIFACTS') !== '1') {
            @unlink($barrierPath);
            @unlink($databasePath);
            @unlink($databasePath . '-journal');
            @unlink($databasePath . '-wal');
            @unlink($databasePath . '-shm');
            @rmdir($directory);
        }
    }
}

$counts = $argv[1] ?? '2,4,8';
$journalMode = strtoupper($argv[2] ?? 'DELETE');
$workerCounts = array_values(array_unique(array_map('intval', explode(',', $counts))));
$all = [];
foreach ($workerCounts as $count) {
    $all[] = al27289Run($count, $journalMode);
}
echo json_encode([
    'experiment' => 'EXP-213',
    'scenario_group' => 'same_host_same_file_simultaneous_acquisition',
    'requested_journal_mode' => $journalMode,
    'runs' => $all,
    'execution_scope' => 'TEST_ONLY_NO_EXTERNAL_ADAPTER_CALL',
], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
