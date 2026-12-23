# EXP-205 — AL-272-81 Scientific Assessment Snapshot Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 28  
**Rule:** scenario authorship is not runtime evidence.

- EXP205-001 — A valid assessment snapshot is committed and read-back verified.
- EXP205-002 — The first immutable snapshot revision is version 1.
- EXP205-003 — Snapshot identity is deterministic over assessment and provenance.
- EXP205-004 — An identical retry is idempotent and creates no new revision.
- EXP205-005 — Exact ObjectRef and content hash recover the stored snapshot.
- EXP205-006 — Complete graph nodes, edges, paths, cycle report and diagnostics are retained.
- EXP205-007 — Verified and unresolved DID classifications are retained.
- EXP205-008 — Every graph node must be classified exactly once.
- EXP205-009 — A verified DID hash must equal its graph-node hash.
- EXP205-010 — Duplicate exact graph-node identities are rejected.
- EXP205-011 — Graph edges must refer to existing nodes.
- EXP205-012 — Duplicate graph edge IDs are rejected.
- EXP205-013 — A graph path must refer to existing edge IDs.
- EXP205-014 — A disconnected graph path is rejected.
- EXP205-015 — A graph path whose final node differs from its declared endpoint is rejected.
- EXP205-016 — Graph and assessment counts must match actual cardinalities.
- EXP205-017 — Complete assessment status cannot coexist with an incomplete traversal.
- EXP205-018 — Every dependency-manifest revision referenced by an edge must be pinned in provenance.
- EXP205-019 — Manifest content hashes must match graph edge hashes.
- EXP205-020 — Duplicate and unused manifest provenance entries are rejected.
- EXP205-021 — An algorithm artifact manifest is mandatory.
- EXP205-022 — Invalid algorithm source hashes are rejected.
- EXP205-023 — Exact read rejects an incorrect content hash and never uses latest fallback.
- EXP205-024 — Oversized or structurally incomplete snapshots are rejected.
- EXP205-025 — Snapshot persistence does not change scientific truth, approval, dispatch or execution authority.

## Execution record

No scenario has been executed by this plan. Record PHP version, command, exact commit SHA, output digest, environment and reviewer approval only after a real run.

- EXP205-026 — A pinned historical snapshot revision remains readable after a later record revision exists.

- EXP205-027 — A dependency edge without an exact manifest revision and hash is rejected.
- EXP205-028 — Unreferenced dependency-manifest provenance is rejected.
