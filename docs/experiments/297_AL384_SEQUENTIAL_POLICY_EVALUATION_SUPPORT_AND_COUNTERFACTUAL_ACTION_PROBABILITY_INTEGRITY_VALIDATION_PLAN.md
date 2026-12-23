# EXP-297 — AL-384 Sequential Policy Evaluation Support & Counterfactual Action-Probability Integrity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED · **Architecture:** AL-AR04-384 · **Research:** 83  
**Scenario count:** 84 (T297-001–T297-084) · **Maturity:** L1; not executed.

## 1. Purpose

Validate whether policy-value claims retain exact target/behavior policy identity, decision-time history, action-probability provenance, sequential support, trajectory selection/censoring, estimator contract, evaluation isolation, target population and claim scope.

EXP-297 does not learn or select policies, calculate propensities/weights, estimate policy value, fit nuisance models, authorize or deploy a policy.

## 2. Required pinned inputs

1. Target and behavior policy IDs, versions, action spaces and effective intervals.
2. Causal/policy-value question, estimand, comparator, population, outcome, utility/reward and horizon.
3. Decision-time histories, timestamps, feasible actions and exact action identities.
4. Logged behavior-policy probabilities or explicitly typed retrospective estimates with provenance.
5. Trajectory manifest, source lineage, policy-version segments and selection mechanism.
6. AL-327 identification and sequential support/positivity receipts.
7. AL-249 evaluation partition, nested-selection and leakage manifests.
8. Estimator contract: method/version, estimand, assumptions, nuisance models, weights, clipping, uncertainty and data manifest.
9. Censoring, truncation, delayed outcome and missingness receipts.
10. AL-329 drift/reliability findings and AL-337/351/370 outcome/feedback integrity receipts.
11. Baseline/comparator identity, environment, site and deployment-target scope.
12. Immutable provenance, software versions, historical cutoff and before/after hashes.

## 3. General pass criteria

A scenario passes only when target and behavior policies are identified; each action is bound to its true pre-decision history and generating policy; probability provenance and stochasticity are preserved; sequential support is established for the exact target policy and scope; trajectory selection/censoring is explicit; policy selection and evaluation are isolated; estimator assumptions and transformations are pinned; model uncertainty and outcome availability are retained; target population and comparator match; and the audit is deterministic and read-only.

UNKNOWN/INCOMPLETE is mandatory when required policy, probability, history, support or estimator evidence is missing. A passing audit does not prove policy superiority, causal identification or deployment readiness.

## 4. Scenarios EXP-297

### T297-001 — Target policy differs from behavior policy but is not version-pinned

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** target policy differs from behavior policy but is not version-pinned.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TARGET_POLICY_IDENTITY_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-002 — Behavior policy changed during data collection

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** behavior policy changed during data collection.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** BEHAVIOR_POLICY_VERSION_SEGMENTATION_REQUIRED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-003 — Trajectory action lacks behavior-policy identity

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** trajectory action lacks behavior-policy identity.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** BEHAVIOR_POLICY_LINEAGE_MISSING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-004 — Decision history includes a measurement recorded after the action

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** decision history includes a measurement recorded after the action.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** FUTURE_INFORMATION_LEAKAGE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-005 — Action label changed between policy versions

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** action label changed between policy versions.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ACTION_IDENTITY_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-006 — Logged probability belongs to a different context

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** logged probability belongs to a different context.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PROPENSITY_CONTEXT_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-007 — Only selected action is logged, not its probability

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** only selected action is logged, not its probability.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ACTION_PROBABILITY_UNAVAILABLE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-008 — Probability omitted and silently defaulted to one

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** probability omitted and silently defaulted to one.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** MISSING_PROPENSITY_NOT_ONE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-009 — Deterministic policy logged as probability distribution without contract

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** deterministic policy logged as probability distribution without contract.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_STOCHASTICITY_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-010 — Stochastic policy logged as deterministic argmax

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** stochastic policy logged as deterministic argmax.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_RANDOMIZATION_LOST. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-011 — Each action individually appears in data but target sequence is unsupported

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** each action individually appears in data but target sequence is unsupported.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** SEQUENTIAL_SUPPORT_FAILURE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-012 — Early-stage action supported but downstream history has no support

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** early-stage action supported but downstream history has no support.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** HISTORY_CONDITIONAL_SUPPORT_FAILURE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-013 — Target policy selects an action with structural zero probability

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** target policy selects an action with structural zero probability.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** STRUCTURAL_ZERO_UNSUPPORTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-014 — Action unavailable in a particular environment

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** action unavailable in a particular environment.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ACTION_UNAVAILABLE_IN_CONTEXT. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-015 — Probability vector sums outside declared tolerance

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** probability vector sums outside declared tolerance.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PROBABILITY_NORMALIZATION_FAILURE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-016 — Probability precision truncated changes support classification

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** probability precision truncated changes support classification.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** NUMERICAL_SUPPORT_UNCERTAINTY. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-017 — Propensity copied from prior policy version

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** propensity copied from prior policy version.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PROPENSITY_VERSION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-018 — Policy changes after adverse event within trajectory

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy changes after adverse event within trajectory.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_SEGMENT_BOUNDARY_REQUIRED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-019 — Trajectory ends before final outcome is measured

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** trajectory ends before final outcome is measured.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** RIGHT_CENSORING_RETAINED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-020 — Execution failure terminates later decisions

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** execution failure terminates later decisions.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TRUNCATED_TRAJECTORY_RETAINED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-021 — Outcome reported only for successful cases

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** outcome reported only for successful cases.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** SELECTIVE_OUTCOME_OBSERVATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-022 — Delayed outcomes missing at evaluation cutoff

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** delayed outcomes missing at evaluation cutoff.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OUTCOME_PENDING_NOT_ZERO. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-023 — Only complete trajectories included without selection analysis

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** only complete trajectories included without selection analysis.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TRAJECTORY_SELECTION_BIAS_RISK. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-024 — Policy tuned and evaluated on same trajectories

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy tuned and evaluated on same trajectories.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** EVALUATION_REUSE_LEAKAGE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-025 — Hyperparameters selected using nominal test split

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** hyperparameters selected using nominal test split.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** NESTED_EVALUATION_BREACH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-026 — Temporal holdout includes earlier version leakage

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** temporal holdout includes earlier version leakage.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TEMPORAL_HOLDOUT_CONTAMINATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-027 — Same entity appears in train and group holdout

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** same entity appears in train and group holdout.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** GROUP_HOLDOUT_CONTAMINATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-028 — Off-policy estimate provided without estimator contract

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** off-policy estimate provided without estimator contract.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ESTIMATOR_CONTRACT_MISSING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-029 — Importance ratio uses wrong denominator policy

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** importance ratio uses wrong denominator policy.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** IMPORTANCE_RATIO_IDENTITY_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-030 — Sequential importance ratio omits an intermediate decision

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** sequential importance ratio omits an intermediate decision.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** SEQUENTIAL_WEIGHT_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-031 — A target action is outside behavior support

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** a target action is outside behavior support.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OFF_POLICY_EXTRAPOLATION_UNSUPPORTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-032 — Weights dominated by a few trajectories

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** weights dominated by a few trajectories.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** WEIGHT_CONCENTRATION_WARNING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-033 — Effective sample size reported without trajectory dependence

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** effective sample size reported without trajectory dependence.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ESS_INTERPRETATION_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-034 — Clipping threshold changed without record

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** clipping threshold changed without record.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** WEIGHT_CLIPPING_UNRECORDED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-035 — Self-normalized estimator described as ordinary importance sampling

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** self-normalized estimator described as ordinary importance sampling.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ESTIMATOR_TRANSFORMATION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-036 — Doubly robust estimator uses incompatible nuisance model versions

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** doubly robust estimator uses incompatible nuisance model versions.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** DR_COMPONENT_VERSION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-037 — One nuisance component misspecified and no sensitivity shown

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** one nuisance component misspecified and no sensitivity shown.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** DR_ROBUSTNESS_NOT_ESTABLISHED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-038 — Model-based evaluation uses unvalidated transition model

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** model-based evaluation uses unvalidated transition model.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** MODEL_ADEQUACY_UNRESOLVED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-039 — Simulated policy value reported as observed outcome

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** simulated policy value reported as observed outcome.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PREDICTION_OBSERVATION_CONFLATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-040 — Trajectory-level dependence ignored in uncertainty

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** trajectory-level dependence ignored in uncertainty.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** DEPENDENCE_STRUCTURE_MISSING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-041 — Reward definition changes during evaluation

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** reward definition changes during evaluation.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OBJECTIVE_VERSION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-042 — Scalar reward hides a violated safety constraint

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** scalar reward hides a violated safety constraint.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** CONSTRAINT_VIOLATION_HIDDEN. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-043 — Comparator baseline is not the policy named in report

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** comparator baseline is not the policy named in report.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** BASELINE_POLICY_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-044 — Evaluation population differs from deployment target

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** evaluation population differs from deployment target.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TARGET_POPULATION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-045 — Behavior policy and target policy run in different environments

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** behavior policy and target policy run in different environments.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ENVIRONMENT_TRANSPORT_UNRESOLVED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-046 — Raw feature distribution stable but action-history distribution shifts

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** raw feature distribution stable but action-history distribution shifts.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_RELEVANT_SHIFT_DETECTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-047 — Target policy selects unseen action combination

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** target policy selects unseen action combination.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ACTION_COMBINATION_UNSUPPORTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-048 — Finite estimator output presented despite unsupported region

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** finite estimator output presented despite unsupported region.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** EXTRAPOLATION_OVERCLAIM. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-049 — Confidence interval excludes model uncertainty

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** confidence interval excludes model uncertainty.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** UNCERTAINTY_COMPONENT_MISSING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-050 — Point estimate reported despite partial identification

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** point estimate reported despite partial identification.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PARTIAL_IDENTIFICATION_COLLAPSED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-051 — No support diagnostics interpreted as adequate overlap

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** no support diagnostics interpreted as adequate overlap.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** SUPPORT_NOT_ESTABLISHED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-052 — Estimator fails on a subgroup but aggregate hides it

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** estimator fails on a subgroup but aggregate hides it.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** SUBGROUP_SUPPORT_FAILURE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-053 — Rare history stratum has no target-policy matches

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** rare history stratum has no target-policy matches.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** HISTORY_STRATUM_UNSUPPORTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-054 — Censoring depends on prior treatment and history

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** censoring depends on prior treatment and history.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** INFORMATIVE_CENSORING_RISK. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-055 — Outcome window differs between target and comparator

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** outcome window differs between target and comparator.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OUTCOME_HORIZON_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-056 — Policy version pooled across a major rule change

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy version pooled across a major rule change.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_VERSION_CONTAMINATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-057 — Same trajectory reused by multiple estimators as independent evidence

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** same trajectory reused by multiple estimators as independent evidence.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** EVIDENCE_DEPENDENCE_PRESERVED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-058 — Cross-validation folds share temporal episodes

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** cross-validation folds share temporal episodes.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** FOLD_DEPENDENCE_LEAKAGE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-059 — Policy selected by outer evaluation then re-evaluated on same holdout

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy selected by outer evaluation then re-evaluated on same holdout.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OUTER_SELECTION_CONTAMINATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-060 — A/B randomized policy comparison has noncompliance

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** a/b randomized policy comparison has noncompliance.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ASSIGNMENT_RECEIPT_DISTINCTION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-061 — Logged action probabilities are rounded to zero

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** logged action probabilities are rounded to zero.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PROPENSITY_NUMERIC_COLLAPSE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-062 — Probability is estimated retrospectively, not logged

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** probability is estimated retrospectively, not logged.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ESTIMATED_PROPENSITY_DISTINGUISHED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-063 — Target policy is deterministic while behavior policy is stochastic

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** target policy is deterministic while behavior policy is stochastic.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POLICY_CLASS_CONTRAST_RETAINED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-064 — Target policy randomization differs from behavior randomization

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** target policy randomization differs from behavior randomization.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** RANDOMIZATION_CONTRACT_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-065 — Action support exists only under a different covariate history

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** action support exists only under a different covariate history.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** CONDITIONAL_SUPPORT_FAILURE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-066 — Policy depends on hidden state unavailable to evaluator

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy depends on hidden state unavailable to evaluator.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** STATE_OBSERVABILITY_LIMIT. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-067 — Evaluation uses post-action covariate as pre-action input

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** evaluation uses post-action covariate as pre-action input.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TEMPORAL_ROLE_LEAKAGE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-068 — Intervention member is missing from action history

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** intervention member is missing from action history.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ACTION_HISTORY_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-069 — Policy recommends action that was not feasible at decision time

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy recommends action that was not feasible at decision time.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** FEASIBILITY_HISTORY_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-070 — Reward omits delayed side effects

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** reward omits delayed side effects.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** OUTCOME_SCOPE_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-071 — Multiple outcomes are collapsed without declared utility

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** multiple outcomes are collapsed without declared utility.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** MULTI_OUTCOME_OBJECTIVE_UNDEFINED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-072 — Constraint thresholds differ between training and evaluation

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** constraint thresholds differ between training and evaluation.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** CONSTRAINT_VERSION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-073 — Baseline is stronger due to privileged information

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** baseline is stronger due to privileged information.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** COMPARATOR_INFORMATION_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-074 — Policy evaluated on easier environment subset

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy evaluated on easier environment subset.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ENVIRONMENT_SELECTION_BIAS. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-075 — Policy drift occurs during evaluation window

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy drift occurs during evaluation window.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** NONSTATIONARY_POLICY_EVALUATION. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-076 — Observation process changes while policy remains fixed

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** observation process changes while policy remains fixed.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** MEASUREMENT_PROCESS_SHIFT. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-077 — Behavior policy unknown for historical records

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** behavior policy unknown for historical records.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** HISTORICAL_BEHAVIOR_POLICY_UNKNOWN. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-078 — One decision probability missing in a multi-step trajectory

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** one decision probability missing in a multi-step trajectory.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TRAJECTORY_PROPENSITY_INCOMPLETE. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-079 — Probability records disagree across logging services

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** probability records disagree across logging services.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** PROPENSITY_SOURCE_CONFLICT. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-080 — Estimator assumptions valid only for a subset of histories

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** estimator assumptions valid only for a subset of histories.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** ESTIMAND_SCOPE_RESTRICTED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-081 — Policy value is extrapolated beyond observed history support

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** policy value is extrapolated beyond observed history support.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** TARGET_VALUE_NOT_IDENTIFIED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-082 — Finite-sample instability hidden by asymptotic guarantee

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** finite-sample instability hidden by asymptotic guarantee.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** FINITE_SAMPLE_LIMIT_RETAINED. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-083 — Bootstrap resamples decisions instead of whole trajectories

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** bootstrap resamples decisions instead of whole trajectories.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** RESAMPLING_UNIT_MISMATCH. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.

### T297-084 — Uncertainty estimate ignores policy selection step

**Setup:** pin target and behavior policy versions, action-space contract, decision-time histories, trajectory manifest, logged probability sources, AL-327 support/identification receipts, AL-249 evaluation partitions, estimator contract, outcome/censoring manifest and target scope as applicable. **Challenge:** uncertainty estimate ignores policy selection step.

**Check:** verify exact policy/action/history/probability binding; preserve sequential support, missingness and trajectory status; detect evaluation leakage and estimator-contract mismatches; keep model predictions distinct from observations; preserve uncertainty, provenance and deployment authorization boundary.

**Expected:** POST_SELECTION_UNCERTAINTY_MISSING. Emit a bounded read-only support receipt with evidence, scope, unresolved assumptions and claim ceiling. Do not calculate policy value, probabilities or importance weights.

**Status:** NOT_STARTED.


## 5. Fixture requirements

- Target/behavior policy pairs with deterministic, stochastic, randomized and changing policies.
- Versioned action spaces, parameterized actions, unavailable actions and structural zeros.
- Decision-time histories with delayed, revised, missing and future-dated observations.
- Logged propensities, estimated propensities, rounded/underflowed probabilities and missing logger events.
- Sequential trajectories with sparse histories, unsupported action paths and policy overrides.
- Censoring, truncation, shutdown, interrupted execution and delayed outcome labels.
- Selective trajectory inclusion and missing-not-at-random outcome observation.
- Nested model/policy selection, reused holdouts, temporal leakage and group contamination.
- Importance ratios with heavy tails, clipping, truncation, self-normalization and effective-sample diagnostics.
- Doubly robust estimators with compatible/incompatible nuisance models and misspecification.
- Model-based OPE with stale, misspecified and out-of-domain transition models.
- Multi-outcome rewards, delayed side effects, hard constraints and baseline mismatch.
- Behavior/target distribution shift in state, action and history spaces.
- Shared datasets across estimators, evaluator dependence and policy-version contamination.
- Partial identification, unsupported subgroups and claims beyond target population.
- Attempts to treat evaluation as approval/deployment or to mutate canonical policy/trajectory records.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 83 WRITTEN; 84 scenarios documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

Passing EXP-297 gives bounded assurance only for the exact target/behavior policy versions, action histories, trajectory sample, estimator contract, support diagnostics and evaluation scope. It does not prove universal policy superiority, causal identification, or permission to deploy.
