# AL-AR04-407 — Manufacturing Material-State History & Property-Evidence Continuity Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-406 · **Research dossier:** 106 · **Validation plan:** EXP-320 (84 scenarios)  
**Maturity:** L1 specification only. No metallurgy engine, phase-diagram solver, materials database, property predictor, laboratory system or manufacturing execution integration is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-407 is a read-only manufacturing-domain assurance audit of the **continuity, identity, provenance and evidential support of material physical-state and property records across a sequence of manufacturing operations**.

Its central question:

> For this exact physical material portion, lot, product region or joined material volume, can IThink reconstruct the sequence of state-changing manufacturing events, preserve what was known before and after each event, bind every claimed property to the material state and spatial/temporal support actually tested, and identify unsupported transitions, substitutions, gaps, contradictions or stale property evidence?

AL-407 does not calculate phase transformations, infer microstructure from process labels, predict hardness/strength/fatigue life, derive constitutive relations, determine root causes, perform material testing, approve substitutions, qualify heat treatment or certify product.

It audits whether **the history of a material and the evidence about its properties remain traceable and semantically valid** as that material is cut, formed, heated, cooled, joined, coated, machined, repaired, aged, exposed or otherwise processed.

## 2. Why this is not another physical model or genealogy engine

Canonical repository owners already cover adjacent work:
- **AL-140** — general physical reasoning, physical state, constitutive relations, thermodynamics, heat transfer and material deformation.
- **AL-136** — interdisciplinary physical models, coupled mechanisms, dimensional consistency and transfer.
- **AL-215 (physical-law ontology)** — physical laws, parameters, admissible regimes and phase/regime maps.
- **AL-200 (multi-fidelity simulation)** — model calibration, experiments, evidence and simulation-to-real discrepancy.
- **AL-406** — manufacturing-specific applicability of physical models and evidence for predicted transformations.
- **AL-403** — manufacturing nonconformance identity, product/material/process genealogy, affected population, containment and CAPA.
- **AL-404** — product engineering configuration baseline and effectivity.
- **AL-114 / AL-186** — measurement profiles, calibration and uncertainty.
- **AL-400 / AL-401** — measurement applicability and conformity decision-rule integrity.
- **AL-381** — attribution and evidence quality for emergent/composite properties.

AL-407 owns a distinct assurance gap: **state-history continuity and property-evidence continuity**. AL-403 can establish that a material batch was consumed by a product; AL-407 asks whether the state record for the exact consumed portion is connected to its incoming state, each relevant transformation event, each split/merge/rework/join, and the final property evidence. AL-406 can audit whether a physical model is applicable; AL-407 does not validate the model and instead audits the material-state records that downstream models and decisions consume.

## 3. Ownership boundaries

| Owner | Owns | AL-407 consumes / does not duplicate |
|---|---|---|
| AL-140 | Physical state, physical reasoning, material constitutive/deformation reasoning | Consumes state definitions and physical transition semantics; does not implement metallurgy |
| AL-136 | Physical and multiphysics model construction | Consumes model-issued transformation evidence; no new model engine |
| AL-215 physical-law ontology | Phase/regime ontology and admissible physical parameter spaces | Consumes phase/state vocabulary and admissibility records; does not calculate phase diagrams |
| AL-200 simulation | Calibration, experiments, multi-fidelity and simulation evidence | Consumes simulation/experiment receipts |
| AL-403 | Product/material/process genealogy and nonconformance traceability | Consumes object genealogy and source events; does not create another genealogy graph |
| AL-404 | Product/material specification baseline and effectivity | Consumes exact grade/specification/condition and revision |
| AL-405 | Process plan, resource and operation readiness | Consumes operation and setup identity |
| AL-406 | Physical-model applicability and transformation-prediction evidence | Consumes model-use verdicts; does not repeat model V&V |
| AL-114 / AL-186 | Metrology, calibration, uncertainty and propagation | Consumes test method, calibration, uncertainty and provenance |
| AL-400 / AL-401 | Measurement validity and conformity decisions | Consumes scoped measurement/conformity receipts |
| AL-381 | Emergent property attribution across compositions | Consumes supported property claims where relevant; no re-attribution |
| AL-386 | Evidence-to-decision authority and risk acceptance | Remains authority owner; AL-407 cannot approve material use or release |

## 4. Core distinctions

1. **Material identity vs material state:** identity can persist while physical state changes.
2. **Material genealogy vs state genealogy:** object lineage does not by itself establish the physical state at each point.
3. **Lot-level state vs local region state:** one lot may contain gradients, segregations, zones or local anomalies.
4. **Nominal grade vs actual composition:** designation does not prove exact chemistry or local composition.
5. **Supplier certificate vs independent verification:** document presence is not independent confirmation.
6. **Incoming condition vs current condition:** an incoming certificate cannot silently describe a later processed state.
7. **Property value vs property claim:** every property value needs definition, method, specimen, location, condition, uncertainty and provenance.
8. **Property specification vs measured property:** target requirements are not observations.
9. **Measured property vs inferred property:** inferred values require an explicit validated transformation/estimation method.
10. **Bulk property vs local property:** a coupon result does not necessarily describe the full component.
11. **Surface property vs subsurface property:** surface hardness/coating evidence does not establish core condition.
12. **Local test vs population inference:** one specimen does not automatically represent every part or region.
13. **State transition event vs state assertion:** a recorded event and a declared before/after state are distinct evidence.
14. **Process completion vs material transformation confirmation:** completed furnace cycle does not prove the intended microstructure or property was achieved.
15. **Heat-treatment recipe vs realized thermal history:** setpoints and recipe are not actual part temperature histories.
16. **Nominal cooling medium vs realized cooling severity:** quench medium label is not local cooling-rate evidence.
17. **Material substitution vs equivalent state:** a replacement grade or batch requires its own identity and evidence.
18. **Split/merge vs homogeneous material:** splitting or merging lots does not guarantee uniform properties.
19. **Joining vs homogeneous continuity:** weld, braze, adhesive, diffusion bond and parent material may have distinct zones and properties.
20. **Coating vs substrate:** coating and substrate retain separate identities, interfaces and property evidence.
21. **Repair vs restoration:** repair completion does not prove original material state or properties were restored.
22. **Rework vs history erasure:** rework adds state transitions; it never deletes prior history.
23. **Reversible vs irreversible change:** elastic unloading does not reverse plastic strain, phase change, diffusion, aging or damage.
24. **Thermal cycle vs phase transformation:** temperature history alone does not establish phase fractions without material-specific evidence.
25. **Phase label vs phase fraction:** presence/absence and quantitative fraction are different claims.
26. **Microstructure image vs representative microstructure:** field selection, orientation, etching, preparation and sampling affect representativeness.
27. **Grain size vs full microstructure:** a single descriptor does not characterize all relevant features.
28. **Hardness vs strength:** empirical correlation is material-, condition- and method-specific.
29. **Hardness profile vs bulk tensile response:** local indentation and bulk tensile tests measure different responses.
30. **Residual stress vs applied stress:** residual stress is a retained state, not the current external load.
31. **Residual stress measurement vs inference:** diffraction, hole-drilling, contour, curvature and other methods have different assumptions and depth/support.
32. **Property degradation vs observed deviation:** an out-of-spec result does not alone identify degradation mechanism.
33. **Fatigue life vs static strength:** one cannot substitute for the other.
34. **Corrosion resistance vs nominal alloy family:** environment, surface state, microstructure and exposure history matter.
35. **Material state vs process capability:** stable process output does not prove every material portion's state.
36. **State evidence vs physical-model validity:** a traceable state record does not validate a predictive model.
37. **Evidence continuity vs physical continuity:** an unbroken digital record does not prove an unbroken physical material path.
38. **Physical continuity vs identity continuity:** joined or bonded materials may create one assembly from multiple material identities.
39. **Missing evidence vs unchanged state:** no record of a transition is not evidence that no transition occurred.
40. **Unknown vs not applicable:** absence, uncertainty and genuine irrelevance remain separate.
41. **Historical property vs current property:** values remain attached to the state and time at which they were measured.
42. **Property acceptance vs material certification:** AL-407 does not certify material or authorize use.
43. **Source revision vs state revision:** a corrected document does not mean the physical material changed.
44. **Property evidence continuity vs authority:** a complete dossier does not itself grant release or deviation approval.

## 5. Formal audit contracts

### 5.1 Material object identity
`MO = (material_object_id, material_type, supplier_lot, internal_lot, serial_or_region_id, parent_child_refs, quantity, unit, geometry_ref, product_baseline_ref, source_owner, provenance, validity_interval)`

### 5.2 Material state snapshot
`MSS = (state_id, material_object_ref, state_kind, composition_ref, phase_description_ref, microstructure_description_ref, mechanical_state_ref, thermal_state_ref, chemical_state_ref, surface_state_ref, defect_state_ref, spatial_support, temporal_support, coordinate_frame, method_or_model_ref, uncertainty_ref, source_epoch, observed_or_inferred, provenance)`

A state snapshot is not a universal vector with mandatory values for every field. The relevant state variables depend on material, process and intended claim. Missing fields are explicit UNKNOWN, NOT_RECORDED, NOT_APPLICABLE or WITHHELD.

### 5.3 State transition event
`MSTE = (transition_id, material_object_ref, predecessor_state_refs, successor_state_refs, operation_ref, event_type, start_end_time, process_history_ref, machine_setup_ref, material_add_remove_refs, split_merge_join_refs, transformation_claim_refs, evidence_refs, authority_ref, source_epoch, provenance)`

### 5.4 Property evidence record
`PER = (property_claim_id, property_type, measurand_definition, value_or_interval, unit, specimen_or_region_ref, extraction_location, orientation, depth_or_volume, test_method_revision, equipment_ref, calibration_ref, conditioning_ref, environment_ref, sampling_plan_ref, uncertainty_ref, raw_data_ref, evaluator, timestamp, provenance, applicability_scope)`

### 5.5 State-to-property binding
`SPB = (property_claim_ref, state_snapshot_ref, specimen_to_parent_mapping, spatial_mapping, temporal_mapping, orientation_mapping, preparation_history_ref, representativeness_argument, uncertainty_transfer_ref, scope_limitations, provenance)`

### 5.6 Evidence continuity assessment
`ECA = (audit_id, material_object_ref, route_or_operation_scope, ordered_transition_refs, state_snapshot_refs, property_claim_refs, genealogy_owner_receipts, transition_owner_receipts, missing_intervals, conflicts, substitutions, state_scope_gaps, verdicts, authority_scope, provenance)`

These are logical read-only projections, not replacements for MES, ERP, LIMS, QMS, PLM, material certificates or laboratory schemas.

## 6. End-to-end audit lifecycle

1. Pin exact material object, supplier/internal lot, serial/region, quantity, unit and product baseline.
2. Consume AL-403 owner-issued object genealogy; do not rebuild or infer lineage.
3. Resolve incoming material specification, grade, condition, certificate and source revision from AL-404/supplier evidence.
4. Register incoming state snapshot and distinguish declared, measured, inferred and unknown fields.
5. Pin state scope: whole lot, sub-lot, billet, bar, plate, blank, component, weld zone, coating, surface layer, core or local region.
6. Resolve operation chronology from AL-405 and source manufacturing events.
7. For each event, bind predecessor material identity/state and successor identity/state.
8. Check split, merge, consumption, deposition, removal, joining, coating, repair, rework, replacement and scrap mappings.
9. Preserve quantity balance, units, yield, removed material, added material and unexplained loss without assuming homogeneity.
10. Bind realized process-history evidence to each event; distinguish recipe/setpoint from actual history.
11. Consume transformation evidence from AL-136/140/215/406 owners; do not infer phase or microstructure from process labels.
12. Check whether event claims are supported by measurements, validated model outputs, direct inspection or only documentary declarations.
13. Bind each property measurement to exact specimen, extraction location, orientation, depth/volume and parent material object.
14. Verify specimen extraction and preparation lineage, including sectioning, machining, polishing, etching, coating removal or conditioning.
15. Check test method revision, equipment identity, calibration, test environment, operator/lab and raw-data provenance.
16. Consume AL-114/186 measurement uncertainty and applicability evidence.
17. Check whether the property method measures the declared property; preserve method-specific measurand semantics.
18. Check sampling representativeness and population transfer; do not extrapolate coupon results to an entire lot without an owner-authorized argument.
19. Check gradients and heterogeneity across surface/core, edge/center, build direction, weld/HAZ/base metal, coating/substrate and other relevant zones.
20. Check time dependence, aging, exposure, corrosion, fatigue, creep, stress relaxation, moisture or storage effects where relevant.
21. Check property records before and after each state-changing operation; preserve historical values rather than overwriting them.
22. Detect property records whose material state was changed by later operations and mark them historical, not current.
23. Detect missing transition events, unbound states, impossible chronology, duplicated identity, contradictory records and stale snapshots.
24. Compare source-declared material condition with measured/verified evidence and retain discrepancies.
25. Consume AL-400/401 results only for their declared measurement/conformity scope.
26. Consume AL-402 process statistics without treating process capability as proof of individual material state.
27. Consume AL-403 nonconformance, containment and disposition restrictions; do not override holds.
28. Consume AL-406 physical-model applicability receipts only as scoped model evidence, not as direct material testing.
29. Check change events: supplier lot, material substitution, heat treatment, joining, coating, repair, rework, geometry, environment, test method or specification revision.
30. Identify the first unsupported state transition and all downstream property claims dependent on it.
31. Distinguish evidence gap from physical defect and state contradiction from document revision.
32. Build a material-state timeline with immutable source references, confidence/status and temporal validity.
33. Emit per-claim and per-region continuity verdicts, not one unqualified lot-wide label.
34. State limits on transfer from specimens, coupons, witness samples, test bars and reference artifacts to production objects.
35. Route missing physical interpretation to AL-140/136/215/406; missing genealogy to AL-403; missing metrology to AL-114/186; never self-correct upstream records.
36. Preserve immutable prior assessments and issue a new version only when new authorized evidence arrives.

## 7. Algorithms AL407.01–AL407.36

### AL407.01 — Pin exact material object and audit scope
Resolve object identity, lot, serial/region, quantity, unit, product baseline, operation interval and intended property claims. Refuse generic “material is good” requests.

### AL407.02 — Consume canonical material genealogy
Consume AL-403 parent/child, supplier, lot, split/merge, consumption, join, replacement and rework edges with event provenance. Never create inferred edges.

### AL407.03 — Resolve material specification and incoming condition
Bind exact grade, standard, product form, delivery condition, revision, supplier and certificate scope. Preserve declarations separately from verified observations.

### AL407.04 — Register incoming physical-state snapshot
Record relevant initial composition, phase/microstructure, mechanical, thermal, chemical, surface and defect state with UNKNOWN for unobserved dimensions.

### AL407.05 — Resolve spatial state partition
Represent lot, sub-lot, section, region, depth, orientation, surface/core, weld zone, coating/substrate or other material partition as explicit scoped objects.

### AL407.06 — Build ordered material-state event timeline
Order owner-issued operation and material transformation events by authoritative event time, source epoch and sequence; expose clock uncertainty and unresolved ordering.

### AL407.07 — Bind predecessor and successor state snapshots
For each state-changing event, bind exact before/after snapshots and ensure no implicit state overwrite.

### AL407.08 — Verify split, merge and quantity continuity
Check source/destination identities, quantity units, mass/volume accounting, scrap, removal, deposition, consumption and yield. Do not equate quantity balance with material homogeneity.

### AL407.09 — Verify joining and multi-material interfaces
Preserve separate identities and zones for parent materials, weld metal, heat-affected zones, filler, braze, adhesive, diffusion interfaces and bonded layers.

### AL407.10 — Verify coating and surface-layer lineage
Bind coating material, preparation, deposition, thickness, interface and substrate state; keep coating properties distinct from substrate properties.

### AL407.11 — Verify repair and rework history preservation
Ensure repair/rework appends new events and state snapshots without erasing original state, defects, exposure or material identity.

### AL407.12 — Bind realized thermal and environmental history
Consume measured or owner-validated thermal/environmental histories, not just recipes, furnace setpoints, nominal quench media or ambient labels.

### AL407.13 — Verify transformation evidence source class
Classify direct measurement, validated model inference, owner declaration, certificate, process record, visual observation or unverified assertion. Preserve the evidence class.

### AL407.14 — Bind microstructure and phase evidence
Bind microscopy, diffraction, spectroscopy or other owner-issued structural evidence to exact specimen, preparation, region, orientation, method and uncertainty. Do not identify phases independently.

### AL407.15 — Bind mechanical-property evidence
Bind tensile, hardness, impact, fatigue, fracture, creep, wear or other mechanical property results to method, specimen, orientation, conditioning and state.

### AL407.16 — Bind chemical, corrosion and environmental-property evidence
Bind composition, corrosion, oxidation, diffusion, moisture, environmental exposure and chemical-property results to their method and exposure scope.

### AL407.17 — Verify specimen extraction lineage
Trace coupon, witness sample, test bar, destructive sample and retained specimen back to parent lot/part/region, extraction location, orientation and time.

### AL407.18 — Verify specimen preparation and conditioning history
Record cutting, machining, polishing, etching, coating removal, heat exposure, aging, storage and conditioning that may affect the measured result.

### AL407.19 — Verify test method and equipment revision
Check exact method edition, test setup, instrument identity, calibration, verification, operator/lab competence evidence and raw-data lineage.

### AL407.20 — Verify measurand and property semantics
Check that method and reported quantity actually correspond to the property claim; do not conflate hardness, strength, toughness, fatigue life, residual stress or corrosion resistance.

### AL407.21 — Verify specimen-to-parent representativeness
Consume sampling and representativeness arguments; preserve limitations when one coupon or witness sample is used to infer a larger population.

### AL407.22 — Verify spatial gradients and heterogeneity coverage
Check location, depth, orientation, edge/center, surface/core, build direction and interface zones. Do not silently average away meaningful gradients.

### AL407.23 — Verify temporal validity of property evidence
Determine whether a property result describes incoming, intermediate, post-process, aged, exposed or current state. Later processing does not rewrite the historical result.

### AL407.24 — Verify property evidence after state-changing operations
For each operation expected to alter a relevant property, check for required post-operation evidence or an explicit owner-approved rationale for no retest.

### AL407.25 — Verify degradation and service-exposure continuity
Bind fatigue cycles, creep time/temperature, corrosion environment, oxidation, wear, radiation, moisture, storage and other exposure histories where relevant.

### AL407.26 — Verify property uncertainty and metrology transfer
Consume AL-114/186 uncertainty, calibration and traceability. Check whether uncertainty transfer from specimen to parent object is justified.

### AL407.27 — Verify state continuity across process-plan revisions
Bind exact AL-404/405 baseline and route revisions; identify changed operation order, parameter regime, machine, tool, fixture or material source.

### AL407.28 — Verify material substitution and equivalence evidence
Preserve original and replacement material identities; consume authorized equivalence evidence and never infer equivalence from similar grade names.

### AL407.29 — Verify historical certificate and specification scope
Check certificate issue date, covered lot/quantity, material condition, standard revision and whether subsequent processing invalidated the original condition claim.

### AL407.30 — Detect missing, stale and contradictory state transitions
Identify unexplained gaps, impossible chronology, state snapshots with no predecessor, conflicting property values, stale source epochs and duplicated specimen identities.

### AL407.31 — Verify downstream property-claim dependency
Trace each current property claim to its state snapshot, transition path, specimen mapping, method, uncertainty and supporting evidence. Identify claims dependent on unsupported transitions.

### AL407.32 — Verify cross-owner scope and authority boundaries
Consume AL-403/404/405/406/114/186/400/401/402/386 receipts within scope. Do not replace genealogy, model validation, conformity or release authority.

### AL407.33 — Build material-state/property evidence timeline
Construct a read-only chronological view with object identity, region, operation, predecessor/successor state, evidence class, property claims and provenance.

### AL407.34 — Build per-region continuity and representativeness matrix
Report continuity and evidence status by lot, part, specimen, region, depth, orientation, coating, weld zone or other explicit partition.

### AL407.35 — Emit bounded material-state evidence dossier
Return state history, property claims, gaps, conflicts, historical/current distinctions, sampling limitations, uncertainty, source epochs and owner obligations.

### AL407.36 — Emit material-state/property continuity verdict
Produce per-object/per-region verdicts. Never certify material, approve substitution, release product, close a hold or authorize production.

## 8. Invariants INV407-01–INV407-44

- **INV407-01:** Every audit pins exact material object identity and scope.
- **INV407-02:** Material identity and physical state are separate entities.
- **INV407-03:** AL-403 genealogy edges are consumed with source provenance; no inferred lineage.
- **INV407-04:** Lot, sub-lot, part, specimen and region identities are not interchangeable.
- **INV407-05:** Material specification and revision are explicit.
- **INV407-06:** Supplier declaration/certificate is not silently treated as independent verification.
- **INV407-07:** Incoming state and current state remain distinct.
- **INV407-08:** State snapshots identify evidence class, time and spatial support.
- **INV407-09:** Unknown state variables remain UNKNOWN, not default values.
- **INV407-10:** Every relevant state transition preserves predecessor and successor identity.
- **INV407-11:** Event chronology and source epochs are explicit.
- **INV407-12:** Split/merge/join/consumption/removal/deposition preserve identity and quantity lineage.
- **INV407-13:** Quantity balance does not prove homogeneous material state.
- **INV407-14:** Multi-material interfaces preserve distinct material and zone identities.
- **INV407-15:** Coating and substrate properties remain distinct.
- **INV407-16:** Repair/rework appends history and never erases prior state.
- **INV407-17:** Process recipe/setpoint is not treated as realized physical history.
- **INV407-18:** Process completion does not prove intended material transformation.
- **INV407-19:** Phase/microstructure interpretations are consumed from canonical owners, not invented locally.
- **INV407-20:** Direct measurement, model inference, declaration and certificate remain distinct evidence classes.
- **INV407-21:** Property evidence binds exact method, revision, specimen and measurand.
- **INV407-22:** Property result binds orientation, extraction location, depth/volume and conditioning.
- **INV407-23:** Specimen extraction lineage to parent object is explicit.
- **INV407-24:** Specimen preparation and conditioning history are preserved.
- **INV407-25:** Equipment calibration and test-method validity are consumed from metrology owners.
- **INV407-26:** Hardness, strength, toughness, fatigue, creep, wear, residual stress and corrosion are not conflated.
- **INV407-27:** Specimen representativeness is explicit and bounded.
- **INV407-28:** A single coupon does not automatically represent a lot or complete part.
- **INV407-29:** Spatial gradients and heterogeneous zones are not silently averaged away.
- **INV407-30:** Historical property values remain attached to the historical state and time.
- **INV407-31:** Later state-changing operations invalidate current-state use of earlier property evidence when relevant.
- **INV407-32:** Degradation/exposure history is preserved where relevant to the property claim.
- **INV407-33:** Uncertainty and traceability accompany property evidence.
- **INV407-34:** Uncertainty transfer from specimen to parent object requires an explicit argument.
- **INV407-35:** Material substitution requires explicit identity and owner-authorized equivalence evidence.
- **INV407-36:** Changed route/process/material revisions trigger scoped reassessment.
- **INV407-37:** Missing transition evidence is not evidence of unchanged state.
- **INV407-38:** Conflicting or stale records remain visible; no silent overwrite.
- **INV407-39:** Downstream claims retain dependency links to all state transitions and property evidence.
- **INV407-40:** Verdicts are per-object/per-region where heterogeneity requires it.
- **INV407-41:** AL-406 model applicability is not substituted for direct material-state evidence.
- **INV407-42:** AL-402 process capability is not substituted for individual material-state continuity.
- **INV407-43:** AL-407 is read-only and cannot modify source records, material state, process or quality disposition.
- **INV407-44:** A continuity verdict is not material certification, conformity acceptance or production-release authority.

## 9. Ten transient read-only projections

1. **MaterialObjectIdentityProjection:** exact supplier/internal lot, serial/region, quantity and AL-403 genealogy references.
2. **MaterialSpecificationAndIncomingStateProjection:** grade, specification revision, supplier certificate, delivery condition and incoming state evidence.
3. **MaterialStateTimelineProjection:** ordered predecessor/successor snapshots and state-changing operation events.
4. **MaterialTransformationAndInterfaceProjection:** split/merge/join, coating/substrate, weld/HAZ/base material, repair and rework history.
5. **SpecimenAndSamplingLineageProjection:** parent-to-specimen mapping, extraction location, orientation, depth, preparation and representativeness.
6. **PropertyEvidenceAndMethodProjection:** property claim, measurand, method revision, equipment, calibration, raw data and uncertainty.
7. **SpatialTemporalPropertyCoverageProjection:** local gradients, depth/volume, time validity, aging and exposure.
8. **StateGapConflictAndDependencyProjection:** missing transitions, stale/contradictory snapshots and downstream claims depending on gaps.
9. **CrossOwnerMaterialEvidenceProjection:** AL-114/186/400/401/402/403/404/405/406/386 scoped owner receipts and obligations.
10. **MaterialStateContinuityAssuranceDossierProjection:** per-object/per-region verdict, historical/current distinction, uncertainty, limits and authority.

All projections are transient/read-only. They do not form a new material master database, genealogy graph, LIMS, laboratory information system, material certificate registry or MES/QMS interface.

## 10. Verdict vocabulary

**Identity and chronology**
- `MATERIAL_OBJECT_IDENTITY_UNRESOLVED`
- `MATERIAL_GENEALOGY_EDGE_UNSUPPORTED`
- `MATERIAL_SPECIFICATION_REVISION_UNRESOLVED`
- `STATE_SNAPSHOT_UNBOUND`
- `STATE_TRANSITION_PREDECESSOR_MISSING`
- `STATE_TRANSITION_SUCCESSOR_MISSING`
- `STATE_EVENT_CHRONOLOGY_CONFLICT`
- `MATERIAL_QUANTITY_LINEAGE_INCOMPLETE`

**Material state and transformations**
- `INCOMING_STATE_EVIDENCE_SUPPORTED`
- `CURRENT_STATE_NOT_ESTABLISHED`
- `STATE_HISTORY_CONTINUOUS_WITHIN_SCOPE`
- `STATE_HISTORY_GAP`
- `STATE_TRANSFORMATION_EVIDENCE_MISSING`
- `PROCESS_RECIPE_ONLY_NO_REALIZED_HISTORY`
- `MULTIMATERIAL_INTERFACE_SCOPE_INCOMPLETE`
- `COATING_SUBSTRATE_SCOPE_CONFLATED`
- `REPAIR_HISTORY_NOT_PRESERVED`
- `MATERIAL_SUBSTITUTION_EQUIVALENCE_UNSUPPORTED`

**Property evidence**
- `PROPERTY_MEASURAND_MISMATCH`
- `PROPERTY_METHOD_REVISION_UNRESOLVED`
- `SPECIMEN_PARENT_MAPPING_MISSING`
- `SPECIMEN_PREPARATION_HISTORY_INCOMPLETE`
- `PROPERTY_SPATIAL_SUPPORT_MISMATCH`
- `PROPERTY_TEMPORAL_SCOPE_STALE`
- `PROPERTY_REPRESENTATIVENESS_UNSUPPORTED`
- `PROPERTY_UNCERTAINTY_INCOMPLETE`
- `PROPERTY_EVIDENCE_METHOD_SUPPORTED`
- `PROPERTY_EVIDENCE_HISTORICAL_ONLY`
- `PROPERTY_CLAIM_DEPENDS_ON_UNSUPPORTED_TRANSITION`
- `PROPERTY_GRADIENT_COVERAGE_INCOMPLETE`
- `DEGRADATION_EXPOSURE_HISTORY_INCOMPLETE`

**Cross-owner and final assurance**
- `OWNER_RECEIPT_SCOPE_MISMATCH`
- `CHANGE_REQUIRES_STATE_REASSESSMENT`
- `MATERIAL_STATE_CONTINUITY_SUPPORTED_WITHIN_SCOPE`
- `MATERIAL_STATE_CONTINUITY_CONDITIONAL`
- `MATERIAL_STATE_CONTINUITY_NOT_SUPPORTED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence-continuity findings, not material certification, product acceptance, safety approval, concession or release.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when the material object or lot cannot be resolved; genealogy edges are inferred or conflicting; relevant state snapshots have no reliable time/spatial scope; a state-changing operation lacks predecessor/successor evidence; specimen-to-parent mapping is missing; the test measurand or method revision is unknown; representativeness is unsupported for the requested population; a later operation may have changed the property; uncertainty/traceability is insufficient; or the requested conclusion requires AL-407 to infer microstructure, predict properties, certify material or authorize release.

## 12. Research-grounded principles and limits

- NIST's structural metrology program describes the need to measure material structural/microstructural evolution in situ and across length scales; process conditions can create heterogeneous structures and kinetics-driven changes. Its AM work is domain-specific, but the general lesson is that material structure is process- and location-dependent.
- NIST AM Bench provides benchmark measurements and challenge problems for phase composition and phase evolution during build and post-build heat treatment. These datasets show the value of time-resolved, independently measured reference data; they are not universal property tables.
- ISO 6892-1:2019 defines a room-temperature tensile test method and properties obtainable by that method. Its applicability is tied to method conditions; a tensile result is not interchangeable with hardness, fatigue or local microstructure evidence.
- ISO 6507-1:2023 defines Vickers hardness test conditions and explicit indentation-size/coating-thickness limitations. A hardness number without test-force, geometry, surface/coating and method scope is incomplete.
- ASM heat-treatment references describe how processing sequences affect phases, microstructure, properties and defects; the material family and thermal history matter. ASM content is copyrighted reference material and must be consulted under its applicable license.
- No single method, standard or research program defines a universal material-state vector, universal sampling plan, property transfer rule or acceptable uncertainty for all materials and processes.

## 13. Acceptance criteria

1. Exact material object, lot, region and product baseline are pinned.
2. All state-changing events are sourced and ordered; unsupported gaps remain visible.
3. Predecessor/successor state snapshots and process-history records are bound.
4. Split/merge/join/coating/repair/substitution lineage preserves identity and quantity.
5. Every property claim binds exact measurand, method, specimen, location, orientation, depth/volume, time and uncertainty.
6. Specimen representativeness is explicit and limited to evidence-backed scope.
7. Historical property evidence is never silently treated as current after state-changing operations.
8. Heterogeneity, gradients, uncertainty, missing transitions and contradictions are preserved.
9. Cross-owner evidence is consumed without duplicating physical models, genealogy or metrology.
10. The dossier is read-only and confers no certification or release authority.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
