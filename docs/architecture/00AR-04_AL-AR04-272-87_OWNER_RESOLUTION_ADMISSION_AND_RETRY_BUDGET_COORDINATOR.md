# AL-AR04-272-87 — Owner Resolution Admission and Retry Budget Coordinator

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/runtime tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-84 exact adapter registry, AL-272-85 bounded attempt controller, AL-272-86 owner circuit breaker.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

Join the existing exact-revision attempt controller and owner-specific circuit breaker behind one admission boundary. Add a shared per-owner request budget so multiple campaigns cannot each consume their own independent retry allowance and collectively overwhelm the same owner.

The coordinator is the only layer in this chain that decides whether the next exact read may proceed. AL-272-85 remains the sole retry owner. The coordinator does not add another retry loop.

Implementation:
- \`AGI_php/src/Analysis/BoundedResolutionAttemptController.php\` — read-only \`inspectNext()\` preflight and \`attempt_executed\` result marker.
- \`AGI_php/src/Analysis/OwnerCircuitBreakerStateService.php\` — owner circuit state; initial empty state now explicitly initializes pinned policy and processed request IDs.
- \`AGI_php/src/Analysis/OwnerResolutionAdmissionBudgetService.php\` — immutable owner-wide minute-window reservations.
- \`AGI_php/src/Analysis/OwnerResolutionAdmissionCoordinator.php\` — admission facade.
- \`AGI_php/tests/al272_87_owner_resolution_admission_coordinator.php\` — focused fixture-based harness.

## 2. Research basis and design consequences

### Google SRE — Addressing Cascading Failures

Google SRE identifies retry amplification, recommends limiting attempts per logical request, considering a server-wide retry budget, and avoiding retries at multiple layers because the attempt counts multiply across the stack.

Source: https://sre.google/sre-book/addressing-cascading-failures/

### Google SRE — Load Balancing with Client-Side Throttling

The guidance distinguishes a per-request retry budget from a per-client retry budget. The latter limits aggregate retry ratio rather than allowing every logical request to independently spend its full retry allowance.

Source: https://sre.google/sre-book/handling-overload/

### AWS Builders' Library — Timeouts, Retries, and Backoff with Jitter

AWS documents explicit timeouts, capped exponential backoff, jitter to avoid synchronized retry bursts, and idempotency as a precondition for safe retries.

Source: https://aws.amazon.com/builders-library/timeouts-retries-and-backoff-with-jitter/

### AWS Well-Architected — Control and Limit Retry Calls

AWS recommends bounding retry count or elapsed time, using backoff and jitter, and implementing retries at exactly one layer to avoid multiplicative retry behavior.

Source: https://docs.aws.amazon.com/wellarchitected/latest/framework/rel05-bp03.html

### Applied IThink policy

The existing AL-272-85 delay is a deterministic campaign-keyed jitter value inside a capped exponential window. It spreads different campaign keys over the window while preserving exact replay of a given campaign's schedule. It is not claimed to be statistically equivalent to independent random jitter. Production distribution must be measured; if correlated campaign identifiers create clustering, a versioned scheduling policy can be evaluated.

The controller's retryable allow-list now aligns with the circuit breaker's transient availability classes: OWNER_UNREACHABLE, TIMEOUT, TEMPORARILY_UNAVAILABLE, HTTP_429, HTTP_5XX and CONNECTION_RESET. Permanent authorization, malformed response, exact identity mismatch and content-hash mismatch remain terminal.

## 3. Admission pipeline

For each invocation:

1. Validate the exact four-field ObjectRef, pinned content hash, campaign ID, actor, timestamp and bounded attempt policy.
2. Run \`BoundedResolutionAttemptController::inspectNext()\`. This is read-only and determines whether a real owner attempt is ready, an existing retry is still waiting, the campaign is complete, the attempt budget is exhausted, or a previous intent is ambiguous.
3. If no new attempt is ready, return the preflight state. Do not consume a circuit probe or owner budget.
4. Inspect the owner circuit. If it is OPEN and the cooldown has not elapsed, reject immediately without consuming an admission budget slot.
5. Reserve one owner-wide budget slot in the existing Memory Core.
6. Ask AL-272-86 to authorize the same deterministic attempt request ID.
7. Only if the circuit grants permission, invoke AL-272-85 \`runNext()\` with the unchanged ObjectRef.
8. The attempt controller reports \`attempt_executed=true\` only when this invocation actually made the exact read. Recovered outcomes and wait-only results are explicitly marked false.
9. Record a circuit outcome only for a newly executed attempt. Never count a previously stored success twice.
10. Return the attempt result, circuit admission, budget reservation and exact identity together.

The coordinator does not re-resolve the owner, select another owner, change revision, or turn a retry schedule into an immediate retry.

## 4. Owner-wide budgets

Each owner has an independent namespace in the existing Memory Core:

\`analysis/owner_resolution_admission_budget/{owner_id}\`

Each reservation is an immutable record of type:

\`owner_resolution_admission_budget_reservation\`

The window is a UTC minute, aligned to the minute boundary. The three quotas are independent:

| Category | Default | Hard maximum |
|---|---:|---:|
| INITIAL | 60 per owner per minute | 1,000 |
| RETRY | 6 per owner per minute | 100 |
| RECOVERY_PROBE | 2 per owner per minute | 10 |

A configured retry quota of zero is valid and disables automatic retries at the owner-admission layer.

Category selection:
- CLOSED + attempt number 1 → INITIAL;
- CLOSED + attempt number greater than 1 → RETRY;
- HALF_OPEN or an OPEN circuit whose cooldown has elapsed → RECOVERY_PROBE.

The limits are conservative engineering defaults, not measured capacity claims. Production values must be established from observed owner latency, throughput, rate limits and service-level constraints.

### Reservation identity and concurrency

Reservation IDs are deterministic over owner ID, UTC window, category and slot. The service exact-reads and hashes the current owner's reservation records before counting them. A competing writer contending for the same next slot cannot silently create an extra quota slot: the loser receives BUDGET_SLOT_RACE_LOST and must run a fresh preflight.

The service verifies owner, category, minute, slot, immutable revision and canonical SHA-256. A request ID already reserved in the same window is idempotently recognized. A reservation found in a different window or under a different policy is stale and blocks automatic replay.

The per-owner history is bounded at 10,000 reservations. Exceeding that limit fails closed and requires a separately governed archival/retention design; this component does not delete history.

### Conservative consumption semantics

A reservation is consumed when the admission decision is attempted. It is not refunded if the circuit subsequently blocks, a competing HALF_OPEN worker wins, or the process stops before the exact read. This deliberately favors a small amount of under-utilization over accidental oversubscription. A known OPEN circuit is checked before budget reservation so routine cooldown rejections do not consume quota.

The budget is a fixed-window admission quota, not a token bucket, sliding-window rate limiter, concurrency semaphore or distributed lock. Fixed windows can admit a burst near a minute boundary; deployment requiring smoother pacing must add a separately specified queue/rate-shaping mechanism.

## 5. Retry ownership and attempt provenance

AL-272-85 is the only component that:
- creates an immutable attempt intent;
- calls the exact adapter;
- classifies the exact response;
- creates an immutable attempt outcome;
- computes the bounded next-attempt time.

AL-272-87 does not repeat those operations. It only preflights, reserves budget, obtains circuit permission and records a circuit outcome after a newly executed attempt.

The request ID is deterministic from the exact campaign key and attempt number. It is identical across preflight, budget reservation and circuit admission. The ObjectRef and expected content hash are unchanged between all layers.

A timeout or process crash after an attempt intent is written but before an outcome is persisted remains ambiguous. The controller returns ATTEMPT_OUTCOME_UNKNOWN and prohibits replay. A HALF_OPEN probe with an unresolved claim also remains blocked. Human review is required; the coordinator never assumes the remote read did not occur.

## 6. Circuit and budget interaction

Known OPEN before cooldown: reject before budget reservation.

OPEN cooldown elapsed: budget category is RECOVERY_PROBE; then the circuit transitions to HALF_OPEN and reserves the same request ID before the owner call.

HALF_OPEN: only bounded probe claims are allowed; recovery probes use their own quota, separate from normal initial requests and retries.

If budget reservation succeeds but circuit admission later rejects due to a concurrent state transition or exhausted probe slots, the budget reservation remains consumed. This is an explicit conservative tradeoff; the next attempt must use fresh preflight and a new request identity if the attempt controller says a new attempt is valid.

The budget service is not a substitute for the circuit breaker, and the circuit breaker is not a substitute for the budget. They protect different failure dimensions.

## 7. Exact outcome accounting

The coordinator records a circuit outcome only when the attempt controller returns \`attempt_executed=true\`.

- Newly executed exact read with verified expected hash → success outcome.
- Newly executed retryable transport failure → transient failure outcome.
- Newly executed terminal identity, authorization, malformed-response or hash failure → non-availability diagnostic; it does not increment transient outage counters.
- Existing immutable outcome replay → no second circuit outcome.
- Waiting before \`next_attempt_not_before\` → no new circuit outcome and no owner call.
- Ambiguous intent → no automatic retry and no circuit success.
- Circuit/budget rejection → no owner call and no attempt outcome.

A successful retrieval means only that the exact external object was retrieved and its pinned content hash matched. It is not scientific validation, owner authenticity proof, truth promotion or permission to execute.

## 8. Failure boundaries and known limitations

- The Memory Core immutable reservation ID makes slot races visible, but this is not a general distributed lock or atomic transaction across budget, circuit and attempt ledgers.
- The budget is conservatively consumed before circuit admission to avoid a HALF_OPEN probe being reserved and then abandoned because a budget check failed.
- If a process crashes after budget reservation but before attempt intent, the reservation remains consumed; a subsequent-window replay of the same request ID is blocked as stale and requires review.
- If a process crashes after HALF_OPEN claim, the probe remains unresolved and is not replayed.
- The circuit breaker does not itself impose a CLOSED-state concurrency semaphore. A production caller must enforce an appropriate per-owner in-flight limit; this coordinator does not claim to provide one.
- Adapter-level network deadlines, redirect rejection, TLS validation, DNS/IP controls and streaming byte limits remain AL-272-84 adapter responsibilities.
- PHP runtime lint and integration tests remain NOT_RUN.

## 9. Authority boundary

AL-272-87 does not:
- substitute owner, object, type, stable ID or revision;
- contact a remote owner before admission;
- retry at a second layer;
- approve or dispatch work;
- authorize execution or machine actuation;
- validate scientific claims;
- alter DIDs, dependency manifests or canonical knowledge;
- promote any claim or model;
- create SQL tables or migrations;
- invoke GitHub Actions / CI.

## 10. Validation status

- Focused harness: \`AGI_php/tests/al272_87_owner_resolution_admission_coordinator.php\`.
- Authored assertions: 25 (NOT_RUN).
- EXP-211: 25 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions / CI: NOT_INVOKED.

Authored test assertions are not evidence of runtime execution.
