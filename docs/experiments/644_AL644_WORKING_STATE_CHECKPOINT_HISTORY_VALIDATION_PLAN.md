# EXP-644 — Working-State Checkpoint History Verification

**Status:** planned; execution not started.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE. Keep Memory Core content integrity, Working State payload integrity and predecessor-chain integrity as separate checks.

**Implemented fixture count:** 18 assertions in `tests/al644_working_state_checkpoint_history.php`.

1. Complete three-revision valid chain => VERIFIED_COMPLETE.
2. Verify exact Memory Core content hash independently of state hash.
3. Verify canonical state hash independently of Memory Core content hash.
4. Alter predecessor pointer and recompute both local hashes => PREVIOUS_CHECKPOINT_HASH_LINK_MISMATCH.
5. Remove an intermediate revision => REVISION_NUMBER_GAP.
6. Reorder revisions => REVISION_ORDER_OR_DUPLICATE.
7. Duplicate a revision number => REVISION_ORDER_OR_DUPLICATE.
8. Change system identity inside history and recompute hashes => CHECKPOINT_SYSTEM_ID_CHANGED.
9. Decrease cycle => CYCLE_NUMBER_REGRESSION.
10. Decrease state version => STATE_VERSION_REGRESSION.
11. Advance cycle without advancing state version => CYCLE_ADVANCED_WITHOUT_STATE_VERSION_ADVANCE.
12. Give genesis a predecessor => GENESIS_PREVIOUS_HASH_NOT_NULL.
13. Omit history prefix but provide a valid latest suffix => INCOMPLETE_HISTORY.
14. Make expected current version differ from final revision => LATEST_REVISION_VERSION_MISMATCH.
15. Supply empty history => CHECKPOINT_HISTORY_EMPTY.
16. Confirm report never authorizes restore, recovery-point selection or mutation.
17. Exercise gateway with a missing checkpoint record => CHECKPOINT_HISTORY_NOT_FOUND.
18. Exercise gateway with unavailable Memory Core => MEMORY_UNAVAILABLE.
19. Exercise gateway with history above scan cap => suffix inspected, coverage_complete=false, status INCOMPLETE_HISTORY.
20. Verify exact revision reads use record_id + version_no and do not infer missing versions from current content only.

Local validation commands (not executed by this change):
- php -l src/Brain/Brainstem/WorkingStateCheckpointHistoryVerifier.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al644_working_state_checkpoint_history.php
- php tests/al644_working_state_checkpoint_history.php

Do not run GitHub Actions. A pure verifier test is not a substitute for gateway + SQLite integration validation.
