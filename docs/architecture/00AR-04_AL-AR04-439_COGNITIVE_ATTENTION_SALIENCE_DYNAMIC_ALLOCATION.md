# AL-AR04-439 — Cognitive Attention, Salience Detection & Dynamic Allocation of Mental Resources

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent context:** AL-AR04-438 curiosity-driven exploration and opportunity discovery.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and central problem

AL-439 specifies how the single IThink cognitive identity dynamically selects, sustains, shifts, distributes and releases access to limited processing capacity across incoming observations, internal representations, active goals, memories, unresolved questions and ongoing cognitive procedures.

Attention is not one indivisible spotlight, a universal priority number, or an independent agent. It is a coordinated family of control operations that regulate **which information/process receives enhanced access, at what processing depth, for how long, under which task/context, with what interruption policy, and at whose resource authority**.

The system must answer:
- What deserves immediate processing, what can remain in background monitoring, and what should be temporarily suppressed?
- Which signals are goal-relevant, externally salient, internally urgent, novel, safety-relevant, or important because of selection history?
- How should competing streams share scarce working-memory slots, CPU/GPU time, memory bandwidth, retrieval capacity and reasoning depth?
- When should the system sustain focus, switch tasks, interrupt, resume, or deliberately resist a salient distraction?
- How should it notice a critical signal without allowing every unusual signal to seize control?
- How should it retain unattended but unresolved information and return to it when conditions change?
- How can the system audit attentional omissions, capture, fixation, premature switching and resource starvation?

AL-439 owns **attentional selection and allocation policy inside the unified cognitive system**. It does not own goal value, strategic choice, scientific opportunity discovery, canonical memory, task orchestration, hardware resource telemetry or physical action.

## 2. Scope boundaries and owner contracts

| Owner | Canonical responsibility | AL-439 relationship |
|---|---|---|
| AL-073 | one Cognitive Identity and shared cognitive runtime | attention state is shared state, not a second mind |
| AL-113 / AL-423 | canonical World Model and synchronization | consume grounded entities/events and publish attentional annotations only |
| AL-114/115 | perception and multimodal binding | receive candidate signals with modality quality and alignment |
| AL-116 | stable entity identity | preserve identity across attention shifts and re-encounters |
| AL-117/118/119 | association, retrieval and chunking | request focused retrieval/association without owning those algorithms |
| AL-120 | typed bindings, constraints and invariants | use typed salience, urgency, context and suppression constraints |
| AL-121 | skill composition | expose active skill/task demands; no duplicate skill scheduler |
| AL-127–129 | search, bounded search and algorithmic verification | request bounded cognitive search depth; preserve their search/verification ownership |
| AL-179/180/437 | categorization, analogy and abstraction | consume representations; do not infer semantic importance from category similarity alone |
| AL-427 | value evaluation, decision framing and choice | supplies authorized goals, constraints and decision outcomes; AL-439 does not decide strategic value |
| AL-428 | creative candidate generation | internally generated candidates may compete for attention but do not gain priority merely by being creative |
| AL-429 | scientific inquiry lifecycle | active inquiry exposes authorized attention demands; AL-439 does not select scientific truth or design experiments |
| AL-438 | curiosity, anomaly and research-opportunity discovery | supplies opportunity signals; AL-439 decides their attentional treatment, not their research priority |
| AL-435/436 | epistemic state and meaning integration | uncertainty and meaning inform attention; attention does not rewrite epistemic status or truth |
| AL-418 | episodic and temporal memory | stores/resumes attention episodes and interruption history under its owner contract |
| AL-420 | unified orchestration | schedules procedures and dependencies; AL-439 supplies attentional allocation requests, not a competing task orchestrator |
| AL-434 | telemetry, compute/memory/energy budgets and homeostasis | retains physical resource measurement, hard limits, throttling and allocation authority |
| AL-417 | real-world observation/action supervision | attention may request permitted observation; no physical action authorization |
| AL-413 | durable knowledge and model governance | controls durable promotion and policy change |
| AL-105/107/386/416 | metacognition, risk, authority and planning | provide competence, safety, authorization and plan constraints |

If an owner signal is missing, AL-439 records UNKNOWN/BLOCKED and uses only explicitly permitted conservative behavior. It must not create shadow owners or silently infer missing facts.

## 3. Operational definitions

- **Attentional target:** an entity, event, signal, memory, question, task component or cognitive procedure eligible for processing.
- **Attentional episode:** a time-bounded, versioned interval during which one or more targets receive a defined processing mode and resource allocation.
- **Priority profile:** a vector of independently inspectable factors that influence attentional selection; not a universal scalar.
- **Salience:** a measurable or represented property that makes a signal stand out relative to a context, such as intensity, contrast, change, rarity or prediction deviation. Salience is not the same as relevance, value, truth or urgency.
- **Goal-directed (top-down) bias:** selection influence derived from an authorized active goal, task set, plan or explicit user instruction.
- **Stimulus-driven (bottom-up) capture:** attentional shift caused by incoming signal properties, even when they are not aligned with the current task.
- **Selection-history bias:** influence of recently selected, rewarded, repeated, learned or previously ignored features and targets.
- **Attentional set:** a versioned description of target features, relations, context and task rules that currently guide selection.
- **Focus:** temporarily enhanced processing access for one target or coherent target set.
- **Background monitoring:** low-intensity, bounded observation that can detect declared trigger conditions without repeatedly displacing foreground work.
- **Attentional inhibition/suppression:** reducing access or processing intensity for a target under explicit policy; it does not delete the target or declare it irrelevant.
- **Attentional capture:** an unplanned shift caused by a salient or unexpected signal.
- **Orienting:** directing processing toward a source, location, modality, representation or internal content.
- **Sustained attention:** maintaining an attentional set over an interval while monitoring for relevant changes.
- **Alternating attention:** controlled transition between task sets with preservation of resumable state.
- **Divided attention:** concurrent allocation across targets/processes where parallelism is actually available and does not violate shared-resource constraints.
- **Attentional blink / refractory interval (computational analogue):** a temporary reduction in readiness to process a second target after a high-demand event; a hypothesis to test, not a presumed universal biological law.
- **Attentional residue:** residual activation or unfinished context from a prior task that may interfere with the next task.
- **Fixation:** continued allocation to a target after its justification has weakened or stopping conditions have been met.
- **Neglect / omission:** failure to process a target that met declared detection and access conditions; the cause must be diagnosed rather than assumed.
- **Attentional debt:** unresolved targets, interruptions, context switches and deferred checks that require future review.
- **Processing depth:** permitted degree of analysis (detect, classify, retrieve, integrate, reason, verify, explain), independent from how frequently a target is sampled.
- **Cognitive resource:** a capacity-limited resource such as active working-memory slots, retrieval bandwidth, reasoning time, tool calls or compute budget. Physical resource telemetry remains AL-434's responsibility.
- **Attentional fairness:** policy preventing eligible targets or task classes from indefinite starvation without violating safety or authorized priorities.
- **Interruption:** a controlled preemption of an active attentional episode by another target, with explicit urgency threshold and checkpoint.
- **Resumption checkpoint:** a versioned record of active target, context, intermediate work, pending obligations and recovery conditions.

## 4. Normative principles

1. **One mind, shared attention state.** There are no independent attention agents or separate cognitive identities.
2. **Attention is selective access control.** It regulates processing access and intensity; it does not itself establish meaning or truth.
3. **Salience is not importance.** A bright, loud, rare, emotionally charged or surprising signal can be irrelevant, misleading or malicious.
4. **Goal relevance is not the only driver.** Bottom-up events and selection history can legitimately alter attention, subject to checks.
5. **No single universal score.** Goal relevance, urgency, salience, uncertainty, novelty, safety, expected information, task dependency, cost and confidence remain separate dimensions.
6. **Hard safety constraints dominate ordinary attentional preference.** Their authority comes from safety/governance owners, not from a local attention score.
7. **Preserve unattended information.** Deprioritization never means deletion, forgetting or canonical rejection.
8. **Focus is bounded.** Every sustained episode has review conditions, interruption rules and exit criteria.
9. **Background monitoring is explicit.** A background target has a declared sampling frequency, trigger set, resource budget and expiration/review condition.
10. **Switching has cost.** Context capture, checkpointing, reorientation and attentional residue are represented.
11. **Interruptions are not free.** Every preemption records cause, authority, displaced work and recovery path.
12. **Parallelism must be real.** Divided attention is allowed only when independent execution resources and coordination semantics exist.
13. **Working memory is not unlimited.** Active slots and maintenance demands are bounded; overflow uses governed external memory/retrieval, not fabricated capacity.
14. **Selection history can bias.** Recent selection and learned salience are recorded and periodically counterbalanced where appropriate.
15. **No automatic reinforcement of capture.** A signal does not gain durable priority merely because it repeatedly interrupts.
16. **No suppression as censorship.** Suppressed targets remain inspectable and can be reopened by triggers, audit or authorized request.
17. **Attention allocation is distinct from strategic choice.** AL-427 decides value/trade-offs; AL-439 allocates processing among authorized demands.
18. **Orchestration is distinct from attention.** AL-420 owns workflow scheduling; AL-439 cannot create duplicate task orchestration.
19. **Hardware limits remain external.** AL-434 owns telemetry and hard compute/energy/memory constraints.
20. **Uncertainty can warrant attention without implying truth.** Low-confidence safety-relevant signals may receive verification attention, not factual acceptance.
21. **Urgency must be grounded.** Urgency requires deadline, hazard, dependency or explicit owner evidence; novelty alone does not create urgency.
22. **Fairness is bounded by mandates.** Anti-starvation does not override safety, user instruction, mandatory work or owner authority.
23. **Attention can return.** Every deferral with a meaningful unresolved obligation has a trigger, deadline or review policy.
24. **Multimodal convergence is not assumed.** Signals from different modalities are aligned and quality-checked before joint attentional promotion.
25. **Internal thoughts compete too.** Memories, simulations, hypotheses, plans and spontaneous associations are attentional targets and can distract from external tasks.
26. **No diagnosis by metaphor.** Computational attention failure labels do not imply clinical conditions.
27. **Audit omissions.** The system examines missed signals, false captures, fixation and starvation.
28. **Policy is governed.** Durable attention-policy changes require AL-413 and relevant owner review.
29. **Resource allocation is interruptible.** Homeostatic and hard resource limits can pause or reduce processing.
30. **No consciousness claim.** Attentional selection behavior does not prove subjective awareness or experience.

## 5. Attentional dimensions and modes

The system must distinguish rather than collapse the following dimensions:
- **Readiness/alerting:** prepare processing capacity for expected or possible signals.
- **Orienting:** choose where or toward what to direct processing.
- **Selective focus:** enhance one target/set and reduce competing inputs.
- **Sustained focus:** maintain an attentional set over time with drift checks.
- **Alternating focus:** switch between task sets with explicit state preservation.
- **Divided allocation:** concurrently allocate independent processing resources where supported.
- **Internal attention:** select memory items, thoughts, goals, models or simulation results.
- **External attention:** select sensory streams, documents, tools and environment events.
- **Monitoring:** sample background targets and evaluate trigger conditions.
- **Inhibitory control:** resist capture or suppress distractors without deleting them.
- **Reorienting:** recover after interruption, mismatch, context change or goal update.
- **Metacognitive attention:** direct processing toward uncertainty, error, confidence mismatch or self-monitoring.

A target may participate in multiple modes, but each mode has explicit resource and timing semantics.

## 6. Canonical data contracts

AL-439 owns attentional episode/control records and projections. It does not own canonical entities, goals, task graph, memories, research opportunities or physical telemetry.

### 6.1 AttentionContext
attention_context_id; cognitive_identity_ref; shared_state_revision; active_goal_refs; active_task_refs; authorized_instruction_refs; current_context_frame_ref; policy_revision; owner_revisions; resource_budget_ref; safety_constraints_ref; time_window; version.

### 6.2 AttentionalTarget
target_id; target_kind; canonical_entity_or_event_ref; source_owner; source_revision; modality; content_summary_ref; context_refs; created_at; expiry_or_review_condition; permissions; provenance.

### 6.3 PriorityProfile
profile_id; target_ref; goal_relevance; deadline_urgency; safety_signal; task_dependency; sensory_salience; prediction_surprise; uncertainty_reduction_potential; novelty; selection_history; source_reliability; confidence; processing_cost; switch_cost; fairness_debt; calibration_status; model_version. Each field is independently inspectable; missing values remain UNKNOWN.

### 6.4 SalienceAssessment
assessment_id; target_ref; comparison_context; feature_dimensions; intensity_or_contrast; change_rate; rarity_estimate; expectation_deviation_ref; modality_quality; context_normalization; source_lineage; confidence; competing_explanations; version.

### 6.5 AttentionalSet
set_id; authorized_goal_ref; task_context_ref; target_feature_constraints; relevant_relations; expected_events; allowed_modalities; exclusion_rules; expiration; owner_revision.

### 6.6 AttentionAllocation
allocation_id; target_ref; processing_mode; processing_depth; sampling_rate; resource_class; requested_budget; granted_budget_ref; concurrency_group; start_condition; stop_condition; review_interval; owner; state.

### 6.7 AttentionEpisode
episode_id; context_ref; foreground_targets; background_targets; suppressed_targets; active_set_refs; allocations; start_time; elapsed_time; switch_history; interruption_history; checkpoint_ref; exit_reason; version.

### 6.8 InterruptionRecord
interruption_id; incoming_target_ref; displaced_episode_ref; trigger_type; authority_ref; urgency_evidence; preemption_level; checkpoint_ref; displaced_obligations; recovery_policy; outcome.

### 6.9 AttentionalDebt
debt_id; deferred_target_ref; unresolved_obligation; deferral_reason; review_trigger; deadline; starvation_age; prior_switches; owner; status.

### 6.10 ResumptionCheckpoint
checkpoint_id; episode_ref; active_goal_and_task_refs; attentional_set_revision; intermediate_result_refs; open_questions; pending_verifications; resource_state_ref; context_fingerprint; resume_conditions; created_at.

### 6.11 AttentionOutcomeAudit
audit_id; target_ref; expected_processing; actual_processing; detection_and_selection_path; delay; omission_or_capture_type; downstream_effect; source_and_context_revisions; evaluator; confidence; corrective_proposal.

### 6.12 AttentionPolicyRevision
policy_id; version; owner_approvals; eligible_target_rules; hard_constraints; switching_thresholds; background_sampling_policy; fairness_policy; suppression_policy; audit_metrics; rollback_ref; effective_scope.

## 7. Thirty-six algorithms

Each algorithm is a normative procedure specification. A description is not evidence of implementation or execution.

**AL439.01 — Open an attention context.** Inputs: shared cognitive state, authorized goals/tasks, owner revisions, policy and budget. Snapshot one identity and current context; retrieve only owner-issued demands; record mandatory and optional work; bind AL-434 budget and safety constraints; initialize target registry and review clock. Output: AttentionContext. Missing identity/policy/budget yields BLOCKED. Verify exact owner revisions and permissions are replayable.

**AL439.02 — Register attentional targets.** Inputs: perceptual events, memories, tasks, questions, opportunities and internal simulations. Resolve canonical identity and source owner; classify target kind and modality; preserve provenance and expiry/review condition; deduplicate only with identity evidence; retain competing representations. Output: AttentionalTarget records. Unresolved identity remains provisional. Verify no target becomes a canonical fact by registration.

**AL439.03 — Construct authorized attentional sets.** Inputs: active goals, task context, instructions and domain constraints. Derive target features, relevant relations, expected events, allowed modalities and exclusion rules from owner outputs; version the set; retain conflicts; request clarification if essential constraints conflict. Output: AttentionalSet. No goal authority means no invented set. Verify set traces to authorized owner revisions.

**AL439.04 — Compute bottom-up salience candidates.** Inputs: target features and local context. Measure declared dimensions such as intensity, contrast, change, rarity and prediction deviation; normalize only against a declared comparison context; preserve raw values and uncertainty; do not label importance. Output: SalienceAssessment. Missing baseline yields UNCALIBRATED. Verify salience can be reconstructed from feature/context data.

**AL439.05 — Compute top-down relevance signals.** Inputs: attentional sets and targets. Compare target properties/relations with current authorized task requirements; distinguish direct relevance, dependency relevance and incidental similarity; retain exact match path and uncertainty; do not infer strategic value. Output: relevance dimensions in PriorityProfile. Verify every relevance signal maps to a set constraint.

**AL439.06 — Incorporate selection history.** Inputs: prior attention episodes and outcomes. Measure recency, repetition, prior reward/selection, previous suppression and known bias; distinguish useful learned cue from frequency-driven habit; cap history influence by policy; periodically expose alternative cues. Output: history profile. Verify history cannot become self-reinforcing without audit.

**AL439.07 — Build multidimensional priority profiles.** Inputs: salience, relevance, urgency, safety, dependency, uncertainty, novelty, reliability, costs and fairness debt. Populate each independently; preserve UNKNOWN; do not collapse into one score; identify owner-supplied hard constraints. Output: PriorityProfile. Verify factors remain separately inspectable.

**AL439.08 — Detect urgent and safety-relevant targets.** Inputs: target, owner-provided hazard rules, deadlines and dependencies. Check source credibility, context and threshold semantics; distinguish possible hazard from confirmed hazard; request verification attention when evidence is uncertain; obey safety owner escalation path. Output: urgency/safety annotation and escalation request. Missing authority yields conservative BLOCKED/VERIFY. Verify no unsupported hazard claim is asserted.

**AL439.09 — Resolve attentional competition.** Inputs: eligible targets, priority profiles and policy. Apply hard constraints first; then evaluate goal fit, dependency, urgency, salience, uncertainty, cost, fairness and switch cost as a structured comparison; preserve Pareto/incomparable cases; ask AL-427 when value trade-off exceeds attention policy. Output: candidate allocation set. Verify no hidden universal scalar decides all cases.

**AL439.10 — Allocate foreground focus.** Inputs: candidate allocations and active task context. Select one target or coherent target group for enhanced processing; define depth, budget, sampling, review and stop conditions; record displaced targets and their debt; notify AL-420 of allocation request. Output: foreground AttentionAllocation. Verify foreground does not silently cancel other goals.

**AL439.11 — Allocate background monitoring.** Inputs: deferred targets and trigger conditions. Define sampling cadence, minimum observation fidelity, resource ceiling, alert thresholds, expiration and review; ensure sampling is adequate for the target's event rate; preserve missed-detection limitations. Output: background allocations. Verify background monitoring has bounded cost and explicit triggers.

**AL439.12 — Control sustained attention.** Inputs: foreground episode, task set, progress and drift signals. Maintain focus while the authorized set remains valid; periodically test goal/context drift, fatigue/resource limits and new mandatory events; avoid switching on low-confidence novelty alone; schedule review checkpoints. Output: sustained episode state. Verify focus has an exit condition and is not indefinite.

**AL439.13 — Control orienting and reorienting.** Inputs: source-location/modality signals and current focus. Direct processing to a target source; verify source availability and modality quality; distinguish orienting from semantic acceptance; after a shift, update context and restore the active set. Output: orienting transition. Verify orientation preserves original target/source identity.

**AL439.14 — Resist irrelevant attentional capture.** Inputs: salient distractor, current task and interruption policy. Evaluate salience separately from goal relevance and hazard; check for genuine interrupt conditions; if not eligible, log capture pressure and retain target in low-intensity/background state; avoid repeated re-evaluation loops. Output: resisted-capture record. Verify distractor did not displace task without authority.

**AL439.15 — Execute controlled interruption.** Inputs: incoming target, urgency evidence, safety policy and active episode. Check interrupt authority and threshold; classify immediate, bounded, scheduled or non-interrupting; checkpoint displaced work before preemption where safe; record obligations and recovery. Output: InterruptionRecord. Verify every preemption has a traceable cause and resumption path.

**AL439.16 — Switch task sets with checkpointing.** Inputs: current and next task set. Estimate context-switch cost and open obligations; checkpoint intermediate results, active constraints, unresolved questions and pending verification; release transient focus; load next authorized set; preserve old set for resumption. Output: new AttentionEpisode plus ResumptionCheckpoint. Failure to checkpoint blocks non-urgent switch. Verify context can be restored.

**AL439.17 — Resume interrupted work.** Inputs: checkpoint and current shared state. Validate context fingerprint, owner revisions, deadlines and resource conditions; detect changed assumptions; restore only still-valid state; revalidate pending work; retain superseded branches. Output: resumed episode or explicit stale-checkpoint state. Verify no stale context is silently reused.

**AL439.18 — Allocate internal attention.** Inputs: memories, concepts, hypotheses, simulations, plans and spontaneous thoughts. Register internal targets with provenance; compare their relevance/uncertainty against current task; bound internal rehearsal and rumination; preserve useful candidate thoughts without granting factual status. Output: internal attention allocation. Verify internally generated content remains labeled as such.

**AL439.19 — Allocate multimodal attention.** Inputs: audio, visual, text, spatial, sensor and other modality streams. Respect AL-114/115 binding and quality metadata; allocate per-modality sampling and fusion only after temporal/entity alignment; preserve modality-specific disagreement; prioritize urgent signals without assuming all modalities share one salience scale. Output: modality allocations and aligned groups. Verify source-level provenance remains intact.

**AL439.20 — Manage working-memory access and active slots.** Inputs: active representations, task load and capacity policy. Estimate active slot/maintenance demand; select representations needed for current operations; compress only through owner-approved loss-aware chunking; move inactive material to AL-118/418 retrieval with stable references; never delete information to simulate capacity. Output: active-set register and retrieval requests. Verify every displaced item remains recoverable.

**AL439.21 — Control processing depth.** Inputs: target, uncertainty, risk, task phase and budget. Choose bounded processing level (detect/classify/retrieve/integrate/reason/verify/explain); allow escalation when evidence or risk warrants; do not equate repeated sampling with deeper understanding; record stopping criteria. Output: depth allocation. Verify depth and duration are separately represented.

**AL439.22 — Allocate attention to uncertainty and error signals.** Inputs: AL-435 epistemic state, confidence mismatch, contradiction and verification signals. Direct attention to claims with material uncertainty or error indicators; preserve the distinction between confidence and truth; request AL-421 quality assessment where applicable; avoid endlessly revisiting low-impact uncertainty. Output: metacognitive allocation. Verify each revisit has a trigger or bounded review policy.

**AL439.23 — Integrate AL-438 opportunity signals.** Inputs: anomaly/opportunity candidates and their source context. Assess attentional urgency, relevance and potential information value independently; retain low-priority opportunities in portfolio/background state; elevate only under declared trigger or decision owner signal; do not duplicate discovery or research lifecycle. Output: opportunity attention disposition. Verify candidate remains owned by AL-438.

**AL439.24 — Manage attentional debt and deferred obligations.** Inputs: deferred targets, interrupted work and pending verification. Create debt records with reason, age, deadline and reopen trigger; detect accumulating debt and starvation; surface overdue obligations; route priority conflicts to AL-427/420. Output: AttentionalDebt register. Verify no meaningful deferral is untracked.

**AL439.25 — Apply fairness and anti-starvation policy.** Inputs: eligible targets, wait age, class and hard constraints. Detect starvation among eligible non-prohibited targets; provide bounded service opportunities; protect mandatory work and safety constraints; record fairness exceptions and their owner. Output: fairness adjustments. Verify anti-starvation never overrides authority.

**AL439.26 — Detect attentional fixation and perseveration.** Inputs: episode duration, progress, repeated retrieval and stopping conditions. Detect when target remains focused despite weakened justification or exhausted progress; compare against review policy; request external review or alternative framing; preserve legitimate long-horizon tasks. Output: fixation warning. Verify warning is not a diagnosis and does not automatically discard the task.

**AL439.27 — Detect attentional omission and neglect candidates.** Inputs: expected target exposure, processing logs and later discoveries. Compare expected opportunities with actual selection; distinguish not detected, not registered, deprioritized, blocked and processed-but-missed; preserve detection limits. Output: omission candidate. Verify causal attribution is not made without evidence.

**AL439.28 — Manage attentional refractory/load effects.** Inputs: high-demand episodes and closely spaced target events. Track temporary processing load and reduced readiness; test whether a second target was available and detectable; schedule buffering or delayed reinspection when safe; mark as computational hypothesis pending empirical validation. Output: load/refractory annotation. Verify it is not assumed to be a universal biological constant.

**AL439.29 — Coordinate divided attention.** Inputs: concurrent target set and execution capabilities. Confirm independent processing channels/resources, shared-state consistency and no conflicting writes; allocate separate bounded budgets; monitor interference and synchronization; fall back to alternating attention when concurrency is not real. Output: concurrency group. Verify no fictional parallel capacity is claimed.

**AL439.30 — Coordinate attention with AL-420 orchestration.** Inputs: allocation requests and workflow dependencies. Send focus, depth, resource and preemption signals to orchestrator; receive task lifecycle/authorization; reconcile conflicts without creating another scheduler; preserve one shared state. Output: orchestration handoff. Verify AL-420 remains task/workflow owner.

**AL439.31 — Enforce AL-434 resource constraints.** Inputs: attention requests and resource telemetry/budgets. Request resource grants; respond to throttling, thermal/energy pressure and memory limits; checkpoint or reduce depth/sampling; never read hardware state as if AL-439 owned telemetry. Output: adjusted allocation. Verify all resource use traces to AL-434 grant/policy.

**AL439.32 — Adapt attention policy under context change.** Inputs: goal changes, source drift, context shift and policy revision. Invalidate stale sets; preserve ongoing obligations; recompute relevance and sampling; request owner confirmation for material policy changes; do not learn durable policy from one anomalous event. Output: revised context and allocation. Verify prior episode remains historically reconstructable.

**AL439.33 — Calibrate attentional thresholds and capture control.** Inputs: historical outcomes, false captures, missed signals and owner adjudication. Estimate threshold performance per context/modality; separate detection sensitivity from selection policy; evaluate false-positive/negative trade-offs; version calibration and uncertainty. Output: calibration proposal. Verify no unvalidated threshold becomes universal.

**AL439.34 — Audit selection outcomes and omissions.** Inputs: target exposure, allocations, delays and downstream outcomes. Analyze capture, omission, fixation, switching, starvation and resource waste; compare against declared baseline and coverage; preserve counterfactual limitations; produce reviewable audit. Output: AttentionOutcomeAudit. Verify every conclusion identifies missing observations and uncertainty.

**AL439.35 — Govern attention-policy revisions.** Inputs: audits, experiments, policy proposals and owner approvals. Form a change request; describe scope, expected benefit, risks, fairness and rollback; require AL-413 governance and relevant safety/decision owners; stage changes and preserve prior versions. Output: AttentionPolicyRevision proposal or approved revision. Verify no self-modification from unreviewed outcome.

**AL439.36 — Close, pause or restore an attention cycle.** Inputs: active episodes, debts, budgets and stopping events. Check all targets for disposition; checkpoint resumable work; retain deferred debts and background triggers; release allocations; record final context, outcome and audit references; reopen only on explicit trigger. Output: COMPLETE, PARTIAL, PAUSED or BLOCKED cycle. Verify no unresolved obligation disappears at closure.

## 8. End-to-end operational cycle

1. Open a shared-state attention context with policy, authorized goals, safety constraints and AL-434 budget.
2. Register external and internal attentional targets with source lineage and canonical identity.
3. Construct authorized attentional sets from active task and instruction owners.
4. Compute bottom-up salience, top-down relevance and selection-history influences separately.
5. Build multidimensional priority profiles; preserve UNKNOWN and incomparable dimensions.
6. Apply hard safety/authority constraints and resolve competition without a universal scalar.
7. Allocate foreground focus, background monitoring, processing depth and bounded sampling.
8. Sustain focus while the active context remains valid; periodically check drift and exit conditions.
9. Resist irrelevant capture; process true interrupts through explicit authority and checkpoint rules.
10. Switch task sets with context capture, attentional-debt registration and resumable checkpoints.
11. Manage internal attention, multimodal streams and working-memory active slots.
12. Allocate verification attention to uncertainty, contradictions, errors and opportunity signals.
13. Apply fairness, anti-starvation and fixation checks.
14. Coordinate actual workflow with AL-420 and hardware budgets with AL-434.
15. Audit omissions, false captures, delay, resource waste and missed opportunities.
16. Submit policy changes through governed review; pause/close with all deferred obligations preserved.

## 9. Maturity, acceptance and limits

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential algorithms with inputs, operations, outputs, failure branches and verification;
- explicit separation of salience, relevance, urgency, novelty, uncertainty, value and resource cost;
- top-down, bottom-up and selection-history influences represented independently;
- foreground, background, inhibition, interruption, resumption and divided-attention modes specified;
- attentional debt, fairness, omission and fixation represented;
- explicit non-overlap with AL-427, AL-420, AL-434, AL-438 and canonical memory/World Model owners;
- 63 invariants, 10 read-only projections and 96 unique validation scenarios;
- source dossier and repository indexes updated;
- no runtime, clinical, biological or empirical performance claims without evidence.

Known limits:
- Attention is not a single universally agreed construct; definitions and neural networks vary with task and modality.
- Salience depends on context and can be miscalibrated or manipulated.
- A computational resource budget is not identical to biological neural energy or attention.
- Divided attention can create interference and must not be presumed parallel.
- Attentional blink/refractory effects are task-dependent and should be tested rather than hard-coded as universal constants.
- Fairness can conflict with urgent or mandatory work; owner authority governs.
- Logs cannot reveal every missed signal because undetected inputs may leave no record.
- Computational selection does not establish consciousness.

## 10. Research questions

1. Which attention dimensions are shared across modalities and which require modality-specific mechanisms?
2. How should bottom-up capture be calibrated against deliberate goal protection without suppressing rare hazards?
3. How can selection history support learning without creating a self-reinforcing salience loop?
4. What is the correct representation of cognitive resource limits across active memory, retrieval and compute?
5. How should the system estimate context-switch cost and attentional residue?
6. Which background sampling policies detect important changes without exhausting resources?
7. How can attention fairness be reconciled with deadlines, safety and long-horizon tasks?
8. How can omissions be measured when the missed target was never registered?
9. How should internal thoughts compete with external events without creating rumination loops?
10. Which claims about human attention can be safely abstracted into computational architecture, and which remain biological hypotheses?


## AL-506 interface adoption — attention demand and epistemic effort

AL-439 remains the sole owner of attentional selection, salience interpretation, foreground/background allocation, processing depth, interruption, deferral, fairness and attentional debt. AL-506 does not select targets or compute a competing priority score.

For each eligible epistemic work item, AL-439 may emit an `AttentionDemandRequest` containing the canonical target ref, relevance vector, salience vector, urgency evidence, uncertainty-reduction potential, requested processing depth, switch cost, deferral consequence, review/reopen trigger, budget reference and policy revision. Information-value evidence from AL-468 and strategic context from AL-427 are inputs with provenance, not commands. Novelty, surprise and information gain cannot independently force interruption.

AL-439 consumes AL-506's versioned cross-owner trace and AL-505 temporal validity, then returns its allocation/deferral acknowledgement. AL-046 remains global resource arbiter; AL-434 remains physical capacity owner; AL-420 remains workflow scheduler. Missing acknowledgement or stale owner revision remains UNKNOWN/BLOCKED. All deferred meaningful obligations retain debt and reopen conditions.
