# AL-AR04-351 — Feedback Signal Integrity & Learning-Loop Contamination Audit

**ID:** AL-AR04-351  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-350  
**Research:** 50  
**Validation:** EXP-263  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-351 — read-only cross-owner audit integrity of the feedback signals that the unified digital brain consumes as experience, evidence, evaluation or learning input.

It checks not whether an action caused an outcome (AL-337), whether a forecast drifted (AL-329), or whether a revision should be committed (AL-330), but whether the observed feedback was generated and measured in a way that makes it fit for its declared downstream use.

Central question:

**«Насколько надёжно и независимо сформирован сигнал обратной связи, какие решения и воздействия повлияли на то, что мы смогли наблюдать, соответствует ли измеряемый proxy исходной цели и не замкнула ли система оценку собственного поведения на собственных же сигналах?»**

The audit preserves the difference between:
- the intended objective;
- a proxy metric or reward;
- a decision and its action;
- exposure and selection;
- an observed outcome;
- causal attribution;
- permission to learn or revise.

These are not interchangeable concepts.

## 2. Why AL-351 is distinct from existing owners

Repository inspection found three directly relevant systems:

- **AL-337** audits decision-to-outcome attribution, delayed feedback, causal identifiability, selection/survivorship bias, competing hypotheses and readiness to hand a learning dossier to an owner.
- **AL-329** owns forecast reliability, drift and delayed-outcome observability.
- **AL-330** owns governed knowledge/model revision lifecycle, impact verification, post-change monitoring, regression and cumulative change feedback.

AL-351 does not repeat those functions. It audits the integrity of the *feedback channel itself*: how observations were selected, exposed, measured, evaluated, influenced by prior system behavior and mapped to an intended objective.

An AL-337 attribution can be correctly bounded while the underlying feedback channel remains selectively observed or proxy-misaligned. Conversely, an integrity-supported feedback channel does not prove that a particular decision caused an outcome. AL-351 preserves these independent verdict dimensions.

## 3. Canonical owner boundaries

| Owner | Canonical responsibility | AL-351 consumes |
|---|---|---|
| AL-337 | Outcome attribution and experience-to-improvement readiness | Attribution, denominator, bias and learning-readiness findings |
| AL-329 | Forecast reliability, drift and delayed-outcome observability | Drift, reliability, monitoring and delayed-outcome records |
| AL-330 | Governed knowledge/model revision, impact, rollback and post-change monitoring | Change cases, revisions, monitoring obligations and post-change evidence |
| AL-324 | Experience replay and temporal credit candidates | Replay lineage and episode boundaries; no replay execution |
| AL-247 / AL-272-37 | Prediction lifecycle, error learning and calibration | Prediction and calibration provenance |
| AL-081 | Broad outcome integration, causal learning and controlled adaptation | Existing owner findings; no duplicate causal engine |
| AL-050 / AL-074 | Evidence provenance and immutable canonical references | Exact source/event references and provenance |
| AL-333 | Event assertion and temporal/causal semantic conformance | Event meaning and temporal semantic verdicts |
| AL-131 | Competing hypothesis lifecycle | Hypothesis status and preserved alternatives |
| AL-107 | Typed uncertainty | Explicit uncertainty states |
| AL-351 | Feedback signal generation, selection/exposure, objective-proxy alignment, evaluator independence and self-influence audit | Read-only integrated signal integrity receipt |

AL-351 does not create a feedback ledger, event store, objective registry, reward registry, metric registry or memory store. Physical persistence remains with existing canonical owners.

## 4. Research foundations and limitations

Research 50 supports five architectural cautions:
1. Predictions and decisions can change the distribution of future observations (performative prediction).
2. Repeated feedback loops can amplify selection and exposure effects, including homogenization in studied recommender settings.
3. Optimizing an imperfect proxy can reduce performance on the intended objective (Goodhart/reward gaming).
4. Observed feedback may be selected by the system's prior exposure policy; missing feedback for unexposed alternatives is not a negative label.
5. Delayed feedback and uncertainty affect which prior events can be reliably associated with an outcome.

These findings are methodological constraints, not evidence that every IThink feedback channel exhibits these effects. The audit must report PRESENT only when exact owner evidence supports it; otherwise it reports ABSENT_WITH_EVIDENCE or UNKNOWN.

## 5. Термины

- **Intended objective:** owner-defined real-world goal or outcome the system is intended to improve.
- **Proxy metric:** measurable surrogate used to approximate one or more dimensions of the intended objective.
- **Feedback signal:** observed data, rating, measurement, reward, event, label or evaluator result supplied after a decision/action.
- **Exposure:** whether a candidate action, item, answer, alternative or intervention was actually presented or made available for observation.
- **Selection mechanism:** process determining which cases, actions, users or outcomes enter the observed dataset.
- **Performative influence:** system output/action changes the data-generating process or future outcome distribution.
- **Circular evaluation:** the same signal that is optimized or shaped by the system is used as the sole supposedly independent proof of success.
- **Feedback-cycle dependence:** multiple observations share policy, exposure, environment, source population or prior system intervention.
- **Signal integrity:** provenance, measurement, selection, objective alignment, independence and temporal validity for a declared use.
- **Attribution:** a separate owner-issued assessment of contribution/causality; signal integrity does not imply attribution.

## 6. Input contract

Every request pins:
1. Feedback signal ID/version and exact source event IDs.
2. Intended objective definition, owner, version and intended use.
3. Proxy metric/reward/benchmark versions, aggregation, thresholds and known omissions.
4. Policy/model/recommendation/action version that generated exposure.
5. Eligible population, exposure, selection and sampling records.
6. Denominators: opportunities, eligible, exposed, observed, missing, excluded and censored.
7. Sensor/evaluator/annotator identity, calibration, independence and chain-of-custody refs.
8. Event, observation, reporting and decision times; horizon and intervening events.
9. Environment, population, external interventions and feedback-cycle identifier.
10. AL-329 monitoring/drift and delayed-outcome findings when relevant.
11. AL-337 outcome-attribution and learning-readiness findings when relevant.
12. AL-330 revision/change-case and post-change monitoring records when relevant.
13. AL-050/074 provenance, AL-333 event semantics, AL-107 uncertainty and AL-131 competing hypothesis refs.
14. Known synthetic labels, human adaptation, strategic response, duplicated source groups and correction history.

Missing mandatory owner records remain UNKNOWN/INCOMPLETE. AL-351 does not invent an objective or infer semantics from a metric label.

## 7. Integrity dimensions

| Dimension | Audit question |
|---|---|
| Provenance | Can every signal be traced to source event, producer, version and transformation? |
| Objective | Is the intended objective explicit and distinct from its proxies? |
| Proxy coverage | Which objective dimensions are not measured by the proxy? |
| Exposure | Which alternatives were actually observable to the feedback process? |
| Selection | What determined which records were included or excluded? |
| Denominator | Are opportunity, eligible, exposed, observed and missing counts complete? |
| Independence | Are evaluator, sensor, population and repeated observations independent where claimed? |
| Measurement | Are sensor, annotation, transformation and chain-of-custody valid? |
| Performative effect | Did the system influence the future distribution it later observed? |
| Circularity | Is a system-shaped signal being used as its own independent validation? |
| Time | Are event, observation, reporting and decision times distinguished? |
| Revision | Did a change alter metric meaning, population, protocol or measurement? |
| Contamination | Did human adaptation, strategic response, synthetic data or model-generated labels shape feedback? |

## 8. Formal model

Let:
- (S) — pinned feedback signal and source events;
- (O) — owner-defined intended objective;
- (P) — proxy metrics, rewards and aggregation;
- (X) — exposure/selection mechanism and denominators;
- (E) — evaluator, sensor and measurement provenance;
- (D) — decision/policy/action and system-influence context;
- (T) — temporal and feedback-cycle context;
- (R) — revision, drift and monitoring records;
- (H) — missing, censored, contradictory, synthetic and contaminated evidence.

AL-351 computes only:

[
F = AuditFeedbackSignalIntegrity(S,O,P,X,E,D,T,R,H)
]

(F) is a bounded signal-integrity verdict, not a causal effect, attribution, forecast calibration, objective truth or permission to learn.

## 9. Verdict classes

- **INTEGRITY_SUPPORTED_WITHIN_SCOPE:** mandatory provenance, objective, selection, measurement and context contracts are satisfied for the pinned use.
- **SUPPORTED_WITH_LIMITATIONS:** integrity is adequate only for a narrower declared scope or evidence class.
- **PROVENANCE_INCOMPLETE:** source lineage, producer or transformation chain is missing.
- **SELECTION_BIAS_UNRESOLVED:** exposure, selection or denominator cannot support the declared interpretation.
- **OBJECTIVE_PROXY_MISMATCH:** proxy does not represent the declared objective dimensions or the relationship is not owner-approved.
- **EVALUATOR_DEPENDENCE:** independence is contradicted or cannot be established where required.
- **PERFORMATIVE_INFLUENCE_UNRESOLVED:** system influence on the observed distribution is plausible but not resolved by owner evidence.
- **METRIC_DRIFT:** measurement definition, unit, threshold, population or protocol changed without comparability evidence.
- **CIRCULAR_EVALUATION:** a system-shaped/optimized signal is presented as independent validation of itself.
- **UNKNOWN:** mandatory semantics or owner findings are unavailable or conflicting.

These statuses describe signal integrity only. They do not decide whether a decision caused an outcome or whether learning is justified.

## 10. Алгоритмы AL351.01–AL351.36

### AL351.01 — Pin feedback signal request

Resolve exact signal ID/version, target claim, intended objective, receiving owner, observation horizon and declared use.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.02 — Resolve canonical feedback owners

Map signal, event, metric, exposure, evaluator, forecast, revision and uncertainty artifacts to their canonical owners.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.03 — Pin signal provenance

Capture source event IDs, producer, sensor/evaluator, transformation chain, timestamps, digests and evidence cutoff.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.04 — Resolve intended objective

Bind the declared real-world objective and its owner-approved definition; do not infer it from a metric name.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.05 — Resolve proxy objective lineage

Pin every proxy metric, reward, threshold, benchmark and aggregation rule to its exact version and intended relationship to the objective.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.06 — Check objective-proxy separation

Verify that reports preserve the distinction between intended objective, proxy signal, operational metric and convenience indicator.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.07 — Resolve feedback generation policy

Pin model, policy, recommendation, action, eligibility and exposure versions that influenced which observations could occur.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.08 — Detect system-influenced outcomes

Consume owner-issued performativity/intervention evidence; classify influence as PRESENT, ABSENT_WITH_EVIDENCE or UNKNOWN.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.09 — Resolve exposure and selection process

Bind eligible population, selected/exposed subset, sampling rule, rejection and non-exposure records.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.10 — Reconcile observation denominator

Check population, opportunity count, eligible count, exposed count, observed count, missing count and exclusions.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.11 — Classify missingness

Consume owner-issued missingness semantics; distinguish not exposed, unavailable, censored, refused, unmeasured and true negative.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.12 — Check unexposed-alternative silence

Prevent absence of feedback for an unexposed alternative from being interpreted as negative evidence.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.13 — Check evaluator independence

Resolve whether annotator, sensor, benchmark, judge or evaluator is independent from the policy/model that generated the decision.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.14 — Check measurement channel integrity

Consume sensor calibration, data quality, tamper, transformation and chain-of-custody findings from their owners.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.15 — Check feedback source independence

Identify shared source populations, duplicated event lineages, common annotators and reused benchmark records.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.16 — Check repeated-cycle dependence

Group observations by feedback-loop cycle and policy version; do not count repeated policy-conditioned samples as independent replications.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.17 — Check objective gaming indicators

Consume anomaly/incident findings for metric manipulation, reward hacking, specification gaming or optimization against evaluator artifacts.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.18 — Check proxy coverage gaps

Compare declared objective dimensions with measured proxy dimensions and preserve unmeasured components.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.19 — Check metric gaming susceptibility declaration

Verify that known proxy limitations, thresholds, optimization pressure and gaming assumptions are recorded by the objective owner.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.20 — Check outcome definition stability

Compare metric meaning, unit, threshold, aggregation and success semantics across signal versions.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.21 — Check feedback time semantics

Preserve event time, observation time, reporting time, decision time, delay, horizon and intervening events.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.22 — Check delayed and censored signal status

Consume AL-337/329 status for pending, delayed, cumulative, censored, unavailable and expired observations.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.23 — Check environment and policy context

Bind environment, population, context, external intervention, system policy and deployment conditions to each observation.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.24 — Separate external drift from performative shift

Consume owner-issued AL-329/causal findings; preserve UNKNOWN when external and system-induced distribution changes cannot be separated.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.25 — Check feedback loop directionality

Reconcile signal → decision → action/exposure → changed behavior/population → subsequent signal links without inferring causality from temporal order.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.26 — Check feedback cycle completeness

Identify missing transitions, unobserved intermediates, policy changes and incomplete loop segments.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.27 — Check evaluation-target circularity

Detect when the same feedback signal is both optimized by the system and used as the sole independent proof of success.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.28 — Check post-revision measurement comparability

Consume AL-330 change case and AL-329 monitoring records to identify sensor, metric, population or protocol changes after revision.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.29 — Check feedback contamination disclosures

Reconcile human adaptation, external strategic response, automation, synthetic data and model-generated labels.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.30 — Classify signal integrity verdict

Return INTEGRITY_SUPPORTED_WITHIN_SCOPE, SUPPORTED_WITH_LIMITATIONS, PROVENANCE_INCOMPLETE, SELECTION_BIAS_UNRESOLVED, OBJECTIVE_PROXY_MISMATCH, EVALUATOR_DEPENDENCE, PERFORMATIVE_INFLUENCE_UNRESOLVED, METRIC_DRIFT, CIRCULAR_EVALUATION, or UNKNOWN.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.31 — Identify blocked learning uses

Determine which downstream learning claims must be blocked, narrowed or explicitly qualified based on the audit findings.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.32 — Prepare owner-specific discrepancy routing

Route outcome attribution to AL-337, forecast/drift to AL-329, revisions to AL-330, replay to AL-324, provenance to AL-050/074 and event semantics to AL-333.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.33 — Build signal-to-objective evidence matrix

Map every objective dimension to proxy, source, exposure, evaluator, denominator, uncertainty, limitations and owner verdict.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.34 — Check feedback history and supersession

Preserve original signal versions, corrected observations, changed definitions and superseding evidence without rewriting prior decision-time records.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.35 — Verify read-only non-mutation

Compare canonical hashes/versions before and after audit for events, forecasts, objective definitions, revisions, metrics, memory and policy.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

### AL351.36 — Produce deterministic bounded signal-integrity receipt

Emit reproducible findings, unresolved assumptions, downstream restrictions and owner routing; mandatory unknowns force abstention.

**Выход:** read-only signal-integrity finding with exact provenance, policy context, scope, limitations, missingness and owner references.

## 11. Инварианты INV351-01–INV351-44

- **INV351-01:** AL-351 audits feedback-signal integrity and does not perform outcome attribution owned by AL-337.
- **INV351-02:** AL-351 does not replace forecast reliability and drift monitoring owned by AL-329.
- **INV351-03:** AL-351 does not govern knowledge/model revisions, commits, rollback or post-change monitoring owned by AL-330.
- **INV351-04:** AL-351 does not perform experience replay or temporal credit assignment owned by AL-324.
- **INV351-05:** AL-351 does not create a new feedback ledger, event store, metric registry, objective registry or memory store.
- **INV351-06:** Every feedback signal is pinned to exact source events, producer, version, timestamps and provenance.
- **INV351-07:** Intended objective and proxy metric remain separate typed concepts.
- **INV351-08:** A proxy score increase does not imply improvement in the intended objective.
- **INV351-09:** Missing objective dimensions remain visible and are never silently assigned zero risk.
- **INV351-10:** Exposure and selection mechanisms are recorded for every observation cohort.
- **INV351-11:** Unexposed alternatives do not become negative observations.
- **INV351-12:** Missing, censored, refused, unavailable and unmeasured observations remain distinct.
- **INV351-13:** Population, opportunity, eligibility, exposure, observation and exclusion denominators are reconciled.
- **INV351-14:** Evaluator independence is explicit and scoped; unknown independence remains unknown.
- **INV351-15:** Sensor or evaluator calibration is consumed from its canonical owner and not recomputed.
- **INV351-16:** Shared source lineage is not counted as independent replication.
- **INV351-17:** Repeated observations under the same policy-conditioned feedback cycle are not automatically independent.
- **INV351-18:** System-generated recommendations and actions that affect future observations are marked as potential performative influence.
- **INV351-19:** Temporal order alone does not establish causal influence.
- **INV351-20:** Performative influence is consumed from owner evidence or remains unresolved.
- **INV351-21:** External environmental drift and system-induced distribution shift remain distinct hypotheses.
- **INV351-22:** Feedback-cycle links preserve policy/model versions and intervening actions.
- **INV351-23:** Incomplete feedback cycles cannot be represented as complete causal loops.
- **INV351-24:** The same proxy signal cannot be presented as independent validation of itself.
- **INV351-25:** Known metric gaming, reward hacking and specification gaming findings remain visible.
- **INV351-26:** Optimization pressure and proxy limitations are versioned and attributable to an objective owner.
- **INV351-27:** Outcome metric semantics, units, thresholds and aggregation remain comparable or explicitly versioned as changed.
- **INV351-28:** Delayed and cumulative feedback is not prematurely finalized.
- **INV351-29:** Post-revision metric, sensor, population and protocol changes are disclosed.
- **INV351-30:** Human adaptation and strategic response to prior system outputs are preserved as feedback-generation context.
- **INV351-31:** AL-351 does not infer a new causal effect, correction weight, propensity score or calibrated forecast.
- **INV351-32:** AL-351 does not alter source observations, event records, objectives, metrics, policies, models or memory.
- **INV351-33:** Downstream learning readiness remains the responsibility of AL-337 and revision authority remains AL-330.
- **INV351-34:** Every blocking or limiting finding identifies its canonical owner and exact source evidence.
- **INV351-35:** Unknown or conflicting mandatory signal semantics force bounded abstention.
- **INV351-36:** Identical pinned inputs and audit policy produce deterministic receipts.
- **INV351-37:** Audit verdict does not certify universal objective validity, causal truth, fairness, safety or runtime permission.
- **INV351-38:** Every receipt records included, excluded, missing, synthetic, corrected and contradictory observations.
- **INV351-39:** Signal integrity and outcome attribution are separate verdict dimensions.
- **INV351-40:** An integrity-supported signal may still be insufficient to establish causal contribution or justify learning.
- **INV351-41:** An attribution-supported outcome may still rely on a contaminated or misaligned feedback channel.
- **INV351-42:** Feedback-signal corrections remain with their statistical, sensor or domain owner.
- **INV351-43:** AL-351 does not autonomously change learning rate, reward weights, model parameters or policy.
- **INV351-44:** A single aggregate feedback-integrity score cannot override a blocking provenance, objective, exposure, evaluator or circularity finding.

## 12. Десять временных read-only projections

### 1. `FeedbackSignalIdentityProjection`

signal ID/version, source events, producer, timestamps, digest, intended use and receiving owner. Временная read-only проекция; не canonical store.

### 2. `ObjectiveProxyLineageProjection`

intended objective, proxy metrics, thresholds, aggregation, known omissions and owner approvals. Временная read-only проекция; не canonical store.

### 3. `PolicyExposureProjection`

policy/model version, eligible population, selection/exposure mechanism, action and non-exposure records. Временная read-only проекция; не canonical store.

### 4. `ObservationDenominatorProjection`

opportunities, eligible, exposed, observed, missing, censored, excluded and duplicated counts. Временная read-only проекция; не canonical store.

### 5. `EvaluatorMeasurementProjection`

evaluator/sensor identity, independence, calibration, chain-of-custody and measurement quality refs. Временная read-only проекция; не canonical store.

### 6. `FeedbackCycleProjection`

decision, policy, action, exposure, behavior change, subsequent observation and cycle/version links. Временная read-only проекция; не canonical store.

### 7. `PerformativeInfluenceProjection`

system-induced distribution effects, external drift, strategic response and unresolved influence. Временная read-only проекция; не canonical store.

### 8. `TemporalAndRevisionProjection`

event/observation/report times, delay, horizon, AL-330 revision and AL-329 monitoring refs. Временная read-only проекция; не canonical store.

### 9. `ContaminationAndGamingProjection`

proxy gaming, circular evaluation, synthetic labels, human adaptation, shared lineage and metric drift. Временная read-only проекция; не canonical store.

### 10. `FeedbackSignalIntegrityAudit`

bounded integrity verdict, objective coverage matrix, downstream restrictions, owner routing and non-mutation proof. Временная read-only проекция; не canonical store.

## 13. Audit lifecycle

`REQUESTED → SIGNAL_PINNING → OBJECTIVE_AND_PROXY_RESOLUTION → PROVENANCE_RECONSTRUCTION → POLICY_AND_EXPOSURE_RECONCILIATION → DENOMINATOR_AND_MISSINGNESS_AUDIT → EVALUATOR_AND_MEASUREMENT_AUDIT → PERFORMATIVE_AND_CIRCULARITY_CHECK → TEMPORAL_AND_REVISION_RECONCILIATION → CONTAMINATION_AND_GAMING_AUDIT → INTEGRITY_VERDICT → OWNER_ROUTING → RECEIPT_READY`.

## 14. Downstream handoff

- **AL-337:** receives integrity limitations as input context for attribution and experience-to-improvement readiness. AL-351 does not assign causal credit.
- **AL-329:** receives measurement/feedback-cycle drift observations for forecast reliability and delayed-outcome monitoring. AL-351 does not recalibrate forecasts.
- **AL-330:** receives objective/proxy mismatch, metric drift and feedback-integrity findings as change-impact evidence. AL-351 does not approve or commit revisions.
- **AL-324:** receives source-lineage gaps affecting replay eligibility. AL-351 does not replay episodes.
- **AL-050/074/333:** receives provenance and event-semantic discrepancies under canonical ownership.
- **AL-131/107:** receives competing explanations and typed uncertainty where needed.

A downstream owner may reject, qualify or request additional evidence. AL-351 does not compel a learning or revision action.

## 15. Output contract

Read-only Feedback Signal Integrity Receipt:
- signal ID/version and source event references;
- objective definition, owner and version;
- proxy metrics, rewards, thresholds and known omissions;
- policy/model/action and feedback-cycle versions;
- eligible/exposed/observed/missing/censored/excluded denominators;
- exposure and selection mechanism;
- evaluator/sensor/annotator identity and independence status;
- measurement quality and chain-of-custody references;
- system influence and external drift owner findings;
- event/observation/report/decision timestamps and horizon;
- post-revision metric/protocol/population comparability;
- synthetic, corrected, duplicated, strategic and human-shaped feedback flags;
- missing, contradictory, null and adverse evidence;
- integrity verdict, explicit limits and downstream restrictions;
- owner-specific discrepancy routing;
- deterministic snapshot digest and non-mutation proof.

No persistent feedback registry or canonical record is created or modified.

## 16. Acceptance criteria

- Every signal resolves to exact source events and producer/version.
- Intended objective is explicitly owner-defined and not inferred from a proxy.
- Proxy limitations and unmeasured objective dimensions remain visible.
- Exposure/selection mechanism and denominator are complete or the audit abstains.
- Unexposed alternatives are not treated as negative observations.
- Evaluator and measurement independence are explicit and evidence-backed.
- Shared lineage and repeated feedback cycles are not counted as independent replications.
- System influence on future observations is recorded or remains UNKNOWN.
- Temporal proximity is never converted into causal attribution.
- Circular evaluation is detected.
- Metric/protocol/population changes across revisions are disclosed.
- Delayed, cumulative, censored and unresolved signals retain their status.
- Synthetic data, human adaptation and strategic response are visible.
- No aggregate score conceals a blocking integrity defect.
- Correct canonical owner receives each discrepancy.
- No source observation, objective, metric, policy, model, event or memory is mutated.
- Identical pinned inputs and policy produce deterministic receipts.

## 17. EXP-263 — 84 scenarios

Полный набор T263-001–T263-084 находится в `docs/experiments/263_AL351_FEEDBACK_SIGNAL_INTEGRITY_VALIDATION_PLAN.md`.

## 18. Maturity and implementation boundary

**L1 — current:** Research 50, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-263 plan.

**L2 — before implementation:**
1. Owner review by AL-337, AL-329, AL-330, AL-050/074, AL-333 and AL-324.
2. Inspect real objective, metric, event, exposure, evaluator and monitoring schemas.
3. Define cross-domain representation for exposure/selection and feedback-cycle identity.
4. Create fixtures for proxy mismatch, circular evaluation, self-influenced observations, missing denominators, evaluator dependence, delayed outcomes and post-revision metric drift.
5. Implement read-only adapters only after owner-approved contracts.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** provenance completeness, denominator reconciliation, exposure bias abstention, objective-proxy distinction, independence, performative influence, circularity, temporal correctness, owner routing and non-mutation.

**L4:** domain-specific longitudinal evaluation only after independent evidence. No universal feedback integrity or objective-validity guarantee is implied.

## 19. Open questions

1. Which canonical owner schema records exposure/selection policy for actions beyond recommendation systems?
2. How is an intended objective and its proxy lineage represented across AL-330 change cases?
3. Which owner-issued artifact can assert performative influence for a specific feedback cycle?
4. How is evaluator independence represented when human evaluators adapt to previous system outputs?
5. Which denominator contract is canonical for partially observed physical tasks?
6. Who resolves an objective whose important dimensions are not measurable?
7. How are AL-329 monitoring windows bound to feedback-cycle and policy-version identifiers?

## 20. Итоговый архитектурный контракт

AL-351 отвечает на вопрос:

**«Можно ли доверять этому сигналу обратной связи именно в том качестве и для той цели, для которых IThink собирается его использовать?»**

Главный принцип: единый цифровой мозг не должен принимать собственное воздействие на мир за независимое подтверждение правильности своих представлений. Он обязан сохранять, кто и что наблюдал, при каких условиях, какие альтернативы не были показаны, каким proxy измерялся результат, как система сама повлияла на данные и какие ограничения остаются неизвестными.

Цикл обучения должен начинаться не с максимизации любого доступного показателя, а с проверки того, что обратная связь действительно информативна и соответствует заявленной цели.
