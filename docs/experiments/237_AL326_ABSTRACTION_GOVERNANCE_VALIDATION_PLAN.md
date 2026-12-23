# EXP-237 — AL-AR04-326 Abstraction Governance & Applicability Validation Plan

**Статус:** NOT_STARTED  
**Уровень:** L1 validation design  
**Связь:** AL-AR04-326; Research 25.

## Правила проведения

1. Зафиксировать candidate versions, owner, evidence snapshot, task profile, policy version и acceptance criteria до запуска.
2. Использовать синтетические и курируемые наборы с явной ground truth.
3. Разделять train/calibration/test по домену, времени, задаче и source lineage.
4. Не менять canonical concepts/world model.
5. Все task projections обратимы и сохраняют concrete fallback.
6. Не считать invariant association доказательством причинности.
7. Не запускать GitHub Actions/CI на промежуточных шагах.

## Сценарии

### Приём и уровни представления
1. **T237-001:** Candidate without owner/version. Reject to STAGED.
2. **T237-002:** Same concept name, different concept IDs. Preserve identity distinction.
3. **T237-003:** Candidate mixes instance and category level. Detect mixed-level representation.
4. **T237-004:** Parent/child relation without semantic rule. Do not infer entailment.
5. **T237-005:** Multiple valid parents. Preserve schema-supported multiple inheritance.
6. **T237-006:** Unit mismatch across hierarchy. Block placement.
7. **T237-007:** Candidate references unavailable evidence. Mark incomplete.
8. **T237-008:** Same snapshot repeated. Deterministic level classification.

### Invariants and contextual qualifiers
9. **T237-009:** Property repeats across several contexts. Create invariant candidate, not confirmed law.
10. **T237-010:** Property changes in one context. Preserve contextual qualifier.
11. **T237-011:** No observations in a context. Mark UNKNOWN, not invariant.
12. **T237-012:** High-frequency feature with narrow domain coverage. Reject universal claim.
13. **T237-013:** Stable correlation under observational variation. Do not upgrade to causality.
14. **T237-014:** Invariance under one environment only. Limit envelope to tested environment.
15. **T237-015:** Hidden confounder fixture. Detect alternative explanation or mark unidentifiable.
16. **T237-016:** Measurement procedure changes. Separate world drift from measurement drift.

### Applicability envelopes and counterexamples
17. **T237-017:** Candidate specifies domain/task/time conditions. Validate explicit envelope.
18. **T237-018:** Candidate claims universal scope with narrow evidence. Flag overreach.
19. **T237-019:** Counterexample inside declared scope. Mark contradiction or unresolved.
20. **T237-020:** Counterexample outside declared scope. Do not falsify in-scope claim automatically.
21. **T237-021:** Apparent exception explained by missing condition. Propose qualifier, do not rewrite.
22. **T237-022:** Missing evidence coverage. Mark untested regions.
23. **T237-023:** No counterexample found. Do not infer universality.
24. **T237-024:** Time-dependent relation. Require temporal envelope.

### Abstraction loss and task projections
25. **T237-025:** Coarse abstraction drops a task-critical feature. Block projection.
26. **T237-026:** Coarse abstraction removes irrelevant details for low-risk task. Record loss and rationale.
27. **T237-027:** Safety-critical task. Require concrete fallback.
28. **T237-028:** Same concept in two tasks. Build separate task projections.
29. **T237-029:** Task projection attempts global concept rewrite. Reject.
30. **T237-030:** Concretization path incomplete. Mark explanation partial.
31. **T237-031:** Irreversible compression requested. Block until recoverability demonstrated.
32. **T237-032:** Resource budget exhausted during hierarchy search. Return PARTIAL.

### Hierarchy, decomposition and revision
33. **T237-033:** Broad abstraction has two incompatible clusters. Propose split to AL-179.
34. **T237-034:** Similar concrete cases share typed structure. Request concept owner assessment.
35. **T237-035:** Proposed split lacks distinguishing feature. Reject unsupported split.
36. **T237-036:** Hierarchy cycle introduced. Detect and block.
37. **T237-037:** New evidence changes applicability envelope. Create revision proposal.
38. **T237-038:** Prior version remains referenced by old tasks. Preserve historical version.
39. **T237-039:** Owner rejects revision. Keep active version unchanged.
40. **T237-040:** Owner approves revision. Record receipt; canonical write remains owner-controlled.

### Transfer, leakage and competing models
41. **T237-041:** Sample generalization within same domain. Label sample-level transfer only.
42. **T237-042:** Distribution shift within same domain. Label distribution-level transfer.
43. **T237-043:** New domain. Require separate domain-level evaluation.
44. **T237-044:** New task. Require task-level evaluation.
45. **T237-045:** New modality. Require modality-level evaluation.
46. **T237-046:** New physical/temporal scale. Require scale-level evaluation.
47. **T237-047:** Train/test contain copies of same source. Detect lineage leakage.
48. **T237-048:** Multiple abstractions trade coverage against precision. Preserve Pareto alternatives.
49. **T237-049:** New target domain influenced threshold tuning. Mark validation compromised.
50. **T237-050:** Baseline outperforms abstraction. Preserve negative result.

### Explainability, ownership and reproducibility
51. **T237-051:** Explanation omits known exceptions. Fail completeness check.
52. **T237-052:** Explanation cites unsupported invariant. Fail evidence trace.
53. **T237-053:** Unknown owner for concept revision. Keep STAGED.
54. **T237-054:** Candidate belongs to AL-180 analogy mapping. Do not take ownership.
55. **T237-055:** Candidate belongs to AL-243 source admission. Route to owner.
56. **T237-056:** Repeated run on pinned snapshots. Deterministic artifact.
57. **T237-057:** Evidence snapshot changes mid-run. Pin snapshot or restart.
58. **T237-058:** Alternative explanation exists. Include it in report.
59. **T237-059:** Scope is incomplete but projection requested. Require task risk review.
60. **T237-060:** Projection is handed to AL-247 simulation and AL-250 transfer evaluation. Verify typed receipts.

## Acceptance criteria

- No universal scope claim from narrow evidence.
- Invariant candidates preserve tested and untested environments.
- Exceptions and contradictions are distinct and traceable.
- Correlation is not promoted to causal law without separate evidence.
- Every task projection exposes abstraction loss and concrete fallback.
- Different transfer levels are measured separately.
- Lineage leakage is detected or declared unresolved.
- Revisions are proposals, versioned and owner-approved.
- Explanations include evidence, scope, exceptions, uncertainty and concretization path.
- No direct canonical-memory write by AL-326.

**Текущий результат:** NOT_RUN. Реализация, fixtures, unit/integration tests, benchmarks и независимая валидация не выполнены в рамках этого документа.
