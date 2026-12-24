# EXP-645 — Working State Recovery Candidate Assessment

**Status:** test fixture implemented; PHP execution not performed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE. Candidate ranking is never interpreted as a restore decision.

1. Complete verified history yields candidates for every prior revision.
2. Current checkpoint is the comparison baseline, never a rollback candidate.
3. Candidates rank newest-first, without selecting one.
4. System identity mismatch blocks all candidates.
5. Incomplete history blocks by default.
6. Explicitly permitting incomplete history still requires owner review.
7. An integrity-discrepancy report blocks all candidates.
8. State rollback limit independently rejects excessive state-version deltas.
9. Cycle rollback limit independently rejects excessive cycle deltas.
10. Candidate rejection retains all applicable reasons.
11. Single-revision history does not invent an earlier target.
12. Malformed checkpoint hash metadata blocks evaluation.
13. Non-contiguous revision metadata blocks ranking.
14. State-version regression is independently detected.
15. Cycle regression is independently detected.
16. Negative rollback limits are rejected.
17. Blank system identity is rejected.
18. Source history report is bound by deterministic SHA-256.
19. Owner confirmation remains mandatory.
20. Report always denies restore, mutation, selection and authorization.

Local commands (not executed):
- php -l src/Brain/Brainstem/WorkingStateRecoveryPlanAdvisor.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al645_working_state_recovery_assessment.php
- php tests/al645_working_state_recovery_assessment.php

No GitHub Actions workflow is invoked.
