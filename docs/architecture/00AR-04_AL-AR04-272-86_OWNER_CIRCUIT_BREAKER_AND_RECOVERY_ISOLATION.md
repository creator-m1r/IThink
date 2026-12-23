# AL-AR04-272-86 — Owner Circuit Breaker and Recovery Isolation

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/runtime tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-83, AL-272-84, AL-272-85.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

Prevent a failing external knowledge owner from generating repeated futile requests or destabilizing resolution of other owners. Each owner has an independent circuit state, immutable event history, bounded recovery probes and a human-auditable override path.

Implementation:
- AGI_php/src/Analysis/OwnerCircuitBreakerStateService.php
- AGI_php/tests/al272_86_owner_circuit_breaker_state_service.php
- existing Memory Core (MemoryRepository)
- exact owner identifiers from the AL-272-84 trusted adapter registry.

This service is a state coordinator. It does not call the network, sleep, schedule jobs, move requests to another owner or validate scientific knowledge.

## 2. Research basis

### Resilience4j CircuitBreaker

Resilience4j documents the finite state machine CLOSED, OPEN, HALF_OPEN, a bounded sliding/count window, a minimum sample requirement, and a limited number of calls in HALF_OPEN. It also explicitly distinguishes circuit breaking from concurrency bulkheads: the circuit breaker does not itself limit all concurrent calls while CLOSED.

Source: https://resilience4j.readme.io/docs/circuitbreaker

### Microsoft Azure Architecture Center

The Azure pattern describes immediate rejection while OPEN, a limited number of probes while HALF_OPEN, returning to OPEN when a probe fails, and closing only after successful probes. It also notes that HALF_OPEN prevents a recovering service from being flooded.

Source: https://learn.microsoft.com/azure/architecture/patterns/circuit-breaker

### Google SRE

Google SRE documents how retries and overloaded backends can amplify failures into cascading outages, and recommends bounded retries, randomized backoff, and avoiding retry amplification across multiple layers.

Source: https://sre.google/sre-book/addressing-cascading-failures/

## 3. Owner isolation

Owner IDs use the same canonical grammar as AL-272-84. Every owner has its own existing Memory Core namespace:

analysis/owner_circuit_breakers/{owner_id}

Events use the existing versioned Memory Core record mechanism and one record type:

owner_circuit_breaker_event

No SQL table, schema migration, external state store or duplicate owner registry is introduced.

An owner outage changes only that owner's state. It cannot change another owner's circuit and cannot trigger automatic owner substitution or latest-version fallback.

## 4. States and transitions

### CLOSED

Requests may be authorized. Consecutive transient availability failures are counted. A successful request resets the failure streak. Permanent authorization, identity, malformed-response and integrity errors are recorded as non-availability diagnostics and do not masquerade as transient network outages.

### OPEN

Requests are rejected immediately until open_until. No external owner call should be made after a BLOCKED_OPEN result.

Cooldown grows exponentially by open cycle:

duration = min(max_open_seconds, base_open_seconds * 2^(open_count - 1))

The exponent is bounded before calculation and the duration is capped.

### HALF_OPEN

When the caller's trusted UTC time reaches open_until, the first authorization call records HALF_OPEN_ENTERED. Only a configured number of unique probe request IDs can reserve slots. Each slot is persisted as an immutable event before the caller contacts the owner.

A repeated request ID for an active probe is blocked with PROBE_OUTCOME_UNKNOWN: the original caller may have crashed after contacting the owner, so the slot is never automatically replayed. A completed probe also cannot be replayed. A new request cannot exceed the probe budget.

- Successful probes increment the consecutive recovery-success count.
- The circuit returns to CLOSED only after the configured success count.
- A transient failed probe immediately returns the circuit to OPEN and restarts the cooldown with the next exponential duration.
- A permanent/non-availability diagnostic is recorded but does not count as a successful health probe or a transient outage. The slot is consumed; if the recovery threshold cannot be reached with remaining slots, the circuit remains closed to traffic and requires human review.

## 5. Default policy and hard bounds

Default policy:
- failure_threshold: 3 consecutive transient failures;
- base_open_seconds: 30;
- max_open_seconds: 3,600;
- half_open_max_probes: 2;
- half_open_successes_to_close: 2.

Hard bounds:
- failure threshold: 1–10;
- base open duration: 1–86,400 seconds;
- maximum open duration: base–86,400 seconds;
- half-open probes: 1–5;
- successes required to close: 1–configured probe count.

The normalized policy is pinned in the first event and repeated in every subsequent event. Policy drift inside one owner's event history is rejected. A policy change requires a separately reviewed migration or explicit new circuit epoch; silently changing thresholds midway through recovery is forbidden.

## 6. Failure classification

Only the explicit transient allow-list contributes to availability failure counters:
- OWNER_UNREACHABLE;
- TIMEOUT;
- TEMPORARILY_UNAVAILABLE;
- HTTP_429;
- HTTP_5XX;
- CONNECTION_RESET.

Other failures are not treated as proof of owner unavailability. Examples include FORBIDDEN, NOT_FOUND, GONE, malformed response, exact identity mismatch, content hash mismatch, unsupported resolver, and unknown diagnostics.

A permanent diagnostic in HALF_OPEN consumes its reserved slot and is persisted as NON_AVAILABILITY_FAILURE_IGNORED; it does not count as a success. Human review may be required to resolve the resulting inconclusive recovery state.

The AL-272-84 adapter remains responsible for authenticating and validating the exact response envelope. AL-272-86 only observes the classified outcome; it does not prove owner authenticity or scientific validity.

## 7. Immutable event log and concurrency

Each owner event has:
- deterministic record ID OCBE- + SHA-256(owner ID and sequence);
- strictly increasing owner-local sequence;
- exact previous_event_id;
- event kind, UTC observation time and actor;
- state snapshot and counters;
- active/consumed half-open probe claims;
- policy snapshot;
- diagnostic and manual override basis where applicable.

Before accepting state, the service enumerates at most 1,001 event revisions for that owner's namespace, rejects histories above 1,000, exact-reads every event at revision 1, verifies type/namespace/current version/canonical SHA-256, sorts by the explicit sequence field, and checks for gaps, identity mismatch or a broken predecessor chain.

A deterministic unique record ID per owner sequence prevents two different writers from silently appending divergent events at the same sequence. If concurrent writers race, one write wins; the other receives AL27286_CONCURRENT_STATE_WRITE_REQUIRES_REINSPECTION and must re-read state before deciding whether its known outcome can be safely recorded. No process-local lock is represented as a distributed lock.

This does not make arbitrary remote calls atomic with Memory Core. A caller must persist a half-open probe claim before the external call. Production integration must treat state-write conflicts as a mandatory reinspection, never bypass them.

## 8. Human override

manualClose requires:
- a unique override ID;
- a non-empty bounded reason;
- explicit actor;
- strict UTC timestamp.

It creates an immutable HUMAN_MANUAL_CLOSE event. The event records health_verified=false: the override records human acceptance of risk and does not fabricate an owner health check. It affects only the named owner.

The service does not automatically close a circuit after one successful response unless the configured HALF_OPEN success threshold is met.

## 9. Request contract

1. Call authorize(owner_id, request_id, actor, trusted_utc, policy).
2. If permitted=false, do not call the owner. Return the circuit decision to the caller.
3. If permitted, invoke the AL-272-84 exact adapter with the unchanged ObjectRef.
4. Classify the adapter result; only a verified exact read is a transport success.
5. Call recordOutcome exactly once using the same request ID.
6. On a concurrent state-write conflict, re-inspect and reconcile the already-observed outcome; do not repeat the network request merely because Memory Core persistence raced.
7. If a probe slot was consumed by a permanent diagnostic and no successful recovery threshold can be met, stop automatic probing and request human review.

The caller supplies time. Production must use a trusted UTC source; syntax validation is not proof of clock authenticity or monotonicity.

## 10. Explicit non-goals and authority boundary

AL-272-86 does not:
- issue HTTP/DNS/TLS requests;
- retry or sleep;
- schedule background recovery;
- perform general concurrency bulkheading while CLOSED;
- select alternate owners or substitute revisions;
- infer scientific truth from endpoint availability;
- verify cryptographic owner identity;
- approve, dispatch or authorize execution;
- modify DIDs, manifests or canonical knowledge;
- create SQL tables or migrations.

Circuit state is an operational availability observation, not a scientific confidence score.

## 11. Validation status

- Focused harness: AGI_php/tests/al272_86_owner_circuit_breaker_state_service.php.
- Authored assertions: 42 (NOT_RUN).
- EXP-210: 42 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions / CI: NOT_INVOKED.

Authored test assertions are not evidence of runtime execution.
