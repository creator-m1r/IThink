# EXP-229 — Cross-Process WAL Concurrency and Checkpoint Verification

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Command

php AGI_php/tests/al273_05_cross_process_wal_checkpoint_verification.php

## Prerequisites

- PHP CLI with pdo_sqlite and pcntl.
- SQLite build supporting WAL mode.
- Writable local temporary directory.
- Two independently opened PDO connections in separate operating-system processes.

The test fails closed when a required extension or WAL mode is unavailable. It does not silently downgrade to a same-process-only test.

## Scenario

1. Create a file-backed Memory Core database in WAL mode with synchronous=FULL.
2. Create three participant records, advance each from revision 1 to revision 2 through MemoryRepository CAS, and create one exact Receipt.
3. Release setup PDO handles before pcntl_fork().
4. Reader child opens its own PDO connection, begins a transaction, and reads participant 1 at revision 2. It signals the parent only after the read has established the snapshot.
5. Parent opens an independent writer connection and commits participant 1 revision 3.
6. Parent attempts PRAGMA wal_checkpoint(TRUNCATE) while the child retains the old read transaction; expected result is busy=1.
7. Child repeats the query within the same transaction and must still observe revision 2. It commits and exits.
8. Parent retries the checkpoint; expected result is busy=0.
9. Run PRAGMA integrity_check.
10. Reopen through the production RecoveryReceiptSnapshotReader using a three-event manifest. Verify the exact historical revision 2, current head 3 for the advanced participant, unchanged hashes, all three event candidates, and the exact Receipt hash.

## Expected assertions\n\n22 assertion executions are authored: 3 fixture CAS checks, 8 process/checkpoint/snapshot setup checks, 9 per-participant checks, and 1 Receipt hash check. They remain NOT_RUN until executed in an environment with the required extensions.\n\n## Expected invariants

- A reader transaction does not mix a later committed head into its already-established WAL snapshot.
- A writer can commit a newer revision while a WAL reader remains active.
- A truncating checkpoint is not reported as complete while an older reader pins the WAL frames.
- Once the reader releases its transaction, the checkpoint can complete.
- Historical immutable versions, event candidates, and Receipt content remain readable after checkpoint and reopen.
- The production snapshot reader reports historical exact versions separately from current heads.

## Limitations

This is not a physical checkpoint-interruption, power-loss, kernel-crash, or disk-failure simulation. It verifies the public SQLite busy/checkpoint boundary with an actual independent process. No runtime or CI pass is claimed.
