# Research 183 — Temporal intelligence, event time, distributed clocks, causality and predictive dynamics

**Purpose:** research register for AL-AR04-595. This is an evidence index and architecture input, not a formal standards compliance assessment or proof of implementation correctness.

## Research synthesis

### A. Time representation is not time measurement

ISO 8601-1/-2 and RFC 3339 define ways to represent dates, times and timestamps. They do not prove that a device clock was correct, that two clocks were synchronized, or that an event occurred at the timestamp it reports. A complete temporal claim must preserve its clock domain, time scale, epoch, precision, source, synchronization evidence and uncertainty. Civil time additionally depends on time-zone rules and their version; local times can be ambiguous during daylight-saving transitions.

The ISO catalogue currently lists ISO 8601-1:2019 and ISO 8601-2:2019 as published and confirmed in 2024, each with an amendment. A second edition of ISO 8601-1 is under development as a committee draft; it must not be cited as an already published replacement.

### B. Distributed order is not one global clock

Lamport's happened-before relation and Mattern's vector clocks support causal/partial ordering in distributed systems. They do not provide a globally precise physical timestamp or elapsed duration. NTP and IEEE 1588/PTP can improve clock synchronization, but accuracy depends on network topology, asymmetry, hardware timestamping, profile and operational conditions. The system must preserve uncertainty and allow concurrent or incomparable events.

### C. Temporal reasoning needs instants, intervals and provenance

Allen's interval algebra provides qualitative relations among intervals. OWL-Time offers a vocabulary for temporal entities, instants, intervals, durations and relations. The current W3C Recommendation page is the 2022 Candidate Recommendation Draft; the 2026 editor's draft signals work on a new edition, not a final new Recommendation. PROV-O is a W3C Recommendation for provenance and supports recording when entities are generated/used and when activities start/end.

### D. Event streams require event-time and processing-time separation

Stream-processing systems distinguish event time, processing time, watermarks, windows and late data. An event can arrive late, out of order or more than once. Corrections should be appended and downstream projections recomputed under versioned rules; arrival order must not silently replace occurrence order. Event sourcing supports state reconstruction from a log, while snapshots remain derived projections.

### E. Prediction and causal explanation are different tasks

Forecasting requires horizon, information cut-off, uncertainty and out-of-sample evaluation. Proper scoring rules support probabilistic forecast evaluation. Change-point detection identifies candidate distributional changes, not their cause. Granger causality is predictive precedence; structural causal models and interventions address different causal questions. Temporal precedence or correlation alone does not prove a causal mechanism.

## Bibliography (32 sources)

1. **ISO 8601-1:2019 — Date and time — Representations for information interchange — Part 1: Basic rules.** https://www.iso.org/standard/70907.html — Published representation standard for Gregorian dates, 24-hour time and UTC-based time/time shifts. ISO catalogue states it was reviewed and confirmed in 2024 with one amendment; a second edition is under development, so verify status before normative use.

2. **ISO 8601-2:2019 — Date and time — Representations for information interchange — Part 2: Extensions.** https://www.iso.org/standard/70908.html — Extensions for uncertain/approximate dates, extended intervals, recurring intervals, grouped time-scale units and date/time arithmetic. Catalogue states confirmed in 2024 with one amendment.

3. **RFC 3339 — Date and Time on the Internet: Timestamps.** https://www.rfc-editor.org/rfc/rfc3339 — Internet timestamp profile for date/time interchange; it does not solve clock synchronization or guarantee timestamp accuracy.

4. **RFC 5905 — Network Time Protocol Version 4: Protocol and Algorithms Specification.** https://www.rfc-editor.org/rfc/rfc5905 — NTPv4 protocol and algorithms for clock synchronization; synchronization accuracy depends on topology, delay, asymmetry and implementation.

5. **IEEE 1588-2019 — IEEE Standard for a Precision Clock Synchronization Protocol for Networked Measurement and Control Systems.** https://standards.ieee.org/standard/1588-2019.html — Precision Time Protocol for synchronization in networked measurement/control systems; implementation and profile-specific validation are still required.

6. **IERS Bulletin C — International Earth Rotation and Reference Systems Service — Bulletin C.** https://www.iers.org/IERS/EN/Publications/Bulletins/bulletins.html — Authoritative announcements concerning leap seconds; conversion systems must pin the bulletin/table version used.

7. **IANA Time Zone Database — Time Zone Database.** https://www.iana.org/time-zones — Historical and current civil-time rules for time zones; applications should record the database version used to resolve local times.

8. **ITU-R TF.460-6 — Standard-frequency and time-signal emissions.** https://www.itu.int/rec/R-REC-TF.460/en — Recommendation concerning standard frequency and time-signal emissions and UTC-related dissemination; consult current revision and implementation context.

9. **W3C OWL-Time Recommendation — Time Ontology in OWL.** https://www.w3.org/TR/owl-time/ — Temporal ontology for instants, intervals, durations, temporal positions and qualitative interval relations. The W3C page is a Candidate Recommendation Draft (2022); a 2026 editor's draft indicates a new edition in preparation, not a final new Recommendation.

10. **W3C PROV-O — The PROV Ontology.** https://www.w3.org/TR/prov-o/ — W3C Recommendation for provenance entities, activities, agents and relations; temporal provenance properties help record generation/use/start/end of activities.

11. **W3C PROV Primer — PROV Model Primer.** https://www.w3.org/TR/prov-primer/ — Primer explaining provenance records, activities, agents, derivation and temporal aspects of evidence history.

12. **Allen 1983 — Maintaining Knowledge about Temporal Intervals.** https://doi.org/10.1145/182.358434 — Foundational interval algebra and thirteen qualitative relations for reasoning over temporal intervals.

13. **Lamport 1978 — Time, Clocks, and the Ordering of Events in a Distributed System.** https://doi.org/10.1145/359545.359563 — Defines logical clocks and the happened-before relation; logical ordering does not measure physical elapsed time.

14. **Mattern 1989 — Virtual Time and Global States of Distributed Systems.** https://doi.org/10.1007/3-540-50599-4_15 — Vector-clock and distributed global-state foundations; causal partial order is distinct from wall-clock chronology.

15. **Chandy and Lamport 1985 — Distributed Snapshots: Determining Global States of Distributed Systems.** https://doi.org/10.1145/214451.214456 — Consistent distributed snapshots and global-state capture in asynchronous systems.

16. **Snodgrass 1999 — Developing Time-Oriented Database Applications in SQL.** https://www2.cs.arizona.edu/~rts/tdbbook.pdf — Temporal database concepts and implementation patterns, including valid time and transaction time.

17. **Kleppmann 2017 — Designing Data-Intensive Applications.** https://dataintensive.net/ — Distributed systems discussion of event logs, ordering, clocks, stream processing and consistency; use as an engineering text, not a formal standard.

18. **Martin Fowler — Event Sourcing.** https://martinfowler.com/eaaDev/EventSourcing.html — Architectural pattern describing state reconstruction from a sequence of events; snapshots and projections remain derived representations.

19. **Apache Flink — Timely Stream Processing / Event Time.** https://nightlies.apache.org/flink/flink-docs-stable/docs/concepts/time/ — Event time, processing time, watermarks and late-arriving records in stream processing; exact behavior depends on framework version and configuration.

20. **Apache Beam — Basics of the Beam model.** https://beam.apache.org/documentation/basics/ — Windowing, event time, processing time, watermarks, triggers and late data concepts for distributed data processing.

21. **Apache Kafka — Record Timestamp.** https://kafka.apache.org/documentation/#recordtimestamp — Kafka record timestamp semantics and distinctions between producer create time and broker log append time; configuration affects meaning.

22. **ROS 2 Design — Clock and Time.** https://design.ros2.org/articles/clock_and_time.html — ROS time abstraction supports system and simulated clocks, pause, accelerated playback and backward jumps; simulation time must be isolated from physical time.

23. **Hyndman and Athanasopoulos — Forecasting: Principles and Practice, 3rd edition.** https://otexts.com/fpp3/ — Open textbook on forecasting workflows, time-series decomposition, prediction intervals, evaluation and forecast uncertainty.

24. **Gneiting and Raftery 2007 — Strictly Proper Scoring Rules, Prediction, and Estimation.** https://doi.org/10.1198/016214506000001437 — Foundational treatment of proper scoring rules for probabilistic forecasts and calibration-sensitive evaluation.

25. **Truong, Oudre and Vayatis 2020 — Selective review of offline change point detection methods.** https://doi.org/10.1016/j.sigpro.2019.107299 — Review of change-point detection approaches, assumptions and evaluation issues.

26. **Pearl 2009 — Causality: Models, Reasoning, and Inference, 2nd edition.** https://www.cambridge.org/core/books/causality/ — Structural causal models, interventions and counterfactual reasoning; temporal precedence alone is not causal identification.

27. **Granger 1969 — Investigating Causal Relations by Econometric Models and Cross-spectral Methods.** https://doi.org/10.2307/1912791 — Introduces predictive/Granger causality; predictive precedence is not equivalent to intervention-based causal proof.

28. **Cox 1972 — Regression Models and Life-Tables.** https://doi.org/10.1111/j.2517-6161.1972.tb00899.x — Survival-analysis foundations; useful for duration modeling with censoring and incomplete event times.

29. **NIST SP 800-92 — Guide to Computer Security Log Management.** https://csrc.nist.gov/pubs/sp/800/92/final — Log management and timestamping practices relevant to collection, retention, correlation and audit; not a universal causal model.

30. **RFC 9557 — Date and Time on the Internet: Timestamps with Additional Information.** https://www.rfc-editor.org/rfc/rfc9557 — Additional timestamp metadata, including time-zone information, for Internet date/time representations.

31. **W3C PROV Constraints — Constraints of the PROV Data Model.** https://www.w3.org/TR/prov-constraints/ — Formal constraints for validating provenance descriptions and temporal consistency in PROV data.

32. **ISO 8601 revision project — ISO/CD 8601-1 — second edition under development.** https://www.iso.org/standard/90784.html — ISO catalogue entry for a committee draft intended to replace ISO 8601-1:2019; it is a draft, not a published replacement.

## Normative and technical-use warnings

- Check current edition, amendments, corrigenda, status and jurisdictional adoption before normative use.
- ISO 8601 representations and RFC 3339 timestamp syntax do not establish clock accuracy, trusted timestamping or synchronization.
- The 2026 ISO/CD 8601-1 entry is a committee draft; do not treat it as an effective replacement for ISO 8601-1:2019.
- W3C OWL-Time's 2022 page is a Candidate Recommendation Draft; the 2026 editor's draft is not a final new Recommendation.
- NTP/PTP participation does not guarantee a particular accuracy. Record the actual measured offset, drift and uncertainty.
- Logical clocks and vector clocks express ordering/causality under defined assumptions, not physical duration.
- Event sourcing and bitemporal models preserve system history but do not establish that the recorded facts are true.
- Forecasts, anomaly detections, predictive causality and counterfactuals require domain-specific evaluation and must retain limitations.
- No implementation, benchmark, local validation or physical experiment is claimed by this bibliography.
