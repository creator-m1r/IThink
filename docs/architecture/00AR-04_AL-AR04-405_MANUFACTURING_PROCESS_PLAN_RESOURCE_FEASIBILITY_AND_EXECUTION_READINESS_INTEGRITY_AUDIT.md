# AL-AR04-405 — Manufacturing Process Plan, Resource Feasibility & Execution Readiness Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-404 · **Type:** read-only cross-owner manufacturing process-plan and readiness assurance audit  
**Research dossier:** 104 · **Validation plan:** EXP-318 (84 scenarios)  
**Maturity:** L1 specification. No process-planning engine, route optimizer, CAM/NC postprocessor, machine controller, capacity reservation service, scheduling engine, MES/ERP connector, safety controller or production-release authority is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-405 audits whether a **specific, versioned manufacturing process plan** is technically, physically, operationally and evidentially feasible for a precisely identified product configuration, production order, site, route, operation sequence, resource set and intended execution window.

The central question is:

> Given the exact product baseline and effectivity, material/blank, required transformations and characteristics, proposed route and operation sequence, machine/tool/fixture/gauge/personnel/facility resources, programs and process parameters, environmental conditions, production window and required verification evidence — is there sufficient current, compatible, scoped and authoritative evidence to conclude that this plan is executable within its declared constraints?

AL-405 audits a plan and its readiness evidence. It does **not** create or optimize the manufacturing plan, choose process parameters, generate toolpaths, reserve machines, dispatch tasks, actuate equipment, approve safety conditions, authorize production or guarantee the outcome of physical execution.

A readiness verdict is always bounded by:
- exact product/configuration baseline and serial/lot/order scope;
- process-plan and route revision;
- operation and resource identities/revisions;
- time window and resource availability snapshot;
- material and workpiece state;
- machine/tool/fixture/gauge and personnel qualification evidence;
- declared process limits and environmental conditions;
- source-system visibility and uncertainty;
- named authorities and the lifecycle stage being assessed.

## 2. Canonical ownership and non-duplication

| Existing owner | Canonical responsibility | AL-405 contract |
|---|---|---|
| AL-027 | Goal-to-plan transformation, task decomposition, dependencies, resource demand and alternative planning | Consumes plan and resource-demand contract; does not create generic planner |
| AL-028 | Plan execution orchestration, dispatch, runtime resource leases, execution events and recovery | Consumes runtime/readiness receipts; does not dispatch, reserve or control |
| AL-242 | Civilian operations research, resource allocation, mathematical optimization and capacity/flow models | Consumes declared model/solver receipts; does not optimize or solve scheduling/resource allocation |
| AL-272-61 | Causal planning, action selection, constraints, consequences and authorization boundaries | Consumes plan rationale and consequence evidence; does not duplicate causal planner |
| AL-330 | Governed engineering change and baseline lifecycle | Consumes approved configuration/change receipts |
| AL-355 / AL-065 / AL-272-76 | Generic dependency graph integrity, impact propagation and revalidation routing | Consumes dependency closure and revalidation receipts |
| AL-402 | Statistical process stability, capability and performance claim integrity | Consumes applicable process/machine capability evidence; does not recalculate SPC, Cp/Cpk/Pp/Ppk or control limits |
| AL-403 | Nonconformance genealogy, containment, disposition and corrective-action effectiveness | Consumes active holds, restrictions and corrective-action status; does not close quality cases |
| AL-404 | Product engineering configuration baseline and lifecycle artifact concordance | Consumes exact approved product baseline, BOM, routing/document/program revisions and effectivity |
| AL-114 / AL-186 | Measurement systems, calibration, uncertainty and propagation | Consumes gauge/calibration/uncertainty evidence; does not calibrate or calculate uncertainty |
| AL-386 | Evidence-to-decision governance and risk/authority acceptance | Consumes authority receipts; cannot authorize production |
| AL-340 / AL-343 / AL-130 | Evidence lineage, representation continuity, provenance and replay | Consumes provenance and snapshot evidence |
| AL-107 | Uncertainty, ignorance and risk semantics | Uses typed uncertainty; missing evidence is not treated as zero risk |
| Machine OEM / site engineering / EHS / maintenance / quality / production authorities | Authoritative equipment envelopes, safety constraints, qualifications, maintenance state, work authorization and production release | Remain decision owners; AL-405 cannot override their controls |

**AL-405 owns only:** read-only verification of the coherence and feasibility evidence for a specific manufacturing plan; operation-to-resource compatibility; resource readiness and availability evidence; material/blank compatibility; setup and changeover prerequisites; process-parameter envelope provenance; process sequence and precedence integrity; verification/inspection readiness; and the completeness of the pre-execution readiness dossier.

**Explicitly not owned:** generic hierarchical planning, scheduling optimization, machine capability certification, process capability statistics, cutting-parameter optimization, toolpath generation, NC code generation, safety risk acceptance, equipment control, resource booking, production dispatch, operator qualification issuance, product conformity acceptance, nonconformance disposition or engineering change approval.

## 3. Core distinctions

1. **Process plan vs execution packet:** a plan defines intended work; an execution packet is a bounded dispatch artifact under AL-028.
2. **Plan existence vs plan validity:** a saved route may be incomplete, obsolete or incompatible.
3. **Plan validity vs execution readiness:** a logically valid plan may lack resources, material, qualified personnel or a viable time window.
4. **Readiness evidence vs authorization:** readiness is an evidence assessment, not permission to start.
5. **Resource type vs resource instance:** “5-axis mill” is a class; a particular identified machine with its current configuration is an instance.
6. **Nominal machine capability vs verified current capability:** catalog specifications do not prove present condition, installed options, maintenance state or site qualification.
7. **Machine envelope vs operation envelope:** each operation must fit the actual machine travel, load, speed, power, torque, accuracy, interface and environmental limits.
8. **Process capability vs machine capability:** AL-402 owns statistical process capability; AL-405 checks machine/resource compatibility and consumes evidence from its owners.
9. **Operation time estimate vs guaranteed cycle time:** estimates depend on assumptions, setup, material, tool, operator, program and observed conditions.
10. **Available capacity vs free capacity:** calendar availability does not prove that the resource is unreserved, unblocked or suitable.
11. **Resource existence vs resource readiness:** a machine may exist but be under maintenance, quarantined, uncalibrated or awaiting a safety check.
12. **Resource readiness vs resource reservation:** AL-405 audits evidence; AL-028/enterprise scheduler owns runtime leases and reservations.
13. **Tool identity vs tool assembly:** holder, adapter, cutter, insert, extension, balance, projection and interface jointly define the tool assembly.
14. **Tool nominal geometry vs usable tool condition:** wear, damage, runout, balance and life state affect applicability.
15. **Fixture identity vs setup realization:** an approved fixture drawing does not prove correct installation, clamping, locating or workholding.
16. **Workholding force vs safe workholding:** calculations and setup evidence must be owner-reviewed; AL-405 does not certify safety.
17. **Gauge availability vs measurement readiness:** calibration, range, resolution, uncertainty, method, environment and operator competence matter.
18. **Material specification vs actual material lot:** grade designation alone does not establish actual lot identity, condition, heat treatment or certificate status.
19. **Raw-stock nominal dimensions vs actual blank geometry:** stock allowance, distortion, scale, defects, orientation and datum stock affect feasibility.
20. **Material availability vs material suitability:** quantity on hand does not prove correct grade, lot, condition, traceability or release status.
21. **Process route vs operation sequence:** route alternatives and actual ordered working steps are different objects.
22. **Precedence vs preference:** mandatory technological/safety/quality precedence cannot be softened into an optimization preference.
23. **Setup time vs processing time vs queue time vs total lead time:** these are distinct time quantities and must not be collapsed.
24. **Machine utilization vs operation feasibility:** aggregate utilization does not prove a specific operation fits the resource envelope.
25. **Resource concurrency vs resource compatibility:** a resource may be idle but incompatible with the required operation.
26. **Process parameter target vs permitted operating envelope:** nominal values, ranges, tolerances, ramp constraints and transient limits are distinct.
27. **Parameter provenance vs parameter validity:** a copied parameter value is not proof that it is applicable to the material/tool/machine/operation combination.
28. **Simulation vs physical validation:** simulation output is conditional on model fidelity, inputs and boundary conditions.
29. **CAM simulation vs machine collision clearance:** virtual verification is not proof of actual setup, tool, holder, fixture, machine kinematics or postprocessor correctness unless those exact configurations are represented and verified.
30. **Postprocessor identity vs NC program identity:** postprocessor revision and machine configuration are part of the provenance chain.
31. **Program generated vs program loaded:** a released NC/robot/PLC program may not be the version installed at the machine.
32. **Program loaded vs program safely executable:** interlocks, machine state, work offset, tool table and operator authorization remain separate.
33. **Inspection plan vs inspection resource readiness:** a correct plan may require unavailable or unsuitable gauge, CMM, fixture, environment or qualified inspector.
34. **Quality hold vs production schedule:** schedule pressure cannot override containment, material hold, safety interlock or release restrictions.
35. **Operator qualification vs operator presence:** a person assigned to a shift is not necessarily qualified for the exact operation, machine, process or jurisdiction.
36. **Competency evidence vs authorization:** training/qualification does not by itself grant permission to perform a restricted operation.
37. **Facility utility availability vs verified operating condition:** power, compressed air, coolant, extraction, ventilation, temperature and network state may be operation prerequisites.
38. **Environmental nominal condition vs measured current condition:** ambient conditions must be current and within the applicable process/equipment envelope.
39. **Plan feasible in isolation vs plan feasible in the production system:** shared resources, precedence, batch constraints, material logistics and concurrent work can invalidate isolated feasibility.
40. **Hard constraint vs soft objective:** hard constraints cannot be traded away by weighted scoring or schedule pressure.
41. **Unknown vs false vs not applicable:** absent telemetry or inaccessible source is not proof of absence or satisfaction.
42. **Readiness snapshot vs persistent truth:** resource and material state can change immediately after assessment; snapshot freshness is explicit.
43. **Pre-execution readiness vs in-process control:** readiness is a point-in-time audit; execution monitoring/control belongs to runtime owners.
44. **Feasibility verdict vs production release:** only competent external authority can authorize execution.

## 4. Formal input contracts

These are logical read-only audit records, not canonical MES/ERP/PLM/CMMS or machine-controller schemas.

### 4.1 Manufacturing order and product binding
`MO = (order_id, product_id, quantity, serial_or_lot_scope, site, line, customer, due_window, priority, order_state, source_snapshot, provenance)`

### 4.2 Process plan and route
`PP = (plan_id, revision, product_baseline_ref, route_id, route_revision, process_family, operation_manifest, precedence_graph_ref, alternative_routes, parameter_set_refs, program_refs, setup_document_refs, inspection_plan_refs, approval_ref, validity, provenance)`

### 4.3 Operation contract
`OP = (operation_id, sequence_key, predecessor_refs, successor_refs, transformation_intent, input_state, output_state, required_features, datums, tolerances, surface_or_material_requirements, process_family, parameter_envelope_ref, duration_model_ref, setup_requirements, resource_requirements, hazard_and_control_refs, verification_requirements, authority_scope)`

### 4.4 Resource instance
`RI = (resource_id, resource_type, manufacturer, model, serial, site, location, installed_options, kinematic_or_capacity_envelope, interfaces, current_configuration, lifecycle_state, maintenance_state, calibration_state, qualification_scope, calendar, reservations_snapshot, source_epoch, provenance)`

Resource types include machine tools, robots, assembly stations, furnaces, presses, additive manufacturing systems, fixtures, jigs, clamps, holders, cutting tools, gauges, CMMs, inspection devices, utilities, material-handling assets and qualified personnel.

### 4.5 Resource requirement and compatibility evidence
`RR = (requirement_id, operation_ref, resource_class, required_capability_dimensions, min_max_envelope, interfaces, software_or_option_constraints, site_constraints, concurrency, setup_state, evidence_method, owner, validity)`

### 4.6 Material and workpiece state
`MW = (material_id, specification_ref, lot_ref, certificate_ref, condition, heat_treatment, dimensions, geometry_snapshot, allowance, orientation, datum_state, quantity, location, hold_state, traceability, provenance)`

### 4.7 Tool/fixture/setup assembly
`TS = (setup_id, machine_ref, fixture_ref, tool_assembly_refs, holder_adapter_refs, workholding_plan_ref, work_offset_refs, collision_model_refs, clamping_evidence_refs, setup_instruction_ref, verification_receipts, setup_state, validity)`

### 4.8 Personnel and authorization evidence
`PE = (person_or_role_ref, qualification_ref, skill_scope, machine_scope, operation_scope, jurisdiction, issue_time, expiry, restrictions, authorization_ref, shift_window, source_receipts)`

### 4.9 Facility/environment state
`FE = (facility_ref, utilities, environmental_observations, extraction_and_safety_systems, floor_or_foundation_constraints, network_state, availability_window, alarms, source_time, validity)`

### 4.10 Readiness snapshot
`RS = (snapshot_id, order_ref, plan_ref, baseline_ref, resource_snapshot_refs, material_snapshot_refs, personnel_snapshot_refs, facility_snapshot_refs, quality_hold_refs, source_epochs, observed_at, expires_at, assessor, provenance)`

Every omitted field is explicitly NOT_SPECIFIED, NOT_APPLICABLE or UNKNOWN. Unknown values never inherit a default that could change physical feasibility.

## 5. End-to-end audit procedure

1. Pin order, product, quantity, serial/lot, site, line, due window, plan revision and requested readiness time.
2. Consume AL-404's exact approved product baseline and effectivity binding.
3. Verify that route and operation documents/programs are concordant with that baseline.
4. Resolve the manufacturing plan's authoritative owner, approval, validity and intended process family.
5. Enumerate operations, inputs, outputs, predecessors, successors and required verification evidence.
6. Verify operation graph integrity: no unapproved cycles, missing predecessor, impossible order or orphan required operation.
7. Distinguish mandatory precedence, conditional branches, alternative routes and optional operations.
8. Verify each operation's transformation intent and input/output state are compatible with the previous and next operations.
9. Bind each operation to exact material, feature, datum, tolerance, surface/heat-treatment and inspection requirements.
10. Resolve resource requirements by capability dimensions, not merely by resource category or model name.
11. Resolve actual resource instances and current installed configuration, options, interfaces and controller state.
12. Compare required operation envelope with machine travel, load, power, torque, speed, accuracy, kinematics, work envelope and interface limits.
13. Check process-family compatibility and machine-specific restrictions using owner-issued evidence.
14. Verify machine maintenance, calibration where applicable, qualification, alarms, restrictions and current lifecycle state.
15. Check machine/resource calendar and reservation snapshot for the requested window; consume scheduler evidence without creating a reservation.
16. Resolve material lot, certificate, grade, condition, heat treatment, dimensions, stock allowance, quantity, location and hold state.
17. Verify blank geometry, orientation, datum stock, clamping surfaces and intermediate-state compatibility.
18. Resolve tool assembly, holder, adapter, cutter/insert, gauge length, projection, balance, interface and tool-life state.
19. Verify fixture, jig, clamp and workholding configuration against the exact machine, workpiece and operation.
20. Check setup documentation, datum/work-offset definition, probing, alignment, clamping and setup verification receipts.
21. Verify NC/CAM/robot/PLC program identity, postprocessor, controller family, machine configuration, tool table, offsets and approved revision.
22. Consume simulation/collision/kinematic/thermal/process-model evidence with exact model version, configuration and limitations.
23. Check process-parameter values against the declared operation envelope and authoritative source; do not generate or optimize values.
24. Verify personnel qualification, scope, validity, shift availability, restrictions and separate work authorization where required.
25. Verify facility utilities and environmental conditions required by the process and equipment.
26. Verify inspection/measurement resources, calibration, range, uncertainty, method, environmental conditions and qualified personnel using AL-114/186 evidence.
27. Consume AL-402 stability/capability evidence and verify scope compatibility; do not infer process capability from machine catalog data.
28. Consume AL-403 holds, containment and disposition restrictions; unresolved quality holds block readiness in the affected scope.
29. Consume AL-386 authority records; readiness evidence cannot substitute for authorization.
30. Evaluate shared-resource conflicts, concurrent operations, material movement, batch/setup constraints and production-system dependencies from owner-issued planning/scheduling evidence.
31. Check freshness and temporal consistency of all source snapshots; identify state changes since observation.
32. Classify each constraint as satisfied, violated, unknown, not applicable or conditionally satisfied with explicit owner conditions.
33. Separate hard constraints from soft objectives; hard-constraint violation cannot be offset by cost, time or weighted score.
34. Identify minimum blocking evidence and exact owner responsible for resolving each gap.
35. Build an operation-by-operation readiness matrix and explain all limiting constraints, assumptions and unresolved uncertainty.
36. Emit a bounded read-only readiness dossier. Reassess after any material change to product baseline, route, resource, material, personnel, facility, parameter, program, hold or time window.

## 6. Algorithms AL405.01–AL405.36

### AL405.01 — Pin order and readiness scope
Resolve order, product, quantity, serial/lot, site, line, route, plan revision and assessment window. Reject scope ambiguity that affects resource or material applicability.

### AL405.02 — Bind approved product configuration
Consume AL-404 baseline/effectivity receipt. Verify the plan is for the exact product configuration and order population.

### AL405.03 — Verify process-plan identity and approval
Check plan owner, ID, revision, release state, approval, validity, supersession and authorized production scope.

### AL405.04 — Normalize operation contracts without losing source semantics
Parse operation identity, transformation intent, inputs/outputs, datums, tolerances, parameters, resources and verification obligations. Preserve source-specific fields and unknowns.

### AL405.05 — Verify operation graph and precedence
Check unique operation IDs, predecessor/successor symmetry, required coverage, cycles, conditional edges and terminal states. Do not silently delete cycles or reorder mandatory operations.

### AL405.06 — Verify intermediate workpiece-state continuity
Check that each operation's required input state is produced by a predecessor or explicitly supplied starting state; preserve stock, datum, orientation and transformation history.

### AL405.07 — Verify operation-to-feature and requirement binding
Bind machining/assembly/process operations to exact product features, characteristics, tolerances, material state and AL-404 configuration references.

### AL405.08 — Resolve resource requirement contract
Extract required capability dimensions and hard limits for machine, tooling, fixture, gauge, utilities, personnel and facility. Category labels alone are insufficient.

### AL405.09 — Resolve actual resource instance and configuration
Bind resource class to a unique instance, serial, site, installed options, interfaces, controller and current configuration.

### AL405.10 — Verify machine envelope compatibility
Compare operation demands against travel, work envelope, axes, kinematics, payload, table load, spindle/drive power, torque, speed, accuracy, interfaces and other declared limits.

### AL405.11 — Verify machine state, maintenance and qualification
Consume maintenance, alarm, qualification, restriction and lifecycle evidence. Catalog capability does not override current machine state.

### AL405.12 — Verify resource availability and reservation evidence
Check calendar, downtime, existing reservations, capacity and time window from authoritative scheduler/resource receipts. Do not create or alter leases.

### AL405.13 — Verify material identity, condition and traceability
Bind actual lot and certificate to specification, grade, heat treatment, condition, quantity, hold state and order.

### AL405.14 — Verify blank geometry and stock allowance
Check dimensions, geometry snapshot, allowance, orientation, datum stock, defects/condition evidence and compatibility with operation sequence.

### AL405.15 — Verify tool assembly compatibility and condition
Check cutter/insert, holder, adapter, extension, projection, interface, balance, wear/life, runout and operation-specific envelope.

### AL405.16 — Verify fixture, jig and workholding compatibility
Check fixture identity/revision, workpiece interface, locating, clamping, support, access, deformation constraints and exact machine applicability.

### AL405.17 — Verify setup and datum realization evidence
Check setup sheet, work offsets, probing, alignment, clamping and verification receipts. Approved setup design is not proof of physical setup.

### AL405.18 — Verify program and postprocessor chain
Bind CAM/NC/robot/PLC program, source model, postprocessor, controller family, machine configuration, tool table, offsets and approval to exact operation.

### AL405.19 — Verify simulation and model applicability
Consume simulation evidence only when model, machine kinematics, tooling, fixture, workpiece, program and boundary conditions match the proposed execution configuration.

### AL405.20 — Verify process-parameter envelope and provenance
Check declared speed/feed/force/temperature/pressure/time/energy/flow or other parameters against owner-supplied limits and material/tool/machine applicability. Do not calculate optimal values.

### AL405.21 — Verify personnel competence and scope
Check qualification validity, operation/machine/process scope, restrictions, shift availability and jurisdiction. Presence or generic training is insufficient.

### AL405.22 — Verify facility utilities and environment
Check power, air, coolant, extraction, ventilation, temperature, humidity, foundation/floor, network and other declared prerequisites from current source observations.

### AL405.23 — Verify measurement and inspection readiness
Consume AL-114/186 calibration, uncertainty, range, resolution, method and environmental evidence; bind to exact inspection characteristic and stage.

### AL405.24 — Consume process stability/capability evidence
Verify AL-402 evidence is applicable to exact process, characteristic, material, machine/tooling, operating window and population. Do not recalculate SPC or capability indices.

### AL405.25 — Consume quality holds and nonconformance restrictions
Consume AL-403 affected-population, containment, disposition and CAPA restrictions. A hold cannot be bypassed by scheduling or plan optimization.

### AL405.26 — Verify hard constraints and safety-owner conditions
Check owner-issued machine/process/facility/personnel safety constraints and interlock status. AL-405 does not perform hazard analysis or accept residual risk.

### AL405.27 — Verify operation duration and time-model assumptions
Check setup, cycle, batch, queue, transfer, inspection and changeover estimates with source, uncertainty, lot size and applicability. An estimate is not a guaranteed duration.

### AL405.28 — Verify shared-resource and concurrency compatibility
Consume scheduling/OR receipts for shared machines, tools, fixtures, personnel, utilities, material handling and precedence. Do not solve the scheduling problem.

### AL405.29 — Verify material logistics and intermediate storage
Check availability at point of use, handling constraints, environmental storage, shelf life, FIFO/FEFO and inter-operation transport assumptions where relevant.

### AL405.30 — Verify changeover, cleaning and contamination controls
Check prior-product residue, cleaning, purge, setup change, tool change, calibration/verification and process-transition prerequisites where applicable.

### AL405.31 — Verify downstream inspection and acceptance readiness
Check inspection plan, gauge/CMM capacity, qualified inspector, environment, sampling/measurement method and acceptance-rule references without deciding product conformity.

### AL405.32 — Verify source freshness and snapshot consistency
Compare source epochs, timestamps, sequence and snapshot boundaries for machine, material, staffing, facility, schedule, program and quality states.

### AL405.33 — Classify constraint satisfaction and blocking gaps
Assign SATISFIED, VIOLATED, UNKNOWN, NOT_APPLICABLE or CONDITIONAL with exact evidence and owner. Unknown is never silently treated as satisfied.

### AL405.34 — Build operation-level readiness and critical blocker path
Map each blocking constraint to operation, resource, source record, responsible owner and dependency path. Distinguish local blockers from order-wide blockers.

### AL405.35 — Assemble process-plan readiness dossier
Aggregate order/product binding, route, operation graph, resources, material, setup, programs, parameters, personnel, facility, inspection, holds, snapshots, assumptions and coverage.

### AL405.36 — Emit bounded execution-readiness verdict
Return readiness classification, scope, time expiry, satisfied/failed/unknown constraints, blocking owners and evidence provenance. Never authorize, dispatch, reserve, actuate or release production.

## 7. Invariants INV405-01–INV405-44

- **INV405-01:** Every readiness assessment pins order, product, quantity, serial/lot, site, plan revision and time window.
- **INV405-02:** Product configuration/effectivity is consumed from AL-404 and never inferred from plan title.
- **INV405-03:** Process-plan revision, approval, validity and release state are explicit.
- **INV405-04:** Plan identity and execution packet identity remain distinct.
- **INV405-05:** Operation IDs are unique within the pinned plan revision.
- **INV405-06:** Mandatory precedence and conditional route branches remain explicit; cycles are not silently removed.
- **INV405-07:** Operation input/output states are continuous or explicitly supplied.
- **INV405-08:** Each operation is bound to exact product features, characteristics and requirements.
- **INV405-09:** Resource class and actual resource instance are distinct.
- **INV405-10:** Resource compatibility is assessed from capability dimensions, not model-name similarity.
- **INV405-11:** Machine catalog specifications do not prove current machine readiness.
- **INV405-12:** Operation demand must fit the actual machine/resource envelope with units and uncertainty preserved.
- **INV405-13:** Machine maintenance, alarm, qualification and restriction state are current and scoped.
- **INV405-14:** Availability, free capacity and suitability are separate predicates.
- **INV405-15:** AL-405 never reserves, leases, dispatches or releases resources.
- **INV405-16:** Material lot identity, specification, condition, certificate and hold state are explicit.
- **INV405-17:** Nominal stock dimensions do not substitute for actual blank geometry and allowance.
- **INV405-18:** Tool assembly includes holder, adapter, cutter/insert, projection and relevant condition.
- **INV405-19:** Fixture/workholding applicability is bound to exact machine, workpiece and operation.
- **INV405-20:** Approved setup documentation does not prove realized setup.
- **INV405-21:** Program identity includes source, postprocessor, controller, machine configuration, tool table and offsets.
- **INV405-22:** Simulation evidence is valid only for its declared model/configuration/boundary conditions.
- **INV405-23:** Parameter values retain source, units, range, limits and applicability.
- **INV405-24:** AL-405 does not generate or optimize cutting/process parameters.
- **INV405-25:** Personnel qualification is scoped to operation, machine, process, validity and jurisdiction.
- **INV405-26:** Qualification and execution authorization are distinct.
- **INV405-27:** Facility utilities/environmental prerequisites use current evidence and explicit limits.
- **INV405-28:** Inspection readiness includes method, gauge, calibration, uncertainty, environment and qualified personnel.
- **INV405-29:** AL-402 owns statistical process stability/capability; AL-405 consumes only applicable evidence.
- **INV405-30:** AL-403 quality holds/containment restrictions cannot be overridden by schedule or optimization.
- **INV405-31:** Safety constraints remain hard constraints and retain external owner authority.
- **INV405-32:** Setup, cycle, queue, transfer, batch and changeover times remain distinct.
- **INV405-33:** Shared-resource and concurrency feasibility is supported by owner-issued planning/scheduler evidence.
- **INV405-34:** Material handling, storage and logistics constraints are included where applicable.
- **INV405-35:** Cleaning, purge and contamination-control prerequisites are explicit where applicable.
- **INV405-36:** Every constraint is classified SATISFIED, VIOLATED, UNKNOWN, NOT_APPLICABLE or CONDITIONAL.
- **INV405-37:** UNKNOWN never becomes SATISFIED through defaulting, imputation or schedule pressure.
- **INV405-38:** Hard constraints cannot be traded against soft objectives or weighted scores.
- **INV405-39:** Source freshness and cross-system snapshot consistency are assessed.
- **INV405-40:** Readiness expires or requires reassessment after material changes to inputs or time.
- **INV405-41:** Every blocker is traced to operation, resource, source, owner and required evidence.
- **INV405-42:** Feasibility in isolation is not assumed to imply production-system feasibility.
- **INV405-43:** Readiness verdict is not execution authorization, production release, safety approval or product acceptance.
- **INV405-44:** AL-405 is read-only and cannot plan, optimize, reserve, dispatch, control equipment or mutate source systems.

## 8. Ten transient read-only projections

1. **ManufacturingOrderAndConfigurationProjection:** order scope, product identity, AL-404 baseline/effectivity and requested execution window.
2. **ProcessPlanAndOperationGraphProjection:** plan/route revision, operations, transformations, precedence, alternatives and verification obligations.
3. **OperationRequirementEnvelopeProjection:** features, datums, tolerances, material state, process parameters and resource demand per operation.
4. **MachineAndResourceCompatibilityProjection:** actual machine/resource instances, installed options, envelopes, interfaces and qualification.
5. **MaterialAndWorkpieceReadinessProjection:** material lot, certificates, condition, blank geometry, allowance, quantity, location and holds.
6. **ToolFixtureAndSetupReadinessProjection:** tool assemblies, holders, fixtures, workholding, offsets, setup and verification receipts.
7. **ProgramParameterAndSimulationProjection:** CAM/NC/robot/PLC provenance, postprocessor, parameter envelope and simulation applicability.
8. **PersonnelFacilityAndInspectionReadinessProjection:** competence, authorization, utilities, environment, gauges, calibration and inspection resources.
9. **ConstraintAndSnapshotFreshnessProjection:** hard/soft constraints, source epochs, resource calendars, concurrent demands, unknowns and blockers.
10. **ManufacturingExecutionReadinessDossierProjection:** bounded operation-level readiness verdict, provenance, expiry, assumptions and owner routing.

Projections are transient and read-only. They do not create a planning database, scheduling optimizer, digital twin, MES or production-control service.

## 9. Verdict vocabulary

**Scope and plan**
- `READINESS_SCOPE_PINNED`
- `ORDER_OR_PRODUCT_SCOPE_AMBIGUOUS`
- `AL404_CONFIGURATION_BINDING_MISSING`
- `PROCESS_PLAN_NOT_FOUND`
- `PROCESS_PLAN_REVISION_STALE`
- `PROCESS_PLAN_NOT_RELEASED`
- `PROCESS_PLAN_APPROVAL_MISSING`
- `OPERATION_GRAPH_INVALID`
- `OPERATION_PRECEDENCE_CONFLICT`
- `WORKPIECE_STATE_DISCONTINUITY`
- `OPERATION_REQUIREMENT_BINDING_MISMATCH`

**Resources and materials**
- `RESOURCE_INSTANCE_UNRESOLVED`
- `RESOURCE_CLASS_ONLY_NO_INSTANCE`
- `MACHINE_ENVELOPE_INCOMPATIBLE`
- `MACHINE_STATE_NOT_READY`
- `RESOURCE_NOT_AVAILABLE_IN_WINDOW`
- `RESOURCE_RESERVATION_CONFLICT`
- `MATERIAL_IDENTITY_OR_CERTIFICATE_MISSING`
- `MATERIAL_CONDITION_MISMATCH`
- `BLANK_GEOMETRY_OR_ALLOWANCE_INCOMPATIBLE`
- `TOOL_ASSEMBLY_INCOMPATIBLE`
- `TOOL_CONDITION_NOT_VERIFIED`
- `FIXTURE_OR_WORKHOLDING_INCOMPATIBLE`
- `SETUP_REALIZATION_UNVERIFIED`

**Programs, parameters and people**
- `PROGRAM_POSTPROCESSOR_MACHINE_BINDING_MISMATCH`
- `SIMULATION_CONFIGURATION_MISMATCH`
- `PROCESS_PARAMETER_ENVELOPE_VIOLATION`
- `PROCESS_PARAMETER_PROVENANCE_MISSING`
- `PERSONNEL_QUALIFICATION_SCOPE_MISMATCH`
- `EXECUTION_AUTHORITY_MISSING`
- `FACILITY_UTILITY_OR_ENVIRONMENT_NOT_READY`
- `INSPECTION_RESOURCE_NOT_READY`
- `PROCESS_CAPABILITY_EVIDENCE_NOT_APPLICABLE`

**Governance and final assessment**
- `QUALITY_HOLD_BLOCKS_READINESS`
- `SAFETY_OWNER_CONDITION_UNVERIFIED`
- `SHARED_RESOURCE_CONFLICT`
- `MATERIAL_LOGISTICS_PREREQUISITE_MISSING`
- `CHANGEOVER_OR_CLEANING_PREREQUISITE_MISSING`
- `SOURCE_SNAPSHOT_STALE`
- `CROSS_SOURCE_SNAPSHOT_INCONSISTENT`
- `HARD_CONSTRAINT_VIOLATED`
- `READINESS_CONDITIONALLY_SUPPORTED`
- `EXECUTION_READINESS_SUPPORTED_WITHIN_SCOPE`
- `EXECUTION_READINESS_INCOMPLETE`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts describe evidence and constraint state only. None is a production authorization, safety clearance, machine start command or product acceptance.

## 10. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- product baseline, plan revision, order, lot/serial or time window cannot be pinned;
- operation graph is incomplete or conflicting;
- machine/resource identity or current installed configuration is unknown;
- required machine envelope dimensions, units or interfaces are unavailable;
- material lot, condition, certificate or actual blank geometry cannot be established;
- tool/fixture/setup/program identity is ambiguous;
- safety, maintenance, quality hold or authority status is inaccessible;
- resource availability snapshot is stale or conflicting;
- required parameter envelope or its applicability is missing;
- simulation omits material machine/tool/fixture/workpiece configuration;
- personnel qualification or required execution authorization is unresolved;
- inspection resources cannot satisfy the declared verification method;
- a hard constraint is unknown or violated;
- the requested conclusion requires AL-405 to optimize, reserve, dispatch, actuate, release or approve.

## 11. Research-grounded principles and limitations

### 11.1 ISO 14649-10:2004 — General process data
ISO describes common process-data concepts for NC machining, including workplans, workingsteps, workpiece definition, features, operation definitions and program execution sequence. It is not a complete standalone technology model: a technology-specific part is also needed.

**AL-405 implication:** a process plan must preserve explicit workplan/workingstep order and technology-specific operation data. A generic operation label cannot establish machining feasibility.

### 11.2 ISO/TS 14649-201:2011 — Machine-tool data for cutting processes
The ISO catalogue describes machine-tool data needed for manufacturing resource description, initially covering milling machines, machining centres, turning machines and multitasking machines. Listed applications include CNC programming, process planning, machining simulation, expected machining-time and energy analysis, and machine evaluation.

**AL-405 implication:** machine compatibility requires structured machine/resource descriptions, not only model names or generic class labels. Applicability remains technology-specific; this schema is not universal for every manufacturing process.

### 11.3 ISO 23247 series — Digital twin framework for manufacturing
ISO 23247-1 gives general principles; Part 2 describes a reference architecture; Part 5 (published 2026) addresses a digital thread across product lifecycle including design, planning, production and testing; Part 6 (published 2026) addresses integrated, unified and federated digital-twin composition.

**AL-405 implication:** readiness evidence may be assembled across independently owned product, machine, material, process and facility representations. AL-405 consumes provenance-bearing snapshots; it does not claim to implement a digital twin or prescribe a single data protocol.

### 11.4 Manufacturing producibility and process planning
The U.S. Department of Defense's 2024 producibility guide describes process planning elements including requirements analysis, raw-material selection, operation sequence, machine-tool selection, tools/jigs/fixtures/inspection equipment, machine conditions, work instructions and manufacturing time. This is a useful public checklist, not a universal or legally binding rule for civilian manufacturing.

**AL-405 implication:** feasibility spans the complete operation/resource chain rather than machine availability alone.

### 11.5 NIST Smart Manufacturing Systems Test Bed
NIST describes a test bed combining CAx domains (CAD, CAM, inspection, PDM, verification/validation), manufacturing equipment and measurement systems, with data collection via MTConnect.

**AL-405 implication:** evidence interoperability across engineering, production and inspection systems is a practical validation concern; source adapters and actual schemas still require site-specific inspection.

### 11.6 Limits
AL-405 does not establish:
- a universal manufacturing resource schema or operation ontology;
- universal machine capability limits or process parameter tables;
- universal operator qualification rules;
- that a simulation guarantees physical safety or success;
- that catalog data is sufficient to characterize current equipment;
- that resource availability implies resource authorization;
- that machine capability implies process capability;
- that process-plan readiness guarantees product conformity;
- that a finite source scan proves all constraints or shop-floor states were observed.

## 12. Acceptance criteria

1. Exact order, product baseline, plan revision and execution window are pinned.
2. Operation graph and workpiece-state transitions are complete and valid.
3. Every operation has explicit feature/requirement, resource and verification bindings.
4. Actual resource instances are compared with operation-specific capability envelopes.
5. Material, blank, tool, fixture and setup evidence is current and scope-compatible.
6. Program/postprocessor/controller and simulation evidence match exact machine/setup.
7. Personnel, facility, utilities and environment prerequisites are verified.
8. Inspection readiness and AL-402/AL-403 evidence are correctly consumed.
9. Hard constraints, unknowns and snapshot freshness cannot be hidden by optimization.
10. Every blocker is traced to an owner and exact missing evidence.
11. The dossier is read-only and never authorizes or initiates production.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
