# AL-AR04-581 — Unified Cognitive Reality Grounding, Perception-to-World Alignment and Evidence-Based Environmental Understanding

**Status:** L1 documentary specification. **Dependency:** AL-580 → AL-579 → AL-578 → AL-577 → AL-576 → AL-575. **Purpose:** connect sensor-grounded observations to the unified world model without confusing detections, tracks, hypotheses and canonical facts.

## 1. Purpose and boundary

AL-581 specifies the evidence pipeline that transforms raw observations into candidate perceptual structures, associates them across time and modalities, grounds them to AL-580 entities and relations, and proposes verified or unresolved updates to the world model.

The pipeline does not claim direct access to reality. It operates under partial observability, finite sensor coverage, calibration error, noise, occlusion, temporal misalignment, ambiguous identity and model limitations. A detection is not an entity; a track is not a canonical identity; a non-detection is not proof of absence; a fused estimate is not a raw observation; a prediction is not an observation.

## 2. Research basis

Scene-representation research emphasizes that the useful representation depends on the task: point clouds may support localization, while obstacle reasoning and complex semantic tasks require richer geometry and object-level meaning [1]. Multi-sensor perception research highlights heterogeneous sensor inputs, calibration, scene fusion and the joint representation of agent and environment [2]. Multi-object tracking research demonstrates that identity continuity, re-identification, occlusion and association uncertainty must be handled together rather than by naive frame-to-frame matching [3–4]. Interactive perception research shows that active sensing and viewpoint changes can resolve ambiguity that passive observation cannot [5]. Probabilistic association and filtering literature provides formal tools for representing uncertainty in target state and data association [6,9,22–26].

The design consequence is a layered evidence architecture: immutable acquisition records; modality-specific detections; calibrated measurement and coordinate transforms; candidate identity associations; track hypotheses; scene-level relations; and owner-governed AL-580 update proposals. Sensor fusion must account for evidence dependence and preserve disagreement. It must not add correlated detections as if they were independent evidence.

## 3. Evidence objects and identity layers

1. **Sensor:** registered acquisition source with capability, calibration, clock, coordinate frame, access policy and lifecycle.
2. **Observation:** immutable source event or payload reference with acquisition metadata.
3. **Detection:** derived candidate feature, region, object, event or measurement linked to source observation and model version.
4. **Track:** time-indexed hypothesis linking detections across observations; track identity is local to tracking context.
5. **Grounding candidate:** evidence-bearing link from detection/track to AL-580 canonical entity.
6. **Scene interpretation:** derived set of entities, geometry, relations, events and context.
7. **World-model proposal:** typed AL-580 assertion addition, revision, contradiction, retraction or unresolved question.

These layers have separate identifiers and lifecycles. A track can be fragmented, merged, terminated or re-identified without automatically changing canonical entity identity. Every transition remains auditable.

## 4. Sensor and observation contract

Every sensor declaration includes modality, sensor ID, capabilities, field of view or coverage, resolution, coordinate frame, clock basis, calibration versions, measurement units, noise/uncertainty model, operating conditions, health state and access policy.

Every observation preserves a raw payload reference or immutable source artifact, integrity digest where available, acquisition event, sensor ID, modality, source timestamp, record timestamp, timestamp uncertainty, calibration reference, collection parameters, environment, privacy label and retention policy. Derived observations must never replace raw evidence.

Calibration validity is time-bounded. Intrinsic/extrinsic parameters, clock offsets and drift, coordinate transforms, measurement units, scale and residual diagnostics are version-pinned. Invalid or stale calibration blocks unsupported canonical grounding; it does not erase the raw observation.

## 5. Perception and association architecture

### 5.1 Detection

Detectors may produce boxes, masks, keypoints, text spans, acoustic events, point clusters, measurements or semantic features. Each result references its source region/time, model version, configuration, coordinate frame, confidence semantics, uncertainty, threshold and known limitations.

### 5.2 Association

Association considers motion, geometry, appearance, semantic class, sensor geometry, time, context and uncertainty. Evidence weights and dependence assumptions are explicit. The system retains competing assignments when a unique match is not supported. A single global score must not conceal incompatible evidence dimensions.

### 5.3 Tracking

Tracks represent hypotheses over time. They include state estimate, uncertainty, supporting detections, missed observations, occlusion, field-of-view transitions, track quality, start/end reason and identity candidates. Re-identification is evidence-based and may remain unresolved.

### 5.4 Grounding

Grounding compares track/detection evidence with AL-580 entity properties, types, temporal validity, spatial state, context and provenance. Similar appearance alone is insufficient. A successful match creates a versioned candidate link; canonical entity reconciliation follows AL-580 ownership and identity governance.

## 6. Multimodal fusion

Fusion operates only after source, clock, calibration and coordinate compatibility are checked. It records input dependencies, alignment uncertainty, transformation version and fusion method. Correlated observations are not treated as independent confirmations. Disagreement remains visible at source level even when a downstream estimate is produced. Missing modality is not negative evidence.

## 7. Change, absence and active perception

Change detection compares versioned scene snapshots and reports bounded before/after evidence. Appearance, movement, deformation, relation change, occlusion, field-of-view exit, sensor dropout and destruction are distinct hypotheses.

A negative observation is meaningful only with declared coverage, sensitivity, search region, detection threshold, time interval and occlusion conditions. Active perception may request additional sensing or information, but any physical interaction or actuation remains separately governed by AL-575. Information-gathering plans do not authorize actions.

## 8. Uncertainty and calibration

Maintain separate uncertainty components for measurement noise, calibration, detection, data association, identity, temporal alignment, spatial registration, modality fusion and model applicability. Confidence calibration is context- and domain-scoped and evaluated against labeled outcomes. Out-of-distribution status, coverage and selective risk are surfaced to consumers. Do not convert an uncalibrated model score into a probability.

## 9. World-model reconciliation

The perception system emits proposals, not silent writes. Each proposal includes canonical entity/relation candidates, evidence, alternative assignments, source lineage, time and context, uncertainty, calibration and model versions, contradictions, privacy labels and required owner. AL-580 decides canonical ontology and assertion lifecycle. AL-579 governs temporal semantics; AL-564 governs causal claims; AL-575 governs all execution authorization.

## 10. Forty procedures AL581.01–AL581.40

### AL581.01 — Perception boundary and acquisition contract

Define the observable domain, sensor modalities, acquisition conditions, sampling policy, resolution, blind spots, latency and source-of-observation boundaries.

### AL581.02 — Sensor and modality registration

Register each sensor or input modality with stable identity, capabilities, calibration state, coordinate frame, clock, uncertainty model, access policy and provenance.

### AL581.03 — Raw observation preservation

Persist immutable observation references and source payload integrity metadata before extraction, normalization, fusion or interpretation.

### AL581.04 — Observation event normalization

Represent acquisition events with source, time, duration, location, modality, acquisition parameters, environment and collection status.

### AL581.05 — Calibration and measurement validity

Evaluate calibration versions, environmental conditions, drift, saturation, noise, units, measurement range and validity before using observations.

### AL581.06 — Perceptual evidence extraction

Extract candidate objects, regions, features, text spans, acoustic events, measurements and scene structures while retaining source alignment.

### AL581.07 — Detection uncertainty representation

Represent detection confidence, predictive uncertainty, ambiguity, sensor noise, occlusion and model limitations as distinct evidence fields.

### AL581.08 — Candidate entity grounding

Generate candidate links from observations to AL-580 entities using typed features, context, temporal compatibility and discriminative evidence.

### AL581.09 — Cross-observation data association

Associate observations across frames, sensors, modalities and sessions while preserving competing assignments and assignment uncertainty.

### AL581.10 — Persistent object tracking

Maintain time-indexed tracks, object state estimates, motion hypotheses, appearance changes, track quality and source observation links.

### AL581.11 — Occlusion and disappearance handling

Distinguish temporary occlusion, field-of-view exit, sensor dropout, missed detection, object removal and unknown disappearance.

### AL581.12 — Re-identification and track continuity

Re-identify returning objects using multiple independent cues and explicit identity confidence without equating track ID with canonical entity ID.

### AL581.13 — Multi-sensor temporal alignment

Align sensor streams using clock models, timestamp uncertainty, synchronization quality and event-time semantics.

### AL581.14 — Multi-sensor spatial registration

Transform observations into common coordinate frames with calibration lineage, transform uncertainty and residual checks.

### AL581.15 — Cross-modal evidence alignment

Align visual, audio, text, tactile, telemetry and spatial evidence to shared entities or events without forcing agreement.

### AL581.16 — Perceptual fusion and conflict preservation

Fuse compatible evidence using declared methods while preserving source-level claims, dependence assumptions and contradictory observations.

### AL581.17 — Scene and relation grounding

Map detected entities, geometry, interactions and spatial configurations to AL-580 typed relations and contextual scene assertions.

### AL581.18 — Change detection and novelty

Detect appearance, disappearance, movement, deformation, state change, new relations and unfamiliar patterns relative to a versioned baseline.

### AL581.19 — Observation-to-world reconciliation

Compare new evidence with current world-model assertions, evaluate compatibility and create evidence-linked update proposals.

### AL581.20 — Identity uncertainty and ambiguity resolution

Maintain multiple candidate identities, discriminative tests, posterior changes, unresolved status and human escalation thresholds.

### AL581.21 — Active perception and information seeking

Select permitted information-gathering requests based on expected uncertainty reduction, cost, risk, observability and task relevance.

### AL581.22 — Repeated observation and verification

Design independent or complementary re-observations to distinguish competing hypotheses and avoid treating duplicated evidence as independent.

### AL581.23 — Negative evidence and detection limits

Represent non-detection only with sensor coverage, sensitivity, occlusion, detection probability, time window and search procedure.

### AL581.24 — Out-of-distribution and sensor fault detection

Detect unfamiliar environments, sensor faults, calibration loss, data corruption, distribution shift and model applicability failures.

### AL581.25 — Perceptual confidence calibration

Evaluate confidence against labeled outcomes, reliability diagrams, selective prediction, coverage and context-specific error rates.

### AL581.26 — Uncertainty propagation into world state

Propagate measurement, association, calibration, timing and model uncertainty into grounded entity, property, relation and state assertions.

### AL581.27 — Perceptual memory and observation indexing

Index immutable observations, derived features, tracklets, scene snapshots and evidence links for retrieval and reproducible reconstruction.

### AL581.28 — Temporal scene reconstruction

Reconstruct time-indexed scenes from asynchronous and incomplete observations without inventing unseen states or erasing gaps.

### AL581.29 — Human-in-the-loop correction

Capture corrections to detections, tracks, identity assignments and scene interpretations as attributed reviewable proposals.

### AL581.30 — Perception pipeline provenance

Trace every detection, feature, association, fused result and world-model proposal to source data, model versions and processing parameters.

### AL581.31 — Privacy and observation governance

Enforce purpose limitation, minimization, retention, access control, sensitive-scene handling and authorized observation policies.

### AL581.32 — World-model update proposal generation

Produce typed additions, revisions, contradictions, retractions and unresolved questions for AL-580 owner-governed processing.

### AL581.33 — Closed-loop grounding quality monitoring

Monitor tracking continuity, calibration, detection quality, identity switches, fusion conflicts, stale evidence and unexplained residuals.

### AL581.34 — Perception-to-reasoning interface

Expose evidence-bearing observations and grounded hypotheses to reasoning modules through typed, versioned, read-only contracts.

### AL581.35 — Perception-to-planning boundary

Provide state estimates and observability limits to planning without granting actuation permission, capability or execution authority.

### AL581.36 — Failure containment and safe degradation

Quarantine faulty sensors, suppress invalid transformations, preserve unaffected evidence and expose reduced observability explicitly.

### AL581.37 — Cross-session and cross-environment transfer

Transfer perception models only with domain, sensor, calibration, viewpoint and environment compatibility checks and negative-transfer tests.

### AL581.38 — Reproducible replay and audit

Replay acquisition and processing from immutable source references, pinned models, calibration and deterministic configuration where possible.

### AL581.39 — Validation dataset and scenario governance

Define representative, adversarial, long-tail, occlusion, ambiguity, calibration and multimodal conflict validation sets with provenance.

### AL581.40 — Perceptual lifecycle and readiness certification

Certify a perception pipeline only against declared scope, calibration, coverage, uncertainty, provenance, privacy and acceptance criteria.

## 11. Readiness and acceptance

A pipeline is certified only for a declared sensor set, modality, environment, task, time horizon and operating conditions. Required evidence includes calibration validity, acquisition coverage, detection metrics, association and identity-switch metrics, tracking continuity, uncertainty calibration, OOD behavior, privacy review, replay artifacts, fault containment, cross-module contract checks and owner-attributed approval.

## 12. Implementation boundary

L1 documentary specification only. No executable sensor pipeline, detector, tracker, SLAM module, fusion engine, active perception controller, calibration service, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
