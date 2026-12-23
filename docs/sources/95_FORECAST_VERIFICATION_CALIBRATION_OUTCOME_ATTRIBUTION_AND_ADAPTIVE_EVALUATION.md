# Research 95 — Forecast verification, calibration, outcome attribution and adaptive evaluation

**Связанный пакет:** AL-AR04-507. **Записей:** 16 источников; 16 уникальных URL; 5 synthesis records.

## Bibliography

1. **Brier, G. W. (1950). Verification of forecasts expressed in terms of probability. Monthly Weather Review, 78(1), 1–3.**  
   URL: https://doi.org/10.1175/1520-0493(1950)078<0001:VOFEIT>2.0.CO;2  
   **Релевантность:** Foundational probabilistic forecast verification and quadratic probability score; use only for compatible binary event targets.

2. **Murphy, A. H. (1973). A new vector partition of the probability score. Journal of Applied Meteorology, 12, 595–600.**  
   URL: https://doi.org/10.1175/1520-0450(1973)012<0595:ANVPOT>2.0.CO;2  
   **Релевантность:** Decomposes probability score into reliability, resolution and uncertainty; supports keeping calibration and discrimination separate.

3. **Gneiting, T. & Raftery, A. E. (2007). Strictly proper scoring rules, prediction, and estimation. Journal of the American Statistical Association, 102(477), 359–378.**  
   URL: https://doi.org/10.1198/016214506000001437  
   **Релевантность:** Formal foundations for proper scoring rules and probabilistic forecast evaluation.

4. **Bröcker, J. (2009). Reliability, sufficiency, and the decomposition of proper scores. Quarterly Journal of the Royal Meteorological Society, 135, 1512–1519.**  
   URL: https://doi.org/10.1002/qj.456  
   **Релевантность:** Explains reliability and resolution properties in proper-score decomposition; reinforces target-specific interpretation.

5. **Siegert, S. (2017). Simplifying and generalising Murphy's Brier score decomposition. Quarterly Journal of the Royal Meteorological Society, 143, 1178–1183.**  
   URL: https://doi.org/10.1002/qj.2985  
   **Релевантность:** Shows flexibility and limits of decomposing forecast scores; recalibration and reference forecasts need explicit choices.

6. **Guo, C., Pleiss, G., Sun, Y. & Weinberger, K. Q. (2017). On Calibration of Modern Neural Networks. Proceedings of ICML, PMLR 70.**  
   URL: https://proceedings.mlr.press/v70/guo17a.html  
   **Релевантность:** Empirical study of modern neural-network confidence calibration and post-hoc calibration methods.

7. **Ovadia, Y. et al. (2019). Can You Trust Your Model's Uncertainty? Evaluating Predictive Uncertainty Under Dataset Shift. NeurIPS 32.**  
   URL: https://proceedings.neurips.cc/paper/2019/hash/8558cb408c1d76621371888657d2eb1d-Abstract.html  
   **Релевантность:** Evaluates predictive uncertainty and calibration under dataset shift; post-hoc calibration can fail under shift.

8. **Gneiting, T., Balabdaoui, F. & Raftery, A. E. (2007). Probabilistic forecasts, calibration and sharpness. Journal of the Royal Statistical Society: Series B, 69(2), 243–268.**  
   URL: https://doi.org/10.1111/j.1467-9868.2007.00587.x  
   **Релевантность:** Distinguishes calibration from sharpness and provides a framework for evaluating probabilistic forecasts.

9. **Dwork, C. et al. (2015). The reusable holdout: Preserving validity in adaptive data analysis. Science, 349(6248), 636–638.**  
   URL: https://doi.org/10.1126/science.aaa9375  
   **Релевантность:** Explains why repeated adaptive evaluation against a holdout can leak information and invalidate independent assessment.

10. **Dwork, C. et al. (2015). Generalization in adaptive data analysis. Proceedings of STOC.**  
   URL: https://doi.org/10.1145/2746539.2746580  
   **Релевантность:** Formalizes generalization challenges when analysis choices adapt to prior test feedback.

11. **Recht, B., Roelofs, R., Schmidt, L. & Shankar, V. (2019). Do ImageNet Classifiers Generalize to ImageNet? ICML, PMLR 97.**  
   URL: https://proceedings.mlr.press/v97/recht19a.html  
   **Релевантность:** Illustrates distribution and benchmark reproducibility issues when evaluating systems on newly collected test data.

12. **Gossmann, A., Pezeshk, A., Wang, Y.-P. & Sahiner, B. (2021). Test Data Reuse for the Evaluation of Continuously Evolving Classification Algorithms Using the Area under the Receiver Operating Characteristic Curve. SIAM Journal on Mathematics of Data Science.**  
   URL: https://doi.org/10.1137/20M1333110  
   **Релевантность:** Shows that naive test-data reuse for evolving algorithms can overfit and overstate performance.

13. **Pearl, J. (2009). Causality: Models, Reasoning, and Inference, 2nd ed. Cambridge University Press.**  
   URL: https://doi.org/10.1017/CBO9780511803161  
   **Релевантность:** Causal diagrams, identification and counterfactual reasoning; temporal association alone is not causal attribution.

14. **Hernán, M. A. & Robins, J. M. (2020). Causal Inference: What If. Chapman & Hall/CRC.**  
   URL: https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/  
   **Релевантность:** Potential outcomes, target trials, confounding, selection and causal estimands; supports explicit causal assumptions.

15. **Sutton, R. S. & Barto, A. G. (2018). Reinforcement Learning: An Introduction, 2nd ed. MIT Press.**  
   URL: https://mitpress.mit.edu/9780262039246/reinforcement-learning/  
   **Релевантность:** Foundations for delayed reward and temporal-difference learning; reward prediction error is not a universal discrepancy.

16. **Board of Governors of the Federal Reserve System. (2025). Supervisory Guidance on Model Risk Management.**  
   URL: https://www.federalreserve.gov/frrs/guidance/supervisory-guidance-on-model-risk-management.htm  
   **Релевантность:** Official governance guidance on outcomes analysis, independent validation, ongoing monitoring, model limitations and recalibration decisions.

## Synthesis records

1. **Calibration is a relation among forecasts, outcomes and a defined cohort**  
   A probability is not calibrated in isolation. Calibration is assessed over matched forecast/outcome pairs with shared target semantics, scope, horizon and population. Reliability, resolution/discrimination, sharpness and accuracy must remain distinct. Proper scores are selected by target type and do not replace diagnostic slices or uncertainty.

2. **Outcome matching precedes error attribution**  
   A forecast can only be evaluated against a compatible, sufficiently observed outcome. Measurement defects, censoring, evaluator changes, strategy selection, execution failures, environment shifts and model misspecification are different candidate causes. Causal attribution requires assumptions and methods beyond temporal order or correlation.

3. **Adaptive evaluation can contaminate its own evidence**  
   Repeatedly choosing models or strategies based on a holdout score leaks information even when individual examples remain unseen. Evaluation exposure must be versioned. Calibration, tuning, validation and final test roles require explicit separation and independent evidence.

4. **Calibration improvement is not the same as system improvement**  
   A confidence estimator can become better calibrated while the task model remains inaccurate; aggregate metrics can improve while critical subgroups regress. EVC, VOI, cost, confidence, task success, competence and decision utility need distinct targets, owners and acceptance gates.

5. **Learning from outcomes requires governed owner handoffs**  
   Outcome evidence may inform confidence monitoring, strategy estimates, prediction models, learning trajectories or model artifacts. The receiving owner controls the change. Evidence does not automatically authorize weights, policies, memory, permissions or deployment changes.

## Архитектурная интерпретация

1. Forecast-outcome matching must precede scoring and causal diagnosis.
2. Calibration is target/cohort/horizon-specific; proper scores and diagnostic dimensions are not universal.
3. Outcome attribution is an evidence assessment; causal claims remain with AL-100/031.
4. Holdout access and adaptive score exposure are part of provenance.
5. Every calibration proposal is routed to its canonical owner; AL-507 cannot update or promote anything.
6. Independent evaluation, retention tests and rollback are required by the relevant owner governance.
7. Research sources support design constraints, not claims that IThink already implements or satisfies them.

## Owner mapping

AL-095 prediction error and model revision; AL-105 confidence calibration; AL-045 strategy/EVC experience; AL-034 model update lifecycle; AL-214 learning trajectory; AL-032/427 utility and preferences; AL-100/031 causal identification; AL-030/182/183 provenance; AL-507 cross-owner outcome and calibration evidence handoffs.