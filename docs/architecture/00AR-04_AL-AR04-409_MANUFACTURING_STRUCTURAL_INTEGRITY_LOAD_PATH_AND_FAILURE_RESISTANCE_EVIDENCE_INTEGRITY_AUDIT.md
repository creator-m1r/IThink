# AL-AR04-409 — Manufacturing Structural Integrity, Load-Path & Failure-Resistance Evidence Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-408 · **Research dossier:** 108 · **Validation plan:** EXP-322 (84 scenarios)  
**Maturity:** L1 specification only. No FEA solver, stress solver, structural sizing engine, buckling solver, fracture/failure predictor, safety-factor calculator or operational disposition is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-409 is a read-only evidence-integrity audit of the **structural load-bearing behavior of an exact physical configuration**. It evaluates whether claims about load transfer, member response, joint behavior, stability, deformation, structural resistance and model-to-test agreement are adequately connected to authoritative evidence for the actual structure and its assessed state.

Central question:

> For this exact structure, configuration and intended use, is there a traceable, physically coherent and appropriately bounded evidence chain from applied actions, through members, connections and interfaces, to supports and reactions—and are the associated claims about response, resistance, stability and deformation supported by applicable measurements, models, experiments and configuration records?

The level connects physical configuration, material state, structural topology, load cases, load-path assertions, joint evidence, boundary conditions, geometric imperfections, residual-state history, model credibility and experimental correlation. It does not generate structural response; it audits whether externally produced response evidence is applicable and trustworthy.

## 2. Why AL-409 is a distinct assurance level

The preceding levels establish complementary evidence:
- AL-403: manufacturing nonconformance identity, genealogy and containment evidence.
- AL-404: engineering configuration baseline and release concordance.
- AL-405: process-plan/resource feasibility and execution readiness.
- AL-406: physical-model applicability and transformation evidence.
- AL-407: material-state history and property-evidence continuity.
- AL-408: damage indication, inspection capability and progression evidence.

AL-409 consumes these owner records and asks a different question: **does the evidence justify claims about the structure as a connected load-bearing system?**

It is not a duplicate of:
- AL-136 / AL-140 / AL-215 physical laws, constitutive models and physical reasoning;
- AL-200 simulation/experiment evidence and calibration;
- AL-272 model construction, numerical execution and generic verification/validation;
- AL-327 causal mechanism discovery and counterfactual reasoning;
- AL-345 cross-model degradation attribution;
- AL-380 feature-level mechanistic evidence quality;
- AL-386 decision authority and risk acceptance;
- AL-401 measurement/conformity decision rules;
- AL-407 material-state and property evidence;
- AL-408 NDT/indication and damage progression evidence.

AL-409 owns the structural evidence contract: exact configuration, system boundary, load-case provenance, load-path continuity, member and joint evidence, boundary conditions, instability assumptions, deformation claims, model identity, experimental comparability and claim-to-evidence traceability.

## 3. Strict ownership and non-duplication boundaries

| Existing owner | Owns | AL-409 consumes; does not duplicate |
|---|---|---|
| AL-403 / AL-404 | Genealogy, nonconformance and released configuration | Exact component lineage, approved baseline, deviations and change records |
| AL-405 | Process plan and execution readiness | Manufacturing/assembly sequence, resource and operation history |
| AL-406 | Physical-model applicability and transformation evidence | Model-domain and intended-use receipts; no solver or physics model |
| AL-407 | Material-state history and property evidence | Material/heat/lot/state, properties, residual-state history and uncertainty |
| AL-408 | Inspection capability and damage evidence | Indication, coverage, damage and post-repair inspection records |
| AL-114 / AL-186 / AL-400 | Measurement traceability, uncertainty and applicability | Measurement-system and calibration evidence |
| AL-136 / AL-140 / AL-215 | Physical laws, constitutive behavior and physical reasoning | Owner-issued physical interpretations and property laws |
| AL-200 / AL-272 | Simulation, numerical methods, V&V and model lifecycle | Solver outputs and verification/validation receipts |
| AL-145 / AL-327 / AL-380 | Causal diagnosis, mechanism discovery and feature-level evidence | Bounded mechanism claims; no root-cause or failure-mode discovery |
| AL-386 | Authority, risk acceptance and decision governance | Applicable authority and signed disposition; no release or authorization |

AL-409 may identify a missing evidence obligation or inconsistency. It cannot resolve the underlying engineering question by inventing a model, selecting a load, assuming a restraint, assigning a joint capacity, declaring a failure mode absent or accepting a risk.

## 4. Core distinctions that must never collapse

1. **Structure vs assembly label:** a named product family is not the physical serial-specific structure.
2. **As-designed vs as-built vs as-maintained:** these are different configuration states.
3. **Member graph vs load-path proof:** connected geometry alone does not establish a valid load-transfer path.
4. **Applied load vs internal force:** external action and derived member response have different provenance.
5. **Load path vs load distribution:** path continuity does not prove the amount carried by each branch.
6. **Static equilibrium vs structural adequacy:** equilibrium does not establish strength, stability or serviceability.
7. **Reaction closure vs correct boundary conditions:** balanced reactions can still arise from an incorrect model.
8. **Nominal geometry vs measured geometry:** deviations can alter eccentricity, stiffness, local stress and stability.
9. **Nominal stress vs local peak stress:** local discontinuities and model resolution matter.
10. **Stress concentration factor vs singular numerical peak:** a mesh-dependent peak is not automatically a physical stress.
11. **Section property vs actual section:** corrosion, tolerance, cut-outs, holes and manufacturing deviations change section properties.
12. **Member stiffness vs joint stiffness:** a rigid-joint assumption needs evidence.
13. **Joint family vs joint capacity:** bolted, welded, brazed, soldered, adhesive, pinned and hybrid joints require distinct evidence.
14. **Bolt torque vs bolt preload:** torque is an indirect process measure affected by friction and installation.
15. **Weld size vs weld integrity:** nominal geometry does not establish penetration, quality or material/process qualification.
16. **Adhesive strength vs qualified bond:** surface preparation, cure, bondline and environment define applicability.
17. **Contact definition vs physical contact state:** gap, friction, slip, opening and separation may change with load.
18. **Fixed support vs installed restraint:** actual anchorage and foundation flexibility must be represented.
19. **Symmetry assumption vs symmetric physical response:** geometry, load, imperfection and boundary state must support symmetry.
20. **Load case vs load combination:** simultaneity and combination rules must be sourced, not improvised.
21. **Nominal load vs load history:** sequence, impact, overload, cyclic spectrum and transients matter.
22. **Redundancy vs alternate load path:** an alternate path must remain continuous and capable in the relevant damage state.
23. **Equal geometry vs equal load share:** stiffness, eccentricity, contact and connection behavior govern distribution.
24. **Local buckling vs global instability:** they are distinct phenomena with distinct evidence scope.
25. **Member buckling length vs drawing length:** restraint and effective boundary behavior require justification.
26. **Initial imperfection vs perfect geometry:** ideal geometry cannot silently replace measured or justified imperfection.
27. **Linear analysis vs nonlinear physical state:** material, geometry, contact and support changes can invalidate linear assumptions.
28. **First-order vs second-order response:** P-delta and related effects require explicit applicability.
29. **Elastic response vs plastic redistribution:** redistribution depends on constitutive behavior, ductility and connection capacity.
30. **Deformation vs failure:** displacement is an observable response, not by itself a failure diagnosis.
31. **Serviceability vs ultimate resistance:** different claims require different criteria and evidence.
32. **Residual stress unknown vs zero:** lack of measurement is not proof of absence.
33. **Manufacturing sequence vs final geometry:** residual state and staged deformation can persist after fabrication.
34. **Model convergence vs model correctness:** numerical convergence does not prove correct physics or inputs.
35. **Code verification vs solution verification:** implementation correctness and numerical solution quality are separate.
36. **Calibration vs validation:** fitting data is not independent validation.
37. **Validation vs intended-use transfer:** a validated model is not valid for every geometry, material, load or regime.
38. **Test correlation vs model validation:** a matching curve on one observable does not validate all outputs.
39. **Test article vs target structure:** similarity requires explicit scope and transfer argument.
40. **Measurement uncertainty vs model-form uncertainty:** they are different uncertainty sources.
41. **Sensitivity analysis vs robustness proof:** a limited parameter sweep does not establish global robustness.
42. **Failure-mode list vs exhaustive failure discovery:** AL-409 checks declared coverage, not discovers every possible mode.
43. **Capacity claim vs allowable load:** design criteria, factors and authority are external to AL-409.
44. **Evidence verdict vs engineering authorization:** this audit cannot certify, release, approve or authorize a structure.

## 5. Formal evidence contracts

### 5.1 Structural configuration identity (SCI)
`SCI = (asset_id, assembly_id, component_graph, serial_or_lot_refs, product_baseline, geometry_revision, material_state_refs, joint_configuration, support_configuration, as_built_deviations, as_maintained_changes, validity_interval, source_epoch, provenance)`

### 5.2 Assessment boundary and interface contract (BIC)
`BIC = (assessment_id, included_members, excluded_members, interface_refs, support_refs, foundation_refs, attached_mass_refs, external_action_boundaries, displacement_boundaries, thermal_boundaries, contact_boundaries, omitted_boundary_justifications, source_owner, provenance)`

### 5.3 Load-case evidence (LCE)
`LCE = (load_case_id, action_type, source_document, source_revision, action_vector_or_field_ref, magnitude_and_units, direction_frame, spatial_distribution, time_history, duration, simultaneity, combination_rule, factors, operating_state, uncertainty, validity_interval, provenance)`

### 5.4 Load-path assertion (LPA)
`LPA = (path_id, initiating_action_ref, ordered_member_refs, connection_refs, interface_refs, support_or_reaction_ref, topology_epoch, continuity_evidence, stiffness_or_distribution_evidence, excluded_branches, unresolved_links, source_owner, provenance)`

A path graph is an evidence representation, not a structural solver. A topological route is not proof of load capacity or quantitative load share.

### 5.5 Structural response record (SRR)
`SRR = (response_id, model_or_test_ref, configuration_ref, load_case_ref, member_or_region_ref, response_quantity, value, units, coordinate_frame, result_step_or_time, extraction_method, local_geometry_ref, uncertainty_ref, source_epoch, provenance)`

### 5.6 Connection evidence record (CER)
`CER = (joint_id, family, geometry, material_refs, process_or_installation_ref, fastener_or_filler_or_adhesive_refs, preload_or_cure_or_weld_parameters, inspection_refs, qualification_scope, contact_state, service_environment, uncertainty, source_epoch, provenance)`

### 5.7 Structural model credibility record (SMCR)
`SMCR = (model_id, model_fingerprint, solver_and_version, element_formulations, mesh, material_cards, contact_definitions, boundary_conditions, load_inputs, idealizations, omitted_features, verification_receipts, validation_receipts, calibration_refs, uncertainty_characterization, sensitivity_scope, intended_use, applicability_domain, source_epoch, provenance)`

### 5.8 Experimental correlation record (ECR)
`ECR = (test_id, test_article_identity, configuration_ref, sensor_refs, calibration_refs, measurement_coordinates, load_protocol, boundary_conditions, environmental_state, observed_quantities, uncertainty, data_processing, model_comparison_ref, similarity_argument, exclusions, source_epoch, provenance)`

### 5.9 Claim-evidence record (CER2)
`CER2 = (claim_id, exact_subject, claim_type, intended_use, configuration_epoch, load_scope, response_scope, supporting_evidence, contradicting_evidence, assumptions, exclusions, unresolved_obligations, applicability_envelope, authority_owner, verdict, provenance)`

All contracts are logical read-only projections. They do not replace CAD/PLM, ERP/MES, CMMS, QMS, FEA, test-data, metrology or engineering-authority systems.

## 6. End-to-end audit lifecycle

1. Pin the exact structure, serial/lot, assembly, component graph, configuration baseline and intended structural claim.
2. Consume AL-403/404 genealogy and configuration receipts; never infer physical identity from a drawing title.
3. Consume AL-407 material identity, state, property and manufacturing-history receipts.
4. Consume AL-408 damage, inspection, repair and post-repair evidence; bind the damage state to the exact structure epoch.
5. Define the assessment boundary and list every included/excluded member, joint, support, foundation, attached mass and external interface.
6. Resolve structural function and load-bearing role from owner-issued design/function records.
7. Pin load cases, combinations, action vectors/fields, units, directions, time histories, factors, simultaneity and intended operating states.
8. Build an evidence-backed action-to-member-to-joint-to-support path graph; mark unresolved or excluded branches explicitly.
9. Check whether path continuity is supported by physical connection, joint and support evidence; do not infer capacity from topology.
10. Check equilibrium/reaction closure evidence against the declared boundary and conventions; do not solve missing equations or repair unbalanced data.
11. Bind member forces, stresses, strains, rotations and deformations to exact model/test, configuration, coordinate frame, result step and extraction method.
12. Verify section properties, thicknesses, cut-outs, holes, eccentricities, weld profiles, threads, radii and other local geometry against configuration and metrology records.
13. Identify stress-concentration obligations at notches, holes, threads, weld toes/roots, attachments and geometric transitions.
14. Verify that local response evidence has suitable representation and resolution; preserve singularity and mesh-dependence caveats.
15. Resolve each joint family separately and bind its process/installation, geometry, material, inspection and qualification evidence.
16. For bolted joints, preserve fastener grade, dimensions, grip, engagement, preload method, friction assumptions, washers, bearing, slip and installation records.
17. For welded joints, preserve process, consumable, joint preparation, size, penetration, sequence, HAZ, inspection and qualification scope.
18. For brazed/soldered/adhesive joints, preserve filler/adhesive, surface preparation, bondline, cure/braze cycle, environmental limits and qualification domain.
19. Bind contact assumptions to actual gap, friction, preload, opening, sliding, bearing and separation evidence.
20. Bind supports, anchorage and foundations to installed stiffness, flexibility, restraint and imposed displacement evidence.
21. Preserve geometric imperfections, tolerances, misalignment, ovality, flatness, thickness variation and assembly eccentricity.
22. Consume residual-stress and manufacturing-process history from AL-407/AL-405; unknown residual state remains unknown.
23. Bind operating loads and exposure history including static, cyclic, transient, impact, thermal, pressure, vibration, seismic, proof and abnormal events.
24. Check declared local and global stability claims against exact geometry, restraint, imperfection, loading and analysis domain.
25. Check linear/nonlinear, first-/second-order and contact-state assumptions against the claimed physical regime.
26. Bind deformation/serviceability claims to reference state, coordinate frame, measurement or model, functional tolerance and governing owner criterion.
27. Pin exact structural model file, solver/version, element formulations, mesh, material cards, contact, scripts, settings, input deck and configuration fingerprint.
28. Preserve model idealizations, omitted features, discretization choices and intended-use limitations.
29. Consume code verification, solution verification, validation, calibration and model credibility receipts as distinct evidence types.
30. Bind experimental data to test article, configuration, sensors, calibration, placement, coordinate registration, loading, boundary conditions and uncertainty.
31. Check model/test comparisons use the same physical observable, reference frame, load state and temporal/spatial support.
32. Check transfer from test article to target structure for geometry, scale, material, joints, boundaries, load regime and environment.
33. Preserve parameter uncertainty, correlations, sensitivity scope, model-form limitations and numerical robustness.
34. Reconcile structural changes, repairs, reinforcement, corrosion, loosened joints, replacements and construction-stage changes with the assessment epoch.
35. Map each load-bearing, resistance, stability and deformation claim to supporting and contradicting evidence and explicit obligations.
36. Emit a versioned, read-only dossier with per-claim/per-region verdicts, gaps, limitations, abstentions and owner-authority routing.

## 7. Algorithms AL409.01–AL409.36

### AL409.01 — Pin the physical structure and intended claim
Resolve asset, assembly, subassembly, component, serial/lot, exact configuration baseline, geometry revision, material region, joints, supports and intended structural claim.

### AL409.02 — Resolve system boundary and interfaces
Identify included/excluded structure, interfaces, foundations, attached equipment, restraints, neighboring systems and every boundary crossing load or displacement.

### AL409.03 — Reconstruct as-designed/as-built/as-maintained configuration
Consume AL-404 and lifecycle owner receipts; compare released definition with measured/as-built/as-maintained geometry and preserve deviations.

### AL409.04 — Resolve structural function and load-bearing role
Bind each member, joint, fastener group, weld, bond and support to its declared function without inferring capacity from naming or drawing appearance.

### AL409.05 — Resolve load-case and combination provenance
Pin source, revision, combination rules, factors, simultaneity assumptions, duration, direction, spatial distribution and intended limit state.

### AL409.06 — Audit load-path topology evidence
Trace each action through connected members, interfaces, joints and supports to reactions; expose missing links, ambiguous paths and unsupported bypass assumptions.

### AL409.07 — Audit equilibrium and reaction closure evidence
Check whether reported applied actions, reactions and inertial terms reconcile under the stated model boundary and sign conventions; do not solve the structure.

### AL409.08 — Audit member-force and stress-result provenance
Bind reported forces/stresses to exact model, element/section, integration location, coordinate system, result step, units and extraction procedure.

### AL409.09 — Audit section properties and local geometry
Verify section/thickness/area/inertia, cut-outs, holes, notches, radii, weld profiles and as-built geometric inputs against configuration and metrology evidence.

### AL409.10 — Audit stress-concentration evidence scope
Check whether local geometric discontinuities, contact edges, weld toes/roots, thread roots and attachment transitions are represented or explicitly excluded.

### AL409.11 — Audit contact and interface state evidence
Bind contact pairs, friction assumptions, gaps, preload, separation/sliding status, surface condition and their validation evidence to the intended state.

### AL409.12 — Audit connection-family evidence
Distinguish bolted, welded, brazed, soldered, bonded, riveted, pinned, press-fit and hybrid joints; require family-specific evidence rather than generic connection labels.

### AL409.13 — Audit bolted-joint configuration evidence
Verify bolt grade/size/count, grip, thread engagement, preload/tensioning method, washers, hole clearance, bearing, slip assumptions and installation records.

### AL409.14 — Audit welded-joint evidence
Verify process, consumable, joint preparation, weld size/length, penetration, position, sequence, inspection, heat-affected zone and applicable qualification records.

### AL409.15 — Audit brazed/soldered/bonded-joint evidence
Verify filler/adhesive identity, surface preparation, bondline geometry, cure/braze cycle, environmental limits, defects and qualification domain.

### AL409.16 — Audit support and boundary-condition evidence
Compare restraints, stiffness, anchorage, foundation, flexibility, imposed displacement and symmetry assumptions with actual installed conditions.

### AL409.17 — Audit geometric imperfection and tolerance evidence
Bind straightness, flatness, ovality, eccentricity, misalignment, thickness variation, weld distortion and assembly tolerance to measured or justified inputs.

### AL409.18 — Audit residual-stress and manufacturing-history evidence
Consume AL-407 and process records for welding, forming, machining, heat treatment, peening and repair; preserve unknown or unmeasured residual fields.

### AL409.19 — Audit load history and operating envelope
Bind static, cyclic, transient, impact, thermal, pressure, vibration, seismic, handling, proof and abnormal loads with chronology and uncertainty.

### AL409.20 — Audit load redistribution and alternate-path claims
Check evidence that alternate paths, redundancy, ductility, redistribution and load sharing are supported for the exact configuration and damage state.

### AL409.21 — Audit local instability evidence
Verify scope of plate, shell, web, flange, stiffener, fastener and local crippling/buckling claims, including imperfections and boundary conditions.

### AL409.22 — Audit member/global stability evidence
Verify column, lateral-torsional, frame-sway, shell and global instability evidence is scoped to the structure, restraint, length and load combination.

### AL409.23 — Audit nonlinear response and second-order assumptions
Check geometric/material/contact nonlinearity declarations, large displacement effects, P-delta/P-small-delta assumptions and load-path state transitions.

### AL409.24 — Audit deformation and serviceability evidence
Bind displacement, rotation, strain, settlement, vibration and clearance claims to measurement/model frame, reference state, tolerance and functional requirement.

### AL409.25 — Audit connection slip, opening and separation evidence
Preserve whether interfaces stick, slip, open, crush, bear, debond or lose preload; prevent a single linearized stiffness from representing all states.

### AL409.26 — Audit failure-mode coverage claims
Check whether declared limit states and plausible structural failure modes are enumerated by the authorized design basis; do not discover or rank causes.

### AL409.27 — Audit model identity and intended-use match
Pin solver, version, model file, mesh, element formulations, material cards, contacts, scripts, settings, intended use and exact configuration fingerprint.

### AL409.28 — Audit model idealization and discretization evidence
Check representation of members, shells, solids, joints, offsets, eccentricities, welds, fasteners, mesh convergence and omitted features.

### AL409.29 — Audit input pedigree and parameter traceability
Bind loads, material properties, geometry, connection stiffness, imperfections, residual stress, damping and boundary data to authoritative sources and epochs.

### AL409.30 — Audit verification/validation evidence ownership
Consume AL-406/AL-200/AL-272 and external test-owner receipts; distinguish code verification, solution verification, validation and calibration.

### AL409.31 — Audit experimental correlation and measurement comparability
Check specimen/structure identity, sensor placement, calibration, coordinate registration, load protocol, environmental state, uncertainty and model-to-test observables.

### AL409.32 — Audit sensitivity, uncertainty and robustness evidence
Verify parameter ranges, correlation, uncertainty propagation, sensitivity coverage, numerical stability and robustness of the reported conclusion.

### AL409.33 — Audit structural change and damage-state applicability
Bind holes, repairs, reinforcement, corrosion loss, cracks, loosened fasteners, replaced members and temporary supports to the assessed configuration.

### AL409.34 — Audit construction/assembly sequence effects
Preserve erection order, temporary bracing, lifting, jacking, prestress, fit-up and staged loading where they alter stress or stability state.

### AL409.35 — Audit claim-to-evidence traceability and conflicts
Map every capacity/load-path/redistribution/stability/deformation claim to source evidence, scope, revision, assumptions, conflicts and gaps.

### AL409.36 — Emit bounded structural evidence dossier
Produce read-only per-claim/per-region verdicts, unverified paths, unresolved interfaces, model/test limits, evidence gaps and authority routing.

## 8. Invariants INV409-01–INV409-44

01. **INV409-01:** Exact physical asset, assembly, serial/lot and assessed configuration are pinned; a generic product family is not a substitute.
02. **INV409-02:** Assessment boundary includes every relevant interface, support, foundation and attached mass/action crossing the boundary.
03. **INV409-03:** As-designed, as-built and as-maintained states remain distinct and revision-bound.
04. **INV409-04:** Load-bearing function is supported by authoritative design/function evidence, not inferred from labels.
05. **INV409-05:** Every load case and combination has source, revision, units, factors, directions, simultaneity and applicability.
06. **INV409-06:** Every claimed load path is represented as an explicit connected chain from action introduction to reaction/support.
07. **INV409-07:** An omitted, disconnected or unresolved interface cannot be silently treated as a valid load path.
08. **INV409-08:** Applied actions, reactions and inertia are checked for evidence-backed equilibrium closure within stated tolerances.
09. **INV409-09:** Member-force and stress values retain model, element/section, coordinate, result step, units and extraction provenance.
10. **INV409-10:** Section properties and local geometry match the exact configuration or carry explicit deviation/uncertainty.
11. **INV409-11:** Stress concentration claims identify the relevant notch, hole, thread, weld toe/root or transition and local resolution limits.
12. **INV409-12:** Contact assumptions preserve gap, friction, preload, separation, sliding and contact-state applicability.
13. **INV409-13:** Connection types remain distinct; evidence for one joint family is not silently transferred to another.
14. **INV409-14:** Bolted-joint claims preserve fastener identity, preload method, engagement, bearing/slip assumptions and installation evidence.
15. **INV409-15:** Welded-joint claims preserve procedure, geometry, material, process, sequence, inspection and qualification scope.
16. **INV409-16:** Brazed, soldered and adhesive claims preserve filler/adhesive, preparation, process cycle, bondline and environmental qualification.
17. **INV409-17:** Support and boundary conditions are tied to installed restraint/anchorage stiffness and actual interface conditions.
18. **INV409-18:** Geometric imperfections and manufacturing tolerances are measured, justified, or explicitly unknown.
19. **INV409-19:** Residual stress is not assumed zero merely because no measurement or process record is available.
20. **INV409-20:** Load histories preserve magnitude, direction, sequence, duration, cycle spectrum, transients and abnormal events.
21. **INV409-21:** Redundancy and alternate load paths require evidence for continuity, stiffness, strength, ductility and damage state.
22. **INV409-22:** Local instability evidence is scoped to plate/shell/member geometry, imperfections, restraint and loading.
23. **INV409-23:** Global stability evidence is scoped to frame/system boundary, support conditions, member lengths and relevant modes.
24. **INV409-24:** Linear assumptions cannot be used to conceal material, geometric, contact or boundary-state nonlinearity.
25. **INV409-25:** Deformation/serviceability claims identify reference state, coordinate frame, measurement/model method and acceptance source.
26. **INV409-26:** Connection slip/opening/separation/debonding states are not collapsed into a single invariant stiffness without justification.
27. **INV409-27:** Failure-mode coverage is tied to an authorized design basis; AL-409 does not claim exhaustive discovery of failure modes.
28. **INV409-28:** Structural model identity, software/version, inputs, scripts, mesh and configuration fingerprint are immutable and traceable.
29. **INV409-29:** Model idealizations and discretization omissions are explicit and assessed against intended use.
30. **INV409-30:** Every critical input has pedigree, units, revision, spatial/temporal scope and source owner.
31. **INV409-31:** Verification, validation, calibration and experimental correlation remain distinct evidence classes.
32. **INV409-32:** Experimental correlation is only transferable within justified specimen, scale, boundary, loading, sensor and material-state similarity.
33. **INV409-33:** Measurement uncertainty and model uncertainty remain distinct and are not double-counted or silently discarded.
34. **INV409-34:** Sensitivity results preserve parameter ranges, dependencies, correlation and output claim; one-factor sweeps do not prove global robustness.
35. **INV409-35:** Repairs, damage, corrosion, reinforcement, loosened joints and configuration changes invalidate affected prior claims until re-evaluated.
36. **INV409-36:** Construction/assembly sequence and temporary conditions remain represented where they affect the structural state.
37. **INV409-37:** Each structural claim links to supporting and contradicting evidence, assumptions, exclusions and evidence gaps.
38. **INV409-38:** Unknown, unverified, not applicable, not modelled and failed are distinct epistemic states.
39. **INV409-39:** Absence of a reported stress concentration is not evidence that local concentration is absent.
40. **INV409-40:** A converged numerical solution is not proof of correct model, correct inputs or structural adequacy.
41. **INV409-41:** A successful test is not transferable to a different configuration without a bounded similarity argument.
42. **INV409-42:** Nominal drawing geometry is not substituted for measured geometry where deviations matter to the claim.
43. **INV409-43:** Load sharing cannot be inferred solely from equal geometry or equal nominal stiffness.
44. **INV409-44:** Residual capacity, allowable load, safety factor and failure probability are not calculated or declared by AL-409.
45. **INV409-45:** All verdicts are read-only evidence judgments and do not release holds, approve design, accept risk or authorize operation.
46. **INV409-46:** Historical assessments remain immutable; new evidence creates a new assessment epoch and preserves prior conclusions.

## 9. Transient read-only projections

1. **`StructureConfigurationProjection`** — Exact asset/configuration baseline, member graph, interfaces, material regions and validity interval.
2. **`BoundaryAndInterfaceProjection`** — Assessment boundary, external interfaces, supports, foundations, attached masses and unresolved boundary crossings.
3. **`LoadCaseEvidenceProjection`** — Load cases, combinations, source revisions, action vectors, simultaneity, factors and exposure chronology.
4. **`LoadPathGraphProjection`** — Action-to-member-to-joint-to-support paths, continuity evidence, alternate paths and unresolved links.
5. **`MemberResponseEvidenceProjection`** — Member forces, stress/strain/deformation observations, section properties and coordinate/result provenance.
6. **`ConnectionStateProjection`** — Joint family, geometry, materials, preload/process evidence, contact state, inspection and qualification scope.
7. **`StabilityAndImperfectionProjection`** — Local/global instability claims, imperfections, restraints, geometric deviations and model scope.
8. **`StructuralModelCredibilityProjection`** — Model identity, idealizations, input pedigree, verification/validation receipts, calibration and uncertainty.
9. **`ExperimentCorrelationProjection`** — Test article, sensor/metrology, boundary/load protocol, observed responses, uncertainty and correlation scope.
10. **`ClaimEvidenceIntegrityProjection`** — Per-claim support/conflict/gap graph, applicability envelope, verdict, source epoch and authority routing.

Projections are materialized only for an assessment epoch, never become a second source of truth, and preserve source identifiers, revisions, timestamps, uncertainty and authority.

## 10. Verdict vocabulary

- `STRUCTURAL_EVIDENCE_CONTINUITY_SUPPORTED_WITHIN_SCOPE` — all critical evidence obligations for the stated claim and envelope are supported.
- `STRUCTURAL_EVIDENCE_CONTINUITY_CONDITIONAL` — the claim is bounded by named, non-critical or explicitly accepted evidence limitations; no authority decision is implied.
- `STRUCTURAL_EVIDENCE_CONTINUITY_NOT_SUPPORTED` — one or more critical identity, boundary, load, connection, model or evidence links are absent or contradictory.
- `STRUCTURE_IDENTITY_UNRESOLVED` — exact physical structure/configuration cannot be pinned.
- `STRUCTURAL_BOUNDARY_INCOMPLETE` — relevant interface, support, foundation or attached action is omitted/unresolved.
- `LOAD_PATH_CONTINUITY_UNSUPPORTED` — claimed action-to-reaction path contains an unsupported link.
- `LOAD_DISTRIBUTION_BASIS_INCOMPLETE` — quantitative sharing lacks stiffness/connection/boundary evidence.
- `STRUCTURAL_MODEL_PROVENANCE_INCOMPLETE` — exact model or input lineage cannot be reconstructed.
- `MODEL_CONFIGURATION_MISMATCH` — model does not represent the assessed configuration epoch.
- `MODEL_IDEALIZATION_OUT_OF_SCOPE` — idealization does not support the intended local/system claim.
- `STRUCTURAL_INPUT_PROVENANCE_INCOMPLETE` — one or more critical inputs lack authoritative source, revision or scope.
- `BOUNDARY_CONDITION_UNSUPPORTED` — restraint/support assumption lacks physical evidence.
- `CONNECTION_QUALIFICATION_OUT_OF_SCOPE` — joint evidence does not cover the assessed process/environment/configuration.
- `STABILITY_EVIDENCE_INCOMPLETE` — required local/global instability evidence is missing or out of domain.
- `STRUCTURAL_RESULT_UNCERTAINTY_INCOMPLETE` — uncertainty or robustness evidence is inadequate for the claim.
- `EXPERIMENT_REGISTRATION_UNRESOLVED` — test measurements cannot be mapped to model/structure coordinates.
- `MODEL_TEST_CORRELATION_INCOMPLETE` — compared quantities or test conditions are not commensurate.
- `EXPERIMENT_TRANSFER_UNSUPPORTED` — test article similarity does not justify transfer to target structure.
- `CLAIM_EVIDENCE_TRACEABILITY_INCOMPLETE` — claim lacks explicit support/conflict/gap mapping.
- `ABSTAIN_REQUIRED` — evidence cannot warrant the requested structural claim.
- `FAIL_AUTHORITY_BOUNDARY` — AL-409 attempts design approval, capacity declaration, risk acceptance, release or operation authorization.
- `NOT_ASSESSABLE` — subject, boundary or evidence is too incomplete to issue a scoped audit result.

Verdicts describe evidence integrity only. They are not pass/fail design checks, code compliance decisions, safety certifications, allowable-load determinations or operational dispositions.

## 11. Research dossier 108

Research grounding is recorded separately in `docs/sources/108_STRUCTURAL_INTEGRITY_LOAD_PATH_CONNECTION_STABILITY_AND_MODEL_TEST_CREDIBILITY.md`. It includes NASA-STD-7009B and NASA-HDBK-7009B (2026), NASA-STD-5001B with Change 3, ISO 2394:2015, and JRC Eurocode stability worked examples. Each reference is scope-bounded; none is silently universalized.

## 12. Acceptance criteria

1. Exact structure, configuration, material state and assessment epoch are pinned.
2. Boundary and all relevant interfaces/supports are explicit.
3. Load cases and combinations are sourced and scope-bounded.
4. Load-path continuity and quantitative load-sharing claims are separately evidenced.
5. Member response, local geometry and connection state have traceable provenance.
6. Local/global stability and deformation claims retain imperfections, restraints and regime assumptions.
7. Residual state and load history are not silently replaced by nominal or zero values.
8. Model identity, idealizations, inputs, verification, validation and intended-use domain are explicit.
9. Experimental correlation uses comparable observables and traceable measurement uncertainty.
10. Changes and damage invalidate affected evidence claims until reconciled.
11. Per-claim limitations, contradictions, unknowns and authority routing are preserved.
12. No solver, structural sizing, failure prediction, acceptance or operation authorization is implemented or claimed.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
