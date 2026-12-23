# AL-AR04-272-53 — Object Permanence, Object Tracking, Identity Continuity and Occlusion Reasoning

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability for maintaining hypotheses about object identity, existence, location, state and trajectory across incomplete, interrupted, ambiguous and changing observations.

The capability must answer different questions independently:
1. Was an object observed?
2. Which object instance was observed?
3. Is a later observation the same instance?
4. Is the object currently visible?
5. If not visible, is it occluded, contained, outside the observation region, destroyed, transformed, removed or simply unknown?
6. Where could it plausibly be?
7. Which evidence would distinguish competing explanations?
8. What may be stated as observed, inferred, hypothesized or unknown?

The system must not equate:
- object category with object instance;
- track identifier with real-world identity;
- non-detection with non-existence;
- visual similarity with identity;
- predicted location with observed location;
- object permanence as a prior with proof of continued existence;
- disappearance from one sensor with disappearance from the world.

## 2. Research basis and evidence limits

### 2.1 Tracking through occlusion and containment
Van Hoorick et al. introduced TCOW, a benchmark for tracking objects through heavy occlusion and containment in dynamic scenes. The work evaluates both target and surrounding occluder/container segmentation, and reports a remaining gap before current models can be said to possess a robust notion of object permanence.

- Van Hoorick et al. (CVPR 2023), *Tracking Through Containers and Occluders in the Wild*. https://openaccess.thecvf.com/content/CVPR2023/html/Van_Hoorick_Tracking_Through_Containers_and_Occluders_in_the_Wild_CVPR_2023_paper.html
- arXiv record: https://arxiv.org/abs/2305.03052

Design implication: occlusion and containment are explicit scene relations, not merely missing detections. A tracker should reason about the occluder/container and possible hidden target state.

### 2.2 Temporal memory for object tracking
Tokmakov et al. (ICCV 2021), *Learning to Track with Object Permanence*, augment detection/tracking with spatio-temporal recurrent memory and supervision for invisible objects. This demonstrates the value of history-conditioned tracking and training data that includes invisible-object states; it does not establish a general solution to identity or physical existence.

- https://openaccess.thecvf.com/content/ICCV2021/html/Tokmakov_Learning_To_Track_With_Object_Permanence_ICCV_2021_paper.html
- https://arxiv.org/abs/2103.14258

Becker et al. (2024), *Developing Object Permanence from Videos*, propose a self-supervised interpretable system using object-specific what/where encodings and latent imagination. The authors report progress while emphasizing generalization challenges.
- https://escholarship.org/uc/item/8s43261r

Design implication: preserve temporal object history and distinguish object attributes ("what") from spatial state ("where"). Predicted hidden states remain hypotheses.

### 2.3 Data association, re-identification and identity switches
Multi-object tracking requires associating detections with trajectories. Occlusion, appearance variation, close interactions and missed detections create ambiguity and identity switches. A 2024 anti-occlusion study explicitly treats re-identification after occlusion as a source of identity-switch risk.

- Zhang et al. (2024), *An anti-occlusion optimization algorithm for multiple pedestrian tracking*, PLOS ONE. https://doi.org/10.1371/journal.pone.0291538
- Ding, Sun & Li (2023), *Who is partner: A new perspective on data association of multi-object tracking*. https://doi.org/10.1016/j.imavis.2023.104737
- Huang et al. (2024), *DeconfuseTrack: Dealing with Confusion for Multi-Object Tracking*. https://arxiv.org/abs/2403.02767

Design implication: association is a hypothesis-selection problem with explicit ambiguity, not a forced nearest-neighbor assignment. Unmatched and multiply plausible associations must remain representable.

### 2.4 Multi-camera tracking
Amosa et al. (2023), *Multi-camera multi-object tracking: A review of current trends and future advances*, reviews cross-camera association, appearance/trajectory information, mutual exclusion and evaluation. Camera motion, viewpoint, occlusion and nonrigid objects complicate identity continuity.
- https://doi.org/10.1016/j.neucom.2023.126558

Design implication: camera identity, calibration, field of view, clock and coordinate transforms are part of the evidence. Two detections in different cameras are not the same object merely because their appearance embeddings are similar.

### 2.5 Cognitive and developmental analogy
Object permanence is a developmental concept associated with understanding that objects continue to exist when not currently perceived. Its behavioral measurement depends on task design and interpretation. Infant looking-time or search behavior must not be reduced to a simplistic binary claim about a fully formed internal concept.

Design implication: use the analogy to motivate hidden-state tracking, but do not claim the software has human-like object concepts, consciousness or subjective experience.

## 3. Scope and non-goals

### In scope
- instance identity hypotheses and identity continuity;
- temporal tracks and track lifecycle;
- object state persistence under non-observation;
- occlusion, containment, truncation and field-of-view exit;
- hidden-state prediction and uncertainty;
- re-identification and ambiguity management;
- multiple cameras and sensor modalities;
- object interaction, transfer, splitting, merging and transformation;
- object lifecycle events and evidence;
- trajectory reconstruction and event ordering;
- identity conflict, duplicate and fragmentation diagnosis;
- source-linked history, replay and validation;
- active observation proposals for resolving ambiguity.

### Out of scope
- creating a new canonical object/entity registry;
- replacing AL-113 world model;
- replacing AL-272-41 knowledge graph;
- replacing AL-272-51 spatial memory;
- replacing AL-272-52 sensorimotor integration;
- replacing AL-272-50 episodic memory;
- treating object persistence as an unconditional physical law;
- autonomous physical search, camera activation or manipulation;
- automatic canonical identity merges;
- autonomous object destruction/removal assertions;
- inferring object identity from personal or biometric data without separate authority and policy;
- asserting human-like perception or consciousness.

## 4. Canonical ownership and integration

| Concern | Canonical owner |
|---|---|
| Entity identity and world-state facts | AL-113 |
| Spatial frames, geometry and relations | AL-272-51 |
| Sensor observations and perception-action loop | AL-272-52 |
| Evidence provenance | AL-050 |
| Uncertainty | AL-107 |
| Attention and working context | AL-272-36 |
| Prediction and prediction-error evaluation | AL-272-37 |
| Causal reasoning and intervention | AL-272-38 |
| Memory and episodic history | AL-272-50 |
| Knowledge graph and semantic relations | AL-272-41 |
| Discrepancy diagnosis | AL-130 |
| Hypothesis lifecycle | AL-131 |
| Planning and information-gathering goals | AL-272-34 |
| Information acquisition | AL-272-49 |
| Safety authority and safe-stop | AL-089 |
| Runtime orchestration | AL-028 |
| Competency identity and lifecycle | AL-073 / AL-272 |

AL-272-53 owns temporal association, identity-continuity hypothesis management and occlusion reasoning contracts. It does not own canonical identity resolution, spatial world state, sensor acquisition, evidence provenance or episodic storage.

## 5. Ontology: object, instance, observation and track

### 5.1 Object category
A category describes a class/type (e.g. bearing, bolt, cup, vehicle). Category membership does not identify a unique instance.

### 5.2 Object instance candidate
An instance candidate is a hypothesis that observations refer to one particular entity in the environment. It has a provisional identity token until canonical resolution is governed by AL-113.

### 5.3 Observation
An observation is a source-bound record from AL-272-52. It may contain a detection, partial mask, feature, pose, measurement, human report or symbolic event. An observation is not an object and not a track.

### 5.4 Detection
A detection is a bounded interpretation of an observation: candidate object extent, category, attributes, pose, confidence and source coordinates. Detection identity is local to the observation/model output.

### 5.5 Track
A track is a temporal association hypothesis connecting detections and predicted states. It is not necessarily a real-world entity identity. Track IDs may split, merge, be re-associated or be retired without changing the underlying entity.

### 5.6 Canonical entity
A canonical entity is owned by AL-113. A track may propose association to a canonical entity but cannot create, merge or rewrite canonical identity by itself.

### 5.7 Object state
Object state includes attribute values, pose, motion, configuration, visibility, containment, attachment, interaction state, integrity and lifecycle status. State dimensions have independent evidence and freshness.

## 6. Identity and continuity model

### 6.1 Identity evidence dimensions
Candidate association may consider:
- appearance and visual features;
- shape and geometry;
- texture/material features;
- size and dimensional constraints;
- pose and orientation;
- motion/trajectory continuity;
- acceleration and feasible dynamics;
- spatial relationships to landmarks and other objects;
- interaction history (grasp, transfer, insertion, assembly);
- containment/occlusion path;
- multi-camera geometry and calibration;
- temporal compatibility;
- sensor modality and calibration;
- unique labels/markings where legitimately observed;
- known manufacturing/serial identifiers where authorized;
- object-specific changes and deformation.

No single dimension proves identity universally. Evidence weights and applicability must be task-specific and versioned.

### 6.2 Candidate association states
- ASSOCIATION_SUPPORTED;
- ASSOCIATION_PLAUSIBLE;
- ASSOCIATION_AMBIGUOUS;
- ASSOCIATION_CONTRADICTED;
- ASSOCIATION_REJECTED;
- ASSOCIATION_UNOBSERVABLE;
- ASSOCIATION_PENDING;
- ASSOCIATION_UNKNOWN.

### 6.3 Track identity versus entity identity
Track identity is a computational handle for a trajectory hypothesis. Entity identity is a claim about a persistent object. A track can be fragmented into multiple track segments while preserving a candidate entity link; conversely, one track may accidentally combine multiple entities and require split correction.

### 6.4 Identity continuity record
A continuity record binds:
- candidate instance token;
- prior and subsequent observation/detection IDs;
- association method/version;
- candidate correspondences;
- supporting and contradicting evidence;
- temporal and spatial constraints;
- object state transition;
- occlusion/containment event;
- alternative identity hypotheses;
- uncertainty;
- decision status and reviewer;
- canonical entity reference if approved by AL-113.

### 6.5 No forced assignment
When several associations remain plausible, preserve a set or graph of alternatives. An unmatched detection and an unmatched track are valid outcomes. The algorithm must not force a complete one-to-one assignment merely because an optimizer expects a total matching.

## 7. Object persistence and epistemic state

### 7.1 Persistence hypothesis
A persistence hypothesis states that a previously observed instance may continue to exist during an interval without direct observation, subject to declared assumptions and possible terminating events.

### 7.2 Epistemic visibility states
- VISIBLE_CONFIRMED;
- PARTIALLY_VISIBLE;
- OCCLUDED_SUPPORTED;
- CONTAINED_SUPPORTED;
- OUT_OF_VIEW_SUPPORTED;
- SENSOR_UNAVAILABLE;
- NOT_DETECTED;
- UNOBSERVABLE;
- REAPPEARED_CANDIDATE;
- IDENTITY_AMBIGUOUS;
- UNKNOWN.

These states describe knowledge/observability, not necessarily physical existence.

### 7.3 Physical lifecycle hypotheses
- CREATED_OR_ENTERED_SCOPE;
- PRESENT;
- MOVING;
- STATIONARY;
- ATTACHED;
- DETACHED;
- CONTAINED;
- TRANSFORMING;
- SPLIT;
- MERGED;
- DAMAGED;
- DESTROYED;
- REMOVED;
- EXITED_SCOPE;
- UNKNOWN.

Lifecycle hypotheses require evidence and domain-specific semantics. For example, an object may exit one camera's field of view without leaving the room, or leave a room without being destroyed.

### 7.4 Non-detection
Non-detection is a statement about an observation process under a declared field of view, sensor health, sensitivity, occlusion and time. It is not a direct negative existence assertion.

### 7.5 Persistence limits
Persistence assumptions must be bounded by:
- task and environment;
- physical object class;
- plausible motion/dynamics;
- known interaction events;
- time since last observation;
- occlusion geometry;
- sensor coverage;
- possible destruction/transformation/removal;
- evidence quality.

No universal persistence timeout is allowed.

## 8. Occlusion and containment reasoning

### 8.1 Occlusion relation
An occlusion relation links target, occluder, viewpoint, time interval and evidence. It may be partial, full, moving, nested or uncertain.

### 8.2 Containment relation
Containment is distinct from occlusion. An object inside a container may be invisible, partially visible, or visible through a transparent opening. Containment may persist even when the container moves.

### 8.3 Occlusion event record
Contains:
- target candidate;
- occluder candidate;
- camera/sensor viewpoint;
- start/end time bounds;
- visible fraction/region estimate;
- geometry and depth evidence;
- motion of target and occluder;
- occlusion type;
- alternative explanations;
- confidence/uncertainty;
- expected exit/reappearance regions where estimable.

### 8.4 Occlusion reasoning
1. Establish that target was observed before occlusion.
2. Establish that a plausible occluder or coverage boundary exists.
3. Estimate target/occluder geometry and relative motion.
4. Predict feasible hidden-state region, not a single unsupported point.
5. Propagate uncertainty over time.
6. Monitor alternative exits, interactions and environmental changes.
7. On reappearance, compare identity evidence against all live candidates.
8. Preserve ambiguity if evidence cannot discriminate.

### 8.5 Occlusion versus disappearance
An occlusion hypothesis must not be inferred solely from missing detection. Evidence must support an actual visibility obstruction or coverage limitation. Otherwise use NOT_DETECTED/UNKNOWN or a sensor-failure hypothesis.

### 8.6 Nested occlusion and containers
Support multiple layers: object inside a box, box behind a person, person behind a machine. Each relation has its own identity, time interval and evidence. The system must not collapse the chain into a single generic "hidden" flag.

## 9. Hidden-state prediction and trajectory continuity

### 9.1 Predicted hidden state
A hidden-state estimate is a prediction conditional on prior observations, motion model, interaction events, occluder geometry and environmental assumptions.

### 9.2 Representation
Support:
- point estimates with covariance where justified;
- intervals and bounded regions;
- multimodal distributions;
- particle/hypothesis sets;
- symbolic spatial constraints;
- qualitative states such as "inside container" or "behind panel".

The representation must match evidence and model capability. Do not invent precise coordinates from qualitative evidence.

### 9.3 Motion models
Possible model families:
- constant position;
- constant velocity;
- constant acceleration;
- bounded acceleration;
- articulated/non-rigid motion;
- constrained motion on a surface/rail/track;
- attachment/grasp/transport model;
- process-specific motion;
- learned or hybrid model with explicit provenance.

Each model declares domain, units, frame, noise assumptions, parameters, validity and known failure modes.

### 9.4 Trajectory uncertainty
Uncertainty expands when observations are absent unless a validated constraint justifies otherwise. It may contract with new observations. Correlated state uncertainty must not be discarded by treating each time step as independent.

### 9.5 Event-conditioned dynamics
A grasp, drop, insertion, handoff, collision, door opening, conveyor transfer or robot movement may change the motion model. Event detection is a hypothesis and must be supported by observations.

### 9.6 Prediction versus reconstruction
A predicted hidden trajectory is not a historical observation. A later reconstruction may infer a path, but must preserve the difference between measured path segments, interpolated segments and hypothesized segments.

## 10. Re-identification and ambiguity resolution

### 10.1 Candidate generation
Generate candidate matches using compatible temporal windows, feasible geometry, motion, appearance, object attributes and known interaction constraints. Candidate generation is not final identity resolution.

### 10.2 Multi-cue evaluation
Evaluate cue-specific evidence independently before combination. Preserve correlation between cues (e.g. two embeddings derived from the same image are not independent witnesses).

### 10.3 Global constraints
May include:
- mutual exclusion where two detections cannot be the same physical instance at the same time;
- capacity constraints for container occupancy;
- feasible motion;
- object permanence under bounded conditions;
- impossible overlap/collision constraints;
- known transfer/assembly relations;
- multi-camera geometry;
- identity-specific invariants.

Constraints are domain-specific and must be declared. Physical constraints may be relaxed only with explicit model-error hypotheses, not silently.

### 10.4 Ambiguous association
If two or more candidates remain plausible, preserve a ranked or unranked candidate set with reasons. A score does not convert an ambiguous identity into a fact.

### 10.5 Re-identification after long gaps
Long gaps increase uncertainty and may invalidate short-term appearance/trajectory assumptions. Re-identification must use a separate applicability profile and consider object changes, repeated objects, environmental changes and missing interactions.

### 10.6 Identity switches
Detect potential identity switch when a track abruptly changes appearance, trajectory, relational context or unique attributes, or when two tracks exchange correspondences. Record the exact interval and candidate correction without rewriting historical observations.

### 10.7 Track fragmentation
A single entity may be represented by several track fragments due to missed detections or camera handoff. Fragment linking remains a hypothesis and must not erase the original track records.

## 11. Multi-camera and multimodal continuity

### 11.1 Camera context
Every camera observation binds camera identity, calibration revision, pose, field of view, clock and coordinate transform.

### 11.2 Cross-camera handoff
Handoff hypotheses use overlap zones, entry/exit regions, travel-time constraints, camera geometry and object features. Time-window overlap alone does not establish identity.

### 11.3 Camera motion
Camera movement is distinguished from object movement. Ego-motion compensation is versioned and uncertain.

### 11.4 Non-visual modalities
Use RFID/barcodes, force/tactile events, acoustic signatures, machine process events, inventory records or human reports only with source provenance and authority. Each modality has its own failure modes and identity resolution limits.

### 11.5 Contradiction
If visual tracking conflicts with a legitimate identifier or process event, preserve both and diagnose source, timing, duplicate IDs, sensor placement, transfer and data-integrity hypotheses. Do not privilege a modality universally.

## 12. Object interactions and identity-changing events

### 12.1 Interaction graph
Represent events such as grasp, release, transfer, insertion, extraction, assembly, disassembly, collision, deformation, fracture, splitting, merging, covering and removal as typed events linked to participants and evidence.

### 12.2 Handoff
A handoff may change the object's carrier or support without changing object identity. Record old/new carrier, transfer interval, contact evidence and unresolved alternatives.

### 12.3 Split
A physical object may fracture or be divided into components. Parent/child identity relations are explicit and domain-specific. The system must not assume that one of the resulting fragments is the unchanged original object.

### 12.4 Merge/assembly
Multiple objects may form an assembly. Component identities persist as components where physically meaningful; assembly identity is a separate entity candidate. Disassembly reverses relations but does not erase history.

### 12.5 Transformation
A process may alter shape, appearance, state or material while preserving some continuity, or may produce a new object. Identity semantics depend on domain ontology and must be reviewed by canonical owners.

### 12.6 Destruction and removal
Destruction/removal claims require positive evidence or an explicit source assertion. Loss of track is insufficient.

## 13. Memory, history and temporal reasoning

### 13.1 Track history
Track history is an append-only sequence of observations, detections, predicted states, association decisions, event hypotheses, revisions and outcomes.

### 13.2 Event time
Preserve capture time, event time interval, ingestion time, processing time, decision time and temporal validity separately.

### 13.3 Temporal uncertainty
Represent uncertain event order and interval overlap. Do not force a total order when evidence supports only partial order.

### 13.4 Historical correction
Corrections append new association hypotheses/decisions with lineage. They do not modify original observations or erase the fact that an earlier system version made a different association.

### 13.5 Episodic storage
Store sensorimotor episodes through AL-272-50. AL-272-53 provides typed track/continuity links and replay requirements, not a new event store.

### 13.6 Replay
Replay reconstructs the exact historical evidence and algorithm version. It must not query live sensors or execute physical actions. Reprocessing with a newer model is a new derived result, not a rewrite of history.

## 14. Active observation and information acquisition

When identity remains ambiguous, the system may propose an information-gathering action: another camera view, a targeted scan, a barcode read, a process-log query or a human confirmation request.

Such a proposal:
- names the ambiguity it is intended to resolve;
- identifies candidate hypotheses and predicted discriminating observations;
- specifies source/access/privacy constraints;
- estimates expected information gain under declared assumptions;
- has resource and time limits;
- routes through AL-272-34/49 and AL-272-52;
- requires appropriate authorization;
- does not activate a sensor or manipulate an object by itself.

## 15. Failure modes and diagnosis

Explicitly distinguish:
- DETECTOR_MISS;
- OCCLUSION_MISCLASSIFIED;
- CONTAINMENT_MISCLASSIFIED;
- SENSOR_FAILURE;
- CALIBRATION_ERROR;
- CLOCK_OR_SYNC_ERROR;
- CAMERA_EGO_MOTION_ERROR;
- ASSOCIATION_ERROR;
- IDENTITY_SWITCH;
- TRACK_FRAGMENTATION;
- TRACK_MERGE_ERROR;
- DUPLICATE_INSTANCE;
- FALSE_REIDENTIFICATION;
- MISSED_REIDENTIFICATION;
- MOTION_MODEL_MISMATCH;
- UNMODELED_INTERACTION;
- UNOBSERVED_TRANSFER;
- OBJECT_TRANSFORMATION;
- SPLIT_OR_MERGE_EVENT;
- FIELD_OF_VIEW_EXIT;
- ACTUAL_REMOVAL_OR_DESTRUCTION;
- UNKNOWN_CAUSE.

Diagnosis routes through AL-130; prediction discrepancy routes through AL-272-37; causal interpretation through AL-272-38; hypothesis lifecycle through AL-131.

## 16. Procedures

### AL272-53-01 — Object-instance candidate creation
Create provisional instance candidates from source-bound detections without asserting canonical identity.

### AL272-53-02 — Category/instance/track separation
Validate that category labels, detection IDs, track IDs and canonical entity IDs remain distinct.

### AL272-53-03 — Track initialization
Initialize a track hypothesis with observations, model version, temporal scope and uncertainty.

### AL272-53-04 — Track state propagation
Propagate state using declared motion models and preserve uncertainty/correlation.

### AL272-53-05 — Detection-to-track candidate generation
Generate feasible association candidates without forcing a complete assignment.

### AL272-53-06 — Multi-cue identity evidence evaluation
Evaluate appearance, geometry, motion, context, interactions and identifiers as separate evidence dimensions.

### AL272-53-07 — Association ambiguity preservation
Represent multiple plausible matches, unmatched detections and unmatched tracks.

### AL272-53-08 — Identity continuity record construction
Bind candidate identity, observations, method, evidence, contradictions and reviewer state.

### AL272-53-09 — Persistence hypothesis generation
Generate bounded persistence hypotheses under declared physical and observational assumptions.

### AL272-53-10 — Visibility-state classification
Classify visible, partial, occluded, contained, out-of-view, sensor-unavailable, not-detected and unknown states.

### AL272-53-11 — Non-detection interpretation
Evaluate sensor coverage, health, sensitivity, occlusion and observation conditions before interpreting non-detection.

### AL272-53-12 — Occluder candidate identification
Identify candidate occluding objects/regions and bind viewpoint/time evidence.

### AL272-53-13 — Occlusion event construction
Construct versioned partial/full/moving/nested occlusion events with temporal bounds and alternatives.

### AL272-53-14 — Containment relation construction
Represent object-in-container relations separately from visibility and occlusion.

### AL272-53-15 — Nested occlusion-chain reasoning
Evaluate multi-layer visibility and containment chains without collapsing their identities.

### AL272-53-16 — Hidden-state region estimation
Estimate feasible hidden regions or hypothesis sets rather than unsupported precise points.

### AL272-53-17 — Uncertainty propagation during occlusion
Propagate state uncertainty across missing observations and declared dynamics.

### AL272-53-18 — Motion-model selection
Select task-specific motion model with explicit units, frames, assumptions and applicability.

### AL272-53-19 — Event-conditioned motion update
Update candidate dynamics after grasp, transfer, collision, insertion or other supported interaction event.

### AL272-53-20 — Reappearance candidate matching
Compare reappearing detections with all plausible prior tracks and instance candidates.

### AL272-53-21 — Long-gap re-identification
Apply a separate long-gap association profile with expanded uncertainty and additional identity evidence.

### AL272-53-22 — Identity-switch detection
Detect possible correspondence swaps and create immutable correction proposals.

### AL272-53-23 — Track-fragment linking
Generate candidate links between fragments while preserving original track identities/history.

### AL272-53-24 — Duplicate-instance detection
Detect possible duplicate provisional entities and route merge proposals to AL-113.

### AL272-53-25 — Track merge/split diagnosis
Identify one-track-many-objects and many-tracks-one-object errors.

### AL272-53-26 — Multi-camera handoff
Associate observations across cameras using calibrated geometry, coverage and temporal constraints.

### AL272-53-27 — Camera ego-motion separation
Separate camera movement from object movement using versioned motion compensation.

### AL272-53-28 — Cross-modal identity evidence integration
Integrate visual, tactile, identifier, process and human-report evidence without assuming universal modality priority.

### AL272-53-29 — Object interaction event extraction
Generate typed grasp, release, transfer, insertion, assembly, disassembly, collision and transformation candidates.

### AL272-53-30 — Carrier/support transition
Track an object's carrier/support relation through handoffs without changing object identity by default.

### AL272-53-31 — Split-event identity handling
Represent parent/child component hypotheses and preserve pre/post event identity semantics.

### AL272-53-32 — Assembly/merge identity handling
Represent component and assembly identities separately with composition/decomposition lineage.

### AL272-53-33 — Transformation continuity evaluation
Assess whether changed appearance/state remains the same instance under domain-specific identity rules.

### AL272-53-34 — Destruction/removal evidence evaluation
Require positive evidence or attributable assertion; never infer destruction from track loss alone.

### AL272-53-35 — Track history and provenance recording
Persist all evidence and derived decisions through AL-050 and AL-272-50 ownership.

### AL272-53-36 — Historical association replay
Reconstruct decisions using exact historical data/model versions without live sensing or action.

### AL272-53-37 — Active disambiguation proposal
Propose bounded observations that distinguish live identity hypotheses.

### AL272-53-38 — Failure-family diagnosis
Classify tracking/identity failures and route to canonical discrepancy and causal owners.

### AL272-53-39 — Canonical identity resolution handoff
Submit evidence-bound identity/merge/split proposals to AL-113; do not mutate canonical entities.

### AL272-53-40 — Identity-continuity ownership audit
Verify no parallel entity registry, provenance store, memory store or authority bypass exists.

## 17. Invariants

### Identity semantics
1. Object category is distinct from object instance.
2. Object instance is distinct from detection.
3. Detection is distinct from observation.
4. Observation is distinct from track.
5. Track is distinct from canonical entity.
6. Track ID is not a real-world identity proof.
7. Category similarity does not prove instance identity.
8. Appearance similarity does not prove instance identity.
9. One observation may support multiple instance candidates.
10. One instance may generate multiple detections.
11. One instance may have multiple track fragments.
12. One track may accidentally combine multiple instances.
13. Canonical entity identity is owned by AL-113.
14. Provisional instance tokens are not canonical entity IDs.
15. Track identifiers are scoped and versioned.
16. Track ID reuse is prohibited within its declared identity scope.
17. Track lifecycle is separate from entity lifecycle.
18. Track retirement does not imply entity destruction.
19. Track fragmentation does not imply entity duplication.
20. Track merge does not automatically merge canonical entities.
21. Detection confidence is not identity confidence.
22. Identity confidence is not existence certainty.
23. Identity confidence is not location certainty.
24. Identity evidence binds exact observations.
25. Identity evidence binds algorithm/model version.
26. Identity evidence preserves supporting evidence.
27. Identity evidence preserves contradicting evidence.
28. Identity evidence preserves alternatives.
29. Identity association may remain ambiguous.
30. Unmatched detections are allowed.
31. Unmatched tracks are allowed.
32. Total one-to-one assignment is not mandatory.
33. Assignment optimizer output is not canonical identity.
34. Identity decisions have temporal scope.
35. Identity decisions have applicability scope.
36. Identity decisions are auditable.
37. Historical decisions are immutable.
38. Corrections append new records.
39. Canonical identity merge requires AL-113 governance.
40. Canonical identity split requires AL-113 governance.

### Persistence and visibility
41. Non-detection is not non-existence.
42. Missing detection is not negative evidence by default.
43. Visibility is distinct from physical existence.
44. Observability is distinct from existence.
45. Occlusion is distinct from containment.
46. Containment is distinct from removal.
47. Field-of-view exit is distinct from world exit.
48. Sensor failure is distinct from object disappearance.
49. Sensor unavailability is distinct from object absence.
50. Object persistence is a bounded hypothesis.
51. Persistence is not unconditional.
52. Persistence assumptions are declared.
53. Persistence model is versioned.
54. Persistence model has applicability domain.
55. Persistence model has termination conditions.
56. Destruction requires evidence.
57. Removal requires evidence.
58. Transformation requires evidence.
59. Track loss alone cannot establish destruction.
60. A hidden object state is not a direct observation.
61. A predicted object location is not an observed location.
62. A reappearing detection is not automatically the same instance.
63. A reappearing detection may be a new instance.
64. A persistent object may change appearance.
65. A persistent object may change pose.
66. A persistent object may change configuration.
67. A persistent object may be partly damaged.
68. Identity semantics for transformed objects are domain-specific.
69. Unknown existence state remains representable.
70. Unknown visibility state remains representable.
71. Visibility state is time-bound.
72. Object state dimensions have separate freshness.
73. Visibility classification binds sensor coverage.
74. Visibility classification binds sensor health.
75. Visibility classification binds viewpoint.
76. Visibility classification binds timestamp.
77. Visibility classification binds occlusion evidence.
78. Visibility classification preserves alternatives.
79. No universal persistence timeout is allowed.
80. Time since last observation increases uncertainty unless constrained by validated evidence.

### Occlusion and containment
81. Occlusion relation binds target candidate.
82. Occlusion relation binds occluder candidate.
83. Occlusion relation binds viewpoint.
84. Occlusion relation binds time interval.
85. Occlusion relation binds evidence.
86. Partial and full occlusion are distinct.
87. Static and moving occlusion are distinct.
88. Nested occlusion is represented explicitly.
89. Occlusion may be uncertain.
90. Missing detection alone does not prove occlusion.
91. Occlusion hypothesis requires plausible obstruction/coverage evidence.
92. Occluder identity remains a candidate if unresolved.
93. Occluder motion is represented.
94. Target motion is represented separately.
95. Relative motion is evaluated.
96. Occlusion start time may be an interval.
97. Occlusion end time may be an interval.
98. Visible fraction/region is explicit where measurable.
99. Depth/geometry evidence is provenance-bound.
100. Predicted exit region is not an observed exit.
101. Containment relation binds container candidate.
102. Containment relation binds contained object candidate.
103. Containment is not equivalent to invisibility.
104. Transparent containment may permit visibility.
105. Container movement is distinct from contained-object movement.
106. Nested containers are represented as separate relations.
107. Container opening/closing is an event hypothesis.
108. Containment capacity constraints are domain-specific.
109. Impossible capacity conflict triggers diagnosis.
110. Occlusion and containment chains preserve each intermediate object identity.
111. Hidden-state region is bounded by evidence.
112. Hidden-state region is not collapsed to unsupported point estimate.
113. Occlusion duration is explicit.
114. Occlusion uncertainty is propagated.
115. Alternative exits are considered where relevant.
116. Unobserved interaction remains a possible explanation.
117. Occlusion event is immutable and versioned.
118. Re-evaluation creates a new revision.
119. Occlusion event does not rewrite raw observations.
120. Occlusion event is not canonical truth without governance.

### Temporal and motion reasoning
121. Capture time is distinct from event time.
122. Event time is distinct from ingestion time.
123. Ingestion time is distinct from processing time.
124. Processing time is distinct from decision time.
125. Temporal validity is explicit.
126. Clock identity is retained.
127. Timestamp uncertainty is retained.
128. Event order may be partial.
129. Total order is not forced without evidence.
130. Out-of-order observations preserve capture time.
131. Motion model is versioned.
132. Motion model declares units.
133. Motion model declares coordinate frame.
134. Motion model declares state variables.
135. Motion model declares assumptions.
136. Motion model declares noise/uncertainty.
137. Motion model declares applicability.
138. Motion model declares failure modes.
139. Constant-velocity model is not universal.
140. Motion model selection is task-specific.
141. Event-conditioned motion changes are explicit.
142. Grasp event is a hypothesis until supported.
143. Release event is a hypothesis until supported.
144. Transfer event is a hypothesis until supported.
145. Collision event is a hypothesis until supported.
146. Insertion event is a hypothesis until supported.
147. Dynamics may change after interaction.
148. Trajectory estimate binds observation history.
149. Trajectory estimate binds model revision.
150. Trajectory estimate preserves uncertainty.
151. Correlated state uncertainty is not discarded.
152. Uncertainty propagation is method-specific.
153. Missing observations do not produce artificial certainty.
154. Predicted trajectory is not measured trajectory.
155. Interpolated path is distinct from observed path.
156. Reconstructed path marks inferred segments.
157. Future prediction is distinct from historical reconstruction.
158. Motion constraint is domain-specific.
159. Physical constraint violation triggers model-error analysis.
160. Constraint relaxation is explicit and recorded.

### Association and re-identification
161. Candidate generation is distinct from final association.
162. Appearance cue is distinct from geometry cue.
163. Motion cue is distinct from interaction cue.
164. Identifier cue is distinct from visual similarity.
165. Cue-specific evidence is preserved.
166. Cue correlation is considered.
167. Correlated cues are not counted as independent witnesses.
168. Candidate associations bind temporal compatibility.
169. Candidate associations bind spatial compatibility.
170. Candidate associations bind sensor calibration.
171. Candidate associations bind camera identity.
172. Candidate associations bind motion assumptions.
173. Candidate associations preserve contradictions.
174. Candidate associations preserve unmatched options.
175. Mutual exclusion is applied only where justified.
176. Simultaneous detections may be distinct instances.
177. Same-instance hypothesis may be impossible under declared constraints.
178. Constraint source is recorded.
179. Constraint version is recorded.
180. Long-gap re-identification uses separate applicability profile.
181. Long-gap uncertainty is not hidden.
182. Appearance change is considered.
183. Object deformation is considered.
184. Lighting change is considered.
185. Viewpoint change is considered.
186. Occluder interaction is considered.
187. Re-identification may abstain.
188. Re-identification score is not a truth value.
189. Ambiguous match remains ambiguous.
190. Identity switch is a typed failure.
191. Identity switch has time interval.
192. Identity switch preserves original association history.
193. Correction proposal binds exact affected track segments.
194. Correction proposal preserves alternative mappings.
195. Track fragmentation is distinct from identity switch.
196. Fragment linking is a hypothesis.
197. Track merge is distinct from entity merge.
198. Track split is distinct from entity split.
199. Duplicate candidate detection does not automatically merge.
200. False re-identification is explicitly testable.

### Multi-camera and multimodal
201. Camera identity is explicit.
202. Camera calibration revision is explicit.
203. Camera pose is explicit where available.
204. Camera field of view is explicit.
205. Camera clock is explicit.
206. Coordinate transform is versioned.
207. Cross-camera association uses calibrated geometry where available.
208. Camera overlap is not assumed.
209. Time-window overlap alone does not prove handoff.
210. Camera motion is distinct from object motion.
211. Ego-motion compensation is versioned.
212. Ego-motion uncertainty is preserved.
213. Handoff entry/exit zones are explicit where used.
214. Travel-time constraints are domain-specific.
215. Camera handoff may remain ambiguous.
216. Non-visual identifier source binds provenance.
217. Identifier duplication is considered.
218. RFID/barcode read is not infallible.
219. Human report is not automatically verified.
220. Process log is not automatically synchronized.
221. Cross-modal contradiction is preserved.
222. No modality is universally privileged.
223. Source health is considered.
224. Source calibration is considered.
225. Cross-modal identity proposal routes through AL-113 governance.
226. Privacy-sensitive identity evidence requires separate authority.
227. Biometric identity is not inferred by default.
228. Camera access is governed by AL-272-52.
229. Sensor activation is not authorized by AL-272-53.
230. Multi-camera event history preserves source-specific timestamps.

### Interaction, transformation and lifecycle
231. Interaction event has immutable identity.
232. Interaction event binds participants.
233. Interaction event binds time interval.
234. Interaction event binds observations.
235. Interaction event binds inference method.
236. Grasp and carrier relation are distinct.
237. Handoff may preserve object identity.
238. Carrier identity is distinct from object identity.
239. Support relation is distinct from object identity.
240. Attachment relation is time-bound.
241. Detachment relation is time-bound.
242. Insertion is distinct from containment.
243. Assembly identity is distinct from component identities.
244. Disassembly preserves component history.
245. Split event preserves parent/child lineage.
246. Split does not assume one fragment remains original.
247. Merge event preserves component lineage.
248. Merge does not erase component identity.
249. Transformation semantics are domain-specific.
250. Appearance change does not automatically create new identity.
251. Material/process transformation may create new identity under domain rules.
252. Destruction requires positive evidence or attributable assertion.
253. Removal requires positive evidence or attributable assertion.
254. Loss of track is insufficient evidence of destruction.
255. Object lifecycle states are hypotheses until supported.
256. Lifecycle transition binds evidence.
257. Lifecycle transition binds temporal interval.
258. Lifecycle transition preserves alternatives.
259. Contradictory lifecycle events remain visible.
260. Event extraction does not mutate canonical entity records.

### Provenance, memory and governance
261. Every detection binds source observation.
262. Every track state binds evidence history.
263. Every association binds method/version.
264. Every predicted state binds model/version.
265. Every re-identification binds candidate set.
266. Every correction preserves prior decision.
267. Every derived claim is traceable.
268. Evidence provenance routes through AL-050.
269. Uncertainty routes through AL-107.
270. Spatial relations route through AL-272-51.
271. Sensor observations route through AL-272-52.
272. Episodic storage routes through AL-272-50.
273. Canonical identity routes through AL-113.
274. Knowledge graph projection routes through AL-272-41.
275. Discrepancy diagnosis routes through AL-130.
276. Prediction evaluation routes through AL-272-37.
277. Causal interpretation routes through AL-272-38.
278. Hypothesis lifecycle routes through AL-131.
279. Planning routes through AL-272-34.
280. Information acquisition routes through AL-272-49.
281. No parallel canonical entity registry is created.
282. No parallel provenance store is created.
283. No parallel episodic store is created.
284. No canonical identity merge occurs automatically.
285. No canonical identity split occurs automatically.
286. No object destruction fact is promoted automatically.
287. Historical replay is read-only.
288. Replay does not access live sensors.
289. Replay does not dispatch actions.
290. New-model replay creates a new derived result.
291. Original model version is retained.
292. Original association decision is retained.
293. Retention and privacy policies are preserved.
294. Access to sensitive identity evidence is governed.
295. Data minimization is applied where appropriate.
296. Active observation is a proposal.
297. Active observation has purpose and scope.
298. Active observation has privacy constraints.
299. Active observation has resource limits.
300. Active observation routes through AL-272-52.
301. Active observation does not activate hardware by itself.
302. Human confirmation is attributable.
303. Human confirmation is not silently converted to sensor evidence.
304. Approval is not inferred from silence.
305. Identity merge approval is scope-bound.
306. Identity correction is auditable.
307. Every abstention has a reason.
308. Every unresolved conflict remains visible.
309. Every unknown remains distinct from false.
310. Every association has explicit status.

### Validation, resources and implementation boundaries
311. Tracking metrics are declared.
312. Detection metrics are distinct from association metrics.
313. Identity metrics are distinct from localization metrics.
314. Occlusion subsets are evaluated separately.
315. Long-gap subsets are evaluated separately.
316. Camera handoff subsets are evaluated separately.
317. Identity switches are measured.
318. Fragmentation is measured.
319. False merges are measured.
320. False splits are measured.
321. Calibration of association confidence is evaluated.
322. Abstention quality is evaluated.
323. Performance is stratified by object class and scenario.
324. Benchmark domain limits are declared.
325. Dataset annotation uncertainty is considered.
326. Synthetic-to-real gap is evaluated.
327. Data leakage across sequence/identity splits is checked.
328. Training and evaluation identities are separated where required.
329. No single aggregate score hides critical failure classes.
330. Resource use is bounded.
331. Memory growth is bounded or explicitly managed.
332. Track retention policy is explicit.
333. Stale tracks are not silently deleted.
334. Track expiry is distinct from entity destruction.
335. Real-time guarantees are not claimed without measurement.
336. Deadline miss behavior is explicit.
337. Resource exhaustion causes defined degradation/abstention.
338. Active tracks are prioritized under declared attention policy.
339. Low-confidence tracks do not starve safety-critical monitoring.
340. Model update is separate from runtime tracking.
341. Online adaptation is governed.
342. Learned embeddings are versioned.
343. Learned embeddings are not canonical identity.
344. Model changes are evaluated against regression sets.
345. Counterexamples are retained.
346. Negative examples are retained.
347. Failed re-identification is retained.
348. No autonomous skill promotion occurs.
349. No autonomous runtime activation occurs.
350. No physical search/manipulation is authorized by this specification.
351. No camera or sensor is activated by this specification.
352. No external identity database is queried without authority.
353. No object is declared destroyed from absence alone.
354. No object is declared identical from similarity alone.
355. No simulated trajectory is reported as observed.
356. No inferred hidden location is reported as measured.
357. Every model has an applicability envelope.
358. Every threshold has a version and justification.
359. Every decision is reproducible from preserved inputs and versions where deterministic.
360. Implementation, fixtures, tests, review and CI status are reported separately.

## 18. Acceptance criteria

- Category, instance, observation, detection, track and canonical entity are distinct.
- Non-detection is not treated as non-existence.
- Occlusion and containment have explicit temporal/spatial relations.
- Hidden-state predictions preserve uncertainty and provenance.
- Re-identification evaluates multiple cues and retains ambiguity.
- Track fragmentation, identity switches, false merges and false splits are separately represented.
- Multi-camera handoff accounts for calibration, clocks, viewpoint and geometry.
- Object interactions and transformations preserve lineage.
- Canonical identity changes remain governed by AL-113.
- Historical replay is read-only.
- No autonomous sensor activation or physical manipulation is authorized.

## 19. Open implementation questions

1. Which existing AL-113 entity/identity tables can represent provisional instance candidates without introducing a second registry?
2. Which event and temporal interval schemas already exist in AL-050 and AL-272-50?
3. How are track IDs scoped across processes, cameras, sessions and model revisions?
4. Which current perception components expose detection provenance, masks, embeddings, pose and uncertainty?
5. Which coordinate-frame and camera-calibration contracts from AL-272-51/52 are already implemented?
6. How are object split/merge and assembly lineage represented in the existing knowledge graph?
7. Which object classes have validated motion models and physical constraints?
8. Which datasets can test containment, nested occlusion and long-duration disappearance?
9. How will annotations distinguish invisible-but-present objects from uncertain labels?
10. Which metrics are suitable for identity continuity, hidden-state localization, calibration and abstention?
11. How are privacy-sensitive identifiers and external databases governed?
12. What bounded track-history retention fits the target hardware?
13. Which first vertical slice can be fully software-only and deterministic?
14. How will simulation and synthetic data be separated from real sensor evidence?

Implementation must begin with offline, deterministic replay fixtures and synthetic scenes. Do not connect cameras, robots, machines or external identity services until the relevant owners and human authorities approve explicit interfaces.

## 20. References

- Van Hoorick et al. (2023), *Tracking Through Containers and Occluders in the Wild*, CVPR. https://openaccess.thecvf.com/content/CVPR2023/html/Van_Hoorick_Tracking_Through_Containers_and_Occluders_in_the_Wild_CVPR_2023_paper.html
- Tokmakov et al. (2021), *Learning to Track with Object Permanence*, ICCV. https://openaccess.thecvf.com/content/ICCV2021/html/Tokmakov_Learning_To_Track_With_Object_Permanence_ICCV_2021_paper.html
- Becker et al. (2024), *Developing Object Permanence from Videos*. https://escholarship.org/uc/item/8s43261r
- Zhang et al. (2024), *An anti-occlusion optimization algorithm for multiple pedestrian tracking*, PLOS ONE. https://doi.org/10.1371/journal.pone.0291538
- Ding, Sun & Li (2023), *Who is partner: A new perspective on data association of multi-object tracking*. https://doi.org/10.1016/j.imavis.2023.104737
- Amosa et al. (2023), *Multi-camera multi-object tracking: A review of current trends and future advances*. https://doi.org/10.1016/j.neucom.2023.126558
- Huang et al. (2024), *DeconfuseTrack: Dealing with Confusion for Multi-Object Tracking*. https://arxiv.org/abs/2403.02767
- Peters, Butkus & Kriegeskorte (2024), *Human-like multiple object tracking through occlusion via gaze-following*. https://proceedings.mlr.press/v226/peters24a.html

The cited work motivates engineering hypotheses and validation tasks. It does not prove that the proposed IThink architecture is implemented, that software possesses human-like object concepts, or that any model has solved object permanence in all environments.
