# EXP-344 — AL-AR04-431 Physical Systems and Engineering Simulation Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-431  
**Scenario count:** 96 (T344-001–T344-096; eight groups × twelve)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the intended physical, spatial, numerical, empirical or governance distinction is preserved. It does not establish that a production simulation engine or digital twin exists.

## A. Physical representation and spatial frames
- **T344-001:** Every frame has explicit handedness, axes and units → `PASS`.
- **T344-002:** Transform is composed using mismatched frames → `FRAME_TYPE_MISMATCH`.
- **T344-003:** CAD nominal shape is claimed to be measured reality → `NOMINAL_AS_MEASURED`.
- **T344-004:** Topology and metric geometry are represented separately → `PASS`.
- **T344-005:** Scanned geometry retains registration uncertainty → `PASS`.
- **T344-006:** Frame graph contains an unexplained cycle → `FRAME_GRAPH_CYCLE`.
- **T344-007:** Pose convention is explicitly declared → `PASS`.
- **T344-008:** Coordinate conversion drops unit scale → `UNIT_SCALE_LOSS`.
- **T344-009:** System boundary and intended use are declared → `PASS`.
- **T344-010:** Unmodeled region is assumed physically empty → `UNKNOWN_AS_ABSENT`.
- **T344-011:** Geometry conversion reports tolerance and loss → `PASS`.
- **T344-012:** Physical object and idealized body remain distinct → `PASS`.

## B. Assemblies, constraints and kinematics
- **T344-013:** Assembly mates preserve component identities → `PASS`.
- **T344-014:** Constraint system is under-constrained and reported → `UNDERCONSTRAINED`.
- **T344-015:** Redundant constraints are silently removed → `REDUNDANT_CONSTRAINT_HIDDEN`.
- **T344-016:** Degrees of freedom are derived from constraint rank → `PASS`.
- **T344-017:** Forward and inverse kinematics contracts differ → `PASS`.
- **T344-018:** Inverse kinematics has multiple solutions → `MULTIPLE_IK_SOLUTIONS`.
- **T344-019:** Unreachable pose is reported → `UNREACHABLE_POSE`.
- **T344-020:** Singularity is detected near rank loss → `PASS`.
- **T344-021:** Joint limit violation is detected → `JOINT_LIMIT_VIOLATION`.
- **T344-022:** Motion path is checked for collisions → `PASS`.
- **T344-023:** Velocity uses inconsistent reference frame → `FRAME_DERIVATIVE_ERROR`.
- **T344-024:** Kinematic model is mislabeled as dynamic model → `KINEMATICS_AS_DYNAMICS`.

## C. Mechanics, materials and multiphysics
- **T344-025:** Mass and inertia specify reference frame → `PASS`.
- **T344-026:** Torque lacks point of application → `TORQUE_REFERENCE_MISSING`.
- **T344-027:** Load sign convention is inconsistent → `LOAD_SIGN_MISMATCH`.
- **T344-028:** Dynamic model declares initial conditions → `PASS`.
- **T344-029:** Energy balance omits dissipation term → `ENERGY_BALANCE_INCOMPLETE`.
- **T344-030:** Material law is used outside temperature range → `MATERIAL_DOMAIN_EXCEEDED`.
- **T344-031:** Linear elasticity is applied after plastic yield → `CONSTITUTIVE_DOMAIN_EXCEEDED`.
- **T344-032:** Contact penetration is treated as physical deformation → `REGULARIZATION_AS_PHYSICS`.
- **T344-033:** Friction coefficient has no regime or provenance → `FRICTION_UNGROUNDED`.
- **T344-034:** Thermal and mechanical coupling exchanges declared variables → `PASS`.
- **T344-035:** Fluid boundary condition is missing → `BOUNDARY_CONDITION_MISSING`.
- **T344-036:** Conservation law is applied outside model assumptions → `CONSERVATION_SCOPE_ERROR`.

## D. Numerical simulation and verification
- **T344-037:** Mesh refinement is evaluated for quantity of interest → `PASS`.
- **T344-038:** Time step is too coarse for modeled dynamics → `TIME_RESOLUTION_INADEQUATE`.
- **T344-039:** Solver convergence is mistaken for physical validity → `CONVERGENCE_AS_VALIDATION`.
- **T344-040:** Numerical instability is distinguished from physical instability → `PASS`.
- **T344-041:** Non-convergent run remains recorded → `PASS`.
- **T344-042:** Residual tolerance is silently loosened → `TOLERANCE_MUTATION`.
- **T344-043:** Initial and boundary conditions retain provenance → `PASS`.
- **T344-044:** Code verification and solution verification are separated → `PASS`.
- **T344-045:** Benchmark problem is within solver formulation scope → `PASS`.
- **T344-046:** Simulation resource budget is enforced → `PASS`.
- **T344-047:** Conservation check matches governing model → `PASS`.
- **T344-048:** Solver result is accepted without unit checks → `UNIT_CHECK_MISSING`.

## E. Validation, uncertainty and model credibility
- **T344-049:** Validation uses independent experimental evidence → `PASS`.
- **T344-050:** Calibration data is reused as independent validation → `DATA_REUSE_AS_INDEPENDENT`.
- **T344-051:** Validation claim exceeds tested operating envelope → `VALIDATION_DOMAIN_EXCEEDED`.
- **T344-052:** Input and model-form uncertainty are separated → `PASS`.
- **T344-053:** Parameter sensitivity is mistaken for identifiability → `SENSITIVITY_AS_IDENTIFIABILITY`.
- **T344-054:** Residual structure suggests model discrepancy → `PASS`.
- **T344-055:** Measurement uncertainty is ignored in comparison → `MEASUREMENT_UNCERTAINTY_OMITTED`.
- **T344-056:** Sensor drift is distinguished from physical change → `PASS`.
- **T344-057:** Uncertainty is propagated to quantity of interest → `PASS`.
- **T344-058:** Validation metric matches intended use → `PASS`.
- **T344-059:** Model update invalidates prior credibility without review → `STALE_CREDIBILITY`.
- **T344-060:** Uncertainty interval is reported with assumptions → `PASS`.

## F. Digital twins, sensing and synchronization
- **T344-061:** Digital twin maps to a unique physical asset identity → `PASS`.
- **T344-062:** Timestamp and latency are missing from update → `SYNC_METADATA_MISSING`.
- **T344-063:** Stale observation is treated as current state → `STALE_AS_CURRENT`.
- **T344-064:** Observed and predicted states remain distinct → `PASS`.
- **T344-065:** Sensor fault and asset change remain competing hypotheses → `PASS`.
- **T344-066:** Twin state history is immutable and versioned → `PASS`.
- **T344-067:** Static CAD model is labeled a synchronized twin → `CAD_AS_TWIN`.
- **T344-068:** Missing telemetry is interpreted as no physical change → `MISSING_AS_NO_CHANGE`.
- **T344-069:** Data quality and synchronization confidence are exposed → `PASS`.
- **T344-070:** Asset replacement updates identity lineage → `PASS`.
- **T344-071:** Twin update is rejected when mapping is ambiguous → `AMBIGUOUS_ASSET_MAPPING`.
- **T344-072:** Operational action is not triggered by model update alone → `PASS`.

## G. Engineering integration and safety
- **T344-073:** Engineering model traces to requirements and evidence → `PASS`.
- **T344-074:** Simulation alone certifies safety-critical design → `SIMULATION_AS_CERTIFICATION`.
- **T344-075:** Safety margin assumptions and factors are explicit → `PASS`.
- **T344-076:** CAD, mesh and simulation material mappings are checked → `PASS`.
- **T344-077:** Design alternative preserves physical feasibility constraints → `PASS`.
- **T344-078:** Design recommendation is confused with approval → `RECOMMENDATION_AS_APPROVAL`.
- **T344-079:** Hazardous operating envelope is explicitly bounded → `PASS`.
- **T344-080:** Independent specialist review is required by risk class → `PASS`.
- **T344-081:** Model exchange reports lost constraints → `CONSTRAINT_LOSS`.
- **T344-082:** Physical execution remains under AL-416 authorization → `PASS`.
- **T344-083:** Operational risk authority remains with AL-386 → `PASS`.
- **T344-084:** Model revision preserves prior evidence lineage → `PASS`.

## H. Explanation, provenance and governance
- **T344-085:** Prediction explanation identifies governing assumptions → `PASS`.
- **T344-086:** Simulation input and solver versions are reproducible → `PASS`.
- **T344-087:** Failed run and counterexample remain auditable → `PASS`.
- **T344-088:** Empirical claims route through AL-429 evidence process → `PASS`.
- **T344-089:** Mathematical derivation routes through AL-430 proof process → `PASS`.
- **T344-090:** Claim quality routes through AL-421 → `PASS`.
- **T344-091:** Durable model promotion requires AL-413 governance → `PASS`.
- **T344-092:** Observation verification routes through AL-417 → `PASS`.
- **T344-093:** Unknown and physically absent remain distinct → `PASS`.
- **T344-094:** Model credibility is re-assessed after material change → `PASS`.
- **T344-095:** Uncertainty and limits appear in engineering handoff → `PASS`.
- **T344-096:** Simulation is not equipment actuation authority → `PASS`.

## Coverage mapping

- T344-001–012: physical representation and spatial frames; INV431-01–08, INV431-44.
- T344-013–024: assemblies, constraints and kinematics; INV431-09–17.
- T344-025–036: mechanics, materials and multiphysics; INV431-18–25, INV431-30.
- T344-037–048: numerical simulation and verification; INV431-26–33, INV431-49.
- T344-049–060: validation, uncertainty and model credibility; INV431-32–38, INV431-60.
- T344-061–072: digital twins, sensing and synchronization; INV431-39–45.
- T344-073–084: engineering integration and safety; INV431-46–53, INV431-57–59.
- T344-085–096: explanation, provenance and governance; INV431-54–61.

## Validation record

All 96 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production spatial frame graph NOT_IMPLEMENTED. Geometry/topology integration NOT_IMPLEMENTED. Assembly constraint solver NOT_IMPLEMENTED. Kinematics/dynamics engine NOT_IMPLEMENTED. Material/constitutive registry NOT_IMPLEMENTED. Contact and multiphysics solvers NOT_IMPLEMENTED. Mesh/discretization pipeline NOT_IMPLEMENTED. Simulation orchestration NOT_IMPLEMENTED. VVUQ engine NOT_IMPLEMENTED. Digital-twin synchronization NOT_IMPLEMENTED. CAD/STEP import-export validation NOT_IMPLEMENTED. Physical-system SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
