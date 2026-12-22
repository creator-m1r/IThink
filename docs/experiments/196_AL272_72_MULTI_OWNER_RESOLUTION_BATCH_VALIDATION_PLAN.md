# EXP-196 — AL-272-72 Multi-owner Resolution Batch Validation Plan

**Parent architecture:** AL-AR04-272-72  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Validate the batch request contract, strict ObjectRef handling, deterministic deduplication, one-call-per-unique-object routing, required/optional completeness, expected-hash pinning, deterministic snapshot digest, resource budgets and explicit non-atomic cross-owner consistency semantics.

A passing test proves only that the coordinator faithfully records owner adapter responses for exact pinned references. It does not prove truth, scientific sufficiency, source independence, global currentness or execution safety.

## 2. Execution rules

- Use injected fake adapters for routing and deterministic failure cases.
- Use existing Memory Core adapter only for integration tests that need real canonical owner content.
- Never introduce a database migration, cache, shadow store or fake external-owner canonical database.
- Count adapter invocations explicitly.
- Snapshot and compare all fake owner state before/after; resolution must be read-only.
- Record PHP version, PDO drivers, SQLite version, command, stdout/stderr and exit status.
- Do not mark scenarios PASS from source inspection.
- No GitHub Actions/CI during intermediate implementation.

## 3. Scenarios

Total: 114 scenarios in 10 groups.

### EXP196-01 — Batch envelope and limits
- **EXP196-001 — Valid envelope.** Accepted and processed.
- **EXP196-002 — Missing batch ID.** INVALID_REQUEST before owner calls.
- **EXP196-003 — Blank batch ID.** INVALID_REQUEST.
- **EXP196-004 — Missing batch revision.** INVALID_REQUEST.
- **EXP196-005 — Zero batch revision.** INVALID_REQUEST.
- **EXP196-006 — Numeric-string batch revision.** INVALID_REQUEST.
- **EXP196-007 — Missing snapshot ID.** INVALID_REQUEST.
- **EXP196-008 — Blank snapshot ID.** INVALID_REQUEST.
- **EXP196-009 — Missing requests.** INVALID_REQUEST.
- **EXP196-010 — Empty requests.** INVALID_REQUEST.
- **EXP196-011 — Requests is associative map.** INVALID_REQUEST.
- **EXP196-012 — More than 256 requests.** RESOURCE_BUDGET_EXCEEDED before owner calls.
- **EXP196-013 — Request envelope over 1 MiB.** RESOURCE_BUDGET_EXCEEDED before owner calls.
- **EXP196-014 — Unknown top-level field.** INVALID_REQUEST.
- **EXP196-015 — Unknown request-entry field.** INVALID_REQUEST.

### EXP196-02 — Request identity and ObjectRef strictness
- **EXP196-016 — Unique request IDs.** Accepted.
- **EXP196-017 — Duplicate request ID.** INVALID_REQUEST before any owner call.
- **EXP196-018 — Empty request ID.** INVALID_REQUEST.
- **EXP196-019 — Whitespace request ID.** INVALID_REQUEST.
- **EXP196-020 — Required is strict boolean.** Reject strings and integers.
- **EXP196-021 — Missing required flag.** INVALID_REQUEST.
- **EXP196-022 — Missing ObjectRef.** INVALID_REQUEST.
- **EXP196-023 — Missing ObjectRef owner.** INVALID_REQUEST.
- **EXP196-024 — Missing object type.** INVALID_REQUEST.
- **EXP196-025 — Missing stable ID.** INVALID_REQUEST.
- **EXP196-026 — Missing revision.** INVALID_REQUEST.
- **EXP196-027 — Zero revision.** INVALID_REQUEST.
- **EXP196-028 — Numeric-string revision.** INVALID_REQUEST.
- **EXP196-029 — Floating revision.** INVALID_REQUEST.
- **EXP196-030 — Extra ObjectRef field.** INVALID_REQUEST.

### EXP196-03 — Expected hashes and request aliases
- **EXP196-031 — Expected hash omitted.** Owner hash becomes request pin.
- **EXP196-032 — Valid expected SHA-256.** Exact comparison.
- **EXP196-033 — Uppercase expected hash.** Reject under lowercase canonical format.
- **EXP196-034 — Malformed expected hash.** INVALID_REQUEST.
- **EXP196-035 — Matching expected hash.** Request RESOLVED.
- **EXP196-036 — Mismatching expected hash.** EXPECTED_HASH_MISMATCH.
- **EXP196-037 — Same ObjectRef, two request IDs.** One owner call, two request results.
- **EXP196-038 — Same ObjectRef, different required flags.** Preserve each flag.
- **EXP196-039 — Same ObjectRef, different expected hashes.** One owner call, independent request outcomes.
- **EXP196-040 — Different revision IDs.** Distinct object keys and separate owner calls.

### EXP196-04 — Deterministic deduplication and routing
- **EXP196-041 — Duplicate ObjectRef with same field order.** One registry call.
- **EXP196-042 — Duplicate ObjectRef with different PHP associative key order.** Canonical identity deduplicates safely.
- **EXP196-043 — Different owners.** Exact owner adapter routing.
- **EXP196-044 — Unregistered owner.** OWNER_ADAPTER_NOT_REGISTERED preserved.
- **EXP196-045 — Case-different owner.** No case folding.
- **EXP196-046 — Registry contract violation.** Preserved as failed object.
- **EXP196-047 — Owner throws.** Stable OWNER_UNAVAILABLE outcome.
- **EXP196-048 — No adapter fallback.** No other owner receives request.
- **EXP196-049 — Deterministic object order.** Bytewise object_key ordering.
- **EXP196-050 — Deterministic request order.** request_id ordering.

### EXP196-05 — Completeness policy
- **EXP196-051 — All requests resolve.** COMPLETE.
- **EXP196-052 — Required request fails.** INCOMPLETE_REQUIRED_FAILURES.
- **EXP196-053 — Optional request fails, required all resolve.** COMPLETE_WITH_OPTIONAL_FAILURES.
- **EXP196-054 — Required and optional requests all resolve.** COMPLETE.
- **EXP196-055 — Required expected-hash mismatch.** Required set incomplete.
- **EXP196-056 — Optional expected-hash mismatch.** Required set may remain complete; all requested false.
- **EXP196-057 — Empty required subset.** INVALID_REQUEST.
- **EXP196-058 — Multiple required failures.** Every failure preserved.
- **EXP196-059 — Optional failure is not dropped.** Request outcome remains visible.
- **EXP196-060 — Partial data never reports all requested resolved.** False.

### EXP196-06 — Snapshot manifest and digest
- **EXP196-061 — Snapshot contains batch reference.** Exact IDs and revision.
- **EXP196-062 — Snapshot records consistency model.** PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER.
- **EXP196-063 — Exact requested ObjectRefs retained.** No field substitution.
- **EXP196-064 — Exact resolved ObjectRefs retained.** Revision equality.
- **EXP196-065 — Content hashes retained.** Exact owner hash.
- **EXP196-066 — Owner metadata retained.** Owner-supplied metadata only.
- **EXP196-067 — Snapshot digest deterministic.** Repeat request yields same digest for unchanged owner responses.
- **EXP196-068 — Request input ordering changes.** Canonical snapshot remains same when semantic request set is unchanged.
- **EXP196-069 — Required flag changes.** Digest changes.
- **EXP196-070 — Expected hash changes.** Digest changes.
- **EXP196-071 — Owner content changes at same immutable revision.** Hash/digest changes or owner integrity error; no silent acceptance.
- **EXP196-072 — Digest excludes itself.** Recompute from body reproduces digest.
- **EXP196-073 — No timestamp generation.** No runtime timestamp field.
- **EXP196-074 — No random IDs.** Repeated result has stable keys.
- **EXP196-075 — Digest is not a truth score.** No truth/confidence field invented.

### EXP196-07 — Resource limits
- **EXP196-076 — Exactly 256 requests.** Within count limit.
- **EXP196-077 — 257 requests.** Rejected before adapter calls.
- **EXP196-078 — Exactly 256 unique refs.** Within unique limit.
- **EXP196-079 — 257 unique refs.** Rejected before adapter calls.
- **EXP196-080 — Aggregate content below 16 MiB.** Admitted.
- **EXP196-081 — Aggregate content exactly 16 MiB.** Admitted if all other limits pass.
- **EXP196-082 — Aggregate content exceeds 16 MiB.** Content excluded and resource status raised.
- **EXP196-083 — Single object exceeds remaining budget.** Object omitted, no truncation.
- **EXP196-084 — Content budget failure blocks required request.** Required set incomplete.
- **EXP196-085 — No silent truncation.** Whole object omitted, explicit status.

### EXP196-08 — Owner availability and failure integrity
- **EXP196-086 — Missing exact revision.** OBJECT_NOT_FOUND.
- **EXP196-087 — Wrong object type.** OBJECT_TYPE_MISMATCH.
- **EXP196-088 — Content hash mismatch.** CONTENT_HASH_MISMATCH.
- **EXP196-089 — Malformed adapter envelope.** ADAPTER_CONTRACT_VIOLATION.
- **EXP196-090 — Failed resolution has no content.** No content leaks into snapshot.
- **EXP196-091 — Stale cache absent.** No fallback.
- **EXP196-092 — No automatic retry.** Exactly one registry invocation per unique ref.
- **EXP196-093 — Stable diagnostics.** No exception text or credentials.
- **EXP196-094 — Failure does not fabricate empty object.** Explicit failed status.
- **EXP196-095 — Unexpected coordinator throwable.** BATCH_INTERNAL_ERROR, no exception message.

### EXP196-09 — Read-only and non-atomic consistency
- **EXP196-096 — Owner state unchanged.** Adapter state unchanged.
- **EXP196-097 — No Memory Core write.** Record/version/relation/event counts unchanged.
- **EXP196-098 — No cross-owner transaction claim.** Exact consistency model retained.
- **EXP196-099 — Different owner read instants.** No global simultaneity claim.
- **EXP196-100 — No global currentness claim.** Pinned revision only.
- **EXP196-101 — No owner snapshot token invented.** None unless explicit extension.
- **EXP196-102 — Sequential call order deterministic.** Sorted object key order.
- **EXP196-103 — No parallel calls.** Max in-flight owner calls is one.
- **EXP196-104 — No network/model invocation.** No such dependency.

### EXP196-10 — Downstream governance and ownership
- **EXP196-105 — No AL-272-69 invocation.** Validator untouched.
- **EXP196-106 — No AL-272-70 invocation.** Assembly service untouched.
- **EXP196-107 — No AL-272-68 persistence.** Repository write methods untouched.
- **EXP196-108 — No scientific inference.** No new claim or derivation.
- **EXP196-109 — No lifecycle promotion.** Owner lifecycle unchanged.
- **EXP196-110 — No execution authorization.** Explicit NOT_AUTHORIZED.
- **EXP196-111 — No second knowledge store.** No schema or table additions.
- **EXP196-112 — Owner-specific adapters remain explicit.** No fabricated AL-050/113/etc. adapter.
- **EXP196-113 — Required policy provenance.** Each request required flag preserved.
- **EXP196-114 — Optional missing object remains visible.** No disappearance from manifest.

## 4. Acceptance criteria

1. Entire request validates before owner calls.
2. Exact ObjectRefs and request IDs are strict and stable.
3. Duplicate request IDs are rejected.
4. Duplicate ObjectRefs are resolved once and retain all request aliases.
5. Different expected hashes are evaluated per request.
6. Required/optional completeness is computed without dropping failures.
7. Empty required sets are rejected.
8. Unknown owners and owner failures are preserved explicitly.
9. Snapshot ordering and digest are deterministic.
10. Snapshot explicitly disclaims atomic cross-owner consistency.
11. Resource limits are enforced without truncating content.
12. Owner data remains unchanged.
13. No migration, second store, inference, validation, persistence or authorization is introduced.

## 5. Implementation mapping

- AGI_php/src/Ownership/OwnerResolutionBatchService.php
- AGI_php/tests/al272_72_owner_resolution_batch.php

All 114 scenarios remain NOT_RUN until executed in target PHP runtime. PHP lint and CI are separate statuses.
