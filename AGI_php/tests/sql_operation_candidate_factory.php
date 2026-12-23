<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Cerebellum\SqlOperationCandidateFactory;
use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;
use IThink\AgiPhp\Brain\TemporalLobe\SqlUpdateStatementParser;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlStatementLexer.php';
require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/SqlUpdateStatementParser.php';
require_once dirname(__DIR__) . '/src/Brain/Cerebellum/SqlOperationCandidateFactory.php';

function operationFactoryCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$sql = "UPDATE inventory SET quantity = 18 WHERE sku = 'A-17' AND archived IS NULL";
$statement = (new SqlStatementLexer())->split($sql)[0];
$operation = (new SqlUpdateStatementParser())->parse($statement);
$source = [
    'origin_repository' => 'external_knowledge_source',
    'origin_commit' => str_repeat('c', 40),
    'source_path' => 'knowledge/snapshot/inventory.sql',
    'source_blob_sha' => str_repeat('a', 40),
];

$factory = new SqlOperationCandidateFactory();
$first = $factory->create($source, $operation, 'INTERNAL_USE_AUTHORIZED');
$second = $factory->create($source, $operation, 'INTERNAL_USE_AUTHORIZED');

operationFactoryCheck($first['format'] === 'unified-sql-operation-candidate/1', 'Operation candidate format must be versioned.');
operationFactoryCheck($first['candidate_id'] === $second['candidate_id'], 'Same source and operation must produce stable identity.');
operationFactoryCheck($first['fingerprint'] === $second['fingerprint'], 'Fingerprint must be deterministic.');
operationFactoryCheck($first['operation_kind'] === 'ROW_UPDATE', 'Operation kind must be retained.');
operationFactoryCheck($first['assignments'] === $operation['assignments'], 'Assignments must be preserved exactly.');
operationFactoryCheck($first['predicate'] === $operation['predicate'], 'Predicate AST must be preserved.');
operationFactoryCheck($first['pre_update_state']['state_status'] === 'UNKNOWN_NOT_RECONSTRUCTED', 'Factory must not invent pre-state.');
operationFactoryCheck($first['post_update_state']['state_status'] === 'NOT_COMPUTED', 'Factory must not compute post-state.');
operationFactoryCheck($first['execution_status'] === 'NOT_EXECUTABLE', 'Candidate must remain non-executable.');

$changedSource = $source;
$changedSource['source_blob_sha'] = str_repeat('b', 40);
$changed = $factory->create($changedSource, $operation, 'INTERNAL_USE_AUTHORIZED');
operationFactoryCheck($changed['candidate_id'] !== $first['candidate_id'], 'Changed source blob must produce a distinct candidate identity.');

$changedParser = $factory->create($source, $operation, 'INTERNAL_USE_AUTHORIZED', 'unified-sql-update-parser/2');
operationFactoryCheck($changedParser['candidate_id'] !== $first['candidate_id'], 'Changed parser version must produce a distinct candidate identity.');

$rightsFailed = false;
try {
    $factory->create($source, $operation, 'UNKNOWN_RIGHTS');
} catch (InvalidArgumentException $error) {
    $rightsFailed = str_contains($error->getMessage(), 'INVALID_RIGHTS_CLASSIFICATION');
}
operationFactoryCheck($rightsFailed, 'Unknown rights classification must be rejected.');

echo "PASS: external SQL operation candidate factory fixtures.\n";
