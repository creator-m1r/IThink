# EXP-310 — AL-AR04-397 Sensor Self-Test, Diagnostic Coverage & Latent-Fault Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-397  
**Scenario count:** 84 (T310-001–T310-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only assurance classifications. Scenarios do not execute self-tests, inject faults, run proof tests, change sensor state, repair hardware, allocate SIL/PL or certify compliance.

## A. Identity, failure model and test definition
- **T310-001:** Device, sensing element, diagnostic implementation and firmware are pinned → PASS.
- **T310-002:** Device identity is ambiguous across multiple sensing elements → DIAGNOSTIC_SCOPE_NOT_ASSESSABLE.
- **T310-003:** Failure-mode analysis is current and application-scoped → PASS.
- **T310-004:** Generic device failure list is treated as complete application FMEA → FAIL.
- **T310-005:** Diagnostic test maps to explicit target failure modes → PASS.
- **T310-006:** Self-test is reported without test implementation version → DIAGNOSTIC_SCOPE_NOT_ASSESSABLE.
- **T310-007:** Online BIST and external proof test are distinct → PASS.
- **T310-008:** Manual inspection is counted as continuous online diagnostic → FAIL.
- **T310-009:** Test stimulus and observation paths are represented → PASS.
- **T310-010:** Test has no documented preconditions or operating scope → DIAGNOSTIC_TEST_PRECONDITION_FAILED.

## B. Execution and pass semantics
- **T310-011:** All test steps and preconditions are evidenced → PASS.
- **T310-012:** Test starts but only some steps complete, yet returns PASS → DIAGNOSTIC_TEST_INCOMPLETE.
- **T310-013:** Raw result and acceptance rule are retained → PASS.
- **T310-014:** Inconclusive outcome is coerced to PASS → FAIL.
- **T310-015:** Test runs under a different firmware/configuration than the pinned target → DIAGNOSTIC_TEST_PRECONDITION_FAILED.
- **T310-016:** Test result is older than its declared validity window → DIAGNOSTIC_EVIDENCE_STALE.
- **T310-017:** Diagnostic is bypassed but channel is reported fully covered → DIAGNOSTIC_BYPASSED_OR_INHIBITED.
- **T310-018:** Test execution identity is immutable and traceable → PASS.
- **T310-019:** A test timeout is recorded as no fault → FAIL.
- **T310-020:** Device reports self-test failure with raw failure evidence → DIAGNOSTIC_TEST_EXECUTED_FAIL.

## C. Failure-mode detection mapping
- **T310-021:** Each claimed detectable failure mode has a documented detection mechanism → PASS.
- **T310-022:** Open circuit is tested but short circuit is not; both are claimed covered → DIAGNOSTIC_COVERAGE_PARTIAL.
- **T310-023:** Stuck-at plausible output is not detectable by test but global coverage is claimed → DIAGNOSTIC_BLIND_SPOT_IDENTIFIED.
- **T310-024:** Slow drift is claimed covered by memory checksum only → FAIL.
- **T310-025:** Intermittent failure can disappear between periodic tests → INTERMITTENT_FAULT_NOT_EXCLUDED.
- **T310-026:** External optical path is not stimulated by internal processor BIST → DIAGNOSTIC_BLIND_SPOT_IDENTIFIED.
- **T310-027:** Acoustic coupling is included in a test only when actual coupling stimulus is evidenced → PASS.
- **T310-028:** Mechanical decoupling is claimed covered by electrical continuity check → FAIL.
- **T310-029:** Test detects saturation but not plausible bias; both modes remain separate → PASS.
- **T310-030:** Failure mode is absent from FMEA and no scope limitation is disclosed → DIAGNOSTIC_COVERAGE_UNSUPPORTED.

## D. Stimulus, reference and common-cause dependencies
- **T310-031:** Internal reference and independent external reference are distinguished → PASS.
- **T310-032:** Test stimulus bypasses sensing element while external sensor validity is claimed → FAIL.
- **T310-033:** Two channels share power, clock and calibration reference → COMMON_CAUSE_DEPENDENCY_UNRESOLVED.
- **T310-034:** Redundant channels have documented diverse sensing mechanisms and independence assumptions → PASS.
- **T310-035:** Model-based analytical residual is labeled distinct from BIST → PASS.
- **T310-036:** Two identical firmware channels are assumed independent solely because they are duplicated → FAIL.
- **T310-037:** Test path includes transducer and external interface for declared failure set → PASS.
- **T310-038:** Diagnostic reference has no traceability or validity scope → DIAGNOSTIC_SCOPE_NOT_ASSESSABLE.
- **T310-039:** Fault injection is treated as exact equivalent of all physical faults → FAIL.
- **T310-040:** Test interference with normal measurement is declared and bounded → PASS.

## E. Coverage denominator and quantitative claims
- **T310-041:** Diagnostic coverage denominator is defined by failure-mode/rate basis → PASS.
- **T310-042:** Percentage of passed test cases is used as diagnostic coverage → COVERAGE_DENOMINATOR_UNSUPPORTED.
- **T310-043:** Manufacturer coverage number is reused without application mapping → COVERAGE_DENOMINATOR_UNSUPPORTED.
- **T310-044:** Failure-rate basis and uncertainty are documented → PASS.
- **T310-045:** Failure-rate data are missing but precise coverage percentage is asserted → COVERAGE_DENOMINATOR_UNSUPPORTED.
- **T310-046:** Excluded failure modes are explicitly listed → PASS.
- **T310-047:** Online diagnostic and proof-test coverage are combined without distinction → FAIL.
- **T310-048:** Coverage is reported as partial with identified blind spots → DIAGNOSTIC_COVERAGE_PARTIAL.
- **T310-049:** Diagnostic coverage estimate includes uncertainty and model limitations → PASS.
- **T310-050:** A universal coverage threshold is invented for all sensor types → FAIL.

## F. Test interval and latent fault
- **T310-051:** Online test interval is exact and execution history is complete → PASS.
- **T310-052:** Periodic test is overdue but status remains current → PROOF_TEST_OVERDUE.
- **T310-053:** Diagnostic interval plus reaction latency is compared with owner-defined deadline → PASS.
- **T310-054:** AL-397 invents process safety time or deadline → FAIL_AUTHORITY_BOUNDARY.
- **T310-055:** Test passes at startup but no evidence exists for intermittent faults during operation → INTERMITTENT_FAULT_NOT_EXCLUDED.
- **T310-056:** Proof test covers additional latent failure modes not covered online → PASS.
- **T310-057:** Proof-test procedure is partial but full coverage is claimed → DIAGNOSTIC_COVERAGE_PARTIAL.
- **T310-058:** Fault occurrence time is unknown; audit bounds possible exposure interval → PASS.
- **T310-059:** Last test timestamp is unknown and evidence freshness is material → DIAGNOSTIC_SCOPE_NOT_ASSESSABLE.
- **T310-060:** Test interval and proof-test interval are separately recorded → PASS.

## G. Alarm, reaction, bypass and maintenance
- **T310-061:** Fault detection, alarm generation and alarm delivery are distinct → PASS.
- **T310-062:** Alarm is generated but never reaches responsible consumer → FAULT_REACTION_LINEAGE_INCOMPLETE.
- **T310-063:** Alarm acknowledged but containment evidence missing → FAULT_CONTAINMENT_UNVERIFIED.
- **T310-064:** Bypass has authority, scope, start/end and expiry evidence → PASS.
- **T310-065:** Bypass remains active beyond expiry with no record → DIAGNOSTIC_BYPASSED_OR_INHIBITED.
- **T310-066:** Maintenance completion is treated as restored diagnostic coverage without retest → FAIL.
- **T310-067:** Re-test uses new firmware/configuration and has exact provenance → PASS.
- **T310-068:** Test stimulus can perturb process but no authority/impact record exists → DIAGNOSTIC_SCOPE_NOT_ASSESSABLE.
- **T310-069:** Diagnostic fault is detected but sensor remains in consumer use without owner reaction record → FAULT_CONTAINMENT_UNVERIFIED.
- **T310-070:** Post-maintenance diagnostic restoration is evidenced for the declared failure set → PASS.

## H. Cross-owner boundaries and downstream claims
- **T310-071:** AL-397 recalibrates a sensor → FAIL_AUTHORITY_BOUNDARY.
- **T310-072:** AL-397 executes proof test → FAIL_AUTHORITY_BOUNDARY.
- **T310-073:** AL-397 injects fault into live sensor → FAIL_AUTHORITY_BOUNDARY.
- **T310-074:** AL-397 repairs sensor or clears alarm → FAIL_AUTHORITY_BOUNDARY.
- **T310-075:** AL-397 allocates SIL/PL or certifies IEC/ISO compliance → FAIL_AUTHORITY_BOUNDARY.
- **T310-076:** AL-397 consumes AL-173 calibration and self-test records without replacing them → PASS.
- **T310-077:** AL-397 consumes AL-394 admission and AL-396 acquisition coverage verdicts → PASS.
- **T310-078:** AL-397 consumes AL-145 diagnosis/repair receipt without diagnosing → PASS.
- **T310-079:** Consumer treats narrow BIST PASS as proof of global sensor health → HEALTH_STATUS_OVERCLAIM.
- **T310-080:** Consumer treats diagnostic PASS as permission to execute a physical action → DOWNSTREAM_CAPABILITY_OVERCLAIM.

## I. Adversarial integration cases
- **T310-081:** BIST passes memory and communications while external transducer path is faulty → DIAGNOSTIC_BLIND_SPOT_IDENTIFIED.
- **T310-082:** Two sensors share a drifting reference and agree with each other → COMMON_CAUSE_DEPENDENCY_UNRESOLVED.
- **T310-083:** Later proof test reveals latent fault; prior observations remain immutable and affected interval is routed for review → PASS.
- **T310-084:** Full dossier preserves failure model, test version, stimulus/observation paths, denominator, blind spots, interval, alarm/reaction and consumer scope → PASS.

## Coverage mapping

- T310-001–010: INV397-01–10, 42.
- T310-011–020: INV397-09–12, 21, 27, 42.
- T310-021–030: INV397-05, 08, 12–14, 17–19, 42.
- T310-031–040: INV397-07–09, 15–16, 29, 42.
- T310-041–050: INV397-17–20, 38, 42.
- T310-051–060: INV397-20–24, 42–43.
- T310-061–070: INV397-25–29, 37, 42.
- T310-071–080: INV397-33–44.
- T310-081–084: INV397-08, 14–19, 23, 25–26, 31–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
