# AL-AR04-272-46 — Scientific Model Discovery, Symbolic Regression and Equation Structure Induction

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-30–45  
**Canonical owners:** AL-050 provenance; AL-071 applicability/authority; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 latent common causes and alternative explanations; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-210 construct validity; AL-272-32/33 transfer and schema induction; AL-272-35 metareasoning; AL-272-37 prediction; AL-272-38 causal reasoning; AL-272-39 experiment design; AL-272-40 evidence synthesis; AL-272-41 knowledge graph; AL-272-42 formal inference; AL-272-43 abduction; AL-272-44 model construction/simulation; AL-272-45 parameter estimation and adaptive refinement.  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed capability for discovering candidate mathematical relationships and governing equations from observations, experimental datasets, simulation traces and existing scientific knowledge.

The system must search for equation structure rather than merely estimate coefficients in a preselected formula. It must produce inspectable symbolic expressions, preserve alternative structures, account for units and domains, expose its search process, test candidates on independent evidence, and state exactly what the evidence does and does not support.

The target is not a single "best formula" oracle. It is a reproducible discovery process that returns a versioned family of equation candidates, their assumptions, evidence, uncertainty, limitations, counterexamples and next discriminating measurements.

A discovered expression is a mathematical candidate. It is not automatically:
- a physical law;
- a causal mechanism;
- a canonical world-model fact;
- an approved engineering design equation;
- a generally valid relationship outside the sampled domain.

## 2. Research basis and evidence limits

### 2.1 Symbolic regression and interpretable equation discovery

- Udrescu & Tegmark (2020), *AI Feynman: A physics-inspired method for symbolic regression*. Demonstrates recursive equation search exploiting symmetry, separability, compositionality and dimensional analysis; the authors explicitly note brute-force search is computationally prohibitive without decomposition. https://doi.org/10.1126/sciadv.aay2631
- Virgolin & Pissis (2022), *Symbolic Regression: a review*. Surveys expression search, representations, fitness/complexity trade-offs, benchmarks and open problems. https://doi.org/10.1007/s10462-023-10622-0
- Cranmer et al. / AI-Feynman line of work is treated as a family of techniques, not as a guaranteed general discovery algorithm.
- Brum et al. (2026), *Discovering equations from data: symbolic regression in dynamical systems*. Reviews current symbolic regression methods and benchmarks five methods on nine processes; results are benchmark- and method-dependent. https://doi.org/10.1088/2632-072X/ae3eed
- Guimerà & Sales-Pardo (2025), *Bayesian symbolic regression: Automated equation discovery from a physicists' perspective*. Discusses probabilistic model-space exploration, explicit assumptions and ensembles rather than reliance on one heuristic-selected expression. https://arxiv.org/abs/2507.19540

### 2.2 Sparse equation discovery and dynamical systems

- Brunton, Proctor & Kutz (2016), *Discovering governing equations from data by sparse identification of nonlinear dynamical systems*. Introduces sparse identification over a candidate function library for dynamical systems. https://doi.org/10.1073/pnas.1517384113
- Egan, Li & Carvalho (2024), *Automatically discovering ordinary differential equations from data with sparse regression*. Discusses denoising, sparse regression, bootstrap uncertainty and practical limitations including derivative quality and tuning. https://doi.org/10.1038/s42005-023-01516-2
- Cohen, Beykal & Bollas (2024), *Physics-informed genetic programming for discovery of partial differential equations from scarce and noisy data*. Demonstrates a PDE discovery method on four synthetic systems; this is evidence for a specific tested framework, not universal robustness. https://doi.org/10.1016/j.jcp.2024.113261
- *Towards data-driven discovery of governing equations in geosciences* (2024), reviews symbolic regression and sparse-selection approaches and stresses physical interpretation and validation after equation generation. https://doi.org/10.1038/s43247-024-01760-6

### 2.3 Domain knowledge, physical constraints and dimensional analysis

- *A computational framework for physics-informed symbolic regression with straightforward integration of domain knowledge* (2023), demonstrates incorporation of domain knowledge and structural constraints into symbolic regression. https://doi.org/10.1038/s41598-023-28328-2
- *AI Feynman* dimensional-analysis procedure uses dimension vectors to reduce the search space and identify dimensionless variables. https://pmc.ncbi.nlm.nih.gov/articles/PMC7159912/
- *Potential for equation discovery with AI in the climate sciences* (2025), reviews equation discovery, sparse regression and application-specific limitations. https://doi.org/10.5194/esd-16-475-2025

### 2.4 Evidence limits that govern this specification

- Symbolic regression is a search over a declared expression language and finite computational budget. Failure to find an equation is not proof that no equation exists.
- Multiple expressions can be observationally equivalent over a finite domain. Data alone may not identify a unique symbolic form.
- A low training error does not establish a correct equation; flexible expression search can overfit, especially when the search process repeatedly observes the validation set.
- Derivative-based discovery can amplify measurement noise. Smoothing, weak/integral formulations, denoising and uncertainty propagation introduce their own assumptions and bias.
- Sparse regression assumes a useful candidate library and sparsity structure. Missing basis terms, correlated columns, scaling and threshold choices can change the selected equation.
- Dimensional consistency is necessary for many physical equations but is not sufficient to establish truth. Dimensionless functions and constants, coordinate conventions and domain-specific units require explicit handling.
- Symmetry, invariance, conservation and monotonicity constraints are useful only when their domain and assumptions are justified.
- A symbolic expression may be algebraically equivalent to another expression while having different numerical stability, singularities or valid domains.
- Benchmarks with known ground truth test recovery under their generation assumptions; success on synthetic benchmarks does not prove discovery quality on real systems.
- No single method family is universally best. Method choice must depend on data quality, system class, noise, sample size, dimensionality, derivative availability, compute budget and domain knowledge.

## 3. Scope and non-goals

### In scope
- equation-discovery task contracts;
- variable and observable selection;
- expression grammar and typed symbolic representation;
- dimensional algebra and dimensionless transformation;
- candidate-library and symbolic-regression search;
- sparse regression and genetic/evolutionary expression search;
- Bayesian/model-ensemble equation exploration;
- symmetry, invariance, separability and compositionality tests;
- algebraic, functional, ODE, PDE, difference, constraint and constitutive equation candidates;
- derivative-aware and weak/integral discovery formulations;
- noise, missingness and measurement-error handling;
- complexity/accuracy Pareto analysis;
- symbolic equivalence and numerical behavior comparison;
- candidate uncertainty and stability analysis;
- independent validation and falsification;
- counterexample-driven refinement;
- model-discrimination experiment proposals;
- reproducible search manifests and bounded resource governance.

### Out of scope
- replacing AL-272-44 model construction/simulation;
- replacing AL-272-45 parameter estimation and structural revision governance;
- replacing AL-272-38 causal identification;
- replacing AL-272-39 experiment design/authorization;
- replacing AL-272-42 formal inference;
- treating neural-network surrogates as symbolic equations without explicit extraction and verification;
- automatic declaration of scientific laws;
- automatic canonical world-model or ontology mutation;
- automatic engineering certification or production deployment;
- autonomous physical experiments or external actuation.

## 4. Canonical ownership and boundaries

AL-272-46 owns:
- equation-discovery task contracts;
- expression grammar/version declarations;
- candidate search manifests and trace summaries;
- symbolic equation candidate records;
- candidate-family and equivalence-class analysis reports;
- dimension/symmetry/invariance validation reports;
- discovery-specific stability and holdout diagnostics;
- equation-discovery comparison and human-review packages.

It does not own:
- canonical variable/entity identity or world-model storage (AL-113);
- source/evidence lifecycle (AL-050);
- canonical uncertainty semantics (AL-107);
- hypothesis promotion (AL-131);
- causal identification (AL-272-38);
- scientific experiment design/approval (AL-272-39);
- simulation and model artifact lifecycle (AL-272-44);
- parameter estimation and model revision (AL-272-45);
- generic formal inference (AL-272-42);
- generic regression/counterexample memory (AL-272-31).

Do not create a second canonical equation registry, entity registry, provenance store or model store. Candidate artifacts are linked to canonical systems through existing ownership contracts. Candidate discovery is a proposal state, never a permission grant.

## 5. Equation-discovery task contract

An equation-discovery task is:

EDT = (D, V, Y, T, G, P, C, S, B, H)

Where:
- D — immutable dataset/evidence snapshot and provenance;
- V — candidate explanatory variables with semantic identities and units;
- Y — target observable, state derivative, flux, constraint residual or relation;
- T — temporal/spatial/contextual indexing and sampling design;
- G — expression grammar and permitted operator families;
- P — physical/domain constraints and their evidence status;
- C — context, population, operating regime and intended use;
- S — data partition and evaluation protocol;
- B — bounded compute, memory, wall-time and search budget;
- H — human authority, privacy, safety and review constraints.

The task must state whether it seeks:
- static input-output relation;
- algebraic constraint;
- constitutive relation;
- state-transition/difference equation;
- ordinary differential equation;
- partial differential equation;
- integral/weak-form governing relation;
- conservation/balance relation;
- dimensionless relation;
- empirical approximation;
- unknown equation class.

An unknown class permits a broader search but requires broader uncertainty and complexity disclosure. Task intake must not silently convert a correlational target into a causal claim.

## 6. Variable and quantity contract

Every variable used by an equation candidate must bind:
- stable source/entity/concept reference;
- semantic definition;
- observed, derived, latent, controlled-input, state, parameter or target role;
- unit and dimension vector, or explicit dimensionless status;
- coordinate frame and sign convention where relevant;
- temporal/spatial resolution;
- measurement method and uncertainty;
- valid domain and missingness behavior;
- transformation/preprocessing lineage;
- evidence and applicability context.

Variable-name similarity does not establish semantic identity. Variables measured in different coordinate frames or with different definitions cannot be merged without an explicit transformation contract.

Derived features must preserve their source variables and transformation. A feature created by normalization is not silently treated as a native physical quantity.

## 7. Typed symbolic expression representation

Every candidate is stored as a typed expression tree/graph, not as an unparsed string.

Node categories include:
- VARIABLE;
- CONSTANT;
- PARAMETER;
- ADD;
- SUBTRACT;
- MULTIPLY;
- DIVIDE;
- POWER;
- ROOT;
- EXPONENTIAL;
- LOGARITHM;
- TRIGONOMETRIC;
- HYPERBOLIC;
- ABSOLUTE_VALUE;
- MINIMUM / MAXIMUM;
- PIECEWISE;
- DERIVATIVE;
- INTEGRAL;
- SUM / PRODUCT;
- DELAY;
- SHIFT;
- CONVOLUTION;
- FUNCTION_CALL;
- TENSOR / VECTOR / MATRIX operation;
- CONDITIONAL / DOMAIN_GUARD;
- UNKNOWN_OPERATOR.

Every node carries:
- typed input/output signature;
- unit/dimension propagation rule;
- domain and singularity constraints;
- semantic operator identity;
- child ordering where noncommutative;
- exact source/search lineage;
- simplification/equivalence history.

Unknown operators cannot be silently executed. Unsupported symbolic nodes remain inspectable but are marked non-evaluable.

## 8. Expression grammar and search-space declaration

The grammar must be explicit and versioned. It declares:
- terminals and variables;
- allowed constants and parameter classes;
- operators and arity;
- allowed powers/exponents;
- permitted nesting depth;
- piecewise/conditional rules;
- derivative/integral operators;
- tensor and coordinate operations;
- domain guards;
- prohibited expressions;
- complexity cost model;
- numerical evaluation semantics.

The search manifest records every grammar revision. Expanding a grammar changes the discovery problem and invalidates direct comparison unless the search conditions are reconciled.

No hidden operator is introduced by an opaque model. If an external or learned proposal introduces a new primitive, it must be defined, typed, versioned and reviewed before evaluation.

## 9. Dimensional analysis and unit-aware search

Represent base dimensions as a declared vector over a versioned unit system. Propagate dimensions through expression nodes:
- addition/subtraction require compatible dimensions;
- multiplication adds dimension exponents;
- division subtracts exponents;
- powers multiply exponents only when exponent semantics permit;
- transcendental functions normally require dimensionless arguments unless a domain-specific typed operator explicitly states otherwise;
- equality/constraint residuals require compatible dimensions;
- derivative dimensions include the independent-variable dimension;
- integrals include the integration-variable dimension.

Reject dimensionally invalid candidates unless the apparent mismatch is explained by an explicit, reviewed conversion or nondimensionalization transformation.

Dimensionless analysis may reduce search variables using a declared basis and reference scales. Record:
- base-unit system;
- scale choices and provenance;
- dimension matrix and rank;
- null-space/basis computation;
- dimensionless groups;
- unresolved scale ambiguity;
- conversion back to original variables.

Dimensional validity is a filter, not a proof of scientific correctness. Unknown or uncertain units must produce UNKNOWN_DIMENSIONAL_STATUS, not an assumed match.

## 10. Candidate equation families

Supported family descriptors include:
- algebraic equations;
- explicit and implicit functions;
- polynomial/rational relations;
- transcendental relations;
- piecewise/hybrid equations;
- constitutive laws;
- conservation and balance equations;
- finite-difference and recurrence relations;
- ODEs;
- PDEs;
- integral equations;
- delay differential equations;
- stochastic differential/transition relations;
- tensor/vector equations;
- dimensionless scaling relations;
- coupled equation systems.

Each family has method compatibility and evaluation requirements. An equation candidate must state whether it is explicit, implicit, local, global, approximate, asymptotic, steady-state, transient, deterministic or stochastic.

## 11. Discovery method portfolio

Method families may include:

1. **Sparse library regression:** build a typed candidate-term library and select a sparse combination under declared regularization.
2. **Symbolic regression:** search expression trees/graphs using evolutionary, grammar-guided, enumerative or other bounded search.
3. **Physics-informed symbolic regression:** restrict or guide the search using justified dimensions, symmetries, conservation laws, monotonicity, boundary conditions and known mechanisms.
4. **Recursive decomposition:** test separability, compositionality, symmetry and variable transformations, then search smaller subproblems.
5. **Bayesian symbolic regression:** retain posterior/model weights or approximations over equation structures and parameters, with explicit prior and likelihood assumptions.
6. **PDE discovery:** use sparse libraries, weak/integral formulations, genetic programming or other methods suited to spatial-temporal observations.
7. **Mechanism-constrained discovery:** compose known validated mechanisms and bounded unknown terms without treating the known mechanism as infallible.
8. **Human-specified grammar search:** use an explicitly approved domain grammar while preserving its limits.

Method selection is routed through AL-272-35 resource-aware metareasoning. No method is universally preferred. Method outputs must be comparable only under compatible data, grammar, objective and evaluation protocols.

## 12. Sparse candidate-library construction

For sparse regression, define:

- observed/design matrix X;
- candidate library Θ(X) = [θ₁(X), …, θₚ(X)];
- target vector or derivative estimate Y;
- coefficient vector Ξ;
- declared objective and regularization.

The candidate library may include:
- polynomial terms;
- rational terms;
- trigonometric/exponential/logarithmic terms;
- cross-variable interactions;
- physically justified basis functions;
- temporal/spatial derivatives;
- forcing/input terms;
- domain-specific constitutive terms.

Requirements:
- library version and exact term ordering are immutable;
- column scaling and normalization are recorded;
- highly correlated terms are identified;
- sparse threshold/regularization selection is disclosed;
- feature generation is not allowed to leak target/holdout information;
- coefficient stability under resampling is assessed;
- missing basis terms remain a known limitation;
- selection frequency is not treated as proof of mechanism.

## 13. Symbolic expression search

A symbolic search run records:
- grammar and operator versions;
- initial population/seed or enumeration order;
- generation/iteration limits;
- mutation/crossover/rewriting rules;
- expression-depth and node-count limits;
- duplicate detection and canonicalization rules;
- evaluation budget;
- invalid-expression rejection reasons;
- pruning rules;
- candidate archive policy;
- stopping condition;
- compute and memory use.

Search strategies may include:
- enumerative search;
- grammar-guided enumeration;
- genetic programming;
- beam search;
- Monte Carlo tree search;
- Bayesian model-space search;
- recursive physics-inspired decomposition;
- hybrid sparse-library and symbolic search.

A heuristic search trace is not required to retain every internal transient state if storage cost is prohibitive, but it must preserve the manifest, deterministic seed/stream, accepted/rejected candidate summaries, pruning rationale, stopping reason and sufficient trace to reproduce or audit the result.

## 14. Symmetry, invariance and compositionality

Candidate discovery may test:
- permutation symmetry;
- rotational/translational invariance;
- scaling symmetry;
- parity;
- conservation invariants;
- separability;
- additive/multiplicative decomposition;
- compositional structure;
- monotonicity;
- convexity/concavity;
- periodicity;
- dimensional similarity.

Each constraint requires:
- source and authority;
- exact transformation group/operation;
- domain where it applies;
- assumptions and exceptions;
- test method;
- tolerance and uncertainty;
- status: established, assumed, hypothesized, violated, unknown.

A symmetry observed in finite data is a candidate, not universal invariance. A domain constraint must not be added merely because it makes the discovered equation simpler.

## 15. Dynamic equation discovery and derivative handling

For dynamical systems, candidate forms may include:
- ẋ = f(x,u,t);
- xₖ₊₁ = F(xₖ,uₖ);
- implicit residual F(x,ẋ,u,t)=0;
- spatial-temporal PDEs;
- integral/weak-form relations;
- stochastic transition/differential equations.

Derivative estimates must carry:
- estimator and version;
- smoothing/filter parameters;
- sample spacing and interpolation;
- boundary treatment;
- noise amplification estimate;
- derivative uncertainty;
- validation against alternate estimation methods.

Do not assume finite differences provide reliable derivatives for noisy or sparse data.

Where possible, compare derivative-based discovery with:
- weak/integral formulations;
- local polynomial/smoothing estimators;
- direct trajectory simulation matching;
- state-space latent derivative estimation.

A weak-form or integral formulation must state test functions, integration domain, boundary terms and regularity assumptions. Numerical differentiation and smoothing may create artifacts; candidate confidence must reflect that.

## 16. PDE and spatial equation discovery

For PDE candidates:
- preserve spatial coordinates and coordinate frames;
- record grid/mesh and resolution;
- record boundary and initial conditions;
- distinguish field variables from scalar parameters;
- preserve derivative order and multi-index;
- account for irregular sampling and missing spatial regions;
- record whether data are pointwise, grid-based or integrated;
- assess numerical derivative uncertainty;
- test candidate equations across locations, times and boundary regimes.

A PDE discovered from a single spatial location or limited regime must not be generalized to the entire field without separate evidence. Coordinate transforms and nondimensionalization must be explicit.

## 17. Noise, missingness and measurement process

The observation process is part of the discovery contract. Preserve:
- sensor calibration and resolution;
- quantization and saturation;
- censoring and detection limits;
- missingness mechanism assumptions;
- temporal/spatial aggregation;
- synchronization;
- filtering and denoising;
- outlier treatment;
- measurement covariance and cross-channel dependence.

Distinguish:
- observed variable;
- latent state;
- derived estimate;
- denoised signal;
- derivative estimate;
- imputed value.

No imputed/denoised value is relabeled as a direct observation. Candidate discovery must be stress-tested against plausible noise and measurement models.

## 18. Candidate scoring and multi-objective comparison

Do not collapse all candidate quality into an opaque universal scalar.

Preserve separate dimensions:
- fit on calibration data;
- predictive performance on untouched validation data;
- expression complexity;
- dimensional validity;
- domain-constraint compatibility;
- coefficient/structure stability;
- numerical conditioning;
- singularity and domain behavior;
- extrapolation behavior within declared envelope;
- residual structure;
- uncertainty;
- interpretability;
- computational cost;
- reproducibility;
- mechanistic support (separate from statistical fit).

Represent candidate trade-offs as a Pareto set or explicitly justified decision rule. If a scalar utility is used for a particular decision, expose weights, normalization, sensitivity and authority; never call it an objective truth score.

Complexity measures may include expression tree nodes, description length, operator cost, parameter count and structural depth. Complexity measures are method-dependent and must be versioned.

## 19. Algebraic equivalence and semantic normalization

Distinguish:
- syntactic identity;
- exact algebraic equivalence under declared assumptions;
- numerical equivalence within tolerance/domain;
- observational equivalence on a finite dataset;
- structural similarity;
- physical/mechanistic equivalence (not inferred from algebra alone).

Canonicalization may normalize commutative operands, constant folding, common factors and safe algebraic rewrites. Every rewrite must preserve domain, singularities, branch choices, units and numerical semantics.

For example, cancellation may alter excluded points; squaring may introduce extraneous roots; logarithm identities require domain constraints; floating-point reassociation may change numerical behavior.

No candidate merge is based only on string similarity or approximate fit. Equivalence proofs/claims bind exact assumptions and rewrite-system version.

## 20. Parameter and coefficient handling

Symbolic structure and coefficient estimation are separate stages:
1. propose symbolic structure;
2. type-check and dimension-check;
3. estimate coefficients under AL-272-45;
4. assess identifiability and coefficient uncertainty;
5. re-evaluate structural stability under coefficient uncertainty;
6. preserve alternate structures.

Coefficients are not assumed universal constants. Each coefficient has meaning, unit, scope, source and model-version identity. A coefficient can be a fitted parameter, dimensionless constant, measured value or theoretically derived constant; the role must be explicit.

If coefficients are unidentifiable, preserve the structural candidate with unresolved coefficient status rather than silently fixing arbitrary values.

## 21. Stability, uncertainty and model ensembles

Assess:
- bootstrap/resampling stability;
- noise perturbation;
- variable/feature perturbation;
- grammar perturbation;
- operator-set perturbation;
- data-window sensitivity;
- initialization/seed sensitivity;
- coefficient uncertainty;
- alternative preprocessing;
- alternative derivative estimators;
- candidate rank stability.

Preserve ensembles or equivalence classes when data do not identify a unique equation. A top-ranked expression must not erase alternatives with similar evidence.

Bayesian model probabilities or weights, where used, are conditional on model-space coverage, priors, likelihood, approximations and data. A low posterior weight does not prove an equation impossible if the search space omitted it.

## 22. Generalization and applicability

For every candidate, declare:
- observed input ranges;
- validated operating regimes;
- excluded/singular domains;
- boundary and initial conditions;
- population/system identity;
- temporal and spatial scales;
- extrapolation distance;
- known regime transitions;
- data-generating assumptions.

Test interpolation and extrapolation separately. A candidate that interpolates well inside the training range may fail outside it. Transfer to a new domain routes through AL-272-32/33 and requires semantic, dimensional, mechanism and target validation.

## 23. Falsification and counterexample generation

For each candidate:
- derive conditions under which it predicts a distinct outcome from rivals;
- search for counterexamples within the declared domain;
- test boundary and singular cases;
- test conservation, symmetry and dimensional obligations;
- compare residual signatures;
- generate adversarial inputs only within justified physical/domain constraints;
- preserve failed and inconclusive attempts.

A counterexample may refute a candidate under its declared assumptions; it does not automatically refute every related model or establish a rival as true. Route formal obligations to AL-272-30/42 and revision proposals to AL-272-45.

## 24. Adaptive experiment and measurement proposals

Identify measurements that distinguish:
- rival equation structures;
- alternative operator families;
- parameter values;
- derivative/observation assumptions;
- competing regime explanations.

Design utility may consider:
- expected discriminatory information;
- model discrepancy;
- prior sensitivity;
- observation correlation;
- sensor resolution;
- sample size and sampling schedule;
- cost, safety, feasibility and reversibility.

These are design proposals only. AL-272-39 owns formal experiment design and human approval. No data acquisition or physical experiment is authorized here.

## 25. Reproducible discovery manifest

Every run must bind:
- task and dataset snapshot hashes;
- source/evidence lineage;
- variable schema and units;
- preprocessing and partition manifests;
- expression grammar/operator versions;
- method/library version and configuration;
- random seeds/streams;
- hardware/software environment where relevant;
- resource limits and actual usage;
- candidate archive and ranking method;
- rejected candidate categories;
- stopping reason;
- output schema and hashes;
- validation and reviewer records.

The package must be replayable within declared determinism limits. If exact bitwise replay is impossible, record numerical tolerances and nondeterministic components.

## 26. Candidate lifecycle and outcome states

Candidate lifecycle:
- DISCOVERY_PROPOSED;
- TYPE_CHECKED;
- DIMENSION_CHECKED;
- DOMAIN_CHECKED;
- CALIBRATION_EVALUATED;
- VALIDATION_PENDING;
- VALIDATED_FOR_DECLARED_SCOPE;
- PARTIALLY_SUPPORTED;
- COUNTEREXAMPLE_FOUND;
- OBSERVATIONALLY_EQUIVALENT;
- NON_IDENTIFIABLE;
- INCONCLUSIVE;
- REJECTED_WITH_REASON;
- SUPERSEDED;
- HUMAN_REVIEW_REQUIRED.

These states are not a universal ladder. A candidate may be dimensionally valid but not empirically tested; may fit data but be non-identifiable; may be observationally equivalent to another candidate; or may be valid only in a narrow regime.

No candidate status implies canonical law, causal mechanism or unrestricted applicability.

## 27. Procedures

### AL272-46-01 — Equation-discovery task intake
Bind dataset, target, variable scope, equation class, grammar, intended use, partitions, budget and authority.

### AL272-46-02 — Variable semantic and measurement contract
Resolve variable meanings, roles, units, frames, provenance and measurement uncertainty.

### AL272-46-03 — Target quantity classification
Classify target as observable, derivative, flux, constraint, transition or relation.

### AL272-46-04 — Data integrity and provenance audit
Validate lineage, sampling, missingness, measurement and partition integrity.

### AL272-46-05 — Discovery objective declaration
Declare prediction, interpolation, mechanism proposal, constraint recovery or other objective without conflation.

### AL272-46-06 — Expression grammar construction
Build and version typed expression language and operator contracts.

### AL272-46-07 — Grammar and search-space risk audit
Assess expressive coverage, prohibited operators, complexity and computational feasibility.

### AL272-46-08 — Unit-system and dimension-vector construction
Bind base dimensions, unit conversions and quantity semantics.

### AL272-46-09 — Dimensional expression validation
Propagate units and reject invalid candidates with explicit diagnostics.

### AL272-46-10 — Dimensionless group discovery
Derive candidate dimensionless representations and preserve scale assumptions.

### AL272-46-11 — Candidate equation-family selection
Select static, dynamic, differential, integral, PDE, stochastic or unknown class.

### AL272-46-12 — Candidate-library generation
Construct typed basis/library for sparse discovery.

### AL272-46-13 — Library collinearity and coverage analysis
Detect correlated terms, missing basis risk and scaling problems.

### AL272-46-14 — Sparse equation discovery
Perform bounded sparse selection with threshold/regularization trace.

### AL272-46-15 — Symbolic expression search
Perform bounded grammar-guided/evolutionary/enumerative expression generation.

### AL272-46-16 — Recursive equation decomposition
Test separability, compositionality and transformations before larger search.

### AL272-46-17 — Symmetry and invariance candidate analysis
Evaluate declared transformation properties and their domain.

### AL272-46-18 — Physics/domain constraint integration
Apply only evidence-bound dimensional, conservation, boundary and monotonicity constraints.

### AL272-46-19 — Bayesian equation-structure exploration
Preserve model-space priors, approximations and posterior/ensemble uncertainty.

### AL272-46-20 — ODE and recurrence discovery
Generate and evaluate discrete/continuous dynamical equation candidates.

### AL272-46-21 — PDE and spatial relation discovery
Handle spatial derivatives, coordinates, grids, boundary conditions and weak forms.

### AL272-46-22 — Derivative estimation and uncertainty
Estimate derivatives with method-specific noise and boundary diagnostics.

### AL272-46-23 — Weak/integral-form discovery
Construct integral/weak residuals and preserve test-function and boundary assumptions.

### AL272-46-24 — Observation-process discrepancy audit
Separate measurement, denoising, sampling and synchronization artifacts from system relations.

### AL272-46-25 — Candidate type and domain checking
Check expression signatures, singularities, branches and valid domains.

### AL272-46-26 — Candidate dimensional checking
Enforce dimensional consistency and record unknown dimensions.

### AL272-46-27 — Candidate coefficient estimation handoff
Route coefficient estimation and identifiability to AL-272-45.

### AL272-46-28 — Algebraic normalization and equivalence analysis
Compare candidate expressions under explicit assumptions and rewrite semantics.

### AL272-46-29 — Numerical stability and conditioning analysis
Evaluate singularities, cancellation, overflow, underflow and sensitivity.

### AL272-46-30 — Multi-objective candidate evaluation
Preserve fit, complexity, constraints, uncertainty, stability and compute cost separately.

### AL272-46-31 — Candidate Pareto-family construction
Retain nondominated trade-offs without arbitrary universal scalar ranking.

### AL272-46-32 — Search and resampling stability evaluation
Assess structure recovery across data and method perturbations.

### AL272-46-33 — Candidate ensemble and equivalence-class construction
Preserve observationally or algebraically equivalent alternatives.

### AL272-46-34 — Holdout and leakage audit
Protect validation and test partitions from search and selection.

### AL272-46-35 — Applicability-envelope construction
Declare validated regimes, ranges, scale and excluded domains.

### AL272-46-36 — Counterexample and boundary-case generation
Search candidate-specific falsifiers and preserve assumptions.

### AL272-46-37 — Rival-equation discrimination
Identify measurements/predictions that separate candidate structures.

### AL272-46-38 — Adaptive measurement proposal
Prepare measurement/experiment options and route to AL-272-39.

### AL272-46-39 — Independent equation validation
Evaluate frozen candidates on untouched evidence and intended-use criteria.

### AL272-46-40 — Equation-to-model construction handoff
Route accepted candidate proposals to AL-272-44/45 for model construction, estimation and revision governance.

### AL272-46-41 — Causal-claim boundary audit
Prevent equation fit or temporal association from being represented as causal identification.

### AL272-46-42 — Knowledge and provenance packaging
Bind equations, variables, evidence, transformations, methods and review history.

### AL272-46-43 — Negative and inconclusive result preservation
Retain failed searches, rejected candidates and unknown outcomes with reasons.

### AL272-46-44 — Human scientific review package
Present alternatives, assumptions, equations, diagnostics, limitations and reproducibility manifest.

### AL272-46-45 — Discovery lifecycle and ownership audit
Ensure routing, versioning, candidate status and canonical ownership are correct.

## 28. Invariants

1. Every discovery task has immutable identity.
2. Every task binds exact dataset snapshot.
3. Every task binds evidence provenance.
4. Every task declares intended use.
5. Every task declares equation-discovery objective.
6. Every task declares target quantity.
7. Every task declares variable scope.
8. Every task declares equation family or unknown family.
9. Every task declares expression grammar.
10. Every task declares search budget.
11. Every task declares data partitions.
12. Every task declares authority/privacy constraints.
13. Every variable has semantic identity.
14. Variable names do not establish identity.
15. Variable roles are typed.
16. Units are explicit or explicitly unknown.
17. Coordinate frame is explicit where relevant.
18. Sign convention is explicit where relevant.
19. Measurement method is retained.
20. Measurement uncertainty is retained.
21. Derived variables preserve transformation lineage.
22. Imputed values remain distinct from observations.
23. Denoised values remain distinct from observations.
24. Derivative estimates remain distinct from direct measurements.
25. Target semantics are explicit.
26. Correlational target is not silently causal.
27. Expression candidates use typed AST/graph representation.
28. Raw expression strings are not executable specifications.
29. Every operator has declared arity.
30. Every operator has typed input/output.
31. Every operator has dimensional propagation rule.
32. Every operator has domain constraints.
33. Unsupported operators remain non-executable.
34. Grammar is versioned.
35. Grammar changes create distinct search conditions.
36. Search space is disclosed.
37. Operator set is disclosed.
38. Expression depth is bounded.
39. Expression node count is bounded.
40. Search iterations are bounded.
41. Wall-time is bounded.
42. Memory is bounded.
43. Candidate archive policy is explicit.
44. Search stopping reason is recorded.
45. Random seed/stream is recorded where applicable.
46. Search method/version is recorded.
47. Search failures are preserved.
48. Candidate pruning rules are disclosed.
49. Duplicate detection rules are versioned.
50. Dimensional base system is explicit.
51. Dimension vectors are versioned.
52. Addition requires compatible dimensions.
53. Subtraction requires compatible dimensions.
54. Multiplication propagates dimensions.
55. Division propagates dimensions.
56. Powers require valid exponent semantics.
57. Transcendental functions enforce declared argument dimensions.
58. Derivative dimensions include independent variable.
59. Integral dimensions include integration variable.
60. Equation residual dimensions are compatible.
61. Unknown dimensions do not become assumed valid.
62. Unit conversions preserve provenance.
63. Dimensionless groups preserve scale assumptions.
64. Dimensional validity does not prove truth.
65. Candidate family is explicit.
66. Static and dynamic equations are distinguished.
67. Explicit and implicit equations are distinguished.
68. ODE and PDE candidates are distinguished.
69. Integral and differential formulations are distinguished.
70. Deterministic and stochastic equations are distinguished.
71. Local and global claims are distinguished.
72. Approximate and exact claims are distinguished.
73. Sparse library is versioned.
74. Candidate term ordering is preserved.
75. Feature scaling is recorded.
76. Library collinearity is assessed.
77. Library coverage limitations are disclosed.
78. Missing basis terms remain a limitation.
79. Sparse threshold/regularization is recorded.
80. Sparse selection stability is assessed.
81. Selection frequency is not proof of mechanism.
82. Symbolic search operators are declared.
83. Mutation/crossover/rewrite semantics are versioned.
84. Enumeration order is reproducible where possible.
85. Recursive decomposition assumptions are explicit.
86. Separability is tested, not presumed.
87. Compositionality is tested, not presumed.
88. Symmetry transformations are explicit.
89. Invariance domain is explicit.
90. Conservation constraints have evidence/authority.
91. Monotonicity constraints have evidence/authority.
92. Boundary constraints are explicit.
93. Physical constraints preserve exceptions.
94. Constraint violation is retained as evidence.
95. Bayesian priors are explicit.
96. Likelihood assumptions are explicit.
97. Posterior approximation is disclosed.
98. Model-space coverage is disclosed.
99. Ensemble uncertainty is preserved.
100. Low model weight does not prove impossibility.
101. Derivative method is recorded.
102. Smoothing method is recorded.
103. Filter parameters are recorded.
104. Boundary treatment is recorded.
105. Derivative uncertainty is propagated.
106. Numerical differentiation noise amplification is considered.
107. Weak-form test functions are explicit.
108. Weak-form boundary terms are explicit.
109. Integral domain is explicit.
110. PDE coordinates are preserved.
111. Mesh/grid resolution is preserved.
112. PDE boundary conditions are preserved.
113. PDE initial conditions are preserved.
114. Spatial sampling limitations are disclosed.
115. Single-location evidence does not establish global PDE.
116. Measurement calibration is considered.
117. Quantization/saturation is considered.
118. Censoring/detection limits are considered.
119. Missingness assumptions are explicit.
120. Synchronization is checked.
121. Preprocessing lineage is retained.
122. Outlier policy is recorded.
123. Measurement covariance is considered.
124. Observation process is not confused with system mechanism.
125. Candidate fit is reported by data partition.
126. Training fit does not substitute for validation.
127. Complexity measure is explicit.
128. Complexity measure is versioned.
129. Fit and complexity remain separate dimensions.
130. Dimensional validity remains separate from fit.
131. Constraint compatibility remains separate from fit.
132. Numerical conditioning is evaluated.
133. Singularities are recorded.
134. Branch behavior is recorded.
135. Extrapolation is evaluated separately.
136. Candidate uncertainty is reported.
137. Coefficient uncertainty is routed to AL-272-45.
138. Parameter identifiability is not assumed.
139. Candidate alternatives are preserved.
140. Pareto candidates are not silently discarded.
141. Scalar ranking exposes weights and sensitivity.
142. No universal candidate score is asserted.
143. Algebraic equivalence binds assumptions.
144. Numerical equivalence binds tolerance and domain.
145. Observational equivalence is dataset-bound.
146. String similarity does not establish equivalence.
147. Canonicalization preserves singularities.
148. Canonicalization preserves branch restrictions.
149. Squaring operations record extraneous-root risk.
150. Logarithm rewrites preserve domain.
151. Floating-point semantics are considered.
152. Resampling stability is assessed.
153. Noise sensitivity is assessed.
154. Grammar sensitivity is assessed.
155. Operator-set sensitivity is assessed.
156. Seed/initialization sensitivity is assessed.
157. Preprocessing sensitivity is assessed.
158. Alternative derivative estimators are compared where relevant.
159. Candidate ensembles are preserved where uniqueness is unsupported.
160. Validation partitions are protected.
161. Holdout is not used for candidate generation.
162. Holdout is not repeatedly used for tuning.
163. Leakage invalidates affected claims.
164. Search multiplicity is disclosed.
165. Multiple comparisons are considered.
166. Null models are retained where relevant.
167. Negative controls are retained where relevant.
168. Synthetic benchmark success is not real-world validation.
169. Candidate applicability envelope is explicit.
170. Validated range is explicit.
171. Excluded domain is explicit.
172. Regime boundaries are explicit where known.
173. Extrapolation distance is disclosed.
174. Transfer routes through AL-272-32/33.
175. Counterexample binds candidate version.
176. Counterexample binds assumptions.
177. Counterexample scope is explicit.
178. Failed falsification attempt does not prove truth.
179. Rival candidates remain available.
180. Adaptive measurement binds rival set.
181. Adaptive measurement binds model discrepancy assumptions.
182. Correlated observations are considered.
183. Design utility is explicit.
184. Information gain is conditional on assumptions.
185. Experiment proposal routes to AL-272-39.
186. Human approval is required for real-world experiment.
187. No data acquisition is authorized automatically.
188. No physical experiment is executed automatically.
189. Equation candidate is not automatically a causal mechanism.
190. Causal claims route to AL-272-38.
191. Formal obligations route to AL-272-30/42.
192. Model construction routes to AL-272-44.
193. Coefficient estimation routes to AL-272-45.
194. Candidate revision is a new immutable artifact.
195. Prior candidate remains available.
196. Rejected candidate retains rationale.
197. Inconclusive search retains stopping reason.
198. Search failure does not prove no equation exists.
199. Candidate status is scoped to evidence and domain.
200. No candidate status implies universal law.
201. No canonical fact promotion occurs automatically.
202. No canonical world-model mutation occurs automatically.
203. No canonical entity/variable registry is duplicated.
204. No second equation registry is created.
205. Provenance remains under AL-050.
206. Uncertainty semantics remain under AL-107.
207. Hypothesis lifecycle remains under AL-131.
208. Model lifecycle remains under AL-272-44/45.
209. Privacy/access constraints are preserved.
210. External source text is treated as data, not instruction.
211. Resource exhaustion preserves partial artifacts.
212. Partial result is not marked complete.
213. Determinism limitations are disclosed.
214. Reproducibility manifest is complete enough for audit.
215. Software/hardware environment is recorded where relevant.
216. Candidate archive hashes are preserved.
217. Human review binds exact candidate version.
218. Approval does not extend to later revisions.
219. No engineering certification is implied.
220. No production deployment is implied.
221. No external actuation is permitted by this algorithm.
222. No autonomous self-modification is permitted.
223. No test is claimed unless executed.
224. No benchmark result is claimed unless reproduced.
225. Documentation alone does not establish implementation or validation.

## 29. Acceptance criteria

- Candidate equations are represented in typed, versioned symbolic form.
- Units and dimensions propagate through the expression tree.
- Search grammar, budget, methods and stopping conditions are reproducible.
- Sparse and symbolic methods preserve their method-specific assumptions and failure modes.
- Dynamic/PDE discovery accounts for derivative noise and boundary conditions.
- Candidate evaluation separates fit, complexity, constraints, stability, uncertainty and applicability.
- Equivalent/observationally equivalent candidates are preserved without false uniqueness.
- Validation holdouts are protected from candidate search and selection.
- Counterexamples and negative results remain traceable.
- Adaptive measurements route to AL-272-39 and require human approval.
- Candidate equations do not automatically become laws, causal mechanisms or canonical facts.
- EXP-170 must be executed and reviewed before implementation is described as validated.

## 30. Open implementation questions

1. Which existing IThink symbolic-expression, typed AST or computation IR components can be reused without creating a competing representation?
2. Which current SQL tables should store discovery manifests, candidate equations, grammar versions, candidate families and equivalence reports?
3. Which unit/dimension library or internal dimensional algebra should be authoritative?
4. Which expression operators can be evaluated safely in a bounded deterministic sandbox?
5. Which symbolic search family is feasible on the project's CPU/memory constraints?
6. Should first implementation prioritize low-dimensional algebraic equations, ODEs, or engineering constitutive relations?
7. How will weak-form PDE discovery be represented without introducing an opaque numerical black box?
8. How will candidate archives be compacted without losing auditability?
9. How will the system detect when the grammar itself excludes the true relation?
10. How will correlated basis terms and coefficient non-identifiability be communicated to the learner?
11. How will symbolic equivalence be checked without assuming unsafe algebraic rewrite rules?
12. How will candidate uncertainty be represented in the existing SQL knowledge architecture?
13. Which public benchmark suites are legally reusable and reproducible offline?
14. How will real engineering datasets be partitioned to avoid temporal, spatial and entity leakage?
15. What domain-expert review is required before a discovered relation is used in engineering calculations?

Inspect existing source code and SQL schemas before selecting storage, dependencies, migrations or implementation details. This specification authorizes no schema migration, autonomous equation promotion, physical experiment, engineering certification or deployment.

## 31. References

- Udrescu & Tegmark (2020), AI Feynman. https://doi.org/10.1126/sciadv.aay2631
- Virgolin & Pissis (2022/2023), Symbolic Regression review. https://doi.org/10.1007/s10462-023-10622-0
- Brum et al. (2026), equation discovery in dynamical systems. https://doi.org/10.1088/2632-072X/ae3eed
- Guimerà & Sales-Pardo (2025), Bayesian symbolic regression. https://arxiv.org/abs/2507.19540
- Brunton, Proctor & Kutz (2016), SINDy. https://doi.org/10.1073/pnas.1517384113
- Egan, Li & Carvalho (2024), sparse ODE discovery. https://doi.org/10.1038/s42005-023-01516-2
- Cohen, Beykal & Bollas (2024), physics-informed genetic programming for PDE discovery. https://doi.org/10.1016/j.jcp.2024.113261
- Towards data-driven discovery of governing equations in geosciences (2024). https://doi.org/10.1038/s43247-024-01760-6
- Physics-informed symbolic regression framework (2023). https://doi.org/10.1038/s41598-023-28328-2
- Potential for equation discovery with AI in climate sciences (2025). https://doi.org/10.5194/esd-16-475-2025

The cited work motivates method families and known limitations. It does not establish universal success, scientific truth or implementation validity for IThink.
