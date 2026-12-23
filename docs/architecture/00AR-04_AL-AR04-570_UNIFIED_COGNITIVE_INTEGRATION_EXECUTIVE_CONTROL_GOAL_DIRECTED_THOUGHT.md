# AL-AR04-570 — Unified Cognitive Integration, Executive Control and Goal-Directed Thought

**Status:** L1 documentary specification. **Dependency:** AL-569 → AL-568 → AL-567 → AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Rule:** no simplification, no silent goal substitution, no automatic canonical memory mutation, and no inferred authorization.

## 1. Purpose and scope

AL-570 specifies the executive coordination layer of the unified digital brain. Earlier stages define knowledge representation, memory evolution, retrieval, evidence evaluation, inquiry and reasoning. AL-570 defines how those capabilities are coordinated around goals over time: what must be achieved, which cognitive process is appropriate, what context it needs, what runs next, how progress is monitored, when focus is maintained or switched, how resources are budgeted, and how completion is verified.

This is not a monolithic solver and not a multi-agent architecture. It is a single cognitive control system that orchestrates specialized, contract-defined processes while retaining one coherent task state and a reconstructible event history.

The specification distinguishes executive control from metacognitive monitoring. Executive control schedules and regulates first-order cognitive processes. Metacognitive monitoring evaluates the quality, stability, uncertainty and adequacy of those processes and may recommend a strategy change. Neither layer is an oracle: self-monitoring is not independent proof, and a confidence estimate is not truth.

## 2. Research-grounded design constraints

Cognitive-control research describes both context-sensitive selection of behavior and monitoring/adjustment of ongoing behavior; it also emphasizes the structure of task representations [Research 158, refs 1–3]. Research on cognitive stability and flexibility highlights the tension between protecting task focus and switching when conditions change [refs 4–5]. Metacognition is usefully decomposed into monitoring, control and knowledge, with task-, performance- and response-level dynamics [refs 6–8]. These findings motivate explicit task state, monitoring signals and switching policies; they do not prove that biological executive functions map one-to-one onto software modules.

AL-570 therefore treats the human-brain analogy as a source of testable architectural hypotheses, not as evidence that the implementation is biologically equivalent.

## 3. Core distinctions

1. Goal is not task activity; activity is not progress.
2. Inferred intent is not explicit user instruction.
3. Goal priority is not truth and cannot override safety or law.
4. Capability availability is not permission to invoke it.
5. Orchestration plan is not execution.
6. Tool permission is not user authorization.
7. Working memory is not canonical long-term memory.
8. Context summary is not the source record.
9. Attention is allocation of processing, not evidence of importance or truth.
10. Monitoring is not independent verification.
11. Confidence is not calibration unless validated against outcomes.
12. Focus stability is not rigidity; flexibility is not uncontrolled switching.
13. Process agreement is not independent evidence.
14. Expected result is not observed result.
15. Partial completion is not completion.
16. Timeout is not success.
17. Resource exhaustion is not a reason to fabricate closure.
18. Learning proposal is not an activated policy.
19. Event trace is not permission to retain all data indefinitely.
20. Cognitive cycle closure is not authorization for future external action.

## 4. Unified cognitive control model

The system is modeled as a goal-conditioned, event-sourced control loop:

**Intake → goal graph → capability mapping → orchestration plan → context assembly → scheduling → process invocation → artifact validation → integration → monitoring → adaptation or continuation → completion verification → explanation → checkpoint/closure.**

Each transition emits an event with stable task ID, state version, process version, source references, timestamp, decision rationale, resource impact and outcome. Events are append-only; current state is a derived projection. A state transition is accepted only if its preconditions hold.

### 4.1 Control plane and cognitive processes

The executive control plane owns goal state, process selection, scheduling, context allocation, resource budgets, interruption policy, progress predicates and safe cycle closure. Specialized capabilities own their domain algorithms and artifacts: retrieval (AL-568), reasoning (AL-569), memory consolidation (AL-567), evidence evaluation (AL-566), inquiry planning (AL-565), causal discovery (AL-564), abstraction (AL-563) and contradiction management (AL-562).

The control plane may request work, validate contracts and integrate outputs. It may not rewrite the internals or silently reinterpret a specialist result. If output contracts conflict, the conflict is retained and escalated to a resolution path.

### 4.2 Goal representation

A GoalRecord includes stable ID, original request, source/authority, interpreted proposition, explicit and inferred intent labels, parent goal, subgoals, constraints, non-goals, priority rationale, deadline, owner, completion predicates, status, revision and expiry/review conditions.

Goal graph edges are typed: DECOMPOSES_AND, DECOMPOSES_OR, REQUIRES, CONTRIBUTES_TO, CONFLICTS_WITH, BLOCKED_BY, SUPERSEDES and VALIDATES. AND children must all satisfy their predicates. OR children preserve alternatives and record selection rationale. A conflict is never silently erased by merging labels.

### 4.3 Cognitive capability contract

Each capability declares: capability ID and version; purpose; accepted input schema; required context; output schema; preconditions; postconditions; uncertainty semantics; provenance requirements; access permissions; side-effect class; resource profile; failure modes; timeout/retry behavior; idempotency; and validation procedure.

Invocation is permitted only after contract and authorization checks. An unavailable capability must be reported as unavailable; a fallback must expose its reduced scope and quality. Returned artifacts are treated as untrusted process outputs until schema, provenance, scope, temporal validity, units, uncertainty and semantic status are checked.

## 5. Working context, attention and task switching

Working context is a bounded task-local workspace, not a second canonical knowledge base. It contains active goals, relevant premises and evidence references, assumptions, open questions, selected strategy, current plan, pending obligations, process checkpoints and unresolved branches. Any compressed summary must retain stable pointers to source detail and preserve uncertainty, caveats and dissent.

Attention allocation considers goal priority, dependency criticality, uncertainty, expected discrimination, consequence, deadline and resource availability. Excluded or deferred material remains addressable and is not deleted merely because it is not currently attended.

Task switching requires a checkpoint containing task identity, goal graph revision, working-context references, pending obligations, process states, authorization state, resource state and last verified event sequence. Resume validates checkpoint integrity and staleness. A stale or conflicting checkpoint is reconciled explicitly; it is not silently treated as current.

## 6. Scheduling and resource control

The scheduler selects ready subgoals using declared priority, dependency readiness, expected progress, consequence, deadline, risk, switching cost and resource fit. It must monitor starvation, priority inversion, concurrency, retries and resource reservations. Time, memory, compute and tool-call units are typed; estimates and actuals are separate.

A verification reserve is maintained where feasible. Resource exhaustion creates an explicit partial/blocked state with a recovery checkpoint. It cannot produce a success state. A task may be paused, deferred, escalated or closed with unresolved obligations according to declared policy.

## 7. Metacognitive monitoring and adaptive control

Monitoring evaluates progress against completion predicates and tracks uncertainty, calibration, retrieval coverage, contradiction load, repeated loops, process errors, strategy fit and resource consumption. Signals are observations about process state, not truth labels for the underlying content.

Adaptation may alter attention, retrieval depth, process order, inference mode, resource allocation or request clarification. Each change records triggering evidence, old and new strategy, expected benefit, cost, risk, reversible rollback and evaluation result.

The controller arbitrates stability and flexibility. Maintain focus when task context is stable and interruption value is low. Switch when new information materially changes the goal, a critical dependency is blocked, risk rises, or expected value of switching exceeds cost. Thresholds must be declared and evaluated; there is no universal fixed threshold.

## 8. Process integration and cognitive continuity

All cross-process artifacts carry schema version, source lineage, scope, temporal context, units, uncertainty, epistemic status and access label. Integration validates each field and preserves the originating artifact. A mismatch creates an integration issue; it is not repaired by silently guessing.

Long-term continuity uses stable task/project identities and versioned checkpoints. Current user corrections may supersede inferred interpretations, but historical events remain available subject to privacy and retention policy. Cross-session reconciliation detects identity collisions, stale goals, expired authorizations and conflicting state versions.

## 9. Decision and action boundary

Decision preparation presents alternatives, evidence, assumptions, uncertainty, utility dimensions, risks, reversibility and required owner. The executive controller cannot transform a recommendation into an action. External action requires a distinct authorization record naming actor, target, operation, scope, limits, expiration and confirmation requirements. Authorization can be revoked and must be rechecked immediately before side effects.

When an approved executor acts, its actual output is recorded as observation. The system must not claim success based on a planned command, expected result or tool invocation attempt. Non-idempotent actions are never retried silently.

## 10. Completion, response and cycle closure

Every goal obligation must end in COMPLETE, PARTIAL, BLOCKED, FAILED, DEFERRED, CANCELLED or NOT_ASSESSED, with evidence and rationale. COMPLETE requires checking the declared predicate. The final response is assembled from verified artifacts and must distinguish completed work from proposals, unresolved questions and future steps.

A cognitive cycle closes only after: (a) obligation disposition; (b) completion checks; (c) user-facing status; (d) trace persistence; (e) resource release or checkpoint; (f) authorization cleanup; and (g) unresolved-work ownership. Closure may be partial and resumable.

## 11. Learning without uncontrolled self-modification

Repeated outcomes may generate candidate changes to scheduling, retrieval strategy, process contracts or monitoring thresholds. Each proposal includes supporting episodes, counterexamples, affected tasks, expected benefit, risk, resource cost, regression cases, owner and rollback plan. Candidate proposals cannot change canonical memory, capability code, safety policy or executive-control rules without explicit review and approval.

## 12. Forty procedures AL570.01–AL570.40

### AL570.01 — Goal intake and preservation

Convert an incoming request into an immutable goal-intake record containing original wording, source, timestamp, language, explicit constraints, requested deliverable, and unresolved interpretation alternatives.

### AL570.02 — Goal decomposition

Decompose the request into outcome goals, subgoals, obligations, constraints, dependencies, completion predicates, and non-goals without silently replacing the user's objective.

### AL570.03 — Goal typing and authority

Classify goals as informational, explanatory, creative, analytical, planning, transactional, or action-oriented; record the source of authority and distinguish user intent from inferred intent.

### AL570.04 — Priority and conflict resolution

Resolve competing goals using declared precedence, explicit user priorities, safety and legal hard constraints, deadlines, dependencies, and reversible clarification; preserve unresolved conflicts.

### AL570.05 — Goal hierarchy construction

Build a hierarchical goal graph with parent-child relations, AND/OR decomposition, prerequisite edges, contribution links, and explicit completion conditions.

### AL570.06 — Cognitive process capability registry

Resolve each obligation to available cognitive capabilities, their contracts, input/output schemas, versions, costs, limitations, and authorization boundaries.

### AL570.07 — Process orchestration planning

Construct an executable-in-principle cognitive plan that sequences retrieval, abstraction, reasoning, inquiry, verification, explanation, and review without claiming execution.

### AL570.08 — Working context assembly

Assemble a bounded task workspace containing active goals, relevant facts, assumptions, open questions, selected evidence, current plan, and state references to long-term memory.

### AL570.09 — Attention allocation

Allocate processing focus to obligations based on priority, uncertainty, consequence, dependency criticality, deadline, and expected information value; record excluded items.

### AL570.10 — Distraction and interference control

Detect unrelated inputs, stale subtasks, duplicate requests, and context interference; defer rather than erase them, and protect the active goal state.

### AL570.11 — Task switching and resumption

Suspend a task through a checkpoint, preserve its context and pending obligations, select another authorized task, and resume without losing provenance or silently changing goals.

### AL570.12 — Cognitive resource budgeting

Estimate and allocate time, memory, compute, tool calls, retrieval depth, and review effort; reserve resources for verification and safe shutdown.

### AL570.13 — Working memory update

Update task-relevant active representations with explicit insertion, replacement, decay, and eviction reasons; do not treat working memory as canonical long-term knowledge.

### AL570.14 — Context compression with fidelity

Create task-local summaries that retain goals, constraints, decisions, evidence references, uncertainty, unresolved branches, and exact pointers to omitted detail; never replace source records.

### AL570.15 — Subgoal scheduling

Select the next subgoal using dependency readiness, expected progress, blocking status, risk, resource fit, and declared priority; expose the scheduling rationale.

### AL570.16 — Cognitive capability invocation

Invoke a specialized process only when its input contract, version, permissions, and required context are satisfied; validate returned artifacts before integration.

### AL570.17 — Inter-process contract validation

Check schemas, provenance, scope, temporal context, units, uncertainty, status labels, and failure states at every boundary between cognitive capabilities.

### AL570.18 — Intermediate result integration

Integrate returned artifacts into the active goal graph while preserving original artifacts, source lineage, competing interpretations, and rejected outputs.

### AL570.19 — Progress and completion monitoring

Evaluate each obligation against its explicit completion predicate; distinguish complete, partial, blocked, failed, deferred, and not yet assessed.

### AL570.20 — Metacognitive monitoring

Monitor confidence calibration, uncertainty, retrieval coverage, reasoning stability, contradiction load, repeated failures, and whether current strategy remains appropriate.

### AL570.21 — Strategy adaptation

Change retrieval depth, inference mode, attention focus, process order, or resource allocation when monitoring indicates a mismatch; record why and what changed.

### AL570.22 — Stability-flexibility arbitration

Choose between maintaining focus and switching strategy using task volatility, interruption value, uncertainty, cost of switching, and risk of losing progress.

### AL570.23 — Error and anomaly response

Detect process failures, malformed artifacts, contradictory states, missing dependencies, repeated loops, and unexpected tool outcomes; isolate affected branches and recover safely.

### AL570.24 — Clarification and abstention control

Request clarification when ambiguity materially changes outcomes; abstain or provide qualified partial output when evidence, authorization, or capability is insufficient.

### AL570.25 — Active inquiry coordination

Route unresolved knowledge gaps to AL-565 experiment/research planning and AL-568 retrieval; keep inquiry design separate from external execution.

### AL570.26 — Reasoning cycle coordination

Coordinate AL-569 reasoning cycles with memory retrieval, causal analysis, hypothesis testing, and evidence evaluation; ensure that each cycle returns traceable outputs.

### AL570.27 — Decision preparation

Prepare decision alternatives with evidence, assumptions, utility dimensions, risks, reversibility, uncertainty, and owner requirements; do not confuse preparation with authorization.

### AL570.28 — Action authorization gate

Before any external or consequential action, verify explicit authorization, scope, target, permissions, reversibility, safety constraints, and confirmation requirements.

### AL570.29 — Execution observation and feedback

When an authorized external action is performed by an approved executor, ingest its actual result, distinguish observation from expected outcome, and record failures without fabricating success.

### AL570.30 — Goal completion verification

Verify completion against the original goal and each acceptance predicate, using independent checks where feasible and retaining failed or partial checks.

### AL570.31 — Response and deliverable synthesis

Assemble a user-facing response from verified artifacts, preserve material caveats and uncertainty, match requested format, and distinguish completed work from proposed next steps.

### AL570.32 — Interruption and recovery management

Handle interruption, cancellation, timeout, process crash, or resource exhaustion by checkpointing state, recording unfinished obligations, and avoiding false completion.

### AL570.33 — Multi-timescale goal coordination

Coordinate immediate, session, project, and long-horizon goals while preventing lower-priority routines from silently overriding the active user objective.

### AL570.34 — Cognitive trace and event sourcing

Record append-only events for goal changes, scheduling, invocation, results, errors, switching, decisions, and completion; support reconstruction of any cognitive cycle.

### AL570.35 — Learning proposal generation

Convert repeated process outcomes into candidate strategy or capability improvements with evidence, counterexamples, impact analysis, and owner review; no automatic self-modification.

### AL570.36 — Governance and policy enforcement

Apply safety, privacy, licensing, data-retention, resource, and human-approval policies consistently across all orchestrated capabilities.

### AL570.37 — Continuity and identity of task state

Maintain stable task and project identity across turns and sessions using explicit state versions, provenance, resumable checkpoints, and conflict-aware reconciliation.

### AL570.38 — Orchestration evaluation

Evaluate control policies on versioned scenarios for goal fidelity, completion accuracy, calibration, resource efficiency, interruption recovery, and safety; retain per-dimension metrics.

### AL570.39 — Human oversight and escalation

Escalate high-impact, irreversible, ambiguous, or policy-sensitive decisions with a compact but complete evidence package and explicit unresolved questions.

### AL570.40 — Cognitive cycle closure

Close a cycle only after completion verification, unresolved-work disposition, trace persistence, user-facing status, and safe release or retention of resources.

## 13. Required artifacts

GoalRecord, GoalRevision, GoalGraph, GoalConflict, CompletionPredicate, CapabilityContract, CapabilityVersion, OrchestrationPlan, ProcessInvocation, ProcessResult, WorkingContextSnapshot, ContextSummary, AttentionAllocation, InterruptionRecord, TaskCheckpoint, ResumeValidation, ResourceBudget, ResourceReservation, ResourceActual, SubgoalSchedule, ProgressAssessment, MetacognitiveSignal, StrategyChange, IntegrationValidation, ArtifactLineage, DecisionBrief, AuthorizationRecord, ExecutionObservation, SideEffectRecord, CompletionVerification, DeliverableManifest, CognitiveEvent, ReplaySnapshot, LearningProposal, PolicyApproval and CycleClosureRecord.

Every artifact includes stable ID, schema version, provenance, creation event, task/project identity, access label and revision. Mutable projections are derived from append-only events; no artifact silently overwrites its historical predecessor.

## 14. Acceptance criteria

The specification is ready for implementation design when: goal state can be reconstructed; explicit and inferred intent remain separate; process invocation is contract-checked; working context is bounded and source-linked; attention and switching decisions are explainable; resource exhaustion cannot masquerade as success; process outputs are integrated without provenance loss; monitoring triggers reversible adaptation; external actions require explicit authorization; completion is predicate-verified; and learning proposals cannot self-activate.

## 15. Implementation boundary

L1 documentary specification only. No executable scheduler, cognitive runtime, persistent event store, SQL migration, task manager, process broker, benchmark, calibration run or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
