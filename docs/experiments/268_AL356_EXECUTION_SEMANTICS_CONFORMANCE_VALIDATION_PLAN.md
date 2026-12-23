# EXP-268 — AL-356 End-to-End Cognitive Execution Semantics & Cross-Owner Conformance Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-356  
**Research:** 55  
**Scenario count:** 84 (T268-001–T268-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate the semantic composition of existing IThink execution owners from goal/plan pinning through dispatch, child execution, synchronization, failure handling, recovery, result synthesis and cognitive-cycle completion.

EXP-268 tests cross-owner conformance. It does not create or execute another runtime, scheduler, task registry, event bus, cancellation service or recovery engine.

## 2. Предусловия

1. Pin Cognitive Identity and one execution case ID.
2. Pin goal, intention, plan, task, algorithm, skill and executor revisions.
3. Pin canonical owner contracts and state/event schemas.
4. Capture declared task hierarchy, child ownership, join policies and terminal criteria.
5. Capture authoritative lifecycle events, event sequence/cursor and known gaps.
6. Pin clock domains and ordering guarantees.
7. Capture transition guards, predicates, permissions and policy versions.
8. Capture cancellation, failure, retry, checkpoint and recovery receipts.
9. Capture idempotency keys and external side-effect outcomes.
10. Pin working-state snapshots, branch states and version information.
11. Pin replay manifests and runtime monitor coverage.
12. Capture human pause/approval/override records.
13. Capture synthesis handoff, epistemic status and provenance.
14. Capture before/after hashes for canonical records.
15. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Request, acceptance, queue, start, completion and commit are distinct.
- Every transition has an owner-defined guard.
- Parent/child ownership and lifetime are explicit.
- Join policy controls which child outcomes are required.
- Partial results cannot silently satisfy complete-result barriers.
- Cancellation request is not acknowledgment, termination or cleanup.
- Failure classes and retry semantics remain typed.
- External side effects require authorization and idempotency/reconciliation evidence.
- Parallel independence and causal ordering are explicitly justified.
- Replay claims are bounded by captured inputs, event order and environment.
- Runtime monitor verdicts reflect actual event coverage.
- Safety and liveness are evaluated separately.
- AL-356 is read-only and preserves the single Cognitive Identity.

## 4. Сценарии EXP-268

## Identity, ownership and lifecycle events

### T268-001 — goal revision differs from pinned execution goal

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-002 — execution request has no acceptance event

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-003 — accepted work is queued but no start event is observed

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-004 — start event arrives before acceptance

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-005 — one operation has conflicting terminal states

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-006 — child execution has no parent or durable owner

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-007 — parent closes while child remains live

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-008 — child ownership is explicitly transferred before parent closes

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-009 — lifecycle event is duplicated with same event identity

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-010 — event sequence contains a gap

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-011 — clock domains cannot be ordered reliably

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-012 — declared plan contains a task absent from observed trace

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-013 — observed operation is absent from declared plan

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-014 — owner contract version changes during execution

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Identity, ownership and lifecycle events.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the observed execution conforms to the pinned owner contract within the declared trace boundary; required provenance and non-mutation evidence are preserved.

**Status:** NOT_STARTED.

## Transition guards, joins and result completeness

### T268-015 — transition occurs without required predecessor state

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-016 — transition guard predicate is false

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-017 — transition uses revoked authority

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-018 — transition uses stale policy version

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-019 — ALL join continues with one required child missing

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-020 — ANY join waits for every child unnecessarily

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-021 — QUORUM join threshold is misapplied

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-022 — FIRST_VALID accepts an invalid result

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-023 — optional child failure is incorrectly treated as mandatory failure

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-024 — required child failure is silently ignored

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-025 — partial child result is promoted to complete

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-026 — provisional result retains provisional status

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the observed execution conforms to the pinned owner contract within the declared trace boundary; required provenance and non-mutation evidence are preserved.

**Status:** NOT_STARTED.

### T268-027 — two child results refer to incompatible state snapshots

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-028 — terminal completion occurs before required result validation

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Transition guards, joins and result completeness.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

## Cancellation, failures, retries and external effects

### T268-029 — parent cancellation is not propagated to child

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-030 — cancellation request is mistaken for acknowledgment

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-031 — acknowledgment is mistaken for termination

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-032 — terminated child has pending cleanup

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-033 — cancellation races with result publication

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-034 — cancellation arrives after irreversible side effect

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-035 — worker ignores cooperative cancellation

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-036 — timeout is collapsed into generic failure

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-037 — worker loss is treated as normal cancellation

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-038 — stale result is accepted after retry

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-039 — retry duplicates a non-idempotent external effect

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-040 — idempotency key is reused for different payload

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-041 — side effect has no outcome receipt

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-042 — recovery is invoked without canonical owner authority

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Cancellation, failures, retries and external effects.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

## Ordering, concurrency, state and resource control

### T268-043 — conflicting writes execute concurrently without conflict contract

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-044 — independent reads are serialized without reason

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-045 — completion order is mistaken for causal order

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-046 — causal event order is reversed

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-047 — two operations share an inconsistent working-state snapshot

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-048 — branch output leaks into shared state before reconciliation

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-049 — priority arbitration violates pinned policy

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-050 — preemption loses checkpointed state

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-051 — scheduler starves a lower-priority task despite fairness guarantee

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-052 — deadlock is declared from delay alone

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-053 — wait-for cycle is present but recovery owner has not confirmed deadlock

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-054 — resource budget exhaustion is reported as task failure

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-055 — load shedding omits high-priority task without receipt

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-056 — external tool invocation occurs outside authorized side-effect boundary

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Ordering, concurrency, state and resource control.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

## Checkpoint, replay and temporal monitoring

### T268-057 — checkpoint omits pending child ownership

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-058 — resume changes execution identity unexpectedly

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-059 — resume uses a newer algorithm version without declared migration

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-060 — replay input fingerprint differs from original

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-061 — event order differs but replay is called deterministic

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-062 — random seed is missing for stochastic component

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-063 — external observation is absent from replay manifest

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-064 — side-effect receipt is replayed as if effect executed again

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-065 — byte-level difference is treated as semantic divergence without contract

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-066 — monitor has an unobserved event channel

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-067 — event loss is not reflected in coverage status

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-068 — safety property violation is observed

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-069 — liveness is inferred from a finite incomplete trace

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-070 — fairness assumption required for liveness is absent

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Checkpoint, replay and temporal monitoring.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

## Synthesis, goals, human intervention and audit boundaries

### T268-071 — result synthesis drops epistemic status

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-072 — result synthesis loses branch identity

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-073 — result is committed under superseded goal revision

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-074 — human pause event lacks actor authority

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-075 — human override affects a wider scope than authorized

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-076 — human approval is assumed from missing response

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-077 — goal change does not trigger canonical re-evaluation

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-078 — audit finding triggers cancellation as a side effect

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-079 — before and after canonical state hashes differ

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-080 — same pinned trace produces different audit receipt

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-081 — owner event schemas use incompatible terminal meanings

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-082 — missing owner receipt is reported as PASS

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-083 — partial trace is presented as complete execution history

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

### T268-084 — finding is routed to a non-owning subsystem

**Setup:** pin one execution case, exact goal/plan/owner contract versions, declared execution structure, authoritative event channels, event sequence and relevant state/side-effect receipts for Synthesis, goals, human intervention and audit boundaries.

**Check:** reconcile declared and observed lifecycle facts; inspect guards, ownership, join/cancellation/failure semantics, ordering, snapshots, replay/monitor coverage, authority and before/after hashes as applicable.

**Expected:** the semantic mismatch, unsupported transition, missing evidence or integrity violation is detected; the verdict is bounded or UNKNOWN/INCOMPLETE where observation is insufficient; canonical state is not mutated.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned goals, intentions, plans, owner contracts and executor revisions.
- Lifecycle traces with valid and invalid transitions.
- Parent/child task trees, detached durable tasks and join policies.
- Partial, provisional and complete result records.
- Cancellation requests, acknowledgments, termination and cleanup receipts.
- Typed failures, timeouts, worker loss, retry attempts and idempotency keys.
- External side effects with success, failure and unknown outcome receipts.
- Causal event orders, concurrent independent operations and conflicting writes.
- State snapshots, branches, checkpoints and resume manifests.
- Deterministic and nondeterministic replay examples.
- Runtime monitor definitions with complete and incomplete event channels.
- Safety/liveness traces with explicit fairness assumptions.
- Human pause, approval, rejection and override records.
- Synthesis handoffs and before/after canonical hashes.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 55: WRITTEN.
- EXP-268 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-356 audit supports conformance only within the pinned execution case, owner contracts, authoritative event sources and monitor coverage. It does not prove correctness of unobserved execution or all possible cognitive behavior.
