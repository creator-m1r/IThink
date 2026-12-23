# AL-AR04-406 — Manufacturing Physical-Model Applicability, Process Regime & Transformation Evidence Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-405 · **Research dossier:** 105 · **Validation plan:** EXP-319 (84 scenarios)  
**Maturity:** L1 specification only. No physics solver, material database, process-parameter optimizer, digital twin, metrology system or manufacturing controller is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-406 is a read-only, manufacturing-domain assurance audit of the **applicability and evidential warrant of physical models used to explain or predict a specific manufacturing transformation**.

It asks:

> For this exact product configuration, material/lot and initial physical state, operation, machine/tool/fixture setup, process-parameter history, environmental and boundary conditions, and intended output characteristic — does the selected physical model have an explicit and sufficiently supported domain of applicability; are its constitutive relations, parameters, coupling assumptions and model fidelity traceable; are numerical and experimental verification/validation records fit for this intended use; and does the observed process/part evidence support the particular transformation claims being made?

The unit of assessment is not “the model is scientifically valid” in the abstract. It is the tuple:

`(model identity + version, intended use, manufacturing operation, product/feature, material state, equipment/setup, process regime, input/boundary conditions, output quantity, validation evidence, time scope)`.

AL-406 audits evidence and scope. It does not derive physical laws, select constitutive equations, solve PDE/ODE systems, run finite-element/CFD/DEM/phase-field models, estimate cutting parameters, predict tool life, infer root cause, qualify a process, certify a material, release a product or authorize production.

## 2. Why this is a distinct architectural gap

The repository already has broad canonical owners:
- **AL-136** — interdisciplinary physical modeling, dimensional analysis, physical mechanisms, multiphysics composition, structural analogy and transfer.
- **AL-140** — physical reasoning, dynamics, conservation, thermodynamics, heat transfer, fluids, constitutive/deformation, contact/friction, numerical integration and physical model validation.
- **AL-200** — multi-fidelity simulation, active experiment selection, calibration, uncertainty and simulation-to-real discrepancy.
- **AL-215** — physical-law ontology, fundamental parameters and admissible physical worlds.
- **AL-272-44** — generic scientific model construction, model applicability, mathematical formulation, solver governance, code/solution verification, calibration/validation and uncertainty.
- **AL-327** — causal mechanism discovery, interventions and counterfactual governance.
- **AL-380** — feature-level mechanistic claim decomposition and evidence quality.
- **AL-402** — manufacturing process stability, capability and performance claims.
- **AL-405** — manufacturing route, operation, machine/resource and execution readiness.

Creating another general physics engine, general simulator, generic model validation framework, generic causal reasoner or statistical process capability estimator would duplicate those owners.

**AL-406 owns the missing manufacturing-specific integration audit:** whether a physical-model claim is valid for a particular operation and material/equipment regime, whether the claimed physical transformation is bound to the exact feature and process history, whether observed measurements are commensurate with the model's predicted quantities, and whether the evidence is adequate for the declared engineering use.

## 3. Canonical ownership and boundaries

| Owner | Canonical responsibility | AL-406 relationship |
|---|---|---|
| AL-136 | General physical/multiphysics model construction and transfer | Consumes physical model structure, dimensional and transfer assessment |
| AL-140 | General physical reasoning, laws, constitutive relations, dynamics and validation | Consumes model and physical-law records; does not re-derive them |
| AL-200 | Multi-fidelity simulation, calibration, experiments and sim-to-real discrepancy | Consumes model-fidelity and experiment receipts |
| AL-215 | Physical law/parameter ontology and admissible parameter space | Consumes typed laws, parameters and admissibility constraints |
| AL-272-44 | Generic scientific model lifecycle, verification, validation and uncertainty | Consumes model credibility dossier; does not duplicate generic V&V |
| AL-327 | Causal mechanism discovery and intervention reasoning | Consumes causal/mechanism conclusions; does not infer root causes |
| AL-380 | Mechanism-feature claim and evidence quality | Consumes feature-level mechanism evidence |
| AL-114 / AL-186 | Measurement profile, calibration, uncertainty and propagation | Consumes metrology receipts and uncertainty |
| AL-400 / AL-401 | Measurement applicability and conformity decision-rule integrity | Consumes relevant measurement/decision scope only |
| AL-402 | Statistical process stability/capability/performance | Consumes applicable process evidence; does not calculate capability indices |
| AL-403 | Nonconformance genealogy, containment and CAPA | Consumes holds and affected-population restrictions |
| AL-404 | Product configuration, engineering baseline and effectivity | Consumes exact design/feature/material specification baseline |
| AL-405 | Process plan and resource readiness | Consumes exact operation, machine, tooling, fixture and setup identity |
| AL-386 | Evidence-to-decision authority and risk acceptance | Remains authority owner; AL-406 cannot approve use or release |

AL-406 must not create parallel physical-law, material-property, constitutive-model, solver, causal-mechanism, metrology, process-capability or product-release registries. It may form a transient joined projection from their owner-issued records.

## 4. Core distinctions that must never be collapsed

1. **Physical law vs constitutive relation:** conservation laws do not by themselves define material response; constitutive relations require material- and regime-specific evidence.
2. **Material designation vs material state:** grade/standard designation is not the complete state; composition, microstructure, heat treatment, temperature, strain, strain rate, porosity, anisotropy, moisture and history may matter.
3. **Material certificate vs constitutive dataset:** a certificate does not automatically validate a constitutive model or its parameter range.
4. **Nominal material property vs lot-specific property:** handbook values are not proof of actual lot response.
5. **Initial state vs boundary condition:** the two have distinct physical and mathematical roles.
6. **Process parameter vs physical state variable:** commanded speed, feed, force, temperature or pressure is not necessarily the realized local state.
7. **Commanded input vs measured input:** controller setpoint does not establish actual delivered energy, force, speed, flow or thermal history.
8. **Process regime vs process label:** “milling”, “welding”, “forming” or “printing” is too broad to establish model applicability.
9. **Model family vs model instance:** a finite-element, CFD, DEM or analytical method is not itself a fully specified model.
10. **Model fidelity vs model credibility:** finer mesh or more detailed geometry does not alone establish correctness.
11. **Code verification vs solution verification vs validation:** implementation correctness, numerical solution quality and agreement with physical reality are different claims.
12. **Calibration vs validation:** data used to tune parameters cannot independently validate the same model for the same claim without a justified protocol.
13. **Validation vs qualification:** validation evidence does not automatically authorize production or certify a process.
14. **Simulation output vs physical observation:** a computed field is not a measured physical field.
15. **Observed correlation vs confirmed mechanism:** a matching output does not prove that the proposed mechanism caused it.
16. **Model discrepancy vs measurement error:** disagreement may arise from model form, inputs, numerical error, measurement, boundary conditions or unmodeled physics.
17. **Parameter uncertainty vs model-form uncertainty:** they are not interchangeable.
18. **Aleatory variability vs epistemic uncertainty:** physical variation and incomplete knowledge require distinct treatment.
19. **Local agreement vs domain-wide validity:** validation at one point or regime does not establish global validity.
20. **Interpolation vs extrapolation:** predictions outside validated input ranges require explicit transfer argument and elevated uncertainty.
21. **Single-physics vs coupled multiphysics:** thermal, mechanical, chemical, electromagnetic, fluid and phase transformations may interact; omitted coupling must be declared.
22. **Sequential coupling vs fully coupled solution:** one-way transfer can omit feedback and cannot be silently described as fully coupled.
23. **Scale resolution vs scale representativeness:** a microscopic model may not represent the macroscopic component without justified homogenization or scale bridging.
24. **Continuum assumption vs discrete/material microstructure:** continuum models may fail where grain, particle, pore, chip or contact scales dominate.
25. **Equilibrium assumption vs transient response:** steady-state results do not prove transient start-up, ramp, dwell or shutdown behavior.
26. **Quasi-static vs dynamic loading:** inertial and rate effects cannot be omitted without justification.
27. **Isothermal vs non-isothermal process:** temperature-dependent response requires explicit thermal treatment.
28. **Elastic vs plastic vs viscoelastic/viscoplastic response:** the material regime and history determine which representation is relevant.
29. **Reversible vs irreversible transformation:** plastic deformation, phase change, curing, sintering, oxidation, diffusion and damage retain history.
30. **Surface state vs bulk state:** roughness, residual stress, hardness, microstructure and surface chemistry need not represent the bulk.
31. **Residual stress prediction vs residual stress measurement:** both require method, spatial resolution, uncertainty and depth/volume correspondence.
32. **Thermal field vs measured temperature:** sensor bandwidth, emissivity, contact, placement and response time shape observations.
33. **Force/torque signal vs local stress field:** an aggregate sensor does not uniquely identify a local field without an observation model.
34. **Geometric deviation vs physical cause:** dimensional error alone does not establish thermal, mechanical, tool-wear or fixture-deflection causation.
35. **Model output quantity vs measurement measurand:** their definitions, coordinate frames, spatial/temporal averaging and units must correspond.
36. **Pointwise validation vs field validation:** matching a few sensors does not validate an entire temperature/stress/velocity field.
37. **Process signature vs product characteristic:** a process signal is a proxy unless its relation to the product outcome is independently established.
38. **Material transformation vs final conformity:** physical plausibility does not establish conformity to drawing or acceptance rule.
39. **Process capability vs physical-model validity:** AL-402's statistical capability claim and AL-406's model applicability claim answer different questions.
40. **Digital representation vs synchronized physical state:** stale model inputs do not describe the current machine/workpiece state.
41. **Numerical convergence vs physical correctness:** a converged solver may solve the wrong or inapplicable model.
42. **Conservation residual vs model completeness:** a small residual does not prove all relevant physics are represented.
43. **Physical plausibility vs safety:** plausible predictions do not certify safe operating conditions.
44. **Evidence sufficiency vs decision authority:** AL-406 reports evidence status; authorization remains with competent authorities.

## 5. Formal audit contract

### 5.1 Manufacturing physical-model use record
`MPU = (use_id, intended_use, decision_context, product_baseline_ref, feature_or_region_ref, order_or_lot_scope, operation_ref, process_plan_ref, material_lot_ref, initial_state_ref, machine_setup_ref, process_history_ref, model_manifest_ref, output_claims, validation_requirements, authority_scope, time_scope, provenance)`

### 5.2 Model manifest (owner-issued)
`MM = (model_id, model_version, model_family, governing_relations_ref, constitutive_relations_ref, material_domain, process_domain, geometry_domain, parameter_domain, initial_conditions_ref, boundary_conditions_ref, coupling_graph_ref, scale_assumptions, solver_manifest_ref, numerical_verification_ref, calibration_protocol_ref, validation_protocol_ref, discrepancy_model_ref, uncertainty_record_ref, known_limitations, provenance)`

### 5.3 Physical transformation claim
`PTC = (claim_id, operation_ref, feature_ref, input_state_ref, output_state_ref, mechanism_feature_refs, predicted_quantities, spatial_temporal_support, coordinate_frame, model_use_ref, expected_effects, prohibited_or_unmodeled_effects, evidence_requirements, provenance)`

### 5.4 Process-history record
`PH = (operation_ref, event_sequence, commanded_parameters, measured_parameters, machine_state_refs, tool_state_refs, environment_refs, material_state_refs, timestamps, sampling_rates, clock_quality, missing_intervals, source_epochs, provenance)`

### 5.5 Observation and measurement record
`OBS = (observation_id, measurand_definition, feature_or_region_ref, method_ref, instrument_ref, calibration_ref, uncertainty_ref, spatial_resolution, temporal_resolution, coordinate_frame, sampling_support, filtering_and_processing, observed_at, raw_data_ref, provenance)`

### 5.6 Validation evidence record
`VE = (model_use_ref, intended_use_ref, validation_question, reference_data_refs, calibration_data_partition, independent_validation_partition, metrics, thresholds, uncertainty, residuals, discrepancy_assessment, domain_coverage, replication, reviewer, verdict, provenance)`

These are logical audit projections, not replacements for source-system schemas. Missing fields are explicit UNKNOWN, NOT_RECORDED, NOT_APPLICABLE or WITHHELD. A default must never silently fill a physical condition, parameter, unit, boundary or model domain.

## 6. End-to-end audit lifecycle

1. Pin exact product baseline, feature/region, lot/serial, operation, machine/setup and process-plan revision through AL-404/405.
2. Pin the intended use and decision consequence: explanation, screening, process development, parameter study, process monitoring, dimensional prediction, material-state prediction or another explicit purpose.
3. Resolve exact model identity/version and owner-issued model manifest.
4. Resolve physical-law and constitutive-relation identities from AL-136/140/215; do not reconstruct them locally.
5. Bind actual material lot/state and its property/constitutive evidence to the model domain.
6. Bind actual machine, tool, fixture, geometry, process parameters and realized process history.
7. Check units, frames, sign conventions, reference temperatures, time bases and spatial supports.
8. Check initial and boundary conditions against observed/authorized process conditions.
9. Check process regime: transient/steady, thermal, mechanical, chemical, fluid, phase, contact, rate and scale assumptions.
10. Check omitted physics and coupling direction; record whether omissions are justified for intended use.
11. Check model-domain coverage for material, geometry, process parameters, environment, machine configuration and output quantities.
12. Distinguish interpolation, boundary extrapolation and out-of-domain use.
13. Consume AL-272-44 code verification, solution verification, solver and numerical-error receipts.
14. Consume AL-200 calibration/validation separation, multi-fidelity and simulation-to-real discrepancy receipts.
15. Check validation reference data are independent of calibration data for the claim under assessment.
16. Bind predicted output quantities to exact measurands, features, coordinate frames and spatial/temporal averaging.
17. Consume AL-114/186 measurement method, calibration, uncertainty, bandwidth, resolution and traceability records.
18. Compare measured process signals and physical outcomes with predicted quantities using owner-issued metrics and uncertainty.
19. Check whether sensor observations can identify the claimed local physical quantity; reject unsupported inversion from aggregate signals.
20. Check conservation/balance and physical-invariant receipts from AL-140/272-44; do not infer model completeness from residuals alone.
21. Check sensitivity, parameter identifiability and correlated-input assumptions from model owners.
22. Separate parameter, input, numerical, measurement, model-form and process variability contributions.
23. Check spatial and temporal coverage; do not extrapolate sparse point observations into validated full fields.
24. Check scale bridging and transfer argument where microstructure, contact, particle, grain or component scales differ.
25. Check irreversible history variables, phase/heat-treatment state, accumulated damage, wear and prior processing.
26. Compare model predictions with observed input/output transformation and identify discrepancy class without claiming root cause.
27. Consume AL-380 feature-level mechanism evidence when the claim asserts a particular mechanism.
28. Consume AL-402 process capability evidence only for statistical process claims, not as a substitute for physical validation.
29. Consume AL-403 restrictions/holds and AL-386 authority conditions.
30. Assess intended-use adequacy and consequence-sensitive acceptance criteria from the competent model/engineering authority.
31. Produce a feature-operation-model evidence matrix with supported, conditional, contradicted, unknown and not-applicable relations.
32. Record exact limitations, unvalidated regimes, missing data and conditions under which use must abstain.
33. Detect change events invalidating the assessment: material lot, heat treatment, geometry, tool, fixture, machine, software, parameters, model revision, sensor method or environment.
34. Emit an immutable, version-pinned audit dossier and expiry/reassessment conditions.
35. Route model corrections or new experiment proposals to AL-136/140/200/272-44/327/380 owners; never self-modify the physical model.
36. Reassess only from new owner-authorized evidence and preserve prior verdict history.

## 7. Algorithms AL406.01–AL406.36

### AL406.01 — Pin manufacturing physical-model intended use
Resolve the exact use, consequence, product/feature, operation, material lot, equipment/setup, time scope and authority. Reject generic “model valid” requests without intended use.

### AL406.02 — Resolve canonical model identity and revision
Bind exact model, model family, owner, version, solver manifest and provenance. Prevent mutable aliases from silently changing the audited model.

### AL406.03 — Bind product feature and physical region
Map model outputs and transformation claims to AL-404 feature/region, coordinate frame, datum and configuration baseline.

### AL406.04 — Bind operation and realized process history
Consume AL-405 operation/setup and process-event history. Distinguish commanded setpoints from measured realized inputs.

### AL406.05 — Bind material lot and physical initial state
Resolve composition/specification, lot, heat treatment, microstructure/property records, temperature, strain/history, porosity/anisotropy or other relevant state variables.

### AL406.06 — Verify constitutive-relation applicability
Consume AL-136/140/215 constitutive records and check material class, state, temperature, rate, strain, phase and history range. Do not select or derive a constitutive law.

### AL406.07 — Verify physical-law and conservation contract
Check governing-law identity, applicable balance quantities, sign conventions, system boundary and source authority. Do not re-derive the governing equations.

### AL406.08 — Verify dimensional, unit and frame concordance
Check unit systems, dimensions, coordinate transforms, reference frames, time bases, sign conventions and quantity definitions across model, process and observation.

### AL406.09 — Verify initial-condition evidence
Check the initial physical state, provenance, time, spatial support and consistency with the workpiece/material history.

### AL406.10 — Verify boundary-condition realization
Check boundary/load/contact/thermal/flow/electromagnetic conditions against measured or owner-authorized process conditions; identify idealized assumptions.

### AL406.11 — Classify process regime and operating domain
Bind process family to explicit regime dimensions: transient/steady, temperature, rate, load, geometry, phase, flow, contact and scale.

### AL406.12 — Verify coupled-physics coverage
Check thermal-mechanical, fluid-thermal, chemical-mechanical, electromagnetic-thermal, phase-transformation or other declared coupling graph. Flag omitted feedback and one-way coupling.

### AL406.13 — Verify scale and continuum assumptions
Check whether continuum, discrete, microstructure, particle, grain, contact or homogenized representation is appropriate to the relevant feature and output.

### AL406.14 — Verify geometry and evolving-boundary correspondence
Check evolving workpiece/tool geometry, contact surfaces, free surfaces, material removal/deposition, deformation and coordinate mapping against the actual operation.

### AL406.15 — Verify irreversible history-state continuity
Check accumulated plastic strain, thermal cycles, phase fractions, curing, sintering, residual stress, damage, wear or other history variables where relevant.

### AL406.16 — Verify model-domain coverage
Compare actual material, geometry, process, machine, environment and parameter values with the model's validated applicability envelope.

### AL406.17 — Classify interpolation, extrapolation and out-of-domain use
Mark each input/output region as supported interpolation, boundary extrapolation, unsupported extrapolation or unknown. Do not silently widen validated domains.

### AL406.18 — Consume code and solution verification
Consume AL-272-44 receipts for implementation verification, mesh/time-step/solver convergence, numerical error and solver configuration. Numerical convergence is not physical validation.

### AL406.19 — Verify calibration/validation data separation
Check dataset identities, partitions, leakage, temporal/lot separation and reuse. Calibration observations cannot be counted as independent validation without explicit justified design.

### AL406.20 — Verify validation metric and intended-use threshold
Check validation question, response quantity, metric, threshold, uncertainty, domain coverage and decision consequence. Do not invent a universal acceptable error threshold.

### AL406.21 — Verify observation-operator correspondence
Check how model fields become sensor/inspection observations: location, volume, depth, time averaging, bandwidth, filtering, emissivity/contact and sensor response.

### AL406.22 — Verify metrology suitability and uncertainty
Consume AL-114/186 calibration, traceability, uncertainty, range, resolution, sampling and environmental evidence. Do not treat sensor output as ground truth.

### AL406.23 — Verify process-signal-to-physical-quantity mapping
Check whether force, torque, current, acoustic, vibration, temperature or energy signals can support the claimed local quantity through a validated observation/inversion model.

### AL406.24 — Verify spatial and temporal validation coverage
Check whether evidence covers relevant locations, depths, time intervals, transient peaks, gradients and output features. Sparse measurements do not validate an entire field.

### AL406.25 — Verify conservation and physical-invariant evidence
Consume mass, energy, momentum, charge or other relevant balance residuals and owner interpretation. A small residual does not prove omitted physics absent.

### AL406.26 — Verify sensitivity, identifiability and uncertainty decomposition
Consume owner-issued sensitivity/identifiability and uncertainty records; distinguish parameter, input, numerical, measurement, model-form and process variability.

### AL406.27 — Verify multiphysics and multiscale interface transfer
Check transferred variables, units, interpolation, conservation, temporal synchronization, interface conditions and feedback omissions between coupled models.

### AL406.28 — Verify irreversible material transformation claims
Check evidence for phase change, microstructure evolution, plastic deformation, curing, sintering, diffusion, oxidation, damage or other claimed transformation; do not infer from a process label.

### AL406.29 — Verify surface, subsurface and bulk outcome correspondence
Check whether roughness, residual stress, hardness, microstructure, porosity and dimensional measurements correspond to claimed depth/volume and spatial support.

### AL406.30 — Verify prediction-to-observation discrepancy classification
Compare owner-defined predicted and observed quantities with uncertainty; classify discrepancy without declaring a causal root cause.

### AL406.31 — Verify feature-level mechanism evidence
Consume AL-380 mechanism-feature evidence and ensure each asserted mechanism is supported at the exact product feature, operation and regime.

### AL406.32 — Verify manufacturing quality and capability boundary
Consume AL-402 process statistics and AL-403 restrictions only within their scopes. Do not equate physical-model validity with process capability or product conformity.

### AL406.33 — Verify change-triggered invalidation and reassessment
Detect changes to material lot/state, geometry, process, machine, tool, fixture, environment, sensors, model, solver or intended use that invalidate prior evidence.

### AL406.34 — Build operation-feature-model evidence matrix
Join exact operation, feature, physical claim, model domain, input state, validation, measurement and discrepancy evidence with provenance.

### AL406.35 — Build bounded physical-transformation evidence dossier
Report supported, conditional, contradicted, unknown and not-applicable claims; include uncertainty, scope, limitations, missing evidence and reassessment triggers.

### AL406.36 — Emit intended-use-bounded model applicability verdict
Return a read-only verdict for the exact tuple and time scope. Never certify the model universally, approve process use, release product or authorize production.

## 8. Invariants INV406-01–INV406-44

- **INV406-01:** Every assessment pins one intended use and its decision consequence.
- **INV406-02:** Model identity, version, owner and provenance are immutable within the assessment.
- **INV406-03:** Product feature/region and configuration baseline are explicit.
- **INV406-04:** Operation, setup and realized process history are bound to AL-405 evidence.
- **INV406-05:** Commanded inputs and measured realized inputs remain distinct.
- **INV406-06:** Material lot and initial physical state are explicit or UNKNOWN.
- **INV406-07:** Material designation/certificate does not substitute for constitutive evidence.
- **INV406-08:** Physical laws and constitutive relations remain separate typed entities.
- **INV406-09:** AL-406 consumes canonical physical laws/models; it does not create a duplicate physics engine.
- **INV406-10:** Units, dimensions, coordinate frames and time bases are explicit.
- **INV406-11:** Initial conditions and boundary conditions are separately represented.
- **INV406-12:** Process regime and model applicability domain are explicit.
- **INV406-13:** Coupled physics and omitted feedback are declared.
- **INV406-14:** Scale and continuum assumptions are explicit and use-bound.
- **INV406-15:** Geometry and evolving boundaries correspond to the assessed operation.
- **INV406-16:** Irreversible history variables are preserved when relevant.
- **INV406-17:** Validated domain is never silently widened by interpolation or extrapolation.
- **INV406-18:** Code verification, solution verification and validation are separate.
- **INV406-19:** Numerical convergence does not establish physical correctness.
- **INV406-20:** Calibration and independent validation evidence are distinguished.
- **INV406-21:** Validation is bound to intended use, output quantity, regime and threshold.
- **INV406-22:** Model outputs and measured measurands have explicit observation correspondence.
- **INV406-23:** Sensor uncertainty, bandwidth, resolution and spatial/temporal support are preserved.
- **INV406-24:** Aggregate process signals do not prove local fields without a validated observation model.
- **INV406-25:** Sparse point observations do not validate an entire spatial field.
- **INV406-26:** Conservation residuals do not alone prove model completeness.
- **INV406-27:** Parameter, input, numerical, measurement, model-form and process variability remain distinct.
- **INV406-28:** Multiphysics interface transfer preserves units, time, conservation and coupling semantics.
- **INV406-29:** Irreversible transformation claims require relevant physical evidence.
- **INV406-30:** Surface, subsurface and bulk claims preserve measurement depth/volume correspondence.
- **INV406-31:** Discrepancy classification does not become causal root-cause attribution.
- **INV406-32:** Mechanism-feature claims consume AL-380 evidence and preserve feature scope.
- **INV406-33:** AL-402 capability claims are not substituted for physical-model validation.
- **INV406-34:** AL-403 holds and restrictions remain binding and cannot be overridden.
- **INV406-35:** Every claim is supported, conditional, contradicted, unknown or not applicable; no implicit positive default.
- **INV406-36:** Unknown model domain or physical state never becomes supported.
- **INV406-37:** Model validity is local to the pinned model revision, intended use and domain.
- **INV406-38:** Model, material, geometry, equipment, process, sensor or environment changes trigger reassessment.
- **INV406-39:** Evidence timestamps, source epochs and process chronology are consistent.
- **INV406-40:** Every joined claim retains source provenance and transformation history.
- **INV406-41:** Uncertainty and model limitations accompany every reported prediction claim.
- **INV406-42:** Physical plausibility is not safety approval, process qualification or product conformity.
- **INV406-43:** AL-406 is read-only and cannot change models, process parameters, equipment or production state.
- **INV406-44:** Final verdict is bounded to exact intended use and does not confer decision authority.

## 9. Ten transient read-only projections

1. **ManufacturingPhysicalModelUseProjection:** intended use, product/feature, operation, lot, model version and decision consequence.
2. **MaterialStateAndConstitutiveApplicabilityProjection:** actual material state, property evidence, constitutive family and applicable domain.
3. **ProcessRegimeAndBoundaryConditionProjection:** realized inputs, initial/boundary conditions, transient regime and environmental context.
4. **MultiphysicsAndScaleAssumptionProjection:** coupled phenomena, interface variables, scale bridges, continuum assumptions and omitted feedback.
5. **ModelDomainAndTransferProjection:** validated domain, actual input point, interpolation/extrapolation and transfer limits.
6. **NumericalVerificationAndValidationProjection:** solver/code/solution verification, calibration/validation split, metrics and intended-use thresholds.
7. **ObservationAndMetrologyCorrespondenceProjection:** predicted quantity, measurand, sensor response, spatial/temporal support and uncertainty.
8. **PhysicalTransformationAndMechanismEvidenceProjection:** input/output material state, feature-level mechanisms, residuals and transformation observations.
9. **DiscrepancyUncertaintyAndChangeProjection:** discrepancy classes, uncertainty components, snapshot epochs and reassessment triggers.
10. **ManufacturingPhysicalModelApplicabilityDossierProjection:** bounded claim verdicts, provenance, limitations, owner decisions and expiry.

Projections are transient and read-only; they do not form a new material database, simulation platform, digital twin or production-control system.

## 10. Verdict vocabulary

**Identity and scope**
- `INTENDED_USE_NOT_PINNED`
- `MODEL_IDENTITY_OR_VERSION_UNRESOLVED`
- `PRODUCT_FEATURE_BINDING_MISSING`
- `OPERATION_OR_PROCESS_HISTORY_MISSING`
- `MATERIAL_STATE_UNRESOLVED`
- `MODEL_MANIFEST_INCOMPLETE`

**Physical applicability**
- `CONSTITUTIVE_DOMAIN_MATCH`
- `CONSTITUTIVE_DOMAIN_MISMATCH`
- `PROCESS_REGIME_MATCH`
- `PROCESS_REGIME_MISMATCH`
- `INITIAL_CONDITION_UNSUPPORTED`
- `BOUNDARY_CONDITION_UNSUPPORTED`
- `MULTIPHYSICS_COUPLING_INCOMPLETE`
- `SCALE_ASSUMPTION_UNSUPPORTED`
- `HISTORY_STATE_DISCONTINUITY`
- `MODEL_DOMAIN_SUPPORTED`
- `MODEL_DOMAIN_EXTRAPOLATION`
- `MODEL_OUT_OF_DOMAIN`

**Verification and validation**
- `CODE_VERIFICATION_MISSING`
- `SOLUTION_VERIFICATION_INCOMPLETE`
- `NUMERICAL_CONVERGENCE_NOT_DEMONSTRATED`
- `CALIBRATION_VALIDATION_LEAKAGE`
- `INDEPENDENT_VALIDATION_MISSING`
- `VALIDATION_INTENDED_USE_MISMATCH`
- `VALIDATION_THRESHOLD_UNDEFINED`
- `VALIDATION_DOMAIN_COVERAGE_INCOMPLETE`

**Observation and physical transformation**
- `OBSERVATION_OPERATOR_MISMATCH`
- `METROLOGY_EVIDENCE_INSUFFICIENT`
- `PROCESS_SIGNAL_NOT_IDENTIFYING_LOCAL_FIELD`
- `SPATIAL_TEMPORAL_COVERAGE_INSUFFICIENT`
- `CONSERVATION_EVIDENCE_INCOMPLETE`
- `UNCERTAINTY_DECOMPOSITION_INCOMPLETE`
- `TRANSFORMATION_CLAIM_SUPPORTED`
- `TRANSFORMATION_CLAIM_CONDITIONAL`
- `TRANSFORMATION_CLAIM_CONTRADICTED`
- `MECHANISM_FEATURE_EVIDENCE_MISSING`
- `MODEL_OBSERVATION_DISCREPANCY_UNRESOLVED`
- `CHANGE_REQUIRES_REASSESSMENT`

**Governance**
- `PHYSICAL_MODEL_APPLICABILITY_SUPPORTED_WITHIN_SCOPE`
- `PHYSICAL_MODEL_APPLICABILITY_CONDITIONAL`
- `PHYSICAL_MODEL_APPLICABILITY_NOT_SUPPORTED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts concern model-use evidence only. They are not process qualification, safety clearance, material certification, production release or product acceptance.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when intended use, model revision, material state, process regime, initial/boundary conditions, machine/setup or output measurand cannot be pinned; when units or frames are ambiguous; when the model's domain is unknown; when calibration/validation separation cannot be established; when no suitable independent validation evidence exists for a consequential use; when observation correspondence is absent; when metrology uncertainty or spatial/temporal support is unknown; when material/process changes invalidate evidence; or when the requested verdict would require AL-406 to derive laws, run solvers, infer causes, choose parameters, qualify a process or approve production.

## 12. Research-grounded principles and limitations

### 12.1 NASA-STD-7009B — Models and Simulations
NASA's public standard record identifies model/simulation lifecycle practices and credibility assessment, including uncertainty, sensitivity, validation and acceptance criteria set by the responsible program/project authority. It is a NASA standard, not a universal manufacturing requirement.
**AL-406 implication:** model credibility is use-specific and authority-bounded; the model owner must supply evidence and acceptance criteria.

### 12.2 NIST — Metrology for Additive Manufacturing Model Validation
NIST identifies multiphysics and data-driven models for metal additive processes (including powder-bed fusion and directed energy deposition) and emphasizes that models must be validated before use in process design or qualification decisions. It also notes the difficulty and cost of obtaining empirical validation data.
**AL-406 implication:** a physically plausible or computationally sophisticated model cannot be assumed validated; reference data and measurement capability are material to model use.

### 12.3 NIST — Inverse Method for Estimating Shear Stress in Machining
NIST describes an inverse method that estimates shear stress in the chip-tool contact region using temperature estimates/measurements and an empirical friction/contact model.
**AL-406 implication:** derived local fields depend on observation/inversion assumptions and experimental measurements; aggregate process signals cannot be treated as direct measurements of local stress.

### 12.4 ISO 23247 — Manufacturing digital twin framework
ISO 23247 describes observable manufacturing elements including personnel, equipment, material, process, facility, environment, product and supporting documents; Part 6:2026 specifies composition of integrated, unified and federated digital twins.
**AL-406 implication:** physical model evidence must be joined with actual process and material state, and federated representations must preserve identity, synchronization and provenance. The series does not prescribe one universal data protocol.

### 12.5 Limits
- Research summaries do not replace licensed standards, material handbooks, OEM manuals or process-specific engineering approval.
- The NIST machining paper is one method for one machining context, not a universal cutting model.
- Additive-manufacturing validation findings do not transfer automatically to machining, forming, welding, heat treatment, assembly or other processes.
- NASA-STD-7009 is a model-credibility reference, not a manufacturing certification standard.
- No universal acceptable error threshold, constitutive model, sensor placement, process window or material-property table is asserted.
- Validation for one intended use does not establish validity for another.
- A digital twin representation is not necessarily a validated predictive model.

## 13. Acceptance criteria

1. Exact intended use, model revision, product feature, operation and material lot are pinned.
2. Actual process history and physical initial/boundary conditions are traceable.
3. Constitutive, process-regime, coupling and scale assumptions are explicit and scoped.
4. Validated model domain is compared with the actual operation without silent extrapolation.
5. Code verification, solution verification, calibration and independent validation remain distinct.
6. Model outputs are commensurate with measured quantities and their spatial/temporal supports.
7. Measurement uncertainty and observation operators are included.
8. Physical transformation claims are feature- and operation-specific and evidence-backed.
9. Discrepancy is classified without unauthorized causal attribution.
10. Change events invalidate affected assessments and trigger owner-routed reassessment.
11. The dossier is read-only and does not approve model use or production.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
