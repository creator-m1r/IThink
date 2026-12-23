# EXP-216 — Memory Core Atomic Multi-Record Transaction

**Status:** NOT_STARTED  
**Code:** AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**External effects:** NOT_PERFORMED

## A. In-process atomicity

- EXP216-001 — successful transaction commits two record CAS revisions.
- EXP216-002 — receipt record commits with both CAS revisions.
- EXP216-003 — one event per committed record mutation is durable.
- EXP216-004 — exception after first CAS rolls back first CAS.
- EXP216-005 — exception after second CAS rolls back both CAS revisions.
- EXP216-006 — exception after receipt insert rolls back receipt and all revisions.
- EXP216-007 — failed record creation rolls back namespace creation.
- EXP216-008 — stale CAS on second record rolls back earlier successful CAS.
- EXP216-009 — nested mutator SAVEPOINT release does not commit root transaction.
- EXP216-010 — nested mutator failure rolls back only its savepoint when handled by caller.
- EXP216-011 — outer exception after handled savepoint failure rolls back all successful later writes.
- EXP216-012 — nested root transaction is rejected.
- EXP216-013 — unmanaged PDO transaction is rejected.
- EXP216-014 — standalone storeRecord retains standalone commit behavior.
- EXP216-015 — standalone reviseRecord retains standalone commit behavior.
- EXP216-016 — standalone CAS conflict retains standalone rollback behavior.
- EXP216-017 — append-only version/event triggers remain active.
- EXP216-018 — transaction context does not expose PDO or transaction control methods.
- EXP216-019 — transaction callback exceptions propagate without swallowing original error.
- EXP216-020 — repository transaction stack is empty after successful commit and rollback.

## B. Process crash recovery

- EXP216-021 — child process killed after first write but before COMMIT; no writes survive.
- EXP216-022 — child process killed after all writes but before COMMIT; no writes survive.
- EXP216-023 — child process exits after COMMIT before acknowledgement; all writes and receipt survive.
- EXP216-024 — restart/readback resolves committed receipt without replaying transaction.
- EXP216-025 — restart/readback identifies absent receipt after pre-COMMIT crash.

## C. Independent-process contention

- EXP216-026 — two processes contend on the same record in DELETE journal mode.
- EXP216-027 — two processes contend on distinct records in DELETE journal mode.
- EXP216-028 — two processes contend on the same record in WAL mode.
- EXP216-029 — two processes contend on distinct records in WAL mode.
- EXP216-030 — SQLITE_BUSY/LOCKED aborts the whole transaction with no partial writes.
- EXP216-031 — no automatic retry occurs while a transaction is open.
- EXP216-032 — post-conflict retry requires rereading exact versions and rebuilding plan.

## D. Environment and evidence

- EXP216-033 — record PHP and PDO SQLite versions.
- EXP216-034 — record SQLite runtime version and compile options.
- EXP216-035 — record journal_mode, synchronous, busy_timeout, filesystem and OS.
- EXP216-036 — record command, process IDs, exit codes, stdout/stderr and source SHA.
- EXP216-037 — verify every expected record/version/hash and receipt after restart.
- EXP216-038 — preserve unsupported, skipped, failed, and not-run as distinct statuses.

## Authored code

- AGI_php/src/Memory/MemoryRepository.php — transaction root plus savepoint-aware nested mutation scopes.
- AGI_php/src/Memory/MemoryTransactionContext.php — narrow local persistence capability.
- AGI_php/tests/al272_92_memory_core_atomic_transaction.php — 22 authored assertions.

## Execution status

No PHP lint or runtime execution has been performed. No process crash test, DELETE/WAL multiprocess test, or CI workflow has been run. The test file's authored assertion count is not evidence of passing execution.
