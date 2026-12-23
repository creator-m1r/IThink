<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\SqlCreateTableParser;
use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlCreateTableParser.php';

function createTableCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS "catalog"."items" (
    id INTEGER NOT NULL,
    label VARCHAR(200) DEFAULT 'x,y',
    amount DECIMAL(10, 2),
    parent_id INTEGER,
    PRIMARY KEY (id),
    UNIQUE KEY uq_items_label (label),
    CONSTRAINT fk_items_parent FOREIGN KEY (parent_id) REFERENCES parents(id),
    CHECK (amount > 0)
) WITHOUT ROWID;
SQL;

$statements = (new SqlStatementLexer())->split($sql);
createTableCheck(count($statements) === 1, 'Expected one CREATE TABLE statement.');

$schema = (new SqlCreateTableParser())->parse($statements[0]);
createTableCheck($schema['parse_status'] === 'PARSED_SCHEMA_REFERENCE', 'Schema reference must parse.');
createTableCheck($schema['source_table'] === 'catalog.items', 'Qualified quoted table name must decode.');
createTableCheck($schema['if_not_exists'] === true, 'IF NOT EXISTS must be preserved.');
createTableCheck($schema['ordered_column_names'] === ['id', 'label', 'amount', 'parent_id'], 'Column order must remain exact.');
createTableCheck($schema['columns'][0]['ordinal'] === 1 && $schema['columns'][3]['ordinal'] === 4, 'Column ordinals must be explicit.');
createTableCheck($schema['columns'][1]['type_name'] === 'VARCHAR', 'Column type must be captured.');
createTableCheck($schema['columns'][1]['type_arguments'] === '(200)', 'Type arguments must remain available.');
createTableCheck($schema['columns'][1]['remaining_definition'] === "DEFAULT 'x,y'", 'Default expression must remain raw, not evaluated.');
createTableCheck($schema['columns'][0]['not_null'] === true, 'NOT NULL must be classified.');
createTableCheck($schema['primary_keys'] === [['id']], 'Primary key must be captured.');
createTableCheck($schema['unique_keys'] === [['label']], 'Unique key columns must be captured.');
createTableCheck(count($schema['constraints']) === 4, 'All table constraints must remain represented.');
createTableCheck($schema['constraints'][2]['constraint_kind'] === 'FOREIGN_KEY', 'Foreign key must be classified.');
createTableCheck($schema['constraints'][3]['constraint_kind'] === 'CHECK', 'CHECK must be preserved as opaque constraint.');
createTableCheck($schema['constraints'][3]['raw_definition'] === 'CHECK (amount > 0)', 'CHECK expression must remain raw.');
createTableCheck($schema['table_options_raw'] === 'WITHOUT ROWID', 'Trailing table options must remain raw.');
createTableCheck($schema['admission_status'] === 'SCHEMA_REFERENCE_ONLY', 'Schema descriptor must not become a knowledge fact.');
createTableCheck($schema['execution_status'] === 'NOT_EXECUTABLE', 'DDL must never be executable.');

$duplicateFailed = false;
try {
    $duplicate = "CREATE TABLE t (id INTEGER, ID TEXT)";
    (new SqlCreateTableParser())->parse((new SqlStatementLexer())->split($duplicate)[0]);
} catch (InvalidArgumentException $error) {
    $duplicateFailed = str_contains($error->getMessage(), 'DUPLICATE_COLUMN');
}
createTableCheck($duplicateFailed, 'Duplicate column names must be rejected.');

$badFailed = false;
try {
    $bad = "CREATE TABLE t (id INTEGER";
    (new SqlCreateTableParser())->parse((new SqlStatementLexer())->split($bad)[0]);
} catch (InvalidArgumentException $error) {
    $badFailed = str_contains($error->getMessage(), 'UNTERMINATED');
}
createTableCheck($badFailed, 'Unterminated schema definition must be rejected.');


// Parse the checked-in source schema as a corpus fixture when present.
// This is still parser-only: the SQL text is never sent to PDO or a database.
$sourceSchemaPath = dirname(__DIR__) . '/knowledge/source_snapshot/*/20-knowledge-schema.sql';
if (is_file($sourceSchemaPath)) {
    $sourceSql = file_get_contents($sourceSchemaPath);
    if ($sourceSql === false) {
        throw new RuntimeException('Unable to read checked-in external schema fixture.');
    }
    $sourceStatements = (new SqlStatementLexer())->split($sourceSql);
    $sourceSchemas = [];
    foreach ($sourceStatements as $sourceStatement) {
        if (preg_match(
            '/^(?:(?:\s+)|(?:--[^\r\n]*(?:\r\n|\r|\n))|(?:#[^\r\n]*(?:\r\n|\r|\n))|(?:\/\*.*?\*\/))*CREATE\s+TABLE\b/is',
            $sourceStatement['text']
        ) !== 1) {
            continue;
        }
        $sourceSchema = (new SqlCreateTableParser())->parse($sourceStatement);
        $sourceSchemas[] = $sourceSchema;
    }
    createTableCheck(count($sourceSchemas) > 0, 'Checked-in source schema must contain CREATE TABLE statements.');
    $sourceTableNames = array_column($sourceSchemas, 'source_table');
    createTableCheck(count(array_unique($sourceTableNames)) === count($sourceTableNames), 'Source schema fixture must not repeat table names unexpectedly.');
}

echo "PASS: external CREATE TABLE schema reference parser fixtures.\n";
