<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\DocumentMemoryImporter;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

$agiRoot = dirname(__DIR__);
$repositoryRoot = dirname(__DIR__, 2);
$database = MemoryDatabase::connectFromConfig($agiRoot . '/config/memory.php');
$memoryDatabase = MemoryDatabase::fromPdo($database);
$memoryDatabase->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$repository = new MemoryRepository($database);
$roots = array_slice($argv, 1);
if ($roots === []) {
    $roots = ['docs', 'skills'];
}
$importer = new DocumentMemoryImporter($repository);
$result = $importer->importRepository($repositoryRoot, $roots);

fwrite(STDOUT, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
exit(($result['failed_count'] ?? 0) === 0 ? 0 : 2);
