# AL-AR04-320 — Late Cognitive Result Admission, Quarantine and Reconciliation

**Status:** architecture supplement with PHP and C++ candidate implementations. Local execution status is reported separately.  
**Version:** 1.0.0  
**Scope:** admission of an internal procedure result into the single canonical Working State after the procedure returns.  
**Normative dependencies:** AGENTS.md; Unified Mind Architecture Constitution; AL-AR04-073; AL-AR04-121; AL-AR04-560; AL-AR04-010; AL-AR04-029; AL-AR04-050.

## 1. Problem and boundary

An internal procedure is invoked with an immutable snapshot identifying the one runtime, cycle, goal, procedure version and Working State version. The procedure may execute asynchronously, be delayed, or return after another valid event has changed canonical Working State. A result computed from that older snapshot is not automatically applicable to the new state.

AL-073 already requires a versioned Working State, stale-state checking, provenance on updates, interruption preservation and handling of late results (including TST-009). AL-560 supplies integrated cycle invariants and read-only views. The runtime previously recorded the invocation's starting version but did not make a separate admission decision immediately before integrating a returned result and its memory proposals.

AL-320 closes that specific gap. It does not implement a scheduler, async executor, merge engine, conflict arbiter, retry engine, memory owner, goal owner or external action authorizer.

## 2. Canonical ownership

- The single UnifiedMindRuntime remains owner of Cognitive Identity, goal hierarchy, Working State and unified memory gateway.
- InternalProcedure remains a functional procedure, not an independent cognitive subject.
- CycleResultAdmissionGate is a pure, read-only decision function.
- A quarantined result is not a second truth store. It is an audit-preserved candidate attached to the canonical cycle trace for reconciliation by the existing owner.
- No new identity, goal, memory namespace, authority or execution runtime is introduced.

## 3. Invocation context and comparison tuple

The admission comparison uses immutable invocation tuple:
`(runtime_id, cycle, state_version, procedure_id, procedure_version, goal_id)`

against the current canonical state tuple:
`(system_id, cycle, goal_id, state_version)`

Procedure identity and version are fixed by the registered procedure and immutable invocation. The gate compares runtime identity, cycle identity, goal identity and state version. The current goal identity is read from the canonical Working State goal record; missing or different goal identity is quarantined with GOAL_ID_MISMATCH. The invocation snapshot cannot be rewritten or supplied a fabricated newer version.

State version is monotonic within a cycle. Any canonical mutation, including a question, conflict, limitation, trace event, memory reference or procedure result, changes the version. Comparison is exact equality, not greater-than-or-equal: both an older invocation and a fabricated future invocation are rejected.

## 4. Ordered admission algorithm

1. Receive immutable InternalInvocation, returned InternalResult and current UnifiedWorkingState.
2. Read current system identity, cycle, canonical goal identity and state version without mutation.
3. Compare invocation.runtime_id with current.system_id. On mismatch, return QUARANTINE / RUNTIME_IDENTITY_MISMATCH.
4. Compare invocation.cycle with current.cycle. On mismatch, return QUARANTINE / CYCLE_VERSION_MISMATCH.
5. Compare invocation.goal_id with the canonical Working State goal_id. On missing or mismatch, return QUARANTINE / GOAL_ID_MISMATCH.
6. Compare invocation.state_version with current.state_version. On any inequality, return QUARANTINE / WORKING_STATE_VERSION_MISMATCH.
7. Only when all four comparisons match exactly, return ADMIT / INVOCATION_CONTEXT_CURRENT.
8. The gate never changes state, commits memory, replays a side effect, retries a procedure, merges outputs or resolves conflicts.

## 5. Runtime integration and quarantine branch

The unified runtime calls the gate after procedure execution and before appending output as an integrated result or submitting memory proposals to the shared memory gateway.

When status is ADMIT, existing result integration continues unchanged and candidate memory proposals still pass through the canonical gateway without automatic promotion.

When status is QUARANTINE:
- raw output is not inserted into the integrated output field;
- the complete returned summary, output, memory proposals, evidence references, limitations, verification status and warnings are retained under the explicitly non-canonical `quarantined_result` field;
- output and complete quarantined-result package each receive deterministic SHA-256 digests;
- source evidence references, limitations, warnings, procedure identity/version, proposal count, original invocation version, observed current version and reason code are retained;
- runtime appends typed `STALE_CONTEXT_REJECTED` procedure report and `PROCEDURE_RESULT_QUARANTINED` trace event;
- uniquely identified open question is created for owner reconciliation;
- no memory proposal is committed; memory status is `NOT_ATTEMPTED`, imported count is zero;
- result is not retried automatically and no canonical output is silently overwritten.

A quarantined result may later be reconsidered only by the canonical owner under a separately specified reconciliation procedure. AL-320 never performs that reconsideration.

## 6. Failure and recovery branches

| Condition | Admission result | Required handling |
|---|---|---|
| Runtime identity differs | QUARANTINE / RUNTIME_IDENTITY_MISMATCH | Preserve mismatch evidence; do not integrate. |
| Cycle differs | QUARANTINE / CYCLE_VERSION_MISMATCH | Preserve old and current cycle; route to owner. |
| Goal differs or is missing | QUARANTINE / GOAL_ID_MISMATCH | Preserve invocation goal and canonical goal; do not integrate. |
| State version is older | QUARANTINE / WORKING_STATE_VERSION_MISMATCH | Preserve both versions and output digest; no merge. |
| State version is in the future | QUARANTINE / WORKING_STATE_VERSION_MISMATCH | Treat as invalid context; no forward coercion. |
| Current tuple matches exactly | ADMIT / INVOCATION_CONTEXT_CURRENT | Continue through existing result verification and memory candidate path. |
| Gate cannot read canonical state | No ADMIT decision | Fail closed; do not integrate or commit memory. |
| Quarantine trace cannot be appended | No implicit admission | Propagate persistence/state failure; do not fall through to memory commit. |
| Process crashes after result but before admission | No admission receipt | Treat result as unadmitted until owner re-runs admission with retained immutable context. |
| Process crashes after quarantine report | Existing append-only trace is recovery evidence | Reconcile only through owner-controlled idempotent procedure. |

## 7. Data and audit requirements

Each admission decision records invocation and current runtime identity; invocation and current cycle; invocation and current goal identity; procedure ID and exact version; invocation state version; current state version observed at admission; status and stable reason code; output and complete quarantined-result digests; the complete quarantined payload; evidence references and declared limitations; memory proposal count and explicit commit status; trace event identity and canonical Working State version after quarantine bookkeeping.

The result digest is an integrity locator for the quarantined output representation; it does not prove truth, authenticity, safety or source reliability.

## 8. Invariants

- **AL320-I01:** one runtime identity remains canonical.
- **AL320-I02:** invocation context is immutable after dispatch.
- **AL320-I03:** admission is evaluated after return and before integration.
- **AL320-I04:** identity mismatch is quarantined.
- **AL320-I05:** cycle mismatch is quarantined.
- **AL320-I06:** goal identity must match the canonical goal for the current cycle.
- **AL320-I07:** state-version comparison requires exact equality.
- **AL320-I08:** older and future state versions are both rejected.
- **AL320-I09:** the gate is read-only.
- **AL320-I10:** quarantine preserves reason and both versions.
- **AL320-I11:** quarantined output is not integrated as canonical output.
- **AL320-I12:** quarantined memory proposals are never submitted to the memory gateway.
- **AL320-I13:** quarantine is not automatic retry or automatic merge.
- **AL320-I14:** owner reconciliation is separate and controlled by its canonical procedure.
- **AL320-I15:** an admission result does not replace AL-073 step 16 verification.
- **AL320-I16:** ADMIT does not authorize external effects or promote facts.
- **AL320-I17:** failure to persist quarantine bookkeeping cannot silently fall through to normal integration.

## 9. Explicit non-goals

AL-320 does not establish factual correctness; replace AL-073 step 16 or AL-013 integrated knowledge verification; implement SQLite optimistic transactions; implement cross-process locking, event ordering or distributed consensus; merge divergent Working States; retry stale procedures; execute, compensate or authorize external effects; promote accepted knowledge; or declare asynchronous execution implemented merely because late-result admission is guarded.

## 10. Validation status and observed local evidence

**C++20 conformance:** PASS in a local isolated CMake project. Commands executed: `cmake -S . -B build`, `cmake --build build --parallel 2`, `ctest --test-dir build --output-on-failure`. Result: 1/1 CTest passed; the executable completed 8 assertions. Compiler flags included `-Wall -Wextra -Wpedantic -Wconversion -Wsign-conversion -Werror` in the direct compile check.

**PHP gate conformance:** PASS in a local isolated PHP 8.4 harness; 10 assertions exercised current admission, identity mismatch, goal mismatch, cycle mismatch, stale version, future version, retained version pair and read-only behavior. PHP syntax checks passed for the gate and harness. The isolated harness used compatible minimal invocation/state fixtures; it is not evidence that the full repository integration test or full AGI_php suite passed.

**Not yet executed:** the exact repository test `php AGI_php/tests/al320_cycle_result_admission_gate.php`, the adversarial end-to-end fixture `php AGI_php/tests/unified_mind_runtime.php`, and the complete `php AGI_php/tests/run.php` suite. The runtime integration fixture is committed and separately executable; it must not be reported as passed until run against the full repository and SQLite schema.

EXP-560-121…125 remain NOT_STARTED until their complete end-to-end evidence requirements are met. GitHub Actions were not run and remain prohibited without explicit owner permission.
