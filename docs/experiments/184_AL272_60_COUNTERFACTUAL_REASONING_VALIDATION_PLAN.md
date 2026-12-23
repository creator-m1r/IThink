# EXP-184 — AL-272-60 Counterfactual Reasoning and Alternative-World Simulation Validation Plan

**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Objective

Validate typed what-if requests, immutable baselines, intervention semantics, causal identification, isolated alternative worlds, deterministic simulation, uncertainty propagation, scenario search, comparison, model credibility, governance and reproducibility.

## 2. Fixture contract

Every fixture must specify immutable baseline references and hash; entity/time/population scope; model formalism/version; equations or transition rules; assumptions and identification status; intervention semantics and target; branch lineage; solver and numerical settings; stochastic seed where applicable; resource budget; expected outcome epistemic class; expected uncertainty; expected constraints; expected branch isolation; expected audit trace; and explicit expected abstention/failure behavior.

## 3. Scenario suite

320 individually specified scenarios:

### A. Request, baseline and identity (1–32)
1. **Typed what-if request** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
2. **Missing target outcome** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
3. **Missing time horizon** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
4. **Baseline version resolved** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
5. **Baseline stale** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
6. **Baseline provenance incomplete** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
7. **Parent scenario reference** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
8. **New world ID uniqueness** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
9. **Branch ID collision** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
10. **Branch lineage cycle** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
11. **Scenario scope mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
12. **Population mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
13. **Entity identity ambiguity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
14. **Temporal validity gap** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
15. **Partial baseline snapshot** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
16. **Conflicting baseline claims** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
17. **Unknown baseline state** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
18. **Baseline hash mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
19. **Canonical state read-only** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
20. **Snapshot created from reconstruction** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
21. **Reconstruction uncertainty retained** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
22. **Scenario purpose missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
23. **Output variable undefined** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
24. **Scenario schema upgrade** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
25. **Unsupported request language** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
26. **Query compilation ambiguity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
27. **User-specified alternatives** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
28. **No alternative specified** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
29. **Empty intervention set** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
30. **Scenario request cancellation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
31. **Duplicate request idempotency** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
32. **Cross-project isolation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### B. Intervention semantics (33–64)
33. **Set intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
34. **Shift intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
35. **Remove entity intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
36. **Add event intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
37. **Policy intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
38. **Time-varying intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
39. **Sequence intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
40. **Intervention target absent** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
41. **Target not manipulable** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
42. **Intervention on observed variable** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
43. **Conditioning confused with intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
44. **Treatment version ambiguity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
45. **Intervention units mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
46. **Intervention frame mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
47. **Intervention outside support** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
48. **Intervention violates hard constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
49. **Intervention conflicts with policy** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
50. **Intervention precondition false** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
51. **Intervention start after horizon** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
52. **Overlapping interventions** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
53. **Intervention order matters** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
54. **Intervention interaction** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
55. **Unspecified mechanism invariance** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
56. **Explicit invariant mechanisms** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
57. **Mechanism allowed to respond** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
58. **Exogenous variable intervention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
59. **Endogenous equation replacement** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
60. **Intervention hash stability** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
61. **Intervention changed after approval** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
62. **Intervention request provenance** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
63. **Intervention rollback within branch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
64. **Intervention not applied** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### C. Causal model and identification (65–96)
65. **Valid SCM binding** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
66. **SCM graph cycle** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
67. **Missing structural equation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
68. **Unobserved confounder** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
69. **Selection bias** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
70. **Collider conditioning** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
71. **Mediator adjustment** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
72. **Positivity violation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
73. **Consistency violation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
74. **Interference between units** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
75. **Unidentified estimand** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
76. **Partially identified estimand** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
77. **Identified estimand under assumptions** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
78. **Assumption missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
79. **Assumption contradicted** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
80. **Assumption sensitivity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
81. **Extrapolation beyond support** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
82. **Transportability unproven** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
83. **SCM and potential outcomes aligned** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
84. **SCM and potential outcomes differ** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
85. **Framework conversion unsupported** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
86. **Potential outcome undefined** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
87. **Counterfactual unit mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
88. **Individual versus population estimand** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
89. **Treatment policy differs** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
90. **Time-varying confounding** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
91. **Dynamic treatment regime** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
92. **Causal graph version changed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
93. **Model owner missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
94. **Causal evidence weak** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
95. **Identification status explicit** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
96. **Abstain when unidentified** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### D. World branches and state (97–128)
97. **Copy-on-write branch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
98. **Sibling branch isolation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
99. **Nested branch inheritance** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
100. **Explicit assumption override** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
101. **Unchanged entity shared reference** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
102. **Changed value branch-local** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
103. **Derived event branch-local** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
104. **Branch rollback** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
105. **Branch deletion request** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
106. **Branch archival** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
107. **Parent branch immutable** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
108. **World ID stable** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
109. **Branch sequence deterministic** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
110. **State overlay merge proposal** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
111. **Conflicting branch merge** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
112. **Merge rejected with explanation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
113. **Canonical write attempt blocked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
114. **Hypothetical event not episodic fact** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
115. **Branch-local entity identity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
116. **Branch-local relation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
117. **Branch temporal state** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
118. **Branch snapshot hash** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
119. **Branch provenance chain** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
120. **Branch state reconstruction** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
121. **Partial overlay recovery** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
122. **Branch crash recovery** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
123. **Branch concurrent access** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
124. **Branch permission boundary** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
125. **Branch export/import** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
126. **Branch corruption detection** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
127. **Branch version mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
128. **Branch isolation audit** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### E. Simulation and dynamics (129–160)
129. **Finite-state simulation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
130. **Rule-based simulation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
131. **Discrete-event simulation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
132. **ODE simulation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
133. **PDE adapter boundary** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
134. **Hybrid state transition** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
135. **Delayed system** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
136. **Sampled-data system** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
137. **Event ordering** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
138. **Simultaneous event resolution** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
139. **Initial condition missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
140. **Boundary condition missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
141. **Solver tolerance declared** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
142. **Step-size sensitivity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
143. **Numerical convergence** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
144. **Numerical divergence** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
145. **Stiff system detection** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
146. **Conservation invariant** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
147. **Dimensional consistency** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
148. **Floating-point reproducibility** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
149. **Solver version changed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
150. **Time horizon truncated** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
151. **Event queue overflow** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
152. **Zero-time event loop** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
153. **Non-terminating simulation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
154. **Checkpoint/resume deterministic** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
155. **Simulation cancellation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
156. **Partial output preserved** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
157. **Simulation failure typed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
158. **Simulation trace complete** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
159. **Deterministic replay** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
160. **CPU budget exhaustion** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### F. Uncertainty and stochasticity (161–192)
161. **Parameter uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
162. **Measurement uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
163. **Initial-state uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
164. **Structural uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
165. **Exogenous stochasticity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
166. **Sampling variability** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
167. **Numerical error** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
168. **Identification uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
169. **Extrapolation uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
170. **Correlated parameters** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
171. **Uncertainty dependence preserved** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
172. **Distribution family assumption** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
173. **Distribution unsupported** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
174. **Random seed recorded** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
175. **RNG version recorded** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
176. **Replicate count insufficient** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
177. **Monte Carlo convergence** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
178. **Rare event sampling** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
179. **Variance reduction method** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
180. **Stochastic replay** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
181. **Aleatoric/epistemic distinction** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
182. **Uncertainty propagation through branch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
183. **Interval-valued parameter** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
184. **Bounds-only uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
185. **Missing uncertainty metadata** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
186. **Sensitivity to prior** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
187. **Sensitivity to likelihood** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
188. **Model ensemble disagreement** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
189. **Distribution shift** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
190. **Out-of-range input** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
191. **Uncertainty not collapsed to scalar** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
192. **Unknown uncertainty remains explicit** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### G. Generation, search and constraints (193–224)
193. **Single alternative generation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
194. **Parameter grid** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
195. **Rule-generated branch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
196. **User-defined branch list** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
197. **Combinatorial explosion estimate** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
198. **Branch budget limit** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
199. **Hard constraint pruning** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
200. **Soft objective ranking** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
201. **Dominance proof** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
202. **Pareto alternatives retained** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
203. **Pruned branch audit** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
204. **Pruning rule version** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
205. **Branch cap reached** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
206. **Search interrupted** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
207. **Search resumed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
208. **Infeasible branch preserved** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
209. **Constraint conflict** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
210. **Constraint propagation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
211. **Physical constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
212. **Logical constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
213. **Temporal constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
214. **Resource constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
215. **Safety constraint** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
216. **Constraint units mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
217. **Constraint solver unknown** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
218. **Constraint solver timeout** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
219. **No feasible branch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
220. **All branches feasible** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
221. **Duplicate branch detection** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
222. **Symmetry reduction justified** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
223. **Preferred narrative not used for pruning** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
224. **Branch-generation provenance** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### H. Comparison, attribution and decisions (225–256)
225. **Baseline-alternative comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
226. **Mismatched estimands** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
227. **Mismatched time horizons** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
228. **Mismatched populations** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
229. **Unit alignment** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
230. **Output variable missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
231. **Absolute difference** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
232. **Relative difference** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
233. **Risk ratio** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
234. **Distribution comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
235. **Interval comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
236. **Effect attribution under assumptions** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
237. **Non-causal attribution rejected** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
238. **Outcome trajectory comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
239. **Constraint satisfaction comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
240. **Multi-objective comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
241. **Pareto frontier** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
242. **Utility missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
243. **Utility conflict** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
244. **Weights sensitivity** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
245. **Ranking instability** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
246. **Scenario ranking reversal** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
247. **Model disagreement across branches** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
248. **Alternative explanations retained** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
249. **Decision threshold undefined** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
250. **Decision abstention** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
251. **Value of information request** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
252. **Expected loss comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
253. **Cost/resource comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
254. **Robust decision under uncertainty** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
255. **No single winner** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
256. **Recommendation not authorization** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### I. Verification, validation and credibility (257–288)
257. **Equation unit test** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
258. **Analytical benchmark** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
259. **Independent implementation comparison** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
260. **Property-based test** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
261. **Metamorphic simulation test** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
262. **Conservation check** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
263. **Solver convergence test** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
264. **Numerical error estimate** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
265. **Code verification evidence** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
266. **Solution verification evidence** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
267. **Validation dataset independent** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
268. **Validation dataset leaked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
269. **Validation population mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
270. **Validation regime mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
271. **Out-of-time validation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
272. **Calibration assessment** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
273. **Residual diagnostics** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
274. **Known failure mode triggered** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
275. **Validation inconclusive** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
276. **Validation failed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
277. **Model purpose defined** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
278. **Model scope defined** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
279. **Input pedigree recorded** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
280. **Assumptions disclosed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
281. **Uncertainty report complete** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
282. **Robustness assessment** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
283. **Use history available** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
284. **Model credibility by intended use** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
285. **Model version changed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
286. **Validation invalidation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
287. **No global credibility score** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
288. **Simulation not physical experiment** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

### J. Lifecycle, governance and reproducibility (289–320)
289. **Scenario draft** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
290. **Scenario ready** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
291. **Scenario running** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
292. **Scenario completed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
293. **Scenario failed** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
294. **Scenario invalidated** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
295. **Scenario superseded** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
296. **Scenario archived** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
297. **Human review required** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
298. **Approval bound to hashes** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
299. **Approval expired** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
300. **Model changed after approval** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
301. **Baseline changed after approval** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
302. **Policy changed after approval** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
303. **Human approval absent** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
304. **Self-approval blocked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
305. **Physical actuation blocked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
306. **External tool action blocked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
307. **Production control blocked** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
308. **Cross-domain transfer unvalidated** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
309. **Transfer mapping required** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
310. **Scenario package export** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
311. **Scenario package import** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
312. **Artifact hash mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
313. **Dependency missing** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
314. **Replay read-only** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
315. **Replay environment mismatch** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
316. **Resource budget enforcement** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
317. **Fair scheduling** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
318. **Checkpoint corruption** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
319. **Audit trail tampering** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.
320. **Derived output invalidation** — fixture: deterministic synthetic baseline, intervention, model and branch lineage; oracle: expected status, output class, uncertainty, provenance, isolation and audit trace.

## 4. Acceptance criteria

- Baseline facts and hypothetical branches remain strictly separated.
- Interventions differ from conditioning and ordinary observations.
- Causal identification assumptions are explicit.
- SCM and potential-outcome semantics are not conflated.
- Every branch is reproducible and isolated.
- Simulation output is never treated as real-world observation.
- Verification, validation and uncertainty are independently reported.
- Numerical and stochastic controls are traceable.
- Scenario comparisons use aligned estimands and scopes.
- Pruning, ranking and abstention are explainable.
- No real-world action or canonical state mutation occurs.

## 5. Execution status

| Component | Status |
|---|---|
| Request compiler | NOT_IMPLEMENTED |
| Baseline resolver | NOT_IMPLEMENTED |
| World branch registry | NOT_IMPLEMENTED |
| Intervention evaluator | NOT_IMPLEMENTED |
| Causal model binding | NOT_IMPLEMENTED |
| Simulation adapters | NOT_IMPLEMENTED |
| Uncertainty propagation | NOT_IMPLEMENTED |
| Scenario search | NOT_IMPLEMENTED |
| Comparison engine | NOT_IMPLEMENTED |
| V&V credibility manager | NOT_IMPLEMENTED |
| Reproducibility packager | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
