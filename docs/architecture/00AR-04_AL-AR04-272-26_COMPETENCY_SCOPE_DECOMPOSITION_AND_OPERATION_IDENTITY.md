# AL-AR04-272-26 — Competency Scope Decomposition and Operation Identity

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Related:** AL-073 Skill Registry; AL-121 compositional skill contracts; AL-272-25 ownership projection  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a deterministic method for identifying the actual operations a competence can own, decomposing broad task descriptions into bounded operations, and preserving the distinction between an operation, a skill, a procedure, a task instance and a composition.

This specification provides semantic granularity for AL-272 ownership checks. It does not create a second skill registry, replace AL-073 SkillDefinition, or assume that every operation must become a separate skill.

## 2. Architectural finding and boundary

AL-073 already defines stable SkillDefinition identity, domain, purpose, input/output schemas, preconditions, contraindications, dependencies, resources, procedure/test references and maturity. AL-121 already defines component skills, composition graphs, interface bindings and composite contracts.

AL-272-26 adds an operation-identity and scope-analysis model for auditing those existing objects. Its records are derived audit concepts until the canonical owners approve any registry extension.

- AL-073 remains canonical for skill identity, version and runtime registration.
- AL-121 remains canonical for composition of component skills and contract verification.
- AL-272-25 projects ownership assertions and checks their integrity.
- AL-272-26 defines the granularity and identity rules used to evaluate whether a declared skill scope actually covers an operation.
- AL-071 and existing authorization owners remain responsible for authority and safety decisions.

## 3. Five distinct object classes

The following objects must not be conflated.

### 3.1 Task
A goal-bound request or work instance with context, constraints, acceptance criteria and an execution history. A task may require many operations and many skills.

### 3.2 Operation
A semantic transformation or controlled activity with explicit input conditions, intended output/effect, scope, preconditions and completion criteria. It is the unit used to express what work is being performed.

Examples: extract candidate entities from a bounded source; compare two explicit hypotheses against a declared evidence set; estimate a hidden state from a specified temporal observation sequence.

### 3.3 Skill
A versioned functional capability registered under AL-073. A skill may implement one operation or a governed set of related operations. A skill is not identical to an operation.

### 3.4 Procedure
An ordered or guarded sequence of steps that implements an operation or skill. One operation can have alternative procedures; one procedure may contain subordinate operations.

### 3.5 Composition
A versioned arrangement of component skills, data bindings, control edges, preconditions and postconditions under AL-121. A composition is not a new primitive operation merely because it joins operations.

## 4. Operation identity model

A logical OperationIdentity record contains:

- operation_id: stable, opaque identifier; never derived solely from title or numeric position;
- operation_version: immutable version of the semantic contract;
- canonical_name: concise verb-object name;
- semantic_definition: explicit transformation or activity;
- purpose: why the operation exists;
- input_contract_ref: typed input requirements;
- output_contract_ref: typed output/result requirements;
- precondition_refs;
- postcondition_refs;
- termination_and_failure_refs;
- positive_scope_refs;
- negative_scope_refs;
- context_domain_refs;
- evidence_refs: sources supporting the definition;
- parent_operation_refs;
- child_operation_refs;
- related_operation_refs with typed relation;
- implementation_refs;
- skill_owner_refs;
- lifecycle_status;
- supersedes_refs / superseded_by_refs;
- identity_hash or canonical content digest, if supported by the implementation;
- definition_status: PROPOSED, REVIEWED, CANONICAL, CONTESTED, SUPERSEDED, UNKNOWN.

This is a conceptual audit model. It does not assert that these fields exist in the current AL-073 implementation.

## 5. Stable identity rules

### 5.1 Identity is semantic, not lexical
Renaming an operation does not necessarily create a new operation. Conversely, two operations with similar names are not identical if their input/output contracts, purpose, scope or completion semantics differ.

### 5.2 Version change versus new identity
Create a new operation version when the same semantic responsibility is retained but its contract is compatibly or incompatibly revised with an explicit migration path.

Create a new operation identity when the intended transformation, accountable responsibility or semantic boundary changes materially. The old identity is retained and linked; it is never overwritten.

### 5.3 No ID reuse
A retired or superseded operation ID is never reassigned to a different meaning.

### 5.4 Aliases
Aliases are explicit, directional and provenance-bearing. An alias cannot silently merge identities. Ambiguous aliases return IDENTITY_AMBIGUOUS.

### 5.5 Identity uncertainty
When available evidence cannot establish whether two records are the same operation, preserve both and return IDENTITY_UNRESOLVED. Do not deduplicate by string similarity.

## 6. Operation decomposition

A broad operation description is decomposed only when the child operations have independently identifiable contracts or independently meaningful completion/failure conditions.

### AL272-26-01 — Capture source statement
Capture the exact phrase and source location. Preserve language, context and authorial intent. Do not normalize away qualifiers.

### AL272-26-02 — Parse action and object
Identify the action, object, input context and intended output. If any are missing, record unresolved slots rather than guessing.

### AL272-26-03 — Identify semantic boundary
Determine what transformation begins and ends. Record observable entry and exit conditions.

### AL272-26-04 — Extract preconditions
Identify data availability, provenance, authority, resource and environmental preconditions. Unknown preconditions remain unknown.

### AL272-26-05 — Extract postconditions
Define the state or artifact that demonstrates completion. Do not use vague success labels without observable criteria.

### AL272-26-06 — Extract exclusions
Record adjacent operations that are explicitly outside scope. For example, extracting a candidate is not the same as validating it or authorizing action from it.

### AL272-26-07 — Detect compound verbs
Identify phrases that bundle multiple transformations (e.g. discover, classify, validate and decide). Create decomposition candidates, not automatic new canonical operations.

### AL272-26-08 — Test independent completion
For each proposed child, ask whether it has its own inputs, outputs, failure states and completion evidence. If not, retain it as a step or sub-action rather than an independent operation.

### AL272-26-09 — Test dependency
Represent required ordering and data/control dependencies. Do not impose a sequence merely because the source sentence lists verbs in that order.

### AL272-26-10 — Preserve composition
If a parent activity is a coordinated workflow, represent it as a composition or procedure where appropriate; do not force every workflow into a flat list of operations.

### AL272-26-11 — Compare existing identities
Search canonical operation/skill records and source specifications for exact IDs, aliases and semantic contracts. Search results generate candidates only.

### AL272-26-12 — Detect over-decomposition
Reject child records that have no independent contract, meaningful output, distinct failure mode or accountable owner. Preserve the detail in the parent procedure instead.

### AL272-26-13 — Detect under-decomposition
Flag a broad operation when it contains independently owned responsibilities, incompatible permissions, distinct evidence standards or different completion semantics.

### AL272-26-14 — Create decomposition proposal
Emit a parent-child proposal with rationale, evidence, dependencies, alternatives and unresolved questions. Proposal is not canonical until approved.

### AL272-26-15 — Verify semantic coverage
Check that child operations collectively cover the parent's declared scope without silently expanding it. Uncovered and overlapping regions are explicit.

### AL272-26-16 — Verify identity stability
Check whether the decomposition preserves existing operation identities and historical references. Any migration must be explicit and reversible at the metadata level.

## 7. Scope representation

Each operation scope must describe:

1. Positive scope: what it does.
2. Negative scope: what it does not do.
3. Input boundary: accepted data and required provenance.
4. Output boundary: allowed claims, artifacts or effects.
5. Context boundary: domain, environment and applicability conditions.
6. Evidence boundary: evidence types and quality required.
7. Authority boundary: whether the operation is purely analytical, proposes an action, or performs an externally authorized action.
8. Temporal boundary: relevant time horizon, ordering and freshness constraints.
9. Resource boundary: bounded compute, time, memory and external resources.
10. Failure boundary: when it must abstain, return partial, escalate or stop.

Scope matching is contract-based. Lexical similarity may suggest a review candidate but cannot certify ownership.

## 8. Typed relations

Operation relations must use explicit types:
- DECOMPOSES_INTO: parent operation to child operations;
- REQUIRES: prerequisite operation;
- PRODUCES_INPUT_FOR: data dependency;
- ALTERNATIVE_TO: alternative method for a comparable goal;
- SPECIALIZES: narrower operation with stricter context or contract;
- GENERALIZES: broader operation with explicitly wider scope;
- CONTRASTS_WITH: distinct operation used for comparison;
- SUPERSEDES: lifecycle replacement;
- ALIAS_OF: governed naming relation;
- COMPOSED_WITH: workflow/composition relation;
- VERIFIES: independent verification relationship;
- AUTHORIZES: prohibited as an ordinary operation relation unless a canonical authority owner explicitly defines and governs that relationship.

A typed relation must include source, target, version, provenance, status and applicable context. Unspecified relation direction is invalid.

## 9. Granularity decision

Classify a candidate as one of:
- ATOMIC_OPERATION: independent semantic transformation with its own contract;
- COMPOSITE_OPERATION: coherent operation whose internal operations are explicitly represented;
- PROCEDURE_STEP: meaningful step but not independently contracted;
- SKILL_CAPABILITY: capability registered by AL-073, potentially covering multiple operations;
- TASK_INSTANCE: one execution request, not a reusable operation definition;
- UNRESOLVED: insufficient evidence.

Do not force all records into ATOMIC_OPERATION. The granularity decision must cite its evidence and counterarguments.

## 10. Ownership mapping

An operation may have:
- exactly one accountable primary owner for a given context/version; or
- a governed ownership arrangement that still identifies one accountable primary owner and separately bounded supporting/review roles.

One skill may own multiple operations. One operation may be implemented by multiple skills in different contexts or versions only when explicit context partitioning prevents ambiguous dispatch.

A reviewer is not a primary owner. An executor is not automatically an owner. A procedure author is not automatically an owner. A skill's domain label is not sufficient proof of operation ownership.

If no primary owner is established, return OWNER_MISSING. If multiple incompatible primary owners cover the same context, return OWNER_CONFLICT. If the context cannot be resolved, return OWNER_CONTEXT_AMBIGUOUS.

## 11. Example decomposition: information analysis

The broad phrase “analyse information” is not accepted as one precise operation identity. A possible decomposition proposal is:

1. register source and preserve provenance;
2. extract candidate statements/entities/measurements;
3. normalize representation without losing original values;
4. classify records under an explicit taxonomy;
5. identify relationships and temporal ordering;
6. detect discrepancies and contradictions;
7. generate competing explanatory hypotheses;
8. compare hypotheses against evidence;
9. assess evidence quality and limitations;
10. formulate a bounded conclusion;
11. independently verify selected claims;
12. record unresolved questions and abstentions.

This is a candidate workflow, not an assertion that these twelve items are already canonical operations or separate AL-073 skills. Each item must be checked for independent contracts, existing identities and accountable owners. Some may be procedure steps; others may map to existing skills; a composition may be more accurate than a flat decomposition.

## 12. AL-271 regression example

For latent-factor research intake:
- generating latent common-cause candidates and comparing models belongs to AL-122-07/08;
- reconstructing dynamic hidden states belongs to AL-164 after model contracts exist;
- multi-method construct validity belongs to AL-210;
- emergency authority and safe-stop remain AL-089;
- decommissioning and legacy lifecycle remain AL-090.

The decomposition must preserve these boundaries. A broad parent such as “analyse hidden factors” must not erase the distinct operation identities or route every child to one owner.

## 13. Deterministic outputs

The auditor returns:
- exact source statement and provenance;
- proposed operation identity and version decision;
- granularity class;
- input/output/precondition/postcondition contract coverage;
- positive and negative scope;
- typed relation graph;
- parent-child coverage and overlap report;
- existing identity matches and unresolved aliases;
- candidate owner mapping and role distinctions;
- missing/ambiguous/conflicting ownership findings;
- migration proposal, if required;
- unresolved questions and evidence gaps;
- audit status and snapshot identity.

Possible audit statuses: CERTIFIED_FOR_SCOPE_REVIEW, REVIEW_REQUIRED, BLOCKED, INCOMPLETE, SUPERSEDED, NOT_APPLICABLE. These are AL-272 audit statuses, not runtime permissions.

## 14. Invariants

1. An operation is not a skill, procedure, task or composition.
2. Operation IDs are stable and never reused.
3. A title alone cannot establish identity or ownership.
4. Similarity cannot merge identities or certify routes.
5. Unknown fields remain unknown.
6. A decomposition proposal cannot self-promote to canonical.
7. Every parent-child edge is typed and sourced.
8. Child operations cannot silently expand parent scope.
9. Over-decomposition is rejected when independent contract boundaries do not exist.
10. Under-decomposition is flagged when independent ownership, evidence or authority boundaries exist.
11. Every operation has explicit positive and negative scope or is marked incomplete.
12. Multiple primary owners require context partitioning and governance.
13. Supporting and reviewing roles never silently become primary ownership.
14. Maturity, implementation, test execution, evidence and runtime state remain separate.
15. A workflow may remain a composition rather than be flattened into atomic operations.
16. Historical identities and references are preserved.
17. Supersession never erases source history.
18. Route certification never grants execution permission.
19. Decomposition cannot alter AL-073 canonical SkillDefinition without approval.
20. AL-121 remains the owner of composition contract verification.

## 15. Acceptance criteria

- Operation, skill, procedure, task and composition have distinct definitions and identity rules.
- Decomposition is evidence-based and preserves the exact source statement.
- Positive and negative scope are both represented.
- Atomic/composite/procedure-step granularity is explicit.
- Typed relations are directional and provenance-bearing.
- Existing operation identities are reused only on contract-level match.
- Similar names and numeric proximity cannot establish identity.
- Ownership mapping retains primary/supporting/reviewer distinctions.
- Unresolved context and scope block certification.
- AL-271 regression preserves all five relevant ownership boundaries.
- No second canonical skill registry or runtime dispatcher is created.
- No PHP implementation or test execution is claimed by this document.

## 16. Open questions

1. Does IThink already define canonical operation IDs outside AL-073 SkillDefinition?
2. Which current AL-073 or AL-121 fields can express operation-level scope without schema changes?
3. Is there an existing canonical relation vocabulary that should be reused?
4. Which governance process approves new operation identities and decomposition proposals?
5. How should context partitions be represented in the existing contract model?
6. Which source format should carry canonical operation identity if the current registry has no such field?

These questions require inspection of the current implementation and governing specifications. No SQL migration, PHP class or canonical registry mutation is authorized by this specification.
