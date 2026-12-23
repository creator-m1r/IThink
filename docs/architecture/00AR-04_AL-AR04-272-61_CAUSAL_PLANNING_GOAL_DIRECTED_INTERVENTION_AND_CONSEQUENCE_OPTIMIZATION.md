# AL-AR04-272-61 — Causal Planning, Goal-Directed Intervention and Consequence Optimization

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Depends on:** AL-272-38–49, AL-272-57–60  
**Architectural boundary:** plan synthesis and evaluation only; no autonomous execution, actuation or permission escalation.

## 1. Purpose

Define a deterministic, auditable planning capability that starts from a desired state and searches for action sequences or policies that could reach it. The system must reason backward from goals, forward through causal consequences, account for constraints and uncertainty, compare alternatives, and explain why a plan is feasible, infeasible, fragile, unverified or unsuitable.

The subsystem is not a generic task list generator. A plan is a formal, versioned object whose steps have preconditions, effects, causal dependencies, durations, resource demands, hazards, evidence requirements, expected observations and stop conditions.

## 2. Research basis

### 2.1 Model-based planning
Haslum, Lipovetzky, Magazzeni and Muise describe AI planning as model-based reasoning over an initial situation, available actions and a goal condition. Their PDDL treatment covers discrete, numeric, temporal and hybrid planning. IThink adopts explicit action/domain/problem semantics but does not require PDDL as its only internal representation. https://doi.org/10.1007/978-3-031-01584-7

### 2.2 Causal representations in planning and control
Osman's chapter on planning and control discusses causal relations as representations used to anticipate future events resulting from goal-directed actions. This supports coupling planning with causal models rather than relying solely on action sequence pattern matching. https://doi.org/10.1093/oxfordhb/9780199399550.013.19

### 2.3 Engineering trade studies
NASA's Systems Engineering Handbook describes generating alternatives, evaluating them against measures of effectiveness and lifecycle cost, documenting constraints, data sources, uncertainty ranges, sensitivity analyses and selection rules. IThink therefore retains trade-space evidence and selection rationale instead of emitting an unexplained single optimum. https://www.nasa.gov/reference/system-engineering-handbook-appendix/ and https://www.nasa.gov/reference/4-0-system-design-processes/

### 2.4 Requirements, verification and validation
NASA distinguishes verification against requirements from validation of intended purpose in the intended environment. A mathematically feasible plan or simulation is not proof that the real system will perform as intended. https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/

### 2.5 Technical planning and risk
NASA technical planning integrates scope, resources, interfaces, risk and verification planning; these are not optional afterthoughts. IThink treats them as inputs to plan construction and lifecycle governance. https://www.nasa.gov/reference/6-1-technical-planning/

Research informs design constraints; it does not establish that the proposed IThink architecture is validated or optimal.

## 3. Ownership and integration

- **AL-272-38:** causal graph and intervention semantics.
- **AL-272-39:** real-world experiment design and approval.
- **AL-272-35:** metareasoning and resource allocation.
- **AL-272-44–48:** scientific models, simulation, dynamics and control.
- **AL-272-49:** information gain and value of information.
- **AL-272-50:** memory, event history and provenance.
- **AL-272-57–58:** workspace and cross-competency communication.
- **AL-272-59:** contradiction and evidence arbitration.
- **AL-272-60:** counterfactual branches and alternative-world simulation.
- **AL-073:** competency/action ownership registry.
- **AL-089:** safety and authorization.
- **AL-107:** uncertainty.
- **AL-113:** canonical world model.
- **AL-131:** hypothesis lifecycle.
- **AL-028:** runtime orchestration.

AL-272-61 owns goal-to-action plan synthesis, plan graph semantics, feasibility/constraint evaluation, candidate comparison and plan lifecycle. It does not duplicate canonical action ownership, causal model storage, simulation runtime, evidence registry or authorization policy.

## 4. Core semantic distinctions

1. **Goal:** desired condition with explicit scope, metric, tolerance and acceptance authority.
2. **Requirement:** binding condition that a solution must satisfy; may be hard or governed as conditional.
3. **Action schema:** reusable description of a possible state transition; not an execution permission.
4. **Action instance:** a parameterized step in one plan branch.
5. **Intervention:** model-level change whose effects are evaluated using AL-272-60; it may be hypothetical.
6. **Plan:** ordered or partially ordered graph of action instances and conditions.
7. **Policy/contingent plan:** mapping from observed conditions to actions or branches.
8. **Feasibility:** existence of a model-consistent plan under stated assumptions and constraints.
9. **Robustness:** persistence of acceptable plan properties across a declared uncertainty set.
10. **Optimality:** best according to a declared objective, constraints, model and search domain; never an absolute property without scope.
11. **Verification:** conformance to formal plan/action contracts and computational model.
12. **Validation:** evidence that the solution serves its intended real-world purpose in its intended environment.
13. **Approval:** explicit human authorization for a scoped next step; never implied by feasibility or recommendation.
14. **Execution:** a separate external process governed by AL-089 and the owning system.

## 5. Formal planning problem

Represent a planning problem as:

`P = (S_0, G, A, T, C, R, U, M, H, Pi)`

Where:
- `S_0`: immutable baseline state reference from AL-272-60;
- `G`: goal predicates, metrics, thresholds and acceptance rules;
- `A`: governed action schemas and parameter domains;
- `T`: causal/state-transition model binding;
- `C`: hard and soft constraints;
- `R`: resource capacities, budgets and costs;
- `U`: uncertainty model and declared uncertainty set;
- `M`: objective vector and stakeholder preference policy;
- `H`: temporal horizon and scheduling constraints;
- `Π`: governance, safety and approval policy.

A candidate plan `p` is a graph `(V_p, E_p)`, where nodes are action instances, observations, conditions, milestones or terminal states; edges encode causal, precedence, data, resource, temporal or conditional dependencies.

The planner returns a set of candidates with status, assumptions, proofs/traces, constraints, risks and provenance. It may return no plan, an incomplete plan, an unknown result or multiple Pareto alternatives.

## 6. Goal contract

Each goal must declare:
- goal_id and version;
- target entities/system and population;
- desired state predicates;
- quantitative metrics, units, tolerances and measurement methods;
- time horizon, deadlines and temporal pattern;
- hard requirements and soft preferences;
- stakeholder source and acceptance authority;
- prohibited states and safety limits;
- evidence required to declare achievement;
- uncertainty tolerance and review conditions.

Goal decomposition must preserve traceability. A subgoal cannot silently replace or weaken its parent. Inconsistent goals route to AL-272-59. Ambiguous or unmeasurable goals trigger clarification or explicit provisional semantics.

## 7. Action schema contract

Each action schema must include:
- action_schema_id, owner competency and version;
- action name and semantic description;
- typed parameters and admissible ranges;
- preconditions, including three-valued or richer truth status;
- positive and negative effects;
- causal mechanisms and affected model variables;
- duration, timing windows and resource profile;
- side effects, hazards, failure modes and detectability;
- reversibility, compensation and recovery semantics;
- required tools/capabilities and competence evidence;
- expected observations and postconditions;
- verification methods and required evidence;
- whether the action is purely informational, simulated, physical, digital or administrative;
- authorization class and human approval requirement.

An action schema is descriptive knowledge. It does not provide an executable endpoint or grant permissions.

## 8. Backward and forward reasoning

### 8.1 Backward goal regression
For each unsatisfied goal predicate:
1. Find action effects that can establish the predicate.
2. Check that the action does not delete a required predicate or violate a hard constraint.
3. Replace achieved goal conditions with the action's preconditions.
4. Add causal and temporal dependencies.
5. Retain all admissible predecessor states.
6. Stop expansion at a verified baseline condition, bounded depth, resource limit or unresolved condition.
7. Record why every candidate predecessor was accepted or rejected.

### 8.2 Forward consequence propagation
For every candidate action prefix:
1. Apply its intervention semantics to an isolated AL-272-60 world branch.
2. Propagate direct and mediated effects through the bound causal/dynamic model.
3. Evaluate side effects, resource consumption and constraints.
4. Propagate uncertainty and model limitations.
5. Record predicted observations and branch-local derived state.
6. Compare against goal predicates and stop conditions.

Backward regression proposes how a goal might be achieved; forward simulation checks what those actions imply. Neither alone is sufficient.

## 9. Planning strategies

Support as separate, explicit strategies:
- deterministic state-space search;
- regression planning;
- forward progression;
- partial-order planning;
- hierarchical task-network decomposition;
- numeric planning;
- temporal planning;
- contingent/conditional planning;
- resource-constrained scheduling;
- receding-horizon planning with observation checkpoints;
- multiobjective trade-space exploration;
- robust planning over uncertainty sets.

Planner strategy and completeness guarantees must be recorded. A bounded search result must not be presented as globally optimal if search was truncated or pruning was heuristic.

## 10. Causal and temporal semantics

- Use AL-272-38 causal models and AL-272-60 intervention/simulation contracts.
- Distinguish an action's direct effect from mediated and delayed effects.
- State which mechanisms are assumed invariant and which may respond.
- Represent feedback loops, concurrent actions, exogenous events and adaptive agents.
- Include action duration, resource occupation, precedence and time windows.
- Treat observations and information gathering as actions with their own costs and delays.
- If causal effect is unidentified or extrapolated beyond model support, mark plan consequences MODEL_CONDITIONAL or NOT_IDENTIFIED.
- Do not use correlation-only relations as guaranteed action effects.

## 11. Constraints, hazards and resources

### Hard constraints
Physical feasibility, legal/policy limits, safety constraints, interface compatibility, temporal limits, capacity, dimensional consistency, budget ceilings and prohibited states.

### Soft objectives
Cost, throughput, energy, maintainability, reliability, schedule, ergonomics, material use, quality, environmental impact and other stakeholder priorities.

Hard constraints are checked before ranking. No scalar objective may trade away a hard safety requirement. Domain-specific hazard analysis and risk acceptance rules must be explicit; a generic score is not a substitute.

Resources include consumables, reusable capacity, time, labor, machine occupancy, energy, compute, storage, financial budget and external dependencies. Resource reservation in a plan is hypothetical unless separately authorized.

## 12. Uncertainty, contingencies and robustness

Maintain separate profiles for:
- baseline state uncertainty;
- action-effect uncertainty;
- parameter and model-form uncertainty;
- exogenous disturbances;
- duration and resource variability;
- observation/measurement uncertainty;
- causal identification uncertainty;
- domain transfer and extrapolation.

Generate contingencies only for observable or otherwise operationally detectable conditions. Each contingency has trigger, evidence source, threshold, response branch, safe fallback and termination rule. A branch triggered by an unobservable hidden state is not operationally usable unless an observation action is added.

Robustness analysis tests declared perturbations, model variants and adverse scenarios. It reports failure regions and critical assumptions; it does not guarantee safety outside the tested uncertainty set.

## 13. Multiobjective optimization and selection

- Preserve hard constraints separately from preferences.
- Represent objectives as a vector with units, direction, scope and source.
- Use Pareto dominance where applicable; retain non-dominated alternatives.
- If scalarization is used, record weights, stakeholder authority, normalization and sensitivity.
- Show ranking reversals under plausible preference or model changes.
- Include lifecycle cost and risk where the domain requires them.
- Explain branch pruning and search limits.
- If preferences conflict or are absent, do not manufacture a unique winner.
- "Best plan" means best under the explicit model, domain, constraints, objective and search guarantee only.

## 14. Plan monitoring and replanning

At each checkpoint compare observed state with expected state:
- precondition drift;
- action completion or failure;
- outcome deviation;
- changed resource availability;
- model regime change;
- new evidence or contradictions;
- safety threshold crossing.

When divergence occurs, freeze the original plan record, mark affected future steps stale, reconstruct current state from observations, and create a new plan version. Do not rewrite history to make the old plan appear successful.

## 15. Plan lifecycle

Suggested states:
- DRAFT
- MODEL_BOUND
- ANALYZED
- SIMULATED
- VERIFIED_IN_MODEL
- VALIDATION_PENDING
- VALIDATED_FOR_DECLARED_SCOPE
- HUMAN_REVIEW_REQUIRED
- APPROVED_FOR_SCOPED_HANDOFF
- EXPIRED
- INVALIDATED
- FAILED
- ARCHIVED

State transitions require explicit gates. "APPROVED_FOR_SCOPED_HANDOFF" does not authorize an external action unless the separate execution authority explicitly accepts the handoff.

## 16. Data contracts

### GoalRecord
goal_id; version; target_scope; predicates[]; metrics[]; hard_requirements[]; soft_objectives[]; horizon; acceptance_authority; evidence_requirements[]; provenance_ref; status.

### ActionSchema
action_schema_id; owner_competency; version; parameters[]; preconditions[]; effects[]; causal_model_refs[]; duration_model; resource_profile; hazards[]; reversibility; failure_modes[]; postconditions[]; verification_contract; authorization_class.

### PlanRecord
plan_id; version; goal_ref; baseline_snapshot_ref; model_bindings[]; strategy; action_instances[]; dependency_graph_ref; constraints[]; objective_vector[]; uncertainty_profile_ref; candidate_branch_refs[]; search_budget; completeness_claim; status; provenance_ref.

### PlanStep
step_id; action_schema_ref; parameter_bindings; preconditions; expected_effects; causal_trace_ref; start_window; duration; resource_demand; predecessor_steps[]; branch_conditions[]; observation_checkpoints[]; stop_conditions[]; risk_ref; authorization_requirement.

### PlanEvaluation
plan_ref; feasibility_status; goal_satisfaction; hard_constraint_results[]; risk_profile; uncertainty_profile; robustness_profile; objective_values[]; Pareto_status; verification_evidence[]; validation_status; unresolved_assumptions[]; limitations[].

### PlanApproval
approval_id; exact_plan_hash; baseline_hash; action_schema_hashes[]; model_hashes[]; scope; authority; policy_version; valid_from; expiry; revocation_conditions; signature/evidence_ref.

## 17. Offline-first implementation

Initial runtime should be CPU-friendly and local:
- SQL registries for goals, action schemas, plan records, plan steps, constraints, evaluations, approvals and audit events;
- immutable content-addressed model/evidence references;
- deterministic in-process search and constraint checking;
- bounded branch expansion and incremental evaluation;
- reuse AL-272-60 simulation adapters rather than duplicating simulation engines;
- use AL-272-58 contracts for competency requests;
- keep large models and evidence outside working memory and load only required slices.

No cloud planner, GPU, external broker or autonomous execution service is required for the first prototype.

## 18. Procedures and invariants

40 procedures and 400 explicit invariants:

### AL272-61-01 — Goal contract extraction
Parse the requested target state into typed predicates, measurable outcomes, scope, horizon, tolerances, stakeholders and acceptance authority.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I001.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I002.** A goal is never silently weakened to make a plan appear feasible.
- **I003.** Unknown acceptance criteria remain unknown and are surfaced.
- **I004.** Every subgoal links to its parent goal and decomposition version.
- **I005.** Goal scope includes entity, population, environment and time horizon.
- **I006.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I007.** Hard constraints are never treated as soft preferences.
- **I008.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I009.** A goal is not considered achieved by a simulated result alone.
- **I010.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-02 — Goal decomposition
Decompose a goal into hierarchical subgoals while preserving parent-child traceability, dependencies, alternatives and unresolved requirements.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I011.** Every action is sourced from a governed action schema and owner.
- **I012.** Action preconditions and effects are explicit and typed.
- **I013.** An action description does not grant execution capability.
- **I014.** Action duration and resource use are declared or marked unknown.
- **I015.** Reversibility and compensating actions are explicitly characterized.
- **I016.** Side effects are represented, not omitted from the action model.
- **I017.** Action semantics are versioned and immutable after plan binding.
- **I018.** Unsupported actions are rejected or retained as unverified proposals.
- **I019.** Action authorization is separate from action modeling.
- **I020.** Action output state is linked to causal and provenance records.

### AL272-61-03 — Goal feasibility precheck
Check whether the requested state is reachable under declared actions, constraints, model scope, resources and horizon; return UNKNOWN where reachability is unproven.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I021.** Every plan branch binds to one immutable baseline version.
- **I022.** Plan state is a hypothetical overlay until separately authorized.
- **I023.** Backward regression and forward propagation use the same declared action semantics.
- **I024.** Causal dependencies preserve direction, timing and scope.
- **I025.** Partial-order plans state all required ordering constraints.
- **I026.** Concurrent actions require explicit concurrency compatibility.
- **I027.** Temporal constraints are checked over complete action intervals.
- **I028.** Resource consumption is cumulative and dimensionally consistent.
- **I029.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I030.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-04 — Baseline and world binding
Bind the planning request to an immutable AL-272-60 baseline and exact world/model versions; reject stale or ambiguous baselines.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I031.** Hard constraints are checked before soft objective ranking.
- **I032.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I033.** Uncertainty is propagated and not collapsed without declared policy.
- **I034.** A robust plan must state the uncertainty set and robustness criterion.
- **I035.** Sensitivity results identify assumptions that can reverse plan choice.
- **I036.** Pareto-incomparable alternatives remain available to the decision maker.
- **I037.** Objective weights and stakeholder preferences have provenance.
- **I038.** No objective can override a safety invariant without governed policy change.
- **I039.** Information-gathering actions are distinguished from interventions.
- **I040.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-05 — Action ontology resolution
Resolve candidate actions from governed competency-owned action schemas; never invent executable capabilities from descriptive text.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I041.** Verification concerns conformance to the planning model and action contracts.
- **I042.** Validation concerns intended real-world use and evidence scope.
- **I043.** Model simulation success is not real-world validation.
- **I044.** Every predicted effect records model and assumption lineage.
- **I045.** Actual observations remain separate from predictions.
- **I046.** Replanning preserves the original plan and deviation history.
- **I047.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I048.** Approval binds to exact plan, baseline, action and policy hashes.
- **I049.** Approval expires when a bound dependency changes.
- **I050.** No plan generation or selection directly actuates external systems.

### AL272-61-06 — Action contract compilation
Compile each action into preconditions, effects, duration, resource use, causal mechanisms, reversibility, risks, evidence and postconditions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I051.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I052.** A goal is never silently weakened to make a plan appear feasible.
- **I053.** Unknown acceptance criteria remain unknown and are surfaced.
- **I054.** Every subgoal links to its parent goal and decomposition version.
- **I055.** Goal scope includes entity, population, environment and time horizon.
- **I056.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I057.** Hard constraints are never treated as soft preferences.
- **I058.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I059.** A goal is not considered achieved by a simulated result alone.
- **I060.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-07 — Action applicability checking
Check preconditions against current branch state and distinguish false, unknown, contradicted and not-applicable conditions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I061.** Every action is sourced from a governed action schema and owner.
- **I062.** Action preconditions and effects are explicit and typed.
- **I063.** An action description does not grant execution capability.
- **I064.** Action duration and resource use are declared or marked unknown.
- **I065.** Reversibility and compensating actions are explicitly characterized.
- **I066.** Side effects are represented, not omitted from the action model.
- **I067.** Action semantics are versioned and immutable after plan binding.
- **I068.** Unsupported actions are rejected or retained as unverified proposals.
- **I069.** Action authorization is separate from action modeling.
- **I070.** Action output state is linked to causal and provenance records.

### AL272-61-08 — Causal dependency graph construction
Construct a directed graph of goal variables, action effects, mediators, constraints and side effects with provenance and temporal scope.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I071.** Every plan branch binds to one immutable baseline version.
- **I072.** Plan state is a hypothetical overlay until separately authorized.
- **I073.** Backward regression and forward propagation use the same declared action semantics.
- **I074.** Causal dependencies preserve direction, timing and scope.
- **I075.** Partial-order plans state all required ordering constraints.
- **I076.** Concurrent actions require explicit concurrency compatibility.
- **I077.** Temporal constraints are checked over complete action intervals.
- **I078.** Resource consumption is cumulative and dimensionally consistent.
- **I079.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I080.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-09 — Backward regression planning
Regress goal predicates through candidate action effects to derive predecessor conditions; retain all valid regression branches.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I081.** Hard constraints are checked before soft objective ranking.
- **I082.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I083.** Uncertainty is propagated and not collapsed without declared policy.
- **I084.** A robust plan must state the uncertainty set and robustness criterion.
- **I085.** Sensitivity results identify assumptions that can reverse plan choice.
- **I086.** Pareto-incomparable alternatives remain available to the decision maker.
- **I087.** Objective weights and stakeholder preferences have provenance.
- **I088.** No objective can override a safety invariant without governed policy change.
- **I089.** Information-gathering actions are distinguished from interventions.
- **I090.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-10 — Forward causal consequence planning
Propagate action effects from the baseline using AL-272-60 models and record expected, uncertain and adverse consequences.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I091.** Verification concerns conformance to the planning model and action contracts.
- **I092.** Validation concerns intended real-world use and evidence scope.
- **I093.** Model simulation success is not real-world validation.
- **I094.** Every predicted effect records model and assumption lineage.
- **I095.** Actual observations remain separate from predictions.
- **I096.** Replanning preserves the original plan and deviation history.
- **I097.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I098.** Approval binds to exact plan, baseline, action and policy hashes.
- **I099.** Approval expires when a bound dependency changes.
- **I100.** No plan generation or selection directly actuates external systems.

### AL272-61-11 — Partial-order planning
Represent only necessary ordering constraints; permit independent actions to remain unordered and preserve concurrency assumptions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I101.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I102.** A goal is never silently weakened to make a plan appear feasible.
- **I103.** Unknown acceptance criteria remain unknown and are surfaced.
- **I104.** Every subgoal links to its parent goal and decomposition version.
- **I105.** Goal scope includes entity, population, environment and time horizon.
- **I106.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I107.** Hard constraints are never treated as soft preferences.
- **I108.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I109.** A goal is not considered achieved by a simulated result alone.
- **I110.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-12 — Temporal planning
Schedule action start, duration, deadlines, windows, precedence, concurrency and resource contention without violating temporal constraints.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I111.** Every action is sourced from a governed action schema and owner.
- **I112.** Action preconditions and effects are explicit and typed.
- **I113.** An action description does not grant execution capability.
- **I114.** Action duration and resource use are declared or marked unknown.
- **I115.** Reversibility and compensating actions are explicitly characterized.
- **I116.** Side effects are represented, not omitted from the action model.
- **I117.** Action semantics are versioned and immutable after plan binding.
- **I118.** Unsupported actions are rejected or retained as unverified proposals.
- **I119.** Action authorization is separate from action modeling.
- **I120.** Action output state is linked to causal and provenance records.

### AL272-61-13 — Numeric and resource planning
Track numeric state variables, consumables, capacity, budget, energy, memory, CPU, labor and other typed resource constraints.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I121.** Every plan branch binds to one immutable baseline version.
- **I122.** Plan state is a hypothetical overlay until separately authorized.
- **I123.** Backward regression and forward propagation use the same declared action semantics.
- **I124.** Causal dependencies preserve direction, timing and scope.
- **I125.** Partial-order plans state all required ordering constraints.
- **I126.** Concurrent actions require explicit concurrency compatibility.
- **I127.** Temporal constraints are checked over complete action intervals.
- **I128.** Resource consumption is cumulative and dimensionally consistent.
- **I129.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I130.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-14 — Hierarchical task decomposition
Expand abstract tasks into governed subtasks using competency contracts; verify that decomposition preserves the original goal.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I131.** Hard constraints are checked before soft objective ranking.
- **I132.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I133.** Uncertainty is propagated and not collapsed without declared policy.
- **I134.** A robust plan must state the uncertainty set and robustness criterion.
- **I135.** Sensitivity results identify assumptions that can reverse plan choice.
- **I136.** Pareto-incomparable alternatives remain available to the decision maker.
- **I137.** Objective weights and stakeholder preferences have provenance.
- **I138.** No objective can override a safety invariant without governed policy change.
- **I139.** Information-gathering actions are distinguished from interventions.
- **I140.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-15 — Action composition and interface checking
Check output-input compatibility, units, coordinate frames, state assumptions and ownership across composed actions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I141.** Verification concerns conformance to the planning model and action contracts.
- **I142.** Validation concerns intended real-world use and evidence scope.
- **I143.** Model simulation success is not real-world validation.
- **I144.** Every predicted effect records model and assumption lineage.
- **I145.** Actual observations remain separate from predictions.
- **I146.** Replanning preserves the original plan and deviation history.
- **I147.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I148.** Approval binds to exact plan, baseline, action and policy hashes.
- **I149.** Approval expires when a bound dependency changes.
- **I150.** No plan generation or selection directly actuates external systems.

### AL272-61-16 — Constraint propagation
Propagate hard constraints through action sequences and model effects; isolate infeasible branches with minimal conflict explanations.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I151.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I152.** A goal is never silently weakened to make a plan appear feasible.
- **I153.** Unknown acceptance criteria remain unknown and are surfaced.
- **I154.** Every subgoal links to its parent goal and decomposition version.
- **I155.** Goal scope includes entity, population, environment and time horizon.
- **I156.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I157.** Hard constraints are never treated as soft preferences.
- **I158.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I159.** A goal is not considered achieved by a simulated result alone.
- **I160.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-17 — Hazard and risk analysis
Identify hazards, causal pathways, severity, exposure, detectability, mitigations and residual risk using domain-specific policy.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I161.** Every action is sourced from a governed action schema and owner.
- **I162.** Action preconditions and effects are explicit and typed.
- **I163.** An action description does not grant execution capability.
- **I164.** Action duration and resource use are declared or marked unknown.
- **I165.** Reversibility and compensating actions are explicitly characterized.
- **I166.** Side effects are represented, not omitted from the action model.
- **I167.** Action semantics are versioned and immutable after plan binding.
- **I168.** Unsupported actions are rejected or retained as unverified proposals.
- **I169.** Action authorization is separate from action modeling.
- **I170.** Action output state is linked to causal and provenance records.

### AL272-61-18 — Uncertainty-aware plan propagation
Propagate state, action, parameter, model, timing and outcome uncertainty through each plan prefix.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I171.** Every plan branch binds to one immutable baseline version.
- **I172.** Plan state is a hypothetical overlay until separately authorized.
- **I173.** Backward regression and forward propagation use the same declared action semantics.
- **I174.** Causal dependencies preserve direction, timing and scope.
- **I175.** Partial-order plans state all required ordering constraints.
- **I176.** Concurrent actions require explicit concurrency compatibility.
- **I177.** Temporal constraints are checked over complete action intervals.
- **I178.** Resource consumption is cumulative and dimensionally consistent.
- **I179.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I180.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-19 — Contingency and conditional planning
Create explicit branches for observable conditions, trigger thresholds, recovery actions and safe stopping states.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I181.** Hard constraints are checked before soft objective ranking.
- **I182.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I183.** Uncertainty is propagated and not collapsed without declared policy.
- **I184.** A robust plan must state the uncertainty set and robustness criterion.
- **I185.** Sensitivity results identify assumptions that can reverse plan choice.
- **I186.** Pareto-incomparable alternatives remain available to the decision maker.
- **I187.** Objective weights and stakeholder preferences have provenance.
- **I188.** No objective can override a safety invariant without governed policy change.
- **I189.** Information-gathering actions are distinguished from interventions.
- **I190.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-20 — Observation and information action planning
Plan measurements, inspections or queries that reduce decision-relevant uncertainty; distinguish information-gathering actions from world-changing actions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I191.** Verification concerns conformance to the planning model and action contracts.
- **I192.** Validation concerns intended real-world use and evidence scope.
- **I193.** Model simulation success is not real-world validation.
- **I194.** Every predicted effect records model and assumption lineage.
- **I195.** Actual observations remain separate from predictions.
- **I196.** Replanning preserves the original plan and deviation history.
- **I197.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I198.** Approval binds to exact plan, baseline, action and policy hashes.
- **I199.** Approval expires when a bound dependency changes.
- **I200.** No plan generation or selection directly actuates external systems.

### AL272-61-21 — Plan search and branch budgeting
Search bounded plan alternatives with deterministic ordering, resource limits, duplicate detection and traceable pruning.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I201.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I202.** A goal is never silently weakened to make a plan appear feasible.
- **I203.** Unknown acceptance criteria remain unknown and are surfaced.
- **I204.** Every subgoal links to its parent goal and decomposition version.
- **I205.** Goal scope includes entity, population, environment and time horizon.
- **I206.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I207.** Hard constraints are never treated as soft preferences.
- **I208.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I209.** A goal is not considered achieved by a simulated result alone.
- **I210.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-22 — Objective and preference modeling
Represent stakeholder objectives, hard requirements, soft goals, priorities and preference provenance without conflating them.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I211.** Every action is sourced from a governed action schema and owner.
- **I212.** Action preconditions and effects are explicit and typed.
- **I213.** An action description does not grant execution capability.
- **I214.** Action duration and resource use are declared or marked unknown.
- **I215.** Reversibility and compensating actions are explicitly characterized.
- **I216.** Side effects are represented, not omitted from the action model.
- **I217.** Action semantics are versioned and immutable after plan binding.
- **I218.** Unsupported actions are rejected or retained as unverified proposals.
- **I219.** Action authorization is separate from action modeling.
- **I220.** Action output state is linked to causal and provenance records.

### AL272-61-23 — Multiobjective trade-space analysis
Compare feasible plans across performance, cost, schedule, energy, risk, maintainability and other declared objectives; preserve Pareto alternatives.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I221.** Every plan branch binds to one immutable baseline version.
- **I222.** Plan state is a hypothetical overlay until separately authorized.
- **I223.** Backward regression and forward propagation use the same declared action semantics.
- **I224.** Causal dependencies preserve direction, timing and scope.
- **I225.** Partial-order plans state all required ordering constraints.
- **I226.** Concurrent actions require explicit concurrency compatibility.
- **I227.** Temporal constraints are checked over complete action intervals.
- **I228.** Resource consumption is cumulative and dimensionally consistent.
- **I229.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I230.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-24 — Robust plan evaluation
Evaluate plan feasibility and quality across uncertainty sets, model variants, perturbations and adverse but plausible conditions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I231.** Hard constraints are checked before soft objective ranking.
- **I232.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I233.** Uncertainty is propagated and not collapsed without declared policy.
- **I234.** A robust plan must state the uncertainty set and robustness criterion.
- **I235.** Sensitivity results identify assumptions that can reverse plan choice.
- **I236.** Pareto-incomparable alternatives remain available to the decision maker.
- **I237.** Objective weights and stakeholder preferences have provenance.
- **I238.** No objective can override a safety invariant without governed policy change.
- **I239.** Information-gathering actions are distinguished from interventions.
- **I240.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-25 — Sensitivity and critical assumption analysis
Identify assumptions and parameters that change feasibility, ranking or safety margins; prioritize verification of decision-critical assumptions.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I241.** Verification concerns conformance to the planning model and action contracts.
- **I242.** Validation concerns intended real-world use and evidence scope.
- **I243.** Model simulation success is not real-world validation.
- **I244.** Every predicted effect records model and assumption lineage.
- **I245.** Actual observations remain separate from predictions.
- **I246.** Replanning preserves the original plan and deviation history.
- **I247.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I248.** Approval binds to exact plan, baseline, action and policy hashes.
- **I249.** Approval expires when a bound dependency changes.
- **I250.** No plan generation or selection directly actuates external systems.

### AL272-61-26 — Plan verification
Check action contracts, preconditions, effects, causal consistency, temporal/resource constraints and goal satisfaction in the planning model.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I251.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I252.** A goal is never silently weakened to make a plan appear feasible.
- **I253.** Unknown acceptance criteria remain unknown and are surfaced.
- **I254.** Every subgoal links to its parent goal and decomposition version.
- **I255.** Goal scope includes entity, population, environment and time horizon.
- **I256.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I257.** Hard constraints are never treated as soft preferences.
- **I258.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I259.** A goal is not considered achieved by a simulated result alone.
- **I260.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-27 — Plan validation and evidence sufficiency
Assess whether models and evidence support the intended real-world use; distinguish model-level success from validated engineering feasibility.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I261.** Every action is sourced from a governed action schema and owner.
- **I262.** Action preconditions and effects are explicit and typed.
- **I263.** An action description does not grant execution capability.
- **I264.** Action duration and resource use are declared or marked unknown.
- **I265.** Reversibility and compensating actions are explicitly characterized.
- **I266.** Side effects are represented, not omitted from the action model.
- **I267.** Action semantics are versioned and immutable after plan binding.
- **I268.** Unsupported actions are rejected or retained as unverified proposals.
- **I269.** Action authorization is separate from action modeling.
- **I270.** Action output state is linked to causal and provenance records.

### AL272-61-28 — Plan explanation and proof trace
Produce human-readable causal, temporal, resource and constraint traces from goal predicates to action choices and predicted outcomes.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I271.** Every plan branch binds to one immutable baseline version.
- **I272.** Plan state is a hypothetical overlay until separately authorized.
- **I273.** Backward regression and forward propagation use the same declared action semantics.
- **I274.** Causal dependencies preserve direction, timing and scope.
- **I275.** Partial-order plans state all required ordering constraints.
- **I276.** Concurrent actions require explicit concurrency compatibility.
- **I277.** Temporal constraints are checked over complete action intervals.
- **I278.** Resource consumption is cumulative and dimensionally consistent.
- **I279.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I280.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-29 — Plan comparison and selection
Compare candidates under declared selection policy; select only when dominance or authorized preferences justify it, otherwise present alternatives.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I281.** Hard constraints are checked before soft objective ranking.
- **I282.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I283.** Uncertainty is propagated and not collapsed without declared policy.
- **I284.** A robust plan must state the uncertainty set and robustness criterion.
- **I285.** Sensitivity results identify assumptions that can reverse plan choice.
- **I286.** Pareto-incomparable alternatives remain available to the decision maker.
- **I287.** Objective weights and stakeholder preferences have provenance.
- **I288.** No objective can override a safety invariant without governed policy change.
- **I289.** Information-gathering actions are distinguished from interventions.
- **I290.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-30 — Plan monitoring and replanning
Compare observed state against expected checkpoints, detect divergence and trigger scoped replanning without erasing prior plan history.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I291.** Verification concerns conformance to the planning model and action contracts.
- **I292.** Validation concerns intended real-world use and evidence scope.
- **I293.** Model simulation success is not real-world validation.
- **I294.** Every predicted effect records model and assumption lineage.
- **I295.** Actual observations remain separate from predictions.
- **I296.** Replanning preserves the original plan and deviation history.
- **I297.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I298.** Approval binds to exact plan, baseline, action and policy hashes.
- **I299.** Approval expires when a bound dependency changes.
- **I300.** No plan generation or selection directly actuates external systems.

### AL272-61-31 — Plan repair and recovery
Find minimal safe modifications after action failure, changed conditions or violated assumptions; preserve failed path and recovery rationale.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I301.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I302.** A goal is never silently weakened to make a plan appear feasible.
- **I303.** Unknown acceptance criteria remain unknown and are surfaced.
- **I304.** Every subgoal links to its parent goal and decomposition version.
- **I305.** Goal scope includes entity, population, environment and time horizon.
- **I306.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I307.** Hard constraints are never treated as soft preferences.
- **I308.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I309.** A goal is not considered achieved by a simulated result alone.
- **I310.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-32 — Plan lifecycle and versioning
Manage draft, analyzed, simulated, verified, validated-for-scope, reviewed, approved, expired, invalidated and archived states.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I311.** Every action is sourced from a governed action schema and owner.
- **I312.** Action preconditions and effects are explicit and typed.
- **I313.** An action description does not grant execution capability.
- **I314.** Action duration and resource use are declared or marked unknown.
- **I315.** Reversibility and compensating actions are explicitly characterized.
- **I316.** Side effects are represented, not omitted from the action model.
- **I317.** Action semantics are versioned and immutable after plan binding.
- **I318.** Unsupported actions are rejected or retained as unverified proposals.
- **I319.** Action authorization is separate from action modeling.
- **I320.** Action output state is linked to causal and provenance records.

### AL272-61-33 — Human review and authorization boundary
Require explicit approval for consequential real-world plans, bound to exact hashes, scope, environment, validity period and authority.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I321.** Every plan branch binds to one immutable baseline version.
- **I322.** Plan state is a hypothetical overlay until separately authorized.
- **I323.** Backward regression and forward propagation use the same declared action semantics.
- **I324.** Causal dependencies preserve direction, timing and scope.
- **I325.** Partial-order plans state all required ordering constraints.
- **I326.** Concurrent actions require explicit concurrency compatibility.
- **I327.** Temporal constraints are checked over complete action intervals.
- **I328.** Resource consumption is cumulative and dimensionally consistent.
- **I329.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I330.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-34 — Execution handoff contract
Export a non-executable or explicitly gated handoff package with action sequence, preconditions, stop conditions, checks and required approvals.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I331.** Hard constraints are checked before soft objective ranking.
- **I332.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I333.** Uncertainty is propagated and not collapsed without declared policy.
- **I334.** A robust plan must state the uncertainty set and robustness criterion.
- **I335.** Sensitivity results identify assumptions that can reverse plan choice.
- **I336.** Pareto-incomparable alternatives remain available to the decision maker.
- **I337.** Objective weights and stakeholder preferences have provenance.
- **I338.** No objective can override a safety invariant without governed policy change.
- **I339.** Information-gathering actions are distinguished from interventions.
- **I340.** A plan may abstain when evidence or model credibility is insufficient.

### AL272-61-35 — Outcome observation and causal attribution
Compare actual observations with predicted plan effects while preserving confounders, attribution uncertainty and source provenance.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I341.** Verification concerns conformance to the planning model and action contracts.
- **I342.** Validation concerns intended real-world use and evidence scope.
- **I343.** Model simulation success is not real-world validation.
- **I344.** Every predicted effect records model and assumption lineage.
- **I345.** Actual observations remain separate from predictions.
- **I346.** Replanning preserves the original plan and deviation history.
- **I347.** Repair does not conceal failed preconditions or unsafe intermediate states.
- **I348.** Approval binds to exact plan, baseline, action and policy hashes.
- **I349.** Approval expires when a bound dependency changes.
- **I350.** No plan generation or selection directly actuates external systems.

### AL272-61-36 — Learning from plan outcomes
Store successes, failures, near misses and deviations as governed cases; propose model/action updates without self-authorizing them.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I351.** Goal predicates and acceptance conditions are typed, measurable where possible and versioned.
- **I352.** A goal is never silently weakened to make a plan appear feasible.
- **I353.** Unknown acceptance criteria remain unknown and are surfaced.
- **I354.** Every subgoal links to its parent goal and decomposition version.
- **I355.** Goal scope includes entity, population, environment and time horizon.
- **I356.** Conflicting stakeholder goals are preserved as conflicts, not averaged implicitly.
- **I357.** Hard constraints are never treated as soft preferences.
- **I358.** Goal satisfaction is evaluated against explicit tolerances and units.
- **I359.** A goal is not considered achieved by a simulated result alone.
- **I360.** Goal changes create a new goal version and invalidate dependent plan claims.

### AL272-61-37 — Cross-competency coordination
Request competency-owned models, constraints and action descriptions through AL-272-58 contracts; preserve ownership and conflict routing.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I361.** Every action is sourced from a governed action schema and owner.
- **I362.** Action preconditions and effects are explicit and typed.
- **I363.** An action description does not grant execution capability.
- **I364.** Action duration and resource use are declared or marked unknown.
- **I365.** Reversibility and compensating actions are explicitly characterized.
- **I366.** Side effects are represented, not omitted from the action model.
- **I367.** Action semantics are versioned and immutable after plan binding.
- **I368.** Unsupported actions are rejected or retained as unverified proposals.
- **I369.** Action authorization is separate from action modeling.
- **I370.** Action output state is linked to causal and provenance records.

### AL272-61-38 — Resource-aware scheduling and interruption
Allocate bounded CPU, memory, storage and wall time; checkpoint, resume or abstain without silently dropping branches.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I371.** Every plan branch binds to one immutable baseline version.
- **I372.** Plan state is a hypothetical overlay until separately authorized.
- **I373.** Backward regression and forward propagation use the same declared action semantics.
- **I374.** Causal dependencies preserve direction, timing and scope.
- **I375.** Partial-order plans state all required ordering constraints.
- **I376.** Concurrent actions require explicit concurrency compatibility.
- **I377.** Temporal constraints are checked over complete action intervals.
- **I378.** Resource consumption is cumulative and dimensionally consistent.
- **I379.** Uncertain preconditions cannot be treated as definitely satisfied.
- **I380.** An infeasible branch remains auditable with a conflict explanation.

### AL272-61-39 — Audit, reproducibility and invalidation
Record complete inputs, model/action versions, search decisions and outputs; invalidate dependent plans when critical dependencies change.

**Inputs:** goal contract; immutable AL-272-60 baseline/world reference; governed action schemas; causal/dynamic model references; constraints; objectives; uncertainty profile; resource budget; applicable policy. **Outputs:** versioned plan graph, candidate branches, feasibility and risk profile, causal/temporal/resource trace, verification results, unresolved assumptions and review requirements. **Failure behavior:** typed rejection, infeasible, unknown, incomplete, unsafe or abstain result; no silent goal relaxation or action execution.

**Invariants**
- **I381.** Hard constraints are checked before soft objective ranking.
- **I382.** Risk is represented by dimensions and scenarios, not a hidden universal score.
- **I383.** Uncertainty is propagated and not collapsed without declared policy.
- **I384.** A robust plan must state the uncertainty set and robustness criterion.
- **I385.** Sensitivity results identify assumptions that can reverse plan choice.
- **I386.** Pareto-incomparable alternatives remain available to the decision maker.
- **I387.** Objective weights and stakeholder preferences have provenance.
- **I388.** No objective can override a safety invariant without governed policy change.
- **I389.** Information-gathering actions are distinguished from interventions.
- **I390.** A plan may abstain when evidence or model credibility is insufficient.

## 19. Required implementation modules

1. Goal contract parser and validator.
2. Goal decomposition and traceability engine.
3. Governed action schema registry adapter.
4. Action contract compiler and applicability evaluator.
5. Causal dependency and plan graph builder.
6. Backward regression planner.
7. Forward consequence evaluator using AL-272-60.
8. Partial-order and temporal scheduler.
9. Numeric/resource constraint evaluator.
10. Hazard/risk analysis adapter.
11. Uncertainty and robustness evaluator.
12. Contingency/observation planner.
13. Bounded multiobjective search and Pareto manager.
14. Plan verification and evidence sufficiency checker.
15. Plan explanation and provenance trace generator.
16. Monitoring/replanning/repair engine.
17. Human review and gated handoff adapter.
18. Audit, replay and invalidation manager.

All modules remain NOT_IMPLEMENTED until source code, fixtures and tests exist.

## 20. Acceptance gates

- Every plan starts from a versioned immutable baseline.
- Goals have explicit scope and acceptance conditions.
- Every action has an owned, versioned contract.
- Backward and forward reasoning are linked and traceable.
- Causal assumptions and uncertainty are visible.
- Hard constraints are never traded away by optimization.
- Resource and temporal feasibility are checked.
- Pareto alternatives remain when no justified winner exists.
- Search limits and incompleteness are reported honestly.
- Verification and validation remain distinct.
- Plan monitoring preserves actual observations and historical plan versions.
- Human authorization is separate from plan synthesis and simulation.
- No external action, physical actuation, production control or deployment is initiated.

## 21. Open implementation questions

1. Which existing action schema and competency ownership records are canonical?
2. Which subset of PDDL semantics should be supported or mapped into internal typed contracts?
3. Which deterministic search algorithm is first: BFS/A*, regression, partial-order or HTN?
4. Which constraint solver is available without external runtime dependency?
5. How are resource profiles represented for reusable versus consumable capacity?
6. Which domain-specific hazard schemas are required before engineering examples?
7. How are objective preference weights approved and versioned?
8. Which observed checkpoints are mandatory for replanning?
9. How are plan approval hashes bound to exact model and action versions?
10. What is the smallest demonstrator that proves backward regression and forward causal simulation agree?

## 22. References

- Haslum, P., Lipovetzky, N., Magazzeni, D., & Muise, C. (2019). *An Introduction to the Planning Domain Definition Language*. https://doi.org/10.1007/978-3-031-01584-7
- Osman, M. (2017). *Planning and Control*. The Oxford Handbook of Causal Reasoning. https://doi.org/10.1093/oxfordhb/9780199399550.013.19
- NASA. *Systems Engineering Handbook, Appendix B: Glossary* (trade studies and traceability). https://www.nasa.gov/reference/system-engineering-handbook-appendix/
- NASA. *SEH 4.0 System Design Processes* (alternatives, trade studies, models and design optimization). https://www.nasa.gov/reference/4-0-system-design-processes/
- NASA. *SEH 2.0 Fundamentals of Systems Engineering* (verification versus validation). https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/
- NASA. *SEH 6.1 Technical Planning* (scope, resources, interfaces and risk). https://www.nasa.gov/reference/6-1-technical-planning/

References inform architecture and engineering practice; they do not establish that IThink has implemented, verified or validated these mechanisms.


### AL272-61-40 — Portable plan package and controlled transfer
Package a plan for review or transfer between compatible IThink installations while preserving its goal, baseline, action-schema, causal-model, constraint, objective, uncertainty, search, verification and provenance dependencies. The package must declare missing dependencies and compatibility limits; import creates a quarantined proposal, never an approved or executable plan.

**Inputs:** immutable PlanRecord; referenced baseline/model/action artifacts; schema compatibility rules; export policy. **Outputs:** content-addressed plan package, dependency manifest, compatibility report and import review record. **Failure behavior:** reject incomplete or incompatible package, retain diagnostic and do not create an executable handoff.

**Invariants**
- **I391.** Export preserves the exact plan version and content hash.
- **I392.** Every external dependency is listed with version and hash.
- **I393.** Missing dependencies are never silently substituted.
- **I394.** Import verifies package integrity before parsing trusted semantics.
- **I395.** Imported plans enter quarantine or review state.
- **I396.** Import never transfers approval or execution authority.
- **I397.** Compatibility is checked for goal, actions, models, constraints and schemas.
- **I398.** Incompatible packages retain an explanatory diagnostic.
- **I399.** Export/import events are auditable and provenance-linked.
- **I400.** A portable plan remains hypothetical until separately reviewed and authorized.
