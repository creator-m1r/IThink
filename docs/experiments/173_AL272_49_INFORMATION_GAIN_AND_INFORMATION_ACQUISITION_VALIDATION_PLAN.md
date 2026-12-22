# EXP-173 — AL-272-49 Information Gain and Information Acquisition Validation Plan

**Parent:** AL-272-49  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate typed information targets, probability semantics, entropy/divergence/dependence calculations, estimators, expected information gain, decision value of information, source redundancy/complementarity, sequential acquisition, stopping, misspecification robustness, privacy/authority boundaries and reproducibility.

The plan separates mathematical correctness, estimator performance, model calibration, decision usefulness and acquisition authorization.

## 2. Fixture families

- finite categorical variables with known entropy;
- deterministic and uniform distributions;
- joint and conditionally independent variables;
- correlated but non-causal variables;
- distributions with zero-probability events and support mismatch;
- continuous distributions with coordinate transformations;
- mixed discrete/continuous variables;
- small exact Bayesian hypothesis experiments;
- posterior predictive distributions with known EIG;
- realized outcomes that increase posterior uncertainty;
- high-dimensional/sparse finite-sample estimators;
- autocorrelated and nonstationary time series;
- redundant sources with shared upstream provenance;
- complementary sources and interaction/synergy cases;
- source duplication and copied evidence;
- decision tasks where information gain is positive but EVSI is zero;
- decision tasks with high EVSI and high acquisition cost;
- alternative priors/likelihoods with ranking reversal;
- out-of-model observations;
- privacy/access denial and unsafe acquisition candidates;
- sequential acquisition and stopping fixtures;
- numerical integration and Monte Carlo convergence fixtures.

## 3. Validation scenarios

### A. Target and representation semantics
1. Target identity is immutable.
2. Target revision is explicit.
3. Target question is explicit.
4. Intended use is explicit.
5. Domain/population is explicit.
6. Time horizon is explicit.
7. Target uncertainty type is explicit.
8. Target variable identity is stable.
9. Candidate hypothesis set is explicit.
10. Decision target is distinguished from parameter target.
11. Unknown uncertainty remains unknown.
12. Qualitative uncertainty is not forced into probability.
13. Interval representation is not arbitrarily converted.
14. Credal set remains set-valued.
15. Probability model declares support.
16. Prior provenance is present.
17. Likelihood model is explicit.
18. Conditioning information is explicit.
19. Dependence assumptions are explicit.
20. Missingness mechanism is declared or unknown.
21. Model revision is bound.
22. Target change creates new revision.
23. Target cannot drift after observing outcome.
24. Out-of-model state is representable.
25. Information report identifies downstream consumer.

### B. Exact information measures
26. Uniform categorical entropy matches analytic result.
27. Degenerate distribution entropy is zero.
28. Binary entropy matches analytic result.
29. Joint entropy matches analytic result.
30. Conditional entropy matches analytic result.
31. Mutual information of independent variables is zero.
32. Mutual information of identical discrete variable matches entropy.
33. Mutual information is symmetric.
34. Conditional mutual information matches analytic fixture.
35. KL divergence of identical distributions is zero.
36. KL divergence direction is preserved.
37. KL divergence asymmetry is demonstrated.
38. Support mismatch is handled.
39. Infinite KL divergence is preserved when applicable.
40. Logarithm base changes units consistently.
41. Bits and nats are not mixed.
42. Differential entropy is not treated as discrete entropy.
43. Differential entropy transformation dependence is exposed.
44. Joint and marginal distributions are consistent.
45. Probability normalization is validated.
46. Negative probability is rejected.
47. Zero-probability event handling is mathematically defined.
48. Conditional probability denominator-zero case is explicit.
49. Entropy calculation is deterministic for exact fixture.
50. Numerical precision is reported.

### C. Dependence and temporal information
51. Correlation is not equated with mutual information.
52. Nonlinear dependence is detected where estimator supports it.
53. Mutual information is not labeled causal.
54. Common-cause fixture demonstrates dependence without direct causation.
55. Conditional mutual information depends on conditioning set.
56. Omitted common cause sensitivity is reported.
57. Time ordering is explicit.
58. Autocorrelation is detected.
59. Effective sample size is assessed.
60. Duplicate observations do not inflate independent sample count.
61. Nonstationary regime is detected or declared out of scope.
62. Entropy rate assumptions are checked.
63. Transfer entropy estimator is identified.
64. Transfer entropy is not causal effect by default.
65. Lag selection is recorded.
66. Sampling interval is recorded.
67. Filtering/preprocessing lineage is preserved.
68. Missing temporal samples are represented.
69. Temporal estimator uncertainty is reported.
70. Dependence result is robustly compared across reasonable estimator settings.

### D. Estimator behavior
71. Estimator selection matches variable type.
72. Estimator selection considers sample size.
73. Estimator selection considers dimension.
74. Estimator selection considers sparsity.
75. Estimator selection considers dependence.
76. Plug-in estimator bias is exposed on small samples.
77. Bayesian estimator binds prior.
78. kNN estimator binds distance and k.
79. Kernel estimator binds bandwidth.
80. Variational estimator is labeled approximate.
81. Neural estimator is not treated as exact.
82. Monte Carlo seed is recorded.
83. Monte Carlo standard error is reported.
84. Bootstrap method is recorded.
85. Convergence diagnostic is present.
86. Sample count is present.
87. Effective sample size is present where relevant.
88. Estimator sensitivity is reported.
89. Boundary behavior is tested.
90. Heavy-tail behavior is tested.
91. Sparse support behavior is tested.
92. Mixed-variable handling is tested.
93. Estimator failure returns explicit status.
94. No finite value is fabricated after failure.
95. Approximation error is retained.
96. Preprocessing changes estimator input provenance.
97. Independent estimator comparison is performed where feasible.
98. Exact low-dimensional results serve as oracle.
99. Resource exhaustion preserves partial status.
100. False precision is rejected.

### E. Expected information gain
101. EIG binds target and prior snapshot.
102. EIG binds candidate action.
103. EIG binds predictive model.
104. Candidate outcome space is explicit.
105. Outcome probabilities sum to one.
106. Posterior is calculated for each outcome.
107. Outcome-specific posterior is retained.
108. Exact EIG matches analytic fixture.
109. Monte Carlo EIG converges within declared tolerance.
110. EIG is nonnegative under exact consistent model.
111. Negative numerical estimate is diagnosed.
112. Realized observation may increase entropy.
113. Realized increase is not suppressed.
114. EIG is distinct from realized information gain.
115. EIG is distinct from decision value.
116. EIG changes when target changes.
117. EIG changes when prior changes.
118. EIG changes when likelihood changes.
119. EIG changes when candidate action changes.
120. Uninformative action has zero EIG under correct model.
121. Perfectly discriminating action has expected posterior resolution in fixture.
122. Redundant observation has zero conditional EIG in exact fixture.
123. Observation noise reduces EIG where expected.
124. Outcome probabilities weight expected posterior entropy.
125. Numerical integration error is reported.
126. Sampling budget is reported.
127. Posterior predictive model is checked.
128. EIG is not treated as model truth.
129. Omitted hypothesis changes sensitivity result.
130. Out-of-model outcome remains visible.

### F. Value of information and decision utility
131. Utility/loss contract is required for EVSI.
132. Action set is explicit.
133. Current Bayes risk is reproducible.
134. Post-observation Bayes risk is reproducible.
135. EVSI matches analytic decision fixture.
136. EVSI is distinct from EIG.
137. Positive EIG with unchanged optimal action can yield zero EVSI.
138. Information changing optimal action is reflected.
139. Acquisition cost is subtracted with declared sign convention.
140. Expected net benefit matches analytic fixture.
141. Time cost is represented.
142. Compute cost is represented.
143. Opportunity cost is represented.
144. Cost uncertainty is preserved.
145. Decision horizon is explicit.
146. Discounting assumptions are explicit.
147. Non-monetary constraints remain separate.
148. Ethical cost is not silently monetized.
149. Safety constraints cannot be overridden.
150. Privacy constraints cannot be overridden.
151. No utility function is silently invented.
152. Scientific value is distinguished from decision value.
153. Future option value is separately represented.
154. Infeasible action is excluded with reason.
155. No decision change case is represented.
156. Decision maker and affected parties are explicit.
157. Sign convention is consistent.
158. Net benefit is not confused with gross EVSI.
159. EVSI computation cost is itself considered.
160. Nested simulation cost is bounded and reported.

### G. Redundancy, complementarity and provenance
161. Duplicate source adds no false independent evidence.
162. Shared upstream source is detected.
163. Shared instrument bias is represented.
164. Copied claim is not independent replication.
165. Conditional redundancy is distinguished from marginal overlap.
166. Joint source information is calculated.
167. Complementary source fixture is recognized.
168. Synergy remains target-specific.
169. Additivity is not assumed.
170. Conflicting sources remain distinct.
171. Source count does not imply quality.
172. Source authority routes to evidence quality review.
173. Provenance lineage is retained.
174. Missing lineage triggers uncertainty.
175. Dependence assumptions are explicit.
176. Correlated measurement errors are represented.
177. Source selection bias is considered.
178. Evidence synthesis routes to AL-272-40.
179. Entity/relation semantic target routes to AL-272-41.
180. No duplicate source registry is created.

### H. Sequential acquisition and stopping
181. Initial knowledge snapshot is immutable.
182. Candidate set is versioned.
183. Candidate ranking is reproducible.
184. Selected proposal is bounded.
185. Authorization precedes governed acquisition.
186. Observation integrity is checked.
187. Failed measurement is distinct from negative result.
188. Missing observation is distinct from null observation.
189. Corrupted observation is excluded or quarantined.
190. Valid observation updates target uncertainty through AL-107.
191. Posterior snapshot is versioned.
192. Next candidate is recalculated after observation.
193. Previous candidate ranking is not reused blindly.
194. Stopping threshold is explicit.
195. Stop condition is task-specific.
196. Diminishing returns are evaluated.
197. No feasible candidate returns abstention.
198. Deadline is enforced as declared.
199. Resource exhaustion preserves partial results.
200. Stopping does not claim global completeness.
201. Repeated low-value acquisition is detected.
202. Sequential policy history is preserved.
203. Exploration value is distinct from exploitation value.
204. Dual-purpose action records both.
205. No automatic external experiment occurs.

### I. Misspecification, robustness and governance
206. Prior sensitivity is tested.
207. Likelihood sensitivity is tested.
208. Alternative model class is considered.
209. Omitted hypothesis is considered.
210. Nonstationarity is considered.
211. Missing-not-at-random risk is considered.
212. Selection bias is considered.
213. Adversarial input is considered.
214. Parameter non-identifiability is reported.
215. Candidate ranking reversal is reported.
216. Model-sensitive result is not called optimal.
217. Fisher information limitations are disclosed.
218. Local asymptotic assumptions are explicit.
219. Out-of-model outcome is preserved.
220. Privacy purpose is explicit.
221. Data minimization is enforced.
222. Retention policy is explicit.
223. Consent/access basis is checked.
224. Unauthorized source returns blocked status.
225. No credential acquisition or access bypass.
226. No protected data exfiltration.
227. No surveillance based on information score.
228. Physical measurement authority is required.
229. Human-subject governance is required where applicable.
230. High EIG cannot override authority or safety.
231. Provenance routes to AL-050.
232. Uncertainty routes to AL-107.
233. Applicability routes to AL-071.
234. Resource allocation routes to AL-272-35.
235. Attention routes to AL-272-36.
236. Prediction routes to AL-272-37.
237. Causal interpretation routes to AL-272-38.
238. Experiment design routes to AL-272-39.
239. Evidence synthesis routes to AL-272-40.
240. Hypothesis generation routes to AL-272-43.
241. No canonical fact promotion occurs automatically.
242. No canonical uncertainty mutation bypasses AL-107.
243. No skill promotion occurs.
244. No runtime permission changes.
245. No production action occurs.
246. No physical experiment is executed.
247. No external actuation occurs.
248. No test is claimed unless run.
249. No benchmark is claimed unless reproduced.
250. CI is not invoked without explicit request.

## 4. Acceptance criteria

- Exact information measures pass analytic fixtures.
- Estimator outputs preserve finite-sample limitations.
- EIG and EVSI remain separate and correctly scoped.
- Sequential acquisition preserves validated observation lineage.
- Model sensitivity and out-of-model outcomes are explicit.
- Candidate acquisition respects privacy, safety, access and resource boundaries.
- Stopping and abstention are explainable and task-specific.
- No autonomous external acquisition or canonical knowledge mutation occurs.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 250 specified |
| Information target/uncertainty integration | NOT_IMPLEMENTED |
| Entropy/divergence estimator suite | NOT_IMPLEMENTED |
| Mutual-information/dependence evaluator | NOT_IMPLEMENTED |
| EIG engine | NOT_IMPLEMENTED |
| EVSI/ENBS evaluator | NOT_IMPLEMENTED |
| Redundancy/complementarity evaluator | NOT_IMPLEMENTED |
| Sequential acquisition planner | NOT_IMPLEMENTED |
| Model-sensitivity evaluator | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Scientific/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
