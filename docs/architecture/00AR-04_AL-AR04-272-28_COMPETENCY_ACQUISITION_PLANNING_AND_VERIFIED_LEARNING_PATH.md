# AL-AR04-272-28 — Competency Acquisition Planning and Verified Learning Path

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26 Operation Identity; AL-272-27 Coverage and Gap Detection  
**Related owners:** AL-073 Skill Registry; AL-121 Composition Contracts; AL-028 Runtime Orchestration; AL-050 Knowledge Provenance/Lifecycle; AL-071 Applicability and Guardrails; AL-107 Uncertainty; AL-113 World Model  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

AL-272-28 defines a governed method for converting an identified capability gap into a proposed, dependency-aware and verifiable learning/acquisition path. It selects among permitted knowledge acquisition methods, defines what evidence each method can produce, and specifies how a candidate capability can be evaluated without prematurely promoting it to an operational skill.

Reading a document does not create competence. The algorithm distinguishes acquiring information, extracting a candidate procedure, understanding its preconditions and limits, implementing an operation, verifying it, and demonstrating applicability in a declared context.

The output is a Learning Path Proposal and its evidence plan. It is not a self-authorized change to the canonical registry, codebase, runtime, permission model or physical environment.

## 2. Architectural ownership

- AL-272-27 identifies the gap and supplies the pinned goal/context and missing dimensions.
- AL-272-26 supplies operation identity, decomposition and scope rules.
- AL-050 owns provenance, evidence lifecycle and governed knowledge promotion. AL-272-28 must use its canonical mechanisms when present; it must not create a competing evidence ledger.
- AL-073 owns canonical skill registration and versioned skill identity.
- AL-121 owns composition contract verification.
- AL-028 owns runtime dispatch, execution sessions and runtime resource management.
- AL-071 owns applicability constraints, guardrails and authority decisions.
- AL-107 owns uncertainty representation, abstention and risk semantics.
- AL-113 owns the unified world-state representation.
- Human governance approves changes to canonical definitions, code, registry state, authority or real-world experimentation.

If a referenced canonical schema or API cannot be verified in the repository, this specification records an open integration question. It does not invent a PHP class, SQL table, endpoint or runtime capability.

## 3. Fundamental distinctions

### 3.1 Information acquisition
Obtaining source material such as papers, standards, manuals, datasets, code or observations. It creates source records, not an acquired skill.

### 3.2 Knowledge extraction
Deriving claims, entities, relations, procedures, conditions, constraints and candidate algorithms from acquired material while preserving exact provenance and uncertainty.

### 3.3 Algorithm candidate
A structured, reviewable proposal for an operation. It is not canonical, implemented, tested or authorized merely because it was extracted from a source.

### 3.4 Understanding and contract formation
Clarifying purpose, semantics, preconditions, postconditions, inputs, outputs, failure modes, scope, assumptions and counterexamples. This is separate from text extraction.

### 3.5 Implementation
Creating a traceable software or procedural realization of an approved specification. Implementation is a project action, not an automatic consequence of learning.

### 3.6 Verification
Testing whether the implementation satisfies explicit properties and contracts against pinned fixtures and environments.

### 3.7 Demonstrated applicability
Evidence that the capability works within a declared context and operating envelope. Passing a unit test does not establish broad real-world applicability.

### 3.8 Competency promotion
A governed status transition performed only by the canonical owner after required evidence and approvals. AL-272-28 can recommend a transition but cannot perform it.

## 4. Learning-path input contract

Required inputs:
1. gap_report_id and immutable snapshot reference from AL-272-27.
2. Goal, acceptance criteria, context and risk classification.
3. Unmet requirement/operation IDs and their exact scope.
4. Existing capability candidates, canonical identities and version references.
5. Dependency graph, including prerequisites and blocked successors.
6. Existing knowledge sources and evidence records with provenance.
7. Permitted acquisition methods and policy restrictions.
8. Available tools, compute, data, environments and human expertise, as verified rather than assumed.
9. Budget, time, resource and environmental constraints, if provided.
10. Applicable authority requirements and human approval points.
11. Evidence acceptance criteria and required independence.
12. Evaluator/planner version and source snapshot.

If the gap report is stale, incomplete or based on unresolved goal semantics, return PLAN_BLOCKED or PLAN_NEEDS_CLARIFICATION; do not plan against silently repaired inputs.

## 5. Learning-path object

A LearningPathProposal contains:
- immutable proposal ID and version;
- originating gap report and snapshot;
- target goal and target requirement IDs;
- proposed competency/operation identities, marked proposed where not canonical;
- baseline capability state;
- prerequisite graph and ordered/parallelizable stages;
- acquisition method per stage and selection rationale;
- source/evidence requirements and provenance;
- expected artifacts and observable outcomes;
- acceptance tests and independent review requirements;
- estimated resource categories and uncertainty ranges, where evidence supports estimates;
- safety/authority gates and human decision points;
- stopping, abstention, rollback/compensation and failure rules;
- unresolved assumptions and alternative paths;
- expected post-learning coverage delta;
- completion report and evidence references, once actually performed;
- lifecycle state and immutable change history.

A proposal version is immutable after approval. Changes create a new version with a diff and retained lineage.

## 6. Acquisition method taxonomy

### 6.1 Source study
Read primary research, standards, manuals and authoritative technical documentation. Output: source records, claims and extracted knowledge with provenance. It does not prove implementation.

### 6.2 Cross-source synthesis
Compare independent sources, identify agreement, disagreement, scope differences and unresolved claims. Output: evidence synthesis and contradiction map. Repetition across derivative sources is not independent corroboration.

### 6.3 Algorithm extraction
Derive candidate procedures, data structures, preconditions, state transitions and termination rules from source material. Output: candidate algorithm with source-to-step traceability. Textual presence does not prove correctness.

### 6.4 Formalization
Express a candidate as explicit contracts, invariants, state machines, equations or executable formal models where appropriate. Output: checkable specification and assumptions. Formalization verifies only represented properties.

### 6.5 Simulation/model exploration
Explore controlled models and generate test cases, counterexamples or parameter ranges. Output: simulation traces and model-bounded evidence. Simulation is not physical validation.

### 6.6 Software implementation
Implement an approved operation in a designated repository/module. Output: versioned source artifacts and build metadata. This method requires explicit project authorization and review.

### 6.7 Test and verification
Create and execute tests against pinned source, fixtures and environment. Output: reproducible test records and failures. A test plan alone is not test evidence.

### 6.8 Human expert review
Request domain review for semantics, hazards, standards interpretation or evidence quality. Output: attributable review with scope and limitations. A reviewer's opinion does not replace objective tests where tests are possible.

### 6.9 Controlled real-world experiment
Use only where simulation or documentary evidence cannot establish the required property and where the appropriate safety/authority owner has explicitly approved the protocol. Output: controlled observation with traceable conditions. The planner itself never launches or authorizes this experiment.

### 6.10 Transfer/adaptation study
Assess whether a known capability can transfer to a new context. Output: explicit similarity/difference analysis, assumptions, validation plan and domain limits. Transfer is not presumed from naming similarity.

## 7. Method selection rules

1. Match the method to the missing coverage dimension, not to the most convenient tool.
2. Prefer authoritative primary sources for claims about standards, mechanisms and measured results.
3. Seek independent corroboration when a claim is consequential or disputed.
4. If sources conflict, preserve both positions and plan a discriminating check; do not majority-vote derivative copies.
5. Use simulation for model exploration and test generation, not as automatic proof of physical performance.
6. Require implementation only when the target gap concerns executable capability or an executable artifact is necessary for the acceptance criterion.
7. Require human expertise where interpretation, safety, legal authority or tacit domain knowledge cannot be established mechanically.
8. Real-world experiments require explicit protocol, risk assessment, human approval and authorized executor.
9. When a lower-cost method cannot establish the required property, state the evidence limitation rather than claiming success.
10. If no admissible method can close a gap, retain the gap and return NO_VALID_ACQUISITION_PATH.

## 8. Deterministic planning procedures

### AL272-28-01 — Validate gap provenance
Confirm the originating AL-272-27 report, source snapshot, evaluator version and exact requirement references. Reject untraceable gap claims.

### AL272-28-02 — Check gap freshness
Compare current source revisions and context against the gap snapshot. Mark stale dimensions and request re-evaluation where material inputs changed.

### AL272-28-03 — Define target competency delta
Specify the exact missing operation/contract/evidence/availability condition to be acquired. Do not define vague targets such as "be smarter" or "understand robotics".

### AL272-28-04 — Preserve baseline
Record current confirmed, partial, missing, unknown, conflicting and stale states before planning. Baseline is immutable for comparison.

### AL272-28-05 — Resolve identity and scope
Use AL-272-26 to resolve operation identity and positive/negative scope. If decomposition is ambiguous, add a clarification stage instead of fabricating a canonical identity.

### AL272-28-06 — Build prerequisite graph
Identify prerequisite concepts, operations, data, tooling, implementation dependencies and authority gates. Detect cycles and missing prerequisites.

### AL272-28-07 — Search existing competencies
Check canonical registry and verified artifacts for reusable capabilities. Exact identity and contract match take precedence over lexical similarity.

### AL272-28-08 — Detect reuse, adaptation or new acquisition
Classify each candidate as REUSE_AS_IS, ADAPTATION_REQUIRED, NEW_CANDIDATE_REQUIRED, or UNRESOLVED. Reuse requires context and contract compatibility evidence.

### AL272-28-09 — Identify evidence deficit
For each missing coverage dimension, state what evidence would satisfy it and what evidence cannot satisfy it. Do not use one artifact to close unrelated dimensions.

### AL272-28-10 — Generate method candidates
Select admissible acquisition methods from §6 and attach expected outputs, constraints and evidence limitations.

### AL272-28-11 — Compare alternative paths
Compare paths by evidence sufficiency, prerequisite closure, risk, resource burden, reversibility, time uncertainty and human involvement. Do not use a hidden scalar score.

### AL272-28-12 — Select a defensible path
Choose a path only when its rationale and rejected alternatives are recorded. If no path is defensible, abstain.

### AL272-28-13 — Order stages
Topologically order dependent stages. Mark genuinely independent stages as parallelizable only where shared-resource and evidence dependencies permit.

### AL272-28-14 — Define stage contracts
For each stage specify inputs, outputs, preconditions, postconditions, failure conditions, stop rules, owner and required approval.

### AL272-28-15 — Define acceptance evidence
Specify exact evidence artifact, version, method, fixture, context, independence and acceptance predicate for every target dimension.

### AL272-28-16 — Add counterexample and falsification work
Require attempts to find failure cases, boundary conditions and competing explanations proportional to risk. A path must not only collect confirming examples.

### AL272-28-17 — Define human gates
Identify decisions that require human approval: source licensing, interpretation of normative standards, code changes, registry promotion, authority changes and physical experiments.

### AL272-28-18 — Define resource envelope
Record known compute, storage, data, tool, time and expert requirements. Unknown estimates remain unknown; do not invent precision.

### AL272-28-19 — Define stop and abstention conditions
Stop when evidence is contradictory, safety conditions fail, required sources are unavailable, assumptions break, resources exceed authorized limits or the result becomes unidentifiable.

### AL272-28-20 — Estimate expected coverage delta
Predict which AL-272-27 dimensions could change if stages pass. Label all predictions EXPECTED, never CONFIRMED.

### AL272-28-21 — Review path completeness
Check that every target gap maps to at least one stage and every stage has outputs, acceptance criteria, owner and evidence destination.

### AL272-28-22 — Submit proposal for governance
Present plan, risks, alternatives, costs, unknowns and approvals required. No implementation or experiment begins from proposal creation alone.

### AL272-28-23 — Record actual stage outcomes
After separately authorized execution, append actual outputs, failures, timestamps, revisions and evidence references. Do not overwrite the proposal or predicted outcomes.

### AL272-28-24 — Re-evaluate capability
Request a fresh AL-272-27 coverage audit against the new snapshot. Only the coverage evaluator may report changed coverage dimensions.

### AL272-28-25 — Submit competency promotion recommendation
Prepare a recommendation for the canonical owner, including evidence, limits, counterexamples and dissent. AL-073/AL-050/other relevant owners decide according to their governance.

### AL272-28-26 — Preserve learning lineage
Maintain links from goal → gap → plan → source → extracted claim/algorithm → implementation → tests → evidence → review → promotion decision. Preserve rejected and superseded candidates.

## 9. Learning path lifecycle

- DRAFT — incomplete proposal.
- NEEDS_CLARIFICATION — target or context ambiguous.
- READY_FOR_REVIEW — required plan fields populated.
- REVIEW_REQUIRED — human/owner decision pending.
- APPROVED_FOR_SCOPED_EXECUTION — approved for explicitly bounded stages only.
- PARTIALLY_EXECUTED — some authorized stages completed.
- COMPLETED_PENDING_REEVALUATION — stage outputs exist; AL-272-27 has not yet re-evaluated coverage.
- EVIDENCE_INSUFFICIENT — acquired artifacts do not meet acceptance criteria.
- BLOCKED — required prerequisite, source, resource or authority unavailable.
- ABSTAINED — no defensible path or unresolved risk.
- REJECTED — proposal rejected by authorized reviewer.
- SUPERSEDED — replaced by a newer proposal version.

Lifecycle status is separate from stage status and competency status. COMPLETED_PENDING_REEVALUATION does not mean the capability was acquired.

## 10. Stage outcome vocabulary

NOT_STARTED, READY, RUNNING, COMPLETED, FAILED, BLOCKED, ABORTED, SKIPPED_WITH_REASON, UNKNOWN_OUTCOME.

Every executed stage record must include actual timestamps where available; executor identity and authority reference; exact input/output artifact IDs and hashes; source/code/fixture/environment versions; observed result and acceptance evaluation; deviations, missing data and limitations; reviewer record when required.

A stage cannot be marked COMPLETED solely because an agent claims completion; the stage's acceptance predicate must be evaluated against recorded outputs.

## 11. Evidence and knowledge handling

1. Preserve the original source and its licensing/access conditions.
2. Store extracted claims separately from source text and retain exact source locations.
3. Distinguish direct observation, source assertion, inference, hypothesis and design proposal.
4. Record source independence; multiple citations to the same underlying dataset are not independent replications.
5. Keep contradictory claims and negative results.
6. Record extraction method/version and any transformations.
7. Never silently rewrite source meaning to fit an existing algorithm.
8. Candidate algorithms retain links to each supporting and contradicting source.
9. Evidence scope includes domain, population/object, conditions, environment, measurement and limitations.
10. A successful simulation, static proof, unit test, expert review and field experiment support different claims.
11. Promotion requires the relevant canonical owner's policy and evidence threshold.
12. Retention, versioning, revocation and correction follow AL-050 where available.

## 12. Comparing alternative learning paths

No universal weighted score is defined. The planner presents a structured comparison:
- target gap coverage;
- source authority and independence;
- expected evidence type and strength;
- prerequisite completeness;
- known and unknown resource demand;
- risk and reversibility;
- dependence on external services or proprietary tools;
- human review/approval requirements;
- ability to falsify the target hypothesis;
- transfer limitations;
- expected completion uncertainty;
- unresolved assumptions.

A preferred path must explain trade-offs and why alternatives were rejected. If paths are incomparable, retain a Pareto set or request human choice rather than inventing a ranking.

## 13. Failure, correction and negative learning

A failed acquisition stage is evidence about the attempted method or hypothesis, not proof that the target capability is impossible.

Record what was attempted, expected and observed; which assumptions failed; reproducibility; whether the failure belongs to source, extraction, formalization, implementation, test, environment or execution; remaining explanations; and whether to revise, stop or repeat.

Do not delete failed candidates. Corrections create linked new versions. Do not turn a single failed test into a broad negative generalization.

## 14. Human authority and operational boundary

AL-272-28 may prepare plans and recommendations only. It must not autonomously access restricted/licensed materials contrary to their terms; modify source code or merge changes; create, activate, register or promote a canonical skill; alter permissions, safety limits or human approval records; execute tests against production or physical systems without approval; launch real-world experiments; provision paid services or incur costs; or claim success without accepted evidence.

Every stage that changes external state or incurs cost requires an explicitly authorized workflow. Human approval is scoped to the named stage, target, environment, limits and validity period; it is not blanket approval for the entire learning path.

## 15. Invariants

1. A source read is not a skill acquired.
2. Extracted procedure is a candidate until governed.
3. Candidate identity is not canonical identity.
4. A candidate algorithm is not implementation.
5. Implementation is not verification.
6. Verification in a fixture is not universal applicability.
7. Simulation is not physical validation.
8. Expert review is not an execution result.
9. A stage plan is not a completed stage.
10. Predicted coverage delta is not confirmed coverage.
11. Promotion requires a fresh coverage evaluation and canonical-owner decision.
12. Every source-derived claim preserves provenance.
13. Contradictory and negative evidence remains visible.
14. Derivative sources are not counted as independent corroboration.
15. Evidence is scoped to context and version.
16. Unknown resource demand is not replaced with invented estimates.
17. No hidden scalar path score is used as the sole decision basis.
18. No path is selected when evidence requirements cannot be met.
19. Unresolved identity blocks canonical promotion.
20. Scope changes require re-evaluation.
21. Human approval is explicit, bounded and attributable.
22. No external mutation occurs merely because a plan exists.
23. Failed stages remain in history.
24. Same pinned inputs and planner version yield the same normalized plan.
25. Nondeterministic source discovery is recorded separately from deterministic planning.
26. AL-050 remains canonical for evidence lifecycle.
27. AL-073 remains canonical for skill registration.
28. AL-121 remains canonical for composition contracts.
29. AL-028 remains canonical for runtime execution.
30. AL-071 remains canonical for guardrails and authority.
31. AL-272-27 remains canonical for coverage re-evaluation.
32. AL-272-28 creates no competing registry, evidence ledger or runtime dispatcher.

## 16. Acceptance criteria

- A gap report can produce a fully traceable LearningPathProposal.
- Every target gap maps to one or more stages or an explicit abstention.
- Every stage specifies method, owner, prerequisites, outputs, acceptance predicate, evidence and authority requirements.
- Method selection explains evidence limitations and rejected alternatives.
- Source extraction preserves claim-level provenance and contradictions.
- Simulation, tests, expert review and physical experiments are not conflated.
- No automatic code, registry, permission or physical-world mutation is possible through this algorithm.
- Predicted coverage is clearly distinguished from confirmed coverage.
- Completion requires recorded outputs and acceptance evaluation.
- A new AL-272-27 audit is required before claiming a coverage improvement.
- Competency promotion remains with canonical owners and human governance.
- All lifecycle and stage statuses remain independently auditable.

## 17. Open integration questions

1. What exact AL-050 evidence record schema and lifecycle transitions are implemented?
2. Which canonical IThink component stores source-to-claim provenance and source-location anchors?
3. What AL-073 promotion/registration workflow is currently implemented, and which roles may approve it?
4. Which AL-028 APIs expose runtime resources without initiating execution?
5. What AL-071 mechanism records stage-scoped human approval and revocation?
6. Which repository conventions define implementation authorization and code review?
7. Are there existing goal, task, experiment and artifact identity schemas to reuse?
8. Which evidence freshness policies are already canonical?

These must be resolved by source inspection before implementation. This specification does not assume a schema or runtime API that has not been verified.
