# AL-AR04-587 — Unified Cognitive Self-Monitoring, Metacognition, Error Detection, Confidence Calibration and Cognitive Integrity

**Status:** L1 documentary specification. **Dependencies:** AL-586 action governance; AL-585 decision engine; AL-584 reasoning; AL-583 working memory; AL-582 attention; AL-581 perception; AL-580 world model; AL-579 temporal semantics; AL-577 capability self-model; AL-575 authorization boundary.

## 1. Purpose

AL-587 defines a unified metacognitive monitoring and regulation layer. It observes auditable products and state transitions of cognition, assesses evidence quality and uncertainty, detects errors and contradictions, estimates confidence, compares confidence with measured outcomes, selects verification strategies, detects drift, and proposes corrections under governance.

The system is not a second independent mind, not a collection of agent-local judges and not an unrestricted introspection oracle. It is a coherent supervisory function integrated with the same cognitive episode, goal, memory, reasoning, decision and action lifecycle. It cannot assume that generated explanations faithfully expose hidden internal computation. It monitors observable artifacts, declared assumptions, source references, proof objects, tool events, predictions and externally measurable outcomes.

Metacognition has separable monitoring and control functions. Confidence calibration and metacognitive sensitivity are distinct measurements; a system may be calibrated on average yet fail to rank its correct answers above incorrect ones, or vice versa [3, 5, 12]. Empirical calibration training can shift bias differently across task types rather than improve monitoring uniformly [9]. Therefore AL-587 treats these abilities as separately evaluated, task-conditioned capabilities.

## 2. Architectural placement and authority boundary

AL-587 sits across the unified cognitive lifecycle as a monitoring/regulation plane, not as a replacement for object-level cognition.

- Object-level cognition creates perceptions, claims, hypotheses, proofs, decisions, plans and actions.
- Metacognitive monitoring evaluates observable quality, consistency, uncertainty, resource state and performance.
- Metacognitive control may request verification, evidence, decomposition, deferral, abstention, review or a correction proposal.
- Governance decides whether a proposed change to canonical knowledge, skills, algorithms or policy is accepted.
- AL-575 remains the sole canonical authorization boundary; metacognitive confidence or detected correctness never grants permission.

Monitoring outputs are evidence-bearing assessments, not truth certificates. A self-assessment may itself be wrong and must be calibrated against independent outcomes.

## 3. Monitored objects and episode model

A CognitiveEpisode has a stable ID, task/goal references, context version, time scope, input and output references, active hypotheses, selected strategy, resource budget, tool events, declared assumptions, claims, predictions, decisions and closure state.

A ClaimRecord is typed (observation, source-reported fact, inference, hypothesis, prediction, estimate, preference, decision, plan, self-assessment), scoped, temporally qualified and provenance-linked. It preserves exact source references and derivation dependencies. A claim's confidence is not a truth value, proof certificate or permission.

A MonitoringAssessment links the monitored object, evaluation method, evidence set, checker identity/version, uncertainty, findings, limitations and timestamp. ErrorRecord, ContradictionRecord, CalibrationRecord, VerificationRecord, DriftRecord and CorrectionProposal retain their own stable identities and version history.

## 4. Monitoring and control loop

1. Register the cognitive episode and pin context, task and time scope.
2. Enumerate material claims, assumptions, decisions, predictions and unresolved questions.
3. Check provenance coverage, source identity, temporal validity and inference dependencies.
4. Test logical consistency, proof artifacts, source support and counterexamples.
5. Decompose uncertainty and estimate proposition-specific confidence.
6. Select a task-appropriate verification path with explicit checker independence.
7. Compare confidence and outcome when ground truth becomes available.
8. Decide whether to proceed with qualification, gather evidence, re-evaluate, defer, escalate or abstain.
9. Record detected error and its propagation path; propose correction without erasing history.
10. Measure performance and calibration by task family, environment and version.
11. Detect drift only with pinned baselines, sufficient samples and uncertainty bounds.
12. Close the episode with verified checks, limitations, unresolved risks and follow-up.

## 5. Confidence, calibration and resolution

Confidence is a proposition-specific estimate conditioned on task, evidence, method, environment and horizon. It must not be a decorative scalar attached to every response. Where meaningful, represent a probability or interval with a defined event and reference class; otherwise use a qualified ordinal estimate and explain its semantics.

Calibration asks whether stated confidence agrees with observed frequency of correctness. Resolution/sensitivity asks whether confidence discriminates correct from incorrect cases. These are separate axes [3, 5, 12]. Evaluation should include reliability diagrams, Brier score or other proper scoring rules, calibration error with declared binning, and a discrimination measure such as AUROC2 or meta-d-prime when assumptions are met [5, 15, 18]. Report sample size, uncertainty interval, task distribution, base accuracy and missing outcomes. Never claim universal calibration from a small or narrow sample.

A calibration metric is not a complete objective: proper scoring rules, decision costs and asymmetric error consequences matter [17]. Thresholds for answer, qualify, seek evidence, defer, escalate and abstain are task- and consequence-dependent. Selective prediction must report both risk and coverage, including subgroup and distributional effects [21, 22].

## 6. Error, contradiction and independent verification

Contradictions are localized and preserved with provenance; temporal, semantic, logical and empirical conflicts are distinguished. Error diagnosis classifies type, severity, origin hypothesis, propagation path and confidence in diagnosis. Correcting a premise invalidates or rechecks dependent conclusions without deleting the original record.

Verification is selected according to claim type: formal proof checking for proof claims, independent calculation for numerical claims, primary-source triangulation for factual claims, tool execution for executable behavior, sensor/measurement evidence for physical state, and qualified human review for designated high-impact cases. Repeating the same prompt or asking the same model to reconsider is not independent evidence; shared failure modes must be assessed. Recent research on metacognitive monitoring in AI likewise distinguishes confidence from verification and emphasizes external evidence and independent checking [13].

## 7. Strategy, resource and capability monitoring

The monitor evaluates strategy-task fit, ineffective loops, attention allocation, working-memory pressure, context truncation, unresolved workload, compute/tool/latency budgets and verification cost. It may request a bounded change of strategy or task decomposition, but must preserve dependency links and source detail.

Capability assessments link each claimed skill to tested evidence, environment, version, failure cases and limitations. Tool unavailability, missing permission and insufficient skill are different causes. Self-model claims do not grant capability or authority.

## 8. Drift, correction and learning governance

Performance and calibration are tracked by task family, environment, version, data distribution and consequence tier. Drift alarms require a defined baseline, minimum sample rule, uncertainty bounds and false-alarm evaluation. Aggregate performance must not hide subgroup degradation. New environments and changed tools require reassessment.

An error produces a CorrectionProposal: original record, diagnosis, supporting evidence, proposed replacement, affected dependents, regression scenario, reviewer, approval state and rollback reference. Rejected proposals remain auditable. No automatic self-modification of canonical knowledge, algorithms, skills, policy or permissions is allowed. Outcome-driven learning is a proposal pipeline governed by the owner.

## 9. Privacy and explanation

Monitoring records may contain sensitive task content. Apply data minimization, access control, tenant isolation, purpose limitation, retention and deletion policies. Explanations report checked claims, methods, source classes, material findings, uncertainty and unchecked areas; they do not disclose hidden chain-of-thought or imply that a generated rationale is a faithful internal transcript.

## 10. Forty procedures AL587.01–AL587.40

### AL587.01 — Metacognitive architecture and scope

Define monitoring over observable cognitive products and state transitions; do not claim privileged access to hidden computation.

### AL587.02 — Cognitive episode registration

Assign a stable episode ID and bind task, goal, context version, time interval, inputs, outputs and active cognitive components.

### AL587.03 — Claim and commitment inventory

Enumerate auditable claims, assumptions, predictions, decisions, action proposals and unresolved questions.

### AL587.04 — Evidence and provenance coverage

Resolve material claims to source evidence, derivation, temporal scope, reliability and missing provenance.

### AL587.05 — Reasoning trace integrity

Check declared inference steps against premises, intermediate results and proof artifacts without fabricating a private reasoning transcript.

### AL587.06 — Premise and assumption audit

Identify unsupported premises, hidden defaults, ambiguous terms, scope shifts and circular dependencies.

### AL587.07 — Contradiction and inconsistency detection

Compare claims against active knowledge, temporal facts, constraints and alternative hypotheses; localize conflicts.

### AL587.08 — Inference rule and proof audit

Verify formal rules, proof objects and solver status; distinguish validity from empirical truth.

### AL587.09 — Factuality and source verification

Check factual claims against primary sources; distinguish source existence, authority, quotation accuracy and interpretation.

### AL587.10 — Uncertainty decomposition

Represent aleatoric, epistemic, model, parameter, measurement, source and semantic uncertainty separately.

### AL587.11 — Confidence estimation and calibration

Estimate confidence only for a defined proposition, task, evidence set and horizon; compare against measured outcomes.

### AL587.12 — Metacognitive sensitivity and resolution

Evaluate whether confidence ranks correct outputs above incorrect ones, separately from average calibration and task accuracy.

### AL587.13 — Selective prediction and abstention

Choose answer, qualify, seek evidence, defer, escalate or abstain using consequence-aware thresholds and coverage reporting.

### AL587.14 — Error detection and localization

Classify detected errors by type, severity, origin, propagation path, detectability and confidence in diagnosis.

### AL587.15 — Independent verification pathway

Select a checker with sufficiently independent failure modes: formal checker, calculation, source triangulation, tool execution or human review.

### AL587.16 — Adversarial self-challenge

Generate counterexamples, boundary cases, competing hypotheses and falsification attempts; repeated self-prompting is not independent evidence.

### AL587.17 — Cognitive strategy monitoring

Assess whether the chosen reasoning strategy fits task type, evidence, uncertainty, complexity and resources.

### AL587.18 — Cognitive resource and overload monitoring

Track attention, working-memory pressure, context length, tool budget, compute, latency and unresolved workload.

### AL587.19 — World-model and memory consistency

Compare claims with world-model versions, temporal validity, source history and memory provenance; do not overwrite durable knowledge.

### AL587.20 — Skill and capability self-assessment

Compare task requirements with versioned skill evidence, known limitations, tool availability and demonstrated performance.

### AL587.21 — Drift and degradation detection

Monitor task-family performance, calibration, error distributions and distribution shift with confidence intervals and minimum sample rules.

### AL587.22 — Feedback and error correction

Create a correction proposal linked to the original error, evidence, revised claim, affected dependents and regression test.

### AL587.23 — Learning governance and change control

Route changes to algorithms, skills and canonical knowledge through explicit review, provenance, versioning and owner approval.

### AL587.24 — Metacognitive reporting and explanation

Report checks performed, supporting evidence, unknowns and independent checks not performed.

### AL587.25 — Audit, replay and lifecycle closure

Persist privacy-aware monitoring events and reproducible evaluation references; close with status, unresolved risks and follow-up.

## 11. Integration contracts

- AL-584 provides typed claims, hypotheses, premises, proof artifacts and solver statuses.
- AL-583 provides versioned active context and cognitive episode checkpoints.
- AL-582 provides attention and resource state, not truth evidence.
- AL-581/580 provide observations and world-state versions with provenance.
- AL-579 provides temporal validity and event-time semantics.
- AL-577 provides capability hypotheses; AL-587 requires demonstrated evidence.
- AL-585 consumes qualified assessments and uncertainty; it retains decision responsibility.
- AL-586 consumes verification status for preconditions; AL-587 never grants execution permission.
- AL-575 remains the canonical authorization boundary.

## 12. Implementation boundary

L1 documentary specification only. No executable metacognitive controller, confidence estimator, calibration trainer, proof checker, source verifier, drift detector, self-modifying learner, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.

## 10.1 Additional procedures AL587.26–AL587.40

### AL587.26 — Monitoring coverage and completeness

Compute coverage across claims, assumptions, evidence links, checks, outcomes and unresolved questions; disclose excluded objects and sampling limits.

### AL587.27 — Risk-tiered verification planning

Map claim impact, reversibility and downstream use to minimum verification depth, independent review and abstention thresholds.

### AL587.28 — Task-family evaluation design

Define task families, outcome labels, adjudication protocol, data partitions, environmental strata and evaluation horizon before calibration measurement.

### AL587.29 — Calibration dataset governance

Preserve prediction-time confidence, exact proposition, model/version, evidence context, later outcome, adjudicator and inclusion/exclusion rationale.

### AL587.30 — Calibration metric computation

Compute declared proper scoring and calibration metrics with sample counts, uncertainty estimates, binning details and known limitations.

### AL587.31 — Confidence-resolution evaluation

Measure ranking/discrimination between correct and incorrect outputs separately from average calibration and raw task accuracy.

### AL587.32 — Selective risk and coverage evaluation

Evaluate error risk as coverage changes; report abstention, deferral, escalation and subgroup effects.

### AL587.33 — Checker independence analysis

Map shared model, data, retrieval, tool and implementation dependencies to avoid overstating independence between verifiers.

### AL587.34 — Drift alarm adjudication

Compare current distributions with pinned baselines, test alarm thresholds and false-alarm rates, and route findings for review.

### AL587.35 — Root-cause and recurrence analysis

Group repeated failures by causal mechanism, affected subsystem, trigger conditions and recurrence after correction.

### AL587.36 — Correction impact and dependency propagation

Identify every derived claim, decision, skill or artifact affected by a correction and require revalidation before reuse.

### AL587.37 — Metacognitive policy threshold governance

Version thresholds for qualification, verification, escalation and abstention; document rationale, owner and rollback.

### AL587.38 — Human review and disagreement resolution

Route designated cases to qualified reviewers; retain dissent, evidence and adjudication instead of forcing false consensus.

### AL587.39 — Monitoring privacy and retention enforcement

Apply purpose limitation, minimization, access controls, retention schedules, deletion propagation and audit to metacognitive records.

### AL587.40 — Episode closure and assurance statement

Summarize performed checks, evidence coverage, calibration applicability, unresolved risks, known limits and next review triggers.
