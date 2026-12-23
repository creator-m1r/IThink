<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ReviewPlanCatalogService;
use IThink\AgiPhp\Analysis\ReviewPlanPersistenceService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27279Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-79 CATALOG TEST FAIL: ' . $message);
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') throw new RuntimeException('AL-272-79 TEST FAIL: Memory Core schema unavailable');
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$persistence = new ReviewPlanPersistenceService($memory);
$catalog = new ReviewPlanCatalogService($memory, $persistence);

$owners = [
    'owner-a' => [
        'owner_id' => 'owner-a',
        'owner_type' => 'RESEARCH_GROUP',
        'authority_ref' => 'registry://owners/owner-a/rev-1',
        'status' => 'ACTIVE',
    ],
];
$competencies = [
    'statistics' => [
        'competency_id' => 'statistics',
        'taxonomy_version' => '1.0.0',
        'definition_ref' => 'taxonomy://statistics/rev-1',
        'status' => 'ACTIVE',
    ],
];
$digest = hash('sha256', MemoryRepository::encodeCanonical([
    'owner_directory' => $owners,
    'competency_registry' => $competencies,
]));
$makePlan = static function (string $assessmentDigest) use ($owners, $competencies, $digest): array {
    return [
        'status' => 'REVIEW_ROUTE_PLAN_COMPLETE',
        'assessment_digest' => $assessmentDigest,
        'routing_policy_digest' => $digest,
        'routing_policy_snapshot' => [
            'owner_directory' => $owners,
            'competency_registry' => $competencies,
        ],
        'obligations' => [[
            'obligation_id' => str_repeat('b', 64),
            'review_type' => 'STATISTICAL_REVIEW',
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
};

$firstPlan = $makePlan(str_repeat('a', 64));
$secondPlan = $makePlan(str_repeat('c', 64));
$firstStored = $persistence->persist($firstPlan, 'al27279-test');
$secondStored = $persistence->persist($secondPlan, 'al27279-test');
al27279Check($firstStored['status'] === 'REVIEW_PLAN_PERSISTED', 'first fixture plan is persisted');
al27279Check($secondStored['status'] === 'REVIEW_PLAN_PERSISTED', 'second fixture plan is persisted');

$complete = $catalog->catalog(10);
al27279Check($complete['status'] === 'REVIEW_PLAN_CATALOG_COMPLETE', 'complete catalog is reported without findings');
al27279Check($complete['counts']['records'] === 2, 'distinct plan records are grouped');
al27279Check($complete['counts']['revisions'] === 2, 'all exact version-one revisions are enumerated');
al27279Check($complete['counts']['verified_revisions'] === 2, 'each revision is independently verified');
al27279Check($complete['counts']['immutability_policy_violations'] === 0, 'single-revision plans satisfy immutable policy');
al27279Check($complete['canonical_head_selection'] === 'NOT_PERFORMED', 'catalog does not select or mutate a canonical head');

$limited = $catalog->catalog(1);
al27279Check($limited['status'] === 'REVIEW_PLAN_CATALOG_TRUNCATED', 'one-extra-row probe detects bounded truncation');
al27279Check($limited['scope']['truncated'] === true, 'truncation is explicit in the scope');

$byteLimited = $catalog->catalog(10, 1);
al27279Check(
    $byteLimited['status'] === 'REVIEW_PLAN_CATALOG_TRUNCATED'
        && $byteLimited['scope']['bytes_examined'] === 0,
    'canonical byte budget prevents processing a revision beyond the configured bound'
);
$invalidByteLimitRejected = false;
try {
    $catalog->catalog(10, 0);
} catch (InvalidArgumentException $error) {
    $invalidByteLimitRejected = $error->getMessage() === 'AL27279_CATALOG_BYTE_BUDGET_INVALID';
}
al27279Check($invalidByteLimitRejected, 'invalid catalog byte budget is rejected');

$memory->reviseRecord(
    $firstStored['record_id'],
    $memory->getRecord($firstStored['record_id'])['content'],
    'fixture_unexpected_revision',
    'al27279-test'
);
$history = $catalog->catalog(10);
al27279Check($history['status'] === 'REVIEW_PLAN_CATALOG_WITH_FINDINGS', 'unexpected revision history prevents complete status');
al27279Check($history['counts']['revisions'] === 3, 'catalog retains both old and new exact revisions');
al27279Check($history['counts']['verified_revisions'] === 3, 'both exact revisions are verified independently');
al27279Check($history['counts']['immutability_policy_violations'] === 1, 'extra version is explicitly classified as policy violation');
$firstSummary = array_values(array_filter(
    $history['records'],
    static fn(array $item): bool => $item['record_id'] === $firstStored['record_id']
))[0];
al27279Check($firstSummary['enumerated_revisions'] === [1, 2], 'revision history is ordered and complete for the record');
al27279Check($history['claim_truth_changed'] === false && $history['dispatch_status'] === 'NOT_DISPATCHED', 'catalog findings do not alter truth or dispatch');

$invalidLimitRejected = false;
try {
    $catalog->catalog(0);
} catch (InvalidArgumentException $error) {
    $invalidLimitRejected = $error->getMessage() === 'AL27279_CATALOG_LIMIT_INVALID';
}
al27279Check($invalidLimitRejected, 'invalid catalog limits are rejected');

$invalidPlanId = 'RRP-' . str_repeat('f', 64);
$memory->storeRecord([
    'record_id' => $invalidPlanId,
    'namespace' => ReviewPlanPersistenceService::MEMORY_NAMESPACE,
    'record_type' => ReviewPlanPersistenceService::RECORD_TYPE,
    'logical_key' => $invalidPlanId,
    'title' => 'Invalid deterministic plan identity',
    'content' => [
        'schema_version' => ReviewPlanPersistenceService::SCHEMA_VERSION,
        'plan_id' => $invalidPlanId,
        'plan_sha256' => str_repeat('e', 64),
        'assessment_digest' => $firstPlan['assessment_digest'],
        'routing_policy_digest' => $firstPlan['routing_policy_digest'],
        'routing_policy_snapshot' => $firstPlan['routing_policy_snapshot'],
        'route_plan' => $firstPlan,
    ],
    'status' => 'candidate',
    'created_by' => 'al27279-test',
]);
$invalidIdentityCatalog = $catalog->catalog(10);
al27279Check(
    $invalidIdentityCatalog['counts']['invalid_revisions'] === 1,
    'catalog rejects a body whose stable record ID is not derived from its plan digest'
);

echo "AL-272-79 ReviewPlanCatalogService: PASS (20 assertions)\n";
