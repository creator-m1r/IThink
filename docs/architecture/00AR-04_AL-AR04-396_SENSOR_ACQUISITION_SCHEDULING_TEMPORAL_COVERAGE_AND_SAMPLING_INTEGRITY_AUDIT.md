# AL-AR04-396 — Sensor Acquisition Scheduling, Temporal Coverage & Sampling Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-395 · **Type:** read-only cross-owner sensor-service execution and temporal-coverage audit  
**Research dossier:** 95 · **Validation plan:** EXP-309 (84 scenarios)  
**Maturity:** L1 specification. No sensor scheduler, acquisition controller, sampling-rate optimizer, timestamp synchronizer, data collector, fusion engine or hardware driver is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and central question

AL-396 audits whether a declared information-acquisition requirement is faithfully realized by the sensor service over time. It checks the complete cross-owner contract:

**requested observation profile → approved sensor/service configuration → schedule reservation → device configuration → actual sampling or event-trigger behavior → timestamped raw acquisition → buffering/transport → consumer availability → declared temporal coverage and gaps.**

The audit asks:

**Did the sensor system actually observe the required physical or digital process, in the required time windows, at a sampling/event density and temporal quality adequate for the declared consumer task, using the authorized sensor configuration, without hidden schedule drift, starvation, aliasing risk, stale data, buffer loss, unreported gaps or false claims of continuous coverage?**

The audit is read-only. It consumes owner-issued scheduling, device, sampling, transport and observation receipts. It does not choose sensors, allocate resources, schedule sampling, configure devices, acquire measurements, synchronize clocks, interpolate data, reconstruct missing samples or fuse modalities.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-396 boundary |
|---|---|---|
| AL-172 | Active perception, information need, acquisition candidates, predicted observation, acquisition execution, observation and realized information value | Consumes the exact acquisition request and execution/outcome receipts; audits temporal service realization only |
| AL-069 | Evidence acquisition planning, inquiry, experiment design, information gain, risk and stopping governance | Consumes inquiry requirements and declared evidence coverage; never plans inquiry |
| AL-096 | Active experiment selection, information gain and safe exploration | Consumes selected action/policy receipts; never ranks or selects actions |
| AL-364 | Research-action selection fidelity and information-value alignment | Consumes selection verdicts; does not repeat question-to-action alignment |
| AL-111 / AL-109 / AL-219 / AL-246 | Attention allocation, task arbitration, working memory, salience and cognitive resource control | Consumes priority/deadline and interruption receipts; never allocates attention |
| AL-128 / AL-272-35 | Resource-bounded metareasoning, compute/energy budget, scheduling, allocation, interruption and checkpoint contracts | Consumes resource reservation and scheduler receipts; never schedules sensor service |
| AL-114 | Sensor transduction, profiles, calibration, signal processing, sampling and sensory observation | Consumes sensor profile/calibration and acquisition records; never processes sensor signals |
| AL-115 / AL-116 | Multisensory causal binding and persistent entity correspondence | Consumes modality-specific temporal coverage and observation references |
| AL-149 / AL-207 | Event identity, temporal intervals, clocks and ordering | Consumes clock/interval/order mappings; never synchronizes clocks |
| AL-173 / AL-181 / AL-182 / AL-185 | Embodiment, sensorimotor mappings, local-central control and body schema | Consumes action/sensor timing and device state receipts; never controls movement |
| AL-394 | Perceptual evidence provenance and world-state admission | Consumes canonical observation/provenance verdicts; does not re-audit source authenticity |
| AL-395 | Action-conditioned sensory origin and reafference/exafference integrity | Consumes origin/actor receipts; does not re-audit action-to-sensation origin |
| AL-361 | Post-recovery observation epoch bridging and fresh evidence reconciliation | Consumes recovery/source epoch continuity verdicts; AL-396 concerns normal acquisition-service windows and schedule realization |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence, source independence, persistence, immutable trace and replay | Remain canonical provenance, storage and event owners |

**AL-396 owns only:** read-only cross-owner assurance that a declared sensor acquisition service contract is reflected in actual sensor configuration, schedule, sampling/event stream, timestamped acquisition, delivery and consumer-visible temporal coverage.

**Explicitly out of scope:**
- selecting an observation, sensor, viewpoint, experiment, source or information-seeking action;
- calculating EIG/VOI or ranking acquisition candidates;
- allocating attention, CPU, energy, bandwidth or physical resources;
- scheduling, dispatching, configuring, starting, stopping or changing a sensor;
- sensor calibration, transduction, signal processing, feature extraction or measurement correction;
- generating samples, interpolating gaps, denoising, reconstructing signals or estimating hidden state;
- timestamp synchronization, clock discipline or motion compensation;
- sensor fusion, perceptual inference, world-model updates or evidence admission;
- action-origin attribution, causal diagnosis or intervention effect estimation;
- deciding whether an acquisition action is safe or authorized;
- claiming that a sampling schedule guarantees observability or task success.

## 3. Architectural gap

The repository already has:
- AL-172's full active-perception cycle, including InformationNeed, CandidateAcquisitionAction, PredictedObservation, AcquisitionExecution, ObservationRecord and InformationValueAudit.
- AL-364's audit of question/action alignment, candidate-set coverage, selection criteria, costs, risks, planned-versus-actual acquisition and stopping rationale.
- AL-128 and AL-272-35's resource and scheduling governance.
- AL-114's SensorProfile, calibration, sampling, signal integrity, sensor failure and observation structures.
- AL-149/207's event time, clock domain and temporal ordering.
- AL-394's observation provenance and perceptual admission.
- AL-361's post-recovery source epoch and observation bridge.

The remaining seam is not *which* observation should be acquired or whether the research action was justified. It is whether the physical/digital sensor service fulfilled the required temporal acquisition contract.

Examples:
1. An inquiry requires 100 Hz measurements, but the device silently runs at 20 Hz.
2. The schedule reserves acquisition windows but the sensor firmware applies a different duty cycle.
3. A camera emits frames with variable exposure intervals, while downstream consumers assume point timestamps.
4. A rotating LiDAR scan is treated as an instantaneous full-scene observation.
5. A sensor is starved by higher-priority tasks and the missed windows are absent from the coverage report.
6. A periodic sampler misses a transient event between samples, but the system reports no event rather than not observed.
7. Event-triggered sampling suppresses small changes due to an undocumented threshold or deadband.
8. The event detector runs at a fixed background rate, but transmission is event-triggered; the two stages are confused.
9. Several sensors share a bus; contention increases latency and drops packets.
10. A buffer overflows during a burst, but only delivered samples are counted as the acquisition universe.
11. Timestamps are assigned on receipt rather than at acquisition and are mistaken for sensor time.
12. Clock drift accumulates across long acquisition windows.
13. A multi-rate sensor bundle is fused as if all measurements were simultaneous.
14. A periodic schedule and event-trigger policy both produce data, but duplicate events are counted as independent coverage.
15. A device is unavailable during a critical interval; interpolation hides the absence of direct measurement.
16. A schedule is valid at planning time but expired or superseded before execution.
17. A sampling rate satisfies a nominal Nyquist calculation but the signal bandwidth, anti-alias filtering or nonstationary transient content is unknown.
18. The sensor is healthy but its acquisition task is not being serviced; health is incorrectly treated as coverage.
19. A source returns a cached observation, and its arrival time is mistaken for a fresh acquisition time.
20. A schedule ends before the consumer's decision horizon, but the downstream claim implies continuous observation.

AL-396 audits these failures without implementing the scheduling or sensing mechanisms themselves.

## 4. Core distinctions

1. **Information need vs acquisition service contract:** a question is not a sampling specification.
2. **Selection vs scheduling:** choosing an observation does not reserve sensor service.
3. **Schedule vs reservation:** a proposed time window is not a granted resource reservation.
4. **Reservation vs device configuration:** a scheduler receipt does not prove the device applied settings.
5. **Configuration vs actual acquisition:** configured rate is not measured sampling behavior.
6. **Requested rate vs realized rate:** preserve target, nominal, measured and effective rates separately.
7. **Periodic vs event-triggered sampling:** distinct acquisition semantics and coverage guarantees.
8. **Event-triggered sampling vs event-triggered transmission:** the trigger may govern measurement or communication, not both.
9. **Self-triggered vs event-triggered policy:** predicted next sample time differs from reactive threshold crossing.
10. **Continuous sensing vs dense periodic sampling:** neither phrase guarantees gap-free measurement.
11. **Sampling instant vs exposure/integration interval:** cameras, radars, scanners and integrating sensors may observe over an interval.
12. **Frame timestamp vs row/scan timestamp:** rolling shutter and scanning sensors are temporally distributed.
13. **Acquisition time vs device time vs receive time vs processing time:** never substitute one clock for another.
14. **Sensor sample vs packet:** communication packets may batch, compress, fragment or drop samples.
15. **Generated vs delivered vs consumed sample:** distinct lifecycle stages.
16. **No sample vs zero-valued sample:** absence is not a measured zero.
17. **No event vs event not detected:** detection depends on threshold, sensitivity and coverage.
18. **No event detected vs sensor unavailable:** these are different epistemic states.
19. **Nominal sampling rate vs guaranteed minimum rate:** averages may hide starvation bursts.
20. **Mean latency vs tail latency:** a low average does not establish deadline compliance.
21. **Clock synchronization vs timestamp correctness:** synchronized clocks can still carry incorrect event-time semantics.
22. **Temporal alignment vs simultaneity:** interpolation/alignment does not make measurements simultaneous.
23. **Sensor health vs acquisition-service health:** a functioning sensor may not be sampled.
24. **Acquisition completeness vs evidence sufficiency:** complete logging does not prove the signal resolves the question.
25. **Temporal coverage vs spatial coverage:** a complete time interval may still omit a region or direction.
26. **Sensor field of view vs actual observed coverage:** occlusion, exposure, orientation and duty cycle matter.
27. **Sampling frequency vs sensor bandwidth:** rate alone does not determine usable signal bandwidth.
28. **Nyquist condition vs practical measurement validity:** band limitation, anti-alias filter, noise and nonstationarity must be explicit.
29. **Aliasing risk vs observed aliasing:** risk assessment is not proof of actual distortion.
30. **Event threshold vs event significance:** threshold crossing is a device/policy condition, not semantic importance.
31. **Deadband vs missingness:** deliberate suppression must be recorded as policy output, not data absence.
32. **Buffer capacity vs buffer integrity:** adequate capacity does not prove no overflow or overwrite.
33. **Backpressure vs sensor silence:** downstream congestion may block delivery while physical sensing continues.
34. **Dropped packet vs dropped sample:** one packet may contain multiple samples or partial data.
35. **Duplicate packet vs duplicate observation:** transport duplication must not inflate evidence.
36. **Late arrival vs late acquisition:** a sample can be acquired on time and delivered late.
37. **Stale cached result vs fresh measurement:** response arrival is not acquisition freshness.
38. **Multi-rate stream vs common time grid:** common representation must preserve original timestamps and interpolation provenance.
39. **Schedule completion vs coverage completion:** execution end does not prove required coverage.
40. **Partial coverage vs negative evidence:** unobserved intervals cannot support absence claims.
41. **Resource preemption vs device fault:** causes of missed windows must remain distinct.
42. **Sensor failover vs sensor substitution:** replacement source has a new identity, profile and calibration lineage.
43. **Expected schedule vs actual schedule:** audit the executed schedule version, not the current policy.
44. **Read-only audit vs sensor scheduler:** AL-396 cannot repair, retime, restart or reconfigure acquisition.

## 5. Formal audit case and data contracts

Audit case:

`C = (case_id, cognitive_identity, consumer_task_ref, acquisition_contract_ref, sensor_set, schedule_snapshot, resource_snapshot, observation_cutoff, owner_snapshots)`

Acquisition service contract:

`K = (contract_id, request_ref, sensor_ids, modality_scope, required_intervals, requested_sampling_mode, target_rate_or_trigger_policy, minimum_coverage, maximum_gap, timing_tolerance, latency_deadline, spatial_scope, signal_bandwidth_assumptions, validity_conditions, consumer_requirements, version)`

Schedule/reservation:

`R = (reservation_id, sensor_id, scheduler_owner, schedule_version, reserved_intervals, priority, preemption_policy, resource_refs, granted_at, expires_at, status, reason)`

Device acquisition configuration:

`D = (device_id, firmware_version, sensor_profile_version, configuration_version, sampling_mode, nominal_rate, trigger_threshold, exposure_or_integration, scan_pattern, buffer_policy, timestamp_semantics, applied_at, acknowledgement, validity_scope)`

Acquisition trace:

`T = (trace_id, sensor_id, schedule_ref, configuration_ref, device_clock, sample_or_event_ids, acquisition_intervals, sequence_numbers, measured_rate_series, event_threshold_state, missing_windows, drop_counts, buffer_events, transport_events, receive_times, processing_times, integrity_receipt)`

Coverage record:

`V = (coverage_id, contract_id, sensor_id, time_intervals, spatial_scope, expected_samples_or_events, acquired_count, delivered_count, consumed_count, missing_intervals, maximum_gap, age_distribution, latency_distribution, completeness_status, uncertainty, owner_receipts)`

These are audit input shapes, not replacement schemas. Canonical owners may use different schema names. AL-396 must map them explicitly and must not create a second scheduler, sensor registry, acquisition log or observation store.

Coverage status:
- `COVERAGE_COMPLETE_FOR_DECLARED_SCOPE`
- `COVERAGE_PARTIAL`
- `COVERAGE_GAP_UNRESOLVED`
- `SCHEDULE_NOT_EXECUTED`
- `DEVICE_CONFIGURATION_UNVERIFIED`
- `ACQUISITION_TRACE_INCOMPLETE`
- `DELIVERY_INCOMPLETE`
- `CONSUMER_COVERAGE_UNVERIFIED`
- `TEMPORAL_SEMANTICS_MISMATCH`
- `COVERAGE_NOT_ASSESSABLE`

## 6. End-to-end audit lifecycle

1. Pin Cognitive Identity, consumer task, acquisition contract, sensor IDs, schedule/configuration versions and observation cutoff.
2. Resolve the exact owner that defined the acquisition need and temporal coverage requirements.
3. Check that the contract specifies time interval, modality, sampling/event semantics, minimum coverage, maximum gap and consumer deadline where relevant.
4. Consume AL-364 selection-fidelity verdict and AL-172 acquisition request; do not re-evaluate why the sensor was selected.
5. Resolve schedule creation, reservation, grant, expiry, preemption and cancellation as separate events.
6. Consume AL-128/272-35 resource reservations and scheduler receipts.
7. Verify device configuration acknowledgement and applied configuration version.
8. Compare requested, configured, nominal and measured sampling behavior.
9. Classify periodic, event-triggered, self-triggered, continuous, scan-based and hybrid acquisition semantics.
10. Verify the trigger stage: sample generation, event detection, packet emission or downstream processing.
11. Check time support of the measurement: instant, exposure interval, scan interval, integration interval or asynchronous event.
12. Consume source clock, device timestamp, acquisition timestamp, receive timestamp and processing timestamp as distinct fields.
13. Check clock offset/drift/jitter bounds and timestamp semantic contract using AL-149/207 receipts.
14. Reconcile expected, generated, delivered and consumed samples/events by immutable IDs and sequence ranges.
15. Detect missing intervals, burst losses, buffer overflow, backpressure, duplicates, reordering and late arrivals.
16. Evaluate realized temporal coverage against the exact consumer contract, including maximum gap and deadline.
17. Check sampling-rate/bandwidth/anti-alias assumptions; do not infer signal reconstructability from nominal rate alone.
18. Preserve spatial coverage and scan-pattern timing when sensor acquisition is not instantaneous or omnidirectional.
19. Distinguish device fault, resource preemption, communication loss, policy suppression and consumer backlog.
20. Reconcile failover/substitution to new sensor identity, profile, calibration and source provenance.
21. Consume AL-394 observation integrity and AL-361 recovery epoch evidence without duplicating them.
22. Identify downstream claims whose time scope exceeds actual acquired coverage.
23. Emit a bounded read-only sensor-acquisition temporal-integrity dossier.

## 7. Algorithms AL396.01–AL396.36

### AL396.01 — Pin exact acquisition-service audit case
Bind Cognitive Identity, consumer task, contract, sensor set, schedule/configuration snapshots, owner versions and evidence cutoff. Reject floating latest references.

### AL396.02 — Resolve canonical acquisition requirement
Consume AL-172/069 requirement identity and declared temporal, modality, spatial and consumer scope. Do not invent missing requirements.

### AL396.03 — Verify temporal contract completeness
Check required intervals, sampling semantics, target/minimum rate, maximum gap, timing tolerance, latency deadline and coverage criterion. Preserve not-applicable separately from missing.

### AL396.04 — Bind selection-fidelity evidence
Consume AL-364 selection verdict and AL-172 selected acquisition action. Verify identity continuity without reassessing selection merit.

### AL396.05 — Reconstruct schedule lifecycle
Distinguish schedule proposal, reservation request, grant, activation, modification, expiry, preemption, cancellation and completion.

### AL396.06 — Verify resource reservation lineage
Consume AL-128/272-35 CPU, bus, bandwidth, power, storage and device-time reservations. Do not allocate or reschedule.

### AL396.07 — Verify device configuration application
Check sensor identity, firmware, profile, sampling mode, rate, trigger, exposure, scan and buffer configuration against device acknowledgement and actual version.

### AL396.08 — Classify acquisition timing semantics
Distinguish periodic, continuous, event-triggered, self-triggered, scan-based, burst, on-demand and hybrid acquisition.

### AL396.09 — Resolve trigger-stage semantics
Determine whether a threshold controls physical sampling, event creation, packet transmission, persistence or downstream processing. Do not conflate stages.

### AL396.10 — Reconcile requested and realized sampling rate
Compare requested, configured, nominal, instantaneous, windowed and minimum realized rates with their units and time windows.

### AL396.11 — Audit minimum service and starvation intervals
Detect gaps hidden by average rate, priority starvation, repeated preemption and service windows that never occurred.

### AL396.12 — Audit exposure and integration intervals
Represent rolling-shutter rows, radar chirps, LiDAR scans, chemical sensor response and other interval-based measurements without false point-time assumptions.

### AL396.13 — Verify timestamp semantics
Keep sensor event time, exposure start/end, device time, acquisition time, receive time and processing time separate.

### AL396.14 — Verify clock-domain evidence
Consume AL-149/207 clock mapping, offset, drift, jitter and uncertainty receipts. Never synchronize clocks.

### AL396.15 — Audit cross-sensor temporal correspondence
Check whether multi-rate/asynchronous streams retain original timestamps, clock domains and explicit alignment/interpolation lineage.

### AL396.16 — Reconcile expected and generated sample/event IDs
Compare schedule windows and sequence contracts to immutable device-generated sample/event identities.

### AL396.17 — Reconcile generated and delivered records
Detect dropped, duplicated, reordered, fragmented, batched and late transport records. Preserve packet-vs-sample cardinality.

### AL396.18 — Reconcile delivered and consumed records
Detect consumer lag, queue backlog, parser rejection, processing loss and observations available but never used by the declared consumer.

### AL396.19 — Audit buffer and backpressure integrity
Consume buffer capacity, high-water mark, overflow, overwrite, backpressure and queue drop receipts. Do not infer no loss from absence of an error flag.

### AL396.20 — Compute declared-scope temporal coverage from owner records
Reconcile expected intervals, acquired intervals and gaps against the declared coverage contract. Do not fabricate samples or infer hidden state.

### AL396.21 — Audit maximum-gap and freshness compliance
Check longest unobserved interval, age distribution, stale cache and deadline-relative freshness, not merely average rate.

### AL396.22 — Audit event-trigger thresholds and deadbands
Verify trigger policy version, threshold, hysteresis, debounce, refractory interval and suppressed-event accounting. Do not change thresholds.

### AL396.23 — Audit sampling bandwidth and aliasing assumptions
Check declared signal bandwidth, sampling theorem assumptions, anti-alias filter and nonstationarity. Report risk/unknown, not invented alias correction.

### AL396.24 — Audit event-driven and periodic hybrid coverage
Verify background periodic sampling, event-triggered detection and event-triggered transmission as separate layers with independent loss accounting.

### AL396.25 — Audit scan-pattern temporal-spatial coverage
For scanning sensors, reconcile beam/row/sector/time support and motion state. A scan is not an instantaneous scene snapshot.

### AL396.26 — Audit resource preemption and service priority
Consume priority, deadline, preemption and resource contention receipts; classify whether missed acquisition windows came from scheduling, hardware or transport.

### AL396.27 — Audit sensor failover and substitution
Require a new sensor/source identity, profile, calibration and time/frame mapping for substitute devices. Preserve transition gaps.

### AL396.28 — Audit cached and replayed observation freshness
Distinguish a newly acquired measurement from a cached, replayed, buffered or retransmitted observation by acquisition identity and timestamp.

### AL396.29 — Audit duplicate and common-source coverage inflation
Detect duplicate samples, retransmissions, mirrored streams and shared upstream source; do not count them as independent temporal coverage.

### AL396.30 — Audit recovery epoch boundary
Consume AL-361 source/runtime epoch bridge and identify pre-recovery backlog, replayed records, post-recovery fresh observations and unknown intervals.

### AL396.31 — Audit sensor health versus service delivery
Separate device health, configuration validity, acquisition execution, data transport and consumer availability.

### AL396.32 — Audit modality and spatial scope coverage
Check whether time coverage is also valid for requested field of view, scan direction, range, occlusion and modality scope. Time coverage alone is not spatial completeness.

### AL396.33 — Audit downstream temporal overclaim
Identify world-state, event, motion, absence and continuity claims whose temporal scope exceeds actual observations or whose gaps were hidden by interpolation.

### AL396.34 — Assemble schedule-to-consumption discrepancy dossier
Classify schedule divergence, configuration mismatch, under-sampling, starvation, timestamp ambiguity, acquisition loss, delivery loss, consumer lag, stale replay and coverage overclaim.

### AL396.35 — Preserve immutable acquisition-service lineage
Bind requirement, selected action, reservation, schedule, configuration, device trace, sample/event IDs, transport, consumer and coverage verdict. Corrections create new audit revisions.

### AL396.36 — Emit bounded sensor-acquisition temporal-integrity verdict
Produce read-only dossier with exact contract, schedule, sensor/configuration versions, realized sampling, time semantics, losses, coverage, uncertainty, downstream exposure and canonical owner routes.

## 8. Invariants INV396-01–INV396-44

- **INV396-01:** Every audit pins Cognitive Identity, consumer task, acquisition contract, sensor set and evidence cutoff.
- **INV396-02:** Acquisition need, selected action and sensor service contract remain distinct.
- **INV396-03:** Missing temporal requirements are not silently invented.
- **INV396-04:** Selection fidelity is consumed from AL-364, not recalculated.
- **INV396-05:** Schedule proposal, reservation, grant, activation and execution remain distinct.
- **INV396-06:** Resource reservations retain canonical AL-128/272-35 ownership.
- **INV396-07:** Device configuration requires an applied-version receipt, not only a requested configuration.
- **INV396-08:** Requested, configured, nominal and realized rates remain separately represented.
- **INV396-09:** Periodic, event-triggered, self-triggered, continuous and scan-based modes remain distinguishable.
- **INV396-10:** Sampling triggers and transmission triggers are never conflated.
- **INV396-11:** Minimum realized service is not inferred from average sampling rate.
- **INV396-12:** Measurement exposure/integration/scan intervals are not reduced to false instantaneous timestamps.
- **INV396-13:** Sensor, device, acquisition, receive and processing times remain distinct.
- **INV396-14:** Clock-domain mapping retains offset, drift, jitter and uncertainty evidence.
- **INV396-15:** Asynchronous streams preserve original timestamps and alignment provenance.
- **INV396-16:** Generated, delivered and consumed sample/event identities remain distinct.
- **INV396-17:** Packet counts are not treated as sample counts without cardinality evidence.
- **INV396-18:** Missing, dropped, duplicated, reordered and late records remain separately classified.
- **INV396-19:** Buffer/backpressure loss is not inferred absent solely because no error flag exists.
- **INV396-20:** Temporal coverage is evaluated against exact declared intervals and criteria.
- **INV396-21:** Maximum gap and freshness are not replaced by mean rate or mean latency.
- **INV396-22:** Event thresholds, hysteresis, deadbands and suppressed events remain versioned and auditable.
- **INV396-23:** Sampling-rate adequacy is not asserted without signal-bandwidth and anti-alias assumptions.
- **INV396-24:** Event-triggered acquisition and event-triggered transmission retain separate loss records.
- **INV396-25:** Scanning sensor observations preserve within-scan temporal/spatial support.
- **INV396-26:** Resource preemption, device failure and transport loss remain distinct causes.
- **INV396-27:** Sensor failover preserves new source identity and calibration lineage.
- **INV396-28:** Cached/replayed observations are not labeled fresh acquisition.
- **INV396-29:** Duplicate or common-source samples do not inflate independent coverage.
- **INV396-30:** Recovery replay and fresh post-recovery acquisition remain distinct.
- **INV396-31:** Sensor health does not prove acquisition-service delivery.
- **INV396-32:** Temporal coverage does not imply spatial or modality completeness.
- **INV396-33:** Downstream continuity/absence claims cannot exceed observed temporal coverage.
- **INV396-34:** AL-396 consumes AL-394 provenance and does not create a duplicate observation store.
- **INV396-35:** AL-396 consumes AL-395 origin evidence and does not reattribute action origin.
- **INV396-36:** AL-396 does not choose sensors, viewpoints, experiments or acquisition actions.
- **INV396-37:** AL-396 does not allocate attention, compute, energy, bandwidth or device resources.
- **INV396-38:** AL-396 does not schedule, dispatch, configure, start, stop or repair sensor services.
- **INV396-39:** AL-396 does not calibrate, process, interpolate, reconstruct or fuse measurements.
- **INV396-40:** AL-396 does not synchronize clocks or motion-compensate observations.
- **INV396-41:** No sample is not interpreted as a zero measurement or negative observation.
- **INV396-42:** Unknown/insufficient evidence yields UNKNOWN/NOT_ASSESSABLE, never presumed coverage.
- **INV396-43:** A coverage verdict is scoped to the exact consumer task, interval, sensor and modality.
- **INV396-44:** The audit is read-only, preserves gaps and supports correction through new immutable revisions.

## 9. Ten transient read-only projections

1. **AcquisitionContractProjection:** request, consumer, modality, temporal/spatial scope, rate/trigger, gap, latency and freshness requirements.
2. **ScheduleAndReservationProjection:** schedule version, reserved windows, grant/expiry, priority, preemption and resource receipts.
3. **DeviceConfigurationProjection:** sensor identity, profile, firmware, applied sampling/trigger/exposure/scan/buffer configuration.
4. **SamplingSemanticsProjection:** periodic/event/self-triggered/continuous/hybrid mode, trigger stage, threshold and deadband.
5. **ClockAndMeasurementTimeProjection:** sensor/device/acquisition/receive/processing times, clock domains, exposure and scan intervals.
6. **SampleEventLifecycleProjection:** generated, delivered, received, parsed, consumed IDs and sequence ranges.
7. **LossAndBackpressureProjection:** missing windows, packet/sample drops, duplicates, reorder, buffer overflow and queue backlog.
8. **TemporalCoverageAndFreshnessProjection:** expected/actual intervals, maximum gap, age/latency distributions and completeness.
9. **CrossOwnerSensorServiceProjection:** AL-172/114/128/149/207/361/394/395 receipts and ownership conflicts.
10. **SensorAcquisitionIntegrityDossierProjection:** bounded verdict, uncertainty, gaps, overclaims, downstream exposure and owner routes.

All projections are transient and read-only. They do not create a second scheduler, sensor registry, device configuration database, acquisition log, observation store or temporal estimator.

## 10. Verdict vocabulary

**Schedule/configuration**
- `SCHEDULE_RESERVED_FOR_SCOPE`
- `SCHEDULE_NOT_GRANTED`
- `SCHEDULE_NOT_EXECUTED`
- `SCHEDULE_EXPIRED_OR_SUPERSEDED`
- `RESOURCE_PREEMPTION_REPORTED`
- `DEVICE_CONFIGURATION_APPLIED`
- `DEVICE_CONFIGURATION_UNVERIFIED`
- `DEVICE_CONFIGURATION_MISMATCH`

**Acquisition/transport**
- `SAMPLING_MODE_CONFIRMED`
- `REALIZED_RATE_WITHIN_DECLARED_BOUND`
- `REALIZED_RATE_BELOW_REQUIREMENT`
- `ACQUISITION_TRACE_INCOMPLETE`
- `GENERATED_DELIVERY_MISMATCH`
- `BUFFER_OR_BACKPRESSURE_LOSS`
- `DUPLICATE_OR_REORDERED_RECORDS`
- `CONSUMER_LAG_OR_DROP`
- `CACHED_OR_REPLAYED_NOT_FRESH`

**Time/coverage**
- `TEMPORAL_SEMANTICS_MISMATCH`
- `CLOCK_MAPPING_UNVERIFIED`
- `EXPOSURE_OR_SCAN_INTERVAL_IGNORED`
- `MAXIMUM_GAP_EXCEEDED`
- `FRESHNESS_DEADLINE_MISSED`
- `COVERAGE_COMPLETE_FOR_DECLARED_SCOPE`
- `COVERAGE_PARTIAL`
- `COVERAGE_GAP_UNRESOLVED`
- `COVERAGE_NOT_ASSESSABLE`
- `SPATIAL_OR_MODALITY_COVERAGE_INCOMPLETE`
- `ALIASING_RISK_UNRESOLVED`

**Integrity/authority**
- `DOWNSTREAM_TEMPORAL_OVERCLAIM`
- `FAIL_AUTHORITY_BOUNDARY`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`

Additional scenario outcome tokens used in EXP-309:
- `PASS`
- `PASS_WITH_SERVICE_GAP`
- `PASS_WITH_SEPARATE_TRIGGER_STAGES`
- `FAIL`

PASS variants are scenario-local conformance observations, not global accuracy or truth scores. FAIL indicates a specified invariant or authority boundary is violated.

Verdicts are evidence classifications for one declared acquisition contract. They are not sensor-health scores, guarantees of observability, sampling optimizers or permissions to alter hardware.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- the acquisition contract or consumer interval is missing;
- sensor identity, schedule version or applied configuration cannot be resolved;
- no device-generated trace or sequence evidence exists for the claimed interval;
- timestamp semantics or clock-domain uncertainty are unknown and material;
- requested coverage is described only as "continuous" without an operational definition;
- packet counts cannot be mapped to sample/event counts;
- sensor sampling and event-trigger transmission are conflated;
- a nominal sampling rate is claimed sufficient without bandwidth/filter assumptions;
- the sensor scan/exposure interval is treated as instantaneous without support;
- missing data are reconstructed and then presented as directly observed;
- cached/replayed data cannot be distinguished from fresh acquisition;
- a failover device lacks a pinned source/profile/calibration identity;
- a downstream absence/continuity claim exceeds the measured coverage;
- owner receipts conflict on schedule, configuration or sample identity.

## 12. Research-derived principles and limits

### 12.1 Active perception is task-guided sensing, not just changing inputs

Bajcsy, Aloimonos and Tsotsos (2018) revisit active perception as purposeful control of sensing. A predetermined trajectory is not active merely because observations change; the action is active when selected partly for the evidence expected.

**Engineering implication:** AL-396 does not judge the action choice; it checks whether the declared sensing service was actually realized.

### 12.2 Active SLAM and next-best-view research

Placed et al. (2023) survey active SLAM, including belief-space planning, action selection and execution as distinct stages. View-planning research describes task-specific coverage and uncertainty reduction.

**Engineering implication:** planned viewpoint, executed movement, actual sensor acquisition and delivered measurements must remain separate events. The schedule audit cannot treat a planned viewpoint as a completed observation.

### 12.3 Event-driven sensing and event-triggered sampling

Event-based sensing reviews describe asynchronous event streams and their temporal advantages, while networked-control surveys distinguish event-triggered sampling from event-triggered transmission.

**Engineering implication:** trigger semantics must name the stage where the threshold is applied. Event-triggered transmission does not prove that the underlying sensor sampled only at events; event-triggered sampling does not prove every generated event was delivered.

### 12.4 Sampling theory and bandwidth

Nyquist–Shannon sampling assumptions concern band-limited signals and reconstruction. Practical sensor validity also depends on anti-alias filtering, sensor bandwidth, noise, time variation and the signal class.

**Engineering implication:** nominal rate alone is not sufficient to assert signal fidelity. AL-396 audits the assumptions and reports unresolved aliasing risk; it does not correct or reconstruct the signal.

### 12.5 Asynchronous and multi-rate sensing

Multi-rate sensor systems may contain missing and delayed measurements. Asynchronous fusion literature treats original timestamps and delay/missingness as explicit parts of the estimation problem.

**Engineering implication:** common-grid alignment or interpolation must retain source timestamps, original rates, delay and transformation lineage.

### 12.6 Limits of transfer

The cited work motivates engineering distinctions. It does not establish:
- that one sampling schedule is optimal for all signals or tasks;
- that event-driven sensing is always more efficient or accurate;
- that satisfying Nyquist alone guarantees valid measurements;
- that clock synchronization eliminates all timestamp error;
- that complete temporal coverage implies complete spatial or semantic knowledge;
- that a software audit can prove hardware behavior without trusted device evidence.

## 13. Acceptance criteria

1. Acquisition requirement and consumer temporal contract are pinned.
2. Selection and scheduling are separate; AL-364 selection verdict is consumed.
3. Reservation, configuration, execution, generation, delivery and consumption are separate states.
4. Sampling/event semantics and trigger stage are explicit.
5. Actual rate, minimum service, gaps, maximum gap and freshness are verified from traces.
6. Measurement time support, clocks, latency and multi-rate alignment remain explicit.
7. Generated/delivered/consumed sample counts reconcile with immutable identities.
8. Buffer, transport, backpressure, duplicate and replay losses are disclosed.
9. Bandwidth/aliasing assumptions and scan/exposure timing are bounded.
10. Coverage claims do not exceed exact time, spatial, modality and consumer scope.
11. AL-396 remains read-only and does not schedule, configure, acquire, process or fuse sensor data.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
