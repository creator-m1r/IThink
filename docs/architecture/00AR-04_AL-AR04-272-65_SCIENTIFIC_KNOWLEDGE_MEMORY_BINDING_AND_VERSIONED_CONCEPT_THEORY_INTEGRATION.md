# AL-AR04-272-65 — Scientific Knowledge Memory Binding and Versioned Concept/Theory Integration

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Related architecture:** AL-272-40–50, AL-272-63, AL-272-64  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Execution:** NOT_RUN

## 1. Purpose

Define the integration contract that connects scientific concepts, definitions, laws, models, hypotheses and theories produced under AL-272-64 to the existing IThink memory architecture AL-272-50 and canonical knowledge owners.

This document closes a specific architectural gap: AL-272-50 defines memory classes, lifecycle and consolidation governance; AL-272-64 defines scientific concept and theory objects. Neither should be reimplemented as a second memory database or a second canonical ontology. AL-272-65 specifies how their identities, revisions, evidence, derivations, temporal scope, review decisions and reproducibility snapshots are bound together.

The central requirement is:

**Every scientific knowledge object must be addressable by stable identity and exact revision, and every derived or recalled representation must preserve its owner, source lineage, context, temporal semantics and authority state.**

The integration must answer, for any concept, definition, law or theory:
1. Which canonical owner controls its identity and current approved revision?
2. Which exact evidence and source revisions support or challenge it?
3. Which transformation, inference, model or review generated this revision?
4. Which assumptions, context, units, population, domain and validity interval apply?
5. Which dependent objects and conclusions must be revalidated after a change?
6. Can the historical state be reconstructed without silently substituting current versions?
7. Is the object a source record, candidate, accepted claim, projection, reconstruction or summary?

AL-272-65 is an integration and binding layer. It does not create a new canonical knowledge base, memory store, provenance ledger, entity registry, uncertainty store, hypothesis registry, theory registry, or approval authority.

## 2. Research basis and engineering interpretation

### 2.1 Provenance as a graph of entities, activities and agents

W3C PROV-O provides a general model for describing entities, activities and agents, including usage, generation, derivation, attribution, association, collections and bundles. It is suitable as a vocabulary reference for linking a scientific object to the activity that generated it and the agents responsible for that activity.

IThink must retain its own typed contracts and owner identifiers; adopting PROV-O terminology does not require adopting an RDF database or treating every provenance relation as semantically interchangeable.

### 2.2 Versioned representations and snapshots

The W3C RDF dataset model describes a dataset as a default graph plus zero or more named graphs. Named graph groupings can be used to represent separately addressable graph contents or source snapshots in an RDF-compatible export. A graph name alone does not establish trust, temporal validity, provenance completeness or canonical authority. Those properties must be carried by explicit manifests and owner-controlled records.

The cited RDF 1.2 document is a Working Draft in the cited version; this architecture uses its dataset distinction as a representational reference, not as a claim that a final RDF 1.2 Recommendation mandates IThink's design.

### 2.3 Valid time and transaction time

Temporal database literature distinguishes valid time (when a proposition applies in the modeled domain) from transaction time (when the database records it). IThink must not collapse these dimensions. Scientific knowledge also needs publication, observation, processing, review and decision times where they materially differ.

### 2.4 Research-to-architecture boundary

The cited standards and research provide useful modeling patterns. They do not prove that the proposed integration is implemented, that a source is true, or that a provenance-complete claim is scientifically valid. Provenance supports traceability; it does not replace evidence quality, independent assessment, causal identification or expert review.

## 3. Scope and non-goals

### In scope

- stable identity and exact revision binding across scientific object types;
- typed references between AL-272-64 concepts/theories and AL-272-50 memory records;
- immutable scientific knowledge snapshots;
- source-to-claim-to-derivation lineage;
- temporal/contextual applicability binding;
- review, approval, rejection, supersession and retraction projections;
- dependency impact analysis and stale-result detection;
- provenance-aware retrieval and historical reconstruction;
- reproducibility manifests and import/export integrity;
- canonical owner routing and fail-closed behavior.

### Out of scope

- creating another canonical entity or concept registry;
- replacing AL-050 provenance/evidence history;
- replacing AL-113 / AL-272-41 canonical world-model and knowledge-graph ownership;
- replacing AL-107 uncertainty semantics;
- replacing AL-131 hypothesis lifecycle;
- replacing AL-272-50 memory classes and consolidation lifecycle;
- replacing AL-272-64 concept and theory formation;
- selecting a universal database, graph engine, RDF store or reasoner;
- authorizing autonomous promotion, deletion, external access, deployment or source-code modification;
- claiming scientific truth from provenance completeness, repetition, formal consistency or retrieval rank.

## 4. Canonical ownership and routing

| Object or concern | Canonical owner | AL-272-65 responsibility |
|---|---|---|
| Source identity, evidence payload and immutable source lineage | AL-050 | Reference exact source/evidence IDs and revisions |
| Entity identity and canonical world-model facts/relations | AL-113 and AL-272-41 | Bind scientific objects to canonical entity/relation references |
| Concept candidates, definitions, concept changes, theory dossiers | AL-272-64 | Bind revisions and memory lineage; do not redefine them |
| Uncertainty representation | AL-107 | Reference typed uncertainty objects and preserve their revision |
| Hypothesis state and promotion lifecycle | AL-131 | Link theory/hypothesis references; do not alter lifecycle |
| Episodic, semantic, procedural and reconstruction memory lifecycle | AL-272-50 | Supply scientific-object-specific binding and snapshot contracts |
| Evidence synthesis and study dependency | AL-272-40 | Reference study/result/evidence identity |
| Formal inference and proof provenance | AL-272-42 | Bind exact rule, proof and checker references |
| Scientific experiment lifecycle | AL-272-39 | Reference protocol, preregistration, observation and analysis records |
| Scientific discovery and research episode | AL-272-63 | Link research question, acquisition and discovery episode |
| Attention/working context | AL-272-36 | Expose scoped references; do not manage attention |
| Algorithm/skill identity and approval | AL-073 / AL-121 and owning algorithm | Link procedural knowledge without granting activation |

If two owners appear to claim the same canonical field, the integration must report OWNER_CONFLICT and stop the mutation path. A read-only view may expose both references and the conflict; it must not choose an owner by recency, retrieval score or local convenience.

## 5. Core identity and revision contract

Every cross-system reference uses a typed tuple:

`ObjectRef = (owner_id, object_type, stable_id, revision_id)`

Optional binding fields:
- `tenant_scope`;
- `context_ref`;
- `valid_time`;
- `transaction_time`;
- `content_digest`;
- `authority_state`.

Rules:
1. Stable identity and revision identity are different.
2. A reference without revision is an explicitly floating reference and is forbidden in a reproducibility snapshot.
3. A stable ID must never be reassigned to a semantically unrelated object.
4. A revision is immutable after publication to its owner-controlled history.
5. A changed definition, theory axiom, unit convention or applicability boundary creates a new revision or a new object according to the owner's identity policy.
6. Cross-owner references preserve the source owner's ID; AL-272-65 must not mint a competing ID.
7. Display labels are not identifiers.
8. A digest verifies bytes or canonical serialization against a trusted expected digest; it does not prove semantic truth.

## 6. Scientific memory object bindings

AL-272-65 defines bindings, not duplicate payload stores.

### 6.1 Scientific concept binding

A concept binding references the AL-272-64 ConceptRecord revision and may link:
- canonical entity and relation references;
- definition candidate and accepted-definition revisions;
- formal context and lattice snapshot;
- positive, negative, borderline and counterexample records;
- operationalization and measurement references;
- uncertainty and review state;
- predecessor/successor concept revisions.

A concept binding must preserve the distinction between candidate concept, reviewed concept and canonical concept projection.

### 6.2 Definition binding

A definition binding identifies:
- the exact concept revision it defines;
- formal and natural-language forms;
- primitive concept references;
- necessary/sufficient conditions;
- operationalization and measurement protocol;
- examples and counterexamples;
- context and validity interval;
- review/approval reference.

A translated label or paraphrase is not automatically an equivalent definition.

### 6.3 Theory binding

A theory binding references the AL-272-64 TheoryCandidate / TheoryDossier and exact revisions of:
- concept and definition dependencies;
- axioms, laws and assumptions;
- mathematical or computational models;
- predictions and their derivations;
- formal proof certificates and checker versions;
- empirical datasets, studies and results;
- competing theories and counterexamples;
- domain and boundary conditions;
- uncertainty and review decisions.

A theory revision must not silently retarget an old proof, prediction or experiment to newer concept/definition revisions.

### 6.4 Derived scientific memory views

AL-272-50 may expose typed semantic-memory or reconstruction views over these bindings. A view is a derived object with:
- source ObjectRefs and revisions;
- transformation identity/version;
- inclusion/exclusion rules;
- scope and omissions;
- generated time;
- uncertainty and unresolved conflicts;
- digest or reproducibility metadata;
- owner routing and view freshness.

A view never replaces its source objects.

## 7. Immutable knowledge snapshot contract

A ScientificKnowledgeSnapshot is a manifest of exact references, not a copied database.

Required logical fields:
- snapshot_id and schema_version;
- creation/transaction time;
- purpose and query/research context;
- authorized tenant/user scope;
- owner registry version;
- ordered or partially ordered member references;
- exact ObjectRef for every included object;
- omitted/unavailable references and reasons;
- dependency closure policy and closure status;
- source and transformation digests where available;
- temporal query parameters;
- uncertainty and conflict summary references;
- snapshot integrity digest;
- reproducibility status.

Snapshot states:
- DRAFT;
- SEALED;
- PARTIAL;
- INTEGRITY_FAILED;
- DEPENDENCY_INCOMPLETE;
- QUARANTINED;
- SUPERSEDED;
- ARCHIVED.

A snapshot can be sealed while still PARTIAL if incompleteness is explicit. SEALED means its manifest is immutable, not that its scientific contents are correct or complete.

## 8. Provenance and derivation binding

Every derived scientific object must preserve a typed derivation path. The path may include:
- source/evidence entities;
- ingestion or extraction activities;
- normalization and semantic alignment activities;
- concept formation or definition synthesis;
- rule inference, proof checking or model execution;
- experiment, analysis or replication activity;
- human review and canonical owner decision;
- resulting object revision.

For each edge, record relation type, source and target ObjectRefs, generating activity/version, responsible agent/authority reference, timestamp semantics, scope, and evidence status.

Do not infer independent corroboration from:
- multiple copies of the same publication;
- multiple sources sharing one upstream dataset;
- repeated quotations of one source;
- separate storage locations for the same artifact;
- repeated model-generated summaries of one source.

The system must distinguish direct source, quoted source, derived claim, inferred relation, reconstructed account and generated summary.

## 9. Temporal and contextual binding

At minimum, preserve separate values where known:
- event/observation time;
- valid time (when the claim applies);
- publication/source time;
- ingestion time;
- transformation/processing time;
- review/decision time;
- transaction/recording time.

A temporal query must specify which time dimension it uses. Unknown or conflicting times remain explicit.

Applicability context may include:
- domain and subdomain;
- population/species/cohort;
- spatial scale and environment;
- units and measurement protocol;
- instrument/calibration;
- boundary conditions;
- model regime and assumptions;
- language/terminology scheme;
- experimental design and sampling frame.

Missing context is not treated as a wildcard. An unbound context cannot silently match every domain.

## 10. Dependency graph and invalidation

Construct a read-only dependency projection over owner-controlled references. Edges may represent:
- defines;
- uses-as-premise;
- derived-from;
- proved-by;
- predicts;
- measured-by;
- evaluated-against;
- supersedes;
- contradicts;
- reviewed-by;
- included-in-snapshot.

A dependency projection is not a second canonical knowledge graph. It is rebuildable from owner records where feasible.

When a referenced revision changes, is retracted, becomes inaccessible or is found invalid:
1. identify exact dependent revisions;
2. classify dependency type and propagation rule;
3. mark affected projections/results STALE, REVIEW_REQUIRED or INVALIDATED;
4. preserve unaffected branches;
5. schedule or propose owner-authorized revalidation;
6. record impact analysis and resolution;
7. never rewrite historical snapshots.

Retraction of a source does not automatically prove every derived claim false; it triggers evidence reassessment according to dependency and support structure.

## 11. Review and canonical promotion bridge

AL-272-65 exposes review references and status projections. It does not decide approval.

A canonical update request must bind:
- exact candidate revision;
- exact base canonical revision;
- intended owner and target scope;
- semantic diff;
- source snapshot;
- evidence and counterexamples;
- derivation and dependency impact;
- uncertainty;
- required reviewer class;
- decision and approval reference.

The bridge must reject:
- approval for another revision;
- approval for another scope or tenant;
- stale base revision;
- missing required evidence;
- expired or revoked authority;
- owner mismatch;
- incomplete impact analysis;
- unreviewed changes after approval.

A successful approval event is not the same as a successful canonical write. The owner system must return a result record for the actual state transition.

## 12. Retrieval and historical reconstruction

A retrieval result must return typed records and their exact revisions, not just text snippets.

Minimum retrieval result metadata:
- query and scope;
- selected owner/type filters;
- ObjectRefs and revision IDs;
- ranking method/version;
- match explanation;
- source-monitoring labels;
- validity and freshness state;
- uncertainty/conflict references;
- access decision;
- omitted and inaccessible candidates where disclosure is permitted.

Historical reconstruction must bind one immutable snapshot and declare whether it is:
- exact historical retrieval;
- deterministic reconstruction from recorded inputs;
- approximate reconstruction with missing dependencies;
- narrative summary;
- unresolved reconstruction.

The system must not silently substitute current revisions for missing historical revisions. If exact replay is impossible, it reports the missing dependency and the degree of approximation.

## 13. Reproducibility and import/export

A reproducibility manifest binds:
- snapshot ID and digest;
- every exact object revision;
- transformation and tool versions;
- rule/proof/model/checker versions;
- datasets and their digests;
- units, parameters, random seeds where applicable;
- environment and dependency manifest;
- external source availability;
- execution/result records;
- known nondeterminism and tolerances.

Import procedure:
1. validate schema and manifest;
2. validate digest and object identity;
3. resolve owner references without creating duplicate identities;
4. validate access and license conditions;
5. quarantine unresolved, conflicting or untrusted references;
6. preserve original package bytes and source lineage;
7. create a reviewable import proposal;
8. require owner-specific approval for canonical promotion.

A package can be structurally valid but scientifically unverified. These statuses must remain separate.

## 14. Logical data contract (not a migration)

The following are logical relations required by the integration. They do not authorize new physical SQL tables until the existing schema, migrations 001–006, AL-050, AL-113, AL-131, AL-272-41 and AL-272-50 storage are inspected.

- `scientific_object_ref`: owner/type/stable ID/revision binding.
- `scientific_snapshot_manifest`: immutable snapshot header and policy.
- `scientific_snapshot_member_ref`: exact member references and inclusion state.
- `scientific_derivation_ref`: typed source/target/activity/agent relation.
- `scientific_dependency_ref`: typed dependency projection and invalidation status.
- `scientific_review_ref`: pointer to owner-controlled review/approval decision.
- `scientific_reproducibility_manifest_ref`: exact tool/data/environment references.

Implementation must first search for existing equivalent structures. If an equivalent structure exists, reuse it. If not, propose the smallest owner-approved extension. Do not copy source payloads or canonical concept/theory bodies into these relations.

## 15. Procedures

### AL272-65-01 — Canonical owner resolution
Resolve the owner of each scientific object type before reading or writing. Ambiguous ownership returns OWNER_CONFLICT.

### AL272-65-02 — Stable identity binding
Bind an object using owner, type and stable ID; reject label-only and cross-owner ID substitution.

### AL272-65-03 — Exact revision binding
Require exact revision IDs for snapshots, proofs, predictions and reproducibility manifests.

### AL272-65-04 — Floating reference classification
Identify floating/current references and prohibit them in immutable reproducibility packages.

### AL272-65-05 — Concept-to-memory binding
Create a typed reference from an AL-272-64 concept revision into AL-272-50 memory views without duplicating the concept body.

### AL272-65-06 — Definition dependency binding
Bind definition revision to concept, primitive concepts, formal conditions and operationalization references.

### AL272-65-07 — Theory dependency binding
Bind theory revisions to exact concept, definition, axiom, law, model, proof and evidence revisions.

### AL272-65-08 — Provenance path assembly
Assemble the typed source-to-claim-to-derivation-to-decision path using AL-050 and owner references.

### AL272-65-09 — Source independence assessment handoff
Pass upstream-source and dataset dependency references to the responsible evidence assessment; do not infer independence from source count.

### AL272-65-10 — Scientific snapshot construction
Build an immutable manifest from exact owner references and declared scope.

### AL272-65-11 — Snapshot dependency closure
Compute required dependency closure and preserve unresolved, inaccessible and omitted members.

### AL272-65-12 — Snapshot sealing and digest
Seal the manifest and verify its canonical serialization/digest without asserting truth or completeness.

### AL272-65-13 — Temporal-context binding
Bind valid time, transaction time, event time and relevant domain context without conflation.

### AL272-65-14 — Dependency projection construction
Build a read-only dependency view from canonical owner records.

### AL272-65-15 — Revision impact analysis
Identify affected descendants and classify stale, invalidated and unaffected records.

### AL272-65-16 — Retraction/correction propagation
Route source correction or retraction to dependent assessments while preserving historical snapshots.

### AL272-65-17 — Review reference validation
Validate that a review decision refers to the exact candidate revision, scope and owner.

### AL272-65-18 — Canonical update handoff
Submit a complete owner-routed proposal; do not write canonical state directly.

### AL272-65-19 — Provenance-aware retrieval
Return exact references, revisions, source labels, scope, freshness and conflict metadata.

### AL272-65-20 — Historical reconstruction
Reconstruct only from a pinned snapshot; report gaps and never silently substitute newer revisions.

### AL272-65-21 — Reproducibility manifest validation
Check exact inputs, tools, datasets, parameters and environment dependencies.

### AL272-65-22 — Import quarantine and identity resolution
Validate imported package references and quarantine unresolved or conflicting identities.

### AL272-65-23 — Cross-owner conflict escalation
Stop conflicting mutations and route ownership disputes to the designated architecture owner.

### AL272-65-24 — Memory binding audit and replay
Audit binding events and deterministically rebuild read-only projections from retained owner records.

## 16. Invariants

1. AL-272-65 creates no second canonical knowledge store.
2. AL-050 remains source/evidence provenance owner.
3. AL-113 and AL-272-41 remain canonical world-model/knowledge-graph owners.
4. AL-107 remains uncertainty owner.
5. AL-131 remains hypothesis lifecycle owner.
6. AL-272-50 remains memory lifecycle owner.
7. AL-272-64 remains concept and theory construction owner.
8. AL-272-42 remains formal reasoning/proof owner.
9. AL-272-40 remains evidence synthesis owner.
10. AL-272-39 remains experiment governance owner.
11. Every reference carries owner and object type.
12. Stable identity is distinct from revision identity.
13. Display labels are never canonical IDs.
14. Immutable snapshots contain no floating references.
15. Historical references are never silently retargeted.
16. Revision changes create new immutable revisions under owner policy.
17. Source payloads are not duplicated by binding records.
18. Provenance edges are typed.
19. Provenance completeness is not truth.
20. Repetition is not independent corroboration.
21. Source copies do not count as independent sources.
22. Every derived object retains source lineage.
23. Every proof binds exact assumptions and definition revisions.
24. Every prediction binds exact theory/model revisions.
25. Every empirical assessment binds exact data and protocol revisions.
26. Context mismatch is not treated as a wildcard.
27. Valid time and transaction time remain distinct.
28. Unknown time remains unknown.
29. Temporal conflict is preserved.
30. Unit and measurement protocol are bound where applicable.
31. Missing dependencies remain explicit.
32. Snapshot sealing does not imply scientific completeness.
33. Snapshot integrity does not imply scientific truth.
34. Dependency projections are rebuildable where feasible.
35. Dependency projection is not a second canonical graph.
36. Revision impact is scoped to exact dependent revisions.
37. Unaffected branches are not invalidated without cause.
38. Retraction does not erase historical evidence.
39. Retraction triggers owner-routed reassessment.
40. Review approval binds exact candidate revision.
41. Review approval binds scope and tenant.
42. Approval does not itself prove canonical write success.
43. Stale base revisions block promotion.
44. Owner mismatch blocks mutation.
45. Expired/revoked approval is not accepted.
46. Retrieval access checks precede exposure.
47. Retrieval rank is not truth confidence.
48. Retrieval exposes source-monitoring labels.
49. Reconstruction is distinct from original event.
50. Reconstruction binds exact snapshot.
51. Reconstruction preserves gaps and contradictions.
52. Newer revisions are not substituted into historical replay.
53. Reproducibility manifests bind tool and data versions.
54. Nondeterminism and tolerances are declared.
55. Import does not automatically establish trust.
56. Imported identity conflicts are quarantined.
57. License and privacy restrictions survive export/import.
58. Tenant boundaries apply to every binding and projection.
59. Canonical mutations route through owner systems.
60. No autonomous promotion or deletion is authorized.
61. No source-code self-modification is authorized.
62. No external deployment or action is authorized.
63. Implementation status is distinct from specification status.
64. Fixtures are distinct from executed tests.
65. Tests are not claimed passed without results.
66. CI is not invoked without explicit user request.
67. Unknown and partial results remain explicit.
68. Every audit record binds the relevant contract version.
69. Every projection declares its source revision set.
70. Every cross-owner transition is typed and auditable.
71. Every failure is retained as a result state.
72. No single score hides a critical provenance or authority failure.
73. Biological analogies do not establish implementation correctness.
74. No consciousness or subjective-memory claim follows from this architecture.
75. Existing SQL structures must be inspected before migrations.
76. Physical table design must reuse equivalent existing structures.
77. No new graph engine or database dependency is assumed.
78. Resource budgets and closure limits are explicit.
79. Incomplete dependency closure cannot be reported as complete.
80. The system never describes an unimplemented mechanism as operational.

## 17. Acceptance criteria

- Every scientific object can be resolved to a canonical owner and exact revision.
- Concepts, definitions and theories from AL-272-64 bind into AL-272-50 without duplicate payload storage.
- Every derived claim and theory revision preserves provenance and typed derivation lineage.
- Immutable snapshots pin all required object revisions and expose missing dependencies.
- Temporal validity and transaction history remain separate.
- Revision changes produce a dependency impact report.
- Retractions and corrections propagate as reassessment requests, not destructive history rewrites.
- Review references are revision-, scope- and owner-bound.
- Historical retrieval never silently substitutes current data.
- Import/export validates identity, integrity, access and licensing before owner review.
- No physical SQL migration is proposed before schema inspection.
- No implementation, fixtures, tests, CI or runtime behavior is claimed before execution.

## 18. Open implementation questions

1. Which existing AL-050 tables and APIs already represent source, evidence, activity, agent, derivation and correction events?
2. Which AL-113 / AL-272-41 structures own concept IDs, entity IDs, relation IDs and graph revisions?
3. Which AL-131 records carry hypothesis identity and exact lifecycle revision?
4. Which AL-272-64 concept/theory IDs are already persisted or remain document-level contracts?
5. Which AL-272-50 tables or services can host memory bindings without a new canonical registry?
6. Do existing SQL migrations represent valid time and transaction time independently?
7. Which serialization is canonical for snapshot digesting, including field ordering and Unicode normalization?
8. How are source-level licenses and access controls enforced during export?
9. Which dependency edges are authoritative and which are derived projections?
10. What is the smallest read-only vertical slice that can be validated against existing records?
11. Which current APIs can atomically append a review reference and owner decision?
12. How are retractions propagated to cached summaries and indexes?
13. Which historical revisions are retained and which may be inaccessible by policy?
14. What resource limits apply to dependency closure and snapshot sealing?
15. How will gold fixtures cover cross-owner identity collisions and stale revision references?

Inspect repository schema, PHP services and existing knowledge/memory code before proposing migrations. Prefer references and rebuildable projections over copied payloads. This specification authorizes no autonomous memory promotion, deletion, external access, skill activation or deployment.

## 19. References

- W3C, PROV-O: The PROV Ontology. https://www.w3.org/TR/prov-o/
- W3C, PROV Model Primer. https://www.w3.org/TR/prov-primer/
- W3C, RDF 1.2 Concepts and Abstract Data Model (Working Draft, 2026-01-28). https://www.w3.org/TR/2026/WD-rdf12-concepts-20260128/
- Clifford & Isakowitz (1992), *On the Semantics of Transaction Time and Valid Time in Bitemporal Databases*. https://archive.nyu.edu/jspui/bitstream/2451/14356/1/IS-92-42.pdf
- Jensen & Snodgrass (1999), *Temporal data management*. https://doi.org/10.1145/344786.344792
- W3C, PROV Data Model. https://www.w3.org/TR/prov-dm/

These references motivate provenance and temporal contracts. They do not establish the truth of scientific claims or authorize a particular physical storage engine.
