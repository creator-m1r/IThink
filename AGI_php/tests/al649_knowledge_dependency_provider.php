<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\\AgiPhp\\Memory\\DependencyInventoryProviderCoordinator;
use IThink\\AgiPhp\\Memory\\KnowledgeDependencyRepository;
use IThink\\AgiPhp\\Memory\\KnowledgeDependencyRepositoryInventoryProvider;
use PDO;

function al649Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-649: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/008_knowledge_dependency_impact.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-649: knowledge dependency schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$repository = new KnowledgeDependencyRepository($pdo);
$repository->addDependency([
    'dependency_id' => 'AL649-DEP-001',
    'source_kind' => 'algorithm', 'source_id' => 'ALGORITHM-A', 'source_version' => 'v3',
    'dependent_kind' => 'skill', 'dependent_id' => 'SKILL-B', 'dependent_version' => 'v1',
    'relation_type' => 'implemented_by',
    'provenance' => ['evidence_ref' => 'spec:AL649:paragraph-4', 'source' => 'fixture'],
], 'al649-test');
$repository->addDependency([
    'dependency_id' => 'AL649-DEP-002',
    'source_kind' => 'concept', 'source_id' => 'CONCEPT-C',
    'dependent_kind' => 'algorithm', 'dependent_id' => 'ALGORITHM-A',
    'relation_type' => 'used_by',
    'provenance' => ['source' => 'legacy-fixture-without-evidence'],
], 'al649-test');

$before = (int) $pdo->query('SELECT COUNT(*) FROM memory_knowledge_dependency_events')->fetchColumn();
$provider = new KnowledgeDependencyRepositoryInventoryProvider($repository);
$receipt = $provider->provide(7, 100);
$after = (int) $pdo->query('SELECT COUNT(*) FROM memory_knowledge_dependency_events')->fetchColumn();
al649Check($provider->domain() === 'knowledge_store', 'provider maps to required knowledge_store domain');
al649Check($receipt['enumeration_complete'] === true, 'all dependency rows enumerated');
al649Check($receipt['enumerated_dependency_count'] === 2 && $receipt['total_dependency_count'] === 2, 'row counts reconcile');
al649Check(count($receipt['edges']) === 1, 'only dependency with explicit evidence becomes graph edge');
al649Check($receipt['edges'][0]['source_id'] === 'algorithm:ALGORITHM-A@v3', 'source identity includes exact version');
al649Check($receipt['edges'][0]['dependent_id'] === 'skill:SKILL-B@v1', 'dependent identity includes exact version');
al649Check($receipt['edges'][0]['relation'] === 'implemented_by', 'typed relation is preserved');
al649Check($receipt['edges'][0]['evidence_ref'] === 'spec:AL649:paragraph-4', 'evidence reference is preserved');
al649Check($receipt['nodes'] === [] && $receipt['enumerated_node_count'] === 0, 'repository does not invent endpoint nodes');
al649Check($receipt['coverage_complete'] === false, 'endpoint metadata gap prevents complete coverage');
al649Check($receipt['endpoint_metadata_status'] === 'NOT_OWNED_BY_KNOWLEDGE_DEPENDENCY_REPOSITORY', 'ownership limitation is explicit');
al649Check(count($receipt['unresolved_records']) === 1, 'dependency without evidence remains unresolved');
al649Check($receipt['snapshot_consistency'] === 'single_sqlite_read_transaction', 'local snapshot semantics declared');
al649Check($receipt['checkpoint_revision_binding'] === 'coordinator_asserted_not_cross_store_atomic', 'cross-store atomicity is not claimed');
al649Check($receipt['mutation_performed'] === false && $before === $after, 'export does not mutate event ledger');
$limited = $provider->provide(7, 1);
al649Check($limited['enumeration_complete'] === false, 'limit plus one detects truncation');
al649Check($limited['total_dependency_count'] === 2 && $limited['enumerated_dependency_count'] === 1, 'truncated and total counts are separate');
$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(7, 100);
al649Check(in_array('knowledge_store', $collection['registered_domains'], true), 'coordinator registers knowledge provider');
al649Check(!in_array('knowledge_store', $collection['missing_domains'], true), 'registered knowledge provider is not missing');
al649Check($collection['collection_complete'] === false, 'other absent providers keep collection incomplete');
al649Check(in_array('DEPENDENCY_PROVIDER_NOT_INSTALLED', array_column($collection['findings'], 'code'), true), 'uninstalled domains remain explicit');
al649Check($collection['receipts'][0]['coverage_complete'] === false, 'coordinator preserves incomplete receipt truthfully');
$badRevision = false;
try { $provider->provide(0, 10); } catch (InvalidArgumentException) { $badRevision = true; }
al649Check($badRevision, 'non-positive revision rejected');
$badLimit = false;
try { $provider->provide(7, 10001); } catch (InvalidArgumentException) { $badLimit = true; }
al649Check($badLimit, 'limit above hard maximum rejected');

echo "AL-649 Knowledge dependency provider: PASS (24 assertions)\\n";
