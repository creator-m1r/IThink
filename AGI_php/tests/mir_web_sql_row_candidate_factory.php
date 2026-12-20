<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\SqlInsertStatementParser;
use IThink\AgiPhp\Integration\MirWeb\SqlRowCandidateFactory;
use IThink\AgiPhp\Integration\MirWeb\SqlStatementLexer;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Integration/MirWeb/SqlInsertStatementParser.php';
require_once dirname(__DIR__) . '/src/Integration/MirWeb/SqlRowCandidateFactory.php';

$sourceSql = "INSERT INTO facts (id, label) VALUES (9, 'example');";
$statement = (new SqlStatementLexer())->split($sourceSql)[0];
$parsed = (new SqlInsertStatementParser())->parse($statement);
$source = [
    'origin_repository' => 'creator-m1r/mir_web',
    'origin_commit' => str_repeat('a', 40),
    'source_path' => 'Rita/kb/example.sql',
    'source_blob_sha' => str_repeat('b', 40),
];
$factory = new SqlRowCandidateFactory();
$row = $parsed['rows'][0];
$first = $factory->create($source, $parsed, $row, 'RIGHTS_REVIEW_REQUIRED');
$again = $factory->create($source, $parsed, $row, 'RIGHTS_REVIEW_REQUIRED');

if ($first !== $again) {
    throw new RuntimeException('Candidate envelope must be deterministic.');
}
if ($first['candidate_id'] !== 'mirweb-sql-row-' . substr($first['fingerprint'], 0, 40)) {
    throw new RuntimeException('Candidate ID must be derived from its fingerprint.');
}
if ($first['admission_status'] !== 'CANDIDATE' || $first['execution_status'] !== 'NOT_EXECUTABLE') {
    throw new RuntimeException('Candidate must remain quarantined and non-executable.');
}
if ($first['rights_classification'] !== 'RIGHTS_REVIEW_REQUIRED' || $first['review_required'] !== true) {
    throw new RuntimeException('Rights review must remain visible.');
}

$changedParser = $factory->create($source, $parsed, $row, 'RIGHTS_REVIEW_REQUIRED', 'mir-web-insert-parser/2');
if ($changedParser['fingerprint'] === $first['fingerprint']) {
    throw new RuntimeException('Parser version change must create a distinct identity.');
}

$changedSource = $source;
$changedSource['source_blob_sha'] = str_repeat('c', 40);
$changed = $factory->create($changedSource, $parsed, $row, 'RIGHTS_REVIEW_REQUIRED');
if ($changed['fingerprint'] === $first['fingerprint']) {
    throw new RuntimeException('Source blob change must create a distinct identity.');
}

echo "PASS: MIR Web SQL row candidate factory fixtures.\n";
