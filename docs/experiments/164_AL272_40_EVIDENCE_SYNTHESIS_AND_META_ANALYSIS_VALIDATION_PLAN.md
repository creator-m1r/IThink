# EXP-164 — AL-272-40 Evidence Synthesis and Meta-Analysis Validation Plan

**Parent:** AL-272-40  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-38, AL-272-39  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate evidence synthesis from question/search protocol through source identity, screening, extraction, comparability, study dependency, risk of bias, model selection, heterogeneity, missing evidence, certainty judgments, synthesis reporting and canonical knowledge routing.

## 2. Fixture families

- duplicate publications, preprints, corrections and multiple reports;
- overlapping cohorts, shared control groups and reused datasets;
- ambiguous study identity and incomplete cohort information;
- heterogeneous constructs, units, instruments and outcome timepoints;
- adjusted/unadjusted estimands and incompatible effect measures;
- extraction errors, unit conversion and transformation provenance;
- risk-of-bias domains and systematic-review process bias;
- common-effect, random-effects, multilevel and multivariate models;
- few-study heterogeneity uncertainty and prediction interval limits;
- subgroup/meta-regression ecological bias and multiplicity;
- leave-one-out, influence and risk-of-bias sensitivity analyses;
- missing studies, selective outcome reporting and funnel asymmetry;
- outcome-specific certainty judgments and double-counted concerns;
- conflicting findings and applicability mismatch;
- narrative-only and no-synthesis decisions;
- living review updates and immutable reproducibility packages.

## 3. Validation scenarios

### A. Review question and search coverage
1. Synthesis has immutable identity.
2. Review question specifies target claim.
3. Target population/system is explicit.
4. Outcome/construct is explicit.
5. Intended inference is explicit.
6. Eligibility criteria are versioned.
7. Search strategy records exact query.
8. Search date is recorded.
9. Search filters and restrictions are explicit.
10. Database/source coverage is listed.
11. Grey-literature search is represented where relevant.
12. Citation chasing is recorded.
13. Inaccessible source is not classified as nonexistent.
14. No-result is distinct from failed search.
15. Search update creates a new revision.
16. Search coverage limitations appear in final report.

### B. Identity and overlap
17. Publication record is distinct from report.
18. Report is distinct from study.
19. Study is distinct from cohort.
20. Cohort is distinct from dataset.
21. Preprint and journal version are linked.
22. Correction/retraction is linked to affected report.
23. One study with multiple reports is not counted multiple times.
24. Multiple studies in one report remain separable.
25. Shared participants are detected.
26. Shared controls are detected.
27. Shared test runs are detected.
28. Reused dataset is detected.
29. Secondary analysis links to parent dataset.
30. Independent replication is distinguished from reanalysis.
31. Uncertain identity is preserved as candidate relation.
32. Unknown overlap blocks naive independence assumption.
33. Overlap resolution records evidence and rationale.

### C. Screening and extraction
34. Inclusion decision binds protocol revision.
35. Exclusion decision has reason.
36. Screening decision cites source span.
37. Reviewer disagreement is preserved.
38. Adjudication has provenance.
39. Criteria amendment creates new protocol revision.
40. Outcome exposure at amendment is recorded.
41. Extracted value binds exact page/table/figure.
42. Raw extracted value is retained.
43. Normalized value is separate.
44. Unit conversion formula is retained.
45. Derived effect size binds source inputs.
46. Derived standard error/variance formula is retained.
47. Extraction correction preserves prior value.
48. Ambiguous value remains ambiguous.
49. Missing outcome is distinct from zero.
50. Extraction uncertainty is not discarded.

### D. Comparability and risk of bias
51. Construct equivalence is explicitly assessed.
52. Similar labels do not imply same construct.
53. Instrument/calibration differences are assessed.
54. Outcome direction is harmonized explicitly.
55. Population/context applicability is assessed.
56. Timepoint differences are considered.
57. Estimand compatibility is checked.
58. Adjusted and unadjusted estimates are not silently mixed.
59. Incompatible constructs block pooling.
60. Partial comparability leads to stratification proposal.
61. Narrative-only route is permitted.
62. Risk of bias is outcome/result-specific.
63. Confounding is assessed for observational studies.
64. Missing data/attrition is assessed.
65. Measurement bias is assessed.
66. Selective reporting is assessed.
67. Review-process bias is distinct from primary-study bias.
68. ROBIS-like domains assess review process.
69. No universal numeric bias score is fabricated.
70. Larger sample is not automatically lower risk of bias.

### E. Dependencies and synthesis eligibility
71. Shared control group is represented.
72. Multi-arm trial covariance is handled.
73. Repeated measures are not independent.
74. Multiple outcomes from same sample are not naively pooled.
75. Study-family dependence graph is complete or uncertainty declared.
76. Dependency uncertainty blocks naive pooling.
77. Synthesis eligibility has rationale.
78. No meta-analysis is selected when pooling would mislead.
79. Evidence map route is available.
80. Narrative synthesis route is available.
81. Synthesis model selection records assumptions.
82. Pooled estimate is bound to included study IDs.

### F. Effect measures and models
83. Effect measure matches estimand.
84. Outcome units are consistent or transformed.
85. Transformation retains variance/covariance.
86. Effect direction is consistent.
87. Common-effect assumptions are explicit.
88. Random-effects assumptions are explicit.
89. Multilevel dependence is represented.
90. Multivariate covariance is represented where needed.
91. Model choice is not based solely on Q-test.
92. Heterogeneity estimator is recorded.
93. Small-sample correction is recorded.
94. Convergence diagnostics are retained.
95. Model/software version is bound.
96. Random-effects mean is not called universal effect.
97. Between-study variance is reported when estimable.
98. Prediction interval is qualified by assumptions.
99. Few-study prediction interval instability is flagged.
100. Model does not hide incompatible estimands.

### G. Heterogeneity and moderator analyses
101. Clinical/domain heterogeneity is distinguished.
102. Methodological heterogeneity is distinguished.
103. Measurement heterogeneity is distinguished.
104. Statistical heterogeneity is distinguished.
105. I² is not used as universal pooling threshold.
106. Tau² uncertainty is acknowledged.
107. Directional disagreement is examined.
108. Extraction errors are checked for unexpected heterogeneity.
109. Prespecified subgroup is labelled.
110. Post-hoc subgroup is labelled exploratory.
111. Meta-regression study-level unit is explicit.
112. Ecological bias is considered.
113. Sparse study count limits inference.
114. Multiplicity is disclosed.
115. Moderator association is not called individual causal mechanism.
116. Unexplained heterogeneity remains unresolved.

### H. Sensitivity and missing evidence
117. Leave-one-out analysis is correctly labelled.
118. Influential study is identified.
119. Risk-of-bias sensitivity is performed where feasible.
120. Alternative model assumptions are tested.
121. Overlap uncertainty sensitivity is tested.
122. Extraction decision sensitivity is tested.
123. Missing studies are considered.
124. Selective outcome reporting is considered.
125. Grey literature coverage is reported.
126. Funnel plot applicability is assessed.
127. Funnel asymmetry is not equated with publication bias.
128. Too few studies blocks unjustified asymmetry test.
129. No funnel asymmetry does not prove no missing evidence.
130. Inaccessible evidence remains disclosed.

### I. Certainty, conflict and reporting
131. Certainty is assessed per outcome.
132. Certainty is scoped to target population/context.
133. Risk-of-bias domain is justified.
134. Inconsistency domain is justified.
135. Indirectness domain is justified.
136. Imprecision domain is justified.
137. Publication/dissemination bias domain is justified.
138. GRADE use is limited to appropriate context.
139. Non-health domain uses declared framework.
140. Overlapping concerns are not double-counted.
141. Certainty grade is not an opaque scalar source score.
142. Conflicting studies remain visible.
143. Majority vote does not resolve conflict.
144. Alternative explanations are preserved.
145. Directly applicable study is not automatically outweighed by many indirect studies.
146. Evidence quantity is distinct from certainty.
147. Narrative synthesis is balanced.
148. Supporting and contradicting evidence are both linked.
149. Claim package includes source lineage.
150. Claim scope and limitations are explicit.

### J. Integration, reproducibility and lifecycle
151. Evidence routes through AL-050.
152. Hypothesis updates route through AL-131.
153. World-model proposals route through AL-113.
154. Construct validity routes through AL-210.
155. Causal claims route through AL-272-38.
156. Uncertainty routes through AL-107.
157. No automatic fact promotion occurs.
158. No contradictory claim is deleted.
159. New evidence creates new synthesis revision.
160. Previous synthesis remains retrievable.
161. Reproducibility package binds search protocol.
162. Reproducibility package binds extraction ledger.
163. Reproducibility package binds code/dependencies.
164. Reproducibility package binds output and model specification.
165. Living review update preserves historical snapshot.
166. Next-study gap is explicit.
167. Next-study proposal routes through AL-272-39.
168. Resource proposal routes through AL-272-35.
169. Final report lists unresolved and inaccessible evidence.
170. CI is not invoked.

## 4. Acceptance criteria

- All 170 scenarios have deterministic fixtures and expected outcomes.
- Study/report/cohort/dataset identity is resolved or uncertainty is preserved.
- Dependent results cannot be naively counted as independent.
- Incompatible constructs/estimands cannot be pooled without explicit justified transformation.
- Bias, heterogeneity and certainty are assessed transparently.
- Missing and contradictory evidence remains visible.
- Synthesis is reproducible from exact search, extraction, model and software revisions.
- Canonical ownership is preserved.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 170 specified |
| Deterministic fixtures | NOT_STARTED |
| Source/study identity resolver | NOT_IMPLEMENTED |
| Cohort/data dependency graph | NOT_IMPLEMENTED |
| Extraction and comparability evaluator | NOT_IMPLEMENTED |
| Risk-of-bias integration | NOT_IMPLEMENTED |
| Synthesis/model selector | NOT_IMPLEMENTED |
| Heterogeneity and certainty evaluator | NOT_IMPLEMENTED |
| Reproducibility package | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Domain/statistical review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
