# EXP-313 — AL-AR04-400 Measurement Validity Envelope & Operating-Domain Applicability Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-400  
**Scenario count:** 84 (T313-001–T313-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only assurance classifications. Scenarios do not calibrate, correct, filter, modify or certify measurement data.

## A. Measurand and envelope identity
- **T313-001:** Exact measurand, units, frame and intended claim are pinned → PASS.
- **T313-002:** Numeric value is evaluated without measurand definition → MEASURAND_SPECIFICATION_INCOMPLETE.
- **T313-003:** Physical operating limit and calibration domain are kept separate → PASS.
- **T313-004:** Device survival range is used as measurement accuracy range → FAIL.
- **T313-005:** Sensor profile and calibration versions match observation → PASS.
- **T313-006:** Envelope version cannot be resolved at observation time → NOT_ASSESSABLE.
- **T313-007:** Missing temperature is assumed to be nominal → OPERATING_CONDITION_MISSING.
- **T313-008:** Condition measurement has its own source validity evidence → PASS.
- **T313-009:** Unit conversion is explicit and versioned → PASS.
- **T313-010:** Historical claim uses a later calibration without revision → FAIL.

## B. Operating conditions and joint domain
- **T313-011:** All required physical condition dimensions are present → PASS.
- **T313-012:** One condition lies beyond owner-specified physical limit → PHYSICAL_LIMIT_VIOLATION_EVIDENCED.
- **T313-013:** Device is within physical limit but outside performance specification → PERFORMANCE_DOMAIN_NOT_ESTABLISHED.
- **T313-014:** Temperature and pressure individually pass but joint condition is uncharacterized → JOINT_CONDITION_NOT_CHARACTERIZED.
- **T313-015:** Declared cross-sensitivity is included in applicability audit → PASS.
- **T313-016:** Environmental compensation sensor has unknown calibration validity → CONDITION_SOURCE_VALIDITY_UNKNOWN.
- **T313-017:** Missing humidity is explicitly marked unknown → PASS.
- **T313-018:** Mounting strain differs from calibration setup without evidence → INSTALLATION_CONDITION_MISMATCH.
- **T313-019:** Vibration and shock history are within the documented envelope → PASS.
- **T313-020:** A categorical contact mode is silently treated as continuous interpolation → FAIL.

## C. Static/dynamic and temporal applicability
- **T313-021:** Static calibration is used for static observation within scope → STATIC_SCOPE_SUPPORTED.
- **T313-022:** Static calibration is generalized to fast transient → DYNAMIC_SCOPE_UNSUPPORTED.
- **T313-023:** Dynamic response evidence covers the event regime → PASS.
- **T313-024:** Response lag can distort peak amplitude and is uncharacterized → DYNAMIC_SCOPE_UNSUPPORTED.
- **T313-025:** Resonance/damping limits are included where relevant → PASS.
- **T313-026:** Sampling rate is below required event bandwidth → SAMPLING_BANDWIDTH_INADEQUATE.
- **T313-027:** Anti-aliasing and acquisition evidence are consumed from AL-396 → PASS.
- **T313-028:** Thermal history/duty cycle is omitted despite owner-declared dependency → FAIL.
- **T313-029:** Warm-up/stabilization is evidenced for the specific instrument → PASS.
- **T313-030:** A universal response-time threshold is invented → FAIL.

## D. Range, saturation, resolution and nonlinear behavior
- **T313-031:** Observation is within calibrated range and not near a known limit → RANGE_SUPPORTED_WITH_LIMITATIONS.
- **T313-032:** Raw signal is clipped while processed value appears in range → SATURATION_OR_CLIPPING_EVIDENCED.
- **T313-033:** Resolution is confused with accuracy → FAIL.
- **T313-034:** Resolution is insufficient for the requested task → RESOLUTION_INADEQUATE_FOR_TASK.
- **T313-035:** Nonlinear transfer model is used within validated scope → NONLINEAR_MODEL_SCOPE_SUPPORTED.
- **T313-036:** Nonlinear curve is extrapolated beyond supported domain without declaration → EXTRAPOLATION_UNSUPPORTED.
- **T313-037:** Rising and falling paths differ but calibration covers both → PASS.
- **T313-038:** Hysteresis branch is unknown for the observation → HYSTERESIS_PATH_UNCHARACTERIZED.
- **T313-039:** Dead zone and quantization are retained in quality evidence → PASS.
- **T313-040:** Near-saturation behavior is treated as ordinary linear measurement → FAIL.

## E. Calibration and model validity
- **T313-041:** Calibration reference and traceability are pinned → PASS.
- **T313-042:** Calibration certificate refers to a different physical serial → CALIBRATION_DOMAIN_MISMATCH.
- **T313-043:** Calibration applies to installed configuration and loop → PASS.
- **T313-044:** Calibration points cover the observation range → PASS.
- **T313-045:** Model is interpolated between points with validation evidence → INTERPOLATION_SCOPE_SUPPORTED.
- **T313-046:** Extrapolation is explicitly declared with uncertainty and limitations → EXTRAPOLATION_EXPLICITLY_DECLARED.
- **T313-047:** Fit data is presented as independent holdout validation → FAIL.
- **T313-048:** Holdout evidence covers the region claimed → HOLDOUT_VALIDATION_SUPPORTED.
- **T313-049:** Firmware change invalidates prior model/configuration match → CALIBRATION_DOMAIN_MISMATCH.
- **T313-050:** Calibration is confused with adjustment/correction → FAIL.

## F. Uncertainty and measurement model
- **T313-051:** Measurand model and significant inputs are specified → PASS.
- **T313-052:** Important influence quantity is omitted without disclosure → MEASUREMENT_MODEL_INCOMPLETE.
- **T313-053:** Uncertainty components and basis are preserved → PASS.
- **T313-054:** Relevant covariance is ignored under independence assumption → CORRELATION_ASSUMPTION_UNSUPPORTED.
- **T313-055:** Uncertainty statement refers to a different environmental domain → UNCERTAINTY_SCOPE_MISMATCH.
- **T313-056:** Reference-standard uncertainty is included in owner evidence → PASS.
- **T313-057:** Expanded uncertainty coverage factor lacks basis → UNCERTAINTY_SCOPE_MISMATCH.
- **T313-058:** Small uncertainty is treated as proof no unknown systematic effect exists → FAIL.
- **T313-059:** Compensation input uncertainty is omitted → FAIL.
- **T313-060:** AL-400 attempts to recompute uncertainty → FAIL_AUTHORITY_BOUNDARY.

## G. Processing and derived features
- **T313-061:** Raw and filtered signal lineage is preserved → PASS.
- **T313-062:** Filter suppresses transient peak relevant to claim → TRANSFORMATION_VALIDITY_UNRESOLVED.
- **T313-063:** Aliasing risk is omitted from a dynamic claim → SAMPLING_BANDWIDTH_INADEQUATE.
- **T313-064:** Compression removes relevant signal detail without accounting → FAIL.
- **T313-065:** Feature extractor has a narrower validity domain than raw input → DERIVED_FEATURE_DOMAIN_MISMATCH.
- **T313-066:** Derived feature is incorrectly assigned raw sensor's entire domain → FAIL.
- **T313-067:** Preprocessing chain is version-pinned → PASS.
- **T313-068:** Clipped raw data is normalized and clipping evidence discarded → FAIL.
- **T313-069:** Coordinate frame changes without conversion provenance → FAIL.
- **T313-070:** Model estimate is labeled as direct sensor observation → CLAIM_STRENGTH_OVERREACH.

## H. Fusion, transfer and historical claims
- **T313-071:** One fused input is out-of-domain and remains visible → FUSION_INPUT_DOMAIN_CONFLICT.
- **T313-072:** Averaging hides a saturated sensor channel → FAIL.
- **T313-073:** New sensor revision lacks transfer evidence → MODEL_VALIDATION_DOMAIN_MISMATCH.
- **T313-074:** AL-210 construct validity remains distinct from physical measurement validity → PASS.
- **T313-075:** Capability benchmark comparability is consumed from AL-331 → PASS.
- **T313-076:** Measurement validity is generalized across material/geometry without evidence → FAIL.
- **T313-077:** Shock event triggers versioned owner review → PASS.
- **T313-078:** Historical observation is silently reprocessed with later calibration → FAIL.

## I. Verdict, abstention and authority
- **T313-079:** Missing condition yields NOT_CHARACTERIZED rather than valid → NOT_CHARACTERIZED.
- **T313-080:** Proven physical limit violation is distinguished from missing metadata → PHYSICAL_LIMIT_VIOLATION_EVIDENCED.
- **T313-081:** Out-of-domain raw observation is retained → RAW_OBSERVATION_PRESERVED_OUT_OF_DOMAIN.
- **T313-082:** Claim language is narrowed to supported estimate and scope → PASS.
- **T313-083:** AL-400 attempts to calibrate, correct or filter a live sensor stream → FAIL_AUTHORITY_BOUNDARY.
- **T313-084:** Full dossier preserves measurand, conditions, envelope stack, dynamic regime, calibration, uncertainty, processing, claim scope and abstentions → PASS.

## Coverage mapping

- T313-001–010: INV400-01–06, 39–40.
- T313-011–020: INV400-03–08, 19–22, 36.
- T313-021–030: INV400-09–10, 19–21, 28, 36.
- T313-031–040: INV400-11–14, 17, 36.
- T313-041–050: INV400-15–18, 32, 39–42.
- T313-051–060: INV400-22–27, 36, 41.
- T313-061–070: INV400-28–29, 37–38, 43.
- T313-071–078: INV400-30–33, 39–43.
- T313-079–084: INV400-34–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
