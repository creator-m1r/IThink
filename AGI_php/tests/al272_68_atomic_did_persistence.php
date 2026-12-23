<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;

function al27268Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-68 TEST FAIL: ' . $message);
    }
}

function al27268Rejects(callable $operation, string $fragment, string $message): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al27268Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-272-68 TEST FAIL: expected rejection: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') {
    throw new RuntimeException('AL-272-68 TEST FAIL: Memory Core schema is unavailable');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);

$input = $memory->storeRecord([
    'record_id' => 'AL27268-INPUT-1',
    'namespace' => 'al27268-fixtures',
    'record_type' => 'evidence_record',
    'logical_key' => 'input-1',
    'title' => 'Exact source evidence',
    'content' => ['statement' => 'A fixture observation', 'value' => 42],
    'status' => 'candidate',
    'created_by' => 'al27268-test',
]);
$inputHash = (string) $input['content_hash'];

$record = [
    'record_id' => 'AL27268-DID-1',
    'namespace' => 'al27268-fixtures',
    'record_type' => 'derived_insight_dossier',
    'logical_key' => 'did-1',
    'title' => 'Candidate derived insight dossier',
    'content' => [
        'dossier_schema_version' => '1.0',
        'dossier_id' => 'did-1',
        'target_claim' => 'A testable candidate claim',
        'lifecycle_status' => 'CANDIDATE',
        'nodes' => [['node_id' => 'N-INPUT-1', 'epistemic_type' => 'OBSERVATION']],
    ],
    'status' => 'candidate',
    'created_by' => 'al27268-test',
    'change_reason' => 'initial_test_dossier',
];
$relations = [[
    'relation_id' => 'AL27268-REL-1-R1',
    'to_record_id' => 'AL27268-INPUT-1',
    'object_ref' => [
        'owner_id' => 'memory_core',
        'object_type' => 'evidence_record',
        'stable_id' => 'AL27268-INPUT-1',
        'revision_id' => 1,
    ],
    'input_content_hash' => $inputHash,
    'epistemic_type' => 'OBSERVATION',
    'role' => 'supporting_input',
    'node_id' => 'N-INPUT-1',
    'relation_schema_version' => '1.0',
    'evidence' => ['fixture_evidence_id' => 'E-1'],
]];

$unconfiguredRecord = $record;
$unconfiguredRecord['record_id'] = 'AL27268-DID-NAMESPACE-MISSING';
$unconfiguredRecord['namespace'] = 'al27268-never-provisioned';
$unconfiguredRecord['logical_key'] = 'did-namespace-missing';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($unconfiguredRecord, $relations),
    'DID_NAMESPACE_NOT_CONFIGURED',
    'DID persistence refuses to create an unprovisioned namespace'
);
al27268Check((int) $pdo->query("SELECT COUNT(*) FROM memory_records WHERE record_id='AL27268-DID-NAMESPACE-MISSING'")->fetchColumn() === 0, 'unconfigured namespace rejection leaves no dossier row');

$created = $memory->storeRecordWithRelations($record, $relations);
al27268Check($created['status'] === 'CREATED', 'first dossier write reports CREATED');
al27268Check($created['verified'] === true, 'first dossier write is read-back verified');
al27268Check($created['version_no'] === 1, 'first dossier version is one');
al27268Check($created['relation_count'] === 1, 'one exact input projection is persisted');
al27268Check($created['scientific_validation'] === 'NOT_PERFORMED', 'persistence does not claim scientific validation');
al27268Check($created['canonical_promotion'] === 'NOT_PROMOTED', 'persistence does not promote the candidate');

$eventCountAfterCreate = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();
$retry = $memory->storeRecordWithRelations($record, $relations);
al27268Check($retry['status'] === 'UNCHANGED', 'identical request is idempotent');
al27268Check((int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions WHERE record_id="AL27268-DID-1"')->fetchColumn() === 1, 'identical retry creates no version');
al27268Check((int) $pdo->query('SELECT COUNT(*) FROM memory_relations WHERE from_record_id="AL27268-DID-1"')->fetchColumn() === 1, 'identical retry creates no relation');
al27268Check((int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn() === $eventCountAfterCreate, 'identical retry creates no event');

$collisionRecord = $record;
$collisionRecord['record_id'] = 'AL27268-DID-RELATION-ID-COLLISION';
$collisionRecord['logical_key'] = 'did-relation-id-collision';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($collisionRecord, $relations),
    'DID_RELATION_ID_ALREADY_EXISTS',
    'relation identifiers cannot be reused by another dossier'
);

$conflictingRelations = $relations;
$conflictingRelations[0]['role'] = 'different_role';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($record, $conflictingRelations),
    'DID_RELATION_ENVELOPE_CONFLICT',
    'same payload with different relation envelope is rejected'
);

$badHashRelations = $relations;
$badHashRelations[0]['input_content_hash'] = str_repeat('0', 64);
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($record, $badHashRelations),
    'DID_INPUT_CONTENT_HASH_MISMATCH',
    'input content hash mismatch is rejected'
);

$floatingRelations = $relations;
unset($floatingRelations[0]['object_ref']['revision_id']);
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($record, $floatingRelations),
    'DID_OBJECT_REF_FIELD_MISSING:revision_id',
    'floating input reference is rejected'
);

$promotedPayload = $record;
$promotedPayload['record_id'] = 'AL27268-DID-PROMOTED-PAYLOAD';
$promotedPayload['logical_key'] = 'did-promoted-payload';
$promotedPayload['content']['lifecycle_status'] = 'ACCEPTED';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($promotedPayload, $relations),
    'DID_CONTENT_LIFECYCLE_MUST_REMAIN_CANDIDATE',
    'non-candidate dossier payload lifecycle is rejected'
);

$promotedRecord = $record;
$promotedRecord['record_id'] = 'AL27268-DID-PROMOTED';
$promotedRecord['logical_key'] = 'did-promoted';
$promotedRecord['status'] = 'accepted';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($promotedRecord, $relations),
    'DID_LIFECYCLE_MUST_REMAIN_CANDIDATE',
    'non-candidate lifecycle status is rejected'
);

$missingExpectedVersion = $record;
$missingExpectedVersion['content']['assumptions'] = ['ASSUMPTION-WITHOUT-EXPECTED-VERSION'];
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($missingExpectedVersion, $relations),
    'DID_EXPECTED_CURRENT_VERSION_REQUIRED',
    'changed content requires an expected current version'
);

$staleRecord = $record;
$staleRecord['content']['assumptions'] = ['ASSUMPTION-STALE'];
$staleRecord['expected_current_version'] = 0;
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($staleRecord, $relations),
    'DID_STALE_CURRENT_VERSION',
    'stale expected version cannot overwrite an existing dossier'
);

$revisedRecord = $record;
$revisedRecord['expected_current_version'] = 1;
$revisedRecord['content']['assumptions'] = ['ASSUMPTION-1'];
$revisedRecord['change_reason'] = 'test_revision_with_new_assumption';
$revisedRelations = $relations;
$revisedRelations[0]['relation_id'] = 'AL27268-REL-1-R2';
$revised = $memory->storeRecordWithRelations($revisedRecord, $revisedRelations);
al27268Check($revised['status'] === 'REVISED', 'changed dossier appends a new version');
al27268Check($revised['version_no'] === 2, 'second dossier revision has version two');
al27268Check((int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions WHERE record_id="AL27268-DID-1"')->fetchColumn() === 2, 'both immutable dossier versions remain');
al27268Check((int) $pdo->query('SELECT COUNT(*) FROM memory_relations WHERE from_record_id="AL27268-DID-1"')->fetchColumn() === 2, 'old relation projection is retained beside new revision projection');
$oldRelationContext = $pdo->query('SELECT context_json FROM memory_relations WHERE relation_id="AL27268-REL-1-R1"')->fetchColumn();
$oldRelationContext = json_decode((string) $oldRelationContext, true, 512, JSON_THROW_ON_ERROR);
al27268Check(($oldRelationContext['dossier_revision'] ?? null) === 1, 'old relation remains pinned to dossier revision one');

$pdo->exec("INSERT INTO memory_namespaces (namespace_key,description,created_at) VALUES ('al27268-rollback-namespace','pre-provisioned test namespace','2026-12-22T00:00:00Z')");
$beforeFailure = [
    'records' => (int) $pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn(),
    'versions' => (int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions')->fetchColumn(),
    'relations' => (int) $pdo->query('SELECT COUNT(*) FROM memory_relations')->fetchColumn(),
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn(),
    'namespaces' => (int) $pdo->query('SELECT COUNT(*) FROM memory_namespaces')->fetchColumn(),
];
$pdo->exec("CREATE TRIGGER al27268_inject_relation_failure BEFORE INSERT ON memory_relations
            WHEN NEW.relation_type='derived_insight_input'
            BEGIN SELECT RAISE(ABORT, 'AL27268_INJECTED_RELATION_FAILURE'); END");
$rollbackRecord = $record;
$rollbackRecord['record_id'] = 'AL27268-DID-ROLLBACK';
$rollbackRecord['namespace'] = 'al27268-rollback-namespace';
$rollbackRecord['logical_key'] = 'did-rollback';
$rollbackRelations = $relations;
$rollbackRelations[0]['relation_id'] = 'AL27268-REL-ROLLBACK';
try {
    $memory->storeRecordWithRelations($rollbackRecord, $rollbackRelations);
    throw new RuntimeException('AL-272-68 TEST FAIL: injected relation failure did not abort');
} catch (Throwable $error) {
    al27268Check(str_contains($error->getMessage(), 'AL27268_INJECTED_RELATION_FAILURE'), 'relation insertion failure is surfaced');
}
$afterFailure = [
    'records' => (int) $pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn(),
    'versions' => (int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions')->fetchColumn(),
    'relations' => (int) $pdo->query('SELECT COUNT(*) FROM memory_relations')->fetchColumn(),
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn(),
    'namespaces' => (int) $pdo->query('SELECT COUNT(*) FROM memory_namespaces')->fetchColumn(),
];
al27268Check($afterFailure === $beforeFailure, 'relation failure rolls back dossier, version, relations and event');

$pdo->exec("DROP TRIGGER al27268_inject_relation_failure");
$pdo->exec("INSERT INTO memory_namespaces (namespace_key,description,created_at) VALUES ('al27268-event-rollback-namespace','pre-provisioned event rollback test namespace','2026-12-22T00:00:00Z')");
$pdo->exec("CREATE TRIGGER al27268_inject_event_failure BEFORE INSERT ON memory_events
            WHEN NEW.event_type='MEMORY_RECORD_CREATED_WITH_RELATIONS'
            BEGIN SELECT RAISE(ABORT, 'AL27268_INJECTED_EVENT_FAILURE'); END");
$beforeEventFailure = [
    'records' => (int) $pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn(),
    'versions' => (int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions')->fetchColumn(),
    'relations' => (int) $pdo->query('SELECT COUNT(*) FROM memory_relations')->fetchColumn(),
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn(),
    'namespaces' => (int) $pdo->query('SELECT COUNT(*) FROM memory_namespaces')->fetchColumn(),
];
$eventFailureRecord = $record;
$eventFailureRecord['record_id'] = 'AL27268-DID-EVENT-ROLLBACK';
$eventFailureRecord['namespace'] = 'al27268-event-rollback-namespace';
$eventFailureRecord['logical_key'] = 'did-event-rollback';
$eventFailureRelations = $relations;
$eventFailureRelations[0]['relation_id'] = 'AL27268-REL-EVENT-ROLLBACK';
try {
    $memory->storeRecordWithRelations($eventFailureRecord, $eventFailureRelations);
    throw new RuntimeException('AL-272-68 TEST FAIL: injected event failure did not abort');
} catch (Throwable $error) {
    al27268Check(str_contains($error->getMessage(), 'AL27268_INJECTED_EVENT_FAILURE'), 'event insertion failure is surfaced');
}
$afterEventFailure = [
    'records' => (int) $pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn(),
    'versions' => (int) $pdo->query('SELECT COUNT(*) FROM memory_record_versions')->fetchColumn(),
    'relations' => (int) $pdo->query('SELECT COUNT(*) FROM memory_relations')->fetchColumn(),
    'events' => (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn(),
    'namespaces' => (int) $pdo->query('SELECT COUNT(*) FROM memory_namespaces')->fetchColumn(),
];
al27268Check($afterEventFailure === $beforeEventFailure, 'event failure rolls back dossier, version, relations and namespace');
$pdo->exec("DROP TRIGGER al27268_inject_event_failure");

$pdo->beginTransaction();
try {
    $memory->storeRecordWithRelations($record, $relations);
    throw new RuntimeException('AL-272-68 TEST FAIL: nested transaction was accepted');
} catch (Throwable $error) {
    al27268Check(str_contains($error->getMessage(), 'does not accept nested transactions'), 'nested repository transaction is rejected');
}
al27268Check($pdo->inTransaction(), 'nested transaction rejection does not roll back caller-owned transaction');
$pdo->rollBack();

$commitMethod = new ReflectionMethod(MemoryRepository::class, 'commitDidPersistence');
try {
    $commitMethod->invoke($memory);
    throw new RuntimeException('AL-272-68 TEST FAIL: commit outcome wrapper accepted missing transaction');
} catch (Throwable $error) {
    al27268Check(str_contains($error->getMessage(), 'DID_COMMIT_OUTCOME_UNCERTAIN'), 'commit exception is classified as uncertain outcome');
}

$pdo->prepare(
    'INSERT INTO memory_relations
     (relation_id,from_record_id,relation_type,to_record_id,context_json,evidence_json,created_at,created_by)
     VALUES (:id,:from,:type,:to,:context,:evidence,:created,:actor)'
)->execute([
    ':id' => 'AL27268-MALFORMED-READBACK',
    ':from' => 'AL27268-DID-1',
    ':type' => 'derived_insight_input',
    ':to' => 'AL27268-INPUT-1',
    ':context' => '{',
    ':evidence' => '[]',
    ':created' => '2026-12-22T00:00:00Z',
    ':actor' => 'al27268-test',
]);
$readBackMethod = new ReflectionMethod(MemoryRepository::class, 'verifyDidPersistenceReadBack');
$unverified = $readBackMethod->invoke(
    $memory,
    'AL27268-DID-1',
    2,
    (string) $revised['content_hash'],
    [],
    'REVISED'
);
al27268Check($unverified['status'] === 'COMMITTED_READBACK_UNVERIFIED', 'post-commit projection read-back exception is not reported as rollback');
al27268Check($unverified['recovery_action'] === 'REREAD_EXACT_REVISION_BEFORE_RETRY', 'unverified committed receipt requires exact revision reread');
al27268Check($unverified['scientific_validation'] === 'NOT_PERFORMED', 'unverified persistence receipt does not imply scientific validation');
al27268Check($unverified['canonical_promotion'] === 'NOT_PROMOTED', 'unverified persistence receipt cannot imply canonical promotion');

$missingInputRelations = $relations;
$missingInputRelations[0]['to_record_id'] = 'AL27268-NOT-FOUND';
$missingInputRelations[0]['object_ref']['stable_id'] = 'AL27268-NOT-FOUND';
al27268Rejects(
    static fn () => $memory->storeRecordWithRelations($record, $missingInputRelations),
    'DID_EXACT_INPUT_REVISION_NOT_FOUND',
    'missing exact input revision is rejected'
);

echo "AL-272-68 atomic DID persistence tests: PASS\n";
