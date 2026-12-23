# EXP-202 — AL-272-78 Immutable Review Plan Persistence Validation Plan

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 14  
**Rule:** authored scenarios are not execution evidence.

- EXP202-001 — Complete route plan and both exact registry snapshots persist as one Memory Core record.
- EXP202-002 — Persisted route plan has deterministic record identity derived from canonical plan content.
- EXP202-003 — Identical retry returns the existing exact record and does not append a version.
- EXP202-004 — Owner-directory snapshot is recoverable byte-for-byte as canonical data.
- EXP202-005 — Competency-taxonomy snapshot is recoverable byte-for-byte as canonical data.
- EXP202-006 — Registry snapshot modified without recomputing the policy digest is rejected before write.
- EXP202-007 — Exact version 1 read-back verifies the expected canonical content hash.
- EXP202-008 — Wrong expected content hash is rejected.
- EXP202-009 — Missing pinned revision is reported without latest-version substitution.
- EXP202-010 — Embedded plan digest is recomputed and verified on exact read.
- EXP202-011 — Embedded routing-policy digest is recomputed from the persisted owner and competency snapshots.
- EXP202-012 — Persistence leaves scientific validation, approval, dispatch, execution and canonical promotion untouched.
- EXP202-013 — Exact read-back revalidates the full route-plan envelope, embedded plan digest and registry snapshot digest.
- EXP202-014 — A deterministic plan ID occupied by different canonical content is reported as an identity conflict and is never overwritten.

## Execution record

No scenario has been executed by this plan. Record runtime, PHP version, command, exact commit SHA, output digest, and reviewer approval only after a real run.
