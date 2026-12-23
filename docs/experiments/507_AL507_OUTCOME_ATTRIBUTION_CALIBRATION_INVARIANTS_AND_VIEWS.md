# AL-507 — Инварианты и read-only evidence views

**Статус:** documentary L1; 120 invariants; 10 read-only views.  
**Связанный документ:** [AL-AR04-507](../architecture/00AR-04_AL-AR04-507_OUTCOME_ATTRIBUTION_CALIBRATION_EVIDENCE_CROSS_OWNER_CONTRACTS.md).

## 1. Прогнозы и исходы

1. A forecast is immutable after issue; corrections create revisions.
2. Every forecast binds one explicit target and outcome definition.
3. Every forecast declares scope, unit and evaluation horizon.
4. A forecast's issue time is not its outcome time.
5. Unknown required semantics make scoring NOT_COMPUTABLE.
6. A rewritten target cannot retroactively replace the issued target.
7. Only a compatible outcome can close a forecast.
8. No message is not a negative outcome without an explicit observation protocol.
9. Partial and censored outcomes remain distinct from failure.
10. One outcome closes multiple forecasts only through explicit bindings.
11. One forecast may have multiple outcomes only under a declared aggregation rule.
12. Confidence binds to a proposition or task, not a free-floating number.
13. EVC binds to a named computation and decision state.
14. Cost binds to a resource dimension and execution context.
15. Every record retains owner, version, provenance and temporal basis.

## 2. Качество измерения и атрибуция

16. Observed, inferred and adjudicated outcomes remain separate.
17. Measurement validity is assessed before model error is asserted.
18. Selection error and execution error remain distinct.
19. Execution error and model error remain distinct.
20. Evaluator error is not automatically system error.
21. Environment shift is not automatically random noise.
22. Delayed feedback preserves temporal credit uncertainty.
23. Multiple causes may coexist.
24. Attribution confidence cannot exceed evidence quality.
25. Unidentified attribution remains UNIDENTIFIED.
26. Temporal precedence does not prove causation.
27. Counterfactual outcomes are not fabricated observations.
28. Causal claims use AL-100/031 authority and assumptions.
29. A single success does not prove strategy causality.
30. A single failure does not prove strategy inferiority.

## 3. Типизированная калибровка

31. Calibration and accuracy are different dimensions.
32. Calibration and discrimination are different dimensions.
33. Resolution is not the same as sharpness.
34. A proper score is used only with compatible target semantics.
35. Brier score is not a universal score for all tasks.
36. Log score requires valid probability semantics.
37. Interval forecasts require coverage and width analysis.
38. Point forecasts require a scale-appropriate metric and baseline.
39. Confidence calibration remains separate from task accuracy.
40. EVC calibration remains separate from VOI and final utility.
41. Cost calibration is performed separately per resource dimension.
42. Task success does not prove competence acquisition.
43. Acquisition does not prove retention or transfer.
44. Aggregate improvement cannot hide critical subgroup regression.
45. Each target type retains its own score interpretation and acceptance threshold.

## 4. Cohort и статистическая достаточность

46. Every calibration cohort declares domain, task, horizon and population.
47. Every cohort declares evaluator and matching-policy versions.
48. Every metric reports sample size.
49. Uncertainty accompanies cohort estimates.
50. Sparse cohorts remain provisional or NOT_COMPUTABLE.
51. Repeated episodes are not assumed independent.
52. Shared sources are not counted as independent evidence.
53. Near-duplicates and dependent samples are grouped.
54. Missing outcomes are not counted as failures.
55. Censoring is represented in cohort denominators and summaries.
56. Selection mechanism and missingness are reported.
57. Baseline is fixed before inspecting outcomes.
58. Exclusion reasons are recorded.
59. A cohort snapshot is reproducible.
60. A cohort revision preserves the prior cohort snapshot and its metrics.

## 5. Независимость и evaluator

61. Training, calibration, validation and final test roles are declared in advance.
62. Adaptive holdout reuse is recorded as evaluation exposure.
63. An exposed holdout is not described as untouched.
64. Temporal/future leakage is prohibited.
65. Evaluator versions are immutable within a comparison.
66. Rubric changes create a new evaluator version.
67. Evaluator bias and criterion contamination are assessed.
68. Judge disagreement is preserved.
69. The target system cannot silently train on hidden evaluator labels.
70. A recalibration is tested on data not used to fit it.
71. Distribution shift triggers review, not automatic recalibration.
72. Data drift and concept drift are distinguished where possible.
73. Source dependence is traced through provenance.
74. Privacy, consent, licensing and retention constraints remain mandatory.
75. Evaluation result access is audited even when individual test examples remain unseen.

## 6. Обновление и authority

76. AL-507 emits evidence and proposals only.
77. AL-507 cannot promote a model, policy or memory change.
78. AL-105 owns operational confidence-calibration changes.
79. AL-045 owns strategy/EVC estimation and strategy experience.
80. AL-095 owns prediction-error decomposition and model-revision gate.
81. AL-034 owns model-update lifecycle and deployment/rollback.
82. AL-214 owns the canonical learning trajectory.
83. AL-032/427 own utility and preference changes.
84. AL-100/031 own causal identification.
85. No feedback directly changes weights, code, permissions or policy.
86. Every proposal names target owner and exact change surface.
87. Candidate artifacts are versioned separately from active artifacts.
88. Retention and regression checks include old critical capabilities.
89. Rollback target and invalidation propagation are explicit.
90. Missing provenance or approval blocks promotion.

## 7. Продольный контур и восстановление

91. Calibration is evaluated over a declared time window.
92. A regime change starts a new or segmented cohort.
93. Historical calibration remains available after recalibration.
94. A stale profile is not used outside its scope or validity.
95. Late outcomes create revisions without rewriting prior decisions.
96. Reopened episodes reference the original run and new trigger.
97. Checkpoint/resume preserves unresolved forecasts.
98. Owner revision invalidates incompatible dependent packets.
99. Task mix changes are separated from model improvement.
100. Policy changes and data shifts are separately logged.
101. UNKNOWN execution is never converted into confirmed failure.
102. Audit gaps remain visible.
103. Closure preserves unresolved questions and reopen conditions.
104. Outcome closure does not mean learning succeeded.
105. Every profile carries expiry and review triggers.

## 8. Аудит и ограничения утверждений

106. Every calibration claim is reconstructable from matched forecast-outcome pairs.
107. Every score names formula, unit, direction, baseline and aggregation.
108. Every interval states method and assumptions.
109. Every subgroup report states sample size and selection mechanism.
110. Forecast quality does not prove each individual prediction true.
111. Calibration does not establish causal understanding or consciousness.
112. Neuroscience analogy does not prove software equivalence.
113. Documentary conformance does not prove runtime performance.
114. Scenario plan remains NOT_STARTED until executed.
115. Missing evidence is never silently imputed as success.
116. Owner disagreement is preserved, not averaged away.
117. Metric optimization cannot replace human-relevant objectives.
118. No universal scalar combines epistemic, strategic and resource value.
119. All changes retain provenance, versions and rollback lineage.
120. Acceptance requires owner review and later independent empirical validation.

## 10 read-only evidence views

### EV507-V01 — Immutable forecast and issue context

**Поля:** forecast_id; forecast_revision; run_id; source_owner; owner_revision; target_type; target_ref; target_scope; unit; distribution_or_interval; probability; confidence; issue_time; horizon; outcome_definition; assumptions; strategy/model/tool versions; provenance_refs.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V02 — Execution episode and resource ledger

**Поля:** episode_id; run_id; forecast_refs; strategy_ref/version; model_artifact_ref; input/environment snapshots; resource_request; grants; actual_resource_ledger; start/end event refs; execution status; retries; partial effects; cancellation; checkpoints.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V03 — Outcome binding and qualification

**Поля:** outcome_id; target_ref; forecast_refs; observed_value; outcome_class; measurement_method; evaluator/version; event/ingestion/observation times; completeness; censoring; uncertainty; source refs; scope_match; adjudication; match_status.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V04 — Attribution assessment

**Поля:** attribution_id; episode_ref; outcome_ref; discrepancy_refs; candidate_causes; cause_class; temporal_order; evidence_for/against; confounders; selection mechanism; measurement quality; alternatives; identifiability; status; owner.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V05 — Calibration cohort manifest

**Поля:** cohort_id; target_type; domain; task class; horizon; population; evaluator version; match policy; included/excluded record refs; dependence groups; missingness; selection mechanism; exposure status; snapshot digest.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V06 — Type-specific calibration evidence

**Поля:** packet_id; target_owner; scoring_method; metric values; baseline; sample size; uncertainty intervals; calibration; discrimination; resolution; sharpness; subgroup slices; drift; known limitations; provenance.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V07 — Evaluation independence and exposure

**Поля:** dataset_role; dataset_version; split_policy; access_event; result_exposure; adaptive_selection_round; evaluator_version; duplicate/dependence refs; leakage finding; independence status; remediation.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V08 — Owner-specific change proposal

**Поля:** proposal_id; target_owner; target_profile; current/proposed versions; change surface; evidence packets; expected benefit; regression hypotheses; independent test; retention suite; rollback; approval; expiry.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V09 — Longitudinal calibration and drift

**Поля:** profile_ref; cohort_refs; time window; task-mix version; environment; hardware; model/policy version; drift signals; calibration trend; uncertainty; validity window; review trigger; owner decision.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.

### EV507-V10 — Closure and unresolved obligations

**Поля:** episode_id; forecasts matched/unmatched; outcomes pending/censored/disputed; attribution state; calibration packets; owner acknowledgements; proposals; approvals; rollback status; unresolved obligations; reopen triggers; closure status.

**Режим:** read-only projection over existing canonical records and provenance. No new canonical memory, evaluator, calibration store or update controller.