# EXP-655 — Checkpoint-Bound Recovery Evidence Reconciliation

**Status:** implementation and standalone test authored; PHP runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

- Added a read-only reconciliation stage over the exact Working State checkpoint, checkpoint history report, dependency inventory and AL-654 audit.
- Recomputes the checkpoint state hash and full source-checkpoint hash.
- Requires exact revision binding across the caller, inventory and AL-654 report.
- Requires all six domain names exactly once; does not infer a missing source from the presence of other providers.
- Requires history verification for the exact system identity and Working State version.
- Distinguishes structural invalidity from incomplete evidence and aligned-but-review-required evidence.
- Explicitly does not authorize restore, execution or replay and does not select a recovery point.
- 16 standalone assertions authored.
- GitHub Actions intentionally not invoked.

Runtime commands not executed:
- `php -l src/Memory/WorkingStateRecoveryEvidenceReconciler.php`
- `php -l tests/al655_working_state_recovery_evidence_reconciler.php`
- `php tests/al655_working_state_recovery_evidence_reconciler.php`
- `php tests/run.php`
