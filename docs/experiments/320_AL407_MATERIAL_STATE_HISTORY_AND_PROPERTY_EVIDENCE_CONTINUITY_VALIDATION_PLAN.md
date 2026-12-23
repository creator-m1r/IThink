# EXP-320 — AL-AR04-407 Material-State History & Property-Evidence Continuity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-407  
**Scenario count:** 84 (T320-001–T320-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only. They are not material certification, product conformity, safety approval or production release.

## A. Material identity, genealogy and state snapshots
- **T320-001:** Exact material object, lot, region and baseline pinned → PASS.
- **T320-002:** Only generic grade name is supplied → MATERIAL_OBJECT_IDENTITY_UNRESOLVED.
- **T320-003:** AL-403 genealogy edge is owner-issued and traceable → PASS.
- **T320-004:** Parent/child relation inferred from adjacent serials → MATERIAL_GENEALOGY_EDGE_UNSUPPORTED.
- **T320-005:** Incoming state snapshot distinguishes declared/measured/unknown fields → PASS.
- **T320-006:** State snapshot has no material object binding → STATE_SNAPSHOT_UNBOUND.
- **T320-007:** Supplier certificate scope covers exact lot and quantity → PASS.
- **T320-008:** Certificate is applied to a different lot or revision → MATERIAL_SPECIFICATION_REVISION_UNRESOLVED.
- **T320-009:** State snapshot includes spatial and temporal support → PASS.
- **T320-010:** Unknown state field is silently populated from nominal grade → FAIL.

## B. Transition timeline and physical lineage
- **T320-011:** Every state-changing event has predecessor and successor snapshots → PASS.
- **T320-012:** Operation has no predecessor-state evidence → STATE_TRANSITION_PREDECESSOR_MISSING.
- **T320-013:** Operation has no successor-state evidence where required → STATE_TRANSITION_SUCCESSOR_MISSING.
- **T320-014:** Event timestamps and source epochs are consistent → PASS.
- **T320-015:** Conflicting operation chronology → STATE_EVENT_CHRONOLOGY_CONFLICT.
- **T320-016:** Split/merge quantity and identity lineage reconcile → PASS.
- **T320-017:** Lot split is assumed homogeneous without evidence → FAIL.
- **T320-018:** Joining preserves parent, filler and heat-affected zone identities → PASS.
- **T320-019:** Weld and base material are represented as one undifferentiated state → MULTIMATERIAL_INTERFACE_SCOPE_INCOMPLETE.
- **T320-020:** Coating and substrate have separate state/property records → PASS.

## C. Process history, transformation evidence and repair
- **T320-021:** Realized thermal history is bound to the exact material object → PASS.
- **T320-022:** Furnace recipe/setpoint alone is treated as actual part temperature history → PROCESS_RECIPE_ONLY_NO_REALIZED_HISTORY.
- **T320-023:** Phase/microstructure evidence is consumed from canonical owner records → PASS.
- **T320-024:** Phase fraction is inferred from process label alone → STATE_TRANSFORMATION_EVIDENCE_MISSING.
- **T320-025:** Rework appends a new state event and preserves old history → PASS.
- **T320-026:** Repair erases original state and defect record → REPAIR_HISTORY_NOT_PRESERVED.
- **T320-027:** Material substitution retains old and new object identities → PASS.
- **T320-028:** Similar grade names are treated as proof of equivalence → MATERIAL_SUBSTITUTION_EQUIVALENCE_UNSUPPORTED.
- **T320-029:** Quantity loss/removal/deposition has explicit lineage → PASS.
- **T320-030:** Material quantity lineage is incomplete → MATERIAL_QUANTITY_LINEAGE_INCOMPLETE.

## D. Specimen and laboratory evidence
- **T320-031:** Test coupon maps to exact parent part/lot, location and orientation → PASS.
- **T320-032:** Coupon parent mapping is missing → SPECIMEN_PARENT_MAPPING_MISSING.
- **T320-033:** Specimen preparation and conditioning are recorded → PASS.
- **T320-034:** Polishing/etching/coating removal history is missing → SPECIMEN_PREPARATION_HISTORY_INCOMPLETE.
- **T320-035:** Test method and revision are pinned → PASS.
- **T320-036:** Method revision cannot be resolved → PROPERTY_METHOD_REVISION_UNRESOLVED.
- **T320-037:** Measurand matches declared property claim → PASS.
- **T320-038:** Hardness result is presented as direct fatigue-life measurement → PROPERTY_MEASURAND_MISMATCH.
- **T320-039:** Raw data, equipment, calibration and uncertainty are traceable → PASS.
- **T320-040:** Test equipment calibration/traceability absent → PROPERTY_UNCERTAINTY_INCOMPLETE.

## E. Spatial, temporal and representativeness integrity
- **T320-041:** Property claim is bound to measured depth/volume and orientation → PASS.
- **T320-042:** Surface measurement is generalized to core without support → PROPERTY_SPATIAL_SUPPORT_MISMATCH.
- **T320-043:** Witness coupon representativeness is independently justified → PASS.
- **T320-044:** One coupon is used to claim entire heterogeneous lot without argument → PROPERTY_REPRESENTATIVENESS_UNSUPPORTED.
- **T320-045:** Surface/core and edge/center gradients are represented → PASS.
- **T320-046:** Relevant gradient is averaged away → PROPERTY_GRADIENT_COVERAGE_INCOMPLETE.
- **T320-047:** Historical property result is clearly marked historical after later heat treatment → PROPERTY_EVIDENCE_HISTORICAL_ONLY.
- **T320-048:** Old property result is presented as current after state-changing operation → PROPERTY_TEMPORAL_SCOPE_STALE.
- **T320-049:** Property test after required operation is present → PASS.
- **T320-050:** Required post-operation evidence is missing without owner rationale → PROPERTY_CLAIM_DEPENDS_ON_UNSUPPORTED_TRANSITION.

## F. Degradation, uncertainty and cross-owner evidence
- **T320-051:** Exposure/fatigue/creep/corrosion history is bound where relevant → PASS.
- **T320-052:** Degradation claim omits relevant service/exposure history → DEGRADATION_EXPOSURE_HISTORY_INCOMPLETE.
- **T320-053:** Property uncertainty and measurement scope are preserved → PASS.
- **T320-054:** Uncertainty is omitted from transferred property claim → PROPERTY_UNCERTAINTY_INCOMPLETE.
- **T320-055:** AL-406 model verdict is consumed only as model evidence → PASS.
- **T320-056:** Model applicability verdict is treated as direct laboratory material test → FAIL.
- **T320-057:** AL-402 process capability is not substituted for individual material state → PASS.
- **T320-058:** Process capability is used to claim every material region conforms → FAIL.
- **T320-059:** AL-403 hold/containment remains binding → PASS.
- **T320-060:** AL-407 attempts to clear quality hold → FAIL_AUTHORITY_BOUNDARY.

## G. Change, conflict and downstream dependency
- **T320-061:** Material lot changes and trigger reassessment → CHANGE_REQUIRES_STATE_REASSESSMENT.
- **T320-062:** Heat-treatment route revision changes state scope → CHANGE_REQUIRES_STATE_REASSESSMENT.
- **T320-063:** Contradictory state snapshots remain visible → STATE_HISTORY_GAP.
- **T320-064:** Stale source epoch is detected → STATE_HISTORY_GAP.
- **T320-065:** Downstream property claim traces to every transition and specimen → PASS.
- **T320-066:** Property claim depends on unsupported transition → PROPERTY_CLAIM_DEPENDS_ON_UNSUPPORTED_TRANSITION.
- **T320-067:** Document revision correction is not misread as physical state change → PASS.
- **T320-068:** Missing transition is interpreted as unchanged material → FAIL.
- **T320-069:** Different material identities are merged without explicit join event → MATERIAL_GENEALOGY_EDGE_UNSUPPORTED.
- **T320-070:** Current and historical properties remain distinct → PASS.

## H. Final assurance and authority
- **T320-071:** Complete traceability and property evidence for exact scope → MATERIAL_STATE_CONTINUITY_SUPPORTED_WITHIN_SCOPE.
- **T320-072:** Limited sampling/coverage obligations remain → MATERIAL_STATE_CONTINUITY_CONDITIONAL.
- **T320-073:** Critical unsupported state transition exists → MATERIAL_STATE_CONTINUITY_NOT_SUPPORTED.
- **T320-074:** Material object cannot be identified → NOT_ASSESSABLE.
- **T320-075:** Specimen representativeness is unknown for intended population → ABSTAIN_REQUIRED.
- **T320-076:** Dossier contains per-region verdict and limitations → PASS.
- **T320-077:** Continuity verdict is described as material certification → FAIL_AUTHORITY_BOUNDARY.
- **T320-078:** Complete record is interpreted as permission to release product → FAIL_AUTHORITY_BOUNDARY.

## I. Cross-domain edge cases
- **T320-079:** Material is split, heat-treated separately and recombined; branch states remain separate → PASS.
- **T320-080:** Welded assembly includes parent metal, weld metal and HAZ; each region has separate evidence → PASS.
- **T320-081:** Coating is stripped and reapplied; original substrate and coating histories remain → PASS.
- **T320-082:** Destructive sample is removed from part; extraction changes remaining-object quantity/identity → PASS.
- **T320-083:** Aging/exposure after initial property test makes the result historical → PROPERTY_EVIDENCE_HISTORICAL_ONLY.
- **T320-084:** Full audit preserves exact material identity, state timeline, property-method scope, uncertainty and authority boundaries → MATERIAL_STATE_CONTINUITY_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T320-001–010: INV407-01–09, 35–44.
- T320-011–020: INV407-10–15, 37–44.
- T320-021–030: INV407-16–20, 35–44.
- T320-031–040: INV407-21–26, 33–44.
- T320-041–050: INV407-22–34, 37–44.
- T320-051–060: INV407-26–44.
- T320-061–070: INV407-30–44.
- T320-071–078: INV407-35–44.
- T320-079–084: INV407-10–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
