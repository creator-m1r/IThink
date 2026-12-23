# EXP-179 — AL-272-55 Goal Recognition and Agent Behavior Validation Plan

**Parent:** AL-272-55  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate action interpretation, goal recognition, plan recognition, intention/commitment hypotheses, agent-relative belief modeling, bounded-rationality alternatives, multi-goal and multi-agent reasoning, uncertainty, abstention, privacy and authority boundaries.

All initial fixtures must be synthetic and offline. No live human monitoring, animal intervention, robot actuation or production-machine connection.

## 2. Fixture families

- one action compatible with several goals;
- one goal achieved by multiple plans;
- incomplete and out-of-order action observations;
- misleading action labels and ambiguous actor identity;
- action with unintended side effect;
- action performed by habit or reflex;
- bounded-rational and stochastic action selection;
- exploration and information-seeking;
- false belief and asymmetric information;
- observer knowledge unavailable to observed agent;
- message sent/delivered/received/understood/accepted distinctions;
- multiple simultaneous and hierarchical goals;
- goal blocked, suspended, abandoned or changed;
- successful subgoal with failed terminal goal;
- repeated actions with correlated evidence;
- multi-agent coordination, competition and coincidence;
- shared outcome without shared goal;
- machine/software agent with explicit deterministic policy;
- animal behavior with species/task-specific evidence;
- model-free and model-based recognizers;
- prior and rationality-parameter sensitivity;
- out-of-domain and unknown behavior;
- privacy and authority adversarial cases.

## 3. Validation scenarios

### A. Ontology and evidence
1. Agent identity differs from agent model.
2. Agent model is versioned.
3. Agent class is explicit.
4. Agent class does not imply consciousness.
5. Action observation differs from action hypothesis.
6. Action hypothesis differs from execution.
7. Action label differs from purpose.
8. Goal differs from action.
9. Goal differs from plan.
10. Plan differs from intention.
11. Intention differs from commitment.
12. Preference differs from goal.
13. Belief differs from world fact.
14. Observer knowledge differs from agent knowledge.
15. Inference differs from observation.
16. Prediction differs from observation.
17. Statement is evidence of statement occurrence.
18. Statement is not infallible proof of private state.
19. Narrative is not source evidence.
20. Model output is not canonical fact.
21. Unknown differs from false.
22. Missing evidence differs from negative evidence.
23. Ambiguous goal remains ambiguous.
24. Multiple goals may coexist.
25. Multiple plans may serve one goal.
26. One action may fit multiple goals.
27. One goal may support multiple actions.
28. Action recognition cannot silently create goal certainty.
29. Goal recognition cannot silently create intention certainty.
30. Intention inference cannot create authorization.

### B. Provenance and uncertainty
31. Action observation has source lineage.
32. Goal candidate has evidence links.
33. Plan candidate has evidence links.
34. Intention candidate has evidence links.
35. Belief candidate has evidence links.
36. Preference estimate has model lineage.
37. Inference binds algorithm version.
38. Inference binds schema version.
39. Inference binds agent-model version.
40. Inference records temporal scope.
41. Inference records applicability.
42. Inference records assumptions.
43. Inference records alternatives.
44. Inference records uncertainty.
45. Contradictory evidence remains visible.
46. Negative evidence records coverage.
47. Missing observations do not imply missing actions.
48. Dependent observations are not independent evidence.
49. Evidence quality is not model confidence.
50. Provenance routes through AL-050.
51. Uncertainty routes through AL-107.
52. Hypothesis lifecycle routes through AL-131.
53. World facts route through AL-113.
54. Event records route through AL-272-54.
55. Object identity routes through AL-272-53.
56. Sensor evidence routes through AL-272-52.
57. Spatial context routes through AL-272-51.
58. Memory routes through AL-272-50.
59. Causal claims route through AL-272-38.
60. No parallel evidence store is created.

### C. Goal and plan semantics
61. Goal predicate is typed.
62. Goal has temporal horizon.
63. Goal has applicability.
64. Achievement goal is representable.
65. Maintenance goal is representable.
66. Avoidance goal is representable.
67. Information-seeking goal is representable.
68. Instrumental goal is representable.
69. Hierarchical goal is representable.
70. Compound goal is representable.
71. Conflicting goals are representable.
72. Shared goal requires evidence.
73. Goal may be blocked.
74. Goal may be suspended.
75. Goal may be abandoned.
76. Goal may be superseded.
77. Goal may remain unknown.
78. Completion requires predicate.
79. Completion requires evidence.
80. Inactivity alone does not prove abandonment.
81. Subgoal success does not prove terminal completion.
82. Reachability uses capability.
83. Reachability uses agent-relative belief.
84. Reachability uses environment constraints.
85. Reachability uses resources.
86. Plan has action nodes.
87. Plan has ordering constraints.
88. Plan may be partial order.
89. Plan may be hierarchical.
90. Plan may branch.
91. Plan may include failure branch.
92. Plan may include unobserved steps.
93. Missing steps remain hypotheses.
94. Recognition differs from generation.
95. Deviation does not prove failure.
96. Deviation does not prove irrationality.
97. Alternative plans are retained.
98. Plan is versioned.
99. Preconditions are explicit.
100. Expected effects differ from observed effects.
101. Plan completion differs from goal completion.
102. Updates preserve history.
103. Goal schema is domain-scoped.
104. Schema owner is explicit.
105. Universal goal ontology is not assumed.

### D. Rationality and inference methods
106. Rationality is not universal.
107. Bounded rationality is representable.
108. Habitual behavior is representable.
109. Reactive behavior is representable.
110. Exploratory behavior is representable.
111. Stochastic behavior is representable.
112. Rule-following behavior is representable.
113. Unknown behavior is representable.
114. Inverse planning declares prior.
115. Declares action model.
116. Declares transition model.
117. Declares agent belief assumptions.
118. Declares cost/utility semantics.
119. Declares planning horizon.
120. Declares rationality parameter.
121. Declares observation likelihood.
122. Declares model mismatch.
123. Declares unmodeled-action probability.
124. Parameter uncertainty is preserved.
125. Prior sensitivity is evaluated.
126. Likelihood is not proof of intent.
127. Model-free is not assumption-free.
128. Training-domain dependence is declared.
129. Data leakage is checked.
130. Out-of-domain behavior can abstain.
131. Methods may disagree.
132. Disagreement is retained.
133. Ranking exposes dimensions.
134. Opaque universal score is prohibited.
135. Tie is valid.
136. Abstention is valid.
137. Calibration is evaluated.
138. Confidence is not truth.
139. Model complexity is bounded.
140. Computational budget is declared.

### E. Belief and communication
141. Agent belief is agent-relative.
142. Observer belief is separate.
143. Canonical world state is separate.
144. Agent may hold false belief.
145. False belief is a hypothesis.
146. Belief update requires plausible information access.
147. Availability differs from attention.
148. Attention differs from comprehension.
149. Comprehension differs from acceptance.
150. Sent differs from delivered.
151. Delivered differs from received.
152. Received differs from understood.
153. Understood differs from accepted.
154. Shared environment does not imply shared knowledge.
155. Agents may have asymmetric information.
156. Unobserved information is not attributed as knowledge.
157. Communication has source attribution.
158. Belief revision preserves history.
159. Belief has temporal validity.
160. Belief has access assumptions.
161. Belief may remain unknown.
162. Hidden-state certainty is not asserted.
163. Statement may be strategic or mistaken.
164. Statement truth is evaluated separately.
165. Private mental state is not directly claimed.
166. Observer information does not leak into agent model.
167. Information-set assumptions are explicit.
168. Knowledge attribution is evidence-bound.
169. Communication intent is a hypothesis.
170. Silence does not prove agreement.

### F. Intention, preference and commitment
171. Intention is a hypothesis.
172. Intention has temporal scope.
173. Intention links to goal.
174. Intention links to plan where applicable.
175. Intention cites behavior or statement.
176. One action does not prove enduring intention.
177. Repetition dependence is evaluated.
178. Intention may change.
179. Intention may be suspended.
180. Intention may be abandoned.
181. Intention may be blocked.
182. Intention may remain ambiguous.
183. Commitment differs from preference.
184. Commitment differs from compliance.
185. Persistence is evaluated over time.
186. Interruption is considered.
187. Context change is considered.
188. Inactivity alone does not prove abandonment.
189. Preference estimate is model-specific.
190. Preference is not stable personality.
191. Reward parameter is not direct value observation.
192. Cost uncertainty is retained.
193. Multiple preference models may fit.
194. Confounding is considered.
195. Resource limitation may explain action.
196. Capability limitation may explain action.
197. Environment constraint may explain action.
198. Habit may explain action.
199. Error may explain action.
200. Randomness may explain action.
201. Goal pursuit may fail.
202. Failure does not disprove goal.
203. Success does not prove intended outcome.
204. Action may have side effects.
205. Side effect is not necessarily goal.
206. Goal completion is separately verified.
207. Intention is not consent.
208. Intention is not permission.
209. Intention is not delegation.
210. Intention is not instruction.

### G. Multi-agent and cross-domain
211. Per-agent hypotheses remain separate.
212. Shared outcome does not prove shared goal.
213. Similar actions do not prove coordination.
214. Coordination requires interaction evidence.
215. Cooperation is a hypothesis.
216. Competition is a hypothesis.
217. Conflict is a hypothesis.
218. Misunderstanding is representable.
219. Inconsistency alone does not prove deception.
220. Collective is not one assumed mind.
221. Role is contextual.
222. Membership is time-bounded.
223. Authority is source-grounded.
224. Human model does not automatically apply to animal.
225. Animal model is species/task scoped.
226. Robot model uses controller/interface evidence.
227. Software model uses logs/execution semantics.
228. Machine behavior may be deterministic/stochastic.
229. Physical state is not mental state.
230. Agent class does not imply human-like goals.
231. Transfer routes through AL-272-32.
232. Schema synthesis routes through AL-272-33.
233. Analogy is not identity.
234. Domain mismatch triggers review.
235. Model scope is explicit.

### H. Prediction, verification and governance
236. Candidate goals generate discriminating predictions.
237. Prediction is not observation.
238. Predicted action is not instruction.
239. Counterfactual declares assumptions.
240. Counterfactual does not establish actual intent.
241. Future evidence may revise hypotheses.
242. Prediction error routes through AL-272-37.
243. Causal claims route through AL-272-38.
244. Experiment proposals route through AL-272-39.
245. Information gain routes through AL-272-49.
246. Planning routes through AL-272-34.
247. Resource allocation routes through AL-272-35.
248. Attention routes through AL-272-36.
249. Lifecycle routes through AL-131.
250. Canonical world update routes through AL-113.
251. No automatic goal promotion.
252. No automatic intention promotion.
253. No autonomous plan execution.
254. No autonomous physical intervention.
255. No autonomous sensor activation.
256. No behavior-based authority escalation.
257. Human approval is attributable.
258. Silence is not approval.
259. Approval is scope-bound.
260. Approval cannot prove private intention.
261. Sensitive personal attributes are not inferred.
262. Personality diagnosis is out of scope.
263. Mental-health diagnosis is out of scope.
264. Criminality inference is out of scope.
265. Political/religious/sexual trait inference is out of scope.
266. Human-subject research requires review.
267. Animal intervention requires applicable approval.
268. Safety-critical decisions require independent evidence.
269. Ambiguity leads to clarification/abstention.
270. Privacy constraints apply.
271. Retention follows canonical policy.
272. Model version is immutable.
273. Training provenance is retained.
274. Agent-disjoint split is used where needed.
275. Temporal leakage is checked.
276. Goal-label leakage is checked.
277. Misleading sequences are evaluated.
278. Multiple compatible goals are evaluated.
279. Goal changes are evaluated.
280. Missing observations are evaluated.
281. False beliefs are evaluated.
282. Bounded-rational agents are evaluated.
283. Habitual/reactive agents are evaluated.
284. Failed plans are evaluated.
285. Multi-agent ambiguity is evaluated.
286. Out-of-domain cases are evaluated.
287. Precision and recall are separate.
288. Calibration is reported.
289. Abstention quality is reported.
290. Alternative coverage is evaluated.
291. Explanation is source-linked.
292. Explanation exposes assumptions.
293. Explanation exposes counterevidence.
294. Explanation exposes limitations.
295. Reproducibility binds model/input versions.
296. Resource limits are explicit.
297. Runtime status differs from spec status.
298. Fixtures differ from tests.
299. Tests differ from CI.
300. CI requires authorization.

## 4. Acceptance criteria

- Action, plan, goal and intention outputs are distinct.
- Multiple candidate goals/plans are retained under ambiguity.
- Inverse-planning assumptions and parameters are explicit.
- Agent belief is separate from observer knowledge and world state.
- Rational, bounded, habitual, reactive, exploratory and stochastic models can be compared.
- Goal change, interruption, abandonment and completion are distinct.
- Multi-agent goals are not merged without evidence.
- Inference carries provenance, uncertainty, temporal scope and applicability.
- Predictions are not actions or evidence.
- Intention does not grant consent, authorization or execution authority.
- Sensitive-trait inference and diagnosis remain out of scope.
- Unknown/abstention is supported and evaluated.
- No autonomous execution, canonical promotion or deployment is authorized.

## 5. Execution record

| Component | Status |
|---|---|
| Validation scenarios authored | 300 specified |
| Action interpretation engine | NOT_IMPLEMENTED |
| Goal candidate generator | NOT_IMPLEMENTED |
| Inverse-planning baseline | NOT_IMPLEMENTED |
| Plan recognition engine | NOT_IMPLEMENTED |
| Agent-relative belief model | NOT_IMPLEMENTED |
| Alternative-model evaluator | NOT_IMPLEMENTED |
| Intention/commitment lifecycle integration | NOT_IMPLEMENTED |
| Multi-agent reasoning | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/privacy review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
