# EXP-192 — AL-272-68 Derived Insight Persistence and First Vertical Slice Validation Plan

**Architecture:** AL-AR04-272-68  
**Version:** 1.0 · **Date:** 2026-12-22  
**Status:** scenarios specified; atomic repository primitive and test source added; fixtures NOT_STARTED; tests NOT_RUN

## 1. Objective

Validate the first structured-input persistence slice for Derived Insight Dossiers using existing SQL Memory Core structures. Scenarios cover exact revision resolution, hash checks, envelope/graph validation, atomic persistence, relation projections, idempotency, rollback, replay and non-promotion boundaries.

This plan does not validate scientific truth, natural-language reasoning, external owner adapters, causal inference, formal proof, statistical synthesis or autonomous discovery.

## 2. Fixture contract

Every fixture declares:
- isolated SQLite database and installed migration versions;
- namespace inventory and selected namespace;
- Memory Core records with multiple immutable versions and hashes;
- expected ObjectRefs and epistemic types;
- DID envelope schema version;
- graph nodes, edges and derivation steps;
- relation projections with exact dossier revision context;
- injected failure stage where applicable;
- expected receipt and lifecycle state.

Every oracle checks exact database rows before/after, immutable version preservation, relation cardinality, event count, content hash, exact input revision and absence of partial writes.

## 3. Scenarios

### A. Repository and namespace capability

- **EXP192-001 — Existing namespace reuse.** Fixture: An authorized scientific-candidate namespace exists. Oracle: Its exact ID is reused; no duplicate namespace is created.
- **EXP192-002 — Missing compatible namespace.** Fixture: No compatible namespace exists. Oracle: Stop with NAMESPACE_NOT_CONFIGURED; no implicit namespace creation.
- **EXP192-003 — Memory Core migration absent.** Fixture: Required tables are absent. Oracle: Fail before writes with MEMORY_SCHEMA_UNAVAILABLE.
- **EXP192-004 — Source code present but DB uninitialized.** Fixture: PHP classes exist but SQLite tables do not. Oracle: No claim of operational readiness; no auto-bootstrap during persistence.
- **EXP192-005 — Historical repository domain mismatch.** Fixture: DID graph is submitted to the historical lineage validator. Oracle: Reject route; do not relabel DID nodes as HistoricalSource/MethodCandidate.
- **EXP192-006 — Operation graph is not DID store.** Fixture: A dossier contains observations and alternatives. Oracle: It is not written into algorithm-operation graph tables.
- **EXP192-007 — Namespace ownership conflict.** Fixture: Namespace exists but belongs to another knowledge domain. Oracle: Do not reuse merely because it exists.
- **EXP192-008 — Read-only audit boundary.** Fixture: Repository inspection runs. Oracle: No source file, migration or database row is mutated.
- **EXP192-065 — Namespace not provisioned.** Fixture: DID request names a namespace absent from `memory_namespaces`. Oracle: Reject with DID_NAMESPACE_NOT_CONFIGURED; no namespace or dossier row is created.
- **EXP192-066 — Namespace ownership is external.** Fixture: Caller supplies a new namespace key. Oracle: DID persistence does not provision it implicitly; namespace creation remains an explicit administrative/setup operation.

### B. Exact input resolution and provenance

- **EXP192-009 — Exact record revision.** Fixture: Input has versions 1, 2 and 3; request pins version 2. Oracle: Version 2 bytes/hash are used.
- **EXP192-010 — Floating reference rejection.** Fixture: ObjectRef omits revision ID. Oracle: Sealed dossier validation rejects it.
- **EXP192-011 — Missing historical revision.** Fixture: Requested version does not exist. Oracle: Hard failure; no candidate record is persisted.
- **EXP192-012 — Content hash mismatch.** Fixture: Supplied hash differs from stored version. Oracle: Hard integrity failure before transaction.
- **EXP192-013 — Owner mismatch.** Fixture: Ref claims memory_core but resolves to incompatible owner/type. Oracle: Resolution fails without fallback.
- **EXP192-014 — Record type mismatch.** Fixture: ObjectRef object_type differs from resolved record_type. Oracle: Hard failure.
- **EXP192-015 — Exact old revision remains pinned.** Fixture: Upstream record advances after dossier creation. Oracle: Existing dossier still references its original revision.
- **EXP192-016 — Missing source provenance.** Fixture: Record has no source relation but is declared a source-backed observation. Oracle: Missing provenance is preserved; source-backed status is not claimed.

### C. Envelope and graph validation

- **EXP192-017 — Valid minimal dossier.** Fixture: One exact input, one assumption, one candidate conclusion and one complete derivation step. Oracle: Structural validation passes with candidate status.
- **EXP192-018 — Missing required envelope field.** Fixture: Dossier omits knowledge_snapshot. Oracle: Validation fails before transaction.
- **EXP192-019 — Unsupported schema version.** Fixture: Unknown major version. Oracle: Reject or invoke explicit compatibility handler; no silent interpretation.
- **EXP192-020 — Duplicate node ID.** Fixture: Two nodes share node_id. Oracle: Graph validation rejects dossier.
- **EXP192-021 — Duplicate edge ID.** Fixture: Two edges share edge_id. Oracle: Graph validation rejects dossier.
- **EXP192-022 — Dangling edge endpoint.** Fixture: Edge references missing node. Oracle: Graph validation rejects dossier.
- **EXP192-023 — Cross-dossier endpoint.** Fixture: Edge references a node ID from another dossier without ObjectRef. Oracle: Reject foreign local identifier.
- **EXP192-024 — Missing derivation premise.** Fixture: Step omits a required premise. Oracle: Step remains incomplete; complete derivation cannot be claimed.
- **EXP192-025 — Missing output node.** Fixture: Step references no output node. Oracle: Structural validation rejects step.
- **EXP192-026 — Invalid inference label.** Fixture: Abductive step is labeled deductive. Oracle: Reject mismatch or require formal owner proof reference.
- **EXP192-027 — Epistemic status upgrade.** Fixture: SOURCE_ASSERTION becomes VALIDATED_RESULT without owner reference. Oracle: Hard validation failure.
- **EXP192-028 — Explicit unknown scope.** Fixture: Input scope is unknown. Oracle: UNKNOWN is preserved; no default scope is invented.

### D. Serialization, hashes and idempotency

- **EXP192-029 — Canonical JSON determinism.** Fixture: Equivalent fields arrive in different insertion orders. Oracle: Canonical bytes and hash are identical for the same serializer version.
- **EXP192-030 — Unsupported numeric value.** Fixture: Payload contains NaN or Infinity. Oracle: Reject or use explicit typed unknown; platform-specific JSON output is not accepted.
- **EXP192-031 — UTF-8 validation.** Fixture: Payload contains invalid UTF-8. Oracle: Reject before persistence.
- **EXP192-032 — Payload size limit.** Fixture: Graph exceeds byte budget. Oracle: Reject before transaction.
- **EXP192-033 — Identical request retry.** Fixture: Same stable ID, canonical bytes and relation envelope submitted twice. Oracle: Second returns UNCHANGED; no duplicate version, relation or event.
- **EXP192-034 — Same payload, different relation envelope.** Fixture: Content hash matches but input projection differs. Oracle: Integrity conflict; no silent repair or extra relation.
- **EXP192-035 — Changed dossier revision.** Fixture: Candidate changes an assumption and supplies revision reason. Oracle: New immutable version appended; prior version remains readable.
- **EXP192-036 — Unknown envelope field.** Fixture: Producer adds unknown field. Oracle: Explicit compatibility policy; field is never silently discarded.

### E. Atomic persistence and transaction failures

- **EXP192-037 — Atomic first write.** Fixture: New dossier plus N direct input relations. Oracle: Record, version, relations and event commit together.
- **EXP192-038 — Relation insert failure.** Fixture: Failure injected after dossier/version insertion. Oracle: Entire transaction rolls back.
- **EXP192-039 — Event insert failure.** Fixture: Failure injected at event append. Oracle: Dossier/version and relations all roll back.
- **EXP192-040 — Commit failure.** Fixture: Transaction commit fails. Oracle: No success receipt; persistence state is reread before retry.
- **EXP192-041 — Nested transaction attempt.** Fixture: Caller already has active transaction. Oracle: Explicit rejection or documented savepoint semantics; no nested BEGIN assumption.
- **EXP192-042 — Stale concurrent revision.** Fixture: Two writers read same current version; one commits first. Oracle: Second detects stale expected version and cannot overwrite.
- **EXP192-067 — Revision without expected version.** Fixture: Existing dossier content changes but expected_current_version is absent. Oracle: Reject with DID_EXPECTED_CURRENT_VERSION_REQUIRED.
- **EXP192-068 — Stale expected version.** Fixture: Current revision is 2 but writer submits expected_current_version 1. Oracle: Reject with DID_STALE_CURRENT_VERSION; no version, relation or event is appended.
- **EXP192-069 — Concurrent stable identity insert.** Fixture: Two writers attempt the same record_id or logical identity. Oracle: SQL uniqueness permits at most one committed identity; the losing writer receives a conflict and must reread, not auto-retry.
- **EXP192-043 — Failure before transaction.** Fixture: Graph validation fails. Oracle: No transaction and no rows are written.
- **EXP192-044 — Rollback event count.** Fixture: Relation insertion fails after event preparation. Oracle: No orphan memory_events row survives.

### F. Relation projection and historical replay

- **EXP192-045 — Exact relation context.** Fixture: Dossier revision 2 consumes input version 4. Oracle: Relation context pins dossier revision 2 and input version 4 plus content hash.
- **EXP192-046 — Old relation projection retained.** Fixture: Dossier revision 3 appended. Oracle: Revision 2 relation rows remain unchanged and distinguishable.
- **EXP192-047 — External endpoint absent.** Fixture: Owner object has no Memory Core record. Oracle: No pseudo-record is fabricated; report external adapter unavailable.
- **EXP192-048 — Internal graph remains payload authority.** Fixture: Relation projection is incomplete but DID payload contains full graph. Oracle: Replay uses payload graph and reports projection discrepancy; it does not invent edges.
- **EXP192-049 — Exact replay success.** Fixture: All exact input versions remain available. Oracle: Replay reconstructs same canonical dossier hash and graph.
- **EXP192-050 — Replay input missing.** Fixture: One historical version is unavailable. Oracle: REPLAY_INCOMPLETE; current version is not substituted.
- **EXP192-051 — Replay hash mismatch.** Fixture: Stored payload hash differs from recomputed canonical bytes. Oracle: REPLAY_INTEGRITY_FAILURE.
- **EXP192-052 — Upstream revision impact.** Fixture: Input record receives a new version. Oracle: Old DID is not mutated; dependency impact is reported separately.

### G. Lifecycle, receipt and safety

- **EXP192-053 — Candidate-only persistence.** Fixture: Caller requests lifecycle accepted. Oracle: Reject; persisted status remains candidate.
- **EXP192-054 — No canonical promotion.** Fixture: Structural validation passes. Oracle: Promotion remains NOT_PROMOTED.
- **EXP192-055 — Scientific validation separation.** Fixture: Persistence succeeds without owner review. Oracle: Scientific validation remains NOT_PERFORMED.
- **EXP192-056 — Receipt field separation.** Fixture: Atomic write and read-back succeed. Oracle: Receipt separately reports persistence, structural validation, scientific validation, owner review and promotion.
- **EXP192-057 — Read-back failure after commit.** Fixture: Commit succeeds but read-back cannot verify. Oracle: COMMITTED_READBACK_UNVERIFIED, not full verified success.
- **EXP192-070 — Read-back exception after commit.** Fixture: Exact revision read-back throws after successful commit. Oracle: Return COMMITTED_READBACK_UNVERIFIED with exact record/version/hash locator and reread-before-retry instruction; do not report rollback.
- **EXP192-071 — Commit outcome exception.** Fixture: PDO commit raises an exception and durable outcome cannot be inferred from the exception alone. Oracle: Surface DID_COMMIT_OUTCOME_UNCERTAIN; caller must reread exact revision before retry.
- **EXP192-058 — No code execution.** Fixture: Payload contains algorithm/AST reference. Oracle: Stored as data only; never executed.
- **EXP192-059 — No physical experiment.** Fixture: Candidate includes a test proposal. Oracle: No hardware action occurs.
- **EXP192-060 — No deployment or runtime activation.** Fixture: Candidate is marked ready in an external draft. Oracle: Adapter does not deploy or activate it.

### H. Resource, compatibility and audit integrity

- **EXP192-061 — Node-count budget.** Fixture: Node count exceeds configured limit. Oracle: Reject before transaction.
- **EXP192-062 — Edge-count budget.** Fixture: Edge count exceeds configured limit. Oracle: Reject before transaction.
- **EXP192-063 — SQL injection payload.** Fixture: IDs and labels contain SQL metacharacters. Oracle: Parameterized storage preserves data or rejects by schema; SQL structure is unchanged.
- **EXP192-064 — Audit and migration state.** Fixture: Test database reports migration versions and trigger inventory. Oracle: Audit records observed state and does not infer local production DB state from source inspection.
- **EXP192-072 — Global relation ID reuse.** Fixture: A new dossier attempts to reuse a relation_id already bound to another dossier/revision. Oracle: Reject before writes; relation identifiers remain globally unique.
- **EXP192-073 — Nested transaction request.** Fixture: Caller already owns a PDO transaction. Oracle: DID repository rejects nested begin and leaves the caller-owned transaction active.

## 4. Acceptance criteria

- 73 unique scenarios with individual fixture/oracle contracts.
- No new schema migration is required for the first slice.
- Exact input revisions and hashes are enforced.
- Atomic persistence covers dossier, relation projections and event.
- Failure injection proves rollback at every write stage.
- Identical retries are idempotent.
- Historical replay never substitutes current revisions.
- Structural validation is not confused with scientific validation.
- Candidate status cannot be promoted by the adapter.
- Source implementation, local execution and test results are reported separately.

## 5. Execution record

| Activity | Status |
|---|---|
| Repository/source/schema inspection | COMPLETED (source inspection only) |
| Atomic MemoryRepository primitive | ADDED_TO_BRANCH; NOT_EXECUTED |
| Focused test script | ADDED_TO_BRANCH; NOT_EXECUTED |
| First-slice contract | SPECIFIED |
| Fixtures | NOT_STARTED |
| Atomic repository API | SOURCE_ADDED_UNVERIFIED; namespace/version/concurrency/read-back guards added |
| DID graph validator | NOT_IMPLEMENTED |
| DID persistence service | NOT_IMPLEMENTED |
| Read-back/replay integration | NOT_IMPLEMENTED |
| Focused test source | CREATED_NOT_EXECUTED (28 authored assertions; 10 rejection cases) |
| Local tests | NOT_RUN |
| PHP lint / static analysis | NOT_RUN |
| GitHub Actions / CI | NOT_INVOKED |
| Runtime activation / deployment | NOT_AUTHORIZED |
