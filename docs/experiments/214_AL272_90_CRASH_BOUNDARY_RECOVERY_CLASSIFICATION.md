# EXP-214 — AL-272-90 Crash Boundary Recovery Classification

**Status:** NOT_STARTED  
**Implementation:** AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Network/adapter:** NOT_PERFORMED

## Objective

Verify that crash recovery classification remains conservative at each local/remote boundary and never authorizes replay from missing or ambiguous evidence.

## Scenario matrix

### A. Gate and admission
- EXP214-001 — invalid gate journal stops recovery.
- EXP214-002 — FREE gate is not treated as an active admission.
- EXP214-003 — HELD gate with exact owner/fence is eligible for inspection only.
- EXP214-004 — QUARANTINED gate uses verified phase-before-quarantine.
- EXP214-005 — missing phase-before-quarantine does not get inferred.
- EXP214-006 — stale gate revision invalidates supervisor binding.

### B. Budget
- EXP214-007 — crash after reservation preserves reservation.
- EXP214-008 — no implicit budget refund after circuit denial.
- EXP214-009 — no implicit refund after worker death.
- EXP214-010 — same request reservation can be recognized only by exact immutable ID and policy.
- EXP214-011 — reservation identity/hash mismatch stops recovery.

### C. Circuit authorization
- EXP214-012 — crash during authorization with CLOSED circuit requires exact ledger inspection.
- EXP214-013 — HALF_OPEN authorization remains held for human circuit reconciliation.
- EXP214-014 — OPEN/HALF_OPEN state mismatch blocks pre-dispatch release.
- EXP214-015 — circuit ledger conflict prevents gate release.
- EXP214-016 — already-recorded circuit outcome is not duplicated.

### D. Intent and dispatch
- EXP214-017 — no intent + verified pre-dispatch termination can be eligible after approval.
- EXP214-018 — no intent + no supervisor evidence remains held.
- EXP214-019 — no intent + incomplete process scope remains held.
- EXP214-020 — no intent + dispatch-capable child remains held.
- EXP214-021 — immutable intent + absent dispatch checkpoint is UNKNOWN, not ABSENT.
- EXP214-022 — immutable intent + dispatch-start is quarantined without outcome.
- EXP214-023 — missing dispatch state is UNKNOWN.
- EXP214-024 — intent identity/hash mismatch blocks recovery.

### E. Outcome and local reconciliation
- EXP214-025 — verified outcome requires verified intent.
- EXP214-026 — verified outcome requires dispatch-start evidence.
- EXP214-027 — verified outcome with no circuit event permits local-only reconciliation.
- EXP214-028 — verified outcome and verified circuit event permit exact gate release precondition checks.
- EXP214-029 — circuit outcome conflict stops recovery.
- EXP214-030 — outcome hash mismatch stops recovery.
- EXP214-031 — adapter response held only in volatile memory is not a durable outcome.
- EXP214-032 — gate release response loss is reconciled by inspection, not adapter replay.

### F. Non-effects and governance
- EXP214-033 — classifier never performs network I/O.
- EXP214-034 — classifier never enables automatic replay.
- EXP214-035 — classifier never refunds a budget reservation.
- EXP214-036 — classifier never performs scientific validation.
- EXP214-037 — classifier never promotes canonical knowledge.
- EXP214-038 — classifier never grants execution authorization.
- EXP214-039 — malformed or extra snapshot fields are rejected.
- EXP214-040 — authored assertion count is never represented as executed test count.

## Initial implementation mapping

Implemented, not executed:
- `AGI_php/src/Analysis/AdmissionCrashBoundaryClassifier.php` — pure fail-closed classifier for verified recovery snapshots.
- `AGI_php/tests/al272_90_crash_boundary_classifier.php` — authored contract tests (16 decision scenarios plus 2 malformed-input assertions).

Documentation:
- `docs/architecture/00AR-04_AL-AR04-272-90_CRASH_BOUNDARY_MATRIX_AND_DURABLE_RECOVERY_EVIDENCE.md`.

Not implemented:
- integration of classifier into `OwnerResolutionAdmissionReconciliationService`;
- transactional rechecks and exact-revision evidence binding in mutating recovery path;
- automated crash injection at all B00–B11 boundaries;
- supervisor-native adapter and production key governance;
- cross-host fencing or remote idempotency.

## Execution evidence requirements

A future run must record source commit SHA, PHP version, SQLite version, operating system, database journal mode, command, full stdout/stderr, scenario IDs, fixture hashes and reviewer. Any failed, skipped, unsupported, or unexecuted scenario must remain distinct. Do not mark the 40 planned scenarios as 40 passing tests.
