# EXP-195 — AL-272-71 Owner Adapter Contracts Validation Plan

**Parent architecture:** AL-AR04-272-71  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Validate strict ObjectRef routing, deterministic adapter registration, exact historical Memory Core reads, canonical content hash verification, response-envelope integrity and read-only behavior.

A passing resolution test proves only that the adapter returned the exact owner object and that returned content matches the owner's stored hash. It does not prove scientific validity, truth, authority or execution safety.

## 2. Scenario execution rules

- Use an isolated SQLite database initialized from existing database/schema/001_memory_core.sql.
- Provision the test namespace and source records through existing MemoryRepository APIs.
- Do not create migrations, tables, cache tables or shadow records.
- Record PHP version, PDO drivers, SQLite version, command, stdout/stderr and exit status.
- Do not mark scenarios PASS from source inspection.
- No GitHub Actions/CI during intermediate implementation.
- Failure injection must not mutate canonical owner data.

## 3. Scenarios

Total: 90 scenarios in 8 groups.

### EXP195-01 — ObjectRef shape and exact types

- **EXP195-001 — Valid exact ref.** Four required fields with positive integer revision. Oracle: accepted.
- **EXP195-002 — Missing owner.** Oracle: INVALID_OBJECT_REF.
- **EXP195-003 — Missing object type.** Oracle: INVALID_OBJECT_REF.
- **EXP195-004 — Missing stable ID.** Oracle: INVALID_OBJECT_REF.
- **EXP195-005 — Missing revision.** Oracle: INVALID_OBJECT_REF.
- **EXP195-006 — Empty owner.** Oracle: INVALID_OBJECT_REF.
- **EXP195-007 — Empty object type.** Oracle: INVALID_OBJECT_REF.
- **EXP195-008 — Empty stable ID.** Oracle: INVALID_OBJECT_REF.
- **EXP195-009 — Zero revision.** Oracle: INVALID_OBJECT_REF.
- **EXP195-010 — Negative revision.** Oracle: INVALID_OBJECT_REF.
- **EXP195-011 — Numeric-string revision.** Oracle: reject; no coercion.
- **EXP195-012 — Floating-point revision.** Oracle: reject.
- **EXP195-013 — Null revision.** Oracle: reject.
- **EXP195-014 — Floating alias.** current/latest. Oracle: reject.
- **EXP195-015 — Unknown ObjectRef field.** Oracle: reject under strict contract.

### EXP195-02 — Registry configuration and routing

- **EXP195-016 — Single adapter registration.** Oracle: exact owner route.
- **EXP195-017 — Two different owner registrations.** Oracle: both route independently.
- **EXP195-018 — Duplicate owner ID.** Oracle: constructor/configuration rejection.
- **EXP195-019 — Empty adapter owner ID.** Oracle: reject.
- **EXP195-020 — Whitespace adapter owner ID.** Oracle: reject.
- **EXP195-021 — Unknown owner.** Oracle: OWNER_ADAPTER_NOT_REGISTERED.
- **EXP195-022 — Case-different owner.** Oracle: no case folding; unknown owner.
- **EXP195-023 — No fallback adapter.** Oracle: unknown owner is not routed to Memory Core.
- **EXP195-024 — Exact ref pass-through.** Oracle: adapter receives byte/value-equivalent ref.
- **EXP195-025 — Adapter owner mismatch.** Oracle: ADAPTER_CONTRACT_VIOLATION.
- **EXP195-026 — Requested ref mutation.** Oracle: malformed response rejected.
- **EXP195-027 — Resolved ref mismatch.** Oracle: ADAPTER_CONTRACT_VIOLATION.
- **EXP195-028 — Wrong resolved revision.** Oracle: ADAPTER_CONTRACT_VIOLATION.
- **EXP195-029 — Wrong resolved object type.** Oracle: ADAPTER_CONTRACT_VIOLATION.
- **EXP195-030 — Invalid returned hash.** Oracle: ADAPTER_CONTRACT_VIOLATION.

### EXP195-03 — Memory Core exact historical reads

- **EXP195-031 — Existing exact revision 1.** Oracle: RESOLVED.
- **EXP195-032 — Existing exact revision 2.** Oracle: returns revision 2, not current by accident.
- **EXP195-033 — Missing stable ID.** Oracle: OBJECT_NOT_FOUND.
- **EXP195-034 — Missing historical revision.** Oracle: OBJECT_NOT_FOUND.
- **EXP195-035 — Requested current revision explicitly.** Oracle: exact version returned.
- **EXP195-036 — Requested older revision after newer exists.** Oracle: older exact version returned.
- **EXP195-037 — Object type mismatch.** Oracle: OBJECT_TYPE_MISMATCH.
- **EXP195-038 — Wrong owner ID.** Oracle: INVALID_OBJECT_REF; never query another owner.
- **EXP195-039 — Version metadata agreement.** Oracle: metadata version_no equals requested revision.
- **EXP195-040 — Stable ID and revision identity.** Oracle: same ID/different revisions remain distinct refs.

### EXP195-04 — Content hash and integrity

- **EXP195-041 — Valid canonical hash.** Oracle: RESOLVED with exact SHA-256.
- **EXP195-042 — Hash recomputed from canonical content.** Oracle: exact equality.
- **EXP195-043 — Stored hash malformed.** Oracle: CONTENT_HASH_MISMATCH.
- **EXP195-044 — Stored hash differs from content.** Oracle: CONTENT_HASH_MISMATCH.
- **EXP195-045 — Content JSON malformed.** Oracle: OWNER_UNAVAILABLE or stable integrity failure; never RESOLVED.
- **EXP195-046 — Unicode content.** Oracle: canonical hash remains exact.
- **EXP195-047 — Nested map key order.** Oracle: canonical normalization reproduces same hash.
- **EXP195-048 — Numeric representation.** Oracle: preserve JSON_PRESERVE_ZERO_FRACTION semantics.
- **EXP195-049 — List ordering.** Oracle: list order is not normalized away.
- **EXP195-050 — No hash repair.** Oracle: source hash unchanged after mismatch.

### EXP195-05 — Result envelope and metadata

- **EXP195-051 — Resolved envelope complete.** Oracle: status, owner, requested/ref, hash, content and metadata present.
- **EXP195-052 — Requested ref preserved.** Oracle: exact tuple unchanged.
- **EXP195-053 — Resolved ref exact.** Oracle: all four fields equal.
- **EXP195-054 — Namespace metadata.** Oracle: returned as owner metadata.
- **EXP195-055 — Lifecycle metadata.** Oracle: preserved, not promoted.
- **EXP195-056 — Record status metadata.** Oracle: preserved, not reinterpreted.
- **EXP195-057 — Content not exposed on failure.** Oracle: no fallback content in non-resolved result.
- **EXP195-058 — Diagnostics stable.** Oracle: machine-readable codes, no SQL/credentials.
- **EXP195-059 — No PDO exposure.** Oracle: result contains no PDO or repository object.
- **EXP195-060 — No truth score.** Oracle: result does not invent confidence/truth status.

### EXP195-06 — Read-only and deterministic behavior

- **EXP195-061 — Read-only row count.** Oracle: records/versions/relations/events counts unchanged.
- **EXP195-062 — Read-only content hash.** Oracle: source content hash unchanged.
- **EXP195-063 — Repeated exact read.** Oracle: same status, ref and hash.
- **EXP195-064 — Exact revision remains pinned.** Oracle: adding revision 2 does not alter a later request for revision 1.
- **EXP195-065 — No local shadow record.** Oracle: no extra record created.
- **EXP195-066 — No relation creation.** Oracle: relation count unchanged.
- **EXP195-067 — No audit event.** Oracle: read does not append write event.
- **EXP195-068 — No cache fallback.** Oracle: unavailable owner does not return previously observed content.
- **EXP195-069 — No network dependency.** Oracle: registry and Memory Core adapter work offline.
- **EXP195-070 — No model dependency.** Oracle: no model runtime or credentials required.

### EXP195-07 — Owner failure and contract violations

- **EXP195-071 — Owner unavailable.** Oracle: OWNER_UNAVAILABLE.
- **EXP195-072 — Repository exception.** Oracle: stable availability result, no fabricated record.
- **EXP195-073 — Adapter returns malformed envelope.** Oracle: ADAPTER_CONTRACT_VIOLATION.
- **EXP195-074 — Adapter omits requested ref.** Oracle: contract violation.
- **EXP195-075 — Adapter returns another owner.** Oracle: contract violation.
- **EXP195-076 — Adapter returns content with bad hash.** Oracle: contract violation.
- **EXP195-077 — Adapter returns content for wrong stable ID.** Oracle: contract violation.
- **EXP195-078 — Adapter returns content for wrong revision.** Oracle: contract violation.
- **EXP195-079 — Adapter throws unexpected exception.** Oracle: no successful resolution; stable unavailable/error boundary.
- **EXP195-080 — Partial resolution set.** Oracle: later batch integration must not report a complete set when any owner fails.

### EXP195-08 — Integration and governance

- **EXP195-081 — Memory Core adapter registered once.** Oracle: owner ID is memory_core.
- **EXP195-082 — External owner unregistered.** Oracle: no fallback, OWNER_ADAPTER_NOT_REGISTERED.
- **EXP195-083 — Adapter does not persist DID.** Oracle: no call to AL-272-68.
- **EXP195-084 — Adapter does not validate DID.** Oracle: no call to AL-272-69.
- **EXP195-085 — Adapter does not assemble DID.** Oracle: no call to AL-272-70.
- **EXP195-086 — No schema migration.** Oracle: schema unchanged.
- **EXP195-087 — No second knowledge store.** Oracle: only existing MemoryRepository is read.
- **EXP195-088 — No autonomous promotion.** Oracle: lifecycle remains owner-provided.
- **EXP195-089 — No scientific certification.** Oracle: resolution result carries no scientific-validity claim.
- **EXP195-090 — No execution authorization.** Oracle: resolution result cannot authorize an experiment.

## 4. Acceptance criteria

1. All ObjectRef fields are validated with strict PHP types.
2. Registry routing is exact, unique and fail-closed.
3. Unknown owners never fall back to Memory Core.
4. Memory Core reads the exact requested historical revision.
5. Object type, stable ID and revision are verified.
6. Canonical content hash is recomputed and compared with stored hash.
7. Hash mismatches never repair or mutate owner data.
8. Non-resolved results never carry substitute content.
9. Registry validates adapter response integrity.
10. Read-only behavior is verified by database snapshots.
11. No migration, cache, shadow store or network/model dependency is introduced.
12. Resolution is not represented as scientific validation or authorization.

## 5. Implementation mapping

- AGI_php/src/Ownership/OwnerObjectAdapterInterface.php
- AGI_php/src/Ownership/OwnerAdapterRegistry.php
- AGI_php/src/Ownership/MemoryCoreOwnerObjectAdapter.php
- AGI_php/tests/al272_71_owner_adapter_contracts.php

All 90 scenarios are NOT_RUN until executed in target runtime. PHP lint and CI are separate statuses.
