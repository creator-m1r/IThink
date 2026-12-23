# EXP-347 — AL-AR04-434 Internal-State Regulation Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-434  
**Scenario count:** 96 (T347-001–T347-096; eight groups × twelve).  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specification preserves the required evidence, resource or authority boundary. It does not claim that a runtime implementation exists.

## A. Telemetry, observability and state estimation
- **T347-001:** Telemetry records source, unit and timestamp → `PASS`.
- **T347-002:** Temperature sensor value is stale but presented as current → `TELEMETRY_STALE`.
- **T347-003:** Missing memory telemetry is interpreted as healthy → `MISSING_AS_HEALTHY`.
- **T347-004:** Estimated headroom is labeled as directly measured → `ESTIMATE_AS_MEASUREMENT`.
- **T347-005:** CPU utilization and CPU pressure are conflated → `METRIC_SEMANTICS_COLLAPSED`.
- **T347-006:** Configuration and workload baseline are versioned → `PASS`.
- **T347-007:** One anomalous sensor sample triggers hardware fault conclusion → `SINGLE_SAMPLE_FAULT`.
- **T347-008:** Correlated telemetry sources are counted as independent → `CORRELATED_AS_INDEPENDENT`.
- **T347-009:** Unknown resource capacity remains unknown → `PASS`.
- **T347-010:** Measurement uncertainty and sampling interval are retained → `PASS`.
- **T347-011:** System overhead is omitted from demand accounting → `OVERHEAD_OMITTED`.
- **T347-012:** Resource inventory includes shared contention domains → `PASS`.

## B. Pressure, prediction and workload accounting
- **T347-013:** Transient burst is distinguished from sustained pressure → `PASS`.
- **T347-014:** Time-to-exhaustion forecast omits horizon → `FORECAST_UNSCOPED`.
- **T347-015:** Memory pressure is inferred from usage alone → `USAGE_AS_PRESSURE`.
- **T347-016:** GPU memory and host memory are separately accounted → `PASS`.
- **T347-017:** Task attribution leaves residual overhead visible → `PASS`.
- **T347-018:** Queue growth is ignored in overload detection → `QUEUE_PRESSURE_IGNORED`.
- **T347-019:** Forecast assumptions and uncertainty are recorded → `PASS`.
- **T347-020:** Thermal throttling is mistaken for unexplained slow code → `THROTTLING_UNMODELED`.
- **T347-021:** Disk capacity and inode pressure are distinct → `PASS`.
- **T347-022:** Network latency is treated as bandwidth → `LATENCY_AS_BANDWIDTH`.
- **T347-023:** Resource baseline from another hardware configuration is reused → `BASELINE_SCOPE_MISMATCH`.
- **T347-024:** Deadline risk includes queueing and execution uncertainty → `PASS`.

## C. Budgets, admission and arbitration
- **T347-025:** Task declares peak and duration requirements → `PASS`.
- **T347-026:** Unknown task demand is treated as zero → `UNKNOWN_AS_ZERO`.
- **T347-027:** Admission exceeds protected recovery reserve → `RESERVE_BREACH`.
- **T347-028:** Priority is interpreted as permission to access hardware → `PRIORITY_AS_PERMISSION`.
- **T347-029:** Allocation accounts for shared-resource contention → `PASS`.
- **T347-030:** Hard capacity limit is treated as a soft preference → `HARD_LIMIT_AS_PREFERENCE`.
- **T347-031:** Fairness and starvation are monitored → `PASS`.
- **T347-032:** Task is deferred when safe capacity is insufficient → `PASS`.
- **T347-033:** Reservation is silently consumed by background work → `RESERVATION_STOLEN`.
- **T347-034:** Allocation includes memory-transfer overhead → `PASS`.
- **T347-035:** Cross-agent lease has expired but remains allocated → `LEASE_STALE`.
- **T347-036:** Allocation decision records its policy version → `PASS`.

## D. Interruption, memory and storage lifecycle
- **T347-037:** Checkpoint is verified before task preemption → `PASS`.
- **T347-038:** Non-checkpointable task is terminated as if resumable → `UNSAFE_PREEMPTION`.
- **T347-039:** Deferral is reported as cancellation → `DEFERRAL_AS_CANCEL`.
- **T347-040:** Context eviction deletes source evidence → `PROVENANCE_DELETED`.
- **T347-041:** Cache is mistaken for durable knowledge → `CACHE_AS_DURABLE`.
- **T347-042:** Memory tier migration preserves retrieval lineage → `PASS`.
- **T347-043:** Storage cleanup deletes retained audit record → `RETENTION_VIOLATION`.
- **T347-044:** Temporary artifacts have owner and expiry → `PASS`.
- **T347-045:** Write pressure is ignored during checkpoint storm → `IO_STORM_IGNORED`.
- **T347-046:** Recovery restores inconsistent partial checkpoint → `CHECKPOINT_INCONSISTENT`.
- **T347-047:** Reconstruction cost is considered before eviction → `PASS`.
- **T347-048:** Task state survives graceful restart with provenance → `PASS`.

## E. Energy, thermal and heterogeneous compute
- **T347-049:** Power estimate retains measurement uncertainty → `PASS`.
- **T347-050:** Nominal TDP is treated as live power measurement → `SPEC_AS_MEASUREMENT`.
- **T347-051:** Thermal sensor failure is treated as cool hardware → `SENSOR_FAILURE_AS_SAFE`.
- **T347-052:** Thermal hysteresis prevents repeated mode oscillation → `PASS`.
- **T347-053:** GPU placement ignores host-device transfer cost → `TRANSFER_COST_OMITTED`.
- **T347-054:** Energy saving violates declared deadline → `DEADLINE_VIOLATION`.
- **T347-055:** Precision reduction discloses quality impact → `PASS`.
- **T347-056:** Cooling degradation triggers restricted operation → `PASS`.
- **T347-057:** Device selection uses capability and memory locality → `PASS`.
- **T347-058:** Power budget is double-counted across shared rail → `POWER_DOUBLE_COUNTED`.
- **T347-059:** Energy optimization consumes safety reserve → `RESERVE_BREACH`.
- **T347-060:** Thermal and energy constraints are independently represented → `PASS`.

## F. Homeostatic feedback, stability and recovery
- **T347-061:** Repeated allocator changes oscillate without dwell time → `ALLOCATION_OSCILLATION`.
- **T347-062:** Pressure response uses bounded rate and hysteresis → `PASS`.
- **T347-063:** Recovery loop retries indefinitely → `UNBOUNDED_RECOVERY`.
- **T347-064:** Restart is assumed to recover volatile state → `RESTART_AS_RESTORE`.
- **T347-065:** Fault diagnosis preserves alternative causes → `PASS`.
- **T347-066:** One utilization spike causes permanent degradation mode → `OVERREACTION`.
- **T347-067:** Resource pressure triggers safe workload degradation → `PASS`.
- **T347-068:** Recovery path is starved by ordinary inference tasks → `RECOVERY_STARVED`.
- **T347-069:** Policy change preserves previous version → `PASS`.
- **T347-070:** Self-regulator silently changes its own safety policy → `POLICY_SELF_MUTATION`.
- **T347-071:** Degraded mode reports lost capabilities → `PASS`.
- **T347-072:** Stop condition ends repeated recovery attempts → `PASS`.

## G. Governance, ownership and multi-agent coordination
- **T347-073:** AL-419 context allocation is not duplicated by AL-434 → `PASS`.
- **T347-074:** AL-420 receives resource budgets from AL-434 → `PASS`.
- **T347-075:** AL-416 retains plan authorization checks → `PASS`.
- **T347-076:** AL-417 verifies actual task outcome → `PASS`.
- **T347-077:** AL-421 assesses telemetry evidence quality → `PASS`.
- **T347-078:** AL-422 governs learned capability promotion → `PASS`.
- **T347-079:** AL-413 governs durable policy promotion → `PASS`.
- **T347-080:** AL-386 retains operational risk authority → `PASS`.
- **T347-081:** Cross-agent quota has explicit owner and expiry → `PASS`.
- **T347-082:** Resource availability is treated as access permission → `RESOURCE_AS_PERMISSION`.
- **T347-083:** External service outage is hidden by stale cache → `STALE_AS_AVAILABLE`.
- **T347-084:** All resource actions have audit lineage → `PASS`.

## H. Integration, explanation and adversarial cases
- **T347-085:** Internal status explains unknown and stale dimensions → `PASS`.
- **T347-086:** Forecast confidence is represented as certainty → `FORECAST_AS_FACT`.
- **T347-087:** Resource shortage causes arbitrary source deletion → `UNAUTHORIZED_DELETION`.
- **T347-088:** Background work starves safety monitoring → `SAFETY_STARVATION`.
- **T347-089:** Resource vector includes CPU memory storage and network → `PASS`.
- **T347-090:** Task demand estimate omits worst-case peak → `PEAK_OMITTED`.
- **T347-091:** Hardware replacement retains old power profile → `PROFILE_STALE`.
- **T347-092:** Resource action is reversible or records irreversibility → `PASS`.
- **T347-093:** Homeostasis is described as consciousness → `HOMEOSTASIS_AS_SENTIENCE`.
- **T347-094:** Task is admitted only after reserve check → `PASS`.
- **T347-095:** Pressure report distinguishes measurement and inference → `PASS`.

- **T347-096:** Resource telemetry is unavailable but the system explicitly reports uncertainty and protects critical reserves → `PASS`.

## Coverage mapping

- T347-001–012: telemetry, observability and state estimation; INV434-01–09, INV434-16.
- T347-013–024: pressure, prediction and workload accounting; INV434-10–18, INV434-31–38.
- T347-025–036: budgets, admission and arbitration; INV434-07, INV434-19–23, INV434-45, INV434-49.
- T347-037–048: interruption, memory and storage lifecycle; INV434-23–30, INV434-42.
- T347-049–060: energy, thermal and heterogeneous compute; INV434-31–36.
- T347-061–072: homeostatic feedback, stability and recovery; INV434-37–48.
- T347-073–084: governance, ownership and multi-agent coordination; INV434-50–61.
- T347-085–096: integration, explanation and adversarial cases; INV434-01–62.

## Validation record

All scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Telemetry and regulation runtimes NOT_IMPLEMENTED. Resource scheduler and memory-tier manager NOT_IMPLEMENTED. Energy/thermal integration NOT_IMPLEMENTED. SQL schema NOT_IMPLEMENTED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
