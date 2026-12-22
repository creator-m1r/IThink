# AL-AR04-272-71 — Owner Adapter Contracts and Exact Object Resolution

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-50, AL-272-65, AL-272-66, AL-272-68, AL-272-69, AL-272-70  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** source added to existing draft branch; execution NOT VERIFIED  
**Canonical store:** each owner retains its own store; Memory Core remains unchanged

## 1. Purpose

AL-272-71 defines a uniform, read-only contract for resolving an exact versioned ObjectRef from its canonical owner. The contract is an adapter boundary, not a universal data warehouse, synchronization service, cache, proxy that silently substitutes current data, or cross-owner truth validator.

The first vertical slice implements one adapter for the existing Memory Core repository. The interface and registry make later owners explicit and independently testable. They do not imply that adapters for AL-050, AL-107, AL-113, AL-131, AL-272-38, AL-272-40 or AL-272-42 already exist.

## 2. Existing interfaces and source-of-truth audit

The current repository exposes:

- IThink\AgiPhp\Memory\MemoryRepository::getRecord(string $recordId, ?int $version = null): ?array;
- exact historical reads when a positive version is supplied;
- record metadata including record_type, version_no, content_hash, lifecycle_status and decoded content;
- MemoryRepository::encodeCanonical(array $value): string, the canonical encoder used by the existing Memory Core.

The current AL-272-70 assembly service supports only owner_id=memory_core and directly queries Memory Core. AL-272-71 establishes an injected read-only boundary. It does not change Memory Core schema, version semantics, append-only guarantees or AL-272-68 persistence ownership.

## 3. Ownership boundaries

| Responsibility | Canonical owner | Adapter responsibility |
|---|---|---|
| Source identity and evidence provenance | AL-050 | Resolve exact owned objects only when its adapter is implemented |
| Uncertainty objects | AL-107 | Return exact owner object and declared uncertainty data |
| Canonical entities/relations | AL-113 / AL-272-41 | Return exact owner object; no graph shadow-copy |
| Hypothesis lifecycle | AL-131 | Return exact lifecycle revision; no approval |
| Causal analysis | AL-272-38 | Return exact analysis object; no causal re-evaluation |
| Statistical synthesis | AL-272-40 | Return exact result object; no recalculation |
| Formal proof/validation | AL-272-42 | Return exact proof/validation object; no proof execution |
| Memory records | Memory Core | Resolve exact record revision through existing repository |
| Adapter selection | AL-272-71 | Route by exact owner ID; reject unknown/duplicate owners |
| DID assembly | AL-272-70 | Consume resolution receipts; retain assembly and persistence responsibilities |

An adapter attests only to what its owner interface can establish: exact object identity, type, revision, content hash and declared owner metadata. It does not certify scientific validity, truth, authority or completeness.

## 4. Typed ObjectRef contract

Required fields:

- owner_id: non-empty exact owner identifier;
- object_type: non-empty type identifier within that owner;
- stable_id: non-empty stable identity within that owner;
- revision_id: positive integer exact revision.

No adapter may interpret revision_id as current, latest, zero, null, numeric string, range or alias. The first implementation accepts a PHP integer only. A future wire-format parser may normalize a decimal string before it reaches this typed PHP contract, but the adapter itself must not coerce it.

Object identity is the tuple (owner_id, object_type, stable_id, revision_id). Stable identity and revision identity are not interchangeable. The same stable ID at another revision is a different requested object.

## 5. Public PHP contracts

### 5.1 OwnerObjectAdapterInterface

File: AGI_php/src/Ownership/OwnerObjectAdapterInterface.php

- ownerId(): string — one stable owner identifier, exact and non-empty.
- resolve(array $objectRef): array — read-only exact resolution.

The adapter does not accept a caller-selected owner override. The registry selects the adapter from the ObjectRef owner ID and passes the unchanged reference.

### 5.2 Resolution result envelope

Every normal result contains:

- status: stable status code;
- owner_id: adapter's canonical owner ID;
- requested_ref: exact requested ObjectRef, unchanged;
- resolved_ref: exact normalized ObjectRef only when resolved;
- content_hash: lowercase SHA-256 only when resolved;
- content: exact owner-returned content only when resolved;
- metadata: owner-defined non-authoritative metadata;
- diagnostics: machine-readable codes, never fabricated fallback content.

Adapter statuses: RESOLVED, INVALID_OBJECT_REF, OBJECT_NOT_FOUND, OBJECT_TYPE_MISMATCH, REVISION_MISMATCH, CONTENT_HASH_MISMATCH, OWNER_UNAVAILABLE.

Unknown owner routing is a registry outcome OWNER_ADAPTER_NOT_REGISTERED. A malformed adapter result is ADAPTER_CONTRACT_VIOLATION.

### 5.3 MemoryCoreOwnerObjectAdapter

File: AGI_php/src/Ownership/MemoryCoreOwnerObjectAdapter.php

- Canonical owner ID is memory_core.
- Requires owner_id === memory_core.
- Requires non-empty string object_type and stable_id.
- Requires positive integer revision_id.
- Calls MemoryRepository::getRecord(stable_id, revision_id) exactly once.
- Returns OBJECT_NOT_FOUND if that exact record revision is absent.
- Compares stored record type with ObjectRef object_type.
- Recomputes SHA-256 over MemoryRepository::encodeCanonical(content).
- Compares recomputed hash to repository stored content_hash.
- Returns CONTENT_HASH_MISMATCH if stored hash does not reproduce canonical content.
- Returns the exact requested revision, never an implicit current revision.
- Does not write, repair, update, cache or copy the record.

Resolved metadata may include namespace, record lifecycle status, version number and version creation metadata. It must not expose SQL statements or mutable PDO state.

### 5.4 OwnerAdapterRegistry

File: AGI_php/src/Ownership/OwnerAdapterRegistry.php

- Constructed from a finite list of OwnerObjectAdapterInterface instances.
- Rejects malformed owner IDs and duplicate registrations.
- Does not discover adapters dynamically from class names, filesystem paths, network or database contents.
- resolve(ObjectRef) routes only by exact owner_id.
- Unknown owner returns OWNER_ADAPTER_NOT_REGISTERED.
- Verifies adapter result owner_id equals registered owner ID.
- Verifies requested_ref equals caller's exact reference.
- For RESOLVED, verifies resolved_ref field-by-field against the exact tuple and validates SHA-256 format.
- A malformed adapter response is rejected; it is not passed to AL-272-70.
- Never silently retries another adapter or substitutes another owner.

## 6. Exact resolution algorithm

1. Receive an ObjectRef.
2. Validate its exact four-field shape and types.
3. Reject unknown extra fields.
4. Read owner_id without normalization or case folding.
5. Find exactly one registered adapter.
6. Call that adapter once with the unchanged ObjectRef.
7. Validate response envelope and owner identity.
8. For RESOLVED, compare requested and resolved ObjectRefs field-by-field with strict types.
9. Validate SHA-256 format and content presence.
10. Return the adapter result without rewriting content, epistemic type or owner metadata.

The first slice is synchronous and read-only. Batch orchestration, caching, network calls, retry policies and asynchronous resolution are outside this contract.

## 7. Integrity, provenance and epistemic constraints

- Hash equality establishes content integrity relative to the owner's recorded hash, not scientific truth.
- RESOLVED does not imply validated, approved, canonical, current, complete or safe to execute.
- Owner-supplied lifecycle and epistemic metadata is preserved without promotion or reinterpretation.
- A missing exact historical revision is not repaired by returning current revision.
- A mismatch is not repaired by overwriting the owner's stored hash.
- An adapter does not create local shadow records, relations or evidence rows.
- Returned content is a read-only value snapshot by contract.
- The resolution receipt records exactly what was requested and which revision was returned.

## 8. Failure and availability semantics

| Condition | Result | Forbidden behavior |
|---|---|---|
| Malformed ObjectRef | INVALID_OBJECT_REF | Coercion or default revision |
| Owner not registered | OWNER_ADAPTER_NOT_REGISTERED | Fallback to Memory Core |
| Exact object/revision absent | OBJECT_NOT_FOUND | Substitute current revision |
| Owner type differs | OBJECT_TYPE_MISMATCH | Treat stable ID as sufficient |
| Returned revision differs | REVISION_MISMATCH | Accept nearest revision |
| Stored hash differs from canonical content | CONTENT_HASH_MISMATCH | Rewrite owner data |
| Owner storage unavailable | OWNER_UNAVAILABLE | Return stale cached content |
| Adapter response malformed | ADAPTER_CONTRACT_VIOLATION | Pass malformed content downstream |

Public diagnostics must not contain credentials, SQL text or raw connection configuration. Diagnostics use stable codes.

## 9. AL-272-70 integration boundary

AL-272-71 does not yet enable multi-owner persistence. Safe integration sequence:

1. AL-272-70 supplies exact ObjectRefs.
2. Registry resolves each through its registered owner adapter.
3. Each result retains exact requested/resolved ref, content hash and owner status.
4. If any resolution is not RESOLVED, assembly stops before persistence.
5. Resolved outputs are passed to AL-272-69/70 only through a later explicit integration contract.
6. AL-272-68 remains the sole writer for DID records and Memory Core relation projections.
7. External owner content is not copied into Memory Core as a shadow record.

This first slice establishes interface, registry and Memory Core adapter. AL-272-70 is not silently modified to route external owners until a dedicated integration stage and its tests are approved.

## 10. Security and deterministic behavior

- No network, LLM, plugin or shell invocation.
- No dynamic class loading from owner IDs.
- No arbitrary callable supplied by request payload.
- No automatic fallback or stale cache.
- No mutable global registry.
- Duplicate owner registration is a hard configuration error.
- Unknown fields and wrong PHP types are rejected.
- Resolution is read-only and idempotent.
- Repeating the same exact ObjectRef against an unchanged owner revision returns the same content hash and identity envelope.
- Returned content is not included in logs by default.

## 11. Implementation and test files

- AGI_php/src/Ownership/OwnerObjectAdapterInterface.php
- AGI_php/src/Ownership/OwnerAdapterRegistry.php
- AGI_php/src/Ownership/MemoryCoreOwnerObjectAdapter.php
- AGI_php/tests/al272_71_owner_adapter_contracts.php
- docs/experiments/195_AL272_71_OWNER_ADAPTER_CONTRACTS_VALIDATION_PLAN.md

No schema migration is required. Existing PSR-4 autoloading maps IThink\AgiPhp\ to AGI_php/src/.

## 12. Architectural invariants

1. Every ObjectRef contains exact owner, object type, stable ID and positive integer revision.
2. Stable identity is not a revision.
3. No floating or implicit current revision is accepted.
4. Owner ID is matched exactly and is not case-folded.
5. One owner ID maps to exactly one registered adapter.
6. Duplicate adapter registration is rejected.
7. Unknown owners never fall back to Memory Core.
8. An adapter cannot override the requested owner.
9. Registry passes the unchanged ObjectRef to the adapter.
10. A resolved result must name the exact requested ObjectRef.
11. Returned revision must equal requested revision.
12. Returned object type must equal requested object type.
13. Content hash is a lowercase SHA-256 in the normalized result.
14. Memory Core hash is recomputed from canonical decoded content.
15. A stored hash mismatch is reported, never repaired.
16. A missing exact revision is not replaced with current version.
17. Resolution is read-only.
18. Resolution does not create shadow records.
19. Resolution does not create relations.
20. Resolution does not mutate owner content.
21. Resolution does not infer scientific validity.
22. Resolution does not infer truth from hash equality.
23. Lifecycle metadata is preserved without promotion.
24. Epistemic metadata is preserved without upgrading.
25. Owner metadata remains explicitly owner-supplied.
26. Malformed adapter output is rejected.
27. Unknown owner routing has a distinct status.
28. Owner unavailability is not treated as object absence.
29. No stale cache is used as fallback.
30. No network or model invocation occurs.
31. No dynamic class loading occurs.
32. No schema migration is introduced.
33. MemoryRepository remains Memory Core source of truth.
34. AL-272-68 remains the only DID persistence writer.
35. AL-272-69 remains structural validator.
36. AL-272-70 remains assembly coordinator.
37. External owner content is not copied into Memory Core.
38. A partial set of owner resolutions cannot be represented as complete.
39. First slice registers only Memory Core adapter.
40. Later adapters require explicit owner-specific contracts and tests.
41. Resolution results preserve requested and resolved references.
42. Resolution status is not a truth score.
43. Repeated exact reads are deterministic for immutable owner revisions.
44. Tests and runtime outcomes are recorded separately from source presence.

## 13. Verification status

Interface, registry, Memory Core adapter and focused harness are added to the existing PR branch. The focused harness contains 33 authored assertions. PHP lint and tests are NOT RUN. GitHub Actions/CI are NOT INVOKED. No migration or second store was added. Source presence is not a test result.
