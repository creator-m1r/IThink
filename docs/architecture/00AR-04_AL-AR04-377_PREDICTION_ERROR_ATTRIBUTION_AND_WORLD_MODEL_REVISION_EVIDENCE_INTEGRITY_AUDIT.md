# AL-AR04-377 — Prediction Error Attribution & World-Model Revision Evidence Integrity Audit

**ID:** AL-AR04-377  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-376  
**Research:** 76  
**Validation plan:** EXP-290  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-377 is a read-only cross-owner assurance audit of the evidence chain that connects a preregistered prediction to an observed outcome, a prediction discrepancy, an attribution/diagnosis, a proposed world-model change, and independent validation of that change.

The system already has canonical owners for prediction/outcome comparison, residual analysis, drift and anomaly candidates, causal fault diagnosis, epistemic error localization, scientific hypothesis revision and world-model synchronization. AL-377 does not recreate any of those mechanisms. It audits whether their outputs refer to the same event, target, time, context, model version and causal question; whether measurement and execution alternatives were excluded or retained; whether diagnosis is supported rather than merely correlated; and whether a proposed revision is validated on evidence not consumed to invent or fit it.

The architectural problem is not simply detecting surprise. It is preserving the distinction between:
- an outcome that was improbable under a forecast;
- a forecast that was inaccurate under a declared scoring rule;
- a persistent or structured residual pattern;
- a change in the data-generating environment;
- a sensor, timing, execution or specification fault;
- a model misspecification;
- a causal explanation for the discrepancy;
- a candidate model revision;
- a validated improvement on independent evidence.

A surprising observation is a reason to investigate, not an automatic instruction to rewrite the world model.

### Central question

When IThink observes that reality differs from its forecast, can it show:
1. which exact forecast existed before the outcome was known;
2. which exact observation and measurement process supplied the outcome;
3. whether the two records are comparable;
4. which residual pattern was observed and across which contexts/horizons;
5. whether sensor, clock, actuator, input, policy, environment and execution alternatives were examined;
6. which competing causal/model hypotheses were considered;
7. why the selected diagnosis is better supported than alternatives;
8. which exact model components a proposed revision changes;
9. whether the revision was tested on independent, temporally valid and context-relevant evidence;
10. whether it improves the intended prediction without damaging previously supported behavior;
11. what remains unknown, ambiguous or outside the tested scope?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-377 relationship |
|---|---|---|
| AL-AR04-142 | Experiential learning; ForecastRecord/OutcomeRecord; residual, drift, anomaly and model-update candidates | Supplies canonical prediction/outcome and diagnostic artifacts; AL-377 audits their continuity and evidence sufficiency |
| AL-AR04-113 | Unified cognitive state, situation estimation, discrepancy representation, world-model proposal/commit and synchronization | Supplies state/world-model snapshots and revision receipts |
| AL-AR04-131 | Epistemic self-audit, knowledge-error localization and governed belief revision | Supplies claim/error hypotheses and KnowledgeRevision lifecycle receipts |
| AL-AR04-145 | Causal fault diagnosis, contribution analysis and governed repair | Supplies causal diagnostic episodes, competing fault hypotheses and evidence |
| AL-AR04-137 | Scientific discovery, hypothesis generation, experimental testing and theory revision | Supplies scientific hypothesis/experiment/revision receipts where applicable |
| AL-AR04-135 | Multilevel causal reasoning, mechanism interaction and complex-system dynamics | Supplies causal mechanism and interaction analyses |
| AL-AR04-144 | Causal model of internal computation and decision provenance | Supplies internal computation dependency/slice provenance where the discrepancy concerns IThink itself |
| AL-AR04-149/207 | Event identity/order, temporal ontology, temporal reasoning | Supplies canonical event/time semantics |
| AL-AR04-130 | Cognitive trace, provenance and reproducible replay | Supplies trace/provenance references; AL-377 does not replay |
| AL-AR04-054/050/074 | Evidence synthesis, evidence dependence, provenance and persistence | Supplies source dependence and persistence receipts |
| AL-AR04-376 | Blind-spot discovery coverage and residual-ignorance assurance | Supplies bounded search/challenge coverage verdicts when diagnosis completeness is claimed |
| **AL-377** | **Prediction-error attribution and world-model revision evidence integrity audit** | **Audits cross-owner chain identity, diagnostic warrant, revision traceability and independent validation** |

### AL-377 owns

1. A read-only audit contract linking forecast, outcome, residual, discrepancy, diagnostic episode, model revision proposal and validation result.
2. Exact identity and temporal binding across those artifacts.
3. Audit of forecast preregistration and prevention of hindsight contamination.
4. Audit of target, units, coordinate frame, aggregation window, horizon, context and measurement comparability.
5. Audit of measurement uncertainty, censoring, missingness, sensor health, clock synchronization and execution/actuation alternatives.
6. Audit of residual structure and the scope of any persistence/change claim, using owner-issued diagnostics.
7. Audit of competing explanations and evidence distinguishing them.
8. Audit of causal-attribution strength, counterfactual assumptions and confounder limitations.
9. Audit of the mapping from diagnosed discrepancy to exact revised model components and dependent claims.
10. Audit of candidate-vs-committed revision state, authorization, rollback and lineage.
11. Audit of independent validation, holdout separation, baseline comparison, regression and domain scope.
12. A deterministic, dimension-specific verdict that preserves unresolved causes and residual uncertainty.

### AL-377 explicitly does NOT own

- forecast generation, outcome measurement, residual calculation, proper scoring rules or forecast calibration;
- anomaly detection, novelty scoring, drift detection or change-point inference;
- causal discovery, causal graph construction, fault localization or root-cause inference;
- experiment design, intervention execution or counterfactual simulation;
- belief revision, KnowledgeRevision creation, world-model mutation or model fitting;
- revision approval, deployment, rollback execution or autonomous repair;
- a second evidence store, forecast ledger, event store, causal graph, model registry or world model;
- a universal surprise threshold or scalar "world-model correctness" score.

## 3. Architectural gap and boundary

AL-142 already defines ForecastRecord, OutcomeRecord, prediction/outcome pairing, residuals, drift/anomaly candidates, environment-vs-model degradation analysis, candidate model estimation, calibration and counterfactual transfer. It explicitly states that a single residual does not prove a model defect and that sensor, actuator, input, environment, synchronization and metric errors can explain a discrepancy.

AL-145 owns causal fault diagnosis, fault hypotheses, causal contribution, interventions/counterfactual reasoning and governed repair. AL-131 owns epistemic error localization and KnowledgeRevision. AL-113 owns cognitive/world-state representation and ModelRevisionProposal/Commit. AL-137 owns scientific hypothesis testing and theory revision.

The remaining seam is assurance across those owners. A locally valid residual record, diagnosis and revision can still be joined incorrectly: wrong forecast/outcome pair, hindsight-generated forecast, mismatched target or horizon, stale model version, dependent measurement, diagnosis not discriminated from alternatives, revision broader than the evidence, or "validation" that reuses training/challenge observations. AL-377 audits the chain without duplicating any upstream computation or downstream authority.

`RevisionWarranted = ForecastPreOutcome AND PairComparable AND MeasurementQualified AND ResidualScopeValid AND AlternativesAudited AND DiagnosisDiscriminated AND RevisionDeltaBound AND ApprovalReceiptValid AND ValidationIndependent AND RegressionImpactBounded AND DomainScopePinned`

A failed predicate limits the warrant. It does not automatically prove the model is wrong or that a different diagnosis is correct.

## 4. Core operational distinctions

- Surprise ≠ prediction error under every scoring rule.
- Prediction error ≠ model defect.
- One residual ≠ persistent residual structure.
- Persistent residual ≠ change point without a declared detector/model and false-alarm scope.
- Change point ≠ concept drift in every sense.
- Covariate drift ≠ conditional/label/concept drift.
- Anomaly ≠ fault.
- Fault manifestation ≠ root cause.
- Correlation with residual ≠ causal contribution.
- A plausible cause ≠ discriminated diagnosis.
- Model misspecification ≠ sensor error.
- Sensor drift ≠ real-world state change.
- Real-world state change ≠ model degradation.
- Execution deviation ≠ environment change.
- Forecast generated after outcome ≠ preregistered forecast.
- Same variable name ≠ same target definition.
- Same timestamp ≠ same event or synchronized measurement.
- Point estimate ≠ uncertainty distribution.
- Missing/censored outcome ≠ zero residual.
- No measurement ≠ no change.
- A change candidate ≠ a confirmed regime change.
- A candidate model fit ≠ validated model.
- In-sample fit improvement ≠ generalization.
- Better aggregate score ≠ no subgroup regression.
- Holdout evaluated repeatedly during tuning ≠ independent final validation.
- A model revision proposal ≠ committed world-model state.
- Approval ≠ successful deployment.
- Deployment ≠ validated external behavior.
- Historical evidence used to generate a revision ≠ independent evidence validating it.
- Counterfactual simulation ≠ observed intervention.
- Failed intervention ≠ proof that the causal hypothesis is false if intervention assumptions failed.
- Unresolved alternative ≠ ruled-out alternative.
- Residual ignorance must survive model revision.
- A positive audit does not establish a universally correct world model.

## 5. Formal model

A revision-evidence chain is:

`E=(F,Y,P,D,H,A,R,V,L)`

where:
- (F) — preregistered ForecastRecord, target, horizon, model version, input snapshot and predictive distribution;
- (Y) — OutcomeRecord, observation source, event/measurement times, uncertainty, quality, censoring and independence;
- (P) — PredictionOutcomePair and residual/scoring artifacts;
- (D) — discrepancy/drift/anomaly episode and exact scope;
- (H) — competing fault, measurement, environment, execution and model hypotheses;
- (A) — diagnostic evidence, discriminating tests, causal assumptions and unresolved alternatives;
- (R) — candidate revision, semantic delta, affected claims/components and authorization;
- (V) — independent validation, holdout, baseline, regression, robustness and domain limits;
- (L) — lineage, versions, timestamps, provenance and lifecycle states.

Core predicates:
- `ForecastPrecedesOutcome(F,Y)`: forecast was fixed before outcome availability.
- `PairComparable(F,Y)`: target, units, frame, aggregation, horizon and context are compatible.
- `MeasurementQualified(Y)`: source, calibration, timing, missingness and uncertainty are represented.
- `ResidualScopeValid(P,D)`: residual interpretation matches the scoring rule, cohort, horizon and regime.
- `AlternativesAudited(H)`: sensor, input, execution, environment, specification and model alternatives are represented as applicable.
- `DiagnosisDiscriminated(A,H)`: evidence distinguishes selected diagnosis from live alternatives within declared assumptions.
- `RevisionDeltaBound(R,D,A)`: every changed component is linked to a diagnosed discrepancy and supporting evidence.
- `ApprovalReceiptValid(R)`: approval authority, scope, version and conditions are exact.
- `ValidationIndependent(V,F,Y,R)`: final evidence was not used to construct or tune the revision, except explicitly declared nested validation designs.
- `RegressionImpactBounded(V)`: prior supported behaviors, critical subgroups and dependent consumers are checked.
- `LineageClosed(L)`: all artifacts bind to exact versions and state transitions.
- `ReadOnly(E)`: audit does not mutate owner records or model state.

## 6. Discrepancy and revision claim classes

1. **FORECAST_MISMATCH_CLAIM** — forecast and outcome differ under a pinned target/scoring contract.
2. **MEASUREMENT_VALIDITY_CLAIM** — outcome measurement is qualified for the comparison.
3. **RESIDUAL_PATTERN_CLAIM** — residuals exhibit a stated pattern over a declared cohort/horizon.
4. **CHANGE_POINT_CLAIM** — a specified change-point method supports a change within its assumptions and false-alarm scope.
5. **ENVIRONMENT_CHANGE_CLAIM** — evidence supports a change in the external generating process.
6. **MODEL_DEGRADATION_CLAIM** — incumbent model predictive performance degraded relative to a pinned baseline/cohort.
7. **FAULT_ATTRIBUTION_CLAIM** — a specified fault contributed to the discrepancy under stated causal assumptions.
8. **ROOT_CAUSE_CLAIM** — a causal explanation is sufficiently discriminated from alternatives for a bounded use.
9. **MODEL_MISSPECIFICATION_CLAIM** — discrepancy is attributable to a missing/wrong model structure or parameterization.
10. **REVISION_SCOPE_CLAIM** — proposed delta changes only components warranted by diagnosis/evidence.
11. **REVISION_VALIDATION_CLAIM** — candidate improves declared criteria on independent evidence.
12. **REGRESSION_ABSENCE_CLAIM** — no regression was observed in declared tested cohorts; never universal.
13. **WORLD_MODEL_UPDATE_CLAIM** — committed model version is linked to approved candidate and validation.
14. **RESIDUAL_UNCERTAINTY_CLAIM** — unresolved causes, untested regimes and remaining prediction limits are disclosed.

## 7. Algorithms AL377.01–AL377.36

- **AL377.01 Pin discrepancy claim:** bind exact discrepancy/revision claim ID, wording, version and requested strength.
- **AL377.02 Pin episode and decision scope:** bind task, consequence, time horizon, affected consumer and decision.
- **AL377.03 Resolve forecast identity:** consume AL-142 ForecastRecord ID/version and immutable pre-outcome timestamp.
- **AL377.04 Resolve outcome identity:** consume OutcomeRecord ID, measurement source, event time and measurement time.
- **AL377.05 Audit forecast preregistration:** verify forecast creation and immutable commitment precede outcome availability and any hindsight path.
- **AL377.06 Audit target equivalence:** compare target definition, entity, predicate, units, frame, aggregation and population.
- **AL377.07 Audit temporal comparability:** compare forecast horizon, valid time, event time, measurement time, clock uncertainty and interval semantics.
- **AL377.08 Audit input/model snapshot:** bind forecast to exact input snapshot, world-model version, parameter version, policy and runtime.
- **AL377.09 Audit measurement quality:** consume sensor calibration, provenance, saturation, missingness, censoring, uncertainty and independent reference checks.
- **AL377.10 Audit execution and intervention context:** consume action/actuator/policy logs and distinguish intended from actual execution.
- **AL377.11 Audit prediction/outcome pair:** verify owner-issued pair and scoring contract; do not recalculate or silently substitute metrics.
- **AL377.12 Audit residual interpretation:** check signed/normalized residual, distributional score, uncertainty propagation and denominator/units where applicable.
- **AL377.13 Audit residual aggregation:** inspect cohort, horizon, regime, subgroup, dependence, autocorrelation and multiplicity declarations.
- **AL377.14 Audit discrepancy persistence:** distinguish single outlier, repeated deviations, systematic bias, variance change and structured residual.
- **AL377.15 Audit drift/change-point receipt:** consume AL-142 detector, assumptions, threshold, prior/hazard, delay and false-alarm evidence.
- **AL377.16 Audit anomaly-vs-fault semantics:** prevent anomaly score or novelty from being promoted to fault or causal diagnosis.
- **AL377.17 Resolve competing explanation set:** consume AL-142/145 hypotheses for measurement, sensor, input, execution, specification, environment, model and external dependency.
- **AL377.18 Audit hypothesis completeness:** check that relevant alternatives and missing-observation hypotheses remain represented; use AL-376 verdict if coverage is claimed.
- **AL377.19 Audit discriminating evidence:** verify each test/intervention has predicted outcomes under competing hypotheses and an observed result.
- **AL377.20 Audit causal identification assumptions:** inspect confounders, selection, intervention validity, temporal ordering, mechanism scope and counterfactual assumptions.
- **AL377.21 Audit evidence dependence:** detect shared sensors, sources, labels, model assumptions, benchmark data, evaluators and repeated episodes.
- **AL377.22 Audit diagnosis strength:** distinguish suspicion, association, contribution, supported cause and root-cause warrant; preserve unresolved alternatives.
- **AL377.23 Bind diagnosis to model components:** map causal/epistemic diagnosis to exact entity, relation, transition, parameter, rule, boundary or algorithm version.
- **AL377.24 Audit revision semantic delta:** consume AL-113/131 candidate diff and verify each changed element has a diagnosis/evidence link.
- **AL377.25 Audit revision scope containment:** flag unrelated, unsupported, overbroad or destructive changes and unexamined dependencies.
- **AL377.26 Audit revision lifecycle:** distinguish proposed, reviewed, approved, committed, deployed, observed and validated states.
- **AL377.27 Audit authority and conditions:** verify exact approver, policy, scope, preconditions, expiry and rollback receipt; do not authorize.
- **AL377.28 Audit training/validation separation:** verify evidence roles and detect leakage, adaptive reuse and holdout contamination.
- **AL377.29 Audit baseline comparability:** compare candidate/incumbent on same declared target, cohort, horizon, data availability and scoring rule.
- **AL377.30 Audit independent predictive validation:** consume holdout forecast/outcome receipts, calibration, proper scores and uncertainty intervals.
- **AL377.31 Audit regression and subgroup effects:** inspect prior validated cases, safety-critical tails, rare regimes and downstream consumer contracts.
- **AL377.32 Audit causal/structural robustness:** consume independent environment/intervention/perturbation evidence and sensitivity to assumptions.
- **AL377.33 Audit transfer scope:** bind validation to domain, population, context, time, action policy and runtime; reject unsupported generalization.
- **AL377.34 Audit residual error and uncertainty:** preserve unexplained residuals, ambiguous diagnoses, untested regimes and post-revision uncertainty.
- **AL377.35 Reconcile cross-owner lifecycle:** verify AL-142/113/131/145/137/144/149/207/130 and evidence-owner receipts agree on identity and status.
- **AL377.36 Produce deterministic read-only audit receipt:** pin exact artifacts, predicates, owner versions, verdicts, limitations and non-mutation proof.

## 8. Invariants INV377-01–INV377-44

1. **INV377-01:** Every discrepancy/revision claim has an immutable claim ID, version and exact wording.
2. **INV377-02:** Every audited chain is bound to one exact task, decision, consequence and horizon.
3. **INV377-03:** Forecast identity and version are immutable after outcome availability.
4. **INV377-04:** A forecast created after outcome availability is not accepted as a preregistered forecast.
5. **INV377-05:** Forecast and outcome target definitions must match or comparison is blocked/qualified.
6. **INV377-06:** Units, coordinate frame, entity identity and aggregation window are explicit.
7. **INV377-07:** Forecast horizon and outcome valid/event/measurement times are distinguished.
8. **INV377-08:** Clock offset, drift and temporal uncertainty cannot be silently discarded.
9. **INV377-09:** Model version, input snapshot and runtime context are pinned to the forecast.
10. **INV377-10:** Measurement provenance, calibration and quality flags remain attached to outcome.
11. **INV377-11:** Missing, censored, delayed or invalid measurements are not converted into zero residuals.
12. **INV377-12:** Measurement uncertainty and forecast uncertainty are not conflated.
13. **INV377-13:** Execution/actuation deviation is considered before attributing discrepancy to world-model failure.
14. **INV377-14:** Anomaly score is not a causal diagnosis.
15. **INV377-15:** One residual does not establish persistence, drift or model degradation.
16. **INV377-16:** Residual aggregation declares cohort, horizon, dependence and multiplicity.
17. **INV377-17:** Change-point verdict retains detector assumptions, threshold provenance and false-alarm limitations.
18. **INV377-18:** Covariate shift is not silently relabeled as concept/causal change.
19. **INV377-19:** Measurement drift and external-world change remain distinct hypotheses.
20. **INV377-20:** Model degradation is compared with a pinned baseline and comparable evaluation cohort.
21. **INV377-21:** Competing measurement, sensor, input, execution, specification, environment and model hypotheses remain available where relevant.
22. **INV377-22:** Correlation or feature attribution alone does not establish causal contribution.
23. **INV377-23:** Causal attribution declares assumptions, confounders, temporal ordering and intervention validity.
24. **INV377-24:** Unperformed or invalid interventions cannot be reported as observed causal evidence.
25. **INV377-25:** Unresolved alternatives remain explicit; missing evidence is not a ruled-out hypothesis.
26. **INV377-26:** Diagnostic strength cannot exceed the strongest discriminating evidence and its scope.
27. **INV377-27:** Diagnosis binds to exact model component(s), versions and context.
28. **INV377-28:** Every proposed revision delta has a traceable discrepancy and evidence warrant.
29. **INV377-29:** Revision scope cannot silently exceed the diagnosed component boundary.
30. **INV377-30:** Candidate, approved, committed, deployed, observed and validated are distinct lifecycle states.
31. **INV377-31:** Approval is bound to exact revision version, authority, scope and conditions.
32. **INV377-32:** Audit does not create approval or mutate the world model.
33. **INV377-33:** Evidence used to fit/select a candidate is not represented as independent final validation.
34. **INV377-34:** Adaptive holdout reuse is disclosed and weakens/invalidates the affected validation claim.
35. **INV377-35:** Baseline and candidate use comparable targets, cohorts, horizons, metrics and measurement rules.
36. **INV377-36:** Improvement on aggregate cannot conceal critical subgroup or tail regression.
37. **INV377-37:** Calibration, predictive accuracy and causal validity are separate validation dimensions.
38. **INV377-38:** Validation scope is pinned to domain, population, context, time, policy and runtime.
39. **INV377-39:** Out-of-scope transfer is not inferred from in-scope validation.
40. **INV377-40:** Residual errors, unknown causes and untested regimes survive a positive revision verdict.
41. **INV377-41:** Conflicting owner receipts remain visible and are not silently averaged.
42. **INV377-42:** Identical pinned inputs and rules yield deterministic audit classification.
43. **INV377-43:** AL-377 is read-only and does not compute forecasts, diagnose faults, revise beliefs or update models.
44. **INV377-44:** A positive AL-377 verdict warrants only the exact bounded evidence chain; it does not prove universal correctness of the world model.

## 9. Ten transient read-only projections

1. **ForecastOutcomeIdentityProjection** — exact forecast/outcome IDs, target, time, horizon, context, model and input snapshot.
2. **MeasurementAndExecutionIntegrityProjection** — source quality, calibration, timing, missingness, uncertainty and actual execution.
3. **ResidualAndDiscrepancyScopeProjection** — scoring rule, residual pattern, cohort, horizon, dependence and drift/anomaly receipt.
4. **CompetingHypothesisProjection** — measurement, sensor, input, execution, specification, environment, model and dependency alternatives.
5. **DiagnosticDiscriminationProjection** — predicted observations, actual tests, causal assumptions, interventions and unresolved alternatives.
6. **CausalAttributionWarrantProjection** — evidence strength, confounders, mechanism, counterfactual assumptions and contribution scope.
7. **RevisionDeltaLineageProjection** — exact changed world-model/knowledge components, semantic diff and evidence-to-change links.
8. **RevisionGovernanceLifecycleProjection** — proposal, review, approval, commit, deployment, observation, rollback and authority.
9. **IndependentValidationAndRegressionProjection** — holdout separation, baseline comparison, calibration, subgroup/tail regression and robustness.
10. **ResidualUncertaintyAndChainVerdictProjection** — unresolved causes, transfer boundary, owner conflicts, exact verdict and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a second forecast ledger, evidence store, causal graph, revision registry or world model.

## 10. Verdict vocabulary

- **CHAIN_INTEGRITY_SUPPORTED** — all mandatory identity, temporal and provenance links are supported within the pinned scope.
- **FORECAST_PREREGISTRATION_FAILED** — forecast was not fixed before outcome availability.
- **TARGET_COMPARABILITY_FAILED** — target, units, frame, aggregation or horizon mismatch blocks comparison.
- **MEASUREMENT_QUALITY_INSUFFICIENT** — source/calibration/timing/uncertainty does not support the outcome claim.
- **EXECUTION_CONTEXT_UNRESOLVED** — actual action/actuation differs or is unknown.
- **RESIDUAL_SCOPE_INVALID** — scoring or aggregation claim exceeds available residual evidence.
- **SINGLE_EVENT_OVERGENERALIZED** — isolated residual is promoted to persistent model failure.
- **DRIFT_EVIDENCE_INSUFFICIENT** — drift/change-point claim lacks validated detector scope.
- **ALTERNATIVES_INCOMPLETE** — relevant competing causes are missing or not addressed.
- **DIAGNOSIS_NOT_DISCRIMINATED** — selected explanation is not distinguished from live alternatives.
- **CAUSAL_WARRANT_INSUFFICIENT** — causal claim exceeds intervention/identification assumptions.
- **REVISION_DELTA_UNSUPPORTED** — changed model elements lack evidence links.
- **REVISION_SCOPE_OVERBROAD** — proposed change exceeds diagnosed boundary.
- **REVISION_AUTHORITY_UNVERIFIED** — approval receipt is missing, mismatched or invalid.
- **HOLDOUT_CONTAMINATED** — independent validation evidence was reused or leaked.
- **BASELINE_INCOMPARABLE** — candidate/incumbent evaluation contracts differ.
- **REGRESSION_UNBOUNDED** — subgroup/tail/consumer regression has not been adequately assessed.
- **VALIDATION_SCOPE_EXCEEDED** — claim transfers beyond tested domain/context/time/runtime.
- **RESIDUAL_UNCERTAINTY_HIDDEN** — unresolved errors or causes are omitted.
- **OWNER_LIFECYCLE_CONFLICT** — canonical owner records disagree on identity or lifecycle state.
- **PARTIAL_CHAIN** — some required artifacts or checks are missing.
- **UNKNOWN_NOT_ASSESSED** — available evidence cannot support classification.
- **NOT_APPLICABLE** — predicate does not apply to the pinned case.

No single aggregate score may conceal a failed mandatory predicate.

## 11. Cross-owner protocol

1. AL-142 supplies ForecastRecord, OutcomeRecord, PredictionOutcomePair, residual, drift/anomaly, calibration and model candidate artifacts.
2. AL-113 supplies cognitive state, discrepancy representation, ModelRevisionProposal/Commit and world-model synchronization receipts.
3. AL-131 supplies KnowledgeClaim, ErrorHypothesis, KnowledgeRevision and epistemic status.
4. AL-145 supplies fault hypotheses, causal diagnosis, contribution and repair lifecycle.
5. AL-137 supplies hypothesis, experiment, result and theory-revision receipts when the issue is scientific.
6. AL-135 supplies multilevel mechanism and interaction evidence.
7. AL-144 supplies internal-computation dependency and decision provenance when relevant.
8. AL-149/207 supply event/time identity and temporal ordering.
9. AL-130 and AL-050/054/074 supply trace, evidence provenance, dependence and persistence references.
10. AL-376 supplies bounded blind-spot/challenge coverage verdict when completeness of diagnosis is claimed.

Each receipt preserves owner, stable ID, version/hash, task, target, domain, context, valid/event/measurement/transaction time, model/input snapshot, source/evaluator, evidence class, uncertainty, exclusions, lifecycle state and exact references. Missing fields remain UNKNOWN. AL-377 never fills missing records by inference.

## 12. Failure handling and resource bounds

- Missing forecast or forecast created after outcome → FORECAST_PREREGISTRATION_FAILED.
- Target/horizon/units/frame mismatch → TARGET_COMPARABILITY_FAILED.
- Invalid sensor, unsynchronized clocks or unqualified measurement → MEASUREMENT_QUALITY_INSUFFICIENT.
- Unknown action outcome or actuator divergence → EXECUTION_CONTEXT_UNRESOLVED.
- One surprising datum used to claim model degradation → SINGLE_EVENT_OVERGENERALIZED.
- Change detector lacks threshold/false-alarm scope → DRIFT_EVIDENCE_INSUFFICIENT.
- Diagnosis ignores plausible sensor/environment/specification alternatives → ALTERNATIVES_INCOMPLETE.
- Correlation presented as causal root cause → CAUSAL_WARRANT_INSUFFICIENT.
- Revision modifies unlinked concepts/relations/parameters → REVISION_DELTA_UNSUPPORTED or REVISION_SCOPE_OVERBROAD.
- Candidate is called committed/deployed without lifecycle receipt → OWNER_LIFECYCLE_CONFLICT.
- Validation reuses fit/challenge data → HOLDOUT_CONTAMINATED.
- Aggregate gain hides severe subgroup regression → REGRESSION_UNBOUNDED.
- Timeout/resource exhaustion → PARTIAL_CHAIN; no positive complete verdict.
- Missing evidence remains UNKNOWN; do not fabricate a causal path.
- Bound chain length, forecast/outcome pairs, hypotheses, revisions, source count, cohort count, dependency depth, time horizon and CPU/RAM/time budget.

## 13. Research and evidence discipline

Research 76 focuses on sequential change-point detection, model criticism and predictive checking.

Engineering transfers:
- change-point methods infer change under explicit assumptions and can trade false alarms against detection delay;
- over-sensitive change detection may over-segment noise, while conservative detection may miss short-lived regime changes;
- posterior predictive checks can reveal model-data mismatch but do not by themselves identify a unique cause;
- reusing model-fitting data for predictive checks can make evaluation optimistic; held-out/cross-validated checks are important;
- model revision should follow discriminating evidence and retain uncertainty about alternatives;
- change detection, anomaly detection, causal diagnosis and model validation remain separate steps.

The cited work supports component methods and known limitations; it does not validate AL-377 as an integrated architecture or guarantee a correct diagnosis.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 76: WRITTEN.
- EXP-290: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact owner receipt schemas and lifecycle bindings require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-377 verdict supports only the exact bounded chain and revision evidence assessed. It does not prove that the updated world model is universally correct, that all causal alternatives are known, or that future environments will preserve the observed improvement.
