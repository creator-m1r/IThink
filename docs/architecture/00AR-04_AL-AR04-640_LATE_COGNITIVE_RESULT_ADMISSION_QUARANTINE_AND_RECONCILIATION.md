# AL-AR04-640 — Late Cognitive Result Admission, Quarantine and Reconciliation

**Status:** implementation-backed specification; repository integration tests are committed but execution evidence is not yet complete.  
**Version:** 1.0.0  
**Scope:** admission of an internal procedure result into the single canonical Working State after the procedure returns.  
**Normative dependencies:** AGENTS.md; Unified Mind Architecture Constitution; AL-AR04-073; AL-AR04-121; AL-AR04-560; AL-AR04-010 (safe retry/idempotency); AL-AR04-029 (distributed workflow consistency); AL-AR04-050 (evidence and provenance lifecycle).

## 1. Problem and boundary

An internal procedure is invoked with an immutable snapshot identifying the one runtime, cycle, goal, procedure version and Working State version. The procedure may execute asynchronously, be delayed, or return after another valid event has changed canonical Working State. A result computed from that older snapshot is not automatically applicable to the new state.

AL-073 already requires a versioned Working State, stale-state checking, provenance on updates, interruption preservation and handling of late results (including TST-009). AL-560 supplies integrated cycle invariants and read-only views. The runtime previously recorded the invocation's starting version but did not make a separate admission decision immediately before integrating a returned result and its memory proposals.

AL-640 closes this specific gap. It does not implement a scheduler, asynchronous executor, merge engine, conflict arbiter, retry engine, memory owner, goal owner or external action authorizer.

## 2. Canonical ownership

- The single UnifiedMindRuntime remains owner of Cognitive Identity, goal hierarchy, Working State and unified memory gateway.
- InternalProcedure remains a functional procedure, not an independent cognitive subject.
- CycleResultAdmissionGate is a pure, read-only decision function.
- A quarantined result is an audit-preserved candidate attached to the canonical cycle trace for reconciliation by the existing owner.
- No new identity, goal, memory namespace, authority or execution runtime is introduced.

## 3. Invocation context and comparison tuple

The admission comparison uses the immutable invocation tuple:

`(runtime_id, cycle, state_version, procedure_id, procedure_version, goal_id)`

against the current canonical state tuple:

`(system_id, cycle, state_version, goal_id)`

The gate compares runtime identity, cycle identity, goal identity and state version. Procedure identity and version are fixed by the registered procedure and immutable invocation. The invocation snapshot cannot be rewritten or supplied a fabricated newer version.

State version is monotonic within a cycle. Any canonical mutation, including a question, conflict, limitation, trace event, memory reference or procedure result, changes the version. Comparison is exact equality, not greater-than-or-equal: both an older invocation and a fabricated future invocation are rejected.

## 4. Ordered admission algorithm

1. Receive immutable InternalInvocation, returned InternalResult and current UnifiedWorkingState.
2. Read current system identity, cycle, goal identity and state version without mutation.
3. Compare invocation.runtimeId with current.systemId. On mismatch, return QUARANTINE / RUNTIME_IDENTITY_MISMATCH.
4. Compare invocation.cycle with current.cycle. On mismatch, return QUARANTINE / CYCLE_VERSION_MISMATCH.
5. Compare invocation.goalId with current.goalId. On mismatch, return QUARANTINE / GOAL_ID_MISMATCH.
6. Compare invocation.stateVersion with current.stateVersion. On any inequality, return QUARANTINE / WORKING_STATE_VERSION_MISMATCH.
7. Only when all four comparisons match exactly, return ADMIT / INVOCATION_CONTEXT_CURRENT.
8. The gate never changes state, commits memory, replays a side effect, retries a procedure, merges outputs or resolves conflicts.

## 5. Runtime integration and quarantine branch

The unified runtime calls the read-only gate after procedure execution, then performs an exact-version compare-and-append on the canonical Working State. The comparison and append occur inside one WorkingState owner method: if the version changed after the read-only admission decision, the append fails without mutation and the result follows quarantine. Only after the compare-and-append succeeds may the runtime continue to trace/result bookkeeping and submit memory proposals to the shared memory gateway. This is an in-process owner-level write boundary, not a cross-process lock or a distributed transaction.

When status is ADMIT:
- existing result integration continues unchanged;
- output digest, evidence references, limitations, verification status, warnings, state-version interval and memory proposal processing status remain recorded;
- candidate memory proposals still pass through the canonical memory gateway and remain candidates, not automatically promoted facts.

When status is QUARANTINE:
- raw output is not inserted into the integrated output field;
- the complete returned result (summary, output, memory proposals, evidence references, limitations, verification status and warnings) is retained only in the explicit quarantine record, with a deterministic result digest and a separate output digest;
- source evidence references, declared limitations, procedure identity/version, proposal count, original invocation tuple, observed current tuple and reason code are retained;
- runtime appends typed `STALE_CONTEXT_REJECTED` procedure report and `PROCEDURE_RESULT_QUARANTINED` trace event;
- uniquely identified open question is created for owner reconciliation;
- no memory proposal is submitted to the canonical memory gateway; memory status is `NOT_ATTEMPTED`, imported count is zero;
- result is not retried automatically and no canonical output is silently overwritten.

Preserving the complete result in a quarantined field is intentional: it avoids destructive loss while keeping it outside canonical integrated output and memory. Quarantine is not validation, endorsement or promotion. Access to quarantined content must continue to respect source privacy and licensing constraints.

A quarantined result may later be reconsidered only by the canonical owner under a separately specified reconciliation procedure. Reconsideration must bind to current goal, current state version, current procedure version, source/evidence validity and idempotency policy. AL-640 never performs that reconsideration.

## 6. Failure and recovery branches

| Condition | Admission result | Required handling |
|---|---|---|
| Runtime identity differs | QUARANTINE / RUNTIME_IDENTITY_MISMATCH | Preserve mismatch evidence; do not integrate. |
| Cycle differs | QUARANTINE / CYCLE_VERSION_MISMATCH | Preserve old and current cycle; route to owner. |
| Goal identity differs | QUARANTINE / GOAL_ID_MISMATCH | Preserve both goal identities; do not transfer output to the new goal. |
| State version is older | QUARANTINE / WORKING_STATE_VERSION_MISMATCH | Preserve both versions and result digest; no merge. |
| State version is in the future | QUARANTINE / WORKING_STATE_VERSION_MISMATCH | Treat as invalid context; no forward coercion. |
| Current tuple matches exactly | ADMIT / INVOCATION_CONTEXT_CURRENT | Continue through existing result verification and memory candidate path. |
| Gate cannot read canonical state | No ADMIT decision | Fail closed; do not integrate or commit memory. |
| Quarantine trace cannot be appended | No implicit admission | Propagate persistence/state failure; do not fall through to memory commit. |
| Process crashes after result but before admission | No admission receipt | Treat result as unadmitted until owner re-runs admission with retained immutable context. |
| Process crashes after quarantine report | Existing append-only trace is recovery evidence | Reconcile only through owner-controlled idempotent procedure. |

## 7. Data and audit requirements

Each admission decision records runtime identity, cycle, goal identity and state version from the invocation; current identity, cycle, goal and state version observed at admission; procedure ID and exact version; status and stable reason code; complete quarantined result plus deterministic result/output digests; evidence references and declared limitations; memory proposal count and explicit commit status; trace event identity and canonical Working State version after quarantine bookkeeping.

The result digest is an integrity locator for the quarantined result representation; it does not prove truth, authenticity, safety or source reliability.

## 8. Invariants

- **AL640-I01:** one runtime identity remains canonical.
- **AL640-I02:** invocation context is immutable after dispatch.
- **AL640-I03:** admission is evaluated after return and before integration.
- **AL640-I04:** identity mismatch is quarantined.
- **AL640-I05:** cycle mismatch is quarantined.
- **AL640-I06:** goal mismatch is quarantined.
- **AL640-I07:** state-version comparison requires exact equality.
- **AL640-I08:** older and future state versions are both rejected.
- **AL640-I09:** the gate is read-only.
- **AL640-I10:** quarantine preserves reason and both invocation/current tuples.
- **AL640-I11:** quarantined output is not integrated as canonical output.
- **AL640-I12:** quarantined memory proposals are never submitted to MemoryGateway.
- **AL640-I13:** quarantine preserves the full result as an isolated candidate; it is not destructive deletion.
- **AL640-I14:** quarantine is not automatic retry or automatic merge.
- **AL640-I15:** owner reconciliation is separate and controlled by its canonical procedure.
- **AL640-I16:** an admission result does not replace AL-073 step 16 verification.
- **AL640-I17:** ADMIT does not authorize external effects or promote facts.
- **AL640-I18:** failure to persist quarantine bookkeeping cannot silently fall through to normal integration.
- **AL640-I19:** the canonical procedure-result append requires exact equality with the invocation state version at the write boundary.
- **AL640-I20:** a failed compare-and-append performs no result write and no version increment.
- **AL640-I21:** the compare-and-append does not claim cross-process atomicity or atomicity with the separate persistent-memory gateway.

## 9. Implementation mapping

| Requirement | PHP implementation | C++ conformance implementation |
|---|---|---|
| Read-only identity/cycle/goal/version comparison | CycleResultAdmissionGate | al640::assess |
| Exact-version result write boundary | UnifiedWorkingState::appendProcedureResultIfVersion | caller must perform equivalent owner-level CAS |
| Invocation tuple | InternalInvocation | Invocation |
| Canonical current state tuple | UnifiedWorkingState | CurrentState |
| Quarantine and trace integration | UnifiedMindRuntime | caller-owned decision result |
| No memory proposal commit on stale context | early quarantine branch | gate does not own memory |
| Deterministic adversarial regression | unified_mind_runtime.php | al640_late_result_admission |
| Standalone gate assertions | al640_cycle_result_admission_gate.php | 9 assertions in CTest executable |

## 10. Explicit non-goals

AL-640 does not establish factual correctness; replace AL-073 step 16 or AL-013 integrated knowledge verification; implement SQLite optimistic transactions; implement cross-process locking, event ordering or distributed consensus; make the separate candidate-memory proposal batch atomic (that boundary is specified by AL-641); merge divergent Working States; retry stale procedures; execute, compensate or authorize external effects; promote accepted knowledge; or declare asynchronous execution implemented merely because late-result admission is guarded.

## 11. Validation status

The PHP gate test and adversarial UnifiedMindRuntime integration fixture are committed. The C++20 standalone conformance executable is registered with CTest. **Observed isolated gate evidence (2026-12-24):** the exact C++ source passed a local GNU C++20 compile with `-Wall -Wextra -Wpedantic -Wconversion -Wsign-conversion -Werror` and completed 9 assertions; the PHP gate and test fixture passed `php -l`, and an isolated PHP 8.4.24 harness using compatible minimal invocation/state fixtures completed 11 assertions. These checks validate gate syntax and decision semantics only. They do **not** establish that the repository's full `UnifiedMindRuntime` integration test, SQLite-backed suite, or complete PHP suite passes. Those remain NOT_STARTED pending execution against the full repository. The exact-version compare-and-append regression assertions were added after the earlier gate-only validation and have not yet been executed. GitHub Actions remain disabled by project policy; no CI workflow was triggered for this change.
