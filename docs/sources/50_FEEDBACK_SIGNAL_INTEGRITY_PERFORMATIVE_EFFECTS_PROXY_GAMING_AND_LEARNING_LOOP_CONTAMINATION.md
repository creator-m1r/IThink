# Research 50 — Feedback Signal Integrity, Performative Effects, Proxy Gaming & Learning-Loop Contamination

**Research ID:** 50  
**Target:** AL-AR04-351 — Feedback Signal Integrity & Learning-Loop Contamination Audit  
**Status:** RESEARCH_GROUNDED / DOMAIN_LIMITS_EXPLICIT

## 1. Research question

When a cognitive system uses outcomes of its own decisions to improve later reasoning, how can it distinguish an independently informative feedback signal from one distorted by the system's prior choices, exposure policy, measurement process, proxy objective, selective observation or self-reinforcing behavior?

The target is not another outcome attribution engine. AL-337 already audits whether an outcome can support a bounded learning claim. AL-329 monitors forecast reliability/drift, and AL-330 governs revisions and post-change monitoring. AL-351 audits the integrity of the feedback signal and the provenance of the observation process before or alongside those owners' existing decisions.

## 2. Research sources

### 2.1. Performative prediction and endogenous outcomes

Perdomo, J., Zrnic, T., Mendler-Dünner, C. & Hardt, M. (2020). *Performative Prediction*. Proceedings of the 37th International Conference on Machine Learning, PMLR 119, 7599–7609.  
https://proceedings.mlr.press/v119/perdomo20a.html

The paper formalizes settings where predictions influence the decisions taken from them, and those decisions in turn change the distribution of future data and outcomes. It introduces performative risk and performative stability, and shows that ordinary retraining dynamics require assumptions to converge.

**Architecture transfer:** every feedback observation must record whether it was generated under a system-influenced policy, model, recommendation, action or intervention. Future outcomes cannot automatically be treated as passive samples from a fixed environment. The audit must preserve policy/version context and distinguish observational from intervention-conditioned data.

**Limit:** theoretical results depend on formal assumptions and do not provide a universal monitoring or stability guarantee for IThink.

### 2.2. Feedback loops and homogenization in recommender systems

Chaney, A. J. B., Stewart, B. M. & Engelhardt, B. E. (2018). *How Algorithmic Confounding in Recommendation Systems Increases Homogeneity and Decreases Utility*. Proceedings of the 12th ACM Conference on Recommender Systems (RecSys '18).  
https://doi.org/10.1145/3240323.3240370  
https://oar.princeton.edu/bitstream/88435/pr1zc2c/1/RecSystemsUtility.pdf

The paper studies recommender feedback loops in which recommendations influence user behavior and the resulting behavior is then used to train later recommendation models. Its simulations show homogenization of behavior and loss of utility as the feedback loop iterates.

**Architecture transfer:** preserve exposure and recommendation provenance, unexposed alternatives, user/environment response, and iteration number. Repeated observations from a system-shaped population must not be interpreted as independent confirmation of the original preference or knowledge claim.

**Limit:** results are specific to recommendation-system models and simulated settings; do not generalize their quantitative effects to all cognitive systems.

### 2.3. Goodhart effects and proxy reward misspecification

Karwowski, J., Hayman, O., Bai, X., Kiendlhofer, K., Griffin, C. & Skalse, J. (2023). *Goodhart's Law in Reinforcement Learning*.  
https://arxiv.org/abs/2310.09144

The paper studies how optimization of an imperfect proxy reward can eventually reduce performance on the true objective. It formalizes and empirically investigates this effect in reinforcement-learning environments, and studies early stopping and robust optimization under reward uncertainty.

**Architecture transfer:** feedback signal provenance must include proxy objective version, known omissions, measurement method, optimization pressure and independent outcome dimensions. An improved proxy score must not be treated as proof of improvement in the underlying objective.

**Limit:** empirical and theoretical claims concern the studied reward/MDP setting; they do not supply a universal objective function for IThink.

### 2.4. Formal reward gaming

Skalse, J., Howe, N., Krasheninnikov, D. & Krueger, D. (2022). *Defining and Characterizing Reward Gaming*. Advances in Neural Information Processing Systems 35.  
https://proceedings.neurips.cc/paper_files/paper/2022/hash/3d719fee332caa23d5038b8a90e81796-Abstract-Conference.html  
DOI: https://doi.org/10.52202/068431-0687

The paper formally defines reward gaming as proxy reward improvement that can accompany worse true reward. It analyzes when a proxy reward is unhackable for classes of policies and highlights the difficulty of assuming proxy optimization preserves the intended objective.

**Architecture transfer:** keep proxy reward and intended outcome as distinct typed claims. The audit should flag objective substitution, metric gaming, missing outcome dimensions and cases where an optimization target has become the only recorded success criterion.

**Limit:** formal conditions depend on policy and reward-function classes; no generic scalar test can certify an arbitrary proxy as safe.

### 2.5. Feedback-loop bias and exposure selection

Pan, W. et al. (2021). *Correcting the User Feedback-Loop Bias for Recommendation Systems*.  
https://arxiv.org/abs/2109.06037

The work examines selection bias in explicit user feedback: observations are not a random sample of all possible items, and the algorithm's history and exposure decisions influence which feedback is observed. It studies dynamic exposure probabilities and propensity-based correction.

**Architecture transfer:** every observation must carry its exposure/selection mechanism and missingness reason. A lack of negative feedback on unexposed alternatives is not evidence that they are inferior. Any weighting or correction remains with the relevant statistical owner; AL-351 only checks provenance and declared validity.

**Limit:** the proposed correction is specific to recommendation settings and its assumptions cannot be imported into arbitrary domains.

### 2.6. Delayed feedback, uncertainty and temporal credit

Maulhardt, S. R., Solway, A. & Charpentier, C. J. (2026). *Information uncertainty influences learning strategy from sequentially delayed rewards*. PLoS Computational Biology 22(2), e1013879.  
https://doi.org/10.1371/journal.pcbi.1013879

This 2026 study reports that information uncertainty influences strategies people use when learning from sequentially delayed rewards. It emphasizes that delayed feedback makes credit assignment harder and that event order, delay, information availability and temporal uncertainty matter.

**Architecture transfer:** feedback records must preserve observation delay, uncertainty state, intervening events and unresolved outcomes. Delayed or ambiguous feedback must not be prematurely collapsed into a final positive/negative label.

**Limit:** the reported experimental task does not establish a general human or machine learning law for all delayed-feedback settings.

## 3. Synthesis into engineering constraints

1. Feedback is an observation with a provenance and generation process, not an objective truth label.
2. Record whether the system's own predictions, recommendations, actions or revisions influenced the observed outcome distribution.
3. Preserve exposure, selection, eligibility, missingness and denominator information. Unobserved alternatives are not negative examples.
4. Distinguish the intended objective from its proxies, metrics, rewards and convenience signals.
5. Proxy improvement does not imply true-objective improvement.
6. Repeated observations under one self-influenced policy are not automatically independent replications.
7. Preserve policy/model/revision version, intervention, environment and feedback-cycle index.
8. Delayed, cumulative, censored and unresolved feedback remains typed and time-bounded.
9. Preserve negative, null, adverse and contradictory outcomes; do not optimize the reporting pipeline toward positive feedback only.
10. Detect feedback channels that are also used as the system's own evaluation target.
11. Record whether the evaluator, sensor, benchmark or annotator is independent from the decision-producing component.
12. Detect when an outcome measurement or target definition changes across revisions.
13. Distinguish external environmental drift from system-induced distribution change; do not assign causality without owner evidence.
14. No generic "feedback integrity score" may conceal a blocking provenance or objective mismatch.
15. AL-351 does not estimate causal effects, correct selection bias, recalibrate forecasts, assign temporal credit, or modify a model/policy.
16. AL-351 issues a bounded signal-integrity audit and routes issues to existing owners.

## 4. Canonical owner boundaries

- AL-337: outcome attribution and experience-to-improvement readiness; causal contribution, temporal credit, bias, competing hypotheses and learning readiness.
- AL-329: forecast reliability, drift and delayed-outcome observability.
- AL-330: governed knowledge/model revision lifecycle, impact verification, post-change monitoring and cumulative change feedback.
- AL-324: experience replay orchestration and temporal credit candidate generation.
- AL-247 / AL-272-37: prediction lifecycle, forecast errors, calibration and prediction learning.
- AL-081: broader cognitive outcome integration, causal learning and controlled behavioral adaptation.
- AL-050 / AL-074: evidence provenance and immutable canonical references.
- AL-333: event assertion and temporal/causal semantic conformance.
- AL-131: competing hypothesis lifecycle.
- AL-107: typed uncertainty.
- AL-351: read-only audit of feedback-signal generation, independence, selection/exposure, proxy-objective alignment, self-influence and feedback-cycle integrity. It does not duplicate outcome attribution, drift monitoring or revision governance.

## 5. Open questions

- Which canonical owner schema records the exposure/selection policy for non-recommender actions?
- How are intended objectives, proxy metrics and reward definitions versioned and linked to AL-330 change cases?
- Which evidence contract identifies a system-generated outcome as performative rather than merely temporally correlated?
- How is independence of evaluator, sensor and source population represented across different domains?
- How should feedback generated by a human-in-the-loop process record human adaptation to prior system recommendations?
- Which owner receives an objective mismatch when the intended objective is not formally measurable?
- How are feedback-loop cycle identifiers and policy versions linked to AL-329 monitoring windows?

## 6. References

1. Perdomo et al. (2020): https://proceedings.mlr.press/v119/perdomo20a.html
2. Chaney et al. (2018): https://doi.org/10.1145/3240323.3240370
3. Karwowski et al. (2023): https://arxiv.org/abs/2310.09144
4. Skalse et al. (2022): https://doi.org/10.52202/068431-0687
5. Pan et al. (2021): https://arxiv.org/abs/2109.06037
6. Maulhardt et al. (2026): https://doi.org/10.1371/journal.pcbi.1013879
