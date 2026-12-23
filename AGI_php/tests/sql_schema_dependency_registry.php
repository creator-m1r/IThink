<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\SqlCreateTableParser;
use IThink\AgiPhp\Brain\TemporalLobe\SqlInsertStatementParser;
use IThink\AgiPhp\Brain\ParietalLobe\SqlSchemaDependencyRegistry;
use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlCreateTableParser.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlInsertStatementParser.php';
require_once dirname(__DIR__) . '/src/Brain/ParietalLobe/SqlSchemaDependencyRegistry.php';

function dependencyCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$lexer = new SqlStatementLexer();
$schema = (new SqlCreateTableParser())->parse(
    $lexer->split('CREATE TABLE item (id INTEGER PRIMARY KEY, name TEXT)')[0]
);
$dataStatement = (new SqlInsertStatementParser())->parse(
    $lexer->split("INSERT INTO item (ID, name) VALUES (1, 'sample')")[0]
);

$dataSource = [
    'source_path' => 'knowledge/snapshot/item-seed.sql',
    'source_blob_sha' => str_repeat('b', 40),
];
$schemaSource = [
    'source_path' => 'knowledge/snapshot/item-schema.sql',
    'source_blob_sha' => str_repeat('a', 40),
];
$declaration = [
    'data_source_path' => $dataSource['source_path'],
    'data_source_blob_sha' => $dataSource['source_blob_sha'],
    'table' => 'item',
    'schema_source_path' => $schemaSource['source_path'],
    'schema_source_blob_sha' => $schemaSource['source_blob_sha'],
];

$registry = new SqlSchemaDependencyRegistry([$declaration]);
$registration = $registry->registerSchema($schemaSource, $schema);
dependencyCheck($registration['registration_status'] === 'SCHEMA_REGISTERED', 'Schema must register.');
$resolved = $registry->resolveDataStatement($dataSource, $dataStatement);
dependencyCheck($resolved['resolution_status'] === 'SCHEMA_RESOLVED', 'Explicit dependency must resolve.');
dependencyCheck($resolved['ordered_schema_columns'] === ['id', 'name'], 'Resolved schema must preserve column order.');
dependencyCheck($resolved['execution_status'] === 'NOT_EXECUTABLE', 'Resolution must not make SQL executable.');

$unresolved = (new SqlSchemaDependencyRegistry([]))->resolveDataStatement($dataSource, $dataStatement);
dependencyCheck($unresolved['resolution_status'] === 'SCHEMA_UNRESOLVED', 'No declaration must remain unresolved.');

$missing = (new SqlSchemaDependencyRegistry([$declaration]))->resolveDataStatement($dataSource, $dataStatement);
dependencyCheck($missing['resolution_status'] === 'SCHEMA_REFERENCE_MISSING', 'Missing schema snapshot must be explicit.');

$unknownData = (new SqlInsertStatementParser())->parse(
    $lexer->split("INSERT INTO item (id, missing) VALUES (1, 'x')")[0]
);
$mismatch = $registry->resolveDataStatement($dataSource, $unknownData);
dependencyCheck($mismatch['resolution_status'] === 'SCHEMA_COLUMN_MISMATCH', 'Unknown data columns must be reported.');

$ambiguous = new SqlSchemaDependencyRegistry([$declaration, $declaration]);
$ambiguousResult = $ambiguous->resolveDataStatement($dataSource, $dataStatement);
dependencyCheck($ambiguousResult['resolution_status'] === 'SCHEMA_DEPENDENCY_AMBIGUOUS', 'Duplicate declarations must not be guessed.');

$changedSource = $dataSource;
$changedSource['source_blob_sha'] = str_repeat('c', 40);
$changed = $registry->resolveDataStatement($changedSource, $dataStatement);
dependencyCheck($changed['resolution_status'] === 'SCHEMA_UNRESOLVED', 'Changed data blob must not reuse a declaration.');

echo "PASS: external SQL schema dependency registry fixtures.\n";
