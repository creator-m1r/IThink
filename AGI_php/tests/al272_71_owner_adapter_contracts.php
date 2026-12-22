<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Ownership\MemoryCoreOwnerObjectAdapter;
use IThink\AgiPhp\Ownership\OwnerAdapterRegistry;
use IThink\AgiPhp\Ownership\OwnerObjectAdapterInterface;

function al27271Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-71 TEST FAIL: ' . $message);
    }
}

final class AL27271FakeAdapter implements OwnerObjectAdapterInterface
{
    public array $received = [];
    private string $owner;
    private array $response;

    public function __construct(string $owner, array $response)
    {
        $this->owner = $owner;
        $this->response = $response;
    }

    public function ownerId(): string
    {
        return $this->owner;
    }

    public function resolve(array $objectRef): array
    {
        $this->received[] = $objectRef;
        return $this->response;
    }
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') {
    throw new RuntimeException('AL-272-71 TEST FAIL: Memory Core schema is unavailable');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);

$record = $memory->storeRecord([
    'record_id' => 'AL27271-OBJECT-1',
    'namespace' => 'al27271-fixtures',
    'record_type' => 'evidence_record',
    'logical_key' => 'object-1',
    'title' => 'Owner adapter exact-read fixture',
    'content' => ['nested' => ['z' => 1, 'a' => 'значение'], 'ratio' => 1.0, 'items' => [3, 2, 1]],
    'status' => 'candidate',
    'created_by' => 'al27271-test',
]);
$revisionOneHash = (string) $record['content_hash'];
$memory->reviseRecord('AL27271-OBJECT-1', ['nested' => ['a' => 'значение', 'z' => 2], 'ratio' => 2.0, 'items' => [3, 2, 1]], 'second_revision', 'al27271-test');
$adapter = new MemoryCoreOwnerObjectAdapter($memory);
$registry = new OwnerAdapterRegistry([$adapter]);

$ref1 = ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 1];
$ref2 = ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 2];

$beforeCounts = [];
foreach (['memory_records', 'memory_record_versions', 'memory_relations', 'memory_events'] as $table) {
    $beforeCounts[$table] = (int) $pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
}

$r1 = $registry->resolve($ref1);
al27271Check($r1['status'] === 'RESOLVED', 'exact historical revision one resolves');
al27271Check($r1['requested_ref'] === $ref1, 'requested reference is preserved exactly');
al27271Check($r1['resolved_ref'] === $ref1, 'resolved reference pins exact revision one');
al27271Check($r1['content_hash'] === $revisionOneHash, 'canonical hash equals exact revision one stored hash');
al27271Check($r1['metadata']['version_no'] === 1, 'metadata reports exact version one');
al27271Check($r1['content']['nested']['z'] === 1, 'historical content is revision one, not current revision two');

$r2 = $registry->resolve($ref2);
al27271Check($r2['status'] === 'RESOLVED', 'exact revision two resolves');
al27271Check($r2['metadata']['version_no'] === 2, 'revision two metadata is exact');
al27271Check($r2['content']['nested']['z'] === 2, 'revision two content is returned');
al27271Check($r1['content_hash'] !== $r2['content_hash'], 'different immutable revisions retain different content hashes');

$missing = $registry->resolve(['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'MISSING', 'revision_id' => 1]);
al27271Check($missing['status'] === 'OBJECT_NOT_FOUND', 'missing exact object returns object not found');
al27271Check(!array_key_exists('content', $missing), 'failed resolution does not expose substitute content');

$missingRevision = $registry->resolve(['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 3]);
al27271Check($missingRevision['status'] === 'OBJECT_NOT_FOUND', 'missing historical revision is not replaced with current');
$typeMismatch = $registry->resolve(['owner_id' => 'memory_core', 'object_type' => 'concept', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 1]);
al27271Check($typeMismatch['status'] === 'OBJECT_TYPE_MISMATCH', 'object type mismatch is rejected');
$wrongOwner = $registry->resolve(['owner_id' => 'AL-050', 'object_type' => 'evidence_record', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 1]);
al27271Check($wrongOwner['status'] === 'OWNER_ADAPTER_NOT_REGISTERED', 'external owner does not fall back to Memory Core');

$invalidRefs = [
    ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'X'],
    ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'X', 'revision_id' => 0],
    ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'X', 'revision_id' => '1'],
    ['owner_id' => 'memory_core', 'object_type' => 'evidence_record', 'stable_id' => 'X', 'revision_id' => 1, 'extra' => true],
    ['owner_id' => ' memory_core ', 'object_type' => 'evidence_record', 'stable_id' => 'X', 'revision_id' => 1],
];
foreach ($invalidRefs as $invalidRef) {
    al27271Check($registry->resolve($invalidRef)['status'] === 'INVALID_OBJECT_REF', 'malformed ObjectRef is rejected without coercion');
}

$caseOwner = $registry->resolve(['owner_id' => 'MEMORY_CORE', 'object_type' => 'evidence_record', 'stable_id' => 'AL27271-OBJECT-1', 'revision_id' => 1]);
al27271Check($caseOwner['status'] === 'OWNER_ADAPTER_NOT_REGISTERED', 'owner routing is case-sensitive');

$fakeRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'SRC-1', 'revision_id' => 4];
$fakeResponse = [
    'status' => 'RESOLVED',
    'owner_id' => 'AL-050',
    'requested_ref' => $fakeRef,
    'resolved_ref' => $fakeRef,
    'content_hash' => hash('sha256', 'owner-content'),
    'content' => ['source' => 'fixture'],
    'metadata' => ['owner_status' => 'candidate'],
    'diagnostics' => [],
];
$fake = new AL27271FakeAdapter('AL-050', $fakeResponse);
$multiRegistry = new OwnerAdapterRegistry([$adapter, $fake]);
$fakeResult = $multiRegistry->resolve($fakeRef);
al27271Check($fakeResult['status'] === 'RESOLVED', 'explicit second owner adapter is routed');
al27271Check($fake->received === [$fakeRef], 'registry passes exact ObjectRef once and unchanged');
al27271Check($fakeResult['owner_id'] === 'AL-050', 'resolved result retains exact owner identity');

$badResponse = $fakeResponse;
$badResponse['resolved_ref']['revision_id'] = 5;
$badFake = new AL27271FakeAdapter('AL-050', $badResponse);
$badRegistry = new OwnerAdapterRegistry([$badFake]);
al27271Check($badRegistry->resolve($fakeRef)['status'] === 'ADAPTER_CONTRACT_VIOLATION', 'registry rejects a different resolved revision');

$wrongOwnerResponse = $fakeResponse;
$wrongOwnerResponse['owner_id'] = 'AL-113';
$wrongOwnerFake = new AL27271FakeAdapter('AL-050', $wrongOwnerResponse);
al27271Check((new OwnerAdapterRegistry([$wrongOwnerFake]))->resolve($fakeRef)['status'] === 'ADAPTER_CONTRACT_VIOLATION', 'registry rejects adapter owner mismatch');

$badHashResponse = $fakeResponse;
$badHashResponse['content_hash'] = 'not-a-hash';
$badHashFake = new AL27271FakeAdapter('AL-050', $badHashResponse);
al27271Check((new OwnerAdapterRegistry([$badHashFake]))->resolve($fakeRef)['status'] === 'ADAPTER_CONTRACT_VIOLATION', 'registry rejects malformed content hash');

$failureWithContent = [
    'status' => 'OBJECT_NOT_FOUND',
    'owner_id' => 'AL-050',
    'requested_ref' => $fakeRef,
    'content' => ['must_not_leak' => true],
    'metadata' => [],
    'diagnostics' => ['NOT_FOUND'],
];
$failureFake = new AL27271FakeAdapter('AL-050', $failureWithContent);
al27271Check((new OwnerAdapterRegistry([$failureFake]))->resolve($fakeRef)['status'] === 'ADAPTER_CONTRACT_VIOLATION', 'registry rejects content attached to failed resolution');

$duplicateRejected = false;
try {
    new OwnerAdapterRegistry([$adapter, new MemoryCoreOwnerObjectAdapter($memory)]);
} catch (InvalidArgumentException $error) {
    $duplicateRejected = str_contains($error->getMessage(), 'OWNER_ADAPTER_ID_DUPLICATE');
}
al27271Check($duplicateRejected, 'duplicate owner registration is rejected');

$emptyOwnerRejected = false;
try {
    new OwnerAdapterRegistry([new AL27271FakeAdapter(' ', $fakeResponse)]);
} catch (InvalidArgumentException $error) {
    $emptyOwnerRejected = str_contains($error->getMessage(), 'OWNER_ADAPTER_ID_INVALID');
}
al27271Check($emptyOwnerRejected, 'blank adapter owner ID is rejected');

$repeat = $registry->resolve($ref1);
al27271Check($repeat['status'] === 'RESOLVED', 'repeated exact read resolves');
al27271Check($repeat['content_hash'] === $r1['content_hash'], 'repeated exact read has deterministic hash');
al27271Check($repeat['resolved_ref'] === $r1['resolved_ref'], 'repeated exact read has deterministic reference');

$afterCounts = [];
foreach (array_keys($beforeCounts) as $table) {
    $afterCounts[$table] = (int) $pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
}
al27271Check($afterCounts === $beforeCounts, 'owner resolution creates no records, versions, relations or events');

$pdo->exec('DROP TRIGGER IF EXISTS memory_record_versions_no_update');
$pdo->exec("UPDATE memory_record_versions SET content_hash='" . str_repeat('a', 64) . "' WHERE record_id='AL27271-OBJECT-1' AND version_no=1");
$tamperedStoredHash = (string) $pdo->query("SELECT content_hash FROM memory_record_versions WHERE record_id='AL27271-OBJECT-1' AND version_no=1")->fetchColumn();
$tampered = $registry->resolve($ref1);
al27271Check($tampered['status'] === 'CONTENT_HASH_MISMATCH', 'stored hash mismatch is detected');
al27271Check((string) $pdo->query("SELECT content_hash FROM memory_record_versions WHERE record_id='AL27271-OBJECT-1' AND version_no=1")->fetchColumn() === $tamperedStoredHash, 'adapter never repairs or mutates owner hash');

echo "AL-272-71: 34 assertions authored; execution status NOT_RUN.\n";
