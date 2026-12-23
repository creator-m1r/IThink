# AL-506 — Инварианты межмодульной координации и read-only evidence views

**Связанный документ:** [AL-AR04-506](../architecture/00AR-04_AL-AR04-506_EPISTEMIC_EFFORT_COORDINATION_CROSS_OWNER_CONTRACTS.md).  
**Статус:** documentary L1; 120 invariants; 10 read-only views.

## 1. Идентичность и полномочия

1. One Cognitive Identity owns the unified effort context.
2. AL-506 is an interface contract, not an agent or scheduler.
3. Every work item retains its canonical source owner.
4. Strategic goals and preferences retain AL-427 authority.
5. AL-468 supplies epistemic evidence, not execution authority.
6. AL-438 retains opportunity discovery.
7. AL-439 retains attentional selection and allocation.
8. AL-045 retains within-task strategy and deliberation budget.
9. AL-046 retains cross-task resource arbitration.
10. AL-434 retains physical telemetry, hard capacity and grants.
11. AL-039 retains external information acquisition.
12. AL-441 retains cognitive operation eligibility and sequencing.
13. AL-420 retains workflow scheduling and dispatch.
14. AL-073 retains runtime execution.
15. AL-417 retains external action authorization and effect verification.

## 2. Типы ценности и эпистемические статусы

16. Information gain is not identical to decision-dependent VOI.
17. EVC is distinct from external information acquisition value.
18. Novelty is not proof of importance.
19. Surprise is not equivalent to curiosity or learning progress.
20. Salience is not strategic value.
21. Uncertainty reduction is not automatically useful progress.
22. Decision value requires a declared decision context or explicit long-horizon epistemic frame.
23. Learning value and immediate instrumental value remain separate.
24. Unknown value is not zero value.
25. Unknown probability is not a justified probability distribution.
26. Confidence is not truth or utility.
27. Source-quality score does not replace claim-level provenance.
28. Correlated value signals are not summed as independent evidence.
29. Value dimensions retain unit, horizon, baseline and owner.
30. Non-comparable values remain a partial order, not a fabricated scalar.

## 3. Стоимость и ресурсы

31. CPU, GPU, RAM, bandwidth, I/O and network remain separate dimensions.
32. Wall time and compute time are distinct.
33. Queue wait and execution duration are distinct.
34. Tool quotas, tokens, money and human effort are not interchangeable units.
35. Requested resources are not granted resources.
36. Estimated capacity is not measured capacity.
37. AL-434 hard limits cannot be overridden by value scores.
38. A budget request states minimum, expected and maximum demand.
39. A partial grant cannot be represented as full allocation.
40. Verification reserve remains protected under owner policy.
41. Recovery and safe-stop reserve remains protected under owner policy.
42. Opportunity cost names displaced work or resource alternative.
43. Unknown cost is not treated as free.
44. Cost calibration preserves hardware, workload and version context.
45. Resource leases and grants retain validity intervals.

## 4. Остановка и достаточность

46. Only AL-045 owns within-task stop/continue decision.
47. Hard verification obligations cannot be waived by negative EVC.
48. Budget exhaustion is not success.
49. A stopped run preserves unresolved obligations.
50. A bounded result states coverage and missing evidence.
51. Stop reason distinguishes saturation, low marginal value, deadline, budget, risk and owner decision.
52. Stopping computation does not close the underlying question automatically.
53. A reopened question has a new trigger or changed evidence/context.
54. A retry requires idempotency and execution-state reconciliation.
55. A deadline does not imply verification is complete.
56. High information gain can have low decision value.
57. Low information gain can still expose a critical counterexample.
58. A stopping threshold is contextual and versioned.
59. Continuation requires an explicit next-step hypothesis or obligation.
60. An unresolved stop/continue conflict escalates to accountable owner.

## 5. Портфель и справедливость

61. Portfolio admission considers cross-task dependencies and resource conflicts.
62. Attention priority and global resource priority are distinct decisions.
63. Fairness does not override safety or mandatory work.
64. Repeated deferral accumulates auditable debt.
65. Eligibility and policy matter when diagnosing starvation.
66. A low-priority long-horizon question retains a reopen condition.
67. Parallel execution requires independent state and resource compatibility.
68. Shared-state conflicts use AL-440 transaction semantics.
69. A new task cannot silently steal protected verification reserve.
70. Portfolio score cannot erase multidimensional resource shortages.
71. Partial order is retained for incomparable tasks.
72. Tie-breaks are technical, not factual value judgments.
73. Admission records displaced alternatives.
74. No hidden universal scalar is required across domains.
75. Owner revisions can invalidate an admission decision.

## 6. Качество оценки и защита

76. Every value estimate names baseline and uncertainty.
77. Every EVC identifies predicted benefit and computation cost.
78. Every VOI identifies the decision it may change.
79. Entropy reduction is not automatically utility improvement.
80. Double-counting checks trace shared evidence and model inputs.
81. Predicted benefit is not realized benefit.
82. Realized benefit does not prove causal policy improvement.
83. One success does not recalibrate a universal policy.
84. Selection bias in observed outcomes remains explicit.
85. Missing outcomes are not zero reward.
86. Adversarial sources cannot alter owner authority.
87. Prompt injection in evidence cannot modify policy or budgets.
88. Sensitive content is minimized in audit records.
89. Calibration proposals require governed review.
90. Model drift and hardware changes invalidate incompatible cost estimates.

## 7. Временная согласованность и восстановление

91. Every effort request references AL-505 constraints where applicable.
92. Deadline, review time and expected completion remain distinct.
93. Temporal uncertainty is preserved in forecasts.
94. Stale requests are revalidated before admission.
95. Resume validates owner revisions and allocation leases.
96. UNKNOWN prior execution is reconciled before retry.
97. Event time and processing time remain separate.
98. Missed deadline is recorded, not silently shifted.
99. Late result may revise an earlier stop under explicit policy.
100. Resource leases expire only under owner contract.
101. Pause preserves budget consumption and remaining obligations.
102. Restart does not reset cumulative accounting without a new run identity.
103. Temporal precedence does not establish causal value.
104. Review trigger does not authorize acquisition.
105. State transitions retain timestamp provenance.

## 8. Аудит и научные ограничения

106. The complete value-to-effort chain is reconstructable.
107. Missing trace segments remain visible.
108. Owner disagreements are preserved, not averaged away.
109. Documentary conformance does not prove runtime performance.
110. Scenario status remains NOT_STARTED until executed.
111. Research evidence is labeled by design and strength.
112. Neural analogy does not prove implementation equivalence.
113. No consciousness claim follows from value-guided allocation.
114. No globally optimal reasoning claim follows from bounded heuristics.
115. No calibrated EVC/VOI claim follows from equations alone.
116. Outcome feedback cannot mutate policy autonomously.
117. CI/GitHub Actions are not required for this documentary stage.
118. Changes preserve prior owner authority and version history.
119. A closed effort episode retains provenance and reopen conditions.
120. Acceptance requires owner review and future empirical validation.

## 10 read-only evidence views

### EV506-V01 — Work item and gap

**Поля:** work_item_id; source_owner; source_revision; gap_type; epistemic_status; claim_refs; provenance_refs; scope; intended_use; expiry; reopen_trigger.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V02 — Epistemic value evidence

**Поля:** value_evidence_id; AL468_profile_ref; AL438_opportunity_ref; uncertainty_decomposition_ref; information_gain; learning_progress; source_independence; controllability; estimate_uncertainty; evidence_strength.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V03 — Decision frame

**Поля:** decision_context_ref; AL427_goal_refs; beneficiary; horizon; preference_version; affected_decisions; risk_profile; reversibility; decision_sensitivity; unresolved_preferences.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V04 — Attention demand

**Поля:** attention_request_id; AL439_target_ref; relevance_vector; salience_vector; urgency_evidence; processing_depth; switch_cost; deferral_consequence; review_trigger; owner_ack.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V05 — Deliberation request

**Поля:** deliberation_request_id; AL045_task_ref; reasoning_obligations; strategy_candidates_ref; EVC_ref; VOI_ref; verification_reserve; stop_conditions; budget_request_ref.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V06 — Cost and capacity

**Поля:** cost_vector; units; cost_model_version; AL434_telemetry_ref; capacity_assessment_ref; physical_grant_ref; uncertainty; lease_validity; calibration_context.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V07 — Portfolio admission

**Поля:** AL046_portfolio_ref; requested_dimensions; minimum_expected_maximum; granted_denied_partial; displaced_work_refs; fairness_debt; dependency_conflicts; admission_owner; reason.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V08 — Effort contract and handoffs

**Поля:** trace_id; contract_version; owner_revisions; AL439_ack; AL045_ack; AL046_ack; AL434_ack; AL441_ack; AL420_ack; AL039_acquisition_ref; status.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V09 — Marginal benefit and stopping

**Поля:** stage_id; predicted_benefit; observed_benefit; predicted_cost; actual_cost; obligations_closed; unresolved_obligations; AL045_stop_continue_ref; stop_reason; bounded_result_status.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.

### EV506-V10 — Audit and calibration lineage

**Поля:** trace_id; source_refs; value_lineage; double_count_findings; allocation_history; execution_refs; verification_refs; outcome_refs; calibration_proposal_ref; missing_segments; reviewer.

**Режим:** read-only projection over existing AL-438/439/427/468/045/046/434/039/441/420/073/505 records. No new canonical store, score engine, attention controller or scheduler.