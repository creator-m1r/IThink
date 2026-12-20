<?php
declare(strict_types=1);

use IThink\\AgiPhp\\Integration\\MirWeb\\SqlStatementLexer;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/SqlStatementLexer.php';

function lexerCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$lexer = new SqlStatementLexer();
$sql = <<<'SQL'
-- header comment ; must not split
INSERT INTO sample (name, note) VALUES ('one;two', 'it''s valid');
/* block ; comment */
REPLACE INTO `table;name` (value) VALUES ('three');
# another comment ;
UPDATE sample SET note='last;value' WHERE name='one'
SQL;

$statements = $lexer->split($sql);
lexerCheck(count($statements) === 3, 'Expected exactly three SQL statements.');
lexerCheck($statements[0]['ordinal'] === 1, 'Statement ordinals must start at one.');
lexerCheck(str_contains($statements[0]['text'], "'one;two'"), 'Semicolon inside a string must be preserved.');
lexerCheck(str_contains($statements[0]['text'], "'it''s valid'"), 'Doubled quote must remain inside the string.');
lexerCheck(str_contains($statements[1]['text'], '`table;name`'), 'Semicolon inside a backtick identifier must not split.');
lexerCheck($statements[2]['terminated_by_semicolon'] === false, 'Final statement without semicolon must be retained.');
lexerCheck(substr($sql, $statements[0]['byte_start'], $statements[0]['byte_end'] - $statements[0]['byte_start']) === $statements[0]['text'], 'Byte span must reproduce the exact statement.');

$crlf = "  -- comment\r\nINSERT INTO t (v) VALUES ('я');\r\n";
$crlfStatements = $lexer->split($crlf);
lexerCheck(count($crlfStatements) === 1, 'CRLF input must produce one statement.');
lexerCheck($crlfStatements[0]['start_line'] === 1, 'Statement span must retain leading comment context.');
lexerCheck($crlfStatements[0]['end_line'] === 2, 'CRLF line accounting must be stable.');

$escaped = "INSERT INTO t (v) VALUES ('it\\'s;still');";
$escapedStatements = $lexer->split($escaped, true);
lexerCheck(count($escapedStatements) === 1, 'Configured backslash escaping must protect quoted semicolons.');

$failed = false;
try {
    $lexer->split("INSERT INTO t VALUES ('unterminated");
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNTERMINATED_STRING');
}
lexerCheck($failed, 'Unterminated strings must be rejected with a stable diagnostic.');

$failed = false;
try {
    $lexer->split("/* unterminated");
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNTERMINATED_COMMENT');
}
lexerCheck($failed, 'Unterminated block comments must be rejected.');

$failed = false;
try {
    $lexer->split("SELECT \xFF");
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'INVALID_UTF8');
}
lexerCheck($failed, 'Invalid UTF-8 must be rejected before scanning.');

echo "PASS: MIR Web SQL statement lexer fixtures.\n";
