<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;

function al27276RepositoryCheck(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-76 REPOSITORY TEST FAIL: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-76 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);

$memory->storeRecord([
    'record_id' => 'AL27276-MANIFEST-A',
    'namespace' => 'al27276-fixtures',
    'record_type' => 'derived_insight_provenance_manifest',
    'logical_key' => 'manifest-a',
    'title' => 'Manifest A',
    'content' => ['manifest_revision' => 1, 'inputs' => []],
    'status' => 'candidate',
    'created_by' => 'al27276-test',
]);
$memory->reviseRecord('AL27276-MANIFEST-A', ['manifest_revision' => 2, 'inputs' => []], 'fixture_revision_2', 'al27276-test');
$memory->reviseRecord('AL27276-MANIFEST-A', ['manifest_revision' => 3, 'inputs' => []], 'fixture_revision_3', 'al27276-test');

$memory->storeRecord([
    'record_id' => 'AL27276-MANIFEST-B',
    'namespace' => 'al27276-fixtures',
    'record_type' => 'derived_insight_provenance_manifest',
    'logical_key' => 'manifest-b',
    'title' => 'Manifest B',
    'content' => ['manifest_revision' => 1, 'inputs' => []],
    'status' => 'candidate',
    'created_by' => 'al27276-test',
]);
$memory->storeRecord([
    'record_id' => 'AL27276-OTHER-NAMESPACE',
    'namespace' => 'other-namespace',
    'record_type' => 'derived_insight_provenance_manifest',
    'logical_key' => 'other',
    'title' => 'Other namespace manifest',
    'content' => ['manifest_revision' => 1, 'inputs' => []],
    'status' => 'candidate',
    'created_by' => 'al27276-test',
]);
$memory->storeRecord([
    'record_id' => 'AL27276-NON-MANIFEST',
    'namespace' => 'al27276-fixtures',
    'record_type' => 'source_provenance_assessment',
    'logical_key' => 'assessment',
    'title' => 'Not a manifest',
    'content' => ['sources' => []],
    'status' => 'candidate',
    'created_by' => 'al27276-test',
]);

$rows = $memory->listRecordVersionsByType('derived_insight_provenance_manifest', 'al27276-fixtures', 100);
al27276RepositoryCheck(count($rows) === 4, 'all historical manifest versions in namespace are enumerated');
al27276RepositoryCheck(
    array_map(static fn(array $row): string => $row['record_id'] . ':' . $row['version_no'], $rows)
        === ['AL27276-MANIFEST-A:1', 'AL27276-MANIFEST-A:2', 'AL27276-MANIFEST-A:3', 'AL27276-MANIFEST-B:1'],
    'versions are returned in deterministic record/version order'
);
al27276RepositoryCheck($rows[0]['content_hash'] === $memory->getRecord('AL27276-MANIFEST-A', 1)['content_hash'], 'enumerated hash matches exact historical version');
al27276RepositoryCheck($rows[2]['current_version'] === 3 && $rows[2]['version_no'] === 3, 'historical rows expose current head without replacing requested version');
al27276RepositoryCheck(count($memory->listRecordVersionsByType('derived_insight_provenance_manifest', 'al27276-fixtures', 2)) === 2, 'hard SQL limit bounds result rows');
al27276RepositoryCheck(count($memory->listRecordVersionsByType('derived_insight_provenance_manifest', 'other-namespace', 10)) === 1, 'namespace boundary is enforced');

foreach ([0, 10001] as $invalidLimit) {
    $rejected = false;
    try {
        $memory->listRecordVersionsByType('derived_insight_provenance_manifest', 'al27276-fixtures', $invalidLimit);
    } catch (InvalidArgumentException) {
        $rejected = true;
    }
    al27276RepositoryCheck($rejected, 'out-of-policy enumeration limit is rejected');
}

$rejected = false;
try {
    $memory->listRecordVersionsByType('', 'al27276-fixtures', 10);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al27276RepositoryCheck($rejected, 'empty record type is rejected');

echo "AL-272-76 MemoryRepository historical-version enumeration: PASS (8 assertions)\n";
