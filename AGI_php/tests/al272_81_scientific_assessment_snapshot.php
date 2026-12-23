<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ScientificAssessmentSnapshotPersistenceService;
use IThink\AgiPhp\Analysis\ExactDependencyIndex;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27281Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-81 SNAPSHOT TEST FAIL: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-81 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$service = new ScientificAssessmentSnapshotPersistenceService($memory);

$ref = [
    'owner_id' => 'memory_core',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-AL27281-001',
    'revision_id' => 3,
];
$hash = str_repeat('a', 64);
$ref = [
    'owner_id' => 'owner-two',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-AL27281-002',
    'revision_id' => 1,
];
$hash2 = str_repeat('d', 64);
$edgeId = str_repeat('e', 64);
$manifestHash = str_repeat('f', 64);

$assessment = [
    'status' => 'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE',
    'graph' => [
        'status' => 'TRAVERSAL_COMPLETE',
        'seed_count' => 1,
        'nodes' => [
            ['object_ref' => $ref, 'content_hash' => $hash, 'depth' => 0, 'seed' => true],
            ['object_ref' => $ref2, 'content_hash' => $hash2, 'depth' => 1, 'seed' => false],
        ],
        'edges' => [[
            'edge_id' => $edgeId,
            'from_object_ref' => $ref,
            'to_object_ref' => $ref2,
            'manifest_record_id' => 'DM-AL27281-001',
            'manifest_revision' => 1,
            'manifest_content_hash' => $manifestHash,
            'binding_node_id' => 'node-1',
            'binding_input_id' => 'input-1',
            'binding_request_id' => 'request-1',
        ]],
        'paths' => [[
            'seed_object_ref' => $ref,
            'dependent_object_ref' => $ref2,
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
            'object_ref' => $ref,
            'content_hash' => $hash,
            'verification' => ['identity' => 'VERIFIED', 'owner_reported_hash' => 'MATCHES_CANONICAL_CONTENT', 'manifest_hash' => 'MATCHES_CANONICAL_CONTENT', 'revision_substitution' => 'NOT_PERFORMED'],
            'canonical_content_bytes' => 128,
            'review_routing_declaration' => ['status' => 'NOT_DECLARED', 'declaration' => null],
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
        ],
        [
            'status' => 'EXACT_REVISION_VERIFIED',
            'object_ref' => $ref2,
            'content_hash' => $hash2,
            'verification' => ['identity' => 'VERIFIED', 'owner_reported_hash' => 'MATCHES_CANONICAL_CONTENT', 'manifest_hash' => 'MATCHES_CANONICAL_CONTENT', 'revision_substitution' => 'NOT_PERFORMED'],
            'canonical_content_bytes' => 96,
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
    'initiating_actor' => 'al27281-test',
    'algorithm_manifest' => [[
        'component_id' => 'dependency_impact_assessment',
        'version' => '1.0.0',
        'repository' => 'creator-m1r/IThink',
        'commit_sha' => str_repeat('b', 40),
        'path' => 'AGI_php/src/Analysis/DependencyImpactAssessmentService.php',
        'source_sha256' => str_repeat('c', 64),
    ]],
    'dependency_manifests' => [[
        'record_id' => 'DM-AL27281-001',
        'revision_id' => 1,
        'object_ref' => [
            'owner_id' => 'memory_core',
            'object_type' => 'dependency_manifest',
            'stable_id' => 'DM-AL27281-001',
            'revision_id' => 1,
        ],
        'content_hash' => $manifestHash,
    ]],
    'parameters' => [
        'max_depth' => 64,
        'max_nodes' => 20000,
        'max_edges' => 50000,
        'max_paths' => 20000,
    ],
];

$first = $service->persist($assessment, $provenance, 'al27281-test');
al27281Check($first['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED', 'first snapshot write is committed and read-back verified');
al27281Check($first['created'] === true && $first['record_version'] === 1, 'new snapshot is stored as immutable first revision');
al27281Check($first['object_ref']['owner_id'] === 'memory_core', 'snapshot exposes exact Memory Core owner reference');
al27281Check($first['object_ref']['object_type'] === ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE, 'snapshot uses dedicated scientific assessment record type');
al27281Check(str_starts_with($first['record_id'], 'SAS-'), 'snapshot ID has deterministic namespace prefix');

$second = $service->persist($assessment, $provenance, 'al27281-test');
al27281Check($second['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED' && $second['created'] === false, 'identical retry is idempotent');

$read = $service->readExact($first['object_ref'], $first['content_hash']);
al27281Check($read['status'] === 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_VERIFIED', 'exact snapshot revision and content hash are verified');
al27281Check($read['assessment'] === $assessment, 'complete assessment graph and classifications are recoverable');
al27281Check($read['provenance'] === $provenance, 'algorithm manifest, dependency manifests and parameters are recoverable');
al27281Check($read['assessment_digest'] === hash('sha256', MemoryRepository::encodeCanonical($assessment)), 'assessment digest is independently reproducible');
al27281Check($read['scientific_validation'] === 'NOT_PERFORMED', 'snapshot cannot imply scientific validation');
al27281Check($read['claim_truth_changed'] === false, 'snapshot cannot change claim truth');
al27281Check($read['reproduction_status'] === 'NOT_EXECUTED', 'snapshot does not claim experiment reproduction');

$wrongHash = $service->readExact($first['object_ref'], str_repeat('d', 64));
al27281Check($wrongHash['status'] === 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_HASH_MISMATCH', 'wrong pinned content hash is rejected');

$missingRef = $first['object_ref'];
$missingRef['revision_id'] = 2;
$missing = $service->readExact($missingRef, $first['content_hash']);
al27281Check($missing['status'] === 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_NOT_FOUND', 'missing exact revision is not replaced by current head');

$invalidActorRejected = false;
try {
    $service->persist($assessment, $provenance, ' ');
} catch (InvalidArgumentException $error) {
    $invalidActorRejected = $error->getMessage() === 'AL27281_ACTOR_REQUIRED';
}
al27281Check($invalidActorRejected, 'empty persistence actor is rejected');

$invalidAlgorithm = $provenance;
$invalidAlgorithm['algorithm_manifest'][0]['source_sha256'] = 'not-a-hash';
$invalidAlgorithmRejected = false;
try {
    $service->persist($assessment, $invalidAlgorithm, 'al27281-test');
} catch (InvalidArgumentException $error) {
    $invalidAlgorithmRejected = $error->getMessage() === 'AL27281_ALGORITHM_ARTIFACT_INVALID';
}
al27281Check($invalidAlgorithmRejected, 'algorithm artifact without a valid source hash is rejected');

$missingAlgorithm = $provenance;
$missingAlgorithm['algorithm_manifest'] = [];
$missingAlgorithmRejected = false;
try {
    $service->persist($assessment, $missingAlgorithm, 'al27281-test');
} catch (InvalidArgumentException $error) {
    $missingAlgorithmRejected = $error->getMessage() === 'AL27281_PROVENANCE_ENVELOPE_INVALID';
}
al27281Check($missingAlgorithmRejected, 'snapshot without an algorithm manifest is rejected');

$unclassified = $assessment;
$unclassified['verified_dossiers'] = [];
$unclassifiedRejected = false;
try {
    $service->persist($unclassified, $provenance, 'al27281-test');
} catch (InvalidArgumentException $error) {
    $unclassifiedRejected = $error->getMessage() === 'AL27281_GRAPH_NODE_CLASSIFICATION_INCOMPLETE';
}
al27281Check($unclassifiedRejected, 'every graph node must be classified as verified or unresolved');

$duplicateNode = $assessment;
$duplicateNode['graph']['nodes'][] = $duplicateNode['graph']['nodes'][0];
$duplicateRejected = false;
try {
    $service->persist($duplicateNode, $provenance, 'al27281-test');
} catch (InvalidArgumentException $error) {
    $duplicateRejected = $error->getMessage() === 'AL27281_GRAPH_NODE_DUPLICATE';
}
al27281Check($duplicateRejected, 'duplicate exact graph node identities are rejected');

$invalidStatus = $assessment;
$invalidStatus['scientific_validation'] = 'VALIDATED';
$statusRejected = false;
try {
    $service->persist($invalidStatus, $provenance, 'al27281-test');
} catch (InvalidArgumentException $error) {
    $statusRejected = $error->getMessage() === 'AL27281_ASSESSMENT_ENVELOPE_INVALID';
}
al27281Check($statusRejected, 'assessment cannot overstate scientific validation');

$changedProvenance = $provenance;
$changedProvenance['parameters']['max_depth'] = 32;
$changed = $service->persist($assessment, $changedProvenance, 'al27281-test');
al27281Check($changed['status'] === 'ASSESSMENT_SNAPSHOT_PERSISTED', 'different execution parameters create a distinct immutable snapshot');
al27281Check($changed['record_id'] !== $first['record_id'], 'snapshot identity includes the complete provenance envelope');

$record = $memory->getRecord($first['record_id']);
al27281Check((int) $record['current_version'] === 1, 'identical retry never appends a revision');

echo "AL-272-81 ScientificAssessmentSnapshotPersistenceService: PASS (24 assertions)\n";
