# EXP-308 — AL-AR04-395 Action-Conditioned Sensory Origin & Reafference Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-395  
**Scenario count:** 84 (T308-001–T308-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only audit classifications. Scenarios do not authorize actions, generate motor predictions, calculate residuals, filter sensory input, revise the body schema or update the world model.

## A. Action and actor identity
- **T308-001:** Intention, plan, command, authorization, dispatch and execution have separate IDs → PASS.
- **T308-002:** Command log is treated as proof of movement → FAIL.
- **T308-003:** Command was rejected but later motion is labeled self-generated → FAIL.
- **T308-004:** Command accepted but actuator realization is unverified → REALIZED_ACTUATION_UNVERIFIED.
- **T308-005:** Actuator reports movement but intended physical outcome is not established → PASS_WITH_BOUNDED_EXECUTION.
- **T308-006:** Actor identity is absent in shared-control operation → ACTOR_IDENTITY_UNRESOLVED.
- **T308-007:** Human operator and autonomous controller act concurrently → PASS_WITH_MULTIPLE_ACTORS.
- **T308-008:** Passive mechanical motion is labeled commanded action → FAIL.
- **T308-009:** Exact embodiment and tool versions are pinned → PASS.
- **T308-010:** Historical plan timestamp is substituted for actual motion interval → FAIL.

## B. Predictive signal and model applicability
- **T308-011:** Efference/predictive signal has exact action and source-stage identity → PASS.
- **T308-012:** Generic command record is treated as an efference copy → FAIL.
- **T308-013:** Sensory prediction was created after outcome observation → PREDICTION_NOT_PREREGISTERED.
- **T308-014:** Forward model uses obsolete tool geometry → FORWARD_MODEL_SCOPE_MISMATCH.
- **T308-015:** Forward model is valid for exact load/contact/embodiment scope → PASS.
- **T308-016:** Prediction lacks target sensor channel → FAIL.
- **T308-017:** Visual and proprioceptive predictions have separate uncertainty → PASS.
- **T308-018:** Model scope excludes current temperature/load but is reused → FAIL.
- **T308-019:** Prediction is explicitly marked as prediction, not measurement → PASS.
- **T308-020:** A prediction is copied into observed channel when feedback is absent → FAIL.

## C. Temporal and spatial correspondence
- **T308-021:** Actual motion onset and end use execution evidence → PASS.
- **T308-022:** Sensor clock drift is ignored → TEMPORAL_OR_SPATIAL_ALIGNMENT_UNVERIFIED.
- **T308-023:** Sensor latency and transport delay are included → PASS.
- **T308-024:** Prediction is aligned to command time rather than realized movement → FAIL.
- **T308-025:** Predicted and observed positions use different frames without transform → TEMPORAL_OR_SPATIAL_ALIGNMENT_UNVERIFIED.
- **T308-026:** Coordinate transform and units are pinned → PASS.
- **T308-027:** Delayed tactile feedback is linked to post-action settling interval → PASS.
- **T308-028:** After-effect is omitted because command already ended → FAIL.
- **T308-029:** Sampling gaps are disclosed → PASS.
- **T308-030:** A missing channel is filled with predicted-as-observed data → FAIL.

## D. Reafference, exafference and mixed origin
- **T308-031:** Measured sensory component is supported by exact realized action and forward prediction → REAFFERENCE_SUPPORTED.
- **T308-032:** External perturbation has independent source evidence → EXAFFERENCE_SUPPORTED.
- **T308-033:** Own movement and external force contribute to one observation → MIXED_ORIGIN_SUPPORTED.
- **T308-034:** Prediction match is treated as exclusive self-cause → EXCLUSIVE_SELF_CAUSE_OVERCLAIM.
- **T308-035:** Prediction mismatch is treated as proof of external origin → EXTERNAL_ORIGIN_OVERCLAIM.
- **T308-036:** Unknown action telemetry yields unknown origin → ORIGIN_UNKNOWN.
- **T308-037:** Unmodeled self-generated dynamics remain a live alternative → UNMODELED_SELF_ORIGIN_PLAUSIBLE.
- **T308-038:** External event occurs at same time as action but is causally independent → PASS_WITH_SEPARATE_ORIGIN.
- **T308-039:** One action produces multiple distinct sensory events → PASS_WITH_ONE_TO_MANY_LINEAGE.
- **T308-040:** Multiple actions jointly contribute to one event → ORIGIN_AMBIGUOUS unless owner decomposition supports mixed origin.

## E. Passive movement, tools and local control
- **T308-041:** Gravity-driven limb movement has no active command → PASS_WITH_PASSIVE_MOTION.
- **T308-042:** External push back-drives an actuator → PASS_WITH_EXTERNAL_FORCE_HYPOTHESIS.
- **T308-043:** Tool contact generates vibration while body is moving → MIXED_ORIGIN_SUPPORTED.
- **T308-044:** Tool version changed without new transform evidence → FAIL.
- **T308-045:** Local reflex modifies central trajectory and is separately recorded → PASS.
- **T308-046:** Local reflex modifies motion but central prediction is not revised or scoped → FAIL.
- **T308-047:** Two limbs execute overlapping actions with distinct IDs → PASS.
- **T308-048:** One limb's sensory feedback is attributed to another limb → FAIL.
- **T308-049:** Skill activation has exact version and owner receipt → PASS.
- **T308-050:** Learned skill is assumed active from historical availability alone → FAIL.

## F. Sensory attenuation and raw evidence preservation
- **T308-051:** Attenuation record retains immutable raw observation → RAW_OBSERVATION_PRESERVED.
- **T308-052:** Cancellation deletes raw sensor samples → SENSORY_CANCELLATION_LINEAGE_UNSAFE.
- **T308-053:** Expected component is attenuated but unexpected residual remains → PASS.
- **T308-054:** External perturbation is removed because it resembles expected reafference → FAIL.
- **T308-055:** Cancellation model version and channel scope are pinned → PASS.
- **T308-056:** Attenuation is inferred without any owner receipt → NOT_ASSESSABLE.
- **T308-057:** Residual is recomputed by AL-395 → FAIL_AUTHORITY_BOUNDARY.
- **T308-058:** Missing observation remains missing rather than zero → PASS.
- **T308-059:** Raw and transformed signal provenance remain linked → PASS.
- **T308-060:** A cancellation receipt hides a modality-specific conflict → FAIL.

## G. Event, body-state and agency claims
- **T308-061:** Body-state record separates predicted and measured channels → PASS.
- **T308-062:** Sensory origin label is treated as object identity → FAIL.
- **T308-063:** Event identity preserves multiple action contributors → PASS.
- **T308-064:** Temporal precedence alone is used to claim agency → FAIL.
- **T308-065:** Computational actor-origin estimate is labeled subjective experience → FAIL.
- **T308-066:** Agency-related claim remains evidence-bounded and non-phenomenal → PASS.
- **T308-067:** Concurrent external and self-generated causes remain visible → PASS.
- **T308-068:** Origin uncertainty is propagated to world-state assertion → PASS.
- **T308-069:** Downstream claim references exact origin-hypothesis revision → PASS.
- **T308-070:** A superseded origin hypothesis remains traceable → PASS.

## H. Cross-owner integrity and abstention
- **T308-071:** AL-173 command/actuator evidence is consumed without recalibration → PASS.
- **T308-072:** AL-185 body-state prediction is consumed without body-schema update → PASS.
- **T308-073:** AL-394 observation provenance is reused without duplicate sensor registry → PASS.
- **T308-074:** AL-377 general residual attribution is consumed without recalculation → PASS.
- **T308-075:** AL-382 intervention execution receipt is reused without effect estimation → PASS.
- **T308-076:** Owner receipts conflict on action identity → NOT_ASSESSABLE.
- **T308-077:** AL-395 issues a motor command → FAIL_AUTHORITY_BOUNDARY.
- **T308-078:** AL-395 suppresses sensory input → FAIL_AUTHORITY_BOUNDARY.
- **T308-079:** Required execution or observation evidence is missing → ABSTAIN_REQUIRED.
- **T308-080:** Final verdict is bounded to exact actor, action, modality and time scope → PASS.

## I. Adversarial integration cases
- **T308-081:** Action prediction matches one channel but external perturbation affects another → MIXED_ORIGIN_SUPPORTED.
- **T308-082:** Two controllers share actuator but have distinct action IDs → PASS_WITH_MULTIPLE_ACTORS.
- **T308-083:** Passive motion and local reflex overlap while central command is absent → ORIGIN_AMBIGUOUS.
- **T308-084:** Full action-to-sensation dossier preserves actor, execution, prediction, observation, mixed origin, uncertainty and owner boundaries → PASS.

## Coverage mapping

- T308-001–010: INV395-01–09, 22–23, 41.
- T308-011–020: INV395-10–13, 19, 29, 37.
- T308-021–030: INV395-08, 14–15, 27–30.
- T308-031–040: INV395-19–21, 26–28, 34, 41–42.
- T308-041–050: INV395-06–09, 22–24, 31, 37.
- T308-051–060: INV395-25–26, 34, 38, 41, 44.
- T308-061–070: INV395-32–35, 40, 42–44.
- T308-071–080: INV395-02–18, 36–44.
- T308-081–084: INV395-19–34, 41–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
