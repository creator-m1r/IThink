# IThink Identity Candidate Registry Contract

**Contract ID:** AL-AR04-IDV-REG-001  
**Version:** 1.0.0  
**Status:** IMPLEMENTED IN PART — exact-token candidate grouping and focused tests added; full workflow result pending.  
**Implementation:** `AGI_php/src/Identity/IdentityCandidateRegistry.php`

## 1. Purpose

The registry aggregates successful document identity extraction results into candidate groups while preserving collisions and provenance.

It is not a canonical identity resolver. It answers only:

- which exact raw identifiers were declared;
- which source document versions declared each exact raw identifier;
- how many distinct source document versions are represented;
- which identifier-like tokens occur in filenames independently of declarations.

It must not decide which candidate is authoritative.

## 2. Source document identity

A source document version is identified for aggregation by:

`SHA256(source_path + NUL + source_blob_sha)`

The path and blob SHA are both retained in output. Two different paths with the same content SHA remain distinct source documents. Two versions of the same path with different blob SHAs remain distinct source document versions.

Repeated references to the same source path and same blob SHA share the same document key. The registry does not infer a rename or revision relation from these facts.

## 3. Declaration grouping

Grouping key is the exact `raw_token` string from a declaration occurrence.

No normalization is allowed during grouping:

- `AL-215` and `AL-AR04-215` are different groups;
- case variants are not silently normalized;
- leading zeros or suffix forms are not rewritten;
- subordinate identifiers remain separate literal tokens.

Every declaration occurrence is retained with:

- document key;
- source path;
- source blob SHA;
- occurrence ID;
- declaration role;
- line and column;
- byte offset.

For each exact token, the registry records a sorted list of distinct document keys and a distinct document count.

## 4. Candidate statuses

- `SINGLE_DOCUMENT_CANDIDATE`: the exact raw token was declared by one distinct source document version.
- `MULTIPLE_DOCUMENT_CANDIDATES`: the exact raw token was declared by more than one distinct source document version.

These labels describe the observed candidate set only. They do not mean the single candidate is canonical or that multiple candidates are accidental duplicates.

The group always remains `resolution = UNRESOLVED` and `canonical_document_selected = false`.

## 5. Filename evidence

Filename identifiers are grouped separately in `filename_evidence_groups`.

Every filename occurrence must retain `automatic_declaration = false`. Filename evidence must never be merged into the declaration group as if it were a declaration.

A mismatch between declared ID and filename ID is useful evidence for a later review queue, not permission to rewrite either value.

## 6. Determinism

For the same set of extraction results, output ordering must be deterministic and independent of input array order.

Required ordering:

1. documents by document key;
2. declaration groups by exact raw token;
3. document keys lexicographically;
4. declaration occurrences by source path, blob SHA, byte offset, and occurrence ID;
5. filename groups by exact raw token;
6. filename occurrences by source path and blob SHA.

No timestamps, random values, remote calls, or filesystem iteration order may influence output.

## 7. Fail-closed input contract

Every input must be a complete successful extraction result with source path, source blob SHA, declaration list, and filename candidate list.

Malformed provenance, malformed declaration occurrences, malformed filename candidates, or a failed extraction result abort the registry build. The implementation returns no partial groups as a successful result.

## 8. Explicit non-goals

This registry does not:

- resolve namespace aliases;
- equate compact and canonical IDs;
- select a canonical document;
- infer duplicate versus revision versus parallel specification;
- infer supersession;
- create dependency graph edges;
- inspect the repository independently;
- rename or rewrite source files;
- unblock AL-AR04-238.

## 9. Test obligations

The focused test suite must cover:

- two paths declaring the same ID;
- same path with different blob SHAs;
- compact and canonical IDs remaining separate;
- filename mismatch retained separately;
- deterministic output under input permutation;
- failed or malformed extraction rejected fail-closed;
- canonical selection remaining disabled.

## 10. Safety invariant

A candidate group is an evidence aggregation structure, not a decision. Any future resolution must be a separately recorded review decision citing the source blob SHA and declaration occurrences for every affected candidate.
