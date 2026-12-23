<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Ownership\OwnerAdapterRegistry;
use IThink\AgiPhp\Ownership\OwnerObjectAdapterInterface;
use IThink\AgiPhp\Ownership\OwnerResolutionBatchService;

function al27272Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-72 TEST FAIL: ' . $message);
}

final class AL27272FakeAdapter implements OwnerObjectAdapterInterface
{
    public array $calls = [];
    public array $responses = [];
    private string $owner;

    public function __construct(string $owner) { $this->owner = $owner; }
    public function ownerId(): string { return $this->owner; }

    public function resolve(array $objectRef): array
    {
        $this->calls[] = $objectRef;
        $configured = $this->responses[$objectRef['stable_id']] ?? null;
        if ($configured === 'THROW') throw new RuntimeException('private exception detail');
        $status = is_array($configured) ? ($configured['status'] ?? 'RESOLVED') : 'RESOLVED';
        $base = [
            'status' => $status,
            'owner_id' => $this->owner,
            'requested_ref' => $objectRef,
            'metadata' => ['adapter_fixture' => $this->owner, 'fixture_revision' => $objectRef['revision_id']],
            'diagnostics' => $status === 'RESOLVED' ? [] : ['FIXTURE_' . $status],
        ];
        if ($status !== 'RESOLVED') return $base;
        $content = is_array($configured) && is_array($configured['content'] ?? null)
            ? $configured['content']
            : ['owner' => $this->owner, 'stable_id' => $objectRef['stable_id'], 'value' => 'fixture'];
        $base['resolved_ref'] = $objectRef;
        $base['content_hash'] = hash('sha256', MemoryRepository::encodeCanonical($content));
        $base['content'] = $content;
        return $base;
    }
}

function al27272Ref(string $owner, string $id, int $revision = 1, bool $reverse = false): array
{
    $ref = ['owner_id' => $owner, 'object_type' => 'evidence_record', 'stable_id' => $id, 'revision_id' => $revision];
    return $reverse ? ['revision_id' => $revision, 'stable_id' => $id, 'object_type' => 'evidence_record', 'owner_id' => $owner] : $ref;
}

function al27272Request(array $entries, string $batchId = 'batch-1'): array
{
    return ['batch_id' => $batchId, 'batch_revision' => 1, 'snapshot_id' => 'snapshot-1', 'requests' => $entries];
}

function al27272Entry(string $id, array $ref, bool $required = true, ?string $expectedHash = null): array
{
    $entry = ['request_id' => $id, 'required' => $required, 'object_ref' => $ref];
    if ($expectedHash !== null) $entry['expected_content_hash'] = $expectedHash;
    return $entry;
}

$alpha = new AL27272FakeAdapter('owner_a');
$beta = new AL27272FakeAdapter('owner_b');
$registry = new OwnerAdapterRegistry([$beta, $alpha]);
$service = new OwnerResolutionBatchService($registry);
$refA = al27272Ref('owner_a', 'A-1');
$refB = al27272Ref('owner_b', 'B-1');

$completeRequest = al27272Request([
    al27272Entry('req-a', $refA),
    al27272Entry('req-b', $refB),
]);
$complete = $service->resolveBatch($completeRequest);
al27272Check($complete['status'] === 'COMPLETE', 'all exact owner references resolve');
al27272Check($complete['all_requested_resolved'] === true, 'all-requested flag is true');
al27272Check($complete['required_set_complete'] === true, 'required-set flag is true');
al27272Check(count($alpha->calls) === 1 && count($beta->calls) === 1, 'each unique owner object is resolved once');
al27272Check(count($complete['object_results']) === 2, 'two distinct object results are retained');
al27272Check(strlen($complete['snapshot_sha256']) === 64, 'snapshot digest is SHA-256');
$body = array_diff_key($complete, array_flip(['service_id', 'snapshot_sha256', 'scientific_validation', 'canonical_promotion', 'execution_authorization']));
al27272Check(hash('sha256', MemoryRepository::encodeCanonical($body)) === $complete['snapshot_sha256'], 'snapshot digest reproduces from body');
$repeat = $service->resolveBatch($completeRequest);
al27272Check($repeat['snapshot_sha256'] === $complete['snapshot_sha256'], 'unchanged exact request and owner responses produce deterministic digest');
al27272Check($complete['consistency_model'] === 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER', 'snapshot disclaims atomic cross-owner consistency');
al27272Check($complete['scientific_validation'] === 'NOT_PERFORMED', 'batch does not claim scientific validation');
al27272Check($complete['canonical_promotion'] === 'NOT_PROMOTED', 'batch does not promote knowledge');
al27272Check($complete['execution_authorization'] === 'NOT_AUTHORIZED', 'batch does not authorize execution');

$beforeDedup = count($alpha->calls);
$deduplicated = $service->resolveBatch(al27272Request([
    al27272Entry('alias-z', $refA),
    al27272Entry('alias-a', al27272Ref('owner_a', 'A-1', 1, true), false),
]));
al27272Check(count($alpha->calls) === $beforeDedup + 1, 'canonical ObjectRef key order deduplicates one owner read');
al27272Check(count($deduplicated['object_results']) === 1, 'duplicate ObjectRefs create one object result');
al27272Check(count($deduplicated['request_results']) === 2, 'duplicate ObjectRefs preserve both caller requests');
al27272Check($deduplicated['request_results'][0]['request_id'] === 'alias-a', 'request results sort by request ID');
al27272Check($deduplicated['request_results'][0]['required'] === false, 'required flag is preserved per alias');

$expectedMismatch = $service->resolveBatch(al27272Request([
    al27272Entry('req-mismatch', $refA, true, str_repeat('0', 64)),
]));
al27272Check($expectedMismatch['request_results'][0]['status'] === 'EXPECTED_HASH_MISMATCH', 'caller expected hash is checked independently');
al27272Check($expectedMismatch['required_set_complete'] === false, 'required expected-hash mismatch blocks completeness');

$alpha->responses['MISSING'] = ['status' => 'OBJECT_NOT_FOUND'];
$optionalFailure = $service->resolveBatch(al27272Request([
    al27272Entry('required-good', $refA, true),
    al27272Entry('optional-missing', al27272Ref('owner_a', 'MISSING'), false),
]));
al27272Check($optionalFailure['status'] === 'COMPLETE_WITH_OPTIONAL_FAILURES', 'optional failure is distinguished from required failure');
al27272Check($optionalFailure['required_set_complete'] === true, 'required set can remain complete');
al27272Check($optionalFailure['all_requested_resolved'] === false, 'optional failure remains visible in all-requested flag');
$missingObject = array_values(array_filter($optionalFailure['object_results'], static fn(array $o): bool => $o['requested_ref']['stable_id'] === 'MISSING'))[0];
al27272Check(!array_key_exists('content', $missingObject), 'failed resolution never fabricates or exposes content');

$requiredFailure = $service->resolveBatch(al27272Request([
    al27272Entry('required-missing', al27272Ref('owner_a', 'MISSING'), true),
    al27272Entry('other-good', $refB, true),
]));
al27272Check($requiredFailure['status'] === 'INCOMPLETE_REQUIRED_FAILURES', 'required owner failure makes the required set incomplete');
$unknownOwner = $service->resolveBatch(al27272Request([
    al27272Entry('unknown', al27272Ref('owner_unknown', 'U-1'), true),
]));
al27272Check($unknownOwner['object_results'][0]['status'] === 'OWNER_ADAPTER_NOT_REGISTERED', 'unknown owner does not fall back to another adapter');

$beforeInvalid = count($alpha->calls) + count($beta->calls);
$duplicateId = $service->resolveBatch(al27272Request([
    al27272Entry('same-id', $refA), al27272Entry('same-id', $refB),
]));
al27272Check($duplicateId['status'] === 'INVALID_REQUEST', 'duplicate request IDs are rejected');
al27272Check(count($alpha->calls) + count($beta->calls) === $beforeInvalid, 'invalid batch is rejected before owner calls');
$emptyRequired = $service->resolveBatch(al27272Request([
    al27272Entry('optional-only', $refA, false),
]));
al27272Check($emptyRequired['status'] === 'INVALID_REQUEST', 'empty required subset is rejected');
$badRevision = $refA;
$badRevision['revision_id'] = '1';
al27272Check($service->resolveBatch(al27272Request([al27272Entry('bad-revision', $badRevision)]))['status'] === 'INVALID_REQUEST', 'numeric-string ObjectRef revision is rejected');
$unknownField = al27272Request([al27272Entry('unknown-field', $refA)]);
$unknownField['extra'] = true;
al27272Check($service->resolveBatch($unknownField)['status'] === 'INVALID_REQUEST', 'unknown envelope fields are rejected');
$badHash = al27272Request([al27272Entry('bad-hash', $refA)]);
$badHash['requests'][0]['expected_content_hash'] = 'NOT-A-HASH';
al27272Check($service->resolveBatch($badHash)['status'] === 'INVALID_REQUEST', 'malformed expected hash is rejected');

$orderedOne = $service->resolveBatch(al27272Request([
    al27272Entry('z-request', $refB), al27272Entry('a-request', $refA),
], 'order-test'));
$orderedTwo = $service->resolveBatch(al27272Request([
    al27272Entry('a-request', $refA), al27272Entry('z-request', $refB),
], 'order-test'));
al27272Check($orderedOne['snapshot_sha256'] === $orderedTwo['snapshot_sha256'], 'input list order does not change canonical snapshot');
$changedPolicy = $service->resolveBatch(al27272Request([
    al27272Entry('a-request', $refA, false), al27272Entry('z-request', $refB),
], 'order-test'));
al27272Check($changedPolicy['snapshot_sha256'] !== $orderedTwo['snapshot_sha256'], 'required flag change alters snapshot digest');
$changedExpected = $service->resolveBatch(al27272Request([
    al27272Entry('a-request', $refA, true, str_repeat('a', 64)), al27272Entry('z-request', $refB),
], 'order-test'));
al27272Check($changedExpected['snapshot_sha256'] !== $orderedTwo['snapshot_sha256'], 'expected hash change alters snapshot digest');

$alpha->responses['THROWING'] = 'THROW';
$throwResult = $service->resolveBatch(al27272Request([
    al27272Entry('throwing', al27272Ref('owner_a', 'THROWING')),
]));
al27272Check($throwResult['object_results'][0]['status'] === 'OWNER_UNAVAILABLE', 'adapter exception becomes stable owner-unavailable result');
al27272Check(!str_contains(json_encode($throwResult), 'private exception detail'), 'exception details do not leak into result');

$largeContent = ['blob' => str_repeat('x', OwnerResolutionBatchService::MAX_CONTENT_BYTES + 1)];
$alpha->responses['LARGE'] = ['status' => 'RESOLVED', 'content' => $largeContent];
$budgetResult = $service->resolveBatch(al27272Request([
    al27272Entry('large-required', al27272Ref('owner_a', 'LARGE')),
]));
al27272Check($budgetResult['status'] === 'RESOURCE_BUDGET_EXCEEDED', 'aggregate content budget is enforced');
al27272Check($budgetResult['object_results'][0]['status'] === 'CONTENT_BUDGET_EXCEEDED', 'oversized object is rejected as a whole');
al27272Check(!array_key_exists('content', $budgetResult['object_results'][0]), 'content is never silently truncated');

$tooMany = [];
for ($i = 0; $i < OwnerResolutionBatchService::MAX_REQUESTS + 1; $i++) {
    $tooMany[] = al27272Entry('many-' . $i, $refA);
}
$beforeTooMany = count($alpha->calls);
al27272Check($service->resolveBatch(al27272Request($tooMany))['status'] === 'RESOURCE_BUDGET_EXCEEDED', 'request count limit is enforced');
al27272Check(count($alpha->calls) === $beforeTooMany, 'over-limit batch does not call owners');

$largeRequest = al27272Request([
    al27272Entry('large-id', al27272Ref('owner_a', str_repeat('X', OwnerResolutionBatchService::MAX_REQUEST_BYTES))),
]);
$beforeLarge = count($alpha->calls);
al27272Check($service->resolveBatch($largeRequest)['status'] === 'RESOURCE_BUDGET_EXCEEDED', 'canonical request byte limit is enforced');
al27272Check(count($alpha->calls) === $beforeLarge, 'oversized request is rejected before owner calls');

echo "AL-272-72: 43 assertions authored; execution status NOT_RUN.\n";
