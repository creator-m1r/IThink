# AL-AR04-572 — Unified Cognitive Perception, Multimodal World Modeling and Situated Understanding

**Status:** L1 documentary specification. **Dependency:** AL-571 → AL-570 → AL-569 → AL-568 → AL-567 → AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Architecture:** one unified cognitive system with explicit perceptual functions and a versioned world model. **Governance:** no autonomous canonical memory writes or external actions.

## 1. Purpose

AL-572 specifies how the unified digital brain transforms heterogeneous inputs into evidence-grounded, time- and context-bounded representations of entities, events, relations and environmental state. It covers image, video, audio, text, symbols, geometry, point clouds, tactile/proprioceptive signals, telemetry and structured records. It does not assume that all modalities are always available or that every signal refers to the same source.

The output is not a single unqualified description. It is a structured perceptual state distinguishing:
- raw observation and source record;
- decoded signal and extracted feature;
- candidate object/entity/event;
- cross-modal association hypothesis;
- integrated estimate and uncertainty;
- inferred relation or mechanism;
- prediction and counterfactual;
- unknown, unobserved, occluded or unavailable state;
- human correction and adjudication.

## 2. Research basis and limits

Multisensory research describes reliability-sensitive integration and a causal-binding problem: signals should be combined when they plausibly share a cause and segregated when they do not. This is not a simple averaging operation. Temporal/spatial congruence, feature correspondence, source reliability, prior expectations and uncertainty all matter [Research 160, refs 1–8]. Perception is also influenced by attention, context and learning, which means prior knowledge must be represented explicitly rather than silently substituted for current evidence.

Robotic world-model literature emphasizes state estimation, coordinate frames, temporal consistency, uncertainty, observability, mapping and the difference between a world model and the real environment [refs 14–21]. Estimation methods such as Kalman filtering and SLAM are domain-specific tools, not universal truth engines. They require explicit assumptions, measurement models, calibration and failure handling.

Predictive-processing and grounded-cognition theories provide useful hypotheses about top-down expectations, action, body/world context and situated interpretation [refs 9–13]. They remain theoretical frameworks with open debates; AL-572 does not encode them as established facts about consciousness.

## 3. Core epistemic distinctions

1. Raw observation ≠ decoded representation.
2. Decoded representation ≠ extracted feature.
3. Feature ≠ object identity.
4. Candidate detection ≠ confirmed presence.
5. Not detected ≠ absent.
6. Occluded ≠ disappeared.
7. Unknown ≠ false.
8. Missing sensor data ≠ negative evidence.
9. Correlation ≠ common cause.
10. Temporal proximity ≠ shared source.
11. Similarity ≠ identity.
12. Cross-modal fusion ≠ guaranteed accuracy.
13. Confidence ≠ calibrated probability unless a model defines it.
14. Measurement uncertainty ≠ model uncertainty.
15. Association uncertainty ≠ classification uncertainty.
16. Prior expectation ≠ observation.
17. Inference ≠ observation.
18. Prediction ≠ fact.
19. Simulation ≠ observation.
20. Counterfactual ≠ historical event.
21. World-state estimate ≠ complete reality.
22. Scene graph consistency ≠ truth.
23. Human correction ≠ deletion of original system output.
24. Memory candidate ≠ canonical memory.
25. Perceptual understanding ≠ authorization to act.

## 4. Architecture

### 4.1 Immutable observation layer

Each observation is stored as a source record or a controlled reference to a native payload. It includes stable source identity, acquisition method, capture and arrival times, sequence identity, native units, sensor/document identity, integrity digest, calibration/decoder versions, rights and access labels. Raw data is not overwritten by normalization.

### 4.2 Modality adapter layer

Versioned adapters decode native payloads. An adapter may produce frames, segments, tokens, landmarks, contours, acoustic events, point-cloud subsets, geometric primitives, telemetry samples or structured records. Each output carries source offsets or coordinates and transformation lineage. A failed decoder produces a failure record, not an empty observation.

### 4.3 Calibration and synchronization layer

Time synchronization and spatial calibration are first-class data. Clock offset, drift, latency, sequence order, coordinate frames, units, intrinsic/extrinsic calibration and transform uncertainty are represented explicitly. The system never invents sub-frame temporal precision or metric scale unsupported by its sensors.

### 4.4 Modality-specific perceptual processors

Processors create candidate features, objects, events, identities, geometry and linguistic referents. Their outputs remain modality-scoped until cross-modal association. Each processor declares scope, version, assumptions, quality criteria and failure modes.

### 4.5 Association and causal-binding layer

The system evaluates whether signals plausibly refer to the same entity or event. It compares common-source, multiple-source and unresolved hypotheses using temporal, spatial, structural, feature-specific and contextual evidence. Association may remain unresolved. It is possible for some features to be associated while others are not; the system must not force object-wide fusion when evidence supports only partial correspondence.

### 4.6 World-state estimation layer

The world model maintains versioned, time-indexed estimates of entities, poses, velocities, configurations, events, relations, geometry and environmental conditions. Every state item has valid time, observation time, model version, provenance, uncertainty and lifecycle. Historical states remain reconstructible.

### 4.7 Situated interpretation layer

The cognitive system combines perceptual evidence with goals, context, semantic knowledge and episodic memory. Prior knowledge is explicitly labeled as a prior or contextual constraint. Conflicts between expectation and observation remain visible and can trigger re-observation, clarification or abstention.

### 4.8 Integration and governance layer

Perceptual artifacts are handed to AL-571 through typed, provenance-complete envelopes. Memory candidates go through AL-567 owner governance. Causal hypotheses route to AL-564 evaluation. Decisions and external actions remain governed by AL-570. Perception cannot grant itself access or execution permission.

## 5. Perception processing protocol

1. Establish task, scope, allowed modalities and obligations.
2. Ingest immutable observations and verify source integrity.
3. Decode through versioned modality adapters.
4. Assess signal quality and sensor health.
5. Synchronize time and coordinate frames with uncertainty.
6. Extract features and preserve source spans.
7. Generate object/event/entity candidates.
8. Associate candidates within and across modalities.
9. Evaluate common-cause and separate-cause hypotheses.
10. Ground language and symbols to candidate referents.
11. Estimate scene/world state and uncertainty.
12. Detect anomalies, contradictions, missing coverage and domain shift.
13. Decide whether active observation is necessary and authorized.
14. Publish a task-conditioned synthesis distinguishing observed, inferred, predicted, unknown and disputed content.
15. Preserve trace, version and pending obligations.

## 6. World-model state semantics

A state variable is not merely value plus confidence. It includes entity/variable identity, value or interval, units, coordinate frame, valid-time interval, observation-time interval, estimation-time, source observations, transformation chain, estimator/model version, uncertainty components, assumptions, status, access label and revision.

Status vocabulary includes OBSERVED, ESTIMATED, INFERRED, PREDICTED, SIMULATED, COUNTERFACTUAL, UNKNOWN, UNOBSERVED, OCCLUDED, SENSOR_UNAVAILABLE, NOT_APPLICABLE, DISPUTED, STALE and INVALIDATED. Transitions between statuses require explicit evidence and event records. A prediction that later matches reality does not retroactively become an observation; a prediction that fails remains in history for model evaluation.

## 7. Uncertainty model

Uncertainty is decomposed at minimum into measurement/sensor noise, decoding/extraction, association/binding, state-estimation/model, calibration, temporal alignment, missing coverage, prior sensitivity and domain shift. These components are not automatically interchangeable or reducible to a single scalar.

For a candidate attribute, the implementation may use distributions, intervals, sets, covariance matrices, confidence regions or symbolic uncertainty states, provided it declares the semantics and calibration method. When probabilistic fusion is used, assumptions about independence, likelihoods, priors and common causes must be explicit. Correlated observations derived from the same upstream source must not be treated as independent evidence.

## 8. Active perception

The system may request another observation when a named uncertainty materially affects a goal or safety constraint. The request specifies target, modality, expected information, uncertainty to reduce, cost, risk, time window and required authorization. A request to observe is not permission to actuate a physical sensor or external device. The result is a new observation, not an automatic confirmation of the original hypothesis.

## 9. Situated self/world distinction

The model records whether an event came from an external observation, system-generated action, tool output, simulated process, predicted transition or human report. A platform or agent pose is represented only when supported by an explicit localization or state source. The system must not infer that a visual body, camera, speaker or robot is itself the current system without a verified identity link.

## 10. Forty procedures AL572.01–AL572.40

### AL572.01 — Perception task and observation contract

Create a perception task bound to active goal, scene/time scope, permitted modalities, required resolution, safety constraints and output obligations. Keep task intent separate from the observed content.

### AL572.02 — Raw observation ingestion

Ingest immutable source observations with source identity, sensor/device or document identity, acquisition method, native payload locator, capture time, arrival time, sequence number, calibration version, rights and integrity digest.

### AL572.03 — Modality-specific decoding

Decode image, video, audio, text, geometry, point cloud, tactile, proprioceptive, telemetry and structured records through versioned modality adapters. Preserve native payload and decoder metadata.

### AL572.04 — Observation quality and sensor health

Assess resolution, clipping, occlusion, saturation, noise, missing segments, calibration drift, sensor health, compression loss and acquisition constraints independently for each observation.

### AL572.05 — Temporal synchronization

Align streams using capture clocks, sequence numbers, latency estimates and synchronization uncertainty. Preserve original timestamps and never manufacture precision beyond clock evidence.

### AL572.06 — Spatial calibration and coordinate frames

Track intrinsic/extrinsic calibration, coordinate-frame identity, units, handedness, origin, transform version and uncertainty. Transform coordinates only through explicit, versioned operations.

### AL572.07 — Feature and signal extraction

Produce modality-specific features, segments, landmarks, tokens, contours, acoustic events, geometric primitives and measurements with links to exact source spans and extraction versions.

### AL572.08 — Object and event proposal generation

Generate candidate objects, regions, speakers, actions, events and entities with proposal method, confidence components, scope, source support and alternatives.

### AL572.09 — Cross-modal temporal and spatial association

Associate candidate observations across modalities using time, location, motion, attributes, causal compatibility and uncertainty; retain multiple association hypotheses when evidence is ambiguous.

### AL572.10 — Common-cause and source binding inference

Estimate whether signals arise from one source, multiple sources or unresolved causes. Compare fusion, segregation and mixed hypotheses; do not force a single shared identity.

### AL572.11 — Entity grounding and identity tracking

Link observations to known entities using stable attributes, temporal continuity, context and evidence; preserve identity uncertainty, track splits, merges and re-identification history.

### AL572.12 — Scene graph and relation construction

Construct typed entities, attributes, events, spatial relations, temporal relations, interactions and causal candidates with provenance and confidence.

### AL572.13 — Geometry, metric and topological reconstruction

Build metric geometry, occupancy, surfaces, volumes, topology and coordinate-aware relations while recording scale, resolution, occlusion and reconstruction uncertainty.

### AL572.14 — Language and symbolic grounding

Map words, phrases, symbols, measurements and instructions to candidate entities and relations in the scene; preserve ambiguity, negation, quantifiers, modality and linguistic scope.

### AL572.15 — Contextual and memory-conditioned interpretation

Use goal context, prior episodes, semantic knowledge and learned regularities as explicit priors; prevent prior expectations from overwriting current observation evidence.

### AL572.16 — World-state estimation

Estimate entities, poses, velocities, configurations, events and environmental conditions over time with state version, covariance or interval bounds and source lineage.

### AL572.17 — Uncertainty decomposition and calibration

Separate measurement noise, decoding uncertainty, association uncertainty, model uncertainty, missing coverage, temporal uncertainty and prior sensitivity; calibrate per modality and task.

### AL572.18 — Contradiction and anomaly analysis

Detect cross-modal conflicts, impossible transitions, identity switches, sensor disagreement and model residuals; retain conflicting observations and identify likely failure classes.

### AL572.19 — Active perception and information seeking

Choose additional observation actions by expected information gain, risk, cost, observability and authorization; specify what uncertainty each action is intended to reduce.

### AL572.20 — Prediction and counterfactual scene projection

Generate future state hypotheses and counterfactuals from explicit dynamics and assumptions; mark them as predictions/simulations, not observations.

### AL572.21 — World-model update and temporal persistence

Update a versioned world state using accepted observations, transition constraints, decay/expiry policy and event history; preserve previous states and explain every transition.

### AL572.22 — Situated self/world and source attribution

Distinguish externally observed changes, system-generated actions, tool outputs, simulated events and internal predictions; represent agent/platform pose only when supported by explicit state sources.

### AL572.23 — Perception-to-cognition handoff

Publish typed scene, entity, event and uncertainty artifacts to AL-571 global workspace with provenance, scope, access, freshness and unresolved obligations.

### AL572.24 — Perceptual explanation and evidence trace

Generate human-readable explanations linking each perceptual claim to source regions, timestamps, transformations, association hypotheses and confidence components.

### AL572.25 — Perception quality and coverage evaluation

Evaluate detection, localization, association, calibration, temporal consistency, coverage, robustness and false-alarm dimensions separately; retain benchmark conditions.

### AL572.26 — Domain shift and novelty detection

Detect changes in environment, sensor, population, material, language, illumination, viewpoint and operating regime; flag unsupported generalization.

### AL572.27 — Cross-modal calibration and adaptation

Calibrate modality mappings and sensor alignment using traceable reference events; require held-out validation and reversible version changes.

### AL572.28 — Privacy, safety and rights-aware perception

Enforce purpose limitation, sensitive-data minimization, access labels, retention, consent/rights constraints and restrictions on biometric or identity inference.

### AL572.29 — Perceptual memory candidate formation

Create candidate episodes and stable semantic facts from reviewed observations; preserve source links and uncertainty and route updates through AL-567 governance.

### AL572.30 — World-model conflict resolution

Resolve state conflicts through evidence comparison, temporal scope, sensor health, model assumptions and explicit adjudication; retain unresolved alternatives.

### AL572.31 — Multi-resolution representation management

Maintain raw, feature, object, scene and abstract levels with bidirectional provenance links; choose resolution by task without deleting finer source layers.

### AL572.32 — Missingness, occlusion and unknown-state representation

Represent unknown, unobserved, occluded, not applicable, sensor failure and negative observation as distinct states; never equate absence of detection with absence of object.

### AL572.33 — Event segmentation and temporal narrative

Segment continuous streams into candidate events using change points, actions, temporal relations and goal context; preserve alternative segmentations and boundary uncertainty.

### AL572.34 — Causal structure hypothesis from perception

Propose causal relations only from temporal, intervention, mechanism or other qualifying evidence; distinguish correlation, co-occurrence, physical contact and causal confirmation.

### AL572.35 — Perception recovery and replay

Reconstruct perceptual state from immutable observations, decoder versions, calibration, model versions and event order; mark unavailable source payloads and nondeterministic stages.

### AL572.36 — Human correction and adjudication

Accept corrections as attributed annotations with reviewer, rationale, scope and evidence; preserve prior system output and disagreements rather than silently overwriting.

### AL572.37 — Perceptual resource scheduling

Allocate modality processing, resolution, sampling, retention and active sensing under latency, energy, memory and task-criticality budgets; preserve safety reserves.

### AL572.38 — World-model lifecycle and expiry

Apply explicit validity, decay, archival and invalidation rules to transient state while preserving historical episodes and the evidence supporting past beliefs.

### AL572.39 — Situated understanding synthesis

Construct a task-conditioned account of what is observed, inferred, predicted, unknown and disputed, with links to relevant objects, events, goals and constraints.

### AL572.40 — Perceptual cycle closure and audit

Close a perception cycle only when input coverage, processing status, world-state revision, uncertainty, handoff, failures and pending observations are recorded.

## 11. Required artifacts and schemas

ObservationRecord, NativePayloadReference, AcquisitionMetadata, ModalityDescriptor, DecoderExecution, SignalQualityAssessment, SensorHealthRecord, ClockModel, TimeAlignment, CoordinateFrame, CalibrationRecord, TransformRecord, FeatureRecord, SourceSpan, CandidateObject, CandidateEvent, EntityHypothesis, AssociationHypothesis, CommonCauseHypothesis, IdentityTrack, SceneGraph, GeometryModel, LanguageGrounding, WorldStateVariable, StateEstimate, UncertaintyVector, AnomalyRecord, DomainShiftRecord, ActiveObservationRequest, PredictionRecord, CounterfactualRecord, HumanCorrection, MemoryCandidate, PerceptualSynthesis, EvaluationRun and PerceptionCycleClosure.

Every artifact carries stable identity, schema version, source lineage, task scope, temporal validity, model/decoder/calibration version, uncertainty semantics, status, access label and revision. Native payloads and source spans remain retrievable under access policy.

## 12. Acceptance criteria

A future implementation must demonstrate: immutable provenance; modality-specific quality assessment; explicit clock and coordinate calibration; reversible transformations; source-grounded features; multi-hypothesis association; causal binding rather than forced fusion; decomposed uncertainty; time-indexed world state; explicit unknown/missing/occluded semantics; traceable prediction; authorized active perception; domain-shift detection; privacy and rights enforcement; owner-gated memory handoff; and replayable state transitions.

## 13. Implementation boundary

L1 documentary specification only. No executable perception model, sensor driver, multimodal embedding model, SLAM implementation, object tracker, world-model database, active-sensing controller, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
