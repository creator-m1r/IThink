# AL-AR04-272-85 — Bounded Resolution Attempt Controller

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-83, AL-272-84.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-272-85 controls bounded attempts to restore one exact external reference. It is a resumable state machine, not a loop that repeatedly calls a remote server and sleeps.

Implementation:
- \`AGI_php/src/Analysis/BoundedResolutionAttemptController.php\`;
- \`AGI_php/tests/al272_85_bounded_resolution_attempt_controller.php\`;
- existing \`ExactObjectRevisionReader\` and AL-272-84 \`OwnerResolutionAdapterRegistry\`;
- existing Memory Core immutable version records.

One invocation performs at most one owner read. A future scheduler or a human operator calls the controller again when \`next_attempt_not_before\` is reached. The controller does not sleep, create timers, spawn workers, or initiate background network traffic.

## 2. Research basis and design consequences

### RFC 9110 — HTTP Semantics

RFC 9110 §9.2.2 explains why automatic retries are appropriate for safe/idempotent operations, and why non-idempotent operations must not be retried without explicit guarantees. An exact owner-resolution adapter is required by AL-272-84 to perform a read-only operation; any future adapter using a mutating or non-idempotent protocol must not be wired into this controller without a separate idempotency guarantee.

RFC 9110 §10.2.3 defines \`Retry-After\` as either an HTTP date or a delay in seconds; §15.6.4 describes 503 as temporary unavailability and allows a server to provide that hint. The current AL-272-84 response envelope does not preserve raw HTTP headers, so AL-272-85 does not pretend to consume \`Retry-After\`. The current policy uses bounded local backoff. A future typed adapter field may carry a validated, capped retry hint without exposing arbitrary headers.

Source: https://www.rfc-editor.org/rfc/rfc9110.html

### Google SRE — Addressing Cascading Failures

Google SRE describes how retries can amplify overload and recommends randomized exponential backoff. AL-272-85 therefore bounds both attempts and total campaign time and applies deterministic hash-derived jitter. The jitter is deterministic for reproducibility and differs between campaign identities, reducing synchronized retry patterns without introducing an unrecorded random seed.

Source: https://sre.google/sre-book/addressing-cascading-failures/

### AWS — Exponential Backoff and Jitter

AWS guidance emphasizes deadlines across all retries, retrying only conditions that may recover, and limiting retries to one layer. AL-272-85 owns the retry policy at one layer; the owner adapter must not hide an independent retry loop. The total deadline is measured from the first immutable attempt intent, not reset on each retry.

Source: https://builder.aws.com/content/3NBjkneiEt3JRTVmJ6k9pgeotJa/exponential-backoff-and-jitter-timeouts-and-retries-on-aws

## 3. Campaign identity and exact reference binding

A campaign key is SHA-256 over canonical:
- exact four-field ObjectRef;
- expected pinned content SHA-256;
- caller-supplied resolution run ID;
- normalized retry policy.

The key changes if any of these inputs changes. The same run ID and same inputs resume the same campaign idempotently. A genuinely new recovery campaign requires a new explicit run ID.

The controller never accepts a URL or endpoint in ObjectRef and never changes owner, object type, stable ID or revision. The expected content hash is pinned in every attempt intent and outcome.

## 4. Retry classification

Only these adapter diagnostic codes are retryable:
- \`OWNER_UNREACHABLE\`;
- \`TIMEOUT\`;
- \`TEMPORARILY_UNAVAILABLE\`.

These represent conditions that may recover without changing the requested object identity.

The following are terminal and are not retried:
- \`FORBIDDEN\`, \`NOT_FOUND\`, \`GONE\`;
- \`OWNER_ADAPTER_NOT_REGISTERED\`, \`UNSUPPORTED_RESOLVER\`;
- malformed or invalid response envelopes;
- exact ID/type/revision mismatch;
- owner-reported content hash mismatch;
- pinned manifest content hash mismatch;
- unknown status codes and adapter exceptions.

The classifier is an explicit allow-list. A new retryable reason requires a reviewed code change and test; unknown errors fail closed.

A successful adapter read is not considered resolved until the controller independently recomputes canonical SHA-256 and compares it with the expected hash pinned in the reference manifest.

## 5. Immutable attempt state machine

Each attempt uses two immutable Memory Core records:

- intent: record type \`owner_resolution_attempt_intent\`, ID prefix \`ORAI-\`;
- outcome: record type \`owner_resolution_attempt_outcome\`, ID prefix \`ORAO-\`.

Both use existing namespace \`analysis/owner_resolution_attempts\`. No SQL table, migration or parallel registry is introduced.

State progression:

1. Validate ObjectRef, expected hash, run ID, UTC timestamp and policy.
2. Derive deterministic campaign key and attempt record IDs.
3. Read and verify prior exact outcomes in numeric attempt order.
4. If the prior outcome is waiting and its due time has not arrived, return \`WAITING_UNTIL\` without calling the owner.
5. If a prior intent exists without an outcome, return \`ATTEMPT_OUTCOME_UNKNOWN\`; do not replay automatically.
6. Verify campaign-wide deadline from the first intent.
7. Persist the next immutable intent before making the remote read.
8. Call the exact reader once with the unchanged ObjectRef.
9. Classify the result and verify returned identity and canonical hash.
10. Persist one immutable outcome containing the diagnostic, decision, delay and next due time.
11. Return the result. If successful, return the fetched content only to the current caller; the immutable outcome stores its hash and metadata, not a duplicate copy of the external knowledge.

The intent is a durable claim. If a process stops after intent persistence but before outcome persistence, the next invocation cannot know whether the remote read occurred. It therefore stops with \`ATTEMPT_OUTCOME_UNKNOWN\` and requires human review. This sacrifices automatic recovery in ambiguous cases to prevent silent duplicate operations or fabricated history.

The intent's deterministic unique record ID also acts as a single-writer claim: if another worker wins the Memory Core insert, the losing worker detects the existing intent and does not call the adapter. This is bounded by Memory Core's unique record identity; it is not a distributed lease or a claim that arbitrary adapter execution is cancellable.

## 6. Backoff and hard bounds

Default policy:
- maximum attempts: 3;
- base delay: 5 seconds;
- maximum delay: 300 seconds;
- total campaign window: 3,600 seconds.

Hard policy bounds:
- attempts: 1–5;
- base delay: 1–300 seconds;
- maximum delay: base delay–3,600 seconds;
- total campaign window: 1–86,400 seconds.

For attempt number \(n\), the exponential cap is:
\[
c_n = \min(d_{\max}, d_{\text{base}} \cdot 2^{n-1})
\]

The deterministic jitter is selected from the upper half of the interval \([1,c_n]\) using the campaign hash and attempt number. The same campaign always obtains the same delay.

The next attempt is scheduled only if:
- attempts remain;
- the next due time is not beyond the campaign deadline.

The deadline is anchored to the first intent timestamp. A later invocation after that deadline returns \`RETRY_WINDOW_EXPIRED\` and makes no remote call.

There is no sleeping in PHP. The controller returns \`next_attempt_not_before\`; a separately governed scheduler or human operator is responsible for invoking it later.

## 7. Persistence, determinism and idempotency

- Attempt intent and outcome IDs are deterministic.
- Every record is created as revision 1 in Memory Core.
- Existing records are read at exact revision 1 and checked for record type, namespace, current revision and canonical content hash.
- Repeating a completed campaign returns its stored terminal state without calling the owner again.
- Each retry is a new intent/outcome pair; previous records are never revised.
- The fetched external payload is not copied into the attempt history.
- The run ID makes an intentional new campaign distinguishable from a retry of the previous campaign.

## 8. Explicit non-goals and human boundary

AL-272-85 does not:
- implement or schedule background jobs;
- sleep or use timers;
- create HTTP/DNS/TLS clients;
- consume raw \`Retry-After\` headers;
- add hidden retries inside the owner adapter;
- perform signature or owner authorization checks;
- perform scientific assessment;
- change a DID, manifest or claim;
- approve, dispatch or authorize execution;
- promote any result to canonical knowledge.

Network policy must be revalidated inside the adapter on every actual call. AL-272-84 remains responsible for endpoint allow-lists, redirect denial, DNS/IP controls, TLS, transport deadlines, streaming byte limits and credential isolation.

## 9. Validation status

- Focused harness: \`AGI_php/tests/al272_85_bounded_resolution_attempt_controller.php\`.
- Authored assertions: 42 (NOT_RUN).
- EXP-209: 42 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions / CI: NOT_INVOKED.

An authored test assertion is not evidence of runtime execution.


**Clock trust boundary:** `now` is supplied by the caller so tests and replay are deterministic. The controller validates strict UTC syntax but cannot prove clock authenticity or monotonicity. Production callers must supply trusted UTC time from the host scheduler and must not accept time values from the remote owner or knowledge payload.
