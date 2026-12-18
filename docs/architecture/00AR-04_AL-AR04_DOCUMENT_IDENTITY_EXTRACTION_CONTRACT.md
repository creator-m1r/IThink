# IThink Document Identity Extraction Contract

**Contract ID:** AL-AR04-IDV-DOC-001  
**Version:** 1.0.0  
**Status:** IMPLEMENTED IN PART — PHP extractor and focused tests added; current CI run must be checked before declaring the suite green.  
**Related specification:** `00AR-04_AL-AR04_REFERENCE_PARSER_AND_IDENTITY_VALIDATOR_SPEC.md`  
**Implementation:** `AGI_php/src/Identity/DocumentIdentityExtractor.php`

## 1. Purpose and boundary

This contract defines how IThink extracts evidence that a document declares an algorithm or specification identifier.

It separates four different facts:

1. a token occurs in the document;
2. a token occurs in a location treated as a declaration location;
3. a token occurs in the filename;
4. an identity resolver has accepted a document identity.

These facts are not interchangeable. The extractor is read-only and does not choose a canonical document, merge documents, approve aliases, infer supersession, rewrite references, or modify source files.

The extractor is an evidence producer, not an identity authority.

## 2. Input contract

Required inputs:

- `source`: complete document bytes decoded as a UTF-8 PHP string;
- `source_path`: repository-relative path, retained exactly as supplied;
- `source_blob_sha`: Git blob SHA for the exact source version.

The extractor must reject an empty path, an empty blob SHA, and invalid UTF-8. A failed lexical scan aborts declaration extraction. Partial declarations must not be emitted as if the scan were complete.

The extractor version and the lexer/grammar version are part of provenance. A later algorithm change must increment the relevant version and make old results distinguishable from new results.

## 3. Declaration locations

Version 1.0.0 recognizes only the following declaration locations:

### 3.1 Document title

The first Markdown H1 or H2 heading found within the first ten physical lines is treated as the title heading.

A valid identifier token on that heading is a `TITLE_DECLARATION`.

A later section heading is not a document identity declaration merely because it contains an identifier. This prevents a section heading in the body from accidentally becoming the document's identity.

### 3.2 Explicit metadata labels

Within the first forty physical lines, the following labels, case-insensitively, can introduce a `METADATA_DECLARATION`:

- `Canonical ID:`
- `Algorithm ID:`
- `Identifier:`
- `ID:`
- `Идентификатор:`

A colon or equals sign is accepted as the label delimiter. The declaration token must be lexically valid according to the active lexer grammar.

This list is versioned. New labels must be added by a reviewed change with regression fixtures; they must not be guessed from arbitrary prose.

### 3.3 Filename candidates

Identifiers extracted from the basename of `source_path` are recorded separately with role `FILENAME_IDENTITY_CANDIDATE`.

A filename candidate is never promoted to a declaration automatically. Filename conventions can be stale, duplicated, shortened, or inconsistent with the document body. The filename is useful evidence, not an authority.

## 4. Occurrence roles

Every lexical occurrence returned by the lexer is retained.

The extractor annotates each occurrence with one of these roles:

- `DECLARATION_OCCURRENCE`: the token appears in a recognized title or metadata declaration location;
- `BODY_MENTION`: the token occurs elsewhere and is not promoted to a declaration.

The original lexical fields, source blob SHA, byte offsets, line/column positions, raw token, grammar version, parser version, context excerpt, and context hash remain intact.

The extractor must not discard repeated occurrences. Two declarations containing the same token are two evidence occurrences, even if they yield one distinct declared value.

## 5. Identity status

The output `identity_status` is based on the number of distinct raw declared tokens:

| Status | Meaning |
|---|---|
| `NO_DECLARATION` | No declaration token was found in recognized locations. |
| `SINGLE_DECLARATION` | Exactly one distinct raw token was declared. |
| `MULTIPLE_DECLARATIONS` | More than one distinct raw token was declared. |

A repeated declaration of the same raw token remains multiple evidence occurrences but one distinct declared value.

A compact token such as `AL-215` remains `AL-215`. This component does not rewrite it to `AL-AR04-215` or infer namespace equivalence.

The status is descriptive evidence. It does not assert that a declaration is correct, unique repository-wide, or approved.

## 6. Required output fields

A successful result includes:

- `status`;
- `identity_status`;
- `source_path`;
- `source_blob_sha`;
- `extractor_version`;
- `declarations[]`;
- `distinct_declared_ids[]`;
- `filename_candidates[]`;
- `occurrences[]`;
- `diagnostics[]`;
- `resolution = UNRESOLVED`;
- `canonical_document_selected = false`.

Each declaration retains its raw token, token class, declaration role, source coordinates, occurrence ID, and source blob SHA.

Each filename candidate explicitly states `automatic_declaration = false`.

The failed result must not contain partial declarations. It returns a diagnostic and an unevaluated identity state.

## 7. Collision preservation

The following situations must remain distinct:

1. two files declare the same identifier;
2. one file declares two different identifiers;
3. one file declares one identifier but its filename contains another;
4. one file has no declaration but its filename contains an identifier;
5. a compact identifier and a canonical identifier have similar numeric suffixes;
6. two files have the same title but different Git blob SHAs;
7. two versions of one path have different Git blob SHAs.

The extractor must preserve all observations. It must not choose a winner based on filename, title, lexical order, timestamp, file size, or number of references.

Repository-wide uniqueness and supersession are later resolver/validator responsibilities.

## 8. Determinism and provenance

For the same exact source bytes, source path, blob SHA, extractor version, lexer version, and grammar version, the extractor must produce the same structured result.

Changing source bytes, path, blob SHA, or parser version must be observable in provenance.

No current wall-clock time, random identifier, network response, or mutable external state may influence extraction output.

## 9. Diagnostics and failure behavior

Current implementation diagnostic family:

- `IDV-DOC-000`: required source provenance missing;
- `IDV-DOC-001`: invalid UTF-8 source;
- `IDV-DOC-002`: lexical scan failed; declaration extraction aborted;
- `IDV-DOC-003`: source line splitting failed.

Diagnostics are machine-readable. Human-readable messages supplement, but do not replace, stable codes.

Failure is fail-closed: no partial declaration list may be presented as complete.

## 10. Explicit non-goals

This component does not:

- decide whether an ID is canonical;
- resolve compact and full namespace equivalence;
- detect all repository-wide duplicate declarations;
- infer document supersession or revision lineage;
- classify semantic reference roles in body text;
- create dependency graph edges;
- expand numeric ranges;
- interpret arbitrary front matter or every possible document format;
- edit, rename, delete, or merge files;
- authorize migration.

## 11. Test obligations

Focused tests must cover:

1. title declaration;
2. explicit metadata declaration;
3. body mention not promoted to declaration;
4. filename candidate remains independent;
5. multiple distinct declarations are preserved;
6. compact IDs remain literal;
7. a later section heading is not treated as the document title;
8. invalid UTF-8 fails closed;
9. repeated declarations retain separate occurrence records;
10. deterministic output for identical input.

The lexical fixture suite remains a separate test layer. Passing lexer tests does not prove that declaration extraction or repository-wide identity resolution is correct.

## 12. Acceptance criteria

This component may be considered locally validated only when:

- focused PHP tests pass;
- the existing deterministic PHP suite passes;
- the lexer fixture suite passes;
- the relevant GitHub Actions run reports success for all three steps;
- the source files and fixture files are read back from the target commit and their content is checked.

Repository-wide identity validation remains a separate milestone. The current component does not close the identifier collision audit and does not unblock AL-AR04-238.

## 13. Migration safety invariant

`canonical_document_selected` must remain `false` until a separate reviewed resolver decision exists.

No extraction result grants permission to rename or rewrite a source document. All future migration proposals must cite exact source blob SHAs, declaration occurrences, filename evidence, incoming reference occurrences, and an independently reviewed target mapping.
