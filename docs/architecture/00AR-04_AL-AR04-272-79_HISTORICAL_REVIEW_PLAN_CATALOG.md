# AL-AR04-272-79 — Historical Governed Review Plan Catalog

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-76, AL-272-78.  
**Principle:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-272-78 created deterministic immutable review-plan records. AL-272-79 makes those records discoverable as a bounded historical catalog. The catalog must answer:

- which plan records exist in the governed review-route namespace;
- which exact revisions exist for each record;
- whether each enumerated revision matches its metadata and canonical body hash;
- whether the complete plan envelope, deterministic identity and embedded registry snapshots verify;
- whether a record has acquired an unexpected later revision;
- whether enumeration was complete or truncated by the caller's resource budget.

The catalog is read-only. It does not choose a canonical plan, dispatch review, request approval, validate scientific claims, or promote knowledge.

## 2. Existing storage contracts

The implementation reuses:

- MemoryRepository::listRecordVersionsByType(record_type, namespace, limit);
- MemoryRepository::getRecord(record_id, exact_version);
- ReviewPlanPersistenceService::readExact(ObjectRef, expected_content_hash).

No SQL table, migration, index, typed projection or parallel registry is introduced.

The catalog requests one more metadata row than its configured maximum. If that extra row exists, it returns TRUNCATED and explicitly reports that the listing is incomplete. The maximum is 9,999 because Memory Core's enumerator accepts at most 10,000 rows. The catalog also enforces a canonical payload byte budget (64 MiB by default, 512 MiB maximum); an over-budget revision is explicitly marked unprocessed and the catalog becomes TRUNCATED. The catalog also enforces a canonical payload byte budget (64 MiB by default, 512 MiB maximum); an over-budget revision is explicitly marked unprocessed and the catalog becomes TRUNCATED.

## 3. Enumeration and exact verification

For every enumerated metadata row:

1. Construct the exact four-field ObjectRef using memory_core, governed_review_route_plan, record_id and version_no.
2. Load precisely that revision using getRecord(record_id, version_no).
3. Recompute SHA-256 over MemoryRepository canonical encoding of the body.
4. Compare the computed hash with both the enumeration metadata hash and exact-version record hash.
5. Check record type, namespace, record identity, version and current-version metadata.
6. Call ReviewPlanPersistenceService::readExact for envelope-level verification.
7. The exact reader verifies the plan digest, deterministic RRP identity, assessment digest linkage, routing-policy digest, complete registry snapshots and the route-plan safety envelope.

No current-head read substitutes for an enumerated historical revision.

## 4. Record grouping and immutability policy

All enumerated versions are retained in the revision list and grouped by stable record ID.

The AL-272-78 writer creates version 1 only. Therefore any record whose current_version is not 1, whose enumerated version set is not exactly [1], or which has more than one revision is reported as IMMUTABILITY_POLICY_VIOLATION.

This is a policy finding, not automatic deletion, rollback, repair or canonical-head selection. Even if an unexpected revision's body is individually hash-valid, the record remains in violation because its history no longer matches the writer's immutable-record contract.

## 5. Status model

- REVIEW_PLAN_CATALOG_COMPLETE — enumeration is not truncated; every exact revision verifies; no unexpected revision history exists.
- REVIEW_PLAN_CATALOG_WITH_FINDINGS — enumeration is complete but one or more exact revisions or record histories have findings.
- REVIEW_PLAN_CATALOG_TRUNCATED — the configured row budget was exceeded; completeness cannot be claimed.

Each revision reports its own verification status. Each record summary reports its full enumerated revision set and integrity/policy status. Diagnostics are deterministically sorted.

## 6. Resource and determinism rules

- Caller limit: 1..9,999.
- Memory Core query limit: caller limit + 1.
- Canonical payload budget: 64 MiB default; 512 MiB maximum.
- The catalog does not load bodies outside the enumerated result.
- Grouping is linear in enumerated revision count.
- Output revisions, record summaries and diagnostics are sorted deterministically.
- No unbounded recursive traversal is used.
- Truncation is a first-class status, never silently treated as a complete catalog.

## 7. Implemented component and test

- Analysis/ReviewPlanCatalogService.php — bounded metadata enumeration, exact-version reads, canonical hash checks, envelope verification, grouping, and immutable-history findings.
- ReviewPlanPersistenceService::readExact additionally verifies that plan_id is exactly RRP- plus the embedded plan digest.
- tests/al272_79_review_plan_catalog.php — 20 authored assertions, NOT_RUN.

## 8. Acceptance invariants

1. Only the exact record type and namespace are enumerated.
2. The enumeration is bounded and deterministic.
3. Truncation is detected using a one-extra-row probe.
4. Every enumerated version is loaded by its exact revision number.
5. No latest-version fallback is used.
6. Metadata and exact-record identity fields are compared.
7. Canonical body hash is independently recomputed.
8. Metadata hash and stored content hash must both match.
9. Full plan envelope verification is delegated to the exact reader.
10. Deterministic plan ID is re-derived from the embedded plan digest and a mismatched stable ID is rejected.
11. Every historical revision remains individually visible.
12. Unexpected later revisions are surfaced as immutable-policy violations.
13. A hash-valid unexpected revision does not erase the policy violation.
14. No canonical head is selected automatically.
15. Cataloging does not mutate records, relations or source dossiers.
16. Scientific truth, approval, dispatch, execution authority and promotion remain unchanged.
17. No new SQL schema or parallel registry is created.

## 9. Verification state

The focused test is authored but NOT_RUN. PHP lint/tests are NOT_RUN and GitHub Actions/CI were not invoked. Scenario authorship is not runtime evidence.
