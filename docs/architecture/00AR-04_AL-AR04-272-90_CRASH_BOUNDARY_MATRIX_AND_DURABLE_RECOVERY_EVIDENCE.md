# AL-AR04-272-90 — Crash Boundary Matrix and Durable Recovery Evidence

**Status:** IMPLEMENTATION_AUTHORED / RUNTIME_NOT_RUN  
**Depends on:** AL-AR04-272-87, AL-AR04-272-88, AL-AR04-272-89  
**Scope:** local admission transaction recovery classification; no adapter execution.

## 1. Purpose

AL-272-90 formalizes recovery decisions at every durable boundary of an owner-resolution admission transaction. A crash is not a single failure class. Its meaning depends on the last verified durable checkpoint, the existence and integrity of immutable attempt intent/outcome records, the dispatch boundary, circuit ledger state, and independent process-termination evidence.

The classifier is deliberately pure. It does not read or mutate Memory Core, release a gate, refund a budget, invoke an adapter, authorize an experiment, validate scientific claims, or promote knowledge. It accepts a typed snapshot assembled by a caller that has already verified the underlying records.

## 2. Normative safety invariants

1. **Exact identity:** owner ID, request ID, worker ID, fencing token, gate record ID, gate revision and journal head must be checked again by the mutating recovery service immediately before any state change.
2. **No latest fallback:** recovery must retain the exact ObjectRef and revision pinned by the original intent.
3. **Intent boundary:** once an immutable attempt intent exists, absence of an outcome does not prove that no external action occurred. The owner remains quarantined.
4. **Dispatch ambiguity:** a dispatch-start checkpoint is evidence that dispatch may have begun, not proof that the remote system received or completed the request.
5. **No inferred absence:** missing, unreadable, malformed, stale, or contradictory evidence is UNKNOWN/INVALID, never ABSENT.
6. **No automatic retry:** recovery never resubmits an adapter call. Retry scheduling is a separate, explicitly authorized later operation after the original attempt has a verified outcome.
7. **Budget conservation:** a durable budget reservation is not refunded merely because a later stage failed, crashed, or was denied. Refunds require a separate future specification and proof that no quota-consuming action was possible.
8. **Circuit conservation:** uncertain HALF_OPEN authorization/probe state is not automatically cancelled or reopened by crash recovery.
9. **Human boundary:** pre-dispatch abandonment requires independently verified supervisor evidence bound to the exact gate journal revision, complete process scope, no dispatch-capable children, no dispatch checkpoint, absence of the attempt intent, and explicit human approval.
10. **Scientific separation:** a recovered transport/read outcome is not scientific validation, truth acceptance, canonical promotion, or execution authorization.
11. **No TTL takeover:** elapsed time, lease expiry, process silence, PID absence without process-start identity, or a stale heartbeat cannot release ownership.
12. **No cross-host claim:** local SQLite/process guarantees do not imply distributed fencing or cross-host single-flight.

## 3. Crash boundary matrix

| Boundary | Durable state that may exist | Safe recovery | Forbidden action |
|---|---|---|---|
| B00 before gate acquisition | No gate claim | Re-run read-only preflight | Assume an attempt was admitted |
| B01 after gate acquisition | Gate HELD, phase GATE_ACQUIRED | Inspect exact gate journal; pre-dispatch attestation may be considered | TTL release or second owner |
| B02 after budget reservation | Gate HELD + immutable reservation | Preserve reservation; reconcile circuit stage | Refund or reuse reservation slot |
| B03 during circuit authorization | Gate HELD + budget; circuit state may be uncertain | Inspect circuit journal; hold if HALF_OPEN/unknown | Cancel uncertain probe |
| B04 after circuit authorization, before intent | Gate HELD + circuit authorization | Supervisor proof + human approval; exact recheck | Adapter call without durable intent |
| B05 after attempt intent commit, before dispatch checkpoint | Immutable intent exists | Quarantine; require human investigation | Treat missing dispatch marker as proof of no call |
| B06 after dispatch-start checkpoint, before adapter response | Intent + dispatch-start | Quarantine unknown remote outcome | Automatic resend |
| B07 after adapter response, before outcome commit | Remote result may exist only in process memory | Quarantine; reconcile only from independently preserved exact result evidence | Reissue request to reconstruct response |
| B08 after immutable outcome commit | Intent + verified outcome | Local-only bookkeeping reconciliation | Re-run adapter |
| B09 after circuit outcome commit, before gate checkpoint | Outcome + circuit ledger | Verify exact circuit event, then complete gate checkpoint | Duplicate circuit outcome or release on mismatch |
| B10 after gate phase CIRCUIT_OUTCOME_RECORDED, before release | Complete local outcome/circuit state; gate still HELD | Verify owner/fence/journal and release idempotently | New external call |
| B11 after gate release commit, before caller receives response | Gate may be FREE; prior event history retained | Inspect gate and immutable records by exact IDs | Infer failure from missing client response and replay |

The table is normative. Implementations must not collapse B05–B07 into one generic retryable failure.

## 4. Classifier contract

Implementation: `AGI_php/src/Analysis/AdmissionCrashBoundaryClassifier.php`.

Input is a closed object with exactly these fields:

- `gate_integrity_verified`: bool
- `gate_status`: HELD | QUARANTINED | FREE | UNKNOWN
- `phase`: verified effective phase; when gate is quarantined this must be the verified `phase_before_quarantine`, not the synthetic quarantine marker
- `attempt_intent_state`: ABSENT | VERIFIED | INVALID | UNKNOWN
- `dispatch_state`: NOT_STARTED | STARTED | UNKNOWN
- `outcome_state`: ABSENT | VERIFIED | INVALID | UNKNOWN
- `circuit_outcome_state`: ABSENT | VERIFIED | CONFLICT | UNKNOWN
- `circuit_state`: CLOSED | OPEN | HALF_OPEN | UNKNOWN
- `supervisor_evidence_verified`: bool
- `exact_gate_revision_bound`: bool
- `process_scope_complete`: bool
- `no_dispatch_capable_children`: bool
- `human_approval`: bool

Unknown fields, missing fields, wrong types and unrecognized enum values are rejected. The classifier returns a decision and explicit non-effects. It never mutates the source records.

### Decision set

- `STOP_AND_PRESERVE_GATE`: integrity or evidence conflict; no release.
- `NO_AUTOMATIC_RECOVERY`: no active verified gate.
- `QUARANTINE_UNKNOWN_REMOTE_OUTCOME`: immutable intent exists without verified outcome.
- `RECONCILE_LOCAL_BOOKKEEPING_ONLY`: exact outcome exists; complete only local circuit/gate bookkeeping.
- `VERIFY_RELEASE_PRECONDITIONS`: local outcome and circuit ledger already reconciled; mutator must re-check exact gate owner/fence.
- `HOLD_FOR_PRE_DISPATCH_ATTESTATION`: no intent, but supervisor proof or human approval is incomplete.
- `HOLD_FOR_CIRCUIT_RECONCILIATION`: circuit authorization/probe state is HALF_OPEN or otherwise uncertain.
- `PRE_DISPATCH_ABANDONMENT_ELIGIBLE`: all classifier evidence gates pass; this is eligibility, not release authority. Mutating service must re-read gate, prove intent absence again, check circuit state, bind evidence to exact current revision, and consume explicit approval.
  
## 5. Existing AL-272-88 integration boundary

The current `OwnerResolutionAdmissionReconciliationService` already:
- reads exact immutable intent and outcome records;
- quarantines when intent exists without outcome;
- restores only a hash-verified immutable outcome;
- reconciles circuit outcome without adapter I/O;
- requires pre-dispatch termination evidence and rejects release when intent exists.

AL-272-90 does not silently replace those mutating paths. The classifier is a pre-decision contract. A subsequent integration step must pass only verified snapshots and ensure the mutator repeats every identity and absence check inside the same durable transaction/CAS boundary.

## 6. Budget and circuit treatment

Budget reservation is immutable and conservative. B02 onward retains the consumed slot. No recovery classifier decision refunds it.

Circuit state has its own durable journal. A gate checkpoint and circuit ledger may disagree after a crash. That disagreement is not resolved by trusting the later timestamp or by applying a default. Recovery stops and requires reconciliation. HALF_OPEN is treated specially because an uncertain probe authorization must not create parallel probes.

## 7. Test contract

`AGI_php/tests/al272_90_crash_boundary_classifier.php` contains 18 authored assertions covering:
- gate integrity failure and no-active-gate handling;
- invalid and unknown evidence;
- intent without outcome, both before and after dispatch checkpoint;
- supervisor evidence and human approval requirements;
- HALF_OPEN circuit protection;
- verified outcome local-only reconciliation;
- already-reconciled outcome release preconditions;
- outcome/dispatch contradiction and circuit ledger conflict;
- malformed snapshot fields and types.

Authored assertions are not executed tests. PHP lint, runtime, integration, and crash-injection runs remain NOT_RUN until executed and recorded.

## 8. Explicit non-goals

This specification does not implement a remote idempotency protocol, downstream fencing, distributed locks, automatic recovery workers, automatic budget refunds, retry ownership changes, scientific validation, knowledge publication, or production execution authorization.
