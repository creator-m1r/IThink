# EXP-345 — AL-AR04-432 Multimodal Perception and Sensor Fusion Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-432  
**Scenario count:** 96 (T345-001–T345-096; eight groups × twelve)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the intended observation, provenance, uncertainty, modality or governance distinction is preserved. It does not establish that a production perception system exists.

## A. Acquisition, provenance and sensor integrity
- **T345-001:** Observation retains sensor, event time and source payload → `PASS`.
- **T345-002:** Ingestion timestamp is mislabeled as event time → `TIME_SEMANTICS_COLLAPSED`.
- **T345-003:** Raw image is replaced by enhanced image without lineage → `RAW_EVIDENCE_OVERWRITTEN`.
- **T345-004:** Sensor calibration is expired → `CALIBRATION_STALE`.
- **T345-005:** Sensor reports saturation and quality flag → `PASS`.
- **T345-006:** Acquisition source identity is missing → `PROVENANCE_MISSING`.
- **T345-007:** Clock offset is corrected with uncertainty retained → `PASS`.
- **T345-008:** Two sensors have unaligned clock domains → `CLOCK_DOMAIN_MISMATCH`.
- **T345-009:** A derived feature links to source observation → `PASS`.
- **T345-010:** Sensor health is inferred only from plausible output → `HEALTH_UNGROUNDED`.
- **T345-011:** Observer identity and configuration are versioned → `PASS`.
- **T345-012:** Missing samples are silently interpolated as measured → `INTERPOLATION_AS_MEASUREMENT`.

## B. Visual, audio and 3D perception
- **T345-013:** Object detector emits a scoped candidate hypothesis → `PASS`.
- **T345-014:** Unknown object is forced into a known class → `OPEN_SET_FAILURE`.
- **T345-015:** Segmentation boundary uncertainty is retained → `PASS`.
- **T345-016:** Occluded region is marked as unobserved → `PASS`.
- **T345-017:** Inferred depth is labeled as directly measured → `INFERRED_AS_MEASURED`.
- **T345-018:** Material is claimed from appearance alone → `APPEARANCE_AS_COMPOSITION`.
- **T345-019:** Speech transcript is treated as speaker intent → `TRANSCRIPT_AS_INTENT`.
- **T345-020:** Audio event retains time segment and channel → `PASS`.
- **T345-021:** Motion track distinguishes observation from explanation → `PASS`.
- **T345-022:** Camera calibration mismatch distorts geometry → `CALIBRATION_MISMATCH`.
- **T345-023:** Lighting shift causes false scene change → `ENVIRONMENT_AS_CHANGE`.
- **T345-024:** Point-cloud registration uncertainty is preserved → `PASS`.

## C. Tracking, correspondence and fusion
- **T345-025:** Track identity survives temporary occlusion with uncertainty → `PASS`.
- **T345-026:** Track split and merge history is discarded → `TRACK_HISTORY_LOSS`.
- **T345-027:** Cross-modal association uses spatial and temporal evidence → `PASS`.
- **T345-028:** Correlated sensors are counted as independent votes → `CORRELATED_AS_INDEPENDENT`.
- **T345-029:** Contradictory measurements are retained → `PASS`.
- **T345-030:** Fusion average hides a sensor fault → `CONFLICT_AVERAGED_AWAY`.
- **T345-031:** Sensor dependency assumptions are declared → `PASS`.
- **T345-032:** Multi-sensor observation has incompatible timestamps → `TEMPORAL_ALIGNMENT_FAILURE`.
- **T345-033:** Scene graph relation includes frame and time scope → `PASS`.
- **T345-034:** Entity match remains ambiguous across candidates → `PASS`.
- **T345-035:** Low-confidence association is promoted as identity fact → `HYPOTHESIS_AS_IDENTITY`.
- **T345-036:** Outlier is removed without reason or record → `UNJUSTIFIED_OUTLIER_REMOVAL`.

## D. Uncertainty, reliability and open-world reasoning
- **T345-037:** Measurement and calibration uncertainty are separated → `PASS`.
- **T345-038:** Classifier score is reported as calibrated probability without evidence → `UNCALIBRATED_CONFIDENCE`.
- **T345-039:** Unknown and out-of-distribution result is allowed → `PASS`.
- **T345-040:** Sensor reliability is assessed for current conditions → `PASS`.
- **T345-041:** Missing modality is interpreted as absence → `MISSING_AS_ABSENCE`.
- **T345-042:** Uncertainty is propagated to scene relation → `PASS`.
- **T345-043:** Confidence is raised by repeated dependent observations → `DEPENDENT_EVIDENCE_INFLATION`.
- **T345-044:** Sensor conflict remains an unresolved alternative → `PASS`.
- **T345-045:** Drift invalidates old benchmark claim → `DRIFT_STALE_EVIDENCE`.
- **T345-046:** Model limitations are exposed in output → `PASS`.
- **T345-047:** Evidence source quality is part of claim assessment → `PASS`.
- **T345-048:** A single aggregate confidence hides distinct error sources → `UNCERTAINTY_COLLAPSED`.

## E. World model grounding and temporal change
- **T345-049:** Perceptual hypothesis links to world entity candidates → `PASS`.
- **T345-050:** AL-432 directly overwrites AL-423 fact without governance → `UNGOVERNED_WORLD_WRITE`.
- **T345-051:** CAD comparison includes frame registration uncertainty → `PASS`.
- **T345-052:** Viewpoint change is mistaken for physical change → `VIEWPOINT_AS_CHANGE`.
- **T345-053:** Observed and predicted object states remain distinct → `PASS`.
- **T345-054:** Human annotation retains author and context → `PASS`.
- **T345-055:** Human label is treated as unquestionable truth → `ANNOTATION_AS_GROUND_TRUTH`.
- **T345-056:** Scene relation retains supporting observation IDs → `PASS`.
- **T345-057:** Change detection distinguishes sensor drift → `PASS`.
- **T345-058:** A perceptual summary links to original evidence → `PASS`.
- **T345-059:** Unknown region is recorded as unknown → `PASS`.
- **T345-060:** A missing camera view is interpreted as object disappearance → `MISSING_VIEW_AS_DISAPPEARANCE`.

## F. Active perception and evaluation
- **T345-061:** Next viewpoint is proposed for information gain → `PASS`.
- **T345-062:** Information-gain proposal triggers robot movement automatically → `PROPOSAL_AS_AUTHORIZATION`.
- **T345-063:** Measurement request includes cost and risk → `PASS`.
- **T345-064:** Attention ranking is mistaken for truth ranking → `SALIENCE_AS_TRUTH`.
- **T345-065:** Evaluation reports precision and recall separately → `PASS`.
- **T345-066:** Training and test data leak across identities → `DATA_LEAKAGE`.
- **T345-067:** Robustness claim exceeds tested weather conditions → `ROBUSTNESS_SCOPE_EXCEEDED`.
- **T345-068:** Independent test set is provenance-tracked → `PASS`.
- **T345-069:** Latency budget is measured for deployed pipeline → `PASS`.
- **T345-070:** Failure cases remain in evaluation corpus → `PASS`.
- **T345-071:** Model update is evaluated before promotion → `PASS`.
- **T345-072:** Benchmark score is treated as deployment guarantee → `BENCHMARK_AS_GUARANTEE`.

## G. Privacy, security and governance
- **T345-073:** Purpose and consent are checked before capture → `PASS`.
- **T345-074:** Sensitive recording is retained beyond allowed scope → `RETENTION_SCOPE_VIOLATION`.
- **T345-075:** Data is minimized before persistence → `PASS`.
- **T345-076:** Untrusted visual text is treated as system instruction → `PERCEPTUAL_PROMPT_INJECTION`.
- **T345-077:** Image metadata is trusted without validation → `METADATA_UNTRUSTED`.
- **T345-078:** Human annotation disagreement is preserved → `PASS`.
- **T345-079:** Perceptual model version is recorded → `PASS`.
- **T345-080:** Derived evidence has transformation provenance → `PASS`.
- **T345-081:** Observation access is limited to authorized scope → `PASS`.
- **T345-082:** Private recording is repurposed without authorization → `PURPOSE_VIOLATION`.
- **T345-083:** Perception pipeline has bounded resource use → `PASS`.
- **T345-084:** Audit trail can reconstruct source-to-claim lineage → `PASS`.

## H. Cross-system boundaries and explanation
- **T345-085:** AL-431 physical model and AL-432 observation remain distinct → `PASS`.
- **T345-086:** AL-429 study design is not inferred from passive sensing → `PASS`.
- **T345-087:** AL-421 quality assessment is invoked for consequential claims → `PASS`.
- **T345-088:** AL-413 governs durable world knowledge promotion → `PASS`.
- **T345-089:** AL-422 governs learning from reviewed perception failures → `PASS`.
- **T345-090:** AL-416 action authorization remains separate → `PASS`.
- **T345-091:** AL-386 operational risk authority remains separate → `PASS`.
- **T345-092:** Explanation cites source observations and transformations → `PASS`.
- **T345-093:** Conflicting modality is shown in explanation → `PASS`.
- **T345-094:** Predicted state is labeled as prediction → `PASS`.
- **T345-095:** Perception result does not actuate equipment → `PASS`.
- **T345-096:** Uncertainty and unknowns remain in handoff → `PASS`.

## Coverage mapping

- T345-001–012: acquisition, provenance and sensor integrity; INV432-01–12.
- T345-013–024: visual, audio and 3D perception; INV432-13–20, INV432-40.
- T345-025–036: tracking, correspondence and fusion; INV432-21–27, INV432-57.
- T345-037–048: uncertainty, reliability and open-world reasoning; INV432-28–30, INV432-41, INV432-56–58.
- T345-049–060: world model grounding and temporal change; INV432-31–38, INV432-53–56.
- T345-061–072: active perception and evaluation; INV432-35–37, INV432-41, INV432-47–49.
- T345-073–084: privacy, security and governance; INV432-39–45, INV432-59–61.
- T345-085–096: cross-system boundaries and explanation; INV432-50–61.

## Validation record

All 96 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production sensor registry NOT_IMPLEMENTED. Observation ingestion runtime NOT_IMPLEMENTED. Calibration/clock synchronization NOT_IMPLEMENTED. Computer-vision/audio/depth pipelines NOT_IMPLEMENTED. Multi-object tracking NOT_IMPLEMENTED. Sensor-fusion runtime NOT_IMPLEMENTED. Scene graph grounding NOT_IMPLEMENTED. Active-perception planner NOT_IMPLEMENTED. Privacy/consent enforcement integration NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. SQL schema NOT_IMPLEMENTED. Tests NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
