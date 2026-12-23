# EXP-215 — AL-272-91 Read-Only Recovery Snapshot Builder

**Status:** NOT_STARTED  
**Code:** AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Network/adapter:** NOT_PERFORMED

## Goal

Verify exact evidence assembly and prove that snapshot construction has no persistence side effects.

## Scenarios

- EXP215-001 — missing gate returns NO_GATE_TO_INSPECT.
- EXP215-002 — invalid owner ID is rejected.
- EXP215-003 — valid gate history is verified before snapshot creation.
- EXP215-004 — exact owner, request, worker and fencing token are retained.
- EXP215-005 — exact gate record version and journal head are retained.
- EXP215-006 — intent is read only by the gate-pinned record ID at immutable revision 1.
- EXP215-007 — outcome is read only by the gate-pinned record ID at immutable revision 1.
- EXP215-008 — wrong record type blocks snapshot.
- EXP215-009 — wrong namespace blocks snapshot.
- EXP215-010 — mutable intent/outcome version blocks snapshot.
- EXP215-011 — canonical content-hash mismatch blocks snapshot.
- EXP215-012 — outcome-to-intent link mismatch is INVALID.
- EXP215-013 — campaign/object/hash mismatch is INVALID.
- EXP215-014 — missing intent is UNKNOWN when gate phase implies intent should exist.
- EXP215-015 — intent without outcome remains quarantined.
- EXP215-016 — absent dispatch marker with immutable intent does not authorize replay.
- EXP215-017 — exact circuit history is verified.
- EXP215-018 — circuit outcome is checked against exact request ID.
- EXP215-019 — gate revision change during assembly blocks snapshot.
- EXP215-020 — gate journal-head change during assembly blocks snapshot.
- EXP215-021 — circuit sequence/head change during assembly blocks snapshot.
- EXP215-022 — supervisor booleans cannot be supplied by caller.
- EXP215-023 — human approval booleans cannot be supplied by caller.
- EXP215-024 — no network or adapter operation occurs.
- EXP215-025 — no gate, budget or circuit mutation occurs.
- EXP215-026 — no recovery receipt is fabricated by read-only builder.
- EXP215-027 — classifier output preserves no-replay and no-refund invariants.
- EXP215-028 — evidence read exceptions fail closed.
- EXP215-029 — snapshot is labeled non-atomic across records.
- EXP215-030 — mutation must re-read exact revisions inside future transaction boundary.

## Authored implementation

- AGI_php/src/Analysis/AdmissionRecoverySnapshotBuilder.php
- AGI_php/tests/al272_91_recovery_snapshot_builder.php — 16 authored assertions.

## Not implemented

- cross-record Memory Core transaction API;
- atomic multi-record recovery executor;
- immutable recovery receipt write;
- typed supervisor evidence and human approval binding;
- mutating gate release or circuit reconciliation;
- crash injection inside a multi-record transaction.

The existing repository API currently supplies per-record CAS, not an atomic multi-record transaction. Do not mark the transactional executor implemented until this prerequisite exists.

## Execution evidence

Record PHP version, SQLite version, OS, source commit, journal mode, command, full output, assertion IDs, fixture hashes and reviewer. Authored assertions must not be reported as executed or passing.
