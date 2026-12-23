# Research 61 — Post-Recovery Forecast Validity, Proper Scoring, Observation Quality & Prediction-Error Interpretation

**Research ID:** 61  
**Related architecture:** AL-AR04-362 — Post-Recovery Forecast Validity & Hypothesis Reactivation Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

After recovery, how can a cognitive system determine whether a forecast issued before interruption remains evaluable, applicable and safe to use, and how should a discrepancy be interpreted without confusing an observation defect, context change, forecast failure, regime shift or causal mechanism change?

The research supports a bounded assurance layer. It does not establish that predictive processing is a complete or universally accepted theory of the biological brain.

## 2. Source 1 — Furutachi & Hofer (2026): Rethinking Predictive Processing

Shohei Furutachi and Sonja B. Hofer. **Rethinking Predictive Processing.** *Annual Review of Neuroscience*, 49:471–494 (2026). DOI: 10.1146/annurev-neuro-102124-031410.  
https://pubmed.ncbi.nlm.nih.gov/41990389/  
Open accepted manuscript: https://discovery.ucl.ac.uk/id/eprint/10225461/

The review evaluates the empirical support for predictive processing and emphasizes that prediction-error signals can have different underlying computational meanings despite superficially similar response patterns. It identifies definitional inconsistency and limits in the empirical evidence, and discusses alternative accounts of sensory prediction-error signals.

**Engineering transfer:** IThink must not collapse every mismatch into one universal "prediction error" scalar or assume that a prediction-error-like signal proves one specific neural algorithm. A discrepancy record must preserve the prediction target, comparison operation, source, precision/reliability, time and semantic level. The computational meaning of the signal is declared by the applicable model contract.

**Limit:** this is a neuroscience review, not a software architecture specification or proof that a particular AI implementation reproduces brain computation.

## 3. Source 2 — Hodson, Mehta & Smith (2024): Empirical status of predictive coding and active inference

Rowan Hodson, Marishka Mehta and Ryan Smith. **The empirical status of predictive coding and active inference.** *Neuroscience & Biobehavioral Reviews*, 157 (2024), 105473. DOI: 10.1016/j.neubiorev.2023.105473.  
https://pubmed.ncbi.nlm.nih.gov/38030100/  
Publisher: https://www.sciencedirect.com/science/article/pii/S0149763423004426

The review reports that empirical support for predictive coding is modest, that some positive findings may be explained by alternative feedforward models, and that active-inference research has often fitted models to behavior without directly testing the theory against alternatives. It calls for formal comparison with alternative models.

**Engineering transfer:** IThink must treat predictive processing as a family of testable computational proposals, not as a doctrine. Forecast evaluation should compare declared alternatives, include null and non-predictive baselines, preserve negative outcomes, and distinguish evidence for a forecast from evidence for the mechanism that generated it.

**Limit:** empirical support for one computational component does not validate all broader claims about predictive processing or consciousness.

## 4. Source 3 — Waghmare & Ziegel (2026): Proper Scoring Rules for Estimation and Forecast Evaluation

Kartik Waghmare and Johanna Ziegel. **Proper Scoring Rules for Estimation and Forecast Evaluation.** *Annual Review of Statistics and Its Application*, 13:271–296 (2026). DOI: 10.1146/annurev-statistics-042424-050626.  
https://www.annualreviews.org/content/journals/10.1146/annurev-statistics-042424-050626

This review describes mathematical foundations and families of proper scoring rules used for probabilistic forecast evaluation and estimation.

**Engineering transfer:** a forecast score is meaningful only when the forecast object, outcome event, observation, scoring rule, forecast distribution and evaluation protocol are all pinned. A score must not be changed after seeing the outcome. Different scoring rules emphasize different forecast properties; a single aggregate score must not erase calibration, sharpness, discrimination, horizon or subgroup performance.

**Limit:** proper scoring rules evaluate probabilistic forecasts against the supplied outcome variable; they do not prove that the outcome measurement is error-free or that the causal model is true.

## 5. Source 4 — Ferro (2017): Measuring forecast performance in the presence of observation error

Christopher A. T. Ferro. **Measuring forecast performance in the presence of observation error.** *Quarterly Journal of the Royal Meteorological Society*, 143(708):2665–2676 (2017). DOI: 10.1002/qj.3115.  
https://onlinelibrary.wiley.com/doi/10.1002/qj.3115

The paper shows that when the quantity used as the verifying observation is measured with error, proper scoring rules may favor forecasts of the noisy observation rather than the underlying truth; changes in observation quality can mask real changes in forecast performance.

**Engineering transfer:** IThink must preserve the distinction between latent target state, measured observation and observation-quality model. Forecast scoring must include observation uncertainty and source-quality changes. A worse score after a sensor calibration change cannot automatically be attributed to degradation of the predictive model.

**Limit:** the paper develops a statistical forecast-verification framework; applying it to heterogeneous sensor modalities requires modality-specific observation models.

## 6. Source 5 — Benedetti (2010): Scoring Rules for Forecast Verification

Riccardo Benedetti. **Scoring Rules for Forecast Verification.** *Monthly Weather Review*, 138(1):203–211 (2010). DOI: 10.1175/2009MWR2945.1.  
https://journals.ametsoc.org/view/journals/mwre/138/1/2009mwr2945.1.xml

The paper develops conditions for probabilistic forecast verification, including additivity, locality (dependence on the observed outcome) and strict propriety, and discusses logarithmic and Brier scores.

**Engineering transfer:** evaluation rules are part of the immutable forecast contract. The system should not reward a forecaster for reporting probabilities that are strategically distorted to obtain better expected scores. Scoring must use the exact forecast issued before outcome observation.

**Limit:** no single score is suitable for every target, forecast type, cost function or observation model.

## 7. Synthesis: twelve distinctions

1. **Forecast validity ≠ forecast accuracy.** A forecast can remain applicable but be wrong; it can also become inapplicable before an outcome is observable.
2. **Forecast expiry ≠ forecast falsification.** An elapsed horizon without valid outcome evidence is expired/unobserved or censored, not automatically false.
3. **Observation mismatch ≠ model failure.** Measurement uncertainty, calibration, source epoch and data quality must be assessed first.
4. **Prediction error ≠ surprise ≠ novelty.** They are separate constructs with different definitions and units.
5. **Forecast failure ≠ causal mechanism failure.** A prediction can fail because assumptions, context, intervention, measurement or target matching changed.
6. **Statistical change point ≠ causal mechanism change.** AL-176's statistical evidence does not alone identify causal origin; AL-217 owns causal mechanism assessment.
7. **Forecast score ≠ truth of the world model.** Scores are conditional on target, outcome definition, observation quality and evaluation protocol.
8. **Proper scoring ≠ error-free verification.** The scoring rule cannot repair a biased or noisy outcome measurement.
9. **One aggregate score ≠ full calibration diagnosis.** Horizon, subgroup, context, regime and uncertainty coverage must remain inspectable.
10. **Pre-recovery forecast ≠ automatically reusable post-recovery forecast.** Its context, model revision, horizon, source lineage and conditions may no longer hold.
11. **Revalidation ≠ reissuing.** Reissuing creates a new forecast identity and must not overwrite or impersonate the historical forecast.
12. **Reactivation ≠ authority to act.** Forecast use for control or external action remains governed by planning, policy and human/operational authorization owners.

## 8. Engineering transfer to AL-362

AL-362 audits:
- immutable pre-recovery forecast identity/version and issue-time evidence;
- canonical World Model, prediction method, parameters, hypothesis set and assumption versions;
- target, variables, units, context, applicability domain, horizon and resolution;
- source and observation bridge evidence from AL-361;
- forecast evaluation deadline, observation window and outcome availability;
- censored, unobserved, expired, partially observed and late outcome states;
- observation quality, measurement uncertainty and calibration continuity;
- forecast-to-observation matching and evaluation protocol;
- discrepancy decomposition and alternative explanations;
- statistical regime-change evidence vs causal mechanism-change evidence;
- active, suspended, expired, invalidated, superseded and reissued forecast lifecycle transitions;
- downstream hypothesis, intention and consumer dependencies;
- scoring-rule identity and immutable evaluation contract;
- preservation of historical forecasts, scores and negative evidence.

AL-362 does not generate forecasts, compute change points, diagnose faults, update beliefs, revise the World Model, modify hypotheses, issue actions or reactivate forecast records. It audits canonical owner evidence.

## 9. Existing owner reuse

- AL-095 — prediction-error decomposition, surprise, novelty and model-revision governance.
- AL-107 / AL-146 — uncertainty and calibration.
- AL-113 — canonical World Model and model revision.
- AL-130 / AL-131 — discrepancy diagnosis and hypothesis lifecycle.
- AL-145 — causal fault diagnosis and governed repair.
- AL-176 — online statistical change-point detection and run-length posterior.
- AL-217 — causal mechanism change and reversible adaptation.
- AL-237 — contradiction and systemic anomaly analysis.
- AL-272-37 — forecast lifecycle, matching, prediction error, calibration and alternative explanations.
- AL-330 — governed knowledge/model revision and reversible adaptation.
- AL-357/358/359 — intention continuity, goal portfolio and goal-to-execution traceability.
- AL-360/361 — recovery-state and observation-source continuity.

AL-362 is a post-recovery assurance profile, not a second forecast engine, discrepancy detector, hypothesis manager or causal learning system.

## 10. Evidence boundary

The cited sources support careful interpretation of prediction-error constructs, formal evaluation of probabilistic forecasts, and the importance of observation quality. The transfer to IThink's cross-owner recovery boundary is an engineering proposal. It requires owner review, pinned schemas, fixtures and independent validation.

No IThink runtime tests, biological experiments, benchmark runs or independent validation were performed for this research synthesis.
