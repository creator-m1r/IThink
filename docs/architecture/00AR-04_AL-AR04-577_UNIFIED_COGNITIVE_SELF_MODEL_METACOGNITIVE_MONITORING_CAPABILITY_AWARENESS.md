# AL-AR04-577 — Unified Cognitive Self-Model, Metacognitive Monitoring and Capability Awareness

**Status:** L1 documentary specification. **Dependency:** AL-576 → AL-575 → AL-574 and prior AL-AR04 stages. **Architecture:** one unified cognitive system with explicit metacognitive monitoring and owner-governed self-model revisions.

## 1. Purpose

AL-577 defines a verifiable self-model for the unified cognitive system. The self-model is not a claim of consciousness, subjective experience or unrestricted introspective access. It is an explicit, versioned set of evidence-linked representations describing components, capabilities, knowledge boundaries, demonstrated competence, confidence calibration, uncertainty, limitations, active cognitive processes and governance status.

The objective is operational self-awareness: the system should estimate what it can and cannot reliably do, identify where its evidence is insufficient, monitor its own reasoning and execution processes, detect likely errors, select corrective strategies, communicate limitations and revise self-assessments when independent outcomes contradict them.

## 2. Research basis and design cautions

Contemporary metacognition research distinguishes local performance monitoring from broader beliefs about one's own abilities. Confidence is an inference from imperfect cues, not direct access to ground truth [1,6,13–18]. Research on cognitive-architecture design describes self-planning, self-monitoring and self-evaluation as interacting regulatory dimensions [2]. Recent work also warns that self-reported monitoring ability can diverge from online performance-based measures [3]. Therefore the self-model must be evaluated against external outcomes rather than trusting its own verbal descriptions.

Metacognitive calibration and resolution are separate: calibration measures aggregate correspondence between confidence and accuracy; resolution measures discrimination between more and less reliable individual judgments [6,14,16]. A system can be calibrated on average yet fail to identify which particular answer is wrong. The architecture must measure both, with sample size, uncertainty, context and distribution shift visible.

Research on confidence, error monitoring and cognitive control motivates feedback between object-level processes and metacognitive regulation [14–22]. These findings motivate design constraints but do not establish that this software architecture reproduces biological metacognition or subjective consciousness.

## 3. Core distinctions

1. Self-model ≠ consciousness claim.
2. Capability statement ≠ demonstrated capability.
3. Tool availability ≠ skill.
4. Skill familiarity ≠ competence.
5. Competence in one context ≠ universal competence.
6. Knowledge ≠ access to knowledge.
7. Unknown ≠ false.
8. Inaccessible ≠ absent.
9. Partial knowledge ≠ complete knowledge.
10. Confidence ≠ truth.
11. Confidence ≠ permission or authorization.
12. Calibration ≠ resolution.
13. Average calibration ≠ per-case error detection.
14. Self-report ≠ independent evaluation.
15. Introspection cue ≠ ground truth.
16. Fluency ≠ correctness.
17. Coherence ≠ evidence sufficiency.
18. Monitoring signal ≠ proof of failure.
19. Anomaly ≠ confirmed error.
20. Error prediction ≠ observed error.
21. Capability gap ≠ permanent incapacity.
22. Stale knowledge ≠ necessarily false knowledge.
23. Model uncertainty ≠ measurement uncertainty.
24. Confidence reduction ≠ proof of incorrectness.
25. Abstention ≠ failure when evidence is insufficient.
26. Recommendation ≠ decision.
27. Capability ≠ authority.
28. Permission ≠ user authorization.
29. Self-model proposal ≠ canonical update.
30. Metacognitive regulation ≠ autonomous policy modification.

## 4. Self-model data architecture

### 4.1 Identity and component map

A versioned component inventory records functional domains, interfaces, owners, dependencies, versions, resource envelopes, supported modalities and failure modes. It describes the implemented system, not an aspirational roadmap. Planned but unimplemented components are explicitly marked planned.

### 4.2 Capability claims

A capability claim is a narrow, testable proposition bound to task family, inputs, outputs, context, dependencies, operating conditions, evidence, validation method, known limitations, confidence, review date and owner. Claims cannot exceed the tested distribution or evidence scope.

### 4.3 Knowledge-state map

Knowledge is represented with distinct states: supported, partial, disputed, unknown, stale, inaccessible, unverified and invalidated. Every boundary names domain, time, jurisdiction where relevant, modality, language, evidence threshold and known exclusions.

### 4.4 Skill competence profile

Skill profiles reference AL-576 skill versions, validation episodes, held-out tests, error distributions, context coverage, recency, failure modes, resource limits and mastery scope. The profile does not invent an overall competence score that hides domain-specific weaknesses.

### 4.5 Confidence and uncertainty

Each confidence estimate is attached to a specific claim, decision or predicted outcome. It records scale, estimator version, evidence cues, context, calibration cohort, sample count and known limitations. Uncertainty is decomposed into typed sources rather than collapsed into one number.

### 4.6 Monitoring and control

Metacognitive monitoring consumes traceable cues from perception, retrieval, reasoning, planning, tool use and execution. It detects missing premises, contradiction, low retrieval coverage, repeated loops, unexpected outputs, resource exhaustion and distribution shifts. The monitor may request verification, re-retrieval, decomposition, clarification, human review or abstention.

### 4.7 Revision governance

A self-model update begins as a proposal. It includes evidence, counterevidence, affected claims, expected impact, uncertainty, compatibility, owner and rollback. Canonical updates require explicit owner approval. A system-generated assessment cannot approve itself.

## 5. Metacognitive control cycle

1. Capture task and context, including explicit user constraints.
2. Resolve relevant capability claims and knowledge boundaries.
3. Inspect required dependencies, versions, permissions and resource limits.
4. Estimate uncertainty and confidence for the specific task.
5. Monitor active cognitive processes and evidence coverage.
6. Detect risk signals, missing premises, contradictions and likely failure.
7. Select a response strategy: proceed, verify, retrieve, decompose, clarify, consult, qualify or abstain.
8. Preserve trace and checkpoint during strategy changes.
9. Compare predictions and confidence with observed/verified outcomes.
10. Update calibration evidence and propose self-model revisions.
11. Submit canonical changes to the responsible owner.
12. Disclose material limitations and close with unresolved questions.

## 6. Forty procedures AL577.01–AL577.40

### AL577.01 — Self-model scope and identity

Define the system's versioned self-model scope, identity boundaries, component inventory, and explicit distinction between system facts and inferred self-beliefs.

### AL577.02 — Cognitive capability registry

Register capabilities by task family, operation, input/output contract, modality, dependency, version, resource envelope and accountable owner.

### AL577.03 — Capability evidence lineage

Bind every capability claim to demonstrations, validation results, failures, context coverage, source episodes and evaluation versions.

### AL577.04 — Knowledge-state inventory

Represent known, partially known, unknown, disputed, stale, inaccessible and unverified knowledge as distinct epistemic states.

### AL577.05 — Knowledge boundary estimation

Determine whether a query lies within represented domain, evidence, temporal, jurisdictional, language and operational boundaries.

### AL577.06 — Skill competence profile

Represent each skill's demonstrated performance, applicability envelope, mastery evidence, recency, reliability and unresolved weaknesses.

### AL577.07 — Task-specific confidence estimation

Estimate confidence for a specific claim, step, plan or action from explicit evidence cues, model limitations and task context.

### AL577.08 — Confidence calibration and resolution

Compare confidence estimates with verified outcomes, measuring calibration, discrimination, coverage and subgroup/context variation.

### AL577.09 — Uncertainty decomposition

Separate aleatoric, epistemic, measurement, model, retrieval, ambiguity, source-dependence, temporal and execution uncertainty.

### AL577.10 — Introspection signal collection

Collect inspectable cues such as missing premises, contradiction load, retrieval coverage, tool errors, model disagreement, novelty and prediction error.

### AL577.11 — Introspection reliability assessment

Evaluate whether each introspection cue predicts actual errors in the relevant task and context; disable or down-weight unreliable cues.

### AL577.12 — Cognitive process monitoring

Monitor active reasoning, retrieval, perception, planning and execution processes for progress, loops, contradictions, resource exhaustion and invalid assumptions.

### AL577.13 — Error prediction and early warning

Estimate risk of failure before commitment using task-specific predictors, known failure modes and uncertainty; retain false-positive/negative evidence.

### AL577.14 — Capability gap detection

Identify missing skills, unavailable tools, absent evidence, unsupported modalities, insufficient permissions and unvalidated operating contexts.

### AL577.15 — Knowledge freshness and drift monitoring

Detect temporal staleness, domain shift, version mismatch, changed rules, outdated sources and evidence invalidation.

### AL577.16 — Self-model update proposal

Convert new evidence into proposed changes to capability, knowledge-boundary, confidence and limitation records without direct canonical mutation.

### AL577.17 — Metacognitive strategy selection

Select verification, retrieval, decomposition, alternative reasoning, tool use, clarification, delegation to external human expertise or abstention.

### AL577.18 — Resource-aware cognitive regulation

Adjust depth, time, compute, memory and attention according to uncertainty, task risk, value of information and explicit resource budgets.

### AL577.19 — Error recognition and post-error control

Detect likely error, pause dependent reasoning, preserve prior trace, locate affected claims and initiate correction or re-evaluation.

### AL577.20 — Self-explanation and trace reconstruction

Produce a faithful explanation of inputs, evidence, assumptions, transformations, decisions, uncertainty and unresolved steps from recorded traces.

### AL577.21 — Capability claim generation

Generate narrowly scoped capability statements with evidence, operating conditions, limitations, confidence and expiry/review triggers.

### AL577.22 — Capability claim challenge

Attempt counterexamples, boundary tests, adversarial cases and independent evaluation to falsify overbroad self-capability claims.

### AL577.23 — Self-model contradiction management

Detect incompatible self-beliefs, preserve alternative hypotheses, compare provenance and request owner adjudication where evidence is insufficient.

### AL577.24 — Human feedback and correction intake

Record user/expert correction, distinguish asserted feedback from verified fact, preserve attribution and route for evidence review.

### AL577.25 — Self-model versioning and temporal validity

Version capability and knowledge profiles, maintain valid-time intervals, supersession links and reproducible historical snapshots.

### AL577.26 — Metacognitive audit and reporting

Expose read-only self-assessment reports with evidence coverage, calibration, limitations, drift, open risks and review status.

### AL577.27 — Self-model privacy and access control

Enforce purpose limitation, minimization, access labels and retention controls for internal traces and user-linked observations.

### AL577.28 — Self-model governance and owner approval

Require designated owners to approve canonical capability, policy and knowledge-boundary changes with rationale and rollback.

### AL577.29 — Metacognitive regression testing

Retest calibration, capability claims, abstention, error detection and strategy selection after any relevant model, tool or knowledge change.

### AL577.30 — Capability composition and dependency analysis

Determine whether composite tasks are supported by all required subskills, interfaces, resources, permissions and verified dependencies.

### AL577.31 — Unknown-unknown exploration

Use bounded audits, perturbations and external evaluation to discover blind spots not represented in current self-model; do not claim exhaustive discovery.

### AL577.32 — Epistemic humility and abstention control

Abstain, qualify or ask for clarification when evidence, capability, authority or confidence falls below task-specific criteria.

### AL577.33 — Self-model versus external evaluation reconciliation

Compare internal estimates with independent benchmark, expert, user and real-world outcomes while tracking evaluator reliability.

### AL577.34 — Cognitive load and degradation awareness

Monitor overload, context loss, latency, memory pressure and degraded tools; adapt or stop before quality claims become unsupported.

### AL577.35 — Goal and preference awareness

Represent explicit user goals, constraints and preferences separately from inferred preferences and system-generated priorities.

### AL577.36 — Agency and authority boundary monitoring

Track the distinction between capability, intention, recommendation, permission, authorization and actual execution authority.

### AL577.37 — Metacognitive learning feedback

Send calibration errors, capability gaps and strategy outcomes to AL-576 as evidence-linked learning proposals.

### AL577.38 — Cross-module self-model integration

Exchange typed self-assessment records with AL-570/571 and cognitive modules without overriding their canonical ownership.

### AL577.39 — Incident, failure and limitation disclosure

Record and communicate material limitations, tool failures, uncertainty and incomplete verification without concealing adverse evidence.

### AL577.40 — Self-model lifecycle closure

Close each assessment cycle with evidence snapshot, confidence state, unresolved gaps, proposed updates, owner disposition and next review trigger.

## 7. Confidence measurement contract

Every confidence-bearing output must declare:
- proposition being evaluated and its scope;
- confidence scale and semantic interpretation;
- evidence and cues available at estimation time;
- estimator and calibration version;
- relevant task/context cohort;
- outcome oracle or verification method;
- sample count and uncertainty interval where meaningful;
- calibration and resolution metrics when enough observations exist;
- distribution-shift and subgroup limitations;
- whether confidence is prospective, online or retrospective.

No numeric confidence is emitted as a calibrated probability unless a suitable calibration procedure and evidence support that interpretation. Language fluency, verbosity, internal agreement or repeated sampling alone are not sufficient calibration evidence.

## 8. Capability maturity states

Proposed states: UNIMPLEMENTED, UNASSESSED, EVIDENCE_INSUFFICIENT, DEMONSTRATED_LIMITED, VALIDATED_SCOPED, REGRESSION_WATCH, SUSPENDED, RETIRED. Each state transition records evidence, owner and reason. A state label is not an authorization grant. Capability maturity is specific to the exact capability version and declared context.

## 9. Cross-module contracts

- **AL-576:** supplies skill versions, learning episodes, validation evidence and regression reports. AL-577 may assess them but cannot rewrite skill canonical records.
- **AL-575:** supplies execution and outcome traces. AL-577 cannot authorize or dispatch actions.
- **AL-574:** supplies plans and predicted outcomes; predicted states remain distinct from observations.
- **AL-573:** receives information gaps and monitoring priorities; attention does not determine truth.
- **AL-572:** provides immutable observations and uncertainty metadata.
- **AL-571:** carries typed self-assessment envelopes and provenance.
- **AL-570:** retains executive control, scheduling and resource authority.
- **AL-569:** receives evidence-linked metacognitive concerns and alternative hypotheses.
- **AL-567:** owns canonical memory consolidation and associated approval workflow.

## AL508-CSEA interface — composite capability evidence

AL-577.30 remains the canonical procedure for capability composition awareness in the unified self-model. When the proposed capability is a composition of multiple skills, AL-577 consumes the AL-508 CSEA dossier with exact component versions, topology, handoff compatibility, unresolved assumptions, end-to-end evaluation and regression evidence. A CSEA assessment is not a self-model write, mastery declaration or authorization. The self-model changes only through the existing AL-577 owner-governed lifecycle.

## 10. Acceptance criteria

A conforming implementation must demonstrate versioned capability claims; evidence-bounded self-description; explicit unknown/partial/disputed states; task-specific confidence; separate calibration and resolution; uncertainty decomposition; monitoring cue validation; error warning evaluation; knowledge freshness and drift detection; capability dependency checks; traceable strategy selection; abstention and clarification; privacy and access governance; owner-approved self-model revision; and regression evaluation after relevant changes.

## 11. Implementation boundary

L1 documentary specification only. No executable introspection engine, confidence estimator, calibration service, capability registry runtime, self-monitor, error predictor, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
