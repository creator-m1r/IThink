# AL-AR04-272-25 — Canonical Competency Ownership Registry Projection

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**Canonical registry owner:** AL-073 Skill Registry  
**Integrity auditor:** AL-272

## 1. Purpose

Define a non-duplicating, read-only ownership projection over the existing AL-073 Skill Registry. The projection makes competence ownership, scope boundaries, lifecycle, contract versions and route eligibility inspectable by AL-272 without creating a second canonical skill registry.

This specification is deliberately an adapter/projection contract. It does not create a competing registry, database, schema authority, runtime router or permission system.

## 2. Source inspection and architectural finding

AL-073 already defines:
- Skill Registry as the catalogue of functional skills, contracts, preconditions, competencies, versions and tests.
- A skill passport with stable skill_id, name, purpose, version, functional domain, task classes, input/output contracts, preconditions, contraindications, procedure, memory permissions, dependencies, resources, completion and verification criteria, errors/recovery, maturity, evidence, tests, compatibility and change history.
- A machine-readable SkillDefinition with fields: skill_id, skill_version, domain, purpose, input_schema, output_schema, preconditions, contraindications, memory_permissions, dependencies, resource_limits, procedure_ref, tests_ref and maturity.
- SkillExecution with exact skill_id, skill_version and contract_hash.
- A version-resolving invocation procedure in §14.

AL-272-25 must consume these existing identities and versioned definitions. The fields below are an audit projection and do not imply that AL-073 already stores them in this exact shape.

## 3. Architectural boundary

### 3.1 AL-073 owns
- canonical SkillDefinition identity and version;
- skill registration and registry lifecycle;
- canonical skill contract and compatibility semantics;
- runtime resolution and invocation;
- SkillExecution records.

### 3.2 AL-272 owns
- static and snapshot-bound ownership integrity findings;
- verification of declared competence ownership against canonical AL-073 skill definitions and source specifications;
- detection of ambiguous, missing, conflicting, stale or out-of-scope ownership;
- read-only projection and audit report;
- non-mutating correction proposals.

### 3.3 AL-121 owns
- composition of component skills;
- interface bindings and composite contract validation;
- composition-specific dependency and execution constraints.

### 3.4 Prohibited duplication
AL-272-25 must not:
1. create a second canonical skill_id namespace;
2. independently register, activate, deactivate or delete skills;
3. maintain a divergent skill_version counter;
4. override AL-073 compatibility decisions;
5. duplicate SkillExecution as a competing runtime ledger;
6. grant runtime permissions;
7. edit AL-073 registry records;
8. infer registration from a Markdown file or README entry;
9. treat the projection as runtime dispatch authority;
10. claim that a documented skill is implemented or active without admissible AL-073 evidence.

## 4. Projection model

The projection is a derived, immutable-for-audit view. It is recomputed from a pinned AL-073 registry snapshot and pinned canonical source documents.

### 4.1 ProjectionRecord

The following is a logical audit record, not a command to add a second database table:

- projection_record_id;
- source_registry_id / source_registry_version, if exposed by AL-073;
- source_snapshot_ref and source_commit;
- skill_id;
- skill_version;
- canonical_skill_definition_ref;
- skill_definition_hash, if obtainable from the source;
- domain and purpose copied from the canonical definition;
- declared_operation_refs;
- declared_positive_scope_refs;
- declared_negative_scope_refs;
- canonical_owner_ref, where an explicit owner declaration exists;
- supporting_role_refs, separately typed;
- source_spec_refs;
- lifecycle_status and lifecycle_source_ref;
- contract_ref and contract_hash;
- compatibility_evidence_refs;
- maturity and evidence_status, kept distinct;
- implementation_status and test_execution_status, kept distinct;
- unresolved_fields;
- projection_ruleset_version;
- projection_created_at;
- projection_validity: CURRENT_FOR_SNAPSHOT, STALE, INCOMPLETE, CONFLICTED.

Fields not exposed or not supported by source evidence remain UNKNOWN or NOT_PROVIDED. They must never be filled by title similarity, numeric ID order, guesswork or generated summaries.

### 4.2 Ownership declaration

Ownership is a separate typed assertion linked to SkillDefinition, not an inferred attribute of the skill title.

Logical fields:
- ownership_assertion_id;
- operation_id;
- primary_owner_skill_id;
- primary_owner_skill_version;
- role: PRIMARY_OWNER, SUPPORTING_EXECUTOR, REVIEWER, ADVISOR, OBSERVER;
- positive_scope_ref;
- negative_scope_ref;
- applicability_context_ref;
- source_spec_ref and exact section/line;
- assertion_status: PROPOSED, CANONICAL, SUPERSEDED, CONTESTED, UNKNOWN;
- supersedes_assertion_ref;
- approval_evidence_ref where governance requires it.

An assertion is canonical only when its authority source and approval requirements are satisfied under existing project governance. A projection cannot promote PROPOSED to CANONICAL.

### 4.3 Route projection

A route projection binds:
- route_id and route_version;
- caller skill_id/version;
- operation_id;
- target skill_id/version;
- input/output contract refs;
- ownership assertion ref;
- source snapshot and hash;
- AL-272 audit status and findings.

The projection does not invoke the target. AL-073 remains the only runtime invocation authority.

## 5. Deterministic procedures

### AL272-25-01 — Pin registry snapshot
Acquire an exact AL-073 registry revision or immutable snapshot. If the registry exposes no stable revision or snapshot identity, record this limitation and return INCOMPLETE.

### AL272-25-02 — Enumerate canonical SkillDefinitions
Enumerate only records actually returned by the canonical registry interface. Preserve exact IDs and versions. Never construct missing records from repository search results.

### AL272-25-03 — Resolve canonical source
Resolve each procedure_ref and canonical specification reference. Preserve commit, hash, version, status and exact location. Unavailable sources remain unresolved.

### AL272-25-04 — Project existing fields
Map AL-073 SkillDefinition fields without changing their meaning. Do not silently reinterpret domain as operation ownership or maturity as runtime activation.

### AL272-25-05 — Extract ownership assertions
Extract explicit ownership claims from canonical source documents and governed registry metadata where available. Distinguish declared facts from review candidates.

### AL272-25-06 — Resolve role distinctions
Preserve PRIMARY_OWNER, SUPPORTING_EXECUTOR, REVIEWER, ADVISOR and OBSERVER. Missing role is UNKNOWN; it is not PRIMARY_OWNER by default.

### AL272-25-07 — Validate positive scope
Require explicit operation/scope evidence. A broad domain label alone cannot certify ownership of every operation in that domain.

### AL272-25-08 — Validate negative scope
Preserve explicit exclusions and reject a route that delegates an excluded operation to the target.

### AL272-25-09 — Validate identity and version
Bind the ownership assertion to exact skill_id and skill_version. No implicit latest-version substitution.

### AL272-25-10 — Compare contract hashes
Compare source contract identity with the registry's contract identity where exposed. A mismatch is CONTRACT_SOURCE_DRIFT; missing hash is UNKNOWN, not a match.

### AL272-25-11 — Validate lifecycle
Use the canonical registry lifecycle if it exists. If lifecycle is not exposed, record NOT_PROVIDED and do not invent ACTIVE. Runtime eligibility must be deferred to AL-073.

### AL272-25-12 — Detect duplicate ownership
Detect overlapping primary-owner assertions for the same operation and context. Permit multi-party participation only with explicit role partitioning and accountable primary owner.

### AL272-25-13 — Detect missing ownership
Identify operations referenced by routes that have no admissible canonical primary owner.

### AL272-25-14 — Detect ambiguity and conflict
Preserve all competing claims and their sources. Return OWNER_AMBIGUOUS or OWNERSHIP_CONFLICT; never resolve by majority vote or newest timestamp alone.

### AL272-25-15 — Verify source precedence
Apply AL-272 §5 and project governance. Generated indexes and dependent documents are evidence of references, not authority to redefine ownership.

### AL272-25-16 — Detect stale projections
Invalidate projection records when registry revision, source hash, contract version, ownership assertion or ruleset version changes.

### AL272-25-17 — Compare cross-layer records
Compare canonical spec, AL-073 registry, AL-121 composition references, implementation, tests, experiment plans and indexes. Missing evidence is reported by layer.

### AL272-25-18 — Emit route eligibility finding
Emit only an AL-272 integrity status: ROUTE_CERTIFIED, REVIEW_REQUIRED, BLOCKED, INCOMPLETE, SUPERSEDED or NOT_APPLICABLE. This is not a runtime authorization.

### AL272-25-19 — Produce correction proposal
Provide exact source, old claim, proposed claim, evidence, affected dependants and migration order. Do not write to canonical registry or source documents.

### AL272-25-20 — Explain projection limits
Report which source fields were unavailable, inferred candidates not promoted, unresolved ownership and snapshot coverage limitations.

## 6. Status separation

The following status domains must never be collapsed:
- registry lifecycle (as defined by AL-073, if exposed);
- ownership assertion status;
- AL-073 maturity;
- evidence status;
- implementation status;
- test authoring status;
- test execution status;
- AL-272 audit status;
- AL-073 runtime invocation result;
- AL-071 authorization state.

For example, an ownership assertion may be CANONICAL while implementation is NOT_IMPLEMENTED; a skill may be mature in documentation but not registered; a route may be ROUTE_CERTIFIED while runtime invocation later returns NOT_REGISTERED. Each statement must retain its own source and timestamp.

## 7. Fail-closed conditions

Return INCOMPLETE or BLOCKED when:
- canonical registry snapshot cannot be pinned;
- exact skill identity/version cannot be resolved;
- ownership is based only on title/domain/ID sequence;
- positive scope is absent;
- negative scope conflicts with requested operation;
- multiple primary owners conflict;
- a canonical source is inaccessible or contradictory;
- contract hash or version mismatch is detected;
- a historical assertion is used as current;
- an unknown lifecycle is treated as active;
- a projection is stale;
- a route attempts to use projection as runtime authorization.

No silent fallback to a similarly named skill is permitted.

## 8. AL-271 / AL-241 regression mapping

The projection must preserve:
- AL-089 ownership of emergency authority and safe-stop operations;
- AL-090 ownership of decommissioning and legacy management;
- AL-122-07/08 ownership of latent common-cause candidate generation and model comparison;
- AL-164 ownership of dynamic hidden-state reconstruction after model contracts exist;
- AL-210's bounded multi-method construct-validity role.

The AL-271 latent-factor route must resolve to AL-122-07/08. AL-089 and AL-090 must be rejected as out-of-scope. AL-164 and AL-210 must not be silently promoted to primary owner for AL-271 candidate generation.

## 9. Acceptance criteria

1. The projection reads AL-073 identities without creating a second identity namespace.
2. Every projected field retains source provenance.
3. Unknown and unavailable fields remain explicit.
4. SkillDefinition versions remain unchanged.
5. Ownership role distinctions are preserved.
6. No projection operation mutates the canonical registry.
7. No AL-272 result invokes a skill or grants permission.
8. Stale source/registry snapshots invalidate the projection.
9. Conflicts and missing owners fail closed.
10. AL-271 regression resolves to AL-122-07/08 and rejects AL-089/090.
11. AL-121 composition records are treated as composition evidence, not primary registry authority.
12. Maturity, implementation, tests, evidence, runtime and authorization states remain distinct.

## 10. Open questions requiring source inspection

1. Does the actual AL-073 registry expose an immutable registry revision or content hash?
2. Does it expose lifecycle state, or is lifecycle currently represented elsewhere?
3. Where are canonical operation IDs and positive/negative scope declarations currently stored?
4. Is there a governed machine-readable owner assertion source, or must one be proposed through project governance?
5. What stable source reference format is already used by the PHP implementation?
6. Which exact AL-073 interface can provide a read-only registry snapshot without triggering runtime behavior?

These questions are intentionally unresolved. No database table, PHP class, SQL migration or runtime API should be added until the existing registry implementation and governance contracts have been inspected.

## 11. Change control

Any future machine-readable extension must be proposed to AL-073's owner, reviewed for compatibility and approved through the existing governance process. AL-272-25 may describe the required projection and report missing metadata, but cannot independently add fields to canonical SkillDefinition or alter registry behavior.
