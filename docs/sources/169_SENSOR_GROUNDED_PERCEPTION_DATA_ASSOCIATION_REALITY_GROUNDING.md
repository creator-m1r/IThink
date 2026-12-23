# Research 169 — Sensor-grounded perception, data association and reality grounding

Curated references for AL-AR04-581. The collection contains 28 references. Topics: scene representation, sensor fusion, object tracking, re-identification, occlusion, uncertainty-aware association, active perception, probabilistic filtering, calibration and spatial localization.

1. Mascaro, R., & Chli, M. (2025). Scene Representations for Robotic Spatial Perception. Annual Review of Control, Robotics, and Autonomous Systems, 8, 351–377. https://doi.org/10.1146/annurev-control-040423-030709

2. Du, H., Ren, L., Wang, Y., Cao, X., & Sun, C. (2025). Advancements in perception system with multi-sensor fusion for embodied agents. Information Fusion, 117, 102859. https://doi.org/10.1016/j.inffus.2024.102859

3. Ma, L. V., Nguyen, T. T. D., Vo, B.-N., Jang, H., & Jeon, M. (2024). Track initialization and re-identification for 3D multi-view multi-object tracking. Information Fusion, 111, 102496. https://doi.org/10.1016/j.inffus.2024.102496

4. Ma, L. V., Nguyen, T. T. D., Shim, C., Kim, D. Y., Ha, N., & Jeon, M. (2024). Visual multi-object tracking with re-identification and occlusion handling using labeled random finite sets. Pattern Recognition, 156, 110785. https://doi.org/10.1016/j.patcog.2024.110785

5. Koc, C., & Sariel, S. (2024). Object-aware interactive perception for tabletop scene exploration. Robotics and Autonomous Systems, 175, 104674. https://doi.org/10.1016/j.robot.2024.104674

6. He, J., Fu, C., Wang, X., & Wang, J. (2024). 3D multi-object tracking based on informatic divergence-guided data association. Signal Processing, 222, 109544. https://doi.org/10.1016/j.sigpro.2024.109544

7. Chan, S., Qiu, C., Wu, D., Hu, J., Heidari, A. A., & Chen, H. (2024). Fusion detection and ReID embedding with hybrid attention for multi-object tracking. Neurocomputing, 575, 127328. https://doi.org/10.1016/j.neucom.2024.127328

8. Huang, et al. (2024). DeconfuseTrack: Dealing with Confusion for Multi-Object Tracking. CVPR 2024. https://openaccess.thecvf.com/content/CVPR2024/papers/Huang_DeconfuseTrack_Dealing_with_Confusion_for_Multi-Object_Tracking_CVPR_2024_paper.pdf

9. Solano-Carrillo, E., Sattler, F., Alex, A., Klein, A., Pereira Costa, B., Bueno Rodriguez, A., & Stoppe, J. (2024). UTrack: Multi-Object Tracking with Uncertain Detections. arXiv:2408.17098.

10. Baisa, N. L. (2025). FusionSORT: Fusion Methods for Online Multi-object Visual Tracking. arXiv:2501.00843.

11. Survey of autonomous robots and multi-robot navigation: Perception, planning and collaboration. (2024). Robotics and Autonomous Systems.

12. Felicia, G., Bryant, N., Putra, H., Gazali, A., Lobo, E., & Rojas, E. (2026). From Perception to Action: Spatial AI Agents and World Models. arXiv:2602.01644.

13. Kirchner, S., Purschke, N., & Knoll, A. (2026). A survey of world models for physical AI with uncertainty representation and control. Discover Artificial Intelligence, 6, 1037.

14. Sensor-Driven World Models for Embodied Intelligence: A Survey of Sensor–State–Decision Modeling Across Far-Field and Near-Field Regimes. (2026). Sensors.

15. 16. ISO 19156:2023. Geographic information — Observations, measurements and samples.

17. ISO/IEC 23053:2022. Framework for Artificial Intelligence (AI) Systems Using Machine Learning (ML).

18. ISO/IEC 23894:2023. Information technology — Artificial intelligence — Guidance on risk management.

ISO/IEC 42001:2023. Information technology — Artificial intelligence — Management system.

19. 20. JCGM 100:2008. Evaluation of measurement data — Guide to the expression of uncertainty in measurement (GUM).

21. JCGM 200:2012. International vocabulary of metrology — Basic and general concepts and associated terms (VIM).

22. Kalman, R. E. (1960). A New Approach to Linear Filtering and Prediction Problems. Journal of Basic Engineering, 82(1), 35–45. https://doi.org/10.1115/1.3662552

23. Bar-Shalom, Y., Daum, F., & Huang, J. (2009). The probabilistic data association filter. IEEE Control Systems Magazine, 29(6), 82–100. https://doi.org/10.1109/MCS.2009.934469

24. Vo, B.-N., & Ma, W.-K. (2006). The Gaussian mixture probability hypothesis density filter. IEEE Transactions on Signal Processing, 54(11), 4091–4104. https://doi.org/10.1109/TSP.2006.881190

25. Vo, B.-T., Vo, B.-N., & Cantoni, A. (2014). The cardinality balanced multi-target multi-Bernoulli filter and its implementations. IEEE Transactions on Signal Processing, 57(2), 409–423. https://doi.org/10.1109/TSP.2008.2007924

26. Reid, D. (1979). An algorithm for tracking multiple targets. IEEE Transactions on Automatic Control, 24(6), 843–854. https://doi.org/10.1109/TAC.1979.1102177

27. Fox, D., Burgard, W., & Thrun, S. (1999). Markov localization for mobile robots in dynamic environments. Journal of Artificial Intelligence Research, 11, 391–427. https://doi.org/10.1613/jair.616

28. Thrun, S., Burgard, W., & Fox, D. (2005). Probabilistic Robotics. MIT Press.

29. Cadena, C., Carlone, L., Carrillo, H., et al. (2016). Past, Present, and Future of Simultaneous Localization and Mapping: Toward the Robust-Perception Age. IEEE Transactions on Robotics, 32(6), 1309–1332. https://doi.org/10.1109/TRO.2016.2624754

28. ISO 23247-1:2021. Automation systems and integration — Digital twin framework for manufacturing — Part 1: Overview and general principles.

## Research synthesis

Scene representation is task-dependent: localization, obstacle reasoning and semantic scene understanding require different levels of geometry and object structure. Multi-sensor systems must account for modality, calibration, clock synchronization, spatial registration and evidence dependence. Multi-object tracking requires explicit data association, track lifecycle, occlusion handling and re-identification. Probabilistic filtering provides a principled language for uncertainty in states and associations, but any specific model must be validated for its operating conditions.

Active perception is useful when passive sensing cannot distinguish competing scene hypotheses. It is an information-acquisition strategy, not an independent authorization to manipulate the environment. Non-detection is only informative relative to coverage and sensitivity. Confidence calibration, OOD detection and failure containment are required before consumers rely on a perception result.

AL-581 translates these research directions into explicit, auditable contracts. It does not claim that any cited method alone solves open-world perception or guarantees correct identity grounding.
