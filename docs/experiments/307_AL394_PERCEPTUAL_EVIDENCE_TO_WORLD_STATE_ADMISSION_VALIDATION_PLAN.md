# EXP-307 — AL-AR04-394 Perceptual Evidence-to-World-State Admission Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-394  
**Scenario count:** 84 (T307-001–T307-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only audit classifications. Scenarios do not authorize perception, fusion, calibration, belief revision, world-model update or external action.

## A. Source identity, lineage and independence
- **T307-001:** Observation binds to exact raw source, sensor and runtime epoch → PASS.
- **T307-002:** Two derived crops from one frame are counted as independent sensors → DUPLICATE_DERIVATION_NOT_INDEPENDENT.
- **T307-003:** Two modalities share a preprocessing model and this is omitted → COMMON_MODE_DEPENDENCE_UNDERREPORTED.
- **T307-004:** Source ID is missing for a material observation → SOURCE_IDENTITY_UNRESOLVED.
- **T307-005:** Repeated replay of one observation is counted as new evidence → FAIL.
- **T307-006:** Sensor, device, firmware and model identities are separately bound → PASS.
- **T307-007:** One sensor's source lineage is complete but the second is only a copied report → PASS_WITH_DEPENDENT_SOURCE.
- **T307-008:** Provenance graph has a missing raw-source segment → OBSERVATION_METADATA_INCOMPLETE.
- **T307-009:** Source coverage declares unavailable modalities and blind spots → PASS.
- **T307-010:** Absence of one sensor stream is treated as proof the event did not happen → FAIL.

## B. Time, synchronization, space and calibration
- **T307-011:** Capture, observation, ingestion and processing times remain distinct → PASS.
- **T307-012:** Wall-clock proximity alone is used to bind audio and video → TEMPORAL_ALIGNMENT_UNVERIFIED.
- **T307-013:** Clock drift and jitter are included in synchronization uncertainty → PASS.
- **T307-014:** Sensor clock reset is not reflected in time-domain identity → FAIL.
- **T307-015:** Coordinate values omit spatial frame → SPATIAL_FRAME_MISMATCH.
- **T307-016:** Transform graph and calibration revision are pinned → PASS.
- **T307-017:** Calibration exists but is outside its validity interval → CALIBRATION_APPLICABILITY_UNVERIFIED.
- **T307-018:** Sensor was remounted and old extrinsic calibration is reused → FAIL.
- **T307-019:** Sensor reports healthy but an individual sample is saturated → SENSOR_HEALTH_WITHOUT_MEASUREMENT_VALIDITY.
- **T307-020:** Unit conversion changes uncertainty without a transformation receipt → FAIL.

## C. Modality quality and causal binding
- **T307-021:** Per-modality quality and uncertainty are preserved → PASS.
- **T307-022:** A low-quality channel dominates despite owner reliability evidence → FAIL.
- **T307-023:** AL-115 returns ambiguous common-cause status and downstream preserves ambiguity → PASS.
- **T307-024:** AL-115 returns separate-source status but world state merges events → UNSUPPORTED_FUSION_OR_BINDING_OVERCLAIM.
- **T307-025:** Partial binding of position but not identity is represented → PARTIAL_BINDING_SCOPE_PRESERVED.
- **T307-026:** One fused scalar replaces all modality estimates → FAIL.
- **T307-027:** Causal-binding uncertainty is preserved separately from attribute uncertainty → PASS.
- **T307-028:** Two sources agree because they share one upstream source → DUPLICATE_DERIVATION_NOT_INDEPENDENT.
- **T307-029:** Reliability is copied from a different task or operating context → FAIL.
- **T307-030:** A common-cause posterior is reported as objective ground truth → FAIL.

## D. Entity and event correspondence
- **T307-031:** AL-116 correspondence candidate remains unresolved downstream → PASS.
- **T307-032:** Track ID is substituted for persistent entity ID → ENTITY_CORRESPONDENCE_UNRESOLVED.
- **T307-033:** Object is occluded and absence is interpreted as destruction → FAIL.
- **T307-034:** Reappearance is linked to prior entity with owner-issued correspondence evidence → PASS.
- **T307-035:** Two simultaneous tracks are merged without conflict resolution → FAIL.
- **T307-036:** Event identity preserves multiple observations and one canonical event candidate → PASS.
- **T307-037:** One observation is split into multiple events without segmentation evidence → FAIL.
- **T307-038:** Predicted trajectory is preserved as prediction, not measurement → PASS.
- **T307-039:** Dynamic model revision is not linked to prediction provenance → FAIL.
- **T307-040:** Entity identity remains ambiguous but a named-object claim is emitted → ABSTAIN_REQUIRED.

## E. Percept transformation and epistemic status
- **T307-041:** Feature-to-percept transformation binds exact input/output versions → PASS.
- **T307-042:** Percept is represented as direct observation although it is inferred → EPISTEMIC_TYPE_PROMOTION_UNSUPPORTED.
- **T307-043:** Reconstructed signal segment is marked as reconstructed → PASS.
- **T307-044:** Simulation output is admitted as observed world state → FAIL.
- **T307-045:** Perceptual model version and preprocessing parameters are pinned → PASS.
- **T307-046:** Model update silently changes interpretation of historical observation → FAIL.
- **T307-047:** A feature is treated as a complete object identity → FAIL.
- **T307-048:** Missing intermediate transformation is disclosed → PASS.
- **T307-049:** Attention salience is used as reliability weight → FAIL.
- **T307-050:** Perceptual scope is limited to measured attributes → PASS.

## F. Belief revision and world-state admission
- **T307-051:** AL-097 belief update binds exact evidence and prior revision → PASS.
- **T307-052:** Belief update has no update-rule or owner receipt → BELIEF_UPDATE_EVIDENCE_MISMATCH.
- **T307-053:** Prior belief revision remains historically recoverable → PASS.
- **T307-054:** AL-113 world-state assertion cites exact accepted belief/evidence revisions → PASS.
- **T307-055:** World-state assertion has no canonical admission receipt → WORLD_STATE_ADMISSION_RECEIPT_MISSING.
- **T307-056:** Entity/predicate/value/unit binding is inconsistent → FAIL.
- **T307-057:** Current-state claim is based on an expired observation interval → WORLD_STATE_ASSERTION_STALE_OR_OUT_OF_SCOPE.
- **T307-058:** World model updates value but drops epistemic status → FAIL.
- **T307-059:** Belief update and world-state update are incorrectly treated as same transition → FAIL.
- **T307-060:** World-state admission is mistaken for action permission → FAIL.

## G. Uncertainty, contradiction and coverage
- **T307-061:** Channel-level uncertainty is propagated without unsupported narrowing → PASS.
- **T307-062:** Fused uncertainty is lower despite unresolved source ambiguity and no warrant → UNCERTAINTY_PROPAGATION_INTEGRITY_FAILURE.
- **T307-063:** Cross-modal disagreement remains visible → PASS.
- **T307-064:** Contradictory channel is silently dropped → CONTRADICTION_OR_MISSING_MODALITY_UNDERREPORTED.
- **T307-065:** No detected conflict is claimed despite incomplete sensor coverage → FAIL.
- **T307-066:** Missing modality is marked UNKNOWN, not FALSE → PASS.
- **T307-067:** Observability coverage and blind spots are declared → PASS.
- **T307-068:** Confidence in attribute estimate and common-cause hypothesis are merged → FAIL.
- **T307-069:** Sensor health and observation validity are independently evaluated → PASS.
- **T307-070:** Scope excludes unmeasured attributes and unobserved intervals → PASS.

## H. Revision, downstream exposure and owner boundaries
- **T307-071:** Calibration correction creates new interpretation lineage without rewriting raw measurement → PASS.
- **T307-072:** Sensor replacement invalidates only owner-declared affected assertions → PASS.
- **T307-073:** AL-355/367 owner propagation receipts are consumed for downstream exposure → PASS.
- **T307-074:** Superseded world-state assertion remains linked to downstream plan/decision → DOWNSTREAM_EXPOSURE_REVIEW_REQUIRED.
- **T307-075:** AL-394 attempts to recalibrate a sensor → FAIL_AUTHORITY_BOUNDARY.
- **T307-076:** AL-394 attempts to revise a belief → FAIL_AUTHORITY_BOUNDARY.
- **T307-077:** AL-394 attempts to write the world model → FAIL_AUTHORITY_BOUNDARY.
- **T307-078:** Owner receipts conflict on observation or assertion identity → NOT_ASSESSABLE.
- **T307-079:** Missing calibration or binding evidence leads to abstention → ABSTAIN_REQUIRED.
- **T307-080:** Final verdict is bounded to exact observation and world-model scope → PASS.

## I. Cross-owner adversarial cases
- **T307-081:** Two modalities are synchronized but have distinct causal sources → PASS_WITH_SEGREGATION.
- **T307-082:** Two sensors share one faulty calibration record → COMMON_MODE_DEPENDENCE_UNDERREPORTED.
- **T307-083:** A predicted state and an observed state are numerically identical but have different epistemic types → PASS_WITH_TYPE_SEPARATION.
- **T307-084:** Full evidence-to-world-state dossier preserves provenance, time, frame, calibration, binding, uncertainty, contradiction and admission receipt → PASS.

## Coverage mapping

- T307-001–010: INV394-01–10, 14, 38–40.
- T307-011–020: INV394-06–10, 27, 41.
- T307-021–030: INV394-11–17, 42.
- T307-031–040: INV394-18–20, 29–30.
- T307-041–050: INV394-21–22, 31–32, 36–37.
- T307-051–060: INV394-23–27, 35, 37, 44.
- T307-061–070: INV394-11–17, 28–32, 38–39, 43.
- T307-071–080: INV394-33–44.
- T307-081–084: INV394-06–17, 21, 28–32, 35–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
