<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\EvidenceSnapshotIntegrationService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27273Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-73 TEST FAIL: ' . $message);
}

function al27273Ref(string $owner = 'owner_a', string $id = 'SOURCE-1', int $revision = 1): array
{
    return ['owner_id' => $owner, 'object_type' => 'evidence_record', 'stable_id' => $id, 'revision_id' => $revision];
}

function al27273Dossier(array $ref, array $content, string $epistemic = 'OBSERVATION'): array
{
    $hash = hash('sha256', MemoryRepository::encodeCanonical($content));
    return [
        'dossier_schema_version' => '1.0.0',
        'content_hash_algorithm' => 'sha256',
        'dossier_id' => 'DID-73-1',
        'dossier_revision' => 1,
        'inputs' => [[
            'input_id' => 'INPUT-1',
            'object_ref' => $ref,
            'content_hash' => $hash,
            'epistemic_type' => $epistemic,
            'role' => 'premise',
        ]],
        'nodes' => [[
            'node_id' => 'NODE-INPUT-1',
            'node_type' => 'persisted_input',
            'epistemic_type' => $epistemic,
            'object_ref' => $ref,
            'content_hash' => $hash,
            'schema_version' => '1.0.0',
        ], [
            'node_id' => 'NODE-CANDIDATE-1',
            'node_type' => 'candidate_explanation',
            'epistemic_type' => 'DERIVED_INSIGHT_CANDIDATE',
            'candidate_local' => true,
            'schema_version' => '1.0.0',
        ]],
    ];
}

function al27273Batch(array $requests, string $batchId = 'BATCH-73'): array
{
    $originalRequests = [];
    $manifest = [];
    $groups = [];
    foreach ($requests as $request) {
        $entry = [
            'request_id' => $request['request_id'],
            'required' => $request['required'],
            'object_ref' => $request['object_ref'],
        ];
        if (array_key_exists('expected_content_hash', $request) && $request['expected_content_hash'] !== null) {
            $entry['expected_content_hash'] = $request['expected_content_hash'];
        }
        $originalRequests[] = $entry;
        $canonicalRef = MemoryRepository::encodeCanonical($request['object_ref']);
        $key = hash('sha256', $canonicalRef);
        $manifest[] = [
            'request_id' => $request['request_id'],
            'required' => $request['required'],
            'object_ref' => $request['object_ref'],
            'object_key' => $key,
            'expected_content_hash' => $request['expected_content_hash'] ?? null,
        ];
        if (!isset($groups[$key])) {
            $groups[$key] = [
                'object_key' => $key,
                'requested_ref' => $request['object_ref'],
                'status' => $request['fixture_status'] ?? 'RESOLVED',
                'content' => $request['fixture_content'] ?? ['value' => 'source-content'],
                'metadata' => ['fixture_owner' => $request['object_ref']['owner_id']],
                'diagnostics' => [],
            ];
        }
    }

    usort($manifest, static fn(array $a, array $b): int => strcmp($a['request_id'], $b['request_id']));
    ksort($groups, SORT_STRING);
    $objects = [];
    foreach ($groups as $key => $group) {
        $status = $group['status'];
        $object = [
            'object_key' => $key,
            'requested_ref' => $group['requested_ref'],
            'status' => $status,
            'diagnostics' => $status === 'RESOLVED' ? [] : ['FIXTURE_' . $status],
            'metadata' => $group['metadata'],
            'content_bytes' => 0,
        ];
        if ($status === 'RESOLVED') {
            $object['resolved_ref'] = $group['requested_ref'];
            $object['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($group['content']));
            $object['content'] = $group['content'];
            $object['content_bytes'] = strlen(MemoryRepository::encodeCanonical($group['content']));
        }
        $objects[] = $object;
    }

    $requestResults = [];
    $allResolved = true;
    $requiredComplete = true;
    foreach ($manifest as $entry) {
        $key = $entry['object_key'];
        $object = $groups[$key];
        $status = $object['status'];
        $actualHash = null;
        if ($status === 'RESOLVED') {
            $actualHash = hash('sha256', MemoryRepository::encodeCanonical($object['content']));
            if ($entry['expected_content_hash'] !== null && !hash_equals($entry['expected_content_hash'], $actualHash)) {
                $status = 'EXPECTED_HASH_MISMATCH';
            }
        }
        if ($status !== 'RESOLVED') {
            $allResolved = false;
            if ($entry['required']) $requiredComplete = false;
        }
        $result = [
            'request_id' => $entry['request_id'],
            'required' => $entry['required'],
            'object_key' => $key,
            'status' => $status,
            'diagnostics' => $status === 'RESOLVED' ? [] : ['FIXTURE_' . $status],
        ];
        if ($entry['expected_content_hash'] !== null) $result['expected_content_hash'] = $entry['expected_content_hash'];
        if ($actualHash !== null) $result['actual_content_hash'] = $actualHash;
        $requestResults[] = $result;
    }

    $status = !$requiredComplete ? 'INCOMPLETE_REQUIRED_FAILURES'
        : (!$allResolved ? 'COMPLETE_WITH_OPTIONAL_FAILURES' : 'COMPLETE');
    $requestEnvelope = [
        'batch_id' => $batchId,
        'batch_revision' => 1,
        'snapshot_id' => 'SNAPSHOT-73',
        'requests' => $originalRequests,
    ];
    $includedBytes = 0;
    foreach ($objects as $object) if ($object['status'] === 'RESOLVED') $includedBytes += $object['content_bytes'];
    $body = [
        'policy_version' => '1.0.0',
        'batch_ref' => ['batch_id' => $batchId, 'batch_revision' => 1, 'snapshot_id' => 'SNAPSHOT-73'],
        'consistency_model' => 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER',
        'status' => $status,
        'all_requested_resolved' => $allResolved,
        'required_set_complete' => $requiredComplete,
        'request_manifest' => $manifest,
        'request_results' => $requestResults,
        'object_results' => $objects,
        'resource_usage' => [
            'request_bytes' => strlen(MemoryRepository::encodeCanonical($requestEnvelope)),
            'request_count' => count($manifest),
            'unique_object_count' => count($objects),
            'included_content_bytes' => $includedBytes,
            'max_request_bytes' => 1048576,
            'max_requests' => 256,
            'max_unique_objects' => 256,
            'max_content_bytes' => 16777216,
        ],
        'diagnostics' => [],
    ];
    return $body + [
        'service_id' => 'AL-AR04-272-72',
        'snapshot_sha256' => hash('sha256', MemoryRepository::encodeCanonical($body)),
        'scientific_validation' => 'NOT_PERFORMED',
        'canonical_promotion' => 'NOT_PROMOTED',
        'execution_authorization' => 'NOT_AUTHORIZED',
    ];
}

function al27273Reseal(array $batch): array
{
    $body = $batch;
    foreach (['service_id', 'snapshot_sha256', 'scientific_validation', 'canonical_promotion', 'execution_authorization'] as $field) unset($body[$field]);
    $batch['snapshot_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
    return $batch;
}

$service = new EvidenceSnapshotIntegrationService();
$ref = al27273Ref();
$content = ['observation' => 'measured value', 'unit' => 'm'];
$dossier = al27273Dossier($ref, $content);
$hash = $dossier['inputs'][0]['content_hash'];
$batch = al27273Batch([[
    'request_id' => 'REQ-1',
    'required' => true,
    'object_ref' => $ref,
    'expected_content_hash' => $hash,
    'fixture_content' => $content,
]]);
$dossierBefore = $dossier;
$batchBefore = $batch;
$accepted = $service->verifyAndBind($dossier, $batch);
al27273Check($accepted['status'] === 'EVIDENCE_SNAPSHOT_ACCEPTED', 'exact batch source binds to DID input');
al27273Check(count($accepted['bindings']) === 1, 'one input produces one binding receipt row');
al27273Check($accepted['bindings'][0]['request_id'] === 'REQ-1', 'exact request identity is retained');
al27273Check($accepted['bindings'][0]['node_id'] === 'NODE-INPUT-1', 'exact persisted node is retained');
al27273Check($accepted['bindings'][0]['epistemic_type'] === 'OBSERVATION', 'epistemic type is preserved');
al27273Check($accepted['batch_snapshot_sha256'] === $batch['snapshot_sha256'], 'exact batch digest is pinned');
al27273Check($accepted['dossier_ref']['dossier_content_sha256'] === hash('sha256', MemoryRepository::encodeCanonical($dossier)), 'receipt pins the complete immutable DID envelope');
al27273Check($accepted['consistency_model'] === 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER', 'non-atomic consistency boundary is retained');
al27273Check($accepted['scientific_validation'] === 'NOT_PERFORMED', 'integrity gate does not claim scientific validation');
al27273Check($accepted['persistence'] === 'NOT_ATTEMPTED', 'verification does not persist dossier or receipt');
al27273Check($accepted['execution_authorization'] === 'NOT_AUTHORIZED', 'verification does not authorize execution');
al27273Check($dossier === $dossierBefore && $batch === $batchBefore, 'both input arrays remain unchanged');
$receiptBody = array_diff_key($accepted, array_flip(['status', 'service_id', 'receipt_sha256', 'scientific_validation', 'canonical_promotion', 'persistence', 'execution_authorization']));
al27273Check(hash('sha256', MemoryRepository::encodeCanonical($receiptBody)) === $accepted['receipt_sha256'], 'receipt digest recomputes from body');
al27273Check($service->verifyAndBind($dossier, $batch)['receipt_sha256'] === $accepted['receipt_sha256'], 'identical immutable inputs produce deterministic receipt digest');

$optionalRef = al27273Ref('owner_b', 'OPTIONAL-1');
$optionalBatch = al27273Batch([
    ['request_id' => 'REQ-1', 'required' => true, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
    ['request_id' => 'REQ-OPTIONAL', 'required' => false, 'object_ref' => $optionalRef, 'fixture_status' => 'OBJECT_NOT_FOUND'],
]);
$optionalAccepted = $service->verifyAndBind($dossier, $optionalBatch);
al27273Check($optionalAccepted['status'] === 'EVIDENCE_SNAPSHOT_ACCEPTED', 'unrelated optional failure does not block required DID inputs');
al27273Check($optionalAccepted['optional_unresolved_request_ids'] === ['REQ-OPTIONAL'], 'optional unresolved request remains visible');
al27273Check($optionalAccepted['optional_unused_request_ids'] === ['REQ-OPTIONAL'], 'optional unrelated request is explicitly unused');

$bad = $batch;
$bad['service_id'] = 'AL-OTHER';
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'wrong batch service is rejected');
$bad = $batch;
$bad['policy_version'] = '9.0.0';
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'unsupported batch policy is rejected');
$bad = $batch;
$bad['consistency_model'] = 'ATOMIC_GLOBAL';
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'false global atomicity claim is rejected');
$bad = $batch;
$bad['unexpected'] = true;
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'unknown batch envelope field is rejected');
$bad = $batch;
$bad['request_manifest'][0]['object_ref']['revision_id'] = 2;
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'modified body with old digest is rejected');
$bad = $batch;
$bad['snapshot_sha256'] = str_repeat('z', 64);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'malformed batch digest is rejected');
$bad = $batch;
$bad['request_manifest'] = 'not-a-list';
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'non-list request manifest is rejected even with a recomputed digest');

$bad = $dossier;
$bad['inputs'][0]['content_hash'] = str_repeat('0', 64);
$bad['nodes'][0]['content_hash'] = str_repeat('0', 64);
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'internally consistent but externally wrong DID hash is rejected');

$bad = $batch;
$bad['object_results'][0]['content']['observation'] = 'tampered value';
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'content tampering is detected after snapshot reseal');

$bad = $batch;
$bad['request_manifest'][0]['expected_content_hash'] = str_repeat('0', 64);
$bad = al27273Reseal($bad);
$bad['request_results'][0]['expected_content_hash'] = str_repeat('0', 64);
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'caller expected hash must equal dossier input hash');

$bad = $batch;
$bad['request_results'][0]['actual_content_hash'] = str_repeat('0', 64);
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'request actual hash must agree with owner object hash');

$bad = $batch;
$bad['object_results'][0]['resolved_ref']['revision_id'] = 2;
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'resolved revision substitution is rejected');

$bad = $batch;
$bad['object_results'][0]['status'] = 'OBJECT_NOT_FOUND';
unset($bad['object_results'][0]['resolved_ref'], $bad['object_results'][0]['content_hash'], $bad['object_results'][0]['content']);
$bad['object_results'][0]['content_bytes'] = 0;
$bad['request_results'][0]['status'] = 'OBJECT_NOT_FOUND';
unset($bad['request_results'][0]['actual_content_hash']);
$bad['status'] = 'INCOMPLETE_REQUIRED_FAILURES';
$bad['all_requested_resolved'] = false;
$bad['required_set_complete'] = false;
$bad['resource_usage']['included_content_bytes'] = 0;
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'required unresolved source is rejected');

$bad = $dossier;
$bad['nodes'] = [$dossier['nodes'][1]];
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'missing persisted input node is rejected');
$bad = $dossier;
$duplicateNode = $bad['nodes'][0];
$duplicateNode['node_id'] = 'NODE-INPUT-ALIAS';
$bad['nodes'][] = $duplicateNode;
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'ambiguous duplicate node mapping is rejected');
$bad = $dossier;
$bad['nodes'][0]['content_hash'] = str_repeat('0', 64);
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'node hash mismatch is rejected');
$bad = $dossier;
$bad['nodes'][0]['epistemic_type'] = 'SOURCE_ASSERTION';
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'node epistemic type mismatch is rejected');
$bad = $dossier;
$bad['nodes'][0]['object_ref']['revision_id'] = 2;
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'node exact revision mismatch is rejected');

$otherRequired = al27273Batch([
    ['request_id' => 'REQ-1', 'required' => true, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
    ['request_id' => 'REQ-EXTRA', 'required' => true, 'object_ref' => $optionalRef, 'expected_content_hash' => hash('sha256', MemoryRepository::encodeCanonical(['value' => 'source-content']))],
]);
al27273Check($service->verifyAndBind($dossier, $otherRequired)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'required request unused by DID is rejected');

$onlyOptional = al27273Batch([
    ['request_id' => 'REQ-1', 'required' => false, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
    ['request_id' => 'REQ-REQUIRED', 'required' => true, 'object_ref' => $optionalRef, 'expected_content_hash' => hash('sha256', MemoryRepository::encodeCanonical(['value' => 'source-content']))],
]);
al27273Check($service->verifyAndBind($dossier, $onlyOptional)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'optional request cannot satisfy required DID input');

$duplicateRequests = al27273Batch([
    ['request_id' => 'REQ-1', 'required' => true, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
    ['request_id' => 'REQ-2', 'required' => true, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
]);
al27273Check($service->verifyAndBind($dossier, $duplicateRequests)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'two required aliases for one DID input are ambiguous');

$bad = $dossier;
$bad['dossier_schema_version'] = '9.0.0';
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'unsupported DID schema is rejected');

$unmatched = al27273Dossier(al27273Ref('owner_z', 'OTHER'), ['value' => 'other']);
al27273Check($service->verifyAndBind($unmatched, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'DID input without exact required batch request is rejected');

$duplicateInput = $dossier;
$duplicateInput['inputs'][] = $dossier['inputs'][0];
$duplicateInput['nodes'][] = [
    'node_id' => 'NODE-INPUT-2',
    'node_type' => 'persisted_input',
    'epistemic_type' => 'OBSERVATION',
    'object_ref' => $ref,
    'content_hash' => $hash,
    'schema_version' => '1.0.0',
];
al27273Check($service->verifyAndBind($duplicateInput, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'duplicate exact DID input is rejected');

$failedOptional = al27273Batch([
    ['request_id' => 'REQ-1', 'required' => true, 'object_ref' => $ref, 'expected_content_hash' => $hash, 'fixture_content' => $content],
    ['request_id' => 'REQ-OPTIONAL', 'required' => false, 'object_ref' => $optionalRef, 'fixture_status' => 'OWNER_UNAVAILABLE'],
]);
al27273Check($service->verifyAndBind($dossier, $failedOptional)['status'] === 'EVIDENCE_SNAPSHOT_ACCEPTED', 'unavailable unrelated optional owner does not become dossier evidence');

$bad = $batch;
$bad['request_results'][0]['object_key'] = str_repeat('f', 64);
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'request-to-object key mismatch is rejected');

$bad = $batch;
$bad['resource_usage']['included_content_bytes']++;
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'resource accounting mismatch is rejected');

$bad = $batch;
$bad['status'] = 'COMPLETE_WITH_OPTIONAL_FAILURES';
$bad['all_requested_resolved'] = false;
$bad = al27273Reseal($bad);
al27273Check($service->verifyAndBind($dossier, $bad)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'aggregate status and result flags must agree');

$bad = $dossier;
$bad['nodes'][0]['candidate_local'] = true;
al27273Check($service->verifyAndBind($bad, $batch)['status'] === 'EVIDENCE_SNAPSHOT_REJECTED', 'task-local node cannot simultaneously claim a persisted ObjectRef');

al27273Check($accepted['persistence'] === 'NOT_ATTEMPTED', 'accepted binding receipt remains non-persistent');
al27273Check(!array_key_exists('content', $accepted['bindings'][0]), 'receipt does not mirror source payload');
al27273Check($accepted['canonical_promotion'] === 'NOT_PROMOTED', 'receipt does not promote canonical knowledge');
al27273Check(count($accepted['diagnostics']) === 0, 'accepted receipt contains no unresolved diagnostics');

echo "AL-272-73: 50 assertions authored; execution status NOT_RUN.\n";
