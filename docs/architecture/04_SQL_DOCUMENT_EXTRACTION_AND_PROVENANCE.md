# SQL document extraction and source-span registry

**Contract:** DOC-EXT-001  
**Version:** 1.0  
**Status:** IMPLEMENTED IN SOURCE; local execution NOT_STARTED.  
**Purpose:** create an auditable structural layer between complete source documents and typed knowledge records without promoting extracted text to truth.

## 1. Existing schema reuse

The core schema already contains `memory_algorithms`, `memory_skills`, `memory_records`, `memory_evidence`, `memory_record_sources`, and `memory_relations`. This stage does not create parallel algorithm or skill tables. Those typed projections remain the future destination after explicit structuring and review.

Migration 003 adds only:
- `memory_document_extractions`: immutable extraction spans tied to an exact `memory_document_versions` row;
- `memory_document_extraction_reviews`: append-only human review decisions.

## 2. Structural extraction boundary

`DocumentSectionExtractor` performs deterministic Markdown heading segmentation only. It:
- validates the complete source SHA-256 before processing;
- records UTF-8 byte offsets with an exclusive end offset;
- records one-based line boundaries;
- preserves the complete exact source substring, including heading and descendants until the next heading of equal or higher level;
- preserves the heading hierarchy;
- creates deterministic extraction identity from source version, heading path, byte range and source hash;
- marks semantic interpretation as `NOT_PERFORMED`.

It does not infer that a heading named “Algorithm”, “Input”, “Output”, “Test”, or “Skill” is scientifically correct. It does not summarize or rewrite text. It does not generate executable steps.

## 3. Provenance invariants

Every extraction references:
- document_id;
- document_version;
- source_content_sha256;
- start_byte and end_byte;
- start_line and end_line;
- extractor_key and extractor_version;
- exact extracted_text and its SHA-256.

Before insertion, MemoryRepository reads the referenced immutable document version, checks its source digest, validates byte-range bounds, and compares the extracted text byte-for-byte against the source range. A mismatch is rejected.

Duplicate extraction with the same document/version/extractor/version/key is idempotent. An identity collision with different text hash is rejected.

## 4. Review lifecycle

Extraction rows are append-only and remain `CANDIDATE`. Human review is a separate append-only event:
- `ACCEPTED_FOR_STRUCTURING`;
- `REJECTED`;
- `NEEDS_REVISION`;
- `DEFERRED`.

A review does not modify the extraction. Later reviews append new decisions; consumers must inspect the ordered review history and apply an explicit policy. Acceptance means only “eligible for the next structuring step”, not verified knowledge, scientific validation, or permission to execute.

## 5. Typed knowledge promotion

A future structuring transaction may create a versioned `memory_records` entry with record_type `algorithm` or `skill`, populate the existing typed projection, link exact source provenance through `memory_record_sources` and `memory_evidence`, and append a relation to related concepts or algorithms. That transaction must retain the extraction IDs and must not discard unresolved fields, alternatives, missing details, or contradictory passages.

The following remain distinct:
1. source document and immutable version;
2. extracted source span;
3. structured algorithm/skill candidate;
4. typed SQL record;
5. evidence and review history;
6. validated/approved operational capability.

No automatic promotion is permitted at any transition.

## 6. Status and non-goals

This implementation provides exact structural section extraction and persistence. It is not yet a semantic algorithm-passport parser, algorithm validator, skill executor, scientific verifier, or full repository extraction run. It does not claim that any of the 684 inventoried documents has been imported or extracted into the user's local SQLite database.

## 7. Manual validation

GitHub Actions (CL) must not be used. Local PHP lint and manual tests are required before changing validation status from NOT_STARTED.


## 8. Explicit extraction command

After importing source documents, run from a local checkout:

```bash
cd AGI_php
php bin/memory-extract-sections.php
```

An optional first argument limits the number of current document snapshots processed. The command refuses to report success when no SQL documents are available. It is not part of Engine startup. It reports extracted/unchanged section counts and per-document errors. The command performs structural segmentation only; it does not semantically interpret, verify, activate, or execute any content.
