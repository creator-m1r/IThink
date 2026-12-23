# EXP-228 — Snapshot Read Fault Isolation

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Commands

- php AGI_php/tests/al272_98_recovery_manifest_immutable_registration.php
- php AGI_php/tests/al273_02_adversarial_recovery_evidence_verification.php
- php AGI_php/tests/al273_04_snapshot_read_fault_isolation.php

## Independent signed fixture

al27304CreateSignedRecoveryFixture() builds a new SQLite Memory Core and AL-182 ledger, creates an origin record, creates and signs AL-257 certificate and decision envelopes with ephemeral Ed25519 keys, records the decision, creates the sealed recovery manifest, and verifies provenance. It does not include another test file and does not perform manifest registration.

AL-272-98 consumes the builder and tests registration. AL-273-02's compatibility adapter consumes the same builder and performs the registration required by its adversarial assertions.

## Read fault boundaries

The new test injects a deterministic exception before each of nine reader boundaries:
- journal mode metadata;
- SQLite version metadata;
- schema version metadata;
- data version before evidence reads;
- exact Receipt revision;
- participant current head;
- exact participant revision;
- each expected event descriptor query (one descriptor in this fixture);
- data version after evidence reads.

For each fault, the test expects the exact exception to propagate, the read transaction to be rolled back, and the connection to remain query-only. No snapshot result may be returned.

## Expected assertions

39 executions:
- 1 CAS fixture assertion;
- 2 baseline snapshot assertions;
- 9 boundaries × 4 fault assertions.

## Runtime

NOT_RUN because pdo_sqlite is unavailable in the current PHP environment. CI NOT_INVOKED. No runtime pass is claimed.

## Boundaries

The fault seam throws only; it cannot supply or mutate evidence. This experiment is not a disk-failure or power-loss simulation. Cross-process WAL contention, checkpoint interruption, external signed database checkpoints, and multi-event manifest stress are deferred.
