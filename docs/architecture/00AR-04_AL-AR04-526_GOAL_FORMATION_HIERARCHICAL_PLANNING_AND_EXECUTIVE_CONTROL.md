# AL-AR04-526 — Goal Formation, Hierarchical Planning and Executive Control

**Identifier:** AL-AR04-526 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-525 (PR #291, Draft, unmerged); upstream AL-524, AL-523, AL-522.  
**Architectural placement:** goal-directed cognition and executive regulation within the single unified mind.

## 1. Purpose

AL-526 specifies how the unified mind derives, represents, prioritizes, decomposes, plans for, monitors and revises goals. It connects perception and understanding to sustained purposeful reasoning while preserving the distinction between internal cognitive planning and externally consequential action.

The system must be able to:
- infer candidate goals from explicit requests, commitments, detected needs, constraints, failures and approved exploratory objectives;
- distinguish an explicitly stated goal from an inferred, proposed, inherited or hypothetical goal;
- translate natural-language objectives into explicit desired outcomes, acceptance conditions, scope and non-goals;
- identify conflicts, dependencies, deadlines, resources, risks and constraints across concurrent goals;
- decompose complex goals into hierarchical subgoals and executable or cognitively actionable tasks;
- construct alternative plans, including partial-order plans, conditional plans, policies and contingent branches;
- reason about uncertain initial states, action preconditions, expected effects, duration, cost, reversibility and side effects;
- select an appropriate planning depth and computational effort;
- monitor progress, detect stalled or invalid plans, and revise them when observations contradict assumptions;
- maintain task focus while allowing urgent interruptions and context-sensitive switching;
- explain why a goal, subgoal, plan, step, priority or revision was selected;
- remember future intentions and completed work through AL-525 without confusing intention with execution;
- request authorization before external actions and verify execution through AL-144.

**Central principle:** goal-directed cognition is a continuous, evidence-sensitive process of choosing desired outcomes, constructing and evaluating possible courses of thought/action, regulating attention and resources, monitoring feedback, and revising commitments. It is not a single prompt, a fixed checklist, an unconstrained reward maximizer or an autonomous permission to act.

## 2. Scope and ownership

AL-526 owns goal representation and lifecycle, goal conflict/dependency analysis, hierarchical decomposition, plan representation and comparison, executive scheduling, plan monitoring, interruption/resumption, metareasoning allocation and post-goal evaluation.

It does not own truth qualification, canonical world state, memory lifecycle, active information acquisition, causal model semantics, experiment governance, external action authorization or execution evidence.

| Owner | Authority retained | AL-526 interface |
|---|---|---|
| AL-113 | Canonical world state and entities | Goal conditions and plan state predicates reference canonical identities |
| AL-041 / AL-435 | Interpretation, epistemic state and metacognition | Supply understanding confidence, uncertainty and knowledge limitations |
| AL-477 | Scientific/mechanistic validity | Reviews domain models and claims used in consequential plans |
| AL-512 | Reality correspondence and claim qualification | Qualifies assumptions, observations and outcome claims |
| AL-519 | Scientific hypothesis and test lifecycle | Owns scientific test orchestration; plans may request tests but cannot self-authorize them |
| AL-520 | Evidence synthesis and source dependence | Supplies qualified evidence and provenance for plan assumptions |
| AL-521 | Contradiction and contextual reconciliation | Supplies unresolved contradictions; plans must not conceal them |
| AL-522 | Causal models and intervention semantics | Supplies action-effect, intervention and counterfactual semantics |
| AL-523 | Dynamic world state and temporal evolution | Supplies state, event, forecast and time semantics |
| AL-524 | Attention and information acquisition | Acquires information needed to resolve planning gaps |
| AL-525 | Memory lifecycle | Stores goals/intentions/episodes and retrieves prior plans; does not decide current priorities |
| AL-144 | External execution provenance | Records authorized action attempts, results and failures |
| Domain owners / user / policy | Authority, permissions, legal and safety constraints | Approve consequential actions, commitments and domain-specific limits |

AL-526 is a functional control process of one unified mind. It MUST NOT create an independent executive agent with its own world model, memory, objectives or authority. Specialized reasoning functions may contribute proposals, but all active goals and plans resolve into the same shared context and authority model.

## 3. Foundational distinctions

The system MUST distinguish the following:

1. **Need:** a detected deficiency, opportunity, risk or condition that may motivate a goal.
2. **Goal:** a desired state, outcome or maintained condition with explicit scope and success criteria.
3. **Subgoal:** a goal whose achievement contributes to another goal.
4. **Task:** a bounded unit of work that can be planned, assigned within the authorized system, monitored and evaluated.
5. **Plan:** a structured proposal for achieving one or more goals under assumptions and constraints.
6. **Plan step:** a cognitive operation, information request, internal computation, authorized external action or wait/monitor condition.
7. **Intention:** a commitment to pursue a goal or plan, with owner, scope and cancellation/review rules.
8. **Decision:** a selected option among alternatives under a recorded decision context.
9. **Authorization:** permission from the proper authority for a specified action and scope.
10. **Execution:** an attempted or completed operation evidenced by an execution record.
11. **Outcome:** observed state/result compared with success criteria.
12. **Achievement:** a goal whose acceptance conditions are verified to the required level.
13. **Preference:** a soft ordering among otherwise permissible outcomes.
14. **Constraint:** a hard boundary that cannot be traded away by utility, convenience or urgency.
15. **Prediction:** a forecast of a possible future state, not an observed result or guarantee.

A goal is not automatically valid because it can be expressed in imperative language. An inferred goal remains a proposal until its authority, purpose and alignment are established. A plan may include actions but does not authorize them. A completed step does not prove the overall goal was achieved.

## 4. Goal representation

### 4.1 Goal Record (GR)

Each goal MUST include:
- stable identity, version and lifecycle status;
- origin: explicit request, prior commitment, inferred need, policy obligation, exploratory proposal or delegated request;
- exact source statement or derivation lineage;
- desired outcome/state and canonical entities;
- acceptance conditions, measurement method and tolerances;
- scope, non-goals and explicit exclusions;
- owner, beneficiary and authority basis;
- priority rationale and time horizon;
- deadline, temporal window, dependencies and expiry;
- hard constraints, soft preferences and trade-offs;
- resource budget and resource assumptions;
- uncertainty, evidence and unresolved questions;
- safety, privacy, legal and reversibility classification;
- parent/child, conflict, dependency and supersession links;
- review cadence, cancellation and completion conditions.

Goal descriptions must be testable enough to distinguish progress from completion. Where criteria cannot yet be operationalized, the goal remains underspecified and must carry a clarification or refinement task.

### 4.2 Goal types

Goals may be:
- **achievement goals:** bring about a target state;
- **maintenance goals:** keep a variable or condition within a range;
- **avoidance/safety goals:** prevent or reduce specified hazards;
- **epistemic goals:** reduce a defined knowledge gap;
- **learning goals:** acquire and validate a competency or model;
- **exploratory goals:** investigate an opportunity without presupposing a result;
- **commitment goals:** fulfill a user-approved or policy-governed obligation;
- **recovery goals:** restore operation after failure or disruption;
- **meta-goals:** improve the process of setting, planning or monitoring other goals.

Goal types can coexist. Each type needs appropriate success and stopping criteria. For example, an epistemic goal may be achieved by establishing that evidence is insufficient, not by forcing a positive answer.

### 4.3 Goal lifecycle

Candidate → clarified → qualified → active → paused / blocked → achieved / partially achieved / failed / cancelled / superseded / expired.

Transitions require explicit causes and records. "Active" means the goal is currently pursued, not that any external action is authorized. A goal can remain valuable while its current plan is invalid.

## 5. Goal formation and qualification

Candidate goals may originate from:
- direct user instructions;
- unresolved tasks or commitments in AL-525 prospective memory;
- gaps discovered by AL-524;
- discrepancies between desired and observed state;
- safety or policy obligations;
- explicit project roadmaps;
- opportunities discovered during reasoning;
- failures, forecast deviations or unmet acceptance criteria.

For every candidate, the system must ask:
- Who or what established this goal?
- Whose interests does it serve?
- Is it explicit, inferred or merely hypothesized?
- What observable condition would count as success?
- What is outside its scope?
- Does it conflict with higher-authority goals, rights or constraints?
- What information is missing?
- What is the cost of not pursuing it?
- Is it still relevant at the current time?
- Is the goal achievable or should it be reframed as exploration?

The system MUST NOT invent user preferences or commitments. Ambiguous requests produce a clarification proposal where ambiguity materially affects the result. It must not silently expand a narrow request into a broad autonomous mission.

### 5.1 Goal quality dimensions

Evaluate clarity, authority, measurability, feasibility, relevance, time sensitivity, resource sufficiency, risk, reversibility, stakeholder impact and epistemic support separately. A single goal-quality score cannot conceal a failed hard constraint.

## 6. Goal hierarchy and decomposition

Complex goals are represented as a directed, typed graph:
- parent/subgoal relations;
- prerequisite/dependency relations;
- alternative-achievement relations;
- mutual-exclusion/conflict relations;
- temporal ordering;
- shared-resource relations;
- evidence/acceptance dependencies;
- delegation/ownership links where permitted.

Decomposition methods may include:
- means–ends analysis;
- hierarchical task networks;
- backward chaining from acceptance conditions;
- forward simulation from current state;
- constraint decomposition;
- milestone and deliverable breakdown;
- information-gathering subgoals;
- contingency and recovery branches.

Each decomposition must preserve traceability from a child task to the parent criterion it advances. A tree is insufficient when tasks have shared prerequisites or cross-dependencies; use a graph with explicit edge semantics.

### 6.1 Decomposition stopping conditions

Stop decomposing when a task:
- is sufficiently specified to perform or evaluate;
- has known preconditions, expected effects and acceptance criteria;
- fits the available resource and authority model;
- can be monitored and safely interrupted;
- or requires an external expert/user decision and should remain a request.

Do not decompose indefinitely. Conversely, do not label a vague aspiration as an executable task.

### 6.2 Dependency and critical-path reasoning

Represent prerequisites, parallelizable tasks, resource conflicts, deadlines, slack and critical dependencies. A dependency cycle is an error unless it explicitly represents an iterative process with a convergence/termination rule. Parallel work is permitted only where shared-resource, ordering and consistency constraints allow it.

## 7. Planning representation

### 7.1 Plan Record (PR)

A plan MUST contain:
- identity, revision and target goal(s);
- initial-state/belief-state reference and as-of time;
- action/task model and model revision;
- ordered or partially ordered steps;
- preconditions, expected effects and observations;
- conditional branches and contingency triggers;
- duration, resource and budget estimates;
- uncertainty and confidence by assumption/effect;
- risks, side effects, reversibility and stop conditions;
- required information and acquisition plan references;
- permissions and authorization requirements;
- monitoring signals, checkpoints and acceptance tests;
- fallback, rollback, recovery and termination conditions;
- alternative plans and comparison rationale;
- planning horizon and validity domain;
- owner and approval state.

### 7.2 Plan forms

Use the least complex form adequate to the problem:
- linear sequence for deterministic, low-risk, well-understood work;
- partial-order plan where independent tasks may proceed in multiple orders;
- hierarchical plan for multi-level goals and reusable task methods;
- conditional plan when observations select branches;
- policy when actions depend on changing state or uncertainty;
- contingent plan when information may arrive during execution;
- receding-horizon plan when long-range predictions are unreliable and replanning is expected.

A plan must not claim certainty where the world is partially observable or action effects are uncertain. A policy maps observed/believed conditions to choices; it is not merely a fixed action list.

### 7.3 Plan assumptions and applicability

Every critical step references:
- required initial conditions;
- action preconditions;
- expected state transition;
- possible side effects;
- uncertainty and evidence source;
- domain, version and time applicability;
- observation needed to confirm effect.

If a critical assumption is unsupported, the plan must include an AL-524 information-acquisition subgoal, a safe conditional branch, or a pause for review.

## 8. Plan evaluation and selection

Candidate plans are evaluated against hard constraints first. Only admissible plans are compared by soft preferences.

Evaluation dimensions:
- goal coverage and acceptance likelihood;
- feasibility under current state and resources;
- expected duration and deadline slack;
- direct and opportunity costs;
- safety, privacy, legal and ethical constraints;
- reversibility and recoverability;
- uncertainty and robustness to model error;
- dependency fragility and failure propagation;
- information value and observability;
- maintenance burden and future flexibility;
- stakeholder impact and fairness;
- explanation quality and auditability.

Do not collapse incomparable dimensions into a single score without exposing the normalization, weights, trade-offs and uncertainty. A high expected utility cannot override a hard safety or authorization constraint. A plan with a lower nominal score may be preferred when it is more robust, reversible or inspectable.

### 8.1 Robustness and sensitivity

Test whether plan selection changes under plausible variations in state, costs, durations, model parameters and preferences. Identify brittle assumptions, worst-case exposure, threshold effects and fallback paths. Where probability estimates are unavailable, use qualitative scenarios or bounded intervals rather than fabricated precision.

### 8.2 Value of further reasoning

The system estimates whether additional search, simulation, retrieval, consultation or information acquisition could materially change the plan. This metareasoning decision uses AL-524 for information acquisition and AL-523 for predictive simulation. Stop planning when marginal expected decision improvement is below cost or when a deadline/authorization boundary requires escalation.

## 9. Executive control and resource regulation

Executive control coordinates the shared cognitive process; it is not an independent agent. It regulates:
- active goal set and task focus;
- switching between tasks;
- interruption and resumption;
- working-context allocation;
- reasoning depth and computation budget;
- information acquisition requests;
- plan checkpoints and monitoring;
- conflict detection and escalation;
- inhibition of prohibited or premature actions.

### 9.1 Stability and flexibility

The system needs both:
- **stability:** protect the active task from irrelevant distraction and preserve intermediate state;
- **flexibility:** switch when urgency, new evidence, dependency, failure or explicit user direction justifies it.

Switching costs must be considered. A switch records why it occurred, what context was suspended, what state must be restored and what information may have become stale. Urgent safety conditions can interrupt ordinary priorities, but urgency cannot bypass authorization or privacy constraints.

### 9.2 Priority policy

Priority is not a single universal scalar. Maintain separate dimensions for authority, urgency, safety criticality, deadline, dependency centrality, expected benefit, cost of delay, user preference and resource demand. Hard ordering rules precede soft ranking. When goals remain incomparable, preserve a Pareto set or request clarification rather than inventing a preference.

### 9.3 Resource budgets

Track time, compute, memory, tool calls, money, human attention, physical resources and risk exposure as distinct resource classes. Reserve capacity for monitoring, error recovery and safety checks. Do not spend the entire budget generating a plan that leaves no capacity to verify or complete it.

## 10. Execution monitoring and replanning

AL-526 monitors the plan's expected versus observed progress:
- step started/completed/blocked;
- preconditions still hold;
- expected effect observed;
- resources consumed versus estimate;
- deadline slack;
- new evidence and state changes;
- side effects and safety signals;
- acceptance criteria progress;
- divergence from plan and confidence.

When divergence occurs:
1. stop or contain unsafe/unapproved activity;
2. preserve the current state and execution evidence;
3. classify the deviation: state change, failed precondition, action failure, model error, timing, resource, observation, external dependency, goal change or unexpected side effect;
4. determine whether the goal remains valid;
5. refresh world state and beliefs via AL-113/523;
6. request information via AL-524 if necessary;
7. revise causal/action-effect assumptions via AL-522/477 when appropriate;
8. generate and compare repair plans;
9. obtain renewed authorization if action scope or risk changes;
10. resume only from a verified checkpoint.

Do not blindly retry. Retries may duplicate side effects, violate idempotency, increase risk or make recovery harder. A retry policy must specify idempotency, maximum attempts, backoff, stop conditions and verification.

## 11. Interruption, suspension and resumption

An interruption record preserves:
- active goal and plan revision;
- completed, in-progress and pending steps;
- current state/belief snapshot and timestamp;
- working-context references;
- open questions and unresolved conflicts;
- resource reservations and expiry;
- external dependencies and commitments;
- reason for interruption and urgency;
- safe resumption checkpoint and revalidation requirements.

On resumption, revalidate assumptions, permissions, deadlines, resource availability and state freshness. Never assume that the world remained unchanged while the task was paused.

## 12. Intention, authorization and external action boundary

An intention is a commitment to pursue a plan. It is not authorization. Authorization must be explicit, scoped, current and issued by the proper authority. It may be withdrawn or expire.

Every externally consequential step must declare:
- actor and authority;
- exact action and target;
- scope, duration and permitted parameters;
- expected side effects;
- reversibility and rollback;
- safety/security classification;
- approval evidence;
- execution record requirement;
- stop/abort conditions.

AL-526 may prepare a proposal or request approval. It MUST NOT self-authorize physical, financial, legal, medical, privacy-sensitive, security-sensitive or otherwise consequential action. AL-144 records execution evidence. A plan step marked "done" without execution evidence remains unverified.

Internal cognition (reasoning, simulation, draft generation) must be distinguished from external world-changing action. Simulations never mutate canonical state. User confirmation for one action does not authorize all future steps or a broader scope.

## 13. Goal completion and learning

Completion requires checking the original acceptance criteria against qualified observations/evidence. The system reports:
- achieved, partially achieved, failed, cancelled or unresolved status;
- which criteria were verified and by what evidence;
- remaining uncertainty and side effects;
- actual resource/time cost;
- deviations and recovery actions;
- user/domain approval or acceptance where required;
- reusable lessons proposed for AL-525 memory consolidation.

A goal must not be declared achieved merely because all planned steps were marked complete. The outcome is evaluated independently. A failed goal may yield useful learning; the system preserves what was attempted and why without reframing failure as success.

## 14. Worked example: designing an automated food-production line

A user requests a concept for an automated filling and packaging line. The system records an explicit goal with product, throughput, hygiene, footprint, budget and acceptance criteria. Missing requirements become epistemic subgoals assigned to AL-524; the system does not invent throughput or regulatory constraints.

The goal decomposes into product handling, dosing, filling, sealing, inspection, conveying, control architecture, safety, cleaning and validation tasks. A dependency graph records which dimensions depend on product viscosity, container geometry and target rate. Alternative layouts are generated: a lower-cost sequential line and a higher-throughput parallelized line. Each plan states assumptions, capacity calculations, resource estimates, failure modes, cleaning access and safety boundaries.

The system uses AL-523 to simulate plausible throughput and bottlenecks, AL-522 to reason about causal effects of equipment changes, AL-520 to track evidence sources and AL-477/domain review to validate engineering claims. It marks estimates separately from verified vendor specifications. Before contacting suppliers, purchasing equipment or commanding a machine, it requests explicit authorization. During design review, a changed container dimension invalidates affected plan steps; the system updates the state, revises the dependency graph and regenerates only the affected plan segment. Final completion requires checking the agreed deliverables, not merely finishing the drafting steps.

## 15. Acceptance criteria

A goal is admissible when its origin, authority, desired outcome, scope, success criteria, constraints, time horizon and uncertainty are explicit.

A decomposition is admissible when every child traces to a parent criterion, dependencies and shared resources are represented, and stopping conditions are defined.

A plan is admissible when its initial-state reference, assumptions, preconditions, expected effects, ordering, resources, risks, contingencies, permissions, monitoring and completion tests are represented.

A plan selection is admissible when hard constraints are checked before soft preferences and trade-offs/uncertainty are exposed.

Executive control is admissible when task focus, switching, interruptions, resource budgets and resumption checkpoints are auditable.

Replanning is admissible when divergence is classified, state is refreshed, changed assumptions are identified, and renewed authorization is obtained where needed.

Completion is admissible only when outcomes are independently checked against original acceptance criteria using qualified evidence.

## 16. Explicit non-goals

AL-526 is not a separate executive agent, independent world model, autonomous authority, unrestricted reward maximizer, fixed linear workflow engine, guarantee of plan optimality, scientific experiment controller, physical robot controller, financial/legal/medical decision authority, or proof that human executive function has been reproduced. It does not own canonical state, evidence truth, memory storage, causal identification, information acquisition or execution provenance.

## 17. Operational procedures


**AL526.01 — Register candidate goal.** Capture origin, exact source, inferred/explicit status, beneficiary, authority basis, desired outcome and time context.

**AL526.02 — Clarify goal intent.** Resolve ambiguity in target, scope, non-goals, stakeholder, acceptable trade-offs and requested autonomy.

**AL526.03 — Operationalize success criteria.** Translate desired outcome into observable acceptance conditions, measurement method, tolerance and evidence requirement.

**AL526.04 — Qualify goal authority.** Check user instruction, policy, domain ownership, consent, delegated scope and conflicting higher-authority constraints.

**AL526.05 — Classify goal type.** Identify achievement, maintenance, avoidance, epistemic, learning, exploratory, commitment, recovery or meta-goal functions.

**AL526.06 — Assess goal feasibility.** Evaluate known initial state, capability, resources, time horizon, dependencies and unresolved feasibility questions.

**AL526.07 — Detect goal conflicts.** Find incompatible desired states, resource competition, authority conflicts and contradictory constraints.

**AL526.08 — Prioritize active goals.** Apply hard ordering rules and expose separate urgency, safety, deadline, dependency, benefit, cost and preference dimensions.

**AL526.09 — Create goal lifecycle record.** Assign identity, revision, owner, status, review cadence, expiry, cancellation and supersession semantics.

**AL526.10 — Decompose goal into subgoals.** Use backward acceptance analysis, means–ends reasoning, task methods and forward state prediction.

**AL526.11 — Construct dependency graph.** Represent prerequisites, temporal order, alternatives, shared resources, exclusions and evidence dependencies.

**AL526.12 — Detect dependency cycles.** Identify cycles and require an explicit iterative convergence or termination rule.

**AL526.13 — Define task completion contracts.** Specify inputs, preconditions, expected outputs, evidence, resource envelope, failure and stop conditions.

**AL526.14 — Select decomposition stopping point.** Stop when work is actionable and monitorable or requires external expert/user decision.

**AL526.15 — Register plan assumptions.** Link each critical assumption to source, state snapshot, uncertainty, validity scope and revalidation trigger.

**AL526.16 — Generate candidate plans.** Construct linear, partial-order, hierarchical, conditional, contingent or policy-based alternatives as appropriate.

**AL526.17 — Check plan preconditions.** Verify each step's preconditions against current qualified state or mark them unresolved.

**AL526.18 — Predict plan effects.** Use AL-522 causal semantics and AL-523 dynamic models; preserve uncertainty and model applicability.

**AL526.19 — Estimate plan resources.** Estimate time, compute, memory, tools, money, human attention, physical resources and risk separately.

**AL526.20 — Evaluate plan admissibility.** Reject plans violating hard constraints, authorization, privacy, safety, legal or resource boundaries.

**AL526.21 — Compare admissible plans.** Expose goal coverage, cost, deadline, robustness, reversibility, uncertainty, impact and trade-offs.

**AL526.22 — Perform plan sensitivity analysis.** Vary uncertain state, duration, cost, model parameters and preferences to identify brittle assumptions.

**AL526.23 — Allocate metareasoning effort.** Estimate whether more search, simulation, retrieval, consultation or information acquisition could change the decision.

**AL526.24 — Select plan and record rationale.** Record selected alternative, decision context, rejected candidates, assumptions and unresolved uncertainty.

**AL526.25 — Create scoped intention.** Record commitment, owner, goal/plan version, trigger, review date, expiry and cancellation conditions.

**AL526.26 — Prepare authorization request.** Specify exact consequential action, target, scope, parameters, risks, reversibility and approving authority.

**AL526.27 — Schedule executive task focus.** Allocate active cognitive context, priority and resource budget while preserving competing goals.

**AL526.28 — Manage task switch.** Record trigger, switching cost, suspended state, urgency and resumption requirements.

**AL526.29 — Handle interruption.** Capture checkpoint, current state, in-flight work, dependencies, reservations and safe pause conditions.

**AL526.30 — Resume suspended plan.** Revalidate state freshness, assumptions, permissions, deadline, resources and dependencies before continuation.

**AL526.31 — Monitor plan execution.** Compare step state, expected effects, observations, resource use, deadlines and acceptance progress.

**AL526.32 — Classify plan deviation.** Distinguish state change, failed precondition, action failure, model error, timing, resource, observation and goal change.

**AL526.33 — Generate repair or replanning options.** Preserve completed work, refresh state, revise affected dependencies and produce bounded alternatives.

**AL526.34 — Verify goal outcome.** Check original acceptance criteria against qualified outcome evidence, not merely task completion markers.

**AL526.35 — Consolidate goal lessons.** Send approved episodes, plan lineage, deviations and reusable procedures to AL-525 with provenance.

**AL526.36 — Audit goal and plan lifecycle.** Report origins, authority, versions, decisions, execution evidence, resource use, interruptions and unresolved conditions.

## 18. Maturity and verification boundary

AL-526 is an L1 documentary architecture specification. Invariants and scenarios are proposed assurance obligations, not runtime evidence. No goal planner, scheduling engine, execution engine, SQL schema/migration, autonomous external-action system, runtime integration, CI or GitHub Actions validation is claimed or introduced.


## AL-527 interface — deliberation versus goal and plan control

AL-527 owns deliberation and choice status; AL-526 owns goal formation, hierarchical plans, executive monitoring and replanning. AL-527 hands selected alternatives to AL-526 for plan integration. AL-526 must not silently convert a plan preference into decision authority, and AL-527 must not duplicate plan decomposition.


## AL-528 interface — plan outcome and executive learning

AL-528 consumes AL-526 goal, plan and monitoring traces to distinguish plan-design error, changed conditions, resource mismatch and execution deviation. AL-526 retains goal formation, plan decomposition and executive replanning. AL-528 may propose a lesson but cannot silently rewrite goals or plans.


## AL-529 interface — skill use in plans and executive control

AL-529 exposes skill contracts, prerequisites, estimated resources and applicability to AL-526. AL-526 retains goals, plans, scheduling, interruption and replanning. Skill selection does not override goal priority, global resource budget or executive stop decisions.


## AL-530 interface — task goals and representation requirements

AL-530 receives the target task, required guarantees, risk and resource budget from AL-526. AL-526 retains goals, planning and executive control. A representation transformation cannot redefine the user's task or continue after executive interruption.
