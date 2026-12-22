# EXP-194 — AL-272-70 Derived Insight Dossier Assembly Validation Plan

**Parent architecture:** AL-AR04-272-70  
**Related:** EXP-192 / AL-272-68; EXP-193 / AL-272-69  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Validate deterministic orchestration from an already-formed DID envelope through structural validation, exact input-to-node binding, owner partition, revision preflight, deterministic relation projection and atomic Memory Core delegation.

A passing assembly scenario does not establish scientific truth, owner authority, proof validity, causal identification, statistical validity or execution authorization.

## 2. Execution rules

- Use the existing PHP runtime and database/schema/001_memory_core.sql in an isolated SQLite database.
- Do not create a second repository or migration for this workstream.
- Do not run GitHub Actions/CI as an intermediate feedback loop.
- Record PHP version, PDO drivers, SQLite version, command, stdout/stderr and exit status before marking tests executed.
- Never mark a scenario PASS from source inspection alone.
- Keep owner adapters, scientific validation, inference execution and canonical promotion outside this first-slice harness.
- Failure-injection tests must prove that the service never writes partial relation sets.
- Preserve the exact input dossier fixture when a negative case is constructed; record each intentional mutation.

## 3. Scenario groups and individual oracles

Total: 77 scenarios in 8 groups.

### EXP194-01 — Context, identity and structural validation

- **EXP194-001 — Complete context.** Fixture: Namespace, title and expected version supplied. Oracle: Context gate passes.
- **EXP194-002 — Missing namespace.** Fixture: Remove namespace. Oracle: Reject before validator/persistence call.
- **EXP194-003 — Blank namespace.** Fixture: Empty namespace. Oracle: Reject with context-field error.
- **EXP194-004 — Missing title.** Fixture: Remove title. Oracle: Reject before persistence.
- **EXP194-005 — Missing expected version.** Fixture: Remove expected_current_version. Oracle: Reject; no inferred current version.
- **EXP194-006 — Negative expected version.** Fixture: expected_current_version=-1. Oracle: Reject.
- **EXP194-007 — Non-integer expected version.** Fixture: Numeric string. Oracle: Reject.
- **EXP194-008 — Missing dossier ID.** Fixture: Empty dossier_id. Oracle: Stable assembly rejection.
- **EXP194-009 — Invalid dossier revision.** Fixture: Revision zero or string. Oracle: Reject before persistence.
- **EXP194-010 — Structural validator rejection.** Fixture: Remove target_claim. Oracle: VALIDATION_REJECTED; persistence NOT_ATTEMPTED.
- **EXP194-011 — Non-persistable validation report.** Fixture: Validator returns persistable=false. Oracle: No repository call.
- **EXP194-012 — Caller dossier immutability.** Fixture: Valid dossier retained before call. Oracle: Byte-equivalent PHP value after assembly.

### EXP194-02 — Lifecycle and canonical envelope integrity

- **EXP194-013 — Candidate lifecycle.** Fixture: lifecycle_status=CANDIDATE. Oracle: Candidate lifecycle gate passes.
- **EXP194-014 — Structurally validated lifecycle label.** Fixture: lifecycle_status=GRAPH_VALIDATED_STRUCTURALLY. Oracle: Rejected for current AL-272-68 payload contract; no rewrite.
- **EXP194-015 — Incomplete candidate lifecycle.** Fixture: lifecycle_status=INCOMPLETE_CANDIDATE_STORED. Oracle: Rejected until AL-272-68 explicitly supports it.
- **EXP194-016 — Accepted lifecycle.** Fixture: lifecycle_status=ACCEPTED. Oracle: Rejected; no promotion.
- **EXP194-017 — Canonical hash agreement.** Fixture: Validator hash and Memory Core canonical hash equal. Oracle: Continue.
- **EXP194-018 — Canonical hash disagreement.** Fixture: Inject validator double returning a different hash. Oracle: Reject before persistence.
- **EXP194-019 — Exact envelope preservation.** Fixture: Valid envelope with optional metadata. Oracle: Stored payload equals the exact validated dossier.
- **EXP194-020 — No assembly metadata injection.** Fixture: Valid envelope. Oracle: Service receipt is separate; dossier hash and content are unchanged.

### EXP194-03 — Memory Core revision preflight

- **EXP194-021 — Initial revision.** Fixture: No record, dossier revision 1, expected version 0. Oracle: Create revision 1.
- **EXP194-022 — Initial revision skipped.** Fixture: No record, dossier revision 2. Oracle: Reject before write.
- **EXP194-023 — Initial expected version nonzero.** Fixture: No record, expected version 1. Oracle: Reject before write.
- **EXP194-024 — Next revision.** Fixture: Current version 1, dossier revision 2, expected version 1. Oracle: Append version 2.
- **EXP194-025 — Idempotent current revision.** Fixture: Current version 1, dossier revision 1, same content hash, expected version 1. Oracle: UNCHANGED.
- **EXP194-026 — Same revision changed content.** Fixture: Current version 1, dossier revision 1, different content hash. Oracle: Reject; do not silently append version 2.
- **EXP194-027 — Stale expected version.** Fixture: Current version 2, expected version 1. Oracle: Reject before write.
- **EXP194-028 — Skipped target revision.** Fixture: Current version 1, target dossier revision 3. Oracle: Reject.
- **EXP194-029 — Future expected version.** Fixture: Current version 1, expected version 3. Oracle: Reject.
- **EXP194-030 — Record type collision.** Fixture: Existing dossier ID belongs to another record type. Oracle: Reject before write.
- **EXP194-031 — Stable record identity.** Fixture: Existing dossier ID with conflicting namespace/title/logical identity. Oracle: AL-272-68 rejects identity conflict; no mutation.

### EXP194-04 — Owner partition and exact references

- **EXP194-032 — Memory Core owner.** Fixture: Every input owner_id=memory_core. Oracle: Continue to mapping.
- **EXP194-033 — One external owner.** Fixture: One input owned by AL-050. Oracle: OWNER_ADAPTER_REQUIRED; no write.
- **EXP194-034 — Multiple external owners.** Fixture: Inputs owned by AL-050 and AL-113. Oracle: Sorted exact owner list; no write.
- **EXP194-035 — Mixed local/external inputs.** Fixture: One Memory Core and one external input. Oracle: Reject whole request; no partial local persistence.
- **EXP194-036 — Missing owner ID.** Fixture: Owner absent. Oracle: Reject malformed reference.
- **EXP194-037 — Floating revision.** Fixture: revision_id=current. Oracle: Structural validation rejects; no repository call.
- **EXP194-038 — Numeric-string revision.** Fixture: revision_id="1". Oracle: Exact integer contract rejects before repository call.
- **EXP194-039 — Missing exact source revision.** Fixture: Structurally valid Memory Core ref points to absent historical version. Oracle: Repository rejects; no dossier row.
- **EXP194-040 — Input type mismatch.** Fixture: ObjectRef type differs from stored Memory Core record type. Oracle: Repository rejects.
- **EXP194-041 — Input content hash mismatch.** Fixture: Valid hash syntax but wrong value. Oracle: Repository rejects; no dossier write.
- **EXP194-042 — Self-reference.** Fixture: Input stable ID equals dossier ID. Oracle: Assembly rejects before repository call.

### EXP194-05 — Input-to-node mapping and epistemic preservation

- **EXP194-043 — Exactly one matching node.** Fixture: One node has exact canonical ObjectRef. Oracle: One relation projection is built.
- **EXP194-044 — No matching node.** Fixture: No graph node binds input ObjectRef. Oracle: Stable assembly rejection.
- **EXP194-045 — Multiple matching nodes.** Fixture: Two nodes bind same exact ObjectRef. Oracle: Ambiguous mapping rejected; no arbitrary first match.
- **EXP194-046 — Candidate-local node.** Fixture: Node has candidate_local=true and no ObjectRef. Oracle: No input relation is fabricated for that node.
- **EXP194-047 — Input hash preserved.** Fixture: Node and input hashes match. Oracle: Relation contains exact hash.
- **EXP194-048 — Node hash mismatch.** Fixture: Node hash differs from input hash. Oracle: Reject before repository call.
- **EXP194-049 — Epistemic type preserved.** Fixture: Input OBSERVATION and node OBSERVATION. Oracle: Relation retains OBSERVATION.
- **EXP194-050 — Input role preserved.** Fixture: Input role=premise. Oracle: Relation retains exact role.
- **EXP194-051 — Duplicate exact input refs.** Fixture: Duplicate ObjectRef in inputs. Oracle: AL-272-69 rejects before assembly mapping.

### EXP194-06 — Deterministic relation projection and provenance

- **EXP194-052 — Deterministic relation ID.** Fixture: Same dossier revision and exact ObjectRef twice. Oracle: Identical relation ID.
- **EXP194-053 — Revision-scoped relation ID.** Fixture: Same dossier ID/input but next dossier revision. Oracle: Different relation ID.
- **EXP194-054 — Input source refs preserved.** Fixture: source_refs list supplied. Oracle: Relation evidence preserves the list exactly.
- **EXP194-055 — Owner result ref preserved.** Fixture: owner_result_ref supplied as data. Oracle: Preserved without owner resolution.
- **EXP194-056 — Relation schema version.** Fixture: Standard input. Oracle: Relation projection uses declared schema version 1.0.
- **EXP194-057 — Stable input ordering.** Fixture: Reorder independent inputs. Oracle: Set of deterministic relation IDs is unchanged; persisted relation comparison is order-independent.
- **EXP194-058 — Conflicting same-revision relation envelope.** Fixture: Same dossier revision but role/node mapping changes. Oracle: Stable relation ID collision is rejected by AL-272-68; old projection is not overwritten.

### EXP194-07 — Persistence delegation, atomicity and receipt

- **EXP194-059 — Single repository delegation.** Fixture: Valid multi-input dossier. Oracle: One storeRecordWithRelations call receives the complete relation list.
- **EXP194-060 — No partial owner write.** Fixture: Mixed-owner inputs. Oracle: Repository is never called.
- **EXP194-061 — Unconfigured namespace.** Fixture: Namespace is not provisioned. Oracle: Repository rejects; no dossier or relation rows.
- **EXP194-062 — Atomic relation failure.** Fixture: Inject relation insert failure in Memory Core. Oracle: Entire transaction rolls back.
- **EXP194-063 — Atomic event failure.** Fixture: Inject event insert failure. Oracle: Entire transaction rolls back.
- **EXP194-064 — Read-back verified.** Fixture: Commit and exact read-back succeed. Oracle: Nested receipt remains verified.
- **EXP194-065 — Read-back unverified.** Fixture: Commit succeeds but read-back fails. Oracle: Service preserves COMMITTED_READBACK_UNVERIFIED.
- **EXP194-066 — Commit outcome uncertain.** Fixture: Repository returns/throws uncertain commit outcome. Oracle: Service never reports verified success.
- **EXP194-067 — Repository exception.** Fixture: Missing input or concurrency conflict. Oracle: Exception remains visible; not converted to success.

### EXP194-08 — Epistemic boundaries and deterministic service output

- **EXP194-068 — Scientific validation boundary.** Fixture: Structural validation passes. Oracle: scientific_validation remains NOT_PERFORMED.
- **EXP194-069 — Promotion boundary.** Fixture: Persistence succeeds. Oracle: canonical_promotion remains NOT_PROMOTED.
- **EXP194-070 — Execution boundary.** Fixture: Dossier contains a test proposal. Oracle: execution_authorization remains NOT_AUTHORIZED.
- **EXP194-071 — Deterministic validation report.** Fixture: Same dossier and context. Oracle: Validation report remains byte-for-byte equivalent.
- **EXP194-072 — Deterministic owner list.** Fixture: External owner IDs supplied in different input order. Oracle: required_owners sorted deterministically.
- **EXP194-073 — No network access.** Fixture: Run service with network unavailable. Oracle: Assembly behavior is unchanged.
- **EXP194-074 — No model invocation.** Fixture: Run service without model credentials/runtime. Oracle: Assembly behavior is unchanged.
- **EXP194-075 — No schema migration.** Fixture: Inspect schema before and after harness setup. Oracle: Existing Memory Core schema only; no new table/migration.
- **EXP194-076 — No canonical store duplication.** Fixture: Inspect write calls. Oracle: All writes delegate to existing MemoryRepository.
- **EXP194-077 — No caller payload mutation.** Fixture: Deep snapshot before call. Oracle: Exact PHP value unchanged after success and rejection.

## 4. Aggregate acceptance criteria

1. All hard-invalid envelopes are rejected before persistence.
2. External-owner inputs are reported and never shadow-copied.
3. Mixed-owner input lists are rejected as a whole.
4. Every supported input binds to exactly one persisted graph node.
5. The canonical hash equals the exact persisted dossier payload hash.
6. Initial, next and idempotent revisions are distinguished without revision drift.
7. Same-revision changed content cannot be appended as a hidden next revision.
8. Deterministic relation IDs and exact input projections are preserved.
9. Atomic writes, commit uncertainty and read-back status remain AL-272-68 responsibilities.
10. No scientific validation, canonical promotion or execution authorization is claimed.
11. No schema migration, second repository or duplicate knowledge store is introduced.
12. Runtime, lint, test and CI outcomes are recorded separately.

## 5. Implementation mapping

- Service: AGI_php/src/Analysis/DerivedInsightDossierAssemblyService.php
- Focused harness: AGI_php/tests/al272_70_derived_insight_dossier_assembly.php
- Architecture: docs/architecture/00AR-04_AL-AR04-272-70_DERIVED_INSIGHT_DOSSIER_ASSEMBLY_SERVICE.md

The focused harness currently contains 53 authored assertions and has NOT RUN. The 77 EXP-194 scenarios are planned, not executed. PHP lint and CI have NOT RUN.

## 6. Result ledger

| Measure | Planned | Observed |
|---|---:|---|
| Scenario count | 77 | NOT_RUN |
| Context/identity cases | Multiple | NOT_RUN |
| Revision/replay cases | Multiple | NOT_RUN |
| Owner/reference cases | Multiple | NOT_RUN |
| Node-binding cases | Multiple | NOT_RUN |
| Relation/provenance cases | Multiple | NOT_RUN |
| Atomic persistence cases | Multiple | NOT_RUN |
| Focused assertions | 44 authored | NOT_RUN |
| PHP lint | Required | NOT_RUN |
| CI | Not invoked by default | NOT_INVOKED |

No scenario may be marked PASS until executed in the target runtime.
