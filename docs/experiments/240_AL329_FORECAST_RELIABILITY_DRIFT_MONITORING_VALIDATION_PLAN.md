# EXP-240 — AL-AR04-329 Forecast Reliability & Drift Monitoring Validation Plan

**Статус:** NOT_STARTED  
**Зрелость:** L1 validation design  
**Связь:** AL-AR04-329; Research 28.

## Общие правила

1. All forecast and outcome records are immutable and versioned.
2. Monitoring contracts, targets, horizons, populations, windows, detector assumptions and alert policies are fixed before evaluation.
3. Delayed/censored/missing outcomes are not failures.
4. Detector signals are evidence, not causal explanations.
5. Correlated detectors and overlapping windows are not counted as independent confirmations.
6. All slices preserve target, horizon, subgroup and regime identity.
7. Thresholds are domain-specific and validated; no universal numeric threshold is assumed.
8. Actions, retraining, model replacement and ensemble changes require existing owner approval.
9. All scenarios NOT_STARTED; no implementation, tests, fixtures or CI execution is claimed.

## A. Contract, provenance and outcome maturity

1. **T240-001:** MonitoringTask without model owner — reject operational status.
2. **T240-002:** Missing target/estimand — NEEDS_MONITORING_SPECIFICATION.
3. **T240-003:** Unknown model version — reject or quarantine telemetry.
4. **T240-004:** Forecast registered after outcome — exclude from prospective monitoring.
5. **T240-005:** Outcome not yet mature — DELAYED, not failure.
6. **T240-006:** Right-censored outcome — preserve censoring state.
7. **T240-007:** Late corrected outcome — append vintage; preserve prior comparison.
8. **T240-008:** Forecast origin/event time mismatch — block comparison.
9. **T240-009:** Timezone or daylight-saving mismatch — detect temporal alignment defect.
10. **T240-010:** Incompatible horizons — split slices.
11. **T240-011:** Unit/schema transform changed — pipeline incident candidate.
12. **T240-012:** Duplicate or missing outcome records — quarantine affected cohort.
13. **T240-013:** Incomplete source lineage — lineage unknown.
14. **T240-014:** Retrospective data leakage — invalidate monitoring comparison.

## B. Reliability metric channels

15. **T240-015:** Point forecast bias changes — produce point reliability signal.
16. **T240-016:** Point error rises but input distribution stable — degradation candidate, not root cause.
17. **T240-017:** Input distribution changes but forecast quality remains stable — drift without degradation.
18. **T240-018:** Calibration worsens while point error remains stable — separate calibration incident.
19. **T240-019:** Interval coverage drops but width also narrows — report coverage and sharpness separately.
20. **T240-020:** Interval width grows while coverage improves — expose trade-off.
21. **T240-021:** Quantile crossing appears — route to forecast representation owner.
22. **T240-022:** Proper score worsens only in long horizon — horizon-localized incident.
23. **T240-023:** Rare-event tail coverage degrades while average score stable — tail incident.
24. **T240-024:** Subgroup degradation hidden by global average — worst-slice report.
25. **T240-025:** Effective sample too small — LOW_EVIDENCE.
26. **T240-026:** Metric protocol changed midstream — split metric vintages, no direct comparison.
27. **T240-027:** Distributional score and calibration move in opposite directions — preserve both channels.
28. **T240-028:** Forecast outcome comparison has measurement defect — quarantine model-quality inference.

## C. Detector signals and dependence

29. **T240-029:** Error detector emits typed signal — ingest with assumptions.
30. **T240-030:** Detector version missing — SIGNAL_UNTRUSTED.
31. **T240-031:** Multiple detectors use identical inputs/window — group as dependent.
32. **T240-032:** Two independent detectors agree under documented independence — retain separate evidence and joint review.
33. **T240-033:** Detector outputs are statistically dependent but unknown — conservative aggregation.
34. **T240-034:** Detector threshold selected after alarm — reject confirmatory significance claim.
35. **T240-035:** Overlapping windows produce repeated alarms — deduplicate without deleting source events.
36. **T240-036:** Sequential detector stopping rule violated — invalidate evidence accumulation.
37. **T240-037:** p-values from dependent detectors multiplied — reject invalid aggregation.
38. **T240-038:** One detector reports covariate drift only — do not label predictive degradation.
39. **T240-039:** Error drift without mature outcomes — quarantine.
40. **T240-040:** Dependence matrix sample insufficient — DEPENDENCE_UNKNOWN.
41. **T240-041:** Common feature pipeline changes across models — common-mode hypothesis.
42. **T240-042:** Synchronized alarms but independent lineages — do not infer common cause.

## D. Multiplicity, locality and severity

43. **T240-043:** Thousands of target/horizon tests — apply predeclared multiplicity policy.
44. **T240-044:** Alert family has one shared upstream cause — cluster and preserve all signals.
45. **T240-045:** Alert grouping later splits — preserve merge/split history.
46. **T240-046:** False-alarm budget exhausted — downgrade to advisory pending policy owner.
47. **T240-047:** Low p-value but negligible decision impact — do not assign highest severity automatically.
48. **T240-048:** Moderate statistical evidence with catastrophic tail exposure — escalate under declared risk policy.
49. **T240-049:** Degradation only for one model version — version-local scope.
50. **T240-050:** Degradation only for one subgroup — subgroup-local scope.
51. **T240-051:** Degradation across all models sharing a data source — pipeline-wide candidate.
52. **T240-052:** One horizon fails while others remain stable — horizon-local map.
53. **T240-053:** Detector coverage absent for a critical slice — MONITORING_BLIND_SPOT.
54. **T240-054:** No alarm due to missing telemetry — not healthy status.
55. **T240-055:** Locality evidence sparse — LOCALITY_UNKNOWN.
56. **T240-056:** Regime changed but no mature outcome yet — WATCH/INDETERMINATE, not confirmed failure.

## E. Alternative causes and routing

57. **T240-057:** Input schema change explains error spike — route to pipeline owner.
58. **T240-058:** Measurement calibration changed — route measurement issue, not model retraining.
59. **T240-059:** Outcome label delay explains apparent drop — update maturity model.
60. **T240-060:** Execution deviates from forecast assumptions — route execution diagnosis.
61. **T240-061:** Population selection changed — preserve selection hypothesis.
62. **T240-062:** AL-270 reports coverage gap — attach open-world caveat.
63. **T240-063:** AL-272-37 emits change-point candidate — reuse, do not duplicate detector.
64. **T240-064:** AL-328 ensemble dependence changes — route to combination owner.
65. **T240-065:** AL-250 estimator calibration degrades — route transferability owner.
66. **T240-066:** Cause not identifiable — preserve alternative equivalence set.
67. **T240-067:** No receiving owner — UNROUTED_BLOCKER.
68. **T240-068:** Owner rejects diagnosis — preserve dissent and keep incident state bounded.

## F. Recovery, audit and resource governance

69. **T240-069:** Restriction recommendation created — verify no automatic action occurred.
70. **T240-070:** Model retraining proposed — require AL-129 gate and owner approval.
71. **T240-071:** Ensemble weight update proposed — require AL-328 owner workflow.
72. **T240-072:** Canonical World Model write attempted by AL-329 — reject.
73. **T240-073:** Recovery watch begins after approved change — require independent temporal cohort.
74. **T240-074:** Short-term metric rebound but tail risk remains — recovery not confirmed.
75. **T240-075:** Recurrent degradation after recovery — reopen linked incident.
76. **T240-076:** Monitoring schedule skips high-risk interval due to budget — record coverage gap and escalate.
77. **T240-077:** Frozen monitoring task replay — identical output digest under identical inputs/policy.
78. **T240-078:** Incident closure without owner receipt or unresolved alternatives — block closure.

## Acceptance criteria

- Monitoring obligations and scope are explicit and versioned.
- Outcome maturity, censoring, temporal alignment and revisions are handled correctly.
- Point error, calibration, coverage, distributional quality and input drift remain separate.
- Existing detectors are reused without duplicate ownership.
- Detector dependence and multiplicity are explicit.
- Alert grouping preserves original events and merge/split history.
- Locality and severity are bounded by evidence and operational impact.
- Monitoring blind spots are never reported as healthy.
- Alternative measurement/data/execution explanations remain first-class.
- Owner routing and acknowledgements are traceable.
- No autonomous retraining, model replacement, ensemble weight update or canonical memory write occurs.
- Recovery requires independent evidence and scope-specific approval.
- Replay and audit preserve policy and detector versions.

**Текущий результат:** NOT_RUN. Fixtures, implementation, unit/integration tests, benchmarks and independent validation have not been performed by this document.
