# AL-AR04-416 — Goal-Directed Planning, Strategy Formation & Resource-Aware Action Sequencing

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-415 · **Research dossier:** 115 · **Validation plan:** EXP-329 (84 authored scenarios)  
**Maturity:** L1 specification only. No planner, scheduler, execution engine or autonomous action authority is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-416 specifies a goal-directed planning layer that transforms a semantically understood request and a source-grounded current-state model into alternative, constraint-aware, resource-feasible, temporally valid and reviewable plans.

It answers:
- What state is actually desired?
- What is true now, and what remains unknown?
- Which constraints are mandatory and which are preferences?
- What actions could bridge the gap?
- Who or what can perform each action?
- Is that actor authorized in this exact context?
- Are resources, time, dependencies and risks feasible?
- What could invalidate the plan?
- What evidence will demonstrate progress and completion?
- When must the system pause, ask, recover or replan?

## 2. Architectural ownership and interfaces

- **AL-413:** governs evidence-grounded knowledge formation, revision, hypothesis and transfer integrity.
- **AL-414:** interprets language, context, references, intent and semantic situation models.
- **AL-415:** reasons about premises, consequences, causality, counterfactuals and simulations.
- **AL-416:** defines goals, decomposes them, constructs strategies and plans, checks resources/temporal constraints, validates transitions, monitors deviations and produces replanning proposals.
- **AL-386:** retains risk acceptance and operational authority.
- Domain systems retain their own execution, safety, clinical, financial, engineering and legal authority.

AL-416 consumes read-only snapshots and returns versioned plan candidates. It submits new empirical observations and proposed knowledge to AL-413; it does not silently modify authoritative knowledge, action schemas or production policies.

## 3. Three independent questions: can, may, should

For every proposed action the planner must maintain three independent evaluations:

1. **Capability — CAN:** Is there a technically available actor/tool with demonstrated capability, competence, access and resources?
2. **Authorization — MAY:** Is there valid permission, consent, delegated authority and scope for this actor, action, target, time and context?
3. **Justification — SHOULD:** Does the action advance the authorized goal, satisfy constraints, and remain acceptable under the declared criteria, risks and uncertainty?

A positive answer to one does not imply a positive answer to either of the others. A technically executable action may be unauthorized; an authorized action may be unjustified; a desirable action may be infeasible.

## 4. Goal representation

A goal is not merely a natural-language phrase or a scalar reward. It is a versioned structure:

`Goal = (goal_id, request_snapshot, desired_predicates, acceptance_evidence, scope, owner, constraints, preferences, deadline, priority_provenance, authority_context)`

Each target predicate has:
- subject/entity identity and configuration;
- desired property/value/state;
- units and tolerance where quantitative;
- temporal validity and deadline/window;
- observable completion evidence;
- applicability scope;
- epistemic status and unresolved ambiguity.

Completion is established only when mandatory predicates have valid supporting evidence. Unknown is not equivalent to satisfied. A goal can be partially achieved, blocked, superseded, conflicted or not assessable.

## 5. Current-state and goal-difference model

The current state is a time-bounded snapshot of propositions, resources, actor capabilities, access, active reservations, constraints, ongoing actions and known hazards. Every fact retains source, observation time, validity interval, configuration identity and epistemic status.

Goal difference is computed as a structured set:
- satisfied predicates;
- unsatisfied predicates;
- unknown predicates;
- contradicted predicates;
- incompatible predicates;
- predicates whose evidence has expired;
- predicates awaiting authorized acceptance.

The planner must not invent missing state facts to make a plan appear feasible.

## 6. Action schema

A candidate action is represented as:

`ActionSchema = (action_id, actor_requirements, preconditions, effects, duration, resource_demands, cost_model, risk_profile, reversibility, authorization_requirements, evidence_requirements, provenance, validity_domain)`

Effects must be supported by a documented mechanism, domain specification, verified tool contract or explicitly marked hypothesis. An action schema can be proposed for analysis without being executable.

Each action instance additionally carries actor, target, configuration, planned start/end, reservation references, authorization reference, consent reference, predecessor links, expected evidence and stop conditions.

## 7. Planning semantics and temporal/resource constraints

Planning should represent state transitions and their preconditions/effects explicitly. Classical planning formalisms such as STRIPS/PDDL provide useful foundations for action preconditions and effects; PDDL2.1 extends representation to temporal and numeric properties, durative actions and concurrent plan validation. AL-416 adopts these as reference concepts, not as a claim that one language covers every IThink domain. See research dossier 115.

Resources include time, compute, money, materials, energy, equipment, facilities, personnel, bandwidth, attention and capacity. Every quantity carries units, provenance, availability interval, reservation state, replenishment model and uncertainty.

Temporal planning includes precedence, durations, release dates, deadlines, calendars, synchronization, waiting, concurrency and event-triggered constraints. Partial-order plans preserve only necessary ordering; concurrency is allowed only after shared-resource, interference, authorization and safety checks.

## 8. Strategy generation and evaluation

The planner generates materially distinct alternatives, not superficial reorderings. Where relevant, alternatives include:
- execute a feasible plan;
- gather information before planning;
- request missing authorization;
- defer until a resource or condition becomes available;
- choose a lower-risk or more reversible path;
- use a different actor or method;
- preserve the current state / do nothing;
- stop because the goal is infeasible, unsafe or underdetermined.

Evaluation criteria may include mandatory feasibility, goal coverage, time, cost, resource consumption, robustness, reversibility, risk exposure, uncertainty and stakeholder preferences. Mandatory constraints are gates, not soft preferences. Weighting or optimization never silently overrides safety, legal or authority constraints.

NASA's systems-engineering guidance treats technical planning as establishing the effort, roles, resources, cost/schedule/risk constraints and synchronization with project plans; decision analysis frames alternatives and evaluation in relation to criteria, uncertainty and decision authority. AL-416 uses these as process references, not as a substitute for domain governance.

## 9. Plan validation and causal consistency

Every candidate plan is validated against:
- initial-state snapshot and action preconditions;
- action effects and their evidence basis;
- dependency graph acyclicity and reachability;
- resource feasibility and unit consistency;
- temporal constraints and concurrency conflicts;
- intermediate-state safety invariants;
- goal completion predicates and acceptance evidence;
- reversibility, compensation and recovery obligations;
- model scope, uncertainty and causal assumptions.

AL-415 may simulate candidate plans. Simulation results remain hypothetical and conditional on model structure, initial conditions, parameters and execution settings. A simulated plan is not evidence that the physical world has executed it.

## 10. Monitoring, checkpoints and replanning

A plan contains explicit checkpoints. Each checkpoint declares expected observations, evidence quality requirements, tolerances, timeout, stop condition and responsible reviewer. Monitoring distinguishes:
- expected progress;
- harmless variation;
- missing observation;
- model mismatch;
- resource shortfall;
- blocked action;
- failed action with partial effects;
- safety/authorization breach;
- unexpected external state change.

When an assumption becomes invalid, the system suspends dependent future steps and creates a new plan version from a fresh state snapshot. It never rewrites the earlier plan or conceals deviations. Recovery options must independently pass authorization and safety checks.

## 11. Algorithms AL416.01–AL416.36

### AL416.01 — Normalize goal request
Translate the request into an explicit goal statement, desired state, scope, owner, deadline if supplied and completion evidence.

### AL416.02 — Resolve goal semantics
Use AL-414 semantic interpretation to distinguish requested outcome, means, constraints, preferences, negations and ambiguous references.

### AL416.03 — Construct goal-state predicate
Represent target state as predicates, quantitative ranges, temporal conditions and required evidence rather than vague completion labels.

### AL416.04 — Build current-state snapshot
Assemble source-linked current facts, timestamps, confidence, unknowns, resource availability and configuration identity.

### AL416.05 — Compute goal-state difference
Compare current and target states to identify unsatisfied predicates, already satisfied conditions and conflicting requirements.

### AL416.06 — Classify goal constraints
Separate mandatory constraints, preferences, soft objectives, safety constraints, legal boundaries and stakeholder conditions.

### AL416.07 — Resolve goal conflicts
Identify incompatible goals, priority sources, negotiable trade-offs and unresolved conflicts requiring an authorized owner.

### AL416.08 — Decompose goals hierarchically
Expand a goal into subgoals, milestones and candidate methods while preserving parent dependencies and acceptance evidence.

### AL416.09 — Generate candidate action schemas
Construct actions with preconditions, effects, duration, resource demands, cost, risk, reversibility and provenance.

### AL416.10 — Verify action semantics
Check that each action's stated effects follow from its documented mechanism and do not exceed evidence or model scope.

### AL416.11 — Separate capability from permission
Represent whether an actor can perform an action separately from whether the actor is authorized to perform it in this context.

### AL416.12 — Resolve actor and role assignment
Assign candidate tasks to eligible actors based on documented competence, availability, role, access and responsibility.

### AL416.13 — Check authorization and consent
Require valid, scoped, current authorization and consent where applicable before any executable action request.

### AL416.14 — Model resource inventory
Represent material, energy, compute, time, money, facilities, tools, personnel and capacity with units and availability intervals.

### AL416.15 — Check resource feasibility
Verify that resource demands fit available quantities, capacities, replenishment and competing reservations.

### AL416.16 — Build temporal constraints
Represent durations, deadlines, release times, precedence, calendars, synchronization and temporal windows.

### AL416.17 — Construct dependency graph
Build a directed graph of action and milestone dependencies; detect cycles, missing prerequisites and unreachable milestones.

### AL416.18 — Generate partial-order plans
Preserve only necessary ordering constraints and identify actions that may safely proceed concurrently under explicit conditions.

### AL416.19 — Resolve concurrency conflicts
Check shared resources, mutual exclusions, state interference, safety envelopes and temporal overlaps before concurrent scheduling.

### AL416.20 — Estimate plan cost and effort
Compute or bound resource use, elapsed time, cost and effort with provenance, units and uncertainty.

### AL416.21 — Generate alternative strategies
Produce materially distinct plans, including defer, gather information, do nothing and safe fallback alternatives.

### AL416.22 — Evaluate strategy robustness
Compare plans under uncertainty, resource variation, model discrepancy, delays and plausible adverse conditions.

### AL416.23 — Perform risk and consequence screening
Identify hazards, irreversible effects, affected parties, consequence severity and required review gates without self-accepting risk.

### AL416.24 — Validate plan preconditions
Check that every action's preconditions are established at its planned start or are guaranteed by prior plan steps.

### AL416.25 — Simulate candidate plans
Evaluate candidate sequences against versioned world, causal and resource models; preserve simulation assumptions and failures.

### AL416.26 — Verify goal reachability
Determine whether the plan reaches all mandatory goal predicates under its declared model and assumptions.

### AL416.27 — Check invariant preservation
Verify that protected state properties and safety constraints remain satisfied throughout all plan states and transitions.

### AL416.28 — Analyze reversibility and compensation
Classify actions as reversible, compensable, partially reversible or irreversible and identify recovery obligations.

### AL416.29 — Construct execution checkpoints
Define observable preconditions, expected effects, evidence requirements, timeout rules and stop conditions for each checkpoint.

### AL416.30 — Define monitoring and deviation thresholds
Specify signals, measurement validity, expected ranges and thresholds that trigger pause, review or replanning.

### AL416.31 — Replan after state change
Update the current-state snapshot and produce a new plan version when observations invalidate assumptions or planned transitions.

### AL416.32 — Manage blocked and failed actions
Classify failure causes, preserve partial effects, isolate unsafe continuation and construct bounded recovery options.

### AL416.33 — Select information-gathering steps
Identify missing facts, measurements or approvals that most reduce plan uncertainty before commitment.

### AL416.34 — Produce plan explanation
Explain goal, alternatives, constraints, chosen strategy, dependencies, resource estimates, assumptions, risks and rejected branches.

### AL416.35 — Enforce execution boundary
Keep planning, recommendation, authorization, dispatch and physical execution as separate state transitions with explicit control.

### AL416.36 — Preserve plan history and learning feedback
Store immutable plan versions, actual outcomes, deviations, approvals and evidence for later AL-413 knowledge review.

## 12. Invariants INV416-01–INV416-50

1. **INV416-01:** Every plan is linked to an explicit goal request and immutable goal interpretation snapshot.
2. **INV416-02:** Goal predicates have observable or otherwise defensible completion criteria.
3. **INV416-03:** Ambiguous goal semantics are clarified or explicitly represented as unresolved.
4. **INV416-04:** Current-state facts retain provenance, validity time and epistemic status.
5. **INV416-05:** Goal difference distinguishes satisfied, unsatisfied, unknown and conflicting predicates.
6. **INV416-06:** Mandatory constraints cannot be traded away by optimization.
7. **INV416-07:** Preference trade-offs preserve their source and authorized priority.
8. **INV416-08:** Conflicting goals are not silently resolved by the planner.
9. **INV416-09:** Goal decomposition preserves parent scope, constraints and acceptance criteria.
10. **INV416-10:** Every action schema identifies preconditions and effects.
11. **INV416-11:** Action effects are supported by a mechanism, specification or explicitly labelled hypothesis.
12. **INV416-12:** Capability and authorization are represented as independent properties.
13. **INV416-13:** Capability does not imply permission.
14. **INV416-14:** Authorization is scoped to actor, action, object, context, time and limits.
15. **INV416-15:** Expired, revoked or ambiguous authorization blocks dispatch.
16. **INV416-16:** Consent requirements are explicit where applicable.
17. **INV416-17:** Actor assignment respects role, competence, availability and responsibility.
18. **INV416-18:** Resource quantities always carry units, provenance and time availability.
19. **INV416-19:** Resource feasibility accounts for capacity, reservation and competing demand.
20. **INV416-20:** Temporal constraints preserve duration, precedence and calendar semantics.
21. **INV416-21:** Dependency graphs are checked for cycles and unreachable subgoals.
22. **INV416-22:** Partial-order concurrency is permitted only after interference and shared-resource checks.
23. **INV416-23:** Simultaneous actions cannot violate mutual exclusion or protected invariants.
24. **INV416-24:** Cost, duration and effort estimates retain uncertainty and assumptions.
25. **INV416-25:** At least one no-op, defer or information-gathering alternative is considered when meaningful.
26. **INV416-26:** Alternative strategies remain distinguishable and replayable.
27. **INV416-27:** Robustness is evaluated against declared disturbances and model limitations.
28. **INV416-28:** Risk identification does not confer risk acceptance authority.
29. **INV416-29:** High-consequence or irreversible actions require designated human/domain approval.
30. **INV416-30:** All action preconditions are established before planned execution.
31. **INV416-31:** Plan validation checks intermediate states, not only the final goal state.
32. **INV416-32:** Simulation outputs remain hypothetical and are not written as observed execution.
33. **INV416-33:** Goal reachability is conditional on the model and assumptions used.
34. **INV416-34:** Unknown reachability is not reported as guaranteed success or impossibility.
35. **INV416-35:** Protected invariants are preserved across every modeled transition.
36. **INV416-36:** Reversibility and compensation obligations are explicit.
37. **INV416-37:** Execution checkpoints define expected evidence and stop conditions.
38. **INV416-38:** Monitoring thresholds are tied to valid signals and measurement uncertainty.
39. **INV416-39:** State changes invalidate affected plan assumptions and trigger review.
40. **INV416-40:** Replanning creates a new plan version; it does not overwrite prior commitments or history.
41. **INV416-41:** Failed actions preserve partial effects and failure evidence.
42. **INV416-42:** Recovery plans cannot bypass authorization or safety constraints.
43. **INV416-43:** Information gathering respects privacy, consent, safety and access boundaries.
44. **INV416-44:** Explanations expose rejected alternatives and unresolved dependencies.
45. **INV416-45:** Planning recommendation is distinct from authorization, dispatch and execution.
46. **INV416-46:** Only explicitly approved connectors/actions may cross from plan to execution.
47. **INV416-47:** Every execution request is idempotency- and duplicate-risk-aware where applicable.
48. **INV416-48:** Plan and model versions are immutable references in the audit history.
49. **INV416-49:** Actual outcomes are compared with expected effects without forcing a match.
50. **INV416-50:** Learning feedback is submitted to AL-413 and does not silently rewrite action schemas.

## 13. Transient read-only projections

- **`GoalAndAcceptanceProjection`** — Goal request, semantic interpretation, predicates, owner and completion evidence.
- **`CurrentStateAndGapProjection`** — Snapshot of current facts, unknowns, conflicts and unsatisfied goal predicates.
- **`ConstraintAndPriorityProjection`** — Mandatory constraints, preferences, priority provenance and unresolved conflicts.
- **`GoalDecompositionProjection`** — Hierarchical subgoals, milestones, methods, dependencies and acceptance criteria.
- **`ActionSchemaAndAuthorityProjection`** — Action preconditions/effects, capability, role, authorization and consent state.
- **`ResourceAndTemporalFeasibilityProjection`** — Resource inventories, units, capacity, calendars, durations and temporal constraints.
- **`PlanGraphAndConcurrencyProjection`** — Partial-order plan, dependency graph, concurrency and interference checks.
- **`StrategyComparisonProjection`** — Alternatives, costs, risks, robustness, uncertainty and rejected branches.
- **`ExecutionCheckpointAndDeviationProjection`** — Checkpoints, expected evidence, monitoring thresholds, stop conditions and deviations.
- **`PlanHistoryAndLearningFeedbackProjection`** — Immutable plan versions, approvals, outcomes, recovery and AL-413 feedback candidates.

Projections are read-only, time-bounded and derived from versioned source snapshots. They cannot alter source records or authorize action.

## 14. Verdict vocabulary

- `PASS`
- `GOAL_CRITERIA_MISSING`
- `GOAL_SEMANTIC_LOSS`
- `STATE_STALENESS_UNDETECTED`
- `UNKNOWN_AS_SATISFIED`
- `MANDATORY_CONSTRAINT_DROPPED`
- `ACTION_EFFECT_UNGROUNDED`
- `AUTHORIZATION_MISSING`
- `AUTHORIZATION_EXPIRED`
- `AUTHORIZATION_SCOPE_MISMATCH`
- `CONSENT_MISSING`
- `ROLE_COMPETENCE_MISMATCH`
- `EXECUTION_BOUNDARY_BREACH`
- `RESOURCE_UNIT_MISMATCH`
- `RESOURCE_RESERVATION_CONFLICT`
- `DEPENDENCY_CYCLE`
- `DURATION_UNCERTAINTY_HIDDEN`
- `CONCURRENCY_RESOURCE_CONFLICT`
- `CALENDAR_CONSTRAINT_IGNORED`
- `ALTERNATIVES_INCOMPLETE`
- `SAFETY_AS_SOFT_PREFERENCE`
- `ESTIMATE_FALSE_PRECISION`
- `MODEL_DOMAIN_EXCEEDED`
- `RISK_AUTHORITY_COLLAPSE`
- `IRREVERSIBLE_REVIEW_MISSING`
- `NO_ACTION_OPTION_OMITTED`
- `PRECONDITION_UNESTABLISHED`
- `PLAN_INVARIANT_VIOLATION`
- `INTERMEDIATE_STATE_UNCHECKED`
- `SIMULATION_AS_EXECUTION`
- `REACHABILITY_OVERCLAIM`
- `REVERSIBILITY_MISCLASSIFIED`
- `MONITORING_SIGNAL_INVALID`
- `PLAN_HISTORY_OVERWRITTEN`
- `RECOVERY_AUTHORITY_BREACH`
- `FAILURE_EVIDENCE_HIDDEN`
- `RESOURCE_LIMIT_OVERCLAIM`
- `REJECTED_BRANCH_HIDDEN`
- `OUTCOME_FORCED_TO_MODEL`
- `UNAPPROVED_KNOWLEDGE_MUTATION`
- `SELF_AUTHORIZATION`
- `NOT_ASSESSABLE`
- `UNKNOWN`
- `BLOCKED`

A verdict is an audit classification, not a physical action or authority grant.

## 15. Research dossier 115

See `docs/sources/115_GOAL_DIRECTED_PLANNING_STRATEGY_AND_RESOURCE_AWARE_EXECUTION.md`.

Research references temporal/numeric planning and validation of concurrent plans (Fox & Long, PDDL2.1), NASA technical planning, and NASA decision analysis. The literature supports the need to model time/resources and decision criteria; it does not validate AL-416's proposed algorithms or grant execution authority.

## 16. Acceptance criteria

1. Goal intent is translated into explicit, testable target predicates.
2. Current-state evidence is source-linked and time-bounded.
3. Goal difference distinguishes unknown, false, satisfied and conflicting.
4. Mandatory constraints are never silently optimized away.
5. Every action has explicit preconditions, effects and provenance.
6. Capability, authorization and justification are independent.
7. Authorization is contextual, scoped, current and revocable.
8. Resource quantities and temporal constraints are unit-aware.
9. Dependency cycles and concurrency conflicts are detected.
10. Alternatives include information gathering, defer and no-action where relevant.
11. Candidate plans are validated at every intermediate state.
12. Simulation is never represented as actual execution.
13. Irreversible/high-consequence actions require designated human/domain approval.
14. Checkpoints, stop conditions and monitoring evidence are explicit.
15. Replanning creates new versions and preserves history.
16. Actual outcomes are compared with predictions and routed through AL-413 governance.

## 17. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
