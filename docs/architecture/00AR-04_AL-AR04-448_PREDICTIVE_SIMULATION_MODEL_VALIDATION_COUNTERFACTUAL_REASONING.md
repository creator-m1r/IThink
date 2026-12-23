# AL-AR04-448 — Predictive Simulation, Model Validation & Counterfactual Reasoning

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-447 Meta-Learning, Self-Regulated Learning & Strategy Adaptation.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-448 specifies how the single IThink Cognitive Identity uses structured internal models to predict possible states and events, simulate bounded alternative scenarios, compare expectations with observations, diagnose model error and submit evidence-backed corrections to canonical model owners.

The capability is more demanding than pattern continuation. It must answer:
- What system and phenomenon are being modeled?
- Which entities, variables, relations, processes and constraints matter for this question?
- What should happen under explicitly stated conditions?
- What alternative outcomes follow if a specified condition or intervention changes?
- Which parts of the prediction are supported by observations, and which depend on assumptions?
- How uncertain is the prediction, and which uncertainty source dominates?
- Does the same model remain coherent across related queries and changed contexts?
- What observation could distinguish competing explanations?
- What did the model get wrong, and what evidence justifies changing it?

**AL-448 does not create another World Model.** AL-423 remains the canonical owner of the unified World Model and its durable state. AL-448 owns the bounded predictive use, simulation orchestration, prediction/observation comparison, model-coherence evaluation and discrepancy diagnosis over canonical model references. It may construct temporary task-scoped model views, but it does not persist a competing canonical world representation.

## 2. Scope

AL-448 owns:
- predictive-model episode contracts and target-system boundaries;
- task-specific model composition over canonical AL-423 structures;
- typed state, transition, observation and constraint contracts for a simulation;
- explicit assumptions, model scope, uncertainty and alternative structures;
- model coherence checks before execution;
- selection and execution of prediction/simulation methods;
- baseline predictions, intervals and bounded alternative trajectories;
- counterfactual scenario construction and intervention bookkeeping;
- uncertainty propagation and constraint verification;
- prediction-to-observation alignment and error decomposition;
- model drift, distribution shift and applicability-envelope detection;
- purpose-specific predictive performance and cross-query coherence evaluation;
- counterfactual sensitivity, invariance, ablation and component attribution;
- adaptive allocation of simulation effort;
- selection of informative observations for model discrimination;
- candidate model-correction reports and simulation-to-reality gap analysis;
- traceable model-based explanations and episode closure.

## 3. Explicit non-scope

AL-448 does not own:
- canonical World Model, world-state or entity storage (AL-113/AL-423/AL-116);
- general causal model construction, causal discovery or intervention theory (AL-095/AL-100/AL-247–AL-250 and domain owners);
- scientific research design, experiment execution and evidence synthesis (AL-429);
- inference rules and proof derivation (AL-442);
- belief revision, claim dependency invalidation and epistemic coherence (AL-443);
- claim evidence quality and calibration policy (AL-421);
- durable knowledge promotion, provenance governance and version retirement (AL-413);
- perception and sensor interpretation (AL-114/AL-115);
- attention, working memory, executive control and global orchestration (AL-439/AL-440/AL-441/AL-420);
- strategic value and final choice (AL-427);
- learning strategy selection (AL-447);
- real-world action authorization, actuation or deployment certification (AL-417).

## 4. Owner boundaries and interfaces

| Owner | Canonical responsibility | AL-448 interface |
|---|---|---|
| AL-073 | one Cognitive Identity / unified runtime | predictive simulation is one capability of the same mind |
| AL-095 / AL-100 / AL-247–250 | causal/internal models and experimentation | provide causal model structures and experiment contracts; AL-448 does not replace them |
| AL-103 / AL-436 | language grounding and meaning | resolve prediction questions and explanation semantics |
| AL-113 / AL-423 | canonical cognitive/world state and World Model | supply canonical model components; receive candidate corrections through governance |
| AL-114 / AL-115 | perception and multimodal binding | supply observation products with uncertainty and provenance |
| AL-116 / AL-120 | stable entity identity, types and constraints | resolve identities, units, types and admissible values |
| AL-118 / AL-119 | retrieval and chunking | retrieve model evidence and domain knowledge |
| AL-179 / AL-180 | categorization and structural analogy | provide category/analogy candidates; analogy is not validation |
| AL-413 | durable knowledge governance | approve durable model/knowledge changes and versions |
| AL-417 | real-world observation/action lifecycle and authorization | authorize collection, interventions and external actions |
| AL-418 | episodic memory | retain durable prediction, simulation and discrepancy episodes |
| AL-420 | unified workflow orchestration | coordinate lifecycle; not model semantics |
| AL-421 | evidence quality and calibration | assess evidence, calibration and claim strength |
| AL-427 | value evaluation and choice | decide which model questions merit resources and action |
| AL-429 | scientific discovery and evidence synthesis | design/adjudicate scientific tests and evidence |
| AL-434 | homeostasis and compute/resource limits | enforce simulation budget and safe resource envelope |
| AL-435 | epistemic self-state and metacognition | expose uncertainty about the system's own knowledge and reasoning |
| AL-438 | curiosity and research-opportunity discovery | surface candidate anomalies and opportunities |
| AL-439 / AL-440 / AL-441 | attention, working memory, executive control | allocate, maintain and sequence active simulation work |
| AL-442 / AL-443 | inference and belief revision | derive conclusions and revise dependent claims |
| AL-447 | meta-learning and strategy adaptation | improve how the system learns to select model-building/validation methods |

## 5. Fundamental distinctions

1. **Observation:** a measurement or report produced by a real observation process, with source, time, instrument, context and uncertainty.
2. **Model state:** a structured representation of a system at a specified time or abstract state.
3. **Model assumption:** a declared premise used to make the model tractable or applicable.
4. **Prediction:** a model-derived expectation about a target under stated conditions.
5. **Simulation:** a procedure that computes one or more possible model trajectories or outcomes.
6. **Counterfactual scenario:** a model scenario in which a declared condition/intervention differs from the factual or reference scenario.
7. **Intervention:** a formal change to a variable/mechanism under an explicit causal model; not merely conditioning on a correlated observation.
8. **Model entailment:** what follows inside the model given its assumptions and rules.
9. **Empirical claim:** a claim about the target world supported by observations or experiments.
10. **Model validation:** evidence that a model is adequate for a stated purpose, target and applicability envelope.
11. **Calibration:** agreement between predictive uncertainty statements and observed frequencies under a declared evaluation regime.
12. **Model error:** discrepancy between model output and matched observation, not automatically proof of one particular faulty component.

A prediction is never itself an observation. A simulated event is never silently converted into an episode of real-world history. A model can be internally coherent and still be empirically wrong; a model can predict one benchmark accurately while containing incoherent structure that fails on nearby or changed tasks.

## 6. Canonical model contract

A model-use episode references canonical AL-423 structures and specifies:
- model identity, version and owner;
- target phenomenon, system boundary and intended purpose;
- state variables, types, entities, relations, units and temporal scale;
- transition/process description and observation/measurement mapping;
- initial conditions and boundary conditions;
- hard constraints, soft constraints, invariants and exceptions;
- causal assumptions and intervention semantics, when applicable;
- parameter values, distributions and uncertainty;
- data provenance, missingness and dependence;
- validated operating envelope and known failure modes;
- method, solver/simulator version and numerical settings;
- expected outputs, metrics, tolerance and stop conditions.

Temporary composition may create a task-scoped view or execution graph, but canonical identities, knowledge, model components and durable state remain with their existing owners.

## 7. Predictive and counterfactual execution

A model-use episode proceeds through a controlled cycle:

`QUESTION → MODEL RESOLUTION → SCOPE → COHERENCE CHECK → PREDICTION → SIMULATION → CONSTRAINT CHECK → OBSERVATION COMPARISON → ERROR DIAGNOSIS → GOVERNED CORRECTION`

The cycle may branch, suspend or return to an earlier phase. Each prediction and scenario must carry its model version, initial state, conditions, assumptions, method, parameters, random seed where relevant, resource use and output trace.

Counterfactuals require an explicit reference scenario, changed variable/intervention, unchanged assumptions, and a declaration of what is held fixed. If the causal structure is unknown, the system may still perform conditional scenario analysis, but must not label the difference as a causal effect.

## 8. Uncertainty and model plurality

Do not compress all uncertainty into one scalar. Preserve at least:
- measurement uncertainty;
- initial-state uncertainty;
- parameter uncertainty;
- stochastic process variation;
- structural/model-form uncertainty;
- boundary and omitted-variable uncertainty;
- missing-data uncertainty;
- distribution-shift uncertainty;
- uncertainty about intervention semantics.

Alternative models remain available when evidence underdetermines structure. An ensemble or set of alternatives is not a claim that all models are equally plausible. Weights and rankings require explicit evidence and calibration.

## 9. Model validation and error diagnosis

Validation is purpose- and envelope-specific. A model intended for prediction may be evaluated with error and calibration metrics; a model intended for mechanism explanation requires structural and intervention tests; a model used for planning requires constraint, robustness and consequence evaluation. No single score certifies all purposes.

Prediction error diagnosis must consider:
- wrong or stale initial state;
- measurement noise, bias or alignment error;
- parameter error;
- missing or misspecified process;
- incorrect boundary condition;
- hidden confounder or omitted factor;
- invalid intervention semantics;
- numerical approximation or solver error;
- stochastic variation;
- context shift or out-of-domain use;
- unresolved unknown cause.

Do not revise a canonical model solely to fit one surprising observation. Seek repeated evidence, counterexamples, discriminating observations and alternative explanations. Corrections are proposed to AL-423/AL-443/AL-413 owners with complete lineage.

## 10. Coherence and counterfactual tests

A robust model must be tested beyond one-step output accuracy:
- repeated prediction chains must not produce impossible state transitions;
- equivalent descriptions should preserve equivalent consequences within declared tolerances;
- nearby condition changes should produce coherent changes where continuity is expected;
- declared invariants should survive permitted interventions;
- counterfactual outcomes should respect model constraints;
- component ablation should reveal dependencies and brittle shortcuts;
- held-out and distribution-shift tests should reveal applicability boundaries.

A model that fits one sequence but fails structurally similar sequences is not considered generally validated.

## 11. Simulation budget and safety

Simulation effort is selected according to consequence, uncertainty, expected information gain, model sensitivity, and compute cost. Use cheap screening or analytic bounds before expensive rollouts when suitable. All resource use is bounded by AL-434.

Simulated actions are not real actions. A favorable simulation does not authorize an intervention, data collection, robot movement, medical procedure or deployment. AL-417 and qualified human/domain authorities retain real-world authorization. High-consequence simulations must state limitations and review requirements.

## 12. Algorithms

### AL448.01 — Establish a predictive-model mandate

Create a bounded model-use episode declaring the target phenomenon, question, decision relevance, authorized data, model scope, prediction horizon, scenario budget, risk class, resource ceiling and required evidence. Distinguish model use from model construction, scientific validation and real-world action.

### AL448.02 — Resolve canonical model and target identity

Resolve target entities, processes, properties, relations and model references through AL-116/AL-120 and canonical AL-423 World Model. Record exact model version and provenance. Do not create a competing world model or duplicate entity registry.

### AL448.03 — Define the target system boundary

Specify what belongs inside the modeled system, what is external, the relevant spatial/temporal scale, boundary conditions, interfaces and omitted factors. Mark open boundaries and unknown external influences explicitly.

### AL448.04 — Define prediction question and outcome semantics

Translate the question into typed target variables, event predicates, time horizon, units, granularity, tolerance and observation conditions. Separate prediction of state, event, trajectory, relation, intervention outcome and explanation.

### AL448.05 — Identify model purpose and adequacy criteria

State whether the model is intended for description, prediction, explanation, counterfactual exploration, planning support or diagnosis. Define purpose-specific adequacy criteria; predictive accuracy alone does not establish causal or explanatory adequacy.

### AL448.06 — Assemble model inputs with provenance

Retrieve canonical observations, measurements, domain rules, causal hypotheses, constraints and prior model parameters. Preserve source, timestamp, instrument, transformation, unit, missingness and dependence; never promote simulated values to observations.

### AL448.07 — Construct a task-scoped model view

Compose a temporary, versioned view over canonical World Model components, causal models and domain constraints. Preserve component ownership and interface contracts. Temporary composition is not a second canonical knowledge store.

### AL448.08 — Represent state variables and relations

Bind typed variables, entities, properties, relations, units, domains, temporal indices and identity conditions. Detect ambiguous references, incompatible units, hidden aggregation and invalid state aliasing before simulation.

### AL448.09 — Represent transition and observation functions

Specify separately how modeled state changes over time/intervention and how latent state yields observable measurements. Include sampling, sensor noise, reporting artifacts, partial observability and missing observations where relevant.

### AL448.10 — Declare assumptions, constraints and invariants

Record explicit assumptions, domain restrictions, conservation laws, logical constraints, temporal rules, boundary conditions and known exceptions. Distinguish hard constraints from soft preferences and empirical regularities.

### AL448.11 — Represent uncertainty and alternative models

Keep parameter uncertainty, measurement uncertainty, structural uncertainty, stochastic variation, missing knowledge and model disagreement distinct. Preserve alternative model structures when evidence does not justify a single choice.

### AL448.12 — Check model coherence before execution

Check type consistency, dimensional consistency, referential integrity, causal direction declarations, temporal ordering, constraint satisfiability, boundary completeness and version compatibility. Block execution on critical unresolved defects.

### AL448.13 — Select prediction method and resolution

Choose analytical derivation, rule execution, numerical simulation, state-space rollout, event simulation, qualitative reasoning or a hybrid according to model structure and purpose. Declare approximation, discretization and numerical tolerance.

### AL448.14 — Generate a baseline prediction

Run the selected model from a recorded initial state and conditions. Produce a time-indexed or event-indexed prediction with assumptions, uncertainty, model version, method and execution trace.

### AL448.15 — Generate calibrated prediction intervals

Where the model supports probabilistic outputs, produce calibrated distributions or intervals with stated coverage interpretation and reference population. Do not turn uncalibrated scores into probabilities.

### AL448.16 — Generate alternative future trajectories

Generate a bounded set of plausible trajectories across declared parameter, initial-state and environmental variations. Preserve scenario identity, sampling policy, weights or selection rationale and unrepresented regions.

### AL448.17 — Generate counterfactual scenarios

Create explicit alternative scenarios by changing a declared variable, event, action or condition while holding other assumptions fixed as required by the question. Record the factual baseline and intervention semantics; do not imply that an unobserved alternative is an observed event.

### AL448.18 — Apply interventions without confusing observation

Distinguish conditioning on observed data from intervening on a variable or mechanism. Preserve the causal model assumptions required for intervention semantics. If causal structure is unavailable or disputed, label output as conditional scenario analysis, not causal effect.

### AL448.19 — Propagate uncertainty through simulation

Propagate uncertainty from initial conditions, parameters, structure, observations and stochastic transitions where the method permits. Identify dominant uncertainty sources and avoid reporting false precision.

### AL448.20 — Check physical, logical and domain constraints

Validate every simulated trajectory against declared hard constraints, domain laws, type/unit rules, temporal consistency and impossible-state exclusions. A visually plausible output is not sufficient evidence of model validity.

### AL448.21 — Compare predictions with observations

When new observations become available, align predicted and observed variables, units, timestamps, sampling rates and context. Report missing matches and comparability limits before calculating error.

### AL448.22 — Decompose prediction error

Classify residual discrepancy into observation noise, measurement bias, initial-state error, parameter error, structural omission, boundary error, intervention mismatch, distribution shift, stochastic variation or unknown cause. Retain multiple diagnoses when unresolved.

### AL448.23 — Detect model drift and distribution shift

Monitor whether target conditions, data-generating processes, measurement instruments, population, operating regime or environment have moved beyond the model's validated envelope. Mark predictions stale or out-of-domain.

### AL448.24 — Evaluate predictive performance by target

Use metrics appropriate to the target: calibration, proper scoring, error distributions, event discrimination, interval coverage, trajectory deviation, ranking or constraint violation. Report subgroup and regime performance rather than only one aggregate score.

### AL448.25 — Test model coherence across related queries

Probe whether the same model gives mutually compatible answers across sequences, nearby conditions, equivalent representations and related tasks. Detect impossible state transitions and brittle behavior hidden by isolated task accuracy.

### AL448.26 — Test counterfactual sensitivity and invariance

Check whether changing an intervention variable produces directionally and structurally coherent consequences, while declared invariant relations remain preserved. Separate expected sensitivity from prohibited side effects.

### AL448.27 — Perform ablation and component attribution

Where feasible, remove or perturb one model component, assumption or data source at a time to determine its contribution to outputs. Record interactions and avoid attributing effects when multiple components change together.

### AL448.28 — Allocate simulation effort adaptively

Choose simulation depth and scenario count based on uncertainty, consequence, decision relevance, expected information gain and resource cost. Use cheap screening first; reserve expensive rollouts for unresolved consequential questions.

### AL448.29 — Select informative next observations

Identify which observation, measurement or authorized experiment would best distinguish competing model explanations. Route scientific experimental design to AL-429 and causal experiment owners; do not collect data without authorization.

### AL448.30 — Propose canonical model corrections

Translate supported discrepancies into explicit candidate updates to AL-423 canonical World Model components, including changed assumptions, parameters, relations, scope or applicability. Preserve old versions and evidence dependencies.

### AL448.31 — Reconcile model updates with belief revision

Submit candidate corrections and affected claims to AL-443 for dependency-aware belief revision, AL-421 for evidence quality and AL-413 for durable governance. AL-448 does not silently rewrite canonical facts or causal models.

### AL448.32 — Assess model applicability and transfer

Evaluate whether a model remains valid in a new domain, scale, population, environment or task. Map preserved structure and changed assumptions; treat transfer as a new claim requiring target-specific evidence.

### AL448.33 — Detect simulation-to-reality gaps

Compare simulated and observed behavior under matched conditions, identify omitted real-world constraints and account for embodiment, actuation, latency, friction, human behavior and measurement differences where relevant. Simulation success never certifies deployment safety.

### AL448.34 — Produce a model-based explanation

Explain a prediction through traceable model components, assumptions, dependencies, constraints and alternative scenarios. Distinguish what the model entails from what is empirically established about reality.

### AL448.35 — Close, suspend or escalate model-use episode

Close only after declared prediction/evaluation criteria and unresolved limitations are reported. Suspend on invalid inputs, out-of-domain conditions, unsafe simulation, resource exhaustion or stale model version; escalate high-consequence conclusions for qualified human review.

### AL448.36 — Audit prediction reproducibility and provenance lineage

Verify that a prediction can be reconstructed from immutable canonical model/component versions, source observations, transformations, initial conditions, assumptions, solver/simulator version, numerical settings and stochastic configuration. Record missing lineage, nondeterministic dependencies, incompatible versions and reproducibility limits. A reproducibility failure is not automatically a model-theory failure, but it blocks claims that the result has been independently reproduced.

## 13. Output contract

Every AL-448 episode returns:
- question, target identity, purpose and model-use mandate;
- canonical model references and exact versions;
- system boundary, variables, units, state and observation mapping;
- assumptions, constraints, invariants and causal/intervention semantics;
- alternative model structures and uncertainty decomposition;
- coherence-check results and unresolved defects;
- method, execution settings, resource use and complete prediction/simulation trace;
- baseline and counterfactual scenarios, each explicitly labeled;
- constraint verification and applicability-envelope result;
- aligned observation/prediction comparison;
- error decomposition, competing diagnoses and drift indicators;
- predictive performance, calibration and cross-query coherence results;
- informative-observation proposals and authorization dependencies;
- candidate corrections, owner routing and governance disposition;
- explanation of model entailments versus empirical claims;
- unresolved risks, limitations and close/suspend/escalate decision.

## 14. Completion criteria

An episode is complete only relative to the declared purpose, target, context, model version, evaluation data and evidence gates. It must report model scope, assumptions, constraints, uncertainty, execution trace, comparison quality, error diagnosis, applicability envelope and limitations. A single successful forecast does not establish general model validity. Counterfactual validity cannot be established from unobserved outcomes alone; it requires justified structural assumptions and, where possible, intervention-grounded tests.

## 15. Research basis and limitations

Research 36 is a selected design dossier, not a systematic review or meta-analysis. It draws on predictive processing, counterfactual simulation in causal cognition, model-based evaluation and predictive world modeling. These literatures motivate explicit generative structure, interventions, simulation and coherence tests, while also emphasizing that empirical support is uneven and benchmark success may hide incoherent internal models.

## 16. Explicit non-claims

AL-448 does not claim that predictive processing is a settled universal theory of the brain, that a generative model necessarily understands its target, that a counterfactual simulation reveals what would actually have happened, that predictive accuracy proves causal correctness, or that simulation success authorizes real-world action. It specifies an architecture to be implemented and independently tested.
