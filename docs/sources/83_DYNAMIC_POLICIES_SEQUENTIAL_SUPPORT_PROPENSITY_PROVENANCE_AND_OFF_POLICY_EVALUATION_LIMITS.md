# Research 83 — Dynamic Policies, Sequential Support, Propensity Provenance & Off-Policy Evaluation Limits

**Purpose:** scientific grounding for AL-AR04-384. **Status:** curated dossier.  
**Transfer boundary:** much of this literature uses clinical dynamic treatment regimes. It grounds sequential decision and causal-evaluation semantics, not universal assumptions or direct transfer of medical outcome instruments to software/robotic systems.

## 1. Dynamic treatment regimes

### 1.1 Chakraborty & Murphy (2014)

Chakraborty, B., & Murphy, S. A. (2014). **Dynamic Treatment Regimes.** *Annual Review of Statistics and Its Application*, 1, 447–464. DOI: 10.1146/annurev-statistics-022513-115553.
- https://doi.org/10.1146/annurev-statistics-022513-115553
- https://pmc.ncbi.nlm.nih.gov/articles/PMC4231831/

Defines a dynamic treatment regime as sequential decision rules conditioned on evolving treatment and covariate history. Reviews sequential randomization, SMART designs, Q-learning and marginal structural models. Supports exact decision-time history and sequential policy identity.

**Limit:** policy definition does not by itself identify or validate policy value.

### 1.2 Wang & Tom (2026)

Wang, C., & Tom, B. D. M. (2026). **A Tutorial on Optimal Dynamic Treatment Regimes.** *Statistics in Medicine*, 45(3–5), e70395. DOI: 10.1002/sim.70395. PMID: 41637427.
- https://doi.org/10.1002/sim.70395
- https://pubmed.ncbi.nlm.nih.gov/41637427/
- https://pmc.ncbi.nlm.nih.gov/articles/PMC12872042/

Recent tutorial presents dynamic regimes in causal inference, including identification assumptions, estimation and learning from longitudinal data. Supports preserving the full target regime and assumptions as part of the evaluation contract.

**Limit:** an estimator or learning procedure is only valid under its design-specific assumptions.

## 2. Sequential causal inference and behavior policy

### 2.1 Lavori & Dawson (2007)

Lavori, P. W., & Dawson, R. (2007). **Sequential causal inference: Application to randomized trials of adaptive treatment strategies.** *Statistics in Medicine*.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC2723128/

Examines sequentially randomized adaptive strategies and shared data among strategy paths. Supports distinguishing the policy sequence from the actual randomization/assignment process and binding each decision to its generating mechanism.

**Limit:** trial-specific randomization designs do not justify assuming known propensities in observational logs.

### 2.2 Zhang & Bareinboim (2020)

Zhang, J., & Bareinboim, E. (2020). **Designing Optimal Dynamic Treatment Regimes: A Causal Reinforcement Learning Approach.** *Proceedings of ICML*, PMLR 119.
- https://proceedings.mlr.press/v119/zhang20a.html
- https://proceedings.mlr.press/v119/zhang20a/zhang20a.pdf

Formalizes dynamic treatment policies in structural causal models and studies online learning with observational data. Supports explicit causal assumptions and history-conditioned policies rather than treating policy learning as ordinary reward maximization.

**Limit:** theoretical guarantees depend on model, support and data assumptions; they are not universal guarantees for arbitrary systems.

## 3. Off-policy evaluation and support limitations

### 3.1 EpiCare benchmark (NeurIPS 2024)

**EpiCare: A Reinforcement Learning Benchmark for Dynamic Treatment Regimes.** NeurIPS 2024 Datasets and Benchmarks.
- https://openreview.net/forum?id=dF22s2GoX0
- https://openreview.net/pdf?id=dF22s2GoX0

Compares offline reinforcement-learning and off-policy evaluation methods in a dynamic-treatment benchmark. Reports that several standard OPE methods did not perform adequately on the benchmark, raising concerns about meaningful evaluation in moderate/low-data regimes. Supports requiring estimator-specific evidence and refusing to treat a finite OPE result as a validity certificate.

**Limit:** benchmark results are specific to its data-generating setting and tested methods; they do not prove every OPE method fails in every domain.

### 3.2 Williams (2024)

Williams, N. T. (2024). **Learning optimal dynamic treatment regimes from longitudinal data.** *American Journal of Epidemiology*, 193(12), 1768–1775. DOI: 10.1093/aje/kwae122.
- https://doi.org/10.1093/aje/kwae122
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11637529/

Explains learning a dynamic treatment rule from longitudinal data and how treatment benefits may vary with changing individual circumstances. Supports policy/history-specific evaluation rather than static aggregate comparisons.

**Limit:** learned treatment rules remain dependent on data, identification assumptions and target population.

## 4. Policy selection and evaluation leakage

### 4.1 Cawley & Talbot (2010)

Cawley, G. C., & Talbot, N. L. C. (2010). **On over-fitting in model selection and subsequent selection bias in performance evaluation.** *Journal of Machine Learning Research*, 11, 2079–2107.
- https://jmlr.org/papers/v11/cawley10a.html

Shows that model-selection overfitting can bias performance evaluation and motivates proper separation/nesting of selection and evaluation. AL-384 applies this specifically to behavior-policy/target-policy and sequential action-support evidence; general nested evaluation remains AL-249's owner responsibility.

## 5. Existing IThink owner boundaries

- AL-248: adaptive systems, behavior policies, policy update events and adaptation governance.
- AL-249: learning-strategy selection, outer evaluation, nested validation, evaluation leakage and meta-overfitting.
- AL-258: cognitive-cycle action selection, information value, execution and feedback.
- AL-327: causal query, estimand, identification, positivity, interventions and counterfactual semantics.
- AL-329: forecast reliability, calibration, drift and degradation.
- AL-330: governed policy/model revision and approval.
- AL-337: outcome attribution and experience-to-improvement readiness.
- AL-351: feedback signal integrity and learning-loop contamination.
- AL-370: metacognitive control handoff, selective feedback and policy-version attribution.
- AL-383: joint strategy identity, treatment history and estimand continuity.

AL-384 audits only the cross-owner evidence contract for sequential policy evaluation and off-policy support.

## 6. Engineering requirements

1. Bind every evaluation claim to exact target policy, behavior policy, action space and estimand versions.
2. Preserve each decision's pre-action history and action-generating policy.
3. Distinguish logged probabilities from retrospective propensity estimates.
4. Preserve deterministic and stochastic policy semantics.
5. Check sequential history-action support, not only marginal action counts.
6. Keep structural zero, sample zero, unavailable action and missing logger distinct.
7. Preserve censoring, truncation, delayed outcomes and trajectory selection.
8. Isolate policy selection/tuning from final evaluation; preserve nested and temporal holdouts.
9. Consume estimator contracts, weights and uncertainty without recomputing results.
10. Audit weight concentration, clipping and trajectory dependence.
11. Preserve model-based extrapolation and nuisance-model uncertainty.
12. Bind reward, utility, constraints, baseline and deployment population.
13. Do not interpret finite estimator output as proof of causal identification.
14. Evaluation is evidence, not authorization or deployment permission.

## 7. Limitations

Sequential positivity is history-dependent. Action support may be sparse even when actions are common marginally. Propensity values may be absent, estimated, rounded, stale or tied to a different behavior policy. Censoring and selective outcome observation can bias policy evaluation. Importance weights can concentrate on very few trajectories; clipping changes the estimator. Doubly robust methods still rely on assumptions and can fail under incompatible components or absent support. Model-based OPE extrapolates through a fitted model and must retain model uncertainty. AL-384 does not calculate any estimator, probability, weight, reward or policy value.
