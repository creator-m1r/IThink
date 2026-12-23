# AL-AR04-273-04 — Independent Provenance Fixture and Read-Fault Isolation

**Status:** IMPLEMENTATION_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-273-03, AL-273-02, AL-272-98, AL-272-95.

## 1. Purpose

Remove test-to-test execution from signed provenance fixture construction and make every RecoveryReceiptSnapshotReader evidence-read boundary independently fault-testable.

The fixture builder constructs a fresh SQLite Memory Core + AL-182 ledger, stores an immutable origin, creates a synthetic AL-256 admission request, creates root/signer Ed25519 keys, signs the AL-257 certificate and human decision, records the signed decision, builds the AL-272-96 manifest contract, and verifies its provenance.

It does not register the manifest, authorize execution, execute a workflow, or replay an operation. Registration remains an explicit step in the caller.

## 2. Independent fixture construction

New reusable builder:

AGI_php/tests/fixtures/al273_04_signed_recovery_fixture.php

Function:

al27304CreateSignedRecoveryFixture(): array

Returned artifacts include:
- dedicated in-memory PDO connection;
- exact manifest claims and sealed contract;
- root public key;
- AL-182 experiment ID;
- AL-257 signed decision recording;
- provenance verification result;
- origin record and internal fixture assertion count.

The builder owns its construction scope. It does not include or execute another test file and does not capture another test's output buffer.

Migration:
- AL-272-98 now consumes the independent builder and continues to test immutable registration, idempotency, exact contract lookup, uniqueness, and append-only event enforcement.
- AL-273-02 compatibility adapter now consumes the same builder, then explicitly performs AL-182 immutable registration required by its adversarial checks.
- The previous transitional require of the AL-272-98 test from the AL-273-02 fixture has been removed.

The generated root and signer keys are ephemeral test keys. They are not production trust anchors and must never be treated as durable identities.

## 3. Read-fault seam

New interface:

AGI_php/src/Memory/RecoverySnapshotReadFaultInjector.php

The optional RecoveryReceiptSnapshotReader::read(..., ?RecoverySnapshotReadFaultInjector $faultInjector = null) parameter permits a test seam to throw immediately before a named read boundary.

The injector contract has only one operation: beforeRead(string $boundary): void. It cannot return rows, alter the manifest, replace PDO, change a snapshot field, or supply a reconciliation result. Production callers omit it. A failure propagates through the reader's existing exception path, rolls back the active read transaction, and leaves the dedicated connection in query-only mode.

Named boundaries covered:
1. snapshot.journal_mode
2. snapshot.sqlite_version
3. snapshot.schema_version
4. snapshot.data_version_before
5. receipt.exact_version
6. participant.current_version:<record_id>
7. participant.exact_version:<record_id>
8. events.expected_candidate:<zero_based_index> — invoked independently for each expected event descriptor SQL execution
9. snapshot.data_version_after

The Receipt data-table read establishes the SQLite data snapshot; metadata probes precede it. All later data reads execute in the same read transaction.

## 4. Fault isolation experiment

Test:

AGI_php/tests/al273_04_snapshot_read_fault_isolation.php

The test builds a real Memory Core database with a participant CAS revision, Receipt, and matching CAS event. It first verifies that an uninjected snapshot is consistent. It then opens a fresh reader connection for each named boundary and injects one exception.

For each injected failure, assertions require:
- an exception is observed;
- exact injected failure identity is preserved;
- the read transaction is no longer active (rollback occurred);
- PRAGMA query_only remains enabled.

No injected failure may return a snapshot, empty event set, COMMIT_NOT_OBSERVED, or any other reconciliation status.

Expected assertion executions: 39:
- 1 CAS fixture assertion;
- 2 baseline snapshot assertions;
- 9 read boundaries × 4 fail-closed assertions.

## 5. Safety and scope

- The fault injector can only abort; it cannot inject or replace evidence.
- The snapshot reader remains read-only and uses one transaction.
- No retry, repair, replay, execution, or release occurs.
- execution_authorized=false.
- automatic_replay=FORBIDDEN.
- release_authority=NONE.

The seam is a deterministic software fault boundary. It is not a simulation of disk failure, power loss, kernel I/O faults, or SQLite corruption.

## 6. Files

- AGI_php/tests/fixtures/al273_04_signed_recovery_fixture.php
- AGI_php/tests/fixtures/al273_02_signed_recovery_fixture.php
- AGI_php/tests/al272_98_recovery_manifest_immutable_registration.php
- AGI_php/src/Memory/RecoverySnapshotReadFaultInjector.php
- AGI_php/src/Memory/RecoveryReceiptSnapshotReader.php
- AGI_php/tests/al273_04_snapshot_read_fault_isolation.php
- docs/experiments/228_AL273_04_SNAPSHOT_READ_FAULT_ISOLATION.md

## 7. Execution

Commands:

- php AGI_php/tests/al272_98_recovery_manifest_immutable_registration.php
- php AGI_php/tests/al273_02_adversarial_recovery_evidence_verification.php
- php AGI_php/tests/al273_04_snapshot_read_fault_isolation.php

All require PHP CLI with pdo_sqlite; the provenance tests also require Sodium. Runtime NOT_RUN in the current environment because pdo_sqlite is unavailable. CI NOT_INVOKED. No runtime pass is claimed.

Static delimiter inspection is not equivalent to PHP syntax lint or runtime execution.

## 8. Deferred

- Cross-process WAL reader/writer contention and checkpoint interruption.
- External signed checkpoints against privileged full-database replacement or truncation.
- Per-event fault injection is now available per expected event descriptor; stress testing with large manifests and the 1,000-event upper bound remains future work.
- Certificate revocation, trusted-time attestation, and original AL-255/AL-256 bundle re-execution remain outside this fixture builder's claims.

## 9. Next stage

AL-273-05 should verify:
- cross-process WAL readers and writers under deterministic barriers;
- checkpoint interruption and subsequent reopen/integrity behavior;
- fault injection for every expected event descriptor in a multi-event manifest;
- consumer compatibility for the expanded participant result schema;
- independent external checkpoint design for detection of privileged full-database replacement.

No replay or release authority should be introduced.
