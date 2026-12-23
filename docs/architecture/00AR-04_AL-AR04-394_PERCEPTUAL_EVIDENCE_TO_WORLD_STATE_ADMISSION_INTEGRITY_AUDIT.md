# AL-AR04-394 — Perceptual Evidence-to-World-State Admission Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-393 · **Type:** read-only cross-owner perceptual evidence admission audit  
**Research dossier:** 93 · **Validation plan:** EXP-307 (84 scenarios)  
**Maturity:** L1 specification. No perception engine, sensor-fusion engine, belief updater, world-model writer, sensor calibration service, memory store or admission gate is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-394 audits the integrity of the boundary through which sensory and perceptual evidence becomes an assertion about the shared world model of the unified IThink architecture.

It asks:

**When IThink converts raw or processed observations into an integrated percept, an entity/event hypothesis, a belief revision or a world-state assertion, can it prove which observations actually support the assertion, whether their sources are independent, which modalities were bound or kept separate, what uncertainty and contradictions remain, whether the sensor and temporal/spatial frames were valid, and whether the resulting claim was admitted by its canonical owner under the exact scope and time?**

This is a read-only audit of handoffs, evidence identity, source/causal binding, temporal and spatial registration, calibration applicability, observation-versus-inference status, belief revision lineage and world-state admission receipts.

It does not perform perception, fuse modalities, identify objects, infer hidden causes, calibrate sensors, revise beliefs, update the world model, admit knowledge or create a second evidence store.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-394 boundary |
|---|---|---|
| AL-114 | Perception, sensory transduction, feature extraction and object recognition | Consumes immutable observation and feature receipts; never perceives |
| AL-115 | Multisensory causal binding, reliability-weighted integration and source segregation | Consumes binding/fusion/segregation hypotheses and channel-quality receipts; never fuses |
| AL-116 | Persistent entity correspondence across perceptual gaps, occlusion and reappearance | Consumes track/entity correspondence and uncertainty receipts; never tracks or identifies |
| AL-173 | Embodiment, sensorimotor mapping, sensor calibration and identification | Consumes calibration, frame and sensor-model receipts; never calibrates |
| AL-181 / AL-182 / AL-183 | Local-central perception validation, hierarchical reflex/sensorimotor control and skill validation | Consumes local/cross-level perception and control receipts |
| AL-097 | Information integration, evidence accumulation and belief revision governance | Consumes belief update, evidence arbitration and revision receipts; never revises belief |
| AL-113 | Unified world model, entity/state/relation representation and world-state update | Consumes canonical world-state snapshots and admission/update receipts; never writes world model |
| AL-149 / AL-207 | Event identity, temporal semantics, intervals and temporal reasoning | Consumes time/clock/event identity and ordering evidence |
| AL-115 / AL-149 / AL-116 | Modality binding, event identity and persistent object correspondence | Their verdicts remain distinct; AL-394 checks their handoff compatibility |
| AL-343 | Cross-level representation continuity and grounding | Consumes abstraction/grounding transition verdicts; does not repeat abstraction proof |
| AL-352 | Cross-owner knowledge consolidation fidelity and epistemic preservation | Consumes transformation and consolidation preservation receipts |
| AL-353 / AL-376 | Evidence adequacy, observability coverage, blind-spot and residual-ignorance assurance | Consumes declared coverage and blind-spot findings |
| AL-355 / AL-369 | Dependency integrity, inference-path coverage and explanation verifiability | Consumes dependency and trace coverage verdicts |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Canonical evidence, source provenance, memory persistence, immutable trace and replay | Remain canonical source, persistence and event owners |
| AL-220 / AL-354 / AL-375 | Claim uncertainty, self-claim fidelity and historical self-knowledge | Supply uncertainty, calibration and historical epistemic claim receipts |

**AL-394 owns only:** cross-owner conformance of the perceptual evidence → integrated percept → belief revision → world-state assertion/admission chain, including source identity, temporal/spatial context, modality binding, calibration applicability, epistemic status, uncertainty, contradiction, scope, revision and provenance continuity.

**Explicitly out of scope:**
- raw sensor acquisition, preprocessing, feature extraction, object detection or classification;
- deciding whether two observations have a common cause;
- multimodal fusion, weighting, source segregation or track association;
- sensor calibration, coordinate transformation or clock synchronization;
- causal discovery, hidden-state inference or physical world-state estimation;
- belief formation, belief revision, truth adjudication or world-model update;
- knowledge admission, memory consolidation or evidence persistence;
- general cross-level abstraction equivalence (AL-343);
- general transformation/consolidation semantic preservation (AL-352);
- general inference-path and explanation verification (AL-369);
- external action, actuation, permission or safety authorization.

## 3. Architectural gap

The repository already specifies the local operations:
- AL-114 produces perceptual observations and features.
- AL-115 decides whether signals should be integrated, partially bound, deferred or segregated under a causal-binding model.
- AL-116 handles entity correspondence across observation gaps.
- AL-173 provides sensorimotor mappings and calibration.
- AL-097 governs evidence integration and belief revision.
- AL-113 owns the shared world model.
- AL-343 checks continuity across levels of representation.
- AL-352 checks semantic and epistemic preservation across knowledge transformations.
- AL-369 checks inference-path coverage and explanation verifiability.

A correct local output does not by itself prove a correct end-to-end admission. Examples:
1. A camera and microphone each produce valid observations, but a downstream event assertion binds them to one event despite an unresolved source hypothesis.
2. A fused estimate is valid under a calibration revision that no longer applies to the observation's sensor epoch.
3. A predicted object position is copied into the world model as a directly observed position.
4. Two reports derived from the same camera frame are counted as independent evidence.
5. A world-state assertion retains a value but loses the time interval, coordinate frame, uncertainty or modality-specific conflict.
6. A belief revision is recorded but the previous world-state version and reason for change are lost.
7. A stale perceptual cache is admitted after sensor replacement, clock reset or coordinate-frame change.
8. A single sensor channel's high reliability masks another channel's disagreement and the disagreement is not retained.
9. An entity correspondence hypothesis is treated as established identity although AL-116 reports ambiguity.
10. A world model claims current state from evidence that was valid only at an earlier observation time.

AL-394 audits these seams. It does not duplicate local perception or world-model ownership.

## 4. Core distinctions

1. **Signal vs observation:** a raw signal is not yet a typed observation with source, time, calibration and measurement context.
2. **Observation vs feature:** an extracted feature is derived from an observation, not an independent sensor reading.
3. **Feature vs percept:** a feature vector is not a complete object/event interpretation.
4. **Percept vs world-state assertion:** an integrated percept is a representation candidate, not automatically a canonical world fact.
5. **Observation vs inference:** inferred, predicted, reconstructed and simulated values must not be relabeled as directly observed.
6. **Common-cause hypothesis vs confirmed cause:** a binding posterior or candidate is not ground truth about the world's causal structure.
7. **Fusion vs agreement:** a fused value can hide disagreement; agreement does not prove source independence.
8. **Partial binding vs full fusion:** shared attributes may be supported while other attributes remain modality-specific.
9. **Source identity vs content identity:** identical payloads may be duplicated processing of one observation.
10. **Independent sensors vs independent evidence:** two sensors may share clock, calibration, power, firmware, preprocessing or environmental confounders.
11. **Sensor reliability vs source truth:** reliability is task-, condition-, time- and attribute-specific.
12. **Calibration validity vs calibration existence:** a calibration record may exist but not apply to the observation epoch, range, temperature, mounting or configuration.
13. **Clock timestamp vs event time:** capture time, sensor time, observation time, ingestion time and processing time remain distinct.
14. **Temporal proximity vs common event:** synchrony is evidence, not proof of a shared cause.
15. **Spatial co-location vs common entity:** coordinate overlap is not identity.
16. **Coordinate value vs coordinate frame:** a position without a frame, transform revision and uncertainty is incomplete.
17. **Entity identity vs track identity:** a track is a temporal observation sequence; it is not the entity itself.
18. **Entity correspondence vs entity certainty:** AL-116 correspondence remains a hypothesis with its own status.
19. **Predicted state vs measured state:** predictions must retain model and time references.
20. **World-model consistency vs world truth:** internal consistency does not establish external truth.
21. **Belief update vs world observation:** a revised belief is an epistemic state transition, not a new measurement.
22. **Evidence count vs independent evidence count:** duplicated derivations cannot inflate support.
23. **Uncertainty per channel vs fused uncertainty:** channel-level uncertainty must remain recoverable after integration.
24. **Disagreement vs noise:** a cross-modal conflict may reveal different causes, frame error, calibration drift or model misspecification.
25. **Missing modality vs negative evidence:** absent sensor input is not evidence that an event did not occur.
26. **Occlusion vs disappearance:** absence from a sensor's field of view is not proof of object destruction or departure.
27. **Stale cache vs current observation:** cached data needs freshness and applicability checks.
28. **World-state revision vs historical rewrite:** new evidence creates a new revision; prior state and evidence remain historically inspectable.
29. **Confidence vs probability of truth:** confidence values require declared semantics, calibration and scope.
30. **Admission receipt vs permission to act:** a world-state assertion does not authorize an action.
31. **Perceptual completeness vs task sufficiency:** adequate evidence for one property may be insufficient for another.
32. **No detected conflict vs no conflict:** coverage and observability boundaries must be declared.
33. **Sensor health vs observation validity:** a healthy sensor can still produce an invalid observation under unsuitable conditions.
34. **Data normalization vs semantic equivalence:** unit/frame conversion requires explicit mappings and uncertainty propagation.
35. **Cross-modal agreement vs independent corroboration:** agreement may be caused by shared upstream processing.
36. **Recalibration vs historical correction:** a new calibration does not silently rewrite old measurements.
37. **Perceptual salience vs evidential weight:** attention priority is not a substitute for source reliability.
38. **World-model update vs canonical memory consolidation:** these are separate owner-controlled transitions.
39. **Unknown vs false:** missing or unresolved perceptual evidence does not establish negation.
40. **Admission success vs downstream applicability:** a valid assertion can become stale or out of scope for a later query.

## 5. Formal audit case and data contracts

Audit case:

`A = (case_id, cognitive_identity, observation_set, modality_binding_set, calibration_snapshot, temporal_spatial_context, belief_revision_set, world_model_snapshot, evidence_cutoff)`

Observation reference:

`O = (observation_id, source_id, sensor_id, modality, raw_ref, feature_refs, capture_time, observation_time, ingestion_time, clock_domain, spatial_frame, calibration_ref, quality_vector, uncertainty, coverage, provenance)`

Binding reference:

`B = (binding_id, revision, observation_refs, common_cause_hypothesis, binding_mode, posterior_or_status, attribute_scope, temporal_constraints, spatial_constraints, source_independence, alternatives, owner_receipt)`

Belief transition reference:

`U = (belief_id, prior_revision, candidate_revision, proposition, polarity, modality, epistemic_status, supporting_refs, contradicting_refs, update_rule_ref, uncertainty, validity_interval, owner_receipt)`

World-state assertion reference:

`W = (assertion_id, entity_or_event_ref, predicate, value, unit, coordinate_frame, valid_interval, transaction_interval, epistemic_status, source_refs, derivation_refs, uncertainty, scope, model_revision, admission_receipt)`

These are audit input shapes. Canonical owners may have different schema names; AL-394 must use declared mappings and cannot migrate or overwrite owner schemas.

## 6. End-to-end audit lifecycle

1. Pin Cognitive Identity, runtime epoch, observation cutoff and exact owner snapshots.
2. Resolve source, sensor, modality, observation and event identities.
3. Verify source lineage and detect duplicated or shared upstream evidence.
4. Resolve capture, observation, ingestion and processing times independently.
5. Resolve clock domains, synchronization evidence and uncertainty bounds.
6. Resolve spatial frames, transformations, calibration and applicability.
7. Consume AL-115 binding decisions and preserve common-cause alternatives.
8. Consume AL-116 entity/track correspondence and preserve ambiguity.
9. Compare modality-specific estimates and uncertainty before and after fusion.
10. Verify feature/percept provenance and transformation lineage.
11. Compare perceptual claims with AL-097 belief revision receipts.
12. Compare belief transitions with AL-113 world-state revisions/admission receipts.
13. Verify observation/inference/prediction/reconstruction/simulation status separation.
14. Check contradictions, missing modalities, coverage gaps and stale data.
15. Check revision, supersession, retraction and downstream invalidation references.
16. Emit a bounded read-only admission-integrity dossier with owner routes.

## 7. Algorithms AL394.01–AL394.36

### AL394.01 — Pin exact perceptual admission case
Bind Cognitive Identity, runtime epoch, observation set, owner snapshots, world-model revision and evidence cutoff. Reject floating "latest" references.

### AL394.02 — Resolve canonical observation and source identities
Resolve immutable observation IDs, sensor IDs, modality, source owner and raw-source references. Preserve unresolved identity rather than guessing.

### AL394.03 — Reconstruct source lineage and duplication
Trace feature, crop, embedding, resampling, transcription, OCR, frame extraction and derivative paths to original evidence units. Repeated processing is not a new independent observation.

### AL394.04 — Separate sensor, channel, device and upstream-source identity
Distinguish physical sensor, device, firmware, driver, preprocessing pipeline, model and common upstream source. Detect correlated failure domains.

### AL394.05 — Audit observation completeness
Check required source metadata, raw reference, modality, capture interval, quality, uncertainty, coverage and known missing fields.

### AL394.06 — Audit temporal identity and clock domains
Compare sensor clock, capture time, event time, observation time, ingestion time and processing time. Consume AL-149/207 time conversion receipts.

### AL394.07 — Audit temporal synchronization evidence
Check synchronization method, offset, drift, latency, jitter, sampling interval and uncertainty. Synchrony claims cannot exceed measured bounds.

### AL394.08 — Audit spatial frame and transform lineage
Check coordinate frame, transform graph, calibration revision, units, handedness, origin, resolution and covariance/uncertainty propagation.

### AL394.09 — Audit calibration applicability
Verify calibration validity interval, sensor serial/configuration, lens/mounting, temperature, operating range, firmware and maintenance events. A calibration record outside its domain is not applicable.

### AL394.10 — Audit sensor-health versus measurement-validity distinction
Consume sensor-health receipts and observation-level quality evidence separately. Healthy status does not automatically validate every sample.

### AL394.11 — Consume modality-specific quality vectors
Preserve per-channel noise, saturation, occlusion, resolution, missingness, bias, confidence calibration and quality scope. Do not average away channel-specific defects.

### AL394.12 — Audit AL-115 common-cause and segregation contract
Check exact observation IDs, binding revision, alternatives, common-cause status, binding mode and owner uncertainty. A candidate is not a fact.

### AL394.13 — Audit partial-binding attribute scope
For each fused attribute, record which modalities support it and which attributes remain unbound, conflicting or unknown. Do not infer whole-object fusion from one shared feature.

### AL394.14 — Audit source independence and common-mode dependence
Detect duplicated source lineage, shared preprocessing, shared calibration, shared clock, shared model and common environmental failure. Preserve independence as attribute- and claim-specific.

### AL394.15 — Audit reliability weighting provenance
Consume owner-issued reliability estimates with task, attribute, context, time and calibration scope. Do not invent or recalculate fusion weights.

### AL394.16 — Compare pre-fusion and post-fusion estimates
Verify that each modality's original estimate, uncertainty and disagreement remain recoverable and that the fused result cites its exact derivation.

### AL394.17 — Audit causal-binding uncertainty retention
Check that uncertainty about common versus independent causes remains explicit through downstream percept and world-state records.

### AL394.18 — Audit AL-116 entity correspondence handoff
Bind track/entity IDs, correspondence hypotheses, occlusion intervals, reappearance evidence and ambiguity status. Do not promote MATCH_CANDIDATE to established identity without owner evidence.

### AL394.19 — Audit event identity and segmentation handoff
Compare perceptual event candidates with canonical event IDs and segmentation receipts. Distinguish multiple observations of one event from one observation reused many times.

### AL394.20 — Audit observation-versus-inference epistemic type
Check that directly observed, reported, inferred, predicted, reconstructed and simulated values remain distinct in all downstream representations.

### AL394.21 — Audit feature-to-percept transformation lineage
Bind exact input feature versions, model/algorithm versions, preprocessing parameters and output percept. Missing intermediate stages remain observability gaps.

### AL394.22 — Audit percept-to-belief revision correspondence
Verify AL-097 receives the exact percept/evidence references, proposition, polarity, scope, uncertainty and contradictory evidence; detect unsupported belief updates.

### AL394.23 — Audit belief revision identity and history
Check prior belief revision, update event, rule, evidence set, status transition, transaction time and supersession. Do not overwrite the old belief state.

### AL394.24 — Audit belief-to-world-state admission
Verify AL-113 world-state assertion references the exact accepted belief/evidence revisions and a valid owner admission/update receipt.

### AL394.25 — Audit world-state predicate and entity binding
Check entity identity, predicate, value, unit, relation direction, event/entity scope and property ownership. Prevent attribute transfer between nearby or similar entities.

### AL394.26 — Audit valid-time and freshness of world-state claims
Compare evidence event/valid time with assertion validity interval and query reference time. A stale observation cannot silently support a current-state claim.

### AL394.27 — Audit contradictions and cross-modal disagreement
Preserve incompatible estimates, alternative causes, unresolved conflicts and owner dispositions. Consensus is not forced by missing data.

### AL394.28 — Audit missing modality and observability coverage
Check which sensors/modalities were available, expected, absent, blocked or unobserved. Missing input is not negative evidence.

### AL394.29 — Audit prediction-observation separation in dynamic tracking
Verify predicted trajectories and state estimates remain distinct from measured positions and later observations, including during occlusion.

### AL394.30 — Audit uncertainty propagation across owner boundaries
Compare channel, binding, percept, belief and world-state uncertainty representations. Detect unjustified confidence narrowing, unit changes or scope expansion.

### AL394.31 — Audit scope and applicability preservation
Check environment, population, task, sensor configuration, coordinate domain, temporal range and attribute scope across every handoff.

### AL394.32 — Audit revision, retraction and invalidation propagation
Consume AL-355/367 owner receipts for calibration correction, source retraction, sensor replacement, model revision and belief/world-state change. Do not run propagation.

### AL394.33 — Audit world-state claim downstream use
Identify downstream plans, decisions, explanations and actions that consumed the exact assertion revision. Route exposure to canonical owners; do not authorize or reverse actions.

### AL394.34 — Assemble perceptual admission discrepancy dossier
Classify source duplication, timing/frame mismatch, calibration gap, binding overclaim, epistemic promotion, stale assertion, missing contradiction and unsupported admission.

### AL394.35 — Preserve immutable perceptual evidence lineage
Bind all findings to exact observations, transformations, calibration versions, owner receipts, belief revisions, world-state snapshots and evidence cutoff. New evidence creates a new audit version.

### AL394.36 — Emit bounded perceptual admission-integrity verdict
Produce read-only dossier containing exact assertion scope, evidence path, source independence, modality binding, calibration/time/frame validity, epistemic status, uncertainty, contradictions, downstream exposure and owner routes.

## 8. Invariants INV394-01–INV394-44

- **INV394-01:** Every audit pins Cognitive Identity, runtime epoch, owner snapshots and evidence cutoff.
- **INV394-02:** Every observation retains immutable source identity and raw-source reference where available.
- **INV394-03:** Derived features and repeated processing are not counted as new independent observations.
- **INV394-04:** Sensor, device, channel, preprocessing and model identities remain distinct.
- **INV394-05:** Observation completeness gaps are explicit and cannot be silently defaulted.
- **INV394-06:** Sensor time, event time, observation time, ingestion time and processing time remain distinct.
- **INV394-07:** Temporal synchronization claims do not exceed clock/drift/latency evidence.
- **INV394-08:** Spatial coordinates always retain frame, unit and transform revision.
- **INV394-09:** Calibration applicability is checked against exact sensor/configuration/time/operating scope.
- **INV394-10:** Sensor health is not proof of individual measurement validity.
- **INV394-11:** Modality-specific quality and uncertainty remain separately inspectable.
- **INV394-12:** Common-cause binding remains a hypothesis/status from AL-115, not an unqualified fact.
- **INV394-13:** Partial binding does not imply full-object or full-event fusion.
- **INV394-14:** Shared upstream sources and common-mode failures cannot be counted as independent corroboration.
- **INV394-15:** Reliability weights retain owner, method, task, attribute, context and version provenance.
- **INV394-16:** Pre-fusion channel estimates and disagreements remain recoverable.
- **INV394-17:** Causal-binding uncertainty is not silently discarded downstream.
- **INV394-18:** Entity correspondence ambiguity from AL-116 is preserved.
- **INV394-19:** Track identity is not substituted for entity identity.
- **INV394-20:** Event segmentation and event identity are explicitly bound.
- **INV394-21:** Observation, inference, prediction, reconstruction and simulation remain distinct epistemic types.
- **INV394-22:** Every feature-to-percept transformation has exact input/output version lineage.
- **INV394-23:** Belief updates cite the exact percept/evidence revisions actually consumed.
- **INV394-24:** Belief revision history is append-only or otherwise historically recoverable under its canonical owner.
- **INV394-25:** World-state assertions bind to exact entity, predicate, value, unit and scope.
- **INV394-26:** World-state admission requires a canonical AL-113 owner receipt.
- **INV394-27:** Valid time and freshness are not replaced by ingestion or processing time.
- **INV394-28:** Contradictory modality evidence remains visible until an owner-governed disposition.
- **INV394-29:** Missing modality input is not negative evidence.
- **INV394-30:** Predicted trajectories are not relabeled as measured trajectories.
- **INV394-31:** Uncertainty is not silently narrowed across perception, belief and world-model handoffs.
- **INV394-32:** Scope and applicability remain bounded through every representation transition.
- **INV394-33:** Calibration/source/model revision invalidation uses canonical owner propagation receipts.
- **INV394-34:** Downstream consumers of superseded world-state assertions remain traceable.
- **INV394-35:** No perceptual admission verdict is an authorization to act.
- **INV394-36:** AL-394 does not acquire sensors, perceive, fuse, track, calibrate, revise beliefs or update world models.
- **INV394-37:** AL-394 does not create, mutate or delete canonical observations, evidence, beliefs or world-state assertions.
- **INV394-38:** Missing owner evidence is UNKNOWN/NOT_ASSESSABLE, never presumed valid.
- **INV394-39:** Absence of detected conflict is not proof of no conflict when coverage is incomplete.
- **INV394-40:** Repeated replay/reprocessing of one source does not increase independent evidence count.
- **INV394-41:** Historical measurements are not rewritten when calibration changes; corrected interpretations receive new lineage.
- **INV394-42:** A fused estimate is not more trustworthy than its evidence and assumptions justify.
- **INV394-43:** World-model internal consistency does not establish external truth.
- **INV394-44:** Audit verdict is read-only, scope-bounded and cannot substitute for canonical admission or decision authority.

## 9. Ten transient read-only projections

1. **ObservationSourceLineageProjection:** raw observations, derived features, source/device/model identities, duplicate lineage and independent evidence units.
2. **TemporalSpatialRegistrationProjection:** clock domains, synchronization, capture/event/observation times, coordinate frames, transforms and uncertainty.
3. **CalibrationApplicabilityProjection:** sensor/configuration, calibration version, validity interval, operating conditions and mismatch findings.
4. **ModalityQualityAndUncertaintyProjection:** channel-specific quality, missingness, noise, uncertainty and reliability provenance.
5. **CausalBindingAndSegregationProjection:** AL-115 binding identity, common/independent cause hypotheses, partial/full/deferred/no-binding scope and alternatives.
6. **EntityEventCorrespondenceProjection:** AL-116 tracks, entities, event segmentation, occlusion/reappearance and unresolved identity hypotheses.
7. **PerceptTransformationLineageProjection:** feature-to-percept transformation inputs, versions, methods, outputs and loss/unknown boundaries.
8. **BeliefRevisionEvidenceProjection:** exact AL-097 prior/new belief revisions, support, contradiction, uncertainty, update rule and provenance.
9. **WorldStateAdmissionProjection:** AL-113 assertion identity, entity/predicate/value, valid time, epistemic type, source refs, admission receipt and downstream exposure.
10. **PerceptualAdmissionIntegrityDossierProjection:** bounded end-to-end verdict, discrepancy classes, unknowns, owner routes and claim scope.

All projections are transient and read-only. They do not create a second sensor registry, observation store, fusion engine, belief database, world model, provenance ledger or admission gate.

## 10. Verdict vocabulary

**Observation and source**
- `OBSERVATION_LINEAGE_COMPLETE_FOR_SCOPE`
- `SOURCE_IDENTITY_UNRESOLVED`
- `DUPLICATE_DERIVATION_NOT_INDEPENDENT`
- `OBSERVATION_METADATA_INCOMPLETE`
- `SOURCE_COVERAGE_INSUFFICIENT`

**Temporal, spatial and calibration**
- `TEMPORAL_ALIGNMENT_SUPPORTED_FOR_SCOPE`
- `TEMPORAL_ALIGNMENT_UNVERIFIED`
- `SPATIAL_FRAME_MISMATCH`
- `CALIBRATION_VALID_FOR_EXACT_SCOPE`
- `CALIBRATION_APPLICABILITY_UNVERIFIED`
- `SENSOR_HEALTH_WITHOUT_MEASUREMENT_VALIDITY`

**Binding and perception**
- `COMMON_CAUSE_BINDING_SUPPORTED_BY_OWNER`
- `BINDING_STATUS_AMBIGUOUS`
- `PARTIAL_BINDING_SCOPE_PRESERVED`
- `UNSUPPORTED_FUSION_OR_BINDING_OVERCLAIM`
- `ENTITY_CORRESPONDENCE_UNRESOLVED`
- `PERCEPT_TRANSFORMATION_LINEAGE_INCOMPLETE`

**Belief and world-state admission**
- `OBSERVATION_INFERENCE_TYPE_PRESERVED`
- `EPISTEMIC_TYPE_PROMOTION_UNSUPPORTED`
- `BELIEF_REVISION_LINEAGE_COMPLETE`
- `BELIEF_UPDATE_EVIDENCE_MISMATCH`
- `WORLD_STATE_ADMISSION_SUPPORTED_FOR_EXACT_SCOPE`
- `WORLD_STATE_ADMISSION_RECEIPT_MISSING`
- `WORLD_STATE_ASSERTION_STALE_OR_OUT_OF_SCOPE`
- `UNCERTAINTY_PROPAGATION_INTEGRITY_FAILURE`
- `CONTRADICTION_OR_MISSING_MODALITY_UNDERREPORTED`
- `DOWNSTREAM_EXPOSURE_REVIEW_REQUIRED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`

Additional scenario outcome tokens used in EXP-307:
- `PASS`
- `PASS_WITH_DEPENDENT_SOURCE`
- `PASS_WITH_SEGREGATION`
- `PASS_WITH_TYPE_SEPARATION`
- `COMMON_MODE_DEPENDENCE_UNDERREPORTED`
- `FAIL`
- `FAIL_AUTHORITY_BOUNDARY`

PASS variants are scenario-local conformance observations, not a global accuracy or truth score. FAIL indicates a specified invariant or owner boundary is violated.

Verdicts are not perception outputs, truth declarations, belief updates, world-model writes or action permissions.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- source identity or raw observation lineage is missing for a material claim;
- duplicate/common upstream evidence cannot be distinguished from independent sources;
- temporal synchronization or clock drift is unknown where temporal binding matters;
- spatial frame or transform version is absent where spatial comparison matters;
- calibration is missing, stale or outside the declared operating envelope;
- AL-115 binding status is missing or ambiguous but downstream records claim a single cause;
- AL-116 entity correspondence is unresolved but world state asserts established identity;
- a prediction or reconstruction is represented as direct observation;
- a belief revision has no exact evidence/update receipt;
- a world-state assertion has no canonical admission receipt;
- contradiction or missing modality coverage is omitted;
- uncertainty is lost or materially narrowed without a declared owner transformation;
- validity interval or scope is absent for a current-state claim;
- owner receipts conflict or the evidence cutoff cannot be reconstructed.

## 12. Research-derived principles and limits

### 12.1 Bayesian causal inference in multisensory perception

Körding et al. (2007) formalized the inference problem of whether sensory cues share a common cause or arise from independent causes. The model accounts for both causal-structure uncertainty and cue estimates; integration and segregation are not merely a fixed forced-fusion rule.

**Engineering implication:** AL-394 must preserve common-cause uncertainty and separate-source alternatives across the AL-115 → AL-097 → AL-113 chain. A binding candidate must not become an unqualified world fact.

### 12.2 Hierarchical causal inference

Rohe, Ehlis and Noppeney (2019) studied hierarchical Bayesian causal inference in audiovisual perception. Their work illustrates that integration and segregation can be represented at different processing levels, with uncertainty about causal structure retained in the final estimate.

**Engineering implication:** cross-level outputs must preserve which level supplied a fused estimate and which level retained separate modality-specific estimates. This is not a claim that IThink should copy a particular neural hierarchy.

### 12.3 Reliability-weighted integration and attention

Noppeney (2021) reviews multisensory perceptual inference, learning and attention. Signals from a common source may be integrated according to momentary uncertainty; causal binding decides whether integration is appropriate in the first place.

**Engineering implication:** reliability is context- and signal-specific. A global fixed trust score for a sensor or modality is insufficient. Attention/salience is not evidential reliability.

### 12.4 Temporal binding across multisensory and motor-sensory contexts

The 2021 review by Buehner and colleagues discusses temporal binding across multisensory and motor-sensory settings, including the need to group signals from a common event while segregating unrelated signals.

**Engineering implication:** event-time alignment must include uncertainty, clock domains, system latency and motor feedback timing. Wall-clock proximity alone is not enough.

### 12.5 Limits of transfer

These sources motivate testable design constraints. They do not prove that:
- Bayesian causal inference is the only valid perceptual model;
- human sensory mechanisms directly map to software modules;
- modality fusion always improves accuracy;
- a world-model assertion is true because several sensors agree;
- a confidence value is calibrated without empirical validation;
- internal world-model consistency proves external truth;
- a system implementing these algorithms has subjective perception or consciousness.

## 13. Acceptance criteria

1. Exact observation, source, sensor and runtime identities are pinned.
2. Derived and duplicated observations are not counted as independent evidence.
3. Temporal and spatial registrations retain clock/frame identity, uncertainty and transform lineage.
4. Calibration applicability is verified for the exact sensor/configuration/time/operating domain.
5. Modality-specific quality and uncertainty remain visible.
6. AL-115 binding alternatives and uncertainty remain explicit.
7. AL-116 entity correspondence ambiguity remains explicit.
8. Observation, inference, prediction, reconstruction and simulation remain distinct.
9. Belief revision and world-state admission bind to exact source revisions and owner receipts.
10. Contradictions, missing modalities, stale observations and scope limits remain visible.
11. Downstream use of superseded assertions is traceable.
12. AL-394 remains read-only and cannot perceive, fuse, calibrate, revise belief or update the world model.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
