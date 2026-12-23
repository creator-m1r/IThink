# AL-517 — Invariants and Read-Only Views

**Version:** 1.0 · **Date:** 2026-12-23 · **Status:** normative specification; implementation not assessed.

## Normative invariant catalogue

- **INV-517-001 — Task-bounded target.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-002 — Explicit task envelope.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-003 — Recipient purpose limitation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-004 — Pseudonymous reference where feasible.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-005 — No protected-attribute inference.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-006 — No clinical diagnosis.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-007 — No global learner score.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-008 — Knowledge truth independence.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-009 — Explanation adequacy ownership.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-010 — Presentation ordering ownership.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-011 — Understanding evaluator ownership.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-012 — Domain rubric authority.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-013 — Source revision pinning.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-014 — Evidence provenance.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-015 — Evidence condition completeness.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-016 — Support-level recording.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-017 — Language condition recording.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-018 — Representation condition recording.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-019 — Tool/environment condition recording.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-020 — Timestamp and temporal scope.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-021 — Positive evidence traceability.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-022 — Negative evidence traceability.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-023 — Unassessed capability distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-024 — Unknown-state preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-025 — Contradiction preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-026 — No single-answer diagnosis.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-027 — No agreement-as-mastery.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-028 — No fluency-as-mastery.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-029 — No speed-as-mastery.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-030 — No correctness-alone mastery.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-031 — Gap taxonomy completeness.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-032 — Semantic gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-033 — Relational gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-034 — Causal gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-035 — Procedural gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-036 — Representational gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-037 — Transfer gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-038 — Retrieval gap distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-039 — Execution-slip alternative.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-040 — Task-defect alternative.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-041 — Accessibility alternative.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-042 — Language mismatch alternative.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-043 — Tool failure alternative.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-044 — Multiple hypotheses retention.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-045 — Hypothesis evidence separation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-046 — Discriminating probe rationale.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-047 — Probe rubric validation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-048 — Probe safety review.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-049 — Probe burden limitation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-050 — No ad hoc scoring.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-051 — Intervention-to-gap traceability.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-052 — Expected observable change.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-053 — Canonical knowledge immutability.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-054 — Claim modality preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-055 — Polarity preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-056 — Quantifier preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-057 — Unit preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-058 — Condition preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-059 — Exception preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-060 — Uncertainty preservation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-061 — Analogy mapping disclosure.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-062 — Analogy non-mapping disclosure.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-063 — Analogy breakdown conditions.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-064 — Example validity boundary.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-065 — Representation owner approval.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-066 — Presentation owner approval.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-067 — Actual delivered revision logging.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-068 — Support schedule declaration.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-069 — Rollback route.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-070 — Stop condition.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-071 — Immediate outcome separation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-072 — Independent performance separation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-073 — Transfer outcome separation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-074 — Delayed retention separation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-075 — Assistance dependency detection.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-076 — Side-effect detection.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-077 — False mastery prevention.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-078 — False deficit prevention.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-079 — Inconclusive outcome honesty.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-080 — No monotonic mastery assumption.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-081 — Confidence calibration evidence.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-082 — Metacognitive report distinction.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-083 — Contradictory observation handling.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-084 — Context-change invalidation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-085 — Task-change invalidation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-086 — Rubric-change invalidation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-087 — Knowledge-change invalidation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-088 — Intervention-change invalidation.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-089 — Human escalation path.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-090 — High-risk domain oversight.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-091 — Append-only evidence history.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-092 — Correction supersedes, not erases.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-093 — Purpose-limited retention.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-094 — Access governance.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-095 — No unrelated profiling.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-096 — No high-stakes autonomous certification.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-097 — No hidden weight modification.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-098 — No automatic self-rewrite.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-099 — No CI or runtime claim without execution.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.
- **INV-517-100 — Assurance scope declaration.** The implementation and every refinement record MUST preserve this property; violations invalidate the affected assurance scope.

## Read-only views

### V517.01 — Bounded understanding state
Target-scoped demonstrated, unverified, contradicted and unresolved capabilities with conditions.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.02 — Evidence provenance and conditions
Evidence items, rubrics, assessors, support, language, representation, tools and context.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.03 — Gap hypothesis register
Candidate gap types, supporting and contradicting evidence, alternatives and status.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.04 — Diagnostic probe register
Probe purpose, hypotheses discriminated, validation, expected patterns and outcome.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.05 — Intervention decision trace
Candidate interventions, selection rationale, rejected options, owner receipts and rollback.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.06 — Semantic fidelity audit
Canonical claims compared with the delivered explanation across modality, scope, units and uncertainty.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.07 — Outcome and transfer register
Immediate, independent, transfer, delayed, support-dependent and adverse outcomes.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

### V517.08 — Trajectory and assurance dashboard
Versioned state transitions, invalidation triggers, escalation and assurance status.
**Access:** read-only projection; no mutation, diagnosis, truth reclassification or owner substitution.

## View governance

All views are revision-pinned projections over canonical evidence and owner records. They MUST expose missing data, conflicting observations, scope and status rather than silently filtering them. A view is not a second source of truth. No view may write to owner stores, resolve a hypothesis, certify mastery or change a scientific claim's epistemic status.
