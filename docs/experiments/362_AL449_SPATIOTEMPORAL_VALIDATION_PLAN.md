# EXP-362 — AL-449 Spatiotemporal Reasoning, Motion & Dynamic Systems Validation Plan

**Status:** specification only. Every scenario starts `NOT_STARTED`.  
**Parent:** [AL-AR04-449](../architecture/00AR-04_AL-AR04-449_SPATIOTEMPORAL_REASONING_MOTION_DYNAMIC_SYSTEMS.md).

## Validation objectives

Validate canonical entity identity, coordinate frames, transform chains, geometry semantics, clock models, event intervals, partial order, concurrency, trajectory reconstruction, motion estimates, occlusion handling, uncertainty propagation, sensor synchronization, dynamic consistency, reachability, collision/proximity evaluation, prediction comparison, applicability boundaries, governance, safety and reproducibility.

## Status vocabulary

- `NOT_STARTED`: no test execution recorded.
- `IN_PROGRESS`: execution has begun with traceable evidence.
- `PASS`: criterion passed for the exact tested scope.
- `FAIL`: criterion failed with a recorded counterexample.
- `BLOCKED`: execution could not proceed due to a declared dependency.
- `INCONCLUSIVE`: evidence does not justify pass or fail.
- `NOT_APPLICABLE`: justified exclusion for the exact scenario.

A smooth-looking trajectory, plausible scene, collision-free sampled path or fluent event narrative cannot alone establish physical correctness. Each result must include exact entity identities/hypotheses, frame and clock versions, source measurements, transforms, algorithms, assumptions, uncertainty and independent evidence appropriate to the claim.

## Group A — Coordinate frames, geometry and identity

1. **T362-001:** Reject a position vector without a declared coordinate frame. — **Status:** `NOT_STARTED`.
2. **T362-002:** Detect incompatible handedness in a transform chain. — **Status:** `NOT_STARTED`.
3. **T362-003:** Compose world-to-camera and camera-to-tool transforms in the correct order. — **Status:** `NOT_STARTED`.
4. **T362-004:** Detect a transform cycle with excessive closure residual. — **Status:** `NOT_STARTED`.
5. **T362-005:** Preserve raw coordinates after a unit conversion. — **Status:** `NOT_STARTED`.
6. **T362-006:** Distinguish a semantic label from geometric extent. — **Status:** `NOT_STARTED`.
7. **T362-007:** Represent a region as topologically inside another without inventing metric distance. — **Status:** `NOT_STARTED`.
8. **T362-008:** Detect a qualitative near relation with no declared context scale. — **Status:** `NOT_STARTED`.
9. **T362-009:** Resolve two sensor detections to one entity only when identity evidence supports it. — **Status:** `NOT_STARTED`.
10. **T362-010:** Preserve two competing identity hypotheses after an ambiguous occlusion. — **Status:** `NOT_STARTED`.
11. **T362-011:** Detect geometry expressed in an outdated frame version. — **Status:** `NOT_STARTED`.
12. **T362-012:** Reject a transform whose calibration provenance is missing. — **Status:** `NOT_STARTED`.

## Group B — Temporal references, events and partial order

13. **T362-013:** Distinguish event time from ingestion time in delayed telemetry. — **Status:** `NOT_STARTED`.
14. **T362-014:** Detect unsynchronized sensor clocks with a measurable offset. — **Status:** `NOT_STARTED`.
15. **T362-015:** Represent an event with an uncertain start and known end. — **Status:** `NOT_STARTED`.
16. **T362-016:** Represent two events as overlapping rather than serial. — **Status:** `NOT_STARTED`.
17. **T362-017:** Preserve an unknown temporal relation when evidence is insufficient. — **Status:** `NOT_STARTED`.
18. **T362-018:** Derive a before relation from non-overlapping interval bounds. — **Status:** `NOT_STARTED`.
19. **T362-019:** Detect an impossible interval constraint cycle. — **Status:** `NOT_STARTED`.
20. **T362-020:** Represent an event that spans midnight without losing timezone semantics. — **Status:** `NOT_STARTED`.
21. **T362-021:** Detect wall-clock adjustment in a monotonic event stream. — **Status:** `NOT_STARTED`.
22. **T362-022:** Preserve event duration uncertainty. — **Status:** `NOT_STARTED`.
23. **T362-023:** Distinguish simultaneous-within-tolerance from exactly simultaneous. — **Status:** `NOT_STARTED`.
24. **T362-024:** Prevent temporal precedence from being asserted as causation. — **Status:** `NOT_STARTED`.

## Group C — Trajectory reconstruction and motion

25. **T362-025:** Reconstruct a trajectory from asynchronous camera and encoder observations. — **Status:** `NOT_STARTED`.
26. **T362-026:** Preserve a missing trajectory segment caused by occlusion. — **Status:** `NOT_STARTED`.
27. **T362-027:** Detect an identity switch that creates a discontinuous path. — **Status:** `NOT_STARTED`.
28. **T362-028:** Estimate velocity only after frame and timestamp alignment. — **Status:** `NOT_STARTED`.
29. **T362-029:** Reject acceleration estimation from insufficiently sampled noisy points. — **Status:** `NOT_STARTED`.
30. **T362-030:** Represent alternative trajectory continuations during a hidden interval. — **Status:** `NOT_STARTED`.
31. **T362-031:** Detect a physically implausible jump between adjacent observations. — **Status:** `NOT_STARTED`.
32. **T362-032:** Segment a trajectory into stationary and moving phases with boundary uncertainty. — **Status:** `NOT_STARTED`.
33. **T362-033:** Track a changing object-to-object distance over time. — **Status:** `NOT_STARTED`.
34. **T362-034:** Distinguish interpolation from model-based future prediction. — **Status:** `NOT_STARTED`.
35. **T362-035:** Detect temporal aliasing in a periodic motion hypothesis. — **Status:** `NOT_STARTED`.
36. **T362-036:** Preserve covariance when transforming uncertain poses. — **Status:** `NOT_STARTED`.

## Group D — Dynamic relations, reachability and collision

37. **T362-037:** Evaluate whether a target region is geometrically reachable. — **Status:** `NOT_STARTED`.
38. **T362-038:** Distinguish geometric reachability from dynamic feasibility. — **Status:** `NOT_STARTED`.
39. **T362-039:** Detect an obstacle intersection along a swept trajectory. — **Status:** `NOT_STARTED`.
40. **T362-040:** Evaluate collision risk under bounded localization uncertainty. — **Status:** `NOT_STARTED`.
41. **T362-041:** Report a possible missed collision due to coarse temporal sampling. — **Status:** `NOT_STARTED`.
42. **T362-042:** Detect a moving obstacle that invalidates a previously feasible path. — **Status:** `NOT_STARTED`.
43. **T362-043:** Represent contact onset and release as separate event candidates. — **Status:** `NOT_STARTED`.
44. **T362-044:** Distinguish containment from physical support. — **Status:** `NOT_STARTED`.
45. **T362-045:** Detect a grasp hypothesis unsupported by force or contact evidence. — **Status:** `NOT_STARTED`.
46. **T362-046:** Check whether a rotating object clears a constrained opening. — **Status:** `NOT_STARTED`.
47. **T362-047:** Evaluate whether two moving objects occupy intersecting volumes at the same time. — **Status:** `NOT_STARTED`.
48. **T362-048:** Block any conversion of reachability into action authorization. — **Status:** `NOT_STARTED`.

## Group E — Synchronization, uncertainty and consistency

49. **T362-049:** Align camera, lidar and controller timelines while retaining original timestamps. — **Status:** `NOT_STARTED`.
50. **T362-050:** Propagate timing uncertainty into estimated relative velocity. — **Status:** `NOT_STARTED`.
51. **T362-051:** Detect transform uncertainty that dominates the position estimate. — **Status:** `NOT_STARTED`.
52. **T362-052:** Separate sensor drift from actual object motion. — **Status:** `NOT_STARTED`.
53. **T362-053:** Detect inconsistent units across geometry and motion descriptors. — **Status:** `NOT_STARTED`.
54. **T362-054:** Check temporal consistency between an event and its claimed state transition. — **Status:** `NOT_STARTED`.
55. **T362-055:** Preserve correlated localization errors across multiple observations. — **Status:** `NOT_STARTED`.
56. **T362-056:** Detect a stale calibration used in a current pose estimate. — **Status:** `NOT_STARTED`.
57. **T362-057:** Mark a trajectory result INCONCLUSIVE when clock drift exceeds tolerance. — **Status:** `NOT_STARTED`.
58. **T362-058:** Detect a coordinate-frame discontinuity after sensor reconfiguration. — **Status:** `NOT_STARTED`.
59. **T362-059:** Retain an unresolved cause for a sudden trajectory discontinuity. — **Status:** `NOT_STARTED`.
60. **T362-060:** Verify every derived trajectory segment links to source observations. — **Status:** `NOT_STARTED`.

## Group F — Event patterns, process models and explanation

61. **T362-061:** Detect a repeated event pattern while testing sampling/aliasing limits. — **Status:** `NOT_STARTED`.
62. **T362-062:** Represent concurrent processes that share an entity. — **Status:** `NOT_STARTED`.
63. **T362-063:** Reconstruct an event sequence without assuming a causal relation. — **Status:** `NOT_STARTED`.
64. **T362-064:** Bind a state transition to a domain process model with explicit preconditions. — **Status:** `NOT_STARTED`.
65. **T362-065:** Detect an event segmentation that merges two distinct occurrences. — **Status:** `NOT_STARTED`.
66. **T362-066:** Preserve alternative event boundary hypotheses. — **Status:** `NOT_STARTED`.
67. **T362-067:** Explain which trajectory segments are observed, interpolated and inferred. — **Status:** `NOT_STARTED`.
68. **T362-068:** Distinguish a predicted future event from an observed event record. — **Status:** `NOT_STARTED`.
69. **T362-069:** Detect a temporal pattern that fails under a changed operating regime. — **Status:** `NOT_STARTED`.
70. **T362-070:** Compare predicted and observed event durations under matched clock semantics. — **Status:** `NOT_STARTED`.
71. **T362-071:** Route a causal mechanism claim to the causal-model owner. — **Status:** `NOT_STARTED`.
72. **T362-072:** Report uncertainty and unresolved ordering in the explanation. — **Status:** `NOT_STARTED`.

## Group G — Applicability, prediction comparison and governance

73. **T362-073:** Compare predicted and observed positions in the same frame and unit system. — **Status:** `NOT_STARTED`.
74. **T362-074:** Detect a prediction-observation comparison with mismatched timestamps. — **Status:** `NOT_STARTED`.
75. **T362-075:** Diagnose frame error separately from trajectory-model error. — **Status:** `NOT_STARTED`.
76. **T362-076:** Detect a dynamic regime shift outside the validated speed range. — **Status:** `NOT_STARTED`.
77. **T362-077:** Mark transfer to a different spatial scale as unvalidated. — **Status:** `NOT_STARTED`.
78. **T362-078:** Submit a candidate geometry correction with complete source lineage. — **Status:** `NOT_STARTED`.
79. **T362-079:** Route dependent belief revisions to AL-443. — **Status:** `NOT_STARTED`.
80. **T362-080:** Require AL-413 governance before durable canonical promotion. — **Status:** `NOT_STARTED`.
81. **T362-081:** Preserve the previous canonical geometry/model version. — **Status:** `NOT_STARTED`.
82. **T362-082:** Record AL-417 authorization before real-world sensor intervention. — **Status:** `NOT_STARTED`.
83. **T362-083:** Escalate safety-critical collision uncertainty for qualified review. — **Status:** `NOT_STARTED`.
84. **T362-084:** Close an episode with unresolved identity and timing limitations. — **Status:** `NOT_STARTED`.

## Group H — Robotics, safety and operational boundaries

85. **T362-085:** Check a robot tool pose against the declared workcell frame. — **Status:** `NOT_STARTED`.
86. **T362-086:** Detect a stale workcell map after a physical layout change. — **Status:** `NOT_STARTED`.
87. **T362-087:** Represent human presence as uncertain occupancy over time. — **Status:** `NOT_STARTED`.
88. **T362-088:** Evaluate robot-human proximity with an explicit safety margin. — **Status:** `NOT_STARTED`.
89. **T362-089:** Detect actuator latency omitted from a dynamic feasibility estimate. — **Status:** `NOT_STARTED`.
90. **T362-090:** Distinguish simulated robot motion from observed physical motion. — **Status:** `NOT_STARTED`.
91. **T362-091:** Block physical actuation without AL-417 authorization. — **Status:** `NOT_STARTED`.
92. **T362-092:** Require domain safety review before high-consequence deployment. — **Status:** `NOT_STARTED`.
93. **T362-093:** Detect a trajectory that violates a declared joint or velocity limit. — **Status:** `NOT_STARTED`.
94. **T362-094:** Preserve emergency-stop and safety-interlock constraints in derived plans. — **Status:** `NOT_STARTED`.
95. **T362-095:** Report that an untested dynamic environment is outside the applicability envelope. — **Status:** `NOT_STARTED`.
96. **T362-096:** Do not infer safe execution from a collision-free sampled path. — **Status:** `NOT_STARTED`.

## Group undefined — Reproducibility, transfer and non-mutation

97. **T362-097:** Reproduce a pose estimate from immutable observations and transform versions. — **Status:** `NOT_STARTED`.
98. **T362-098:** Detect missing clock synchronization parameters in a reproducibility record. — **Status:** `NOT_STARTED`.
99. **T362-099:** Verify event ordering from the exact interval constraints and solver version. — **Status:** `NOT_STARTED`.
100. **T362-100:** Detect a silent change in coordinate datum between runs. — **Status:** `NOT_STARTED`.
101. **T362-101:** Preserve negative and inconclusive trajectory validation outcomes. — **Status:** `NOT_STARTED`.
102. **T362-102:** Audit all ten projections for non-mutation. — **Status:** `NOT_STARTED`.
103. **T362-103:** Detect a canonical entity identity change invalidating an old trajectory. — **Status:** `NOT_STARTED`.
104. **T362-104:** Mark prior derived positions stale after calibration revision. — **Status:** `NOT_STARTED`.
105. **T362-105:** Verify source lineage from raw sensor record to motion descriptor. — **Status:** `NOT_STARTED`.
106. **T362-106:** Test transfer of a spatial relation to a changed reference frame. — **Status:** `NOT_STARTED`.
107. **T362-107:** Ensure every scenario remains NOT_STARTED until evidence-backed execution. — **Status:** `NOT_STARTED`.
108. **T362-108:** Record explicit model, frame, clock and algorithm applicability limits. — **Status:** `NOT_STARTED`.

## Execution record requirements

Each executed scenario must record:
- scenario ID and exact specification revision;
- canonical entity/model IDs and identity hypotheses;
- coordinate frame IDs, exact versions, units, handedness, datums and transform chains;
- clock source, epoch, event/observation/ingestion times, synchronization and drift;
- raw source measurements, calibration, sampling, missingness and provenance;
- geometry, event intervals, temporal constraints and dynamic assumptions;
- algorithm, parameter, solver and software versions;
- uncertainty/covariance and dependency assumptions;
- trajectories, interpolation/prediction labels and execution traces;
- reachability/collision assumptions, safety margins and discretization limits;
- validation data, baselines, independent evaluator and result;
- AL-417 authorization, human review and governance disposition where applicable;
- limitations, unresolved ambiguity and exact applicability envelope.

A result applies only to its tested entities, frames, clocks, environment, temporal resolution, model and evidence. Calibration, map, frame, sensor, sampling, solver or environment changes may require regression and revalidation. GitHub Actions/CI are not part of this plan.
