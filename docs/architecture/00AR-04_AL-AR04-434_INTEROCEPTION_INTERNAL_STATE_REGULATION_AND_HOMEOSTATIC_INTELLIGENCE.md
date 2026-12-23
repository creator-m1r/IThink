# AL-AR04-434 — Interoception, Internal State Regulation & Homeostatic Intelligence

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-433 · **Research dossier:** 133 · **Validation plan:** EXP-347 (96 authored scenarios)  
**Maturity:** L1 specification only. No production telemetry collector, resource scheduler, thermal controller or self-regulation runtime is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-434 specifies the ability of IThink to observe, estimate, explain and regulate its own computational and infrastructure state. The system must understand not only the external world and its embodied interfaces, but also the internal conditions under which it reasons: compute availability, memory pressure, storage capacity, communication latency, energy, temperature, queues, deadlines, faults and recovery headroom.

“Homeostasis” here is an engineering metaphor for bounded internal-state regulation. It does not assert biological metabolism, consciousness, subjective experience or self-preservation as an independent goal. The system's operating objectives and safety boundaries remain externally governed.

## 2. Scope and ownership

AL-434 covers internal telemetry, state estimation, baselines, pressure detection, workload accounting, resource budgets, admission control, arbitration, interruption, memory/storage tiering, energy/thermal estimation, heterogeneous compute placement, graceful degradation, stability, recovery and policy evaluation.

- AL-419 owns working memory, attention allocation and active cognitive context.
- AL-420 owns cognitive orchestration and task dispatch.
- AL-434 supplies resource observability, budgets, pressure constraints and allocation proposals.
- AL-416 owns plan resource reasoning and CAN/MAY/SHOULD action authorization.
- AL-417 verifies observed execution outcomes.
- AL-421 assesses evidence quality.
- AL-422 governs capability learning.
- AL-413 governs durable knowledge and policy promotion.
- AL-386 retains operational risk authority.
- OS/kernel/hardware protective controls remain independent and cannot be overridden by cognitive policy.

## 3. Internal-state model

Represent a versioned resource topology with compute devices, CPU/GPU/NPU, memory tiers, storage, network, power domains, cooling paths, sensors, shared buses and failure domains. Every resource has identity, units, capacity, current reservation, allocation, measured use, estimated headroom, ownership, configuration and validity.

Keep four value classes distinct:
1. **Measured:** directly reported by a named source at a recorded time.
2. **Estimated:** inferred from measurements and a declared model.
3. **Predicted:** future state under explicit assumptions and horizon.
4. **Unknown:** unavailable, stale, invalid or insufficiently supported.

Missing telemetry never means healthy. Utilization is not synonymous with pressure: a cache can use memory without impairing a workload, while a lower utilization can still conceal latency or queue pressure. Interpret metrics in context and preserve the metric's semantics.

## 4. Resource dimensions

- Compute: CPU/GPU/NPU utilization, queueing, throttling, scheduling delay and effective throughput.
- Memory: capacity, resident/working set, allocation failures, pressure/stalls, swap/page activity and memory locality.
- Storage: capacity, inodes, I/O latency, queue depth, durability, write amplification and temporary artifacts.
- Network: bandwidth, latency, jitter, retries, packet loss, synchronization and external service availability.
- Energy/power: instantaneous power, energy over interval, shared rails, battery/UPS reserve and conversion losses.
- Thermal: component temperatures, gradients, thermal inertia, cooling state, throttling and sensor quality.
- Process/system: process/thread counts, file descriptors, health, crashes, deadlocks and restart state.
- Time: queueing delay, deadlines, service-level objectives, execution duration and time-to-exhaustion.

## 5. Workload accounting and resource contracts

Each task declares its resource vector, expected and peak demand, duration, deadline, checkpointability, interruption safety, dependencies, minimum viable allocation and quality constraints. Attribution separates reasoning, retrieval, learning, perception, simulation, communication, background jobs and infrastructure overhead. Unattributed residuals remain visible.

Budgets distinguish total capacity, allocatable capacity, reservations, safety/recovery reserves and uncertainty margins. Admission control may reject, defer, split or degrade a task. Priority does not imply access permission. Fairness and starvation are monitored; no background workload may starve designated safety, monitoring, audit or recovery functions.

## 6. Homeostatic feedback

A regulation cycle:
1. ingest telemetry and verify source/freshness;
2. estimate internal state and uncertainty;
3. compare against versioned, configuration-specific envelopes;
4. classify pressure by dimension and severity;
5. forecast demand, deadline risk and time-to-exhaustion;
6. identify competing explanations and affected tasks;
7. construct bounded candidate interventions;
8. evaluate task quality, fairness, safety reserve and reversibility;
9. request required approvals and execute only within delegated authority;
10. observe actual effects;
11. compare expected and observed response;
12. retain the episode and propose governed policy updates.

Use hysteresis, dwell time, rate limits, cooldown and bounded retry to prevent oscillation. Every feedback controller has explicit termination and fallback behavior. No unbounded recovery loop is permitted.

## 7. Memory, context and storage regulation

AL-434 manages resource pressure and tier constraints, not semantic ownership of knowledge. AL-419 determines active working-memory and attention context; AL-413 governs durable knowledge. Cache, summary, compressed representation, checkpoint and authoritative source record are distinct. Eviction or compaction must preserve required provenance and reconstruction paths. Deletion obeys retention, ownership and policy constraints.

## 8. Energy, thermal and heterogeneous compute

Energy optimization is multi-objective: energy, latency, throughput, quality, availability, memory locality, transfer cost and deadlines. Hardware nominal specifications are not live measurements. Thermal conditions are component-specific and depend on sensor validity, cooling and workload history.

Device placement considers compute capability, memory capacity, data transfer, synchronization, precision requirements, availability and measured performance. Reduced precision, batching, lower sampling rate or reduced model fidelity require an explicit quality impact statement and task acceptance criteria. Resource saving cannot consume protected reserves or violate safety and quality constraints.

ITU-T L.1802 (07/2026) identifies energy-saving strategies for deep-learning computing across compute hardware, storage, networking, cooling and power infrastructure; its recommendations inform the energy-aware scheduling discussion but do not dictate a universal policy for IThink.

## 9. Degradation, fault isolation and recovery

Degradation modes are named, scoped and reversible where possible. Each mode states which capabilities, quality, freshness, throughput and coverage are reduced. Distinguish workload surge, resource contention, software leak, device fault, telemetry failure, infrastructure outage, thermal throttling and configuration drift.

Checkpoint integrity must be verified before resume. Restart does not imply restoration of volatile state. Recovery has retry limits, deadlines, escalation and a stable fallback. Critical monitoring, audit, safety and recovery paths have protected capacity.

## 10. Governance and safety boundary

Resource allocation can schedule only already permitted work. Resource availability does not grant access to a device, file, service, network or physical actuator. Resource shortage does not authorize arbitrary deletion, credential use, external shutdown or policy mutation. Any operationally consequential intervention follows designated authority and AL-386 risk boundaries. Durable policy changes pass AL-421 assessment and AL-413 governance.

## 11. Algorithms AL434.01–AL434.36

### AL434.01 — Internal-state observability contract
Declare which internal variables are observable, their sources, update rates, access scope, expected latency, quality limits and blind spots.

### AL434.02 — Resource inventory and topology
Represent compute devices, CPU/GPU/NPU, memory tiers, storage, network links, power domains, cooling paths and shared-resource dependencies.

### AL434.03 — Resource capacity and reservation model
Record total, usable, reserved, allocatable and safety-reserved capacity for each resource, including units and configuration provenance.

### AL434.04 — Interoceptive telemetry ingestion
Collect timestamped internal measurements such as CPU/GPU load, memory pressure, queue depth, storage pressure, temperature, power and process health.

### AL434.05 — Telemetry quality and freshness assessment
Assess source identity, calibration, sampling interval, timestamp, missingness, uncertainty, stale readings, outliers and correlated measurements.

### AL434.06 — Internal state estimation
Estimate current system state from telemetry and known workload context; separate measured, derived, predicted and unknown variables.

### AL434.07 — Baseline and operating-envelope learning
Maintain workload- and hardware-specific baselines, safe operating envelopes, expected variation and evidence-backed thresholds.

### AL434.08 — Homeostatic deviation detection
Detect sustained or rapidly worsening deviations from declared operating envelopes without confusing transient spikes with persistent instability.

### AL434.09 — Resource pressure classification
Classify compute, memory, storage, network, thermal, power, process and deadline pressure independently and in combination.

### AL434.10 — Demand forecasting and exhaustion prediction
Forecast resource demand and time-to-exhaustion with horizon, uncertainty, assumptions and alternative workload scenarios.

### AL434.11 — Cognitive workload accounting
Attribute resource use to reasoning tasks, memory retrieval, learning, perception, simulation, communication, background work and system overhead.

### AL434.12 — Task resource contracts
Require each cognitive task to declare expected resource vector, peak, duration, deadline, checkpointability, interruption safety and minimum viable allocation.

### AL434.13 — Resource budget construction
Build task and system budgets with explicit reservations, headroom, uncertainty margins, safety reserves and time windows.

### AL434.14 — Priority and criticality classification
Classify tasks by declared purpose, consequence, deadline, dependency, interruptibility and approved criticality; never infer authority from priority.

### AL434.15 — Resource allocation and arbitration
Allocate bounded resources among tasks using declared constraints, fairness, urgency, value, dependency and reserve protection.

### AL434.16 — Admission control and overload rejection
Reject, defer, degrade or split work when its resource contract cannot fit without violating reserves or existing commitments.

### AL434.17 — Preemption, pause and cooperative yield
Select safe interruption points, request cooperative yield, checkpoint eligible work and preserve state when resource pressure requires preemption.

### AL434.18 — Working-set and memory-tier management
Manage hot, warm, cold and durable knowledge tiers; preserve provenance and retrieval contracts while moving data between tiers.

### AL434.19 — Cache and context retention policy
Retain, compress, evict or reconstruct derived context according to reuse, reconstruction cost, source durability and task relevance.

### AL434.20 — Storage and write-amplification management
Track capacity, I/O latency, queue depth, durability, write amplification, temporary artifacts and cleanup obligations.

### AL434.21 — Network and communication budget
Account for bandwidth, latency, retries, message size, synchronization and external service availability as finite resources.

### AL434.22 — Energy and power-state estimation
Estimate energy use and power headroom across compute, memory, storage, network and cooling domains, with measurement uncertainty.

### AL434.23 — Thermal state and cooling assessment
Track component temperatures, gradients, thermal inertia, cooling state, throttling and sensor validity against hardware-specific envelopes.

### AL434.24 — Compute-device placement and heterogeneity
Select CPU/GPU/NPU/device placement using capability, memory locality, transfer overhead, precision, availability and measured performance.

### AL434.25 — Energy-aware scheduling and batching
Choose scheduling, batching, precision and execution placement that meet task constraints while accounting for energy and latency trade-offs.

### AL434.26 — Degradation-mode selection
Select explicit reduced-capability modes that preserve required functions and disclose lost quality, throughput, freshness or coverage.

### AL434.27 — Deadline and service-level regulation
Monitor deadlines, response-time budgets, queueing delay and service objectives; renegotiate or report infeasibility rather than hide misses.

### AL434.28 — Stability and oscillation prevention
Use hysteresis, dwell times, rate limits and bounded feedback to prevent repeated reallocations, thermal oscillation and resource thrashing.

### AL434.29 — Recovery, restart and checkpoint coordination
Coordinate checkpoint, graceful shutdown, restart, replay and recovery while preserving consistency and provenance.

### AL434.30 — Internal fault isolation and diagnosis
Distinguish hardware fault, telemetry fault, software leak, workload surge, contention, configuration drift and external infrastructure failure.

### AL434.31 — Reserve protection and critical-process continuity
Protect explicitly reserved resources for kernel, safety, monitoring, recovery, audit and designated critical functions.

### AL434.32 — Interoceptive memory and trend history
Store state episodes, baselines, deviations, allocations, decisions, recovery actions and outcomes with time and configuration provenance.

### AL434.33 — Homeostatic policy evaluation and revision
Evaluate regulation policies against stability, task quality, fairness, energy, latency and safety; submit changes through governance.

### AL434.34 — Internal-state explanation and status reporting
Explain measured and estimated internal state, active constraints, resource commitments, risks, unknowns, degraded modes and expected recovery.

### AL434.35 — Cross-system resource coordination
Coordinate shared resources across agents or machines using leases, quotas, contention visibility, failure domains and explicit ownership.

### AL434.36 — Governed self-regulation and integration
Integrate regulation proposals with AL-420 orchestration, AL-416 planning, AL-421 quality, AL-422 learning, AL-413 governance and AL-386 risk authority.

## 12. Invariants INV434-01–INV434-62

1. **INV434-01:** Internal-state telemetry is distinct from an interpretation of that telemetry.
2. **INV434-02:** Every measurement has source identity, units, timestamp and quality metadata.
3. **INV434-03:** Measured, estimated, predicted and unknown resource values remain distinct.
4. **INV434-04:** Stale telemetry cannot be treated as current state.
5. **INV434-05:** Missing telemetry is not evidence that a resource is healthy.
6. **INV434-06:** Resource capacity, reservation and currently available headroom are distinct.
7. **INV434-07:** Safety and recovery reserves are explicit and cannot be silently consumed.
8. **INV434-08:** Resource units and aggregation semantics are declared.
9. **INV434-09:** Shared-resource contention is represented rather than double-counted as independent capacity.
10. **INV434-10:** Baseline is scoped to hardware, configuration and workload class.
11. **INV434-11:** Transient spikes and sustained pressure are distinguished.
12. **INV434-12:** Thresholds are evidence-backed, versioned and hardware-specific.
13. **INV434-13:** Pressure classification preserves separate resource dimensions.
14. **INV434-14:** Time-to-exhaustion is a forecast with uncertainty, not a fact.
15. **INV434-15:** Forecast horizon and workload assumptions are explicit.
16. **INV434-16:** Resource usage attribution includes system overhead and unattributed residuals.
17. **INV434-17:** Task contracts declare resource demand and interruption properties.
18. **INV434-18:** Unknown task demand is represented as uncertainty, not zero demand.
19. **INV434-19:** Priority does not grant authorization or permission.
20. **INV434-20:** Criticality classification requires an explicit policy source.
21. **INV434-21:** Resource allocation preserves reservations and hard constraints.
22. **INV434-22:** Admission control may reject work when safe capacity is insufficient.
23. **INV434-23:** Deferral is distinct from cancellation.
24. **INV434-24:** Preemption is distinct from task failure or completion.
25. **INV434-25:** Non-checkpointable work is not interrupted as if it were safely resumable.
26. **INV434-26:** Checkpoint integrity and provenance are verified before recovery relies on it.
27. **INV434-27:** Context eviction does not delete authoritative source records.
28. **INV434-28:** Compression preserves a link to the original uncompressed evidence where required.
29. **INV434-29:** Cache contents are not treated as authoritative durable knowledge.
30. **INV434-30:** Storage cleanup respects ownership, retention and legal/policy constraints.
31. **INV434-31:** Network capacity and service availability are not assumed constant.
32. **INV434-32:** Energy estimates preserve measurement and conversion uncertainty.
33. **INV434-33:** Thermal state includes sensor validity and component-specific limits.
34. **INV434-34:** Nominal device specifications are not treated as current operating measurements.
35. **INV434-35:** Device placement accounts for transfer, synchronization and memory locality costs.
36. **INV434-36:** Energy optimization cannot violate deadlines, quality constraints or safety reserves.
37. **INV434-37:** Reduced-capability modes disclose their functional and quality limitations.
38. **INV434-38:** Deadline misses are reported rather than silently reclassified as success.
39. **INV434-39:** Feedback policies use hysteresis or equivalent safeguards against oscillation.
40. **INV434-40:** Resource regulation is bounded and has explicit stopping conditions.
41. **INV434-41:** Recovery does not assume that restart restores lost state.
42. **INV434-42:** Fault diagnosis preserves competing explanations and evidence.
43. **INV434-43:** One sensor reading does not automatically establish a hardware fault.
44. **INV434-44:** Critical monitoring and recovery paths cannot be starved by ordinary workloads.
45. **INV434-45:** Internal state history preserves configuration and policy versions.
46. **INV434-46:** Policy evaluation distinguishes correlation from causal impact.
47. **INV434-47:** Policy changes create new versions and retain prior decision history.
48. **INV434-48:** Self-regulation cannot rewrite its own authority or safety policy.
49. **INV434-49:** Cross-machine capacity is scoped to lease, health and network reachability.
50. **INV434-50:** Resource lease expiry and ownership conflicts are explicit.
51. **INV434-51:** AL-419 owns working-memory attention context; AL-434 owns resource pressure and allocation constraints.
52. **INV434-52:** AL-420 owns cognitive orchestration; AL-434 supplies budgets and admissibility.
53. **INV434-53:** AL-416 owns plan resource reasoning and action authorization.
54. **INV434-54:** AL-417 owns observed execution outcome, not predicted resource completion.
55. **INV434-55:** AL-421 assesses evidence quality for internal-state claims.
56. **INV434-56:** AL-422 governs learned capabilities, not immediate resource authority.
57. **INV434-57:** AL-413 governs durable knowledge and policy promotion.
58. **INV434-58:** AL-386 retains operational risk authority.
59. **INV434-59:** Resource availability does not imply permission to access a device or service.
60. **INV434-60:** Resource exhaustion risk does not authorize arbitrary deletion or external action.
61. **INV434-61:** Emergency protective behavior follows separately approved system policy.
62. **INV434-62:** Homeostatic regulation does not imply biological metabolism or consciousness.
63. **INV434-63:** All resource-control actions are auditable and reversible where technically possible.

## 13. Transient read-only projections

- **`InternalStateSnapshotProjection`** — Measured/estimated state, telemetry age, uncertainty, configuration and blind spots.
- **`ResourceCapacityProjection`** — Capacity, reservation, allocation, headroom, units and resource ownership.
- **`PressureAndRiskProjection`** — Pressure dimensions, trend, thresholds, time-to-exhaustion and confidence.
- **`CognitiveWorkloadProjection`** — Task-attributed CPU/GPU/memory/storage/network/energy use and residual overhead.
- **`TaskResourceContractProjection`** — Demand vector, peak, duration, deadline, checkpointability and minimum viable allocation.
- **`AllocationAndReservationProjection`** — Task allocations, quotas, leases, reserves, contention and arbitration decisions.
- **`MemoryTierProjection`** — Working set, cache, hot/warm/cold/durable tiers, provenance and reconstruction costs.
- **`EnergyThermalProjection`** — Power, energy, temperatures, cooling state, throttling and hardware limits.
- **`DegradationRecoveryProjection`** — Active reduced modes, preemptions, checkpoints, faults, recovery steps and unresolved risks.
- **`HomeostasisGovernanceProjection`** — Policy versions, evaluations, approvals, audit records and promotion status.

## 14. Verdict vocabulary

- `PASS`
- `TELEMETRY_STALE`
- `MISSING_AS_HEALTHY`
- `ESTIMATE_AS_MEASUREMENT`
- `METRIC_SEMANTICS_COLLAPSED`
- `SINGLE_SAMPLE_FAULT`
- `CORRELATED_AS_INDEPENDENT`
- `OVERHEAD_OMITTED`
- `FORECAST_UNSCOPED`
- `USAGE_AS_PRESSURE`
- `QUEUE_PRESSURE_IGNORED`
- `THROTTLING_UNMODELED`
- `LATENCY_AS_BANDWIDTH`
- `BASELINE_SCOPE_MISMATCH`
- `UNKNOWN_AS_ZERO`
- `RESERVE_BREACH`
- `PRIORITY_AS_PERMISSION`
- `HARD_LIMIT_AS_PREFERENCE`
- `RESERVATION_STOLEN`
- `LEASE_STALE`
- `UNSAFE_PREEMPTION`
- `DEFERRAL_AS_CANCEL`
- `PROVENANCE_DELETED`
- `CACHE_AS_DURABLE`
- `RETENTION_VIOLATION`
- `IO_STORM_IGNORED`
- `CHECKPOINT_INCONSISTENT`
- `SPEC_AS_MEASUREMENT`
- `SENSOR_FAILURE_AS_SAFE`
- `TRANSFER_COST_OMITTED`
- `DEADLINE_VIOLATION`
- `POWER_DOUBLE_COUNTED`
- `ALLOCATION_OSCILLATION`
- `UNBOUNDED_RECOVERY`
- `RESTART_AS_RESTORE`
- `OVERREACTION`
- `RECOVERY_STARVED`
- `POLICY_SELF_MUTATION`
- `RESOURCE_AS_PERMISSION`
- `STALE_AS_AVAILABLE`
- `FORECAST_AS_FACT`
- `UNAUTHORIZED_DELETION`
- `SAFETY_STARVATION`
- `PEAK_OMITTED`
- `PROFILE_STALE`
- `HOMEOSTASIS_AS_SENTIENCE`

## 15. Research dossier 133

See `docs/sources/133_INTEROCEPTION_INTERNAL_STATE_REGULATION_AND_HOMEOSTATIC_INTELLIGENCE.md`.

## 16. Acceptance criteria

1. Internal telemetry has source, unit, time, quality and freshness.
2. Measured, estimated, predicted and unknown states are never conflated.
3. Resource capacity, reservations, allocation and headroom are separately represented.
4. Pressure and forecasts preserve dimension, horizon and uncertainty.
5. Task resource contracts and workload attribution include overhead and peak demand.
6. Admission, arbitration, preemption and recovery preserve reserves and interruption safety.
7. Memory/storage tiering preserves source provenance and retention constraints.
8. Energy/thermal/device-placement decisions expose quality, transfer and deadline trade-offs.
9. Feedback regulation is bounded, stable and auditable.
10. Critical monitoring, recovery and independent protective functions cannot be starved.
11. Resource availability does not imply permission or external action authority.
12. Policy changes pass evidence review and durable governance.

## 17. Implementation status

Owner review NOT_STARTED. Telemetry ingestion NOT_IMPLEMENTED. Resource topology registry NOT_IMPLEMENTED. Internal-state estimator NOT_IMPLEMENTED. Workload attribution NOT_IMPLEMENTED. Budget/admission/arbitration runtime NOT_IMPLEMENTED. Memory/storage tier manager NOT_IMPLEMENTED. Energy/thermal estimator NOT_IMPLEMENTED. Scheduler integration NOT_IMPLEMENTED. Recovery/checkpoint runtime NOT_IMPLEMENTED. SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
