# AL-484 — Attention allocation invariants and read-only views

**Связанный документ:** [AL-AR04-484](../architecture/00AR-04_AL-AR04-484_NEUROSCIENCE_ERROR_ATTENTION_RESOURCE_ALLOCATION.md).

## 113 invariants
1. Active goal has an explicit identity and provenance.
2. Goal priority is not inferred solely from recency.
3. Goal relevance is assessed against the active task context.
4. A detected error is not automatically the highest-priority demand.
5. Salience and task relevance remain separate dimensions.
6. Urgency and importance remain separate dimensions.
7. Severity and probability are not collapsed without preserving inputs.
8. Irreversibility is represented explicitly.
9. Time sensitivity requires an evidence-based deadline or window.
10. Propagation risk is distinguished from immediate local impact.
11. Uncertainty is not treated as low severity.
12. Evidence quality influences confidence, not the existence of an error.
13. Missing evidence is not silently interpreted as absence of risk.
14. Competing demands are compared on a common declared basis.
15. Incomparable dimensions remain visible rather than hidden in one score.
16. Priority scores retain component values and provenance.
17. Priority is revisable when context changes.
18. Priority inversion is detectable.
19. Critical safety conditions override ordinary productivity preferences.
20. Action authorization remains exclusively with AL-417.
21. Attention capture does not establish importance.
22. Bottom-up salience does not automatically override top-down goals.
23. Top-down focus does not suppress credible emergency signals.
24. Selection history can bias current priority and must be inspectable.
25. Repeated exposure does not by itself increase objective importance.
26. Novelty does not automatically mean danger.
27. Familiarity does not guarantee safety.
28. Observed errors in others are assessed for relevance to the current goal.
29. Socially observed errors are not assumed equivalent to self-generated errors.
30. The system records whether a demand is self-, tool-, environment- or other-originated.
31. Task focus is protected while switching remains possible.
32. Switching requires an explicit trigger and reason.
33. Switching cost is included in allocation decisions.
34. Repeated rapid switching is detected as a potential control failure.
35. A switch does not erase the suspended task state.
36. Suspension preserves the active goal, subgoal, assumptions and pending evidence.
37. Resumption verifies context freshness before continuation.
38. Resumption does not assume the environment remained unchanged.
39. A stale instruction is not resumed blindly.
40. Interruption recovery restores the correct point, not merely the last textual position.
41. Working-memory capacity is finite and load is represented.
42. The active context does not silently grow without bound.
43. Critical constraints remain accessible during interruption.
44. Deferred items retain owner, reason, urgency and review condition.
45. Deferral is not equivalent to resolution.
46. Every deferred critical item has a revisit condition.
47. Expired deferrals trigger reassessment.
48. Resource exhaustion is detected before silent quality collapse.
49. Allocation can reduce optional work when resources are constrained.
50. No task receives infinite attention by default.
51. Attention allocation and executive control remain owned by AL-246/439/441.
52. Working-memory state remains owned by AL-440.
53. Error classification and correction remain owned by AL-483.
54. Prediction-error processing remains owned by AL-247 and AL-095/100.
55. Curiosity and information seeking remain owned by AL-468.
56. Anomaly detection remains with AL-438 and its existing owners.
57. Goal-directed planning remains with AL-466 and existing planning owners.
58. Learning trajectories remain owned by AL-214.
59. Memory retrieval and consolidation remain owned by AL-074/023/177/178/245.
60. The World Model remains uniquely owned by AL-423.
61. Semantic integration remains owned by AL-436.
62. Abstraction remains owned by AL-437.
63. Confidence and metacognition remain owned by AL-435/470.
64. Agency and action authorship remain owned by AL-471.
65. Sensorimotor representation remains owned by AL-472.
66. Temporal event representation remains owned by AL-474/449.
67. Associative retrieval remains owned by AL-475.
68. Insight and restructuring remain owned by AL-476.
69. Scientific reasoning remains owned by AL-477.
70. Experimental reasoning remains owned by AL-478.
71. Evidence accumulation and belief revision remain owned by AL-479.
72. Scientific memory integration remains owned by AL-480.
73. Continual learning remains owned by AL-481.
74. Procedural skill learning remains owned by AL-482.
75. No second attention system is introduced.
76. No second executive controller is introduced.
77. No second task scheduler or priority ledger is introduced.
78. No second working-memory store is introduced.
79. No new goal manager is introduced.
80. No new interruption manager is introduced.
81. Priority decisions are explainable from their input factors.
82. Allocation records retain timestamps and context.
83. Allocation decisions can be audited after the fact.
84. The system distinguishes a proposed switch from an authorized real-world action.
85. Tools do not silently acquire authority through attention selection.
86. A human instruction is not assumed to be safe merely because it is salient.
87. External feedback is weighted by provenance and reliability.
88. Independent sources are not assumed independent without checking.
89. Conflicting demands remain represented until adjudicated.
90. A high-confidence estimate can still be wrong.
91. One successful prioritization does not establish general validity.
92. No universal fixed priority formula is presumed.
93. Weights are context-dependent and evidence-backed.
94. The same priority score can have different consequences in different contexts.
95. The cost of delay is considered alongside cost of interruption.
96. The cost of missing a critical error is represented explicitly.
97. The cost of unnecessary switching is represented explicitly.
98. Attention is allocated to verification as well as action.
99. A proposed correction is not executed by the attention allocator.
100. The allocator cannot bypass AL-417 or AL-028/420.
101. Unresolved high-impact conflict triggers escalation.
102. Uncertain safety-critical state triggers a stop or review path.
103. The active goal is restored after an interruption when still valid.
104. If the goal is obsolete, it is not resumed merely to preserve continuity.
105. A context change triggers priority recalculation.
106. A new emergency can preempt a lower-priority task.
107. Preemption preserves enough state for safe resumption.
108. Repeated interruptions are analyzed as a pattern, not isolated events.
109. Resource budgets include cognitive, temporal and computational constraints.
110. Hardware throttling remains under AL-434.
111. Neural correlates are not treated as direct software instructions.
112. Structural validation is not scientific validation.
113. No CI or GitHub Actions run is required or permitted by this task.

## 10 read-only evidence views
### EV484-V01 — Active goal and task-set snapshot

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V02 — Competing demand register

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V03 — Priority factor breakdown

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V04 — Salience versus goal relevance

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V05 — Switching and interruption history

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V06 — Deferred-work register

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V07 — Working-memory load view

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V08 — Attention allocation audit

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V09 — Escalation and safety view

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

### EV484-V10 — Canonical owner boundary map

Read-only; отображение не меняет приоритеты, цели, память, разрешения или execution state.

## Structural acceptance
- 40 algorithm IDs AL484.01–AL484.40.
- 113 numbered invariants.
- 10 views EV484-V01–V10.
- 96 scenarios T397-001–T397-096, 8 × 12, all NOT_STARTED.
- No parallel attention, scheduler, priority, executive, working-memory or goal owner.
