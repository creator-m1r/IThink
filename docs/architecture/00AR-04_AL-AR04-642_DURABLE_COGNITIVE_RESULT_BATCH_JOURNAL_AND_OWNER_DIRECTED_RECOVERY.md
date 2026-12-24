# AL-AR04-642 — Durable Cognitive Result Batch Journal and Owner-Directed Recovery

Status: implementation-backed specification; full-suite execution pending.
Version: 1.0.0.
Owner: existing UnifiedMemoryGateway and MemoryRepository.
Dependencies: AL-640 result admission; AL-641 atomic proposal batches; existing append-only Memory Core record revisions.

## 1. Failure being closed

A procedure result is admitted and appended to the in-memory Working State before its memory proposals are committed. If proposal persistence throws, the exception previously escaped the cycle. The cycle could terminate before its checkpoint was persisted. This created two recovery hazards: an incomplete cycle result and an untracked memory-write attempt.

AL-642 persists an immutable result/proposal envelope before attempting candidate writes. The envelope is stored as a versioned Memory Core record in the existing unified memory namespace. It is not a second memory or a new knowledge store.

## 2. Identity and immutable envelope

The deterministic batch identity is derived from runtime identity, cycle, goal, procedure identity/version, invocation Working State version, output digest and proposal digest. The envelope retains runtime, cycle, goal and procedure identity; procedure version and invocation state version; output digest; and complete InternalResult serialization, including output, exact memory proposals, evidence references, limitations, verification status and warnings.

The envelope digest is computed from canonical serialization. Reusing one batch ID with a different envelope is an integrity collision and must be rejected, never overwritten.

## 3. State machine

- PREPARED: immutable envelope durably stored; no claim that candidate proposals have committed.
- COMMITTED: candidate proposal batch and the committed receipt were written in the same SQLite transaction.
- A failed commit leaves the journal PREPARED; a separate append-only record revision adds bounded attempt-failure metadata while preserving the original envelope.

Allowed transition: PREPARED to COMMITTED. No COMMITTED to PREPARED transition, overwrite, automatic retry, promotion or deletion is allowed.

## 4. Ordered protocol

1. Result admission succeeds under AL-640.
2. Runtime compare-and-appends the procedure result to Working State.
3. Runtime computes the deterministic batch ID and canonical envelope.
4. prepareResultBatch persists the journal record in its own SQLite transaction and returns only after commit.
5. commitPreparedResultBatch opens one MemoryRepository transaction.
6. It loads the journal, verifies record type, batch identity and envelope digest, and refuses non-PREPARED state.
7. It reconstructs the typed InternalResult and processes proposals in order using the existing AL-641 proposal writer and the same transaction context.
8. It appends a COMMITTED journal revision with the receipt using compare-and-swap before the transaction commits.
9. Candidate records, provenance, evidence and committed receipt therefore commit or roll back together.
10. If proposal validation or persistence throws, the transaction rolls back. The PREPARED journal remains durable because it was committed in step 4.
11. Runtime records a bounded failure attempt in a new revision, retains the complete proposals in Working State, creates an open question and limitation, and continues toward checkpoint persistence.

## 5. Owner-directed recovery

listResultBatchJournals is read-only and returns both PREPARED and COMMITTED journal entries, envelope identity/digest, exact envelope, bounded attempt history and committed receipt. listPreparedResultBatches is the pending-only projection. Neither method replays or commits.

commitPreparedResultBatch(batch_id) is explicit. A supervisor/owner may inspect the original result, evidence, limitations and failure history before invoking it. Repeated invocation after COMMITTED returns the durable receipt as UNCHANGED and does not duplicate candidates.

No constructor hook, cycle-start hook, background worker or automatic retry calls the commit method. PREPARED is not evidence that the underlying proposal is correct or approved.

## 6. Failure semantics and limits

- Journal prepare fails: no durable recovery guarantee can be claimed; proposals remain in the Working State result and are included in its checkpoint if the checkpoint can be persisted.
- Proposal transaction fails: all candidate/provenance/evidence writes and COMMITTED journal revision roll back; PREPARED envelope remains.
- Failure-history update fails: PREPARED envelope remains discoverable; the attempt may lack its explanatory failure revision.
- Crash after prepare and before commit: PREPARED envelope is discoverable.
- Crash during commit: SQLite commits both candidate batch and COMMITTED receipt or rolls both back.
- Crash after commit before Working State checkpoint: receipt remains durable and enumerable through listResultBatchJournals; checkpoint may lag and requires later owner reconciliation.
- No transaction spans in-memory Working State and SQLite. No distributed transaction or cross-process runtime lock is claimed.
- Pending enumeration scans a bounded record-version window; it is not an unbounded archival export.

## 7. Invariants

- AL642-I01: one deterministic batch ID identifies one exact immutable envelope.
- AL642-I02: same ID with different envelope digest is rejected.
- AL642-I03: PREPARED is durable before candidate commit is attempted.
- AL642-I04: proposal writes and COMMITTED receipt share one SQLite transaction.
- AL642-I05: failure of any proposal rolls back all earlier proposal writes.
- AL642-I06: failed commit leaves the envelope PREPARED and discoverable.
- AL642-I07: retry after COMMITTED returns the persisted receipt and does not duplicate candidates.
- AL642-I08: pending enumeration is read-only and never triggers replay.
- AL642-I09: replay requires explicit invocation of the prepared-batch commit API.
- AL642-I10: exact proposals, output, evidence references, limitations, warnings and verification status are retained.
- AL642-I11: candidate lifecycle and review requirements from AL-641 remain unchanged.
- AL642-I12: no automatic fact promotion, verification, execution, external side effect or authorization is introduced.
- AL642-I13: no atomicity between Working State memory and SQLite is claimed.
- AL642-I14: journal preparation failure is reported distinctly and is not mislabeled as durably recoverable.

## 8. Implementation mapping

- UnifiedMemoryGateway::prepareResultBatch: durable envelope.
- UnifiedMemoryGateway::commitPreparedResultBatch: atomic candidate and receipt commit.
- MemoryTransactionContext::compareAndSwapRecord: journal revision CAS.
- UnifiedMemoryGateway::recordResultBatchFailure: bounded attempt history.
- UnifiedMemoryGateway::listResultBatchJournals / listPreparedResultBatches: committed and pending discovery without replay.
- Runtime MEMORY_RESULT_BATCH_OUTCOME_RECORDED trace: checkpoint-visible batch identity and outcome, including preparation failure.
- UnifiedMindRuntime::runCycle: exception containment and checkpoint path.
- AL-641 commitProposalList: existing candidate writer.

## 9. Validation status

The focused test covers prepare idempotence, envelope collision, pending discovery, digest retention, atomic receipt, idempotent repeated commit, rollback after a later invalid proposal, and retained PREPARED state with failure history. It is registered in the standalone PHP runner. Execution status remains NOT_STARTED until run against the full repository runtime and SQLite schema. GitHub Actions are not used.
