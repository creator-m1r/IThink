<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\OwnerInFlightConcurrencyGateService;
use IThink\AgiPhp\Memory\MemoryRepository;

if (($argv[1] ?? '') !== '--worker' || count($argv) !== 8) {
    fwrite(STDERR, "USAGE: worker --worker DB_PATH OWNER_ID WORKER_ID REQUEST_ID BARRIER_PATH READY_PATH\n");
    exit(64);
}

[, , $databasePath, $ownerId, $workerId, $requestId, $barrierPath, $readyPath] = $argv;
try {
    if (file_put_contents($readyPath, (string) getmypid(), LOCK_EX) === false) {
        throw new RuntimeException('READY_MARKER_WRITE_FAILED');
    }
    $deadline = microtime(true) + 15.0;
    while (!is_file($barrierPath)) {
        if (microtime(true) >= $deadline) {
            throw new RuntimeException('BARRIER_TIMEOUT');
        }
        usleep(1000);
    }

    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 2,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 2000');
    $journalMode = strtoupper((string) $pdo->query('PRAGMA journal_mode')->fetchColumn());
    $memory = new MemoryRepository($pdo);
    $gate = new OwnerInFlightConcurrencyGateService($memory);
    $result = $gate->acquire(
        $ownerId,
        $requestId,
        $workerId,
        'al27289-multiprocess-harness',
        gmdate('Y-m-d\TH:i:s\Z')
    );
    echo json_encode([
        'worker_id' => $workerId,
        'request_id' => $requestId,
        'pid' => getmypid(),
        'database_path' => realpath($databasePath),
        'database_identity' => databaseIdentity($databasePath),
        'journal_mode' => $journalMode,
        'result' => $result,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit(0);
} catch (PDOException $error) {
    $message = strtolower($error->getMessage());
    $safeContention = str_contains($message, 'database is locked')
        || str_contains($message, 'database is busy')
        || str_contains($message, 'sqlite_busy')
        || str_contains($message, 'sqlite_locked');
    echo json_encode([
        'worker_id' => $workerId,
        'request_id' => $requestId,
        'pid' => getmypid(),
        'database_path' => realpath($databasePath),
        'database_identity' => databaseIdentity($databasePath),
        'journal_mode' => $journalMode ?? 'UNKNOWN',
        'result' => [
            'status' => $safeContention ? 'SQLITE_CONTENTION_FAIL_CLOSED' : 'WORKER_RUNTIME_ERROR',
            'permitted' => false,
            'diagnostic' => get_class($error) . ':' . $error->getMessage(),
        ],
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit($safeContention ? 0 : 1);
} catch (Throwable $error) {
    echo json_encode([
        'worker_id' => $workerId,
        'request_id' => $requestId,
        'pid' => getmypid(),
        'error' => get_class($error) . ':' . $error->getMessage(),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit(1);
}

function databaseIdentity(string $path): array
{
    $stat = stat($path);
    if (!is_array($stat)) {
        throw new RuntimeException('DATABASE_STAT_UNAVAILABLE');
    }
    return ['device' => (int) $stat['dev'], 'inode' => (int) $stat['ino']];
}
