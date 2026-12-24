# AL-AR04-588 — Unified Cognitive Learning, Experience Integration, Knowledge Acquisition and Governed Adaptation

**Status:** L1 documentary specification. **Dependencies:** AL-587 metacognitive monitoring; AL-586 action governance; AL-585 decision engine; AL-584 reasoning; AL-583 working memory; AL-582 attention; AL-581 perception; AL-580 world model; AL-577 skill/capability self-model; AL-575 authorization boundary.

## 1. Purpose and definition of learning

AL-588 specifies how one unified cognitive system converts experience into candidate knowledge, explicit procedures, reusable skills and improved future performance. It covers the entire lifecycle from experience capture and provenance through extraction, induction, verification, controlled evaluation, governed promotion, post-promotion monitoring and retirement.

**Learning is not equivalent to storage, summarization, critique, parameter update, prompt revision or successful completion of one task.** A learning claim requires: (a) a declared task family, (b) a performance measure, (c) a baseline, (d) a retained change that persists across the relevant episode/deployment boundary, and (e) evidence of improved later performance without unacceptable regressions. The 2026 AACL tutorial explicitly separates experience, persistent state, learning substrates and evaluation, and frames learning as performance improvement attributable to experience [13]. AL-588 adopts that separation as a core contract.

The system remains a single mind. Episodic records, semantic knowledge, procedures, skills and world-model representations are distinct knowledge forms within one shared cognitive architecture, not independent agent memories or competing authorities.

## 2. Architectural principles

1. **Experience is evidence, not automatically knowledge.** An interaction, document, sensor trace, simulation, failure or user correction is first an experience record with source and epistemic status.
2. **Candidate is not canonical.** Extraction, induction and reflection create candidates. Promotion requires verification and governance.
3. **Knowledge is typed and contextual.** Facts, source claims, hypotheses, rules, algorithms, procedures, skills, preferences and predictions are not interchangeable.
4. **Preserve full lineage.** Every derived entity, relation, rule, procedure and skill links to exact source episodes, document spans, versions, evidence and transformations.
5. **No silent compression or deletion.** Summaries are derived views; original sources, exact wording, exceptions, counterexamples and history remain addressable.
6. **Learning is measured by future performance.** Persistence alone is not improvement. Evaluate acquisition, retention, transfer, generalization, robustness and regression.
7. **Stability and plasticity are co-requirements.** New learning must not silently erase older capabilities. Continual-learning literature identifies catastrophic forgetting and loss of plasticity as enduring challenges [1,5,17].
8. **Transfer is a hypothesis.** Similarity does not establish applicability. Source-target correspondence and target-domain tests are mandatory.
9. **One cognitive identity, multiple representations.** Episodic, semantic and procedural memory cooperate through explicit contracts and common provenance.
10. **Governed adaptation only.** The learning system cannot self-approve canonical knowledge, skills, algorithms, policies or permissions.
11. **Capability is not permission.** AL-575 remains the sole authorization boundary; AL-588 cannot grant access or execute actions.
12. **Resource and privacy limits are first-class.** Storage, compute, review, licensing, retention and deletion constraints apply before learning reuse.

## 3. Unified learning object model

### 3.1 ExperienceEpisode

Immutable envelope: episode ID; task and goal; task-family ID; context and world-model versions; time and environment; input/output references; perception and tool events; actions and outcomes; feedback; resource consumption; source provenance; retention and reuse permissions; contamination flags; closure state.

### 3.2 CandidateKnowledge

Typed candidate with stable ID, candidate class, epistemic status, original surface form, normalized representation, semantic context, source spans, supporting/opposing evidence, dependencies, confidence semantics, uncertainty, temporal scope, alternatives, novelty assessment, extraction method and version lineage.

Candidate classes include entity, attribute, relation, source claim, observation, hypothesis, rule, causal model, constraint, algorithm, procedure, skill, exception, counterexample, preference and unresolved question.

### 3.3 LearningProposal

A change proposal binds one or more candidate versions to target knowledge/skill objects, expected benefit, affected task families, source evidence, verification results, baseline comparison, regressions, transfer assumptions, resource costs, privacy/license assessment, required reviewer role, owner decision, promotion plan and rollback reference.

### 3.4 EvaluationRecord

Pinned model/system version, task family, dataset and distribution, baseline, control, intervention, task order, sample size, metrics, outcomes, uncertainty intervals, subgroup results, resource cost, adjudication protocol and reproducibility limits.

### 3.5 KnowledgeVersion and SkillVersion

Immutable versioned artifacts with parent version, scope, prerequisites, validity interval, provenance, approval, effective time, compatibility, deprecation/supersession state and rollback path. A skill includes triggers, inputs, tools, preconditions, steps, outputs, verification, failure behavior and known limitations.

## 4. Learning lifecycle

1. **Capture:** register experience without rewriting source material.
2. **Classify:** identify source type, epistemic status, time, environment, reliability, rights and reuse scope.
3. **Adjudicate:** distinguish measured outcome from report, inference, simulation, disagreement or missing data.
4. **Extract:** generate typed candidates with exact source spans and preserved surface forms.
5. **Normalize:** resolve terminology, entities, units and representations without hiding ambiguity.
6. **Relate:** build provenance, support, contradiction, prerequisite and dependency graphs.
7. **Induce:** formulate explicit rules, procedures, algorithms, causal hypotheses and skill contracts.
8. **Challenge:** generate counterexamples, boundary cases, negative examples and alternative explanations.
9. **Verify:** select independent formal, empirical, source-based, computational or human checks.
10. **Evaluate:** run controlled experiments against pinned baselines and holdout tasks.
11. **Assess retention:** test prior capabilities, forgetting, interference, negative transfer and resource growth.
12. **Propose:** assemble an auditable learning proposal.
13. **Govern:** obtain required review and owner approval before canonical promotion.
14. **Promote:** create immutable version and bounded rollout only after acceptance.
15. **Monitor:** compare expected and observed outcomes; quarantine or rollback on regression.
16. **Retire:** supersede or expire scoped knowledge without erasing historical versions.

## 5. Learning from text, documents and source code

Text is not ingested as an undifferentiated blob. The extraction path preserves document identity, edition, author/source, license, page/line/span, section hierarchy, tables, figures, formulas, code blocks, definitions, assumptions, examples, exceptions, normative language and references.

The system separates:
- literal statement in the source;
- interpretation of that statement;
- extracted candidate entity/relation/rule;
- inferred algorithm or procedure;
- independently verified knowledge;
- approved canonical knowledge.

A manual's instruction is not automatically a safe executable command. A source's assertion is not automatically a verified fact. A code comment is not proof that code behaves as described. Exact spans and context must remain retrievable. Source changes create new evidence versions; prior interpretations remain historically addressable.

## 6. Algorithm and procedure induction

An algorithm candidate must be explicit and inspectable. It records input types, output types, preconditions, postconditions, invariants, state transitions, branch conditions, termination, side effects, resource bounds, exceptions, failure recovery, examples, counterexamples and test obligations.

Induction from examples yields a hypothesis, not a universal rule. The system must identify the smallest supported scope, list assumptions, search for disconfirming cases and record what evidence would falsify the candidate. A procedure can remain a human-reviewed recommendation until implementation and execution authorization are separately approved.

## 7. Skill acquisition and transfer

A skill is a reusable, versioned capability contract, not merely a remembered answer. It defines when to invoke it, required knowledge, inputs, tools, permissions required from AL-575, ordered operations, expected intermediate states, verification, stop conditions, known failure modes and output contract.

Acquisition requires repeated and varied performance evidence. Transfer to another domain is a separate hypothesis: compare structure, constraints, units, causal mechanism, terminology, tools and error modes, then test on target-domain examples. A skill can be available but not retrieved, retrieved but not applied, applied but unsuccessful, or successful only under narrow conditions. These states must not be collapsed.

Recent lifelong-agent work evaluates interdependent tasks and skill-grounded transfer, while newer memory-skill research studies feedback between retained episodes and reusable procedures [9,10]. These findings motivate joint evaluation of episodic retrieval and procedural skill use, not automatic promotion of generated skills.

## 8. Continual learning, retention and interference

AL-588 tracks stability and plasticity separately. It evaluates prior task performance after new learning, delayed retention, task-order sensitivity, retrieval competition, interference, negative transfer, replay quality and resource growth. Continual-learning surveys describe replay, regularization, distillation and architectural strategies, while also emphasizing that no single technique removes forgetting across all settings [1,2,6]. Loss of plasticity is an additional concern: a learner may preserve old behavior yet become progressively less able to acquire new capabilities [5].

Replay is not assumed safe or universally effective. Stored samples must preserve provenance, privacy and representativeness; duplicated, irrelevant, poisoned or stale samples can distort learning. When original data cannot be retained, the system must explicitly record the limitation and the weaker assurance it implies. Synthetic replay is labeled synthetic and cannot masquerade as observation.

## 9. Evaluation: what constitutes demonstrated improvement

Every learning claim names task family T, performance measure P, baseline B, retained change C, evaluation distribution D and horizon H. Compare the system before and after C using controlled or otherwise defensible evaluation. Report:

- acquisition speed and sample efficiency;
- immediate and delayed retention;
- transfer to related and unrelated task families;
- generalization to boundary and distribution-shift cases;
- calibration and uncertainty quality where relevant;
- robustness and error severity;
- prior-capability regression and negative transfer;
- resource consumption, latency and storage/parameter growth;
- ability to learn subsequent tasks.

A single benchmark, self-rating, favorable anecdote or persistent memory entry is insufficient to claim general mastery. Evaluation must consider multiple task orders and repeated trials where feasible. Report uncertainty, subgroup effects, missing outcomes and causal attribution limits. Lifelong learning benchmarks and continual-learning research emphasize interdependent tasks, retention and evaluation across sequences [9,1,6].

## 10. Governance, privacy and security

The learning pipeline treats imported documents, user content, tool outputs, generated examples and feedback as untrusted inputs. Prompt injection in source material cannot override system policy. Repetition does not establish truth. Source laundering, poisoned feedback, fabricated citations and coordinated adversarial examples must be tested.

Before retention or reuse, check purpose, privacy, licensing, confidentiality, retention schedule and deletion propagation. Learning proposals identify the legal/contractual basis for each source class where applicable. Secrets, credentials and unrelated sensitive data are excluded. Tenant boundaries apply to episodes, candidates, replay data, evaluations and audit records.

Canonical promotion is an explicit governance event. The learner may recommend, but cannot approve itself. The owner/reviewer decision is versioned and auditable. AL-575 authorization remains independent of skill acquisition, confidence, utility or learning success.

## AL508-CSEA interface — evidence for learned composite skills

AL-588 remains the canonical learning lifecycle and promotion authority. For a candidate skill that composes existing skills, AL-588 supplies immutable candidate/approved skill versions, learning lineage, evaluation and governance receipts to AL-508 CSEA. The resulting composite evidence dossier returns to AL-588 as an assessment input; it cannot promote the candidate, change a skill version, update memory or execute the composite task. Component and composite retention, transfer and regression evidence remain separately reported.

## 11. Forty procedures AL588.01–AL588.40

### AL588.01 — Learning scope and task-family definition

Define the target capability, task family, operating environment, performance measure, baseline, evaluation horizon and acceptable regression before treating an experience as a learning opportunity.

### AL588.02 — Experience episode capture

Capture an immutable episode envelope containing task, goal, context version, inputs, outputs, tool events, feedback, observed outcomes, resource use and provenance.

### AL588.03 — Experience source classification

Classify source material as direct observation, user-provided statement, external document, tool result, simulation, synthetic example, inferred outcome or adjudicated feedback.

### AL588.04 — Outcome and feedback adjudication

Determine whether an outcome is observed, reported, inferred, simulated, delayed, disputed or unavailable; preserve competing labels and adjudication evidence.

### AL588.05 — Experience quality and admissibility

Assess completeness, source reliability, temporal relevance, contamination, duplication, adversarial manipulation, representativeness and permission to retain or reuse.

### AL588.06 — Candidate knowledge extraction

Extract candidate entities, facts, relations, constraints, procedures, causal hypotheses, exceptions, examples, counterexamples and open questions without prematurely promoting them.

### AL588.07 — Semantic normalization and entity resolution

Resolve aliases, units, terminology, context-dependent meanings and entity identity while preserving original surface forms and unresolved ambiguity.

### AL588.08 — Knowledge typing and epistemic status

Assign typed status such as observation, source claim, hypothesis, rule candidate, procedure candidate, verified fact, disputed claim or rejected candidate.

### AL588.09 — Relationship and dependency construction

Connect candidates to supporting evidence, contradicting evidence, prerequisite concepts, causal dependencies, applicable contexts and derived artifacts.

### AL588.10 — Algorithm and procedure induction

Derive explicit executable or human-reviewable procedure candidates from examples, traces and constraints; state preconditions, postconditions, invariants and failure behavior.

### AL588.11 — Rule and causal hypothesis induction

Formulate general rules and causal hypotheses with scope, assumptions, mechanism, counterexamples, falsification conditions and alternative explanations.

### AL588.12 — Skill candidate construction

Represent a skill as a versioned capability contract with trigger conditions, required inputs, steps, tools, constraints, outputs, verification and known limitations.

### AL588.13 — Memory consolidation and placement

Choose episodic, semantic, procedural, source-document or working-context placement; retain original records and references rather than replacing them with summaries.

### AL588.14 — Evidence aggregation and support analysis

Aggregate independent support without double-counting correlated sources; preserve provenance paths, evidence polarity, quality and temporal scope.

### AL588.15 — Contradiction and novelty analysis

Compare candidates with canonical knowledge, detect conflicts and novelty, distinguish new evidence from rephrasing and preserve unresolved alternatives.

### AL588.16 — Generalization and scope-boundary analysis

Test whether a candidate applies beyond its source episode; identify necessary conditions, forbidden extrapolations, boundary cases and domain limits.

### AL588.17 — Transfer and analogy validation

Propose transfer to related task families only after mapping structural correspondences, differences, assumptions and target-domain validation requirements.

### AL588.18 — Counterexample and falsification generation

Generate targeted counterexamples, adversarial cases, negative examples and tests designed to falsify candidate facts, rules, causal explanations and procedures.

### AL588.19 — Candidate verification and independent review

Select formal, empirical, source-based, computational or human verification; evaluate checker independence and preserve inconclusive or failed results.

### AL588.20 — Learning experiment design

Define controlled comparisons, baseline conditions, holdout sets, repeated trials, task ordering, sample adequacy, cost limits and stopping criteria.

### AL588.21 — Capability evaluation and improvement attribution

Measure performance change against a pinned baseline and attribute improvement to a specific retained change rather than coincident environmental or prompt variation.

### AL588.22 — Retention, forgetting and interference assessment

Evaluate retention of prior capabilities, interference, negative transfer, stale knowledge, retrieval competition and resource cost after each proposed learning change.

### AL588.23 — Knowledge and skill versioning

Create immutable versions with parent links, change rationale, source evidence, scope, validity interval, compatibility and rollback metadata.

### AL588.24 — Learning proposal assembly

Package candidate changes with evidence, tests, expected benefits, risks, affected dependencies, privacy status, resource cost and required approvals.

### AL588.25 — Owner review and governed promotion

Route proposed changes to authorized reviewers; promote, reject, defer or request evidence without allowing learning processes to self-approve canonical changes.

### AL588.26 — Post-promotion monitoring and rollback

Monitor the promoted version in bounded use, compare expected and observed behavior, detect regressions and execute approved rollback or quarantine procedures.

### AL588.27 — Retrieval-aware learning and reuse

Track which memory and skills were actually retrieved and applied; separate stored availability from successful use and avoid feedback loops from unserved records.

### AL588.28 — Learning from failure and near misses

Convert failures, partial successes and near misses into diagnostic candidates while preserving uncertainty about cause and avoiding reward hacking.

### AL588.29 — Learning from explanation and documentation

Parse textbooks, manuals, specifications and source code into candidate knowledge with exact source spans, document versions, licensing and context.

### AL588.30 — Multimodal and sensor-derived learning

Align text, images, audio, video, geometry, telemetry and sensor events with timestamps, coordinate frames, calibration and modality-specific uncertainty.

### AL588.31 — Temporal knowledge evolution

Represent validity intervals, observation time, publication time, supersession, evolving standards and historical truth without rewriting prior states.

### AL588.32 — Privacy, licensing and data governance

Enforce purpose limitation, data minimization, consent or lawful basis, licensing, confidentiality, retention and deletion before reuse or training.

### AL588.33 — Adversarial and poisoned experience defense

Detect prompt injection, poisoned documents, fabricated feedback, coordinated repetition, source laundering, malicious examples and contaminated replay sets.

### AL588.34 — Resource-bounded learning orchestration

Allocate bounded storage, compute, review time, retrieval budget and experimentation resources; prioritize expected validated capability gain per cost.

### AL588.35 — Curriculum and exploration selection

Select next learning tasks based on knowledge gaps, uncertainty, prerequisites, expected information value, transfer potential, risk and resource budget.

### AL588.36 — Learning-system self-evaluation

Measure acquisition speed, retention, transfer, calibration, robustness, sample efficiency, recovery and ability to learn subsequent tasks.

### AL588.37 — Knowledge retirement and supersession

Mark knowledge obsolete, contradicted, expired or superseded while preserving historical versions, provenance and any still-valid scoped uses.

### AL588.38 — Learning observability and audit

Expose candidate lineage, decisions, evaluations, approvals, deployments, regressions, resource consumption and unresolved limitations in read-only audit views.

### AL588.39 — Cross-component learning integration

Integrate learning with working memory, attention, reasoning, decision, self-monitoring, world model, skill system and action governance through explicit contracts.

### AL588.40 — Learning lifecycle closure and review triggers

Close each learning case with outcome, retained/rejected changes, residual uncertainty, rollback status, future review trigger and evidence completeness.

## 12. Integration contracts

- **AL-583 working memory:** supplies episode context, checkpoints and active bindings; it does not replace durable source records.
- **AL-582 attention:** prioritizes learning opportunities under explicit resource budgets; salience is not evidence.
- **AL-584 reasoning:** supplies inference, proof, hypothesis and contradiction artifacts for candidate verification.
- **AL-585 decision:** evaluates whether a learning proposal is worth pursuing; selection is not approval.
- **AL-586 action governance:** governs any external experiment or tool action; a learning plan does not authorize execution.
- **AL-587 metacognition:** supplies error, uncertainty, confidence and calibration signals; self-assessment remains fallible.
- **AL-580 world model:** receives only approved, versioned updates with temporal provenance.
- **AL-577 skills/capability self-model:** exposes skill versions and demonstrated evidence; candidate skill is not established capability.
- **AL-575 authorization:** remains the sole authority for permissions and execution.

## 13. Implementation boundary

L1 documentary specification only. No executable learning controller, knowledge extractor, algorithm inducer, skill learner, curriculum scheduler, replay manager, calibration trainer, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.


## AL-150 interface — algorithm synthesis lifecycle closure

AL-588 remains the canonical learning and promotion owner. AL-150 supplies a read-only cross-stage dossier containing exact primitive/grammar/search/candidate/verifier revisions, counterexamples, refinement lineage, independent generalization, resource and completeness limits, provenance and owner dispositions. AL-588 decides whether this evidence is admissible for a learning proposal and governed promotion. A synthesized candidate, formal proof, Registry proposal or successful task does not itself create a learned skill or update canonical memory/self-model.
