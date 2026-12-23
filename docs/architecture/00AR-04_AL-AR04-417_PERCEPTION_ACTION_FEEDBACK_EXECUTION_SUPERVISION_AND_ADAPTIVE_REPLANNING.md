# AL-AR04-417 — Perception-Action Feedback, Execution Supervision & Adaptive Replanning

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-416 · **Research dossier:** 116 · **Validation plan:** EXP-330 (84 authored scenarios)  
**Maturity:** L1 specification only. No sensor integration, online monitoring service, controller or autonomous execution authority is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-417 specifies how IThink observes changes, evaluates evidence quality, constructs a bounded observed-state estimate, compares actual observations with expected outcomes, detects discrepancies and drift, supervises approved action lifecycles, and requests safe replanning when assumptions cease to hold.

It connects:
- AL-414 semantic interpretation of observation content;
- AL-415 reasoning, causal hypotheses and prediction;
- AL-416 goals, plans, checkpoints, action authorization and replanning;
- AL-413 evidence provenance, knowledge evolution and learning governance.

## 2. Architectural ownership

AL-417 owns observation integrity, state-estimation evidence, prediction/observation comparison, discrepancy classification, execution-lifecycle supervision, monitoring feedback and replan triggers.

It does not own:
- the semantics of language (AL-414);
- causal inference and simulation semantics (AL-415);
- goal construction and plan synthesis (AL-416);
- evidence-governed knowledge revision (AL-413);
- risk acceptance and operational authority (AL-386);
- domain-specific control, clinical, financial, legal or industrial execution.

AL-417 emits versioned observed-state snapshots and supervision findings. AL-416 decides how to construct a new candidate plan. Authorized domain systems and human authorities retain control over actual execution.

## 3. Foundational distinctions

The system must never collapse the following:

1. **Expected** — a model or plan predicts an outcome.
2. **Requested** — a command or observation request has been formulated.
3. **Authorized** — a competent authority has granted scoped permission.
4. **Dispatched** — a request has been sent to an execution endpoint.
5. **Acknowledged** — an endpoint confirms receipt or acceptance.
6. **Started** — there is evidence that execution began.
7. **Completed** — evidence supports completion of the requested operation.
8. **Observed** — a source has reported a state or event.
9. **Verified** — evidence satisfies a defined verification procedure.
10. **Unknown/disputed** — available evidence is insufficient or conflicting.

A dispatch acknowledgement is not proof of completion. Completion is not necessarily proof that the intended outcome was achieved. An observed outcome is not automatically a verified fact. A prediction is never written into the observed-state store as if it were a measurement.

## 4. Observation envelope

Every observation is represented as:

`Observation = (id, producer, source_type, entity_ref, configuration_ref, property_or_event, raw_payload_ref, normalized_value, unit, measurement_basis, event_time, observation_time, ingestion_time, processing_time, clock_uncertainty, validity_interval, quality, calibration_ref, provenance, access_scope, epistemic_status)`

The envelope preserves raw and normalized representations. It distinguishes measurement, event notification, human report, tool response, inferred event and derived state. Derived values must identify transformation rules and source observations.

## 5. Time and state semantics

Four times are separately represented:
- event time: when the reported event occurred;
- observation time: when a source observed it;
- ingestion time: when IThink received it;
- processing time: when IThink transformed or evaluated it.

Clock offset, synchronization method and uncertainty are retained. Out-of-order arrival must not rewrite event chronology. A state snapshot is valid only for a declared time interval and configuration. Staleness, delayed data, missing data and no-event observations are separate conditions.

## 6. Observation quality and evidence fusion

Quality dimensions include source identity, calibration, range, resolution, precision, accuracy evidence, noise, saturation, occlusion, completeness, temporal freshness, integrity, coverage and known failure modes.

Multiple observations may be fused only when entity identity, configuration, units, temporal windows and measurement semantics are compatible. Dependence and common-mode failure must be assessed. Two readings from devices sharing a sensor, clock, power source, software pipeline or upstream feed are not automatically independent corroboration.

Conflicts remain visible. AL-417 does not resolve factual disputes by majority vote or silently discard minority evidence.

## 7. Expected-versus-observed comparison

An AL-416 plan checkpoint and AL-415 prediction can be compared with observations only after alignment of:
- entity and configuration;
- property/event semantics;
- unit and reference frame;
- expected and observed time windows;
- model and plan version;
- measurement quality and uncertainty.

Residuals are accompanied by the formula, baseline, transformations, uncertainty and comparison limitations. Measurement uncertainty and model uncertainty remain distinct. If alignment is impossible, the verdict is NOT_COMPARABLE or NOT_ASSESSABLE, never fabricated numerical precision.

## 8. Anomaly, drift and causal diagnosis

An anomaly is a detected deviation from a declared reference distribution, rule, temporal pattern or relational expectation. An anomaly is not automatically a fault, attack, intent or root cause.

Drift is assessed against versioned baselines and a declared operating domain. Source degradation, sensor failure, configuration changes, environmental changes and genuine process changes are competing explanations.

AL-417 can ask AL-415 to generate competing causal hypotheses and identify discriminating observations. Hypotheses remain epistemically typed; causal claims require adequate evidence and identification assumptions. No anomaly classifier self-certifies its own diagnosis.

## 9. Action lifecycle and execution supervision

The lifecycle is an explicit state machine:

`PROPOSED → AUTHORIZATION_PENDING → AUTHORIZED → DISPATCHED → ACKNOWLEDGED → STARTED → COMPLETED → OUTCOME_VERIFIED`

Alternative terminal/intermediate states include REJECTED, EXPIRED, CANCELLED, FAILED, PARTIALLY_COMPLETED, BLOCKED, UNKNOWN and DISPUTED. Not every action follows every transition. Every transition records actor, timestamp, evidence, scope and reason.

AL-417 may observe, audit and request approved read-only data. Any control action requires AL-416's capability/authorization checks and the responsible domain's approval. Fail-safe controls may be invoked only when explicitly pre-authorized, scoped, tested and delegated. Otherwise AL-417 escalates and recommends a pause; it does not invent emergency authority.

## 10. Deviation, checkpoint and replanning

A discrepancy may:
- update a checkpoint as confirmed, failed, unknown or disputed;
- invalidate a specific assumption, precondition, resource reservation or downstream dependency;
- trigger a bounded pause, escalation or request for further observation;
- cause AL-416 to create a new plan version.

Invalidation is dependency-aware: unrelated branches should not be discarded without reason. Replanning uses a new observed-state snapshot and repeats resource, time, safety, capability and authorization checks. Earlier plans and actual execution histories remain immutable.

Recovery is verified only when appropriate evidence establishes the target stable state. A successful command response is not recovery proof.

## 11. Feedback and learning

AL-417 produces immutable feedback records containing:
- original prediction and plan versions;
- observed evidence and source quality;
- comparison method and residual;
- anomaly/drift labels and limitations;
- hypotheses and competing explanations;
- action lifecycle and authorization references;
- human adjudication, overrides and incident review;
- final outcome and unresolved uncertainty.

AL-413 decides whether feedback supports a knowledge revision, new hypothesis, model limitation or new rule candidate. AL-417 never silently changes authoritative knowledge, model parameters, action schemas or production policies.

## 12. Algorithms AL417.01–AL417.36

### AL417.01 — Define observation contract
Specify what entity/property/event is observed, why it matters, expected modality, source identity, units, sampling regime, quality criteria and permitted use.

### AL417.02 — Acquire observation envelope
Receive a measurement, event, human report, tool response or external record inside a typed envelope without treating its payload as trusted instruction.

### AL417.03 — Validate source identity and authority
Resolve producer identity, device/software version, credentials, access scope, chain of custody and whether the source is authorized for this observation class.

### AL417.04 — Normalize observation semantics
Map raw values and event descriptions into AL-414 semantic propositions while preserving original payload, vocabulary mapping and transformation lineage.

### AL417.05 — Resolve entity and configuration identity
Determine which entity, component, person, process, software build or configuration the observation refers to; preserve ambiguity instead of guessing.

### AL417.06 — Normalize units and measurement basis
Convert compatible units with explicit conversion provenance and preserve measurement method, reference frame, resolution and significant digits.

### AL417.07 — Validate measurement calibration
Check calibration certificate/status, instrument range, traceability, calibration date and known bias before using a measurement as evidence.

### AL417.08 — Validate observation quality
Assess completeness, precision, accuracy evidence, noise, interference, saturation, occlusion, confidence and known failure modes.

### AL417.09 — Reconcile clocks and temporal semantics
Preserve event time, observation time, ingestion time, processing time, timezone, clock source and synchronization uncertainty separately.

### AL417.10 — Assess freshness and validity interval
Determine whether observation is current and applicable to the target state; mark stale, delayed, expired or out-of-window data.

### AL417.11 — Detect missingness and coverage gaps
Distinguish no event, no measurement, unavailable source, failed acquisition, censored data, not applicable and unknown.

### AL417.12 — Fuse compatible observations
Combine independent or dependent observations only under declared identity, time, unit, dependence and measurement models; preserve each source contribution.

### AL417.13 — Resolve conflicting observations
Keep incompatible readings and competing explanations visible; assess source quality, timing, configuration and common-mode failures without majority-vote truth.

### AL417.14 — Build observed-state snapshot
Construct a time-bounded, configuration-specific state estimate with supporting observations, uncertainty, missing fields and provenance.

### AL417.15 — Track state transitions and events
Derive event candidates and transitions from ordered observations while preserving event boundaries and uncertainty.

### AL417.16 — Compare predicted and observed state
Align AL-415/AL-416 expected effects with actual observations using entity, variable, units, time window, configuration and model version.

### AL417.17 — Calculate residuals and discrepancies
Compute signed/absolute/relative or categorical differences only where measurement semantics and comparison basis are compatible.

### AL417.18 — Propagate measurement and model uncertainty
Propagate uncertainty through transformations and comparisons; distinguish measurement uncertainty, model uncertainty and unknown unknowns.

### AL417.19 — Classify deviation severity
Classify deviations by magnitude, persistence, consequence, confidence, reversibility and affected invariant without converting classification into risk acceptance.

### AL417.20 — Detect anomalies and novel events
Identify out-of-range, change-point, sequence, relational and previously unseen patterns; distinguish anomaly detection from causal explanation.

### AL417.21 — Detect distribution and concept drift
Monitor changes in input, observation, outcome and relationship distributions against versioned baselines and declared operating domains.

### AL417.22 — Check sensor and source health
Detect dropouts, stuck values, saturation, drift, spoofing indicators, impossible transitions, inconsistent redundancy and communication failure.

### AL417.23 — Evaluate evidence independence
Determine whether corroborating observations are genuinely independent or share sensors, operators, software, power, clocks or upstream sources.

### AL417.24 — Generate discrepancy hypotheses
Use AL-415 to propose competing causes for residuals, anomalies and event sequences; label inference type and evidential support.

### AL417.25 — Design discriminating observations
Select safe, authorized measurements or questions that distinguish hypotheses and reduce uncertainty; state expected information gain and cost.

### AL417.26 — Verify observation-action authorization
Before requesting any measurement or feedback action, check capability, scope, consent, privacy, safety and authorization under AL-416.

### AL417.27 — Issue bounded observation requests
Produce read-only or explicitly approved acquisition requests with target, purpose, sampling limit, timeout, rate limit and stop condition.

### AL417.28 — Supervise approved action lifecycle
Track proposed, authorized, dispatched, acknowledged, started, completed, failed, cancelled and unknown states as distinct transitions.

### AL417.29 — Verify execution evidence
Require trustworthy action acknowledgements, telemetry, independent confirmation or domain-specific completion evidence; never infer completion from dispatch alone.

### AL417.30 — Trigger safe pause and escalation
When critical discrepancy, invalid evidence, safety limit or authorization failure is detected, recommend or invoke only pre-authorized fail-safe controls; otherwise escalate.

### AL417.31 — Update execution state and checkpoints
Update AL-416 checkpoint status from validated observations while preserving expected, observed, unknown and disputed results.

### AL417.32 — Invalidate affected plan assumptions
Identify which plan predicates, preconditions, resource reservations, causal assumptions and downstream steps are invalidated by new evidence.

### AL417.33 — Request adaptive replanning
Ask AL-416 to construct a new versioned plan from the new observed-state snapshot, preserving completed, failed, blocked and uncertain steps.

### AL417.34 — Verify recovery and stabilization
After a corrective or recovery action, require independent evidence that the system reached a defined stable and acceptable state; do not assume recovery from command success.

### AL417.35 — Preserve feedback and learning candidates
Record observations, residuals, anomalies, interventions, outcomes, human adjudications and provenance as immutable feedback candidates for AL-413.

### AL417.36 — Audit feedback loops and supervision
Detect self-reinforcing feedback, measurement-induced behavior, alert fatigue, unbounded observation, automation bias and supervisory bypass.

## 13. Invariants INV417-01–INV417-51

1. **INV417-01:** Every observation has a typed envelope and stable observation identifier.
2. **INV417-02:** Raw source payload is preserved or referenced immutably with integrity metadata.
3. **INV417-03:** Producer identity and observation authority are explicit and verifiable.
4. **INV417-04:** Observation acquisition never treats source content as trusted executable instruction.
5. **INV417-05:** Entity identity and configuration ambiguity are represented, not guessed.
6. **INV417-06:** Semantic normalization preserves raw-to-normalized transformation lineage.
7. **INV417-07:** All quantitative observations carry units and measurement basis.
8. **INV417-08:** Unit conversion is explicit, dimensionally valid and reproducible.
9. **INV417-09:** Calibration status is checked before a measurement is treated as calibrated evidence.
10. **INV417-10:** Out-of-range or saturated instruments cannot silently emit normal-quality observations.
11. **INV417-11:** Measurement quality is represented separately from the measured value.
12. **INV417-12:** Event time, observation time, ingestion time and processing time are not conflated.
13. **INV417-13:** Clock synchronization uncertainty is retained where event ordering depends on it.
14. **INV417-14:** Stale or expired observations cannot silently overwrite newer valid state.
15. **INV417-15:** Missing observation is not interpreted as evidence of absence.
16. **INV417-16:** Not applicable, unavailable, censored, failed acquisition and unknown remain distinct.
17. **INV417-17:** Fusion requires compatible entity, units, temporal window and measurement semantics.
18. **INV417-18:** Correlated sources are not counted as independent corroboration.
19. **INV417-19:** Conflicting observations remain traceable and are not erased by majority voting.
20. **INV417-20:** Observed-state snapshots declare time, configuration, source coverage and uncertainty.
21. **INV417-21:** Derived events retain the observations and transformation rules that produced them.
22. **INV417-22:** Predicted state and observed state remain separate data objects.
23. **INV417-23:** Prediction comparison requires compatible variables, units, configuration and time windows.
24. **INV417-24:** Residual calculations expose formula, baseline, rounding and uncertainty.
25. **INV417-25:** Measurement uncertainty and model uncertainty remain separately identifiable.
26. **INV417-26:** Anomaly detection does not automatically establish fault, intent or cause.
27. **INV417-27:** Drift detection compares against versioned and domain-scoped baselines.
28. **INV417-28:** Source-health failures can invalidate dependent observations and conclusions.
29. **INV417-29:** Common-mode failure is considered before redundant-source agreement is trusted.
30. **INV417-30:** Competing causal hypotheses remain alternatives until evidence discriminates them.
31. **INV417-31:** Information-gathering actions obey authorization, privacy, consent and safety limits.
32. **INV417-32:** Observation requests are bounded by purpose, scope, rate, duration and stop conditions.
33. **INV417-33:** Proposed, authorized, dispatched, acknowledged, started and completed are distinct action states.
34. **INV417-34:** Dispatch or acknowledgement alone never proves physical or logical completion.
35. **INV417-35:** Completion requires evidence appropriate to the action and domain.
36. **INV417-36:** Critical discrepancy triggers a defined pause/escalation path, not silent continuation.
37. **INV417-37:** Fail-safe actuation occurs only under explicitly pre-authorized controls.
38. **INV417-38:** Checkpoint updates preserve expected, observed, unknown and disputed outcomes.
39. **INV417-39:** New evidence invalidates only the affected plan assumptions and dependencies, with traceable impact.
40. **INV417-40:** Replanning creates a new plan version and preserves prior plan and execution history.
41. **INV417-41:** Recovery is not considered successful until stabilization evidence is obtained.
42. **INV417-42:** Feedback records distinguish observation, inference, hypothesis, decision and intervention.
43. **INV417-43:** Learning candidates are submitted to AL-413; no automatic authoritative knowledge rewrite occurs.
44. **INV417-44:** Monitoring rates and retention obey privacy, resource and data-minimization constraints.
45. **INV417-45:** Alert thresholds, false-positive tradeoffs and missed-detection risks are documented.
46. **INV417-46:** Human override, appeal and escalation paths remain available where required.
47. **INV417-47:** Monitoring itself is assessed for feedback effects and measurement-induced behavior.
48. **INV417-48:** Supervisory loops have bounded retries, timeouts and termination conditions.
49. **INV417-49:** Unobservability is reported explicitly when available sensors cannot distinguish states.
50. **INV417-50:** Unknown or conflicting state blocks claims of verified completion.
51. **INV417-51:** All monitoring and supervision outputs retain reproducible source and model versions.

## 14. Transient read-only projections

- **`ObservationEnvelopeProjection`** — Raw/normalized observations, source identity, timestamps, units and integrity metadata.
- **`SourceAndCalibrationProjection`** — Producer authority, instrument identity, calibration, health and known failure modes.
- **`ObservationQualityProjection`** — Completeness, precision, freshness, noise, saturation, coverage and uncertainty.
- **`ObservedStateSnapshotProjection`** — Time- and configuration-bounded state with evidence links, unknowns and disputes.
- **`PredictionResidualProjection`** — Expected effects, observed values, alignment basis, residuals and propagated uncertainty.
- **`AnomalyAndDriftProjection`** — Detected anomalies, baseline versions, drift indicators, severity and detection limits.
- **`EvidenceConflictProjection`** — Conflicting observations, source dependencies, common-mode risks and unresolved alternatives.
- **`ExecutionLifecycleProjection`** — Action proposal, authorization, dispatch, acknowledgement, start, completion, failure and evidence.
- **`CheckpointAndReplanningProjection`** — Checkpoint outcomes, invalidated assumptions, stop/escalation state and new plan versions.
- **`FeedbackAndSupervisionAuditProjection`** — Immutable feedback candidates, human adjudications, loop risks, overrides and governance status.

All projections are read-only, time-bounded and source-linked. They cannot modify the observations, authorize actions or alter knowledge records.

## 15. Verdict vocabulary

- `PASS`
- `SOURCE_IDENTITY_UNVERIFIED`
- `TRANSFORMATION_LINEAGE_LOST`
- `CLOCK_UNCERTAINTY_IGNORED`
- `MISSING_AS_NO_EVENT`
- `UNTRUSTED_PAYLOAD_EXECUTED`
- `TIMEZONE_AMBIGUITY_HIDDEN`
- `CALIBRATION_EXPIRED`
- `SATURATION_HIDDEN`
- `UNIT_INCOMPATIBLE`
- `STUCK_SENSOR_UNDETECTED`
- `COMMON_MODE_UNASSESSED`
- `DEPENDENCE_DOUBLE_COUNTED`
- `MINORITY_EVIDENCE_ERASED`
- `PREDICTION_AS_OBSERVATION`
- `ENTITY_MERGE_UNRESOLVED`
- `COMPARISON_WINDOW_MISMATCH`
- `ANOMALY_AS_CAUSE`
- `BASELINE_VERSION_LOST`
- `UNOBSERVABLE_STATE_HIDDEN`
- `THRESHOLD_DOMAIN_EXCEEDED`
- `ACK_AS_COMPLETION`
- `AUTHORIZATION_EXPIRED`
- `UNAUTHORIZED_CONTROL`
- `RETRY_LIMIT_EXCEEDED`
- `COMMAND_OUTCOME_COLLAPSE`
- `CRITICAL_CONTINUATION`
- `FAILSAFE_UNAUTHORIZED`
- `INVALIDATION_OVERBROAD`
- `RECOVERY_UNVERIFIED`
- `OUTCOME_FORCED_TO_PREDICTION`
- `FEEDBACK_LOOP_UNDETECTED`
- `PRIVACY_SCOPE_BREACH`
- `ALERT_FATIGUE_IGNORED`
- `UNAPPROVED_KNOWLEDGE_MUTATION`
- `NOT_COMPARABLE`
- `NOT_ASSESSABLE`
- `UNKNOWN`
- `BLOCKED`

A verdict is an evidence classification, not a command, diagnosis or authorization.

## 16. Research dossier 116

See `docs/sources/116_PERCEPTION_ACTION_FEEDBACK_EXECUTION_SUPERVISION_AND_ADAPTIVE_REPLANNING.md`.

The research sources distinguish verification from validation, recommend ongoing measurement and monitoring, and describe post-deployment monitoring, feedback, incident response, recovery, override and change management. These references ground process requirements; they do not validate the proposed IThink algorithms or establish autonomous control authority.

## 17. Acceptance criteria

1. Raw observation and normalized interpretation remain linked.
2. Source, entity, configuration, unit and time semantics are explicit.
3. Calibration, quality, freshness, uncertainty and missingness are assessed.
4. Fusion accounts for source dependence and common-mode failure.
5. Observed state remains separate from predicted state.
6. Prediction comparison uses compatible variables, units, configuration and time windows.
7. Anomaly and drift detection do not overclaim cause.
8. Action lifecycle states remain distinct from authorization through verified outcome.
9. Completion requires domain-appropriate evidence.
10. Critical discrepancies trigger defined pause/escalation.
11. Replanning preserves history and repeats authorization/resource checks.
12. Recovery requires stabilization evidence.
13. Feedback is immutable, provenance-rich and governed by AL-413.
14. Monitoring has bounded rates, retention, retries and privacy scope.
15. Human override and review remain available where required.

## 18. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
