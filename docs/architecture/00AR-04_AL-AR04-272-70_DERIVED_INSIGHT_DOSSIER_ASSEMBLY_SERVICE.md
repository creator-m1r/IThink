# AL-AR04-272-70 — Derived Insight Dossier Assembly Service

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-67 (explanatory integration and governance), AL-272-68 (atomic persistence), AL-272-69 (structural validation)  
**Implementation owner:** \`IThink\\AgiPhp\\Analysis\\DerivedInsightDossierAssemblyService\`  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** source added to the existing draft branch; execution NOT VERIFIED  
**Canonical store:** existing Memory Core only  
**Lifecycle:** candidate-only; no promotion or execution authorization

## 1. Purpose

AL-272-70 coordinates the already-defined explanatory dossier, structural validator and atomic Memory Core persistence primitive. It turns a caller-supplied DID envelope into a deterministic persistence request without inventing evidence, silently resolving owners, rewriting epistemic states or duplicating canonical storage.

The service is an orchestration boundary, not a new inference engine. It does not construct scientific conclusions from raw observations. The explanatory graph and derivation steps must already be present in the input envelope and must satisfy AL-272-69 before persistence is considered.

The first vertical slice supports exact inputs whose owner is \`memory_core\`. Inputs owned by AL-050, AL-113, AL-107, AL-131, AL-272-38, AL-272-40, AL-272-42 or another external owner are not converted into fabricated Memory Core records. The service returns \`OWNER_ADAPTER_REQUIRED\` with the exact owner identifiers and performs no write. Explicit owner adapters are a separate future work item.

## 2. Existing ownership boundaries

| Responsibility | Canonical owner | AL-272-70 behavior |
|---|---|---|
| Source identity, evidence and provenance | AL-050 / Memory Core contracts | Preserve references; do not certify source authenticity |
| Canonical entities and relations | AL-113 / AL-272-41 | Consume pinned references; do not mutate graph |
| Concept and theory formation | AL-272-64 / AL-272-67 | Accept supplied DID graph; do not generate or promote theories |
| Uncertainty | AL-107 | Preserve declared uncertainty; do not recalculate it |
| Hypothesis lifecycle | AL-131 | Preserve owner and lifecycle routing; do not approve hypotheses |
| Scientific/causal/statistical/formal checks | AL-272-38 / AL-272-40 / AL-272-42 | Preserve required owner routes; do not execute checks |
| Structural envelope validation | AL-272-69 | Invoke the pure validator and preserve its report |
| Atomic DID storage | AL-272-68 / Memory Core | Submit one candidate record and exact input projections |
| Assembly coordination | AL-272-70 | Bind, gate, map and delegate only |

No second registry, graph database, ontology, evidence store, relation table or migration is introduced.

## 3. Public API

Source:

- \`AGI_php/src/Analysis/DerivedInsightDossierAssemblyService.php\`

Constructor:

\`\`\`php
new DerivedInsightDossierAssemblyService(
    DerivedInsightDossierValidator $validator,
    MemoryRepository $memory
);
\`\`\`

Operation:

\`\`\`php
assembleAndPersist(array $dossier, array $context): array
\`\`\`

Required context:

- \`namespace\`: an already provisioned Memory Core namespace;
- \`title\`: stable record title;
- \`expected_current_version\`: explicit non-negative Memory Core version observed by the caller.

Optional context:

- \`created_by\`;
- \`change_reason\`;
- \`created_at\`.

The stable Memory Core \`record_id\` and \`logical_key\` are both bound to the DID \`dossier_id\`. Record type is fixed to \`derived_insight_dossier\`; status is fixed to \`candidate\`. The caller cannot use this service to select another record type or promote a lifecycle.

## 4. Assembly algorithm

### Stage 1 — Context and dossier identity

1. Require namespace, title and expected current version.
2. Reject blank identity strings and negative/non-integer expected versions.
3. Require a non-empty dossier ID and positive integer dossier revision.
4. Do not generate a replacement dossier ID or silently repair malformed identity.

### Stage 2 — Structural validation

1. Invoke AL-272-69 exactly once on the caller-supplied envelope.
2. Preserve the complete validation report in the service receipt.
3. Stop when \`valid !== true\` or \`persistable !== true\`.
4. Return \`VALIDATION_REJECTED\` and \`persistence=NOT_ATTEMPTED\`.
5. Do not convert a structurally incomplete report into a complete one.

### Stage 3 — Candidate lifecycle gate

The current AL-272-68 repository contract accepts a payload lifecycle of exactly \`CANDIDATE\`. AL-272-70 therefore requires \`dossier.lifecycle_status === CANDIDATE\` before calling the repository.

This is deliberately stricter than the AL-272-69 structural vocabulary. A validator-safe state such as \`INCOMPLETE_CANDIDATE_STORED\` is not silently rewritten to \`CANDIDATE\`; persistence of additional lifecycle states requires an explicit AL-272-68 contract extension. This first slice rejects unsupported lifecycle states before writes.

### Stage 4 — Canonical hash agreement

1. Read the validator's \`canonical_sha256\`.
2. Re-encode the exact supplied dossier through the existing public \`MemoryRepository::encodeCanonical()\` function.
3. Compute SHA-256 over those canonical bytes.
4. Require exact hash equality.
5. Reject disagreement before constructing persistence relations.

No report field, timestamp or assembly metadata is inserted into the dossier payload. The stored content remains the exact envelope that was validated.

### Stage 5 — Revision preflight

The service reads the current Memory Core record by the stable dossier ID before writing.

Allowed cases:

- New record: target dossier revision is 1 and expected current Memory Core version is 0.
- Next revision: current Memory Core version is target revision minus one, and expected version equals that current version.
- Idempotent replay: current Memory Core version equals target dossier revision, expected version equals that version, and stored content hash equals the validated dossier hash.

Rejected cases include skipped revisions, stale expected versions, a different record type at the same ID, and changed content presented as an already-current dossier revision.

The idempotent-replay hash check is essential: without it, a changed payload labelled as revision N could accidentally be appended as Memory Core version N+1 while the caller still reports dossier revision N.

### Stage 6 — Input owner partition

1. Inspect every validated input ObjectRef.
2. Accept this first slice only when \`owner_id === memory_core\`.
3. Collect unsupported owner IDs in sorted deterministic order.
4. If any external owner is present, return \`OWNER_ADAPTER_REQUIRED\` and do not persist any subset.
5. Never create a shadow Memory Core record for an external owner object.

### Stage 7 — Exact input-to-node binding

For each input:

1. Require exact owner, object type, stable ID and positive integer revision.
2. Find graph nodes whose canonical ObjectRef bytes exactly match the input ObjectRef.
3. Require exactly one matching persisted node.
4. Reject missing or ambiguous mappings.
5. Preserve the input content hash, epistemic type and declared role.
6. Reject node/input hash disagreement.
7. Do not select the first node when multiple nodes match.

A dossier may contain task-local candidate nodes without ObjectRefs. Such nodes do not become Memory Core input relations.

### Stage 8 — Deterministic relation projection

For each accepted input, construct one relation projection:

- \`relation_type = derived_insight_input\` (assigned by AL-272-68);
- \`to_record_id = ObjectRef.stable_id\`;
- exact ObjectRef;
- exact input SHA-256;
- unchanged epistemic type;
- unchanged role;
- unique bound graph node ID;
- relation schema version \`1.0\`;
- optional input ID, source refs, owner result ref and metadata preserved as relation evidence.

Relation ID is deterministic:

\`\`\`
didrel- + first 48 hex characters of
SHA256(dossier_id || NUL || dossier_revision || NUL || canonical(ObjectRef))
\`\`\`

Changing the dossier revision changes the relation identity. Replaying the same dossier revision and exact input set reproduces the same relation IDs. A conflicting relation envelope is left for AL-272-68 to reject; AL-272-70 does not overwrite existing projections.

### Stage 9 — Atomic persistence delegation

The service submits one record and the complete relation list to \`MemoryRepository::storeRecordWithRelations()\`.

The repository remains responsible for:

- exact historical input revision existence;
- input record type and content-hash verification;
- namespace provisioning;
- record identity and expected-version concurrency checks;
- global relation-ID uniqueness;
- transaction atomicity;
- append-only versions and revision-scoped relations;
- audit event;
- commit outcome and read-back verification.

AL-272-70 does not split this operation into multiple writes.

### Stage 10 — Receipt

The returned service receipt contains:

- service ID;
- dossier ID and dossier revision;
- full structural validation report;
- exact Memory Core persistence receipt;
- relation count;
- canonical dossier hash;
- explicit scientific, promotion and authorization boundaries.

A persistence receipt with \`COMMITTED_READBACK_UNVERIFIED\` remains unverified. The service must not upgrade it to success or ask the caller to blindly retry.

## 5. Stable outcomes

| Service status / code | Meaning | Persistence |
|---|---|---|
| \`ASSEMBLED_AND_PERSISTED\` | Repository returned a persistence receipt | Attempted; inspect nested receipt |
| \`VALIDATION_REJECTED\` | AL-272-69 rejected or marked non-persistable | Not attempted |
| \`OWNER_ADAPTER_REQUIRED\` | At least one non-Memory-Core owner is referenced | Not attempted |
| \`ASSEMBLY_REJECTED\` | Identity, lifecycle, hash, mapping or revision gate failed | Not attempted |
| Repository exception | Exact input, namespace, SQL, concurrency or persistence contract failed | Repository-specific; do not relabel as success |

The service receipt always preserves:

- \`scientific_validation = NOT_PERFORMED\`;
- \`canonical_promotion = NOT_PROMOTED\`;
- \`execution_authorization = NOT_AUTHORIZED\`.

## 6. Failure and recovery semantics

- Validation rejection: correct the dossier upstream; do not call persistence.
- Unsupported owner: acquire an explicit owner adapter contract; do not fabricate local data.
- Ambiguous node mapping: revise the graph mapping explicitly; never choose arbitrarily.
- Same-revision content conflict: allocate a new dossier revision only after the upstream owner authorizes that revision.
- Stale expected version: reread the exact current dossier version and rebuild the request.
- Missing input revision/hash mismatch: resolve through the canonical owner; never substitute current revision.
- Commit outcome uncertain: follow AL-272-68 reread-before-retry semantics.
- Read-back unverified: retain the exact record/version/hash locator and recover by exact reread.

## 7. Non-goals and prohibited transitions

AL-272-70 does not:

- create explanatory claims or derivation steps;
- call an LLM or external network;
- resolve an ObjectRef by stable ID alone;
- substitute current for historical revisions;
- infer missing input-to-node mappings;
- calculate confidence or truth scores;
- execute proof, causal or statistical validation;
- authorize experiments or hardware actions;
- promote candidates to canonical facts, concepts, theories or skills;
- mutate the caller's dossier;
- persist a partial subset of a mixed-owner input list;
- introduce a new schema migration or canonical store.

## 8. Procedures

1. Validate assembly context.
2. Validate dossier identity.
3. Invoke the structural validator.
4. Gate on validator validity and persistability.
5. Gate on candidate-only persistence lifecycle.
6. Verify canonical hash agreement.
7. Read the current Memory Core dossier revision.
8. Verify target revision and expected-current-version relation.
9. Partition input owners.
10. Reject mixed-owner input lists until adapters exist.
11. Canonicalize exact ObjectRefs.
12. Build an exact ObjectRef-to-node index.
13. Require one node per persisted input.
14. Preserve input provenance and epistemic metadata.
15. Derive deterministic relation IDs.
16. Build the immutable persistence request.
17. Delegate atomic storage.
18. Preserve nested persistence receipt and recovery state.

## 9. Invariants

1. The input dossier is never mutated.
2. Structural validation precedes persistence.
3. A rejected or non-persistable report cannot reach Memory Core.
4. The stored dossier payload is byte-equivalent under the canonical encoder to the validated input envelope.
5. The validator hash and repository canonical hash must agree.
6. The stable record ID is the dossier ID.
7. The record type is always \`derived_insight_dossier\`.
8. The Memory Core record status remains \`candidate\`.
9. The payload lifecycle must be exactly \`CANDIDATE\` in this first slice.
10. Unsupported lifecycle states are rejected, never rewritten.
11. A new dossier starts at revision 1 / expected current version 0.
12. A next revision follows the exact current Memory Core version.
13. An idempotent replay requires same revision and same canonical content hash.
14. Changed content cannot masquerade as an already-current revision.
15. Skipped and stale revisions are rejected before writes.
16. Every persisted input ObjectRef is exact.
17. Only \`memory_core\` inputs are supported by this first adapter.
18. External owner references are never shadow-copied.
19. A mixed-owner dossier is rejected as a whole; no partial persistence occurs.
20. Each input maps to exactly one persisted graph node.
21. Ambiguous node mappings are rejected.
22. Task-local nodes do not create input relations.
23. Input hashes are preserved unchanged.
24. Input epistemic types are preserved unchanged.
25. Input roles are preserved unchanged.
26. Relation IDs are deterministic for dossier revision and exact ObjectRef.
27. Relation identity changes with dossier revision.
28. Optional source/provenance metadata is preserved without interpretation.
29. AL-272-68 alone performs transactional writes.
30. AL-272-68 alone verifies stored historical input hashes.
31. No relation is written separately from the dossier version.
32. Repository exceptions are not converted into verified success.
33. A read-back-unverified receipt remains unverified.
34. Scientific validation remains NOT_PERFORMED.
35. Canonical promotion remains NOT_PROMOTED.
36. Execution authorization remains NOT_AUTHORIZED.
37. No schema migration or parallel knowledge store is added.
38. Tests and runtime status are reported independently from source presence.

## 10. Implementation checkpoint — 2026-12-22

Added:

- \`AGI_php/src/Analysis/DerivedInsightDossierAssemblyService.php\`;
- \`AGI_php/tests/al272_70_derived_insight_dossier_assembly.php\`.

The focused test source contains 44 authored assertions. It exercises valid assembly, exact relation projection, provenance preservation, deterministic idempotent replay, validation rejection, external-owner refusal, ambiguous node mapping, revision conflict prevention, missing exact input rejection and next-revision persistence.

The source is committed to the existing PR branch. PHP lint and the focused test were NOT RUN. GitHub Actions/CI were NOT INVOKED. No migration was created. Source presence is not a test result.

## 11. Next work

1. Execute PHP lint and focused AL-272-68/69/70 tests in a runtime with PDO SQLite.
2. Add fixture coverage for every EXP-194 scenario.
3. Audit exact historical input read-back and relation projection reconstruction.
4. Design explicit owner adapter interfaces without implementing fake adapters.
5. Only then add a controlled multi-owner assembly path.
