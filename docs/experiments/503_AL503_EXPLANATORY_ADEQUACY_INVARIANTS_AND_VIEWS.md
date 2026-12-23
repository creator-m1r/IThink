# AL-503 — Инварианты диагностики объяснительной достаточности и read-only views

**Связанный документ:** [AL-AR04-503](../architecture/00AR-04_AL-AR04-503_EXPLANATORY_ADEQUACY_GAP_DIAGNOSIS.md).  
**Статус:** documentary L1; 120 инвариантов; 10 read-only evidence views.

## 1. Контекст и обязательства

1. No theory is assessed without an explicit explanatory request.
2. The request identifies its intended purpose and audience.
3. Every explanandum is distinct from its explanans.
4. The original explanandum wording remains traceable.
5. A complex explanandum may be decomposed without losing its parent identity.
6. Explanatory obligations are justified by the request or a named reviewer.
7. Obligations are versioned and immutable within an assessment snapshot.
8. No obligation is silently inferred from a theory's prestige.
9. Disciplinary norms retain their source and provenance.
10. Different audiences may require different explanatory depth.
11. A request may require multiple explanation types.
12. Description is not automatically explanation.
13. Prediction is not automatically explanation.
14. A theory is not judged incomplete outside its declared task.
15. No universal completeness threshold is assumed.

## 2. Типы объяснения и релевантность

16. Explanation type is explicit for each obligation.
17. Statistical explanation is distinct from causal explanation.
18. Mathematical derivation is distinct from mechanism identification.
19. Functional explanation is distinct from etiological explanation.
20. Constitutive explanation is distinct from etiological explanation.
21. Model representation is distinct from the mechanism itself.
22. A mechanism sketch is not labeled complete without a task-specific criterion.
23. A correlation or proxy is not a causal mechanism.
24. An indicator-based forecast is not a causal explanation.
25. Explanans components must be relevant to the explanandum.
26. Redescription does not count as an explanation of occurrence.
27. Explanatory norms may differ across disciplines.
28. Incompatible norms remain separately assessed.
29. Explanatory depth is multidimensional.
30. No single score can hide a critical explanatory gap.

## 3. Уровни, масштаб и условия

31. The explanandum and explanans levels are recorded.
32. Cross-level explanations require explicit bridge relations.
33. A list of levels is not a cross-level explanation.
34. Temporal scale is explicit when relevant.
35. Spatial scale and system boundary are explicit when relevant.
36. Initial conditions are distinguished from boundary conditions.
37. Scope conditions remain attached to every assessment.
38. Population and regime limits are preserved.
39. A local explanation is not generalized without evidence.
40. A missing temporal transition is recorded as a distinct gap.
41. Constitutive organization is not inferred from input-output behavior alone.
42. Idealizations are recorded with their intended purpose.
43. An idealization is not a defect when irrelevant to the request.
44. An idealization becomes a gap when it removes a necessary explanans.
45. A model's abstraction level is not mistaken for reality's ontology.

## 4. Предпосылки и логическая структура

46. Every explanans has traceable claim/model/mechanism references.
47. Auxiliary assumptions remain explicit.
48. A bridge assumption is not silently treated as a fact.
49. Circular explanation is recorded as a diagnostic issue.
50. An explanandum is not reused as its own unexplained cause.
51. Cause and effect direction is preserved.
52. Necessary and sufficient conditions are not conflated.
53. A formal derivation is delegated to the inference owner.
54. Logical consistency does not establish empirical adequacy.
55. A valid prediction does not uniquely establish explanation.
56. A missing proof is distinct from a missing empirical mechanism.
57. Unresolved premises remain visible.
58. Alternative diagnoses may coexist.
59. A contradiction is not erased by renaming terms.
60. Every assessment states its rationale.

## 5. Данные и неопределённость

61. Absence of evidence is distinct from evidence of absence.
62. Missing data is distinct from a missing explanatory component.
63. Measurement uncertainty is distinct from theoretical incompleteness.
64. A proxy is not identical to the target construct by default.
65. Unidentified mechanisms remain unidentified.
66. Underdetermination is preserved when multiple explanans fit.
67. A theory is not rejected by one unexplained residual automatically.
68. Prediction error is delegated to AL-095.
69. Anomaly detection and replication are delegated to AL-137/106.
70. Causal identification is delegated to causal owners.
71. Evidence dependence and provenance are preserved.
72. Unknown is distinct from false.
73. Disputed is distinct from not covered.
74. Uncertainty is attached to each gap diagnosis.
75. No diagnosis promotes its own epistemic status.

## 6. Классификация пробелов

76. Missing explanans is distinct from missing evidence.
77. Descriptive-only coverage is distinct from prediction-only coverage.
78. Prediction without mechanism is not mislabeled as causal explanation.
79. A black-box component is recorded only relative to the request.
80. A missing bridge relation is distinct from a missing component.
81. A missing level is distinct from a missing temporal step.
82. Scope mismatch is distinct from contradiction.
83. Missing boundary condition is distinct from unknown initial state.
84. Measurement gap is distinct from theory gap.
85. Auxiliary uncertainty is distinct from core-theory failure.
86. Explanatory norm mismatch is not automatically theory failure.
87. Circularity is not repaired by a fluent narrative.
88. Explanatory overreach is recorded separately from underreach.
89. Partial coverage preserves the explained portion.
90. A gap's severity is relative to the declared task.

## 7. Версии и оценка покрытия

91. Coverage statuses are COVERED, PARTIAL, NOT_COVERED, DISPUTED, UNKNOWN or NOT_APPLICABLE.
92. Every status is supported by references and rationale.
93. Coverage is assessed per obligation, not only per theory.
94. Coverage is stratified by explanation type.
95. Coverage is stratified by level and scope.
96. A complete profile may still contain non-critical gaps.
97. Critical gaps cannot be compensated by unrelated successes.
98. Theory revisions create new assessment versions.
99. Prior assessments remain reproducible.
100. A changed request creates a new assessment context.
101. No single completeness percentage replaces detailed diagnostics.
102. Reviewer disagreement is preserved.
103. The criteria used for assessment are visible.
104. A missing assessment is not treated as full coverage.
105. No automated profile certifies a theory as true.

## 8. Архитектурное владение и безопасность

106. AL-503 does not generate hypotheses or theories.
107. AL-503 does not run anomaly detection.
108. AL-503 does not select or execute experiments.
109. AL-503 does not own theory competition.
110. AL-503 does not create a theory or gap database.
111. AL-501 remains the owner of source-local reconstruction.
112. AL-502 remains the owner of cross-source synthesis.
113. AL-137 remains the owner of scientific discovery and theory revision.
114. AL-106 remains the owner of open-ended inquiry governance.
115. AL-095 remains the owner of prediction-error decomposition.
116. AL-031/193/494 remain owners of causal/mechanistic reasoning.
117. AL-442 remains the owner of formal inference.
118. AL-245/030 remain owners of provenance.
119. AL-423 remains the sole World Model.
120. No diagnostic package mutates canonical knowledge or runtime state.

## 10 read-only evidence views

### EV503-V01 — Контекст запроса и explananda

**Поля:** request_ref; request_version; theory_candidate_ref; discipline; audience; purpose; explananda_refs; declared_scope; explanatory_norm_refs; reviewer_refs.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V02 — Реестр explanatory obligations

**Поля:** obligation_ref; explanandum_ref; question; explanation_types; required_levels; scales; boundary_conditions; measurement_requirements; criticality; rationale.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V03 — Матрица explanandum–explanans

**Поля:** explanandum_ref; explanans_refs; claim_refs; model_refs; mechanism_refs; derivation_refs; evidence_refs; relation_type; coverage_status; rationale.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V04 — Тип объяснения и explanatory norms

**Поля:** obligation_ref; requested_explanation_types; discipline_norms; causal/statistical/mathematical/mechanistic/function/historical/model distinctions; norm_source; disagreements.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V05 — Глубина, уровни и границы

**Поля:** coverage_ref; depth_dimensions; organization_levels; temporal_scale; spatial_scale; scope; initial_conditions; boundary_conditions; idealizations; abstraction_notes.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V06 — Предпосылки и логическая трасса

**Поля:** explanans_refs; auxiliary_assumptions; bridge_assumptions; formal_dependencies; circularity_flags; directionality_checks; inference_owner_refs; unresolved_premises.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V07 — Диагностика пробелов

**Поля:** gap_ref; obligation_ref; gap_type; cause; severity_for_request; affected_claims; missing_components; alternative_diagnoses; uncertainty; evidence_needed.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V08 — Данные, измерения и underdetermination

**Поля:** measurement_refs; proxy_refs; missing_data; evidence_gaps; identification_status; competing_explanans; dependence_map; provenance_gaps; confidence_limits.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V09 — Профиль покрытия и версии

**Поля:** theory_version; request_snapshot; covered; partial; not_covered; disputed; unknown; not_applicable; critical_gaps; revision_lineage; reviewer_decisions.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.

### EV503-V10 — Маршрутизация и аудит

**Поля:** gap_ref; owner_handoff; AL137/106 inquiry refs; causal owner refs; semantic/formal owner refs; evidence refs; diagnostic_trace; stop_reason; audit_version.

**Режим:** read-only projection over existing AL-137/106/095/031/193/494/501/502 and provenance records. No new canonical store.