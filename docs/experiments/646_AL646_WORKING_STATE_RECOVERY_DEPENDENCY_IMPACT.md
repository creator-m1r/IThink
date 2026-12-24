# EXP-646 — Recovery Dependency Impact

**Status:** test fixture implemented; PHP execution not performed.  
**Rule:** ITHINK_NO_SIMPLIFICATION=TRUE. Unknown or incomplete dependency evidence blocks a full impact claim.

1. Complete valid graph computes transitive affected closure.
2. Pre-candidate nodes remain retained candidates.
3. Post-candidate nodes become affected roots.
4. A dependent of an affected source is transitively affected.
5. Output order is deterministic.
6. Exact AL-645 assessment is SHA-256 bound.
7. Exact dependency inventory is SHA-256 bound.
8. Candidate absent from the assessment is rejected.
9. Blocked AL-645 assessment is rejected.
10. System identity mismatch is rejected.
11. Incomplete dependency inventory is rejected.
12. Current checkpoint mismatch is rejected.
13. Missing graph endpoint is rejected.
14. Directed graph cycles are rejected.
15. Self-reference is rejected.
16. Duplicate node IDs are rejected.
17. Dependency temporal order is checked.
18. Invalid node content digest is rejected.
19. Missing edge provenance is rejected.
20. Nodes beyond current checkpoint are rejected.
21. Empty post-checkpoint impact has an explicit status.
22. Non-positive candidate revision is rejected.
23. Selection, restoration, mutation and authorization remain false.
24. Oversized inventories are rejected before graph traversal.
25. Blocked impact results label nodes UNASSESSED, never retained.

Local commands (not executed):
- php -l src/Brain/Brainstem/WorkingStateRecoveryImpactAnalyzer.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al646_working_state_recovery_dependency_impact.php
- php tests/al646_working_state_recovery_dependency_impact.php

No GitHub Actions workflow is invoked.
