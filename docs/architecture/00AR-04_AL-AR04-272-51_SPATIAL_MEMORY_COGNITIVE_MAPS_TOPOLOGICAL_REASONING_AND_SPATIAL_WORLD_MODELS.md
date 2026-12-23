# AL-AR04-272-51 — Spatial Memory, Cognitive Maps, Topological Reasoning and Spatial World Models

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed spatial-reasoning capability that can represent where entities and regions are, how they relate, what geometry and coordinate frames describe them, how they move, what is observable, and how spatial hypotheses can support navigation, manipulation, engineering design and prediction.

The system shall maintain multiple mutually referential spatial representations rather than forcing all spatial knowledge into one map or one coordinate system:

1. topological representation — connectivity, containment, adjacency, accessibility and reachability;
2. metric representation — positions, distances, directions and relative poses;
3. geometric representation — shapes, surfaces, boundaries, dimensions and geometric constraints;
4. semantic representation — object/region identity, function, affordances and labels;
5. kinematic/dynamic representation — motion, velocity, acceleration, trajectories and changing occupancy;
6. probabilistic representation — uncertainty, visibility, confidence and alternative map hypotheses;
7. temporal representation — validity intervals, observations, changes and map revisions.

A spatial representation is always scoped to an environment, reference frame, time/revision, resolution and intended use.

## 2. Research basis and limits of biological analogy

### 2.1 Cognitive maps and navigation
Research reviews describe map-like spatial representations involving hippocampal and entorhinal systems, landmark anchoring and route planning. Work on place, grid, border and head-direction coding motivates separating location, metric structure, boundaries and orientation functions. These are biological observations, not direct software implementation recipes.

- Epstein et al. (2017), *The cognitive map in humans: spatial navigation and beyond*, Nature Neuroscience. https://doi.org/10.1038/nn.4656
- Jeffery (2024), *The mosaic structure of the mammalian cognitive map*, Learning & Behavior. https://doi.org/10.3758/s13420-023-00618-9
- Fenton (2024), *Remapping revisited: how the hippocampus represents different spaces*, Nature Reviews Neuroscience. https://doi.org/10.1038/s41583-024-00817-x
- Neupane, Fiete & Jazayeri (2024), *Mental navigation in the primate entorhinal cortex*, Nature. https://doi.org/10.1038/s41586-024-07557-z
- *Spatial goal coding in the hippocampal formation* (2022), Neuron. https://doi.org/10.1016/j.neuron.2021.12.012

The evidence cautions against assuming a single fixed neural map: spatial coding can depend on context, goals and non-spatial variables. IThink therefore requires context-specific map identity, map registration and explicit remapping events.

### 2.2 Robotics and map representations
Robotics literature distinguishes metric, topological, geometric, occupancy and semantic map representations. Topological graphs are useful for connectivity and route search, while metric maps preserve spatial measurements; neither fully substitutes for the other. Hybrid/topometric maps connect global topological structure to local metric representations.

- *Constructing Maps for Autonomous Robotics: An Introductory Conceptual Overview* (2023), Electronics. https://doi.org/10.3390/electronics12132925
- *A Review on Map-Merging Methods for Typical Map Types in Multiple-Ground-Robot SLAM Solutions* (2020), Sensors. https://doi.org/10.3390/s20236988
- *Mobile Robots for Environment-Aware Navigation: A Code-Free Approach with Topometric Maps* (2025), Robotics. https://doi.org/10.3390/robotics14020019
- *Active Mapping and Robot Exploration: A Survey* (2021), Sensors. https://doi.org/10.3390/s21072445

SLAM and mapping literature is relevant as an algorithmic source, but any actual robot operation requires separate hardware, safety and authority gates.

### 2.3 Coordinate reference systems and engineering frames
ISO 19111:2019 defines conceptual requirements for coordinate referencing, coordinate reference systems and coordinate operations. It covers local engineering/image frames, moving-platform frames and dynamic/compound systems. Coordinate transformations can transmit their parameter and measurement errors into transformed coordinates; transformations therefore require declared source and target frames and uncertainty propagation.

- ISO 19111:2019, *Geographic information — Referencing by coordinates*. https://www.iso.org/standard/74039.html
- OGC Testbed-18, *Reference Frame Transformation Engineering Report*. https://docs.ogc.org/per/22-038r2.html

The standard is used as a coordinate-semantics reference, not as a claim that every robotics/CAD frame is a geodetic CRS.

## 3. Scope and non-goals

### In scope
- spatial entities, regions, landmarks, boundaries, portals and obstacles;
- topological, metric, geometric, semantic and dynamic map layers;
- local, global, body, sensor, image, machine, part and world reference frames;
- typed coordinate transformations and uncertainty propagation;
- relative pose, orientation, dimensions and shape references;
- spatial relations and qualitative spatial reasoning;
- occupancy, visibility, free/unknown/occupied state and traversability;
- localization hypotheses and map registration;
- route planning, replanning and spatial goal reasoning;
- trajectory prediction and temporal map changes;
- map fusion, conflict detection and loop-closure candidate evaluation;
- spatial imagination as bounded simulation over explicit models;
- links to CAD, robotics, manufacturing layouts and digital twins;
- source provenance, uncertainty, temporal validity and human approval.

### Out of scope
- replacing AL-113 world model or AL-272-41 knowledge graph;
- replacing geometry kernels, CAD B-Rep, robotics middleware or safety controllers;
- asserting real-world position from uncalibrated or unavailable sensors;
- autonomous robot motion, machine actuation or physical navigation;
- treating a map as ground truth;
- silently merging maps or coordinate frames;
- assuming Euclidean geometry for every domain;
- inferring object identity solely from spatial proximity;
- claiming biological equivalence or consciousness.

## 4. Canonical ownership and integration

AL-272-51 defines typed spatial reasoning contracts and algorithms. It does not create an independent canonical world model or geometry database.

| Concern | Canonical owner |
|---|---|
| Entity identity, semantic facts and world state | AL-113 |
| Knowledge graph and relation provenance | AL-272-41 |
| Evidence/source lineage | AL-050 |
| Uncertainty | AL-107 |
| Hypotheses and promotion lifecycle | AL-131 |
| Prediction and discrepancy | AL-272-37, AL-130 |
| Causal mechanisms and intervention claims | AL-272-38 |
| Experimental design and measurement validation | AL-272-39 |
| Memory and episodic spatial observations | AL-272-50 |
| Planning and goal decomposition | AL-272-34 |
| Metareasoning and resource budgets | AL-272-35 |
| Attention and working context | AL-272-36 |
| Information acquisition | AL-272-49 |
| Algorithm and skill ownership | AL-073, AL-121, AL-272 |
| CAD geometry and B-Rep | external/canonical MIR geometry subsystem contracts |
| Robot motion, collision safety and actuation | authorized robotics runtime/safety subsystem, not this specification |

Spatial observations and map hypotheses are source-linked candidates. Canonical semantic/world facts remain with AL-113 and AL-272-41.

## 5. Typed spatial ontology

### 5.1 Spatial entity
A spatial entity is a canonical entity with a spatially scoped representation. It may be a physical object, robot, machine, part, room, region, sensor, landmark, obstacle, surface or abstract spatial location.

Fields:
- canonical entity reference;
- spatial representation identity/revision;
- environment/map identity;
- geometry/pose references;
- frame identity;
- validity interval;
- source and uncertainty references;
- semantic class and affordance references;
- representation resolution and intended use.

### 5.2 Spatial region
A region is a bounded or unbounded subset of a declared space. It may be represented by boundaries, occupancy cells, surfaces, implicit functions, polygons, volumes or symbolic constraints. Region representation must state whether boundaries are open, closed, uncertain or partially observed.

### 5.3 Landmark
A landmark is a feature used for localization, orientation or map registration. It requires identity confidence, observation history, frame, stability assumptions and discriminative properties. A repeated visual pattern is not automatically a unique landmark.

### 5.4 Portal and passage
A portal represents a possible transition between regions, with directionality, width/height/clearance, traversability conditions, capacity, state and uncertainty. Connectivity does not imply physical traversability.

### 5.5 Obstacle and occupancy
Occupancy states include OCCUPIED, FREE, UNKNOWN, DYNAMIC, CONDITIONAL and CONFLICTED. Unknown is not free. Occupancy is tied to map resolution, sensor coverage, timestamp and confidence.

### 5.6 Pose and transform
A pose represents position and orientation of an entity relative to a named frame. A transform maps coordinates between explicitly named frames. Transform direction, convention, units, axis order, handedness, origin, parameterization and validity must be explicit.

### 5.7 Spatial relation
Typed relations include:
- TOPOLOGICAL: connected_to, inside, contains, overlaps, disjoint, adjacent_to, reachable_from, blocks, supports;
- DIRECTIONAL: left_of, right_of, above, below, in_front_of, behind, aligned_with;
- METRIC: distance_from, offset_from, orientation_difference;
- GEOMETRIC: intersects, touches, tangent_to, parallel_to, perpendicular_to, congruent_candidate;
- KINEMATIC: moving_toward, moving_away, rotating_about, attached_to;
- FUNCTIONAL: accessible_from, serviceable_from, visible_from, manipulable_from.

Every relation declares frame/context, temporal scope, semantics and evidence. Qualitative directional terms require a reference frame and observer convention.

## 6. Coordinate frames and transformation contracts

### 6.1 Frame taxonomy
Support named frames such as:
- WORLD_FRAME;
- ENVIRONMENT_FRAME;
- MAP_FRAME;
- BUILDING_FRAME;
- MACHINE_FRAME;
- ROBOT_BASE_FRAME;
- TOOL_FRAME;
- SENSOR_FRAME;
- CAMERA_FRAME;
- IMAGE_PIXEL_FRAME;
- PART_FRAME;
- FEATURE_FRAME;
- LOCAL_REGION_FRAME;
- BODY_FRAME;
- JOINT_FRAME.

Names are illustrative; actual frame identity is stable and scoped.

### 6.2 Frame definition
Each frame declares:
- frame ID and revision;
- parent frame, if any;
- origin definition;
- axis directions and order;
- handedness;
- units;
- dimensionality;
- coordinate parameterization;
- datum/reference realization where applicable;
- epoch/time dependence;
- calibration and uncertainty;
- source evidence;
- validity interval.

### 6.3 Transform contract
A transform T(A←B) maps coordinates expressed in frame B into frame A. The direction is explicit and must not be inferred from naming conventions alone.

Transform record includes:
- source frame B and target frame A;
- transformation type and mathematical representation;
- parameters and parameter covariance/uncertainty;
- calibration procedure and source;
- composition lineage;
- validity interval and epoch;
- numerical conditioning and residuals;
- inverse availability and conditions;
- error propagation method;
- approval status where used for safety-critical geometry.

Composition is allowed only when adjacent frame identities and revisions match. A transform chain must preserve order and convention. Inverse transforms are not assumed valid for singular or non-invertible mappings.

### 6.4 Coordinate semantics
Every coordinate tuple binds to:
- frame ID/revision;
- axis order;
- units;
- origin;
- handedness;
- dimension;
- epoch where relevant;
- uncertainty representation.

A bare tuple such as (x,y,z) is incomplete without these semantics.

## 7. Multiple spatial map layers

### 7.1 Topological map
Graph G=(V,E), where nodes represent places, regions, portals, landmarks or states, and edges represent permitted/observed transitions with direction, conditions, cost and uncertainty.

Topological maps support connectivity and route search but do not by themselves prove metric clearance or collision-free traversal.

### 7.2 Metric map
Represents spatial positions and relative distances, including occupancy grids, point-based maps, landmarks with metric coordinates and local metric submaps.

Metric maps declare resolution, origin, frame, measurement model and uncertainty. Grid cell size is not a guarantee of object boundary accuracy.

### 7.3 Geometric map
Represents surfaces, solids, curves, meshes, point clouds, implicit surfaces and boundary models. It must preserve model tolerance, tessellation error, units, frame and source.

### 7.4 Semantic map
Attaches canonical entity/concept references, labels, functions, affordances and constraints to spatial elements. Semantic labels do not establish geometry.

### 7.5 Dynamic map
Represents moving objects, changing occupancy, articulated structures, temporal obstacles and time-varying regions. Static and dynamic components are distinguished.

### 7.6 Topometric composition
A global topological graph may connect local metric/geometric submaps. Each edge carries the transform or relative-pose estimate linking local map frames, uncertainty, registration status and provenance.

No layer may silently overwrite another. Cross-layer consistency is checked through explicit contracts.

## 8. Spatial uncertainty and observability

Represent uncertainty at the level where it arises:
- point/pose uncertainty;
- orientation uncertainty;
- landmark identity uncertainty;
- boundary uncertainty;
- occupancy uncertainty;
- transform parameter uncertainty;
- map-registration uncertainty;
- trajectory uncertainty;
- topology/connectivity uncertainty;
- semantic classification uncertainty.

Support covariance matrices only where distributional assumptions and coordinate conventions are valid. Also support intervals, bounded sets, discrete hypotheses and qualitative uncertainty.

Covariance must be expressed in a declared frame and parameterization. Coordinate transformation requires appropriate propagation, including correlations when available. Do not treat unknown covariance as zero.

Observability and identifiability are distinct from numerical precision. A sensor configuration may be unable to determine a dimension or pose even if an optimizer returns a point estimate.

## 9. Localization, registration and map fusion

### 9.1 Localization
Estimate an entity pose relative to a map/frame using sensor observations, motion priors, landmarks and constraints. Return hypotheses and uncertainty, not only a point estimate.

### 9.2 Registration
Align two spatial datasets/maps using explicitly selected correspondences and a declared transformation family. Record:
- correspondence candidates and rejected pairs;
- inlier/outlier decisions;
- transform parameters;
- residual distribution;
- spatial coverage;
- degeneracy/conditioning;
- uncertainty;
- independent validation data.

A low residual on a narrow or degenerate sample does not prove global alignment.

### 9.3 Map fusion
Fusion requires compatible units, frames, epochs, resolutions, semantics and source trust. Preserve conflicting map hypotheses when evidence does not justify a unique merge.

### 9.4 Loop closure
A loop-closure candidate is a hypothesis that the current location matches a previously mapped location. Evaluate perceptual aliasing, geometric consistency, topology, temporal changes and independent constraints before graph optimization. A false loop closure can corrupt a map; it must be detected and reversible.

## 10. Spatial reasoning

### 10.1 Topological reasoning
Answer connectivity, containment, adjacency, separation, reachability and region-transition questions. Respect directionality, blocked passages, temporal state and unknown edges.

### 10.2 Metric reasoning
Compute distances, offsets, relative pose and proximity only when coordinate frames, units and uncertainty are compatible.

### 10.3 Geometric reasoning
Evaluate intersection, clearance, contact, fit, containment and shape constraints with tolerance-aware semantics. Approximate meshes and exact B-Rep must not be conflated.

### 10.4 Qualitative spatial reasoning
Use qualitative relations when precise coordinates are unavailable or unnecessary. Every relation must declare observer/reference frame and applicable convention. For example, left/right changes under viewpoint rotation; inside/contains is not interchangeable with near.

### 10.5 Affordance and accessibility reasoning
Distinguish geometric reachability from functional accessibility. A route may be connected but too narrow, too steep, blocked, unsafe or incompatible with a robot/tool envelope.

### 10.6 Spatial analogy
Cross-domain transfer may reuse relation structure (e.g. containment, adjacency, support) only after AL-272-32 mapping and target validation. Similar diagrams do not prove identical physical mechanisms.

## 11. Navigation and route planning

A navigation query includes:
- start pose/location and uncertainty;
- goal region/pose and tolerance;
- map snapshot/revision;
- allowed motion model;
- agent footprint and clearance;
- dynamic obstacle assumptions;
- traversability constraints;
- cost dimensions;
- time horizon;
- authority and safety constraints.

Route planner:
1. validate frame/map compatibility;
2. localize start and goal;
3. identify accessible topology;
4. construct free/unknown/occupied traversal model;
5. apply footprint inflation or configuration-space model;
6. generate candidate routes;
7. evaluate distance, time, energy, risk and information needs separately;
8. check dynamic obstacles and temporal validity;
9. produce route with uncertainty and assumptions;
10. define monitoring and replanning conditions;
11. return a proposal, not actuation authorization.

Unknown space must not be treated as free by default. A route through unknown regions may be an exploration proposal only under an explicit risk and authority policy.

## 12. Spatial imagination and counterfactual simulation

Spatial imagination means constructing a bounded internal candidate configuration from known objects, geometry and constraints. It does not mean inventing observations.

Permitted operations:
- translate/rotate a model under a declared frame;
- assemble/disassemble candidate configurations;
- test geometric constraints;
- simulate route alternatives;
- predict collision/clearance candidates;
- place hypothetical objects in explicitly marked hypothetical scenes;
- compare alternative layouts;
- query what-if spatial relations.

Every imagined state is tagged HYPOTHETICAL or SIMULATED, bound to source model revisions and assumptions, and cannot be written as observed reality.

Simulation fidelity, numerical tolerance and omitted physics are declared. Geometric non-intersection is not proof of dynamic collision safety, structural integrity, electrical safety or manufacturability.

## 13. Dynamic spatial prediction

Represent motion as time-indexed pose/region hypotheses. Include:
- coordinate frame and clock;
- position/orientation;
- velocity/acceleration where observable;
- articulated state;
- motion model and regime;
- process noise/uncertainty;
- object interaction assumptions;
- predicted occupancy envelope;
- validity horizon.

Prediction error is evaluated against timestamped observations under AL-272-37. Discrepancy may arise from sensor error, localization drift, wrong object association, model mismatch, unmodeled force, regime change or map change.

## 14. Spatial memory lifecycle

Spatial observations enter AL-272-50 as episodic records with sensor/source/time/frame metadata. Candidate landmarks, regions, relations and map updates remain derived proposals. Canonical semantic identity and world-state changes route through AL-113/AL-272-41.

Map snapshots are versioned. Corrections, remapping and loop closure create auditable revisions. Old map snapshots remain inspectable. A new map version does not rewrite the history of what the system previously believed.

## 15. Safety, authority and engineering use

This specification does not authorize physical movement, machine control, robot navigation or industrial actuation.

Before spatial outputs can inform a safety-relevant operation, separate systems must establish:
- sensor calibration and health;
- coordinate frame correctness;
- bounded localization and geometry error;
- obstacle coverage and unknown-space policy;
- collision model validity;
- dynamic obstacle handling;
- fail-safe stop and recovery;
- hazard analysis and independent verification;
- human/organizational authorization;
- runtime interlocks and monitoring.

CAD/engineering uses require tolerance, datum, units, model revision and manufacturing constraints. A visualization or nominal geometric fit is not a validated production design.

## 16. Procedures

### AL272-51-01 — Spatial query and intent classification
Determine whether the task concerns topology, metric geometry, object location, navigation, layout, motion or spatial comparison.

### AL272-51-02 — Spatial entity binding
Bind spatial representation to canonical entity identity without inferring identity from proximity.

### AL272-51-03 — Environment and map identity assignment
Assign environment/map identity, revision and intended-use scope.

### AL272-51-04 — Coordinate frame declaration
Validate frame origin, axes, handedness, units, dimensionality and epoch.

### AL272-51-05 — Coordinate tuple validation
Reject or quarantine unbound/incomplete coordinate tuples.

### AL272-51-06 — Transform graph construction
Construct a directed graph of frame transformations with revision-bound edges.

### AL272-51-07 — Transform chain composition
Compose transforms only across compatible frame identities and conventions.

### AL272-51-08 — Transform inverse validation
Determine whether inverse exists and assess conditioning and error.

### AL272-51-09 — Transform uncertainty propagation
Propagate parameter and measurement uncertainty through transformations.

### AL272-51-10 — Topological map construction
Create region/place/portal graph with typed, directed connectivity.

### AL272-51-11 — Metric map construction
Create coordinate-bound metric representation with resolution and uncertainty.

### AL272-51-12 — Geometric map ingestion
Bind point clouds, meshes, surfaces, solids or implicit geometry to frame and tolerance.

### AL272-51-13 — Semantic map association
Attach canonical semantic references and affordances to spatial entities.

### AL272-51-14 — Dynamic occupancy update
Update time-indexed occupancy without overwriting prior observations.

### AL272-51-15 — Spatial relation extraction
Extract topological, directional, metric and geometric relations with frame semantics.

### AL272-51-16 — Qualitative spatial reasoning
Evaluate qualitative relations when metric coordinates are absent or unnecessary.

### AL272-51-17 — Metric spatial reasoning
Compute distance, offset and relative pose under compatible frames and units.

### AL272-51-18 — Geometric constraint evaluation
Evaluate intersections, containment, clearance and contact under declared tolerances.

### AL272-51-19 — Region and portal accessibility evaluation
Assess connectivity separately from clearance, traversability and functional accessibility.

### AL272-51-20 — Landmark candidate detection
Generate landmark candidates with distinctiveness and stability estimates.

### AL272-51-21 — Landmark identity and data-association validation
Evaluate competing correspondences and perceptual aliasing.

### AL272-51-22 — Localization hypothesis generation
Generate pose hypotheses from observations, map and motion constraints.

### AL272-51-23 — Localization uncertainty evaluation
Evaluate observability, degeneracy and uncertainty calibration.

### AL272-51-24 — Spatial map registration
Estimate alignment between maps/datasets with residual and coverage checks.

### AL272-51-25 — Map fusion and conflict preservation
Fuse compatible layers while preserving incompatible or conflicting alternatives.

### AL272-51-26 — Loop-closure candidate verification
Validate revisited-place hypotheses before graph optimization.

### AL272-51-27 — Topometric map composition
Connect global topology to local metric submaps through revision-bound transforms.

### AL272-51-28 — Route graph generation
Generate traversable graph from topology, occupancy and agent constraints.

### AL272-51-29 — Spatial goal localization
Represent goal region/pose and tolerance in an explicit frame.

### AL272-51-30 — Candidate route generation
Generate alternative paths without executing them.

### AL272-51-31 — Multi-criteria route evaluation
Compare distance, time, energy, risk and information requirements separately.

### AL272-51-32 — Clearance and footprint validation
Evaluate agent/tool footprint and clearance along candidate routes.

### AL272-51-33 — Dynamic obstacle prediction
Estimate time-dependent occupancy and trajectory envelopes.

### AL272-51-34 — Route monitoring and replanning trigger
Detect stale maps, blocked paths, localization degradation and goal changes.

### AL272-51-35 — Spatial configuration imagination
Generate explicitly hypothetical spatial configurations from source geometry and constraints.

### AL272-51-36 — Geometric what-if evaluation
Evaluate candidate transformations, assembly, layout and collision candidates within declared simulation limits.

### AL272-51-37 — Spatial memory encoding
Record spatial observations as episodic traces with frame, time, sensor and source metadata.

### AL272-51-38 — Map revision and remapping audit
Create new map revisions and preserve previous representations and reasons for change.

### AL272-51-39 — Spatial prediction and error analysis
Compare predicted poses/occupancy with observations and route discrepancies.

### AL272-51-40 — Spatial knowledge owner routing
Route semantic facts, uncertainty, hypotheses, memory and algorithm candidates to canonical owners.

### AL272-51-41 — Spatial safety and authority gate
Verify that a spatial proposal is not mistaken for authorization to move or actuate.

### AL272-51-42 — Spatial resource and resolution selection
Choose map resolution and computational detail according to task tolerance and resource budget.

### AL272-51-43 — Spatial map quality evaluation
Assess coverage, consistency, resolution, uncertainty, temporal freshness and registration quality.

### AL272-51-44 — Spatial retrieval and explanation
Retrieve spatial facts and explain frame, source, uncertainty and map revision.

### AL272-51-45 — Spatial world-model consistency audit
Check cross-layer consistency and canonical owner integrity without mutating canonical data.

## 17. Invariants

1. Every spatial representation has stable identity.
2. Every mutable spatial representation has explicit revision.
3. Every map binds to an environment identity.
4. Every map declares intended use.
5. Every map declares spatial extent.
6. Every map declares resolution or representation precision.
7. Every map declares frame identity.
8. Every map declares temporal validity.
9. Every map binds provenance.
10. Every map binds uncertainty.
11. Spatial entity identity is canonical-owner controlled.
12. Proximity does not prove identity.
13. Similar shape does not prove identity.
14. Similar appearance does not prove identity.
15. Entity aliases remain explicit.
16. Spatial representation does not replace semantic identity.
17. Unknown spatial state remains unknown.
18. Unobserved region is not free by default.
19. Unobserved region is not occupied by default.
20. Conflicting occupancy remains conflicted.
21. Dynamic and static occupancy are distinct.
22. Occupancy is timestamped.
23. Occupancy is resolution-bound.
24. Occupancy is source-bound.
25. Occupancy confidence is explicit.
26. Free-space assertion requires declared observation model.
27. Map coverage is explicit.
28. Blind spots are explicit where known.
29. Sensor field of view is considered.
30. Sensor calibration status is retained.
31. Sensor pose is frame-bound.
32. Sensor clock is identified.
33. Coordinate tuples always bind to a frame.
34. Coordinate tuples declare axis order.
35. Coordinate tuples declare units.
36. Coordinate tuples declare dimensionality.
37. Coordinate tuples declare handedness through frame definition.
38. Coordinate tuples declare epoch where relevant.
39. Coordinate tuple without frame is invalid or quarantined.
40. Bare x/y/z values are not self-describing.
41. Frame identity is stable.
42. Frame revision is explicit.
43. Frame origin is defined.
44. Frame axes are defined.
45. Axis order is explicit.
46. Handedness is explicit.
47. Units are explicit.
48. Dimension is explicit.
49. Coordinate parameterization is explicit.
50. Parent frame is explicit where applicable.
51. Frame validity interval is explicit.
52. Dynamic frame epoch is explicit.
53. Frame calibration source is retained.
54. Frame uncertainty is retained.
55. Transform source frame is explicit.
56. Transform target frame is explicit.
57. Transform direction is explicit.
58. Transform parameterization is explicit.
59. Transform convention is explicit.
60. Transform units are explicit.
61. Transform revision is explicit.
62. Transform validity is explicit.
63. Transform provenance is retained.
64. Transform parameter uncertainty is retained.
65. Transform residuals are retained where estimated.
66. Transform chain order is preserved.
67. Transform composition requires matching intermediate frame identity.
68. Transform composition requires compatible revisions.
69. Transform composition requires compatible conventions.
70. Transform inverse is not assumed.
71. Singular transform is detected.
72. Ill-conditioned transform is flagged.
73. Transform uncertainty is propagated.
74. Correlation is retained where available.
75. Unknown uncertainty is not set to zero.
76. Empirical transform errors are not hidden.
77. Coordinate transformation does not redefine source frame.
78. Map alignment does not imply semantic equivalence.
79. Global and local frames remain distinct.
80. Sensor and body frames remain distinct.
81. Image pixel coordinates are not metric coordinates without calibration.
82. Machine coordinates are not world coordinates without transform.
83. Part coordinates are not assembly coordinates without transform.
84. Coordinate epoch is preserved for dynamic frames.
85. Mixed spatial/temporal coordinates are typed.
86. Topological map is distinct from metric map.
87. Metric map is distinct from geometric model.
88. Geometric model is distinct from semantic map.
89. Semantic map is distinct from canonical world model.
90. Dynamic map is time-indexed.
91. Map layer identity is explicit.
92. Cross-layer references are revision-bound.
93. Topological node has stable identity.
94. Topological edge has stable identity.
95. Edge direction is explicit.
96. Edge traversability is distinct from connectivity.
97. Edge cost dimensions are explicit.
98. Edge conditions are explicit.
99. Edge uncertainty is explicit.
100. Blocked portal is not traversable.
101. Portal dimensions are explicit where relevant.
102. Clearance is evaluated against agent/tool footprint.
103. Region boundary semantics are explicit.
104. Open and closed boundaries are distinct.
105. Partial boundary observation is represented.
106. Uncertain boundary is represented.
107. Region containment is not proximity.
108. Overlap is not containment.
109. Disjointness requires declared geometry/semantics.
110. Qualitative relation binds a reference frame.
111. Left/right binds observer convention.
112. Front/behind binds orientation convention.
113. Above/below binds vertical axis convention.
114. Directional relations may change under frame transformation.
115. Relation temporal scope is explicit.
116. Relation provenance is explicit.
117. Relation uncertainty is explicit.
118. Spatial relation is typed.
119. Spatial relation does not silently imply causation.
120. Adjacency does not imply accessibility.
121. Connectivity does not imply safety.
122. Visibility does not imply reachability.
123. Reachability does not imply manipulability.
124. Geometric intersection uses declared tolerance.
125. Tangency uses declared tolerance.
126. Parallelism uses declared angular tolerance.
127. Perpendicularity uses declared angular tolerance.
128. Clearance uses declared metric units.
129. Approximate mesh is not exact B-Rep.
130. Tessellation error is recorded.
131. Geometric kernel tolerance is recorded.
132. Geometric result binds model revision.
133. Collision candidate is not collision certification.
134. Non-intersection in static geometry does not prove dynamic safety.
135. Physical contact model is explicit.
136. Material deformation is not inferred from rigid geometry.
137. Functional affordance is distinct from geometric shape.
138. Semantic label does not prove affordance.
139. Accessibility is evaluated separately from topology.
140. Agent footprint is explicit.
141. Tool envelope is explicit.
142. Motion constraints are explicit.
143. Slope/step/clearance constraints are explicit where relevant.
144. Traversability conditions are time-bound.
145. Dynamic obstacle is time-indexed.
146. Moving object identity is tracked with uncertainty.
147. Data association alternatives are retained.
148. Perceptual aliasing is evaluated.
149. Landmark identity is not inferred from one weak feature.
150. Landmark stability assumptions are explicit.
151. Landmark observation history is retained.
152. Landmark frame is explicit.
153. Landmark uncertainty is explicit.
154. Localization returns uncertainty.
155. Localization may return multiple hypotheses.
156. Localization distinguishes pose estimate from ground truth.
157. Localization observability is assessed.
158. Degenerate geometry is detected.
159. Sensor configuration limits are reported.
160. Motion prior is explicit.
161. Sensor model is explicit.
162. Map revision used for localization is explicit.
163. Localization result is timestamped.
164. Map registration binds source and target datasets.
165. Registration frame compatibility is checked.
166. Registration units are checked.
167. Registration epoch is checked.
168. Correspondences are recorded.
169. Rejected correspondences are recorded.
170. Inlier/outlier rules are explicit.
171. Residual distribution is retained.
172. Spatial coverage is evaluated.
173. Degeneracy is evaluated.
174. Independent validation data is used where feasible.
175. Low residual alone does not prove global alignment.
176. Narrow spatial coverage is flagged.
177. Map fusion preserves source lineage.
178. Map fusion preserves conflicting alternatives.
179. Map fusion checks resolution compatibility.
180. Map fusion checks frame compatibility.
181. Map fusion checks semantic compatibility.
182. Map fusion checks temporal compatibility.
183. Map fusion checks source trust.
184. Fusion does not silently overwrite prior map.
185. Loop closure is a hypothesis.
186. Loop closure checks perceptual aliasing.
187. Loop closure checks geometric consistency.
188. Loop closure checks topology.
189. Loop closure checks temporal change.
190. Loop closure checks independent constraints where available.
191. False loop closure risk is assessed.
192. Loop closure optimization is revisioned.
193. Previous map remains recoverable.
194. Topometric edge binds relative transform.
195. Topometric edge binds transform uncertainty.
196. Local submap frame is explicit.
197. Global topology does not invent local geometry.
198. Local metric map does not invent global connectivity.
199. Topological path does not prove collision-free path.
200. Metric shortest path does not prove lowest risk.
201. Route query binds start state.
202. Route query binds goal state.
203. Goal tolerance is explicit.
204. Route query binds map revision.
205. Route query binds agent footprint.
206. Route query binds motion model.
207. Route query binds time horizon.
208. Route query binds traversability constraints.
209. Route query binds authority state.
210. Start localization uncertainty is considered.
211. Goal localization uncertainty is considered.
212. Unknown space is not treated as free by default.
213. Exploration through unknown space requires explicit policy.
214. Occupancy inflation uses declared footprint.
215. Clearance is evaluated along full path.
216. Dynamic obstacles are considered over time.
217. Route alternatives are preserved.
218. Route costs remain multidimensional.
219. Distance is distinct from time.
220. Time is distinct from energy.
221. Energy is distinct from risk.
222. Risk is distinct from information value.
223. Weighted scalar route score declares weights.
224. Pareto alternatives are preserved where incomparable.
225. Route planner returns proposal only.
226. Route output does not authorize motion.
227. Route monitoring conditions are explicit.
228. Replanning triggers are explicit.
229. Stale map triggers review.
230. Localization degradation triggers review.
231. Blocked route triggers replanning.
232. Goal change invalidates prior route as needed.
233. Safety stop belongs to authorized runtime.
234. Spatial imagination is explicitly hypothetical.
235. Simulated state is distinct from observed state.
236. Hypothetical object is distinct from real entity.
237. What-if result binds source model revision.
238. What-if result binds assumptions.
239. Simulation horizon is explicit.
240. Simulation fidelity is explicit.
241. Numerical tolerance is explicit.
242. Omitted physics is declared.
243. Geometric feasibility is not manufacturing feasibility.
244. Static fit is not dynamic fit.
245. Geometric non-intersection is not safety certification.
246. Imagined configuration is not canonical world state.
247. Simulated observation is not sensor evidence.
248. Spatial counterfactual is not historical fact.
249. Candidate assembly is not approved assembly.
250. Candidate layout is not installed layout.
251. Dynamic pose is timestamped.
252. Trajectory binds coordinate frame.
253. Trajectory binds clock.
254. Velocity units are explicit.
255. Acceleration units are explicit.
256. Motion model is declared.
257. Regime changes are considered.
258. Process noise is explicit where modeled.
259. Trajectory uncertainty is preserved.
260. Predicted occupancy is time-indexed.
261. Prediction horizon is explicit.
262. Prediction is evaluated against timestamped observations.
263. Prediction error is typed.
264. Sensor error is distinguished from model error.
265. Localization drift is distinguished from object motion.
266. Data association error is considered.
267. Map change is distinguished from pose change.
268. Unmodeled dynamics remain possible.
269. Spatial observation is stored as episodic trace.
270. Observation includes source/sensor identity.
271. Observation includes timestamp and clock metadata.
272. Observation includes sensor frame.
273. Observation includes calibration revision.
274. Observation includes map revision.
275. Observation includes uncertainty.
276. Observation includes privacy/retention classification where applicable.
277. Map update is a derived candidate.
278. Map update binds exact source observations.
279. Map update is versioned.
280. Map update records reason for change.
281. Remapping does not erase prior map belief.
282. Old map snapshot remains inspectable.
283. Canonical semantic identity remains AL-113 governed.
284. Canonical graph relation remains AL-272-41 governed.
285. Provenance remains AL-050 governed.
286. Uncertainty remains AL-107 governed.
287. Hypothesis lifecycle remains AL-131 governed.
288. Spatial episodic memory remains AL-272-50 governed.
289. Planning remains AL-272-34 governed.
290. Resource allocation remains AL-272-35 governed.
291. Attention/working memory remains AL-272-36 governed.
292. Information acquisition remains AL-272-49 governed.
293. No duplicate world model is created.
294. No duplicate entity registry is created.
295. No duplicate provenance store is created.
296. No duplicate uncertainty store is created.
297. No geometry kernel is silently replaced.
298. No robotics runtime is silently activated.
299. No physical motion is authorized by this specification.
300. No machine actuation is authorized by this specification.
301. No uncalibrated sensor output is asserted as exact position.
302. No unknown obstacle is silently ignored.
303. No map is treated as ground truth without qualification.
304. No transform is applied without frame compatibility.
305. No coordinate is interpreted without units.
306. No coordinate is interpreted without axis convention.
307. No map is merged solely by visual similarity.
308. No spatial relation is asserted without context.
309. No navigation result is described as executed without runtime evidence.
310. No route is certified safe by this algorithm alone.
311. No CAD nominal geometry is assumed manufacturing-valid.
312. No tolerance is silently discarded.
313. No uncertainty is silently removed by visualization.
314. No map resolution is confused with accuracy.
315. No registration residual is treated as total error.
316. No single localization mode is assumed universally observable.
317. No loop closure is accepted solely on appearance.
318. No route objective is reduced to distance without declared policy.
319. No hypothetical state is stored as observed state.
320. No simulated trajectory is reported as actual movement.
321. No source observation is overwritten by a map projection.
322. No canonical fact is promoted automatically.
323. No algorithm or skill is promoted automatically.
324. No approval is inferred from successful simulation.
325. No physical experiment is initiated.
326. No external sensor/data access bypasses authority.
327. No safety-critical operation bypasses independent gates.
328. Every spatial output declares applicable assumptions.
329. Every spatial output declares map/frame revision.
330. Every spatial output declares uncertainty or its absence.
331. Every spatial output preserves source lineage.
332. Every spatial transformation is auditable.
333. Every map update is replayable where source data permits.
334. Every map conflict remains visible until resolved.
335. Every cross-layer relation is typed.
336. Every coordinate operation is deterministic or declares stochastic method.
337. Randomized estimation records seed where feasible.
338. Resource budget is explicit.
339. Resolution selection is justified by task tolerance.
340. Memory/storage growth is bounded by policy.
341. Retrieval is access-controlled.
342. Spatial exports preserve frame metadata.
343. Imported maps are untrusted until validated.
344. Imported map units and frames are checked.
345. Imported map provenance is retained.
346. Imported map conflicts are not silently resolved.
347. Implementation status is explicit.
348. Fixture status is explicit.
349. Test status is explicit.
350. CI is not invoked without explicit user request.

## 18. Acceptance criteria

- Topological, metric, geometric, semantic and dynamic representations are distinct and cross-linked.
- Coordinate tuples and transformations are frame-, unit-, convention- and revision-bound.
- Uncertainty and unknown space are preserved.
- Connectivity, traversability, accessibility and safety are separate judgments.
- Localization, registration and loop closure preserve alternative hypotheses and error bounds.
- Route planning produces proposals and cannot authorize physical movement.
- Spatial imagination is explicitly hypothetical and source-linked.
- Map revisions preserve prior snapshots and provenance.
- CAD/robotics integrations route through their canonical owners and independent safety gates.
- No implementation or physical behavior is claimed before execution and validation.

## 19. Open implementation questions

1. Which spatial structures already exist in AL-113 and AL-272-41?
2. Which current SQL tables can reference frame/map revisions without duplicate entity stores?
3. Which MIR geometry subsystem contracts expose B-Rep, mesh, point-cloud and transform types?
4. Which coordinate convention is canonical for each MIR CAD and robotics subsystem?
5. How are units and tolerances represented in existing geometry code?
6. Is there an existing transform graph, and how are inverse/composition errors handled?
7. Which robot/map middleware, if any, is in scope for a later adapter?
8. How are sensor timestamps synchronized?
9. Which localization/registration datasets can be used as deterministic fixtures?
10. Which spatial uncertainty representation is supported by current numeric infrastructure?
11. How should map snapshots and deltas be stored without duplicating raw sensor payloads?
12. What are the required privacy/retention rules for camera and sensor data?
13. Which first vertical slice should be implemented: coordinate-frame contracts, topological/metric map references, or spatial relation reasoning?
14. What tolerance and independent verification requirements apply to CAD/engineering outputs?
15. Which safety authority owns any future physical navigation or actuation integration?

Inspect current AL-113, AL-272-41, AL-272-50, MIR geometry contracts and existing SQL schema before implementation. This specification authorizes no physical movement, machine actuation, autonomous map promotion or production deployment.

## 20. References

- Epstein et al. (2017), *The cognitive map in humans: spatial navigation and beyond*. https://doi.org/10.1038/nn.4656
- Jeffery (2024), *The mosaic structure of the mammalian cognitive map*. https://doi.org/10.3758/s13420-023-00618-9
- Fenton (2024), *Remapping revisited: how the hippocampus represents different spaces*. https://doi.org/10.1038/s41583-024-00817-x
- Neupane, Fiete & Jazayeri (2024), *Mental navigation in the primate entorhinal cortex*. https://doi.org/10.1038/s41586-024-07557-z
- *Spatial goal coding in the hippocampal formation* (2022). https://doi.org/10.1016/j.neuron.2021.12.012
- *Constructing Maps for Autonomous Robotics: An Introductory Conceptual Overview* (2023). https://doi.org/10.3390/electronics12132925
- *A Review on Map-Merging Methods for Typical Map Types in Multiple-Ground-Robot SLAM Solutions* (2020). https://doi.org/10.3390/s20236988
- *Mobile Robots for Environment-Aware Navigation: A Code-Free Approach with Topometric Maps* (2025). https://doi.org/10.3390/robotics14020019
- *Active Mapping and Robot Exploration: A Survey* (2021). https://doi.org/10.3390/s21072445
- ISO 19111:2019, *Geographic information — Referencing by coordinates*. https://www.iso.org/standard/74039.html
- OGC Testbed-18, *Reference Frame Transformation Engineering Report*. https://docs.ogc.org/per/22-038r2.html

These sources motivate spatial representation and reasoning contracts; they do not validate this IThink design or authorize physical operation.
