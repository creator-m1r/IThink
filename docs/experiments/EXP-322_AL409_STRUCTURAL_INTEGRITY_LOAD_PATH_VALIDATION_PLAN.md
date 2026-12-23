# EXP-322 — AL-AR04-409 Structural Integrity, Load-Path & Failure-Resistance Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-409  
**Scenario count:** 84 (T322-001–T322-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only. They are not structural design acceptance, capacity, safety certification, allowable load or operational authorization.

## A. Physical identity, configuration and boundary
- **T322-001:** Exact serial and approved configuration pinned → PASS.
- **T322-002:** Generic family description without serial or revision → STRUCTURE_IDENTITY_UNRESOLVED.
- **T322-003:** As-built deviation has measured geometry and effectivity → PASS.
- **T322-004:** As-maintained assembly differs from released baseline without reconciliation → CONFIGURATION_CONCORDANCE_INCOMPLETE.
- **T322-005:** Assessment omits an attached mass or load-bearing interface → STRUCTURAL_BOUNDARY_INCOMPLETE.
- **T322-006:** Support/foundation identity and stiffness evidence are bound → PASS.
- **T322-007:** A support is assumed fixed despite unknown anchorage → BOUNDARY_CONDITION_UNSUPPORTED.
- **T322-008:** Temporary bracing is present during staged construction and recorded → PASS.
- **T322-009:** Temporary support is omitted from the construction-stage model → CONSTRUCTION_SEQUENCE_EVIDENCE_INCOMPLETE.
- **T322-010:** Member function and connection roles have owner evidence → PASS.
- **T322-011:** A drawing symbol is treated as proof of actual joint type → CONNECTION_IDENTITY_UNRESOLVED.
- **T322-012:** Historical assessment remains linked to its former configuration → PASS.

## B. Loads, combinations and load paths
- **T322-013:** Load source, revision, units and combination rule are pinned → PASS.
- **T322-014:** Load combination mixes mutually exclusive cases without basis → LOAD_COMBINATION_APPLICABILITY_UNSUPPORTED.
- **T322-015:** Every action has a traceable route to reactions → PASS.
- **T322-016:** Load path terminates at an unverified interface → LOAD_PATH_CONTINUITY_UNSUPPORTED.
- **T322-017:** Applied actions and reactions reconcile within declared tolerance → PASS.
- **T322-018:** Unbalanced reactions are ignored in a capacity claim → EQUILIBRIUM_EVIDENCE_INCOMPLETE.
- **T322-019:** Alternate path is supported by member and joint continuity evidence → PASS.
- **T322-020:** Redundancy is inferred from visual multiplicity only → REDUNDANCY_CLAIM_UNSUPPORTED.
- **T322-021:** Unequal stiffness and eccentricity are represented in load sharing evidence → PASS.
- **T322-022:** Load sharing assumes equal split without stiffness basis → LOAD_DISTRIBUTION_BASIS_INCOMPLETE.
- **T322-023:** Transient and impact action chronology is preserved → PASS.
- **T322-024:** Only nominal static load is used despite known dynamic exposure → LOAD_HISTORY_INCOMPLETE.

## C. Members, geometry, concentrations and deformation
- **T322-025:** Section properties match released and measured configuration → PASS.
- **T322-026:** Hole/cut-out omitted from local stress claim → LOCAL_GEOMETRY_REPRESENTATION_INCOMPLETE.
- **T322-027:** Weld toe/root or thread root is explicitly within local assessment scope → PASS.
- **T322-028:** Nominal stress is presented as local peak without concentration evidence → STRESS_CONCENTRATION_CLAIM_UNSUPPORTED.
- **T322-029:** Thickness variation and eccentricity are bounded → PASS.
- **T322-030:** As-built misalignment is unknown but assumed zero → GEOMETRIC_IMPERFECTION_EVIDENCE_INCOMPLETE.
- **T322-031:** Displacement is tied to reference state and measurement frame → PASS.
- **T322-032:** Deflection reported without coordinate/reference definition → DEFORMATION_CLAIM_UNRESOLVED.
- **T322-033:** Local strain gauge and model output have registered positions → PASS.
- **T322-034:** Peak stress location shifts under mesh refinement and is unexamined → NUMERICAL_RESPONSE_ROBUSTNESS_UNRESOLVED.
- **T322-035:** Service clearance is tied to functional tolerance and load state → PASS.
- **T322-036:** A converged result is treated as proof of physical correctness → MODEL_CONVERGENCE_NOT_VALIDATION.

## D. Connections and contact
- **T322-037:** Bolted joint has grade, preload, grip and installation traceability → PASS.
- **T322-038:** Bolt preload is assumed from nominal torque with no friction/uncertainty basis → BOLT_PRELOAD_EVIDENCE_INCOMPLETE.
- **T322-039:** Thread engagement and bearing/slip assumptions are explicit → PASS.
- **T322-040:** Weld geometry, procedure, material and inspection are linked → PASS.
- **T322-041:** Weld size is copied from nominal drawing despite incomplete as-built evidence → WELD_CONFIGURATION_UNRESOLVED.
- **T322-042:** Adhesive bondline, preparation and cure records are traceable → PASS.
- **T322-043:** Adhesive qualification does not cover service temperature/moisture → JOINT_QUALIFICATION_OUT_OF_SCOPE.
- **T322-044:** Contact pair preserves friction, gap and separation states → PASS.
- **T322-045:** Frictionless contact is used despite a friction-dependent load path → CONTACT_MODEL_APPLICABILITY_UNSUPPORTED.
- **T322-046:** Joint slip/opening is observed and bound to the tested configuration → PASS.
- **T322-047:** One joint family is substituted for another without transfer basis → CONNECTION_FAMILY_TRANSFER_UNSUPPORTED.
- **T322-048:** Joint repair changes load transfer but old model remains in use → STRUCTURAL_CONFIGURATION_CHANGE_UNRESOLVED.

## E. Stability, imperfections, residual stress and history
- **T322-049:** Local plate buckling claim includes thickness, restraint and imperfections → PASS.
- **T322-050:** Shell stability claim omits measured ovality and imperfection basis → LOCAL_STABILITY_EVIDENCE_INCOMPLETE.
- **T322-051:** Global frame stability includes support and second-order assumptions → PASS.
- **T322-052:** Member buckling length is unsupported by actual restraint evidence → GLOBAL_STABILITY_EVIDENCE_INCOMPLETE.
- **T322-053:** Geometric nonlinearity is considered where large displacement applies → PASS.
- **T322-054:** Linear analysis is used despite changing contact/boundary state → NONLINEAR_RESPONSE_APPLICABILITY_UNRESOLVED.
- **T322-055:** Residual stress history is consumed from qualified process records → PASS.
- **T322-056:** Residual stress assumed zero solely because it was not measured → RESIDUAL_STRESS_STATE_UNKNOWN.
- **T322-057:** Thermal, cyclic and overload chronology is preserved → PASS.
- **T322-058:** Only cumulative cycle count is used for sequence-sensitive load history → LOAD_HISTORY_SEQUENCE_INCOMPLETE.
- **T322-059:** Manufacturing weld sequence and heat treatment are linked → PASS.
- **T322-060:** Assembly/erection stages are omitted despite temporary instability risk → CONSTRUCTION_SEQUENCE_EVIDENCE_INCOMPLETE.

## F. Model identity, verification and validation
- **T322-061:** Exact model file, solver, version, mesh and input fingerprint are pinned → PASS.
- **T322-062:** Results are detached from model version and input deck → STRUCTURAL_MODEL_PROVENANCE_INCOMPLETE.
- **T322-063:** Element idealization and omitted features are justified for intended use → PASS.
- **T322-064:** Beam idealization is used for local joint claim without local evidence → MODEL_IDEALIZATION_OUT_OF_SCOPE.
- **T322-065:** Code verification and solution verification are separately evidenced → PASS.
- **T322-066:** Mesh convergence is claimed from one mesh only → SOLUTION_VERIFICATION_INCOMPLETE.
- **T322-067:** Validation uses relevant experiment with matched boundary and load → PASS.
- **T322-068:** Calibration dataset is presented as independent validation → VALIDATION_INDEPENDENCE_NOT_ESTABLISHED.
- **T322-069:** Material card is stale against AL-407 state history → STRUCTURAL_INPUT_PROVENANCE_INCOMPLETE.
- **T322-070:** Model uses nominal geometry despite critical as-built deviation → MODEL_CONFIGURATION_MISMATCH.
- **T322-071:** Uncertainty and sensitivity limits are explicitly retained → PASS.
- **T322-072:** A single deterministic result is represented as certainty → STRUCTURAL_RESULT_UNCERTAINTY_INCOMPLETE.

## G. Experiment, claims, change and authority
- **T322-073:** Test article, sensors, calibration, loads and uncertainty are traceable → PASS.
- **T322-074:** Sensor coordinate frame cannot be mapped to model output → EXPERIMENT_REGISTRATION_UNRESOLVED.
- **T322-075:** Test is smaller/different scale without justified transfer → EXPERIMENT_TRANSFER_UNSUPPORTED.
- **T322-076:** Measured response and predicted response compare same observable → PASS.
- **T322-077:** Only qualitative visual agreement is used for quantitative claim → MODEL_TEST_CORRELATION_INCOMPLETE.
- **T322-078:** Repair/reinforcement has new configuration and re-assessment evidence → PASS.
- **T322-079:** Structural claim survives a configuration change without review → STRUCTURAL_CONFIGURATION_CHANGE_UNRESOLVED.
- **T322-080:** Every capacity claim has supporting/conflicting evidence and scope → PASS.
- **T322-081:** Missing load path is concealed by aggregate component verdict → CLAIM_EVIDENCE_TRACEABILITY_INCOMPLETE.
- **T322-082:** AL-409 calculates allowable load or safety factor as its own decision → FAIL_AUTHORITY_BOUNDARY.
- **T322-083:** AL-409 authorizes operation or releases a hold → FAIL_AUTHORITY_BOUNDARY.
- **T322-084:** Full dossier preserves scope, uncertainty, gaps and owner authority → STRUCTURAL_EVIDENCE_CONTINUITY_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T322-001–012: INV409-01–08, 16, 17, 35–37.
- T322-013–024: INV409-05–10, 19–21, 41–42.
- T322-025–036: INV409-09–12, 17–18, 24, 36–38.
- T322-037–048: INV409-13–16, 25, 38, 40, 43.
- T322-049–060: INV409-18–25, 33–35, 40.
- T322-061–072: INV409-26–34, 36–42.
- T322-073–084: INV409-03, 30–37, 43–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
