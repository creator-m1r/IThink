# AL-AR04-272-92 — Memory Core Atomic Multi-Record Transaction Boundary

**Status:** ATOMIC_TRANSACTION_API_AUTHORED / CRASH_AND_MULTIPROCESS_VERIFICATION_PENDING  
**Depends on:** AL-AR04-272-91, Memory Core append-only record/version/event invariants  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Purpose

Provide one SQLite transaction boundary for a coordinated set of Memory Core writes. A recovery operation must be able to update several records and append its durable receipt such that either all local writes become durable together or none do.

This is a storage primitive. It does not decide whether a recovery action is scientifically valid, whether a gate may be released, or whether an external operation may be repeated.

## 2. Implemented API

### MemoryRepository::transaction(callable $operation): mixed

The method:
1. Rejects a nested root transaction request.
2. Opens one root PDO/SQLite transaction.
3. Creates a MemoryTransactionContext with narrow local persistence operations.
4. Invokes the callback.
5. Commits once after the callback returns.
6. Rolls back the root transaction if the callback throws.

The callback must remain a local persistence operation. It must not perform network calls, adapter calls, filesystem writes, process execution, or other effects SQLite cannot roll back.

### MemoryTransactionContext

The context exposes:
- getRecord(record_id, exact_version);
- storeRecord(record);
- compareAndSwapRecord(record_id, expected_version, content, reason, actor, status, occurred_at).

It does not expose PDO, begin/commit/rollback controls, adapter registries, HTTP clients, process launchers, or filesystem operations.

The context's CAS method converts every non-CAS_UPDATED result into an exception. Unless explicitly caught by the caller, this aborts the complete outer transaction. Recovery code should not catch a CAS conflict and continue with a partially applied plan.

## 3. Nested repository mutation scopes

Existing MemoryRepository mutators historically opened and committed their own PDO transactions. To preserve their standalone behavior while allowing composition:
- the outer transaction owns the root PDO transaction;
- each existing mutator invoked inside it opens a uniquely named SQLite SAVEPOINT;
- successful mutators RELEASE only their savepoint;
- failed mutators ROLLBACK TO and RELEASE only their savepoint;
- only the outer transaction method commits the root transaction.

Namespace creation for storeRecord now occurs inside its mutation scope. Duplicate record rejection therefore cannot leak a newly created namespace from a failed nested write.

A nested root call to transaction() is forbidden. A PDO transaction started outside MemoryRepository is also rejected; otherwise repository code could accidentally commit or roll back a transaction it does not own.

## 4. Atomicity contract

Within one database connection and one root transaction:
- all record-version inserts, current-version updates, typed projections, and memory event inserts participate in the same SQLite transaction;
- a recovery receipt stored through the transaction context participates in that same transaction;
- a thrown exception before root COMMIT rolls back all nested savepoints and all earlier writes;
- a later CAS conflict must cause the outer transaction to roll back earlier successful CAS operations when the conflict propagates;
- append-only triggers remain active; rollback removes uncommitted inserts without updating or deleting previously committed history.

This is local database atomicity. It is not a distributed transaction and does not roll back external adapter calls, filesystem writes, messages, or remote side effects. No such external operation may occur inside the callback.

## 5. SQLite contention and crash semantics

The current implementation uses PDO::beginTransaction() for the root transaction. It does not silently retry SQLITE_BUSY or SQLITE_LOCKED inside the transaction. A lock or write-upgrade failure must propagate and abort the local transaction. The caller must reread exact revisions and construct a fresh plan before any retry.

The current root begin mode is PDO's SQLite transaction mode; this phase does not claim BEGIN IMMEDIATE semantics. Separate DELETE-journal and WAL contention tests are required before selecting or changing lock acquisition behavior.

Crash expectations to verify:
- process termination before COMMIT: SQLite recovery must expose none of the uncommitted versions, events, typed projections, namespace rows, or receipt;
- process termination after successful COMMIT but before caller acknowledgement: all writes may be durable; caller must reread the exact receipt and must not blindly repeat the transaction;
- ambiguous COMMIT error: outcome is UNKNOWN until exact readback establishes whether the receipt and every expected revision exist.

Durability depends on the deployed SQLite journal mode, synchronous setting, filesystem, and storage hardware. This API alone does not establish power-loss durability across every environment.

## 6. Recovery receipt use

The receipt should be inserted with MemoryTransactionContext::storeRecord inside the same outer transaction as all recovery state changes. It should bind:
- owner/request/worker/fencing identity;
- exact gate and circuit revisions;
- exact intent/outcome IDs, versions, and hashes;
- decision and classifier revision;
- before/after record versions and hashes;
- typed supervisor evidence and human approval references, if the action requires them;
- explicit non-effects and operation actor/reason/time.

The receipt is not a scientific validation result and does not independently authorize gate release.

## 7. Authored test

AGI_php/tests/al272_92_memory_core_atomic_transaction.php contains 22 authored assertions covering:
- multi-record CAS and receipt commit;
- rollback of two record revisions, receipt, events, and namespace creation;
- CAS conflict aborting an earlier successful CAS;
- handled nested savepoint failure without aborting the root transaction;
- nested root transaction rejection;
- unmanaged external PDO transaction rejection;
- root transaction closure after commit and rollback.

Authored assertions are NOT executed tests. PHP lint/runtime remains NOT_RUN.

## 8. Explicitly not implemented or proven

- crash/SIGKILL injection before and after COMMIT;
- independent-process DELETE and WAL contention tests;
- power-loss durability;
- production busy-timeout policy;
- cross-database or remote distributed transactions;
- typed supervisor/human approval integration;
- mutating recovery executor and immutable AL-272-91 receipt schema;
- proof that callers never capture external capabilities in transaction callbacks (this remains an enforced API contract and review requirement, not a PHP language sandbox).

No CI workflow is invoked.
