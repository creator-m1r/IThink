# Research 182 — Spatial intelligence, mapping, localization and dynamic environment understanding

**Purpose:** evidence register for AL-AR04-594. This is a research index and architecture input, not a clause-by-clause standards compliance assessment or proof of implementation correctness.

## Research synthesis

### A. Spatial reference and semantics

A spatial record is only interpretable when its reference system, axis conventions, units, epoch, frame and transformation lineage are known. ISO/IEC 18026:2025 provides a current Spatial Reference Model for unambiguous spatial positioning and geometric information. ISO 19111 addresses coordinate referencing; ISO 19107 covers spatial schemas; ISO 19108:2002 covers temporal schema; ISO 19109:2025 defines the general feature model and rules for application schemas. ISO 19112 adds geographic-identifier referencing. Geographic information standards are useful for coordinate and data semantics, but they do not define all robot-local coordinate conventions or solve sensor calibration. ISO 19164:2024 provides an indoor feature model; ISO 19156:2023 models observations, measurements and samples.

### B. Navigation performance is measurable but not equivalent to safety

ISO 18646-2:2024 defines performance criteria and test methods for navigation of mobile service robots, including pose accuracy/repeatability, obstacle detection and avoidance, path deviation, narrow passages and mapping accuracy. Its stated scope is indoor mobile platforms in contact with the travel surface. The standard explicitly says these criteria are not verification or validation of safety requirements. Therefore AL-594 treats navigation-performance testing and safety validation as separate evidence paths. ISO 18646-1:2016 addresses locomotion performance for wheeled service robots and has a narrower scope. ISO 19157-1:2023 describes geographic data-quality components and evaluation/reporting principles but does not set universal minimum acceptable quality levels.

### C. Mapping and localization are coupled estimates

SLAM estimates robot trajectory and map together. Odometry, localization against an existing map, local submapping, loop closure and globally optimized reconstruction are distinct operations and evidence states. Factor-graph methods provide a general representation for combining constraints and preserving estimation structure; occupancy grids and octree maps represent uncertainty about free/occupied space; surface/ESDF representations support geometric planning but depend on discretization and truncation assumptions.

A loop-closure candidate can be false. Global optimization can revise past poses. A visually plausible map is not independent ground truth. Preserve pre-optimization estimates, constraints, residuals, map revisions and independent reference measurements.

### D. Dynamic scenes and unknown space

A static map is insufficient for environments with people, vehicles, moving equipment, temporary obstacles and changing access conditions. Dynamic tracks require time, identity hypotheses, velocity, extent, occlusion and uncertainty. Predictions must remain separate from observations. Unknown, unobserved, occluded, stale and free are distinct states; no default conversion to free space is permitted.

### E. Middleware and implementation references

ROS 2 tf2 provides time-aware transform infrastructure; message filters support timestamped message synchronization; Nav2 provides a navigation framework with planners, controllers, costmaps and behavior trees. SLAM Toolbox, Cartographer, ORB-SLAM3, RTAB-Map, OctoMap, Voxblox, GTSAM and Kalibr are implementation/research resources with distinct assumptions and sensor domains. None is automatically a universal solution, safety controller or validation authority.

## Bibliography (28 sources)

1. **ISO 18646-2:2024 — Robotics — Performance criteria and related test methods for service robots — Part 2: Navigation.** https://www.iso.org/standard/82643.html — Navigation performance test methods for mobile service robots: pose accuracy/repeatability, obstacle detection/avoidance, path deviation, narrow passages and mapping accuracy. Indoor scope; not a safety validation standard.

2. **ISO 18646-1:2016 — Robotics — Performance criteria and related test methods for service robots — Part 1: Locomotion for wheeled robots.** https://www.iso.org/standard/63127.html — Locomotion performance testing for wheeled service robots in indoor environments; ISO catalogue reports confirmation in 2021.

3. **ISO/IEC 18026:2025 — Information technology — Spatial Reference Model (SRM).** https://www.iso.org/standard/87028.html — Spatial positioning and information processing; precise geometric properties such as position, direction, orientation and distance.

4. **ISO 19111:2019 — Geographic information — Referencing by coordinates.** https://www.iso.org/standard/74039.html — Coordinate reference systems and coordinate transformations; verify amendments and current catalogue status.

5. **ISO 19107:2019 — Geographic information — Spatial schema.** https://www.iso.org/standard/66175.html — Conceptual schema for spatial characteristics and geometry/topology.

6. **ISO 19108:2002 — Geographic information — Temporal schema.** https://www.iso.org/standard/26013.html — Temporal characteristics and temporal reference structures for geographic information.

7. **ISO 19115-1:2014 — Geographic information — Metadata — Part 1: Fundamentals.** https://www.iso.org/standard/53798.html — Metadata describing geographic datasets, services and lineage; check amendment and current status.

8. **ISO 19157-1:2023 — Geographic information — Data quality — Part 1: General requirements.** https://www.iso.org/standard/78900.html — Data-quality concepts and evaluation for geographic information.

9. **ISO 19109:2025 — Geographic information — Rules for application schema.** https://www.iso.org/standard/84700.html — Rules for defining application schemas and feature concepts.

10. **ISO 19112:2019 — Geographic information — Spatial referencing by geographic identifiers.** https://www.iso.org/standard/74040.html — Spatial referencing through geographic identifiers as a complement to coordinate-based reference.

11. **ISO 19131:2022 — Geographic information — Data product specifications.** https://committee.iso.org/sites/tc211/home/projects/projects-per-working-group.html — Specification of geographic data products, requirements and delivery expectations; ISO TC 211 lists ISO 19131:2022 as published.

12. **ISO 19649:2017 — Robotics — Mobile robots — Vocabulary.** https://www.iso.org/standard/65668.html — Mobile robot terminology, including pose, SLAM, path and trajectory planning concepts.

13. **ISO 8373:2021 — Robotics — Vocabulary.** https://www.iso.org/standard/75539.html — General robotics vocabulary and definitions; verify revision work before normative reliance.

14. **OGC API — Features — OGC API Features Standard.** https://ogcapi.ogc.org/features/ — Web API standard for access to geospatial features; useful for interoperable spatial entity exchange.

15. **OGC SensorThings API — OGC SensorThings API Standard.** https://www.ogc.org/standard/sensorthings/ — Interoperable representation and exchange of observations, sensors and Things.

16. **ROS 2 tf2 — tf2 coordinate transform library.** https://docs.ros.org/en/rolling/Concepts/Intermediate/About-Tf2.html — Time-aware coordinate-frame transforms and transform-tree concepts; implementation behavior must be version-pinned.

17. **ROS 2 message filters — Message Filters.** https://docs.ros.org/en/rolling/p/message_filters/ — Synchronizing and filtering timestamped sensor messages; does not by itself guarantee hardware clock synchronization.

18. **Navigation2 — Nav2 documentation.** https://docs.nav2.org/ — ROS 2 navigation framework concepts: behavior trees, planners, controllers, costmaps and lifecycle.

19. **slam_toolbox — SLAM Toolbox documentation.** https://docs.ros.org/en/ros2_packages/jazzy/api/slam_toolbox/ — 2D SLAM and pose-graph mapping package for ROS 2; not a universal mapping solution.

20. **Cartographer — Cartographer documentation.** https://google-cartographer.readthedocs.io/en/latest/ — Real-time simultaneous localization and mapping for 2D/3D sensor configurations.

21. **ORB-SLAM3 — Campos et al., ORB-SLAM3: An Accurate Open-Source Library for Visual, Visual-Inertial and Multi-Map SLAM.** https://arxiv.org/abs/2007.11898 — Visual, visual-inertial and multi-map SLAM; peer-reviewed research with implementation details.

22. **RTAB-Map — Real-Time Appearance-Based Mapping.** https://introlab.github.io/rtabmap/ — Appearance-based loop closure and RGB-D/stereo/lidar mapping ecosystem; consult exact release and sensor assumptions.

23. **OctoMap — Hornung et al., OctoMap: An Efficient Probabilistic 3D Mapping Framework Based on Octrees.** https://doi.org/10.1007/s10514-012-9321-0 — Probabilistic occupancy mapping and octree-based 3D representation.

24. **Voxblox — Oleynikova et al., Voxblox: Incremental 3D Euclidean Signed Distance Fields for On-Board MAV Planning.** https://arxiv.org/abs/1611.03631 — Incremental ESDF construction for planning; resolution and truncation choices affect downstream geometry.

25. **GTSAM — Georgia Tech Smoothing and Mapping Library.** https://gtsam.org/ — Factor-graph optimization library for estimation and SLAM; an implementation resource, not proof of estimator correctness.

26. **Kalibr — ETH Zurich — Kalibr camera/IMU calibration.** https://github.com/ethz-asl/kalibr — Camera, IMU and multi-sensor calibration tools; calibration quality remains dataset- and setup-dependent.

27. **Elfes 1989 — Using Occupancy Grids for Mobile Robot Perception and Navigation.** https://doi.org/10.1109/2.30720 — Foundational probabilistic occupancy-grid mapping and robot perception/navigation.

28. **Dellaert & Kaess 2017 — Factor Graphs for Robot Perception.** https://doi.org/10.1561/2300000043 — Factor-graph formulation for robotics estimation, SLAM and uncertainty-aware optimization.

## Normative and technical-use warnings

- Verify the current edition, amendments, corrigenda, national adoption, legal status and application scope of every standard before normative use.
- ISO 18646-2:2024 is a navigation performance test standard for a defined class of mobile service robots; it does not validate safety requirements and does not automatically apply to manipulators, aerial robots, legged robots or all outdoor environments.
- Geospatial coordinate-reference standards do not replace robot-specific calibration, sensor extrinsic estimation, time synchronization or transform validation.
- ROS 2 packages and mapping libraries are implementation references. Version, configuration, sensor model, coordinate convention, licensing, maintenance status and known limitations must be checked before adoption.
- Research papers and library documentation do not establish that a specific IThink implementation is correct or that a map is safe for physical navigation.
- No implementation, benchmark or physical experiment is claimed by this bibliography.
