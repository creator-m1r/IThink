<?php
declare(strict_types=1);

require __DIR__ . '/../../server/http/problem-details.php';
require __DIR__ . '/../brain/knowledge/registry/RitaRegistry.php';

$db = new PDO('sqlite:' . $argv[1], null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec('PRAGMA busy_timeout = 15000');
try {
    $result = (new RitaRegistry($db))->activate($argv[2], $argv[3], ['hash' => $argv[4]], $argv[5] ?? 'activation-worker');
    echo json_encode(['ok' => true, 'result' => $result], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'type' => get_class($e), 'status' => $e instanceof MirProblem ? $e->status : 500,
        'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit(1);
}
