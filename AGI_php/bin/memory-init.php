<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\\AgiPhp\\Memory\\MemoryBootstrap;
use IThink\\AgiPhp\\Memory\\MemoryDatabase;
use IThink\\AgiPhp\\Memory\\MemoryRepository;

$root = dirname(__DIR__);
$database = MemoryDatabase::connectFromConfig($root . '/config/memory.php');
$memoryDatabase = MemoryDatabase::fromPdo($database);
$memoryDatabase->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$repository = new MemoryRepository($database);
$result = MemoryBootstrap::importLegacyKnowledgeDirectory($repository, $root . '/knowledge');

fwrite(STDOUT, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
