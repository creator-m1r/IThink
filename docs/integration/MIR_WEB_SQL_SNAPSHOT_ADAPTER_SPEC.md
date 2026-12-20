# MIR Web SQL snapshot adapter — normative specification

**Status:** PARTIAL IMPLEMENTATION — statement lexer, INSERT/REPLACE parser, CREATE TABLE schema-reference parser, narrow UPDATE operation parser, SQL row/operation candidate factories, temporal event envelope factory and Git blob verifier committed; temporal ordering, evidence-gap/conflict analysis, bounded state-hypothesis generation and provenance-bound temporal hypothesis comparison implemented as pure candidates; full state reconstruction, automatic comparison-history writes, general Memory Core wiring and event/state persistence not implemented; a separate explicit SQLite comparison-history repository is specified and implemented  
**Date:** 2026-12-20  
**Target:** `creator-m1r/IThink` PHP 8.1+ / SQLite Memory Core  
**Source:** selected immutable SQL snapshots from `creator-m1r/mir_web`  
**Related:** `AGI_php/knowledge/mir_web/README.md`, `MANIFEST.json`, `SOURCE_INVENTORY.json`, `RIGHTS.md`, `MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md`

## 1. Purpose

Define a deterministic, auditable adapter that reads source SQL snapshots as **data-bearing text artifacts** and converts supported statements into reviewable IThink memory candidates.

The adapter must never execute source SQL, create Rita tables in the IThink database, or bypass IThink's existing admission and evidence rules.

The goal is to preserve the semantic material contained in Rita's knowledge files while translating it into IThink's own record model. A source snapshot remains immutable and separately addressable even after one or more of its statements have been parsed.

## 2. Architectural position

The adapter belongs under:

- `AGI_php/src/Integration/MirWeb/` — parser, source reader, row normalizer and candidate importer;
- `AGI_php/knowledge/mir_web/source/` — immutable source snapshots only;
- `AGI_php/knowledge/mir_web/MANIFEST.json` — exact source/target provenance;
- `AGI_php/knowledge/mir_web/SOURCE_INVENTORY.json` — source-tree inventory;
- `AGI_php/tests/` — deterministic fixtures and regression tests.

The adapter is an integration boundary. It is not a second Memory Core, a second world graph, or an alternate source of truth.

IThink's SQL Memory Core remains the only persistent memory authority. PHP contains parsing and validation procedures; knowledge rows, source material and candidate payloads remain data.

## 3. Absolute prohibitions

The implementation MUST NOT:

1. pass source SQL to `PDO::exec()`, `PDO::query()`, `PDO::prepare()`, a shell, a database CLI, or any SQL execution engine;
2. create, alter, drop, attach, detach, or populate `rita_*` tables in IThink;
3. execute comments, directives, pragmas, triggers, stored procedures, transaction statements or unknown SQL;
4. infer that a parsed row is true merely because it exists in a source file;
5. promote an imported candidate to confirmed/verified/active automatically;
6. discard unknown columns, unrecognized values, duplicate rows, conflicting assertions or unsupported syntax silently;
7. merge two entity identities solely because labels, aliases or normalized text match;
8. use source row order as semantic priority unless the source explicitly declares an order field;
9. import machine-specific memory, conversations, user records, runtime databases, credentials or secrets;
10. import OpenCorpora-derived dictionaries or other third-party corpora before the license and attribution gate is satisfied.

The only database writes permitted are through the existing IThink Memory Core repository methods after a complete candidate envelope has been validated.

## 4. Input contract

A source artifact descriptor contains:

- source repository identifier;
- immutable source commit/ref;
- source-relative path;
- source Git blob SHA;
- exact source bytes or UTF-8 text;
- declared media type;
- source inventory entry, when available;
- license/rights classification;
- optional human-readable description.

The adapter must verify the bytes against the declared Git blob SHA before parsing. A mismatch is a hard failure. A source path is not a content identity.

A parser invocation is deterministic for the same exact byte sequence and parser version. Runtime time, locale, filesystem traversal order and random values must not affect its output.

## 5. Lexical analysis

SQL cannot safely be split into statements by a simple semicolon regular expression. The lexer must scan the source character by character and track:

- normal SQL text;
- single-quoted strings;
- double-quoted identifiers/strings where supported by the source dialect;
- backtick-quoted identifiers;
- doubled quote escapes;
- backslash escapes only when the source dialect contract declares them;
- line comments;
- block comments.

A semicolon terminates a statement only in normal state. End-of-file while inside a quote or block comment produces a structured parse error and no partial import for that statement.

Every token retains its original byte start/end offsets. Line and column are derived from the exact source bytes using a documented newline policy. The original statement slice is retained byte-for-byte.

The lexer does not normalize or rewrite source text.

## 6. Supported statement grammar

The first implementation supports only a narrow, explicitly versioned grammar:

### 6.1 Data statements

- `INSERT INTO table (column, ... ) VALUES (...), (...)`
- `REPLACE INTO table (column, ... ) VALUES (...), (...)`
- `UPDATE table SET column=value [, ...] WHERE simple_predicate`

The current UPDATE parser accepts scalar string/numeric/NULL assignments and predicates composed only of equality or `IS [NOT] NULL` terms joined by `AND`. It rejects `OR`, comparisons other than equality, functions, arithmetic, subqueries, joins, ORDER/LIMIT, and UPDATE without WHERE. The parser emits a structural operation candidate with unknown pre-state and uncomputed post-state; it does not evaluate the predicate or apply assignments.

The parser may support an omitted column list only when a separately reviewed source schema provides the exact column order and version. Otherwise the statement remains unsupported.

### 6.2 Schema statements

- `CREATE TABLE [IF NOT EXISTS] table (...)` may be parsed into a **schema reference descriptor** only.
- Schema descriptors are never executed and never create IThink tables.
- Schema references must include the source file and statement locator and are not knowledge facts.

### 6.3 Unsupported statements

All other statements are represented as `UNSUPPORTED_STATEMENT` with their exact source span and content hash. No attempt is made to execute, partially apply or guess their meaning.

The initial parser must not support `DELETE`, `DROP`, `ALTER`, `TRUNCATE`, `PRAGMA`, `ATTACH`, `DETACH`, triggers, routines, `LOAD DATA`, transaction control, or arbitrary expressions in value positions.

## 7. Value model

The parser preserves both lexical and decoded representations.

Supported scalar values:

- SQL string literal → decoded UTF-8 string plus original token;
- integer literal → exact decimal text plus integer value only if lossless and in range;
- decimal literal → exact decimal text; do not silently cast to binary floating point;
- `NULL` → explicit null;
- `TRUE`/`FALSE` only if the source dialect and target mapping explicitly define them.

Expressions, function calls, subqueries, variables, hexadecimal/binary literals and unknown tokens remain opaque and make the row ineligible for automatic candidate conversion.

A missing column and an explicit SQL `NULL` are different states and must remain different in the parsed representation.

## 8. Row and statement provenance

Each parsed statement records:

- source repository and commit;
- source path and source blob SHA;
- statement ordinal;
- byte start/end;
- start/end line and column;
- original statement text SHA-256;
- statement kind and target table;
- parser version;
- parse status and diagnostics.

Each row records:

- statement provenance;
- row ordinal within the statement;
- exact original value tokens;
- decoded typed values;
- canonical value representation;
- row content SHA-256;
- conversion status.

The source span must make it possible to open the original source file and locate the exact statement without relying on a transformed copy.

## 9. Candidate envelope

A successfully parsed row is not an entity or a confirmed fact. It is an import candidate.

Required envelope fields:

- `format = mir-web-sql-row-candidate/1`;
- `origin_repository`;
- `origin_commit`;
- `source_path`;
- `source_blob_sha`;
- `statement_ordinal`;
- `row_ordinal`;
- `source_span`;
- `statement_kind`;
- `source_table`;
- `source_columns`;
- `source_values`;
- `decoded_values`;
- `canonical_row_hash`;
- `parser_version`;
- `rights_classification`;
- `admission_status = CANDIDATE`;
- `execution_status = NOT_EXECUTABLE`;
- `review_required = true`.

Unknown columns and unsupported value types remain in the envelope. They must not be dropped to make a row fit an existing IThink projection.

## 10. Deterministic identity and idempotency

Candidate identity must include source identity and row identity, not only normalized content.

Recommended fingerprint input, in this exact order with unambiguous length-prefix encoding:

1. source repository;
2. source commit;
3. source path;
4. source blob SHA;
5. statement ordinal;
6. row ordinal;
7. canonical row hash;
8. parser version.

The fingerprint is SHA-256 over the canonical encoding. The IThink record identifier may use a stable prefix plus a fixed leading substring of that hash, provided the full fingerprint remains in the payload.

Re-importing the same artifact with the same parser version must return `UNCHANGED`. A changed source blob or parser version creates a distinct candidate identity. The adapter must never overwrite a prior candidate silently.

## 11. Mapping to IThink Memory Core

The first release writes only generic candidate records through `MemoryRepository`.

Suggested values:

- namespace: `mir_web_rita`;
- record type: `mir_web_sql_row_candidate`;
- lifecycle status: `candidate`;
- creator: `mir_web_sql_snapshot_adapter`;
- change reason: `source_preserving_sql_row_import`.

The payload contains the complete candidate envelope. No typed world-model projection is created in the first release.

A later, separately specified promotion procedure may map reviewed candidate rows into specialized record types. That promotion must create new versioned records or explicit reviewed revisions and preserve links to all contributing candidates and sources.

## 12. Schema and dependency handling

A source schema file and its seed data are separate artifacts. The adapter must maintain a dependency registry describing:

- which source schema defines each source table;
- the source schema blob SHA;
- the ordered column list;
- primary/unique keys when explicitly declared;
- the dialect assumptions;
- seed files that depend on the schema;
- unresolved or conflicting definitions.

A row with an unknown table or unresolved column order remains `SCHEMA_UNRESOLVED`. It is not discarded and is not guessed into a different table.

The registry is data (JSON or SQL metadata), not a set of hard-coded PHP arrays.

## 13. UPDATE semantics

An `UPDATE` statement is not equivalent to an independent INSERT row. It refers to prior state.

The first release must preserve UPDATE statements as operation candidates containing:

- table;
- assignment list;
- predicate AST;
- exact source span;
- referenced source schema version.

It must not apply UPDATE statements to imported row candidates, replay them against a reconstructed Rita database, or invent the pre-update row state.

A future state-reconstruction tool may process a complete, explicitly ordered source migration sequence in an isolated parser model. It must still never execute the SQL.

## 14. Error and quarantine states

At minimum:

- `SOURCE_HASH_MISMATCH`;
- `INVALID_UTF8`;
- `UNTERMINATED_STRING`;
- `UNTERMINATED_COMMENT`;
- `UNSUPPORTED_STATEMENT`;
- `UNSUPPORTED_EXPRESSION`;
- `SCHEMA_UNRESOLVED`;
- `COLUMN_VALUE_COUNT_MISMATCH`;
- `DUPLICATE_COLUMN`;
- `DUPLICATE_ROW`;
- `CONFLICTING_SOURCE_ROW`;
- `RIGHTS_REVIEW_REQUIRED`;
- `CANDIDATE_STORED`;
- `CANDIDATE_UNCHANGED`.

Errors must include source path and byte/line locator where available. Parsing one malformed statement must not corrupt offsets or silently shift later statement boundaries. The batch report must distinguish rejected, unsupported, quarantined and imported rows.

## 15. Rights and provenance gate

The source package is rights-restricted until the rightsholder's distribution permission is documented. The IThink MIT declaration does not automatically relicense MIR Web source material.

Third-party lexicons are a separate rights class. OpenCorpora-derived datasets require attribution and applicable ShareAlike obligations. A source inventory entry alone is not permission to copy or redistribute the content.

The adapter must refuse candidate storage for a source classified `RIGHTS_REVIEW_REQUIRED` unless the operator explicitly runs an authorized internal-only workflow. An internal-only classification must remain visible in the record and must not be represented as an open license.

## 16. Required tests

Tests must be deterministic and run locally without GitHub Actions.

### Lexer tests

- semicolon inside single-quoted text;
- doubled single quote;
- quoted identifier containing a semicolon;
- line and block comments containing semicolons;
- CRLF and LF line accounting;
- final statement without semicolon;
- unterminated string and comment;
- UTF-8 multibyte text with byte offsets.

### Parser tests

- one-row INSERT;
- multi-row INSERT;
- REPLACE with NULL and empty string;
- exact decimal preservation;
- schema CREATE parsed as reference only;
- UPDATE preserved as operation candidate;
- unsupported DELETE/DROP/PRAGMA never executed;
- unknown expression quarantined;
- column/value count mismatch rejected.

### Identity and storage tests

- identical artifact import is idempotent;
- changed source blob creates a new candidate;
- changed parser version creates a new candidate;
- source span and exact original statement hash survive round-trip;
- candidate status remains candidate;
- execution status remains NOT_EXECUTABLE;
- no Rita table is created;
- no active entity or relation is created;
- a failed batch leaves already stored candidates intact and reports exact partial progress.

### Manual validation

Run PHP lint and the new test file directly in the local checkout. Do not invoke GitHub Actions. Record the PHP version, SQLite version, command, exit code and test counts. Until execution occurs, validation remains `NOT_RUN`.

## 17. Implementation sequence

1. Build the immutable source descriptor and Git blob SHA verifier.
2. Build the statement lexer and span tracker.
3. Build the narrow scalar literal parser.
4. Add CREATE TABLE schema-reference parsing without execution.
5. Add INSERT/REPLACE row conversion.
6. Add UPDATE operation preservation.
7. Add deterministic candidate identity and idempotent storage.
8. Add dependency registry and rights gate.
9. Add fixture corpus from selected source snapshots.
10. Run local lint and tests; record exact results.
11. Only after manual review, define a separate semantic promotion specification.

No stage may skip source provenance, parser diagnostics, or candidate quarantine.

## 18. Current status

Implemented and committed:

- `AGI_php/src/Integration/MirWeb/SqlStatementLexer.php` — deterministic statement slicing with quote/comment awareness, byte offsets and line/column positions;
- `AGI_php/tests/mir_web_sql_statement_lexer.php` — local fixtures for comments, quoted semicolons, doubled quotes, backslash mode, CRLF, unterminated input and invalid UTF-8;
- `AGI_php/src/Integration/MirWeb/GitBlobShaVerifier.php` — computes and verifies the exact Git SHA-1 blob object identifier from content bytes;
- `AGI_php/tests/mir_web_git_blob_sha_verifier.php` — known-object, changed-content and mismatch fixtures;
- `AGI_php/src/Integration/MirWeb/SqlCreateTableParser.php` — passive `CREATE TABLE` schema-reference parser preserving ordered columns, raw type declarations, table constraints and uninterpreted table options;
- `AGI_php/tests/mir_web_sql_create_table_parser.php` — fixtures for quoted names, column order, type arguments, primary/unique/foreign keys, opaque CHECK expressions, malformed definitions and the checked-in source schema corpus;
- `AGI_php/src/Integration/MirWeb/SqlSchemaDependencyRegistry.php` — resolves parsed data statements only through explicit, data-driven schema dependency declarations; never guesses from filenames;
- `AGI_php/tests/mir_web_sql_schema_dependency_registry.php` — fixtures for resolved, unresolved, missing, ambiguous and column-mismatch cases;
- `AGI_php/src/Integration/MirWeb/SqlUpdateStatementParser.php` — passive parser for scalar UPDATE assignments and a restricted predicate AST; never applies the operation;
- `AGI_php/tests/mir_web_sql_update_parser.php` — fixtures for assignment order, exact decimal literals, NULL, AND/equality/IS NULL, duplicate assignments and rejected expressions/OR;
- `AGI_php/src/Integration/MirWeb/SqlOperationCandidateFactory.php` — creates deterministic, provenance-bound operation envelopes without applying or replaying changes;
- `AGI_php/tests/mir_web_sql_operation_candidate_factory.php` — fixtures for stable identity, source/parser version differentiation, rights classification and unknown state preservation;
- `AGI_php/src/Integration/MirWeb/SqlInsertStatementParser.php` — strict `INSERT`/`REPLACE ... VALUES` parser for string, integer, decimal and `NULL` literals; multi-row statements and qualified table names are retained;
- `AGI_php/tests/mir_web_sql_insert_parser.php` — fixtures for multi-row inserts, quoted identifiers, exact decimal text, NULL vs empty string, unsupported expressions and column/value count mismatch;
- `AGI_php/src/Integration/MirWeb/SqlRowCandidateFactory.php` — deterministic, length-prefixed SHA-256 candidate identity and provenance-complete candidate envelope; no persistence or promotion;
- `AGI_php/tests/mir_web_sql_row_candidate_factory.php` — idempotency, parser-version/source-blob differentiation and quarantine-state fixtures.

Not implemented:

- broader CREATE TABLE dialect coverage;
- UPDATE operation parser;
- dependency declaration file and manifest integration;
- SQL candidate storage/importer;
- rights gate integration;
- semantic promotion procedure.

The existing `MirWebCandidateImporter` imports the distinct RitaCandidateStore JSON transfer format; it does not parse SQL files. The blob verifier, lexer, INSERT/REPLACE parser and candidate factory are read-only components. Candidate envelopes are constructed in memory only; no SQL rows are persisted into Memory Core yet. Parsed rows remain candidates and cannot establish the meaning or truth of a SQL row. The parser rejects expressions and trailing syntax rather than evaluating or guessing them.

Local PHP lint and test execution remain `NOT_RUN`. GitHub Actions are not used. The current selected SQL snapshots remain reference-only and no database import is claimed.


### CREATE TABLE parser boundary

The schema parser extracts table identity, ordered column names, ordinal positions, first declared type token, exact type-argument slice, `NOT NULL`, inline primary/unique markers, and explicitly recognized table-level primary/unique/foreign/check constraint classes. Full column modifiers, default expressions, CHECK bodies, foreign-key clauses, and table options are retained as raw source text and are not evaluated. Unknown table constraints remain `PRESERVED_OPAQUE`. This descriptor is a schema reference, not a DDL migration and not an IThink table definition. It does not infer a column's semantics from its SQL type.


### Explicit schema dependency registry

`SqlSchemaDependencyRegistry` is an in-memory resolver, not a persistent registry. Its constructor accepts reviewed declarations loaded from a data file. Each declaration must identify the exact data artifact (`data_source_path`, `data_source_blob_sha`, `table`) and exact schema artifact (`schema_source_path`, `schema_source_blob_sha`). A data statement without exactly one matching declaration remains `SCHEMA_UNRESOLVED` or `SCHEMA_DEPENDENCY_AMBIGUOUS`. A declared but unregistered schema returns `SCHEMA_REFERENCE_MISSING`. A resolved schema whose ordered column list does not contain every INSERT column returns `SCHEMA_COLUMN_MISMATCH`. Identifier comparison for column membership is case-insensitive, while original spelling and order remain preserved. The registry does not infer a dependency from adjacent paths, matching table names, commit order or SQL content. Callers must verify source bytes with `GitBlobShaVerifier` before registration. The current component does not write declarations or candidates to Memory Core.


### UPDATE parser implementation boundary

The parser's output is an operation record, not a row candidate and not a fact. `predicate_status` is `STRUCTURALLY_PARSED_NOT_EVALUATED`; `pre_update_state.state_status` is `UNKNOWN_NOT_RECONSTRUCTED`; `post_update_state.state_status` is `NOT_COMPUTED`; `admission_status` is `OPERATION_CANDIDATE`; `execution_status` is `NOT_EXECUTABLE`. The restricted grammar deliberately requires a WHERE clause. A missing WHERE clause is rejected so a full-table mutation cannot be accidentally interpreted as a harmless row update. The implementation does not prove that the predicate uniquely identifies one row.


### Operation candidate identity

`SqlOperationCandidateFactory` is separate from `SqlRowCandidateFactory`: an UPDATE is not a row. Its identity includes origin repository, commit, path, source blob SHA, statement ordinal, a SHA-256 digest of table/assignments/predicate/original statement digest, and parser version. Each field is length-prefixed before hashing. The resulting envelope retains the operation AST, rights classification, exact source locator, and explicit unknown pre-state / uncomputed post-state. The factory refuses unknown rights classifications and any operation whose state/execution markers have been weakened. It does not itself verify source bytes; the caller must use `GitBlobShaVerifier` before invoking it.


## 24. Temporal event candidate envelope

Added `AGI_php/src/Integration/MirWeb/TemporalEventEnvelopeFactory.php` and `AGI_php/tests/mir_web_temporal_event_envelope_factory.php`.

The factory accepts an already-created, non-executable operation candidate, explicitly supplied temporal metadata and at least one evidence reference. It creates `ithink-temporal-event-candidate/1` with a deterministic SHA-256 identity. Its temporal axes are deliberately independent:

- `source_order`: an explicit positive ordinal, or UNKNOWN;
- `commit_time`: source-control commit metadata, or UNKNOWN;
- `valid_time`: the time an assertion is claimed to apply in the represented domain, or UNKNOWN;
- `observed_time`: when an observing/importing system recorded the evidence, or UNKNOWN.

A timestamp is never copied from one axis to another. No wall-clock timestamp is generated. A known timestamp must carry an explicit basis; the supplied timestamp is normalized to an ISO-8601 offset-aware representation. Unknown axes must carry a null value.

The envelope initializes ordering as `NOT_DERIVED`, both before/after states as `UNKNOWN_NOT_RECONSTRUCTED`, transition as `NOT_RECONSTRUCTED`, replay as `PROHIBITED`, and automatic fact promotion as false. Evidence references are retained with their role and optional locator/hash. Duplicate or missing evidence identifiers are rejected.

This is an event-candidate envelope, not a temporal resolver. It does not infer that a larger ordinal or later commit timestamp establishes semantic precedence; does not establish entity identity; does not evaluate UPDATE predicates; does not infer state transitions; and does not persist to Memory Core. Ordering claims and temporal conflict resolution require a separately reviewed algorithm and explicit evidence.

The fixture file covers deterministic identity, independent time axes, timezone retention, unknown valid time, no inferred ordering, unknown state preservation, non-executable/replay-prohibited status, changed temporal evidence producing a distinct identity, and rejection of malformed unknown-time/evidence inputs.

Validation: PHP lint and the new fixture have **NOT_RUN** status. GitHub Actions were not used.


## 25. Explicit-evidence temporal partial-order resolver

Added `AGI_php/src/Integration/MirWeb/TemporalOrderingResolver.php` and `AGI_php/tests/mir_web_temporal_ordering_resolver.php`.

### Input boundary

The resolver accepts a finite collection of temporal event envelopes and a separate collection of precedence claims. Each claim must contain:

- unique `claim_id`;
- `before_event_id` and `after_event_id`, both present in the input event set;
- non-empty `basis`;
- `review_status = REVIEWED`;
- one or more distinct, non-empty evidence identifiers.

Self-edges, duplicate claim IDs, duplicate event IDs, unknown event references, unreviewed claims and claims without evidence are rejected. Duplicate precedence edges may have multiple independently preserved claims; they contribute one graph edge while all accepted claims remain in the result.

### Ordering semantics

An accepted edge means only that the reviewed claim asserts the first event precedes the second. The resolver does not create claims from timestamps, commit dates, file ordinals, array positions, event IDs or lexical ordering. It does not interpret the meaning of the evidence or establish entity identity.

The resolver builds a directed graph and uses deterministic Kahn topological layering:

- `ORDER_TOTAL`: every topological layer contains exactly one event; the explicit constraints establish a unique total order;
- `ORDER_PARTIAL_AMBIGUOUS`: at least one layer contains multiple events; their relative order is not established by the accepted claims;
- `ORDER_CONFLICT_CYCLE`: the accepted constraints contain a directed cycle and cannot all hold simultaneously.

The result includes sorted topological layers, direct predecessor/successor links, accepted claims, cycle members and all nodes blocked by the cycle (including downstream nodes that are not themselves cycle members). A cycle is not silently repaired by dropping an edge.

No claims means no precedence edges. For multiple independent events, this correctly yields an ambiguous partial order rather than inventing chronology. A single event with no claims is trivially total.

### Output and safety

The resolver returns a separate `ithink-temporal-order-resolution/1` result. It does not mutate event envelopes, write SQL, persist ordering, reconstruct state, execute/replay source operations or promote facts. Its output explicitly records `EXPLICIT_REVIEWED_CLAIMS_ONLY`, `timestamp_inference=PROHIBITED`, `source_ordinal_inference=PROHIBITED` and `state_reconstruction=NOT_PERFORMED`.

The fixture set covers total order, partial ambiguity, directed cycles, downstream nodes blocked by a cycle, unreviewed claims, missing evidence, unknown event references and input immutability.

Validation remains **NOT_RUN**: PHP lint and the fixture were not executed. GitHub Actions were not used.


### Resolver implementation note — bounded call-stack behavior

The topological traversal uses a ready queue/layer frontier rather than rescanning every event for every layer. Cycle membership detection uses an explicit DFS frame stack rather than recursive PHP calls. The graph walk is O(V + E), excluding deterministic sorting of ready layers and returned identifiers. Memory use is O(V + E). This avoids recursion-depth dependence and avoids the quadratic repeated full-vertex scan for a long chain. A 256-event chain fixture is included as a regression case; it is not a benchmark and does not establish a production capacity limit.


### Evidence binding requirement

The resolver builds an evidence catalogue from the evidence references attached to the supplied event envelopes. Every precedence claim must cite one or more identifiers present in that catalogue. A claim cannot introduce a free-floating evidence identifier that is not attached to any input event. This binds ordering assertions to the provenance already carried by the event set. The fixture suite includes rejection of detached evidence references.


## 26. Temporal evidence-gap and conflict analyzer

Added `AGI_php/src/Integration/MirWeb/TemporalGapConflictAnalyzer.php` and `AGI_php/tests/mir_web_temporal_gap_conflict_analyzer.php`.

### Explicit assertion contract

The analyzer accepts reviewed property assertions. Each assertion must identify a unique assertion ID, an existing temporal event, an explicit entity reference, an explicit property reference, a non-empty value fingerprint, a positive valid-time interval `[valid_from, valid_to)`, `review_status=REVIEWED`, and one or more evidence IDs attached to that exact event. Evidence from a different event cannot be substituted. Entity references are treated as opaque identifiers; no label, alias, or value similarity matching is performed.

A conflict is emitted only when two reviewed assertions refer to the exact same entity reference and property reference, have different value fingerprints, and their half-open valid-time intervals overlap. The result preserves both assertion IDs, event IDs, evidence-linked source context, conflicting fingerprints and exact overlap interval. It does not choose a winner, merge assertions, or infer which value is true.

### Explicit coverage contract

Coverage-gap analysis is bounded by caller-supplied windows identifying an entity, property and positive interval. Observed coverage intervals must reference an existing event and evidence attached to that event. Coverage is intersected with the requested window, merged for subtraction, and uncovered intervals are emitted as `EVIDENCE_COVERAGE_GAP`.

A gap means only that supplied evidence does not cover that interval. It is explicitly marked `UNKNOWN_NOT_PROOF_OF_NO_EVENT`. It is not a claim that the entity was inactive, unchanged, absent, or that no operation occurred. The analyzer never creates a coverage window by guessing a start/end date.

### Output restrictions and validation

The analyzer returns `ithink-temporal-gap-conflict-analysis/1` with conflicts, gaps and counts. It records that entity identity resolution, event ordering and state reconstruction were not performed, and that inputs were not mutated. Timestamps must be offset-aware ISO-8601 values; invalid calendar dates and non-positive intervals are rejected. Intervals use UTC-normalized output and half-open semantics.

The implementation is a pure analysis component. It does not persist to SQL, alter event envelopes, replay source SQL, or promote assertions to facts. Conflict comparison is pairwise over the supplied assertions; this initial implementation is O(A²) in the number of assertions. Coverage subtraction sorts supplied intervals per window and is intended for bounded evidence sets; a future indexed implementation must preserve identical semantics.

Fixtures cover overlapping contradictory assertions, identical values, adjacent non-overlapping intervals, exact uncovered interval boundaries, unknown-gap interpretation, invalid intervals/dates, event-local evidence binding, unreviewed assertions and no identity inference.

Validation: PHP lint and fixture execution are **NOT_RUN**. GitHub Actions were not used.


### Temporal interval precision

The gap/conflict analyzer currently accepts offset-aware ISO-8601 timestamps at whole-second precision only. Fractional seconds are rejected rather than silently truncated by Unix-second interval arithmetic. Subsecond support requires a separately specified precision-safe comparison and output contract.


## 27. Temporal state hypothesis engine

Added `AGI_php/src/Integration/MirWeb/TemporalStateHypothesisEngine.php` and `AGI_php/tests/mir_web_temporal_state_hypothesis_engine.php`.

### 27.1 Purpose and boundary

The engine creates bounded alternative state-value candidates for explicitly requested entity/property/time scopes. It consumes temporal event envelopes, a temporal ordering resolution, reviewed property assertions and explicit query scopes. It does not derive a state transition from an operation, interpolate a missing interval, or reconstruct a complete history.

This is a hypothesis enumerator over supplied assertions, not a simulator of the physical or business process represented by those assertions.

### 27.2 Required inputs

Each input event must have the versioned temporal event format and its own evidence catalogue. The ordering resolution must have format `ithink-temporal-order-resolution/1`, status `ORDER_TOTAL` or `ORDER_PARTIAL_AMBIGUOUS`, a matching event count and an event-relations map containing exactly the supplied event IDs. A cyclic or mismatched ordering result is rejected.

Each assertion must:
- have a unique assertion ID and reference an existing event;
- identify entity and property by explicit opaque references;
- provide a non-empty value fingerprint;
- provide a positive, offset-aware ISO-8601 valid-time interval;
- have `review_status=REVIEWED`;
- cite one or more evidence IDs attached to that exact event.

Each scope explicitly supplies a unique scope ID, entity reference, property reference and positive valid-time interval. No scope or boundary is inferred by the engine.

### 27.3 Candidate generation semantics

An assertion supports a scope only if its valid-time interval fully covers the requested scope. Assertions that overlap only part of the scope are retained as partial-coverage references and do not support a whole-scope value hypothesis.

For one scope:
- no covering assertion produces an unknown-scope record;
- one distinct value fingerprint produces one asserted-state candidate;
- multiple distinct value fingerprints produce separate `ALTERNATIVE_UNRESOLVED` hypotheses;
- assertions with the same value fingerprint are grouped while retaining every supporting assertion, event and evidence ID.

A hypothesis means only that reviewed input assertions support the stated value over the requested interval. It does not establish truth. The engine never selects an alternative, applies majority vote, treats event order as a value-selection rule, or upgrades a candidate into a fact.

### 27.4 Boundedness and deterministic identity

The caller supplies a maximum hypothesis count (default 256; permitted range 1–10000). If generation would exceed the limit, the operation fails explicitly; branches are never silently truncated. Hypothesis identifiers are deterministic SHA-256 identities over the scope, interval, value fingerprint and sorted supporting assertion IDs. Input arrays are not mutated.

Time intervals use whole-second precision and half-open semantics `[FROM, TO)`. Fractional seconds are rejected. Calendar-invalid dates and non-positive intervals are rejected.

### 27.5 Explicit non-capabilities

The engine does not:
- infer event ordering from timestamps, source ordinals, array positions or identifiers;
- infer entity identity from names or labels;
- infer values, transitions, causes, or missing events;
- extrapolate partial assertion coverage to a full scope;
- resolve conflicts or rank alternatives;
- reconstruct a complete temporal state machine;
- persist hypotheses, replay operations, execute SQL or promote facts.

The current candidate grouping is deterministic. Its worst-case assertion-to-scope scan is O(S×A), plus sorting and grouping costs, where S is the number of requested scopes and A is the number of assertions. No production-scale claim is made.

Fixtures cover contradictory alternatives, same-value evidence aggregation, partial coverage, unknown scopes, event-local evidence binding, cyclic ordering rejection, exact event-set binding, input immutability and explicit overflow rejection.

Validation: PHP lint and fixture execution are **NOT_RUN**. GitHub Actions were not used.


## 28. Сравнение гипотез временного состояния

Добавлены `AGI_php/src/Integration/MirWeb/TemporalHypothesisComparisonEngine.php` и `AGI_php/tests/mir_web_temporal_hypothesis_comparison_engine.php`.

Компонент принимает результат генератора `ithink-temporal-state-hypotheses/1`, исходные проверенные утверждения, временные конверты событий и явный список пар hypothesis ID. Автоматическое сравнение всех пар не выполняется: вызывающая сторона задаёт пары, а лимит `maxComparisons` (по умолчанию 512, максимум 10 000) ограничивает объём. Превышение лимита приводит к явной ошибке без молчаливого усечения.

До сравнения каждая гипотеза повторно связывается с исходными assertion ID. Проверяются точные entity/property refs, fingerprint значения, полное покрытие временного интервала, принадлежность evidence ID указанному событию и согласованность списков evidence/event IDs в гипотезе. Гипотеза с подменённым, отсутствующим или несовместимым исходным утверждением отклоняется. Все временные интервалы — offset-aware ISO-8601, точность до секунды, семантика `[FROM, TO)`.

Пара сопоставима только при точном совпадении scope ID, entity ref, property ref и обеих границ valid-time. Иначе результат `NOT_COMPARABLE`; различие scope не интерпретируется как конфликт. Для сопоставимых пар фиксируются:
- одинаковый или различающийся fingerprint значения;
- общие evidence IDs и уникальные ссылки каждой стороны;
- пары исходных assertions с несовпадающими значениями (`ASSERTION_VALUE_DISAGREEMENT`);
- явная классификация свидетельств `DIRECT`, `INDIRECT`, `ASSUMPTION` либо `EVIDENCE_CLASSIFICATION_UNKNOWN`;
- отсутствующие классы доказательств относительно явно заданного вызывающей стороной списка требований.

Классификация доказательства не выводится из текста, имени файла, роли, fingerprint, события или типа источника. Она принимается только из явного поля `evidence_classification`/`evidence_kind` в evidence reference. `TemporalEventEnvelopeFactory` сохраняет это поле и включает его в детерминированную идентичность конверта. Если один evidence ID встречается в нескольких событиях, его классификация обязана совпадать; противоречивые метаданные отклоняются.

Отсутствие требуемого класса означает только недостаточность предоставленного набора по заданной политике. Отсутствие свидетельства не доказывает отсутствие события или факта. Компонент не определяет истинность, не ранжирует гипотезы, не выбирает победителя, не голосует большинством, не реконструирует состояние и не повышает данные до фактов. Входные гипотезы и assertions не мутируются. Идентификатор сравнения детерминирован SHA-256 от канонического результата; порядок сторон нормализуется по ID гипотез.

История сравнений пока не сохраняется: `history_persistence=NOT_IMPLEMENTED`. Слой SQL/Memory Core и интерфейс ручной оценки — отдельные будущие этапы. PHP lint и тесты не запускались; GitHub Actions не использовались.

Дополнение к разделу 28: для ограничения работы на малоресурсных устройствах добавлены независимые пределы входов: до 10 000 событий, 10 000 assertions, 10 000 гипотез и 50 000 evidence references; максимум 10 000 сравнений и 100 000 assertion-pair disagreement records на одну пару (все лимиты могут быть ужесточены вызывающей стороной, но не расширяются выше жёстких пределов реализации). При превышении возвращается исключение без частичного результата и без молчаливого усечения. Перед построением списка несовместимых пар проверяется размер декартова произведения supporting assertions.


## 29. Неизменяемая история сравнений и экспертных оценок

Добавлены:
- `AGI_php/knowledge/mir_web/schema/temporal_hypothesis_comparison.sql` — явная SQLite schema migration;
- `AGI_php/src/Integration/MirWeb/TemporalHypothesisComparisonSqliteRepository.php` — repository;
- `AGI_php/tests/mir_web_temporal_hypothesis_comparison_history.php` — fixtures.

Миграция создаёт три независимые таблицы:

1. `temporal_hypothesis_comparison` — полный JSON результата сравнения, версия формата, SHA-256 и явно переданный offset-aware `recorded_at`.
2. `temporal_hypothesis_comparison_snapshot` — точные исходные JSON-снимки гипотез LEFT и RIGHT, их идентификаторы и SHA-256.
3. `temporal_hypothesis_comparison_evaluation` — отдельные экспертные события: evaluation ID, comparison ID, opaque reviewer reference, decision, optional subject hypothesis ID, rationale, evidence references, SHA-256 и явно переданный `recorded_at`.

### 29.1 Привязка снимков к сравнению

`TemporalHypothesisComparisonEngine` теперь включает в каждый comparison record `left_hypothesis_snapshot_sha256` и `right_hypothesis_snapshot_sha256`. Хеш рассчитывается от канонического JSON исходной гипотезы: ключи ассоциативных массивов сортируются, порядок списков сохраняется, числовые значения не преобразуются в строки. Repository повторно вычисляет хеш перед записью и отклоняет несовпадение. Поэтому нельзя подставить другой снимок, сохранив прежний comparison ID.

Хеши comparison, snapshot и evaluation проверяются повторно при чтении. Изменённый JSON обнаруживается как integrity error. Это контроль целостности содержимого, но не криптографическая защита от администратора, который способен изменить саму БД, триггеры и все хеши.

### 29.2 Append-only и идемпотентность

SQL triggers запрещают UPDATE и DELETE для всех трёх таблиц. Новая экспертная оценка всегда создаёт отдельную запись. Повтор с тем же ID и тем же содержимым возвращает идемпотентный статус; повторное использование ID с другим содержимым отклоняется. Записи сравнения и два снимка сохраняются атомарно. Внутри внешней транзакции repository использует SAVEPOINT, чтобы ошибка не оставляла частичную запись в транзакции вызывающей стороны.

Для решений `SUPPORTS` и `CHALLENGES` обязателен `subject_hypothesis_id`, который должен указывать на одну из двух гипотез данного сравнения. `NEEDS_MORE_EVIDENCE`, `DEFERRED` и `WITHDRAWN` не требуют выбора стороны. Эти значения являются решениями человека, а не выводами алгоритма. Reviewer хранится как непрозрачная ссылка; аутентификация и авторизация reviewer остаются обязанностью внешнего слоя.

### 29.3 Временная семантика и границы

`recorded_at` передаётся вызывающей стороной, принимается только в offset-aware ISO-8601 с точностью до секунды и не генерируется repository. Порядок `rowid` в журнале означает только физический порядок добавления в конкретную БД; он не является valid-time, event-time или доказательством причинности. Отсутствие записи оценки не означает отсутствие экспертной оценки вне этой базы.

Миграция не запускается автоматически. Её применение к SQLite Memory Core — отдельное явное действие оператора после проверки целевой БД и резервного копирования. Repository не создаёт таблицы, не импортирует исходный MIR Web SQL и не вызывает source SQL. Полная интеграция в общий Memory Core, права доступа, UI и внешнее резервное хранение пока не реализованы.

Fixtures описывают идемпотентную запись, round-trip снимков, append-only оценку, конфликт повторного ID, запрет UPDATE/DELETE и несовпадение snapshot fingerprint. PHP lint и исполнение fixtures остаются NOT_RUN; GitHub Actions не использовались.


## 30. Явный workflow сравнения и записи одной пары гипотез

Добавлены AGI_php/src/Integration/MirWeb/TemporalHypothesisComparisonWorkflow.php и AGI_php/tests/mir_web_temporal_hypothesis_comparison_workflow.php. Workflow связывает pure TemporalHypothesisComparisonEngine с TemporalHypothesisComparisonSqliteRepository, не смешивая вычисление сравнения и сохранение истории в одном алгоритмическом компоненте.

### 30.1 Контракт вызова

compareAndRecord(...) принимает:
- hypothesis set ithink-temporal-state-hypotheses/1;
- проверенные assertions и temporal event envelopes;
- два явных hypothesis_id — без автоматического поиска пары;
- обязательный recorded_at, передаваемый вызывающей стороной;
- необязательный список требуемых evidence classes.

Одна операция принимает ровно одну пару. Batch API намеренно не добавлен: последовательная запись нескольких сравнений без общей транзакции создала бы риск частично сохранённого batch, который ошибочно воспринимался бы как единый результат. Для нескольких пар вызывающая сторона должна явно выполнять отдельные операции и учитывать результат каждой.

### 30.2 Привязка canonical sides к исходным снимкам

Comparison engine нормализует ориентацию пары по идентификаторам и возвращает left_hypothesis_id / right_hypothesis_id в canonical-порядке. Поэтому workflow строит индекс исходных гипотез по ID, извлекает точные исходные массивы по canonical ID и передаёт их repository именно в том же порядке, что и comparison record. Позиция гипотезы в исходном массиве и порядок аргументов вызова не используются как семантическая связь сторон.

Workflow отклоняет некорректный набор, пустые/одинаковые ID, повторяющиеся ID снимков и отсутствующие гипотезы. После вычисления проверяется наличие ровно одного comparison record. Repository повторно проверяет оба snapshot SHA-256 и сохраняет comparison вместе с двумя снимками атомарно.

### 30.3 Результат и побочные эффекты

Возвращаемый envelope ithink-temporal-hypothesis-comparison-workflow/1 содержит comparison, результат persistence и отдельные статусы workflow. При идентичном повторе возвращается статус подтверждённой ранее записи, без дублирования. Изменённый исходный снимок меняет comparison identity; repository сохраняет его как отдельную запись, а не переписывает старую.

Workflow не вызывает appendEvaluation. Поле human_evaluation=NOT_APPENDED означает, что оценка человека не создаётся автоматически; отдельное решение должно быть явным действием reviewer через repository. Workflow не выбирает победителя, не ранжирует гипотезы, не выполняет majority vote, не реконструирует состояние и не повышает гипотезы до фактов. Входные массивы не изменяются.

recorded_at не генерируется workflow. Проверка формата и запись выполняются repository. Ошибка persistence приводит к исключению; успешный результат workflow не возвращается до подтверждения записи. Сама операция записи одной comparison и двух snapshots атомарна в repository.

### 30.4 Тестовые сценарии и статус

Fixtures покрывают canonical remapping при обратном порядке аргументов, точное чтение двух снимков из SQLite, отсутствие автоматически созданной оценки, запрет выбора победителя/повышения до факта, идемпотентный повтор с обратной ориентацией пары, новую запись после изменения исходного снимка, self-pair и неизвестный ID.

Файл теста добавлен, но PHP lint и исполнение не запускались. Наличие тестовых assertions не означает прохождение теста. GitHub Actions не использовались.

Уточнение статуса: ранее зафиксированное отсутствие автоматического вызова repository относилось к периоду до появления этого workflow. Теперь существует отдельный явный single-pair orchestration path; автоматическое подключение к Memory Core, фоновые batch jobs, reviewer UI/authorization и автоматическая оценка по-прежнему не реализованы.


## 31. Явный workflow человеческой проверки гипотез

Добавлены `AGI_php/src/Integration/MirWeb/TemporalHypothesisReviewWorkflow.php` и `AGI_php/tests/mir_web_temporal_hypothesis_review_workflow.php`. Компонент образует отдельную границу между человеком-рецензентом и журналом сравнений. Он не меняет `TemporalHypothesisComparisonEngine` и не подменяет вычислительный результат человеческим мнением.

### 31.1 Входная команда

`submitDecision(...)` принимает evaluation ID, существующий comparison ID, непрозрачную ссылку reviewer, одно решение, непустое обоснование, список ссылок на свидетельства, явно заданный `recorded_at` и необязательный subject hypothesis ID.

Поддерживаемые решения соответствуют repository: `SUPPORTS`, `CHALLENGES`, `NEEDS_MORE_EVIDENCE`, `DEFERRED`, `WITHDRAWN`. Для `SUPPORTS` и `CHALLENGES` обязательны одновременно конкретный subject hypothesis ID и минимум одна ссылка на свидетельство. Для остальных решений subject может отсутствовать: система не должна придумывать сторону, если человек не вынес позиционного суждения.

Перед записью workflow читает comparison через repository, проверяет целостность его JSON/snapshot hashes, убеждается, что существует ровно две различные сохранённые гипотезы, и проверяет принадлежность указанного subject одной из них. Сама append-only запись и идемпотентность остаются ответственностью repository.

### 31.2 Смысл ссылок и идентичности рецензента

`reviewer_ref` — opaque reference, а не доказанная личность. Workflow не выполняет аутентификацию, авторизацию, проверку цифровой подписи, разграничение ролей или проверку полномочий. Это должно быть реализовано внешним security boundary до вызова workflow.

`evidence_refs` — opaque references. Workflow проверяет, что каждый элемент является непустой строкой, но не открывает URL, не извлекает документ, не проверяет подпись, происхождение, доступность или содержание источника. Наличие ссылки в решении не означает, что свидетельство независимо, достоверно или подтверждено.

### 31.3 Неизменяемость и семантическая изоляция

Каждый вызов создаёт отдельное событие оценки через `appendEvaluation`. Идентичный повтор с тем же evaluation ID и содержимым идемпотентен; повторное использование ID с другим содержимым отклоняется repository. История читается через `readHistory`; порядок выдачи отражает порядок вставки SQLite rowid и не является причинным или valid-time порядком.

Результат workflow явно сообщает `truth_determination=NOT_PERFORMED`, `hypothesis_promotion=PROHIBITED`, `winner_selection=PROHIBITED`. Решение `SUPPORTS` или `CHALLENGES` остаётся человеческой оценкой, не становится автоматически фактом, вероятностью или голосом в механизме большинства. `NEEDS_MORE_EVIDENCE`, `DEFERRED` и `WITHDRAWN` также сохраняются как типы человеческих событий, без автоматического изменения гипотез.

Workflow не генерирует время, не редактирует исходное сравнение или снимки и не удаляет предыдущие решения. `recorded_at` должен быть явно передан вызывающей стороной и валидируется repository.

### 31.4 Тесты и ограничения

Fixtures покрывают запись `SUPPORTS`, идемпотентный повтор, чтение истории, `DEFERRED` без subject, недопустимый subject, отсутствие evidence refs для позиционного решения и отсутствующее сравнение. SQLite fixture пропускается, если PDO SQLite недоступен.

PHP lint и выполнение fixtures не запускались. GitHub Actions не использовались. Компонент не реализует reviewer authentication/authorization, подпись, проверку содержимого evidence, UI, внешнюю временную метку доверенной службы или общую Memory Core интеграцию.
