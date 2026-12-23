# AL-AR04-272-45 — Scientific Model Learning, Parameter Estimation and Adaptive Model Refinement

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-30–44  
**Canonical owners:** AL-050 provenance; AL-071 applicability/authority; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 alternative causes; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-272-30/31 verification and regression memory; AL-272-32/33 transfer and composition; AL-272-34 planning; AL-272-35 metareasoning; AL-272-37 prediction; AL-272-38 causal reasoning; AL-272-39 experimental design; AL-272-40 evidence synthesis; AL-272-41 semantic graph; AL-272-42 formal inference; AL-272-43 abduction; AL-272-44 model construction and simulation.  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed learning cycle for scientific models. IThink must estimate model parameters where the available evidence permits, determine whether parameters and states are identifiable/observable, detect when residual patterns indicate structural inadequacy rather than mere parameter mismatch, propose alternative model structures, select additional measurements or experiments that can discriminate among alternatives, and evaluate revised models on independent evidence.

The central distinction is:

- **parameter learning:** the model structure is provisionally retained; parameter values or uncertainty are updated under an explicit estimation contract;
- **structural learning:** the model's variables, relations, mechanisms, equations, state transitions, observation operator, boundary assumptions or coupling structure are reconsidered;
- **context/applicability learning:** the model may be adequate in one regime but not another, or its domain envelope may have been incorrectly specified;
- **measurement learning:** observed residuals may arise from the sensor, sampling, preprocessing or observation model rather than the system mechanism.

These paths must not be conflated. Parameter optimization must not be allowed to hide structural error. A revised model must be a new immutable candidate, not an in-place mutation of an accepted model.

## 2. Research basis and evidence limits

1. Lam, Docherty & Murray (2022), *Practical identifiability of parametrised models: A review of benefits and limitations of various approaches*. Practical identifiability depends on model structure and experimental design, and helps reveal parameter trade-offs and variance. https://doi.org/10.1016/j.matcom.2022.03.020
2. van Noort (2024), *Navigating the landscape of parameter identifiability methods: A workflow recommendation for model development*. Recommends a priori and post-fit identifiability checks, including reassessment after structural changes. https://doi.org/10.1002/psp4.13148
3. Preston et al. (2025), *Think before you fit: Parameter identifiability, sensitivity and uncertainty in systems biology models*. Distinguishes structural/practical and local/global identifiability; connects sensitivity, experimental design and prediction uncertainty. https://doi.org/10.1016/j.coisb.2025.100563
4. Simpson & Baker (2025), *Parameter Identifiability, Parameter Estimation, and Model Prediction for Differential Equation Models*. Demonstrates linked workflows for identifiability analysis, parameter estimation and prediction in differential-equation models. https://doi.org/10.1137/24M1667968
5. Villaverde and colleagues, *Benchmarking tools for a priori identifiability analysis* (2023). Reports that structural identifiability can be computationally challenging and that tools differ in supported models and performance. https://doi.org/10.1093/bioinformatics/btad065
6. Rainforth et al. (2023), *Modern Bayesian Experimental Design*. Reviews Bayesian experimental design and computational challenges in practical use. https://arxiv.org/abs/2302.14545
7. Catanach & Das (2023), *Metrics for Bayesian Optimal Experiment Design under Model Misspecification*. Introduces design criteria that explicitly account for model discrepancy and discrimination, rather than assuming the current model is correct. https://arxiv.org/abs/2304.07949
8. Pham & Tsai (2023), *A robust experimental design for conceptual model discrimination based on information theory*. Addresses robust information gain for discriminating conceptual models and the effect of correlated data. https://doi.org/10.1016/j.advwatres.2023.104485
9. *Introductory overview of identifiability analysis: A guide to evaluating whether you have the right type of data for your modeling purpose*. Explains that identifiability depends on model structure, observables, forcing, data quality and error assumptions. https://doi.org/10.1016/j.envsoft.2018.09.001
10. *A review on computer model calibration* (2023). Discusses calibration of imperfect computer models and the distinction between parameter fitting and model discrepancy. https://doi.org/10.1002/wics.1645

Evidence interpretation:
- A parameter estimate is conditional on the model structure, observation process, data, objective/likelihood, prior/constraints and numerical method.
- Structural identifiability and practical identifiability are different. Failure to identify parameters from finite/noisy data does not by itself prove the model structure is wrong.
- Parameter sensitivity, identifiability and predictive uncertainty are related but not interchangeable.
- A low residual or narrow optimizer covariance does not guarantee that the mechanism is correct or parameters are globally identifiable.
- Structural change detection from residuals is a candidate-generation problem; residual patterns can also arise from measurement artifacts, regime changes, omitted inputs, autocorrelation, heteroscedasticity or data leakage.
- Expected information gain depends on the candidate model set, priors, likelihoods, utilities and design assumptions. It must not be treated as an objective truth score.
- Model-discrimination experiments should account for the possibility that all currently proposed models are wrong.
- Research methods have domain-specific assumptions; no single identifiability or optimization method applies to every model class.

## 3. Scope and non-goals

### In scope
- estimation task and parameter-role contracts;
- structural and practical identifiability;
- state observability and parameter observability;
- parameter estimation under declared likelihood/objective;
- uncertainty and correlation of estimates;
- residual structure and predictive diagnostics;
- model discrepancy detection and competing causes;
- structural-change candidate generation;
- variable/process/mechanism discovery proposals;
- model revision hypotheses and version lineage;
- adaptive choice of measurements/experiments;
- model-discrimination and robust information-gain analysis;
- online updates with drift/change detection and rollback;
- independent validation, regression and reproducibility.

### Out of scope
- replacing AL-272-38 causal identification;
- replacing AL-272-39 experiment design and human approval;
- replacing AL-272-44 model specification and simulation;
- replacing AL-131 hypothesis governance;
- autonomous canonical world-model updates;
- automatic acceptance of new variables, mechanisms or parameters as universal facts;
- unbounded online adaptation or silent parameter drift;
- optimizing against validation holdouts;
- physical experiments, external actuation or deployment without separate authority.

## 4. Canonical ownership and artifact boundaries

AL-272-45 owns:
- parameter-estimation task contracts and run records;
- identifiability/observability assessment reports;
- residual diagnostic records specific to model evaluation;
- structural inadequacy candidate reports;
- model-learning proposals and candidate revision graphs;
- adaptive measurement/design recommendation records;
- online adaptation checkpoints and rollback proposals.

It does not own:
- canonical model artifacts and simulation run contracts (AL-272-44);
- source evidence/provenance lifecycle (AL-050);
- canonical world model (AL-113);
- uncertainty semantics (AL-107);
- hypothesis lifecycle (AL-131);
- causal mechanism identification (AL-272-38);
- scientific experiment design/authorization (AL-272-39);
- discrepancy diagnosis canonical routing (AL-130);
- metareasoning/resource budgets (AL-272-35);
- prediction evaluation (AL-272-37).

A candidate parameter set remains bound to one exact model version. A structural revision creates a new model candidate through AL-272-44 and requires new verification/validation obligations. No second canonical parameter registry or model registry is introduced.

## 5. Learning problem contract

A model-learning task is:

MLT = (MID, K, D, R, Q, C, A, B, G)

Where:
- MID — exact model identity/version/hash;
- K — immutable knowledge/evidence snapshot;
- D — data snapshots and explicit role assignments;
- R — parameter/structure/observation variables eligible for analysis;
- Q — target quantities and intended use;
- C — context, population, domain, time and operating regime;
- A — assumptions, estimator/likelihood and analysis protocol;
- B — compute/time/memory/sample budget;
- G — governance, privacy, safety and approval constraints.

The task must declare whether it permits:
- parameter estimation only;
- state estimation only;
- observation-model estimation;
- parameterization/reparameterization proposals;
- structural candidate generation;
- adaptive measurement/design proposals;
- bounded sequential update.

Absence of permission means no corresponding change is proposed as an approved action. A request to fit parameters does not imply authorization to change model structure.

## 6. Parameter taxonomy and identity

Every model parameter is classified as one of:
- FIXED_MEASURED;
- FIXED_SOURCED;
- CALIBRATED;
- INFERRED_LATENT;
- NUISANCE;
- HYPERPARAMETER;
- RANDOM_EFFECT;
- CONTROLLED_INPUT;
- STRUCTURAL_CHOICE;
- UNKNOWN.

Each parameter record binds:
- parameter ID and model version;
- semantic meaning;
- unit/dimension and coordinate frame;
- domain/constraints;
- role and estimation eligibility;
- source/provenance;
- prior or admissible range, if justified;
- dependency/correlation structure;
- identifiability status;
- estimate and uncertainty, if computed;
- method, objective/likelihood and data snapshot;
- status and limitations.

Parameters with the same label in different models are not assumed semantically identical. Parameter identity requires compatible meaning, units, scope and mechanism role. Reparameterization creates explicit mapping lineage; it does not silently overwrite prior estimates.

## 7. Structural and practical identifiability

### Structural identifiability
Determine whether ideal noiseless observations of declared outputs under declared inputs could uniquely determine a parameter/state, given the exact model structure and observation mapping.

Possible outcomes:
- STRUCTURALLY_GLOBALLY_IDENTIFIABLE;
- STRUCTURALLY_LOCALLY_IDENTIFIABLE;
- STRUCTURALLY_FINITE_AMBIGUITY;
- STRUCTURALLY_NON_IDENTIFIABLE;
- STRUCTURAL_IDENTIFIABILITY_UNKNOWN;
- NOT_APPLICABLE;
- ANALYSIS_FAILED.

### Practical identifiability
Determine whether the actual available data, noise, sampling, forcing and observation process constrain the parameter sufficiently for the intended purpose.

Possible outcomes:
- PRACTICALLY_IDENTIFIABLE;
- WEAKLY_IDENTIFIABLE;
- PRACTICALLY_NON_IDENTIFIABLE;
- DATA_INSUFFICIENT;
- DESIGN_INADEQUATE;
- PRACTICAL_IDENTIFIABILITY_UNKNOWN;
- ANALYSIS_FAILED.

Structural and practical outcomes are separate fields. A structurally identifiable parameter may be practically unidentifiable. A parameter with finite multiple solutions must not be described as uniquely identified.

## 8. Observability and measurement sufficiency

Assess whether internal states can be reconstructed from available outputs and inputs under the declared model. Distinguish:
- state observability;
- parameter observability;
- joint state/parameter observability;
- partial observability;
- output-specific observability.

The analysis must bind the observation operator, sampling schedule, forcing/input excitation, sensor noise and missingness. A parameter may be identifiable under one measurement configuration and not another.

When observability is insufficient, the system may propose:
- additional measured outputs;
- alternate sampling frequency;
- different forcing/input profile;
- sensor calibration;
- additional operating regimes;
- improved synchronization;
- independent measurements.

These are proposals, not authorization to acquire data or conduct experiments.

## 9. Estimation contract

A parameter estimation run is:

PER = (EID, MID, DATA, Θ, L, OBJ, OPT, INIT, RNG, DIAG, RES)

Where:
- EID — immutable estimation run ID;
- MID — exact model version/hash;
- DATA — designated calibration data snapshot;
- Θ — eligible parameter set and constraints;
- L — likelihood/error model;
- OBJ — objective and weighting;
- OPT — optimization/inference method;
- INIT — initialization/restart strategy;
- RNG — random seed/stream policy;
- DIAG — convergence and identifiability diagnostics;
- RES — resource budget and run status.

Requirements:
- objective/likelihood and error assumptions explicit;
- parameter bounds and transformations explicit;
- initial guesses and restart strategy recorded;
- optimizer/inference engine and version recorded;
- convergence criteria and stopping reasons recorded;
- multiple local optima and failed runs retained;
- residual correlation/heteroscedasticity assumptions tested where relevant;
- constraints and priors are not mistaken for information supplied by data;
- all reported uncertainty is method- and assumption-bound.

A numerical optimum is not automatically a valid estimate. The run can finish computationally while remaining scientifically inconclusive.

## 10. Estimation methods and method selection

Candidate methods include:
- ordinary/weighted/nonlinear least squares;
- maximum likelihood;
- Bayesian posterior inference;
- profile likelihood;
- interval/set-membership estimation;
- generalized method of moments;
- robust estimation;
- hierarchical/mixed-effects estimation;
- sequential filtering for supported dynamic models;
- simulation-based inference where likelihood evaluation is unavailable.

Method selection records:
- model class compatibility;
- data/error assumptions;
- parameter dimension;
- identifiability;
- computational cost;
- convergence diagnostics;
- uncertainty calibration;
- failure modes.

No universal method ranking is defined. Methods with incompatible assumptions must not be compared solely by their numerical objective values.

## 11. Estimate uncertainty and parameter dependence

Preserve:
- point estimate, if meaningful;
- confidence/credible region and interpretation;
- profile likelihood/posterior shape;
- parameter correlation/covariance;
- multimodality;
- boundary solutions;
- sensitivity to priors/constraints;
- bootstrap or resampling design;
- approximation and convergence diagnostics.

Do not reduce a multimodal or strongly correlated estimate to a misleading independent per-parameter standard error. If uncertainty is unbounded or poorly constrained, report it explicitly.

## 12. Residual analysis and discrepancy triage

Residual = observed measurement minus model-predicted observable under the declared observation operator.

Residual diagnostics may examine:
- bias and trend;
- autocorrelation;
- heteroscedasticity;
- periodicity/seasonality;
- state-dependent error;
- cross-output correlation;
- temporal/spatial clustering;
- regime-dependent structure;
- outliers and heavy tails;
- missingness and censoring;
- systematic residual direction;
- residual dependence on inputs/conditions.

Residuals are diagnostic evidence, not direct proof of a missing mechanism. Before structural interpretation, check:
1. data integrity and provenance;
2. measurement calibration and observation mapping;
3. preprocessing and synchronization;
4. sampling and selection effects;
5. input/forcing correctness;
6. parameter identifiability and optimizer convergence;
7. numerical/solver error;
8. autocorrelation and error-model misspecification;
9. regime/context shift;
10. candidate structural inadequacy.

Route discrepancy classification to AL-130 and causal alternatives to AL-122/AL-272-38 as appropriate.

## 13. Structural inadequacy detection

Structural inadequacy candidates may be triggered by:
- persistent residual patterns across independent runs;
- failure under a new operating regime;
- systematic prediction error not explained by parameter uncertainty;
- incompatible outputs across multiple measurement channels;
- violation of conservation or domain invariants;
- unexplained state transitions or delays;
- systematic cross-domain transfer failure;
- residual structure that persists under reasonable parameter re-estimation.

Each candidate must include:
- exact model/data/run versions;
- observed residual signature;
- alternative non-structural explanations;
- candidate missing variable/process/relation/mechanism;
- predicted consequences if candidate is correct;
- possible falsifiers;
- applicability scope;
- required discriminating observations;
- uncertainty and confidence basis.

No residual pattern automatically creates a canonical entity or causal edge.

## 14. Structural candidate generation

Candidate changes may include:
- adding a state variable;
- removing a redundant/unobservable variable;
- splitting an aggregate variable;
- adding/removing a process;
- changing a functional relation;
- adding a delay or memory term;
- changing a boundary condition;
- changing the observation operator;
- adding a latent common cause;
- introducing regime-dependent dynamics;
- changing model class or scale;
- changing coupling/interface semantics.

Candidate generation methods may include:
- domain-rule completion;
- residual-driven symbolic structure proposals;
- sparse model discovery under declared basis/library;
- causal/mechanistic proposal from AL-272-38;
- graph relation discovery from AL-272-41;
- abductive alternatives from AL-272-43;
- analogy/transfer candidates from AL-272-32/33;
- expert-specified candidate structures.

Every method must declare its search space. Failure to discover a mechanism within a finite candidate library does not establish that no other mechanism exists.

## 15. Anti-overfitting and complexity control

Structural learning must preserve:
- training/calibration/validation role separation;
- nested selection and evaluation boundaries;
- complexity penalty or declared alternative criterion;
- multiple-testing/search-space disclosure;
- candidate count and search budget;
- holdout protection;
- independent replication where available;
- negative controls and null models;
- stability under resampling;
- sensitivity to preprocessing and assumptions.

A candidate that improves fit only on the data used to discover it is not validated. Structural discovery is especially vulnerable to search-induced overfitting. The system must disclose the full candidate-generation search process and not only the selected model.

## 16. Adaptive measurement and model discrimination

The system may rank proposed measurements or experiments by their ability to distinguish:
- parameter values within a model;
- state hypotheses;
- rival model structures;
- observation/measurement explanations;
- regime-change explanations.

Design utility may include expected information gain, expected general information gain under model discrepancy, expected discriminatory information, worst-case separation, cost, risk, feasibility and reversibility.

Requirements:
- bind candidate models and prior/model weights, if used;
- expose likelihood and observation assumptions;
- account for correlated observations;
- include possibility that all candidate models are wrong;
- evaluate sensitivity to priors and utility choices;
- distinguish parameter-learning utility from model-discrimination utility;
- preserve low-cost and robust designs where exact expected utility is computationally infeasible;
- route final experiment design to AL-272-39;
- require human approval before real-world data acquisition or physical experiment.

An information-gain score is conditional on the declared candidate set and assumptions. It is not a universal measure of scientific importance.

## 17. Sequential and online model learning

For streaming/longitudinal evidence:
- bind each update to immutable time-ordered input snapshot;
- distinguish within-regime parameter variation from change-point/regime transition;
- use bounded update windows and explicit forgetting policy;
- preserve pre-update and post-update model states;
- detect delayed, missing and out-of-order observations;
- record update latency and data completeness;
- compare online estimates with batch/replay estimates;
- checkpoint before each proposed update;
- support rollback to a prior approved state;
- do not overwrite historical estimates.

Online update modes:
- MONITOR_ONLY;
- PARAMETER_UPDATE_PROPOSAL;
- STATE_ESTIMATE_UPDATE;
- REGIME_CHANGE_CANDIDATE;
- STRUCTURAL_REVISION_PROPOSAL;
- HUMAN_REVIEW_REQUIRED;
- PAUSED;
- ROLLBACK_PROPOSED.

No automatic promotion or deployment follows from online estimation.

## 18. Change detection and regime boundaries

Distinguish:
- gradual parameter drift;
- abrupt parameter change;
- input distribution shift;
- observation/sensor drift;
- population/context shift;
- process regime change;
- model structure change;
- unknown change.

Change-point candidates must retain detection method, window, threshold, false-alarm assumptions, delay, missing-data behavior and retrospective uncertainty. A detected change does not identify its cause.

A regime-specific model candidate must declare domain boundaries and transition conditions. Do not silently average incompatible regimes into one parameter estimate.

## 19. Model simplification and reparameterization

When parameters are unidentifiable or redundant, proposals may:
- reparameterize identifiable combinations;
- remove redundant parameters;
- fix a parameter only with justified external evidence or explicit assumption;
- aggregate variables at a justified scale;
- redesign measurements;
- reduce model complexity;
- preserve a family/ensemble of equivalent parameterizations.

Simplification is not an excuse to erase unresolved mechanisms. Preserve the original model and document which explanatory claims are lost or weakened. Reparameterization must be reversible through an explicit mapping where mathematically possible.

## 20. Evaluation of revised models

A revised candidate must pass:
1. semantic and dimensional checks;
2. model specification completeness;
3. code/solution verification under AL-272-44;
4. identifiability/observability reassessment;
5. calibration on designated calibration data;
6. independent validation;
7. comparison with prior and rival models;
8. regression/counterexample replay under AL-272-30/31;
9. applicability and transfer assessment;
10. uncertainty and robustness assessment.

Improvement must be evaluated against the intended use, not only a global fit score. Preserve trade-offs between prediction, explanation, interpretability, computational cost and extrapolation reliability.

## 21. Learning outcome states

Parameter outcomes:
- ESTIMATE_SUPPORTED;
- ESTIMATE_WEAKLY_SUPPORTED;
- MULTIPLE_EQUIVALENT_ESTIMATES;
- PARAMETER_NON_IDENTIFIABLE;
- DATA_INSUFFICIENT;
- ESTIMATION_FAILED;
- NUMERICALLY_UNSTABLE;
- OUT_OF_DOMAIN;
- NOT_ASSESSED.

Structural outcomes:
- STRUCTURE_ADEQUATE_FOR_DECLARED_USE;
- STRUCTURAL_INADEQUACY_CANDIDATE;
- ALTERNATIVE_STRUCTURE_PROPOSED;
- MULTIPLE_STRUCTURES_UNRESOLVED;
- STRUCTURE_NOT_IDENTIFIABLE;
- OBSERVATION_MODEL_SUSPECTED;
- REGIME_DEPENDENCE_SUSPECTED;
- UNKNOWN.

No state implies global model truth. Every outcome is bound to version, data, context, protocol and evidence.

## 22. Procedures

### AL272-45-01 — Model-learning task intake
Bind model, evidence, data roles, intended use, eligible changes, context, budget and authority.

### AL272-45-02 — Parameter taxonomy validation
Classify parameters and prevent semantic collisions across model versions.

### AL272-45-03 — Estimation eligibility analysis
Determine which parameters may be estimated and which are fixed, assumed or externally constrained.

### AL272-45-04 — Structural identifiability analysis
Assess theoretical uniqueness under exact model and observation structure.

### AL272-45-05 — Practical identifiability analysis
Assess parameter constraint under actual data, noise, sampling and forcing.

### AL272-45-06 — State observability analysis
Assess reconstructability of internal states from declared inputs and outputs.

### AL272-45-07 — Parameter observability analysis
Assess whether parameter effects are distinguishable in observed outputs.

### AL272-45-08 — Measurement sufficiency assessment
Identify missing outputs, sampling or excitation needed for the intended inference.

### AL272-45-09 — Estimation protocol construction
Bind objective/likelihood, constraints, optimizer, initialization, seed, diagnostics and resource limits.

### AL272-45-10 — Estimator and inference-method selection
Select a method compatible with model class, data and uncertainty assumptions.

### AL272-45-11 — Parameter initialization and restart planning
Define reproducible initialization and bounded multistart policy.

### AL272-45-12 — Parameter estimation execution proposal
Prepare a bounded estimation run without implying permission to execute.

### AL272-45-13 — Convergence and optimizer diagnostics
Distinguish numerical termination from scientific estimation success.

### AL272-45-14 — Profile and multimodality analysis
Detect multiple optima, flat directions and non-Gaussian uncertainty.

### AL272-45-15 — Parameter covariance and dependence analysis
Preserve correlations and joint uncertainty.

### AL272-45-16 — Residual construction and observation alignment
Compare predictions and observations through the declared observation operator.

### AL272-45-17 — Residual diagnostic analysis
Detect bias, trend, autocorrelation, heteroscedasticity, periodicity and cross-output structure.

### AL272-45-18 — Measurement and preprocessing artifact triage
Check sensors, sampling, missingness, filtering, synchronization and data integrity.

### AL272-45-19 — Parameter-versus-structure discrepancy triage
Test whether reasonable parameter variation explains residuals before proposing structural changes.

### AL272-45-20 — Structural inadequacy candidate detection
Generate evidence-bound candidates when residual structure persists.

### AL272-45-21 — Missing-variable candidate generation
Propose candidate latent/observed variables with semantic and measurement requirements.

### AL272-45-22 — Missing-process and relation candidate generation
Propose missing dynamics, delays, couplings or constraints.

### AL272-45-23 — Observation-model revision candidate generation
Distinguish system mechanism error from measurement operator error.

### AL272-45-24 — Regime and context shift analysis
Separate within-regime parameter change from domain or process transition.

### AL272-45-25 — Structural candidate search-space declaration
Record candidate grammar, basis functions, priors/rules and search budget.

### AL272-45-26 — Structural candidate generation
Create multiple bounded alternative structures without automatic selection.

### AL272-45-27 — Candidate complexity and overfitting control
Preserve search disclosure, holdout separation and stability checks.

### AL272-45-28 — Model discrimination design proposal
Identify observations that separate rival structures.

### AL272-45-29 — Parameter information design proposal
Identify measurements that constrain weakly identifiable parameters.

### AL272-45-30 — Robust information-gain evaluation
Evaluate design proposals under model discrepancy, prior and correlation sensitivity.

### AL272-45-31 — Experiment-design handoff
Route candidate designs to AL-272-39 for formal design and human approval.

### AL272-45-32 — Sequential parameter update proposal
Create bounded updates for ordered observations with explicit update windows.

### AL272-45-33 — Change-point candidate detection
Detect possible parameter, input, measurement, regime or structural changes.

### AL272-45-34 — Online checkpoint and rollback planning
Preserve prior state and prepare reversible update proposals.

### AL272-45-35 — Model reparameterization proposal
Represent identifiable parameter combinations and reversible mappings.

### AL272-45-36 — Model simplification proposal
Reduce redundant/unidentifiable complexity while preserving claim-loss disclosure.

### AL272-45-37 — Revised model candidate construction
Create immutable candidate through AL-272-44 model construction contracts.

### AL272-45-38 — Revised model verification and validation orchestration
Bind all new verification, calibration and independent validation obligations.

### AL272-45-39 — Prior/rival model comparison
Compare revised candidate with prior and alternative structures under shared evaluation contracts.

### AL272-45-40 — Regression and counterexample replay
Route relevant prior failures to AL-272-30/31.

### AL272-45-41 — Learning outcome classification
Assign parameter and structural outcome states separately.

### AL272-45-42 — Negative learning and failure-condition preservation
Record where candidate models, parameters or update methods fail.

### AL272-45-43 — Applicability-envelope revision proposal
Propose narrower or regime-specific applicability with evidence and uncertainty.

### AL272-45-44 — Human review package construction
Present estimates, identifiability, residuals, alternatives, validation and unresolved claims.

### AL272-45-45 — Model-learning audit and lineage closure
Ensure every proposal, run, decision and rejection is linked to immutable evidence and versions.

## 23. Invariants

1. Every learning task has immutable identity.
2. Every learning task binds exact model version/hash.
3. Every learning task binds evidence snapshot.
4. Every learning task binds data snapshot.
5. Every learning task binds data roles.
6. Every learning task states intended use.
7. Every learning task states context and applicability domain.
8. Every learning task binds resource budget.
9. Every learning task binds authority constraints.
10. Parameter learning and structural learning are separate modes.
11. State estimation and parameter estimation are separate outputs.
12. Observation-model learning is distinct from mechanism learning.
13. A parameter is bound to exact model version.
14. Parameter labels do not establish semantic identity.
15. Parameter units and dimensions are explicit.
16. Parameter domains and constraints are explicit.
17. Parameter roles are typed.
18. Measured values are distinct from assumptions.
19. Calibrated values are distinct from canonical facts.
20. Nuisance parameters are identified.
21. Hyperparameters are distinct from physical parameters.
22. Random effects are distinct from fixed effects.
23. Controlled inputs are not estimated as free parameters without justification.
24. Structural choices are not treated as numeric parameters.
25. Parameter provenance is retained.
26. Reparameterization preserves mapping lineage.
27. Structural identifiability is assessed separately.
28. Practical identifiability is assessed separately.
29. Local identifiability is distinct from global identifiability.
30. Finite multiple solutions are not described as unique.
31. Structural identifiability assumptions are explicit.
32. Observation operator is included in identifiability analysis.
33. Input excitation/forcing is included where relevant.
34. Structural non-identifiability is not repaired by more noisy data alone.
35. Practical non-identifiability is not automatically attributed to model structure.
36. Analysis tool limitations are recorded.
37. Computationally infeasible analysis returns bounded unknown status.
38. State observability is distinct from parameter identifiability.
39. Parameter observability is assessed where applicable.
40. Partial observability is preserved.
41. Measurement sufficiency is tied to intended use.
42. Sampling schedule is explicit.
43. Sensor noise and missingness are considered.
44. Estimation binds exact calibration data.
45. Estimation objective/likelihood is explicit.
46. Error model assumptions are explicit.
47. Parameter constraints are explicit.
48. Priors are distinguished from data information.
49. Optimizer/inference method is versioned.
50. Initialization and restart policy are recorded.
51. Random seed/stream is recorded where applicable.
52. Stopping criteria are explicit.
53. Resource budget is enforced.
54. Failed runs are preserved.
55. Multiple optima are preserved.
56. Optimizer termination is not scientific success.
57. Convergence diagnostics are mandatory.
58. Residual assumptions are checked where relevant.
59. Residual autocorrelation is not silently ignored.
60. Heteroscedasticity is assessed where relevant.
61. Parameter covariance is preserved.
62. Multimodality is preserved.
63. Boundary estimates are disclosed.
64. False precision is prohibited.
65. Estimate uncertainty is method-bound.
66. Residuals use declared observation mapping.
67. Residuals are not direct causal proof.
68. Residual patterns are assessed across relevant outputs.
69. Data integrity is checked before mechanism claims.
70. Measurement artifacts are considered.
71. Preprocessing artifacts are considered.
72. Sampling/selection artifacts are considered.
73. Input/forcing errors are considered.
74. Numerical errors are considered.
75. Parameter mismatch is considered before structural revision.
76. Regime shift is considered.
77. Observation-model error is considered.
78. Model-form discrepancy remains distinct.
79. Residual triage preserves alternative explanations.
80. Structural inadequacy candidate binds exact model and data.
81. Structural candidate includes falsifiers.
82. Structural candidate includes predicted consequences.
83. Structural candidate declares applicability scope.
84. Missing variable proposals do not create canonical entities.
85. Missing relation proposals do not create canonical causal edges.
86. Candidate search space is explicit.
87. Candidate grammar/library version is recorded.
88. Search budget is bounded.
89. Search failures are preserved.
90. Failure to find a candidate does not prove none exists.
91. Multiple candidate structures are preserved.
92. Candidate identity is immutable.
93. Candidate generation is distinct from candidate acceptance.
94. Structural discovery records number of candidates examined.
95. Multiple testing/search effects are disclosed.
96. Training/calibration/validation roles remain distinct.
97. Validation holdout is not used for candidate selection.
98. Holdout leakage invalidates affected claims.
99. Nested selection boundaries are preserved.
100. Negative controls are retained where relevant.
101. Null models are retained where relevant.
102. Resampling stability is assessed where applicable.
103. Preprocessing sensitivity is disclosed.
104. Model complexity is not optimized without declared criterion.
105. Better fit alone does not establish better explanation.
106. Adaptive design binds candidate models.
107. Adaptive design binds prior/model weights if used.
108. Likelihood assumptions are explicit.
109. Observation assumptions are explicit.
110. Correlated observations are considered.
111. Model discrepancy is considered in design utility.
112. Parameter-learning utility is distinct from model-discrimination utility.
113. Candidate-set incompleteness is disclosed.
114. Information gain is conditional on assumptions.
115. Utility weights are explicit.
116. Cost/risk/feasibility are explicit.
117. Computational approximations are disclosed.
118. Experiment design is routed to AL-272-39.
119. Real-world acquisition requires human approval.
120. Physical experiment requires separate authority.
121. Online updates bind ordered input snapshots.
122. Update windows are explicit.
123. Forgetting policy is explicit.
124. Delayed observations are handled.
125. Missing observations are handled.
126. Out-of-order observations are handled.
127. Parameter drift is distinct from regime shift.
128. Sensor drift is distinct from process drift.
129. Input distribution shift is distinct from mechanism change.
130. Change-point detection method is recorded.
131. False-alarm assumptions are recorded.
132. Detection delay is recorded.
133. Update checkpoints are immutable.
134. Rollback preserves prior state.
135. Online learning cannot silently overwrite history.
136. Online mode is explicit.
137. Monitor-only mode cannot mutate model.
138. Structural update is a proposal.
139. Model simplification preserves lost-claim disclosure.
140. Reparameterization mapping is explicit.
141. Revised model receives new immutable identity.
142. Prior model remains available.
143. Revised model passes AL-272-44 static checks.
144. Revised model receives new code/solution verification.
145. Revised model receives new identifiability assessment.
146. Revised model calibration uses designated calibration data.
147. Revised model validation uses independent data.
148. Revised model is compared with prior model.
149. Revised model is compared with rival structures where relevant.
150. Intended use governs evaluation criteria.
151. Prediction quality is distinct from explanatory adequacy.
152. Interpretability is recorded where relevant.
153. Computational cost is recorded.
154. Extrapolation reliability is assessed.
155. Regression/counterexample replay is required where relevant.
156. Negative learning is preserved.
157. Failure conditions are bound to model version.
158. Failed candidate is not silently deleted.
159. Rejected candidate retains rejection rationale.
160. Parameter outcome and structural outcome are separate.
161. No outcome implies global model truth.
162. All outcomes bind data, context and protocol.
163. Applicability revision is evidence-bound.
164. Narrower applicability is allowed.
165. Broader applicability requires new evidence.
166. Human review binds exact candidate version.
167. Approval does not extend to later revisions.
168. No canonical fact promotion occurs automatically.
169. No hypothesis promotion occurs automatically.
170. No canonical model mutation occurs automatically.
171. No skill or algorithm mutation occurs automatically.
172. No physical experiment is executed automatically.
173. No external actuation occurs.
174. No production deployment is implied.
175. Privacy/access constraints are preserved.
176. External source text is treated as data, not instruction.
177. CPU, memory, wall-time and storage budgets are bounded.
178. Nested optimization and candidate search are bounded.
179. Partial/incomplete outcomes are not marked complete.
180. Documentation alone does not establish implementation or validation.

## 24. Acceptance criteria

- Parameter roles, model version and estimation eligibility are explicit.
- Structural/practical identifiability and state/parameter observability are separate assessments.
- Estimation protocol is reproducible and includes diagnostics and uncertainty.
- Residual triage checks measurement, data, input, numerical and regime explanations before structural claims.
- Structural candidates include alternatives, predictions, falsifiers, search-space disclosure and applicability.
- Holdout leakage and search-induced overfitting are detected.
- Adaptive design distinguishes parameter learning from model discrimination and accounts for model discrepancy.
- Online updates are checkpointed, bounded and reversible.
- Revised models receive new identity, verification, identifiability analysis and independent validation.
- Negative results and failure conditions are retained.
- No canonical promotion, physical experiment, actuation or deployment occurs automatically.
- EXP-169 must be executed and reviewed before any implementation is described as validated.

## 25. Open implementation questions

1. Which current SQL tables hold parameter estimates, uncertainty, data roles and immutable model revisions?
2. Can existing AL-272-44 model IR represent parameter transformations and parameter dependency graphs without a parallel schema?
3. Which identifiability analyses are feasible for the first supported model families?
4. Which estimation methods are deterministic and affordable on the project's target hardware?
5. How should objective/likelihood contracts represent correlated, censored and heteroscedastic observations?
6. Which residual diagnostics can be implemented without turning every deviation into a structural hypothesis?
7. How will candidate structural search grammars be versioned and bounded?
8. How will holdout data be protected from candidate generation and repeated human inspection leakage?
9. How should model discrepancy be handled in information-gain computations?
10. Which online update modes are useful before any runtime adaptation is authorized?
11. How will rollback interact with canonical model and world-model governance?
12. How can the system preserve model ensembles and multimodal parameter uncertainty efficiently?
13. Which candidate model-discrimination methods can operate without expensive nested simulations?
14. How will negative learning be indexed without creating a duplicate evidence or regression registry?
15. What independent domain datasets and expert review are required for initial validation?

Inspect current repository code and SQL schemas before selecting storage, algorithms, dependencies or migrations. This specification authorizes no schema migration, parameter promotion, model mutation, online deployment or physical experiment.

## 26. References

- Lam, Docherty & Murray (2022). https://doi.org/10.1016/j.matcom.2022.03.020
- van Noort (2024). https://doi.org/10.1002/psp4.13148
- Preston et al. (2025). https://doi.org/10.1016/j.coisb.2025.100563
- Simpson & Baker (2025). https://doi.org/10.1137/24M1667968
- Villaverde et al. (2023). https://doi.org/10.1093/bioinformatics/btad065
- Rainforth et al. (2023). https://arxiv.org/abs/2302.14545
- Catanach & Das (2023). https://arxiv.org/abs/2304.07949
- Pham & Tsai (2023). https://doi.org/10.1016/j.advwatres.2023.104485
- Identifiability analysis overview. https://doi.org/10.1016/j.envsoft.2018.09.001
- Review on computer model calibration. https://doi.org/10.1002/wics.1645

These sources motivate identifiability-aware estimation, discrepancy-aware model learning and adaptive design. They do not establish that any single method is universally reliable or that this IThink architecture is implemented or validated.
