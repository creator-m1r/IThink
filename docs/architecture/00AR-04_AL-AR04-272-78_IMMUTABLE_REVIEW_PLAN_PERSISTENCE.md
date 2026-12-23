# AL-AR04-272-78 — Immutable Governed Review Plan Persistence

**Version:** 1.0.0  
**Status:** PARTIAL IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-76, AL-272-77.  
**Principle:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

Persist the output of AL-272-77 as an immutable, reproducible Memory Core object. A future reader must recover the exact review obligations, exact dependency-assessment identity, and the complete owner-directory and competency-taxonomy snapshots used to build the route.

The persistence layer does not dispatch review tasks, request approvals, validate scientific claims, alter DID records, or promote knowledge.

## 2. Storage decision

Use existing versioned Memory Core records. No new SQL table, migration, typed projection, or parallel registry is introduced.

Record contract:

- `record_type=governed_review_route_plan`
- `namespace=analysis/review_routes`
- `status=candidate`
- deterministic record ID: `RRP-` + SHA-256 of canonical complete route-plan content
- first and only permitted record revision: version 1
- immutable record body contains the complete route plan, exact owner-directory snapshot, exact competency-registry snapshot, assessment digest, routing-policy digest, and plan digest.

Unknown record types are supported by the existing generic Memory Core version tables; no new typed projection is required.

## 3. Persistence algorithm

1. Validate the route-plan envelope and safety states.
2. Require both registry snapshots.
3. Recompute the routing-policy digest from the exact supplied snapshots.
4. Reject a mismatch before any write.
5. Canonically encode the complete route plan and calculate its SHA-256.
6. Derive a deterministic record ID from that plan digest.
7. If exact version 1 already exists, verify record type, namespace, canonical body hash, and embedded plan digest; return an idempotent result only on exact equality.
8. Otherwise store one candidate Memory Core record through `MemoryRepository::storeRecord`.
9. Read exact version 1 back and independently verify the canonical content hash.
10. If a concurrent writer wins the deterministic ID, read it back and distinguish exact idempotency from identity conflict.
11. Never revise or overwrite a plan record.

## 4. Exact read-back

`ReviewPlanPersistenceService::readExact` accepts a four-field exact ObjectRef and expected canonical content hash. It calls `getRecord(stable_id, revision_id)`, never latest-head lookup. It checks record type, namespace, version, canonical content hash, embedded plan digest, and recomputed routing-policy digest.

A missing pinned revision remains missing; the reader never substitutes a newer version.

## 5. Historical reproducibility

The persisted object contains the full registry snapshots, not only their digests. Therefore a future review can reconstruct:

- which canonical owners were declared;
- the exact authority references and owner statuses;
- which competency identifiers existed;
- exact taxonomy versions and definition references;
- the obligations and impact paths derived from the upstream assessment;
- the exact routing-policy and assessment digests.

This is a snapshot of the planner inputs, not a claim that the owner or competency was valid forever. Later changes are represented by later snapshots and new plan identities.

## 6. Failure semantics

- Missing or malformed snapshots reject persistence.
- Snapshot/digest mismatch rejects persistence before writes.
- A deterministic ID collision with different canonical content is an identity conflict.
- A missing exact revision is not replaced by current head.
- A read-back hash mismatch is never reported as verified.
- A retry of identical content does not append a new revision.
- No write changes the source DID, its provenance manifest, or scientific truth.
- `scientific_validation=NOT_PERFORMED`.
- `claim_truth_changed=false`.
- `dispatch_status=NOT_DISPATCHED`.
- `approval_status=NOT_REQUESTED`.
- `execution_authorized=false`.
- `canonical_promotion=NOT_AUTHORIZED`.

## 7. Implemented components

- `Analysis/ReviewPlanPersistenceService.php` — deterministic immutable storage, idempotent retry, exact revision read-back.
- `ImpactReviewRoutePlanner` now returns `routing_policy_snapshot` containing the exact owner directory and competency registry used for the plan.
- Test fixture: `tests/al272_78_review_plan_persistence.php` — 14 authored assertions, NOT_RUN.

## 8. Acceptance invariants

1. Route plan includes complete owner and competency snapshots.
2. Snapshot digest equals the planner's routing-policy digest.
3. Plan ID is deterministic from canonical complete route plan.
4. Same exact plan retry does not create a new revision.
5. Different plan content cannot silently reuse the same record identity; a collision is surfaced and never overwritten.
6. Memory Core record type and namespace are exact.
7. Stored content is read back from exact version 1.
8. Canonical stored-content hash is independently verified.
9. Exact reader never substitutes current head.
10. Embedded plan digest is recomputed on exact read.
11. Embedded routing-policy digest is recomputed from persisted snapshots.
12. No SQL migration or parallel knowledge registry is introduced.
13. Persistence does not dispatch review tasks.
14. Persistence does not request or imply human approval.
15. Scientific truth and canonical promotion remain unchanged.
16. Recovered route plan is revalidated against its embedded assessment digest and registry snapshot.

## 9. Verification state

The focused test is authored but NOT_RUN. PHP lint/tests are NOT_RUN and GitHub Actions/CI were not invoked. Scenario authorship is not runtime evidence.
