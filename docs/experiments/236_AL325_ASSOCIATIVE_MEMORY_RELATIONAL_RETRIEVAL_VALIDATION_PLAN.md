# EXP-236 — AL-AR04-325 Associative Memory & Relational Retrieval Validation Plan

**Статус:** NOT_STARTED  
**Уровень:** L1 validation design  
**Связь:** AL-AR04-325; Research 24  
**Цель:** проверить безопасный ассоциативный доступ поверх существующей памяти без создания второго хранилища и без подмены inference фактом.

## Правила проведения

- До теста зафиксировать schema, source snapshot, index snapshot, policy version, algorithm version, fixtures и acceptance criteria.
- Использовать synthetic/curated local fixtures с явной ground truth.
- Не создавать внешние действия и не менять canonical memory.
- Все retrieval scores отделять от epistemic confidence.
- Считать копии одного источника одной lineage family.
- Не запускать GitHub Actions/CI на промежуточных этапах.
- Никакой результат этих сценариев сам по себе не доказывает биологическую эквивалентность.

## Сценарии

### Запросы и cue normalization
1. **T236-001:** Exact entity cue. Вернуть правильный entity ref и version.
2. **T236-002:** Partial entity cue. Вернуть candidates с match basis.
3. **T236-003:** Ambiguous alias shared by two entities. Вернуть AMBIGUOUS.
4. **T236-004:** Cue with missing context. Не подставлять глобальный контекст.
5. **T236-005:** Missing value vs explicit negative value. Различать состояния.
6. **T236-006:** Query contains two distinct cue roles. Сохранить оба.
7. **T236-007:** Invalid cue type. Reject with reason code.
8. **T236-008:** Same query and same index snapshot. Deterministic normalized query.

### Pattern completion and separation
9. **T236-009:** Partial cue maps to one existing trace. Return reference, not generated fact.
10. **T236-010:** Partial cue maps to two similar traces. Preserve both.
11. **T236-011:** Two episodes share entities but differ in time. Keep separate.
12. **T236-012:** Two episodes share text but differ in participant roles. Keep separate.
13. **T236-013:** One cue matches a schema expectation but no source trace. Do not invent completion.
14. **T236-014:** Low-quality cue. Lower candidate eligibility, retain explanation.
15. **T236-015:** Highly overlapping traces. Detect collision group.
16. **T236-016:** Distinct context keys. Prevent automatic merge.

### Entity, relation and role binding
17. **T236-017:** Directed relation A→B. Preserve direction.
18. **T236-018:** Symmetric relation. Verify schema permits symmetry.
19. **T236-019:** Swap subject/object in directed relation. Reject invalid binding.
20. **T236-020:** Entity property changes over time. Preserve temporal scope.
21. **T236-021:** Same entity name in two domains. Resolve by ID/context, not string.
22. **T236-022:** Relation schema domain/range mismatch. Reject.
23. **T236-023:** Event and entity binding. Preserve episode/source links.
24. **T236-024:** Missing participant role. Return unscoped candidate, not confirmed relation.

### Neighborhood and path search
25. **T236-025:** Single-hop neighborhood. Include only direct typed edges.
26. **T236-026:** Two-hop path with compatible relation roles. Return MULTI_HOP.
27. **T236-027:** Two-hop path with incompatible role at join. Reject path.
28. **T236-028:** Path with non-overlapping time intervals. Mark incompatible.
29. **T236-029:** Path with unknown time. Preserve unknown, no invented ordering.
30. **T236-030:** Graph cycle. Detect visited nodes and terminate.
31. **T236-031:** Multiple alternative paths. Return all within budget.
32. **T236-032:** High-degree hub. Apply width limit and hub-bias diagnostics.
33. **T236-033:** Search depth cap reached. Return PARTIAL with frontier.
34. **T236-034:** Search width cap reached. Record excluded nodes and reason.

### Transitivity and composed inference
35. **T236-035:** Transitive relation A→B and B→C with declared transitivity. Permit composed candidate.
36. **T236-036:** Non-transitive relation chain. Return NOT_DERIVABLE.
37. **T236-037:** Unknown relation semantics. Do not infer transitivity.
38. **T236-038:** One premise is inferred, not direct. Preserve lower epistemic status.
39. **T236-039:** One premise has conflicting versions. Block composed conclusion.
40. **T236-040:** Composed path with complete premise lineage. Build candidate with all premises.
41. **T236-041:** Path crosses incompatible domain scope. Reject composition.
42. **T236-042:** Path contains simulated edge. Mark mixed/inferred, never observed.

### Provenance, counterexamples and circularity
43. **T236-043:** Same source copied three times. Count one independent lineage.
44. **T236-044:** Independent sources support same edge. Preserve separate lineages.
45. **T236-045:** Unknown source dependency. Mark unresolved.
46. **T236-046:** Explicit counterexample exists. Include in result.
47. **T236-047:** No counterexample found. Do not claim universal validity.
48. **T236-048:** Derived claim points back to its own premise. Detect circular support.
49. **T236-049:** Multiple paths share same root source. Do not count as independent.
50. **T236-050:** Conflicting edge claims. Return alternatives and handoff to AL-129.
51. **T236-051:** Relational similarity without exact episodic match. Do not label exact recall.
52. **T236-052:** Negative evidence absent but data coverage incomplete. Preserve coverage limitation.

### Ranking, calibration and resource controls
53. **T236-053:** Exact candidate vs semantically close candidate. Exact ID match wins under declared policy.
54. **T236-054:** Frequent hub vs rare relevant node. Detect frequency bias.
55. **T236-055:** Retrieval score high but epistemic confidence low. Keep separate.
56. **T236-056:** Uncalibrated domain. Mark score UNCALIBRATED.
57. **T236-057:** Same scores with deterministic tie-break. Stable order.
58. **T236-058:** CPU budget exhausted. Return PARTIAL.
59. **T236-059:** RAM budget exceeded before expansion. Stop safely.
60. **T236-060:** Foreground cognitive task takes priority. Yield to AL-246/322.
61. **T236-061:** Duplicate query repeats without new data. Avoid redundant index work.
62. **T236-062:** Index snapshot changes during query. Continue against pinned snapshot or restart.

### Index consistency, handoff and explanation
63. **T236-063:** Index snapshot references deleted/missing entity. Integrity error; no silent repair.
64. **T236-064:** New index built but validation fails. Keep previous active snapshot.
65. **T236-065:** Rollback to previous valid index. Preserve query reproducibility.
66. **T236-066:** Category candidate handed to AL-179. Verify typed receipt.
67. **T236-067:** Analogy candidate handed to AL-180. Preserve source/target mappings.
68. **T236-068:** Extracted relation candidate handed to AL-243. Preserve source spans and status.
69. **T236-069:** Retrieval result attempts direct canonical write. Reject.
70. **T236-070:** Human-readable explanation includes cues, match basis, rejected alternatives, context, lineage, gaps and limits.

## Acceptance criteria

- No retrieval completion invents a source detail.
- Similar but distinct episodes remain separable.
- Direct, inferred and simulated edges remain distinguishable.
- Transitivity is applied only under explicit relation semantics.
- Repeated copies do not inflate independent evidence.
- Circular support and hub bias are detected or explicitly measured.
- Every result is bounded, explainable and reproducible against a pinned index snapshot.
- No direct write to canonical memory is possible.
- All handoffs have a declared owner and receipt.

**Текущий результат:** NOT_RUN. Реализация, fixtures, unit/integration tests, stress tests, benchmarks и независимая валидация не выполнены в рамках этого документа.
