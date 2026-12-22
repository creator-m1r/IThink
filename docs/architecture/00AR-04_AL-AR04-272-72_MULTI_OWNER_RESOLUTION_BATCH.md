# AL-AR04-272-72 — Multi-owner Resolution Batch

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-65 through AL-272-71  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** implementation source and focused test harness added to the existing draft branch; execution NOT VERIFIED  
**Canonical storage:** none; owner stores remain authoritative

## 1. Purpose

AL-272-72 coordinates a finite set of exact ObjectRef resolutions through the explicit AL-272-71 OwnerAdapterRegistry. It produces a deterministic, auditable batch result that tells downstream consumers exactly which requested objects were resolved, which failed, which expected hashes matched, and whether the required subset is complete.

The batch is a read coordinator and snapshot manifest. It is not a new knowledge store, cross-owner transaction, synchronization protocol, truth evaluator, evidence synthesizer, scientific validator, or permission to reason or act.

## 2. Why a batch is necessary

AL-272-71 resolves one exact owner-owned object at a time. A scientific dossier or reasoning episode may depend on several objects from different owners. Calling the registry ad hoc in multiple places risks inconsistent interpretation of missing or unavailable owners, duplicate reads of the same exact ObjectRef, lost request-to-object association, partial data mistaken for complete evidence, and inability to reproduce which revisions informed a result.

AL-272-72 supplies one explicit request envelope, one resolution ledger and one deterministic batch receipt. It deduplicates identical ObjectRefs within the batch while preserving every caller request as an independent reference to that object.

## 3. Ownership and dependency boundaries

| Responsibility | Owner | AL-272-72 behavior |
|---|---|---|
| Object identity and revision | each canonical owner | Preserve exact ObjectRef |
| Object resolution | AL-272-71 adapter + registry | Invoke registry once per unique exact ObjectRef |
| Source/evidence provenance | AL-050 | Preserve owner content and metadata; do not certify |
| Canonical entity graph | AL-113 / AL-272-41 | No shadow graph or graph mutation |
| Uncertainty | AL-107 | Preserve content; do not recompute |
| Hypothesis lifecycle | AL-131 | Preserve owner state; do not approve |
| Causal/statistical/formal checks | AL-272-38/40/42 | Do not execute |
| DID structural validation | AL-272-69 | Not invoked |
| DID assembly/persistence | AL-272-70/68 | Not invoked |
| Batch coordination | AL-272-72 | Resolve, bind, classify, hash and report only |

The first vertical slice uses the AL-272-71 registry as injected dependency. It does not create owner-specific adapters. Only Memory Core is currently registered by the first adapter implementation. A request to any other owner remains an explicit OWNER_ADAPTER_NOT_REGISTERED result until that owner supplies an approved adapter.

## 4. Input contract

Public PHP entry point:

IThink\AgiPhp\Ownership\OwnerResolutionBatchService::resolveBatch(array $request): array

Required request envelope:
- batch_id: non-empty stable caller-provided identifier;
- batch_revision: positive integer identifying the caller's immutable batch request revision;
- snapshot_id: non-empty stable caller-provided identifier for this requested resolution snapshot;
- requests: non-empty list, maximum 256 entries.

Each request entry has exactly:
- request_id: unique non-empty stable ID within this batch;
- required: strict boolean; caller declares whether this object is required for its stated completeness policy;
- object_ref: exact AL-272-71 ObjectRef with owner_id, object_type, stable_id, positive integer revision_id;
- expected_content_hash: optional lowercase 64-character SHA-256 expected by the caller.

Unknown fields are rejected. Numeric strings, floats, aliases such as current/latest, missing revisions, blank IDs and implicit owner defaults are rejected. The service never invents request IDs, snapshot IDs, revisions or hashes.

An optional expected hash is a caller-side pin, not a substitute for the owner's own integrity check. If it differs from the resolved owner's hash, that request is marked EXPECTED_HASH_MISMATCH and is not considered resolved for completeness.

## 5. Deterministic deduplication and routing

1. Validate the entire envelope and all request IDs before contacting any owner.
2. Reject duplicate request IDs; do not silently merge two caller intents.
3. Canonicalize each exact ObjectRef using the same canonical JSON semantics used by Memory Core.
4. Compute object_key = SHA256(canonical(ObjectRef)).
5. Group request entries by object_key. A group must contain byte-equivalent canonical ObjectRefs; a digest collision with different canonical bytes is a hard integrity error.
6. Sort unique object groups by object_key using bytewise lexical order.
7. Invoke OwnerAdapterRegistry::resolve() exactly once per unique ObjectRef.
8. Sort request results by request_id and object results by object_key before snapshot hashing.
9. Preserve every request-to-object mapping. Deduplication must never erase the distinct required/optional flag or expected hash belonging to each request.

The service is sequential and deterministic in the first version. Parallel execution is deferred until adapter concurrency, rate limits, cancellation and reproducibility semantics are separately specified. No automatic retries occur.

## 6. Per-object and per-request results

### 6.1 Object resolution result

For each unique object_key, retain object_key, exact requested ObjectRef, registry status, exact resolved_ref and owner content_hash only when registry status is RESOLVED, content only when the registry resolved the exact reference and the content budget admits it, owner metadata and diagnostics, measured canonical content byte length, and batch-level result status which may be CONTENT_BUDGET_EXCEEDED.

Never fabricate content for a failed resolution. Never put a failed result's content into the batch snapshot. A malformed registry response remains a contract violation.

### 6.2 Request result

For every request_id, retain request_id, required flag, object_key, expected_content_hash if supplied, request status, actual content hash only when the owner object resolved, and explicit diagnostic codes.

Request status is RESOLVED only when the registry resolved the exact object, the content was admitted to the snapshot, and the optional expected hash matches. If no expected hash was supplied, the owner's own verified hash is retained as the pin.

If a duplicate ObjectRef is referenced by two request IDs with different expected hashes, the owner is still read once. Each request is independently classified against its own expected hash.

## 7. Completeness semantics

The batch exposes separate booleans:
- all_requested_resolved: every request, required or optional, has request status RESOLVED;
- required_set_complete: every request marked required has request status RESOLVED.

Stable aggregate statuses:
- COMPLETE: all requested entries resolved;
- COMPLETE_WITH_OPTIONAL_FAILURES: all required entries resolved but at least one optional entry did not resolve;
- INCOMPLETE_REQUIRED_FAILURES: at least one required entry did not resolve;
- INVALID_REQUEST: the request envelope failed validation before owner calls;
- RESOURCE_BUDGET_EXCEEDED: request or response content budget prevented a complete snapshot.

An empty required subset is rejected. This prevents a caller from obtaining a vacuous required_set_complete=true by marking every entry optional.

required_set_complete is a mechanical statement about the caller-declared required set only. It is not a statement that the set is scientifically sufficient, independent, unbiased, representative, truthful or safe. The consumer must define and preserve the required/optional policy in its own provenance record.

No READY_FOR_REASONING, SCIENTIFICALLY_COMPLETE, TRUSTED, VALIDATED or AUTHORIZED status is emitted.

## 8. Snapshot consistency model

A batch is not an atomic distributed read transaction. Different owners may be read at different wall-clock times, and the interface does not currently expose a cross-owner transaction token or globally consistent timestamp.

The snapshot declares:

consistency_model = PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER

Its reproducibility guarantee is exact identity pinning: the batch records exact requested ObjectRefs, exact resolved refs, content hashes, owner metadata and a deterministic result manifest. It does not claim all objects were simultaneously current or mutually consistent at one instant.

No batch-level wall-clock timestamp is generated by the service. Caller-provided batch_id, batch_revision and snapshot_id identify the request, not the physical instant of observation. If a future owner supports snapshot tokens, that capability must be an explicit versioned adapter extension; it must not be inferred.

## 9. Resource limits and fail-closed behavior

Version 1 limits:
- maximum 256 request entries;
- maximum 1 MiB canonical request envelope;
- maximum 256 unique ObjectRefs;
- maximum 16 MiB aggregate canonical resolved content in the output snapshot.

The service checks canonical request size before owner calls. It checks each resolved content size before adding content to the output. If adding a result would exceed the aggregate content budget, that object receives CONTENT_BUDGET_EXCEEDED, its content is omitted, any request pointing to it is not RESOLVED, processing continues only for metadata/status within the remaining policy, and final aggregate status is RESOURCE_BUDGET_EXCEEDED.

The service does not truncate content, split objects, or claim completeness. Adapter-side allocation before returning is outside this coordinator's memory limit and remains an owner-adapter responsibility.

## 10. Deterministic snapshot digest

The output snapshot contains a canonical body without its own digest field. The digest is SHA256(canonical(snapshot_body)).

The body includes batch_id, batch_revision and snapshot_id; consistency_model; normalized request manifest including each request's required flag and expected hash; sorted unique object results; sorted per-request outcomes; aggregate completeness flags and status; stable diagnostics; resource accounting and policy version.

The body excludes runtime-generated timestamps, random IDs, object handles, memory addresses and nondeterministic exception text. Diagnostics are stable machine-readable codes only. The digest is an integrity/reproducibility fingerprint, not a signature, authenticity proof or truth score.

The exact same immutable request and unchanged owner responses must produce the same canonical snapshot digest. Owner metadata that is itself time-varying must be pinned by the owner revision or excluded from the canonical digest under an explicit schema rule; version 1 includes only the adapter metadata returned for the exact revision and makes no global-time claim.

## 11. Failure behavior

- Invalid envelope or duplicate request ID: reject before any adapter call.
- Unknown owner: preserve OWNER_ADAPTER_NOT_REGISTERED for that object.
- Missing exact object/revision: preserve OBJECT_NOT_FOUND.
- Type/revision/hash mismatch: preserve exact registry status.
- Adapter contract violation: preserve ADAPTER_CONTRACT_VIOLATION.
- Owner unavailable: preserve OWNER_UNAVAILABLE; no stale cache or retry.
- Expected hash mismatch: request-level EXPECTED_HASH_MISMATCH.
- Content budget exceeded: omit that content and report RESOURCE_BUDGET_EXCEEDED.
- One required failure: entire required set is incomplete, even if all other objects resolved.
- One optional failure: required set may be complete, but all_requested_resolved remains false.
- Duplicate references: one owner read, multiple request outcomes.
- Any unexpected throwable from the coordinator: return stable BATCH_INTERNAL_ERROR without exception text; do not emit a partial snapshot digest as complete.

## 12. Public output contract

The returned structure includes status, service_id=AL-AR04-272-72, batch_ref (batch_id, batch_revision, snapshot_id), consistency_model, all_requested_resolved, required_set_complete, request_results, object_results, resource_usage, diagnostics, snapshot_sha256 when a complete deterministic body can be formed, scientific_validation=NOT_PERFORMED, canonical_promotion=NOT_PROMOTED, and execution_authorization=NOT_AUTHORIZED.

The service never persists this output. A later AL-272 stage may explicitly store a reference to the immutable batch receipt in the appropriate owning system. It must not duplicate every owner's canonical object as a new record.

## 13. Integration with AL-272-70

AL-272-70 currently supports Memory Core references only and resolves them through its own existing path. AL-272-72 does not silently rewrite or patch that service. The integration contract for a future AL-272-73 stage must obtain a batch snapshot; require all dossier-mandated ObjectRefs; require exact request status RESOLVED for each mandatory reference; verify each returned hash against the dossier input hash; bind each exact ObjectRef to exactly one dossier node; reject incomplete, budget-exceeded and invalid snapshots; pass only an explicitly accepted snapshot to AL-272-69/70; and preserve the batch digest and exact snapshot ID in dossier provenance.

AL-272-72 itself does not assemble or persist a DID.

## 14. Security and governance invariants

1. Owner stores remain canonical.
2. No second knowledge store is introduced.
3. Every request has a caller-supplied stable request ID.
4. Request IDs are unique within the batch.
5. Every ObjectRef pins exact owner, object type, stable ID and positive integer revision.
6. No floating revision is accepted.
7. No implicit owner or adapter fallback exists.
8. Unknown owners remain unresolved.
9. Registry is invoked once per unique exact ObjectRef.
10. Duplicate caller requests remain separately visible.
11. Different expected hashes for duplicate refs are checked independently.
12. The complete request is validated before any owner calls.
13. Owner resolution order is deterministic.
14. Result ordering is deterministic.
15. Failed owner results never contain fabricated content.
16. Resolved content is included only after exact registry validation.
17. Expected hash mismatch prevents that request from being resolved.
18. Required and optional semantics remain explicit per request.
19. An empty required set is rejected.
20. Required-set completeness is not scientific sufficiency.
21. Optional failures do not disappear from the receipt.
22. Required failures prevent required-set completeness.
23. Batch resolution is not an atomic cross-owner transaction.
24. Consistency model explicitly says revisions are pinned but not atomically simultaneous.
25. No global currentness claim is made.
26. No automatic retries occur.
27. No stale cache is used.
28. No parallel execution occurs in version 1.
29. Request size is bounded before owner calls.
30. Unique object count is bounded.
31. Aggregate output content size is bounded.
32. Content is never silently truncated.
33. Resource failure cannot produce a complete status.
34. Snapshot digest excludes its own digest field.
35. Digest generation is deterministic over canonical body.
36. Digest is not a signature or truth score.
37. No timestamp or random identifier is generated.
38. Diagnostics are stable codes, not exception messages.
39. Batch service does not mutate owner data.
40. Batch service does not persist its output.
41. No scientific inference is executed.
42. No hypothesis or knowledge lifecycle is changed.
43. No experiment or hardware action is authorized.
44. AL-272-69 is not invoked.
45. AL-272-70 is not invoked.
46. AL-272-68 is not invoked.
47. Owner-specific adapters require separate approved contracts.
48. Missing adapters are not represented as empty knowledge.
49. Partial snapshots are explicitly marked.
50. Source presence and test execution are reported separately.

## 15. Implementation and experiment mapping

Planned implementation:
- AGI_php/src/Ownership/OwnerResolutionBatchService.php
- AGI_php/tests/al272_72_owner_resolution_batch.php

Experiment:
- docs/experiments/196_AL272_72_MULTI_OWNER_RESOLUTION_BATCH_VALIDATION_PLAN.md

Implementation files added:
- AGI_php/src/Ownership/OwnerResolutionBatchService.php
- AGI_php/tests/al272_72_owner_resolution_batch.php

The focused harness contains 43 authored assertions covering multi-owner routing, exact-reference deduplication, per-request expected hashes, required/optional completeness, deterministic snapshot digests, unknown owners, stable failures and request/content budgets. The source validates the full request before owner calls, uses one registry resolution per unique canonical ObjectRef, and emits an explicit non-atomic cross-owner consistency model.

PHP lint and the focused harness are NOT RUN. EXP-196 contains 114 scenarios and remains NOT_STARTED. GitHub Actions/CI are NOT INVOKED. No migration, second store, inference, persistence or authorization was added. Source presence is not a test result.
