<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\GoalStack;
use InvalidArgumentException;

/**
 * Read-only projection of the current operational GoalStack.
 * It deliberately does not pretend that an in-process stack is a durable goal registry.
 */
final class GoalStackInventoryProvider implements DependencyInventoryDomainProvider
{
    public function __construct(private readonly GoalStack $goalStack) {}

    public function domain(): string { return 'goal_registry'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('GOAL_STACK_PROVIDER_INPUT_INVALID');
        }
        $snapshot = $this->goalStack->inventorySnapshot();
        $stack = $snapshot['stack'] ?? null;
        $log = $snapshot['transition_log'] ?? null;
        $goal = $snapshot['goal_record'] ?? null;
        if (!is_array($stack) || !array_is_list($stack)
            || !is_array($log) || !array_is_list($log) || !is_array($goal)) {
            throw new InvalidArgumentException('GOAL_STACK_SNAPSHOT_SHAPE_INVALID');
        }
        $combinedCount = count($stack) + count($log);
        $truncated = $combinedCount > $limit;
        $stackBudget = min(count($stack), $limit);
        $stackRows = array_slice($stack, 0, $stackBudget);
        $remaining = max(0, $limit - count($stackRows));
        $logRows = array_slice($log, 0, $remaining);
        $unknownFields = $goal['unknownFields'] ?? null;
        $clarificationPlan = $goal['clarificationPlan'] ?? null;
        if (!is_array($unknownFields) || !is_string($clarificationPlan)) {
            throw new InvalidArgumentException('GOAL_RECORD_CLARIFICATION_METADATA_INVALID');
        }
        $inventory = [
            'goal_record' => $goal,
            'stack_entries' => $stackRows,
            'transition_log' => $logRows,
            'active_top' => $snapshot['active_top'] ?? null,
            'active_option' => $snapshot['active_option'] ?? null,
            'stack_depth' => count($stack),
            'transition_count' => count($log),
            'unknown_field_count' => count($unknownFields),
            'unknown_fields' => $unknownFields,
            'clarification_plan' => $clarificationPlan,
            'scope' => 'CURRENT_IN_PROCESS_GOAL_STACK_ONLY',
        ];
        $enumerationComplete = !$truncated
            && count($stackRows) === count($stack)
            && count($logRows) === count($log);
        $digest = hash('sha256', HypothesisMemoryRepository::encode([
            'domain' => 'goal_registry',
            'source_revision_no' => $sourceRevisionNo,
            'inventory' => $inventory,
            'enumeration_complete' => $enumerationComplete,
        ]));
        return [
            'domain' => 'goal_registry',
            'snapshot_id' => 'active-goal-stack-read:' . $digest,
            'source_revision_no' => $sourceRevisionNo,
            'coverage_complete' => false,
            'enumeration_complete' => $enumerationComplete,
            'evidence_ref' => 'active-goal-stack-manifest-sha256:' . $digest,
            'enumerated_node_count' => 0,
            'enumerated_edge_count' => 0,
            'enumerated_goal_count' => 1,
            'enumerated_stack_entry_count' => count($stackRows),
            'enumerated_transition_count' => count($logRows),
            'nodes' => [],
            'edges' => [],
            'goal_inventory' => $inventory,
            'unresolved_records' => [],
            'persistence_status' => 'IN_PROCESS_ONLY_NOT_DURABLE',
            'historical_completeness' => 'NOT_ESTABLISHED',
            'snapshot_consistency' => 'single_synchronous_in_process_projection',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'receipt_sha256' => $digest,
            'mutation_performed' => false,
        ];
    }
}
