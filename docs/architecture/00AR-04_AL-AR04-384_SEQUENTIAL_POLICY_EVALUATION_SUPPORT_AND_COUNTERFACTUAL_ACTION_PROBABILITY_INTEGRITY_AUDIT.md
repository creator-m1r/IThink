# AL-AR04-384 — Sequential Policy Evaluation Support & Counterfactual Action-Probability Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-383 · **Type:** read-only cross-owner assurance audit  
**Research dossier:** 83 · **Validation plan:** EXP-297 (84 scenarios)  
**Maturity:** L1 specification only. No runtime capability or implementation is claimed.

## 1. Purpose and precise gap

AL-384 audits whether an evaluation claim about an adaptive or sequential policy is supported by the actual data-generating policy, decision-time histories, action probabilities, sequential support, trajectory selection, estimator assumptions and evaluation boundaries.

A correct policy definition, estimator implementation and evaluation pipeline can still produce an unsupported conclusion if the behavior policy is misidentified, a propensity is missing or bound to the wrong history, target-policy actions have no support, trajectories are selectively censored, policy-selection data leak into evaluation, or model-based extrapolation is presented as empirical evidence.

**Primary question:** For a pinned target policy and policy-value estimand, can IThink establish that the evaluation evidence actually supports the target policy's action choices over the relevant sequential histories, and that the resulting claim is limited to the data, estimator, assumptions, population and environment that were genuinely evaluated?

## 2. Canonical ownership and non-duplication

| Owner | Canonical responsibility | AL-384 consumes/checks |
|---|---|---|
| AL-105 | Metacognitive monitoring, strategy switching, control and outcome evaluation | Strategy and episode references; no policy selection |
| AL-248 | Adaptive system behavior, adaptation and behavior-policy change | Versioned behavior policies and adaptation events; no adaptation |
| AL-249 | Learning strategy selection, nested/outer evaluation, leakage and meta-evaluation | Evaluation protocol, partitions and selection lineage; no learner evaluation |
| AL-250 | Algorithm synthesis, candidate verification, evaluation and independent review | Algorithm/evaluator identity only; no synthesis or benchmarking |
| AL-258 | Adaptive cognitive-cycle control, action selection, information value and execution workflow | Decision-cycle and action history refs; no metareasoning |
| AL-327 | Causal questions, interventions, identification, positivity, counterfactual semantics and adaptive experimental design | Canonical causal estimand and support findings; no causal estimation |
| AL-329 | Forecast reliability, calibration, drift and degradation surveillance | Drift and forecast reliability receipts; no drift detector |
| AL-330 | Governed policy/model revision, approval and reversible change lifecycle | Approved version transitions; no policy revision |
| AL-337 | Outcome attribution and experience-to-improvement readiness | Outcome attribution and eligibility receipts; no outcome attribution |
| AL-351 | Feedback signal integrity, proxy gaming and learning-loop contamination | Feedback-source and metric-integrity receipts; no feedback engine |
| AL-370 | Metacognitive handoff, feedback routing, policy-version attribution and selective-feedback audit | Cross-owner handoff/feedback receipts; no control policy |
| AL-383 | Joint intervention strategy identity, temporal history and estimand continuity | Exact target strategy, comparator, action members and history; no strategy construction |
| AL-130; AL-050/074 | Trace, provenance, persistence and event lineage | Immutable trajectory and decision-time evidence references |

### 2.1 Exact boundary

- AL-327 owns causal identification and positivity semantics. AL-384 checks whether evaluation claims carry those owner-issued results for the exact policy and histories.
- AL-249 owns nested learning-strategy evaluation and leakage controls. AL-384 checks the specific behavior-policy/target-policy and sequential action-support contract, not general model-selection validation.
- AL-248 owns adaptation and behavior-policy updates. AL-330 owns governed revisions. AL-370 audits feedback handoffs and policy-version attribution. AL-384 does not update policies.
- AL-337 owns outcome attribution; AL-351 owns feedback contamination; AL-329 owns drift surveillance. AL-384 consumes these outputs.
- AL-383 pins joint intervention strategy identity and treatment history. AL-384 checks whether policy-value evaluation is supported by observed action histories and their generating probabilities.

AL-384 does not estimate policy value, calculate propensities, compute importance weights, fit nuisance models, learn policies, generate exploration actions, authorize interventions, or deploy policies. It creates no policy registry, trajectory store, probability logger, estimator, reward engine or evaluation platform.

## 3. Scope and exclusions

In scope: target-policy and behavior-policy identity; immutable version history; action-space compatibility; exact pre-decision information sets; logged versus estimated action probabilities; deterministic versus stochastic policies; sequential support and positivity; trajectory-level support; structural zero versus missing logging; probability normalization/precision; policy changes within a trajectory; censoring, truncation and delayed outcomes; trajectory selection; train/tune/holdout separation; nested evaluation leakage; temporal/group isolation; estimator and nuisance-model identity; importance-weight and clipping assumptions; weight concentration and effective-sample diagnostics; doubly robust component compatibility; model-based evaluation uncertainty; reward/utility/constraint identity; comparator and target population; distribution shift; extrapolation; partial identification; abstention; provenance and downstream claim ceiling.

Out of scope: policy learning, exploration, optimization, off-policy evaluation calculations, propensity estimation, importance-weight calculation, model fitting, reward engineering, causal identification, experiment design, outcome scoring, deployment, authorization, actuation or automatic policy revision.

## 4. Formal evaluation contract

Define a read-only evaluation case:

[
E=(Q,\pi,\mu,\mathcal H,\mathcal A,\mathcal D,\widehat V,\mathcal O,\mathcal C,\mathcal S,\mathcal P)
]

where Q is the target policy-value question and estimand; π is the target policy; μ is the behavior/data-generating policy or policy sequence; H is the time-indexed pre-decision history; A is the action space and feasible-action contract; D is the trajectory dataset and selection/censoring manifest; V-hat is the owner-issued estimator output and contract; O is outcome/reward/utility and constraints; C is comparator; S is population/environment/time scope; P is provenance for sources, software, policies, estimators and partitions.

For decision t, a logged action probability is meaningful only relative to the behavior policy, selected action and information available before that action:

[
\mu_t(a_t\mid h_t,\nu_t)
]

where ν is the exact behavior-policy version. A missing probability is not zero; a probability estimated retrospectively is not a logged probability. The audit does not calculate the probability.

Sequential support is not established by checking each action marginally. The relevant support concerns histories and action sequences reachable under the target policy. The audit consumes canonical positivity/support diagnostics and verifies their exact scope, rather than deriving a new positivity theorem or estimating support itself.

## 5. Mandatory semantic distinctions

Target policy is not behavior policy; policy identity is not policy version; planned policy is not data-generating policy; action probability is not action frequency; logged propensity is not retrospectively estimated propensity; probability zero is not missing probability; structural zero is not sample zero; marginal support is not sequential support; per-stage support is not trajectory support; action support is not history support; deterministic policy is not stochastic policy; randomized assignment is not policy randomization; action label is not action semantics; decision-time history is not hindsight reconstruction; action feasibility is not action selection; policy change is not a new independent trajectory; incomplete trajectory is not a complete negative outcome; censoring is not zero reward; selective outcome availability is not random missingness; training performance is not policy value; selected policy performance is not independent evaluation; nested evaluation is not a single reused holdout; predicted outcome is not observed outcome; model-based extrapolation is not empirical support; importance weight is not evidence quality; clipped weights are not original weights; effective sample size is not raw trajectory count; doubly robust is not assumption-free; reward maximization is not constraint satisfaction; policy value is not causal identification by itself; a finite estimator output is not proof of identification; no support evidence is not evidence of adequate overlap; evaluation is not deployment permission.

## 6. Cross-owner audit procedure

1. Pin target policy-value question, estimand, comparator, outcome, reward/utility, horizon and target population.
2. Resolve immutable target-policy and behavior-policy IDs, versions, action spaces and effective intervals.
3. Bind every trajectory and decision to the behavior policy that actually generated the action.
4. Reconstruct the pre-decision information set using valid-time, observation-time and receipt-time evidence.
5. Check action identity, parameterization, feasibility and policy/action-space compatibility.
6. Verify propensity provenance and exact conditioning history. Preserve logged versus estimated probabilities.
7. Check deterministic/stochastic semantics and the complete distribution where available.
8. Consume AL-327 support/positivity and identification receipts for the exact target policy and sequential histories.
9. Preserve structural zeros, unavailable actions, missing logging, sampling zeros and unsupported histories as distinct states.
10. Segment policy-version changes, overrides and human interventions within trajectories.
11. Audit incomplete trajectories, censoring, delayed labels, selective outcome observation and inclusion/exclusion mechanisms.
12. Consume AL-249 train/tune/validation/test and nested-evaluation manifests; detect reuse and selection contamination.
13. Consume estimator contracts without recomputing estimates: estimand, assumptions, nuisance models, weights, clipping, uncertainty and data manifest.
14. Audit importance-weight lineage, sequential probability assumptions, concentration and trajectory-level effective-sample diagnostics.
15. Check doubly robust components, model-based evaluation and uncertainty against exact versions and support conditions.
16. Bind outcome/reward/utility, constraints, comparator, population, site, environment and evaluation horizon.
17. Consume AL-329 distribution-shift and reliability findings; inspect policy-relevant state-action-history support, not only raw feature stability.
18. Emit a bounded read-only receipt: SUPPORTED_WITHIN_SCOPE, PARTIALLY_SUPPORTED, UNSUPPORTED or UNKNOWN/INCOMPLETE, with reasons and claim ceiling.

## 7. Algorithms AL384.01–AL384.36

### AL384.01 — Pin policy-value question and target estimand

Pin target policy-value estimand, comparator, outcome, horizon, objective and target population.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.02 — Resolve target policy identity and version

Resolve immutable policy ID/version, action space, decision rules, stochasticity, constraints and effective interval.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.03 — Resolve behavior policy generating each trajectory

Bind each trajectory to the actual data-generating behavior policy and logger; unknown origin remains unknown.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.04 — Bind each decision to pre-decision history

Reconstruct information available before each action using event, observation and receipt times; exclude hindsight.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.05 — Validate action-space identity and compatibility

Compare action identifiers, parameters, units, feasibility and action-space versions across all owners.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.06 — Verify logged action-probability provenance

Verify probability source, logging time, conditioning history, policy hash and action binding; distinguish logged from estimated propensities.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.07 — Preserve stochastic-policy distributions

Preserve the complete action distribution and declared support; do not reduce to argmax.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.08 — Distinguish deterministic choice from randomized assignment

Distinguish deterministic choice, policy randomization, experimental randomization and external assignment.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.09 — Check sequential support at each history

Consume sequential positivity diagnostics for exact target policy and reachable decision histories.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.10 — Check trajectory-level support across stages

Check support for complete target-policy trajectories and history/action paths, not marginal frequencies.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.11 — Preserve structural-zero and unavailable-action semantics

Keep structural zero, policy prohibition, unavailable action, absent logging and sampling zero distinct.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.12 — Audit probability normalization and precision

Validate normalization, precision, rounding, underflow, clipping and serialization without repairing source data.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.13 — Bind propensity to exact policy, context and action

Bind each propensity to exact policy version, pre-decision history, available actions and selected action.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.14 — Preserve policy changes as trajectory segments

Segment trajectories at policy changes, overrides and human interventions; do not pool unmarked changes.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.15 — Audit censoring, truncation and incomplete trajectories

Preserve censoring, shutdown, failure, withdrawal, horizon truncation and incomplete trajectory causes.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.16 — Preserve delayed and selectively observed outcomes

Bind delayed outcomes to pending/observed/censored states; do not encode unobserved as zero or success.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.17 — Audit trajectory inclusion and exclusion

Audit trajectory inclusion/exclusion and retain selection and missingness mechanisms.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.18 — Check policy-selection/evaluation data separation

Verify policy-selection, training, tuning, validation and final-evaluation partitions.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.19 — Audit nested selection and tuning boundaries

Check nested selection boundaries and whether outer evaluation contaminated later estimates.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.20 — Preserve temporal and group holdout integrity

Preserve temporal, entity, group, site and episode holdout boundaries.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.21 — Consume off-policy estimator contracts without recomputation

Consume estimator name/version, estimand, assumptions, nuisance models, data manifest and uncertainty; do not recompute.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.22 — Audit importance-weight definitions and assumptions

Check importance ratios against exact behavior/target probabilities and sequential support assumptions.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.23 — Check weight concentration and effective-sample diagnostics

Inspect weight concentration, tail behavior and effective-sample diagnostics at trajectory level.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.24 — Preserve clipping, truncation and normalization transformations

Record clipping, truncation and self-normalization rules and resulting estimator transformations.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.25 — Audit doubly robust component compatibility

Verify doubly robust components target same estimand, histories, action definitions, versions and partitions.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.26 — Preserve model-based evaluation assumptions and uncertainty

Bind model-based value to transition/reward model versions, validation domain, calibration and uncertainty.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.27 — Distinguish predictions from observed policy outcomes

Keep predicted counterfactuals, simulated rollouts, logged observations and realized outcomes distinct.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.28 — Audit sequential dependence and trajectory uncertainty

Check uncertainty for within-trajectory, repeated-decision, cluster, site and randomization dependence.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.29 — Preserve reward, utility and multi-outcome identity

Pin reward/utility, discounting, delayed effects, aggregation, preferences and multi-outcome tradeoffs.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.30 — Bind constraints and safety limits to evaluation

Check explicit constraints separately from reward optimization; scalar objective cannot absorb hard constraints.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.31 — Audit baseline and comparator policy identity

Resolve exact baseline/comparator policy and its information, action, environment and version contract.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.32 — Preserve target-population and environment scope

Bind value claims to population, system, context, site, environment and time interval actually supported.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.33 — Audit policy-relevant distribution shift

Consume drift diagnostics for state-action-history distribution; feature-only stability is insufficient.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.34 — Check action-space extrapolation and unsupported regions

Identify target actions/paths outside observed behavior support; model extrapolation is not empirical support.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.35 — Bind uncertainty, partial identification and abstention

Preserve intervals, partial-identification bounds, model uncertainty, sensitivity and abstention conditions.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

### AL384.36 — Emit deterministic policy-evaluation support receipt

Emit deterministic read-only receipt with dependencies, supported scope, unresolved assumptions and claim ceiling.

**Output:** exact owner references, versions, scope, status, assumptions, evidence lineage, uncertainty and unresolved gaps. No policy selection, value estimation, approval or deployment.

## 8. Invariants INV384-01–INV384-44

1. **INV384-01** — Every policy-value claim is bound to an explicit target policy and estimand.
2. **INV384-02** — Target and behavior policies are distinct immutable identities.
3. **INV384-03** — Each trajectory is bound to the behavior policy version that generated its actions.
4. **INV384-04** — Every decision uses only history available before that decision.
5. **INV384-05** — Action identity and action-space semantics are versioned.
6. **INV384-06** — Action probability is bound to exact pre-decision history, policy version and selected action.
7. **INV384-07** — Missing propensity is UNKNOWN, not probability zero or one.
8. **INV384-08** — A deterministic policy is not silently represented as stochastic, or vice versa.
9. **INV384-09** — Marginal action support does not establish sequential trajectory support.
10. **INV384-10** — Support at one stage does not establish support for all later histories.
11. **INV384-11** — Structural zero, unobserved action, unavailable action and logging failure remain distinct.
12. **INV384-12** — Probability vectors retain declared support, normalization and numerical precision.
13. **INV384-13** — Propensities from another policy, context or time are not substituted.
14. **INV384-14** — Within-trajectory policy changes create explicit versioned segments.
15. **INV384-15** — Censoring and truncation are not treated as ordinary negative outcomes.
16. **INV384-16** — Delayed outcome availability does not imply zero or favorable outcome.
17. **INV384-17** — Trajectory inclusion and exclusion mechanisms remain visible.
18. **INV384-18** — Policy-selection data are not silently reused as independent final evaluation data.
19. **INV384-19** — Nested selection boundaries remain intact across tuning and evaluation.
20. **INV384-20** — Temporal holdouts and group holdouts preserve declared isolation.
21. **INV384-21** — Off-policy estimates retain exact estimator and assumption contracts.
22. **INV384-22** — Importance weighting requires valid sequential probability and support assumptions.
23. **INV384-23** — High weight concentration is not hidden by a mean estimate.
24. **INV384-24** — Clipping and normalization are recorded as estimator transformations.
25. **INV384-25** — Doubly robust status is not an unconditional guarantee under misspecification or absent support.
26. **INV384-26** — Model-based policy value remains conditional on model adequacy and uncertainty.
27. **INV384-27** — Predicted outcomes are not relabeled as observed policy outcomes.
28. **INV384-28** — Repeated decisions within a trajectory are not independent samples by default.
29. **INV384-29** — Reward and utility definitions remain versioned and multi-outcome tradeoffs explicit.
30. **INV384-30** — Constraint satisfaction is not inferred from scalar reward alone.
31. **INV384-31** — Baseline and comparator policies are pinned and semantically comparable.
32. **INV384-32** — Evaluation claims are limited to supported population, context and environment.
33. **INV384-33** — Distribution shift is assessed for relevant history-action distribution, not raw features alone.
34. **INV384-34** — Unsupported target-policy actions are not justified by extrapolation alone.
35. **INV384-35** — Partial identification, uncertainty and abstention are preserved.
36. **INV384-36** — Policy performance estimates do not authorize deployment.
37. **INV384-37** — Evaluation output alone does not establish causal identification.
38. **INV384-38** — Shared trajectories reused across estimators are not counted as independent evidence.
39. **INV384-39** — Policy versions are not pooled without an explicit valid comparison design.
40. **INV384-40** — A finite estimator output does not prove its assumptions hold.
41. **INV384-41** — Absence of support evidence is not evidence of adequate overlap.
42. **INV384-42** — Failed, interrupted and partially observed trajectories retain their status.
43. **INV384-43** — Owner receipts retain provenance, versions and historical cutoff semantics.
44. **INV384-44** — Read-only audit cannot select, approve, deploy or execute a policy.

## 9. Ten transient read-only projections

1. **PolicyIdentityProjection** — target policy, action space, decision-rule versions, objective and effective interval
2. **BehaviorPolicyTrajectoryProjection** — data-generating behavior policy, trajectories, version segments and logging provenance
3. **DecisionHistoryAndActionSupportProjection** — pre-decision information sets, action histories, feasible actions and support strata
4. **ActionProbabilityProvenanceProjection** — propensity source, conditioning history, action probability, precision and policy binding
5. **SequentialPositivityProjection** — marginal and sequential positivity, structural zeros, unsupported histories and action paths
6. **TrajectorySelectionAndCensoringProjection** — trajectory selection, missing outcomes, censoring, truncation and delayed labels
7. **EvaluationSplitAndLeakageProjection** — train/tune/validation/test boundaries, nested selection, temporal and group isolation
8. **OffPolicyEstimatorContractProjection** — estimator, estimand, assumptions, nuisance models, weights, clipping and uncertainty
9. **DistributionShiftAndExtrapolationProjection** — target-vs-behavior state/action distribution shift, extrapolation and transport limits
10. **PolicyValueClaimContinuityProjection** — claim identity, baseline, population, outcome, scope, provenance, uncertainty and authorization separation

Projections are ephemeral audit views. They do not become canonical policy, trajectory, probability, estimator or evaluation stores.

## 10. Verdict vocabulary

POLICY_IDENTITY_INCOMPLETE; BEHAVIOR_POLICY_UNKNOWN; POLICY_VERSION_MISMATCH; ACTION_IDENTITY_MISMATCH; DECISION_HISTORY_LEAKAGE; PROPENSITY_UNAVAILABLE; PROPENSITY_PROVENANCE_MISMATCH; POLICY_STOCHASTICITY_MISMATCH; PROBABILITY_NORMALIZATION_FAILURE; SEQUENTIAL_SUPPORT_FAILURE; TRAJECTORY_SUPPORT_FAILURE; STRUCTURAL_ZERO_UNSUPPORTED; ACTION_UNAVAILABLE_IN_CONTEXT; TRAJECTORY_SELECTION_BIAS_RISK; CENSORING_OR_TRUNCATION_UNRESOLVED; OUTCOME_AVAILABILITY_BIAS_RISK; EVALUATION_REUSE_LEAKAGE; NESTED_EVALUATION_BREACH; HOLDOUT_CONTAMINATION; ESTIMATOR_CONTRACT_MISSING; IMPORTANCE_WEIGHT_LINEAGE_FAILURE; WEIGHT_CONCENTRATION_WARNING; WEIGHT_TRANSFORMATION_UNRECORDED; DOUBLY_ROBUST_CONTRACT_MISMATCH; MODEL_ADEQUACY_UNRESOLVED; PREDICTION_OBSERVATION_CONFLATION; DEPENDENCE_STRUCTURE_MISSING; OBJECTIVE_VERSION_MISMATCH; CONSTRAINT_VIOLATION_HIDDEN; BASELINE_POLICY_MISMATCH; TARGET_POPULATION_MISMATCH; POLICY_RELEVANT_SHIFT_DETECTED; OFF_POLICY_EXTRAPOLATION_UNSUPPORTED; PARTIAL_IDENTIFICATION_COLLAPSED; EVALUATION_NOT_AUTHORIZATION; SUPPORT_CONTINUITY_SUPPORTED_WITHIN_SCOPE; UNKNOWN_OR_INCOMPLETE.

Verdicts are not policy scores, effect estimates, causal proofs, approvals or deployment decisions. Conflicting owner outputs remain visible.

## 11. Failure and escalation conditions

Return a bounded finding when target or behavior policy identity is absent; policy versions are mixed; decision history contains future information; action labels or action spaces differ; propensity values are missing, stale, estimated or incorrectly bound; stochasticity is lost; sequential support is absent; target action paths are outside observed support; structural zero is confused with missingness; trajectories are selectively excluded; outcomes are censored or delayed; holdout data influenced policy selection; estimator assumptions are missing; importance ratios use the wrong policy; weight concentration is severe or hidden; clipping changes the estimator contract; doubly robust components are incompatible; model-based extrapolation exceeds validated scope; reward or constraint definitions change; comparator or target population differs; distribution shift affects policy-relevant histories; or a performance claim is used as deployment authorization.

Unknown or incomplete inputs remain UNKNOWN/INCOMPLETE. The audit routes the issue to the canonical owner and never repairs source data.

## 12. Research interpretation limits

Dynamic treatment regime literature formalizes a policy as sequential decision rules conditioned on evolving histories. Off-policy evaluation requires more than action labels: the behavior policy, action probabilities, support, history and outcome observation process matter. Recent benchmark evidence also cautions that off-policy evaluation methods can fail in realistic low-data regimes. Therefore AL-384 must not treat a familiar estimator name or finite numeric output as a validity certificate.

Clinical and behavioral examples ground the mathematical semantics; they do not establish that the same assumptions, action spaces or outcome measures transfer unchanged to engineering, robotics or general cognitive control.

## 13. Deliverables and maturity

- 36 detailed algorithms AL384.01–AL384.36.
- 44 invariants INV384-01–INV384-44.
- 10 transient read-only projections.
- Research dossier 83.
- EXP-297 with 84 scenarios T297-001–T297-084.
- README and source index entries.

**Status:** architecture specification WRITTEN; Research 83 WRITTEN; EXP-297 documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

L1 means a reviewable specification. It does not mean IThink can calculate policy value, identify all causal effects, or safely deploy adaptive policies.
