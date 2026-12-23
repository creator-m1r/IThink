# AL-AR04-420 — Executive Control, Cognitive Coordination & Unified Reasoning Orchestration

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-419 · **Research dossier:** 119 · **Validation plan:** EXP-333 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime orchestrator, module registry implementation, SQL migration or empirical cognitive validation is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-420 defines the executive coordination layer that turns a cognitive demand into a governed workflow of specialized reasoning processes, coordinates their execution, maintains shared intermediate reasoning state, detects impasses and disagreement, directs verification, integrates results and determines when to continue, stop, abstain or request human review.

The orchestrator is not a monolithic reasoner and is not the owner of all cognition. It coordinates specialist processes through explicit contracts. Its decisions are themselves auditable and subject to resource, scope, provenance, privacy and authority constraints.

## 2. Architectural ownership and non-duplication

- **AL-414:** semantic understanding and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** goal-directed planning, resource-aware plans and CAN/MAY/SHOULD checks.
- **AL-417:** perception/action feedback, observation reconciliation and execution supervision.
- **AL-418:** episodic memory, consolidation and temporal world model.
- **AL-419:** working memory, attention allocation, task switching and context restoration.
- **AL-420:** executive coordination, cognitive workflow construction, specialist dispatch, intermediate result integration, impasse management, disagreement handling, verification orchestration and final completeness audit.
- **AL-413:** durable knowledge and policy governance.
- **AL-386:** designated risk acceptance and operational authority.

AL-420 owns workflow coordination, not the specialist algorithms it invokes. It must not clone or silently mutate the state owned by AL-419, promote knowledge without AL-413, bypass AL-416 authorization gates or directly actuate the external world.

## 3. Core conceptual distinction

A **cognitive process** performs a specialized transformation or inference. An **orchestration decision** chooses whether, when, why and under what constraints that process should be invoked.

Examples:
- AL-415 can evaluate a causal hypothesis; AL-420 decides whether causal analysis is needed and what question it must answer.
- AL-418 can retrieve episodes; AL-420 decides which memory query is relevant to the task.
- AL-416 can construct a plan; AL-420 decides when planning is a valid next cognitive step and passes the governed task contract.
- AL-419 manages active context; AL-420 requests a context snapshot rather than owning a second workspace.
- A verifier can test a claim; AL-420 chooses a claim-appropriate verification strategy and tracks coverage.

A module's completion is not proof of correctness. A workflow's completion is not necessarily a verified conclusion.

## 4. Cognitive demand and task contract

Every run begins with a typed demand and a task contract:
- request identity and origin;
- interpreted intent and ambiguity;
- requested deliverable;
- scope and exclusions;
- success and acceptance criteria;
- relevant domain and entity references;
- risk/consequence class;
- privacy and access scope;
- expected evidence and verification obligations;
- resource/time budget;
- human approval requirements;
- termination and escalation conditions.

Unknown contract fields remain unknown. The orchestrator may ask for clarification; it may not invent missing intent or authority.

## 5. Capability registry and contracts

Every module registration declares:
- stable capability identifier and version;
- domain and supported operation types;
- input/output schemas and semantic contract;
- preconditions, postconditions and epistemic behavior;
- provenance requirements;
- resource estimates and hard limits;
- deterministic/reproducibility properties;
- side-effect class (pure computation, internal state write, external effect);
- permission and approval requirements;
- known limitations, failure modes and unavailable dependencies.

A capability match does not establish suitability, correctness, permission or authorization. The orchestrator validates contracts before dispatch and validates outputs after completion.

## 6. Workflow representation

A workflow is a versioned directed graph of cognitive operations, artifacts, prerequisites, branches, joins, verification gates and termination conditions. It may contain bounded iterative loops, but every loop must have an explicit progress measure, maximum budget and exit/escalation condition.

Conceptual run record:

`OrchestrationRun = (run_id, request_ref, task_contract_ref, policy_version, workflow_graph_version, context_ref, module_versions, budget_ref, lifecycle_state, branch_refs, artifact_refs, verification_state, conclusion_ref, termination_reason, trace_ref)`

Conceptual operation node:

`CognitiveOperation = (operation_id, capability_id, capability_version, input_refs, preconditions, output_contract, dependency_refs, resource_budget, side_effect_class, access_scope, retry_policy, timeout_policy, lifecycle_state)`

These are conceptual records, not approved SQL tables or runtime API declarations.

## 7. Shared reasoning state

A typed blackboard/workspace projection allows specialist outputs to be compared without erasing their original form. Every claim, hypothesis, question, constraint, evidence item and derived artifact has:
- stable identity and version;
- owner module and run/branch identity;
- source and transformation lineage;
- epistemic type;
- scope and validity;
- confidence/uncertainty dimensions where applicable;
- status (proposed, supported, contradicted, verified, superseded, unresolved);
- links to dependent and supporting claims.

The blackboard is not an untyped global scratchpad. Writes are versioned, ownership-aware and access-controlled. Raw module outputs remain retrievable.

## 8. Serial, parallel and iterative coordination

Parallel work is allowed only when dependencies, shared-state writes, side effects, privacy and resource constraints permit it. Independent analyses should use isolated branches. A join operation reconciles outputs by claim identity, assumptions, evidence, scope and versions.

An iterative workflow:
1. evaluates the task contract and current state;
2. selects eligible next cognitive operations;
3. validates their contracts and budgets;
4. dispatches work;
5. validates and normalizes outputs;
6. updates the reasoning graph and evidence state;
7. checks for impasse, conflict, verification gaps and progress;
8. selects the next operation, escalates or terminates.

## 9. Impasses and subgoal creation

An impasse occurs when no eligible operation can advance the workflow safely or meaningfully. Causes include missing information, unresolved ambiguity, incompatible constraints, contradictory evidence, unavailable capability, resource exhaustion or authorization boundary.

The orchestrator creates diagnostic subgoals only within the parent task's scope. Examples include:
- retrieve a missing source;
- disambiguate an entity;
- verify a disputed measurement;
- test a causal alternative;
- request an unavailable module;
- ask a human to decide a value-laden or high-consequence question.

If the impasse cannot be resolved within budget, the workflow reports the blocker and the work already completed. It must not fabricate a result.

## 10. Disagreement and evidence reconciliation

Different modules may produce incompatible conclusions because they use different assumptions, source versions, domains, temporal scopes or inference methods. The orchestrator:
- identifies the exact disputed claims;
- compares evidence and assumptions;
- checks source authority, freshness and applicability;
- requests independent verification where appropriate;
- preserves unresolved alternatives and dissent;
- records the rule and evidence behind any resolution.

Confidence values are not averaged across modules unless calibration and semantic compatibility are established. Agreement is not automatically correctness; independence must be evaluated rather than assumed.

## 11. Verification orchestration

Verification is claim-specific. Possible methods include:
- source and provenance validation;
- deterministic derivation replay;
- type, dimensional and unit consistency;
- internal logical consistency;
- counterexample search;
- simulation under explicit assumptions;
- comparison against independent evidence;
- domain expert or human review.

A simulation is not an observation. A bounded search is not an exhaustive proof. A successful tool call is not a verified outcome. Verification coverage and uncovered regions are included in the final trace.

## 12. Branch exploration and integration

Alternative branches are useful for competing hypotheses, strategies and interpretations. Each branch has declared assumptions, scope, budget, context references and checkpoint. A branch may be suspended, resumed, merged or pruned only with a recorded rationale. Pruning must not be used to hide disagreement or discard inconvenient evidence.

Merging combines compatible claims while preserving lineage. Incompatible claims remain separate alternatives until an evidence-based resolution is justified.

## 13. Resource and termination governance

The orchestrator consumes budgets supplied by AL-419/runtime scheduling. It tracks compute, memory, time, tool calls, module queue pressure, branch count and iteration count.

Termination outcomes are distinct:
- completed with verified conclusion;
- completed with qualified/unverified conclusion;
- blocked by missing dependency;
- needs clarification;
- needs human/domain review;
- stopped by budget or deadline;
- failed;
- cancelled;
- abstained.

Resource exhaustion or iteration limits do not prove a claim false or true. Every run records why it stopped and what remains unresolved.

## 14. Specialist authority boundaries

- AL-420 may request an AL-416 plan, but AL-416 owns plan construction and its CAN/MAY/SHOULD checks.
- AL-420 may consume AL-417 observation and execution-supervision outputs, but cannot claim an action occurred without AL-417's evidence.
- AL-420 may request AL-418 retrieval, but cannot rewrite episode history or temporal assertions.
- AL-420 may request AL-419 context and attention allocation, but cannot mutate its workspace behind its interface.
- AL-420 may produce knowledge candidates, but AL-413 governs durable promotion.
- AL-420 cannot accept operational risk on behalf of AL-386 or a designated human authority.
- Internal cognitive dispatch is not external actuation. No reasoning workflow may bypass explicit action authorization.

## 15. Algorithms AL420.01–AL420.36

### AL420.01 — Interpret cognitive demand
Translate the incoming request or internal trigger into a typed cognitive demand: understand, retrieve, explain, compare, predict, diagnose, plan, verify, learn or abstain.

### AL420.02 — Construct a task contract
Create a versioned contract containing intent, deliverable, scope, constraints, success criteria, authority boundaries, risk class and expected evidence.

### AL420.03 — Select a reasoning mode
Choose one or more registered reasoning modes from task semantics, uncertainty, evidence shape, dependencies, domain and resource budget.

### AL420.04 — Build a cognitive dependency graph
Represent required processes and intermediate artifacts as a directed graph with prerequisites, alternative paths, join conditions and termination criteria.

### AL420.05 — Discover eligible capabilities
Query capability registry for available modules, versions, input/output contracts, resource costs, known limitations and authorization requirements.

### AL420.06 — Validate module contracts
Check types, schemas, provenance requirements, preconditions, side effects, version compatibility and expected result semantics before dispatch.

### AL420.07 — Compose a reasoning workflow
Construct a workflow DAG or controlled iterative loop that coordinates understanding, retrieval, reasoning, simulation, planning and verification.

### AL420.08 — Choose serial or parallel execution
Determine whether processes may run concurrently, require ordered execution or need isolated branches based on dependencies, shared state and resource contention.

### AL420.09 — Allocate cognitive resources
Request bounded compute, memory, time and tool budgets from AL-419 and the runtime scheduler; record allocation rationale.

### AL420.10 — Dispatch cognitive tasks
Issue typed, scoped, idempotency-aware internal work requests to eligible modules without granting external action authority.

### AL420.11 — Track process lifecycle
Track queued, accepted, running, yielded, completed, failed, cancelled, timed-out and blocked states with timestamps and module identity.

### AL420.12 — Normalize intermediate artifacts
Convert module outputs into a common envelope while preserving original payload, schema, source, confidence, epistemic type and transformation lineage.

### AL420.13 — Maintain shared reasoning state
Maintain a versioned blackboard of claims, questions, evidence, hypotheses, constraints and artifacts with ownership and conflict markers.

### AL420.14 — Coordinate iterative reasoning
Run bounded cycles in which results update the task graph, expose missing prerequisites and select the next eligible cognitive operation.

### AL420.15 — Detect cognitive impasses
Detect when no eligible process can advance because of missing knowledge, contradictory requirements, unresolved ambiguity or unavailable capability.

### AL420.16 — Generate subgoals for impasses
Create explicit diagnostic or information-gathering subgoals to resolve a blocked operation; preserve parent-goal linkage and scope.

### AL420.17 — Compare independent analyses
Compare results from separate methods or modules by assumptions, evidence, scope, versions, uncertainty and reasoning trace.

### AL420.18 — Resolve or preserve disagreement
Select only when declared evidence and governance rules support resolution; otherwise retain competing conclusions and expose the disagreement.

### AL420.19 — Evaluate evidence sufficiency
Assess source coverage, independence, freshness, validity, contradictions and decision-specific requirements before accepting a conclusion.

### AL420.20 — Select verification strategy
Choose checks suited to claim type: source validation, derivation replay, dimensional/unit checks, simulation, counterexample search, consistency checks or human review.

### AL420.21 — Run bounded counterexample search
Ask AL-415 or a domain verifier to seek counterexamples and alternative explanations under explicit bounds; record search limits.

### AL420.22 — Reconcile temporal and observational state
Use AL-417/418 outputs to detect when world-state observations or episodic evidence invalidate assumptions in the current reasoning workflow.

### AL420.23 — Coordinate planning interfaces
Pass validated goals, constraints and evidence to AL-416; consume plan feasibility and dependency results without bypassing its authority gates.

### AL420.24 — Coordinate working-memory interfaces
Use AL-419 for focus, context snapshots, interruption handling and resource pressure; never duplicate its workspace ownership.

### AL420.25 — Coordinate semantic and episodic memory
Request approved semantic/procedural knowledge and provenance-preserving episodic retrieval from their owning services.

### AL420.26 — Manage branch exploration
Create isolated alternative reasoning branches, define branch-specific assumptions and budgets, and preserve branch lineage.

### AL420.27 — Prune or suspend reasoning branches
Suspend branches only with explicit reason and resumable state; prune only when dominance, invalidity or budget policy is demonstrably satisfied.

### AL420.28 — Merge branch conclusions
Merge compatible results by claim identity and evidence lineage; retain incompatible claims as explicit alternatives.

### AL420.29 — Detect circular reasoning and dependency cycles
Inspect workflow and evidence graphs for circular support, recursive dispatch loops and unresolved dependency cycles.

### AL420.30 — Enforce termination and progress conditions
Apply explicit completion, bounded-iteration, deadline, resource, stagnation and escalation conditions; distinguish exhaustion from proof.

### AL420.31 — Produce integrated conclusion
Synthesize claims, evidence, reasoning paths, uncertainty, alternatives, caveats and scope into a structured result with traceable provenance.

### AL420.32 — Perform final completeness audit
Check deliverable contract, required sections, constraints, unresolved questions, source links, verification obligations and consistency before release.

### AL420.33 — Escalate to human or domain authority
Request clarification, approval or expert review when stakes, ambiguity, conflict or missing authority exceed the system's permitted scope.

### AL420.34 — Record orchestration trace
Persist an auditable event trace of decisions, module versions, inputs, outputs, branch operations, budgets, overrides and termination rationale.

### AL420.35 — Propose orchestration policy improvements
Generate reviewable candidates from outcomes and trace analysis; route durable policy changes through AL-413 governance.

### AL420.36 — Recover and replay orchestration
Resume from verified checkpoints or replay deterministic steps using recorded inputs, versions, budgets and policy snapshots.

## 16. Invariants INV420-01–INV420-51

1. **INV420-01:** Every orchestration run has a unique identity and immutable parent-request reference.
2. **INV420-02:** Every run has a typed cognitive demand and explicit task contract.
3. **INV420-03:** Task contracts declare scope, deliverable and success criteria or mark them unresolved.
4. **INV420-04:** Every selected module is identified by registered capability and version.
5. **INV420-05:** Module inputs and outputs conform to declared contracts or the invocation is rejected.
6. **INV420-06:** Every module invocation records its preconditions, scope and expected side-effect class.
7. **INV420-07:** Orchestration is distinct from domain reasoning performed by specialist modules.
8. **INV420-08:** No module result is treated as verified solely because it completed successfully.
9. **INV420-09:** Every intermediate artifact preserves source, version, epistemic type and transformation lineage.
10. **INV420-10:** Shared reasoning state is versioned and all writes have an identified owner.
11. **INV420-11:** Parallel branches use isolated state or explicit concurrency-safe shared artifacts.
12. **INV420-12:** Concurrent execution is allowed only when dependencies and side-effect constraints permit it.
13. **INV420-13:** Resource allocation is bounded and traceable to AL-419/runtime budgets.
14. **INV420-14:** Dispatching an internal cognitive task does not authorize an external-world action.
15. **INV420-15:** Module availability does not imply correctness, suitability or permission.
16. **INV420-16:** Every workflow has explicit progress and termination conditions.
17. **INV420-17:** Iteration limits and resource exhaustion are reported as limits, not as proof.
18. **INV420-18:** An impasse is represented explicitly and cannot be hidden by fabricated intermediate results.
19. **INV420-19:** Subgoals created to resolve an impasse retain parent linkage and scope.
20. **INV420-20:** Independent analyses are compared by assumptions, evidence and method, not only final wording.
21. **INV420-21:** Disagreement is preserved unless a documented resolution rule and evidence justify closure.
22. **INV420-22:** Confidence values from different modules are not combined without a declared calibration/compatibility rule.
23. **INV420-23:** Evidence sufficiency is scoped to the claim and intended use.
24. **INV420-24:** Verification strategy is selected according to claim type and risk.
25. **INV420-25:** Simulation results are labeled as simulated and never as observed real-world outcomes.
26. **INV420-26:** Counterexample search records its domain, bounds and uncovered regions.
27. **INV420-27:** Temporal evidence and current observations retain their distinct valid-time and record-time semantics.
28. **INV420-28:** AL-416 retains plan construction and its CAN/MAY/SHOULD authorization checks.
29. **INV420-29:** AL-417 retains observation/action lifecycle supervision and verification semantics.
30. **INV420-30:** AL-418 retains episodic memory and temporal world-model ownership.
31. **INV420-31:** AL-419 retains working-memory and attention-allocation ownership.
32. **INV420-32:** AL-413 governs durable knowledge and policy promotion.
33. **INV420-33:** AL-386 retains designated risk acceptance and operational authority.
34. **INV420-34:** Branch pruning records the reason, evidence and recoverable checkpoint when required.
35. **INV420-35:** Branch merging never silently overwrites incompatible claims or source lineage.
36. **INV420-36:** Cycle detection distinguishes legitimate iterative refinement from accidental infinite loops.
37. **INV420-37:** Final synthesis cannot erase material dissent, uncertainty or unresolved dependencies.
38. **INV420-38:** Completeness audit checks the task contract rather than a generic notion of completeness.
39. **INV420-39:** Human escalation preserves the precise unresolved decision and supporting evidence.
40. **INV420-40:** Orchestration traces are append-only or versioned with detectable corrections.
41. **INV420-41:** Replay identifies nondeterministic inputs and does not claim exact reproduction when they are unavailable.
42. **INV420-42:** Policy adaptation creates candidates and cannot silently rewrite the active policy.
43. **INV420-43:** Overrides identify actor, reason, scope, time and affected workflow stages.
44. **INV420-44:** Sensitive inputs and outputs obey task and module access boundaries.
45. **INV420-45:** Delegated modules receive least-privilege inputs and no unrelated task context.
46. **INV420-46:** Failure of one module does not automatically invalidate independent verified artifacts.
47. **INV420-47:** Timeout, cancellation, failure and blocked status remain distinct lifecycle outcomes.
48. **INV420-48:** Orchestration cannot self-grant new capabilities or alter its own authorization scope.
49. **INV420-49:** Result status distinguishes completed workflow from verified conclusion.
50. **INV420-50:** All claims in the integrated conclusion link to supporting evidence or explicit unknown status.
51. **INV420-51:** Every orchestration run records why it stopped and what remains unresolved.

## 17. Transient read-only projections

- **`OrchestrationRunProjection`** — Run identity, task contract, current phase, progress, lifecycle and termination reason.
- **`CognitiveWorkflowGraphProjection`** — Selected modules, dependencies, branches, joins, cycles and eligible next operations.
- **`CapabilityRegistryProjection`** — Module capabilities, versions, contracts, limitations, availability and scope.
- **`SharedReasoningBoardProjection`** — Claims, evidence, hypotheses, questions, constraints, owners and conflict markers.
- **`ModuleExecutionProjection`** — Invocation lifecycle, inputs/outputs references, errors, timing and resource consumption.
- **`ReasoningDisagreementProjection`** — Competing conclusions, assumptions, evidence differences, resolution state and dissent.
- **`VerificationCoverageProjection`** — Claims, selected checks, completed checks, counterexample bounds and remaining verification gaps.
- **`BranchExplorationProjection`** — Alternative paths, branch assumptions, budgets, checkpoints, status and merge/prune decisions.
- **`OrchestrationResourceProjection`** — Compute/time/memory budgets, allocations, consumption, queue pressure and exhaustion.
- **`ConclusionTraceabilityProjection`** — Final claims linked to sources, derivations, modules, uncertainty and unresolved items.

All projections are read-only and reproducible from durable records and declared versions. They do not authorize actions or mutate specialist-owned state.

## 18. Verdict vocabulary

- `PASS`
- `UNREGISTERED_CAPABILITY`
- `CONTRACT_MISMATCH`
- `DEPENDENCY_CYCLE`
- `CAPABILITY_MISMATCH`
- `SCOPE_UNBOUND`
- `NO_TERMINATION_POLICY`
- `COMPLETION_AS_PROOF`
- `WRITE_RACE`
- `OUTPUT_CONTRACT_FAILURE`
- `LIFECYCLE_COLLAPSE`
- `DISPATCH_AS_PERMISSION`
- `BUDGET_BREACH`
- `IMPlASSE_CONCEALED`
- `SCOPE_EXPANSION`
- `EXHAUSTION_AS_PROOF`
- `DISPATCH_LOOP`
- `UNCALIBRATED_CONFIDENCE`
- `BIAS_PRUNING`
- `SILENT_BRANCH_OVERWRITE`
- `FALSE_EXHAUSTIVENESS`
- `CIRCULAR_SUPPORT`
- `SIMULATION_AS_OBSERVATION`
- `TEMPORAL_COLLAPSE`
- `CLAIM_MISMATCH`
- `STALE_EVIDENCE`
- `UNAUTHORIZED_ACTUATION`
- `OWNERSHIP_COLLISION`
- `UNGOVERNED_PROMOTION`
- `CAPABILITY_AS_PERMISSION`
- `AUTHORITY_BYPASS`
- `CONTEXT_LEAK`
- `UNRESOLVED_OMISSION`
- `FALSE_REPLAY`
- `AUDIT_TAMPERING`
- `SELF_MODIFICATION`
- `TIMEOUT_AS_NEGATIVE`
- `STATUS_INFLATION`
- `NOT_APPLICABLE`
- `NOT_ASSESSABLE`
- `UNKNOWN`
- `BLOCKED`

A verdict is an evidence/status label, not a command.

## 19. Research dossier 119

See `docs/sources/119_EXECUTIVE_CONTROL_COGNITIVE_COORDINATION_AND_REASONING_ORCHESTRATION.md`.

## 20. Acceptance criteria

1. Every run has a typed demand, explicit contract and termination conditions.
2. Every module is discovered through a versioned capability contract.
3. Workflow dependencies, branches, joins and loops are explicit.
4. Parallel execution is dependency- and side-effect-safe.
5. Shared reasoning state is typed, versioned and ownership-aware.
6. Module completion is not conflated with correctness.
7. Impasses create scoped diagnostic subgoals or explicit escalation.
8. Disagreement remains visible until evidence-based resolution.
9. Verification is selected for claim type and risk; search limits are disclosed.
10. Branch pruning/merging is auditable and lineage-preserving.
11. Resource limits and termination reasons are explicit.
12. AL-413/416/417/418/419/386 ownership boundaries remain intact.
13. Integrated conclusions preserve evidence, uncertainty, dissent and unresolved issues.
14. Orchestration traces support audit and qualified replay.
15. Policy improvements are candidates subject to governance, not silent self-modification.

## 21. Status

Owner review NOT_STARTED. Runtime module registry inspection NOT_STARTED. Runtime orchestrator NOT_IMPLEMENTED. SQL schema/migration NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
