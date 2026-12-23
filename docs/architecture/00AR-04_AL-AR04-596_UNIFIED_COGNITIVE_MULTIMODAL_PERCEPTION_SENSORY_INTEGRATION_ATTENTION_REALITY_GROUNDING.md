# AL-AR04-596 — Unified Cognitive Multimodal Perception, Sensory Integration, Attention and Reality Grounding

**Identifier:** AL-AR04-596 / AL-596. **Level:** L1 documentary specification. **Parent:** AL-AR04-595. **Knowledge handoff:** AL-588. **World Model:** AL-113. **Action boundary:** AL-575 is the sole authorization boundary for external and physical actions; AL-586 governs execution.

## 1. Purpose

AL-596 defines how the unified cognitive system transforms heterogeneous signals into evidence-bearing percepts and grounded beliefs about the world, its own body and ongoing events. It covers sensing, acquisition, calibration, synchronization, decoding, preprocessing, feature extraction, cross-modal association, fusion, attention, active perception, contradiction handling, uncertainty, grounding, memory and verification.

Perception is not a camera pipeline, object detector, speech recognizer, embedding model, sensor-fusion network or single confidence score. It is an evidence-governed sequence of transformations from raw signal to interpreted belief, with explicit provenance, uncertainty, validity, competing hypotheses and conditions for abstention.

## 2. Unified cognitive identity and shared perceptual state

IThink retains one Cognitive Identity, one shared Working State, one logical Long-Term Memory, one shared World Model and one decision/evidence history. Sensors, modality encoders, attention mechanisms, fusion functions, local robot controllers, models and external perception services are capabilities or evidence sources, not independent minds.

Local processing may be distributed across sensor devices, limbs, edge nodes and compute workers. Each local processor may preserve high-rate raw buffers and modality-specific state, but it does not own an independent canonical world model or cognitive identity. It publishes versioned observations, hypotheses, health indicators and uncertainty into shared contracts. The unified system reconciles them and retains disagreement.

This is a functional architecture specification. It does not assert that a software system has human consciousness, subjective experience or biological perception.

## 3. The perceptual evidence ladder

Every transition remains explicit and independently auditable:

1. **Raw signal:** native sensor payload and acquisition metadata.
2. **Decoded measurement:** typed values with units, encoding and decoder version.
3. **Preprocessed observation:** transformed data with parameters and information-loss record.
4. **Candidate:** detected region, feature, event, contact, acoustic segment or object proposal.
5. **Modality hypothesis:** one sensor's interpretation with its evidence and uncertainty.
6. **Cross-modal association:** a proposed relation between observations from different sources.
7. **Fused percept:** a combined estimate with contribution, dependency, conflict and uncertainty records.
8. **Grounded belief:** a claim linked to the shared World Model, with applicability and evidence limits.
9. **Verified claim:** a claim whose acceptance criteria have been met by independent, task-appropriate evidence.

A later stage cannot retroactively upgrade an earlier artifact. A fused output does not make every input reliable; a semantic label does not prove physical identity; an internally consistent model does not prove correspondence to external reality.

## 4. Sensor and modality coverage

The registry supports, without presuming every platform has every sensor:
- visual: RGB, monochrome, multispectral, event camera, stereo, structured light, time-of-flight, depth and thermal imaging;
- geometric/ranging: LiDAR, radar, ultrasonic, sonar, UWB and laser range;
- inertial/proprioceptive: accelerometer, gyroscope, magnetometer, joint encoder, wheel odometry and motor telemetry;
- contact/interactions: tactile arrays, pressure, force/torque, strain, vibration and slip sensing;
- acoustic: microphone arrays, ultrasound, audio event and speech channels;
- environmental: temperature, humidity, pressure, gas, chemical, radiation and biological sensors;
- external/derived: GNSS, network data, human reports, device logs and remote measurements.

Each modality has its own measurement model, units, sample behavior, calibration, coverage, noise, failure modes, privacy rules and evidence grade. "Multimodal" does not mean all channels are interchangeable or equally authoritative.

## 5. Time, space and calibration contracts

AL-595 governs time scales, clock domains, acquisition/receipt/processing times, synchronization uncertainty and event chronology. AL-594 governs coordinate frames, transforms, map versions, localization and spatial uncertainty. AL-596 consumes those contracts; it does not create competing time or coordinate systems.

Every observation identifies sensor, calibration version, clock domain, acquisition interval, frame, units, decoder, field of view, coverage, health and uncertainty. A sensor sample without adequate temporal and spatial alignment may remain useful as independent evidence but must not be fused as if simultaneous and co-located.

Calibration is versioned and monitored. A factory calibration is not proof that a sensor remains calibrated after impact, thermal change, service, remounting or deformation. Calibration residuals, validity envelope and drift alarms remain available to downstream reasoning.

## 6. Fusion architecture and failure semantics

Fusion may occur at data, feature, state, decision, factor-graph, map or hybrid level. The architecture must state which evidence is combined, which is preserved independently, what dependencies exist, and how failures propagate. Early fusion can preserve detailed complementary information but can spread alignment errors; late fusion can isolate modalities but may discard low-level complementary evidence; hybrid fusion requires explicit provenance and reliability gates.

Fusion must handle missing, delayed, stale, biased, saturated, spoofed, occluded and mutually inconsistent channels. A sensor that produces plausible but wrong values is not equivalent to a sensor that is visibly absent. Health and reliability are evidence-backed estimates, not unreviewable scalar confidence values.

## 7. Uncertainty, conflict and abstention

Keep measurement noise, calibration uncertainty, clock/transform alignment uncertainty, model uncertainty, association ambiguity, missingness and distribution shift distinct where possible. Propagate them through the complete chain and report which claims depend on each source.

When observations disagree, preserve alternatives and diagnose possible causes: different viewpoints, non-overlapping acquisition times, motion, occlusion, reflection, calibration drift, sensor failure, model bias, entity identity ambiguity or genuine change. Do not average incompatible hypotheses into a fictitious consensus.

The system may output UNKNOWN, AMBIGUOUS, CONFLICTED, DEGRADED, STALE, OUT_OF_SCOPE or INSUFFICIENT_EVIDENCE. Abstention is a valid result, not a processing failure.

## 8. Attention and active perception

Attention allocates finite sensing and compute resources. It uses task relevance, expected information gain, uncertainty, novelty, risk, urgency, reliability and resource cost. The system records what it selected, what it ignored, why it selected it, and which unobserved areas remain.

Active perception chooses a potentially informative next observation: viewpoint change, sensor alignment, focus/exposure, sampling rate, modality request, listening interval or contact probe. It estimates expected decision-relevant information gain and balances it against action cost, latency, disturbance and risk. It must define a stopping rule and recognize when more sensing is unlikely to change the answer.

An active-sensing proposal is not an authorization to move a robot, camera, manipulator or external device. Any physical sensing action is governed by AL-575 and AL-586.

## 9. Grounding and reality comparison

A percept becomes grounded only when its entity, event, property or relation is linked to evidence in a declared spatial, temporal and contextual scope. Grounding must distinguish category from instance, visual appearance from physical material, model prior from observation, language reference from sensor evidence, predicted motion from observed motion, and command from physical effect.

The system compares new observations with AL-113's shared World Model and AL-594/AL-595 spatial-temporal state. It records confirmation, contradiction, state change, stale assumptions, coverage gaps and model mismatch. Internal coherence is not reality verification. Independent observations, calibrated instruments, physical measurements or controlled tests may be required for a claim's acceptance.

## 10. Interfaces with the unified cognitive core

- AL-028: runtime dispatch, execution sessions, event handling, retries, checkpoints and resource orchestration; AL-596 does not implement a competing dispatcher.
- AL-050: evidence provenance, lifecycle, source trust and governed promotion.
- AL-071: applicability, runtime guardrails, privilege and safety monitoring.
- AL-101: global goal decomposition, plan construction, comparison and action selection.
- AL-107: uncertainty, risk, abstention and unknown-state handling.
- AL-113: one shared World Model; percepts and grounded beliefs are evidence-bearing updates to it, not a parallel perceptual world model.
- AL-121: skill composition with preserved preconditions, invariants, postconditions, cancellation, failure and recovery.
- AL-AR04-073 and Unified Mind Constitution: one Cognitive Identity, one Working State and one logical Long-Term Memory.
- AL-593: embodied sensing, local limb processing, actuation state and physical-effect evidence.
- AL-594: coordinate frames, maps, localization, geometry and dynamic scene context.
- AL-595: time scales, event time, clock synchronization, temporal uncertainty and historical knowledge cut-offs.
- AL-588: candidate perceptual concepts, sensor models, learned patterns and skills; promotion remains owner-governed.
- AL-575: sole authorization boundary for external and physical actions.
- AL-586: execution governance, monitoring, cancellation and action records.

## 11. Procedures

### AL596.01 — Perceptual task framing and evidence demand

Declare the cognitive question, target entities/events, required perceptual properties, spatial/temporal scope, resolution, latency, confidence/calibration target, acceptable false-positive/negative costs, downstream decision consequence and stopping criteria. Distinguish recognition, detection, localization, tracking, scene understanding, contact verification, speech perception, anomaly sensing and reality-grounding tasks.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.02 — Sensor and modality registry

Register each physical or virtual sensor with stable identity, modality, model, serial/firmware, mount, coordinate frame, field of view, sampling behavior, units, dynamic range, resolution, noise model, calibration version, clock domain, bandwidth, power, health indicators, privacy class and supported failure diagnostics. Sensor identity is not inferred from topic name or data format.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.03 — Raw observation acquisition and immutable capture

Capture original bytes or native measurements, packet/frame boundaries, source timestamps, acquisition metadata, sequence numbers, dropped-sample counters and transport metadata. Preserve raw payload hashes and exact decoding versions; any normalized, denoised, cropped, compressed or resampled derivative is a separate artifact linked to its source.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.04 — Sensor time alignment and asynchronous observation windows

Align multimodal observations using AL-595 clock domains, acquisition times, offset/drift estimates and uncertainty. Define synchronization windows and interpolation/extrapolation policy per modality. Reject or separately represent observations whose temporal separation exceeds the task's justified tolerance.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.05 — Spatial frame alignment and transform provenance

Map each measurement into a declared sensor/body/world frame using AL-594 transforms, calibration revision and transform timestamp. Preserve transform covariance, frame-tree lineage and interpolation age. Do not treat coordinate coincidence as identity or apply transforms across incompatible frame epochs.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.06 — Intrinsic and extrinsic calibration lifecycle

Represent camera intrinsics, distortion, depth scale, LiDAR-camera, camera-IMU, tactile array, microphone array and robot-body extrinsics with method, target, dataset, residuals, uncertainty, validity range and approval. Monitor drift after impact, temperature change, service, remounting and mechanical deformation; calibration is versioned, not assumed permanent.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.07 — Sensor quality and health estimation

Estimate modality-specific health: saturation, clipping, blur, focus, exposure, dead pixels, packet loss, occlusion, contamination, bias, drift, noise, stuck values, thermal state, battery/power, microphone clipping, tactile dead zones and calibration residuals. Keep raw health observations separate from inferred health status.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.08 — Observation decoding and physical unit normalization

Decode raw measurements with versioned format contracts and explicit units, axes, channel order, color space, encoding, bit depth, depth convention, audio sample rate, tactile layout and force/torque convention. Preserve original values and conversion history; invalid or unknown units block metric claims.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.09 — Modality-specific preprocessing and artifact accounting

Apply only task-justified filtering, denoising, demosaicing, rectification, point-cloud filtering, audio enhancement, tactile baseline compensation or resampling. Record parameters, software/model versions, lost information, boundary effects and artifact risks; retain preprocessed source links and avoid treating cleaned data as raw truth.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.10 — Perceptual segmentation and candidate extraction

Generate candidate regions, objects, surfaces, acoustic events, speech segments, contacts, force transitions, gestures and motion primitives with source spans, time intervals, spatial support, model version and uncertainty. A candidate is not yet a confirmed object, event or semantic fact.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.11 — Feature and representation extraction with modality identity

Extract geometric, photometric, spectral, temporal, tactile, kinematic and semantic features while preserving which modality and source samples contributed. Learned embeddings must retain model/version, preprocessing, dimensional contract, masks and source alignment; embedding similarity is not proof of physical equivalence.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.12 — Cross-modal correspondence and entity association

Associate observations from cameras, depth, LiDAR, radar, audio, IMU, encoders, force/torque and tactile arrays with candidate entities/events using spatial-temporal constraints, appearance, motion, geometry and causal context. Preserve alternative matches, unmatched evidence and association scores; do not force a one-to-one mapping when evidence permits multiple explanations.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.13 — Modality-specific hypothesis construction

Construct independent hypotheses from each modality before fusion, including class, instance, geometry, pose, velocity, material/contact attributes, event type, speech content and source-specific confidence/uncertainty. Keep modality-native evidence available so fused agreement does not hide a weak or corrupted branch.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.14 — Fusion strategy selection and dependency declaration

Select early/data-level, feature-level, state-level, decision-level, factor-graph, map-level or hybrid fusion based on alignment, latency, compute, explainability, fault isolation and task requirements. Declare dependency graph and whether modalities provide complementary or redundant evidence; no fusion architecture is universally optimal.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.15 — Uncertainty representation and propagation

Represent measurement noise, calibration covariance, temporal and spatial alignment error, aleatoric uncertainty, epistemic/model uncertainty, association ambiguity, missingness and distribution shift separately where possible. Propagate uncertainty through transforms, feature extraction, association and fused estimates; do not average confidence scores with incompatible semantics.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.16 — Reliability-aware fusion and robust gating

Evaluate modality health, freshness, residual consistency, calibration status, uncertainty, environmental observability and cross-modal agreement. Down-weight, isolate or reject evidence only under a declared rule and retain the rejected observation and reason. A plausible but corrupted sensor may be more dangerous than an absent sensor.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.17 — Contradiction detection and competing perceptual explanations

Detect disagreement in object existence, identity, pose, depth, motion, material, contact, speech, event timing and scene state. Preserve competing hypotheses and source evidence; distinguish expected sensor complementarity, occlusion, viewpoint effects, temporal misalignment, calibration error, model error and genuine world change.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.18 — Missing modality, dropout and graceful degradation

Detect absent, delayed, intermittent, saturated or degraded channels and determine which claims remain observable without them. Produce an explicit degraded perceptual state with reduced scope/resolution and uncertainty. Do not silently substitute stale data or claim nominal multimodal confidence after channel loss.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.19 — Dynamic attention and salience estimation

Allocate perceptual resources using task relevance, uncertainty, novelty, expected information gain, risk, temporal urgency, goal priority, source reliability and computational cost. Preserve why a region/channel was attended or ignored, what evidence was unavailable, and how attention changed the Working State.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.20 — Active perception and next-observation selection

Choose whether to move a sensor, change viewpoint, adjust focus/exposure, request another camera, listen again, touch/probe, sample at a higher rate or wait for a revealing event. Estimate expected reduction in decision-relevant uncertainty against acquisition cost, risk, disturbance, latency and resource limits. A sensing request is not an action authorization.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.21 — Stopping and sufficient-evidence determination

Decide whether additional observations are likely to change the relevant estimate or decision. Compare expected information gain with cost, risk and deadline; define minimum coverage and independent evidence requirements. Stop as insufficient, ambiguous or inconclusive when evidence remains inadequate rather than forcing a label.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.22 — Object, part and material grounding

Ground object and part hypotheses in metric geometry, coordinate frame, scale, surface, affordance, material evidence, persistence and source observations. Distinguish category from instance identity, visual appearance from measured material properties, and a CAD/model prior from current physical observation.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.23 — Event and action grounding

Ground event hypotheses in observed temporal change, spatial participants, state transitions and sensor evidence. Distinguish a command, animation, predicted action, inferred intention, detected motion and independently observed physical effect. Event labels do not establish causal mechanism.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.24 — Language-to-percept grounding

Link spoken/written references, demonstratives, names, descriptions and spatial expressions to candidate entities and observations using dialogue context, time, scene and uncertainty. Preserve unresolved references and alternative referents; language priors must not overwrite contradictory sensor evidence.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.25 — Cross-modal semantic consistency and ontology mapping

Map modality-specific categories to shared concepts through versioned ontology mappings, preserving source labels, granularity, scope and confidence. Do not collapse incompatible taxonomies or treat a mapping as a new verified fact. Unknown labels and out-of-vocabulary entities remain representable.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.26 — Self-perception and proprioceptive integration

Integrate joint encoders, IMUs, force/torque, tactile contact, motor current, temperature and device health to estimate body configuration, contact, load, slippage and internal operating state. Distinguish commanded setpoints, controller-reported state, measured sensor state and independently observed physical effect.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.27 — Audio, acoustic event and speech perception

Represent microphone geometry, sample rate, noise conditions, source separation, localization, speech segments, phonetic/lexical alternatives, speaker hypotheses and non-speech events with time alignment and uncertainty. Speech recognition output is a hypothesis, not proof that the words were spoken exactly or by a particular person.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.28 — Vision, depth and appearance perception

Represent image acquisition, camera model, exposure, illumination, optics, occlusion, depth convention, rolling/global shutter, motion blur, color calibration and image-region provenance. Separate pixel appearance, estimated depth, reconstructed surface and semantic object hypothesis.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.29 — Tactile, force and contact perception

Represent taxel geometry, sensor compliance, calibration, hysteresis, saturation, force/torque frames, contact patch, slip indicators and acquisition latency. Distinguish contact evidence from inferred contact geometry, material, force distribution or impending failure.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.30 — Environmental and chemical/biological sensing

Handle temperature, humidity, pressure, gas, chemical, radiation, biological and other specialized channels with sensor-specific units, calibration, detection limits, response time, cross-sensitivity, contamination, sampling protocol and domain-specific safety. A generic fusion score cannot replace analyte-specific validation.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.31 — Perceptual object persistence and track continuity

Maintain entity hypotheses across frames, viewpoints, occlusion, sensor handoff and temporal gaps with identity uncertainty, re-identification evidence and track lifecycle. Preserve identity switches and split/merge alternatives; do not equate continuous track ID with guaranteed physical identity.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.32 — Reality grounding against shared World Model

Compare new perceptual evidence against the current AL-113 World Model, AL-594 spatial state and AL-595 temporal history. Identify confirmations, updates, contradictions, stale assumptions, unobserved regions and model mismatch; update only through provenance-bearing observations and governed state transitions.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.33 — Observation-to-belief epistemic transition

Record each transition from raw signal to decoded measurement, candidate, modality hypothesis, fused percept, grounded belief and verified claim as distinct typed artifacts. Define acceptance evidence for each transition and prevent a downstream confidence value from retroactively upgrading weak upstream evidence.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.34 — Perceptual memory and episodic consolidation

Store selected observation episodes, cross-modal links, attention choices, errors, calibration context, model versions and outcomes as evidence-bearing candidates. Preserve raw-data retention policy and source links; consolidation creates candidates through AL-588 and does not automatically promote knowledge.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.35 — Distribution shift, novelty and open-set perception

Detect unknown classes, unfamiliar conditions, environmental shift, sensor replacement, unusual noise and unsupported combinations. Keep novelty separate from anomaly, danger or misclassification; trigger abstention, additional sensing or supervised review under declared policy.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.36 — Adversarial, spoofing and deceptive-input assessment

Assess replayed signals, injection, adversarial perturbations, occlusion, spoofing, acoustic playback, sensor blinding, data poisoning and compromised firmware using source integrity, physical plausibility, cross-channel consistency and security evidence. Do not infer malicious intent solely from an anomalous signal.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.37 — Perception latency, resource budgeting and scheduling

Measure acquisition-to-percept latency, queue age, throughput, memory, bandwidth, energy, thermal load and deadline misses per modality and processing stage. Preserve dropped frames and scheduling decisions; resource optimization must not silently lower required evidence quality or violate safety constraints.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.38 — Perceptual verification, benchmark and independent evidence

Validate calibration, detection, localization, association, segmentation, fusion, uncertainty, attention, active sensing, abstention and degraded-mode behavior with representative fixtures, independent ground truth and declared denominators. Separate simulation, offline replay, laboratory, field and physical evidence.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

### AL596.39 — Perceptual decision handoff, safety and authorization

Publish a typed percept with provenance, uncertainty, freshness, validity scope, unresolved conflicts, missing channels, health state and expiry to the unified decision process. A percept, attention choice, suggested viewpoint, semantic interpretation or active-sensing proposal does not authorize an external or physical action; AL-575 and AL-586 remain controlling.

**Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.

## 12. Perceptual maturity and implementation boundary

Maturity is assessed separately for raw acquisition, calibration, synchronization, decoding, modality-specific detection, cross-modal association, fusion, uncertainty calibration, attention, active sensing, grounding, contradiction detection, graceful degradation, security and independent reality verification. High benchmark accuracy in one modality or dataset does not establish reliable multimodal perception in a different environment.

L1 documentary specification only. No sensor driver, camera pipeline, audio model, tactile processor, calibration tool, fusion network, attention runtime, active perception controller, perception database, ontology migration, robot middleware or physical test is created. All experiments remain NOT_STARTED. No GitHub Actions workflow is added.


### AL596.40 — Perceptual belief revision, hindsight control and evidence withdrawal

When later observations, calibration audits, source-integrity checks or independent measurements undermine an existing perceptual belief, create a new belief revision linked to the prior version. Record the triggering evidence, affected raw observations and derivatives, calibration/decoder/model versions, temporal and spatial validity, downstream World Model claims and decisions affected, reviewer/disposition, and whether the cause is a genuine world change, earlier observation error, identity reassociation, model defect, or unresolved ambiguity. Recompute dependent projections as new versioned outputs; do not erase the old belief or its decision history. A withdrawn or downgraded percept must propagate a traceable invalidation notice to dependent claims and candidate knowledge. Historical decision evaluation must use only evidence available at its declared knowledge cut-off; later correction is hindsight and cannot be silently injected into the original decision context. **Inputs:** native sensor observations, registry and calibration versions, time/frame contracts, task context, modality health, prior hypotheses and shared World Model state. **Method:** preserve raw source identity and all transformations; retain modality-native hypotheses and competing associations; propagate uncertainty and validity; evaluate source health, freshness, alignment, coverage, contradiction and task relevance; use AL-107 abstention and AL-050 provenance. **Outputs:** decoded measurement, observation, candidate, modality hypothesis, cross-modal association, fused percept, grounded belief, attention decision, active-sensing proposal or explicit unresolved/invalid result. **Stop conditions:** unknown units, missing provenance, invalid calibration, unbounded temporal/spatial misalignment, failed sensor health, unresolved identity ambiguity, unsupported distribution, privacy restriction, insufficient evidence or absent action authorization blocks dependent claims or physical sensing actions.
