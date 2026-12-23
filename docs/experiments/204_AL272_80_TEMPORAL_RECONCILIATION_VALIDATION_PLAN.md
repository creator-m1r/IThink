# EXP-204 — AL-272-80 Temporal Review Plan Reconciliation Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 27  
**Rule:** scenario authorship is not runtime evidence.

- EXP204-001 — A verified historical plan is accepted from the AL-272-79 catalog.
- EXP204-002 — A non-verified historical revision is skipped with a diagnostic.
- EXP204-003 — A missing exact ObjectRef is never replaced by a current head.
- EXP204-004 — Exact historical content hash is retained in the comparison.
- EXP204-005 — Historical version creation timestamp, actor and reason are carried through.
- EXP204-006 — Identical historical and current plans produce UNCHANGED.
- EXP204-007 — A changed assessment digest is reported independently.
- EXP204-008 — Assessment digest mismatch is not presented as causal proof.
- EXP204-009 — Routing-policy digest change is reported.
- EXP204-010 — Owner-directory additions, removals and modifications are distinguished.
- EXP204-011 — Competency-registry additions, removals and modifications are distinguished.
- EXP204-012 — A target content-hash change is distinguished.
- EXP204-013 — Review-owner changes are distinguished.
- EXP204-014 — Competency assignment changes are distinguished.
- EXP204-015 — Dependency impact-path changes are distinguished.
- EXP204-016 — Obligation readiness changes are distinguished.
- EXP204-017 — Added obligations are retained explicitly.
- EXP204-018 — Removed obligations are retained explicitly.
- EXP204-019 — Route-plan complete/incomplete status changes are distinguished.
- EXP204-020 — Duplicate semantic obligation keys are rejected.
- EXP204-021 — An invalid current routing-policy snapshot digest is rejected.
- EXP204-022 — Catalog truncation prevents a complete reconciliation status.
- EXP204-023 — Reconciliation does not mutate history, change claim truth, request approval or dispatch review.

- EXP204-024 — Unroutable dossier additions, removals and reason changes are distinguished.
- EXP204-025 — Canonical byte budget prevents processing beyond the configured bound.
- EXP204-026 — Invalid byte budgets are rejected.
- EXP204-027 — Duplicate unroutable dossier ObjectRefs are rejected.

## Execution record

No scenario has been executed by this plan. Record PHP version, command, exact commit SHA, output digest, environment and reviewer approval only after a real run.

