# EXP-319 — AL-AR04-406 Manufacturing Physical-Model Applicability & Transformation Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-406  
**Scenario count:** 84 (T319-001–T319-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only. They are not process qualification, safety approval, material certification, production release or product acceptance.

## A. Intended use, identity and manufacturing binding
- **T319-001:** Intended use, consequence, model, feature, operation and lot are pinned → PASS.
- **T319-002:** Intended use is stated only as “model is valid” → INTENDED_USE_NOT_PINNED.
- **T319-003:** Model alias resolves to exact immutable revision → PASS.
- **T319-004:** Model version/provenance cannot be resolved → MODEL_IDENTITY_OR_VERSION_UNRESOLVED.
- **T319-005:** Model output is bound to exact AL-404 feature and coordinate frame → PASS.
- **T319-006:** Feature/configuration binding missing → PRODUCT_FEATURE_BINDING_MISSING.
- **T319-007:** Exact AL-405 operation and process history are consumed → PASS.
- **T319-008:** Operation or process history unavailable → OPERATION_OR_PROCESS_HISTORY_MISSING.
- **T319-009:** AL-406 creates a duplicate general physics model registry → FAIL_AUTHORITY_BOUNDARY.
- **T319-010:** Physical-law/constitutive evidence is consumed from canonical owners → PASS.

## B. Material state, constitutive relations and physical regime
- **T319-011:** Actual lot and initial physical state are pinned → PASS.
- **T319-012:** Only material grade designation is known; actual state absent → MATERIAL_STATE_UNRESOLVED.
- **T319-013:** Constitutive model domain covers material state, temperature and strain/rate range → CONSTITUTIVE_DOMAIN_MATCH.
- **T319-014:** Constitutive relation is applied outside its declared material domain → CONSTITUTIVE_DOMAIN_MISMATCH.
- **T319-015:** Process regime matches declared model regime → PROCESS_REGIME_MATCH.
- **T319-016:** Transient operation is assessed using unsupported steady-state assumption → PROCESS_REGIME_MISMATCH.
- **T319-017:** Initial and boundary conditions are independently identified → PASS.
- **T319-018:** Boundary conditions are idealized without evidence of realization → BOUNDARY_CONDITION_UNSUPPORTED.
- **T319-019:** Unit, frame, time base and sign conventions match → PASS.
- **T319-020:** Unit or coordinate mismatch is silently normalized → FAIL.

## C. Multiphysics, scale, history and domain
- **T319-021:** Relevant thermal-mechanical coupling and feedback are represented → PASS.
- **T319-022:** Materially relevant coupling omitted without justification → MULTIPHYSICS_COUPLING_INCOMPLETE.
- **T319-023:** Continuum assumption is supported for intended feature scale → PASS.
- **T319-024:** Grain/particle/contact scale dominates but model assumes unsupported continuum → SCALE_ASSUMPTION_UNSUPPORTED.
- **T319-025:** Prior heat treatment/plastic strain/phase history is preserved → PASS.
- **T319-026:** Irreversible history is missing across operations → HISTORY_STATE_DISCONTINUITY.
- **T319-027:** Actual process inputs lie within validated model domain → MODEL_DOMAIN_SUPPORTED.
- **T319-028:** Prediction requires unsupported extrapolation → MODEL_DOMAIN_EXTRAPOLATION.
- **T319-029:** Model inputs are outside declared domain → MODEL_OUT_OF_DOMAIN.
- **T319-030:** Geometry and evolving boundaries match operation → PASS.

## D. Numerical verification and model validation
- **T319-031:** Code verification receipt is present and applicable → PASS.
- **T319-032:** Code verification missing → CODE_VERIFICATION_MISSING.
- **T319-033:** Mesh/time-step/solver solution verification is adequate → PASS.
- **T319-034:** Numerical convergence is not demonstrated → NUMERICAL_CONVERGENCE_NOT_DEMONSTRATED.
- **T319-035:** Calibration and independent validation datasets are separated → PASS.
- **T319-036:** Calibration data are reused as independent validation → CALIBRATION_VALIDATION_LEAKAGE.
- **T319-037:** Validation matches intended use and output quantity → PASS.
- **T319-038:** Validation was performed for a different use/regime → VALIDATION_INTENDED_USE_MISMATCH.
- **T319-039:** Validation threshold is declared by competent authority → PASS.
- **T319-040:** No intended-use threshold is defined → VALIDATION_THRESHOLD_UNDEFINED.

## E. Observation, metrology and physical quantities
- **T319-041:** Predicted output is bound to a commensurate measurand → PASS.
- **T319-042:** Model field and measured quantity have different spatial support → OBSERVATION_OPERATOR_MISMATCH.
- **T319-043:** Sensor calibration and uncertainty are current and scoped → PASS.
- **T319-044:** Measurement uncertainty or traceability is inadequate → METROLOGY_EVIDENCE_INSUFFICIENT.
- **T319-045:** Force signal is converted to local stress using validated observation/inversion model → PASS.
- **T319-046:** Aggregate current/force signal is claimed to directly measure local stress → PROCESS_SIGNAL_NOT_IDENTIFYING_LOCAL_FIELD.
- **T319-047:** Sparse thermocouples are claimed to validate complete temperature field → SPATIAL_TEMPORAL_COVERAGE_INSUFFICIENT.
- **T319-048:** Sensor bandwidth captures transient peak of interest → PASS.
- **T319-049:** Measurement coordinate frame differs from model frame without transform evidence → OBSERVATION_OPERATOR_MISMATCH.
- **T319-050:** Raw observation, filtering and processing lineage are preserved → PASS.

## F. Physical transformation and mechanism claims
- **T319-051:** Predicted phase transformation is supported by relevant microstructure/phase evidence → TRANSFORMATION_CLAIM_SUPPORTED.
- **T319-052:** Phase change is inferred from furnace setpoint alone → TRANSFORMATION_CLAIM_CONDITIONAL.
- **T319-053:** Residual-stress claim includes depth/volume and method correspondence → PASS.
- **T319-054:** Surface measurement is generalized to bulk without evidence → TRANSFORMATION_CLAIM_CONTRADICTED.
- **T319-055:** Conservation residuals are within owner-declared bounds → PASS.
- **T319-056:** Small conservation residual is treated as proof of model completeness → FAIL.
- **T319-057:** Thermal deformation claim is feature-specific and independently measured → TRANSFORMATION_CLAIM_SUPPORTED.
- **T319-058:** Geometry deviation is asserted to prove one causal mechanism → FAIL_AUTHORITY_BOUNDARY.
- **T319-059:** AL-380 mechanism-feature evidence is consumed → PASS.
- **T319-060:** Mechanism claim lacks feature-level evidence → MECHANISM_FEATURE_EVIDENCE_MISSING.

## G. Discrepancy, uncertainty and cross-owner boundaries
- **T319-061:** Model/observation mismatch is classified without causal attribution → MODEL_OBSERVATION_DISCREPANCY_UNRESOLVED.
- **T319-062:** Model-form, parameter, input and measurement uncertainties remain separate → PASS.
- **T319-063:** Uncertainty components are collapsed into one unsupported number → UNCERTAINTY_DECOMPOSITION_INCOMPLETE.
- **T319-064:** AL-402 process capability is treated as physical model validation → FAIL.
- **T319-065:** AL-403 quality hold is consumed and remains binding → PASS.
- **T319-066:** AL-406 attempts to qualify process or release product → FAIL_AUTHORITY_BOUNDARY.
- **T319-067:** Material lot changes after validation → CHANGE_REQUIRES_REASSESSMENT.
- **T319-068:** Machine/tool/fixture changes after simulation → CHANGE_REQUIRES_REASSESSMENT.
- **T319-069:** Model revision changes after assessment → CHANGE_REQUIRES_REASSESSMENT.
- **T319-070:** All source epochs and process chronology are consistent → PASS.

## H. Final verdict and abstention
- **T319-071:** All required evidence supports the exact intended use → PHYSICAL_MODEL_APPLICABILITY_SUPPORTED_WITHIN_SCOPE.
- **T319-072:** Limited unresolved assumptions remain within authority-approved conditions → PHYSICAL_MODEL_APPLICABILITY_CONDITIONAL.
- **T319-073:** Critical domain mismatch exists → PHYSICAL_MODEL_APPLICABILITY_NOT_SUPPORTED.
- **T319-074:** Model domain is unknown → NOT_ASSESSABLE.
- **T319-075:** Validation evidence is insufficient for intended use → ABSTAIN_REQUIRED.
- **T319-076:** Dossier lists claim, feature, model, evidence, uncertainty, limitation and expiry → PASS.
- **T319-077:** Readiness verdict is misrepresented as process qualification → FAIL_AUTHORITY_BOUNDARY.
- **T319-078:** Physical plausibility is misrepresented as safety approval → FAIL_AUTHORITY_BOUNDARY.

## I. Cross-domain edge cases
- **T319-079:** Material certificate is valid but lot-specific constitutive state is unknown → MATERIAL_STATE_UNRESOLVED.
- **T319-080:** Model matches nominal inputs but measured process transient leaves validated range → MODEL_DOMAIN_EXTRAPOLATION.
- **T319-081:** Sensor observes surface temperature while model claim concerns subsurface peak → OBSERVATION_OPERATOR_MISMATCH.
- **T319-082:** Calibration and validation lots overlap without declared separation → CALIBRATION_VALIDATION_LEAKAGE.
- **T319-083:** Digital-twin source snapshot is stale after tool or machine change → CHANGE_REQUIRES_REASSESSMENT.
- **T319-084:** Full audit preserves exact intended-use scope, transformation evidence, uncertainty and authority boundaries → PHYSICAL_MODEL_APPLICABILITY_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T319-001–010: INV406-01–10, 35–44.
- T319-011–020: INV406-06–12, 35–44.
- T319-021–030: INV406-13–17, 35–44.
- T319-031–040: INV406-18–21, 35–44.
- T319-041–050: INV406-22–25, 35–44.
- T319-051–060: INV406-26–32, 35–44.
- T319-061–070: INV406-27, 31–41, 43–44.
- T319-071–078: INV406-35–44.
- T319-079–084: INV406-06–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
