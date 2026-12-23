# AL-AR04-507 — Инварианты, read-only проекции и контракты проверки

**Пакет:** AL-AR04-507. **Статус:** L1; все проверки ниже — проектные, NOT_STARTED.  
**Владельцы:** AL-507 — калибровочные evidence; AL-310 — общий learning lifecycle; AL-045 — EVC/VOI и stop/continue; AL-046 — ресурсный портфель; AL-434 — физическая ёмкость; AL-050 — provenance.

## 120 архитектурных инвариантов

### A. Forecast identity, semantics and immutability
1. Every forecast has a globally unique immutable identifier.
2. Forecast identity includes run, task, operation, skill and trace references.
3. Every target has a versioned operational definition.
4. Every quantitative target declares units and scale.
5. Every event target declares its event predicate and observation horizon.
6. Every forecast records the owner and model/rule revision that produced it.
7. Forecast timestamp precedes the operation whose outcome it predicts.
8. Forecasts are append-only; corrections create linked superseding records.
9. A forecast cannot be rewritten after its outcome becomes known.
10. Missing forecast fields remain UNKNOWN, not silently defaulted.

### B. Probability, confidence and calibration semantics
11. Confidence is not automatically an event probability.
12. Probability forecasts identify mutually exclusive/exhaustive outcomes where required.
13. Probability distributions satisfy their declared normalization constraints.
14. Intervals declare nominal coverage and construction method.
15. Calibration is distinct from single-case accuracy.
16. Calibration is distinct from discrimination/resolution.
17. Calibration is distinct from confidence magnitude.
18. Calibration is distinct from decision utility.
19. Calibration claims are scoped to a defined population and time window.
20. No universal calibration claim follows from a single task or outcome.

### C. Target-specific metrics and uncertainty
21. Metric selection is fixed before confirmatory evaluation.
22. Proper scoring rules are applied only to compatible probabilistic targets.
23. Brier/log scores retain their event definition and outcome coding.
24. ECE is never the sole acceptance metric.
25. Reliability diagrams expose bin counts and uncertainty.
26. Continuous forecasts use metrics appropriate to their scale and loss.
27. Interval evaluation reports coverage and width together.
28. Tail-risk errors are not hidden by average error.
29. Calibration metrics include sample-size limitations.
30. Uncertainty intervals accompany aggregate estimates where estimable.

### D. Outcome verification and missingness
31. Outcome identity links to the forecast without altering it.
32. Outcome verification level is explicit.
33. Self-reported completion is not automatically independent verification.
34. Missing outcome is not zero reward.
35. Censored outcome is not a completed observation.
36. Partial execution is not silently treated as full completion.
37. Measurement failure is distinct from task failure.
38. Conflicting evaluator outcomes remain separately represented.
39. Delayed observations preserve event time and processing time.
40. Unverified outcomes cannot support confirmed calibration claims.

### E. Cohort integrity, selection and dependence
41. Cohort definition is explicit and reproducible.
42. Excluded cases are counted and justified.
43. Selection mechanism is recorded where known.
44. Survivorship bias is explicitly assessed.
45. Repeated tasks are not presumed independent.
46. Shared source/model dependencies are retained.
47. Effective sample size is not equated with raw row count.
48. Train/evaluation/holdout separation is explicit.
49. Benchmark contamination and leakage are assessed.
50. Exploratory reuse is not presented as confirmatory evidence.

### F. Resource and computation cost
51. Resource dimensions retain separate units.
52. CPU time and wall-clock time remain distinct.
53. Queue delay and execution duration remain distinct.
54. RAM peak and cumulative allocation remain distinct.
55. GPU, energy, money and human effort are not silently scalarized.
56. Cost model revision is recorded.
57. Hardware/runtime context is attached to resource observations.
58. Partial grants remain partial in calibration records.
59. Unknown cost is not treated as zero cost.
60. Cost-model drift can invalidate applicability without changing historical forecasts.

### G. Causal diagnosis and uncertainty
61. Forecast residual does not prove a causal mechanism.
62. Multiple discrepancy hypotheses may coexist.
63. Measurement error is distinguished from model error.
64. Execution variance is distinguished from forecast bias.
65. Context mismatch is not silently pooled with in-scope cases.
66. Irreducible uncertainty remains an admissible explanation.
67. Causal claims require an adequate identification strategy.
68. Evaluator uncertainty is recorded.
69. Contradictory evidence is preserved.
70. Unknown cause remains UNKNOWN rather than forced classification.

### H. Applicability, drift and abstention
71. Every calibration package declares an applicability envelope.
72. Out-of-envelope use is blocked or explicitly qualified.
73. Distribution drift is a diagnostic signal, not an update command.
74. Hardware changes trigger resource applicability review.
75. Model revision changes trigger calibration lineage review.
76. Small samples cannot justify broad claims.
77. Low-quality measurement blocks scoring.
78. Abstention is a valid system outcome.
79. Calibration degradation can narrow scope rather than force retraining.
80. Reopening conditions are explicit for deferred evaluation.

### I. Anti-gaming and objective integrity
81. Primary targets are preregistered before evaluation.
82. Proxy metrics cannot replace the declared objective.
83. Speed alone cannot define reasoning quality.
84. Lower cost alone cannot define successful reasoning.
85. Confidence inflation cannot count as learning progress.
86. Constant predictions cannot pass without discrimination/utility review.
87. Negative and inconvenient cases remain in the audit.
88. Metric changes require versioned rationale.
89. Self-generated evidence is not independent confirmation.
90. Safety and mandatory verification cannot be traded for score gains.

### J. Learning governance and ownership
91. AL-507 emits evidence, not production policy changes.
92. AL-310 owns the general learning lifecycle and governance.
93. AL-045 retains EVC/VOI and stop/continue ownership.
94. AL-046 retains global resource allocation.
95. AL-434 retains physical capacity and telemetry authority.
96. AL-050 retains provenance authority.
97. Learning proposals identify current and proposed revisions.
98. Approval authority is explicit and scoped.
99. Holdout and rollback plans are required for material changes.
100. Rejected proposals remain in history with reasons.

### K. Temporal, identity and recovery integrity
101. Forecast horizon is immutable after prediction.
102. Event-time and processing-time remain distinct.
103. Resumed operations retain cumulative cost lineage.
104. Interrupted runs are not silently relabeled complete.
105. Duplicate outcome events are idempotently recognized.
106. Owner revision changes trigger compatibility checks.
107. Stale forecasts are not used outside expiry without revalidation.
108. Run identity is distinct from task identity.
109. Replay does not recreate external effects.
110. Recovery preserves unresolved obligations.

### L. Audit and maturity claims
111. Every metric can be traced to forecasts and outcomes.
112. Every cohort can be reconstructed from versioned inclusion rules.
113. Every report lists missing and excluded records.
114. Read-only projections do not become canonical stores.
115. Structural completeness does not prove runtime correctness.
116. Scenario existence does not mean scenario execution.
117. No CI/GitHub Actions run is implied by documentation changes.
118. No empirical improvement is claimed without registered comparison.
119. No consciousness or human-equivalence claim follows from calibration.
120. L1 status remains until implementation and independent validation are evidenced.

## 10 read-only projections

### EV507-V01 — Forecast registry projection
Fields: forecast_id; run_id; task_id; operation_id; skill_id; target_id; forecast_kind; owner_revision; model_revision; timestamp; expiry; immutable_hash. Source: canonical forecast records under AL-050 provenance. Read-only; no second registry.

### EV507-V02 — Target semantics and cohort
Fields: target_id; target_definition_version; event_predicate; units; population_scope; horizon; cohort_rule_ref; inclusion/exclusion_rules; decision_frame_ref. Read-only projection over target/decision records.

### EV507-V03 — Forecast/outcome pairing
Fields: forecast_id; outcome_id; pairing_status; semantic_compatibility; temporal_compatibility; verification_level; missingness; censoring; provenance_refs. No pairing by fuzzy similarity without an explicit resolution record.

### EV507-V04 — Probability calibration
Fields: target_id; cohort_id; sample_count; Brier; log_score; calibration_intercept; calibration_slope; reliability_bins; uncertainty_intervals; discrimination; sharpness. Metrics nullable when assumptions/data are insufficient.

### EV507-V05 — Continuous and interval calibration
Fields: target_id; units; MAE; RMSE; quantile_loss; interval_coverage; interval_width; tail_error; baseline_ref; uncertainty. Read-only.

### EV507-V06 — Resource forecast calibration
Fields: resource_dimension; unit; forecast_distribution; observed_telemetry; absolute_error; signed_bias; quantile_error; hardware_revision; load_context; cost_model_revision. No cross-dimension scalar.

### EV507-V07 — Discrepancy diagnosis
Fields: residual_ref; candidate_causes; supporting_evidence; contradicting_evidence; identifiability_status; AL130_diagnostic_ref; measurement_quality; reviewer_status. No automatic causal assignment.

### EV507-V08 — Applicability and drift
Fields: model_revision; task_class; environment; cohort_window; drift_signals; applicability_envelope; out_of_scope_count; abstention_rate; reopen_trigger. Drift does not mutate models.

### EV507-V09 — Anti-gaming and holdout audit
Fields: preregistration_ref; primary_metric; proxy_metrics; holdout_ref; leakage_audit; selection_bias_audit; duplicate_dependency_audit; negative_cases; metric_revision_history; reviewer. Read-only.

### EV507-V10 — AL-310 learning handoff
Fields: evidence_package_id; forecast_refs; outcome_refs; calibration_eval_ref; discrepancy_hypotheses; applicability; proposed_change_ref; AL310_receipt; governance_state; rollback_ref. AL-310 remains owner of learning lifecycle.

## Acceptance and evidence rules

- All ten views are projections over canonical owners; no duplicate forecast, outcome, learner or policy store is introduced.
- A view with insufficient data must expose UNKNOWN/NOT_EVALUABLE, not fabricate zero.
- Every aggregation must preserve cohort definition, dependence assumptions and provenance.
- Reports are reproducible from immutable source references and versioned metric definitions.
