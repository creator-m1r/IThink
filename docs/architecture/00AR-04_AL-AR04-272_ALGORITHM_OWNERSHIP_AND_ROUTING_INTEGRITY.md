# AL-AR04-272 — Algorithm Ownership and Routing Integrity

**ID:** AL-AR04-272  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 — architecture specification; implementation and execution not claimed  
**Class:** unified-mind infrastructure competence; governance and static integrity analysis  
**Primary purpose:** prevent routing to a competence that does not own the requested operation, prevent superseded documentation from being treated as normative, and preserve traceable, fail-closed routing decisions.

## 1. Architectural position

AL-272 is an integrity auditor and policy gate for algorithm ownership and routing metadata. It does not become a second cognitive router, a second skill registry, a new authority system, or an autonomous architecture editor.

Canonical responsibilities remain:
- **AL-073:** unified cognitive runtime, skill invocation, shared state and registry contracts.
- **AL-121:** composition and verification of skill execution contracts.
- **AL-112 / established governance owners:** global resource and execution constraints, where their current contracts apply.
- **AL-071 and existing authorization/safety owners:** authority, consent, interlocks and safety decisions.
- **AL-272:** verify that declared routes, references, versions and lifecycle statuses are consistent with those canonical owners and source documents.

AL-272 may report a defect and propose a correction. It may not silently change a canonical owner, grant permissions, activate/deactivate a runtime skill, edit source specifications, approve a merge, or override a human decision.

## 2. Problem statement

A routing defect can survive even when every individual document appears internally coherent. Examples:
1. A route points to an algorithm whose identifier exists but whose documented responsibility is unrelated.
2. A historical section contains a superseded route without an explicit warning, so downstream extraction treats it as active.
3. A document is corrected while an index, implementation, test, or dependent specification retains the old route.
4. A skill ID is reused, duplicated, or ambiguously mapped to multiple owners.
5. A target exists but its version or contract is incompatible with the caller.
6. A route is declared ready although its owner is unknown, unverified, deprecated, inactive, or not registered.
7. A routing graph contains a cycle, an unreachable target, or an unapproved transition.
8. A summary or generated index is treated as stronger authority than the canonical full specification.

The AL-271 / AL-241 incident is a concrete regression fixture: AL-089 is emergency authority and safe-stop ownership, not latent-factor discovery. AL-122-07/08 owns latent common-cause candidate generation and model comparison; AL-164 owns dynamic latent-state reconstruction after model contracts exist; AL-210 owns multi-method construct validity. The AL-241 §16 legacy statement must be marked historical/superseded, while §17 records the corrected route. AL-272 must detect the stale claim if the warning or authoritative correction is missing.

## 3. Goals and non-goals

### 3.1 Goals
- Resolve a requested operation to one canonical owner or an explicitly governed set of owners.
- Validate the semantic scope of a route against the target's responsibility contract.
- Verify lifecycle status, version compatibility, input/output contracts and required evidence.
- Distinguish canonical, supplemental, historical, deprecated, superseded, archived, proposed and unknown material.
- Detect stale references across architecture specifications, indexes, runtime registries, implementation, tests and experiment plans.
- Detect duplicate ownership, ambiguous ownership, missing ownership and cycles.
- Preserve exact source references, line ranges, hashes, versions and the reasoning behind each finding.
- Produce deterministic audit reports and correction proposals.
- Fail closed: unresolved ownership or contradictory authoritative sources block dispatch rather than guessing.

### 3.2 Non-goals
- AL-272 does not decide the truth of domain knowledge.
- It does not infer a competence's scope from its numeric ID or title alone.
- It does not replace AL-073 runtime invocation or AL-121 contract composition.
- It does not grant authorization or safety clearance.
- It does not infer that a documented algorithm is implemented or operational.
- It does not promote a proposal, hypothesis or draft to canonical status.
- It does not edit documents or registries automatically.
- It does not claim that absence from a search result proves absence from the repository.
- It does not treat internal voting or repeated copies of one source as independent evidence.

## 4. Terminology

| Term | Definition |
|---|---|
| Canonical owner | The single accountable competence for a defined operation, or an explicitly documented ownership set with a primary owner and bounded supporting roles. |
| Route | A directed, typed handoff from a caller or producing operation to a target competence. |
| Operation | The semantic task being delegated, independent of the target's display name or numeric ID. |
| Ownership contract | Versioned declaration of the target's scope, exclusions, accepted operations, inputs, outputs, prerequisites and lifecycle. |
| Authority source | The source document or governed registry allowed to establish a particular fact. |
| Historical reference | Preserved evidence of a prior state that must not be used as current normative routing. |
| Supersession | Explicit replacement of a prior statement or version by a newer authoritative statement. |
| Route certificate | A deterministic record that a route passed a specified integrity audit at a particular snapshot. |
| Unknown | A value not established by available admissible evidence; it is not equivalent to false or absent. |
| Conflict | Two or more admissible sources make incompatible claims about the same scoped fact. |

## 5. Authority and source precedence

AL-272 must not invent a universal precedence order that overrides the repository's governance. It applies the following source-resolution protocol:

1. Read the root governance instructions and the unified-mind constitution.
2. Read the applicable canonical algorithm/competence specification in full, including amendments and supersession notes.
3. Read the AL-073 runtime contract and AL-121 composition contract for invocation semantics.
4. Read the current skill/competence registry and implementation registry, if present.
5. Read dependent specifications, indexes, tests and experiment plans as evidence of references, not as automatic authority to redefine ownership.
6. Compare versions, effective dates, status, explicit supersession links and source hashes.
7. If two admissible canonical sources conflict and no explicit governance rule resolves the conflict, return **OWNERSHIP_CONFLICT** and block dispatch.
8. Never select a source merely because it is newer by timestamp, shorter, easier to parse, or found in a generated index.

A source record must include: source ID, repository path or immutable URI, revision/commit, content hash, version, status, relevant section/line range, effective interval if defined, and whether it is normative, supplemental or historical.

## 6. Ownership contract

Every routable operation must resolve against a versioned ownership contract containing:

- `owner_id` and stable identity;
- `owner_version` and `contract_version`;
- canonical source references and hashes;
- operation IDs and semantic descriptions;
- positive scope: operations the owner is responsible for;
- negative scope: adjacent operations it explicitly does not own;
- accepted input types, required provenance and preconditions;
- output types, status values and guarantees;
- upstream and downstream dependencies;
- supporting reviewers, where applicable, distinguished from the primary owner;
- lifecycle state: PROPOSED, ACTIVE, DEPRECATED, SUPERSEDED, ARCHIVED, UNKNOWN;
- supersedes / superseded_by links;
- compatibility rules and migration policy;
- tests and evidence supporting the declared contract;
- human governance decision and its exact scope, where required.

A title, filename, numeric sequence, README bullet, source-code comment or search excerpt alone is insufficient to establish ownership.

## 7. Route contract

A route declaration must contain:
- `route_id`, route version and lifecycle state;
- caller ID/version and exact operation ID;
- target owner ID/version;
- input and output contract references;
- context and applicability constraints;
- required preflight checks;
- required parallel reviews, clearly marked as review-only;
- failure, abstention and escalation behavior;
- provenance references for the route declaration;
- compatibility decision and audit snapshot;
- human approval reference if the route changes governance, permissions or runtime activation.

A route must never conflate:
- candidate generation with state estimation;
- diagnosis with authorization;
- review with execution;
- execution completion with independent verification;
- a documented capability with an implemented capability;
- a historical route with a currently active route.

## 8. Deterministic audit pipeline

### AL272-01 — Snapshot acquisition
Acquire an immutable repository snapshot: commit/ref, branch, relevant file manifest, file hashes, registry versions and retrieval completeness. If the snapshot is incomplete or files cannot be resolved, mark the audit INCOMPLETE; do not infer missing content.

### AL272-02 — Source classification
Classify every source as normative, implementation, test, experiment, index, explanatory, historical or unknown. Preserve the evidence for classification. Ambiguous sources remain UNKNOWN.

### AL272-03 — Identity extraction
Extract algorithm, competence, skill, operation, contract, version and route identifiers. Preserve literal identifiers and aliases. Do not normalize distinct IDs into one identity without an explicit alias declaration.

### AL272-04 — Lifecycle extraction
Extract ACTIVE, PROPOSED, DEPRECATED, SUPERSEDED, ARCHIVED and UNKNOWN states, including effective dates and supersession links. Missing status is UNKNOWN, not ACTIVE.

### AL272-05 — Ownership contract construction
Build an ownership record from the canonical source and its amendments. Require explicit positive and negative scope. A route cannot be certified from title similarity alone.

### AL272-06 — Operation-to-owner matching
Match the requested operation to declared operation IDs and scope clauses. Return EXACT_MATCH, BOUNDED_MATCH, NO_MATCH, AMBIGUOUS or UNKNOWN. Fuzzy semantic similarity may create a review candidate only; it cannot authorize dispatch.

### AL272-07 — Duplicate-owner detection
Find multiple primary owners for the same operation and overlapping scope. Permit multiple participants only when a canonical contract explicitly defines primary/supporting/review roles and their boundaries.

### AL272-08 — Missing-owner detection
Find routable operations without an active canonical owner. Return OWNER_NOT_FOUND and block dispatch.

### AL272-09 — Target lifecycle validation
Reject targets that are deprecated, superseded, archived, proposed or unknown for runtime dispatch. Historical documents may remain readable for audit but cannot be dispatch targets.

### AL272-10 — Version compatibility
Check caller, target and contract versions using explicit compatibility declarations. Do not assume semantic compatibility from matching major IDs or filenames.

### AL272-11 — Input contract validation
Verify required fields, types, units, provenance, source status, allowed omissions and preconditions. Missing or unknown required values block the route.

### AL272-12 — Output contract validation
Verify output schema, epistemic status, uncertainty, evidence references, limitations and postconditions. A result cannot claim stronger status than the target contract permits.

### AL272-13 — Lifecycle reference validation
Check every supersedes/superseded_by edge for reciprocal consistency, valid target identity, no self-reference and no supersession cycle. Preserve historical content while preventing its use as current authority.

### AL272-14 — Stale-reference scan
Search architecture documents, README indexes, code, tests, fixtures and experiment plans for references to changed or superseded owners. Every match is classified as active, historical-with-warning, migration-required, false-positive or unresolved.

### AL272-15 — Cross-layer consistency
Compare canonical spec, runtime registry, implementation, tests, experiment plan and index. Report missing layers separately; do not treat documentation presence as implementation evidence or test source as execution evidence.

### AL272-16 — Route graph analysis
Construct a directed graph of typed routes. Detect cycles, unreachable active owners, dangling targets, forbidden transitions and edges that bypass required review or authorization. Cycles are not automatically invalid if explicitly bounded and terminating; require a declared loop invariant and termination condition.

### AL272-17 — Review-role validation
Ensure supporting reviewers are not silently promoted to owners and that review-only outputs cannot be dispatched as execution commands. Check independence claims against shared source and evidence provenance.

### AL272-18 — Safety and authority boundary
Confirm that route integrity cannot grant permissions. Operations requiring human approval, safety interlocks or external authorization must preserve the existing owner and approval record. AL-272 can only report a missing/invalid prerequisite and block the route.

### AL272-19 — Evidence and provenance binding
Bind each finding to exact source hashes, line/section references, commit and audit ruleset version. If a source changes, the old route certificate becomes stale and must be recomputed.

### AL272-20 — Finding classification
Emit typed findings: OWNER_NOT_FOUND, OWNER_AMBIGUOUS, OWNERSHIP_CONFLICT, SCOPE_MISMATCH, TARGET_NOT_ACTIVE, SUPERSEDED_REFERENCE, UNMARKED_HISTORICAL_REFERENCE, VERSION_INCOMPATIBLE, INPUT_CONTRACT_INVALID, OUTPUT_CONTRACT_INVALID, DANGLING_ROUTE, ROUTE_CYCLE, REQUIRED_REVIEW_MISSING, AUTHORITY_BYPASS, SOURCE_SNAPSHOT_INCOMPLETE and CROSS_LAYER_DRIFT.

### AL272-21 — Fail-closed decision
Return ROUTE_CERTIFIED only if all mandatory checks pass and no blocking finding exists. Otherwise return BLOCKED, REVIEW_REQUIRED or INCOMPLETE. Never silently downgrade a blocker.

### AL272-22 — Correction proposal
Generate a non-mutating proposal with exact source location, current statement, proposed replacement, rationale, affected dependants, migration order and tests. Preserve the original wording in the audit history. Do not apply edits.

### AL272-23 — Revalidation and invalidation
Recompute certificates when any bound source, registry, route, target contract, version or relevant policy changes. A certificate is snapshot-specific and cannot be carried forward to a different commit without revalidation.

### AL272-24 — Audit explanation
Produce a human-readable report explaining why the route passed or failed, what evidence was inspected, what was not inspected, which assumptions remain unknown and what action is required. Distinguish observed facts from inferred review candidates.

## 9. Decision states

| State | Meaning | Dispatch consequence |
|---|---|---|
| ROUTE_CERTIFIED | All mandatory checks pass for exact snapshot and versions. | Eligible for the existing runtime to evaluate; not itself an execution authorization. |
| REVIEW_REQUIRED | No hard contradiction, but semantic ownership or evidence needs human review. | Block dispatch pending review. |
| BLOCKED | At least one blocking defect exists. | Do not dispatch. |
| INCOMPLETE | Snapshot or required source evidence is incomplete. | Do not dispatch; obtain missing evidence. |
| SUPERSEDED | Route certificate or route declaration refers to superseded state. | Revalidate against current contract. |
| NOT_APPLICABLE | Requested operation is outside AL-272's declared audit scope. | Return to caller; do not guess an alternative owner. |

## 10. Required invariants

1. Every dispatchable operation resolves to one active primary owner or an explicitly governed ownership set.
2. Every owner has a canonical, versioned contract.
3. Every route binds exact caller, operation, target and contract versions.
4. Unknown is never coerced to active, absent, false or safe.
5. Historical material is preserved but cannot silently become normative.
6. Superseded routes cannot be certified.
7. A route cannot be certified from an ID or title match alone.
8. Fuzzy similarity cannot authorize dispatch.
9. Duplicate ownership requires explicit role partitioning.
10. Missing ownership blocks dispatch.
11. Conflicting canonical sources block dispatch.
12. Supporting reviewers are not primary owners by implication.
13. Review-only outputs cannot be treated as execution-ready.
14. Version compatibility must be explicit.
15. Required provenance must be present and verifiable.
16. Source hashes bind the audit to an immutable snapshot.
17. Changed source hashes invalidate dependent certificates.
18. Every blocking finding has an exact evidence reference.
19. Every correction proposal is non-mutating.
20. AL-272 cannot edit its own authority contract.
21. AL-272 cannot change global goals, identity or safety policy.
22. AL-272 cannot grant permissions or human approval.
23. AL-272 cannot claim runtime activation/deactivation from documentation alone.
24. Implementation status and specification status remain separate.
25. Test authorship and test execution remain separate.
26. CI status is never inferred from local or authored tests.
27. An incomplete repository scan is explicitly reported as incomplete.
28. Generated indexes do not outrank canonical specifications.
29. A route graph cycle requires explicit bounded-loop semantics.
30. A route cannot bypass required review, verification or authorization.
31. A result cannot be routed to a target whose negative scope excludes the operation.
32. Parallel reviews must retain separate result types and provenance.
33. Independent confirmation requires independent evidence, not duplicated references.
34. Corrections preserve original IDs and history.
35. No ID is reused after deprecation, archival or removal.
36. Alias resolution requires explicit canonical mapping.
37. Every route state transition is append-only in the audit history.
38. A route certificate is valid only for its recorded snapshot and ruleset.
39. No silent fallback to a similarly named algorithm is permitted.
40. If no safe deterministic decision can be made, the system abstains and blocks dispatch.

## 11. Error handling and recovery

- Missing file, inaccessible ref or truncated source → SOURCE_SNAPSHOT_INCOMPLETE; reacquire the exact source, never reconstruct from memory.
- Hash mismatch → SOURCE_CHANGED_DURING_AUDIT; discard partial certificate and restart from a consistent snapshot.
- Conflicting canonical contracts → OWNERSHIP_CONFLICT; preserve both claims and request governance resolution.
- Unknown lifecycle → TARGET_LIFECYCLE_UNKNOWN; block dispatch.
- Missing operation scope → OWNER_SCOPE_UNDEFINED; request contract amendment.
- Ambiguous operation mapping → OWNER_AMBIGUOUS; request human adjudication.
- Stale reference → SUPERSEDED_REFERENCE; prepare migration proposal, do not rewrite automatically.
- Cycle → ROUTE_CYCLE; identify strongly connected component and require explicit termination semantics.
- Missing required review → REQUIRED_REVIEW_MISSING; block.
- Attempted permission elevation → AUTHORITY_BYPASS; reject and preserve the event for existing security governance.
- Auditor failure → AUDIT_FAILED; no certificate is emitted.
- Recovery must not convert a failure into success without rerunning the affected checks against the same immutable snapshot or a newly captured snapshot.

## 12. AL-271 / AL-241 regression case

Input:
- Historical AL-241 §16 text that incorrectly names AL-089/AL-090 as latent-factor owners.
- Corrective AL-241 §17.1–17.5.
- AL-089 canonical scope: emergency authority, human intervention and safe-stop.
- AL-090 canonical scope: decommissioning, sunset and legacy management.
- AL-122-07/08 ownership of latent common-cause candidate generation and model comparison.
- AL-164 ownership of dynamic hidden-state reconstruction and identifiability.
- AL-210 ownership of multi-method construct validity.
- AL-271 route declaration.

Expected result:
1. If §16 is unmarked and treated as active, emit UNMARKED_HISTORICAL_REFERENCE and OWNERSHIP_CONFLICT / SCOPE_MISMATCH; block.
2. If §16 is clearly marked historical/superseded and §17 is authoritative, preserve §16 as history and validate AL-271 against AL-122-07/08.
3. AL-089 and AL-090 must not be selected as latent-factor owners.
4. AL-164 must not be invoked for candidate generation before a model contract exists.
5. AL-210 is a supporting owner only for multi-method construct validity claims.
6. AL-271 may emit intake readiness only; it cannot establish a latent factor or causal mechanism.
7. The test must distinguish specification correction from runtime activation and from actual experiment execution.

## 13. Traceability and integration

| AL-272 | Existing architecture | Boundary |
|---|---|---|
| Source precedence and lifecycle | root governance, AL-073, canonical specs | AL-272 verifies; it does not redefine authority |
| Contract/version checks | AL-073, AL-121 | AL-272 audits route references; runtime validates invocation |
| Ownership and route selection | existing router/skill registry | AL-272 certifies integrity; it does not replace dispatch |
| Safety and authorization | AL-071 and established safety owners | AL-272 blocks missing prerequisites; never grants permission |
| Knowledge provenance | AL-111 and provenance infrastructure | AL-272 binds evidence references; does not duplicate the ledger |
| Experiment verification | AL-181/182/183/184/185/186/257 family | AL-272 records authored/executed state accurately |

## 14. Maturity and acceptance

- S1 — ownership, source precedence, lifecycle and route semantics documented.
- S2 — 24 procedures, 40 invariants and test scenarios specified.
- S3 — deterministic PHP implementation and focused harness exist.
- S4 — local lint, focused tests and regression fixtures executed with recorded outputs.
- S5 — integration against actual registries and representative repository snapshots independently verified.
- S6 — runtime enforcement enabled only after explicit governance approval and human review.

Current status: S2 / L1 documentation only. No PHP implementation, test execution, runtime enforcement or CI run is claimed.

## 15. Open questions

1. Which existing registry is the authoritative runtime source for all AL-AR04 algorithms, beyond the skill registry described in AL-073?
2. Which canonical machine-readable schema should represent operation scope and negative scope?
3. How are canonical owner contracts versioned and migrated without duplicating AL-073 registry authority?
4. Which existing governance process approves ownership changes?
5. How should the auditor represent legitimate many-to-many operations while retaining one accountable primary owner?
6. Which repository scanner and parser are admissible for PHP, Markdown, JSON and SQL, and how is scan completeness measured?
7. How are runtime-observed routes reconciled with documentation routes without treating either incomplete view as full truth?

These questions must remain open until resolved by source inspection and governance decisions. No schema or runtime API is invented by this specification.

## 16. Research and design foundations

The following sources support general software assurance concepts, not the correctness of this specific IThink architecture:
- NIST SP 800-53 Rev. 5, configuration management, access control, audit and accountability controls: https://csrc.nist.gov/pubs/sp/800/53/r5/upd1/final
- NIST SP 800-128, Guide for Security-Focused Configuration Management: https://csrc.nist.gov/pubs/sp/800/128/final
- ISO/IEC/IEEE 15288:2023, systems life-cycle processes (standard access may be restricted): https://www.iso.org/standard/81702.html
- RFC 9110, HTTP Semantics, including explicit status and representation semantics: https://www.rfc-editor.org/rfc/rfc9110
- W3C PROV-O, provenance ontology: https://www.w3.org/TR/prov-o/
- Git documentation on object identity and immutable content-addressed objects: https://git-scm.com/book/en/v2/Git-Internals-Git-Objects

No claim is made that these sources prescribe AL-272's exact design. They provide concepts for configuration control, auditability, lifecycle traceability and provenance.

## 17. Change control

Changes to owner IDs, authority precedence, runtime enforcement, safety boundaries or lifecycle state require the existing human governance process. A change proposal must include exact affected operations, old/new contracts, dependency impact, migration plan, regression tests, rollback plan and evidence. AL-272 may prepare the impact report but cannot approve or apply the change.

