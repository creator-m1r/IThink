# AL-AR04-574 — Unified Cognitive Planning, Prospective Simulation and Goal-Directed Action Selection

**Status:** L1 documentary specification. **Dependency:** AL-573 → AL-572 → AL-571 → AL-570 and prior AL-AR04 stages. **Architecture:** one unified cognitive system, with specialized functional capabilities and a shared executive-control plane. **Boundary:** planning and simulation never authorize execution.

## 1. Purpose

AL-574 specifies how the unified digital brain transforms goals, evidence, attention and a versioned world model into multiple candidate plans; simulates possible futures; evaluates consequences, uncertainty, risk, resource demand and user preferences; and produces an explainable recommendation or an explicit defer/abstain result.

Planning is a prospective cognitive process. It may create hypothetical branches, counterfactuals, schedules and contingency plans, but it must not alter the observation ledger, claim that simulated events occurred, write canonical memory, or initiate external side effects. A recommendation is not authorization.

## 2. Research basis and limitations

Planning research connects goal-directed decisions to internal cognitive maps and model-based control [2]. Resource-constrained planning research shows why exhaustive search is not generally feasible and why planning depth must be allocated according to expected benefit and computational limits [4,20]. Work on anticipatory thinking argues that prospective simulation shares resources with ordinary cognition and depends on learned event knowledge [6]. Research on hierarchical and temporally abstract world models highlights trade-offs between detailed rollouts and compressed representations [7].

Automated planning contributes formal representations of states, actions, preconditions, effects, temporal constraints and heuristic search [14–19]. Human-aware planning adds the need to make plans explicable relative to a user's expectations and mental model [3]. Scenario analysis under deep uncertainty motivates robustness checks across multiple plausible futures rather than relying only on one expected trajectory [9–11].

These sources motivate an explicit algorithmic architecture; they do not prove that the proposed software system reproduces human planning or possesses consciousness. AL-574 treats every world model, transition model, probability and heuristic as versioned, scoped and fallible.

## 3. Core distinctions

1. Goal ≠ plan.
2. Goal decomposition ≠ permission to change user intent.
3. Candidate action ≠ executable capability.
4. Action representation ≠ actual action.
5. Plan ≠ schedule alone.
6. Simulation ≠ observation.
7. Predicted state ≠ observed state.
8. Counterfactual ≠ historical fact.
9. Possible outcome ≠ probable outcome.
10. Probability estimate ≠ calibrated probability unless validated.
11. Expected utility ≠ safety guarantee.
12. Feasibility ≠ desirability.
13. Robustness ≠ optimality under one model.
14. Correlation ≠ causal mechanism.
15. Risk estimate ≠ permission to accept risk.
16. Recommendation ≠ decision authorization.
17. Approval ≠ execution result.
18. Tool permission ≠ user authorization.
19. Reported completion ≠ verified completion.
20. Rollback ≠ guaranteed restoration.
21. Compensation ≠ undoing an irreversible event.
22. Replanning ≠ rewriting history.
23. Model update proposal ≠ canonical model update.
24. Memory candidate ≠ admitted memory.
25. Planning cycle closure ≠ authorization for a future action.

## 4. Architecture

### 4.1 Planning contract

A planning contract binds one explicit goal revision to constraints, success/failure predicates, deadline, resource budget, user preferences, safety boundaries, authority requirements and unresolved assumptions. Any material change creates a new revision or a traceable amendment.

### 4.2 Versioned world-state snapshot

The planner receives a task-scoped snapshot from AL-572 and relevant evidence/memory references. Every state item retains source, observation time, valid time, coordinate/unit semantics, uncertainty, provenance and model version. Unknown or occluded state remains unknown; prediction cannot overwrite observation.

### 4.3 Action schema

An abstract action declares identity, actor/capability, preconditions, effects, duration, resources, cost, reversibility, risk, concurrency constraints, permissions and evidence basis. Effects remain hypothetical in planning. A schema without a validated capability contract is not executable.

### 4.4 Alternative plan catalogue

Generate materially distinct candidate plans where the problem admits alternatives. Preserve conservative, exploratory, fallback, information-gathering, defer and abstain alternatives when relevant. Each plan is a graph of action instances, preconditions, effects, dependencies, temporal constraints, branches, resources, assumptions and stop conditions.

### 4.5 Prospective simulation

A simulation run fixes the initial snapshot, transition model, policy/model versions, action sequence, horizon, branch semantics and resource budget. It produces hypothetical states and events in a separate namespace. Branches include stochastic outcomes, model uncertainty, exogenous disturbances, unknown effects and low-probability/high-impact scenarios where relevant.

### 4.6 Counterfactual comparison

Compare plans against a shared baseline. Change only declared decision variables or assumptions per comparison. Preserve the baseline, model versions and scenario definitions. A counterfactual result is not inserted into observed history.

### 4.7 Evaluation vector

Keep separate dimensions: goal satisfaction, feasibility, safety, residual risk, evidence quality, expected outcome, worst-case outcome, robustness, time, cost, energy, materials, compute, human effort, reversibility, privacy, user preferences and uncertainty. Hard constraints filter candidates before soft scoring. Incomparable alternatives may remain incomparable.

### 4.8 Bounded search

Allocate branching, horizon, depth, simulation count, model detail and computation under AL-570 and AL-573 budgets. Record pruning, approximation, heuristic versions, search truncation and unexplored branches. Do not claim global optimality unless the method and assumptions prove it.

### 4.9 Recommendation and action gate

A selected candidate is a recommendation with rationale, alternatives, assumptions, risks, uncertainty, resource estimate and expiry. External execution requires a separate explicit authorization bound to the exact plan version/hash, actor, scope, permitted effects, time window and stop conditions.

### 4.10 Feedback and replanning

Authorized execution outputs are new observations. Compare actual results with predicted outcomes, preserve discrepancies and trigger re-observation, reasoning or replanning. Completion requires checking goal predicates against evidence, not merely trusting a tool's success message.

## 5. Planning cycle

1. Receive goal and constraints from AL-570.
2. Freeze goal revision and planning contract.
3. Retrieve evidence and world-state snapshot with provenance.
4. Enumerate subgoals, dependencies and unresolved assumptions.
5. Construct action schemas and validate feasibility.
6. Generate alternative plans and fallback/abstain branches.
7. Select transition models and abstraction levels.
8. Simulate candidate plans within bounded budgets.
9. Evaluate branches, counterfactuals, risks, resources and robustness.
10. Request additional information when it can materially change ranking or safety.
11. Validate invariants and hard constraints.
12. Rank or preserve incomparable candidates.
13. Produce recommendation, explanation and residual uncertainty.
14. Wait for separately scoped authorization before execution.
15. If execution is authorized, monitor actual observations against predictions.
16. Replan on meaningful discrepancy, changed goal, risk, resources or world state.
17. Verify completion predicates and close with residual obligations.

## 6. Forty procedures AL574.01–AL574.40

### AL574.01 — Planning contract and goal binding

Create a versioned planning contract from explicit goals, constraints, deadlines, authority, success predicates and executive-control state.

### AL574.02 — World-state snapshot and provenance

Freeze a task-scoped snapshot of AL-572 world-state estimates, AL-568 evidence, AL-567 memory references and uncertainty; retain source versions.

### AL574.03 — Goal decomposition and dependency graph

Decompose goals into typed subgoals, preconditions, dependencies, milestones, invariants and completion predicates without silently changing intent.

### AL574.04 — Action vocabulary and capability contracts

Enumerate candidate abstract actions with typed preconditions, effects, duration, cost, resource demands, reversibility and required permissions.

### AL574.05 — Feasibility and constraint filtering

Reject or mark infeasible plans whose preconditions, resources, temporal constraints, safety boundaries or authorization requirements cannot be met.

### AL574.06 — Alternative plan generation

Construct multiple materially distinct candidate plans, including conservative, exploratory, fallback and defer/abstain alternatives where applicable.

### AL574.07 — Partial-order and dependency planning

Represent only required ordering constraints; preserve independent actions and detect cycles, deadlocks and hidden ordering assumptions.

### AL574.08 — Hierarchical and temporal abstraction

Represent plans at multiple granularities while preserving refinement links, temporal bounds, resource budgets and consistency.

### AL574.09 — Cognitive map and transition model selection

Select a versioned world transition model appropriate to the planning horizon, task domain and evidence coverage.

### AL574.10 — Prospective state simulation

Simulate candidate action sequences as hypothetical transitions without changing observed or canonical world state.

### AL574.11 — Branching and outcome enumeration

Represent stochastic, uncertain, adversarial and unknown outcomes as explicit branches, including low-probability high-impact cases.

### AL574.12 — Causal and mechanism constraints

Use AL-564 causal hypotheses only within their evidence and scope; distinguish causal mechanisms from correlations and convenient abstractions.

### AL574.13 — Temporal and event reasoning

Track event order, durations, deadlines, concurrency, temporal windows, delayed effects and uncertain clocks.

### AL574.14 — Resource and effort estimation

Estimate compute, time, money, materials, energy, attention, storage and human effort with units, uncertainty and provenance.

### AL574.15 — Risk propagation and hazard analysis

Trace hazards through action preconditions, intermediate states, dependencies and downstream effects; preserve uncertainty and severity separately.

### AL574.16 — Robustness and scenario analysis

Evaluate plans across plausible world variations, model error, missing information, disruptions and surprise scenarios rather than one forecast.

### AL574.17 — Counterfactual comparison

Compare candidate plans against a shared baseline while varying one declared decision or assumption at a time.

### AL574.18 — Plan utility and multi-criteria evaluation

Evaluate goal achievement, safety, evidence quality, cost, time, reversibility, robustness and user priorities as inspectable dimensions.

### AL574.19 — Preference and value constraint handling

Preserve explicit user preferences and distinguish hard constraints, lexicographic priorities, soft preferences and inferred assumptions.

### AL574.20 — Bounded search and computational allocation

Allocate planning depth, branching, horizon and simulation effort under AL-570/573 budgets; expose truncation and approximation.

### AL574.21 — Heuristic and abstraction governance

Use admissible or empirically characterized heuristics where claimed; record heuristic scope, bias, version and failure conditions.

### AL574.22 — Plan validation and invariant checking

Verify preconditions, postconditions, causal assumptions, resource feasibility, temporal consistency and safety invariants for every candidate.

### AL574.23 — Plan explanation and trace construction

Explain why actions, branches, assumptions and rejected alternatives appear in the plan; provide a reproducible decision trace.

### AL574.24 — Uncertainty and confidence propagation

Propagate state, transition, observation, model and outcome uncertainty without collapsing distinct uncertainty sources.

### AL574.25 — Information-gathering contingency planning

Insert observation, retrieval, experiment or clarification steps when their expected value can change plan choice or safety.

### AL574.26 — Replanning triggers and event response

Define triggers for replanning after state changes, unexpected outcomes, model mismatch, goal revision, interruption or budget deviation.

### AL574.27 — Plan selection and recommendation

Select or recommend a candidate only after feasibility, safety, uncertainty, preference and robustness checks; preserve alternatives.

### AL574.28 — Decision and authorization boundary

Treat selection as a recommendation; require separately scoped, explicit and time-bounded authorization before any execution.

### AL574.29 — Execution contract and handoff preparation

Prepare an execution-ready description with preconditions, expected effects, checkpoints, stop conditions, rollback and required operator identity.

### AL574.30 — Execution observation and discrepancy handling

When an authorized executor reports results, treat them as new observations, compare with predictions and preserve discrepancies.

### AL574.31 — Plan monitoring and progress verification

Monitor milestones, resource use, state transitions and goal predicates; distinguish reported progress from independently verified completion.

### AL574.32 — Recovery, fallback and compensation planning

Specify safe fallback, compensation and rollback strategies while distinguishing reversible compensation from true restoration.

### AL574.33 — Interruption, suspension and resumption

Checkpoint plan graph, state snapshot, branch assumptions, authorizations, pending obligations and expiry; revalidate before resumption.

### AL574.34 — Learning from planning outcomes

Create evidence-linked proposals about model, heuristic or planning policy improvements without silently updating canonical knowledge.

### AL574.35 — Cross-module cognitive coordination

Coordinate AL-570 executive control, AL-571 workspace, AL-572 perception, AL-573 attention, AL-569 reasoning, AL-565 inquiry and AL-567 memory.

### AL574.36 — Human collaboration and clarification

Expose decision-critical assumptions, request clarification when user intent or risk materially changes the plan, and preserve human overrides.

### AL574.37 — Plan governance, audit and reproducibility

Record model versions, source evidence, candidate generation, simulations, evaluations, decisions, approvals, execution observations and changes.

### AL574.38 — Failure containment and safe abstention

Handle unknown dynamics, contradictory constraints, unbounded risk, insufficient authority, resource exhaustion and planner faults by deferring or abstaining.

### AL574.39 — Plan lifecycle and archival

Track draft, simulated, validated, recommended, approved, executing, suspended, completed, failed, superseded and archived states with transition rules.

### AL574.40 — Planning cycle closure and next-step proposal

Close only the current cognitive planning cycle, report unresolved obligations and propose a next step without authorizing future action.

## 7. Required data artifacts

PlanningContract, GoalRevisionReference, GoalDecompositionGraph, WorldStateSnapshot, StateVariable, TransitionModelReference, ActionSchema, ActionInstance, CapabilityContractReference, PlanCandidate, PlanDependency, TemporalConstraint, ResourceDemand, FeasibilityAssessment, SimulationRun, SimulatedState, OutcomeBranch, ScenarioSet, CounterfactualComparison, RiskPropagationTrace, EvaluationVector, PreferenceConstraint, SearchBudget, SearchTrace, PlanValidationReport, PlanRecommendation, AuthorizationRequest, ExecutionApproval, ExecutionContract, ExecutionObservation, PredictionDiscrepancy, ReplanTrigger, RecoveryPlan, PlanCheckpoint, LearningProposal and PlanningCycleClosure.

Each artifact includes stable identity, schema version, goal revision, provenance, time validity, model/policy version, uncertainty semantics, access labels, lifecycle state and audit reference.

## 8. Interface contracts

- **AL-570:** supplies executive goals, priorities, resource limits and interruption state; receives plan recommendations, risks, progress and unresolved obligations. AL-574 cannot override executive authority.
- **AL-571:** provides shared workspace context and receives typed plan artifacts, alternatives, rationale and uncertainty.
- **AL-572:** provides world-state snapshots and observation provenance; receives requests for additional observations through its own contracts.
- **AL-573:** supplies focus priorities and information-seeking budgets; attention ranking is not permission.
- **AL-568:** supplies evidence-grounded retrieval for plan premises; relevance is not proof.
- **AL-569:** supplies evaluated hypotheses and reasoning traces; planning does not silently certify causal claims.
- **AL-565/564:** coordinate experiment and causal inquiry; a planned experiment is not an authorized experiment or established mechanism.
- **AL-567:** receives candidate episodes and learning proposals through owner governance; no direct canonical memory mutation.

## 9. Acceptance criteria

An implementation must demonstrate versioned goal binding; provenance-preserving state snapshots; typed action schemas; alternative generation; bounded search; reproducible simulation; explicit hypothetical/actual separation; multi-branch uncertainty; risk propagation; hard constraint enforcement; resource-aware evaluation; counterfactual integrity; recommendation explanations; authorization binding to plan identity; execution feedback; discrepancy detection; safe recovery; and owner-gated learning proposals.

## 10. Implementation boundary

L1 documentary specification only. No executable planner, search engine, transition simulator, risk engine, SQL migration, action executor, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
