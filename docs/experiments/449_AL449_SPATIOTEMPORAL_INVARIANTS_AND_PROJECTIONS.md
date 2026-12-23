# AL-AR04-449 — Spatiotemporal Invariants and Read-only Projections

Companion to [AL-AR04-449](../architecture/00AR-04_AL-AR04-449_SPATIOTEMPORAL_REASONING_MOTION_DYNAMIC_SYSTEMS.md). Documentary constraints only; no runtime enforcement is claimed.

## 63 invariants

1. AL-449 is a capability of the single AL-073 Cognitive Identity.
2. AL-423 remains the sole canonical owner of the World Model and durable world state.
3. AL-449 creates no duplicate canonical entity registry, scene graph, map store or event database.
4. Every episode declares question, target, spatial extent, temporal horizon, purpose, precision and budget.
5. Every entity reference resolves through canonical AL-116 identity or remains an explicit identity hypothesis.
6. Every spatial quantity identifies a coordinate frame and exact frame version.
7. Coordinate frames declare origin, axes, handedness, units and datum.
8. Every transform records direction, order, version, calibration and provenance.
9. Frame composition preserves transform order and units.
10. Transform cycles are checked for closure residuals.
11. Raw source measurements are preserved after normalization and conversion.
12. Geometry, semantic category, identity and functional role remain distinct.
13. Topological spatial relations are not silently converted into metric measurements.
14. Metric relations declare units, frame, scale and uncertainty.
15. Qualitative relations such as near/far declare context-specific semantics.
16. Every temporal value declares clock/time scale and epoch.
17. Event time, observation time, ingestion time and processing time remain distinct.
18. Clock synchronization status and drift bounds are preserved.
19. Temporal instants and intervals retain precision, bounds and uncertainty.
20. Unknown interval endpoints remain unknown rather than being imputed as exact.
21. Events preserve participants, location, temporal extent and evidence.
22. Event descriptions are not confused with event occurrences.
23. Overlapping and concurrent events are representable.
24. Partial temporal order is preserved; no arbitrary total order is imposed.
25. Temporal precedence alone does not establish causation.
26. Trajectories retain entity identity hypotheses and sampling provenance.
27. Observed trajectory points are distinguished from interpolated and predicted points.
28. Occlusion and missing observations are not interpreted as disappearance or stationarity.
29. Identity switches remain explicit hypotheses until supported by evidence.
30. Velocity and acceleration require adequate sampling, frame consistency and noise assumptions.
31. Motion segmentation preserves alternative segmentations when boundaries are uncertain.
32. Relative spatial relations are evaluated in declared frames and at declared times.
33. Sensor timelines retain raw timestamps and synchronization residuals.
34. Uncertainty propagates through transforms and temporal alignment where justified.
35. Covariance and dependency structure are not discarded without justification.
36. Task-scoped scene views do not become durable canonical scene stores.
37. Geometric and temporal consistency checks precede dependent reasoning.
38. Reachability is evaluated only under explicit geometry and motion constraints.
39. Geometric reachability is distinct from dynamic feasibility.
40. Dynamic feasibility is distinct from safety and authorization.
41. Collision checks account for time, swept geometry, uncertainty and safety margins.
42. Sampling/discretization limitations are reported in collision evaluations.
43. Contact, grasp, release and support transitions remain event hypotheses until evidence supports them.
44. Periodicity hypotheses include sampling and aliasing checks.
45. Repeated temporal patterns do not prove a causal mechanism or guaranteed recurrence.
46. Prediction/observation comparisons require matched frames, clocks, units and sampling conditions.
47. Error diagnosis preserves competing explanations and unknown causes.
48. Dynamic model applicability is bounded by validated scale, speed, environment and sampling regime.
49. Extrapolation outside the applicability envelope is explicitly marked.
50. Explanations distinguish observed, interpolated, inferred and predicted segments.
51. AL-448 retains general prediction/simulation lifecycle ownership.
52. Causal model owners and AL-429 retain causal discovery and experiment design.
53. AL-114/115 retain perception and sensor interpretation.
54. AL-418 retains durable episodic history.
55. AL-443 retains belief revision and dependency reconciliation.
56. AL-413 governs durable knowledge promotion and provenance lifecycle.
57. AL-434 retains compute and real-time resource constraints.
58. AL-417 authorizes external sensing, intervention and physical action.
59. AL-449 may submit candidate canonical updates but cannot silently rewrite world state.
60. Simulation or reachability results do not authorize robot movement.
61. High-consequence spatial-temporal conclusions require qualified domain review.
62. All validation scenarios remain NOT_STARTED until actually executed.
63. CI and GitHub Actions are not required or implied by this specification.
64. Every derived result preserves source, transform, clock, algorithm and parameter lineage.
65. Unresolved ambiguity remains explicit rather than being hidden by a single best guess.

## 10 read-only projections

### IM449-P01 — Episode overview

Question, entities/processes, intended use, spatial extent, temporal horizon, precision, budget and status.

### IM449-P02 — Coordinate-frame registry view

Referenced canonical frame IDs/versions, transforms, calibration provenance, units and closure residuals; read-only.

### IM449-P03 — Geometry and spatial relations

Entity geometry, metric/topological relations, scale, validity interval and uncertainty.

### IM449-P04 — Temporal clocks and intervals

Clock sources, epochs, drift, synchronization, event/observation/ingestion times and interval bounds.

### IM449-P05 — Event and partial-order graph

Events, participants, temporal extents, overlap/concurrency and unresolved ordering constraints.

### IM449-P06 — Trajectory and motion hypotheses

Identity hypotheses, time-indexed poses, gaps, occlusions, motion descriptors, interpolation and uncertainty.

### IM449-P07 — Dynamic consistency and reachability

Frame/time checks, geometric constraints, reachability assumptions, collision/proximity results and discretization limits.

### IM449-P08 — Sensor alignment and provenance

Raw timestamps, synchronization transforms, calibration, measurement lineage and alignment residuals.

### IM449-P09 — Prediction comparison and applicability

Observed-versus-predicted evolution, error classes, validated regime, transfer limitations and drift.

### IM449-P10 — Governance, safety and closure

Candidate canonical updates, owner routing, AL-417 authorization dependencies, human review and episode status.

## Projection constraints

All projections are read-only, version-aware and provenance-preserving. They must not mutate canonical entity identities, geometry, coordinate frames, temporal records, trajectories, event history, beliefs, durable memory, resource budgets, action permissions or governance outcomes. Each value must retain its frame, clock, epistemic class and source lineage.
