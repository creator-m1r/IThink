# AL-594 — Spatial invariants and read-only audit projections

**Parent:** AL-AR04-594. **Invariant range:** INV-594-001…300. **Read-only views:** 31. **Level:** L1 documentary specification.

## Normative invariant register

A violated invariant blocks the affected spatial claim, map revision, localization result, route or execution request until a reviewable disposition exists. Invariants constrain evidence and reasoning; they do not themselves implement a navigation safety controller.

- **INV-594-001 — spatial task and environment context:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-002 — spatial task and environment context:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-003 — spatial task and environment context:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-004 — spatial task and environment context:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-005 — spatial task and environment context:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-006 — spatial task and environment context:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-007 — spatial task and environment context:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-008 — spatial task and environment context:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-009 — spatial task and environment context:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-010 — spatial task and environment context:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-011 — spatial entity identity and ontology:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-012 — spatial entity identity and ontology:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-013 — spatial entity identity and ontology:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-014 — spatial entity identity and ontology:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-015 — spatial entity identity and ontology:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-016 — spatial entity identity and ontology:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-017 — spatial entity identity and ontology:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-018 — spatial entity identity and ontology:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-019 — spatial entity identity and ontology:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-020 — spatial entity identity and ontology:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-021 — coordinate reference systems and frames:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-022 — coordinate reference systems and frames:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-023 — coordinate reference systems and frames:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-024 — coordinate reference systems and frames:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-025 — coordinate reference systems and frames:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-026 — coordinate reference systems and frames:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-027 — coordinate reference systems and frames:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-028 — coordinate reference systems and frames:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-029 — coordinate reference systems and frames:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-030 — coordinate reference systems and frames:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-031 — time-dependent transform graph:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-032 — time-dependent transform graph:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-033 — time-dependent transform graph:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-034 — time-dependent transform graph:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-035 — time-dependent transform graph:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-036 — time-dependent transform graph:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-037 — time-dependent transform graph:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-038 — time-dependent transform graph:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-039 — time-dependent transform graph:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-040 — time-dependent transform graph:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-041 — sensor observation provenance:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-042 — sensor observation provenance:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-043 — sensor observation provenance:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-044 — sensor observation provenance:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-045 — sensor observation provenance:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-046 — sensor observation provenance:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-047 — sensor observation provenance:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-048 — sensor observation provenance:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-049 — sensor observation provenance:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-050 — sensor observation provenance:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-051 — sensor clock synchronization:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-052 — sensor clock synchronization:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-053 — sensor clock synchronization:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-054 — sensor clock synchronization:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-055 — sensor clock synchronization:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-056 — sensor clock synchronization:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-057 — sensor clock synchronization:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-058 — sensor clock synchronization:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-059 — sensor clock synchronization:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-060 — sensor clock synchronization:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-061 — spatial calibration and extrinsics:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-062 — spatial calibration and extrinsics:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-063 — spatial calibration and extrinsics:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-064 — spatial calibration and extrinsics:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-065 — spatial calibration and extrinsics:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-066 — spatial calibration and extrinsics:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-067 — spatial calibration and extrinsics:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-068 — spatial calibration and extrinsics:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-069 — spatial calibration and extrinsics:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-070 — spatial calibration and extrinsics:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-071 — geometric feature extraction:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-072 — geometric feature extraction:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-073 — geometric feature extraction:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-074 — geometric feature extraction:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-075 — geometric feature extraction:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-076 — geometric feature extraction:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-077 — geometric feature extraction:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-078 — geometric feature extraction:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-079 — geometric feature extraction:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-080 — geometric feature extraction:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-081 — landmark data association:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-082 — landmark data association:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-083 — landmark data association:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-084 — landmark data association:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-085 — landmark data association:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-086 — landmark data association:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-087 — landmark data association:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-088 — landmark data association:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-089 — landmark data association:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-090 — landmark data association:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-091 — odometry and relative motion:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-092 — odometry and relative motion:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-093 — odometry and relative motion:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-094 — odometry and relative motion:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-095 — odometry and relative motion:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-096 — odometry and relative motion:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-097 — odometry and relative motion:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-098 — odometry and relative motion:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-099 — odometry and relative motion:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-100 — odometry and relative motion:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-101 — map-based localization:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-102 — map-based localization:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-103 — map-based localization:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-104 — map-based localization:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-105 — map-based localization:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-106 — map-based localization:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-107 — map-based localization:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-108 — map-based localization:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-109 — map-based localization:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-110 — map-based localization:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-111 — simultaneous localization and mapping:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-112 — simultaneous localization and mapping:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-113 — simultaneous localization and mapping:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-114 — simultaneous localization and mapping:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-115 — simultaneous localization and mapping:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-116 — simultaneous localization and mapping:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-117 — simultaneous localization and mapping:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-118 — simultaneous localization and mapping:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-119 — simultaneous localization and mapping:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-120 — simultaneous localization and mapping:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-121 — loop closure and global consistency:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-122 — loop closure and global consistency:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-123 — loop closure and global consistency:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-124 — loop closure and global consistency:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-125 — loop closure and global consistency:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-126 — loop closure and global consistency:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-127 — loop closure and global consistency:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-128 — loop closure and global consistency:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-129 — loop closure and global consistency:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-130 — loop closure and global consistency:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-131 — occupancy and unknown-space semantics:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-132 — occupancy and unknown-space semantics:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-133 — occupancy and unknown-space semantics:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-134 — occupancy and unknown-space semantics:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-135 — occupancy and unknown-space semantics:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-136 — occupancy and unknown-space semantics:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-137 — occupancy and unknown-space semantics:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-138 — occupancy and unknown-space semantics:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-139 — occupancy and unknown-space semantics:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-140 — occupancy and unknown-space semantics:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-141 — 3D surface and volumetric mapping:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-142 — 3D surface and volumetric mapping:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-143 — 3D surface and volumetric mapping:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-144 — 3D surface and volumetric mapping:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-145 — 3D surface and volumetric mapping:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-146 — 3D surface and volumetric mapping:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-147 — 3D surface and volumetric mapping:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-148 — 3D surface and volumetric mapping:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-149 — 3D surface and volumetric mapping:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-150 — 3D surface and volumetric mapping:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-151 — semantic and instance mapping:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-152 — semantic and instance mapping:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-153 — semantic and instance mapping:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-154 — semantic and instance mapping:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-155 — semantic and instance mapping:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-156 — semantic and instance mapping:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-157 — semantic and instance mapping:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-158 — semantic and instance mapping:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-159 — semantic and instance mapping:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-160 — semantic and instance mapping:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-161 — metric and topological map relation:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-162 — metric and topological map relation:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-163 — metric and topological map relation:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-164 — metric and topological map relation:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-165 — metric and topological map relation:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-166 — metric and topological map relation:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-167 — metric and topological map relation:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-168 — metric and topological map relation:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-169 — metric and topological map relation:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-170 — metric and topological map relation:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-171 — dynamic object tracking:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-172 — dynamic object tracking:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-173 — dynamic object tracking:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-174 — dynamic object tracking:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-175 — dynamic object tracking:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-176 — dynamic object tracking:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-177 — dynamic object tracking:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-178 — dynamic object tracking:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-179 — dynamic object tracking:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-180 — dynamic object tracking:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-181 — motion prediction:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-182 — motion prediction:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-183 — motion prediction:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-184 — motion prediction:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-185 — motion prediction:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-186 — motion prediction:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-187 — motion prediction:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-188 — motion prediction:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-189 — motion prediction:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-190 — motion prediction:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-191 — change detection and map revision:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-192 — change detection and map revision:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-193 — change detection and map revision:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-194 — change detection and map revision:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-195 — change detection and map revision:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-196 — change detection and map revision:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-197 — change detection and map revision:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-198 — change detection and map revision:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-199 — change detection and map revision:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-200 — change detection and map revision:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-201 — map freshness and aging:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-202 — map freshness and aging:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-203 — map freshness and aging:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-204 — map freshness and aging:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-205 — map freshness and aging:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-206 — map freshness and aging:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-207 — map freshness and aging:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-208 — map freshness and aging:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-209 — map freshness and aging:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-210 — map freshness and aging:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-211 — multi-resolution representation:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-212 — multi-resolution representation:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-213 — multi-resolution representation:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-214 — multi-resolution representation:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-215 — multi-resolution representation:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-216 — multi-resolution representation:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-217 — multi-resolution representation:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-218 — multi-resolution representation:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-219 — multi-resolution representation:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-220 — multi-resolution representation:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-221 — exploration and information gain:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-222 — exploration and information gain:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-223 — exploration and information gain:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-224 — exploration and information gain:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-225 — exploration and information gain:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-226 — exploration and information gain:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-227 — exploration and information gain:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-228 — exploration and information gain:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-229 — exploration and information gain:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-230 — exploration and information gain:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-231 — spatial episodic memory:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-232 — spatial episodic memory:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-233 — spatial episodic memory:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-234 — spatial episodic memory:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-235 — spatial episodic memory:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-236 — spatial episodic memory:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-237 — spatial episodic memory:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-238 — spatial episodic memory:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-239 — spatial episodic memory:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-240 — spatial episodic memory:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-241 — qualitative spatial relations:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-242 — qualitative spatial relations:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-243 — qualitative spatial relations:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-244 — qualitative spatial relations:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-245 — qualitative spatial relations:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-246 — qualitative spatial relations:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-247 — qualitative spatial relations:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-248 — qualitative spatial relations:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-249 — qualitative spatial relations:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-250 — qualitative spatial relations:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-251 — route graph and global navigation:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-252 — route graph and global navigation:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-253 — route graph and global navigation:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-254 — route graph and global navigation:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-255 — route graph and global navigation:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-256 — route graph and global navigation:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-257 — route graph and global navigation:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-258 — route graph and global navigation:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-259 — route graph and global navigation:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-260 — route graph and global navigation:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-261 — local path and obstacle avoidance:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-262 — local path and obstacle avoidance:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-263 — local path and obstacle avoidance:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-264 — local path and obstacle avoidance:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-265 — local path and obstacle avoidance:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-266 — local path and obstacle avoidance:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-267 — local path and obstacle avoidance:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-268 — local path and obstacle avoidance:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-269 — local path and obstacle avoidance:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-270 — local path and obstacle avoidance:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-271 — spatiotemporal trajectory planning:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-272 — spatiotemporal trajectory planning:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-273 — spatiotemporal trajectory planning:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-274 — spatiotemporal trajectory planning:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-275 — spatiotemporal trajectory planning:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-276 — spatiotemporal trajectory planning:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-277 — spatiotemporal trajectory planning:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-278 — spatiotemporal trajectory planning:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-279 — spatiotemporal trajectory planning:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-280 — spatiotemporal trajectory planning:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-281 — multi-agent shared-space coordination:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-282 — multi-agent shared-space coordination:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-283 — multi-agent shared-space coordination:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-284 — multi-agent shared-space coordination:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-285 — multi-agent shared-space coordination:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-286 — multi-agent shared-space coordination:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-287 — multi-agent shared-space coordination:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-288 — multi-agent shared-space coordination:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-289 — multi-agent shared-space coordination:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-290 — multi-agent shared-space coordination:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.
- **INV-594-291 — distributed submap merge:** Every spatial claim identifies its coordinate reference system, frame, units, epoch where applicable, transform chain and map revision.
- **INV-594-292 — distributed submap merge:** Every observation preserves source identity, acquisition time, arrival time, sensor calibration revision and missing-data information.
- **INV-594-293 — distributed submap merge:** Unknown, unobserved, occluded, invalid, stale and free are distinct epistemic states and must never be silently conflated.
- **INV-594-294 — distributed submap merge:** Relative odometry, map-relative localization, SLAM estimate, globally optimized reconstruction and independent ground truth remain distinct evidence classes.
- **INV-594-295 — distributed submap merge:** Every estimated pose or geometric feature retains uncertainty, method, assumptions, validity domain and supporting observations.
- **INV-594-296 — distributed submap merge:** Data association and loop closure remain hypotheses until evidence meets declared acceptance criteria; rejected candidates remain auditable.
- **INV-594-297 — distributed submap merge:** Every map layer declares representation, spatial resolution, update policy, coordinate frame, validity interval and intended purpose.
- **INV-594-298 — distributed submap merge:** Map revisions preserve prior states, raw observations, transformations, optimization history and the reason for change.
- **INV-594-299 — distributed submap merge:** Predicted occupancy and future trajectories are not represented as current observations or certainty.
- **INV-594-300 — distributed submap merge:** Planning must abstain when required map, transform, localization, dynamic-object or safety evidence is stale, inconsistent or insufficient.

## Read-only audit projections

### VIEW-594-01 — spatial_context_and_reference_registry

Task, environment, spatial purpose, coordinate reference systems, units, axis conventions, epochs and accuracy requirements.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-02 — spatial_entity_identity_and_relations

Stable place/object/region/portal/landmark identities, typed relations, observation references and validity intervals.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-03 — frame_transform_graph_audit

Frame tree, transform authority, temporal validity, interpolation policy, cycle consistency and disconnected frames.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-04 — sensor_observation_and_clock_quality

Sensor IDs, raw observation references, acquisition/arrival timestamps, clock domain, synchronization error and dropped samples.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-05 — calibration_and_extrinsic_lineage

Intrinsic/extrinsic parameters, calibration data, observability, independent validation, uncertainty and drift triggers.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-06 — feature_landmark_and_association_candidates

Feature observations, descriptors, candidate matches, scores, geometric residuals, ambiguity and rejected associations.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-07 — odometry_and_motion_estimate_history

Incremental motion, sensor sources, drift, bias, slip, degeneracy and relative-pose uncertainty.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-08 — map_localization_hypotheses

Map revision, pose hypotheses, covariance/uncertainty, convergence, ambiguity, residuals and localization-loss events.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-09 — slam_trajectory_and_graph_revision

Trajectory estimates, submaps, constraints, loop closures, optimization revisions, gauge handling and retained prior solutions.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-10 — loop_closure_validation_and_rejections

Place revisit proposals, appearance/geometric evidence, false-match checks, accepted/rejected status and downstream map changes.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-11 — occupancy_unknown_and_visibility_layers

Occupied/free/unknown/unobserved/occluded states, probability, observation time, sensor model and update/decay policy.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-12 — surface_mesh_voxel_and_volume_quality

Point clouds, meshes, surfels, voxels, SDF volumes, resolution, topology, alignment and reconstruction error.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-13 — semantic_object_instance_evidence

Semantic labels, instance hypotheses, classifier revision, confidence, observations, identity uncertainty and lifecycle.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-14 — metric_topological_connectivity

Regions, portals, adjacency, connectivity, metric clearance, traversability evidence and graph revision.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-15 — dynamic_track_and_identity_history

Object/agent tracks, identity hypotheses, position/velocity/extent, occlusion, timestamp, uncertainty and track lifecycle.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-16 — motion_prediction_horizon_and_calibration

Prediction distributions, horizon, model assumptions, calibration evidence, alternatives and realized prediction error.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-17 — map_change_detection_and_revision

Before/after map, change candidates, temporary/permanent classification, sensor noise, reviewer and revision lineage.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-18 — map_freshness_decay_and_expiry

Per-layer age, confidence decay, refresh triggers, expiry, task-dependent freshness threshold and invalidation events.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-19 — multi_resolution_projection_and_loss

Global/local map relationships, downsampling, aggregation rules, projection errors and information-loss declarations.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-20 — exploration_frontier_and_unknown_space

Frontiers, visibility, occlusion, information gain, reachability, risk, sensing failure and unobserved regions.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-21 — spatial_episode_and_historical_reconstruction

Observer pose, field of view, time, context, historical transforms, scene revision and replay provenance.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-22 — spatial_relation_query_and_measurement

Containment, adjacency, distance, visibility, intersection, clearance, reachability, units, tolerance and boundary ambiguity.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-23 — route_graph_and_global_path_candidates

Route nodes/edges, costs, robot capabilities, blocked alternatives, map revision and route feasibility evidence.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-24 — local_path_dynamic_obstacle_and_stop_margin

Local path, footprint, stopping distance, obstacle freshness, uncertainty margin and controller compatibility.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-25 — spatiotemporal_trajectory_constraints

Time-indexed path, velocity, acceleration, jerk, curvature, clearance, dynamic obstacles and deadline limits.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-26 — shared_space_and_multi_agent_conflicts

Human/agent occupancy, intent hypotheses, reservations, communication delay, right-of-way and conflict resolution.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-27 — distributed_submap_registration_and_merge

Submap frame, overlap, alignment residual, duplicate entities, provenance, uncertainty propagation and unresolved conflict.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-28 — map_quality_coverage_and_application_fitness

Coverage, resolution, pose error, mapping accuracy, freshness, semantics, uncertainty and purpose-specific acceptance.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-29 — spatial_safety_privacy_and_access

Restricted zones, geofence authority, uncertainty margins, privacy class, access policy, retention and redaction audit.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-30 — navigation_test_and_physical_evidence

Independent reference, test route, pose accuracy/repeatability, path deviation, obstacle/narrow-passage/mapping measures and outcome.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

### VIEW-594-31 — spatial_fault_recovery_and_action_authorization

Localization loss, transform faults, map mismatch, sensor dropout, recovery state, bounded request, AL-575 decision and AL-586 record.

**Required behavior:** read-only projection; preserve source IDs, map and calibration revisions, coordinate reference, frames, units, acquisition and validity times, evidence class, uncertainty, unknown markers, privacy/access policy and full audit lineage. No view may modify the authoritative map, sensor calibration, navigation controller or action authorization state.

## Common spatial evidence envelope

Each record contains immutable ID; Cognitive Identity and task ID; spatial entity ID where applicable; map/scene revision; coordinate reference system; frame and transform revision; units and axis convention; acquisition, arrival and processing times; source sensor/process; calibration revision; raw observation reference; method/software revision; uncertainty representation; validity domain; epistemic status; privacy classification; reviewer; and status.

Derived geometry must be reproducible from identified source observations and a versioned transformation. The record distinguishes physical observation from estimated pose, reconstructed geometry, semantic classification, predicted motion and route-planning result.

## Map revision and conflict preservation

Map updates are append-only revisions with before/after references, change reason, source observations, registration transform, uncertainty propagation and reviewer disposition. Competing map hypotheses and rejected merges remain retrievable. A merge operation may not overwrite a conflicting map merely because one candidate has a higher numerical score.
