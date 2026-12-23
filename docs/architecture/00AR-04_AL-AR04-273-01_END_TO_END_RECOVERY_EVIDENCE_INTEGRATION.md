# AL-AR04-273-01 — End-to-End Recovery Evidence Integration

**Status:** END_TO_END_SQLITE_AND_PROCESS_CRASH_FIXTURES_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-273-00, AL-272-98, AL-272-99, AL-272-95, AL-272-94, AL-182.

## 1. Objective

AL-273-00 connected the exact registered contract, pre-Receipt intent commitment, consistent Memory Core snapshot, and deterministic reconciler. AL-273-01 supplies an end-to-end integration fixture using:
- the actual AL-182 event ledger;
- the actual AL-257 signed approval and AL-272-97 provenance verifier through the AL-272-98 fixture;
- the actual AL-272-98 immutable contract registration;
- a separate SQLite Memory Core database;
- the production MemoryRepository transaction and CAS APIs;
- the production snapshot reader, reconciler, and unified orchestrator.

The test deliberately uses synthetic in-process records and never invokes an external adapter or protected operation.

## 2. Two-database boundary

The ledger fixture is bootstrapped by the existing AL-272-98 signed-provenance integration fixture. A new AL-273-01 contract is created from that verified origin and approval, then registered through RecoveryReceiptManifestRegistry::register().

The Memory Core fixture is stored in a separate SQLite database and opened through a different PDO object. The orchestrator receives:
- the existing AL-182 PDO connection;
- a fresh Memory Core PDO connection;
- exact ledger ID, contract ID, contract hash, operation ID;
- a fixture database identity label.

The snapshot connection is consumed by AL-272-95 and remains query_only after reading.

## 3. Non-circular event manifest

The pre-Receipt intent includes the participant CAS event descriptor. It intentionally does not include the Receipt creation event descriptor.

MemoryRepository's MEMORY_RECORD_CREATED event payload contains the Receipt content hash. Including that event payload in expected_events would place the Receipt hash inside intent_hash, while the Receipt content itself contains intent_hash. That would recreate the AL-272-99 hash cycle.

The Receipt record is therefore independently verified by its exact record ID, version, canonical content hash, and receipt_binding. Participant CAS events remain in the sealed expected event manifest and are verified by AL-272-94 plus AL-272-96.

This is an explicit protocol boundary, not an assertion that the Receipt creation event has been cryptographically bound by the pre-Receipt intent.

## 4. Crash harness

Worker: AGI_php/tests/al273_01_recovery_crash_worker.php  
Parent: AGI_php/tests/al273_01_end_to_end_recovery_evidence_integration.php

The worker executes one local MemoryRepository::transaction() containing:
1. participant compare-and-swap revision;
2. Receipt record creation.

It publishes an atomic marker at three checkpoints and waits. The parent terminates the worker process with signal 9, then opens a fresh SQLite connection, checks PRAGMA integrity_check, and calls the real UnifiedRecoveryEvidenceBinding::reconcile() path.

Each checkpoint runs in both DELETE and WAL journal modes: six process-crash scenarios total.

Expected classification:
- AFTER_FIRST_WRITE: root transaction is uncommitted; process death rolls back all staged rows; COMMIT_NOT_OBSERVED.
- AFTER_ALL_WRITES_BEFORE_COMMIT: participant and Receipt are staged but root transaction is uncommitted; process death rolls back all; COMMIT_NOT_OBSERVED.
- AFTER_COMMIT_BEFORE_ACK: root commit returned before process death; fresh connection sees the exact Receipt, participant revision, and expected event; COMMIT_CONFIRMED.

A durable commit followed by a lost acknowledgement is not retried. The test only observes the existing state.

## 5. Four reconciliation outcomes

The fixture covers all four AL-272-94 classifications through the production orchestration entry point:

| Outcome | Fixture |
|---|---|
| COMMIT_CONFIRMED | Worker killed after root COMMIT but before acknowledgement |
| COMMIT_NOT_OBSERVED | Worker killed before root COMMIT |
| COMMIT_PARTIAL_OR_CORRUPT | Participant CAS committed without the expected Receipt |
| COMMIT_UNKNOWN | Snapshot acquisition fails because the fixture database has no Memory Core schema |

AL-273-00 was extended so a snapshot-reader exception returns COMMIT_UNKNOWN with reason RECOVERY_SNAPSHOT_READ_FAILED. It does not expose SQL internals, claim that no commit occurred, or authorize retry.

## 6. Safety invariants

- The contract is registered before the synthetic Memory Core transaction starts.
- No transaction executor, external adapter, network action, or protected operation is invoked.
- No automatic replay, repair, retry, or release.
- execution_authorized=false, automatic_replay=FORBIDDEN, release_authority=NONE.
- The AL-257 approval remains non-authorizing.
- Trusted time, certificate revocation, AL-255/AL-256 scope re-execution, external database identity attestation, and privileged-administrator resistance remain outside this stage.
- The crash worker's marker file is test-harness IPC, not part of Memory Core persistence and not used as proof of commit.

## 7. Files and execution

- AGI_php/tests/al273_01_end_to_end_recovery_evidence_integration.php
- AGI_php/tests/al273_01_recovery_crash_worker.php
- Updated AGI_php/src/Memory/UnifiedRecoveryEvidenceBinding.php

Run:

php AGI_php/tests/al273_01_end_to_end_recovery_evidence_integration.php

The test reuses the AL-272-98 signed provenance fixture, creates six process-kill scenarios, checks four outcome classes, and asserts replay/authorization boundaries.

Authored assertion call sites: 15. Seven assertions are executed for each of six crash scenarios; eight additional assertions run once. Expected AL-273-01 assertion executions: 50, excluding the 31 prerequisite AL-272-98 assertions executed by the included fixture.

Runtime NOT_RUN because this environment has PDO and Sodium but does not have pdo_sqlite. CI NOT_INVOKED. Static delimiter-balance inspection is not a substitute for php -l or execution.

## 8. Next stage

AL-273-02 should extract the reusable signed provenance fixture from the AL-272-98 test into a dedicated fixture builder, remove test-to-test inclusion, and add adversarial cases:
- registration ledger replaced or truncated;
- contract or operation substitution;
- Receipt content replaced with a same-shaped object;
- participant revision advanced after the committed snapshot;
- duplicate expected-event candidates;
- WAL recovery after repeated reopen cycles;
- failure during snapshot acquisition at each individual read boundary.

No production executor should be introduced until authorization and provenance gates are independently resolved.
