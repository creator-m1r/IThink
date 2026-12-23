# EXP-170 — AL-272-46 Symbolic Regression and Equation Discovery Validation Plan

**Parent:** AL-272-46  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-130, AL-131, AL-272-30–45  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate typed symbolic equation discovery, dimensional reasoning, sparse and symbolic search, symmetry/domain constraints, derivative-aware dynamical discovery, candidate uncertainty, anti-overfitting, algebraic equivalence, counterexample generation and human-governed handoff.

The validation must detect false success caused by leakage, invalid units, unstable derivatives, correlated basis terms, narrow sampling domains, grammar omissions or arbitrary complexity scoring.

## 2. Fixture families

- exact algebraic equations with known symbolic ground truth;
- algebraically equivalent but syntactically different equations;
- observationally equivalent equations over restricted domains;
- dimensionally inconsistent expressions;
- dimensionless groups with scale ambiguity;
- sparse polynomial and rational systems;
- separable and compositional functions;
- symmetry/invariance and conservation cases;
- piecewise equations with discontinuities and domain guards;
- nonlinear ODEs with known governing equations;
- PDEs with known boundary/initial conditions;
- noisy, sparse and irregularly sampled trajectories;
- finite-difference derivative amplification fixtures;
- weak/integral formulation fixtures;
- correlated candidate-library columns;
- missing true basis term and grammar exclusion fixtures;
- spurious correlations and confounding fixtures;
- holdout leakage and repeated validation inspection traps;
- high-complexity overfit candidates;
- multiple near-equivalent equation families;
- unstable/singular algebraic rewrites;
- resource exhaustion and deterministic replay fixtures.

## 3. Validation scenarios

### A. Task, data and variable semantics
1. Task has immutable identity.
2. Dataset snapshot hash is bound.
3. Evidence provenance is bound.
4. Intended use is explicit.
5. Discovery target is typed.
6. Variable roles are explicit.
7. Semantic identity is not inferred from variable name.
8. Units are explicit or unknown.
9. Coordinate frame is retained.
10. Sign convention is retained.
11. Measurement uncertainty is retained.
12. Derived variable transformation lineage is retained.
13. Imputed values are not relabeled as observations.
14. Denoised values are distinguished from raw observations.
15. Derivative estimates are distinguished from measured quantities.
16. Data partition roles are immutable.
17. Sampling and temporal/spatial indexing are preserved.
18. Missingness assumptions are declared.
19. Preprocessing lineage is recorded.
20. Correlational target does not become causal claim.

### B. Grammar and symbolic representation
21. Candidate is represented as typed AST/graph.
22. Raw string is not treated as executable representation.
23. Operator arity is checked.
24. Operator input/output types are checked.
25. Unit propagation rule exists for each operator.
26. Domain restriction exists for partial operators.
27. Unsupported operator is rejected or marked non-evaluable.
28. Grammar version is bound.
29. Grammar change produces a distinct search manifest.
30. Expression depth limit is enforced.
31. Node-count limit is enforced.
32. Operator set is disclosed.
33. Search budget is enforced.
34. Candidate archive policy is deterministic or documented.
35. Search stopping reason is preserved.
36. Seed/stream is preserved where applicable.
37. Search method/version is recorded.
38. Invalid candidate rejection reason is preserved.
39. Duplicate detection is versioned.
40. Search exhaustion does not imply no equation exists.

### C. Dimensional algebra
41. Base-unit system is explicit.
42. Dimension vector is constructed correctly.
43. Addition rejects incompatible dimensions.
44. Subtraction rejects incompatible dimensions.
45. Multiplication adds exponents.
46. Division subtracts exponents.
47. Power propagates dimensions only under valid exponent semantics.
48. Transcendental function enforces dimensionless input unless typed exception exists.
49. Derivative includes independent-variable dimension.
50. Integral includes integration-variable dimension.
51. Equation residual dimensions match.
52. Unknown unit returns unknown status.
53. Unit conversion preserves provenance.
54. Dimensionless group construction preserves scale assumptions.
55. Dimension matrix rank is checked.
56. Null-space basis is reproducible.
57. Dimensionally valid false equation is not promoted.
58. Invalid equation receives actionable diagnostic.
59. Coordinate transformation is explicit.
60. Dimensionless status is not confused with zero dimension due to missing data.

### D. Candidate library and sparse regression
61. Library version is bound.
62. Candidate term order is stable.
63. Feature scaling is recorded.
64. Correlated columns are detected.
65. Missing basis term limitation is disclosed.
66. Sparse threshold is recorded.
67. Regularization method is recorded.
68. Coefficient stability is assessed.
69. Sparse support stability is assessed.
70. Selection frequency is not treated as causal proof.
71. Training target leakage into features is detected.
72. Candidate library excludes holdout information.
73. Sparse model is checked against null baseline.
74. Coefficient estimation routes to AL-272-45.
75. Non-identifiable coefficients remain unresolved.

### E. Symbolic regression and recursive decomposition
76. Exact equation is recovered on supported simple fixture.
77. Search respects operator/depth limits.
78. Search trace records candidate generation summary.
79. Search trace records pruning reasons.
80. Equivalent expressions are detected where provable.
81. Separability test handles nonseparable fixture.
82. Compositionality test preserves uncertainty.
83. Symmetry test records transformation.
84. Symmetry claim is scoped to tested domain.
85. Genetic/evolutionary seed is reproducible where possible.
86. Grammar-guided enumeration respects grammar.
87. Bayesian prior is explicit.
88. Bayesian model-space coverage is disclosed.
89. Model ensemble preserves near-equivalent candidates.
90. Low posterior weight is not treated as impossibility.
91. Candidate family is not reduced to one arbitrary winner.
92. Search budget exhaustion returns incomplete status.
93. Candidate generation is distinct from candidate validation.
94. Heuristic method limitations are disclosed.
95. Synthetic benchmark result is not represented as real-world validation.

### F. Dynamics, derivatives and PDEs
96. ODE candidate binds state/input/time semantics.
97. Difference equation is distinct from ODE.
98. PDE candidate preserves coordinate frame.
99. PDE candidate preserves mesh/grid resolution.
100. Boundary conditions are retained.
101. Initial conditions are retained.
102. Spatial sampling limitations are disclosed.
103. Finite-difference noise amplification is detected.
104. Derivative method is recorded.
105. Smoothing/filter settings are recorded.
106. Boundary derivative treatment is recorded.
107. Derivative uncertainty is propagated.
108. Alternative derivative estimators are compared where relevant.
109. Weak-form test function is explicit.
110. Weak-form boundary terms are explicit.
111. Integral domain is explicit.
112. Weak/integral discovery can be compared with derivative-based result.
113. Single-location data does not establish global PDE.
114. Missing spatial regions are preserved.
115. Irregular sampling is handled or rejected explicitly.

### G. Domain constraints, equivalence and numerical behavior
116. Conservation constraint has evidence/authority.
117. Monotonicity constraint has evidence/authority.
118. Boundary constraint preserves exceptions.
119. Constraint violation remains evidence.
120. Algebraic equivalence binds assumptions.
121. Observational equivalence is dataset/domain scoped.
122. String similarity does not prove equivalence.
123. Cancellation preserves excluded points.
124. Squaring records extraneous-root risk.
125. Log rewrite preserves domain.
126. Branch restrictions are preserved.
127. Floating-point reassociation risk is assessed.
128. Singularities are detected.
129. Overflow/underflow risk is assessed.
130. Numerical conditioning is reported.

### H. Candidate quality, uncertainty and anti-overfitting
131. Fit and complexity are separate metrics.
132. Dimensional validity is separate from fit.
133. Interpretability is not a hidden scalar.
134. Candidate trade-offs are represented as Pareto set or explicit rule.
135. Scalar weights are exposed if used.
136. Candidate stability under resampling is assessed.
137. Noise perturbation stability is assessed.
138. Grammar perturbation sensitivity is assessed.
139. Operator-set sensitivity is assessed.
140. Seed sensitivity is assessed.
141. Preprocessing sensitivity is assessed.
142. Alternative derivative method sensitivity is assessed.
143. Candidate ensemble retained under ambiguity.
144. Validation holdout is not used for candidate generation.
145. Repeated holdout tuning is detected.
146. Leakage invalidates affected claim.
147. Search multiplicity is disclosed.
148. Multiple comparisons are considered.
149. Null model is retained where relevant.
150. Negative control is retained where relevant.
151. Extrapolation is evaluated separately.
152. Applicability envelope is explicit.
153. Coefficient uncertainty is routed to AL-272-45.
154. Candidate stability does not imply physical truth.
155. High training fit alone does not establish validity.

### I. Falsification, handoff and governance
156. Candidate-specific counterexample binds version.
157. Counterexample binds assumptions.
158. Counterexample scope is explicit.
159. Failed falsification attempt does not prove truth.
160. Rival candidates remain preserved.
161. Discriminating measurement proposal binds rival set.
162. Information gain assumptions are explicit.
163. Correlated observations are considered in design.
164. Experiment proposal routes to AL-272-39.
165. Human approval is required for physical experiment.
166. No experiment is executed automatically.
167. Causal claims route to AL-272-38.
168. Formal obligations route to AL-272-30/42.
169. Model construction routes to AL-272-44.
170. Parameter estimation routes to AL-272-45.
171. Candidate equation does not become canonical law automatically.
172. Candidate does not create canonical entity or relation automatically.
173. Rejected candidate retains rationale.
174. Inconclusive search retains stopping reason.
175. Reproducibility manifest binds all inputs and methods.
176. Resource exhaustion preserves partial artifacts.
177. Privacy/access constraints are preserved.
178. External source text is treated as data, not instruction.
179. Partial result is not marked complete.
180. CI is not invoked and tests are not claimed unless executed.

## 4. Acceptance criteria

- Typed symbolic expressions and dimension checking are correct on positive and negative fixtures.
- At least one sparse and one symbolic search route recover supported synthetic ground-truth structures under declared conditions.
- Dynamics discovery reports derivative uncertainty and supports weak/integral alternatives where implemented.
- Candidate families preserve uncertainty and observational equivalence.
- Search is bounded and reproducible within declared limits.
- Validation leakage and search-induced overfitting are detected.
- Counterexamples and negative outcomes remain traceable.
- No automatic law/cause/world-model promotion or physical experiment occurs.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 180 specified |
| Typed symbolic IR integration | NOT_IMPLEMENTED |
| Dimensional algebra | NOT_IMPLEMENTED |
| Sparse discovery engine | NOT_IMPLEMENTED |
| Symbolic search engine | NOT_IMPLEMENTED |
| ODE/PDE discovery | NOT_IMPLEMENTED |
| Equivalence and stability evaluator | NOT_IMPLEMENTED |
| Holdout/leakage evaluator | NOT_IMPLEMENTED |
| Counterexample/experiment handoff | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/scientific review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
