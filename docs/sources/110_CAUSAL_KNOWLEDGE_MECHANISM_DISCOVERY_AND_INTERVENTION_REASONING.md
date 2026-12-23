# Research 110 — Causal Knowledge, Mechanism Discovery and Intervention Reasoning

**Date:** 2026-12-23 · **Purpose:** methodological basis for AL-AR04-522. Sources motivate architectural requirements; they do not validate IThink or establish any particular causal claim.

## Source register

1. **Pearl, J. (2009). _Causality: Models, Reasoning, and Inference_ (2nd ed.). Cambridge University Press.** Structural causal models, interventions, counterfactuals, mediation, confounding and graphical identification. https://doi.org/10.1017/CBO9780511803161
2. **Pearl, J. (2010). An Introduction to Causal Inference. _The International Journal of Biostatistics, 6_(2).** Introduces SCM-based causal questions, interventions, counterfactuals and relations between graphical and potential-outcome approaches. https://doi.org/10.2202/1557-4679.1203
3. **Pearl, J. (2010). The Foundations of Causal Inference. _Sociological Methods & Research, 40_(1), 75–98.** Formal causal methodology for experimental and observational studies, effects and mediation. https://doi.org/10.1111/j.1467-9531.2010.01228.x
4. **Hernán, M. A. & Robins, J. M. (2020). _Causal Inference: What If_. Chapman & Hall/CRC.** Potential outcomes, target trials, confounding, time-varying treatment, identification and causal estimation. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/
5. **Sharma, A. & Kiciman, E. (2020). DoWhy: An End-to-End Library for Causal Inference. arXiv:2011.04216.** Explicit four-stage model, identify, estimate and refute workflow; causal assumptions as first-class objects. https://arxiv.org/abs/2011.04216
6. **Sharma, A., Syrgkanis, V., Zhang, C. & Kiciman, E. (2021). DoWhy: Addressing Challenges in Expressing and Validating Causal Assumptions.** Discusses explicit causal assumptions, partial validation, sensitivity and open challenges in causal discovery. https://arxiv.org/abs/2108.13518
7. **Hernán, M. A. et al. (2016). Causal inference: what if. _Epidemiology_, 27(6), 789–795.** Clarifies causal questions, target population, interventions and counterfactual framing. https://doi.org/10.1097/EDE.0000000000000544
8. **Peters, J., Janzing, D. & Schölkopf, B. (2017). _Elements of Causal Inference: Foundations and Learning Algorithms_. MIT Press.** Causal discovery, invariance, structural models and assumptions behind learning causal structure. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/
9. **Spirtes, P., Glymour, C. & Scheines, R. (2000). _Causation, Prediction, and Search_ (2nd ed.). MIT Press.** Constraint-based causal discovery, equivalence classes, causal sufficiency and search assumptions. https://mitpress.mit.edu/9780262194402/causation-prediction-and-search/
10. **Pearl, J. & Mackenzie, D. (2018). _The Book of Why: The New Science of Cause and Effect_. Basic Books.** Accessible exposition of association, intervention and counterfactual levels of causal reasoning. https://www.basicbooks.com/titles/judea-pearl/the-book-of-why/9780465097616/
11. **DoWhy documentation (PyWhy, current documentation). Introduction and causal effect estimation.** Practical separation of causal modeling, identification, estimation and refutation; warns that observational causal validity depends on assumptions and cannot be established by predictive cross-validation alone. https://www.pywhy.org/dowhy/main/user_guide/intro.html
12. **Methods in causal inference. Part 1: causal diagrams and confounding (2024).** Reviews causal diagrams, confounding and the need to specify causal question and target population. https://pmc.ncbi.nlm.nih.gov/articles/PMC11588567/

## Methodological interpretation

- Sources 1–4 and 7 motivate explicit intervention and counterfactual semantics, target populations and estimands.
- Sources 5, 6 and 11 motivate separation of model, identification, estimation and refutation, and explicit representation of assumptions.
- Sources 8–9 motivate causal discovery under assumptions, partial orientations and equivalence classes rather than automatic unique graph recovery.
- Sources 1–3 and 10 motivate distinguishing association, intervention and counterfactual reasoning.
- Source 12 motivates causal question and target population specification before graph construction.

No single causal framework or algorithm is declared universally sufficient. Identification may fail; unmeasured confounding and model uncertainty may remain. Refutation tests can reveal weaknesses but cannot prove a model true.

## Open research questions

1. How should symbolic causal graphs, structural equations, temporal processes and mechanistic entity/activity models share a common traceable representation without flattening their semantics?
2. How can the system preserve partially oriented equivalence classes and multiple candidate causal graphs in a unified knowledge model?
3. How should causal questions be represented when treatment is continuous, dynamic, compound or only partially controllable?
4. How can feedback and time-varying confounding be represented without forcing an invalid static DAG?
5. How should evidence from simulation, observational data, natural experiments and controlled interventions be integrated without treating them as interchangeable?
6. How can the system assess transportability when mechanisms or effect modifiers differ across contexts?
7. How can mechanistic intermediate signatures be linked to tests that discriminate competing pathways?
8. How should safety and authorization constraints be machine-readable while remaining under accountable domain-owner control?
