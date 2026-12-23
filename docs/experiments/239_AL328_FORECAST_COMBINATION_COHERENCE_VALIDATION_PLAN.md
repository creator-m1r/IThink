# EXP-239 — AL-AR04-328 Forecast Combination & Coherence Validation Plan

**Статус:** NOT_STARTED  
**Зрелость:** L1 validation design  
**Связь:** AL-AR04-328; Research 27.

## Общие правила

1. Все constituent forecasts должны быть immutable и зарегистрированы до outcome.
2. Compatibility contract, target, estimand, population, origin, cutoff and horizon фиксируются заранее.
3. Все weight fitting and method selection выполняются без доступа к final holdout.
4. Используются chronological/rolling-origin splits; random shuffle не заменяет temporal evaluation.
5. Constituent forecasts, strongest constituent and naive baselines сравниваются на одних outcomes.
6. Симуляция и reconciliation не считаются фактическим подтверждением модели.
7. Hard constraints требуют provenance, владельца и явной области применимости.
8. Не запускать GitHub Actions/CI без отдельного прямого разрешения.

## A. Forecast compatibility and provenance

1. **T239-001:** Same target name, different semantics — reject semantic mismatch.
2. **T239-002:** Same semantic target, different units — explicit conversion required.
3. **T239-003:** Different populations — separate tasks unless validated mapping exists.
4. **T239-004:** Different estimands — no combination.
5. **T239-005:** Forecast origins differ — require explicit origin alignment.
6. **T239-006:** Forecast horizons differ — reject or apply validated temporal transformation.
7. **T239-007:** One forecast uses post-cutoff data — mark leakage and exclude.
8. **T239-008:** Nowcast mixed with forecast — separate update task.
9. **T239-009:** Missing model version — ineligible.
10. **T239-010:** Unknown source lineage — dependence unknown, restrict claim.
11. **T239-011:** Duplicated upstream data source — detect shared evidence.
12. **T239-012:** Retrospectively reconstructed prediction — reject as pre-outcome forecast.
13. **T239-013:** Same target but different event definition — compatibility failure.
14. **T239-014:** Forecast is not immutable — reject or stage for provenance repair.

## B. Dependence, diversity and baselines

15. **T239-015:** Independent error fixtures — estimate low dependence with uncertainty.
16. **T239-016:** Highly correlated forecast errors — detect dependence.
17. **T239-017:** Identical models with different labels — detect no meaningful diversity.
18. **T239-018:** Different model labels but shared training data/features — expose shared lineage.
19. **T239-019:** Correlation estimated on fitted residuals only — reject as out-of-sample dependence evidence.
20. **T239-020:** Small rolling-origin sample — report wide uncertainty.
21. **T239-021:** Regime shift changes error correlation — scope old dependence estimate.
22. **T239-022:** Shared omitted factor causes common-mode failure — stress test all constituents.
23. **T239-023:** One weak constituent added — test whether ensemble degrades.
24. **T239-024:** Equal-weight baseline outperforms complex weights — preserve simple method.
25. **T239-025:** Strongest constituent beats ensemble — no superiority claim.
26. **T239-026:** Ensemble beats naive baseline but not strongest constituent — report both comparisons.

## C. Combination representations

27. **T239-027:** Point forecasts with same target — calculate declared simple combination.
28. **T239-028:** Outlier constituent — compare mean, median and robust method without erasing source.
29. **T239-029:** Different scales — reject unnormalized combination.
30. **T239-030:** Interval forecasts with incompatible nominal coverage — reject direct endpoint averaging.
31. **T239-031:** Quantile crossing after combination — monotonicity correction and adjustment report.
32. **T239-032:** Quantile levels differ — require explicit interpolation/compatibility.
33. **T239-033:** Two-mode predictive distributions — preserve multimodality.
34. **T239-034:** Heavy-tailed component — preserve tail risk in output.
35. **T239-035:** Mixture weights negative or not summing to one — reject invalid linear pool.
36. **T239-036:** Average distribution parameters vs mixture distribution — distinguish semantics.
37. **T239-037:** Probability forecasts for different event definitions — reject.
38. **T239-038:** One forecast has missing component — apply declared missing-source policy.
39. **T239-039:** Forecasts disagree on sign — retain disagreement and investigate.
40. **T239-040:** Ensemble mean hides rare catastrophic branch — preserve tail and scenario report.

## D. Weight estimation and stacking

41. **T239-041:** Weight fitting sees final holdout — fail leakage gate.
42. **T239-042:** Stacking uses in-sample base predictions — reject.
43. **T239-043:** Rolling-origin out-of-fold predictions — allow stacking candidate.
44. **T239-044:** Weight estimates unstable across windows — report uncertainty and fallback.
45. **T239-045:** Single model receives near-total weight — flag domination.
46. **T239-046:** Dynamic weights use future regime labels — reject temporal leakage.
47. **T239-047:** Sparse regime-specific history — fallback/abstain.
48. **T239-048:** Regularization improves holdout but not calibration cohort — compare frozen protocol.
49. **T239-049:** Multiple candidate methods searched — account for selection optimism.
50. **T239-050:** Weight caps imposed without justification — mark policy as unsupported.

## E. Reconciliation and constraints

51. **T239-051:** Bottom-level series sum to aggregate — point coherence passes.
52. **T239-052:** Base forecasts violate hierarchy — reconcile and record adjustments.
53. **T239-053:** Constraint provenance missing — do not impose hard constraint.
54. **T239-054:** Constraint only approximately valid — use soft constraint with penalty.
55. **T239-055:** Infeasible constraint set — report infeasibility.
56. **T239-056:** Reconciliation reduces coherence error but worsens key target accuracy — disclose trade-off.
57. **T239-057:** Marginal distributions coherent but joint dependence unknown — no joint coherence claim.
58. **T239-058:** Probabilistic sample reconciliation — verify every hard-constrained sample.
59. **T239-059:** Nonlinear constraint unsupported by solver — UNSOLVED_CONSTRAINT.
60. **T239-060:** Cross-temporal constraints with incompatible horizons — reject invalid aggregation.

## F. Evaluation, scope and governance

61. **T239-061:** Proper score does not match forecast type — reject metric claim.
62. **T239-062:** Aggregate score hides subgroup failure — report stratified degradation.
63. **T239-063:** Combined forecast is out of validated scope — ABSTAIN.
64. **T239-064:** Reproducible replay of frozen integration task — identical artifact digest.
65. **T239-065:** Late outcome correction — append new outcome vintage; preserve original.
66. **T239-066:** Constituent model revision — old combination remains tied to old version.
67. **T239-067:** Owner rejects weight/method update — active model status unchanged.
68. **T239-068:** Handoff to AL-247 lacks receipt — artifact remains STAGED.
69. **T239-069:** Reconciliation artifact attempts canonical memory write — reject.
70. **T239-070:** CI/action invoked without owner permission — prohibited.
71. **T239-071:** Compute budget exceeded — partial result explicitly marked, no hidden truncation.
72. **T239-072:** No combination improves strongest constituent reliably — retain best validated individual forecast or abstain.

## Acceptance criteria

- Compatibility and temporal leakage are checked before combination.
- Correlated sources are not counted as independent evidence.
- Constituent forecasts remain immutable and inspectable.
- Simple baselines precede complex weight learning.
- All combination types preserve their mathematical semantics.
- Multimodality and tail risk are not silently erased.
- Stacking and weight estimation are leakage-free.
- Combination and reconciliation remain distinct.
- Hard constraints have provenance, owner and scope.
- Joint probabilistic coherence is not inferred from marginal coherence.
- Incremental value is compared against strongest constituent and naive baselines.
- Proper scores match forecast types and are accompanied by relevant diagnostics.
- Out-of-scope cases can abstain.
- No canonical memory write or automatic model promotion occurs.
- Full replay and provenance manifests are reproducible.

**Текущий результат:** NOT_RUN. Fixtures, implementation, unit/integration tests, benchmarks and independent validation have not been performed by this document.
