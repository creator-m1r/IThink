# AL-AR04-111 — Unified Attention Allocation, Task Arbitration, Working-Memory Scheduling & Cognitive Resource Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.0  
**Статус (Status):** Research-to-engineering specification. Empirical observations, theoretical interpretations, engineering hypotheses, and implementation decisions are explicitly separated.  
**Cognitive ownership:** One IThink cognitive identity, one global goal hierarchy, one versioned Working State, one logical Long-Term Memory, one world model, and one executive-control authority. Internal functions and concurrent executions are not independent minds.  
**Predecessors:** AL-AR04-097 (evidence integration and belief revision), AL-AR04-098 (concept formation and abstraction), AL-AR04-099 (analogical mapping and structural transfer), AL-AR04-100 (causal explanation and counterfactual modeling), AL-AR04-101 (causal planning and action selection), AL-AR04-102 (social cognition and joint coordination), AL-AR04-103 (communication and shared meaning), AL-AR04-104 (teaching and knowledge transmission), AL-AR04-105 (metacognition and confidence calibration).  
**Normative architecture:** [Unified Mind Architecture Constitution](00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md).  
**Mandatory project rule:** [AGENTS.md — ITHINK_NO_SIMPLIFICATION = TRUE](../../AGENTS.md).  
**Next:** AL-AR04-113 — proposed: Unified Cognitive State Representation, Situation Awareness, State Estimation & World-Model Synchronization Governance. (AL-AR04-112 is declared by AL-AR04-110; AL-AR04-111 was assigned to this document during the 2026-12-10 collision resolution, so 113 is the next free number.)

**Status update (2026-12-12):** AL-AR04-113 is now written — [Unified Cognitive State Representation, Situation Awareness, State Estimation and World-Model Synchronization Governance](00AR-04_AL-AR04-113_UNIFIED_COGNITIVE_STATE_REPRESENTATION_SITUATION_AWARENESS_WORLD_MODEL_SYNCHRONIZATION_GOVERNANCE.md). It declares AL-AR04-115 as the next document; AL-AR04-114 remains reserved by AL-AR04-112.
**Renumbering note (2026-12-10):** this document was received as AL-AR04-106 and collided with AL-AR04-106 (open-ended inquiry). The owner decided to keep 106 for inquiry and assign 111 here. Only identifiers were rewritten (`AL-AR04-106`→`AL-AR04-111`, `AL106-Axx`→`AL111-Axx`) plus this note and the Next pointer; no procedure, step, invariant, test or evidence level was removed or reworded.

---

## 1. Purpose and research boundary

This specification defines attention allocation, task arbitration, working-memory scheduling, and cognitive-resource governance as observable and testable families of operations. Its purpose is to extract functional algorithms from human and animal behavior, neuropsychology, developmental studies, electrophysiology, neuroimaging, causal interventions, comparative cognition, and computational models, then express them independently of the biological execution substrate.

The target is not a digital copy of a brain region, neurotransmitter, cell type, or anatomical network. A biological circuit is evidence about possible mechanisms and constraints; it is not automatically a software architecture. A computational implementation may use queues, event streams, priority structures, caches, activation records, schedulers, recurrent state, memory stores, interrupt handlers, or other mechanisms, but the mapping must be justified by behavioral conformance and task performance rather than anatomical naming.

The document does not claim that attention is a single substance, that working memory is a fixed number of slots, that multitasking is universally impossible, or that a software system implementing these procedures has awareness or subjective experience. The specification distinguishes an operation that can be measured from a theoretical interpretation of its mechanism.

### 1.1. Central functional cycle

`environment/internal state → candidate signals and task demands → relevance and urgency estimation → priority arbitration → selection/gating → temporary active representation → controlled processing → outcome monitoring → retention, update, suppression, switch, or resumption`

The cycle is recurrent, interruptible, and context-dependent. An external event may trigger reallocation; an internal goal may sustain selection despite distraction; a prediction error may request a switch; a memory retrieval may redirect attention inward; a resource constraint may delay a task without deleting it. A selected item is not necessarily stored in working memory, and a working-memory item is not necessarily the current attentional focus.

### 1.2. Required distinctions

The implementation and its tests MUST preserve these distinctions:

1. **Attention vs awareness:** measurable selection and control do not by themselves establish conscious experience.
2. **Salience vs relevance:** a physically intense or novel signal may be irrelevant to the active goal; a weak signal may be highly relevant.
3. **Priority vs value:** priority is a temporary control decision under current goals, deadlines, risks, and resource constraints; value is an evaluation dimension and cannot replace the complete priority contract.
4. **External vs internal attention:** selection may target sensory input, retrieved memory, imagery, concepts, plans, errors, or bodily state.
5. **Selection vs encoding:** attending to a candidate does not guarantee durable working-memory admission.
6. **Working memory vs long-term memory:** temporary task-relevant availability differs from durable storage and later retrieval.
7. **Maintenance vs updating:** keeping a representation active differs from replacing, modifying, or binding it to new information.
8. **Capacity limit vs policy limit:** observed performance limits can arise from interference, control, encoding, representation, task structure, or measurement; do not assume one universal storage number.
9. **Divided attention vs rapid alternation:** apparently simultaneous performance may consist of interleaved operations; dual-task costs must be measured.
10. **Task switching vs task resumption:** selecting a new task and restoring a suspended task are different procedures.
11. **Interference vs forgetting:** a representation may remain available but become inaccessible or be confused with competing content.
12. **Inhibition vs deletion:** suppressing a distractor or response must not silently erase the underlying record.
13. **Arousal vs attention:** readiness/activation changes performance conditions but does not identify which information is selected.
14. **Fatigue vs low motivation:** both may reduce performance, but their causal signatures and remedies differ.
15. **Cognitive capacity vs compute budget:** biological task performance and processor time/memory are not equivalent quantities.
16. **Control signal vs content representation:** a request to update a representation is not the representation itself.
17. **Confidence vs priority:** metacognitive confidence may affect review or deferral but does not by itself determine task importance.
18. **Parallel execution vs independent cognition:** multiple workers or devices may execute components of one task under one shared identity and state.

### 1.3. Evidence labels

Every scientific or engineering claim in this document is classified as one of:

- **E — Empirical observation:** a measured behavioral, physiological, clinical, developmental, or intervention result, bounded by the specific task and sample.
- **I — Interpretation:** an explanatory account proposed by authors or synthesized across studies.
- **H — Engineering hypothesis:** a candidate implementation rule that must be tested in the target system.
- **D — Design requirement:** a normative property adopted for IThink, not a claim about biological universality.
- **U — Unresolved:** an open question, disputed interpretation, or insufficiently measured phenomenon.

A citation supports only the claim actually investigated by its source. A correlational imaging result is not described as causal proof. A causal intervention is interpreted within its stimulation, lesion, pharmacological, or task constraints. Animal evidence is not generalized to humans without an explicit comparative argument. A null result is retained as a result, not converted into positive evidence.

---

## 2. Functional decomposition

Attention and working memory are treated as interacting but distinguishable operations. The architecture separates at least the following functional families.

### 2.1. Candidate generation and orienting

Candidate generation identifies potentially processable signals from sensory channels and internal state. Orienting changes the selection state toward a location, object, modality, feature, event, memory, or task. Exogenous capture and endogenous goal-directed orienting are recorded separately. A capture event may be fast and involuntary; maintaining selection after capture may require a distinct control operation.

### 2.2. Alerting, vigilance, and sustained engagement

Alerting changes readiness to process. Sustained attention maintains task-relevant monitoring over time, including periods with rare targets. Vigilance performance can decline over time, but the decline must be measured rather than assumed. Time-on-task effects may interact with sleep, circadian phase, motivation, reward schedule, sensory quality, task predictability, and individual differences.

### 2.3. Priority computation and competitive selection

Multiple candidates compete for limited processing opportunities. A priority estimate may combine goal relevance, expected information gain, urgency, predicted consequence, uncertainty, novelty, sensory salience, social relevance, safety, deadlines, and switching costs. These inputs are not interchangeable, and no fixed weighted sum is assumed to be biologically universal. The policy must expose its factors and allow hard constraints to override a scalar score.

### 2.4. Goal maintenance and task-set control

A task set contains the currently applicable rule, target definition, response mapping, constraints, and completion conditions. Goal shielding protects the task from irrelevant capture, but excessive shielding can prevent necessary adaptation. Task focus and readiness to switch may have partly separable control demands; the architecture therefore represents both current stability and switch readiness rather than one undifferentiated control strength.

### 2.5. Working-memory operations

Working memory provides temporary, task-relevant availability for information that is being maintained, transformed, compared, updated, or used to guide behavior. The implementation separates:
- admission and encoding;
- active maintenance;
- refresh or rehearsal;
- binding of items to roles, context, and order;
- updating and replacement;
- gating and protection from interference;
- retrieval and reactivation;
- prioritization and removal from the active set;
- temporary suspension and later restoration.

No fixed slot count is imposed. Capacity is modeled as a profile that varies with representation type, task, interference, control policy, individual or substrate, and measurement method.

### 2.6. Task arbitration and switching

Task arbitration chooses which pending operation should receive control next. Switching includes detecting the need to change, preparing the new task set, resolving residual activation from the old set, validating the new context, and measuring switch cost. Resumption includes reconstructing the suspended task's state, checking whether its assumptions remain valid, and restoring only the information needed to continue safely.

### 2.7. Resource allocation

Resources may include time, working-memory availability, processor cycles, energy, bandwidth, sensory sampling, human effort, and actuator availability. These resource types are not collapsed into a single universal unit. A scheduler records each resource in its own dimension and declares conversion assumptions when it uses a common budget.

---

## 3. Evidence-to-algorithm translation rules

1. Start with the operational task: what stimulus, rule, goal, response, and observable measure define the experiment?
2. Record the species, age, training history, sensory ecology, apparatus, reward schedule, sample size, exclusions, and control conditions where reported.
3. Identify the measured behavior before interpreting the neural mechanism.
4. Separate within-task evidence from generalization across tasks, species, and contexts.
5. For neuroimaging, distinguish activation, connectivity, decoding, and causal perturbation.
6. For electrophysiology, distinguish local activity, population coding, oscillatory coordination, and inferred information flow.
7. For lesions or stimulation, record anatomical spread, timing, compensation, and off-target effects.
8. For pharmacology, record receptor specificity, dose, timing, state dependence, and systemic effects.
9. For computational models, identify which observations are explained, which predictions are novel, and which alternatives remain possible.
10. Convert a candidate mechanism into an algorithm only after stating its inputs, intermediate states, transitions, outputs, failure branches, and measurable predictions.
11. Mark implementation choices as H until they pass target-system tests.
12. Preserve disagreement between frameworks. Do not force a single theory where evidence supports multiple explanations.
13. A cross-species functional analogy requires comparable task demands and behavioral signatures; anatomical resemblance is insufficient.
14. Report non-replication, null findings, and boundary conditions.
15. Do not treat a behavioral score as a direct readout of one brain region or one cognitive faculty.

---

## 4. Research foundations and cross-level evidence

### 4.1. Attention networks and multidimensional control

Posner and Petersen's foundational attention-system account framed attention as a set of interacting networks and linked behavioral constructs with anatomical investigation. Their later review revisited alerting, orienting, and executive attention and discussed changes in the framework as behavioral, imaging, developmental, and other evidence accumulated. This supports a decomposed architecture, not a claim that the three labels exhaust all attentional functions or correspond to isolated modules. (E/I; human research synthesis; [Posner & Petersen, 1990](https://doi.org/10.1146/annurev.ne.13.030190.000325); [Petersen & Posner, 2012](https://doi.org/10.1146/annurev-neuro-062111-150525)). [Sources: turn667509search2, turn667509search5, turn667509search8]

Knudsen's review identifies working memory, top-down sensitivity control, competitive selection, and automatic bottom-up filtering as distinct components that interact in voluntary attention. This is a useful functional decomposition for algorithm design, but it is a framework proposed in a review and should not be mistaken for a universally settled list of indivisible biological modules. (I, supported by multiple animal and neural studies; [Knudsen, 2007](https://doi.org/10.1146/annurev.neuro.30.051606.094256)). [Sources: turn667509search0, turn667509search4]

Comparative work on selective attention describes forebrain control systems, particularly elaborated in primates, and midbrain spatial-attention circuitry, particularly elaborated in birds. The finding is important because similar selection problems can be solved through different anatomical arrangements. The engineering inference is that functional behavior may be portable even when biological implementation differs. It is not evidence that bird and mammal attention systems are identical. (E/I; comparative vertebrate synthesis; [Knudsen, 2018](https://doi.org/10.1016/j.tins.2018.06.006)). [Source: turn667509search14]

### 4.2. Cognitive stability and flexibility

Badre's 2025 review describes cognitive control in humans and other primates as selecting behavior according to context and monitoring ongoing behavior for adjustment. This provides a control-systems perspective connecting task representations, flexibility, and performance monitoring. The architecture therefore represents a current task set, contextual evidence, control decisions, and outcome monitoring as explicit state. (I, human/primate review; [Badre, 2025](https://doi.org/10.1146/annurev-psych-022024-103901)). [Sources: turn618349search0, turn618349search8]

Egner's review distinguishes mechanisms supporting task focus and switch readiness and discusses incremental adjustment based on recent task demands and episodic reinstatement when context matches prior experience. This motivates separate stability and switch-readiness variables in the engineering model. It does not establish that one exact pair of variables is sufficient for every task or species. (I; [Egner, 2023](https://doi.org/10.1038/s44159-023-00234-4)). [Source: turn618349search6]

Monsell's task-switching review describes switch costs: responses after a task switch are often slower and more error-prone, and preparation reduces but does not eliminate the cost. Carry-over of task-set activation/inhibition and reconfiguration time are among the explanatory factors. A scheduler should therefore account for transition overhead and residual state, not merely reorder a queue. (E/I; human experimental synthesis; [Monsell, 2003](https://doi.org/10.1016/S1364-6613(03)00028-7)). [Sources: turn667509search3, turn667509search6]

### 4.3. Working memory, gating, and attention are not one operation

Frank, Loughry, and O'Reilly's computational model of frontal cortex–basal ganglia interaction proposes robust active maintenance alongside selective dynamic gating for task-relevant updates. It is a computational account of a specific circuit and task family, not a universal proof that every working-memory update uses the same mechanism. It nevertheless motivates an explicit distinction between maintenance and admission/update control. (I/H; computational neural model; [Frank et al., 2001](https://doi.org/10.3758/CABN.1.2.137)). [Source: turn667509search10]

A 2026 study reports converging evidence that attention selection and working-memory encoding can be dissociated under its experimental conditions, challenging the assumption that attending to information automatically means encoding it into working memory. This directly supports separate selection and admission states in the engineering representation. The result should be treated as evidence from the studied paradigms, not as proof that attention and memory never interact. (E; human multimodal and stimulation study; [Nature Communications, 2026](https://doi.org/10.1038/s41467-025-66553-7)). [Source: turn618349search7]

A 2026 review argues that some effects attributed to working-memory capacity may reflect attention control, including goal maintenance, interference management, and inhibition, and recommends methods that separate storage, control, and representational processes. This is a reason to measure components independently rather than treating one span score as a complete capacity measure. (I; review; [Lee & Engle, 2026](https://doi.org/10.3390/jintelligence14020022)). [Sources: turn618349search1, turn618349search5, turn618349search13]

### 4.4. External and internal attention

Nobre and Gresch's 2025 review emphasizes that everyday cognition shifts between external sensory streams and internal representations, and that the mechanisms of between-domain shifts remain an active research question. The architecture therefore represents the attentional domain explicitly and does not assume that internal attention is merely sensory attention directed inward. (I/U; review/perspective; [Nobre & Gresch, 2025](https://doi.org/10.1016/j.neuron.2025.06.013)). [Source: turn618349search4]

### 4.5. Neuromodulation, alertness, and adaptive control

The locus-coeruleus–noradrenaline literature links arousal and attention to adaptive behavior, but the system has multiple temporal, projection-specific, receptor-specific, and context-dependent effects. A 2025 review focuses on LC–NE contributions from cellular to sensory-motor levels; a 2026 review discusses distinct prefrontal projection and context effects in rodents and humans. These findings motivate representing arousal/readiness as a contextual state estimate with uncertainty, not as a single attention score or a direct command to switch tasks. (I; review synthesis; [Torres et al., 2025](https://doi.org/10.1016/j.neubiorev.2025.106233); 2026 LC–NE/PFC review). [Sources: turn618349search9, turn618349search2]

### 4.6. Inhibitory control over thought

Anderson and colleagues' 2025 review discusses memory-retrieval stopping and the relationship between prefrontal control and hippocampal processes. It cautions that stopping a motor response is not a complete proxy for controlling thought retrieval. The engineering implication is to distinguish stopping an action, suppressing a candidate, interrupting a retrieval, and deleting a stored representation. (I; review; [Anderson et al., 2025](https://doi.org/10.1038/s41583-025-00929-y)). [Source: turn618349search16]

### 4.7. Cross-species evidence

Research on nonhuman animals uses visual search, response competition, orienting, vigilance, and related paradigms to examine attention-like functions. The Oxford Handbook chapter by Washburn and Taglialatela describes evidence for focusing/selectivity, scanning/orienting, and sustaining/alerting in nonhuman animals, while noting differences in the amount and type of evidence available for these components. Cross-species inference must account for sensory ecology, training, motivation, task comprehension, motor demands, and alternative associative explanations. (E/I; comparative review; [Washburn & Taglialatela, 2012](https://doi.org/10.1093/oxfordhb/9780195392661.013.0007)). [Source: turn667509search12]

---

## 5. Unified state model

The architecture uses one authoritative Cognitive Identity and one versioned Working State. Temporary buffers, caches, queues, and per-process memory are allowed as implementation details, but their contents must be bound to the authoritative task and state versions. A worker cannot silently create a competing global task queue or private long-term memory.

### 5.1. Global control state

`CognitiveControlState = {identity, global_goal_tree_version, active_task_id, task_set_version, working_state_version, attention_epoch, resource_snapshot_id, policy_version, last_commit_id}`

Every attention decision references this state. Stale results are either reconciled under an explicit compatibility rule or rejected. A task may be locally suspended while the system continues other work; suspension does not mean deletion or loss of ownership.

### 5.2. Attention candidate

A candidate may be an external stimulus, event, memory, thought, prediction error, bodily signal, instruction, task, or social cue. Its record includes source, modality/domain, time, duration, confidence, salience evidence, goal links, predicted consequence, uncertainty, urgency, and whether it is novel or repeated. Candidate identity is stable across re-evaluation where possible.

### 5.3. Priority vector, not opaque scalar

The system records a vector such as:

`P = {goal_relevance, safety_criticality, urgency, deadline_pressure, information_gain, uncertainty_reduction, consequence_magnitude, novelty, sensory_salience, social_relevance, switching_cost, resource_cost, confidence, provenance_quality}`

The policy may compute a rank or score, but:
- hard safety and authority constraints are evaluated separately;
- the score's scale and calibration are versioned;
- weights and nonlinear interactions are inspectable;
- missing factors remain unknown rather than silently becoming zero;
- incomparable candidates may remain partially ordered;
- a tie or low-confidence ranking may trigger additional sampling or human review;
- high salience cannot automatically override a higher-level goal or safety policy.

### 5.4. Working-memory representation

Each item carries content or a content reference, proposition/representation type, source and provenance, task binding, role, temporal order, confidence, activation/availability state, update policy, interference relations, expiry/review condition, and links to long-term memory. A pointer to a large record is permitted; the system must preserve the referenced version and detect mutation.

### 5.5. Task state machine

`PROPOSED → ELIGIBILITY_CHECK → READY → SELECTED → PREPARING → ACTIVE → {COMPLETED, SUSPENDED, BLOCKED, FAILED, CANCELLED}`

A suspended task may become READY again only after a resumption check. BLOCKED means a required condition is absent; FAILED means an execution attempt did not meet its contract; CANCELLED requires an explicit reason and authority. A task is never silently discarded because it lost priority.

### 5.6. Attention domain

Allowed values include `EXTERNAL_SENSORY`, `INTERNAL_MEMORY`, `INTERNAL_THOUGHT`, `PLAN_OR_SIMULATION`, `BODY_STATE`, `SOCIAL_SIGNAL`, and `MIXED_OR_TRANSITION`. These are engineering labels, not claims about discrete anatomical channels.

---

## 6. Algorithm AL111-A01 — Candidate generation and event qualification

**Purpose:** Convert incoming events and internally generated requests into traceable attention candidates without equating every input with a task.

**Inputs:** sensory events, event stream, internal prediction errors, active goals, task queue, memory retrieval requests, resource state, event-source metadata.  
**Outputs:** qualified candidate records, rejected-event records, uncertainty flags, candidate lineage.

1. Receive an event with immutable event ID, source ID, timestamp, clock quality, modality/domain, raw payload reference, and integrity status.
2. Check whether the event is a duplicate, replay, delayed packet, corrupted payload, or repeated observation of an existing candidate.
3. Preserve the raw event even if it is not promoted to a candidate.
4. Determine whether the event is externally observed, internally generated, retrieved, predicted, or inferred.
5. If the event is internally generated, record the generating process and its input state version.
6. Extract candidate features only with methods whose versions and known limitations are recorded.
7. Identify candidate referents and links to active tasks without assuming that a semantic match proves relevance.
8. Estimate whether the event requires immediate handling, can be sampled later, or is informational only.
9. If the event may indicate a safety-critical condition, route it through the safety gate independently of ordinary priority ranking.
10. If the signal is ambiguous, create multiple candidate interpretations or preserve it as unresolved.
11. Merge duplicate candidate representations only when identity criteria are satisfied; retain all source event IDs.
12. Emit a candidate with confidence, evidence, and unresolved fields.
13. Record rejected or deferred candidates with a reason and re-evaluation trigger.
14. Verify that no event was silently lost between ingestion and candidate registration.

**Failure branches:** corrupted source; missing timestamp; duplicate ambiguity; feature extractor failure; clock disagreement; unknown modality; candidate explosion. The system may quarantine, sample, defer, or request review, but must not fabricate a confident interpretation.

---

## 7. Algorithm AL111-A02 — Goal-conditioned relevance estimation

**Purpose:** Estimate how a candidate relates to the current goal hierarchy without confusing semantic association with operational relevance.

1. Snapshot the authoritative goal tree and its version.
2. Identify direct goal references, prerequisite relations, constraints, and possible conflicts.
3. Determine whether the candidate changes a precondition, resource, deadline, risk, or expected outcome of an active plan.
4. Distinguish direct relevance, indirect relevance, incidental association, and unknown relation.
5. Estimate the consequence of ignoring the candidate for each affected goal.
6. Check whether a lower-level task conflicts with a higher-level constraint.
7. Identify whether the candidate could invalidate a previously accepted assumption.
8. Record evidence supporting each relevance link.
9. Do not infer relevance merely from keyword overlap, recency, emotional intensity, or repeated exposure.
10. Return a relevance vector with confidence and provenance.
11. If the candidate conflicts with a high-priority goal but the causal relation is uncertain, request targeted verification rather than automatically switching.
12. Recompute when the goal tree changes; never reuse an old relevance result without a version check.

---

## 8. Algorithm AL111-A03 — Exogenous capture detection and endogenous orienting

**Purpose:** Distinguish externally triggered attentional shifts from goal-directed selection.

1. Record the current attentional target, domain, and stability interval.
2. Detect a candidate whose onset, intensity, motion, novelty, or learned significance may capture processing.
3. Estimate whether selection changed before a deliberate goal-based command was issued.
4. Mark a possible exogenous capture event; do not assume the candidate is important.
5. Independently evaluate whether the active goal requests orienting toward the same candidate.
6. If both pathways converge, record both contributions.
7. If capture conflicts with a safety-critical or high-level task, apply the relevant interruption policy.
8. If no meaningful threat or goal relevance is established, permit a bounded sample or suppress repeated capture.
9. Measure capture latency, dwell time, disengagement cost, and downstream effect where available.
10. Preserve uncertainty when the system cannot infer whether selection was involuntary or deliberate.
11. Update capture susceptibility only from repeated, task-specific evidence.
12. Do not use a single capture event to infer a stable personality or capability trait.

---

## 9. Algorithm AL111-A04 — Priority arbitration under competing demands

**Purpose:** Select a next operation using explicit constraints and inspectable priorities.

1. Snapshot ready tasks and qualified attention candidates.
2. Remove only candidates that fail eligibility, authority, integrity, or safety checks; retain their rejection records.
3. Evaluate hard constraints before scoring: prohibited action, safety stop, legal/consent boundary, resource impossibility, and deadline impossibility.
4. For each eligible candidate, calculate or estimate the priority vector.
5. Estimate switching cost from current task state, preparation needs, residual interference, and resumption burden.
6. Estimate opportunity cost: what is delayed or lost if this candidate is selected?
7. Distinguish urgency from importance and importance from expected value.
8. Include information-seeking candidates when uncertainty could materially change the decision.
9. Compare candidates using a documented policy; preserve partial ordering when values are incomparable.
10. Apply starvation protection for valid low-priority tasks with deadlines or fairness constraints.
11. If a candidate's rank depends on missing data, request the smallest discriminating observation or mark the decision provisional.
12. If priorities are close relative to measurement uncertainty, avoid false precision; use tie-breaking rules or defer.
13. Select one primary operation unless the resource model supports safe concurrency.
14. Record alternatives, rejected options, reason codes, score components, and policy version.
15. Re-evaluate after a meaningful change in goals, environment, resource state, or risk.

**Important:** a weighted score is an engineering policy, not a claim that the brain computes this exact equation. Any scalar score must remain decomposable and auditable.

---

## 10. Algorithm AL111-A05 — Safety-critical interruption arbitration

1. Receive an interruption request and identify its source.
2. Validate source integrity and authority; an untrusted message cannot declare itself an emergency.
3. Evaluate independently defined safety triggers.
4. If a verified stop condition is present, invoke the authorized safe-stop procedure immediately.
5. If evidence is incomplete but potential harm is high and delay is dangerous, enter a bounded precautionary state.
6. If the interruption is not safety-critical, evaluate relevance, urgency, and switching cost under A04.
7. Protect irreversible actions from interruption at unsafe intermediate points; complete a safe boundary or stop at a verified safe state.
8. Save the active task's last consistent state before switching.
9. Record whether the task can resume, must restart, or requires human review.
10. Do not let an ordinary high-salience notification bypass a safety gate.
11. Log the evidence, decision latency, action taken, and residual uncertainty.
12. Verify that the interrupted task did not continue in an uncontrolled background process.

---

## 11. Algorithm AL111-A06 — Sustained attention and vigilance scheduling

1. Define the monitored signal, target class, event rate, response requirement, and acceptable miss/false-alarm rates.
2. Record task duration, elapsed time, sampling intervals, and environmental conditions.
3. Establish a baseline using the same task and measurement procedure.
4. Monitor detection accuracy, omissions, false alarms, response latency, latency variability, and recovery after a target.
5. Separate target-detection failure from sensor failure, communication delay, motor delay, and decision uncertainty.
6. Estimate time-on-task change without presuming a universal vigilance decrement curve.
7. If performance deteriorates, test competing explanations: sleep/circadian state, fatigue, monotony, low signal quality, reward changes, workload, stress, and task strategy.
8. Adjust sampling rate, breaks, task variation, redundancy, or handoff only under a policy whose effects can be measured.
9. Avoid increasing alert intensity indefinitely; excessive alerting may add distraction or instability.
10. Reassess after intervention and compare against a matched baseline.
11. Record the duration and conditions under which performance remains within specification.
12. If performance falls below a safety threshold, stop or transfer the task through an authorized procedure.

---

## 12. Algorithm AL111-A07 — Selective filtering and distractor control

1. Identify the target features and the distractor classes from the current task contract.
2. Estimate target–distractor similarity and likely interference.
3. Apply top-down sensitivity settings to task-relevant features where the substrate supports them.
4. Maintain a separate record of salient but irrelevant candidates.
5. Distinguish suppression of processing from deletion of source data.
6. Detect when a previously irrelevant feature becomes relevant under a changed context.
7. Prevent over-filtering of rare, weak, or unexpected safety signals.
8. Measure target detection, distractor intrusion, false suppression, and recovery time.
9. If a distractor repeatedly captures attention, test whether it signals an unmodeled goal conflict or learned relevance.
10. Update filter policy only after checking for costs to other task classes.
11. Preserve the ability to interrupt filtering when a verified emergency appears.
12. Record the policy and evidence responsible for each filter change.

---

## 13. Algorithm AL111-A08 — Working-memory admission and encoding

1. Receive a selected candidate and its source/provenance record.
2. Check whether the active task requires temporary retention, transformation, comparison, or later use.
3. Determine whether the candidate is already represented in working memory under an equivalent identity.
4. If equivalent, update the existing record without duplicating content; preserve the new observation as additional evidence.
5. If novel, construct a typed representation with task binding, role, order, temporal context, and source.
6. Estimate the expected utility of retaining it versus retrieving it later from long-term memory.
7. Check interference risk and available representational resources.
8. Apply the admission policy; selection alone does not force admission.
9. If not admitted, retain a retrievable pointer or a reasoned rejection record when needed.
10. Verify that encoded content preserves uncertainty and source attribution.
11. Test whether the item can be retrieved or used in the task after admission.
12. Record admission success separately from attention-selection success.

---

## 14. Algorithm AL111-A09 — Active maintenance and refresh

1. Identify items required by the active task's next operations.
2. Determine which items need active availability and which can be retrieved on demand.
3. Maintain only the content needed for current operations; avoid treating all recent inputs as equally active.
4. Refresh, rehearse, recompute, or re-fetch an item according to its representation type and substrate.
5. Preserve temporal order, binding, and source identity during refresh.
6. Detect drift or mutation in externally referenced data.
7. Measure whether maintenance consumes resources needed for more important operations.
8. If an item is no longer needed, move it to an inactive but recoverable state unless deletion is explicitly authorized.
9. If maintenance fails, attempt controlled retrieval or reconstruction from provenance.
10. Mark reconstructed content as reconstructed, not as uninterrupted retention.
11. Record refresh frequency, retrieval latency, and error rate.
12. Do not infer that repeated refresh guarantees correct understanding.

---

## 15. Algorithm AL111-A10 — Working-memory update and selective gating

1. Receive a candidate update with task ID, state version, evidence, and proposed target representation.
2. Verify that the target item still exists and that the update refers to the current version.
3. Determine whether the operation is append, replace, refine, bind, invalidate, or remove-from-active-set.
4. Evaluate whether the new evidence satisfies the update condition.
5. Check whether the update would destroy information needed by another active operation.
6. If the update is uncertain, preserve both versions and mark the conflict.
7. Apply a gate decision that records why the update is admitted or rejected.
8. Commit atomically against the expected version.
9. If a concurrent update changed the item, reconcile or reject; do not silently overwrite.
10. Validate the post-update representation against the task's invariants.
11. Preserve the prior version and rollback path.
12. Record gate latency, update accuracy, and downstream consequences.

---

## 16. Algorithm AL111-A11 — Interference detection and resolution

1. Detect competing items, task sets, cues, or memories that may activate incompatible responses.
2. Identify whether the conflict is representational, semantic, temporal, goal-related, response-related, or resource-related.
3. Preserve both candidates while determining the conflict type.
4. Check whether the conflict results from ambiguous binding, shared features, stale context, or genuinely inconsistent evidence.
5. Use task context and provenance to disambiguate only when supported.
6. If unresolved, mark the representation as ambiguous and avoid false certainty.
7. Apply selective inhibition to an inappropriate response only when the policy supports it.
8. Keep suppressed alternatives available for later review where appropriate.
9. Measure intrusion rate, error type, recovery latency, and false suppression.
10. Test whether additional context or a different representation reduces interference.
11. Update long-term memory only after distinguishing a transient conflict from a durable knowledge contradiction.
12. Preserve a trace of all candidate interpretations and the basis for resolution.

---

## 17. Algorithm AL111-A12 — Task-set installation and goal shielding

1. Load the task contract and verify its version, authority, goal links, and completion criteria.
2. Extract the active rule, target definition, response mapping, allowed tools, constraints, and stop conditions.
3. Confirm that required representations are available or can be retrieved.
4. Install the task set as the current control context.
5. Establish a shielding policy that protects task-relevant processing from ordinary distractors.
6. Define exceptions that permit verified emergencies, high-impact context changes, and authorized user interruption.
7. Record the degree of switch readiness separately from the strength of current task focus.
8. Monitor context changes that invalidate the task set.
9. If the task contract changes, create a new version and run compatibility checks.
10. Do not let a local task silently rewrite global goals or system policy.
11. Confirm installation by testing a task-specific discriminating response or internal consistency check.
12. Record task-set activation and failure-to-install separately.

---

## 18. Algorithm AL111-A13 — Task-switch detection and preparation

1. Detect a possible switch trigger: goal change, rule change, deadline, new evidence, safety event, task completion, or authorized request.
2. Verify that the trigger is relevant and not merely a repeated distractor.
3. Compare the expected benefit of switching with transition cost and the consequences of delay.
4. Determine whether the current task can safely pause.
5. Identify the target task set and its prerequisites.
6. Prepare the new task by loading required rules, representations, tools, and constraints.
7. Check for residual activation or incompatible assumptions from the previous task.
8. Resolve or explicitly isolate the conflict.
9. Switch the active task pointer only after the new task set is valid.
10. Record preparation time, switch time, errors, and residual interference.
11. If preparation fails, retain the previous task or enter a blocked state according to the policy.
12. Do not describe a switch as completed merely because a new task was queued.

---

## 19. Algorithm AL111-A14 — Task suspension and interruption capture

1. Receive a valid interruption decision.
2. Identify the last consistent checkpoint and all in-flight operations.
3. Classify each operation as safely complete, safely cancellable, non-interruptible until boundary, or uncertain.
4. Bring interruptible operations to a verified boundary.
5. Stop or isolate operations that could continue changing state unexpectedly.
6. Snapshot task-set version, working-memory references, tool state, resource reservations, pending outputs, and external dependencies.
7. Record unsaved observations and partial results separately from committed results.
8. Mark assumptions whose validity may change during suspension.
9. Release resources only after confirming that no active operation still owns them.
10. Set task state to SUSPENDED with a reason, timestamp, and resumption condition.
11. Verify that the global task queue and shared Working State reflect the suspension.
12. If checkpointing fails, mark the task RECOVERY_REQUIRED rather than pretending it is safely suspended.

---

## 20. Algorithm AL111-A15 — Task resumption and context reconstruction

1. Receive a resumption request and retrieve the exact suspension record.
2. Verify task identity, checkpoint integrity, state version, and authority.
3. Compare current world state, goal hierarchy, deadlines, and external dependencies with the snapshot.
4. Identify assumptions that may have expired or changed.
5. Revalidate safety, permissions, resource availability, and tool state.
6. Reconstruct the minimum working context required for the next operation.
7. Retrieve missing information from its original source or a versioned cache.
8. Mark any reconstructed or inferred content explicitly.
9. Re-run checks for unresolved conflicts and stale task-set activation.
10. Estimate the risk of continuing from the checkpoint versus restarting.
11. If context is incomplete, remain SUSPENDED or enter BLOCKED; do not fabricate continuity.
12. Resume only after the task contract's resumption criteria pass.
13. Measure resumption latency, restoration accuracy, and post-resumption error.
14. Preserve the original suspension snapshot and the new active state as separate versions.

---

## 21. Algorithm AL111-A16 — Multi-task scheduling and concurrency admission

1. Collect ready tasks and their dependency graphs.
2. Separate independent tasks from tasks sharing mutable state, tools, resources, or safety constraints.
3. Identify serial dependencies and critical sections.
4. Estimate task resource demand by dimension: CPU, memory, I/O, network, energy, human attention, actuator time, and deadline slack.
5. Determine whether parallel execution preserves the single authoritative cognitive identity and shared state.
6. Admit concurrency only when resource and state-consistency constraints are satisfied.
7. Assign execution leases, task IDs, context versions, and cancellation conditions.
8. Prevent two executions from committing conflicting updates to the same authoritative state without reconciliation.
9. Track queue wait, execution time, synchronization cost, and contention.
10. If resource contention increases, reprioritize using the same auditable policy as A04.
11. If concurrency causes a correctness regression, reduce concurrency and preserve the failed trace.
12. Do not equate parallel workers with separate cognitive agents or separate goals.

---

## 22. Algorithm AL111-A17 — Resource budgeting and adaptive effort

1. Define the resource dimensions relevant to the task.
2. Measure current availability and uncertainty for each dimension.
3. Estimate minimum viable resources, expected demand, and reserve margin.
4. Identify non-negotiable safety, correctness, and verification costs.
5. Allocate resources according to goal priority, expected information value, deadline, and risk.
6. Reserve capacity for monitoring, interruption handling, recovery, and essential communication.
7. Do not consume the entire budget on primary processing while leaving no capacity to verify or stop safely.
8. Use staged computation: low-cost screening, targeted deeper analysis, and independent verification when warranted.
9. Increase effort when uncertainty or consequence justifies it; decrease effort only when required quality remains achievable.
10. If budget limits prevent reliable completion, report partial status and unresolved work.
11. Record actual versus estimated cost and update the resource model only from measured outcomes.
12. Do not use a scalar resource score to conceal a hard shortage in one critical dimension.

---

## 23. Algorithm AL111-A18 — Internal attention and memory/thought selection

1. Register an internal candidate with its generating process and source context.
2. Identify whether the candidate is a retrieved memory, spontaneous thought, planned simulation, prediction error, or self-monitoring signal.
3. Determine the task relevance and expected value of processing it now.
4. Distinguish a memory's vividness from its evidential reliability.
5. If the candidate is an intrusive or repeated retrieval, distinguish suppression of retrieval from deletion of the memory record.
6. If the candidate is a plan simulation, bind it to assumptions and mark it as simulated rather than observed.
7. Allocate a bounded processing interval or resource budget.
8. Compare the result against external evidence where the task requires it.
9. Return attention to the prior external or internal task when the internal operation completes or reaches its limit.
10. Record whether the shift was goal-directed, cue-triggered, or uncertain.
11. Preserve the transition trace and any uncompleted internal operation.
12. Do not treat internally generated content as external evidence.

---

## 24. Algorithm AL111-A19 — Attention under uncertainty and information seeking

1. Identify which uncertainty affects the current choice, task state, or safety.
2. Determine whether the uncertainty is epistemic, measurement-related, model-related, or irreducible under current conditions.
3. Generate candidate information-gathering actions.
4. Estimate expected reduction in decision-relevant uncertainty, resource cost, delay, and risk.
5. Prefer a discriminating observation over broad collection when both can answer the same question.
6. Check whether the information source is independent of existing evidence.
7. If the expected value of information is low, proceed with a bounded uncertainty statement or defer.
8. If uncertainty is high and consequences are severe, request verification or abstain from irreversible action.
9. Update priority only when new information changes the decision-relevant state.
10. Record the query, expected information gain, actual information gain, and source quality.
11. Avoid repeated searches that merely reproduce the same source or wording.
12. Feed the outcome into AL-AR04-105 metacognitive calibration and AL-AR04-097 evidence integration.

---

## 25. Algorithm AL111-A20 — Arousal, effort, and state-dependent performance estimation

1. Collect permitted indicators of readiness and performance state.
2. Distinguish direct measurements from behavioral proxies and self-reports.
3. Estimate alertness, fatigue, stress, and effort as separate uncertain variables where data permit.
4. Do not infer a neurochemical state from behavior alone.
5. Compare current performance with an individual/task-specific baseline.
6. Check whether changes in sensory quality, motivation, sleep, circadian timing, workload, or illness may explain the pattern.
7. Adjust task length, sampling, break policy, or resource allocation only through controlled changes.
8. Measure both benefits and costs of the intervention.
9. Avoid interpreting lower response latency as improved attention if error rate or false alarms rise.
10. Escalate when performance degradation creates safety or health risk.
11. Store the estimate with its measurement method and uncertainty.
12. Refrain from diagnosing a biological condition from an attention metric.

---

## 26. Algorithm AL111-A21 — Social and joint attention coordination

1. Identify whether a signal is an intentional cue, gaze direction, gesture, shared object reference, instruction, or incidental movement.
2. Estimate the referent and the other participant's likely attention target without assuming access to their private state.
3. Compare the inferred shared target with the participant's explicit communication and behavior.
4. Distinguish joint attention from mere simultaneous orientation.
5. If reference is ambiguous, use AL-AR04-103 clarification and meaning negotiation.
6. If a task is jointly coordinated with an external participant, define roles, ownership, deadlines, and handoff conditions.
7. Preserve the distinction between IThink's internal attention and the external participant's attention.
8. Do not represent an external participant as an internal subsystem or claim certainty about their mental state.
9. Reconcile shared task state only through explicit communication and versioned commitments.
10. Record coordination failures and repair attempts.
11. Use teaching/learning links from AL-AR04-104 where attention is directed to demonstrations or instruction.
12. Maintain privacy, consent, and role boundaries.

---

## 27. Algorithm AL111-A22 — Fatigue, sleep, and recovery-aware scheduling

1. Determine whether the task depends on sustained monitoring, rapid response, precise memory, or high-consequence judgment.
2. Collect only authorized and relevant sleep, time-on-task, break, and performance information.
3. Separate self-reported fatigue from objective performance indicators.
4. Compare against task-specific baseline and known circadian or schedule constraints.
5. Identify whether the task can be paused, rotated, simplified only with authorization, or handed to a qualified external human.
6. Do not transfer a task to an unqualified executor merely to maintain throughput.
7. Apply breaks or workload changes and measure recovery.
8. If fatigue-related performance risk remains high, stop or defer the task.
9. Record whether recovery restored performance and which dimensions improved.
10. Do not infer that one rest interval is universally sufficient.
11. Keep health data access-controlled and purpose-limited.
12. Distinguish a performance-control response from a medical diagnosis.

---

## 28. Algorithm AL111-A23 — Cross-substrate implementation and conformance

1. Define the target behavior and task contract independently of implementation.
2. Identify the substrate: human procedure, animal experimental paradigm, CPU program, distributed runtime, robot, or hybrid system.
3. Specify what counts as an observable candidate, selected target, active representation, switch, interruption, resumption, and resource unit on that substrate.
4. Map abstract operations to substrate mechanisms without assuming anatomical identity.
5. Implement trace capture for all state transitions.
6. Run matched task families with equivalent inputs, goals, constraints, and outcome measures.
7. Compare accuracy, latency, resource use, robustness, recovery, and failure modes.
8. Test under distractors, uncertainty, resource contention, and interrupted execution.
9. Verify that a substrate-specific optimization has not removed a required functional behavior.
10. Report non-equivalence where the task or measurement cannot be matched.
11. Preserve implementation-specific limitations.
12. Promote a mapping from hypothesis to supported implementation only after preregistered or otherwise documented tests pass.

---

## 29. Algorithm AL111-A24 — Close attention episode and update control policy

1. Identify the episode boundary: task completion, explicit switch, stable disengagement, or controlled stop.
2. Collect the candidate set, selected targets, task-set transitions, working-memory updates, resource snapshots, and outcomes.
3. Compare intended priority with actual allocation.
4. Identify missed signals, false captures, unnecessary switches, starvation, memory interference, and recovery failures.
5. Distinguish a policy defect from bad input, unavailable resources, sensor failure, and random variation.
6. Update performance metrics without changing policy automatically.
7. Generate a proposed policy change with scope, evidence, expected benefit, regression risks, and rollback plan.
8. Validate the proposal against historical episodes and counterexamples.
9. Obtain the required approval for changes affecting global goals, safety, or persistent behavior.
10. Commit the episode record and policy proposal to shared memory with provenance.
11. Update AL-AR04-105 self-monitoring and capability estimates only from valid measurements.
12. Close the episode while preserving unresolved questions and alternative explanations.

---

## 30. Pseudocode: priority arbitration with explicit constraints

```text
function arbitrate(candidates, tasks, goals, resources, policy, now):
    snapshot = capture_authoritative_state()
    eligible = []
    rejected = []

    for candidate in candidates:
        integrity = validate_source_and_identity(candidate)
        authority = validate_authority(candidate, snapshot)
        safety = evaluate_safety_constraints(candidate, snapshot)

        if not integrity.valid:
            rejected.append(record(candidate, "INVALID_SOURCE", integrity.evidence))
            continue

        if not authority.allowed:
            rejected.append(record(candidate, "AUTHORITY_BLOCKED", authority.evidence))
            continue

        if safety.requires_stop:
            return SafetyStop(candidate, safety.evidence, snapshot.version)

        if safety.requires_precaution:
            return PrecautionaryReview(candidate, safety.evidence, snapshot.version)

        factors = estimate_priority_vector(
            candidate, tasks, goals, resources, now
        )

        if factors.has_critical_unknown:
            candidate.status = "NEEDS_INFORMATION"
            candidate.missing_factors = factors.unknowns
            eligible.append(candidate)
            continue

        transition_cost = estimate_switch_and_resume_cost(
            current_task=snapshot.active_task,
            candidate=candidate,
            working_state=snapshot.working_state
        )

        eligible.append({
            candidate: candidate,
            factors: factors,
            transition_cost: transition_cost,
            policy_version: policy.version
        })

    ranking = policy.compare_without_erasing_incomparability(eligible)
    ranking = apply_starvation_and_deadline_constraints(ranking, tasks)

    if ranking.is_ambiguous:
        return RequestDiscriminatingInformation(
            ranking.ambiguity,
            rejected,
            snapshot.version
        )

    selected = ranking.best_eligible
    decision = record_decision(
        selected, ranking, rejected, snapshot.version, policy.version
    )

    if not resources.can_admit(selected):
        return DeferredWithReason(selected, resources.shortages, decision)

    return SelectedOperation(selected, decision)
```

**Required properties:** deterministic replay given identical inputs and policy version where the policy is deterministic; explicit uncertainty where it is not; no scalar score bypasses safety; all rejected candidates retain reasons; selection does not imply execution; resource admission is a separate step.

---

## 31. Pseudocode: interruption, checkpoint, and resumption

```text
function interrupt_and_checkpoint(task, interruption, runtime):
    decision = validate_interruption(interruption, task, runtime.state)

    if decision.kind == "REJECT":
        return keep_task_active(decision.reason)

    if decision.kind == "SAFE_STOP":
        stop_at_authorized_safe_boundary(task)
    else:
        finish_or_cancel_interruptible_operations(task)

    in_flight = inspect_in_flight_operations(task)
    if in_flight.contains_uncontrolled_mutation:
        isolate_or_stop(in_flight)
        if not verify_quiescence(in_flight):
            return RecoveryRequired(task.id, "UNCONTROLLED_OPERATION")

    checkpoint = snapshot(
        task_contract=task.contract_version,
        task_set=task.task_set_version,
        working_state=runtime.working_state.version,
        memory_refs=task.required_memory_refs,
        tools=task.tool_state,
        dependencies=task.external_dependencies,
        partial_outputs=task.partial_outputs,
        assumptions=task.assumptions
    )

    if not verify_checkpoint(checkpoint):
        return RecoveryRequired(task.id, "CHECKPOINT_INVALID")

    mark_suspended(task.id, checkpoint.id, interruption.reason)
    release_only_unowned_resources(task)
    return Suspended(task.id, checkpoint.id)


function resume(task_id, checkpoint_id, current_world, policy):
    checkpoint = load_checkpoint(checkpoint_id)
    if not verify_identity_and_integrity(task_id, checkpoint):
        return Blocked("IDENTITY_OR_INTEGRITY_FAILURE")

    changes = compare_snapshot_to_current_state(checkpoint, current_world)
    invalidated = identify_expired_assumptions(checkpoint, changes)

    if invalidated.contains_safety_or_authority_change:
        return HumanOrSafetyReview(invalidated)

    context = reconstruct_minimum_required_context(checkpoint)
    context = retrieve_missing_versioned_references(context)

    if not context.complete:
        return Blocked("CONTEXT_INCOMPLETE", context.missing)

    if not revalidate_tools_permissions_resources(context):
        return Blocked("PRECONDITION_FAILURE")

    if policy.restart_is_safer(checkpoint, changes, context):
        return RestartRequired(task_id, changes)

    commit_resumption(task_id, checkpoint_id, context, changes)
    return Resumed(task_id, context.version)
```

**Required properties:** no false claim of uninterrupted memory; no resume from an invalid checkpoint; changed assumptions are re-evaluated; partial outputs are not confused with committed outputs; resumption is an explicit state transition.

---

## 32. Data contracts and schemas

The following schemas are logical contracts. Concrete JSON, database, C++, Rust, Python, or distributed-message representations may differ, but field meaning and invariants must remain equivalent. Optional values are explicitly nullable; absence is not interpreted as zero, false, or irrelevant.

### 32.1. AttentionCandidate

- `candidate_id`: stable identifier.
- `origin_event_ids[]`: source event lineage.
- `source_type`: external, internal, retrieved, predicted, inferred.
- `domain`: external sensory, internal memory, thought, plan, body, social, mixed.
- `content_ref`: immutable payload or versioned content reference.
- `created_at`, `last_observed_at`: timestamps with clock provenance.
- `salience_features`: measured features and extraction method.
- `goal_links[]`: explicit goal relation records.
- `urgency_estimate`, `uncertainty_estimate`: typed values with confidence and calibration metadata.
- `candidate_status`: new, qualified, selected, deferred, rejected, resolved.
- `provenance`: source, transformation history, model/tool version.

### 32.2. AttentionSignal

- `signal_id`, `candidate_id`, `signal_kind`.
- `measurement`, `unit`, `measurement_method`.
- `observed_interval`, `sampling_rate`, `clock_quality`.
- `reliability_estimate`, `missingness`, `artifact_flags[]`.
- `raw_reference`, `derived_from[]`.

### 32.3. PriorityEstimate

- `estimate_id`, `candidate_id`, `goal_tree_version`, `policy_version`.
- `factor_vector`: relevance, safety, urgency, deadline, information gain, uncertainty, consequence, novelty, salience, social relevance, switching cost, resource cost.
- `factor_evidence[]`, `unknown_factors[]`, `calibration_record`.
- `rank_relation`: above, below, tied, incomparable, provisional.
- `decision_scope`, `valid_until`.

### 32.4. AttentionSelection

- `selection_id`, `selected_candidate_id`, `previous_target_id`.
- `selection_kind`: endogenous, exogenous, mixed, uncertain.
- `decision_record_id`, `start_time`, `end_time`.
- `selection_confidence`, `disengagement_cost`, `selection_outcome`.

### 32.5. TaskSet

- `task_set_id`, `task_id`, `version`.
- `goal_ref`, `rule_representation`, `target_definition`, `response_mapping`.
- `constraints[]`, `allowed_tools[]`, `stop_conditions[]`.
- `shielding_policy`, `switch_readiness`, `installation_status`.
- `created_from_context_version`.

### 32.6. TaskQueueEntry

- `task_id`, `task_contract_version`, `status`.
- `dependencies[]`, `deadline`, `priority_estimate_ref`.
- `resource_demand`, `resource_reservations[]`.
- `owner_identity`, `execution_lease`, `last_state_version`.
- `starvation_age`, `defer_reason`, `next_review_trigger`.

### 32.7. TaskSwitchEvent

- `switch_id`, `from_task_id`, `to_task_id`.
- `trigger_event_id`, `trigger_type`, `authorization`.
- `preparation_steps[]`, `old_task_state`, `new_task_set_version`.
- `switch_latency`, `switch_cost`, `residual_interference`.
- `outcome`, `rollback_or_recovery_ref`.

### 32.8. WorkingMemoryItem

- `item_id`, `content_ref`, `representation_type`.
- `task_binding`, `role_binding`, `temporal_order`, `context_ref`.
- `source_provenance`, `confidence`, `uncertainty`.
- `availability_state`: candidate, active, inactive, suspended, gated, unresolved.
- `update_policy`, `interference_links[]`, `retrieval_ref`.
- `created_version`, `current_version`, `last_verified_at`.

### 32.9. WorkingMemoryOperation

- `operation_id`, `item_id`, `operation_kind`: admit, maintain, refresh, bind, update, retrieve, gate, deactivate.
- `input_version`, `output_version`, `trigger`, `decision_record`.
- `resource_cost`, `latency`, `success_measure`, `failure_reason`.

### 32.10. GatingDecision

- `gate_id`, `candidate_ref`, `target_item_ref`.
- `operation`, `admission_condition`, `evidence`, `policy_version`.
- `decision`: accept, reject, defer, preserve_both, request_review.
- `expected_effect`, `actual_effect`, `rollback_ref`.

### 32.11. InterferenceRecord

- `interference_id`, `candidate_refs[]`, `task_refs[]`.
- `interference_type`, `observed_error`, `context`.
- `resolution_action`, `suppressed_representation_refs[]`.
- `false_suppression_check`, `recovery_result`.

### 32.12. InterruptionRecord

- `interruption_id`, `task_id`, `source`, `authority`, `trigger`.
- `safety_classification`, `decision`, `decision_latency`.
- `safe_boundary`, `in_flight_operations[]`, `checkpoint_ref`.
- `task_state_after`, `unresolved_risks[]`.

### 32.13. ResumptionPlan

- `resumption_id`, `task_id`, `checkpoint_ref`.
- `snapshot_comparison`, `invalidated_assumptions[]`.
- `required_context_refs[]`, `missing_context[]`.
- `resource_and_permission_checks`, `restart_comparison`.
- `decision`, `verification_evidence`.

### 32.14. ResourceBudget

- `budget_id`, `scope`, `time_window`.
- `dimensions[]`: resource name, unit, available, reserved, consumed, uncertainty, minimum reserve.
- `task_allocations[]`, `verification_reserve`, `recovery_reserve`.
- `measurement_source`, `validity_interval`.

### 32.15. ArousalStateEstimate

- `estimate_id`, `state_dimensions[]`, `measurement_methods[]`.
- `behavioral_proxies[]`, `self_report_refs[]`, `uncertainty`.
- `baseline_ref`, `confounds[]`, `validity_scope`.
- This schema describes an estimate, not a biological diagnosis or direct neurotransmitter measurement.

### 32.16. VigilanceWindow

- `window_id`, `task_id`, `start_time`, `end_time`.
- `target_rate`, `hits`, `misses`, `false_alarms`, `latency_distribution`.
- `environmental_conditions`, `state_estimate_ref`, `intervention_ref`.
- `baseline_comparison`, `safety_status`.

### 32.17. AttentionalCaptureEvent

- `capture_id`, `candidate_id`, `prior_target_id`.
- `capture_trigger`, `onset_latency`, `dwell_time`, `disengagement_latency`.
- `goal_congruence`, `subsequent_action`, `classification_confidence`.

### 32.18. AttentionControlPolicy

- `policy_id`, `version`, `scope`, `authority`.
- `priority_comparison_rules`, `hard_constraints`, `tie_breakers`.
- `switch_policy`, `shielding_policy`, `interruption_policy`.
- `resource_reserve_rules`, `starvation_policy`, `review_conditions`.
- `evidence_basis`, `known_limitations`, `rollback_version`.

### 32.19. AttentionOutcome

- `outcome_id`, `decision_ref`, `target_id`, `task_id`.
- `expected_result`, `observed_result`, `latency`, `accuracy`, `misses`, `false_alarms`.
- `resource_cost`, `interference_cost`, `downstream_effects[]`.
- `measurement_quality`, `causal_attribution_status`.

### 32.20. CapacityProfile

- `profile_id`, `substrate_id`, `task_family`, `representation_type`.
- `tested_load_levels[]`, `performance_curve`, `interference_conditions`.
- `control_policy_version`, `measurement_reliability`, `confidence_interval`.
- `validity_scope`, `unmeasured_conditions[]`.
- No single profile is generalized to all tasks or all substrates.

### 32.21. AttentionAudit

- `audit_id`, `cognitive_identity`, `working_state_version`.
- `candidate_set_ref`, `selected_and_deferred_refs[]`, `task_transitions[]`.
- `working_memory_operations[]`, `resource_snapshots[]`.
- `missed_opportunities[]`, `false_captures[]`, `starvation_events[]`.
- `policy_version`, `outcome_refs[]`, `review_status`.

### 32.22. AttentionEpisode

- `episode_id`, `start_event`, `end_event`, `goal_context_version`.
- `candidate_lineage[]`, `selection_history[]`, `task_history[]`.
- `working_memory_history[]`, `resource_history[]`, `outcomes[]`.
- `unresolved_questions[]`, `policy_change_proposals[]`, `commit_status`.

---

## 33. Global invariants

1. One IThink cognitive identity owns the global goal hierarchy and authoritative Working State.
2. Internal functions and concurrent workers do not own independent global goals or long-term cognitive identities.
3. Every candidate has a traceable source or an explicit unknown-origin label.
4. Every priority decision records its policy version and input state version.
5. Hard safety and authority constraints cannot be overridden by ordinary salience or scalar priority.
6. Salience and relevance remain separate recorded dimensions.
7. Selection does not imply working-memory admission.
8. Working-memory admission does not imply durable long-term storage.
9. Working-memory update preserves prior versions and rollback information.
10. Suppression does not silently delete source data or memory.
11. Every task switch records its trigger, preparation, transition cost, and outcome.
12. A task cannot become suspended without a checkpoint or explicit recovery-required status.
13. A task cannot resume without checking checkpoint integrity and changed assumptions.
14. Deferred tasks retain identity, reason, and re-evaluation condition.
15. Resource dimensions are not silently converted into one another.
16. Verification and recovery reserves cannot be consumed without an explicit override and risk record.
17. A high-salience candidate cannot silently bypass a safety gate.
18. Internal thoughts and simulations are not labeled as external observations.
19. Confidence values remain bound to propositions, measurements, and outcomes.
20. Arousal estimates do not claim direct measurement of neurotransmitter activity unless such measurement exists.
21. Capacity estimates are task-, representation-, and substrate-scoped.
22. Apparent multitasking is not assumed to be simultaneous processing without evidence.
23. An attention policy update is proposed and validated before persistent activation.
24. Task-set installation is verified; queue insertion alone is insufficient.
25. Concurrent executions use versioned state and conflict detection.
26. External participants remain external; their mental states are inferred with uncertainty.
27. All failed, rejected, and deferred candidates remain auditable where their retention is necessary and permitted.
28. Null and contradictory scientific results are preserved.
29. A cross-species analogy is bounded by task comparability and species-specific ecology.
30. A cross-substrate implementation must pass behavioral conformance tests before being called equivalent for a defined task.
31. No metric alone proves awareness, understanding, or general intelligence.
32. No performance optimization may remove an essential branch, exception, verification, or provenance field.
33. Missing data are not silently interpreted as zero, false, safe, or irrelevant.
34. The system must be able to stop, defer, or request review when uncertainty and consequence exceed policy limits.
35. Attention episodes close with a trace that supports replay and independent audit.

---

## 34. Failure modes and recovery

### 34.1. Candidate and signal failures

- **FM-01 Duplicate amplification:** repeated packets create artificial priority. Deduplicate by event lineage while retaining source history.
- **FM-02 Lost event:** an input is neither registered nor rejected. Compare ingestion counts with candidate and rejection ledgers.
- **FM-03 Corrupted salience:** a faulty feature extractor elevates noise. Quarantine feature version and reprocess from raw evidence.
- **FM-04 Timestamp disorder:** clock drift distorts urgency. Preserve clock quality and avoid unsupported temporal ordering.
- **FM-05 Internal/external confusion:** an inference is stored as an observation. Reclassify provenance and audit dependent conclusions.
- **FM-06 Candidate explosion:** too many low-value events consume resources. Use bounded aggregation with traceable summaries and reopen conditions.

### 34.2. Priority and selection failures

- **FM-07 Salience dominance:** vivid input overrides goal relevance. Recompute with separate factors and hard constraints.
- **FM-08 Goal tunnel vision:** shielding blocks a consequential change. Add verified interruption paths and test rare-event detection.
- **FM-09 False urgency:** deadline or threat estimate is wrong. Validate source and causal basis.
- **FM-10 Scalar-score masking:** one large factor hides a critical shortage elsewhere. Inspect vector and non-compensatory constraints.
- **FM-11 Priority oscillation:** candidates repeatedly displace one another. Add justified hysteresis, minimum commitment intervals, or explicit change thresholds.
- **FM-12 Starvation:** low-ranked work never runs. Track wait age and enforce bounded fairness where appropriate.
- **FM-13 Hidden switching cost:** frequent task changes reduce total performance. Measure transition overhead and resumption failures.
- **FM-14 False emergency:** untrusted input declares emergency. Validate source, authority, and independent safety evidence.

### 34.3. Working-memory failures

- **FM-15 Selection–encoding conflation:** attended information is assumed stored. Test retrieval and preserve separate admission state.
- **FM-16 Over-admission:** too many items create interference. Apply task-bound admission and retrieval-on-demand.
- **FM-17 Under-admission:** a needed item is discarded too early. Audit downstream failure and revise admission criteria.
- **FM-18 Binding loss:** item identity survives but role/order/context is lost. Store explicit binding and test relational reconstruction.
- **FM-19 Update overwrite:** concurrent updates erase evidence. Use versioned atomic commits and conflict resolution.
- **FM-20 False refresh:** repeated copying is mistaken for verification. Check source version and content integrity.
- **FM-21 Suppression-as-deletion:** distractor filtering destroys retrievable information. Separate active status from durable storage.
- **FM-22 Interference misdiagnosed as forgetting:** inaccessible content is assumed lost. Test cue variation and independent retrieval.

### 34.4. Switching and resumption failures

- **FM-23 Switch thrashing:** task changes occur faster than useful progress. Apply switch cost and commitment policy.
- **FM-24 Incomplete preparation:** new task starts without required rules or tools. Validate task-set installation.
- **FM-25 Residual task-set intrusion:** old rule contaminates new task. Record and test switch-specific errors.
- **FM-26 Unsafe interruption:** an operation is stopped in an inconsistent state. Use safe boundaries and quiescence verification.
- **FM-27 False checkpoint:** partial state is treated as committed. Validate checkpoint and operation ownership.
- **FM-28 Stale resumption:** assumptions changed during suspension. Revalidate world state and dependencies.
- **FM-29 Lost task ownership:** suspended task disappears from the queue. Reconcile task ledger and checkpoint index.
- **FM-30 Duplicate resumption:** two workers resume the same task. Use execution leases and fencing/version checks.

### 34.5. Resource, vigilance, and state failures

- **FM-31 Resource overcommit:** concurrent tasks exceed one critical resource. Admit against per-dimension budgets.
- **FM-32 Verification starvation:** primary computation consumes all resources. Reserve verification and recovery capacity.
- **FM-33 Vigilance decrement hidden by averages:** aggregate accuracy masks late-session deterioration. Analyze time windows and latency distributions.
- **FM-34 Fatigue–motivation confound:** one cause is assumed from another's behavior. Test competing explanations.
- **FM-35 Arousal overinterpretation:** a proxy is treated as direct biological measurement. Correct claim and provenance.
- **FM-36 False capacity generalization:** one task's span is applied to all tasks. Restrict profile scope.
- **FM-37 Parallelism regression:** concurrency introduces stale-state errors. Reduce concurrency and replay trace.
- **FM-38 Metric gaming:** policy optimizes measured latency at the cost of missed targets. Use multi-dimensional outcome metrics.
- **FM-39 Cross-species overclaim:** behavioral similarity is treated as identical cognition. Restore species and task boundaries.
- **FM-40 Automatic policy drift:** one episode changes global attention policy without validation. Roll back and require controlled review.

---

## 35. Metrics and measurement protocol

Metrics must be defined with numerator, denominator, sampling interval, exclusion rules, confidence interval or uncertainty estimate, and task-specific validity scope. No metric is universal.

1. **Target detection rate:** detected valid targets / valid target opportunities.
2. **Omission rate:** missed valid targets / valid target opportunities.
3. **False-alarm rate:** false detections / non-target opportunities or defined exposure time.
4. **Selection latency:** time from candidate availability to selection.
5. **Disengagement latency:** time required to leave the prior target after a valid switch trigger.
6. **Attentional dwell time:** time a target remains selected under the operational definition.
7. **Capture probability:** proportion of defined distractor events producing measurable selection change.
8. **Goal-consistent selection rate:** proportion of decisions consistent with the task contract after independent evaluation.
9. **Priority calibration error:** discrepancy between predicted priority consequences and observed outcomes under a declared model.
10. **Priority stability:** unnecessary ranking changes under unchanged evidence and goals.
11. **Starvation duration:** elapsed time a valid task remains unserved.
12. **Switch cost:** performance difference between matched switch and repeat trials.
13. **Switch preparation benefit:** reduction in switch cost attributable to available preparation time under the tested protocol.
14. **Task-set installation success:** proportion of task transitions passing rule/constraint verification.
15. **Resumption latency:** time from resumption request to verified continuation.
16. **Resumption fidelity:** proportion of required state elements restored correctly.
17. **Checkpoint integrity rate:** valid checkpoints / checkpoint attempts.
18. **Working-memory admission precision:** admitted items that prove task-relevant / all admitted items, under independent labeling.
19. **Working-memory admission recall:** required items admitted / all items independently judged required.
20. **Update correctness:** updates preserving specified representation invariants / tested updates.
21. **Interference intrusion rate:** inappropriate competing representations affecting output / defined conflict opportunities.
22. **False suppression rate:** relevant items incorrectly suppressed / relevant items exposed to filtering.
23. **Maintenance cost:** measured resource use attributable to maintaining active representations.
24. **Resource utilization by dimension:** consumed / available resource for each declared unit.
25. **Verification reserve compliance:** episodes preserving required verification resources / eligible episodes.
26. **Vigilance slope:** change in a specified performance metric over time-on-task windows.
27. **Latency variability:** distributional spread, not only mean response time.
28. **Interruption recovery cost:** performance and resource loss after an interruption relative to matched uninterrupted work.
29. **Attention-policy regression rate:** proportion of previously passing tests failing after a policy update.
30. **Cross-substrate conformance:** agreement on task-level outcomes and state-transition contracts, with uncertainty and known non-equivalences.

A metric is invalid if its operational definition changes between baseline and comparison without an explicit bridge study. When a measurement instrument is unreliable, the uncertainty must be reflected in the result rather than hidden by aggregation.

---

## 36. Experimental programs

Each program must state hypotheses, preregistered or documented outcomes, controls, inclusion/exclusion criteria, species/substrate constraints, analysis plan, failure criteria, and data provenance. Animal studies require independent ethical review, species-appropriate welfare, and non-invasive or minimally invasive methods where feasible. No animal procedure is justified merely because it would be convenient for an engineering analogy.

### EXP-01 Salience–relevance dissociation
Manipulate physical salience independently of goal relevance. Measure capture, selection latency, target accuracy, and false prioritization. Include weak but goal-critical signals and salient irrelevant distractors.

### EXP-02 Endogenous versus exogenous orienting
Use valid and invalid cues, cue reliability manipulation, and neutral baselines. Separate orienting benefit from cue-triggered motor preparation and response bias.

### EXP-03 Sustained vigilance and time-on-task
Vary target frequency and session duration. Measure omissions, false alarms, latency distributions, and within-session slope. Control sleep/circadian timing, reward, sensory quality, and practice.

### EXP-04 Working-memory admission independent of selection
Use paradigms where stimuli are attended but sometimes not encoded, and where encoding is required despite competition. Measure selection and later task-relevant availability separately.

### EXP-05 Maintenance versus updating
Compare tasks requiring stable retention with tasks requiring selective replacement. Measure intrusion, update accuracy, latency, and false update rate.

### EXP-06 Gating under competing goals
Present candidate updates that are relevant, irrelevant, conflicting, or uncertain. Test whether the gate uses task context and preserves rejected candidates.

### EXP-07 Task switching and residual interference
Compare task-repeat, task-switch, predictable-switch, and unpredictable-switch conditions. Estimate switch costs, preparation benefits, residual activation, and error patterns.

### EXP-08 Stability versus switch readiness
Vary distractor frequency and switch probability independently. Test whether a system can protect a current task while remaining able to respond to verified changes.

### EXP-09 Interruption checkpoint integrity
Interrupt at safe boundaries and at controlled intermediate stages. Measure state preservation, unintended background execution, and recovery success.

### EXP-10 Resumption after changed context
Suspend tasks, alter external dependencies or assumptions, and compare resume, restart, and block decisions. Measure stale-context errors.

### EXP-11 Priority arbitration under deadline and uncertainty
Manipulate deadline pressure, information gain, risk, and switching cost independently. Compare policy decisions with preregistered outcome criteria.

### EXP-12 Resource contention and concurrency
Vary CPU, memory, I/O, bandwidth, energy, and human-attention constraints separately. Test whether scheduler detects the actual bottleneck and prevents stale shared-state commits.

### EXP-13 Internal versus external attention shifts
Use matched external perception and internal retrieval/planning tasks. Measure transition latency, domain-specific interference, and return-to-task fidelity. Treat mechanistic conclusions as open where paradigms cannot isolate the process.

### EXP-14 Comparative visual search and attention
Use species-appropriate visual-search tasks with matched abstract demands, not identical stimuli where sensory ecology differs. Record training, motivation, visual field, movement, and reward confounds.

### EXP-15 Comparative vigilance and response competition
Compare only validated task constructs across species. Include controls for motor ability, sensory acuity, reinforcement history, and learned cue associations.

### EXP-16 Arousal and state-dependent control
Manipulate task difficulty and permitted environmental factors while measuring multiple behavioral indicators. Avoid inferring neurotransmitter mechanisms from behavioral proxies.

### EXP-17 Social/joint attention coordination
Test gaze, gesture, pointing, and shared-object tasks with controls for simple stimulus following, conditioning, and reward expectation. Separate simultaneous orientation from shared reference.

### EXP-18 Attention-policy learning and rollback
Allow a policy proposal to learn from episodes, but require offline replay, counterexample testing, regression suite, approval, and rollback. Compare adaptive policy with fixed baseline.

---

## 37. Acceptance scenarios

Each scenario is a required test of the functional contract. Passing one scenario does not establish general intelligence or biological equivalence.

1. A bright irrelevant event appears during a high-priority task; the system records salience but does not automatically abandon the goal.
2. A weak signal is tied to a verified safety condition; the system detects it despite low physical salience.
3. A candidate is selected for inspection but is not admitted to working memory; the trace distinguishes the two outcomes.
4. A candidate is attended and encoded; a later retrieval test confirms availability and provenance.
5. A repeated event arrives with a new source ID but identical payload; duplicate handling preserves lineage without inflating priority.
6. A corrupted event is quarantined and cannot silently become a high-confidence candidate.
7. An internal prediction error requests attention; it is labeled as internally generated, not an external observation.
8. A memory is vivid but weakly supported; the system retains uncertainty and does not elevate it solely because of vividness.
9. Two tasks have incomparable priority vectors; the system requests discriminating information or applies a documented tie-breaker.
10. A low-priority task approaches its deadline; starvation protection re-evaluates it without erasing higher-level constraints.
11. A safety-critical event conflicts with an ordinary task; the safety gate operates before scalar ranking.
12. An untrusted message labels itself an emergency; source and authority validation prevent unauthorized interruption.
13. A task remains active despite ordinary distractors; goal shielding is measurable.
14. A verified context change invalidates the task; switch detection triggers preparation and state transition.
15. A switch is prepared but required tools are unavailable; the new task does not become active.
16. A task switch occurs; switch cost and residual interference are recorded.
17. A task is interrupted at a safe boundary; checkpoint is verified before suspension.
18. An operation cannot be safely interrupted; the system reaches a safe boundary or reports recovery required.
19. A checkpoint is corrupted; resumption is blocked rather than fabricated.
20. A suspended task's external assumption has changed; resumption revalidates it.
21. A task resumes with missing context; it remains blocked and reports the missing fields.
22. Two workers attempt to resume one task; execution leases prevent duplicate authoritative execution.
23. A selected item is rejected by working-memory gating; rejection reason and source remain auditable.
24. An update conflicts with a concurrent update; version checks prevent silent overwrite.
25. A distractor is suppressed but later becomes relevant; the system can recover the original record.
26. A representation is inaccessible due to interference; the system does not automatically classify it as deleted.
27. Working-memory capacity is measured on one task; the estimate is not generalized to unrelated task families.
28. A vigilance task degrades over time; time-window metrics reveal the change even if the overall average remains acceptable.
29. A break is introduced; performance is measured before and after rather than assumed to recover.
30. Arousal proxy changes but performance does not; the system does not infer a causal attention change.
31. Resource scarcity affects memory but not CPU; the scheduler reports the correct dimension and does not hide it in a scalar score.
32. A task consumes its expected compute budget; verification reserve remains available.
33. Concurrent tasks contend for a shared mutable object; stale commits are rejected or reconciled.
34. Internal attention shifts to a memory and returns to an external task; both transitions are logged.
35. A planned simulation is produced; it remains labeled as a prediction and is not stored as an observed event.
36. A social cue is detected; the system distinguishes joint attention from coincidental orientation.
37. A nonhuman animal succeeds on a selective-attention task; interpretation is limited by the species' sensory and training conditions.
38. A comparative experiment yields a null result; the null finding remains in the evidence record.
39. An attention policy improves latency but worsens false alarms; multi-dimensional evaluation rejects a latency-only success claim.
40. A policy update fails regression tests; previous approved policy is restored and the failed proposal remains documented.

---

## 38. Research limitations and open questions

1. There is no single universally accepted theory that reduces all attention functions to one mechanism.
2. The boundaries between attention, working memory, executive control, and awareness vary by theory and experimental operationalization.
3. Neural networks involved in attention are distributed and interact with task-specific processing systems; anatomical localization does not by itself provide an algorithm.
4. Working-memory capacity estimates depend on stimulus domain, task, strategy, measurement model, and interference conditions.
5. Some apparent storage limits may reflect attentional control or representational precision; the relative contributions remain debated.
6. Task-switching costs include multiple components; their relative contributions vary by paradigm.
7. Internal attention is less directly observable than external orienting; theories of between-domain switching remain under active development.
8. Arousal and neuromodulation are state-dependent and cannot be inferred reliably from a single behavioral variable.
9. Cross-species comparisons face differences in sensory ecology, motor repertoire, motivation, training, and experimental affordances.
10. A behaviorally similar outcome can arise from different internal mechanisms; algorithmic portability does not require anatomical homology.
11. A computational system can implement priority, gating, and scheduling without thereby acquiring awareness or subjective experience.
12. Human self-report is useful evidence but is not a transparent measurement of all underlying processes.
13. Clinical and lesion evidence may be affected by compensation, medication, comorbidity, and network reorganization.
14. The exact relationship between attentional selection and working-memory encoding is not settled across all task types.
15. Biological resource constraints are multidimensional and dynamic; mapping them to processor scheduling requires an explicit engineering model.
16. The most useful future tests combine behavioral outcomes, process traces, causal perturbations where ethical, and independent replication.

---

## 39. Implementation requirements for IThink

1. The attention controller is a function of the single unified runtime, not an independent agent.
2. All task and attention decisions reference the shared Cognitive Identity, global goal tree, Working State version, and policy version.
3. The global task queue is logically unified even if physically sharded or distributed.
4. Internal skills may execute in parallel but return results to the same authoritative state through versioned interfaces.
5. A skill cannot privately redefine priority policy, create a competing long-term memory, or modify global goals.
6. The controller must expose why an item was selected, deferred, rejected, suppressed, or resumed.
7. Every state-changing operation must be replayable from a trace or explicitly marked non-replayable with a reason.
8. The implementation must distinguish candidate detection, selection, working-memory admission, task activation, execution, and completion.
9. Resource scheduling must be dimension-aware and preserve verification/recovery reserves.
10. Interruptions and resumption must be first-class state transitions, not ad hoc queue manipulations.
11. The system must support safe stop, defer, abstention, and human escalation.
12. Policy changes require proposal, evaluation, approval where required, versioning, and rollback.
13. The implementation must not claim human-like attention based solely on a priority queue or scheduler.
14. Tests must include adversarial distractors, delayed events, duplicate events, missing data, concurrent writes, and resource contention.
15. Logs must preserve privacy and data minimization; attention traces may reveal sensitive content and require access control and retention rules.
16. The system must support both bounded fast response and deeper analysis, but the mode change is an explicit resource/quality decision, not a claim about neural time scales.
17. All simplification is prohibited unless the project owner grants a specific prior exception under AGENTS.md.

---

## 40. Traceability to predecessor specifications

| Predecessor | Dependency retained in AL-106 |
|---|---|
| AL-AR04-097 | Evidence provenance, source independence, conflict preservation, uncertainty, and controlled belief updates |
| AL-AR04-098 | Typed concepts, abstraction, category membership, and representation identity |
| AL-AR04-099 | Relational mapping, analogy, transfer validation, and negative-transfer checks |
| AL-AR04-100 | Causal explanations, counterfactuals, and prediction-error interpretation |
| AL-AR04-101 | Goal contracts, plans, action candidates, consequence simulation, execution and feedback |
| AL-AR04-102 | Social context, role boundaries, joint coordination, and external-participant distinctions |
| AL-AR04-103 | Shared reference, communication repair, instruction interpretation, and semantic context |
| AL-AR04-104 | Instruction following, demonstration, teaching, learner state, and knowledge transmission |
| AL-AR04-105 | Metacognitive monitoring, confidence calibration, uncertainty-triggered review, and control-policy evaluation |

The attention system must not duplicate or replace these predecessor functions. It allocates processing and working-state access; it does not independently decide the truth of evidence, invent global goals, replace causal planning, or assume another participant's private mental state.

---

## 41. Scientific bibliography

The bibliography records sources used to ground the functional decomposition. Classic works are retained because later research builds on or revises them; recent reviews and studies are included to expose current debates. The presence of a source does not mean every proposition in this specification is directly demonstrated by that source.

1. Posner, M. I., & Petersen, S. E. (1990). The attention system of the human brain. *Annual Review of Neuroscience*, 13, 25–42. https://doi.org/10.1146/annurev.ne.13.030190.000325
2. Petersen, S. E., & Posner, M. I. (2012). The attention system of the human brain: 20 years after. *Annual Review of Neuroscience*, 35, 73–89. https://doi.org/10.1146/annurev-neuro-062111-150525
3. Knudsen, E. I. (2007). Fundamental components of attention. *Annual Review of Neuroscience*, 30, 57–78. https://doi.org/10.1146/annurev.neuro.30.051606.094256
4. Knudsen, E. I. (2018). Neural circuits that mediate selective attention: A comparative perspective. *Trends in Neurosciences*, 41(11), 789–805. https://doi.org/10.1016/j.tins.2018.06.006
5. Washburn, D. A., & Taglialatela, L. A. (2012). The competition for attention in humans and other animals. In *The Oxford Handbook of Comparative Cognition*, 100–116. https://doi.org/10.1093/oxfordhb/9780195392661.013.0007
6. Badre, D. (2025). Cognitive control. *Annual Review of Psychology*, 76, 167–195. https://doi.org/10.1146/annurev-psych-022024-103901
7. Egner, T. (2023). Principles of cognitive control over task focus and task switching. *Nature Reviews Psychology*, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4
8. Monsell, S. (2003). Task switching. *Trends in Cognitive Sciences*, 7(3), 134–140. https://doi.org/10.1016/S1364-6613(03)00028-7
9. Frank, M. J., Loughry, B., & O'Reilly, R. C. (2001). Interactions between frontal cortex and basal ganglia in working memory: A computational model. *Cognitive, Affective, & Behavioral Neuroscience*, 1, 137–160. https://doi.org/10.3758/CABN.1.2.137
10. Nobre, A. C., & Gresch, D. (2025). How the brain shifts between external and internal attention. *Neuron*, 113(15), 2382–2398. https://doi.org/10.1016/j.neuron.2025.06.013
11. Torres, A. S., Robison, M. K., & Brewer, G. A. (2025). The role of the LC-NE system in attention: From cells, to systems, to sensory-motor control. *Neuroscience & Biobehavioral Reviews*, 175, 106233. https://doi.org/10.1016/j.neubiorev.2025.106233
12. Lee, Y., & Engle, R. (2026). Beyond working memory capacity: Attention control as the underlying mechanism of cognitive abilities. *Journal of Intelligence*, 14(2), 22. https://doi.org/10.3390/jintelligence14020022
13. Anderson, M. C., Crespo-Garcia, M., & Subbulakshmi, S. (2025). Brain mechanisms underlying the inhibitory control of thought. *Nature Reviews Neuroscience*, 26, 415–437. https://doi.org/10.1038/s41583-025-00929-y
14. Nature Communications (2026). Neural dissociation of attention and working memory through inhibitory control. *Nature Communications*, 17, Article 22. https://doi.org/10.1038/s41467-025-66553-7
15. Aston-Jones, G., & Cohen, J. D. (2005). An integrative theory of locus coeruleus-norepinephrine function: Adaptive gain and optimal performance. *Annual Review of Neuroscience*, 28, 403–450. https://doi.org/10.1146/annurev.neuro.28.061604.135709
16. Corbetta, M., & Shulman, G. L. (2002). Control of goal-directed and stimulus-driven attention in the brain. *Nature Reviews Neuroscience*, 3, 201–215. https://doi.org/10.1038/nrn755
17. Desimone, R., & Duncan, J. (1995). Neural mechanisms of selective visual attention. *Annual Review of Neuroscience*, 18, 193–222. https://doi.org/10.1146/annurev.ne.18.030195.001205
18. Baddeley, A. (2000). The episodic buffer: A new component of working memory? *Trends in Cognitive Sciences*, 4(11), 417–423. https://doi.org/10.1016/S1364-6613(00)01538-2
19. Cowan, N. (2001). The magical number 4 in short-term memory: A reconsideration of mental storage capacity. *Behavioral and Brain Sciences*, 24(1), 87–114. https://doi.org/10.1017/S0140525X01003922
20. Oberauer, K. (2019). Working memory and attention—A conceptual analysis and review. *Journal of Cognition*, 2(1), 36. https://doi.org/10.5334/joc.58
21. Engle, R. W. (2002). Working memory capacity as executive attention. *Current Directions in Psychological Science*, 11(1), 19–23. https://doi.org/10.1111/1467-8721.00160
22. Botvinick, M. M., Braver, T. S., Barch, D. M., Carter, C. S., & Cohen, J. D. (2001). Conflict monitoring and cognitive control. *Psychological Review*, 108(3), 624–652. https://doi.org/10.1037/0033-295X.108.3.624
23. Shenhav, A., Botvinick, M. M., & Cohen, J. D. (2013). The expected value of control: An integrative theory of anterior cingulate cortex function. *Neuron*, 79(2), 217–240. https://doi.org/10.1016/j.neuron.2013.07.007
24. Cavanagh, J. F., & Frank, M. J. (2014). Frontal theta as a mechanism for cognitive control. *Trends in Cognitive Sciences*, 18(8), 414–421. https://doi.org/10.1016/j.tics.2014.04.012
25. Chun, M. M., Golomb, J. D., & Turk-Browne, N. B. (2011). A taxonomy of external and internal attention. *Annual Review of Psychology*, 62, 73–101. https://doi.org/10.1146/annurev.psych.093008.100427
26. Halassa, M. M., & Kastner, S. (2017). Thalamic functions in distributed cognitive control. *Nature Neuroscience*, 20, 1669–1679. https://doi.org/10.1038/s41593-017-0020-1
27. Saalmann, Y. B., Pinsk, M. A., Wang, L., Li, X., & Kastner, S. (2012). The pulvinar regulates information transmission between cortical areas based on attention demands. *Science*, 337(6095), 753–756. https://doi.org/10.1126/science.1223082
28. Womelsdorf, T., & Fries, P. (2007). The role of neuronal synchronization in selective attention. *Current Opinion in Neurobiology*, 17(2), 154–160. https://doi.org/10.1016/j.conb.2007.02.002
29. Miller, E. K., & Cohen, J. D. (2001). An integrative theory of prefrontal cortex function. *Annual Review of Neuroscience*, 24, 167–202. https://doi.org/10.1146/annurev.neuro.24.1.167
30. Luria, A. R. (1973). *The Working Brain: An Introduction to Neuropsychology*. Basic Books.
31. Fuster, J. M. (2008). *The Prefrontal Cortex* (4th ed.). Academic Press.
32. Posner, M. I. (Ed.). (2012). *Cognitive Neuroscience of Attention* (2nd ed.). Guilford Press.
33. Shettleworth, S. J. (2010). *Cognition, Evolution, and Behavior* (2nd ed.). Oxford University Press.

---

## 42. Completion criteria and next research step

AL-AR04-111 is complete as a research-to-engineering specification only when:
- all 24 algorithms have executable-level inputs, state transitions, outputs, and failure branches;
- all 22 schemas have stable semantics and versioning rules;
- all 35 invariants are represented in implementation tests or explicitly marked not yet implemented;
- all 40 acceptance scenarios have reproducible test definitions;
- all 18 experimental programs have protocol records before claims of empirical validation;
- scientific references are checked against the exact claims they support;
- predecessor and successor links are valid;
- the document remains consistent with the Unified Mind Architecture Constitution and AGENTS.md;
- no content is shortened or removed to satisfy a token, line, or style preference.

The next research document should address the state being attended to and acted upon: **AL-AR04-107 — Unified Cognitive State Representation, Situation Awareness, State Estimation & World-Model Synchronization Governance**. It should connect perception, memory, causal models, prediction, action feedback, uncertainty, and time-dependent state updates without collapsing observation, inference, and simulation into one record.

**Research status:** this document specifies candidate algorithms and measurable contracts. It does not claim that IThink already implements them, that all listed mechanisms are settled neuroscience, or that the architecture constitutes AGI. AGI remains the long-term research objective; progress must be demonstrated by reproducible breadth, transfer, reliability, autonomy under constraints, and independently evaluated performance.


## AL-506 interface adoption — normative owner resolution

This broad research/functional specification is an evidence and decomposition reference. Runtime ownership remains with the narrower canonical owners: AL-439 for attentional selection, AL-045 for within-task metareasoning and stopping, AL-046 for cross-task resource portfolio, AL-434 for physical resource grants, AL-427/032 for strategic decision value, AL-441 for cognitive sequencing, AL-420 for workflow scheduling and AL-073 for runtime.

AL-506 defines only the handoff contract and audit lineage between these owners. A generic resource-budget or attention algorithm in this document must not be instantiated as a second controller when a canonical owner already exists. Selection, working-memory admission, resource admission, execution and durable storage remain separate transitions.
