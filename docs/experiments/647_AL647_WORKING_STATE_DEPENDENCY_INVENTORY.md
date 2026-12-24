# EXP-647 — Evidence-Bound Dependency Inventory

**Status:** test fixture committed; PHP execution not performed.  
**Rule:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Six complete receipts produce a complete inventory.
2. Local and external nodes are combined.
3. Explicit references become prerequisite-to-dependent edges.
4. Exact checkpoint SHA-256 is retained.
5. All six domains are listed.
6. Construction does not mutate or restore state.
7. Missing receipt blocks completeness and is identified.
8. Partial coverage blocks completeness.
9. Stale source revision blocks completeness.
10. Enumeration counts must reconcile.
11. Duplicate receipts are rejected.
12. Missing local annotations remain unresolved.
13. Checkpoint hash is recomputed.
14. Record content digest is recomputed.
15. Unknown endpoints are rejected.
16. References require evidence provenance.
17. Duplicate IDs across stores are rejected.
18. Unknown domains are rejected.
19. Invalid node hashes are rejected.
20. Edges without evidence are rejected.
21. Unsupported checkpoint format is rejected.
22. Non-positive revision is rejected.
23. Empty collections create no phantom unresolved records.
24. Arbitrary text is never interpreted as a dependency.
25. No restore authority is produced.

Local commands (not executed):
- php -l src/Brain/Brainstem/WorkingStateDependencyInventoryBuilder.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al647_working_state_dependency_inventory_builder.php
- php tests/al647_working_state_dependency_inventory_builder.php

No GitHub Actions workflow is invoked.
