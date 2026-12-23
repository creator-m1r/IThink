# EXP-318 — AL-AR04-405 Manufacturing Process Plan, Resource Feasibility & Execution Readiness Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-405  
**Scenario count:** 84 (T318-001–T318-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

PASS/FAIL are audit-contract outcomes only. They are not production release, execution authorization, machine-start permission, safety clearance or product acceptance.

## A. Scope, baseline and plan identity
- **T318-001:** Order, product, quantity, serial/lot, site, plan and window are pinned → READINESS_SCOPE_PINNED.
- **T318-002:** Order or product scope is ambiguous → ORDER_OR_PRODUCT_SCOPE_AMBIGUOUS.
- **T318-003:** Exact AL-404 baseline/effectivity receipt is consumed → PASS.
- **T318-004:** Configuration binding from AL-404 is absent → AL404_CONFIGURATION_BINDING_MISSING.
- **T318-005:** Process plan is not found → PROCESS_PLAN_NOT_FOUND.
- **T318-006:** Plan revision is superseded for requested order → PROCESS_PLAN_REVISION_STALE.
- **T318-007:** Plan is not released for intended production use → PROCESS_PLAN_NOT_RELEASED.
- **T318-008:** Plan approval receipt is missing → PROCESS_PLAN_APPROVAL_MISSING.
- **T318-009:** Process plan is mistaken for execution packet → FAIL.
- **T318-010:** Plan identity, revision and execution packet are distinct → PASS.

## B. Operation graph and workpiece-state continuity
- **T318-011:** Operation IDs are unique and graph is complete → PASS.
- **T318-012:** Required operation has missing predecessor → OPERATION_GRAPH_INVALID.
- **T318-013:** Mandatory precedence is violated by route order → OPERATION_PRECEDENCE_CONFLICT.
- **T318-014:** Cyclic graph is silently linearized → FAIL.
- **T318-015:** Alternative route is explicitly selected and approved → PASS.
- **T318-016:** Intermediate workpiece input state is not produced by prior operation → WORKPIECE_STATE_DISCONTINUITY.
- **T318-017:** Operation is not bound to exact product feature/characteristic → OPERATION_REQUIREMENT_BINDING_MISMATCH.
- **T318-018:** Optional and mandatory operations are conflated → FAIL.
- **T318-019:** Datum/orientation/stock state is continuous across operations → PASS.
- **T318-020:** Unbounded unknown operation semantics are defaulted → ABSTAIN_REQUIRED.

## C. Machine and resource instance feasibility
- **T318-021:** Resource requirement is matched to unique actual machine instance → PASS.
- **T318-022:** Only machine class is known, no actual instance → RESOURCE_CLASS_ONLY_NO_INSTANCE.
- **T318-023:** Resource instance cannot be resolved → RESOURCE_INSTANCE_UNRESOLVED.
- **T318-024:** Required travel/load/power/torque/speed exceeds machine envelope → MACHINE_ENVELOPE_INCOMPATIBLE.
- **T318-025:** Machine is under maintenance or has active blocking alarm → MACHINE_STATE_NOT_READY.
- **T318-026:** Resource is unavailable during required window → RESOURCE_NOT_AVAILABLE_IN_WINDOW.
- **T318-027:** Calendar says available but conflicting reservation exists → RESOURCE_RESERVATION_CONFLICT.
- **T318-028:** Catalog specification is used as proof of current readiness → FAIL.
- **T318-029:** Installed option/controller/interface matches operation contract → PASS.
- **T318-030:** Unit conversion or envelope dimension is ambiguous → ABSTAIN_REQUIRED.

## D. Material, blank, tooling, fixture and setup
- **T318-031:** Actual material lot and certificate match specification → PASS.
- **T318-032:** Material identity/certificate missing → MATERIAL_IDENTITY_OR_CERTIFICATE_MISSING.
- **T318-033:** Material condition/heat treatment differs from requirement → MATERIAL_CONDITION_MISMATCH.
- **T318-034:** Actual blank geometry/allowance is incompatible → BLANK_GEOMETRY_OR_ALLOWANCE_INCOMPATIBLE.
- **T318-035:** Tool assembly interface/projection is incompatible → TOOL_ASSEMBLY_INCOMPATIBLE.
- **T318-036:** Tool wear/life/condition is not verified → TOOL_CONDITION_NOT_VERIFIED.
- **T318-037:** Fixture/workholding is incompatible with workpiece or machine → FIXTURE_OR_WORKHOLDING_INCOMPATIBLE.
- **T318-038:** Approved setup sheet exists but realized setup is unverified → SETUP_REALIZATION_UNVERIFIED.
- **T318-039:** Tool/fixture IDs are pinned to exact operation and plan → PASS.
- **T318-040:** Material is available but under quality hold → QUALITY_HOLD_BLOCKS_READINESS.

## E. Program, parameters and simulation
- **T318-041:** NC program, postprocessor, controller and machine binding match → PASS.
- **T318-042:** Program/postprocessor/machine configuration mismatch → PROGRAM_POSTPROCESSOR_MACHINE_BINDING_MISMATCH.
- **T318-043:** Simulation uses different fixture/tool/workpiece model → SIMULATION_CONFIGURATION_MISMATCH.
- **T318-044:** Simulation is treated as proof of actual machine safety → FAIL.
- **T318-045:** Parameter lies outside authoritative process envelope → PROCESS_PARAMETER_ENVELOPE_VIOLATION.
- **T318-046:** Parameter source/applicability is missing → PROCESS_PARAMETER_PROVENANCE_MISSING.
- **T318-047:** AL-405 invents or optimizes a cutting parameter → FAIL_AUTHORITY_BOUNDARY.
- **T318-048:** Program is generated but actual loaded version is unknown → ABSTAIN_REQUIRED.
- **T318-049:** Program tool table/work offsets are bound to exact setup → PASS.
- **T318-050:** Model boundary conditions and simulation limitations are explicit → PASS.

## F. People, facility, inspection and quality
- **T318-051:** Operator qualification covers operation, machine and shift → PASS.
- **T318-052:** Qualification scope does not match process/machine → PERSONNEL_QUALIFICATION_SCOPE_MISMATCH.
- **T318-053:** Person is qualified but required execution authority absent → EXECUTION_AUTHORITY_MISSING.
- **T318-054:** Required utilities/environment are outside limits → FACILITY_UTILITY_OR_ENVIRONMENT_NOT_READY.
- **T318-055:** Required gauge/CMM/inspection resource unavailable or unsuitable → INSPECTION_RESOURCE_NOT_READY.
- **T318-056:** Inspection plan exists but calibration/uncertainty evidence missing → ABSTAIN_REQUIRED.
- **T318-057:** AL-402 process capability evidence applies to exact scope → PASS.
- **T318-058:** AL-402 evidence is for a different process/material/machine population → PROCESS_CAPABILITY_EVIDENCE_NOT_APPLICABLE.
- **T318-059:** AL-403 containment hold covers this order/lot → QUALITY_HOLD_BLOCKS_READINESS.
- **T318-060:** Safety owner condition/interlock status is unresolved → SAFETY_OWNER_CONDITION_UNVERIFIED.

## G. Schedule, logistics, concurrency and freshness
- **T318-061:** Shared machine/tool/personnel capacity conflicts with concurrent work → SHARED_RESOURCE_CONFLICT.
- **T318-062:** AL-242 optimization output is consumed as a proposal, not authority → PASS.
- **T318-063:** AL-405 attempts to reserve or dispatch a resource → FAIL_AUTHORITY_BOUNDARY.
- **T318-064:** Material cannot arrive at point of use within operation window → MATERIAL_LOGISTICS_PREREQUISITE_MISSING.
- **T318-065:** Cleaning/purge/changeover prerequisite missing → CHANGEOVER_OR_CLEANING_PREREQUISITE_MISSING.
- **T318-066:** Resource snapshot is older than allowed freshness bound → SOURCE_SNAPSHOT_STALE.
- **T318-067:** Machine and scheduler snapshots refer to inconsistent epochs → CROSS_SOURCE_SNAPSHOT_INCONSISTENT.
- **T318-068:** Setup/cycle/queue/transfer/changeover times are collapsed into one number → FAIL.
- **T318-069:** Hard constraint is violated but soft score remains high → HARD_CONSTRAINT_VIOLATED.
- **T318-070:** A soft objective is optimized only after all hard constraints are satisfied → PASS.

## H. Final readiness and abstention
- **T318-071:** All operation prerequisites are satisfied within declared scope → EXECUTION_READINESS_SUPPORTED_WITHIN_SCOPE.
- **T318-072:** One or more nonblocking conditional requirements remain → READINESS_CONDITIONALLY_SUPPORTED.
- **T318-073:** Evidence coverage is incomplete → EXECUTION_READINESS_INCOMPLETE.
- **T318-074:** Unknown resource state is treated as satisfied → FAIL.
- **T318-075:** Readiness verdict is treated as production authorization → FAIL_AUTHORITY_BOUNDARY.
- **T318-076:** Dossier lists each blocker with operation, evidence, owner and expiry → PASS.
- **T318-077:** Material change after assessment is not reassessed → FAIL.
- **T318-078:** Critical machine/material/safety/authority evidence is unavailable → NOT_ASSESSABLE.

## I. Cross-domain edge cases
- **T318-079:** Machine is nominally capable but current installed option is absent → MACHINE_ENVELOPE_INCOMPATIBLE.
- **T318-080:** Tool assembly is valid but tool-life limit expires before operation → TOOL_CONDITION_NOT_VERIFIED.
- **T318-081:** Machine and route are compatible but actual blank orientation prevents access → BLANK_GEOMETRY_OR_ALLOWANCE_INCOMPATIBLE.
- **T318-082:** Operator qualification is valid but expires before scheduled execution window → PERSONNEL_QUALIFICATION_SCOPE_MISMATCH.
- **T318-083:** Simulation is valid but source machine snapshot changed after simulation → SOURCE_SNAPSHOT_STALE.
- **T318-084:** Complete read-only dossier preserves operation-level constraints, unknowns, evidence, expiry and authority boundaries → EXECUTION_READINESS_SUPPORTED_WITHIN_SCOPE.

## Coverage mapping

- T318-001–010: INV405-01–05, 39–44.
- T318-011–020: INV405-05–08, 36–44.
- T318-021–030: INV405-09–15, 36–44.
- T318-031–040: INV405-16–20, 30, 36–44.
- T318-041–050: INV405-21–24, 31, 36–44.
- T318-051–060: INV405-25–31, 36–44.
- T318-061–070: INV405-32–40, 43–44.
- T318-071–078: INV405-36–44.
- T318-079–084: INV405-09–43.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
