# AL-AR04-419 — Working Memory, Attention Allocation & Cognitive Context Management

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-418 · **Research dossier:** 118 · **Validation plan:** EXP-332 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime, SQL schema migration, scheduler implementation or empirical cognitive validation is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-419 specifies how IThink maintains a bounded, task-specific active context; selects information for immediate processing; protects goals and constraints; retrieves relevant long-term knowledge; manages interruption and task switching; detects overload, interference and stale assumptions; and restores suspended work without fabricating continuity.

Working memory is not a second copy of the knowledge base. It is an active control layer over references to durable knowledge, current observations and temporary reasoning artifacts. Attention is not a truth estimator: an item can be highly salient and still be false, irrelevant or unsafe.

## 2. Architectural ownership

- **AL-414:** semantic interpretation and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** goal-directed planning, dependencies and resource-aware plans.
- **AL-417:** perception/action feedback, observation reconciliation and execution supervision.
- **AL-418:** episodic traces, consolidation candidates and temporal world model.
- **AL-419:** task-scoped working context, attention allocation, interruption, task switching, context restoration and decision-readiness projections.
- **AL-413:** governance and approval of durable knowledge/policy changes.
- **AL-386:** risk acceptance and operational authority.

AL-419 does not replace planning, reasoning, memory governance or execution authority. It does not dispatch actions, grant permissions, silently alter goals or promote its own attention policy.

## 3. Functional model

### 3.1 Working memory as active context
A workspace contains a bounded set of typed references and temporary artifacts required by a task. It includes:
- active goal and success conditions;
- current subgoal and plan checkpoint;
- hard constraints, permissions and policy version references;
- relevant entities, facts, observations and episode references;
- current hypotheses, alternatives and intermediate reasoning;
- unresolved questions, contradictions and unknowns;
- external dependencies, tools and expected next step;
- context version, owner, access scope and resource budget.

### 3.2 Focus is not the whole workspace
The **workspace** retains task state; the **focus set** selects a smaller subset for immediate processing. A task may have important but currently unfocused information. Losing focus must not imply deletion, invalidation or forgetting.

### 3.3 Multiple attention dimensions
Each candidate item may carry separate dimensions:
- goal relevance;
- urgency and deadline proximity;
- consequence/risk relevance;
- novelty or unexpectedness;
- confidence and evidence quality;
- user-assigned priority;
- dependency criticality;
- staleness and validity;
- retrieval and processing cost.

The system must expose the factors used in selection. No single opaque score may collapse epistemic confidence, moral/operational risk, urgency and task relevance into one purported truth value.

## 4. Context envelope and state model

A task context is conceptually:

`TaskContext = (context_id, task_id, owner_scope, goal_ref, success_criteria, subgoal_refs, plan_checkpoint_ref, constraint_refs, policy_refs, evidence_refs, episode_refs, hypothesis_refs, unknowns, conflicts, dependencies, next_step, access_scope, budget, context_version, lifecycle_status, created_at, updated_at)`

An attention item is conceptually:

`AttentionItem = (item_id, source_ref, epistemic_type, relevance, urgency, risk, novelty, confidence, user_priority, dependency_criticality, validity, estimated_cost, pin_reason, focus_state, last_reviewed_at)`

A checkpoint is conceptually:

`TaskCheckpoint = (checkpoint_id, task_id, context_version, active_goal, focus_set, workspace_refs, intermediate_state_refs, unresolved_items, next_step, interruption_reason, external_dependencies, restore_recipe, integrity_digest, created_at)`

These are conceptual records, not approved SQL tables or runtime API declarations.

## 5. Attention allocation and scheduling

Selection is a constrained allocation problem, not merely a sort by a scalar score. The scheduler:
1. reserves capacity for hard constraints and safety-critical context;
2. identifies task-specific mandatory evidence and dependencies;
3. scores candidate items across explicit dimensions;
4. accounts for processing cost and expected decision impact;
5. chooses a bounded focus set;
6. records rejected candidates and why they were deferred;
7. monitors overload, starvation and switching cost;
8. re-evaluates when goals, observations, deadlines or constraints change.

A high-novelty event may deserve inspection but is not automatically more important than a known blocker. A low-confidence alert may warrant verification without being treated as true. User-assigned priority is respected within policy and safety boundaries.

## 6. Stability, flexibility and switching

Cognitive stability protects the current task from irrelevant distraction. Cognitive flexibility supports timely switching when context changes. Research suggests these should not be treated as one undifferentiated control: task focus and switch readiness can have partly independent mechanisms, with recent task demands and recognition of prior contexts influencing control settings.

IThink therefore maintains separate controls:
- **focus stability:** resistance to low-value interruptions;
- **switch readiness:** ability to resume or preempt when justified;
- **switch policy:** explicit threshold and priority rules;
- **checkpoint completeness:** whether the current task can safely suspend;
- **switch cost:** expected restoration and reorientation effort.

Switching is not completion. Suspending a task does not cancel it. A checkpoint records the next step, active assumptions, unresolved questions and external state that may change while suspended.

## 7. Retrieval and context restoration

AL-419 asks AL-418 for episode candidates and checks applicability metadata. It asks governed knowledge stores for approved semantic facts/procedures. It never rewrites retrieved content into a witnessed observation.

Context restoration must:
- verify task identity and access scope;
- load the latest valid checkpoint;
- compare policy, environment and external dependencies with checkpoint versions;
- revalidate only context elements whose validity may have changed;
- restore intermediate reasoning with its completion status;
- disclose missing external state and stale assumptions;
- retain unknowns and unresolved conflicts.

A summary is a navigation aid, not a replacement for source records. If a detail cannot be recovered, the system must state that it is unavailable.

## 8. Compression and capacity management

Use layered representation:
1. immediate focus items;
2. active workspace references;
3. checkpoint summaries and restoration maps;
4. durable episode and knowledge records.

Compression may reduce repeated wording and organize references, but it must preserve goals, hard constraints, decisions, exceptions, provenance, uncertainty, unresolved questions and restoration links. Any irreversible loss must be declared and must not silently affect critical context.

Capacity metrics include memory/compute budget, token/byte estimate, item count, dependency fan-out, retrieval latency, workspace churn and switch frequency. Limits are configurable by task class and hardware profile. Overload yields a degraded/blocked state with explicit omissions, never silent truncation.

## 9. Context isolation and delegation

Every workspace has owner and access scope. Parallel agents receive only explicitly selected context. Child tasks inherit a declared subset; inherited records preserve source, permissions and epistemic type. Branch results merge through conflict detection and version comparison. No task may overwrite another task's findings without an authorized merge record.

## 10. Decision sufficiency

Readiness is assessed for a **specific next decision**, not for the entire problem. The check includes:
- goal and scope clarity;
- mandatory evidence and source quality;
- identity and context certainty;
- unresolved contradictions and unknowns;
- applicable constraints and current policy;
- capability/authorization checks owned by AL-416/AL-386;
- required human/domain approval;
- verification obligations and reversibility.

The result may be READY_FOR_NEXT_REASONING_STEP, BLOCKED, NEEDS_CLARIFICATION, NEEDS_HUMAN_REVIEW or NOT_ASSESSABLE. Attention readiness never authorizes execution.

## 11. Algorithms AL419.01–AL419.36

### AL419.01 — Define cognitive context envelope
Create a versioned envelope for task identity, active goal, subgoals, constraints, assumptions, participants, relevant entities, time horizon, policy scope and provenance.

### AL419.02 — Create working-memory workspace
Allocate an isolated, task-scoped workspace containing references to durable records and explicitly temporary intermediate state.

### AL419.03 — Maintain active goal representation
Keep the current goal, success conditions, priority, deadline, dependencies and owner explicit and addressable.

### AL419.04 — Decompose active task context
Represent task context as linked components: goal, plan checkpoint, evidence, assumptions, unresolved questions, constraints, tools and next eligible decisions.

### AL419.05 — Estimate context relevance
Evaluate candidate information against active goal, subgoal, current state, temporal validity, evidence quality and expected decision impact.

### AL419.06 — Allocate attention budget
Allocate bounded processing and retrieval budgets across active tasks, safety constraints, urgent events, monitoring and background work.

### AL419.07 — Separate salience from priority
Maintain independent measures for novelty, urgency, goal relevance, risk, confidence and user-assigned importance; do not collapse them into one unexplained score.

### AL419.08 — Select focus set
Choose a bounded set of items for immediate processing and preserve the selection rationale, rejected candidates and unresolved contention.

### AL419.09 — Protect critical constraints
Pin safety, authorization, privacy, deadline and task-invariant constraints into the active context until explicit resolution or authorized scope change.

### AL419.10 — Activate relevant episodic memories
Request AL-418 retrieval using task context and applicability constraints; keep retrieved episodes as cited references, not copied unqualified truths.

### AL419.11 — Activate semantic and procedural knowledge
Retrieve AL-413-approved facts and procedures with validity, version, provenance and applicability metadata.

### AL419.12 — Integrate multimodal working content
Bind text, structured data, spatial state, audio/video-derived observations and tool outputs through typed references with source and timestamp.

### AL419.13 — Maintain intermediate reasoning state
Store hypotheses, alternatives, calculations, partial proofs, decision branches and pending checks with explicit epistemic and completion status.

### AL419.14 — Track unresolved questions and uncertainty
Maintain explicit unknowns, conflicting evidence, confidence dimensions, missing dependencies and questions that block safe completion.

### AL419.15 — Manage context capacity and pressure
Measure item count, token/byte cost, dependency fan-out, retrieval latency, working-set churn and compute/memory pressure using declared budgets.

### AL419.16 — Compress context without semantic loss
Create layered summaries and reference maps that preserve constraints, decisions, exceptions, provenance and unresolved items; retain recoverable detail.

### AL419.17 — Evict and restore working items
Move inactive items to durable or reconstructible state using explicit lifecycle policy; restore them through source-linked retrieval rather than invented continuity.

### AL419.18 — Suspend and resume task context
Checkpoint task state before switching, record interruption cause, next step, active assumptions, external dependencies and restoration recipe.

### AL419.19 — Schedule task switching
Choose switch timing using urgency, deadlines, risk, interruption cost, resource availability and stability requirements; record rationale.

### AL419.20 — Maintain task-set stability
Protect the active task from low-value distractions while allowing preemptive interruption for safety, critical deadlines or explicit user direction.

### AL419.21 — Maintain switch readiness
Keep minimal restoration cues and task identifiers for suspended tasks without loading every dormant context into the active working set.

### AL419.22 — Detect context interference
Identify contradictory assumptions, competing instructions, cross-task entity collisions, stale data and accidental leakage between workspaces.

### AL419.23 — Resolve competing context claims
Apply source authority, temporal validity, scope, user intent and governance rules; retain unresolved conflicts rather than silently selecting a convenient claim.

### AL419.24 — Manage context inheritance
Transfer only explicitly selected context into child tasks, delegated agents or parallel branches, with access scope and provenance preserved.

### AL419.25 — Isolate parallel task workspaces
Prevent writes, assumptions, private data and intermediate hypotheses in one task from contaminating another unless an explicit merge is authorized.

### AL419.26 — Merge task results with conflict detection
Reconcile completed branches by comparing claims, versions, evidence, dependencies and incompatible assumptions; preserve rejected alternatives.

### AL419.27 — Monitor context drift
Detect when the active task's goal, constraints, environment, policy, evidence or entity state no longer matches the context snapshot.

### AL419.28 — Refresh stale context selectively
Revalidate only context elements whose validity depends on changed conditions, preserving stable evidence and tracking refresh cost.

### AL419.29 — Manage attention under interruption
Classify interruption source and severity, checkpoint safely, determine whether preemption is warranted and define return-to-task behavior.

### AL419.30 — Detect overload and degradation
Recognize budget exhaustion, repeated switching, retrieval saturation, unresolved conflict growth and falling evidence coverage; expose degraded mode.

### AL419.31 — Determine sufficiency for next decision
Evaluate whether required evidence, constraints, permissions, uncertainty bounds and verification obligations are satisfied for the specific decision.

### AL419.32 — Escalate blocked or ambiguous context
Ask for clarification or human review when intent, authority, identity, scope or critical evidence cannot be resolved safely.

### AL419.33 — Generate task-focused working view
Produce a concise, structured view of current goal, critical constraints, evidence, uncertainties, progress, next step and source links.

### AL419.34 — Audit attention allocation
Record why information entered, remained in, left or re-entered focus; capture budgets, ranking factors, overrides and outcomes.

### AL419.35 — Learn bounded attention policies
Propose adjustments from task outcomes and interruption history as reviewable policy candidates; do not self-modify allocation rules.

### AL419.36 — Coordinate working memory with planning and execution
Expose context snapshots and readiness findings to AL-415/416/417 while preserving their separate reasoning, planning and execution authority.

## 12. Invariants INV419-01–INV419-50

1. **INV419-01:** Every working-memory workspace has a stable identity, owner scope and lifecycle status.
2. **INV419-02:** Every active context declares the task and goal it serves.
3. **INV419-03:** Working-memory references preserve links to durable source records.
4. **INV419-04:** Temporary working state is distinguishable from durable episodic, semantic and procedural memory.
5. **INV419-05:** Working-memory expiration cannot silently delete durable AL-418 records.
6. **INV419-06:** Every active goal has explicit success conditions or an explicit unknown status.
7. **INV419-07:** Critical constraints remain visible until resolved or explicitly and validly superseded.
8. **INV419-08:** Salience, urgency, risk, confidence and goal relevance remain distinct dimensions.
9. **INV419-09:** Attention ranking exposes its factors and does not masquerade as objective truth.
10. **INV419-10:** Attention budgets are bounded, measurable and configurable by task class.
11. **INV419-11:** Resource exhaustion produces an explicit degraded or blocked status, not silent truncation.
12. **INV419-12:** Information omitted from the focus set remains recoverable when retention policy permits.
13. **INV419-13:** Context compression preserves critical constraints, decisions, exceptions and provenance.
14. **INV419-14:** Summaries are labeled as derived representations and never replace authoritative records.
15. **INV419-15:** Every compressed context has a restoration path to source detail or declares irrecoverable loss.
16. **INV419-16:** Retrieved episodes preserve their epistemic type and AL-418 applicability warnings.
17. **INV419-17:** Semantic facts and procedures retain AL-413 approval and validity metadata.
18. **INV419-18:** Multimodal inputs retain modality, source, timestamp, transformation and uncertainty metadata.
19. **INV419-19:** Intermediate hypotheses remain distinct from verified findings.
20. **INV419-20:** Unknowns and conflicting evidence remain explicit in the active context.
21. **INV419-21:** Task switching checkpoints the current task before releasing required working state.
22. **INV419-22:** Suspended tasks retain a resumable state and a declared next action or unresolved blocker.
23. **INV419-23:** Task switching does not imply cancellation or completion of the suspended task.
24. **INV419-24:** Preemption policy permits urgent safety events to interrupt ordinary focus.
25. **INV419-25:** Low-value interruptions cannot silently override explicit user priority or safety policy.
26. **INV419-26:** Task-set stability and switch readiness are separately represented control variables.
27. **INV419-27:** Context from one task is not inherited by another without an explicit transfer declaration.
28. **INV419-28:** Parallel workspaces are isolated by identity, access scope and write authority.
29. **INV419-29:** Cross-task merges detect conflicting claims and preserve their provenance.
30. **INV419-30:** Context refresh records which elements were revalidated and which remain stale or unknown.
31. **INV419-31:** Staleness is evaluated against validity conditions, not age alone.
32. **INV419-32:** Interruption recovery restores the last valid checkpoint and discloses missing external state.
33. **INV419-33:** Decision sufficiency is scoped to a specific decision and is not a universal completeness claim.
34. **INV419-34:** Missing evidence cannot be converted into evidence of absence.
35. **INV419-35:** Authorization and capability checks remain owned by their designated governance/planning layers.
36. **INV419-36:** Attention allocation cannot dispatch actions or grant permissions.
37. **INV419-37:** User corrections and explicit priority changes are recorded with provenance.
38. **INV419-38:** Private or sensitive task context cannot leak across user, tenant or task boundaries.
39. **INV419-39:** Delegated agents receive only explicitly authorized context and minimum necessary data.
40. **INV419-40:** Context views expose source links and uncertainty for material claims.
41. **INV419-41:** Attention overrides and manual pinning have an actor, reason and scope.
42. **INV419-42:** Repeated task switching and overload indicators are observable and auditable.
43. **INV419-43:** Resource-aware scheduling accounts for retrieval latency and compute cost.
44. **INV419-44:** Background monitoring cannot starve the active task without a declared priority rule.
45. **INV419-45:** Learning from attention outcomes creates candidates, not silent policy mutations.
46. **INV419-46:** Policy versions are recorded for reproducibility of attention decisions.
47. **INV419-47:** Working-memory projections are read-only unless a separately authorized state transition is invoked.
48. **INV419-48:** Context merge, split, compression and restoration operations are versioned.
49. **INV419-49:** An unavailable context element is distinguished from an element known not to exist.
50. **INV419-50:** Ambiguous task identity or scope causes clarification or abstention, not guessed inheritance.
51. **INV419-51:** All task-context transformations preserve enough provenance to explain their effect.

## 13. Transient read-only projections

- **`ActiveTaskContextProjection`** — Current task, goal, success criteria, constraints, evidence, unknowns, progress and next step.
- **`AttentionFocusProjection`** — Focused items, salience dimensions, ranking factors, budget allocation and contention.
- **`WorkingSetPressureProjection`** — Memory/compute budget, item costs, retrieval latency, churn and overload indicators.
- **`SuspendedTaskCheckpointProjection`** — Saved task state, interruption cause, restoration recipe and pending dependencies.
- **`TaskSwitchHistoryProjection`** — Switch events, preemption reasons, interruption costs, resume outcomes and overrides.
- **`ContextProvenanceProjection`** — Source links, transformation lineage, epistemic types, versions and access scope.
- **`ContextConflictProjection`** — Contradictory claims, stale assumptions, scope collisions, resolution status and competing sources.
- **`ContextFreshnessProjection`** — Validity windows, changed dependencies, stale elements and selective revalidation results.
- **`ContextTransferProjection`** — Inherited context, destination task/agent, authorized fields, excluded data and merge status.
- **`DecisionReadinessProjection`** — Decision-specific evidence coverage, unresolved blockers, uncertainty, required approvals and readiness status.

All projections are read-only and reproducible from durable records and declared versions. They do not mutate source memories, authorize action or alter policy.

## 14. Verdict vocabulary

- `PASS`
- `GOAL_UNBOUND`
- `GOAL_CROSSOVER`
- `LIFECYCLE_COLLAPSED`
- `UNSCOPED_INHERITANCE`
- `INACTIVITY_AS_COMPLETION`
- `OPAQUE_PRIORITY`
- `CRITICAL_TRUNCATION`
- `NOVELTY_AS_RELEVANCE`
- `ACTIVE_TASK_STARVATION`
- `EPISTEMIC_CONTAMINATION`
- `DESTRUCTIVE_COMPRESSION`
- `UNRESOLVED_OMISSION`
- `SUMMARY_AS_SOURCE`
- `ACCESS_SCOPE_BREACH`
- `CHECKPOINT_INCOMPLETE`
- `INTERRUPTION_STORM`
- `WORKSPACE_ALIASING`
- `FALSE_COMPLETION`
- `STALE_POLICY`
- `CONTEXT_LEAK`
- `ENTITY_SCOPE_COLLISION`
- `SILENT_OVERWRITE`
- `CONFLICT_SUPPRESSED`
- `APPROVAL_MISSING`
- `CAPABILITY_AS_PERMISSION`
- `MISSING_AS_NEGATIVE`
- `IDENTITY_UNRESOLVED`
- `UNAUTHORIZED_DISPATCH`
- `SELF_MODIFICATION`
- `AUDIT_TAMPERING`
- `NOT_APPLICABLE`
- `NOT_ASSESSABLE`
- `UNKNOWN`
- `BLOCKED`

A verdict is an evidence/status label, not a command.

## 15. Research dossier 118

See `docs/sources/118_WORKING_MEMORY_ATTENTION_ALLOCATION_AND_COGNITIVE_CONTEXT_MANAGEMENT.md`.

## 16. Acceptance criteria

1. Workspace, focus set and durable memory are distinct.
2. Goal, success criteria, constraints and task identity are explicit.
3. Attention factors remain multidimensional and inspectable.
4. Capacity is bounded and overload is explicit.
5. Compression preserves critical semantics and restoration links.
6. Switching checkpoints the task and does not imply cancellation/completion.
7. Stability and switch readiness are independently represented.
8. Retrieval uses AL-418 and approved knowledge with provenance/applicability.
9. Context conflicts, stale dependencies and missing external state are visible.
10. Parallel task contexts are isolated and merges are governed.
11. Decision sufficiency is scoped and does not grant authorization.
12. Delegation follows least-privilege context transfer.
13. Every focus change, override, compression and restoration is auditable.
14. Attention-policy learning produces candidates, not silent self-modification.
15. All projections are read-only.

## 17. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. SQL schema design/migration NOT_IMPLEMENTED. Working-memory runtime NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
