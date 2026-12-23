# AL-AR04-272-88 — Owner In-Flight Concurrency Gate and Admission Transaction Reconciliation

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/runtime tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-84 exact adapter registry, AL-272-85 bounded attempts, AL-272-86 circuit breaker, AL-272-87 admission budgets.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Objective

AL-272-87 limits the rate at which an owner is contacted, but a rate quota does not prevent multiple simultaneous requests from entering the same owner's adapter. AL-272-88 adds one durable in-flight gate per owner and a reconciliation protocol for partial completion across the existing Memory Core ledgers.

Implementation:
- OwnerInFlightConcurrencyGateService.php — durable single-flight owner gate, fencing generation, CAS phase journal and quarantine.
- OwnerResolutionAdmissionReconciliationService.php — exact-read recovery of local bookkeeping, plus human-attested pre-dispatch abandonment.
- MemoryRepository::compareAndSwapRecord() — atomic version-checked append to one existing Memory Core record.
- BoundedResolutionAttemptController::runNext(..., $lifecycleObserver) — checkpoints after intent commit, before remote call, and after outcome commit.
- OwnerResolutionAdmissionCoordinator.php — gate/budget/circuit/attempt orchestration.
- OwnerCircuitBreakerStateService.php — CLOSED-state permits are persisted before outcomes can be recorded; unused permits can be cancelled only after pre-dispatch proof.

No SQL table, schema migration, Redis service, queue, process-local-only mutex or external coordination product is introduced.

## 2. Research basis

### etcd transactions and compare-and-swap

The etcd API documents atomic guarded transactions using comparisons against key presence, values, revisions and versions. These are suitable primitives for preventing concurrent writers from both changing the same coordination state.

Source: https://etcd.io/docs/v3.7/learning/api/

IThink applies the same compare-observed-version principle inside the existing SQLite Memory Core: append a new immutable record revision only if the stored current version still equals the caller's observed version.

### etcd leases and uncertain outcomes

etcd's API guarantees documentation explains that a client can be uncertain whether an operation committed when a timeout or network disruption occurs. A client timeout is not proof that the operation was aborted.

Source: https://etcd.io/docs/v3.7/learning/api_guarantees/

IThink therefore does not interpret elapsed wall-clock time as proof that an external request ended. No automatic gate TTL takeover is implemented.

### Azure Saga pattern

Microsoft describes a Saga as a sequence of local transactions coordinated through durable state, with compensating actions where appropriate. It also notes that cross-service workflows can expose intermediate states and that compensations may fail.

Source: https://learn.microsoft.com/en-us/azure/architecture/patterns/saga

IThink uses a narrowly scoped local saga: every local admission step has a durable phase checkpoint; an exact external result permits forward reconciliation; an unknown external result is quarantined rather than "compensated" by replaying the remote read.

### AWS distributed lock guidance

AWS describes conditional writes and lease/heartbeat semantics for shared locks, including automatic expiry as a failure-recovery tradeoff.

Source: https://docs.aws.amazon.com/amazondynamodb/latest/developerguide/BestPractices_DistributedLocking.html

IThink intentionally chooses stricter behavior than an expiring lease because its external adapter cannot prove that a paused worker stopped issuing a remote request. This is a fail-closed gate, not an automatically expiring lease.

## 3. Coordination scope and guarantee boundary

The current MemoryRepository is SQLite-backed. The gate coordinates processes only when they share the same SQLite database file and use the same Memory Core record. Separate local SQLite files on different hosts are independent coordinators and do not provide cross-host exclusion.

compareAndSwapRecord() appends one new immutable revision in a database transaction:
1. Read the current version.
2. Compare it with the caller's expected version.
3. Insert the next immutable version.
4. Conditionally update memory_records.current_version with WHERE current_version = expected.
5. Update any applicable typed projection and append the Memory Core event.
6. Commit as one local SQLite transaction.

A stale writer receives CAS_VERSION_CONFLICT; a database contention exception is fail-closed and must be reconciled, not retried blindly.

### Fencing token limitation

Each successful owner-gate acquisition increments a monotonic per-owner fencing_token. The token protects local gate transitions against stale workers that try to update the gate after a newer acquisition.

The external owner adapter does not currently receive or enforce this token. Therefore AL-272-88 does not claim that a stale request already in flight at an external owner can be fenced by the remote service. External fencing requires the remote resource to reject stale generations, which is not part of the current AL-272-84 adapter contract.

## 4. Owner gate record

One deterministic record per owner:

- Record type: owner_resolution_inflight_gate
- Namespace: analysis/owner_resolution_inflight_gate/{owner_id}
- Record ID: OIG- + SHA-256(owner ID)

The record contains:
- owner ID;
- FREE, HELD or QUARANTINED status;
- active request ID and worker ID;
- monotonically increasing fencing token;
- current phase;
- exact AL-272-85 attempt intent and outcome record IDs;
- claimed time and last diagnostic;
- sequence number, previous journal hash, current journal head hash and last event.

Each CAS creates a new Memory Core revision. The verifier re-reads every exact revision, validates the canonical content hash, checks sequential version/sequence identity, validates event IDs and recomputes the complete event hash chain. The gate fails closed when the history exceeds its configured 10,000-revision verification bound.

## 5. Gate lifecycle

Normal path:

1. FREE
2. GATE_ACQUIRED
3. BUDGET_RESERVED
4. CIRCUIT_AUTHORIZATION_STARTED
5. CIRCUIT_AUTHORIZED
6. ATTEMPT_INTENT_COMMITTED
7. REMOTE_CALL_STARTED
8. ATTEMPT_OUTCOME_COMMITTED
9. CIRCUIT_OUTCOME_RECORDED
10. GATE_RELEASED → status FREE

Only the current operation ID and current fencing token may advance a held gate. Every transition uses CAS against the exact observed Memory Core version.

The owner gate is single-flight: while one operation is HELD, another campaign for the same owner is rejected before budget/circuit admission. The gate is independent per owner; one unavailable owner does not hold a different owner's gate.

## 6. No automatic TTL takeover

The gate has no automatic expiry. The stored claimed_at is diagnostic metadata, not a lease deadline.

Reason: an expired lease can allow a second worker to start while a paused first worker resumes and still performs its remote call. The external adapter cannot currently enforce a fencing generation. Therefore automatic expiry could create overlapping owner reads.

A gate can be released only after:
- a verified exact attempt outcome has been committed and the circuit outcome is recorded; or
- admission was rejected before dispatch; or
- a human supervisor provides evidence that the worker is terminated and no attempt intent/dispatch was committed.

A supervisor attestation must include:
- worker_terminated = true;
- dispatch_absence_verified = true;
- a non-empty termination reference.

This is an attested operational fact, not cryptographic proof produced by the gate. Human authority remains explicit.

If an attempt intent exists, pre-dispatch release is forbidden. If the intent exists but its immutable outcome does not, the owner remains quarantined.

## 7. Attempt lifecycle checkpoints

AL-272-85 remains the sole retry owner. Its optional lifecycle observer emits:

- ATTEMPT_INTENT_COMMITTED after the immutable intent is written;
- REMOTE_CALL_STARTED immediately before invoking the exact adapter;
- ATTEMPT_OUTCOME_COMMITTED after the immutable outcome is written.

If a checkpoint cannot be persisted, the coordinator stops and quarantines the owner. It does not invoke another adapter read to "see whether it worked".

The outcome record is linked to the exact intent by:
- deterministic intent/outcome IDs;
- campaign key;
- attempt number;
- unchanged ObjectRef;
- pinned expected content hash.

## 8. Reconciliation algorithm

OwnerResolutionAdmissionReconciliationService::reconcile() is local-only; it never invokes a network adapter.

### 8.1 Exact outcome exists

1. Exact-read immutable intent and outcome records.
2. Verify record type, namespace, revision 1, current revision 1 and canonical SHA-256.
3. Verify outcome's intent ID, campaign key, ObjectRef and expected hash match the exact intent.
4. If the gate is quarantined, restore only the locally verified outcome checkpoint.
5. Check whether the circuit ledger already processed this request ID.
6. If not processed, record the circuit outcome exactly once using the caller-supplied pinned circuit policy.
7. Record CIRCUIT_OUTCOME_RECORDED.
8. Release the gate.
9. Never repeat the remote read.

If the circuit outcome was committed but the process died before gate release, the processed-request identity prevents double counting; reconciliation only releases the gate.

### 8.2 Intent exists, outcome absent

- Mark or retain owner gate as QUARANTINED.
- Return REMOTE_OUTCOME_UNKNOWN_OWNER_QUARANTINED.
- Automatic replay is forbidden.
- Gate release is forbidden.
- Human review must establish the external operation's actual outcome before a separate controlled resolution.

### 8.3 No intent exists

A missing intent proves only that the local pre-call intent write was not observed in the ledger. It does not prove that the old process has stopped. Automatic release is forbidden.

confirmPreDispatchAbandonment() requires supervisor termination and dispatch-absence evidence. If a CLOSED circuit permit was committed, it is cancelled idempotently before gate release. An abandoned HALF_OPEN probe is not silently recycled; it requires separate human circuit resolution.

## 9. Circuit-breaker permit integrity

Previously, CLOSED-state authorize() returned permission without persisting the request ID. recordOutcome() could therefore be called directly without proving that the request had passed admission.

AL-272-88 closes this gap:
- CLOSED-state authorization appends CLOSED_REQUEST_AUTHORIZED with the exact request ID;
- recordOutcome() rejects a CLOSED-state request that lacks a persisted authorization;
- repeated authorization for an already authorized/processed request is blocked;
- unused CLOSED authorization can be cancelled only through the explicit pre-dispatch reconciliation path;
- authorized, cancelled and processed request IDs are preserved through the immutable circuit event chain and manual overrides.

HALF_OPEN remains governed by persisted probe claims. Probe slots are not automatically recycled after ambiguous interruption.

## 10. Failure matrix

| Crash/failure boundary | Durable evidence | Recovery |
|---|---|---|
| Before gate acquire | No gate ownership | Fresh preflight is allowed |
| After gate acquire, before budget | Gate held; no intent | Human termination attestation, then release |
| After budget, before circuit authorization | Gate + consumed budget | Budget is not refunded; human pre-dispatch resolution |
| During circuit authorization | CIRCUIT_AUTHORIZATION_STARTED | Reconcile CLOSED unused permit; HALF_OPEN requires human review |
| After circuit authorization, before attempt intent | Gate + circuit permit, no intent | Human termination attestation; cancel unused CLOSED permit |
| After attempt intent, before remote call | Intent exists, no outcome | Quarantine; no automatic replay |
| During/after remote call, no outcome persisted | Intent exists, no outcome | Quarantine; remote outcome unknown |
| After outcome persisted, before checkpoint | Exact outcome exists | Verify and reconcile local circuit/gate ledgers |
| After circuit outcome, before gate release | Circuit processed request ID exists | Do not count twice; release after exact outcome verification |

## 11. Non-goals and prohibitions

AL-272-88 does not:
- create a distributed lock across independent SQLite databases;
- implement an automatically expiring lease;
- claim remote enforcement of local fencing tokens;
- perform network I/O during reconciliation;
- retry or replay an ambiguous external operation;
- choose a replacement owner;
- alter ObjectRef, stable ID, object type, revision or expected hash;
- authorize scientific validation, truth changes, canonical promotion or execution;
- add SQL tables or schema migrations;
- invoke GitHub Actions / CI.

## 12. Validation status

- Focused harness: AGI_php/tests/al272_88_owner_inflight_gate_and_reconciliation.php.
- Authored assertions: 23 (NOT_RUN).
- EXP-212: 23 scenarios (NOT_STARTED).
- PHP lint/runtime: NOT_RUN.
- Multi-process SQLite race tests: NOT_RUN.
- Cross-host coordination: NOT_IMPLEMENTED.
- GitHub Actions / CI: NOT_INVOKED.

Authored test assertions are not evidence of runtime execution.
