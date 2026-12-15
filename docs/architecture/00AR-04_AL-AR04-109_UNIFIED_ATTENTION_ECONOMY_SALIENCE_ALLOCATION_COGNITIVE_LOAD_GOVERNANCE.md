# AL-AR04-109 — Unified Attention Economy, Salience Allocation & Cognitive Load Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.1  
**Статус (Status):** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  **История версии:** 1.0 — исходная спецификация, 18 алгоритмов; 1.1 — исследовательское расширение, Algorithms 19–24, EXP-109-15–20 и источники 2025–2026 годов. Исходные разделы 1–39 и Algorithms 1–18 сохранены.  
**Predecessors:** AL-AR04-040 (adaptive exploration and curiosity), AL-AR04-074 (long-term memory fabric), AL-AR04-082 (self-model and metacognitive calibration), AL-AR04-095 (prediction error and model revision), AL-AR04-096 (active experiment selection), AL-AR04-097 (evidence integration), AL-AR04-098 (concept formation), AL-AR04-101 (planning and action), AL-AR04-102 (social cognition), AL-AR04-103 (communication), AL-AR04-104 (teaching and knowledge transmission), AL-AR04-107 (uncertainty and epistemic risk), AL-AR04-108 (value, preference and normative choice).  
**Next:** AL-AR04-110 — to be declared after continuity review.

## 1. Purpose

This specification describes how a unified cognitive system decides **what to process, for how long, in what order, and at what cost** — and how it governs the finite resources that make those decisions consequential: attention, working memory, time on task, vigilance and the willingness of other agents to be interrupted.

It defines an auditable cycle:

`demand detection → capacity estimation → salience computation → salience conflict resolution → selection and filtering → switching and resumption → interference control → load management → overload degradation → vigilance and fatigue management → allocation across agents and tasks → interruption governance → capture and manipulation audit → deep-work protection → exploration-versus-exploitation split → misalignment audit → policy design → evidence-based policy revision`

Each arrow is separately checkable. Salience is not importance. A stimulus that wins the competition for processing is not therefore the most valuable stimulus. High engagement is not high value. A notification is not free. An interruption has a resumption cost that is paid later. A workload estimate is not a measurement of effort. Flow is not a productivity metric. An attention map produced by a neural network is not an explanation of that network's behaviour.

The target is a portable algorithmic account. The same procedure may run in a person reading a document, a foraging animal scanning for predators, a monkey with limited visual capacity, a team allocating review hours, a robot with a fixed perception budget, or a program on a conventional computer allocating computation across tasks. Portability means preservation of functional contracts, cost accounting and evidence requirements — not identity of mechanism, substrate or species.

## 2. Scope and non-goals

Included:
- detection and framing of attention demands, including demands disguised as defaults;
- estimation of finite capacity budgets for attention, working memory, time and effort;
- multi-channel salience computation with explicit provenance;
- resolution of competition between salience sources and priority signals;
- selection, filtering and distractor suppression with measurable selectivity;
- task switching, switch cost, attention residue and resumption points;
- interference control and conflict monitoring;
- decomposition of cognitive load into intrinsic, extraneous and germane components;
- overload detection and declared, reversible degradation;
- vigilance decrement, fatigue, time on task and scheduled restoration;
- mind-wandering detection and governance;
- allocation of attention across agents, tasks and stakeholders;
- interruption and notification governance with budgets and audits;
- detection and remediation of attention capture and attentional manipulation;
- protection of deep work and flow-compatible conditions;
- the exploration–exploitation split of attentional priority;
- auditing the divergence between salience and value;
- attention policy design, versioning, evaluation and revision.

Not claimed:
- that salience equals importance, relevance or value;
- that attention is a single undifferentiated resource;
- that a single capacity number describes all tasks;
- that working-memory capacity is fixed, or that its limits are known precisely;
- that chunking preserves semantics automatically;
- that reduced extraneous load is always an improvement;
- that simplification of a task is permitted (see AL-AR04-109 §38 and the IThink no-simplification constant);
- that multitasking is cost-free because it feels smooth;
- that notification suppression is always safe;
- that vigilance can be sustained indefinitely without cost;
- that fatigue models are accurate measurements;
- that engagement is a proxy for attention value;
- that a salience model is neutral because it is mathematical;
- that neural attention weights constitute an explanation;
- that functional implementation establishes consciousness, subjective experience or phenomenal attention.

## 3. Evidence discipline and levels of inference

Every claim and implementation test MUST be tagged by evidence class:

- **E0 — raw observation:** response time, error rate, fixation, saccade, detection hit or miss, keystroke, dwell time, overt choice of what to inspect.
- **E1 — operational annotation:** reproducible coding of a task, a load condition, a distractor class or a resumption point with a stated protocol.
- **E2 — behavioural inference:** a controlled hypothesis about capacity, selectivity, cost or priority.
- **E3 — developmental / comparative / cross-cultural inference:** trajectory across age, species, ecology or setting.
- **E4 — intervention / perturbation:** causal evidence from cueing, load manipulation, interruption, lesion, pharmacology or interface change; confounds remain explicit.
- **E5 — neural measurement:** evoked potentials, oscillatory coherence, attention-related activity; a correlate is not a mechanism of selection.
- **E6 — computational model:** an executable allocation or salience model compared with held-out behaviour.
- **E7 — replication / cross-task robustness:** independent reproduction and transfer across tasks, populations and substrates.

A slower response after a cue is E0. The inference “the cue captured attention” is E2 and requires ruling out motor preparation and strategy. A P300 amplitude difference is E5; it does not establish that the system allocated attention *because* of the eliciting event. A large language model's attention matrix is E6 output, not E5 evidence about the model's function.

## 4. Core operational distinctions

1. **Salience vs. importance:** how strongly a signal competes for processing versus how much it matters for the objective.
2. **Bottom-up capture vs. top-down selection:** stimulus-driven competition versus goal-driven bias.
3. **Alerting vs. orienting vs. executive control:** achieving a state of readiness, selecting a source, and resolving conflict are separable operations.
4. **Selection vs. filtering:** choosing a target versus actively suppressing competitors.
5. **Capacity vs. allocation:** the size of the resource versus the distribution of that resource.
6. **Load vs. effort:** the demand imposed by a task versus the resources actually committed.
7. **Intrinsic vs. extraneous vs. germane load:** demand inherent in the material, demand added by presentation, and effort that builds usable structure.
8. **Overload vs. disengagement:** too much demand versus withdrawal of commitment.
9. **Switch cost vs. resumption cost:** the price of changing task versus the price of returning to an interrupted one.
10. **Interruption vs. distraction:** an exogenous event that breaks a task versus an internal or incidental pull that does not.
11. **Distraction vs. mind-wandering:** external competition versus task-unrelated internal thought.
12. **Vigilance decrement vs. fatigue:** decline in detection over time on task versus cumulative depletion across the day.
13. **Attention debt vs. backlog:** deferred processing owed to a specific task versus generic unfinished work.
14. **Deep work vs. busy work:** sustained allocation to a demanding task versus fragmented allocation to low-cost tasks.
15. **Flow vs. comfort:** match between challenge and skill with absorbed attention versus low-demand pleasantness.
16. **Exploration vs. exploitation:** allocating attention to reduce uncertainty versus allocating it to extract known value.
17. **Attention supply vs. attention capture:** what an agent chooses to give versus what is taken from it.
18. **Notification vs. alert:** a deferrable update versus a signal that requires immediate action.
19. **Urgency vs. importance:** time pressure versus consequence.
20. **Engagement vs. value:** measured interaction versus benefit to the agent.
21. **Attentional manipulation vs. persuasive design:** covert exploitation of capture mechanisms versus transparent influence.
22. **Individual capacity vs. population average:** a specific agent's budget versus a group statistic.
23. **Measurement of attention vs. explanation by attention:** observing where processing went versus explaining why the system behaved as it did.
24. **Portable contract vs. shared mechanism:** the same functional relation across substrates versus a claim of the same physical process.

## 5. Portable data model

All records are append-only or versioned. A revision creates a new record with provenance; no operation silently overwrites the only copy of an allocation decision, a cost estimate or a capture audit.

### 5.1 AttentionDemand
- demand_id, source (task, agent, environment, system, self);
- description, required_modality, required_duration;
- deadline, urgency_basis, consequence_if_deferred;
- requesting_agent, authority, consent_status;
- framing (default, alert, offer, obligation);
- provenance, version.

### 5.2 SalienceVector
- vector_id, target_ref, time;
- channels: bottom_up_contrast, novelty, threat, reward_cue, social_cue, task_relevance, emotional_intensity, motion_or_change;
- per-channel value, uncertainty, estimator_id;
- competition_context, mask_or_set_size;
- provenance.

### 5.3 SalienceSource
- source_id, kind (feature, learned_model, rule, social, incentive);
- training_or_derivation_basis, known_biases;
- calibration_record, last_audit;
- owner, version.

### 5.4 SalienceWeight
- weight_id, objective_ref;
- channel_weights, rationale, evidence_ref;
- context_scope, cultural_scope;
- revision_history.

### 5.5 CapacityBudget
- budget_id, substrate (agent, team, machine, device);
- modality_resources and their estimated limits;
- working_memory_slots_estimate and uncertainty;
- time_budget, effort_budget;
- estimation_method, calibration_status;
- declared_assumptions, version.

### 5.6 WorkloadEstimate
- estimate_id, task_ref, budget_ref;
- intrinsic_demand, extraneous_demand, germane_demand;
- estimated_duration, variance;
- measurement_basis (rating scale, performance, physiological, model);
- uncertainty, provenance.

### 5.7 PriorityRecord
- priority_id, demand_ref;
- priority_value, rule_used, tie_break_rule;
- dependencies, deadline, reversibility;
- starvation_flag, last_recomputed;
- dissent or override note.

### 5.8 AllocationDecision
- decision_id, budget_ref, selected_demands, deferred_demands, rejected_demands;
- allocation_fractions and durations;
- expected_cost, expected_value;
- preemption_flag, resumption_plan_ref;
- decision_time, decision_maker, authorization;
- version, supersedes.

### 5.9 SwitchEvent
- switch_id, from_task, to_task, time;
- cause (voluntary, interruption, deadline, failure);
- expected_switch_cost, measured_switch_cost;
- residue_estimate, resumption_latency;
- resumption_point_ref.

### 5.10 ResumptionPoint
- point_id, task_ref, saved_state;
- next_action, context_needed;
- validity, staleness_risk;
- verification_status.

### 5.11 InterruptionRecord
- interruption_id, source, channel, time;
- urgency, importance, deferrability;
- gate_decision (admit, queue, suppress, escalate);
- cost_estimate, cost_measured;
- remedy, audit_ref.

### 5.12 DistractorInventory
- inventory_id, environment_ref;
- distractor_classes, measured_capture_rate;
- suppression_mechanism, suppression_effectiveness;
- residual_interference, review_date.

### 5.13 LoadProfile
- profile_id, task_ref, agent_ref;
- intrinsic / extraneous / germane decomposition with basis;
- presentation_format, modality_mix;
- expertise_level, prior_knowledge;
- measured_performance, subjective_rating;
- overload_threshold_estimate.

### 5.14 VigilanceState
- state_id, agent_ref, time;
- time_on_task, break_history;
- estimated_vigilance_level and uncertainty;
- detection_performance_trend, false_alarm_trend;
- fatigue_estimate and its basis;
- recommended_action.

### 5.15 MindWanderingRecord
- record_id, agent_ref, task_ref, interval;
- detection_method (probe, self-report, behavioural, physiological);
- content_class (task-related, task-unrelated, undirected);
- cost or benefit estimate;
- governance_action (none, refocus, break, redesign).

### 5.16 AttentionPolicy
- policy_id, version;
- objective, protected_activities, budget_rules;
- interruption_rules, notification_budget;
- exploration_share, safety_monitoring_floor;
- deep_work_windows, break_schedule;
- exceptions and their authorization;
- evaluation_plan, review_date, rollback_ref.

### 5.17 CaptureAudit
- audit_id, subject_ref (interface, recommender, agent, self);
- capture_mechanisms_detected;
- disclosure_status, consent_status, exit_availability;
- manipulation_classification (none, persuasive, manipulative, coercive);
- evidence_class, remedy, follow_up_date.

### 5.18 AttentionDebt
- debt_id, task_ref, creditor (self, agent, dependent process);
- origin (interruption, overload, deferral, failure);
- magnitude_estimate, interest_or_compounding_risk;
- discharge_plan, discharge_status.

### 5.19 AttentionValueRecord
- record_id, allocation_ref;
- declared_value_basis (objective contribution, learning gain, risk reduction, obligation);
- proxy_used (if any) and its known divergence;
- independent_value_check;
- misalignment_flag.

### 5.20 SalienceMisalignment
- record_id, salience_rank, value_rank;
- divergence_magnitude, direction;
- cause hypothesis (novelty inflation, reward cue, social pressure, threat bias, model bias);
- corrective_action, verification.

## 6. End-to-end algorithmic architecture

The system maintains six coupled but separately inspectable layers:

A. **Demand layer:** what is asking for processing, on whose authority, with what consequence if deferred.
B. **Capacity layer:** what the agent, team, device or program can actually allocate, with declared uncertainty.
C. **Salience layer:** which signals compete for selection, through which channels, with what provenance.
D. **Control layer:** selection, filtering, switching, interference resolution and resumption.
E. **Load and state layer:** intrinsic/extraneous/germane decomposition, overload handling, vigilance and fatigue.
F. **Governance and audit layer:** allocation across agents, interruption budgets, capture audits, policy revision.

The layers exchange explicit records. The salience layer may not overwrite the value ranking. The capacity layer may not be treated as infinite because a task felt easy. The control layer may not switch tasks without charging a cost and preserving a resumption point. The load layer may not reduce demand by deleting correctness-relevant structure. The governance layer may not audit itself.

The process is recurrent. A measured switch cost updates the budget. An overload incident revises the load profile. A capture audit can invalidate a salience source. A misalignment record can change channel weights. Revisions preserve the prior state and the reason for change.

**First-frame diagnostic requirement.** Before any allocation claim, record the following separately, as AL-AR04 core practice requires for renderer and runtime roads: `demand_registered`, `capacity_estimated`, `salience_computed`, `priority_assigned`, `allocation_decided`, `cost_measured`, `audit_closed`. This distinguishes “no demand was noticed” from “demand noticed, capacity unknown” from “capacity known, selection failed” from “selection made, cost unaccounted”.

## 7. Algorithm 1 — Detect and frame an attention demand

**Input:** event, request, environment change or internal signal.  **Output:** AttentionDemand record or an explicit decision that no allocation is required.

1. Identify the source: external task, another agent, environment, system process, or the agent itself.
2. Identify what processing is requested: perception, retrieval, computation, decision, monitoring, social response.
3. Record the required modality and the minimum adequate duration.
4. Record the deadline and the basis for it; a deadline without a basis is a preference, not a constraint.
5. Estimate the consequence of deferral, including the cost of never processing.
6. Detect framing that hides a demand: defaults, auto-play, “optional” prompts that block progress, forced choices.
7. Record which agent bears the cost of the demand and which agent receives the benefit.
8. Classify the demand as alert, obligation, offer, ambient update or noise.
9. If no allocation is required, record why, so that silence is auditable.
10. Version the record; a demand may change class as context changes.

**Failure branches:** every stimulus registered as a demand (demand inflation); real demands never registered because no channel carries them (demand blindness).  **Recovery:** apply a registration threshold tied to consequence, and run periodic discovery for unregistered demands.

## 8. Algorithm 2 — Estimate the capacity budget

**Input:** substrate identity, task class, time window.  **Output:** CapacityBudget with uncertainty and declared assumptions.

1. Identify the substrate: single agent, team, device, program, mixed human–machine loop.
2. Decompose resources by modality and function; do not assume a single scalar pool.
3. Estimate working-memory slots with an explicit interval, not a point value.
4. Estimate the time budget from the actual window, subtracting fixed obligations.
5. Estimate the effort budget and its depletion pattern across the window.
6. Record estimation method: prior calibration, measured performance, published range, or model output.
7. Record uncertainty and the range within which the allocation must remain valid.
8. Declare assumptions that would invalidate the estimate: sleep state, expertise, tooling, concurrent load.
9. Distinguish nominal capacity from effective capacity under interference.
10. Re-measure after load events; capacity estimates decay.
11. Never substitute a population average for a specific agent without labelling it as such.

**Failure branches:** capacity treated as infinite; capacity estimated once and never revised; average substituted for individual.  **Recovery:** force a re-estimation trigger after every overload incident and every measured cost surprise.

## 9. Algorithm 3 — Compute salience with explicit channels

**Input:** candidate targets, context, SalienceWeights.  **Output:** SalienceVector per target with channel provenance.

1. Enumerate channels: contrast, novelty, threat, reward cue, social cue, task relevance, emotional intensity, motion or change.
2. Compute each channel separately; do not collapse before recording components.
3. Record the estimator for each channel and its known biases.
4. Normalize within a stated competition context; salience is relative to a set, not absolute.
5. Record set size and mask configuration; salience computed in one set does not transfer silently to another.
6. Attach uncertainty per channel, not only to the composite.
7. Record which channels are learned and on what data.
8. Detect channel dominance: a single channel explaining most of the composite is a diagnostic, not a success.
9. Record novelty decay explicitly; a novel stimulus is not permanently salient.
10. Store the vector so that later audits can recompute the composite under different weights.

**Failure branches:** composite salience reported without components; novelty treated as value; learned channel applied outside its training distribution.  **Recovery:** recompute per channel, publish components, restrict channel scope to its validated domain.

## 10. Algorithm 4 — Resolve salience conflict and assign priority

**Input:** SalienceVectors, AttentionDemands, objectives, SalienceWeights.  **Output:** PriorityRecord per demand with rule and tie-break.

1. Separate the three control functions: alerting (readiness), orienting (source selection), executive (conflict resolution).
2. Rank by declared objective contribution, not by salience.
3. Compute the salience–value gap and record it as a SalienceMisalignment where material.
4. Apply urgency as a multiplier on consequence, never as a replacement for it.
5. Resolve competition among bottom-up signals by suppression, not by suppression of the objective.
6. Apply the declared tie-break rule; record which rule fired.
7. Detect starvation: any demand whose priority has not changed while others advanced.
8. Reserve a floor for safety monitoring; it may not be crowded out by task pressure.
9. Reserve an exploration share; it may not be zeroed by an exploitation deadline.
10. Record dissent or override, with authority.
11. Recompute when new evidence arrives; flag stale priorities with their age.
12. Publish the ranking and its basis to any party whose attention it constrains.

**Failure branches:** salience silently becomes priority; urgency colonizes all ranks; safety floor consumed silently.  **Recovery:** recompute from objectives, restore the floor, and record the incident as a governance failure rather than a tuning issue.

## 11. Algorithm 5 — Select, filter and sustain

**Input:** PriorityRecords, budget, environment.  **Output:** AllocationDecision with selection, suppression plan and duration.

1. Select the target set that fits the budget, not the target set that fits the salience ranking.
2. Define the suppression set: what must be actively filtered rather than merely not chosen.
3. Choose the selection mode appropriate to the task: serial search, parallel pre-attentive capture, or guided search.
4. Set the allocation duration and the review point.
5. Specify the interference expected and the conflict-resolution mechanism.
6. State which features are used to guide selection, and verify they are actually discriminative.
7. Test selectivity: measure performance with and without the distractor set.
8. Record the residual interference after filtering; zero residual is a claim requiring evidence.
9. Declare the inattentional-blindness exposure of the chosen mode: what will not be seen.
10. Declare the change-blindness exposure: which updates will not be noticed without an explicit marker.
11. Sustain the allocation while the objective is being served; end it on objective completion, budget exhaustion, or a valid preemption.
12. Record what was not selected and why, so that omission is auditable.

**Failure branches:** selection equals salience ranking; suppression asserted but untested; blindness exposure undeclared.  **Recovery:** run a selectivity test, publish exposures, add explicit markers for concurrent updates.

## 12. Algorithm 6 — Switch tasks and preserve resumption

**Input:** current allocation, switch cause, target task.  **Output:** SwitchEvent plus a validated ResumptionPoint for the abandoned task.

1. Classify the cause: voluntary, interruption, deadline, failure, or capacity exhaustion.
2. Charge the expected switch cost to the budget before switching; if the cost exceeds the gain, do not switch.
3. Write the ResumptionPoint before leaving: saved state, next action, context needed to resume.
4. Record the attention residue: the part of processing still committed to the abandoned task.
5. Estimate resumption latency and add it to the target task's cost.
6. Verify the ResumptionPoint is sufficient: could another agent resume from it without oral explanation?
7. Execute the switch and record the measured cost afterwards.
8. Update the switch-cost model with the residual between expected and measured.
9. Detect switch thrashing: repeated switching with no objective progress.
10. If thrashing is detected, force a single-task window or a declared schedule change.

**Failure branches:** switch cost uncharged; resumption point missing or unusable; thrashing read as productivity.  **Recovery:** reconstruct the resumption point from logs, charge the cost retroactively, impose a single-task window.

## 13. Algorithm 7 — Control interference and monitor conflict

**Input:** concurrent demands, suppression set, conflict signals.  **Output:** interference assessment and a control action.

1. Identify the interference class: response conflict, stimulus conflict, memory conflict, or resource competition.
2. Measure conflict with an observable: error rate, latency, or a validated conflict signal.
3. Distinguish interference from difficulty: hard tasks are not automatically conflicting tasks.
4. Apply control proportionally to measured conflict, not to anticipated conflict alone.
5. Record the control cost; control is itself an allocation.
6. Test whether the suppression target is actually suppressed or merely deprioritized.
7. Detect control failure: performance degrades without a corresponding increase in control.
8. Where interference is irreducible, serialize the tasks rather than interleaving them.
9. Re-evaluate the distractor inventory when interference changes without a task change.

**Failure branches:** conflict confused with load; control applied to difficulty; suppression of the wrong competitor.  **Recovery:** re-measure conflict and load separately, re-derive the suppression target from the actual error pattern.

## 14. Algorithm 8 — Decompose and manage cognitive load

**Input:** task, presentation, agent expertise.  **Output:** LoadProfile with a management plan.

1. Decompose demand into intrinsic (inherent structure), extraneous (presentation and search), and germane (structure-building effort).
2. Estimate each component with a stated basis; do not assign all demand to one bucket.
3. Reduce extraneous load first: split-attention, redundancy, redundant search, modality mismatch.
4. Preserve intrinsic load that carries correctness-relevant structure; reducing it changes the task.
5. Treat germane load as an investment, not as waste; it is the component that produces transferable structure.
6. Check the expertise reversal: support that helps a novice can hinder an expert.
7. Chunk only where the chunk preserves the relations it replaces; record what was preserved and what was lost.
8. Measure with at least two bases: performance and a subjective or physiological indicator.
9. Record the mismatch between estimated and measured load.
10. Where intrinsic load exceeds capacity, change the sequence or the prerequisite structure — not the correctness criteria.
11. Forbid “simplification” that deletes conditions, branches, invariants or verification steps; that is a different task (see §38).

**Failure branches:** extraneous load reduced by deleting content; all load labelled intrinsic to avoid redesign; chunking that destroys relations.  **Recovery:** restore the deleted structure from the authoritative source, re-decompose, and re-measure.

## 15. Algorithm 9 — Detect overload and degrade gracefully

**Input:** LoadProfile, CapacityBudget, live performance.  **Output:** overload classification and a declared degradation mode.

1. Define overload operationally: measured demand exceeds effective capacity for longer than the tolerance window.
2. Detect early indicators: rising error rate, lengthening latency, abandoned checks, skipped verification.
3. Distinguish overload from disengagement: both reduce output, only one increases demand.
4. Name the degradation mode before it happens: shed low-value tasks, reduce fidelity explicitly, queue, request help, stop.
5. Degrade by declared rule, not by silent omission.
6. Never degrade by removing a safety check, an invariant or a verification step.
7. Record what was shed, who was affected, and what debt was created.
8. Set a recovery condition and a review point.
9. Notify affected parties when degradation changes the guarantee they were given.
10. Update the capacity model with the observed threshold.

**Failure branches:** silent quality collapse; safety check shed first; overload treated as a discipline problem.  **Recovery:** restore shed checks before resuming, disclose the interval, recalibrate the threshold.

## 16. Algorithm 10 — Manage vigilance, fatigue and mind-wandering

**Input:** VigilanceState, task duration, break history.  **Output:** state estimate and a restoration action.

1. Estimate time on task and the detection-performance trend, with false alarms reported separately.
2. Model the vigilance decrement as expected, not as individual failure.
3. Distinguish decrement (within session) from fatigue (cumulative) and from sleep pressure.
4. Schedule breaks by measured trend, not by a fixed interval alone.
5. Use brief, rare breaks where evidence supports them; do not assume any break is restorative.
6. For high-consequence monitoring, add a second independent monitor or automate detection; do not rely on sustained human vigilance.
7. Detect mind-wandering with at least one probe method and record content class.
8. Where mind-wandering is harmless or productive (incubation), allow it explicitly and record the allowance.
9. Where mind-wandering is costly, apply a refocus action or a task redesign, not only exhortation.
10. Record the restoration actually taken and the measured recovery.
11. Never claim vigilance is restored without evidence; report the residual risk.

**Failure branches:** vigilance decrement attributed to carelessness; break policy asserted without measurement; mind-wandering both punished and required (incubation).  **Recovery:** measure the trend, replace exhortation with structural change, and separate deliberate incubation windows from uncontrolled drift.

## 17. Algorithm 11 — Allocate attention across agents and tasks

**Input:** multiple agents or tasks, budgets, priorities, obligations.  **Output:** an allocation across the set with equity accounting.

1. Identify every agent whose attention is being allocated, including the allocating agent.
2. Record whether attention is given voluntarily, contractually, or extracted.
3. Compute the allocation that serves the objective.
4. Compute the distributional consequence: who receives attention, who waits, who is never served.
5. Apply a declared fairness criterion; do not let the objective function decide fairness implicitly.
6. Reserve capacity for obligations that are not objective-serving: safety, care, legal duty.
7. Record the price of attention where a market or budget mechanism is used.
8. Detect attentional poverty: an agent or task starved below the declared floor for longer than tolerance.
9. Record substitution risk: attention moved to a measurable task at the expense of an unmeasured one.
10. Publish the allocation and its basis to affected parties.
11. Re-evaluate when the objective changes; stale allocations accumulate debt.

**Failure branches:** objective optimized while a floor is violated; measurable tasks crowd out unmeasured duties; “market” pricing presented as neutral.  **Recovery:** restore the floor, disclose the substitution, and re-specify the objective to include the omitted duty.

## 18. Algorithm 12 — Govern interruptions and notifications

**Input:** interruption candidate, InterruptionRecord, policy.  **Output:** gate decision with cost accounting.

1. Classify the interruption: alert, update, request, social contact, machine event.
2. Estimate urgency (time sensitivity) and importance (consequence), separately.
3. Estimate the cost of admitting it now versus the cost of deferring it.
4. Apply the gate: admit, queue, batch, suppress, or escalate.
5. Admit immediately only when urgency and importance both clear their thresholds, or when a safety rule requires it.
6. Batch deferrable items into declared windows; batching is a policy, not an accident.
7. Charge the interruption to the notification budget; when the budget is exhausted, only escalations pass.
8. Preserve the resumption point of the interrupted task before delivery.
9. Record the measured cost after the interruption, not only the estimate.
10. Audit the gate against outcomes: were admitted interruptions worth their cost; were suppressed ones harmful?
11. Publish the budget and the escalation rules to senders, so the gate is predictable.
12. Never suppress a safety-critical channel; give it a separate, audited path.

**Failure branches:** salience-driven admission; budget without escalation path; safety channel suppressed by policy; cost estimated but never measured.  **Recovery:** re-derive thresholds from measured cost, restore the safety path unconditionally, publish the corrected policy.

## 19. Algorithm 13 — Detect attention capture and manipulation

**Input:** interface, recommender, agent or design under audit; CaptureAudit.  **Output:** classification with evidence and remedy.

1. Inventory capture mechanisms: variable-ratio reinforcement, infinite continuation, social pressure, autoplay, scarcity cues, fear cues, personalized salience.
2. Distinguish transparent persuasion (disclosed purpose, available exit) from covert capture.
3. Test exit: can the agent stop, and at what cost, without penalty?
4. Test disclosure: is the purpose of the influence visible at the moment of influence?
5. Test counterfactual value: would the agent choose this allocation with full information and time?
6. Classify: none, persuasive, manipulative, coercive.
7. Record evidence class for the classification; do not upgrade an inference to a fact.
8. Require an independent auditor; a capturer may not certify its own neutrality.
9. Apply the remedy proportionate to classification: disclosure, default change, budget, removal, sanction.
10. Re-audit after the remedy; capture mechanisms regrow under optimization pressure.
11. Record engagement metrics separately and refuse to treat them as value.

**Failure branches:** engagement used as consent; audit performed by the optimizing party; remedy that changes the label without changing the mechanism.  **Recovery:** install independent audit, remove the mechanism rather than relabel it, and re-measure the counterfactual.

## 20. Algorithm 14 — Protect deep work and flow conditions

**Input:** task class, policy, environment.  **Output:** protected windows with entry and exit rules.

1. Identify tasks that require sustained, uninterrupted allocation with high working-memory demand.
2. Define minimum viable block length from the task's structure, not from preference.
3. Protect the block: no admissions except escalations, no batching inside the block.
4. Set entry conditions: context loaded, resumption point not needed, notifications gated.
5. Set exit conditions and a required cool-down for context clearance.
6. Match challenge to skill for flow-compatible conditions, and record the match as a hypothesis rather than a guarantee.
7. Do not convert flow into a productivity target; absorption is not output and not welfare.
8. Record the block's actual interruption count and the resulting cost.
9. Where protection is impossible, declare fragmented mode and adjust the task choice rather than pretending.
10. Re-evaluate the policy when protection systematically fails; a policy that never holds is a false guarantee.

**Failure branches:** flow romanticized into an obligation; protection declared but not enforced; fragmented mode denied while work fragments.  **Recovery:** measure enforcement, downgrade the claim, and re-select tasks compatible with actual conditions.

## 21. Algorithm 15 — Split attention between exploration and exploitation

**Input:** objectives, uncertainty map, opportunity set.  **Output:** an explicit exploration share with justification.

1. Record the current exploitation demands and their deadline pressure.
2. Record where uncertainty is highest and where information would change action.
3. Assign an exploration share as a policy parameter, not as leftover capacity.
4. Protect the share against deadline pressure up to a declared limit.
5. Require that exploration produce records: what was learned, what changed.
6. Detect exploration without learning: activity that does not reduce uncertainty.
7. Detect exploitation without monitoring: action that does not check for change in the world.
8. Reserve a monitoring floor for the environment; a fully exploited model stops noticing.
9. Rebalance when the cost of ignorance exceeds the cost of exploration, using explicit estimates.
10. Record the resulting split and its outcomes so the parameter can be evaluated.

**Failure branches:** exploration zeroed under pressure; exploration as unbounded curiosity with no learning record; monitoring floor consumed.  **Recovery:** restore the share or the floor, require learning records, and re-derive the split from measured outcomes.

## 22. Algorithm 16 — Audit salience–value misalignment

**Input:** SalienceVectors, AttentionValueRecords, outcomes.  **Output:** SalienceMisalignment records and corrective actions.

1. Rank demands by salience and, independently, by declared value.
2. Compute rank divergence and magnitude; record both directions.
3. Attribute divergence to a cause hypothesis: novelty inflation, reward cue, threat bias, social pressure, model bias, or correct detection of a real asymmetry.
4. Rule out the benign explanation first: sometimes salient things are important.
5. Where divergence is systematic, treat it as a property of the salience source, not of individual stimuli.
6. Apply correction at the source: recalibrate, reweight, or retire the channel.
7. Verify correction on held-out cases; do not tune on the cases that produced the finding.
8. Record the residual divergence; zero divergence is not the target — correspondence with value is.
9. Re-audit on a schedule, and immediately after any change to the optimization target.

**Failure branches:** divergence “fixed” by changing the value ranking to match salience; audit tuned to its own sample; divergence assumed always pathological.  **Recovery:** restore the independent value ranking, re-audit on held-out data, and record cases where salience was correct.

## 23. Algorithm 17 — Design and version an attention policy

**Input:** audit results, budgets, obligations, stakeholder constraints.  **Output:** AttentionPolicy with evaluation plan and rollback.

1. State the objective the policy serves, in terms that can be violated.
2. Declare protected activities that the policy may not starve.
3. Set budget rules: notification budget, interruption thresholds, exploration share, monitoring floor.
4. Set deep-work windows and break schedules with their evidence basis.
5. Define exceptions and who may authorize them.
6. Define the evaluation plan before deployment: which metrics, measured how, over what period.
7. Define the rollback path and its trigger.
8. Version the policy and record the prior version it supersedes.
9. Publish the policy to everyone whose attention it constrains.
10. Do not let the policy's own success metrics be chosen after the results are known.

**Failure branches:** policy without a violable objective; exceptions that swallow the rule; metrics chosen post hoc.  **Recovery:** restate the objective, restrict exceptions to named authorities, and fix the evaluation plan before the next cycle.

## 24. Algorithm 18 — Revise the attention policy on evidence

**Input:** evaluation results, incidents, audits, dissent.  **Output:** revised policy with preserved history.

1. Compare measured outcomes with the declared evaluation plan.
2. Separate outcome change caused by the policy from change caused by the environment.
3. Record failed predictions explicitly; a policy that was wrong is evidence, not embarrassment.
4. Collect dissent from affected parties before revision, not after.
5. Prefer the minimal revision that addresses the measured failure.
6. Do not revise away a protected floor or a safety path to improve a headline metric.
7. Re-run the evaluation on the revised policy; do not assume improvement.
8. Keep the prior version retrievable with its results.
9. Record the revision in the attention-policy history with reason, author and evidence class.
10. Propagate consequences to dependent policies, schedules and budgets.

**Failure branches:** policy churn without evaluation; revision that removes the constraint that produced the failure signal; silent version replacement.  **Recovery:** restore the prior version, re-run the evaluation, and record the failed revision as a documented attempt.

## 25. Integrated pseudocode

```text
FUNCTION ATTENTION_CYCLE(event_stream, substrate, policy):
    demands = REGISTER_DEMANDS(event_stream)          # explicit, framed, attributed
    IF demands.is_empty:
        RECORD_NO_ALLOCATION_JUSTIFIED(demands)
        RETURN IdleState(capacity=UNCHANGED)

    budget = ESTIMATE_CAPACITY(substrate, demands.time_window)
    IF budget.uncertainty > policy.max_uncertainty:
        budget = CONSERVATIVE_BUDGET(budget, policy)

    FOR EACH demand IN demands:
        demand.salience = COMPUTE_SALIENCE_CHANNELS(demand, context, weights)
        demand.priority = ASSIGN_PRIORITY(demand, objectives, urgency_basis)

    misalignment = AUDIT_SALIENCE_VALUE_GAP(demands)
    IF misalignment.systematic:
        weights = CORRECT_SALIENCE_SOURCE(misalignment)   # source, not stimulus

    selected, deferred = SELECT_WITHIN_BUDGET(demands, budget, priorities)
    suppression_set = DERIVE_SUPPRESSION_SET(selected, distractors)

    IF suppression_set.untested:
        RUN_SELECTIVITY_TEST(suppression_set)
    DECLARE_BLINDNESS_EXPOSURE(selected, deferred)

    load = DECOMPOSE_LOAD(selected, expertise, presentation)
    IF load.extraneous_reducible:
        load = REDUCE_EXTRANEOUS(load)               # never delete intrinsic structure
    IF load.intrinsic > budget.effective_capacity:
        RETURN RESTRUCTURE_SEQUENCE(load, preserve_correctness=True)

    IF load.exceeds_threshold:
        mode = DECLARE_DEGRADATION_MODE(load, policy)
        IF mode.affects_safety_check:
            RETURN REFUSE_DEGRADATION(mode)          # safety checks are not sheddable
        APPLY_DEGRADATION(mode); RECORD_DEBT(mode)

    WHILE allocation_active:
        conflict = MONITOR_CONFLICT(performance)
        IF conflict.rising:
            APPLY_CONTROL(conflict, cost_accounted=True)

        IF switch_required:
            point = WRITE_RESUMPTION_POINT(current_task)
            IF NOT VERIFY_RESUMPTION(point):
                HOLD_AND_REPAIR(point)
            COST = CHARGE_SWITCH_COST(from_task, to_task)
            IF COST > expected_gain:
                RECORD_SWITCH_REFUSED(); CONTINUE

        IF vigilance_declining:
            RESTORE = SCHEDULE_RESTORATION(vigilance_state)
            IF NOT RESTORE.evidence_based:
                ADD_INDEPENDENT_MONITOR(monitoring_task)

    IF interruption_arrives:
        gate = GATE_INTERRUPTION(urgency, importance, budget, policy)
        IF gate.admit:
            PRESERVE_RESUMPTION(current_task)
            CHARGE_NOTIFICATION_BUDGET()
            RECORD_MEASURED_COST_AFTER()

    capture = AUDIT_CAPTURE(event_stream, independent_auditor=True)
    IF capture.classification >= manipulative:
        APPLY_REMEDY(capture); ESCALATE(capture)

    IF policy_evaluation_due:
        policy = REVISE_POLICY_WITH_EVIDENCE(policy, measured, dissent)

    RETURN AllocationOutcome(
        selected, deferred, suppression_set, load, mode,
        unmeasured_cost=budget.unmeasured,
        residual_blindness=blindness_exposure,
        attention_debt=debt_ledger,
        exploration_share=policy.exploration_share,
        monitoring_floor=policy.monitoring_floor,
        audit=capture
    )
```

The pseudocode is a contract sketch, not an implementation. Each function must preserve its evidence record, its cost accounting and its failure branches. A shortcut that ranks by salience, charges no switch cost, degrades by deleting checks, or audits itself does not implement this algorithm.

## 26. Scientific-to-engineering translation rules

1. Translate the functional relation supported by the study, not the anatomical label or the experimental paradigm.
2. Record species, age, expertise, task, modality, load condition and response measure before comparing attention behaviour.
3. Separate an observable (latency, fixation, omission) from the inference about the underlying capacity or selection mechanism.
4. Do not infer a single attentional resource from a single dual-task result; report the resource structure that was tested.
5. Do not infer unlimited capacity from the absence of measured cost; the measurement may have missed it.
6. Treat working-memory slot estimates as ranges with uncertainty, not as architectural constants.
7. Treat load ratings and physiological indices as convergent indicators, not as direct measurements of a quantity.
8. Do not infer value from salience, or salience from value; test the divergence.
9. Do not treat vigilance performance as a stable trait; model the trend over time on task.
10. Do not treat breaks, notifications or multitasking as free until cost has been measured in the target setting.
11. Do not generalize interruption costs across task classes, expertise levels or cultures without re-measurement.
12. Treat flow and absorption as hypotheses about conditions, not as productivity guarantees.
13. Treat comparative findings (insects, birds, primates) as evidence about functional organization where the paradigm is comparable, and as analogy otherwise.
14. Treat machine attention mechanisms as engineering devices with known failure modes, not as models of biological attention.
15. A neural attention weight is not an explanation of network behaviour, and a correlate of attention is not phenomenal attention.

## 27. Research programmes and experimental designs

### EXP-109-01 — Salience–value divergence
Compare salience-ranked and value-ranked allocation on held-out tasks; measure divergence magnitude and whether correction generalizes.

### EXP-109-02 — Capacity estimation accuracy
Compare declared capacity budgets with measured throughput in the same substrate across task classes; report interval coverage, not just error.

### EXP-109-03 — Selectivity with and without suppression
Measure performance with distractors present, absent and actively suppressed; distinguish filtering from mere non-selection.

### EXP-109-04 — Switch cost accounting
Compare predicted and measured switch costs across task pairs; test whether a cost model trained on one pair transfers.

### EXP-109-05 — Resumption point sufficiency
Have an independent agent resume from stored points only; measure completion success and error types.

### EXP-109-06 — Interruption budget calibration
Vary notification budgets and thresholds; measure admitted-versus-worth and suppressed-versus-harmful rates.

### EXP-109-07 — Extraneous versus intrinsic load reduction
Reduce presentation load while holding content fixed, and reduce content while holding presentation fixed; compare learning and error structure.

### EXP-109-08 — Overload degradation profiles
Induce overload and compare declared degradation modes on safety-check retention, debt accumulation and recovery time.

### EXP-109-09 — Vigilance and break scheduling
Compare fixed-interval, trend-triggered and no-break schedules on detection and false alarms in a high-consequence monitoring task.

### EXP-109-10 — Mind-wandering governance
Compare suppression, allowance and redesign of task conditions on output quality and reported experience.

### EXP-109-11 — Deep-work protection enforcement
Measure interruption counts and completion in protected versus nominally protected windows.

### EXP-109-12 — Exploration share and learning yield
Vary the exploration share and measure uncertainty reduction per unit of attention, including cases with no learning.

### EXP-109-13 — Capture detection and false positives
Apply the capture audit to designed interfaces with known mechanisms and to benign interfaces; report detection and false-positive rates.

### EXP-109-14 — Comparative attention under risk
Test foraging or scanning tasks across species and ecologies; identify which allocation signatures survive changes in the reward and predation structure.

### EXP-109-15 — Cross-substrate portability
Execute the same functional contracts (demand registration, budget, salience channels, cost accounting, degradation) on a human team, a robot with fixed perception budget, and a conventional program; report which contracts transfer and which fail.

## 28. Metrics

- demand registration coverage and false-registration rate;
- capacity-estimate interval coverage (declared interval versus measured throughput);
- salience–value rank divergence, magnitude and direction;
- selectivity index (performance with distractors versus without);
- residual interference after suppression;
- switch cost error (predicted minus measured) and resumption latency;
- resumption-point sufficiency, measured by independent resumption success;
- interruption cost per admitted event and cost of deferred events;
- notification-budget compliance and escalation latency;
- extraneous-load reduction achieved with content held fixed;
- germane-load yield (structure built per unit of allocated effort);
- overload incident rate, degradation-mode reversibility, debt accumulated per incident;
- vigilance decrement slope, false-alarm rate, restoration recovery;
- mind-wandering rate by content class and its measured cost or benefit;
- deep-work block integrity (interruptions per block, completion rate);
- exploration share actually delivered and uncertainty reduction per unit attention;
- monitoring-floor compliance;
- capture-detection rate, false-positive rate and remedy durability;
- attentional-poverty incidence (agents or tasks below floor);
- policy evaluation coverage and revision traceability.

No aggregate score may hide a critical failure. Report per agent, per task class, per modality, per expertise level and per risk class. A high average utilisation that conceals a starved obligation, a shed safety check, or an agent whose attention was extracted without disclosure is a failed implementation.

## 29. Invariants

1. Attention allocation is explicit and recorded; there is no anonymous allocation.
2. No allocation without a stated objective and a stated priority rule.
3. Salience is never treated as importance or value.
4. Salience is computed per channel and stored with its components.
5. Every salience channel carries provenance, calibration state and known biases.
6. Bottom-up capture and top-down selection are recorded separately.
7. A stimulus that wins competition is not thereby the most valuable.
8. Novelty decays; habituation is modelled explicitly.
9. Habituation is never used to hide a safety signal.
10. Alerting, orienting and executive control are recorded as separate functions.
11. Capacity is finite and estimated with declared uncertainty.
12. Working-memory limits are explicit and never assumed to be zero-cost.
13. Chunking is permitted only when the replaced relations are recorded as preserved or lost.
14. Load is decomposed into intrinsic, extraneous and germane components.
15. Extraneous load is reduced before intrinsic structure is changed.
16. Correctness-relevant structure is never removed to reduce load.
17. Overload triggers a declared degradation mode, not silent omission.
18. Degradation modes are reversible and the guarantees they affect are disclosed.
19. No degradation may remove a safety check, invariant or verification step.
20. Switch cost is charged before a switch is executed.
21. A resumption point is written and verified before an interrupted task is abandoned.
22. Attention residue is recorded for every switch.
23. Interruption admission is gated by urgency and importance, never by salience alone.
24. Notification budgets are finite, enforced and published.
25. Safety-critical channels have an independent audited path and are never suppressed by budget.
26. Interruption cost is measured after the event, not only estimated before it.
27. Suppression is tested; untested suppression is not claimed.
28. Inattentional-blindness exposure is declared for every sustained allocation.
29. Change-blindness exposure is declared; concurrent updates require explicit markers.
30. Vigilance decrement is modelled as expected, with false alarms reported separately.
31. Restoration is claimed only when measured.
32. High-consequence monitoring is not assigned to sustained vigilance alone.
33. Mind-wandering is detected by at least one probe and classified by content.
34. Productive incubation is an explicit allowance, not an unexplained failure.
35. Flow conditions are hypotheses; absorption is not treated as output or as welfare.
36. Exploration share is a policy parameter and never merely leftover capacity.
37. Exploration without a learning record is treated as a defect.
38. A monitoring floor is reserved so that a fully exploited world is still observed.
39. Priorities are recomputed on new evidence; stale priorities are flagged with their age.
40. Tie-breaks use a declared rule.
41. Preemption requires a documented reason and a resumption plan.
42. Every preemption has a cost accounting.
43. The attention of a person is never treated as a free input.
44. Attention is not extracted by covert influence.
45. Engagement metrics are never treated as evidence of value or consent.
46. Capture audits are performed independently of the party that captures.
47. Attentional manipulation is remediated at the mechanism, not at the label.
48. Attention debt is recorded, attributed and discharged.
49. Allocations respect declared floors for agents and obligations that are not objective-serving.
50. Attention policy is versioned, published, evaluated and reversible.
51. Policy revision is evidence-based and never removes a safety floor to improve a metric.
52. Individual capacity differences are recorded; population averages are labelled as such.
53. Cross-substrate transfer preserves the functional contract and cost accounting, not the mechanism.
54. A salience model is not neutral because it is mathematical; its biases are audited.
55. Machine attention weights are not explanations of behaviour.
56. Functional implementation is not presented as proof of consciousness or phenomenal attention.

## 30. Acceptance scenarios

- **AC-109-01:** a dashboard highlights the most visually salient item; the system ranks by value and records the salience gap.
- **AC-109-02:** a request arrives with a deadline but no stated consequence; the system records a preference, not a constraint.
- **AC-109-03:** capacity is unknown for a new task class; the system allocates conservatively and records the uncertainty.
- **AC-109-04:** a learned salience channel is applied outside its training distribution; the system refuses and flags the scope violation.
- **AC-109-05:** novelty drives selection of an irrelevant item; the system records a SalienceMisalignment with cause “novelty inflation”.
- **AC-109-06:** urgency accumulates until every demand is critical; the system detects rank collapse and restores consequence-based ranking.
- **AC-109-07:** a distractor set is “suppressed” with no measurement; the system requires a selectivity test before claiming suppression.
- **AC-109-08:** a sustained allocation hides an unexpected safety event; the system had declared the blindness exposure in advance.
- **AC-109-09:** a background parameter changes without a marker; the system records change-blindness exposure and adds a change notice.
- **AC-109-10:** a switch is requested whose cost exceeds the gain; the system refuses the switch and records the reason.
- **AC-109-11:** an interrupted task is abandoned with no resumption point; the system repairs the point before switching.
- **AC-109-12:** another agent cannot resume from a stored point without oral explanation; the point is marked insufficient and rewritten.
- **AC-109-13:** switching repeats with no progress; the system detects thrashing and imposes a single-task window.
- **AC-109-14:** conflict is confused with difficulty; the system separates the two measures and adjusts control.
- **AC-109-15:** extraneous load is reduced while content is held fixed; intrinsic structure and correctness criteria are unchanged.
- **AC-109-16:** a “simplification” is proposed that deletes branches to reduce load; the system refuses and cites §38.
- **AC-109-17:** support that helps novices hinders experts; the system records the expertise reversal and adapts.
- **AC-109-18:** load exceeds capacity; the system applies a declared degradation, discloses it, and refuses to shed a safety check.
- **AC-109-19:** detection performance declines over a long monitoring shift; the system schedules restoration or adds an independent monitor.
- **AC-109-20:** a break is taken and recovery is claimed without measurement; the system records the claim as unverified.
- **AC-109-21:** mind-wandering is detected during a low-stakes task; the system allows it as explicit incubation and records the content class.
- **AC-109-22:** a deep-work window is declared but interrupted eleven times; the system records the failure and downgrades the guarantee.
- **AC-109-23:** exploration is zeroed by a deadline; the system restores the policy share or records the accepted ignorance cost.
- **AC-109-24:** a notification is admitted because it is salient, not because it is urgent or important; the gate is flagged as defective.
- **AC-109-25:** a recommender optimizes engagement while the audit finds variable-ratio reinforcement and no exit; it is classified manipulative and remediated at the mechanism.
- **AC-109-26:** an attention map is presented as an explanation of a model's decision; the system records it as E6 output, not as explanation.

## 31. Failure taxonomy and recovery

- **FT-109-01. Demand inflation.** Every stimulus registered as a demand. Recovery: registration threshold tied to consequence; periodic pruning.
- **FT-109-02. Demand blindness.** Real demands never enter the queue. Recovery: discovery channel and periodic environment scan.
- **FT-109-03. Infinite-capacity assumption.** No budget declared. Recovery: estimate with an interval, re-measure after incidents.
- **FT-109-04. Salience capture of priority.** Ranking by salience instead of value. Recovery: independent value ranking, recompute priorities.
- **FT-109-05. Channel leakage.** A learned salience channel used outside its domain. Recovery: scope restriction and held-out validation.
- **FT-109-06. Phantom suppression.** Filtering claimed but not tested. Recovery: selectivity test, residual-interference reporting.
- **FT-109-07. Uncharged switching.** Switches executed without cost accounting. Recovery: retroactive cost charge, resumption audit.
- **FT-109-08. Missing resumption point.** Interrupted work cannot be resumed. Recovery: reconstruct from logs, rewrite the point, verify independently.
- **FT-109-09. Load laundering.** Demand relabelled intrinsic to avoid redesign. Recovery: re-decompose, reduce extraneous load, preserve structure.
- **FT-109-10. Simplifying overload.** Load reduced by deleting correctness-relevant structure. Recovery: restore from authoritative source, re-decompose, re-measure.
- **FT-109-11. Silent degradation.** Quality falls with no declaration. Recovery: declare the mode, disclose affected guarantees, restore shed checks.
- **FT-109-12. Vigilance fiction.** Sustained monitoring assumed reliable. Recovery: trend measurement, independent monitor, structural change.
- **FT-109-13. Extraction disguised as personalization.** Covert capture presented as service. Recovery: independent audit, mechanism removal, exit restoration.
- **FT-109-14. Policy theatre.** Policy declared, never enforced or evaluated. Recovery: measure enforcement, downgrade the claim, revise with evidence.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- a demand registry with framing class, attribution and deferral consequence;
- a capacity service holding modality-structured budgets with intervals and calibration dates;
- a salience pipeline computing per-channel components with estimator and scope metadata;
- a priority engine that consumes objectives and urgency bases independently of salience;
- a misalignment auditor comparing independent salience and value rankings on held-out cases;
- a selectivity tester driving distractor-present and distractor-absent conditions;
- a switch ledger with predicted and measured cost, residue and resumption references;
- a resumption-point store with validity, staleness and independent-resumption verification;
- an interruption gate with urgency/importance thresholds, budget enforcement and escalation path;
- a load decomposer with presentation-format variants and expertise-aware parameters;
- a degradation-mode registry with reversibility and guarantee-disclosure fields;
- a vigilance monitor reading detection and false-alarm trends and scheduling restoration;
- an exploration-share and monitoring-floor controller exposed as policy parameters;
- a capture auditor run by a party independent of the optimizing component;
- a debt ledger attributing deferred processing to a creditor and a discharge plan;
- a policy store with versioning, publication, evaluation plan and rollback.

A language model may draft salience explanations, summarise load reports and propose policy revisions. It must not be the sole authority for capacity estimates, safety-channel gating, capture classification or degradation decisions that affect guarantees. Consequential transitions require authorized evidence and deterministic checks.

## 33. Resource and runtime considerations

Salience computation is cheap relative to the cost of misallocation, but per-channel pipelines can dominate runtime in high-throughput settings. Practical rules:

1. Compute coarse salience first and refine only the surviving candidates; record that a coarse filter was used.
2. Cache salience vectors with their competition context; a vector computed for one set is invalid in another.
3. Bound the audit cost: sampling for misalignment audits is acceptable if the sampling rule is recorded and coverage is reported.
4. Keep switch and interruption ledgers cheap to write; they are worthless if writing them is skipped under load.
5. Degradation must not be implemented by disabling the logging that would reveal degradation.
6. Budget accounting must itself be O(1) in the hot path, or it will be bypassed.
7. Prefer deterministic gates for safety channels; a probabilistic gate on a safety signal is a safety failure.
8. Measure the overhead of governance and report it; governance that consumes the resource it governs is a design error.

## 34. Ethics, safety and limits

- Attention is a limited personal resource; extracting it without disclosure is a harm, not a growth strategy.
- Notification design is a moral design decision: it distributes interruption costs to the receiver and benefits to the sender.
- Engagement is not consent, and interaction is not endorsement.
- Children, fatigued operators and distressed agents have reduced effective capacity; allocation must account for that asymmetry.
- High-consequence monitoring must not depend on sustained vigilance alone.
- Accessibility requires that salience channels do not rely on a single modality.
- Degradation must never silently remove a safety check, an invariant or a verification step.
- Cost accounting must include the resumption cost borne later by the interrupted party.
- An attention policy that requires constant availability is a policy that has hidden its cost.
- No result here establishes phenomenal attention or consciousness in any substrate.

## 35. Scientific basis and interpretive limits

### 35.1. Принцип переноса: алгоритм, а не среда

Переносится функциональное отношение: как система регистрирует запрос на обработку, оценивает конечный ресурс, вычисляет конкурирующую значимость по отдельным каналам, разрешает конфликт между значимостью и ценностью, выбирает и подавляет, платит за переключение, сохраняет точку возобновления, раскладывает нагрузку, объявляет деградацию при перегрузке, управляет бдительностью и восстанавливается после неё, распределяет внимание между агентами, ограничивает прерывания и аудирует захват внимания. Не переносятся нейроны, медиаторы, анатомия зрительной коры, социальные институты и конкретные интерфейсы. Нейронный коррелят внимания не является вниманием; вес внимания в модели не является объяснением её поведения.

Правила:
1. Описывать механизм через вход, операцию, выход, условие отказа и проверяемый результат.
2. Указывать вид, возраст, экспертизу, задачу, модальность, условие нагрузки и измеряемый показатель.
3. Отделять наблюдаемый показатель (латентность, фиксация, пропуск) от вывода о ресурсе или механизме отбора.
4. Не выводить единый ресурс внимания из одного результата двойной задачи.
5. Не выводить бесконечную ёмкость из отсутствия измеренных издержек.

### 35.2. Уровни анализа

Материал охватывает: вычислительный уровень (модели значимости, теория ожидаемой ценности контроля, экономика внимания), когнитивный (ёмкость, отбор, переключение, рабочая память, когнитивная нагрузка), нейронный (дорсальная и вентральная сети внимания, биасированное соревнование, лобно-теменной контроль, норадренергическая модуляция), физиологический (зрачок, кожная проводимость, ЭЭГ-корреляты), поведенческий и сравнительный (сканирование у животных, бдительность при риске хищника, ограниченное внимание у птиц и насекомых), уровень развития и экспертизы (эффект обращения экспертизы), социальный и организационный (прерывания, уведомления, совместное распределение) и машинный (механизмы внимания в нейросетях, бюджеты вычислений, оптимизация вовлечённости). Уровни не смешиваются.

### 35.3. Внешние признаки распределения внимания и их алгоритмическая расшифровка

| Внешний признак | Альтернативные объяснения | Алгоритмический принцип |
|---|---|---|
| Ускорение ответа после подсказки | Подготовка моторной реакции, научение | Разделение установки, ориентирования и исполнительного контроля |
| Фиксация взгляда на контрастном объекте | Привычка, моторный паттерн | Значимость как соревнование; проверка конкурирующих каналов |
| Пропуск неожиданного объекта при высокой нагрузке | Плохое зрение, отсутствие взгляда | Слепота к невнимаемому как подпись ёмкости; объявление экспозиции |
| Замедление при смене задачи | Усталость, трудность | Издержка переключения как отдельная статья расхода |
| Рост ошибок при параллельной задаче | Сложность, отсутствие практики | Структура ресурсов; проверка узкого места |
| Обнаружение собственного имени в игнорируемом канале | Низкоуровневые признаки | Поздний отбор и градуированный фильтр, а не «всё или ничего» |
| Падение обнаружения при стабильных ложных тревогах | Снижение мотивации | Снижение бдительности как закономерность, а не небрежность |
| Отчёты о мыслях, не связанных с задачей | Скука, усталость | Блуждание ума как отдельное состояние с собственной ценой |
| Угасание реакции на повторяющийся стимул | Утомление рецепторов | Привыкание, специфичное к стимулу |
| Возобновление реакции после изменения стимула | Общая активация | Дисгабитуация требует проверки специфичности |
| Предпочтение малого немедленного при высокой нагрузке | Импульсивность как черта | Нагрузка сужает временной горизонт |
| Сканирование между кормом и наблюдателем у животного | Случайность | Компромисс «бдительность — потребление»; учёт риска |
| Время возврата к задаче после прерывания больше самого прерывания | Сложность задачи | Остаток внимания и стоимость возобновления измеряются отдельно |
| Рост метрики вовлечённости при ухудшении результата | Шум, задержка | Расхождение прокси и ценности; независимый аудит |

Каждый признак недостаточен. Алгоритм обязан исключать альтернативы и не приписывать системе «внимание» там, где наблюдается лишь реактивность.

### 35.4. Механизмы и их нормативная опора

| Механизм (источник) | Переносимый принцип | Опора |
|---|---|---|
| Редкость внимания (Simon, 1971) | Внимание — дефицитный ресурс при избытке информации; политика распределения обязательна | INV-1, INV-2, INV-50 |
| Ранний фильтр (Broadbent) | Отбор до семантического анализа; проверка уровня отбора | INV-5, INV-6 |
| Ослабление и поздний отбор (Treisman) | Фильтр градуирован, а не бинарен | INV-4, INV-28 |
| Ёмкость и усилие (Kahneman, 1973) | Конечный ресурс и его распределение | INV-11, INV-14 |
| Три сети внимания (Posner & Petersen) | Установка, ориентирование, контроль разделимы | INV-10 |
| Биасированное соревнование (Desimone & Duncan; Moran & Desimone) | Отбор как разрешение конкуренции, а не пропускной клапан | INV-6, INV-27 |
| Дорсальная и вентральная системы (Corbetta & Shulman) | Целевое и стимульное управление различаются | INV-6, INV-46 |
| Теория нагрузки (Lavie) | При высокой нагрузке отбор дистракторов падает | INV-14, INV-15, INV-28 |
| Ёмкость рабочей памяти (Miller; Cowan; Baddeley) | Малое число единиц и необходимость переработки | INV-11, INV-12, INV-13 |
| Когнитивная нагрузка (Sweller; Chandler & Sweller) | Внутренняя, внешняя и продуктивная нагрузка разделимы | INV-14, INV-15, INV-16 |
| Обращение экспертизы (Kalyuga et al.) | Поддержка, полезная новичку, вредит эксперту | INV-15, INV-52 |
| Управление нагрузкой (Paas & van Merriënboer) | Управление нагрузкой — процедура, а не лозунг | INV-15, INV-17 |
| Узкое место двойной задачи (Pashler) | Параллельная обработка ограничена структурно | INV-11, INV-20 |
| Мигание внимания (Raymond et al.) | Временная потеря обработки после цели | INV-11, INV-28 |
| Издержки переключения (Rogers & Monsell; Rubinstein et al.; Monsell) | Смена задачи имеет цену и инерцию | INV-20, INV-42 |
| Остаток внимания (Leroy) | Прежняя задача продолжает занимать ресурс | INV-21, INV-22 |
| Стоимость прерывания (Mark et al.; Iqbal & Horvitz) | Прерывание дороже своей длительности; вытеснение требует обоснования и плана возврата | INV-23, INV-26, INV-41 |
| Слепота к невнимаемому (Simons & Chabris; Mack & Rock) | Отсутствие отбора означает отсутствие восприятия | INV-28 |
| Слепота к изменениям (Rensink et al.; Simons & Levin) | Без маркера изменение не замечается | INV-29 |
| Конфликт и контроль (Stroop; Eriksen; Botvinick et al.) | Конфликт измеряется и управляет контролем | INV-27 |
| Снижение бдительности (Mackworth; Warm et al.; Sarter et al.) | Бдительность падает закономерно и стоит усилий; критический канал не полагается на неё и не урезается бюджетом | INV-19, INV-25, INV-30, INV-31, INV-32 |
| Теория обнаружения сигнала (Green & Swets) | Разделение чувствительности и критерия | INV-30 |
| Психомоторная бдительность (Robertson et al.) | Провалы внимания измеримы поведенчески | INV-30, INV-33 |
| Блуждание ума (Smallwood & Schooler; Kane et al.; Christoff et al.) | Спонтанная мысль — отдельный режим | INV-33, INV-34 |
| Связь блуждания и неблагополучия (Killingsworth & Gilbert) | Стоимость блуждания измерима, но не универсальна | INV-34 |
| Краткие перерывы (Ariga & Lleras) | Восстановление — проверяемая процедура | INV-31 |
| Динамическая модель стресса и бдительности (Hancock & Warm) | Перегрузка требует объявленной деградации, обратимой и с условием восстановления | INV-17, INV-18, INV-31 |
| Поток (Csikszentmihalyi) | Соответствие сложности и умения как условие | INV-35 |
| Ожидаемая ценность контроля (Shenhav et al.) | Контроль распределяется по ожидаемой выгоде; сравнение опирается на объявленное правило | INV-2, INV-40, INV-42, INV-49 |
| Труд и досуг (Kool & Botvinick) | Избегание усилия как экономическое решение | INV-2, INV-36 |
| Альтернативные издержки усилия (Kurzban et al.) | Субъективное усилие отражает упущенное; отложенная обработка учитывается как долг | INV-1, INV-36, INV-48 |
| Парадокс усилия (Inzlicht et al.) | Усилие не только истощает, но и сигнализирует | INV-2, INV-31 |
| Модели значимости (Itti et al.; Itti & Koch) | Значимость вычислима и проверяема по компонентам; победа в соревновании не означает ценности | INV-3, INV-4, INV-7, INV-54 |
| Управляемый поиск (Wolfe et al.) | Отбор направляется признаками цели | INV-5, INV-28 |
| Стимульное управление (Theeuwes; Awh et al.) | Дихотомия «сверху-снизу» неполна | INV-6, INV-54 |
| Эмоциональное внимание (Vuilleumier) | Угроза и аффект меняют приоритет | INV-3, INV-54 |
| Побудительная значимость (Berridge & Robinson) | Значимость ≠ удовольствие ≠ ценность | INV-3, INV-54 |
| Ошибка предсказания награды (Schultz et al.) | Награда как обучающий сигнал, не как ценность | INV-3, INV-37 |
| Новизна и ЧС/ВТО (Bunzeck & Düzel) | Новизна кодируется и угасает | INV-8 |
| Привыкание (Thompson & Spencer; Rankin et al.) | Угасание специфично и восстанавливаемо | INV-8, INV-9 |
| Ориентировочный рефлекс (Sokolov) | Новый стимул вызывает ориентировку | INV-9, INV-10 |
| Негативность рассогласования, P300 (Näätänen et al.; Polich) | Корреляты отбора, а не механизм | INV-10, INV-55 |
| Компромисс «бдительность — потребление» (Lima & Dill) | Распределение под риском имеет оптимум | INV-38, INV-49 |
| Ограниченное внимание у животных (Dukas; Dukas & Kamil) | Внимание конечно у разных видов | INV-11, INV-53 |
| Внимание у насекомых (van Swinderen) | Функциональные аналоги при иной организации | INV-53, INV-56 |
| Нейронная когерентность (Fries) | Коммуникация через синхронизацию, не «внимание» | INV-55 |
| Адаптивное усиление ЧС (Aston-Jones & Cohen) | Уровень активации оптимизируется под задачу | INV-10, INV-30 |
| Множественные ресурсы (Wickens) | Ресурс не один; структура проверяема | INV-11, INV-14 |
| Измерение нагрузки (Hart & Staveland; Paas) | Нагрузка измеряется, а не предполагается | INV-14 |
| Медиамногозадачность (Ophir et al.; Uncapher & Wagner) | Привычка к переключению имеет цену | INV-20, INV-23 |
| Стоимость уведомления (Stothart et al.; Ward et al.) | Уведомление и присутствие устройства стоят ресурса; бюджет обязателен и конечен | INV-23, INV-24, INV-26, INV-43 |
| Экономика внимания (Falkinger) | Внимание распределяется по цене и дефициту | INV-2, INV-39 |
| Вовлечённость и благосостояние (Allcott et al.) | Вовлечённость не равна пользе; пересмотр политики не отменяет защитный порог | INV-45, INV-47, INV-51 |
| Тёмные паттерны (Gray et al.; Fogg) | Влияние требует прозрачности и выхода | INV-44, INV-47 |
| Проектирование зависимости (Schüll) | Переменное подкрепление удерживает | INV-44, INV-46 |
| Механизмы внимания в сетях (Bahdanau et al.; Vaswani et al.) | Инженерный приём с собственными отказами | INV-55 |
| Внимание как не объяснение (Jain & Wallace) | Веса внимания не обосновывают решение | INV-55 |
| Схема внимания (Graziano & Webb) | Модель внимания о себе — гипотеза, не доказательство | INV-56 |
| Точность и свободная энергия (Feldman & Friston) | Внимание как взвешивание точности — гипотеза | INV-3, INV-54 |

### 35.5. Библиография

**Ограниченная ёмкость и отбор**
1. Broadbent, D. E. (1958). *Perception and Communication*. Pergamon Press. DOI: https://doi.org/10.1037/10037-000.
2. Treisman, A. (1969). Strategies and models of selective attention. *Psychological Review*, 76(3), 282–299. DOI: https://doi.org/10.1037/h0027242.
3. Kahneman, D. (1973). *Attention and Effort*. Prentice-Hall.
4. Posner, M. I., & Petersen, S. E. (1990). The attention system of the human brain. *Annual Review of Neuroscience*, 13, 25–42. DOI: https://doi.org/10.1146/annurev.ne.13.030190.000325.
5. Posner, M. I., & Rothbart, M. K. (2007). Research on attention networks as a model for the integration of psychological science. *Annual Review of Psychology*, 58, 1–23. DOI: https://doi.org/10.1146/annurev.psych.58.110405.085516.
6. Desimone, R., & Duncan, J. (1995). Neural mechanisms of selective visual attention. *Annual Review of Neuroscience*, 18, 193–222. DOI: https://doi.org/10.1146/annurev.ne.18.030195.001205.
7. Moran, J., & Desimone, R. (1985). Selective attention gates visual processing in the extrastriate cortex. *Science*, 229(4715), 782–784. DOI: https://doi.org/10.1126/science.4023713.
8. Reynolds, J. H., & Desimone, R. (1999). The role of neural mechanisms of attention in solving the binding problem. *Neuron*, 24(1), 19–29. DOI: https://doi.org/10.1016/S0896-6273(00)80819-3.
9. Corbetta, M., & Shulman, G. L. (2002). Control of goal-directed and stimulus-driven attention in the brain. *Nature Reviews Neuroscience*, 3(3), 201–215. DOI: https://doi.org/10.1038/nrn755.
10. Lavie, N. (2005). Distracted and confused?: Selective attention under load. *Trends in Cognitive Sciences*, 9(2), 75–82. DOI: https://doi.org/10.1016/j.tics.2004.12.004.
11. Theeuwes, J. (2010). Top-down and bottom-up control of visual selection. *Acta Psychologica*, 135(2), 77–99. DOI: https://doi.org/10.1016/j.actpsy.2010.02.006.
12. Awh, E., Belopolsky, A. V., & Theeuwes, J. (2012). Top-down versus bottom-up attentional control: a failed theoretical dichotomy. *Trends in Cognitive Sciences*, 16(8), 437–443. DOI: https://doi.org/10.1016/j.tics.2012.06.010.
13. Wolfe, J. M., Cave, K. R., & Franzel, S. L. (1989). Guided search: an alternative to the feature integration model for visual search. *JEP: Human Perception and Performance*, 15(3), 419–433. DOI: https://doi.org/10.1037/0096-1523.15.3.419.
14. Eriksen, B. A., & Eriksen, C. W. (1974). Effects of noise letters upon the identification of a target letter in a nonsearch task. *Perception & Psychophysics*, 16(1), 143–149. DOI: https://doi.org/10.3758/BF03203267.
15. Stroop, J. R. (1935). Studies of interference in serial verbal reactions. *Journal of Experimental Psychology*, 18(6), 643–662. DOI: https://doi.org/10.1037/h0054651.

**Рабочая память и когнитивная нагрузка**
16. Miller, G. A. (1956). The magical number seven, plus or minus two. *Psychological Review*, 63(2), 81–97. DOI: https://doi.org/10.1037/h0043158.
17. Cowan, N. (2001). The magical number 4 in short-term memory. *Behavioral and Brain Sciences*, 24(1), 87–114. DOI: https://doi.org/10.1017/S0140525X01003922.
18. Baddeley, A. (2003). Working memory: looking back and looking forward. *Nature Reviews Neuroscience*, 4(10), 829–839. DOI: https://doi.org/10.1038/nrn1201.
19. Sweller, J. (1988). Cognitive load during problem solving: effects on learning. *Cognitive Science*, 12(2), 257–285. DOI: https://doi.org/10.1207/s15516709cog1202_4.
20. Chandler, P., & Sweller, J. (1991). Cognitive load theory and the format of instruction. *Cognition and Instruction*, 8(4), 293–332. DOI: https://doi.org/10.1207/s1532690xci0804_2.
21. Kalyuga, S., Ayres, P., Chandler, P., & Sweller, J. (2003). The expertise reversal effect. *Educational Psychologist*, 38(1), 23–31. DOI: https://doi.org/10.1207/S15326985EP3801_4.
22. Paas, F., & van Merriënboer, J. J. G. (2020). Cognitive-load theory: methods to manage working memory load in the learning of complex tasks. *Current Directions in Psychological Science*, 29(4), 394–398. DOI: https://doi.org/10.1177/0963721420922183.
23. Paas, F. (1992). Training strategies for attaining transfer of problem-solving skill in statistics: a cognitive-load approach. *Journal of Educational Psychology*, 84(4), 429–434. DOI: https://doi.org/10.1037/0022-0663.84.4.429.
24. Hart, S. G., & Staveland, L. E. (1988). Development of NASA-TLX: results of empirical and theoretical research. In *Human Mental Workload*, 139–183. DOI: https://doi.org/10.1016/S0166-4115(08)62386-9.
25. Wickens, C. D. (2008). Multiple resources and mental workload. *Human Factors*, 50(3), 449–455. DOI: https://doi.org/10.1518/001872008X288394.

**Переключение, прерывание, двойная задача**
26. Pashler, H. (1994). Dual-task interference in simple tasks: data and theory. *Psychological Bulletin*, 116(2), 220–244. DOI: https://doi.org/10.1037/0033-2909.116.2.220.
27. Pashler, H., Johnston, J. C., & Ruthruff, E. (2001). Attention and performance. *Annual Review of Psychology*, 52, 629–651. DOI: https://doi.org/10.1146/annurev.psych.52.1.629.
28. Raymond, J. E., Shapiro, K. L., & Arnell, K. M. (1992). Temporary suppression of visual processing in an RSVP task: an attentional blink? *JEP: Human Perception and Performance*, 18(3), 849–860. DOI: https://doi.org/10.1037/0096-1523.18.3.849.
29. Rogers, R. D., & Monsell, S. (1995). Costs of a predictable switch between simple cognitive tasks. *JEP: General*, 124(2), 207–231. DOI: https://doi.org/10.1037/0096-3445.124.2.207.
30. Rubinstein, J. S., Meyer, D. E., & Evans, J. E. (2001). Executive control of cognitive processes in task switching. *JEP: Human Perception and Performance*, 27(4), 763–797. DOI: https://doi.org/10.1037/0096-1523.27.4.763.
31. Monsell, S. (2003). Task switching. *Trends in Cognitive Sciences*, 7(3), 134–140. DOI: https://doi.org/10.1016/S1364-6613(03)00028-7.
32. Leroy, S. (2009). Why is it so hard to do my work? The challenge of attention residue when switching between work tasks. *Organizational Behavior and Human Decision Processes*, 109(2), 168–181. DOI: https://doi.org/10.1016/j.obhdp.2009.04.002.
33. Mark, G., Gudith, D., & Klocke, U. (2008). The cost of interrupted work: more speed and stress. *CHI '08*, 107–110. DOI: https://doi.org/10.1145/1357054.1357072.
34. Iqbal, S. T., & Horvitz, E. (2007). Disruption and recovery of computing tasks: field study, analysis, and directions. *CHI '07*, 677–686. DOI: https://doi.org/10.1145/1240624.1240730.
35. Ophir, E., Nass, C., & Wagner, A. D. (2009). Cognitive control in media multitaskers. *PNAS*, 106(37), 15583–15587. DOI: https://doi.org/10.1073/pnas.0903620106.
36. Uncapher, M. R., & Wagner, A. D. (2018). Minds and brains of media multitaskers. *PNAS*, 115(40), 9889–9896. DOI: https://doi.org/10.1073/pnas.1806597115.

**Бдительность, утомление, блуждание ума**
37. Mackworth, N. H. (1948). The breakdown of vigilance during prolonged visual search. *Quarterly Journal of Experimental Psychology*, 1(1), 6–21. DOI: https://doi.org/10.1080/17470214808416738.
38. Green, D. M., & Swets, J. A. (1966). *Signal Detection Theory and Psychophysics*. Wiley.
39. Robertson, I. H., Manly, T., Andrade, J., Baddeley, B. T., & Yiend, J. (1997). 'Oops!': performance correlates of everyday attentional failures. *Neuropsychologia*, 35(6), 747–758. DOI: https://doi.org/10.1016/S0028-3932(97)00015-8.
40. Warm, J. S., Parasuraman, R., & Matthews, G. (2008). Vigilance requires hard mental work and is stressful. *Human Factors*, 50(3), 433–441. DOI: https://doi.org/10.1518/001872008X312152.
41. Sarter, M., Givens, B., & Bruno, J. P. (2001). The cognitive neuroscience of sustained attention. *Brain Research Reviews*, 35(2), 146–160. DOI: https://doi.org/10.1016/S0165-0173(00)00045-X.
42. Hancock, P. A., & Warm, J. S. (1989). A dynamic model of stress and sustained attention. *Human Factors*, 31(5), 519–537. DOI: https://doi.org/10.1177/001872088903100503.
43. Aston-Jones, G., & Cohen, J. D. (2005). Adaptive gain and the role of the locus coeruleus–norepinephrine system. *Annual Review of Neuroscience*, 28, 403–450. DOI: https://doi.org/10.1146/annurev.neuro.28.061604.135709.
44. Smallwood, J., & Schooler, J. W. (2015). The science of mind wandering. *Annual Review of Psychology*, 66, 487–518. DOI: https://doi.org/10.1146/annurev-psych-010814-015331.
45. Kane, M. J., et al. (2007). For whom the mind wanders, and when. *JEP: General*, 136(4), 614–625. DOI: https://doi.org/10.1037/0096-3445.136.4.614.
46. Christoff, K., Irving, Z. C., Fox, K. C. R., Spreng, R. N., & Andrews-Hanna, J. R. (2016). Mind-wandering as spontaneous thought: a dynamic framework. *Nature Reviews Neuroscience*, 17(11), 718–731. DOI: https://doi.org/10.1038/nrn.2016.113.
47. Killingsworth, M. A., & Gilbert, D. T. (2010). A wandering mind is an unhappy mind. *Science*, 330(6006), 932. DOI: https://doi.org/10.1126/science.1192439.
48. Ariga, A., & Lleras, A. (2011). Brief and rare mental "breaks" keep you focused. *Cognition*, 118(1), 82–89. DOI: https://doi.org/10.1016/j.cognition.2010.10.007.

**Слепота и корреляты**
49. Simons, D. J., & Chabris, C. F. (1999). Gorillas in our midst: sustained inattentional blindness for dynamic events. *Perception*, 28(9), 1059–1074. DOI: https://doi.org/10.1068/p281059.
50. Rensink, R. A., O'Regan, J. K., & Clark, J. J. (1997). To see or not to see: the need for attention to perceive changes in scenes. *Psychological Science*, 8(5), 368–373. DOI: https://doi.org/10.1111/j.1467-9280.1997.tb00427.x.
51. Simons, D. J., & Levin, D. T. (1998). Failure to detect changes to people during a real-world interaction. *Psychonomic Bulletin & Review*, 5(4), 644–649. DOI: https://doi.org/10.3758/BF03208840.
52. Polich, J. (2007). Updating P300. *Clinical Neurophysiology*, 118(10), 2128–2148. DOI: https://doi.org/10.1016/j.clinph.2007.04.019.
53. Näätänen, R., Paavilainen, P., Rinne, T., & Alho, K. (2007). The mismatch negativity (MMN) in basic research of central auditory processing. *Clinical Neurophysiology*, 118(12), 2544–2590. DOI: https://doi.org/10.1016/j.clinph.2007.04.026.
54. Vuilleumier, P. (2005). How brains beware: neural mechanisms of emotional attention. *Trends in Cognitive Sciences*, 9(12), 585–594. DOI: https://doi.org/10.1016/j.tics.2005.10.011.
55. Fries, P. (2005). A mechanism for cognitive dynamics: neuronal communication through neuronal coherence. *Trends in Cognitive Sciences*, 9(10), 474–480. DOI: https://doi.org/10.1016/j.tics.2005.08.011.

**Значимость, новизна, привыкание**
56. Itti, L., Koch, C., & Niebur, E. (1998). A model of saliency-based visual attention for rapid scene analysis. *IEEE TPAMI*, 20(11), 1254–1259. DOI: https://doi.org/10.1109/34.730558.
57. Itti, L., & Koch, C. (2001). Computational modelling of visual attention. *Nature Reviews Neuroscience*, 2(3), 194–203. DOI: https://doi.org/10.1038/35058500.
58. Berridge, K. C., & Robinson, T. E. (1998). What is the role of dopamine in reward? *Brain Research Reviews*, 28(3), 309–369. DOI: https://doi.org/10.1016/S0165-0173(98)00019-8.
59. Schultz, W., Dayan, P., & Montague, P. R. (1997). A neural substrate of prediction and reward. *Science*, 275(5306), 1593–1599. DOI: https://doi.org/10.1126/science.275.5306.1593.
60. Bunzeck, N., & Düzel, E. (2006). Absolute coding of stimulus novelty in the human substantia nigra/VTA. *Neuron*, 51(3), 369–379. DOI: https://doi.org/10.1016/j.neuron.2006.06.021.
61. Thompson, R. F., & Spencer, W. A. (1966). Habituation: a model phenomenon for the study of neuronal substrates of behavior. *Psychological Review*, 73(1), 16–43. DOI: https://doi.org/10.1037/h0022681.
62. Rankin, C. H., et al. (2009). Habituation revisited: an updated and revised description of the behavioral characteristics of habituation. *Neurobiology of Learning and Memory*, 92(2), 135–138. DOI: https://doi.org/10.1016/j.nlm.2008.09.012.
63. Sokolov, E. N. (1963). Higher nervous functions: the orienting reflex. *Annual Review of Physiology*, 25, 545–580. DOI: https://doi.org/10.1146/annurev.ph.25.030163.002553.

**Экономика внимания и управление контролем**
64. Simon, H. A. (1971). Designing organizations for an information-rich world. In M. Greenberger (Ed.), *Computers, Communications, and the Public Interest*. Johns Hopkins Press.
65. Falkinger, J. (2007). Attention economies. *Journal of Economic Theory*, 133(1), 266–294. DOI: https://doi.org/10.1016/j.jet.2005.12.007.
66. Shenhav, A., Botvinick, M. M., & Cohen, J. D. (2013). The expected value of control: an integrative theory of anterior cingulate cortex function. *Neuron*, 79(2), 217–240. DOI: https://doi.org/10.1016/j.neuron.2013.07.007.
67. Botvinick, M. M., Braver, T. S., Barch, D. M., Carter, C. S., & Cohen, J. D. (2001). Conflict monitoring and cognitive control. *Psychological Review*, 108(3), 624–652. DOI: https://doi.org/10.1037/0033-295X.108.3.624.
68. Kool, W., & Botvinick, M. (2014). A labor/leisure tradeoff in cognitive control. *JEP: General*, 143(1), 131–141. DOI: https://doi.org/10.1037/a0031048.
69. Kurzban, R., Duckworth, A., Kable, J. W., & Myers, J. (2013). An opportunity cost model of subjective effort and task performance. *Behavioral and Brain Sciences*, 36(6), 661–679. DOI: https://doi.org/10.1017/S0140525X12003196.
70. Inzlicht, M., Shenhav, A., & Olivola, C. Y. (2018). The effort paradox: effort is both costly and valued. *Trends in Cognitive Sciences*, 22(4), 337–349. DOI: https://doi.org/10.1016/j.tics.2018.01.007.

**Сравнительная биология внимания**
71. Lima, S. L., & Dill, L. M. (1990). Behavioral decisions made under the risk of predation: a review and prospectus. *Canadian Journal of Zoology*, 68(4), 619–640. DOI: https://doi.org/10.1139/z90-092.
72. Dukas, R. (2004). Causes and consequences of limited attention. *Brain, Behavior and Evolution*, 63(4), 197–210. DOI: https://doi.org/10.1159/000076781.
73. Dukas, R., & Kamil, A. C. (2000). The cost of limited attention in blue jays. *Behavioral Ecology*, 11(5), 502–506. DOI: https://doi.org/10.1093/beheco/11.5.502.
74. van Swinderen, B. (2005). The remote roots of consciousness in fruit-fly selective attention? *BioEssays*, 27(3), 321–330. DOI: https://doi.org/10.1002/bies.20195.

**Вовлечённость, дизайн, машинное внимание**
75. Stothart, C., Mitchum, A., & Yehnert, C. (2015). The attentional cost of receiving a cell phone notification. *JEP: Human Perception and Performance*, 41(4), 893–897. DOI: https://doi.org/10.1037/xhp0000100.
76. Ward, A. F., Duke, K., Gneezy, A., & Bos, M. W. (2017). Brain drain: the mere presence of one's own smartphone reduces available cognitive capacity. *Journal of the Association for Consumer Research*, 2(2), 140–154. DOI: https://doi.org/10.1086/691462.
77. Allcott, H., Braghieri, L., Eichmeyer, S., & Gentzkow, M. (2020). The welfare effects of social media. *American Economic Review*, 110(3), 629–676. DOI: https://doi.org/10.1257/aer.20190658.
78. Gray, C. M., Kou, Y., Battles, B., Hoggatt, J., & Toombs, A. L. (2018). The dark (patterns) side of UX design. *CHI '18*. DOI: https://doi.org/10.1145/3173574.3174108.
79. Bahdanau, D., Cho, K., & Bengio, Y. (2015). Neural machine translation by jointly learning to align and translate. *ICLR*. arXiv:1409.0473.
80. Vaswani, A., et al. (2017). Attention is all you need. *NeurIPS*. arXiv:1706.03762.
81. Jain, S., & Wallace, B. C. (2019). Attention is not explanation. *NAACL*. arXiv:1902.10186.
82. Graziano, M. S. A., & Webb, T. W. (2015). The attention schema theory: a mechanistic account of subjective awareness. *Frontiers in Psychology*, 6, 500. DOI: https://doi.org/10.3389/fpsyg.2015.00500.
83. Feldman, H., & Friston, K. (2010). Attention, uncertainty, and free-energy. *Frontiers in Human Neuroscience*, 4, 215. DOI: https://doi.org/10.3389/fnhum.2010.00215.

### 35.6. Книги для дальнейшего чтения

- Broadbent, D. E. (1958). *Perception and Communication*. Pergamon Press.
- Kahneman, D. (1973). *Attention and Effort*. Prentice-Hall.
- Mack, A., & Rock, I. (1998). *Inattentional Blindness*. MIT Press.
- Csikszentmihalyi, M. (1990). *Flow: The Psychology of Optimal Experience*. Harper & Row.
- Sweller, J., Ayres, P., & Kalyuga, S. (2011). *Cognitive Load Theory*. Springer.
- Davenport, T. H., & Beck, J. C. (2001). *The Attention Economy*. Harvard Business School Press.
- Wu, T. (2016). *The Attention Merchants*. Knopf.
- Schüll, N. D. (2012). *Addiction by Design*. Princeton University Press.
- Fogg, B. J. (2003). *Persuasive Technology*. Morgan Kaufmann.
- Nobre, A. C., & Kastner, S. (Eds.) (2014). *The Oxford Handbook of Attention*. Oxford University Press.

Книги дают синтез, исторический контекст и терминологию; они не считаются первичным эмпирическим свидетельством там, где их утверждения требуют отдельной проверки. Наличие ссылки не означает, что цитируемая работа поддерживает данную архитектуру.

### 35.7. Ограничения аналогии

Мозг не ведёт журнал переключений и не публикует бюджет уведомлений. Птица, сканирующая горизонт между клевками, не является уменьшенной копией системы управления прерываниями. Слепота к невнимаемому — не доказательство того, что искусственная система «ничего не видит». Коррелят внимания не является механизмом отбора, а вес внимания в нейросети не является объяснением её решения. Переносится не анатомия и не интерфейс, а проверяемая операция: регистрация запроса, оценка конечного ресурса, раздельное вычисление каналов значимости, независимое ранжирование по ценности, проверяемое подавление, учёт издержек переключения, сохранение точки возобновления, разложение нагрузки, объявленная деградация, управление бдительностью, ограничение прерываний и аудит захвата. Перенос успешен только тогда, когда на новой среде воспроизведены внешние признаки и исключены альтернативные объяснения.

## 36. Open questions and falsifiable hypotheses

- **H1:** Ranking by declared value instead of composite salience will reduce costly misallocations on held-out tasks, with a measurable cost in decision latency.
- **H2:** Capacity budgets reported as intervals will predict throughput better than point estimates, and interval width will correlate with task novelty.
- **H3:** Declaring inattentional-blindness exposure before a sustained allocation will increase detection of unexpected events relative to no declaration, at some cost in target-task throughput.
- **H4:** Charging switch cost before switching will reduce thrashing and increase single-task completion, without reducing declared priority satisfaction.
- **H5:** Verified resumption points will raise independent resumption success compared with notes written without verification.
- **H6:** Notification budgets with a separate audited safety path will reduce measured interruption cost without increasing missed critical events.
- **H7:** Reducing extraneous load while holding content fixed will improve learning outcomes more than reducing content while holding presentation fixed.
- **H8:** Declared, reversible degradation modes will reduce silent quality collapse and shorten recovery time relative to undeclared degradation.
- **H9:** Trend-triggered restoration will outperform fixed-interval breaks in high-consequence monitoring, with the advantage depending on task structure.
- **H10:** Explicit allowance of incubation will raise idea yield in divergent tasks while increasing error rate in vigilance tasks.
- **H11:** A protected exploration share will increase uncertainty reduction per unit attention relative to leftover-capacity exploration, at measurable opportunity cost.
- **H12:** Independent capture audits will detect manipulative mechanisms that the optimizing party does not report, with a false-positive rate that can be estimated on benign interfaces.
- **H13:** Comparative allocation signatures (vigilance–intake trade-offs, habituation specificity) will transfer across species according to ecology and fail where the behaviour is explained by simpler processes; this dissociation is testable.
- **H14:** Functional contracts for allocation, cost accounting and degradation will transfer across human, robotic and conventional-computational substrates, while mechanism-specific claims will not.

## 37. Completion criteria

AL-AR04-109 is not implemented merely because the system can rank stimuli or report a workload number. Completion requires:

1. demand registration with framing, attribution and deferral consequence;
2. capacity budgets with intervals, assumptions and recalibration triggers;
3. per-channel salience with provenance, scope and bias records;
4. independent value ranking and recorded salience–value divergence;
5. priority assignment with declared rule, urgency basis and tie-break;
6. selection within budget with an explicit deferred set;
7. tested suppression with residual-interference reporting;
8. declared blindness exposures for sustained allocations;
9. switch cost charged before switching and measured after;
10. verified resumption points with independent resumption testing;
11. interference control proportional to measured conflict;
12. load decomposition into intrinsic, extraneous and germane with two measurement bases;
13. extraneous-load reduction that preserves correctness-relevant structure;
14. declared, reversible degradation that never sheds safety checks;
15. vigilance and fatigue estimation from measured trends with restoration evidence;
16. mind-wandering detection with content classification and governance action;
17. cross-agent allocation with floors, equity reporting and attention-debt accounting;
18. interruption gating with budget, escalation path and measured cost;
19. independent capture audit with classification and mechanism-level remedy;
20. deep-work protection with measured enforcement and honest downgrade when it fails;
21. exploration share and monitoring floor as enforced policy parameters;
22. versioned, published, evaluated and reversible attention policy;
23. reproducible experiments and acceptance tests;
24. documented unsupported functions and open hypotheses.

## 38. No-simplification governance

**ITHINK_NO_SIMPLIFICATION = TRUE**

No contributor, model, agent or reviewer may simplify this specification by removing a branch, condition, counterexample, uncertainty field, evidence distinction, safety gate, alternative hypothesis, provenance link or test that can change correctness, interpretation, transfer, reproducibility or safety.

Compression is allowed only when:
- the complete source procedure remains available;
- the transformation is semantics-preserving;
- all edge cases and invariants remain testable;
- the reduction is explicitly reviewed;
- no evidence level is silently upgraded;
- no unverified capability is represented as completed.

This matters with particular force here, because the subject *is* reduction of demand. Reducing cognitive load is legitimate only when the extraneous component is reduced and correctness-relevant structure is preserved. Deleting a branch, an invariant, a verification step or a failure path in order to make a task fit inside a capacity budget is not load management; it is a different task that no longer implements this algorithm. Such a change must be labelled as a different task and must not claim compliance with AL-AR04-109.

## 39. Relationship to the unified cognitive architecture

AL-AR04-109 connects:
- AL-AR04-019 adaptive skill acquisition: practice requires protected allocation;
- AL-AR04-040 adaptive exploration: exploration share and monitoring floor;
- AL-AR04-074 long-term memory: provenance of allocation decisions, capture audits and policies;
- AL-AR04-082 self-model and calibration: capacity estimates and metacognitive monitoring of one's own allocation;
- AL-AR04-085 explanation and contestation: justification of priority and of interruption;
- AL-AR04-087 assurance case: residual risk after declared degradation;
- AL-AR04-095 prediction error: surprise as a salience channel and as a monitoring signal;
- AL-AR04-096 active experiment selection: attention cost of experiments;
- AL-AR04-097 evidence integration: weighting of testimony under limited attention;
- AL-AR04-098 concept formation: chunking and structure building;
- AL-AR04-099 analogical mapping: load imposed by structural alignment;
- AL-AR04-101 planning and action: schedules, resumption points and preemption;
- AL-AR04-102 social cognition: joint attention, interruption rights and turn-taking;
- AL-AR04-103 communication: salience of messages, notification as speech act;
- AL-AR04-104 teaching: segmentation, pacing and load management in instruction;
- AL-AR04-106 inquiry: attention cost of open-ended investigation;
- AL-AR04-107 uncertainty: allocation under epistemic risk and deep uncertainty;
- AL-AR04-108 values: attention as a distributed good, and attention capture as a normative harm.

The resulting architecture treats attention as a first-class governed resource: demands are registered with attribution, capacity is estimated with uncertainty, salience is computed per channel and never conflated with value, selection is tested rather than assumed, switching carries a charged cost and a verified resumption point, load is decomposed and reduced without deleting correctness-relevant structure, overload produces declared and reversible degradation, vigilance is maintained structurally rather than by exhortation, allocation across agents respects floors, interruptions pass a published gate, capture is audited independently, and the policy that governs all of this is versioned, evaluated and reversible.

**Final principle:** attention is governed correctly only when the system can show what demanded processing and on whose authority, what capacity it assumed and with what uncertainty, which channels made a signal salient and which value ranking disagreed with them, what was selected and what was suppressed with what measured effect, what a switch cost and where work can be resumed, how load was decomposed and what was preserved when it was reduced, what degradation was declared and which guarantee it affected, how vigilance was maintained and with what evidence of restoration, who received attention and who was starved, which interruptions were admitted and at what measured price, who audited the capture and what was remedied, and how the whole policy can be corrected. Engagement, absorption and a clean utilisation figure are not substitutes for value. Similarity to human or animal attention behaviour is a research claim to be tested, never a shortcut to claiming consciousness, subjective experience or phenomenal attention.


---

## 40. 2025–2026 research extension — selection history, predictive context, attention-state transitions and effort regulation

**Version:** 1.1 addendum  
**Purpose:** add research-derived operations not separately represented in v1.0. The original sections 1–39 and Algorithms 1–18 remain unchanged. The extension does not claim that the new findings validate the whole architecture.

### 40.1. Gap analysis

The v1.0 specification already covers capacity budgets, salience channels, priority conflict, selection/filtering, switching and resumption, cognitive load, overload, vigilance, mind-wandering, multi-agent allocation, interruptions, capture, deep work, exploration/exploitation, salience-value misalignment and policy revision.

The literature update reveals narrower gaps:
1. selection history is not identical to current reward or physical salience; learned priority can persist and interact with goals;
2. some extra-target information can predict target location or timing and reduce attentional uncertainty;
3. attention state can be described along two independent axes: external/internal and on-task/off-task;
4. cognitive demand, appraisal, regulation and outcome must be separated before describing informational stress;
5. attention control contributes to working-memory task performance, but the constructs must not be collapsed;
6. reducing choice demand can speed decisions without improving choice quality, consistent with effort conservation rather than automatic performance gain.

These gaps justify six supplementary algorithms. They refine rather than replace the original procedures.

### 40.2. Algorithm 19 — Separate current goals, physical salience and selection history

**Input:** task goal, candidate signals, physical features, prior selections, reward history and context.  
**Output:** SelectionInfluenceProfile with independent goal, bottom-up and history components.

**Procedure:**
1. Record the current task goal and its authorization separately from candidate stimulus features.
2. Estimate physical salience without using the history of previous selections.
3. Reconstruct selection history from timestamped observations, not retrospective self-explanation alone.
4. Record the reward, feedback or predictive outcome associated with prior selection.
5. Estimate the current goal-directed contribution to selection.
6. Estimate stimulus-driven contribution under conditions where goal relevance is controlled.
7. Estimate selection-history contribution under conditions where current reward and physical salience are controlled.
8. Test whether a previously selected or rewarded feature continues to attract priority after the task or reward contingency changes.
9. Test interactions among goal, physical salience and selection history; do not assume additive effects.
10. Record the context and persistence interval for each effect.
11. Do not treat a history-driven selection as irrational by default; it may be an efficient learned shortcut in a stable environment.
12. Mark the effect as maladaptive only when it systematically harms the current objective or violates a protected constraint.
13. Update the selection policy only after held-out testing and preserve the prior policy.

**Failure branches:** history is confused with current reward; physical salience is used as a proxy for learned priority; one task's history is transferred to a different context; all persistence is labelled bias.

**Recovery:** run a factorial test that independently varies goal, physical salience and learned history; narrow the policy scope; preserve both successful and failed transfer cases.

**Verification:** train attention toward a rewarded cue, reverse the contingency, change the task goal and test selection persistence, adaptation speed, false capture and missed relevant signals.

**Evidence boundary:** Theeuwes (2025) reviews top-down, bottom-up and selection-history influences; Anderson et al. (2025/2026) describe how selection history shapes strategic attention; Le Pelley (2026) reviews reward learning as a source of attentional prioritization. These reviews support separating mechanisms, not one universal weighting formula.

### 40.3. Algorithm 20 — Validate predictive extra-target context before filtering it

**Input:** target definition, candidate context cues, event history, current task and privacy/access constraints.  
**Output:** PredictiveContextCueRecord with validated scope, expiry and processing cost.

**Procedure:**
1. Define the target event and the prediction horizon.
2. Identify contextual signals that are not themselves target features but may predict target presence, location, timing or state.
3. Record each cue's provenance and whether it is legitimately available to the system.
4. Estimate the cue-target relationship on a training sample.
5. Evaluate incremental predictive value against a target-only baseline on held-out episodes.
6. Use shuffled, counterfactual or matched controls to test whether the cue is merely correlated through a data-collection artifact.
7. Measure whether using the cue improves detection, search time or error rate; report all three separately.
8. Estimate the computational, privacy and attention cost of retaining the cue.
9. Keep only cues with demonstrated incremental utility or a justified safety role.
10. Attach the cue to a bounded context and expiry condition.
11. Monitor distribution shift and revoke the cue when its predictive relationship no longer holds.
12. Do not equate "task-irrelevant" with "informationally useless".
13. Do not use the finding to justify indiscriminate background surveillance or collection.

**Failure branches:** cue works only in training; spurious correlation is treated as stable; predictive context is retained without authorization; processing costs exceed benefit.

**Recovery:** remove or restrict the cue, obtain a new held-out evaluation and re-check permissions.

**Verification:** compare target-only, target-plus-valid-cue, target-plus-shuffled-cue and target-plus-spurious-cue conditions across changed contexts.

**Evidence boundary:** Geng et al. (2026) review evidence that some extra-target information carries target-predictive signals that can reduce attentional uncertainty. The result supports testing auxiliary context, not collecting every available signal.

### 40.4. Algorithm 21 — Represent attention state on independent direction and goal-relevance axes

**Input:** current task, external input stream, internal retrieval/simulation events and state observations.  
**Output:** AttentionStateVector with separate direction and task-relevance coordinates.

**Procedure:**
1. Estimate direction independently: external, internal or mixed.
2. Estimate goal relation independently: on-task, off-task, transitional or unknown.
3. Do not infer off-task from internal attention; memory retrieval and planning can be on-task.
4. Do not infer on-task from external attention; an external distraction can be off-task.
5. Record the current task state and the evidence used to classify it.
6. Estimate the value of continued external sampling.
7. Estimate the value of internal retrieval, simulation or reflection.
8. Estimate opportunity cost and transition cost for each possible state change.
9. Permit transitional or ambiguous states when evidence is insufficient.
10. Use task outcomes to validate state classifications; do not treat a label as its own evidence.
11. Preserve the time series so transitions can be studied, not only isolated state labels.
12. Keep any neural or physiological interpretation separate from behavioral state annotation.

**Failure branches:** internal equals distraction; external equals task focus; transition states are forced into a binary label; theoretical neurochemical mapping is treated as established operational fact.

**Recovery:** restore the two-axis representation, allow UNKNOWN/TRANSITION and re-evaluate with independent task evidence.

**Verification:** test a matrix of external-on-task, external-off-task, internal-on-task, internal-off-task and transition cases; compare independent annotators and task outcomes.

**Evidence boundary:** Verschooren et al. (2026) propose a two-axis framework for external/internal and on-task/off-task states, with transitions shaped by goal value and opportunity cost. Their proposed neuromodulatory mappings remain a theoretical framework, not a required implementation.

### 40.5. Algorithm 22 — Separate informational demand, appraisal, regulation and outcome

**Input:** time series of information characteristics, task conditions, agent appraisal, regulatory actions and outcomes.  
**Output:** InformationalDemandProfile with four separately recorded stages.

**Procedure:**
1. Measure informational demand features: complexity, uncertainty, density, rate of change, ambiguity, urgency and emotional salience.
2. Record prior knowledge, controllability, available resources and task importance.
3. Record appraisal or interpretation of the demand separately from its objective features.
4. Record regulatory response: filtering, increased effort, task switching, help seeking, withdrawal, pacing or recovery.
5. Record outcomes separately: performance, errors, subjective report, physiological indicators and delayed effects.
6. Distinguish a transient high-demand episode from sustained demand requiring repeated regulation.
7. Check whether regulation preserves performance at increased effort or whether performance itself deteriorates.
8. Consider alternative explanations including sleep pressure, illness, interface design, motivation and environmental stressors where relevant and authorized.
9. Do not diagnose stress, fatigue or a clinical condition from information volume, one questionnaire or one physiological measure.
10. Test whether the proposed informational-stress construct adds predictive value beyond established measures of cognitive load, workload, fatigue and stress.
11. Evaluate recovery after demand reduction or a change in regulation strategy.
12. Preserve null results and evidence that the proposed construct adds no explanatory value.

**Failure branches:** demand is labelled stress without appraisal; all workload is called overload; disengagement is treated as recovery; a narrative synthesis is presented as a validated syndrome.

**Recovery:** separate the four stages, restore construct-specific measures and downgrade unsupported labels.

**Verification:** longitudinal design with baseline, demand manipulation, appraisal, regulation, performance, recovery and comparison against established workload/stress instruments.

**Evidence boundary:** the 2026 Frontiers in Network Physiology article is a narrative conceptual synthesis. It explicitly distinguishes informational demand from a possible stress-related regulatory response and calls for further operational testing. This algorithm preserves that uncertainty rather than treating informational stress as a settled diagnostic construct.

### 40.6. Algorithm 23 — Test attention control and working-memory capacity as related but distinct constructs

**Input:** task performance, working-memory task measures, attention-control measures, interference conditions and task structure.  
**Output:** AttentionControlWMCProfile with competing explanatory models.

**Procedure:**
1. Define the target cognitive ability and the tasks used to measure it.
2. Select working-memory measures and attention-control measures separately.
3. Record task impurity: each task may require perception, language, strategy, motivation and motor response in addition to the target construct.
4. Measure goal maintenance, interference management and inhibition under controlled conditions.
5. Measure storage/manipulation demands independently where possible.
6. Test whether attention-control measures explain variance in complex-task performance beyond working-memory measures.
7. Test the reverse possibility: whether working-memory measures explain unique variance beyond attention-control measures.
8. Compare alternative models on held-out tasks and populations.
9. Do not conclude that working memory is reducible to attention control from shared predictive variance.
10. Do not assume a single fixed working-memory capacity across all materials, strategies and task conditions.
11. Report the task domain and population for every inferred relationship.
12. Update the architecture only when independent evidence supports the proposed separation.

**Failure branches:** correlation is treated as identity; one test score is called general capacity; shared task demands inflate the relationship; findings from one population are universalized.

**Recovery:** use multiple tasks, model task impurity, compare competing models and restrict claims to tested populations.

**Verification:** compare storage-only, attention-control-only and combined models across perception, learning, problem solving, retrieval and multitasking tasks.

**Evidence boundary:** Lee and Engle (2026) review evidence that attention control may explain a substantial part of working-memory capacity's predictive power across several domains. The review does not establish that working memory is simply attention control or that storage/manipulation processes are absent.

### 40.7. Algorithm 24 — Detect effort conservation when reduced demand does not improve choice quality

**Input:** choice-set size, filtering/shortlist intervention, decision latency, search behavior and outcome quality.  
**Output:** ChoiceEffortAllocationRecord.

**Procedure:**
1. Define choice quality before the intervention: accuracy, utility relative to declared criteria, regret, constraint satisfaction or another justified outcome.
2. Record choice-set size and option quality distribution.
3. Record the cognitive-demand intervention, such as a shortlist, grouping or simplified interface.
4. Measure decision latency separately from choice quality.
5. Where possible, measure search breadth, gaze or interaction coverage.
6. Compare whether reduced demand leads to better selection, faster selection, narrower search or some combination.
7. Check whether users conserve effort when the intervention makes a decision easier.
8. Identify whether the shortlist removed relevant alternatives or disproportionately excluded minority options.
9. Preserve a route to inspect the full option set when consequential or requested.
10. Compare across option-set sizes and task domains.
11. Do not claim that faster choice proves reduced overload or improved decision quality.
12. Report any trade-off between speed, coverage, quality and effort.

**Failure branches:** latency used as a proxy for quality; shortlist hides an option that changes the decision; effort conservation is interpreted as laziness or failure; a task-specific result is generalized to all recommendation systems.

**Recovery:** restore outcome-based measures, expose the full option set and repeat the comparison with controlled option quality.

**Verification:** vary option-set size and demand reduction; measure decision latency, quality, search breadth, error and regret.

**Evidence boundary:** the 2026 study indexed as PMID 42835092 reports that reducing cognitive demand accelerated decisions but did not improve choice performance as option-set size increased; gaze and EEG measures were interpreted as effort conservation. This is a task-specific result, not a universal law of choice overload.

### 40.8. New invariants

57. Selection history is distinct from current goals, current reward and physical salience.
58. Selection-history influence is evaluated under changed contingencies and scoped to validated contexts.
59. Extra-target context may be predictive; it must be validated rather than automatically discarded or indiscriminately collected.
60. Attention direction and task relevance are independent state dimensions.
61. Internal processing is not automatically off-task; external processing is not automatically on-task.
62. Informational demand, appraisal, regulatory response and outcome are separately recorded.
63. Informational stress remains a testable conceptual construct, not a default diagnosis.
64. Attention control and working-memory capacity are related hypotheses, not interchangeable labels.
65. Reduced decision latency does not establish improved choice quality.
66. Shortlists and filters preserve a route to inspect excluded alternatives when required.

### 40.9. New experimental programmes

#### EXP-109-15 — Selection-history dissociation
Factorially vary goal relevance, physical salience and prior reward; reverse reward contingencies and test persistence, adaptation and cross-context transfer.

#### EXP-109-16 — Extra-target predictive context
Compare target-only, validated auxiliary cue, shuffled cue and spurious cue conditions on held-out and shifted environments. Measure accuracy, latency, attention cost and privacy exposure.

#### EXP-109-17 — Two-axis attention-state transitions
Annotate external/internal and on-task/off-task independently. Test inter-rater reliability, transition prediction and task-outcome validity.

#### EXP-109-18 — Informational demand and regulation
Measure demand, appraisal, regulatory response and outcome longitudinally. Test whether the proposed informational-stress construct adds explanatory value beyond existing workload and stress measures.

#### EXP-109-19 — Attention control versus working-memory models
Compare separate and combined models across several cognitive task families. Include task impurity and independent validation.

#### EXP-109-20 — Effort conservation in choice
Manipulate option-set size and shortlist support; compare latency, search coverage, choice quality and regret.

### 40.10. Additional scientific sources

1. Theeuwes, J. (2025). **Attentional Capture and Control.** *Annual Review of Psychology*, 76, 251–273. DOI: https://doi.org/10.1146/annurev-psych-011624-025340. Review of top-down, bottom-up and selection-history influences.
2. Anderson, B. A. et al. (2025; volume 2026). **The Attention Habit II: How selection history shapes the strategic control of attention.** *Psychonomic Bulletin & Review*, 33, article 10. DOI: https://doi.org/10.3758/s13423-025-02790-7. Review of how prior selection shapes subsequent attentional priority.
3. Le Pelley, M. E. (2026). **Prediction and Prioritisation: How Reward Learning Shapes Attentional Capture.** *Quarterly Journal of Experimental Psychology*. DOI: https://doi.org/10.1177/17470218261449808. Review of reward learning and attentional exploitation/exploration.
4. Geng, J. J., Shomstein, S., Wan, Q. & McEvoy, K. E. (2026). **Task-Irrelevant Information Reduces Attentional Uncertainty.** *Annual Review of Vision Science*, 12, 515–539. DOI: https://doi.org/10.1146/annurev-vision-102122-112153. Review of predictive extra-target information in attentional selection.
5. Verschooren, S. et al. (2026). **Transition dynamics of external and internal attention across on-task and off-task states.** *Nature Reviews Psychology*, 5, 493–509. DOI: https://doi.org/10.1038/s44159-026-00578-7. Perspective on attentional-state transitions and opportunity cost.
6. Lee, Y. & Engle, R. (2026). **Beyond Working Memory Capacity: Attention Control as the Underlying Mechanism of Cognitive Abilities.** *Journal of Intelligence*, 14(2), 22. DOI: https://doi.org/10.3390/jintelligence14020022. Review of attention control across cognition domains.
7. Aydin, E. & Gorgulu, R. (2026). **Informational stress in cognitive systems: a review and conceptual synthesis.** *Frontiers in Network Physiology*. DOI: https://doi.org/10.3389/fnetp.2026.1913737. Narrative conceptual synthesis; distinguish from established diagnostic construct.
8. **Reducing cognitive demand fails to mitigate choice overload: Multimodal neural and gaze evidence for effort conservation.** (2026). PubMed PMID: 42835092. https://pubmed.ncbi.nlm.nih.gov/42835092/. Empirical study; interpret within its task and sample.
9. Zhang, M. (2026). **An information-theoretic account of cognitive effort.** Published online 10 May 2026. DOI: https://doi.org/10.1080/09515089.2026.2671371. Philosophical/theoretical account using active inference and information cost; not a settled empirical consensus.
10. **Why is cognitive effort experienced as costly?** (2025). *Trends in Cognitive Sciences*. DOI: https://doi.org/10.1016/j.tics.2025.10.012. Review of competing explanations of cognitive effort cost.

### 40.11. Version and maturity status

- AL-AR04-109 v1.0: original 18 algorithms and sections 1–39 retained unchanged.
- AL-AR04-109 v1.1: Algorithms 19–24 and EXP-109-15–20 added as a research extension.
- The extension is specification-level. No software implementation, independent manual execution, benchmark result or operational deployment is claimed.
- Existing completion criteria remain in force; the new algorithms require their own tests before any maturity upgrade.
