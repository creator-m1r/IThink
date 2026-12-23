# AL-AR04-272-34 — Recursive Problem Decomposition, Hierarchical Planning and Goal-Directed Reasoning

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26–33  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/authority; AL-073 skill registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 causal/latent explanation comparison; AL-164 dynamic latent-state reconstruction; AL-272-27 capability gaps; AL-272-28 learning paths; AL-272-30 verification; AL-272-31 regression memory; AL-272-32 transfer; AL-272-33 schema induction/composition  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed goal-directed planning capability that transforms a high-level objective into a revisable hierarchy of subgoals, tasks, operations and verification obligations. The planner must determine what must be true, what actions or knowledge can make it true, which dependencies constrain the order, what is unknown, and how progress or new evidence changes the plan.

The planner must not assume that every task can be decomposed using existing skills. It must identify capability gaps, request knowledge acquisition or schema induction where appropriate, and preserve explicit unknowns rather than fabricate missing steps.

The output is a **plan proposal**, not an execution authorization. Each plan is a versioned, auditable object with goal semantics, decomposition lineage, dependency constraints, preconditions, predicted effects, alternatives, risk/authority limits, evidence and acceptance tests.

## 2. Research basis and design implications

1. **Hierarchical Task Network (HTN) planning** distinguishes abstract tasks from primitive actions and recursively refines compound tasks using decomposition methods. The final plan must satisfy the refinement hierarchy and primitive action applicability. Partial-order task networks permit ordering constraints without imposing an unnecessary total sequence. Bercher, Alford & Höller, *The 2023 International Planning Competition*: https://onlinelibrary.wiley.com/doi/10.1002/aaai.12169.
2. **HTN search and heuristic guidance** show how abstract tasks can be decomposed into subtasks while search heuristics guide method selection. Heuristic preference is not a correctness proof. IJCAI 2019, *On Guiding Search in HTN Planning with Classical Planning Heuristics*: https://ijcai.org/Proceedings/2019/857.
3. **Goal reasoning as multilevel planning** treats goal selection and planning at multiple abstraction levels as interconnected planning activity rather than an isolated goal module. Paredes & Ruml, *Goal Reasoning as Multilevel Planning*: https://www.cs.unh.edu/~ruml/papers/goal-reasoning-icaps17-ws.pdf.
4. **Hierarchical planning with foresight and reconsideration** supports monitoring belief/state during execution and selectively replanning when observations invalidate assumptions or reveal better opportunities. Levinh, Kaelbling, Lozano-Pérez & Stilman, *Foresight and Reconsideration in Hierarchical Planning and Execution*: https://repository.gatech.edu/bitstreams/86f0c1bf-6624-4e8b-9062-5639a5140070/download.
5. **Partial-order hierarchical planning** distinguishes necessary ordering constraints from arbitrary total ordering; ordering, before-conditions and between-conditions constrain valid refinements. ICAPS HPlan 2024 proceedings: https://icaps24.icaps-conference.org/program/workshops/hplan/HPlanProceedings-2024.pdf.
6. **Hierarchical problem decomposition and human decision-making** describes decomposition of long-horizon problems into goals and smaller planning problems, while strategy discovery itself can be decomposed into goal-selection and path-planning subproblems. *Improving Human Decision-making by Discovering Efficient Strategies for Hierarchical Planning*: https://link.springer.com/article/10.1007/s42113-022-00128-3.
7. HTN formalism has important theoretical distinctions: total-order and partial-order variants differ in expressiveness and decidability properties under specific assumptions. The planner must report search/model limits rather than imply unbounded completeness. IPC-2023 discussion above and Erol, Hendler & Nau formalism references cited therein.

These publications motivate the planning representation and control principles. They do not prove IThink's implementation, correctness or general intelligence.

## 3. Scope and non-goals

### 3.1 In scope
- formalize user/system objective as a typed goal specification;
- distinguish goal, subgoal, task, operation, skill, method and primitive action;
- recursively decompose goals and compound tasks;
- represent AND/OR alternatives and partial-order dependencies;
- derive preconditions, effects, invariants and acceptance conditions;
- identify missing knowledge, capability, resources, permissions and evidence;
- select existing algorithm schemas/components under AL-272-33;
- generate bounded plan alternatives;
- estimate feasibility, uncertainty, cost/risk and resource constraints as separate dimensions;
- monitor observed state and plan assumptions;
- selectively replan while preserving prior plan versions;
- verify goal satisfaction and explain why the plan is considered complete or blocked.

### 3.2 Out of scope
- autonomous execution or actuation;
- changing permissions or bypassing human approval;
- assuming natural-language goals are unambiguous;
- equating a plausible plan with an executable plan;
- treating heuristic ranking as proof of feasibility or optimality;
- changing canonical skills/algorithms or world-model facts;
- creating hidden subgoals that alter user intent without disclosure;
- forcing all tasks into a tree when they require a graph, shared subproblem or cyclic process.

## 4. Canonical ownership

AL-272-34 coordinates but does not replace:
- AL-050 evidence/provenance;
- AL-071 applicability, authority and guardrails;
- AL-073 skill registry and competency promotion;
- AL-107 uncertainty and abstention;
- AL-113 entity/relation/world-state identities;
- AL-121 composition contracts;
- AL-122 causal/latent explanation comparison;
- AL-164 dynamic state reconstruction;
- AL-272-27 capability coverage and gap detection;
- AL-272-28 acquisition planning;
- AL-272-30 verification/counterexamples;
- AL-272-31 regression memory;
- AL-272-32 cross-domain transfer;
- AL-272-33 schema induction and composition.

Task-network and plan records are logical projections. Inspect existing storage before proposing migrations; do not create duplicate canonical registries.

## 5. Formal planning model

A planning problem is represented as:

**P = (G, S₀, T, A, M, C, R, U, H)**

Where:
- G — goal specification and satisfaction predicates;
- S₀ — current state/belief snapshot with provenance and uncertainty;
- T — abstract and primitive task definitions;
- A — candidate primitive operations/actions with preconditions/effects;
- M — decomposition methods and applicability conditions;
- C — ordering, semantic, causal, resource and authority constraints;
- R — resource and risk bounds;
- U — unknowns, unresolved assumptions and uncertainty;
- H — human authority/approval requirements.

This is a conceptual interface, not a claim that the repository already contains this exact data structure.

A plan candidate is a versioned task network containing task identities, partial-order relations, method selections, bindings, causal/dependency links, preconditions, predicted effects, unresolved items and verification obligations.

## 6. Goal semantics and intent preservation

### 6.1 Goal record
Each goal must capture:
- immutable goal ID and revision;
- source request/source span;
- author/authority;
- desired outcome as predicates or explicit qualitative acceptance conditions;
- scope and non-goals;
- affected entities and domain;
- temporal horizon/deadline if supplied;
- quality constraints;
- safety/legal/ethical constraints;
- required evidence and verification method;
- assumptions and unknowns;
- ambiguity/conflict status;
- approval state.

### 6.2 Goal types
- STATE_GOAL: make specified state predicates true.
- MAINTENANCE_GOAL: keep predicates within a safe envelope over time.
- ACHIEVEMENT_GOAL: reach a terminal condition.
- KNOWLEDGE_GOAL: resolve a specified uncertainty or obtain evidence.
- CAPABILITY_GOAL: acquire and verify a competency.
- OPTIMIZATION_GOAL: improve an objective under constraints.
- EXPLANATION_GOAL: produce a supported explanation.
- COMPARISON_GOAL: evaluate alternatives against criteria.
- NEGATIVE_GOAL: prevent or avoid specified states/actions.
- COMPOUND_GOAL: explicit combination of multiple goal predicates.

Do not silently convert a knowledge goal into a real-world action goal, or an optimization goal into a single scalar objective.

### 6.3 Intent preservation
Every generated subgoal must link to:
- parent goal;
- contribution rationale;
- whether it is logically necessary, a method prerequisite, a risk control or optional improvement;
- evidence/contract that justifies its inclusion;
- effect on scope and resources.

Optional subgoals must be labeled optional. Any subgoal that materially expands scope requires human clarification/approval.

## 7. Goal analysis and readiness

Classify goal intake:
- WELL_SPECIFIED;
- AMBIGUOUS;
- UNDER_SPECIFIED;
- INTERNALLY_CONFLICTING;
- UNSAFE_OR_UNAUTHORIZED;
- INFEASIBLE_UNDER_KNOWN_CONSTRAINTS;
- MISSING_DOMAIN_CONTEXT;
- NEEDS_HUMAN_CLARIFICATION;
- READY_FOR_DECOMPOSITION.

A goal is ready only when its intended outcome, scope, authority and minimum acceptance conditions are sufficiently clear for the proposed planning level. Missing details may remain explicit if they do not invalidate safe planning.

The planner must ask the smallest necessary clarification question when a critical ambiguity cannot be represented safely as an unresolved parameter.

## 8. State and belief representation

Current state is not assumed to be perfectly known. Each relevant predicate/value includes:
- value or candidate value set;
- source and timestamp;
- confidence/uncertainty representation;
- validity interval/freshness;
- observation versus inference label;
- dependency/derivation lineage;
- contradictions;
- required refresh condition.

Distinguish:
- observed true;
- observed false;
- inferred;
- assumed;
- unknown;
- stale;
- conflicting;
- not applicable.

Absence of evidence is not evidence of falsehood. Stale state must not satisfy a freshness-sensitive precondition without revalidation.

## 9. Decomposition model

### 9.1 Task classes
- ABSTRACT_TASK: requires further refinement.
- PRIMITIVE_TASK: has an operation/action implementation.
- KNOWLEDGE_TASK: obtains or validates information.
- DECISION_TASK: selects among alternatives under criteria.
- REVIEW_TASK: requires human/expert judgment.
- RESOURCE_TASK: obtains or allocates an allowed resource.
- WAIT/OBSERVATION_TASK: waits for condition or obtains a new observation.
- ABSTENTION_TASK: stops or defers due to uncertainty/authority.

### 9.2 Decomposition method
A method contains:
- method ID/revision;
- parent task/goal type;
- applicability conditions;
- ordered or partially ordered subtask network;
- variable bindings;
- invariants and constraints;
- expected effects;
- resource/risk envelope;
- failure/exception conditions;
- evidence lineage;
- verification obligations;
- method selection rationale.

### 9.3 Recursive refinement
A compound task may be refined only by an applicable method. Refinement replaces the parent task with child tasks while preserving inherited ordering and dependency constraints. The parent remains in immutable lineage as the abstraction being refined.

Each refinement must preserve:
- parent intent;
- necessary conditions;
- scope;
- authority restrictions;
- acceptance obligations;
- unresolved assumptions.

If no method is applicable, do not invent a primitive action. Create a capability/knowledge gap and route to AL-272-27/28 or AL-272-33 as appropriate.

### 9.4 Termination of decomposition
Recursion must be bounded by:
- maximum depth/expansion budget;
- repeated-state and repeated-subproblem detection;
- cycle detection;
- no-progress detection;
- resource/time budget;
- explicit primitive-task criterion;
- human review thresholds.

A depth limit reached is PLAN_INCOMPLETE, not proof that no solution exists.

## 10. AND/OR task networks and partial order

### 10.1 AND decomposition
All required child tasks must be satisfied. The parent is complete only if the AND acceptance predicate is true.

### 10.2 OR decomposition
One or more alternative methods may satisfy the parent. Each alternative retains its own preconditions, resource profile, risk and evidence.

### 10.3 Partial order
Represent only necessary precedence constraints. Do not serialize independent tasks merely for convenience. Constraints include:
- BEFORE;
- AFTER;
- MUTUALLY_EXCLUSIVE;
- STARTS_AFTER;
- FINISHES_BEFORE;
- OVERLAPS_ALLOWED;
- REQUIRES_STATE;
- CAUSAL_DEPENDENCY;
- RESOURCE_EXCLUSION;
- HUMAN_APPROVAL_BEFORE.

Check the precedence graph for cycles. A cycle is either a genuine iterative/feedback structure with explicit semantics or an invalid plan graph; it must not be silently linearized.

### 10.4 Shared subproblems
A subproblem may contribute to multiple goals. Preserve one canonical task identity with multiple parent links only when its semantics, state and completion criteria are genuinely shared. Otherwise create distinct instances. Shared completion cannot be assumed if context-specific preconditions differ.

## 11. Preconditions, effects and causal support

Every primitive operation and decomposition method must specify:
- preconditions;
- positive and negative effects;
- invariants;
- state variables read/written;
- side effects;
- causal support links;
- potential threats to earlier conditions;
- observation needed to confirm effects;
- failure and rollback/compensation behavior.

A plan must detect when an intervening task can invalidate a condition needed by a later task. Add an ordering constraint, protection condition, re-observation or alternative method. Do not assume that planned effects actually occurred.

## 12. Capability and knowledge gap routing

When a task cannot be refined or no suitable primitive operation exists:
1. classify the gap: missing fact, missing algorithm, missing skill, missing resource, missing permission, missing domain model, missing observation, unresolved contract, unknown risk or infeasible requirement;
2. query AL-272-27 capability coverage;
3. query AL-272-28 governed acquisition paths;
4. query AL-272-33 schema induction/composition if existing algorithm instances may support a new schema;
5. query AL-272-32 for candidate cross-domain transfer, without assuming transfer validity;
6. create explicit dependency from the blocked task to the acquisition/verification outcome;
7. preserve plan alternatives that do not depend on the missing capability;
8. abstain or ask for human input if the gap is critical.

Acquisition completion does not automatically make a competency executable. Evidence, implementation, verification, applicability and AL-073 promotion remain separate.

## 13. Plan generation and alternatives

### 13.1 Candidate generation
1. Validate goal readiness and authority.
2. Capture state/belief snapshot.
3. Select abstraction level.
4. Retrieve relevant decomposition methods and algorithm schemas.
5. Construct root task network.
6. Generate applicable AND/OR refinements.
7. propagate preconditions, effects, constraints and dependencies;
8. expose unresolved holes and missing knowledge;
9. detect cycles, dead ends and contradictory branches;
10. construct primitive action candidates where permitted;
11. produce candidate plan alternatives;
12. generate verification and monitoring obligations.

### 13.2 Alternative preservation
Retain alternatives when they differ materially in:
- assumptions;
- method/decomposition;
- dependencies;
- risk;
- resource requirements;
- evidence quality;
- reversibility;
- expected information gain;
- human involvement.

Do not collapse distinct plans into one opaque score. Ranking may use declared criteria, but critical constraints remain hard constraints.

### 13.3 Feasibility categories
- FEASIBLE_WITHIN_MODEL;
- CONDITIONALLY_FEASIBLE;
- FEASIBILITY_UNKNOWN;
- BLOCKED_BY_CAPABILITY;
- BLOCKED_BY_RESOURCE;
- BLOCKED_BY_AUTHORITY;
- BLOCKED_BY_CONTRADICTION;
- INFEASIBLE_UNDER_DECLARED_MODEL;
- SEARCH_INCOMPLETE.

Infeasibility claims are bounded by model completeness, search space and solver limits.

## 14. Plan selection and trade-offs

Evaluate independently:
- goal coverage;
- precondition satisfaction;
- evidence strength;
- dependency depth;
- uncertainty;
- resource use;
- elapsed time;
- risk;
- reversibility;
- observability;
- human oversight burden;
- robustness to state change;
- expected information gain.

Hard safety, authority and goal constraints cannot be traded away for speed or score. Missing dimensions remain unknown. User priorities take precedence over inferred preferences; material trade-offs must be explained.

## 15. Plan verification

Before a plan is marked verified within a model:
- all required goals have acceptance predicates;
- all primitive actions have applicable preconditions;
- all abstract tasks are refined or explicitly unresolved;
- partial-order constraints are consistent;
- causal support links are protected;
- effects and side effects are modeled;
- resource bounds are checked;
- risk/authority gates are satisfied;
- termination/loop conditions are explicit;
- end-to-end goal reachability is checked;
- exceptions and failure branches are included;
- required observations/verification actions are present.

Delegate formal properties and counterexample work to AL-272-30. A plan that is only structurally well-formed is not necessarily executable or correct.

## 16. Monitoring and state change

For any approved execution workflow (outside this specification), monitoring records must compare actual observations against:
- expected intermediate state;
- preconditions of upcoming tasks;
- causal support links;
- resource budgets;
- deadlines;
- safety envelopes;
- goal predicates;
- uncertainty thresholds.

Observation freshness and source authority are checked. Predicted effects are never substituted for observed outcomes where the task requires confirmation.

## 17. Replanning and reconsideration

Trigger selective replanning when:
- an expected effect is not observed;
- a precondition becomes false or stale;
- new evidence changes a key assumption;
- a counterexample invalidates a method;
- a resource becomes unavailable;
- a dependency is delayed or blocked;
- risk/authority state changes;
- a better alternative becomes available within user-approved scope;
- a subgoal is achieved by an unexpected route;
- goal interpretation is revised by the user.

Replanning procedure:
1. freeze the current plan revision and observed execution/evidence state;
2. identify affected tasks and downstream dependencies;
3. determine whether local repair is sufficient;
4. preserve unaffected verified subplans where assumptions remain valid;
5. regenerate affected alternatives;
6. compare new plan with original and explain changed assumptions;
7. reverify impacted contracts, ordering, safety and goal reachability;
8. invalidate any approval whose bound hashes/scope changed;
9. request new approval when required;
10. preserve old and new plan versions with causal link.

Do not silently rewrite an in-progress plan or erase a failed branch.

## 18. Goal reconsideration and priority governance

Goal reconsideration is distinct from task replanning. The system may identify:
- goal achieved;
- goal no longer relevant;
- goal conflicts with a higher-authority constraint;
- goal superseded by explicit user revision;
- goal blocked pending new information;
- goal priority trade-off requiring user decision.

The planner may propose reprioritization but cannot alter user goals or silently introduce its own objective. When goals conflict, preserve the conflict and request a decision unless an explicit authority rule resolves it.

## 19. Failure, recovery and abstention

Failure classes:
- GOAL_AMBIGUITY;
- METHOD_NOT_APPLICABLE;
- NO_DECOMPOSITION_METHOD;
- RECURSION_LIMIT;
- CYCLE_DETECTED;
- DEAD_END;
- PRECONDITION_UNSATISFIED;
- CAUSAL_LINK_THREAT;
- STATE_STALE;
- RESOURCE_SHORTFALL;
- AUTHORITY_MISSING;
- CONTRACT_INCOMPATIBLE;
- GOAL_CONFLICT;
- VERIFICATION_FAILURE;
- OBSERVATION_MISMATCH;
- SEARCH_LIMIT;
- UNKNOWN_FAILURE.

Recovery must be bounded and auditable. A failed task may be retried only if retry conditions, idempotency, side effects and retry budget are specified. Otherwise escalate, replan or abstain.

Abstention is a valid result when a critical unknown, risk, authority gap or contradiction prevents responsible planning.

## 20. Plan explanation and user interface contract

Every plan report should expose:
- original goal and interpreted acceptance conditions;
- decomposition tree/network;
- AND/OR choices;
- partial-order dependencies;
- selected method and alternatives;
- primitive operations and required competencies;
- missing knowledge/resources/permissions;
- assumptions and uncertainty;
- risks and reversibility;
- verification checkpoints;
- estimated resource/time ranges and basis;
- blockers and human decisions;
- what is known versus merely predicted;
- why the planner stopped or abstained.

The explanation must be reconstructible from the plan record; it cannot be a post-hoc narrative inconsistent with the selected plan.

## 21. Result states

- INTAKE;
- GOAL_CLARIFICATION_REQUIRED;
- GOAL_CONFLICT_REVIEW;
- READY_FOR_DECOMPOSITION;
- DECOMPOSITION_IN_PROGRESS;
- PLAN_CANDIDATES_AVAILABLE;
- PLAN_VERIFICATION_PENDING;
- VERIFIED_WITHIN_MODEL;
- CONDITIONALLY_FEASIBLE;
- FEASIBILITY_UNKNOWN;
- PLAN_INCOMPLETE;
- BLOCKED_BY_CAPABILITY;
- BLOCKED_BY_RESOURCE;
- BLOCKED_BY_AUTHORITY;
- BLOCKED_BY_CONTRADICTION;
- REPLANNING_REQUIRED;
- REPLAN_CANDIDATES_AVAILABLE;
- GOAL_ACHIEVED_WITH_EVIDENCE;
- GOAL_NOT_ACHIEVED;
- ABSTAINED;
- SUPERSEDED.

No status implies permission to execute.

## 22. Procedures

### AL272-34-01 — Goal intake and source pinning
Capture original request, source span, author, authority and immutable revision.

### AL272-34-02 — Goal semantic extraction
Extract desired predicates, outcomes, scope, non-goals, constraints and acceptance criteria.

### AL272-34-03 — Goal ambiguity analysis
Detect ambiguity, missing quantifiers, undefined terms, conflicting constraints and underspecified thresholds.

### AL272-34-04 — Minimal clarification selection
Ask only the critical question needed to resolve unsafe or plan-invalid ambiguity.

### AL272-34-05 — Goal type classification
Classify state, maintenance, achievement, knowledge, capability, optimization, explanation, comparison, negative or compound goal.

### AL272-34-06 — Goal conflict analysis
Compare goal predicates and constraints; preserve unresolved conflicts for human decision.

### AL272-34-07 — Current-state snapshot
Construct provenance-linked state/belief snapshot with freshness and uncertainty.

### AL272-34-08 — Planning abstraction selection
Choose the coarsest abstraction that preserves decision-relevant constraints and required explanation.

### AL272-34-09 — Root task construction
Create root abstract task linked to goal acceptance predicates.

### AL272-34-10 — Decomposition method retrieval
Retrieve methods by typed task identity, applicability, evidence and revision.

### AL272-34-11 — Method applicability check
Evaluate method preconditions, domain, assumptions, resource and authority constraints.

### AL272-34-12 — Recursive task refinement
Replace compound task with child task network while preserving inherited constraints and lineage.

### AL272-34-13 — AND/OR structure construction
Represent required subtasks and alternative methods without conflating them.

### AL272-34-14 — Partial-order constraint derivation
Derive only required ordering and temporal constraints; retain concurrency where valid.

### AL272-34-15 — Shared subproblem detection
Identify reusable subproblems and distinguish genuine shared identity from context-specific duplicates.

### AL272-34-16 — Dependency and causal-link construction
Connect task outputs, state conditions and downstream requirements.

### AL272-34-17 — Threat and interference detection
Detect tasks that invalidate preconditions, causal links, shared state or resource availability.

### AL272-34-18 — Primitive operation binding
Bind leaf tasks to eligible operations/skills and exact versions.

### AL272-34-19 — Capability gap classification
Classify missing knowledge, algorithm, skill, resource, permission, observation, model or evidence.

### AL272-34-20 — Acquisition and synthesis routing
Route gaps to AL-272-27/28/32/33 while preserving dependency and authorization boundaries.

### AL272-34-21 — Recursion and cycle control
Detect repeated states, cycles, no-progress refinements and expansion-budget exhaustion.

### AL272-34-22 — Plan alternative generation
Generate distinct valid method/decomposition alternatives.

### AL272-34-23 — Multidimensional plan assessment
Evaluate goal coverage, evidence, uncertainty, resources, risk, reversibility and observability separately.

### AL272-34-24 — Plan candidate verification
Generate and check structural, precondition, causal, resource, termination and end-to-end obligations.

### AL272-34-25 — Plan explanation construction
Produce a traceable explanation of selected methods, dependencies, alternatives and unknowns.

### AL272-34-26 — Human approval packaging
Bind review request to exact plan, scope, environment, assumptions and artifact hashes.

### AL272-34-27 — State-change monitoring
Compare new observations with expected states and upcoming task preconditions.

### AL272-34-28 — Selective replanning
Regenerate only affected plan regions when unaffected subplans remain valid.

### AL272-34-29 — Goal reconsideration proposal
Propose goal completion, suspension, reprioritization or supersession without changing user intent autonomously.

### AL272-34-30 — Failure and recovery handling
Classify failure, assess retry safety/idempotency and route to recovery, replan or abstention.

### AL272-34-31 — Plan version and approval invalidation
Preserve immutable revisions and invalidate stale approval after relevant changes.

### AL272-34-32 — Goal achievement verification
Verify acceptance predicates from admissible evidence and distinguish achieved, partially achieved and unknown.

### AL272-34-33 — Planning completeness audit
Check that unresolved abstract tasks, assumptions, dependencies and verification obligations are disclosed.

### AL272-34-34 — Independent plan reconstruction
Reconstruct high-risk plan from goal and canonical models, recording shared assumptions and tool dependencies.

## 23. Invariants

1. Original goal text and provenance are preserved.
2. Goal revisions are immutable.
3. Interpreted acceptance predicates are explicit.
4. Scope and non-goals are explicit.
5. Materially ambiguous goals are not silently guessed.
6. Generated subgoals link to parent and rationale.
7. Optional improvements are labeled optional.
8. User intent cannot be silently expanded.
9. Goal and task identities are distinct.
10. Abstract and primitive tasks are distinct.
11. Every decomposition method has applicability conditions.
12. Refinement preserves parent intent and constraints.
13. Every child task has parent lineage.
14. No method is applied outside its applicability envelope.
15. No primitive operation is invented to fill a missing capability.
16. AND and OR semantics remain distinct.
17. Partial-order constraints are explicit.
18. Unnecessary total ordering is not imposed.
19. Cycles are detected and classified.
20. Shared subproblems retain identity only when semantics match.
21. State observations include provenance and freshness.
22. Observed, inferred, assumed and unknown states are distinct.
23. Stale facts cannot satisfy freshness-sensitive preconditions.
24. Every primitive task has preconditions/effects or explicit unknowns.
25. Causal support threats are analyzed.
26. Predicted effects are not treated as observed outcomes.
27. Capability gaps route to canonical acquisition/coverage systems.
28. Acquisition does not automatically promote a skill.
29. Decomposition recursion is resource-bounded.
30. Search exhaustion is not proof of infeasibility.
31. Alternative methods remain visible.
32. Heuristic ranking does not override hard constraints.
33. Resource, risk, uncertainty and evidence are separate dimensions.
34. Goal satisfaction is defined before planning.
35. Plan verification is distinct from plan execution.
36. Plan verification is distinct from execution authorization.
37. Every plan candidate is immutable/versioned.
38. Every plan has an end-to-end goal link.
39. Every plan has explicit unresolved assumptions.
40. Replanning preserves old plan and failure history.
41. Unaffected subplans are retained only if assumptions remain valid.
42. Approval binds exact plan and scope.
43. Changed artifacts invalidate relevant approval.
44. Goal reprioritization requires user/authority decision.
45. Retry requires idempotency/side-effect analysis.
46. Abstention is a valid outcome.
47. Critical unknowns cannot be hidden by aggregate scores.
48. Human explanation is generated from plan records.
49. Goal achievement requires admissible evidence.
50. Partial achievement is not labeled complete.
51. AL-050 remains provenance owner.
52. AL-071 remains authority/applicability owner.
53. AL-073 remains competency promotion owner.
54. AL-113 remains world-model identity owner.
55. AL-121 remains composition contract owner.
56. AL-272-30 remains verification owner.
57. AL-272-33 remains schema synthesis owner.
58. No autonomous execution, actuation, deployment or permission change is authorized.
59. No hidden self-generated goal may supersede user goals.
60. Every claim of completeness is bounded by model/search limits.

## 24. Acceptance criteria

- Goal intake preserves source, intent, scope and acceptance predicates.
- Ambiguity/conflict is explicitly handled.
- State snapshot distinguishes observation, inference, assumption and unknown.
- Recursive decomposition preserves lineage and inherited constraints.
- AND/OR and partial-order semantics are correctly represented.
- Preconditions, effects and causal threats are checked.
- Capability gaps route to existing canonical processes.
- Cycles, recursion limits and no-progress states are detected.
- Alternatives and trade-offs remain inspectable.
- Plan verification and authorization remain separate.
- Replanning preserves immutable history and invalidates stale approval.
- Goal achievement is evidence-based.
- EXP-158 is executed before implementation is described as validated.

## 25. Open implementation questions

1. Which existing task/operation schema can represent partial-order networks and shared subproblems?
2. Which current world-model snapshot contract should pin S₀ and state freshness?
3. Which AL-121 structures represent causal support and threat protection?
4. Which search strategy is appropriate for bounded AND/OR refinement on constrained hardware?
5. How should the system persist alternative plan branches without duplicating shared nodes?
6. Which planner properties can be checked with existing AL-272-30 verifiers?
7. How are resource bounds propagated through nested/parallel task networks?
8. Which events invalidate plan approvals and downstream assumptions?
9. How are execution observations imported without confusing proposed and actual actions?
10. Which human roles authorize high-risk plans in each domain?

Inspect actual SQL and PHP/C++ implementations before designing migrations. No implementation interface is claimed to exist until verified.

## 26. References

- Bercher, P., Alford, R., Höller, D. (2023). *The 2023 International Planning Competition*. https://onlinelibrary.wiley.com/doi/10.1002/aaai.12169
- *On Guiding Search in HTN Planning with Classical Planning Heuristics*. IJCAI 2019. https://ijcai.org/Proceedings/2019/857
- Paredes, A., Ruml, W. *Goal Reasoning as Multilevel Planning*. https://www.cs.unh.edu/~ruml/papers/goal-reasoning-icaps17-ws.pdf
- Levinh, M., Kaelbling, L. P., Lozano-Pérez, T., Stilman, M. *Foresight and Reconsideration in Hierarchical Planning and Execution*. https://repository.gatech.edu/bitstreams/86f0c1bf-6624-4e8b-9062-5639a5140070/download
- *Proceedings of the 7th ICAPS Workshop on Hierarchical Planning (HPlan 2024)*. https://icaps24.icaps-conference.org/program/workshops/hplan/HPlanProceedings-2024.pdf
- *Improving Human Decision-making by Discovering Efficient Strategies for Hierarchical Planning*. https://link.springer.com/article/10.1007/s42113-022-00128-3

The literature supports specific planning formalisms and methods; it does not certify IThink's implementation or imply that a generated plan is safe to execute.
