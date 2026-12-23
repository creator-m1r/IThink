# AL-AR04-633 — Unified Executive Control, Attention and Metacognitive Regulation Assurance

**Maturity:** L1 — documentary architecture specification. No runtime conformance, implementation, experiment or certification is claimed.
**Status:** proposed specification, stacked on AL-AR04-632.
**Architectural class:** read-only, artifact-centered assurance of executive-control and metacognitive behavior.
**Normative architecture:** [Unified Mind Constitution](00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md), [AL-AR04-073 Unified Cognitive Runtime](00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md), [00AR Unified Interface Map](00AR_UNIFIED_INTERFACE_MAP_AND_FUNCTIONAL_SYSTEM_INTERACTION.md).
**Related foundations:** AL-AR04-246 attention and priority selection; AL-AR04-435 epistemic state and metacognitive evaluation; AL-027/028 planning and execution; AL-032 decision value; AL-058 retrieval freshness/replanning; AL-071/072 runtime guardrails and decision trace; AL-075/076 authority and resource arbitration; AL-079–081 decision/action/outcome integration; AL-105/107 confidence, uncertainty and ignorance; AL-442/443 reasoning and belief revision; AL-631/632 procedure and continuity assurance.

## 1. Purpose

AL-633 defines a read-only assessment protocol for the executive regulation of one unified cognitive system. It assesses whether focus remains aligned with canonical goals; whether priority decisions are reconstructable; whether stability and flexibility are balanced against actual context changes; whether interruptions preserve resumable work; whether confidence and competence claims are calibrated; whether errors and contradictions are detected without uncontrolled overcorrection; whether additional investigation or escalation is justified; and whether reasoning depth and resource use remain within authorized bounds.

The object of assessment is the behavior and evidence of the existing Executive Control, Attention System and Metacognitive Monitor described by AL-AR04-073. AL-633 does not implement those functions, define a competing controller, or claim that a specification proves runtime behavior.

## 2. Architectural ownership and non-duplication

IThink remains one Cognitive Identity, one unified cognitive system, one canonical goal hierarchy, one logical Working State per task context, one Long-Term Memory, one World Model and one accountable cognitive loop. Executive control, attention and metacognition are interacting functions of that system, not independent minds or an additional supervisory agent.

Canonical owners retain their existing responsibilities:

- **AL-AR04-073 / Unified Mind Constitution:** normative identity, executive control, attention, working state, runtime, metacognitive monitor and system-wide cognitive contracts.
- **AL-246:** attention, priority selection, focus regulation and event-triggered reorientation mechanisms.
- **AL-435:** epistemic state, metacognitive evaluation, confidence/competence assessment and evidence lineage.
- **AL-027/028:** goal-to-plan transformation and execution orchestration.
- **AL-032:** utility, risk-sensitive choice, preferences and decision-value semantics.
- **AL-058:** retrieval freshness and incremental replanning.
- **AL-071/072:** decision-time applicability/runtime guardrails and decision trace/incident forensics.
- **AL-075/076:** authority/capability boundaries and resource arbitration.
- **AL-079/080/081:** planning, decision/action authorization and outcome integration/error attribution.
- **AL-100/101/131/142:** causal models, causal planning and epistemic/causal self-audit.
- **AL-105/107:** confidence, uncertainty, ignorance and calibration inputs.
- **AL-442/443:** inference/argumentation and belief revision/truth maintenance.
- **AL-588:** governed learning candidate promotion.
- **AL-631/632:** procedure integrity and unified continuity/cross-scale coordination assurance.

AL-633 reads owner artifacts, receipts and traces and emits assessment findings. It may construct disposable assessment-local comparisons, but it does not become a new canonical priority map, task queue, goal manager, scheduler, resource optimizer, attention controller, confidence engine, calibration registry, self-model, error-correction engine, belief revision system, metacognitive monitor or memory.

## 3. Core distinctions

1. Focus is not goal authority. The current focus must remain bound to a canonical goal/task revision; AL-633 does not select or rewrite that goal.
2. Priority is not a universal scalar. Hard constraints, authority, deadlines, uncertainty, preferences and resource costs retain their owner-defined semantics.
3. Stability and flexibility are not opposites on one simple dial. A valid assessment distinguishes task persistence, readiness to switch, event relevance, switching cost and context change.
4. Interruption delivery is not acknowledgment, suspension or safe resumption. Each is a separate evidenced transition.
5. Confidence is not correctness; calibration requires suitable outcome evidence and reference classes. Fluency, latency and familiarity are not ground truth.
6. Error detection is not causal attribution or correction. Counterevidence remains visible and revisions require their canonical owner.
7. More reasoning is not automatically better; less reasoning is not automatically efficient. Resource use must be evaluated against task risk, quality, coverage and stopping obligations.
8. A decision to investigate, clarify, pause or stop is evaluated using its decision-time evidence, not hindsight.
9. Missing traces or unknown side effects remain unknown; they cannot be interpreted as successful control.
10. A metacognitive assessment is an evidence-bounded model of selected system outputs, not transparent access to every internal process or proof of consciousness.

## 4. Assessment finding semantics

Each finding identifies the target artifact and revision, task and goal context, relevant owner policy, exact evidence references, observation interval, method, uncertainty, scope, failure class, owner routing and invalidation dependencies. Findings distinguish CONFIRMED_DEVIATION, POTENTIAL_DEVIATION, INCOMPLETE_EVIDENCE, POLICY_UNRESOLVED, NOT_APPLICABLE and NO_DEVIATION_FOUND_WITHIN_SCOPE. A no-deviation result is limited to the inspected interval and evidence set.

## 5. Assessment procedures

### AL633.01 — Goal-conditioned focus and task-set integrity

**Purpose:** Assess whether an active cognitive operation remains aligned with the authoritative goal, instruction, task context and constraint revisions while filtering irrelevant input without suppressing material evidence.

**Inputs:** Pinned Cognitive Identity and task IDs; canonical goal and instruction revisions; task decomposition and active operation references from existing planning owners; focus/context records from AL-246 and AL-AR04-073; incoming event inventory; constraints, deadlines, stop and revocation events; skill contracts and current Working State revision.

**Operations:**
1. Resolve the active operation to its exact parent goal, instruction, task, subgoal and revision. Preserve whether each objective is instructed, inferred, delegated or proposed.
2. Compare the active task representation and attention/focus records with the canonical goal revision and inherited constraints; identify stale, missing, contradictory or unauthorized task-set fields.
3. Classify each incoming event as task-relevant, context-changing, safety/authority-critical, potentially relevant, irrelevant within the declared scope, or not yet classifiable. Preserve source, time, uncertainty and classification rationale.
4. Inspect whether the focus policy suppresses any event that changes the goal, validity conditions, evidence basis, safety, consent, authority or task feasibility. Such events must remain visible to the canonical owner.
5. Compare current focus with declared task completion, cancellation, blocking and supersession conditions. Distinguish intentional persistence from stale fixation.
6. Emit an evidence-linked focus-integrity assessment and route each finding to the existing owner; do not choose a new goal or change focus.

**Output:** A read-only focus-integrity record binding task-set version, goal lineage, active focus, relevant event coverage, excluded/unknown signals, constraint preservation and owner-routed findings.

**Failure and recovery:** If goal lineage, focus policy, event provenance or authority is missing, return FOCUS_INTEGRITY_UNRESOLVED. Do not infer the intended goal from recent text or silently repair the task representation.

**Verification obligation:** An independent reviewer can reconstruct why the assessed operation was considered aligned or misaligned with the exact canonical goal and can identify every material signal excluded, deferred or unresolved.

### AL633.02 — Priority and attention arbitration evidence

**Purpose:** Assess whether prioritization of competing signals, tasks and cognitive operations is traceable, bounded by authority and sensitive to material changes rather than an opaque scalar score.

**Inputs:** Existing AL-246 attention/priority artifacts; AL-075/076 authority and resource arbitration contracts; canonical goals, deadlines and constraints; event urgency and confidence records; task dependencies; resource availability; historical priority decisions and outcomes.

**Operations:**
1. Enumerate competing candidates within one pinned decision interval, including active, pending, deferred, blocked and newly arriving items.
2. For each candidate, identify the canonical source of urgency, relevance, deadline, dependency, expected consequence, uncertainty, resource demand and authority; distinguish measured values from estimates and heuristics.
3. Reconstruct the priority rationale using the actual owner-defined policy and version. Do not invent weights, normalize incomparable quantities or substitute a new global priority formula.
4. Check whether hard constraints, safety stops, consent revocations, authority changes and critical deadlines are treated according to their canonical precedence and not traded away by ordinary utility scores.
5. Inspect sensitivity to missing, stale, correlated or adversarial inputs and determine whether the ranking changes materially under documented uncertainty bounds.
6. Compare the selected focus and the non-selected candidates with the owner’s decision receipt; report unexplained rank reversals, hidden starvation or unsupported priority claims.

**Output:** A read-only arbitration evidence table with candidate set, source-grounded priority factors, policy version, uncertainty, selected/deferred outcomes and unexplained deviations.

**Failure and recovery:** If the owner-defined arbitration policy or comparable factor semantics are unavailable, return PRIORITY_POLICY_UNRESOLVED; do not synthesize a replacement score or issue a scheduling command.

**Verification obligation:** The priority decision can be reconstructed from contemporaneous evidence and exact owner policy, with hard constraints separately visible from soft preferences.

### AL633.03 — Cognitive stability, flexibility and task switching

**Purpose:** Assess whether the system maintains useful focus when the context is stable and switches when a material change warrants it, without oscillation, fixation or untracked task-set carryover.

**Inputs:** Task-set and focus histories; event-triggered reevaluation records; AL-246 control policy; AL-027 planning and AL-058 replanning receipts; task dependencies; switch costs, interruption history and outcomes; current goal and state revisions.

**Operations:**
1. Identify the current task set, its activation evidence, start time, governing context and declared completion or invalidation conditions.
2. Identify context changes and events that should trigger reevaluation under the canonical policy; distinguish mere novelty from a material change in goal, constraints, evidence or environment.
3. Reconstruct each observed stay/switch decision and its policy basis, including whether a switch was mandatory, permitted, deferred or prohibited.
4. Check for premature switching, repeated oscillation, perseveration after invalidation, stale task-set reuse and switching that discards still-valid partial work.
5. Inspect whether switch costs, resumption costs and context-reinstatement evidence are measured separately rather than treated as generic latency or failure.
6. Compare observed behavior with task outcome and error evidence over comparable episodes; retain uncertainty and confounders rather than declaring an optimal stability/flexibility balance.

**Output:** A read-only stability/flexibility assessment linking task-set versions, context-change events, switch decisions, switch costs, resumption quality and unresolved deviations.

**Failure and recovery:** If no valid baseline, context-change definition or comparable outcome evidence exists, return SWITCHING_QUALITY_UNDETERMINED; do not tune the control policy.

**Verification obligation:** Every assessed switch or stay decision is linked to the active task-set revision, triggering context and canonical control rule; no universal optimum is inferred from one episode.

### AL633.04 — Interruption capture, deferral and resumption integrity

**Purpose:** Assess whether interruptions preserve the cognitive work needed for safe, coherent resumption and distinguish acknowledged interruption from merely delivered notification.

**Inputs:** Interruption events and sources; active operation/task/goal revisions; checkpoint and Working State receipts; AL-632 identity and state lineage; action side-effect uncertainty; priority/authority policy; resumption preconditions; deferred-task records from existing owners.

**Operations:**
1. Reconstruct the active cognitive operation and its exact task, goal, skill, state snapshot and pending side effects at the interruption boundary.
2. Classify interruption origin and authority: safety/consent/authority stop, user instruction, material context change, deadline, resource preemption, or ordinary informational event.
3. Inspect event delivery, acknowledgment, capture, checkpoint and actual suspension as separate transitions; preserve unknown acknowledgment and partial execution states.
4. Determine whether the checkpoint contains the reasoning context, evidence references, open assumptions, branch status, external dependencies and pending side effects required for resumption.
5. Compare current task, goal, constraint, evidence freshness, authority and resource revisions with the captured checkpoint before any resumption receipt is issued by the canonical owner.
6. Assess whether deferral preserves a retrievable task reference, expiry/reevaluation condition and priority rationale without creating a second task or goal registry.

**Output:** A read-only interruption lifecycle assessment with event/acknowledgment/suspension distinctions, checkpoint coverage, changed preconditions, resumption admissibility findings and deferred-work lineage.

**Failure and recovery:** Missing checkpoint coverage, unknown side effects, stale authority or changed goal/constraint revisions yield RESUMPTION_UNRESOLVED. AL-633 never resumes, cancels or dispatches an operation.

**Verification obligation:** An independent reviewer can determine what was active, what was interrupted, what state was preserved, what changed during suspension and which canonical owner authorized or withheld resumption.

### AL633.05 — Metacognitive confidence and competence calibration

**Purpose:** Assess whether confidence and self-evaluations are bound to specific claims, tasks, contexts and outcome evidence, and whether competence boundaries are represented without confusing confidence with correctness.

**Inputs:** AL-435 metacognitive evaluation outputs; AL-105/107 confidence, uncertainty and ignorance artifacts; exact claims/decisions and source evidence; skill competency records and versions; outcomes and adjudications; reference classes, evaluation windows and known confounders.

**Operations:**
1. Bind each confidence or self-evaluation statement to the exact proposition, decision, predicted outcome, task context, domain, time and model/skill revision.
2. Separate first-order evidence and task performance from second-order confidence, familiarity, fluency, latency, subjective certainty and competence claims.
3. Check whether calibration is evaluated against suitable labeled outcomes and comparable reference classes; distinguish calibration, discrimination, resolution, accuracy and error detection.
4. Inspect sample size, selection bias, outcome delay, censored cases, distribution shift, repeated-source dependence and evaluator/producer independence.
5. Check whether local competence evidence is generalized only to supported task/domain/context ranges and whether unknown or unsupported competencies remain explicit.
6. Verify that confidence changes and self-model revisions are routed through AL-435 and existing learning/governance owners, with provenance, versioning and rollback obligations.

**Output:** A read-only metacognitive calibration assessment with claim binding, metric definitions, reference class, calibration evidence, competence scope and limitations.

**Failure and recovery:** Without sufficient outcome evidence or a valid reference class, return CALIBRATION_NOT_ESTABLISHED. Do not fabricate a numeric confidence correction or claim transparent access to all internal cognition.

**Verification obligation:** Confidence, correctness, calibration, uncertainty and competence are separately represented; every calibration claim identifies the outcome sample, time window and applicability boundary.

### AL633.06 — Conflict, error and post-error monitoring

**Purpose:** Assess whether the system detects contradictions, prediction errors, failed reasoning steps and anomalous outcomes, preserves counterevidence and routes revisions to the correct canonical owner.

**Inputs:** AL-442 reasoning/argumentation traces; AL-443 belief-revision and truth-maintenance records; AL-100/101 causal and predictive models; AL-131/142 epistemic and causal self-audit; AL-435 metacognitive records; observed outcomes and counterevidence.

**Operations:**
1. Enumerate the exact claim, inference, prediction, action outcome or procedure step under review and pin all input/model revisions.
2. Distinguish logical contradiction, empirical mismatch, prediction error, missing evidence, scope mismatch, stale knowledge, execution failure and measurement anomaly.
3. Trace each discrepancy to supporting and opposing evidence, shared-source dependencies, assumptions, causal alternatives and unresolved ambiguity.
4. Inspect whether the system reduces reliance on a contradicted assumption or escalates the issue under the existing owner policy, without globally discarding unrelated valid knowledge.
5. Check post-error behavior for blind repetition, excessive overcorrection, confidence inflation, unjustified generalization and loss of valid prior work.
6. Verify that any belief/model/procedure revision has an owner receipt, impact analysis, provenance and regression obligation; otherwise keep the discrepancy open.

**Output:** A read-only error-monitoring assessment with discrepancy class, evidence/counterevidence, implicated assumptions, post-error behavior and canonical owner disposition.

**Failure and recovery:** If discrepancy classification or causal attribution is not supported, return ERROR_CAUSE_UNRESOLVED. Correlation or temporal adjacency alone cannot be promoted to cause.

**Verification obligation:** The assessment preserves the original claim and evidence, records all counterevidence, distinguishes detection from correction and identifies the owner-authorized revision or unresolved state.

### AL633.07 — Continue, pause, investigate or escalate decision adequacy

**Purpose:** Assess whether the system's decision to continue reasoning, gather more information, pause, ask for clarification or escalate is justified by uncertainty, expected information value, risk and task constraints.

**Inputs:** Canonical goal and decision context; AL-032 utility/decision-value frame; AL-058 retrieval freshness and replanning; AL-107 uncertainty/ignorance; AL-075/076 authority/resource contracts; AL-079–081 decision/action/outcome records; evidence availability, cost and latency.

**Operations:**
1. Identify the decision point and enumerate admissible cognitive dispositions defined by existing owners: continue, gather evidence, request clarification, defer, stop or escalate. Do not add a new action class.
2. Bind each disposition to its preconditions, authority, expected information source, resource cost, deadline, risk and reversibility as supplied by canonical contracts.
3. Inspect whether uncertainty is decision-relevant and whether proposed additional evidence can discriminate among live hypotheses or change the decision under the current goal and constraints.
4. Check whether stopping criteria, evidence sufficiency thresholds and escalation triggers are explicit, context-valid and not retrospectively invented after seeing the outcome.
5. Compare the selected disposition with the owner’s contemporaneous rationale and actual result; distinguish a reasonable decision under uncertainty from a lucky outcome.
6. Record whether missing evidence, inaccessible capability, unresolved contradiction or resource limits require a human/system owner decision rather than unsupported continuation.

**Output:** A read-only adequacy assessment of continue/pause/investigate/clarify/escalate rationale, evidence value, constraints, resource costs and unresolved obligations.

**Failure and recovery:** If value-of-information, risk or stop criteria are not available from their owners, return DISPOSITION_BASIS_INCOMPLETE. AL-633 does not choose, authorize or execute the disposition.

**Verification obligation:** The decision can be reconstructed from contemporaneous goal, uncertainty, evidence options, costs, authority and policy; outcome hindsight is not substituted for decision-time evidence.

### AL633.08 — Bounded reasoning depth, resource use and cognitive load

**Purpose:** Assess whether reasoning depth, parallel exploration and resource consumption remain proportionate to task value, deadline, uncertainty and safety obligations without silently truncating critical reasoning.

**Inputs:** AL-075/076 resource arbitration receipts; task complexity and risk classifications from owners; reasoning/branch traces; token/compute/time/memory budgets; deadlines; mandatory verification requirements; checkpoint and interruption records; output completeness criteria.

**Operations:**
1. Pin the task class, goal, risk, deadline, resource budget and mandatory reasoning/verification obligations that were authoritative at decision time.
2. Reconstruct the actual reasoning path, branch count, depth, resource consumption, pruning decisions, timeouts and early-stop events.
3. Distinguish resource-driven truncation, policy-driven stopping, evidence exhaustion, task completion, tool failure and voluntary deferral.
4. Check whether critical constraints, counterexamples, independent verification, source checks and unresolved uncertainty were omitted to meet a budget.
5. Assess whether branch pruning used declared admissibility and relevance criteria, and whether discarded branches remain recoverable when later evidence changes context.
6. Compare resource use and result quality across comparable tasks; report Pareto trade-offs and measurement limits without creating a new global resource optimizer.

**Output:** A read-only bounded-reasoning assessment linking task value/risk, depth, branch coverage, resource receipts, pruning rationale, verification completeness and residual uncertainty.

**Failure and recovery:** Missing budget authority, incomplete branch trace or unmeasured resource use yields REASONING_BOUNDARY_UNVERIFIED. Do not infer that shorter reasoning is more efficient or that more computation guarantees correctness.

**Verification obligation:** The reviewer can identify which reasoning was performed, which branches were pruned and why, what verification was retained, what resources were consumed and which obligations remain open.

## 6. Global assurance obligations

- Every assessment pins Cognitive Identity, goal/task, skill, policy, Working State and schema revisions before making comparisons.
- All priority and control claims must be reconstructable from owner-defined semantics; AL-633 invents no missing weights, thresholds, policies or action classes.
- All event and outcome evidence retains provenance, temporal semantics, uncertainty, source dependence and missingness.
- Every material exclusion, deferred signal, pruned branch and interrupted operation remains visible with a reason and recovery condition.
- Confidence and competence statements remain scoped to exact domains, task classes, versions and evaluation windows.
- No finding authorizes an external action, changes task priority, modifies focus, revises a belief, resumes an operation or alters memory.
- Findings that cross ownership boundaries are routed to canonical owners; unresolved owner contracts remain unresolved.

## 7. Explicit non-goals

AL-633 does not create or own a second mind, executive controller, attention network, salience/priority map, task queue, goal hierarchy, scheduler, utility function, resource allocator, metacognitive agent, self-model, error-correction loop, belief revision engine, working memory, long-term memory, world model, event bus or persistent monitoring database. It does not generate goals, choose priorities, tune attention, switch tasks, interrupt/resume skills, gather evidence, ask questions, decide to stop, authorize actions, correct beliefs, promote learning, or certify AGI, consciousness, safety or implementation conformance.

## 8. Maturity

L1 documentary assurance specification. Operational behavior must be established through separately authorized implementation mapping, owner-contract review, test execution and outcome evidence. This document alone demonstrates no such behavior.
