# AL-AR04-272-54 — Event Segmentation, Temporal Structure, Event Understanding and Continuous Situation Modeling

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability that transforms continuous, incomplete, asynchronous observations and state changes into explicit, revisable hypotheses about events, event phases, temporal relations, ongoing processes and evolving situations.

The capability must:
- detect candidate event boundaries without assuming every change starts a new event;
- represent events as temporally extended processes with participants, roles, conditions, state transitions and outcomes;
- distinguish an event occurrence from an event report, observation, marker, prediction or interpretation;
- maintain situation models across multiple temporal scales;
- represent concurrent, overlapping, nested, interrupted, resumed, aborted and repeated processes;
- connect event hypotheses to object identity and continuity from AL-272-53;
- connect event participants and spatial relations to AL-113 and AL-272-51;
- connect sensor evidence to AL-272-52 and provenance to AL-050;
- preserve uncertainty, missing evidence, contradictions and competing explanations;
- update situation understanding incrementally without rewriting historical evidence;
- generate explanations and predictions only within declared assumptions and authority.

The system must never equate:
- timestamp with event;
- event marker with event process;
- change point with meaningful event boundary;
- prediction error with proof of a new event;
- temporal succession with causation;
- process template with actual process occurrence;
- expected step with completed step;
- absence of a log entry with absence of an event;
- event completion with goal success;
- a narrative summary with the underlying evidence.

## 2. Research basis and evidence limits

### 2.1 Event perception and event memory
Bailey and Smith (2024), *Event perception and event memory in real-world experience*, review how people perceive continuous experience as interconnected actions organized in time, and how event perception organizes memory for naturalistic experience.
- https://www.nature.com/articles/s44159-024-00367-0

DuBrow (2024), *Events and Boundaries*, reviews event segmentation theory: ongoing experience is associated with periods of relative predictability punctuated by transitions between stable states; boundary processing interacts with memory, replay, working memory and ongoing prediction.
- https://doi.org/10.1093/oxfordhb/9780190917982.013.18

Design implication: event segmentation should combine changes in external state, action structure, goals, context and prediction, and must preserve uncertainty about boundaries.

### 2.2 Prediction error and event segmentation
A 2024 review examines the relation between prediction error, event segmentation, attention, working memory and episodic memory. It emphasizes that the mechanisms and their overlap remain an active research topic.
- https://pubmed.ncbi.nlm.nih.gov/38184184/

Basgol, Ayhan and Ugur (2024), *Predictive event segmentation and representation with neural networks: A self-supervised model assessed by psychological experiments*, presents a computational model connecting prediction and event segmentation.
- https://doi.org/10.1016/j.cogsys.2023.101167

Design implication: prediction error is one boundary cue, not a universal boundary detector. The architecture must distinguish measurement noise, model mismatch, environmental change, task transition and meaningful event boundary.

### 2.3 Internal and external boundary cues
A review on internal and external determinants of event segmentation discusses changes in environment as well as goal, motivational and affective states.
- https://pubmed.ncbi.nlm.nih.gov/37698807/

Design implication: event boundaries may arise from changes in actors' goals, task phase or process state even when the visible scene changes little. These internal-state claims require explicit evidence and must not be inferred from appearance alone.

### 2.4 Event representations and hierarchical timescales
The MIT Press Encyclopedia entry *Event Cognition* summarizes evidence that event models represent current situations, relationships among objects and actions, and temporal/spatial structure. Event boundaries update active event models; event structures may be hierarchically nested across temporal scales.
- https://oecs.mit.edu/pub/p8g1rykx/

A review, *More than a moment: What does it mean to call something an event?*, notes that there is no universally agreed definition of an event and that event theories differ in what they explain.
- https://pubmed.ncbi.nlm.nih.gov/37407794/

Design implication: IThink must define operational event types and boundaries for each domain rather than claiming a universal philosophical definition.

### 2.5 Process mining and event lifecycle
Process-mining literature distinguishes event records from activity instances and represents lifecycle transitions such as schedule, assign, start, suspend, resume, abort and complete. Event logs need explicit activity references to connect lifecycle records to the same activity instance; heuristics are otherwise required.
- van der Aalst, *Process Mining: A 360 Degree Overview*: https://link.springer.com/chapter/10.1007/978-3-031-08848-3_1
- Partial-order-based process mining survey: https://link.springer.com/article/10.1007/s10115-022-01777-3
- Event-log extraction guidelines: https://research.tue.nl/files/3972633/355574242355225.pdf

Design implication: represent event instances, lifecycle phases, correlation identifiers, concurrency and partial ordering explicitly. A process log is evidence about recorded operations, not automatically a complete or true account of the physical process.

### 2.6 Neuroscience analogy boundary
Biological event segmentation and memory findings motivate hypotheses about temporal organization, boundary detection, working-memory updating and event replay. They do not prove that the proposed software architecture reproduces human cognition, nor establish consciousness or subjective experience.

## 3. Scope and non-goals

### In scope
- continuous observation stream segmentation;
- event boundary candidate detection and revision;
- atomic event markers versus temporally extended event processes;
- event instance identity and participant roles;
- event phase and lifecycle state;
- nested, concurrent and overlapping events;
- temporal interval and partial-order reasoning;
- situation models and situation transitions;
- goal/task/context state changes as event cues;
- prediction-based boundary proposals;
- causal and non-causal event relations;
- process instance tracking and conformance hypotheses;
- event interruption, resumption, abort and completion;
- event outcome and postcondition verification;
- event memory and provenance links;
- event reconstruction and replay;
- multi-timescale situation summaries;
- ambiguity, missingness and contradiction management;
- domain-specific event schemas and applicability profiles.

### Out of scope
- replacing AL-050 provenance;
- replacing AL-113 world model;
- replacing AL-131 hypothesis lifecycle;
- replacing AL-272-50 episodic/semantic/procedural memory;
- replacing AL-272-51 spatial memory;
- replacing AL-272-52 sensorimotor integration;
- replacing AL-272-53 object identity and tracking;
- replacing AL-272-37 prediction or AL-272-38 causal reasoning;
- asserting that every observation stream has one objectively correct segmentation;
- forcing all events into a single universal ontology;
- treating process templates as actual execution evidence;
- autonomously executing tasks, controlling machinery or changing human goals;
- autonomously promoting inferred events into canonical world facts.

## 4. Canonical ownership and integration

| Concern | Canonical owner |
|---|---|
| World entities and situation facts | AL-113 |
| Evidence provenance and source lineage | AL-050 |
| Uncertainty | AL-107 |
| Prediction and prediction-error evaluation | AL-272-37 |
| Causal relations and interventions | AL-272-38 |
| Hypothesis lifecycle | AL-131 |
| Discrepancy diagnosis | AL-130 |
| Attention and working context | AL-272-36 |
| Planning and goal hierarchy | AL-272-34 |
| Metareasoning/resource allocation | AL-272-35 |
| Episodic/semantic/procedural memory | AL-272-50 |
| Spatial and temporal-spatial relations | AL-272-51 |
| Sensorimotor observations/actions | AL-272-52 |
| Object identity and temporal tracking | AL-272-53 |
| Knowledge graph projection | AL-272-41 |
| Information acquisition | AL-272-49 |
| Runtime orchestration | AL-028 |
| Safe-stop/emergency authority | AL-089 |

AL-272-54 owns event segmentation, event-instance/lifecycle contracts and situation-model update logic. It does not own the canonical entities, source records, memory database, process execution engine or physical actuation.

## 5. Core conceptual model

### 5.1 Observation
A source-bound input from AL-272-52 or another authorized source. It may be a sensor sample, detection, human report, system log, measurement, state assertion or derived observation.

### 5.2 Event marker
A time-stamped or interval-bounded marker indicating a candidate onset, offset, phase transition, interruption, resumption or other event-related point. A marker is not the event process itself.

### 5.3 Event process
A temporally extended occurrence or hypothesized occurrence with participants, roles, temporal extent, phases, conditions, state changes and possible outcomes.

### 5.4 Event instance
A unique candidate occurrence of an event type in a particular context. Two occurrences of the same event type are distinct instances.

### 5.5 Event type/schema
A domain-scoped description of an event's possible participants, roles, preconditions, phases, effects, constraints and verification obligations. A schema is not evidence that an instance occurred.

### 5.6 Activity/process instance
A linked collection of event markers and phase transitions that represent one activity/process occurrence. Explicit instance identity is required; heuristic correlation remains a hypothesis.

### 5.7 Situation
A temporally bounded or ongoing configuration of entities, relations, processes, goals, constraints and context. A situation may contain multiple concurrent events and may persist while some events begin or end.

### 5.8 Situation model
A versioned, evidence-linked projection of the current hypothesized situation. It includes observed facts, inferred states, assumptions, predictions, unresolved conflicts and unknowns.

### 5.9 Event boundary
A candidate transition at which the current event model may need to be updated, split, merged, refined or retained. Boundaries may be uncertain, gradual, overlapping or observer/task dependent.

### 5.10 Event narrative
A human-readable explanation generated from structured event/situation records. It is a derived view and never replaces underlying records or evidence.

## 6. Event representation contract

Every event candidate should define, where applicable:
- event instance ID and version;
- event type and schema version;
- source observation references;
- actor/agent/participant candidates;
- participant roles;
- object/entity candidates;
- preconditions and enabling conditions;
- start and end temporal bounds;
- phase transitions;
- spatial context and coordinate frame;
- actions/processes;
- state variables before/during/after;
- expected and observed effects;
- causal hypotheses, if any;
- non-causal temporal relations;
- uncertainty and competing interpretations;
- source provenance;
- event status and lifecycle history;
- completion/abort/suspend evidence;
- postcondition and verification status;
- parent/child event relationships;
- associated situation-model versions;
- applicability and domain constraints.

Fields may be unknown, inapplicable, conflicting or unobserved. Missing values must not be silently filled with defaults that imply certainty.

## 7. Event boundary detection

### 7.1 Boundary cue families
Candidate boundary cues may include:
- abrupt object/entity state change;
- appearance/disappearance or identity change;
- motion/trajectory regime change;
- actor or participant change;
- action transition;
- goal/task change;
- process phase change;
- location/context change;
- tool/machine mode change;
- causal interaction or state transition;
- prediction error or Bayesian surprise;
- temporal gap or sensor interruption;
- linguistic discourse boundary;
- externally recorded workflow transition;
- human boundary annotation.

### 7.2 Boundary evidence
Each cue records:
- source and timestamp/interval;
- measured value and uncertainty;
- expected baseline/model;
- cue-specific detection method;
- threshold and version;
- relevant context and task;
- known confounders;
- alternative explanations;
- confidence/calibration status.

### 7.3 Boundary hypotheses
- BOUNDARY_SUPPORTED;
- BOUNDARY_PLAUSIBLE;
- BOUNDARY_AMBIGUOUS;
- BOUNDARY_REJECTED;
- BOUNDARY_PENDING;
- BOUNDARY_UNOBSERVABLE.

A boundary may be localized to an interval rather than an exact timestamp.

### 7.4 No single-cue rule
A prediction error, visual cut, timestamp gap or process-log transition must not independently force a semantic event boundary. Boundary inference combines cue families under explicit domain assumptions.

### 7.5 Gradual transitions
Some events change continuously. Support transition intervals, overlapping event models and gradual state change without forcing an instantaneous boundary.

### 7.6 Boundary revision
New evidence may shift, split, merge or retract a boundary hypothesis. Historical segmentation versions remain available; original observations are immutable.

## 8. Event lifecycle and phases

### 8.1 Lifecycle states
- PROPOSED;
- SCHEDULED;
- READY;
- START_CANDIDATE;
- ACTIVE;
- SUSPENDED;
- RESUMED;
- COMPLETION_CANDIDATE;
- COMPLETED_VERIFIED;
- COMPLETED_UNVERIFIED;
- ABORTED;
- CANCELLED;
- FAILED;
- EXPIRED;
- UNKNOWN;
- CONFLICTED.

Not every domain uses every state. State transitions require declared transition rules and evidence.

### 8.2 Phase model
An event may contain typed phases such as preparation, approach, contact, execution, waiting, inspection, transfer and closure. Phase schemas are domain-specific and may be nested.

### 8.3 Start semantics
Start candidate is not the same as confirmed start. A schedule or command does not prove execution began.

### 8.4 Completion semantics
Completion candidate is not verified completion. Completion must be evaluated against event-specific termination and postcondition criteria.

### 8.5 Suspension and resumption
Suspension preserves the same activity instance only if evidence and process semantics support continuity. A restart may be a new instance. Resumption must link to the original instance with explicit evidence.

### 8.6 Abort, cancellation and failure
Abort, cancellation and failure are distinct:
- abort: execution stopped before normal completion;
- cancellation: authorized withdrawal before or during execution;
- failure: declared outcome or constraint violation;
- unknown: evidence cannot discriminate.
These states must not be collapsed into generic "not completed".

### 8.7 Repeated events
Repeated event type does not imply same event instance. Each instance has unique identity and lineage.

## 9. Temporal structure and relations

### 9.1 Time model
Preserve:
- event occurrence time;
- observed/captured time;
- source clock;
- ingestion time;
- processing time;
- decision time;
- valid-time interval;
- uncertainty bounds;
- clock synchronization and drift information.

### 9.2 Interval relations
Support domain-appropriate interval relations, including before, after, meets, overlaps, starts, during, finishes and equals, while preserving uncertain interval endpoints.

### 9.3 Partial order
Events may be concurrent or unordered when evidence cannot determine sequence. Do not force a total order.

### 9.4 Causal versus temporal relations
"After" is not "because of". Causal links route through AL-272-38 and require explicit causal assumptions and evidence.

### 9.5 Duration
Duration may be measured, bounded, estimated or unknown. A missing end marker does not imply infinite duration or completion.

### 9.6 Clock and logging errors
Clock drift, buffering, batching, out-of-order arrival, duplicated records and missing records must be modeled separately from event occurrence.

### 9.7 Event correlation
Correlate markers to event instances using explicit IDs where available. Heuristic correlation must preserve candidate links, ambiguity and rationale.

## 10. Hierarchical event and situation models

### 10.1 Nested temporal scales
Represent fine-grained actions, task-level events, process episodes and broader situations as linked levels. Parent events contain child event instances through explicit relations.

### 10.2 Composition
A composite event is not merely a textual summary of children. It has its own identity, time interval, conditions, participants, completion semantics and verification obligations.

### 10.3 Overlap and concurrency
Two events may overlap, share participants or occur in parallel. Shared participants do not automatically imply a single composite event.

### 10.4 Situation continuity
A situation can persist across event boundaries. A change in one event does not automatically replace the entire situation model.

### 10.5 Situation transition
A situation transition records which entities, relations, goals, processes or constraints changed and which remained stable.

### 10.6 Incremental update
Update only affected portions of the situation model while preserving dependencies and version lineage. If the change invalidates a broader assumption, trigger controlled recomputation.

### 10.7 Alternative situation hypotheses
Maintain multiple plausible situation models when observations support different interpretations. Do not force one narrative prematurely.

## 11. Process templates, execution and conformance

### 11.1 Process template
A template defines possible activities, dependencies, guards, roles, expected effects, timing constraints and verification criteria. It is not evidence of actual execution.

### 11.2 Process instance
A process instance binds a template revision to a concrete execution context and event-instance lineage.

### 11.3 Conformance states
- CONFORMANT_SUPPORTED;
- DEVIATION_SUPPORTED;
- CONFORMANCE_AMBIGUOUS;
- INSUFFICIENT_LOGGING;
- NOT_APPLICABLE;
- NOT_EVALUATED.

### 11.4 Missing steps
A missing log event may indicate skipped activity, sensor/log failure, delayed record, unmodeled variant or an incorrect process template. Preserve these alternatives.

### 11.5 Unexpected steps
An unmodeled event may be a legitimate process variant, fault, intervention, sensor artifact or new event type candidate. It is not automatically an error.

### 11.6 Process discovery
Discovering a frequent sequence does not prove a causal mechanism or normative procedure. Learned process models remain candidates until reviewed.

### 11.7 Resource/actor attribution
Actor and resource assignments are source-bound. A machine command does not prove a human or robot completed the operation.

## 12. Situation understanding and state transition

### 12.1 Situation snapshot
A snapshot includes:
- entities and identity hypotheses;
- object states and visibility;
- spatial relations;
- active events and phases;
- goals and constraints;
- tools/resources and modes;
- observed, inferred, assumed, predicted and unknown values;
- unresolved conflicts;
- source freshness;
- situation-model version.

### 12.2 State delta
A situation delta records additions, removals, changed attributes, relation changes, event lifecycle changes and uncertainty changes.

### 12.3 Stable context
Preserve stable context across local changes. Do not rebuild all context from the latest observation alone.

### 12.4 Context shift
Detect shifts in environment, task, actor goals, process regime and operating mode. A context shift may invalidate event schemas or predictions.

### 12.5 Situation closure
A situation can be closed only under explicit domain rules. Lack of new observations is not proof that the situation ended.

### 12.6 Situation reopening
New evidence may reopen a previously closed situation or reveal that two apparently separate situations were linked. Corrections preserve historical versions.

## 13. Event memory and reconstruction

### 13.1 Event trace
Store source observations and derived event records through AL-050 and AL-272-50. AL-272-54 does not create a second event database.

### 13.2 Memory encoding
Create event summaries only as derived views with links to exact source events, boundary hypotheses, model versions and unresolved questions.

### 13.3 Reconstruction
Reconstruction distinguishes:
- directly observed event segments;
- inferred event segments;
- interpolated temporal gaps;
- assumed process steps;
- narrative connective material;
- unknown portions.

### 13.4 Replay
Replay is read-only and uses preserved historical inputs, source clocks, schema versions and algorithms. It cannot access live sensors or dispatch actions.

### 13.5 Re-segmentation
A new segmentation model creates a new derived segmentation version. It must not overwrite the historical segmentation that informed a past decision.

## 14. Prediction, causal reasoning and active observation

### 14.1 Predictive event models
Use AL-272-37 to predict possible next states, event phases and boundary candidates. Predictions remain separate from observations.

### 14.2 Causal interpretation
Use AL-272-38 for mechanism and intervention claims. Event sequence alone is insufficient for causal attribution.

### 14.3 Alternative explanations
For a surprising transition, consider sensor error, clock error, unmodeled event, process variant, participant change, context shift, model mismatch and genuine causal event.

### 14.4 Discriminating evidence
Identify observations that could distinguish alternatives. Information gain is estimated only under declared assumptions and routed through AL-272-49.

### 14.5 Active observation
The system may propose a sensor view, status query or human confirmation, but proposals require AL-272-52 authorization and must not activate sensors or perform actions by themselves.

## 15. Failure modes

Explicitly distinguish:
- FALSE_BOUNDARY;
- MISSED_BOUNDARY;
- BOUNDARY_TIME_ERROR;
- EVENT_FRAGMENTATION;
- EVENT_OVERMERGE;
- DUPLICATE_EVENT_INSTANCE;
- EVENT_CORRELATION_ERROR;
- PARTICIPANT_ATTRIBUTION_ERROR;
- ROLE_ASSIGNMENT_ERROR;
- LIFECYCLE_TRANSITION_ERROR;
- FALSE_START;
- FALSE_COMPLETION;
- UNVERIFIED_COMPLETION;
- MISSED_ABORT;
- SUSPENSION_RESUMPTION_LINK_ERROR;
- CLOCK_DRIFT;
- OUT_OF_ORDER_LOG;
- DUPLICATE_LOG_RECORD;
- MISSING_LOG_RECORD;
- SENSOR_GAP;
- PROCESS_TEMPLATE_MISMATCH;
- UNMODELED_PROCESS_VARIANT;
- SITUATION_MODEL_STALENESS;
- SITUATION_OVERWRITE;
- CAUSALITY_INFERRED_FROM_SEQUENCE;
- NARRATIVE_HALLUCINATION;
- HIERARCHY_COMPOSITION_ERROR;
- TEMPORAL_RELATION_CONFLICT;
- UNKNOWN_CAUSE.

Diagnosis routes through AL-130; prediction discrepancy through AL-272-37; causal interpretation through AL-272-38; hypothesis lifecycle through AL-131.

## 16. Procedures

### AL272-54-01 — Observation-stream normalization
Normalize authorized source records while preserving original payload references, source clocks, ordering uncertainty and provenance.

### AL272-54-02 — Event-marker extraction
Extract candidate onset, offset, phase, interruption, resumption and transition markers from observations and state deltas.

### AL272-54-03 — Boundary-cue classification
Classify external, internal-state, goal, action, process, temporal, predictive and linguistic boundary cues.

### AL272-54-04 — Boundary evidence evaluation
Evaluate cue reliability, context, thresholds, confounders and competing explanations.

### AL272-54-05 — Boundary hypothesis generation
Generate supported, plausible, ambiguous, rejected, pending and unobservable boundary hypotheses.

### AL272-54-06 — Boundary interval estimation
Represent uncertain or gradual boundary times as intervals or distributions where justified.

### AL272-54-07 — Boundary split/merge proposal
Propose segmentation split, merge or refinement without rewriting historical evidence.

### AL272-54-08 — Event instance initialization
Create a provisional event-instance identity with schema, context and source lineage.

### AL272-54-09 — Event schema matching
Match observations to domain-scoped event schemas while retaining unmatched and ambiguous candidates.

### AL272-54-10 — Participant and role binding
Associate participant candidates and roles with event instances using source-linked evidence.

### AL272-54-11 — Preconditions and enabling-condition evaluation
Evaluate whether event preconditions are observed, inferred, assumed, violated or unknown.

### AL272-54-12 — Event phase construction
Construct typed event phases and transitions with temporal bounds and evidence.

### AL272-54-13 — Event lifecycle transition
Apply allowed lifecycle transitions and preserve invalid/ambiguous transition attempts for diagnosis.

### AL272-54-14 — Start-candidate evaluation
Distinguish scheduled, commanded, start-candidate and confirmed-active states.

### AL272-54-15 — Completion and postcondition verification
Evaluate completion separately from success and verify declared postconditions.

### AL272-54-16 — Suspension and resumption correlation
Determine whether a resumed activity is the same instance or a new instance, preserving alternatives.

### AL272-54-17 — Abort/cancel/failure discrimination
Classify abnormal termination without collapsing distinct causes or authority states.

### AL272-54-18 — Event-instance correlation
Link markers to activity/event instances using explicit references or governed heuristic hypotheses.

### AL272-54-19 — Temporal interval relation computation
Compute interval relations while preserving endpoint uncertainty and partial ordering.

### AL272-54-20 — Concurrency and overlap detection
Detect overlapping and concurrent events without forcing serial order.

### AL272-54-21 — Hierarchical event composition
Construct parent/child event models with independent identity, semantics and verification obligations.

### AL272-54-22 — Event hierarchy refinement
Split, merge or revise hierarchical event hypotheses while retaining prior versions.

### AL272-54-23 — Situation snapshot construction
Build an evidence-linked snapshot from entity, spatial, event, goal, process and uncertainty projections.

### AL272-54-24 — Situation delta computation
Compute typed changes between situation versions without treating unchanged state as newly observed.

### AL272-54-25 — Situation continuity evaluation
Determine which situation components persist across event boundaries and context changes.

### AL272-54-26 — Situation transition detection
Generate hypotheses about transitions in environment, task, goal, process regime and operating mode.

### AL272-54-27 — Multi-timescale situation modeling
Maintain fine-grained, task-level, process-level and broader situation models with explicit aggregation relations.

### AL272-54-28 — Alternative situation hypothesis maintenance
Preserve competing interpretations and identify discriminating observations.

### AL272-54-29 — Process-template binding
Bind a versioned process template to a concrete process instance without treating the template as execution evidence.

### AL272-54-30 — Process conformance evaluation
Evaluate supported conformance/deviation while accounting for missing logs, variants and source quality.

### AL272-54-31 — Missing/unexpected event diagnosis
Distinguish skipped steps, missing records, delayed logs, unmodeled variants and actual process deviations.

### AL272-54-32 — Actor/resource attribution
Bind actors, tools and resources to event phases with explicit source and confidence.

### AL272-54-33 — Prediction-guided event update
Use AL-272-37 predictions to propose event-boundary and phase updates without treating predictions as observations.

### AL272-54-34 — Causal relation handoff
Route causal mechanism hypotheses to AL-272-38 and preserve temporal-only relations separately.

### AL272-54-35 — Event memory encoding
Create provenance-linked episodic event representations through AL-272-50.

### AL272-54-36 — Event reconstruction and replay
Reconstruct historical event/situation models from immutable evidence and exact versions in read-only mode.

### AL272-54-37 — Active disambiguation proposal
Propose bounded observations to distinguish event or situation hypotheses.

### AL272-54-38 — Event/situation discrepancy diagnosis
Classify segmentation, lifecycle, temporal, process and situation-model errors and route to canonical owners.

### AL272-54-39 — Event/situation canonical projection handoff
Submit evidence-bound event and situation claims to AL-113/AL-272-41 governance without creating a parallel canonical store.

### AL272-54-40 — Event architecture ownership and integrity audit
Verify temporal, event, memory, process and situation responsibilities remain with their canonical owners.

## 17. Invariants

### Event ontology and evidence
1. Observation is distinct from event marker.
2. Event marker is distinct from event process.
3. Event process is distinct from event instance.
4. Event instance is distinct from event type.
5. Event type is distinct from process template.
6. Process template is not execution evidence.
7. Event narrative is a derived view.
8. Narrative never replaces source records.
9. Event instance has scoped identity.
10. Repeated event types may have distinct instances.
11. One event may have multiple participants.
12. One participant may take multiple roles where schema permits.
13. Participant role is event-contextual.
14. Actor attribution is evidence-bound.
15. Object participant identity routes through AL-272-53/AL-113.
16. Event spatial context routes through AL-272-51.
17. Sensor evidence routes through AL-272-52.
18. Provenance routes through AL-050.
19. Uncertainty routes through AL-107.
20. Event records preserve unknown fields.
21. Missing fields are not silently defaulted.
22. Assumptions are explicitly marked.
23. Inferences are distinct from observations.
24. Predictions are distinct from observations.
25. Human reports preserve source attribution.
26. Machine logs preserve source identity.
27. Derived event records bind algorithm version.
28. Derived event records bind schema version.
29. Derived event records bind input references.
30. Event corrections preserve history.
31. Original observations are immutable.
32. Event hypotheses may be rejected.
33. Event hypotheses may remain ambiguous.
34. Event hypotheses may be unobservable.
35. Event confidence is not universal truth.
36. Event occurrence differs from event report.
37. Event report may be delayed.
38. Event record may be duplicated.
39. Event source may be incomplete.
40. Event model applicability is explicit.

### Boundary detection
41. Boundary is a hypothesis before validation.
42. Boundary may be interval-valued.
43. Boundary may be gradual.
44. Boundary may be ambiguous.
45. Boundary may be observer/task dependent.
46. Prediction error alone does not force boundary.
47. Visual cut alone does not force semantic boundary.
48. Timestamp gap alone does not prove boundary.
49. Process log transition alone does not prove physical transition.
50. External state changes are one cue family.
51. Goal changes are a separate cue family.
52. Actor changes are a separate cue family.
53. Action changes are a separate cue family.
54. Process phase changes are a separate cue family.
55. Context changes are a separate cue family.
56. Prediction error is a separate cue family.
57. Sensor interruption is a separate cue family.
58. Cue reliability is evaluated.
59. Cue correlation is considered.
60. Correlated cues are not independent witnesses.
61. Thresholds are versioned.
62. Threshold applicability is declared.
63. Confounders are preserved.
64. Alternative explanations are preserved.
65. Boundary onset and offset may be uncertain.
66. Gradual transition may overlap event models.
67. One event may contain multiple phase transitions.
68. Boundary revision creates a new version.
69. Historical segmentation is retained.
70. Split/merge proposal does not rewrite observations.
71. Boundary detection has resource limits.
72. Boundary detector supports abstention.
73. False boundary is measurable.
74. Missed boundary is measurable.
75. Boundary timing error is measurable.
76. Boundary evaluation accounts for annotation uncertainty.
77. Domain-specific boundary definitions are explicit.
78. No universal event-boundary threshold is assumed.
79. Event segmentation is not equivalent to arbitrary fixed time windows.
80. Event segmentation is not equivalent to sentence segmentation.

### Lifecycle and phase
81. Lifecycle states are domain-scoped.
82. Proposed is distinct from scheduled.
83. Scheduled is distinct from ready.
84. Ready is distinct from active.
85. Start candidate is distinct from confirmed active.
86. Active is distinct from completed.
87. Completion candidate is distinct from verified completion.
88. Completed unverified is distinct from completed verified.
89. Suspended is distinct from aborted.
90. Aborted is distinct from cancelled.
91. Failed is distinct from unknown.
92. Expired is distinct from completed.
93. Lifecycle transition requires declared rule.
94. Lifecycle transition binds evidence.
95. Invalid transition remains diagnosable.
96. Event phases are typed.
97. Phase order is schema-specific.
98. Phases may be nested.
99. Phases may overlap where schema permits.
100. Phase transition has temporal bounds.
101. Start command does not prove execution.
102. Schedule does not prove execution.
103. Resource assignment does not prove start.
104. Start evidence is source-bound.
105. Completion evidence is source-bound.
106. Completion criteria are explicit.
107. Postconditions are distinct from completion marker.
108. Success is distinct from completion.
109. Failed outcome may follow completed execution.
110. Completion verification may remain unknown.
111. Suspension preserves instance only when supported.
112. Resume link is evidence-bound.
113. Restart may create new instance.
114. Abort preserves partial effects.
115. Cancellation has authority semantics.
116. Failure cause may remain unknown.
117. Repeated event type does not imply same instance.
118. Event instance ID is not reused ambiguously.
119. Lifecycle history is append-only.
120. Lifecycle correction preserves prior state.

### Temporal relations
121. Event time is distinct from observation time.
122. Observation time is distinct from ingestion time.
123. Ingestion time is distinct from processing time.
124. Processing time is distinct from decision time.
125. Valid time is explicit.
126. Source clock is explicit.
127. Clock drift is represented.
128. Timestamp uncertainty is represented.
129. Out-of-order arrival preserves source time.
130. Duplicate markers are detectable.
131. Missing markers are not assumed absent events.
132. Interval endpoints may be uncertain.
133. Duration may be measured.
134. Duration may be bounded.
135. Duration may be estimated.
136. Duration may be unknown.
137. Missing end marker does not imply infinite duration.
138. Missing end marker does not imply completion.
139. Before/after relations are temporal, not causal.
140. Temporal succession does not prove causation.
141. Overlap is representable.
142. Meets is representable.
143. During is representable.
144. Starts is representable.
145. Finishes is representable.
146. Equals is representable where supported.
147. Interval relation may be ambiguous.
148. Partial order is preserved.
149. Total order is not forced.
150. Concurrency is representable.
151. Shared participant does not force serial order.
152. Event correlation binds instance references.
153. Heuristic correlation preserves alternatives.
154. Correlation confidence is not identity proof.
155. Temporal constraints are versioned.
156. Clock correction preserves raw timestamps.
157. Event duration is not inferred from unrelated records.
158. Event ordering accounts for clock uncertainty.
159. Event time may be an interval.
160. Timezone and timebase are explicit where relevant.

### Hierarchy and situation models
161. Event hierarchy has explicit parent/child links.
162. Parent event has independent identity.
163. Child event has independent identity.
164. Composite event has its own semantics.
165. Composite event has own completion criteria.
166. Composite event has own verification obligations.
167. Parent interval is consistent with declared child relations.
168. Child events may overlap where permitted.
169. Child events may be concurrent.
170. Hierarchy does not force false serial order.
171. Event nesting is distinct from causal relation.
172. Situation is distinct from event.
173. Situation may contain multiple events.
174. Situation may persist across event boundaries.
175. Event boundary does not automatically close situation.
176. Situation snapshot is versioned.
177. Situation snapshot binds evidence.
178. Situation snapshot preserves unknowns.
179. Situation snapshot distinguishes observed and inferred state.
180. Situation snapshot distinguishes assumed and predicted state.
181. Situation delta is typed.
182. Unchanged state is not treated as newly observed.
183. Situation continuity is evaluated component-wise.
184. Context shift is explicit.
185. Goal change is explicit where evidenced.
186. Process regime change is explicit where evidenced.
187. Operating mode change is explicit where evidenced.
188. Situation update preserves unaffected context.
189. Situation update tracks dependency invalidation.
190. Alternative situation models are allowed.
191. One narrative is not forced.
192. Situation closure requires domain rule.
193. Lack of observation does not prove closure.
194. Situation may be reopened.
195. Reopening preserves historical closure decision.
196. Situation versions are immutable.
197. Situation model does not replace AL-113.
198. Situation model does not create parallel entity registry.
199. Situation summary links underlying events.
200. Situation summary preserves unresolved questions.

### Process and conformance
201. Process template is versioned.
202. Process template has applicability.
203. Process template is not execution evidence.
204. Process instance has unique scoped identity.
205. Process instance binds template revision.
206. Process instance binds event lineage.
207. Activity instance links lifecycle markers.
208. Explicit correlation IDs are preferred.
209. Heuristic correlation remains a hypothesis.
210. Missing log event has multiple explanations.
211. Missing log does not prove skipped activity.
212. Unexpected event has multiple explanations.
213. Unexpected event does not automatically mean process error.
214. Conformance status is explicit.
215. Deviation status is evidence-bound.
216. Insufficient logging is distinct from nonconformance.
217. Not applicable is distinct from not evaluated.
218. Process variant is representable.
219. Process discovery is a candidate model.
220. Frequent sequence does not prove causal mechanism.
221. Process model has data-quality assumptions.
222. Process model has logging assumptions.
223. Process model has event-classifier version.
224. Process model has activity-instance correlation method.
225. Resource attribution is evidence-bound.
226. Actor attribution is evidence-bound.
227. Command record is not completion evidence.
228. Machine status is not automatically process outcome.
229. Process duration accounts for suspension.
230. Waiting time is distinct from execution time.
231. Reassignment is distinct from resume.
232. Withdrawal is distinct from cancellation.
233. Autoskip is distinct from manual skip.
234. Abort is distinct from failure.
235. Process lifecycle preserves all transitions.
236. Process conformance can remain ambiguous.
237. Template mismatch routes to diagnosis.
238. Process schema changes are versioned.
239. Historical conformance binds historical template.
240. Process learning does not mutate canonical procedure automatically.

### Prediction, causality and memory
241. Prediction is distinct from observation.
242. Prediction error is distinct from event boundary.
243. Prediction model is versioned.
244. Prediction applicability is declared.
245. Prediction discrepancy has typed alternatives.
246. Sensor error is distinct from environment change.
247. Model mismatch is distinct from process variant.
248. Goal transition is distinct from sensor anomaly.
249. Causal relation routes through AL-272-38.
250. Temporal order alone does not establish cause.
251. Intervention claim requires authority.
252. Causal assumptions are explicit.
253. Alternative causal explanations are preserved.
254. Event memory routes through AL-272-50.
255. Provenance routes through AL-050.
256. Uncertainty routes through AL-107.
257. Attention routes through AL-272-36.
258. Planning routes through AL-272-34.
259. Metareasoning routes through AL-272-35.
260. Information acquisition routes through AL-272-49.
261. Event summary is derived.
262. Event summary links exact source records.
263. Reconstruction distinguishes observed segments.
264. Reconstruction distinguishes inferred segments.
265. Reconstruction distinguishes interpolated gaps.
266. Reconstruction distinguishes assumptions.
267. Reconstruction marks unknown portions.
268. Replay is read-only.
269. Replay uses historical algorithm versions.
270. Replay preserves historical schema versions.
271. Replay does not access live sensors.
272. Replay does not dispatch actions.
273. New segmentation creates a new derived version.
274. Historical segmentation is not overwritten.
275. Reconstructed narrative does not become source evidence.
276. Repeated summaries do not increase evidence strength.
277. Memory consolidation is governed.
278. Event retention follows policy.
279. Sensitive information access is governed.
280. Deletion/retention semantics route to canonical policy.

### Governance, validation and resources
281. Event claim has source lineage.
282. Event claim has algorithm lineage.
283. Event claim has schema lineage.
284. Event claim has temporal scope.
285. Event claim has applicability scope.
286. Event claim has uncertainty.
287. Event claim may be rejected.
288. Event claim may be superseded.
289. Event claim may remain unresolved.
290. Canonical projection is governed.
291. AL-113 owns canonical world facts.
292. AL-272-41 owns graph construction/projection contracts.
293. No parallel event database is created.
294. No parallel provenance store is created.
295. No parallel episodic memory store is created.
296. No autonomous event promotion occurs.
297. No autonomous process-template approval occurs.
298. No autonomous goal modification occurs.
299. No autonomous machine actuation occurs.
300. No autonomous sensor activation occurs.
301. Human approval is attributable.
302. Silence is not approval.
303. Approval is scope-bound.
304. Approval does not prove event truth.
305. Event decisions are auditable.
306. Event decisions are reproducible where deterministic.
307. Counterexamples are retained.
308. Negative and null outcomes are retained.
309. Contradictions remain visible.
310. Unknown remains distinct from false.
311. Boundary precision is evaluated.
312. Boundary recall is evaluated.
313. Event segmentation metrics are declared.
314. Event classification metrics are distinct.
315. Lifecycle transition metrics are distinct.
316. Temporal relation metrics are distinct.
317. Situation-state accuracy is evaluated.
318. Process conformance metrics are distinct.
319. Calibration is evaluated.
320. Abstention quality is evaluated.
321. Evaluation uses temporal holdouts where required.
322. Sequence leakage is checked.
323. Event identity leakage is checked.
324. Annotation uncertainty is recorded.
325. Domain coverage is declared.
326. Rare event classes are evaluated separately.
327. Concurrent event cases are evaluated separately.
328. Long-duration event cases are evaluated separately.
329. Missing-log cases are evaluated separately.
330. Resource use is bounded.
331. Event history growth is managed.
332. Situation model update cost is measured.
333. Deadline behavior is explicit.
334. Resource exhaustion behavior is explicit.
335. Incremental recomputation has dependency tracking.
336. Stale situation components are detectable.
337. Model update is separate from runtime inference.
338. Learned schemas are versioned candidates.
339. No autonomous skill promotion occurs.
340. No autonomous runtime activation occurs.
341. Implementation status is separate from specification status.
342. Fixture status is separate from test status.
343. Test status is separate from CI status.
344. CI is not invoked without explicit authorization.
345. Real-time guarantees require measurement.
346. Physical experiments require separate approval.
347. Human-subject research requires separate approval.
348. Privacy constraints apply to event data.
349. Every algorithm has declared applicability.
350. Every threshold has version and rationale.
351. Every event schema has owner.
352. Every situation schema has owner.
353. Every process template has owner.
354. Conflicting schemas remain detectable.
355. Schema migration preserves lineage.
356. No unsupported universal event definition is imposed.
357. Domain-specific semantics are preserved.
358. Event segmentation can abstain.
359. Situation modeling can abstain.
360. Unresolved event/situation hypotheses remain first-class outputs.

## 18. Acceptance criteria

- Continuous input can be segmented into versioned event-boundary hypotheses with uncertainty.
- Event markers and temporally extended event processes are distinct.
- Event instances have participants, roles, phases, temporal bounds and provenance.
- Lifecycle differentiates start, active, suspend, resume, completion, abort, cancel and failure.
- Completion is distinct from verified success.
- Temporal interval relations and partial order are preserved.
- Nested, concurrent and overlapping events are representable.
- Situation models persist across local event boundaries and update incrementally.
- Process conformance distinguishes deviation from insufficient logging and process variants.
- Prediction error does not force a semantic boundary.
- Temporal succession does not force causality.
- Memory and canonical world-model updates remain governed.
- Replay is read-only and version-preserving.
- No autonomous sensor activation, machine actuation, process execution or canonical promotion is authorized.

## 19. Open implementation questions

1. Which existing event/activity-instance tables in IThink can be reused?
2. Which event lifecycle schema already exists in AL-050, SELFLEARN-SQL-001 or other repository contracts?
3. How are source clocks, clock drift and timestamp uncertainty represented today?
4. Which AL-113 situation/entity projections can supply snapshots without introducing a second world model?
5. Which AL-272-50 episode structures can store event hierarchy and replay lineage?
6. Which AL-272-51 spatial frame/temporal relation contracts are available?
7. Which AL-272-52 observation interfaces expose reliable phase/state changes?
8. How should event boundaries be annotated for engineering-process datasets?
9. Which temporal interval algebra subset is needed for the first implementation?
10. How will overlapping activities and shared resources be represented in SQL?
11. How are event schemas versioned and approved?
12. How can process mining handle incomplete and biased event logs?
13. Which first vertical slice can be fully offline and deterministic?
14. How will situation-model update cost and memory growth be bounded?
15. How will narrative explanations cite every event and distinguish unknown intervals?

The first implementation slice should use synthetic, deterministic event streams and historical replay fixtures only. Do not connect production machines, cameras, robots, external process systems or human-subject experiments without explicit owner and human approval.

## 20. References

- Bailey & Smith (2024), *Event perception and event memory in real-world experience*, Nature Reviews Psychology. https://www.nature.com/articles/s44159-024-00367-0
- DuBrow (2024), *Events and Boundaries*, Oxford Handbook of Human Memory. https://doi.org/10.1093/oxfordhb/9780190917982.013.18
- Prediction error and event segmentation in episodic memory (2024). https://pubmed.ncbi.nlm.nih.gov/38184184/
- Basgol, Ayhan & Ugur (2024), *Predictive event segmentation and representation with neural networks*. https://doi.org/10.1016/j.cogsys.2023.101167
- Toward an integrative account of internal and external determinants of event segmentation (2023). https://pubmed.ncbi.nlm.nih.gov/37698807/
- *More than a moment: What does it mean to call something an event?* https://pubmed.ncbi.nlm.nih.gov/37407794/
- MIT Press Encyclopedia, *Event Cognition*. https://oecs.mit.edu/pub/p8g1rykx/
- van der Aalst, *Process Mining: A 360 Degree Overview*. https://link.springer.com/chapter/10.1007/978-3-031-08848-3_1
- *Partial-order-based process mining: a survey and outlook*. https://link.springer.com/article/10.1007/s10115-022-01777-3
- Event-log extraction guidelines. https://research.tue.nl/files/3972633/355574242355225.pdf

The cited work motivates engineering hypotheses and validation tasks. It does not prove the proposed IThink architecture is implemented, that software has human-like event cognition, or that event segmentation has one universally correct solution.
