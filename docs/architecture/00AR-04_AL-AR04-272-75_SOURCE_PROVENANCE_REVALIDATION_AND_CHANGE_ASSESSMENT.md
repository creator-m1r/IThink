# AL-AR04-272-75 — Source Provenance Revalidation and Change Assessment

**Status:** implementation and focused test source added; 44 authored assertions NOT_RUN; EXP-199 has 145 scenarios, NOT_STARTED.

## 1. Purpose

AL-272-75 evaluates the present owner-visible state of every exact source ObjectRef captured by an immutable AL-272-74 provenance manifest. It creates a new append-only Memory Core assessment record. It never rewrites the DID, historical manifest, source object, or earlier assessment.

The assessment answers only:
- can the exact pinned revision still be resolved by its registered owner adapter?
- does the resolved canonical content hash still equal the hash pinned by the manifest?
- does the owner explicitly expose a current revision pointer?
- does the owner explicitly expose a lifecycle status that denotes revocation or access restriction?

It does not answer whether a scientific claim is true, whether a newer revision is better, or whether the DID should be invalidated/promoted.

## 2. Existing ownership contracts

AL-272-71 remains the only owner routing boundary:
- `OwnerAdapterRegistry::resolve(ObjectRef)` routes by exact owner ID;
- no fallback to Memory Core;
- no implicit latest-revision substitution;
- failed adapter results cannot carry resolved content;
- exact owner, ObjectRef and content hash are checked by the registry.

AL-272-75 consumes this existing read-only contract. It does not create a second owner registry, adapter loader, network client, cache or source database.

The Memory Core adapter now exposes two explicit metadata fields on successful exact resolution:
- `current_revision_id`: current record head as a positive integer;
- `lifecycle_status`: current record lifecycle string.

External adapters may expose the same fields. They are optional. Missing current-head metadata is not interpreted as equality with the pinned revision. Missing lifecycle metadata is not interpreted as active, approved, or unrevoked.

## 3. Input contract

Request has exactly:
- `manifest_ref`: ObjectRef owned by `memory_core`, type `derived_insight_provenance_manifest`, positive exact revision;
- `assessment_id`: caller-provided stable ID for this assessment record;
- `namespace`: Memory Core namespace;
- `assessed_at`: explicit UTC timestamp in `YYYY-MM-DDTHH:MM:SSZ`;
- `actor_id`: explicit actor identifier.

The manifest is resolved at its exact revision through OwnerAdapterRegistry. Its stored canonical hash is checked by MemoryCoreOwnerObjectAdapter. The manifest envelope must match the pinned ID and revision. Its AL-272-73 receipt digest is recomputed; receipt bindings must equal the manifest's input bindings. Each binding must have a valid exact ObjectRef, stable request/node IDs, unique object key, and SHA-256 expected content hash.

No request accepts a caller-supplied `verified`, `revoked`, `current`, or `trusted` boolean.

## 4. Per-source revalidation algorithm

For each unique manifest binding, in deterministic ObjectRef-key order:

1. Call the exact registered adapter once through OwnerAdapterRegistry.
2. Preserve the requested ObjectRef and owner result status.
3. If exact resolution fails, map the owner result to a bounded assessment state; do not retry against a latest revision.
4. If exact resolution succeeds, require exact returned ObjectRef and recompute SHA-256 from canonical returned content; the recomputed value must equal the adapter-supplied hash.
5. Compare the independently recomputed hash to the manifest's expected hash.
6. Read only the optional metadata keys `current_revision_id` and `lifecycle_status`. Invalid current revision metadata is an adapter contract violation.
7. Apply the status precedence below.
8. Persist only the assessment result, hashes, refs, status and diagnostics. Do not copy resolved source content into the assessment.

### 4.1 Status mapping

| Condition | Per-source status |
|---|---|
| exact owner adapter missing | `OWNER_ADAPTER_NOT_REGISTERED` |
| owner cannot be reached / read fails | `OWNER_UNAVAILABLE` |
| exact pinned revision not found | `PINNED_REVISION_NOT_FOUND` |
| owner returns another object type | `OWNER_OBJECT_TYPE_MISMATCH` |
| owner returns another revision | `OWNER_REVISION_MISMATCH` |
| adapter's own content integrity check fails | `OWNER_CONTENT_INTEGRITY_FAILURE` |
| adapter returns a valid hash different from pinned hash | `SOURCE_CONTENT_HASH_MISMATCH` |
| explicit lifecycle is revoked/withdrawn/retracted/deleted/invalidated | `SOURCE_REVOKED` |
| explicit lifecycle is access_revoked/access_withdrawn/restricted_access | `SOURCE_ACCESS_REVOKED` |
| current revision is below the pinned revision | `SOURCE_REVISION_REGRESSION` |
| source content exceeds the per-source or aggregate byte budget | `SOURCE_CONTENT_BUDGET_EXCEEDED` |
| current revision equals pinned revision | `SOURCE_REVISION_CURRENT` |
| current revision is greater than pinned revision | `SOURCE_REVISION_SUPERSEDED` |
| exact revision and hash match, but current head is not exposed | `PINNED_REVISION_INTACT_CURRENT_HEAD_UNKNOWN` |

Hash mismatch takes precedence over lifecycle/current-head interpretation. Explicit revocation takes precedence over revision-current/superseded classification. The exact revision may remain readable after revocation; availability does not erase the revocation state.

Unknown lifecycle strings are retained as metadata but never treated as revocation or approval. Unknown current-head state remains unknown.

### 4.2 Aggregate status precedence

1. `SOURCE_INTEGRITY_FAILURE`
2. `SOURCE_REVOKED`
3. `SOURCE_ACCESS_REVOKED`
4. `REVALIDATION_RESOURCE_BUDGET_EXCEEDED`
5. `REVALIDATION_INCOMPLETE`
6. `SOURCE_REVISION_UNAVAILABLE`
7. `OWNER_REVISION_REGRESSION`
8. `SOURCE_SET_CHANGED`
9. `ALL_PINNED_SOURCES_CURRENT`
10. `ALL_PINNED_REVISIONS_INTACT_CURRENT_HEAD_UNKNOWN`

An aggregate is a routing/attention state, not a scalar truth score. Individual source statuses remain available; a higher-precedence status does not erase lower-precedence findings.

## 5. Assessment record

Each call creates one new Memory Core record:
- record type: `source_provenance_assessment`;
- record ID: caller-provided `assessment_id`;
- initial revision: 1;
- lifecycle: candidate;
- content pins exact manifest ObjectRef, manifest content hash, dossier ObjectRef, dossier hash, batch snapshot digest, binding receipt digest, assessment timestamp/actor, sorted per-source findings and aggregate counts.

Repeated identical creation under the same assessment ID is idempotently verified by exact read-back. Reusing an assessment ID for different content is an identity conflict. A later assessment uses a new ID; prior assessment records are never revised or deleted.

The existing `MemoryRepository::storeRecord()` transaction writes the record, version and audit event. The service then reads exact revision 1 and verifies its canonical hash. If a post-commit read is uncertain, it returns an explicit uncertainty state and requires exact reread before retry.

No new SQL table, migration, typed projection, shadow registry or relation is introduced. The assessment's exact manifest reference is in its immutable content. A future indexing layer may add a local relation only after a separate schema/atomicity review.

## 6. Resource and deterministic constraints

- manifest canonical bytes: at most 4 MiB;
- input bindings: at most 2,500;
- one returned source payload: at most 8 MiB;
- total returned source payloads in one assessment: at most 16 MiB;
- assessment canonical bytes: at most 4 MiB;
- exact request field set; exact manifest field set; exact binding field set;
- no duplicate ObjectRef key, request ID or node ID;
- source results sorted by ObjectRef key;
- status-count map sorted by status;
- explicit assessment timestamp and actor; no hidden wall-clock dependency;
- no source content in persistent assessment;
- no retries, latest-ref fallback, network calls outside the registered adapter, or parallel reads implied to be atomic.

## 7. Historical and epistemic semantics

An assessment states only what the configured owner adapter returned at the supplied assessment time. It does not prove that the owner is authoritative, that metadata is honest, or that a source is scientifically reliable.

- `SOURCE_REVISION_SUPERSEDED` does not replace the pinned revision.
- `PINNED_REVISION_NOT_FOUND` does not prove deletion or revocation; it may reflect retention or access policy.
- `SOURCE_REVOKED` requires an explicit owner lifecycle signal.
- `SOURCE_ACCESS_REVOKED` requires an explicit owner access lifecycle signal.
- `CURRENT_HEAD_UNKNOWN` must not be collapsed into current or superseded.
- a hash match proves byte/canonical-content consistency only, not truth.
- old DID and manifest snapshots remain unchanged and historically interpretable.

AL-272-75 does not invalidate dependent knowledge automatically. It does not rewrite derived insights, rerun reasoning, authorize experiments, or promote/demote canonical claims. A later dependency impact analysis and human/specialist review are separate stages.

## 8. Failure codes

- `PROVENANCE_REVALIDATION_REQUEST_INVALID`
- `PROVENANCE_MANIFEST_UNAVAILABLE`
- `PROVENANCE_MANIFEST_INVALID`
- `PROVENANCE_REVALIDATION_RESOURCE_BUDGET_EXCEEDED`
- `PROVENANCE_ASSESSMENT_PERSISTENCE_REJECTED`
- `PROVENANCE_ASSESSMENT_IDENTITY_CONFLICT`
- `PROVENANCE_ASSESSMENT_COMMITTED_READBACK_UNVERIFIED`
- `PROVENANCE_ASSESSMENT_COMMIT_OUTCOME_UNCERTAIN`
- `PROVENANCE_REVALIDATION_INTERNAL_ERROR`

## 9. Acceptance invariants

1. The input manifest is read by exact owner-qualified ObjectRef.
2. Manifest owner/type/stable ID/revision must match its envelope.
3. Manifest content hash is verified before processing.
4. AL-272-73 receipt digest is recomputed.
5. Receipt bindings and manifest input bindings are byte-canonically equal.
6. Each unique pinned source is resolved exactly once.
7. No latest revision is substituted for a missing pinned revision.
8. Hash mismatch is distinct from owner unavailability and source revocation.
9. Revocation is recognized only from an explicit supported lifecycle signal.
10. Access revocation is distinct from source revocation.
11. Superseded means a newer head is explicitly reported; old revision remains pinned.
12. Missing current-head metadata remains unknown.
13. Invalid current-head metadata is a contract violation.
14. Owner errors and missing adapters remain visible per source.
15. Assessment source rows and status counts are deterministically ordered.
16. External source payloads are not persisted.
17. Every assessment is a new immutable candidate Memory Core record.
18. Duplicate assessment ID with different content is rejected.
19. Assessment read-back verifies exact revision and canonical hash.
20. Historical DID and manifest records are never changed.
21. Scientific validation remains NOT_PERFORMED.
22. Canonical promotion remains NOT_PROMOTED.
23. Dossier mutation remains NOT_ATTEMPTED.
24. Execution authorization remains NOT_AUTHORIZED.
25. Cross-owner atomicity is never claimed.
26. No SQL migration or parallel provenance store is introduced.

## 10. Implementation and verification state

Implementation: `AGI_php/src/Analysis/ProvenanceRevalidationService.php`; adapter metadata extension: `AGI_php/src/Ownership/MemoryCoreOwnerObjectAdapter.php`; focused test source: `AGI_php/tests/al272_75_source_provenance_revalidation.php` (44 assertions, NOT_RUN). EXP-199 has 145 unique scenarios, all NOT_STARTED. PHP lint/tests remain NOT_RUN until the repository source and SQLite PDO driver are available in the execution environment. CI is NOT_INVOKED.
