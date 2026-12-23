<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\CrossOwnerDossierPersistenceService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27274Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-74 TEST FAIL: ' . $message);
}

function al27274Ref(string $owner, string $type, string $id, int $revision): array
{
    return ['owner_id' => $owner, 'object_type' => $type, 'stable_id' => $id, 'revision_id' => $revision];
}

function al27274Receipt(array $dossier, array $bindings, string $batchHash = ''): array
{
    usort($bindings, static fn(array $a, array $b): int => strcmp($a['object_key'], $b['object_key']));
    $body = [
        'policy_version' => '1.0.0',
        'batch_ref' => ['batch_id' => 'BATCH-74', 'batch_revision' => 1, 'snapshot_id' => 'SNAPSHOT-74'],
        'batch_snapshot_sha256' => $batchHash !== '' ? $batchHash : str_repeat('a', 64),
        'consistency_model' => 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER',
        'dossier_ref' => [
            'dossier_id' => $dossier['dossier_id'],
            'dossier_revision' => $dossier['dossier_revision'],
            'dossier_schema_version' => $dossier['dossier_schema_version'],
            'content_hash_algorithm' => $dossier['content_hash_algorithm'],
            'dossier_content_sha256' => hash('sha256', MemoryRepository::encodeCanonical($dossier)),
        ],
        'bindings' => $bindings,
        'required_request_count' => count($bindings),
        'bound_input_count' => count($bindings),
        'optional_unresolved_request_ids' => [],
        'optional_unused_request_ids' => [],
        'diagnostics' => [],
    ];
    return $body + [
        'status' => 'EVIDENCE_SNAPSHOT_ACCEPTED',
        'service_id' => 'AL-AR04-272-73',
        'receipt_sha256' => hash('sha256', MemoryRepository::encodeCanonical($body)),
        'scientific_validation' => 'NOT_PERFORMED',
        'canonical_promotion' => 'NOT_PROMOTED',
        'persistence' => 'NOT_ATTEMPTED',
        'execution_authorization' => 'NOT_AUTHORIZED',
    ];
}

function al27274Dossier(array $localRef, string $localHash, array $externalRef, string $externalHash, int $revision = 1): array
{
    return [
        'dossier_schema_version' => '1.0.0',
        'dossier_id' => 'DID-74-1',
        'dossier_revision' => $revision,
        'question' => 'Can the two owner-scoped inputs support this candidate?',
        'target_claim' => 'A candidate mechanism may explain both observations within a bounded scope.',
        'knowledge_snapshot' => [
            'snapshot_id' => 'SNAPSHOT-74-KNOWLEDGE',
            'snapshot_revision' => 1,
            'content_hash' => hash('sha256', 'pinned-knowledge-snapshot'),
        ],
        'inputs' => [
            ['input_id' => 'INPUT-LOCAL', 'object_ref' => $localRef, 'content_hash' => $localHash, 'epistemic_type' => 'OBSERVATION', 'role' => 'premise'],
            ['input_id' => 'INPUT-EXTERNAL', 'object_ref' => $externalRef, 'content_hash' => $externalHash, 'epistemic_type' => 'SOURCE_ASSERTION', 'role' => 'supporting_input'],
        ],
        'nodes' => [
            [
                'node_id' => 'NODE-LOCAL',
                'node_type' => 'persisted_input',
                'epistemic_type' => 'OBSERVATION',
                'object_ref' => $localRef,
                'content_hash' => $localHash,
                'scope_status' => 'UNKNOWN',
                'schema_version' => '1.0.0',
            ],
            [
                'node_id' => 'NODE-EXTERNAL',
                'node_type' => 'persisted_input',
                'epistemic_type' => 'SOURCE_ASSERTION',
                'object_ref' => $externalRef,
                'content_hash' => $externalHash,
                'scope_status' => 'UNKNOWN',
                'schema_version' => '1.0.0',
            ],
            [
                'node_id' => 'NODE-CANDIDATE',
                'node_type' => 'candidate_explanation',
                'epistemic_type' => 'DERIVED_INSIGHT_CANDIDATE',
                'candidate_local' => true,
                'scope_status' => 'UNKNOWN',
                'schema_version' => '1.0.0',
            ],
        ],
        'edges' => [
            [
                'edge_id' => 'EDGE-LOCAL',
                'from_node_id' => 'NODE-LOCAL',
                'to_node_id' => 'NODE-CANDIDATE',
                'edge_type' => 'DERIVED_FROM',
                'epistemic_type' => 'INFERENCE_STEP',
                'derivation_step_id' => 'STEP-1',
                'supporting_refs' => ['INPUT-LOCAL'],
                'context' => ['scope_status' => 'UNKNOWN'],
                'schema_version' => '1.0.0',
            ],
            [
                'edge_id' => 'EDGE-EXTERNAL',
                'from_node_id' => 'NODE-EXTERNAL',
                'to_node_id' => 'NODE-CANDIDATE',
                'edge_type' => 'DERIVED_FROM',
                'epistemic_type' => 'INFERENCE_STEP',
                'derivation_step_id' => 'STEP-1',
                'supporting_refs' => ['INPUT-EXTERNAL'],
                'context' => ['scope_status' => 'UNKNOWN'],
                'schema_version' => '1.0.0',
            ],
        ],
        'derivation_steps' => [[
            'step_id' => 'STEP-1',
            'inference_kind' => 'ABDUCTIVE',
            'premise_node_ids' => ['NODE-LOCAL', 'NODE-EXTERNAL'],
            'output_node_id' => 'NODE-CANDIDATE',
            'procedure_ref' => 'AL-272-67:abductive-explanation',
            'procedure_version' => '1.0.0',
            'transformation' => 'Generate a defeasible explanation candidate from the declared premises.',
            'assumptions' => [],
            'preconditions' => ['Both source revisions are pinned.'],
            'scope' => ['status' => 'UNKNOWN'],
            'required_validation_owner' => 'AL-131',
            'validation_state' => 'PENDING',
            'uncertainty_propagation' => ['owner' => 'AL-107', 'status' => 'NOT_PERFORMED'],
            'expected_invariants' => ['Input epistemic statuses are preserved.'],
            'known_failure_modes' => ['Alternative explanations may remain viable.'],
            'required_test' => 'Compare predictions and falsifiers against alternatives.',
        ]],
        'assumptions' => [],
        'alternatives' => [],
        'residuals' => [],
        'scope' => ['status' => 'UNKNOWN'],
        'predictions' => [],
        'falsifiers' => [],
        'owner_reviews' => [],
        'uncertainty' => ['status' => 'NOT_ASSESSED'],
        'limitations' => [],
        'lifecycle_status' => 'GRAPH_VALIDATED_STRUCTURALLY',
        'content_hash_algorithm' => 'sha256',
    ];
}

function al27274Request(
    array $dossier,
    array $receipt,
    string $localRecordId,
    string $manifestId,
    ?int $dossierExpected,
    ?int $manifestExpected,
    string $manifestRelationId,
    array $localRelation
): array {
    return [
        'dossier' => $dossier,
        'binding_receipt' => $receipt,
        'dossier_record' => [
            'record_id' => 'AL27274-DID-1',
            'namespace' => 'al27274-fixtures',
            'record_type' => 'derived_insight_dossier',
            'logical_key' => 'did-74-1',
            'title' => 'Cross-owner candidate DID',
            'content' => $dossier,
            'status' => 'candidate',
            'expected_current_version' => $dossierExpected,
            'created_by' => 'al27274-test',
            'change_reason' => 'cross_owner_did_fixture',
        ],
        'manifest_record' => [
            'record_id' => $manifestId,
            'namespace' => 'al27274-fixtures',
            'record_type' => 'derived_insight_provenance_manifest',
            'logical_key' => 'did-74-1-provenance',
            'title' => 'DID exact provenance manifest',
            'status' => 'candidate',
            'expected_current_version' => $manifestExpected,
            'created_by' => 'al27274-test',
            'change_reason' => 'cross_owner_provenance_fixture',
        ],
        'local_input_relations' => $localRelation === [] ? [] : [$localRelation],
        'manifest_relation' => ['relation_id' => $manifestRelationId],
    ];
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-74 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$service = new CrossOwnerDossierPersistenceService($memory);

$localInput = $memory->storeRecord([
    'record_id' => 'AL27274-LOCAL-INPUT',
    'namespace' => 'al27274-fixtures',
    'record_type' => 'evidence_record',
    'logical_key' => 'local-input',
    'title' => 'Local exact evidence',
    'content' => ['observation' => 'local measurement', 'value' => 12],
    'status' => 'candidate',
    'created_by' => 'al27274-test',
]);
$localRef = al27274Ref('memory_core', 'evidence_record', 'AL27274-LOCAL-INPUT', 1);
$externalRef = al27274Ref('external_lab', 'lab_result', 'LAB-RESULT-88', 4);
$localHash = $localInput['content_hash'];
$externalHash = hash('sha256', 'external-source-content-hash-only');
$bindings = [
    [
        'input_id' => 'INPUT-LOCAL',
        'request_id' => 'REQ-LOCAL',
        'object_key' => hash('sha256', MemoryRepository::encodeCanonical($localRef)),
        'object_ref' => $localRef,
        'node_id' => 'NODE-LOCAL',
        'epistemic_type' => 'OBSERVATION',
        'role' => 'premise',
        'content_hash' => $localHash,
    ],
    [
        'input_id' => 'INPUT-EXTERNAL',
        'request_id' => 'REQ-EXTERNAL',
        'object_key' => hash('sha256', MemoryRepository::encodeCanonical($externalRef)),
        'object_ref' => $externalRef,
        'node_id' => 'NODE-EXTERNAL',
        'epistemic_type' => 'SOURCE_ASSERTION',
        'role' => 'supporting_input',
        'content_hash' => $externalHash,
    ],
];
$dossier = al27274Dossier($localRef, $localHash, $externalRef, $externalHash);
$receipt = al27274Receipt($dossier, $bindings);
$localRelation = [
    'relation_id' => 'AL27274-LOCAL-REL-R1',
    'to_record_id' => 'AL27274-LOCAL-INPUT',
    'object_ref' => $localRef,
    'input_content_hash' => $localHash,
    'epistemic_type' => 'OBSERVATION',
    'role' => 'premise',
    'node_id' => 'NODE-LOCAL',
    'relation_schema_version' => '1.0',
    'evidence' => ['source_role' => 'local_fixture'],
];
$request = al27274Request($dossier, $receipt, 'AL27274-LOCAL-INPUT', 'AL27274-MANIFEST-1', null, null, 'AL27274-MANIFEST-LINK-R1', $localRelation);
$result = $service->persist($request);

al27274Check($result['status'] === 'DID_PROVENANCE_PERSISTED', 'first cross-owner DID and manifest persist');
al27274Check($result['verified'] === true, 'both records and relation are read-back verified');
al27274Check($result['repository_status'] === 'CREATED', 'repository creation outcome is retained');
al27274Check($result['persistence'] === 'COMMITTED_AND_READBACK_VERIFIED', 'commit and read-back state are explicit');
al27274Check($result['dossier_ref']['revision_id'] === 1, 'first DID revision is exact');
al27274Check($result['manifest_ref']['revision_id'] === 1, 'first manifest revision is exact');
al27274Check($result['manifest_ref']['object_type'] === 'derived_insight_provenance_manifest', 'manifest has dedicated Memory Core type');
al27274Check($result['binding_receipt_sha256'] === $receipt['receipt_sha256'], 'receipt digest is returned');
al27274Check($result['batch_snapshot_sha256'] === $receipt['batch_snapshot_sha256'], 'batch snapshot digest is returned');
al27274Check($result['scientific_validation'] === 'NOT_PERFORMED', 'persistence does not validate scientific truth');
al27274Check($result['canonical_promotion'] === 'NOT_PROMOTED', 'candidate is not promoted');
al27274Check($result['execution_authorization'] === 'NOT_AUTHORIZED', 'persistence does not authorize execution');

$did = $memory->getRecord('AL27274-DID-1', 1);
$manifest = $memory->getRecord('AL27274-MANIFEST-1', 1);
al27274Check($did !== null && $did['record_type'] === 'derived_insight_dossier', 'DID exact version is present');
al27274Check($manifest !== null && $manifest['record_type'] === 'derived_insight_provenance_manifest', 'manifest exact version is present');
al27274Check($manifest['content']['inputs'] === $receipt['bindings'], 'manifest inputs equal the exact accepted bindings');
al27274Check($manifest['content']['dossier_ref']['revision_id'] === 1, 'manifest pins exact DID Memory Core revision');
al27274Check($manifest['content']['dossier_content_hash'] === $did['content_hash'], 'manifest pins exact DID content hash');
al27274Check($manifest['content']['binding_receipt_sha256'] === $receipt['receipt_sha256'], 'manifest stores accepted binding receipt digest');
al27274Check($manifest['content']['consistency_model'] === 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER', 'manifest does not claim global atomicity');
al27274Check(!array_key_exists('payload', $manifest['content']['inputs'][1]), 'external source payload is not copied');
al27274Check($manifest['content']['inputs'][1]['object_ref'] === $externalRef, 'external owner-qualified revision is preserved');
al27274Check($memory->getRecord('LAB-RESULT-88', 4) === null, 'external source is not shadow-copied into Memory Core');

$link = $pdo->query("SELECT relation_id,to_record_id,context_json,evidence_json FROM memory_relations WHERE relation_type='derived_insight_has_provenance_manifest'")->fetch(PDO::FETCH_ASSOC);
al27274Check($link !== false, 'DID-to-manifest relation exists');
al27274Check($link['relation_id'] === 'AL27274-MANIFEST-LINK-R1', 'exact manifest relation ID is retained');
al27274Check($link['to_record_id'] === 'AL27274-MANIFEST-1', 'relation points only to local manifest record');
$linkContext = json_decode($link['context_json'], true, 512, JSON_THROW_ON_ERROR);
al27274Check($linkContext['dossier_revision'] === 1 && $linkContext['manifest_revision'] === 1, 'relation pins both exact revisions');
al27274Check($linkContext['dossier_content_hash'] === $did['content_hash'], 'relation pins DID hash');
al27274Check($linkContext['manifest_content_hash'] === $manifest['content_hash'], 'relation pins manifest hash');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_relations WHERE relation_type='derived_insight_input'")->fetchColumn() === 1, 'only local Memory Core input is projected as input relation');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_records WHERE record_id='LAB-RESULT-88'")->fetchColumn() === 0, 'no external source record is fabricated');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_events WHERE event_type='MEMORY_DID_PROVENANCE_MANIFEST_STORED'")->fetchColumn() === 1, 'manifest storage audit event is appended');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_events WHERE event_type='MEMORY_DID_PROVENANCE_MANIFEST_LINKED'")->fetchColumn() === 1, 'manifest linkage audit event is appended');

$countsBeforeRetry = [
    (int) $pdo->query("SELECT COUNT(*) FROM memory_records")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_relations")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_events")->fetchColumn(),
];
$retry = $service->persist($request);
al27274Check($retry['status'] === 'DID_PROVENANCE_PERSISTED', 'identical retry remains accepted');
al27274Check($retry['verified'] === true, 'identical retry verifies exact prior records');
al27274Check($retry['repository_status'] === 'UNCHANGED', 'idempotent repository outcome is explicit');
$countsAfterRetry = [
    (int) $pdo->query("SELECT COUNT(*) FROM memory_records")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_relations")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_events")->fetchColumn(),
];
al27274Check($countsAfterRetry === $countsBeforeRetry, 'identical retry creates no records, versions, relations or events');

$invalidStructure = $request;
$invalidStructure['dossier']['unregistered_extension'] = ['must' => 'be rejected'];
$invalidStructure['dossier_record']['content'] = $invalidStructure['dossier'];
$invalidStructureResult = $service->persist($invalidStructure);
al27274Check($invalidStructureResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'AL-272-69 structural violations block persistence');
al27274Check($invalidStructureResult['diagnostics']['code'] === 'DID_PROVENANCE_DOSSIER_NOT_PERSISTABLE', 'structural rejection has stable diagnostic');

$changedReceiptBody = $receipt;
foreach (['status','service_id','receipt_sha256','scientific_validation','canonical_promotion','persistence','execution_authorization'] as $field) unset($changedReceiptBody[$field]);
$changedReceiptBody['optional_unresolved_request_ids'] = ['OPTIONAL-74'];
$changedReceiptBody['optional_unused_request_ids'] = ['OPTIONAL-74'];
$changedReceipt = $changedReceiptBody + [
    'status' => 'EVIDENCE_SNAPSHOT_ACCEPTED',
    'service_id' => 'AL-AR04-272-73',
    'receipt_sha256' => hash('sha256', MemoryRepository::encodeCanonical($changedReceiptBody)),
    'scientific_validation' => 'NOT_PERFORMED',
    'canonical_promotion' => 'NOT_PROMOTED',
    'persistence' => 'NOT_ATTEMPTED',
    'execution_authorization' => 'NOT_AUTHORIZED',
];
$changedManifestOnly = $request;
$changedManifestOnly['binding_receipt'] = $changedReceipt;
$changedManifestOnlyResult = $service->persist($changedManifestOnly);
al27274Check($changedManifestOnlyResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'manifest cannot change independently of an unchanged DID');
al27274Check($changedManifestOnlyResult['diagnostics']['code'] === 'DID_PROVENANCE_CONTENT_CONFLICT', 'manifest-only change has stable provenance conflict');

$badReceiptRequest = $request;
$badReceiptRequest['binding_receipt']['receipt_sha256'] = str_repeat('0', 64);
$badReceipt = $service->persist($badReceiptRequest);
al27274Check($badReceipt['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'tampered receipt is rejected');
al27274Check($badReceipt['diagnostics']['code'] === 'DID_PROVENANCE_RECEIPT_DIGEST_MISMATCH', 'receipt tampering has stable diagnostic');

$badDossierRequest = $request;
$badDossierRequest['dossier']['question'] = 'tampered after receipt';
$badDossierRequest['dossier_record']['content'] = $badDossierRequest['dossier'];
$badDossier = $service->persist($badDossierRequest);
al27274Check($badDossier['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'DID changed after receipt is rejected');
al27274Check($badDossier['diagnostics']['code'] === 'DID_PROVENANCE_DOSSIER_BINDING_MISMATCH', 'DID substitution has stable diagnostic');

$missingLocal = $request;
$missingLocal['local_input_relations'] = [];
$missingLocalResult = $service->persist($missingLocal);
al27274Check($missingLocalResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'missing local projection is rejected');
al27274Check($missingLocalResult['diagnostics']['code'] === 'DID_PROVENANCE_INPUT_SET_MISMATCH', 'missing local projection has stable diagnostic');

$wrongLocal = $request;
$wrongLocal['local_input_relations'][0]['node_id'] = 'NODE-WRONG';
$wrongLocalResult = $service->persist($wrongLocal);
al27274Check($wrongLocalResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'local relation node substitution is rejected');

$externalAsLocal = $request;
$externalRelation = $localRelation;
$externalRelation['relation_id'] = 'AL27274-EXTERNAL-REL';
$externalRelation['to_record_id'] = $externalRef['stable_id'];
$externalRelation['object_ref'] = $externalRef;
$externalRelation['input_content_hash'] = $externalHash;
$externalRelation['epistemic_type'] = 'SOURCE_ASSERTION';
$externalRelation['role'] = 'supporting_input';
$externalRelation['node_id'] = 'NODE-EXTERNAL';
$externalAsLocal['local_input_relations'] = [$localRelation, $externalRelation];
$externalAsLocalResult = $service->persist($externalAsLocal);
al27274Check($externalAsLocalResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'external ObjectRef cannot enter SQL input relation list');
al27274Check($externalAsLocalResult['diagnostics']['code'] === 'DID_PROVENANCE_EXTERNAL_RELATION_FORBIDDEN', 'external relation boundary has stable diagnostic');

$dossier2 = al27274Dossier($localRef, $localHash, $externalRef, $externalHash, 2);
$dossier2['question'] = 'Revised candidate question with same exact source revisions';
$receipt2 = al27274Receipt($dossier2, $bindings);
$localRelation2 = $localRelation;
$localRelation2['relation_id'] = 'AL27274-LOCAL-REL-R2';
$request2 = al27274Request($dossier2, $receipt2, 'AL27274-LOCAL-INPUT', 'AL27274-MANIFEST-1', 1, 1, 'AL27274-MANIFEST-LINK-R2', $localRelation2);
$revised = $service->persist($request2);
al27274Check($revised['status'] === 'DID_PROVENANCE_PERSISTED', 'DID and manifest advance together');
al27274Check($revised['dossier_ref']['revision_id'] === 2, 'DID second revision is exact');
al27274Check($revised['manifest_ref']['revision_id'] === 2, 'manifest second revision is exact');
al27274Check($revised['repository_status'] === 'REVISED', 'dual-record revision outcome is explicit');
al27274Check($memory->getRecord('AL27274-DID-1', 1)['content_hash'] === $did['content_hash'], 'historical DID revision remains immutable');
al27274Check($memory->getRecord('AL27274-MANIFEST-1', 1)['content_hash'] === $manifest['content_hash'], 'historical manifest revision remains immutable');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_relations WHERE relation_type='derived_insight_has_provenance_manifest'")->fetchColumn() === 2, 'one historical provenance relation is retained per DID revision');

$dossier3 = al27274Dossier($localRef, $localHash, $externalRef, $externalHash, 3);
$dossier3['question'] = 'Third revision must reject stale manifest concurrency token';
$receipt3 = al27274Receipt($dossier3, $bindings);
$localRelation3 = $localRelation;
$localRelation3['relation_id'] = 'AL27274-LOCAL-REL-R3';
$newManifestIdRequest = al27274Request($dossier3, $receipt3, 'AL27274-LOCAL-INPUT', 'AL27274-MANIFEST-OTHER', 2, 1, 'AL27274-MANIFEST-LINK-OTHER', $localRelation3);
$newManifestIdResult = $service->persist($newManifestIdRequest);
al27274Check($newManifestIdResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'manifest stable identity cannot change across DID revisions');
al27274Check($newManifestIdResult['diagnostics']['code'] === 'DID_PROVENANCE_MANIFEST_IDENTITY_CONFLICT', 'manifest identity substitution has stable diagnostic');
al27274Check($memory->getRecord('AL27274-MANIFEST-OTHER', 1) === null, 'alternate manifest identity leaves no shadow manifest');

$stale = al27274Request($dossier3, $receipt3, 'AL27274-LOCAL-INPUT', 'AL27274-MANIFEST-1', 2, 0, 'AL27274-MANIFEST-LINK-STALE', $localRelation3);
$staleResult = $service->persist($stale);
al27274Check($staleResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'stale manifest expected version rejects the complete operation');
al27274Check($staleResult['diagnostics']['code'] === 'DID_PROVENANCE_CONTENT_CONFLICT' || $staleResult['diagnostics']['code'] === 'DID_PROVENANCE_STALE_MANIFEST_REVISION', 'stale manifest conflict is explicit');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions WHERE record_id='AL27274-DID-1'")->fetchColumn() === 2, 'failed dual-version write leaves DID history unchanged');
al27274Check((int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions WHERE record_id='AL27274-MANIFEST-1'")->fetchColumn() === 2, 'failed dual-version write leaves manifest history unchanged');

$rollbackDossier = al27274Dossier($localRef, $localHash, $externalRef, $externalHash, 1);
$rollbackDossier['dossier_id'] = 'DID-74-ROLLBACK';
$rollbackDossier['question'] = 'Injected manifest relation rollback';
$rollbackReceipt = al27274Receipt($rollbackDossier, $bindings);
$rollbackRequest = al27274Request($rollbackDossier, $rollbackReceipt, 'AL27274-LOCAL-INPUT', 'AL27274-MANIFEST-ROLLBACK', null, null, 'AL27274-MANIFEST-LINK-ROLLBACK', $localRelation);
$rollbackRequest['dossier_record']['record_id'] = 'AL27274-DID-ROLLBACK';
$rollbackRequest['dossier_record']['logical_key'] = 'did-74-rollback';
$rollbackRequest['manifest_record']['logical_key'] = 'did-74-rollback-provenance';
$rollbackRequest['local_input_relations'][0]['relation_id'] = 'AL27274-LOCAL-REL-ROLLBACK';
$pdo->exec("CREATE TRIGGER al27274_fail_manifest_link BEFORE INSERT ON memory_relations
            WHEN NEW.relation_type='derived_insight_has_provenance_manifest'
            BEGIN SELECT RAISE(ABORT, 'AL27274_INJECTED_MANIFEST_LINK_FAILURE'); END");
$beforeRollback = [
    (int) $pdo->query("SELECT COUNT(*) FROM memory_records")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_relations")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_events")->fetchColumn(),
];
$rollbackResult = $service->persist($rollbackRequest);
al27274Check($rollbackResult['status'] === 'DID_PROVENANCE_PERSISTENCE_REJECTED', 'manifest relation failure rejects persistence');
$afterRollback = [
    (int) $pdo->query("SELECT COUNT(*) FROM memory_records")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_record_versions")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_relations")->fetchColumn(),
    (int) $pdo->query("SELECT COUNT(*) FROM memory_events")->fetchColumn(),
];
al27274Check($afterRollback === $beforeRollback, 'manifest relation failure rolls back both records, versions and events');
al27274Check($memory->getRecord('AL27274-DID-ROLLBACK', 1) === null, 'rolled-back DID is absent');
al27274Check($memory->getRecord('AL27274-MANIFEST-ROLLBACK', 1) === null, 'rolled-back manifest is absent');
$pdo->exec("DROP TRIGGER al27274_fail_manifest_link");

echo "AL-272-74: 67 assertions authored; execution status NOT_RUN.\n";
