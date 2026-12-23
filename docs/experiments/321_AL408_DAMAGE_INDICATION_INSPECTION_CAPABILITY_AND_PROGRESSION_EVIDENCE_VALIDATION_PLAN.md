# EXP-321 — AL-AR04-408 Damage-Indication, Inspection-Capability & Progression-Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-408  
**Scenario count:** 84 (T321-001–T321-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only. They are not flaw acceptance/rejection, remaining-life estimates, fitness-for-service or operational authorization.

## A. Target, procedure and execution identity
- **T321-001:** Exact component, region, geometry and coordinate frame pinned → PASS.
- **T321-002:** Only generic equipment description is supplied → INSPECTION_TARGET_UNRESOLVED.
- **T321-003:** Inspection requirement defines target flaw class and coverage → PASS.
- **T321-004:** No target flaw/region/coverage contract exists → INSPECTION_SCOPE_CONTRACT_MISSING.
- **T321-005:** Procedure revision and method family are pinned → PASS.
- **T321-006:** Procedure revision cannot be resolved → METHOD_PROCEDURE_REVISION_UNRESOLVED.
- **T321-007:** Equipment, sensor and software identities are complete → PASS.
- **T321-008:** Inspection event lacks equipment/probe/software lineage → INSPECTION_EXECUTION_IDENTITY_INCOMPLETE.
- **T321-009:** Operator/interpreter qualification scope covers task → PASS.
- **T321-010:** Qualification is for another method/sector → PERSONNEL_SCOPE_NOT_ESTABLISHED.

## B. Calibration, environment, coverage and raw data
- **T321-011:** Pre/post reference checks are bound to event → PASS.
- **T321-012:** Required calibration/reference check is missing → CALIBRATION_OR_REFERENCE_CHECK_MISSING.
- **T321-013:** Surface, coupling and environment are recorded → PASS.
- **T321-014:** Method-relevant environment is unknown → REALIZED_INSPECTION_ENVIRONMENT_INCOMPLETE.
- **T321-015:** Planned and realized coverage agree → PASS.
- **T321-016:** Scan path leaves required region unexamined → REALIZED_COVERAGE_INCOMPLETE.
- **T321-017:** Access/shadow zone is explicitly reported → UNEXAMINED_REGION_PRESENT.
- **T321-018:** Native raw data and processing lineage retained → PASS.
- **T321-019:** Only screenshot/report survives; raw signal missing → RAW_DATA_PROVENANCE_INCOMPLETE.
- **T321-020:** Data saturation/dropped segments invalidate region → INSPECTION_DATA_QUALITY_FAILURE.

## C. Indication characterization and capability
- **T321-021:** Indication mapped to component coordinate frame → PASS.
- **T321-022:** Datum/registration cannot be resolved → INDICATION_COORDINATE_REGISTRATION_UNRESOLVED.
- **T321-023:** Reported indication remains distinct from confirmed flaw → INDICATION_REPORTED_UNCONFIRMED.
- **T321-024:** Physical flaw claim lacks authorized confirmation → PHYSICAL_FLAW_CONFIRMATION_OWNER_REQUIRED.
- **T321-025:** Capability envelope covers target flaw/material/geometry → DETECTION_CAPABILITY_SCOPE_MATCH.
- **T321-026:** Target flaw is outside validated capability domain → DETECTION_CAPABILITY_OUT_OF_SCOPE.
- **T321-027:** Nominal sensitivity is incorrectly reported as POD → SENSITIVITY_NOT_POD.
- **T321-028:** POD lacks representative population/confidence basis → POD_EVIDENCE_INSUFFICIENT.
- **T321-029:** False-call behavior is documented → PASS.
- **T321-030:** False-call basis is absent → FALSE_CALL_BASIS_INCOMPLETE.

## D. Reference transfer, sizing and uncertainty
- **T321-031:** Reference specimen applicability is justified → PASS.
- **T321-032:** Reference block differs in geometry/material without transfer argument → REFERENCE_SPECIMEN_TRANSFER_UNSUPPORTED.
- **T321-033:** Indication sizing method and dimensions are explicit → PASS.
- **T321-034:** Sizing method/extent scope is missing → INDICATION_SIZING_SCOPE_INCOMPLETE.
- **T321-035:** Sizing uncertainty and resolution are reported → PASS.
- **T321-036:** Reported digits are treated as exact size → INDICATION_SIZING_UNCERTAINTY_INCOMPLETE.
- **T321-037:** Raw data, interpretation and sizing transformations are traceable → PASS.
- **T321-038:** Filter/threshold changed without provenance → RAW_DATA_PROVENANCE_INCOMPLETE.
- **T321-039:** Spatial extent and depth are both separately bound → PASS.
- **T321-040:** Length is substituted for depth without method basis → INDICATION_SIZING_SCOPE_INCOMPLETE.

## E. Repeat-inspection identity and comparability
- **T321-041:** Prior/current indication registration is within justified tolerance → PASS.
- **T321-042:** Coordinate frames differ and no registration is available → INDICATION_COORDINATE_REGISTRATION_UNRESOLVED.
- **T321-043:** Indication morphology/location support same-feature match → INDICATION_IDENTITY_MATCHED.
- **T321-044:** Proximity alone suggests correspondence → INDICATION_IDENTITY_POSSIBLE_MATCH.
- **T321-045:** Two indications cannot be distinguished → INDICATION_IDENTITY_UNRESOLVED.
- **T321-046:** Method, coverage, access and sizing are comparable → PASS.
- **T321-047:** Procedure or coverage changes invalidate comparison → REPEAT_INSPECTION_NOT_COMPARABLE.
- **T321-048:** Apparent size delta is within combined uncertainty → APPARENT_GROWTH_WITHIN_COMBINED_UNCERTAINTY.
- **T321-049:** Progression is supported by comparable repeated evidence → DAMAGE_PROGRESSION_EVIDENCE_SUPPORTED.
- **T321-050:** No measured size change is used to claim crack arrest → DAMAGE_PROGRESSION_NOT_ESTABLISHED.

## F. Non-detection, exposure, repair and physical interpretation
- **T321-051:** No indication is bounded by declared capability and coverage → NONDETECTION_WITHIN_DECLARED_CAPABILITY_ONLY.
- **T321-052:** “No defect” is claimed despite inaccessible volume → UNEXAMINED_REGION_PRESENT.
- **T321-053:** Signal disappears after method/access change → SIGNAL_DISAPPEARANCE_NOT_PHYSICAL_REMOVAL.
- **T321-054:** Load spectrum and overload history are bound → PASS.
- **T321-055:** Only total cycle count is available despite sequence-sensitive claim → INTERVENING_EXPOSURE_HISTORY_INCOMPLETE.
- **T321-056:** Environment history is bound to inspection interval → PASS.
- **T321-057:** Corrosive/thermal exposure history is missing → INTERVENING_EXPOSURE_HISTORY_INCOMPLETE.
- **T321-058:** Repair and removed-material history remain linked → PASS.
- **T321-059:** Post-repair inspection lacks required coverage/capability → POST_REPAIR_INSPECTION_INCOMPLETE.
- **T321-060:** Fracture surface morphology is presented as proven root cause → FAIL.

## G. Model inputs, records and downstream claims
- **T321-061:** Crack-growth/toughness/stress inputs have owner provenance → PASS.
- **T321-062:** Damage model input has stale material or geometry revision → DAMAGE_MODEL_INPUT_PROVENANCE_INCOMPLETE.
- **T321-063:** AL-408 does not calculate remaining life → PASS.
- **T321-064:** Inspection dossier is used as fitness-for-service decision → FAIL_AUTHORITY_BOUNDARY.
- **T321-065:** Inspection event chronology and source epochs agree → PASS.
- **T321-066:** Duplicate event identity or impossible chronology → INSPECTION_EVIDENCE_CONTINUITY_NOT_SUPPORTED.
- **T321-067:** Raw-data references support downstream progression claim → PASS.
- **T321-068:** Claim depends on missing raw data/capability → DOWNSTREAM_CLAIM_UNSUPPORTED.
- **T321-069:** Historical inspection result is not overwritten → PASS.
- **T321-070:** Corrected report is misinterpreted as physical damage change → FAIL.

## H. Final assurance and authority
- **T321-071:** Exact target, capability, coverage, sizing and repeat evidence complete → INSPECTION_EVIDENCE_CONTINUITY_SUPPORTED_WITHIN_SCOPE.
- **T321-072:** Limited region or capability obligations remain → INSPECTION_EVIDENCE_CONTINUITY_CONDITIONAL.
- **T321-073:** Critical identity/raw-data/coverage discontinuity exists → INSPECTION_EVIDENCE_CONTINUITY_NOT_SUPPORTED.
- **T321-074:** Inspection target cannot be identified → NOT_ASSESSABLE.
- **T321-075:** Progression claim requires unsupported correspondence → ABSTAIN_REQUIRED.
- **T321-076:** Dossier preserves per-indication limitations and uncertainty → PASS.
- **T321-077:** AL-408 attempts to accept/reject a flaw → FAIL_AUTHORITY_BOUNDARY.
- **T321-078:** AL-408 clears a quality hold or authorizes operation → FAIL_AUTHORITY_BOUNDARY.

## I. Cross-domain edge cases
- **T321-079:** New detection follows improved sensitivity; no claim of newly formed flaw → PASS.
- **T321-080:** Same component inspected with different NDT technique; records remain non-comparable until owner review → REPEAT_INSPECTION_NOT_COMPARABLE.
- **T321-081:** Weld inspection differentiates weld metal, HAZ and parent metal coordinates → PASS.
- **T321-082:** Curved/thick geometry creates method-specific dead zone, explicitly retained → UNEXAMINED_REGION_PRESENT.
- **T321-083:** Variable-amplitude overload between inspections is retained as exposure, not reduced to cycle count → PASS.
- **T321-084:** Full dossier preserves target, indication identity, detection capability, coverage, sizing uncertainty, exposure and authority → INSPECTION_EVIDENCE_CONTINUITY_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T321-001–010: INV408-01–08.
- T321-011–020: INV408-07–12, 21.
- T321-021–030: INV408-12–18.
- T321-031–040: INV408-18–21.
- T321-041–050: INV408-22–29.
- T321-051–060: INV408-03, 09–10, 25–37.
- T321-061–070: INV408-30–42.
- T321-071–078: INV408-35–44.
- T321-079–084: INV408-03–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
