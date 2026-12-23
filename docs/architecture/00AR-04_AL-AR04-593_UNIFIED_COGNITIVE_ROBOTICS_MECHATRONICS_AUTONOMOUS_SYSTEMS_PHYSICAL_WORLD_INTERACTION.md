# AL-AR04-593 — Unified Cognitive Robotics, Mechatronics, Autonomous Systems and Physical World Interaction

**Identifier:** AL-AR04-593 / AL-593. **Level:** L1 documentary specification. **Parent:** AL-AR04-592. **Knowledge handoff:** AL-588. **Authorization:** AL-575 is the sole authorization boundary for external and physical actions; AL-586 governs execution.

## 1. Purpose and scope

AL-593 defines how the unified cognitive system constructs, updates, reasons over and validates an embodied model of a robot and its physical environment. It covers rigid-body geometry, coordinate frames, kinematics, dynamics, actuators, sensors, state estimation, perception, contact, manipulation, locomotion, motion planning, control, distributed limb coordination, real-time constraints, functional safety, cybersecurity, verification, commissioning and lifecycle maintenance.

The capability is not a motor-command generator. It is an evidence-governed cognitive competency that must understand the difference between intended movement, computed movement, transmitted command, controller acceptance, actuator response and independently observed physical movement.

## 2. Unified mind and embodiment

IThink remains one cognitive identity, one working state, one shared long-term memory, one world model, one evidence graph and one decision history. A robot limb, joint controller, sensor process, middleware node or external model is not a separate mind. It is a component, subsystem, service or evidence source within one embodied system.

The architecture allows hierarchical and distributed computation:
- local joint/limb controllers handle bounded high-frequency feedback and hardware-near diagnostics;
- limb-level coordination combines local sensorimotor state and contact/task constraints;
- body-level coordination reconciles all limbs, base motion, payload, balance and shared workspace;
- the central cognitive system maintains goals, global world model, task context, uncertainty, constraints and authorization requests.

This is a computational hierarchy, not a claim that biological nervous systems map one-to-one onto software modules. Local autonomy never grants a limb permission to violate global constraints or independently authorize an external action.

## 3. Embodied system ontology

Every embodiment is a versioned graph of:
1. robot identity, platform, task, environment and operating mode;
2. links, joints, generalized coordinates, kinematic loops and mechanical constraints;
3. coordinate frames, transforms, units and calibration versions;
4. actuators, drives, transmissions, brakes, power sources and thermal limits;
5. sensors, measurement contracts, timestamps, calibration and health state;
6. end effectors, tools, payloads, objects and contact surfaces;
7. controller instances, firmware/software, middleware interfaces and network paths;
8. safety functions, protective devices, safe states and validation evidence;
9. physical observations, commands, controller reports, faults and maintenance events.

Identifiers are stable. Configuration changes create new immutable revisions. No pose, parameter or sensor reading is meaningful without its frame, units, timestamp, configuration and source.

## 4. Coordinate and mathematical conventions

All vectors and transforms declare dimensions, units, basis, handedness, frame and timestamp. Rotation representations declare convention and normalization rules. Transform composition order is explicit. Never mix degrees/radians, metres/millimetres, body/space twists, active/passive rotations or frame directions implicitly.

Rigid-body pose is represented by a declared element of SE(3), with rotation and translation; joint configuration belongs to the mechanism's configuration space. The robot description includes topology and constraints, not only a mesh. Mesh coincidence is not proof of kinematic correctness.

For a serial manipulator, forward kinematics maps a joint configuration to a pose. Differential kinematics uses a Jacobian to map joint velocity to end-effector twist. Inverse kinematics may have zero, one, multiple or continuous solutions; numerical convergence alone does not establish a valid solution. Singularities and near-singular conditioning must be explicit.

## 5. Kinematics, dynamics and actuator reality

The model records link mass, center of mass, inertia tensor, joint axes, limits, friction, compliance, backlash, transmission ratio and actuator envelopes with provenance. Nominal CAD properties, supplier declarations, identified parameters and measured parameters are distinct classes.

Dynamics reasoning includes inertia coupling, gravity, Coriolis/centrifugal effects, external wrench, friction, contact and actuator constraints as relevant. A simplified model must state omitted effects and validity domain. Torque/current/force commands are not equivalent to measured output torque/force at the mechanism.

## 6. Perception, state estimation and contact

Each measurement includes source identity, frame, units, acquisition time, arrival time, calibration revision, uncertainty/noise characterization, health flags and validity domain. Asynchronous streams must be aligned with explicit temporal policy. A stale but numerically plausible sample is not a current observation.

State estimation fuses measurements with model predictions while preserving covariance/uncertainty and innovation diagnostics. The system distinguishes raw observation, filtered estimate, inferred state and hypothesis. Unknown, occluded or unobserved space remains unknown; absence of a detection is not proof of absence.

Contact is a hypothesis supported by force/torque/tactile/proximity and motion evidence. A commanded grasp does not prove that an object is held. A lift command does not prove successful pickup; independent observation and task-specific verification are required.

## 7. Motion and task planning

Planning is staged: task constraints → geometric path → time parameterization → dynamic feasibility → collision and uncertainty checks → controller compatibility → readiness review → separate authorization. Each stage emits an artifact with input configuration, assumptions, constraints, model version, result, failure modes and evidence.

A collision-free path in a static nominal model is not proof of safety in a dynamic, uncertain physical workspace. Include robot geometry, tool, payload, cable/hose envelope where relevant, environment, humans, dynamic obstacles, stopping behavior and uncertainty margins. Infeasible or underdetermined plans remain INCONCLUSIVE or BLOCKED.

## 8. Local limb intelligence and central integration

Each local limb unit publishes a bounded state contract: local configuration, velocity, estimated contact, actuator/sensor health, timestamp, uncertainty, local constraints, resource/thermal state and capability status. It may perform local stabilization and protective response only within its independently validated hardware and safety design.

The central system performs global arbitration: shared task allocation, collision constraints, balance/load distribution, resource competition, synchronization, global objective selection and reconciliation of local/global model discrepancies. A local unit may reject an unsafe or infeasible request; the central planner must treat that rejection as evidence, not override it by retrying with hidden parameter changes.

Conflict resolution preserves both observations and the reconciliation decision. The system never averages incompatible states without a model explaining why they can be fused.

## 9. Control and real-time guarantees

Control loops identify plant, sampling interval, sensor/actuator delay, saturation, quantization, filtering, controller, gains/parameters, watchdog and safe fallback. Stability claims require explicit assumptions and evidence. A simulated stable response does not prove physical stability.

Real-time claims require a defined platform, workload, scheduling model, worst-case execution evidence, communication delay/jitter bounds, overload behavior and deadline monitoring. A nominal frequency or average latency is insufficient to claim hard real-time behavior.

## 10. Safety, cybersecurity and authorization

Robot safety is assessed at both robot and application/cell level. The applicable standards, legal regime, risk assessment, required performance level/integrity, protective devices, operating modes, validation and responsible persons must be determined for the actual use case. AL-593 is not a safety certification and ordinary cognitive software is not a safety-rated controller.

Cybersecurity is part of the cyber-physical risk model where unauthorized access, configuration change or command injection can create physical hazards. Command provenance, authentication, integrity, access control, secure configuration, update governance and event logging are required design concerns.

AL-593 may reason, simulate, plan and prepare a bounded request. It cannot initiate motor power, motion, grasp, locomotion, machine operation or other physical/external action. AL-575 is the sole authorization boundary; AL-586 governs controlled execution. A generated trajectory, middleware action goal, safety analysis or simulation is never permission to move.

## 11. Evidence and epistemic states

Use explicit statuses: PROPOSED, ASSUMED, CALCULATED, SIMULATED, ESTIMATED, OBSERVED, MEASURED, CALIBRATED, VERIFIED, VALIDATED, QUALIFIED, ACCEPTED, REJECTED, INCONCLUSIVE, BLOCKED, SUPERSEDED and UNKNOWN. Do not collapse estimates into observations or verification into validation.

Every claim retains source, configuration, timestamp, method, units, uncertainty, assumptions, applicability domain, reviewer and status. Failed trials, collisions in simulation, tracking errors, sensor dropouts, near misses, aborted motions, calibration failures and contradictory sensor reports remain append-only evidence.

## 12. Interfaces

- AL-590: mechanism concepts, geometry, design alternatives and engineering intent.
- AL-591: engineering verification, validation, metrology, model credibility and uncertainty.
- AL-592: manufacturing route, assembly, resource capability, maintenance and production genealogy.
- AL-589: active research and controlled experiments for model identification and hypothesis discrimination.
- AL-028: runtime dispatch, execution sessions, resource orchestration, event handling, retry, checkpoint and executor coordination. AL-593 supplies domain-specific robotics contracts; it does not implement a second dispatcher.
- AL-050: evidence provenance, lifecycle, candidate knowledge and governed promotion. AL-593 does not promote its own models or skills.
- AL-071: applicability, runtime guardrails, privilege and safety monitoring. Robotics-specific limits are supplied as typed constraints; global authorization policy is not duplicated.
- AL-101: global goal decomposition, plan construction, comparison and action selection. AL-593 returns feasible/infeasible robotics plans and evidence; it does not own global goals.
- AL-107: uncertainty, risk, abstention and unknown-state handling. Robotics-specific uncertainty sources are exposed to the common mechanism.
- AL-113: unified World Model and state synchronization. Embodiment and environment entities are registered in the shared model; AL-593 does not create a competing world model.
- AL-121: skill composition and preservation of preconditions, invariants, postconditions, cancellation, failure and recovery contracts.
- AL-AR04-073 and the Constitution: one Cognitive Identity, one Working State and one logical long-term memory. Local limb/controller state is bounded subsystem state, not independent cognition.
- AL-588: candidate knowledge, algorithms, models and skill methods; promotion remains separately governed.
- AL-575: sole authorization boundary for physical/external actions.
- AL-586: execution governance, operational monitoring and execution record.

## 13. Failure and abstention

Block physical planning or mark it inconclusive when configuration is stale; frame tree is inconsistent; calibration is expired or untrusted; state estimate uncertainty exceeds declared limits; sensors disagree beyond the fusion model; actuator capability is unknown; dynamics omit a relevant effect; trajectory violates joint/torque/thermal/velocity/acceleration/jerk constraints; collision checking is incomplete; environment is stale; safety functions are unvalidated; real-time deadline evidence is absent; or authorization is missing.

Never conceal faults by resetting state, overwriting raw data, silently changing gains, suppressing sensor outliers without a declared rule or retrying a rejected command with relaxed limits.

## 14. Procedures

### AL593.01 — Robot system identity and operational context

Define platform class, intended task, environment, payload, workspace, operating modes, lifecycle, human proximity, hazards and exclusions. Distinguish robot component, robot application, cell and whole installation.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.02 — Unified embodiment model

Bind mechanical structure, actuators, sensors, power, communications, software, calibration and safety-related subsystems to one versioned embodied-system identity.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.03 — Rigid-body geometry and coordinate frames

Define right-handed frames, parent-child transforms, units, conventions, frame authority and transform timestamps. Detect disconnected, duplicated or inconsistent frame trees.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.04 — Configuration-space representation

Represent generalized coordinates, joint types, limits, constraints, topology and valid configurations. Distinguish configuration space from Cartesian workspace.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.05 — Forward kinematics

Compute end-effector and link poses from joint state using a declared model; retain frame conventions, parameter provenance, numerical conditioning and uncertainty.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.06 — Inverse kinematics and solution sets

Solve for candidate joint configurations under limits, obstacles, singularities and task constraints. Preserve multiple solutions and reject unverified convergence.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.07 — Differential kinematics and Jacobians

Relate joint velocity to end-effector twist; identify rank, singularity, conditioning, manipulability and task-space limitations.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.08 — Rigid-body dynamics

Represent mass, center of mass, inertia, gravity, velocity coupling, friction and external wrench; distinguish identified parameters from nominal estimates.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.09 — Actuator and transmission models

Model motor, gearbox, belt, screw, hydraulic/pneumatic drive, backlash, compliance, torque-speed envelope, thermal limits and efficiency.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.10 — Mechanical compliance and structural limits

Represent stiffness, damping, flexure, vibration, resonance, deflection, fatigue and load paths; identify where rigid-body assumptions fail.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.11 — Sensor inventory and measurement contracts

Specify modality, range, resolution, rate, frame, units, latency, noise, bias, calibration, health diagnostics, timestamp and failure modes.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.12 — Sensor calibration and extrinsic estimation

Plan intrinsic/extrinsic calibration, reference artifacts, observability, sample coverage, uncertainty propagation, independent validation and recalibration triggers.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.13 — State estimation and sensor fusion

Estimate robot/environment state from asynchronous observations; preserve source timestamps, covariance, assumptions, outlier policy and estimator health.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.14 — Perception and environment representation

Construct task-relevant geometric/semantic representations from vision, depth, force, tactile, proximity and other sensors; label unknown and occluded regions.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.15 — Contact, force and tactile interpretation

Represent contact hypotheses, wrench measurements, friction, compliance, slip, grasp stability and uncertainty; do not infer contact from command alone.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.16 — Actuator command and feedback semantics

Separate requested setpoint, accepted command, controller output, measured actuator state and independently observed physical motion.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.17 — Trajectory generation

Generate time-parameterized paths with position, velocity, acceleration, jerk and torque constraints; preserve boundary conditions and feasibility evidence.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.18 — Motion planning and collision reasoning

Plan in configuration space against versioned geometry, uncertainty margins, dynamic obstacles and allowed workspace; distinguish geometric path from executable trajectory.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.19 — Task and behavior planning

Decompose goals into typed preconditions, effects, resources, constraints, monitoring conditions, abort paths and postconditions without granting execution authority.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.20 — Grasping and manipulation planning

Model object geometry, mass properties, contact candidates, grasp wrench, friction, uncertainty, approach, closure, lift and release verification.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.21 — Locomotion and mobile robotics

Represent wheel/leg/track kinematics, terrain, traction, odometry drift, stability, localization, traversability and recovery constraints.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.22 — Multi-limb and redundant mechanism coordination

Allocate task objectives across redundant joints or limbs while respecting constraints, load sharing, collision avoidance and local/global consistency.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.23 — Distributed local limb control

Specify local sensing, reflex/servo loops, state estimates, resource limits and safe fallback for each limb while retaining common identity and shared world state.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.24 — Central coordination and shared world model

Integrate local reports, arbitrate conflicts, allocate attention/resources, synchronize plans and preserve ownership of global goals and system-wide constraints.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.25 — Time synchronization and distributed state consistency

Track clock domains, timestamp uncertainty, sample age, sequence, ordering, network delay, stale state and consistency windows across controllers.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.26 — Real-time control architecture

Partition hard/firm/soft deadlines, worst-case execution assumptions, control frequency, scheduling, jitter, watchdog and overload response; do not claim real-time guarantees without measurement.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.27 — Control design and stability evidence

Specify plant model, controller class, sampling, saturation, anti-windup, robustness margins, disturbance rejection and stability evidence; separate simulation from physical validation.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.28 — Functional safety and protective architecture

Identify hazards and safety functions, safe states, protective devices, risk reduction and independent validation under applicable standards; do not treat ordinary software as safety-rated.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.29 — Fault detection, diagnosis and recovery

Detect sensor/actuator/model/network faults, isolate hypotheses, estimate degraded capability, enter defined safe behavior and require authorized recovery.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.30 — Human-robot interaction and shared workspace

Model people as dynamic agents with uncertainty; specify workspace separation, interaction modes, communication, ergonomics and validated protective measures.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.31 — Robot communication and middleware contracts

Specify typed messages, services/actions, QoS, lifecycle, discovery, authority, cybersecurity, version compatibility and failure behavior; middleware is not a safety controller.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.32 — Cybersecurity and command provenance

Authenticate command origin, protect configuration, log changes, constrain remote access, manage keys and assess cyber-physical safety consequences.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.33 — Simulation, digital twin and model credibility

Define model purpose, fidelity, parameters, boundary conditions, validation domain, uncertainty and discrepancy tracking; simulation cannot establish physical performance by itself.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.34 — System identification and parameter learning

Design safe, authorized identification studies; distinguish fitted parameters from independently validated parameters and preserve excitation limits and uncertainty.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.35 — Verification, validation and metrology

Verify equations, software, interfaces and requirements; validate intended task performance against independent physical evidence, calibration and uncertainty.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.36 — Commissioning, calibration and readiness

Define staged installation checks, reference tests, safety validation, configuration freeze, competence, acceptance criteria and accountable sign-off.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.37 — Physical execution request and authorization handoff

Produce bounded motion/task request with preconditions, workspace, limits, hazard controls and abort semantics; AL-575 alone authorizes physical action and AL-586 governs execution.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.38 — Embodied learning and experience consolidation

Convert sensorimotor episodes into candidate models, skill parameters and lessons with provenance, context, uncertainty, replay and human-governed promotion.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.39 — Lifecycle maintenance and degradation

Track wear, backlash, thermal drift, sensor aging, lubrication, fatigue, battery health, service actions, calibration drift and end-of-life constraints.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

### AL593.40 — Robotics evidence synthesis and AL-588 handoff

Package reusable models, procedures, failure cases and validated findings as candidates for AL-588; preserve provenance and do not self-promote or self-modify.

**Inputs:** versioned embodiment, task/context, requirements, measurements and evidence. **Method:** retain coordinate frames, units, configuration, timestamps, provenance, uncertainty, alternatives and limitations. **Outputs:** reviewable model/plan/decision, linked evidence, risk updates, unresolved issues and candidate knowledge. **Stop conditions:** stale or contradictory state, missing calibration, unsupported physical parameter, unvalidated safety function, infeasible constraint, missing execution evidence or absent AL-575 authorization blocks the affected conclusion/action.

## 15. Maturity and verification boundary

Maturity is stated per model/claim: conceptual; structurally specified; mathematically checked; simulation-supported; parameter-identified; independently verified; physically validated in a defined domain; qualified for a named application; authorized for a specific execution. No stage is automatically inferred from the previous one.

L1 documentary specification only. No robot description package, kinematics/dynamics solver, ROS 2 node, motor driver, safety controller, sensor driver, simulator, digital-twin runtime, SQL migration, live hardware integration, physical test or motion execution is created. All 120 scenarios are NOT_STARTED. No GitHub Actions workflow is added.
