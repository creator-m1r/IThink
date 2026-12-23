<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryTransactionContext;

if (($argv[1] ?? '') !== '--worker' || count($argv) !== 5) {
    fwrite(STDERR, "USAGE: worker --worker DB_PATH MODE MARKER_PATH\n");
    exit(64);
}

[, , $databasePath, $mode, $markerPath] = $argv;
if (!in_array($mode, ['AFTER_FIRST_WRITE', 'AFTER_ALL_WRITES_BEFORE_COMMIT', 'AFTER_COMMIT_BEFORE_ACK'], true)) {
    fwrite(STDERR, "INVALID_MODE\n");
    exit(64);
}

function al27293MarkerAndWait(string $markerPath, string $phase): never
{
    $payload = json_encode([
        'phase' => $phase,
        'pid' => getmypid(),
        'database_path' => realpath(dirname($markerPath) . '/memory.sqlite'),
        'marker_created_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    if (file_put_contents($markerPath, $payload, LOCK_EX) === false) {
        throw new RuntimeException('CRASH_PHASE_MARKER_WRITE_FAILED');
    }
    // The parent process deliberately SIGKILLs this worker after observing
    // the marker. No timeout or self-recovery is allowed in this critical wait.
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
    $memory = new MemoryRepository($pdo);

    $memory->transaction(static function (MemoryTransactionContext $tx) use ($mode, $markerPath): void {
        $tx->compareAndSwapRecord(
            'crash-record-a',
            1,
            ['value' => 2, 'recovery_test' => 'committed'],
            'AL27293_CRASH_FIXTURE_A',
            'al27293-worker'
        );

        if ($mode === 'AFTER_FIRST_WRITE') {
            al27293MarkerAndWait($markerPath, 'FIRST_WRITE_DURABLE_ONLY_INSIDE_UNCOMMITTED_TRANSACTION');
        }

        $tx->compareAndSwapRecord(
            'crash-record-b',
            1,
            ['value' => 2, 'recovery_test' => 'committed'],
            'AL27293_CRASH_FIXTURE_B',
            'al27293-worker'
        );
        $tx->storeRecord([
            'record_id' => 'crash-recovery-receipt',
            'namespace' => 'al27293/receipts',
            'record_type' => 'crash_recovery_receipt_test',
            'logical_key' => 'crash-receipt',
            'title' => 'AL-272-93 crash recovery receipt',
            'content' => [
                'record_a_expected_version' => 2,
                'record_b_expected_version' => 2,
                'scenario' => $mode,
                'external_replay' => 'FORBIDDEN',
            ],
            'created_by' => 'al27293-worker',
            'change_reason' => 'AL27293_CRASH_RECOVERY_FIXTURE',
        ]);

        if ($mode === 'AFTER_ALL_WRITES_BEFORE_COMMIT') {
            al27293MarkerAndWait($markerPath, 'ALL_WRITES_AND_RECEIPT_STAGED_BEFORE_ROOT_COMMIT');
        }
    });

    if ($mode === 'AFTER_COMMIT_BEFORE_ACK') {
        al27293MarkerAndWait($markerPath, 'ROOT_COMMIT_RETURNED_BEFORE_CALLER_ACKNOWLEDGEMENT');
    }

    fwrite(STDOUT, json_encode([
        'status' => 'WORKER_COMPLETED',
        'mode' => $mode,
        'pid' => getmypid(),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL);
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ':' . $error->getMessage() . PHP_EOL);
    exit(1);
}
