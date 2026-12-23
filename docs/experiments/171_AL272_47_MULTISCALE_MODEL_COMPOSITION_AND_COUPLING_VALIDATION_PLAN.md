# EXP-171 — AL-272-47 Multiscale Model Composition and Coupling Validation Plan

**Parent:** AL-272-47  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate hierarchical composite-model contracts, typed ports, coupling graphs, algebraic loops, initialization, temporal/spatial scale bridging, conservation, coupling stability, uncertainty propagation, emergent behavior, component replacement and reproducibility.

The test suite must distinguish a component that is valid in isolation from a composite that is valid under a particular coupling, operating regime and numerical orchestration.

## 2. Fixture families

- single-component baseline and nested component hierarchy;
- feedforward and feedback networks;
- multiple parallel links between same components;
- semantically incompatible ports with matching units;
- unit/frame/sign conversion fixtures;
- direct-feedthrough and delayed cycles;
- linear and nonlinear algebraic loops;
- consistent, multiple and impossible initial conditions;
- fast/slow multirate dynamics;
- event- and clock-driven components;
- strong feedback and stiff coupling;
- conservation and open-system balance fixtures;
- spatial field remapping and nonmatching grids;
- homogenization and closure-model boundary cases;
- reduced-order model error and extrapolation;
- correlated component uncertainty and shared inputs;
- emergent oscillation, resonance, bottleneck and cascade fixtures;
- coupling instability and numerical artifact fixtures;
- FMI capability/feature mismatch fixtures;
- component replacement and historical replay fixtures;
- resource exhaustion, partial result and deterministic replay fixtures.

## 3. Validation scenarios

### A. Composite identity and decomposition
1. Composite receives immutable identity.
2. Composite revision receives new version.
3. Intended use is mandatory.
4. System boundary is explicit.
5. Operating context is explicit.
6. Component identities are canonical references.
7. Component versions are immutable.
8. Component provenance is preserved.
9. Component assumptions are preserved.
10. Component applicability envelope is preserved.
11. Component validation evidence is linked.
12. Nested hierarchy is represented.
13. Network topology is not forced into a tree.
14. Shared resource is represented.
15. Feedback path is preserved.
16. Parallel component links remain distinct.
17. Component state ownership is explicit.
18. Hidden internal state is not exposed automatically.
19. Component parameters are not mutated by composition.
20. Partial decomposition is not marked complete.

### B. Port and interface contracts
21. Every port has stable identity.
22. Every port has semantic type.
23. Port direction is explicit.
24. Unit is explicit or unknown.
25. Coordinate frame is explicit where relevant.
26. Sign convention is explicit where relevant.
27. Time semantics are explicit.
28. Sampling policy is explicit.
29. Update policy is explicit.
30. Validity range is explicit.
31. Uncertainty semantics are explicit.
32. Matching names do not prove compatibility.
33. Matching dimensions do not prove semantic identity.
34. Torque and energy mismatch is rejected.
35. Force and pressure mismatch is rejected.
36. Bidirectional port contract is explicit.
37. Event input/output semantics are explicit.
38. Clock contract is explicit.
39. Missing-value policy is explicit.
40. Quality/fault state is preserved.
41. Unit conversion is explicit.
42. Coordinate conversion is explicit.
43. Sign conversion is explicit.
44. Temporal conversion is explicit.
45. Port compatibility report identifies exact failed condition.

### C. Coupling graph and dependency
46. Coupling link has immutable identity.
47. Source and destination ports are bound.
48. Transformation function is versioned.
49. Directionality is explicit.
50. Direct feedthrough is explicit.
51. Delayed link is explicit.
52. Sample-and-hold is explicit.
53. Event coupling is explicit.
54. Clock synchronization is explicit.
55. Coupling graph is a multigraph where required.
56. Parallel physical and informational links are retained.
57. Strongly connected components are computed.
58. Feedback paths are identified.
59. Computational edge is not mislabeled causal.
60. Graph cycle is not automatically classified algebraic.
61. Delay-breaking dependency is distinguished.
62. State-mediated dependency is distinguished.
63. Event dependency is retained.
64. Shared-resource dependency is retained.
65. State ownership conflict is detected.
66. Hidden dependency is reported.
67. Cycle-breaking assumption is explicit.
68. Graph version is immutable.
69. Coupling topology change creates new revision.
70. Incomplete graph is not marked validated.

### D. Algebraic loops and initialization
71. Direct-feedthrough loop is detected.
72. Delayed cycle is not falsely classified as instantaneous algebraic loop.
73. State-mediated cycle is distinguished.
74. Linear loop is classified.
75. Nonlinear loop is classified.
76. Loop equations are preserved.
77. Loop variables are listed.
78. Solver is declared.
79. Convergence norm is declared.
80. Tolerance is declared.
81. Maximum iteration count is bounded.
82. Consistent initial state is found for solvable fixture.
83. Multiple initial states are preserved.
84. Inconsistent initialization is detected.
85. Nonexistence is not hidden by arbitrary initial values.
86. Ill-conditioned loop is reported.
87. Loop sensitivity is evaluated.
88. Failure blocks validated composite status.
89. Hidden delay insertion is rejected.
90. Initialization evidence binds exact composite revision.

### E. Temporal scales and synchronization
91. Component internal step is distinct from communication step.
92. Fastest relevant time scale is recorded.
93. Slowest relevant time scale is recorded where known.
94. Communication interval is explicit.
95. Event timing precision is explicit.
96. Clock schedule is explicit.
97. Missed-event risk is evaluated.
98. Temporal aliasing risk is evaluated.
99. Fixed communication step is bounded.
100. Variable communication step is bounded.
101. Step refinement criteria are explicit.
102. Step rejection/retry is handled.
103. Early-return capability is checked.
104. Rollback capability is checked.
105. Interpolation policy is explicit.
106. Extrapolation policy is explicit.
107. Communication delay is quantified.
108. Multirate scheduling preserves time ordering.
109. Strong feedback is not silently run one-pass.
110. Solver stability limitations are surfaced.
111. Time synchronization failure is explicit.
112. Event ordering is deterministic or documented.
113. Clock mismatch is detected.
114. Component time-scale incompatibility is reported.
115. Temporal convergence is checked under refinement.

### F. Spatial scales and conservation
116. Spatial domain is explicit.
117. Coordinate frame is explicit.
118. Mesh/grid identity is preserved.
119. Mesh resolution is preserved.
120. Boundary conditions are preserved.
121. Representative volume assumption is explicit.
122. Scale separation is assessed.
123. Homogenization assumption is explicit.
124. Coarse-graining method is versioned.
125. Upscaling mapping is explicit.
126. Downscaling mapping is explicit.
127. Nonmatching grid mapping is validated.
128. Field mapping preserves declared quantities.
129. Boundary effects are considered.
130. Unresolved degrees of freedom are disclosed.
131. Closure model applicability is explicit.
132. Reduced model source is preserved.
133. Discarded modes/states are disclosed.
134. Reduction error is quantified or unknown.
135. Reduced model extrapolation is restricted.
136. Mass balance is checked where applicable.
137. Energy balance is checked where applicable.
138. Momentum balance is checked where applicable.
139. Charge/material balance is checked where applicable.
140. Storage terms are explicit.
141. Inflow/outflow signs reconcile.
142. Shared interface fluxes reconcile.
143. Open-system exchange is not called violation.
144. Nonconservative coupling is disclosed.
145. Numerical balance residual is not proof of truth.

### G. Coupling method and error
146. Coupling strength is classified.
147. Stiffness is considered.
148. Event-dominated behavior is classified.
149. Algebraic constraints are classified.
150. Explicit coupling stability is assessed.
151. Implicit coupling convergence is assessed.
152. Monolithic solver need is considered.
153. Partitioned solver assumptions are explicit.
154. Waveform relaxation limits are explicit if used.
155. Multirate strategy is versioned.
156. Co-simulation orchestrator is specified.
157. No universal master algorithm is assumed.
158. Component solver error is separate.
159. Communication error is separate.
160. Interpolation error is separate.
161. Spatial mapping error is separate.
162. Coupling iteration error is separate.
163. Initialization error is separate.
164. Model-form error is separate.
165. Scale-bridge error is separate.
166. Iteration residual is explicit.
167. Divergence is detected.
168. Relaxation method is recorded.
169. Failed iteration is preserved.
170. Convergence is not treated as physical validation.

### H. Uncertainty and emergent behavior
171. Parameter uncertainty is preserved.
172. State uncertainty is preserved.
173. Measurement uncertainty is preserved.
174. Boundary uncertainty is preserved.
175. Coupling uncertainty is preserved.
176. Numerical uncertainty is preserved.
177. Structural uncertainty is preserved.
178. Scale-bridge uncertainty is preserved.
179. Shared uncertainty source is identified.
180. Correlation is not assumed absent.
181. Shared input covariance is considered.
182. Common parameter dependence is considered.
183. Feedback dependence is considered.
184. Propagation method is explicit.
185. Distribution assumptions are explicit.
186. Approximation error is disclosed.
187. Incomplete propagation is not reported as precise.
188. Sensitivity path is traceable.
189. Local perturbation is propagated through graph.
190. Isolated component baseline is retained.
191. Coupling-induced oscillation is detected.
192. Resonance/synchronization candidate is detected.
193. Bottleneck propagation is detected.
194. Cascade fixture is bounded and analyzed.
195. Numerical artifact alternative is considered.
196. Boundary-condition alternative is considered.
197. External influence alternative is considered.
198. Emergent behavior is not automatically causal.
199. Rival explanations are retained.
200. Regime change is scoped.

### I. Standards, replacement and governance
201. FMI Model Exchange is distinguished.
202. FMI Co-Simulation is distinguished.
203. FMI Scheduled Execution is distinguished.
204. Capability flags are checked.
205. Unsupported feature is not assumed.
206. FMI compliance is not treated as physical validity.
207. Master orchestration is specified outside FMI interface assumptions.
208. External binaries are not executed by interface inspection alone.
209. Component replacement creates new composite revision.
210. Interface compatibility is checked.
211. Behavioral compatibility is checked separately.
212. State mapping is explicit.
213. Parameter mapping is explicit.
214. Initialization mapping is explicit.
215. Event/clock compatibility is checked.
216. Conservation compatibility is checked.
217. Scale compatibility is checked.
218. Uncertainty compatibility is checked.
219. Historical component version remains bound.
220. Affected composites are identified.
221. Regression replay is required.
222. Composite validation is distinct from component validation.
223. Subsystem validation is distinct from system validation.
224. Independent observations are used where available.
225. Intended-use validation is explicit.
226. Counterexample binds exact composite version.
227. Fault propagation does not authorize actuation.
228. Human approval binds exact version and scope.
229. Component change invalidates affected approval.
230. No canonical promotion occurs automatically.
231. No engineering certification is implied.
232. No production deployment is implied.
233. No physical experiment is executed automatically.
234. No external actuation is authorized.
235. No autonomous self-modification is authorized.
236. Reproducibility manifest binds all components.
237. Coupling and solver configuration are hashed.
238. Resource usage is recorded.
239. Partial result remains partial.
240. Resource exhaustion preserves diagnostic artifacts.
241. Privacy/access restrictions are preserved.
242. Provenance remains with AL-050.
243. Uncertainty semantics remain with AL-107.
244. Generic composition contracts remain with AL-121.
245. World model ownership remains with AL-113.
246. Component model lifecycle remains with AL-272-44.
247. Parameter estimation remains with AL-272-45.
248. Equation discovery remains with AL-272-46.
249. CI is not invoked.
250. Tests are not claimed unless executed.
251. Documentation does not establish implementation.
252. No unsupported benchmark result is claimed.
253. Composite claims disclose component limitations.
254. Composite claims disclose coupling limitations.
255. Approval never transfers automatically to a changed revision.

## 4. Acceptance criteria

- Typed ports reject semantic mismatches even where units match.
- Graph analysis identifies feedback and algebraic loops without confusing all cycles.
- Initialization, temporal synchronization and coupling errors are explicit.
- Scale-bridging and conservation contracts are testable.
- Coupled uncertainty preserves shared dependencies and correlations.
- Emergent behavior is separated from numerical artifacts and causal conclusions.
- FMI capability inspection is distinct from orchestrator design.
- Component replacement triggers new composite version and regression obligations.
- Composite validation is not inferred from component validation.
- All results remain reproducible and human-governed.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 255 specified |
| Composite graph/port contracts | NOT_IMPLEMENTED |
| Coupling graph and loop analysis | NOT_IMPLEMENTED |
| Initialization solver | NOT_IMPLEMENTED |
| Temporal/spatial coupling engine | NOT_IMPLEMENTED |
| Conservation and balance evaluator | NOT_IMPLEMENTED |
| Uncertainty propagation | NOT_IMPLEMENTED |
| Emergence/discrepancy evaluator | NOT_IMPLEMENTED |
| FMI adapter/orchestrator | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Scientific/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
