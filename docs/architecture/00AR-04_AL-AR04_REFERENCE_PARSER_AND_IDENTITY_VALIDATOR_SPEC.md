# IThink AL-AR04 Reference Parser and Identity Validator — Normative Engineering Specification

**Document family:** 00AR-04 / Architecture Governance  
**Document type:** implementation contract and verification specification  
**Версия:** 1.0  
**Date:** 2026-12-18  
**Статус:** L1 — normative engineering specification; implementation and CI execution are not claimed.  
**Repository:** creator-m1r/IThink  
**Primary language target:** PHP 8.x-compatible procedural implementation, with SQL persistence.  
**Execution target:** deterministic CPU-only processing; no GPU, hosted model, probabilistic classifier or external network dependency required for the authoritative validation path.  
**Normative project rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This specification defines a deterministic, auditable pipeline for extracting identifier occurrences, resolving document identity, constructing a reference graph, and validating references across the IThink repository.

The pipeline exists because a filename prefix or numeric token is not sufficient to establish document identity. Current evidence includes multiple documents with the same AL-AR04 number but different responsibilities, multiple documents with the same title, compact references such as `AL-215`, canonical-looking references such as `AL-AR04-215`, and subordinate identifiers such as `AL-AR04-219-A01`.

The parser must preserve the evidence before attempting interpretation. It must not silently convert ambiguity into certainty.

The validator must be able to answer, for every detected token:

1. Which immutable repository snapshot was scanned?
2. Which exact file blob contained the occurrence?
3. What exact byte sequence was found?
4. At which byte offset, line and column did it occur?
5. What parser rule recognized it?
6. What namespace hypotheses were considered?
7. Which document candidates were evaluated?
8. Why was a target accepted, rejected or left ambiguous?
9. Was the token a declaration, contract reference, procedural dependency, explanatory mention, external reference, or unresolved occurrence?
10. Which registry and parser versions produced the result?

The authoritative output is an occurrence-preserving evidence graph, not a lossy list of unique identifiers.

## 2. Scope and non-goals

### 2.1. In scope

- Immutable repository tree snapshot acquisition.
- File inventory and content provenance.
- Deterministic text decoding and newline handling.
- Identifier tokenization in supported source and documentation formats.
- Raw occurrence preservation.
- Canonical, compact and subordinate identifier recognition.
- Range-expression recognition without unsafe expansion.
- Document declaration extraction.
- Namespace candidate generation.
- Semantic role classification with explicit evidence and review states.
- Identity registry lookup.
- Reference resolution and ambiguity reporting.
- Occurrence-preserving multigraph construction.
- Static validation and diagnostics.
- Deterministic output serialization and hashing.
- Incremental reprocessing based on source blob SHA and parser/registry versions.
- Dry-run migration impact reports.
- Fixture, unit, property, integration and regression test contracts.

### 2.2. Out of scope

This specification does not authorize or perform:
- automatic renaming of documents;
- automatic rewriting of references;
- merging documents because their titles look similar;
- deleting apparent duplicates;
- declaring one document canonical based only on filename, creation date, file size or number of references;
- treating every textual mention as a dependency edge;
- treating every compact `AL-NNN` token as equivalent to `AL-AR04-NNN`;
- modifying algorithm semantics;
- generating missing algorithms;
- executing physical actions or changing runtime permissions;
- using a language model to make authoritative identity decisions;
- claiming implementation, test success, CI success or complete repository coverage before those operations actually occur.

## 3. Normative architecture

The pipeline has seven distinct stages:

1. **Snapshot stage** — records the immutable Git tree and commit.
2. **Inventory stage** — records eligible files and blob identities.
3. **Lexical stage** — extracts raw token occurrences without resolving them.
4. **Structural stage** — identifies declarations, headers, ranges and document boundaries.
5. **Resolution stage** — generates target candidates using registry evidence and namespace policy.
6. **Classification stage** — assigns a reference role and confidence/evidence status.
7. **Validation stage** — checks invariants and emits diagnostics without modifying source.

Each stage consumes immutable output from the previous stage and emits a separately versioned artifact. A later stage must never overwrite raw lexical evidence.

### 3.1. Separation of facts and interpretations

The implementation must store these as separate fields or records:

- raw source fact: exact token, byte offset, line, column, source blob SHA;
- syntactic interpretation: token class and parser rule;
- candidate interpretation: possible namespace and target document keys;
- semantic interpretation: role of the occurrence;
- resolution decision: resolved, ambiguous, unresolved, external, invalid, or other explicit state;
- review decision: pending, accepted, rejected, or superseded by a recorded review event.

No interpretation may replace the original raw fact.

### 3.2. Deterministic authority

Only deterministic rules, explicit registry records, exact source declarations, reviewed decisions and reproducible parser output may establish authoritative identity.

Heuristic similarity, filename proximity, title similarity, occurrence count and model-generated suggestions may be recorded as non-authoritative review hints. They must never silently become accepted identity mappings.

## 4. Immutable snapshot and provenance

### 4.1. Snapshot record

Every scan must begin with a snapshot record containing:

- `repository_full_name`;
- `git_ref_requested`;
- `commit_sha`;
- `tree_sha`;
- `snapshot_created_at` (UTC);
- `scanner_version`;
- `scanner_configuration_sha256`;
- `eligible_path_policy_version`;
- `case_sensitivity_policy`;
- `encoding_policy`;
- `newline_policy`.

The commit and tree identifiers are mandatory. A branch name such as `main` is not an immutable snapshot identifier.

### 4.2. File inventory record

For each eligible file:

- `snapshot_id`;
- `repository_path`;
- `git_object_type`;
- `blob_sha`;
- `byte_length`;
- `detected_encoding`;
- `decode_status`;
- `file_extension`;
- `scanner_status`;
- `excluded_reason`, nullable.

The scanner must distinguish a file that was inspected and contained no identifiers from a file that was not inspected, could not be decoded, was excluded by policy or failed to fetch.

### 4.3. Eligible formats

The default inventory policy must include, where present:

- Markdown: `.md`, `.markdown`;
- structured data: `.json`, `.jsonc`, `.yaml`, `.yml`, `.toml`;
- PHP: `.php`, `.phtml`;
- Python: `.py`;
- C/C++: `.c`, `.h`, `.cc`, `.cpp`, `.hpp`;
- Swift: `.swift`;
- JavaScript/TypeScript: `.js`, `.jsx`, `.mjs`, `.cjs`, `.ts`, `.tsx`;
- shell and build files: `.sh`, `.bash`, `.zsh`, `.make`, `.mk`;
- SQL: `.sql`;
- XML/HTML: `.xml`, `.html`, `.htm`;
- repository metadata and workflows: `.yml`, `.yaml`, `.json`, `.toml`, and extensionless files explicitly included by policy.

The scanner must not infer that a format is irrelevant merely because it is not Markdown. A reference may appear in source code, tests, CI configuration, generated catalogues, migration scripts or comments.

Binary files must be recorded as excluded or unsupported, never silently counted as scanned text. Git LFS pointer files must be detected and recorded; the pointer must not be mistaken for the actual source document.

### 4.4. Snapshot consistency

All files in one graph build must belong to the same tree SHA. Mixing files fetched from different branch heads creates a non-reproducible graph and is prohibited.

If a file changes during a scan, the scanner must abort or restart from one immutable commit. It must not silently combine the old tree inventory with new file content.

## 5. Lexical identifier grammar

### 5.1. Token families

The initial grammar recognizes the following forms:

**Canonical family identifier**
`AL-AR04-NNN`

**Compact identifier**
`AL-NNN`

**Subordinate identifier**
`AL-AR04-NNN-Axx`

**Optional future subordinate extension**
`AL-AR04-NNN-Axxx` only after a separately versioned grammar change and fixtures.

**Range expression**
A recognized identifier followed by a documented range separator and another identifier or numeric suffix. Examples may include `AL-AR04-130–134`, `AL-130–134`, or enumerated sequences. These are expressions requiring structural interpretation, not automatically a list of independent references.

The first parser release must support three-digit numeric identifiers. Any future change to numeric width must be introduced by a grammar-version increment and regression fixtures.

### 5.2. Illustrative regular expressions

These expressions describe token boundaries and are not, by themselves, a complete parser. In PCRE2, compile them with Unicode mode `/u` so Unicode letters and numbers are treated as token-boundary characters, not only ASCII A–Z and 0–9.

Canonical:
`(?<![\\p{L}\\p{N}])AL-AR04-[0-9]{3}(?![\\p{L}\\p{N}-])`

Compact:
`(?<![\\p{L}\\p{N}])AL-[0-9]{3}(?![\\p{L}\\p{N}-])`

Subordinate:
`(?<![\\p{L}\\p{N}])AL-AR04-[0-9]{3}-A[0-9]{2}(?![\\p{L}\\p{N}-])`

The subordinate rule must be evaluated before the canonical rule so the parent token is not emitted as an overlapping second occurrence unless the parser explicitly records a parent-token projection as a separate derived fact. Derived projections must never masquerade as source occurrences.

### 5.3. Case and punctuation

The initial policy is case-sensitive for canonical extraction. A case-insensitive candidate may be emitted as `NONCANONICAL_CASE` for review, but must not be silently normalized into an authoritative token.

Hyphens, en dashes, em dashes, non-breaking hyphens and typographic minus characters must not be treated as interchangeable without an explicit parser rule. The raw character sequence is always retained.

### 5.4. Token boundaries

The parser must not extract identifiers embedded inside longer alphanumeric strings. It must test left and right boundaries and preserve the original matched byte range.

### 5.5. Overlap handling

When multiple grammar rules can match the same span:
1. choose the most specific lexical token class;
2. record the selected rule identifier;
3. record competing rules in parser diagnostics if useful;
4. do not emit overlapping occurrences unless a separate derived-projection record explicitly references the original occurrence ID.

## 6. Source coordinates and exact occurrence preservation

Each occurrence record must include:

- `occurrence_id`;
- `snapshot_id`;
- `source_path`;
- `source_blob_sha`;
- `byte_offset_start`;
- `byte_offset_end_exclusive`;
- `line_start`;
- `column_start`;
- `line_end`;
- `column_end`;
- `raw_token`;
- `token_class`;
- `grammar_rule_id`;
- `parser_version`;
- `context_excerpt`;
- `context_excerpt_sha256`.

Coordinates are 1-based for line and column; byte offsets are 0-based and end-exclusive. Column calculation must use a documented policy. The initial implementation should define columns as Unicode code-point positions after strict UTF-8 decoding, while byte offsets remain measured against the original byte sequence. Tabs count as one code point for source coordinates; visual tab expansion is not used.

The context excerpt must be bounded by a documented maximum and must not remove the exact token. If truncation occurs, it must be marked.

The occurrence ID must be deterministic for the same snapshot, source blob, path, byte span, raw token and parser version. One acceptable construction is SHA-256 over a canonical, length-prefixed serialization of those fields. Delimiter-only concatenation without length-prefixing is prohibited because it can create ambiguous encodings.

## 7. Structural extraction

Lexical recognition does not establish whether an occurrence is a document declaration or a reference.

The structural stage must inspect:
- Markdown headings;
- metadata lines such as `**Идентификатор:**`;
- YAML/JSON/TOML identity fields;
- structured catalogue records;
- explicit supersession and alias declarations;
- section headings such as `Связи`, `Dependencies`, `Related algorithms`, `Input contract`, `Output contract`;
- source-code constants and registries where explicitly configured.

The extractor must preserve the exact source span and structural path for each declaration.

### 7.1. Declaration roles

At minimum:

- `PRIMARY_DOCUMENT_ID_DECLARATION`;
- `SUBORDINATE_ID_DECLARATION`;
- `ALIAS_DECLARATION`;
- `SUPERSEDES_DECLARATION`;
- `DEPRECATED_ID_DECLARATION`;
- `CATALOGUE_ID_FIELD`;
- `SOURCE_CODE_ID_CONSTANT`.

A declaration candidate is not accepted as canonical until the identity registry review rules are satisfied.

### 7.2. Structural context

Every occurrence should receive a structural context descriptor where deterministically available:

- document header;
- metadata block;
- dependency list;
- input contract;
- output contract;
- procedure;
- test case;
- code comment;
- example;
- changelog;
- bibliography;
- free prose;
- unknown.

The parser must not claim semantic role from the section name alone if the surrounding syntax contradicts it.

## 8. Namespace resolution

### 8.1. Non-equivalence default

`AL-215` and `AL-AR04-215` are different raw token forms. The parser must not globally equate them.

The compact form produces a namespace candidate set based on:
- the source document's declared family;
- explicit namespace declarations;
- local catalogue scope;
- explicitly documented alias policy;
- a reviewed occurrence-level resolution decision.

### 8.2. Candidate generation

For each compact token, the resolver may generate zero or more candidate targets. It must retain the full candidate set and the reason each candidate was included.

Possible namespace states:

- `EXPLICIT_NAMESPACE`;
- `SOURCE_DOCUMENT_SCOPE_CANDIDATE`;
- `CATALOGUE_SCOPE_CANDIDATE`;
- `ALIAS_POLICY_CANDIDATE`;
- `NO_NAMESPACE_EVIDENCE`.

Candidate generation is not resolution.

### 8.3. Resolution states

The initial required states are:

- `RESOLVED` — exactly one reviewed or unambiguous target under explicit policy;
- `AMBIGUOUS` — more than one viable target remains;
- `UNRESOLVED` — no valid target is known;
- `EXTERNAL` — the reference intentionally targets a resource outside the repository registry;
- `DEPRECATED_ALIAS` — token maps through an explicitly recorded deprecated alias;
- `INVALID` — malformed token or structurally impossible declaration;
- `RANGE_UNEXPANDED` — range syntax recognized but target expansion is not justified;
- `PENDING_REVIEW` — deterministic extraction succeeded but human review is required.

The state must be stored per occurrence or per explicit resolution decision. A document-level summary must not erase occurrence-level differences.

### 8.4. No silent fallback

If a compact token has no namespace evidence, the result must remain unresolved or pending review. The resolver must not assume AL-AR04 merely because the repository contains many AL-AR04 documents.

If two documents claim the same canonical ID, the target remains ambiguous unless a reviewed registry record distinguishes their identities through a migration-safe key.

## 9. Semantic reference classification

The parser must distinguish syntax from semantic relationship.

Required roles:

- `DECLARES_ID`;
- `HEADER_RELATION`;
- `CONTRACT_REFERENCE`;
- `PROCEDURAL_REFERENCE`;
- `TEST_REFERENCE`;
- `IMPLEMENTATION_REFERENCE`;
- `CATALOGUE_REFERENCE`;
- `SUPERSEDES`;
- `ALIAS_OF`;
- `EXPLANATORY_MENTION`;
- `EXAMPLE_TOKEN`;
- `BIBLIOGRAPHIC_MENTION`;
- `SELF_REFERENCE`;
- `UNCLASSIFIED_OCCURRENCE`.

Every classification must carry:
- classification method;
- evidence excerpt or structural locator;
- rule version;
- review status;
- optional reviewer and timestamp.

A raw mention in a paragraph is not automatically a dependency. A header item in a `Связи` field is a header relation, but may still require human review to establish whether it is normative, optional or explanatory.

### 9.1. Occurrence graph versus dependency graph

The system must maintain two related but distinct graph views:

1. **Occurrence graph:** every token occurrence, including duplicates, self-references and examples.
2. **Dependency graph:** only accepted semantic relationships that represent a dependency under the registry's edge policy.

The dependency graph is derived from the occurrence graph and explicit reviewed decisions. It must be reproducible from those source records.

Repeated mentions must not inflate the number of unique dependency edges. Conversely, deduplicating dependency edges must not delete the underlying occurrences.

## 10. Range parsing

Ranges must be stored as expressions with:
- raw range text;
- start token;
- end token;
- separator;
- source span;
- candidate expansion policy;
- expansion status;
- expansion review.

A range such as `AL-AR04-199–218` must not automatically imply that every numeric ID in the interval exists or is a dependency. The implementation must distinguish:
- inclusive numeric interval;
- prose shorthand for a family of documents;
- list compression;
- malformed or ambiguous range.

No range expansion is authoritative unless the source grammar or an explicit reviewed policy establishes it.

## 11. Deterministic ordering and serialization

All outputs must use stable ordering:

1. snapshot commit SHA;
2. source path bytewise ascending under a documented UTF-8 ordering;
3. byte offset ascending;
4. byte end ascending;
5. raw token bytewise ascending;
6. occurrence ID ascending.

Candidate target lists must be sorted by stable registry document key. Sets must never rely on PHP hash iteration order.

Canonical JSON output must:
- use UTF-8;
- use a fixed newline policy;
- use a fixed key ordering;
- use stable array ordering;
- avoid floating-point values where integers or strings suffice;
- include schema version and parser version;
- include a trailing newline;
- encode nullable values consistently.

The build manifest must contain SHA-256 hashes for each generated artifact. A repeated run on the same snapshot, configuration, parser and registry version must produce byte-identical output.

## 12. SQL persistence model

The following is a logical schema contract. Physical table names and index choices may be adjusted only while preserving the constraints and semantics.

### 12.1. `repository_snapshots`

- `snapshot_id` primary key;
- `repository_full_name`;
- `commit_sha`;
- `tree_sha`;
- `scanner_version`;
- `scanner_config_sha256`;
- `created_at_utc`;
- `status`.

Unique constraint: `repository_full_name + commit_sha + tree_sha + scanner_version + scanner_config_sha256`.

### 12.2. `snapshot_files`

- `snapshot_file_id` primary key;
- `snapshot_id` foreign key;
- `repository_path`;
- `blob_sha`;
- `byte_length`;
- `encoding`;
- `scan_status`;
- `exclusion_reason`.

Unique constraint: `snapshot_id + repository_path`.

### 12.3. `identity_documents`

- `document_key` primary key — stable registry key independent of the legacy AL number;
- `canonical_id`, nullable while unresolved;
- `namespace`;
- `repository_path`;
- `title`;
- `functional_owner`;
- `status`;
- `identity_resolution_status`;
- `source_blob_sha`;
- `first_seen_snapshot_id`;
- `last_verified_snapshot_id`;
- `supersedes_document_key`, nullable;
- `created_at_utc`;
- `updated_at_utc`.

A canonical ID must not be globally unique during the unresolved migration phase because the purpose of the registry is to represent collisions. Instead, use a non-unique lookup index and a separate accepted-identity constraint once migration policy is approved.

### 12.4. `identity_aliases`

- `alias_id` primary key;
- `document_key` foreign key;
- `raw_alias`;
- `namespace`;
- `alias_status`;
- `valid_from_snapshot_id`;
- `valid_to_snapshot_id`, nullable;
- `review_record_id`, nullable.

No alias is authoritative without a review record and a declared namespace.

### 12.5. `reference_occurrences`

- `occurrence_id` primary key;
- `snapshot_id` foreign key;
- `snapshot_file_id` foreign key;
- `source_blob_sha`;
- `byte_offset_start`;
- `byte_offset_end_exclusive`;
- `line_start`;
- `column_start`;
- `line_end`;
- `column_end`;
- `raw_token`;
- `token_class`;
- `grammar_rule_id`;
- `structural_context`;
- `context_excerpt`;
- `context_excerpt_sha256`;
- `parser_version`.

Unique constraint: `occurrence_id`. Add a lookup index on `snapshot_id + source_blob_sha + byte_offset_start`.

### 12.6. `reference_candidates`

- `candidate_id` primary key;
- `occurrence_id` foreign key;
- `candidate_document_key` foreign key;
- `candidate_namespace`;
- `candidate_reason`;
- `candidate_rank` as a deterministic ordinal, not a probability;
- `candidate_status`.

A candidate rank must not be presented as confidence.

### 12.7. `reference_decisions`

- `decision_id` primary key;
- `occurrence_id` foreign key;
- `resolution_status`;
- `target_document_key`, nullable;
- `semantic_role`;
- `decision_method`;
- `evidence_locator`;
- `review_status`;
- `reviewer_id`, nullable;
- `reviewed_at_utc`, nullable;
- `registry_version`;
- `decision_version`.

Decisions are append-only. A changed decision creates a new decision version; historical decisions remain available.

### 12.8. `reference_edges`

- `edge_id` primary key;
- `snapshot_id` foreign key;
- `source_document_key` foreign key;
- `target_document_key` foreign key;
- `semantic_role`;
- `edge_status`;
- `derivation_policy_version`;
- `first_occurrence_id`;
- `edge_key_sha256`.

The edge table is a derived view or materialized result. The occurrence table remains the authoritative evidence store.

### 12.9. `validator_diagnostics`

- `diagnostic_id` primary key;
- `snapshot_id` foreign key;
- `source_path`;
- `occurrence_id`, nullable;
- `diagnostic_code`;
- `severity`;
- `message`;
- `evidence_json`;
- `validator_version`;
- `created_at_utc`.

### 12.10. `review_events`

- `review_event_id` primary key;
- `subject_type`;
- `subject_key`;
- `action`;
- `previous_state`;
- `new_state`;
- `rationale`;
- `reviewer_id`;
- `created_at_utc`;
- `evidence_snapshot_id`.

Review history is append-only. A later review may supersede an earlier decision but must not delete it.

## 13. PHP-oriented processing contract

The first implementation should use small procedural functions with explicit inputs and outputs. It must not require a large framework, GPU, hosted LLM or network call during graph construction.

Illustrative function boundaries:

```php
function buildRepositorySnapshot(array $repositoryState, array $config): array;

function inventorySnapshotFiles(array $snapshot, array $treeEntries, array $policy): array;

function decodeSourceBytes(string $bytes, array $encodingPolicy): array;

function tokenizeIdentifierOccurrences(
    string $source,
    string $path,
    string $blobSha,
    string $parserVersion,
    array $grammar
): array;

function extractStructuralDeclarations(
    string $source,
    array $occurrences,
    array $formatRules
): array;

function generateReferenceCandidates(
    array $occurrence,
    array $sourceDocumentContext,
    array $identityRegistry,
    array $namespacePolicy
): array;

function classifyReferenceOccurrence(
    array $occurrence,
    array $structuralContext,
    array $classificationRules
): array;

function resolveReferenceOccurrence(
    array $occurrence,
    array $candidates,
    array $reviewedDecisions,
    array $resolutionPolicy
): array;

function buildOccurrenceGraph(
    array $snapshot,
    array $occurrences,
    array $declarations,
    array $decisions
): array;

function deriveDependencyGraph(
    array $occurrenceGraph,
    array $acceptedEdgePolicy
): array;

function validateReferenceGraph(
    array $snapshot,
    array $identityRegistry,
    array $occurrenceGraph,
    array $dependencyGraph
): array;

function serializeDeterministicArtifact(array $artifact, array $schema): string;
```

These signatures define conceptual boundaries, not completed code. Implementations must include strict type checks, explicit error returns, and deterministic ordering.

### 13.1. Error handling

Functions must not silently return an empty array after an error. Each operation must return either:
- a successful result with an explicit status; or
- a structured error containing a stable error code, stage, source locator, and diagnostic message.

A partial result must be marked partial and must list all omitted inputs.

### 13.2. No hidden mutation

Parser, resolver and validator functions are read-only with respect to repository source files. They may write generated artifacts to a designated audit output location or database transaction, but must not modify source documents.

## 14. Validator invariants

The validator must check at least the following invariants.

### 14.1. Snapshot invariants

- Every scanned file belongs to the declared tree snapshot.
- Every occurrence's source blob SHA matches its snapshot file record.
- No occurrence references an absent snapshot file.
- Every excluded or failed file has an explicit status and reason.
- A scan cannot be marked complete if any required file is uninspected or failed.

### 14.2. Lexical invariants

- Every occurrence has a non-empty raw token.
- Byte offsets are valid and end-exclusive.
- The raw token equals the exact source byte slice after the declared decoding/offset mapping policy.
- Line and column coordinates point to the same token.
- No unintended overlapping token spans exist.
- Every occurrence has a known grammar rule and parser version.

### 14.3. Identity invariants

- A document key is stable across filename changes.
- A canonical ID collision remains representable.
- A compact ID is not auto-expanded without namespace evidence.
- A subordinate ID has a parent-document candidate and cannot silently become an independent top-level document.
- An alias has a target, namespace and review state.
- A supersession relation cannot be inferred solely from chronology or title similarity.

### 14.4. Resolution invariants

- `RESOLVED` requires exactly one accepted target.
- `AMBIGUOUS` must retain at least two viable candidates or a documented collision reason.
- `UNRESOLVED` must not carry a falsely accepted target.
- `EXTERNAL` must include an external locator or explicit external identity key.
- `DEPRECATED_ALIAS` must resolve through a recorded alias decision.
- `RANGE_UNEXPANDED` must preserve the original expression and source span.
- No unresolved or ambiguous occurrence may generate an accepted dependency edge.

### 14.5. Graph invariants

- Every dependency edge must be traceable to one or more accepted occurrences or an explicit reviewed structural relation.
- Every edge has source and target document keys.
- Self-reference occurrences are preserved and separately classified.
- Duplicate occurrences do not create accidental duplicate logical edges.
- Removing an edge from a derived graph must not delete occurrence evidence.
- The graph must be reproducible from snapshot, registry, decisions and policy versions.

### 14.6. Determinism invariants

- Same input snapshot and configuration produce byte-identical outputs.
- Ordering is independent of database row order and hash-map iteration.
- Every generated artifact has a content hash.
- Parser or policy changes invalidate affected derived artifacts.
- A nondeterministic field such as wall-clock time is kept in the manifest and excluded from the deterministic content hash, or normalized under a documented rule.

## 15. Diagnostic catalogue

The initial validator should define stable diagnostic codes:

| Code | Severity | Meaning |
|---|---|---|
| `IDV-SNAP-001` | ERROR | Snapshot commit/tree mismatch |
| `IDV-SNAP-002` | ERROR | Required file was not inspected |
| `IDV-SNAP-003` | WARNING | File excluded by declared policy |
| `IDV-LEX-001` | ERROR | Invalid source encoding or decoding failure |
| `IDV-LEX-002` | ERROR | Occurrence byte span does not match raw token |
| `IDV-LEX-003` | WARNING | Noncanonical case or punctuation candidate |
| `IDV-LEX-004` | ERROR | Unintended overlapping token spans |
| `IDV-STR-001` | WARNING | Multiple primary ID declarations in one document |
| `IDV-STR-002` | WARNING | Filename ID differs from declared ID |
| `IDV-STR-003` | WARNING | Subordinate ID has no parent declaration candidate |
| `IDV-ID-001` | ERROR | Duplicate accepted canonical identity |
| `IDV-ID-002` | WARNING | Canonical ID collision unresolved |
| `IDV-ID-003` | WARNING | Compact ID namespace is not established |
| `IDV-ID-004` | ERROR | Alias has no valid target or namespace |
| `IDV-ID-005` | ERROR | Supersession cycle detected |
| `IDV-REF-001` | WARNING | Reference target unresolved |
| `IDV-REF-002` | WARNING | Reference has multiple candidate targets |
| `IDV-REF-003` | ERROR | Accepted decision points to nonexistent document key |
| `IDV-REF-004` | WARNING | Range expression not expanded |
| `IDV-REF-005` | INFO | Self-reference occurrence preserved |
| `IDV-REF-006` | WARNING | Mention has no semantic role classification |
| `IDV-GRAPH-001` | ERROR | Dependency edge has no supporting evidence |
| `IDV-GRAPH-002` | ERROR | Dependency edge has ambiguous target |
| `IDV-GRAPH-003` | WARNING | Multiple occurrences collapse to one logical edge |
| `IDV-DET-001` | ERROR | Non-deterministic output detected |
| `IDV-DET-002` | ERROR | Artifact hash mismatch |
| `IDV-MIG-001` | ERROR | Migration proposed with unresolved incoming references |
| `IDV-MIG-002` | ERROR | Migration lacks rollback mapping |

Severity is normative for the initial validator. Implementations may add codes but must not silently repurpose an existing code.

## 16. Incremental processing and invalidation

Incremental scanning is allowed only if its cache keys include all inputs that affect the result.

At minimum:
- source blob SHA;
- repository path;
- parser version;
- grammar version;
- structural extraction rules version;
- namespace policy version;
- identity registry version;
- semantic classification policy version.

If a file's blob SHA is unchanged and all relevant parser and policy versions are unchanged, its lexical occurrences may be reused. If the registry changes, lexical extraction need not be repeated, but candidate generation, resolution and dependency graph derivation must be invalidated as appropriate.

A rename changes repository path even if the blob content remains identical. The system must preserve the prior path-to-document history and update path provenance without changing the stable document key.

A changed parser version requires reprocessing all source files within its declared compatibility scope. A grammar change must never reuse stale tokenization output.

## 17. Test specification

No implementation test is claimed by this document. The following tests are required before the validator can be used to approve migration.

### 17.1. Lexical unit fixtures

Each fixture must include source text, expected raw tokens, token classes, byte spans, line/column coordinates and expected diagnostics.

Required positive cases:
- canonical token in a heading;
- canonical token in a metadata field;
- compact token in prose;
- subordinate token A01;
- subordinate token A40;
- multiple tokens on one line;
- tokens across different line endings;
- token in PHP string;
- token in PHP comment;
- token in JSON string;
- token in YAML value;
- token in Markdown table;
- token in fenced code block;
- token in inline code;
- token in a URL path or fragment, classified separately.

Required negative cases:
- identifier embedded in a longer alphanumeric word;
- incomplete prefix `AL-AR04-`;
- wrong digit count;
- unsupported subordinate suffix;
- accidental whitespace inside token;
- punctuation that resembles a hyphen but is not accepted by grammar;
- binary file;
- invalid UTF-8 input;
- Git LFS pointer.

### 17.2. Structural fixtures

- one primary ID declaration;
- duplicate primary declarations in one file;
- filename prefix differs from declared ID;
- two files declare the same ID;
- same title with different IDs;
- same ID with different titles;
- explicit alias;
- deprecated alias;
- explicit supersession;
- supersession cycle;
- subordinate ID without parent;
- subordinate ID repeated in a different parent document.

### 17.3. Namespace fixtures

- compact token in a document with explicit namespace;
- compact token in a document with no namespace;
- compact token where multiple target documents claim the number;
- canonical token where duplicate document declarations exist;
- compact token in an example or quotation;
- alias with a conflicting namespace;
- source document that references its own compact ID.

### 17.4. Range fixtures

- inclusive canonical range;
- compact range;
- range with spaces;
- range with en dash;
- range with em dash;
- descending range;
- range crossing a missing number;
- range whose endpoints have different namespaces;
- prose range that is not intended as a dependency list.

### 17.5. Graph fixtures

- one occurrence resolves to one target;
- multiple occurrences resolve to one logical edge;
- one occurrence has two candidate targets;
- one occurrence remains unresolved;
- self-reference is preserved;
- explanatory mention does not create dependency edge;
- contract reference creates edge only under accepted policy;
- dependency edge without evidence fails validation;
- edge removal does not remove occurrence evidence.

### 17.6. Property tests

The implementation must include property tests for:
- deterministic token extraction under repeated execution;
- byte-span correctness;
- stable ordering under shuffled file input;
- stable output under shuffled registry input;
- idempotent graph derivation;
- no accepted edge from ambiguous or unresolved occurrences;
- no loss of raw occurrences during semantic deduplication;
- correct invalidation after blob SHA change;
- correct invalidation after grammar version change;
- unchanged lexical results after registry-only changes;
- correct treatment of Unicode code points and UTF-8 byte offsets.

### 17.7. Regression corpus from current repository

The current collision evidence must be converted into regression fixtures, including:
- AL-AR04-078 duplicate-title pair;
- AL-AR04-079 planning/value-governance pair;
- AL-AR04-080 precautionary decision/action-control pair;
- AL-AR04-081 long-horizon stewardship/outcome-integration pair;
- AL-AR04-113 state-estimation/situation-awareness pair;
- AL-AR04-200 teaching/simulation pair;
- AL-AR04-214 counterfactual simulation/learning-trajectory pair;
- AL-AR04-215 causal mediation/physical-law ontology/self-regulated learning set;
- AL-AR04-216 causal emergence/retrieval-practice pair;
- AL-AR04-217 mechanism-change/knowledge-map pair;
- AL-AR04-218 repeated self-reference case;
- AL-AR04-219 attention/learner mathematical modelling pair;
- AL-AR04-220 metacognition/learner systems-thinking pair;
- AL-AR04-221 self-model/learner agent-based modelling pair;
- AL-AR04-222 executive-control/statistical reasoning pair;
- AL-AR04-223 sensorimotor/information-literacy pair;
- AL-AR04-230 nonstationary causal learning/learner-strategy evaluation pair;
- AL-AR04-234 curiosity-driven discovery/early degradation detection pair.

Each fixture must preserve exact source blob SHA and relevant excerpt coordinates. If a source document changes, the fixture must be intentionally refreshed and reviewed rather than silently overwritten.

## 18. Migration impact report

Before any identifier migration, the validator must generate a dry-run report containing:

- current document key;
- current path;
- current declared ID;
- proposed canonical ID, if any;
- proposed aliases;
- all source occurrences that refer to the current identity;
- all unresolved and ambiguous occurrences;
- all incoming dependency edges;
- all outgoing dependency edges;
- subordinate identifiers and parent mappings;
- source-code and test references;
- catalogue and workflow references;
- affected links and generated indexes;
- migration blockers;
- rollback mapping;
- evidence and review references.

The report must include counts but must not substitute counts for occurrence-level evidence.

### 18.1. Migration gate

A migration may be proposed for review only when:
- the snapshot is complete;
- all relevant files are scanned;
- all incoming references are indexed;
- every occurrence has a resolution state;
- all ambiguity affecting the target identity is resolved or explicitly excluded with rationale;
- subordinate identifiers have preserved parent mappings;
- a reviewer approves the mapping;
- a dedicated branch exists;
- tests and CI are run on that branch;
- a rollback plan is recorded.

A migration must not proceed merely because the number of unresolved references is small. One unresolved high-impact contract reference is sufficient to block migration of the affected identity.

### 18.2. Rollback

Every changed path and token must have a reversible mapping to its previous value. The migration commit must be isolated from unrelated algorithm edits. Rollback must restore the exact previous identifiers and references without deleting the audit history.

## 19. Security and integrity

- Treat repository text as untrusted data; do not execute extracted content.
- Never evaluate PHP, JavaScript, shell or other source files during static parsing.
- Do not follow external URLs during the authoritative offline validation pass.
- Avoid path traversal when writing generated artifacts.
- Bound maximum file size, line length, token count and context excerpt length; record when a bound is reached.
- Reject malformed serialized registry input.
- Use prepared SQL statements.
- Keep review credentials and private tokens outside generated artifacts.
- Hash source evidence and generated output.
- Never permit a parser result to authorize runtime actions.

## 20. Operational completion states

The pipeline must distinguish:
- `NOT_STARTED`;
- `SNAPSHOT_CREATED`;
- `INVENTORY_PARTIAL`;
- `INVENTORY_COMPLETE`;
- `LEXICAL_SCAN_PARTIAL`;
- `LEXICAL_SCAN_COMPLETE`;
- `STRUCTURAL_EXTRACTION_COMPLETE`;
- `CANDIDATE_GENERATION_COMPLETE`;
- `RESOLUTION_PARTIAL`;
- `RESOLUTION_REVIEWED`;
- `VALIDATION_FAILED`;
- `VALIDATION_PASSED`;
- `MIGRATION_DRY_RUN_COMPLETE`;
- `MIGRATION_APPROVED`;
- `MIGRATION_APPLIED`;
- `MIGRATION_ROLLED_BACK`.

A stage may be marked complete only if its declared input coverage and error policy are satisfied. Partial completion must never be labelled complete.

## 21. Acceptance criteria for implementation

The implementation is ready for controlled repository use only when all of the following are true:

1. It scans the complete declared file inventory from one immutable tree snapshot.
2. It preserves exact raw occurrences and coordinates.
3. It recognizes canonical, compact and subordinate tokens without unsafe normalization.
4. It distinguishes declarations from mentions.
5. It retains all namespace candidates and ambiguity.
6. It builds separate occurrence and dependency graph views.
7. It passes the complete fixture suite.
8. It passes determinism and property tests.
9. It produces stable machine-readable artifacts and hashes.
10. It produces actionable diagnostics with stable codes.
11. It supports a read-only dry-run migration report.
12. It does not mutate repository source files during scan, parse or validation.
13. It records exact versions and provenance for every result.
14. It documents every unsupported file or parsing failure.
15. A second independent run reproduces identical deterministic artifacts for the same inputs.

## 22. Current repository evidence and implementation status

The following audit artifacts currently provide source evidence:

- `docs/architecture/00AR-04_AL-AR04_IDENTIFIER_REGISTRY_AUDIT_2026-12-18.md`
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_REGISTRY_DRAFT_2026-12-18.json`
- `docs/architecture/00AR-04_AL-AR04_REFERENCE_GRAPH_PARTIAL_EVIDENCE_2026-12-18.md`
- `docs/architecture/00AR-04_AL-AR04_REFERENCE_GRAPH_SECOND_EVIDENCE_BATCH_2026-12-18.md`

The current audit evidence establishes that:
- the initial tree inventory contained 735 files and 243 AL-AR04-family paths;
- 20 filename-prefix groups had more than one file;
- selected collision groups have been read in full and their raw identifier neighborhoods recorded;
- compact and canonical forms coexist;
- several groups contain different functional responsibilities under one numeric prefix;
- some documents contain subordinate A01–A40 identifiers;
- raw occurrence counts cannot be interpreted as unique graph edges.

The current evidence does **not** establish:
- a complete repository-wide occurrence index;
- a complete incoming-reference graph;
- final canonical identity assignments;
- an approved compact namespace policy;
- a complete implementation of this specification;
- passing automated tests;
- passing CI;
- permission to rename or rewrite any document.

## 23. Immediate next implementation sequence

1. Add parser grammar and fixture files without changing current algorithm documents.
2. Implement a read-only PHP lexical scanner.
3. Test byte offsets, Unicode coordinates, token boundaries and overlapping grammar rules.
4. Implement structural declaration extraction.
5. Build the identity registry loader with collision-preserving semantics.
6. Implement candidate generation without auto-resolution.
7. Add occurrence-level review decisions.
8. Derive dependency edges only from accepted evidence.
9. Implement deterministic serialization and artifact hashing.
10. Run the full repository snapshot scan and publish coverage statistics.
11. Review all unresolved and ambiguous references.
12. Produce a migration impact report only after the incoming-reference index is complete.

**Final normative rule:** until the implementation meets the acceptance criteria, this document is a specification, not evidence that a working parser or validator exists. No automatic migration is authorized. AL-AR04-238 remains blocked until its required identifiers, dependencies and interfaces are resolved without ambiguity.


## 20. Implementation evidence ledger — 2026-12-18

This section records the implementation state observed in the repository. It does not upgrade the entire specification to an implemented or validated system.

### 20.1 Implemented PHP components

| Component | Repository path | Current responsibility | Evidence boundary |
|---|---|---|---|
| Identifier lexer | `AGI_php/src/Identity/IdentifierLexer.php` | Deterministic lexical extraction of supported identifier tokens and source coordinates | Does not classify semantic reference meaning |
| Document identity extractor | `AGI_php/src/Identity/DocumentIdentityExtractor.php` | Separates title/metadata declarations, body mentions and filename candidates | Does not choose canonical identity |
| Identity candidate registry | `AGI_php/src/Identity/IdentityCandidateRegistry.php` | Groups exact raw declared tokens while preserving document-version collisions | Does not equate namespaces or infer supersession |
| Identity review engine | `AGI_php/src/Identity/IdentityReviewEngine.php` | Produces deterministic review cases from candidate evidence | Does not decide cases or mutate source documents |

### 20.2 Test entry points

- `AGI_php/tests/identity_lexer.php`
- `AGI_php/tests/document_identity_extractor.php`
- `AGI_php/tests/identity_candidate_registry.php`
- `AGI_php/tests/identity_review_engine.php`

The four focused test commands are registered as separate steps in `.github/workflows/validate.yml`. The observed run `50357234276` reported success for the main deterministic PHP suite and all four identity-focused test steps. The documentation validator and later C++ steps were still pending when this ledger was recorded; therefore this is not a claim that the complete workflow passed.

### 20.3 Not yet implemented or proven

The following parts of the normative pipeline remain open:

1. Full Markdown/source-format parser with fenced-code, inline-code, escaped-token and link-context classification.
2. Repository-wide declaration and reference occurrence inventory.
3. Semantic classification of every occurrence into declaration, header relation, contract reference, procedural reference, explanatory mention, or unclassified occurrence.
4. Incoming-reference index and reverse dependency graph.
5. Canonical identity decision ledger with append-only review history.
6. Persistent SQL schema and transactional repository snapshot ingestion (the separate identity-decision ledger now has an initial SQLite-tested SQL store; repository-wide snapshot persistence remains unimplemented).
7. Migration proposal generator with complete pre/post reference impact analysis.
8. CI acceptance of the entire repository after all existing documentation errors are resolved.
9. Independent review of every unresolved collision and namespace candidate.

### 20.4 Safety gate

The current PHP modules provide evidence extraction and review-case generation only. They do not authorize any identifier rename, file move, alias declaration, supersession decision, or source rewrite.

AL-AR04-238 remains blocked until the identity and reference evidence is complete, the unresolved cases have reviewed dispositions, and migration impact can be reproduced from pinned source blob SHAs.



### 20.5 Follow-up CI observation

A later inspection of workflow run `50357234276` showed successful conclusions for all substantive validation and build steps:

- Composer autoload and lineage validation;
- main deterministic PHP suite;
- identifier lexer fixtures;
- document identity extractor tests;
- identity candidate registry tests;
- identity review engine tests;
- repository documentation structural validator;
- CMake configuration;
- C++ target build;
- C++ integration fixture.

At the time of this follow-up observation, the job had not yet reported a terminal overall conclusion because the machine-readable report upload and post-job steps were still pending. Therefore the evidence supports successful completion of the listed steps, not a claim that the complete workflow run had already finalized successfully.


## 20.6 Human decision ledger and end-to-end governance fixture

The identity pipeline now includes an append-only decision ledger:

- `AGI_php/src/Identity/IdentityDecisionLedger.php`;
- `AGI_php/tests/identity_decision_ledger.php`;
- `AGI_php/tests/identity_governance_pipeline.php`;
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_DECISION_LEDGER_CONTRACT.md`.

The decision ledger validates its input chain before appending, pins each decision to a deterministic digest of the review-case evidence, retains repository source paths and blob SHA-256 values, requires a reviewer identity and rationale, and uses explicit per-case supersession links for later decisions.

The focused decision-ledger test step and end-to-end governance test step were observed as successful in workflow run `50358101538`. At the time this note was written, the documentation validator and subsequent C++ build/integration steps in that run had not yet reported terminal conclusions. This observation is deliberately scoped to the two successful test steps and is not a claim that the full workflow passed.

The in-memory domain ledger is now paired with a separate SQL persistence adapter. SQLite schema installation, append, reload, stale-head rejection, and tamper detection have focused test coverage; those SQLite test steps passed in workflow run `50359474696`. MySQL/MariaDB locking has an implementation branch but has not yet been demonstrated by an integration test. Reviewer authentication, signed records, external head anchoring and immutable replicated storage remain unimplemented.


## 20.7 SQL persistence increment for the human decision ledger

The repository now contains the first SQL persistence adapter for the identity decision ledger:

- `AGI_php/src/Identity/IdentityDecisionLedgerSqlStore.php`;
- `AGI_php/tests/identity_decision_ledger_sql_store.php`;
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_DECISION_LEDGER_SQL_STORE_SPEC.md`.

The adapter separates domain decisions from persistence. `IdentityDecisionLedger` remains responsible for decision vocabulary, canonical record construction, hash computation, and full chain validation. `IdentityDecisionLedgerSqlStore` persists validated records and serializes writers.

The SQLite path uses `BEGIN IMMEDIATE` before reading the authoritative head. The MySQL/MariaDB path uses a row lock with `SELECT ... FOR UPDATE`. Both paths compare the caller's expected head, compare the complete persisted prefix, insert exactly one new record, and conditionally update the head metadata within one transaction.

The focused SQLite persistence test covers:
1. schema installation;
2. empty ledger creation;
3. duplicate creation rejection;
4. append of a validated decision;
5. reload through a new PDO connection and store object;
6. preservation of evidence references;
7. stale expected-head rejection;
8. explicit supersession and retention of both decisions;
9. reload and domain validation of the two-record chain;
10. detection of out-of-band record payload tampering.

All PHP identity steps, including the SQLite persistence test and end-to-end governance fixture, were observed as successful in workflow run `50359474696`. The documentation structural validator was still running when this evidence entry was prepared, and C++ configure/build/integration steps had not yet started. No full-workflow success is claimed here.

The first adapter increment does not yet prove MySQL/MariaDB behavior, multi-process SQLite contention, rollback under injected database failures, authenticated reviewer identity, cryptographic signatures, external head anchoring, or verified backup/restore. Those remain explicit follow-up work.

## 20.8 Independent identity-ledger integrity inspection

A read-only integrity monitor has been added as a distinct layer above the SQL persistence adapter:

- `AGI_php/src/Identity/IdentityLedgerIntegrityMonitor.php`;
- `AGI_php/tests/identity_decision_ledger_sql_store.php`;
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_LEDGER_INTEGRITY_MONITOR_CONTRACT.md`.

The monitor separates local reconstruction validity from comparison with an externally retained checkpoint. It can create a deterministic checkpoint payload from a successfully loaded ledger, validate the checkpoint payload digest, and compare the stored record count and head hash against the checkpoint.

The monitor does not create identity decisions, authenticate reviewers, repair ledgers, or claim checkpoint authenticity. Its report explicitly marks checkpoint authenticity as unverified. A digest stored beside a checkpoint is not a signature; the checkpoint must be retained outside the database failure domain, and a future signed envelope/key-management specification is required for publisher authentication.

The SQLite persistence test now additionally covers:
- failure injected between record insertion and head metadata update, proving rollback leaves both unchanged;
- bounded write-lock contention between two independent PDO connections and the dedicated `IDV-SQL-018` diagnostic;
- successful local integrity inspection;
- deterministic checkpoint creation;
- matching checkpoint verification;
- rejection of a digest-valid checkpoint with a divergent head;
- rejection of a checkpoint payload whose digest no longer matches.

These are executable test additions, not yet CI evidence for the newest monitor commits. The two-connection lock test is not a multi-process race test. MySQL/MariaDB integration, signed checkpoints, independent timestamping, backup/restore drills, and database-enforced immutable rows remain unverified or unimplemented.
