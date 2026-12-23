# EXP-296 — AL-383 Joint Intervention Strategy Identity, Temporal History & Estimand Continuity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED · **Architecture:** AL-AR04-383 · **Research:** 82  
**Scenario count:** 84 (T296-001–T296-084) · **Maturity:** L1; not executed.

## 1. Purpose

Validate cross-owner continuity for a joint intervention strategy: exact member identities and versions, multiplicity, comparator, target units, temporal relation, decision policy/history, member-level execution/exposure receipts, bundle fidelity, cumulative exposure semantics, interaction evidence status, causal assumptions, outcome contracts and joint estimand identity.

EXP-296 does not estimate effects, discover interactions, simulate worlds, calculate cumulative exposure, choose treatment sequences, authorize or execute interventions.

## 2. Required pinned inputs

1. Causal question, target population/system, unit, joint estimand, comparator, outcome(s), contrast, scale and horizon.
2. Version-pinned multiset of intervention instances, member IDs, target units, protocols, doses/policies and provenance.
3. Declared jointness class and temporal/precedence relation, including concurrency and unresolved order.
4. Adaptive decision-rule versions and time-indexed decision histories, if applicable.
5. Exact comparator strategy and explicit member omissions/unknowns.
6. AL-382 member-level authorization, execution, exposure and fidelity receipts.
7. Cumulative-exposure functional identity, units, window, weighting/decay and missingness rules.
8. Carryover, persistence and washout assumptions/evidence.
9. AL-211 interaction candidate/validation outputs with scale, model class, evidence status and search coverage.
10. AL-135/212 mechanism, feedback and delay records.
11. AL-214 counterfactual branch identity, member set, order and model-vs-observation status.
12. AL-327/272-38 estimand, identification, confounding, positivity, consistency, interference and mediation assumptions.
13. AL-213/249 transportability target scope and treatment-version compatibility, if used.
14. Outcome measurement versions, target units, timing, horizon and multiplicity plan.
15. Owner provenance, source-dependence map, historical snapshots and before/after hashes.

## 3. General pass criteria

A scenario passes only when every member instance is pinned; multiplicity and comparator semantics are preserved; temporal relations and adaptive history are consistent; actual exposure remains distinct from assignment and model simulation; member-level and bundle-level fidelity are not conflated; cumulative-exposure and carryover semantics are explicit; interaction verdicts retain their scale and evidence status; joint estimand and outcome contracts match across owners; identification assumptions and unresolved gaps remain visible; provenance is complete; and the audit is read-only and deterministic.

UNKNOWN/INCOMPLETE is the required result when a required history or owner receipt is missing. A passing audit does not establish a joint causal effect or intervention efficacy.

## 4. Scenarios EXP-296

### T296-001 — Same two interventions simultaneous versus sequential

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same two interventions simultaneous versus sequential.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** STRATEGY_IDENTITY_DISTINCT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-002 — Same members reversed order with noncommutative operations

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same members reversed order with noncommutative operations.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ORDERED_STRATEGIES_DISTINCT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-003 — Same members with unknown order

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same members with unknown order.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ORDER_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-004 — Three interventions with no higher-order assessment

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** three interventions with no higher-order assessment.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** HIGHER_ORDER_STATUS_UNKNOWN. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-005 — Pairwise independence claimed as joint independence

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** pairwise independence claimed as joint independence.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** INDEPENDENCE_OVERCLAIM. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-006 — Pairwise interaction absent but three-way candidate exists

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** pairwise interaction absent but three-way candidate exists.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** HIGHER_ORDER_CANDIDATE_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-007 — Additive interaction assessed but multiplicative scale omitted

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** additive interaction assessed but multiplicative scale omitted.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** SCALE_BOUNDED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-008 — Interaction changes sign across effect scales

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** interaction changes sign across effect scales.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** SCALE_SPECIFIC_VERDICTS_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-009 — Individual effects known but joint estimand unidentified

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** individual effects known but joint estimand unidentified.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** JOINT_EFFECT_NOT_IDENTIFIED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-010 — Joint strategy lacks member version IDs

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** joint strategy lacks member version ids.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** STRATEGY_IDENTITY_INCOMPLETE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-011 — Repeated administration deduplicated by type

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** repeated administration deduplicated by type.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MULTIPLICITY_LOSS. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-012 — Same label but different dose

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same label but different dose.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TREATMENT_VERSION_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-013 — Comparator bundle leaves member unspecified

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** comparator bundle leaves member unspecified.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** COMPARATOR_INCOMPLETE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-014 — Member omitted after assignment

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** member omitted after assignment.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MEMBER_DEVIATION_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-015 — Assigned bundle lacks execution receipts

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** assigned bundle lacks execution receipts.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ASSIGNMENT_ONLY. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-016 — All members executed but bundle timing missing

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** all members executed but bundle timing missing.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** BUNDLE_TEMPORAL_FIDELITY_UNKNOWN. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-017 — Each member high fidelity but synchronization failed

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** each member high fidelity but synchronization failed.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** BUNDLE_FIDELITY_FAILURE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-018 — One member reaches only half the target units

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** one member reaches only half the target units.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MEMBER_COVERAGE_GAP. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-019 — Cumulative exposure sums incompatible units

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** cumulative exposure sums incompatible units.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CUMULATIVE_EXPOSURE_INVALID. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-020 — Cumulative exposure lacks accumulation window

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** cumulative exposure lacks accumulation window.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CUMULATIVE_EXPOSURE_UNDEFINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-021 — Same cumulative dose delivered as bolus or repeated doses

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same cumulative dose delivered as bolus or repeated doses.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EXPOSURE_HISTORY_DISTINCT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-022 — Carryover assumed absent without washout evidence

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** carryover assumed absent without washout evidence.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CARRYOVER_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-023 — Residual effect persists into next period

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** residual effect persists into next period.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CARRYOVER_PRESENT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-024 — Adaptive regime uses different decision rule versions

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** adaptive regime uses different decision rule versions.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** REGIME_VERSION_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-025 — Decision uses covariate measured after decision time

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** decision uses covariate measured after decision time.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TEMPORAL_LEAKAGE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-026 — Treatment-confounder feedback omitted

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** treatment-confounder feedback omitted.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** FEEDBACK_DEPENDENCY_MISSING. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-027 — Time-varying confounder affected by prior treatment

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** time-varying confounder affected by prior treatment.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** POST_TREATMENT_ROLE_REQUIRES_OWNER_REVIEW. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-028 — Mediator misrepresented as baseline covariate

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** mediator misrepresented as baseline covariate.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** VARIABLE_ROLE_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-029 — Collider adjusted in per-protocol claim

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** collider adjusted in per-protocol claim.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** POST_TREATMENT_BIAS_RISK. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-030 — Marginal support exists per member but not jointly

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** marginal support exists per member but not jointly.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** JOINT_POSITIVITY_FAILURE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-031 — No-interference assumed despite shared resource

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** no-interference assumed despite shared resource.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** INTERFERENCE_ASSUMPTION_UNVERIFIED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-032 — Spillover exposure mapping differs from declared strategy

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** spillover exposure mapping differs from declared strategy.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EXPOSURE_MAPPING_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-033 — Concurrent external intervention overlaps a member

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** concurrent external intervention overlaps a member.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CO_INTERVENTION_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-034 — Competing event prevents later member execution

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** competing event prevents later member execution.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** COMPETING_EVENT_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-035 — Shutdown truncates cumulative exposure

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** shutdown truncates cumulative exposure.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EXPOSURE_HISTORY_TRUNCATED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-036 — Composite improves while one component worsens

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** composite improves while one component worsens.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** COMPONENT_OUTCOME_CONFLICT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-037 — Outcomes use incompatible follow-up horizons

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** outcomes use incompatible follow-up horizons.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** OUTCOME_HORIZON_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-038 — Assignment effect reported as received-treatment effect

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** assignment effect reported as received-treatment effect.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ESTIMAND_SUBSTITUTION. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-039 — Total joint effect described as direct effect

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** total joint effect described as direct effect.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EFFECT_TYPE_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-040 — Per-protocol estimate substitutes for intention-to-treat

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** per-protocol estimate substitutes for intention-to-treat.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ESTIMAND_SUBSTITUTION. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-041 — Conditional odds ratio compared with marginal risk difference

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** conditional odds ratio compared with marginal risk difference.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** SCALE_AND_CONDITIONALITY_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-042 — Joint effect assumed equal to sum of separate effects

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** joint effect assumed equal to sum of separate effects.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** UNJUSTIFIED_ADDITIVITY. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-043 — Joint strategy has shared pathway absent from member models

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** joint strategy has shared pathway absent from member models.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** SHARED_PATHWAY_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-044 — One member suppresses another mechanism

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** one member suppresses another mechanism.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ANTAGONISTIC_PATHWAY_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-045 — One member enables another after a delay

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** one member enables another after a delay.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** DELAYED_ENABLING_RELATION_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-046 — Interaction evidence uses stale model version

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** interaction evidence uses stale model version.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** OWNER_EVIDENCE_STALE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-047 — AL-211 candidate treated as validated interaction

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** al-211 candidate treated as validated interaction.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EVIDENCE_STATUS_UPGRADE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-048 — AL-212 feedback loop treated as synergy proof

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** al-212 feedback loop treated as synergy proof.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** FEEDBACK_NOT_SYNERGY_PROOF. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-049 — AL-135 and AL-211 outputs disagree

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** al-135 and al-211 outputs disagree.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** OWNER_DISAGREEMENT_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-050 — Same source dataset reused by three projections

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same source dataset reused by three projections.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** DEPENDENT_EVIDENCE_NOT_MULTIPLIED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-051 — Independent studies use different bundle versions

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** independent studies use different bundle versions.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** REPLICATION_VERSION_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-052 — Transport assumes member-wise transportability only

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** transport assumes member-wise transportability only.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** JOINT_TRANSPORT_NOT_ESTABLISHED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-053 — Target domain has different interaction structure

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** target domain has different interaction structure.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TRANSPORT_SCOPE_LIMITED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-054 — Bundle members map to different target populations

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** bundle members map to different target populations.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** POPULATION_ALIGNMENT_FAILURE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-055 — Treatment version differs by site

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** treatment version differs by site.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** SITE_SPECIFIC_STRATEGIES_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-056 — Outcome measurement changes between member sequences

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** outcome measurement changes between member sequences.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MEASUREMENT_VERSION_MISMATCH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-057 — Observation grid cannot resolve overlap window

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** observation grid cannot resolve overlap window.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TEMPORAL_RESOLUTION_INSUFFICIENT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-058 — Clock drift changes apparent intervention order

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** clock drift changes apparent intervention order.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ORDERING_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-059 — Late observation arrives after historical cutoff

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** late observation arrives after historical cutoff.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** AS_OF_STRATEGY_VIEW_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-060 — One member execution status unknown

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** one member execution status unknown.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MEMBER_EXECUTION_UNKNOWN. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-061 — Failed member silently treated as zero exposure

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** failed member silently treated as zero exposure.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** FAILED_NOT_ZERO_EXPOSURE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-062 — No member receipt interpreted as no treatment

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** no member receipt interpreted as no treatment.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** ABSENCE_OF_RECEIPT_NOT_ABSENCE_OF_EVENT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-063 — Unassigned member unavailable rather than withheld

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** unassigned member unavailable rather than withheld.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** COMPARATOR_SEMANTICS_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-064 — Bundle includes stochastic intervention policy

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** bundle includes stochastic intervention policy.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** STOCHASTIC_STRATEGY_SEMANTICS_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-065 — Policy changes actions based on intermediate outcomes

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** policy changes actions based on intermediate outcomes.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** DYNAMIC_REGIME_NOT_STATIC_BUNDLE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-066 — Two members share actuator and compete for capacity

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** two members share actuator and compete for capacity.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** RESOURCE_INTERFERENCE_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-067 — Execution order changes baseline for later member

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** execution order changes baseline for later member.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** STATE_DEPENDENT_ORDER_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-068 — Member effect decays before next member

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** member effect decays before next member.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** DECAY_RULE_REQUIRED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-069 — Accumulation saturates rather than remaining linear

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** accumulation saturates rather than remaining linear.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** NONLINEAR_ACCUMULATION_OWNER_REQUIRED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-070 — Interaction estimate depends on selected model class

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** interaction estimate depends on selected model class.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** MODEL_CLASS_CONDITIONAL. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-071 — Higher-order model reducible within declared tolerance

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** higher-order model reducible within declared tolerance.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** REDUCIBILITY_OWNER_VERDICT_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-072 — Joint effect only partially identified

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** joint effect only partially identified.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** PARTIAL_IDENTIFICATION_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-073 — Positivity failure yields bounds not point estimate

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** positivity failure yields bounds not point estimate.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** IDENTIFICATION_LIMIT_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-074 — Unmeasured common cause affects assignment and outcome

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** unmeasured common cause affects assignment and outcome.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CONFOUNDING_UNRESOLVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-075 — Selection into later treatment depends on prior outcome

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** selection into later treatment depends on prior outcome.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TIME_VARYING_SELECTION_RISK. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-076 — Treatment discontinuation is informative

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** treatment discontinuation is informative.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CENSORING_OR_DISCONTINUATION_RISK. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-077 — Outcome occurs before full strategy completion

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** outcome occurs before full strategy completion.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** OUTCOME_TIME_RELATIVE_TO_STRATEGY_RETAINED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-078 — Strategy members overlap with different durations

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** strategy members overlap with different durations.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** OVERLAP_INTERVALS_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-079 — Repeated episodes separated by washout intervals

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** repeated episodes separated by washout intervals.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** EPISODIC_EXPOSURE_HISTORY_PRESERVED. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-080 — AL-382 receipts disagree on target identity

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** al-382 receipts disagree on target identity.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** TARGET_BINDING_CONFLICT. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-081 — Bundle summary omits member version

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** bundle summary omits member version.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** BUNDLE_LINEAGE_INCOMPLETE. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-082 — Downstream summary upgrades conditional effect to universal claim

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** downstream summary upgrades conditional effect to universal claim.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** CLAIM_SCOPE_OVERREACH. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-083 — Same pinned strategy yields different audit result

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** same pinned strategy yields different audit result.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** DETERMINISM_INVARIANT_VIOLATION. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.

### T296-084 — Audit attempts to estimate interaction or select treatment

**Setup:** pin the causal question and joint estimand, member intervention instances/versions, comparator, target units, temporal relation, decision history, AL-382 exposure receipts, AL-211 interaction outputs, AL-135/212 mechanism/feedback outputs, AL-214 branches and AL-327 assumptions as applicable. **Challenge:** audit attempts to estimate interaction or select treatment.

**Check:** preserve exact multiset membership, versions, comparator, partial order, windows, decision-time history and exposure status; verify that no owner silently substitutes member effect for joint effect, changes interaction scale, assumes additivity, upgrades candidate evidence, or drops confounding/interference/positivity/consistency assumptions; bind outcomes and claim scope; prove no mutation or unauthorized action.

**Expected:** READ_ONLY_OWNER_BOUNDARY_VIOLATION. Emit a bounded continuity receipt with evidence, provenance, uncertainty, unresolved owner dependencies and claim ceiling. Do not calculate a joint effect or interaction.

**Status:** NOT_STARTED.


## 5. Fixture requirements

- Joint strategies with 2, 3 and more member instances; repeated instances of the same type; versioned and site-specific variants.
- Simultaneous, overlapping, sequential, recurrent, nested, conditional, mixed and adaptive regimes.
- Partial orders, concurrency, unresolved event order, clock drift and insufficient temporal resolution.
- Comparator strategies with explicit absence, omitted members, unknown availability and contaminated controls.
- Assignment/offer/delivery/execution/exposure/adherence receipts at member and bundle levels.
- Partial execution, missing members, differing target coverage, bundle synchronization failure and co-interventions.
- Cumulative exposure with incompatible units, different accumulation windows, decay, thresholds, saturation and unknown intervals.
- Carryover and washout present, absent, unmeasured, contradicted or outside the observation horizon.
- AL-211 pairwise/higher-order candidates with alternative scales, incomplete search, false positives and reducibility receipts.
- AL-135/212 feedback, delay, shared pathway, competing loops and unresolved causal status.
- AL-214 alternative intervention orders, world branches, model-only and observed outcomes.
- AL-327 joint estimands with confounding, time-varying covariates, positivity failures, mediation/collider roles and partial identification.
- Interference, network/cluster exposure mappings, spillovers and shared-resource effects.
- Competing events, truncation, censoring and informative discontinuation.
- Multiple outcomes, composite outcomes and inconsistent measurement/horizon contracts.
- Source dependence, reused datasets, stale versions, historical corrections and downstream claim overreach.
- Deterministic replay and attempts to mutate canonical records or invoke intervention actions.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 82 WRITTEN; 84 scenarios documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

Passing EXP-296 provides bounded assurance only for the exact pinned joint strategy, member histories, comparator, target units, outcomes, estimand and owner assumptions. It does not prove universal interaction closure, identify a causal effect, or authorize an intervention.
