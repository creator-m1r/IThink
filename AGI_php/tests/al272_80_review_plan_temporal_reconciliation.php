<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ReviewPlanCatalogService;
use IThink\AgiPhp\Analysis\ReviewPlanPersistenceService;
use IThink\AgiPhp\Analysis\ReviewPlanTemporalReconciliationService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27280Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-80 TEMPORAL TEST FAIL: ' . $message);
    }
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') {
    throw new RuntimeException('AL-272-80 TEST FAIL: Memory Core schema unavailable');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$persistence = new ReviewPlanPersistenceService($memory);
$catalogService = new ReviewPlanCatalogService($memory, $persistence);
$reconciler = new ReviewPlanTemporalReconciliationService();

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
$policyDigest = static fn(array $ownerDirectory, array $competencyRegistry): string =>
    hash('sha256', MemoryRepository::encodeCanonical([
        'owner_directory' => $ownerDirectory,
        'competency_registry' => $competencyRegistry,
    ]));

$makePlan = static function (
    string $assessmentDigest,
    array $ownerDirectory,
    array $competencyRegistry,
    string $targetHash,
    string $obligationId,
    array $impactPathIds = ['path-a']
) use ($policyDigest): array {
    $routingDigest = $policyDigest($ownerDirectory, $competencyRegistry);
    return [
        'status' => 'REVIEW_ROUTE_PLAN_COMPLETE',
        'assessment_digest' => $assessmentDigest,
        'routing_policy_digest' => $routingDigest,
        'routing_policy_snapshot' => [
            'owner_directory' => $ownerDirectory,
            'competency_registry' => $competencyRegistry,
        ],
        'obligations' => [[
            'obligation_id' => $obligationId,
            'target_object_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => 'derived_insight_dossier',
                'stable_id' => 'DID-TEST-001',
                'revision_id' => 1,
            ],
            'target_object_ref_key' => hash('sha256', MemoryRepository::encodeCanonical([
                'owner_id' => 'memory_core',
                'object_type' => 'derived_insight_dossier',
                'stable_id' => 'DID-TEST-001',
                'revision_id' => 1,
            ])),
            'target_content_hash' => $targetHash,
            'assessment_digest' => $assessmentDigest,
            'routing_policy_digest' => $routingDigest,
            'requirement_id' => 'requirement-statistics',
            'review_type' => 'STATISTICAL_REVIEW',
            'reason_code' => 'SOURCE_REVALIDATION_REQUIRED',
            'canonical_owner' => [
                'owner_id' => 'owner-a',
                'owner_type' => $ownerDirectory['owner-a']['owner_type'],
                'authority_ref' => $ownerDirectory['owner-a']['authority_ref'],
            ],
            'competencies' => [[
                'competency_id' => 'statistics',
                'taxonomy_version' => $competencyRegistry['statistics']['taxonomy_version'],
                'definition_ref' => $competencyRegistry['statistics']['definition_ref'],
            ]],
            'unresolved_competencies' => [],
            'impact_path_ids' => $impactPathIds,
            'status' => 'ROUTE_PROPOSAL_READY',
            'human_decision_required' => true,
            'approval_status' => 'NOT_REQUESTED',
            'dispatch_status' => 'NOT_DISPATCHED',
            'execution_authorized' => false,
            'canonical_promotion' => 'NOT_AUTHORIZED',
        ]],
        'unroutable_dossiers' => [],
        'conflict_report' => [
            'status' => 'NO_ROUTE_CONFLICTS',
            'diagnostics' => [],
            'conflicts_present' => false,
        ],
        'counts' => [
            'verified_dossiers' => 1,
            'unresolved_dossiers' => 0,
            'obligations' => 1,
            'ready_proposals' => 1,
            'blocked_proposals' => 0,
            'unroutable_dossiers' => 0,
        ],
        'dispatch_status' => 'NOT_DISPATCHED',
        'approval_status' => 'NOT_REQUESTED',
        'human_decision_required' => true,
        'execution_authorized' => false,
        'canonical_promotion' => 'NOT_AUTHORIZED',
        'scientific_validation' => 'NOT_PERFORMED',
        'claim_truth_changed' => false,
    ];
};

$historicalPlan = $makePlan(
    str_repeat('a', 64),
    $owners,
    $competencies,
    str_repeat('b', 64),
    str_repeat('c', 64)
);
$stored = $persistence->persist($historicalPlan, 'al27280-test');
al27280Check($stored['status'] === 'REVIEW_PLAN_PERSISTED', 'historical route plan is stored');

$catalog = $catalogService->catalog(10);
al27280Check($catalog['status'] === 'REVIEW_PLAN_CATALOG_COMPLETE', 'historical catalog is complete');
al27280Check(is_array($catalog['revisions'][0]['route_plan'] ?? null), 'catalog exposes exact verified route-plan snapshot');
al27280Check(is_array($catalog['revisions'][0]['object_ref'] ?? null), 'catalog exposes pinned historical ObjectRef');
al27280Check(array_key_exists('version_created_at', $catalog['revisions'][0]), 'catalog exposes exact revision creation provenance');

$unchanged = $reconciler->reconcile($catalog, $historicalPlan);
al27280Check($unchanged['status'] === 'TEMPORAL_RECONCILIATION_COMPLETE_UNCHANGED', 'identical observation is classified as unchanged');
al27280Check($unchanged['counts']['historical_revisions_compared'] === 1, 'one exact historical revision is compared');
al27280Check($unchanged['comparisons'][0]['dimensions_changed'] === [], 'identical route produces no change dimensions');
al27280Check($unchanged['comparisons'][0]['follow_up'] === 'NO_DIFFERENCE_DETECTED', 'unchanged route does not create a follow-up recommendation');

$changedOwners = $owners;
$changedOwners['owner-a']['authority_ref'] = 'registry://owners/owner-a/rev-2';
$changedCompetencies = $competencies;
$changedCompetencies['statistics']['definition_ref'] = 'taxonomy://statistics/rev-2';
$currentPlan = $makePlan(
    str_repeat('d', 64),
    $changedOwners,
    $changedCompetencies,
    str_repeat('e', 64),
    str_repeat('f', 64),
    ['path-b']
);
$currentPlan['status'] = 'REVIEW_ROUTE_PLAN_INCOMPLETE';
$currentPlan['unroutable_dossiers'] = [[
    'object_ref' => [
        'owner_id' => 'memory_core',
        'object_type' => 'derived_insight_dossier',
        'stable_id' => 'DID-TEST-002',
        'revision_id' => 1,
    ],
    'content_hash' => str_repeat('1', 64),
    'declared_canonical_owner_id' => 'owner-b',
    'reason' => 'OWNER_NOT_REGISTERED',
]];
$changed = $reconciler->reconcile($catalog, $currentPlan);
al27280Check($changed['status'] === 'TEMPORAL_RECONCILIATION_COMPLETE_WITH_CHANGES', 'changed observation is detected');
$dimensions = $changed['comparisons'][0]['dimensions_changed'];
al27280Check(in_array('ASSESSMENT_BASIS_DIGEST_CHANGED', $dimensions, true), 'assessment digest change is distinguished');
al27280Check(in_array('ROUTING_POLICY_DIGEST_CHANGED', $dimensions, true), 'routing policy digest change is distinguished');
al27280Check(in_array('OWNER_DIRECTORY_CHANGED', $dimensions, true), 'owner directory change is distinguished');
al27280Check(in_array('COMPETENCY_REGISTRY_CHANGED', $dimensions, true), 'competency taxonomy change is distinguished');
al27280Check(in_array('TARGET_CONTENT_CHANGED', $dimensions, true), 'target content hash change is distinguished');
al27280Check(in_array('REVIEW_ASSIGNMENT_CHANGED', $dimensions, true), 'review assignment change is distinguished');
al27280Check(in_array('DEPENDENCY_PATHS_CHANGED', $dimensions, true), 'dependency path change is distinguished');
al27280Check(in_array('UNROUTABLE_DOSSIERS_CHANGED', $dimensions, true), 'unroutable dossier changes are distinguished');
al27280Check(in_array('ROUTE_PLAN_STATUS_CHANGED', $dimensions, true), 'complete/incomplete route state is compared independently');
al27280Check($changed['comparisons'][0]['follow_up'] === 'HUMAN_REVIEW_RECOMMENDED', 'changed route recommends human review without dispatch');
al27280Check($changed['interpretation_boundary']['claim_truth_changed'] === false, 'reconciliation does not change scientific truth');
al27280Check($changed['interpretation_boundary']['review_dispatch'] === 'NOT_DISPATCHED', 'reconciliation does not dispatch review');

$truncatedCatalog = $catalog;
$truncatedCatalog['status'] = 'REVIEW_PLAN_CATALOG_TRUNCATED';
$truncatedCatalog['scope']['truncated'] = true;
$incomplete = $reconciler->reconcile($truncatedCatalog, $historicalPlan);
al27280Check($incomplete['status'] === 'TEMPORAL_RECONCILIATION_INCOMPLETE', 'truncated catalog prevents completeness claim');

$invalidLimitRejected = false;
try {
    $reconciler->reconcile($catalog, $historicalPlan, 0);
} catch (InvalidArgumentException $error) {
    $invalidLimitRejected = $error->getMessage() === 'AL27280_COMPARISON_LIMIT_INVALID';
}
al27280Check($invalidLimitRejected, 'invalid comparison limit is rejected');

$duplicatePlan = $historicalPlan;
$duplicatePlan['obligations'][] = $duplicatePlan['obligations'][0];
$duplicateRejected = false;
try {
    $reconciler->reconcile($catalog, $duplicatePlan);
} catch (InvalidArgumentException $error) {
    $duplicateRejected = str_starts_with($error->getMessage(), 'AL27280_DUPLICATE_OBLIGATION_KEY:');
}
al27280Check($duplicateRejected, 'duplicate semantic obligation key is rejected');

$invalidPolicyPlan = $historicalPlan;
$invalidPolicyPlan['routing_policy_digest'] = str_repeat('9', 64);
$invalidPolicyRejected = false;
try {
    $reconciler->reconcile($catalog, $invalidPolicyPlan);
} catch (InvalidArgumentException $error) {
    $invalidPolicyRejected = $error->getMessage() === 'AL27280_CURRENT_ROUTE_PLAN_INVALID';
}
al27280Check($invalidPolicyRejected, 'routing-policy snapshot digest mismatch is rejected');

$byteLimited = $reconciler->reconcile($catalog, $historicalPlan, 10, 1);
al27280Check(
    $byteLimited['status'] === 'TEMPORAL_RECONCILIATION_INCOMPLETE'
        && $byteLimited['counts']['historical_revisions_compared'] === 0,
    'canonical byte budget prevents processing beyond the configured bound'
);

$invalidByteBudgetRejected = false;
try {
    $reconciler->reconcile($catalog, $historicalPlan, 10, 0);
} catch (InvalidArgumentException $error) {
    $invalidByteBudgetRejected = $error->getMessage() === 'AL27280_BYTE_BUDGET_INVALID';
}
al27280Check($invalidByteBudgetRejected, 'invalid byte budget is rejected');

$duplicateUnroutablePlan = $currentPlan;
$duplicateUnroutablePlan['unroutable_dossiers'][] = $duplicateUnroutablePlan['unroutable_dossiers'][0];
$duplicateUnroutableRejected = false;
try {
    $reconciler->reconcile($catalog, $duplicateUnroutablePlan);
} catch (InvalidArgumentException $error) {
    $duplicateUnroutableRejected = str_contains($error->getMessage(), 'UNROUTABLE_DOSSIER_DUPLICATE');
}
al27280Check($duplicateUnroutableRejected, 'duplicate unroutable dossier identities are rejected');

echo "AL-272-80 ReviewPlanTemporalReconciliationService: PASS (29 assertions)\n";
