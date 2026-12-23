<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;
use IThink\AgiPhp\Brain\TemporalLobe\SqlUpdateStatementParser;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlUpdateStatementParser.php';

function updateCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$lexer = new SqlStatementLexer();
$sql = <<<'SQL'
UPDATE "catalog"."items" SET title = 'new title', price = 12.50, note = NULL WHERE id = 42 AND archived IS NULL;
SQL;
$statements = $lexer->split($sql);
updateCheck(count($statements) === 1, 'Expected one UPDATE statement.');

$operation = (new SqlUpdateStatementParser())->parse($statements[0]);
updateCheck($operation['parse_status'] === 'PARSED_OPERATION_CANDIDATE', 'UPDATE must be an operation candidate.');
updateCheck($operation['statement_kind'] === 'UPDATE', 'Statement kind must remain UPDATE.');
updateCheck($operation['source_table'] === 'catalog.items', 'Qualified quoted table must be decoded.');
updateCheck(count($operation['assignments']) === 3, 'All assignments must be preserved.');
updateCheck($operation['assignments'][0]['value']['value'] === 'new title', 'String assignment must decode.');
updateCheck($operation['assignments'][1]['value']['type'] === 'decimal', 'Decimal must remain exact text.');
updateCheck($operation['assignments'][1]['value']['value'] === '12.50', 'Decimal trailing zero must be preserved.');
updateCheck($operation['assignments'][2]['value']['type'] === 'null', 'NULL must remain distinct.');
updateCheck($operation['predicate']['node'] === 'AND', 'Conjunction must be represented as an AST.');
updateCheck($operation['predicate']['terms'][0]['column'] === 'id', 'Equality predicate column must be retained.');
updateCheck($operation['predicate']['terms'][0]['value']['value'] === '42', 'Predicate literal must remain exact.');
updateCheck($operation['predicate']['terms'][1]['operator'] === 'IS_NULL', 'IS NULL must be classified.');
updateCheck($operation['pre_update_state']['state_status'] === 'UNKNOWN_NOT_RECONSTRUCTED', 'Pre-state must not be invented.');
updateCheck($operation['post_update_state']['state_status'] === 'NOT_COMPUTED', 'Post-state must not be computed.');
updateCheck($operation['execution_status'] === 'NOT_EXECUTABLE', 'Operation must never be executable.');

$duplicateFailed = false;
try {
    $duplicate = "UPDATE t SET value = 1, VALUE = 2 WHERE id = 1";
    (new SqlUpdateStatementParser())->parse($lexer->split($duplicate)[0]);
} catch (InvalidArgumentException $error) {
    $duplicateFailed = str_contains($error->getMessage(), 'DUPLICATE_ASSIGNMENT');
}
updateCheck($duplicateFailed, 'Duplicate assignments must be rejected.');

$expressionFailed = false;
try {
    $expression = "UPDATE t SET value = NOW() WHERE id = 1";
    (new SqlUpdateStatementParser())->parse($lexer->split($expression)[0]);
} catch (InvalidArgumentException $error) {
    $expressionFailed = str_contains($error->getMessage(), 'UNSUPPORTED_EXPRESSION');
}
updateCheck($expressionFailed, 'Function expressions must not be evaluated.');

$orFailed = false;
try {
    $or = "UPDATE t SET value = 1 WHERE id = 1 OR id = 2";
    (new SqlUpdateStatementParser())->parse($lexer->split($or)[0]);
} catch (InvalidArgumentException $error) {
    $orFailed = str_contains($error->getMessage(), 'UNSUPPORTED_TRAILING_SYNTAX');
}
updateCheck($orFailed, 'OR predicates must remain unsupported until explicitly modeled.');

echo "PASS: external UPDATE operation parser fixtures.\n";
