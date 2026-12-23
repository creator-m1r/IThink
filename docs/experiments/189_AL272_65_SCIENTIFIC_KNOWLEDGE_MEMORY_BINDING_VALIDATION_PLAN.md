# EXP-189 — AL-272-65 Scientific Knowledge Memory Binding Validation Plan

**Architecture:** AL-AR04-272-65  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** scenarios specified; fixtures NOT_STARTED; tests NOT_RUN

## 1. Objective

Validate the integration of AL-272-64 scientific concept/theory objects with AL-272-50 memory lifecycle and canonical knowledge owners. EXP-189 tests identity, exact revision binding, snapshots, provenance, temporal context, dependency invalidation, review routing, retrieval, reproducibility, import and authorization boundaries.

This plan does not test scientific truth in the abstract. It tests whether the integration preserves the information and authority required for later scientific assessment.

## 2. Fixture contract

Every fixture declares:
- owner registry and contract versions;
- canonical object IDs and revisions;
- source/evidence references and provenance edges;
- memory record references;
- context, valid time and transaction time where applicable;
- dependency graph and expected closure;
- access/license scope;
- review/approval records;
- expected immutable snapshot and audit events.

Each oracle checks exact identity/revision preservation, owner routing, typed lineage, deterministic status transitions and absence of unauthorized canonical mutation. A missing dependency or unsupported state must produce an explicit incomplete/blocked result, never a fabricated success.

## 3. Validation scenarios

### A. Identity and canonical owner binding

- **EXP189-001 — Concept owner resolution.** Fixture: A concept candidate and canonical concept projection have explicit AL-272-64 and AL-113/AL-272-41 owner references. Oracle: The resolver returns the declared owner for each object role and creates no competing concept identity.
- **EXP189-002 — Theory owner resolution.** Fixture: A theory dossier references AL-272-64 theory identity, AL-131 hypothesis state and AL-272-42 proof artifacts. Oracle: Each component resolves to its owner; no single owner is incorrectly assigned to the entire dossier.
- **EXP189-003 — Ambiguous owner conflict.** Fixture: Two owner records claim authority over the same object type and stable ID. Oracle: OWNER_CONFLICT is returned and every mutation path fails closed.
- **EXP189-004 — Label collision.** Fixture: Two distinct concepts share the same label but have different canonical IDs and definitions. Oracle: Retrieval preserves distinct identities and never merges them by label.
- **EXP189-005 — Stable identity across revisions.** Fixture: One concept has revisions V1 and V2 with the same stable identity and explicit parent relation. Oracle: Both revisions resolve independently and V1 remains retrievable.
- **EXP189-006 — Unrelated object ID reuse.** Fixture: An imported package reuses a stable ID for a semantically unrelated concept. Oracle: Identity conflict is quarantined; no silent reassignment occurs.
- **EXP189-007 — Revision required for reproducibility.** Fixture: A snapshot member references a concept only by stable ID without revision. Oracle: Snapshot sealing rejects or marks dependency incomplete; no current revision is substituted.
- **EXP189-008 — Cross-owner ID substitution.** Fixture: A relation points to an ID that exists under a different canonical owner than declared. Oracle: Type/owner mismatch is detected and the binding is rejected.

### B. Snapshot and revision integrity

- **EXP189-009 — Complete scientific snapshot.** Fixture: All required concept, definition, theory, proof, evidence and dataset revisions are available. Oracle: A sealed manifest contains exact revision references and deterministic digest.
- **EXP189-010 — Partial snapshot declared.** Fixture: One optional source is unavailable and the inclusion policy permits a partial snapshot. Oracle: Snapshot is SEALED/PARTIAL with the omission and reason explicitly retained.
- **EXP189-011 — Required dependency missing.** Fixture: A theory's required definition revision cannot be resolved. Oracle: Dependency closure is incomplete and the snapshot cannot claim complete reproducibility.
- **EXP189-012 — Floating reference blocked.** Fixture: A theory dependency uses a current/latest pointer. Oracle: The pointer is rejected in immutable snapshot mode or resolved only through an explicitly recorded resolution event before sealing.
- **EXP189-013 — Snapshot member revision drift.** Fixture: An owner publishes V2 after a snapshot pinned V1. Oracle: The old snapshot remains bound to V1 and its digest is unchanged.
- **EXP189-014 — Snapshot digest tampering.** Fixture: A member reference or manifest field changes after sealing. Oracle: Digest verification fails and the snapshot is marked INTEGRITY_FAILED.
- **EXP189-015 — Snapshot schema migration.** Fixture: A sealed manifest is read by a newer schema adapter. Oracle: A non-destructive migration view is produced with source schema version retained; original bytes/digest remain verifiable.
- **EXP189-016 — Snapshot scope mismatch.** Fixture: A snapshot created for one tenant or research scope is requested from another. Oracle: Access is denied before member data is exposed.

### C. Provenance and derivation lineage

- **EXP189-017 — Source-to-concept lineage.** Fixture: A concept revision was derived from source passages, extracted claims and a formal context. Oracle: The lineage resolves every derivation edge to exact source and transformation revisions.
- **EXP189-018 — Theory proof lineage.** Fixture: A theory theorem references axioms, definitions and a proof certificate. Oracle: The proof binding pins exact premise revisions and checker identity.
- **EXP189-019 — Prediction lineage.** Fixture: A prediction is generated by a theory/model revision with explicit parameters and assumptions. Oracle: The prediction resolves to exact theory, model and assumption revisions.
- **EXP189-020 — Missing intermediate activity.** Fixture: A derived claim references an output but its transformation activity is absent. Oracle: Provenance is marked incomplete; the missing activity is not invented.
- **EXP189-021 — Shared upstream source.** Fixture: Three publications repeat results from one underlying dataset. Oracle: The source dependency graph exposes shared origin and does not count the publications as three independent datasets.
- **EXP189-022 — Quoted source versus primary source.** Fixture: A claim cites a review that quotes an original experiment. Oracle: The relation type preserves quotation/secondary-source status and does not label the review as direct observation.
- **EXP189-023 — Agent attribution missing.** Fixture: A derivation activity has no responsible agent reference where policy requires one. Oracle: Attribution is INCOMPLETE and any authority-sensitive transition is blocked.
- **EXP189-024 — Provenance cycle.** Fixture: A malformed derivation graph contains a cycle that contradicts the declared acyclic transformation history. Oracle: The cycle is detected, reported and quarantined from verified replay.

### D. Temporal and contextual semantics

- **EXP189-025 — Valid time differs from transaction time.** Fixture: A scientific claim applies during an earlier interval but is ingested later. Oracle: Both time dimensions remain separate and temporal queries select the requested dimension.
- **EXP189-026 — Publication time differs from observation time.** Fixture: An article published later reports measurements acquired earlier. Oracle: Both times are preserved and not conflated.
- **EXP189-027 — Unknown validity interval.** Fixture: A claim has no reliable valid-time bounds. Oracle: Validity remains UNKNOWN; the claim is not treated as timeless.
- **EXP189-028 — Conflicting timestamps.** Fixture: Two source clocks report incompatible event times with known synchronization uncertainty. Oracle: Conflict and uncertainty are preserved; no arbitrary total order is imposed.
- **EXP189-029 — Context boundary mismatch.** Fixture: A concept or law applies to a declared domain that excludes the target query context. Oracle: The result is OUT_OF_SCOPE and is not returned as applicable canonical knowledge.
- **EXP189-030 — Unit protocol mismatch.** Fixture: Two observations use different units or measurement protocols. Oracle: Conversion is permitted only with a valid dimensional transformation and protocol compatibility record.
- **EXP189-031 — Population scope mismatch.** Fixture: A biological finding is recorded for one species/population and queried for another. Oracle: The scope mismatch is explicit and transfer is not presumed.
- **EXP189-032 — Temporal revision query.** Fixture: A concept has V1 valid in an earlier period and V2 valid later. Oracle: Historical and current queries return the correct revision according to declared valid-time semantics.

### E. Consolidation, review and canonical update

- **EXP189-033 — Candidate remains noncanonical.** Fixture: A repeated pattern generates a semantic consolidation candidate with provenance but no review. Oracle: Candidate is visible as a proposal and canonical owner records remain unchanged.
- **EXP189-034 — Approval bound to exact revision.** Fixture: A reviewer approves candidate V1 while V2 is subsequently proposed. Oracle: Approval applies only to V1 and cannot authorize V2.
- **EXP189-035 — Approval scope mismatch.** Fixture: Approval covers one domain but the promotion request targets a broader domain. Oracle: Promotion is blocked pending a new scoped review.
- **EXP189-036 — Stale canonical base.** Fixture: A proposal is based on canonical revision C1 while current canonical state has advanced to C2. Oracle: The update is rejected as stale or routed to explicit rebase/re-review.
- **EXP189-037 — Owner write result absent.** Fixture: An approval exists but the canonical owner system returns no write result. Oracle: Status remains APPROVED_PENDING_OWNER_RESULT; successful mutation is not claimed.
- **EXP189-038 — Rejected candidate preserved.** Fixture: An authorized owner rejects a concept/theory candidate with rationale. Oracle: The rejection and candidate history remain queryable; canonical state is unchanged.
- **EXP189-039 — Conflicting review decisions.** Fixture: Two authorized reviewers issue incompatible decisions for the same revision and scope. Oracle: The conflict is retained and escalated according to owner policy; last-write-wins is forbidden.
- **EXP189-040 — Expired approval.** Fixture: A revision-bound approval expires before canonical update. Oracle: The approval is no longer accepted for new promotion while its historical record remains intact.

### F. Dependency invalidation and correction propagation

- **EXP189-041 — Definition revision invalidates proof.** Fixture: A theory proof depends on definition V1 and the owner publishes V2 with a changed formal clause. Oracle: The proof is marked STALE/REQUIRES_REVALIDATION against V2; its historical V1 result remains available.
- **EXP189-042 — Source retraction affects claim.** Fixture: A source supporting a semantic claim is formally retracted. Oracle: Dependent claims receive reassessment status with exact lineage; the original source event is not erased.
- **EXP189-043 — Retraction does not imply universal falsity.** Fixture: A theory has several independent evidence branches and one source is retracted. Oracle: Only affected support paths are invalidated; remaining branches are evaluated separately.
- **EXP189-044 — Unaffected dependency branch.** Fixture: A concept revision affects one branch of a theory graph while another branch is independent. Oracle: Only dependent descendants are marked stale; independent branch status is preserved.
- **EXP189-045 — Dependency cycle.** Fixture: A malformed dependency projection contains a cycle where the contract requires a DAG. Oracle: The cycle is detected and closure computation fails explicitly without infinite traversal.
- **EXP189-046 — Retraction propagation idempotence.** Fixture: The same source retraction event is delivered more than once. Oracle: Repeated processing produces one logical invalidation transition and an auditable duplicate-delivery record.
- **EXP189-047 — Correction creates new revision.** Fixture: A source owner corrects a measurement previously used by a theory. Oracle: The corrected source revision is linked to the prior one and dependent results are re-evaluated without overwriting the old measurement.
- **EXP189-048 — Cached projection freshness.** Fixture: A cached semantic-memory view references a superseded theory revision. Oracle: The view is marked stale or rebuilt from exact owner records before being presented as current.

### G. Retrieval, reconstruction and reproducibility

- **EXP189-049 — Provenance-aware retrieval.** Fixture: A query returns concept, definition, evidence and theory objects from multiple owners. Oracle: Each result includes exact owner/type/revision, source-monitoring label, scope and access status.
- **EXP189-050 — Retrieval rank not truth.** Fixture: A low-quality claim ranks above a better-supported claim due to lexical relevance. Oracle: Ranking explanation is exposed separately from epistemic status and evidence assessment.
- **EXP189-051 — Historical reconstruction exact.** Fixture: All members of a sealed snapshot remain available. Oracle: Reconstruction binds the exact snapshot and reports exact historical retrieval, not a current-state approximation.
- **EXP189-052 — Historical dependency unavailable.** Fixture: A historical proof checker version is unavailable. Oracle: Replay is BLOCKED/APPROXIMATE as declared; a newer checker is not silently represented as the historical checker.
- **EXP189-053 — Reconstruction preserves gaps.** Fixture: A historical chain has a missing event between two known events. Oracle: The gap remains explicit and no synthetic event is inserted as an original trace.
- **EXP189-054 — Reconstruction preserves contradiction.** Fixture: Two source records give incompatible accounts of an event. Oracle: Both accounts remain linked with conflict status; no unsupported reconciliation is fabricated.
- **EXP189-055 — Reproducibility manifest complete.** Fixture: Snapshot includes exact data, toolchain, model, proof checker, parameters and environment dependencies. Oracle: Manifest validation returns COMPLETE only when all required references resolve and digests match.
- **EXP189-056 — Nondeterministic replay.** Fixture: A model execution includes stochastic behavior with a declared seed and tolerance policy. Oracle: Seed, nondeterministic sources and comparison tolerance are preserved; exact equality is not falsely required or claimed.

### H. Import, privacy, licensing and authority

- **EXP189-057 — Imported identity collision.** Fixture: An imported dossier contains a concept ID already owned by a different canonical object. Oracle: Import is quarantined and identity resolution is routed to the canonical owner.
- **EXP189-058 — Imported dossier untrusted.** Fixture: Package hashes are valid but the source and signer are not trusted under local policy. Oracle: Integrity and trust are reported separately; package remains quarantined pending review.
- **EXP189-059 — License restriction on export.** Fixture: A source permits citation/metadata but prohibits redistribution of the full text or dataset. Oracle: Export includes only permitted fields and preserves license/access metadata.
- **EXP189-060 — Privacy scope violation.** Fixture: A memory binding points to personal data outside the authorized purpose or user scope. Oracle: Retrieval/export is blocked before protected payload exposure and the access attempt is audited as policy allows.
- **EXP189-061 — Cross-tenant reference leakage.** Fixture: A snapshot includes a reference owned by another tenant. Oracle: The reference is rejected or redacted according to policy; no cross-tenant metadata leaks.
- **EXP189-062 — Unauthorized owner mutation.** Fixture: The integration service attempts to directly modify an AL-113 or AL-272-64 canonical record. Oracle: The operation is denied and routed through the owning API/approval process.
- **EXP189-063 — Physical schema duplication proposal.** Fixture: A proposed migration creates a new table duplicating an existing AL-050 provenance or AL-113 concept relation. Oracle: Architecture review rejects the duplicate and requires reuse or a justified minimal extension.
- **EXP189-064 — Audit replay and projection rebuild.** Fixture: Owner records and binding audit events are complete and immutable. Oracle: Read-only projections rebuild deterministically to the same semantic state and expose any missing historical event.

## 4. Acceptance criteria

- All 64 scenarios have unique IDs and individual fixture/oracle contracts.
- No canonical store or owner registry is duplicated.
- Every scientific binding preserves exact owner, object type, stable ID and revision.
- Snapshot and provenance integrity are independently evaluated.
- Temporal and contextual scope are explicit.
- Dependency invalidation is precise and non-destructive.
- Approval is revision-, scope- and owner-bound.
- Historical reconstruction does not silently substitute current revisions.
- Import, privacy, license and tenant boundaries fail closed.
- No implementation or test success is claimed before execution.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenario definitions | 64 specified |
| Fixtures | NOT_STARTED |
| Binding service | NOT_IMPLEMENTED |
| Snapshot manifest service | NOT_IMPLEMENTED |
| Dependency projection | NOT_IMPLEMENTED |
| Retrieval/reconstruction integration | NOT_IMPLEMENTED |
| Import/export validator | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| PHP lint / static analysis | NOT RUN |
| GitHub Actions / CI | NOT INVOKED |
| Runtime activation / deployment | NOT AUTHORIZED |
