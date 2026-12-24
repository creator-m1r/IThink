# AL-AR04-655 — Checkpoint-Bound Recovery Evidence Reconciliation

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Input:** one immutable Working State checkpoint, checkpoint-history verification report, dependency inventory, AL-654 consistency audit and caller-supplied expected revision.  
**Role:** reconcile whether those independently produced artifacts refer to the same checkpoint and expose their remaining limitations. This is not a recovery authorization.

## Algorithm

1. Reject a non-positive expected revision.
2. Validate the checkpoint envelope and recompute its canonical state hash after removing only `state_sha256`.
3. Require the inventory's checkpoint revision to equal the independently supplied revision and its state hash to equal the exact checkpoint hash.
4. Recompute the canonical full-checkpoint hash and compare it with the dependency inventory's source checkpoint digest.
5. Require the inventory format and explicit read-only/authorization flags.
6. Require the AL-654 receipt to have the expected format, structurally valid status and no mutation claim. A structurally valid but incomplete AL-654 result remains a limitation, not a pass.
7. Require each of the six contract domains to appear exactly once in the inventory coverage list. Missing, duplicate or malformed coverage is never normalized into success.
8. Require checkpoint-history verification to be `VERIFIED_COMPLETE`, cover the exact Working State version and system identity, and retain read-only/no-authorization flags.
9. Sort findings deterministically, preserve blocking errors separately from incompleteness limitations, and compute a canonical SHA-256 reconciliation digest.

## Status semantics

- `EVIDENCE_STRUCTURALLY_INVALID`: checkpoint identity/hash, revision binding, inventory format or AL-654 structural contract failed.
- `EVIDENCE_INCOMPLETE`: artifacts are structurally usable but inventory coverage, domain coverage, history verification or unresolved-dependency conditions are incomplete.
- `EVIDENCE_ALIGNED_REVIEW_REQUIRED`: exact checkpoint, history and six-domain inventory evidence are aligned. This status still does not select a recovery point or grant recovery authority.

## Non-claims and safety

The reconciler does not re-query the six source stores, prove cross-store atomicity, prove external-world truth, prove that all side effects were captured, prove semantic correctness of dependencies, or demonstrate that restoration would succeed. It does not choose a checkpoint, mutate Working State, restore memory, replay execution traces, dispatch external actions, or grant execution/restore authorization. `automatic_replay` remains `FORBIDDEN`.

## Validation

Standalone test: 18 assertions covering canonical checkpoint hash, revision and source-checkpoint binding, six-domain cardinality, history/system identity, AL-654 structural status, incomplete evidence, deterministic digest and no-authority guarantees.

Commands authored, not executed:
- `php -l src/Memory/WorkingStateRecoveryEvidenceReconciler.php`
- `php -l tests/al655_working_state_recovery_evidence_reconciler.php`
- `php tests/al655_working_state_recovery_evidence_reconciler.php`
- `php tests/run.php`

GitHub Actions are intentionally not invoked.
