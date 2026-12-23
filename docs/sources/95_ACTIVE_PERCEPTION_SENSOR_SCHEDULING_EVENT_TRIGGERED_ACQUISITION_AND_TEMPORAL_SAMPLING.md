# Research 95 — Active Perception, Sensor Scheduling, Event-Triggered Acquisition & Temporal Sampling Integrity

**Purpose:** scientific grounding for AL-AR04-396.  
**Status:** curated research dossier. Sources motivate engineering distinctions; they do not prove that any one acquisition policy is universally optimal.

## 1. Bajcsy, Aloimonos & Tsotsos (2018): Revisiting active perception

Bajcsy, R., Aloimonos, Y. & Tsotsos, J. K. (2018). *Revisiting active perception*. Autonomous Robots 42, 177–196.
- https://doi.org/10.1007/s10514-017-9615-3
- https://link.springer.com/article/10.1007/s10514-017-9615-3

Revisits purposeful control of sensing and the relationship between perception and action.

**AL-396 implication:** an observation trajectory is not necessarily active perception merely because it changes the input. The system's expected evidence must inform the sensing action. AL-396 audits service realization, not selection rationale.

## 2. Placed et al. (2023): A Survey on Active Simultaneous Localization and Mapping

Placed, J. A. et al. (2023). *A Survey on Active Simultaneous Localization and Mapping: State of the Art and New Frontiers*. IEEE Transactions on Robotics 39(3), 1686–1705.
- https://doi.org/10.1109/TRO.2023.3248510
- https://indelman.github.io/ANPL-Website/Publications/Placed23tro.pdf

Surveys active SLAM, action selection, belief-space planning, exploration and next-best-view strategies.

**AL-396 implication:** distinguish selected navigation/viewpoint action, actual movement, sensor exposure/scan, and delivered observation. A planned view is not proof that the view was acquired.

## 3. Event-Based Sensing and Signal Processing in the Visual, Auditory, and Olfactory Domain (2021)

*Event-Based Sensing and Signal Processing in the Visual, Auditory, and Olfactory Domain: A Review* (2021).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC8203204/

Reviews event-based sensing in multiple modalities. Event streams can encode address and event time and can avoid some limitations of fixed frame-based acquisition, while introducing their own event threshold, bandwidth, sparsity and processing considerations.

**AL-396 implication:** event streams and periodic samples have different temporal semantics. Their completeness cannot be compared by raw record count alone.

## 4. Networked Control Systems: A Survey of Trends and Techniques

*Networked Control Systems: A Survey of Trends and Techniques*.
- https://www.ieee-jas.net/en/article/doi/10.1109/JAS.2019.1911651

Reviews networked sensing/control, including event-triggered sampling and event-triggered transmission as separate placements of the trigger mechanism.

**AL-396 implication:** the trigger stage must be explicitly identified. A threshold that controls sampling is not the same as a threshold that controls release to the communication network.

## 5. Sampled-data control systems with non-uniform sampling: A survey of methods and trends (2023)

- https://www.sciencedirect.com/science/article/pii/S1367578823000081

Surveys non-uniform and event-triggered sampling in sampled-data systems, including threshold-based triggering and the trade-offs involved in non-periodic acquisition.

**AL-396 implication:** actual sampling intervals and triggering rules must be recorded; a nominal frequency cannot describe an event-triggered service by itself.

## 6. Distributed Event-Triggered Estimation Over Sensor Networks: A Survey (2020)

- https://ieeexplore.ieee.org/abstract/document/8735960
- https://doi.org/10.1109/TCYB.2019.2913158

Reviews event-triggered estimation in resource-constrained sensor networks and its relation to sampling, communication and energy use.

**AL-396 implication:** communication savings, sensor sampling frequency, local estimator updates and network delivery are different resource/service layers.

## 7. An Overview of Multirate Multisensor Systems: Modelling and Estimation

- https://www.sciencedirect.com/science/article/pii/S1566253519300260

Reviews multi-rate sensor systems and asynchronous fusion, including delays, missing measurements and synchronization approaches.

**AL-396 implication:** multi-rate and asynchronous streams must preserve original time bases and explicit alignment provenance; converting to a common grid cannot erase source timing.

## 8. State Estimation with Asynchronous Multi-Rate Multi-Smart Sensors (2012)

- https://doi.org/10.1016/j.ins.2012.01.034

Discusses state estimation with asynchronous multi-rate measurements, including delayed and missing measurements.

**AL-396 implication:** late and missing measurements are first-class states, not zeros and not proof that no event occurred.

## 9. Over the Limits of Traditional Sampling: Advantages and Issues of AICs for Measurement Instrumentation (2023)

- https://pmc.ncbi.nlm.nih.gov/articles/PMC9863968/

Reviews sampling theory and measurement instrumentation, including Nyquist-Shannon conditions and alternative acquisition paradigms.

**AL-396 implication:** sampling rate claims must name signal bandwidth and assumptions. AL-396 reports whether the evidence contract records them; it does not reconstruct data.

## 10. Hardware-Based Time Synchronization for a Multi-Sensor System (IROS 2024)

- https://doi.org/10.1109/IROS58592.2024.10802693

Reports hardware synchronization of camera and IMU timing in a visual-inertial system.

**AL-396 implication:** timestamp correspondence can depend on hardware trigger/exposure semantics, not just post-hoc software timestamp conversion.

## 11. A Generic View Planning System Based on Formal Expression of Perception Tasks (2022)

- https://doi.org/10.3390/e24050578
- https://www.mdpi.com/1099-4303/24/5/578

Describes task-formalized view planning and next-best-view selection for visual reconstruction and recognition.

**AL-396 implication:** declared task status, visual representation, sensor view and actual observation must remain distinct. The schedule audit does not select the next best view.

## 12. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- active perception is task-guided control of information acquisition;
- event-based and periodic sensing have different temporal semantics;
- event-triggered sampling and event-triggered transmission are distinct;
- multi-rate/asynchronous systems must represent missingness and delay;
- sensor timing can require hardware-aware synchronization;
- sampling adequacy depends on signal bandwidth and measurement assumptions, not rate alone.

Not established:
- event-triggered sensing is universally superior to periodic sensing;
- a nominal Nyquist check guarantees practical sensor validity;
- synchronized clocks make every observation simultaneous;
- delivered packets equal generated samples;
- complete time coverage proves complete spatial/semantic coverage;
- every missing sample can be safely interpolated.

## 13. Open research questions

1. How should a general cognitive architecture represent mixed periodic, event-triggered and self-triggered acquisition policies without collapsing their guarantees?
2. What is the correct consumer-specific coverage criterion for a dynamic event whose duration is unknown before observation?
3. How can hardware trigger, exposure interval, sensor clock and host receive time be represented consistently across devices?
4. How should sensor contention be audited when scheduler, firmware and transport each report different service boundaries?
5. How can sampling adequacy be audited when the signal bandwidth itself is unknown or time-varying?
6. How should multi-rate fusion disclose the accuracy/latency trade-off introduced by interpolation or buffering?
