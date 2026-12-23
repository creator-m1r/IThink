# AL-AR04-449 — Spatiotemporal Reasoning, Motion Representation & Dynamic Systems

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Parent:** AL-AR04-448 Predictive Simulation, Model Validation & Counterfactual Reasoning.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-449 specifies how the single IThink Cognitive Identity represents and reasons about entities and processes situated in space and time, including geometry, coordinate frames, temporal intervals, events, trajectories, motion, changing relations, concurrency, partial observation, uncertainty, reachability and dynamic constraints.

The capability must support questions such as:
- Where is an entity, relative to which reference frame, and with what uncertainty?
- Where was it before, where might it be now, and which observations support identity continuity?
- What changed between two observations, and what remains unknown?
- Which events happened before, after, during or concurrently with other events?
- How do spatial relations evolve over time?
- Is a proposed state geometrically possible, temporally consistent or dynamically reachable under declared assumptions?
- Could two moving objects occupy intersecting regions at the same time?
- Which trajectory segments are observed, interpolated, inferred or predicted?
- What evidence would distinguish a real movement from sensor drift, clock skew or identity switch?

**Core principle:** spatial and temporal information are mutually constraining dimensions of one coherent world representation. Neither should be a disconnected database. AL-423 remains the canonical owner of the World Model; AL-449 provides specialized spatiotemporal reasoning over canonical references and temporary task-scoped views.

## 2. Scope

AL-449 owns:
- spatiotemporal episode contracts and reasoning purpose;
- coordinate-frame and clock-reference resolution;
- typed geometry, spatial relations and temporal interval representations;
- event participants, extents, ordering and concurrency;
- trajectory reconstruction and motion descriptors;
- changing spatial relations and motion phase segmentation;
- discontinuity, occlusion, incomplete observation and identity-continuity hypotheses;
- heterogeneous sensor timeline synchronization;
- uncertainty propagation through frame/time transformations;
- task-scoped scene views over canonical entities and geometry;
- geometric, temporal and declared dynamic consistency checks;
- reachability and collision/proximity evaluation under declared assumptions;
- contact, containment, support and manipulation-transition event candidates;
- temporal pattern and periodicity hypotheses;
- prediction/observation alignment and error diagnosis;
- applicability-envelope assessment and spatiotemporal explanation;
- candidate update packages and owner routing.

## 3. Explicit non-scope

AL-449 does not own:
- canonical World Model, world-state, entity identity or durable scene storage (AL-113/AL-423/AL-116);
- perception, sensor interpretation or raw observation acquisition (AL-114/AL-115);
- generic prediction/simulation lifecycle and model validation (AL-448);
- causal discovery and causal mechanism ownership (AL-095/AL-100/AL-247–AL-250);
- scientific experiment design and evidence synthesis (AL-429);
- inference rules and proof derivation (AL-442);
- belief revision and dependency reconciliation (AL-443);
- durable knowledge promotion and provenance governance (AL-413);
- episodic memory (AL-418);
- attention, working memory, executive control and global orchestration (AL-439/AL-440/AL-441/AL-420);
- strategic value and final choice (AL-427);
- action planning/skill composition beyond providing constraints (AL-121 and domain planning owners);
- real-world action authorization, robot actuation or deployment certification (AL-417).

## 4. Owner boundaries and interfaces

| Owner | Canonical responsibility | AL-449 interface |
|---|---|---|
| AL-073 | single Cognitive Identity / unified runtime | one spatial-temporal capability within the same mind |
| AL-103 / AL-436 | language grounding and meaning | resolve spatial and temporal expressions and their referents |
| AL-113 / AL-423 | canonical cognitive/world state and World Model | supply canonical entities, geometry, events and model references |
| AL-114 / AL-115 | perception and multimodal binding | supply observations, sensor timestamps, calibration and uncertainty |
| AL-116 / AL-120 | stable entity identity, types and constraints | resolve entity identity, geometry types, units and admissible values |
| AL-118 / AL-119 | retrieval and chunking | retrieve maps, event records, observations and domain knowledge |
| AL-179 / AL-180 | categorization and structural analogy | provide category/analogy candidates, not geometric proof |
| AL-413 | durable knowledge governance | approve durable spatiotemporal knowledge changes and versions |
| AL-417 | real-world observation/action lifecycle and authorization | authorize sensing, interventions, robot movement and external actions |
| AL-418 | episodic memory | retain durable event and trajectory history |
| AL-420 | unified workflow orchestration | coordinate episode lifecycle |
| AL-421 | evidence quality and calibration | assess evidence quality and uncertainty calibration |
| AL-427 | value evaluation and choice | prioritize questions and choose among candidate actions |
| AL-429 | scientific discovery and evidence synthesis | design/adjudicate experiments and causal evidence |
| AL-434 | homeostasis and compute/resource limits | enforce compute and real-time resource budgets |
| AL-435 | epistemic self-state and metacognition | expose uncertainty and limitations |
| AL-439 / AL-440 / AL-441 | attention, working memory, executive control | allocate, maintain and sequence active spatiotemporal reasoning |
| AL-442 / AL-443 | inference and belief revision | derive conclusions and revise dependent beliefs |
| AL-448 | predictive simulation and model validation | provide predicted trajectories, simulation traces and model applicability |
| AL-121 | skill composition | consume validated spatial/temporal constraints when composing procedures |

## 5. Fundamental distinctions

1. **Spatial reference frame:** a declared coordinate system with origin, axes, handedness, units, datum and transform lineage.
2. **Pose:** position and orientation of an entity relative to a specified frame.
3. **Geometry:** shape, extent, surface, volume or boundary; not identical to semantic identity or function.
4. **Topological relation:** qualitative relation such as inside, overlaps, touches or disjoint.
5. **Metric relation:** measurable distance, angle, displacement or dimensional value.
6. **Temporal instant:** a point or bounded estimate on a declared clock/time scale.
7. **Temporal interval:** a duration-bearing extent with start/end bounds and uncertainty.
8. **Event:** an occurrence with participants, temporal extent, location and evidence.
9. **Trajectory:** time-indexed states/poses associated with an entity hypothesis and sampling history.
10. **Motion descriptor:** derived velocity, acceleration, rotation or phase, with method and uncertainty.
11. **Observation time:** when a phenomenon was measured or observed.
12. **Event time:** when the described event occurred or is estimated to have occurred.
13. **Ingestion time:** when a data record entered the system.
14. **Processing time:** when a computation processed the record.
15. **Interpolation:** estimated values between observations under a declared model.
16. **Prediction:** model-derived future values; never an observation.
17. **Reachability:** existence of a feasible state/trajectory under declared constraints; not permission to act.
18. **Collision risk:** possible geometric/temporal conflict under uncertainty and safety margins; not merely distance at one instant.

## 6. Spatial reference and geometry contract

Every spatial quantity must identify:
- canonical entity or process reference;
- coordinate frame ID and exact version;
- frame origin, axes, handedness and units;
- transform chain and calibration provenance;
- position/orientation/geometry type;
- timestamp or validity interval;
- uncertainty representation and dependencies;
- source observation or derivation;
- applicable geometric and physical constraints.

Transform composition must preserve order and direction. A transform cycle must be checked for closure residuals; a failed closure is evidence of inconsistency, not a reason to silently adjust raw sensor data. Metric and qualitative spatial relations remain distinct. A relation such as “near” requires a context-specific scale or threshold and cannot be universalized.

## 7. Temporal reference and event contract

Every temporal value identifies:
- clock/time scale and epoch;
- resolution and precision;
- timezone semantics where calendar time is used;
- monotonic/wall-clock status;
- synchronization and drift bounds;
- whether the value is event, observation, ingestion or processing time;
- uncertainty and interval bounds.

Events may be instantaneous, durative, overlapping, nested, simultaneous within tolerance, partially ordered or unresolved. The system must not force a total sequence when evidence supports only a partial order. Interval reasoning may use Allen-style qualitative relations; exact relation algebra and consistency algorithm must be selected according to the tractability and completeness required by the task.

## 8. Dynamic representation

A dynamic description binds:
- entity identity hypothesis;
- sequence of time-indexed observations;
- spatial frame and transform versions;
- state/pose estimates;
- temporal gaps and occlusions;
- motion/transition model reference;
- interpolation or prediction method;
- uncertainty and covariance/dependence;
- external interactions and process events;
- applicability envelope.

A trajectory is not simply a polyline. It is a temporally indexed, uncertainty-bearing hypothesis with provenance. Missing samples, asynchronous sensors, identity switches and abrupt changes must remain explicit.

## 9. Concurrency, causality and partial order

Multiple events may occur simultaneously or overlap. Temporal precedence alone does not establish causality. AL-449 may reconstruct a temporal sequence and detect candidate dependencies, but causal claims require causal model owners and AL-429. The system must preserve unresolved ordering and alternative event segmentations when evidence is incomplete.

## 10. Reachability, collision and operational boundaries

Reachability is evaluated relative to explicit geometry, kinematic/dynamic constraints, obstacles, timing, actuator limits and uncertainty. Geometric reachability is not equivalent to dynamic feasibility. Dynamic feasibility is not equivalent to safe execution. Safe execution is not equivalent to authorization.

Collision/proximity checks should use swept regions or time-indexed geometry where possible, account for uncertainty and safety margins, and report discretization limitations. AL-417 and qualified domain authorities retain external action authorization.

## 11. Algorithms

### AL449.01 — Declare a spatiotemporal reasoning episode

Create a bounded episode specifying the question, target entities/processes, spatial extent, temporal horizon, intended use, required precision, uncertainty tolerance, resource budget and safety class. Distinguish observation interpretation, localization, event reconstruction, motion analysis, temporal ordering, reachability and planning support.

### AL449.02 — Resolve canonical entities and identity continuity

Resolve all referenced objects, agents, places and processes through AL-116 and canonical AL-423 references. Preserve identity hypotheses when occlusion, fragmentation, re-identification or sensor ambiguity prevents certainty. Never create a competing entity registry.

### AL449.03 — Resolve spatial reference frames

Identify the coordinate reference frame, origin, axes, handedness, units, datum, frame version and transform chain for every spatial quantity. Reject implicit mixing of world, map, body, sensor, camera, tool and object-local frames.

### AL449.04 — Resolve temporal reference and clock semantics

Declare clock source, epoch, timezone where relevant, monotonic versus wall-clock semantics, resolution, synchronization status and drift bounds. Preserve event-time separately from ingestion/processing time.

### AL449.05 — Normalize measurements without erasing source values

Convert measurements to declared units and frames through versioned transformations while retaining raw values, uncertainty, calibration, source and transformation lineage. Do not silently overwrite source measurements.

### AL449.06 — Represent spatial extents and geometry

Bind points, vectors, poses, orientations, regions, surfaces, volumes, boundaries and geometric primitives to typed entities and frames. Distinguish geometric extent from semantic category and functional role.

### AL449.07 — Represent qualitative spatial relations

Represent relations such as inside, contains, overlaps, touches, disjoint, above, below, left/right, near/far and connected with explicit frame, scale and interpretation. Do not infer metric distances from qualitative labels.

### AL449.08 — Represent topological and metric constraints

Maintain topological relations independently from metric distances, angles, dimensions and tolerances. Record which constraints are exact, approximate, uncertain or domain-specific.

### AL449.09 — Represent temporal instants and intervals

Represent time points and duration-bearing intervals with precision, bounds, uncertainty and clock provenance. Support incomplete endpoints and interval relations without forcing a total order.

### AL449.10 — Represent event identity and temporal extent

Bind events to participants, locations, processes, start/end bounds, duration, causal references and evidence. Distinguish event occurrence from its textual description or detection timestamp.

### AL449.11 — Represent simultaneous and overlapping processes

Allow events and processes to overlap, nest, coincide or remain partially ordered. Do not impose a single serial timeline when concurrency is supported or unknown.

### AL449.12 — Reconstruct event order under partial information

Derive only temporal ordering relations entailed by timestamps, interval constraints and evidence. Preserve disjunctions and unresolved ordering rather than selecting arbitrary order.

### AL449.13 — Construct object trajectories from observations

Associate time-indexed observations with canonical entity hypotheses and derive bounded trajectories. Preserve sampling gaps, occlusions, interpolation method, coordinate frames and confidence.

### AL449.14 — Estimate pose, velocity and acceleration

Compute motion descriptors only when sampling cadence, coordinate transforms and noise assumptions support them. Record derivative method, temporal window, units and uncertainty; avoid differentiating discontinuous or sparse data as if smooth.

### AL449.15 — Represent motion primitives and phase changes

Segment trajectories into candidate stationary, translational, rotational, periodic, oscillatory or compound phases. Preserve competing segmentations and transition uncertainty.

### AL449.16 — Track changing object-object relations

Evaluate how distance, orientation, containment, contact, alignment, visibility and relative motion evolve over time. Distinguish relation persistence from repeated independent detections.

### AL449.17 — Detect spatial and temporal discontinuities

Identify abrupt position/orientation jumps, impossible velocity changes, clock discontinuities, identity switches and event boundary inconsistencies. Retain multiple diagnoses and raw evidence.

### AL449.18 — Handle occlusion and incomplete trajectories

Represent hidden intervals, last-seen bounds, visibility conditions and alternative continuation hypotheses. Do not equate absence of observation with disappearance, destruction or stationary state.

### AL449.19 — Propagate localization and timing uncertainty

Propagate uncertainty through coordinate transforms, temporal alignment, interpolation and motion estimation where mathematically justified. Preserve covariance/correlation and dependencies instead of assuming independent errors.

### AL449.20 — Synchronize heterogeneous sensor timelines

Align camera, lidar, encoder, IMU, robot controller, network and external event streams using declared clock models and synchronization uncertainty. Retain original timestamps and synchronization residuals.

### AL449.21 — Construct a task-scoped spatiotemporal scene view

Compose a temporary view of canonical entities, geometry, event intervals, trajectories and relations for one reasoning episode. Preserve canonical ownership and source lineage; do not create a durable duplicate scene graph.

### AL449.22 — Check geometric and temporal consistency

Check frame compatibility, unit dimensions, transform cycles, impossible geometry, interval constraints, event ordering, identity continuity and declared physical constraints before further reasoning.

### AL449.23 — Infer reachability under declared motion constraints

Determine whether a target region or state is reachable under explicit kinematic, dynamic, obstacle, timing and actuator assumptions. Distinguish geometric reachability from dynamically feasible or authorized execution.

### AL449.24 — Evaluate collision and proximity over time

Check swept volumes or time-indexed geometry for intersection under uncertainty, relative motion and declared safety margins. Report sampling/discretization limitations and possible missed collisions.

### AL449.25 — Reason about contact, containment and support transitions

Represent candidate contact onset, separation, grasp, release, support, insertion and removal as events with evidence and temporal bounds. Do not infer force, intent or successful manipulation from geometry alone.

### AL449.26 — Represent object permanence and re-identification hypotheses

Maintain competing identity-continuity hypotheses through occlusion, sensor handoff, object splitting/merging and appearance changes. Require evidence before canonical identity reconciliation.

### AL449.27 — Infer temporal patterns and periodicity

Detect candidate repetition, cycles, delays, durations and phase relations with sampling and aliasing checks. Distinguish observed periodicity from causal mechanism or guaranteed future repetition.

### AL449.28 — Represent process state transitions

Bind events to preconditions, state changes, duration and postconditions using domain model references. Preserve concurrent external events and unmodeled influences.

### AL449.29 — Reconstruct causal sequence without assuming causation

Build an evidence-backed temporal sequence while distinguishing before/after/co-occurrence from causal dependence. Route causal claims to causal model owners and AL-429.

### AL449.30 — Compare predicted and observed spatiotemporal evolution

Align model predictions with observed positions, poses, events and intervals under matched frames, clocks, sampling and conditions. Report non-comparable data and synchronization error.

### AL449.31 — Diagnose trajectory and event prediction errors

Classify residuals into frame error, clock drift, localization noise, identity switch, model mismatch, unmodeled interaction, occlusion, sampling aliasing or distribution shift. Retain unresolved alternatives.

### AL449.32 — Assess dynamic model applicability

Evaluate whether spatial/temporal assumptions remain valid across scale, environment, frame, speed, sampling rate, object class and operating regime. Mark extrapolation beyond validated conditions.

### AL449.33 — Generate spatiotemporal explanations

Explain where, when and how a state/event changed through traceable entities, relations, trajectories, intervals, assumptions and evidence. Separate directly observed facts from interpolated, inferred and predicted segments.

### AL449.34 — Submit canonical updates through owner governance

Prepare versioned candidate updates to AL-423, AL-423 model components, AL-418 episodic records or domain owners as appropriate. Route belief revisions to AL-443 and durable promotion to AL-413; never silently rewrite canonical history.

### AL449.35 — Enforce action and safety boundaries

Provide spatial-temporal constraints to planning and control owners. Physical actions, interventions, robot motion and data acquisition require AL-417 authorization and domain safety review; reachability is not permission.

### AL449.36 — Audit reproducibility and close the episode

Verify frame/clock versions, source measurements, transformations, algorithm versions, parameters and uncertainty lineage. Close with unresolved ambiguity, validation status and owner disposition; stale inputs or unsafe conditions suspend the episode.

## 12. Output contract

Every AL-449 episode returns:
- reasoning question, target entities/processes and intended use;
- canonical entity/model references and exact versions;
- coordinate-frame definitions and transform lineage;
- temporal clocks, epochs, synchronization and drift estimates;
- geometry, topological/metric relations and constraints;
- event records, temporal intervals and partial-order relations;
- trajectory hypotheses, sampling gaps, occlusions and identity uncertainty;
- motion descriptors, methods and uncertainty;
- sensor alignment and source provenance;
- consistency, reachability and collision results with assumptions;
- prediction/observation alignment and discrepancy diagnosis;
- applicability envelope and transfer limitations;
- explanation separating observed, interpolated, inferred and predicted content;
- candidate canonical updates and owner/governance disposition;
- action authorization dependencies, safety limitations and closure status.

## 12. Completion criteria

An episode is complete only relative to the exact entities, coordinate frames, clocks, target process, temporal horizon, method and evidence. It must report unresolved identity, frame, timing, geometry, ordering, interpolation and uncertainty issues. A single smooth-looking trajectory does not establish true motion. A total event ordering must not be invented from partial evidence. A reachable target does not authorize movement. Every derived spatial-temporal claim must be reproducible from its source measurements and transform/time lineage.

## 13. Research basis and limitations

Research 37 is a selected design dossier, not a systematic review or meta-analysis. It combines qualitative temporal reasoning, spatial relation calculi, event-centric knowledge representation, neuro-symbolic spatiotemporal reasoning and dynamic scene representations. These traditions motivate typed frames, intervals, event relations, partial orders, explicit constraints and uncertainty-aware trajectories. They do not establish a single universal cognitive or physical representation.

## 14. Explicit non-claims

AL-449 does not claim that all time is globally linear, that all space can be represented in one Euclidean frame, that every event has a known exact timestamp, that temporal precedence proves causality, that interpolation reveals the true hidden trajectory, that geometric reachability guarantees dynamic feasibility, or that a successful collision simulation certifies real-world safety. It specifies an architecture to be implemented and independently validated.
