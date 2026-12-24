<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\CycleResultAdmissionGate;
use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;

function al640Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-640: ' . $message);
    }
}

$gate = new CycleResultAdmissionGate();
$state = new UnifiedWorkingState('system:al640');
$state->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al640'], [], ['input' => 'x']);
$invocation = new InternalInvocation(
    'system:al640',
    1,
    'fixture.procedure',
    '1.0.0',
    'goal:al640',
    $state->version(),
    ['value' => 1]
);

$admitted = $gate->assess($invocation, $state);
al640Check($admitted['status'] === 'ADMIT', 'current identity, cycle, goal and state version are admitted');
al640Check($admitted['reason_code'] === 'INVOCATION_CONTEXT_CURRENT', 'admission reason is explicit');
al640Check($admitted['invocation_goal_id'] === 'goal:al640' && $admitted['current_goal_id'] === 'goal:al640', 'both goal identities are retained');

$state->addOpenQuestion('question:concurrent', 'Concurrent state mutation', 'adversarial fixture');
$stale = $gate->assess($invocation, $state);
al640Check($stale['status'] === 'QUARANTINE', 'changed state version quarantines result');
al640Check($stale['reason_code'] === 'WORKING_STATE_VERSION_MISMATCH', 'state mismatch has stable reason');
al640Check($stale['invocation_state_version'] < $stale['current_state_version'], 'both versions remain observable');

$wrongCycleState = new UnifiedWorkingState('system:al640');
$wrongCycleState->startCycle(2, ['goal' => 'next', 'goal_id' => 'goal:al640'], [], []);
al640Check($gate->assess($invocation, $wrongCycleState)['reason_code'] === 'CYCLE_VERSION_MISMATCH', 'cycle mismatch is explicit');

$wrongGoalState = new UnifiedWorkingState('system:al640');
$wrongGoalState->startCycle(1, ['goal' => 'different', 'goal_id' => 'goal:other'], [], ['input' => 'x']);
al640Check($gate->assess($invocation, $wrongGoalState)['reason_code'] === 'GOAL_ID_MISMATCH', 'goal mismatch is never admitted');

$wrongIdentityState = new UnifiedWorkingState('system:other');
$wrongIdentityState->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al640'], [], ['input' => 'x']);
al640Check($gate->assess($invocation, $wrongIdentityState)['reason_code'] === 'RUNTIME_IDENTITY_MISMATCH', 'identity mismatch is never admitted');

$stateAgain = new UnifiedWorkingState('system:al640');
$stateAgain->startCycle(1, ['goal' => 'test', 'goal_id' => 'goal:al640'], [], ['input' => 'x']);
$future = new InternalInvocation('system:al640', 1, 'fixture.procedure', '1.0.0', 'goal:al640', $stateAgain->version() + 1, []);
al640Check($gate->assess($future, $stateAgain)['reason_code'] === 'WORKING_STATE_VERSION_MISMATCH', 'future version is not admitted');
al640Check($stateAgain->version() === 1, 'admission gate is read-only');


$casState = new UnifiedWorkingState('system:al640-cas');
$casState->startCycle(1, ['goal' => 'cas', 'goal_id' => 'goal:cas'], [], []);
$casExpectedVersion = $casState->version();
$casRecord = ['procedure_id' => 'fixture.cas', 'status' => 'COMPLETED', 'output' => ['ok' => true]];
$casBeforeCount = count($casState->snapshot()['procedure_results']);
al640Check(
    $casState->appendProcedureResultIfVersion($casRecord, $casExpectedVersion),
    'exact-version compare-and-append accepts a current invocation'
);
al640Check(
    count($casState->snapshot()['procedure_results']) === $casBeforeCount + 1,
    'successful compare-and-append writes exactly one result'
);
al640Check(
    $casState->version() === $casExpectedVersion + 1,
    'successful compare-and-append increments the state version exactly once'
);

$staleCasState = new UnifiedWorkingState('system:al640-cas-stale');
$staleCasState->startCycle(1, ['goal' => 'cas', 'goal_id' => 'goal:cas'], [], []);
$staleCasExpectedVersion = $staleCasState->version();
$staleCasState->addOpenQuestion('question:cas-race', 'Mutation after admission read', 'adversarial fixture');
$staleCasVersionBeforeAttempt = $staleCasState->version();
$staleCasCountBeforeAttempt = count($staleCasState->snapshot()['procedure_results']);
al640Check(
    !$staleCasState->appendProcedureResultIfVersion($casRecord, $staleCasExpectedVersion),
    'mutation between admission read and append rejects the compare-and-append'
);
al640Check(
    count($staleCasState->snapshot()['procedure_results']) === $staleCasCountBeforeAttempt,
    'rejected compare-and-append leaves canonical procedure results unchanged'
);
al640Check(
    $staleCasState->version() === $staleCasVersionBeforeAttempt,
    'rejected compare-and-append does not increment the state version'
);
al640Check(
    !$staleCasState->appendProcedureResultIfVersion($casRecord, $staleCasVersionBeforeAttempt + 1),
    'future expected version is rejected'
);
al640Check(
    !$staleCasState->appendProcedureResultIfVersion($casRecord, -1),
    'negative expected version is rejected'
);

echo "AL-640 result admission gate and write-boundary CAS: PASS (19 assertions)\\n";
