# EXP-560 — Cognitive Cycle Checkpoint Continuity Validation Plan

**Parent architecture:** AL-AR04-560, procedure AL560.29.  
**Implementation scope:** deterministic checkpoint payload canonicalization in PHP and read-only resume admission in PHP/C++.  
**Status:** NOT_STARTED. The scenarios below are prospective; repository writes do not constitute execution evidence.  
**Policy:** ITHINK_NO_SIMPLIFICATION = TRUE; GitHub Actions prohibited without explicit owner approval.

## 1. Validation boundary

The vertical slice assesses whether a previously captured checkpoint is structurally and contextually admissible for restoring the unified Working State. It does not create checkpoints in persistent storage, perform a database transaction, execute a cognitive procedure, replay an operation, refresh credentials, authorize an action, or prove that a supplied external integrity verifier is correct.

The PHP implementation computes canonical SHA-256 payload digests. Both language implementations consume an explicit integrity-verification result and exact verified checkpoint digest. The C++ slice deliberately does not claim to implement a cryptographic primitive; production integration must inject a trusted verifier and bind its result to the exact checkpoint bytes.

## 2. Scenarios

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP560-001 | Complete checkpoint with matching identity, cycle, state version, policies and fresh authorization | ADMISSIBLE | NOT_STARTED |
| EXP560-002 | Missing required checkpoint identity | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-003 | Empty provenance references | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-004 | Malformed payload digest | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-005 | Malformed checkpoint digest | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-006 | Previous digest malformed when present | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-007 | Integrity verifier did not verify bytes | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-008 | Verified digest differs from checkpoint digest | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-009 | Cognitive identity mismatch | IDENTITY_MISMATCH | NOT_STARTED |
| EXP560-010 | Cycle identifier mismatch | CYCLE_MISMATCH | NOT_STARTED |
| EXP560-011 | Working State version conflict | STATE_VERSION_CONFLICT | NOT_STARTED |
| EXP560-012 | Terminal COMPLETE checkpoint | TERMINAL_CHECKPOINT | NOT_STARTED |
| EXP560-013 | Terminal FAILED checkpoint | TERMINAL_CHECKPOINT | NOT_STARTED |
| EXP560-014 | Policy version changed | POLICY_REVALIDATION_REQUIRED | NOT_STARTED |
| EXP560-015 | Pending operation has uncertain completion | PENDING_OPERATION_RECONCILIATION_REQUIRED | NOT_STARTED |
| EXP560-016 | Authorization context is stale | AUTHORIZATION_REFRESH_REQUIRED | NOT_STARTED |
| EXP560-017 | Nested object key order differs | Identical canonical payload digest | NOT_STARTED |
| EXP560-018 | List order differs | Different canonical payload digest | NOT_STARTED |
| EXP560-019 | C++ and PHP receive the same admission facts | Same status and reason code | NOT_STARTED |
| EXP560-020 | Any admission result is inspected for side effects | Restore flag only on ADMISSIBLE; replay/effects always false | NOT_STARTED |

## 3. Evidence to capture

For each executed scenario record: scenario ID, source revision, language/runtime version, exact input fixture digest, command, stdout/stderr, exit code, observed status, expected status, assertion count, and reviewer. Preserve failed runs and corrected reruns as separate records.

## 4. Acceptance criteria

1. Every scenario has a recorded result; no missing case is interpreted as PASS.
2. PHP canonicalization sorts associative map keys recursively but preserves list order and scalar types.
3. Invalid, stale, mismatched, terminal, or unresolved checkpoints never authorize state restoration.
4. Pending operations are never replayed by this component, even after successful admission.
5. External effects are never performed or authorized by this component.
6. C++ and PHP status/reason semantics remain aligned; any intentional difference is documented and tested.
7. No persistent checkpoint write or mutation of canonical memory occurs in the vertical slice.
8. GitHub Actions remain uninvoked unless the owner grants a separate explicit permission.

## 5. Known limitations and open obligations

- The C++ sample receives an integrity-verification assertion from an adapter; it does not calculate SHA-256.
- The PHP class computes the payload digest but does not calculate the enclosing checkpoint digest because the canonical checkpoint envelope and signature/key lifecycle belong to the owning integrity contract.
- No database transaction, append-only sequence enforcement, cross-process lock, crash-consistency guarantee, retention policy, or restore mutation is implemented.
- A successful assessment means only that the supplied facts satisfy this admission contract. It does not establish semantic correctness of the restored state or authorize action.
- Integration with AL-272/273 recovery, AL-558 state continuity, AL-548 authorization and AL-560 runtime remains a separately reviewed task.


## 6. Additional AL560.30 iteration-admission scenarios

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP560-021 | Open cognitive obligation and calibrated information value greater than cost | CONTINUE; next iteration increments once | NOT_STARTED |
| EXP560-022 | Completion criteria satisfied | CLOSE_COMPLETE | NOT_STARTED |
| EXP560-023 | Required external input missing | WAIT | NOT_STARTED |
| EXP560-024 | Cycle already terminal | CYCLE_TERMINAL | NOT_STARTED |
| EXP560-025 | Maximum iteration reached | ITERATION_LIMIT_REACHED | NOT_STARTED |
| EXP560-026 | No unresolved question, unmet criterion or fresh event | CLOSE_NO_VALUE | NOT_STARTED |
| EXP560-027 | Event ID equals last processed event ID | No new iteration on event alone | NOT_STARTED |
| EXP560-028 | Value estimate is UNKNOWN or uncalibrated | NEEDS_ASSESSMENT | NOT_STARTED |
| EXP560-029 | Expected compute cost exceeds remaining budget | BLOCKED_RESOURCE | NOT_STARTED |
| EXP560-030 | Expected information value equals or falls below cost | CLOSE_NO_VALUE | NOT_STARTED |
| EXP560-031 | Calibration reference, common unit or estimate basis missing | NEEDS_ASSESSMENT | NOT_STARTED |
| EXP560-032 | Iteration exceeds maximum bound | INVALID_INPUT | NOT_STARTED |
| EXP560-033 | Canonical owner has blocked the cycle | BLOCKED | NOT_STARTED |
| EXP560-034 | Any result is inspected for dispatch or external side effects | Both permissions remain false | NOT_STARTED |

| EXP560-035 | Unregistered lifecycle state | INVALID_INPUT | NOT_STARTED |

| EXP560-050 | Empty provenance reference in checkpoint | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-051 | Empty policy version value | INVALID_CHECKPOINT | NOT_STARTED |
| EXP560-052 | Empty pending-operation identifier | INVALID_CHECKPOINT | NOT_STARTED |
