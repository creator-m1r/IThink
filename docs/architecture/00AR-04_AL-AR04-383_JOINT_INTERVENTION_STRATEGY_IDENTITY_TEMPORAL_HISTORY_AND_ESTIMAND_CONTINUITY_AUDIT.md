# AL-AR04-383 — Joint Intervention Strategy Identity, Temporal History & Estimand Continuity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-382 · **Type:** read-only cross-owner assurance audit  
**Research dossier:** 82 · **Validation plan:** EXP-296 (84 scenarios)  
**Maturity:** L1 specification only. No runtime capability or implementation is claimed.

## 1. Purpose and precise gap

AL-383 audits whether IThink preserves the identity and semantics of a joint intervention strategy while separate causal, dynamical, counterfactual, execution and evaluation owners construct, simulate, validate, realize and communicate it.

The gap is not discovery of interaction, simulation of combined interventions, mechanism composition, feedback analysis, treatment execution or causal estimation. Those are already owned elsewhere. The gap is continuity between their outputs: do all owners refer to the same members, versions, comparator, temporal arrangement, decision history, realized exposure and joint estimand?

**Primary question:** Given a joint strategy consisting of multiple intervention instances, can the system prove that every downstream claim refers to the same version-pinned strategy and target history that was specified, authorized, simulated or evaluated, and actually realized—without silently changing member identity, multiplicity, sequence, overlap, adaptive rule, cumulative-exposure definition, comparator, outcome horizon, effect scale or estimand?

## 2. Canonical ownership and non-duplication

| Owner | Canonical responsibility | AL-383 consumes/checks |
|---|---|---|
| AL-135 | Multilevel causal mechanisms, interaction, stocks/flows, delays, feedback and trajectories | Mechanism identities and dynamic assumptions; no re-composition |
| AL-211 | Additivity, pairwise and higher-order interaction discovery, synergy, redundancy and reducibility | Exact interaction candidate/validation status; no interaction search |
| AL-212 | Causal feedback-loop topology, polarity, delay, loop interaction and dynamic validation | Versioned feedback receipts; no loop discovery |
| AL-214 | Parameterized-world simulation, joint intervention branches, interaction terms, cumulative contrasts and alternative order | World/branch/member-set lineage; no simulation |
| AL-327 | Causal questions, estimands, identification, interaction/heterogeneity, time-varying effects and bundled interventions | Canonical estimand, assumptions and identification status; no effect estimation |
| AL-213 / AL-249 | Causal-effect and mechanism transportability | Joint-strategy transport assumptions and target scope; no transport formula |
| AL-216 | Macro/micro intervention correspondence and causal scale validation | Pinned correspondence refs; no remapping |
| AL-272-38 / AL-272-60 | Causal reasoning, intervention analysis and counterfactual worlds | Query and scenario identity; no causal reasoning or simulation |
| AL-028 / AL-356 | Orchestration and execution lifecycle | Dispatch/execution receipts; no execution control |
| AL-382 | Member-level realization, execution fidelity and actual exposure attribution | Per-member realization/exposure receipts; no re-assessment of member fidelity |
| AL-358 | Cross-goal interaction, synergy and portfolio coherence | Only where goals/commitments constrain a strategy; not a treatment-effect owner |
| AL-130; AL-050/074 | Trace, provenance, persistence and reproducible event lineage | Canonical history and source lineage |

AL-211 is the explicit interaction-structure owner. AL-214 already compares alternative intervention orders and joint/cumulative contrasts. AL-135 and AL-212 already model mechanism interaction and feedback. AL-327 owns causal estimands, bundled interventions and identification assumptions. AL-383 therefore does **not** create an interaction engine, bundle simulator, joint-effect estimator, treatment scheduler, cumulative dose calculator, dynamic regime learner, mechanism graph, feedback detector or intervention registry.

## 3. Scope and exclusions

In scope: exact identity of a joint strategy and each member instance; versioned membership, multiplicity, comparator and target-unit alignment; temporal relation semantics; dynamic treatment regime identity and time-indexed decision histories; cross-owner continuity of assignment, member execution, actual exposure and fidelity receipts; cumulative exposure, carryover and washout semantics; identity/status continuity for AL-211 and AL-135/212 outputs; preservation of interaction scale, model class, assumptions and uncertainty; joint estimand identity, outcome horizon, target population, comparator and effect scale; lineage, source dependence, version freshness, unresolved states and downstream claim ceiling.

Out of scope: discovering or estimating interactions; simulating joint interventions; estimating causal effects; choosing intervention sequences, doses or policies; calculating cumulative exposure from raw measurements; authorizing, dispatching, executing, stopping or compensating operations; replacing canonical owners; creating a new registry, exposure ledger, causal graph, event store or estimand engine.

## 4. Formal strategy and history identity

A joint strategy is not merely an unordered list. Its read-only audit identity contains:
- Q: causal question and target estimand identity;
- G: target system/population, unit and context;
- M: finite multiset of versioned intervention instances;
- P: owner-supplied temporal/precedence relation, including concurrency and unresolved ordering;
- W: intervention windows, durations, overlap and decision times;
- Π: static policy or adaptive decision rule and its version;
- H: time-indexed treatment/covariate/outcome history available at each decision;
- C: exact comparator strategy;
- Y: outcome identities, measurements and horizons;
- S: declared effect scale and contrast semantics;
- A: identification, consistency, positivity, interference, carryover and other assumptions;
- V: pinned owner/model/protocol versions and provenance.

The multiset M preserves repeated instances. The relation P may be a partial order: concurrent operations must not be forced into an arbitrary total order. Strategy identity is not inferred by sorting member names.

### 4.1 Jointness classes

SIMULTANEOUS, OVERLAPPING, SEQUENTIAL, RECURRENT, ADAPTIVE, CONDITIONAL, NESTED, BUNDLED, MIXED and UNKNOWN. Classes may co-occur where the data model allows it. They are descriptive semantics, not causal findings.

### 4.2 Strategy identity versus treatment history

A strategy is the declared policy/sequence. A history is what was assigned, offered, delivered, executed, received, adhered to and measured over time. One strategy may generate different realized histories; one observed history may be compatible with several strategies. Do not identify one from the other without evidence.

### 4.3 Cumulative exposure

Cumulative exposure may mean a simple sum, duration-weighted amount, decayed history, thresholded burden, time-above-limit, recurrent dose or another domain-defined functional. AL-383 only checks the identity of the declared functional, unit, time window, weighting/decay, missingness and provenance. It never calculates a new cumulative exposure or assumes linear accumulation.

## 5. Joint estimand contract

For every joint-effect claim, preserve the target population/system and unit; exact joint intervention strategy or dynamic regime; exact comparator strategy; outcome and measurement contract; time origin and horizon; contrast definition; effect scale (additive, multiplicative, ratio, difference, rate, distributional or other); identification result and method owned by AL-327/causal estimator owners; and assumptions and scope.

A joint strategy effect is not automatically the sum of member-specific effects. A pairwise interaction estimate does not identify a joint strategy effect by itself. Interaction depends on the declared scale; a null interaction on one scale does not establish no interaction on another. An estimand is not identified merely because an estimator returned a number.

## 6. Cross-owner audit procedure

1. Pin causal question, target population/system, unit, joint strategy, comparator, outcome, contrast, scale and horizon.
2. Resolve every member by immutable intervention-instance ID and version from canonical owners.
3. Preserve multiplicity, member-specific targets, units, dose/policy and treatment versions.
4. Validate that the declared jointness class matches temporal relation and decision-policy receipts.
5. Reconstruct only the recorded partial order and decision history. Mark missing event order or unavailable history UNKNOWN.
6. Bind the exact comparator strategy; distinguish explicit absence from missing/unknown membership.
7. Consume AL-382 member-level execution and exposure receipts. Check bundle references, targets, versions and time windows.
8. Compare member-level and bundle-level identities. Do not infer bundle fidelity from member-level fidelity in isolation.
9. Bind cumulative-exposure and carryover semantics to exact strategy, measurement units, accumulation window and history.
10. Consume AL-211 interaction candidates/validation; retain scale, model class, evidence status, search bounds and version. Do not recompute or promote them.
11. Consume AL-135/212 mechanism and feedback outputs, preserving dynamic delay, regime and causal-status limitations.
12. Consume AL-214 scenario/world branch lineage, preserving model-only versus observed/realized status and alternative order.
13. Consume AL-327/272-38 causal query, estimand, identification and assumptions. Check member-set and comparator identity across the handoff.
14. Audit time-varying confounding, treatment-confounder feedback, mediator/collider roles, interference, positivity, consistency and competing events against owner receipts.
15. Verify outcome identity, measurement version, unit, time horizon and multiplicity.
16. Compare downstream effect claims to exact estimand, effect scale, population, history, identification status and unresolved assumptions.
17. Produce a deterministic read-only continuity receipt and route unresolved questions to canonical owners.

## 7. Mandatory semantic distinctions

Intervention type is not intervention instance; a set of labels is not a versioned strategy; set is not multiset when repetitions matter; simultaneous is not overlapping and not sequential; event order is not causal order; concurrent is not unknown order; strategy is not realized history; static bundle is not adaptive regime; assignment, offer, delivery, execution, exposure and adherence are distinct; member fidelity is not bundle fidelity; individual member effect is not joint strategy effect; main effect is not interaction effect; statistical interaction is not mechanistic interaction; pairwise interaction is not higher-order interaction; information synergy is not physical synergy; additive-scale interaction is not multiplicative-scale interaction; no detected interaction is not proof of no interaction; marginal support of members is not joint positivity; cumulative dose is not cumulative effect; carryover is not current-period exposure; washout assumption is not measured washout; treatment-confounder feedback is not static baseline confounding; mediator is not confounder and not collider; no interference is not an untested default; joint model prediction is not an identified joint causal effect; simulated bundle is not executed bundle; similar treatment labels are not treatment-version consistency; composite outcome is not each component outcome; total joint effect is not direct or indirect effect; conditional estimate is not marginal effect; same numeric value is not same estimand; shared evidence reused by owners is not independent replication; missing member receipt is not proof that member did not occur; unavailable history is not zero exposure; unknown order is not simultaneous operation; lack of a joint estimator is not zero joint effect.

## 8. Algorithms AL383.01–AL383.36

### AL383.01 — Pin the joint causal question

Bind target population/system, unit, joint treatment strategy, comparator, outcomes, contrast, scale, time origin and horizon; reject an unpinned causal question.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.02 — Resolve canonical intervention members

Resolve each intervention instance from its canonical owner by immutable identifier and version; do not infer membership from names, proximity or shared labels.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.03 — Construct a version-pinned strategy identity

Construct a transient identity from member multiset, versions, targets, protocols, temporal relation, policy and provenance; keep it separate from canonical registries.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.04 — Preserve member multiplicity

Compare member identifiers while preserving repeated administrations, distinct episodes, retries and repeated exposures; never deduplicate by intervention type.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.05 — Classify jointness semantics

Classify the declared relationship as simultaneous, overlapping, sequential, recurrent, adaptive, conditional, nested, bundled, mixed or unknown using source records.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.06 — Pin the comparator strategy

Resolve the complete comparator strategy and explicit omissions; keep unavailable or unspecified comparator members as unknown rather than absent.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.07 — Validate common target and unit scope

Check whether members target the same unit, nested units, separate populations, shared resources or connected systems; preserve the unit-of-analysis contract.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.08 — Align time origins and horizons

Bind event, decision, observation and processing clocks; check time origin, sampling grid, lag and horizon compatibility without fabricating precision.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.09 — Preserve sequence and partial order

Consume precedence and concurrency constraints as a partial order; preserve incomparable events and unresolved ordering.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.10 — Audit order-sensitive strategy identity

Check whether alternative orders are separately versioned strategies and retain noncommutativity/state dependence evidence from AL-214 without recomputation.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.11 — Bind adaptive decision rules

Pin adaptive policy version, decision points, eligibility rules, history inputs and action mapping; distinguish dynamic regimes from static bundles.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.12 — Preserve treatment history at each decision point

At each decision point, bind only information available then; flag retrospective reconstruction, late-arriving observations and future-data leakage.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.13 — Separate assignment from joint exposure

Trace assignment, offer, dispatch, delivery, execution, exposure, uptake and adherence as separate member/bundle states using AL-382 receipts.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.14 — Audit member-level fidelity continuity

Verify that member-level fidelity receipts retain exact protocol, target, time, dose, content and source version; defer fidelity verdicts to AL-382.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.15 — Audit bundle-level fidelity continuity

Check that the bundle's exact member set, timing, synchronization and target coverage match member receipts; never infer bundle fidelity from isolated member fidelity.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.16 — Preserve cumulative exposure semantics

Verify the declared cumulative-exposure functional, units, window, weighting/decay, missingness and source lineage; do not calculate it or assume linearity.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.17 — Preserve carryover and washout semantics

Bind persistence, carryover, residual effects and washout assumptions to the strategy version and outcome horizon; distinguish assumed from measured washout.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.18 — Detect shared and competing pathways

Link shared, competing, mediated, moderated and feedback pathways only from canonical owner records; preserve their epistemic status and unresolved alternatives.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.19 — Preserve pairwise and higher-order owner outputs

Bind AL-211 pairwise/higher-order interaction candidates, validation receipts, model class, search coverage and version to the exact member set.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.20 — Check scale-specific interaction meaning

Preserve the exact interaction scale and contrast; prevent additive, multiplicative, risk, rate, information and mechanistic meanings from being substituted.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.21 — Audit bundle decomposition assumptions

Check whether owners justified additivity or decomposition for this estimand and model class; absence of a detected interaction is not an additivity proof.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.22 — Preserve time-varying confounding dependencies

Bind time-indexed covariates that influence later treatment decisions and outcomes; route treatment-confounder feedback and identification questions to AL-327.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.23 — Audit post-treatment variable roles

Check owner-assigned roles of mediators, treatment-induced confounders, colliders and decision covariates at each time; do not reclassify or adjust them.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.24 — Preserve interference and spillover exposure mapping

Verify the unit/network/cluster exposure mapping and other-unit treatment histories; do not silently assume SUTVA or no interference.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.25 — Audit positivity and strategy support

Consume positivity/support results for the exact joint strategy and relevant histories; member-wise marginal support does not establish joint support.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.26 — Preserve consistency and treatment-version assumptions

Check treatment consistency and version compatibility for each member and the complete bundle; keep materially distinct protocols separate.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.27 — Audit missing-member and contamination states

Preserve not-assigned, not-offered, unavailable, not-delivered, not-executed, not-received, comparator contamination and unknown as distinct states.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.28 — Audit concurrent external interventions

Bind concurrent policies, maintenance, environmental changes and external treatments that overlap the strategy window; do not absorb them into the bundle.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.29 — Preserve competing-event and truncation semantics

Retain competing events, shutdown, failure, censoring and truncation that prevent later members or outcomes; do not recode them as ordinary non-adherence.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.30 — Audit outcome vector and multiplicity

Bind every outcome separately to variable, unit, instrument, measurement version, time, horizon and analysis plan; retain component-level results for composites.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.31 — Preserve joint estimand identity

Compare estimand types and exact target strategy; prevent total, joint, direct, indirect, controlled, dynamic-regime, per-protocol and assignment effects from being conflated.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.32 — Audit scale, contrast and reference strategy

Verify comparator, contrast, marginal/conditional target, effect scale and population; equal numeric estimates do not establish equal estimands.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.33 — Audit cross-owner evidence dependency

Trace each claim to its owner sources and classify shared, reused, derived and independent evidence; prevent repeated projections of one dataset from multiplying support.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.34 — Check temporal and version freshness

Check compatibility and freshness of strategy, mechanism, mapping, execution, outcome and estimand snapshots at the requested historical cutoff.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.35 — Bound downstream joint-effect claims

Compare downstream claim wording and structured fields with exact strategy identity, exposure history, identification status, scale and unresolved assumptions; emit only a bounded claim ceiling.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

### AL383.36 — Emit deterministic joint-strategy continuity receipt

Serialize a deterministic read-only receipt containing identity, member histories, order, temporal semantics, owner refs, estimand continuity, uncertainty and non-mutation proof.

**Output contract:** emit exact source references, identity/version checks, scope, evidence status, uncertainty and unresolved owner dependencies. This procedure is read-only and must not calculate an interaction or causal effect.

## 9. Invariants INV383-01–INV383-44

1. **INV383-01** — Every joint-strategy claim is bound to an exact causal question and estimand.
2. **INV383-02** — Strategy identity includes immutable member IDs and versions.
3. **INV383-03** — Member multiplicity is preserved; repeated instances are not silently deduplicated.
4. **INV383-04** — A set of intervention labels is not a complete joint strategy.
5. **INV383-05** — Simultaneous, overlapping, sequential, recurrent and adaptive strategies remain distinct.
6. **INV383-06** — Comparator strategy identity is explicit and versioned.
7. **INV383-07** — Unspecified comparator members are not assumed absent.
8. **INV383-08** — Target units and system boundaries are explicit for every member.
9. **INV383-09** — Event time, decision time, observation time and processing time remain distinct.
10. **INV383-10** — Partial order is preserved; unresolved ordering is not arbitrarily linearized.
11. **INV383-11** — Alternative intervention orders are distinct when operations are noncommutative or state-dependent.
12. **INV383-12** — Dynamic treatment regimes retain their decision rules and histories.
13. **INV383-13** — Treatment history at each decision point is pinned to information then available.
14. **INV383-14** — Assignment is not delivery, execution, exposure, uptake or adherence.
15. **INV383-15** — Member-level fidelity does not imply bundle-level fidelity.
16. **INV383-16** — AL-382 remains canonical for member-level realized-exposure fidelity.
17. **INV383-17** — Cumulative exposure requires a declared unit, window and accumulation rule.
18. **INV383-18** — Carryover and washout assumptions are explicit and horizon-bound.
19. **INV383-19** — Mechanism interaction outputs remain owned by AL-135/211/212 and are consumed, not recomputed.
20. **INV383-20** — Pairwise absence does not prove higher-order independence.
21. **INV383-21** — Interaction is interpreted only on its declared scale.
22. **INV383-22** — Additivity is never inferred from missing interaction evidence.
23. **INV383-23** — Joint effect is not presumed equal to the sum of member-specific effects.
24. **INV383-24** — Time-varying confounding and treatment-confounder feedback remain explicit.
25. **INV383-25** — Post-treatment variables are not automatically treated as baseline covariates.
26. **INV383-26** — Interference assumptions and exposure mappings are explicit.
27. **INV383-27** — Marginal positivity for individual members does not establish joint-strategy positivity.
28. **INV383-28** — Treatment consistency is checked at member and bundle levels.
29. **INV383-29** — Distinct treatment versions remain distinct absent an equivalence warrant.
30. **INV383-30** — Missing, unavailable, failed and unobserved member states are not conflated.
31. **INV383-31** — External co-interventions and concurrent policy changes remain visible.
32. **INV383-32** — Competing events and truncation are not recoded as ordinary non-adherence.
33. **INV383-33** — Each outcome retains its own identity, measurement and horizon.
34. **INV383-34** — Composite outcomes do not erase component-level results.
35. **INV383-35** — Assignment, per-protocol, received-treatment and dynamic-regime estimands remain distinct.
36. **INV383-36** — Effect scale and target population remain attached to every effect claim.
37. **INV383-37** — Shared source evidence is not counted as independent replication.
38. **INV383-38** — Owner projections do not upgrade source evidence status.
39. **INV383-39** — Historical strategy and outcome versions remain reconstructible.
40. **INV383-40** — Downstream claim strength cannot exceed joint strategy identification and evidence.
41. **INV383-41** — Unknown or incomplete histories remain UNKNOWN_OR_INCOMPLETE.
42. **INV383-42** — Read-only audit does not select, authorize or execute interventions.
43. **INV383-43** — Identical pinned inputs, owner receipts and rules yield deterministic output.
44. **INV383-44** — Every verdict exposes its scope, assumptions, dependencies and unresolved gaps.

## 10. Ten transient read-only projections

1. **JointStrategyIdentityProjection** — exact joint strategy identity, member multiset, versions and provenance.
2. **MemberInterventionVersionProjection** — member-level target, protocol, treatment version, operation and immutable reference.
3. **ComparatorStrategyProjection** — exact comparator strategy, explicit omissions and unknown member states.
4. **TemporalRelationAndDecisionHistoryProjection** — partial order, overlap, decision points, dynamic rules and time-indexed history.
5. **MemberAndBundleExposureProjection** — assignment/offer/delivery/execution/exposure/adherence receipts and bundle correspondence.
6. **CumulativeExposureAndCarryoverProjection** — declared cumulative functional, units, history window, carryover, decay and washout assumptions.
7. **InteractionAndMechanismOwnerProjection** — AL-211 interaction and AL-135/212 mechanism/feedback outputs with source epistemic status.
8. **TimeVaryingConfoundingAndInterferenceProjection** — time-varying confounding, post-treatment roles, interference, spillovers and joint support.
9. **JointEstimandAndOutcomeProjection** — estimand, population, comparator, outcomes, horizon, effect scale, contrast and identification status.
10. **CrossOwnerContinuityReceiptProjection** — cross-owner identity continuity, source dependence, versions, uncertainty, claim ceiling and non-mutation proof.

Projections are transient audit views. They do not become canonical registries, histories, estimators or model stores.

## 11. Verdict classes

JOINT_STRATEGY_IDENTITY_PRESERVED; JOINT_STRATEGY_IDENTITY_INCOMPLETE; MEMBER_VERSION_MISMATCH; MEMBER_MULTIPLICITY_LOSS; TEMPORAL_RELATION_MISMATCH; ORDERING_UNRESOLVED; ADAPTIVE_REGIME_IDENTITY_INCOMPLETE; COMPARATOR_STRATEGY_MISMATCH; MEMBER_EXPOSURE_LINEAGE_INCOMPLETE; BUNDLE_FIDELITY_NOT_ESTABLISHED; CUMULATIVE_EXPOSURE_SEMANTICS_UNRESOLVED; CARRYOVER_OR_WASHOUT_UNRESOLVED; INTERACTION_OWNER_EVIDENCE_UNRESOLVED; INTERACTION_SCALE_MISMATCH; JOINT_ESTIMAND_MISMATCH; JOINT_IDENTIFICATION_NOT_ESTABLISHED; TIME_VARYING_CONFOUNDING_UNRESOLVED; INTERFERENCE_OR_POSITIVITY_UNRESOLVED; OUTCOME_CONTRACT_MISMATCH; CLAIM_SCOPE_OVERREACH; CONTINUITY_SUPPORTED_WITHIN_PINNED_SCOPE; UNKNOWN_OR_INCOMPLETE.

Verdicts are not scores, causal estimates, permissions or intervention recommendations. Conflicting owner records remain visible.

## 12. Failure and escalation conditions

Return a bounded finding when strategy membership cannot be reconstructed; member IDs/versions conflict; repeated instances are collapsed; comparator is underspecified; temporal relation is missing or inconsistent; adaptive rule or decision-time history is stale; execution/exposure receipts do not bind to the same bundle; member-level fidelity is promoted to bundle-level fidelity; cumulative exposure definition changes across owners; interaction scale/model class is lost; higher-order status is inferred from pairwise evidence; joint positivity or consistency is not established; interference mapping is absent; time-varying confounding is hidden; mediator/collider roles change; competing events truncate strategy history; outcomes or horizons differ; joint effect is substituted with a member effect; assignment effect is described as received-treatment effect; model simulation is presented as observed execution; downstream claim exceeds identification status.

Missing information yields UNKNOWN/INCOMPLETE, not a negative fact. Route the issue to the canonical owner; do not repair its source record.

## 13. Research interpretation limits

Research 82 supports explicit treatment histories, joint estimands, scale-specific interaction and time-varying causal assumptions. It does not imply that all intervention bundles have identifiable joint effects, that pairwise models are always adequate, or that a single universal cumulative-exposure formula exists.

Evidence from epidemiology and behavioral intervention studies is used for formal distinctions—joint strategy, repeated treatment, assignment versus adherence, time-varying confounding and interference—not as an assertion that IThink's engineering/robotic interventions share the same measurement instruments or assumptions.

## 14. Deliverables and maturity

- 36 algorithms AL383.01–AL383.36.
- 44 invariants INV383-01–INV383-44.
- 10 transient read-only projections.
- Research dossier 82.
- EXP-296 with 84 scenarios T296-001–T296-084.
- README and source index entries.

**Status:** architecture specification WRITTEN; Research 82 WRITTEN; EXP-296 documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

L1 means a reviewable specification. It does not mean IThink can identify every joint causal effect, compute treatment interactions, or control/execute intervention strategies.
