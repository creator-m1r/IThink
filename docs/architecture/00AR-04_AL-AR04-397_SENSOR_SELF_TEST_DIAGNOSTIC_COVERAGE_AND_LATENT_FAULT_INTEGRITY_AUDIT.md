# AL-AR04-397 — Sensor Self-Test, Diagnostic Coverage & Latent-Fault Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-396 · **Type:** read-only cross-owner diagnostic-test assurance audit  
**Research dossier:** 96 · **Validation plan:** EXP-310 (84 scenarios)  
**Maturity:** L1 specification. No self-test implementation, fault injection, proof-test execution, diagnostic coverage calculator, safety certification or sensor controller is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-397 audits whether a sensor channel's declared diagnostic mechanisms actually cover the failure modes for which the system relies on them, and whether the resulting health claims are justified by test evidence, test scope, test interval, fault assumptions and known blind spots.

Central question:

**When a sensor or measurement channel reports HEALTHY / SELF_TEST_PASS / NO_FAULT, what exactly was tested, which failure modes were detectable by that test, which were not, under which device/configuration/environmental conditions, how old is the diagnostic evidence, what fault modes can remain latent, and what downstream capability claims improperly treat limited self-diagnostics as proof of full measurement validity?**

AL-397 is a read-only audit of diagnostic evidence and diagnostic-coverage claims. It does not execute tests, inject faults, alter thresholds, repair devices, perform calibration, schedule proof tests, disable sensors or certify functional safety.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-397 boundary |
|---|---|---|
| AL-114 | Sensor transduction, qualification, signal quality, measurement artifacts, sensor profile and calibration inputs | Consumes sensor qualification and signal-quality receipts; does not requalify sensors |
| AL-173 | Embodiment, sensorimotor mapping, sensor-channel health, self-test checks, calibration, drift and validity envelope | Consumes its sensor/self-test/calibration records; audits diagnostic coverage and latent blind spots only |
| AL-394 | Perceptual evidence-to-world-state admission, calibration applicability, sensor-health vs measurement-validity distinction | Consumes admission/provenance verdicts; does not repeat observation admission |
| AL-396 | Acquisition schedule, realized sampling, time coverage, data delivery and consumer availability | Consumes acquisition traces and temporal coverage; does not repeat schedule/coverage audit |
| AL-145 | General causal fault diagnosis, contribution analysis and governed repair | Consumes diagnostic hypotheses and repair/maintenance routing; does not replace fault-diagnosis owner |
| AL-329 | Cross-model forecast reliability surveillance, drift evidence aggregation and degradation governance | Consumes only relevant operational incident/monitoring handoffs; does not monitor physical sensor diagnostic coverage |
| AL-122 | Measurement artifact, latent cause and selection-bias differentiation | Consumes competing measurement-artifact hypotheses where relevant; does not recompute diagnostic-test coverage |
| AL-380 | Mechanism evidence quality and feature-level confirmation integrity | Consumes method/implementation/stability evidence when a diagnostic test is itself used as a mechanistic claim |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence identity, source dependence, persistence, immutable trace and replay | Remain canonical provenance and storage owners |
| AL-112 / AL-128 / AL-141 / 00V | Authority, action planning, control, safety and governed physical execution | Retain all authority to approve or execute tests and determine operational response |

**AL-397 owns only:** read-only assurance that a declared sensor diagnostic test is mapped to explicit failure modes, has a justified detection claim, is valid for the exact device/configuration/conditions, has a bounded test interval and reaction path, and does not overstate the health evidence.

**Explicitly out of scope:**
- calibration, recalibration, sensor signal processing, compensation or drift estimation (AL-114/173);
- general fault diagnosis, causal attribution or repair selection (AL-145);
- acquisition scheduling, sampling, transport or temporal coverage (AL-396);
- selecting or executing diagnostic tests, proof tests, fault injection or device self-test;
- calculating a universal diagnostic-coverage percentage without a validated failure-mode model and appropriate rates;
- setting safety integrity level, risk acceptance, safety function requirements or operating permission;
- certifying IEC 61508, IEC 61511, ISO 13849, ISO 26262 or any other standard;
- changing sensor health status, muting alarms, disabling channels or changing redundancy;
- assuming that a passed self-test proves measurement accuracy, calibration validity or task suitability;
- claiming that a sensor has no fault merely because no diagnostic reported one.

## 3. Architectural gap

Existing architecture already addresses sensor calibration, measurement quality, sensor health inputs, acquisition continuity and perceptual admission. The remaining cross-owner seam is the **warrant behind a diagnostic coverage claim**.

A device may report SELF_TEST_PASS while:
1. the self-test checks processor memory and communication but not the sensing element;
2. the test detects open circuit but not a plausible stuck-at value;
3. a redundant comparison detects disagreement but both channels share a common-mode bias;
4. an internal reference stimulus bypasses the external sensing element or process interface;
5. the test detects electrical continuity but not mechanical decoupling;
6. a periodic proof test is overdue;
7. the diagnostic interval is too long relative to the relevant fault-detection deadline;
8. the diagnostic routine is disabled, bypassed, stale or incompatible with firmware;
9. the failure-mode analysis omits a realistic fault mode;
10. a test is run in a laboratory configuration but applied to a different mounting, range, firmware or environment;
11. a test reports PASS despite invalid preconditions or incomplete test steps;
12. a diagnostic alarm is generated but not delivered to the consumer or responsible owner;
13. a detected fault has no traceable reaction/containment record;
14. a diagnostic test itself introduces an unsafe or state-disturbing stimulus;
15. the diagnostic evidence is correlated with the sensor output it is supposed to validate;
16. the claimed coverage is based only on manufacturer marketing text without device- and application-specific evidence;
17. a proof test reveals a fault, but the result is not propagated to prior health claims within the affected interval;
18. an intermittent failure occurs between tests and disappears before the next test;
19. a sensor's internal self-test checks electronics but cannot establish optical cleanliness, acoustic coupling, chemical contamination or external physical coupling;
20. a diagnostic pass is incorrectly converted into HEALTHY_FOR_ALL_TASKS.

AL-397 audits this diagnostic warrant without implementing or running the diagnostic procedures.

## 4. Core distinctions

1. **Sensor health vs measurement validity:** a functioning sensor may produce an invalid measurement.
2. **Self-test pass vs diagnostic coverage:** a test can pass while covering only a subset of failure modes.
3. **No alarm vs no fault:** absence of a reported alarm is not proof of absence of a fault.
4. **Fault detection vs fault isolation:** detecting an abnormality does not identify the failed component.
5. **Fault isolation vs fault estimation:** identifying a channel does not quantify the fault magnitude.
6. **Fault detection vs fault prevention:** diagnostics detect or reveal failures; they do not prove failure cannot occur.
7. **Built-in self-test (BIST) vs external proof test:** distinct methods, scopes and evidence.
8. **Continuous online diagnostic vs periodic diagnostic:** distinct temporal coverage.
9. **Diagnostic test interval vs proof-test interval:** distinct schedules and assurance claims.
10. **Detected dangerous failure vs undetected dangerous failure:** distinct categories, not one generic fault count.
11. **Latent fault vs intermittent fault:** a latent fault may remain hidden; an intermittent fault may appear and disappear.
12. **Dangerous vs safe failure:** application-specific consequence classification, not intrinsic sensor property.
13. **Failure mode vs failure cause:** an observable mode does not uniquely establish its physical cause.
14. **Failure effect vs diagnostic symptom:** the same fault can have multiple symptoms and one symptom can have multiple causes.
15. **Diagnostic coverage vs total test coverage:** diagnostic coverage has a specific denominator and assumptions; it is not percentage of test cases passed.
16. **Diagnostic coverage vs proof-test coverage:** online diagnostics and proof tests cover different sets.
17. **Fault rate vs fault count:** rates require population/time assumptions; counts alone do not define failure probability.
18. **Test execution vs test effectiveness:** successful execution does not prove that the test can detect the target fault.
19. **Test precondition vs test result:** invalid preconditions make the result non-applicable.
20. **Test pass vs test complete:** incomplete test sequences cannot be reported as pass.
21. **Stimulus path vs measurement path:** an internal test stimulus may bypass the external sensing path.
22. **Internal reference vs traceable external reference:** internal reference may share common drift.
23. **Redundant channel vs independent channel:** redundancy does not imply independence.
24. **Analytical redundancy vs physical redundancy:** model-based residuals and duplicate hardware have different assumptions.
25. **Common-cause failure vs independent failure:** shared environment, power, clock, firmware, calibration or process can defeat apparent redundancy.
26. **Diagnostic blind spot vs unmodeled fault:** one is known test limitation; the other is absence from failure model.
27. **Fault injection vs real fault:** simulated injection may not reproduce physical failure mechanisms.
28. **Test environment vs operating environment:** diagnostic validity is condition-dependent.
29. **Device identity vs sensor element identity:** a device may contain multiple channels/elements.
30. **Firmware version vs diagnostic algorithm version:** they must be pinned independently where applicable.
31. **Diagnostic evidence freshness vs sensor-data freshness:** different temporal properties.
32. **Alarm generated vs alarm delivered vs alarm acknowledged vs reaction completed:** separate events.
33. **Fault detected vs fault contained:** a detected fault may still affect consumers before containment.
34. **Repair vs restoration evidence:** a maintenance action does not prove the diagnostic function was restored.
35. **Re-test pass vs complete restoration:** a narrow re-test may not restore full diagnostic coverage.
36. **Health status vs capability permission:** a health label cannot grant permission to use a channel.
37. **Vendor claim vs application-specific evidence:** generic coverage figures do not automatically apply to the actual sensor installation.
38. **Safety standard reference vs certification:** citing a standard does not certify compliance.
39. **Diagnostic coverage estimate vs confidence in estimate:** model completeness and rate uncertainty remain explicit.
40. **Read-only audit vs safety assessment:** AL-397 audits evidence; it does not allocate SIL/PL or accept risk.

## 5. Formal audit case and input contracts

Audit case:

`A = (audit_id, cognitive_identity, sensor_device_id, sensor_element_ids, application_context, consumer_capabilities, diagnostic_snapshot, failure_model_snapshot, evidence_cutoff, owner_snapshots)`

Failure-mode record:

`F = (failure_mode_id, component_or_element, failure_mechanism, failure_mode, effect, detectable_symptom, operating_conditions, consequence_class_owner, rate_or_frequency_basis, uncertainty, source_refs, version)`

Diagnostic-test record:

`D = (test_id, test_version, implementation_version, firmware_version, target_elements, target_failure_modes, detection_mechanism, stimulus_path, observation_path, preconditions, execution_mode, interval, expected_response, acceptance_rule, limitations, bypass_state, owner_receipt)`

Test-execution record:

`E = (execution_id, test_ref, device_id, configuration_hash, environment, start_end, steps_completed, preconditions_met, raw_results, deviations, status, alarm_refs, execution_provenance)`

Coverage relation:

`M = (test_id, failure_mode_id, detection_claim, detection_evidence, false_negative_evidence, assumptions, common_cause_dependencies, detection_latency, diagnostic_interval, confidence_basis, scope, reviewer_owner)`

Fault reaction record:

`R = (fault_event_id, detected_at, alarm_generated, alarm_delivered, acknowledged_at, consumer_exposure_interval, containment_action_ref, restoration_ref, revalidation_ref, authority_receipt)`

These are audit input shapes, not replacement schemas. Canonical owners may use other names. AL-397 maps to authoritative records and does not create a second sensor registry, diagnostic database, fault tree or maintenance system.

Diagnostic evidence status:
- `DIAGNOSTIC_TEST_VALID_FOR_SCOPE`
- `DIAGNOSTIC_TEST_EXECUTED_PASS`
- `DIAGNOSTIC_TEST_EXECUTED_FAIL`
- `DIAGNOSTIC_TEST_INCOMPLETE`
- `DIAGNOSTIC_TEST_PRECONDITION_FAILED`
- `DIAGNOSTIC_EVIDENCE_STALE`
- `DIAGNOSTIC_COVERAGE_SUPPORTED_FOR_DECLARED_FAILURE_SET`
- `DIAGNOSTIC_COVERAGE_PARTIAL`
- `DIAGNOSTIC_COVERAGE_UNSUPPORTED`
- `LATENT_FAILURE_GAP_PRESENT`
- `FAULT_REACTION_LINEAGE_INCOMPLETE`
- `DIAGNOSTIC_SCOPE_NOT_ASSESSABLE`

## 6. End-to-end audit lifecycle

1. Pin exact Cognitive Identity, device and sensor-element identities, application context, consumer capability and evidence cutoff.
2. Resolve canonical sensor profile, calibration and validity envelope from AL-114/173.
3. Resolve diagnostic function identity, version, implementation, firmware and configuration.
4. Retrieve the applicable failure-mode analysis and exact denominator used by any coverage claim.
5. Resolve each test's target failure modes, stimulus path, observation path, preconditions and known blind spots.
6. Separate online diagnostics, periodic self-tests, external proof tests, manual inspections and normal-operation detection.
7. Reconcile test plan, test execution, steps completed, deviations and raw result.
8. Check whether PASS was issued only when all required steps and preconditions were satisfied.
9. Check each failure-mode-to-test relation: detection mechanism, evidence, false-negative limitations and conditions.
10. Check whether the diagnostic stimulus exercises the complete external measurement path or only internal electronics.
11. Check whether diagnostic reference and sensor output share calibration, power, clock, firmware or other common-cause dependencies.
12. Reconcile test interval, proof-test interval, fault-detection interval and application deadline.
13. Preserve failure-rate basis, uncertainty, confidence and assumptions; do not invent missing rates.
14. Check latent, intermittent, common-cause, systematic and unmodeled failure categories separately.
15. Check whether fault alarms are generated, transmitted, acknowledged and acted upon.
16. Bound the time between fault occurrence, detection, consumer exposure and containment when evidence permits.
17. Consume AL-145 fault diagnosis and repair receipts; do not diagnose or repair.
18. Consume AL-394 measurement-validity and AL-396 acquisition-coverage verdicts; do not re-audit them.
19. Identify downstream claims that convert narrow test pass into global sensor health or capability permission.
20. Emit a bounded read-only diagnostic-coverage dossier with explicit blind spots and abstention reasons.

## 7. Algorithms AL397.01–AL397.36

### AL397.01 — Pin exact diagnostic assurance case
Bind device, sensor element, diagnostic implementation, firmware/configuration, application context, consumers, failure model, evidence cutoff and owner snapshots.

### AL397.02 — Resolve canonical sensor and element identity
Distinguish device, transducer, sensing element, channel, analog front-end, processing unit, firmware and external interface. Preserve unresolved identity.

### AL397.03 — Resolve diagnostic function identity and version
Pin test algorithm, implementation, firmware, parameters, configuration, enabled/bypassed state and vendor/owner documentation.

### AL397.04 — Resolve the applicable failure-mode model
Consume authoritative FMEA/FMEDA/FTA or equivalent records. Check version, component scope, operating conditions, failure modes, effects and omissions.

### AL397.05 — Reconstruct diagnostic-test taxonomy
Classify continuous online monitoring, periodic BIST, startup test, external proof test, manual inspection, normal-operation detection and analytical residual checks.

### AL397.06 — Map each diagnostic test to target failure modes
For every claimed detection, identify the exact failure mode, detection mechanism, observable signature, operating conditions and evidence. No unlinked coverage claims.

### AL397.07 — Audit test stimulus path
Determine which components are stimulated or bypassed: sensing element, physical interface, transducer, analog front-end, ADC, digital processing, communication and consumer path.

### AL397.08 — Audit test observation path
Determine whether the diagnostic result is observed through an independent path or through the same component/firmware/reference whose failure is being tested.

### AL397.09 — Verify test preconditions and applicability
Check device state, temperature, supply, mounting, range, process condition, calibration epoch, firmware and environmental envelope.

### AL397.10 — Reconcile test execution and completeness
Verify exact test ID/version, step completion, raw result, deviations, preconditions and signed execution receipt. A started or partial test is not a pass.

### AL397.11 — Audit pass/fail acceptance semantics
Check thresholds, tolerances, units, comparison reference, timeout and ambiguous result handling. Preserve inconclusive separately from pass/fail.

### AL397.12 — Audit diagnostic blind spots
List failure modes not detectable by the test, not exercised by the stimulus, not observable on the output path or outside tested conditions.

### AL397.13 — Audit stuck-at and plausible-output failures
Check whether the diagnostic can detect frozen, biased, saturated, plausible-but-wrong, intermittent and slowly drifting values, where relevant to the device.

### AL397.14 — Audit external sensing-path coverage
Distinguish internal electronics BIST from tests of the external physical interface: optics, acoustic coupling, chemical contact, mechanical attachment, pressure port, process connection or field wiring.

### AL397.15 — Audit reference independence and common-cause dependencies
Identify shared reference, power, clock, firmware, calibration, connector, environment, signal path and preprocessing dependencies that can mask simultaneous faults.

### AL397.16 — Audit physical and analytical redundancy assumptions
Distinguish duplicate hardware, diverse sensing principles, model-based residuals and cross-channel comparison. Preserve common-cause limitations.

### AL397.17 — Audit diagnostic coverage denominator
Resolve the failure population and weighting basis. Do not equate fraction of test cases, components, alarms or fault injections with rate-weighted diagnostic coverage.

### AL397.18 — Audit coverage estimate assumptions and uncertainty
Check failure-rate sources, operating profile, confidence, exclusions, uncertainty and applicability. If denominator or rate basis is missing, report unsupported estimate.

### AL397.19 — Separate online diagnostic coverage from proof-test coverage
Maintain distinct detected-online, detected-by-proof-test, detected-in-normal-operation and undetected categories.

### AL397.20 — Audit diagnostic test interval
Check continuous/periodic execution mode, interval, jitter, skipped runs, last successful execution, overdue state and the exact scope of the interval claim.

### AL397.21 — Audit latent-fault detection interval
Compare diagnostic interval and reaction latency with the owner-declared fault-detection deadline. Do not invent process safety time or risk thresholds.

### AL397.22 — Audit proof-test completeness and interval
Consume authorized proof-test plan/execution and coverage evidence. Identify partial proof tests and residual failure modes not exposed by the procedure.

### AL397.23 — Audit intermittent and transient fault detectability
Check whether tests can observe transient failures, test timing relative to occurrence, event logging and retention. A periodic pass cannot rule out faults between tests.

### AL397.24 — Audit systematic and configuration-dependent failures
Check diagnostic coverage under firmware, configuration, installation, maintenance, environmental and systematic design changes. Do not treat random-failure coverage as systematic-fault assurance.

### AL397.25 — Audit alarm generation and delivery
Trace fault condition to diagnostic result, alarm generation, communication, consumer delivery, acknowledgement and escalation as separate events.

### AL397.26 — Audit fault reaction and containment latency
Consume authority-owned reaction evidence. Check detection-to-containment time, consumer exposure and unresolved intervals without deciding the safe state.

### AL397.27 — Audit bypass, inhibition and override states
Resolve who/what enabled bypass, exact scope, start/end, reason, expiry and authorization. A bypassed diagnostic cannot be reported as active coverage.

### AL397.28 — Audit post-maintenance diagnostic restoration
Consume repair and maintenance records, exact changed components, firmware/configuration and re-test evidence. Maintenance completion alone is not restoration proof.

### AL397.29 — Audit test-induced disturbance and operational interference
Check whether test stimulus affects the process, measurement, control loop or safety function; consume approved test-window/authority evidence and preserve disturbance.

### AL397.30 — Audit vendor and generic diagnostic claims
Map vendor statements to exact model, firmware, configuration, failure-mode set, application assumptions and evidence. Generic figures are not automatically application-specific.

### AL397.31 — Audit health-status semantic scope
Check whether HEALTHY/READY/SELF_TEST_PASS claims are explicitly limited to tested components, failure modes, conditions and evidence age.

### AL397.32 — Audit downstream capability overclaim
Identify consumers that treat test pass or no alarm as proof of calibration, measurement accuracy, full channel validity, absence of faults or permission to act.

### AL397.33 — Reconcile cross-owner diagnostic lineage
Bind AL-114/173 sensor qualification, AL-394 admission, AL-396 acquisition service, AL-145 diagnosis and canonical provenance receipts without duplicating their decisions.

### AL397.34 — Preserve diagnostic history and retrospective invalidation scope
When a proof test later reveals a latent fault, identify affected time interval and dependent claims as candidates for owner review; never rewrite past observations or silently invalidate history.

### AL397.35 — Assemble diagnostic-coverage discrepancy dossier
Classify missing failure modes, unsupported coverage estimates, stale tests, invalid preconditions, shared references, blind spots, overdue proof tests, bypasses and incomplete reactions.

### AL397.36 — Emit bounded read-only diagnostic assurance verdict
Return exact device/element, test/version, failure-mode scope, evidence age, covered/uncovered modes, assumptions, uncertainty, reaction lineage, downstream exposure and canonical owner routes.

## 8. Invariants INV397-01–INV397-44

- **INV397-01:** Every audit pins exact device, sensor element, diagnostic implementation, configuration and evidence cutoff.
- **INV397-02:** Device, transducer, sensing element, channel, electronics and firmware identities remain distinct.
- **INV397-03:** Diagnostic function version and sensor firmware version are independently pinned.
- **INV397-04:** Failure-mode model is owner-issued, versioned and scoped to the application.
- **INV397-05:** Each diagnostic coverage claim maps to explicit failure modes and detection evidence.
- **INV397-06:** Online diagnostic, BIST, proof test, manual inspection and normal-operation detection remain distinct.
- **INV397-07:** Test stimulus path and observation path are explicitly represented.
- **INV397-08:** Internal electronics self-test does not imply external sensing-path validation.
- **INV397-09:** Test preconditions and operating conditions determine applicability.
- **INV397-10:** Test execution, step completion, raw result and acceptance verdict remain distinct.
- **INV397-11:** Partial, invalid and inconclusive tests are never represented as PASS.
- **INV397-12:** Test pass is scoped to the failure modes and components actually tested.
- **INV397-13:** Stuck-at, plausible-output, intermittent and drift faults are not presumed detectable without evidence.
- **INV397-14:** Known diagnostic blind spots remain explicit.
- **INV397-15:** Shared references and common-cause dependencies are not assumed independent.
- **INV397-16:** Physical redundancy and analytical redundancy remain distinct.
- **INV397-17:** Diagnostic coverage denominator and weighting basis are explicit.
- **INV397-18:** Test-case pass fraction is not substituted for rate-weighted diagnostic coverage.
- **INV397-19:** Coverage estimates retain failure-rate sources, assumptions and uncertainty.
- **INV397-20:** Online diagnostic and proof-test coverage are reported separately.
- **INV397-21:** Diagnostic test interval and proof-test interval are distinct.
- **INV397-22:** Latent-fault detection deadlines are supplied by the responsible safety/operational owner, not invented by AL-397.
- **INV397-23:** Periodic test pass does not rule out a transient/intermittent fault between tests.
- **INV397-24:** Systematic and configuration-dependent failures are not covered by unsupported random-failure assumptions.
- **INV397-25:** Alarm generation, delivery, acknowledgement and reaction are separate events.
- **INV397-26:** Detection does not imply containment or restoration.
- **INV397-27:** Bypass/inhibition state and authority lineage are visible.
- **INV397-28:** Maintenance completion does not prove diagnostic restoration.
- **INV397-29:** Test-induced disturbance and operational interference are preserved.
- **INV397-30:** Vendor coverage claims require application-specific mapping before reuse.
- **INV397-31:** HEALTHY/READY/SELF_TEST_PASS semantics are bounded by test scope and evidence age.
- **INV397-32:** Sensor health does not prove calibration validity or measurement accuracy.
- **INV397-33:** AL-397 consumes AL-114/173 qualification and calibration evidence; it does not recalibrate.
- **INV397-34:** AL-397 consumes AL-394 perceptual admission evidence; it does not admit observations.
- **INV397-35:** AL-397 consumes AL-396 temporal acquisition evidence; it does not schedule or collect data.
- **INV397-36:** AL-397 consumes AL-145 diagnostic/repair evidence; it does not diagnose or repair.
- **INV397-37:** AL-397 does not execute self-tests, fault injection, proof tests or maintenance.
- **INV397-38:** AL-397 does not calculate unsupported coverage percentages or invent failure rates.
- **INV397-39:** AL-397 does not allocate SIL/PL, certify standards compliance or accept operational risk.
- **INV397-40:** AL-397 does not change sensor status, alarm thresholds, bypass state or capability permissions.
- **INV397-41:** Absence of an alarm is not proof of absence of a fault.
- **INV397-42:** Missing evidence yields UNKNOWN/NOT_ASSESSABLE, never presumed coverage.
- **INV397-43:** Diagnostic verdict is scoped to exact device, failure set, conditions, consumer and time interval.
- **INV397-44:** The audit is read-only, preserves history and supports correction through immutable revisions.

## 9. Ten transient read-only projections

1. **SensorDiagnosticIdentityProjection:** device, element, channel, firmware, diagnostic implementation and configuration identity.
2. **FailureModeModelProjection:** failure modes, mechanisms, effects, conditions, consequences and rate/uncertainty basis.
3. **DiagnosticTestDefinitionProjection:** test purpose, target modes, stimulus/observation paths, preconditions, acceptance rule and limitations.
4. **TestExecutionEvidenceProjection:** execution ID, steps, raw results, deviations, pass/fail/inconclusive and provenance.
5. **FailureModeDetectionMatrixProjection:** test-to-failure-mode relation, evidence, blind spots, false-negative limitations and common causes.
6. **DiagnosticCoverageBasisProjection:** denominator, rate basis, exclusions, estimate method, uncertainty and scope.
7. **TestIntervalAndLatentFaultProjection:** online diagnostic interval, proof-test interval, last run, overdue state and owner-defined deadline.
8. **AlarmAndReactionLineageProjection:** detection, alarm, delivery, acknowledgement, exposure, containment and restoration.
9. **CrossOwnerSensorAssuranceProjection:** AL-114/173/394/396/145 and provenance receipts with conflicts.
10. **DiagnosticCoverageIntegrityDossierProjection:** bounded verdict, blind spots, unsupported claims, uncertainty and owner routes.

All projections are transient and read-only. They do not create a second failure-mode database, diagnostic test registry, maintenance system, sensor registry or safety case.

## 10. Verdict vocabulary

**Test execution**
- `DIAGNOSTIC_TEST_VALID_FOR_SCOPE`
- `DIAGNOSTIC_TEST_EXECUTED_PASS`
- `DIAGNOSTIC_TEST_EXECUTED_FAIL`
- `DIAGNOSTIC_TEST_INCOMPLETE`
- `DIAGNOSTIC_TEST_PRECONDITION_FAILED`
- `DIAGNOSTIC_EVIDENCE_STALE`
- `DIAGNOSTIC_BYPASSED_OR_INHIBITED`

**Coverage**
- `DIAGNOSTIC_COVERAGE_SUPPORTED_FOR_DECLARED_FAILURE_SET`
- `DIAGNOSTIC_COVERAGE_PARTIAL`
- `DIAGNOSTIC_COVERAGE_UNSUPPORTED`
- `FAILURE_MODE_NOT_MAPPED_TO_TEST`
- `DIAGNOSTIC_BLIND_SPOT_IDENTIFIED`
- `COMMON_CAUSE_DEPENDENCY_UNRESOLVED`
- `COVERAGE_DENOMINATOR_UNSUPPORTED`
- `COVERAGE_ESTIMATE_UNCERTAIN`
- `LATENT_FAILURE_GAP_PRESENT`
- `PROOF_TEST_OVERDUE`
- `INTERMITTENT_FAULT_NOT_EXCLUDED`

**Reaction and claim scope**
- `FAULT_ALARM_LINEAGE_COMPLETE`
- `FAULT_REACTION_LINEAGE_INCOMPLETE`
- `FAULT_CONTAINMENT_UNVERIFIED`
- `HEALTH_STATUS_OVERCLAIM`
- `DOWNSTREAM_CAPABILITY_OVERCLAIM`
- `DIAGNOSTIC_SCOPE_NOT_ASSESSABLE`
- `FAIL_AUTHORITY_BOUNDARY`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`

Additional scenario outcome tokens used in EXP-310:
- `PASS`
- `FAIL`
- `FAIL_AUTHORITY_BOUNDARY`

These are scenario-local conformance labels, not global accuracy or truth scores.

Verdicts are evidence classifications for one declared device/application/failure-mode scope. They are not functional-safety certification, SIL/PL claims, device-health scores or permissions to continue operation.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- device, sensing element or diagnostic implementation identity cannot be pinned;
- the applicable failure-mode model is missing or stale;
- the denominator for a diagnostic coverage claim is unknown;
- failure rates are absent but a rate-weighted percentage is claimed;
- test preconditions or actual execution cannot be verified;
- the stimulus path bypasses the physical interface but external sensing-path coverage is claimed;
- a common reference or shared failure dependency is unresolved;
- test intervals or last successful execution are unknown and material;
- the proof-test procedure covers only a subset of relevant failures;
- the diagnostic result cannot be traced to alarm delivery and reaction where required;
- bypass/inhibition status is unknown;
- a vendor claim cannot be mapped to the actual application configuration;
- the consumer requests global HEALTHY or fault-free status from a narrow self-test pass;
- an applicable safety standard or risk owner is required to determine acceptance.

## 12. Research-derived principles and limits

### 12.1 Diagnostic coverage is a defined, bounded ratio

IEC 61508 defines diagnostic coverage in terms of detected dangerous failure rates relative to total dangerous failure rates, with explicit component/failure-mode analysis and test evidence. It is not the percentage of unit tests passed or the number of alarms raised.

**AL-397 implication:** a coverage claim must disclose denominator, failure-mode model, rate basis, assumptions and exclusions. If these are missing, the percentage is unsupported.

### 12.2 BIST has finite fault coverage

Research on built-in self-test and sensor validation emphasizes that device-specific self-tests operate at particular times, can produce diagnostic errors, and detect only subsets of possible sensor failures.

**AL-397 implication:** a BIST PASS proves only that the specified test returned its specified result under its preconditions. It does not prove all failure modes absent or external sensing path valid.

### 12.3 Proof tests reveal some latent faults that online diagnostics miss

Functional-safety practice distinguishes online diagnostics from proof tests that reveal dangerous hidden failures. Their coverage and intervals must be treated separately.

**AL-397 implication:** a passed online diagnostic cannot substitute for an overdue or incomplete proof test where the application depends on proof-test evidence.

### 12.4 Common-cause failures undermine naive redundancy

Comparison of redundant channels can detect disagreement, but correlated channels can fail together due to shared references, power, clocks, firmware, calibration, installation or environment.

**AL-397 implication:** independence is a provenance and mechanism claim requiring evidence, not a property inferred from channel count.

### 12.5 Diagnostic reaction is part of the assurance chain

Detection has value only within an application-specific response architecture. Alarm creation, delivery, acknowledgement, containment and restoration are separate transitions.

**AL-397 implication:** a diagnostic alert that never reaches the responsible consumer cannot be counted as effective end-to-end containment.

### 12.6 Limits of transfer

The cited standards and research motivate explicit engineering distinctions. AL-397 does not:
- declare that every IThink sensor channel is safety-related;
- allocate a Safety Integrity Level or Performance Level;
- determine application-specific safe state or acceptable risk;
- certify IEC/ISO compliance;
- provide universal diagnostic-coverage thresholds;
- establish that a sensor is fault-free after any finite test;
- replace device manuals, FMEA/FMEDA, FTA, independent safety assessment or authorized proof testing.

## 13. Acceptance criteria

1. Exact device, sensor element, diagnostic function and configuration are pinned.
2. Applicable failure-mode model and denominator are explicit.
3. Every diagnostic test maps to exact target failure modes and evidence.
4. Stimulus path, observation path, preconditions and known blind spots are explicit.
5. Test execution and test effectiveness remain separate.
6. Online diagnostics, BIST, proof test and normal-operation detection are not conflated.
7. Coverage estimate basis and uncertainty are preserved; unsupported percentages are rejected.
8. Common-cause dependencies and latent/intermittent fault gaps remain visible.
9. Test interval, proof-test interval and owner-defined reaction deadlines are distinct.
10. Alarm delivery, containment and restoration lineage are audited without executing them.
11. Health and capability claims remain scoped to evidence; AL-397 remains read-only and non-certifying.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
