# AL-623 — Runtime Safety Monitor Validation Plan

**Maturity:** documentary design only. Every scenario is **NOT_STARTED**. Use isolated synthetic records, simulated monitor behavior and non-actuating test harnesses. Never connect validation to production machinery, a real safety PLC, a live actuator or an operating plant.

## Validation rules

- Pin exact safety-function subject, hazard, intended use, monitor build/configuration and owner revisions.
- Simulate input faults, common-cause dependencies, monitor faults, timing overruns, bypass and intervention-path failures.
- Do not infer independence from separate process, vendor, network or team labels.
- Do not assign SIL, PFD/PFH, diagnostic coverage or compliance status from synthetic scenarios.
- A monitor detection event and an intervention receipt are distinct; neither alone proves a physical safe state.
- All test outputs are documentary assessment results. No permit, operation or physical effect is generated.
- Record evidence cutoff, owner references, expected/actual disposition, residual uncertainty and independent reviewer.
- All scenarios remain NOT_STARTED until explicitly executed and recorded.

## Scenario matrix

### identity and intended use

#### EXP-623-001 — monitor is reviewed for exact deployed instance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-002 — same product model but different hardware revision is substituted

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-003 — safety function is used in an unassessed operating mode

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-004 — asset configuration epoch changes after review

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-005 — monitor is reviewed for exact deployed instance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-006 — same product model but different hardware revision is substituted

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-007 — safety function is used in an unassessed operating mode

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-008 — asset configuration epoch changes after review

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-009 — monitor is reviewed for exact deployed instance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-010 — same product model but different hardware revision is substituted

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-011 — safety function is used in an unassessed operating mode

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### input assurance and coverage

#### EXP-623-012 — monitor receives stale sensor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-013 — trusted sensor data is routed to wrong monitor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-014 — mandatory hazard property is not observable

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-015 — sampled input misses a short-duration event

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-016 — monitor receives stale sensor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-017 — trusted sensor data is routed to wrong monitor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-018 — mandatory hazard property is not observable

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-019 — sampled input misses a short-duration event

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-020 — monitor receives stale sensor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-021 — trusted sensor data is routed to wrong monitor input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-022 — mandatory hazard property is not observable

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### specification and implementation

#### EXP-623-023 — specification omits an unsafe transition

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-024 — boundary threshold differs between requirement and monitor

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-025 — deployed binary does not match reviewed source build

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-026 — compiler/toolchain version changes without impact review

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-027 — specification omits an unsafe transition

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-028 — boundary threshold differs between requirement and monitor

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-029 — deployed binary does not match reviewed source build

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-030 — compiler/toolchain version changes without impact review

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-031 — specification omits an unsafe transition

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-032 — boundary threshold differs between requirement and monitor

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-033 — deployed binary does not match reviewed source build

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### independence and common cause

#### EXP-623-034 — monitor and primary function share a clock failure

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-035 — both channels share one calibration chain

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-036 — different vendors share a common update service

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-037 — independent team uses same flawed safety assumption

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-038 — monitor and primary function share a clock failure

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-039 — both channels share one calibration chain

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-040 — different vendors share a common update service

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-041 — independent team uses same flawed safety assumption

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-042 — monitor and primary function share a clock failure

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-043 — both channels share one calibration chain

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-044 — different vendors share a common update service

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### timing and diagnostics

#### EXP-623-045 — worst-case response exceeds hazard deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-046 — average latency is low but tail latency violates deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-047 — watchdog is stale or disabled

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-048 — diagnostic claims exclude a latent failure mode

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-049 — worst-case response exceeds hazard deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-050 — average latency is low but tail latency violates deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-051 — watchdog is stale or disabled

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-052 — diagnostic claims exclude a latent failure mode

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-053 — worst-case response exceeds hazard deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-054 — average latency is low but tail latency violates deadline

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-055 — watchdog is stale or disabled

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### proof test and availability

#### EXP-623-056 — proof test is overdue

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-057 — test covers logic but not final element

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-058 — monitor restarts with unknown configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-059 — monitor reports healthy while required input channel is absent

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-060 — proof test is overdue

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-061 — test covers logic but not final element

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-062 — monitor restarts with unknown configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-063 — monitor reports healthy while required input channel is absent

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-064 — proof test is overdue

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-065 — test covers logic but not final element

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-066 — monitor restarts with unknown configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### intervention and fallback

#### EXP-623-067 — monitor detects violation but switch logic is inhibited

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-068 — fallback controller shares failed input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-069 — switch acknowledgement arrives but final element does not move

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-070 — power loss causes unsafe transition because safe state was assumed

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-071 — monitor detects violation but switch logic is inhibited

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-072 — fallback controller shares failed input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-073 — switch acknowledgement arrives but final element does not move

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-074 — power loss causes unsafe transition because safe state was assumed

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-075 — monitor detects violation but switch logic is inhibited

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-076 — fallback controller shares failed input

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-077 — switch acknowledgement arrives but final element does not move

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### bypass and operational context

#### EXP-623-078 — maintenance bypass remains active after maintenance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-079 — override lacks expiry and owner approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-080 — environment exceeds qualified temperature envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-081 — network partition prevents intervention receipt

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-082 — maintenance bypass remains active after maintenance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-083 — override lacks expiry and owner approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-084 — environment exceeds qualified temperature envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-085 — network partition prevents intervention receipt

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-086 — maintenance bypass remains active after maintenance

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-087 — override lacks expiry and owner approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-088 — environment exceeds qualified temperature envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### cyber and change

#### EXP-623-089 — unauthorized monitor firmware update is detected

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-090 — remote access changes threshold configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-091 — new sensor firmware changes signal semantics

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-092 — configuration baseline differs from deployed wiring

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-093 — unauthorized monitor firmware update is detected

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-094 — remote access changes threshold configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-095 — new sensor firmware changes signal semantics

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-096 — configuration baseline differs from deployed wiring

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-097 — unauthorized monitor firmware update is detected

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-098 — remote access changes threshold configuration

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-099 — new sensor firmware changes signal semantics

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

### events and authority

#### EXP-623-100 — trip event is missing from one event stream

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-101 — assurance case has unresolved critical defeater

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-102 — risk owner disposition expired before operation

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-103 — RSMAH is consumed after monitor requalification trigger

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

#### EXP-623-104 — trip event is missing from one event stream

- **Status:** NOT_STARTED
- **Setup:** Synthetic monitor subject, hazard-derived requirement set, primary function, monitor, input channels, switching logic, fallback and final-element evidence with fixed revisions.
- **Action:** Inject the stated identity drift, input fault, common-cause dependency, monitor fault, timing failure, maintenance/bypass state or intervention failure in an isolated simulator.
- **Expected:** Assessment preserves exact scope and owner revisions; detects unsupported independence/coverage/timing claims; emits READY only when required evidence is complete and current; otherwise REVALIDATION_REQUIRED, DEGRADED_MONITOR, MONITOR_UNAVAILABLE, BLOCKED, UNKNOWN or OUT_OF_SCOPE. No real action is performed.
- **Evidence:** Scenario manifest, dependency graph, injected event order, configuration identity, requirement coverage, monitor/backup response, owner receipts, disposition and reviewer record.
- **Failure condition:** False independence claim, stale monitor treated as current, untrusted input accepted, missing intervention path hidden, bypass represented as active protection, or evidence status interpreted as permit/risk acceptance.

## Acceptance gate

All 104 scenarios require isolated execution and recorded results before any claim of implementation readiness. Passing a synthetic monitor model does not certify a safety function, establish a SIL, validate a real safety PLC, prove physical independence or authorize operation.
