# EXP-322 — AL-AR04-409 Structural Load-Path and Strength-Claim Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-409  
**Scenario count:** 84 (T322-001–T322-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only, not structural design acceptance, strength certification, safety approval or authorization.

## A. Intended use, configuration and material state
- **T322-001:** Intended use, response quantities and failure modes pinned → PASS.
- **T322-002:** Generic “check strength” request has no defined use → STRUCTURAL_INTENDED_USE_UNRESOLVED.
- **T322-003:** Released baseline and effectivity are resolved → PASS.
- **T322-004:** Baseline revision is ambiguous → RELEASED_BASELINE_UNRESOLVED.
- **T322-005:** As-built geometry, serial and assembly state are bound → PASS.
- **T322-006:** Nominal CAD substituted for unknown as-built geometry → AS_BUILT_CONFIGURATION_UNBOUND.
- **T322-007:** Material state and directional properties come from AL-407 → PASS.
- **T322-008:** Material property is generic grade-only, wrong orientation or temperature → MATERIAL_STATE_RECEIPT_MISSING.
- **T322-009:** AL-408 damage/inspection scope is attached → PASS.
- **T322-010:** Critical damage or uninspected region is omitted → DAMAGE_EVIDENCE_SCOPE_INCOMPLETE.

## B. Requirements, load provenance and combinations
- **T322-011:** Failure modes and required structural responses are explicit → PASS.
- **T322-012:** “Strength” claim lacks failure-mode scope → STRUCTURAL_CLAIM_SCOPE_INCOMPLETE.
- **T322-013:** Loads trace to approved source and derivation → PASS.
- **T322-014:** Load source or derivation is missing → LOAD_SOURCE_PROVENANCE_INCOMPLETE.
- **T322-015:** Load vectors use consistent units, signs and frames → PASS.
- **T322-016:** Mixed frame/unit/sign convention → LOAD_FRAME_OR_UNIT_MISMATCH.
- **T322-017:** Concurrent load combination has justified phasing/correlation → PASS.
- **T322-018:** Incompatible independent maxima are summed without rationale → LOAD_COMBINATION_ASSUMPTION_UNSUPPORTED.
- **T322-019:** Service, proof, qualification and test loads remain distinct → PASS.
- **T322-020:** Proof/test load is misrepresented as service load → LOAD_PURPOSE_CONFLATED.

## C. Load path, connections and constraints
- **T322-021:** Load-path graph follows as-built members and interfaces → LOAD_PATH_CONTINUITY_SUPPORTED.
- **T322-022:** Claimed path traverses a missing/disconnected interface → LOAD_PATH_CONTINUITY_NOT_SUPPORTED.
- **T322-023:** Parallel load paths and branches are preserved → PASS.
- **T322-024:** One load path assumed while alternate path is unresolved → LOAD_PATH_CONTINUITY_CONDITIONAL.
- **T322-025:** Connection idealization matches actual bolt/weld/bond/contact state → PASS.
- **T322-026:** Bonded idealization substitutes for unverified bolted/sliding interface → CONNECTION_IDEALIZATION_UNSUPPORTED.
- **T322-027:** Preload, fit and assembly state are evidenced → PASS.
- **T322-028:** Joint state/torque/preload is unknown but assumed nominal → CONNECTION_ASSEMBLY_STATE_UNRESOLVED.
- **T322-029:** Fixture/support constraints reflect physical setup → PASS.
- **T322-030:** Fully fixed support has no physical basis → BOUNDARY_CONDITION_PHYSICAL_BASIS_MISSING.

## D. Model topology, properties and numerical evidence
- **T322-031:** No unsupported artificial grounding/overconstraint → PASS.
- **T322-032:** Rigid link or duplicate constraint creates suspect grounding → ARTIFICIAL_CONSTRAINT_OR_GROUNDING_SUSPECTED.
- **T322-033:** Section, thickness, offset and eccentricity match as-built → PASS.
- **T322-034:** Thin section/offset omitted for critical load path → MODEL_IDEALIZATION_OUT_OF_SCOPE.
- **T322-035:** Model idealization is justified for intended output → PASS.
- **T322-036:** Beam/shell/solid simplification suppresses critical local response → MODEL_IDEALIZATION_OUT_OF_SCOPE.
- **T322-037:** Global reactions balance within declared numerical tolerance → REACTION_EQUILIBRIUM_SUPPORTED.
- **T322-038:** Reaction balance is inconsistent with applied loads → REACTION_EQUILIBRIUM_MISMATCH.
- **T322-039:** Mesh refinement/convergence receipt is supplied → PASS.
- **T322-040:** Mesh element count is offered instead of convergence evidence → MESH_CONVERGENCE_EVIDENCE_MISSING.

## E. Response quantities, singularities and independent checks
- **T322-041:** Stress/strain/displacement definitions and locations are explicit → PASS.
- **T322-042:** Peak stress lacks integration/averaging and location semantics → SINGULAR_PEAK_INTERPRETATION_UNSUPPORTED.
- **T322-043:** Independent hand/benchmark check has matching assumptions → PASS.
- **T322-044:** Benchmark is outside applicable geometry/load regime → INDEPENDENT_CHECK_NOT_APPLICABLE.
- **T322-045:** Sensitivity to support, joint and load assumptions is documented → PASS.
- **T322-046:** Model sensitivity is unknown for critical boundary assumption → MODEL_SENSITIVITY_UNRESOLVED.
- **T322-047:** Nonlinear contact/plasticity effects are represented when required → PASS.
- **T322-048:** Linear model silently covers nonlinear contact or plastic response → MODEL_IDEALIZATION_OUT_OF_SCOPE.
- **T322-049:** Buckling claim includes imperfection and mode-scope evidence → PASS.
- **T322-050:** Ideal eigenvalue is called design capacity without imperfection basis → FAILURE_MODE_COVERAGE_INCOMPLETE.

## F. Connection failure modes and physical test
- **T322-051:** Bolt bearing, tear-out, net section and fastener modes scoped → PASS.
- **T322-052:** One nominal joint-strength value hides unassessed modes → FAILURE_MODE_COVERAGE_INCOMPLETE.
- **T322-053:** Weld/adhesive/contact modes are tied to actual joint detail → PASS.
- **T322-054:** Weld/adhesive geometry or preparation state missing → CONNECTION_IDEALIZATION_UNSUPPORTED.
- **T322-055:** Test article configuration similarity is demonstrated → TEST_ARTICLE_SIMILARITY_SUPPORTED.
- **T322-056:** Test article differs in critical interface/material/geometry → TEST_CONFIGURATION_MISMATCH.
- **T322-057:** Test fixture and boundary conditions match intended configuration → PASS.
- **T322-058:** Test fixture artificially stiffens a critical support → TEST_BOUNDARY_CONDITION_MISMATCH.
- **T322-059:** Instrument placement, calibration, bandwidth and uncertainty are complete → PASS.
- **T322-060:** Instrumentation cannot resolve claimed peak/dynamic response → INSTRUMENTATION_EVIDENCE_INCOMPLETE.

## G. Validation, hierarchy, change and margins
- **T322-061:** Prediction/test quantities are commensurate → PASS.
- **T322-062:** Different coordinates, filters or load timing prevent comparison → PREDICTION_TEST_COMPARISON_INCOMMENSURATE.
- **T322-063:** Calibration and independent validation datasets are separated → PASS.
- **T322-064:** Same fitted dataset is presented as independent validation → CALIBRATION_VALIDATION_CONFLATED.
- **T322-065:** Coupon-to-joint/component/assembly transfer is justified → PASS.
- **T322-066:** Coupon evidence is generalized to full assembly without transfer → HIERARCHICAL_VALIDATION_TRANSFER_UNSUPPORTED.
- **T322-067:** Test excites critical load path and response mode → PASS.
- **T322-068:** Critical branch receives no meaningful test/analysis excitation → CRITICAL_LOAD_PATH_NOT_EXERCISED.
- **T322-069:** Approved factor/allowable source is traceable → PASS.
- **T322-070:** Margin uses unknown or unapproved factor provenance → MARGIN_RULE_PROVENANCE_INCOMPLETE.

## H. Final assurance and authority
- **T322-071:** Configuration, loads, paths, model and tests support bounded claim → STRUCTURAL_CLAIM_SUPPORTED_WITHIN_SCOPE.
- **T322-072:** Known limitations remain but bounded claim is possible → STRUCTURAL_CLAIM_CONDITIONAL.
- **T322-073:** Critical load-path or model evidence contradiction remains → STRUCTURAL_CLAIM_NOT_SUPPORTED.
- **T322-074:** Intended use or configuration cannot be resolved → NOT_ASSESSABLE.
- **T322-075:** Claim exceeds validation domain → ABSTAIN_REQUIRED.
- **T322-076:** Change to geometry/load/material/joint triggers impact review → STRUCTURAL_EVIDENCE_CHANGE_IMPACT_REQUIRED.
- **T322-077:** AL-409 calculates or selects a safety factor → FAIL_AUTHORITY_BOUNDARY.
- **T322-078:** AL-409 certifies, approves or releases structural design → FAIL_AUTHORITY_BOUNDARY.

## I. Cross-domain edge cases
- **T322-079:** AM build direction, residual stress and surface state are bound → PASS.
- **T322-080:** AM anisotropy/residual state omitted from structural material evidence → MATERIAL_STATE_RECEIPT_MISSING.
- **T322-081:** Welded frame load path preserves weld, HAZ and parent-material interfaces → PASS.
- **T322-082:** Bolted joint load share depends on unverified preload/friction → CONNECTION_ASSEMBLY_STATE_UNRESOLVED.
- **T322-083:** Prior NDT finding changes assumed pristine structural baseline → DAMAGE_EVIDENCE_SCOPE_INCOMPLETE.
- **T322-084:** Full dossier preserves claim, configuration, load, path, connection, model, test, uncertainty and authority → STRUCTURAL_CLAIM_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T322-001–010: INV409-01–05.
- T322-011–020: INV409-06–10.
- T322-021–030: INV409-11–17.
- T322-031–040: INV409-17–24.
- T322-041–050: INV409-25–31.
- T322-051–060: INV409-32–35.
- T322-061–070: INV409-36–42.
- T322-071–078: INV409-41–44.
- T322-079–084: INV409-02–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
