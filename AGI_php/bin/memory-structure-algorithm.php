<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\AlgorithmPassportStructurer;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

if (!isset($argv[1], $argv[2]) || trim($argv[1]) === '' || (int) $argv[2] < 1) {
    fwrite(STDERR, "Usage: php bin/memory-structure-algorithm.php <document_id> <document_version> [profile_key] [profile_version]\n");
    exit(64);
}

$agiRoot = dirname(__DIR__);
$pdo = MemoryDatabase::connectFromConfig($agiRoot . '/config/memory.php');
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$repository = new MemoryRepository($pdo);
$structurer = new AlgorithmPassportStructurer($pdo, $repository);

try {
    $result = $structurer->structureDocument(
        $argv[1],
        (int) $argv[2],
        $argv[3] ?? 'algorithm_passport',
        $argv[4] ?? '1.0.0'
    );
    fwrite(STDOUT, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    exit(in_array($result['status'], ['STRUCTURED_CANDIDATE_CREATED', 'UNCHANGED', 'NO_REVIEWED_FIELDS'], true) ? 0 : 2);
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ': ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
