# EXP-209 — AL-272-85 Bounded Resolution Attempt Controller Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 42  
**Rule:** authored scenarios are not execution evidence.

- EXP209-001 — The controller accepts a valid exact four-field ObjectRef.
- EXP209-002 — A URL or arbitrary locator field in ObjectRef is rejected.
- EXP209-003 — Expected content hash must be lowercase SHA-256.
- EXP209-004 — Resolution run ID and actor are bounded.
- EXP209-005 — Caller timestamp must be strict UTC ISO 8601.
- EXP209-006 — Unknown retry policy fields are rejected.
- EXP209-007 — Attempt count outside 1–5 is rejected.
- EXP209-008 — Base delay outside hard bounds is rejected.
- EXP209-009 — Maximum delay below base or above hard bound is rejected.
- EXP209-010 — Total campaign window outside hard bounds is rejected.
- EXP209-011 — Campaign identity binds ObjectRef, expected hash, run ID and normalized policy.
- EXP209-012 — First invocation performs at most one owner read.
- EXP209-013 — Transient timeout is classified as retryable.
- EXP209-014 — Unknown error code is terminal.
- EXP209-015 — Access denial is terminal and is not retried.
- EXP209-016 — Not found is terminal and is not retried.
- EXP209-017 — Gone is terminal and is not retried.
- EXP209-018 — Unsupported resolver is terminal and is not retried.
- EXP209-019 — Adapter exception is terminal and is not retried.
- EXP209-020 — Exact owner ID mismatch is terminal.
- EXP209-021 — Exact object type mismatch is terminal.
- EXP209-022 — Exact revision mismatch is terminal.
- EXP209-023 — Adapter content hash mismatch is terminal.
- EXP209-024 — Pinned manifest hash mismatch is terminal.
- EXP209-025 — Canonical content hash is recomputed by the controller.
- EXP209-026 — Early resume does not invoke the owner.
- EXP209-027 — Due resume advances exactly one attempt.
- EXP209-028 — Successful retry returns exact content to the current caller.
- EXP209-029 — Completed campaign resumes from stored outcome without a new read.
- EXP209-030 — Each attempt has an immutable intent record.
- EXP209-031 — Each attempt has an immutable outcome record.
- EXP209-032 — Intent preserves exact ObjectRef and expected hash.
- EXP209-033 — Intent without outcome becomes ATTEMPT_OUTCOME_UNKNOWN and is not replayed.
- EXP209-034 — Final allowed attempt does not schedule an impossible retry.
- EXP209-035 — Deterministic jitter remains within the configured exponential cap.
- EXP209-036 — Campaign-wide deadline is anchored to the first attempt intent.
- EXP209-037 — A retry beyond campaign deadline is not scheduled.
- EXP209-038 — A resumed campaign after its deadline performs no owner read.
- EXP209-039 — No result authorizes scientific validation, truth mutation, canonical promotion or execution.

## Required additional integration tests before deployment

- Run concurrent workers against the same campaign and prove only the worker that successfully creates the unique intent invokes the adapter.
- Kill a worker after intent commit and before outcome commit; verify the next invocation stops with \`ATTEMPT_OUTCOME_UNKNOWN\`.
- Kill a worker after owner response but before outcome commit; verify no automatic replay.
- Verify adapter-level timeout, cancellation, DNS/IP policy and streaming byte limits.
- Verify the production scheduler invokes only when \`next_attempt_not_before\` is due.
- Verify operational monitoring detects repeated retry exhaustion and owner-specific outage patterns.

These are deployment integration obligations; the PHP harness has not executed them.

## Execution record

No scenario has been executed by this plan. Record exact commit, PHP version, command, output, environment and reviewer approval only after a real run.

- EXP209-040 — A persisted intent with no outcome returns ATTEMPT_OUTCOME_UNKNOWN.
- EXP209-041 — An ambiguous intent is never automatically replayed.
- EXP209-042 — An ambiguous intent prevents another owner read.
