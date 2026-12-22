# AL-AR04-272-73 — Evidence Snapshot Verification and DID Input Binding

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-65, AL-272-67, AL-272-69, AL-272-70, AL-272-71, AL-272-72  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** architecture and source added to existing draft branch; execution NOT VERIFIED  
**Canonical storage:** none  
**Mutation:** none

## 1. Purpose

AL-272-73 verifies that an immutable AL-272-72 owner-resolution batch snapshot actually binds every persisted input declared by a Derived Insight Dossier (DID) to the exact owner response, content hash and unique explanatory graph node claimed by the dossier.

It is a deterministic, read-only integrity and binding gate between a multi-owner resolution receipt and a structurally valid DID envelope. It prevents a syntactically valid ObjectRef or internally self-consistent DID hash from being mistaken for proof that the referenced owner object was actually resolved.

For every dossier input it verifies:
1. Exactly one required request exists for the exact ObjectRef.
2. That request resolved successfully.
3. Requested and resolved ObjectRefs match field-by-field.
4. Caller-pinned expected hash matches the DID input hash.
5. Actual owner hash matches both values.
6. Canonical returned content reproduces that hash.
7. Exactly one persisted DID graph node represents the input.
8. The node preserves exact ObjectRef, hash and epistemic type.
9. The batch snapshot digest independently recomputes.

## 2. Why a new gate is required

AL-272-69 is a pure structural validator. It verifies ObjectRef shape, hash syntax, input/node agreement and graph structure, but deliberately does not resolve external owners or verify stored owner content. A syntactically valid but substituted digest can therefore remain internally consistent inside an otherwise valid DID.

AL-272-72 resolves exact owner objects and emits a deterministic snapshot manifest. Its output must be independently checked before it is treated as the source of truth for DID input binding. A successful batch status alone is not sufficient: the integrator recomputes the snapshot digest, checks exact request/result/object joins and recomputes each content digest.

AL-272-70 currently supports Memory Core inputs only. It explicitly returns OWNER_ADAPTER_REQUIRED for external owners. AL-272-73 does not weaken this restriction, rewrite AL-272-70 or copy external source payloads into Memory Core. It verifies and binds provenance only. A later storage stage must define an owner-neutral relation representation and explicit atomicity policy before external-owner provenance can be persisted through AL-272-68/70.

## 3. Ownership boundaries

| Responsibility | Canonical owner | AL-272-73 behavior |
|---|---|---|
| Source identity, payload and source provenance | AL-050 / owning source system | Verify exact returned owner object; do not certify authenticity |
| Canonical entity and relation identity | AL-113 / AL-272-41 | Preserve ObjectRef; do not mint or mutate entities |
| DID graph and epistemic type | AL-272-67; structure checked by AL-272-69 | Verify persisted node binding; do not generate graph |
| Owner-specific exact resolution | AL-272-71 | Consume its registry-mediated batch output only |
| Batch receipt and consistency model | AL-272-72 | Independently recompute receipt integrity |
| DID structural validation | AL-272-69 | Not invoked by this verifier |
| DID assembly/persistence | AL-272-70 / AL-272-68 | Not invoked |
| Evidence snapshot verification and input binding | AL-272-73 | Verify, join, compare, report |

No new owner registry, canonical knowledge database, provenance ledger, graph store, SQL table, cache or source mirror is introduced.

## 4. Public API and input boundary

Source:
AGI_php/src/Analysis/EvidenceSnapshotIntegrationService.php

Public operation:
IThink\AgiPhp\Analysis\EvidenceSnapshotIntegrationService::verifyAndBind(array $dossier, array $batchSnapshot): array

The service is injected with no database, network client, LLM or persistence dependency. It uses the existing MemoryRepository::encodeCanonical() function solely for deterministic canonical serialization, not to read or mutate Memory Core.

The service accepts the exact dossier envelope and exact AL-272-72 response. It does not accept a separately authored mapping table: mappings are derived from exact ObjectRef equality and batch request/object keys, avoiding a third source of potentially contradictory identity claims.

The service does not mutate either argument.

## 5. Batch receipt verification

Before joining a dossier input, the service validates:
- service_id equals AL-AR04-272-72;
- supported policy_version equals 1.0.0;
- exact consistency_model equals PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER;
- batch reference has non-empty batch ID, positive integer batch revision and non-empty snapshot ID;
- recognized aggregate status and coherent completeness booleans;
- list-shaped request manifest, request results and object results;
- unique request IDs and unique object keys;
- strict field allowlists for batch records;
- deterministic request/result/object correspondence;
- resource counters and declared maximums;
- snapshot_sha256 is present and lowercase SHA-256;
- canonical body hash matches after removing only outer receipt fields: service_id, snapshot_sha256, scientific_validation, canonical_promotion and execution_authorization.

The verifier never trusts a digest merely because it is syntactically valid. It rebuilds the exact AL-272-72 canonical body and recomputes SHA-256.

Supported aggregate statuses:
- COMPLETE: all requests resolved and required set complete;
- COMPLETE_WITH_OPTIONAL_FAILURES: required set complete, at least one optional request unresolved.

INCOMPLETE_REQUIRED_FAILURES, RESOURCE_BUDGET_EXCEEDED, INVALID_REQUEST, BATCH_INTERNAL_ERROR and unknown statuses are rejected. A batch with unresolved optional requests may be accepted only if none is needed by the dossier; those optional failures remain visible in the verification receipt.

The consistency model must remain PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER. A batch digest proves integrity of the returned manifest, not simultaneous reads, global currentness, owner authenticity or truth.

## 6. Exact request and object joins

AL-272-72 produces three related collections:
- request_manifest: request IDs, required flags, exact ObjectRefs, object keys and expected hashes;
- request_results: per-request statuses and actual hashes;
- object_results: one owner result per unique ObjectRef, including resolved ObjectRef, content hash and canonical content.

AL-272-73 validates these as a relational contract:
1. Each request ID appears exactly once in the manifest and exactly once in request results.
2. Each request's object key resolves to exactly one object result.
3. The object key equals SHA-256 of the canonical exact ObjectRef.
4. Manifest ObjectRef equals the object's requested ObjectRef field-by-field.
5. Request result object key equals the manifest object's key.
6. Resolved objects contain exact resolved_ref, content hash and content array.
7. Failed objects are never used as evidence for a dossier input.
8. Object result keys are unique and object results are deterministically ordered.
9. Request statuses and manifest flags are coherent with aggregate completeness.
10. No implicit owner fallback, stable-ID-only join, label join or revision substitution is permitted.

The batch may contain optional objects unrelated to the DID. Such objects remain in the batch digest but are not automatically inserted into the DID.

## 7. DID input binding contract

The DID inputs collection is the authoritative declaration of which owner objects support its graph. For every DID input:
- require a strict exact ObjectRef tuple (owner_id, object_type, stable_id, revision_id);
- require a SHA-256 content hash;
- find exactly one batch manifest request with required=true and field-by-field identical ObjectRef;
- require that request's status is RESOLVED;
- require the manifest expected hash to equal the DID input hash;
- require request result actual hash to equal the DID input hash;
- require object result owner hash to equal the DID input hash;
- recompute SHA-256 over canonical returned content and require equality;
- require resolved_ref to equal the DID ObjectRef;
- require exactly one persisted DID graph node with that exact ObjectRef;
- require node content_hash and epistemic_type to equal the DID input descriptor;
- preserve input_id, role and epistemic type in the binding receipt.

The same exact ObjectRef cannot be declared twice in the DID because AL-272-69 rejects duplicate input refs. AL-272-73 nevertheless independently rejects ambiguous or duplicate joins.

Every required request in the batch must map to exactly one DID input. This makes the required batch set and DID input set bijective. Extra optional requests are permitted but remain explicitly unused by the dossier. Duplicate optional aliases of an already-bound ObjectRef do not create extra evidence nodes and are listed as unused aliases.

No source is inferred from a textual citation, node label, stable ID without owner/type/revision, or a matching hash alone.

## 8. Node cardinality and epistemic preservation

For each DID input there must be exactly one persisted node whose ObjectRef is identical to that input. Zero matches means the source is unrepresented; more than one means graph binding is ambiguous.

The matched node must preserve exact ObjectRef, input content hash and epistemic type. A task-local candidate node has no ObjectRef and cannot stand in for a persisted source node. AL-272-73 does not upgrade OBSERVATION, SOURCE_ASSERTION, ASSUMPTION, SYNTHESIS_RESULT or any other epistemic type.

## 9. Output receipt

Success status: EVIDENCE_SNAPSHOT_ACCEPTED.

The deterministic receipt contains:
- service and policy version;
- exact DID schema version and SHA-256 of the complete canonical DID envelope, so a changed graph or dossier field cannot reuse an earlier input-binding receipt;
- exact AL-272-72 batch reference;
- batch snapshot SHA-256;
- declared non-atomic consistency model;
- DID identity and revision;
- one binding row per DID input with request ID, object key, exact ObjectRef, input/node IDs, node epistemic type, role and exact content hash;
- required request coverage count;
- optional unresolved and unused optional request IDs;
- verification diagnostics;
- deterministic receipt SHA-256;
- scientific_validation=NOT_PERFORMED;
- canonical_promotion=NOT_PROMOTED;
- persistence=NOT_ATTEMPTED;
- execution_authorization=NOT_AUTHORIZED.

Failure status: EVIDENCE_SNAPSHOT_REJECTED.

A rejection contains stable diagnostic codes and paths, but no partial accepted binding list and no owner payload content. It does not silently repair the batch or dossier.

The receipt is not a new canonical object and is not persisted by this service.

## 10. Resource limits

Version 1:
- maximum 256 DID inputs;
- maximum 256 batch request entries;
- maximum 256 object results;
- maximum 20 MiB canonical batch snapshot envelope;
- maximum 16 MiB aggregate canonical owner content;
- maximum 20 MiB canonical DID envelope;
- maximum 256 persisted DID nodes considered for binding.

Limits are checked before expensive joins or per-object canonical content hashing. No content is truncated. Resource-limit failure rejects the snapshot as a whole; no partial binding receipt is emitted.

The verifier does not protect the upstream adapter from allocating content before AL-272-72 returns it. That remains an owner-adapter responsibility.

## 11. Failure codes

Stable diagnostic codes include:
- EVIDENCE_DOSSIER_SCHEMA_UNSUPPORTED
- EVIDENCE_BATCH_SERVICE_ID_INVALID
- EVIDENCE_BATCH_POLICY_UNSUPPORTED
- EVIDENCE_BATCH_CONSISTENCY_MODEL_INVALID
- EVIDENCE_BATCH_REFERENCE_INVALID
- EVIDENCE_BATCH_STATUS_INCOMPLETE
- EVIDENCE_BATCH_DIGEST_MISSING
- EVIDENCE_BATCH_DIGEST_MISMATCH
- EVIDENCE_BATCH_COLLECTION_INVALID
- EVIDENCE_BATCH_REQUEST_ID_DUPLICATE
- EVIDENCE_BATCH_OBJECT_KEY_DUPLICATE
- EVIDENCE_BATCH_REQUEST_RESULT_MISSING
- EVIDENCE_BATCH_OBJECT_RESULT_MISSING
- EVIDENCE_BATCH_OBJECT_KEY_MISMATCH
- EVIDENCE_BATCH_REQUEST_OBJECT_MISMATCH
- EVIDENCE_BATCH_REQUIRED_SET_INCOHERENT
- EVIDENCE_INPUT_NOT_IN_REQUIRED_BATCH
- EVIDENCE_INPUT_REQUEST_AMBIGUOUS
- EVIDENCE_INPUT_REQUEST_NOT_RESOLVED
- EVIDENCE_INPUT_EXPECTED_HASH_MISMATCH
- EVIDENCE_INPUT_ACTUAL_HASH_MISMATCH
- EVIDENCE_INPUT_CONTENT_HASH_MISMATCH
- EVIDENCE_INPUT_RESOLVED_REF_MISMATCH
- EVIDENCE_REQUIRED_REQUEST_UNUSED
- EVIDENCE_NODE_NOT_FOUND
- EVIDENCE_NODE_MAPPING_AMBIGUOUS
- EVIDENCE_NODE_HASH_MISMATCH
- EVIDENCE_NODE_EPISTEMIC_TYPE_MISMATCH
- EVIDENCE_RESOURCE_BUDGET_EXCEEDED
- EVIDENCE_CANONICALIZATION_FAILED

Diagnostics are stable codes and paths, not exception messages, stack traces or owner secrets.

## 12. Explicit non-goals

AL-272-73 does not establish source authenticity, license or trustworthiness; assess evidence quality, independence, bias, relevance or scientific sufficiency; decide whether an inference is valid; execute causal, statistical or formal validation; change uncertainty or hypothesis lifecycle; create or edit DID nodes, edges, assumptions, alternatives or claims; persist the dossier or receipt; copy external owner content into Memory Core; weaken AL-272-70's OWNER_ADAPTER_REQUIRED behavior; authorize promotion, experiments, hardware or code changes; or claim global atomicity across owners.

## 13. Relationship to AL-272-69 and AL-272-70

AL-272-69 remains the structural DID validator. AL-272-73 is an additional external resolution/integrity gate; it does not replace or silently call the validator. A caller should run AL-272-69 and AL-272-73 and require both reports to pass.

AL-272-70 remains the candidate-only Memory Core assembly/persistence coordinator. AL-272-73's acceptance receipt does not override AL-272-70's explicit owner partition. If the dossier contains external owner inputs, AL-272-70 still returns OWNER_ADAPTER_REQUIRED and performs no partial write.

A future AL-272 stage must explicitly design how an immutable DID may reference external owners without copying their canonical payloads, and how those references participate in atomic persistence and later revalidation.

## 14. Security and governance invariants

1. The service is read-only and has no persistence dependency.
2. The service consumes only the AL-272-72 response contract.
3. The AL-272-72 service ID is checked.
4. The batch policy version is checked.
5. The non-atomic consistency model is preserved exactly.
6. The batch digest is independently recomputed.
7. Only explicitly allowed outer fields are excluded from digest recomputation.
8. Unknown fields in the batch envelope are rejected.
9. Request manifest is a list.
10. Request result collection is a list.
11. Object result collection is a list.
12. Request IDs are unique.
13. Object keys are unique.
14. Every manifest request has exactly one request result.
15. Every request points to exactly one object result.
16. Every object key is recomputed from exact canonical ObjectRef.
17. No stable-ID-only joins occur.
18. No floating revisions are accepted.
19. Every DID input has exactly one required batch request.
20. Every required batch request maps to exactly one DID input.
21. Optional unrelated requests remain visible and unused.
22. Every DID input request result must be RESOLVED.
23. Expected hashes must match the dossier input hash.
24. Actual owner hashes must match the dossier input hash.
25. Returned content is rehashed before acceptance.
26. Resolved ObjectRef must equal requested DID ObjectRef.
27. Exactly one persisted graph node maps to each DID input.
28. Node hash equals input hash.
29. Node epistemic type equals input epistemic type.
30. Task-local candidates cannot stand in for persisted inputs.
31. No epistemic upgrade is performed.
32. Incomplete required batches are rejected.
33. Resource limits fail closed.
34. Content is never truncated.
35. No partial accepted binding receipt is emitted on failure.
36. Receipt digest excludes itself.
37. Receipt digest is deterministic.
38. No runtime timestamp or random ID is generated.
39. No owner data is mutated.
40. No source payload is persisted or mirrored.
41. No scientific truth or sufficiency claim is emitted.
42. No causal/statistical/formal procedure is invoked.
43. No AL-272-68 persistence is invoked.
44. No AL-272-70 assembly is invoked.
45. AL-272-70 external-owner rejection remains in force.
46. No schema migration is introduced.
47. No new canonical store or provenance ledger is introduced.
48. No CI is run after intermediate changes.

## 15. Implementation and experiment mapping

Implementation:
- AGI_php/src/Analysis/EvidenceSnapshotIntegrationService.php
- AGI_php/tests/al272_73_evidence_snapshot_integration.php

Experiment:
- docs/experiments/197_AL272_73_EVIDENCE_SNAPSHOT_INTEGRATION_VALIDATION_PLAN.md

The implementation is a pure read-only verification and binding gate. It emits an acceptance receipt only after exact batch/dossier/node binding succeeds. The receipt pins the complete canonical DID envelope digest as well as the batch digest. The focused harness contains 50 authored assertions. PHP lint and tests remain separate execution states and have NOT_RUN.
