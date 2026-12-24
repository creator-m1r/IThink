# EXP-651 — Active Goal Stack Inventory

**Status:** source projection, provider and standalone test added; PHP runtime not executed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Uses actual GoalRecord and GoalStack.
2. Preserves mission, goal, scope and success criterion.
3. Preserves hard and desirable constraints.
4. Preserves deadline, error cost and responsible party.
5. Preserves unknown-field list and clarification plan.
6. Preserves effective reversibility rule.
7. Preserves active subgoal and success condition.
8. Preserves active option and tick counter.
9. Preserves transition log and counts.
10. Applies a combined deterministic output limit.
11. Never fabricates immutable graph nodes or dependency edges.
12. Distinguishes enumeration completeness from registry coverage.
13. Declares current in-process scope and lack of persistence.
14. Does not infer empty historical record from absent durable event store.
15. Does not mutate GoalStack or execute any goal.
16. Optional gateway injection preserves previous constructor calls.
17. Coordinator reports other missing providers.
18. Invalid revision and excessive limit rejected.
19. No GitHub Actions workflow invoked.

Local commands (not executed):
- php -l src/GoalStack.php
- php -l src/Memory/GoalStackInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al651_goal_stack_inventory_provider.php
- php tests/al651_goal_stack_inventory_provider.php
