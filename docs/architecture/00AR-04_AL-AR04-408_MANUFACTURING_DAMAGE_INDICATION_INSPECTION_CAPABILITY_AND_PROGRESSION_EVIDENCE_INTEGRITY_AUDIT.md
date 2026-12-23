# AL-AR04-408 — Manufacturing Damage-Indication, Inspection-Capability & Progression-Evidence Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-407 · **Research dossier:** 107 · **Validation plan:** EXP-321 (84 scenarios)  
**Maturity:** L1 specification only. No NDT signal processor, defect detector, fracture-mechanics solver, remaining-life predictor, structural integrity assessment or inspection scheduler is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-408 is a read-only manufacturing and asset-integrity assurance audit of **damage/discontinuity indication identity, inspection capability, characterization evidence and temporal progression continuity** for a precisely identified component, material region, joint or structure.

Central question:

> For this exact physical object and inspection scope, can IThink establish what indication was observed, where it is, what the inspection method could and could not detect under the realized conditions, how the indication was sized and classified, whether observations across inspections refer to the same physical feature, and whether any claimed progression or absence of progression is warranted by comparable evidence?

The audit connects NDT/inspection events, indication records, spatial registration, sizing uncertainty, method capability, coverage, environmental/loading history and repeat inspections. It distinguishes an observed indication from a confirmed flaw, a non-detection from absence, and an apparent size change from demonstrated physical growth.

AL-408 does **not** discover failure mechanisms, diagnose root causes, calculate crack-growth rates, calculate fracture toughness, perform stress analysis, predict remaining life, select inspection intervals, determine fitness-for-service, set acceptance criteria, approve repair, clear a hold or authorize continued operation.

## 2. Why this is not another failure-mechanism or material-state engine

Canonical repository owners already cover adjacent work:
- **AL-145** — causal fault diagnosis, competing failure hypotheses, contribution and governed repair.
- **AL-327** — causal world model, mechanism discovery, identification and counterfactual governance.
- **AL-380** — quality and completeness of feature-level evidence warranting a mechanistic claim.
- **AL-345** — cross-model degradation attribution and shared-cause diagnosis.
- **AL-140 / AL-136 / AL-215** — physical reasoning, physical models, constitutive laws and admissible physical regimes.
- **AL-200 / AL-272-44 / AL-406** — simulation, model calibration/validation and physical-model applicability.
- **AL-403** — manufacturing nonconformance identity, genealogy, containment and CAPA.
- **AL-407** — material-state history and property-evidence continuity.
- **AL-114 / AL-186 / AL-400 / AL-401** — metrology, uncertainty, measurement applicability and conformity decision rules.
- **AL-386** — evidence-to-decision authority and risk acceptance.

AL-408 owns a narrower missing assurance contract: **inspection event and indication continuity**. It audits whether a reported indication is bound to the exact component/region, method/procedure, coverage, calibration/reference checks, operator, environmental conditions, raw data, sizing and uncertainty; whether repeated inspections are technically comparable; and whether a non-detection or apparent change is interpreted within actual detection capability.

## 3. Ownership boundaries

| Owner | Owns | AL-408 consumes / does not duplicate |
|---|---|---|
| AL-145 | Fault diagnosis, cause alternatives and governed repair | Consumes owner-issued diagnosis/repair records; no root-cause analysis |
| AL-327 | Causal mechanism discovery and counterfactuals | Consumes bounded mechanism claims; no mechanism discovery |
| AL-380 | Feature-level mechanism evidence warrant | Consumes evidence-quality receipts; no mechanism confirmation |
| AL-345 | Cross-model degradation attribution | Consumes relevant shared-degradation findings; no portfolio diagnosis |
| AL-140 / AL-136 / AL-215 | Physical laws, physical models and material behavior | Consumes scoped physical interpretation; no crack-growth physics |
| AL-200 / AL-406 | Simulation evidence and physical-model applicability | Consumes scoped model evidence; no simulation or V&V engine |
| AL-403 | Product/material genealogy and nonconformance lifecycle | Consumes exact object/region lineage and quality restrictions |
| AL-407 | Material-state and property-evidence continuity | Consumes material-state timeline; no second state-history registry |
| AL-114 / AL-186 | Metrology, calibration and uncertainty | Consumes calibration, traceability and uncertainty receipts |
| AL-400 / AL-401 | Measurement applicability and conformity decision-rule integrity | Consumes method applicability and decision-rule scope |
| AL-402 / AL-405 | Process capability and process-plan/resource readiness | Consumes process history; no production capability or readiness decision |
| AL-386 | Authority and risk acceptance | Remains authority owner; AL-408 cannot accept risk or authorize operation |

## 4. Core distinctions

1. **Physical discontinuity vs inspection indication:** an indication is an instrument/operator-mediated observation; it is not automatically a confirmed flaw.
2. **Indication vs defect:** classification requires method-specific interpretation and an applicable criterion/owner.
3. **No indication vs no flaw:** non-detection does not establish physical absence.
4. **Detection capability vs inspection execution:** a qualified procedure does not prove correct execution on this component.
5. **Method capability vs coverage:** a capable method may not have examined the relevant volume/surface.
6. **Coverage claim vs realized coverage:** planned scan path is not proof of actual scanned region.
7. **Sensitivity vs probability of detection:** a threshold/sensitivity statement is not a POD curve or probability for every geometry.
8. **POD vs false-call probability:** detection probability and false-positive behavior are different performance dimensions.
9. **POD curve vs single successful demonstration:** one detected flaw does not establish a population detection curve.
10. **Reference block vs component equivalence:** reference specimen response does not automatically transfer to different geometry/material/surface.
11. **Calibration vs system performance verification:** instrument calibration alone does not establish end-to-end inspection performance.
12. **Procedure qualification vs personnel qualification:** method/procedure and operator competence are separate.
13. **Operator qualification vs task authorization:** credential scope may not cover this method, sector, material or component.
14. **Raw signal vs interpreted indication:** interpretation and filtering are separate transformations with provenance.
15. **Indication coordinate vs physical coordinate:** scan encoder, probe pose, datum and component frame need explicit registration.
16. **Nominal geometry vs as-built geometry:** curvature, thickness, roughness, access and weld profile affect inspection response.
17. **Surface vs volumetric examination:** methods cover different regions and flaw orientations.
18. **Planar vs volumetric discontinuity:** crack-like, laminar, volumetric and geometric indications are not interchangeable.
19. **Indication length vs depth:** sizing dimensions are method-dependent and uncertainty-bearing.
20. **Measured size vs true size:** sizing output is an estimate under a method/model, not exact geometry.
21. **Sizing repeatability vs sizing accuracy:** consistent results can share systematic bias.
22. **Uncertainty interval vs guaranteed bound:** interval meaning and coverage basis must be explicit.
23. **Two inspection records vs same physical flaw:** matching requires location, morphology, orientation, registration and identity evidence.
24. **Apparent growth vs physical growth:** changed setup, threshold, operator, method or coordinate frame can create apparent change.
25. **No measured growth vs arrested crack:** absence of detectable change is bounded by resolution, uncertainty and inspection interval.
26. **New indication vs newly formed defect:** a previously undetected flaw may become detectable without being newly created.
27. **Indication disappearance vs defect removal:** signal absence can result from access, surface, orientation, masking or procedure changes.
28. **Inspection interval vs observation interval:** calendar gap and accumulated load/environment exposure are distinct.
29. **Load count vs load spectrum:** cycle count alone omits amplitude, sequence, mean stress and overload effects.
30. **Operating exposure vs manufacturing residual state:** proof, forming, machining, welding and thermal history can affect damage evidence.
31. **Environmental exposure vs nominal environment:** local temperature, chemistry, moisture, radiation or pressure histories may differ.
32. **Damage observation vs damage mechanism:** observed crack/void/wall loss does not identify its cause.
33. **Fracture surface feature vs causal proof:** morphology may support hypotheses but does not alone identify root cause.
34. **Damage characterization vs structural significance:** size/location do not determine acceptability without stress, toughness, geometry and governing criteria.
35. **Inspection evidence vs fitness-for-service:** an inspection dossier is not an engineering disposition.
36. **Damage tolerance analysis input vs life prediction:** AL-408 can audit input provenance, not calculate life.
37. **Inspection quality vs component integrity:** a high-quality inspection does not prove the component is safe.
38. **Manufacturing acceptance vs in-service degradation:** acceptance criteria may not cover service damage mechanisms.
39. **Local indication vs population condition:** one inspected region does not establish every component/lot condition.
40. **Sampling plan vs actual sampled population:** planned sample count is not actual representative coverage.
41. **Source revision vs physical change:** corrected data interpretation does not mean physical damage changed.
42. **Unknown vs not detected vs not applicable:** three different epistemic states.
43. **Evidence continuity vs physical continuity:** consistent digital records do not prove physical identity or flaw identity.
44. **Inspection verdict vs authority:** AL-408 cannot release, condemn, repair or authorize continued operation.

## 5. Formal audit contracts

### 5.1 Inspection target identity
`ITI = (asset_id, component_id, serial_or_lot_ref, material_region_ref, product_baseline_ref, geometry_revision, coordinate_frame, target_surface_or_volume, access_condition, validity_interval, source_owner, provenance)`

### 5.2 Inspection method execution
`IME = (inspection_event_id, target_ref, method_family, procedure_id, procedure_revision, technique_configuration, equipment_ref, probe_sensor_ref, software_revision, calibration_ref, reference_check_ref, operator_ref, qualification_scope, environment_ref, surface_condition_ref, coupling_or_medium_ref, scan_plan_ref, realized_coverage_ref, raw_data_ref, timestamp, source_epoch, provenance)`

### 5.3 Indication record
`IR = (indication_id, inspection_event_ref, raw_data_region_ref, indication_class_as_reported, morphology, orientation, location, coordinate_frame, extent_estimates, sizing_method, sizing_uncertainty, confidence_or_interpretation_status, interpreter_ref, evidence_refs, provenance)`

### 5.4 Detection capability contract
`DCC = (capability_id, method_procedure_revision, target_flaw_class, material_scope, geometry_surface_scope, orientation_scope, depth_or_volume_scope, size_range, POD_or_sensitivity_basis, false_call_basis, validation_population, blind_or_known_trial_status, confidence_basis, exclusions, source_epoch, authority_ref)`

A sensitivity threshold is not converted into POD. A POD curve is not transferred outside its tested population without an explicit justified applicability argument.

### 5.5 Repeat-inspection correspondence
`RIC = (comparison_id, prior_indication_ref, current_indication_ref_or_non_detection, target_identity, spatial_registration, method_comparability, coverage_comparability, sizing_comparability, load_exposure_between_events, environment_exposure_between_events, identity_match_basis, uncertainty_of_difference, verdict, provenance)`

### 5.6 Damage progression evidence dossier
`DPED = (dossier_id, target_ref, indication_history, inspection_events, detection_capability_refs, raw_data_refs, spatial_temporal_registration, size_history, uncertainty_history, exposure_history, material_state_refs, physical_model_owner_receipts, evidence_gaps, conflicts, verdicts, authority_scope, provenance)`

These are logical read-only projections, not replacements for NDT data systems, inspection procedures, asset registers, CMMS, QMS, structural integrity systems or controlled engineering records.

## 6. End-to-end audit lifecycle

1. Pin exact asset/component/serial/lot, material region, geometry revision, coordinate frame and intended inspection question.
2. Consume AL-403 genealogy and AL-407 material-state history; do not infer object or material identity.
3. Pin inspection target surface/volume, expected flaw classes, orientations, size range and required coverage from an owner-issued inspection requirement.
4. Resolve exact inspection method family, technique, procedure revision and applicable standard/acceptance contract.
5. Resolve instrument, probe/sensor, software, accessories, calibration and pre/post-use reference checks.
6. Resolve operator/interpreter identity, qualification scope, task authorization and record provenance.
7. Bind actual environment, temperature, pressure, coupling medium, surface finish, coating, contamination, access and geometry.
8. Bind planned scan path and realized coverage separately; preserve unexamined/blocked zones.
9. Preserve native raw data and every processing/transformation step, including filtering, gain, thresholding, reconstruction and display settings.
10. Bind each indication to raw-data region, component coordinates, datum, probe pose and registration uncertainty.
11. Preserve reported classification, morphology, orientation, location and sizing separately from confirmed physical interpretation.
12. Check whether method capability covers the target flaw class, material, geometry, surface, orientation, depth and size range.
13. Check POD evidence population, hit/miss definition, false-call behavior, confidence basis and exclusions where POD claims are made.
14. Do not derive a universal POD from nominal sensitivity, reference-block response or a small unrepresentative trial.
15. Check coverage completeness for required surfaces/volumes and identify dead zones, shadow zones and inaccessible regions.
16. Check sizing method and uncertainty, including resolution, threshold, calibration, operator, reconstruction and geometry effects.
17. Consume AL-114/186 measurement uncertainty and AL-400 applicability receipts; do not create a new metrology authority.
18. For repeat inspection, establish exact target identity and coordinate registration before matching indications.
19. Compare method/procedure, equipment, probe, operator, surface condition, access, coverage, raw-data processing and sizing method across events.
20. If comparability is inadequate, do not claim growth, arrest, disappearance or emergence.
21. Bind load spectrum/cycles, overloads, proof tests, pressure/thermal cycles, vibration, impacts and other exposures between inspection events where relevant.
22. Bind environmental history including corrosion medium, temperature, humidity, chemistry, radiation, moisture and pressure where relevant.
23. Bind manufacturing events and residual-state changes from AL-407; distinguish manufacturing flaws from service-induced damage without inferring cause.
24. Track indication identity through repair, blending, machining, weld repair, coating removal, reinspection and component replacement.
25. Preserve removed/repaired indication history; disappearance after repair is not proof of successful repair unless post-repair inspection evidence supports the claim.
26. Consume fracture mechanics, stress analysis, material toughness and damage model outputs only from authorized owners with scope and version pinned.
27. Audit provenance and completeness of inputs supplied to damage-tolerance or fitness-for-service assessments without performing those assessments.
28. Separate inspection observation, indication classification, physical flaw confirmation, mechanism hypothesis and engineering disposition.
29. Detect stale, contradictory, duplicated, misregistered or unsupported inspection records.
30. Identify the first evidence discontinuity and downstream progression claims dependent on it.
31. Produce per-indication and per-region outcomes; never collapse heterogeneous zones into one unsupported component-wide conclusion.
32. Preserve negative findings and non-detections with capability and coverage limitations.
33. Route mechanism questions to AL-145/327/380 and material-state questions to AL-407; do not answer them locally.
34. Route conformity and release decisions to AL-401/386 and authorized engineering owners.
35. Emit a versioned, read-only dossier with exact limitations, unresolved evidence and authority boundaries.
36. Preserve immutable prior assessments; new inspection events create new comparisons rather than overwriting history.

## 7. Algorithms AL408.01–AL408.36

### AL408.01 — Pin exact inspection target and question
Resolve asset, component, material region, geometry revision, coordinate frame, target surface/volume and intended flaw/inspection scope.

### AL408.02 — Consume canonical object and material genealogy
Bind AL-403/407 owner-issued identities and lineage; reject inferred physical identity.

### AL408.03 — Resolve inspection requirement and flaw target class
Pin required method, target discontinuity class, orientation, size range, depth/volume, coverage and governing acceptance contract.

### AL408.04 — Resolve method/procedure revision applicability
Check exact method family, technique, procedure revision, material/geometry/surface domain and intended use.

### AL408.05 — Verify equipment and sensor configuration lineage
Bind instrument, probe/sensor, accessories, firmware/software, setup, calibration and reference standards.

### AL408.06 — Verify operator/interpreter qualification scope
Check method, sector, material, product, technique and task scope; separate qualification, authorization and actual execution.

### AL408.07 — Verify pre/post inspection system checks
Bind reference checks, calibration status, drift, equipment condition and acceptance limits to the actual inspection event.

### AL408.08 — Bind realized inspection environment
Record temperature, pressure, coupling medium, surface preparation, coating, contamination, access, geometry and other method-relevant conditions.

### AL408.09 — Verify planned versus realized coverage
Compare scan plan, executed path, sensor position/pose, coverage map, dead zones, shadow zones and inaccessible regions.

### AL408.10 — Preserve raw signal and processing provenance
Bind native data, acquisition settings, filters, reconstruction, thresholds, gain, software and every interpretation transformation.

### AL408.11 — Register indication in physical coordinates
Map indication location, orientation and extent to a pinned datum/component frame with registration uncertainty.

### AL408.12 — Preserve indication versus physical-flaw semantics
Keep raw indication, interpreted indication, confirmed discontinuity and accepted/rejected defect classifications distinct.

### AL408.13 — Verify detection-capability applicability
Check target flaw type, material, geometry, orientation, depth, size and environment against capability evidence.

### AL408.14 — Verify probability-of-detection evidence
Audit hit/miss definitions, trial population, sample size, confidence basis, blind/known flaw status, POD model and exclusions. Do not estimate POD from a single hit.

### AL408.15 — Verify false-call and classification performance
Preserve false positives, false negatives, ambiguous calls and classification uncertainty separately from POD.

### AL408.16 — Verify reference specimen transfer limits
Check material, geometry, curvature, surface, flaw morphology and setup differences between reference specimen and inspected component.

### AL408.17 — Verify sizing method and dimensional scope
Bind length, depth, height, area or volume estimate to the exact method, reconstruction, calibration and applicable geometry.

### AL408.18 — Verify sizing uncertainty and resolution
Consume method-specific uncertainty, repeatability, bias, resolution, threshold and operator effects; do not equate reported digits with accuracy.

### AL408.19 — Verify inspection data quality and completeness
Detect missing raw data, clipped signals, saturation, noise, dead channels, dropped scan segments, invalid coupling and incomplete records.

### AL408.20 — Verify spatial registration across inspections
Map prior/current coordinate systems, datums, probe pose, geometry revisions and registration uncertainty before correspondence.

### AL408.21 — Match indication identity across inspection events
Compare location, morphology, orientation, depth, surrounding features and raw-data evidence; preserve MATCHED, POSSIBLE_MATCH, NEWLY_DETECTED and UNRESOLVED alternatives.

### AL408.22 — Verify method and coverage comparability
Compare technique, procedure, equipment, operator, surface, access, scan path, coverage and sensitivity basis across inspections.

### AL408.23 — Audit apparent progression versus measurement change
Determine whether observed size difference exceeds combined uncertainty and whether method/coverage/registration differences invalidate growth or arrest claims.

### AL408.24 — Bind intervening mechanical/load history
Consume actual cycles, amplitudes, sequence, overloads, proof tests, pressure, vibration, impact and load reversals where relevant.

### AL408.25 — Bind intervening environmental history
Consume temperature, chemistry, corrosion medium, humidity, moisture, radiation, pressure and exposure duration where relevant.

### AL408.26 — Bind manufacturing and repair history
Consume AL-405/407/403 event records for machining, forming, welding, heat treatment, repair, blending, coating, rework and material removal.

### AL408.27 — Verify post-repair and post-rework inspection continuity
Check repair identity, removed-material scope, residual indication, post-repair method, coverage, capability and remaining uncertainty.

### AL408.28 — Verify damage-model input provenance
Audit owner-issued crack-growth, fracture, stress, toughness, residual-stress and environment inputs for exact target, revision, state and domain; do not calculate.

### AL408.29 — Verify structural significance claim boundary
Check that indication size/location is not independently presented as fitness-for-service, criticality or allowable flaw without authorized structural assessment.

### AL408.30 — Detect missing, stale and contradictory inspection events
Identify impossible chronology, duplicated event IDs, changed coordinate frames, source epoch drift, missing raw data and conflicting records.

### AL408.31 — Trace downstream claims to inspection evidence
Bind each progression, non-detection, repair-success or damage-tolerance input claim to exact event, raw data, capability, coverage and uncertainty.

### AL408.32 — Verify cross-owner scope and authority boundaries
Consume AL-114/186/400/401/403/407/406/386 and relevant mechanism-owner receipts only within their declared scopes.

### AL408.33 — Build indication and inspection timeline
Create a read-only chronological view of inspection events, indication identity, raw-data references, coverage, capability, size estimates and exposure intervals.

### AL408.34 — Build per-indication capability and uncertainty matrix
Report method applicability, POD/false-call evidence, coverage, sizing uncertainty, comparability and unresolved regions separately.

### AL408.35 — Emit bounded damage-inspection evidence dossier
Return indication histories, inspection limitations, progression comparability, non-detections, repair evidence, exposure history, owner receipts and open gaps.

### AL408.36 — Emit inspection/progression evidence integrity verdict
Produce per-target/per-indication findings. Never determine remaining life, accept flaw, authorize operation, clear a hold or certify structural integrity.

## 8. Invariants INV408-01–INV408-44

- **INV408-01:** Every audit pins exact component, region, geometry revision and inspection question.
- **INV408-02:** Indication identity is distinct from physical flaw identity.
- **INV408-03:** Non-detection is never interpreted as proof of absence.
- **INV408-04:** Inspection requirement pins target flaw class, orientation, size and coverage.
- **INV408-05:** Procedure and method revisions are explicit.
- **INV408-06:** Qualification, task authorization and actual execution remain distinct.
- **INV408-07:** Equipment, sensor, software and setup identities are immutable per event.
- **INV408-08:** Calibration and reference checks bind to the actual inspection event.
- **INV408-09:** Planned coverage and realized coverage remain distinct.
- **INV408-10:** Inaccessible, shadowed and unexamined regions remain visible.
- **INV408-11:** Raw data and every processing transformation retain provenance.
- **INV408-12:** Indication coordinates bind to explicit physical frame and registration uncertainty.
- **INV408-13:** Reported indication, interpreted indication and confirmed flaw remain separate.
- **INV408-14:** Method capability is evaluated for exact flaw/material/geometry/orientation/depth scope.
- **INV408-15:** Sensitivity is not converted to probability of detection.
- **INV408-16:** POD evidence retains population, hit/miss definition, confidence and exclusions.
- **INV408-17:** POD and false-call performance are separate.
- **INV408-18:** Reference-block evidence is not transferred without applicability argument.
- **INV408-19:** Sizing method, dimensions, resolution and uncertainty are explicit.
- **INV408-20:** Reported precision is not equated with accuracy.
- **INV408-21:** Data-quality failures and missing raw data cannot be silently ignored.
- **INV408-22:** Repeat-inspection matching requires spatial registration and identity evidence.
- **INV408-23:** Different indications are not merged solely by proximity.
- **INV408-24:** Uncertain correspondence remains POSSIBLE_MATCH or UNRESOLVED.
- **INV408-25:** Growth/arrest claims require method, coverage and sizing comparability.
- **INV408-26:** Apparent size change is compared with combined uncertainty.
- **INV408-27:** No measured growth does not prove arrested damage.
- **INV408-28:** New detection does not prove newly formed damage.
- **INV408-29:** Disappearance of signal does not prove physical removal.
- **INV408-30:** Intervening load and environmental exposure histories remain explicit.
- **INV408-31:** Load count is not substituted for load spectrum or sequence.
- **INV408-32:** Manufacturing and repair history remains linked to inspection target.
- **INV408-33:** Post-repair inspection does not imply repair success without adequate scope and capability.
- **INV408-34:** Damage-model inputs are consumed from authorized owners and remain version/domain bound.
- **INV408-35:** AL-408 does not calculate crack growth, fracture, remaining life or fitness-for-service.
- **INV408-36:** Inspection indication is not equated with root cause or failure mechanism.
- **INV408-37:** Fracture morphology is not treated as conclusive causal proof.
- **INV408-38:** Local inspection evidence is not generalized to uninspected components/regions.
- **INV408-39:** Historical and current inspection records remain immutable and time-scoped.
- **INV408-40:** Contradictions, source epochs and coordinate changes remain visible.
- **INV408-41:** Every downstream claim traces to event, raw data, capability, coverage and uncertainty.
- **INV408-42:** Cross-owner receipts are consumed only within their declared scope.
- **INV408-43:** AL-408 is read-only and cannot alter inspection/source records or operational state.
- **INV408-44:** An inspection-integrity verdict is not structural-integrity certification or operational authorization.

## 9. Ten transient read-only projections

1. **InspectionTargetIdentityProjection:** asset/component/region, geometry revision, coordinate frame and inspection question.
2. **InspectionExecutionAndPersonnelProjection:** method/procedure, equipment, sensor, operator/interpreter, qualification and environment.
3. **RealizedCoverageAndAccessProjection:** planned/actual scan path, coverage map, dead zones, shadow zones and unexamined regions.
4. **RawSignalAndProcessingLineageProjection:** raw-data identifiers, acquisition settings and processing/interpreter transformations.
5. **IndicationSpatialCharacterizationProjection:** indication identity, morphology, orientation, location, extent and sizing uncertainty.
6. **DetectionCapabilityAndPODProjection:** flaw-specific capability, POD evidence, false-call behavior, population and exclusions.
7. **RepeatInspectionCorrespondenceProjection:** spatial registration, matching alternatives, method/coverage comparability and size differences.
8. **InterveningExposureAndRepairProjection:** load/environment history, manufacturing events, repair and post-repair evidence.
9. **InspectionGapConflictAndDependencyProjection:** missing coverage, stale events, conflicts and downstream claims depending on unsupported observations.
10. **DamageInspectionProgressionAssuranceDossierProjection:** per-indication verdicts, limitations, uncertainty, owner obligations and authority boundaries.

All projections are transient/read-only. They do not form a new NDT archive, flaw registry, inspection scheduler, asset-integrity database or engineering disposition system.

## 10. Verdict vocabulary

**Target and execution**
- `INSPECTION_TARGET_UNRESOLVED`
- `INSPECTION_SCOPE_CONTRACT_MISSING`
- `METHOD_PROCEDURE_REVISION_UNRESOLVED`
- `INSPECTION_EXECUTION_IDENTITY_INCOMPLETE`
- `PERSONNEL_SCOPE_NOT_ESTABLISHED`
- `CALIBRATION_OR_REFERENCE_CHECK_MISSING`
- `REALIZED_INSPECTION_ENVIRONMENT_INCOMPLETE`

**Coverage, data and capability**
- `REALIZED_COVERAGE_SUPPORTED`
- `REALIZED_COVERAGE_INCOMPLETE`
- `UNEXAMINED_REGION_PRESENT`
- `RAW_DATA_PROVENANCE_INCOMPLETE`
- `INSPECTION_DATA_QUALITY_FAILURE`
- `INDICATION_COORDINATE_REGISTRATION_UNRESOLVED`
- `DETECTION_CAPABILITY_SCOPE_MATCH`
- `DETECTION_CAPABILITY_OUT_OF_SCOPE`
- `SENSITIVITY_NOT_POD`
- `POD_EVIDENCE_INSUFFICIENT`
- `FALSE_CALL_BASIS_INCOMPLETE`
- `REFERENCE_SPECIMEN_TRANSFER_UNSUPPORTED`

**Indication and progression**
- `INDICATION_REPORTED_UNCONFIRMED`
- `PHYSICAL_FLAW_CONFIRMATION_OWNER_REQUIRED`
- `INDICATION_SIZING_SCOPE_INCOMPLETE`
- `INDICATION_SIZING_UNCERTAINTY_INCOMPLETE`
- `INDICATION_IDENTITY_MATCHED`
- `INDICATION_IDENTITY_POSSIBLE_MATCH`
- `INDICATION_IDENTITY_UNRESOLVED`
- `REPEAT_INSPECTION_NOT_COMPARABLE`
- `APPARENT_GROWTH_WITHIN_COMBINED_UNCERTAINTY`
- `DAMAGE_PROGRESSION_EVIDENCE_SUPPORTED`
- `DAMAGE_PROGRESSION_NOT_ESTABLISHED`
- `NONDETECTION_WITHIN_DECLARED_CAPABILITY_ONLY`
- `SIGNAL_DISAPPEARANCE_NOT_PHYSICAL_REMOVAL`
- `POST_REPAIR_INSPECTION_INCOMPLETE`

**Cross-owner and final assurance**
- `INTERVENING_EXPOSURE_HISTORY_INCOMPLETE`
- `DAMAGE_MODEL_INPUT_PROVENANCE_INCOMPLETE`
- `DOWNSTREAM_CLAIM_UNSUPPORTED`
- `INSPECTION_EVIDENCE_CONTINUITY_SUPPORTED_WITHIN_SCOPE`
- `INSPECTION_EVIDENCE_CONTINUITY_CONDITIONAL`
- `INSPECTION_EVIDENCE_CONTINUITY_NOT_SUPPORTED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence-integrity findings, not flaw acceptance/rejection, remaining-life calculation, fitness-for-service, structural integrity certification, repair approval or continued-operation authorization.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when target identity/geometry/coordinate frame cannot be resolved; procedure or execution conditions are unknown; realized coverage cannot be established; raw data are missing for the claim; method capability does not cover the target flaw class/orientation/region; POD is claimed without suitable population evidence; sizing uncertainty is absent; repeat indications cannot be registered/matched; inspection methods are not comparable; intervening load/environment history is material but unavailable; or the requested conclusion requires causal diagnosis, crack-growth calculation, remaining-life assessment, flaw acceptance or operational authorization.

## 12. Research-grounded principles and limits

- ASTM E647-24 covers fatigue crack growth rate testing in terms of crack-tip stress-intensity factor range and explicitly warns that load history, thickness, environment, heat treatment and transferability affect interpretation. It is a test method, not a universal component-life predictor.
- ISO 12108:2018 describes metallic-material fatigue crack growth testing, principally isotropic materials under predominantly linear-elastic, mode-I conditions and constant force ratio. ISO's current catalogue shows a 2026 draft revision (ISO/DIS 12108) in enquiry; the draft is not a published replacement and must not be treated as normative final text.
- NASA-STD-5019 provides a fracture-control framework for human-rated spaceflight hardware, including naturally occurring and service-induced flaws; its scope is specialized and not a universal industrial rule.
- NASA fatigue crack growth laboratories combine mechanical testing with digital image correlation, NDE results and probability-of-detection studies, demonstrating that crack-growth characterization and inspection detection capability are distinct evidence streams.
- UK HSE NDT guidance emphasizes that NDT infers damage from measured physical effects, each technique has detection limits, and method selection/realized execution must be matched to target damage morphology and region. It is regulatory guidance for its jurisdiction/context, not a universal acceptance standard.
- NIST research on stress-corrosion crack propagation demonstrates dependence on material, loading, temperature and environment; the cited simulations are not a general crack-growth law.
- No cited source authorizes AL-408 to diagnose cause, set acceptance criteria, calculate remaining life or make operational decisions.

## 13. Acceptance criteria

1. Exact inspection target, geometry and coordinate frame are pinned.
2. Procedure, equipment, personnel, environment and calibration/reference checks are traceable.
3. Realized coverage and unexamined zones are explicit.
4. Raw data and processing provenance are preserved.
5. Indication identity, location, morphology, sizing and uncertainty are bound to physical coordinates.
6. Detection capability and POD claims are bounded to validated populations and domains.
7. Repeat inspection correspondence and progression claims account for method/coverage/registration comparability and combined uncertainty.
8. Intervening load, environment, manufacturing and repair histories are preserved.
9. Cross-owner evidence is consumed without duplicating mechanism diagnosis, physical models, metrology or authority.
10. Dossier is read-only and confers no flaw disposition or continued-operation authority.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
