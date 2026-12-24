# AL-AR04-651 — Active Goal Stack Inventory Provider

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Scope:** read-only projection of the existing operational GoalStack into the `goal_registry` provider domain. This is not a durable goal registry.

## Source audit

The repository contains `GoalRecord` and `GoalStack` in `AGI_php/src/GoalStack.php`. GoalRecord stores question, importance, scope boundaries, success criterion, hard constraints, desirable criteria, deadline, error cost, reversibility, responsible party and mission. It also exposes unknown fields and a mandatory clarification plan. An unassessed reversibility is treated as irreversible until clarified.

GoalStack stores an in-process stack, active option, option tick count and explicit push/pop/option transition log. No persistent goal repository, immutable goal version, durable event ledger or historical query API was found in the inspected PHP source. Therefore the provider's source scope is limited to the currently injected GoalStack instance.

## Snapshot extension

`GoalStack::inventorySnapshot()` is additive and read-only. It exposes:
- the complete GoalRecord projection;
- ordered stack entries with success conditions;
- active top entry;
- active option and ticks used;
- transition log;
- stack and transition counts;
- explicit scope marker.

It does not expose internal references for mutation and does not alter stack state.

## Provider algorithm

1. Validate positive source revision and hard limit 1..10,000.
2. Obtain one synchronous in-process snapshot.
3. Validate list/object shapes and GoalRecord clarification metadata.
4. Apply the shared limit to stack entries plus transition-log entries; preserve separate enumerated counts.
5. Preserve unknown fields and clarification plan as first-class data.
6. Hash a canonical manifest bound to the coordinator-supplied revision.
7. Emit no graph nodes or edges because this source lacks immutable creation revisions, state versions, cycles, and endpoint content hashes.
8. Set enumeration complete only when all stack and log entries fit the limit.
9. Always set coverage incomplete: a current operational stack cannot prove persistent registry or historical coverage.

## Completeness and safety

- `enumeration_complete` means the current in-process stack and its current transition log fit within the requested limit.
- `coverage_complete` is always false.
- `persistence_status=IN_PROCESS_ONLY_NOT_DURABLE`.
- `historical_completeness=NOT_ESTABLISHED`.
- The provider never executes goals, advances options, pops/pushes stack entries, writes memory, or authorizes actions.
- Missing historical events are not interpreted as evidence that no earlier goal transitions occurred.

## Integration

`UnifiedMemoryGateway` accepts an optional fourth constructor dependency `GoalStack`. Existing one-, two- and three-argument construction remains valid. The provider is registered only when a live GoalStack is explicitly injected.

## Validation

The standalone test contains 25 assertions for goal fields, unknown-value preservation, clarification plan, conservative reversibility, active subgoal/option/tick preservation, read-only snapshot equality, truncation, coordinator registration and missing-domain behavior.

Local commands (not executed):
- php -l src/GoalStack.php
- php -l src/Memory/GoalStackInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al651_goal_stack_inventory_provider.php
- php tests/al651_goal_stack_inventory_provider.php

No GitHub Actions workflow is invoked.
