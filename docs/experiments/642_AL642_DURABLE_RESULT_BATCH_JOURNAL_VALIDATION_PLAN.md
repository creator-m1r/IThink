# EXP-642 — Durable Cognitive Result Batch Journal Validation Plan

Status: NOT_STARTED.
Specification: docs/architecture/00AR-04_AL-AR04-642_DURABLE_COGNITIVE_RESULT_BATCH_JOURNAL_AND_OWNER_DIRECTED_RECOVERY.md.
Execution: local PHP/SQLite only; no GitHub Actions.

## EXP-642-001 — Prepare durability and discovery
Prepare an envelope, reopen the same persistent SQLite database through a new gateway instance, and verify exact envelope bytes and digest survive.

## EXP-642-002 — Prepare idempotence
Prepare the same batch ID and exact envelope twice. Expect UNCHANGED and one logical journal record.

## EXP-642-003 — Batch identity collision
Reuse a batch ID with a changed goal or proposal payload. Expect rejection and no envelope overwrite.

## EXP-642-004 — Atomic proposal and receipt commit
Commit one valid proposal batch. Verify candidate, provenance and COMMITTED journal receipt become visible together.

## EXP-642-005 — Idempotent repeated commit
Commit a COMMITTED batch again. Expect UNCHANGED receipt and exactly one candidate record.

## EXP-642-006 — Rollback after later invalid proposal
First proposal is valid; a later proposal is invalid. Expect no earlier candidate write and journal remains PREPARED.

## EXP-642-007 — Failure history
Record the failed attempt. Verify envelope digest and payload remain unchanged while a new journal revision retains error class, message and time.

## EXP-642-008 — Explicit recovery only
List pending batches and all journal entries; verify no candidate write or journal status transition occurs. Only an explicit commit call may perform the operation.

## EXP-642-014 — Committed receipt discovery
Commit a batch, omit Working State checkpoint persistence, then enumerate journal records. Expect the COMMITTED receipt and exact envelope to remain discoverable for owner reconciliation.

## EXP-642-009 — Crash after prepare
Use two gateway instances over one persistent SQLite file. Prepare in instance A, destroy it, list from instance B and verify PREPARED survives.

## EXP-642-010 — Crash during commit
Inject failure after the first proposal writes but before journal CAS. Verify candidate writes and committed receipt roll back while the earlier PREPARED envelope remains.

## EXP-642-011 — Crash after commit before Working State checkpoint
Commit the journal and candidate batch, omit checkpoint persistence, reopen storage and verify receipt durability and idempotence. Working State reconciliation remains owner-controlled.

## EXP-642-012 — Runtime exception containment
Inject a proposal failure through UnifiedMindRuntime. Verify cycle continues toward checkpoint with PENDING_RECOVERY, exact proposals, batch ID, limitation and open question; no false COMMITTED status.

## EXP-642-013 — Journal preparation failure
Inject failure before PREPARED persistence. Verify runtime reports JOURNAL_PREPARATION_FAILED rather than PENDING_RECOVERY and does not claim a durable journal.

All scenarios remain NOT_STARTED until actually executed. Passing this focused test does not establish distributed atomicity between in-memory Working State and SQLite.
