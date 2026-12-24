# EXP-643 — Checkpoint and Result-Batch Reconciliation Validation

**Status:** planned; execution not started.  
**Rule:** ITHINK_NO_SIMPLIFICATION=TRUE. Do not collapse distinct failure modes into a generic mismatch.

1. Exact committed journal/checkpoint match => CONSISTENT.
2. PREPARED matching journal => OWNER_REVIEW_REQUIRED, no replay.
3. Current-cycle unreferenced committed journal => OWNER_REVIEW_REQUIRED.
4. Current-cycle unreferenced PREPARED journal => OWNER_REVIEW_REQUIRED.
5. Missing journal for checkpoint batch reference => BLOCKING_DISCREPANCY.
6. Same batch ID with altered output digest and recomputed envelope hash => BLOCKING_DISCREPANCY.
7. Proposal digest mismatch => BLOCKING_DISCREPANCY.
8. Receipt status/import count mismatch => BLOCKING_DISCREPANCY.
9. Corrupt checkpoint hash => INVALID_CHECKPOINT.
10. Duplicate journal batch ID => BLOCKING_DISCREPANCY.
11. Historical journal from another cycle => excluded from current-cycle matching.
12. Annotation with ambiguous invocation tuple => false, no mutation.
13. Annotation with forbidden field => rejected.
14. Repeated annotation of already populated field => rejected.
15. Confirm inspection leaves checkpoint and journal inputs unchanged.
16. Confirm no SQL, replay, promotion, procedure execution or external effects occur.
17. Alter proposal digest and recompute checkpoint hash; expect a semantic identity discrepancy.
18. Alter receipt imported count; expect receipt/checkpoint outcome discrepancy.
19. Supply no journals for a checkpoint batch reference; expect a blocking missing-journal finding.
20. Re-annotate an already annotated result; expect an overwrite rejection.
21. Snapshot serialized inputs before/after inspection; expect byte-identical caller-owned values.

Run locally only when a compatible PHP + SQLite environment is available:
- php -l src/Brain/Brainstem/UnifiedWorkingState.php
- php -l src/Brain/Brainstem/UnifiedMindRuntime.php
- php -l src/Brain/Brainstem/CognitiveResultBatchReconciler.php
- php tests/al643_cognitive_result_batch_reconciliation.php

Do not claim full integration based on isolated syntax checks. Do not run GitHub Actions.
