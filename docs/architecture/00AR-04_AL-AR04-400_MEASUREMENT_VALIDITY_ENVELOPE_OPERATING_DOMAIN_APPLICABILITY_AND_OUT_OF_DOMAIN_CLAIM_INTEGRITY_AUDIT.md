# AL-AR04-400 — Measurement Validity Envelope, Operating-Domain Applicability & Out-of-Domain Claim Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-399 · **Type:** read-only cross-owner measurement applicability audit  
**Research dossier:** 99 · **Validation plan:** EXP-313 (84 scenarios)  
**Maturity:** L1 specification. No sensor calibration, uncertainty calculator, correction engine, physical model, domain classifier, control loop or measurement certification is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-400 audits whether a particular measurement, derived feature, estimate or downstream claim is supported by the exact physical and informational conditions under which it was obtained.

Central question:

**Does the complete chain from measurand definition and physical operating conditions through sensor response, calibration, uncertainty, acquisition, processing and inference remain inside the evidenced validity domain for the exact claim being made?**

A nominal sensor range is not equivalent to a calibrated range. A calibrated static range is not necessarily a validated dynamic range. A device's environmental operating limits are not automatically the same as the conditions under which measurement uncertainty is characterized. A model's interpolation region is not the same as its extrapolation region. An observation can be physically possible yet insufficiently characterized for a requested conclusion.

AL-400 is a read-only audit. It consumes evidence and models owned by AL-114, AL-173, AL-210, AL-331 and other canonical systems. It does not estimate or correct measurements.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-400 boundary |
|---|---|---|
| AL-114 | Sensor transduction, SensorProfile, CalibrationRecord, SignalQualityEstimate, measurement uncertainty, range validity, artifacts and qualification | Consumes records; audits cross-record applicability to the specific observation and claim |
| AL-173 | Embodiment, sensorimotor mapping, static/dynamic calibration, physical operating envelope, loads, speed, temperature, contact and model identification | Consumes validity-envelope and calibration evidence; does not identify or calibrate |
| AL-210 | Measurement models, latent constructs, construct validity, method effects and measurement invariance | Consumes model/construct validity boundaries; does not validate constructs |
| AL-331 | Evaluation instruments, comparability, longitudinal assessment and capability measurement coverage | Consumes instrument applicability and comparability evidence |
| AL-114 / AL-115 | Perception, feature extraction and multisensory integration | Consumes source/feature validity and preserves modality-specific limits |
| AL-122 | Measurement artifacts, latent causes and selection bias | Routes unresolved artifact/selection explanations; does not assign causes |
| AL-396 | Acquisition scheduling, sampling, temporal coverage and source substitution | Consumes sampling/time coverage; does not schedule acquisition |
| AL-397 | Sensor self-test, diagnostic coverage and latent fault evidence | Consumes diagnostics; diagnostic pass is not measurement-domain validation |
| AL-398 | Redundancy, voter semantics, input eligibility and disagreement | Consumes channel validity evidence; does not change voting |
| AL-399 | Channel lifecycle, maintenance, requalification and return-to-service | Consumes lifecycle/configuration transitions; AL-400 checks the validity envelope after transition |
| AL-327 / AL-380 | Causal estimands, mechanism evidence and evidence quality | Consumes model/evidence scope; does not estimate causal effects |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence identity, source dependence, persistence, trace and replay | Remain canonical provenance owners |

**AL-400 owns only:** read-only assurance that a claim's measurand, conditions, sensor/calibration/measurement model, validity envelope, uncertainty statement, temporal regime and processing lineage are mutually applicable.

**Explicit exclusions**
- AL-114 computes/records sensor qualification, signal quality, calibration inputs and measurement uncertainty. AL-400 does not recompute them.
- AL-173 identifies/calibrates embodiment and sensorimotor mappings. AL-400 does not run excitation, identify dynamics or update a mapping.
- AL-210 governs construct validity and invariance. AL-400 checks whether a physical measurement's stated validity scope is compatible with a construct claim; it does not create constructs.
- AL-398 audits redundancy/voting; AL-400 audits each input's operating-domain applicability before downstream combination.
- AL-399 audits lifecycle/re-entry; AL-400 checks the applicability of the resulting evidence under actual operating conditions.
- AL-122 owns artifact and selection-bias differentiation; AL-400 reports unresolved influence quantities/artifact boundaries to that owner.

## 3. Architectural gap

Existing schemas already contain sensor measurement range, operating conditions, calibration validity domain, uncertainty, saturation, cross-sensitivities, dynamic calibration, response characteristics and embodiment validity envelope. AL-400 does not duplicate those fields. It audits whether their **scopes compose without silent extrapolation or invalid transfer**.

Examples of failures:
1. A value is within the manufacturer's nominal range but outside the calibration validity domain.
2. Calibration is valid at static equilibrium but the observation is a rapid transient.
3. Calibration was performed at one temperature while the observation is at another, with no characterized correction or uncertainty.
4. Pressure, humidity, vibration, mounting strain or electromagnetic environment changes sensor response but is omitted from the applicability check.
5. The sensor is inside its physical survival limits but outside its specified accuracy/uncertainty conditions.
6. A measurement is within the numerical range but near saturation, clipping or a dead zone.
7. Resolution is mistaken for accuracy or uncertainty.
8. The same indicated value is interpreted identically on rising and falling input despite hysteresis.
9. A calibration curve is extrapolated beyond its supported input range.
10. A fitted model is used outside the calibration points without independent validation.
11. Static calibration is treated as dynamic validation despite lag, resonance, damping or bandwidth limits.
12. A transient peak is underestimated because the sensor response is too slow.
13. A post-filter value hides raw clipping, aliasing or loss of transient information.
14. A signal is sampled too slowly for the physical event, although the nominal sampling rate is documented.
15. A quantity is reported without a sufficiently specified measurand, units, reference frame or boundary conditions.
16. The measurement model omits an influence quantity that materially affects the result.
17. Uncertainty components are combined while relevant covariance/correlation is ignored.
18. A coverage factor or confidence interpretation is claimed without its basis.
19. A manufacturer accuracy figure is treated as complete system uncertainty.
20. Calibration certificate applies to the sensor element but not the installed measurement chain.
21. An uncertainty estimate is copied from a different sensor serial number, range or installation.
22. A correction factor is applied outside the conditions for which it was established.
23. A compensation model uses a temperature input whose own validity is unknown.
24. A model has no declared behavior for missing environmental variables.
25. Conditions are inside a multidimensional envelope only by checking each axis independently, while interactions are uncharacterized.
26. A valid temperature and valid pressure are combined even though that joint operating condition was never tested.
27. A measurement is extrapolated across a material, mounting, fluid, load or geometry change.
28. A sensor is exposed to shock, overload, thermal cycling or chemical contamination and old validity is assumed unchanged.
29. A feature extractor transforms a valid raw signal into a feature with narrower or different validity.
30. Downstream model output is described as a direct measurement rather than an estimate conditioned on a model.
31. A derived result is treated as more certain than its input measurements without a valid uncertainty propagation.
32. A multi-sensor fused result hides one channel's out-of-domain status.
33. An out-of-domain result is discarded as an outlier without preserving it.
34. The system reports "invalid" where evidence supports only "not characterized" or "unknown".
35. The system reports "valid" because no explicit limit violation was detected despite missing operating-condition metadata.
36. A later calibration or model revision is applied retroactively to historical observations.

## 4. Core distinctions

1. **Measurand definition:** what quantity is intended to be measured, including conditions necessary to make it sufficiently specified.
2. **Physical operating limit:** conditions within which the device may operate without damage or unacceptable failure.
3. **Measurement performance specification:** conditions and ranges for which accuracy, uncertainty, response and related performance are declared.
4. **Calibration validity domain:** conditions, input values, references, procedures and configuration represented by calibration evidence.
5. **Validated model domain:** region in which the mathematical/empirical mapping has been checked against evidence and acceptance criteria.
6. **Observation operating point:** actual conditions associated with one observation or time interval.
7. **Task/claim applicability domain:** conditions required for the downstream question or inference.
8. **Uncertainty statement:** quantified/qualified uncertainty tied to a defined measurement model and input evidence.
9. **Out-of-domain:** observation/claim conditions outside an established validity boundary.
10. **Not characterized:** evidence is insufficient to determine whether conditions are within the boundary.
11. **Extrapolation:** applying a model outside its supported input region; it is not automatically prohibited in all scientific work, but requires explicit status, method, validation and uncertainty limitations.
12. **Interpolation:** inference between supported data points; it is not automatically validated merely because it lies numerically between calibration points.
13. **Correction vs calibration:** a correction changes a result/model output; calibration establishes a relationship to references and evidence. AL-400 performs neither.
14. **Uncertainty vs error:** uncertainty characterizes dispersion/knowledge associated with a result; it is not a guarantee that unknown systematic effects are absent.

## 5. Formal audit inputs

**Measurand specification**
`M = (measurand_id, quantity_kind, definition, units, reference_frame, spatial_support, temporal_support, boundary_conditions, required_resolution, target_use, specification_version)`

**Operating-condition vector**
`O(t) = (temperature, pressure, humidity, vibration, shock, load, strain, flow, velocity, acceleration, electromagnetic_environment, chemical_environment, mounting, power, orientation, contact_mode, other_influence_quantities, missingness, uncertainty, timestamps)`

**Validity envelope**
`E = (envelope_id, owner, sensor_or_model_identity, configuration_version, measurand_scope, input_dimensions, bounds, joint_constraints, exclusions, evidence_refs, validation_method, uncertainty_scope, valid_from, valid_until, revision, status)`

**Calibration/model evidence**
`C = (calibration_id, model_id, reference_traceability, procedure_version, calibration_points, direction_history, static_or_dynamic, environmental_conditions, fit_domain, holdout_domain, residuals, uncertainty, covariance, acceptance_criteria, configuration_hash, evidence_refs)`

**Observation applicability case**
`A = (observation_id, measurand_ref, source_identity, actual_conditions, condition_uncertainty, sensor_profile_ref, calibration_ref, processing_chain, model_refs, time_regime, claim_ref, required_domain, provenance)`

**Claim**
`K = (claim_id, subject, predicate, value_or_estimate, units, scope, validity_conditions, uncertainty_statement, supporting_observations, transformations, inference_model, intended_decision_use, limitations)`

These are audit input shapes, not replacement schemas. Canonical owners retain their own schemas, data stores, algorithms and authority.

## 6. End-to-end applicability audit

1. Pin exact observation, source/device identity, sensor profile, configuration and source epoch.
2. Specify the measurand sufficiently for the requested precision and intended use.
3. Identify the complete physical measurement chain and all transformations from transduction to reported value.
4. Retrieve physical operating limits, performance specification, calibration validity domain and model validation domain as separate objects.
5. Retrieve actual operating-condition vector for the observation interval, including uncertainty and missing fields.
6. Check units, reference frames, time bases, spatial/temporal supports and condition-source lineage.
7. Compare each condition dimension with the correct owner-supplied boundary; do not merge unlike bounds.
8. Check joint constraints and interactions; per-axis compliance does not prove joint applicability.
9. Check static/dynamic regime, bandwidth, response time, lag, resonance, damping and transient behavior.
10. Check range position, saturation, clipping, deadband, resolution, quantization and nonlinearity.
11. Check direction/history-dependent behavior, hysteresis, backlash, memory effects and prior overload where relevant.
12. Check environmental and cross-sensitivity dependencies, including uncertainty of compensation inputs.
13. Check calibration reference, serial, installation, configuration, procedure, points, directions, environment and effective interval.
14. Check interpolation/extrapolation status and independent validation of any region beyond calibration points.
15. Check measurement model completeness and input quantities; consume uncertainty/covariance evidence from the owner.
16. Check whether the uncertainty statement applies to this measurand, condition vector, method, configuration and claim.
17. Check data acquisition and preprocessing for aliasing, filtering, resampling, clipping and loss of relevant temporal/spatial information.
18. Check derived-feature validity separately from raw-signal validity.
19. Check downstream model/construct/inference domain and whether the claim overstates a derived estimate as direct observation.
20. Preserve all out-of-domain observations, alternatives and unknowns; do not silently discard or normalize them.
21. Emit per-dimension statuses, joint applicability status, limitations and bounded claim permissions.
22. Route missing owner evidence to canonical owners; do not repair the missing model or invent thresholds.

## 7. Algorithms AL400.01–AL400.36

### AL400.01 — Pin measurement applicability case
Bind exact observation, measurand, source/device, configuration, claim, consumer, time interval and evidence cutoff.

### AL400.02 — Specify measurand completeness
Check quantity definition, units, reference frame, spatial/temporal support and boundary conditions against the requested precision and use.

### AL400.03 — Reconstruct physical measurement chain
Trace sensing element, transducer, conditioning, conversion, acquisition, preprocessing, calibration and reported quantity.

### AL400.04 — Separate operating and validity domains
Retrieve physical survival limits, operating limits, performance specification, calibration domain, validated model domain and task applicability separately.

### AL400.05 — Reconstruct actual operating conditions
Collect owner-issued condition observations and metadata over the exact measurement interval; retain missingness and condition uncertainty.

### AL400.06 — Check condition-source validity
Audit whether temperature, pressure, load, vibration, humidity and other influence quantities are themselves measured with applicable source, calibration and time support.

### AL400.07 — Check dimensional bounds
Compare each actual condition with its corresponding owner-defined bound, including inclusive/exclusive boundaries and unit conversion provenance.

### AL400.08 — Check joint and interaction constraints
Verify multidimensional conditions and cross-sensitivities. Passing each independent axis does not establish a valid joint operating point.

### AL400.09 — Check temporal envelope
Verify duration, transient rate, duty cycle, thermal history, stabilization, sampling window and condition variation against the declared envelope.

### AL400.10 — Check static/dynamic applicability
Distinguish static calibration from dynamic response evidence; check lag, bandwidth, resonance, damping, rise/settling time and transient fidelity.

### AL400.11 — Check range position and saturation
Distinguish in-range, near-limit, clipped, saturated, over-range, under-range, dead-zone and unresolved states.

### AL400.12 — Check resolution and quantization
Determine whether the instrument/system resolution and digitization are sufficient for the required measurand change; never equate resolution with accuracy.

### AL400.13 — Check nonlinear response domain
Verify the observation lies within the supported transfer-function region and that the applicable nonlinear model/version is evidenced.

### AL400.14 — Check hysteresis and path dependence
Check direction of approach, prior excursion, loading/unloading branch, mechanical memory and whether calibration covers the observed path.

### AL400.15 — Check calibration domain applicability
Match calibration identity, serial, configuration, reference, procedure, points, conditions, validity period and domain to the exact observation.

### AL400.16 — Check interpolation/extrapolation claims
Classify interpolation, boundary use and extrapolation. Require explicit evidence and uncertainty for any extrapolated result; never silently treat it as calibrated.

### AL400.17 — Check holdout and independent validation domain
Verify model performance on evidence not used to fit/adjust the model and in the region claimed by the application.

### AL400.18 — Check environmental influence quantities
Audit temperature, pressure, humidity, vibration, shock, electromagnetic, chemical and other relevant environmental dependencies.

### AL400.19 — Check mechanical installation and loading conditions
Check mounting strain, alignment, orientation, contact, flow disturbance, loading, cable forces and installation-specific influence quantities.

### AL400.20 — Check compensation-input validity
If software compensation uses an environmental or auxiliary sensor, verify its own identity, domain, uncertainty, synchronization and dependency.

### AL400.21 — Check measurement-model completeness
Consume the canonical measurement model and inspect whether significant input quantities, corrections and influence factors are represented or explicitly excluded.

### AL400.22 — Check uncertainty scope and lineage
Verify uncertainty components, Type A/Type B evidence, reference uncertainty, covariance/correlation, model version, conditions and reporting basis.

### AL400.23 — Check uncertainty propagation boundary
Audit whether uncertainty evidence applies through the complete transformation chain. Do not recalculate uncertainty or assume downstream transformations reduce it.

### AL400.24 — Check dynamic sampling and aliasing applicability
Consume AL-396 sampling evidence; compare sampling/time resolution and anti-aliasing/preprocessing claims with the physical event bandwidth.

### AL400.25 — Check filtering and preprocessing effects
Audit whether filtering, smoothing, resampling, compression, clipping or denoising changes the measurand, peaks, phase, latency or uncertainty.

### AL400.26 — Check raw signal vs derived feature domain
Verify feature extraction does not broaden the validity of the raw input; pin feature algorithm, parameters, window and validity domain.

### AL400.27 — Check multi-sensor domain compatibility
Consume AL-398/115 evidence; ensure fusion does not conceal one channel's invalid, unknown or out-of-domain state.

### AL400.28 — Check model/construct domain compatibility
Consume AL-210/331 evidence; distinguish physical measurement validity from construct validity, evaluation comparability and downstream predictive validity.

### AL400.29 — Check transfer across device/configuration/material
Audit whether a validity claim is transferred to a new serial, revision, mounting, material, geometry, environment or application without supporting evidence.

### AL400.30 — Check overload, shock and history effects
Consume AL-399 lifecycle and AL-114/173 health records; identify events that may invalidate prior calibration or envelope evidence.

### AL400.31 — Preserve out-of-domain observations
Retain raw observation, actual conditions, model output and out-of-domain classification. Do not delete, silently clip or relabel the observation as an outlier.

### AL400.32 — Distinguish invalid, unknown and not-characterized
Use separate verdicts for demonstrated violation, missing condition data, absent characterization, boundary ambiguity and model mismatch.

### AL400.33 — Audit claim wording and scope
Check whether the output is a direct measurement, corrected measurement, estimate, prediction, classification or hypothesis and whether its language exceeds evidence.

### AL400.34 — Reconstruct historical applicability
Bind historical claims to the profile, calibration, model, condition and policy versions valid at the time; later evidence creates a new revision, not a retroactive rewrite.

### AL400.35 — Assemble measurement-domain discrepancy dossier
Aggregate per-dimension violations, joint-condition gaps, calibration mismatch, dynamic mismatch, uncertainty limitations, transformations and downstream overclaims.

### AL400.36 — Emit bounded applicability verdict
Return exact observation/claim, measurand, condition vector, applicable envelopes, per-dimension status, joint status, uncertainty scope, provenance, permitted claim strength and abstentions.

## 8. Invariants INV400-01–INV400-44

- **INV400-01:** Every audit pins exact observation, measurand, source identity, configuration, claim and time scope.
- **INV400-02:** Measurand definition includes units and reference conditions sufficient for the intended precision.
- **INV400-03:** Physical operating limits, performance specification, calibration domain, validated model domain and claim applicability remain distinct.
- **INV400-04:** Missing operating conditions are UNKNOWN, never silently assumed nominal.
- **INV400-05:** Condition measurements retain their own source, calibration, uncertainty and temporal lineage.
- **INV400-06:** Unit conversion and reference-frame conversion are explicit and versioned.
- **INV400-07:** Individual dimensional compliance does not prove joint-domain applicability.
- **INV400-08:** Joint constraints and cross-sensitivities are checked when the owner model declares them.
- **INV400-09:** Static validity does not imply dynamic validity.
- **INV400-10:** Sampling adequacy and dynamic response adequacy are separate checks.
- **INV400-11:** In-range does not mean unsaturated, linear or sufficiently resolved.
- **INV400-12:** Resolution is not accuracy and is not uncertainty.
- **INV400-13:** Nonlinear response is interpreted only within its evidenced model domain.
- **INV400-14:** Hysteresis/path-dependent response preserves input direction and prior excursion where relevant.
- **INV400-15:** Calibration identity, serial, configuration and validity domain match the exact observation.
- **INV400-16:** Calibration is not adjustment and neither alone proves end-to-end measurement validity.
- **INV400-17:** Interpolation is not automatically validated; extrapolation is never silently represented as calibrated.
- **INV400-18:** Holdout/independent validation evidence is distinguished from fitting or adjustment evidence.
- **INV400-19:** Environmental conditions are part of applicability when they influence the measurement.
- **INV400-20:** Physical survival limits do not establish measurement performance at those limits.
- **INV400-21:** Installation, mounting, load and contact conditions are included when they affect transfer characteristics.
- **INV400-22:** Compensation inputs have independent validity and uncertainty.
- **INV400-23:** Measurement model and significant input quantities are explicit or marked incomplete.
- **INV400-24:** Uncertainty is tied to a specific measurand, model, configuration and condition scope.
- **INV400-25:** Correlated input uncertainties are not treated as independent without evidence.
- **INV400-26:** A small stated uncertainty does not prove unrecognized systematic effects are absent.
- **INV400-27:** Uncertainty is not recalculated by AL-400; owner outputs and assumptions remain visible.
- **INV400-28:** Filtering/resampling/compression cannot silently erase relevant peaks, phase, transients or clipping.
- **INV400-29:** Raw signal validity and derived-feature validity remain separate.
- **INV400-30:** Multi-sensor fusion cannot promote an out-of-domain input into valid evidence by averaging.
- **INV400-31:** Physical measurement validity is distinct from construct, benchmark and predictive validity.
- **INV400-32:** Transfer to a new device/configuration/material/environment requires supporting evidence.
- **INV400-33:** Overload, shock, drift, repair and configuration changes may invalidate prior applicability and require owner review.
- **INV400-34:** Out-of-domain observations are retained with their status and provenance.
- **INV400-35:** Invalid, unknown, not-characterized, not-assessable and model-mismatch states remain distinct.
- **INV400-36:** No universal threshold, uncertainty limit, warm-up period or environmental boundary is invented.
- **INV400-37:** Claim wording distinguishes direct observation, corrected measurement, estimate, prediction and hypothesis.
- **INV400-38:** Downstream claim strength cannot exceed the weakest indispensable evidence boundary without an explicit justified model.
- **INV400-39:** Historical claims retain the profile/calibration/model version valid at the original time.
- **INV400-40:** Later evidence creates versioned reassessment and does not rewrite raw observations.
- **INV400-41:** AL-400 consumes AL-114 measurement-quality and calibration records without recomputing them.
- **INV400-42:** AL-400 consumes AL-173 embodiment validity evidence without identifying or calibrating mappings.
- **INV400-43:** AL-400 consumes AL-396/398/399 evidence without scheduling, voting or changing lifecycle state.
- **INV400-44:** Missing or conflicting evidence yields bounded uncertainty/abstention; AL-400 never authorizes physical action.

## 9. Ten transient read-only projections

1. **MeasurandAndClaimSpecificationProjection:** quantity definition, units, frame, support, intended use and claim type.
2. **OperatingConditionVectorProjection:** time-aligned physical conditions, influence quantities, missingness, source quality and uncertainty.
3. **ValidityEnvelopeStackProjection:** physical limits, performance domain, calibration domain, model validation domain and claim domain.
4. **JointDomainApplicabilityProjection:** per-axis and joint constraints, cross-sensitivities, interactions and uncharacterized combinations.
5. **StaticDynamicRegimeProjection:** static/dynamic regime, bandwidth, response, lag, resonance, sampling and transient limitations.
6. **RangeNonlinearityAndHysteresisProjection:** range position, saturation, clipping, resolution, nonlinearity, direction and history.
7. **CalibrationAndModelEvidenceProjection:** reference, procedure, identity, points, fit/holdout regions, versions and residual evidence.
8. **UncertaintyScopeAndTransformationProjection:** uncertainty components, covariances, correction chain, preprocessing and derived-feature lineage.
9. **OutOfDomainAndClaimBoundaryProjection:** invalid/unknown/not-characterized distinctions, preserved observations and bounded claim wording.
10. **MeasurementApplicabilityDossierProjection:** integrated read-only verdict, owner receipts, discrepancies, provenance and abstentions.

All projections are transient/read-only. They do not create a second sensor profile registry, calibration database, uncertainty engine, model registry or world model.

## 10. Verdict vocabulary

**Domain and conditions**
- `MEASURAND_SPECIFICATION_COMPLETE_FOR_SCOPE`
- `MEASURAND_SPECIFICATION_INCOMPLETE`
- `OPERATING_DOMAIN_SUPPORTED_FOR_SCOPE`
- `PHYSICAL_LIMIT_VIOLATION_EVIDENCED`
- `PERFORMANCE_DOMAIN_NOT_ESTABLISHED`
- `CALIBRATION_DOMAIN_MISMATCH`
- `MODEL_VALIDATION_DOMAIN_MISMATCH`
- `JOINT_CONDITION_NOT_CHARACTERIZED`
- `OPERATING_CONDITION_MISSING`
- `CONDITION_SOURCE_VALIDITY_UNKNOWN`

**Signal and regime**
- `STATIC_SCOPE_SUPPORTED`
- `DYNAMIC_SCOPE_UNSUPPORTED`
- `SAMPLING_BANDWIDTH_INADEQUATE`
- `SATURATION_OR_CLIPPING_EVIDENCED`
- `RANGE_SUPPORTED_WITH_LIMITATIONS`
- `RESOLUTION_INADEQUATE_FOR_TASK`
- `NONLINEAR_MODEL_SCOPE_SUPPORTED`
- `HYSTERESIS_PATH_UNCHARACTERIZED`
- `ENVIRONMENTAL_INFLUENCE_UNRESOLVED`
- `INSTALLATION_CONDITION_MISMATCH`

**Calibration, model and uncertainty**
- `CALIBRATION_IDENTITY_AND_SCOPE_MATCH`
- `CALIBRATION_EVIDENCE_INCOMPLETE`
- `INTERPOLATION_SCOPE_SUPPORTED`
- `EXTRAPOLATION_EXPLICITLY_DECLARED`
- `EXTRAPOLATION_UNSUPPORTED`
- `HOLDOUT_VALIDATION_SUPPORTED`
- `MEASUREMENT_MODEL_INCOMPLETE`
- `UNCERTAINTY_SCOPE_MATCH`
- `UNCERTAINTY_SCOPE_MISMATCH`
- `CORRELATION_ASSUMPTION_UNSUPPORTED`
- `TRANSFORMATION_VALIDITY_UNRESOLVED`

**Claim and evidence**
- `RAW_OBSERVATION_PRESERVED_OUT_OF_DOMAIN`
- `DERIVED_FEATURE_DOMAIN_MISMATCH`
- `FUSION_INPUT_DOMAIN_CONFLICT`
- `CLAIM_STRENGTH_OVERREACH`
- `HISTORICAL_VERSION_PINNED`
- `NOT_CHARACTERIZED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence classifications for one observation/claim/time scope. They are not accuracy guarantees, uncertainty calculations, safety certification, calibration results or permission to operate.

Scenario-local PASS/FAIL labels in EXP-313 are not global system scores.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- measurand, units, reference frame or temporal/spatial support is insufficiently defined;
- actual operating conditions are missing or their own measurement validity is unknown;
- envelope versions conflict or cannot be pinned to the observation;
- joint operating conditions are uncharacterized;
- calibration identity/configuration/reference or domain does not match;
- dynamic conditions are outside static-only evidence;
- relevant influence quantities or compensation inputs are missing;
- uncertainty evidence is unavailable or not applicable to the result;
- processing may have removed relevant signal content and its effect is uncharacterized;
- derived feature or downstream inference domain is unknown;
- extrapolation is hidden or its assumptions are unsupported;
- a physical operating limit violation is evidenced;
- a claim would exceed the available measurement evidence;
- an operational action would be required to resolve the question.

## 12. Research-derived principles and limits

### 12.1 Measurement begins with a defined measurand and model
JCGM 100:2008 states that measurement requires specification of the measurand, method and procedure; a result is an estimate and is complete only with uncertainty. The measurement model must include significant input quantities and influence factors.

**AL-400 implication:** a bare numeric value is not a complete measurement object. The exact quantity, conditions, model, uncertainty and procedure must remain linked.

### 12.2 Uncertainty depends on components and covariance
NIST TN 1297 describes combined standard uncertainty as a combination of standard uncertainty components, with covariances where appropriate. NIST also requires reporting the basis and components of uncertainty.

**AL-400 implication:** uncertainty from a different domain or a model that assumes unsupported independence cannot be copied as a universal confidence label.

### 12.3 Sensor performance is multidimensional
Sensor literature identifies transfer function, dynamic range, sensitivity, resolution, signal-to-noise ratio, frequency response, lag, resonance, damping, systematic and random errors as distinct characteristics.

**AL-400 implication:** a value can be within a nominal range while dynamic or other performance conditions remain unsupported.

### 12.4 Environmental and installation conditions matter
NIST sensor handbook guidance identifies temperature, shock, vibration, humidity, pressure, corrosive environment, magnetic/RF fields and mounting strain as application considerations. ASHRAE measurement guidance lists model, stochastic, standard, drift, environmental, interference, resolution and data-analysis contributions to uncertainty.

**AL-400 implication:** device survival range and actual measurement uncertainty under installed conditions must not be conflated.

### 12.5 Limits
AL-400 does not:
- define universal operating limits, uncertainty thresholds, bandwidth ratios or sample rates;
- infer physical condition values from absent metadata;
- calculate uncertainty, covariance, corrections or sensor transfer functions;
- recalibrate, adjust, filter or repair sensor data;
- declare a device safe merely because it is within its physical operating limits;
- certify a measurement, process, sensor or system;
- replace owner-defined measurement procedures, calibration, validation or safety engineering.

## 13. Acceptance criteria

1. Exact observation, measurand, source, configuration, claim and time scope are pinned.
2. Physical limits, performance domain, calibration domain and model validation domain remain distinct.
3. Actual condition vectors and their uncertainty/source lineage are reconstructed.
4. Joint conditions, dynamic regime, range, hysteresis, environmental and installation effects are checked.
5. Calibration, measurement model and uncertainty evidence match the observation and claim.
6. Sampling and transformations preserve the signal properties required by the task.
7. Raw and derived feature validity remain separate.
8. Out-of-domain and not-characterized observations are preserved, not hidden.
9. Claim language does not exceed evidence.
10. AL-400 remains read-only and preserves canonical owner authority.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
