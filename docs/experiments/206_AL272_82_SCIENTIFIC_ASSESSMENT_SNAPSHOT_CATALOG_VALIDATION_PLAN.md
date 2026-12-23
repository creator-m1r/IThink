# EXP-206 — AL-272-82 Scientific Assessment Snapshot Catalog Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 36  
**Rule:** authored scenarios are not execution evidence.

- EXP206-001 — Empty Memory Core scope returns a complete empty catalog.
- EXP206-002 — A single valid snapshot is enumerated and exact-read verified.
- EXP206-003 — Multiple deterministic snapshot identities are grouped independently.
- EXP206-004 — Every enumerated revision is fetched by exact record ID and revision number.
- EXP206-005 — Current-head reads are never substituted for exact revision reads.
- EXP206-006 — Enumeration metadata record ID is checked against the exact record.
- EXP206-007 — Enumeration record type and namespace are checked against the exact record.
- EXP206-008 — Enumeration revision number is checked against the exact record.
- EXP206-009 — Enumeration current-version metadata is checked against the exact record.
- EXP206-010 — Enumeration content hash is checked against the exact canonical payload hash.
- EXP206-011 — AL-272-81 exact snapshot envelope verification is required.
- EXP206-012 — Invalid snapshot schema or digest is retained as a failed catalog entry.
- EXP206-013 — Missing exact revision is reported without latest fallback.
- EXP206-014 — Snapshot ObjectRef retains owner, type, stable ID and exact revision.
- EXP206-015 — Assessment digest and snapshot digest are exposed only after exact verification.
- EXP206-016 — Assessment and graph status/count summaries are retained.
- EXP206-017 — Verified DID revisions appear in the provenance navigation index.
- EXP206-018 — Unresolved DID revisions remain explicitly classified in the index.
- EXP206-019 — DID revision references are never upgraded to an owner's latest revision.
- EXP206-020 — Dependency-manifest ObjectRefs, revisions and hashes are indexed exactly.
- EXP206-021 — Algorithm component, version, repository, commit, path and source hash are indexed.
- EXP206-022 — The catalog does not claim external algorithm artifact authentication.
- EXP206-023 — Deterministic output ordering is stable across repeated catalog calls.
- EXP206-024 — One-extra-row enumeration detects revision-count truncation.
- EXP206-025 — Canonical byte budget stops before an unprocessable revision.
- EXP206-026 — A byte-budget placeholder is classified as unverified, not as proven corruption.
- EXP206-027 — Invalid maximum revision count is rejected.
- EXP206-028 — Invalid byte budget is rejected.
- EXP206-029 — A later appended revision is enumerated and exact-read independently.
- EXP206-030 — Multiple revisions under one deterministic snapshot ID trigger immutable-history findings.
- EXP206-031 — Exact historical revision verification does not erase the history-policy violation.
- EXP206-032 — Catalog operation does not mutate truth, approve, dispatch, authorize execution or promote a canonical result.

## Execution record

No scenario has been executed by this plan. Record PHP version, command, exact commit SHA, output digest, environment and reviewer approval only after a real run.

- EXP206-033 — An explicitly incomplete scientific assessment remains catalogable without being relabeled complete.
- EXP206-034 — Unresolved DID revisions remain visible with their unresolved classification.
- EXP206-035 — Repeated catalog reads produce deterministic record and revision ordering.
- EXP206-036 — Incomplete assessment status is preserved independently from catalog integrity status.
