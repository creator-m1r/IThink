<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/autoload.php';
use IThink\AgiPhp\Brain\Brainstem\CycleResultAdmissionGate;
use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;
function al320Check(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException('AL-320: ' . $message);
}
$gate = new CycleResultAdmissionGate();
$state = new UnifiedWorkingState('system:al320');
$state->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al320'], [], ['input' => 'x']);
$invocation = new InternalInvocation('system:al320', 1, 'fixture.procedure', '1.0.0', 'goal:al320', $state->version(), ['value' => 1]);
$admitted = $gate->assess($invocation, $state);
al320Check($admitted['status'] === 'ADMIT', 'current identity, cycle and state version are admitted');
al320Check($admitted['reason_code'] === 'INVOCATION_CONTEXT_CURRENT', 'admission reason is explicit');\nal320Check($admitted['invocation_goal_id'] === 'goal:al320' && $admitted['current_goal_id'] === 'goal:al320', 'both goal identities are retained');
$state->addOpenQuestion('question:concurrent', 'Concurrent state mutation', 'adversarial fixture');
$stale = $gate->assess($invocation, $state);
al320Check($stale['status'] === 'QUARANTINE', 'changed state version quarantines result');
al320Check($stale['reason_code'] === 'WORKING_STATE_VERSION_MISMATCH', 'state mismatch has stable reason');
al320Check($stale['invocation_state_version'] < $stale['current_state_version'], 'both versions remain observable');
$wrongCycleState = new UnifiedWorkingState('system:al320');
$wrongCycleState->startCycle(2, ['goal' => 'next', 'goal_id' => 'goal:al320'], [], []);
al320Check($gate->assess($invocation, $wrongCycleState)['reason_code'] === 'CYCLE_VERSION_MISMATCH', 'cycle mismatch is explicit');
$wrongGoalState = new UnifiedWorkingState('system:al320');
$wrongGoalState->startCycle(1, ['goal' => 'different', 'goal_id' => 'goal:other'], [], ['input' => 'x']);
al320Check($gate->assess($invocation, $wrongGoalState)['reason_code'] === 'GOAL_ID_MISMATCH', 'goal mismatch is never admitted');
$wrongIdentityState = new UnifiedWorkingState('system:other');
$wrongIdentityState->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al320'], [], ['input' => 'x']);
al320Check($gate->assess($invocation, $wrongIdentityState)['reason_code'] === 'RUNTIME_IDENTITY_MISMATCH', 'identity mismatch is never admitted');
$stateAgain = new UnifiedWorkingState('system:al320');
$stateAgain->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al320'], [], ['input' => 'x']);
$future = new InternalInvocation('system:al320', 1, 'fixture.procedure', '1.0.0', 'goal:al320', $stateAgain->version() + 1, []);
al320Check($gate->assess($future, $stateAgain)['reason_code'] === 'WORKING_STATE_VERSION_MISMATCH', 'future version is not admitted');
al320Check($stateAgain->version() === 1, 'gate is read-only');
echo "AL-320 result admission gate: PASS (11 assertions)\n";
