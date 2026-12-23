# EXP-207 — AL-272-83 Exact External Reference Resolution Audit Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 36  
**Rule:** authored scenarios are not execution evidence.

- EXP207-001 — A valid exact scientific snapshot is required before auditing references.
- EXP207-002 — A wrong snapshot content hash prevents audit persistence.
- EXP207-003 — Expected references include verified DID revisions.
- EXP207-004 — Expected references include unresolved DID revisions.
- EXP207-005 — Expected references include exact dependency-manifest revisions.
- EXP207-006 — Every ObjectRef uses exactly owner, type, stable ID and revision fields.
- EXP207-007 — Duplicate references in a source snapshot are rejected.
- EXP207-008 — Duplicate observations for one pinned reference are rejected.
- EXP207-009 — Observations for references absent from the source snapshot are rejected.
- EXP207-010 — Missing observations are emitted as explicit NOT_ATTEMPTED entries.
- EXP207-011 — Partial observation coverage is not reported as complete.
- EXP207-012 — Exact returned ObjectRef equality is checked field-for-field.
- EXP207-013 — A different revision is an identity mismatch, not a latest-version substitute.
- EXP207-014 — A returned content hash is compared with the snapshot-pinned hash.
- EXP207-015 — Identity mismatch and content hash match remain separate dimensions.
- EXP207-016 — Content hash mismatch is reported independently.
- EXP207-017 — Missing expected hash is not reported as integrity success.
- EXP207-018 — Missing observed hash is not reported as integrity success.
- EXP207-019 — OWNER_ASSERTED never increments owner-origin-confirmed.
- EXP207-020 — A caller cannot submit CONFIRMED without an attestation verifier.
- EXP207-021 — NOT_FOUND is distinct from GONE.
- EXP207-022 — FORBIDDEN is distinct from NOT_FOUND and temporary unavailability.
- EXP207-023 — TEMPORARILY_UNAVAILABLE is distinct from permanent absence.
- EXP207-024 — TIMEOUT is distinct from an absent resource.
- EXP207-025 — HTTP outcome and status code must be semantically compatible.
- EXP207-026 — Unknown observation fields are rejected.
- EXP207-027 — Resolver identifier and observation timestamp are required.
- EXP207-028 — Invalid observed ObjectRef is rejected.
- EXP207-029 — Invalid or malformed hash is not accepted as a digest match.
- EXP207-030 — Audit output ordering is deterministic.
- EXP207-031 — Audit identity is deterministic for the same snapshot, run ID and observations.
- EXP207-032 — Identical retry is idempotent and reads back exact revision 1.
- EXP207-033 — Stored audit content hash and internal audit digest are both verified.
- EXP207-034 — Audit does not change scientific truth, approve, dispatch, authorize execution or promote knowledge.
- EXP207-035 — Resource limits reject oversized reference sets and audit payloads without silent truncation.

## Execution record

No scenario has been executed by this plan. Record PHP version, command, exact commit SHA, output digest, environment and reviewer approval only after a real run.

- EXP207-036 — Observation timestamps must be valid timezone-qualified ISO 8601 values.
