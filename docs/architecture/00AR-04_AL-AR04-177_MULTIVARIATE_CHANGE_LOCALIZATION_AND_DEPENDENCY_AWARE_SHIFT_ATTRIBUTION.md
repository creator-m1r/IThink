# AL-AR04-177 — Multivariate Change Localization and Dependency-Aware Shift Attribution
**Версия:** 1.0  
**Статус:** L1 — архитектурная спецификация; реализация и эмпирическая проверка не заявляются.

**Algorithm ID:** AL-AR04-177  
**Name:** MultivariateChangeLocalizationAndDependencyAwareShiftAttribution  
**Version:** 1.0  
**Date:** 2026-12-16  
**Maturity:** L1 — detailed specification; no implementation or experiment is claimed by this document.  
**Runtime family:** IThink Unified Mind / AGI Runtime, §96 (proposed by this specification).  
**Primary input:** versioned multivariate observations and candidate statistical-change evidence from AL-176 or another explicitly identified detector.  
**Primary output:** a versioned localization report describing which channels, channel groups, dependency relations, and derived features changed, with evidence, alternatives, uncertainty, and unresolved attribution.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. This specification is additive. It does not replace AL-176, AL-130, AL-146, AL-149, AL-150, AL-166, AL-175, or any source algorithm.

---

## 1. Purpose and problem statement

AL-176 maintains online Bayesian run-length beliefs for a specified observation model. Its reference implementation is univariate Gaussian mean-change detection. Real systems, however, expose multiple measured channels whose values may be dependent: temperatures, pressures, motor currents, vibration bands, flow rates, timing signals, derived features, and environmental measurements.

When a multivariate detector reports a candidate change, a downstream system needs to determine **where the statistical evidence is concentrated** without confusing:
- a changed channel with a channel that merely correlates with it;
- a changed marginal distribution with a changed dependency structure;
- a common-cause response with several independent causes;
- a sensor/calibration change with a physical-process change;
- a statistical contribution with causal responsibility;
- an observed channel with a derived feature that reuses the same source data.

AL-177 addresses localization and dependency-aware evidence attribution. It does not itself establish that a change occurred, identify its physical cause, or authorize an action.

## 2. Scope and non-goals

### 2.1 In scope

1. Validate a multivariate observation contract, channel identity, units, frames, sampling, timestamps, calibration, and provenance.
2. Consume one or more candidate intervals or posterior change evidence from AL-176 or a separately named detector.
3. Compare pre-change, transition, and post-change windows without leaking future observations into an online decision.
4. Assess marginal changes per channel and group.
5. Assess changes in cross-channel dependence, conditional relationships, covariance/correlation structure, and lagged relationships.
6. Localize evidence to channels, groups, and dependency edges.
7. Distinguish direct measurement evidence from derived-feature evidence and prevent double counting.
8. Represent shared-source, common-cause, confounding, missing-channel, and unidentifiable cases.
9. Produce ranked *statistical contribution hypotheses* with uncertainty and alternative explanations.
10. Support delayed labels, delayed physical outcomes, replay, and retrospective revision while preserving the original online result.

### 2.2 Explicit non-goals

- No replacement for AL-176 change-point detection or posterior run-length inference.
- No claim that a channel contribution is a causal effect.
- No physical root-cause diagnosis; hand off candidate mechanisms to AL-130 and relevant domain models.
- No semantic event segmentation; hand off to AL-149/150.
- No sensor calibration; hand off to AL-173 and AL-166.
- No physical contact attribution; hand off to AL-175 where applicable.
- No automatic retraining, parameter adaptation, control change, machine command, or production intervention.
- No assumption that Gaussianity, linearity, stationarity, complete observation, or channel independence holds.
- No conversion of missing data into zero, no silent imputation, and no silent deletion of inconvenient channels.

## 3. Inputs and typed records

### 3.1 MultivariateObservation

Required fields:
- `stream_id`, `observation_id`, `sequence_id`;
- `event_time`, `ingestion_time`, and `process_time` when available;
- `channel_id`, `value`, `unit`, `measurement_frame`;
- `measurement_status`: OBSERVED, CENSORED, SATURATED, MISSING, INVALID, or DERIVED;
- `sensor_id`, `sensor_version`, `calibration_id`;
- `source_artifact_id`, `provenance_chain_id`;
- `uncertainty_record` and `quality_flags`.

A vector observation is a collection of channel records sharing a declared synchronization policy. A partially observed vector remains partially observed; it is not silently made complete.

### 3.2 ChannelContract

For each channel:
- semantic label and physical quantity, if known;
- value type, unit, frame, scale, valid range and quantization;
- sampling policy, expected cadence and allowed jitter;
- sensor and calibration lineage;
- direct/derived status and exact parent channel IDs;
- known physical or computational dependencies, with evidence source;
- validity interval and version.

Unknown semantics are represented as UNKNOWN, not inferred from a convenient label.

### 3.3 ChangeEvidence

A detector-produced record containing:
- detector ID/version and model ID/version;
- candidate interval or posterior over boundary time;
- score/probability and its exact interpretation;
- calibration status and threshold policy;
- detector assumptions and known blind spots;
- source observation range and replay identifier.

A posterior probability, likelihood ratio, p-value, anomaly score, and heuristic score are distinct types and must never be interchanged.

### 3.4 WindowDefinition

Defines baseline, transition, and comparison windows using event time and explicit inclusion rules. The record includes window selection rationale, overlap policy, minimum effective sample size, censoring/missingness policy, and whether the result is online or retrospective.

### 3.5 LocalizationReport

Contains:
- report ID, stream ID, version, and timestamp;
- input provenance and model versions;
- per-channel marginal evidence;
- per-group evidence;
- dependency/relationship evidence;
- shared-source and double-counting audit;
- uncertainty, alternatives, and unresolved states;
- multiplicity policy and correction details;
- limitations, reproducibility data, and typed handoffs.

## 4. Core reasoning model

AL-177 maintains distinct evidence layers:

1. **Marginal layer:** did the distribution of an individual channel change?
2. **Joint layer:** did the joint distribution of a declared channel group change?
3. **Dependency layer:** did pairwise or conditional dependence change?
4. **Temporal layer:** did lagged relationships, cross-correlation, or dynamic dependence change?
5. **Measurement layer:** can the apparent shift be explained by sensor, calibration, sampling, clock, unit, or preprocessing changes?
6. **Provenance layer:** do several channels or features reuse one underlying source?
7. **Attribution layer:** which statistical explanations remain compatible with evidence?

A channel can be stable marginally while its dependency with another channel changes. Conversely, several marginal channels can shift together while their dependency structure remains stable. These cases must be represented separately.

No single scalar ranking may erase the evidence layers. Any aggregate score must disclose its formula, normalization, assumptions, and sensitivity.

## 5. Detailed procedure

### Phase A — Establish identity and observation integrity

**AL177-01. Register the localization task.** Create an immutable task ID; record the question, stream, target interval, intended use, online/retrospective mode, and requesting runtime component.

**AL177-02. Bind detector evidence.** Verify that every ChangeEvidence record names a detector, model version, observation range, score semantics, and calibration status. If no detector evidence exists, mark the task as exploratory distribution comparison, not confirmed change localization.

**AL177-03. Resolve stream identity.** Verify stream ID, sequence continuity, source identity, and replay identity. Similar channel names do not prove that records belong to the same physical stream.

**AL177-04. Validate time bases.** Separate event time, process time, and ingestion time. Detect clock drift, reordering, duplicated deliveries, and latency. Do not repair ordering without a versioned replay.

**AL177-05. Validate channel contracts.** Check units, frames, data types, ranges, quantization, sampling cadence, sensor identity, calibration, and validity intervals.

**AL177-06. Preserve missingness and quality states.** Distinguish missing, censored, saturated, invalid, delayed, and unobserved values. Record the missingness mechanism as known, suspected, or unknown.

**AL177-07. Resolve derived-feature lineage.** Trace every derived channel to parent channels, transformations, parameters, and source records. Build a directed provenance graph; detect duplicate or overlapping evidence.

**AL177-08. Check measurement-regime changes.** Compare sensor, firmware, calibration, mounting, preprocessing, unit conversion, sampling, and clock versions across windows. If a measurement change can explain the signal, retain it as a competing explanation.

### Phase B — Define valid comparison windows

**AL177-09. Define baseline window.** Select pre-candidate observations using only information permitted by the declared mode. Store exact event-time bounds and inclusion criteria.

**AL177-10. Define transition window.** Preserve observations around the candidate boundary. Do not force a single exact boundary if detector evidence is distributed over time.

**AL177-11. Define post-change window.** In online mode, use only observations available at decision time. In retrospective mode, label future data explicitly and never rewrite the original online record.

**AL177-12. Check effective sample support.** Calculate valid sample counts, temporal coverage, missingness, autocorrelation implications, and effective sample size where a justified estimator exists. Insufficient support yields INSUFFICIENT_EVIDENCE.

**AL177-13. Check comparability.** Verify compatible operating context, channel contracts, sampling policy, and measurement regime. If incompatible, split the comparison or return NOT_COMPARABLE.

**AL177-14. Freeze the analysis plan.** Record selected channels, groups, estimators, hypotheses, thresholds, multiplicity policy, and exclusions before examining final comparison results. Post-hoc changes require a new analysis version.

### Phase C — Channel-wise marginal localization

**AL177-15. Construct per-channel baseline summaries.** Use estimator families suitable to the data type: continuous, count, binary, ordinal, circular, censored, or event-time. Record assumptions and robust alternatives.

**AL177-16. Construct per-channel comparison summaries.** Apply the same declared estimator and preprocessing to transition/post windows. Preserve raw and transformed summaries separately.

**AL177-17. Evaluate location changes.** Test or estimate changes in mean, median, quantiles, rate, or other domain-appropriate location parameters. Do not treat these as interchangeable.

**AL177-18. Evaluate scale and shape changes.** Assess variance, dispersion, tail behavior, skewness, multimodality, and distributional distance where sample support permits.

**AL177-19. Evaluate channel-specific uncertainty.** Produce effect-size intervals, posterior summaries, bootstrap intervals, or another declared uncertainty measure. Do not report only a binary changed/unchanged label.

**AL177-20. Check estimator adequacy.** Diagnose outliers, heavy tails, autocorrelation, heteroscedasticity, censoring, and sample-size sensitivity. If assumptions fail, mark the estimator as inadequate and preserve alternative estimates.

### Phase D — Joint and dependency localization

**AL177-21. Construct valid channel groups.** Group channels by explicit physical, functional, temporal, or statistical rationale. Preserve group membership version and evidence; do not infer physical coupling solely from correlation.

**AL177-22. Evaluate joint-distribution change.** Where data and sample size permit, compare multivariate distributions using a declared method. State dimensionality limits and regularization.

**AL177-23. Evaluate covariance and correlation change.** Compare covariance/correlation structures with uncertainty and account for scale changes. Correlation is not causation and can change because marginal variances change.

**AL177-24. Evaluate conditional dependence.** Where justified, compare conditional relationships while recording conditioning variables, graph assumptions, sample support, and sensitivity to omitted variables.

**AL177-25. Evaluate lagged dependence.** Examine declared lag ranges, temporal resolution, and stationarity assumptions. A lag association does not establish direction of causation.

**AL177-26. Separate marginal from dependency evidence.** Produce independent records for marginal shift, joint shift, and dependency shift. A single channel ranking cannot substitute for these records.

**AL177-27. Localize sparse versus distributed changes.** Compare hypotheses in which a small subset of channels changed against hypotheses of broad coordinated change. Report the sparsity assumption and sensitivity; do not force a sparse answer.

**AL177-28. Detect shared-source effects.** Use provenance and dependency evidence to identify channels that may reflect the same underlying sensor, derived feature, or upstream signal. Prevent duplicate evidence from being counted as independent replication.

### Phase E — Attribution, uncertainty, and validation

**AL177-29. Generate statistical contribution hypotheses.** Form candidate explanations such as isolated marginal shift, coordinated common shift, dependency-only shift, measurement-regime shift, mixed shift, or unresolved shift. Each hypothesis must identify supporting and contradicting evidence.

**AL177-30. Distinguish contribution from cause.** Label all channel rankings as statistical localization/contribution unless a separate causal identification design supports a causal claim. Correlation, temporal order, and detector importance alone are insufficient.

**AL177-31. Apply multiplicity control.** Record the family of tested channels/edges, dependence assumptions, selected correction or hierarchical procedure, and adjusted/unadjusted results. If no defensible family is defined, report exploratory status.

**AL177-32. Test localization stability.** Repeat the analysis under declared window perturbations, reasonable estimator alternatives, channel subsets, and missingness treatments. Report rank reversals and unstable conclusions.

**AL177-33. Compare competing measurement explanations.** Evaluate calibration changes, sensor replacement, drift, saturation, clock changes, preprocessing changes, and environmental confounding before attributing the shift to the physical process.

**AL177-34. Validate with holdout or replay.** Use a separately reserved time segment, later observations, deterministic replay, or independent data source where available. Do not use the same observations as both unrestricted selection and independent validation.

**AL177-35. Produce typed handoffs and close the task.** Publish report, provenance, uncertainty, unresolved hypotheses, and limitations. Route physical root-cause candidates to AL-130/domain models; calibration questions to AL-173/166; event semantics to AL-149/150; causal questions to the relevant causal-identification procedure. No action authorization is produced.

## 6. Output states

Permitted report statuses:
- LOCALIZED_STATISTICAL_EVIDENCE;
- DISTRIBUTED_STATISTICAL_EVIDENCE;
- DEPENDENCY_SHIFT_ONLY;
- MEASUREMENT_REGIME_CONFOUND;
- MIXED_EVIDENCE;
- INSUFFICIENT_EVIDENCE;
- NOT_COMPARABLE;
- MODEL_INADEQUATE;
- UNIDENTIFIABLE;
- EXPLORATORY_ONLY;
- VALIDATION_PENDING.

Each status includes a reason and evidence references. Absence of detected evidence is not proof of no change. An unresolved result is a valid outcome.

## 7. Failure handling and recovery

1. **Channel identity mismatch:** stop the affected comparison; preserve records; request identity resolution; do not merge by label.
2. **Unit/frame mismatch:** quarantine incompatible values; use an explicitly validated conversion or return NOT_COMPARABLE.
3. **Clock drift or out-of-order data:** freeze the current result; create a replay version after time-base correction; retain the original result.
4. **Calibration change:** split measurement regimes; route to AL-173; do not call the shift physical.
5. **Insufficient samples:** return INSUFFICIENT_EVIDENCE; request more observations only through authorized acquisition.
6. **High missingness:** report missingness pattern and sensitivity; do not silently impute.
7. **Heavy-tailed/outlier contamination:** compare robust and non-robust estimators; retain disagreement.
8. **High dimensionality:** disclose rank deficiency, regularization, and computational approximation; return MODEL_INADEQUATE if the result is not defensible.
9. **Strong channel dependence:** use a method that accounts for dependence or explicitly label the independence-based result invalid.
10. **Multiple testing not controlled:** label exploratory; do not present unadjusted channel ranks as confirmatory.
11. **Derived features duplicate parents:** collapse neither the records nor their history; prevent double counting and preserve lineage.
12. **Conflicting estimators:** retain both, inspect assumptions and sensitivity, and return MIXED_EVIDENCE or MODEL_INADEQUATE.
13. **Window selection changes conclusion:** mark localization unstable and report all tested windows.
14. **Delayed labels/outcomes:** append a retrospective validation record; never overwrite the initial online state.
15. **No identifiable cause:** report UNIDENTIFIABLE and hand off only the evidence needed by a separately specified causal procedure.
16. **Resource exhaustion:** checkpoint exact state, pending channels, window bounds, and processed observation IDs; resume deterministically.
17. **Duplicate observation delivery:** enforce idempotency by immutable observation ID.
18. **Model or schema version changes:** start a new report version and perform impact analysis.
19. **Validation failure:** downgrade status; preserve failed validation and do not silently select a more favorable estimator.
20. **External action requested:** refuse to treat localization as authorization; route through the runtime's independent safety/governance controls.

## 8. Invariants

1. A report belongs to exactly one stream identity and declared analysis version.
2. Every input observation retains immutable provenance.
3. Event, process, and ingestion times remain distinct.
4. Channel labels do not establish channel identity.
5. Units and frames are explicit or UNKNOWN.
6. Missing is never zero by default.
7. Censored and saturated values are not ordinary observations.
8. Derived channels retain parent lineage.
9. Shared-source observations are not independent replications by default.
10. Detector evidence retains its original score semantics.
11. AL-177 does not reinterpret posterior probability as a p-value.
12. A candidate boundary is not automatically a confirmed change.
13. Baseline, transition, and post windows are explicitly versioned.
14. Online results do not use future observations.
15. Retrospective revisions do not overwrite online records.
16. Insufficient effective sample support remains visible.
17. Non-comparable measurement regimes are not pooled silently.
18. Marginal evidence and dependency evidence are separate.
19. Covariance change and correlation change are separately identified.
20. Correlation is not causal attribution.
21. Conditional dependence records name conditioning assumptions.
22. Lagged association does not establish causal direction.
23. Sparse-change assumptions are disclosed.
24. Distributed-change hypotheses remain available.
25. Multiplicity policy is recorded before confirmatory interpretation.
26. Exploratory and confirmatory results are labeled differently.
27. Effect sizes and uncertainty accompany channel evidence.
28. Robust and conventional estimator disagreement is preserved.
29. Outlier evidence does not automatically imply a regime change.
30. Sensor/calibration/clock/preprocessing changes are competing explanations.
31. Statistical localization is not physical root-cause diagnosis.
32. Statistical contribution is not causal responsibility.
33. A ranking does not erase alternative hypotheses.
34. Unstable localization remains unstable.
35. Failed validation is retained.
36. Holdout data are not used for unrestricted model selection.
37. Every approximation declares its error/limitation.
38. Every pruning or feature selection operation is auditable.
39. No missing channel is silently excluded from the report.
40. Channel groups have explicit rationale and version.
41. No inferred physical coupling is promoted from correlation alone.
42. A change in one channel does not prove a change in its correlated channels.
43. A stable marginal does not rule out a dependency shift.
44. A joint shift does not imply every channel changed independently.
45. No result automatically changes the World Model.
46. No result automatically retrains a production model.
47. No result authorizes a machine command or external action.
48. Handoffs preserve schema and model versions.
49. Replays are deterministic under the same inputs and versions.
50. Duplicate delivery is idempotent.
51. Resource interruption preserves pending work and exact progress.
52. Report status has an explicit reason.
53. UNKNOWN, UNIDENTIFIABLE, and INSUFFICIENT_EVIDENCE are valid outputs.
54. No causal mechanism is invented to fill an explanatory gap.
55. The algorithm is a function within one Cognitive Identity, not an independent agent.
56. Internal workers share the same task identity and versioned Working State.
57. Changes to analysis plan create a new report version.
58. Source citations and evidence links remain attached to derived claims.
59. L1 specification does not imply implementation, empirical success, or production readiness.
60. No result of AL-177 is evidence of consciousness or AGI by itself.

## 9. Planned experiments

All experiments below are planned, not completed.

### Synthetic controlled experiments
- **EXP-177-01:** one-channel mean shift, all other channels stable; test localization specificity.
- **EXP-177-02:** coordinated mean shift across a declared group; test distributed evidence.
- **EXP-177-03:** covariance-only change with stable marginal means.
- **EXP-177-04:** correlation change caused by variance change; verify separate reporting.
- **EXP-177-05:** dependency-only change in a lagged bivariate process.
- **EXP-177-06:** common-source correlated channels; test duplicate-evidence prevention.
- **EXP-177-07:** derived channel duplicates a parent transformation; verify lineage audit.
- **EXP-177-08:** sparse versus dense shifts with varying signal-to-noise ratios.
- **EXP-177-09:** one outlier without persistent change.
- **EXP-177-10:** heavy-tailed stable stream.
- **EXP-177-11:** gradual drift versus abrupt shift.
- **EXP-177-12:** missing completely at random versus structured missingness.
- **EXP-177-13:** censoring and sensor saturation.
- **EXP-177-14:** irregular sampling and clock jitter.
- **EXP-177-15:** sensor calibration change with stable physical latent process.

### Statistical and methodological experiments
- **EXP-177-16:** marginal tests under autocorrelation.
- **EXP-177-17:** multivariate distance methods under high dimensionality.
- **EXP-177-18:** covariance estimation under small sample support.
- **EXP-177-19:** conditional dependence under omitted-variable confounding.
- **EXP-177-20:** lag selection sensitivity and temporal aliasing.
- **EXP-177-21:** multiple-testing correction under dependent channels.
- **EXP-177-22:** window perturbation and localization rank stability.
- **EXP-177-23:** robust versus conventional estimator disagreement.
- **EXP-177-24:** selection bias from using the same data for discovery and validation.
- **EXP-177-25:** delayed labels and retrospective report revision.
- **EXP-177-26:** detector uncertainty propagation from AL-176.
- **EXP-177-27:** false candidate input and no-change localization.
- **EXP-177-28:** comparison of exploratory and confirmatory reporting.

### Engineering and runtime experiments
- **EXP-177-29:** 4, 16, 64, and 256 channels with controlled dependency graphs.
- **EXP-177-30:** memory/time scaling for streaming updates and window recomputation.
- **EXP-177-31:** deterministic checkpoint/resume after partial channel processing.
- **EXP-177-32:** replay equivalence across compiler and hardware targets.
- **EXP-177-33:** schema and calibration version change during a stream.
- **EXP-177-34:** provenance graph with overlapping derived features.
- **EXP-177-35:** independent implementation and cross-language conformance.

## 10. Metrics and acceptance criteria

Report at least:
- per-channel localization precision/recall under a declared ground-truth mapping;
- false localization rate per stream/window;
- missed changed-channel rate;
- localization set size and coverage;
- effect-size estimation error;
- uncertainty interval coverage;
- dependency-edge precision/recall;
- covariance/dependency estimation error where ground truth exists;
- robustness under missingness, contamination, and autocorrelation;
- rank stability under window and estimator perturbations;
- false discovery rate under the declared testing family;
- duplicate-evidence rate;
- calibration-confound detection rate;
- online latency and memory use;
- deterministic replay equivalence;
- percentage of reports correctly abstaining when evidence is insufficient.

Acceptance requires predefined thresholds per dataset and task. No universal numeric threshold is asserted here. A detector cannot be declared superior by localization F1 alone if false discoveries, delay, uncertainty calibration, or resource cost exceed the task's declared limits.

## 11. Runtime integration and boundaries

- **AL-176:** supplies candidate change evidence and posterior/run-length context. AL-177 consumes it; it does not duplicate its detector.
- **AL-146:** uncertainty, calibration, and drift monitoring. AL-177 consumes relevant calibration records and returns localization uncertainty.
- **AL-166 / AL-173:** temporal measurement integrity and sensor/actuator calibration. Apparent measurement-regime changes are routed to these owners.
- **AL-149 / AL-150:** event identity and semantic event segmentation. Statistical boundaries are not semantic boundaries.
- **AL-130:** diagnosis and causal/root-cause investigation. AL-177 supplies ranked statistical evidence and alternatives, not causes.
- **AL-175:** contact-mediated object-state transition graph. AL-177 may supply sensor-channel evidence but does not replace object/contact attribution.
- **AL-136 / AL-108:** remain owners of World State. AL-177 cannot mutate World State directly.
- **AL-15 / governance and safety runtime:** retain decision, action, and authorization responsibilities.

Runtime flow:

`Multivariate observations → integrity/provenance audit → AL-176 candidate evidence → window contract → marginal localization → joint/dependency localization → competing statistical hypotheses → multiplicity/sensitivity/validation → versioned LocalizationReport → typed handoff`

The report is an evidence artifact, not a command.

## 12. Scientific basis and evidence limits

1. **Wu, D., Gundimeda, S., Mou, S. & Quinn, C. (2024).** *Unsupervised Change Point Detection in Multivariate Time Series*. Proceedings of AISTATS 2024, PMLR 238, 3844–3852. https://proceedings.mlr.press/v238/wu24g.html. Supports unsupervised multivariate segmentation with distributional segment comparison and minimum-description-length reasoning. It is an offline segmentation approach, not this online localization procedure.
2. **Lukats, D., Zielinski, O., Hahn, A. & Stahl, F. (2024/2025).** *A benchmark and survey of fully unsupervised concept drift detectors on real-world data streams*. International Journal of Data Science and Analytics. https://doi.org/10.1007/s41060-024-00620-y. Reviews and benchmarks unsupervised detectors on real streams; highlights that ground-truth labels are often unavailable and that detector rankings depend on evaluation metrics. It does not establish a universal best detector.
3. **Correia, L. et al. (2024).** *Online model-based anomaly detection in multivariate time series: Taxonomy, survey, research challenges and future directions*. Engineering Applications of Artificial Intelligence, 138, 109323. https://doi.org/10.1016/j.engappai.2024.109323. Supports the engineering relevance of multivariate online monitoring and the need to distinguish training/inference and online/offline settings.
4. **Bardwell, L. et al. (2024).** *One or two things we know about concept drift—a survey on monitoring in evolving environments. Part A: detecting concept drift*. Frontiers in Artificial Intelligence. https://doi.org/10.3389/frai.2024.1330257. Provides a formal survey of unsupervised drift detection, assumptions, and evaluation strategies.
5. **Bardwell, L. et al. (2024).** *One or two things we know about concept drift—a survey on monitoring in evolving environments. Part B: locating and explaining concept drift*. Frontiers in Artificial Intelligence. https://doi.org/10.3389/frai.2024.1330258. Directly motivates separating detection from localization and explanation; its surveyed methods do not justify causal claims from statistical localization alone.
6. **Zhang, X. & Chen, Z. (2026).** *Online Change-Point Detection in Vector Autoregressive Models: A Score-Driven Bayesian Approach*. Entropy, 28(11), 1227. https://doi.org/10.3390/e28111227. Presents a multivariate VAR Bayesian online detector with time-varying autoregressive and covariance parameters. It is a specific model under stated assumptions, not a general solution for arbitrary channel types or physical causation.
7. **Tsaknaki, I.-Y., Lillo, F. & Mazzarisi, P. (2025).** *Bayesian autoregressive online change-point detection with time-varying parameters*. Communications in Nonlinear Science and Numerical Simulation, 142, 108500. https://doi.org/10.1016/j.cnsns.2024.108500. Supports modeling temporal dependence and time-varying parameters in online change detection; the cited model is not a general multivariate localization method.

### Evidence classification

- **Established by cited research:** multivariate change detection, unsupervised drift detection, localization/explanation as distinct tasks, and dependence-aware time-series models are active research areas with explicit assumptions and evaluation limits.
- **Design synthesis in AL-177:** the layered separation of marginal, joint, dependency, measurement, provenance, and attribution evidence; the record contracts; the handoff boundaries; and the invariant set are IThink design requirements, not claims that one published paper validated the complete algorithm.
- **Not established:** universal causal attribution, universal performance superiority, real-world performance of AL-177, or any consciousness/AGI claim.

## 13. Implementation plan (not yet implemented)

Implementation must begin only after review of existing C++ architecture, build conventions, test harness, and source ownership. The first implementation milestone should be a deterministic, low-dimensional reference evaluator with:
1. immutable typed channel and observation records;
2. provenance DAG and duplicate-source detection;
3. fixed pre/post window comparison;
4. marginal mean/scale/distribution summaries for explicitly supported data types;
5. separate covariance/dependency report for supported continuous data;
6. missingness and calibration-regime checks;
7. explicit insufficient-evidence and model-inadequate states;
8. deterministic serialization and replay;
9. synthetic fixtures for each failure mode;
10. no automatic action or production adaptation.

Do not claim multivariate, robust, online, or causal capability until each is separately implemented and tested. A future extension may add streaming incremental statistics, robust heavy-tail models, mixed data types, conditional dependence, and online multiplicity control as distinct validated milestones.

## 14. Change history

- **1.0 — 2026-12-16:** initial L1 specification. Defined multivariate localization after detector candidate generation; separated marginal, joint, dependency, temporal, measurement, provenance, and attribution evidence; specified 35 procedures, 60 invariants, 35 planned experiments, metrics, recovery behavior, runtime boundaries, and scientific evidence limits. No implementation or experiment is claimed.
