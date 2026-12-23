# EXP-316 — AL-AR04-403 Manufacturing Nonconformance Genealogy, Containment & Corrective-Action Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-403  
**Scenario count:** 84 (T316-001–T316-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes, not physical product status, regulatory compliance verdicts or authorization to quarantine/release/close.

## A. Case and requirement identity
- **T316-001:** Case ID/version and source epoch are pinned → NONCONFORMANCE_CASE_PINNED.
- **T316-002:** Case version is stale relative to current evidence → CASE_VERSION_STALE.
- **T316-003:** Exact requirement and characteristic revision are bound → PASS.
- **T316-004:** Requirement binding is missing → REQUIREMENT_BINDING_INCOMPLETE.
- **T316-005:** Detection station is incorrectly declared the defect origin → DETECTION_OCCURRENCE_CONFLATED.
- **T316-006:** Detection point and occurrence hypothesis remain distinct → PASS.
- **T316-007:** A product object has ambiguous serial/lot identity → OBJECT_IDENTITY_UNRESOLVED.
- **T316-008:** A later case update overwrites historical status rather than appending history → FAIL.
- **T316-009:** A nonconformance is detected after delivery and downstream exposure is retained → PASS.
- **T316-010:** Case is closed solely because a task status says complete → FAIL.

## B. Genealogy and object identity
- **T316-011:** Every genealogy edge has source event and provenance → PASS.
- **T316-012:** Parent/child edge has no source event → GENEALOGY_EDGE_PROVENANCE_MISSING.
- **T316-013:** A lot is split and child lots preserve parent lineage → PASS.
- **T316-014:** Merged lots erase one parent identity → GENEALOGY_CONFLICT.
- **T316-015:** Reworked assembly preserves original and replacement component history → PASS.
- **T316-016:** Supplier batch and internal lot are treated as identical without mapping → IDENTIFIER_MAPPING_AMBIGUOUS.
- **T316-017:** Duplicate serial identifier appears across objects → OBJECT_IDENTITY_UNRESOLVED.
- **T316-018:** Current-state location is used to infer missing historical route → FAIL.
- **T316-019:** Genealogy is complete but contains contradictory event chronology → GENEALOGY_CONFLICT.
- **T316-020:** A genealogy branch is missing and explicitly marked unknown → GENEALOGY_COVERAGE_PARTIAL.

## C. Affected and potentially affected populations
- **T316-021:** Confirmed affected items are linked to direct evidence → AFFECTED_POPULATION_SUPPORTED.
- **T316-022:** Potentially affected items are separated from confirmed defective items → PASS.
- **T316-023:** Unknown genealogy objects are silently excluded from containment scope → FAIL.
- **T316-024:** Last-known-good/first-known-bad boundary has evidence and declared assumptions → PASS.
- **T316-025:** Exposure boundary is inferred from nearest serial number only → EXPOSURE_BOUNDARY_UNSUPPORTED.
- **T316-026:** Process route, material and time window jointly support a potential exposure set → PASS.
- **T316-027:** Lot-level containment is used where individual serial traceability is required but absent → FAIL.
- **T316-028:** Supplier/subcontractor/customer locations are considered where applicable → PASS.
- **T316-029:** A potentially affected population is described as confirmed defective → FAIL.
- **T316-030:** Affected population membership has reproducible source lineage → PASS.

## D. Containment authorization and execution
- **T316-031:** Containment proposal is not mistaken for authorization → PASS.
- **T316-032:** Authorization lacks exact target population or expiry → CONTAINMENT_AUTHORIZATION_MISSING.
- **T316-033:** Authorized containment execution is evidenced by owner-issued events → PASS.
- **T316-034:** A digital block flag is treated as proof of physical segregation → PHYSICAL_DIGITAL_CONTAINMENT_DIVERGENCE.
- **T316-035:** Physical segregation is evidenced but ERP dispatch path remains open → PHYSICAL_DIGITAL_CONTAINMENT_DIVERGENCE.
- **T316-036:** WIP, finished goods, transit and customer stock are covered or marked unresolved → PASS.
- **T316-037:** A containment override has no authority record → CONTAINMENT_OVERRIDE_UNRESOLVED.
- **T316-038:** Containment is lifted by AL-403 recommendation alone → FAIL_AUTHORITY_BOUNDARY.
- **T316-039:** Location/custody record is incomplete → LOCATION_COVERAGE_INCOMPLETE.
- **T316-040:** Containment review trigger and expiry are explicit → PASS.

## E. Disposition, correction and conformity
- **T316-041:** Correction, rework, repair, scrap, return and concession are distinct → PASS.
- **T316-042:** Disposition authority is missing → DISPOSITION_AUTHORITY_MISSING.
- **T316-043:** Customer notification is treated as concession → CONCESSION_SCOPE_MISMATCH.
- **T316-044:** Concession applies to wrong serial/lot or expired scope → CONCESSION_SCOPE_MISMATCH.
- **T316-045:** Rework execution preserves route, operator, tool and resulting configuration → PASS.
- **T316-046:** Replaced component identity is not linked to original assembly → FAIL.
- **T316-047:** Correction is marked complete but post-correction conformity is absent → POST_CORRECTION_CONFORMITY_MISSING.
- **T316-048:** Applicable AL-400/401 evidence verifies corrected output → PASS.
- **T316-049:** Repair and use-as-is are conflated → FAIL.
- **T316-050:** Correction execution and verification are separate records → PASS.

## F. Cause and corrective-action linkage
- **T316-051:** Causal claim is consumed from AL-145 with exact version/status → PASS.
- **T316-052:** AL-403 upgrades a possible cause to confirmed → CAUSE_STATUS_OVERSTATED.
- **T316-053:** Cause evidence is missing but action is labeled definitive corrective action → CAUSE_OWNER_EVIDENCE_MISSING.
- **T316-054:** Temporary containment is explicitly labeled provisional → PASS.
- **T316-055:** Corrective action has explicit link to cause claim → PASS.
- **T316-056:** Action task exists but no cause/action relation → CORRECTIVE_ACTION_CAUSE_LINK_MISSING.
- **T316-057:** Planned action is mistaken for implemented action → ACTION_IMPLEMENTATION_UNVERIFIED.
- **T316-058:** Actual deployed configuration matches approved version → PASS.
- **T316-059:** Implemented configuration differs from approved change → APPROVED_IMPLEMENTED_CONFIGURATION_MISMATCH.
- **T316-060:** Rollback/change-control and unintended effects are recorded → PASS.

## G. Effectiveness and recurrence
- **T316-061:** Recurrence definition, baseline and follow-up window are pinned → PASS.
- **T316-062:** Effectiveness review has no recurrence definition → EFFECTIVENESS_REVIEW_CONTRACT_MISSING.
- **T316-063:** No recurrence is observed but no production exposure occurred → FOLLOWUP_EXPOSURE_INADEQUATE.
- **T316-064:** Detection sensitivity is reduced after action and not disclosed → DETECTION_SENSITIVITY_CHANGED.
- **T316-065:** Follow-up covers adequate declared exposure and detection opportunity → PASS.
- **T316-066:** Similar defect recurs after action → RECURRENCE_DETECTED.
- **T316-067:** No recurrence is observed within declared and adequate scope → RECURRENCE_NOT_OBSERVED_WITHIN_SCOPE.
- **T316-068:** Follow-up data are missing for part of the window → RECURRENCE_STATUS_INCONCLUSIVE.
- **T316-069:** Other machines/sites/suppliers are not assessed despite shared exposure → HORIZONTAL_SCOPE_INCOMPLETE.
- **T316-070:** Corrective action introduces a new quality defect → UNINTENDED_EFFECT_UNRESOLVED.

## H. Customer exposure, dossier and authority
- **T316-071:** Delivered product exposure is explicitly represented → PASS.
- **T316-072:** Customer concession is assumed from notification receipt → FAIL.
- **T316-073:** Customer/downstream obligation is unresolved → DOWNSTREAM_OBLIGATION_UNRESOLVED.
- **T316-074:** Case closure and CAPA closure are treated as same decision → FAIL.
- **T316-075:** Product release is inferred from a complete audit dossier → FAIL_AUTHORITY_BOUNDARY.
- **T316-076:** All owner receipts and unknowns appear in dossier → NONCONFORMANCE_DOSSIER_COMPLETE_WITHIN_SCOPE.
- **T316-077:** Case closure authority is absent → CASE_CLOSURE_AUTHORITY_MISSING.
- **T316-078:** CAPA closure is claimed without effectiveness evidence → CAPA_CLOSURE_NOT_ESTABLISHED.

## I. Abstention and boundary behavior
- **T316-079:** Object identity cannot be resolved → NOT_ASSESSABLE.
- **T316-080:** Genealogy gap prevents defensible containment boundary → ABSTAIN_REQUIRED.
- **T316-081:** Physical and digital containment disagree → ABSTAIN_REQUIRED.
- **T316-082:** Correction lacks post-correction conformity evidence → ABSTAIN_REQUIRED.
- **T316-083:** Effectiveness follow-up is too short or lacks exposure opportunity → RECURRENCE_STATUS_INCONCLUSIVE.
- **T316-084:** Complete read-only lifecycle dossier preserves scope, unknowns, actions, follow-up and authority → NONCONFORMANCE_DOSSIER_COMPLETE_WITHIN_SCOPE.

## Coverage mapping

- T316-001–010: INV403-01–03, 40–44.
- T316-011–020: INV403-03–08, 24, 41–43.
- T316-021–030: INV403-09–12, 41–43.
- T316-031–040: INV403-12–18, 40–44.
- T316-041–050: INV403-19–24, 39, 42–44.
- T316-051–060: INV403-25–30, 37, 40–44.
- T316-061–070: INV403-30–37, 42–44.
- T316-071–078: INV403-21, 38–44.
- T316-079–084: INV403-03–18, 22–24, 30–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
