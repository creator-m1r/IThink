# EXP-193 — AL-272-69 Derived Insight Dossier Validator Validation Plan

**Parent architecture:** [AL-AR04-272-69](../architecture/00AR-04_AL-AR04-272-69_DERIVED_INSIGHT_DOSSIER_VALIDATION.md)  
**Related:** EXP-192 / AL-272-68; AL-272-67  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** scenarios authored; NOT_STARTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Objective

Validate the pure DID structural validator against deterministic positive, negative, incomplete, resource, identity, graph, epistemic and serialization cases. Every scenario has its own fixture condition and observable oracle. A passing structural test never certifies scientific validity.

## 2. Execution rules

- Use the existing PHP 8.1+ runtime and test conventions.
- No database is required for pure validator tests.
- Do not use CI as an intermediate feedback loop.
- Do not run GitHub Actions after partial steps.
- Record actual runtime, PHP version, enabled extensions, test command, stdout/stderr and exit status before marking a scenario executed.
- Never mark a scenario PASS from source inspection alone.
- Do not modify the dossier fixture to make an invalid scenario pass without recording the changed fixture and reason.
- Keep owner resolution, scientific proof, causal identification, statistical inference and persistence outside this test suite.

## 3. Scenario groups and individual oracles

Total: 75 scenarios in 9 groups.

### EXP193-01 — Envelope and schema contract

- **EXP193-001 — Schema v1.0.0.** Fixture: Valid envelope. Oracle: Supported schema accepted.
- **EXP193-002 — Unsupported schema.** Fixture: Version 9.0.0. Oracle: Hard rejection with version code.
- **EXP193-003 — Missing required field.** Fixture: Remove target_claim. Oracle: Path-specific required-field violation.
- **EXP193-004 — Unknown top-level field.** Fixture: Add unregistered key. Oracle: Unknown field separately reported and rejected.
- **EXP193-005 — Wrong top-level collection shape.** Fixture: Use object instead of list. Oracle: Collection-shape violation.
- **EXP193-006 — Wrong snapshot shape.** Fixture: Use list for knowledge_snapshot. Oracle: Object-shape violation.
- **EXP193-007 — Empty knowledge snapshot.** Fixture: Empty object. Oracle: Rejected as unpinned snapshot.
- **EXP193-008 — Invalid dossier identity.** Fixture: Blank dossier_id. Oracle: Rejected.

### EXP193-02 — Exact references and provenance envelope

- **EXP193-009 — Exact ObjectRef.** Fixture: All four fields, positive revision. Oracle: Accepted structurally.
- **EXP193-010 — Floating ObjectRef.** Fixture: revision_id=current. Oracle: Rejected.
- **EXP193-011 — Missing ObjectRef owner.** Fixture: Remove owner_id. Oracle: Rejected.
- **EXP193-012 — Unknown ObjectRef field.** Fixture: Add extra member. Oracle: Unknown field rejected.
- **EXP193-013 — Invalid SHA-256 syntax.** Fixture: Hash shorter than 64 hex chars. Oracle: Rejected.
- **EXP193-014 — Duplicate exact ObjectRef.** Fixture: Repeat same owner/type/id/revision. Oracle: Rejected.
- **EXP193-015 — Input epistemic vocabulary.** Fixture: Use unsupported label. Oracle: Rejected.
- **EXP193-016 — Missing input role.** Fixture: Remove role. Oracle: Rejected.

### EXP193-03 — Node identity, origin and epistemic preservation

- **EXP193-017 — Unique node IDs.** Fixture: All IDs distinct. Oracle: Accepted.
- **EXP193-018 — Duplicate node ID.** Fixture: Repeat node_id. Oracle: Rejected.
- **EXP193-019 — Persisted node binding.** Fixture: Node ObjectRef equals input. Oracle: Accepted.
- **EXP193-020 — Unlisted persisted node.** Fixture: ObjectRef absent from inputs. Oracle: Rejected.
- **EXP193-021 — Input hash preservation.** Fixture: Node hash equals input hash. Oracle: Accepted.
- **EXP193-022 — Input hash mismatch.** Fixture: Node hash differs. Oracle: Rejected.
- **EXP193-023 — Epistemic preservation.** Fixture: Node type equals input type. Oracle: Accepted.
- **EXP193-024 — Epistemic upgrade.** Fixture: Input OBSERVATION becomes VALIDATED_RESULT. Oracle: Rejected.

### EXP193-04 — Graph edges and endpoint integrity

- **EXP193-025 — Valid edge.** Fixture: Both endpoints exist. Oracle: Accepted.
- **EXP193-026 — Unknown source endpoint.** Fixture: from_node_id absent. Oracle: Rejected.
- **EXP193-027 — Unknown target endpoint.** Fixture: to_node_id absent. Oracle: Rejected.
- **EXP193-028 — Unknown edge vocabulary.** Fixture: edge_type=CAUSES. Oracle: Rejected.
- **EXP193-029 — Unknown edge epistemic type.** Fixture: Unlisted epistemic label. Oracle: Rejected.
- **EXP193-030 — Duplicate edge ID.** Fixture: Repeat edge_id. Oracle: Rejected.
- **EXP193-031 — Unknown derivation step.** Fixture: Edge points to absent step. Oracle: Rejected.
- **EXP193-032 — Missing edge context.** Fixture: No context/scope/scope_ref. Oracle: Rejected.

### EXP193-05 — Derivation structure and inference routing

- **EXP193-033 — Valid ordered premises.** Fixture: All premise IDs resolve. Oracle: Accepted.
- **EXP193-034 — Empty premise list.** Fixture: No premises. Oracle: Rejected.
- **EXP193-035 — Unknown premise.** Fixture: Premise ID absent. Oracle: Rejected.
- **EXP193-036 — Unknown output node.** Fixture: Output ID absent. Oracle: Rejected.
- **EXP193-037 — Duplicate step ID.** Fixture: Repeat step_id. Oracle: Rejected.
- **EXP193-038 — Unknown inference kind.** Fixture: Inference kind outside vocabulary. Oracle: Rejected.
- **EXP193-039 — Deductive owner routing.** Fixture: DEDUCTIVE with AL-272-42. Oracle: Accepted.
- **EXP193-040 — Statistical owner routing.** Fixture: STATISTICAL with AL-272-40. Oracle: Accepted.

### EXP193-06 — Epistemic safeguards and incomplete obligations

- **EXP193-041 — Causal owner routing.** Fixture: CAUSAL with AL-272-38. Oracle: Accepted.
- **EXP193-042 — Wrong specialist owner.** Fixture: STATISTICAL routed elsewhere. Oracle: Rejected.
- **EXP193-043 — Formal result with deductive proof ref.** Fixture: Owner validation supplied. Oracle: Structurally accepted; proof itself not checked.
- **EXP193-044 — Formal result without owner ref.** Fixture: Missing AL-272-42 validation. Oracle: Rejected.
- **EXP193-045 — Non-deductive formal result.** Fixture: HEURISTIC outputs FORMAL_RESULT. Oracle: Rejected.
- **EXP193-046 — Task-local validated result.** Fixture: Candidate self-labels VALIDATED_RESULT. Oracle: Rejected.
- **EXP193-047 — Missing transformation.** Fixture: Explicit incomplete lifecycle. Oracle: Incomplete candidate report.
- **EXP193-048 — Missing obligation mislabeled complete.** Fixture: CANDIDATE_STORED. Oracle: Rejected.

### EXP193-07 — Assumptions, lifecycle and trust boundaries

- **EXP193-049 — Declared assumption.** Fixture: Unique ID and ASSUMPTION type. Oracle: Accepted.
- **EXP193-050 — Assumption relabeled observation.** Fixture: epistemic_type=OBSERVATION. Oracle: Rejected.
- **EXP193-051 — Unknown assumption reference.** Fixture: Step refers to absent ID. Oracle: Rejected.
- **EXP193-052 — Duplicate assumption ID.** Fixture: Repeated assumption_id. Oracle: Rejected.
- **EXP193-053 — Incomplete state without omissions.** Fixture: No missing obligations. Oracle: Rejected.
- **EXP193-054 — Rejected-before-persistence.** Fixture: Lifecycle rejected. Oracle: Not persistable.
- **EXP193-055 — Accepted lifecycle.** Fixture: Lifecycle ACCEPTED. Oracle: Rejected.
- **EXP193-056 — Promoted lifecycle.** Fixture: Lifecycle CANONICAL. Oracle: Rejected.

### EXP193-08 — Resource budgets and deterministic output

- **EXP193-057 — Default limits.** Fixture: Envelope under defaults. Oracle: Accepted.
- **EXP193-058 — Invalid limit name.** Fixture: Unknown limit. Oracle: Rejected.
- **EXP193-059 — Zero limit.** Fixture: max_nodes=0. Oracle: Rejected.
- **EXP193-060 — Absolute limit exceeded.** Fixture: Limit above absolute ceiling. Oracle: Rejected.
- **EXP193-061 — Node count overflow.** Fixture: Nodes exceed max_nodes. Oracle: Rejected.
- **EXP193-062 — Edge count overflow.** Fixture: Edges exceed max_edges. Oracle: Rejected.
- **EXP193-063 — Input count overflow.** Fixture: Inputs exceed max_inputs. Oracle: Rejected.
- **EXP193-064 — Step count overflow.** Fixture: Steps exceed max_derivation_steps. Oracle: Rejected.

### EXP193-09 — Serialization, graph dependencies and recovery

- **EXP193-065 — Nesting overflow.** Fixture: Depth above configured maximum. Oracle: Rejected.
- **EXP193-066 — Total-value overflow.** Fixture: Values above configured maximum. Oracle: Rejected.
- **EXP193-067 — Payload byte overflow.** Fixture: Canonical payload above max bytes. Oracle: Rejected.
- **EXP193-068 — Invalid UTF-8.** Fixture: Invalid byte sequence in question. Oracle: Canonical serialization rejected.
- **EXP193-069 — Recursive PHP array.** Fixture: Self-referential payload. Oracle: Bounded rejection; no unbounded traversal.
- **EXP193-070 — Unsupported object value.** Fixture: Object in envelope. Oracle: Rejected.
- **EXP193-071 — Associative key order.** Fixture: Reorder object keys. Oracle: Canonical hash unchanged.
- **EXP193-072 — List order.** Fixture: Reorder premise list. Oracle: Canonical hash changes.
- **EXP193-073 — Pending owner review.** Fixture: Review status PENDING without review_ref. Oracle: Accepted as pending; no fabricated review reference.
- **EXP193-074 — Received owner review without reference.** Fixture: Review status RECEIVED with review_ref absent. Oracle: Rejected with DID_OWNER_REVIEW_REFERENCE_MISSING.
- **EXP193-075 — Untested alternative without evidence.** Fixture: Alternative status UNTESTED and evidence_refs empty. Oracle: Accepted as an explicit untested alternative; no evidence is invented.

## 4. Aggregate acceptance criteria

1. All hard-invalid envelopes are rejected with at least one stable violation code and path.
2. Safe incomplete candidates are reported as structurally incomplete and remain explicitly incomplete.
3. No candidate can claim canonical promotion or execution authorization.
4. Exact ObjectRef shape, node binding, hash format and epistemic type preservation are checked.
5. Derivation cycles are rejected without banning cycles in the broader explanatory graph.
6. Resource limits are enforced before persistence and actual canonical byte length is checked before hash return.
7. Canonical hashes are invariant to associative key ordering and sensitive to list ordering.
8. The same envelope and limits produce byte-for-byte equivalent report structures.
9. No database, network, clock, model or filesystem access occurs in validator execution.
10. No SQL migration or new knowledge store is introduced.

## 5. Implementation mapping

- Source: `AGI_php/src/Analysis/DerivedInsightDossierValidator.php`
- Focused harness: `AGI_php/tests/al272_69_derived_insight_dossier_validator.php`
- Architecture: `docs/architecture/00AR-04_AL-AR04-272-69_DERIVED_INSIGHT_DOSSIER_VALIDATION.md`

The focused harness currently contains 67 authored assertions and has NOT RUN. The 75 EXP-193 scenarios are planned, not executed. PHP lint and CI have NOT RUN.

## 6. Result ledger

| Measure | Planned | Observed |
|---|---:|---|
| Scenario count | 75 | NOT_RUN |
| Positive/valid cases | Multiple | NOT_RUN |
| Hard rejection cases | Multiple | NOT_RUN |
| Incomplete-safe cases | Multiple | NOT_RUN |
| Resource cases | Multiple | NOT_RUN |
| Determinism cases | Multiple | NOT_RUN |
| Focused assertions | 67 authored | NOT_RUN |
| PHP lint | Required | NOT_RUN |
| CI | Not invoked by default | NOT_INVOKED |

No scenario may be marked PASS until executed in the target runtime.
