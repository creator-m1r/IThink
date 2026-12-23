# Research 163 — Runtime assurance, execution monitoring and outcome verification

Curated references for AL-AR04-575. Topics: runtime monitoring and verification, runtime assurance, simplex/reversionary control, robotic execution verification, safety engineering, command integrity, distributed timing, system lifecycle, fault tolerance and auditability.

1. NASA. (2022). Runtime Assurance Guidance. NASA Technical Memorandum NASA/TM-20220015734. https://ntrs.nasa.gov/citations/20220015734

2. Slagel, J. T., White, L. M., Dutle, A., Muñoz, C. A., & Crespo, N. (2024). A Verification Framework for Runtime Assurance of Autonomous UAS. AIAA/IEEE Digital Avionics Systems Conference. https://ntrs.nasa.gov/citations/20240007986

3. Dal Zilio, S., Hladik, P.-E., Ingrand, F., & Mallet, A. (2023). A formal toolchain for offline and run-time verification of robotic systems. Robotics and Autonomous Systems, 159, 104301. https://doi.org/10.1016/j.robot.2022.104301

4. Torens, C., et al. (2024). Certification Aspects of Runtime Assurance for Urban Air Mobility. AIAA SciTech 2024. https://doi.org/10.2514/6.2024-1464

5. Kenghagho, F., et al. (2025). RobAuditor: A Methodology for Scalable and Context-Adaptive Task Execution Verification in Safety-Critical Robotic Processes. https://ai.uni-bremen.de/papers/kenghagho2025a.pdf

6. Schrick, M., Hinckeldeyn, J., Thiel, M., & Kreutzfeldt, J. (2025). A microservice based control architecture for mobile robots in safety-critical applications. Robotics and Autonomous Systems, 183, 104795. https://doi.org/10.1016/j.robot.2024.104795

7. RoboSAPIENS Consortium. (2024). Robotic safe adaptation in unprecedented situations: the RoboSAPIENS project. Research Directions: Cyber-Physical Systems. https://doi.org/10.1017/dce.2024.12

8. OMG. (2019). Systems Modeling Language (SysML), Version 1.6. https://www.omg.org/spec/SysML/1.6/

9. OMG. (2019). Unified Modeling Language (UML), Version 2.5.1. https://www.omg.org/spec/UML/2.5.1/

10. IEC. (2010). IEC 61508: Functional safety of electrical/electronic/programmable electronic safety-related systems. https://www.iec.ch/functionalsafety

11. ISO. (2018). ISO 10218-1: Robotics — Safety requirements — Part 1: Industrial robots. https://www.iso.org/standard/51330.html

12. ISO. (2018). ISO 10218-2: Robotics — Safety requirements — Part 2: Industrial robot applications and robot cells. https://www.iso.org/standard/41571.html

13. ISO. (2023). ISO 13849-1: Safety of machinery — Safety-related parts of control systems — Part 1. https://www.iso.org/standard/73481.html

14. ISO. (2010). ISO 12100: Safety of machinery — General principles for design — Risk assessment and risk reduction. https://www.iso.org/standard/51528.html

15. ISO. (2021). ISO 21448: Road vehicles — Safety of the intended functionality (SOTIF). https://www.iso.org/standard/77490.html

16. ISO/IEC/IEEE. (2018). ISO/IEC/IEEE 15288: Systems and software engineering — System life cycle processes. https://www.iso.org/standard/63711.html

17. ISO/IEC/IEEE. (2022). ISO/IEC/IEEE 29148: Requirements engineering. https://www.iso.org/standard/72089.html

18. IEEE. (2016). IEEE 1012-2016: Standard for System, Software, and Hardware Verification and Validation. https://standards.ieee.org/standard/1012-2016.html

19. IEEE. (2016). IEEE 1588-2019: Precision Clock Synchronization Protocol for Networked Measurement and Control Systems. https://standards.ieee.org/standard/1588-2019.html

20. Lamport, L. (1994). The Temporal Logic of Actions. ACM Transactions on Programming Languages and Systems, 16(3), 872–923. https://doi.org/10.1145/177492.177726

21. Leucker, M., & Schallhart, C. (2009). A brief account of runtime verification. Journal of Logic and Algebraic Programming, 78(5), 293–303. https://doi.org/10.1016/j.jlap.2008.08.004

22. Alpern, B., & Schneider, F. B. (1985). Defining liveness. Information Processing Letters, 21(4), 181–185. https://doi.org/10.1016/0020-0190(85)90056-0

23. Kephart, J. O., & Chess, D. M. (2003). The vision of autonomic computing. Computer, 36(1), 41–50. https://doi.org/10.1109/MC.2003.1160055

24. Avizienis, A., Laprie, J.-C., Randell, B., & Landwehr, C. (2004). Basic concepts and taxonomy of dependable and secure computing. IEEE Transactions on Dependable and Secure Computing, 1(1), 11–33. https://doi.org/10.1109/TDSC.2004.2

25. ISO. (2018). ISO 31000: Risk management — Guidelines. https://www.iso.org/iso-31000-risk-management.html

26. IEC. (2017). IEC 61511: Functional safety — Safety instrumented systems for the process industry sector. https://www.iec.ch/

27. NASA. (2021). NASA Systems Engineering Handbook, Rev. 2. NASA/SP-2016-6105 Rev2. https://www.nasa.gov/reference/systems-engineering-handbook/

28. OMG. (2019). Data Distribution Service (DDS), Version 1.4. https://www.omg.org/spec/DDS/1.4/

## Research synthesis and limitations

Runtime assurance literature separates observation of a system, checking event traces against specified properties, and interventions that respond to violations. Safety-oriented architectures often isolate a monitor and fallback from a more complex controller, but the guarantee depends on explicit assumptions about the monitor, trusted base, timing, fallback reachability and operational envelope. Robotic execution-verification research further emphasizes context-aware verification, recovery and auditable event histories.

Formal standards and safety engineering references provide lifecycle, risk, verification and machinery-safety frameworks. Their applicability depends on the actual deployment and jurisdiction; listing a standard does not establish compliance or certification. A documentary specification cannot establish that a future executor is safe. Every assurance statement must be tied to a specific implementation, environment, evidence set and stated assumptions.
