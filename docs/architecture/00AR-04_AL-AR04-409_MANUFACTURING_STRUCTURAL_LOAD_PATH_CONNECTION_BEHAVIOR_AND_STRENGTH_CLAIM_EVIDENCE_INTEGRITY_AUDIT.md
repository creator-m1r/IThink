# AL-AR04-409 — Manufacturing Structural Load-Path, Connection-Behavior & Strength-Claim Evidence Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-408 · **Research dossier:** 108 · **Validation plan:** EXP-322 (84 scenarios)  
**Maturity:** L1 specification only. No FEA solver, structural optimizer, stress calculator, connection-design engine, buckling solver, safety-factor selector, structural certification or operational release is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-409 is a read-only engineering-evidence integrity audit of a **specific manufactured structural configuration and its claimed load paths, interfaces, stiffness/strength response and verification evidence**.

Central question:

> For this exact product baseline, as-built geometry, material state, connection configuration, load cases and boundary conditions, do the engineering records establish a physically coherent load path; do the structural model and its idealizations represent the load-bearing interfaces and relevant failure modes for the declared intended use; and are the resulting strength, stiffness, stability and deformation claims supported by verification, validation, uncertainty and physical test evidence?

The audit joins design intent, product configuration, as-built state, connection details, load derivation, structural model manifests, constraints, reactions, equilibrium, mesh/model convergence receipts, independent checks, physical tests and decision authority.

AL-409 does **not** construct or solve an FE model; derive loads; calculate stresses, strains, deflections, buckling loads, joint capacity or safety factors; select material allowables; optimize topology; determine failure mechanisms; perform fatigue/fracture analysis; accept a design; certify structural integrity; or authorize manufacture/use.

## 2. Architectural gap and non-duplication

Repository inspection established these existing owners:
- **AL-140** — general physical reasoning, physical quantities/laws, dynamic systems, model inputs, initial/boundary conditions and prediction.
- **AL-136** — interdisciplinary physical modelling, dimensional analysis, conservation laws, model families and structural analogy.
- **AL-215 / AL-327** — causal mediation, mechanism reconstruction, causal discovery and counterfactual governance.
- **AL-200 / AL-272-44** — scientific models, simulation, verification/validation and experiment calibration.
- **AL-406** — manufacturing-specific physical-model applicability and transformation evidence.
- **AL-404 / AL-405** — engineering configuration baselines, process plans, resource feasibility and execution readiness.
- **AL-407 / AL-408** — material-state/property continuity and NDT damage-indication/inspection evidence.
- **AL-114 / AL-186 / AL-400 / AL-401** — metrology, uncertainty and measurement/conformity applicability.
- **AL-386** — evidence-to-decision authority and risk acceptance.

AL-409 owns neither physical laws nor solver correctness in general. It owns a domain-specific assurance integration: **whether structural engineering claims are traceably tied to the exact manufactured configuration and load-bearing interfaces, whether the stated load path is represented in the model, whether connection idealizations and constraints are justified, and whether evidence supports the intended structural use.**

### Explicit owner boundaries

| Owner | Canonical responsibility | AL-409 boundary |
|---|---|---|
| AL-140 | Physical quantities, laws, dynamics, physical reasoning | Consumes owner-issued physical model and condition contracts; no mechanics solver |
| AL-136 | Cross-domain physical modelling and dimensional/structural analogy | Consumes physical-model validity; no new general model builder |
| AL-200 / AL-272-44 | Computational model construction, V&V, calibration and simulation | Consumes solver/model V&V receipts; audits structural-use binding, not generic V&V |
| AL-406 | Manufacturing model applicability and transformation evidence | Consumes model-domain and process/feature bindings; no duplicate model applicability engine |
| AL-404 | Product baseline, revision and engineering release concordance | Consumes exact released configuration |
| AL-405 | Manufacturing plan, resources and execution readiness | Consumes operation/setup/process plan |
| AL-407 | Material-state and property evidence continuity | Consumes actual material/property state; no material-property inference |
| AL-408 | Inspection indication, NDT capability and damage progression evidence | Consumes inspection findings; no damage detection or fracture analysis |
| AL-114 / AL-186 / AL-400 / AL-401 | Measurement, uncertainty, applicability and conformity | Consumes measurement and uncertainty receipts |
| AL-386 | Risk acceptance, decision and authority | Remains decision/approval owner; AL-409 cannot certify or authorize |

## 3. Core distinctions

1. **Design intent vs released configuration:** drawings and CAD intent are not proof of the manufactured object.
2. **Nominal geometry vs as-built geometry:** dimensional deviations can change stiffness, eccentricity, fit, contact and load distribution.
3. **Part geometry vs assembled geometry:** interfaces, clearances, preload and assembly sequence alter structural behavior.
4. **External load vs internal load path:** an applied force does not establish how the structure carries it.
5. **Global equilibrium vs local load-path correctness:** a balanced model may still have physically incorrect local transfer.
6. **Load path vs force-flow visualization:** a plot is not evidence unless its model, assumptions and quantities are traceable.
7. **Primary vs secondary structure:** classification must come from the controlled engineering context, not inferred from appearance.
8. **Load case vs load combination:** concurrent loads, sequence and correlation cannot be silently collapsed.
9. **Limit load vs ultimate load:** distinct requirement concepts; factors and definitions are owner/jurisdiction specific.
10. **Service load vs proof/qualification/test load:** the test environment may exceed service loads and can itself be critical.
11. **Static vs dynamic loading:** static equivalence does not prove dynamic response.
12. **Quasi-static vs transient response:** rate, inertia and temporal boundary conditions matter.
13. **Deterministic load vs spectrum/distribution:** one nominal vector does not represent uncertain or variable service loading.
14. **Load magnitude vs load direction/point of application:** orientation, eccentricity and spatial distribution matter.
15. **Boundary condition vs physical support:** mathematical constraints are idealizations, not physical fixtures by themselves.
16. **Constraint completeness vs overconstraint:** missing rigid modes and artificial grounding are different defects.
17. **Reaction equilibrium vs realistic support behavior:** correct force balance does not prove contact/support stiffness is realistic.
18. **Bonded connection vs bolted/welded/contact interface:** distinct mechanics and failure modes.
19. **Connection nominal geometry vs realized assembly:** gaps, fit, torque/preload, weld profile and adhesive thickness are evidence-bearing.
20. **Joint stiffness vs joint strength:** adequate strength does not prove correct stiffness or load sharing.
21. **Fastener strength vs bearing/tear-out/net-section capacity:** failure modes are not interchangeable.
22. **Weld throat vs weld toe/root geometry:** nominal weld size does not establish local stress or quality.
23. **Adhesive nominal strength vs bondline performance:** surface preparation, cure, thickness, environment and peel/shear state matter.
24. **Contact existence vs contact state:** open, closed, slipping, sticking and separation are distinct regimes.
25. **Friction coefficient vs validated friction behavior:** a catalog value is not a verified interface law for every condition.
26. **Composite laminate vs isotropic material:** directionality, layup, interlaminar response and manufacturing defects matter.
27. **Material grade vs actual property state:** AL-407 evidence, temperature, direction, processing and lot matter.
28. **Stiffness vs strength:** deformation response and failure resistance are separate claims.
29. **Stress vs strain vs displacement:** related but not interchangeable outputs.
30. **Peak singular stress vs converged structural quantity:** a mesh-dependent singular peak may not be a meaningful design measure.
31. **Mesh density vs solution convergence:** element count alone is not proof of convergence.
32. **Numerical verification vs physical validation:** correct solution of equations is not proof equations represent the real structure.
33. **Code verification vs model verification:** solver implementation correctness and analyst model construction checks differ.
34. **Model correlation vs validation:** parameter tuning to one test does not establish independent predictive validity.
35. **Component validation vs system validation:** local evidence does not automatically transfer to assembled structure.
36. **Subcomponent test vs full configuration:** boundary and interface similarity must be justified.
37. **Analytical hand check vs full model:** independent simplified calculation is a check, not universal substitute.
38. **Model simplification vs omitted load path:** reduction is acceptable only if its effect on intended outputs is bounded.
39. **Nominal vs worst-case tolerance stack:** fit and eccentricity can be configuration-dependent.
40. **Linear vs nonlinear response:** contact, plasticity, geometric changes and material behavior can invalidate linear assumptions.
41. **Elastic vs plastic deformation:** permanent deformation and residual state must not be hidden in elastic claims.
42. **Buckling eigenvalue vs imperfection-sensitive capacity:** ideal eigenvalue is not automatically usable design resistance.
43. **Local vs global buckling:** different modes and spatial scales require explicit coverage.
44. **Strength margin vs accepted risk:** calculated margin does not itself authorize a product or use.
45. **Structural test pass vs proof of every load case:** test coverage and similarity are bounded.
46. **Test instrumentation reading vs true structural response:** sensor location, calibration, bandwidth and uncertainty matter.
47. **Measured response vs model response:** coordinate, filtering, timing, boundary and uncertainty must align.
48. **Residual stress vs applied load:** process-induced state may change local response and must be represented or bounded.
49. **Manufacturing defect vs structural consequence:** defect existence and structural significance are separate owner questions.
50. **Damage tolerance vs pristine strength:** prior AL-408 evidence and damage assumptions remain explicit.
51. **Model result vs engineering disposition:** the result is evidence, not a decision.
52. **Unknown vs zero vs negligible:** missing load, stiffness or uncertainty is not zero.
53. **Not applicable vs not assessed:** explicit scope exclusion differs from missing analysis.
54. **Configuration identity vs revision label:** exact effectivity and as-built serial/lot lineage matter.
55. **Structural claim vs evidence dossier:** narrative assertion is not a traceable verification chain.

## 4. Formal audit contracts

### 4.1 Structural configuration identity (SCI)
`SCI = (product_id, released_baseline_ref, serial_or_lot_scope, as_built_geometry_ref, material_state_refs, assembly_revision, connection_schedule_ref, process_history_refs, effectivity, coordinate_frames, source_epochs, provenance)`

### 4.2 Structural intended-use claim (SIUC)
`SIUC = (claim_id, intended_use, structure_or_subassembly_ref, required_functions, load_cases_ref, load_combinations_ref, response_quantities, failure_modes_in_scope, allowable_source_refs, required_margins, service_life_scope, environment_scope, authority_scope, validity_interval, provenance)`

### 4.3 Load-case and load-derivation record (LDR)
`LDR = (load_case_id, source_event_or_requirement, force_moment_pressure_temperature_acceleration_fields, direction_and_application_regions, time_history_or_spectrum, combination_rule, correlation_assumptions, uncertainty, derivation_method, configuration_scope, boundary_context, approval_ref, source_epoch, provenance)`

### 4.4 Load-path and interface representation (LPIR)
`LPIR = (path_id, source_region, destination_region, intermediate_members, interfaces, connection_models, contact_states, transfer_quantities, coordinate_frames, model_elements_or_substructures, physical_evidence_refs, omitted_path_assumptions, uncertainty, owner_receipts)`

### 4.5 Structural model manifest (SMM)
`SMM = (model_id, model_revision, intended_use, geometry_source, idealizations, element_or_submodel_types, material_law_refs, joint_and_contact_models, constraints, loads, solver_and_version, solution_controls, mesh_revision, nonlinear_controls, convergence_records, model_verification_receipts, validation_receipts, uncertainty, source_epochs, provenance)`

### 4.6 Structural test/measurement record (STMR)
`STMR = (test_id, article_identity, configuration_similarity, test_requirement, fixture_and_boundary_conditions, load_application, instrumentation, calibration_refs, sensor_locations, sampling_and_bandwidth, environment, measured_response, uncertainty, raw_data, processing, acceptance_criteria_ref, deviations, provenance)`

### 4.7 Structural claim evidence dossier (SCED)
`SCED = (dossier_id, SIUC_ref, SCI_ref, LDR_refs, LPIR_refs, SMM_refs, STMR_refs, material_and_damage_owner_receipts, analytical_checks, discrepancy_records, applicability_limits, evidence_gaps, contradictions, verdicts, authority_scope, provenance)`

These are typed logical contracts and transient audit projections, not a new CAD, PLM, solver, test-data, materials, QMS or certification database.

## 5. End-to-end audit lifecycle

1. Pin exact structural claim, intended use, required response quantities, failure modes, service life and authority.
2. Resolve product baseline and effectivity through AL-404; resolve actual process/setup through AL-405.
3. Resolve as-built geometry, serial/lot, assembly state and coordinate frames; do not substitute nominal CAD for physical configuration.
4. Consume AL-407 material-state and property evidence for exact regions, directions, temperatures and processing conditions.
5. Consume AL-408 inspection/damage findings; preserve detected, undetected, uncertain and uninspected regions.
6. Resolve load sources, derivation, directions, points/areas of application, time histories, spectra, simultaneous combinations and uncertainties.
7. Separate service, proof, qualification, test, handling, transport, installation and abnormal loads.
8. Check that load combinations preserve justified concurrency, phasing, correlation and sequence; do not sum incompatible maxima or omit concurrent effects without rationale.
9. Resolve supports, constraints, fixtures, contacts, clearances, friction, preload, fastener and weld/adhesive interfaces.
10. Build an explicit candidate load-path graph from load introduction to supports/reactions, including branches, interfaces and alternate paths.
11. Compare claimed load paths with geometry, drawings, assembly records, physical test evidence and model connectivity.
12. Identify disconnected members, artificial grounding, duplicate constraints, unintended rigid links, missing contacts and unrepresented interfaces.
13. Check model idealizations against intended outputs: beam/shell/solid, rigid/flexible, bonded/sliding/contact, symmetric/reduced, linear/nonlinear.
14. Verify that element/submodel resolution is adequate for the claimed response and failure mode; do not equate visual detail with physical adequacy.
15. Pin material laws, directional properties, temperature dependence, plasticity, creep, composite orientation and state history to AL-407 evidence.
16. Check geometry, units, coordinate frames, element normals, section properties, thicknesses, offsets, eccentricities and connection details.
17. Check boundary condition derivation and physical representation; identify unsupported fixed supports, overconstraints, missing rigid modes and fixture mismatch.
18. Check load and reaction balance at appropriate global/substructure boundaries; equilibrium is necessary but not sufficient.
19. Consume solver/code verification and numerical convergence receipts from AL-200/AL-272-44; do not run the solver.
20. Check mesh refinement, element formulation, contact convergence, nonlinear iteration and output quantity convergence for the intended claim.
21. Distinguish singular/non-convergent local peaks from physically meaningful averaged, structural or fracture parameters; require owner rationale.
22. Compare independent analytical/hand calculations or benchmark solutions where applicable, preserving differences and limits.
23. Check sensitivity to load, boundary, stiffness, connection, material, geometry and imperfection assumptions.
24. Check that model reduction, omitted details and submodel boundaries do not suppress a critical load path or response.
25. Bind predicted displacement, strain, stress, reaction, mode shape, buckling and margin quantities to exact locations, frames, units and definitions.
26. Check test article identity, configuration similarity, fixtures, load introduction, instrumentation locations, calibration, bandwidth and data processing.
27. Compare predictions and observations at commensurate locations, directions, time/frequency ranges and spatial/temporal support.
28. Preserve measurement uncertainty, model discrepancy, parameter uncertainty, numerical error and repeatability as separate contributors.
29. Separate calibration data from independent validation data; do not treat fitted agreement as independent validation.
30. Verify hierarchy of evidence: coupon/material, joint, element, subassembly, component and full assembly; document transfer assumptions.
31. Check that the tested configuration and loading actually exercise the critical load paths and response modes asserted by the claim.
32. Check failure-mode coverage: yielding, rupture, local/global buckling, bearing, tear-out, fastener failure, weld/adhesive failure, contact loss and other declared modes.
33. Consume damage/fatigue/fracture owner receipts; AL-409 does not duplicate damage-tolerance analysis.
34. Audit claimed strength factors/margins against approved criteria and allowables without selecting factors or accepting risk.
35. Identify stale baselines, load changes, geometry/connection changes, material substitutions, repair or inspection findings that invalidate previous evidence.
36. Produce a read-only, per-claim/per-load-case structural evidence dossier with explicit conditionality, unknowns and authority boundary.

## 6. Algorithms AL409.01–AL409.36

### AL409.01 — Pin structural intended use and claim
Resolve exact product/subassembly, structural function, response quantities, failure modes, service life, environment and decision context.

### AL409.02 — Resolve released configuration and effectivity
Consume AL-404 baseline, revision, effectivity and change history; reject unresolved configuration labels.

### AL409.03 — Bind as-built geometry and assembly identity
Resolve serial/lot, measured geometry, assembly revision, interface state and coordinate frames; keep nominal/as-built differences explicit.

### AL409.04 — Bind material state and property evidence
Consume AL-407 evidence for exact material region, orientation, heat treatment, process state, temperature and property method.

### AL409.05 — Bind damage and inspection evidence
Consume AL-408 indications, non-detections, coverage limits, repair history and unresolved damage states.

### AL409.06 — Resolve structural requirements and failure-mode scope
Pin required strength, stiffness, deformation, stability, service-life and verification claims with owner-issued criteria.

### AL409.07 — Resolve load sources and derivation provenance
Trace each load to requirement, measured event, operating scenario, simulation or owner-issued load model; retain derivation assumptions.

### AL409.08 — Normalize load vectors, fields and coordinate frames
Check units, signs, directions, application points/areas, frames, distributed fields and transformation provenance.

### AL409.09 — Verify load combinations and concurrency
Check simultaneity, phasing, correlation, sequence and combination rules; preserve non-combinable or unknown relationships.

### AL409.10 — Separate service, proof, qualification and test loads
Keep load purpose, severity, duration, repetition and acceptance criterion distinct.

### AL409.11 — Construct candidate structural load-path graph
Represent load introduction, members, joints, interfaces, supports and reaction paths; preserve parallel and alternate paths.

### AL409.12 — Verify load-path continuity against configuration
Check that every asserted transfer edge exists in released/as-built geometry and assembly evidence.

### AL409.13 — Verify connection and joint idealization
Audit bolt, weld, adhesive, bearing, interference, bonded, pinned, sliding and contact representations against physical details.

### AL409.14 — Verify support, fixture and boundary-condition evidence
Bind model constraints to actual support/fixture behavior, stiffness, contact and test configuration.

### AL409.15 — Detect disconnected, overconstrained and artificially grounded regions
Consume model topology/check receipts and flag unsupported constraints, rigid links, missing degrees of freedom and reaction anomalies.

### AL409.16 — Verify member, section and interface property concordance
Check section dimensions, thickness, offsets, eccentricities, weld/fastener geometry, layup and as-built deviations.

### AL409.17 — Verify model idealization applicability
Audit beam/shell/solid, rigid/flexible, linear/nonlinear, symmetry, submodel and homogenization assumptions for the intended response.

### AL409.18 — Verify material constitutive and directional applicability
Check temperature, rate, anisotropy, plasticity, composite direction, residual state and AL-407 property scope.

### AL409.19 — Verify global and local equilibrium evidence
Check force/moment balance and reactions at declared boundaries; do not treat balance alone as validation.

### AL409.20 — Verify mesh and numerical convergence receipts
Consume solver-owner evidence for mesh refinement, element formulation, contact and nonlinear convergence; no solver execution.

### AL409.21 — Verify stress/strain/displacement quantity semantics
Bind each reported output to location, integration/averaging method, frame, units and intended engineering use.

### AL409.22 — Audit singularities and local peak interpretation
Distinguish mathematical singularity, mesh-sensitive peak, structural stress and physically meaningful local quantity.

### AL409.23 — Verify independent analytical/benchmark checks
Check applicability and independence of hand calculations, closed-form solutions, benchmark models and alternative formulations.

### AL409.24 — Verify model sensitivity and idealization uncertainty
Audit sensitivity to loads, supports, joints, geometry, material, mesh, imperfections and omitted physics.

### AL409.25 — Verify buckling and stability claim scope
Check imperfection, boundary, mode interaction, nonlinear/post-buckling and knockdown evidence from authorized owners; no buckling solution.

### AL409.26 — Verify connection-specific failure-mode coverage
Check bearing, tear-out, net-section, fastener tension/shear, weld throat/toe/root, adhesive peel/shear and contact failure evidence.

### AL409.27 — Verify structural test article/configuration similarity
Compare test article baseline, as-built geometry, materials, connections, fixtures, boundary conditions and mass/stiffness distribution.

### AL409.28 — Verify instrumentation and measured-response evidence
Bind sensor type/location/orientation, calibration, range, bandwidth, sampling, filtering and uncertainty to test claims.

### AL409.29 — Verify prediction-to-test comparison commensurability
Align coordinate frames, locations, load histories, frequencies, response quantities, filtering and uncertainty before comparing.

### AL409.30 — Separate calibration from independent validation
Identify parameter-fitting datasets, holdout/independent tests, repeated use and leakage; preserve model discrepancy.

### AL409.31 — Verify hierarchical evidence transfer
Check transfer from coupon/material to joint, element, subassembly, component and assembly, with explicit similarity and limitations.

### AL409.32 — Verify claimed load-path excitation and failure-mode coverage
Check whether tests/analyses actually exercise critical paths, interfaces and response modes; identify untested branches.

### AL409.33 — Verify approved margin/factor provenance
Trace allowables, design/test factors and margin calculations to approved owner-issued rules and exact configuration; do not choose values or accept risk.

### AL409.34 — Detect configuration/load/evidence change impact
Identify changes to geometry, material, joint, process, load, support, environment, damage and model revision that stale prior conclusions.

### AL409.35 — Build per-claim structural evidence matrix
Join configuration, loads, paths, interfaces, model assumptions, numerical checks, test evidence, uncertainty, discrepancies and owner receipts.

### AL409.36 — Emit bounded structural evidence integrity verdict
Return supported/conditional/not-supported/not-assessable findings per claim and load case; never certify, approve or authorize.

## 7. Invariants INV409-01–INV409-44

- **INV409-01:** Every structural claim pins intended use, product configuration, service scope and authority.
- **INV409-02:** Released baseline and as-built configuration remain distinct and traceable.
- **INV409-03:** Serial/lot, geometry, assembly and coordinate-frame identities are explicit.
- **INV409-04:** Material properties are bound to actual material state, region, orientation and temperature.
- **INV409-05:** Damage/inspection evidence and its coverage limitations remain attached to structural claims.
- **INV409-06:** Failure modes and response quantities are explicit; no generic “strength” claim.
- **INV409-07:** Every load has a source, derivation, version, frame, units and provenance.
- **INV409-08:** Load direction, application region and time/spectral support are explicit.
- **INV409-09:** Concurrent load combinations retain correlation and phasing assumptions.
- **INV409-10:** Service, proof, qualification and test loads are never silently conflated.
- **INV409-11:** Every asserted load path identifies load introduction, members, interfaces and reactions.
- **INV409-12:** Load-path edges must correspond to the actual released/as-built configuration.
- **INV409-13:** Parallel and alternate paths are preserved; no unsupported single-path assumption.
- **INV409-14:** Connection idealization matches physical connection type and assembly state.
- **INV409-15:** Bolt preload, weld/adhesive geometry, contact and fit are not assumed without evidence.
- **INV409-16:** Support and fixture constraints are tied to physical boundary evidence.
- **INV409-17:** Artificial grounding, overconstraint and disconnected regions remain visible.
- **INV409-18:** Section properties, thickness, offsets and eccentricities match the configuration.
- **INV409-19:** Model idealization is justified for the exact response and failure mode.
- **INV409-20:** Material constitutive and directional assumptions remain within AL-407 scope.
- **INV409-21:** Global equilibrium is necessary but never sufficient proof of local load-path correctness.
- **INV409-22:** Mesh density is not substituted for convergence evidence.
- **INV409-23:** Solver/code verification is distinct from analyst model verification.
- **INV409-24:** Numerical verification is distinct from physical validation.
- **INV409-25:** Singular or mesh-dependent peak values are not accepted as physical maxima without rationale.
- **INV409-26:** Stress, strain, displacement, reaction and stiffness quantities retain separate semantics.
- **INV409-27:** Independent checks retain their own assumptions and applicability limits.
- **INV409-28:** Sensitivity and model-form uncertainty are not collapsed into measurement uncertainty.
- **INV409-29:** Linear analysis is not silently generalized to nonlinear contact/plastic/geometric behavior.
- **INV409-30:** Buckling eigenvalues are not treated as imperfection-sensitive capacity without evidence.
- **INV409-31:** Local and global stability modes are separately scoped.
- **INV409-32:** Connection failure modes are not replaced by a single nominal joint-strength claim.
- **INV409-33:** Test article identity and configuration similarity are explicit.
- **INV409-34:** Test fixture and boundary conditions are compared with the analytical model.
- **INV409-35:** Instrument calibration, placement, bandwidth and uncertainty support measured-response claims.
- **INV409-36:** Model/test comparisons use commensurate locations, frames, loads and response quantities.
- **INV409-37:** Calibration data are not represented as independent validation data.
- **INV409-38:** Component-level validation is not generalized to the full assembly without transfer evidence.
- **INV409-39:** Tests must exercise the claimed critical load paths and relevant response modes.
- **INV409-40:** Material, damage, NDT and process evidence are consumed from canonical owners.
- **INV409-41:** Margin/factor claims trace to approved rules and allowables; AL-409 does not select or accept them.
- **INV409-42:** Configuration, load, material, joint or model changes trigger impact review of dependent claims.
- **INV409-43:** AL-409 is read-only and cannot mutate CAD/PLM/solver/test/quality/operational records.
- **INV409-44:** An evidence-integrity verdict is not structural certification, design approval or authorization to manufacture/use.

## 8. Ten transient read-only projections

1. **StructuralIntendedUseAndConfigurationProjection:** intended use, released baseline, as-built geometry, serial/lot, assembly and effectivity.
2. **LoadSourceAndCombinationProjection:** load origins, derivation, frames, histories, spectra, concurrency and uncertainty.
3. **StructuralLoadPathGraphProjection:** load introduction, members, joints, interfaces, supports, branches and reactions.
4. **ConnectionAndBoundaryConditionProjection:** physical joints, preload, contact, fixtures, supports and mathematical constraints.
5. **StructuralModelManifestProjection:** model revision, idealizations, material laws, mesh, solver controls and source epochs.
6. **NumericalVerificationAndConvergenceProjection:** equilibrium, mesh refinement, solution convergence, benchmark and independent checks.
7. **StructuralResponseAndFailureModeProjection:** response quantity semantics, local/global modes, connection modes and claim coverage.
8. **StructuralTestAndInstrumentationProjection:** article similarity, fixture, loading, instrumentation, calibration, raw data and uncertainty.
9. **PredictionValidationDiscrepancyProjection:** calibration/validation separation, commensurate comparisons, uncertainty and model discrepancy.
10. **StructuralClaimEvidenceAssuranceDossierProjection:** per-claim findings, limitations, changes, owner receipts and authority boundaries.

Projections are transient/read-only; they do not create a solver database, structural model registry, certification repository or design authority.

## 9. Verdict vocabulary

**Configuration and claim**
- `STRUCTURAL_INTENDED_USE_UNRESOLVED`
- `STRUCTURAL_CLAIM_SCOPE_INCOMPLETE`
- `RELEASED_BASELINE_UNRESOLVED`
- `AS_BUILT_CONFIGURATION_UNBOUND`
- `MATERIAL_STATE_RECEIPT_MISSING`
- `DAMAGE_EVIDENCE_SCOPE_INCOMPLETE`

**Loads and load paths**
- `LOAD_SOURCE_PROVENANCE_INCOMPLETE`
- `LOAD_FRAME_OR_UNIT_MISMATCH`
- `LOAD_COMBINATION_ASSUMPTION_UNSUPPORTED`
- `LOAD_PURPOSE_CONFLATED`
- `LOAD_PATH_GRAPH_INCOMPLETE`
- `LOAD_PATH_CONFIGURATION_MISMATCH`
- `LOAD_PATH_CONTINUITY_SUPPORTED`
- `LOAD_PATH_CONTINUITY_CONDITIONAL`
- `LOAD_PATH_CONTINUITY_NOT_SUPPORTED`
- `REACTION_EQUILIBRIUM_SUPPORTED`
- `REACTION_EQUILIBRIUM_MISMATCH`

**Interfaces and model**
- `CONNECTION_IDEALIZATION_UNSUPPORTED`
- `CONNECTION_ASSEMBLY_STATE_UNRESOLVED`
- `BOUNDARY_CONDITION_PHYSICAL_BASIS_MISSING`
- `ARTIFICIAL_CONSTRAINT_OR_GROUNDING_SUSPECTED`
- `MODEL_IDEALIZATION_OUT_OF_SCOPE`
- `MATERIAL_PROPERTY_SCOPE_MISMATCH`
- `MESH_CONVERGENCE_EVIDENCE_MISSING`
- `NUMERICAL_VERIFICATION_INCOMPLETE`
- `SINGULAR_PEAK_INTERPRETATION_UNSUPPORTED`
- `INDEPENDENT_CHECK_NOT_APPLICABLE`
- `MODEL_SENSITIVITY_UNRESOLVED`

**Test and validation**
- `TEST_ARTICLE_SIMILARITY_SUPPORTED`
- `TEST_CONFIGURATION_MISMATCH`
- `TEST_BOUNDARY_CONDITION_MISMATCH`
- `INSTRUMENTATION_EVIDENCE_INCOMPLETE`
- `PREDICTION_TEST_COMPARISON_INCOMMENSURATE`
- `CALIBRATION_VALIDATION_CONFLATED`
- `HIERARCHICAL_VALIDATION_TRANSFER_UNSUPPORTED`
- `CRITICAL_LOAD_PATH_NOT_EXERCISED`
- `FAILURE_MODE_COVERAGE_INCOMPLETE`
- `MODEL_DISCREPANCY_UNRESOLVED`

**Margin, change and final assurance**
- `MARGIN_RULE_PROVENANCE_INCOMPLETE`
- `STRUCTURAL_EVIDENCE_CHANGE_IMPACT_REQUIRED`
- `STRUCTURAL_CLAIM_SUPPORTED_WITHIN_SCOPE`
- `STRUCTURAL_CLAIM_CONDITIONAL`
- `STRUCTURAL_CLAIM_NOT_SUPPORTED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence-integrity findings only. They are not design acceptance, strength certification, safety approval, release or authorization to manufacture/use.

## 10. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED if the intended use or configuration is unresolved; loads lack source/combination provenance; critical load path or interface cannot be identified; support/fixture conditions are unknown; as-built geometry or material state is unbound; model convergence/verification evidence is absent for the intended quantity; test/model comparisons are incommensurate; calibration and validation are conflated; the test does not exercise the claimed path; failure-mode coverage is incomplete; or the requested conclusion requires solver execution, stress/strength calculation, design approval or risk acceptance.

## 11. Research-grounded principles and limitations

- ASME V&V 10-2019 (reaffirmed 2025) provides a framework and common language for verification, validation and uncertainty quantification in computational solid mechanics. AL-409 consumes such evidence but does not implement a general VVUQ process.
- NASA-STD-5001B with Change 3 is listed active by NASA and defines structural design/test and service-life factors for spaceflight hardware. Its specialized scope is not silently generalized to ordinary manufacturing.
- NASA Lessons Learned on FEM construction states that model complexity should follow intended analysis; load paths and actual static/dynamic behavior must be understood; model checks include input review, static/modal checks and mechanical-test correlation.
- NASA structural modelling guidance describes geometry, material, coordinate systems, loads, units, boundary conditions, solution process, mesh refinement and comparison with independent solutions as verification concerns.
- NASA-HDBK-5026 (2024) discusses load derivation, modelling assumptions, boundary conditions, geometry, material properties, surface roughness, residual stress, heat treatment, build direction, multiaxial states, mesh adequacy and failure modes for additively manufactured parts.
- NIST research describes a design-of-experiments approach to verification and uncertainty estimation for FEM simulations, treating simulations as virtual experiments.
- These sources do not authorize AL-409 to calculate design factors, establish universal acceptance criteria, approve a structural design or certify safety.

## 12. Acceptance criteria

1. Structural intended use, released configuration and as-built identity are pinned.
2. Load sources, combinations, frames and uncertainties are traceable.
3. Claimed load paths are represented and concordant with actual interfaces and assembly.
4. Constraints, supports and model idealizations have a physical basis.
5. Solver/model verification, convergence and independent checks are evidenced by canonical owners.
6. Structural response quantities and failure modes are explicitly scoped.
7. Test article, fixture, instrumentation and measurements are commensurate with model claims.
8. Calibration is separated from independent validation; discrepancies and uncertainty remain explicit.
9. Material, damage, process and metrology evidence is consumed from canonical owners.
10. Verdicts are read-only and confer no structural design or operational authority.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
