# AL-AR04-272-74 — Cross-owner DID Persistence and Provenance Manifest

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-68 (atomic candidate DID persistence), AL-272-71 (owner adapters), AL-272-72 (multi-owner resolution batch), AL-272-73 (evidence snapshot verification and DID input binding)  
**Implementation owner:** IThink\AgiPhp\Analysis\CrossOwnerDossierPersistenceService and a narrowly scoped atomic primitive in IThink\AgiPhp\Memory\MemoryRepository  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** repository primitive, orchestration service and focused test source added; execution verification pending  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Purpose

AL-272-74 persists the exact provenance contract for a Derived Insight Dossier (DID) whose inputs may be owned by multiple independent subsystems. It preserves ownership boundaries while making the source manifest durable, immutable, revision-addressable and transactionally coupled to the DID revision.

The mechanism persists **references and integrity attestations**, not external source payloads. It must never create a shadow copy of an AL-050 source, AL-113 entity, AL-131 hypothesis, AL-272-38 causal result, AL-272-40 statistical result, AL-272-42 proof, or any other external owner object.

The primary invariant is:

> A committed DID revision and its exact provenance manifest either both become durable in Memory Core in one transaction, or neither becomes visible as committed.

This is atomicity of local persistence only. It does not imply a globally atomic read across owner systems, synchronized source revisions, continuing availability, scientific truth, or owner authorization beyond the exact adapter response already verified by AL-272-73.

## 2. Problem established by schema inspection

The existing database/schema/001_memory_core.sql contains append-only memory_record_versions, memory_relations with foreign keys from both endpoints to memory_records, and append-only memory_events. It has no endpoint revision columns in memory_relations.

MemoryRepository::storeRecordWithRelations() is intentionally restricted to derived_insight_dossier and memory_core input references. It verifies exact Memory Core revisions and hashes, then atomically writes the dossier version and revision-scoped local input relation projections. It cannot place an external stable ID in memory_relations.to_record_id, because the foreign key requires a local memory_records row. This restriction is correct and MUST NOT be weakened by fabricating external Memory Core records.

AL-272-74 therefore introduces a **Memory Core-owned provenance manifest record**, linked to the DID by an ordinary local relation. The manifest contains exact external ObjectRefs and owner attestations as metadata. It is not a replica of the source objects.

No new table, migration, external-object shadow record, cache, or second database is required.

## 3. Ownership boundaries

| Responsibility | Canonical owner | AL-272-74 behavior |
|---|---|---|
| External source payload and source identity | Original owner (e.g. AL-050) | Persist ObjectRef and content hash only |
| Exact owner revision resolution | AL-272-71 | Consume the already resolved, registry-mediated result |
| Multi-owner batch manifest | AL-272-72 | Preserve batch identity, revision and snapshot digest |
| DID input-to-node binding | AL-272-73 | Require its accepted receipt; do not redo or bypass the gate |
| DID structure and epistemic typing | AL-272-69 | Require prior structural validation evidence from the assembly workflow; do not claim scientific validation |
| DID graph and derivation semantics | AL-272-67 | Preserve unchanged DID envelope |
| Local Memory Core record/version persistence | AL-272-68 / MemoryRepository | Use the existing canonical store and extend only its atomic transaction boundary |
| Cross-owner provenance manifest | AL-272-74 | Persist references, hashes, exact revisions and binding receipt |
| Current source availability/revocation assessment | Each owner; later AL-272-75 | Never rewrite historical manifest; record later assessments separately |
| Scientific truth and canonical promotion | Domain owners / governance | Not performed; candidate remains candidate |

## 4. Object model

### 4.1 DID record

The existing derived_insight_dossier Memory Core record remains the authoritative persisted DID envelope. Its immutable memory_record_versions row contains the exact DID content and canonical SHA-256 hash.

### 4.2 Provenance manifest record

A separate Memory Core record is introduced with:

- record_type = derived_insight_provenance_manifest;
- status = candidate;
- one stable record_id per DID identity;
- append-only versions, one exact manifest revision per persisted DID revision;
- canonical JSON content and SHA-256 content hash;
- no copied external source payloads.

The manifest record is an internal provenance index, not a new canonical fact store. It is owned by Memory Core and is meaningful only as the provenance companion of the exact DID record revision. Its stable record ID remains the same across DID revisions; its Memory Core version number advances in lockstep with the DID version for records created through AL-272-74. Legacy DID records without a manifest require a separately governed bootstrap procedure and are not silently backfilled by this API.

### 4.3 Local relation

One memory_relations row connects the DID record to the manifest record:

- relation_type = derived_insight_has_provenance_manifest;
- from_record_id is the DID record ID;
- to_record_id is the manifest record ID;
- context_json pins dossier_revision, manifest_revision, dossier_content_hash, and manifest_content_hash;
- evidence_json records the AL-272-73 binding receipt reference and digest.

The local relation is append-only. A later DID revision gets a new relation row and a new exact manifest revision. Earlier relation rows remain intact.

### 4.4 External references

Each required input entry in the manifest records exactly:

- request_id;
- owner_id;
- object_type;
- stable_id;
- positive integer revision_id;
- canonical SHA-256 content_hash;
- epistemic_type;
- DID input role;
- bound node_id;
- resolution status RESOLVED;
- exact batch snapshot reference and digest.

The ObjectRef tuple is never flattened into an unqualified stable ID. The owner ID is mandatory. The revision is mandatory. No latest, current, alias, or floating reference is permitted.

The manifest MUST NOT include source payloads, excerpts, binary data, owner-private metadata, credentials, access tokens, or unrequested fields returned by adapters.

## 5. Manifest schema

Manifest schema version: 1.0.0.

Required top-level fields:

- manifest_schema_version;
- manifest_id;
- manifest_revision;
- dossier_ref;
- dossier_content_hash;
- batch_ref;
- batch_snapshot_sha256;
- binding_receipt;
- binding_receipt_sha256;
- consistency_model;
- inputs;
- optional_unresolved_request_ids;
- optional_unused_request_ids;
- created_by;
- change_reason.

dossier_ref contains the exact Memory Core owner, object type, stable record ID and committed dossier revision. dossier_content_hash equals the hash of the exact persisted DID version, not a later current projection.

batch_ref pins the batch ID, batch revision and knowledge snapshot ID. batch_snapshot_sha256 pins the exact AL-272-72 batch output.

binding_receipt is the complete AL-272-73 accepted receipt, which contains references and hashes but no source payload. binding_receipt_sha256 is independently recomputed before storage. Its dossier_ref.dossier_content_sha256 must equal the canonical hash of the exact DID envelope being persisted.

inputs is a deterministic list sorted by exact ObjectRef tuple and then request ID. Each entry is derived from one and only one AL-272-73 binding. The persisted manifest does not infer a new owner or change an epistemic type.

consistency_model MUST equal PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER. No local persistence transaction may upgrade this to global atomicity.

The manifest uses a closed schema. Unknown fields, duplicate input bindings, duplicate request IDs, duplicate ObjectRefs where the DID schema forbids them, malformed hashes, non-integer revisions, unresolved required inputs, or receipt/dossier mismatch are rejected before opening a database transaction.

## 6. Atomic repository operation

Add a narrowly scoped MemoryRepository operation conceptually named:

    storeDossierWithProvenanceManifest(
        array $dossierRecord,
        array $localInputRelations,
        array $manifestRecord,
        array $manifestRelation
    ): array

The implementation MUST be one repository-owned transaction, not a sequence of public repository calls.

### 6.1 Pre-transaction validation

Before BEGIN:

1. Validate dossier record identity, namespace, type, candidate lifecycle and expected current revision using AL-272-68 rules.
2. Validate manifest record identity, namespace, exact type and candidate lifecycle.
3. Validate that manifest dossier_ref points to the exact dossier stable ID and expected next dossier revision.
4. Recompute canonical DID content hash and manifest content hash.
5. Verify the manifest dossier_content_hash equals the DID content hash.
6. Recompute and verify the AL-272-73 receipt digest from its canonical receipt body.
7. Verify receipt status, service ID, binding count, exact dossier reference and exact DID digest.
8. Verify each manifest input is a one-to-one projection of a receipt binding.
9. Verify all local Memory Core input relations with the existing AL-272-68 exact historical revision and hash checks.
10. Reject external ObjectRefs from the SQL input relation list. They belong only in the manifest.
11. Verify deterministic relation IDs and reject collisions.
12. Enforce payload, input-count, relation-count and total-manifest byte budgets.

The repository primitive repeats integrity checks that protect persistence boundaries. It does not trust a caller-provided verified=true flag.

### 6.2 Transaction

Within one transaction:

1. Resolve the explicitly provisioned namespace(s).
2. Read current DID and manifest versions.
3. Apply optimistic concurrency checks to both records.
4. Create or append the DID version as candidate.
5. Create or append the manifest version as candidate.
6. Insert local Memory Core input relation projections.
7. Insert the DID-to-manifest relation with exact revision/hash context.
8. Append audit events for both record writes and provenance linkage.
9. Commit once.

Any error before successful commit rolls back both records, all relations and all events.

No network or owner adapter call is allowed inside the transaction. External reads must already have completed through AL-272-71/72/73. No transaction may remain open while waiting on a remote owner.

### 6.3 Idempotence and concurrency

- Same DID identity, same DID content hash, same manifest hash and same relation envelope return UNCHANGED after exact read-back.
- Same DID content but different manifest content is a provenance conflict, not an unchanged write.
- Same manifest content with different DID content is a dossier revision, not a manifest-only mutation.
- New DID revision requires the expected current DID revision.
- New manifest revision requires the expected current manifest revision.
- A mismatch in either optimistic concurrency token rejects the entire write.
- Reusing a relation ID with different endpoints or context is a hard conflict.
- A retry after COMMIT_OUTCOME_UNCERTAIN must reread the exact DID and manifest revisions before deciding whether to retry.
- A committed write with failed read-back returns COMMITTED_READBACK_UNVERIFIED; it MUST NOT be reported as a failed write or blindly repeated.

### 6.4 Read-back

After commit, independently read exact DID and manifest revisions, recompute both content hashes, and read the local relations for the exact DID revision. Verify:

- exact DID version and hash;
- exact manifest version and hash;
- manifest points to exact DID revision and hash;
- exact AL-272-73 receipt digest and DID digest;
- exact DID-to-manifest relation;
- exact local input relation set;
- no missing or extra relation rows for the revision.

A read-back mismatch is COMMITTED_READBACK_UNVERIFIED, with recovery action REREAD_EXACT_DID_AND_MANIFEST_REVISIONS_BEFORE_RETRY.

## 7. Lifecycle and historical semantics

The DID and manifest remain candidate. Persistence is not scientific validation, peer review, proof validation, experiment execution authorization, or canonical promotion.

A provenance manifest is a historical statement:

> At the recorded resolution operation, the named owner adapter returned this exact object reference and content hash, and AL-272-73 accepted its binding to this DID revision.

It is not a guarantee that the owner still exposes the object, that access will remain available, or that the object has not later been withdrawn, superseded or reclassified.

Historical DID and manifest revisions are never edited to reflect current owner state. A later source check belongs to a separate revalidation assessment and must create a new append-only assessment record/revision. The historical manifest continues to describe what was resolved at its original time.

## 8. Failure model

Stable failure families:

- DID_PROVENANCE_MANIFEST_SCHEMA_INVALID;
- DID_PROVENANCE_RECEIPT_INVALID;
- DID_PROVENANCE_RECEIPT_DIGEST_MISMATCH;
- DID_PROVENANCE_DOSSIER_BINDING_MISMATCH;
- DID_PROVENANCE_BATCH_BINDING_MISMATCH;
- DID_PROVENANCE_INPUT_SET_MISMATCH;
- DID_PROVENANCE_EXTERNAL_RELATION_FORBIDDEN;
- DID_PROVENANCE_MANIFEST_IDENTITY_CONFLICT;
- DID_PROVENANCE_MANIFEST_REVISION_CONFLICT;
- DID_PROVENANCE_STALE_DOSSIER_REVISION;
- DID_PROVENANCE_STALE_MANIFEST_REVISION;
- DID_PROVENANCE_RELATION_CONFLICT;
- DID_PROVENANCE_RESOURCE_BUDGET_EXCEEDED;
- DID_PROVENANCE_COMMIT_OUTCOME_UNCERTAIN;
- DID_PROVENANCE_COMMITTED_READBACK_UNVERIFIED.

No failure may silently downgrade an external input to a local Memory Core input, drop an input, replace a revision, copy source content, or return an accepted receipt after an incomplete write.

## 9. Resource budgets

Initial absolute limits (configurable downward, never upward without architecture revision):

- DID payload: 8 MiB;
- provenance manifest: 4 MiB;
- binding receipt: 2 MiB;
- required input bindings: 2,500;
- local input relation projections: 2,500;
- optional request IDs: 2,500;
- total provenance entries: 5,000.

Reject before transaction when the canonical serialized size or collection ceiling is exceeded. Measure UTF-8 bytes of canonical JSON, not character count.

## 10. Explicit non-goals

AL-272-74 does not:

- make external owner reads globally atomic;
- resolve owner objects or call adapters;
- fetch or copy external source payloads;
- create shadow Memory Core records for external objects;
- add a SQL table or migration;
- modify or delete historical DID/manifest versions;
- infer that an owner revision is still current;
- autonomously revalidate source availability;
- mark any claim true, validated, approved or canonical;
- promote the DID;
- authorize experiments or execution;
- bypass AL-272-69, AL-272-70, AL-272-71, AL-272-72 or AL-272-73.

## 11. Integration sequence

1. AL-272-70 assembles and structurally validates the DID candidate.
2. AL-272-71/72 resolves exact owner objects and produces the pinned batch.
3. AL-272-73 verifies the batch and binds exact required inputs to DID nodes.
4. AL-272-74 builds the provenance manifest from the accepted receipt and exact DID.
5. MemoryRepository atomically persists the DID, manifest, local relation projections and audit events.
6. Exact read-back verifies the complete local persistence unit.
7. The caller receives a receipt describing persistence outcome, not scientific truth.

No owner call occurs after the binding receipt and before commit unless the entire operation is restarted with a new pinned batch and a new receipt. The repository transaction itself contains no external calls.

## 12. Acceptance invariants

1. Every persisted cross-owner DID revision has exactly one exact provenance manifest revision.
2. The manifest is linked to the DID through a local append-only relation.
3. The manifest references the exact DID revision and content hash.
4. The manifest embeds the exact accepted AL-272-73 receipt and its recomputed digest.
5. The receipt pins the same DID content hash and batch snapshot digest.
6. Every required DID input has exactly one manifest binding.
7. Every manifest binding maps to exactly one DID input and one persisted graph node.
8. Every external ObjectRef retains owner, type, stable ID and positive exact revision.
9. Every content hash is SHA-256 over canonical content and is never treated as proof of truth.
10. No external source payload is persisted in the manifest.
11. External ObjectRefs never appear as memory_relations.to_record_id.
12. Local Memory Core relation projections are verified against exact local historical revisions.
13. DID, manifest, relations and audit events commit or roll back together.
14. Optimistic concurrency is enforced for both DID and manifest records.
15. A repeated identical write is idempotent and verified by read-back.
16. A changed manifest cannot be reported as unchanged merely because the DID content is unchanged.
17. Historical manifests are immutable and never rewritten after source withdrawal.
18. Global cross-owner atomicity is never claimed.
19. Candidate lifecycle is retained; no scientific validation or promotion occurs.
20. No schema migration, second database or shadow source registry is introduced.

## 13. Implementation and verification state

Implementation source added: MemoryRepository::storeDossierWithProvenanceManifest() and Analysis/CrossOwnerDossierPersistenceService::persist(). The repository boundary rechecks the closed AL-272-73 receipt schema, canonical receipt digest, exact binding rows, manifest schema, stable manifest identity, dual optimistic concurrency, same-revision relation uniqueness and post-commit read-back. The service enforces a one-to-one mapping between receipt bindings and local Memory Core input projections; external ObjectRefs remain only in the manifest. The focused harness contains 57 authored assertions and uses a structurally valid AL-272-69 dossier fixture. PHP lint and tests remain NOT_RUN; CI remains NOT_INVOKED.
