# AL-AR04-272-93 — Memory Core Process-Crash Recovery Verification

**Status:** CRASH_HARNESS_AUTHORED / RUNTIME_NOT_RUN  
**Depends on:** AL-AR04-272-92 Memory Core atomic transaction boundary  
**PHP runtime:** NOT_RUN  
**SQLite DELETE/WAL:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Verify SQLite transaction recovery when a process is forcibly terminated at three distinct points:
1. after the first record revision has been staged, before COMMIT;
2. after two record revisions and a recovery receipt have been staged, before COMMIT;
3. after COMMIT has returned successfully, but before the worker acknowledges completion to its parent.

The test distinguishes a transaction that never committed from a committed transaction whose acknowledgement was lost.

## 2. Scope boundary: SQLite engine crash test, not repository-wrapper integration

The AL-272-93 child worker deliberately uses direct PDO/SQL statements inside one SQLite transaction. It does **not** call MemoryRepository::transaction() and does not claim to test the PHP repository wrapper's transaction-scope manager.

Reason: the repository transaction callback is contractually local-persistence-only and must not perform filesystem or process-control effects. A deterministic SIGKILL checkpoint requires an out-of-band marker. Putting that marker inside the MemoryRepository callback would violate the API contract being tested.

The division of proof is therefore explicit:
- AL-272-92 in-process tests exercise MemoryRepository::transaction(), nested SAVEPOINT behavior, CAS, and rollback semantics.
- AL-272-93 exercises SQLite's on-disk crash recovery for the same Memory Core tables and event/version/receipt shape, using an isolated test-only SQL worker and filesystem IPC marker.

The direct SQL worker is a test fixture, not production recovery code. It must never be reused as an application write path.

## 3. Harness

Files:
- AGI_php/tests/al272_93_memory_crash_worker.php
- AGI_php/tests/al272_93_memory_crash_recovery.php

The parent:
1. creates a fresh database from database/schema/001_memory_core.sql;
2. sets requested journal mode DELETE or WAL and synchronous=FULL;
3. seeds two records through MemoryRepository;
4. starts an independent PHP child process;
5. waits for a phase marker containing PID, canonical database path, and observed journal mode;
6. sends signal 9 to the child;
7. opens the same database using a fresh PDO connection;
8. runs PRAGMA integrity_check and verifies exact record versions, contents, receipt presence, and event count.

Usage:
- php AGI_php/tests/al272_93_memory_crash_recovery.php DELETE
- php AGI_php/tests/al272_93_memory_crash_recovery.php WAL

The harness requires proc_open/proc_terminate and POSIX signal semantics. Unsupported platforms must be reported as unsupported, not passed.

## 4. Expected state matrix

Initial fixture state: records A and B at version 1; exactly two creation events; no receipt.

| Crash point | Record A | Record B | Receipt | Events | Expected interpretation |
|---|---:|---:|---|---:|---|
| After first staged revision, before COMMIT | v1 | v1 | absent | 2 | Entire uncommitted transaction rolled back |
| After both revisions and receipt staged, before COMMIT | v1 | v1 | absent | 2 | Entire uncommitted transaction rolled back |
| After COMMIT returns, before acknowledgement | v2 | v2 | v1 | 5 | Commit is durable; acknowledgement is unknown |

The post-COMMIT case is the key ambiguity case. The parent must discover the exact receipt and both exact revisions from a fresh connection. It must not repeat the write transaction or invoke any external adapter.

## 5. Journal modes and durability controls

The harness runs each of the three crash points separately in DELETE and WAL modes. Both parent and worker set synchronous=FULL; the worker records and the parent asserts SQLite's numeric synchronous value is 2 (FULL), alongside the journal mode.

This verifies SQLite process-crash recovery under the tested runtime and filesystem. It does not prove power-loss durability for every filesystem, storage controller, virtualized disk, or deployment configuration.

## 6. Evidence recorded

Each scenario records:
- journal mode;
- worker PID;
- exact crash phase;
- process close code;
- fresh-connection readback outcome;
- SQLite integrity_check result;
- event count;
- external adapter calls = NOT_PERFORMED;
- automatic replay = FORBIDDEN.

A test run must additionally record source SHA, PHP version, PDO SQLite version, SQLite runtime version, OS/kernel, filesystem, synchronous setting, and exact command. Raw stdout/stderr and the database fixture hash should be retained by the test operator.

## 7. Safety invariants

- No network, adapter, model invocation, remote request, or production gate mutation occurs.
- The worker writes only to a newly created disposable test database.
- SIGKILL prevents graceful PHP shutdown from deciding transaction outcome.
- The parent never repairs or replays the interrupted transaction.
- A missing receipt after pre-COMMIT crash means no commit is observed; a present exact receipt after post-COMMIT crash means the commit is observed.
- Any inconsistent combination (receipt without both expected revisions, only one revision committed, event count mismatch, integrity failure) is a hard test failure and must not be auto-repaired.

## 8. Current verification status

The worker and parent harness are authored. They have not been executed. PHP CLI is available in the current inspection environment, but PDO SQLite/SQLite3 extensions are not present; therefore no runtime, DELETE, WAL, or crash-recovery result is claimed.

CI was not invoked.
