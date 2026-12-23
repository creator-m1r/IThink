<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ScientificAssessmentSnapshotCatalogService;
use IThink\AgiPhp\Analysis\ScientificAssessmentSnapshotPersistenceService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27282Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-82 CATALOG TEST FAIL: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-82 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$persistence = new ScientificAssessmentSnapshotPersistenceService($memory);
$catalog = new ScientificAssessmentSnapshotCatalogService($memory, $persistence);

$refA = [
    'owner_id' => 'memory_core',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-AL27282-A',
    'revision_id' => 1,
];
$refB = [
    'owner_id' => 'owner-external',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-AL27282-B',
    'revision_id' => 7,
];
$hashA = str_repeat('a', 64);
$hashB = str_repeat('b', 64);
$edgeId = str_repeat('c', 64);
$manifestHash = str_repeat('d', 64);

$assessment = [
    'status' => 'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE',
    'graph' => [
        'status' => 'TRAVERSAL_COMPLETE',
        'seed_count' => 1,
        'nodes' => [
            ['object_ref' => $refA, 'content_hash' => $hashA, 'depth' => 0, 'seed' => true],
            ['object_ref' => $refB, 'content_hash' => $hashB, 'depth' => 1, 'seed' => false],
        ],
        'edges' => [[
            'edge_id' => $edgeId,
            'from_object_ref' => $refA,
            'to_object_ref' => $refB,
            'manifest_record_id' => 'DM-AL27282-A',
            'manifest_revision' => 2,
            'manifest_content_hash' => $manifestHash,
            'binding_node_id' => 'node-a',
            'binding_input_id' => 'input-b',
            'binding_request_id' => 'request-c',
        ]],
        'paths' => [[
            'seed_object_ref' => $refA,
            'dependent_object_ref' => $refB,
            'edge_ids' => [$edgeId],
        ]],
        'cycle_report' => ['cyclic_object_ref_keys' => []],
        'counts' => ['nodes' => 2, 'edges' => 1, 'paths' => 1, 'expanded_nodes' => 2],
        'diagnostics' => [],
        'scientific_validation' => 'NOT_PERFORMED',
        'claim_truth_changed' => false,
        'revision_substitution' => 'FORBIDDEN',
    ],
    'verified_dossiers' => [
        [
            'status' => 'EXACT_REVISION_VERIFIED',
            'object_ref' => $refA,
            'content_hash' => $hashA,
            'verification' => ['identity' => 'VERIFIED', 'owner_reported_hash' => 'MATCHES_CANONICAL_CONTENT', 'manifest_hash' => 'MATCHES_CANONICAL_CONTENT', 'revision_substitution' => 'NOT_PERFORMED'],
            'canonical_content_bytes' => 64,
            'review_routing_declaration' => ['status' => 'NOT_DECLARED', 'declaration' => null],
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
        ],
        [
            'status' => 'EXACT_REVISION_VERIFIED',
            'object_ref' => $refB,
            'content_hash' => $hashB,
            'verification' => ['identity' => 'VERIFIED', 'owner_reported_hash' => 'MATCHES_CANONICAL_CONTENT', 'manifest_hash' => 'MATCHES_CANONICAL_CONTENT', 'revision_substitution' => 'NOT_PERFORMED'],
            'canonical_content_bytes' => 64,
            'review_routing_declaration' => ['status' => 'NOT_DECLARED', 'declaration' => null],
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
        ],
    ],
    'unresolved_dossiers' => [],
    'counts' => [
        'discovered_dossiers' => 2,
        'verified_dossiers' => 2,
        'unresolved_dossiers' => 0,
        'dependency_edges' => 1,
        'dependency_paths' => 1,
    ],
    'diagnostics' => [],
    'scientific_validation' => 'NOT_PERFORMED',
    'claim_truth_changed' => false,
    'canonical_promotion' => 'NOT_PROMOTED',
    'owner_review_routing' => 'NOT_PERFORMED',
    'persistence' => 'NOT_ATTEMPTED',
];

$provenance = [
    'schema_version' => '1.0.0',
    'initiating_actor' => 'al27282-test',
    'algorithm_manifest' => [[
        'component_id' => 'dependency_impact_assessment',
        'version' => '1.2.0',
        'repository' => 'creator-m1r/IThink',
        'commit_sha' => str_repeat('e', 40),
        'path' => 'AGI_php/src/Analysis/DependencyImpactAssessmentService.php',
        'source_sha256' => str_repeat('f', 64),
    ]],
    'dependency_manifests' => [[
        'record_id' => 'DM-AL27282-A',
        'revision_id' => 2,
        'object_ref' => [
            'owner_id' => 'memory_core',
            'object_type' => 'dependency_manifest',
            'stable_id' => 'DM-AL27282-A',
            'revision_id' => 2,
        ],
        'content_hash' => $manifestHash,
    ]],
    'parameters' => ['max_depth' => 64, 'max_nodes' => 20000, 'max_edges' => 50000, 'max_paths' => 20000],
];

$first = $persistence->persist($assessment, $provenance, 'al27282-test');
al27282Check($first['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED', 'first snapshot fixture is persisted and verified');
$changedProvenance = $provenance;
$changedProvenance['parameters']['max_depth'] = 32;
$second = $persistence->persist($assessment, $changedProvenance, 'al27282-test');
al27282Check($second['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED', 'second snapshot fixture has distinct provenance identity');

$complete = $catalog->catalog(10);
al27282Check($complete['status'] === 'ASSESSMENT_SNAPSHOT_CATALOG_COMPLETE', 'all valid snapshots produce complete catalog');
al27282Check($complete['counts']['records'] === 2, 'catalog groups distinct deterministic snapshot records');
al27282Check($complete['counts']['revisions'] === 2, 'catalog enumerates all exact stored revisions');
al27282Check($complete['counts']['verified_revisions'] === 2, 'catalog independently verifies every exact snapshot');
al27282Check($complete['counts']['invalid_revisions'] === 0, 'valid fixtures produce no invalid revisions');
al27282Check($complete['counts']['immutability_policy_violations'] === 0, 'single-revision snapshot records satisfy immutable policy');
al27282Check($complete['canonical_assessment_selection'] === 'NOT_PERFORMED', 'catalog never chooses a canonical assessment');
al27282Check($complete['claim_truth_changed'] === false && $complete['execution_authorized'] === false, 'catalog has no truth mutation or execution authority');

$repeat = $catalog->catalog(10);
al27282Check($repeat['records'] === $complete['records'] && $repeat['revisions'] === $complete['revisions'], 'catalog ordering and projections are deterministic across repeated reads');

$incompleteAssessment = $assessment;
$incompleteAssessment['status'] = 'DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE';
$incompleteAssessment['graph']['status'] = 'TRAVERSAL_INCOMPLETE';
$incompleteAssessment['graph']['nodes'][1]['content_hash'] = null;
$incompleteAssessment['verified_dossiers'] = [$assessment['verified_dossiers'][0]];
$incompleteAssessment['unresolved_dossiers'] = [[
    'status' => 'EXACT_REVISION_UNRESOLVED',
    'object_ref' => $refB,
    'reason' => 'OWNER_REVISION_UNAVAILABLE',
]];
$incompleteAssessment['counts']['verified_dossiers'] = 1;
$incompleteAssessment['counts']['unresolved_dossiers'] = 1;
$incompleteStored = $persistence->persist($incompleteAssessment, $provenance, 'al27282-test');
al27282Check($incompleteStored['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED', 'explicitly incomplete assessment snapshot remains catalogable');
$withUnresolved = $catalog->catalog(10);
$incompleteEntry = array_values(array_filter(
    $withUnresolved['revisions'],
    static fn(array $item): bool => $item['record_id'] === $incompleteStored['record_id']
))[0];
al27282Check($incompleteEntry['assessment_status'] === 'DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE', 'catalog preserves incomplete assessment status');
al27282Check(
    $incompleteEntry['provenance_index']['did_revisions'][1]['status'] === 'EXACT_REVISION_UNRESOLVED'
        || $incompleteEntry['provenance_index']['did_revisions'][0]['status'] === 'EXACT_REVISION_UNRESOLVED',
    'catalog retains unresolved DID classification instead of hiding it'
);

$firstEntry = array_values(array_filter(
    $complete['revisions'],
    static fn(array $item): bool => $item['record_id'] === $first['record_id']
))[0];
al27282Check($firstEntry['object_ref']['revision_id'] === 1, 'catalog exposes exact snapshot revision reference');
al27282Check($firstEntry['assessment_digest'] === $first['assessment_digest'], 'catalog exposes independently verified assessment digest');
al27282Check($firstEntry['provenance_index']['did_revision_count'] === 2, 'catalog index contains both exact DID revisions');
al27282Check($firstEntry['provenance_index']['did_revisions'][0]['object_ref']['revision_id'] > 0, 'DID index retains exact non-latest revision identity');
al27282Check($firstEntry['provenance_index']['dependency_manifest_revision_count'] === 1, 'catalog indexes exact dependency manifest revisions');
al27282Check($firstEntry['provenance_index']['dependency_manifest_revisions'][0]['revision_id'] === 2, 'manifest index preserves exact historical revision');
al27282Check($firstEntry['provenance_index']['algorithm_artifact_count'] === 1, 'catalog indexes algorithm artifact provenance');
al27282Check($firstEntry['provenance_index']['algorithm_artifacts'][0]['commit_sha'] === str_repeat('e', 40), 'algorithm artifact index preserves exact source commit');

$limited = $catalog->catalog(1);
al27282Check($limited['status'] === 'ASSESSMENT_SNAPSHOT_CATALOG_TRUNCATED', 'one-extra-row probe detects revision truncation');
al27282Check($limited['scope']['truncated'] === true, 'revision truncation is explicit');

$byteLimited = $catalog->catalog(10, 1);
al27282Check(
    $byteLimited['status'] === 'ASSESSMENT_SNAPSHOT_CATALOG_TRUNCATED'
        && $byteLimited['scope']['bytes_examined'] === 0,
    'byte budget stops before processing an oversized next revision'
);
$invalidLimitRejected = false;
try {
    $catalog->catalog(0);
} catch (InvalidArgumentException $error) {
    $invalidLimitRejected = $error->getMessage() === 'AL27282_CATALOG_REVISION_LIMIT_INVALID';
}
al27282Check($invalidLimitRejected, 'invalid revision limit is rejected');
$invalidBytesRejected = false;
try {
    $catalog->catalog(10, 0);
} catch (InvalidArgumentException $error) {
    $invalidBytesRejected = $error->getMessage() === 'AL27282_CATALOG_BYTE_BUDGET_INVALID';
}
al27282Check($invalidBytesRejected, 'invalid byte budget is rejected');

$firstRecord = $memory->getRecord($first['record_id']);
$memory->reviseRecord($first['record_id'], $firstRecord['content'], 'fixture_unexpected_revision', 'al27282-test');
$history = $catalog->catalog(10);
al27282Check($history['status'] === 'ASSESSMENT_SNAPSHOT_CATALOG_WITH_FINDINGS', 'unexpected revision history prevents complete status');
al27282Check($history['counts']['revisions'] === 3, 'catalog retains both exact historical revisions');
al27282Check($history['counts']['verified_revisions'] === 3, 'both exact revisions are verified independently');
al27282Check($history['counts']['immutability_policy_violations'] === 1, 'extra version is classified as immutability policy violation');
$firstSummary = array_values(array_filter(
    $history['records'],
    static fn(array $item): bool => $item['record_id'] === $first['record_id']
))[0];
al27282Check($firstSummary['enumerated_revisions'] === [1, 2], 'snapshot revision history is sorted and complete');
al27282Check($history['claim_truth_changed'] === false && $history['canonical_promotion'] === 'NOT_AUTHORIZED', 'history finding does not promote or alter scientific claims');

$invalidId = 'SAS-' . str_repeat('9', 64);
$memory->storeRecord([
    'record_id' => $invalidId,
    'namespace' => ScientificAssessmentSnapshotPersistenceService::MEMORY_NAMESPACE,
    'record_type' => ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE,
    'logical_key' => $invalidId,
    'title' => 'Invalid scientific snapshot fixture',
    'content' => ['schema_version' => 'invalid', 'snapshot_id' => $invalidId, 'snapshot_sha256' => str_repeat('9', 64)],
    'status' => 'candidate',
    'created_by' => 'al27282-test',
]);
$invalidCatalog = $catalog->catalog(20);
al27282Check($invalidCatalog['status'] === 'ASSESSMENT_SNAPSHOT_CATALOG_WITH_FINDINGS', 'invalid snapshot envelope prevents complete status');
al27282Check($invalidCatalog['counts']['invalid_revisions'] === 1, 'invalid snapshot envelope is counted as a failed revision');
$invalidEntry = array_values(array_filter(
    $invalidCatalog['revisions'],
    static fn(array $item): bool => $item['record_id'] === $invalidId
))[0];
al27282Check($invalidEntry['verification'] === 'FAILED', 'invalid envelope never enters verified provenance index');

echo "AL-272-82 ScientificAssessmentSnapshotCatalogService: PASS (36 assertions)\n";
