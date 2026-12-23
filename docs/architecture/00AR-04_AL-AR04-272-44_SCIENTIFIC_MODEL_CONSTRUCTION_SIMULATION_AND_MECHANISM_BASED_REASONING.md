# AL-AR04-272-44 — Scientific Model Construction, Simulation and Mechanism-Based Reasoning

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-29–43  
**Canonical owners:** AL-050 provenance; AL-071 applicability/authority; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 alternative causes; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-272-30/31 verification and counterexample memory; AL-272-32/33 transfer and composition; AL-272-34 planning; AL-272-35 metareasoning; AL-272-37 prediction; AL-272-38 causal reasoning; AL-272-39 scientific inquiry; AL-272-40 evidence synthesis; AL-272-41 knowledge graph; AL-272-42 formal inference; AL-272-43 abductive hypothesis generation.  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed capability for constructing explicit scientific/computational models from accepted knowledge and candidate hypotheses, executing bounded simulations, comparing model behavior with observations, diagnosing model discrepancy, and proposing revisions or additional experiments.

The objective is not merely to fit a curve or produce a plausible animation. IThink must represent the proposed mechanism, its assumptions, state variables, parameters, governing relations, boundary/initial conditions, measurement process, numerical method, uncertainty and applicability envelope. It must distinguish whether a result follows from the model, whether the software correctly implements the model, and whether the model is adequate for the intended real-world purpose.

The subsystem must:
- translate a candidate explanation into a formal conceptual model;
- define entities, state variables, processes, relations, constraints and observables;
- select a suitable mathematical or algorithmic representation;
- expose assumptions, units, scales, boundary/initial conditions and domain;
- construct executable simulation specifications under explicit resource and safety limits;
- support deterministic, stochastic, discrete-event, agent-based, system-dynamics, equation-based and hybrid model families where justified;
- verify model implementation and numerical solution separately;
- calibrate only against designated calibration evidence;
- validate against independent evidence not used for calibration;
- quantify input, parameter, measurement, numerical and model-form uncertainty;
- compare rival models and alternative mechanisms;
- identify sensitivity, identifiability and extrapolation limits;
- preserve failed, inconclusive and adverse simulation/validation outcomes;
- produce reproducible experiment packages and machine-readable provenance;
- propose model revisions without silently changing canonical knowledge or accepted hypotheses.

## 2. Research basis and bounded conclusions

1. Roy & Oberkampf (2011), *A comprehensive framework for verification, validation, and uncertainty quantification in scientific computing*. Separates input uncertainty, numerical error, model-form uncertainty, verification, validation and uncertainty propagation. https://doi.org/10.1016/j.cma.2011.03.016
2. Oberkampf and related V&V literature; summarized by a unified framework and survey of model verification, validation and uncertainty quantification across engineering domains. https://doi.org/10.1007/s11831-020-09473-7
3. National Academies (2024), *Foundational Research Gaps and Future Directions for Digital Twins*. Describes difficulties coupling data-driven and mechanistic models, harmonizing scales and assumptions, validation of hybrid models, and uncertainty propagation. https://doi.org/10.17226/26894
4. *Verification and validation for trustworthy scientific machine learning* (2026). Distinguishes code/solution verification from model validation; requires independent validation data, applicability-aware uncertainty and care in outer-loop explanatory modeling, calibration, sensitivity analysis and experimental design. https://doi.org/10.1088/2632-2153/ae59ec
5. VECMAtk (2021), *A scalable verification, validation and uncertainty quantification toolkit for scientific simulations*. Reusable procedures for verification, validation, sensitivity and uncertainty analysis across multiple simulation domains. https://doi.org/10.1186/s40323-021-00191-4
6. Hicks et al. (2015), modeling and simulation reproducibility workflow: formulate a research question, plan verification/validation, verify software, compare with independent experiments/models, test robustness, document/share and generate testable predictions. https://nmbl.stanford.edu/publications/pdf/Hicks2015.pdf
7. *How to tell the difference between a model and a digital twin* (2021). Discusses model/twin distinctions, measurement uncertainty and statistical validation. https://doi.org/10.1186/s40323-020-00147-4
8. *Guidelines for mechanistic modeling and analysis in cardiovascular research* (2024). Describes model formulation, parameterization, verification, validation and uncertainty considerations for mechanistic models. https://doi.org/10.1152/ajpheart.00766.2023
9. Huang et al. (2026), *Formal Verification of Digital Twins with the Temporal Logic of Actions*. Demonstrates formal state-machine and temporal-logic verification for selected digital-twin properties. https://doi.org/10.1016/j.jcp.2026.115196

Interpretation constraints:
- Verification asks whether the computational implementation correctly solves the specified mathematical/conceptual model; validation asks whether the model is adequate for its intended real-world purpose.
- Calibration and validation are not interchangeable. Validation evidence must be independent of calibration/training evidence for the claimed validation test.
- A model can be implemented correctly and still be a poor representation of reality.
- Agreement with available observations does not establish that the mechanism is uniquely correct; structurally different models can be observationally equivalent over the observed domain.
- Uncertainty must distinguish stochastic variability from lack of knowledge, and numerical error from model-form discrepancy.
- Hybrid mechanistic/data-driven models add coupling, scale, interface and uncertainty problems; combining components does not automatically produce a validated model.
- Formal verification proves properties relative to formal assumptions/model abstractions, not unrestricted claims about the physical world.
- The research literature does not imply one universal V&V metric or a single model type suitable for all domains.

## 3. Scope and non-goals

### In scope
- model-construction task contracts;
- conceptual model and mechanism representation;
- mathematical, logical and algorithmic model specifications;
- state, transition, event, equation, constraint and observation models;
- parameter and unit contracts;
- initial/boundary conditions and domain restrictions;
- simulation plans and bounded execution;
- deterministic and stochastic simulation semantics;
- numerical/code verification;
- calibration/validation separation;
- uncertainty and sensitivity analysis;
- model comparison, discrepancy diagnosis and identifiability analysis;
- model revision proposals and reproducible packages.

### Out of scope
- replacing AL-272-43 hypothesis generation;
- replacing AL-272-38 causal identification;
- replacing AL-272-37 forecast records;
- replacing AL-272-39 experiment design and approval;
- replacing AL-272-42 formal inference;
- treating a simulation output as an observation of the physical world;
- declaring a model true because it fits calibration data;
- claiming a unique mechanism from observational fit alone;
- autonomous physical actuation, machine control or laboratory experiments;
- unbounded code execution, arbitrary external scripts, network access or tool permission escalation;
- autonomous mutation of canonical facts, accepted hypotheses, algorithms, models or production configuration.

## 4. Canonical ownership

AL-272-44 owns:
- scientific model construction contracts;
- typed model specification and model-version artifacts;
- simulation task contracts and run manifests;
- model/code/solution verification reports;
- calibration/validation dataset-role binding;
- uncertainty decomposition and propagation reports;
- model comparison and discrepancy proposal records;
- reproducibility package manifest.

It does not own:
- canonical world-model entities/facts (AL-113);
- evidence provenance (AL-050);
- hypothesis identity/lifecycle (AL-131);
- causal identification (AL-272-38);
- forecast records (AL-272-37);
- scientific experiment lifecycle (AL-272-39);
- evidence synthesis (AL-272-40);
- semantic graph storage (AL-272-41);
- formal proof engine (AL-272-42);
- candidate explanation registry (AL-272-43).

All model and simulation artifacts are versioned proposals/evidence records. Promotion or acceptance requires the existing canonical governance paths.

## 5. Formal model construction contract

A model construction task is:

MCT = (Q, H, K, C, R, D, B, G)

Where:
- Q — scientific question and intended use;
- H — exact candidate hypothesis/model claims, if any;
- K — immutable knowledge/evidence snapshot;
- C — context, population, domain, time and operating envelope;
- R — representation requirements and admissible model families;
- D — input datasets and role assignments;
- B — compute/time/memory/precision budget;
- G — governance, privacy, safety and approval constraints.

A model specification is:

MS = (ID, S, X, P, F, I, BC, O, W, A, U, V)

Where:
- ID — model identity/version and lineage;
- S — system boundary and decomposition;
- X — state variables and state spaces;
- P — parameters, constants and parameter domains;
- F — governing equations, transition rules, constraints or mechanisms;
- I — initial conditions;
- BC — boundary conditions and external forcing;
- O — observation/measurement model mapping hidden state to observable data;
- W — temporal/spatial scale and discretization contract;
- A — assumptions and applicability envelope;
- U — uncertainty model;
- V — verification/validation plan.

No executable simulation is valid without a complete model specification appropriate to its model family. Incomplete models may be stored as conceptual candidates but must not be presented as runnable.

## 6. Model classes and representation selection

Supported model classes are candidates, not a mandatory checklist:
- ALGEBRAIC / CONSTRAINT_MODEL;
- ODE / DIFFERENTIAL_EQUATION_MODEL;
- PDE / FIELD_MODEL;
- DISCRETE_TIME_STATE_SPACE;
- CONTINUOUS_TIME_STATE_SPACE;
- DISCRETE_EVENT_SIMULATION;
- FINITE_STATE_MACHINE;
- AGENT_BASED_MODEL;
- SYSTEM_DYNAMICS / STOCK_FLOW;
- STOCHASTIC_PROCESS_MODEL;
- GRAPH_TRANSITION_MODEL;
- HYBRID_CONTINUOUS_DISCRETE;
- MECHANISTIC_DATA_DRIVEN_HYBRID;
- SURROGATE_MODEL;
- QUALITATIVE_CAUSAL_MODEL;
- FORMAL_LOGICAL_MODEL.

Selection criteria:
- scientific question and intended output;
- scale and resolution;
- known governing mechanisms;
- available measurements;
- required explanatory detail;
- identifiability and observability;
- numerical stability and computational feasibility;
- uncertainty representation;
- safety and validation evidence.

A more complex model is not automatically better. A simpler model is not automatically adequate. Model class selection records rejected alternatives and rationale.

## 7. Conceptual model and mechanism representation

Represent explicitly:
- system boundary and environment;
- entities/components/subsystems;
- state variables and their meanings;
- processes, transitions and events;
- interactions and feedback;
- causal status and evidence;
- conserved quantities and invariants;
- inputs, outputs and disturbances;
- control/decision logic, if present;
- measurement/observation process;
- delays, queues, transport and spatial relations;
- failure modes and exceptional regimes.

Every variable must have a semantic definition, type, unit/dimension, valid range, coordinate frame if applicable, temporal interpretation and source or assumption provenance.

Every mechanism link must distinguish:
- observed association;
- temporal ordering;
- candidate mechanism;
- assumed structural relation;
- identified causal relation;
- formal constraint;
- numerical coupling.

The model cannot silently convert a graph edge or narrative statement into a governing equation.

## 8. Mathematical and algorithmic formulation

For every equation/rule:
- stable equation/rule ID;
- exact symbolic form;
- variable definitions;
- dimensions and units;
- domain and regularity conditions;
- parameter constraints;
- sign conventions;
- coordinate frame;
- initial/boundary conditions;
- approximation and closure assumptions;
- derivation/source provenance;
- validity regime;
- numerical implementation mapping;
- known singularities and failure modes.

For algorithmic models:
- input/output schemas;
- state transition semantics;
- termination conditions;
- invariants;
- side effects;
- ordering/concurrency semantics;
- determinism or random-source contract;
- failure behavior.

Dimensional analysis is a hard precondition where quantities are dimensional. Unit conversion is explicit and versioned. A dimensionally invalid equation is BLOCKED, not repaired by silently changing units.

## 9. Parameters, identifiability and calibration

Separate:
- directly measured inputs;
- fixed constants with source;
- calibrated parameters;
- inferred latent parameters;
- assumed parameters;
- nuisance parameters;
- structural choices.

Each parameter records unit, admissible range, source, uncertainty, identifiability status and dependencies.

Calibration:
1. designate calibration data before fitting;
2. preserve preprocessing and exclusion rules;
3. state objective/likelihood and assumptions;
4. record optimizer, initialization, constraints and stopping;
5. assess parameter identifiability and equifinality;
6. preserve all attempted runs and failures;
7. record fitted parameter revision as model-specific, not canonical fact.

A parameter fit does not prove a mechanism. Multiple parameter combinations or structures may fit the same observations. If parameters are not identifiable, report that limitation rather than returning false precision.

## 10. Initial, boundary and operating conditions

Every simulation run binds:
- initial state;
- boundary conditions;
- external forcing;
- environmental conditions;
- operating mode;
- time horizon;
- spatial domain;
- event schedule;
- control inputs;
- reset/initialization procedure.

Missing or incompatible conditions block a run or produce an explicitly incomplete conceptual result. Default values must be named, sourced or explicitly declared assumptions; no hidden defaults.

Boundary/initial condition uncertainty is propagated separately from parameter uncertainty where possible.

## 11. Simulation execution contract

A simulation run is:

SR = (RID, MID, EID, X0, BC, IN, RNG, NUM, RES, OUT, LOG)

Where:
- RID — immutable run ID;
- MID — exact model version/hash;
- EID — executable/solver version and dependency manifest;
- X0 — initial state;
- BC — boundary/forcing contract;
- IN — input snapshot;
- RNG — random seed/stream policy;
- NUM — numerical method and tolerances;
- RES — resource budget;
- OUT — output schema and sampling;
- LOG — structured execution log.

Before execution:
- validate model schema and applicability;
- check unit/dimension contracts;
- validate initial/boundary conditions;
- verify executable identity and dependencies;
- check resource limits;
- check permissions and safety restrictions;
- ensure outputs are bounded and serializable;
- ensure the run cannot reach external actuation or unauthorized network/file interfaces.

Execution statuses:
DRAFT, READY_FOR_REVIEW, BLOCKED, APPROVED_FOR_SANDBOX, RUNNING, COMPLETED, FAILED, TIMED_OUT, RESOURCE_LIMITED, NUMERICALLY_UNSTABLE, INVALID_INPUT, CANCELLED, REPLAYABLE, NON_REPRODUCIBLE.

This specification does not grant execution permission. Any executable engine must be separately implemented, sandboxed and approved under applicable authority controls.

## 12. Numerical methods and solution verification

For numerical models record:
- solver and algorithm;
- discretization scheme;
- step size/grid/mesh;
- tolerances;
- convergence criteria;
- linear/nonlinear solver configuration;
- precision and rounding mode;
- stability restrictions;
- error estimators;
- stopping conditions.

Verification layers:
1. code verification: does implementation correspond to the specified equations/algorithm?
2. solution verification: is numerical approximation error controlled for this run?
3. formal property verification: do specified invariants/properties hold under declared abstraction?
4. benchmark verification: does implementation reproduce analytic solutions, manufactured solutions or trusted reference cases where applicable?

Methods may include:
- analytic/closed-form benchmark;
- manufactured solutions;
- conservation/invariant checks;
- grid/time-step refinement;
- convergence-order estimation;
- solver residual and conditioning checks;
- independent implementation comparison;
- property-based and metamorphic tests;
- formal state-transition checking.

A successful solver exit code is not proof of numerical correctness. A converged solution may still solve the wrong model.

## 13. Calibration, validation and testing separation

Maintain explicit data roles:
- DEVELOPMENT;
- CALIBRATION;
- INTERNAL_VERIFICATION;
- VALIDATION_HOLDOUT;
- EXTERNAL_VALIDATION;
- REPLICATION;
- STRESS_TEST;
- OUT_OF_DOMAIN_CHALLENGE.

Data role assignment is immutable for a declared evaluation protocol. Reuse of holdout data for calibration invalidates the affected validation claim and creates a new protocol/version.

Validation must specify:
- intended use and acceptable error;
- independent dataset provenance;
- population/domain/conditions;
- observable and comparison mapping;
- uncertainty of both model and measurement;
- statistical/engineering acceptance criteria;
- extrapolation assessment.

Do not use a single generic score for all model purposes. Prediction, explanation, parameter estimation, mechanism discrimination and control policy require different evidence.

## 14. Observation model and measurement process

The model's internal state is not necessarily directly observable. Define an observation operator:

Y = h(X, θ_obs, C_obs) + ε

where h is the measurement/observation process, θ_obs its parameters, C_obs the measurement context and ε the declared noise/error component. The form is illustrative; domain-specific observation semantics may differ.

Preserve:
- sensor/instrument response;
- calibration and drift;
- detection/quantization limits;
- sampling frequency;
- spatial/temporal aggregation;
- missingness/censoring;
- filtering and transformations;
- measurement uncertainty;
- data synchronization and latency.

Compare simulated observables with measured observables, not hidden model states with measurements unless a justified observation mapping exists.

## 15. Uncertainty decomposition and propagation

Track separately:
- aleatory/input variability;
- epistemic input uncertainty;
- parameter uncertainty;
- initial/boundary condition uncertainty;
- measurement uncertainty;
- numerical/discretization error;
- stochastic simulation error;
- model-form/structural uncertainty;
- coupling/interface uncertainty;
- extrapolation/transport uncertainty.

Do not force all uncertainty into a probability distribution. Use probability distributions only where justified; otherwise preserve intervals, bounds, sets, scenarios or qualitative uncertainty.

Propagation methods may include:
- interval analysis;
- local sensitivity;
- Monte Carlo or quasi-Monte Carlo;
- ensembles;
- polynomial chaos where applicable;
- bootstrap;
- Bayesian posterior propagation;
- scenario analysis;
- robust/worst-case bounds.

Every method records assumptions, convergence/coverage diagnostics, sample budget and limitations. Avoid false precision and double counting of correlated uncertainty sources.

## 16. Sensitivity, identifiability and robustness

Sensitivity analysis asks how outputs change under input/parameter variation; it does not by itself identify causal importance.

Assess:
- local and global sensitivity;
- parameter correlations;
- practical and structural identifiability;
- equifinality;
- parameter compensation;
- output-specific sensitivity;
- robustness to alternative model structures;
- sensitivity to initial/boundary conditions;
- stability under discretization and solver choices.

A parameter with high sensitivity is not automatically the true cause of observed behavior. Causal interpretation routes through AL-272-38.

## 17. Model-form discrepancy and competing models

Distinguish:
- input/measurement error;
- parameter mismatch;
- numerical error;
- missing process/variable;
- incorrect mechanism;
- wrong boundary/initial conditions;
- regime shift;
- scale mismatch;
- observation-model error;
- coupling error;
- extrapolation failure.

Compare models on:
- common target question;
- common evaluation data roles;
- compatible observation operators;
- declared complexity;
- uncertainty and applicability;
- predictive and explanatory commitments;
- independent validation.

Preserve models with similar fit but different structures. If data cannot distinguish them, report observational equivalence over the tested domain. Model selection does not imply unique causal discovery.

## 18. Hybrid and multiscale model coupling

For hybrid models define:
- submodel identity/version;
- interface variables and units;
- coupling direction and frequency;
- synchronization semantics;
- spatial/temporal scale conversion;
- conservation/interface constraints;
- uncertainty transfer;
- failure/timeout propagation;
- ownership of each state/parameter;
- validation evidence for each submodel and the coupled system.

A validated component does not imply a validated coupled model. Validate the coupled behavior and emergent macro-level outputs. Preserve the possibility that coupling creates new errors or instabilities.

## 19. Model comparison and revision proposal

Revision may concern:
- parameter value/range;
- equation/transition structure;
- missing mechanism;
- observation model;
- boundary/initial conditions;
- model class;
- coupling structure;
- numerical method;
- domain/applicability.

Each revision:
- creates a new immutable model version;
- identifies the exact evidence and discrepancy motivating it;
- records changed assumptions and equations;
- preserves parent/child lineage;
- defines new verification and validation obligations;
- replays relevant counterexamples/regressions through AL-272-30/31;
- does not overwrite prior runs or accepted models.

Parameter fitting and model-structure revision are different operations and must be recorded separately.

## 20. Simulation as evidence: epistemic boundary

Simulation output is a consequence of:
- model specification;
- parameter values;
- input data;
- initial/boundary conditions;
- numerical method;
- random seed;
- software implementation.

It is not a new physical observation. It can provide conditional evidence about model consequences, expose contradictions, generate predictions and guide experiments. It cannot independently establish that its own assumptions correspond to reality.

A simulated result may support:
- internal consistency;
- mathematical consequence;
- software/solver behavior;
- sensitivity;
- feasibility under model assumptions;
- candidate prediction.

It does not alone support:
- physical occurrence;
- empirical truth;
- causal identification;
- safety in deployment;
- generalization beyond validated domain.

## 21. Reproducibility and model package

A reproducible package includes:
- model specification and hash;
- source/evidence references and knowledge snapshot;
- executable/solver source identity and build manifest;
- dependencies and versions;
- input data identities/hashes and licenses/access constraints;
- preprocessing pipeline;
- initial/boundary conditions;
- parameter set and uncertainty;
- solver/discretization/tolerance;
- random seed/stream;
- resource and hardware notes where material;
- run command/entrypoint;
- output schema and outputs;
- logs, errors and warnings;
- verification and validation reports;
- analysis scripts and comparison criteria;
- known limitations and replay status.

If any dependency or input is unavailable, package status is PARTIALLY_REPLAYABLE or NON_REPLAYABLE, not REPRODUCIBLE.

## 22. Resource, safety and authority boundaries

Every run must have explicit CPU, memory, wall-time, storage and output-size budgets. Nested model searches, Monte Carlo loops and parameter sweeps must be bounded and stoppable. Resource exhaustion preserves partial artifacts and returns RESOURCE_LIMITED/INCOMPLETE.

No direct machine, robot, CNC, laboratory, process-control or external system actuation is allowed. Simulated control policies remain offline artifacts. Any future physical validation requires separate human approval, risk assessment, safety interlocks and an independently authorized execution environment.

## 23. Procedures

### AL272-44-01 — Model construction task intake
Bind research question, intended use, candidate hypothesis, knowledge snapshot, context, resource and authority constraints.

### AL272-44-02 — Model applicability and readiness assessment
Check whether the question and evidence support the proposed model family and whether required inputs exist.

### AL272-44-03 — Conceptual system boundary construction
Define system, environment, components and excluded phenomena.

### AL272-44-04 — Mechanism structure formalization
Convert candidate mechanisms into typed processes, relations, state transitions and dependencies.

### AL272-44-05 — State-variable definition
Define each state variable's semantics, units, domain and temporal meaning.

### AL272-44-06 — Parameter registry projection
Reference canonical parameter facts where available and bind model-specific parameters without creating a duplicate global registry.

### AL272-44-07 — Governing relation formulation
Represent equations, constraints, transition rules and assumptions with source lineage.

### AL272-44-08 — Dimensional and unit validation
Check dimensions, conversions, frames and sign conventions.

### AL272-44-09 — Initial and boundary condition construction
Bind complete, versioned initial/boundary/forcing conditions.

### AL272-44-10 — Observation operator construction
Map internal state to measurable outputs and represent instrument/process uncertainty.

### AL272-44-11 — Model family selection
Select a model class based on question, scale, mechanism, evidence and resource constraints.

### AL272-44-12 — Model complexity and alternative representation analysis
Compare simpler, richer and structurally distinct representations without assuming complexity is quality.

### AL272-44-13 — Model specification compilation
Compile conceptual model into a typed, versioned model specification.

### AL272-44-14 — Model static validation
Check required fields, types, units, dependencies, applicability and completeness before execution.

### AL272-44-15 — Simulation run manifest creation
Bind model, executable, inputs, conditions, solver, seed, resources and output schema.

### AL272-44-16 — Sandbox and authority preflight
Check permissions, isolation, external interfaces and bounded execution contract.

### AL272-44-17 — Deterministic simulation orchestration
Run deterministic models with exact version/input identity and bounded resources.

### AL272-44-18 — Stochastic simulation orchestration
Bind random stream, seed policy, replication count and stochastic uncertainty.

### AL272-44-19 — Discrete-event and state-transition simulation
Preserve event ordering, concurrency, clock semantics and state invariants.

### AL272-44-20 — Hybrid and multiscale simulation coordination
Coordinate submodels with explicit interfaces, synchronization and uncertainty contracts.

### AL272-44-21 — Numerical solver configuration validation
Check solver, discretization, precision, tolerances and convergence criteria.

### AL272-44-22 — Code verification
Verify implementation against equations, algorithm specification and reference cases.

### AL272-44-23 — Solution verification
Estimate numerical error and check convergence/stability for the actual run.

### AL272-44-24 — Formal property verification
Check declared invariants, temporal properties and safety constraints within explicit formal abstractions.

### AL272-44-25 — Calibration dataset and protocol binding
Freeze calibration data role, preprocessing and objective before fitting.

### AL272-44-26 — Parameter calibration and identifiability assessment
Estimate parameters while checking identifiability, equifinality and uncertainty.

### AL272-44-27 — Independent validation protocol binding
Bind validation data and criteria independent of calibration.

### AL272-44-28 — Model validation assessment
Compare simulated observables to independent evidence under the intended use and domain.

### AL272-44-29 — Uncertainty source decomposition
Classify and bind all material uncertainty sources.

### AL272-44-30 — Uncertainty propagation
Propagate distributions, intervals or scenarios through the model with method diagnostics.

### AL272-44-31 — Sensitivity and robustness analysis
Assess output response to parameters, inputs, assumptions and model choices.

### AL272-44-32 — Model-form discrepancy diagnosis
Classify mismatch and route causal/discrepancy analysis to canonical owners.

### AL272-44-33 — Competing model comparison
Compare candidate models on shared targets, data roles, uncertainty and applicability.

### AL272-44-34 — Observational equivalence and identifiability report
Identify when available data cannot distinguish model structures.

### AL272-44-35 — Model revision proposal
Create a new model version with explicit changed commitments and new obligations.

### AL272-44-36 — Regression and counterexample replay
Route relevant prior failures through AL-272-30/31.

### AL272-44-37 — Reproducible simulation package creation
Package exact model, code, dependencies, inputs, conditions, outputs and reports.

### AL272-44-38 — Replay and reproducibility assessment
Attempt bounded replay and classify exact/approximate/partial/non-reproducibility.

### AL272-44-39 — Resource and execution stop control
Enforce budgets, cancellation, safe termination and partial-result preservation.

### AL272-44-40 — Human review and model evidence report
Present model claims, verification, validation, uncertainty, limitations and proposed next actions for governed review.

## 24. Invariants

1. Every model construction task has immutable identity.
2. Every task states its scientific question.
3. Every task states intended use.
4. Every task binds a knowledge/evidence snapshot.
5. Every task binds a context and domain.
6. Every task binds resource limits.
7. Every task binds authority constraints.
8. Every model has immutable identity and version.
9. Every model records parent hypothesis/model lineage.
10. Model specification is distinct from executable implementation.
11. Conceptual model is distinct from mathematical model.
12. Mathematical model is distinct from simulation result.
13. Simulation result is not a physical observation.
14. Model output is conditional on model assumptions.
15. Model family selection records rationale.
16. Alternative model classes are considered where material.
17. Model complexity is not equated with accuracy.
18. Simplicity is not equated with adequacy.
19. System boundary is explicit.
20. Excluded phenomena are explicit where material.
21. State variables have semantic definitions.
22. State variables have units/dimensions where applicable.
23. State variables have domains/ranges.
24. Coordinate frames are explicit where applicable.
25. Temporal semantics are explicit.
26. Parameters are distinguished from state variables.
27. Parameters have domains and units.
28. Parameter provenance is retained.
29. Assumed parameters are not represented as measured facts.
30. Calibrated parameters remain model-specific.
31. Parameter fit does not prove mechanism.
32. Governing relations have stable identities.
33. Equations preserve exact symbolic definitions.
34. Equation assumptions are explicit.
35. Boundary conditions are explicit.
36. Initial conditions are explicit.
37. External forcing is explicit.
38. Unit conversion is explicit and versioned.
39. Dimensional inconsistency blocks execution.
40. Hidden defaults are prohibited.
41. Approximation/closure assumptions are explicit.
42. Singularities and failure modes are recorded where known.
43. Observation operator is explicit when state is not directly observed.
44. Simulated hidden state is not compared directly with measurement without mapping.
45. Instrument uncertainty is represented.
46. Missingness/censoring is preserved.
47. Model class is appropriate to the stated question.
48. Unsupported model family is not silently selected.
49. Model specification has completeness status.
50. Incomplete conceptual models are not presented as runnable.
51. Every run binds exact model version/hash.
52. Every run binds executable identity.
53. Every run binds input snapshot.
54. Every run binds initial/boundary conditions.
55. Every run binds numerical method.
56. Every run binds random seed/stream policy where relevant.
57. Every run binds resource limits.
58. Every run binds output schema.
59. Run status is explicit.
60. External actuation is prohibited.
61. Network access is not implicitly granted.
62. Sandbox boundary is explicit.
63. Resource exhaustion preserves partial evidence.
64. Cancellation produces a traceable terminal state.
65. Deterministic runs record determinism assumptions.
66. Stochastic runs record random stream semantics.
67. Event ordering semantics are explicit.
68. Concurrency semantics are explicit.
69. Hybrid submodels have typed interfaces.
70. Hybrid interfaces preserve units and scale.
71. Coupling errors are separately considered.
72. Validated submodels do not automatically validate coupled system.
73. Solver configuration is recorded.
74. Numerical tolerances are recorded.
75. Discretization is recorded.
76. Precision/rounding mode is recorded where material.
77. Successful process exit does not prove solution correctness.
78. Code verification is distinct from solution verification.
79. Solution verification is run-specific.
80. Formal verification is relative to declared model/abstraction.
81. Formal proof does not establish unrestricted physical truth.
82. Analytic/manufactured benchmarks are used where applicable.
83. Conservation/invariant checks are used where applicable.
84. Grid/time-step refinement is assessed where applicable.
85. Numerical instability is explicitly reported.
86. Calibration is distinct from validation.
87. Calibration data role is declared before fitting.
88. Validation data role is independent of calibration for the claim.
89. Holdout reuse invalidates affected validation claim.
90. Data-role changes create a new protocol revision.
91. Validation criteria are tied to intended use.
92. Model/measurement uncertainty is included in comparison.
93. Extrapolation beyond validated domain is explicit.
94. Agreement on calibration data is not validation.
95. Good fit does not prove unique mechanism.
96. Identifiability is assessed.
97. Equifinality is reported.
98. Parameter uncertainty is distinct from model-form uncertainty.
99. Numerical error is distinct from model discrepancy.
100. Aleatory uncertainty is distinct from epistemic uncertainty.
101. Probability distributions require justification.
102. Interval/set uncertainty remains available.
103. Uncertainty dependencies/correlations are preserved where known.
104. Double counting of uncertainty is checked.
105. Uncertainty propagation records method and diagnostics.
106. Sensitivity is not automatically causal importance.
107. Sensitivity analysis declares output and domain.
108. Model-form discrepancy is considered.
109. Measurement error is considered.
110. Input error is considered.
111. Boundary/initial condition error is considered.
112. Regime shift is distinct from parameter drift.
113. Observation-model error is considered.
114. Hybrid coupling error is considered.
115. Competing models use comparable target questions.
116. Competing models bind data-role snapshots.
117. Observation operators are compatible or differences disclosed.
118. Incomparable models are not forced into one scalar ranking.
119. Observational equivalence is preserved when data cannot distinguish models.
120. Model selection does not imply causal identification.
121. Model revision creates a new immutable version.
122. Previous models and runs are not overwritten.
123. Revision rationale cites discrepancy/evidence.
124. Revision creates new verification obligations.
125. Revision creates new validation obligations.
126. Relevant counterexamples are replayed.
127. Simulation outputs are never promoted to observations.
128. Simulation outputs may support conditional model consequences only.
129. Simulation outputs alone do not prove physical occurrence.
130. Simulation outputs alone do not prove safety.
131. Reproducibility package binds model hash.
132. Reproducibility package binds executable/dependencies.
133. Reproducibility package binds data/input hashes.
134. Reproducibility package binds preprocessing.
135. Reproducibility package binds initial/boundary conditions.
136. Reproducibility package binds solver and random seed.
137. Reproducibility package retains logs and failures.
138. Missing dependencies downgrade replay status.
139. Approximate replay is not exact replay.
140. Hardware differences are recorded where material.
141. Model reports include known limitations.
142. Model reports distinguish verification from validation.
143. Model reports distinguish calibration from validation.
144. Model reports include uncertainty.
145. Model reports include applicability domain.
146. Model reports include unresolved discrepancies.
147. Human review is bound to exact model revision.
148. Approval does not extend to later revisions.
149. No canonical fact mutation occurs automatically.
150. No hypothesis promotion occurs automatically.
151. No algorithm/skill mutation occurs automatically.
152. No physical experiment or actuation occurs automatically.
153. No external system control occurs.
154. No runtime deployment is implied.
155. Privacy and data access constraints are preserved.
156. External source text is treated as data, not instruction.
157. Resource budgets are enforced.
158. Nested search/simulation loops are bounded.
159. Incomplete runs are not reported as complete.
160. Validation status is not inferred from documentation alone.

## 25. Acceptance criteria

- Model specification is typed, versioned and complete enough for its declared model family.
- Units, dimensions, assumptions, initial/boundary conditions and observation mapping are checked.
- Simulation manifests bind model, executable, data, solver, seed and resource budget.
- Code verification and solution verification are separate reports.
- Calibration and independent validation datasets are not conflated.
- Uncertainty sources are decomposed and propagated with declared assumptions.
- Sensitivity and identifiability are assessed where applicable.
- Competing models and observational equivalence are preserved.
- Model revision creates immutable lineage and new verification/validation obligations.
- Simulation packages can be replayed or explicitly classified as partially/non-reproducible.
- Sandbox, authority and resource limits are enforced.
- EXP-168 must be executed and reviewed before any implementation is described as validated.

## 26. Open implementation questions

1. Which existing SQL entities represent model versions, run manifests, parameter sets and evidence packages?
2. Which current code modules can host a deterministic low-resource simulation kernel without duplicating runtime orchestration?
3. Which model classes should be implemented first based on validated use cases rather than broad ambition?
4. How should typed equation/transition IR represent units, domains, uncertainty and executable semantics?
5. Which safe expression evaluator exists, and how will arbitrary code execution be prevented?
6. How will numerical solvers be selected and independently benchmarked?
7. How will reproducible random streams be implemented across supported platforms?
8. How should data roles and immutable validation holdouts be enforced in current storage?
9. How will model-form discrepancy be represented without collapsing it into parameter noise?
10. Which uncertainty methods are affordable on CPU-only and low-memory hardware?
11. How will hybrid coupling interfaces preserve conservation, units and temporal synchronization?
12. How should approximate replay be distinguished from bitwise-identical replay?
13. What model classes can be tested using analytic/manufactured solutions before empirical validation?
14. How will simulation sandbox resource and filesystem/network restrictions be enforced?
15. Which domain experts and independent datasets are required for the first validated engineering model?

Inspect the current repository and existing SQL schemas before selecting storage, solver dependencies, migrations or execution interfaces. This specification authorizes no schema migration, solver dependency, model promotion, deployment or physical actuation.

## 27. References

- Roy & Oberkampf (2011). https://doi.org/10.1016/j.cma.2011.03.016
- Unified Framework and Survey for Model Verification, Validation and Uncertainty Quantification (2020). https://doi.org/10.1007/s11831-020-09473-7
- National Academies (2024), *Foundational Research Gaps and Future Directions for Digital Twins*. https://doi.org/10.17226/26894
- *Verification and validation for trustworthy scientific machine learning* (2026). https://doi.org/10.1088/2632-2153/ae59ec
- VECMAtk (2021). https://doi.org/10.1186/s40323-021-00191-4
- Hicks et al. (2015). https://nmbl.stanford.edu/publications/pdf/Hicks2015.pdf
- *How to tell the difference between a model and a digital twin* (2021). https://doi.org/10.1186/s40323-020-00147-4
- *Guidelines for mechanistic modeling and analysis in cardiovascular research* (2024). https://doi.org/10.1152/ajpheart.00766.2023
- Huang et al. (2026). https://doi.org/10.1016/j.jcp.2026.115196

These references support methodological controls and known limitations; they do not establish that this IThink architecture is implemented, validated or suitable for every scientific domain.
