# EXP-198 — AL-272-74 Cross-owner DID Persistence Validation Plan

**Parent architecture:** AL-AR04-272-74  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Validate durable cross-owner provenance without copying external source payloads, creating shadow source records, or claiming global atomicity. A passing test proves only that the exact DID revision, provenance manifest, local relation projections and audit events were persisted as one Memory Core transaction and verified by exact read-back.

## 2. Execution rules

- Use an isolated SQLite database initialized from the existing database/schema/001_memory_core.sql.
- Provision namespaces through existing MemoryRepository APIs or explicit test setup.
- Do not add a migration, table, cache or second database.
- Use deterministic fixtures for owner references and AL-272-73 receipts.
- Never mark scenarios PASS from source inspection.
- No GitHub Actions/CI during intermediate implementation.
- Record PHP version, PDO drivers, SQLite version, command, stdout/stderr and exit status.
- Inject failures through controlled repository/test seams; do not corrupt canonical owner records.
- Every transaction failure must be followed by row-count and exact-version checks proving rollback.

## 3. Scenarios

Total: 120 scenarios in 10 groups. All scenarios start NOT_STARTED.

### EXP198-01 — Manifest envelope and schema

- **EXP198-001 — Valid manifest envelope.** Oracle: exact schema accepted.
- **EXP198-002 — Missing manifest ID.** Oracle: reject before transaction.
- **EXP198-003 — Missing manifest revision.** Oracle: reject.
- **EXP198-004 — Unsupported manifest schema.** Oracle: reject.
- **EXP198-005 — Unknown top-level field.** Oracle: strict rejection.
- **EXP198-006 — Empty manifest ID.** Oracle: reject.
- **EXP198-007 — Non-positive manifest revision.** Oracle: reject.
- **EXP198-008 — Wrong dossier owner.** Oracle: reject exact dossier binding.
- **EXP198-009 — Wrong dossier object type.** Oracle: reject.
- **EXP198-010 — Wrong dossier stable ID.** Oracle: reject.
- **EXP198-011 — Wrong dossier revision.** Oracle: reject.
- **EXP198-012 — Malformed dossier hash.** Oracle: reject before transaction.

### EXP198-02 — Receipt and batch integrity

- **EXP198-013 — Accepted AL-272-73 receipt.** Oracle: accepted after independent digest recomputation.
- **EXP198-014 — Rejected receipt.** Oracle: persistence forbidden.
- **EXP198-015 — Wrong receipt service ID.** Oracle: reject.
- **EXP198-016 — Malformed receipt digest.** Oracle: reject.
- **EXP198-017 — Receipt digest tampering.** Oracle: reject.
- **EXP198-018 — Receipt DID digest mismatch.** Oracle: reject.
- **EXP198-019 — Receipt DID ID mismatch.** Oracle: reject.
- **EXP198-020 — Receipt DID revision mismatch.** Oracle: reject.
- **EXP198-021 — Batch snapshot digest mismatch.** Oracle: reject.
- **EXP198-022 — Batch reference mismatch.** Oracle: reject.
- **EXP198-023 — Unsupported consistency model.** Oracle: reject.
- **EXP198-024 — Global atomicity claim.** Oracle: reject.

### EXP198-03 — Exact input and binding set

- **EXP198-025 — One required input.** Oracle: one manifest binding.
- **EXP198-026 — Multiple owners.** Oracle: each owner preserved distinctly.
- **EXP198-027 — Same stable ID, different owners.** Oracle: refs remain distinct.
- **EXP198-028 — Same owner and ID, different revisions.** Oracle: exact revision identities retained where dossier policy permits.
- **EXP198-029 — Missing required binding.** Oracle: reject.
- **EXP198-030 — Extra required binding.** Oracle: reject.
- **EXP198-031 — Duplicate request ID.** Oracle: reject.
- **EXP198-032 — Duplicate binding row.** Oracle: reject.
- **EXP198-033 — Duplicate ObjectRef alias.** Oracle: reject when it aliases one DID input ambiguously.
- **EXP198-034 — Wrong node ID.** Oracle: reject.
- **EXP198-035 — Epistemic type substitution.** Oracle: reject.
- **EXP198-036 — Input role substitution.** Oracle: reject.

### EXP198-04 — ObjectRef and hash integrity

- **EXP198-037 — Exact four-field ObjectRef.** Oracle: accepted.
- **EXP198-038 — Missing owner ID.** Oracle: reject.
- **EXP198-039 — Missing object type.** Oracle: reject.
- **EXP198-040 — Missing stable ID.** Oracle: reject.
- **EXP198-041 — Missing revision.** Oracle: reject.
- **EXP198-042 — String revision.** Oracle: reject; no coercion.
- **EXP198-043 — Zero or negative revision.** Oracle: reject.
- **EXP198-044 — Floating revision alias.** Oracle: reject.
- **EXP198-045 — Malformed content hash.** Oracle: reject.
- **EXP198-046 — Uppercase hash normalization.** Oracle: deterministic normalization or explicit rejection per contract; never ambiguous.
- **EXP198-047 — Owner content hash differs from DID input hash.** Oracle: reject.
- **EXP198-048 — Canonical JSON key order.** Oracle: same semantic content yields same canonical hash.

### EXP198-05 — External payload exclusion and owner boundaries

- **EXP198-049 — External reference only.** Oracle: manifest stores ref/hash, no payload.
- **EXP198-050 — Source payload supplied in manifest input.** Oracle: reject unknown payload field.
- **EXP198-051 — Adapter-private metadata supplied.** Oracle: reject.
- **EXP198-052 — Access token supplied.** Oracle: reject and do not persist secret.
- **EXP198-053 — Credential field nested in metadata.** Oracle: reject under closed schema.
- **EXP198-054 — Binary payload.** Oracle: reject.
- **EXP198-055 — External stable ID in SQL relation endpoint.** Oracle: reject before transaction.
- **EXP198-056 — External ObjectRef not converted into local shadow record.** Oracle: no shadow row created.
- **EXP198-057 — Two external owners with same ID.** Oracle: no collision.
- **EXP198-058 — Unknown external owner.** Oracle: preserve only if receipt proves the exact registered adapter resolution.
- **EXP198-059 — Owner metadata omitted.** Oracle: no inference or fallback.
- **EXP198-060 — Owner ID case changed.** Oracle: exact mismatch rejection.

### EXP198-06 — Atomic commit and rollback

- **EXP198-061 — New DID plus new manifest.** Oracle: both versions and relation commit together.
- **EXP198-062 — Failure during DID version insert.** Oracle: no manifest, relation or event remains.
- **EXP198-063 — Failure during manifest insert.** Oracle: DID insert rolls back.
- **EXP198-064 — Failure during local relation insert.** Oracle: both records roll back.
- **EXP198-065 — Failure during DID-manifest relation insert.** Oracle: both records roll back.
- **EXP198-066 — Failure during audit event insert.** Oracle: all transaction writes roll back.
- **EXP198-067 — Commit success.** Oracle: one committed transaction.
- **EXP198-068 — Commit outcome uncertain.** Oracle: explicit uncertainty and exact reread instruction.
- **EXP198-069 — No nested transaction.** Oracle: reject before partial writes.
- **EXP198-070 — No owner call inside transaction.** Oracle: repository has no adapter/network dependency.
- **EXP198-071 — No write outside transaction.** Oracle: no partial record/event side effect.
- **EXP198-072 — Rollback row counts.** Oracle: all affected tables return to baseline counts.

### EXP198-07 — Dual identity and optimistic concurrency

- **EXP198-073 — First DID and manifest revision.** Oracle: both revision 1.
- **EXP198-074 — New DID revision with expected manifest revision.** Oracle: both advance consistently.
- **EXP198-075 — Stale DID expected version.** Oracle: entire transaction rejected.
- **EXP198-076 — Stale manifest expected version.** Oracle: entire transaction rejected.
- **EXP198-077 — DID identity collision.** Oracle: reject.
- **EXP198-078 — Manifest identity collision.** Oracle: reject.
- **EXP198-079 — Manifest logical-key collision.** Oracle: reject.
- **EXP198-080 — Manifest attached to another DID.** Oracle: reject.
- **EXP198-081 — Manifest revision skips unexpectedly.** Oracle: reject.
- **EXP198-082 — DID revision skips unexpectedly.** Oracle: reject.
- **EXP198-083 — Concurrent DID writer.** Oracle: one writer succeeds; stale writer rejected.
- **EXP198-084 — Concurrent manifest writer.** Oracle: one writer succeeds; stale writer rejected.

### EXP198-08 — Idempotence and relation integrity

- **EXP198-085 — Identical DID and manifest retry.** Oracle: UNCHANGED after read-back.
- **EXP198-086 — Same DID, changed manifest.** Oracle: provenance conflict, not UNCHANGED.
- **EXP198-087 — Changed DID, unchanged manifest.** Oracle: reject inconsistent binding or require new exact manifest revision.
- **EXP198-088 — Same relation ID, same context.** Oracle: exact idempotent match only.
- **EXP198-089 — Same relation ID, changed endpoint.** Oracle: conflict.
- **EXP198-090 — Same relation ID, changed hash context.** Oracle: conflict.
- **EXP198-091 — Duplicate manifest relation.** Oracle: reject or verify exact existing relation according to idempotence contract.
- **EXP198-092 — Missing local input relation.** Oracle: read-back failure.
- **EXP198-093 — Extra local input relation.** Oracle: read-back failure.
- **EXP198-094 — Relation points to wrong manifest revision.** Oracle: reject.
- **EXP198-095 — Relation points to wrong DID revision.** Oracle: reject.
- **EXP198-096 — Relation context hash mismatch.** Oracle: reject.

### EXP198-09 — Read-back and audit history

- **EXP198-097 — DID exact version read-back.** Oracle: exact content and hash.
- **EXP198-098 — Manifest exact version read-back.** Oracle: exact content and hash.
- **EXP198-099 — DID hash mismatch after commit.** Oracle: COMMITTED_READBACK_UNVERIFIED.
- **EXP198-100 — Manifest hash mismatch after commit.** Oracle: COMMITTED_READBACK_UNVERIFIED.
- **EXP198-101 — Receipt digest mismatch on read-back.** Oracle: COMMITTED_READBACK_UNVERIFIED.
- **EXP198-102 — Relation mismatch on read-back.** Oracle: COMMITTED_READBACK_UNVERIFIED.
- **EXP198-103 — Exact historical manifest revision.** Oracle: retrievable after a later revision.
- **EXP198-104 — Earlier DID-to-manifest link.** Oracle: remains unchanged.
- **EXP198-105 — Append-only trigger enforcement.** Oracle: update/delete of historical version is rejected.
- **EXP198-106 — Audit event for DID.** Oracle: exact ID, version and content hash.
- **EXP198-107 — Audit event for manifest.** Oracle: exact ID, version and content hash.
- **EXP198-108 — Audit event for relation.** Oracle: relation identity and exact revisions recorded.

### EXP198-10 — Budgets, lifecycle and epistemic limits

- **EXP198-109 — Manifest exactly at byte limit.** Oracle: accepted if all other limits pass.
- **EXP198-110 — Manifest one byte above limit.** Oracle: reject before transaction.
- **EXP198-111 — Receipt above byte limit.** Oracle: reject.
- **EXP198-112 — Input count above limit.** Oracle: reject.
- **EXP198-113 — Relation count above limit.** Oracle: reject.
- **EXP198-114 — Optional unresolved IDs.** Oracle: preserved without being treated as required evidence.
- **EXP198-115 — Candidate lifecycle.** Oracle: DID and manifest remain candidate.
- **EXP198-116 — Attempted scientific promotion.** Oracle: reject/ignore; no promotion capability.
- **EXP198-117 — Attempted execution authorization.** Oracle: NOT_AUTHORIZED.
- **EXP198-118 — Later owner withdrawal.** Oracle: historical manifest remains unchanged.
- **EXP198-119 — Later owner revision.** Oracle: historical ObjectRef remains pinned to old revision.
- **EXP198-120 — No global atomicity inference.** Oracle: consistency model remains PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER.

## 4. Execution report template

For every executed scenario record:

- scenario ID and exact fixture revision;
- repository commit SHA;
- PHP version and loaded extensions;
- PDO driver and SQLite version;
- command and process exit code;
- expected and actual output;
- baseline and post-run row counts for memory_records, memory_record_versions, memory_relations and memory_events;
- exact DID and manifest revisions read back;
- canonical content hashes;
- transaction outcome;
- whether any external owner call occurred (must be no during transaction);
- reviewer and execution timestamp.

A scenario is PASS only after its oracle is observed from an actual execution. Source presence, authored assertions, static inspection and CI configuration are not execution evidence.
