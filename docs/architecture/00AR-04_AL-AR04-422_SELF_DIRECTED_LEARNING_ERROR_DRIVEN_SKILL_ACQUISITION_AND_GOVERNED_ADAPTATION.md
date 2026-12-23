# AL-AR04-422 — Self-Directed Learning, Error-Driven Skill Acquisition & Governed Cognitive Adaptation

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-421 · **Research dossier:** 121 · **Validation plan:** EXP-335 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime learning engine, SQL schema, executable skill registry or empirical mastery claim is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-422 specifies a governed learning lifecycle through which IThink identifies competency gaps, sets measurable objectives, discovers admissible sources, extracts structured knowledge, constructs skill candidates, tests them in isolated environments, diagnoses errors, evaluates transfer and retention, and submits eligible candidates for governed promotion.

The system may initiate research and experimentation within declared policy and resource budgets. It may not silently modify its kernel, evaluator, permissions, production knowledge or active competency registry. A candidate is not an active capability.

## 2. Architectural ownership

- **AL-414:** semantic understanding and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** planning and CAN/MAY/SHOULD action checks.
- **AL-417:** perception/action feedback and execution supervision.
- **AL-418:** episodic memory and temporal world model.
- **AL-419:** working memory and attention allocation.
- **AL-420:** executive orchestration and task workflow.
- **AL-421:** metacognitive assessment, uncertainty and reasoning quality.
- **AL-422:** learning needs, source-to-skill transformation, controlled experiments, error-driven acquisition, mastery evidence and governed adaptation.
- **AL-413:** durable knowledge and policy governance.
- **AL-386:** risk acceptance and operational authority.

AL-422 does not replace specialist reasoning, memory, planning or governance. It consumes their outputs through versioned contracts and returns learning proposals and evidence.

## 3. Operational definition of learning

For IThink, a learning event is a traceable transformation from an identified capability gap into a candidate competency whose performance has been evaluated against explicit criteria.

The lifecycle distinguishes:
1. exposure to material;
2. source comprehension and structured extraction;
3. candidate skill formulation;
4. practice or simulation;
5. successful examples;
6. independent verification;
7. bounded mastery claim;
8. governed promotion;
9. active use and monitoring;
10. retention, regression and deprecation review.

Reading a document is not mastery. Generating an algorithm is not proving it. Passing self-generated tests is not independent verification. Promotion is not authorization for external action.

## 4. Learning need and competency model

A learning need contains task linkage, capability gap, target competency, required performance, scope, priority rationale, prerequisite state, evidence for the gap, risk class, budget and acceptance criteria.

The competency graph represents:
- competencies and subskills;
- prerequisites and dependency edges;
- observable behaviors and contracts;
- required knowledge and tools;
- evidence and test obligations;
- context and transfer boundaries;
- versions, owners and lifecycle states.

Cycles in prerequisite graphs are reported, not silently broken. A partial prerequisite may permit exploratory practice but cannot be treated as established mastery.

## 5. Source-to-skill pipeline

The source pipeline is deliberately staged:

1. discover candidate sources;
2. verify identity, origin, version and integrity;
3. determine license, permission, privacy and admissibility;
4. preserve source location and provenance;
5. segment definitions, claims, procedures, conditions, examples, exceptions and warnings;
6. extract entities, relations, units, states and constraints;
7. reconstruct procedures with order, branching, loops, preconditions and postconditions;
8. retain ambiguity and conflicting interpretations;
9. build a candidate skill contract and algorithm;
10. derive test obligations and expected outcomes;
11. validate the candidate in a sandbox;
12. create a dossier for review and possible governance.

Source discovery does not grant permission to copy, transform, redistribute or execute material. Source claims and system-derived assumptions remain separately labeled. Missing steps must not be invented and attributed to the source.

## 6. Skill specification

Conceptual candidate record:

`SkillCandidate = (skill_id, version, purpose, competency_refs, scope, inputs, outputs, preconditions, postconditions, algorithm_ref, dependencies, source_spans, assumptions, constraints, failure_modes, test_suite_ref, sandbox_profile, evaluator_ref, evidence_dossier_ref, lifecycle_state, created_at, supersedes_ref)`

This is a conceptual model, not an approved SQL schema or runtime API. Candidate versions are immutable. A repair creates a new version and preserves prior test outcomes.

Every skill declares what it does not cover. A skill verified for one population, machine configuration, language version, measurement range or task family cannot silently claim universal competence.

## 7. Procedural extraction representation

A procedure should be represented as a typed graph rather than a flattened paragraph. Nodes may represent:
- operation;
- condition;
- loop;
- branch;
- input acquisition;
- state transition;
- measurement;
- validation;
- exception;
- stop condition;
- output.

Edges preserve order, conditionality and data dependencies. Preconditions, postconditions, invariants, units and failure behavior are attached to relevant nodes. Declarative facts and procedural instructions remain separate representations.

When the source is ambiguous, the extraction produces multiple candidate interpretations with evidence links and unresolved questions. It must not choose a convenient interpretation merely to complete the algorithm.

## 8. Sandbox and experiment lifecycle

Candidate skills execute in an isolated sandbox by default. Network, filesystem, credentials, production databases and physical devices are denied unless a separately authorized policy explicitly scopes access. Sandbox isolation is a technical and governance requirement, not merely a prompt instruction.

Each experiment declares hypothesis, target, independent/dependent variables, controls, data provenance, environment, resource budget, expected observations, failure conditions and stopping rules.

Simulation is labeled simulation. Synthetic data is labeled synthetic. A successful simulation does not establish safe performance on real equipment, patients, people, finance or production infrastructure.

## 9. Error-driven acquisition

Failed cases are classified by likely origin:
- source authenticity or applicability;
- source ambiguity or missing information;
- extraction/semantic interpretation;
- missing prerequisite;
- algorithm or inference defect;
- unit or coordinate mismatch;
- implementation defect;
- test oracle defect;
- environment or tool behavior;
- unsafe or unauthorized access;
- unsupported transfer beyond scope.

A repair should target the demonstrated defect. It must not conceal the failure, delete the failed case or weaken the acceptance criterion solely to obtain a pass. Regression tests preserve prior successful behavior.

## 10. Mastery, transfer and retention

Mastery is evidence-backed and scoped. Proposed lifecycle states:
- `UNKNOWN`;
- `GAP_IDENTIFIED`;
- `SOURCE_STUDIED`;
- `CANDIDATE`;
- `PRACTICED`;
- `PROVISIONAL`;
- `VERIFIED_IN_SCOPE`;
- `ACTIVE_GOVERNED`;
- `STALE`;
- `REGRESSED`;
- `SUSPENDED`;
- `DEPRECATED`;
- `RETIRED`.

Transfer requires compatibility analysis and tests on held-out examples or new contexts. Retention requires repeated evaluation where forgetting, drift or environmental change is plausible. A newly acquired skill must be checked for interference with existing competencies.

## 11. Promotion and adaptation governance

AL-422 submits a candidate skill, provenance dossier, test results, limitations, risk analysis, dependency impact and rollback plan to AL-413. Only the applicable governance process can approve durable promotion.

High-impact capabilities may additionally require designated human/domain approval. An approved skill still does not grant permission to perform external actions; AL-416 and the relevant operational authorities retain their authorization responsibilities.

The system may independently learn within a sandbox but cannot self-activate a skill, change its own learning policy, rewrite the evaluator or alter permissions.

## 12. Algorithms AL422.01–AL422.36

### AL422.01 — Detect competency gaps
Compare task demands and verified capability records to identify missing, weak, stale or inaccessible competencies.

### AL422.02 — Normalize learning need
Translate each gap into a scoped learning-need record with target performance, context, urgency, risk and evidence basis.

### AL422.03 — Prioritize learning objectives
Rank learning needs using task relevance, consequence, prerequisite depth, expected value, cost and uncertainty without equating urgency with importance.

### AL422.04 — Construct competency graph
Represent competencies, subskills, prerequisites, dependencies, evidence requirements and transfer relationships as a versioned directed graph.

### AL422.05 — Assess prerequisite readiness
Determine whether prerequisite competencies are sufficiently supported before attempting a dependent skill; identify partial readiness.

### AL422.06 — Formulate measurable learning objectives
Define observable target behaviors, allowed context, input/output contracts, acceptance criteria and failure conditions.

### AL422.07 — Select learning strategy
Choose retrieval, reading, worked examples, explanation, simulation, practice, formal derivation, human instruction or hybrid methods according to objective and risk.

### AL422.08 — Discover and rank learning sources
Find candidate sources and rank them by authority, provenance, relevance, currency, licensing, accessibility and corroboration.

### AL422.09 — Validate source admissibility
Check source integrity, license/permission, privacy, safety, provenance, version, domain applicability and whether its use is allowed.

### AL422.10 — Segment source into semantic units
Partition source material into definitions, entities, claims, procedures, conditions, examples, exceptions, warnings and unresolved ambiguities.

### AL422.11 — Extract domain entities and relations
Identify domain objects, properties, units, actors, states, relations, constraints and their source locations.

### AL422.12 — Extract procedural knowledge
Represent described procedures as ordered and conditional operations, branches, loops, inputs, outputs, preconditions and postconditions.

### AL422.13 — Extract declarative rules and constraints
Extract definitions, invariants, equations, limits, prohibitions, dependencies and validity conditions separately from procedures.

### AL422.14 — Resolve terminology and ambiguity
Map synonyms and contextual terms to versioned concepts; preserve competing interpretations when evidence does not resolve them.

### AL422.15 — Build candidate skill specification
Create a skill candidate containing purpose, scope, contract, dependencies, algorithm, evidence, examples, failure modes and tests.

### AL422.16 — Translate candidate into executable representation
Where justified, compile the candidate into a typed rule, decision table, state machine, DSL or program with explicit semantics.

### AL422.17 — Generate test obligations from source
Derive positive, negative, boundary, exception, unit, invariant and regression tests from source requirements and examples.

### AL422.18 — Identify contradictions and source gaps
Detect conflicting rules, missing steps, undefined terms, incompatible units, stale references and unsupported generalizations.

### AL422.19 — Construct a safe learning sandbox
Isolate candidate execution, data, tools and resources; deny external side effects unless explicitly authorized and scoped.

### AL422.20 — Design controlled learning experiments
Create experiments that isolate a learning hypothesis, specify variables, controls, expected observations and stopping conditions.

### AL422.21 — Execute practice and simulation
Run candidate skills against curated examples, synthetic cases or simulations while preserving the distinction between simulated and real outcomes.

### AL422.22 — Diagnose errors and failure modes
Map failed cases to semantic, procedural, logical, prerequisite, data, implementation, environment or specification defects.

### AL422.23 — Generate targeted repairs
Select the smallest justified repair to the candidate skill, test set or prerequisite model while preserving previous versions.

### AL422.24 — Evaluate skill correctness
Assess contract conformance, logical validity, test coverage, edge cases, reproducibility, safety and source traceability.

### AL422.25 — Evaluate generalization and transfer
Test skill performance on unseen examples, changed representations and adjacent contexts; explicitly identify transfer boundaries.

### AL422.26 — Evaluate retention and regression
Re-test previously acquired skills over time and after relevant changes to detect forgetting, drift, interference and regressions.

### AL422.27 — Assess learning efficiency and resource cost
Measure time, compute, retrieval, test cost and improvement relative to baseline without treating speed as correctness.

### AL422.28 — Estimate competency mastery state
Assign evidence-backed states such as unknown, candidate, practiced, provisionally verified, verified-in-scope, stale or regressed.

### AL422.29 — Detect prerequisite and skill interference
Identify whether new skills conflict with, overwrite, narrow or degrade existing competencies and shared concepts.

### AL422.30 — Create competency evidence dossier
Bind skill version to source passages, transformations, test results, failures, reviewers, environment and applicability limits.

### AL422.31 — Request independent skill review
Obtain review by a distinct method, verifier or qualified human when novelty, risk or uncertainty requires it.

### AL422.32 — Promote verified skill through governance
Submit candidate, dossier and impact analysis to AL-413; promotion requires applicable policy and approval, never self-activation.

### AL422.33 — Maintain competency registry and lifecycle
Track candidate, approved, active, deprecated, suspended and retired skill versions with dependency-aware migration.

### AL422.34 — Schedule learning from feedback and new evidence
Convert corrections, failed tasks, drift signals and new authoritative material into reviewable learning needs.

### AL422.35 — Produce learning progress and capability report
Explain newly supported capabilities, remaining gaps, evidence, transfer boundaries, costs and next recommended learning steps.

### AL422.36 — Replay and audit learning lifecycle
Reconstruct source intake, extraction, candidate creation, experiments, corrections, reviews and promotion using exact versions.

## 13. Invariants INV422-01–INV422-53

1. **INV422-01:** Every learning activity has a declared learning-need record and target competency.
2. **INV422-02:** Learning objectives define observable performance, scope and acceptance criteria.
3. **INV422-03:** Task frequency alone does not establish learning priority.
4. **INV422-04:** Competency dependencies are explicit and versioned.
5. **INV422-05:** Prerequisite readiness is evaluated before dependent skill promotion.
6. **INV422-06:** Unknown capability is not represented as a demonstrated inability or ability.
7. **INV422-07:** Candidate skill is distinct from practiced skill.
8. **INV422-08:** Practice success is distinct from verified correctness.
9. **INV422-09:** Verified-in-scope mastery is not generalized beyond tested scope.
10. **INV422-10:** Every source has identity, provenance, version and admissibility status.
11. **INV422-11:** Source discovery does not imply permission to use, copy, execute or redistribute it.
12. **INV422-12:** Licensing, privacy and access restrictions are checked before ingestion or transformation.
13. **INV422-13:** Source quotations and extracted rules retain location-level provenance.
14. **INV422-14:** Conflicting source claims remain distinct until resolved by evidence or authority.
15. **INV422-15:** Ambiguous source language is not silently converted into a precise rule.
16. **INV422-16:** Entities, relations, procedures, constraints and examples are represented as distinct knowledge forms.
17. **INV422-17:** Procedural extraction preserves order, branching, loops, preconditions and postconditions.
18. **INV422-18:** Units, dimensions, coordinate systems and reference frames are explicit where relevant.
19. **INV422-19:** An omitted procedure step cannot be invented and attributed to the source.
20. **INV422-20:** Derived assumptions are labeled and linked to their derivation.
21. **INV422-21:** Candidate skill specification is immutable by version; repairs create new versions.
22. **INV422-22:** Executable candidate code runs only in an isolated sandbox by default.
23. **INV422-23:** Sandbox network, filesystem, credentials and physical-device access are denied unless explicitly authorized.
24. **INV422-24:** Simulation results are never labeled as real-world execution outcomes.
25. **INV422-25:** Learning experiments declare hypotheses, variables, controls and stop conditions.
26. **INV422-26:** Test cases include negative and boundary conditions appropriate to the skill.
27. **INV422-27:** Passing generated tests does not prove correctness if the tests are incomplete or circular.
28. **INV422-28:** Test oracles must be independent of the candidate logic where feasible.
29. **INV422-29:** Failure diagnosis distinguishes source defect, extraction defect, algorithm defect and environment defect.
30. **INV422-30:** Repairs are targeted, traceable and regression-tested against prior cases.
31. **INV422-31:** Generalization is demonstrated on held-out cases and declared contexts.
32. **INV422-32:** Transfer to a new domain requires explicit compatibility analysis and testing.
33. **INV422-33:** Retention is periodically reassessed where capability decay or drift is plausible.
34. **INV422-34:** New skill promotion includes regression and interference analysis.
35. **INV422-35:** Mastery states are evidence-backed and include evaluator and environment versions.
36. **INV422-36:** Learning efficiency cannot compensate for correctness, safety or evidence failures.
37. **INV422-37:** Learning budget exhaustion is reported as incomplete, not mastery.
38. **INV422-38:** Independent review is required when the declared risk or policy threshold demands it.
39. **INV422-39:** Reviewer independence and common-source dependencies are disclosed.
40. **INV422-40:** Human approval is required for designated high-impact or irreversible capability changes.
41. **INV422-41:** AL-413 alone governs durable knowledge and policy promotion under its established rules.
42. **INV422-42:** AL-422 cannot silently alter its own learning policy, evaluator, permissions or kernel.
43. **INV422-43:** AL-420 retains task orchestration; AL-421 retains metacognitive quality assessment.
44. **INV422-44:** AL-418 retains episodic memory; AL-419 retains working-memory and attention ownership.
45. **INV422-45:** Specialist modules retain ownership of their domain reasoning and records.
46. **INV422-46:** Competency registry changes are append-only or versioned with rollback references.
47. **INV422-47:** Deprecation does not erase historical evidence or invalidate past records silently.
48. **INV422-48:** Every active skill has scope, dependencies, limitations and a responsible owner.
49. **INV422-49:** External feedback is treated as evidence to assess, not automatically as ground truth.
50. **INV422-50:** Privacy-sensitive or restricted source material is not copied into unrestricted skill records.
51. **INV422-51:** All learning artifacts retain reproducible lineage from source to candidate and approval.
52. **INV422-52:** Learning lifecycle can be replayed or marked non-replayable with explicit causes.
53. **INV422-53:** Skill promotion never grants permission to perform external actions.

## 14. Transient read-only projections

- **`LearningNeedProjection`** — Gaps, target competencies, priority rationale, task links and unresolved prerequisites.
- **`CompetencyGraphProjection`** — Competency nodes, prerequisite edges, subskills, dependencies and versioned transfer relations.
- **`LearningObjectiveProjection`** — Observable target behavior, context, acceptance criteria and failure conditions.
- **`SourceAdmissibilityProjection`** — Source identity, provenance, version, license, privacy, integrity and admissibility decisions.
- **`KnowledgeExtractionProjection`** — Extracted entities, rules, procedures, constraints, examples, ambiguities and source spans.
- **`SkillCandidateProjection`** — Candidate skill contract, algorithm, dependencies, version, evidence, tests and failure modes.
- **`LearningExperimentProjection`** — Hypothesis, sandbox, data, controls, resource budget, results and stopping state.
- **`SkillVerificationProjection`** — Correctness, test coverage, held-out performance, independent review and limitations.
- **`MasteryLifecycleProjection`** — Candidate/practiced/verified/stale/regressed state, retention, interference and promotion history.
- **`LearningGovernanceProjection`** — Approval requests, policy decisions, owners, audit lineage, deprecation and rollback references.

These projections are read-only views over versioned records. They do not themselves approve learning, promote skills or authorize execution.

## 15. Verdict vocabulary

- `PASS`
- `GAP_DETECTED`
- `OBJECTIVE_UNMEASURABLE`
- `PREREQUISITE_MISSING`
- `SOURCE_UNTRUSTED`
- `SOURCE_INADMISSIBLE`
- `LICENSE_UNCLEAR`
- `PROVENANCE_MISSING`
- `AMBIGUOUS_SOURCE`
- `CONFLICTING_RULES`
- `EXTRACTION_INCOMPLETE`
- `PROCEDURE_STEP_MISSING`
- `UNIT_MISMATCH`
- `CANDIDATE_INVALID`
- `SANDBOX_VIOLATION`
- `TEST_ORACLE_CIRCULAR`
- `TEST_COVERAGE_INSUFFICIENT`
- `FAILURE_UNDIAGNOSED`
- `REPAIR_REQUIRED`
- `REGRESSION_DETECTED`
- `TRANSFER_NOT_ESTABLISHED`
- `RETENTION_DECAY`
- `INTERFERENCE_DETECTED`
- `MASTERY_PROVISIONAL`
- `VERIFIED_IN_SCOPE`
- `INDEPENDENT_REVIEW_REQUIRED`
- `HUMAN_APPROVAL_REQUIRED`
- `PROMOTION_BLOCKED`
- `BUDGET_EXHAUSTED`
- `NOT_ASSESSABLE`
- `DEPRECATED`
- `SUSPENDED`
- `UNKNOWN`

## 16. Research dossier 121

See `docs/sources/121_SELF_DIRECTED_LEARNING_ERROR_DRIVEN_SKILL_ACQUISITION_AND_GOVERNED_ADAPTATION.md`.

## 17. Acceptance criteria

1. Learning needs are linked to evidence-backed competency gaps.
2. Objectives are observable, measurable and scoped.
3. Competency prerequisites and dependencies are explicit.
4. Sources are admissible and traceable before extraction.
5. Extracted entities, rules and procedures remain distinguishable.
6. Procedure order, branches, loops, conditions, units and exceptions are preserved.
7. Candidate skills have versioned contracts, limitations and failure modes.
8. Candidate execution is isolated from production by default.
9. Experiments declare controls, budgets and stopping conditions.
10. Failure diagnosis distinguishes source, extraction, algorithm, test and environment defects.
11. Repairs preserve history and trigger regression checks.
12. Transfer and retention are independently evaluated.
13. Mastery claims remain within verified scope.
14. Interference with existing competencies is assessed.
15. Promotion remains governed by AL-413 and never grants external action authority.

## 18. Status

Owner review NOT_STARTED. Runtime learning engine NOT_IMPLEMENTED. Skill registry NOT_IMPLEMENTED. SQL schema/migration NOT_IMPLEMENTED. Sandbox NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
