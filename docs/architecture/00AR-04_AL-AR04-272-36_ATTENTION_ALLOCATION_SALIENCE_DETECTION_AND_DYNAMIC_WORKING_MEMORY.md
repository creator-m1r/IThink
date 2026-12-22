# AL-AR04-272-36 — Attention Allocation, Salience Detection and Dynamic Working Memory Management

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-27–35  
**Canonical owners:** AL-050 provenance/evidence; AL-071 authority/applicability; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-272-30 verification; AL-272-34 hierarchical planning; AL-272-35 metareasoning/resource allocation  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Specify a governed attention and working-memory control system for IThink. It selects which external events, internal representations, goals, memories, conflicts and pending obligations receive processing priority; maintains a bounded active workspace; protects important task context; supports interruption and resumption; and prevents salient but irrelevant inputs from continually hijacking control.

The architecture is inspired by established cognitive-science distinctions, not a claim that software reproduces human consciousness or a biological brain. The proposed mechanisms are explicit, inspectable and testable algorithmic components.

Attention is not a single scalar called importance. A candidate may be salient but irrelevant, relevant but not urgent, urgent but unreliable, familiar but stale, or low novelty yet safety-critical. These dimensions remain separately represented.

## 2. Research basis and interpretation boundaries

1. **van Ede & Nobre (2023), Turning Attention Inside Out: How Working Memory Serves Behavior.** Selective attention operates not only on sensory inputs but also on representations already held in working memory; internal contents can guide future behavior. Design implication: maintain both external-event selection and internal-memory prioritization. https://doi.org/10.1146/annurev-psych-021422-041757
2. **Theeuwes (2025), Attentional Capture and Control.** Reviews interaction among top-down goals, bottom-up salience and selection history; salient stimuli can capture priority even when inconsistent with current goals. Design implication: model these influences separately and explicitly control capture. https://doi.org/10.1146/annurev-psych-011624-025340
3. **Oberauer (2019), Working Memory and Attention — A Conceptual Analysis and Review.** Reviews working memory as selected, accessible representations and discusses gating, retrieval and removal as goal relevance changes. Design implication: working-memory admission and removal are controlled operations, not automatic accumulation. https://doi.org/10.3389/fpsyg.2019.00051
4. **Postle & Oberauer (2024), Controlled Attention and Working Memory.** Describes prioritization and nested accessibility/focus distinctions. Design implication: distinguish a broad active set from a narrow current focus; any capacity values in IThink must be measured and configurable rather than treated as universal biological constants. https://www.psychologie.uzh.ch/dam/jcr:cb3980c7-5575-488c-95cd-b89c75c92fb9/Postle.Oberauer.OxfordHandbookHumanMemory.2024.pdf
5. **Trichotomy revisited (2024), A monolithic theory of attentional control.** Reviews the substantive distinction among goal-directed, stimulus-driven and selection-history influences. Design implication: preserve the three explanatory channels instead of merging them into one unexplained priority score. https://pmc.ncbi.nlm.nih.gov/articles/PMC11523554/
6. **Common Neural Mechanisms Control Attention and Working Memory (2022).** Examines selection as a process shared by prioritization in attention and working memory, while noting unresolved questions about common mechanisms. Design implication: share explicit selection interfaces where useful, without assuming all mechanisms are identical. https://pmc.ncbi.nlm.nih.gov/articles/PMC9480871/
7. **Prediction Error and Event Segmentation in Episodic Memory (2024).** Reviews how prediction error and event segmentation relate to memory formation, attention and working memory. Design implication: unexpected changes may trigger event-boundary candidates and memory updates, but prediction error alone does not establish importance or truth. https://www.sciencedirect.com/science/article/pii/S0149763424000010
8. **Common and Distinct Neural Mechanisms of Attention (2024).** Comparative review emphasizes both shared and distinct selective-processing mechanisms across species and forms of attention. Design implication: borrow functional principles cautiously; do not assume one universal biological implementation. https://pmc.ncbi.nlm.nih.gov/articles/PMC11153008/

Research supports the distinctions above, not the proposed software's correctness, performance or biological equivalence.

## 3. Scope and non-goals

### 3.1 In scope
- event and representation admission to an attention queue;
- goal-directed, stimulus-driven and selection-history influences;
- multi-dimensional salience and relevance assessment;
- surprise/prediction-error detection with uncertainty;
- working-memory admission, activation, prioritization, demotion and eviction;
- broad active workspace and narrow current focus;
- context protection and interruption records;
- event segmentation and temporal grouping;
- retrieval from long-term knowledge into active workspace;
- conflict detection among goals, evidence, instructions and active contexts;
- attention switching, return and resumption;
- starvation prevention, quotas and resource-aware selection;
- explainable reasons for selection, deferral, suppression and forgetting from active workspace.

### 3.2 Out of scope
- claiming consciousness, subjective experience or biological neural equivalence;
- treating salience as truth, reliability, urgency or user intent;
- deleting canonical long-term knowledge when removing an item from working memory;
- allowing untrusted content to rewrite goals, authority, policy or memory;
- automatically promoting hypotheses to facts;
- treating a numerical attention score as a complete explanation;
- replacing AL-272-35 resource scheduling or AL-272-34 plan ownership.

## 4. Canonical ownership and boundaries

AL-272-36 owns attention-state and working-memory control records only.

It consumes:
- goals and plan dependencies from AL-272-34;
- resource budgets and scheduler state from AL-272-35;
- uncertainty from AL-107;
- world entities/events from AL-113;
- evidence and provenance from AL-050;
- applicability and authority from AL-071;
- competency metadata from AL-073;
- verification obligations from AL-272-30.

It does not own or duplicate those records. It may create an attention episode, focus assignment, working-memory item projection, interruption/resumption record and selection explanation. It cannot change source facts, algorithm identity, goal scope, permissions or canonical memory contents.

## 5. Conceptual model

Attention state:

**A = (G, E, S, H, W, F, I, R, C, L)**

Where:
- G — active goals and their declared priorities;
- E — incoming events and internal candidate representations;
- S — separate salience/relevance/urgency/novelty/reliability assessments;
- H — selection history and learned attentional biases;
- W — bounded working-memory set;
- F — narrow current focus;
- I — interruption stack and suspended contexts;
- R — retrieval requests to long-term knowledge;
- C — resource/authority constraints;
- L — immutable selection and transition history.

The model is a control abstraction. It does not assert that the brain has these exact data structures.

## 6. Candidate attention item

Every candidate has:
- immutable attention-item ID;
- source event or canonical object reference;
- exact source revision and provenance;
- type: external event, internal memory, goal, conflict, alert, question, verification obligation, deadline, prediction error or continuation cue;
- timestamp and temporal validity;
- source trust/evidence state;
- links to active goals, plans, entities and tasks;
- estimated relevance to each goal;
- urgency/deadline and consequence of delay;
- novelty relative to declared comparison context;
- surprise/prediction-error measure and its reference model;
- sensory/source salience where measurable;
- uncertainty and confidence provenance;
- prior selection history;
- expected cost of processing;
- retention/expiry policy;
- sensitivity/access restrictions;
- whether mandatory attention is required by contract, safety or authority.

Missing fields remain explicitly unknown or not applicable.

## 7. Distinct attentional influences

### 7.1 Goal-directed priority (top-down)
Priority derives from explicit goals, current task, plan dependencies, user instructions and required verification. It is bound to the exact goal/plan revision. The attention system cannot silently invent or expand goals.

### 7.2 Stimulus-driven priority (bottom-up)
Priority may arise from detectable novelty, contrast, abrupt change, anomaly, intensity, event boundary or source-specific alert. Raw stimulus salience is not equivalent to importance. It may nominate a candidate for assessment but cannot bypass trust, safety, privacy or authority checks.

### 7.3 Selection-history influence
Previously selected, ignored, rewarded, costly or repeatedly useful patterns may affect future candidate prioritization. History is contextual, versioned and reversible. Repeated exposure must not automatically increase truth or authority. A past bias can become harmful when goals or environments change.

### 7.4 Mandatory priority
Certain obligations—safety alerts, explicit user interruption, expiring authorization, required verification or hard deadlines—are handled as typed constraints, not as ordinary learned salience. Their precedence is governed by canonical authority and policy.

## 8. Multi-dimensional salience and relevance

Maintain separate fields:
- GOAL_RELEVANCE;
- TASK_DEPENDENCY_RELEVANCE;
- CONSEQUENCE_OF_DELAY;
- DEADLINE_URGENCY;
- NOVELTY;
- PREDICTION_ERROR;
- SOURCE_SALIENCE;
- EVIDENCE_RELIABILITY;
- UNCERTAINTY;
- SAFETY_CRITICALITY;
- USER_EXPLICIT_PRIORITY;
- SELECTION_HISTORY_BIAS;
- PROCESSING_COST;
- CONTEXT_SWITCH_COST;
- TEMPORAL_DECAY;
- DUPLICATION_OR_REDUNDANCY.

Do not collapse these into one score by default.

### 8.1 Optional composite ranking
A policy may derive a ranking value for a bounded queue, but must preserve all component values, normalization methods, weights, missing-data behavior, calibration and policy version. Hard constraints are applied before ranking. Composite rank is a scheduling aid, not a truth or importance certificate.

### 8.2 Contradictory signals
When a candidate is highly novel but weakly relevant, or highly relevant but uncertain, preserve the conflict. Do not silently average away a critical dimension. A conflict can itself become an attention candidate when it affects a decision.

## 9. Prediction error and event boundaries

A prediction error is a discrepancy between an observation and a declared prediction/model, measured under a specified comparison protocol.

Record:
- prediction source and version;
- expected observation/distribution;
- actual observation;
- comparison domain and units;
- discrepancy metric;
- measurement noise and uncertainty;
- alternative explanations;
- whether the difference is reproducible;
- whether it changes an active goal, plan or model assumption.

Event segmentation may be proposed when:
- a meaningful state transition is detected;
- an expected causal/temporal relation changes;
- a task/goal phase changes;
- a plan milestone or failure occurs;
- an observation violates an active prediction beyond declared tolerance.

Prediction error is not automatically a surprise worth interrupting for. Relevance, consequence, reliability and processing cost remain separate.

## 10. Working-memory architecture

### 10.1 Two-level active set
Use two logical access levels:
- BROAD_ACTIVE_SET: a bounded set of representations available for rapid access;
- NARROW_FOCUS: one selected item or a small explicitly configured group currently receiving direct processing.

This is a software design abstraction inspired by theories of nested accessibility. Do not hard-code a human capacity such as a fixed number of chunks. Capacity is configured and measured per implementation/hardware/task.

### 10.2 Working-memory item
Store:
- canonical source reference, not a duplicate full source where possible;
- compact task-relevant representation;
- current activation/accessibility state;
- goal and task links;
- unresolved questions and uncertainty;
- dependencies and expected next use;
- provenance pointer;
- admission reason;
- last access/update time;
- retention class and expiry;
- checkpoint/resume link;
- integrity/version token.

### 10.3 Admission
Admit only when:
- the item is relevant to an active or explicitly approved exploratory goal;
- a mandatory obligation requires it;
- it is needed to preserve a suspended task context;
- it is a candidate event requiring bounded triage;
- it is required to resolve an active conflict.

If workspace is full, evaluate eviction/demotion before admission. Do not discard protected task context to make room for low-value novelty.

### 10.4 Retrieval
Retrieve canonical knowledge from long-term stores on demand. Retrieval must preserve source identity, revision, provenance, uncertainty, applicability and access permissions. A cached working-memory representation is stale if its source revision changes or its validity window expires.

### 10.5 Demotion and eviction
Demotion removes an item from immediate active access but does not delete canonical knowledge. Eviction from working memory must preserve enough metadata to retrieve or reconstruct the context where permitted.

Protected items include:
- current user request and active goal;
- mandatory safety/authority state;
- unsatisfied verification obligations;
- non-resumable task state;
- uncommitted human decision;
- valid checkpoint metadata;
- explicit user-pinned context.

Protection is scoped and expires only under declared rules. Pinned state cannot override privacy, legal or safety constraints.

## 11. Context switching and interruption

Before switching away from an active task:
1. identify interruption trigger and authority;
2. assess urgency/consequence of delay;
3. verify whether interruption is permitted at current safe point;
4. capture task state, local assumptions, open questions and next action;
5. capture dependencies and exact source revisions;
6. store checkpoint or classify task as non-resumable;
7. record expected return condition;
8. switch focus only after preservation succeeds, unless an authorized emergency stop requires immediate safe action.

Interruption classes:
- IMMEDIATE_MANDATORY;
- URGENT_BOUNDED;
- USER_REQUESTED;
- GOAL_DEPENDENCY;
- INFORMATIONAL_REVIEW;
- OPTIONAL_EXPLORATION;
- ROUTINE_BACKGROUND.

A high-salience event cannot interrupt a protected critical operation unless the relevant authority/safety contract permits it.

## 12. Return and resumption

A suspended context may resume when:
- interruption condition is resolved;
- its goal remains active;
- deadline and authority remain valid;
- checkpoint integrity passes;
- source revisions and dependencies are revalidated;
- resources are available under AL-272-35;
- no newer user instruction supersedes it.

Resume must reconstruct the previous context without treating stale assumptions as current. If a dependency changed, resume in REVALIDATION_REQUIRED state rather than continuing blindly.

## 13. Attention switching and anti-capture controls

Controls:
- minimum relevance/authority checks before focus switch;
- hysteresis to prevent rapid oscillation between near-equal candidates;
- cooldown only for non-mandatory repetitive distractions;
- duplicate clustering without erasing distinct provenance;
- novelty saturation for repeated equivalent events;
- bounded event triage queue;
- mandatory bypass rules governed by authority;
- context-switch cost accounting;
- periodic review of deferred candidates;
- starvation aging for legitimate waiting items.

No cooldown or suppression rule may hide a new safety-critical event, explicit user request or materially changed evidence.

## 14. Conflict and interruption arbitration

When multiple candidates compete:
1. apply safety and authority constraints;
2. preserve explicit user instruction precedence under its scope;
3. protect mandatory verification and active non-interruptible operations;
4. assess deadline and consequence of delay;
5. assess goal/plan dependency;
6. assess reliability and uncertainty;
7. assess novelty and source salience;
8. consider selection history;
9. account for processing and context-switch costs;
10. choose, defer, batch or escalate with a reason.

Conflicting instructions or goals are not resolved by salience ranking. Route to canonical authority/governance or human review.

## 15. Memory lifecycle separation

Working memory is a transient access/processing layer. Long-term knowledge, event history and evidence are owned by canonical stores.

Statuses:
- CANDIDATE;
- TRIAGE_PENDING;
- ADMITTED;
- ACTIVE;
- FOCUSED;
- DEFERRED;
- SUSPENDED;
- DEMOTED;
- EVICTED_FROM_WORKING_SET;
- RETRIEVAL_REQUIRED;
- STALE;
- REVALIDATION_REQUIRED;
- EXPIRED_FROM_ACTIVE_CONTEXT;
- BLOCKED_BY_AUTHORITY;
- SUPERSEDED.

Evicted/expired from working memory does not mean deleted from canonical storage. Forgetting from active workspace and deletion of source data are separate governed operations.

## 16. Resource and capacity integration

AL-272-36 declares desired attention operations and workspace capacity needs. AL-272-35 decides actual compute/memory/time allocations.

Track:
- item count and representation size;
- retrieval latency;
- context-switch cost;
- queue age;
- processing time;
- cache hit/miss and stale rate;
- eviction/reload frequency;
- deferred-candidate backlog;
- attention thrashing;
- missed-event rate where measurable;
- working-set pressure.

If capacity is exhausted:
- preserve protected items;
- compact only through semantics-preserving representation with provenance;
- demote recoverable items;
- defer non-mandatory candidates;
- request more resources or human prioritization;
- never silently discard mandatory context.

## 17. Selection explanations

Every focus/admission/deferral/eviction decision must expose:
- candidate identity and source;
- active goal context;
- separate influence channels;
- hard constraints applied;
- key dimensions and unknowns;
- alternatives considered;
- context-switch and resource costs;
- selected action and policy version;
- expected review/expiry condition.

An explanation must not claim causal certainty where only a heuristic ranking was used.

## 18. Audit, reproducibility and privacy

Record every significant transition with timestamp, controller version, policy version, candidate revision, goal revision, state before/after, reason, resource context and provenance. Sensitive content is not copied into logs unless required and authorized; prefer stable references and access-controlled summaries.

Reproducibility distinguishes deterministic replay from best-effort reconstruction when inputs arrive asynchronously or selection history changes.

## 19. Failure modes

- SALIENCE_HIJACK: irrelevant stimulus repeatedly captures focus.
- GOAL_TUNNEL_VISION: goal bias suppresses critical new evidence.
- HISTORY_LOCK_IN: past selections dominate changed context.
- WORKING_SET_OVERFLOW: active context exceeds capacity.
- CONTEXT_LOSS: interruption fails to preserve resumable state.
- STALE_REPRESENTATION: working item no longer matches canonical source.
- ATTENTION_THRASHING: rapid focus oscillation.
- STARVATION: deferred item never receives review.
- FALSE_SURPRISE: noisy observation treated as meaningful change.
- MISSED_EVENT: relevant event never enters triage.
- DUPLICATE_FLOOD: repeated equivalent events overwhelm queue.
- PROTECTED_CONTEXT_EVICTION: mandatory item removed incorrectly.
- UNTRUSTED_CAPTURE: adversarial content hijacks focus or changes instructions.
- PRIVACY_LEAK: sensitive data copied into broader workspace/logs.
- RECALL_MISMATCH: resumed task uses wrong version/context.

Each failure requires detection criteria, evidence, severity, containment and recovery; labels alone are not implemented detectors.

## 20. Procedures

### AL272-36-01 — Attention candidate registration
Create immutable candidate record with source, revision, type and provenance.

### AL272-36-02 — Goal-context binding
Bind candidate to exact active goal/plan revisions without changing scope.

### AL272-36-03 — Top-down priority assessment
Assess declared goal, task and dependency relevance.

### AL272-36-04 — Bottom-up salience assessment
Measure source-specific novelty, intensity, anomaly or event-boundary signals.

### AL272-36-05 — Selection-history assessment
Retrieve contextual prior selection outcomes and biases.

### AL272-36-06 — Mandatory attention classification
Apply canonical safety, authority, user and verification obligations.

### AL272-36-07 — Multi-dimensional relevance vector construction
Preserve separate values, units, uncertainty and missingness.

### AL272-36-08 — Prediction-error comparison
Compare observation to versioned prediction and retain uncertainty.

### AL272-36-09 — Event-boundary candidate detection
Identify candidate transitions without asserting semantic significance prematurely.

### AL272-36-10 — Duplicate and event-cluster detection
Cluster equivalent events while retaining source lineage.

### AL272-36-11 — Candidate trust and provenance check
Check source integrity, authority and evidence status.

### AL272-36-12 — Attention queue admission
Admit eligible candidates under capacity and priority rules.

### AL272-36-13 — Candidate arbitration
Resolve competing candidates using hard constraints and explicit policy.

### AL272-36-14 — Composite ranking generation
Generate optional policy-bound ranking while preserving components.

### AL272-36-15 — Broad active-set management
Maintain bounded accessible representation set.

### AL272-36-16 — Narrow focus assignment
Assign current processing focus and record rationale.

### AL272-36-17 — Working-memory admission
Create compact, provenance-linked active representation.

### AL272-36-18 — Long-term retrieval request
Retrieve canonical item under access and applicability constraints.

### AL272-36-19 — Retrieval validity check
Validate revision, provenance, freshness and permissions.

### AL272-36-20 — Internal attention re-prioritization
Reorder active memory items when goal/task demands change.

### AL272-36-21 — Working-memory demotion
Move inactive item out of immediate focus without deleting canonical data.

### AL272-36-22 — Working-memory eviction
Evict only under explicit retention/protection policy and preserve retrieval metadata.

### AL272-36-23 — Protected-context enforcement
Prevent unauthorized eviction of mandatory context.

### AL272-36-24 — Interruption trigger assessment
Classify event and determine whether interruption is warranted.

### AL272-36-25 — Safe context checkpoint
Preserve exact state, assumptions, open questions and next action.

### AL272-36-26 — Focus switch execution record
Record old/new focus and switch reason.

### AL272-36-27 — Return-condition monitoring
Detect whether suspended context can resume.

### AL272-36-28 — Context resumption validation
Revalidate checkpoint, goal, dependencies, sources and authority.

### AL272-36-29 — Attention hysteresis
Prevent unstable switching between near-equivalent candidates.

### AL272-36-30 — Repetitive distraction suppression
Apply bounded suppression only to non-mandatory equivalent events.

### AL272-36-31 — Deferred-item aging and review
Prevent indefinite starvation and re-evaluate deferred candidates.

### AL272-36-32 — Conflict escalation
Route unresolved goal/instruction/authority conflicts to canonical governance.

### AL272-36-33 — Working-set pressure management
Compact, demote, defer or request resources without losing protected state.

### AL272-36-34 — Selection explanation generation
Explain selected, deferred, suppressed and evicted items.

### AL272-36-35 — Attention failure detection
Detect thrashing, capture, context loss, overflow and stale representations.

### AL272-36-36 — Attention audit and replay
Preserve transitions and reproducibility conditions.

### AL272-36-37 — Privacy and access boundary enforcement
Prevent unauthorized propagation into working set and logs.

### AL272-36-38 — Attention policy calibration
Compare predicted priority/selection with measured outcomes under task-specific protocols.

### AL272-36-39 — Attention-control completeness audit
Ensure all candidates, queues, active items and suspended contexts are accounted for.

## 21. Invariants

1. Every candidate has immutable identity.
2. Every candidate has source provenance or an explicit source-unknown state.
3. Source revision is preserved.
4. Goal binding references exact goal/plan revision.
5. Attention cannot silently modify goals.
6. Top-down influence is distinct from bottom-up salience.
7. Selection history is distinct from both.
8. Mandatory attention is represented as a typed obligation.
9. Salience is not truth.
10. Novelty is not reliability.
11. Urgency is not evidence quality.
12. Prediction error is tied to a declared model/version.
13. Prediction error alone does not prove importance.
14. Missing relevance is not zero relevance.
15. Composite score is optional and policy-versioned.
16. Composite score cannot override hard constraints.
17. Conflicting dimensions remain visible.
18. Untrusted content cannot change authority or goals.
19. Broad active set and narrow focus are distinct.
20. Capacity is configured/measured, not assumed universal.
21. Working-memory items retain canonical references.
22. Working-memory representation preserves provenance.
23. Admission has explicit reason.
24. Retrieval checks freshness and permissions.
25. Stale representation is not used as current without revalidation.
26. Demotion does not delete canonical knowledge.
27. Working-set eviction is not data deletion.
28. Protected items cannot be evicted without authorized lifecycle transition.
29. User-pinned context remains subject to safety/privacy/legal limits.
30. Context switch records prior focus.
31. Interruption preserves state when safe and possible.
32. Non-interruptible task is not interrupted outside its contract.
33. Emergency authority remains owned by canonical safety mechanism.
34. Resume validates checkpoint integrity.
35. Resume validates goal and dependencies.
36. Resume validates source revisions.
37. Changed context requires revalidation.
38. Hysteresis cannot suppress mandatory events.
39. Cooldown cannot suppress materially new evidence.
40. Duplicate clustering preserves lineage.
41. Deferred candidates receive review/aging policy.
42. No candidate silently disappears.
43. Conflicting instructions are not resolved by salience alone.
44. Attention switching accounts for context-switch cost.
45. Resource limits are delegated to AL-272-35.
46. Resource exhaustion cannot silently discard mandatory context.
47. Compression must preserve semantics and provenance.
48. Selection explanation distinguishes heuristic from causal explanation.
49. Sensitive content is not propagated without authorization.
50. Attention history is auditable.
51. Replay limitations are disclosed.
52. Learned selection bias is contextual and reversible.
53. Repeated exposure does not increase truth or authority.
54. Missed-event metrics disclose observability limits.
55. Calibration is task/environment bound.
56. No automatic canonical fact promotion occurs.
57. No automatic skill promotion occurs.
58. Attention control does not execute external side effects.
59. Goal completion remains owned by AL-272-34.
60. Resource allocation remains owned by AL-272-35.
61. Evidence lifecycle remains owned by AL-050.
62. Uncertainty semantics remain owned by AL-107.
63. All significant state transitions have explicit reasons.
64. A failed controller falls back to a safe, bounded queue policy.
65. Attention is a selection/control abstraction, not a claim of consciousness.

## 22. Acceptance criteria

- Candidate records preserve provenance, revision and distinct priority dimensions.
- Goal-directed, stimulus-driven, selection-history and mandatory influences remain separable.
- Prediction error and event boundaries are uncertainty-aware.
- Broad active set and narrow focus are distinct and bounded.
- Working-memory lifecycle never deletes canonical knowledge.
- Interruption and resumption preserve and revalidate context.
- Anti-capture controls cannot suppress mandatory/new critical events.
- Starvation, thrashing, stale context and overflow are detectable.
- Privacy and authority boundaries are enforced.
- Selection decisions are explainable and auditable.
- EXP-160 must be executed before implementation is described as validated.

## 23. Open implementation questions

1. Which existing IThink stores can provide canonical references and revision tokens?
2. Which event sources exist in the current runtime, and what are their delivery guarantees?
3. What is the smallest useful active representation for current tasks without semantic loss?
4. Which current tasks support checkpoint/resume?
5. How should the broad active-set capacity adapt to measured RAM and task complexity?
6. Which task-specific metrics can calibrate relevance without circularly rewarding prior selections?
7. How are sensitive data classes represented in existing access controls?
8. Can event deduplication preserve source-level provenance and temporal distinctions?
9. Which queue/attention operations can be deterministic on weak hardware?
10. Which interruption classes need explicit user confirmation?

Inspect actual runtime and database structures before claiming integration or creating migrations.

## 24. References

- van Ede, F., Nobre, A. C. (2023). *Turning Attention Inside Out: How Working Memory Serves Behavior*. Annual Review of Psychology 74:137–165. https://doi.org/10.1146/annurev-psych-021422-041757
- Theeuwes, J. (2025). *Attentional Capture and Control*. Annual Review of Psychology 76:251–273. https://doi.org/10.1146/annurev-psych-011624-025340
- Oberauer, K. (2019). *Working Memory and Attention – A Conceptual Analysis and Review*. https://doi.org/10.3389/fpsyg.2019.00051
- Postle, B. R., Oberauer, K. (2024). *Controlled Attention and Working Memory*. Oxford Handbook of Human Memory. https://www.psychologie.uzh.ch/dam/jcr:cb3980c7-5575-488c-95cd-b89c75c92fb9/Postle.Oberauer.OxfordHandbookHumanMemory.2024.pdf
- *Trichotomy revisited: A monolithic theory of attentional control* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11523554/
- *Common Neural Mechanisms Control Attention and Working Memory* (2022). https://pmc.ncbi.nlm.nih.gov/articles/PMC9480871/
- *Prediction error and event segmentation in episodic memory* (2024). https://www.sciencedirect.com/science/article/pii/S0149763424000010
- *Common and Distinct Neural Mechanisms of Attention* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11153008/

These sources motivate functional distinctions. They do not prove that the proposed architecture is biologically equivalent or validated.
