# AL-AR04-441 — Executive Cognitive Control, Goal Maintenance & Coordinated Reasoning

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-440 Cognitive Working Memory, Active Mental State & Context Continuity.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-441 specifies the executive control mechanism by which the unified IThink cognitive identity organizes its own ongoing cognitive operations around authorized goals, maintains operative task rules, selects the next cognitive operation, monitors progress and conflict, inhibits incompatible or premature operations, detects stalls and dead ends, and adjusts the reasoning trajectory while preserving provenance and context.

AL-441 is not a second general-purpose workflow engine and not the strategic decision-maker. It governs **the control of thought**: which authorized cognitive operation should be prepared or executed next, under what task rules, with what preconditions, what evidence of completion, and what corrective response when execution diverges from the goal.

The executive control loop is distinct from:
- AL-427 deciding what outcomes are valuable, choosing among strategic options and evaluating trade-offs;
- AL-420 orchestrating workflows, task lifecycles, services and execution handoffs;
- AL-439 allocating attention and access to processing;
- AL-440 maintaining active working representations and continuity;
- AL-434 governing physical compute, memory, energy and homeostatic budgets;
- AL-429 owning scientific inquiry and hypothesis/evidence lifecycle;
- AL-435 maintaining epistemic self-state and metacognitive assessment.

AL-441 receives an authorized goal and task context, constructs or activates an operative control configuration, identifies eligible cognitive operations, evaluates their control preconditions, dispatches one or more bounded operations through their owners, monitors their outputs, compares observed progress with expected progress, and updates the control state. It may recommend replanning or escalation but cannot silently redefine the goal or fabricate success.

AL-441 answers:
- Which goal is currently authorized and operative?
- Which subgoals and constraints must remain active?
- Which cognitive operation is eligible next, and why?
- What must be true before that operation can execute?
- Which operations conflict, depend on one another, or must be inhibited?
- How does the mind detect that a reasoning step failed, stalled, diverged or produced an unexpected result?
- When should the current control policy persist, adapt, suspend or request a new plan?
- How can a goal remain stable without becoming rigid when evidence or context changes?
- How can multiple goals be coordinated without allowing one to silently erase another?
- How can the system explain why it performed a particular cognitive operation?

## 2. Ownership and architectural boundaries

| Owner | Canonical responsibility | AL-441 interface |
|---|---|---|
| AL-073 | unified Cognitive Identity/runtime | one shared executive-control state; no independent executive agent |
| AL-113 / AL-423 | canonical cognitive state and World Model | supply versioned state and world constraints |
| AL-118 | retrieval | retrieve task rules or prior control configurations when requested |
| AL-120 | typed bindings and constraints | validate operation inputs, outputs and preconditions |
| AL-121 | skill composition | expose eligible skill capabilities and their contracts |
| AL-413 | durable knowledge governance | govern durable updates to control policies and learned rules |
| AL-417 | real-world observation/action supervision | supervise external action execution and effects; AL-441 does not bypass it |
| AL-418 | episodic/temporal memory | provide prior task episodes and outcomes |
| AL-420 | unified workflow orchestration | owns workflow/task lifecycle, external scheduling and service coordination |
| AL-427 | value evaluation and strategic choice | supplies authorized goal/priority decisions and resolves strategic trade-offs |
| AL-429 | scientific inquiry | owns scientific questions, hypotheses, study design, evidence evaluation and conclusions |
| AL-434 | homeostasis and hardware resource budget | supplies hard resource grants and throttling |
| AL-505 | cross-owner temporal coordination contracts | supplies clock-aware readiness, temporal constraints and auditable handoff records; does not schedule or dispatch |
| AL-435 | epistemic self-state/metacognition | supplies confidence, uncertainty, limitations and self-monitoring assessments |
| AL-436 | cognitive integration and meaning construction | constructs integrated meaning from information |
| AL-437 | conceptual abstraction and hierarchical generalization | supplies abstraction operations and validates abstraction ownership |
| AL-438 | curiosity/opportunity discovery | supplies opportunity candidates; cannot force them into current goal |
| AL-439 | attention and resource allocation | allocates attentional access to targets and control signals |
| AL-440 | working memory and context continuity | stores active goals, task sets, intermediate results, open variables and checkpoints |
| AL-441 | executive cognitive control | governs cognitive operation sequencing, goal maintenance, control monitoring and corrective transitions |

**Boundary rules**

1. AL-441 governs cognitive control policy, not external workflow execution.
2. AL-441 may select an operation from an authorized eligible set; it may not make strategic value judgments reserved for AL-427.
3. AL-441 may request attention allocation; it does not directly control AL-439.
4. AL-441 reads and updates working control state through AL-440 contracts; it does not own working-memory storage.
5. AL-441 monitors scientific reasoning process but delegates scientific inquiry semantics and evidence verdicts to AL-429.
6. AL-441 can inhibit an operation because its preconditions are unmet, unsafe, unauthorized or inconsistent; it cannot override AL-417 safety/authorization gates.
7. AL-441 may detect that the goal is no longer viable and request AL-427/420 intervention; it cannot silently rewrite the goal.
8. AL-441's operation selection is not a claim of subjective intention, consciousness or human-equivalent executive function.

## 3. Operational definitions

- **Authorized goal:** a goal accepted from an owner with authority to establish or approve it, including source, scope, constraints, validity and version.
- **Operative goal:** the currently active goal representation used to control cognitive operations.
- **Goal stack:** a structured set of active goal, subgoal, parent-child dependency and suspension relations; not a simple untyped list.
- **Goal hierarchy:** explicit decomposition and dependency structure connecting higher-level outcomes to lower-level subgoals and operations.
- **Goal constraint:** condition that must remain satisfied while pursuing a goal, including safety, scope, resources, evidence requirements and permissions.
- **Task set:** operative representation of task-relevant input, rules, mappings, expected outputs and stop conditions; AL-440 stores it, AL-441 controls its selection and activation.
- **Control state:** versioned executive state containing operative goal, task set reference, eligible operations, dependencies, inhibition conditions, monitoring expectations and recovery state.
- **Cognitive operation:** bounded operation owned by a cognitive subsystem or skill, with declared inputs, preconditions, outputs, side effects, resource estimate and verification contract.
- **Operation candidate:** proposed cognitive operation not yet authorized for execution.
- **Eligibility:** condition that an operation is permitted and its required inputs/preconditions are satisfied.
- **Readiness:** eligibility plus available dependencies, context, resource grant and valid task control configuration.
- **Operation selection:** choice of the next eligible cognitive operation according to goal progress, dependency constraints, control policy and owner rules; not strategic outcome choice.
- **Control policy:** versioned rule set governing goal maintenance, operation eligibility, sequencing, inhibition, monitoring and recovery.
- **Proactive control:** preparation and maintenance of goal-relevant control settings before an expected interference or operation.
- **Reactive control:** correction after detected conflict, error, unexpected input or divergence.
- **Goal maintenance:** preservation of operative goal and constraints across intermediate steps, interruptions and distractions.
- **Goal shielding:** protection of goal-relevant control configuration against incompatible or irrelevant interference.
- **Goal revision:** explicit owner-authorized change to goal content, scope, priority or constraints.
- **Conflict signal:** evidence that simultaneously active goals, task rules, operations, premises or constraints cannot all be satisfied as currently represented.
- **Conflict monitoring:** detection and classification of incompatible control demands, competing rules, failed preconditions or inconsistent outcomes.
- **Performance monitoring:** comparison of expected and observed operation results, progress, errors, resource use and stopping conditions.
- **Progress evidence:** recorded observation that a subgoal or required condition has been satisfied to a specified standard.
- **Control error:** mismatch between intended control state and actual operation/state transition.
- **Deviation:** observed difference between expected and actual operation result or trajectory.
- **Dead end:** a state in which no eligible operation can advance the active goal under current constraints.
- **Stall:** lack of meaningful progress over a declared number/time/resource window despite operations being attempted.
- **Recovery policy:** bounded and auditable set of corrective responses to control errors, stalls, conflicts and dead ends.
- **Inhibition:** temporary blocking of an operation or response due to precondition, conflict, safety, authorization or policy failure.
- **Deferral:** preserving an operation candidate for later reconsideration without treating it as failed.
- **Replanning request:** request to an authorized planner/decision owner to revise the plan or goal structure.
- **Control handoff:** transfer of a decision or execution responsibility to its canonical owner.
- **Control debt:** accumulated unresolved control obligations such as repeated deferrals, unverified outputs, unresolved conflicts or overdue checkpoints.
- **Goal drift:** unintended divergence of operative goal from authorized goal.
- **Control drift:** unintended divergence of actual operation sequence or policy from the declared control plan.
- **Control checkpoint:** versioned snapshot of goal stack, task set, operation history, pending obligations, policy and owner revisions.
- **Termination condition:** explicit condition for goal completion, valid suspension, cancellation or escalation.
- **Control explanation:** traceable account of why an operation was selected, inhibited, repeated, interrupted or handed off.

## 4. Normative principles

1. **One cognitive identity.** Executive control is a shared capability of IThink, not a separate agent or independent mind.
2. **Authorized goals only.** Every operative goal must have a source, authority, scope, version and validity.
3. **Goal and plan are distinct.** A plan may change while the authorized goal remains stable; a goal change requires explicit authority.
4. **Goal and value choice are distinct.** AL-427 owns strategic value evaluation and selection among outcomes.
5. **Cognitive control and workflow orchestration are distinct.** AL-420 owns external task lifecycle and service orchestration.
6. **Control state is explicit and versioned.** No hidden prompt-only or implicit task state is treated as authoritative.
7. **Subgoals preserve parent links.** Decomposition cannot silently detach a subgoal from its parent goal or constraints.
8. **Constraints propagate.** Safety, scope, evidence, permission and resource constraints remain attached to dependent subgoals and operations.
9. **Operation contracts are mandatory.** Each dispatchable operation declares inputs, preconditions, owner, outputs, side effects, resource estimate and verification.
10. **Eligibility precedes selection.** An operation with unmet preconditions is not eligible regardless of apparent usefulness.
11. **Readiness is not execution.** A ready operation may still be deferred, inhibited or awaiting authorization.
12. **No fabricated operation success.** Completion requires output evidence and the owning subsystem's verification contract.
13. **Proactive and reactive control are distinct.** Preparation and after-error correction must be separately represented and measured.
14. **Goal shielding is bounded.** Protecting a goal must not suppress valid evidence, safety signals or authorized goal revisions.
15. **Stability and flexibility are separately governed.** The system must neither switch goals on every disturbance nor persist blindly after material change.
16. **No universal control scalar.** Goal relevance, dependency readiness, conflict, progress, uncertainty, resource cost and urgency remain separate dimensions.
17. **Conflict is a signal, not a verdict.** Detected conflict must be classified and routed to the owner capable of resolving it.
18. **Monitoring compares declared expectations with observations.** An undocumented expectation cannot be used to claim a performance error.
19. **Progress is evidence-based.** Activity, token generation, tool calls or elapsed time alone do not prove goal progress.
20. **Subgoal completion requires criteria.** A subgoal cannot be marked complete merely because its operation returned.
21. **Dead ends are explicit.** If no eligible operation exists, control enters a blocked/dead-end state rather than inventing an action.
22. **Stalls are bounded and diagnosed.** Repeating the same failing operation without new evidence or policy change is prohibited.
23. **Recovery preserves history.** Retry, rollback, alternative operation, deferral and replan are distinct transitions.
24. **Retries require a reason.** Repeating an operation must identify changed inputs, changed policy, transient failure hypothesis or explicit retry allowance.
25. **Inhibition is auditable.** Every blocked operation records rule, evidence, scope, owner and reconsideration condition.
26. **No silent goal rewrite.** Goal changes route to AL-427/420 or the originating authority.
27. **No silent plan rewrite.** Material plan changes create a versioned delta and preserve the prior plan.
28. **Parallel cognitive operations require declared independence.** Shared mutable state and incompatible dependencies require synchronization.
29. **Operation concurrency is not agent multiplicity.** Parallel skills remain processes within one Cognitive Identity.
30. **Working state remains AL-440-owned.** Goal and control state are stored through explicit AL-440 interfaces.
31. **Attention remains AL-439-owned.** AL-441 requests access; it does not allocate attention directly.
32. **Physical resources remain AL-434-owned.** AL-441 consumes only granted logical/physical budgets.
33. **External action remains AL-417-governed.** Cognitive control cannot bypass observation/action authorization or verification.
34. **Scientific evidence remains AL-429-governed.** AL-441 cannot convert a control-monitoring result into scientific confirmation.
35. **Metacognitive claims remain AL-435-governed.** AL-441 consumes uncertainty/limitation reports without claiming self-awareness.
36. **Control debt is visible.** Deferred operations, pending verification and unresolved conflicts remain tracked until closed or transferred.
37. **Interruption preserves resumability.** Checkpoint before suspension when the task can be resumed.
38. **Resumption revalidates.** Goal validity, task set, premises, operation contracts, owner revisions and resource grants are checked before continuation.
39. **Fairness across goals is explicit.** A persistent high-frequency goal must not starve other authorized goals without a policy basis.
40. **Emergency interruption has priority only under declared policy.** Emergency status must be sourced and logged, not inferred from arbitrary salience.
41. **Control explanations are traceable.** Selection, inhibition, retry and handoff decisions cite the control state and evidence.
42. **Policy learning is governed.** Repeated outcomes may suggest a policy update but cannot self-modify durable policy without AL-413 governance.
43. **No biological overclaim.** Functional resemblance to executive control does not establish neural equivalence or consciousness.
44. **Temporal contracts are delegated.** AL-441 consumes AL-505 clock-domain assessments, temporal readiness, freshness, deadline and dependency evidence; AL-420 retains scheduling/dispatch and AL-073 retains runtime execution.

## 5. Control-state architecture

AL-441 defines the following logical structures. They may share physical storage with AL-440/420 where ownership contracts permit; they are not a mandate for duplicate databases.

1. **Goal registry view:** authorized goals, authorities, scope, validity and versions.
2. **Goal hierarchy view:** parent-child decomposition, dependencies, constraints and completion criteria.
3. **Operative task-set view:** currently activated rules, input filters, role mappings and stop conditions.
4. **Operation contract registry:** available cognitive operations, owners, preconditions, outputs, side effects and verification.
5. **Eligibility view:** operations currently permitted, blocked, deferred or awaiting dependencies.
6. **Control policy view:** proactive/reactive settings, conflict handling, retry, inhibition, fairness and stopping rules.
7. **Progress monitor view:** expected milestones, observed evidence, deviations, stalls and error signals.
8. **Recovery view:** retries, alternative operations, rollback requests, replanning requests and owner handoffs.
9. **Control-debt view:** unresolved obligations, deferred candidates, unverified outputs and overdue checkpoints.
10. **Audit/checkpoint view:** immutable control snapshots, ordered transitions, policy versions and explanations.

## 6. Canonical data contracts

### 6.1 AuthorizedGoal
goal_id; authority_owner; authority_ref; goal_statement_ref; goal_kind; scope; success_criteria; constraints; parent_goal_ref; priority_decision_ref; validity_interval; status; version; provenance.

### 6.2 GoalNode
goal_node_id; goal_ref; parent_node_ref; decomposition_kind; child_goal_refs; dependency_refs; constraints; completion_criteria; status; version.

### 6.3 OperativeTaskSet
task_set_ref; source_owner; source_revision; goal_ref; relevant_inputs; active_rules; role_mappings; expected_outputs; stop_conditions; context_ref; activation_reason; version.

### 6.4 CognitiveOperationContract
operation_id; owner; skill_ref; operation_kind; input_schema; preconditions; output_schema; side_effects; idempotency; reversibility; resource_estimate; verification_contract; authorization_requirements; timeout_or_budget; temporal_contract_ref; trigger_contract_ref; clock_domain_refs; cancellation_contract_ref; version.

### 6.5 OperationCandidate
candidate_id; operation_ref; goal_node_ref; dependency_refs; input_refs; precondition_results; context_compatibility; temporal_readiness_ref; temporal_dependency_refs; clock_assessment_refs; resource_grant_ref; authorization_status; eligibility_status; deferral_reason; version.

### 6.6 ExecutiveControlState
control_state_id; cognitive_identity_ref; authorized_goal_refs; operative_goal_ref; goal_hierarchy_ref; task_set_ref; control_policy_ref; eligible_operation_refs; inhibited_operation_refs; active_constraints; progress_state_ref; control_debt_ref; owner_revisions; version.

### 6.7 OperationDispatch
dispatch_id; operation_ref; candidate_ref; control_state_revision; goal_node_ref; input_refs; precondition_evidence; authorization_evidence; resource_grant_ref; dispatch_reason; expected_output; verification_contract; temporal_readiness_ref; deadline_ref; clock_domain_refs; timing_trace_ref; cancellation_contract_ref; status; timestamp.

### 6.8 OperationOutcome
outcome_id; dispatch_ref; owner; output_refs; actual_side_effects; result_status; verification_result; deviation_refs; resource_actuals; failure_class; event_time; dispatch_time; start_time; completion_time; verification_time; clock_domain_refs; timing_trace_ref; timestamp; version.

### 6.9 ProgressObservation
observation_id; goal_node_ref; expected_milestone; observed_evidence_refs; progress_class; completion_criteria_result; confidence_ref; source_owner; timestamp; version.

### 6.10 ControlConflict
conflict_id; conflict_kind; involved_goal_refs; involved_task_set_refs; involved_operation_refs; incompatible_constraints; evidence_refs; severity_class; owner_for_resolution; status; created_at; version.

### 6.11 ControlDeviation
deviation_id; dispatch_ref; expected_state; observed_state; difference; impact_scope; evidence_refs; classification; owner; status; version.

### 6.12 RecoveryPlan
recovery_id; trigger_ref; affected_goal_node; recovery_options; retry_budget; changed_inputs_required; rollback_ref; alternative_operation_refs; replan_owner; approval_requirements; stop_condition; version.

### 6.13 ControlDebtEntry
debt_id; debt_kind; source_ref; affected_goal; owner; created_at; due_or_review_condition; blocking_status; resolution_condition; status; version.

### 6.14 ControlCheckpoint
checkpoint_id; cognitive_identity_ref; authorized_goals; operative_goal; goal_hierarchy; task_set_ref; control_policy_revision; operation_history_cursor; pending_dispatches; unresolved_conflicts; control_debt_refs; progress_snapshot; owner_revisions; integrity_digest; created_at; status.

### 6.15 ControlExplanation
explanation_id; control_state_revision; selected_or_inhibited_operation; candidate_set_ref; eligibility_evidence; selection_rule; goal_progress_basis; constraints_checked; alternatives_deferred; owner_handoffs; result; timestamp.

## 7. Thirty-six algorithms

**AL441.01 — Register an authorized goal.** Receive a goal from its authority; validate authority, source, scope, success criteria, constraints, validity and version. Reject unowned or ambiguous goals. Create AuthorizedGoal and preserve the original statement. Verify the goal cannot be activated without authority evidence.

**AL441.02 — Construct the goal hierarchy.** Decompose an authorized goal into typed GoalNodes with parent links, dependencies, constraints and completion criteria. Detect circular dependencies, orphan subgoals and contradictory constraints. Preserve unresolved decomposition gaps. Verify every child has a valid parent or explicit independent authority.

**AL441.03 — Select the operative goal.** Consume goal/priority decisions from AL-427 or originating authority; verify validity, context and conflicts; activate one or more goals under the approved concurrency policy. Do not rank strategic value independently. Verify operative goal has an authorized selection record.

**AL441.04 — Maintain goal constraints.** Propagate safety, scope, evidence, permission, resource and temporal constraints through all dependent nodes and operations. For time-dependent constraints, preserve AL-505 clock domain, uncertainty, validity window, deadline class and consequence owner; never translate an unknown time into a guessed deadline. Detect constraint loss during decomposition or plan updates. Verify every dispatch references inherited constraints and the applicable temporal assessment.

**AL441.05 — Activate or construct an operative task set.** Retrieve a known task set through AL-118 or request construction from the relevant skill/owner; validate mapping to current goal and context; register with AL-440. Verify rules, expected outputs and stop conditions align with the authorized goal.

**AL441.06 — Register cognitive operation contracts.** Discover eligible operations from skill owners; validate input/output schemas, preconditions, owner, side effects, idempotency, reversibility, resource estimate and verification. For time-sensitive operations, require explicit trigger, clock domain, deadline/validity semantics and cancellation contract through AL-505. Reject incomplete contracts for autonomous dispatch. Verify owner authority and contract version.

**AL441.07 — Generate operation candidates.** Derive candidate operations from unmet goal-node requirements, available evidence, active task rules and owner capabilities. Preserve alternatives and reasons. Do not dispatch during candidate generation. Verify every candidate maps to a goal node or authorized maintenance obligation.

**AL441.08 — Evaluate operation eligibility.** Check preconditions, input availability, context compatibility, permissions, safety, dependency completion, owner status and resource grant. For time-sensitive candidates, consume AL-505 TemporalReadinessAssessment and reject stale/unknown clock assessments, expired windows, unresolved predecessor order or stale inputs. Classify READY, BLOCKED, DEFERRED, REJECTED or NEEDS_AUTHORIZATION. Verify no blocked candidate enters dispatch.

**AL441.09 — Select the next cognitive operation.** Select among eligible candidates using declared dependency order, goal-progress policy, control constraints and owner-provided recommendations. Keep strategic value/priority with AL-427. Record alternatives and reason. Verify selection is reproducible from candidate set and policy version.

**AL441.10 — Maintain proactive goal control.** Prepare relevant task rules, expected input patterns, required context and operation contracts before predictable cognitive demands. Record resource cost and expiry; avoid indefinite high-control maintenance. Verify proactive settings are tied to a valid goal and anticipated demand.

**AL441.11 — Apply reactive control after interference.** On conflict, unexpected input or error, identify affected task rules and active operations; temporarily strengthen shielding, inhibit unsafe operations or request attention reallocation. Preserve incoming evidence and allow authorized override. Verify correction is proportional and reversible.

**AL441.12 — Shield goals from irrelevant interference.** Detect input or operation proposals unrelated to active goal and current constraints; defer or route them without corrupting operative task set. Do not suppress safety, contradiction or goal-revision evidence. Verify shielding policy contains explicit exceptions.

**AL441.13 — Monitor goal maintenance and goal drift.** Compare current operative goal, hierarchy, task set and constraints with authorized versions at control checkpoints. Detect accidental scope change, missing constraints or orphaned subgoals. Verify drift creates a deviation record and blocks affected operations where necessary.

**AL441.14 — Monitor operation execution.** Track dispatch state, owner acknowledgement, output arrival, side effects, timeout and verification contract. Consume AL-505 ExecutionTimingRecord and preserve queue, dispatch, start, completion, integration and verification times in their declared clock domains. Distinguish timeout from non-execution and cancel request from confirmed cancellation. Distinguish dispatched, running, returned, verified, failed, cancelled and unknown. Verify no return is equated with success.

**AL441.15 — Evaluate progress against milestones.** Compare observed evidence with explicit completion criteria for goal nodes. Classify progress as ADVANCED, UNCHANGED, REGRESSED, UNCERTAIN or COMPLETE. Activity metrics alone are insufficient. Verify each progress claim cites evidence and criteria.

**AL441.16 — Detect control conflicts.** Compare active goals, task sets, operation preconditions, constraints and expected outputs for incompatibility. Classify conflict and route it to the correct owner. Preserve conflicting representations until resolved. Verify conflict does not trigger silent deletion.

**AL441.17 — Detect and classify control errors.** Compare expected and observed control state, operation output and state transitions. Classify missing output, invalid output, unauthorized side effect, wrong operation, stale context, dependency violation or policy violation. Verify each error has evidence and impact scope.

**AL441.18 — Detect stalls and repeated non-progress.** Track attempts, progress observations, resource use and changed conditions. Detect repeated same-operation cycles without new evidence or policy change. Enter STALLED state and trigger bounded diagnosis. Verify the stall threshold is policy-defined, not universal.

**AL441.19 — Detect cognitive dead ends.** Determine whether all candidate operations are blocked, rejected, exhausted or circular under current constraints. Distinguish genuine dead end from missing capability, missing evidence, temporary resource denial or incomplete contract. Verify the cause category is explicit.

**AL441.20 — Inhibit unsafe, premature or incompatible operations.** Apply precondition, permission, safety, dependency and conflict gates. Record inhibition reason, evidence, owner and reconsideration condition. Defer rather than discard when future eligibility is plausible. Verify no inhibition bypasses AL-417 authorization.

**AL441.21 — Manage operation retries.** Retry only when allowed by contract and budget, and when inputs, transient condition or retry rationale justify it. Before retry, consume AL-505 timeout/cancellation state, confirm whether the prior dispatch may still be running, check idempotency and side effects, and require an owner acknowledgement or explicit reconciliation rule. Use compensation/rollback owner where required. Verify repeated identical failure cannot loop indefinitely.

**AL441.22 — Select bounded recovery responses.** Choose among retry, alternative operation, additional evidence request, context restoration, rollback request, deferral, escalation or replan request according to failure class and authority. Preserve the failed path. Verify recovery action has a stopping condition.

**AL441.23 — Request plan revision.** When dependencies, constraints, evidence or capability make current plan infeasible, send structured request to AL-420/427 or originating authority with failure evidence, preserved goal and alternatives. Do not rewrite the plan silently. Verify approval and version transition.

**AL441.24 — Coordinate multiple authorized goals.** Maintain separate goal hierarchies, constraints and progress records; identify resource or logical conflicts; request AL-427 priority resolution when trade-offs are strategic. Prevent starvation using declared fairness policy. Verify one goal cannot overwrite another's state.

**AL441.25 — Coordinate parallel cognitive operations.** Permit concurrency only when operation contracts declare compatible inputs, independent mutable state or safe shared-state semantics. Use AL-440 transaction/version controls and owner synchronization; consume AL-505 partial-order, barrier and clock-uncertainty assessments where timing affects shared state. Verify dependencies and side effects cannot race silently.

**AL441.26 — Control operation sequencing and dependency closure.** Build a partial order from goal-node dependencies, preconditions and operation contracts; use AL-505 to distinguish proven temporal order from incomparable events and technical tie-breaks. Dispatch only nodes whose required predecessors are verified or explicitly waived by an authorized owner. Verify no cycle, missing predecessor or fabricated total order is hidden.

**AL441.27 — Manage control policy adaptation.** Update local control settings from observed task demand and verified outcomes using bounded, reversible policy adjustments. Keep proactive stability and switch readiness separately parameterized. Durable policy learning requires AL-413 governance. Verify no self-modification bypasses approval.

**AL441.28 — Reorient control after context or goal change.** On authorized goal revision, task change or material world update, suspend affected operations, revalidate constraints and task set, and construct a new control-state revision. Preserve prior plan and checkpoint. Verify old operations cannot continue under stale authority.

**AL441.29 — Request attention and working-memory support.** Send typed requests to AL-439 for attentional access and AL-440 for active-state updates, checkpoints and continuity validation. Include target, duration/need, dependencies and reason. Verify AL-441 does not directly mutate their owned state.

**AL441.30 — Coordinate resource constraints and throttling.** Consume AL-434 grants, estimate operation demand and react to throttle/revocation. Defer or suspend operations with resumable state; never self-allocate hardware budgets. Verify physical resource use stays within grants.

**AL441.31 — Track control debt and pending obligations.** Register unresolved verification, deferred candidates, open conflicts, overdue checkpoints, blocked dependencies and pending handoffs. Assign owner, review condition and resolution criteria. Verify no task is marked closed while blocking debt remains unaccounted.

**AL441.32 — Create control checkpoints and resume.** Snapshot goal hierarchy, task set, policy revision, operation history, pending dispatches, conflicts, debt and owner revisions through AL-440. On resume, validate goal authority, context, operation contracts, AL-505 clock assessment, deadlines, temporal windows, event cursor and resource grants. Reconcile dispatches with UNKNOWN execution state before retry. Verify stale checkpoints trigger replan or BLOCKED.

**AL441.33 — Produce control explanations.** Explain operation selection, inhibition, retry, switch, deferral and handoff using candidate set, eligibility, goal progress, constraints, policy and evidence. Distinguish observed facts from inferred rationale. Verify every explanation links to a control-state revision.

**AL441.34 — Audit executive-control integrity.** Check goal authority, hierarchy consistency, constraint propagation, task-set alignment, operation contracts, eligibility, progress evidence, conflict handling, retry bounds, control debt and owner boundaries. Output reproducible audit. Verify audit uses recorded versions.

**AL441.35 — Govern control learning and durable policy changes.** Aggregate verified control outcomes, identify candidate policy improvements, compare alternatives and submit proposals to AL-413 with evidence, scope, uncertainty and rollback plan. Do not automatically rewrite canonical algorithms. Verify policy promotion requires approval.

**AL441.36 — Complete, suspend, cancel or escalate a controlled goal.** Evaluate success criteria, pending debt, unresolved conflicts, authority and stop conditions. Mark COMPLETE only with evidence; SUSPENDED with checkpoint; CANCELLED only with authority; BLOCKED/ESCALATED with owner and reason. Verify all obligations and history remain traceable.

## 8. End-to-end executive control cycle

1. Receive an authorized goal and validate authority, scope, constraints and success criteria.
2. Construct the goal hierarchy and preserve parent-child dependencies.
3. Activate or construct the operative task set through its canonical owner and AL-440.
4. Discover operation contracts and register their versions.
5. Derive operation candidates for unmet goal nodes.
6. Evaluate preconditions, dependencies, context, authorization and resource grants.
7. Select an eligible cognitive operation under declared control policy.
8. Request attention access from AL-439 and working-state support from AL-440.
9. Dispatch through the owning cognitive subsystem; do not bypass owner gates.
10. Monitor acknowledgement, output, side effects and verification status.
11. Compare evidence with milestone criteria and classify progress.
12. Detect conflict, error, drift, stall or dead end; preserve evidence.
13. Apply bounded recovery or request owner-authorized replanning.
14. Coordinate concurrent goals and operations without identity fragmentation.
15. Track control debt and unresolved obligations.
16. Checkpoint before interruption and validate all state on resumption.
17. Explain every material control transition.
18. Close only with verified success, authorized cancellation, valid suspension or explicit escalation.

## 9. Maturity, acceptance and limits

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential detailed algorithms;
- explicit authorized goal, goal hierarchy, task set, operation contract, eligibility and control-state models;
- separation of strategic decision, cognitive control, attention, working memory, workflow orchestration and hardware resource governance;
- proactive/reactive control, goal shielding, progress monitoring, conflict/error/stall/dead-end detection and bounded recovery;
- retry/inhibition/replanning and control-debt accounting;
- multi-goal and parallel-operation safeguards;
- checkpoint/resumption and traceable control explanations;
- 63 invariants, 10 read-only projections, 96 unique validation scenarios and research dossier;
- source/index updates and structural read-back;
- no runtime, clinical, biological or empirical claims without evidence.

Known limits:
- Executive control is a family of interacting functions, not a single settled mechanism or one anatomical module.
- Cognitive-control theories differ on conflict monitoring, expected value of control, task representation and proactive/reactive balance.
- A digital operation graph is an engineering representation, not a literal neural circuit.
- Control progress measures can be gamed or mis-specified; independent verification remains necessary.
- Multi-goal fairness requires policy and authority, not merely a universal numeric score.
- Goal maintenance can become rigidity if authorized evidence and change signals are suppressed.
- Control checkpoints preserve recorded state but cannot guarantee every implicit assumption was represented.
- Computational executive control does not establish consciousness, free will or human-equivalent intention.

## 10. Research questions

1. How should the system represent goal hierarchy when subgoals are discovered dynamically?
2. Which operation-selection policies are robust under uncertain duration, incomplete contracts and changing evidence?
3. How can proactive goal maintenance be balanced against resource cost and cognitive flexibility?
4. Which conflict signals should trigger local reactive correction versus strategic escalation?
5. How should progress be measured when outputs are qualitative, delayed or only partially verifiable?
6. How can control debt be prevented from accumulating indefinitely across long-running tasks?
7. How should concurrent cognitive operations share a single working state safely?
8. How can the system distinguish a genuine dead end from an absent skill or temporarily unavailable resource?
9. How should repeated control outcomes inform policy without unsafe self-modification?
10. Which aspects of human executive control are useful functional analogies, and which depend on biological embodiment?

