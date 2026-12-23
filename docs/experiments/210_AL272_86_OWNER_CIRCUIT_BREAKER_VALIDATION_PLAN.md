# EXP-210 — AL-272-86 Owner Circuit Breaker Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 42

- EXP210-001 — An owner with no event history begins CLOSED without a fabricated event.
- EXP210-002 — A CLOSED circuit permits an owner request.
- EXP210-003 — Authorization preserves latest-fallback prohibition.
- EXP210-004 — Owner outage cannot reassign work to another owner.
- EXP210-005 — Transient failure below threshold leaves circuit CLOSED.
- EXP210-006 — Success resets consecutive transient failure streak.
- EXP210-007 — Failure threshold transitions CLOSED to OPEN.
- EXP210-008 — First OPEN duration equals configured base cooldown.
- EXP210-009 — OPEN rejects before cooldown expiry.
- EXP210-010 — OPEN rejection does not authorize an external request.
- EXP210-011 — Cooldown expiry records HALF_OPEN transition.
- EXP210-012 — HALF_OPEN reserves probe slot before external request.
- EXP210-013 — Repeated active probe request ID returns PROBE_OUTCOME_UNKNOWN and is not permitted.
- EXP210-039 — A claimed probe with no outcome cannot be automatically replayed after process interruption.
- EXP210-040 — Human manual close preserves the processed-request idempotency set.
- EXP210-041 — A previously processed request outcome cannot be replayed after manual close.
- EXP210-042 — CLOSED-state outcome recording is rejected without a persisted admission permit.
- EXP210-014 — Unique second probe can be reserved within configured limit.
- EXP210-015 — Probe request beyond configured maximum is rejected.
- EXP210-016 — One successful probe does not close circuit before threshold.
- EXP210-017 — Completed probe cannot be replayed.
- EXP210-018 — Required successful probes close HALF_OPEN to CLOSED.
- EXP210-019 — Circuit recovery does not promote scientific knowledge.
- EXP210-020 — Duplicate outcome request ID cannot increment counters twice.
- EXP210-021 — Permanent access denial is not classified as transient availability failure.
- EXP210-022 — Non-availability diagnostic is persisted independently.
- EXP210-023 — Policy drift inside an owner history is rejected.
- EXP210-024 — Separate owners have separate namespaces and counters.
- EXP210-025 — Failure of one owner does not open another owner's circuit.
- EXP210-026 — Failed HALF_OPEN probe immediately reopens circuit.
- EXP210-027 — Repeated OPEN cycle increases cooldown exponentially.
- EXP210-028 — Reopened circuit rejects during extended cooldown.
- EXP210-029 — Human override is persisted as an immutable event.
- EXP210-030 — Human override records health_verified=false.
- EXP210-031 — Human override affects only the named owner.
- EXP210-032 — Event history exact reads and SHA-256 checks are required.
- EXP210-033 — Event sequence is sorted and checked independently of record ID ordering.
- EXP210-034 — Sequence gap or predecessor-chain conflict fails closed.
- EXP210-035 — Per-owner history is bounded at 1,000 events.
- EXP210-036 — Concurrent same-sequence writes cannot silently create a fork.
- EXP210-037 — Invalid owner URL and invalid policy bounds are rejected.
- EXP210-038 — Caller timestamp must be strict UTC ISO 8601.

## Additional deployment integration obligations

- Run simultaneous CLOSED requests and verify every result is eventually recorded through the single-sequence event writer without replaying the remote operation.
- Race two HALF_OPEN workers for the same slot and prove only one unique slot claim is committed.
- Simulate process termination after probe claim and before outcome; ensure the slot is not silently reused and human review is possible.
- Test policy migration with existing OPEN and HALF_OPEN histories.
- Verify caller maps AL-272-84 identity/hash failures to non-availability diagnostics and never to successful probes.
- Verify an OPEN circuit for one owner does not block unrelated owners in a multi-owner workflow.
- Verify a manual override is attributable to a human identity and cannot be supplied by remote owner data.
- Verify production clock source and alerting for stuck HALF_OPEN states.

These integration obligations are not covered by the focused PHP harness.

## Execution record

No scenario has been executed by this plan. Record exact commit, PHP version, command, output, environment and reviewer approval only after a real run.
