# EXP-136 — AL-260 Independent Scientific Reproduction Comparator validation

**Component:** AL-AR04-260 Independent Scientific Reproduction Comparator  
**Implementation:** `AGI_php/src/IndependentScientificReproductionComparator.php`  
**Status:** NOT_STARTED  
**Execution status:** NOT RUN  
**CI status:** NOT RUN. Do not start GitHub Actions or CI without explicit owner approval.  
**Rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Verify that AL-260 composes AL-259 execution trust verification with the existing AL-186 scientific reproduction evidence pipeline without duplicating or bypassing either system.

## Test layers

1. Input envelope, missing-field, type and collection validation.
2. AL-259 invocation and mandatory trust-claim gates.
3. Experiment, event-count, event-head, terminal-event and replay-record cross-binding.
4. Aborted/failed run handling.
5. Frozen ReplayPlan v1.1.0 structural and digest validation through AL-186.
6. Original/replay ExecutionRecord and EnvironmentManifest validation.
7. Workflow revision/digest validation.
8. Actual artifact byte verification through AL-186 and independent artifact-provider verification through AL-259.
9. Required-match comparison using only preregistered comparator profiles.
10. Acceptance criteria and uncertainty evaluation.
11. Verdict mapping for complete, partial, failed, indeterminate and invalid evidence.
12. Report digest, preserved evidence, no-side-effect and epistemic-boundary checks.

## Required positive fixtures

A positive integration fixture must use:
- a complete AL-182 history with AL-257 approval, AL-258 permit consumption, RUN_STARTED and RUN_COMPLETED events;
- an AL-257 approval whose certificate chain, signature, authorization and current revocation status are independently verified;
- a valid independent external checkpoint for exact event count and head;
- valid target-node attestation and exact EnvironmentManifest digest;
- valid isolation-backend evidence bound to process and workflow;
- immutable artifact manifest plus actual artifact bytes;
- distinct original and replay ExecutionRecords with valid event references;
- valid original and replay EnvironmentManifests;
- exact WorkflowDefinition and a sealed ReplayPlan v1.1.0 created before replay;
- comparator profiles sealed before observation and referenced by exact digest;
- deterministic fixtures for REPRODUCED, PARTIAL, NOT_REPRODUCED and INCONCLUSIVE outcomes.

Provider mocks prove only orchestration. Deployment trust claims require separately controlled integration infrastructure and trust roots.

## Current harness

`AGI_php/tests/al260_independent_scientific_reproduction_comparator.php` contains 21 authored preflight assertions for required inputs, invalid shapes, caller-assertion bypass attempts, AL-259 rejection, non-promotion claims, provider non-invocation and report digest consistency. It is NOT RUN and does not prove a positive end-to-end reproduction.

## Acceptance criteria

- All 40 T260 scenarios have fixture IDs, expected results, observed results and evidence pointers.
- AL-259 is invoked from raw execution evidence; copied reports and caller booleans are not trusted.
- AL-186 is the only owner of ReplayPlan validation, comparison profiles, acceptance criteria, uncertainty calculations and evidence aggregation.
- Event head/count and terminal event are cross-bound across AL-259 and AL-186.
- A determinate mismatch is reported as scientific non-reproduction/partial reproduction only when all other structural checks pass.
- Missing or indeterminate evidence never becomes a positive result.
- `REPRODUCED` is bounded to the exact original run, replay run, plan revision and declared criteria.
- Scientific validity, hypothesis truth, universal reproducibility and knowledge promotion remain false.
- No workflow is launched, no approval is granted, and no AL-182 event is appended.
- The report digest is independently recomputed from its canonical payload.

## Execution record requirements

Record PHP version, SAPI, extensions, OS/kernel, exact commit SHA, command, stdout/stderr, exit status, test fixture hashes and test report digest. A missing runtime or dependency is NOT RUN, not PASS.

Suggested manual command after identifying a compatible PHP runtime:

```bash
php AGI_php/tests/al260_independent_scientific_reproduction_comparator.php
```

No GitHub Actions or CI is invoked by this plan.
