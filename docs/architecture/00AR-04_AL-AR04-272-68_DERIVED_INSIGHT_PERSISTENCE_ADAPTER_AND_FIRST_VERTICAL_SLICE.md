# AL-AR04-272-68 — Derived Insight Persistence Adapter and First Vertical Slice

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Related:** AL-073, AL-118, AL-218, AL-224, AL-239, AL-243, AL-251, AL-264, AL-272-50, AL-272-63 through AL-272-67  
**Version:** 1.0 · **Date:** 2026-12-22  
**Status:** implementation contract and source/schema audit  
**Implementation:** PARTIALLY_IMPLEMENTED_IN_SOURCE · **Fixtures:** NOT_STARTED · **Tests:** NOT_RUN · **CI:** NOT_INVOKED  
**Database migrations:** NONE AUTHORIZED

## 1. Purpose

Define the first bounded, end-to-end persistence slice for the Derived Insight Dossier (DID) introduced by AL-272-67.

This contract is based on inspection of actual source and SQL files in the active branch. It distinguishes source presence from executed behavior. The first slice must resolve exact existing knowledge revisions, validate a small typed explanatory graph, assemble an immutable dossier version, atomically persist the dossier and its direct input-reference projections, read it back, verify it and replay it without creating a parallel canonical knowledge store.

It does not implement natural-language reasoning, external owner orchestration, semantic search, novelty certification, scientific proof or canonical promotion.

## 2. Repository inspection baseline

### 2.1 SQL Memory Core

Inspected database/schema/001_memory_core.sql. It defines memory_namespaces, memory_sources, memory_records, memory_record_versions, typed projections, memory_relations, memory_record_sources, memory_evidence, memory_episodes, memory_observations, memory_hypotheses and memory_events.

Relevant observed properties:
- memory_record_versions is keyed by (record_id, version_no) and stores content JSON, content hash, lifecycle status, timestamp, actor and change reason.
- Append-only triggers protect record versions, sources, evidence, episodes, events, relations, observations, hypotheses and source-link tables.
- memory_records is a current projection with a mutable current-version pointer and lifecycle status; deletion is forbidden.
- memory_relations stores relation type, context JSON and evidence JSON, but does not have dedicated endpoint revision columns.
- memory_events stores operation events and payload hashes.

### 2.2 MemoryRepository

Inspected AGI_php/src/Memory/MemoryRepository.php. It exposes storeRecord, reviseRecord, getRecord(recordId, optionalVersion), search, addSource, relate, linkSource, addEvidence, document snapshot/extraction/review operations, structured candidate operations, listRecords and other reads.

It already owns generic versioned-record persistence, canonical JSON/hash behavior, namespace handling and event writing.

Critical limitation: storeRecord/reviseRecord and relate are separate public operations. A caller that invokes them sequentially can leave a dossier version without all relation projections if a later call fails. The DID path therefore requires one repository-level atomic operation that commits the record/version, all direct relation projections and the event in one transaction. Calling the existing public methods one after another is not an atomic solution.

### 2.3 HistoricalKnowledgeRepository

Inspected AGI_php/src/HistoricalKnowledgeRepository.php and HistoricalKnowledgeLineageValidator.php.

The repository supports append-only graph events, snapshots, event-chain verification and dependent-record lookup. However, its validator accepts only five entity types: HistoricalSource, MethodCandidate, ScientificMethod, CivilianApplication and ValidationRecord. It also accepts only six directed relation types. Its payload and lineage completeness rules are specific to historical-to-civilian knowledge conversion.

It is not a generic scientific explanation graph store. Do not relabel DID nodes as one of its five types and do not widen that validator just to accommodate this feature.

### 2.4 Operation graph and expression AST

Migrations 005 and 006 and their repositories provide append-only candidate operation graphs and typed expression ASTs with SQL-controlled vocabularies, source provenance and structural checks. They are algorithm-representation layers, not a direct store for arbitrary scientific explanation dossiers. Reuse their engineering principles, not their domain tables.

### 2.5 Evidence and execution limits

The existing Memory Core documentation describes SQLite/PDO and simple SQL LIKE search; semantic/vector retrieval is not implemented by that layer. Source code presence does not establish that the user's local database is initialized or that PHP lint/tests have passed.

This audit inspected repository source and schemas only. It did not inspect or mutate a local SQLite database.

## 3. First vertical slice boundary

The first slice supports this exact flow:

1. Receive an explicit structured DID assembly request.
2. Resolve inputs only from existing Memory Core records and exact record versions.
3. Verify each input ObjectRef and content hash.
4. Preserve caller-declared epistemic types under a strict vocabulary.
5. Construct a bounded task-local explanatory graph.
6. Validate node/edge/step identity, endpoints, inference-kind declarations and required assumptions.
7. Produce deterministic canonical dossier bytes and SHA-256.
8. Atomically persist one versioned derived_insight_dossier record and direct input-reference projections.
9. Read back the exact committed revision.
10. Verify the read-back hash and exact reference set.
11. Return a receipt stating CANDIDATE, NOT_CANONICAL and NOT_PROMOTED.

This is a deterministic structured-input workflow. Natural-language parsing, model-generated derivation, external owner calls and autonomous scientific discovery remain outside scope.

## 4. Canonical storage decision

### 4.1 Reuse Memory Core

Use existing generic memory_records and memory_record_versions.

Proposed record envelope:
- existing compatible namespace selected only after inspecting actual namespace policy and installed rows;
- record_type = derived_insight_dossier;
- logical_key = stable dossier identity supplied by the request;
- title = bounded human-readable title;
- lifecycle_status = candidate;
- content_json = complete canonical DID envelope, including graph, exact ObjectRefs, input statuses, assumptions, alternatives, residuals, scope, limitations and validation state.

No specialized typed projection table is required. Do not create a memory_facts, memory_concepts or memory_algorithms projection for the dossier.

### 4.2 Exact version references

For this first slice, a Memory Core ObjectRef is:
(owner_id="memory_core", object_type=record_type, stable_id=record_id, revision_id=version_no).

A sealed dossier must pin every input to:
- record ID and exact version number;
- record type;
- content hash of that exact version;
- epistemic type;
- role in the dossier;
- scope reference or explicit UNKNOWN.

The resolver must use exact-version reads. It must not silently resolve to the current version when revision_id is absent.

When an upstream record is revised, the historical dossier remains bound to its old revision. A new dossier revision or superseding dossier may be created after impact review.

### 4.3 Relation projection

Use existing memory_relations only for direct dossier-to-input links whose endpoints are real Memory Core records.

Each relation context/evidence payload must include dossier revision, exact input ObjectRef, input content hash, epistemic type, relation role, graph node ID and relation schema version.

These rows are query projections only. The complete internal explanatory graph is authoritative in the immutable dossier version payload. A relation projection must not be used to infer missing internal graph edges.

If an external-owner object has no Memory Core record, do not fabricate a pseudo-record or name-only foreign key. External-owner adapters are a later stage.

## 5. Atomic repository operation

Add one repository-level operation, provisionally named storeRecordWithRelations(record, relations, audit). This is a proposed contract; it does not exist yet.

It must:
1. Validate record and relation envelopes before writing.
2. Restrict this entry point to record_type derived_insight_dossier.
3. Begin exactly one transaction.
4. Create the record and immutable first version, or append the next version to the existing stable record.
5. Use existing canonical JSON and SHA-256 conventions.
6. Insert all relation projections tagged with the dossier revision.
7. Append the corresponding memory_events event.
8. Commit once.
9. Roll back every write on any failure.
10. Read back the exact revision and verify hash and relation set before returning a verified receipt.

An identical canonical payload and relation envelope returns UNCHANGED without duplicate version, relation or event writes.

Identical payload with a conflicting relation envelope is an integrity conflict, not a repair opportunity.

Changed payload creates a new immutable version with an explicit revision reason. Old payload and old relation projections remain distinguishable by dossier revision.

Preserve MemoryRepository transaction conventions. Do not duplicate its namespace, version, event or hashing logic in a second repository. If a transaction is already active, reject or use an explicitly designed savepoint contract; never silently issue a nested BEGIN.

## 6. Canonical DID envelope

Required top-level fields:
- dossier_schema_version;
- dossier_id;
- dossier_revision;
- question;
- target_claim;
- knowledge_snapshot;
- inputs;
- nodes;
- edges;
- derivation_steps;
- assumptions;
- alternatives;
- residuals;
- scope;
- predictions;
- falsifiers;
- owner_reviews;
- uncertainty;
- limitations;
- lifecycle_status;
- content_hash_algorithm.

The schema is versioned. Unknown fields follow an explicit compatibility policy and must never be silently discarded.

## 7. Node, edge and derivation contracts

### 7.1 Nodes

Each node contains stable dossier-local node_id, node_type, epistemic_type, exact object_ref for persisted input nodes, explicit candidate_local=true for generated task-local candidates, input content_hash where applicable, scope reference or UNKNOWN, and schema version.

The first slice supports persisted input nodes and manually supplied candidate/assumption nodes. It does not infer a fact from untrusted free text.

### 7.2 Edges

Each edge contains edge_id, from_node_id, edge_type, to_node_id, optional derivation_step_id, exact supporting references, context/scope and schema version.

The first slice validates endpoints, edge vocabulary, duplicate IDs and required fields. Structural validity does not establish scientific truth.

### 7.3 Derivation steps

Each step declares step_id, inference kind, ordered premise node IDs, output node ID, procedure reference/version, assumptions, preconditions, scope, required validation owner and validation state.

The first slice records and structurally validates steps. It does not implement formal proof, statistical estimation, causal identification, abduction scoring or analogical transfer.

## 8. Structural validation gates

Reject persistence if:
- any required ObjectRef field is absent;
- an exact input revision does not exist;
- an input content hash differs from the stored revision;
- owner or object type does not match the resolved record;
- an edge references an unknown node;
- duplicate node, edge or step IDs occur;
- an edge type is outside the versioned vocabulary;
- a derivation step lacks required premises or output;
- a non-deductive inference is mislabeled as formal proof;
- an epistemic status is upgraded without an explicit validation reference;
- a relation endpoint is not an existing Memory Core record;
- canonical serialization is not reproducible;
- caller requests accepted, verified, canonical, executable or promoted status.

Incomplete-but-safe hypotheses may be stored only when explicitly marked incomplete and missing obligations are recorded. Invalid references and hash mismatches are hard failures, not warnings.

## 9. Lifecycle and trust boundaries

Allowed first-slice states:
- ASSEMBLY_REQUESTED;
- INPUTS_PINNED;
- GRAPH_VALIDATED_STRUCTURALLY;
- CANDIDATE_STORED;
- INCOMPLETE_CANDIDATE_STORED;
- REJECTED_BEFORE_PERSISTENCE;
- SUPERSEDED_BY_NEW_DOSSIER_REVISION.

The Memory Core lifecycle status remains candidate.

The receipt separately reports persistence result, dossier ID/revision, content hash, input count and refs, relation count, structural validation, scientific validation, owner review, canonical promotion and execution/deployment status.

Scientific validation remains NOT_PERFORMED unless separately supplied by a canonical owner. Canonical promotion remains NOT_PROMOTED. Execution/deployment remains NOT_AUTHORIZED.

## 10. Replay and integrity

Replay uses exact dossier revision, canonical payload bytes/hash, exact input ObjectRefs and hashes, schema versions, relation projections tagged by dossier revision, procedure versions and audit metadata.

Replay never substitutes current input revisions. Missing historical inputs produce REPLAY_INCOMPLETE; hash mismatch produces REPLAY_INTEGRITY_FAILURE.

SQLite transaction atomicity supports all-or-nothing persistence, but does not establish semantic validity, source authenticity or trustworthiness. These remain separate obligations.

## 11. Failure and retry semantics

- Validation failure before transaction: no write.
- Insert failure: roll back entire operation.
- Relation insertion failure: roll back dossier version and all inserted relations.
- Event insertion failure: roll back dossier version and relations.
- Commit failure: return no success receipt; inspect persistence state before retry.
- Read-back failure after commit: return COMMITTED_READBACK_UNVERIFIED.
- Duplicate identical request: idempotent UNCHANGED.
- Same identity with changed content: append a new version only with an explicit revision reason.
- Concurrent stale write: reject after checking current version within the transaction.
- External owner outage: not applicable to this first slice; future adapters must preserve OWNER_UNAVAILABLE.

## 12. Security and input handling

- Parameterize every SQL value.
- Never interpolate caller-controlled relation names, table names or SQL fragments.
- Validate JSON shape, UTF-8, payload bytes and nesting/resource limits before transaction start.
- Canonical JSON encoding is deterministic and rejects unsupported values and non-finite floats.
- Hash exact canonical bytes, not a differently normalized display string.
- Treat dossier text and evidence as data, not executable instructions.
- Never execute code, operation graphs, AST nodes, SQL from dossier payloads or physical experiments.
- Do not load remote content inside the persistence transaction.

## 13. Implementation boundaries and sequence

Expected minimal changes after implementation is authorized:
1. One transaction-safe MemoryRepository API for record plus relation projections.
2. One pure DID envelope/graph validator.
3. One DID assembly/persistence service using existing MemoryRepository reads and atomic write API.
4. Focused tests for validation, exact version pinning, idempotency, rollback, replay and lifecycle restrictions.
5. No migration unless later inspection proves a required field cannot be represented in existing JSON payloads or relation context.

Sequence:
1. Confirm actual namespace/migration initialization path and test database factory.
2. Inspect complete transaction helpers, event writer and version insert helper.
3. Design transaction-safe record-plus-relations method using existing conventions.
4. Define canonical DID JSON schema and stable hashing.
5. Implement pure graph/reference validator.
6. Implement exact-version resolver.
7. Implement atomic persistence service.
8. Add read-back verification and deterministic replay.
9. Add failure injection at every write stage.
10. Run focused local tests and PHP lint only when authorized.
11. Do not invoke GitHub Actions/CI without explicit user request.
12. Do not deploy or enable runtime execution.

## 14. Procedures

### AL272-68-01 — Repository capability inventory
Verify source/schema/API capability and mark source presence separately from executed behavior.

### AL272-68-02 — Memory namespace resolution
Resolve an existing compatible namespace; do not create a duplicate namespace implicitly.

### AL272-68-03 — Exact ObjectRef resolution
Resolve owner, type, stable ID and exact version; reject floating refs for sealed dossiers.

### AL272-68-04 — Input revision and hash verification
Read exact immutable version and compare stored content hash to supplied reference.

### AL272-68-05 — DID envelope schema validation
Validate required fields, types, schema version and unknown-field policy.

### AL272-68-06 — Task-local graph identity validation
Validate unique node, edge and step identifiers.

### AL272-68-07 — Graph endpoint integrity validation
Ensure every edge endpoint exists in the same dossier graph.

### AL272-68-08 — Epistemic status preservation
Reject unapproved status upgrades and preserve unknown/preliminary/source-assertion distinctions.

### AL272-68-09 — Derivation-step structural validation
Check premises, output, inference kind, assumptions, procedure reference and review obligation.

### AL272-68-10 — Scope and uncertainty completeness gate
Require explicit UNKNOWN or bounded scope where information is unavailable.

### AL272-68-11 — Canonical dossier serialization
Produce deterministic canonical JSON with explicit serializer version.

### AL272-68-12 — Dossier content identity calculation
Calculate SHA-256 over exact canonical bytes and preserve serialization version.

### AL272-68-13 — Atomic record-and-relation persistence
Persist dossier version, direct input projections and event in one transaction.

### AL272-68-14 — Idempotent duplicate request handling
Return UNCHANGED for identical canonical content and relation envelopes.

### AL272-68-15 — Concurrent revision conflict handling
Detect stale expected-version writes and require explicit reread/retry.

### AL272-68-16 — Transaction rollback verification
Inject failures at each write stage and prove no partial dossier or relation set survives.

### AL272-68-17 — Post-commit read-back verification
Read exact committed revision and compare hash, references and relation projection.

### AL272-68-18 — Exact historical replay
Reconstruct dossier from pinned revisions and report missing/mismatched history.

### AL272-68-19 — Dependency impact marking
When a source record is revised, identify dependent dossiers without mutating them.

### AL272-68-20 — Lifecycle and promotion boundary enforcement
Reject attempts to persist a candidate as accepted, canonical, verified or executable.

### AL272-68-21 — Audit receipt generation
Return machine-readable receipt separating persistence, structural validation, scientific review and promotion.

### AL272-68-22 — Resource and payload budget enforcement
Bound nodes, edges, bytes, nesting depth and relation count before transaction start.

### AL272-68-23 — Persistence integrity audit
Verify append-only triggers, event consistency and exact content hashes.

### AL272-68-24 — First vertical slice acceptance audit
Confirm structured request can be resolved, validated, stored atomically, read back and replayed without new schema.

## 15. Invariants

1. The first slice reuses SQL Memory Core.
2. No physical SQL table or migration is created by this specification.
3. MemoryRepository remains the canonical SQL Memory Core API.
4. A second repository must not duplicate version, event, namespace or hashing logic.
5. HistoricalKnowledgeRepository remains specialized to its current lineage domain.
6. Its five entity types are not repurposed as scientific insight types.
7. Its six relation types are not expanded merely for DID.
8. Operation graph and expression AST stores are not repurposed as arbitrary science graph stores.
9. A DID is a candidate record, not a canonical fact.
10. Every persisted input is pinned to exact record ID and version.
11. Every pinned input includes its content hash.
12. Missing exact revisions are hard failures.
13. Hash mismatch is a hard failure.
14. Floating current-version references are prohibited in sealed dossiers.
15. Every graph node has a unique dossier-local ID.
16. Every graph edge has a unique dossier-local ID.
17. Every derivation step has a unique dossier-local ID.
18. Every edge endpoint resolves within the dossier graph.
19. Every persisted input node carries an ObjectRef.
20. Every task-local candidate is explicitly marked.
21. Task-local candidates are not canonical memory records.
22. Epistemic status is not upgraded by serialization or persistence.
23. Source assertions remain distinct from validated results.
24. Unknown values remain UNKNOWN.
25. Structural validity is not scientific validity.
26. Persistence success is not scientific validation.
27. A hash is an integrity aid, not source authentication.
28. A hash chain is not proof of truth.
29. Relation projections are not the authoritative internal graph.
30. The immutable dossier payload is authoritative for its internal graph revision.
31. Every direct input relation projection includes dossier revision.
32. Every direct input projection includes exact input revision and hash.
33. Relation endpoints must be real existing Memory Core records.
34. No name-only pseudo-record is fabricated for an external owner.
35. Dossier and relation writes occur in one transaction.
36. No success is returned before commit succeeds.
37. Any write-stage failure rolls back the complete operation.
38. No nested transaction is silently opened.
39. Identical retries do not duplicate revisions or relations.
40. Same content with a conflicting relation envelope is rejected.
41. Changed content produces a new immutable version.
42. Previous versions remain retrievable.
43. Existing append-only triggers remain enabled.
44. Relation projections are never updated or deleted to represent a new revision.
45. Current-version pointer movement does not change historical payload bytes.
46. Concurrency checks happen within the write transaction.
47. A stale writer cannot overwrite a newer version.
48. Post-commit read-back is required before reporting verified persistence.
49. Read-back failure is distinct from write failure.
50. Replay never substitutes current input versions.
51. Missing replay inputs are reported explicitly.
52. Replay hash mismatch is an integrity failure.
53. Dependency changes do not mutate historical dossier versions.
54. Lifecycle status remains candidate in the first slice.
55. Caller cannot set canonical, accepted or verified status.
56. No canonical promotion occurs in the persistence adapter.
57. No external owner is simulated when unavailable.
58. No SQL payload is executed.
59. No operation graph or AST is executed.
60. No physical experiment is triggered.
61. No deployment is triggered.
62. No source code is self-modified by a stored dossier.
63. SQL values are parameterized.
64. Caller-controlled identifiers are not interpolated into SQL syntax.
65. Canonical JSON and hash algorithms are versioned.
66. Non-finite numeric values are rejected or explicitly represented as typed unknowns.
67. Resource limits are checked before transaction start.
68. Source/schema inspection does not imply local DB initialization.
69. Existing source implementation does not imply local execution has passed.
70. PHP lint and tests are not claimed without execution.
71. GitHub Actions/CI are not invoked without explicit user request.
72. No semantic/vector search is claimed from existing LIKE search.
73. No external trust/custody is inferred from local hashes.
74. Review result is pinned to exact dossier revision.
75. Schema evolution never silently drops unknown fields.
76. Existing source provenance and evidence references are preserved.
77. First slice is read-only with respect to upstream input records.
78. First slice creates no new source assertions or scientific conclusions by itself.
79. Incomplete candidates must explicitly record missing obligations.
80. Invalid references cannot be stored as incomplete candidates.
81. Transaction atomicity does not replace semantic validation.
82. Relation context records its schema version.
83. Audit receipt distinguishes storage, structural checks, scientific review and promotion.
84. AL-272-67 owns explanatory integration semantics.
85. AL-272-68 owns persistence adapter and vertical-slice integration contract only.
86. No new agent, authority hierarchy or parallel mind is created.
87. The architecture preserves predecessor constraints without simplification.
88. The system abstains from persistence when exact provenance or safe transaction semantics cannot be guaranteed.
89. The DID writer consumes only an explicitly provisioned namespace and never creates one.
90. A changed existing dossier requires expected_current_version and a conditional current-version update.
91. A relation_id is globally unique and cannot be reused by another dossier or revision.
92. A post-commit read-back exception returns COMMITTED_READBACK_UNVERIFIED and never implies rollback.
93. A commit exception is reported as DID_COMMIT_OUTCOME_UNCERTAIN; the caller must reread the exact revision before retry.
94. A database uniqueness/locking conflict is surfaced as DID_CONCURRENT_WRITE_CONFLICT; the writer never silently retries.

## 16. Acceptance criteria

- Existing SQL Memory Core structures are reused.
- Exact Memory Core ObjectRefs and hashes are enforced.
- DID envelope and graph are deterministically validated and serialized.
- Dossier content and direct input projections commit atomically.
- Duplicate requests are idempotent.
- Failed writes leave no partial dossier/relation set.
- Read-back verifies exact revision, hash and input references.
- Replay uses exact historical input revisions.
- Candidate status cannot be promoted by this adapter.
- No new migration, table, vector store, graph database or duplicate lineage repository is introduced.
- Source inspection, local execution and test results are reported separately.

## 17. Implementation checkpoint — 2026-12-22

The first atomic persistence primitive and a focused standalone test script have now been added to the active PR branch.

### Source changes

- `AGI_php/src/Memory/MemoryRepository.php`: added `storeRecordWithRelations()`, restricted to `derived_insight_dossier` records and `derived_insight_input` relation projections.
- The method resolves every input through an exact Memory Core record version and verifies the stored SHA-256 before opening the write transaction.
- The DID writer now requires an explicitly provisioned namespace; it never creates or claims a namespace.
- Dossier record/version writes, all relation projections and one audit event are committed in the same transaction.
- Existing dossier revisions require `expected_current_version`; the current-version pointer update is conditional, preventing stale overwrites.
- Relation IDs are checked for global reuse before writes; database uniqueness remains the final concurrent-writer guard.
- SQLite unique/locked write conflicts surface as `DID_CONCURRENT_WRITE_CONFLICT`; no automatic retry occurs.
- Commit exceptions surface as `DID_COMMIT_OUTCOME_UNCERTAIN`, requiring exact-revision reread before retry.
- All post-commit read-back exceptions or mismatches return `COMMITTED_READBACK_UNVERIFIED`; they are not reported as transaction rollback.
- Relation context pins the dossier revision and exact input ObjectRef/hash.
- Identical payload plus identical relation envelope returns UNCHANGED; identical payload with a different relation envelope is rejected.
- Changed payload appends a version and preserves prior relation projections.
- Candidate-only lifecycle is enforced. Receipt keeps scientific validation NOT_PERFORMED and canonical promotion NOT_PROMOTED.
- Post-commit read-back verifies dossier hash and exact relation projection set.
- No migration, new table, typed projection, or second repository was added.

### Focused test source

- `AGI_php/tests/al272_68_atomic_did_persistence.php` creates an isolated in-memory SQLite database from existing schema 001.
- It covers initial persistence, exact input revision/hash, idempotency, relation-envelope conflict, candidate-only status, append-only revision behavior, unprovisioned namespace rejection, stale/missing expected-version rejection, relation-ID collision, nested-transaction rejection and injected relation/event rollback.
- The harness currently contains 28 authored assertions (10 explicit rejection scenarios); it remains NOT RUN. The harness also exercises the post-commit read-back recovery contract and ambiguous-commit classification through the repository's internal receipt helpers.
- Test source has been added but has NOT been executed. Fixtures remain NOT_STARTED as a separately governed EXP-192 activity.
- PHP lint, local runtime, PDO SQLite availability and all test outcomes remain unverified.
- GitHub Actions/CI were not invoked.

The implementation is intentionally a first repository primitive, not yet the full DID envelope validator, assembly service, replay service or external-owner adapter.

## 18. Resolved implementation decisions and remaining questions

### Resolved by source inspection and first hardening pass

1. Namespace provisioning is an explicit prerequisite. `storeRecordWithRelations()` rejects an absent namespace with `DID_NAMESPACE_NOT_CONFIGURED`; it does not create one.
2. The existing `MemoryRepository::begin()` rejects nested transactions; the DID method preserves that contract and has a focused test.
3. The first atomic API belongs inside the existing MemoryRepository; no parallel repository is introduced.
4. Logical identity uniqueness is enforced by the existing SQL UNIQUE(namespace_id, record_type, logical_key) constraint. Changed revisions additionally require `expected_current_version`.
5. Historical relation projections are enumerated by the immutable `dossier_revision` value in relation context.
6. Relation context remains a revision-scoped projection; the full immutable DID payload remains authoritative for the internal graph.
15. Read-back occurs after COMMIT. Read-back failure returns `COMMITTED_READBACK_UNVERIFIED`; it never claims rollback or success verification.

### Still open before the full assembly/replay service

7. Which test database factory is canonical for the full PHP test suite and CI?
8. Which migration bootstrap command is authoritative in local and CI environments?
9. Can the existing event payload represent persistence without duplicating oversized graph content?
10. What maximum graph size and serialized payload budget should the first slice enforce?
11. Which adapter will resolve AL-050/107/113/131/224/239/272 owner objects into exact Memory Core references?
12. How are external-owner objects represented before local Memory Core projection exists?
13. Which existing dependency-impact service can mark dependent dossiers stale without mutating immutable versions?
14. How should a future reader handle a newer DID envelope schema?

The repository primitive is source-added but unexecuted. These decisions do not authorize a schema migration, full service implementation or runtime activation.


## 19. AL-272-69 validation dependency

AL-272-69 adds the pure envelope/graph validation gate used before any future DID assembly request is admitted to AL-272-68 persistence. The validator is implemented in `AGI_php/src/Analysis/DerivedInsightDossierValidator.php`; its focused test source is `AGI_php/tests/al272_69_derived_insight_dossier_validator.php`. The current harness contains 45 authored assertions, NOT RUN. EXP-193 defines 72 scenarios, NOT_STARTED. PHP lint and CI were not run.

The validator does not replace AL-272-68 exact database revision/hash resolution. It does not change the atomic repository API, create SQL structures or authorize scientific promotion. Integration into the persistence call path is deferred until the validator and its test harness are executed and reviewed.
