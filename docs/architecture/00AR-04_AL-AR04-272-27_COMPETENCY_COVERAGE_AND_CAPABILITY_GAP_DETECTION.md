# AL-AR04-272-27 — Competency Coverage and Capability Gap Detection

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Related:** AL-272-25 Ownership Projection; AL-272-26 Operation Identity; AL-073 Skill Registry; AL-121 Composition Contracts; AL-028 Runtime Orchestration; AL-071 Applicability and Guardrails; AL-050 Evidence and Knowledge Lifecycle  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a deterministic, evidence-aware method to calculate what a system is capable of doing for a specified goal, context and time, and to identify exact missing capabilities, contracts, implementations, tests, evidence, permissions or runtime resources that prevent completion.

The algorithm must not collapse "described", "registered", "implemented", "tested", "approved", "available" and "successfully executed" into one boolean field. A documented algorithm is not necessarily implemented; an implementation is not necessarily tested; a passed test does not automatically grant operational authorization; a skill that exists may be unavailable in the current environment.

AL-272-27 produces a snapshot-bound capability coverage report and a gap set. It does not create or own skills, change canonical registries, authorize actions, dispatch runtime execution, or claim autonomous self-improvement.

## 2. Architectural ownership and non-duplication

- AL-073 remains canonical for skill identity, version, registration and invocation contracts where those are defined.
- AL-121 remains canonical for composition graphs, interface bindings and composite contract verification.
- AL-028 remains the runtime orchestration/dispatch owner; AL-272-27 does not infer runtime availability from documentation.
- AL-071 remains the owner of applicability constraints, guardrails and authority decisions.
- AL-050 remains the owner of provenance and governed evidence/knowledge lifecycle.
- AL-272-25 projects ownership assertions without creating a second skill registry.
- AL-272-26 provides operation identity and granularity rules.
- AL-272-27 evaluates coverage of goal-required operations by admissible evidence and reports gaps.

If a canonical source or implementation field cannot be located, the report records SOURCE_UNAVAILABLE or UNKNOWN. It must not manufacture a registry field, infer one from a filename, or treat a specification's assertion as proof that the referenced runtime mechanism exists.

## 3. Core distinctions

### 3.1 Requirement
A bounded operation or condition required to satisfy a goal in a declared context. Requirements can be mandatory, conditional, optional or explicitly excluded.

### 3.2 Capability
A reusable functional ability represented by a canonical skill, verified operation, or governed composition. A capability claim must reference the exact source identity and version.

### 3.3 Evidence
A source that supports a specific status claim. Evidence has provenance, scope, timestamp/snapshot, method, result and limitations. Evidence for one layer does not prove a different layer.

### 3.4 Coverage
The degree to which a requirement is supported by a capability at each required maturity/availability layer. Coverage is multidimensional, not a single percentage.

### 3.5 Gap
A precisely classified unmet or unverified requirement, such as missing operation identity, missing owner, absent implementation, failing test, insufficient evidence, missing authority, incompatible contract or unavailable runtime resource.

### 3.6 Goal-context snapshot
An immutable audit input containing goal, context, constraints, required operation set, canonical source snapshots, environment description and time of evaluation. A coverage result is valid only for this snapshot and must be recalculated when relevant inputs change.

## 4. Coverage dimensions

Every requirement is evaluated independently across these dimensions:

1. Semantic definition: is the operation meaning and boundary sufficiently defined?
2. Identity: does it have a stable canonical identity or a governed unresolved proposal?
3. Ownership: is an accountable primary owner established for the applicable context?
4. Contract: are input, output, preconditions, postconditions, failures and exclusions specified?
5. Registration: is the relevant skill registered in the canonical registry, if registration is required?
6. Implementation: is there a traceable implementation artifact for the exact identity/version?
7. Verification: are tests or other verification procedures defined and linked?
8. Test execution: have relevant tests actually been run against the identified implementation and fixture?
9. Evidence: does evidence support the claimed scope and operating conditions?
10. Applicability: do context, environment and constraints fall within the verified scope?
11. Authorization: are required permissions and human approvals present for this action?
12. Runtime availability: are the required executor, dependencies, resources and services currently available?
13. Operational outcome: if already executed, is there a traceable execution result and outcome status?

Each dimension has its own status. NOT_REQUIRED must include a reason and policy/source reference; it cannot be used to hide a missing control.

## 5. Status vocabulary

Use explicit statuses per dimension:

- CONFIRMED — admissible evidence establishes the condition for the pinned scope/version.
- PARTIAL — some, but not all, required subconditions are established.
- MISSING — the required artifact or condition is absent.
- UNKNOWN — the source does not establish whether the condition holds.
- CONFLICTING — admissible sources disagree.
- STALE — evidence exists but is outside its validity/freshness policy or refers to an obsolete version.
- NOT_APPLICABLE — the dimension does not apply, with a reason.
- NOT_REQUIRED — an explicit governing policy waives the requirement for this goal/context.
- BLOCKED — an upstream condition prevents reliable evaluation.
- NOT_EVALUATED — the audit has not evaluated this dimension.

Never map UNKNOWN, NOT_EVALUATED, MISSING or CONFLICTING to CONFIRMED. PARTIAL is not full coverage.

## 6. Required inputs

The evaluator accepts:
- goal identifier and exact goal statement;
- context/environment identifier and relevant properties;
- required outcomes and acceptance criteria;
- constraints, exclusions and risk classification;
- operation requirement set from AL-272-26 or an explicitly marked unresolved requirement proposal;
- dependency and composition graph from canonical sources;
- pinned AL-073 registry snapshot and exact skill versions, where available;
- AL-121 composition contract snapshot, where relevant;
- implementation references and immutable revision identifiers;
- test specifications, fixture versions and execution records;
- evidence records with provenance and limitations;
- applicability and authorization decisions from their canonical owners;
- runtime capability/resource snapshot from AL-028 or actual environment probes;
- audit timestamp and policy versions.

If the goal is vague, the evaluator first emits GOAL_UNDERSPECIFIED; it must not invent a requirement set and report false precision.

## 7. Deterministic evaluation procedure

### AL272-27-01 — Freeze audit context
Create a snapshot identifier over the exact goal, context, constraints, source revisions, environment and policy versions. Preserve source timestamps and hashes where available.

### AL272-27-02 — Normalize goal requirements
Convert goal acceptance criteria into bounded requirement candidates. Preserve the original wording and provenance. Distinguish outcomes from operations and constraints.

### AL272-27-03 — Decompose required work
Use AL-272-26 rules to identify operations, suboperations, procedure steps and compositions. Do not promote decomposition candidates to canonical identities.

### AL272-27-04 — Build dependency graph
Represent required operations and prerequisite, data, verification and sequencing edges. Detect missing nodes, cycles, impossible ordering and untyped edges. Do not infer execution order from document order.

### AL272-27-05 — Resolve canonical identities
Match each requirement to existing operation/skill/composition identities using exact IDs and contract-level evidence. Lexical similarity is candidate-generation only.

### AL272-27-06 — Resolve accountable ownership
Read ownership projection and canonical source records. Distinguish primary owner, executor, reviewer, contributor and advisor. Missing or conflicting owners remain explicit gaps.

### AL272-27-07 — Evaluate semantic and contract completeness
Check positive/negative scope, inputs, outputs, preconditions, postconditions, failure/termination, units, temporal meaning and context. Missing fields are not filled by guesswork.

### AL272-27-08 — Evaluate canonical registration
Check exact skill ID/version in the pinned canonical registry snapshot. A Markdown specification, README entry, class name or test filename alone does not establish registration.

### AL272-27-09 — Evaluate implementation traceability
Check that an implementation artifact is linked to the exact operation/skill contract version. A planned class, pseudocode or specification is not an implementation.

### AL272-27-10 — Evaluate verification design
Check that tests, fixtures, acceptance criteria and independent verification references exist and target the claimed scope.

### AL272-27-11 — Evaluate execution evidence
Verify that test results are actual recorded executions against identified source revisions and fixtures. Authored tests, CI configuration or an unexecuted plan are not execution evidence.

### AL272-27-12 — Evaluate evidence sufficiency
Assess source provenance, reproducibility, independence, scope, recency, contradictory findings and known limitations. Evidence cannot be transferred to a broader domain without an explicit transfer argument.

### AL272-27-13 — Evaluate applicability
Compare requested context with the verified operating envelope, exclusions, assumptions, environment and known counterexamples. Out-of-scope conditions are not covered.

### AL272-27-14 — Evaluate authorization separately
Read required authority decisions and approvals from canonical authority owners. Coverage analysis cannot grant or infer permission.

### AL272-27-15 — Evaluate runtime availability
Check actual environment/registry availability, dependency resolution, resource limits and executor status using authoritative runtime data. Static docs cannot prove present availability.

### AL272-27-16 — Evaluate composition coverage
Where several capabilities must cooperate, require AL-121-compatible bindings and composite contract verification. Component-level coverage does not automatically prove composition-level coverage.

### AL272-27-17 — Detect single points of failure
Identify requirements whose only candidate owner, implementation, dependency, evidence source or runtime resource is unavailable or unverified. Report fragility; do not silently substitute an unverified alternative.

### AL272-27-18 — Detect duplicate and overlapping coverage
Identify multiple candidates claiming the same scope and conflicting definitions. Do not merge or choose by numeric ID, filename order or lexical score.

### AL272-27-19 — Classify gaps
Assign one or more gap classes from §8. Every gap must point to a requirement, failed dimension, source evidence and blocking dependency.

### AL272-27-20 — Determine goal-level result
Aggregate requirement-level findings using mandatory/conditional/optional semantics. Mandatory blocked or missing requirements prevent GOAL_COVERAGE_CONFIRMED.

### AL272-27-21 — Produce remediation proposals
Propose bounded next actions: clarify goal, define operation, resolve ownership, complete contract, implement, add tests, execute tests, gather evidence, request authorization, provision resource or revise composition. Proposals are not automatic mutations.

### AL272-27-22 — Verify report reproducibility
Re-run deterministic evaluation against the same pinned snapshot and confirm identical normalized outputs. Record nondeterministic external observations separately.

### AL272-27-23 — Preserve audit history
Store or export report identity, source snapshot, evaluator version, policy version, status transitions and human review. Corrections create new reports; prior reports are not overwritten.

### AL272-27-24 — Recompute on relevant change
Invalidate or mark stale only the affected coverage dimensions when operation contracts, implementation, test evidence, context, policy, permissions, runtime or dependency versions change. Never preserve a green result across a material source change without re-evaluation.

## 8. Gap taxonomy

- GOAL_UNDERSPECIFIED
- REQUIREMENT_UNRESOLVED
- OPERATION_IDENTITY_MISSING
- OPERATION_SCOPE_INCOMPLETE
- OPERATION_DECOMPOSITION_AMBIGUOUS
- OWNER_MISSING
- OWNER_CONFLICT
- OWNER_CONTEXT_AMBIGUOUS
- CONTRACT_MISSING
- CONTRACT_INCOMPATIBLE
- DEPENDENCY_MISSING
- DEPENDENCY_CYCLE
- SKILL_NOT_REGISTERED
- IMPLEMENTATION_MISSING
- IMPLEMENTATION_VERSION_MISMATCH
- TEST_SPEC_MISSING
- TEST_NOT_EXECUTED
- TEST_FAILED
- TEST_FIXTURE_UNPINNED
- EVIDENCE_INSUFFICIENT
- EVIDENCE_CONFLICTING
- EVIDENCE_STALE
- APPLICABILITY_UNPROVEN
- OUT_OF_SCOPE
- AUTHORIZATION_MISSING
- HUMAN_APPROVAL_PENDING
- RUNTIME_UNAVAILABLE
- RESOURCE_INSUFFICIENT
- COMPOSITION_UNVERIFIED
- SINGLE_POINT_OF_FAILURE
- COVERAGE_OVERLAP_CONFLICT
- SOURCE_UNAVAILABLE
- SNAPSHOT_INCOMPLETE

Gap classes may co-occur. Do not compress several independent causes into a generic "skill missing".

## 9. Goal-level result states

- GOAL_COVERAGE_CONFIRMED — every mandatory requirement is covered across all required dimensions for the pinned context; no unresolved blocking conflicts remain. This is an audit result, not an execution guarantee or permission.
- GOAL_COVERAGE_PARTIAL — some mandatory requirements are covered, but one or more mandatory gaps remain.
- GOAL_COVERAGE_BLOCKED — evaluation cannot proceed reliably because critical sources, authority decisions or context are unavailable/conflicting.
- GOAL_COVERAGE_UNRESOLVED — requirement semantics or identity remain unresolved.
- GOAL_OUT_OF_SCOPE — requested context violates an established scope boundary.
- GOAL_NOT_EVALUATED — no valid evaluation has been completed.

Optional gaps do not block goal coverage only when the goal specification explicitly marks them optional. Conditional requirements must be evaluated against their declared activation predicates. An unknown predicate is not false.

## 10. Coverage calculation: no misleading scalar

The primary result is a per-requirement, per-dimension matrix. Do not calculate one percentage by averaging heterogeneous dimensions.

A supplementary numeric summary may be provided only when:
- mandatory requirements and their weights are defined by the goal owner;
- each dimension's aggregation policy is explicit;
- unknown, conflicting, stale and not-evaluated values are not silently counted as covered;
- the numerator, denominator, exclusions and weighting are shown;
- the result is labelled a descriptive score, not a probability of success.

Default weighting is none. Without an approved aggregation policy, report counts by status and gap class, not a synthetic capability percentage.

## 11. Report contract

Each report contains:
1. report ID, timestamp, evaluator version and audit snapshot ID;
2. exact goal and context statement;
3. pinned source revisions and policy versions;
4. normalized requirement list with provenance;
5. dependency/composition graph and validation findings;
6. requirement-to-operation-to-skill mapping;
7. per-dimension status matrix with evidence references;
8. gap records with severity, dependencies and affected requirements;
9. goal-level result and exact blocking conditions;
10. candidate remediation actions with expected evidence of completion;
11. unresolved questions, conflicts and abstentions;
12. human review/approval record, if required;
13. reproducibility metadata and change invalidation rules.

## 12. Remediation ordering

The evaluator may propose a dependency-aware order but must not execute it autonomously. Default precedence:
1. clarify goal/context and acceptance criteria;
2. resolve requirement semantics and operation identity;
3. resolve ownership and authority boundaries;
4. complete contracts and dependency definitions;
5. implement the missing operation or adapter;
6. create verification fixtures and tests;
7. execute tests against pinned revisions;
8. collect independent evidence and applicability checks;
9. obtain required human/authority approvals;
10. verify runtime availability and resource provisioning;
11. re-run full coverage audit.

The order may branch where independent gaps exist. No implementation task is created automatically unless an authorized project workflow explicitly accepts the proposal.

## 13. Safety, authority and self-improvement boundary

AL-272-27 is an auditor and planning aid. It may identify a missing capability and propose how to close the gap. It may not:
- edit its own evaluator or canonical source specifications;
- create/activate skills or change registry entries;
- change permissions or human approval state;
- deploy code, launch external experiments or command physical equipment;
- reinterpret failed tests as success;
- remove evidence that contradicts a desired result;
- promote a proposed algorithm to implemented, verified or operational status.

Any change to canonical skill identity, registry schema, ownership, runtime policy or authority remains subject to the relevant owner and human governance.

## 14. Invariants

1. Capability status is multidimensional.
2. Documentation is not implementation evidence.
3. Implementation is not test execution evidence.
4. Test execution is not authorization.
5. Authorization is not proof of technical correctness.
6. Runtime availability is time- and environment-specific.
7. Successful execution in one context does not establish universal applicability.
8. Unknown is never silently converted to false or true.
9. Conflicting sources remain visible.
10. Evidence is bound to exact versions, scope and context.
11. Every requirement is traceable to goal acceptance criteria.
12. Every capability claim is traceable to canonical identity and source.
13. A skill name or filename cannot prove registration.
14. A test plan cannot prove a test passed.
15. A CI workflow file cannot prove a workflow ran.
16. A component skill's coverage does not prove composition coverage.
17. Optional requirements cannot be silently reclassified as mandatory or vice versa.
18. Conditional requirements use explicit activation predicates.
19. Unknown activation predicates remain unresolved.
20. No default scalar capability percentage is emitted.
21. Ownership conflicts are not resolved by ranking or lexical score.
22. Gap proposals cannot self-authorize implementation.
23. Human approvals are separately evidenced and immutable in audit history.
24. Every result is bound to a reproducible snapshot.
25. Material source changes invalidate affected evidence.
26. Audit history is append-only or version-preserving.
27. AL-073 remains canonical for skill registry identity.
28. AL-121 remains canonical for composition contract verification.
29. AL-028 remains canonical for runtime orchestration.
30. AL-071 remains canonical for applicability and guardrails.
31. AL-050 remains canonical for evidence and knowledge lifecycle.
32. AL-272-27 does not create a second registry, dispatcher or permission system.

## 15. Acceptance criteria

- The evaluator distinguishes every coverage dimension in §4.
- The report can show one requirement as defined but unimplemented, implemented but untested, tested but unauthorized, or registered but unavailable.
- Every status has an admissible evidence rule.
- Every gap has a typed class and traceable source.
- Goal-level aggregation respects mandatory, conditional and optional requirements.
- No default weighted capability percentage is generated.
- Composition coverage is independently checked.
- The AL-271 routing regression is preserved.
- Reproducibility and invalidation are explicit.
- Remediation remains proposal-only.
- No canonical registry mutation, runtime dispatch or authorization is introduced.
- Implementation and execution status remain honestly reported.

## 16. Open questions

1. What exact machine-readable AL-073 registry snapshot interface is currently implemented?
2. Which AL-028 source provides authoritative runtime availability and resource snapshots?
3. Which AL-050 evidence schema is canonical for test and experiment results?
4. How are AL-071 authorization and applicability decisions exposed to read-only audits?
5. Does the existing IThink project define a goal/acceptance-criteria schema that can be reused?
6. Which human governance roles approve operation decomposition, ownership and remediation proposals?
7. Is there an existing canonical policy for evidence freshness and expiry?

These questions require source-level inspection. No unverified field, database table, API, PHP class or runtime feature is assumed by this document.
