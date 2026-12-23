# AL-AR04-362 — Post-Recovery Forecast Validity & Hypothesis Reactivation Audit

**ID:** AL-AR04-362  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-361  
**Research:** 61  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-362 defines a read-only cross-owner assurance audit for forecasts and prediction-dependent hypotheses that existed before a runtime interruption and must be reconciled after recovery.

The central question:

**Which historical forecasts remain evaluable under their original contracts, which outcomes are still pending or censored, which forecasts have become inapplicable, and which may legitimately inform a new post-recovery operation without being confused with a newly issued forecast?**

AL-362 establishes two independent verdict dimensions:

1. **Historical evaluation eligibility:** can the original immutable forecast still be evaluated against valid outcome evidence under the exact target, issue-time assumptions, horizon, observation model and scoring protocol fixed before the outcome?
2. **Prospective reuse eligibility:** may the historical forecast still inform a new operation after recovery, given current model/context/source revisions, current horizon, applicability and consumer policy?

These dimensions must never be collapsed. A forecast may be historically evaluable but no longer reusable; it may be reusable as a still-valid expectation while its outcome remains pending; or it may be neither.

Scope:
- immutable pre-recovery forecasts and issue-time knowledge cuts;
- target, event, entity, horizon, time resolution and assumptions;
- historical model revision vs current recovered World Model;
- AL-361 observation bridge and outcome evidence;
- observation quality, measurement uncertainty and calibration;
- late, censored, expired, partially observed and unavailable outcomes;
- forecast-observation matching and evaluation protocol;
- discrepancy classification and competing explanations;
- statistical regime-change vs causal mechanism-change evidence;
- forecast-dependent hypotheses, claims, intentions and goals;
- historical evaluation and prospective reuse eligibility;
- forecast lifecycle transition evidence and new forecast identity.

AL-362 does not generate forecasts, compute scores, run change-point detection, diagnose faults, update beliefs, revise the World Model, modify hypotheses, reissue forecasts or authorize actions.

## 2. Existing architecture and non-duplication

Repository inspection reviewed AL-095, AL-107, AL-113, AL-130/131, AL-145, AL-146, AL-176, AL-217, AL-237, AL-272-37, AL-330, AL-357/358/359 and AL-360/361.

| Existing owner | Canonical responsibility | AL-362 boundary |
|---|---|---|
| AL-095 | Prediction-error decomposition, surprise, novelty and model-revision governance | Consumes typed discrepancy evidence; does not recalculate it |
| AL-107 / AL-146 | Uncertainty and calibration | Consumes uncertainty/calibration evidence |
| AL-113 | Canonical World Model | Pins historical and current model revisions; does not update either |
| AL-130 / AL-131 | Discrepancy diagnosis and hypothesis lifecycle | Routes discrepancy and hypothesis impact; does not adjudicate or mutate hypotheses |
| AL-145 | Causal fault diagnosis and governed repair | Consumes fault/causal diagnosis evidence |
| AL-176 | Statistical online change-point detection and run-length posterior | Consumes statistical regime evidence; does not detect change |
| AL-217 | Causal mechanism change and reversible adaptation | Consumes causal mechanism evidence; does not infer causation from a forecast mismatch |
| AL-237 | Contradiction and systemic anomaly analysis | Routes contradiction/impact evidence |
| AL-272-37 | Forecast lifecycle, matching, prediction error, calibration and alternative explanations | Consumes canonical forecast and evaluation records; does not replace forecast engine |
| AL-330 | Governed knowledge/model revision and reversible adaptation | Routes model/hypothesis change impact |
| AL-357/358/359 | Intention continuity, goal portfolio and goal-to-execution traceability | Identifies dependent intentions/goals; does not alter them |
| AL-360 | Post-recovery cognitive state reconstitution | Supplies recovery and restored-state boundary |
| AL-361 | Source/observation epoch bridging and fresh-evidence reconciliation | Supplies source continuity, cursor, time and measurement chain evidence |

**No second forecast engine, prediction-error calculator, change-point detector, causal diagnosis engine, hypothesis manager, World Model or intention scheduler is authorized.**

## 3. Архитектурный пробел

AL-361 can establish whether a post-recovery observation is correctly connected to source identity, source epoch, cursor frontier, time and sensor configuration. It does not determine whether an old forecast is still applicable to the recovered cognitive context.

Existing AL-272-37 and AL-095 govern forecast and discrepancy lifecycles, but the recovery boundary creates a distinct cross-owner assurance problem:
- a forecast may have been issued from an older World Model revision;
- its horizon may have elapsed during downtime;
- its outcome may have occurred during downtime but arrived late;
- its observation source may have changed calibration or epoch;
- a context or intervention may have changed while the runtime was unavailable;
- the forecast may still be historically scoreable but unsafe to reuse;
- a new forecast may be needed, but must not overwrite the old one;
- hypotheses, intentions and goals may depend on the old forecast and require owner review.

AL-362 audits this bridge. It does not decide the substantive truth of a forecast or change the canonical lifecycle.

## 4. Research basis and engineering interpretation

Research 61 transfers five evidence-backed distinctions:
1. Predictive-processing and prediction-error constructs have competing interpretations; the same mismatch-like signal does not uniquely identify one computation.
2. Empirical support for predictive coding is not uniform; alternative models and null results must remain testable.
3. Proper scoring rules provide principled evaluation of probabilistic forecasts only under a pinned outcome/evaluation contract.
4. Observation error can alter forecast verification and mask apparent performance changes.
5. Forecast scores do not establish causal mechanism truth or prove that a biological theory is complete.

IThink therefore preserves the original forecast, target, horizon, conditions, model revision, observation model, scoring rule and issue-time knowledge cut. The recovered system may evaluate historical forecasts using valid late evidence, but any new post-recovery forecast receives a new immutable identity.

## 5. Термины

- **Forecast:** immutable, time-stamped prediction object with target, conditions, horizon, uncertainty and evaluation contract.
- **Issue-Time Knowledge Cut:** exact set of evidence, model and context versions available when the forecast was issued.
- **Historical Evaluation Eligibility:** whether outcome evidence can evaluate the original forecast under its original contract.
- **Prospective Reuse Eligibility:** whether a forecast can inform a new operation in the current recovered context.
- **Outcome Evidence:** source-qualified observation or event record matched to forecast target and horizon.
- **Censoring:** outcome is not observed within the available observation process, so truth cannot be determined from current evidence.
- **Expired-Unobserved:** forecast evaluation interval elapsed without adequate outcome evidence; not equivalent to falsified.
- **Late Outcome:** valid outcome whose delivery/ingestion occurred after its event-time position or a declared progress boundary.
- **Observation Model:** mapping from latent target state to measured observation, including measurement error, calibration and missingness.
- **Forecast Score:** result of applying a pinned scoring rule to a forecast and its valid outcome evidence.
- **Revalidation:** assessment of historical forecast applicability or evaluation eligibility without changing the forecast.
- **Reissuance:** creation of a new forecast ID/version and issue-time record.
- **Forecast-Dependent Hypothesis:** claim whose support, probability or test plan references a forecast or its outcome.
- **Forecast-Dependent Intention:** goal/plan whose rationale or expected consequence depends on a forecast.

## 6. Input contract

Every AL-362 case pins:
1. AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epoch and restored World Model revision.
2. AL-361 observation bridge receipt for all forecast outcome sources.
3. Immutable forecast IDs/versions, hashes, issue times and lifecycle receipts.
4. Issue-time World Model, causal-model, prediction-method and parameter versions.
5. Issue-time knowledge cut and source/evidence references.
6. Target entity/variable/event, outcome semantics, units, ontology and polarity.
7. Forecast horizon, valid-time interval, resolution, deadline and temporal clock domain.
8. Assumptions, context, operating mode, interventions and applicability domain.
9. Outcome evidence, event time, arrival time, observation quality and source lineage.
10. Measurement model, calibration version, missingness and uncertainty.
11. Scoring rule/version, reference baseline, evaluation population and protocol.
12. AL-095/272-37 discrepancy records and AL-107/146 uncertainty/calibration evidence.
13. AL-176 statistical change-point evidence and AL-217/145 causal mechanism/diagnostic evidence.
14. Hypothesis and knowledge-claim dependencies from AL-130/131/237/330.
15. Intention/goal dependencies from AL-357/358/359.
16. Before/after hashes for all canonical records.
17. Exact consumer operation and current context in which prospective reuse is considered.

Missing inputs remain UNKNOWN. AL-362 must not infer the original issue-time context from the current state.

## 7. Formal model

Let:
- (F_v) — immutable forecast version;
- (K_{t_0}) — issue-time knowledge cut;
- (M_{t_0}) — World Model and method versions at issue time;
- (C_{t_0}) — forecast conditions and applicability domain;
- (H) — target, horizon, resolution and valid-time interval;
- (O) — outcome evidence and observation model;
- (B) — AL-361 observation bridge;
- (S) — pinned scoring/evaluation contract;
- (M_{now}, C_{now}) — current recovered model and context;
- (D) — dependent hypotheses, intentions and goals;
- (K_c) — declared consumer operation.

Two separate predicates are required.

**Historical evaluation eligibility:**

[
HE(F_v) = Immutable(F_v) land TargetMatch(F_v,O) land
HorizonMatch(F_v,O) land SourceQualified(O,B) land
ObservationModelKnown(O) land ScoringContractPinned(S)
]

If required evidence is absent, (HE) is UNKNOWN or NOT_ELIGIBLE; absence is never converted into a forecast failure.

**Prospective reuse eligibility:**

[
PR(F_v,K_c) = ForecastStillApplicable(F_v,C_{now}) land
ModelCompatibility(M_{t_0},M_{now}) land
SourceFreshness(B,K_c) land HorizonStillRelevant(F_v) land
ConsumerPolicySatisfied(K_c)
]

This is an audit predicate, not an action authorization. A consumer must still satisfy its own planning, safety and approval contracts.

The predicates are independent:
- (HE=TRUE, PR=FALSE): historical forecast can be evaluated but must not be reused.
- (HE=FALSE, PR=TRUE): forecast may remain a useful expectation but its historical outcome is not currently scoreable.
- (HE=TRUE, PR=TRUE): historical forecast is evaluable and may remain relevant to the declared consumer.
- (HE=UNKNOWN) or (PR=UNKNOWN): unresolved evidence remains explicit.

## 8. Outcome and forecast lifecycle semantics

### 8.1. Outcome evidence states

- OBSERVED_MATCHED
- PARTIALLY_OBSERVED
- LATE_EVIDENCE_PENDING
- CENSORED
- EXPIRED_UNOBSERVED
- SOURCE_UNAVAILABLE
- OBSERVATION_QUALITY_INSUFFICIENT
- TARGET_MATCH_AMBIGUOUS
- OUTCOME_CONTRADICTED
- UNKNOWN

These states are not interchangeable. In particular, EXPIRED_UNOBSERVED and CENSORED do not imply FALSE.

### 8.2. Historical evaluation states

- EVALUABLE
- EVALUABLE_WITH_UNCERTAINTY
- PENDING_OUTCOME
- PENDING_LATE_EVIDENCE
- CENSORED
- EXPIRED_UNOBSERVED
- INELIGIBLE_TARGET_OR_HORIZON
- INELIGIBLE_OBSERVATION_QUALITY
- INELIGIBLE_SCORING_CONTRACT
- UNKNOWN

### 8.3. Prospective reuse states

- REUSE_ELIGIBLE_FOR_DECLARED_SCOPE
- REUSE_ELIGIBLE_WITH_RESTRICTIONS
- REVALIDATION_REQUIRED
- REISSUE_REQUIRED
- REUSE_BLOCKED_CONTEXT_CHANGED
- REUSE_BLOCKED_MODEL_INCOMPATIBLE
- REUSE_BLOCKED_SOURCE_UNCERTAIN
- REUSE_BLOCKED_HORIZON_EXPIRED
- UNKNOWN

A lifecycle label from a canonical forecast owner is preserved. AL-362 reports audit findings; it does not set the lifecycle state.

## 9. Алгоритмы AL362.01–AL362.36

### AL362.01 — Pin recovery and forecast boundary

Bind AL-360 recovery receipt, AL-361 observation bridge, Cognitive Identity, Runtime Epoch, restored World Model revision and exact consumer scope.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.02 — Inventory outstanding forecasts

Enumerate forecasts issued before interruption that were active, pending, partially observed, awaiting outcome, or recently expired at recovery.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.03 — Resolve immutable forecast identity

Pin forecast ID/version, issue time, producer, model/method/parameter versions, content hash and original evaluation contract.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.04 — Reconstruct forecast-time knowledge cut

Bind only evidence, beliefs, context and model revisions available at forecast issue time; detect later evidence accidentally backdated into the forecast.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.05 — Resolve target and outcome semantics

Check target entity/variable/event, outcome definition, units, ontology version, polarity, absence semantics and exact observable outcome criterion.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.06 — Reconcile temporal horizon and resolution

Check issue time, forecast horizon, valid-time interval, temporal resolution, event-time domain, deadline and censoring boundary.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.07 — Verify forecast assumptions and conditions

Pin initial conditions, context, interventions, environment, operating mode, dependencies and declared assumptions.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.08 — Verify applicability domain

Determine whether the post-recovery context lies inside the forecast's declared domain without changing the historical forecast scope.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.09 — Bind forecast to canonical model revision

Verify exact World Model and causal-model revisions used to issue forecast; distinguish historical model lineage from current model.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.10 — Reconcile source and observation bridge

Consume AL-361 per-source continuity, cursor, clock, calibration and observation-quality findings for the forecast's outcome sources.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.11 — Resolve outcome evidence availability

Classify outcome as observed, partially observed, late, censored, unobserved, unavailable, contradicted or unknown using source contracts.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.12 — Distinguish elapsed horizon from falsification

If the valid interval elapsed without adequate outcome evidence, classify expired/unobserved or censored; never mark false solely from timeout.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.13 — Detect late outcome evidence

Check whether a late-arriving observation belongs to the original forecast horizon and whether the source/consumer correction policy permits evaluation revision.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.14 — Detect outcome matching ambiguity

Check entity identity, event identity, temporal alignment, units, resolution, modality and competing matching candidates; preserve ambiguity.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.15 — Audit observation-quality changes

Check measurement error, calibration, sensor epoch, missingness, sampling and quality-model changes before scoring.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.16 — Separate latent target from measured outcome

Verify whether the forecast concerns a latent state or a measured proxy; preserve observation model and uncertainty rather than equating proxy with truth.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.17 — Verify scoring-rule contract

Pin proper scoring rule, score direction, reference baseline, event definition, distribution family, version and evaluation population.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.18 — Verify forecast immutability during evaluation

Compare original forecast hash and issue-time evidence to evaluation input; reject post-outcome edits, horizon changes or probability rewrites.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.19 — Decompose forecast discrepancy

Route typed magnitude, feature, existence, timing, order, context, transition, causal, confidence and applicability errors to AL-095/272-37 without recalculating their canonical outputs.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.20 — Separate forecast failure from mechanism failure

Check whether the mismatch can be explained by measurement, source continuity, context, intervention, omitted variable, model parameter, model structure or matching uncertainty.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.21 — Compare competing explanatory hypotheses

Verify that alternative explanations and null hypotheses remain visible, carry provenance and are not collapsed to a single cause by one mismatch.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.22 — Reconcile statistical regime-change evidence

Consume AL-176 change-point/run-length evidence with sampling, missingness and false-alarm assumptions; do not infer causal origin.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.23 — Reconcile causal mechanism-change evidence

Consume AL-217 mechanism-change hypotheses and AL-145 diagnostic evidence; distinguish distribution change from identified causal change.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.24 — Check uncertainty and calibration continuity

Compare predictive uncertainty, observation uncertainty, calibration and coverage across the relevant horizon/context; do not conflate epistemic and aleatoric uncertainty.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.25 — Audit forecast score comparability

Check whether scores can be compared across forecast methods, horizons, targets, populations, observation qualities and regimes; stratify or refuse invalid aggregation.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.26 — Check hypothesis dependency impact

Identify hypotheses and claims that relied on the forecast; route impact to AL-131/237/330 while preserving the original forecast and evidence.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.27 — Check intention and goal dependency impact

Identify active intentions/goals whose justification depended on the forecast; route review to AL-357/358/359 without suspending or rewriting them.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.28 — Determine historical evaluation eligibility

Return whether the original forecast can be evaluated against the pinned outcome using its original evaluation contract, independent of present-day reuse.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.29 — Determine prospective reuse eligibility

Return whether the forecast may inform a new post-recovery operation under current context, model, source, horizon and policy constraints.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.30 — Separate revalidation from reissuance

Require a new forecast identity and issue-time record for any post-recovery forecast; never mutate or relabel the old forecast as newly issued.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.31 — Audit forecast lifecycle transition evidence

Check canonical owner receipts for active, suspended, expired, censored, invalidated, superseded, evaluated or reissued status transitions.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.32 — Build transient forecast-continuity graph

Connect recovery receipt, forecasts, issue-time knowledge cuts, model/context versions, observation bridge, outcome evidence, scores, hypotheses and dependent intentions.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.33 — Compare independent evidence and contradictions

Cross-check forecast journal, model revision, source observation, event/belief revision and scoring receipts; preserve unresolved conflicts.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.34 — Determine bounded forecast continuity verdict

Return HISTORICALLY_EVALUABLE, HISTORICALLY_UNEVALUABLE, OUTCOME_PENDING, CENSORED, EXPIRED_UNOBSERVED, LATE_EVIDENCE_PENDING, INVALIDATED_BY_CONDITION, REUSE_BLOCKED, REISSUE_REQUIRED or UNKNOWN with evidence.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.35 — Verify audit non-mutation

Compare canonical forecast, model, hypothesis, intention and score hashes; confirm no forecast, belief, model, hypothesis, goal or action was changed.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

### AL362.36 — Issue forecast continuity assurance receipt

Publish separate historical-evaluation and prospective-reuse verdicts, exact contracts, outcome evidence, blockers, uncertainty and canonical owner routes.

**Выход:** read-only finding pinned to forecast ID/version, issue-time knowledge cut, target/horizon, model/context revision, observation evidence, consumer scope and canonical owner route.

## 10. Инварианты INV362-01–INV362-44

- **INV362-01:** AL-362 is a read-only cross-owner post-recovery forecast assurance audit, not a forecast generator or prediction-error engine.
- **INV362-02:** AL-362 consumes AL-360 recovery evidence and AL-361 observation bridge evidence.
- **INV362-03:** Every forecast is identified by immutable ID and version.
- **INV362-04:** Forecast issue-time knowledge cut is distinct from the current/recovered knowledge state.
- **INV362-05:** Later evidence cannot be inserted into the historical forecast's issue-time assumptions.
- **INV362-06:** Forecast target, outcome definition, entity, units, ontology and polarity remain pinned.
- **INV362-07:** Forecast issue time, horizon, valid-time interval, resolution and deadline remain pinned.
- **INV362-08:** Forecast assumptions, context, interventions and applicability domain remain explicit.
- **INV362-09:** Historical model lineage and current World Model revision are separate references.
- **INV362-10:** A changed current model does not retroactively rewrite the model used by a historical forecast.
- **INV362-11:** Observation event time and recovery/arrival time are distinct.
- **INV362-12:** Outcome evaluation uses event time and original horizon, not merely post-recovery arrival time.
- **INV362-13:** An elapsed horizon without adequate outcome evidence is not automatically a false forecast.
- **INV362-14:** Expired-unobserved, censored, unavailable and contradicted outcomes are distinct states.
- **INV362-15:** Late outcome evidence is linked to the original forecast horizon without rewriting the forecast.
- **INV362-16:** Ambiguous entity/event/time matching remains unresolved until owner evidence resolves it.
- **INV362-17:** Source identity, epoch, cursor, clock and calibration evidence are inherited from AL-361.
- **INV362-18:** Observation quality is assessed before forecast scoring.
- **INV362-19:** Latent target and measured proxy are not treated as identical without a declared observation model.
- **INV362-20:** Scoring rule, version, direction, baseline and evaluation population are pinned before outcome observation.
- **INV362-21:** Post-outcome edits to forecast probabilities, horizon or target invalidate the evaluation record.
- **INV362-22:** Prediction error, surprise, novelty and reward prediction error remain distinct constructs.
- **INV362-23:** A forecast mismatch is not by itself proof of a false World Model or failed causal mechanism.
- **INV362-24:** Alternative and null explanations remain visible with provenance.
- **INV362-25:** Statistical change-point evidence does not alone identify causal mechanism change.
- **INV362-26:** Causal mechanism change requires AL-217/AL-145 owner evidence and applicable identification assumptions.
- **INV362-27:** Predictive and observation uncertainty remain separately represented.
- **INV362-28:** Calibration, sharpness, discrimination and coverage are not collapsed into an unexplained scalar.
- **INV362-29:** Scores from different horizons, targets, populations or observation qualities are not aggregated without comparability evidence.
- **INV362-30:** Forecast-dependent knowledge claims route to AL-131/237/330; AL-362 does not revise them.
- **INV362-31:** Forecast-dependent intentions and goals route to AL-357/358/359; AL-362 does not alter them.
- **INV362-32:** Historical evaluation eligibility and prospective reuse eligibility are independent verdict dimensions.
- **INV362-33:** A historically evaluable forecast may be unsafe or inapplicable for prospective reuse.
- **INV362-34:** A prospectively reusable forecast still requires current owner/policy authorization for its consumer operation.
- **INV362-35:** Revalidation does not issue a new forecast.
- **INV362-36:** Every reissued forecast receives a new identity, issue time, model/context version and evaluation contract.
- **INV362-37:** Forecast lifecycle transitions are accepted only from canonical owner receipts.
- **INV362-38:** Conflicting source, model and forecast evidence is preserved, not resolved by recency alone.
- **INV362-39:** Unknown outcome or context evidence remains UNKNOWN rather than being imputed as success or failure.
- **INV362-40:** AL-362 does not generate forecasts, compute scores, run change-point detection or diagnose causal faults.
- **INV362-41:** AL-362 does not modify forecast records, hypotheses, beliefs, World Model, memory, intentions, goals or actions.
- **INV362-42:** Before/after canonical hashes establish audit non-mutation.
- **INV362-43:** Identical pinned evidence and owner contracts yield deterministic assurance findings.
- **INV362-44:** Verdicts are bounded to exact forecast versions, target/horizon, model/context revisions and consumer scope.
- **INV362-45:** Forecast assurance does not prove that the underlying predictive-processing theory is a complete biological account.

## 11. Десять временных read-only projections

### 1. RecoveryForecastBoundaryProjection

recovery receipt, Cognitive Identity, Runtime Epoch and exact restored World Model revision. Временная read-only projection; не canonical store.

### 2. OutstandingForecastInventoryProjection

pre-recovery forecasts, immutable versions, lifecycle states and pending outcomes. Временная read-only projection; не canonical store.

### 3. ForecastIssueTimeKnowledgeCutProjection

issue-time facts, beliefs, assumptions, source evidence and model lineage. Временная read-only projection; не canonical store.

### 4. TargetHorizonAndApplicabilityProjection

target/outcome semantics, horizon, temporal resolution, conditions and domain. Временная read-only projection; не canonical store.

### 5. ObservationOutcomeQualityProjection

AL-361 source bridge, event-time outcome evidence, calibration and measurement uncertainty. Временная read-only projection; не canonical store.

### 6. ForecastEvaluationContractProjection

pinned scoring rule, baseline, population, evaluation protocol and forecast hash. Временная read-only projection; не canonical store.

### 7. DiscrepancyAndAlternativeHypothesisProjection

typed prediction mismatch, uncertainty and competing measurement/context/model/causal explanations. Временная read-only projection; не canonical store.

### 8. RegimeAndMechanismEvidenceProjection

AL-176 statistical change and AL-217/145 causal diagnosis evidence. Временная read-only projection; не canonical store.

### 9. HistoricalVersusProspectiveEligibilityProjection

separate evaluation eligibility and current reuse eligibility per consumer. Временная read-only projection; не canonical store.

### 10. ForecastContinuityAssuranceReceipt

bounded verdicts, owner routes, unresolved evidence, non-mutation proof and reissue requirements. Временная read-only projection; не canonical store.

## 12. Cross-owner reconciliation matrix

| Boundary | Canonical owner | Required evidence |
|---|---|---|
| Recovery state | AL-360 | recovery receipt, Runtime Epoch, restored model revision |
| Observation source continuity | AL-361 | source epoch, cursor, event time, calibration and source bridge |
| Forecast lifecycle | AL-272-37 | immutable forecast ID/version, target, horizon and lifecycle |
| Prediction error and surprise | AL-095 | typed discrepancy, uncertainty and alternative explanations |
| Uncertainty/calibration | AL-107/146 | predictive vs measurement uncertainty, calibration and coverage |
| World Model | AL-113 | historical and current model revisions |
| Discrepancy/hypothesis | AL-130/131 | diagnostic and hypothesis dependency records |
| Fault diagnosis | AL-145 | source/model fault hypotheses and evidence |
| Statistical regime change | AL-176 | change-point evidence, run-length posterior and detector assumptions |
| Causal mechanism change | AL-217 | mechanism-change hypotheses and identification evidence |
| Contradiction propagation | AL-237 | contradiction and systemic impact graph |
| Knowledge/model revision | AL-330 | change-impact and reversible revision records |
| Intention continuity | AL-357/358/359 | forecast-dependent intentions, goals and execution dependencies |

## 13. Late outcome evidence and historical integrity

A late-arriving observation may still belong to the original forecast's valid-time horizon. The evaluation uses the event-time position and original forecast contract, not the time at which the recovered runtime first received the record.

The audit checks:
- whether AL-361 qualified the source identity, epoch, cursor and clock;
- whether the observation's event time belongs to the original forecast horizon;
- whether the source/consumer contract permits correction after the original watermark or deadline;
- whether the outcome matching is unique and semantically compatible;
- whether a prior score exists and whether it is provisional or final under its own contract;
- whether a new evaluation record must supersede a prior evaluation while retaining the historical score.

The forecast itself is never rewritten. If late evidence changes an evaluation, the canonical owner records a new evaluation revision with explicit supersession lineage. The system must not claim it knew the late observation at forecast issue time.

## 14. Forecast failure, observation failure and world change

A discrepancy may originate in:
- source identity or source epoch discontinuity;
- measurement noise, calibration drift or sensor replacement;
- missing, late, duplicated or misaligned observation;
- target/entity/event matching error;
- changed operating context or violated forecast assumptions;
- intervention or action that changed the predicted process;
- parameter estimation error;
- causal mechanism change;
- structural model error;
- prediction method limitations;
- unknown or interacting causes.

AL-362 checks that the discrepancy owner retained alternatives and evidence. It does not select a root cause. Statistical change-point evidence from AL-176 is not itself causal evidence; AL-217/145 own causal mechanism and fault assessment.

## 15. Scoring and calibration integrity

A probabilistic score is interpretable only if:
- the forecast distribution is immutable and pinned before the outcome;
- the target and event definition are exact;
- the scoring rule and version were selected before observing the outcome;
- the observation model and uncertainty are declared;
- the evaluation population and missingness policy are known;
- comparisons use compatible target, horizon, resolution and observation quality.

Do not collapse:
- calibration and sharpness;
- discrimination and resolution;
- uncertainty of the forecast and uncertainty of the measurement;
- average score and subgroup/regime score;
- predictive success and causal mechanism truth.

When observation quality changes, scores may cease to be directly comparable. Preserve stratified results or report COMPARABILITY_UNKNOWN.

## 16. Hypothesis, intention and goal dependencies

A pre-recovery forecast may support a hypothesis, claim, plan or goal. After recovery:
- identify each dependent object by immutable ID/version;
- identify whether the dependency was supporting evidence, a premise, an expected outcome or a scheduling trigger;
- check whether the forecast is still applicable and whether its outcome was observed;
- route claim and hypothesis impact to AL-130/131/237/330;
- route intention and goal impact to AL-357/358/359;
- preserve all prior reasoning and decision provenance.

AL-362 does not suspend an intention, cancel a goal, alter priority or rewrite a hypothesis. A canonical owner may do so only under its own transition and approval contract.

## 17. Output contract

Read-only Post-Recovery Forecast Continuity Assurance Receipt:
- recovery operation, Cognitive Identity, Runtime Epoch and restored World Model revision;
- immutable forecast IDs/versions and hashes;
- issue-time knowledge cut and historical model/method versions;
- target, outcome semantics, horizon, temporal resolution and conditions;
- source and AL-361 observation bridge evidence;
- outcome state and event-time/arrival-time distinction;
- observation quality, calibration and measurement uncertainty;
- pinned scoring rule and evaluation protocol;
- historical evaluation eligibility and blockers;
- prospective reuse eligibility and consumer scope;
- discrepancy decomposition and alternative explanation references;
- AL-176 regime-change and AL-217/145 causal evidence references;
- affected hypothesis, knowledge claim, intention and goal dependencies;
- lifecycle owner receipts and any reissue requirement;
- canonical owner routes and unresolved questions;
- before/after non-mutation proof;
- explicit `forecast_generation_authorized=false`, `forecast_score_mutation_authorized=false`, `belief_update_authorized=false`, `world_model_update_authorized=false`, `hypothesis_mutation_authorized=false`, `intention_mutation_authorized=false`, `goal_mutation_authorized=false`, `external_action_authorized=false`.

## 18. Acceptance criteria

- Historical evaluation and prospective reuse are separate verdict dimensions.
- Every forecast ID/version and issue-time knowledge cut is immutable and verifiable.
- Forecast target, outcome semantics, horizon, resolution and conditions remain pinned.
- Historical and current World Model revisions are distinct.
- AL-361 source and observation bridge evidence is consumed.
- Late outcome evidence is evaluated by event time and original horizon.
- Expired-unobserved and censored are never treated as false.
- Observation quality and measurement uncertainty are assessed before scoring.
- Scoring rule and evaluation protocol are pinned before outcome observation.
- Post-outcome edits to a forecast are detected.
- Prediction error, surprise, novelty and reward prediction error remain distinct.
- Forecast mismatch does not automatically imply causal mechanism failure.
- Statistical change-point evidence is not misrepresented as causal identification.
- Alternative and null explanations remain visible.
- Forecast-dependent hypotheses, intentions and goals are routed to canonical owners.
- Revalidation is distinct from reissuance; new forecasts receive new IDs.
- Before/after hashes establish non-mutation.
- No forecast generation, scoring, belief update, model revision, hypothesis change, intention change, goal change or action is performed.

## 19. EXP-275 — 84 scenarios

The full scenario set T275-001–T275-084 is in `docs/experiments/275_AL362_POST_RECOVERY_FORECAST_CONTINUITY_VALIDATION_PLAN.md`.

## 20. Maturity and implementation boundary

**L1 — current:** Research 61, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-275 plan.

**L2 — before implementation:**
1. Owner review by AL-095, AL-107/113/130/131/145/146/176/217/237/272-37/330/357/358/359/360/361.
2. Inspect real forecast schema, lifecycle receipts, issue-time snapshot and scoring records.
3. Define historical-evaluation vs prospective-reuse contracts in canonical owner vocabulary.
4. Inspect source-specific late-evidence and correction policies from AL-361.
5. Verify target/horizon/outcome matching and censoring semantics.
6. Map forecast-dependent hypotheses, intentions and goals to canonical dependency registries.
7. Create fixtures for expired-unobserved, censored, late outcome, source calibration change, context change, model revision, ambiguous target, forecast mutation and reissuance.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** immutable forecast provenance, issue-time knowledge cut, temporal eligibility, observation quality, score comparability, alternative explanations, lifecycle separation, dependency routing and non-mutation.

**L4:** production assurance only after owner review and independent validation. No claim is made that the system reproduces biological predictive coding or that one predictive-processing theory is universally established.

## 21. Open questions

1. Which canonical owner persists forecast issue-time knowledge cuts and exact evidence references?
2. Which forecast lifecycle owner exposes explicit CENSORED and EXPIRED_UNOBSERVED states?
3. Which consumers allow late outcome correction after a watermark or evaluation deadline?
4. Which source modalities expose a calibrated observation-error model for latent target verification?
5. How are probabilistic score rules selected and version-pinned before outcomes?
6. Which historical forecast scores are comparable across model revisions and environmental regimes?
7. How do forecast-dependent intentions expose immutable premise references to AL-357/358/359?
8. Which hypothesis registry records support, premise and expected-outcome dependency types?
9. How are forecasts under changed interventions distinguished from forecasts under passive observation?
10. Which model/context changes require a new forecast rather than restricted reuse?

## 22. Итоговый архитектурный контракт

AL-362 отвечает на два разных вопроса:

**«Можем ли мы честно оценить то, что мозг предсказывал до остановки, используя достоверные свидетельства о том, что произошло?»**

и

**«Можем ли мы использовать старый прогноз в нынешней ситуации, не выдавая устаревшие предположения за актуальное знание?»**

Принцип: исторический прогноз должен оставаться неизменным; его оценка зависит от качества и времени исхода; его применимость после восстановления проверяется отдельно; новый прогноз всегда получает новую идентичность.
