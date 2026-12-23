# Research 132 — Embodied Cognition, Sensorimotor Grounding and Self-Model

**Prepared:** 2026-12-23  
**Purpose:** research and standards grounding for AL-AR04-433.  
**Status:** curated public references; no claim of standards conformance, clinical equivalence, sentience or implementation.

## 1. Almani et al. (2026), Embodied Sensorimotor Control
- Annual Review of Biomedical Engineering, Vol. 28, pp. 415–443.
- DOI: https://doi.org/10.1146/annurev-bioeng-102723-020454
- Review advance publication: 2026-02-12.
- The review discusses interacting sensorimotor loops, optimal feedback control, internal models and biomechanics, while identifying open problems in integrated embodied control.
- **AL-433 implication:** self-model, forward/inverse models, feedback and body dynamics should be treated as coupled but separately inspectable components.
- **Limit:** biological neural-control models do not directly prescribe a safe industrial robot architecture.

## 2. ROS 2 Control — Architecture and hardware interfaces
- https://control.ros.org/master/doc/getting_started/getting_started.html
- Official documentation describes Controller Manager, Resource Manager, hardware components and controller lifecycle. Hardware abstractions distinguish System, Sensor and Actuator; controllers compare reference and measured output, while hardware read/write interfaces are separately managed.
- **AL-433 implication:** separate state interfaces from command interfaces; represent hardware component lifecycle and access conflicts; avoid direct unmediated module access to actuators.
- **Limit:** ros2_control is a software framework, not by itself a complete functional-safety certification or universal safety controller.

## 3. ROS 2 Control — controller manager and real-time concerns
- https://control.ros.org/master/doc/ros2_control/controller_manager/doc/userdoc.html
- Describes controller lifecycle, hardware interface management and control-loop timing considerations.
- **AL-433 implication:** timing, jitter, resource access and controller lifecycle must be explicit in any real hardware integration.
- **Limit:** meeting a timing target does not prove functional safety or correctness of the control policy.

## 4. ISO 10218-2:2025 — Industrial robot applications and robot cells
- https://www.iso.org/standard/73934.html
- Edition 2, published 2025-02. Covers safety requirements for industrial robot applications and cells, including integration, commissioning, operation, maintenance and decommissioning.
- **AL-433 implication:** system-level integration and lifecycle risks extend beyond the robot arm or controller considered in isolation.
- **Limit:** this specification is not a compliance assessment; application-specific risk assessment and applicable law/standards remain necessary.

## 5. ISO/TS 15066:2016 — Collaborative robots
- https://www.iso.org/standard/62996.html
- Technical specification for collaborative industrial robot systems and work environments, supplementing ISO 10218-1/-2 guidance. ISO states the edition was reviewed and confirmed in 2022 and remains current.
- **AL-433 implication:** human-robot shared workspace, contact and collaboration modes require explicit safety constraints.
- **Limit:** it does not apply to all non-industrial robots; its principles may be useful elsewhere but do not establish compliance.

## 6. Open Robotics — URDF documentation
- https://docs.ros.org/en/rolling/Tutorials/Intermediate/URDF/URDF-Main.html
- URDF provides a description format for robot links, joints, visual/collision geometry and inertial properties.
- **AL-433 implication:** use explicit topology and coordinate relationships for body configuration; extend beyond a static description with versioned calibration, uncertainty, lifecycle and evidence.
- **Limit:** a robot description file does not establish the physical correctness or calibration of the described system.

## 7. Research synthesis

1. Embodied state requires feedback, internal models and a body/environment model.
2. Body schema must be configuration-dependent and include tools, payload and uncertainty.
3. Forward prediction and inverse control are related but distinct computational tasks.
4. Action attribution requires more than temporal succession between command and observation.
5. Hardware interfaces should separate sensing from command paths and mediate resource access.
6. Simulation and physical embodiment require explicit correspondence and transfer validation.
7. Human-robot interaction requires system-level risk analysis and independent safeguards.

## 8. Non-claims

- No claim that AL-433 implements biological consciousness or subjective experience.
- No claim that a self-model is a human-like self.
- No claim that ROS 2 Control is a safety-rated system.
- No claim that a robot description is a calibrated digital twin.
- No claim that simulated success proves physical performance.
- No claim that IThink is ISO compliant or certified.
- No claim that AL-433 is implemented, benchmarked or independently validated.
