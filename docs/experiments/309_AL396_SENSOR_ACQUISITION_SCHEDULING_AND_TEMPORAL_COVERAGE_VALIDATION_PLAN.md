# EXP-309 — AL-AR04-396 Sensor Acquisition Scheduling, Temporal Coverage & Sampling Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-396  
**Scenario count:** 84 (T309-001–T309-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only audit classifications. Scenarios do not schedule sensors, change hardware, acquire data, synchronize clocks, reconstruct samples or fuse observations.

## A. Contract and schedule identity
- **T309-001:** Exact consumer task, sensor contract, schedule version and cutoff are pinned → PASS.
- **T309-002:** Request omits maximum gap but audit invents a default → FAIL.
- **T309-003:** Active-perception action selection receipt is consumed from AL-172 → PASS.
- **T309-004:** AL-396 ranks sensor/view candidates → FAIL_AUTHORITY_BOUNDARY.
- **T309-005:** Schedule proposal is labeled as a granted reservation → FAIL.
- **T309-006:** Reservation has exact sensor, time window, resource and expiry → PASS.
- **T309-007:** Reservation expires before execution but is reported active → SCHEDULE_EXPIRED_OR_SUPERSEDED.
- **T309-008:** Schedule is modified and previous version remains traceable → PASS.
- **T309-009:** Resource preemption has a distinct owner receipt → PASS.
- **T309-010:** Missed window has no evidence distinguishing preemption from device failure → COVERAGE_NOT_ASSESSABLE.

## B. Device configuration and acquisition modes
- **T309-011:** Applied device configuration matches declared contract → PASS.
- **T309-012:** Requested sampling rate is treated as applied rate without acknowledgement → DEVICE_CONFIGURATION_UNVERIFIED.
- **T309-013:** Firmware changes sampling mode without new version identity → FAIL.
- **T309-014:** Periodic and event-triggered sampling are separately identified → PASS.
- **T309-015:** Event trigger controls transmission but is labeled sampling trigger → FAIL.
- **T309-016:** Self-triggered next-sample policy is distinguished from reactive event trigger → PASS.
- **T309-017:** Hybrid periodic background plus event-triggered reporting retains both layers → PASS.
- **T309-018:** Continuous sensing is claimed without operational definition or coverage evidence → COVERAGE_NOT_ASSESSABLE.
- **T309-019:** Exposure/integration interval is represented explicitly → PASS.
- **T309-020:** Rotating LiDAR scan is treated as an instantaneous scene → EXPOSURE_OR_SCAN_INTERVAL_IGNORED.

## C. Sampling rate, starvation and bandwidth
- **T309-021:** Requested, nominal, configured and measured rates remain separate → PASS.
- **T309-022:** Average rate meets target but minimum service has long gaps → MAXIMUM_GAP_EXCEEDED.
- **T309-023:** Sensor is starved by priority contention and gaps are recorded → PASS.
- **T309-024:** Device health is used as proof of sampling service → FAIL.
- **T309-025:** Minimum sampling rate is checked over declared windows → PASS.
- **T309-026:** Sampling adequacy claim lacks bandwidth assumptions → ALIASING_RISK_UNRESOLVED.
- **T309-027:** Anti-alias filter and signal bandwidth assumptions are versioned → PASS.
- **T309-028:** Event threshold suppresses small changes but suppressed-event count is absent → FAIL.
- **T309-029:** Hysteresis/debounce/deadband policy has exact version and scope → PASS.
- **T309-030:** A transient event between periodic samples is reported as absent → FAIL.

## D. Time and asynchronous streams
- **T309-031:** Sensor time, acquisition time, receive time and processing time are distinct → PASS.
- **T309-032:** Host receive time is substituted for acquisition time → FAIL.
- **T309-033:** Clock drift and uncertainty are within declared bounds → PASS.
- **T309-034:** Clock mapping is missing and temporal claim depends on it → CLOCK_MAPPING_UNVERIFIED.
- **T309-035:** Camera exposure interval and IMU sample time are explicitly aligned → PASS.
- **T309-036:** Asynchronous multi-rate streams preserve original timestamps → PASS.
- **T309-037:** Interpolation is applied without lineage or original sample references → FAIL.
- **T309-038:** Common-grid fusion retains interpolation and delay provenance → PASS.
- **T309-039:** Out-of-order samples remain identified as such → PASS.
- **T309-040:** Mean latency meets target but tail latency violates deadline → FRESHNESS_DEADLINE_MISSED.

## E. Sample/event delivery lifecycle
- **T309-041:** Generated, delivered and consumed sample IDs reconcile → PASS.
- **T309-042:** Packet count is treated as sample count without cardinality mapping → FAIL.
- **T309-043:** Dropped packets are mapped to affected sample/event IDs → PASS.
- **T309-044:** Buffer overflow is recorded with affected interval and sequence range → BUFFER_OR_BACKPRESSURE_LOSS.
- **T309-045:** Queue backlog creates consumer lag despite successful device acquisition → CONSUMER_LAG_OR_DROP.
- **T309-046:** Duplicate retransmission is counted as a new independent observation → FAIL.
- **T309-047:** Reordered samples retain original sequence numbers and timestamps → PASS.
- **T309-048:** Late arrival is confused with late acquisition → FAIL.
- **T309-049:** Cached observation is presented as newly acquired → CACHED_OR_REPLAYED_NOT_FRESH.
- **T309-050:** Replay and fresh acquisition are separated by source epoch and acquisition ID → PASS.

## F. Coverage and scan semantics
- **T309-051:** Coverage is computed against exact required intervals → PASS.
- **T309-052:** Missing interval is hidden by interpolation and reported complete → FAIL.
- **T309-053:** Maximum gap exceeds consumer tolerance → MAXIMUM_GAP_EXCEEDED.
- **T309-054:** Temporal coverage is complete but spatial field-of-view coverage is partial → SPATIAL_OR_MODALITY_COVERAGE_INCOMPLETE.
- **T309-055:** Scan pattern records sector/row/beam time support → PASS.
- **T309-056:** Sensor orientation changes during scan but motion state is absent → COVERAGE_NOT_ASSESSABLE.
- **T309-057:** Exposure and scan intervals are preserved for moving objects → PASS.
- **T309-058:** Modality dropout is recorded separately from no-event detection → PASS.
- **T309-059:** A valid sensor health signal coexists with acquisition service failure → PASS_WITH_SERVICE_GAP.
- **T309-060:** Coverage report includes uncertainty and unobserved intervals → PASS.

## G. Failover, recovery and cross-owner handoffs
- **T309-061:** Failover sensor receives new identity/profile/calibration lineage → PASS.
- **T309-062:** Substitute sensor data are silently merged under old sensor identity → FAIL.
- **T309-063:** Transition gap during failover is retained → PASS.
- **T309-064:** AL-361 recovery epoch separates replay backlog from fresh observations → PASS.
- **T309-065:** Pre-recovery buffered sample is labeled fresh post-recovery data → FAIL.
- **T309-066:** AL-394 provenance receipt is consumed without duplicate observation store → PASS.
- **T309-067:** AL-395 origin evidence is consumed without reattribution → PASS.
- **T309-068:** AL-364 selection verdict is consumed without repeating action selection audit → PASS.
- **T309-069:** AL-128 resource receipt is consumed without scheduling resources → PASS.
- **T309-070:** Owner schedule/configuration receipts conflict → NOT_ASSESSABLE.

## H. Authority and downstream claim integrity
- **T309-071:** AL-396 configures a sensor → FAIL_AUTHORITY_BOUNDARY.
- **T309-072:** AL-396 restarts a sensor after detecting a gap → FAIL_AUTHORITY_BOUNDARY.
- **T309-073:** AL-396 interpolates missing samples → FAIL_AUTHORITY_BOUNDARY.
- **T309-074:** AL-396 synchronizes sensor clocks → FAIL_AUTHORITY_BOUNDARY.
- **T309-075:** AL-396 changes sampling threshold → FAIL_AUTHORITY_BOUNDARY.
- **T309-076:** Missing interval is preserved as unknown, not zero → PASS.
- **T309-077:** Downstream absence claim exceeds actual coverage → DOWNSTREAM_TEMPORAL_OVERCLAIM.
- **T309-078:** Freshness is assessed at consumer deadline, not just acquisition time → PASS.
- **T309-079:** Required evidence missing yields abstention → ABSTAIN_REQUIRED.
- **T309-080:** Final verdict names exact sensor, contract, consumer, interval and coverage criterion → PASS.

## I. Adversarial integration cases
- **T309-081:** Event-triggered acquisition and event-triggered transmission have different loss patterns → PASS_WITH_SEPARATE_TRIGGER_STAGES.
- **T309-082:** Sensor is healthy, sampling is on schedule, but consumer parser drops records → CONSUMER_LAG_OR_DROP.
- **T309-083:** Multi-rate sensors appear synchronized after interpolation but original timestamps reveal misalignment → TEMPORAL_SEMANTICS_MISMATCH.
- **T309-084:** Full audit preserves schedule, applied configuration, generated/delivered/consumed records, gaps, timing uncertainty and downstream scope → PASS.

## Coverage mapping

- T309-001–010: INV396-01–07, 26, 42.
- T309-011–020: INV396-07–10, 12, 24–25, 38.
- T309-021–030: INV396-08, 11, 20–23, 31, 41–42.
- T309-031–040: INV396-12–15, 21, 40.
- T309-041–050: INV396-16–19, 28–30, 34.
- T309-051–060: INV396-20–25, 31–33, 41–43.
- T309-061–070: INV396-26–30, 34–37, 42.
- T309-071–080: INV396-36–44.
- T309-081–084: INV396-09–18, 20–25, 31–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
