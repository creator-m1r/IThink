# AL-AR04-412 — Asset Lifecycle, Operational Monitoring & Evidence Feedback Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-411 · **Research dossier:** 111 · **Validation plan:** EXP-325 (84 authored scenarios)  
**Maturity:** L1 specification only. No operational telemetry platform, condition-monitoring engine, predictive-maintenance model, root-cause engine, remaining-life calculator or maintenance authority is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-412 audits whether the lifetime history of a physical asset can be reconstructed from authoritative, time-bounded, provenance-preserving records and whether observations from operation and maintenance are correctly fed back into engineering knowledge.

Central question:

> For this exact physical asset and configuration epoch, what was designed, built, installed, operated, measured, maintained, modified and retired; what was actually observed; which prior assumptions and assurance claims remain applicable; and which discrepancies require investigation or authorized review?

AL-412 is a read-only evidence-integrity and lifecycle reconstruction layer. It does not diagnose root cause, calculate remaining useful life, prescribe maintenance intervals, approve repairs or authorize operation.

## 2. Why AL-412 is distinct

- **AL-407:** material identity, condition, genealogy and property evidence.
- **AL-408:** NDT capability, POD, coverage, indications, sizing uncertainty and progression.
- **AL-409:** structural configuration, load path, stability, model/test credibility.
- **AL-410:** failure modes, damage tolerance, limit-state and fracture evidence.
- **AL-411:** integrated engineering assurance-case claims, arguments, evidence, rebuttals, reviewers and decisions.
- **AL-412:** chronological lifecycle event integrity, configuration reconstruction, operation/monitoring data quality, model-observation discrepancy, maintenance/repair genealogy, lifecycle change impact and feedback.

AL-412 does not replace:
- CMMS/EAM/PLM/QMS/MES/SCADA/historian systems or their authoritative records;
- AL-145/327/345/380 causal investigation;
- AL-200/272 simulation and V&V;
- AL-386 risk acceptance and operational authority;
- human maintenance, inspection, engineering and regulatory decisions.

## 3. Lifecycle is not a single rigid linear workflow

The lifecycle may include conception, design, production, installation, commissioning, utilization, support, evolution, retirement and archival. Stages can overlap, iterate, recur or be tailored to the system. The model must preserve the actual organization's approved lifecycle model and its transitions rather than imposing a universal sequence.

The following configuration states are separate:
- **as-designed** — design intent and approved design baseline;
- **as-built** — physically produced state supported by manufacturing records;
- **as-installed** — state after installation and site integration;
- **as-operated** — actual configuration and operational conditions over a time interval;
- **as-maintained** — state after maintenance, repair or modification;
- **as-retired** — decommissioned/disposed state and residual obligations.

A drawing update does not prove physical implementation. A work order closure does not prove technical success. A production certificate does not prove installation correctness. A sensor reading does not identify a physical cause by itself.

## 4. Temporal and event model

### 4.1 Dual time

Every event should preserve, when available:
- **event time:** when the physical event or observation occurred;
- **record time:** when the record entered the system;
- **valid time:** interval during which the statement applies;
- **processing time:** when an analysis or transformation was produced.

Late-entered records must not be silently sorted as if record time were event time. Clock source, synchronization uncertainty, timezone, resolution and timestamp transformations are evidence metadata.

### 4.2 Append-only lifecycle event

`LifecycleEvent = (event_id, asset_id, asset_path, configuration_epoch, event_type, event_time, record_time, valid_interval, actor, source_record, authority_ref, payload_ref, integrity_receipt, predecessor_refs, supersedes_refs, provenance)`

Corrections are new linked events. The original observation, record, classification and earlier decision remain recoverable.

### 4.3 State reconstruction

A reconstructed state is a projection over:
1. the selected asset identity and hierarchy;
2. a declared time cutoff;
3. a selected configuration epoch;
4. authoritative event records;
5. accepted correction/supersession relations;
6. explicit unresolved conflicts;
7. a named reconstruction algorithm/version.

The projection must disclose incomplete genealogy, late records, conflicting sources and assumptions. It must not pretend to be a complete physical inspection of the asset.

## 5. Monitoring and operational feedback ontology

Keep distinct:
- **measurement:** recorded value with measurement chain and uncertainty;
- **observation:** interpreted statement about a measurement/event;
- **anomaly:** deviation from a declared reference or expected pattern;
- **fault:** abnormal condition of an item or function;
- **degradation:** time-dependent deterioration of a property/state;
- **failure:** loss of ability to perform a required function;
- **diagnosis:** causal explanation, owned by designated investigation processes;
- **prognosis:** future-state estimate, requiring validated model/data and authorized domain review.

An anomaly may arise from sensor drift, changed operating regime, environmental changes, data-processing changes, model mismatch or physical asset change. AL-412 must preserve these competing explanations.

## 6. Model-observation discrepancy is not automatic model failure

A discrepancy exists only after compatibility checks:
- same measurand or defensible mapping;
- compatible units and coordinate conventions;
- compatible asset/configuration epoch;
- compatible boundary conditions and operating regime;
- compatible time window and synchronization basis;
- documented sensor chain and data quality;
- uncertainty and preprocessing provenance.

Residuals are versioned observations. A residual is not a diagnosis, a proof of degradation or an automatic instruction to update the model. The system should preserve old model versions, observed data, residual calculations and the review decision about applicability.

## 7. Operational data quality and sensor chain

A measurement must carry sensor identity, serial, location, measurand, range, calibration state, mounting, acquisition channel, firmware/software, sampling, anti-aliasing/filtering, clock basis, environmental conditions and maintenance/replacement history as available.

Data-quality states must distinguish at least:
- valid within declared use;
- missing;
- delayed;
- duplicated;
- saturated/clipped;
- out-of-range;
- drift suspected;
- calibration expired;
- clock uncertain;
- sensor removed/replaced;
- acquisition path changed;
- transformed/filtered;
- unknown quality.

No alarm is not proof of health. No monitored signal is not proof that no damage exists. Monitoring coverage is limited by parameter selection, sensor placement, sampling, detection threshold, environment and known method capability.

## 8. Maintenance and physical state change

Separate:
1. approved maintenance strategy;
2. planned task;
3. work order;
4. isolation and work authorization;
5. work execution;
6. parts and removed-item records;
7. procedure revision and personnel;
8. inspection/test evidence;
9. updated as-maintained configuration;
10. acceptance and return-to-service decision by authorized role.

Intervention may change vibration, temperature, alignment, lubrication state, sensor mounting, control settings or baseline behavior. Post-intervention observations must be compared with the correct new configuration and baseline epoch.

## 9. Feedback into the unified digital brain

AL-412 emits evidence-linked feedback, not autonomous truth revisions.

A feedback package may contain:
- newly observed event and source;
- data-quality and measurement-chain limitations;
- exact asset/configuration/time scope;
- model-observation discrepancy;
- baseline/regime changes;
- stale assumptions and affected AL-411 claims;
- possible alternative explanations, explicitly labelled hypotheses;
- requested inspection, measurement, model review or human decision;
- unresolved conflicts and abstentions.

The receiving knowledge system creates a new knowledge/case epoch. It preserves the previous model, assumptions and conclusions, including the time interval in which they were considered applicable. New observations can narrow or invalidate the applicability domain of a prior claim, but must not silently rewrite the historical record.

## 10. Algorithms AL412.01–AL412.36

### AL412.01 — Pin asset identity and lifecycle subject
Bind every event, observation, model and decision to exact asset identity, hierarchy position, serial/lot identity where applicable, configuration epoch and lifecycle context.

### AL412.02 — Represent lifecycle stages without rigid sequence
Represent concept, design, production, installation, commissioning, operation, support, modification, retirement and archival as configurable states/transitions; permit overlap, iteration and skipped stages only with explicit rationale.

### AL412.03 — Create append-only lifecycle event ledger
Record event time, record time, actor, source, affected asset, event type, payload hash, provenance and supersession; never rewrite history.

### AL412.04 — Reconstruct as-designed, as-built, as-installed and as-maintained states
Build distinct configuration views from authoritative records and event history; do not infer equality between these states.

### AL412.05 — Resolve asset hierarchy and component genealogy
Trace parent/child, assembly, replacement, batch, material and component relations across time, preserving effective intervals.

### AL412.06 — Audit configuration baseline and change control
Bind each lifecycle event to approved baseline, change request, authority, effective date, affected interfaces and evidence snapshot.

### AL412.07 — Audit production and acceptance evidence handoff
Check manufacturing records, deviations, inspection, acceptance and release records are linked to the exact produced configuration.

### AL412.08 — Audit installation and commissioning evidence
Check site conditions, installation records, alignment, calibration, interfaces, commissioning tests, unresolved punch items and acceptance authority.

### AL412.09 — Establish operational envelope and duty history
Represent approved operating conditions, load spectrum, cycles, starts/stops, environment, duty class and deviations using source-backed records.

### AL412.10 — Audit operational event and log provenance
Preserve operator logs, control-system events, alarms, historian exports, clock source, sampling, gaps, transformations and custody.

### AL412.11 — Audit sensor identity and measurement chain
Bind sensor serial, location, measurand, range, calibration, mounting, firmware, acquisition channel, timestamp and maintenance state.

### AL412.12 — Audit condition-monitoring programme design
Check monitored failure/degradation hypotheses, objectives, parameters, sampling, baseline, thresholds, coverage and responsible authority are declared.

### AL412.13 — Establish condition baseline and reference epoch
Record baseline data, operating regime, configuration, sensor chain, environmental context and validity; prohibit silent baseline replacement.

### AL412.14 — Detect operational regime and context changes
Separate changes in load, speed, product, environment, control mode and duty from physical degradation signals.

### AL412.15 — Audit data quality, missingness and sensor faults
Detect gaps, saturation, drift, bias, aliasing, clock skew, sensor replacement, communications loss and invalid calibration without interpreting them as asset health.

### AL412.16 — Compare predicted and observed behaviour
Compare model predictions and field observations only where quantities, conditions, configurations, time windows and uncertainty are compatible.

### AL412.17 — Detect model-observation discrepancy
Identify residual patterns and scope mismatches; label discrepancy as an observation requiring investigation, not proof of model failure or asset damage.

### AL412.18 — Track residual and baseline evolution
Preserve residual definitions, preprocessing, uncertainty, regime segmentation, baseline version and detection method across epochs.

### AL412.19 — Separate anomaly, degradation, fault and failure
Maintain distinct classifications; an anomaly is not automatically a fault, a fault is not automatically degradation, and degradation is not automatically failure.

### AL412.20 — Track degradation evidence over time
Link repeated observations, inspections, maintenance records and exposure history while preserving each measurement's method and uncertainty.

### AL412.21 — Audit condition trend and remaining-life claims
Check any trend or life estimate for model provenance, data domain, censoring, uncertainty, assumptions and competent approval; AL-412 does not calculate life.

### AL412.22 — Preserve competing explanations and hypotheses
Represent sensor fault, regime shift, model mismatch, environmental effect, maintenance effect and physical degradation as alternatives with evidence and unresolved status.

### AL412.23 — Link observations to causal investigations without replacing them
Pass qualified events and evidence to causal reasoning systems; do not autonomously assert root cause or collapse correlation into causation.

### AL412.24 — Audit alarm and threshold provenance
Trace alarm limits, detection rules, revisions, operating mode, authority, rationale and known false-alarm/missed-detection limitations.

### AL412.25 — Audit maintenance strategy and task execution
Link preventive, predictive, condition-based and corrective tasks to approved programme, work order, procedure revision, personnel, parts and completion evidence.

### AL412.26 — Audit intervention and maintenance-induced state change
Record isolation, disassembly, adjustment, lubrication, cleaning, replacement and reassembly; distinguish intervention effects from spontaneous asset behaviour.

### AL412.27 — Track repair and replacement genealogy
Bind removed/installed components, serials, material batches, repair procedure, qualification, inspection, acceptance and effective configuration interval.

### AL412.28 — Reconstruct as-maintained state after work
Require post-work configuration evidence, updated drawings/records, test results, open findings and responsible acceptance before declaring the new state.

### AL412.29 — Audit recommissioning and return-to-service evidence
Check tests, protection settings, functional checks, operating restrictions, open conditions and return-to-service authority; do not authorize operation.

### AL412.30 — Detect lifecycle change impact on assurance cases
Propagate configuration, operating, material, maintenance, model, software, sensor and environmental changes to dependent AL-411 claims and evidence.

### AL412.31 — Audit exposure and accumulated duty accounting
Check source, units, counters, resets, rollover, missing intervals and reconciliation of hours/cycles/loads; do not invent exposure.

### AL412.32 — Audit obsolescence, spare parts and supportability evidence
Track supplier, component, software, tooling, skills and data obsolescence as lifecycle context; do not make procurement decisions.

### AL412.33 — Audit retirement, decommissioning and residual obligations
Preserve isolation, hazardous material, dismantling, disposal, environmental, records-retention and post-retirement monitoring evidence under applicable authority.

### AL412.34 — Preserve post-retirement knowledge and reuse boundaries
Retain provenance and lessons while preventing transfer of asset-specific conclusions to another asset without applicability evidence.

### AL412.35 — Generate lifecycle evidence feedback package
Emit bounded, versioned events, discrepancies, stale assumptions, evidence gaps and review requests to the responsible domain systems.

### AL412.36 — Emit lifecycle integrity dossier
Return exact state reconstruction, event lineage, monitoring coverage, data-quality limitations, model discrepancies, interventions, open findings and authority referrals.

## 11. Invariants INV412-01–INV412-47

1. **INV412-01:** Every lifecycle record is bound to an exact asset or explicitly declared asset class and scope.
2. **INV412-02:** Asset identity, hierarchy position and configuration epoch are explicit and temporally bounded.
3. **INV412-03:** Lifecycle stages are configurable and may overlap; no universal rigid stage order is assumed.
4. **INV412-04:** Lifecycle event history is append-only; corrections create linked events rather than rewriting the past.
5. **INV412-05:** Event time and record time are distinct and both are retained where available.
6. **INV412-06:** As-designed, as-built, as-installed, as-operated and as-maintained states are not conflated.
7. **INV412-07:** Component replacement preserves parent-child genealogy and effective intervals.
8. **INV412-08:** Every configuration change retains its authority, rationale, affected scope and evidence snapshot.
9. **INV412-09:** Manufacturing acceptance evidence is linked to the exact produced configuration.
10. **INV412-10:** Installation and commissioning evidence is not inferred from production acceptance.
11. **INV412-11:** Operational envelope and actual duty history are distinct records.
12. **INV412-12:** Operational logs preserve source, clock, sampling, gaps, transformations and custody.
13. **INV412-13:** Sensor identity, calibration, mounting and acquisition chain are part of measurement applicability.
14. **INV412-14:** Condition-monitoring objectives and coverage are declared; absence of a monitored signal is not proof of absence of degradation.
15. **INV412-15:** Baseline records are versioned and cannot be silently replaced.
16. **INV412-16:** Changes in operating regime are separated from changes in physical condition.
17. **INV412-17:** Data-quality failure and sensor fault are not interpreted as physical asset failure.
18. **INV412-18:** Missing data remains explicitly missing and is not interpolated without declared method and uncertainty.
19. **INV412-19:** Predicted and observed quantities are compared only within compatible units, scope, configuration, regime and time.
20. **INV412-20:** A model-observation residual is a discrepancy indicator, not a diagnosis.
21. **INV412-21:** Anomaly, fault, degradation and failure remain distinct states.
22. **INV412-22:** Correlation between observation and intervention does not prove causation.
23. **INV412-23:** Competing explanations are preserved until evidence and authority support disposition.
24. **INV412-24:** Root-cause conclusions remain owned by designated causal-analysis processes and competent reviewers.
25. **INV412-25:** Trend and remaining-life claims retain model, domain, assumptions, censoring and uncertainty provenance.
26. **INV412-26:** Alarm thresholds and detection logic retain approved revisions and limitations.
27. **INV412-27:** Maintenance plan, work order, execution record and verified completion are separate evidence objects.
28. **INV412-28:** Maintenance intervention effects are time-bounded and distinguished from pre-intervention observations.
29. **INV412-29:** Removed and installed parts retain identity, condition, provenance and genealogy.
30. **INV412-30:** Repair qualification and acceptance are not inferred from the fact that work was completed.
31. **INV412-31:** Post-maintenance configuration is not declared without as-maintained evidence.
32. **INV412-32:** Return-to-service authority is distinct from a technical data completeness audit.
33. **INV412-33:** Lifecycle changes propagate to dependent assurance-case claims and evidence.
34. **INV412-34:** Exposure counters retain units, reset/rollover events and reconciliation history.
35. **INV412-35:** Obsolescence is a lifecycle fact and does not itself determine a replacement decision.
36. **INV412-36:** Retirement does not automatically terminate records-retention or environmental obligations.
37. **INV412-37:** Post-retirement data reuse preserves original asset context and transfer limitations.
38. **INV412-38:** Monitoring coverage is bounded by sensor placement, parameter selection, sampling and detection capability.
39. **INV412-39:** Absence of alarm is not proof that the asset is healthy.
40. **INV412-40:** Uncertainty from measurement, model, regime and missingness remains distinguishable.
41. **INV412-41:** Data transformations preserve source links, algorithms, versions and information-loss declarations.
42. **INV412-42:** Clock synchronization uncertainty is retained when event ordering matters.
43. **INV412-43:** Conflicting lifecycle records remain visible and are not silently reconciled.
44. **INV412-44:** Human approvals and delegated authorities are never inferred from software workflow status.
45. **INV412-45:** AL-412 cannot diagnose root cause, compute remaining useful life, set inspection intervals or accept risk.
46. **INV412-46:** AL-412 cannot approve repair, recommission, return to service or authorize operation.
47. **INV412-47:** Lifecycle projections are read-only views over authoritative source records and a declared time cutoff.

## 12. Transient read-only projections

1. **`AssetLifecycleIdentityProjection`** — Asset identity, hierarchy, lifecycle scope, configuration epoch and time-bounded state.
2. **`LifecycleEventLedgerProjection`** — Append-only event history with event-time/record-time, provenance, authority and supersession.
3. **`ConfigurationGenealogyProjection`** — As-designed/as-built/as-installed/as-maintained configurations and component genealogy.
4. **`ProductionInstallationHandoffProjection`** — Manufacturing, acceptance, installation, commissioning and unresolved handoff evidence.
5. **`OperationalEnvelopeAndDutyProjection`** — Approved envelope, actual duty, exposure counters, regime segments and data gaps.
6. **`MonitoringDataQualityProjection`** — Sensor chain, calibration, sampling, missingness, drift, clock and acquisition limitations.
7. **`ModelObservationDiscrepancyProjection`** — Comparable prediction/observation pairs, residual lineage, regime, uncertainty and unresolved discrepancy.
8. **`DegradationAndInterventionTimelineProjection`** — Trend evidence, inspections, maintenance actions, repairs, replacements and post-work state.
9. **`LifecycleAssuranceImpactProjection`** — Affected AL-411 claims, stale evidence, changed assumptions, review triggers and authority referrals.
10. **`LifecycleIntegrityDossierProjection`** — Reconstructed state, monitoring coverage, open discrepancies, limitations and retirement/archive obligations.

Each projection is reproducible from identified source records, a named algorithm version and a declared time cutoff. A projection is not an authoritative source record.

## 13. Verdict vocabulary

- `PASS` — the specific lifecycle-integrity obligation is satisfied for this bounded scenario.
- `ASSET_IDENTITY_UNRESOLVED` — asset identity/scope cannot be pinned.
- `COMPONENT_GENEALOGY_GAP` — parent/child or replacement genealogy is incomplete.
- `LIFECYCLE_HISTORY_MUTATION` — prior lifecycle event was overwritten.
- `LIFECYCLE_SEQUENCE_ASSUMPTION` — an unsupported universal stage order was imposed.
- `CONFIGURATION_CHANGE_SCOPE_MISSING` — change lacks affected-scope definition.
- `LIFECYCLE_RECORD_CONFLICT` — authoritative records conflict.
- `PRODUCTION_EVIDENCE_MISMATCH` — production evidence belongs to another configuration.
- `INSTALLATION_EVIDENCE_GAP` — installation evidence is missing.
- `HANDOFF_EVIDENCE_CONFLATION` — production/commissioning evidence was conflated.
- `COMMISSIONING_CONTEXT_INCOMPLETE` — commissioning context is insufficient.
- `SUPPLIER_GENEALOGY_UNRESOLVED` — supplier certificate is not traceable to component genealogy.
- `RETURN_AUTHORITY_OVERREACH` — return to operation inferred without authority.
- `DUTY_HISTORY_UNSUPPORTED` — actual duty inferred without evidence.
- `EVENT_TIME_UNCERTAINTY_HIDDEN` — timestamp uncertainty is omitted.
- `SENSOR_CHAIN_STALE` — sensor/calibration chain is not valid for the claimed interval.
- `NO_ALARM_HEALTH_INFERENCE` — absence of alarm is misused as proof of health.
- `MISSING_DATA_MISREPRESENTED` — missing data is represented as measured data.
- `SENSOR_FAULT_ASSET_CONFLATION` — sensor fault is misclassified as asset damage.
- `MODEL_OBSERVATION_SCOPE_MISMATCH` — prediction and observation are not comparable.
- `RESIDUAL_CAUSAL_OVERCLAIM` — residual is treated as root cause.
- `BASELINE_HISTORY_MUTATION` — baseline history is silently replaced.
- `TREND_EVIDENCE_INSUFFICIENT` — trend claim exceeds available evidence.
- `REMAINING_LIFE_PROVENANCE_GAP` — remaining-life claim lacks model/domain provenance.
- `MAINTENANCE_COMPLETION_OVERCLAIM` — task completion is misrepresented as verified technical success.
- `REMOVED_PART_IDENTITY_GAP` — removed component identity/condition is missing.
- `REPAIR_ACCEPTANCE_EVIDENCE_GAP` — repair acceptance lacks evidence.
- `AS_MAINTAINED_CONFIGURATION_STALE` — as-maintained state is not updated.
- `FAIL_AUTHORITY_BOUNDARY` — AL-412 attempts a diagnosis, life estimate, approval or authorization outside scope.
- `LIFECYCLE_IMPACT_MISSED` — lifecycle change failed to trigger dependent review.
- `EXPOSURE_COUNTER_INTEGRITY_FAILURE` — counter reset/rollover invalidates exposure accounting.
- `OBSOLESCENCE_DECISION_OVERREACH` — supportability observation is turned into an unauthorized decision.
- `RETIREMENT_OBLIGATION_LOSS` — residual retirement obligation is dropped.
- `KNOWLEDGE_TRANSFER_OVERREACH` — asset-specific knowledge is transferred without applicability basis.
- `ASSURANCE_CASE_STALE` — prior assurance claim remains current after invalidating change.
- `FEEDBACK_TRANSFORMATION_LOSS` — feedback transformation changes meaning or omits material uncertainty.
- `AUTHORITY_INFERENCE_INVALID` — workflow status is mistaken for authorized approval.
- `MONITORING_COVERAGE_OVERCLAIM` — monitoring dossier overstates detection coverage.
- `ARCHIVE_PROVENANCE_LOSS` — archive migration loses source lineage/integrity evidence.
- `ABSTAIN_REQUIRED` — evidence cannot support the requested lifecycle conclusion.
- `NOT_ASSESSABLE` — identity, chronology or source evidence is too incomplete for a bounded assessment.

Verdicts describe record/lifecycle integrity, not physical health, safety, fitness for service, maintenance need or permission to operate.

## 14. Research dossier 111

See `docs/sources/111_ASSET_LIFECYCLE_OPERATIONAL_MONITORING_AND_FEEDBACK_INTEGRITY.md`.

Research grounding:
- ISO/IEC/IEEE 15288:2023: system life-cycle process framework from conception through development, production, utilization, support and retirement. It does not prescribe one universal lifecycle model or sequence.
- ISO 55000:2024: asset-management vocabulary, overview and principles; useful for lifecycle/value context, not a technical diagnostic algorithm.
- ISO 17359:2018: general guidelines for machine condition-monitoring programmes; confirmed current in 2023. It does not make AL-412 a monitoring instrument or prognostic calculator.
- NASA Systems Engineering Handbook: technical data management and configuration management support product lifecycle, operations, support and retirement; NASA-specific guidance, not a universal legal obligation.

## 15. Acceptance criteria

1. Exact asset identity, hierarchy, time cutoff and configuration epoch are explicit.
2. Lifecycle events are append-only and preserve event time/record time and provenance.
3. As-designed/as-built/as-installed/as-operated/as-maintained/as-retired states remain distinct.
4. Production, installation, commissioning, operation, maintenance and retirement handoffs are evidence-linked.
5. Sensor chain, data quality, monitoring coverage and missingness are explicit.
6. Regime changes, sensor faults and physical degradation are not conflated.
7. Model-observation discrepancy is bounded by comparability and uncertainty checks.
8. Competing explanations remain hypotheses until authorized causal investigation.
9. Maintenance interventions and component genealogy reconstruct as-maintained state.
10. Lifecycle changes propagate to dependent AL-411 claims and evidence.
11. Feedback preserves source records, limitations, historical epochs and abstentions.
12. No diagnosis, remaining-life calculation, maintenance prescription, repair approval or return-to-service authorization is claimed.

## 16. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
