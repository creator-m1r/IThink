# EXP-203 — AL-272-79 Historical Review Plan Catalog Validation Plan

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 20  
**Rule:** authored scenarios are not execution evidence.

- EXP203-001 — Enumerate only governed_review_route_plan records in analysis/review_routes.
- EXP203-002 — A valid single-revision plan produces a complete catalog.
- EXP203-003 — Multiple distinct plan records are grouped independently.
- EXP203-004 — Every enumerated revision is fetched by exact record ID and version.
- EXP203-005 — Missing exact revision is reported and never replaced with current head.
- EXP203-006 — Enumeration metadata hash mismatch is reported.
- EXP203-007 — Stored content_hash mismatch is reported.
- EXP203-008 — Invalid plan envelope or registry digest is reported.
- EXP203-009 — Deterministic RRP identity mismatch is rejected by exact read-back.
- EXP203-010 — A one-extra-row probe detects result truncation.
- EXP203-011 — Caller limit below 1 is rejected.
- EXP203-012 — Caller limit above 9,999 is rejected.
- EXP203-013 — Revision history is ordered by record ID and revision number.
- EXP203-014 — Any later revision or non-version-one head is an immutable-policy violation.
- EXP203-015 — A hash-valid extra revision remains a policy violation.
- EXP203-016 — Cataloging does not select a canonical head, mutate scientific truth, dispatch review or request approval.
- EXP203-017 — Empty catalog is deterministic and does not invent plan records.
- EXP203-018 — A record whose stable ID does not equal RRP- plus the embedded plan digest is rejected even when its stored body hash is internally consistent.

- EXP203-019 — A canonical payload byte budget prevents processing a revision beyond the configured bound.
- EXP203-020 — Invalid catalog byte budgets are rejected.

## Execution record

No scenario has been executed by this plan. Record runtime, PHP version, command, exact commit SHA, output digest, and reviewer approval only after a real run.
