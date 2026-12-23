# EXP-211 — AL-272-87 Owner Resolution Admission Coordinator

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 25

- EXP211-001 — Read-only preflight identifies a ready exact attempt.
- EXP211-002 — Preflight preserves the exact four-field ObjectRef.
- EXP211-003 — Preflight verifies the expected pinned content hash.
- EXP211-004 — Completed campaign is returned without owner admission.
- EXP211-005 — Waiting campaign does not consume an owner budget slot.
- EXP211-006 — Ambiguous prior intent blocks automatic replay.
- EXP211-007 — Circuit admission occurs before the exact owner read.
- EXP211-008 — OPEN circuit before cooldown blocks before budget reservation.
- EXP211-009 — OPEN cooldown expiry routes quota to RECOVERY_PROBE.
- EXP211-010 — HALF_OPEN recovery probe uses an independent budget.
- EXP211-011 — Initial attempts consume INITIAL owner quota.
- EXP211-012 — Subsequent attempts consume RETRY owner quota.
- EXP211-013 — Retry quota is shared across campaigns for one owner.
- EXP211-014 — Different owners have independent admission budgets.
- EXP211-015 — Fixed UTC-minute window boundary is calculated deterministically.
- EXP211-016 — Same request ID in same window reuses its immutable reservation.
- EXP211-017 — Same request ID in a later window is stale and requires review.
- EXP211-018 — Concurrent reservation for one deterministic slot fails closed.
- EXP211-019 — Budget record identity and canonical hash are verified.
- EXP211-020 — Budget policy drift inside one minute window is rejected.
- EXP211-021 — Budget history exceeding 10,000 reservations fails closed.
- EXP211-022 — Only a newly executed attempt records a circuit outcome.
- EXP211-023 — Recovered prior success is not counted twice.
- EXP211-024 — Transient timeout is counted by the circuit and can open it.
- EXP211-025 — Budget/circuit rejection performs no owner read and never reassigns owner.

## Additional integration obligations

- Race two distinct campaigns for the final INITIAL slot and prove only one receives admission.
- Race two distinct campaigns for the final RETRY slot and prove no quota oversubscription.
- Race two HALF_OPEN probes and confirm the circuit probe cap and recovery budget both hold.
- Kill the process after budget reservation but before attempt intent; confirm stale reservation blocks automatic replay.
- Kill the process after attempt intent but before outcome; confirm ATTEMPT_OUTCOME_UNKNOWN and no repeat owner read.
- Cause a circuit transition between preflight, budget reservation and authorization; confirm the call is blocked and budget consumption is visible.
- Exercise multiple application layers and verify only AL-272-85 owns retries.
- Measure minute-boundary bursts and determine whether a paced queue is required.
- Measure owner latency/throughput and justify production quota values.
- Enforce and test a per-owner in-flight semaphore in the production caller; it is not implemented by this coordinator.
- Verify network adapters enforce connect, TLS, first-byte and total deadlines, redirect rejection, DNS/IP policy and streaming byte limits.
- Verify an HTTP 429 or 5xx result is classified consistently by adapter, attempt controller and circuit.
- Verify policy changes across UTC windows are reviewed and recorded by deployment configuration management.

These integration obligations are not covered by the focused PHP harness.

## Execution record

No scenario has been executed by this plan. Record exact commit, PHP version, command, output, environment and reviewer approval only after a real run.
