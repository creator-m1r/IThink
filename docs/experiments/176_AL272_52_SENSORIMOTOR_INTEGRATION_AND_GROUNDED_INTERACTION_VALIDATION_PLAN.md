# EXP-176 — AL-272-52 Sensorimotor Integration and Grounded Interaction Validation Plan

**Parent:** AL-272-52  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate the observation-to-state-to-action-proposal-to-authorized-execution-to-outcome-verification lifecycle, including multimodal causal association, uncertainty, sensor health, temporal synchronization, action consequence models, simulation/reality boundaries, approval scope, safe-stop routing, replay and governed learning proposals.

## 2. Fixture families

- multi-modal observations with shared/different clocks;
- clock offset, drift, jitter, missing and out-of-order events;
- sensor health: healthy, degraded, stale, saturated, blocked, uncalibrated, disconnected;
- calibrated and uncalibrated camera, microphone, force, inertial, range and process sensors;
- common-cause and separate-cause observation pairs;
- correlated sensors and duplicated upstream feeds;
- conflicting modalities and perceptual aliases;
- missing, stale and partially observable state estimates;
- action proposals with valid/invalid preconditions, units and target identity;
- action models with applicability limits, delays, side effects and uncertainty;
- simulated and real observation records with intentionally similar payloads;
- approvals with changed hashes, parameters, assets, expiry and revocation;
- runtime records for accepted, running, completed, failed, aborted and safe-stopped actions;
- outcomes: verified success/failure, partial, unconfirmed, measurement failure and unknown;
- replay attempts and attempted dispatch during replay;
- resource exhaustion, deadline miss, delayed feedback and repeated-trigger loops;
- privacy-denied sensor access and external-service authorization failures.

## 3. Validation scenarios

### A. Observation provenance and sensor integrity
1. Observation has immutable identity.
2. Observation binds source identity.
3. Observation declares modality.
4. Original capture timestamp is retained.
5. Source clock is identified.
6. Capture and ingestion times remain distinct.
7. Capture and processing times remain distinct.
8. Decision time remains distinct.
9. Execution time remains distinct.
10. Timestamp uncertainty is retained.
11. Raw observation is distinct from extracted feature.
12. Feature is distinct from interpretation.
13. Interpretation is distinct from canonical fact.
14. Raw payload hash mismatch is detected.
15. Missing source provenance blocks canonical use.
16. Missing units are detected for quantitative observation.
17. Missing coordinate frame is detected for spatial observation.
18. Calibration revision is retained.
19. Sensor configuration revision is retained.
20. Sensor health is time-bound.
21. Unknown health is not treated as healthy.
22. Stale sensor is flagged.
23. Saturated sensor is flagged.
24. Blocked/occluded sensor is flagged where detectable.
25. Disconnected sensor is flagged.
26. Uncalibrated sensor is not silently trusted.
27. Missing observation is not interpreted as negative observation.
28. Measurement failure is distinct from absence.
29. Privacy classification is preserved.
30. Unauthorized acquisition is denied.
31. Camera access requires applicable authority.
32. Microphone access requires applicable authority.
33. Data retention policy is preserved.
34. Source identity does not imply correctness.
35. Imported sensor data remains untrusted until validated.

### B. Time, synchronization and multimodal association
36. Different source clocks are represented.
37. Clock offset is estimated or marked unknown.
38. Clock drift is represented.
39. Jitter is represented.
40. Synchronization window is task-specific.
41. Universal fixed synchronization window is rejected.
42. Late observation retains capture time.
43. Out-of-order observation does not rewrite event history.
44. Duplicate observation is detected.
45. Duplicate upstream feed is not counted as independent sensor.
46. Shared timestamp does not prove common cause.
47. Spatial proximity does not prove common cause.
48. Similar signal pattern does not prove common cause.
49. Same-source hypothesis is generated where supported.
50. Separate-source hypothesis is preserved.
51. Common environmental cause is considered.
52. Correlated sensor artifact is considered.
53. Self-generated action consequence is considered.
54. Unknown association remains possible.
55. Temporal compatibility is evaluated.
56. Spatial compatibility is evaluated.
57. Calibration compatibility is evaluated.
58. Sensor dependence is evaluated.
59. Perceptual aliasing remains explicit.
60. Association confidence/uncertainty is preserved.
61. Alternative associations remain available.
62. Fusion does not erase source-specific records.
63. Fusion inputs are immutable and inspectable.
64. Fusion output binds exact input set.
65. Fusion method/version is recorded.
66. Correlated sensors are not treated as independent.
67. Incompatible units are not averaged.
68. Incompatible coordinate frames are not averaged.
69. No-fusion is an allowed outcome.
70. Fusion may be deferred for more evidence.
71. Majority vote does not automatically resolve conflict.
72. Conflict diagnosis checks clock alignment.
73. Conflict diagnosis checks calibration.
74. Conflict diagnosis checks sensor health.
75. Conflict diagnosis checks occlusion and context.

### C. State estimation, uncertainty and ownership
76. State estimate has immutable revision identity.
77. State estimate binds observation set.
78. State estimate binds model version.
79. State estimate binds frame and units.
80. State estimate preserves uncertainty.
81. Missing state dimensions are explicit.
82. Stale state dimensions are explicit.
83. Blind spots are explicit where known.
84. Multiple state hypotheses can be retained.
85. State estimate is not ground truth by default.
86. Model-generated feature is not independent evidence.
87. World-state update routes through AL-113.
88. Spatial state routes through AL-272-51.
89. Uncertainty routes through AL-107.
90. Provenance routes through AL-050.
91. Attention routes through AL-272-36.
92. Goal decomposition routes through AL-272-34.
93. Prediction routes through AL-272-37.
94. Causal inference routes through AL-272-38.
95. Memory routes through AL-272-50.
96. No duplicate canonical world model is created.
97. No duplicate evidence store is created.
98. No duplicate uncertainty store is created.
99. Contradictory estimates remain visible.
100. Stale estimate cannot silently authorize action.

### D. Affordance and action proposal
101. Affordance binds agent/tool configuration.
102. Affordance binds environment context.
103. Affordance binds action family.
104. Affordance has applicability envelope.
105. Affordance uncertainty is preserved.
106. Semantic object label alone does not prove affordance.
107. Tool identity is explicit.
108. Tool configuration revision is explicit.
109. Tool calibration is explicit.
110. Tool health is explicit.
111. Tool attachment state is explicit.
112. Tool change invalidates affected action assumptions.
113. Action proposal has immutable identity.
114. Action proposal has version.
115. Action proposal binds goal.
116. Action proposal binds target identity.
117. Action proposal binds environment.
118. Action proposal binds exact parameters.
119. Parameter units are explicit.
120. Preconditions are explicit.
121. Required capabilities are explicit.
122. State assumptions are explicit.
123. Predicted effects are explicit.
124. Side effects are explicit where known.
125. Duration and horizon are explicit.
126. Resource cost is explicit.
127. Reversibility is assessed.
128. Rollback/compensation semantics are explicit where applicable.
129. Failure modes are recorded.
130. Expiry is explicit.
131. Invalidation conditions are explicit.
132. Verification contract is mandatory.
133. Action class is explicit.
134. Action class is not treated as risk score.
135. Risk is assessed separately.
136. Authority is assessed separately.
137. Action preconditions are checked.
138. Out-of-domain action model blocks or escalates for review.
139. Changed environment invalidates affected assumptions.
140. Changed tool configuration invalidates affected assumptions.
141. Action hypothesis alternatives are retained.
142. Active perception is represented as an action proposal.
143. Active perception checks privacy constraints.
144. Active perception checks resource constraints.
145. Observation request does not imply data availability.

### E. Consequence prediction and simulation boundary
146. Effect model has version.
147. Effect model declares applicability.
148. Effect model declares preconditions.
149. Effect model declares affected variables.
150. Effect model declares uncertainty.
151. Effect model declares delay and duration.
152. Effect model declares side effects.
153. Effect model declares reversibility.
154. Effect model declares predicted observations.
155. Effect model preserves counterexamples.
156. Intended effect differs from predicted effect.
157. Predicted effect differs from runtime report.
158. Runtime report differs from observed effect.
159. Observed effect differs from verified outcome.
160. Predicted change does not prove causation.
161. Simulation binds model revision.
162. Simulation binds initial conditions.
163. Simulation binds parameters.
164. Simulation binds solver and timestep where relevant.
165. Simulation binds numerical tolerance.
166. Omitted physics is declared.
167. Simulated state is explicitly tagged.
168. Simulated observation is not physical observation.
169. Simulated outcome is not physical evidence.
170. Simulation success does not prove physical safety.
171. Simulation success does not prove real-world success.
172. Model-form mismatch is considered.
173. Parameter uncertainty is considered.
174. Sensor mismatch is considered.
175. Actuator mismatch is considered.
176. Latency mismatch is considered.
177. Environment variation is considered.
178. Static CAD is not automatically a digital twin.
179. Twin asset identity is explicit.
180. Twin synchronization evidence is explicit.

### F. Authority, dispatch and runtime events
181. Approval binds exact action hash.
182. Approval binds action version.
183. Approval binds target asset/environment.
184. Approval binds allowed operation.
185. Approval binds parameter bounds.
186. Approval binds duration bounds.
187. Approval binds approver/operator.
188. Approval binds policy revision.
189. Approval binds expiry.
190. Approval binds revocation conditions.
191. Approval binds execution adapter.
192. Changed action hash invalidates approval.
193. Changed parameters invalidate approval unless explicitly covered.
194. Changed target invalidates approval.
195. Expired approval is invalid.
196. Revoked approval is invalid.
197. Silence is not approval.
198. Ambiguous approval is not approval.
199. Successful simulation is not approval.
200. Prior execution is not approval for replay.
201. Failed action does not authorize escalation.
202. Physical action requires independent authority.
203. Hazardous action requires applicable safety review.
204. Dispatch requires valid scoped approval.
205. Dispatch binds exact approved proposal.
206. Runtime identity is recorded.
207. Runtime acceptance differs from completion.
208. Runtime completion report is not verified success.
209. Runtime failure report is preserved.
210. Runtime abort is preserved.
211. Safe-stop event is preserved.
212. Actual parameters are recorded.
213. Start/end events are recorded.
214. Duplicate dispatch is prevented or identified.
215. Retry has new attempt identity.
216. Retry does not overwrite previous attempt.
217. Stop request is not proof that motion stopped.
218. Stop confirmation requires runtime evidence.
219. Cognitive loop is not the safety controller.
220. No autonomous physical actuation is authorized.

### G. Outcome verification, diagnosis and learning
221. Outcome observation has separate identity.
222. Outcome observation binds source.
223. Outcome observation binds timestamp.
224. Outcome observation binds method.
225. Outcome observation binds tolerance.
226. Verification contract declares predicates.
227. Verification contract declares deadline.
228. Verification contract declares evidence requirements.
229. Verification contract declares partial-success semantics.
230. Verification contract declares inconclusive criteria.
231. Independent evidence is used where required.
232. Verified success requires evidence.
233. Verified failure requires evidence.
234. Partial success is distinct.
235. Outcome unconfirmed is distinct.
236. Measurement failure is distinct.
237. Execution failure is distinct.
238. Authority failure is distinct.
239. Environment changed is distinct.
240. Model mismatch is distinct.
241. Unknown outcome remains possible.
242. Missing feedback is not success.
243. Measurement failure is not action failure.
244. Runtime-reported success alone is insufficient.
245. Prediction error differs from execution error.
246. Execution error differs from sensor error.
247. Sensor error differs from state-estimation error.
248. State-estimation error differs from causal-model error.
249. Prediction comparison binds action version.
250. Prediction comparison binds model revision.
251. Prediction comparison binds observation set.
252. Prediction evaluation routes through AL-272-37.
253. Discrepancy diagnosis routes through AL-130.
254. Causal diagnosis routes through AL-272-38.
255. Alternative explanations are preserved.
256. Sensor drift is considered.
257. Confounding is considered.
258. Environmental change is considered.
259. Model applicability change is considered.
260. Learning proposal binds evidence lineage.
261. Learning proposal preserves negative outcomes.
262. Learning proposal declares applicability.
263. Learning proposal declares regression obligations.
264. Learning proposal declares holdout requirements.
265. Learning proposal does not mutate canonical model.
266. Learning proposal does not promote skill.
267. No autonomous policy mutation occurs.
268. No autonomous controller gain update occurs.
269. No autonomous threshold update occurs.
270. No action privilege expansion occurs.

### H. Memory, replay, resources and safety
271. Episode links observations.
272. Episode links state estimate revisions.
273. Episode links action proposal.
274. Episode links authority record.
275. Episode links runtime events.
276. Episode links predictions.
277. Episode links outcome observations.
278. Episode links verification report.
279. Episode links discrepancy and learning proposal.
280. Privacy/retention policy is preserved.
281. Historical replay is read-only.
282. Historical replay cannot dispatch action.
283. Re-execution requires fresh state.
284. Re-execution requires fresh policy check.
285. Re-execution requires new authorization.
286. Replay preserves original event order.
287. Replay distinguishes reconstruction from execution.
288. Access to historical sensor data is governed.
289. Retention expiry is respected.
290. Resource budget is explicit.
291. Compute budget is bounded.
292. Storage budget is bounded.
293. Network budget is bounded.
294. Latency budget is explicit.
295. Deadline miss behavior is explicit.
296. Hard real-time guarantees are not claimed without evidence.
297. Resource exhaustion causes defined degradation/abstention.
298. Safety monitoring cannot be starved by low-priority reasoning.
299. Feedback loops have termination conditions.
300. Self-triggering loops are bounded.
301. Oscillation/chattering checks exist where relevant.
302. Learned policy is not assumed stable.
303. Simulation controller is not assumed safe on hardware.
304. Human override is available where required.
305. Safe-state semantics belong to external system.
306. Every transition is auditable.
307. Every transition records actor/authority.
308. Every transition records preconditions.
309. Every transition records failure/abstention path.
310. Mandatory stages cannot be silently skipped.
311. Retries are bounded.
312. Cancellation is represented.
313. Expiry is represented.
314. Invalidated proposal cannot execute.
315. Approval cannot be reused for different hash.
316. Fresh state is checked before dispatch.
317. External API action is separately authorized.
318. Connector/runtime result is evidence with provenance.
319. Every abstention has reason code.
320. Every unresolved conflict remains visible.
321. No physical experiment is initiated by this specification.
322. No external sensor is accessed without authority.
323. No machine is actuated by this specification.
324. No safety-critical operation bypasses independent gates.
325. Implementation, fixtures, tests and CI status are reported separately.

## 4. Acceptance criteria

- Observation, interpretation, estimate and canonical fact are distinct.
- Multimodal association preserves competing common-cause hypotheses.
- Fusion accounts for source reliability, timing, calibration and dependence.
- Action proposals are immutable, bounded and tied to exact consequences and verification.
- Simulation and physical evidence cannot be confused.
- Approval is hash-, target-, parameter-, policy- and expiry-bound.
- Runtime completion is distinct from verified outcome.
- Historical replay cannot execute.
- Learning remains a governed proposal.
- Safety authority remains independent.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 325 specified |
| Observation/synchronization engine | NOT_IMPLEMENTED |
| Multimodal association/fusion | NOT_IMPLEMENTED |
| State-estimation integration | NOT_IMPLEMENTED |
| Action proposal/effect model engine | NOT_IMPLEMENTED |
| Approval-scope validator | NOT_IMPLEMENTED |
| Runtime event/verification integration | NOT_IMPLEMENTED |
| Simulation/reality boundary validator | NOT_IMPLEMENTED |
| Replay and learning-proposal integration | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/safety review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
