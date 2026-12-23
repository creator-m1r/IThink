# Research 76 — Sequential Change Detection, Predictive Model Criticism & Revision Evidence

**Research ID:** 76  
**Related architecture:** AL-AR04-377  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How should a cognitive architecture distinguish a surprising observation from a genuine change in the process generating observations, and how should it avoid treating a detected discrepancy as proof of a particular causal explanation or as automatic authorization to revise a world model?

This research supports separation of detection, diagnosis, revision and independent validation. It does not establish one universally optimal detector or revision threshold.

## 2. Bayesian online change-point detection

Adams, R. P., & MacKay, D. J. C. (2007). **Bayesian Online Changepoint Detection.** arXiv:0710.3742.  
https://arxiv.org/abs/0710.3742

The paper derives an online Bayesian procedure that maintains a posterior distribution over the run length since the most recent change point. It frames a change point as a change in generative parameters and updates the distribution using sequential observations. The formulation depends on a specified generative model and prior assumptions about change intervals.

**Engineering transfer:** a change-point receipt must retain model assumptions, prior/hazard specification, run-length posterior or equivalent uncertainty, data window, detection delay and threshold/decision policy. A point estimate of a change time must not erase uncertainty.

**Boundary:** exact inference under the paper's assumptions does not guarantee correct change detection when the data-generating assumptions are wrong, measurements are corrupted or changes are gradual/multivariate in unmodeled ways.

## 3. Change detection has false-alarm and missed-change trade-offs

Steyvers, M., & Brown, S. (2005). **Prediction and Change Detection.** Advances in Neural Information Processing Systems 18.  
https://proceedings.neurips.cc/paper/2005/hash/c9efe5f26cd17ba6216bbe2a7d26d490-Abstract.html

The study examines sequential prediction in a process with latent change points and reports that observers may detect too many changes or too few changes, each causing different predictive costs. Excessive sensitivity can interpret random fluctuations as change; insufficient sensitivity can miss short-lived trends.

**Engineering transfer:** AL-377 must audit both false alarms and missed-change risk, and cannot equate "more responsive" with "more accurate". Thresholds require a declared operating cost and evaluation context.

**Boundary:** the experiments concern human observers and simplified sequence-generation tasks; they are not direct evidence about IThink's runtime behavior.

## 4. Bayesian concept-drift detection and model comparison

Bach, S. H., & Maloof, M. A. (2010). **A Bayesian Approach to Concept Drift.** Advances in Neural Information Processing Systems 23.  
https://proceedings.neurips.cc/paper/2010/hash/8edd72158ccd2a879f79cb2538568fdc-Abstract.html

The work places a probability distribution over the location of the most recent drift point and uses Bayesian model comparison over consecutive data blocks. It illustrates how evidence for drift depends on comparing candidate models and observed data.

**Engineering transfer:** a drift claim should be linked to the precise model family, data segmentation, model comparison protocol, uncertainty and baseline. Drift is a hypothesis about changing data-generating behavior, not an automatic explanation for every prediction error.

**Boundary:** results depend on the studied tasks, candidate models and assumptions; the approach does not identify a causal mechanism merely by locating a drift point.

## 5. Predictive checks and model criticism

Gelman, A., et al. **Bayesian Workflow** (manuscript; model evaluation and posterior predictive checks).  
https://sites.stat.columbia.edu/gelman/research/unpublished/Bayesian_Workflow_article.pdf

The workflow describes comparing replicated data generated from a fitted model with observed data, including checks on statistics and groupings not directly used in fitting. It notes that there is no universal recipe for choosing checks or deciding when a failed check requires model revision. It also warns that posterior predictive checks using the same data for fitting and evaluation may be optimistic; cross-validation can improve assessment.

**Engineering transfer:** predictive checking can expose model-data mismatch, but it does not by itself localize a unique cause. The check family must be declared, and independent or held-out evaluation is needed when a revision claim depends on generalization.

**Boundary:** this is methodological guidance, not a proof that any particular set of checks is sufficient for all IThink world-model domains.

## 6. Sequential change-point detection in practice

Ruggieri, E., & Antonellis, M. (2016). **An exact approach to Bayesian sequential change point detection.** *Computational Statistics & Data Analysis*, 97, 71–86.  
https://doi.org/10.1016/j.csda.2015.11.010

The paper presents a sequential Bayesian approach with uncertainty bounds on the number and locations of change points and discusses detection criteria, simulation behavior and real data applications.

**Engineering transfer:** change-point evidence should include uncertainty about number/location, detection delay, false-positive behavior and evaluation conditions, not only a Boolean alert.

**Boundary:** reported computational and detection properties belong to the paper's model and evaluated settings; they do not establish universal performance.

## 7. Practical online detection constraints

A survey of time-series change-point detection methods discusses online/offline distinctions, detection latency, sampling requirements and the practical trade-off between rapid detection and sufficient evidence.  
Truong, C., Oudre, L., & Vayatis, N. (2018). **A review of change point detection methods.** arXiv:1801.00718.  
https://arxiv.org/abs/1801.00718

**Engineering transfer:** every operational change-point claim should declare whether it is online or retrospective, the minimum data needed, the detection delay, the evaluation protocol and whether later observations were used to revise the historical change-point estimate.

**Boundary:** a method survey is not an evaluation of IThink or a universal ranking of algorithms.

## 8. Distinguish the stages

The evidence chain should not collapse:
1. **Detection:** an observation or residual is unusual under a pinned reference.
2. **Change inference:** a process parameter/regime may have changed.
3. **Diagnosis:** competing causes are compared using discriminating evidence.
4. **Causal attribution:** a cause/contributor is supported under explicit assumptions.
5. **Revision proposal:** a bounded model delta is linked to the diagnosis.
6. **Governance:** an authorized owner approves or rejects the candidate.
7. **Validation:** independent evidence evaluates predictive and structural consequences.
8. **Deployment/observation:** the committed model is actually used and its effects are observed.

A result at one stage is not evidence that all later stages succeeded.

## 9. Mapping to IThink owner boundaries

- AL-142: forecast/outcome pairing, residual, drift/anomaly, calibration and candidate model updates.
- AL-113: cognitive/world-state representation, discrepancy records, ModelRevisionProposal/Commit and synchronization.
- AL-131: epistemic error localization and KnowledgeRevision.
- AL-145: causal fault diagnosis, competing fault hypotheses and governed repair.
- AL-137: scientific hypothesis generation, experiments and theory revision.
- AL-135: multilevel causal mechanisms and interaction.
- AL-144: causal model of internal computation and decision provenance.
- AL-149/207: event identity, temporal ontology and temporal reasoning.
- AL-130 and AL-050/054/074: trace, provenance, evidence dependence and persistence.
- AL-376: bounded search and blind-spot coverage assurance.
- AL-377: read-only audit of identity, evidence warrant, cross-owner diagnosis-to-revision lineage and independent validation.

## 10. Scientific and engineering limitations

- A large residual can arise from measurement, timing, input, action, environment, target definition or model error.
- A change-point detector can over-segment noise or miss short-lived changes.
- A detected change point does not identify its cause.
- Predictive checks reveal selected forms of model mismatch, not all possible misspecification.
- In-sample checks can be optimistic.
- Independent validation is meaningful only if data and decision paths are not reused adaptively.
- Causal attribution requires assumptions and discriminating evidence; correlation alone is insufficient.
- A candidate model revision is not confirmed knowledge until governed and validated.
- No cited source proves a universal threshold for surprise or a universally correct automatic world-model update policy.

## 11. Primary references

1. Adams & MacKay (2007): https://arxiv.org/abs/0710.3742
2. Steyvers & Brown (2005): https://proceedings.neurips.cc/paper/2005/hash/c9efe5f26cd17ba6216bbe2a7d26d490-Abstract.html
3. Bach & Maloof (2010): https://proceedings.neurips.cc/paper/2010/hash/8edd72158ccd2a879f79cb2538568fdc-Abstract.html
4. Gelman et al., Bayesian Workflow: https://sites.stat.columbia.edu/gelman/research/unpublished/Bayesian_Workflow_article.pdf
5. Ruggieri & Antonellis (2016): https://doi.org/10.1016/j.csda.2015.11.010
6. Truong, Oudre & Vayatis (2018): https://arxiv.org/abs/1801.00718

These sources motivate explicit assumptions, uncertainty, false-alarm/missed-change accounting and held-out model criticism. They do not validate AL-377 as an integrated architecture.
