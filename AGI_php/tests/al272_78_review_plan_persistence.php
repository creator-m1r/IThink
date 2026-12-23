<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ReviewPlanPersistenceService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27278Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-78 PERSISTENCE TEST FAIL: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-78 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$service = new ReviewPlanPersistenceService($memory);

$owners = [
    'owner-science' => [
        'owner_id' => 'owner-science',
        'owner_type' => 'RESEARCH_GROUP',
        'authority_ref' => 'registry://owners/owner-science/rev-1',
        'status' => 'ACTIVE',
    ],
];
$competencies = [
    'causal-inference' => [
        'competency_id' => 'causal-inference',
        'taxonomy_version' => '1.0.0',
        'definition_ref' => 'taxonomy://causal-inference/rev-1',
        'status' => 'ACTIVE',
    ],
];
$policyDigest = hash('sha256', MemoryRepository::encodeCanonical([
    'owner_directory' => $owners,
    'competency_registry' => $competencies,
]));
$plan = [
    'status' => 'REVIEW_ROUTE_PLAN_COMPLETE',
    'assessment_digest' => str_repeat('a', 64),
    'routing_policy_digest' => $policyDigest,
    'routing_policy_snapshot' => [
        'owner_directory' => $owners,
        'competency_registry' => $competencies,
    ],
    'obligations' => [[
        'obligation_id' => str_repeat('b', 64),
        'review_type' => 'CAUSAL_REVIEW',
        'status' => 'ROUTE_PROPOSAL_READY',
    ]],
    'dispatch_status' => 'NOT_DISPATCHED',
    'approval_status' => 'NOT_REQUESTED',
    'human_decision_required' => true,
    'execution_authorized' => false,
    'canonical_promotion' => 'NOT_AUTHORIZED',
    'scientific_validation' => 'NOT_PERFORMED',
    'claim_truth_changed' => false,
];

$first = $service->persist($plan, 'al27278-test');
al27278Check($first['status'] === 'REVIEW_PLAN_PERSISTED', 'first write is committed and read-back verified');
al27278Check($first['created'] === true && $first['record_version'] === 1, 'new plan is stored as first immutable revision');
al27278Check($first['object_ref']['object_type'] === ReviewPlanPersistenceService::RECORD_TYPE, 'record uses the governed review plan type');

$second = $service->persist($plan, 'al27278-test');
al27278Check($second['status'] === 'REVIEW_PLAN_PERSISTED' && $second['created'] === false, 'identical retry is idempotent and does not append a revision');

$read = $service->readExact($first['object_ref'], $first['content_hash']);
al27278Check($read['status'] === 'REVIEW_PLAN_EXACT_REVISION_VERIFIED', 'exact plan revision and canonical content hash are verified');
al27278Check($read['routing_policy_snapshot']['owner_directory'] === $owners, 'owner directory snapshot is recoverable');
al27278Check($read['routing_policy_snapshot']['competency_registry'] === $competencies, 'competency taxonomy snapshot is recoverable');
al27278Check($read['route_plan']['assessment_digest'] === $plan['assessment_digest'], 'original assessment identity is recoverable');
al27278Check($read['plan_sha256'] === hash('sha256', MemoryRepository::encodeCanonical($plan)), 'recovered plan digest is independently reproducible');

$wrongHash = $service->readExact($first['object_ref'], str_repeat('c', 64));
al27278Check($wrongHash['status'] === 'REVIEW_PLAN_EXACT_REVISION_HASH_MISMATCH', 'wrong pinned hash is rejected');

$missingRef = $first['object_ref'];
$missingRef['revision_id'] = 2;
$missing = $service->readExact($missingRef, $first['content_hash']);
al27278Check($missing['status'] === 'REVIEW_PLAN_EXACT_REVISION_NOT_FOUND', 'missing exact revision is not replaced by current head');

$invalid = $plan;
$invalid['routing_policy_snapshot']['owner_directory']['owner-science']['authority_ref'] = 'registry://owners/owner-science/rev-2';
$rejected = false;
try {
    $service->persist($invalid, 'al27278-test');
} catch (InvalidArgumentException $error) {
    $rejected = $error->getMessage() === 'AL27278_ROUTING_POLICY_SNAPSHOT_DIGEST_MISMATCH';
}
al27278Check($rejected, 'registry snapshot cannot be altered without updating the pinned policy digest');

$record = $memory->getRecord($first['object_ref']['stable_id']);
al27278Check((int) $record['current_version'] === 1, 'idempotent persistence never revises an existing plan record');

$collisionPlan = $plan;
$collisionPlan['assessment_digest'] = str_repeat('d', 64);
$collisionId = 'RRP-' . hash('sha256', MemoryRepository::encodeCanonical($collisionPlan));
$memory->storeRecord([
    'record_id' => $collisionId,
    'namespace' => ReviewPlanPersistenceService::MEMORY_NAMESPACE,
    'record_type' => ReviewPlanPersistenceService::RECORD_TYPE,
    'logical_key' => $collisionId,
    'title' => 'Conflicting fixture',
    'content' => ['schema_version' => '1.0.0', 'plan_id' => $collisionId, 'plan_sha256' => str_repeat('e', 64)],
    'status' => 'candidate',
    'created_by' => 'al27278-test',
]);
$collision = $service->persist($collisionPlan, 'al27278-test');
al27278Check($collision['status'] === 'REVIEW_PLAN_IDENTITY_CONFLICT', 'deterministic ID collision with different canonical content is never overwritten');

echo "AL-272-78 ReviewPlanPersistenceService: PASS (14 assertions)\\n";
