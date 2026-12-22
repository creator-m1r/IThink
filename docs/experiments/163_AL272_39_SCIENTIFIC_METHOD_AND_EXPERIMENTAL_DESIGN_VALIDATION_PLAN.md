# EXP-163 — AL-272-39 Scientific Method and Experimental Design Validation Plan

**Parent:** AL-272-39  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-30, AL-272-34–38  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate the inquiry lifecycle from knowledge-gap intake through question formulation, hypothesis portfolios, discriminating predictions, design selection, randomization, sample-size justification, measurement, preregistration, analysis, result classification, replication, evidence synthesis and governed knowledge-update proposals.

## 2. Fixture families

- descriptive, explanatory, predictive, causal and mechanistic questions;
- underdetermined and non-testable hypotheses;
- competing mechanisms with shared and discriminating predictions;
- randomized, blocked, factorial, crossover and cluster designs;
- observational and quasi-experimental studies;
- multiple sampling/assignment/analysis units;
- power, precision and sample-size sensitivity fixtures;
- measurement error, calibration drift and construct-validity cases;
- preregistration, amendment and outcome-exposure histories;
- confirmatory/exploratory analysis separation;
- sequential/adaptive designs and stopping boundaries;
- missingness, attrition, multiplicity and outlier handling;
- null, equivalence, adverse, inconclusive and failed-protocol outcomes;
- computational reproduction and independent replication;
- overlapping samples and heterogeneous evidence synthesis;
- authority-blocked, simulation-only and approved study plans.

## 3. Validation scenarios

### A. Inquiry intake and research question
1. Inquiry receives immutable identity.
2. Knowledge gap has exact proposition.
3. Evidence retrieval precedes new experiment proposal.
4. Source evidence provenance is retained.
5. Decision relevance is recorded.
6. Empirical answerability is assessed.
7. Source retrieval is selected when sufficient.
8. Formal proof route is distinguished from experiment.
9. Simulation route is distinguished from real-world test.
10. Research question defines target phenomenon.
11. Research question defines intended inference.
12. Target population/system is explicit.
13. Comparison condition is explicit where applicable.
14. Time horizon is explicit.
15. Scope and applicability are explicit.
16. Causal question routes to AL-272-38.
17. Descriptive question is not forced into intervention design.
18. Unanswerable question is marked with reason.

### B. Hypothesis portfolio and predictions
19. Hypothesis has immutable identity.
20. Competing hypotheses are preserved.
21. Null/baseline model is included where meaningful.
22. Hypothesis has operational variables.
23. Hypothesis has declared assumptions.
24. Measurement-error alternative is considered.
25. Confounding/selection alternative is considered where relevant.
26. Each hypothesis has derived predictions.
27. Disconfirming outcomes are explicit.
28. Shared predictions are marked non-discriminating.
29. Discriminating observations are identified.
30. Prediction uncertainty is retained.
31. Hypothesis accommodating all outcomes is flagged.
32. Underdetermined inquiry is not falsely marked testable.
33. New hypothesis after outcome inspection is labelled exploratory/post-hoc.
34. Hypothesis lifecycle routes to AL-131.

### C. Design, units and sampling
35. Design family matches question.
36. Design choice includes rationale.
37. Rejected design alternatives are recorded.
38. Target population is distinct from sample.
39. Sampling frame is explicit.
40. Sampling unit is identified.
41. Experimental unit is identified.
42. Assignment unit is identified.
43. Observational unit is identified.
44. Analysis unit is identified.
45. Random sampling is distinguished from random assignment.
46. Cluster assignment is represented.
47. Nested/repeated observations are represented.
48. Interference between units is considered.
49. Inclusion/exclusion criteria are explicit.
50. Attrition and missingness are considered.
51. Generalization target matches sampling design.
52. Observational design is not labelled randomized.

### D. Randomization, blocking and blinding
53. Randomization algorithm is recorded.
54. Random seed is retained where applicable.
55. Allocation sequence is reproducible.
56. Allocation concealment is specified where relevant.
57. Blocking factor is justified.
58. Blocking is reflected in analysis.
59. Stratification variables are prespecified.
60. Counterbalancing is used where order effects matter.
61. Blinding roles are specified.
62. Unblinding event is timestamped.
63. Infeasible blinding is disclosed.
64. Randomization is not claimed to eliminate all bias.
65. Assignment deviations are preserved.
66. Treatment adherence is distinct from assignment.

### E. Sample size, power and precision
67. Sample-size objective is explicit.
68. Smallest effect of interest has rationale.
69. Effect-size source is recorded.
70. Variance assumption is recorded.
71. Power target is declared when used.
72. Type-I error target is declared when used.
73. Confidence-interval precision objective is declared when used.
74. Multiplicity is reflected in planning.
75. Cluster design effect is considered.
76. Multiple random factors are represented where relevant.
77. Repeated-measure correlation is considered.
78. Attrition inflation is justified.
79. Sample-size sensitivity is shown.
80. Infeasible target is reported without silent threshold lowering.
81. Post-hoc observed effect is not naively used for original power claim.
82. Bayesian assurance is distinguished from frequentist power.

### F. Measurement and pilot
83. Instrument identity/version is recorded.
84. Calibration method is recorded.
85. Calibration validity interval is checked.
86. Resolution and detection limits are explicit.
87. Measurement uncertainty is retained.
88. Time synchronization is checked where relevant.
89. Sensor failure is distinguished from scientific null.
90. Construct validity routes to AL-210.
91. Operational definition is reproducible.
92. Pilot objective is explicit.
93. Pilot is not silently treated as confirmatory.
94. Pilot-driven design changes are documented.
95. Data pipeline is checked before confirmatory collection.

### G. Preregistration and amendments
96. Protocol has immutable identity.
97. Protocol is timestamped.
98. Protocol hash binds exact content.
99. Primary outcome is declared.
100. Secondary outcomes are declared.
101. Hypotheses are frozen.
102. Inclusion/exclusion criteria are frozen.
103. Sample-size rationale is frozen.
104. Stopping rule is frozen.
105. Analysis model is frozen.
106. Multiplicity plan is frozen.
107. Missing-data handling is frozen.
108. Outlier handling is frozen.
109. Subgroup/interaction plan is frozen.
110. Decision criteria are frozen.
111. Amendment creates new revision.
112. Amendment preserves previous protocol.
113. Amendment reason is recorded.
114. Outcome-data exposure is recorded.
115. Exploratory amendment is not misrepresented as preregistered.
116. Preregistration is not treated as proof of design validity.

### H. Confirmatory analysis and adaptive designs
117. Analysis has explicit classification.
118. Confirmatory analysis binds preregistration revision.
119. Exploratory analysis is labelled.
120. Post-hoc analysis is labelled.
121. Confirmatory criteria cannot silently change.
122. Sequential interim schedule is prespecified.
123. Adaptive decision rules are prespecified.
124. Stopping boundaries are prespecified.
125. Safety stop is distinct from efficacy stop.
126. Unplanned repeated peeking is flagged.
127. Multiplicity is controlled or disclosed.
128. Missing-data method is declared.
129. Outlier handling matches plan or deviation is recorded.
130. Model diagnostics are performed.
131. Clustering/repeated measures are handled appropriately.
132. Effect estimate is reported.
133. Uncertainty interval is reported.
134. P-value is not sole result representation.

### I. Result classification and failure analysis
135. Positive result is scoped to target conditions.
136. Contradictory result is retained.
137. Non-significant result is not called proof of no effect.
138. Equivalence requires prespecified margin.
139. Low precision is classified as inconclusive.
140. Measurement failure is distinct from null result.
141. Protocol failure is distinct from hypothesis refutation.
142. Analysis failure is distinguished.
143. Heterogeneous effect is preserved.
144. Adverse outcome is retained.
145. Deviations are disclosed.
146. Alternative explanations are evaluated.
147. Result is not generalized beyond applicability.
148. Hypothesis status routes through AL-131.

### J. Replication, reproducibility and synthesis
149. Computational reproducibility is tested separately.
150. Environment/dependency manifest is retained.
151. Raw-data transformation lineage is retained.
152. Replication question is explicit.
153. Direct replication is distinguished from conceptual replication.
154. Independent replication status is assessed.
155. Context differences are recorded.
156. Replication failure is not automatically attributed to original hypothesis.
157. Replication success is not universal proof.
158. Sample overlap across studies is detected.
159. Construct comparability is checked before meta-analysis.
160. Heterogeneity is reported.
161. Publication/selective-reporting bias is considered.
162. Incompatible estimates are not pooled without justification.
163. Null/negative studies remain included in evidence synthesis.

### K. Safety, authority and governance
164. Simulation-only plan is labelled.
165. Physical experiment requires qualified authority.
166. Human-participant study requires applicable ethics/legal approval.
167. Consent requirements are checked where relevant.
168. Industrial hazard assessment is present.
169. Stop and rollback conditions are specified.
170. Missing authority blocks execution.
171. Proposal does not grant execution permission.
172. No autonomous actuation occurs.
173. Resource allocation routes through AL-272-35.
174. Planning routes through AL-272-34.
175. Causal identification routes through AL-272-38.
176. Canonical knowledge update is proposal only.
177. Evidence lineage routes through AL-050.
178. No parallel hypothesis/evidence registry is created.
179. CI is not invoked.
180. Final report lists known, assumed, uncertain and unresolved matters.

## 4. Acceptance criteria

- All 180 scenarios have deterministic fixtures and expected outcomes.
- Hypotheses have operational definitions and discriminating predictions.
- Design selection preserves sampling/assignment/analysis distinctions.
- Preregistration and amendments are immutable and auditable.
- Confirmatory and exploratory results remain distinct.
- Null, negative, adverse, inconclusive and failed-protocol outcomes are distinct.
- Replication and reproducibility are separately evaluated.
- Human/physical experiment execution is authority-gated.
- Canonical ownership boundaries are preserved.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 180 specified |
| Deterministic fixtures | NOT_STARTED |
| Inquiry/hypothesis integration | NOT_IMPLEMENTED |
| Design selector | NOT_IMPLEMENTED |
| Randomization/blocking utilities | NOT_IMPLEMENTED |
| Power/precision evaluator | NOT_IMPLEMENTED |
| Preregistration store/integration | NOT_IMPLEMENTED |
| Analysis-plan validator | NOT_IMPLEMENTED |
| Replication package evaluator | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Domain/statistical review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Physical/human experiment | NOT AUTHORIZED |
