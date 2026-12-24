<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\CycleIterationGate;

function al560IterationCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL560.30 TEST FAIL: ' . $message);
    }
}

$gate = new CycleIterationGate();
$cycle = [
    'cycle_id' => 'cycle:iteration:001',
    'lifecycle_state' => 'LEARNING_REVIEW',
    'iteration' => 2,
    'maximum_iterations' => 8,
];
$signals = [
    'completion_criteria_satisfied' => false,
    'has_unresolved_questions' => true,
    'has_unmet_criteria' => false,
    'new_event_id' => null,
    'last_processed_event_id' => null,
];
$estimate = [
    'status' => 'CALIBRATED',
    'expected_information_value' => 8.0,
    'expected_compute_cost' => 3.0,
    'remaining_resource_budget' => 10.0,
    'calibration_ref' => 'AL507:calibration:fixture',
    'common_unit' => 'normalized_compute_value_v1',
    'estimate_basis' => 'AL045:metareasoning:fixture',
];

$result = $gate->decide($cycle, $signals, $estimate);
al560IterationCheck($result['status'] === 'CONTINUE', 'open obligation and positive net value continue');
al560IterationCheck($result['next_iteration'] === 3, 'iteration increments exactly once');
al560IterationCheck($result['may_dispatch_work'] === false, 'iteration gate does not dispatch work');
al560IterationCheck($result['may_perform_external_effects'] === false, 'iteration gate never performs effects');

$complete = $signals;
$complete['completion_criteria_satisfied'] = true;
al560IterationCheck($gate->decide($cycle, $complete, $estimate)['status'] === 'CLOSE_COMPLETE', 'satisfied completion criteria close cycle');

$waiting = $cycle;
$waiting['lifecycle_state'] = 'WAITING_FOR_INPUT';
al560IterationCheck($gate->decide($waiting, $signals, $estimate)['status'] === 'WAIT', 'required external input suspends iteration');

$terminal = $cycle;
$terminal['lifecycle_state'] = 'CANCELLED';
al560IterationCheck($gate->decide($terminal, $signals, $estimate)['status'] === 'CYCLE_TERMINAL', 'terminal cycle cannot iterate');

$limit = $cycle;
$limit['iteration'] = 8;
al560IterationCheck($gate->decide($limit, $signals, $estimate)['status'] === 'ITERATION_LIMIT_REACHED', 'hard iteration bound is enforced');

$noNeed = $signals;
$noNeed['has_unresolved_questions'] = false;
al560IterationCheck($gate->decide($cycle, $noNeed, $estimate)['status'] === 'CLOSE_NO_VALUE', 'no unresolved obligation and no new event closes cycle');

$duplicateEvent = $signals;
$duplicateEvent['has_unresolved_questions'] = false;
$duplicateEvent['new_event_id'] = 'event:already-seen';
$duplicateEvent['last_processed_event_id'] = 'event:already-seen';
al560IterationCheck($gate->decide($cycle, $duplicateEvent, $estimate)['status'] === 'CLOSE_NO_VALUE', 'duplicate event does not trigger another iteration');

$unknown = $estimate;
$unknown['status'] = 'UNKNOWN';
al560IterationCheck($gate->decide($cycle, $signals, $unknown)['status'] === 'NEEDS_ASSESSMENT', 'uncalibrated estimate never authorizes continuation');

$overBudget = $estimate;
$overBudget['expected_compute_cost'] = 11.0;
al560IterationCheck($gate->decide($cycle, $signals, $overBudget)['status'] === 'BLOCKED_RESOURCE', 'resource shortage blocks continuation');

$negativeValue = $estimate;
$negativeValue['expected_information_value'] = 2.0;
al560IterationCheck($gate->decide($cycle, $signals, $negativeValue)['status'] === 'CLOSE_NO_VALUE', 'value not exceeding cost closes cycle');

$badUnit = $estimate;
$badUnit['common_unit'] = '';
al560IterationCheck($gate->decide($cycle, $signals, $badUnit)['status'] === 'NEEDS_ASSESSMENT', 'missing unit provenance requires assessment');

$badIteration = $cycle;
$badIteration['iteration'] = 9;
al560IterationCheck($gate->decide($badIteration, $signals, $estimate)['status'] === 'INVALID_INPUT', 'iteration beyond maximum is invalid');

$blocked = $cycle;
$blocked['lifecycle_state'] = 'BLOCKED';
al560IterationCheck($gate->decide($blocked, $signals, $estimate)['status'] === 'BLOCKED', 'canonical owner block is preserved');

$unknownLifecycle = $cycle;
$unknownLifecycle['lifecycle_state'] = 'UNREGISTERED_STATE';
al560IterationCheck($gate->decide($unknownLifecycle, $signals, $estimate)['status'] === 'INVALID_INPUT', 'unknown lifecycle state is not treated as active');

echo "AL560.30 iteration gate: PASS (17 assertions)\n";
