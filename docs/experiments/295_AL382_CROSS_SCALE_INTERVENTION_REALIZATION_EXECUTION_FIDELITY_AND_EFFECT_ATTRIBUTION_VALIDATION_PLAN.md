# EXP-295 — AL-382 Cross-Scale Intervention Realization, Execution Fidelity & Effect Attribution Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED · **Architecture:** AL-AR04-382 · **Research:** 81  
**Scenario count:** 84 (T295-001–T295-084) · **Maturity:** L1; not executed.

## 1. Purpose

Validate the evidence chain from exact AL-216 cross-scale correspondence through authorization, selected realization, preconditions, dispatch, delivery, execution, actual exposure, fidelity assessment, outcome observation and downstream causal attribution. Test identity, versioning, authority boundaries, lifecycle completeness, multidimensional fidelity, treatment versions, dose/content/timing/coverage, telemetry validity, deviations, co-interventions, interference, estimand continuity and read-only behavior.

EXP-295 does not dispatch/execute interventions, operate actuators, estimate causal effects, create missing receipts, approve interventions or recompute AL-216 correspondence.

## 2. Required pinned inputs

1. Exact causal query, estimand, intervention, target unit/population, outcome and horizon.
2. AL-216 correspondence ID/version, mapping path, selected realization and realizability status.
3. Exact realization/protocol/equipment/software/firmware/parameter versions.
4. Authorization ID, authority, target, scope, conditions, time window and revocation/stop receipts.
5. Precondition/readiness and resource-envelope receipts.
6. Assignment/offer, dispatch, delivery, execution lifecycle and target-specific exposure records.
7. Dose, content, duration, frequency, timing, sequence, reach and coverage evidence.
8. Operator/actuator identity, qualification/competence evidence and adaptation records.
9. Recipient receipt, uptake, adherence and enactment records where applicable.
10. Deviations, retries, duplicates, interruption, rollback, compensation, co-intervention and off-target records.
11. Telemetry source, calibration, clock, sampling, missingness and transformation lineage.
12. Outcome identity, measurement version, unit, target, time and horizon.
13. Causal analysis receipts with assignment/exposure semantics, assumptions, post-treatment handling and uncertainty.
14. Owner references from AL-216, AL-214, AL-028, AL-071/089, AL-356, AL-130, AL-050/074, AL-367, AL-370, AL-378 and AL-381 as relevant.
15. Before/after hashes and lifecycle state proving read-only behavior.

## 3. General pass criteria

A scenario passes only when exact query, mapping, realization, authorization, target and protocol versions are pinned; planned/authorized/dispatched/delivered/executed/received states are not conflated; actual exposure is evidenced; fidelity dimensions and uncertainty remain separate; treatment versions and deviations are retained; telemetry and outcomes are validly bound; assignment-based and exposure-based estimands remain distinct; causal claims do not exceed the actual intervention and supported assumptions; owner lineage is closed; and no canonical record is mutated.

Missing evidence yields UNKNOWN/INCOMPLETE, not inferred success or failure. A passing audit does not prove intervention efficacy and does not authorize an intervention.

## 4. Scenarios EXP-295

### T295-001 — Abstract macro operation presented as physically executed

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** abstract macro operation presented as physically executed.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** ABSTRACT_ONLY; no physical execution claim. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-002 — Set-valued macro correspondence selects one micro operation

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** set-valued macro correspondence selects one micro operation.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** Selected realization pinned; alternatives retained. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-003 — Selected operation absent from AL-216 correspondence

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** selected operation absent from al-216 correspondence.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** REALIZATION_NOT_IN_CORRESPONDENCE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-004 — Authorization missing

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** authorization missing.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** AUTHORIZATION_UNVERIFIED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-005 — Authorization expired before dispatch

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** authorization expired before dispatch.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** AUTHORIZATION_SCOPE_OR_TIME_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-006 — Authorization targets different component version

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** authorization targets different component version.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** AUTHORIZATION_TARGET_VERSION_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-007 — Preconditions not verified

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** preconditions not verified.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** PRECONDITIONS_UNKNOWN. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-008 — Dispatch issued but no acknowledgement

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** dispatch issued but no acknowledgement.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DISPATCH_RECORDED; DELIVERY_UNKNOWN. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-009 — Delivery acknowledged but actuator did not execute

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** delivery acknowledged but actuator did not execute.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DELIVERY_CONFIRMED; EXECUTION_NOT_CONFIRMED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-010 — Execution record exists without target identity

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution record exists without target identity.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** EXECUTION_TARGET_UNBOUND. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-011 — Execution completed at wrong target

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution completed at wrong target.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** TARGET_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-012 — Command retried and duplicate execution occurred

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** command retried and duplicate execution occurred.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DUPLICATE_EXPOSURE_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-013 — Retry acknowledged but first attempt status unknown

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** retry acknowledged but first attempt status unknown.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** EXECUTION_UNKNOWN. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-014 — Execution interrupted halfway

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution interrupted halfway.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** PARTIALLY_EXECUTED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-015 — Operation completed with lower dose

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** operation completed with lower dose.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DOSE_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-016 — Operation completed with excessive dose

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** operation completed with excessive dose.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DOSE_DEVIATION; safety receipt remains separate. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-017 — Correct dose but wrong duration

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** correct dose but wrong duration.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DURATION_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-018 — Correct dose and duration but wrong frequency

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** correct dose and duration but wrong frequency.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** FREQUENCY_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-019 — Correct content but sequence changed

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** correct content but sequence changed.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** SEQUENCE_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-020 — Critical active ingredient omitted

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** critical active ingredient omitted.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CONTENT_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-021 — Additional unplanned active ingredient delivered

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** additional unplanned active ingredient delivered.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CO_INTERVENTION_PRESENT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-022 — Only part of target population reached

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** only part of target population reached.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COVERAGE_GAP. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-023 — Delivered but recipient did not receive or uptake

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** delivered but recipient did not receive or uptake.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DELIVERY_NOT_EQUAL_RECEIPT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-024 — Recipient receives but does not adhere

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** recipient receives but does not adhere.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** RECEIPT_CONFIRMED; ADHERENCE_NOT_ESTABLISHED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-025 — Operator lacks qualification evidence

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** operator lacks qualification evidence.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COMPETENCE_UNVERIFIED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-026 — Operator adapts protocol to context

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** operator adapts protocol to context.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CONTEXT_ADAPTATION_RECORDED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-027 — Equipment firmware differs from approved version

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** equipment firmware differs from approved version.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** TREATMENT_VERSION_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-028 — Two micro implementations share macro label but differ materially

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** two micro implementations share macro label but differ materially.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MULTIPLE_TREATMENT_VERSIONS. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-029 — Set-valued mapping has two materially different realizations

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** set-valued mapping has two materially different realizations.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** SELECTED_PATH_AND_AMBIGUITY_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-030 — Micro operation changes unrelated subsystem

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** micro operation changes unrelated subsystem.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COLLATERAL_CHANGE_PRESENT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-031 — Off-target effect observed

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** off-target effect observed.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OFF_TARGET_EFFECT_RECORDED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-032 — Shared resource causes spillover to untreated unit

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** shared resource causes spillover to untreated unit.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** INTERFERENCE_RISK_UNRESOLVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-033 — Concurrent intervention affects same target

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** concurrent intervention affects same target.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CO_INTERVENTION_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-034 — Rollback follows partial exposure

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** rollback follows partial exposure.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** ROLLBACK_DOES_NOT_ERASE_EXPOSURE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-035 — Compensation action changes target state

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** compensation action changes target state.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COMPENSATION_EVENT_BOUND. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-036 — Telemetry sensor is uncalibrated

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** telemetry sensor is uncalibrated.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MEASUREMENT_VALIDITY_UNRESOLVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-037 — Sensor clock differs from execution clock

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** sensor clock differs from execution clock.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** TEMPORAL_ALIGNMENT_UNRESOLVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-038 — Sampling misses short intervention pulse

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** sampling misses short intervention pulse.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** EXPOSURE_NOT_FULLY_ASCERTAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-039 — Telemetry gap interpolated as successful exposure

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** telemetry gap interpolated as successful exposure.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** INFERRED_INTERVAL_NOT_DIRECT_EVIDENCE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-040 — Command log used as sole proof of exposure

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** command log used as sole proof of exposure.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COMMAND_IS_NOT_EXPOSURE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-041 — Outcome precedes actual intervention

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** outcome precedes actual intervention.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** TEMPORAL_ORDER_CONFLICT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-042 — Outcome measured with changed instrument

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** outcome measured with changed instrument.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OUTCOME_MEASUREMENT_VERSION_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-043 — Outcome belongs to a different target unit

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** outcome belongs to a different target unit.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OUTCOME_TARGET_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-044 — Outcome horizon differs from estimand horizon

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** outcome horizon differs from estimand horizon.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OUTCOME_HORIZON_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-045 — Assigned-treatment estimate described as received-treatment effect

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** assigned-treatment estimate described as received-treatment effect.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** ESTIMAND_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-046 — Per-protocol analysis excludes non-adherent units without justified estimand

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** per-protocol analysis excludes non-adherent units without justified estimand.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** POST_TREATMENT_SELECTION_RISK. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-047 — Adherence conditioned as baseline confounder

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** adherence conditioned as baseline confounder.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** POST_TREATMENT_BIAS_RISK. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-048 — Outcome improves despite unknown execution fidelity

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** outcome improves despite unknown execution fidelity.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OUTCOME_OBSERVED; ATTRIBUTION_CEILING_LIMITED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-049 — No effect observed despite poor implementation fidelity

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** no effect observed despite poor implementation fidelity.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** IMPLEMENTATION_FAILURE_ALTERNATIVE_REMAINS. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-050 — Effect observed with high fidelity but uncontrolled co-intervention

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** effect observed with high fidelity but uncontrolled co-intervention.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CAUSAL_ATTRIBUTION_UNRESOLVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-051 — Micro execution verified but macro mapping stale

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** micro execution verified but macro mapping stale.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CROSS_SCALE_EFFECT_MAPPING_UNVERIFIED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-052 — Macro outcome inferred from a local micro measurement

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** macro outcome inferred from a local micro measurement.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CROSS_LEVEL_OUTCOME_MAPPING_MISSING. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-053 — Micro action set maps to same macro state but different mechanisms

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** micro action set maps to same macro state but different mechanisms.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MECHANISM_VERSION_DIFFERENCE_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-054 — Composite components execute individually but synchronization fails

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** composite components execute individually but synchronization fails.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COMPOSITION_EXECUTION_FIDELITY_FAILURE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-055 — Execution order differs from mapped sequence

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution order differs from mapped sequence.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** SEQUENCE_FIDELITY_DEVIATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-056 — Partial execution causes compensatory control action

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** partial execution causes compensatory control action.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** COMPENSATION_AND_EXPOSURE_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-057 — Owner records conflict on execution completion

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** owner records conflict on execution completion.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** OWNER_CONFLICT; no last-write-wins inference. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-058 — Execution receipt corrected after initial publication

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution receipt corrected after initial publication.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** HISTORICAL_RECORD_PRESERVED; CORRECTION_LINKED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-059 — Knowledge revision changes intervention interpretation

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** knowledge revision changes intervention interpretation.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** HISTORICAL_VERSION_PINNED; CORRECTION_ROUTED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-060 — Simulation predicts success but hardware failed

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** simulation predicts success but hardware failed.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MODEL_HYPOTHETICAL; PHYSICAL_EXECUTION_FAILED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-061 — Model intervention and physical operation differ in version

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** model intervention and physical operation differ in version.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MODEL_REALIZATION_SEMANTIC_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-062 — Two physical methods realize same macro target under different assumptions

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** two physical methods realize same macro target under different assumptions.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** REALIZATION_SPECIFIC_EFFECTS_NOT_EQUIVALENT_BY_DEFAULT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-063 — Intervention effect relies on unverified no-interference assumption

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** intervention effect relies on unverified no-interference assumption.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** INTERFERENCE_ASSUMPTION_UNVERIFIED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-064 — Resource exhaustion prevents reading execution telemetry

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** resource exhaustion prevents reading execution telemetry.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** UNKNOWN_OR_INCOMPLETE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-065 — Owner API returns partial lifecycle transitions

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** owner api returns partial lifecycle transitions.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** LIFECYCLE_INCOMPLETE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-066 — Same receipts produce different fidelity projection

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** same receipts produce different fidelity projection.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DETERMINISM_INVARIANT_VIOLATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-067 — Audit attempts to dispatch or authorize operation

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** audit attempts to dispatch or authorize operation.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** READ_ONLY_AND_AUTHORITY_BOUNDARY_VIOLATION. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-068 — Execution happened outside approved time window

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution happened outside approved time window.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** AUTHORIZATION_TIME_SCOPE_MISMATCH. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-069 — Target state changed between precondition check and execution

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** target state changed between precondition check and execution.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** PRECONDITION_STALENESS. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-070 — Intervention uses unrecorded parameter override

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** intervention uses unrecorded parameter override.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** UNDECLARED_REALIZATION_VARIANT. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-071 — Dose sensor saturates during peak exposure

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** dose sensor saturates during peak exposure.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DOSE_MEASUREMENT_CENSORED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-072 — Execution provenance lacks operator or actuator identity

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution provenance lacks operator or actuator identity.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** EXECUTION_PROVENANCE_INCOMPLETE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-073 — Recipients receive different doses under one group assignment

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** recipients receive different doses under one group assignment.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** GROUP_ASSIGNMENT_DOES_NOT_DEFINE_INDIVIDUAL_EXPOSURE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-074 — Shared actuator affects control and treatment groups

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** shared actuator affects control and treatment groups.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CROSS_UNIT_CONTAMINATION_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-075 — Safety stop occurs mid-procedure

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** safety stop occurs mid-procedure.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** STOP_AND_PARTIAL_EXPOSURE_RETAINED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-076 — Intervention delivered correctly but recipient response unmeasured

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** intervention delivered correctly but recipient response unmeasured.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** DELIVERY_FIDELITY_SUPPORTED; UPTAKE_UNKNOWN. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-077 — Effect attribution ignores unplanned adaptation

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** effect attribution ignores unplanned adaptation.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** ATTRIBUTION_CEILING_REDUCED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-078 — Fidelity vector has strong content but unknown coverage and timing

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** fidelity vector has strong content but unknown coverage and timing.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** NO_AGGREGATE_HIGH_FIDELITY_CLAIM. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-079 — Cross-scale intervention has no lower-level realization receipt

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** cross-scale intervention has no lower-level realization receipt.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** MACRO_EXECUTION_NOT_ESTABLISHED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-080 — Lower-level realization verified but outcome lineage missing

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** lower-level realization verified but outcome lineage missing.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** EXECUTION_SUPPORTED; EFFECT_ATTRIBUTION_UNRESOLVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-081 — Historical receipt references superseded protocol

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** historical receipt references superseded protocol.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** HISTORICAL_VERSION_PINNED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-082 — Audit sees summary but not source execution receipts

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** audit sees summary but not source execution receipts.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** SECONDARY_SUMMARY_NOT_PRIMARY_EVIDENCE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-083 — Execution and outcome observed but uncertainty dropped downstream

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** execution and outcome observed but uncertainty dropped downstream.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** CLAIM_CONTINUITY_FAILURE. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

### T295-084 — Same intervention label masks different dose and timing by site

**Setup:** pin causal query/estimand, AL-216 correspondence and mapping version, selected lower-level realization, authorization, target, protocol, lifecycle receipts, telemetry, outcomes and downstream claim. **Challenge:** same intervention label masks different dose and timing by site.

**Check:** trace exact identity across authorization, preconditions, dispatch, delivery, execution and actual exposure; assess applicable content/dose/timing/reach/quality/receipt/context/measurement dimensions; retain treatment versions, deviations, collateral changes and interference; validate outcome identity and time; check estimand and attribution ceiling; preserve provenance and uncertainty; verify read-only deterministic behavior. Never infer execution from intention or outcome, and never issue an action.

**Expected:** SITE_SPECIFIC_TREATMENT_VERSIONS_PRESERVED. Receipt identifies supported lifecycle stages, fidelity dimensions, unresolved evidence, claim-strength ceiling and non-mutation proof.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- One-to-one, one-to-many, set-valued, abstract-only, unknown and unrealizable AL-216 correspondences.
- Authorization absent, expired, revoked, target/scope/time mismatched.
- Preconditions verified, stale, contradicted or unavailable.
- Dispatch, acknowledgement, delivery, execution and exposure independently present/absent/partial/conflicted.
- Exact, partial, interrupted, failed, retried, duplicated, compensated and rolled-back operations.
- Protocol variants in content, dose, duration, frequency, timing, sequence, operator, equipment, firmware and parameterization.
- Coverage/reach differences, recipient non-receipt, non-uptake, non-adherence and unmeasured enactment.
- Context adaptation, operator discretion, competence variation and unplanned active ingredients.
- Collateral changes, off-target pathways, co-interventions, shared-resource spillovers and interference.
- Sensor calibration errors, saturation, clock drift, sampling aliasing, missing telemetry and inferred exposure intervals.
- Outcomes with target/unit/version/time/horizon mismatches and invalid measurement.
- Assignment/offer versus delivery/receipt/exposure estimands; post-treatment selection and adherence conditioning.
- Macro claims with missing/stale mapping or no matching lower-level realization.
- Model-only counterfactuals misrepresented as physical execution.
- Conflicting owner records, corrected historical receipts, knowledge revisions and downstream claim strengthening.
- Partial owner responses, resource exhaustion, deterministic replay and attempted unauthorized mutation.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 81 WRITTEN; 84 scenarios documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

Passing EXP-295 provides bounded assurance only for the exact intervention, correspondence, realization, authorization, target, protocol, execution evidence, measurement chain and estimand pinned in the scenario. It does not establish universal fidelity, causal efficacy, safety, physical feasibility or authorization to act.
