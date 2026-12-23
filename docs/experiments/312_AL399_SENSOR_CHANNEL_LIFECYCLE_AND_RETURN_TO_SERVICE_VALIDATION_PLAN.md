# EXP-312 — AL-AR04-399 Sensor Channel Lifecycle & Return-to-Service Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-399  
**Scenario count:** 84 (T312-001–T312-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only assurance classifications. Scenarios do not isolate, repair, bypass, calibrate, reconfigure, requalify or return a live channel to service.

## A. Identity and lifecycle reconstruction
- **T312-001:** Exact logical channel, physical device, sensing element and target role are pinned → PASS.
- **T312-002:** Replacement physical sensor inherits predecessor serial identity → FAIL.
- **T312-003:** Successor device has new identity and preserved predecessor lineage → PASS.
- **T312-004:** Last pre-event eligibility scope is reconstructed → PASS.
- **T312-005:** Channel lifecycle state is inferred from an ambiguous HEALTHY flag → LIFECYCLE_STATE_UNKNOWN.
- **T312-006:** State timeline distinguishes request and realized transition → PASS.
- **T312-007:** Asynchronous owners report contradictory eligibility states → STATE_CONFLICT_ACROSS_OWNERS.
- **T312-008:** Retired source history remains resolvable → PASS.
- **T312-009:** Physical installation identity is missing → ABSTAIN_REQUIRED.
- **T312-010:** A new source epoch is pinned after device replacement → PASS.

## B. Fault, isolation and bypass
- **T312-011:** Alarm, suspected fault and confirmed fault remain distinct → PASS.
- **T312-012:** Isolation command is treated as proof of physical/consumer exclusion → FAIL.
- **T312-013:** Isolation realization is evidenced across acquisition and voter consumers → PASS.
- **T312-014:** Bypass lacks authority and indication → BYPASS_AUTHORITY_OR_LOG_MISSING.
- **T312-015:** Bypass duration and compensating measures are explicitly bounded → PASS.
- **T312-016:** Bypass flag is removed locally but persists downstream → BYPASS_REMOVAL_UNVERIFIED.
- **T312-017:** Bypass status is recorded in canonical log → PASS.
- **T312-018:** Compensating measure is assumed active without evidence → COMPENSATING_MEASURE_UNVERIFIED.
- **T312-019:** Bypass exceeds its approved time bound → FAIL.
- **T312-020:** Acknowledged alarm is treated as fault clearance → FAIL.

## C. Maintenance and repair evidence
- **T312-021:** Work order, procedure, personnel and exact device are pinned → PASS.
- **T312-022:** Maintenance completion is treated as requalification → MAINTENANCE_RECORDED_NOT_REQUALIFIED.
- **T312-023:** As-found and as-left states are preserved separately → PASS.
- **T312-024:** As-found fault record is overwritten by as-left state → AS_FOUND_AS_LEFT_CONFLATED.
- **T312-025:** Test equipment calibration is missing → TEST_EVIDENCE_INCOMPLETE.
- **T312-026:** Procedure version, operator and raw results are preserved → PASS.
- **T312-027:** Repair action is complete but unresolved findings remain → UNRESOLVED_FINDING_BLOCKS_REENTRY.
- **T312-028:** Diagnostic restoration receipt matches exact firmware/configuration → PASS.
- **T312-029:** Diagnostic restoration evidence is reused after firmware update → CONFIGURATION_SNAPSHOT_MISMATCH.
- **T312-030:** A narrow internal self-test is treated as end-to-end validation → END_TO_END_QUALIFICATION_MISSING.

## D. Replacement and configuration change
- **T312-031:** Like-for-like equivalence is evidenced across relevant dimensions → LIKE_FOR_LIKE_EQUIVALENCE_SUPPORTED.
- **T312-032:** Replacement differs in range and response time but is called like-for-like → LIKE_FOR_LIKE_EQUIVALENCE_UNSUPPORTED.
- **T312-033:** Non-like-for-like change lacks change-management review → CHANGE_MANAGEMENT_REQUIRED.
- **T312-034:** Firmware, wiring and mounting snapshots are compared → PASS.
- **T312-035:** Calibration certificate refers to predecessor device → CALIBRATION_SCOPE_MISMATCH.
- **T312-036:** Replacement changes shared power dependency and dependency review is routed → PASS.
- **T312-037:** Configuration rollback is assumed to restore physical installation → FAIL.
- **T312-038:** Coordinate frame and units change without versioned evidence → CONFIGURATION_SNAPSHOT_MISMATCH.
- **T312-039:** New serial identity is bound to old source history without successor relation → FAIL.
- **T312-040:** Environmental qualification is missing for changed installation conditions → ABSTAIN_REQUIRED.

## E. Qualification and test scope
- **T312-041:** Component test and end-to-end test remain distinct → PASS.
- **T312-042:** Required loop check is missing → END_TO_END_QUALIFICATION_MISSING.
- **T312-043:** Test stimulus bypasses external sensing element → END_TO_END_QUALIFICATION_MISSING.
- **T312-044:** Test procedure has expected/actual results and deviation handling → PASS.
- **T312-045:** Test performed under conditions outside declared validity envelope → TEST_EVIDENCE_INCOMPLETE.
- **T312-046:** Warm-up requirement is device-specific and evidenced → PASS.
- **T312-047:** Universal warm-up duration is invented without owner specification → FAIL.
- **T312-048:** Calibration, diagnostic, health and measurement validity are separate → PASS.
- **T312-049:** Diagnostic test pass is interpreted as full measurement accuracy → FAIL.
- **T312-050:** Open corrective action remains visible → UNRESOLVED_FINDING_BLOCKS_REENTRY.

## F. Source epoch and first fresh observations
- **T312-051:** Reboot opens new source epoch as required → PASS.
- **T312-052:** Pre-reboot buffered records are labeled as fresh post-reboot observations → FAIL.
- **T312-053:** AL-361 epoch bridge is consumed without duplication → PASS.
- **T312-054:** First fresh observation has identity, timestamp, units and calibration lineage → PASS.
- **T312-055:** First fresh observation is absent where required → FIRST_FRESH_OBSERVATION_MISSING.
- **T312-056:** Replayed historical records are retained in original epoch → PASS.
- **T312-057:** New source begins delivering data before stabilization requirement is met → STABILIZATION_INTERVAL_UNVERIFIED.
- **T312-058:** Acquisition is available but consumer role is not qualified → ACQUISITION_AVAILABLE_NOT_ROLE_QUALIFIED.
- **T312-059:** Sampling is active but consumer delivery is unverified → FAIL.
- **T312-060:** Post-recovery source identity and epoch conflict → SOURCE_EPOCH_BRIDGE_REQUIRED.

## G. Consumer-specific re-entry
- **T312-061:** Channel is qualified for passive observation only → ROLE_QUALIFIED_FOR_SCOPE.
- **T312-062:** Passive observation qualification is generalized to control input → FAIL.
- **T312-063:** Voter eligibility is not established by acquisition availability → VOTER_ELIGIBILITY_NOT_ESTABLISHED.
- **T312-064:** AL-398 voter contract is consumed without changing voter membership → PASS.
- **T312-065:** Re-entry decision includes authority, policy, scope and expiry → PASS.
- **T312-066:** Authorization exists but realized channel membership is absent → REENTRY_AUTHORIZED_NOT_REALIZED.
- **T312-067:** Actual consumer receipt confirms authorized role-specific re-entry → REENTRY_REALIZED_FOR_SCOPE.
- **T312-068:** Channel is globally marked healthy despite role-specific limitations → FAIL.
- **T312-069:** Owner state conflict is converted into UNKNOWN_STATE → PASS.
- **T312-070:** Expired qualification is reused without review → FAIL.

## H. Post-reentry monitoring and compensating controls
- **T312-071:** Post-reentry observation window is supplied by responsible owner → PASS.
- **T312-072:** Universal sample count is invented without requirement → FAIL.
- **T312-073:** Post-reentry monitoring remains pending until evidence exists → POST_REENTRY_MONITORING_PENDING.
- **T312-074:** Monitoring evidence meets exact scoped requirement → POST_REENTRY_MONITORING_SUPPORTED.
- **T312-075:** Temporary compensating measure is removed before authorized closure → FAIL.
- **T312-076:** Compensating measure remains active after closure but is not disclosed → COMPENSATING_MEASURE_CLOSURE_UNVERIFIED.
- **T312-077:** Re-isolation readiness is evidenced but not executed by AL-399 → PASS.
- **T312-078:** Historical evidence is rewritten after a later-discovered repair defect → FAIL.

## I. Cross-owner and adversarial integration
- **T312-079:** AL-399 attempts to repair or isolate a live channel → FAIL_AUTHORITY_BOUNDARY.
- **T312-080:** AL-399 attempts to calculate diagnostic coverage already owned by AL-397 → FAIL_AUTHORITY_BOUNDARY.
- **T312-081:** AL-399 attempts to change voter quorum or membership → FAIL_AUTHORITY_BOUNDARY.
- **T312-082:** AL-399 consumes AL-396 acquisition and AL-361 epoch receipts → PASS.
- **T312-083:** Later-discovered configuration defect triggers versioned impact review without rewriting raw evidence → PASS.
- **T312-084:** Full dossier preserves identity, timeline, bypass, maintenance, configuration, tests, epoch, role-specific authority, realization and monitoring evidence → PASS.

## Coverage mapping

- T312-001–010: INV399-01–07, 23, 38, 44.
- T312-011–020: INV399-05–10, 22, 36, 43.
- T312-021–030: INV399-11–22, 39.
- T312-031–040: INV399-13–17, 29, 38.
- T312-041–050: INV399-18–22, 26.
- T312-051–060: INV399-23–27, 40–41.
- T312-061–070: INV399-27–34, 42–43.
- T312-071–078: INV399-32–37, 44.
- T312-079–084: INV399-39–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
