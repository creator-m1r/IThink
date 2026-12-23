# AL-AR04-433 — Embodied Cognition, Sensorimotor Grounding & Self-Model

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-432 · **Research dossier:** 132 · **Validation plan:** EXP-346 (96 authored scenarios)  
**Maturity:** L1 specification only. No robot controller, body-state estimator, self-model runtime or physical actuation capability is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and scope

AL-433 specifies how IThink represents an embodied system as a configured physical or virtual agent with body topology, coordinate frames, sensors, actuators, tools, capabilities, limitations, internal state estimates and interaction history.

The goal is not to assert consciousness, subjective experience or human-like selfhood. “Self-model” means an explicit, versioned, evidence-bearing engineering model of the system instance and its own body/configuration, interfaces, estimated state, action history and capabilities.

The central sensorimotor loop is:

1. establish current body/configuration model;
2. obtain observations and internal feedback through AL-432;
3. estimate body and environment-relative state;
4. formulate a desired state and candidate action;
5. predict consequences through forward models;
6. derive candidate control parameters through inverse models;
7. validate feasibility, safety and authorization through the designated owners;
8. dispatch only through a separately authorized control boundary;
9. observe actual response;
10. compare prediction and observation;
11. attribute causes cautiously, preserve residuals and alternatives;
12. update experience and propose governed model changes.

A loop stage never silently authorizes the next stage.

## 2. Ownership and boundaries

- **AL-431:** physical models, kinematics/dynamics simulation and digital twins.
- **AL-432:** sensors, multimodal perception, observation provenance and perceptual hypotheses.
- **AL-433:** embodied identity, body schema, sensorimotor grounding, self-capability model, action/observation correspondence and embodied experience.
- **AL-416:** planning and CAN/MAY/SHOULD authorization checks.
- **AL-417:** observed outcome and action-lifecycle verification.
- **AL-386:** operational risk authority and acceptance boundaries.
- **AL-421:** evidence quality and claim assessment.
- **AL-422:** skill/capability learning lifecycle.
- **AL-413:** durable knowledge and policy governance.
- **AL-420:** cognitive orchestration.

Capability does not imply permission. An inverse-kinematics solution is not an actuator command. A command is not evidence of movement. Acknowledgement is not completion. A completed movement is not necessarily a successful task. A cognitive prediction is not a safety-rated controller. Independent hardware interlocks and protective systems remain outside cognitive override.

## 3. Embodied identity and body model

A body model is a versioned configuration graph. It includes system identity, hardware/software revision, links, joints, actuators, sensors, tools, end effectors, supports, payloads, mounting relations, coordinate frames and their calibration/validity records.

Every component has stable scoped identity, type, configuration, parent/attachment relation, lifecycle and evidence. Replacing a motor, changing a gearbox, mounting a camera, attaching a tool or changing payload can invalidate dependent calibration, dynamics parameters, reachability estimates and skill-transfer evidence.

The model must represent unknown and unverified components rather than filling gaps with nominal assumptions.

## 4. Coordinate frames and body schema

The frame graph includes world, base, body, link, joint, sensor, tool, end-effector and task frames. Each transform records source and destination frame, units, handedness, timestamp/validity, calibration version, method, residuals and uncertainty.

Body schema is a task-scoped representation of body extent, reachable workspace, collision envelope, manipulable regions, contact surfaces and attached tools. It is not a universal static boundary: posture, payload, tool, damage, environment and uncertainty change the envelope.

## 5. Embodied state estimation

Estimated state may include joint positions/velocities, body pose, acceleration, orientation, contact, load, temperature, actuator health and environment-relative pose. Each estimate links to source observations, timestamps, model version, filtering/estimation method, uncertainty and staleness.

Internal sensor feedback (e.g. encoder, current, temperature, force/torque) remains distinct from external perception (camera, depth, LiDAR, tactile/environmental observations). A command parameter is never substituted for a measured state. Sensor dropout yields unknown or predicted-with-expiry state, not certainty.

## 6. Forward and inverse sensorimotor models

A **forward model** predicts sensory and body-state consequences of a candidate control input under a declared body/environment model. It must state its parameter version, initial state, external conditions, uncertainty and horizon.

An **inverse model** searches for candidate control parameters or action primitives that could achieve a desired state. Multiple solutions, singularities, local minima, constraints and infeasible targets remain visible.

Forward prediction and inverse solution are cognitive artifacts. Neither may dispatch physical commands or grant permission.

## 7. Action primitives, agency and causal attribution

Action primitives are parameterized, versioned skills with preconditions, expected effects, duration, termination, failure modes, applicable configurations, evidence and risk boundaries.

Each action episode distinguishes goal, plan, candidate command, approval, dispatch, acknowledgement, start, observed trajectory, completion, verification and outcome. Observations after a command are associated with that episode using temporal alignment and uncertainty.

The system must consider alternative causes: own action, passive dynamics, external disturbance, environment change, another agent, sensor artifact or unresolved cause. Temporal succession alone does not establish agency. Shared-object movement does not automatically belong to the system's own action history.

## 8. Contact, tools and affordances

Contact, grasp, support, slip, collision and release are different states. Evidence may include force/torque, tactile, joint effort, visual motion and geometric constraints. Visual proximity alone is not proof of secure grasp.

Tool identity, attachment, payload, geometry, coordinate frame, compliance, condition and operating limits are explicitly modeled. Affordances are context-dependent relations between agent, object, task and environment—not permanent universal labels on an object.

## 9. Capability, calibration and adaptation

Capabilities are declared with configuration, environment, evidence, uncertainty, validity period and limitations. The status vocabulary distinguishes declared, demonstrated, verified-in-scope, degraded, unavailable, unknown, stale and suspended.

Parameter identification and calibration may be proposed only within a declared safe envelope, with explicit purpose, supervision, workspace, energy/force/speed limits, stop conditions and authorization. A parameter update creates a new version and preserves prior evidence. Online learning cannot silently change safety limits, interlocks or permissions.

## 10. Faults and lifecycle

Embodied lifecycle states include unpowered, initializing, calibrating, ready, active, paused, degraded, faulted, emergency-stopped and maintenance. State transitions require evidence and designated authority.

Fault handling detects sensor/actuator failure, communication loss, unexpected load, overheating, model invalidity, collision, protective-stop events and state-estimation divergence. Degradation narrows capabilities and can require safe stop or human review. Cognitive inference cannot clear an emergency stop or defeat a protective device.

## 11. Simulation, transfer and embodiment differences

Simulation and physical execution remain separate. The system records sim-to-real gap, model assumptions, parameter mismatch, sensor latency, unmodeled compliance, friction, wear and environmental differences.

A skill cannot be copied to another body by name alone. Transfer requires morphology, scale, kinematic, dynamic, sensor, actuator, tool and task correspondence, then scoped validation. Success on one payload, robot, posture or environment does not establish universal capability.

## 12. Human interaction and risk

Human presence, proximity, shared workspace, protective measures, collaboration mode and task-specific hazards are represented as safety-relevant observations. Risk includes kinetic, thermal, electrical, pneumatic/hydraulic, force, speed, pressure, pinch/crush, tool and uncertainty factors.

ISO 10218-2:2025 addresses safety requirements for industrial robot applications and robot cells, including integration, commissioning, operation, maintenance and decommissioning. ISO/TS 15066:2016 supplements collaborative industrial robot requirements. These standards are references for domain-specific safety engineering, not a claim that IThink or a connected robot is compliant or certified.

## 13. Algorithms AL433.01–AL433.36

### AL433.01 — Embodiment task contract
Declare embodied entity, task, environment, body configuration, relevant capabilities, safety envelope, observation needs and success criteria.

### AL433.02 — Embodied-system identity registry
Represent the system instance, hardware/software configuration, serial identities, modules, versioned body description and responsible authority.

### AL433.03 — Body topology and part ontology
Represent links, joints, limbs, tools, end effectors, supports, sensors, actuators and attachment relations with explicit identity and lifecycle.

### AL433.04 — Body geometry and coordinate hierarchy
Define body, link, joint, tool, sensor and world frames; units, handedness, transform lineage and uncertainty.

### AL433.05 — Actuator and sensor capability model
Declare actuator type, range, rate, effort, resolution, interfaces, sensing channels, latency, limits, calibration and fault states.

### AL433.06 — Embodied state estimation
Estimate body configuration, velocity, acceleration, contact and environment-relative state from AL-432 observations and hardware feedback.

### AL433.07 — Proprioceptive and exteroceptive integration
Combine internal joint/force/temperature/current feedback with external vision, depth, audio and tactile observations while preserving source classes.

### AL433.08 — Body schema and reachable-space representation
Maintain task-scoped estimates of body extent, reachable workspace, collision envelope, manipulable regions and uncertainty.

### AL433.09 — Kinematic self-model
Represent joint types, constraints, degrees of freedom, forward/inverse kinematics, singularities and configuration validity.

### AL433.10 — Dynamic and actuation self-model
Represent mass, inertia, friction, torque/force limits, actuator dynamics, transmission effects, compliance and thermal constraints.

### AL433.11 — Forward sensorimotor model
Predict sensory and state consequences of a candidate command under a declared body/environment model and uncertainty.

### AL433.12 — Inverse sensorimotor model
Estimate candidate control parameters or action primitives that could achieve a target state, subject to constraints and authorization boundary.

### AL433.13 — Action primitive and skill representation
Represent parameterized movement primitives with preconditions, expected effects, termination, failure modes, scope and evidence.

### AL433.14 — Action-to-observation correspondence
Associate a command or authorized action episode with subsequent sensor observations, preserving timing, delays and alternative causes.

### AL433.15 — Agency and causal attribution
Estimate whether a state change is attributable to own action, external disturbance, another agent, passive dynamics or unresolved causes.

### AL433.16 — Effector and tool-use grounding
Model tool identity, attachment, geometry, payload, compliance, coordinate transform, capability and task-specific interaction limits.

### AL433.17 — Contact and interaction-state estimation
Infer free motion, contact, grasp, slip, collision, support and release states from force, tactile, visual and kinematic evidence.

### AL433.18 — Body-environment affordance modeling
Represent candidate actions enabled or constrained by object geometry, material, contact, friction, support and environmental context.

### AL433.19 — Reachability and feasibility assessment
Check geometric reachability, joint limits, collisions, dynamic capacity, uncertainty, environment constraints and model validity.

### AL433.20 — Sensorimotor prediction-error analysis
Compare predicted and observed state/sensory outcomes; classify residuals, timing errors, model mismatch and sensor faults.

### AL433.21 — Adaptive body-model identification
Estimate uncertain parameters through approved, bounded observations or experiments; preserve parameter provenance and confidence.

### AL433.22 — Safe calibration and exploratory interaction
Propose low-risk calibration procedures with explicit workspace, energy, force, speed, stop conditions, supervision and permissions.

### AL433.23 — Self-capability and limitation assessment
Maintain evidence-backed capability, degraded capability, unavailable capability and unknown capability declarations with scope and expiry.

### AL433.24 — Embodied state machine and lifecycle
Represent powered, unpowered, initializing, calibrated, ready, active, paused, degraded, faulted, emergency-stopped and maintenance states.

### AL433.25 — Fault detection and graceful degradation
Detect sensor/actuator faults, loss of communication, unexpected load, thermal/energy limits and model invalidity; restrict capabilities and escalate.

### AL433.26 — Intentional action and motor-command boundary
Separate desired outcome, candidate motor command, safety validation, authorization, dispatch, acknowledgement, execution and verified outcome.

### AL433.27 — Human and multi-agent embodiment distinction
Track own body, other agents, shared tools and uncertain ownership; do not assimilate another agent's action into self-action.

### AL433.28 — Embodied memory and experience episodes
Store task, body configuration, action authorization, predicted effects, observations, disturbances, outcome and review lineage.

### AL433.29 — Transfer across bodies and configurations
Map skills between embodiments only through explicit morphology, scale, dynamics, sensor and task correspondence with transfer validation.

### AL433.30 — Simulation and hardware correspondence
Compare simulated and physical embodiment, record model fidelity, domain gap, parameter differences and sim-to-real validation evidence.

### AL433.31 — Human-robot interaction and workspace constraints
Represent human presence, proximity, shared workspace, protective measures, interaction mode and task-specific safety requirements.

### AL433.32 — Embodied risk and energy budgeting
Estimate kinetic/thermal/electrical/pressure/force exposure and uncertainty; enforce independent safety controls and fail-safe constraints.

### AL433.33 — Self-model consistency and version management
Version body descriptions, calibrations, identified parameters and capability claims; detect stale or contradictory self-model components.

### AL433.34 — Embodied explanation and introspective report
Explain current estimated state, available sensors/effectors, capability evidence, model assumptions, uncertainty, faults and action history.

### AL433.35 — Governed embodiment learning and integration
Route model corrections and skill candidates through AL-421 quality, AL-422 learning, AL-413 governance and AL-386 operational authority.

### AL433.36 — Embodied state transition and reset reconciliation
Reconcile software lifecycle, hardware lifecycle, safety-controller state and independently observed physical state; reject contradictory transitions, preserve reset provenance and require designated authority for recovery.

## 14. Invariants INV433-01–INV433-61

1. **INV433-01:** Embodied identity refers to a configured system instance, not an assumed persistent person-like self.
2. **INV433-02:** Body topology is versioned and has explicit part identity.
3. **INV433-03:** Every coordinate frame declares units, handedness and transform lineage.
4. **INV433-04:** Estimated body state is distinguished from directly measured state.
5. **INV433-05:** Sensor feedback and actuator command are distinct data classes.
6. **INV433-06:** Declared capability is scoped to configuration, environment and validity interval.
7. **INV433-07:** Unknown capability is represented explicitly.
8. **INV433-08:** Nominal actuator limits are not treated as guaranteed safe operating limits.
9. **INV433-09:** Body geometry includes uncertainty and attached-tool configuration.
10. **INV433-10:** Reachability is conditional on joint, collision, load and environment constraints.
11. **INV433-11:** Kinematic feasibility does not imply dynamic feasibility.
12. **INV433-12:** Dynamic feasibility does not imply safety or authorization.
13. **INV433-13:** Forward model output is a prediction, not an observation.
14. **INV433-14:** Inverse model output is a candidate control solution, not a command authorization.
15. **INV433-15:** Action primitives declare preconditions, expected effects and termination criteria.
16. **INV433-16:** Command issuance is distinct from dispatch, acknowledgement, start and completion.
17. **INV433-17:** Action completion is not accepted without appropriate feedback.
18. **INV433-18:** Action-to-observation association preserves latency and timing uncertainty.
19. **INV433-19:** Own action is not presumed to be the cause of every subsequent change.
20. **INV433-20:** External disturbance and other-agent action remain alternative causal explanations.
21. **INV433-21:** Agency attribution carries evidence, uncertainty and counterevidence.
22. **INV433-22:** Contact state is not inferred from visual proximity alone where force/contact evidence is required.
23. **INV433-23:** Grasp is distinct from contact, support, constraint and secure holding.
24. **INV433-24:** Tool attachment and tool coordinate transforms are versioned.
25. **INV433-25:** Tool identity does not establish tool condition or payload correctness.
26. **INV433-26:** Affordance is context-dependent and not a universal object property.
27. **INV433-27:** Exploration is bounded by an explicit safety envelope and authorization.
28. **INV433-28:** Calibration actions do not bypass operational safety controls.
29. **INV433-29:** Online parameter updates preserve prior parameter versions and evidence.
30. **INV433-30:** Adaptation does not silently rewrite actuator limits or safety policy.
31. **INV433-31:** Prediction error is not automatically a body-model defect.
32. **INV433-32:** Sensor fault, environment change and model mismatch are competing diagnoses.
33. **INV433-33:** Self-capability claims require evidence and defined scope.
34. **INV433-34:** Past successful execution does not guarantee current capability.
35. **INV433-35:** Degraded and faulted states restrict available capabilities.
36. **INV433-36:** Emergency-stop state cannot be cleared by ordinary cognitive inference.
37. **INV433-37:** Human presence and shared workspace are treated as safety-relevant observations.
38. **INV433-38:** Other-agent identity and action are not merged into self-model.
39. **INV433-39:** Skills transferred across bodies require explicit correspondence and validation.
40. **INV433-40:** Simulation success is not physical validation.
41. **INV433-41:** Sim-to-real mismatch remains visible in model confidence.
42. **INV433-42:** Embodied experience retains original observation and action provenance.
43. **INV433-43:** Episode summaries do not replace raw event evidence.
44. **INV433-44:** Self-model versions are immutable once referenced by an action episode.
45. **INV433-45:** Contradictory self-model evidence remains inspectable.
46. **INV433-46:** Body configuration changes invalidate dependent calibrations as appropriate.
47. **INV433-47:** Risk assessment includes energy, force, speed, contact and uncertainty.
48. **INV433-48:** Independent hardware safety mechanisms remain outside cognitive override.
49. **INV433-49:** AL-432 owns perception; AL-433 owns embodiment and sensorimotor grounding.
50. **INV433-50:** AL-431 owns physical simulation; AL-433 does not equate simulation with actuation.
51. **INV433-51:** AL-416 owns action planning and CAN/MAY/SHOULD authorization checks.
52. **INV433-52:** AL-417 owns observed outcome verification; AL-433 supplies embodied state evidence.
53. **INV433-53:** AL-386 retains operational risk authority and acceptance boundaries.
54. **INV433-54:** AL-421 assesses evidence quality; AL-422 governs capability learning.
55. **INV433-55:** AL-413 governs durable knowledge and policy promotion.
56. **INV433-56:** Capability, permission, intention and execution remain separate.
57. **INV433-57:** Predicted body state and observed body state remain separate.
58. **INV433-58:** Commanded motion and physically measured motion remain separate.
59. **INV433-59:** Embodied cognition does not imply consciousness, sentience or subjective experience.
60. **INV433-60:** No self-model component may grant itself new authority or bypass interlocks.
61. **INV433-61:** High-consequence physical interaction requires designated human/domain approval.

## 15. Transient read-only projections

- **`EmbodimentIdentityProjection`** — System instance, configuration, body version, responsible authority and lifecycle.
- **`BodyTopologyProjection`** — Links, joints, tools, sensors, actuators, attachments and part identities.
- **`BodyStateProjection`** — Estimated pose, joint state, velocity, contact, source evidence and uncertainty.
- **`CoordinateFrameProjection`** — Frame graph, transforms, units, calibration lineage and validity.
- **`CapabilityEnvelopeProjection`** — Evidence-backed capabilities, limits, degraded states, unknowns and scope.
- **`SensorimotorModelProjection`** — Forward/inverse models, parameters, assumptions, residuals and versions.
- **`ActionEpisodeProjection`** — Goal, authorization, command lifecycle, observations, disturbances and verified outcome.
- **`InteractionAffordanceProjection`** — Objects, tools, contact states, candidate affordances and constraints.
- **`EmbodiedRiskProjection`** — Energy, force, speed, workspace, human presence, hazards and independent safeguards.
- **`SelfModelGovernanceProjection`** — Model changes, provenance, reviews, calibration validity and promotion status.

## 16. Verdict vocabulary

- `PASS`
- `TOOL_FRAME_UNKNOWN`
- `FRAME_UNTYPED`
- `CALIBRATION_INVALIDATED`
- `IDENTITY_COLLISION`
- `ESTIMATE_AS_MEASUREMENT`
- `CONFIGURATION_DRIFT`
- `LIFECYCLE_CONFLICT`
- `COMMAND_AS_FEEDBACK`
- `SENSORIMOTOR_CONFLICT`
- `AGENCY_ASSUMED`
- `STATE_UNOBSERVED_AS_KNOWN`
- `PROXY_AS_DIRECT_FORCE`
- `STATE_STALE`
- `COLLISION_FEASIBLE`
- `KINEMATICS_AS_DYNAMICS`
- `PAYLOAD_LIMIT_EXCEEDED`
- `PROXIMITY_AS_GRASP`
- `FRICTION_UNSCOPED`
- `SIMULATION_AS_REALITY`
- `CAPABILITY_AS_PERMISSION`
- `ACK_AS_COMPLETION`
- `INTERLOCK_BYPASS`
- `HUMAN_WORKSPACE_CONFLICT`
- `AGENCY_AMBIGUOUS`
- `FAULT_NOT_PROPAGATED`
- `APPROVAL_MISSING`
- `UNSAFE_DISPATCH`
- `UNSAFE_PARAMETER_MUTATION`
- `EXPLORATION_UNAUTHORIZED`
- `TRANSFER_UNVALIDATED`
- `SINGLE_CAUSE_ASSUMED`
- `UNGOVERNED_SELF_MODEL`
- `PROVENANCE_LOSS`
- `SIM_AS_REAL`
- `OVERGENERALIZED_SKILL`
- `AGENT_IDENTITY_MERGE`
- `RATING_AS_SAFETY`
- `HUMAN_NOT_MODELED`
- `RISK_SCOPE_STALE`
- `INTERLOCK_AUTHORITY_VIOLATION`
- `CAPABILITY_EVIDENCE_STALE`

## 17. Research dossier 132

See `docs/sources/132_EMBODIED_COGNITION_SENSORIMOTOR_GROUNDING_AND_SELF_MODEL.md`.

## 18. Acceptance criteria

1. Embodied identity and body topology are versioned and evidence-backed.
2. Coordinate frames and transforms preserve units, calibration and uncertainty.
3. Measured, estimated, commanded and predicted states remain distinct.
4. Forward and inverse models are scoped and cannot dispatch actions.
5. Action lifecycle states and agency attribution preserve causal alternatives.
6. Contact, grasp, support, slip and collision are represented separately.
7. Capabilities are evidence-backed, scoped and invalidated by relevant changes.
8. Calibration/exploration has bounded safety and authorization.
9. Fault/degraded states restrict capabilities and preserve independent interlocks.
10. Cross-body skill transfer requires explicit correspondence and validation.
11. Physical interaction remains under AL-416/AL-386 and independent safety authority.
12. Self-model and capability updates pass AL-421/AL-422/AL-413 governance.

## 19. Implementation status

Owner review NOT_STARTED. Body schema runtime NOT_IMPLEMENTED. State estimator NOT_IMPLEMENTED. Forward/inverse model runtime NOT_IMPLEMENTED. Action episode store NOT_IMPLEMENTED. Tool/contact/affordance reasoning NOT_IMPLEMENTED. Capability evidence registry NOT_IMPLEMENTED. Hardware interface integration NOT_IMPLEMENTED. Safety-rated control and interlock integration NOT_IMPLEMENTED. Simulation-to-real evaluation NOT_CREATED. SQL schema NOT_IMPLEMENTED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
