# AL-AR04-272-81 — Immutable Scientific Assessment Snapshot

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-74, AL-272-76, AL-272-78, AL-272-79, AL-272-80.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-272-81 persists the complete result of a dependency-impact assessment together with exact algorithm and dependency-manifest provenance. It closes the gap between a digest-only assessment reference and a recoverable historical research decision basis.

The snapshot preserves the complete assessment envelope and graph (nodes, edges, paths, cycle report, diagnostics and counts); every exact DID ObjectRef and content hash classified as verified or unresolved; exact dependency-manifest ObjectRefs, revisions and content hashes used by graph edges; an explicit algorithm artifact manifest with repository, commit SHA, source path, source SHA-256 and declared component version; execution parameters and initiating actor; and independently reproducible assessment and snapshot digests.

The service stores references and hashes, not duplicate DID payload bodies. A reader can later resolve each exact DID revision through its owner adapter and independently compare the body hash. A snapshot therefore preserves the assessment's exact input identities without copying all external knowledge into a second store.

## 2. Research basis

### W3C PROV-DM bundles

A PROV Bundle is a named set of provenance descriptions and is itself an Entity. This enables provenance-of-provenance: the snapshot can be treated as an immutable entity whose own creation is attributable to an activity and agent. AL-272-81 adopts this structural idea without claiming that the current PHP array is already a standards-conformant PROV serialization.

Source: https://www.w3.org/TR/prov-dm/#component4

### Common Provenance Model

The Common Provenance Model addresses distributed provenance fragments by connecting provenance bundles and standardized derivation paths. This supports IThink's cross-owner DID model: an assessment can retain the exact references to each dependency-manifest revision without assuming that all source data lives in one owner or database.

Source: https://by-covid.github.io/cpm-ro-crate/0.2/

### RO-Crate and Workflow Run RO-Crate

RO-Crate packages research resources with machine-readable identifiers, relations, annotations and provenance. Workflow Run RO-Crate records workflow execution inputs, outputs, code and associated objects. AL-272-81 adopts the relevant traceability principles for internal persistence; it does not claim to emit a conformant RO-Crate archive.

Sources:
- https://www.researchobject.org/ro-crate/background
- https://www.researchobject.org/ro-crate/profiles
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11386446/

## 3. Record identity and persistence

- record_type = scientific_assessment_snapshot
- namespace = analysis/assessment_snapshots
- deterministic record_id = SAS- + SHA-256 of the canonical snapshot body;
- content hash = SHA-256 of the complete stored record content;
- first immutable revision only; exact retry is idempotent;
- a conflicting deterministic identity is rejected, never overwritten;
- read-back verifies the canonical content hash and embedded snapshot digest;
- exact reader accepts only the pinned ObjectRef and expected content hash; no latest fallback.

The service uses the existing Memory Core storeRecord and getRecord APIs. No new SQL tables, migrations, typed projections, parallel catalogs or duplicated knowledge stores are introduced.

## 4. Assessment completeness and graph integrity

The service verifies:
- graph node identities are unique exact DID ObjectRefs;
- every graph node is classified exactly once as EXACT_REVISION_VERIFIED or EXACT_REVISION_UNRESOLVED;
- verified node hashes match the graph's node hash;
- graph edges reference known nodes and have unique SHA-256 edge IDs;
- every path references existing edge IDs and forms a continuous chain from its seed to its declared dependent node;
- graph and assessment counts equal actual list cardinalities;
- DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE is consistent with TRAVERSAL_COMPLETE and an empty unresolved set;
- an incomplete traversal or unresolved exact revision cannot be persisted under a falsely complete assessment status.

These checks validate envelope integrity and internal consistency. They do not prove that the underlying scientific reasoning is correct.

## 5. Provenance manifest

### Algorithm artifact manifest

Each component entry requires:
- stable component_id;
- declared component version;
- repository identity;
- commit SHA (40–64 lowercase hexadecimal characters);
- repository-relative source path;
- source file SHA-256.

These fields pin the claimed implementation artifact. The persistence service does not fetch GitHub or prove that the supplied source hash corresponds to the commit; external source retrieval and signature/trust verification remain separate verification activities.

### Dependency-manifest provenance

Every manifest revision referenced by a graph edge must appear exactly once with record ID, revision number, exact four-field ObjectRef and content SHA-256.

The provided hash must match the corresponding graph edge's manifest content hash. Unused, duplicate or missing manifest references are rejected.

### Execution parameters

The complete caller-supplied parameter map is stored as part of the snapshot identity. No execution parameters are inferred after the fact.

## 6. Resource limits

- Snapshot canonical content: 64 MiB maximum.
- Graph nodes: 20,000 maximum.
- Graph edges: 50,000 maximum.
- Graph paths: 20,000 maximum.
- Dependency manifests: 50,000 maximum.
- Algorithm components: 128 maximum.

Oversized or structurally incomplete snapshots are rejected before persistence.

## 7. Authority and interpretation boundaries

The service does not rerun traversal; re-read or silently substitute DID revisions; assert source authenticity or algorithm signature validity; validate scientific claims; change truth status; create review approvals or dispatch tasks; or authorize execution or canonical promotion.

A verified snapshot means that the stored assessment envelope and its declared provenance are internally consistent and that the exact Memory Core revision matches its hash. It does not mean that every source publisher, algorithm artifact or scientific conclusion has been independently authenticated.

## 8. Implementation

- Analysis/ScientificAssessmentSnapshotPersistenceService.php
- tests/al272_81_scientific_assessment_snapshot.php
- docs/experiments/205_AL272_81_SCIENTIFIC_ASSESSMENT_SNAPSHOT_VALIDATION_PLAN.md

The focused harness contains 34 authored assertions (NOT_RUN). EXP-205 contains 28 planned scenarios (NOT_STARTED).

## 9. Acceptance invariants

1. Assessment snapshots use a dedicated Memory Core record type and namespace.
2. Snapshot identity is deterministic over assessment and provenance.
3. Assessment digest is independently recomputed from canonical assessment content.
4. Snapshot digest is independently recomputed on exact read.
5. The complete assessment graph and diagnostics are retained.
6. Every graph node has one and only one verification classification.
7. Verified dossier hashes match exact graph-node hashes.
8. Graph edges reference known exact nodes.
9. Duplicate graph edge IDs are rejected.
10. Graph paths reference existing edges.
11. Every graph path is continuous and has matching endpoints.
12. Graph and assessment counts match actual content.
13. Complete/incomplete assessment status is internally consistent.
14. Every graph edge contains an exact dependency-manifest record ID, revision and hash.
15. Every graph manifest reference has an exact provenance entry.
16. Manifest hashes match graph edge hashes.
17. Duplicate and unused manifest provenance entries are rejected.
18. At least one algorithm artifact declaration is required.
19. Algorithm declarations include repository, commit, path, version and source hash.
20. Execution parameters and initiating actor are retained.
21. Exact retries are idempotent.
22. Deterministic identity collisions are never overwritten.
23. Exact reads never fall back to latest revision.
24. Oversized snapshots are rejected.
25. Exact revision one remains readable after a later revision is appended.
26. No scientific truth, approval, dispatch or execution authority is changed.
27. Stored verification is not represented as scientific validation or publisher authentication.

## 10. Verification state

PHP lint and runtime tests are NOT_RUN. EXP-205 is NOT_STARTED. GitHub Actions/CI were NOT_INVOKED. Authored assertions are not execution evidence.
