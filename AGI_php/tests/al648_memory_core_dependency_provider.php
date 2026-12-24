<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryRepositoryDependencyInventoryProvider;

function al648Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-648: ' . $message);
}

function al648Content(array $payload, string $nodeId, int $revision, array $refs = []): array
{
    $payload['dependency_metadata'] = [
        'node_id' => $nodeId, 'kind' => 'memory_record_version',
        'created_revision_no' => $revision, 'created_state_version' => $revision,
        'created_cycle' => $revision,
        'content_sha256' => hash('sha256', MemoryRepository::encodeCanonical($payload)),
        'dependency_refs' => $refs,
    ];
    return $payload;
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-648: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);

$memory->storeRecord([
    'record_id' => 'AL648-SOURCE', 'namespace' => 'al648-fixtures', 'record_type' => 'fact',
    'logical_key' => 'source', 'title' => 'Source fact',
    'content' => al648Content(['value' => 'source'], 'memory-record:AL648-SOURCE@1', 1),
    'status' => 'candidate', 'created_by' => 'al648-test',
]);
$memory->storeRecord([
    'record_id' => 'AL648-DEPENDENT', 'namespace' => 'al648-fixtures', 'record_type' => 'algorithm',
    'logical_key' => 'dependent', 'title' => 'Dependent algorithm',
    'content' => al648Content(
        ['value' => 'derived'], 'memory-record:AL648-DEPENDENT@1', 2,
        [['target_id' => 'memory-record:AL648-SOURCE@1', 'relation' => 'derived_from', 'evidence_ref' => 'memory-event:AL648-DEPENDENCY']]
    ),
    'status' => 'candidate', 'created_by' => 'al648-test',
]);
$memory->reviseRecord('AL648-DEPENDENT',
    al648Content(['value' => 'derived-v2'], 'memory-record:AL648-DEPENDENT@2', 3),
    'fixture_revision_2', 'al648-test');

$before = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();
$provider = new MemoryRepositoryDependencyInventoryProvider($memory);
$receipt = $provider->provide(4, 100);
$after = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();
al648Check($provider->domain() === 'long_term_memory', 'adapter identifies Memory Core domain');
al648Check($receipt['coverage_complete'] && $receipt['enumeration_complete'], 'fully annotated versions produce complete receipt');
al648Check($receipt['enumerated_record_version_count'] === 3 && $receipt['total_record_version_count'] === 3, 'all immutable versions enumerated');
al648Check(count($receipt['nodes']) === 3, 'each immutable version becomes a separate node');
al648Check(count($receipt['edges']) === 1, 'only explicit typed reference becomes an edge');
al648Check($receipt['edges'][0]['source_id'] === 'memory-record:AL648-SOURCE@1', 'prerequisite version ID is exact');
al648Check($receipt['edges'][0]['dependent_id'] === 'memory-record:AL648-DEPENDENT@1', 'dependent version ID is exact');
al648Check($receipt['edges'][0]['evidence_ref'] === 'memory-event:AL648-DEPENDENCY', 'evidence reference is preserved');
al648Check($receipt['checkpoint_revision_binding'] === 'coordinator_asserted_not_cross_store_atomic', 'cross-store consistency limitation is explicit');
al648Check($receipt['snapshot_consistency'] === 'single_sqlite_read_transaction', 'local snapshot model is declared');
al648Check($receipt['mutation_performed'] === false && $before === $after, 'export is read-only and writes no events');

$limited = $provider->provide(4, 2);
al648Check(!$limited['enumeration_complete'] && !$limited['coverage_complete'], 'limit plus one detects truncation');
al648Check($limited['total_record_version_count'] === 3 && $limited['enumerated_record_version_count'] === 2, 'total and returned counts remain distinct');

$memory->storeRecord([
    'record_id' => 'AL648-UNANNOTATED', 'namespace' => 'al648-fixtures', 'record_type' => 'concept',
    'logical_key' => 'unannotated', 'title' => 'Unannotated concept',
    'content' => ['canonical_label' => 'Unannotated'], 'status' => 'candidate', 'created_by' => 'al648-test',
]);
$unannotated = $provider->provide(4, 100);
al648Check(!$unannotated['coverage_complete'], 'unannotated version blocks complete semantic coverage');
al648Check(in_array('MEMORY_VERSION_DEPENDENCY_METADATA_MISSING', array_column($unannotated['unresolved_records'], 'code'), true), 'unannotated version is retained as unresolved');

$pdo->exec("UPDATE memory_record_versions SET content_json='{}' WHERE record_id='AL648-SOURCE' AND version_no=1");
$corrupt = $provider->provide(4, 100);
al648Check(!$corrupt['coverage_complete'], 'corrupt payload blocks completeness');
al648Check(in_array('MEMORY_VERSION_CONTENT_HASH_MISMATCH', array_column($corrupt['unresolved_records'], 'code'), true), 'corrupt payload receives explicit finding');

$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(4, 100);
al648Check($collection['registered_domains'] === ['long_term_memory'], 'only installed provider is registered');
al648Check(count($collection['missing_domains']) === 5, 'five missing domains remain explicit');
al648Check(!$collection['collection_complete'], 'partial adapter coverage is not complete');
al648Check(in_array('DEPENDENCY_PROVIDER_NOT_INSTALLED', array_column($collection['findings'], 'code'), true), 'missing provider finding is emitted');
al648Check(!$collection['mutation_performed'], 'coordinator is read-only');
$none = (new DependencyInventoryProviderCoordinator([]))->collect(4);
al648Check(count($none['receipts']) === 0 && count($none['missing_domains']) === 6, 'no providers produces no fabricated receipts');

$badRevision = false;
try { $provider->provide(0, 100); } catch (InvalidArgumentException) { $badRevision = true; }
al648Check($badRevision, 'non-positive source revision is rejected');
$badLimit = false;
try { $provider->provide(4, 10001); } catch (InvalidArgumentException) { $badLimit = true; }
al648Check($badLimit, 'limit above hard maximum is rejected');

echo "AL-648 Memory Core dependency provider: PASS (22 assertions)\n";
