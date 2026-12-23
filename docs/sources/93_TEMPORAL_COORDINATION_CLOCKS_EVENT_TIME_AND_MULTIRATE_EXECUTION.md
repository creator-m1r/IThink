# Research 93 — Временные домены, логический порядок, событийные потоки и multirate coordination

**Связанный пакет:** AL-AR04-505. **Записей:** 16 источников; 16 уникальных URL; 3 synthesis records.

## Bibliography

1. **Lamport, L. (1978). Time, Clocks, and the Ordering of Events in a Distributed System. Communications of the ACM 21(7), 558–565.**  
   URL: https://doi.org/10.1145/359545.359563  
   **Релевантность:** Defines happens-before as a partial order; a technical total ordering must not be mistaken for physical causality.

2. **Mills, D. et al. RFC 5905: Network Time Protocol Version 4 (NTPv4): Protocol and Algorithms Specification.**  
   URL: https://www.rfc-editor.org/rfc/rfc5905  
   **Релевантность:** Clock synchronization, offset, delay, dispersion and clock discipline; synchronization quality is bounded and must be measured.

3. **Functional Mock-up Interface Specification 3.0.**  
   URL: https://fmi-standard.org/docs/3.0/  
   **Релевантность:** Separates Co-Simulation, Model Exchange and Scheduled Execution; distinguishes importer-controlled time, clocks, partitions and events.

4. **Apache Flink. Timely Stream Processing: Event Time and Watermarks.**  
   URL: https://nightlies.apache.org/flink/flink-docs-stable/docs/concepts/time/  
   **Релевантность:** Separates event time from processing time; watermarks declare stream progress and support explicit late-event handling.

5. **Apache Flink. Debugging Windows & Event Time.**  
   URL: https://nightlies.apache.org/flink/flink-docs-stable/docs/ops/debugging/debugging_event_time/  
   **Релевантность:** Explains multi-input watermark progress, lagging sources and straggler/late-event trade-offs.

6. **ROS 2 Design. Clock and Time.**  
   URL: https://design.ros2.org/articles/clock_and_time.html  
   **Релевантность:** Distinguishes system time and simulated time, and describes pausing, stepping, playback and clock abstraction.

7. **W3C. Time Ontology in OWL.**  
   URL: https://www.w3.org/TR/owl-time/  
   **Релевантность:** Formal vocabulary for instants, intervals, durations, temporal reference systems and interval-order relations.

8. **Open Geospatial Consortium. Time Ontology in OWL.**  
   URL: https://www.ogc.org/standards/time-ontology/  
   **Релевантность:** Standard overview for temporal properties, ordering relationships, positions and durations.

9. **Kyllingstad, L. T., Sadjina, S., & Skjong, S. (2025). Error estimation and step size control with minimal subsystem interfaces. Simulation Modelling Practice and Theory 145, 103209.**  
   URL: https://doi.org/10.1016/j.simpat.2025.103209  
   **Релевантность:** Co-simulation with black-box/minimal interfaces, synchronization points, error estimation and adaptive macro-step control.

10. **Hansen, S. T. et al. (2024). Co-simulation at Different Levels of Expertise with Maestro2.**  
   URL: https://clagms.github.io/assets/pdfs/Hansen2024.pdf  
   **Релевантность:** Describes coupled simulation units, time stepping, input/output exchange and orchestration across independently implemented models.

11. **Adapting parallel DEVS semantics to FMI 3.0 co-simulation using synchronous clocks (2025).**  
   URL: https://journals.sagepub.com/doi/10.1177/00375497251393255  
   **Релевантность:** Examines mixed continuous/discrete execution, clock synchronization, event-triggered activation and scheduler drift.

12. **Analysis of the model-based corrector approach for explicit cosimulation (2022).**  
   URL: https://link.springer.com/article/10.1007/s11044-022-09822-3  
   **Релевантность:** Explains macro/micro steps, exchanged outputs, extrapolated inputs and error introduced by coupling intervals.

13. **University of Wuppertal. Multirate methods for coupled DAE problems.**  
   URL: https://acm.uni-wuppertal.de/en/research/methods/coupled-dae-problems/multirate/  
   **Релевантность:** Different subsystems can have distinct characteristic timescales; using one finest rate can oversample slower subsystems.

14. **Holzinger, F., Schuch, K., Benedikt, M., & Watzenig, D. (2021). Parallel Fast: An Efficient Coupling Approach for Co-Simulation with Different Coupling Step Sizes.**  
   URL: https://ecp.ep.liu.se/index.php/modelica/article/view/244  
   **Релевантность:** Synchronization intervals and distinct coupling step sizes trade execution performance against extrapolation error.

15. **RFC 3339. Date and Time on the Internet: Timestamps.**  
   URL: https://www.rfc-editor.org/rfc/rfc3339  
   **Релевантность:** Defines an interoperable timestamp representation; syntax alone does not establish clock accuracy or causal order.

16. **Google. The Dataflow Model: A Practical Approach to Balancing Correctness, Latency, and Cost in Massive-Scale, Unbounded, Out-of-Order Data Processing.**  
   URL: https://research.google/pubs/the-dataflow-model-a-practical-approach-to-balancing-correctness-latency-and-cost-in-massive-scale-unbounded-out-of-order-data-processing/  
   **Релевантность:** Frames correctness/latency/cost trade-offs for unbounded out-of-order streams and motivates explicit event-time and lateness policies.

## Synthesis records

1. **Synthesis 1 — A timestamp is not an event order**  
   Distributed systems distinguish physical clock readings from the happens-before partial order. Clock offset, drift, delay and uncertainty constrain what can be inferred. A deterministic tie-break can make processing reproducible, but it does not prove which real-world event happened first. AL-505 therefore preserves partial order and uncertainty instead of inventing a global clock.

2. **Synthesis 2 — Event-time progress is a policy-bearing claim**  
   Stream processors distinguish event time, ingestion time and processing time. Watermarks provide an operational claim about event-time progress, while late data policies trade latency against completeness. The watermark's assumptions, source coverage and late-event treatment must be recorded; a watermark is not metaphysical certainty that no event can arrive later.

3. **Synthesis 3 — Multirate execution needs explicit ownership and coupling contracts**  
   Co-simulation standards separate component interfaces from the importer/orchestrator that controls time, clocks and activation. Different components may use internal microsteps and external macrosteps, or be activated periodically/event-wise. AL-505 carries timing semantics, readiness, uncertainty and evidence between existing IThink owners; it does not become a scheduler or simulator.

## Инженерная интерпретация

1. Физические часы, логический порядок и временная семантика предметной области отвечают на разные вопросы.
2. Event time, ingestion time и processing time нужны одновременно для анализа реального события, задержки доставки и вычислительной обработки.
3. Watermark — явно параметризованное утверждение о прогрессе потока; lateness policy определяет компромисс между задержкой и полнотой.
4. Co-simulation и scheduled execution демонстрируют, почему временное управление должно быть отделено от интерфейсов исполняемых компонентов.
5. Разные масштабы времени могут требовать разных частот активации; один глобальный самый мелкий шаг не всегда необходим или экономичен.
6. Ошибка синхронизации, extrapolation error, queue delay и собственная длительность вычисления должны диагностироваться раздельно.
7. Стандарты и статьи мотивируют инженерные требования, но не доказывают, что IThink уже реализовал или выполняет их.

## Архитектурная привязка

AL-113: clock estimation and canonical state synchronization. AL-440: temporal working context and checkpoints. AL-441: cognitive sequencing and monitoring. AL-420: workflow orchestration and dispatch. AL-073: skill runtime. AL-434: resource grants. AL-417: external authorization. AL-449/474: temporal reasoning and evidence. AL-505: shared temporal handoff contract only.