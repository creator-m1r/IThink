# IThink SQL document memory ingestion contract

**Contract:** DOC-MEM-001  
**Version:** 1.0  
**Status:** IMPLEMENTED IN SOURCE; local execution and repository-wide import NOT_STARTED.  
**Purpose:** move complete source documents into SQL without reducing them to summaries or silently promoting claims into verified knowledge.

## 1. Data boundary

A repository document is a source object, not automatically a fact, algorithm, skill or proof. The first ingestion pass preserves its complete UTF-8 content and provenance. Later extraction can create typed memory records, but each extracted item must refer to an exact document version and exact source span.

## 2. Input scope

Default roots:
- `docs/`
- `skills/`

Supported extensions: Markdown `.md` and plain text `.txt`. The importer does not import PHP source code, JSON datasets, SQL schemas, PDFs, binaries, or arbitrary paths in this pass. Such content requires separate typed import contracts.

The importer resolves each root and each file path and refuses roots outside the repository. It skips symlink files. The importer does not mutate source files.

## 3. Persistent SQL model

### memory_documents

Stable document identity based on repository-relative path:
- document_id;
- source_path (unique);
- document_type;
- title;
- current_version pointer;
- created_at and updated_at.

The current pointer is a projection. It is not the historical record.

### memory_document_versions

Append-only source snapshots:
- document_id and version_no;
- source_id in memory_sources;
- repository_ref;
- optional repository_blob_sha (null when importing a working tree without a Git object resolver);
- content_sha256;
- complete content_text;
- byte_count and line_count;
- identity_json;
- metadata_json;
- imported_at and importer_version.

A changed file appends version N+1. Previous snapshots are protected against UPDATE and DELETE. Re-importing the same current content returns UNCHANGED. A document reverted to an earlier historical content still receives a new version, preserving the chronological revision sequence.

### memory_document_ingestion_runs

Append-only record of each run:
- run id and timestamps;
- status;
- deterministic manifest hash over sorted relative paths and content SHA-256 values;
- scanned/imported/unchanged/failed counters;
- requested roots;
- failure report.

## 4. Identity extraction

The existing DocumentIdentityExtractor is used read-only. Its result is stored with the document snapshot:
- declared identifiers from title/header locations;
- filename candidates, explicitly not declarations;
- body mentions, explicitly not declarations;
- line/column/byte offsets and source content hash;
- extraction status and diagnostics.

The importer does not use IdentityCandidateRegistry to resolve a canonical document, merge candidates, accept aliases, or infer supersession. Multiple declarations remain a conflict candidate. No declaration remains NO_DECLARATION. A failed extractor does not discard the source text; its diagnostic is preserved.

The SHA-256 passed to the existing extractor is a content digest, not a Git blob SHA. The SQL field repository_blob_sha remains null unless a future importer has an independently verified Git blob identifier.

## 5. Document classification

Classification is a routing hint, not a truth or approval status:
- skills/** → skill_specification;
- docs/experiments/** → experiment_record;
- docs/human-thought-algorithms/** → human_thought_algorithm;
- docs/principles/** → principle;
- docs/sources/** → source_reference;
- docs/roadmap/** → roadmap;
- docs/architecture/** → algorithm_specification only when explicit algorithm identity evidence is present in path/opening text, otherwise architecture_specification;
- other supported files → knowledge_document.

A later classifier may refine types only by adding a new version or a separate classification event. It must not rewrite source text.

## 6. Execution

From a local repository checkout:

```bash
cd AGI_php
php bin/memory-import-docs.php
```

Optional roots are relative to the repository root:

```bash
php bin/memory-import-docs.php docs/architecture skills
```

The importer is explicit and must not run automatically at every Engine startup. It requires the v1 core schema and migration 002.

## 7. Inventory snapshot

The Git tree snapshot inspected on 2026-12-19 contained 684 Markdown/TXT candidate documents under docs/ and skills/:
- docs/architecture: 357;
- docs/human-thought-algorithms: 151;
- docs/experiments: 104;
- skill package: 48;
- other docs and skill registry/templates: 24.

These are discovered source candidates, not an imported row count. The actual SQL import count is known only after a local run and must come from memory_document_ingestion_runs.

## 8. Prohibited automatic inferences

- A document is not a verified fact.
- A proposed algorithm is not an implemented algorithm.
- A validation plan is not a successful experiment.
- A filename identifier is not an identity declaration.
- A body mention is not a canonical declaration.
- Similar titles do not prove duplicate identity.
- A source hash proves byte-level identity of the imported content, not truth, authorship, or external authenticity.
- An import success does not imply semantic extraction completeness.

## 9. Next-stage extraction contract

Future extractors must produce separately stored typed entities and exact provenance:
1. claim or algorithm candidate;
2. document_id and version_no;
3. source offsets/heading/section;
4. extracted text or structured fields;
5. extraction algorithm and version;
6. confidence/uncertainty without invented numerical calibration;
7. verification status;
8. supporting and counterevidence;
9. conflicts and alternative interpretations;
10. human review state.

No extracted item becomes an active knowledge rule solely because extraction succeeded.
