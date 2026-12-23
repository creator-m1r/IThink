# EXP-172 — AL-272-48 System Dynamics, Stability and Feedback Validation Plan

**Parent:** AL-272-48  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate dynamical-system semantics, feedback-loop contracts, accumulations and delays, equilibrium analysis, stability claim typing, Lyapunov obligations, linearization, robustness, delay/sampled/hybrid stability, bifurcation and oscillation discrimination, self-regulation metrics, controller proposal boundaries, counterexamples and reproducibility.

The plan explicitly distinguishes formal proof, numerical support, empirical validation and engineering authorization.

## 2. Fixture families

- scalar linear stable/unstable/marginal systems;
- coupled linear multivariable systems;
- nonlinear systems with multiple equilibria;
- systems with local but not global stability;
- constrained and saturated systems;
- stock/flow dimensional consistency fixtures;
- reinforcing, balancing and mixed feedback loops;
- loops whose polarity changes by operating regime;
- delayed feedback and distributed delay;
- sampled-data, jitter and network delay;
- hybrid switching, guards, reset maps and dwell time;
- DAE and algebraic constraints;
- Lyapunov functions with verified and invalid candidates;
- systems with no discovered Lyapunov candidate but known stability;
- uncertain parameters and structured perturbations;
- interconnected stable subsystems with unstable coupling;
- small-gain-valid and small-gain-inconclusive networks;
- contraction candidates and counterexamples;
- saddle-node, Hopf and period-doubling bifurcation fixtures;
- forced, transient, limit-cycle and numerical oscillation;
- resonance and multistability;
- bounded chaos diagnostics with solver-refinement controls;
- passive self-regulation and active feedback;
- disturbance rejection and recovery metrics;
- PID saturation and anti-windup;
- unobservable, uncontrollable and non-identifiable systems;
- numerical solver disagreement and finite-horizon traps;
- model/controller revision invalidation;
- authority and non-actuation boundary fixtures.

## 3. Validation scenarios

### A. Model semantics and signal contracts
1. Continuous-time ODE semantics are retained.
2. DAE algebraic constraints are retained.
3. Discrete-time transition semantics are retained.
4. Sampled-data semantics are retained.
5. Hybrid mode semantics are retained.
6. Delay differential semantics are retained.
7. Stochastic assumptions are explicit.
8. Nonautonomous time dependence is explicit.
9. State identity is stable.
10. State meaning is explicit.
11. State unit is explicit or unknown.
12. State domain is explicit.
13. Initial-state set is explicit.
14. Input is distinguished from disturbance.
15. Control authority is explicit.
16. Output measurement relation is explicit.
17. Hidden state is not assumed observable.
18. Continuous and discrete variables are not silently converted.
19. Conversion binds approximation error.
20. Model version is immutable.
21. Intended use is mandatory.
22. Applicability envelope is preserved.
23. State constraints are preserved.
24. Signal sign convention is explicit.
25. Coordinate frame is explicit where applicable.

### B. Feedback structure and accumulations
26. Feedback loop preserves ordered nodes.
27. Feedback loop preserves ordered relations.
28. Reinforcing polarity is recorded.
29. Balancing polarity is recorded.
30. Mixed loop is represented.
31. Polarity is scoped to operating regime.
32. Sign-changing nonlinear relation is detected.
33. Loop gain is not inferred from polarity alone.
34. Delay on feedback path is preserved.
35. Accumulation is distinguished from rate.
36. Rate units reconcile with stock/time.
37. Internal transfer is distinguished from boundary flow.
38. Multiple interacting loops are retained.
39. Graph cycle is not automatically causal feedback.
40. Causal loop hypothesis is not canonical causal fact.
41. Unknown relation polarity remains unknown.
42. Feedback analysis binds exact model revision.
43. Sensitivity assumptions are explicit.
44. Saturation and deadband are preserved.
45. Hysteresis is preserved.
46. Rate limit is preserved.
47. Delay class is explicit.
48. Delay range is explicit or unknown.
49. Delay history semantics are explicit.
50. Delay interpolation policy is explicit.
51. Delay uncertainty is retained.
52. Static gain approximation is disclosed.
53. Distributed delay remains distinct.
54. Transport delay remains distinct.
55. Information/actuation/computation delay remain distinct.

### C. Equilibria and invariant sets
56. Equilibrium candidate binds input and disturbance.
57. Equilibrium residual is recorded.
58. Multiple equilibria are preserved.
59. No-root result is not proof of nonexistence.
60. Numerical root is checked against constraints.
61. DAE consistency is checked.
62. Equilibrium uniqueness status is explicit.
63. Equilibrium conditioning is reported.
64. Parameter sensitivity is reported.
65. Boundary equilibrium is represented.
66. Saturation equilibrium is represented.
67. Invariant set has exact model binding.
68. Invariant set assumptions are explicit.
69. Constraint-preserving region is checked.
70. Periodic orbit is distinct from equilibrium.
71. Attractor candidate is not treated as proof.
72. Incomplete equilibrium search remains incomplete.
73. Initial-state domain is explicit.
74. Multiple admissible stationary modes are preserved.
75. Equilibrium change after parameter shift is detected.

### D. Stability taxonomy and proof obligations
76. Lyapunov stability is distinguished.
77. Asymptotic stability is distinguished.
78. Exponential stability is distinguished.
79. Local stability is distinguished.
80. Global stability is distinguished.
81. Input-to-state stability is distinguished.
82. Incremental stability is distinguished.
83. Contraction is distinguished.
84. Practical stability is distinguished.
85. BIBO stability is distinguished.
86. Orbital stability is distinguished.
87. Robust stability is distinguished.
88. Marginal stability is distinguished.
89. Unknown stability is preserved.
90. Claim binds target equilibrium/trajectory/set.
91. Claim binds metric/norm.
92. Claim binds domain.
93. Claim binds parameter assumptions.
94. Claim binds disturbance assumptions.
95. Claim binds proof method.
96. Claim binds model revision.
97. Finite simulation is not formal stability proof.
98. No observed divergence is not stability proof.
99. Finite horizon cannot rule out delayed divergence.
100. Candidate Lyapunov function is not verified proof.
101. Positive definiteness is checked.
102. Derivative decrease is checked.
103. Discrete difference is checked.
104. Hybrid jump condition is checked.
105. Delay functional assumption is checked.
106. Failure to find Lyapunov function is not instability proof.
107. Numerical decrease is not symbolic proof.
108. Domain of attraction is explicit.
109. Global claim is not inferred from local proof.
110. Proof assumptions are machine-readable.
111. Formal and numerical statuses remain distinct.
112. Refuted claim preserves counterexample.
113. Restricted claim preserves restricted domain.
114. Superseded claim preserves history.
115. Unknown proof obligation is not silently discharged.

### E. Linearization and robustness
116. Differentiability assumption is checked.
117. Jacobian binds equilibrium.
118. Jacobian construction is reproducible.
119. Eigenvalues are recorded.
120. Conditioning is recorded.
121. Defective/repeated eigenvalues are considered.
122. Linearization scope is local by default.
123. Nonlinear remainder is disclosed.
124. Eigenvalue result is not global claim.
125. Parameter-varying eigenvalues are considered.
126. Structured uncertainty is preserved.
127. Unstructured uncertainty is distinguished.
128. Uncertainty set is explicit.
129. Disturbance bounds are explicit.
130. Robustness claim binds uncertainty structure.
131. Stability margin method is explicit.
132. Margin is not universal safety factor.
133. Contraction metric domain is explicit.
134. Contraction metric definiteness is checked.
135. Small-gain subsystem gains are explicit.
136. Small-gain norms are compatible.
137. Interconnection topology is explicit.
138. Isolated stability is not composed into network stability automatically.
139. Inconclusive small-gain test remains inconclusive.
140. Robustness sensitivity is reported.

### F. Delay, sampled-data and hybrid behavior
141. Delay-dependent assumptions are checked.
142. Delay-independent claim requires applicable proof.
143. Delay history is preserved.
144. Delay approximation error is reported.
145. Sampling period is explicit.
146. Hold semantics are explicit.
147. Sampling jitter is represented.
148. Computation delay is represented.
149. Network delay is represented.
150. Asynchronous clocks are represented.
151. Continuous stability is not transferred automatically to sampled system.
152. Hybrid modes are enumerated.
153. Guards are explicit.
154. Reset maps are explicit.
155. Dwell-time assumptions are explicit.
156. Zeno risk is considered.
157. Mode-specific stability is checked.
158. Switching stability is checked separately.
159. Hybrid event ordering is deterministic or disclosed.
160. Sampling refinement is checked.
161. Delay range sensitivity is checked.
162. Communication loss behavior is modeled.
163. Zero-order hold is not silently assumed.
164. Event localization error is recorded.
165. Solver semantics match system class.

### G. Bifurcation, oscillation and nonlinear regimes
166. Parameter continuation branch is identified.
167. Continuation step is recorded.
168. Saddle-node candidate is checked.
169. Transcritical candidate is checked.
170. Pitchfork candidate is checked.
171. Hopf candidate is checked.
172. Period-doubling candidate is checked.
173. Hybrid/boundary bifurcation candidate is scoped.
174. Eigenvalue crossing is not sole criterion for all bifurcations.
175. Limit cycle is distinguished from transient.
176. Forced oscillation is distinguished from autonomous.
177. Numerical oscillation is considered.
178. Poincare section is defined.
179. Floquet multipliers bind orbit.
180. Resonance binds frequency range.
181. Multistable attractors are preserved.
182. Hysteresis uses forward/backward parameter sweeps.
183. Chaos diagnostic is bounded.
184. Finite-time exponent is not called asymptotic without justification.
185. Chaos result is checked under solver refinement.
186. Sampling and precision are disclosed.
187. Regime transition binds parameter interval.
188. Alternative forcing/noise explanation is preserved.
189. Oscillation frequency sensitivity is evaluated.
190. Bifurcation candidate is not promoted to canonical fact.

### H. Self-regulation and control proposals
191. Self-regulation has operational definition.
192. Self-regulation is not anthropomorphic intention.
193. Disturbance class is explicit.
194. Initial-state range is explicit.
195. Target set is explicit.
196. Recovery time is measured.
197. Overshoot is measured.
198. Settling band is explicit.
199. Constraint margins are measured.
200. Control effort is measured where applicable.
201. Passive regulation is distinguished from active control.
202. Adaptive update is distinguished from fixed feedback.
203. Adaptation is not assumed stabilizing.
204. Disturbance rejection scope is explicit.
205. Controller proposal binds plant version.
206. Controller proposal binds sensor model.
207. Controller proposal binds actuator model.
208. Controller equation is explicit.
209. Controller parameter provenance is preserved.
210. Sampling and delay are explicit.
211. Saturation is included.
212. Controller proof obligations are explicit.
213. Robustness assumptions are explicit.
214. Performance baseline is explicit.
215. Failure/fallback behavior is explicit.
216. PID windup fixture is detected.
217. Anti-windup behavior is checked.
218. Rate limit is included.
219. Dead zone is included.
220. Output clipping does not hide state constraint violation.
221. Controller candidate is not deployed.
222. No actuator command is generated.
223. No firmware is modified.
224. Human approval binds exact model/controller hashes.
225. Model change invalidates affected approval.

### I. Property boundaries and verification
226. Observability is not equated with stability.
227. Controllability is not equated with stability.
228. Reachability is distinct from identifiability.
229. Detectability is distinguished from observability.
230. Causal identifiability routes to AL-272-38.
231. Solver identity is recorded.
232. Solver tolerance is recorded.
233. Step refinement is performed.
234. Independent solver comparison is used where feasible.
235. Stiffness is diagnosed.
236. Conditioning is reported.
237. Event localization is validated.
238. Invariant violation is monitored.
239. Numerical balance is not stability proof.
240. Counterexample binds exact model revision.
241. Counterexample binds exact claim.
242. Counterexample assumptions are checked.
243. Out-of-domain trajectory is not silently refutation.
244. Numerical candidate is distinct from mathematical counterexample.
245. Solver artifact is considered.
246. Invalid initial state is distinguished.
247. Measurement discrepancy is distinguished.
248. Failed analysis is preserved.
249. Resource exhaustion preserves partial result.
250. Reproducibility manifest is complete.

### J. Governance, provenance and lifecycle
251. Provenance routes to AL-050.
252. Uncertainty routes to AL-107.
253. Applicability routes to AL-071.
254. Model construction routes to AL-272-44.
255. Coupled composition routes to AL-272-47.
256. Causal identification routes to AL-272-38.
257. Experiment authorization routes to AL-272-39.
258. Emergency authority routes to AL-089.
259. Resource allocation routes to AL-272-35.
260. Canonical world model remains AL-113.
261. No duplicate control registry is created.
262. No duplicate model registry is created.
263. No duplicate evidence store is created.
264. No automatic canonical model promotion occurs.
265. No autonomous parameter mutation occurs.
266. No autonomous controller activation occurs.
267. No real-world actuation occurs.
268. No physical experiment is triggered.
269. No safety certification is implied.
270. No production deployment is implied.
271. No proof is claimed unless obligations are checked.
272. No test is claimed unless executed.
273. No benchmark result is claimed unless reproduced.
274. Incomplete analysis remains incomplete.
275. Approval never transfers to changed revision.

## 4. Acceptance criteria

- All system classes preserve their time and transition semantics.
- Feedback polarity is contextual, not a universal label.
- Equilibrium, stability and robustness claims are typed and model-bound.
- Lyapunov, linearization, contraction and small-gain obligations are independently represented.
- Delays, sampling, hybrid switching and actuator constraints are included.
- Bifurcation/oscillation/chaos candidates are checked against numerical artifacts and alternatives.
- Self-regulation is measurable and bounded.
- Controller proposals remain non-executable.
- Formal proof, numerical support, empirical validation and authorization are distinct.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 275 specified |
| Dynamical system contract/IR integration | NOT_IMPLEMENTED |
| Feedback loop evaluator | NOT_IMPLEMENTED |
| Equilibrium and invariant-set analysis | NOT_IMPLEMENTED |
| Lyapunov/proof obligation evaluator | NOT_IMPLEMENTED |
| Linearization/robustness evaluator | NOT_IMPLEMENTED |
| Delay/sampled/hybrid stability analysis | NOT_IMPLEMENTED |
| Bifurcation/oscillation diagnostics | NOT_IMPLEMENTED |
| Self-regulation/controller analysis | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Scientific/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
