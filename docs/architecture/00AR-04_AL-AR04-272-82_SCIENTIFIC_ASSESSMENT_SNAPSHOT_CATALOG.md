# AL-AR04-272-82 — Scientific Assessment Snapshot Catalog

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-74, AL-272-78, AL-272-79, AL-272-80, AL-272-81.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose and ownership

AL-272-82 adds a bounded, read-only catalog for the immutable scientific assessment snapshots introduced in AL-272-81. The catalog is a navigational projection over existing Memory Core records. It is not a new knowledge registry, does not own scientific claims, and does not decide which assessment is correct or canonical.

Implementation:
- AGI_php/src/Analysis/ScientificAssessmentSnapshotCatalogService.php
- AGI_php/tests/al272_82_scientific_assessment_snapshot_catalog.php

The catalog enumerates exact Memory Core record versions of type scientific_assessment_snapshot in namespace analysis/assessment_snapshots, then calls the AL-272-81 exact reader for every in-budget revision.

## 2. Research basis and adopted constraints

### W3C PROV-DM

PROV-DM distinguishes entities, activities, agents, derivations and bundles. A bundle is itself an entity and supports provenance of provenance. The catalog follows this principle by treating each stored snapshot revision as an identifiable entity and preserving the exact references to its assessment inputs and algorithm artifacts. The catalog itself is a read projection, not a PROV bundle serialization.

Source: https://www.w3.org/TR/prov-dm/ — especially Components 1–4 and the Bundle component.

### RO-Crate 1.2

RO-Crate 1.2 structures research objects as a root dataset linked to data entities and contextual entities. Its specification requires explicit identifiers and types and describes how entities are connected through references. AL-272-82 adopts the navigational discipline: the catalog entry exposes exact snapshot identity and explicit links to DID revisions, dependency-manifest revisions and algorithm artifacts. It does not claim to produce a conformant RO-Crate package or JSON-LD document.

Sources:
- https://www.researchobject.org/ro-crate/specification/1.2/root-data-entity
- https://www.researchobject.org/ro-crate/specification/1.2/data-entities
- https://www.researchobject.org/ro-crate/specification/1.2/metadata

## 3. Catalog algorithm

1. Validate caller-supplied revision and byte limits.
2. Enumerate at most max_revisions + 1 Memory Core version metadata rows for the exact record type and namespace. The extra row distinguishes a complete enumeration from a truncated one.
3. Group the enumerated rows by stable record ID and retain every enumerated revision number.
4. Fetch each version using getRecord(record_id, revision_id); never use an unpinned current-head read.
5. Canonically serialize the exact record content and compute SHA-256.
6. Compare the exact read with enumeration metadata: record ID, record type, namespace, revision number, current version and content hash.
7. Invoke ScientificAssessmentSnapshotPersistenceService::readExact with the exact ObjectRef and independently computed content hash.
8. For verified snapshots, emit a compact assessment summary and a navigational provenance index.
9. Detect unexpected revision histories under the immutable snapshot policy.
10. Sort records, revisions and diagnostics deterministically.
11. Return explicit complete, findings or truncated status; never silently omit an unprocessed revision.

## 4. Navigational provenance index

Each verified revision exposes:

### DID revisions
- exact four-field ObjectRef;
- exact revision number;
- stored content hash;
- classification from the snapshot (EXACT_REVISION_VERIFIED or unresolved status).

The catalog does not resolve an external owner to its current revision and does not assert that a referenced external record still exists. Those checks require a separate, owner-specific exact-resolution activity.

### Dependency-manifest revisions
- exact Memory Core ObjectRef;
- stable record ID and revision;
- content hash pinned by the assessment graph.

### Algorithm artifacts
- component ID and declared version;
- repository identity;
- commit SHA;
- repository-relative source path;
- source file SHA-256.

These are declarations preserved by AL-272-81. The catalog does not fetch Git repositories, verify signatures or prove that a declared source hash matches the referenced commit.

## 5. Output and status semantics

Each revision result includes exact ObjectRef, content hash, snapshot digest, assessment digest, assessment and graph statuses/counts, diagnostic count, compact provenance index, and Memory Core version metadata.

Possible revision states:
- ASSESSMENT_CATALOG_REVISION_VERIFIED;
- ASSESSMENT_CATALOG_REVISION_INVALID;
- ASSESSMENT_CATALOG_METADATA_OR_HASH_MISMATCH;
- ASSESSMENT_CATALOG_EXACT_REVISION_MISSING;
- ASSESSMENT_CATALOG_BYTE_BUDGET_NOT_PROCESSED.

Possible catalog states:
- ASSESSMENT_SNAPSHOT_CATALOG_COMPLETE;
- ASSESSMENT_SNAPSHOT_CATALOG_WITH_FINDINGS;
- ASSESSMENT_SNAPSHOT_CATALOG_TRUNCATED.

A revision not processed because of the byte budget is unverified, not automatically classified as corrupt. A failed exact verification is invalid. The distinction is retained in counts and diagnostics.

## 6. Immutable history policy

A snapshot's deterministic record identity is expected to have exactly one revision. If Memory Core contains multiple revisions or a head other than revision 1, the catalog:
- still reads every enumerated revision by its exact revision number;
- reports verified content separately from the history-policy violation;
- preserves the full enumerated revision list;
- prevents the overall catalog from reporting COMPLETE.

A historically pinned revision can remain content-verified even if a later revision was appended to the same record. That does not make the append compliant with the immutable snapshot policy.

## 7. Resource limits

- Default maximum enumerated revisions: 1,000.
- Maximum enumerated revisions: 9,999 (the Memory Core enumeration API accepts one extra row up to 10,000).
- Default canonical content budget: 64 MiB.
- Maximum canonical content budget: 512 MiB.

When a next exact revision would exceed the byte budget, it is returned as explicitly not processed, the catalog is marked truncated, and no later revisions are silently treated as inspected.

## 8. Authority and interpretation boundaries

The catalog:
- is read-only and writes no Memory Core records;
- creates no SQL tables, migrations, duplicate registry or parallel catalog;
- does not select a canonical assessment or scientific conclusion;
- does not change claim truth, evidence status or hypothesis lifecycle;
- does not re-run dependency traversal or scientific assessment;
- does not resolve external DID owners or replace pinned references with latest;
- does not grant review approval, dispatch, execution authority or canonical promotion.

VERIFIED means that the exact Memory Core snapshot revision and its AL-272-81 envelope passed the available structural and hash checks. It is not scientific validation, proof of source authenticity, external DID availability or correctness of the assessment's scientific reasoning.

## 9. Validation

- Focused harness: AGI_php/tests/al272_82_scientific_assessment_snapshot_catalog.php.
- Authored assertions: 36 (NOT_RUN).
- EXP-206: 36 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions/CI: NOT_INVOKED.

Authored test cases are not evidence of executed tests.
