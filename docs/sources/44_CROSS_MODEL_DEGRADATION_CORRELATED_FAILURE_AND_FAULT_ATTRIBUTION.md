# Research 44 — Cross-Model Degradation, Correlated Failure Signals & Fault Attribution

**Research ID:** 44  
**Target:** AL-AR04-345 — Cross-Model Degradation Attribution & Shared-Cause Diagnosis  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Transfer boundary:** research findings motivate a read-only diagnostic architecture; they do not prove that correlated model errors have one common cause.

## 1. Research question

When several models, predictors, estimators or explanation systems begin to disagree with observations or degrade together, how can a system distinguish:
- common upstream observation/sensor/source faults;
- shared data-distribution or environment changes;
- shared assumptions or dependencies;
- common evaluation/label pipeline defects;
- independent model-specific failures;
- correlated but causally unrelated anomalies;
- insufficient evidence for attribution?

## 2. Research sources

### 2.1 Group concept drift across multiple streams

Yu, H., Liu, W., Lu, J., Wen, Y., Luo, X. & Zhang, G. (2023). *Detecting group concept drift from multiple data streams*. Pattern Recognition, 134, 109113.  
DOI: https://doi.org/10.1016/j.patcog.2022.109113  
https://www.sciencedirect.com/science/article/pii/S0031320322005933

The paper studies group concept drift across multiple streams and develops a detection approach based on changes in error rates. It highlights that individually weak changes may become detectable when examined jointly.

**Architecture transfer:** cross-model/stream signals can be inspected jointly; aggregate patterns may expose weak shared change. AL-345 must retain per-stream/model residuals and cannot infer a shared cause from simultaneity alone.

**Limit:** the proposed method and evaluated settings do not provide a universal causal attribution engine.

### 2.2 Multiple signals for covariate and concept drift with delayed labels

Xu, Y. & Klabjan, D. (2021). *Concept Drift and Covariate Shift Detection Ensemble with Lagged Labels*. IEEE Big Data 2021.  
DOI: https://doi.org/10.1109/BigData52589.2021.9671279  
https://www.mccormick.northwestern.edu/research/deep-learning/documents/publications/drift_detection.pdf

The work uses multiple signals to detect different characteristics of data change and explicitly considers delayed arrival of labels. It addresses limitations of relying on a single error-rate signal or assuming immediate ground truth.

**Architecture transfer:** preserve heterogeneous diagnostic signals and label-arrival latency; distinguish leading indicators from confirmed outcome degradation.

**Limit:** a detector ensemble is not equivalent to independent evidence, and signal aggregation does not itself identify physical or semantic cause.

### 2.3 Analytical redundancy and residual-based fault diagnosis

*From Corrective to Predictive Maintenance—A Review of Maintenance Approaches for the Power Industry* (2023).  
https://pmc.ncbi.nlm.nih.gov/articles/PMC10346720/

The review describes analytical redundancy: estimate a process variable from a model and other variables, compare estimated and observed values, then analyze residuals. It distinguishes direct redundancy among correlated sensor outputs from temporal redundancy using sensor and actuator histories.

**Architecture transfer:** model portfolios can expose redundant relationships that help localize shared input or measurement failures. A residual is a diagnostic symptom, not a fault identity.

**Limit:** residual-based isolation depends on model correctness, observability, operating conditions and fault distinguishability.

### 2.4 Multi-model sensor fault detection and data reconciliation

*Multi-Model Sensor Fault Detection and Data Reconciliation: A Case Study with Glucose Concentration Sensors for Diabetes* (2019).  
https://pmc.ncbi.nlm.nih.gov/articles/PMC6707739/

The work discusses hard and soft sensor faults, including bias, drift and outliers, and uses multiple methods and model-based redundancy to detect faults and reconcile sensor signals. It notes that model uncertainty and process noise can obscure faults.

**Architecture transfer:** represent candidate sensor/source fault types separately; use multiple constraints and methods while retaining uncertainty and model limitations.

**Limit:** the case study is domain-specific; data reconciliation must not overwrite raw observations or silently substitute estimated values.

### 2.5 Correlated time series and limits of ordinary drift tests

Jourdan, N. (2023). *A Nearest Neighbor-Based Concept Drift Detection Strategy for Reliable Condition Monitoring*.  
https://openreview.net/pdf?id=KfgxnxTvp3

The paper highlights that industrial condition-monitoring streams can be strongly correlated and may violate IID assumptions used by many two-sample tests.

**Architecture transfer:** diagnostics must record temporal dependence, grouping, sampling design and autocorrelation; ordinary IID p-values cannot be assumed valid for correlated streams.

**Limit:** the proposed approach targets condition monitoring and is not a universal detector.

### 2.6 Distinguishing drift types and triangulating monitoring signals

Duckworth, C. et al. (2026). *Triangulating data, target and concept drift in machine learning deployed across healthcare: challenges for post-market surveillance and regulation*. BMJ Digital Health.  
https://pmc.ncbi.nlm.nih.gov/articles/PMC13875193/

The review distinguishes data, target and concept drift and emphasizes triangulating input, outcome and model-behavior signals. Performance deterioration alone does not identify which distributional component changed or establish its cause; unsupervised input drift alone cannot confirm concept drift without outcomes.

**Architecture transfer:** no single signal is sufficient. Keep input shift, target prevalence shift, conditional relationship change, calibration, outcome performance and source-quality observations separate.

**Limit:** healthcare surveillance context; specific regulatory conclusions are domain-bound.

### 2.7 Performance-aware drift detector overview

*From concept drift to model degradation: An overview on performance-aware drift detectors* (2022).  
https://www.sciencedirect.com/science/article/pii/S0950705122002854

The overview describes ensemble-based detectors and cautions that combining detectors does not guarantee better performance than individual methods.

**Architecture transfer:** ensemble agreement is not a proof of correctness. Calibrate each signal and test joint detector behavior; retain disagreements between detectors.

**Limit:** the review covers predictive-model drift detection, not general scientific model portfolios.

## 3. Synthesis into engineering constraints

1. Preserve model-specific residuals; never reduce the portfolio to one average error.
2. Distinguish simultaneous degradation from common-cause degradation.
3. Build dependency-aware clusters: shared sensors, sources, preprocessing, labels, features, assumptions, environments and code paths.
4. Distinguish common input shift from conditional/concept change and target prevalence shift.
5. Keep source/measurement faults separate from world-state change hypotheses.
6. Model delayed labels and incomplete outcome feedback explicitly.
7. Respect temporal autocorrelation and dependence between observations.
8. Treat residual patterns as evidence for diagnosis, not direct fault labels.
9. Use analytical redundancy only when its assumptions and observability conditions are declared.
10. Preserve raw observations; reconciled or estimated values are derived artifacts.
11. Maintain competing cause hypotheses and counterevidence.
12. A shared cause must have a dependency path or discriminating evidence; correlation alone is insufficient.
13. Distinguish a model-specific failure from a common upstream failure.
14. Avoid double-counting models that share training data, source lineage or evaluation pipelines.
15. Return INDETERMINATE when causes are not identifiable.
16. AL-345 emits diagnostic evidence and typed handoffs; AL-330 owns change control and revision lifecycle.

## 4. Architecture mapping

| Finding | AL-345 mechanism | Validation |
|---|---|---|
| Multi-stream/group drift | AL345.01–.08 | T257-001–012 |
| Residual and dependency topology | AL345.09–.16 | T257-013–024 |
| Common-cause hypotheses | AL345.17–.24 | T257-025–048 |
| Dependence, lag and signal quality | AL345.25–.30 | T257-049–060 |
| Diagnosis report and handoffs | AL345.31–.36 | T257-061–084 |

## 5. Existing-owner boundaries

- AL-095 owns prediction-error decomposition, surprise, anomaly interpretation and model revision signals.
- AL-147 owns partially observable world state and belief-state management.
- AL-176 owns Bayesian online change-point detection and run-length posterior.
- AL-217 owns causal mechanism change diagnosis and nonstationary causal model evolution.
- AL-329 owns forecast reliability surveillance and degradation governance.
- AL-330 owns change request, model/knowledge revision lifecycle, impact closure, candidate validation, approvals, commit preparation and post-change verification.
- AL-065 owns canonical validity/dependency graph impact propagation and safe retirement.
- AL-344 owns task-scoped model portfolio coverage and typed model relations.
- AL-340 owns claim/source provenance continuity.
- AL-345 only correlates diagnostic signals across a declared model portfolio, attributes candidate shared failure domains with dependency-aware evidence, and emits typed diagnostic handoffs. It does not own any detector, belief update, causal adjudication or model revision.

## 6. Open questions

- Which model owners can expose residuals and monitoring contracts in a common typed envelope?
- How should residuals be normalized when units and loss functions differ?
- How can common-cause candidates be distinguished when the dependency graph is incomplete?
- Which temporal-dependence tests are valid for each data-generating process?
- How should delayed and selectively observed labels affect attribution?
- How to estimate dependence between model errors without treating model count as independent evidence?
- What minimum discriminating observation is required before a cause hypothesis can be promoted?
- How to handle simultaneous environmental and sensor changes?

## 7. References

1. Yu et al. (2023), group concept drift: https://doi.org/10.1016/j.patcog.2022.109113
2. Xu & Klabjan (2021), multiple signals and lagged labels: https://doi.org/10.1109/BigData52589.2021.9671279
3. Predictive maintenance and analytical redundancy review (2023): https://pmc.ncbi.nlm.nih.gov/articles/PMC10346720/
4. Multi-model sensor fault detection and reconciliation (2019): https://pmc.ncbi.nlm.nih.gov/articles/PMC6707739/
5. Jourdan (2023), correlated condition-monitoring streams: https://openreview.net/pdf?id=KfgxnxTvp3
6. Duckworth et al. (2026), triangulating drift types: https://pmc.ncbi.nlm.nih.gov/articles/PMC13875193/
7. Performance-aware drift detector overview (2022): https://doi.org/10.1016/j.knosys.2022.108826
