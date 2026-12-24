# EXP-640 — Late Cognitive Result Admission and Quarantine Validation Plan

**Status:** NOT_STARTED.  
**Specification:** `docs/architecture/00AR-04_AL-AR04-640_LATE_COGNITIVE_RESULT_ADMISSION_QUARANTINE_AND_RECONCILIATION.md`.  
**Execution policy:** no GitHub Actions; local execution evidence must be recorded with toolchain versions and exact commands.  
**Principle:** every scenario uses immutable invocation fixtures, deterministic event ordering, exact expected reason codes and a readback of canonical Working State plus quarantine evidence.

## 1. Objectives

Verify that a procedure result is integrated only if the runtime identity, cycle, goal identity and Working State version still match the immutable invocation context. A stale result must be preserved in quarantine, excluded from integrated output and prevented from committing memory proposals.

## 2. Required fixtures

- One canonical UnifiedMindRuntime and one registered InternalProcedure.
- An immutable InternalInvocation captured before procedure execution.
- A deterministic fixture capable of changing canonical Working State before returning.
- A result containing non-empty output, evidence references, limitations and at least one candidate memory proposal.
- Readback access to procedure reports, trace, open questions, limitations and canonical memory records.
- Fixed procedure version, runtime ID, cycle ID, goal ID and state version.

## 3. Scenario matrix

### EXP-640-001 — Current invocation context

- **Status:** NOT_STARTED
- **Setup:** return a result without changing runtime identity, cycle, goal or Working State version.
- **Expected:** `ADMIT / INVOCATION_CONTEXT_CURRENT`; existing verification and memory candidate pathway continues.
- **Evidence:** invocation tuple, current tuple and result report.

### EXP-640-002 — State changes while procedure executes

- **Status:** NOT_STARTED
- **Setup:** procedure mutates canonical Working State and then returns a completed result with a candidate memory proposal.
- **Expected:** `STALE_CONTEXT_REJECTED`; reason `WORKING_STATE_VERSION_MISMATCH`; raw output absent from integrated output; complete result preserved only in quarantine; result and output digests present; memory commit `NOT_ATTEMPTED`; imported count zero; reconciliation question and quarantine trace present.
- **Failure:** stale output enters canonical integrated output, a proposal reaches MemoryGateway, result content is lost, or automatic retry occurs.

### EXP-640-003 — Earlier cycle returns after a new cycle starts

- **Status:** NOT_STARTED
- **Setup:** retain invocation from cycle N and assess against cycle N+1.
- **Expected:** `CYCLE_VERSION_MISMATCH`; no integration and no memory proposal commit.
- **Evidence:** both cycle identifiers and quarantine record.

### EXP-640-004 — Runtime identity mismatch

- **Status:** NOT_STARTED
- **Setup:** invoke under one runtime identity and assess against another.
- **Expected:** `RUNTIME_IDENTITY_MISMATCH`; fail closed.
- **Evidence:** both runtime identifiers and trace.

### EXP-640-005 — Goal identity mismatch

- **Status:** NOT_STARTED
- **Setup:** preserve runtime, cycle and state version while replacing the canonical goal identity.
- **Expected:** `GOAL_ID_MISMATCH`; no transfer of the result to the new goal.
- **Evidence:** invocation and current goal IDs.

### EXP-640-006 — Older state version

- **Status:** NOT_STARTED
- **Setup:** invocation version is lower than current version.
- **Expected:** `WORKING_STATE_VERSION_MISMATCH`; both versions retained.

### EXP-640-007 — Fabricated future state version

- **Status:** NOT_STARTED
- **Setup:** invocation claims a version greater than current canonical version.
- **Expected:** `WORKING_STATE_VERSION_MISMATCH`; no greater-than-or-equal admission.

### EXP-640-008 — Read-only gate

- **Status:** NOT_STARTED
- **Setup:** snapshot canonical state before and after each gate decision.
- **Expected:** gate itself changes no field, version, trace, memory or lifecycle state.

### EXP-640-009 — Quarantine persistence failure

- **Status:** NOT_STARTED
- **Setup:** inject failure while appending the quarantine report or trace.
- **Expected:** exception/failure propagates; no fall-through to integrated result or memory commit.

### EXP-640-010 — Process interruption before admission

- **Status:** NOT_STARTED
- **Setup:** interrupt after procedure return but before admission receipt.
- **Expected:** result remains unadmitted; recovery does not infer successful admission from procedure completion.

### EXP-640-011 — Reconciliation boundary

- **Status:** NOT_STARTED
- **Setup:** present quarantined result to a reconciliation owner with a changed goal or state.
- **Expected:** AL-640 does not replay or merge; owner requires a separately versioned and authorized reconciliation procedure.

## 4. Required evidence bundle

Each execution records:
1. repository commit SHA and source file hashes;
2. PHP and C++ compiler/runtime versions;
3. exact commands and complete exit status;
4. immutable invocation tuple and current tuple;
5. procedure report and admission decision;
6. trace event and open reconciliation question;
7. canonical integrated output readback;
8. quarantined result and digest verification;
9. memory proposal gateway invocation log or proof of non-invocation;
10. before/after Working State versions and snapshots.

## 5. Acceptance criteria

- No stale result is integrated.
- No quarantined memory proposal reaches the canonical memory gateway.
- Quarantined result content is preserved without being promoted to canonical output or knowledge.
- Identity, cycle, goal and version mismatches remain distinguishable.
- Gate is read-only.
- No implicit retry, merge, external action or knowledge promotion occurs.
- All evidence is reproducible and tied to the exact source revision.

All scenarios remain NOT_STARTED until executed. A passing isolated gate test does not establish end-to-end runtime conformance. The SQLite proposal-batch transaction is a separate persistence boundary owned by AL-641; neither AL-640 nor AL-641 claims a distributed transaction spanning WorkingState and SQLite.


## 6. Observed local gate-only validation (2026-12-24)

<text>These results are deliberately narrower than end-to-end acceptance.</text>

| Check | Environment and command | Result | Boundary |
|---|---|---|---|
| C++20 decision gate | GNU g++ 14.2.0; `g++ -std=c++20 -Wall -Wextra -Wpedantic -Wconversion -Wsign-conversion -Werror main.cpp` | PASS, 9 assertions | Standalone source; not full CMake tree or runtime integration. |
| PHP syntax | PHP 8.4.24; `php -l CycleResultAdmissionGate.php` and `php -l al640_cycle_result_admission_gate.php` | PASS | Syntax only. |
| PHP decision gate | PHP 8.4.24; isolated harness with compatible minimal InternalInvocation and UnifiedWorkingState fixtures | PASS, 11 assertions | Not the repository's real SQLite-backed runtime or complete test suite. |

**Still NOT_STARTED:** `php AGI_php/tests/al640_cycle_result_admission_gate.php`, `php AGI_php/tests/unified_mind_runtime.php`, `php AGI_php/tests/run.php`, and the complete CMake/CTest project build. No GitHub Actions were run.


### EXP-640-012 — Mutation between read-only admission and canonical append

- **Status:** NOT_STARTED
- **Setup:** obtain `ADMIT` from the read-only gate at state version N; mutate the canonical Working State to version N+1 before calling `appendProcedureResultIfVersion(record, N)`.
- **Expected:** compare-and-append returns false; no integrated procedure result is appended; state version remains N+1; runtime re-assesses the invocation and routes the returned result to quarantine.
- **Failure:** stale result is appended, the failed append increments the state version, or the runtime proceeds to memory proposal commit after a failed append.

### EXP-640-013 — Exact-version write success

- **Status:** NOT_STARTED
- **Setup:** call compare-and-append with expected version equal to the current canonical version.
- **Expected:** exactly one procedure result is appended and the state version increments exactly once.
- **Failure:** duplicate append, missing append, or more than one version increment.
