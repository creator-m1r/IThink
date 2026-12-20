<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\AlgorithmOperationGraphRepository;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

if (!isset($argv[1]) || trim($argv[1]) === '') {
    fwrite(STDERR, "Usage: php bin/memory-store-operation-graph.php <graph-input.json>\n");
    exit(64);
}

$inputPath = realpath($argv[1]);
if ($inputPath === false || !is_file($inputPath) || !is_readable($inputPath)) {
    fwrite(STDERR, "Graph input file is not readable.\n");
    exit(66);
}

try {
    $raw = file_get_contents($inputPath);
    if (!is_string($raw) || trim($raw) === '') {
        throw new RuntimeException('Graph input file is empty or unreadable');
    }
    $graph = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($graph)) {
        throw new InvalidArgumentException('Graph input must be a JSON object');
    }

    $agiRoot = dirname(__DIR__);
    $pdo = MemoryDatabase::connectFromConfig($agiRoot . '/config/memory.php');
    $database = MemoryDatabase::fromPdo($pdo);
    $database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
    $memory = new MemoryRepository($pdo);
    $graphs = new AlgorithmOperationGraphRepository($pdo, $memory);
    $result = $graphs->storeGraph($graph);

    fwrite(STDOUT, json_encode(
        $result,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    ) . PHP_EOL);
    exit(in_array($result['status'] ?? '', ['OPERATION_GRAPH_CREATED', 'UNCHANGED'], true) ? 0 : 2);
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ': ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
