# AL-AR04-594 — Unified Cognitive Spatial Intelligence, Navigation, Mapping and Dynamic Environment Understanding

**Identifier:** AL-AR04-594 / AL-594. **Level:** L1 documentary specification. **Parent:** AL-AR04-593. **Knowledge handoff:** AL-588. **Authorization:** AL-575 is the sole authorization boundary for external and physical actions; AL-586 governs execution.

## 1. Purpose

AL-594 specifies the spatial intelligence capability of the unified cognitive system. It defines how IThink observes, represents, localizes within, maps, remembers, reasons about, predicts changes in and navigates physical and represented environments.

Spatial intelligence is not synonymous with a point cloud, occupancy grid, SLAM algorithm, GIS database or navigation stack. These are possible representations and methods. The capability must connect geometry, entities, topology, time, motion, semantics, provenance, uncertainty, task context and evidence in the shared World Model.

## 2. Unified spatial cognition

IThink retains one Cognitive Identity, one shared Working State, one logical Long-Term Memory, one World Model and one decision/evidence history. A camera, lidar, map tile, local submap, robot limb, navigation process or external mapping service is not an independent cognitive identity.

Local mapping and localization processes may operate in parallel and at different rates. They publish versioned observations, estimates, submaps and uncertainty into shared contracts. The common spatial model reconciles them while retaining disagreements and source lineage. A local submap is a partial view, not an independent authoritative world.

## 3. Spatial world model

The World Model contains linked but distinct layers:
- **Geometric:** points, lines, surfaces, meshes, voxels, signed-distance fields, volumes and coordinate transforms.
- **Topological:** regions, portals, adjacency, connectivity, containment, traversability and route graphs.
- **Semantic:** object classes, instance hypotheses, functions, labels and task-relevant attributes.
- **Dynamic:** agents, moving objects, velocities, trajectories, occupancy predictions and time-varying constraints.
- **Epistemic:** observed, inferred, estimated, predicted, unknown, occluded, stale, disputed and invalid states.
- **Temporal/episodic:** observation time, map revision, scene changes, historical configuration and event reconstruction.
- **Operational:** robot footprint, sensor visibility, capability, allowed/restricted zones, task constraints and navigation evidence.

These layers must not be collapsed. A semantic label is not physical identity; topological adjacency is not proof of metric clearance; a predicted object position is not an observation; an unknown cell is not free space.

## 4. Coordinate and reference-system discipline

Every spatial record declares its reference frame or coordinate reference system, axis order, handedness, units, epoch where relevant, transform chain, source and validity interval. Local map frames, odometry frames, body frames, sensor frames and geodetic reference systems remain distinct.

A transform is time-dependent when its source or target moves. Transform interpolation, extrapolation, clock alignment and maximum permissible sample age are explicit. A disconnected frame tree, invalid transform cycle, unbounded extrapolation or unexplained discontinuity blocks dependent spatial claims.

Metric transformations, projections and datum conversions must retain their operation definition and parameters. Never compare coordinates from different reference systems as if they were directly commensurate.

## 5. Observation, localization and mapping

Each observation preserves raw source identity, acquisition time, arrival time, sensor pose, calibration revision, field of view, measurement model, resolution, noise, missing-data mask and environmental conditions.

Odometry is incremental relative motion and accumulates drift. Localization estimates pose relative to a map and may be ambiguous. SLAM jointly estimates trajectory and map and may revise both after loop closure. A globally optimized trajectory is not necessarily an independently measured ground truth.

Data association and loop closure are hypotheses subject to false matches. Preserve candidate matches, scores, geometric residuals, temporal context and optimization consequences. Do not silently erase the pre-optimization trajectory or the evidence that caused a map revision.

## 6. Spatial representations

A map layer declares its representation, resolution, coordinate frame, validity interval, sensor model, update rule, uncertainty and purpose. Occupancy models distinguish occupied, free, unknown and unobserved. Surface/volumetric models declare discretization, truncation, mesh validity, topology and reconstruction error.

Metric and topological maps complement each other but are not interchangeable. Multi-resolution maps require explicit aggregation and projection semantics; downsampling must expose information loss. Semantic maps retain both object hypotheses and the observations that support them.

## 7. Dynamic environment and prediction

Moving agents and objects require time-indexed tracks with identity hypotheses, class, extent, position, velocity, uncertainty, observation age, occlusion state and lifecycle. Track association may be wrong; identity switches remain auditable.

Prediction outputs distributions or bounded alternatives over a declared horizon. It must state model assumptions, calibration evidence and confidence. Predicted occupancy is used as uncertain planning input, not represented as a fact about the current world. Human and non-cooperative agent behavior cannot be assumed to follow the robot's plan.

## 8. Unknown space, exploration and active sensing

Unknown, occluded, unobserved, invalid, stale and free are distinct states. Exploration may select viewpoints or paths to gain information, but information gain is not a safety guarantee. The planner must evaluate access, stopping capability, robot footprint, dynamic obstacles, hazard constraints and authorization separately.

The system records what it chose to observe, why it selected a viewpoint, which regions remained unseen, and whether sensing failed. Absence of a detection does not prove absence of an object.

## 9. Map evolution and spatial memory

Maps are versioned, not overwritten as timeless truth. Change detection distinguishes permanent structural change, temporary obstacle, moving agent, sensor noise, seasonal variation, calibration drift and unexplained discrepancy. Each revision preserves before/after state, source observations, transformation and review status.

Spatial episodic memory stores the observer pose, time, field of view, context, scene revision and evidence quality. Historical reconstruction must use historical map and transform revisions rather than current coordinates retroactively applied to old observations.

## 10. Navigation and planning

Navigation decomposes into task/goal interpretation, map and localization qualification, global route selection, local path planning, time-parameterized trajectory generation, dynamic obstacle handling, controller compatibility, readiness review and separate authorization.

A geometrically connected route is not necessarily traversable for a particular robot. Planning includes footprint, kinematics, terrain/contact limits, payload, stopping distance, clearance, uncertainty, dynamic occupancy, communication delay and map freshness. A map-based route is conditional on its declared map revision and validity.

## 11. Spatial quality and verification

Quality is purpose-dependent. Relevant measures can include localization error and repeatability, path deviation, obstacle detection/avoidance, narrow-passage performance, mapping accuracy, coverage, alignment error, semantic accuracy, freshness and dynamic tracking quality. A single global map-quality score must not conceal layer-specific failures.

ISO 18646-2:2024 describes navigation performance tests for mobile service robots, including pose accuracy/repeatability, obstacle detection and avoidance, path deviation, narrow passages and mapping accuracy. Its stated scope is indoor mobile platforms in contact with the travel surface, and it explicitly does not validate safety requirements. It must not be generalized to all robots or all environments.

## 12. Safety, privacy and authorization

Spatial geofences and restricted-zone maps are planning constraints, not substitutes for independently validated protective systems. Safety functions require application-specific risk assessment, safety-related control architecture and validation under applicable standards.

Spatial maps can expose sensitive locations and identifiable movement patterns. Apply purpose limitation, access control, minimization, retention rules and privacy review. Privacy processing must not silently erase safety-critical or legally required evidence; use controlled access and redaction with provenance.

AL-594 may reason, map, localize, predict, simulate and prepare bounded navigation requests. It cannot initiate locomotion or any other physical/external action. AL-575 is the sole authorization boundary; AL-586 governs controlled execution.

## 13. Interfaces with the unified cognitive core

- AL-028: runtime dispatch, operation sessions, event handling, resource scheduling and executor coordination; AL-594 does not implement a competing dispatcher.
- AL-050: evidence provenance, lifecycle and governed candidate-knowledge promotion.
- AL-071: applicability, runtime guardrails, privilege and safety monitoring.
- AL-101: global goal decomposition, plan construction, comparison and action selection.
- AL-107: uncertainty, risk, abstention and unknown-state handling.
- AL-113: shared World Model and state synchronization. Spatial entities, maps and relations are registered here; AL-594 does not create a competing world model.
- AL-121: skill composition, preconditions, invariants, postconditions, cancellation, failure and recovery.
- AL-AR04-073 and the Constitution: one Cognitive Identity, one Working State and one logical Long-Term Memory.
- AL-593: embodied robot geometry, sensors, kinematics, locomotion, control and physical interaction.
- AL-588: candidate spatial knowledge, algorithms, models and skill methods; promotion remains owner-governed.
- AL-575: sole authorization boundary for physical/external actions.
- AL-586: execution governance, monitoring and execution record.

## 14. Procedures

### AL594.01 — Spatial task and environment context

Declare task, environment class, operating volume, coordinate reference, temporal horizon, required accuracy, sensor availability, map purpose, update rate, privacy constraints and consequences of spatial error. Separate robot navigation, human-facing maps, industrial metrology and geographic information use cases.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.02 — Spatial ontology and entity identity

Represent places, regions, surfaces, boundaries, portals, routes, landmarks, objects, agents, sensors, viewpoints and spatial events with persistent identities, typed relations, validity intervals and provenance. Distinguish an entity from one observation of it.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.03 — Reference frames and spatial reference systems

Declare local robot frames, map frames, odometry frames, sensor frames, body frames, geodetic reference systems, axis order, handedness, units, epoch and transform authority. Never silently mix local Cartesian and geodetic coordinates.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.04 — Time-dependent transform graph

Represent transforms as versioned, time-indexed relations with interpolation/extrapolation policy, clock uncertainty, source, calibration and validity. Reject cycles that cannot be reconciled within declared tolerances.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.05 — Spatial observation acquisition

Record camera, depth, lidar, radar, sonar, GNSS, IMU, wheel odometry, tactile and external map inputs with sensor identity, timestamp, calibration, field of view, resolution, range, noise, missing-data mask and acquisition conditions.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.06 — Sensor synchronization and temporal alignment

Align asynchronous streams using acquisition time, clock domain, synchronization error, buffering and latency policy. Do not equate arrival order with event order; preserve original timestamps and dropped samples.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.07 — Spatial calibration and extrinsic estimation

Estimate sensor intrinsics/extrinsics and frame relationships using documented targets, motion coverage, observability and uncertainty. Separate calibration data from independent validation data and track calibration drift.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.08 — Geometric feature and landmark extraction

Extract points, lines, planes, corners, descriptors, surfaces and stable landmarks while preserving source observations, detection uncertainty, dynamic-object exclusion and descriptor/version lineage.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.09 — Data association and place recognition

Associate observations with candidate landmarks/places using explicit compatibility, uncertainty, temporal persistence and false-match controls. Preserve competing matches and reject ambiguous associations when evidence is insufficient.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.10 — Odometry and local motion estimation

Estimate incremental motion from wheel, visual, inertial, lidar or other observations; identify drift, bias, slip, degeneracy and failure modes. Label odometry as relative estimate, not globally corrected truth.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.11 — Localization against a known map

Estimate pose against a versioned map with confidence, ambiguity, convergence status, outlier diagnostics and map compatibility. Preserve multiple hypotheses when localization is multimodal.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.12 — Simultaneous localization and mapping

Jointly estimate trajectory and map while retaining correlations, loop-closure hypotheses, optimization history, gauge freedoms and uncertainty. Distinguish online estimates from globally optimized reconstructions.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.13 — Loop closure and global consistency

Generate and verify place revisits, test geometric/appearance consistency, assess false-positive risk and record optimization effects. A loop-closure proposal is not a confirmed revisit until independently supported.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.14 — Occupancy and probabilistic spatial mapping

Represent free, occupied, unknown and unobserved space with probabilistic evidence, sensor model, update time and decay policy. Never turn unobserved cells into free space by default.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.15 — Three-dimensional surface and volumetric mapping

Build point-cloud, mesh, surfel, voxel, signed-distance or other declared representations with resolution, truncation, topology, coordinate frame, uncertainty and reconstruction artifacts.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.16 — Semantic and instance-level mapping

Attach semantic categories and object-instance hypotheses to geometry while preserving classifier version, confidence, observation history and distinction between semantic label and physical identity.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.17 — Topological and metric map integration

Maintain metric geometry and topological connectivity as related but non-interchangeable representations. Portals, rooms, corridors and traversability edges require evidence and explicit connectivity semantics.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.18 — Dynamic object detection and tracking

Separate static structure from moving agents/objects; track identities probabilistically with position, velocity, extent, class, timestamp, uncertainty, occlusion and track lifecycle. Avoid treating temporary occlusion as disappearance.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.19 — Motion prediction and interaction forecasting

Generate bounded future occupancy or trajectory distributions with horizon, model assumptions, confidence calibration and alternative behaviors. Prediction is not observation and must not be used as certainty.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.20 — Spatial change detection and map revision

Compare new observations with prior map revisions, classify change candidates, distinguish sensor noise/seasonal variation/temporary obstacles/permanent changes and preserve before-after evidence.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.21 — Map aging, decay and validity

Define per-layer freshness, confidence decay, dynamic/static policy, expiry, refresh triggers and revalidation requirements. A map tile can be geometrically intact yet operationally stale.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.22 — Multi-resolution and multi-representation maps

Maintain linked global/local, coarse/fine, metric/topological, semantic/geometric and 2D/3D representations with explicit projection, aggregation loss and consistency checks.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.23 — Unknown-space reasoning and exploration

Represent frontier, visibility, occlusion, reachability and information gain; plan observations to reduce uncertainty without assuming unknown areas are safe or traversable.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.24 — Spatial memory and episodic reconstruction

Store where/when an event was observed, the observer pose, field of view, scene revision, context and uncertainty. Reconstruct past scenes without replacing historical states with the current map.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.25 — Spatial relation and qualitative reasoning

Reason about containment, adjacency, overlap, support, connectivity, orientation, distance bands, visibility and relative motion with typed semantics, scale and uncertainty.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.26 — Navigation graph and route planning

Construct traversability graphs and route candidates from current map, task constraints, robot capabilities, dynamic costs and uncertainty; retain blocked and alternative routes.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.27 — Local path planning and obstacle avoidance

Plan local motion against current sensor evidence, footprint, stopping distance, dynamics and uncertainty; distinguish reactive avoidance from globally valid route planning.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.28 — Trajectory and spatiotemporal planning

Generate time-indexed trajectories with velocity, acceleration, jerk, curvature, clearance, dynamic obstacles and deadline constraints; preserve assumptions and controller compatibility.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.29 — Multi-agent and shared-space spatial coordination

Reconcile robot, human and other-agent occupancy/intent estimates; manage right-of-way, shared map versions, reservation conflicts and communication delay without assuming cooperative behavior.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.30 — Distributed spatial mapping and map merging

Merge local submaps only after frame alignment, overlap assessment, provenance reconciliation, duplicate handling, uncertainty propagation and conflict preservation. Never average incompatible maps blindly.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.31 — Spatial attention and active sensing

Select sensor viewpoints and regions based on task relevance, uncertainty, expected information gain, risk, visibility, energy and sensing limitations. Record why a region was observed or left unresolved.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.32 — Map quality, uncertainty and completeness assessment

Evaluate coverage, resolution, consistency, pose error, alignment error, semantic quality, freshness, occlusion, confidence calibration and application-specific fitness. Completeness is relative to declared purpose.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.33 — Spatial safety boundary and geofencing

Represent allowed, restricted, hazardous and unknown zones with authority, validity, coordinate frame and uncertainty margins. Geofences are constraints for planning, not standalone safety-rated protective functions.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.34 — Spatial data interoperability and provenance

Define import/export schemas, coordinate metadata, units, identifiers, lineage, transformations, licenses, privacy classification and loss reports for maps and spatial observations.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.35 — Privacy-preserving spatial memory

Minimize retention of identifiable people and sensitive locations, separate task-relevant geometry from identity, apply access controls, retention limits, redaction and audit without corrupting safety-relevant evidence.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.36 — Navigation and mapping verification

Design independent tests for localization error, repeatability, path deviation, obstacle detection, narrow passage, mapping accuracy, loop closure, map merging and dynamic-scene performance.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.37 — Failure diagnosis and spatial recovery

Detect localization loss, map mismatch, transform discontinuity, sensor dropout, clock fault, false loop closure and stale dynamic tracks; preserve evidence and select bounded recovery or abstention.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.38 — Spatial execution request and authorization handoff

Produce bounded navigation/motion request with map revision, localization confidence, route, dynamic occupancy, constraints, stopping/abort conditions and risk evidence; AL-575 alone authorizes physical action and AL-586 governs execution.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.39 — Spatial query, measurement and geometric reasoning

Resolve spatial queries such as containment, nearest-neighbour, distance, visibility, intersection, clearance, reachability and route connectivity against a named map/geometry revision. Each query declares metric, reference frame, units, approximation tolerance, spatial index revision, time validity and treatment of uncertainty. Exact predicates and approximate queries must not be conflated; query results retain candidate set, rejected candidates and boundary ambiguity.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

### AL594.40 — Spatial experience learning and AL-588 handoff

Convert validated episodes, landmark models, mapping methods, navigation lessons and failure signatures into provenance-rich candidate knowledge for AL-588; promotion remains owner-governed.

**Inputs:** versioned spatial observations, task/context, map/transform revisions, sensor contracts and evidence. **Method:** retain coordinate reference, time, frame, units, provenance, uncertainty, validity, alternatives and limitations; distinguish raw data from derived claims. **Outputs:** versioned spatial estimate/map/plan, linked evidence, quality report, unresolved conflicts and candidate knowledge. **Stop conditions:** missing frame/CRS, stale transforms, unsynchronized clocks, invalid calibration, unbounded uncertainty, ambiguous association, unsupported map merge, unknown hazard boundary or absent authorization blocks the dependent claim or action.

## 15. Maturity and implementation boundary

Maturity is declared per claim and map layer: conceptual; schema-defined; sensor-contract checked; internally consistent; simulation-supported; calibrated; independently verified; physically validated in a defined environment; qualified for a named task. Maturity of one layer does not transfer automatically to another.

L1 documentary specification only. No SLAM implementation, localization engine, mapping runtime, GIS service, map database migration, ROS 2 navigation stack, Nav2 configuration, sensor driver, geodetic conversion engine, digital twin, simulator, live robot integration or physical navigation test is created. All scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
