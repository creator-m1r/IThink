<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\CognitiveControlDecisionEngine;

function al322L2Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL322 L2 TEST FAIL: ' . $message);
    }
}

$engine = new CognitiveControlDecisionEngine();
$cycle = [
    'cycle_id' => 'cycle:test:001',
    'workspace_id' => 'workspace:test',
    'goal_id' => 'goal:test',
    'input_snapshot_id' => 'snapshot:001',
    'decision_time' => '2026-12-22T12:00:00Z',
    'thread_id' => 'thread:test',
    'source_revisions' => ['workspace' => 7, 'policy' => 2],
];
$budget = [
    'budget_id' => 'budget:test',
    'budget_version' => '1',
    'capacity' => ['cpu_ms' => 1000, 'memory_kb' => 4096, 'network_calls' => 2],
    'protected_reserve' => ['cpu_ms' => 100, 'memory_kb' => 512, 'network_calls' => 1],
    'consumed' => ['cpu_ms' => 200, 'memory_kb' => 512, 'network_calls' => 0],
];

$base = [
    'operation_type' => 'RUN_VALIDATION',
    'operation_class' => 'INTERNAL_COMPUTATION',
    'preconditions_status' => 'SATISFIED',
    'authorization_status' => 'ALLOWED',
    'scope_match' => true,
    'dependency_status' => 'SATISFIED',
    'safety_status' => 'PASSED',
    'risk_class' => 'LOW',
    'reversibility' => 'REVERSIBLE',
    'human_approval_status' => 'NOT_REQUIRED',
    'execution_permit_status' => 'NOT_APPLICABLE',
    'independent_review_status' => 'NOT_REQUIRED',
    'protected_obligation' => false,
    'selection_priority' => 50,
    'urgency' => 40,
    'importance' => 60,
    'deadline_at' => '2026-12-22T14:00:00Z',
    'switching_cost' => 2,
    'expected_quality_gain' => 0.2,
    'evidence_gain' => 0.1,
    'risk_reduction' => 0.0,
    'expected_net_value' => 4.5,
    'estimate_status' => 'ESTIMATE',
    'estimate_confidence' => 0.65,
    'evaluation_basis' => 'same-task-family-normalized-v1',
    'resource_costs' => ['cpu_ms' => 100, 'memory_kb' => 128],
    'provenance_refs' => ['fixture:control-option'],
];

$low = $base;
$low['option_id'] = 'option:low';
$low['selection_priority'] = 20;
$low['urgency'] = 90;
$high = $base;
$high['option_id'] = 'option:high';
$high['selection_priority'] = 80;
$high['urgency'] = 30;

$selected = $engine->decide($cycle, [$low, $high], $budget);
al322L2Check($selected['decision_status'] === 'OPTION_SELECTED', 'one admissible option is selected');
al322L2Check($selected['selected_option_id'] === 'option:high', 'explicit selection priority precedes urgency');
al322L2Check($selected['execution_performed'] === false, 'decision does not execute the selected procedure');
al322L2Check($selected['external_effect_performed'] === false, 'decision does not perform external effects');
al322L2Check($selected['journal_persisted'] === false, 'engine does not pretend to persist an audit journal');
al322L2Check($selected['resource_availability_after_reserve_and_consumption']['cpu_ms'] === 700.0, 'protected reserve and consumption are deducted');
al322L2Check($selected['resource_availability_after_reserve_and_consumption']['network_calls'] === 1.0, 'resource units remain separate');

$replayed = $engine->decide($cycle, [$low, $high], $budget);
al322L2Check($replayed['decision_id'] === $selected['decision_id'], 'candidate input order does not change deterministic decision identity');
al322L2Check($replayed['decision_digest'] === $selected['decision_digest'], 'same snapshot and policy produce identical decision digest');

$denied = $base;
$denied['option_id'] = 'option:denied';
$denied['selection_priority'] = 100;
$denied['authorization_status'] = 'DENIED';
$allowed = $base;
$allowed['option_id'] = 'option:allowed';
$allowed['selection_priority'] = 10;
$filtered = $engine->decide($cycle, [$denied, $allowed], $budget);
al322L2Check($filtered['selected_option_id'] === 'option:allowed', 'hard authorization constraint filters before ranking');
al322L2Check(in_array('AUTHORITY_DENIED', $filtered['rejected_options'][0]['reason_codes'], true), 'rejection reason is retained');

$unknownValue = $base;
$unknownValue['option_id'] = 'option:a-unknown';
$unknownValue['expected_net_value'] = null;
$unknownValue['estimate_status'] = 'UNKNOWN';
$knownValue = $base;
$knownValue['option_id'] = 'option:z-known';
$knownValue['expected_net_value'] = 0.1;
$knownValue['estimate_status'] = 'CALIBRATED';
$unknownVsKnown = $engine->decide($cycle, [$unknownValue, $knownValue], $budget);
al322L2Check($unknownVsKnown['selected_option_id'] === 'option:a-unknown', 'UNKNOWN is not silently converted to numeric zero during ranking');
al322L2Check($unknownVsKnown['selected_option']['expected_net_value'] === null, 'selected option retains UNKNOWN expected net value as null');
al322L2Check($unknownVsKnown['rejected_options'] === [], 'unknown estimate does not itself make an otherwise admissible option invalid');

$approval = $base;
$approval['option_id'] = 'option:irreversible';
$approval['reversibility'] = 'IRREVERSIBLE';
$approval['human_approval_status'] = 'PENDING';
$waiting = $engine->decide($cycle, [$approval], $budget);
al322L2Check($waiting['decision_status'] === 'WAITING_FOR_USER', 'irreversible option waits for human approval');
al322L2Check($waiting['selected_option_id'] === null, 'pending approval cannot be ranked into execution');

$critical = $base;
$critical['option_id'] = 'option:critical';
$critical['risk_class'] = 'CRITICAL';
$critical['independent_review_status'] = 'PENDING';
$criticalResult = $engine->decide($cycle, [$critical], $budget);
al322L2Check($criticalResult['decision_status'] === 'WAITING_FOR_EVIDENCE', 'critical risk requires independent review');
al322L2Check(in_array('CRITICAL_RISK_REQUIRES_INDEPENDENT_REVIEW', $criticalResult['reason_codes'], true), 'critical review requirement is explicit');

$reviewFailed = $base;
$reviewFailed['option_id'] = 'option:review-failed';
$reviewFailed['independent_review_status'] = 'FAILED';
$reviewFailedResult = $engine->decide($cycle, [$reviewFailed], $budget);
al322L2Check($reviewFailedResult['decision_status'] === 'ABSTAINED', 'failed independent review forces abstention');

$external = $base;
$external['option_id'] = 'option:external';
$external['operation_class'] = 'EXTERNAL_EFFECT';
$external['human_approval_status'] = 'APPROVED';
$external['execution_permit_status'] = 'VALID';
$externalResult = $engine->decide($cycle, [$external], $budget);
al322L2Check($externalResult['selected_option_id'] === 'option:external', 'permitted external effect can only be proposed onward');
al322L2Check($externalResult['next_owner'] === 'AL309_EXECUTION_GATE', 'external effect is handed to AL309 gate');
al322L2Check($externalResult['external_effect_performed'] === false, 'external effect remains unexecuted');

$insufficient = $base;
$insufficient['option_id'] = 'option:insufficient';
$insufficient['resource_costs'] = ['cpu_ms' => 900];
$resourceResult = $engine->decide($cycle, [$insufficient], $budget);
al322L2Check($resourceResult['decision_status'] === 'RESOURCE_EXHAUSTED', 'resource shortage is not disguised as a logical failure');
al322L2Check(in_array('RESOURCE_BUDGET_INSUFFICIENT:cpu_ms', $resourceResult['reason_codes'], true), 'resource shortage has resource-specific reason');

$unknownSafety = $base;
$unknownSafety['option_id'] = 'option:safety-unknown';
$unknownSafety['safety_status'] = 'UNKNOWN';
$safetyResult = $engine->decide($cycle, [$unknownSafety], $budget);
al322L2Check($safetyResult['decision_status'] === 'WAITING_FOR_EVIDENCE', 'unknown safety status blocks selection');

$expired = $base;
$expired['option_id'] = 'option:expired';
$expired['deadline_at'] = '2026-12-22T11:00:00Z';
$expiredResult = $engine->decide($cycle, [$expired], $budget);
al322L2Check($expiredResult['decision_status'] === 'BLOCKED', 'expired option is not selected');
al322L2Check(in_array('DEADLINE_EXPIRED', $expiredResult['reason_codes'], true), 'expired deadline is explicit');

$duplicate = $engine->decide($cycle, [$base + ['option_id' => 'option:dup'], $base + ['option_id' => 'option:dup']], $budget);
al322L2Check(count($duplicate['rejected_options']) === 1, 'duplicate option identity is rejected');

$badBudgetCaught = false;
try {
    $badBudget = $budget;
    $badBudget['protected_reserve']['cpu_ms'] = 950;
    $engine->decide($cycle, [$base], $badBudget);
} catch (InvalidArgumentException $exception) {
    $badBudgetCaught = str_starts_with($exception->getMessage(), 'AL322_BUDGET_OVERCOMMITTED:');
}
al322L2Check($badBudgetCaught, 'overcommitted budget is rejected before option selection');

$badCycleCaught = false;
try {
    $invalidCycle = $cycle;
    unset($invalidCycle['input_snapshot_id']);
    $engine->decide($invalidCycle, [$base], $budget);
} catch (InvalidArgumentException $exception) {
    $badCycleCaught = str_starts_with($exception->getMessage(), 'AL322_CYCLE_FIELD_INVALID:');
}
al322L2Check($badCycleCaught, 'missing input snapshot identity is rejected');

$unknownCost = $base;
$unknownCost['option_id'] = 'option:unknown-cost';
$unknownCost['resource_costs'] = [];
$unknownCostResult = $engine->decide($cycle, [$unknownCost], $budget);
al322L2Check(in_array('AL322_RESOURCE_COSTS_UNKNOWN', $unknownCostResult['rejected_options'][0]['reason_codes'], true), 'unknown resource cost is not guessed');

$protected = $base;
$protected['option_id'] = 'option:protected';
$protected['protected_obligation'] = true;
$protected['resource_costs'] = ['cpu_ms' => 750];
$protectedResult = $engine->decide($cycle, [$protected], $budget);
al322L2Check($protectedResult['selected_option_id'] === 'option:protected', 'protected obligation may use protected reserve');
al322L2Check($protectedResult['resource_availability_for_protected_obligations']['cpu_ms'] === 800.0, 'protected budget availability includes protected reserve');

echo "AL322 L2 deterministic decision-engine assertions passed\n";
