# EXP-212 — AL-272-88 Owner In-Flight Gate and Admission Reconciliation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned focused scenarios:** 26

- EXP212-001 — First owner acquisition creates gate and fencing generation 1.
- EXP212-002 — A second campaign for the same owner is rejected while held.
- EXP212-003 — Different owners have independent gate records.
- EXP212-004 — Stale fencing token cannot advance a held gate.
- EXP212-005 — Gate cannot release from an unsafe pre-outcome phase.
- EXP212-006 — Every valid lifecycle transition appends a CAS revision.
- EXP212-007 — Stale expected Memory Core version returns CAS_VERSION_CONFLICT.
- EXP212-008 — Gate journal revision sequence is contiguous.
- EXP212-009 — Gate journal verifies every exact historical revision hash.
- EXP212-010 — Gate journal rejects a broken previous-event hash.
- EXP212-011 — Gate journal rejects record identity or namespace substitution.
- EXP212-012 — Quarantine prevents automatic takeover by a second worker.
- EXP212-013 — Wall-clock passage does not release a held or quarantined gate.
- EXP212-014 — Pre-dispatch release requires worker-termination attestation.
- EXP212-015 — Pre-dispatch release requires explicit dispatch-absence evidence.
- EXP212-016 — Existing attempt intent forbids pre-dispatch release.
- EXP212-017 — CLOSED circuit authorization is persisted before outcome recording.
- EXP212-018 — CLOSED outcome without an authorization permit is rejected.
- EXP212-019 — Exact immutable outcome can restore a quarantined gate.
- EXP212-020 — Circuit outcome already recorded is not counted twice.
- EXP212-021 — Intent without outcome leaves owner quarantined and forbids replay.
- EXP212-022 — Reconciliation performs no network request.
- EXP212-023 — Crash after circuit outcome but before gate release only releases the gate.
- EXP212-024 — Repeated cancellation of a pre-dispatch CLOSED permit is idempotent.
- EXP212-025 — A rehashed but broken predecessor-event chain is rejected.
- EXP212-026 — A substituted owner namespace is rejected.

## Additional integration obligations

- Run simultaneous acquisition attempts from separate PHP processes against the same SQLite file; prove only one receives the gate.
- Repeat under SQLITE_BUSY, process termination and SQLite journal recovery.
- Verify every production worker uses the same canonical SQLite file; independent local DB files are not coordinated.
- Test crash after each individual lifecycle checkpoint and before/after each Memory Core commit.
- Verify a supervisor's termination reference is checked against an actual process supervisor, not merely supplied as a string.
- Verify the external adapter's connect, TLS, first-byte and total request deadlines.
- Determine whether the external owner can accept and enforce fencing generations; until then, local fencing is not remote fencing.
- Test HALF_OPEN crash before intent and ensure the probe slot is not automatically recycled.
- Test CLOSED permit cancellation and repeated pre-dispatch reconciliation idempotency.
- Verify budget reservations remain consumed when later admission stages fail.
- Verify circuit policy remains pinned across the full owner event history.
- Verify all exact attempt intent/outcome links remain bound to the same ObjectRef and expected content hash.
- Perform load tests for long-held owner gates and operational quarantine procedures.

These integration obligations are not counted among the 26 focused harness assertions and have not been executed.

## Execution record

No scenario has been executed by this plan. Record exact commit, PHP version, command, output, environment and reviewer approval only after a real run.
