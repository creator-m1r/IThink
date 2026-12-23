# AL-AR04-576 — Unified Cognitive Learning, Experience Interpretation and Evidence-Governed Skill Acquisition

**Status:** L1 documentary specification. **Dependency:** AL-575 → AL-574 → AL-573 → AL-572 → AL-571 → AL-570 and earlier AL-AR04 stages. **Architecture:** one unified cognitive system with specialized functional domains. **Governance:** experience can propose learning; only canonical owners can approve and activate changes.

## 1. Purpose

AL-576 defines how the unified cognitive system turns recorded experience into structured interpretations, candidate knowledge, reusable skills, validated procedures and learning plans. It does not equate experience with truth, repetition with causality, task success with mastery, or a proposed skill with permission to execute it.

The stage closes the cognitive learning loop: experience is captured; interpreted against context and prior expectations; compared with actual outcomes; analyzed for errors, mechanisms and patterns; abstracted into candidate rules or skills; challenged by counterexamples; validated within explicit boundaries; and submitted through governance for canonical consolidation.

## 2. Research basis

Recent cognitive-architecture work proposes scene-based episodic representations that bind objects, properties and events into structured episodes usable by higher-level cognition [1]. Research on causal networks from episodic data highlights context switches and episode-selection bias, showing why accumulated observations cannot simply be pooled as though they came from one stationary distribution [2]. Continual causal adaptation work explores matching new evidence against previously observed contexts rather than blindly rewriting causal knowledge [3].

Work on latent learning argues that episodic retrieval can complement parameterized knowledge by making past experiences flexibly reusable in new tasks [4]. Continual-learning studies address catastrophic forgetting and task interrelations [5–8]. Educational research on erroneous examples, deliberate error correction, retrieval practice and deliberate practice informs the design of structured learning episodes and targeted practice [9–11, 21, 24–25]. Classic work on episodic memory, complementary learning systems, transfer and causal inference supplies theoretical grounding [12–20, 22–23, 26–27].

These sources motivate explicit episode records, context-sensitive generalization, counterexamples, rehearsal and regression. They do not prove that one proposed architecture reproduces biological learning or guarantees human-level generalization.

## 3. Epistemic and learning distinctions

1. Episode ≠ raw observation; an episode is a structured, provenance-linked interpretation of source records.
2. Event order ≠ causal relation.
3. Repetition ≠ independent replication.
4. Correlation ≠ mechanism.
5. A successful outcome ≠ proof that the selected action caused it.
6. A failed outcome ≠ proof that every step was incorrect.
7. Absence of recorded failure ≠ evidence of reliability.
8. Error diagnosis ≠ established cause.
9. Counterfactual simulation ≠ historical observation.
10. Pattern candidate ≠ validated rule.
11. Abstraction ≠ universal law.
12. Similarity ≠ identity.
13. Analogy ≠ transfer justification.
14. Transfer in one task ≠ transfer across a domain.
15. Skill candidate ≠ validated skill.
16. Validated skill ≠ mastery in every context.
17. Mastery ≠ permanent competence.
18. Practice completion ≠ learning.
19. Confidence ≠ calibrated probability unless calibration is measured.
20. Memory retrieval ≠ canonical knowledge update.
21. Candidate knowledge ≠ canonical knowledge.
22. Storage ≠ activation.
23. Skill readiness ≠ authorization to act.
24. A sandbox success ≠ field safety.
25. A learning proposal ≠ permission to modify architecture.
26. A benchmark score ≠ complete capability.
27. Retention ≠ truth.
28. Forgetting policy ≠ deletion of source evidence.

## 4. Architecture

### 4.1 Immutable experience substrate

Episodes reference source observations, execution traces, plans, human demonstrations, corrections, experiments and external records. Raw evidence remains immutable. Derived episodes retain transformation lineage, actor, capture conditions, event and record times, clock quality, rights, access labels and source spans.

### 4.2 Contextual episode model

An episode contains task/goal revision, environment regime, entities, events, temporal relations, action candidates, actual actions, observations, outcome predicates, resources, tools, executor versions, interventions, constraints, uncertainties and unresolved questions. Episode segmentation may remain uncertain; the system must not force an artificial single boundary.

### 4.3 Expected-versus-actual analysis

The interpreter aligns the approved plan, predicted intermediate states, executor events, sensor observations, independent verification and final goal predicates. It preserves disagreement between expected and observed trajectories. Missing feedback is not treated as a negative outcome.

### 4.4 Error and causal interpretation

Error analysis separates specification faults, planning faults, execution faults, perception faults, measurement faults, environmental shifts, resource limits and unknown causes. Causal hypotheses require explicit assumptions, alternative explanations, context variables, intervention evidence where available, and counterexamples.

### 4.5 Pattern and abstraction formation

Candidate patterns are extracted across episodes with support counts, source independence, coverage, context, boundary conditions and counterexamples. A rule is not promoted because it appears frequently if all supporting episodes share one upstream source or one narrow context.

### 4.6 Skill representation

A skill is a versioned, typed procedural artifact: purpose, applicability, inputs, outputs, preconditions, ordered/dependency-linked steps, invariants, parameters, units, tolerances, resource needs, risk, permissions, failure modes, exceptions, recovery, verification and provenance. Permissions remain separate grants; a skill cannot carry implicit authority.

### 4.7 Transfer and reuse

Transfer requires an explicit source/target mapping, structural correspondences, differences, context variables, unit and ontology compatibility, causal mechanism analysis, target-domain evidence and negative-transfer tests. Unmapped variables remain visible. Surface resemblance alone is insufficient.

### 4.8 Validation and mastery

Validation uses held-out episodes, counterexamples, boundary cases, perturbations, negative cases, repeated trials and independent evidence. Mastery is scoped to a skill version, domain, context, operating envelope, evidence period and reliability criterion. Regression or context drift can invalidate prior readiness.

### 4.9 Learning and practice

Learning plans map exercises to explicit objectives. Practice can include retrieval, spaced repetition, deliberate practice, error diagnosis, correction and transfer tasks. User preference, consent, cognitive burden, safety, time and resource budgets constrain the curriculum. Practice completion never implies mastery.

### 4.10 Canonical governance

Learning artifacts remain candidates until accepted by their canonical owners. AL-567 owns memory consolidation; domain owners own canonical rules and skill registries; AL-570 retains executive control; AL-575 retains the action authorization and execution boundary. No learner process can silently rewrite its own policy, memory, architecture or permissions.

## 5. End-to-end learning lifecycle

1. Receive immutable source episode references.
2. Verify provenance, integrity, rights and access labels.
3. Segment events and reconstruct contextual episode.
4. Align expectations, actions, observations and verified outcomes.
5. Identify discrepancies, errors, successes and unresolved causes.
6. Generate alternative causal and explanatory hypotheses.
7. Search prior episodes and skills for relevant evidence.
8. Extract candidate patterns with context and counterexamples.
9. Construct typed skill or knowledge candidates.
10. Evaluate applicability and transfer boundaries.
11. Validate against held-out, negative, boundary and adversarial cases.
12. Assess competence and regression risk.
13. Propose targeted practice when evidence is insufficient.
14. Submit candidate to canonical owner with full provenance.
15. Record approval, rejection, deferral or revision.
16. Activate only after explicit owner approval and compatibility checks.
17. Monitor subsequent outcomes and preserve old versions.
18. Close the learning cycle with unresolved questions and traceable evidence.

## 6. Forty procedures AL576.01–AL576.40

### AL576.01 — Experience episode intake

Accept an execution, observation, experiment, reasoning or human-feedback episode with immutable source references, task identity, context and capture conditions.

### AL576.02 — Episode integrity and provenance

Validate identity, integrity digest, source chain, actor, timestamps, clock quality, rights, access labels and transformation history without rewriting the source record.

### AL576.03 — Episode boundary detection

Segment continuous streams into bounded episodes using event, goal, state-transition and context-boundary evidence; preserve uncertain boundaries.

### AL576.04 — Temporal and causal event reconstruction

Construct an ordered event graph with temporal relations, dependencies, interventions, observations and unresolved causal links.

### AL576.05 — Context and task reconstruction

Resolve task, goal revision, environment, operating regime, constraints, tools, actor, resources and relevant prior knowledge for the episode.

### AL576.06 — Expected-versus-actual comparison

Align plan predictions, intermediate expectations, actual observations and verified outcomes while preserving their different epistemic types.

### AL576.07 — Outcome and credit attribution

Estimate which actions, conditions, external events and stochastic factors contributed to outcomes; retain competing attributions and uncertainty.

### AL576.08 — Error and discrepancy interpretation

Classify deviations, execution faults, model errors, observation faults, specification gaps, environmental changes and unknown causes.

### AL576.09 — Successful pattern extraction

Identify repeatable action/effect patterns only when supported by multiple appropriately independent episodes and explicit boundary conditions.

### AL576.10 — Failure pattern and hazard extraction

Extract failure modes, precursors, contributing conditions, recovery behavior and residual hazards without generalizing from isolated anecdotes.

### AL576.11 — Causal hypothesis generation from episodes

Generate candidate mechanisms and causal graphs from event sequences, interventions, contrasts and background knowledge; distinguish discovery from confirmation.

### AL576.12 — Counterfactual episode analysis

Compare observed episode with explicit alternative conditions using a declared causal model; label counterfactual results as simulated, not observed.

### AL576.13 — Skill candidate construction

Represent a candidate skill as a typed, versioned procedure with prerequisites, inputs, outputs, steps, invariants, resources, risks, exceptions and provenance.

### AL576.14 — Skill decomposition and composition

Identify reusable subskills, dependency graphs, parameterized steps and composition constraints without erasing task-specific context.

### AL576.15 — Precondition and applicability extraction

Infer candidate preconditions, operating envelope, exclusions, context variables and applicability predicates from episode evidence.

### AL576.16 — Skill parameter and tolerance estimation

Estimate parameter ranges, timing, tolerances and resource needs with uncertainty, sample coverage and calibration context.

### AL576.17 — Knowledge abstraction and invariant discovery

Derive candidate concepts, rules and invariants across episodes while preserving counterexamples, exceptions and scope restrictions.

### AL576.18 — Cross-domain analogy and transfer proposal

Identify structural similarities between domains and propose transfer mappings with explicit correspondences, differences and risks.

### AL576.19 — Transfer boundary and negative transfer analysis

Test whether source-domain assumptions fail in a target domain; detect negative transfer, hidden confounders and incompatible units or ontology.

### AL576.20 — Retrieval of prior skills and episodes

Retrieve relevant prior experience by context, causal structure, entity, goal, failure signature and applicability rather than similarity alone.

### AL576.21 — Consolidation and duplicate resolution

Link repeated episodes, merge only proven identical records, maintain alternative interpretations and preserve source episode identity.

### AL576.22 — Forgetting, decay and retention governance

Recommend retention, archival or review based on utility, recency, risk and legal constraints; never delete source evidence silently.

### AL576.23 — Skill validation and adversarial challenge

Validate a candidate skill against held-out episodes, counterexamples, boundary cases, perturbations and independent evidence.

### AL576.24 — Mastery and competence assessment

Assess demonstrated competence across tasks, conditions, reliability and recency; distinguish familiarity, procedural fluency and robust mastery.

### AL576.25 — Learning curriculum and practice planning

Select targeted exercises, spaced retrieval, deliberate practice, error correction and escalating task complexity under user and safety constraints.

### AL576.26 — Human teaching and correction integration

Incorporate explanations, demonstrations, corrections and assessments with attribution, interpretation status and opportunity for clarification.

### AL576.27 — Learning from failed attempts

Turn failure into a structured learning candidate by reconstructing expectations, actual effects, diagnosis, correction and subsequent verification.

### AL576.28 — Metacognitive calibration of learned knowledge

Compare confidence with later outcomes, identify overgeneralization and uncertainty, and revise confidence metadata without rewriting evidence.

### AL576.29 — Knowledge conflict and revision proposals

Detect conflicts between new episodes and canonical knowledge; propose scoped revisions with evidence, impact and rollback path.

### AL576.30 — Skill versioning and compatibility

Version candidate skills, define semantic changes, compatibility contracts, dependencies, deprecation and rollback without silently changing existing consumers.

### AL576.31 — Skill sandbox and simulation evaluation

Evaluate proposed skills in a bounded sandbox with declared models, test fixtures, resource limits and separation from real-world execution.

### AL576.32 — Readiness and authorization separation

Determine whether a skill is sufficiently validated for a proposed use; readiness never grants execution permission or bypasses AL-575.

### AL576.33 — Memory consolidation handoff

Submit episode summaries and skill candidates to AL-567 with provenance, evidence, uncertainty, access policy and canonical-owner review requirements.

### AL576.34 — Learning feedback to cognitive control

Return learning progress, uncertainty, missing evidence and suggested practice to AL-570/573 without taking over executive authority.

### AL576.35 — Learning resource allocation

Allocate time, compute, memory and human attention to learning tasks using expected value, risk, fairness and explicit budgets.

### AL576.36 — Learning progress and regression monitoring

Track skill performance over time and detect regression, context drift, negative transfer and loss of previously validated capability.

### AL576.37 — Knowledge and skill governance

Enforce provenance, rights, privacy, access control, human review, owner approval, auditability and non-self-activation across learning artifacts.

### AL576.38 — Learning trace and reproducibility

Record data snapshots, extraction algorithms, parameter versions, prompts or instructions, reviewers, tests, results and environment for reproducibility.

### AL576.39 — Learning failure containment and abstention

Withhold a skill candidate when provenance, evidence, context, rights or validation is inadequate; state exactly what remains unknown.

### AL576.40 — Experience lifecycle closure

Close a learning episode only after source linkage, interpretation disposition, candidate status, unresolved questions and downstream handoffs are recorded.

## 7. Skill artifact contract

Every candidate skill contains:
- stable identity, semantic version, title, purpose and domain;
- source episode IDs and evidence lineage;
- applicability predicates, operating envelope and exclusions;
- typed input/output schemas with units and coordinate conventions;
- prerequisites, preconditions, postconditions and invariants;
- steps, branching conditions, dependencies and subskill references;
- expected effects, time/resource bounds and tolerances;
- uncertainty, known failure modes, exceptions and recovery options;
- safety class, privacy/rights restrictions and required human oversight;
- verification contract and validation status;
- counterexamples, negative-transfer tests and regression suite;
- owner, review status, activation status, compatibility and rollback metadata.

A skill is a descriptive/procedural knowledge object. Its existence does not imply a runnable executor, a trusted environment or authorization.

## 8. Required data artifacts

ExperienceEpisode, EpisodeSourceReference, EpisodeBoundaryHypothesis, ContextSnapshot, EventGraph, ExpectedActualAlignment, OutcomeInterpretation, DiscrepancyRecord, ErrorDiagnosisHypothesis, CausalPatternCandidate, CounterexampleRecord, PatternSupportSet, SkillCandidate, SkillVersion, SkillInterface, ApplicabilityPredicate, TransferMapping, NegativeTransferCase, SkillValidationPlan, SkillValidationResult, MasteryAssessment, LearningObjective, PracticeExercise, CurriculumPlan, HumanTeachingRecord, LearningProgressRecord, RegressionEvaluation, KnowledgeRevisionProposal, MemoryHandoffPackage, OwnerReviewDecision, ActivationReceipt and LearningClosure.

All artifacts carry stable identity, schema version, source lineage, event/record times, uncertainty, access labels, lifecycle state and responsible owner.

## 9. Cross-module contracts

- **AL-575:** supplies verified execution episodes and actual outcome evidence; AL-576 cannot reinterpret an unverified command as a completed effect.
- **AL-574:** receives validated skill references and applicability boundaries as planning inputs; candidate skills remain excluded from trusted planning unless explicitly allowed as hypotheses.
- **AL-573:** receives learning uncertainty and information gaps for attention allocation; attention never authorizes action.
- **AL-572:** provides immutable observations and versioned world-state estimates; learning cannot overwrite sensor records.
- **AL-571:** carries typed episodes and candidate artifacts between functional domains.
- **AL-570:** retains executive ownership, resource scheduling and task authority.
- **AL-569:** receives evidence-linked hypotheses, counterexamples and conflicts for reasoning.
- **AL-567:** receives candidate episodes/knowledge through owner-governed consolidation only.
- **Domain skill owners:** approve canonical skill versions, compatibility and activation.

## 10. Acceptance criteria

A conforming implementation must demonstrate immutable provenance; contextual episode segmentation; expected/actual alignment; causal uncertainty; error classification; pattern support and independence checks; counterexample retention; typed skill contracts; explicit applicability; negative-transfer detection; held-out validation; scoped mastery; regression monitoring; learner-governed practice; canonical-owner approval; reproducible learning traces; and non-bypassable AL-575 action authorization.

## 11. Implementation boundary

L1 documentary specification only. No executable episode extractor, causal learner, skill compiler, curriculum engine, mastery estimator, continual-learning model, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
