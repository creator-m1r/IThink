# AL-AR04-272-38 — Causal Reasoning, Intervention Analysis and Mechanism Discovery

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-113, AL-107, AL-050, AL-121, AL-122, AL-130, AL-131, AL-272-30–37  
**Canonical owners:** AL-113 World Model; AL-107 Uncertainty; AL-050 Evidence/Provenance; AL-071 Applicability/Authority; AL-121 Composition Contracts; AL-122 Latent Common Causes and Alternative Explanation Comparison; AL-130 Discrepancy Diagnosis; AL-131 Hypothesis Lifecycle; AL-164 Dynamic Latent-State Reconstruction; AL-210 Construct Validity; AL-272-30 Verification; AL-272-32 Transfer; AL-272-34 Planning; AL-272-35 Metareasoning; AL-272-37 Prediction lifecycle  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed causal-reasoning layer that represents proposed mechanisms, distinguishes causal claims from statistical association, evaluates whether causal effects are identifiable under explicit assumptions, generates intervention and counterfactual queries, compares competing mechanisms, and proposes safe, discriminating experiments.

The system must answer not only "what variables co-vary?" or "what may happen next?", but also:
- what mechanism is proposed to produce an outcome;
- which direction of influence is claimed;
- what variables mediate or modify the effect;
- which common causes may explain an association;
- what would change under a specified intervention;
- which causal effects are identifiable from available evidence and assumptions;
- what experiment or additional measurement could distinguish competing explanations;
- which conclusions remain unidentified or outside the evidence.

Causal reasoning is not a pattern of confident language. A causal conclusion is a conditional claim tied to a model, assumptions, evidence, population/system, intervention definition and applicability domain.

## 2. Research basis and epistemic limits

1. **Pearl (2010), Causal Inference, Proceedings of Machine Learning Research 6.** Reviews structural causal models and a framework for intervention effects, counterfactuals and direct/indirect effects. It motivates explicit structural assumptions and causal query types. https://proceedings.mlr.press/v6/pearl10a.html
2. **Pearl (2010), The Foundations of Causal Inference.** Presents a systematic methodology for defining, assuming, identifying and estimating causal quantities, including mediation and intervention effects. https://doi.org/10.1111/j.1467-9531.2010.01228.x
3. **Pearl (2010), An Introduction to Causal Inference.** Emphasizes that causal answers require assumptions about data-generating processes and that some queries must be labelled unanswerable with current information. https://pmc.ncbi.nlm.nih.gov/articles/PMC2836213/
4. **Spirtes & Zhang (2016), Causal discovery and inference: concepts and recent methodological advances.** Reviews constraint-based discovery, structural-equation approaches, identifiability assumptions and time-series complications including subsampling and confounding. https://doi.org/10.1186/s40535-016-0018-x
5. **Huber (2024), An introduction to causal discovery.** Distinguishes causal discovery from estimating predefined intervention effects and discusses discovery from multivariate associations. https://doi.org/10.1186/s41937-024-00131-4
6. **Stanford Encyclopedia of Philosophy, Causal Models.** Explains the formal distinction between observing a variable and intervening to set it, including the intervention semantics that replace a structural mechanism. https://plato.stanford.edu/entries/causal-models/

These sources establish formal methods and assumptions, not an automatic ability to discover true causes from arbitrary observational data. Causal discovery can be non-identifiable: distinct causal graphs may imply the same observational distribution. Hidden confounding, selection bias, measurement error, feedback, time aggregation and model misspecification can invalidate an apparently plausible graph. IThink must expose these limitations, preserve alternative structures and abstain where identification conditions fail.

## 3. Scope and non-goals

### 3.1 In scope
- typed causal variables, entities, events and mechanisms;
- directed acyclic causal graphs and explicitly time-unrolled dynamic graphs;
- structural causal models (SCMs) and structural equations;
- observational, interventional and counterfactual query separation;
- confounding, mediation, moderation, selection and collider structures;
- latent/common-cause candidates routed to AL-122;
- causal discovery from observational and interventional data;
- identifiability analysis and equivalence-class representation;
- causal effect estimation under declared assumptions;
- mechanism invariance and transportability hypotheses;
- fault and process mechanism analysis;
- experiment design and value-of-information proposals;
- safety, ethics, authority and reversibility constraints;
- causal hypothesis lifecycle and evidence lineage;
- comparison of causal and predictive baselines.

### 3.2 Out of scope
- claiming causation solely from correlation, temporal precedence or model feature importance;
- inferring a unique DAG where only an equivalence class is identified;
- treating every directed edge as a known physical mechanism;
- treating an unobserved variable as confirmed merely because it improves fit;
- equating an intervention with conditioning/observing;
- presenting hypothetical counterfactuals as observed facts;
- automatically manipulating physical systems or external environments;
- replacing AL-113 world model, AL-122 latent-cause analysis or AL-131 hypothesis governance;
- automatically promoting causal hypotheses into canonical world knowledge;
- treating causal discovery algorithms as assumption-free.

## 4. Canonical ownership and routing

AL-272-38 owns causal-query orchestration, mechanism-analysis contracts and causal-evidence routing.

It consumes:
- entities, variables, relations, events and model revisions from AL-113;
- uncertainty from AL-107;
- provenance and evidence lifecycle from AL-050;
- applicability and authority from AL-071;
- composition contracts from AL-121;
- latent common-cause candidates and alternative explanation comparison from AL-122;
- discrepancy diagnosis from AL-130;
- hypothesis lifecycle and governance from AL-131;
- latent state reconstruction from AL-164;
- construct validity from AL-210;
- prediction lifecycle and forecasts from AL-272-37;
- verification, counterexample and experiment design obligations from AL-272-30;
- transfer/applicability checks from AL-272-32;
- goal/planning, resource and attention control from AL-272-34–36.

AL-272-38 must not introduce a parallel canonical entity graph, evidence registry, hypothesis registry, uncertainty system or world model.

## 5. Causal claim contract

Every causal claim is represented as a versioned object:

**CC = (id, Q, M, P, A, E, I, O, D, U, R, S)**

Where:
- id — immutable causal-claim identity;
- Q — precisely defined causal query/estimand;
- M — causal model and exact revision;
- P — target population/system and selection frame;
- A — assumptions and identification conditions;
- E — supporting, contradicting and missing evidence;
- I — intervention/exposure definition, if relevant;
- O — outcome definition and observation protocol;
- D — applicability domain and transport constraints;
- U — uncertainty and sensitivity information;
- R — reproducibility/replay references;
- S — lifecycle status.

A statement lacking a defined query, model, assumptions and target context is a causal hypothesis candidate, not an identified causal conclusion.

## 6. Causal variable and mechanism representation

Each variable descriptor contains:
- canonical entity/variable reference;
- operational definition;
- measurement procedure and instrument;
- units, scale and coordinate frame;
- temporal granularity and lag;
- allowed values/range;
- missingness and censoring semantics;
- measurement error model or unknown status;
- population/system scope;
- source and revision lineage.

A mechanism descriptor contains:
- input/parent variables;
- output variable;
- functional or qualitative relationship;
- direction and temporal ordering;
- operating conditions;
- invariance scope;
- known exceptions;
- delay, threshold, saturation and hysteresis behavior;
- stochastic disturbance/noise representation;
- evidence and alternative mechanism references.

An edge is not automatically a mechanism. A graph edge may encode a proposed direct causal dependency while the physical/biological/organizational mechanism remains unknown.

## 7. Structural causal model

An SCM may be represented as:

**Xᵢ := fᵢ(PAᵢ, Uᵢ)**

Where:
- Xᵢ is an endogenous variable;
- PAᵢ is its declared parent set;
- Uᵢ is an exogenous disturbance or unmodeled input;
- fᵢ is a structural assignment/mechanism.

The model record also declares:
- variable domains and units;
- graph structure and edge semantics;
- assumptions about exogenous variables;
- deterministic/stochastic equation type;
- temporal indexing;
- selection and measurement processes;
- model boundary and omitted variables;
- parameter uncertainty;
- structural uncertainty;
- equation version and evidence.

Do not assume independent exogenous disturbances unless the model explicitly declares and justifies that assumption. Correlated disturbances can encode unobserved common causes; their interpretation must remain explicit.

## 8. Graph semantics

Supported graph edge classes:
- DIRECT_CAUSAL_CANDIDATE;
- CONFIRMED_WITHIN_SCOPE_CAUSAL;
- INHIBITING_CAUSAL;
- ENABLING_CAUSAL;
- MEDIATED_CAUSAL;
- MODERATED_CAUSAL;
- TEMPORAL_PRECEDENCE_ONLY;
- ASSOCIATIONAL;
- MEASUREMENT_DEPENDENCY;
- SELECTION_DEPENDENCY;
- FEEDBACK_LINK;
- UNKNOWN_DIRECTION;
- REJECTED_CAUSAL_CANDIDATE.

Each edge records direction, lag, evidence, assumptions, scope, revision and confidence/uncertainty semantics. A graph edge is not a universal law; its scope may be restricted to a population, operating regime or intervention range.

For equilibrium/static DAG analysis, cycles are invalid. For dynamic systems, feedback must be represented with explicit time indices or a separately declared cyclic model semantics. Never silently force a feedback system into an acyclic graph by dropping edges.

## 9. Association versus causation

The system must distinguish:
- P(Y | X=x): outcome distribution conditional on observing X=x;
- P(Y | do(X=x)): outcome distribution under an intervention setting X=x;
- P(Yₓ=y): potential outcome under a specified treatment/intervention condition;
- individual counterfactual Yₓ for a specified unit and factual context.

These quantities are not interchangeable. Conditioning can select units with particular causes; intervention changes the data-generating mechanism for the intervened variable. An observed association may be caused by confounding, selection, reverse causation, measurement structure or a genuine causal effect.

Every API, report and user-facing explanation must label which quantity is being discussed.

## 10. Causal graph discovery

Candidate methods may include:
- conditional-independence constraint methods (e.g. PC-family under declared assumptions);
- latent-confounder-aware methods (e.g. FCI-family and partial ancestral graph outputs);
- score-based search;
- functional causal model approaches under explicit noise/function assumptions;
- time-series causal discovery under sampling/lag assumptions;
- interventional graph discovery using randomized or controlled interventions;
- expert-specified mechanisms and engineering constraints;
- hybrid discovery combining prior constraints and data.

Every method must declare:
- causal sufficiency or latent-confounding assumptions;
- Markov and faithfulness assumptions where applicable;
- acyclicity assumptions;
- functional form and noise assumptions;
- sample-size and missingness limitations;
- variable selection and measurement assumptions;
- temporal resolution and subsampling constraints;
- selection bias assumptions;
- method/version and hyperparameters.

Discovery output can be:
- a single graph only when justified;
- a Markov/equivalence class or partial ancestral graph;
- a set of candidate graphs;
- a partially oriented graph;
- unresolved edge directions;
- no identifiable graph under current assumptions.

Never force a unique DAG from an observational distribution when multiple structures remain compatible.

## 11. Identifiability gate

Before estimating a causal quantity, perform:
1. define the estimand and target population/system;
2. define the causal model class;
3. state the graph and structural assumptions;
4. identify measured, latent and unmeasured variables;
5. identify selection and missing-data mechanisms;
6. determine whether the query is identifiable under the declared assumptions;
7. record the identification derivation or method;
8. list sensitivity to assumption violations;
9. distinguish identification from estimation;
10. abstain if identification fails or inputs are insufficient.

Possible statuses:
- IDENTIFIED_UNDER_DECLARED_ASSUMPTIONS;
- PARTIALLY_IDENTIFIED;
- BOUNDS_ONLY;
- NOT_IDENTIFIABLE_FROM_CURRENT_MODEL;
- NOT_IDENTIFIABLE_FROM_AVAILABLE_DATA;
- ASSUMPTION_DEPENDENT;
- ESTIMATION_PENDING;
- OUT_OF_SCOPE.

A numerical estimate must never be emitted as if identification were established when the query is not identified.

## 12. Confounding and common causes

The system evaluates:
- measured common causes;
- latent common-cause candidates;
- time-varying confounding;
- exposure-induced confounders;
- selection/collider bias;
- proxy variables;
- measurement-induced dependencies;
- common trends and seasonality;
- reverse-causality alternatives.

Latent common causes and competing explanations route through AL-122. The new algorithm may request additional measurements or propose variables but does not independently create canonical latent entities.

Confounder adjustment is not a universal instruction to control for every available variable. Conditioning on mediators, colliders or descendants of treatment can introduce bias. Adjustment sets require graph/query-specific justification.

## 13. Mediation and moderation

Distinguish:
- total effect;
- direct effect;
- indirect/mediated effect;
- controlled direct effect;
- natural direct/indirect effects when assumptions permit;
- effect modification/moderation;
- interaction on a declared scale.

Mediation analysis must declare:
- treatment/exposure;
- mediator;
- outcome;
- confounders for each relationship;
- treatment-induced mediator-outcome confounding;
- temporal order;
- cross-world or other identifying assumptions when relevant;
- chosen effect decomposition and scale.

Do not infer mediation merely because a regression coefficient decreases after adding a variable. Direct and indirect effects may not be identifiable without additional assumptions.

## 14. Causal direction and temporal order

Temporal precedence may constrain plausible causal models but does not prove causation. The system checks:
- timestamp precision and clock synchronization;
- event ordering uncertainty;
- sampling frequency and aggregation;
- possible hidden fast processes;
- delayed effects;
- feedback loops;
- reverse-causality alternatives;
- common causes preceding both variables.

When ordering is ambiguous, edge orientation remains unresolved.

## 15. Mechanism discovery and comparison

A mechanism candidate contains:
- causal variables and graph;
- structural relationship;
- operating context;
- mechanism-level evidence;
- predicted observations under baseline conditions;
- predicted changes under interventions;
- falsifying observations;
- alternative mechanisms;
- known failure modes;
- applicability envelope.

Comparison dimensions include:
- observed-data fit;
- intervention prediction accuracy;
- counterfactual consistency where testable;
- mechanistic constraints;
- invariance across environments;
- simplicity/complexity penalty with disclosed method;
- robustness to measurement and latent-confounder assumptions;
- out-of-domain behavior;
- independent evidence.

A model that fits observational data best is not necessarily the best causal model. Intervention and invariance evidence can distinguish structures that observational fit cannot.

## 16. Invariance and mechanism stability

Evaluate whether proposed mechanisms remain stable across:
- environments;
- operating regimes;
- populations;
- time periods;
- measurement systems;
- policy/intervention conditions.

A relationship that changes across environments may indicate:
- a missing contextual parent;
- effect modification;
- changed mechanism;
- selection shift;
- measurement drift;
- non-transportability.

Invariance is evidence conditional on tested environments and assumptions, not proof of universal law. Transfer to a new domain routes through AL-272-32 and requires target-specific validation.

## 17. Intervention semantics

An intervention is represented explicitly:
- target variable/entity;
- operation (set, assign, remove, modify, policy);
- intervention value/range;
- time and duration;
- scope/population/system;
- mechanism replaced or modified;
- preconditions;
- expected side effects;
- safety/ethical constraints;
- authorization record;
- observation plan;
- stopping/rollback conditions.

A causal intervention model changes the structural assignment for the targeted variable or mechanism. Observing X=x does not perform do(X=x).

Intervention categories:
- PURE_SIMULATED_INTERVENTION;
- HISTORICAL_NATURAL_EXPERIMENT;
- PASSIVE_OBSERVATIONAL_COMPARISON;
- AUTHORIZED_CONTROLLED_EXPERIMENT;
- HUMAN_SUBJECT_RESEARCH;
- PHYSICAL_EQUIPMENT_INTERVENTION;
- EXTERNAL_POLICY_OR_SERVICE_INTERVENTION.

Categories carry distinct governance requirements. Simulation is not a real-world intervention; historical natural experiments are not automatically randomized; physical and human-subject experiments require applicable approvals and safeguards.

## 18. Counterfactual reasoning

Counterfactual query must specify:
- factual context/evidence;
- unit or population;
- hypothetical intervention;
- outcome;
- time horizon;
- structural model revision;
- assumptions connecting factual and hypothetical worlds;
- uncertainty and identification status.

Distinguish:
- population-level intervention effect;
- unit-level potential outcome;
- individual counterfactual attribution;
- hypothetical scenario analysis.

A counterfactual result is conditional on model assumptions. It must not be reported as a directly observed alternate reality. Individual causal attribution generally requires stronger assumptions than population-level effect estimation.

## 19. Causal effect estimation

Candidate estimators may include:
- randomized experiment estimators;
- g-computation/standardization;
- inverse probability weighting;
- doubly robust estimators;
- instrumental-variable estimators;
- regression discontinuity;
- difference-in-differences;
- synthetic controls;
- mediation estimators;
- structural equation/parametric estimators.

Each estimator has assumptions. Selection is based on estimand, design, data, overlap/positivity, consistency, exchangeability, instrument validity, functional form, temporal structure and missingness. No estimator is automatically valid because it is available in a library.

The output separates:
- estimand definition;
- identification proof/assumptions;
- estimator;
- estimate;
- uncertainty interval;
- sensitivity analysis;
- target population;
- limitations.

## 20. Experiment design and information gain

When observational data do not distinguish mechanisms, generate candidate experiments or measurements that maximize expected discrimination subject to:
- safety;
- ethical constraints;
- legal/regulatory requirements;
- cost and resource limits;
- reversibility;
- feasibility;
- measurement quality;
- confounder control;
- interference between units;
- external validity.

Candidate designs may include randomized assignment, factorial designs, controlled perturbation, stepped/wave designs, natural experiments, repeated measures, additional sensor placement, passive monitoring or simulation-only tests.

A design recommendation is not authorization. Human and domain authority is required before real-world execution.

## 21. Safe experiment governance

Before proposing a real intervention, require:
- risk assessment;
- affected people/assets/systems;
- hazard and failure analysis;
- ethical/legal review;
- consent/approval where relevant;
- qualified operator;
- safe-state and stop conditions;
- rollback/recovery plan;
- monitoring and independent observer;
- data handling/privacy controls.

If any mandatory approval or safety condition is absent, mark BLOCKED_BY_AUTHORITY or SIMULATION_ONLY. Do not autonomously actuate equipment, change production parameters or expose people to an experiment.

## 22. Causal fault diagnosis: engineering example

Example scenario: machine stops; motor temperature rises; spindle speed falls.

Candidate structures include:
- bearing friction → temperature rise → protective shutdown → speed drop;
- excessive load → speed drop and motor heating → protective shutdown;
- cooling failure → temperature rise → protective shutdown;
- sensor fault → apparent temperature rise → false shutdown;
- controller fault → incorrect speed command and shutdown;
- common upstream supply problem → load/speed/temperature changes.

The algorithm must not pick a cause from event co-occurrence alone. It records sensor provenance, time alignment, operating load, cooling state, controller logs, maintenance history and alternative structures. It may propose safe offline analysis, historical comparison or a simulation. Physical inspection or intervention remains subject to qualified human approval and lockout/safety procedures.

## 23. Causal query lifecycle

1. Register question and intended decision.
2. Define target estimand/query.
3. Bind population/system and time.
4. Bind exact world-model revision.
5. Register variables and operational definitions.
6. Assemble candidate causal structures.
7. record assumptions and alternative structures.
8. Check identifiability.
9. Select observational/interventional/counterfactual analysis.
10. Select estimator or return unidentifiable.
11. Evaluate uncertainty and sensitivity.
12. Compare alternative mechanisms.
13. Generate discriminating predictions.
14. Design safe follow-up evidence acquisition.
15. Route hypothesis through AL-131.
16. Freeze report and lineage.

## 24. Causal evidence states

- OBSERVATIONAL_ASSOCIATION;
- TEMPORAL_ORDER_SUPPORTED;
- MECHANISM_PROPOSED;
- CAUSAL_GRAPH_CANDIDATE;
- EDGE_DIRECTION_UNRESOLVED;
- EQUIVALENCE_CLASS_ONLY;
- IDENTIFIED_UNDER_ASSUMPTIONS;
- PARTIALLY_IDENTIFIED;
- BOUNDS_ONLY;
- INTERVENTION_EVIDENCE_AVAILABLE;
- COUNTERFACTUAL_MODEL_DEPENDENT;
- MECHANISM_REPLICATED_WITHIN_SCOPE;
- MECHANISM_INVARIANCE_SUPPORTED_WITHIN_TESTED_DOMAINS;
- CONFLICTING_EVIDENCE;
- REFUTED_WITHIN_SCOPE;
- NOT_IDENTIFIABLE;
- INSUFFICIENT_EVIDENCE;
- OUT_OF_DOMAIN;
- BLOCKED_BY_AUTHORITY.

These states are not a single confidence ladder. For example, an association can be strongly supported while the causal direction remains unidentified.

## 25. Hypothesis and mechanism lifecycle

Hypothesis states route through AL-131. Mechanism revision preserves:
- previous model and graph;
- exact change;
- supporting/contradicting evidence;
- assumptions changed;
- new predictions;
- regression/holdout tests;
- affected domains;
- human review/approval;
- supersession reason.

Rejected hypotheses remain in historical evidence and may be reopened only with new evidence or changed assumptions. No silent deletion or automatic promotion.

## 26. Procedures

### AL272-38-01 — Causal question registration
Register causal question, intended decision and scope.

### AL272-38-02 — Estimand/query definition
Define exact effect, target and comparison.

### AL272-38-03 — Target population/system binding
Bind population, machine/system cohort, environment and selection frame.

### AL272-38-04 — Variable operationalization
Resolve measurement definitions, units, timing and lineage.

### AL272-38-05 — Causal model revision binding
Bind exact AL-113 state/model revision.

### AL272-38-06 — Structural equation registration
Register candidate endogenous equations and exogenous terms.

### AL272-38-07 — Graph edge semantics validation
Distinguish causal, associative, temporal, measurement and selection edges.

### AL272-38-08 — Feedback/time-unrolling validation
Represent dynamic feedback without silently dropping cycles.

### AL272-38-09 — Causal assumption registry projection
Attach assumptions to claim/model without creating a duplicate canonical registry.

### AL272-38-10 — Observational/interventional query separation
Enforce distinct query types and API semantics.

### AL272-38-11 — Candidate graph discovery
Run selected method with declared assumptions and version.

### AL272-38-12 — Equivalence-class preservation
Retain unresolved directions and compatible graphs.

### AL272-38-13 — Latent-confounding candidate routing
Route latent/common-cause analysis to AL-122.

### AL272-38-14 — Confounder and adjustment-set analysis
Evaluate query-specific adjustment and collider/mediator risks.

### AL272-38-15 — Selection-bias analysis
Represent inclusion, dropout, survivorship and selection mechanisms.

### AL272-38-16 — Measurement-process causal analysis
Separate physical process from sensor/measurement graph.

### AL272-38-17 — Identifiability assessment
Determine if query is identifiable under declared assumptions.

### AL272-38-18 — Partial-identification/bounds calculation
Return bounds when point identification is unavailable but bounds are justified.

### AL272-38-19 — Identification derivation audit
Store derivation, assumptions and exact method.

### AL272-38-20 — Mediation query decomposition
Define direct/indirect effects and mediator assumptions.

### AL272-38-21 — Moderation/effect-modification analysis
Declare interaction scale and context.

### AL272-38-22 — Temporal-direction analysis
Check timestamps, sampling, lag and reverse-causality alternatives.

### AL272-38-23 — Structural mechanism candidate generation
Create testable mechanism alternatives.

### AL272-38-24 — Mechanism constraint checking
Check physical, biological, mathematical or domain constraints.

### AL272-38-25 — Mechanism comparison
Compare observational, intervention, invariance and counterexample evidence.

### AL272-38-26 — Invariance/environment comparison
Test mechanism stability across declared environments/regimes.

### AL272-38-27 — Transportability assessment
Route cross-domain applicability to AL-272-32.

### AL272-38-28 — Intervention specification
Define target, operation, value, duration, scope and structural replacement.

### AL272-38-29 — Counterfactual query construction
Bind factual context, hypothetical intervention and outcome.

### AL272-38-30 — Counterfactual assumption audit
Check cross-world/structural assumptions and identification status.

### AL272-38-31 — Causal estimator selection
Select estimator from design, estimand and assumptions.

### AL272-38-32 — Estimator assumption validation
Check exchangeability, positivity, consistency, instrument validity and model requirements as relevant.

### AL272-38-33 — Effect estimate and uncertainty reporting
Report estimate, uncertainty and target scope.

### AL272-38-34 — Sensitivity analysis
Quantify or qualitatively expose vulnerability to unmeasured confounding and model violations.

### AL272-38-35 — Discriminating experiment generation
Identify evidence that separates competing causal structures.

### AL272-38-36 — Experiment feasibility and resource assessment
Route cost and compute allocation to AL-272-35.

### AL272-38-37 — Safety/ethics/authority gate
Block real-world experiment without mandatory authorization.

### AL272-38-38 — Simulation-only experiment construction
Construct a sandbox experiment while explicitly separating simulation from real-world evidence.

### AL272-38-39 — Observation and intervention evidence intake
Preserve design, assignment, adherence, exposure and outcome lineage.

### AL272-38-40 — Causal discrepancy routing
Route mismatch between causal prediction and observed outcome through AL-130 and AL-272-37.

### AL272-38-41 — Hypothesis lifecycle routing
Submit claims, alternatives and evidence to AL-131.

### AL272-38-42 — Causal claim audit and report
Produce scope-bounded, assumption-explicit causal report.

### AL272-38-43 — Negative and null result preservation
Retain null, negative, inconclusive and adverse outcomes.

### AL272-38-44 — Causal model revision proposal
Prepare governed model-change proposal without canonical mutation.

### AL272-38-45 — Reproducibility and lineage package
Freeze data, graph, assumptions, code/method version and analysis lineage.

### AL272-38-46 — Causal reasoning completeness audit
Check all mandatory definitions, assumptions, identifiability, uncertainty and authority gates.

## 27. Invariants

1. Every causal claim has immutable identity.
2. Every claim defines a causal query/estimand.
3. Target population/system is explicit.
4. Exact AL-113 model revision is bound.
5. Variables have operational definitions.
6. Units and time semantics are explicit.
7. Evidence provenance is owned by AL-050.
8. Uncertainty semantics are owned by AL-107.
9. Canonical world model is owned by AL-113.
10. Latent common causes route to AL-122.
11. Discrepancy diagnosis routes to AL-130.
12. Hypothesis lifecycle routes to AL-131.
13. Applicability and authority route to AL-071.
14. Causal graph candidate is not a confirmed mechanism.
15. Association is not causation.
16. Temporal precedence alone is not causation.
17. Feature importance is not causal effect.
18. Observational conditioning is not intervention.
19. Intervention semantics are explicit.
20. Counterfactual semantics are explicit.
21. Target population and selection frame are explicit.
22. Model assumptions are recorded.
23. Exogenous dependence assumptions are explicit.
24. Hidden confounding is considered.
25. Measurement processes are represented separately where relevant.
26. Selection mechanisms are considered.
27. Reverse causality is considered where plausible.
28. Time aggregation/subsampling limitations are recorded.
29. Feedback is explicitly time-unrolled or handled by declared cyclic semantics.
30. No unique DAG is forced when only equivalence class is identified.
31. Unresolved edge direction remains unresolved.
32. Discovery method assumptions are versioned.
33. Markov/faithfulness assumptions are not silently presumed.
34. Functional/noise assumptions are explicit.
35. Causal sufficiency is not silently presumed.
36. Missing variables are not invented as confirmed facts.
37. Confounder adjustment is query-specific.
38. Mediators are not automatically adjusted away.
39. Colliders are not blindly conditioned upon.
40. Identifiability is evaluated before estimation.
41. Identification is distinct from estimation.
42. Non-identifiable query returns explicit status.
43. Partial identification is not reported as point identification.
44. Bounds state assumptions and scope.
45. Mediation claims state mediator and confounder assumptions.
46. Coefficient attenuation alone does not establish mediation.
47. Effect modification declares scale.
48. Direct and indirect effects use declared definitions.
49. Counterfactual conclusions remain model-dependent.
50. Individual attribution is not inferred from population effect alone.
51. Intervention model replaces/modifies declared structural mechanism.
52. Intervention target, time and scope are explicit.
53. Simulation is not real-world intervention evidence.
54. Historical natural experiment is not automatically randomized.
55. Physical intervention requires qualified authority.
56. Human-subject intervention requires applicable ethical/legal approvals.
57. No autonomous actuation is allowed.
58. Experiment proposal is not execution authorization.
59. Safety, stop and rollback conditions are explicit.
60. Invariance is bounded to tested environments.
61. Transport to new domain routes through AL-272-32.
62. Mechanism stability is not universal-law proof.
63. Observational fit alone does not select causal truth.
64. Alternative mechanisms are preserved.
65. Mechanisms produce discriminating predictions or remain speculative.
66. Causal effect estimator is selected by estimand/design/assumptions.
67. Estimator availability does not imply validity.
68. Positivity/overlap is checked where required.
69. Consistency is checked where required.
70. Exchangeability assumptions are explicit where required.
71. Instrument validity is checked for IV designs.
72. Sensitivity to unmeasured confounding is reported where relevant.
73. Uncertainty intervals and sample limitations are disclosed.
74. Null results are preserved.
75. Negative and adverse outcomes are preserved.
76. Data leakage and outcome-driven model selection are prohibited.
77. Hypothesis promotion follows AL-131 governance.
78. Canonical causal graph mutation is not automatic.
79. Causal claims preserve full evidence lineage.
80. Every result is scoped to population/system, time and conditions.
81. No single scalar causal-confidence score replaces evidence dimensions.
82. Conflicting evidence remains visible.
83. Causal claim status is not a universal truth ranking.
84. Prediction mismatch routes through AL-272-37/AL-130.
85. Resource allocation routes through AL-272-35.
86. Goal and experiment planning routes through AL-272-34.
87. Attention requests route through AL-272-36.
88. No parallel evidence, hypothesis or uncertainty registry is created.
89. No autonomous source/code/runtime mutation occurs.
90. Every causal report lists what is known, assumed, unidentified and still needed.

## 28. Acceptance criteria

- Causal query is formally defined and scoped.
- Observational, interventional and counterfactual queries cannot be confused.
- Graph discovery preserves equivalence classes and unresolved directions.
- Hidden confounding, selection, measurement and temporal limitations are represented.
- Identifiability is assessed before effect estimation.
- Mediation and moderation have explicit assumptions and scales.
- Mechanism alternatives produce discriminating predictions.
- Interventions have explicit semantics and authority gates.
- Counterfactual outputs are model-dependent and labelled.
- Estimators are selected by assumptions, not convenience.
- Negative/null results and competing explanations are preserved.
- All canonical ownership boundaries remain intact.
- EXP-162 must be executed before implementation is described as validated.

## 29. Open implementation questions

1. Which AL-113 schema entities already represent variables, relations and temporal state?
2. Which causal graph representation is currently used, if any?
3. Is there an existing SQL structure for model assumptions and versioned graph edges?
4. Which AL-122 interfaces accept latent common-cause candidates?
5. Which AL-131 lifecycle fields represent causal hypotheses and evidence conflicts?
6. Which deterministic graph algorithms are already present in IThink?
7. Which data sources include intervention assignments and adherence records?
8. How are time-indexed feedback systems represented?
9. Which causal estimators can be implemented without GPU dependencies?
10. Which domain safety/ethics review workflows already exist?

Inspect existing schemas and algorithms before adding tables, duplicate registries or migrations.

## 30. References

- Pearl, J. (2010). *Causal Inference*. Proceedings of Machine Learning Research 6:39–58. https://proceedings.mlr.press/v6/pearl10a.html
- Pearl, J. (2010). *The Foundations of Causal Inference*. https://doi.org/10.1111/j.1467-9531.2010.01228.x
- Pearl, J. (2010). *An Introduction to Causal Inference*. https://pmc.ncbi.nlm.nih.gov/articles/PMC2836213/
- Spirtes, P., Zhang, K. (2016). *Causal discovery and inference: concepts and recent methodological advances*. https://doi.org/10.1186/s40535-016-0018-x
- Huber, M. (2024). *An introduction to causal discovery*. https://doi.org/10.1186/s41937-024-00131-4
- Stanford Encyclopedia of Philosophy. *Causal Models*. https://plato.stanford.edu/entries/causal-models/

These references support formal causal reasoning methods and their assumptions. They do not establish that arbitrary observational data identify a unique causal mechanism or that the proposed IThink architecture is validated.
