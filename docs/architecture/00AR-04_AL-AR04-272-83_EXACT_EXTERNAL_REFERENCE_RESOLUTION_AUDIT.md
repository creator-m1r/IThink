# AL-AR04-272-83 — Exact External Reference Resolution Audit

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-74, AL-272-81, AL-272-82.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-272-83 adds an immutable audit record for checking the exact references pinned by a verified scientific assessment snapshot. It covers:
- DID references in both verified and unresolved assessment collections;
- exact dependency-manifest references and hashes;
- explicit resolver outcomes for each pinned ObjectRef;
- separate dimensions for availability, exact identity, content integrity and owner-origin evidence.

Implementation:
- AGI_php/src/Analysis/ExactExternalReferenceResolutionAuditService.php
- AGI_php/tests/al272_83_exact_external_reference_resolution_audit.php

The service consumes resolver observations supplied by an owner-specific adapter. It does not implement network transport, discover endpoints, authenticate to external owners, or perform automatic retries. This separation keeps transport policy outside the deterministic audit core and allows adapters to be independently reviewed.

## 2. Research basis

### W3C PROV Constraints

PROV treats changing states as distinct entities with distinct identifiers and lifetimes; it models derivation and invalidation events rather than silently rewriting an entity's prior state. AL-272-83 therefore records a time-bounded observation against an exact pinned ObjectRef and does not rewrite the snapshot that originally contained that reference.

Source: https://www.w3.org/TR/prov-constraints/

### RFC 9530 — HTTP Digest Fields

RFC 9530 defines HTTP Content-Digest and Repr-Digest for integrity checks over message content and representations. It also distinguishes integrity checking from authentication, authorization and privacy. AL-272-83 adopts the separation: a matching SHA-256 digest supports a content-integrity finding, but it does not prove who supplied the bytes or whether the underlying claim is true.

Source: https://www.rfc-editor.org/rfc/rfc9530.html

### RFC 9110 — HTTP Semantics

RFC 9110 distinguishes 404 Not Found (which does not establish permanence), 410 Gone (likely permanent unavailability), 403 Forbidden (access refused), 503 Service Unavailable (temporary inability), and 504 Gateway Timeout (upstream timeout). AL-272-83 preserves these outcomes as distinct statuses and rejects contradictory outcome/status-code pairs.

Source: https://www.rfc-editor.org/rfc/rfc9110.html, Sections 15.5 and 15.6.

## 3. Inputs and exact reference set

The audit first calls ScientificAssessmentSnapshotPersistenceService::readExact(snapshot_ref, snapshot_content_hash). If the exact snapshot is missing, changed, or structurally invalid, no audit record is written.

Expected references are derived only from that verified snapshot:
1. verified_dossiers[].object_ref and content_hash;
2. unresolved_dossiers[].object_ref and any available content_hash;
3. provenance.dependency_manifests[].object_ref and content_hash.

Every ObjectRef must have exactly four fields:
- owner_id;
- object_type;
- stable_id;
- revision_id.

The four-field canonical reference key is SHA-256 over Memory Core canonical JSON. Duplicate references in the source snapshot are rejected. An observation for an unpinned reference is rejected. Multiple observations for the same exact reference are rejected. A missing observation is retained as NOT_ATTEMPTED; it is never silently omitted.

## 4. Observation envelope

Each supplied observation contains:
- exact pinned object_ref;
- outcome;
- observed_object_ref when a representation was returned;
- observed_content_hash when available;
- owner_origin (OWNER_ASSERTED, UNCONFIRMED, NOT_ASSESSED);
- non-empty resolver_id;
- transport_status where applicable;
- observed_at;
- optional diagnostic code.

Unknown fields are rejected. An owner assertion is recorded as ASSERTED_NOT_VERIFIED; it cannot increment the owner-origin-confirmed count. This service does not yet verify owner signatures or cryptographic attestations. No observation can claim cryptographically confirmed origin through a caller-supplied boolean/string.

## 5. Independent result dimensions

For each pinned reference, the audit records:

### Availability
- AVAILABLE;
- NOT_FOUND;
- GONE;
- FORBIDDEN;
- TEMPORARILY_UNAVAILABLE;
- TIMEOUT;
- OWNER_UNREACHABLE;
- UNSUPPORTED_RESOLVER;
- MALFORMED_RESPONSE;
- NOT_ATTEMPTED.

### Exact identity
- EXACT_MATCH;
- MISMATCH;
- NOT_ASSESSED.

The returned ObjectRef is compared field-for-field to the pinned four-field reference. Returning a newer revision is a mismatch; it is never accepted as a substitute.

### Content integrity
- MATCH;
- MISMATCH;
- EXPECTED_HASH_UNAVAILABLE;
- OBSERVED_HASH_UNAVAILABLE;
- NOT_ASSESSED.

The returned digest is compared with the digest pinned by the snapshot. A matching digest does not authenticate the owner and does not validate scientific meaning.

### Owner origin
- ASSERTED_NOT_VERIFIED;
- UNCONFIRMED;
- NOT_ASSESSED.

owner_origin_confirmed remains zero until a separate cryptographic attestation verifier exists and its result is itself evidence-bound. The current service deliberately refuses to infer owner authenticity from TLS, HTTP success, a resolver label or an owner-provided claim.

## 6. HTTP outcome consistency

When an HTTP status is supplied, the outcome must be consistent:
- EXACT_REVISION_RETURNED: 2xx;
- NOT_FOUND: 404;
- GONE: 410;
- FORBIDDEN: 403 or 404 (servers may conceal a forbidden resource);
- TEMPORARILY_UNAVAILABLE: 503;
- TIMEOUT: no status, 408 or 504.

Other transport-only outcomes require no HTTP status in this version. This is a conservative adapter contract, not a complete HTTP client implementation. A 404 is not converted into permanent deletion; only the distinct 410 observation maps to GONE.

## 7. Persistence and reproducibility

The audit body includes:
- exact source snapshot ObjectRef and content hash;
- snapshot digest and assessment digest;
- sorted per-reference observations;
- explicit coverage and result counts;
- separate summary values for availability, identity, integrity and owner-origin evidence;
- actor and caller-supplied audit run ID;
- explicit no-scientific-validation/no-truth-change/no-promotion/no-approval/no-dispatch/no-execution-authority markers.

The canonical audit body is hashed. Its digest determines the stable ERAR-<sha256> record ID. The audit is written to the existing Memory Core using record type external_reference_resolution_audit and namespace analysis/reference_resolution_audits. Exact revision 1 is read back and checked against both content hash and audit digest. Repeated identical submissions are idempotent. No new SQL table, migration or parallel registry is introduced.

observed_at and audit_run_id are part of the immutable evidence. Repeating an audit at another time produces a distinct audit entity, even when the results are identical.

## 8. Resource limits

- Maximum expected references: 70,000 (20,000 dossier references + 50,000 manifest references).
- Maximum supplied observations: 70,000.
- Maximum canonical audit body: 64 MiB.

A larger source set or payload is rejected before persistence. No silent truncation is permitted.

## 9. Authority and interpretation boundaries

The service:
- does not fetch remote resources or follow redirects;
- does not retry, mutate remote records, or change external owner state;
- does not substitute latest revisions;
- does not infer a missing resource from a timeout, access denial or resolver outage;
- does not treat an owner assertion as cryptographic proof;
- does not change DID content, assessment snapshots, claim truth or evidence weight;
- does not perform scientific validation;
- does not approve, dispatch, authorize execution or promote canonical knowledge.

An audit with complete observation coverage can still contain unavailable references, identity mismatches or hash mismatches. Completeness means every pinned reference has an explicit outcome, not that every reference passed.

## 10. Validation

- Focused harness: AGI_php/tests/al272_83_exact_external_reference_resolution_audit.php.
- Authored assertions: 36 (NOT_RUN).
- EXP-207: 36 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions/CI: NOT_INVOKED.

The harness reuses the AL-272-82 verified SQLite snapshot fixture, then exercises the AL-272-83 audit. Authored assertions are not execution evidence.
