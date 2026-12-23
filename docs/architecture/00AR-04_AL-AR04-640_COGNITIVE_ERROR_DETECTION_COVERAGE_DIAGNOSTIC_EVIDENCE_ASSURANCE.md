# AL-AR04-640 — Cognitive Error-Detection Coverage, Diagnostic Evidence and Observability Assurance

**Stage:** AL-AR04-640  
**Maturity:** L1 documentary, read-only cross-owner assurance specification  
**Parent:** AL-AR04-639 / PR #407  
**Identity rule:** one Cognitive Identity, one shared cognitive memory, canonical owner boundaries  
**Authority:** assessment and evidence routing only; no detection engine, diagnosis engine, correction authority or runtime control is introduced.

## 1. Purpose

AL-640 assesses whether the unified cognitive architecture can know the limits of its own error-detection coverage. It examines the evidence chain from a declared cognitive transition and a possible failure mode through instrumentation, signal acquisition, detector output, triage, diagnostic hypothesis and accountable owner disposition.

The central question is not merely whether an alert exists. It is whether the architecture can distinguish:
- no error detected;
- no detector exists for this transition;
- the transition was not observed;
- evidence was collected but lost, filtered, delayed or inaccessible;
- a detector ran but was outside its validated operating envelope;
- an anomaly was detected but its cause is unknown;
- a cause was proposed but not independently established;
- a fault was confirmed by an accountable canonical owner.

A negative result is meaningful only when the relevant detection opportunity, observation path, detector applicability and evidence quality are established. Absence of an alert is never, by itself, evidence of absence of an error.

## 2. Repository audit and canonical ownership

AL-640 is deliberately narrower than existing mechanisms:

| Existing owner | Existing responsibility retained | AL-640 boundary |
|---|---|---|
| AL-631.13 / .33 / .73 | Contradiction classification; correction/retraction lineage; discrepancy-to-causal-analysis and model-revision continuity | Audits whether detection opportunities and evidence supporting those findings were observable and adequately covered; does not classify the substantive contradiction, correct it or attribute its cause. |
| AL-600 | Knowledge revision coordination, dependency impact, revalidation requests, historical consistency and post-revision regression monitoring | Does not open or coordinate revision cases, compute authoritative impact closure, invalidate knowledge or propagate corrections. |
| AL-632 | Cognitive identity, shared-state continuity, concurrent writes and integration conflicts | Checks observability of relevant transitions and evidence handoffs; does not coordinate concurrency or resolve conflicts. |
| AL-633 | Executive attention, metacognitive regulation, confidence and error/counterevidence monitoring | Audits evidence coverage and detector claims; does not own attention, confidence or executive control. |
| AL-634 | Self-model, introspective observability, capability limits and self-explanation | Does not create or revise the self-model; assesses the evidence quality and coverage bounds behind observability claims. |
| AL-637 | Causal explanation faithfulness and mechanism-to-claim alignment | Does not generate causal explanations; checks that detection and diagnostic stages are not conflated and that evidence limits remain explicit. |
| AL-638 / AL-639 | Normative continuity and intent preservation | Checks whether detector outputs preserve relevant context and status semantics; does not re-decide values, intent, goals or permissions. |
| AL-588 / AL-635 | Learning, evidence admission and competence promotion assurance | Does not learn from incidents, promote skills or modify memory. |

**Accepted gap:** the repository specifies many local and cross-owner integrity, introspection, causal-analysis and revision mechanisms, but lacks one explicit assurance contract for the *coverage and observability of error detection itself*: the denominator of detectable transitions, false-negative blind spots, signal missingness, detector applicability, calibration evidence, common-mode dependencies and temporal detection limits. AL-640 assesses this gap without becoming another detector or incident manager.

## 3. Core semantic distinctions

1. **No alert ≠ no fault.** A negative detection is bounded by the detector's declared coverage, sensitivity, instrumentation and operating envelope.
2. **No signal ≠ negative signal.** Missing, inaccessible, filtered, delayed, malformed and genuinely absent observations are different states.
3. **Anomaly ≠ error.** A deviation may be expected variation, a real mechanism change, measurement error, distribution shift or unknown.
4. **Detection ≠ diagnosis ≠ causal attribution.** An alert establishes only what its rule and evidence support.
5. **Multiple detectors ≠ independent evidence.** Shared data, models, prompts, parsers, clocks or evaluators can create common-mode failure.
6. **Metric ≠ coverage.** Aggregate accuracy can hide rare-event false negatives, subgroup gaps and unobserved task families.
7. **Recovery ≠ detection.** A system returning to normal does not prove that the fault was observed or correctly diagnosed.
8. **Unknown ≠ false.** NOT_OBSERVABLE, NOT_TESTED, OUT_OF_SCOPE and NO_FAULT_FOUND remain distinct.
9. **Assessment ≠ authority.** AL-640 cannot trigger, suppress, escalate, repair, roll back, authorize or execute an action.

## 4. Assessment object and finding vocabulary

The assessment object is an owner-referenced detection opportunity, not a new persistent record. A disposable assessment view may join:
- Cognitive Identity and system/configuration revision;
- task/episode and declared operating envelope;
- cognitive transition and possible error class;
- detector identity/version and declared detection claim;
- signal source, provenance, transformations and temporal semantics;
- detection output, threshold, abstention and status;
- diagnostic hypotheses, counterevidence and owner disposition;
- evaluation protocol, adjudication and performance evidence;
- dependencies and common-mode risks;
- missingness, coverage exclusions and unresolved unknowns.

Permitted findings include COVERED_WITH_EVIDENCE, COVERED_UNTESTED, PARTIALLY_COVERED, NOT_COVERED, NOT_OBSERVABLE, SIGNAL_MISSING, SIGNAL_DEGRADED, OUT_OF_ENVELOPE, DETECTOR_NOT_RUN, DETECTED_UNATTRIBUTED, MULTIPLE_PLAUSIBLE_CAUSES, NOT_IDENTIFIABLE, CALIBRATION_UNSUPPORTED, COMMON_MODE_EXPOSURE, TEMPORAL_GAP, OWNER_DISPOSITION_PENDING and ASSESSMENT_INCOMPLETE.

These are assessment findings only. They do not overwrite owner-native detector, incident, belief, memory, model, action or revision statuses.

## 5. Eight detailed read-only procedures

### AL640.01 — Detection-domain and claim baseline

**Purpose:** Pin the cognitive episode, task scope, risk class and exact claim or state transitions whose errors should be detectable.

**Inputs:** Episode/task contract; canonical owner inventory; input/output contracts; declared monitoring and verification claims; operating envelope.

**Operations:**
1. Resolve one Cognitive Identity and exact system/configuration revisions; pin episode boundaries and intended use.
2. Enumerate owner-native cognitive transitions and error classes declared detectable; do not infer coverage from component presence.
3. Map each detection claim to observable signals, source, sampling/trigger conditions and accountable owner.
4. Separate detection, diagnosis, correction, prevention and escalation capabilities; never treat one as another.
5. Record uncovered transitions, exclusions, assumptions, resource limits and evidence freshness.
6. Issue a bounded baseline with coverage denominator, unknown regions and owner-routed gaps.

**Output:** Bounded detection-coverage baseline with explicit in-scope, excluded and NOT_OBSERVABLE regions.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.02 — Signal provenance and observability fidelity

**Purpose:** Assess whether signals used to detect cognitive faults faithfully represent the underlying event and retain provenance.

**Inputs:** Instrumented events; source spans; event schemas; clocks; sampling policies; trace IDs; owner receipts; process instrumentation limits.

**Operations:**
1. Pin signal source, producer, instrumentation version, collection path and event-time/record-time semantics.
2. Verify event identity, context, task lineage, actor/owner, configuration and source revision are retained.
3. Trace transformations, aggregation, filtering, redaction, sampling, buffering and dropped-event paths.
4. Distinguish absent signal, not collected, filtered, delayed, inaccessible, malformed and not applicable.
5. Assess whether instrumentation changes the process or introduces observer effects and shared failure modes.
6. Report signal lineage, fidelity limits, missingness type and NOT_OBSERVABLE boundaries.

**Output:** Signal-fidelity assessment separating direct observation, transformed telemetry, inference and narrative reconstruction.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.03 — Detection coverage and blind-spot analysis

**Purpose:** Assess false-negative exposure and unobserved cognitive regions across the complete cognitive cycle.

**Inputs:** Detection rules/claims; transition inventory; known incidents; test/evaluation records; instrumentation map; task-family coverage.

**Operations:**
1. Construct a denominator from declared cognitive transitions and error classes, not only available telemetry.
2. Map each transition and error class to a detector, trigger, evidence source and owner.
3. Check task, modality, language, tool, environment, load, concurrency and distribution-shift coverage.
4. Identify blind spots caused by uninstrumented handoffs, silent failures, missing outputs and unobserved internal operations.
5. Compare known incident/near-miss history with detector coverage and unresolved detection gaps.
6. Report coverage bounds and residual false-negative exposure without claiming exhaustive detection.

**Output:** Coverage matrix with observed, tested, inferred, untested, unobservable and out-of-scope regions.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.04 — Detection versus diagnosis versus attribution

**Purpose:** Verify that alarms, anomalies, contradictions, root-cause hypotheses and confirmed causes remain distinct.

**Inputs:** Alerts; anomaly records; contradiction findings; diagnostic hypotheses; causal evidence; owner decisions; uncertainty and counterevidence.

**Operations:**
1. Classify the initial signal as symptom, anomaly, contradiction, policy violation, missing evidence or confirmed failure.
2. Verify that detection thresholds and rules do not silently assert a cause or severity beyond their evidence.
3. Inspect hypothesis generation for alternatives, common causes, measurement faults, mechanism shifts and interactions.
4. Require discriminating evidence or an explicit MULTIPLE_PLAUSIBLE_CAUSES / NOT_IDENTIFIABLE disposition.
5. Trace cause acceptance to the canonical causal owner and independent evidence where required.
6. Report each stage separately: detected, triaged, hypothesized, attributed, confirmed, unresolved.

**Output:** Typed diagnostic-state assessment with competing hypotheses and non-identifiability preserved.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.05 — False-positive, false-negative and calibration evidence

**Purpose:** Assess whether detector performance claims are measured against suitable independent outcomes and applicable populations.

**Inputs:** Labeled evaluation sets; adjudication protocols; confusion matrices; prevalence; thresholds; calibration and drift reports.

**Operations:**
1. Pin detector/model/rule version, task population, environment, time window and evaluation protocol.
2. Verify label provenance, adjudicator independence, disagreement handling and leakage controls.
3. Assess false-positive, false-negative, precision, recall and base-rate effects separately.
4. Check threshold selection, calibration, abstention and severity mapping against intended use.
5. Inspect subgroup, rare-event, temporal, adversarial and distribution-shift limitations.
6. Report only supported metrics with confidence bounds and unresolved measurement bias.

**Output:** Performance-evidence assessment with uncertainty, base rates, class-specific errors and applicability limits.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.06 — Common-mode failure and diagnostic independence

**Purpose:** Assess whether multiple detection channels provide genuinely distinct evidence or share the same blind spots.

**Inputs:** Detector dependencies; shared models/data/prompts/tools; common instrumentation; evaluators; failure incidents; independence claims.

**Operations:**
1. Enumerate detectors, data sources, models, preprocessors, evaluators and operational dependencies.
2. Trace shared training/evaluation data, prompts, models, parsers, clocks, credentials, networks and runtime components.
3. Distinguish organizational plurality, implementation diversity and evidential independence.
4. Assess correlated omissions, shared blind spots, cascading failures and circular validation.
5. Verify that ensemble votes or repeated copies are not misrepresented as independent corroboration.
6. Report independence class, dependency evidence and unresolved common-mode risk.

**Output:** Dependency-aware independence assessment and common-mode exposure report.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.07 — Detection latency, persistence and recovery observability

**Purpose:** Assess whether transient, delayed, intermittent and recurrent faults remain detectable over time without conflating event and record time.

**Inputs:** Event streams; timestamps; sampling intervals; alert latency; queue/drop metrics; retry/recovery traces; AL-636 temporal receipts.

**Operations:**
1. Pin event-time, record-time, processing-time and clock-uncertainty semantics.
2. Assess sampling frequency, detection delay, aggregation windows and transient-event loss.
3. Verify late/out-of-order events, retries, deduplication, buffering and backpressure treatment.
4. Distinguish recovered, masked, intermittent, persistent and not-observed states.
5. Check alert suppression, cooldowns, rate limits and recovery signals for silent masking.
6. Report temporal detection limits and unresolved gaps without changing incident or revision state.

**Output:** Temporal observability report covering latency, persistence, ordering, recurrence and missing intervals.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

### AL640.08 — Integrated detection assurance and owner handoff

**Purpose:** Verify end-to-end traceability from a cognitive fault signal to a bounded, accountable owner disposition without taking corrective authority.

**Inputs:** Coverage baseline; signal lineage; detector results; diagnostic records; calibration; independence; temporal evidence; owner receipts.

**Operations:**
1. Reconstruct one episode across perception, representation, memory, reasoning, goals, planning, decision, action and feedback.
2. Verify each handoff preserves event identity, context, uncertainty, source and status semantics.
3. Check that missing evidence is not converted into a negative finding and that NOT_STARTED is not PASS.
4. Trace findings to canonical owners while preserving their decision and mutation authority.
5. Verify closure evidence, unresolved/declined handoffs, reopening triggers and historical state.
6. Issue a bounded integrated assessment; never change canonical knowledge, policy, plan, authorization or execution.

**Output:** Integrated read-only assurance dossier with findings, coverage limits, unresolved gaps and owner routing.

**Failure and recovery:** Preserve the original evidence and failed assessment attempt. If owner data, instrumentation, denominator or applicability cannot be established, return an explicit incomplete/unknown finding; never infer a negative result or mutate the canonical owner record.

**Verification obligation:** An independent reviewer can reconstruct the detection opportunity, signal lineage, detector applicability, coverage limitation and final bounded finding from pinned owner-native evidence.

## 6. Global invariants

- Every assessment is bound to one Cognitive Identity, exact system and detector revisions, task context, time interval and declared operating envelope.
- Coverage denominators are derived from declared transitions and error classes, not from whatever telemetry happens to exist.
- Missing or inaccessible signals never become evidence of no fault.
- Detection, diagnosis, causal attribution, correction and prevention remain distinct.
- Detector performance claims require versioned evaluation data, label provenance, adjudication protocol and applicable population.
- Aggregate performance never conceals rare-event, subgroup, task-family or temporal false-negative exposure.
- Correlated detectors are not counted as independent corroboration.
- Every unknown dependency, unobserved transition and out-of-envelope region remains explicit.
- No detector threshold, alert, diagnosis or assessment finding can grant action authority.
- All findings preserve source versions and historical context; no retroactive rewrite is allowed.

## 7. Required owner interfaces and evidence

AL-640 consumes read-only owner-native references and receipts. It does not prescribe a new global telemetry schema or event bus. Each source must declare its native identifier, owner, revision, access boundary, temporal semantics, evidence class and known omissions. Where an owner cannot expose a required signal, the result is NOT_OBSERVABLE or ASSESSMENT_INCOMPLETE, not a fabricated estimate.

Minimum evidence classes:
- direct instrumented event with source and configuration lineage;
- transformed or aggregated telemetry with complete transformation disclosure;
- owner-authored detector result and exact detector revision;
- independently adjudicated evaluation result;
- inferred or reconstructed event with method and uncertainty;
- explicit missingness / non-observability declaration.

## 8. Failure handling

Failures include detector identity mismatch, missing denominator, instrumentation gap, clock ambiguity, dropped signal, inaccessible owner, label leakage, shared evaluator dependency, out-of-envelope use, unsupported threshold, incomplete incident history and contradictory owner receipts. Recovery is assessment-only: retain the failed attempt, narrow the claim, request missing owner evidence through existing channels and issue a new versioned assessment. No automatic detector repair, data backfill, model update, alert dispatch or owner-state mutation is permitted.

## 9. Explicit non-goals

AL-640 creates no detector, anomaly detector, contradiction solver, causal reasoner, incident manager, root-cause engine, observability platform, telemetry pipeline, event broker, monitoring dashboard, confidence estimator, calibration service, evidence graph, dependency store, memory, learner, revision coordinator, scheduler, action controller or authorization service. It does not inspect hidden model states without instrumentation, infer consciousness, guarantee detection of all unknown unknowns, prove absence of faults, change thresholds, suppress alerts, correct knowledge or certify safety.

## 10. Maturity and acceptance gate

**Maturity: L1 documentary assurance specification only.** All EXP-640 scenarios are NOT_STARTED. Structural checks establish document shape and identifier integrity only; they do not establish detector quality, runtime observability, empirical sensitivity, false-negative rate, causal correctness, formal proof, safety or AGI. No tests, benchmarks, runtime integrations, SQL migrations, CI workflows or GitHub Actions are included or run.

Acceptance requires: eight complete read-only procedures; 64 unique sequential invariants; eight unique read-only projections; 32 complete validation scenarios explicitly NOT_STARTED; Research 232 indexed; canonical owner boundaries verified; and all claims explicitly bounded by evidence and observability.
