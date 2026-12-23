# Research 83 — Adaptive Policies, Sequential Decisions, As-Of Information and Revision Integrity

**Purpose:** scientific and methodological grounding for AL-AR04-384.  
**Status:** curated research dossier; sources support specific methodological distinctions, not a universal policy-update algorithm.  
**Transfer boundary:** much of the causal literature uses clinical/epidemiological examples. Transfer to engineering control, robotics, organizational processes or digital agents requires domain-specific validation.

## 1. Adaptive treatment strategies are sequences of decision rules

### 1.1 Murphy, S. A. (2003) — Optimal dynamic treatment regimes
Murphy, S. A. (2003). *Optimal Dynamic Treatment Regimes*. Journal of the Royal Statistical Society: Series B, 65(2), 331–355.
- https://doi.org/10.1111/1467-9868.00389

Dynamic treatment regimes are sequences of decision rules mapping evolving histories/covariates to treatment choices. This supports representing an adaptive policy as a versioned mapping from a decision-time information state to a next action, rather than as a static action bundle.

**Limit:** optimality depends on the specified objective, data, assumptions, candidate action set and target population. The paper does not authorize automatic policy changes.

### 1.2 Lavori & Dawson (2000) — Sequential causal inference for adaptive strategies
Lavori, P. W., & Dawson, R. (2000). *A design for testing clinical strategies: biased adaptive within-subject allocation*. Journal of the Royal Statistical Society: Series A, 163(1), 29–38.
- https://doi.org/10.1111/1467-985X.001ಿಗಾಗಿ

Lavori, P. W., & Dawson, R. (2008). *Sequential causal inference: Application to randomized trials of adaptive treatment strategies*. Clinical Trials, 5(4), 348–361.
- https://doi.org/10.1177/1740774508095133
- https://pmc.ncbi.nlm.nih.gov/articles/PMC2723128/

The 2008 paper formalizes adaptive strategies as sequences of treatment decisions and studies sequential randomization and strategy comparisons. It supports preserving decision points and the history available at each stage.

**Limit:** the trial design and estimator assumptions are specific; it does not imply every observational adaptive trajectory is identifiable.

## 2. Time-varying treatment, confounding and longitudinal history

### 2.1 Hernán & Robins — Causal Inference: What If
Hernán, M. A., & Robins, J. M. *Causal Inference: What If* (2020; online edition).
- https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/

The text explains time-varying treatments, time-varying confounders affected by prior treatment, target trial emulation and g-methods. Ordinary adjustment can be biased when a time-varying covariate both predicts later treatment/outcome and is affected by earlier treatment. AL-384 therefore audits whether evaluation claims preserve sequential assumptions and histories rather than assuming a complete log solves confounding.

**Limit:** AL-384 does not implement the g-formula, inverse probability weighting, g-estimation or target-trial emulation.

### 2.2 Methods in causal inference, Part 2 (2024)
*Methods in causal inference. Part 2: Interaction, mediation, and time-varying treatments.* Evolutionary Human Sciences (2024).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11588565/
- https://www.cambridge.org/core/journals/evolutionary-human-sciences/article/methods-in-causal-inference-part-2-interaction-mediation-and-timevarying-treatments/D7FD95D3ED64FE0FBBEC37AC6CEAFBC1

The tutorial emphasizes defining the counterfactual contrast, treatment sequence, scale and target population, and explains sequential exchangeability and specialized estimators for multiple sequential exposures. It supports pinning estimand and policy identity across revision/evaluation cycles.

**Limit:** a clear estimand does not guarantee identification, positivity or adequate measurement.

### 2.3 Informatively timed treatments (2026)
Oganisian, A. (2026). *Considerations for Estimating Causal Effects of Informatively Timed Treatments*.
- https://pubmed.ncbi.nlm.nih.gov/41505726/
- https://pmc.ncbi.nlm.nih.gov/articles/PMC12851548/

This work formalizes settings where decision timing itself varies informatively and waiting times between successive treatments may be time-varying confounders. It supports preserving decision intervals and distinguishing event-triggered from fixed-cadence decisions.

**Limit:** this is a specific causal-inference problem; not every variable interval is confounding, and the relevant model must be justified for the domain.

## 3. As-of information and temporal leakage

### 3.1 Bitemporal and event-time distinctions
Temporal databases distinguish valid time (when a fact applies in the modeled world) from transaction time (when it is represented in the database). Streaming systems further distinguish event time from processing/ingestion time and must handle late/out-of-order events.
- Snodgrass, R. T. (1999). *Developing Time-Oriented Database Applications in SQL*. Morgan Kaufmann.
- https://www2.cs.arizona.edu/~rts/tdbbook.pdf
- Apache Flink documentation, *Timely Stream Processing* and event time/watermarks:
  https://nightlies.apache.org/flink/flink-docs-stable/docs/concepts/time/

These concepts support AL-384's separate fields for valid/event/observation/availability/ingestion/decision times. A historical fact's timestamp does not prove it was available to a particular decision process.

**Limit:** database and stream-processing time semantics are infrastructure concepts; they do not establish causal identification or reliable clock synchronization.

### 3.2 Leakage in temporal prediction/evaluation
Temporal prediction and longitudinal causal analysis can be invalidated when features, labels, transformations or selection decisions use information unavailable at the prediction/decision time. AL-384 treats feature lineage and evaluation partition boundaries as auditable dependencies, not as an invitation to recalculate old decisions using current data.

Supporting methodological context:
- Hernán & Robins (2020), time-varying treatment and target trial chapters: https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/
- Oganisian (2026), informative timing: https://pmc.ncbi.nlm.nih.gov/articles/PMC12851548/

**Limit:** no single timestamp field detects all leakage. Derived feature dependencies, label construction, human access and deployment channels also require inspection.

## 4. Policy evaluation and off-policy limitations

### 4.1 Sequential decision policies
Adaptive strategies may share portions of their decision histories; a strategy comparison must account for the actual sequential assignment mechanism and the available history at each decision point. Randomization probabilities, action support and deviations from assigned strategy are relevant evidence when the design uses them.
- Lavori & Dawson (2008): https://pmc.ncbi.nlm.nih.gov/articles/PMC2723128/
- Murphy (2003): https://doi.org/10.1111/1467-9868.00389

AL-384 therefore records whether a decision was policy-driven, randomized exploration, adaptive exploration or discretionary override, and whether assignment-probability receipts exist.

**Limit:** this audit does not calculate propensity scores, off-policy value, regret or an optimal policy.

## 5. Evidence-to-policy revision is not automatic learning

The literature above supports sequential decision rules, time-varying confounding and the need for exact histories. It does not justify a universal autonomous update procedure. Policy revision also requires domain-specific governance, independent evaluation, safety/rights review, prospective activation, version lineage and a controlled transition for in-flight trajectories.

AL-384 therefore treats a policy update as a candidate revision with:
- sealed evidence cutoff;
- immutable parent and candidate versions;
- explicit rule/parameter/schema diff;
- independent evaluation and holdout lineage;
- compatibility and safety review receipts;
- authorized approval;
- prospective effective boundary;
- rollback/suspension plan;
- append-only history.

This is an architectural governance proposal, not a claim that cited causal-inference papers prescribe this exact lifecycle.

## 6. Open scientific and engineering questions

1. What clock and availability evidence is sufficient when decisions are distributed across devices or human operators?
2. How should the system represent uncertainty intervals for timestamps and partial ordering?
3. Which policy transition semantics are appropriate for long-running trajectories: pin-to-start, switch-at-next-stage, controlled pause or domain-specific migration?
4. How should a policy be evaluated when its own decisions alter future observation availability or measurement frequency?
5. How should nonstationary environments, informative timing, censoring and treatment-confounder feedback interact in a particular application?
6. What constitutes a sufficiently independent evaluation when policy candidates are repeatedly revised?
7. How can the system preserve privacy while retaining auditable as-of information manifests?

No universal answers are asserted. Each requires explicit domain, data, safety and governance review.
