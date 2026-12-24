# AL-AR04-645 — Working State Recovery Candidate Assessment

**Status:** implementation-backed advisory algorithm.  
**Dependency:** AL-644 immutable checkpoint history verifier.  
**Non-goal:** automatic restore, rollback, replay, state mutation or recovery authorization.

## 1. Purpose

AL-644 establishes whether a supplied checkpoint history is internally intact and whether the inspected range is complete. AL-645 consumes that evidence to assess earlier revisions as possible rollback targets. It must not reinterpret a failed integrity report as recoverable history.

The result is a ranked assessment for a human owner, not a selected recovery point and not an executable restore command.

## 2. Inputs and evidence boundary

The advisor receives:
- the exact report produced by `WorkingStateCheckpointHistoryVerifier`;
- the expected system identity;
- a policy with explicit maximum rollback in Working State versions and cognitive cycles, plus a complete-history requirement.

Each candidate is identified by its exact immutable Memory Core revision number, state version, cycle and checkpoint SHA-256. The assessment binds itself to the deterministic SHA-256 of the entire source history report.

The advisor is an in-process policy component, not a cryptographic signature verifier. Do not accept a client-supplied or deserialized report as authoritative evidence. Obtain the report from the trusted gateway and verifier during the same controlled operation.

## 3. Evaluation procedure

1. Validate expected system identity and policy types/ranges.
2. Accept only source statuses VERIFIED_COMPLETE or INCOMPLETE_HISTORY.
3. Require the report system identity to equal the requested system identity.
4. Require verified revision metadata to be present and structurally valid.
5. Recheck sequential revision numbers, nondecreasing state versions and nondecreasing cycle numbers at the assessment boundary.
6. Block all candidate evaluation when source history contains an integrity discrepancy, has an unsupported status, has an identity mismatch, contains malformed evidence, or fails the default complete-history policy.
7. Identify the latest verified checkpoint as the comparison baseline.
8. Consider only earlier immutable revisions as rollback candidates. The current revision is not a rollback candidate.
9. Compute state-version rollback and cycle rollback independently for every candidate.
10. Apply both configured upper bounds independently; retain every rejection reason.
11. Rank candidates by descending immutable revision number. Ranking is not selection.
12. If partial history is explicitly allowed, preserve a visible owner-review warning and do not claim complete lineage.
13. Emit explicit false values for restore, mutation, selection and authorization flags.

## 4. Policy

| Policy key | Default | Meaning |
|---|---:|---|
| max_rollback_state_versions | 100 | Maximum difference between current and candidate Working State version. |
| max_rollback_cycles | 10 | Maximum difference between current and candidate cycle. |
| require_complete_history | true | Refuse candidate evaluation when the verifier did not inspect genesis through current revision. |

Limits are independent. Passing one limit does not compensate for exceeding the other. Negative limits, non-integer limits and non-boolean complete-history policy are invalid.

## 5. Statuses and findings

- `CANDIDATES_READY_FOR_OWNER_REVIEW`: one or more candidates satisfy the policy against complete verified history.
- `OWNER_REVIEW_REQUIRED`: one or more candidates can be examined under an explicitly permissive partial-history policy; missing prefix remains visible.
- `NO_ELIGIBLE_RECOVERY_CANDIDATES`: evidence is acceptable but no earlier revision satisfies policy.
- `ASSESSMENT_BLOCKED`: source integrity, identity, coverage policy or metadata prevents candidate evaluation.

Findings include HISTORY_NOT_VERIFIED, SYSTEM_ID_MISMATCH, NO_VERIFIED_CHECKPOINT_CANDIDATES, HISTORY_COVERAGE_INCOMPLETE, PARTIAL_HISTORY_REQUIRES_OWNER_REVIEW, VERIFIED_REVISION_METADATA_INVALID, VERIFIED_REVISION_SEQUENCE_INVALID, VERIFIED_STATE_VERSION_REGRESSION and VERIFIED_CYCLE_REGRESSION.

Every candidate includes `eligible_for_owner_review`, explicit `rejection_reasons`, and `automatic_restore_permitted=false`.

## 6. Gateway integration

`UnifiedMemoryGateway::assessWorkingStateRecoveryCandidates(systemId, maxVersions, policy)` composes the existing read-only AL-644 history inspection with this pure advisor. It introduces no second storage path and performs no writes.

## 7. Safety invariants

- No candidate is selected by the algorithm.
- No restore or rollback is executed.
- No memory mutation, state replay, procedure execution or proposal admission occurs.
- No report grants authorization.
- Owner confirmation remains required.
- The assessment is a decision-support artifact only; it is not sufficient by itself to execute a restore.
- A later restore implementation must independently re-read the exact revision, re-verify the source history, verify dependent records and concurrency/version preconditions, produce a dry-run diff, and require an explicit owner authorization token bound to that exact plan.

## 8. Validation

The standalone test contains 25 assertions covering valid ranking, identity mismatch, incomplete history, explicit partial-history review, integrity discrepancy, rollback limits, no prior checkpoint, malformed hashes, revision gaps, state/cycle regressions, invalid policies, deterministic evidence binding and owner confirmation.

Local validation commands (not executed by this change):
- php -l src/Brain/Brainstem/WorkingStateRecoveryPlanAdvisor.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al645_working_state_recovery_assessment.php
- php tests/al645_working_state_recovery_assessment.php

Do not run GitHub Actions for intermediate validation.
