# EXP-641 — Atomic Candidate Memory Proposal Batch Validation Plan

**Status:** NOT_STARTED.  
**Specification:** `docs/architecture/00AR-04_AL-AR04-641_ATOMIC_CANDIDATE_MEMORY_PROPOSAL_BATCH_COMMIT.md`.  
**Execution:** local PHP/SQLite only; no GitHub Actions.

## EXP-641-001 — Later invalid proposal rolls back earlier record

- **Setup:** first proposal is valid; second proposal is missing a required field.
- **Expected:** InvalidArgumentException; first record is absent after rollback; no memory record rows remain.
- **Failure:** any earlier proposal survives the failed batch.

## EXP-641-002 — Provenance rollback

- **Setup:** first proposal writes a source descriptor, candidate record, source link and evidence; a later proposal fails validation.
- **Expected:** source descriptor and all associated rows are absent after rollback.
- **Failure:** orphan source/evidence/provenance remains.

## EXP-641-003 — Successful multi-proposal commit

- **Setup:** two valid proposals in one InternalResult.
- **Expected:** one COMPLETED summary with imported_count=2; both records are readable after commit.
- **Failure:** one proposal is missing or summary is returned before transaction commit.

## EXP-641-004 — Identical proposal is idempotent

- **Setup:** submit a batch whose record ID and canonical content already exist.
- **Expected:** item status UNCHANGED; no duplicate record or version is created.

## EXP-641-005 — Conflicting proposal does not overwrite

- **Setup:** existing record ID has different canonical content; batch also contains one independent valid proposal.
- **Expected:** first item CONFLICTED; existing record bytes/hash unchanged; independent candidate commits; summary COMPLETED_WITH_CONFLICTS.

## EXP-641-006 — Persistence exception after source write

- **Setup:** inject a repository failure after source insertion but before candidate/evidence completion.
- **Expected:** entire transaction rolls back; no partial source or candidate state remains.

## EXP-641-007 — Transaction scope cleanup

- **Setup:** force validation exception during a batch, then submit a new valid batch using the same MemoryRepository instance.
- **Expected:** first batch rolls back and clears all transaction scopes; second batch succeeds.
- **Failure:** MEMORY_TRANSACTION_NESTED_ROOT_FORBIDDEN on the second batch or leaked transaction state.

## Required evidence

Record commit SHA, PHP version, SQLite version, exact command, exit code, assertion output, database row counts before/after, source/evidence linkage reads and transaction-scope recovery result.

All scenarios remain NOT_STARTED until actually executed. Passing this focused test does not establish cross-store atomicity with UnifiedWorkingState.
