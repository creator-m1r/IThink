# IThink Identity Review Engine Contract

**Contract ID:** AL-AR04-IDV-REV-001  
**Version:** 1.0.0  
**Status:** IMPLEMENTED IN PART — deterministic review-case generation and focused PHP tests added; workflow validation pending.  
**Implementation:** `AGI_php/src/Identity/IdentityReviewEngine.php`

## 1. Purpose

The Identity Review Engine transforms the collision-preserving Identity Candidate Registry into a deterministic queue of review cases.

It does not decide document identity. It makes unresolved evidence explicit, traceable, and reviewable.

Every case is a statement that evidence deserves examination, not a conclusion that two identifiers or documents are equivalent.

## 2. Input

The engine accepts only a successful registry with:

- document records containing document key, source path, and source blob SHA;
- exact-token declaration candidate groups;
- filename evidence groups.

A failed or malformed registry must fail closed and return no review cases.

## 3. Review case types

### 3.1 DUPLICATE_DECLARED_IDENTIFIER

Created when the same exact raw identifier is declared by more than one distinct document version.

The case preserves the raw token, sorted document keys, and declaration occurrence evidence.

It does not classify the documents as duplicates, revisions, or parallel specifications.

### 3.2 MULTIPLE_DECLARATIONS_IN_DOCUMENT

Created when one document version declares more than one distinct exact raw identifier.

All distinct tokens and source provenance are retained. The engine does not choose a preferred declaration.

### 3.3 FILENAME_DECLARATION_MISMATCH

Created when an identifier extracted from a filename is not among the exact raw identifiers declared by that document version.

Filename evidence remains separate from document declaration evidence.

A mismatch does not authorize filename correction or document renaming.

### 3.4 SAME_PATH_MULTIPLE_CONTENT_VERSIONS

Created when one repository path is represented by more than one distinct source blob SHA.

The case records each version's document key, SHA, and declared IDs.

Different content versions do not, by themselves, prove revision lineage, supersession, or accidental duplication.

### 3.5 POSSIBLE_NAMESPACE_EQUIVALENCE

Created as a review lead when both `AL-NNN` and `AL-AR04-NNN` occur among declarations with the same numeric suffix.

The case explicitly records `equivalence_applied = false`.

This heuristic only identifies a potentially related pair for human examination. It must not merge groups, normalize identifiers, rewrite references, or assign aliases.

## 4. Case identity and determinism

Each case ID is derived from SHA-256 over deterministic JSON containing case type and evidence:

`IRV- + uppercase(first 20 hex characters of SHA256(canonical case JSON))`

The case ID must not depend on wall-clock time, random values, input iteration order, or external services.

Case ordering is by case type and case ID. Evidence collections are sorted before hashing where their order is not semantically meaningful.

Changing evidence must produce a different case ID. Rebuilding the same evidence must reproduce the same case ID.

## 5. Case record

Every case contains:

- `case_id`;
- `case_type`;
- `severity`;
- `status = PENDING_HUMAN_REVIEW`;
- `evidence`;
- `explanation`;
- `decision = null`.

The review queue contains total case count and counts by case type.

No decision history is written by this generator. A separate decision ledger is required for reviewed outcomes.

## 6. Fail-closed behavior

The engine rejects:

- an unsuccessful registry;
- missing registry collections;
- malformed document provenance;
- malformed declaration groups;
- malformed filename groups or filename occurrences.

On failure, no partial review queue is returned as a successful result.

Diagnostics use stable machine-readable codes:

- `IDV-REV-001`: unsuccessful registry input;
- `IDV-REV-002`: missing or malformed registry collection;
- `IDV-REV-003`: malformed document provenance;
- `IDV-REV-004`: malformed declaration candidate group;
- `IDV-REV-005`: malformed filename evidence group;
- `IDV-REV-006`: malformed filename occurrence.

## 7. Safety invariants

The following values must remain false in every successful result:

- `automatic_resolution_performed`;
- `namespace_equivalence_applied`;
- `canonical_document_selected`;
- `source_mutation_performed`.

Every case remains pending human review. The engine cannot approve an alias, select a canonical document, declare supersession, or modify source files.

## 8. Explicit limitations

Version 1.0.0 does not yet create cases for:

- equal titles across different documents;
- incoming or outgoing reference conflicts;
- contract incompatibility;
- broken cross-document links;
- unresolved subordinate-ID ownership;
- ambiguous range expansion;
- semantic equivalence beyond the narrow compact/full suffix review lead.

These require additional indexed evidence. The engine must not fabricate that evidence from missing fields.

## 9. Test obligations

Focused tests cover:

- duplicate exact declarations across paths;
- multiple declarations within one document;
- filename/declaration mismatch;
- same path with multiple content SHAs;
- compact/full namespace review lead without equivalence;
- pending human review status;
- no automatic resolution or source mutation;
- deterministic output under input permutation;
- fail-closed invalid input.

## 10. AL-AR04-238 gate

The existence of a review queue does not resolve the identifier registry. AL-AR04-238 remains blocked until all blocking identity collisions, namespace decisions, reference ambiguities, and interface dependencies have explicit reviewed dispositions.
