# Research 181 — Robotics, mechatronics, autonomous systems and physical interaction

**Purpose:** evidence register for AL-AR04-593. This document records source identity, topic relevance and applicability cautions. It is not a compliance matrix, engineering approval or substitute for licensed standards.

## Research synthesis

### A. Embodiment and mathematical models

Robotics needs a consistent description of geometry, topology, coordinate frames, joint variables, rigid-body motion, velocity mappings, dynamics and actuator limits. The Modern Robotics educational resource provides a coherent treatment of configuration space, SE(3), forward/inverse kinematics, Jacobians, singularities, dynamics, trajectory generation, motion planning and control. ISO 9787 supplies standardized coordinate-system and motion nomenclature. These sources motivate strict frame/unit contracts and separation of geometric models from measured physical behavior.

### B. Distributed computation without fragmented identity

ROS 2 documents nodes as computational participants and topics/services/actions as distinct communication patterns. Lifecycle nodes provide managed initialization, activation, deactivation and shutdown. AL-593 adopts these as possible implementation concepts only: ROS nodes are infrastructure components, not independent cognitive identities; middleware does not supply global reasoning, functional safety or physical authorization.

### C. Safety is an application-level engineering obligation

The 2025 ISO 10218 series separates robot-level requirements (Part 1) from integration and application/cell requirements (Part 2). The applicable scope must be determined for the actual robot, task, workpiece, end effector, environment and people. Machinery risk assessment, safety-related control-system design and validation, electrical equipment, safeguards, emergency stop and cybersecurity require separate competent engineering. AL-593 does not claim certification or conformity.

### D. Simulation, estimation and physical evidence

Simulation, system identification, calibration, metrology and physical validation are different evidence classes. A simulated collision-free trajectory is conditional on model geometry, payload, scene freshness, uncertainty, contact and controller assumptions. A fitted parameter is not an independently validated parameter. A command acknowledgement is not proof of motion. Independent measurements and declared test domains are required for physical claims.

### E. Standards currency and legal applicability

Standards catalogue records can change. ISO 8373:2021 currently shows revision work; ISO 10218-1:2025 and ISO 10218-2:2025 are published editions; ISO 9787:2013 is shown as confirmed; ISO 9283:1998 has a review status that must be checked before normative reliance. Confirm current editions, amendments, national adoptions, harmonization status, jurisdiction and intended application before design approval or conformity assessment.

## Bibliography (28 sources)

1. **ISO 8373:2021 — Robotics — Vocabulary.** https://www.iso.org/standard/75539.html — Robot and robotic-device terminology; catalogue indicates revision work, so verify current successor.

2. **ISO 9787:2013 — Robots and robotic devices — Coordinate systems and motion nomenclatures.** https://www.iso.org/standard/59444.html — Robot coordinate systems and basic motion nomenclature; confirmed current in catalogue.

3. **ISO 9283:1998 — Manipulating industrial robots — Performance criteria and related test methods.** https://www.iso.org/standard/22244.html — Robot performance characteristics and test methods; verify scope and current status.

4. **ISO 9409-1:2004 — Manipulating industrial robots — Mechanical interfaces — Part 1: Plates.** https://www.iso.org/standard/36578.html — Mechanical interface dimensions and interchangeability context.

5. **ISO 10218-1:2025 — Robotics — Safety requirements — Part 1: Industrial robots.** https://www.iso.org/standard/73933.html — Robot-level industrial safety requirements; edition published February 2025.

6. **ISO 10218-2:2025 — Robotics — Safety requirements — Part 2: Industrial robot applications and robot cells.** https://www.iso.org/standard/73934.html — Integration, commissioning, operation, maintenance and decommissioning of industrial robot applications.

7. **ISO/TS 15066:2016 — Robots and robotic devices — Collaborative robots.** https://www.iso.org/standard/62996.html — Collaborative application guidance; assess relationship with the 2025 ISO 10218 series.

8. **ISO 12100:2010 — Safety of machinery — General principles for design — Risk assessment and risk reduction.** https://www.iso.org/standard/51528.html — General machinery risk assessment and risk reduction.

9. **ISO 13849-1:2023 — Safety of machinery — Safety-related parts of control systems — Part 1.** https://www.iso.org/standard/73481.html — Design principles for safety-related control system parts; determine required PL through risk assessment.

10. **ISO 13849-2:2012 — Safety of machinery — Safety-related parts of control systems — Part 2: Validation.** https://www.iso.org/standard/53640.html — Validation of safety-related control system parts; verify current revision/project status.

11. **IEC 62061:2021 — Safety of machinery — Functional safety of safety-related control systems.** https://webstore.iec.ch/en/publication/59927 — Functional safety framework for machinery control systems.

12. **IEC 61508 (series) — Functional safety of electrical/electronic/programmable electronic safety-related systems.** https://www.iec.ch/functionalsafety — Generic functional safety lifecycle and framework.

13. **IEC 60204-1:2016+A1:2021 — Safety of machinery — Electrical equipment of machines — Part 1.** https://webstore.iec.ch/en/publication/26037 — Electrical equipment requirements relevant to machinery.

14. **IEC 62443-3-3:2013 — Industrial communication networks — Network and system security — System security requirements and security levels.** https://webstore.iec.ch/en/publication/7033 — Industrial automation cybersecurity requirements and security levels.

15. **ISO 13850:2015 — Safety of machinery — Emergency stop function — Principles for design.** https://www.iso.org/standard/59970.html — Emergency stop function design principles; not a substitute for risk assessment.

16. **ISO 13855:2024 — Safety of machinery — Positioning of safeguards with respect to the approach of the human body.** https://www.iso.org/standard/80590.html — Positioning safeguards relative to human approach; application-specific validation required.

17. **ISO 13857:2019 — Safety of machinery — Safety distances to prevent hazard zones being reached by upper and lower limbs.** https://www.iso.org/standard/696ుకు.html — Safety distances to prevent reaching hazard zones; confirm exact edition and catalogue record.

18. **ISO 13482:2014 — Robots and robotic devices — Safety requirements for personal care robots.** https://www.iso.org/standard/53820.html — Safety requirements for personal care robots; scope is not industrial robot cells.

19. **ISO 22166-1:2021 — Robotics — Modularity for service robots — Part 1: General requirements.** https://www.iso.org/standard/72715.html — Modular framework and integration concepts; not a safety standard.

20. **ISO 21423:2026 — Robotics — Industrial mobile robots — Communications and interoperability.** https://www.iso.org/standard/86749.html — Communications/interoperability context for industrial mobile robots; verify publication scope and applicability.

21. **ROS 2 Documentation — ROS 2 framework: nodes, interfaces, lifecycle and middleware.** https://docs.ros.org/en/rolling/ — Open robotics middleware documentation; version-specific behavior must be pinned for a real deployment.

22. **ROS 2 Interfaces — Topics, services and actions.** https://docs.ros.org/en/rolling/Concepts/Basic/About-Interfaces.html — Typed communication semantics: streaming topics, request/response services, long-running cancellable actions.

23. **ROS 2 Managed Nodes — Managed nodes / lifecycle.** https://docs.ros.org/en/rolling/Tutorials/Demos/Managed-Nodes.html — Lifecycle transitions for controlled initialization, activation, deactivation and shutdown.

24. **Modern Robotics — Lynch and Park — Mechanics, Planning, and Control.** https://modernrobotics.northwestern.edu/nu-gm-book-resource/ — Open companion resource for rigid-body motion, kinematics, Jacobians, dynamics, trajectory and motion planning.

25. **Modern Robotics — Dynamics — Dynamics of open chains.** https://www.cambridge.org/core/books/abs/modern-robotics/dynamics-of-open-chains/F831C9F298F7A32572CEBC44CAFF5393 — Forward/inverse dynamics and recursive Newton–Euler formulation.

26. **MoveIt 2 Documentation — Motion planning framework for ROS 2.** https://moveit.picknik.ai/main/index.html — Planning-scene, robot model, motion planning and manipulation integration; version-specific implementation reference.

27. **Gazebo Documentation — Robot simulation and physics.** https://gazebosim.org/docs/latest/ — Simulation environment and physics integration; simulation is not physical validation.

28. **NIST Robotics and Automation — Measurement science and robotics research.** https://www.nist.gov/programs-projects/robotics — Measurement science, robot performance, automation and validation research.

## Normative-use warning

- The register is a research index; no standard clause-by-clause compliance assessment has been performed.
- Obtain authorized standards and verify exact edition, amendments, corrigenda, national adoption and legal applicability.
- The 2025 ISO 10218 series applies to industrial robots and industrial robot applications within its stated scope; service, medical, personal-care, mobile and other robot categories may require different standards. ISO 21423:2026 addresses communications/interoperability for industrial mobile robots and is explicitly not a safety standard or navigation specification. ISO 13850:2015 is under revision (ISO/WD 13850); check the current project before normative use.
- ISO/TS 15066 must be interpreted in the context of the revised ISO 10218 series and the specific collaborative application.
- ROS 2, MoveIt 2 and Gazebo are implementation ecosystems, not safety certification or evidence that a physical system is safe.
- No source citation by itself validates a model, controller, trajectory or robot application.
