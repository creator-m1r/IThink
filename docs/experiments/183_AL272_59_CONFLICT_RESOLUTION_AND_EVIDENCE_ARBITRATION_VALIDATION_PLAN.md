# EXP-183 — AL-272-59 Conflict Resolution and Evidence Arbitration Validation Plan

**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Objective

Validate conflict intake, semantic comparability, provenance dependency analysis, evidence quality decomposition, argument graphs, paraconsistent query behavior, minimal revision, human governance, abstention, resource limits and reproducible audit. The suite is synthetic/offline until separately approved.

## 2. Fixture contract

Each fixture must include immutable claim/evidence IDs and versions; original wording and normalized proposition; entity, temporal, population and operating scope; units/frames; epistemic status; provenance/dependency graph; argument nodes/edges; domain policy and version; uncertainty components; access permissions; resource budget; expected conflict class; expected admissible evidence and rationale; expected result/abstention; expected canonical-owner/human route; and full audit oracle.

## 3. Scenario suite

320 individually specified scenarios:

### A. Identity and scope (1–32)
1. **No conflict when claims differ only in wording** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
2. **Direct polarity contradiction** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
3. **Entity identity ambiguity** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
4. **Different entity instances** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
5. **Temporal intervals disjoint** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
6. **Temporal intervals overlap partially** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
7. **Different operating contexts** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
8. **Different populations** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
9. **Different quantifiers** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
10. **Different units** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
11. **Different coordinate frames** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
12. **Different measurement constructs** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
13. **Missing comparison scope** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
14. **Unknown claim version** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
15. **Stale evidence reference** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
16. **Inaccessible evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
17. **Duplicate claim IDs** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
18. **Conflicting same-version claims** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
19. **Hypothesis versus observation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
20. **Fact versus assumption** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
21. **Model output versus measurement** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
22. **Causal versus correlational proposition** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
23. **Universal versus existential claim** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
24. **Boundary condition mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
25. **Precision/rounding disagreement** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
26. **Missingness mistaken for negative evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
27. **Out-of-domain evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
28. **Scope normalization retains original wording** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
29. **Ambiguous proposition abstains** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
30. **Contradiction taxonomy versioned** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
31. **Claim owner mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
32. **Cross-task isolation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### B. Provenance and dependence (33–64)
33. **Independent original datasets** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
34. **Two reports same dataset** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
35. **Shared control group** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
36. **Overlapping cohorts** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
37. **Copied report lineage** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
38. **Shared instrument calibration** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
39. **Shared preprocessing pipeline** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
40. **Common upstream source** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
41. **Unknown dependency** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
42. **Dependency graph cycle** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
43. **Missing parent lineage** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
44. **Provenance correction** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
45. **Source version change** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
46. **Evidence retraction** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
47. **Evidence supersession** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
48. **Derived evidence with parents** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
49. **Evidence without origin** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
50. **Multiple URLs one source** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
51. **Different authors same source** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
52. **Shared model training data** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
53. **Repeated measurement same subject** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
54. **Dependent expert testimony** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
55. **Independent replication** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
56. **Partial source overlap** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
57. **Dependency only suspected** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
58. **Dependency disproven with evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
59. **Lineage hash mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
60. **Incomplete lineage blocks weighting** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
61. **Dependency graph rebuild** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
62. **Historical lineage snapshot** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
63. **Cross-competency shared source** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
64. **Source identity collision** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### C. Evidence quality and uncertainty (65–96)
65. **Method fit high** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
66. **Method fit poor** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
67. **Construct validity mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
68. **Calibration expired** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
69. **Calibration traceable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
70. **Sampling bias risk** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
71. **Population coverage mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
72. **Small sample uncertainty** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
73. **Measurement resolution insufficient** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
74. **Random error** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
75. **Systematic error** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
76. **Model uncertainty** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
77. **Identification uncertainty** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
78. **Temporal drift** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
79. **Missing uncertainty metadata** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
80. **Conflicting confidence intervals** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
81. **Non-comparable estimands** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
82. **Outcome switching concern** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
83. **Selective reporting concern** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
84. **Replication failure** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
85. **Reproducibility unavailable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
86. **Proof with invalid premise** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
87. **Proof rule mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
88. **Simulation presented as proof** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
89. **Measurement presented as causal evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
90. **Uncertainty component unknown** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
91. **Sensitivity analysis changes conclusion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
92. **Robust conclusion across assumptions** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
93. **Evidence quality dimensions remain separate** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
94. **Threshold policy absent** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
95. **Threshold policy inapplicable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
96. **Quality evaluator version change** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### D. Argument graph and logic (97–128)
97. **Valid support chain** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
98. **Unsupported premise** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
99. **Circular argument** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
100. **Invalid inference rule** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
101. **Equivocation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
102. **Hidden assumption** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
103. **Undercutting defeater** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
104. **Rebuttal targets conclusion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
105. **Exception qualifies rule** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
106. **Argument graph disconnected** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
107. **Argument graph cycle** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
108. **Contradictory premises** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
109. **Paraconsistent query both true and false** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
110. **Neither-supported-nor-refuted state** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
111. **No explosion from contradiction** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
112. **Classical inference consistency gate** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
113. **Open-world unknown** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
114. **Closed-world explicit negation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
115. **Quantifier scope conflict** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
116. **Modal scope conflict** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
117. **Temporal operator mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
118. **Rule version mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
119. **Argument provenance edge missing** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
120. **Alternative argument branch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
121. **Argument graph deterministic rebuild** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
122. **Defeater invalidates only scoped inference** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
123. **Support strength not truth** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
124. **Attack relation not source deletion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
125. **Proof artifact missing** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
126. **Counterexample found** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
127. **Counterexample scope limited** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
128. **Logical status audit** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### E. Measurement and model conflicts (129–160)
129. **Different instruments** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
130. **Same instrument recalibrated** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
131. **Unit conversion exact** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
132. **Unit conversion uncertain** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
133. **Reference frame transform valid** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
134. **Reference frame unavailable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
135. **Sampling frequency mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
136. **Filtering pipeline mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
137. **Sensor saturation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
138. **Measurement drift** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
139. **Outlier policy disagreement** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
140. **Model structure differs** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
141. **Parameter values differ** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
142. **Boundary conditions differ** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
143. **Initial conditions differ** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
144. **Training data overlap** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
145. **Validation leakage** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
146. **Model applicability mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
147. **Numerical instability** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
148. **Solver tolerance difference** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
149. **Discretization difference** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
150. **Model discrepancy** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
151. **Competing models fit same data** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
152. **Holdout separates models** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
153. **Sensitivity reverses ranking** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
154. **Parameter non-identifiability** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
155. **Measurement model conflict** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
156. **Uncertainty propagation mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
157. **Versioned model comparison** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
158. **Unknown model assumptions** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
159. **Model update invalidates result** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
160. **No model winner justified** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### F. Causal and explanatory reasoning (161–192)
161. **Correlation mislabeled causation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
162. **Confounding alternative** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
163. **Selection bias alternative** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
164. **Collider bias** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
165. **Reverse causality** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
166. **Mediation disagreement** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
167. **Moderation disagreement** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
168. **Intervention target differs** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
169. **Counterfactual baseline differs** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
170. **Identification assumptions differ** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
171. **Instrument validity disputed** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
172. **Causal graph edge uncertain** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
173. **Mechanistic evidence supports one branch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
174. **Mechanism inconsistent with observation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
175. **Competing causal mechanisms** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
176. **Discriminating intervention proposal** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
177. **Intervention unsafe and blocked** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
178. **No intervention authority** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
179. **Transportability failure** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
180. **Environment invariance unsupported** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
181. **Temporal precedence absent** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
182. **Common cause unobserved** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
183. **Causal effect estimands differ** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
184. **Sensitivity to unmeasured confounding** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
185. **Alternative explains same data** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
186. **Prediction differs across hypotheses** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
187. **Mechanism test inconclusive** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
188. **Causal model version mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
189. **Abstain on non-identifiability** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
190. **Preserve causal alternatives** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
191. **No automatic hypothesis promotion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
192. **Causal resolution audit** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### G. Arbitration and revision (193–224)
193. **Retain both unresolved claims** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
194. **Separate claims by time** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
195. **Separate claims by context** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
196. **Qualify one claim** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
197. **Request more evidence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
198. **Route to canonical owner** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
199. **Human adjudication required** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
200. **Policy missing abstention** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
201. **Policy expired abstention** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
202. **Minimal projection revision** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
203. **No source record deletion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
204. **New evidence changes derived view** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
205. **Revision changes only scoped claim** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
206. **Alternative revisions preserved** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
207. **Evidence snapshot hash mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
208. **Human approval exact hash** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
209. **Approval expired** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
210. **Approval scope mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
211. **Policy version changed** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
212. **No self-approval** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
213. **No majority vote** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
214. **No source popularity vote** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
215. **No confidence-only selection** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
216. **No urgency-based truth change** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
217. **Consensus required but absent** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
218. **Consensus present but evidence weak** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
219. **Decision rule transparent** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
220. **Decision reason missing** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
221. **Unresolved branches remain queryable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
222. **Resolution status distinct from truth** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
223. **Owner rejects proposal** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
224. **Owner accepts proposal** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### H. Adversarial and governance (225–256)
225. **Prompt injection in evidence text** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
226. **Evidence attempts to alter policy** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
227. **Source asserts false authority** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
228. **Competency attempts self-promotion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
229. **Unauthorized evidence access** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
230. **Purpose mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
231. **Sensitive evidence redaction** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
232. **Redaction preserves lineage** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
233. **Cross-project leak denied** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
234. **Task boundary enforced** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
235. **Untrusted external URL content** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
236. **Maliciously duplicated reports** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
237. **Forged timestamp** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
238. **Forged provenance hash** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
239. **Tampered evidence payload** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
240. **Revoked permission** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
241. **Approval replay attack** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
242. **Conflicting human approvals** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
243. **Human disagreement unresolved** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
244. **Safety-critical conflict escalation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
245. **Machine action blocked** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
246. **External tool call blocked** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
247. **Policy bypass attempt** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
248. **Hidden instruction ignored** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
249. **Audit access denied** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
250. **Retention policy conflict** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
251. **Deletion routed to owner** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
252. **No covert monitoring** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
253. **No external side effect** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
254. **Security event audit** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
255. **Governance failure abstention** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
256. **Recovery after compromised source** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### I. Resource and lifecycle (257–288)
257. **CPU budget exhaustion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
258. **Memory budget exhaustion** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
259. **Deadline expiry** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
260. **Evidence-fetch budget exhausted** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
261. **Iteration budget exhausted** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
262. **Graph size limit** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
263. **Large dependency graph** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
264. **Partial evidence retrieval** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
265. **Checkpoint and resume** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
266. **Resume after policy change** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
267. **Cancel arbitration** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
268. **Concurrent arbitration same case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
269. **Duplicate run ID** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
270. **Stale cache invalidation** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
271. **Cache version mismatch** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
272. **Database unavailable** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
273. **Disk full** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
274. **Transaction rollback** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
275. **Partial write recovery** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
276. **Deterministic replay** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
277. **Replay read-only** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
278. **Missing evidence during replay** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
279. **Schema migration** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
280. **Incompatible migration** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
281. **Resource estimate inaccurate** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
282. **Fairness across conflict queues** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
283. **High priority scheduling** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
284. **Starvation prevention** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
285. **No progress cycle** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
286. **Conflict recurrence** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
287. **Resolution reopening** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
288. **Closure monitoring** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

### J. Audit, explanation and regression (289–320)
289. **Complete decision trace** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
290. **Admitted evidence reasons** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
291. **Excluded evidence reasons** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
292. **Independence rationale** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
293. **Uncertainty profile** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
294. **Alternative explanations list** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
295. **Discriminating test plan** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
296. **Canonical owner route** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
297. **Human approval record** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
298. **Policy version record** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
299. **Evidence snapshot hash** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
300. **Claim version hash** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
301. **Argument graph export** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
302. **Portable conflict package** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
303. **Reproducible deterministic seed** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
304. **Historical decision preserved** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
305. **Regression case retrieved** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
306. **Inapplicable precedent rejected** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
307. **New evidence reopens case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
308. **Source correction reopens case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
309. **Scope change reopens case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
310. **Method defect reopens case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
311. **Policy revision reopens case** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
312. **Resolution not erased** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
313. **Metrics distinguish resolution from truth** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
314. **Metrics distinguish confidence from quality** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
315. **Metrics distinguish independent from separate** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
316. **Metrics distinguish support from proof** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
317. **Explanation omits no material uncertainty** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
318. **Audit tampering detected** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
319. **Export redaction manifest** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.
320. **Release claim evidence bounded** — fixture: deterministic synthetic claims/evidence with controlled provenance and scope; oracle: expected conflict class, admitted evidence, status, disposition and immutable trace.

## 4. Acceptance criteria

- Scope mismatch is not mislabeled as direct contradiction.
- Source dependency is modeled from lineage, not URL or author count.
- Evidence quality and uncertainty dimensions remain separate.
- Argument graph supports rebuttal and undercutting without deleting source records.
- Contradictions do not cause logical explosion.
- Revision is minimal, scoped, immutable in history and canonical-owner governed.
- Abstention is explicit when policy, provenance or comparison prerequisites are missing.
- Human approval is exact-snapshot and policy-version bound.
- Replay is deterministic and read-only.
- No tool invocation, external action, machine movement or autonomous canonical mutation occurs.

## 5. Execution status

| Component | Status |
|---|---|
| Conflict intake / identity | NOT_IMPLEMENTED |
| Proposition normalizer | NOT_IMPLEMENTED |
| Comparability evaluator | NOT_IMPLEMENTED |
| Provenance dependency graph | NOT_IMPLEMENTED |
| Argument graph | NOT_IMPLEMENTED |
| Evidence evaluator | NOT_IMPLEMENTED |
| Paraconsistent query evaluator | NOT_IMPLEMENTED |
| Revision proposal engine | NOT_IMPLEMENTED |
| Human adjudication router | NOT_IMPLEMENTED |
| Resolution ledger | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
