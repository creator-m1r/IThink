# Research 189 — Uncertainty representation, measurement semantics, calibration and cross-domain communication

**Purpose:** evidence dossier for AL-AR04-601. Sources inform semantic distinctions, measurement uncertainty, model limitations, forecast evaluation and communication. They do not define a universal IThink uncertainty calculus or authorize one mathematical representation for every domain.

## 1. Research synthesis and architectural consequences

### 1.1 There is no single universal uncertainty type

Scientific uncertainty can arise from variability, limited knowledge, measurement, sampling, model structure, parameter estimation, source quality, interpretation and communication. A single probability or confidence score cannot represent all these causes without additional assumptions. Recent cross-disciplinary review work explicitly notes that no universal taxonomy of uncertainty exists. AL-601 therefore uses an extensible typed envelope: multiple dimensions may coexist, and unrecognized categories remain explicit rather than being coerced into a known type.

### 1.2 Measurement uncertainty has a specific target and model

JCGM 100 requires a defined measurand, measurement method and procedure; the measurement model and its input quantities determine how uncertainty is evaluated. JCGM GUM-6 expands on developing and assessing measurement models. This supports binding a measurement uncertainty statement to its exact measurand, instrument, method, model, calibration/traceability context and influence quantities. A measurement uncertainty value cannot be detached from its measurement model and treated as generic confidence in a proposition.

### 1.3 Nonlinearity and multivariate dependence matter

The official JCGM catalogue lists a 2026 amendment to JCGM 100 addressing nonlinearity in measurement models. JCGM 101 describes Monte Carlo propagation of distributions; JCGM 102 addresses multiple output quantities. Together they motivate explicit transformation method, approximation and covariance/dependence preservation. They do not imply that Monte Carlo is universally required or that uncertain inputs are independent.

### 1.4 Interval names carry different mathematical meanings

A confidence interval, credible interval, prediction interval, tolerance interval and deterministic bound answer different questions. NIST's engineering statistics handbook explains why a prediction interval for a future individual response includes uncertainty that differs from uncertainty in an estimated mean response. EFSA guidance notes that a range alone does not state the probability that a value lies within it unless its bounds are absolute by definition. AL-601 therefore preserves the construction, target and interpretation of every interval and prohibits relabelling based only on equal numeric endpoints.

### 1.5 Aleatoric and epistemic uncertainty are useful but not exhaustive

Machine-learning literature distinguishes uncertainty associated with inherent variability from uncertainty associated with limited knowledge or model parameters. This distinction can be useful in sensor and predictive systems, but decompositions depend on the chosen model, data and problem. It does not cover every form of semantic ambiguity, source reliability, ignorance or operational unknown. AL-601 preserves both the components and the decomposition assumptions.

### 1.6 Calibration and sharpness are not interchangeable

Proper scoring rules evaluate probabilistic forecasts against outcomes and have mathematical properties that encourage honest probabilistic reporting. Forecast quality also involves calibration/reliability and sharpness/resolution, which are distinct properties. An aggregate score does not establish that a model is true, that an individual prediction is correct, or that calibration transfers to another population or operating regime. AL-601 therefore hands frozen forecast and outcome contracts to AL-507 and preserves cohort and scope.

### 1.7 Communication is a semantic transformation

EFSA's uncertainty communication guidance emphasizes preserving the assessor's intended meaning and clearly distinguishing numeric probability from verbal descriptors. Eurostat's review recommends direct presentation of interval bounds and distinguishes interval types. A visual or linguistic rendering is not neutral: rounding, clipping, color, aggregation, omitted assumptions and label substitutions can strengthen or weaken the message. AL-601 requires a reversible mapping to the source semantics and explicit rendering limitations.

### 1.8 Uncertainty does not resolve truth, risk or authority

An uncertainty envelope is not a claim adjudication, evidence lifecycle, contradiction resolution, risk decision, abstention policy or action permission. The canonical owners remain responsible for those decisions. Formal proof results remain conditional on formal premises; they do not erase uncertainty about empirical truth, model adequacy or source fidelity.

## 2. Bibliography (18 sources)

1. **Joint Committee for Guides in Metrology (JCGM) — JCGM 100:2008(E), Evaluation of measurement data — Guide to the expression of uncertainty in measurement.** https://www.bipm.org/documents/20126/2071204/JCGM_100_2008_E.pdf/cb0ef43f-baa5-11cf-3f85-4dcd86f77bd6

   Foundational guide for defining the measurand, measurement model, input quantities, standard uncertainty, combined uncertainty and expression of measurement results. It is scoped to measurement uncertainty and is not a universal theory of epistemic, semantic or decision uncertainty.

2. **JCGM — JCGM 100:2008/Amd.1:2026 — Amendment 1: Nonlinearity in measurement models.** https://www.bipm.org/en/web/guest/publications/guides

   The official JCGM publication catalogue lists the 2026 amendment on nonlinearity in measurement models. AL-601 records it as a current source update and does not assume linear uncertainty propagation is universally adequate.

3. **JCGM — JCGM 101:2008 — Propagation of distributions using a Monte Carlo method.** https://doi.org/10.59161/JCGM101-2008

   Supplement to GUM for propagation of probability distributions through a measurement model using Monte Carlo methods. It is a method-specific reference, not permission to use Monte Carlo for every uncertainty form or to discard input dependence.

4. **JCGM — JCGM 102:2011 — Extension to any number of output quantities.** https://doi.org/10.59161/JCGM102-2011

   Extends uncertainty evaluation to multiple output quantities, including multivariate relationships. Relevant to preserving covariance and joint uncertainty rather than reducing each output to an independent scalar.

5. **JCGM — JCGM GUM-6:2020 — Developing and using measurement models.** https://www.bipm.org/documents/20126/2071204/JCGM_GUM_6_2020.pdf/d4e77d99-3870-0908-ff37-c1b6a230a337

   Guidance on developing measurement models, identifying effects, assessing model adequacy and using the model to evaluate uncertainty. Supports explicit model assumptions and model-form limitations.

6. **JCGM — JCGM 200:2012 — International Vocabulary of Metrology (VIM).** https://doi.org/10.59161/JCGM200-2012

   International vocabulary for metrology concepts, including measurement, measurand, calibration, traceability and uncertainty. Provides controlled terminology for measurement envelopes; it does not define general cognitive uncertainty.

7. **BIPM — JCGM publications catalogue — Guides in Metrology.** https://www.bipm.org/en/committees/jc/jcgm/publications

   Official publication index for GUM, GUM-1, GUM-6, JCGM 101/102 and VIM. The catalogue is used to check document identity and amendments, not as evidence that IThink implements these methods.

8. **NIST/SEMATECH — Engineering Statistics Handbook — Prediction intervals for a single response.** https://www.itl.nist.gov/div898/handbook/pmd/section5/pmd512.htm

   Explains why prediction intervals for a future individual response differ from intervals for an estimated mean response. Supports keeping prediction and confidence interval semantics separate.

9. **EFSA Scientific Committee — Guidance on Uncertainty Analysis in Scientific Assessments.** https://efsa.onlinelibrary.wiley.com/doi/10.2903/j.efsa.2018.5123

   Guidance for identifying, characterizing and quantifying uncertainty in scientific assessments, including expert judgement, distributions, intervals and limitations. The guidance is assessment-oriented and does not prescribe one universal numeric uncertainty scale.

10. **EFSA Scientific Committee — Guidance on Communication of Uncertainty in Scientific Assessments.** https://efsa.onlinelibrary.wiley.com/doi/10.2903/j.efsa.2019.5520

   Recommends preserving the assessor's intended meaning, communicating numerical probabilities numerically when quantified, and clearly describing ranges and their probability content. Supports loss-aware rendering and avoidance of verbal/numeric substitution.

11. **EFSA — Uncertainty Tutorial — Methods to quantify uncertainty.** https://multimedia.efsa.europa.eu/uncertainty-tutorial/principles-and-methods/methods-quantitative.html

   Explains probability distributions, credible ranges, partial quantification, expert judgement and non-probabilistic alternatives. Explicitly notes that a range alone does not provide probability content unless the bounds are absolute by definition.

12. **Hüllermeier and Waegeman (2021) — Aleatoric and epistemic uncertainty in machine learning: an introduction to concepts and methods.** https://link.springer.com/article/10.1007/s10994-021-05946-3

   Review of aleatoric and epistemic uncertainty concepts and methods in machine learning. Supports distinguishing data/process variability from knowledge/model limitations while noting that operational decompositions depend on assumptions and problem formulation.

13. **Kendall and Gal (2017) — What Uncertainties Do We Need in Bayesian Deep Learning for Computer Vision?.** https://arxiv.org/abs/1703.04977

   Distinguishes data/aleatoric uncertainty from model/epistemic uncertainty in computer vision and studies their use in prediction. Its particular decomposition and experimental context should not be universalized to every cognitive domain.

14. **Gneiting and Raftery (2007) — Strictly Proper Scoring Rules, Prediction, and Estimation.** https://sites.stat.washington.edu/raftery/Research/PDF/Gneiting2007jasa.pdf

   Review of proper scoring rules for probabilistic forecasts and distributions. Supports evaluating forecasts against outcomes using scores with explicit properties; a score does not by itself prove calibration, truth or transfer to a different cohort.

15. **Murphy (1973) — A New Vector Partition of the Probability Score.** https://doi.org/10.1175/1520-0450(1973)012%3C0595%3AANVPOT%3E2.0.CO%3B2

   Decomposes the Brier probability score into uncertainty, reliability and resolution components. Supports multi-dimensional forecast evaluation rather than treating one aggregate score as a complete explanation.

16. **Gneiting, Balabdaoui and Raftery (2007) — Probabilistic Forecasts, Calibration and Sharpness.** https://doi.org/10.1111/j.1467-9868.2007.00587.x

   Develops the relationship between calibration and sharpness in probabilistic forecasting. Supports separate reporting of calibration and concentration; sharp forecasts are not desirable without calibration.

17. **Eurostat — Communicating uncertainties in official statistics — Review of communication methods.** https://ec.europa.eu/eurostat/documents/3888793/12135507/KS-TC-20-011-EN-N.pdf

   Reviews numerical communication of statistical uncertainty and distinguishes confidence intervals, Bayesian credible intervals and prediction intervals. Supports communicating bounds and interpretation directly rather than forcing readers to infer them.

18. **Scientific model uncertainty review (2022) — Insights into the quantification and reporting of model-related uncertainty across different disciplines.** https://pmc.ncbi.nlm.nih.gov/articles/PMC9712693/

   Cross-disciplinary review noting that uncertainty has multiple sources and no universal taxonomy; includes natural variability, knowledge/model uncertainty and language/interpretation uncertainty. Supports AL-601's extensible typed representation and explicit unknown categories.

## 3. Interpretation limits

- JCGM measurement guidance is not a universal model for uncertainty in language, hypotheses, cognition, social systems or policy.
- The 2026 amendment is recorded because it appears in the official JCGM publication catalogue; exact implementation requirements must be read from the normative amendment before any measurement calculation is implemented.
- Monte Carlo propagation requires a defined model and input distributions. It cannot repair missing dependence information, invalid model assumptions or semantic ambiguity.
- Aleatoric/epistemic decomposition is context-dependent and may not be uniquely identifiable from observed data.
- A probability distribution is meaningful only relative to a target, conditioning information, support and model. A probability-like model score is not automatically a calibrated probability.
- Proper scoring rules evaluate forecasts under a specified outcome process and scoring setup. They do not certify truth, causal validity, source independence or future-domain calibration.
- Confidence, credible, prediction and tolerance intervals are not interchangeable. Their numeric similarity does not establish semantic equivalence.
- Communication recommendations are context-sensitive. Rewording or visualization must retain exact technical meaning and be reviewed by the responsible assessor where necessary.
- This dossier is documentary research. It does not claim that AL-601 has been implemented, calibrated, empirically validated or connected to live owner services.
