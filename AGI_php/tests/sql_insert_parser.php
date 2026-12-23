<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\SqlInsertStatementParser;
use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlInsertStatementParser.php';

function sqlParserCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$source = <<<'SQL'
INSERT INTO `world`.`concepts` (`id`, name, amount, note) VALUES (7, 'Сущность', 12.340, NULL), (8, 'it''s; safe', -2, '');
SQL;
$lexer = new SqlStatementLexer();
$statements = $lexer->split($source);
sqlParserCheck(count($statements) === 1, 'Expected one statement from lexer.');

$parser = new SqlInsertStatementParser();
$parsed = $parser->parse($statements[0]);
sqlParserCheck($parsed['parse_status'] === 'PARSED', 'Statement must parse.');
sqlParserCheck($parsed['statement_kind'] === 'INSERT', 'INSERT kind must be retained.');
sqlParserCheck($parsed['source_table'] === 'world.concepts', 'Qualified table identifier must be decoded.');
sqlParserCheck(count($parsed['rows']) === 2, 'Multi-row INSERT must retain both rows.');
sqlParserCheck($parsed['rows'][0]['decoded_values'][0]['type'] === 'integer', 'Integer type must be explicit.');
sqlParserCheck($parsed['rows'][0]['decoded_values'][2]['value'] === '12.340', 'Decimal precision must remain lexical text.');
sqlParserCheck($parsed['rows'][0]['decoded_values'][3]['type'] === 'null', 'SQL NULL must remain distinct.');
sqlParserCheck($parsed['rows'][1]['decoded_values'][1]['value'] === "it's; safe", 'Doubled quote and semicolon must decode.');
sqlParserCheck($parsed['rows'][1]['decoded_values'][3]['value'] === '', 'Empty string must not become NULL.');
sqlParserCheck($parsed['admission_status'] === 'CANDIDATE', 'Parsed rows must remain candidates.');
sqlParserCheck($parsed['execution_status'] === 'NOT_EXECUTABLE', 'Parsed SQL must never be executable.');

$replaceSource = "REPLACE INTO sample (id, value) VALUES (1, 'a'), (2, 'b')";
$replace = $parser->parse($lexer->split($replaceSource)[0]);
sqlParserCheck($replace['statement_kind'] === 'REPLACE', 'REPLACE kind must be preserved.');
sqlParserCheck(count($replace['rows']) === 2, 'REPLACE rows must be retained.');

$failed = false;
try {
    $parser->parse($lexer->split("INSERT INTO t (a,b) VALUES (1)")[0]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'COLUMN_VALUE_COUNT_MISMATCH');
}
sqlParserCheck($failed, 'Column/value count mismatch must be rejected.');

$failed = false;
try {
    $parser->parse($lexer->split("INSERT INTO t (a) VALUES (NOW())")[0]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNSUPPORTED_EXPRESSION');
}
sqlParserCheck($failed, 'Function calls must not be evaluated or accepted.');

$failed = false;
try {
    $parser->parse($lexer->split("INSERT INTO t (a) VALUES (1) ON DUPLICATE KEY UPDATE a=2")[0]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNSUPPORTED_TRAILING_SYNTAX');
}
sqlParserCheck($failed, 'Trailing statements must not be accepted.');

echo "PASS: external SQL INSERT/REPLACE parser fixtures.\n";
