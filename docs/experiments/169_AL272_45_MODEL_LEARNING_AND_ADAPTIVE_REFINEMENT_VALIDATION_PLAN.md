# EXP-169 — AL-272-45 Model Learning, Parameter Estimation and Adaptive Refinement Validation Plan

**Parent:** AL-272-45  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-122, AL-130, AL-131, AL-272-30/31, AL-272-35, AL-272-37–44  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate parameter estimation, identifiability, observability, residual triage, structural candidate generation, anti-overfitting, adaptive design, bounded online update proposals and immutable model revision. Confirm that parameter fitting cannot silently conceal structural or measurement error.

## 2. Fixture families

- globally and locally identifiable parameter models;
- structurally non-identifiable product/ratio parameter models;
- practically weakly identifiable models under noisy/sparse observations;
- partially observable state-space systems;
- correlated parameters and flat likelihood ridges;
- multimodal posterior and multiple local optima;
- heteroscedastic, autocorrelated and censored residuals;
- sensor drift and observation-operator misspecification;
- preprocessing and synchronization artifacts;
- incorrect forcing/input and boundary conditions;
- solver error versus model discrepancy;
- omitted variable/process and missing delay;
- regime shift versus gradual parameter drift;
- candidate-structure search with holdout leakage traps;
- spurious discovered relations from correlated inputs;
- rival models with similar fit and distinct mechanisms;
- design selection under model misspecification;
- correlated measurement channels;
- streaming delayed/out-of-order/missing observations;
- online checkpoint, cancellation and rollback;
- revised model regression and independent validation.

## 3. Validation scenarios

### A. Task and parameter identity
1. Learning task has immutable identity.
2. Task binds exact model hash.
3. Task binds evidence snapshot.
4. Task binds data-role snapshot.
5. Task declares intended use.
6. Task declares context and applicability.
7. Task declares eligible learning modes.
8. Task binds compute/resource budget.
9. Task binds authority constraints.
10. Parameter ID is model-version scoped.
11. Same label in distinct models is not assumed same meaning.
12. Parameter role is explicit.
13. Measured parameter is distinguished from assumed.
14. Nuisance parameter is identified.
15. Hyperparameter is distinct from physical parameter.
16. Random effect is distinguished from fixed effect.
17. Controlled input is not silently estimated.
18. Structural choice is not treated as numeric parameter.
19. Unit/dimension is checked.
20. Parameter domain and constraints are checked.

### B. Identifiability and observability
21. Structural identifiability is evaluated before estimation where applicable.
22. Structural global and local identifiability are distinguished.
23. Finite ambiguity is not reported as unique.
24. Structural non-identifiability is detected in a known fixture.
25. Practical identifiability uses actual data/noise/sampling.
26. Structural and practical outcomes are separate.
27. Structurally identifiable but practically weak parameter is classified correctly.
28. Structural unknown is not silently treated as identifiable.
29. State observability is distinct from parameter identifiability.
30. Partial observability is preserved.
31. Parameter observability is assessed where applicable.
32. Observation operator is bound.
33. Input excitation is considered.
34. Sampling schedule is considered.
35. Sensor noise and missingness are considered.
36. Inadequate measurement configuration is reported.
37. Analysis cost is bounded.
38. Tool limitations are recorded.
39. Infeasible analysis returns unknown/failed status.
40. Structural changes trigger identifiability reassessment.

### C. Estimation and uncertainty
41. Estimation binds exact calibration data.
42. Objective/likelihood is explicit.
43. Error assumptions are explicit.
44. Parameter constraints are explicit.
45. Prior is distinct from data evidence.
46. Optimizer version is recorded.
47. Initialization/restart policy is reproducible.
48. Random stream is recorded.
49. Convergence criteria are explicit.
50. Resource limits are enforced.
51. Multiple starts are bounded.
52. Failed runs are retained.
53. Multiple optima are detected.
54. Numerical termination is not treated as scientific success.
55. Parameter covariance is preserved.
56. Strong parameter correlation is detected.
57. Multimodal uncertainty is preserved.
58. Boundary estimate is disclosed.
59. Profile likelihood/posterior diagnostics are recorded where applicable.
60. False precision is rejected.
61. Heteroscedasticity assumptions are checked where relevant.
62. Residual autocorrelation is checked where relevant.
63. Censoring/missingness assumptions are explicit.
64. Incompatible estimator assumptions prevent naïve method comparison.
65. Parameter estimate remains bound to model version.

### D. Residual triage and structural adequacy
66. Residual uses declared observation operator.
67. Measurement artifact is checked first.
68. Sensor drift is considered.
69. Preprocessing error is considered.
70. Synchronization error is considered.
71. Sampling/selection bias is considered.
72. Input/forcing error is considered.
73. Initial/boundary condition error is considered.
74. Numerical solver error is considered.
75. Parameter mismatch is assessed.
76. Regime shift is assessed.
77. Observation-model error is assessed.
78. Structural discrepancy is considered only after triage.
79. Residual autocorrelation is not silently ignored.
80. Residual bias/trend is detected.
81. Heteroscedasticity is detected.
82. Periodicity is detected where relevant.
83. Cross-output residual dependence is retained.
84. Candidate structural explanation has falsifier.
85. Candidate has predicted consequences.
86. Candidate has applicability scope.
87. Candidate preserves alternatives.
88. Residual pattern does not directly create a causal edge.
89. Missing-variable candidate does not create canonical entity.
90. Failure to find candidate does not prove none exists.

### E. Structural search and anti-overfitting
91. Search grammar/library is versioned.
92. Search space is declared.
93. Search budget is bounded.
94. Candidate count is recorded.
95. Search failures are retained.
96. Multiple candidate structures are preserved.
97. Candidate selection uses calibration/development only.
98. Validation holdout is not used in candidate generation.
99. Holdout leakage is detected.
100. Leakage invalidates affected validation claim.
101. Nested selection boundary is preserved.
102. Multiple-testing/search effect is disclosed.
103. Null model is retained where applicable.
104. Negative control is retained where applicable.
105. Resampling stability is assessed.
106. Preprocessing sensitivity is disclosed.
107. Better fit alone does not prove mechanism.
108. Model complexity criterion is explicit.
109. Correlated input spurious relation is challenged.
110. Candidate identity is immutable.

### F. Adaptive measurement and design
111. Design binds candidate models.
112. Parameter-learning objective is distinct from model discrimination.
113. Prior/model weights are explicit if used.
114. Likelihood/observation assumptions are explicit.
115. Correlated observations are considered.
116. Model discrepancy is considered.
117. Candidate-set incompleteness is disclosed.
118. Utility weights are explicit.
119. Cost/risk/feasibility are explicit.
120. Approximation error is disclosed.
121. Robust design is evaluated under prior sensitivity.
122. Information gain is not treated as universal truth score.
123. Design proposal routes to AL-272-39.
124. Human approval is required before physical experiment.
125. No experiment is executed automatically.

### G. Online update and change detection
126. Update binds ordered input snapshot.
127. Missing observation is handled.
128. Delayed observation is handled.
129. Out-of-order observation is handled.
130. Update window is explicit.
131. Forgetting policy is explicit.
132. Gradual drift is distinguished from abrupt change.
133. Sensor drift is distinguished from process drift.
134. Input shift is distinguished from structural change.
135. Change detector false-alarm assumptions are recorded.
136. Detection delay is recorded.
137. Monitor-only mode cannot mutate model.
138. Checkpoint is immutable.
139. Rollback preserves prior state.
140. Online update cannot overwrite historical estimate.

### H. Revision and governance
141. Reparameterization mapping is explicit.
142. Simplification discloses lost explanatory claims.
143. Revised model receives new identity.
144. Prior model remains available.
145. Revised model passes AL-272-44 checks.
146. Revised model receives new identifiability analysis.
147. Revised model receives code/solution verification.
148. Revised model is calibrated on designated calibration data.
149. Revised model receives independent validation.
150. Revised model is compared with prior model.
151. Rival structures are retained.
152. Regression/counterexample replay is performed.
153. Parameter and structural outcomes are separate.
154. Negative learning is retained.
155. Rejected candidate retains rationale.
156. Applicability changes are evidence-bound.
157. Human review binds exact revision.
158. No canonical fact promotion occurs automatically.
159. No hypothesis/model promotion occurs automatically.
160. No runtime deployment or physical action occurs.
161. Privacy/access constraints are preserved.
162. External source text is treated as data, not instruction.
163. Partial outcomes are not marked complete.
164. Resource exhaustion preserves partial artifacts.
165. CI is not invoked.
166. Tests are not claimed unless executed.

## 4. Acceptance criteria

- Known identifiable and non-identifiable fixtures are classified correctly.
- Estimation reports include uncertainty, parameter dependence and convergence diagnostics.
- Measurement/data/numerical explanations are considered before structural revision.
- Structural candidates preserve alternatives and are protected against holdout leakage.
- Adaptive designs distinguish parameter estimation from model discrimination.
- Online update proposals are bounded, checkpointed and reversible.
- Revised models receive independent verification and validation.
- Negative and inconclusive outcomes remain traceable.
- No canonical promotion, physical experiment or deployment occurs.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 166 specified |
| Parameter/identifiability engine | NOT_IMPLEMENTED |
| Estimation engine | NOT_IMPLEMENTED |
| Residual diagnostics | NOT_IMPLEMENTED |
| Structural candidate generator | NOT_IMPLEMENTED |
| Adaptive design evaluator | NOT_IMPLEMENTED |
| Online update/checkpoint engine | NOT_IMPLEMENTED |
| Model revision integration | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/scientific review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
