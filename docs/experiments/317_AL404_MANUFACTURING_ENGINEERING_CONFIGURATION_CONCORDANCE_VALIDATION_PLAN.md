# EXP-317 — AL-AR04-404 Manufacturing Engineering Configuration Baseline & Release Concordance Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-404  
**Scenario count:** 84 (T317-001–T317-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes, not engineering approval, production release, product acceptance or regulatory compliance verdicts.

## A. Product scope, baseline and item identity
- **T317-001:** Product, serial/lot, site, lifecycle stage and audit time are pinned → PRODUCT_CONFIGURATION_SCOPE_PINNED.
- **T317-002:** Product identity is ambiguous across namespaces → CONFIGURATION_ITEM_IDENTITY_AMBIGUOUS.
- **T317-003:** Exact approved baseline and revision are resolved → PASS.
- **T317-004:** No baseline can be resolved → BASELINE_NOT_FOUND.
- **T317-005:** Baseline exists but approval receipt is absent → BASELINE_APPROVAL_MISSING.
- **T317-006:** Latest timestamp is mistaken for released baseline → FAIL.
- **T317-007:** Baseline manifest omits an expected controlled item → BASELINE_MANIFEST_INCOMPLETE.
- **T317-008:** A historical unit is evaluated against today's baseline despite earlier effectivity → HISTORICAL_BASELINE_MISMATCH.
- **T317-009:** Item and describing drawing are represented as the same entity → FAIL.
- **T317-010:** Baseline, item and artifact identities are separately pinned → PASS.

## B. Artifact revision and release
- **T317-011:** Artifact binds exact item, baseline, revision and fingerprint → PASS.
- **T317-012:** Same filename/revision label has different content hash → ARTIFACT_FINGERPRINT_CONFLICT.
- **T317-013:** Artifact is draft but used as released manufacturing definition → ARTIFACT_NOT_RELEASED_FOR_USE.
- **T317-014:** Superseded/withdrawn artifact remains active in downstream instruction → ARTIFACT_SUPERSEDED_OR_WITHDRAWN.
- **T317-015:** Artifact binding is missing → ARTIFACT_BINDING_MISSING.
- **T317-016:** Revision is stale for requested serial/time scope → ARTIFACT_REVISION_STALE.
- **T317-017:** Model and drawing have different revision identifiers but an explicit approved mapping → PASS.
- **T317-018:** A file is considered approved solely because it exists in a shared folder → FAIL.
- **T317-019:** Historical artifact fingerprint and source snapshot are retained → PASS.
- **T317-020:** A current artifact is used to rewrite a historical product state → FAIL.

## C. Effectivity and applicability
- **T317-021:** Revision applies to exact serial range and time window → EFFECTIVITY_SUPPORTED.
- **T317-022:** Serial range has an uncovered interval → EFFECTIVITY_GAP.
- **T317-023:** Two incompatible revisions overlap in effectivity → EFFECTIVITY_OVERLAP_CONFLICT.
- **T317-024:** Boundary inclusivity/time zone is ambiguous → EFFECTIVITY_BOUNDARY_AMBIGUOUS.
- **T317-025:** Release date is treated as implementation date → FAIL.
- **T317-026:** Lot effectivity is used to infer serial effectivity without mapping → FAIL.
- **T317-027:** New-production change is applied to installed product without retrofit contract → FAIL.
- **T317-028:** Customer/market/jurisdiction restriction is missing → ABSTAIN_REQUIRED.
- **T317-029:** Hardware/software compatibility condition is pinned → PASS.
- **T317-030:** Missing effectivity is filled from neighboring revision → FAIL.

## D. BOM, substitute and interchangeability
- **T317-031:** Engineering, manufacturing and service BOM are treated as distinct mapped views → PASS.
- **T317-032:** BOM view mapping is missing → BOM_VIEW_MAPPING_INCOMPLETE.
- **T317-033:** Quantity or unit mismatch appears across BOM and kit → BOM_QUANTITY_OR_UNIT_MISMATCH.
- **T317-034:** Identical part number is used as sole proof of interchangeability → INTERCHANGEABILITY_NOT_ESTABLISHED.
- **T317-035:** Approved alternate is scoped to exact product, effectivity and conditions → PASS.
- **T317-036:** Substitute lacks approval → SUBSTITUTION_AUTHORIZATION_MISSING.
- **T317-037:** Deviation expired before production event → DEVIATION_SCOPE_OR_EXPIRY_MISMATCH.
- **T317-038:** Deviation is incorrectly treated as permanent baseline revision → FAIL.
- **T317-039:** Split/kit/phantom item semantics are explicitly mapped → PASS.
- **T317-040:** Supplier item and internal item have ambiguous mapping → ABSTAIN_REQUIRED.

## E. CAD, drawing, specification and production data
- **T317-041:** CAD model, drawing and PMI revisions are reconciled → PASS.
- **T317-042:** CAD/drawing/PMI revision conflict exists → CAD_DRAWING_PMI_REVISION_MISMATCH.
- **T317-043:** Neutral export loses units or coordinate frame → DERIVATIVE_METADATA_LOSS.
- **T317-044:** Geometric similarity is used as proof of functional equivalence → FAIL.
- **T317-045:** Requirement references wrong specification revision → REQUIREMENT_SPECIFICATION_BINDING_MISMATCH.
- **T317-046:** Routing and work instruction have incompatible revisions → ROUTING_INSTRUCTION_REVISION_MISMATCH.
- **T317-047:** NC program is not compatible with loaded machine/hardware/tooling configuration → MACHINE_PROGRAM_CONFIGURATION_MISMATCH.
- **T317-048:** Tooling or fixture revision is incompatible with operation → TOOLING_CONFIGURATION_MISMATCH.
- **T317-049:** Inspection execution used a different plan revision without authorized mapping → INSPECTION_PLAN_EXECUTION_REVISION_MISMATCH.
- **T317-050:** Released plan is incorrectly treated as proof of execution → FAIL.

## F. Lifecycle configuration states
- **T317-051:** As-procured and as-kitted events establish component revisions → PASS.
- **T317-052:** Planned BOM is mistaken for actual installed components → FAIL.
- **T317-053:** As-built manifest is supported by actual consumption/installation events → AS_BUILT_CONFIGURATION_SUPPORTED.
- **T317-054:** Actual build history is incomplete → AS_BUILT_CONFIGURATION_INCOMPLETE.
- **T317-055:** As-inspected evidence is linked to exact as-built object → PASS.
- **T317-056:** Inspection record is linked only to part number, not serial/lot/configuration → FAIL.
- **T317-057:** As-delivered and as-installed configurations differ through authorized installation event → PASS.
- **T317-058:** As-maintained state includes approved retrofit and replacement history → PASS.
- **T317-059:** Lifecycle state diverges without an authorized transformation → LIFECYCLE_CONFIGURATION_DIVERGENCE.
- **T317-060:** An authorized lifecycle transition is preserved with exact event/time → AUTHORIZED_CONFIGURATION_TRANSITION.

## G. Change, dependency, transaction and exposure ownership
- **T317-061:** AL-330 change receipt pins approval, baseline and implementation verification → PASS.
- **T317-062:** AL-330 receipt is missing for a claimed approved change → CHANGE_OWNER_RECEIPT_MISSING.
- **T317-063:** AL-404 attempts to approve/commit an engineering change → FAIL_AUTHORITY_BOUNDARY.
- **T317-064:** AL-355 dependency impact receipt is incomplete → DEPENDENCY_IMPACT_RECEIPT_INCOMPLETE.
- **T317-065:** Generic dependency closure is recomputed by AL-404 instead of consumed → FAIL.
- **T317-066:** AL-066 transaction receipts reveal inconsistent cross-store snapshots → CROSS_STORE_SNAPSHOT_INCONSISTENT.
- **T317-067:** AL-404 attempts to coordinate a multi-store write/rollback → FAIL_AUTHORITY_BOUNDARY.
- **T317-068:** Superseded information already used downstream is linked to AL-367 exposure receipt → PASS.
- **T317-069:** Nonconformance configuration history links to AL-403 case without duplicating CAPA → PASS.
- **T317-070:** Owner review/approval competence cannot be verified → APPROVAL_AUTHORITY_UNVERIFIED.

## H. Concordance, abstention and final dossier
- **T317-071:** Every relevant lifecycle manifest is covered or explicitly marked unknown → PASS.
- **T317-072:** Partial source visibility is presented as complete concordance → FAIL.
- **T317-073:** Exact mismatch path includes item, artifact, revision, effectivity and consumer → PASS.
- **T317-074:** Stale downstream artifact remains unreferenced by any active baseline → PASS.
- **T317-075:** Configuration concordance is incorrectly equated with product acceptance → FAIL.
- **T317-076:** Dossier is complete within explicitly bounded scope → CONFIGURATION_CONCORDANCE_SUPPORTED_WITHIN_SCOPE.
- **T317-077:** Source snapshots are inconsistent and cannot be reconciled → NOT_ASSESSABLE.
- **T317-078:** Critical artifact/effectivity/authority ambiguity requires abstention → ABSTAIN_REQUIRED.

## I. Cross-domain edge cases
- **T317-079:** Firmware revision is compatible only with a specified hardware revision and parameter set → PASS.
- **T317-080:** Tooling calibration is stale for the production event → TOOLING_CONFIGURATION_MISMATCH.
- **T317-081:** Repair/rework changes actual configuration and preserves before/after identity → PASS.
- **T317-082:** A concession is applied outside its serial/lot/customer scope → DEVIATION_SCOPE_OR_EXPIRY_MISMATCH.
- **T317-083:** A released engineering baseline is internally consistent but actual build evidence is absent → AS_BUILT_CONFIGURATION_INCOMPLETE.
- **T317-084:** Complete read-only dossier preserves baseline, effectivity, lifecycle states, mismatches, unknowns and owner boundaries → CONFIGURATION_CONCORDANCE_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T317-001–010: INV404-01–10, 39–44.
- T317-011–020: INV404-04–10, 40–42.
- T317-021–030: INV404-10–14, 32–34, 39–44.
- T317-031–040: INV404-15–19, 30, 39–44.
- T317-041–050: INV404-20–27, 33, 39–44.
- T317-051–060: INV404-28–33, 39–44.
- T317-061–070: INV404-35–38, 43–44.
- T317-071–078: INV404-39–44.
- T317-079–084: INV404-20–29, 32–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
