# AL-AR04-272-60 — Counterfactual Reasoning, Alternative Worlds and Scenario Simulation

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Parent chain:** AL-272-38, AL-272-39, AL-272-44–49, AL-272-54, AL-272-57–59  
**Core boundary:** hypothetical worlds are isolated computational branches, never observations or canonical facts.

## 1. Purpose

Specify a deterministic, auditable subsystem that answers bounded "what if?" questions by constructing alternative world states, applying explicit interventions, propagating consequences through declared causal or dynamical models, comparing outcomes and explaining uncertainty.

The subsystem must help IThink reason about possible consequences without confusing:
- observation with intervention;
- prediction with counterfactual identification;
- simulation with real-world experiment;
- model verification with model validation;
- possible outcome with factual event;
- scenario preference with execution authorization.

## 2. Research basis and constraints

### 2.1 Counterfactual simulation as a composed operation
Gerstenberg's 2024 review describes counterfactual simulation through three components: a generative model of the world, interventions on that model, and simulation of intervention consequences. This motivates an explicit pipeline rather than free-form narrative generation. The review concerns human causal cognition and does not prove that the proposed software architecture is biologically equivalent to human reasoning. https://doi.org/10.1016/j.tics.2024.04.012

### 2.2 Structural causal models and potential outcomes are not interchangeable by assumption
De Lara (2025) analyzes mathematical conditions under which counterfactual outcomes from structural causal models and Rubin-style potential-outcome models may or may not coincide, even when models are compatible with the same observations. IThink must bind each result to its formal framework and assumptions; cross-framework conversion requires a compatibility proof or an explicit unresolved status. https://doi.org/10.1515/jci-2024-0033

### 2.3 Simulation credibility is purpose-specific
NASA-STD-7009B Change 1 is listed as active and dated March 5, 2024. It addresses model/simulation design, development, use, acceptance criteria and credibility products across the lifecycle. IThink adopts the general engineering lesson that credibility is assessed for a declared use and scope, not globally. This is a design reference, not a claim that IThink is NASA-compliant. https://standards.nasa.gov/standard/nasa/nasa-std-7009

### 2.4 Verification, validation and uncertainty are distinct
The National Academies' 2024 digital-twin report distinguishes verification of computational implementation from validation against the real system for intended use, and emphasizes uncertainty quantification and changing model/data conditions. IThink must report these dimensions separately. https://doi.org/10.17226/26894

### 2.5 Counterfactual prediction cannot be evaluated like ordinary factual prediction
A 2025 paper on estimating and evaluating counterfactual prediction models explains that potential outcomes under all strategies are not jointly observed and that evaluation requires causal identification assumptions and specialized estimands. IThink must not label a hypothetical outcome "validated" merely because factual predictive accuracy is high. https://doi.org/10.1002/sim.70287

## 3. Architectural ownership

- **AL-272-38:** causal graph, structural causal models, identifiability and intervention semantics.
- **AL-272-39:** experimental design, preregistration and real-world experiment governance.
- **AL-272-44–48:** scientific models, simulation, parameter estimation, multiscale models and dynamics/control.
- **AL-272-49:** information gain and value of information.
- **AL-272-50:** episodic/semantic/procedural memory and provenance.
- **AL-272-51–54:** spatial, embodied, object and event state.
- **AL-272-57–58:** working context and global workspace coordination.
- **AL-272-59:** contradiction and evidence arbitration.
- **AL-113:** canonical world model.
- **AL-050:** canonical provenance.
- **AL-107:** uncertainty.
- **AL-131:** hypothesis lifecycle.
- **AL-073:** competency registry.
- **AL-089:** safety/authorization.
- **AL-028:** runtime orchestration.

AL-272-60 owns scenario identity, branch isolation, intervention orchestration, simulation trace and scenario comparison contracts. It does not create parallel canonical world, evidence, causal-model or hypothesis registries.

## 4. Core semantic distinctions

1. **Factual baseline:** a versioned reconstruction of observed/accepted state at a declared time.
2. **Intervention:** a specified change imposed on a model variable, mechanism, policy or action.
3. **Conditioning:** restriction to cases with an observed/assumed value; not equivalent to intervention.
4. **Counterfactual:** outcome under a specified alternative condition, defined by a model/framework and assumptions.
5. **Forecast:** prediction of a future observation under a stated regime; not automatically a counterfactual.
6. **Simulation:** computation of model behavior under inputs and initial/boundary conditions.
7. **Experiment:** governed procedure that obtains real observations; simulation does not count as one.
8. **Verification:** whether the implementation correctly solves the specified mathematical/computational problem.
9. **Validation:** degree to which model represents the real system for a particular intended use.
10. **Credibility:** fit-for-purpose assessment based on verification, validation, uncertainty, data pedigree, robustness and consequences.
11. **Decision:** selection under explicit objectives and constraints; it does not authorize execution.
12. **Observed outcome:** evidence from the real world, never a simulated result.

## 5. Alternative-world model

### 5.1 ScenarioDefinition
Fields: scenario_id; schema_version; title; purpose; query; target_outcome; target_population/system; baseline_snapshot_ref; parent_scenario_id; model_refs[]; intervention_set[]; assumptions[]; constraints[]; horizon; temporal_resolution; output_variables[]; resource_budget_ref; policy_ref; creator; created_at.

### 5.2 WorldBranch
Fields: world_id; parent_world_id; scenario_id; baseline_hash; branch_sequence; branch_status; state_overlay_ref; changed_variables[]; unchanged_variables[]; derived_values[]; event_trace_ref; model_version_refs[]; uncertainty_ref; provenance_ref; isolation_policy; created_at.

### 5.3 InterventionRecord
Fields: intervention_id; target_variable/entity; operation (set, shift, remove, add, policy, sequence); value/distribution; units; start/end time; intervention semantics; affected mechanisms; excluded mechanisms; preconditions; assumptions; source/request reference; hash.

### 5.4 ModelBinding
Fields: model_id/version; formalism (SCM, potential outcomes, ODE, PDE, discrete event, agent-based, state-space, hybrid, rule system, other); equations/graph; variable mapping; exogenous inputs; parameters; initial/boundary conditions; solver; calibration data; validation evidence; applicability envelope; known limitations; model owner.

### 5.5 ScenarioOutcome
Fields: output variable; estimand; scenario/world ID; value or distribution; units; time index; uncertainty decomposition; constraint status; provenance; model/solver versions; numerical diagnostics; outcome epistemic class.

### 5.6 ScenarioComparison
Fields: baseline and alternative IDs; aligned target; contrast definition; difference/effect; distribution/interval; assumptions; sensitivity; applicability; robustness; Pareto dimensions; unresolved uncertainties; decision relevance.

## 6. Intervention semantics and causal identification

- Interventions must specify whether they replace a structural assignment, alter an exogenous input, modify a policy, add/remove an event or change a control sequence.
- Passive conditioning and intervention are distinct operations.
- The model must state which mechanisms are held invariant and which may respond to intervention.
- Confounding, selection, mediation, interference, consistency, positivity/support and transportability assumptions must be explicit where relevant.
- If the intervention lies outside observed support, mark extrapolation and quantify/describe it; do not silently treat it as interpolation.
- If the target estimand is not identified from available assumptions/data, return NOT_IDENTIFIED or MODEL_CONDITIONAL rather than an unconditional causal claim.
- Structural causal model and potential-outcome results are not merged unless a documented mapping establishes required equivalence for the query.

## 7. Branch isolation and state semantics

- A scenario starts from an immutable baseline snapshot.
- Branches use copy-on-write overlays; unchanged entities may be referenced, but derived values belong to the branch.
- Every changed variable carries intervention lineage; every derived variable carries model and parent lineage.
- Nested scenarios inherit parent assumptions explicitly and may override only declared fields.
- Sibling branches cannot mutate each other.
- No hypothetical record is written into canonical AL-113 world state or episodic memory as an observation.
- A branch may be promoted only as a scenario artifact or proposal; factual promotion requires new evidence and canonical owner approval.

## 8. Scenario generation and search

- Accept user-specified alternatives, bounded parameter grids, rule-generated branches or uncertainty samples.
- Record generation policy and all candidate branches, including rejected/pruned candidates.
- Apply hard constraints before ranking.
- Avoid combinatorial explosion with explicit budgets, staged search, sensitivity screening and declared dominance rules.
- Never prune a branch solely because it is uncommon, inconvenient or contradicts a preferred narrative.
- Preserve Pareto-optimal alternatives where no single objective dominates.
- A generated alternative is a hypothesis, not a discovered fact.

## 9. Simulation and uncertainty

Track separate uncertainty sources:
- initial-state/observation uncertainty;
- parameter uncertainty;
- structural/model-form uncertainty;
- exogenous process uncertainty;
- stochastic simulation variability;
- numerical/solver error;
- measurement error in validation data;
- causal identification uncertainty;
- extrapolation/domain-transfer uncertainty.

Record solver, tolerances, step size, convergence, random seed, generator version, sample design, replicate count and hardware/software environment when relevant. Report numerical instability and non-convergence as outcomes, not as successful estimates.

## 10. Verification, validation and credibility

### Verification
- unit/property tests for equations and transformations;
- analytical solutions where available;
- conservation and invariant checks;
- dimensional consistency;
- solver convergence and numerical error;
- independent implementation or benchmark comparison;
- deterministic replay and reproducibility.

### Validation
- compare with independent observations relevant to the intended use;
- define validation domain, population, operating regime and time horizon;
- assess residual structure and predictive calibration;
- retain failed, inconclusive and adverse validation results;
- detect distribution/regime shift and stale validation evidence.

### Credibility
Assess model purpose, scope, input pedigree, assumptions, uncertainty, robustness, use history, limitations and consequences of erroneous outputs. No universal credibility score is permitted unless a domain-specific policy explicitly defines one; the multidimensional evidence remains visible.

## 11. Comparison and decision support

- Compare like with like: same target, estimand, units, population, horizon and baseline version.
- Distinguish absolute outcome, difference, ratio, risk, utility, constraint satisfaction and causal effect.
- Report uncertainty and sensitivity of scenario ranking.
- Separate model output from decision utility.
- If objective weights are unspecified or contested, retain Pareto alternatives.
- Value-of-information requests route to AL-272-49 / AL-272-35.
- A recommended scenario is not permission to execute it.

## 12. Safety, authority and governance

- No physical actuation, production control, financial transaction, external communication or deployment is initiated by scenario simulation.
- High-impact and safety-critical scenarios require scoped human review.
- Simulation approval does not authorize real intervention.
- Real-world experiments route through AL-272-39 and AL-089.
- Human approval binds to exact scenario/model/baseline/intervention hashes, scope, policy and expiry.
- Changes to baseline, model, intervention, policy or relevant assumptions invalidate approval.
- No self-approval, self-modification or permission escalation.

## 13. Offline-first implementation

First implementation should use local SQL metadata, immutable references, deterministic in-process evaluators and CPU-friendly model adapters. Keep large datasets and simulation artifacts outside working memory; load only required slices. Use copy-on-write state overlays and content-addressed artifacts. GPU, cloud simulation, external brokers and live digital-twin connectivity are not prerequisites.

## 14. Procedures and invariants

40 procedures and 400 invariants:

### AL272-60-01 — Scenario request formalization
Convert a what-if question into a typed request with target outcome, intervention variables, comparison baseline, time horizon, population/system scope and decision purpose.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I001.** All scenario inputs reference immutable, versioned source records.
- **I002.** Factual baseline and hypothetical state are distinct typed objects.
- **I003.** Interventions are not confused with observations or passive conditioning.
- **I004.** Every output is tagged with scenario, model and solver versions.
- **I005.** Unknown or unidentified causal effects remain explicitly unknown.
- **I006.** Alternative branches never overwrite one another or canonical state.
- **I007.** Scope, time horizon and target population are explicit.
- **I008.** Failure and infeasibility are preserved as results, not hidden.
- **I009.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I010.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-02 — Factual baseline snapshot
Resolve a versioned factual baseline from canonical world-state, evidence and event records; preserve observation times, validity intervals and provenance.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I011.** All scenario inputs reference immutable, versioned source records.
- **I012.** Factual baseline and hypothetical state are distinct typed objects.
- **I013.** Interventions are not confused with observations or passive conditioning.
- **I014.** Every output is tagged with scenario, model and solver versions.
- **I015.** Unknown or unidentified causal effects remain explicitly unknown.
- **I016.** Alternative branches never overwrite one another or canonical state.
- **I017.** Scope, time horizon and target population are explicit.
- **I018.** Failure and infeasibility are preserved as results, not hidden.
- **I019.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I020.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-03 — Alternative-world identity
Allocate immutable world_id, parent_world_id, branch lineage, scenario ID, schema version and isolation boundary for each hypothetical world.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I021.** All scenario inputs reference immutable, versioned source records.
- **I022.** Factual baseline and hypothetical state are distinct typed objects.
- **I023.** Interventions are not confused with observations or passive conditioning.
- **I024.** Every output is tagged with scenario, model and solver versions.
- **I025.** Unknown or unidentified causal effects remain explicitly unknown.
- **I026.** Alternative branches never overwrite one another or canonical state.
- **I027.** Scope, time horizon and target population are explicit.
- **I028.** Failure and infeasibility are preserved as results, not hidden.
- **I029.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I030.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-04 — Intervention specification
Represent interventions as explicit assignments, policies, constraints or action sequences with target variables, values, timing and intervention semantics.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I031.** All scenario inputs reference immutable, versioned source records.
- **I032.** Factual baseline and hypothetical state are distinct typed objects.
- **I033.** Interventions are not confused with observations or passive conditioning.
- **I034.** Every output is tagged with scenario, model and solver versions.
- **I035.** Unknown or unidentified causal effects remain explicitly unknown.
- **I036.** Alternative branches never overwrite one another or canonical state.
- **I037.** Scope, time horizon and target population are explicit.
- **I038.** Failure and infeasibility are preserved as results, not hidden.
- **I039.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I040.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-05 — Intervention admissibility
Check whether intervention targets are manipulable, well-defined, within model scope and not confused with observations or conditioning.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I041.** All scenario inputs reference immutable, versioned source records.
- **I042.** Factual baseline and hypothetical state are distinct typed objects.
- **I043.** Interventions are not confused with observations or passive conditioning.
- **I044.** Every output is tagged with scenario, model and solver versions.
- **I045.** Unknown or unidentified causal effects remain explicitly unknown.
- **I046.** Alternative branches never overwrite one another or canonical state.
- **I047.** Scope, time horizon and target population are explicit.
- **I048.** Failure and infeasibility are preserved as results, not hidden.
- **I049.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I050.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-06 — Structural causal model binding
Bind scenario to a versioned structural causal model, equations, graph, exogenous variables, parameter set, assumptions and identification status.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I051.** All scenario inputs reference immutable, versioned source records.
- **I052.** Factual baseline and hypothetical state are distinct typed objects.
- **I053.** Interventions are not confused with observations or passive conditioning.
- **I054.** Every output is tagged with scenario, model and solver versions.
- **I055.** Unknown or unidentified causal effects remain explicitly unknown.
- **I056.** Alternative branches never overwrite one another or canonical state.
- **I057.** Scope, time horizon and target population are explicit.
- **I058.** Failure and infeasibility are preserved as results, not hidden.
- **I059.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I060.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-07 — Potential-outcome model binding
Bind potential-outcome estimands and treatment strategies explicitly; do not silently assume equivalence with structural do-interventions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I061.** All scenario inputs reference immutable, versioned source records.
- **I062.** Factual baseline and hypothetical state are distinct typed objects.
- **I063.** Interventions are not confused with observations or passive conditioning.
- **I064.** Every output is tagged with scenario, model and solver versions.
- **I065.** Unknown or unidentified causal effects remain explicitly unknown.
- **I066.** Alternative branches never overwrite one another or canonical state.
- **I067.** Scope, time horizon and target population are explicit.
- **I068.** Failure and infeasibility are preserved as results, not hidden.
- **I069.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I070.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-08 — Model compatibility analysis
Compare causal frameworks, variable semantics, counterfactual definitions and assumptions; retain divergent results if frameworks are not equivalent.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I071.** All scenario inputs reference immutable, versioned source records.
- **I072.** Factual baseline and hypothetical state are distinct typed objects.
- **I073.** Interventions are not confused with observations or passive conditioning.
- **I074.** Every output is tagged with scenario, model and solver versions.
- **I075.** Unknown or unidentified causal effects remain explicitly unknown.
- **I076.** Alternative branches never overwrite one another or canonical state.
- **I077.** Scope, time horizon and target population are explicit.
- **I078.** Failure and infeasibility are preserved as results, not hidden.
- **I079.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I080.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-09 — Counterfactual query compilation
Compile natural-language or typed request into a deterministic query graph with explicit target, intervention, contrast and outcome semantics.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I081.** All scenario inputs reference immutable, versioned source records.
- **I082.** Factual baseline and hypothetical state are distinct typed objects.
- **I083.** Interventions are not confused with observations or passive conditioning.
- **I084.** Every output is tagged with scenario, model and solver versions.
- **I085.** Unknown or unidentified causal effects remain explicitly unknown.
- **I086.** Alternative branches never overwrite one another or canonical state.
- **I087.** Scope, time horizon and target population are explicit.
- **I088.** Failure and infeasibility are preserved as results, not hidden.
- **I089.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I090.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-10 — World-state cloning
Create a copy-on-write hypothetical state from a frozen baseline; never mutate canonical facts, events, memories or live state.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I091.** All scenario inputs reference immutable, versioned source records.
- **I092.** Factual baseline and hypothetical state are distinct typed objects.
- **I093.** Interventions are not confused with observations or passive conditioning.
- **I094.** Every output is tagged with scenario, model and solver versions.
- **I095.** Unknown or unidentified causal effects remain explicitly unknown.
- **I096.** Alternative branches never overwrite one another or canonical state.
- **I097.** Scope, time horizon and target population are explicit.
- **I098.** Failure and infeasibility are preserved as results, not hidden.
- **I099.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I100.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-11 — Causal propagation
Propagate interventions through declared causal mechanisms and temporal dependencies, marking every derived value with its parent causes and model version.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I101.** All scenario inputs reference immutable, versioned source records.
- **I102.** Factual baseline and hypothetical state are distinct typed objects.
- **I103.** Interventions are not confused with observations or passive conditioning.
- **I104.** Every output is tagged with scenario, model and solver versions.
- **I105.** Unknown or unidentified causal effects remain explicitly unknown.
- **I106.** Alternative branches never overwrite one another or canonical state.
- **I107.** Scope, time horizon and target population are explicit.
- **I108.** Failure and infeasibility are preserved as results, not hidden.
- **I109.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I110.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-12 — Dynamic process simulation
Simulate continuous, discrete, hybrid, delayed and event-driven processes using explicit solver, step size, horizon and boundary conditions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I111.** All scenario inputs reference immutable, versioned source records.
- **I112.** Factual baseline and hypothetical state are distinct typed objects.
- **I113.** Interventions are not confused with observations or passive conditioning.
- **I114.** Every output is tagged with scenario, model and solver versions.
- **I115.** Unknown or unidentified causal effects remain explicitly unknown.
- **I116.** Alternative branches never overwrite one another or canonical state.
- **I117.** Scope, time horizon and target population are explicit.
- **I118.** Failure and infeasibility are preserved as results, not hidden.
- **I119.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I120.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-13 — Constraint propagation
Apply physical, logical, dimensional, resource, temporal and domain constraints; detect infeasible scenario branches without silently repairing them.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I121.** All scenario inputs reference immutable, versioned source records.
- **I122.** Factual baseline and hypothetical state are distinct typed objects.
- **I123.** Interventions are not confused with observations or passive conditioning.
- **I124.** Every output is tagged with scenario, model and solver versions.
- **I125.** Unknown or unidentified causal effects remain explicitly unknown.
- **I126.** Alternative branches never overwrite one another or canonical state.
- **I127.** Scope, time horizon and target population are explicit.
- **I128.** Failure and infeasibility are preserved as results, not hidden.
- **I129.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I130.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-14 — Branch generation
Generate a bounded set of alternative interventions or assumptions from explicit parameter ranges, rules or user-specified choices.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I131.** All scenario inputs reference immutable, versioned source records.
- **I132.** Factual baseline and hypothetical state are distinct typed objects.
- **I133.** Interventions are not confused with observations or passive conditioning.
- **I134.** Every output is tagged with scenario, model and solver versions.
- **I135.** Unknown or unidentified causal effects remain explicitly unknown.
- **I136.** Alternative branches never overwrite one another or canonical state.
- **I137.** Scope, time horizon and target population are explicit.
- **I138.** Failure and infeasibility are preserved as results, not hidden.
- **I139.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I140.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-15 — Scenario combinatorics control
Estimate branch growth, prune only by declared dominance or infeasibility rules, and preserve a record of every pruned branch and reason.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I141.** All scenario inputs reference immutable, versioned source records.
- **I142.** Factual baseline and hypothetical state are distinct typed objects.
- **I143.** Interventions are not confused with observations or passive conditioning.
- **I144.** Every output is tagged with scenario, model and solver versions.
- **I145.** Unknown or unidentified causal effects remain explicitly unknown.
- **I146.** Alternative branches never overwrite one another or canonical state.
- **I147.** Scope, time horizon and target population are explicit.
- **I148.** Failure and infeasibility are preserved as results, not hidden.
- **I149.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I150.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-16 — Uncertainty propagation
Propagate parameter, measurement, structural, stochastic, initial-state and model-form uncertainty as distinct components.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I151.** All scenario inputs reference immutable, versioned source records.
- **I152.** Factual baseline and hypothetical state are distinct typed objects.
- **I153.** Interventions are not confused with observations or passive conditioning.
- **I154.** Every output is tagged with scenario, model and solver versions.
- **I155.** Unknown or unidentified causal effects remain explicitly unknown.
- **I156.** Alternative branches never overwrite one another or canonical state.
- **I157.** Scope, time horizon and target population are explicit.
- **I158.** Failure and infeasibility are preserved as results, not hidden.
- **I159.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I160.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-17 — Stochastic simulation control
Use recorded seeds, generator/version, sampling design, replicate count and convergence diagnostics; distinguish sampling variability from model uncertainty.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I161.** All scenario inputs reference immutable, versioned source records.
- **I162.** Factual baseline and hypothetical state are distinct typed objects.
- **I163.** Interventions are not confused with observations or passive conditioning.
- **I164.** Every output is tagged with scenario, model and solver versions.
- **I165.** Unknown or unidentified causal effects remain explicitly unknown.
- **I166.** Alternative branches never overwrite one another or canonical state.
- **I167.** Scope, time horizon and target population are explicit.
- **I168.** Failure and infeasibility are preserved as results, not hidden.
- **I169.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I170.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-18 — Sensitivity analysis
Evaluate local/global sensitivity, interactions, threshold effects and ranking stability over declared input ranges and assumptions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I171.** All scenario inputs reference immutable, versioned source records.
- **I172.** Factual baseline and hypothetical state are distinct typed objects.
- **I173.** Interventions are not confused with observations or passive conditioning.
- **I174.** Every output is tagged with scenario, model and solver versions.
- **I175.** Unknown or unidentified causal effects remain explicitly unknown.
- **I176.** Alternative branches never overwrite one another or canonical state.
- **I177.** Scope, time horizon and target population are explicit.
- **I178.** Failure and infeasibility are preserved as results, not hidden.
- **I179.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I180.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-19 — Robustness and stress testing
Test plausible perturbations, boundary cases, distribution shifts and adverse conditions; report fragile conclusions and failure regions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I181.** All scenario inputs reference immutable, versioned source records.
- **I182.** Factual baseline and hypothetical state are distinct typed objects.
- **I183.** Interventions are not confused with observations or passive conditioning.
- **I184.** Every output is tagged with scenario, model and solver versions.
- **I185.** Unknown or unidentified causal effects remain explicitly unknown.
- **I186.** Alternative branches never overwrite one another or canonical state.
- **I187.** Scope, time horizon and target population are explicit.
- **I188.** Failure and infeasibility are preserved as results, not hidden.
- **I189.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I190.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-20 — Alternative-world comparison
Compare scenario outputs against baseline using aligned variables, units, time horizons, populations, estimands and uncertainty summaries.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I191.** All scenario inputs reference immutable, versioned source records.
- **I192.** Factual baseline and hypothetical state are distinct typed objects.
- **I193.** Interventions are not confused with observations or passive conditioning.
- **I194.** Every output is tagged with scenario, model and solver versions.
- **I195.** Unknown or unidentified causal effects remain explicitly unknown.
- **I196.** Alternative branches never overwrite one another or canonical state.
- **I197.** Scope, time horizon and target population are explicit.
- **I198.** Failure and infeasibility are preserved as results, not hidden.
- **I199.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I200.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-21 — Counterfactual attribution
Estimate contribution of an intervention only under stated causal assumptions and an identified estimand; separate association and model-based decomposition.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I201.** All scenario inputs reference immutable, versioned source records.
- **I202.** Factual baseline and hypothetical state are distinct typed objects.
- **I203.** Interventions are not confused with observations or passive conditioning.
- **I204.** Every output is tagged with scenario, model and solver versions.
- **I205.** Unknown or unidentified causal effects remain explicitly unknown.
- **I206.** Alternative branches never overwrite one another or canonical state.
- **I207.** Scope, time horizon and target population are explicit.
- **I208.** Failure and infeasibility are preserved as results, not hidden.
- **I209.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I210.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-22 — Temporal and event reasoning
Preserve event ordering, delays, feedback, duration, concurrent processes and time-varying interventions in each scenario.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I211.** All scenario inputs reference immutable, versioned source records.
- **I212.** Factual baseline and hypothetical state are distinct typed objects.
- **I213.** Interventions are not confused with observations or passive conditioning.
- **I214.** Every output is tagged with scenario, model and solver versions.
- **I215.** Unknown or unidentified causal effects remain explicitly unknown.
- **I216.** Alternative branches never overwrite one another or canonical state.
- **I217.** Scope, time horizon and target population are explicit.
- **I218.** Failure and infeasibility are preserved as results, not hidden.
- **I219.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I220.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-23 — Agent and policy interaction
Represent adaptive agents and policy responses explicitly; do not assume other agents remain fixed when their behavior may react to intervention.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I221.** All scenario inputs reference immutable, versioned source records.
- **I222.** Factual baseline and hypothetical state are distinct typed objects.
- **I223.** Interventions are not confused with observations or passive conditioning.
- **I224.** Every output is tagged with scenario, model and solver versions.
- **I225.** Unknown or unidentified causal effects remain explicitly unknown.
- **I226.** Alternative branches never overwrite one another or canonical state.
- **I227.** Scope, time horizon and target population are explicit.
- **I228.** Failure and infeasibility are preserved as results, not hidden.
- **I229.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I230.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-24 — Model calibration and applicability
Check calibration domain, validation evidence, operating envelope, version and known failure modes before accepting scenario outputs.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I231.** All scenario inputs reference immutable, versioned source records.
- **I232.** Factual baseline and hypothetical state are distinct typed objects.
- **I233.** Interventions are not confused with observations or passive conditioning.
- **I234.** Every output is tagged with scenario, model and solver versions.
- **I235.** Unknown or unidentified causal effects remain explicitly unknown.
- **I236.** Alternative branches never overwrite one another or canonical state.
- **I237.** Scope, time horizon and target population are explicit.
- **I238.** Failure and infeasibility are preserved as results, not hidden.
- **I239.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I240.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-25 — Simulation verification
Verify code, equations, solver implementation, numerical convergence, conservation and invariants independently of real-world validation.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I241.** All scenario inputs reference immutable, versioned source records.
- **I242.** Factual baseline and hypothetical state are distinct typed objects.
- **I243.** Interventions are not confused with observations or passive conditioning.
- **I244.** Every output is tagged with scenario, model and solver versions.
- **I245.** Unknown or unidentified causal effects remain explicitly unknown.
- **I246.** Alternative branches never overwrite one another or canonical state.
- **I247.** Scope, time horizon and target population are explicit.
- **I248.** Failure and infeasibility are preserved as results, not hidden.
- **I249.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I250.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-26 — Simulation validation and credibility
Assess fit-for-purpose credibility using comparison data, validation scope, uncertainty, input pedigree, robustness and use consequences.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I251.** All scenario inputs reference immutable, versioned source records.
- **I252.** Factual baseline and hypothetical state are distinct typed objects.
- **I253.** Interventions are not confused with observations or passive conditioning.
- **I254.** Every output is tagged with scenario, model and solver versions.
- **I255.** Unknown or unidentified causal effects remain explicitly unknown.
- **I256.** Alternative branches never overwrite one another or canonical state.
- **I257.** Scope, time horizon and target population are explicit.
- **I258.** Failure and infeasibility are preserved as results, not hidden.
- **I259.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I260.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-27 — Discrepancy diagnosis
Classify differences between predicted and observed outcomes as data, parameter, structural, numerical, regime, scope or unknown discrepancies.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I261.** All scenario inputs reference immutable, versioned source records.
- **I262.** Factual baseline and hypothetical state are distinct typed objects.
- **I263.** Interventions are not confused with observations or passive conditioning.
- **I264.** Every output is tagged with scenario, model and solver versions.
- **I265.** Unknown or unidentified causal effects remain explicitly unknown.
- **I266.** Alternative branches never overwrite one another or canonical state.
- **I267.** Scope, time horizon and target population are explicit.
- **I268.** Failure and infeasibility are preserved as results, not hidden.
- **I269.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I270.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-28 — Scenario outcome classification
Label outcomes as simulated, analytically derived, estimated, observed, externally validated or unknown; never conflate these states.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I271.** All scenario inputs reference immutable, versioned source records.
- **I272.** Factual baseline and hypothetical state are distinct typed objects.
- **I273.** Interventions are not confused with observations or passive conditioning.
- **I274.** Every output is tagged with scenario, model and solver versions.
- **I275.** Unknown or unidentified causal effects remain explicitly unknown.
- **I276.** Alternative branches never overwrite one another or canonical state.
- **I277.** Scope, time horizon and target population are explicit.
- **I278.** Failure and infeasibility are preserved as results, not hidden.
- **I279.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I280.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-29 — Decision-relative value of information
Estimate whether additional data or simulation can change a decision, considering utility, loss, resource cost and uncertainty.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I281.** All scenario inputs reference immutable, versioned source records.
- **I282.** Factual baseline and hypothetical state are distinct typed objects.
- **I283.** Interventions are not confused with observations or passive conditioning.
- **I284.** Every output is tagged with scenario, model and solver versions.
- **I285.** Unknown or unidentified causal effects remain explicitly unknown.
- **I286.** Alternative branches never overwrite one another or canonical state.
- **I287.** Scope, time horizon and target population are explicit.
- **I288.** Failure and infeasibility are preserved as results, not hidden.
- **I289.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I290.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-30 — Scenario selection and abstention
Select, defer or abstain using explicit objective and constraints; preserve Pareto alternatives when no justified single winner exists.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I291.** All scenario inputs reference immutable, versioned source records.
- **I292.** Factual baseline and hypothetical state are distinct typed objects.
- **I293.** Interventions are not confused with observations or passive conditioning.
- **I294.** Every output is tagged with scenario, model and solver versions.
- **I295.** Unknown or unidentified causal effects remain explicitly unknown.
- **I296.** Alternative branches never overwrite one another or canonical state.
- **I297.** Scope, time horizon and target population are explicit.
- **I298.** Failure and infeasibility are preserved as results, not hidden.
- **I299.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I300.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-31 — Explanation and trace generation
Generate causal paths, assumptions, intervention diffs, model versions, uncertainty, failed constraints and reproducible execution traces.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I301.** All scenario inputs reference immutable, versioned source records.
- **I302.** Factual baseline and hypothetical state are distinct typed objects.
- **I303.** Interventions are not confused with observations or passive conditioning.
- **I304.** Every output is tagged with scenario, model and solver versions.
- **I305.** Unknown or unidentified causal effects remain explicitly unknown.
- **I306.** Alternative branches never overwrite one another or canonical state.
- **I307.** Scope, time horizon and target population are explicit.
- **I308.** Failure and infeasibility are preserved as results, not hidden.
- **I309.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I310.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-32 — Scenario replay and reproducibility
Replay from immutable inputs, model versions, solver configuration, environment manifest and random seeds; replay is read-only.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I311.** All scenario inputs reference immutable, versioned source records.
- **I312.** Factual baseline and hypothetical state are distinct typed objects.
- **I313.** Interventions are not confused with observations or passive conditioning.
- **I314.** Every output is tagged with scenario, model and solver versions.
- **I315.** Unknown or unidentified causal effects remain explicitly unknown.
- **I316.** Alternative branches never overwrite one another or canonical state.
- **I317.** Scope, time horizon and target population are explicit.
- **I318.** Failure and infeasibility are preserved as results, not hidden.
- **I319.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I320.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-33 — Cross-domain transfer guard
Require an explicit structural/causal mapping and target-domain validation before reusing a scenario model in another domain.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I321.** All scenario inputs reference immutable, versioned source records.
- **I322.** Factual baseline and hypothetical state are distinct typed objects.
- **I323.** Interventions are not confused with observations or passive conditioning.
- **I324.** Every output is tagged with scenario, model and solver versions.
- **I325.** Unknown or unidentified causal effects remain explicitly unknown.
- **I326.** Alternative branches never overwrite one another or canonical state.
- **I327.** Scope, time horizon and target population are explicit.
- **I328.** Failure and infeasibility are preserved as results, not hidden.
- **I329.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I330.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-34 — Human review and authorization boundary
Route high-impact, safety-critical or real-world intervention proposals to human review; simulation never grants execution permission.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I331.** All scenario inputs reference immutable, versioned source records.
- **I332.** Factual baseline and hypothetical state are distinct typed objects.
- **I333.** Interventions are not confused with observations or passive conditioning.
- **I334.** Every output is tagged with scenario, model and solver versions.
- **I335.** Unknown or unidentified causal effects remain explicitly unknown.
- **I336.** Alternative branches never overwrite one another or canonical state.
- **I337.** Scope, time horizon and target population are explicit.
- **I338.** Failure and infeasibility are preserved as results, not hidden.
- **I339.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I340.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-35 — Canonical-state isolation
Prevent hypothetical entities, events, parameter values and conclusions from entering canonical memory or world state without governed evidence review.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I341.** All scenario inputs reference immutable, versioned source records.
- **I342.** Factual baseline and hypothetical state are distinct typed objects.
- **I343.** Interventions are not confused with observations or passive conditioning.
- **I344.** Every output is tagged with scenario, model and solver versions.
- **I345.** Unknown or unidentified causal effects remain explicitly unknown.
- **I346.** Alternative branches never overwrite one another or canonical state.
- **I347.** Scope, time horizon and target population are explicit.
- **I348.** Failure and infeasibility are preserved as results, not hidden.
- **I349.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I350.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-36 — Scenario lifecycle and expiry
Manage draft, ready, running, completed, failed, archived, invalidated and superseded scenario states with explicit transitions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I351.** All scenario inputs reference immutable, versioned source records.
- **I352.** Factual baseline and hypothetical state are distinct typed objects.
- **I353.** Interventions are not confused with observations or passive conditioning.
- **I354.** Every output is tagged with scenario, model and solver versions.
- **I355.** Unknown or unidentified causal effects remain explicitly unknown.
- **I356.** Alternative branches never overwrite one another or canonical state.
- **I357.** Scope, time horizon and target population are explicit.
- **I358.** Failure and infeasibility are preserved as results, not hidden.
- **I359.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I360.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-37 — Resource scheduling and checkpointing
Apply CPU, memory, wall-time, storage and iteration budgets; checkpoint deterministic state and resume only against compatible versions.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I361.** All scenario inputs reference immutable, versioned source records.
- **I362.** Factual baseline and hypothetical state are distinct typed objects.
- **I363.** Interventions are not confused with observations or passive conditioning.
- **I364.** Every output is tagged with scenario, model and solver versions.
- **I365.** Unknown or unidentified causal effects remain explicitly unknown.
- **I366.** Alternative branches never overwrite one another or canonical state.
- **I367.** Scope, time horizon and target population are explicit.
- **I368.** Failure and infeasibility are preserved as results, not hidden.
- **I369.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I370.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-38 — Scenario package export
Export portable scenario definitions, baseline references, models, assumptions, traces, outputs, uncertainty and provenance manifests.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I371.** All scenario inputs reference immutable, versioned source records.
- **I372.** Factual baseline and hypothetical state are distinct typed objects.
- **I373.** Interventions are not confused with observations or passive conditioning.
- **I374.** Every output is tagged with scenario, model and solver versions.
- **I375.** Unknown or unidentified causal effects remain explicitly unknown.
- **I376.** Alternative branches never overwrite one another or canonical state.
- **I377.** Scope, time horizon and target population are explicit.
- **I378.** Failure and infeasibility are preserved as results, not hidden.
- **I379.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I380.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-39 — Regression and counterfactual memory
Store scenario structures and outcomes as retrievable cases; compare by causal structure and applicability, not superficial text similarity.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I381.** All scenario inputs reference immutable, versioned source records.
- **I382.** Factual baseline and hypothetical state are distinct typed objects.
- **I383.** Interventions are not confused with observations or passive conditioning.
- **I384.** Every output is tagged with scenario, model and solver versions.
- **I385.** Unknown or unidentified causal effects remain explicitly unknown.
- **I386.** Alternative branches never overwrite one another or canonical state.
- **I387.** Scope, time horizon and target population are explicit.
- **I388.** Failure and infeasibility are preserved as results, not hidden.
- **I389.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I390.** Replay is deterministic within declared numerical and stochastic tolerances.

### AL272-60-40 — Audit, monitoring and invalidation
Audit all inputs and outputs; invalidate derived results when baseline, model, assumptions, solver, data or policy dependencies change.

**Inputs:** typed what-if request; immutable baseline references; model and policy versions; declared scope; resource budget. **Outputs:** isolated scenario branch, outcome set, uncertainty profile, assumptions, provenance and execution trace. **Failure behavior:** typed rejection, infeasibility, incomplete or abstention; preserve all inputs and branch history.

**Invariants**
- **I391.** All scenario inputs reference immutable, versioned source records.
- **I392.** Factual baseline and hypothetical state are distinct typed objects.
- **I393.** Interventions are not confused with observations or passive conditioning.
- **I394.** Every output is tagged with scenario, model and solver versions.
- **I395.** Unknown or unidentified causal effects remain explicitly unknown.
- **I396.** Alternative branches never overwrite one another or canonical state.
- **I397.** Scope, time horizon and target population are explicit.
- **I398.** Failure and infeasibility are preserved as results, not hidden.
- **I399.** Resource exhaustion yields a partial/abstain status, never fabricated completion.
- **I400.** Replay is deterministic within declared numerical and stochastic tolerances.

## 15. Required implementation modules

1. Scenario request parser and typed query compiler.
2. Baseline snapshot resolver.
3. World-branch registry and copy-on-write state overlay.
4. Intervention schema and admissibility checker.
5. Model-binding and compatibility checker.
6. Causal intervention evaluator.
7. Discrete/continuous/hybrid simulation adapters.
8. Constraint propagation and infeasibility detector.
9. Bounded scenario generator and branch manager.
10. Uncertainty propagation and stochastic-run controller.
11. Sensitivity/robustness evaluator.
12. Baseline/scenario comparison engine.
13. Verification/validation/credibility record manager.
14. Scenario trace and reproducibility packager.
15. Human review and authorization boundary adapter.
16. Regression and invalidation monitor.

All modules remain NOT_IMPLEMENTED until source code, fixtures and tests exist.

## 16. Acceptance gates

- Every scenario is bound to an immutable factual baseline.
- Every intervention has explicit semantics and a target.
- Counterfactual identification assumptions are visible.
- SCM and potential-outcome frameworks are not silently conflated.
- Alternative branches are isolated and reproducible.
- Simulated outcomes cannot enter factual memory as observations.
- Uncertainty, solver error, verification and validation remain distinct.
- Scenario comparisons use aligned estimands and scopes.
- Branch pruning and ranking are explainable.
- Infeasible and incomplete scenarios remain visible.
- Human authorization is separate from simulation completion.
- No external action, actuation or deployment is performed.

## 17. Open implementation questions

1. Which canonical baseline snapshot contract in AL-113 should be used?
2. Which SQL representation should store branch overlays without copying complete world state?
3. Which deterministic CPU simulation kernel is the initial target?
4. Which model classes receive first adapters: finite-state, rule-based, discrete-event or ODE?
5. What is the canonical serialization for interventions and scenario packages?
6. How will numerical tolerances be declared across hardware and compiler versions?
7. How are counterfactual identification status and extrapolation encoded in AL-107?
8. Which scenario types require human review by policy?

## 18. References

- Gerstenberg, T. (2024). *Counterfactual simulation in causal cognition*. Trends in Cognitive Sciences, 28(10), 924–936. https://doi.org/10.1016/j.tics.2024.04.012
- De Lara, L. (2025). *A clarification on the links between potential outcomes and do-interventions*. Journal of Causal Inference, 13(1), 20240033. https://doi.org/10.1515/jci-2024-0033
- NASA. (2024). *NASA-STD-7009B Change 1: Standard for Models and Simulations*. https://standards.nasa.gov/standard/nasa/nasa-std-7009
- National Academies of Sciences, Engineering, and Medicine. (2024). *Foundational Research Gaps and Future Directions for Digital Twins*, Chapter 2. https://doi.org/10.17226/26894
- (2025). *Estimating and Evaluating Counterfactual Prediction Models*. Statistics in Medicine. https://doi.org/10.1002/sim.70287

Research sources inform design constraints; they do not prove this architecture is optimal or validated in IThink.
