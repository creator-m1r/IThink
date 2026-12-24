<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryRepositoryRecoverySourceObjectReader;
use IThink\AgiPhp\Memory\RecoveryDependencyClosureVerifier;
use IThink\AgiPhp\Memory\RecoverySourceObjectAvailabilityVerifier;

function al658Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-658: ' . $message);
}
$pdo = new PDO('sqlite::memory:');
$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema)) throw new RuntimeException('AL-658: cannot read Memory Core schema fixture');
$pdo->exec($schema);
$repository = new MemoryRepository($pdo);

$payloadV1 = ['meaning' => 'immutable first meaning', 'sequence' => 1];
$nodeV1 = [
    'node_id' => 'memory-record:al658-record@1',
    'kind' => 'long_term_memory_record',
    'created_revision_no' => 7,
    'created_state_version' => 12,
    'created_cycle' => 3,
    'content_sha256' => hash('sha256', MemoryRepository::encodeCanonical($payloadV1)),
];
$repository->storeRecord([
    'record_id' => 'al658-record', 'namespace' => 'al658', 'record_type' => 'knowledge',
    'logical_key' => 'al658-key', 'title' => 'AL-658 immutable source fixture',
    'content' => $payloadV1 + ['dependency_metadata' => $nodeV1],
    'status' => 'candidate',
]);
$payloadV2 = ['meaning' => 'later meaning', 'sequence' => 2];
$nodeV2 = [
    'node_id' => 'memory-record:al658-record@2',
    'kind' => 'long_term_memory_record',
    'created_revision_no' => 8,
    'created_state_version' => 15,
    'created_cycle' => 4,
    'content_sha256' => hash('sha256', MemoryRepository::encodeCanonical($payloadV2)),
];
$repository->reviseRecord('al658-record', $payloadV2 + ['dependency_metadata' => $nodeV2], 'AL-658 second immutable revision');

$reader = new MemoryRepositoryRecoverySourceObjectReader($repository);
$readV1 = $reader->readExact([
    'id' => $nodeV1['node_id'], 'kind' => $nodeV1['kind'],
    'created_revision_no' => $nodeV1['created_revision_no'],
    'created_state_version' => $nodeV1['created_state_version'],
    'created_cycle' => $nodeV1['created_cycle'], 'content_sha256' => $nodeV1['content_sha256'],
]);
al658Check($readV1['status'] === 'AVAILABLE', 'adapter reads immutable historical version after newer version exists');
al658Check($readV1['storage_version_no'] === 1, 'adapter resolves exact storage version encoded in node ID');
al658Check(hash_equals($nodeV1['content_sha256'], hash('sha256', $readV1['payload_bytes'])), 'returned dependency payload bytes match inventory digest');
al658Check($readV1['provenance_revision_no'] === 7, 'provenance revision remains distinct from SQLite version number');
$readV2 = $reader->readExact([
    'id' => $nodeV2['node_id'], 'kind' => $nodeV2['kind'],
    'created_revision_no' => $nodeV2['created_revision_no'],
    'created_state_version' => $nodeV2['created_state_version'],
    'created_cycle' => $nodeV2['created_cycle'], 'content_sha256' => $nodeV2['content_sha256'],
]);
al658Check($readV2['status'] === 'AVAILABLE' && $readV2['storage_version_no'] === 2, 'second revision resolves independently');
al658Check($readV1['payload_bytes'] !== $readV2['payload_bytes'], 'historical version payload is not silently replaced by current payload');

$missing = $reader->readExact(['id' => 'memory-record:absent@1']);
al658Check($missing['status'] === 'NOT_FOUND', 'missing record version is explicit');
$malformed = $reader->readExact(['id' => 'memory-record:al658-record']);
al658Check($malformed['status'] === 'NOT_FOUND', 'unversioned locator is rejected');
$mismatch = $reader->readExact([
    'id' => $nodeV1['node_id'], 'kind' => $nodeV1['kind'],
    'created_revision_no' => 999, 'created_state_version' => 12,
    'created_cycle' => 3, 'content_sha256' => $nodeV1['content_sha256'],
]);
al658Check($mismatch['status'] === 'SOURCE_IDENTITY_OR_REVISION_MISMATCH', 'descriptor provenance mismatch is rejected');

$inventoryNode = [
    'id' => $nodeV1['node_id'], 'kind' => $nodeV1['kind'],
    'created_revision_no' => $nodeV1['created_revision_no'],
    'created_state_version' => $nodeV1['created_state_version'],
    'created_cycle' => $nodeV1['created_cycle'], 'content_sha256' => $nodeV1['content_sha256'],
];
$inventory = [
    'format' => 'working-state-dependency-inventory/1',
    'nodes' => [$inventoryNode], 'edges' => [], 'coverage_complete' => true,
    'unresolved_working_state_records' => [], 'findings' => [],
    'mutation_performed' => false, 'restore_performed' => false, 'authorization_granted' => false,
];
$closure = RecoveryDependencyClosureVerifier::verify($inventory, [$inventoryNode['id']]);
$verified = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $reader);
al658Check($verified['counts']['available_and_hash_matched'] === 1, 'AL-657 verifier accepts concrete Memory Core reader evidence');
al658Check($verified['restore_authorized'] === false && $verified['automatic_replay'] === 'FORBIDDEN', 'concrete adapter does not grant recovery authority');
$mismatchedInventoryNode = $inventoryNode;
$mismatchedInventoryNode['created_revision_no'] = 999;
$mismatchedInventory = $inventory;
$mismatchedInventory['nodes'] = [$mismatchedInventoryNode];
$mismatchedClosure = RecoveryDependencyClosureVerifier::verify($mismatchedInventory, [$mismatchedInventoryNode['id']]);
$mismatchedVerification = RecoverySourceObjectAvailabilityVerifier::verify($mismatchedInventory, $mismatchedClosure, $reader);
al658Check($mismatchedVerification['counts']['identity_or_revision_mismatch'] === 1, 'AL-657 preserves the concrete adapter provenance mismatch classification');

echo "AL-658 Memory Core recovery reader: PASS (12 assertions)\n";
