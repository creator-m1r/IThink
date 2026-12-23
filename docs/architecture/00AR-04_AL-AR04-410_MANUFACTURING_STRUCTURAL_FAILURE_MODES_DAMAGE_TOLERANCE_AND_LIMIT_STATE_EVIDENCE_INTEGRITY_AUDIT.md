# AL-AR04-410 — Manufacturing Structural Failure Modes, Damage Tolerance & Limit-State Evidence Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-409 · **Research dossier:** 109 · **Validation plan:** EXP-323 (84 scenarios)  
**Maturity:** L1 specification only. No fracture-mechanics solver, fatigue-life calculator, crack-growth predictor, fitness-for-service engine, reliability calculator, failure-mode discovery engine or operational disposition is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-410 is a read-only evidence-integrity audit of **declared structural failure modes, damage-tolerance arguments and limit-state claims** for an exact physical asset, configuration epoch and intended use.

Central question:

> For this exact structure and service envelope, are the declared failure modes and limit states complete enough for the authorized assessment scope, and does each claim have a traceable, applicable, uncertainty-bounded evidence chain connecting physical damage/state, material properties, loading, inspection capability, model/test evidence, criteria and decision authority?

AL-410 checks the integrity of evidence behind claims concerning fatigue, fracture, plastic collapse, brittle fracture, instability, creep, corrosion, wear, erosion, fretting, joint failure, composite damage, leakage/containment, residual resistance and damage tolerance. Applicability depends on the structure and governing design basis; not every family applies to every asset.

## 2. Why AL-410 is distinct

- **AL-407** owns material state, properties, genealogy and their evolution.
- **AL-408** owns NDT capability, indication identity, coverage, sizing and progression evidence.
- **AL-409** owns structural configuration, boundary, load paths, member/joint response, stability and model/test credibility.
- **AL-410** owns the evidence contract that joins declared failure modes, damage-tolerance strategy, limit-state criteria, flaw assumptions, inspection capability, degradation evidence and residual-resistance claims.

AL-410 does not duplicate:
- AL-145 / AL-327 / AL-345 / AL-380: causal diagnosis, mechanism discovery, degradation attribution and feature-level mechanistic evidence.
- AL-136 / AL-140 / AL-215: physical laws and constitutive reasoning.
- AL-200 / AL-272: simulation, numerical methods, V&V and model lifecycle.
- AL-386: risk acceptance, safety authority and operational disposition.
- AL-403 / AL-404 / AL-405: manufacturing genealogy, configuration and process history.
- AL-114 / AL-186 / AL-400: metrology, uncertainty and measurement applicability.

### 2.1 Explicit scope boundaries

AL-410 **does not**:
- discover, enumerate or rank every physically possible failure mode;
- diagnose root cause or select a repair;
- calculate stress intensity, J-integral, CTOD, crack-growth rate, fatigue life or creep life;
- calculate residual strength, allowable load, safety factor, reliability or probability of failure;
- perform fitness-for-service or fracture-control engineering;
- determine inspection intervals, accept flaws or define proof-test loads;
- approve design, accept risk, release a hold or authorize operation.

It checks whether externally generated and authorized engineering evidence is correctly identified, applicable, traceable and bounded.

## 3. Essential ontology: concepts that must remain distinct

1. **Failure mode:** named form of loss of required function or integrity (for example fracture, buckling, leakage, excessive deformation).
2. **Physical mechanism:** physical process that can produce damage or loss of function (for example fatigue, corrosion, creep, wear, hydrogen-assisted cracking).
3. **Damage state:** observed or inferred physical condition at a defined time and location (crack, pit, delamination, wear scar, distortion).
4. **Limit state:** boundary between acceptable and unacceptable performance as defined by an authorized design/assessment basis.
5. **Failure event:** observed occurrence that a required function or integrity has been lost.
6. **Consequence/criticality class:** owner-authorized classification of effects if a failure occurs.
7. **Assessment result:** scoped engineering conclusion produced by the authorized analysis/test owner.
8. **Evidence-integrity verdict:** AL-410's bounded statement about whether the record supports the claim.

These are not synonyms. A mechanism can produce multiple damage states; one damage state can participate in multiple mechanisms; a limit state may be approached without a recorded failure event; a detected flaw does not by itself prove a failure mode has occurred.

## 4. Limit-state families and evidence obligations

| Family | Typical claim | Evidence obligations (not calculations by AL-410) |
|---|---|---|
| Ultimate strength / plastic collapse | Resistance to gross yielding, collapse or rupture | Governing criterion, load basis, material state, geometry, connection and model/test pedigree |
| Serviceability | Functional deformation, vibration, leakage, clearance or settlement | Functional requirement, reference state, service load, measurement/model and acceptance basis |
| Fatigue | Resistance under repeated/cyclic loading | Load spectrum, chronology, cycle counting, detail/material data, environment, method and uncertainty |
| Fracture / tearing | Resistance to flaw extension or unstable fracture | Flaw geometry, toughness, constraint, loading mode, residual stress, temperature and method validity |
| Buckling / instability | Resistance to local/member/global instability | Mode, imperfections, restraints, load state, model and governing criterion; consumes AL-409 |
| Creep / rupture | Time-dependent deformation or rupture resistance | Temperature, time, stress, material condition, environment and qualified data |
| Corrosion / section loss | Resistance with degradation and remaining geometry | Morphology, location, measurement, exposure history, rate provenance and approved method |
| Wear / erosion / fretting | Functional or dimensional loss from surface interaction | Contact, materials, environment, chronology, metrology and criterion |
| Joint failure | Connection-specific loss of load transfer | Joint family, geometry, process/installation, material, inspection and applicable criterion |
| Composite / layered damage | Delamination, matrix/fiber damage, debonding, impact | Layup, interfaces, process, impact/inspection, environment and validated evidence |
| Leakage / containment | Loss of pressure/fluid containment or leak-before-break claim | Pressure/fluid, flaw, wall, leakage path, detectability, inspection and authority |
| Reliability / probabilistic claim | Probability or reliability target | Population, distributions, dependence, censoring, model form, exposure and approved target basis |

This table is a classification aid, not a universal or exhaustive failure-mode list. Applicability and acceptance criteria come from the governing jurisdiction, contract, design basis and authorized engineering owner.

## 5. Formal evidence contracts

### 5.1 Failure-mode declaration (FMD)
`FMD = (asset_id, configuration_epoch, taxonomy_id, taxonomy_revision, mode_id, native_term, mapped_term, applicability, exclusion_rationale, consequence_owner_ref, design_basis_ref, authority, validity_interval, provenance)`

### 5.2 Limit-state claim (LSC)
`LSC = (claim_id, asset_id, region_or_component, configuration_epoch, limit_state_family, criterion_id, source_document, edition, clause, applicability_domain, load_case_refs, material_state_refs, geometry_refs, method_ref, acceptance_owner, claim_scope, validity_interval, provenance)`

### 5.3 Damage-tolerance strategy record (DTS)
`DTS = (strategy_id, asset_id, configuration_epoch, strategy_family, governing_basis, assumed_flaw_or_damage_basis, screening_method_ref, NDE_capability_ref, POD_ref, inspection_owner, service_life_basis, required_controls, exclusions, approval_ref, provenance)`

Strategy families may include damage tolerance, safe-life, fail-safe, fracture control, proof-test-based screening or other explicitly authorized program-specific approaches. These are not interchangeable labels; combinations and hierarchy must be preserved exactly as the governing basis defines them.

### 5.4 Fatigue evidence record (FER)
`FER = (claim_id, load_spectrum_ref, chronology, cycle_count_method, mean_stress_basis, stress_strain_history_ref, material_and_detail_refs, environment, temperature, surface_and_process_state, method_and_edition, uncertainty, validation_domain, source_epoch, provenance)`

### 5.5 Fracture evidence record (FrER)
`FrER = (claim_id, flaw_geometry_ref, flaw_orientation, flaw_location, material_toughness_ref, specimen_identity, constraint_state, loading_mode, residual_stress_ref, temperature, environment, loading_rate, fracture_parameter, test_method_and_edition, validity_checks, model_or_test_ref, uncertainty, source_epoch, provenance)`

### 5.6 Degradation evidence record (DER)
`DER = (asset_id, region, degradation_family, observed_state_ref, morphology, exposure_history, environmental_state, material_state_ref, measurement_refs, temporal_comparability, rate_evidence_ref, uncertainty, assessment_owner, provenance)`

### 5.7 Residual resistance claim (RRC)
`RRC = (claim_id, exact_damage_state, configuration_epoch, load_case_refs, material_state_refs, geometry_refs, model_or_test_ref, criterion_ref, uncertainty_ref, applicability_envelope, limitations, assessment_owner, provenance)`

### 5.8 Repair and proof-test record (RPTR)
`RPTR = (event_id, original_damage_ref, repair_or_test_type, procedure_revision, qualification_ref, materials_and_process_refs, pre_event_state, post_event_configuration, inspection_refs, test_protocol, acceptance_owner, approval_ref, uncertainty, provenance)`

### 5.9 Reliability/margin claim (RMC)
`RMC = (claim_id, target_definition, population_ref, distribution_assumptions, dependence_model_ref, censoring_and_exposure, model_form, uncertainty_interval, factor_and_margin_sources, governing_basis, owner, provenance)`

### 5.10 Failure-resistance evidence graph (FREG)
`FREG = (asset_id, configuration_epoch, declared_modes, limit_state_claims, damage_states, material_evidence, inspection_evidence, load_and_structure_evidence, model_test_evidence, support_edges, contradiction_edges, missing_obligations, change_triggers, verdicts, authority_routes, source_epoch)`

Contracts are read-only projections. They do not replace PLM, QMS, CMMS, NDE, materials, test, FEA, fracture-analysis, reliability or engineering-authority systems.

## 6. End-to-end audit lifecycle

1. Pin exact asset, serial/lot, assembly, region, configuration epoch, service environment and intended claim.
2. Resolve the authorized failure-mode taxonomy and governing design basis, preserving source-native terms and mappings.
3. Consume AL-407 material-state/property evidence, AL-408 damage/inspection/POD evidence and AL-409 structural/load-path/model evidence.
4. Distinguish failure mode, mechanism, damage state, limit state, failure event and consequence class.
5. Retrieve the owner-declared applicable failure-mode set and exclusions; report coverage gaps without inventing a universal taxonomy.
6. Resolve each limit-state claim to the exact criterion, edition, clause, domain, load basis and acceptance authority.
7. Separate ultimate, serviceability, fatigue, fracture, stability, creep, degradation, joint, composite and containment claims.
8. Audit fatigue evidence pedigree, including spectrum, sequence, cycle counting, mean stress, detail/material source and environment.
9. Audit fracture evidence pedigree, including flaw geometry/orientation, material toughness, constraint, loading mode, residual stress, temperature and test validity.
10. Audit plastic collapse, ductile tearing and unstable fracture as separate concepts and evidence claims.
11. Audit brittle-fracture transfer against thickness, temperature, constraint, rate, material condition and applicable test domain.
12. Consume AL-409 stability evidence and check that local/global instability claims match the exact mode, imperfection and restraint scope.
13. Audit time-dependent creep/rupture evidence without calculating time-to-failure or remaining life.
14. Audit corrosion morphology and measured section state without estimating corrosion rate or residual section capacity.
15. Audit wear, erosion and fretting as distinct degradation families with traceable contact and exposure evidence.
16. Audit joint-family-specific failure claims against actual installed/process state and qualified evidence.
17. Audit composite/layered damage claims against layup, interface, manufacturing and inspection evidence.
18. Audit leak-before-break/containment claims for leakage path and detectability, not merely fracture resistance.
19. Identify the approved damage-tolerance strategy and preserve any strategy combinations, hierarchy and program-specific restrictions.
20. Verify the assumed initial flaw/damage basis and its connection to AL-408 inspection capability, POD and screening evidence.
21. Check inspection interval claims only for provenance and owner authority; do not select or calculate intervals.
22. Bind crack-growth/degradation outputs to externally supplied model/data, uncertainty and validation domain; do not calculate growth.
23. Audit residual-resistance claims against the exact damage state, configuration, load, material and model/test record.
24. Check whether interacting flaws, multiple-site damage and common-cause degradation have an explicit owner assessment.
25. Preserve original damage and history through repair; link repair qualification, post-repair inspection and new configuration epoch.
26. Audit proof-test identity, protocol, calibration, criteria, post-test inspection and transfer limits.
27. Check material toughness transferability across heat/lot, orientation, thickness, product form, temperature, rate and aging.
28. Check specimen-to-component transfer for geometry, scale, constraint, orientation, residual state and loading similarity.
29. Check fracture parameters (K, J, CTOD, R-curve or others) against method, specimen geometry and validity records; never recompute them.
30. Audit probabilistic reliability claims for population, distributions, dependence, censoring, model form and interval semantics.
31. Audit safety-factor/margin provenance without calculating or endorsing the value.
32. Separate uncertainty sources and detect missing, duplicated or unjustified conservatism.
33. Consume consequence/criticality classification from the authorized owner; do not assign risk rank.
34. Bind service-life claims to actual operating envelope, cycles, transients, environment, maintenance and inspection chronology.
35. Detect changes that invalidate affected claims and preserve historical assessments as immutable epochs.
36. Emit a per-mode/per-limit-state evidence dossier with support, contradiction, missing obligations, abstentions and owner routing.

## 7. Algorithms AL410.01–AL410.36

### AL410.01 — Resolve structural failure-resistance claim identity
Pin exact asset, configuration epoch, component/region, claimed resistance property, limit-state family, intended use and decision owner.

### AL410.02 — Resolve authorized failure-mode taxonomy
Consume the governing design basis and owner-maintained failure-mode taxonomy; preserve native terms, mappings, exclusions and taxonomy version.

### AL410.03 — Separate failure mode, mechanism, damage and limit state
Represent them as distinct linked concepts; never infer one directly from another without evidence and an explicit relation.

### AL410.04 — Audit failure-mode coverage declaration
Check that the responsible design authority declared the applicable modes for the exact structure and service environment; do not discover or rank modes.

### AL410.05 — Audit limit-state definition and criterion provenance
Bind each ultimate, serviceability, fatigue, fracture, stability, leakage, deformation or other limit state to an approved criterion, edition, clause and applicability.

### AL410.06 — Audit ultimate-limit-state evidence continuity
Trace load/resistance basis, failure criterion, configuration, model/test evidence, factors and authority for the specific ultimate claim.

### AL410.07 — Audit serviceability-limit-state evidence continuity
Trace functional requirements, displacement/vibration/leakage/clearance criteria, service loads and relevant operating states.

### AL410.08 — Audit fatigue assessment evidence pedigree
Bind stress/strain history, cycles, spectrum, mean stress, environment, material condition, detail category or curve source, sequence and assessment method.

### AL410.09 — Audit fracture-assessment evidence pedigree
Bind flaw geometry, orientation, location, material toughness, constraint, loading mode, residual stress, temperature, environment and analysis/test provenance.

### AL410.10 — Audit plastic collapse and ductile tearing evidence scope
Check whether the claim distinguishes yielding, plastic collapse, stable tearing and instability, and whether the method's material/geometry validity is evidenced.

### AL410.11 — Audit brittle fracture and transition behavior evidence
Check temperature, thickness, constraint, loading rate, microstructure, toughness transition and test validity; do not transfer a toughness value outside its domain.

### AL410.12 — Audit buckling and instability limit-state mapping
Consume AL-409 stability evidence and verify that the governing mode, imperfection basis, restraint, load regime and criterion are linked to the claim.

### AL410.13 — Audit creep and time-dependent resistance evidence
Check material state, temperature/time history, stress exposure, environment, data pedigree and approved creep/rupture criterion; do not calculate life.

### AL410.14 — Audit corrosion and section-loss limit-state evidence
Bind corrosion morphology, location, rate-history evidence, remaining geometry, environment and approved assessment method; do not estimate corrosion rate.

### AL410.15 — Audit wear, erosion and fretting limit-state evidence
Distinguish mechanisms and bind contact conditions, material pairing, environment, exposure chronology, measurements and governing acceptance basis.

### AL410.16 — Audit joint-specific failure-mode evidence
Check bolt fracture/slip/bearing/pull-through, weld fracture/tear-out, bondline failure, pin shear/bearing and other joint-specific claims against family-specific evidence.

### AL410.17 — Audit composite and layered-structure failure evidence
Preserve delamination, matrix cracking, fiber failure, debonding, impact damage, interlaminar response and layup/process traceability where applicable.

### AL410.18 — Audit leak-before-break and containment claims
Check crack/flaw, wall thickness, pressure, fluid, leak detectability, leakage path, inspection capability and authority evidence; never infer containment from fracture-only data.

### AL410.19 — Audit damage-tolerance design-basis identity
Pin whether the governing approach assumes flaws, damage screening, safe-life, fail-safe, fracture control, proof test or another approved strategy; preserve combinations and scope.

### AL410.20 — Audit initial-flaw and assumed-damage basis
Bind assumed initial flaw/damage size and location to approved NDE capability, POD/screening method, manufacturing threat or explicit owner rule.

### AL410.21 — Audit inspection interval and detectability linkage
Consume AL-408 POD, coverage, sizing and inspection-event evidence; check that any interval claim belongs to the authorized inspection owner and method domain.

### AL410.22 — Audit crack-growth and degradation evidence lineage
Bind externally calculated/measured progression to source data, material/environment, load spectrum, crack geometry, model version, uncertainty and validation domain; do not calculate growth.

### AL410.23 — Audit residual-strength claim lineage
Check exact damage/flaw state, configuration, load case, material state, structural model/test, criterion and uncertainty behind residual-strength statements.

### AL410.24 — Audit multiple-site and interacting-damage claims
Check whether nearby/linked flaws, interacting cracks, multiple damage sites, common-cause degradation and load redistribution were considered by the owner; do not perform interaction calculations.

### AL410.25 — Audit repair and disposition basis
Bind repair procedure, qualification, material/process, geometry, inspection, residual stress and post-repair configuration to the approved disposition and authority.

### AL410.26 — Audit proof-test and screening evidence
Check test article identity, proof load/pressure, instrumentation, calibration, acceptance criterion, damage introduction risk, post-test inspection and transfer limits.

### AL410.27 — Audit material toughness and property transferability
Consume AL-407 property records; compare heat/lot, orientation, thickness, product form, temperature, rate, aging, environment and specimen validity.

### AL410.28 — Audit specimen-to-component transfer evidence
Check geometry, constraint, scale, orientation, residual state, loading mode and boundary similarity between test coupon/subcomponent and actual component.

### AL410.29 — Audit fracture-mechanics parameter validity
Check whether K, J, CTOD, R-curve or other parameters are used within their assumptions and validity domain; do not derive or recompute them.

### AL410.30 — Audit probabilistic reliability claim provenance
Bind distributions, dependence, data population, censoring, model form, exposure, confidence/credible intervals and approved target basis; do not compute failure probability.

### AL410.31 — Audit safety factor and margin provenance
Check source, definition, factors, characteristic values, combinations, sign convention and governing authority; do not calculate or endorse margins.

### AL410.32 — Audit uncertainty and conservatism treatment
Distinguish measurement, material, geometry, load, model, inspection and statistical uncertainty; detect omitted, duplicated or unjustified conservatism claims.

### AL410.33 — Audit failure consequence and criticality classification
Consume authorized consequence/criticality classification and its scope; do not assign severity, risk rank or acceptability.

### AL410.34 — Audit service-life and exposure-envelope applicability
Bind the claim to service life, operating envelope, environment, cycles, transients, maintenance, inspection and foreseeable off-nominal exposure.

### AL410.35 — Audit change-triggered reassessment obligations
Detect changes in material, process, geometry, loading, environment, flaw state, repair, inspection capability or governing criteria that invalidate prior evidence.

### AL410.36 — Emit failure-resistance evidence dossier
Produce read-only per-mode/per-limit-state claim maps, applicability, conflicts, gaps, unknowns, owner referrals and explicit non-authorization.

## 8. Invariants INV410-01–INV410-45

01. **INV410-01:** Failure mode, physical mechanism, damage state, limit state, consequence class and decision are separate typed entities.
02. **INV410-02:** Every claim is pinned to an exact physical asset, configuration epoch, region and intended use.
03. **INV410-03:** The governing taxonomy and design basis are versioned and owner-authorized.
04. **INV410-04:** AL-410 audits declared coverage; it does not discover, rank or assert exhaustiveness of failure modes.
05. **INV410-05:** Each limit state has a named criterion, source edition, clause, applicability domain and approval owner.
06. **INV410-06:** Ultimate and serviceability limit states are never treated as interchangeable.
07. **INV410-07:** Strength, stiffness, stability, ductility, toughness, fatigue resistance and leak tightness are distinct properties.
08. **INV410-08:** Observed damage does not automatically establish a particular failure mechanism.
09. **INV410-09:** A mechanism hypothesis does not automatically establish that a limit state has been reached.
10. **INV410-10:** An exceeded criterion and a structural failure event are distinct claims with separate evidence.
11. **INV410-11:** Failure-mode omission is reported as a coverage gap, not silently interpreted as absence of risk.
12. **INV410-12:** Fatigue claims preserve load spectrum, cycle counting method, sequence, mean stress, environment and material/detail pedigree.
13. **INV410-13:** Fracture claims preserve flaw dimensions, orientation, location, toughness domain, constraint, loading mode and residual state.
14. **INV410-14:** Plastic collapse, stable tearing and unstable fracture remain separate assessment concepts.
15. **INV410-15:** Brittle-fracture evidence preserves temperature, thickness, constraint, rate and material transition domain.
16. **INV410-16:** Stability claims consume AL-409 evidence and cannot be inferred from a strength-only assessment.
17. **INV410-17:** Creep/rupture claims preserve time-temperature-stress history and material/environment domain.
18. **INV410-18:** Corrosion evidence distinguishes uniform loss, pitting, grooving, crevice, galvanic and other morphology where source records do.
19. **INV410-19:** Wear, erosion and fretting remain distinct degradation categories unless an owner-approved mapping says otherwise.
20. **INV410-20:** Joint failure evidence is family-specific and configuration-specific.
21. **INV410-21:** Composite and layered structures preserve layup, interface, process, impact and damage-mode evidence where applicable.
22. **INV410-22:** Leak-before-break claims require leak-path and detectability evidence; fracture resistance alone is insufficient.
23. **INV410-23:** Damage-tolerance strategy is explicitly identified; safe-life, fail-safe, proof-test and damage-tolerance arguments are not conflated.
24. **INV410-24:** Assumed initial flaw/damage is tied to approved inspection capability, threat basis or design rule.
25. **INV410-25:** Inspection intervals and POD claims consume AL-408 evidence and remain with the authorized inspection owner.
26. **INV410-26:** Crack-growth results are externally sourced evidence; AL-410 never calculates crack growth or remaining life.
27. **INV410-27:** Residual-strength claims are scoped to exact flaw, damage, configuration, load and material state.
28. **INV410-28:** Multiple-site damage/interacting flaws cannot be excluded merely because each indication is individually below a threshold.
29. **INV410-29:** Repair evidence does not erase original damage, pre-repair history or prior assessments.
30. **INV410-30:** Proof-test success does not prove absence of all flaws or unlimited future life.
31. **INV410-31:** Material toughness is not transferable across heats, orientations, thicknesses, temperatures or product forms without a qualified transfer argument.
32. **INV410-32:** Specimen-to-component transfer requires explicit constraint, geometry, scale, orientation and load similarity evidence.
33. **INV410-33:** K, J, CTOD and R-curve values retain method, validity checks, specimen geometry and test provenance.
34. **INV410-34:** Probabilistic claims preserve population, distribution, dependence, censoring, model form and interval semantics.
35. **INV410-35:** Safety factors and margins retain governing source and definitions; AL-410 does not calculate or endorse them.
36. **INV410-36:** Uncertainty sources remain distinguishable; conservative assumptions are not counted twice without explicit rationale.
37. **INV410-37:** Criticality and consequence classes are consumed from authorized owners, not invented by AL-410.
38. **INV410-38:** Service-life claims preserve actual exposure, environment, cycles, transients, maintenance and inspection history.
39. **INV410-39:** Any material, geometry, process, load, environment, damage or criteria change triggers claim applicability review.
40. **INV410-40:** Unknown, unassessed, not applicable, not detected, not present and below criterion are different states.
41. **INV410-41:** A missing record is not proof that an inspection, analysis, repair or control did not occur; it is an evidence gap.
42. **INV410-42:** Conflicting valid evidence is preserved and escalated; it is not averaged or silently discarded.
43. **INV410-43:** Historical verdicts remain immutable and are superseded only by a new evidence epoch.
44. **INV410-44:** An audit verdict is not a fitness-for-service assessment, certification, design approval or risk acceptance.
45. **INV410-45:** AL-410 cannot authorize continued operation, release a hold, set inspection intervals or approve a repair.

## 9. Transient read-only projections

1. **`FailureModeCoverageProjection`** — Authorized taxonomy version, declared modes, applicability, exclusions, owner and coverage gaps.
2. **`LimitStateClaimProjection`** — Limit-state family, criterion source/edition/clause, subject, configuration epoch and authority.
3. **`FatigueEvidenceProjection`** — Spectrum, cycles, sequence, stress history references, material/detail source and method validity.
4. **`FractureEvidenceProjection`** — Flaw state, toughness evidence, constraint, loading mode, residual state and method validity.
5. **`DamageToleranceStrategyProjection`** — Approved strategy, assumed flaw basis, inspection/POD linkage, screening and service-life envelope.
6. **`DegradationEvidenceProjection`** — Creep, corrosion, wear, erosion, fretting and time/environment exposure evidence.
7. **`ResidualResistanceClaimProjection`** — Damage-specific residual resistance claim, exact state, model/test evidence and applicability.
8. **`RepairAndProofTestProjection`** — Original damage, repair/proof procedure, qualification, inspection, post-event state and transfer scope.
9. **`ReliabilityAndMarginProjection`** — Reliability/margin claim provenance, uncertainty, distributions, dependence and owner authority.
10. **`FailureResistanceClaimGraphProjection`** — Per-mode/per-limit-state support, contradiction, missing evidence, change triggers and bounded verdict.

Each projection is assessment-epoch-bound, reproducible from source receipts, and never a second source of truth.

## 10. Verdict vocabulary

- `FAILURE_RESISTANCE_EVIDENCE_SUPPORTED_WITHIN_SCOPE` — declared claim has traceable applicable evidence within the stated envelope.
- `FAILURE_RESISTANCE_EVIDENCE_CONDITIONAL` — limitations remain explicit and bounded; no acceptance decision is implied.
- `FAILURE_RESISTANCE_EVIDENCE_NOT_SUPPORTED` — critical claim/evidence links are absent, contradictory or outside applicability.
- `FAILURE_CLAIM_SUBJECT_UNRESOLVED` — exact asset/configuration/region cannot be pinned.
- `FAILURE_MODE_COVERAGE_INCOMPLETE` — owner-declared coverage has unresolved omissions.
- `LIMIT_STATE_CRITERION_OUT_OF_SCOPE` — criterion is not applicable to the exact structure or claim.
- `LIMIT_STATE_FAMILY_MISMATCH` — wrong or conflated limit-state family.
- `FATIGUE_HISTORY_INCOMPLETE` — spectrum, chronology, cycle method or material/detail pedigree is missing.
- `FRACTURE_INPUT_PROVENANCE_INCOMPLETE` — flaw, toughness, constraint, residual state or loading provenance is incomplete.
- `FRACTURE_PARAMETER_VALIDITY_UNRESOLVED` — parameter/test validity evidence is insufficient.
- `TOUGHNESS_TRANSFER_UNSUPPORTED` — toughness transfer lacks domain/similarity evidence.
- `DAMAGE_TOLERANCE_STRATEGY_CONFLATED` — distinct strategies were merged or mislabeled.
- `INITIAL_FLAW_BASIS_UNSUPPORTED` — assumed flaw basis lacks an authorized source or screening link.
- `INSPECTION_CAPABILITY_LINK_INCOMPLETE` — POD/coverage/sizing evidence does not support the stated screening premise.
- `RESIDUAL_STRENGTH_STATE_MISMATCH` — claim does not represent the exact damage/configuration state.
- `INTERACTING_DAMAGE_COVERAGE_INCOMPLETE` — interaction/multiple-site obligation lacks owner evidence.
- `DEGRADATION_EVIDENCE_OUT_OF_SCOPE` — degradation data/method does not cover material/environment/exposure.
- `SPECIMEN_TRANSFER_UNSUPPORTED` — specimen-to-component transfer is unsubstantiated.
- `REPAIR_HISTORY_INCOMPLETE` — original damage, repair or post-repair evidence chain is broken.
- `RELIABILITY_DEPENDENCE_UNRESOLVED` — dependence/common-cause/population assumptions are unsupported.
- `MARGIN_PROVENANCE_INCOMPLETE` — factor/margin basis cannot be reconstructed.
- `SERVICE_EXPOSURE_HISTORY_INCOMPLETE` — actual service envelope/history is incomplete.
- `REASSESSMENT_TRIGGER_MISSED` — change invalidates a claim without new assessment epoch.
- `EVIDENCE_CONFLICT_SUPPRESSED` — contradictory evidence has been hidden or silently averaged.
- `BELOW_CRITERION_CLAIM_UNSUPPORTED` — below-threshold statement lacks criterion/uncertainty basis.
- `FAIL_SCOPE_BOUNDARY` — AL-410 performs discovery, calculation, sizing, diagnosis or unauthorized decision.
- `FAIL_AUTHORITY_BOUNDARY` — AL-410 approves design, accepts risk, releases hold, sets inspection interval or authorizes operation.
- `ABSTAIN_REQUIRED` — evidence cannot warrant the requested claim.
- `NOT_ASSESSABLE` — subject, basis or evidence is too incomplete for a scoped verdict.

Verdicts are evidence-integrity judgments only. They are not fitness-for-service, fracture-control approval, design acceptance, certification, allowable-load determinations or permission to operate.

### Additional specialized verdict tokens

- `FAILURE_CONCEPTS_COLLAPSED` — failure mode, mechanism, damage or limit state are conflated.
- `FAILURE_TAXONOMY_MAPPING_LOSS` — mapping omits or distorts the source-native taxonomy term.
- `EVIDENCE_ABSENCE_MISINTERPRETED` — missing record is treated as proof that an event/control did not exist.
- `RESISTANCE_PROPERTY_CONFLATION` — distinct strength, stiffness, toughness, ductility or related properties are conflated.
- `LIMIT_STATE_LOAD_BASIS_INCOMPLETE` — criterion is not linked to its governing load/combination basis.
- `FRACTURE_CONCEPT_MISMATCH` — plastic collapse, tearing, toughness or unstable fracture are incorrectly substituted.
- `STABILITY_COVERAGE_INCOMPLETE` — instability claim lacks the required mode-specific evidence.
- `CREEP_EVIDENCE_OUT_OF_SCOPE` — time-dependent claim lacks applicable material/exposure evidence.
- `CORROSION_MORPHOLOGY_LOSS` — distinct corrosion morphologies were collapsed without justification.
- `MATERIAL_DOMAIN_MISMATCH` — material evidence was transferred across incompatible material classes.
- `LEAK_BEFORE_BREAK_EVIDENCE_INCOMPLETE` — leak path or detectability evidence is missing.
- `PROOF_TEST_CLAIM_OVERREACH` — proof-test result is generalized beyond its demonstrated scope.
- `DAMAGE_HISTORY_ERASURE` — repair or record transformation erased original damage history.
- `CONSERVATISM_BASIS_UNSUPPORTED` — conservatism is asserted without an explicit, traceable basis.

## 11. Research dossier 109

Research basis is recorded in `docs/sources/109_FAILURE_MODES_DAMAGE_TOLERANCE_LIMIT_STATES_AND_FRACTURE_EVIDENCE.md`. It includes NASA-STD-5019A with Change 4 (active NASA record, revalidated 2025), NASA-STD-5009C for NDE/POD supporting fracture control, ASTM E1820 fracture-toughness test method (edition must be verified against licensed current catalogue at project adoption), and explicit domain limitations. These sources are not universal design codes.

## 12. Acceptance criteria

1. Exact asset, region, configuration epoch and intended use are pinned.
2. Authorized taxonomy and failure-mode coverage declaration are versioned and traceable.
3. Every limit-state claim is linked to an applicable approved criterion and authority.
4. Failure mode, mechanism, damage, limit state and failure event remain distinct.
5. Fatigue/fracture/degradation/damage-tolerance evidence preserves input pedigree and validity domain.
6. Inspection/POD assumptions consume AL-408 evidence and remain under inspection-owner authority.
7. Structural/load-path/model evidence consumes AL-409 receipts and matches the exact damage state.
8. Material property transfer and specimen-to-component transfer are explicitly justified.
9. Repair, proof test, service history and changes preserve original history and trigger reassessment where applicable.
10. Conflicting evidence, uncertainty, exclusions and abstentions remain visible.
11. No fracture/fatigue/reliability/fitness-for-service calculation or unauthorized disposition is performed.
12. No claim of exhaustive failure-mode discovery or structural safety certification is made.

## 13. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
