# EXP-197 — AL-272-73 Evidence Snapshot Verification and DID Input Binding

**Parent architecture:** AL-AR04-272-73  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Verify batch receipt integrity and exact correspondence between AL-272-72 resolved owner objects, DID input descriptors, and unique persisted explanatory graph nodes. The experiment proves only deterministic integrity and reference binding, not scientific truth, source authenticity, evidence quality or sufficiency.

## 2. Execution rules

- Use synthetic immutable owner payload fixtures and deterministic SHA-256 hashes.
- Build batch snapshots using the same canonical serialization contract as AL-272-72.
- Mutate one invariant at a time for rejection tests.
- Assert that both input arrays remain byte-for-byte unchanged.
- Verify rejection returns no accepted binding rows and no content payload.
- Do not use database writes, external network, LLM, migration or CI.
- Record PHP version, command, stdout/stderr and exit status when actually executed.
- Never mark a scenario PASS from source inspection alone.

## 3. Scenarios

Total: 146 scenarios in 10 groups.

### EXP197-01 — Batch envelope and digest
- **EXP197-001 — Valid complete batch.** Accept exact digest.
- **EXP197-002 — Valid batch with optional unresolved item.** Accept if required set is complete and no DID input depends on the optional item.
- **EXP197-003 — Wrong service ID.** Reject.
- **EXP197-004 — Unsupported policy version.** Reject.
- **EXP197-005 — Wrong consistency model.** Reject.
- **EXP197-006 — Missing batch reference.** Reject.
- **EXP197-007 — Non-positive batch revision.** Reject.
- **EXP197-008 — Unknown outer batch field.** Reject.
- **EXP197-009 — Missing snapshot digest.** Reject.
- **EXP197-010 — Malformed snapshot digest.** Reject.
- **EXP197-011 — Modified body with old digest.** Reject digest mismatch.
- **EXP197-012 — Digest recomputed over body including digest field.** Reject under canonical contract.
- **EXP197-013 — Invalid canonical UTF-8.** Reject stable canonicalization error.
- **EXP197-014 — Batch snapshot over 20 MiB.** Reject before joins.

### EXP197-02 — Batch collection and identity structure
- **EXP197-015 — Request manifest is not a list.** Reject.
- **EXP197-016 — Request results is not a list.** Reject.
- **EXP197-017 — Object results is not a list.** Reject.
- **EXP197-018 — Duplicate request ID.** Reject.
- **EXP197-019 — Duplicate object key.** Reject.
- **EXP197-020 — Missing request result.** Reject.
- **EXP197-021 — Extra request result.** Reject.
- **EXP197-022 — Missing object result.** Reject.
- **EXP197-023 — Extra unreferenced object result.** Reject unless explicitly permitted by versioned policy.
- **EXP197-024 — Duplicate object key from two refs.** Reject.
- **EXP197-025 — Object key does not equal canonical ObjectRef hash.** Reject.
- **EXP197-026 — Object key collision with different canonical refs.** Reject.
- **EXP197-027 — Manifest and object requested refs differ.** Reject.
- **EXP197-028 — Request result object key differs from manifest.** Reject.
- **EXP197-029 — Unknown manifest field.** Reject.
- **EXP197-030 — Unknown request-result field.** Reject.
- **EXP197-031 — Unknown object-result field.** Reject.

### EXP197-03 — Aggregate completeness coherence
- **EXP197-032 — COMPLETE with all requested resolved.** Accept.
- **EXP197-033 — COMPLETE with optional failure flag.** Reject inconsistent status.
- **EXP197-034 — COMPLETE_WITH_OPTIONAL_FAILURES with required set complete.** Accept.
- **EXP197-035 — COMPLETE_WITH_OPTIONAL_FAILURES but all requests resolved.** Reject inconsistent status.
- **EXP197-036 — Required set incomplete.** Reject.
- **EXP197-037 — RESOURCE_BUDGET_EXCEEDED.** Reject.
- **EXP197-038 — INVALID_REQUEST batch.** Reject.
- **EXP197-039 — BATCH_INTERNAL_ERROR.** Reject.
- **EXP197-040 — Unknown aggregate status.** Reject.
- **EXP197-041 — Required flag not boolean.** Reject.
- **EXP197-042 — Empty required set.** Reject.
- **EXP197-043 — Request status not RESOLVED for required request.** Reject.
- **EXP197-044 — Required request result is missing.** Reject.
- **EXP197-045 — Optional unresolved request retained.** Accept if unused by DID.

### EXP197-04 — DID input matching
- **EXP197-046 — One exact DID input and one required batch request.** Accept.
- **EXP197-047 — DID input exists only in optional request.** Reject.
- **EXP197-048 — DID input has no matching request.** Reject.
- **EXP197-049 — Two required requests match one DID input.** Reject ambiguity.
- **EXP197-050 — One required request maps to two DID inputs.** Reject.
- **EXP197-051 — Required request not represented in DID.** Reject.
- **EXP197-052 — Optional unrelated request remains unused.** Accept and list it.
- **EXP197-053 — Duplicate DID ObjectRef.** Reject.
- **EXP197-054 — ObjectRef owner differs.** Reject.
- **EXP197-055 — ObjectRef type differs.** Reject.
- **EXP197-056 — ObjectRef stable ID differs.** Reject.
- **EXP197-057 — ObjectRef revision differs.** Reject.
- **EXP197-058 — Floating revision.** Reject.
- **EXP197-059 — Numeric-string revision.** Reject.
- **EXP197-060 — Unknown ObjectRef field.** Reject.

### EXP197-05 — Expected and actual hash binding
- **EXP197-061 — Manifest expected hash equals DID input hash.** Accept.
- **EXP197-062 — Manifest expected hash omitted.** Reject because DID binding requires explicit pin.
- **EXP197-063 — Manifest expected hash null.** Reject.
- **EXP197-064 — Manifest expected hash differs.** Reject.
- **EXP197-065 — Request actual hash equals DID input hash.** Accept.
- **EXP197-066 — Request actual hash differs.** Reject.
- **EXP197-067 — Object result hash equals DID input hash.** Accept.
- **EXP197-068 — Object result hash differs.** Reject.
- **EXP197-069 — Uppercase dossier hash.** Normalize only according to explicit case-insensitive DID hash syntax; compare canonical lowercase.
- **EXP197-070 — Malformed owner hash.** Reject.
- **EXP197-071 — Content hash recomputation matches.** Accept.
- **EXP197-072 — Content changed but owner hash unchanged.** Reject.
- **EXP197-073 — Content canonicalization fails.** Reject.
- **EXP197-074 — Content is not an array/object.** Reject.
- **EXP197-075 — Content hash is syntactically valid but unrelated to content.** Reject.

### EXP197-06 — Resolved reference and owner state
- **EXP197-076 — Resolved ref exactly matches DID input.** Accept.
- **EXP197-077 — Resolved owner differs.** Reject.
- **EXP197-078 — Resolved type differs.** Reject.
- **EXP197-079 — Resolved stable ID differs.** Reject.
- **EXP197-080 — Resolved revision differs.** Reject.
- **EXP197-081 — Object result says OBJECT_NOT_FOUND.** Reject for required input.
- **EXP197-082 — Object result says OWNER_UNAVAILABLE.** Reject.
- **EXP197-083 — Object result says CONTENT_HASH_MISMATCH.** Reject.
- **EXP197-084 — Object result says ADAPTER_CONTRACT_VIOLATION.** Reject.
- **EXP197-085 — Failed object carries content.** Reject contract violation.
- **EXP197-086 — Failed request carries actual content hash.** Reject contract violation.
- **EXP197-087 — Stale cache substitution.** Reject because no matching exact request/result/object tuple.
- **EXP197-088 — No implicit owner fallback.** Reject.
- **EXP197-089 — Owner metadata preserved only as opaque owner metadata.** Accept.
- **EXP197-090 — Global currentness not inferred.** Accept with pinned-only consistency declaration.

### EXP197-07 — DID graph node binding
- **EXP197-091 — Exactly one persisted node per input.** Accept.
- **EXP197-092 — No persisted node for input.** Reject.
- **EXP197-093 — Two persisted nodes for one input.** Reject ambiguity.
- **EXP197-094 — Node ref owner mismatch.** Reject.
- **EXP197-095 — Node ref type mismatch.** Reject.
- **EXP197-096 — Node ref stable ID mismatch.** Reject.
- **EXP197-097 — Node ref revision mismatch.** Reject.
- **EXP197-098 — Node hash matches input.** Accept.
- **EXP197-099 — Node hash differs.** Reject.
- **EXP197-100 — Node epistemic type matches input.** Accept.
- **EXP197-101 — Node epistemic type differs.** Reject.
- **EXP197-102 — Task-local candidate has no ObjectRef.** It cannot satisfy persisted input mapping.
- **EXP197-103 — Candidate node falsely carries input ObjectRef.** Treat as persisted origin and require exact one-to-one binding.
- **EXP197-104 — Node ObjectRef has unknown field.** Reject.
- **EXP197-105 — Extra persisted node not declared as DID input.** Reject.

### EXP197-08 — Resource budgets and deterministic receipt
- **EXP197-106 — 256 DID inputs.** Within limit.
- **EXP197-107 — 257 DID inputs.** Reject.
- **EXP197-108 — 256 request entries.** Within limit.
- **EXP197-109 — 257 request entries.** Reject.
- **EXP197-110 — 16 MiB aggregate content.** Within limit.
- **EXP197-111 — Content over 16 MiB.** Reject.
- **EXP197-112 — DID envelope over 20 MiB.** Reject.
- **EXP197-113 — 256 persisted nodes.** Within limit.
- **EXP197-114 — 257 persisted nodes.** Reject.
- **EXP197-115 — Receipt digest excludes itself.** Recompute exact body.
- **EXP197-116 — Same immutable inputs produce same receipt digest.** Deterministic.
- **EXP197-117 — Request input ordering changes.** Canonical receipt digest remains stable.
- **EXP197-118 — No generated timestamp.** Reject unexpected time field.
- **EXP197-119 — No random identifier.** Stable IDs derive only from pinned inputs.
- **EXP197-120 — Rejection emits no partial accepted bindings.** Fail closed.

### EXP197-09 — Read-only and ownership
- **EXP197-121 — Dossier input remains unchanged.** Exact equality before/after.
- **EXP197-122 — Batch snapshot remains unchanged.** Exact equality before/after.
- **EXP197-123 — No SQL writes.** No database dependency.
- **EXP197-124 — No owner adapter invocation.** Batch is supplied, not fetched.
- **EXP197-125 — No network or LLM call.** No such dependency.
- **EXP197-126 — No AL-272-69 invocation.** Structural validator remains separate.
- **EXP197-127 — No AL-272-70 invocation.** Assembly remains separate.
- **EXP197-128 — No AL-272-68 persistence.** No repository write.
- **EXP197-129 — No scientific inference.** No claim is generated.
- **EXP197-130 — No canonical promotion.** NOT_PROMOTED.
- **EXP197-131 — No execution authorization.** NOT_AUTHORIZED.
- **EXP197-132 — No external source payload mirroring.** No shadow records.
- **EXP197-133 — AL-272-70 external-owner guard remains.** OWNER_ADAPTER_REQUIRED is not bypassed.

### EXP197-10 — Provenance and lifecycle semantics
- **EXP197-134 — Exact input ID retained.** Preserve caller identity.
- **EXP197-135 — Role retained.** No reinterpretation.
- **EXP197-136 — Epistemic type retained.** No upgrade.
- **EXP197-137 — Batch snapshot ID retained.** Exact batch ref.
- **EXP197-138 — Batch digest retained.** Exact SHA-256.
- **EXP197-139 — Non-atomic consistency model retained.** No simultaneity claim.
- **EXP197-140 — Optional unused requests enumerated.** No silent omission.
- **EXP197-141 — Required request coverage bijection.** Every required request maps once.
- **EXP197-142 — DID input coverage bijection.** Every input maps once.
- **EXP197-143 — Owner payload not copied into receipt.** Hash and identity only.
- **EXP197-144 — Scientific validation remains NOT_PERFORMED.** Integrity only.
- **EXP197-145 — Persistence remains NOT_ATTEMPTED.** Read-only gate.
- **EXP197-146 — Schema version explicit.** Unsupported future batch schema rejected.

## 4. Acceptance criteria

1. Batch snapshot digest is recomputed and matches.
2. Batch contract and consistency model are exact.
3. Request, request-result and object-result collections form unambiguous joins.
4. Every DID input maps to exactly one required, resolved batch request.
5. Every required batch request maps to exactly one DID input.
6. Expected hash, actual owner hash, object hash and recomputed content hash agree.
7. Resolved ObjectRef equals DID ObjectRef field-by-field.
8. Every input maps to exactly one persisted graph node.
9. Node hash and epistemic type match the input descriptor.
10. Optional unused requests remain visible.
11. Resource limits fail closed.
12. Both inputs remain unchanged.
13. No database, owner, network, inference, persistence or promotion side effect occurs.

## 5. Implementation mapping

- AGI_php/src/Analysis/EvidenceSnapshotIntegrationService.php
- AGI_php/tests/al272_73_evidence_snapshot_integration.php

All 146 scenarios remain NOT_RUN until the target PHP runtime executes the harness. PHP lint and CI are separate statuses.
