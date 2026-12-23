# AL-640 — Invariants and Read-Only Projections

## 1. Invariants

- **INV-640-001 — Identity and scope:** Each finding is pinned to one Cognitive Identity, task episode, system revision and declared assessment purpose.
- **INV-640-002 — Detection opportunity denominator:** The denominator includes every in-scope transition/error-class pair, including those with no detector or telemetry.
- **INV-640-003 — Transition inventory:** Transition inventories identify producer, consumer, state boundary and expected evidence for each cognitive handoff.
- **INV-640-004 — Error-class coverage:** Error classes remain typed; a detector for one class cannot imply coverage of another.
- **INV-640-005 — Detector identity:** Detector identity includes implementation, configuration, threshold, model/rule and deployment revision.
- **INV-640-006 — Operating-envelope applicability:** Coverage claims are limited to the validated task, environment, modality, load and data envelope.
- **INV-640-007 — Negative-result semantics:** A no-alert result is negative evidence only when the detector ran, was applicable and had adequate signal access.
- **INV-640-008 — Unknown and unobserved states:** Unknown, unobserved, untested and not-applicable states are never collapsed into false or pass.
- **INV-640-009 — Signal source provenance:** Every signal resolves to its producing owner, source artifact, collection point and revision.
- **INV-640-010 — Signal transformation lineage:** Every transformation from raw event to detector input is disclosed and reproducible within available evidence.
- **INV-640-011 — Event identity continuity:** Event identity and cognitive episode lineage survive handoffs, aggregation and correlation.
- **INV-640-012 — Temporal semantics:** Event-time, record-time and processing-time remain distinct with clock uncertainty preserved.
- **INV-640-013 — Sampling and filtering disclosure:** Sampling, filtering and redaction policies are recorded so missing evidence is not silently interpreted.
- **INV-640-014 — Signal loss classification:** Signal loss distinguishes not emitted, not collected, dropped, filtered, delayed, inaccessible and malformed.
- **INV-640-015 — Observer effects:** Instrumentation-induced behavior changes and observer effects are disclosed where known.
- **INV-640-016 — Access and privacy boundaries:** Read-only assessment respects privacy, access controls and owner-defined visibility limits.
- **INV-640-017 — Coverage matrix completeness:** Coverage matrices include explicit in-scope and excluded transition/error-class pairs.
- **INV-640-018 — Task-family coverage:** Task-family coverage is not generalized from one task or benchmark to unrelated task families.
- **INV-640-019 — Modality and language coverage:** Language and modality coverage is stated separately when detector performance may differ.
- **INV-640-020 — Tool and environment coverage:** Tool and environment coverage includes versioned integrations and external dependency boundaries.
- **INV-640-021 — Concurrency and load coverage:** Concurrency and load coverage includes race, overlap, saturation and context-switching conditions where applicable.
- **INV-640-022 — Distribution-shift coverage:** Distribution shift is an explicit coverage limitation and triggers no automatic confidence carryover.
- **INV-640-023 — Known incident coverage:** Known incidents and near misses are compared with the declared detector coverage map.
- **INV-640-024 — Unknown unknown limits:** No finite inventory is represented as proof that all unknown unknowns have been discovered.
- **INV-640-025 — Detection and diagnosis separation:** Detection output is not relabeled as diagnosis, causal attribution or confirmed root cause.
- **INV-640-026 — Symptom and cause distinction:** An observed symptom is not promoted to a causal claim without causal-owner evidence.
- **INV-640-027 — Alternative hypotheses:** Competing explanations and counterevidence remain visible until the canonical owner disposition.
- **INV-640-028 — Measurement versus mechanism anomaly:** Measurement error is distinguished from a genuine change in the generating mechanism when evidence permits.
- **INV-640-029 — Causal identifiability:** Non-identifiability is an acceptable explicit result when available observations cannot discriminate causes.
- **INV-640-030 — Counterevidence preservation:** Counterevidence, failed hypotheses and rejected explanations are retained with provenance.
- **INV-640-031 — Owner attribution boundary:** Substantive causal attribution remains with the designated causal-analysis owner.
- **INV-640-032 — Unresolved diagnosis semantics:** Unresolved and multiple-plausible-cause findings remain unresolved; no forced single-cause output.
- **INV-640-033 — Evaluation set provenance:** Evaluation data is pinned to a version, population, task context and collection protocol.
- **INV-640-034 — Adjudicator independence:** Adjudicator identity, independence and conflicts of interest are disclosed.
- **INV-640-035 — Label disagreement:** Label disagreement and uncertain ground truth are preserved rather than hidden by majority labels.
- **INV-640-036 — False-positive reporting:** False-positive results are reported with class, threshold, prevalence and evaluation context.
- **INV-640-037 — False-negative reporting:** False-negative results are reported separately and are not obscured by aggregate accuracy.
- **INV-640-038 — Base-rate sensitivity:** Base-rate changes are considered when interpreting precision and alert burden.
- **INV-640-039 — Threshold justification:** Thresholds are tied to intended use and owner-approved risk criteria, not optimized solely for aggregate score.
- **INV-640-040 — Abstention behavior:** Abstention and detector-unavailable behavior are measured and reported as distinct outcomes.
- **INV-640-041 — Detector dependency inventory:** Detector dependencies include data, code, model, prompt, parser, clock, infrastructure and evaluator lineage.
- **INV-640-042 — Shared data dependency:** Shared data sources prevent unsupported claims of independent corroboration.
- **INV-640-043 — Shared model dependency:** Shared model or feature extraction dependencies are included in common-mode analysis.
- **INV-640-044 — Shared prompt and parser dependency:** Shared prompts, parsers or semantic normalizers are disclosed as potential correlated failure sources.
- **INV-640-045 — Clock and instrumentation common mode:** Shared clocks and instrumentation are considered common-mode dependencies for temporal diagnosis.
- **INV-640-046 — Evaluator circularity:** An evaluator that shares the detector's model or data is not described as independent without evidence.
- **INV-640-047 — Independent corroboration criteria:** Independent corroboration requires distinct evidence-generating paths, not merely distinct component names.
- **INV-640-048 — Ensemble vote semantics:** Ensemble votes preserve dependence and disagreement; vote count alone is not evidence independence.
- **INV-640-049 — Event-time and record-time:** Event-time and record-time are both retained when late-arriving information changes interpretation.
- **INV-640-050 — Detection latency:** Detection latency is measured against a declared operational deadline and event-time reference.
- **INV-640-051 — Transient event coverage:** Transient failures are not assumed covered when sampling intervals can miss their duration.
- **INV-640-052 — Out-of-order event handling:** Out-of-order events and retries retain ordering uncertainty and deduplication provenance.
- **INV-640-053 — Retry and deduplication:** Retry and deduplication logic cannot erase evidence of repeated or intermittent faults.
- **INV-640-054 — Backpressure and buffering:** Buffering, queue pressure and backpressure losses are visible in the observability assessment.
- **INV-640-055 — Alert suppression visibility:** Cooldowns, suppression and rate limits are disclosed because they can mask recurrence.
- **INV-640-056 — Recovery versus detection:** Recovery observations do not prove that the initiating fault was detected or diagnosed.
- **INV-640-057 — Owner handoff identity:** Owner handoffs preserve exact episode, signal and detector identities.
- **INV-640-058 — Context preservation:** Task intent, context, constraints and relevant uncertainty survive detector and diagnostic handoffs.
- **INV-640-059 — Uncertainty preservation:** Uncertainty and evidence class remain attached to every detection and diagnostic finding.
- **INV-640-060 — No authority escalation:** AL-640 findings cannot authorize, dispatch, suppress, cancel, roll back or execute actions.
- **INV-640-061 — No canonical mutation:** Assessment reads canonical owner state and cannot mutate memory, model, policy, detector or incident records.
- **INV-640-062 — Historical version preservation:** Historical evidence and prior assessment results remain versioned; later evidence cannot rewrite past state.
- **INV-640-063 — Incomplete assessment handling:** Incomplete input yields ASSESSMENT_INCOMPLETE or NOT_OBSERVABLE, never an inferred PASS.
- **INV-640-064 — Independent reconstruction:** A reviewer can independently reconstruct every reported coverage claim from pinned evidence and declared exclusions.

## 2. Read-only projections

### PROJ-640-001 — Detection opportunity and denominator coverage

Declared cognitive transitions and error classes versus detectors, evidence and uncovered regions.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-002 — Signal provenance and missingness

Signal lineage, transformations, timing, access, drops and distinct missingness categories.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-003 — Coverage and blind-spot matrix

Task, modality, tool, environment, load and distribution coverage with explicit limits.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-004 — Detection-to-diagnosis state separation

Alerts, anomaly findings, hypotheses, causal attribution and owner-confirmed failures.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-005 — Detector performance and calibration evidence

Versioned evaluation protocol, class-specific errors, prevalence, thresholds and confidence limits.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-006 — Common-mode dependency exposure

Shared models, data, prompts, parsers, clocks, evaluators and correlated failure risks.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-007 — Temporal observability and latency

Sampling, detection delay, transient loss, ordering, retries, suppression and recovery signals.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

### PROJ-640-008 — Integrated owner handoff and unresolved gaps

End-to-end evidence continuity, owner receipts, NOT_OBSERVABLE regions and unresolved findings.

**Access:** Read-only, disposable view over canonical owner records. **Authority:** None.

