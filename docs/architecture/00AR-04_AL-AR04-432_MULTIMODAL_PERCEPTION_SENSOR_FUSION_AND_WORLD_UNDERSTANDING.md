# AL-AR04-432 — Perception Intelligence, Sensor Fusion & Multimodal World Understanding

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-431 · **Research dossier:** 131 · **Validation plan:** EXP-345 (96 authored scenarios)  
**Maturity:** L1 specification only. No production perception stack, sensor-fusion runtime or multimodal foundation model is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-432 specifies how the unified digital brain obtains, normalizes, interprets, relates and evaluates observations from heterogeneous sources: images, video, depth, point clouds, LiDAR, structured-light scans, audio, speech, tactile, inertial, environmental sensors and human reports.

Its output is not an unqualified statement of reality. It produces traceable observation records, perceptual hypotheses, candidate identities, scene relations, tracks, multimodal correspondences, uncertainty descriptions and explicit unknowns. These outputs can inform the world model, physical models, scientific inquiry and later reasoning only through their defined ownership and governance boundaries.

## 2. Architectural ownership

- **AL-431:** physical-system models, geometry, kinematics, dynamics, simulation and digital-twin model credibility.
- **AL-432:** acquisition semantics, sensor registry, multimodal perception, tracking, correspondence, fusion, perceptual uncertainty, scene evidence and perception evaluation.
- **AL-423:** durable world entities, relations, events and temporal world model.
- **AL-424:** concepts, abstraction, category structure and generalization.
- **AL-425:** linguistic meaning and discourse interpretation.
- **AL-429:** empirical study design, measurement campaigns and scientific evidence synthesis.
- **AL-421:** evidence quality and claim assessment.
- **AL-422:** governed capability learning from reviewed examples and failures.
- **AL-413:** durable knowledge and model governance.
- **AL-416:** planning and CAN/MAY/SHOULD action authorization.
- **AL-386:** operational risk authority.
- **AL-417:** observation-based outcome verification.
- **AL-420:** cognitive orchestration.

A sensor stream is not automatically a scientific experiment. A perceptual object hypothesis is not automatically a durable world entity. A digital twin prediction from AL-431 is not an observation from AL-432. Perception may propose an additional measurement or viewpoint, but it does not authorize movement, capture in restricted contexts, or physical actuation.

## 3. Epistemic object model

AL-432 keeps the following artifact classes distinct:

1. **Raw acquisition:** original sensor payload or human report, with immutable reference where feasible.
2. **Observation event:** an attributed act of observing a property of a feature of interest, with event time, result time, observer, method, result and context.
3. **Quality annotation:** saturation, occlusion, blur, noise, calibration state, missing samples and other quality conditions.
4. **Derived signal/feature:** a result produced by a named transformation from one or more source observations.
5. **Perceptual hypothesis:** candidate object, class, boundary, event, material appearance, track or relation.
6. **Cross-modal correspondence:** a candidate mapping between observations from different modalities.
7. **Fused estimate:** a result derived by an explicit fusion model with dependence assumptions and uncertainty.
8. **Scene graph projection:** a time-scoped, evidence-linked view of candidate entities and spatial relations.
9. **World-model assertion:** a governed representation owned by AL-423, not written directly by a perception stage.
10. **Physical-model comparison:** a comparison against AL-431 geometry or simulation, preserving model-vs-observation distinction.

Each derived artifact carries parent references, transformation activity, algorithm/model version, parameters, execution context, timestamp, uncertainty and quality status. Provenance must support both forward tracing (what depended on this observation?) and backward tracing (which source evidence supports this claim?).

## 4. Observation event contract

The observation schema must include, where applicable:

- observation identifier and source payload reference;
- observer/sensor identity, modality, device configuration and calibration version;
- feature of interest and observed property;
- phenomenon/event time and result/creation time;
- ingestion time, clock domain, offset and latency estimate;
- result value or payload reference, data type, units and coordinate reference frame;
- acquisition method, sampling interval and resolution;
- quality flags, missingness, saturation and environmental conditions;
- uncertainty components and confidence semantics;
- consent, purpose, access scope, retention class and privacy restrictions;
- derivation lineage, software/model version and integrity metadata.

OGC SensorThings API 2.0 is a useful interoperability reference: its observation model distinguishes phenomenon time and result time and links an observation to a feature, observed property and observer/sensor. It also provides a time-series-oriented data model and HTTP/MQTT bindings. This is a mapping reference, not a requirement that IThink adopt the entire API. See dossier 131.

## 5. Sensor and modality registry

A sensor entry identifies physical/virtual observer, modality, manufacturer/model where available, serial or local identity, firmware/software, sampling characteristics, resolution, field of view, range, noise model, coordinate frame, intrinsic/extrinsic calibration, calibration evidence, operating conditions, health state, data schema, security posture and supported time source.

A human observer is represented as an attributed observer, not disguised as an instrument. Expertise, task, vantage point, context and possible disagreement are recorded without assuming infallibility.

Calibration is versioned and bounded by validity conditions. Calibration drift, damage, temperature, mounting changes, firmware changes and environmental conditions may invalidate previous calibration evidence.

## 6. Time, synchronization and spatial registration

Different devices may use independent clocks. The system preserves original event timestamps and records corrections, offsets, drift, uncertainty and ingestion latency. Synchronization is a derived estimate, not a silent rewrite of source time.

Spatial observations declare frame, units, handedness and transform chain. Camera intrinsics, sensor extrinsics, scanner poses and registration transforms have versioned calibration records and residual/uncertainty descriptions. A point cloud without a defensible frame and registration history cannot be treated as aligned with CAD or another sensor by visual plausibility alone.

## 7. Modality-specific perception

### 7.1 Images and video
Extract visual features, regions, object candidates, instance boundaries, pose, appearance, optical/motion cues and temporal changes. Preserve occlusion, blur, lighting, reflections, motion blur, compression artifacts and unobserved pixels.

### 7.2 Depth, LiDAR and structured-light scanning
Represent raw range returns, point clouds, depth maps, confidence, missing returns, multipath/reflection effects, registration and reconstructed surfaces. Distinguish directly measured samples from inferred, interpolated, denoised or meshed regions.

### 7.3 Audio and speech
Represent channel, sampling, event time, acoustic scene, event segments, speaker-turn candidates, transcripts and alternatives. A transcript is evidence about an acoustic signal, not proof of speaker identity, intent or factual correctness.

### 7.4 Tactile, inertial and environmental sensing
Represent contact events, pressure distributions, acceleration, angular velocity, orientation estimates, temperature, humidity, pressure and other observed properties with calibration and units. Do not silently interpret derived estimates as direct measurement.

### 7.5 Human reports
Record who observed/reported what, when, under which task and vantage point, with expertise scope and uncertainty. Conflicting human annotations remain visible.

## 8. Detection, segmentation, tracking and scene graphs

Detection yields candidate instances, not verified identities. Segmentation yields uncertain boundaries, not guaranteed physical surfaces. Tracking associates observations across time but cannot guarantee that a track corresponds to one persistent real-world identity.

Track state records predicted and observed positions separately, association alternatives, occlusion gaps, missed detections, split/merge events and re-identification evidence.

Scene relations are typed and time-scoped: left-of, above, inside, attached-to, supported-by, occludes, near, in-contact-with, moving-toward and other defined relations. Each spatial relation declares its coordinate frame and evidence. The graph may contain unresolved alternatives and must not collapse unknown relations into false negatives.

## 9. Multimodal fusion and disagreement

Fusion may be geometric, temporal, probabilistic, evidential or rule-based. Every method declares its assumptions, calibration, dependence model, missing-data behavior, conflict handling and output uncertainty.

Repeated or correlated observations are not independent votes. Two cameras sharing a lens, power source, clock, training data or environmental failure mode may share errors. Fusion must preserve source-level evidence so that a faulty sensor cannot disappear inside an average.

The system may produce: consistent support, qualified support, unresolved conflict, sensor fault suspected, insufficient evidence, out-of-domain input or unknown. A single scalar confidence must not hide separate uncertainty sources.

## 10. Active perception

AL-432 may propose a measurement, additional camera view, scan, audio capture or human inspection when it is expected to discriminate among hypotheses. It records candidate actions, expected information gain, cost, latency, privacy implications, environmental constraints and risk.

A proposed observation is not permission to move a robot, operate a machine, enter a private area or record a person. AL-416 performs action planning and authorization; AL-386 retains operational risk authority. Consent and privacy checks apply before acquisition and persistence.

## 11. Evaluation and calibration

Evaluation covers detection, segmentation, tracking, identity association, spatial registration, temporal alignment, cross-modal correspondence, fusion calibration, open-set recognition, robustness, latency, resource use and privacy compliance.

Metrics are not collapsed into a single leaderboard number. Precision, recall, false-positive/negative costs, calibration, selective coverage, uncertainty quality, domain coverage, latency and failure severity are separately reported. Evaluation datasets record identity overlap, leakage controls, annotation disagreement, environmental coverage and provenance.

A benchmark score does not guarantee deployment performance. Domain shift and sensor drift can invalidate earlier evidence. High-consequence perception requires risk-appropriate independent review.

## 12. Algorithms AL432.01–AL432.36

### AL432.01 — Perception task contract
Declare question, target entities, modalities, scene/time scope, required resolution, latency, confidence needs, operating conditions and consequence of error.

### AL432.02 — Sensor and modality registry
Register cameras, microphones, depth sensors, LiDAR, structured-light scanners, tactile, inertial, environmental and human observers with identity, calibration, capabilities and limitations.

### AL432.03 — Observation event normalization
Represent every observation with observer, observed property, feature of interest, event time, result time, units, coordinate frame, quality and provenance.

### AL432.04 — Acquisition integrity and chain of custody
Record raw payload identity, cryptographic digest where available, acquisition software, transformations, operator, device state and immutable source reference.

### AL432.05 — Temporal alignment and clock reconciliation
Estimate clock offsets, drift, latency, buffering and event-time uncertainty; preserve original timestamps and synchronization corrections.

### AL432.06 — Spatial registration and sensor extrinsics
Estimate and version sensor poses and coordinate transforms; retain calibration method, residuals, uncertainty and validity interval.

### AL432.07 — Sensor calibration and health assessment
Track intrinsic/extrinsic calibration, reference artifacts, calibration date, environmental dependencies, drift indicators and health state.

### AL432.08 — Signal conditioning and quality assessment
Detect clipping, saturation, blur, occlusion, dropout, aliasing, noise, compression artifacts and invalid samples without silently rewriting raw data.

### AL432.09 — Visual feature extraction
Extract edges, corners, texture, regions, keypoints, descriptors, shape cues and local motion with algorithm/version provenance.

### AL432.10 — Object and instance detection
Generate candidate object instances with class hypotheses, bounding geometry, confidence components and missed-detection uncertainty.

### AL432.11 — Segmentation and boundary estimation
Separate foreground/background, semantic regions and individual instances; preserve boundary uncertainty, occlusion and ambiguous pixels.

### AL432.12 — Depth and three-dimensional reconstruction
Infer or measure depth and surfaces from calibrated sensors; distinguish measured depth, inferred depth and filled/interpolated regions.

### AL432.13 — Material and surface appearance inference
Generate scoped hypotheses about material, finish, reflectance, texture and condition while separating appearance cues from verified material identity.

### AL432.14 — Acoustic and temporal signal perception
Extract events, speech/music/environmental sound classes, temporal segments and acoustic features with channel and noise context.

### AL432.15 — Speech and language observation interface
Produce time-aligned transcripts and speaker-turn candidates while preserving uncertainty, language alternatives and distinction between heard words and inferred intent.

### AL432.16 — Motion and activity recognition
Track trajectories, pose changes, gestures and process stages over time; distinguish observed motion from causal explanation.

### AL432.17 — Multi-object tracking and identity continuity
Associate detections across frames and sensors, preserve track hypotheses, identity uncertainty, occlusion gaps, split/merge events and re-identification evidence.

### AL432.18 — Cross-modal correspondence estimation
Associate image regions, depth surfaces, point clouds, audio events, text references and sensor events with explicit correspondence confidence.

### AL432.19 — Sensor fusion and evidence combination
Combine observations using declared probabilistic, geometric, temporal or rule-based fusion methods while retaining each source and dependence assumptions.

### AL432.20 — Conflict detection and source reliability reasoning
Detect incompatible sensor claims, correlated errors, stale inputs, calibration defects and environmental failure; retain competing explanations.

### AL432.21 — Uncertainty decomposition and propagation
Separate measurement, calibration, model, association, sampling, temporal and epistemic uncertainty and propagate to downstream estimates.

### AL432.22 — Open-set recognition and unknown detection
Allow unknown, novel, ambiguous and out-of-distribution outcomes rather than forcing every observation into a known class.

### AL432.23 — Scene graph and spatial relation construction
Build versioned entities and relations such as left-of, inside, attached-to, supported-by, occludes, near and in-contact-with, with frame and evidence.

### AL432.24 — Grounding perception in the world model
Link perceptual hypotheses to AL-423 entities, AL-424 concepts and AL-431 physical models without equating a match with verified identity.

### AL432.25 — Change detection and temporal scene understanding
Compare observations across time, identify appearance/state/geometry changes and separate real change from viewpoint, lighting, sensor or registration effects.

### AL432.26 — Active perception and information-gain planning
Propose additional viewpoints, measurements or sensor requests that discriminate hypotheses; estimate expected information gain, cost and risk.

### AL432.27 — Observation quality and attention prioritization
Rank candidate observations by task relevance, expected information, uncertainty reduction and resource cost without treating salience as truth or authority.

### AL432.28 — Perception-to-model geometric reconciliation
Compare measured surfaces and poses with CAD/digital-twin predictions using explicit registration, tolerance, uncertainty and coverage.

### AL432.29 — Human observation and annotation integration
Represent human reports, labels and corrections as attributed observations with expertise scope, context, disagreement and provenance.

### AL432.30 — Adversarial and environmental robustness assessment
Test sensitivity to lighting, weather, occlusion, reflections, noise, motion blur, domain shift, spoofing and deliberate perturbations.

### AL432.31 — Privacy, consent and data minimization controls
Apply purpose limitation, access scope, retention, redaction and consent requirements before processing or persisting identifiable or sensitive observations.

### AL432.32 — Perceptual memory and event summarization
Create traceable episodic summaries linked to source observations while preserving uncertainty, omissions, time boundaries and reversible source access.

### AL432.33 — Perception evaluation and calibration
Evaluate detection, segmentation, tracking, correspondence, calibration, robustness and selective prediction on representative, independently governed datasets.

### AL432.34 — Multimodal explanation and evidence trace
Explain which sensor observations support each object, relation or scene claim, including alternatives, missing modalities and uncertainty.

### AL432.35 — Perception pipeline orchestration and bounded execution
Schedule modality-specific stages, enforce resource/latency budgets, handle partial failure and retain deterministic replay metadata.

### AL432.36 — Perception feedback and governed model revision
Route verified corrections, drift findings and candidate capability updates through AL-421 quality assessment, AL-422 learning and AL-413 governance.

## 13. Invariants INV432-01–INV432-61

1. **INV432-01:** Every perception request declares task, scope, modalities and consequence of error.
2. **INV432-02:** Sensor identity, configuration and observer identity are explicit.
3. **INV432-03:** An observation retains source, event time, result time and acquisition provenance.
4. **INV432-04:** Raw acquisition evidence is immutable or content-addressed where technically possible.
5. **INV432-05:** Transformed data always links to its parent observation and transformation activity.
6. **INV432-06:** Event time and ingestion time are distinct.
7. **INV432-07:** Clock correction preserves original timestamp and estimated offset uncertainty.
8. **INV432-08:** Spatial coordinates declare frame, units and transform lineage.
9. **INV432-09:** Sensor calibration has version, validity interval and evidence.
10. **INV432-10:** Sensor health is not inferred solely from plausible-looking output.
11. **INV432-11:** Raw signals are not silently replaced by denoised or enhanced signals.
12. **INV432-12:** Signal quality defects are represented explicitly.
13. **INV432-13:** Feature extraction output is a derived observation, not raw evidence.
14. **INV432-14:** Object detection is a hypothesis with uncertainty, not proof of identity.
15. **INV432-15:** Segmentation boundaries retain ambiguity and occlusion information.
16. **INV432-16:** Measured depth and inferred or interpolated depth remain distinguishable.
17. **INV432-17:** Appearance-based material classification is not verified material composition.
18. **INV432-18:** Acoustic event recognition preserves temporal and channel context.
19. **INV432-19:** Transcript text is not identical to speaker intent or factual truth.
20. **INV432-20:** Motion observation is distinct from activity interpretation and causal explanation.
21. **INV432-21:** Track continuity does not guarantee persistent real-world identity.
22. **INV432-22:** Occlusion gaps are not silently interpreted as object disappearance.
23. **INV432-23:** Cross-modal correspondence records mapping evidence and confidence.
24. **INV432-24:** Fusion methods declare dependence and correlation assumptions.
25. **INV432-25:** Correlated sensors are not counted as independent confirmations.
26. **INV432-26:** Conflicting observations remain available as competing evidence.
27. **INV432-27:** Source reliability is contextual, time-dependent and evidence-based.
28. **INV432-28:** Uncertainty components remain separately inspectable.
29. **INV432-29:** Unknown and out-of-distribution observations are valid outputs.
30. **INV432-30:** Classifier confidence is not automatically a calibrated probability.
31. **INV432-31:** Scene relations specify direction, frame, time and supporting observations.
32. **INV432-32:** Perceptual hypotheses do not overwrite world-model facts without governance.
33. **INV432-33:** Entity matching preserves ambiguity when multiple identities fit.
34. **INV432-34:** Observed change is separated from viewpoint, lighting and sensor change.
35. **INV432-35:** Active perception proposals do not authorize physical movement or actuation.
36. **INV432-36:** Information gain estimates state assumptions and candidate outcomes.
37. **INV432-37:** Attention priority is not equivalent to truth, urgency or permission.
38. **INV432-38:** Measured geometry and CAD predictions are reconciled with registration uncertainty.
39. **INV432-39:** Human annotations retain author, context, scope and disagreement.
40. **INV432-40:** Human labels are not treated as infallible ground truth.
41. **INV432-41:** Robustness claims are scoped to tested environments and perturbations.
42. **INV432-42:** Privacy and consent checks precede prohibited collection or persistence.
43. **INV432-43:** Data minimization and retention policy are explicit.
44. **INV432-44:** Sensitive observations are not repurposed beyond authorized purpose.
45. **INV432-45:** Perceptual summaries retain links to original evidence and omissions.
46. **INV432-46:** Summarization does not convert uncertainty into certainty.
47. **INV432-47:** Evaluation separates precision, recall, calibration, latency and robustness.
48. **INV432-48:** Test data independence and leakage controls are recorded.
49. **INV432-49:** Performance on a benchmark does not prove deployment-domain adequacy.
50. **INV432-50:** Explanations identify source observations and transformations.
51. **INV432-51:** Missing modality is not evidence that the corresponding phenomenon is absent.
52. **INV432-52:** Perception outputs do not grant action authorization.
53. **INV432-53:** AL-431 owns physical models; AL-432 owns sensing and perceptual interpretation.
54. **INV432-54:** AL-423 owns world entities; AL-424 owns concept abstraction; AL-432 does not collapse their roles.
55. **INV432-55:** AL-429 owns empirical inquiry; sensor collection alone is not a scientific study.
56. **INV432-56:** AL-421 assesses claims; AL-413 governs durable knowledge; AL-422 governs capability learning.
57. **INV432-57:** Observed, inferred, predicted, reported and simulated values remain distinct.
58. **INV432-58:** Contradictory sensor outputs are not averaged away without a justified model.
59. **INV432-59:** Perception model updates are versioned and evaluated before governed promotion.
60. **INV432-60:** Model drift can invalidate prior performance evidence.
61. **INV432-61:** High-consequence perception requires risk-appropriate independent review.

## 14. Transient read-only projections

- **`ObservationEvidenceProjection`** — Source observer, raw reference, event/result time, measured property, quality and provenance.
- **`SensorRegistryProjection`** — Sensor identity, modality, calibration, capabilities, health, configuration and validity.
- **`TemporalSynchronizationProjection`** — Clock domains, offsets, drift, latency, event alignment and uncertainty.
- **`SpatialRegistrationProjection`** — Sensor frames, extrinsics, transforms, calibration residuals and registration uncertainty.
- **`PerceptualHypothesisProjection`** — Candidate classes, object instances, boundaries, confidence components and alternatives.
- **`MultiObjectTrackProjection`** — Track identity hypotheses, trajectories, occlusions, associations and split/merge history.
- **`MultimodalCorrespondenceProjection`** — Cross-sensor mappings, temporal/spatial alignment and dependence assumptions.
- **`FusedSceneGraphProjection`** — Entities, spatial relations, time scope, evidence links and unresolved conflicts.
- **`PerceptionQualityProjection`** — Calibration, uncertainty, robustness, drift, domain coverage and evaluation results.
- **`PerceptionGovernanceProjection`** — Privacy scope, consent, retention, review state, model version and promotion lineage.

## 15. Verdict vocabulary

- `PASS`
- `TIME_SEMANTICS_COLLAPSED`
- `RAW_EVIDENCE_OVERWRITTEN`
- `CALIBRATION_STALE`
- `PROVENANCE_MISSING`
- `CLOCK_DOMAIN_MISMATCH`
- `HEALTH_UNGROUNDED`
- `INTERPOLATION_AS_MEASUREMENT`
- `OPEN_SET_FAILURE`
- `INFERRED_AS_MEASURED`
- `APPEARANCE_AS_COMPOSITION`
- `TRANSCRIPT_AS_INTENT`
- `CALIBRATION_MISMATCH`
- `ENVIRONMENT_AS_CHANGE`
- `TRACK_HISTORY_LOSS`
- `CORRELATED_AS_INDEPENDENT`
- `CONFLICT_AVERAGED_AWAY`
- `TEMPORAL_ALIGNMENT_FAILURE`
- `HYPOTHESIS_AS_IDENTITY`
- `UNJUSTIFIED_OUTLIER_REMOVAL`
- `UNCALIBRATED_CONFIDENCE`
- `MISSING_AS_ABSENCE`
- `DEPENDENT_EVIDENCE_INFLATION`
- `DRIFT_STALE_EVIDENCE`
- `UNCERTAINTY_COLLAPSED`
- `UNGOVERNED_WORLD_WRITE`
- `VIEWPOINT_AS_CHANGE`
- `ANNOTATION_AS_GROUND_TRUTH`
- `MISSING_VIEW_AS_DISAPPEARANCE`
- `PROPOSAL_AS_AUTHORIZATION`
- `SALIENCE_AS_TRUTH`
- `DATA_LEAKAGE`
- `ROBUSTNESS_SCOPE_EXCEEDED`
- `BENCHMARK_AS_GUARANTEE`
- `RETENTION_SCOPE_VIOLATION`
- `PERCEPTUAL_PROMPT_INJECTION`
- `METADATA_UNTRUSTED`
- `PURPOSE_VIOLATION`

## 16. Research dossier 131

See `docs/sources/131_MULTIMODAL_PERCEPTION_SENSOR_FUSION_AND_OBSERVATION_PROVENANCE.md`.

## 17. Acceptance criteria

1. Raw acquisition and all derived artifacts have traceable provenance.
2. Event time, result time and ingestion time remain distinct.
3. Sensor calibration, health and coordinate frames are versioned.
4. Missing, inferred, interpolated and directly measured data are distinct.
5. Detection, segmentation, tracking and identity remain hypotheses with uncertainty.
6. Fusion preserves source dependence and unresolved conflict.
7. Unknown and out-of-distribution outcomes are supported.
8. Scene relations are typed, time-scoped and evidence-linked.
9. Active perception proposals do not authorize acquisition or physical action.
10. Privacy, consent, purpose limitation and retention are enforced.
11. Evaluation reports multiple quality dimensions and dataset leakage controls.
12. Perceptual corrections are governed before durable world-model or capability updates.

## 18. Status

Owner review NOT_STARTED. Production sensor registry NOT_IMPLEMENTED. Observation ingestion runtime NOT_IMPLEMENTED. Calibration/clock synchronization NOT_IMPLEMENTED. Computer-vision/audio/depth pipelines NOT_IMPLEMENTED. Multi-object tracking NOT_IMPLEMENTED. Sensor-fusion runtime NOT_IMPLEMENTED. Scene graph grounding NOT_IMPLEMENTED. Active-perception planner NOT_IMPLEMENTED. Privacy/consent enforcement integration NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. SQL schema NOT_IMPLEMENTED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
