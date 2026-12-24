<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';
require_once dirname(__DIR__) . '/src/GoalStack.php';

use IThink\AgiPhp\GoalRecord;
use IThink\AgiPhp\GoalStack;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\GoalStackInventoryProvider;

function al651Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-651: ' . $message);
}

$goal = new GoalRecord(
    question: 'Verify recovery inventory',
    whyImportant: 'Prevent unsafe rollback',
    inScope: 'Read-only analysis',
    outOfScope: 'Performing restore',
    successCriterion: 'Every dependency has evidence',
    hardConstraints: 'No mutation',
    desirableCriteria: GoalRecord::UNKNOWN,
    deadline: '2026-12-31',
    errorCost: 'высокая',
    reversibility: null,
    responsible: 'runtime-owner',
    mission: 'Build a verifiable cognitive system'
);
$stack = new GoalStack('Build a verifiable cognitive system', $goal);
$stack->pushSubgoal('Enumerate dependency domains', 'All installed providers enumerated');
$stack->activateOption([
    'name' => 'read_only_audit',
    'policy' => 'never_mutate',
    'exitSuccess' => 'audit_complete',
    'exitFail' => 'escalate',
    'maxTicks' => 5,
]);
$stack->registerOptionTick();

$provider = new GoalStackInventoryProvider($stack);
$before = $stack->inventorySnapshot();
$receipt = $provider->provide(13, 100);
$after = $stack->inventorySnapshot();
al651Check($provider->domain() === 'goal_registry', 'provider maps to required goal_registry domain');
al651Check($receipt['enumeration_complete'] === true, 'all active stack and transition entries enumerated');
al651Check($receipt['coverage_complete'] === false, 'transient stack never claims durable registry coverage');
al651Check($receipt['persistence_status'] === 'IN_PROCESS_ONLY_NOT_DURABLE', 'non-persistent source is explicit');
al651Check($receipt['historical_completeness'] === 'NOT_ESTABLISHED', 'missing history is not treated as empty history');
al651Check($receipt['goal_inventory']['goal_record']['question'] === 'Verify recovery inventory', 'goal question preserved');
al651Check($receipt['goal_inventory']['goal_record']['successCriterion'] === 'Every dependency has evidence', 'success criterion preserved');
al651Check($receipt['goal_inventory']['goal_record']['hardConstraints'] === 'No mutation', 'hard constraints preserved');
al651Check($receipt['goal_inventory']['goal_record']['desirableCriteria'] === GoalRecord::UNKNOWN, 'unknown criteria remain explicitly unknown');
al651Check(in_array('desirableCriteria', $receipt['goal_inventory']['unknown_fields'], true), 'unknown field list preserved');
al651Check(str_contains($receipt['goal_inventory']['clarification_plan'], 'desirableCriteria'), 'clarification plan accompanies unknown field');
al651Check($receipt['goal_inventory']['goal_record']['effectiveReversibility'] === 'необратимо (до выяснения: обратимость не оценена)', 'unassessed reversibility remains conservatively irreversible');
al651Check($receipt['goal_inventory']['active_top']['text'] === 'Enumerate dependency domains', 'active subgoal preserved');
al651Check($receipt['goal_inventory']['active_option']['name'] === 'read_only_audit', 'active option preserved');
al651Check($receipt['goal_inventory']['active_option']['ticksUsed'] === 1, 'option progress preserved');
al651Check($receipt['nodes'] === [] && $receipt['edges'] === [], 'no unsupported graph nodes or edges fabricated');
al651Check($receipt['mutation_performed'] === false, 'provider declares read-only behavior');
al651Check($before === $after, 'inventory does not mutate GoalStack');
$limited = $provider->provide(13, 1);
al651Check($limited['enumeration_complete'] === false, 'limit detects partial inventory');
al651Check($limited['enumerated_stack_entry_count'] + $limited['enumerated_transition_count'] <= 1, 'combined limit is respected');
$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(13, 100);
al651Check(in_array('goal_registry', $collection['registered_domains'], true), 'coordinator registers goal provider');
al651Check(!in_array('goal_registry', $collection['missing_domains'], true), 'goal provider removed from missing domains');
al651Check($collection['collection_complete'] === false, 'other absent source providers keep collection incomplete');
$badRevision = false;
try { $provider->provide(0, 10); } catch (InvalidArgumentException) { $badRevision = true; }
al651Check($badRevision, 'non-positive source revision rejected');
$badLimit = false;
try { $provider->provide(13, 10001); } catch (InvalidArgumentException) { $badLimit = true; }
al651Check($badLimit, 'limit above hard maximum rejected');

echo "AL-651 Goal stack inventory provider: PASS (25 assertions)\n";
