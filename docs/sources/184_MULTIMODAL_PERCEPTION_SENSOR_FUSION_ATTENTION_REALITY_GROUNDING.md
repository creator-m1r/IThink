# Research 184 — Multimodal perception, sensor fusion, active attention and reality grounding

**Purpose:** research register for AL-AR04-596. This is a technical evidence index and architecture input, not a formal standards compliance assessment, proof of system performance or declaration that any cited library is deployed.

## Research synthesis

### A. A sensor observation is not a world fact

A sensor emits a measurement through a physical transducer, sampling process, clock, calibration, coordinate frame, encoding and transport path. Every stage can introduce bias, delay, missingness, quantization, saturation, distortion or corruption. The architecture therefore retains raw payloads and separates decoding, preprocessing, candidate extraction, modality hypotheses, cross-modal association, fusion, grounded belief and verified claim.

ROS 2 sensor message definitions and REP-103/REP-105 provide useful message and frame conventions. They do not prove the actual sensor's accuracy, calibration, synchronization or correct mounting. Camera calibration tools and geometric libraries similarly produce estimates under their model and dataset assumptions; residuals and validity envelopes must remain attached to the result.

### B. Multimodal fusion is conditional, not automatically robust

Cameras, depth sensors, LiDAR, radar, IMU, encoders, GNSS, microphones, force/torque and tactile sensors expose complementary aspects of the world. Their sample rates, coverage, coordinate frames, latency, noise, observability and failure modes differ. A fusion system must identify the exact observations it combines and preserve modality-specific hypotheses.

Early/data fusion, feature fusion, state fusion and late/decision fusion make different trade-offs. Early fusion can preserve detail while spreading misalignment errors. Late fusion can improve fault isolation but may discard complementary low-level information. Hybrid designs require explicit dependency and reliability contracts. A plausible but biased channel can be more dangerous than an obviously absent channel; robustness tests must include partial and correlated degradation, not only complete dropout.

### C. Attention controls sensing and computation

Active perception treats sensing as a choice: where to look, what to sample, which modality to request, whether to touch/probe, and when to stop. The system should compare expected decision-relevant information gain with sensing cost, latency, resource use, disturbance and risk. It must also recognize when another observation is unlikely to change the answer and preserve the unobserved areas and residual ambiguity.

### D. Grounding requires evidence, not just semantic agreement

An object detector, language model, embedding similarity or fused classifier proposes a hypothesis. Grounding links that hypothesis to a particular observation, entity, place, time, calibration and validity scope. The system must distinguish object category from instance identity, appearance from material, language from sensor measurement, prediction from observation and internal consistency from external reality.

### E. Validation must test failure and recovery

Relevant validation includes calibration residuals, time/space alignment, modality-specific accuracy, association errors, uncertainty calibration, false positives/negatives, latency, resource use, missing/degraded channels, partial corruption, recovery, abstention and independent ground truth. Report trial denominators and domain boundaries. A benchmark score is not a safety case or evidence of reliability in a different environment.

## Bibliography (33 sources)

1. **ROS 2 sensor_msgs — ROS 2 sensor_msgs package documentation.** https://docs.ros.org/en/rolling/p/sensor_msgs/ — Standard message definitions for image, camera information, point cloud, IMU, range, temperature, fluid pressure, magnetic field and related sensor data; message definitions do not certify sensor calibration or accuracy.

2. **ROS 2 message_filters — message_filters package documentation.** https://docs.ros.org/en/rolling/p/message_filters/ — Synchronization and filtering of messages, including exact and approximate time policies; synchronization policy cannot repair inaccurate source clocks or unknown acquisition-time semantics.

3. **ROS 2 REP-103 — Standard Units of Measure and Coordinate Conventions.** https://www.ros.org/reps/rep-0103.html — Conventions for units, coordinate frames and axes in ROS; deployment must still declare actual frame and calibration provenance.

4. **ROS 2 REP-105 — Coordinate Frames for Mobile Platforms.** https://www.ros.org/reps/rep-0105.html — Common mobile-platform frame semantics including map, odom and base_link; frame conventions do not validate transform estimates.

5. **ROS 2 camera_calibration — camera_calibration package.** https://docs.ros.org/en/rolling/p/camera_calibration/ — Camera calibration tooling and calibration outputs; calibration validity remains dependent on target, coverage, model and operating conditions.

6. **OpenCV calib3d — Camera Calibration and 3D Reconstruction.** https://docs.opencv.org/4.x/d9/d0c/group__calib3d.html — Camera intrinsics, distortion, stereo calibration, pose estimation and geometric reconstruction APIs; numerical convergence does not prove calibration adequacy.

7. **Kalibr — Visual-Inertial Camera-IMU Calibration.** https://github.com/ethz-asl/kalibr — Open-source calibration toolbox for camera, IMU and multi-camera systems; version, dataset, temporal offset and calibration residuals must be retained.

8. **Point Cloud Library — PCL documentation.** https://pointclouds.org/documentation/ — Point-cloud filtering, feature estimation, segmentation, surface reconstruction and registration capabilities; algorithm outputs require domain-specific validation.

9. **PCL registration API — Registration modules.** https://pointclouds.org/documentation/tutorials/registration_api.html — Registration workflow with keypoints, descriptors, correspondences, rejection and transformation estimation; correspondences may be incorrect and require residual/consistency checks.

10. **Open3D — Open3D documentation.** https://www.open3d.org/docs/latest/ — 3D data processing, point clouds, geometry, registration and reconstruction; benchmark performance does not imply deployment reliability.

11. **Open3D global registration — Global registration tutorial.** https://www.open3d.org/docs/latest/tutorial/pipelines/global_registration.html — Global registration, correspondence generation and refinement methods; registration quality depends on overlap, geometry, initialization and scene conditions.

12. **Open3D multiway registration — Register fragments.** https://www.open3d.org/docs/latest/tutorial/reconstruction_system/register_fragments.html — Multiway registration and pose-graph construction for aligning geometry fragments; pose graph optimization does not guarantee correct data association.

13. **Rusu and Cousins 2011 — 3D is here: Point Cloud Library (PCL).** https://pointclouds.org/assets/pdf/pcl_icra2011.pdf — Primary paper describing PCL architecture and modular point-cloud processing building blocks.

14. **Kalibr paper — Unified Temporal and Spatial Calibration for Multi-Sensor Systems (tool reference).** https://github.com/ethz-asl/kalibr/wiki — Project documentation for spatial and temporal calibration workflows; inspect the exact calibration target, model and version for each deployment.

15. **Hartley and Zisserman — Multiple View Geometry in Computer Vision, 2nd edition.** https://www.robots.ox.ac.uk/~vgg/hzbook/ — Foundational treatment of projective geometry, camera models, stereo, reconstruction and multiple-view constraints.

16. **Durrant-Whyte and Bailey 2006 — Simultaneous Localization and Mapping: Part I.** https://doi.org/10.1109/MRA.2006.1638022 — Foundational SLAM overview relevant to uncertainty and joint estimation of robot pose and map; a map estimate is not independent ground truth.

17. **Thrun, Burgard and Fox — Probabilistic Robotics.** https://mitpress.mit.edu/9780262201629/probabilistic-robotics/ — Probabilistic representations and inference for robot perception, localization, mapping and action under uncertainty.

18. **Revisiting Active Perception — Revisiting active perception.** https://pmc.ncbi.nlm.nih.gov/articles/PMC6954017/ — Review of active perception as control of sensing, including sensor alignment, viewpoint and sensing configuration.

19. **Active Visual Perception 2026 — Active Visual Perception: Opportunities and Challenges.** https://pmc.ncbi.nlm.nih.gov/articles/PMC13708967/ — Recent review emphasizing realistic state estimates, sensor noise, actuation delay, occlusion, packet loss and evidence-based stopping criteria.

20. **Multimodal fusion systematic review 2026 — From Modality Performance to Graceful Degradation.** https://pmc.ncbi.nlm.nih.gov/articles/PMC13517109/ — Review of calibration, synchronization, modality-specific failure, partial corruption, sensor dropout and graceful degradation; findings should be checked against primary studies.

21. **Intelligent perception and navigation review 2026 — A Survey on Intelligent Perception, State Estimation and Multimodal Navigation Technologies.** https://pmc.ncbi.nlm.nih.gov/articles/PMC13765731/ — Review describing complementary cameras, IMUs, GNSS, LiDAR, radar, UWB, odometry and the need for reliability-aware uncertainty propagation.

22. **Bio-inspired multimodal perception 2026 — Bio-inspired Multimodal Perception for Robotics.** https://link.springer.com/article/10.1007/s42235-026-00865-2 — Review of multimodal perception and asynchronous sensor streams; useful as research context, not a normative engineering standard.

23. **Audio-visual integration 2020 — Optimality and Limitations of Audio-Visual Integration for Cognitive Systems.** https://www.frontiersin.org/journals/robotics-and-ai/articles/10.3389/frobt.2020.00094/full — Review of multisensory integration and perceptual illusions; optimal statistical fusion can still yield systematic perceptual errors.

24. **Dependable robot autonomy ontology review — A survey of ontology-enabled processes for dependable robot autonomy.** https://www.frontiersin.org/journals/robotics-and-ai/articles/10.3389/frobt.2024.1377897/full — Ontology-based perception and categorization, with percepts represented as beliefs derived from sensor qualities and observations.

25. **Multimodal uncertainty framework 2024 — Know Where You're Uncertain When Planning with Multimodal Foundation Models.** https://arxiv.org/abs/2411.01639 — Separates perception uncertainty from decision uncertainty and discusses calibrated uncertainty and active re-observation; preprint evidence requires independent assessment.

26. **COCO dataset — Common Objects in Context.** https://cocodataset.org/ — Image dataset and annotation resource for object detection, segmentation and captioning; dataset coverage does not represent every deployment domain.

27. **KITTI Vision Benchmark Suite — KITTI Vision Benchmark Suite.** https://www.cvlibs.net/datasets/kitti/ — Benchmark datasets for stereo, optical flow, visual odometry, 3D object detection and tracking in driving scenes; benchmark score is not a field safety case.

28. **nuScenes — A multimodal dataset for autonomous driving.** https://www.nuscenes.org/ — Multi-sensor driving dataset with cameras, LiDAR, radar, GPS and IMU; dataset-specific sensor arrangement and environment limit generalization.

29. **Waymo Open Dataset — Waymo Open Dataset.** https://waymo.com/open/ — Large-scale perception and motion dataset with multi-camera and LiDAR data; evaluation results remain scoped to dataset tasks and distributions.

30. **DCASE — Detection and Classification of Acoustic Scenes and Events.** https://dcase.community/ — Research challenges and datasets for acoustic scene/event classification and sound event detection; labels and metrics are task-specific.

31. **AudioSet — AudioSet: An ontology and human-labeled dataset for audio events.** https://research.google.com/audioset/ — Large-scale audio event ontology and labeled clips; weak labels and dataset coverage do not establish exact event timing or source identity.

32. **Ego4D — Ego4D: Around the World in 3,000 Hours of Egocentric Video.** https://ego4d-data.org/ — Egocentric video dataset and benchmark tasks for episodic memory, forecasting and multimodal understanding; annotations are dataset evidence, not universal truth.

33. **GelSight — GelSight tactile sensing research.** https://www.gelsight.com/ — Tactile sensing technology and research resources; sensor-specific calibration, elastomer properties, wear and contact conditions must be retained.

## Normative and technical-use warnings

- ROS REP-103/105 define conventions; they do not prove that a deployed sensor or transform is correct.
- Synchronization filters cannot repair unknown clock semantics, unmeasured offset or invalid acquisition timestamps.
- Calibration validity is limited by target, environment, operating envelope, sensor mount, mechanical condition and model assumptions.
- PCL/Open3D registration and optimization results require independent residual, correspondence and scene-consistency checks.
- Active perception and learned fusion are not intrinsically safe; a sensing action may disturb the environment and requires the common authorization boundary.
- Dataset and benchmark performance must not be generalized beyond documented distributions, sensor configurations, labels and task definitions.
- Review articles and preprints are research inputs, not normative standards. Verify primary studies before relying on specific quantitative claims.
- No sensor driver, model deployment, benchmark run, field validation or physical experiment is claimed by this bibliography.
