<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;

if (($argv[1] ?? '') !== '--worker' || count($argv) !== 6) {
    fwrite(STDERR, "USAGE: worker --worker DB_PATH MODE MARKER_PATH CONFIG_PATH\n");
    exit(64);
}

[, , $databasePath, $mode, $markerPath, $configPath] = $argv;
$modes = ['AFTER_FIRST_WRITE', 'AFTER_ALL_WRITES_BEFORE_COMMIT', 'AFTER_COMMIT_BEFORE_ACK'];
if (!in_array($mode, $modes, true)) {
    fwrite(STDERR, "INVALID_MODE\n");
    exit(64);
}

$configJson = file_get_contents($configPath);
if (!is_string($configJson)) {
    throw new RuntimeException('AL27301_WORKER_CONFIG_UNAVAILABLE');
}
$config = json_decode($configJson, true, 512, JSON_THROW_ON_ERROR);
foreach (['participant_id', 'participant_content', 'participant_reason', 'participant_actor', 'receipt'] as $field) {
    if (!array_key_exists($field, $config)) {
        throw new RuntimeException('AL27301_WORKER_CONFIG_FIELD_MISSING:' . $field);
    }
}

function al27301PublishMarker(string $markerPath, string $databasePath, string $mode): never
{
    $payload = json_encode([
        'phase' => $mode,
        'pid' => getmypid(),
        'database_path' => realpath($databasePath),
        'published_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    $temporary = $markerPath . '.tmp.' . getmypid();
    if (file_put_contents($temporary, $payload, LOCK_EX) === false || !rename($temporary, $markerPath)) {
        @unlink($temporary);
        throw new RuntimeException('AL27301_MARKER_ATOMIC_PUBLISH_FAILED');
    }
    while (true) {
        usleep(100000);
    }
}

$pdo = new PDO('sqlite:' . $databasePath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_TIMEOUT => 5,
]);
$pdo->exec('PRAGMA foreign_keys = ON');
$pdo->exec('PRAGMA busy_timeout = 5000');
$pdo->exec('PRAGMA synchronous = FULL');
$memory = new MemoryRepository($pdo);

$memory->transaction(static function ($tx) use ($config, $mode, $markerPath, $databasePath): void {
    $tx->compareAndSwapRecord(
        $config['participant_id'],
        1,
        $config['participant_content'],
        $config['participant_reason'],
        $config['participant_actor']
    );

    if ($mode === 'AFTER_FIRST_WRITE') {
        al27301PublishMarker($markerPath, $databasePath, 'AFTER_FIRST_WRITE');
    }

    $tx->storeRecord($config['receipt']);

    if ($mode === 'AFTER_ALL_WRITES_BEFORE_COMMIT') {
        al27301PublishMarker($markerPath, $databasePath, 'AFTER_ALL_WRITES_BEFORE_COMMIT');
    }
});

if ($mode === 'AFTER_COMMIT_BEFORE_ACK') {
    al27301PublishMarker($markerPath, $databasePath, 'AFTER_COMMIT_BEFORE_ACK');
}

fwrite(STDOUT, "AL27301_WORKER_COMPLETED\n");
