<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ProvenanceRevalidationService;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Ownership\MemoryCoreOwnerObjectAdapter;
use IThink\AgiPhp\Ownership\OwnerAdapterRegistry;
use IThink\AgiPhp\Ownership\OwnerObjectAdapterInterface;

function al27275Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-75 TEST FAIL: ' . $message);
}

final class AL27275FakeAdapter implements OwnerObjectAdapterInterface
{
    public array $responses = [];
    public array $received = [];
    public function ownerId(): string { return 'AL-050'; }
    public function resolve(array $objectRef): array
    {
        $this->received[] = $objectRef;
        $entry = $this->responses[$objectRef['stable_id']] ?? ['status' => 'OBJECT_NOT_FOUND'];
        $status = $entry['status'] ?? 'OBJECT_NOT_FOUND';
        $base = [
            'status' => $status,
            'owner_id' => $this->ownerId(),
            'requested_ref' => $objectRef,
            'metadata' => $entry['metadata'] ?? [],
            'diagnostics' => $entry['diagnostics'] ?? [],
        ];
        if ($status === 'RESOLVED') {
            $base['resolved_ref'] = $objectRef;
            $base['content_hash'] = $entry['content_hash'];
            $base['content'] = $entry['content'] ?? ['payload' => 'transient-source-payload'];
        }
        return $base;
    }
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-75 TEST FAIL: schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);

$local = $memory->storeRecord([
    'record_id' => 'AL27275-LOCAL-SOURCE', 'namespace' => 'al27275-fixtures',
    'record_type' => 'source_evidence', 'logical_key' => 'local-source',
    'title' => 'Local exact source fixture',
    'content' => ['observation' => 'original local evidence'],
    'status' => 'active', 'created_by' => 'al27275-test',
]);
$localHash = $local['content_hash'];
$memory->reviseRecord('AL27275-LOCAL-SOURCE', ['observation' => 'newer local evidence'], 'source_revision_2', 'al27275-test', 'active');

$fake = new AL27275FakeAdapter();
$externalRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-EXTERNAL-1', 'revision_id' => 3];
$externalContent = ['payload' => 'external-source-v3'];
$externalHash = hash('sha256', MemoryRepository::encodeCanonical($externalContent));
$fake->responses['AL27275-EXTERNAL-1'] = [
    'status' => 'RESOLVED', 'content_hash' => $externalHash, 'content' => $externalContent,
    'metadata' => ['current_revision_id' => 3, 'lifecycle_status' => 'active'],
];
$registry = new OwnerAdapterRegistry([new MemoryCoreOwnerObjectAdapter($memory), $fake]);
$service = new ProvenanceRevalidationService($memory, $registry);

function al27275Binding(array $ref, string $hash, string $suffix): array
{
    return [
        'input_id' => 'INPUT-' . $suffix,
        'request_id' => 'REQUEST-' . $suffix,
        'object_key' => hash('sha256', MemoryRepository::encodeCanonical($ref)),
        'object_ref' => $ref,
        'node_id' => 'NODE-' . $suffix,
        'epistemic_type' => 'SOURCE_ASSERTION',
        'role' => 'supporting_input',
        'content_hash' => $hash,
    ];
}

function al27275StoreManifest(MemoryRepository $memory, string $id, array $bindings): array
{
    $batchRef = ['batch_id' => 'BATCH-' . $id, 'batch_revision' => 1, 'snapshot_id' => 'SNAPSHOT-' . $id];
    $batchHash = hash('sha256', 'batch:' . $id);
    $dossierRef = [
        'owner_id' => 'memory_core',
        'object_type' => 'derived_insight_dossier',
        'stable_id' => 'DID-' . $id,
        'revision_id' => 1,
        'content_hash' => hash('sha256', 'dossier:' . $id),
    ];
    $receiptBody = [
        'policy_version' => '1.0.0',
        'batch_ref' => $batchRef,
        'batch_snapshot_sha256' => $batchHash,
        'consistency_model' => 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER',
        'dossier_ref' => [
            'dossier_id' => $dossierRef['stable_id'],
            'dossier_revision' => 1,
            'dossier_schema_version' => '1.0.0',
            'content_hash_algorithm' => 'sha256',
            'dossier_content_sha256' => $dossierRef['content_hash'],
        ],
        'bindings' => $bindings,
        'required_request_count' => count($bindings),
        'bound_input_count' => count($bindings),
        'optional_unresolved_request_ids' => [],
        'optional_unused_request_ids' => [],
        'diagnostics' => [],
    ];
    $receiptHash = hash('sha256', MemoryRepository::encodeCanonical($receiptBody));
    $receipt = $receiptBody + [
        'status' => 'EVIDENCE_SNAPSHOT_ACCEPTED',
        'service_id' => 'AL-AR04-272-73',
        'receipt_sha256' => $receiptHash,
        'scientific_validation' => 'NOT_PERFORMED',
        'canonical_promotion' => 'NOT_PROMOTED',
        'persistence' => 'NOT_ATTEMPTED',
        'execution_authorization' => 'NOT_AUTHORIZED',
    ];
    $manifest = [
        'manifest_schema_version' => '1.0.0',
        'manifest_id' => $id,
        'manifest_revision' => 1,
        'dossier_ref' => $dossierRef,
        'dossier_content_hash' => $dossierRef['content_hash'],
        'batch_ref' => $batchRef,
        'batch_snapshot_sha256' => $batchHash,
        'binding_receipt' => $receipt,
        'binding_receipt_sha256' => $receiptHash,
        'consistency_model' => 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER',
        'inputs' => $bindings,
        'optional_unresolved_request_ids' => [],
        'optional_unused_request_ids' => [],
        'created_by' => 'al27275-test',
        'change_reason' => 'fixture',
    ];
    $memory->storeRecord([
        'record_id' => $id,
        'namespace' => 'al27275-fixtures',
        'record_type' => 'derived_insight_provenance_manifest',
        'logical_key' => 'manifest:' . $id,
        'title' => 'AL-272-75 manifest fixture ' . $id,
        'content' => $manifest,
        'status' => 'candidate',
        'created_by' => 'al27275-test',
    ]);
    return [
        'owner_id' => 'memory_core',
        'object_type' => 'derived_insight_provenance_manifest',
        'stable_id' => $id,
        'revision_id' => 1,
    ];
}

function al27275Request(array $manifestRef, string $assessmentId, string $timestamp = '2026-12-22T12:00:00Z'): array
{
    return [
        'manifest_ref' => $manifestRef,
        'assessment_id' => $assessmentId,
        'namespace' => 'al27275-assessments',
        'assessed_at' => $timestamp,
        'actor_id' => 'al27275-reviewer',
    ];
}

$localRef = ['owner_id' => 'memory_core', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-LOCAL-SOURCE', 'revision_id' => 1];
$localBinding = al27275Binding($localRef, $localHash, 'LOCAL');
$externalBinding = al27275Binding($externalRef, $externalHash, 'EXTERNAL');
$manifestRef = al27275StoreManifest($memory, 'AL27275-MANIFEST-MIXED', [$localBinding, $externalBinding]);
$manifestBefore = $memory->getRecord($manifestRef['stable_id'], 1);
$localBefore = $memory->getRecord($localRef['stable_id'], 1);

$result = $service->assess(al27275Request($manifestRef, 'AL27275-ASSESSMENT-1'));
al27275Check($result['status'] === 'PROVENANCE_REVALIDATION_ASSESSMENT_PERSISTED', 'assessment is persisted');
al27275Check($result['aggregate_status'] === 'SOURCE_SET_CHANGED', 'newer owner head is reported without replacing pinned revision');
al27275Check($result['repository_status'] === 'CREATED', 'first assessment record is created');
$assessment = $memory->getRecord('AL27275-ASSESSMENT-1', 1);
al27275Check($assessment['record_type'] === 'source_provenance_assessment', 'assessment has dedicated Memory Core record type');
al27275Check($assessment['lifecycle_status'] === 'candidate', 'assessment remains candidate');
$sourceByStableId = [];
foreach ($assessment['content']['sources'] as $sourceAssessment) {
    $sourceByStableId[$sourceAssessment['object_ref']['stable_id']] = $sourceAssessment;
}
al27275Check($sourceByStableId['AL27275-LOCAL-SOURCE']['status'] === 'SOURCE_REVISION_SUPERSEDED', 'local source reports superseded pinned revision');
al27275Check($sourceByStableId['AL27275-EXTERNAL-1']['status'] === 'SOURCE_REVISION_CURRENT', 'external source reports current pinned revision');
al27275Check($sourceByStableId['AL27275-LOCAL-SOURCE']['current_revision_id'] === 2, 'current revision is explicit and exact');
al27275Check(!array_key_exists('content', $assessment['content']['sources'][0]), 'assessment does not persist resolved source payload');
al27275Check($assessment['content']['manifest_ref'] === $manifestRef, 'assessment pins exact manifest reference');
al27275Check($assessment['content']['manifest_content_sha256'] === $manifestBefore['content_hash'], 'assessment pins exact manifest hash');
al27275Check($assessment['content']['batch_snapshot_sha256'] === $manifestBefore['content']['batch_snapshot_sha256'] ?? false, 'batch snapshot digest is retained');
al27275Check(count($fake->received) === 1, 'each unique external ObjectRef is resolved once');

$repeat = $service->assess(al27275Request($manifestRef, 'AL27275-ASSESSMENT-1'));
al27275Check($repeat['repository_status'] === 'UNCHANGED', 'identical assessment ID and content are idempotent');
$conflict = $service->assess(al27275Request($manifestRef, 'AL27275-ASSESSMENT-1', '2026-12-22T12:01:00Z'));
al27275Check($conflict['status'] === 'PROVENANCE_REVALIDATION_REJECTED', 'assessment ID cannot be reused for changed content');
al27275Check($conflict['diagnostics']['code'] === 'PROVENANCE_ASSESSMENT_IDENTITY_CONFLICT', 'assessment ID conflict is explicit');

$allCurrentManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-ALL-CURRENT', [$externalBinding]);
$allCurrentResult = $service->assess(al27275Request($allCurrentManifest, 'AL27275-ASSESSMENT-ALL-CURRENT'));
al27275Check($allCurrentResult['aggregate_status'] === 'ALL_PINNED_SOURCES_CURRENT', 'all exact current heads receive the all-current aggregate');

$withdrawnRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-WITHDRAWN', 'revision_id' => 1];
$withdrawnContent = ['payload' => 'withdrawn-source'];
$withdrawnHash = hash('sha256', MemoryRepository::encodeCanonical($withdrawnContent));
$fake->responses['AL27275-WITHDRAWN'] = [
    'status' => 'RESOLVED', 'content_hash' => $withdrawnHash, 'content' => $withdrawnContent,
    'metadata' => ['current_revision_id' => 1, 'lifecycle_status' => 'withdrawn'],
];
$withdrawnManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-WITHDRAWN', [al27275Binding($withdrawnRef, $withdrawnHash, 'WITHDRAWN')]);
$withdrawnResult = $service->assess(al27275Request($withdrawnManifest, 'AL27275-ASSESSMENT-WITHDRAWN'));
al27275Check($withdrawnResult['aggregate_status'] === 'SOURCE_REVOKED', 'explicit withdrawal is classified as source revoked');
al27275Check($memory->getRecord('AL27275-MANIFEST-WITHDRAWN', 1)['content_hash'] === $memory->getRecord('AL27275-MANIFEST-WITHDRAWN', 1)['content_hash'], 'historical manifest remains retrievable');

$accessRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-ACCESS', 'revision_id' => 1];
$accessContent = ['payload' => 'access-source'];
$accessHash = hash('sha256', MemoryRepository::encodeCanonical($accessContent));
$fake->responses['AL27275-ACCESS'] = ['status' => 'RESOLVED', 'content_hash' => $accessHash, 'content' => $accessContent, 'metadata' => ['lifecycle_status' => 'access_revoked']];
$accessManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-ACCESS', [al27275Binding($accessRef, $accessHash, 'ACCESS')]);
$accessResult = $service->assess(al27275Request($accessManifest, 'AL27275-ASSESSMENT-ACCESS'));
al27275Check($accessResult['aggregate_status'] === 'SOURCE_ACCESS_REVOKED', 'access revocation is distinct from source revocation');

$hashRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-HASH-MISMATCH', 'revision_id' => 1];
$differentContent = ['payload' => 'different-valid-content'];
$differentHash = hash('sha256', MemoryRepository::encodeCanonical($differentContent));
$expectedDifferentContent = ['payload' => 'expected-content'];
$expectedDifferentHash = hash('sha256', MemoryRepository::encodeCanonical($expectedDifferentContent));
$fake->responses['AL27275-HASH-MISMATCH'] = ['status' => 'RESOLVED', 'content_hash' => $differentHash, 'content' => $differentContent, 'metadata' => ['current_revision_id' => 1]];
$hashManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-HASH', [al27275Binding($hashRef, $expectedDifferentHash, 'HASH')]);
$hashResult = $service->assess(al27275Request($hashManifest, 'AL27275-ASSESSMENT-HASH'));
al27275Check($hashResult['aggregate_status'] === 'SOURCE_INTEGRITY_FAILURE', 'different valid owner hash is an integrity failure');

$badOwnerHashRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-BAD-OWNER-HASH', 'revision_id' => 1];
$badOwnerContent = ['payload' => 'actual-owner-content'];
$claimedOwnerHash = hash('sha256', MemoryRepository::encodeCanonical(['payload' => 'different-claimed-content']));
$fake->responses['AL27275-BAD-OWNER-HASH'] = [
    'status' => 'RESOLVED', 'content_hash' => $claimedOwnerHash,
    'content' => $badOwnerContent, 'metadata' => ['current_revision_id' => 1],
];
$badOwnerHashManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-BAD-OWNER-HASH', [al27275Binding($badOwnerHashRef, $claimedOwnerHash, 'BAD-OWNER-HASH')]);
$badOwnerHashResult = $service->assess(al27275Request($badOwnerHashManifest, 'AL27275-ASSESSMENT-BAD-OWNER-HASH'));
al27275Check($badOwnerHashResult['aggregate_status'] === 'SOURCE_INTEGRITY_FAILURE', 'owner hash is recomputed against returned canonical content');
al27275Check($memory->getRecord('AL27275-ASSESSMENT-BAD-OWNER-HASH', 1)['content']['sources'][0]['status'] === 'OWNER_CONTENT_INTEGRITY_FAILURE', 'adapter-supplied hash inconsistent with content is rejected');

$unavailableRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-UNAVAILABLE', 'revision_id' => 1];
$fake->responses['AL27275-UNAVAILABLE'] = ['status' => 'OWNER_UNAVAILABLE', 'diagnostics' => ['TEST_OWNER_OFFLINE']];
$unavailableManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-UNAVAILABLE', [al27275Binding($unavailableRef, hash('sha256', 'unavailable'), 'UNAVAILABLE')]);
$unavailableResult = $service->assess(al27275Request($unavailableManifest, 'AL27275-ASSESSMENT-UNAVAILABLE'));
al27275Check($unavailableResult['aggregate_status'] === 'REVALIDATION_INCOMPLETE', 'owner outage is incomplete rather than revoked');

$missingOwnerRef = ['owner_id' => 'AL-999', 'object_type' => 'source_evidence', 'stable_id' => 'NO-ADAPTER', 'revision_id' => 1];
$missingOwnerManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-NO-ADAPTER', [al27275Binding($missingOwnerRef, hash('sha256', 'missing'), 'NO-ADAPTER')]);
$missingOwnerResult = $service->assess(al27275Request($missingOwnerManifest, 'AL27275-ASSESSMENT-NO-ADAPTER'));
al27275Check($missingOwnerResult['aggregate_status'] === 'REVALIDATION_INCOMPLETE', 'unregistered owner is explicit incomplete assessment');
al27275Check($memory->getRecord('AL27275-ASSESSMENT-NO-ADAPTER', 1)['content']['sources'][0]['status'] === 'OWNER_ADAPTER_NOT_REGISTERED', 'missing adapter status is retained');

$notFoundRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-NOT-FOUND', 'revision_id' => 7];
$fake->responses['AL27275-NOT-FOUND'] = ['status' => 'OBJECT_NOT_FOUND'];
$notFoundManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-NOT-FOUND', [al27275Binding($notFoundRef, hash('sha256', 'not-found'), 'NOT-FOUND')]);
$notFoundResult = $service->assess(al27275Request($notFoundManifest, 'AL27275-ASSESSMENT-NOT-FOUND'));
al27275Check($memory->getRecord('AL27275-ASSESSMENT-NOT-FOUND', 1)['content']['sources'][0]['status'] === 'PINNED_REVISION_NOT_FOUND', 'not found is not automatically classified as revoked');

$unknownHeadRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-UNKNOWN-HEAD', 'revision_id' => 4];
$unknownHeadContent = ['payload' => 'unknown-head'];
$unknownHeadHash = hash('sha256', MemoryRepository::encodeCanonical($unknownHeadContent));
$fake->responses['AL27275-UNKNOWN-HEAD'] = ['status' => 'RESOLVED', 'content_hash' => $unknownHeadHash, 'content' => $unknownHeadContent, 'metadata' => []];
$unknownHeadManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-UNKNOWN', [al27275Binding($unknownHeadRef, $unknownHeadHash, 'UNKNOWN')]);
$unknownHeadResult = $service->assess(al27275Request($unknownHeadManifest, 'AL27275-ASSESSMENT-UNKNOWN'));
al27275Check($unknownHeadResult['aggregate_status'] === 'ALL_PINNED_REVISIONS_INTACT_CURRENT_HEAD_UNKNOWN', 'missing current head remains unknown');

$regressionRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-REGRESSION', 'revision_id' => 3];
$regressionContent = ['payload' => 'regression'];
$regressionHash = hash('sha256', MemoryRepository::encodeCanonical($regressionContent));
$fake->responses['AL27275-REGRESSION'] = ['status' => 'RESOLVED', 'content_hash' => $regressionHash, 'content' => $regressionContent, 'metadata' => ['current_revision_id' => 2]];
$regressionManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-REGRESSION', [al27275Binding($regressionRef, $regressionHash, 'REGRESSION')]);
$regressionResult = $service->assess(al27275Request($regressionManifest, 'AL27275-ASSESSMENT-REGRESSION'));
al27275Check($regressionResult['aggregate_status'] === 'OWNER_REVISION_REGRESSION', 'current revision below pinned revision is not normalized away');

$badMetadataRef = ['owner_id' => 'AL-050', 'object_type' => 'source_evidence', 'stable_id' => 'AL27275-BAD-META', 'revision_id' => 1];
$badMetadataContent = ['payload' => 'bad-metadata'];
$badMetadataHash = hash('sha256', MemoryRepository::encodeCanonical($badMetadataContent));
$fake->responses['AL27275-BAD-META'] = ['status' => 'RESOLVED', 'content_hash' => $badMetadataHash, 'content' => $badMetadataContent, 'metadata' => ['current_revision_id' => '1']];
$badMetadataManifest = al27275StoreManifest($memory, 'AL27275-MANIFEST-BAD-META', [al27275Binding($badMetadataRef, $badMetadataHash, 'BAD-META')]);
$badMetadataResult = $service->assess(al27275Request($badMetadataManifest, 'AL27275-ASSESSMENT-BAD-META'));
al27275Check($memory->getRecord('AL27275-ASSESSMENT-BAD-META', 1)['content']['sources'][0]['status'] === 'OWNER_ADAPTER_CONTRACT_VIOLATION', 'string current revision is not coerced');

$badRequest = al27275Request($manifestRef, 'AL27275-ASSESSMENT-BAD-REQUEST');
$badRequest['unexpected'] = true;
al27275Check($service->assess($badRequest)['diagnostics']['code'] === 'PROVENANCE_REVALIDATION_REQUEST_INVALID', 'unknown request fields are rejected');
$badDate = al27275Request($manifestRef, 'AL27275-ASSESSMENT-BAD-DATE', '2026-02-31T12:00:00Z');
al27275Check($service->assess($badDate)['diagnostics']['code'] === 'PROVENANCE_REVALIDATION_REQUEST_INVALID', 'impossible calendar date is rejected');

$afterManifest = $memory->getRecord($manifestRef['stable_id'], 1);
$afterLocal = $memory->getRecord($localRef['stable_id'], 1);
al27275Check($afterManifest['content_hash'] === $manifestBefore['content_hash'], 'revalidation does not mutate historical manifest');
al27275Check($afterLocal['content_hash'] === $localBefore['content_hash'], 'revalidation does not mutate pinned source revision');
al27275Check((int) $pdo->query("SELECT COUNT(*) FROM memory_relations")->fetchColumn() === 0, 'assessment does not create non-atomic relation side effects');
al27275Check((int) $pdo->query("SELECT COUNT(*) FROM memory_records WHERE record_type='source_provenance_assessment'")->fetchColumn() === 12, 'each completed revalidation creates one assessment record');
$assessmentRows = $memory->listRecords('source_provenance_assessment', null, 100);
al27275Check(count($assessmentRows) === 12, 'assessments are retrievable from existing Memory Core');
$allAssessmentJson = implode("\n", array_map(static fn(array $r): string => MemoryRepository::encodeCanonical($r['content']), $assessmentRows));
al27275Check(!str_contains($allAssessmentJson, 'external-source-v3'), 'resolved external source content is not persisted');
al27275Check(!str_contains($allAssessmentJson, 'withdrawn-source'), 'withdrawn source payload is not persisted');
al27275Check(!str_contains($allAssessmentJson, 'actual-owner-content'), 'owner integrity fixture payload is not persisted');
foreach ($assessmentRows as $assessmentRow) {
    foreach ($assessmentRow['content']['sources'] as $sourceRow) {
        al27275Check(!array_key_exists('content', $sourceRow), 'assessment source rows never contain owner payloads');
    }
}
al27275Check($result['scientific_validation'] === 'NOT_PERFORMED', 'assessment does not claim scientific validation');
al27275Check($result['canonical_promotion'] === 'NOT_PROMOTED', 'assessment does not promote canonical knowledge');
al27275Check($result['execution_authorization'] === 'NOT_AUTHORIZED', 'assessment does not authorize execution');

echo "AL-272-75: 44 assertions authored; execution status NOT_RUN.\n";
