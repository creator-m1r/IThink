# AL-AR04-643 — Checkpoint and Durable Result-Batch Reconciliation

**Status:** implementation-backed read-only inspection contract; runtime integration and full-suite execution pending.  
**Owner:** existing UnifiedWorkingState, UnifiedMindRuntime and UnifiedMemoryGateway.  
**Dependencies:** AL-640 admission/quarantine; AL-641 atomic proposal transaction; AL-642 durable result-batch journal.

## 1. Defect addressed

AL-642 durably records the result envelope and receipt in SQLite, while the Working State checkpoint is a separate persistence boundary. The runtime previously appended the procedure result before it knew the durable batch outcome. Later local mutations to the PHP array did not update the already appended Working State record. Consequently, the checkpoint could omit the batch identifier, commit status and proposal digest needed to correlate its result with the journal.

This stage adds a narrowly scoped annotation operation to the existing Working State owner. It locates exactly one admitted result by the tuple (procedure_id, state_version_before, output_sha256), permits only four declared memory-batch metadata fields, and increments the Working State version. Missing or ambiguous matches are not guessed.

## 2. Result annotation

UnifiedWorkingState::annotateProcedureResult:
- requires non-empty procedure identity, non-negative invocation version and a lowercase SHA-256 output digest;
- matches exactly one existing procedure result by immutable invocation tuple;
- permits only memory_batch_id, memory_commit_status, memory_imported_count and memory_proposals_sha256;
- validates batch identifier syntax, status type, non-negative integer count and digest syntax;
- rejects overwriting existing annotation keys;
- returns false if zero or multiple procedure results match;
- increments state_version once and records state_version_after;
- never changes output, evidence, proposal content or verification status.

UnifiedMindRuntime invokes this method after the journal outcome is known and before final checkpoint persistence. Failure to annotate creates an explicit open question and limitation; the runtime does not fabricate a link.

## 3. Read-only reconciliation algorithm

CognitiveResultBatchReconciler::inspect(checkpoint, journals) is a deterministic pure inspection:
1. Validate checkpoint format, identity fields, types and canonical state hash.
2. Validate every journal envelope digest and unique batch identity.
3. Restrict comparisons to the checkpoint's system identity and current cycle. Historical journals from other cycles are not misclassified as missing current-cycle data.
4. For every checkpoint procedure result with a memory_batch_id, require one current-cycle journal with that ID. A result with non-empty proposals but no batch ID is separately surfaced as a review finding, including the explicit no-memory case. Stale-context quarantines with NOT_ATTEMPTED are intentionally excluded because their proposals must not be journaled or committed.
5. Compare procedure identity, output digest, proposal digest and recomputed output digest.
6. For COMMITTED journals, compare the durable receipt status and imported count with the checkpoint annotation. The idempotent replay status UNCHANGED is compatible with an original durable COMPLETED receipt when imported counts agree.
7. Surface PREPARED journals and unreferenced current-cycle journals for owner review.
8. Sort findings deterministically and return a report with explicit non-capabilities.

## 4. Finding codes

| Code | Severity | Meaning |
|---|---|---|
| CHECKPOINT_INVALID_OR_HASH_MISMATCH | BLOCKING | Checkpoint cannot be trusted as an input snapshot. |
| JOURNAL_ENTRY_INVALID | BLOCKING | Journal envelope or metadata fails validation. |
| DUPLICATE_JOURNAL_BATCH_ID | BLOCKING | Ambiguous journal identity. |
| CHECKPOINT_PROCEDURE_RESULT_INVALID | BLOCKING | Malformed procedure result entry. |
| CHECKPOINT_BATCH_JOURNAL_MISSING | BLOCKING | Checkpoint points to no matching current-cycle journal. |
| CHECKPOINT_BATCH_REFERENCE_DUPLICATED | BLOCKING | More than one result references the same batch. |
| BATCH_CHECKPOINT_IDENTITY_MISMATCH | BLOCKING | Procedure, output or proposal identity differs. |
| COMMITTED_RECEIPT_CHECKPOINT_OUTCOME_MISMATCH | BLOCKING | Durable receipt and checkpoint outcome differ. |
| BATCH_JOURNAL_STATE_UNKNOWN | BLOCKING | Journal is neither PREPARED nor COMMITTED. |
| PREPARED_BATCH_REQUIRES_OWNER_REVIEW | REVIEW | Durable proposal batch remains uncommitted. |
| UNREFERENCED_PREPARED_BATCH | REVIEW | Current-cycle prepared batch lacks checkpoint linkage. |
| UNREFERENCED_CURRENT_CYCLE_BATCH | REVIEW | Current-cycle journal lacks checkpoint linkage. |
| PROPOSALS_NOT_JOURNALED_NO_MEMORY | REVIEW | Non-empty proposals could not be journaled because no memory repository was available. |
| PROPOSAL_BATCH_ID_MISSING | REVIEW | Non-empty proposals have no durable batch identity. |

## 5. Status semantics

- INVALID_CHECKPOINT: the checkpoint input fails integrity validation.
- BLOCKING_DISCREPANCY: at least one blocking finding exists.
- OWNER_REVIEW_REQUIRED: no blocking finding exists, but at least one review finding exists.
- CONSISTENT: no discrepancy was found within the declared checkpoint/cycle scope.

CONSISTENT means only that the inspected checkpoint and supplied current-cycle journal entries agree under this algorithm. It does not prove completeness of the journal query, semantic correctness of proposals, or validity of historical checkpoints.

## 6. Safety and ownership invariants

- No database writes, checkpoint writes, proposal replay, procedure execution, candidate promotion or external side effects.
- No automatic repair, rollback, merge or deletion.
- The reconciler has no MemoryRepository dependency and receives immutable values only.
- Historical journals outside the checkpoint's system/cycle scope are ignored for mismatch classification, not deleted or rewritten.
- Every finding carries a stable code and severity; ordering is deterministic.
- An owner-directed follow-up must define authorization, source checkpoint selection, exact expected journal versions and idempotent repair semantics before any mutation can be considered.

## 7. Implementation mapping

- UnifiedWorkingState::annotateProcedureResult: exact-tuple, allowlisted annotation.
- UnifiedMindRuntime: records the durable outcome in the canonical result before checkpointing.
- CognitiveResultBatchReconciler: pure read-only comparison.
- al643_cognitive_result_batch_reconciliation.php: adversarial fixtures for matching, prepared, unreferenced, identity mismatch, corrupt checkpoint and duplicate journal identity.

## 8. Validation status

The test file contains eighteen assertions and is registered in the standalone PHP runner. Execution status remains NOT_STARTED until run against the repository's PHP runtime and canonical autoloader. GitHub Actions are intentionally not used.
