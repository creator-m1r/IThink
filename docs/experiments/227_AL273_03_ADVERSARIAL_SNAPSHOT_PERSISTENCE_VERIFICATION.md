# EXP-227 — Adversarial Snapshot and Persistence Verification

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Command

php AGI_php/tests/al273_03_adversarial_snapshot_persistence_verification.php

## Fixture

Uses the repository's actual database/schema/001_memory_core.sql, production MemoryRepository, RecoveryReceiptSnapshotReader, and RecoveryReceiptReconciler. A temporary SQLite database runs in WAL mode. The test is independent of the historical AL-272-98 test and does not require signed ledger setup.

## Expected assertions

28 assertion executions:
- CAS result: 1;
- WAL reopen cycles: 12 (integrity, current head, exact historical version hash × 4);
- baseline and later head: 8 (4 baseline and 5 later-head);
- duplicate candidate: 2;
- corrupted payload hash: 2;
- missing event table read failure: 1;
- final WAL integrity: 1.

The runtime counter printed by the test is authoritative. All assertions must pass before a runtime pass can be claimed.

## Coverage

- Four WAL checkpoint/close/reopen cycles.
- Exact immutable revision 2 verified after current head advances to revision 3.
- Current head reported independently as revision 3.
- Duplicate event candidates with distinct event IDs rejected as ambiguous.
- Event payload hash corruption classified as corrupt.
- Missing event table fails snapshot acquisition rather than fabricating an empty event list.
- Final WAL checkpoint and integrity check.

## Runtime

NOT_RUN because pdo_sqlite is not available in the current PHP environment. CI NOT_INVOKED. No test pass is claimed.

## Boundaries

This experiment does not test AL-182 signatures, approval certificate provenance, transaction authorization, external database checkpoints, or every individual SQL read boundary. The signed fixture extraction and detailed read-fault seam are AL-273-04 work.


The corrupted-hash case inserts a second event with a distinct ID and a forged payload_hash; it does not UPDATE the append-only memory_events table.
