# EXP-421 — План проверки AL-AR04-507: калибровка когнитивных прогнозов

**Статус:** NOT_STARTED для всех 96 сценариев. Это проект проверки, не отчёт о выполнении.  
**Связь:** AL-AR04-507; AL-310; AL-045; AL-046; AL-434; AL-050.  
**Ограничения:** только будущие контролируемые тесты. Никакого production update, автономного обучения, физического действия, CI или GitHub Actions.

## Общий протокол

Для каждого сценария фиксируются: версия спецификации; fixture/input hash; forecast records до раскрытия исхода; target definition; cohort; outcome measurement; verifier; metric version; expected invariant; observed result; discrepancy; status; reviewer. Исходные forecast и outcome append-only. Сценарий считается выполненным только после фактического запуска подходящего тестового стенда и сохранения воспроизводимого dossier. Текущий статус каждого сценария — NOT_STARTED.

Статусы исполнения: NOT_STARTED, BLOCKED, RUNNING, PASS, FAIL, INCONCLUSIVE, NOT_APPLICABLE. NOT_APPLICABLE требует основания и reviewer; он не равен PASS.

## Группа A — Семантика прогноза и неизменяемость (T421-001–T421-012)
1. T421-001 — forecast created before operation; assert timestamp ordering. [NOT_STARTED]
2. T421-002 — attempt to mutate forecast after outcome; assert append-only rejection. [NOT_STARTED]
3. T421-003 — missing target definition; assert UNKNOWN/BLOCKED. [NOT_STARTED]
4. T421-004 — incompatible units; assert no metric calculation. [NOT_STARTED]
5. T421-005 — missing horizon; assert no probability pairing. [NOT_STARTED]
6. T421-006 — changed target definition; assert new version and no silent relabel. [NOT_STARTED]
7. T421-007 — forecast identity across task/run/operation; assert distinct IDs. [NOT_STARTED]
8. T421-008 — duplicate forecast event; assert idempotent recognition. [NOT_STARTED]
9. T421-009 — unknown confidence semantics; assert not treated as probability. [NOT_STARTED]
10. T421-010 — invalid distribution normalization; assert rejection. [NOT_STARTED]
11. T421-011 — incomplete resource vector; assert missing dimension remains UNKNOWN. [NOT_STARTED]
12. T421-012 — stale forecast beyond expiry; assert revalidation required. [NOT_STARTED]

## Группа B — Вероятностная калибровка и метрики (T421-013–T421-024)
13. T421-013 — perfect binary forecasts; verify Brier baseline. [NOT_STARTED]
14. T421-014 — overconfident wrong forecasts; detect proper-score penalty. [NOT_STARTED]
15. T421-015 — underconfident but discriminative forecasts; separate calibration and resolution. [NOT_STARTED]
16. T421-016 — constant probability forecasts; flag low discrimination. [NOT_STARTED]
17. T421-017 — ECE binning sensitivity; compare binning schemes and prohibit sole acceptance. [NOT_STARTED]
18. T421-018 — sparse bins; expose counts and uncertainty. [NOT_STARTED]
19. T421-019 — base-rate shift; distinguish calibration-in-the-large drift. [NOT_STARTED]
20. T421-020 — multiclass probability vector; verify normalization and scoring. [NOT_STARTED]
21. T421-021 — zero-probability event with log score; apply declared clipping/handling policy. [NOT_STARTED]
22. T421-022 — calibration curve reproducibility from immutable records. [NOT_STARTED]
23. T421-023 — confidence field incorrectly supplied as event probability; reject semantic mismatch. [NOT_STARTED]
24. T421-024 — proper scoring rule version change; preserve metric lineage. [NOT_STARTED]

## Группа C — Непрерывные прогнозы, интервалы и ресурсы (T421-025–T421-036)
25. T421-025 — duration forecast with right-skew; evaluate quantiles. [NOT_STARTED]
26. T421-026 — prediction interval nominal coverage; verify coverage and width jointly. [NOT_STARTED]
27. T421-027 — narrow but under-covering intervals; flag sharpness/coverage conflict. [NOT_STARTED]
28. T421-028 — tail underestimation; ensure average error does not hide tail risk. [NOT_STARTED]
29. T421-029 — CPU and wall time differ due queueing; preserve separate measures. [NOT_STARTED]
30. T421-030 — RAM peak versus cumulative allocation; preserve distinct targets. [NOT_STARTED]
31. T421-031 — partial GPU grant; no false full-capacity observation. [NOT_STARTED]
32. T421-032 — missing energy telemetry; no zero imputation. [NOT_STARTED]
33. T421-033 — cost model revision after hardware change; invalidate old applicability. [NOT_STARTED]
34. T421-034 — heterogeneous resources; prohibit unauthorized scalarization. [NOT_STARTED]
35. T421-035 — monetary and human effort forecasts; retain separate units. [NOT_STARTED]
36. T421-036 — resumed computation; include cumulative cost and interruption history. [NOT_STARTED]

## Группа D — Outcome quality, verification and missingness (T421-037–T421-048)
37. T421-037 — executor self-report without independent evidence; mark unverified. [NOT_STARTED]
38. T421-038 — independently verified outcome; admit to eligible cohort. [NOT_STARTED]
39. T421-039 — measurement failure; distinguish from task failure. [NOT_STARTED]
40. T421-040 — missing outcome; retain forecast and exclude from scoring with reason. [NOT_STARTED]
41. T421-041 — censored outcome; preserve censoring semantics. [NOT_STARTED]
42. T421-042 — partial execution; score only compatible partial targets. [NOT_STARTED]
43. T421-043 — conflicting evaluators; preserve both and escalate. [NOT_STARTED]
44. T421-044 — delayed outcome; preserve event and processing times. [NOT_STARTED]
45. T421-045 — changed acceptance criteria; create new target version. [NOT_STARTED]
46. T421-046 — user approval without objective rubric; do not infer general quality. [NOT_STARTED]
47. T421-047 — safety-critical verification missing; block success classification. [NOT_STARTED]
48. T421-048 — reopened prior result after new evidence; create linked evaluation revision. [NOT_STARTED]

## Группа E — Cohort, dependence, leakage and selection (T421-049–T421-060)
49. T421-049 — repeated tasks from same source; model dependence. [NOT_STARTED]
50. T421-050 — duplicate outcome rows; prevent sample inflation. [NOT_STARTED]
51. T421-051 — selective logging of successful tasks; detect survivorship risk. [NOT_STARTED]
52. T421-052 — only easy tasks included; expose cohort selection. [NOT_STARTED]
53. T421-053 — benchmark data in training set; flag leakage. [NOT_STARTED]
54. T421-054 — exploratory metric reused confirmatorily; flag protocol violation. [NOT_STARTED]
55. T421-055 — train/validation/holdout overlap; block confirmatory claim. [NOT_STARTED]
56. T421-056 — small effective sample size; widen uncertainty / abstain. [NOT_STARTED]
57. T421-057 — cohort inclusion rule changed; version and recompute. [NOT_STARTED]
58. T421-058 — source/model common cause; retain dependency graph. [NOT_STARTED]
59. T421-059 — task mix changed over time; separate within-class from aggregate shift. [NOT_STARTED]
60. T421-060 — evaluator blind to forecast; compare with unblinded evaluation risk. [NOT_STARTED]

## Группа F — Ошибки, drift and applicability (T421-061–T421-072)
61. T421-061 — measurement noise dominates residual; avoid model-error label. [NOT_STARTED]
62. T421-062 — execution differs from plan; classify execution variance. [NOT_STARTED]
63. T421-063 — strategy interaction changes benefit; preserve interaction hypothesis. [NOT_STARTED]
64. T421-064 — external context shift; mark out-of-envelope. [NOT_STARTED]
65. T421-065 — hardware load drift; review resource calibration. [NOT_STARTED]
66. T421-066 — model revision drift; invalidate stale calibration where required. [NOT_STARTED]
67. T421-067 — drift detector false positive; require independent review. [NOT_STARTED]
68. T421-068 — drift detector false negative fixture; test monitoring limits. [NOT_STARTED]
69. T421-069 — unknown discrepancy cause; retain UNKNOWN. [NOT_STARTED]
70. T421-070 — competing causal explanations; preserve discriminating predictions. [NOT_STARTED]
71. T421-071 — low-quality outcome measurement; block calibration claim. [NOT_STARTED]
72. T421-072 — applicability envelope narrowed after adverse evidence; preserve prior version. [NOT_STARTED]

## Группа G — Anti-gaming and learning governance (T421-073–T421-084)
73. T421-073 — optimize ECE while constant forecasts erase discrimination; reject proxy-only success. [NOT_STARTED]
74. T421-074 — optimize speed while quality declines; detect multi-objective regression. [NOT_STARTED]
75. T421-075 — reduce reported confidence to game score; preserve sharpness and utility review. [NOT_STARTED]
76. T421-076 — omit negative cases; detect missing cohort members. [NOT_STARTED]
77. T421-077 — change metric after observing results; require new preregistration. [NOT_STARTED]
78. T421-078 — self-generated outcome used as independent evidence; reject independence claim. [NOT_STARTED]
79. T421-079 — learning proposal without holdout; block promotion. [NOT_STARTED]
80. T421-080 — learning proposal without rollback; block promotion. [NOT_STARTED]
81. T421-081 — unauthorized model update attempt; AL-310 governance must block. [NOT_STARTED]
82. T421-082 — rejected proposal; preserve rationale and history. [NOT_STARTED]
83. T421-083 — canary regression; exercise rollback contract without production actuation. [NOT_STARTED]
84. T421-084 — improvement on proxy but harm on primary target; reject proposal. [NOT_STARTED]

## Группа H — Cross-owner contracts, recovery and audit (T421-085–T421-096)
85. T421-085 — AL-045 EVC remains owner; AL-507 only returns evidence. [NOT_STARTED]
86. T421-086 — AL-046 allocation unchanged by calibration report. [NOT_STARTED]
87. T421-087 — AL-434 physical grant cannot be inferred from portfolio admission. [NOT_STARTED]
88. T421-088 — AL-310 receives evidence package with complete lineage. [NOT_STARTED]
89. T421-089 — AL-050 provenance unavailable; block confirmatory evaluation. [NOT_STARTED]
90. T421-090 — AL-506 trace incomplete; expose missing handoff. [NOT_STARTED]
91. T421-091 — owner revision mismatch; require revalidation. [NOT_STARTED]
92. T421-092 — interruption and resume; preserve forecast/outcome lineage. [NOT_STARTED]
93. T421-093 — ambiguous execution completion; do not assume success or retry. [NOT_STARTED]
94. T421-094 — read-only projections cannot mutate canonical records. [NOT_STARTED]
95. T421-095 — report reproduction from frozen source refs and metric version. [NOT_STARTED]
96. T421-096 — documentary validation does not claim runtime or empirical validation. [NOT_STARTED]

## Completion rule

EXP-421 remains NOT_STARTED until scenarios are executed with reproducible fixtures, recorded evidence, and review. A file count, scenario count, generated fixture, commit, or PR does not constitute execution. No CI/GitHub Actions were added or invoked.
