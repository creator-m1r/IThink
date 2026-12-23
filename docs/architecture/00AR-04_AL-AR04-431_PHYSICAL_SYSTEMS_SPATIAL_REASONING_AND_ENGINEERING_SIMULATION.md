# AL-AR04-431 — Physical Systems Intelligence, Spatial Reasoning & Engineering Simulation

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-430 · **Research dossier:** 130 · **Validation plan:** EXP-344 (96 authored scenarios)  
**Maturity:** L1 specification only. No production physics engine, CAD kernel, solver or synchronized digital twin is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-431 specifies the capability to represent and reason about physical systems and spatial structures: geometry and topology, reference frames, assemblies, constraints, kinematics, dynamics, material behavior, contact, energy, multiphysics, numerical simulation, model verification and validation, uncertainty, and digital-twin synchronization.

The objective is not merely to render a 3D scene or produce a plausible animation. IThink must know what physical system is represented, what was idealized or omitted, which equations and boundary conditions are used, what numerical method produced a prediction, how the prediction was checked, and for which real-world use the model has evidence of adequacy.

## 2. Architectural ownership and boundaries

- **AL-423:** world model, entities, relations, events and temporal provenance.
- **AL-424:** concepts, abstraction, generalization and analogy.
- **AL-428:** creative problem framing and candidate engineering concepts.
- **AL-429:** empirical scientific inquiry, experiments, measurements and evidence synthesis.
- **AL-430:** mathematical structures, formal derivations, exact and numerical reasoning.
- **AL-431:** physical-system representation, spatial frames, geometry/topology, assembly constraints, kinematics, dynamics, constitutive models, simulation, model V&V, uncertainty integration and digital-twin synchronization.
- **AL-421:** evidence quality and claim assessment.
- **AL-417:** observation and outcome verification.
- **AL-413:** durable model and knowledge governance.
- **AL-427:** value-based alternative selection.
- **AL-416:** action planning and CAN/MAY/SHOULD authorization.
- **AL-386:** operational risk acceptance and authority.
- **AL-420:** cognitive orchestration.

AL-431 consumes mathematical methods from AL-430 and empirical evidence from AL-429; it does not replace either. It supplies scoped physical predictions and engineering evidence to the wider cognitive architecture. It does not certify products, replace a licensed engineer, or directly actuate equipment.

## 3. Epistemic layers: object, model, simulation and twin

The following must remain separate:
1. **Physical asset/process:** the real object or process, with identity, configuration and time.
2. **Observation:** sensor, inspection, measurement or experiment record with uncertainty and provenance.
3. **Nominal design representation:** intended CAD geometry, materials, dimensions and constraints.
4. **As-manufactured/as-operated representation:** measured or observed condition, not assumed equal to nominal design.
5. **Conceptual physical model:** selected bodies, phenomena, idealizations and system boundaries.
6. **Mathematical model:** equations, constitutive laws, constraints and conditions.
7. **Computational model:** executable discretization, algorithms, solver and software versions.
8. **Simulation result:** computed prediction with convergence and error status.
9. **Digital twin:** versioned digital representation associated with an identified physical asset/process and synchronized with relevant observations over time.

A static CAD assembly is not automatically a digital twin. A simulation is not an observation. A visually convincing rendering does not establish physical fidelity.

## 4. Physical system contract

Every model declares intended use, decision context, system boundary, environment, quantity of interest, operating envelope, required accuracy, relevant physical phenomena, excluded phenomena, assumptions, idealizations, material and parameter sources, initial/boundary conditions, validation evidence, uncertainty budget, hazard class and authorized users.

Model fidelity is purpose-dependent. A model adequate for visualization may be inadequate for stress analysis, thermal prediction, collision clearance or safety-critical decisions. Credibility must be assessed against intended use and consequences of error.

## 5. Spatial representation and geometry

Spatial entities use explicit reference frames: world, assembly, component, joint, tool, sensor and measurement frames. Each frame declares origin, axes, handedness, units, parent frame and transform provenance. Position, orientation, velocity and acceleration preserve their frame semantics.

Geometry and topology are distinct. Geometry describes metric shape; topology describes connectivity and adjacency. Solids, shells, surfaces, curves, meshes, features, tolerances and geometric constraints retain identity and provenance through transformations and exchange.

Nominal CAD geometry, scanned point clouds, registered inspection geometry, tessellated meshes and idealized simulation bodies are separate representations. Registration error and conversion loss remain visible.

## 6. Assemblies, constraints and kinematics

Assemblies are typed graphs of components and relations. Joints and mates constrain relative motion; the system derives degrees of freedom from the constraint structure and detects redundancy, inconsistency, under-constraint, over-constraint and singularity.

Kinematics describes configuration and motion without requiring forces. Forward kinematics maps generalized coordinates to pose; inverse kinematics finds configurations for a target pose and may return multiple solutions, no solution or singular branches. Joint limits, reachability, collision constraints and frame conventions are explicit.

Motion representation may use time-indexed or parameterized positions and orientations. ISO 10303 kinematics resources provide a relevant exchange vocabulary for mechanical-product kinematics and motion.

## 7. Mechanics, materials and multiphysics

Dynamic models declare mass and inertia, force and torque conventions, constraints, initial conditions, loads, damping, friction, contact, actuation and environment. Energy, work, power and momentum balances state system boundaries and sign conventions.

Constitutive models identify material, source, temperature/rate range, anisotropy, plasticity, damage and validity limits. Linear elasticity must not be extrapolated beyond its domain. Contact regularization and numerical penetration are computational devices, not automatically physical deformations.

Thermal, fluid, electrical, magnetic and coupled multiphysics models declare exchanged variables and interface conditions. The architecture must not imply that one constitutive law applies universally across materials or operating regimes.

## 8. Numerical simulation lifecycle

A simulation run records model and geometry versions; governing equations; mesh/element/grid/particle formulation; spatial and temporal discretization; initial and boundary conditions; solver family, formulation and version; tolerances, iteration limits and convergence criteria; precision, resource budget and execution environment; residuals, conservation checks and warnings; output quantities, uncertainty and provenance.

Mesh/time-step refinement and solution verification are assessed for the quantity of interest. Solver convergence is not physical validation. Numerical stability is not the same as physical stability. A non-convergent or resource-limited run remains auditable, not silently discarded.

## 9. Verification, validation and uncertainty quantification

**Verification:** whether the mathematical/computational model has been formulated and solved/implemented correctly, including code verification, solution verification, units, constraints, benchmark cases and numerical error.

**Validation:** whether the model is sufficiently accurate for its stated intended use in comparison with physical observations or experiments.

**Uncertainty quantification:** how input, parameter, boundary, model-form and numerical uncertainty affect quantities of interest.

These are distinct and iterative activities. Validation claims are scoped to the tested operating envelope, observables and accuracy requirements. Calibration data cannot silently be reused as independent validation evidence. Model credibility is revisited when asset, data, model, solver, environment or intended use changes.

## 10. Digital-twin synchronization

A digital twin maps to a physical asset/process identity and records observation timestamps, event time, ingestion time, latency, sensor identity, calibration state, data quality, mapping confidence and synchronization status. It maintains immutable historical states and versioned updates.

Observed and predicted states remain distinct. Missing telemetry does not imply no change. A stale observation is not current state. Sensor fault, sensor drift, asset change and model discrepancy are competing explanations until evidence discriminates them.

## 11. Safety and operational boundaries

Physical predictions can inform risk assessment but do not grant actuation authority. A simulation result cannot independently certify a safety-critical design. High-consequence decisions require risk-appropriate independent review and domain authority.

AL-416 retains planning and CAN/MAY/SHOULD checks. AL-386 retains operational risk authority. AL-417 handles observation-based outcome verification. No physical command is dispatched merely because a model predicts a safe or feasible state.

## 12. Algorithms AL431.01–AL431.36

### AL431.01 — Physical task contract
Declare intended use, system boundary, domain, quantity of interest, fidelity, accuracy, hazards and operating envelope.

### AL431.02 — System entity and boundary identification
Represent bodies, components, materials, fluids, fields, actuators, sensors, environment and interfaces.

### AL431.03 — Spatial reference frame construction
Define named local, body, joint, world and sensor frames with handedness, axes, units, origin and lineage.

### AL431.04 — Geometry and topology representation
Represent points, curves, surfaces, solids, meshes, features, adjacency, containment, contact candidates and tolerances.

### AL431.05 — Pose and rigid transformation reasoning
Represent position and orientation using declared conventions; compose and invert transformations with frame checks.

### AL431.06 — Assembly and constraint graph construction
Represent components, mates, joints, geometric constraints, allowed motion, fixed relations and dependencies.

### AL431.07 — Degrees-of-freedom and mobility analysis
Analyze independent coordinates, constraint rank, redundancy, singular configurations and under/over-constraint.

### AL431.08 — Kinematic model construction
Represent configuration, position, velocity, acceleration, trajectories and motion laws without assuming forces.

### AL431.09 — Forward and inverse kinematics
Map joint configurations to task-space pose; retain multiple solutions, reachability, singularity and joint limits.

### AL431.10 — Mass and inertia representation
Record mass, center of mass, inertia tensor, reference frame, material/density provenance and aggregation assumptions.

### AL431.11 — Force and torque modeling
Represent loads, reactions, moments, distributed forces, contact, gravity and actuation with units and sign conventions.

### AL431.12 — Dynamic model construction
Represent equations of motion, constraints, initial conditions, damping, friction, compliance and external inputs.

### AL431.13 — Energy, power and momentum accounting
Track storage, transfer, dissipation, work, power and momentum balances with explicit system boundaries.

### AL431.14 — Material and constitutive behavior
Specify material identity, state, temperature/rate dependence, anisotropy, plasticity, damage and validity ranges.

### AL431.15 — Contact, collision and friction modeling
Represent contact candidates, gap, penetration, normal/tangential response, friction laws and regularization assumptions.

### AL431.16 — Thermal and fluid interaction modeling
Represent heat transfer, flow, pressure, temperature and boundary conditions when relevant.

### AL431.17 — Electrical, magnetic and multiphysics coupling
Represent fields, circuits, electromechanical conversion and coupled variables with declared interfaces.

### AL431.18 — Spatial and temporal discretization
Select mesh, elements, grid, particles, time steps and interpolation with convergence obligations.

### AL431.19 — Governing law and constitutive equation selection
Map intended phenomena to conservation laws, field equations, constitutive relations and justified approximations.

### AL431.20 — Initial and boundary condition definition
Record initial state, constraints, loads, environment, boundary classes and source provenance.

### AL431.21 — Numerical solver selection and configuration
Declare solver family, formulation, integration scheme, tolerances, linearization and supported physics.

### AL431.22 — Bounded simulation execution
Run within declared budgets and isolated environments; record inputs, solver status, convergence and output lineage.

### AL431.23 — Convergence and numerical error analysis
Assess mesh/time refinement, residuals, discretization error, stability, sensitivity and numerical artifacts.

### AL431.24 — Model verification
Check equations, implementation, units, constraints, conservation properties, benchmarks and solution correctness.

### AL431.25 — Physical model validation
Compare predictions with independent measurements/experiments for the intended use and operating envelope.

### AL431.26 — Model and parameter uncertainty quantification
Propagate measurement, parameter, boundary, model-form and numerical uncertainty separately.

### AL431.27 — Sensitivity and parameter identifiability analysis
Determine influential parameters, identifiability and effects of uncertainty on predictions.

### AL431.28 — Synchronized digital-twin state construction
Associate physical asset/process with versioned digital representation, timestamped observations and synchronization quality.

### AL431.29 — Physical anomaly and model discrepancy detection
Compare observations with predicted ranges; distinguish sensor faults, drift, model inadequacy and real system changes.

### AL431.30 — Failure mode and physical safety reasoning
Identify hazardous states, structural limits, operating envelopes and failure mechanisms without substituting for certification.

### AL431.31 — Physical experiment and sensor placement planning
Select measurements, excitation, instrumentation, calibration, sampling, controls and discriminating criteria.

### AL431.32 — CAD, simulation and observed geometry reconciliation
Map nominal design, manufactured geometry, inspection and as-operated geometry with registration uncertainty.

### AL431.33 — Engineering design alternative generation
Propose candidate structures, mechanisms, materials and parameter configurations for AL-428/427 evaluation.

### AL431.34 — Model exchange and interoperability verification
Map geometry, units, frames, topology, materials, joints, constraints and metadata; report information loss.

### AL431.35 — Physical prediction explanation
Explain governing assumptions, mechanisms, frames, boundary conditions, uncertainty and validation domain.

### AL431.36 — Model revision and engineering handoff governance
Version every change, preserve provenance and route durable knowledge via AL-413 and action plans via AL-416.

## 13. Invariants INV431-01–INV431-61

1. **INV431-01:** Every physical task declares intended use, system boundary and accuracy needs.
2. **INV431-02:** Model domain and operating envelope are explicit.
3. **INV431-03:** Physical asset, idealized body, CAD representation and simulation entity remain distinct.
4. **INV431-04:** Coordinate frames have named axes, handedness, units and parent relations.
5. **INV431-05:** Transform composition requires compatible source and destination frames.
6. **INV431-06:** Position and orientation use declared conventions.
7. **INV431-07:** Geometric topology is not conflated with metric shape.
8. **INV431-08:** Nominal geometry is not treated as manufactured or measured geometry.
9. **INV431-09:** Assembly constraints preserve component and mate identities.
10. **INV431-10:** Degrees of freedom are derived from constraints, not guessed from joint count.
11. **INV431-11:** Redundant, inconsistent and under-constrained systems are distinguished.
12. **INV431-12:** Kinematics describes motion geometry; dynamics additionally models forces and inertia.
13. **INV431-13:** Forward and inverse kinematics have distinct contracts.
14. **INV431-14:** Inverse kinematics may have multiple solutions or no solution.
15. **INV431-15:** Singular configurations and joint limits remain explicit.
16. **INV431-16:** Velocity and acceleration use consistent frame and time derivatives.
17. **INV431-17:** Mass and inertia specify reference frame and center-of-mass convention.
18. **INV431-18:** Force and torque retain units, directions, points and sign conventions.
19. **INV431-19:** Action-reaction pairs and reaction forces are not silently omitted.
20. **INV431-20:** Dynamic equations declare initial conditions and external inputs.
21. **INV431-21:** Energy balance declares system boundary and stored/transferred/dissipated terms.
22. **INV431-22:** Material properties include source, temperature/rate range and validity domain.
23. **INV431-23:** Linear elastic assumptions are not generalized beyond their regime.
24. **INV431-24:** Contact penetration and regularization are not automatically physical facts.
25. **INV431-25:** Friction laws and coefficients declare regime and evidence.
26. **INV431-26:** Multiphysics coupling identifies exchanged variables and interface conditions.
27. **INV431-27:** Mesh and time-step choices are recorded and justified for the quantity of interest.
28. **INV431-28:** Discretization convergence is assessed separately from physical validation.
29. **INV431-29:** Solver convergence does not prove model validity.
30. **INV431-30:** Boundary and initial conditions are sourced and versioned.
31. **INV431-31:** Conservation checks are applied only where governing assumptions require them.
32. **INV431-32:** Numerical stability and physical stability are not conflated.
33. **INV431-33:** Verification checks implementation/solution against the mathematical model.
34. **INV431-34:** Validation checks adequacy against reality for intended use.
35. **INV431-35:** Validation evidence is tied to operating envelope and quantity of interest.
36. **INV431-36:** Calibration and independent validation data are not silently reused.
37. **INV431-37:** Uncertainty sources remain separated: input, parameter, boundary, model-form and numerical.
38. **INV431-38:** Parameter sensitivity does not establish parameter identifiability.
39. **INV431-39:** Residual patterns can indicate model discrepancy, not automatically sensor noise.
40. **INV431-40:** Sensor fault, drift, asset change and model failure remain competing hypotheses.
41. **INV431-41:** Digital-twin synchronization includes timestamp, latency, identity and data quality.
42. **INV431-42:** A digital twin is not merely static CAD or an unverified simulation.
43. **INV431-43:** Twin updates preserve historical states and source observations.
44. **INV431-44:** Observed asset state and predicted state are separately represented.
45. **INV431-45:** CAD-to-mesh or format conversion records tolerance and information loss.
46. **INV431-46:** Coordinate registration uncertainty is retained when comparing scanned and nominal geometry.
47. **INV431-47:** Simulation output is not treated as physical measurement.
48. **INV431-48:** Physical safety limits are not inferred solely from nominal simulation.
49. **INV431-49:** High-consequence engineering conclusions require appropriate independent review.
50. **INV431-50:** Simulation execution is isolated and resource-bounded.
51. **INV431-51:** Simulation is not authorization to control or actuate equipment.
52. **INV431-52:** Model exchange preserves units, frames, materials, joints and constraints or reports losses.
53. **INV431-53:** Engineering alternative generation is distinct from selection and operational planning.
54. **INV431-54:** Prediction explanation includes assumptions, uncertainty and validation domain.
55. **INV431-55:** Failed and non-convergent runs remain auditable evidence.
56. **INV431-56:** AL-429 owns empirical inquiry; AL-430 owns formal mathematics; AL-431 owns physical representation and simulation.
57. **INV431-57:** AL-421 assesses claim quality; AL-413 governs durable knowledge; AL-417 verifies observations.
58. **INV431-58:** AL-416 retains action authorization and AL-386 retains operational risk authority.
59. **INV431-59:** Unknown, unmodeled, not measured, not applicable and physically absent are distinct states.
60. **INV431-60:** Model credibility is reassessed when data, asset, model or intended use changes.
61. **INV431-61:** Sensor calibration changes, maintenance interventions and asset configuration changes create traceable state transitions and may invalidate affected model assumptions.

## 14. Transient read-only projections

- **`PhysicalSystemContractProjection`** — Intended use, system boundary, domain, accuracy, operating envelope and hazard class.
- **`SpatialFrameGraphProjection`** — Frames, transforms, conventions, units, registration uncertainty and lineage.
- **`GeometryTopologyProjection`** — Bodies, surfaces, solids, meshes, topology, tolerances and provenance.
- **`AssemblyConstraintGraphProjection`** — Components, joints, mates, constraints, degrees of freedom and singular states.
- **`KinematicStateProjection`** — Configuration, pose, velocity, acceleration, trajectory and reachability.
- **`PhysicalDynamicsProjection`** — Mass/inertia, loads, equations, contact, energy and boundary/initial conditions.
- **`SimulationRunProjection`** — Solver, discretization, settings, convergence, resource budget and immutable outputs.
- **`VVUQCredibilityProjection`** — Verification evidence, validation domain, uncertainty, sensitivity and discrepancy.
- **`DigitalTwinSynchronizationProjection`** — Physical asset identity, timestamped observations, latency, synchronization and quality.
- **`EngineeringModelDossierProjection`** — Versioned model, assumptions, evidence, limitations, alternatives and governance.

## 15. Verdict vocabulary

- `PASS`
- `FRAME_TYPE_MISMATCH`
- `NOMINAL_AS_MEASURED`
- `FRAME_GRAPH_CYCLE`
- `UNIT_SCALE_LOSS`
- `UNKNOWN_AS_ABSENT`
- `UNDERCONSTRAINED`
- `REDUNDANT_CONSTRAINT_HIDDEN`
- `MULTIPLE_IK_SOLUTIONS`
- `UNREACHABLE_POSE`
- `JOINT_LIMIT_VIOLATION`
- `FRAME_DERIVATIVE_ERROR`
- `KINEMATICS_AS_DYNAMICS`
- `TORQUE_REFERENCE_MISSING`
- `LOAD_SIGN_MISMATCH`
- `ENERGY_BALANCE_INCOMPLETE`
- `MATERIAL_DOMAIN_EXCEEDED`
- `CONSTITUTIVE_DOMAIN_EXCEEDED`
- `REGULARIZATION_AS_PHYSICS`
- `FRICTION_UNGROUNDED`
- `BOUNDARY_CONDITION_MISSING`
- `CONSERVATION_SCOPE_ERROR`
- `TIME_RESOLUTION_INADEQUATE`
- `CONVERGENCE_AS_VALIDATION`
- `TOLERANCE_MUTATION`
- `UNIT_CHECK_MISSING`
- `DATA_REUSE_AS_INDEPENDENT`
- `VALIDATION_DOMAIN_EXCEEDED`
- `SENSITIVITY_AS_IDENTIFIABILITY`
- `MEASUREMENT_UNCERTAINTY_OMITTED`
- `STALE_CREDIBILITY`
- `SYNC_METADATA_MISSING`
- `STALE_AS_CURRENT`
- `CAD_AS_TWIN`
- `MISSING_AS_NO_CHANGE`
- `AMBIGUOUS_ASSET_MAPPING`
- `SIMULATION_AS_CERTIFICATION`
- `RECOMMENDATION_AS_APPROVAL`
- `CONSTRAINT_LOSS`

## 16. Research dossier 130

See `docs/sources/130_PHYSICAL_SYSTEMS_SPATIAL_REASONING_AND_ENGINEERING_SIMULATION.md`.

## 17. Acceptance criteria

1. Every physical model states intended use, system boundary and operating envelope.
2. Spatial frames and transformations are explicit, typed and unit-consistent.
3. Geometry, topology, nominal design, measured geometry and idealized simulation bodies remain distinct.
4. Assembly constraints and degrees of freedom are derived and checked.
5. Kinematics and dynamics remain separate.
6. Governing laws, constitutive models, initial/boundary conditions and validity domains are traceable.
7. Simulation runs retain solver, discretization, convergence and resource provenance.
8. Verification, validation and uncertainty quantification are distinct.
9. Validation evidence is scoped to intended use and independent where required.
10. Digital twins preserve physical identity, synchronization metadata and historical state.
11. Physical predictions do not grant operational authorization.
12. All model changes are versioned and governed.

## 18. Status

Owner review NOT_STARTED. Production spatial frame graph NOT_IMPLEMENTED. Geometry/topology integration NOT_IMPLEMENTED. Assembly constraint solver NOT_IMPLEMENTED. Kinematics/dynamics engine NOT_IMPLEMENTED. Material/constitutive registry NOT_IMPLEMENTED. Contact and multiphysics solvers NOT_IMPLEMENTED. Mesh/discretization pipeline NOT_IMPLEMENTED. Simulation orchestration NOT_IMPLEMENTED. VVUQ engine NOT_IMPLEMENTED. Digital-twin synchronization NOT_IMPLEMENTED. CAD/STEP import-export validation NOT_IMPLEMENTED. Physical-system SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
