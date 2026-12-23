# Research 45 — Practical Identifiability, Robust Model Discrimination & Diagnostic-to-Inquiry Fidelity

**Research ID:** 45  
**Target:** AL-AR04-346 — Diagnostic-to-Inquiry Handoff Fidelity & Evidence-Requirement Continuity Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Transfer boundary:** research supports preserving identifiability limits, model uncertainty and discrimination objectives when diagnostic problems enter an inquiry workflow. It does not establish a universal handoff protocol.

## 1. Research question

When a diagnostic subsystem transfers a set of competing cause hypotheses to a scientific inquiry or experiment-design subsystem, what information must remain intact so that downstream work does not silently change the question, overstate distinguishability, discard nuisance uncertainty, or treat a proposed test as proof?

## 2. Research sources

### 2.1. Practical identifiability of parametrised models

Lam, N. N., Docherty, P. D. & Murray, R. (2022). *Practical identifiability of parametrised models: A review of benefits and limitations of various approaches*. Mathematics and Computers in Simulation, 199, 202–216.  
DOI: https://doi.org/10.1016/j.matcom.2022.03.020  
https://www.sciencedirect.com/science/article/pii/S0378475422001227

The review distinguishes structural identifiability from practical identifiability. Practical identifiability depends on experimental conditions, measurement noise, data quantity/quality and sampling. Structural identifiability is necessary but not sufficient for practical identifiability.

**Architecture transfer:** downstream inquiry requests must preserve the identifiability status and its scope, along with measurement precision, data limits and sampling assumptions. A theoretically distinguishable hypothesis pair may remain practically indistinguishable under a proposed observation plan.

**Limit:** the review concerns parameter identifiability in parameterized models; not every scientific hypothesis is a parameter-estimation problem.

### 2.2. Model-robust designs for dose-response models

Duarte, B. P. M., Atkinson, A. C. & Oliveira, N. M. C. (2025). *Model robust designs for dose-response models*. Biometrics, 81(3), ujaf112.  
DOI: https://doi.org/10.1093/biomtc/ujaf112  
https://academic.oup.com/biometrics/article/81/3/ujaf112/8242422

The paper studies robust experimental designs across a finite set of candidate model forms, noting that an optimal design based on one assumed model can be inefficient or inadequate if the true model differs.

**Architecture transfer:** the downstream consumer must receive the full declared candidate set and the scope of model uncertainty, not just a single preferred hypothesis. Any robustness claim must identify the finite model pool and the parameter region considered.

**Limit:** the paper focuses on dose-response design and a finite model set; it does not guarantee robustness to models outside that set.

### 2.3. Optimal Bayesian design for model discrimination via classification

Hainy, M., Price, D. J., Restif, O. et al. (2022). *Optimal Bayesian design for model discrimination via classification*. Statistics and Computing, 32, 25.  
DOI: https://doi.org/10.1007/s11222-022-10078-2  
https://link.springer.com/article/10.1007/s11222-022-10078-2

The paper develops a classification-based approximation to Bayesian optimal model discrimination and uses misclassification error to assess discrimination performance. It highlights computational demands and the importance of specifying the actual model-discrimination objective.

**Architecture transfer:** a handoff must preserve the downstream objective (model discrimination, parameter inference, prediction, diagnosis or decision), the candidate models and any declared error criterion. “More information” is not a substitute for a defined question.

**Limit:** a classifier's discrimination performance is conditional on the candidate model set, simulations, prior and evaluation distribution; it does not prove that one candidate is true.

### 2.4. Practical identifiability and model discrimination as distinct experimental aims

*Optimal experiment design for practical parameter identifiability and model discrimination* (2026). Mathematical Biosciences, 399, 109710.  
DOI: https://doi.org/10.1016/j.mbs.2026.109710  
https://www.sciencedirect.com/science/article/pii/S0025556426001008

The paper explicitly considers practical parameter identifiability and model discrimination as related but distinct experimental design objectives, using profile likelihood and optimal-control concepts.

**Architecture transfer:** the inquiry contract must distinguish whether a proposed observation is meant to identify parameters within a model, discriminate between model structures, assess prediction quality, or investigate model adequacy. These are not interchangeable objectives.

**Limit:** the paper's methods and application domain do not automatically generalize to all cognitive, causal or engineering inquiry tasks.

### 2.5. Model-robust and model-sensitive designs

Goos, P., Kobilinsky, A., O'Brien, T. E. & Vandebroek, M. (2005). *Model-robust and model-sensitive designs*. Computational Statistics & Data Analysis, 49, 201–216.  
DOI: https://doi.org/10.1016/j.csda.2004.05.032  
https://www.sciencedirect.com/science/article/abs/pii/S0167947304001422

The paper addresses the assumption that the statistical model is known and proposes incorporating model uncertainty and lack-of-fit detection into design criteria.

**Architecture transfer:** downstream handoff must preserve the possibility that all currently listed models are inadequate. It must not turn a closed candidate set into an implicit assertion that one member must be correct.

**Limit:** design criteria in this paper are domain/method-specific; they do not supply a general model-adequacy adjudicator.

## 3. Synthesis into engineering constraints

1. Preserve the exact inquiry objective: distinguish causes, identify parameters, test a mechanism, estimate prediction quality, or assess model adequacy.
2. Preserve the complete candidate hypothesis/model set and its open-world status.
3. Preserve exact model/hypothesis versions and owner-issued identities.
4. Preserve pairwise predictions, their outcome spaces and units.
5. Preserve parameter domains, nuisance parameters, boundary conditions and prior/assumption dependencies.
6. Preserve structural versus practical identifiability as separate statuses.
7. Preserve measurement precision, noise assumptions, sample constraints and observation windows.
8. Preserve the region in which distinguishability was assessed.
9. Preserve model-misspecification and out-of-set alternatives.
10. Do not equate expected information gain with causal identification or truth.
11. Do not equate parameter identifiability with model discrimination.
12. Do not let a downstream design optimize a different objective without an explicit new inquiry revision.
13. Preserve negative, null, ambiguous and non-identifying outcomes as valid possibilities.
14. Preserve the distinction between proposed observation, authorized experiment, execution and validated result.
15. A handoff audit may report missing fields and semantic loss; it cannot select or execute the experiment.

## 4. Architecture mapping

| Finding | AL-346 audit family | Validation |
|---|---|---|
| Inquiry objective and model-set continuity | AL346.01–.08 | T258-001–012 |
| Prediction and identifiability continuity | AL346.09–.16 | T258-013–024 |
| Nuisance/assumption/measurement continuity | AL346.17–.24 | T258-025–048 |
| Robustness, open-world and adequacy limits | AL346.25–.30 | T258-049–060 |
| Typed handoff, authorization and result semantics | AL346.31–.36 | T258-061–084 |

## 5. Existing-owner boundaries

- AL-345 owns cross-model degradation attribution and cause-hypothesis evidence packages.
- AL-096 owns active experiment selection, information gain, safety gate, preregistration and experiment lifecycle.
- AL-123 owns robust selection of discriminating observations under model uncertainty and misspecification.
- AL-228 owns active causal experimental design and measurement selection.
- AL-272-39 owns scientific inquiry lifecycle and governed hypothesis testing.
- AL-041 owns scientific-result interpretation, model adequacy, identifiability, robustness and calibrated conclusions.
- AL-332 owns generic typed handoff interoperability and lifecycle consistency.
- AL-333 owns semantic assertion/evidence typing and cross-subsystem claim conformance.
- AL-334 owns generic state-transition contract and invariant-dependency completeness.
- AL-335 owns cross-domain version/context compatibility and consumer eligibility.
- AL-330 owns governed model/knowledge revision lifecycle.

AL-346 is a read-only, domain-specific audit of **diagnostic-to-inquiry semantic and evidential continuity**. It does not create another inquiry engine, experiment selector, design generator, handoff transport, evidence registry, or model adjudicator.

## 6. Open questions

- How should downstream objectives be represented when an inquiry legitimately has several objectives?
- How can a consumer verify that a model set is open-world rather than silently closed?
- Which owner provides canonical parameter/nuisance domains and uncertainty contracts?
- How to compare predictive outcomes with different units and observation spaces?
- How to represent practical identifiability when no defensible precision threshold is available?
- How should an inquiry request be revised when downstream feasibility analysis reveals that its original objective is untestable?
- How can semantic fidelity be audited without duplicating AL-332/333/334/335?

## 7. References

1. Lam et al. (2022), practical identifiability: https://doi.org/10.1016/j.matcom.2022.03.020
2. Duarte et al. (2025), model-robust dose-response designs: https://doi.org/10.1093/biomtc/ujaf112
3. Hainy et al. (2022), Bayesian design for model discrimination: https://doi.org/10.1007/s11222-022-10078-2
4. Optimal experiment design for practical identifiability and model discrimination (2026): https://doi.org/10.1016/j.mbs.2026.109710
5. Goos et al. (2005), model-robust and model-sensitive designs: https://doi.org/10.1016/j.csda.2004.05.032
