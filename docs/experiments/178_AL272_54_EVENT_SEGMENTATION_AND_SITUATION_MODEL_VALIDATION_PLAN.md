# EXP-178 — AL-272-54 Event Segmentation and Situation Model Validation Plan

**Parent:** AL-272-54  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate event segmentation, event-instance correlation, lifecycle interpretation, temporal relations, hierarchical event composition, process conformance and continuous situation modeling under complete, incomplete, asynchronous, concurrent, ambiguous and contradictory evidence.

The plan explicitly tests false/missed boundaries, lifecycle errors, event fragmentation/overmerge, partial ordering, clock errors, situation-model staleness and narrative provenance.

## 2. Fixture families

- continuous streams with stable state and gradual transitions;
- abrupt object, actor, action, goal and context changes;
- prediction error without meaningful event boundary;
- meaningful boundary with low prediction error;
- sensor noise, dropout, clock drift and delayed records;
- event start, phase transitions, completion and postcondition verification;
- scheduled/commanded activity that never starts;
- suspension, resume, restart, abort, cancellation and failure;
- repeated event types with distinct instances;
- overlapping and concurrent events;
- nested parent/child events and composite events;
- shared participants/resources;
- uncertain timestamps and partial-order event traces;
- duplicate, missing and out-of-order process logs;
- process variants and unexpected legitimate steps;
- false/missed process steps and insufficient logging;
- context shifts while situation persists;
- event boundaries while situation remains continuous;
- situation closure and later reopening;
- multiple competing situation hypotheses;
- historical replay with old/new schema versions;
- narrative reconstruction with observed, inferred and unknown segments;
- resource-limited incremental updates and dependency invalidation.

## 3. Validation scenarios

### A. Event ontology and provenance
1. Observation differs from event marker.
2. Event marker differs from event process.
3. Event process differs from event instance.
4. Event instance differs from event type.
5. Event type differs from process template.
6. Template is not execution evidence.
7. Narrative is a derived view.
8. Narrative does not replace source record.
9. Event instance identity is scoped.
10. Repeated event type creates distinct candidate instances.
11. Event may have multiple participants.
12. Participant may have context-specific role.
13. Role attribution binds evidence.
14. Actor attribution binds source.
15. Object identity routes through AL-272-53/AL-113.
16. Spatial context routes through AL-272-51.
17. Sensor evidence routes through AL-272-52.
18. Provenance routes through AL-050.
19. Uncertainty routes through AL-107.
20. Unknown fields remain explicit.
21. Missing fields are not defaulted to certainty.
22. Assumption differs from inference.
23. Inference differs from observation.
24. Prediction differs from observation.
25. Human report retains attribution.
26. Machine log retains source identity.
27. Derived record binds algorithm version.
28. Derived record binds schema version.
29. Derived record binds input references.
30. Correction preserves history.
31. Original observation remains immutable.
32. Hypothesis may be rejected.
33. Hypothesis may remain ambiguous.
34. Hypothesis may be unobservable.
35. Confidence is not universal truth.
36. Occurrence differs from report.
37. Report may be delayed.
38. Record may be duplicated.
39. Source may be incomplete.
40. Applicability is explicit.

### B. Event boundary detection
41. Boundary begins as hypothesis.
42. Boundary may be interval-valued.
43. Boundary may be gradual.
44. Boundary may be ambiguous.
45. Boundary may depend on task/context.
46. Prediction error alone does not force boundary.
47. Visual cut alone does not force semantic boundary.
48. Timestamp gap alone does not prove boundary.
49. Process log alone does not prove physical transition.
50. External state cue is represented.
51. Goal cue is represented separately.
52. Actor cue is represented separately.
53. Action cue is represented separately.
54. Process phase cue is represented separately.
55. Context cue is represented separately.
56. Prediction error cue is represented separately.
57. Sensor interruption cue is represented separately.
58. Cue reliability is evaluated.
59. Cue correlation is considered.
60. Correlated cues are not independent witnesses.
61. Threshold is versioned.
62. Threshold applicability is declared.
63. Confounder is retained.
64. Alternative explanation is retained.
65. Onset uncertainty is preserved.
66. Offset uncertainty is preserved.
67. Gradual transition can overlap event models.
68. One event can contain multiple phase transitions.
69. Boundary revision creates new version.
70. Historical segmentation is retained.
71. Split/merge does not rewrite observations.
72. Boundary detector has resource limit.
73. Boundary detector can abstain.
74. False boundary is measurable.
75. Missed boundary is measurable.
76. Boundary timing error is measurable.
77. Annotation uncertainty is considered.
78. Domain-specific definition is explicit.
79. Universal threshold is not assumed.
80. Fixed windows are not the only segmentation method.

### C. Lifecycle and phase
81. Lifecycle states are domain-scoped.
82. Proposed differs from scheduled.
83. Scheduled differs from ready.
84. Ready differs from active.
85. Start candidate differs from confirmed active.
86. Active differs from completed.
87. Completion candidate differs from verified completion.
88. Completed unverified differs from completed verified.
89. Suspended differs from aborted.
90. Aborted differs from cancelled.
91. Failed differs from unknown.
92. Expired differs from completed.
93. Transition requires declared rule.
94. Transition binds evidence.
95. Invalid transition remains diagnosable.
96. Phase is typed.
97. Phase order is schema-specific.
98. Phases may be nested.
99. Phases may overlap where permitted.
100. Phase transition has temporal bounds.
101. Start command does not prove execution.
102. Schedule does not prove execution.
103. Resource assignment does not prove start.
104. Start evidence binds source.
105. Completion evidence binds source.
106. Completion criteria are explicit.
107. Postcondition differs from completion marker.
108. Success differs from completion.
109. Failed outcome may follow completed execution.
110. Completion verification may be unknown.
111. Suspension preserves instance only with support.
112. Resume link binds evidence.
113. Restart may create new instance.
114. Abort preserves partial effects.
115. Cancellation has authority semantics.
116. Failure cause may be unknown.
117. Repeated type does not imply same instance.
118. Instance ID is not ambiguously reused.
119. Lifecycle history is append-only.
120. Correction preserves prior state.

### D. Temporal relations
121. Event time differs from observation time.
122. Observation time differs from ingestion time.
123. Ingestion differs from processing time.
124. Processing differs from decision time.
125. Valid time is explicit.
126. Source clock is explicit.
127. Clock drift is represented.
128. Timestamp uncertainty is represented.
129. Out-of-order arrival preserves source time.
130. Duplicate markers are detectable.
131. Missing marker does not prove absent event.
132. Interval endpoint may be uncertain.
133. Duration may be measured.
134. Duration may be bounded.
135. Duration may be estimated.
136. Duration may be unknown.
137. Missing end marker does not imply infinite duration.
138. Missing end marker does not imply completion.
139. Before/after is temporal, not causal.
140. Temporal succession does not prove cause.
141. Overlap is representable.
142. Meets is representable.
143. During is representable.
144. Starts is representable.
145. Finishes is representable.
146. Equals is representable where supported.
147. Interval relation may be ambiguous.
148. Partial order is preserved.
149. Total order is not forced.
150. Concurrency is representable.
151. Shared participant does not force serial order.
152. Event correlation binds instance reference.
153. Heuristic correlation preserves alternatives.
154. Correlation confidence is not identity proof.
155. Temporal constraints are versioned.
156. Clock correction preserves raw timestamps.
157. Duration is not inferred from unrelated records.
158. Ordering accounts for clock uncertainty.
159. Event time may be interval.
160. Timebase/timezone is explicit where relevant.

### E. Hierarchy and situation
161. Event hierarchy has parent/child links.
162. Parent has independent identity.
163. Child has independent identity.
164. Composite has own semantics.
165. Composite has own completion criteria.
166. Composite has own verification obligations.
167. Parent interval respects declared child relations.
168. Child events may overlap where allowed.
169. Child events may be concurrent.
170. Hierarchy does not force serial order.
171. Nesting differs from causality.
172. Situation differs from event.
173. Situation may contain multiple events.
174. Situation may persist across boundaries.
175. Boundary does not automatically close situation.
176. Snapshot is versioned.
177. Snapshot binds evidence.
178. Snapshot preserves unknowns.
179. Snapshot distinguishes observed/inferred.
180. Snapshot distinguishes assumed/predicted.
181. Situation delta is typed.
182. Unchanged state is not newly observed.
183. Continuity is evaluated component-wise.
184. Context shift is explicit.
185. Goal change requires evidence.
186. Process regime change requires evidence.
187. Operating mode change requires evidence.
188. Update preserves unaffected context.
189. Update tracks dependency invalidation.
190. Alternative situation models are allowed.
191. One narrative is not forced.
192. Closure requires domain rule.
193. Lack of observation does not prove closure.
194. Situation can be reopened.
195. Reopening preserves prior closure decision.
196. Situation versions are immutable.
197. Situation model does not replace AL-113.
198. No parallel entity registry is created.
199. Summary links underlying events.
200. Summary preserves unresolved questions.

### F. Process and conformance
201. Process template is versioned.
202. Template has applicability.
203. Template is not execution evidence.
204. Process instance has scoped identity.
205. Instance binds template revision.
206. Instance binds event lineage.
207. Activity instance links lifecycle markers.
208. Explicit correlation IDs are preferred.
209. Heuristic correlation remains hypothesis.
210. Missing log has multiple explanations.
211. Missing log does not prove skipped activity.
212. Unexpected event has multiple explanations.
213. Unexpected event does not automatically mean error.
214. Conformance status is explicit.
215. Deviation is evidence-bound.
216. Insufficient logging differs from nonconformance.
217. Not applicable differs from not evaluated.
218. Process variant is representable.
219. Process discovery yields candidate model.
220. Frequent sequence does not prove cause.
221. Process model has data-quality assumptions.
222. Process model has logging assumptions.
223. Event classifier version is retained.
224. Activity correlation method is retained.
225. Resource attribution is evidence-bound.
226. Actor attribution is evidence-bound.
227. Command is not completion evidence.
228. Machine status is not automatically process outcome.
229. Duration accounts for suspension.
230. Waiting time differs from execution time.
231. Reassignment differs from resume.
232. Withdrawal differs from cancellation.
233. Autoskip differs from manual skip.
234. Abort differs from failure.
235. Process lifecycle preserves transitions.
236. Conformance may remain ambiguous.
237. Template mismatch routes to diagnosis.
238. Schema changes are versioned.
239. Historical conformance binds historical template.
240. Process learning does not auto-mutate canonical procedure.

### G. Prediction, causality and memory
241. Prediction differs from observation.
242. Prediction error differs from boundary.
243. Prediction model is versioned.
244. Applicability is declared.
245. Discrepancy has typed alternatives.
246. Sensor error differs from environment change.
247. Model mismatch differs from process variant.
248. Goal transition differs from sensor anomaly.
249. Causality routes through AL-272-38.
250. Temporal order alone does not establish cause.
251. Intervention claim requires authority.
252. Causal assumptions are explicit.
253. Alternative causes are retained.
254. Event memory routes through AL-272-50.
255. Provenance routes through AL-050.
256. Uncertainty routes through AL-107.
257. Attention routes through AL-272-36.
258. Planning routes through AL-272-34.
259. Metareasoning routes through AL-272-35.
260. Information acquisition routes through AL-272-49.
261. Event summary is derived.
262. Summary links exact sources.
263. Reconstruction marks observed segments.
264. Reconstruction marks inferred segments.
265. Reconstruction marks interpolated gaps.
266. Reconstruction marks assumptions.
267. Reconstruction marks unknown portions.
268. Replay is read-only.
269. Replay uses historical algorithm versions.
270. Replay preserves schema versions.
271. Replay does not access live sensors.
272. Replay does not dispatch actions.
273. New segmentation creates new derived version.
274. Historical segmentation is not overwritten.
275. Narrative reconstruction is not source evidence.
276. Repeated summaries do not increase evidence strength.
277. Memory consolidation is governed.
278. Retention follows policy.
279. Sensitive access is governed.
280. Deletion/retention routes to canonical policy.

### H. Governance, validation and resources
281. Event claim has source lineage.
282. Event claim has algorithm lineage.
283. Event claim has schema lineage.
284. Event claim has temporal scope.
285. Event claim has applicability scope.
286. Event claim has uncertainty.
287. Event claim may be rejected.
288. Event claim may be superseded.
289. Event claim may remain unresolved.
290. Canonical projection is governed.
291. AL-113 owns canonical world facts.
292. AL-272-41 owns graph construction/projection contracts.
293. No parallel event database is created.
294. No parallel provenance store is created.
295. No parallel episodic store is created.
296. No autonomous event promotion occurs.
297. No autonomous process-template approval occurs.
298. No autonomous goal modification occurs.
299. No autonomous machine actuation occurs.
300. No autonomous sensor activation occurs.
301. Human approval is attributable.
302. Silence is not approval.
303. Approval is scope-bound.
304. Approval does not prove event truth.
305. Decisions are auditable.
306. Decisions are reproducible where deterministic.
307. Counterexamples are retained.
308. Negative/null outcomes are retained.
309. Contradictions remain visible.
310. Unknown differs from false.
311. Boundary precision is evaluated.
312. Boundary recall is evaluated.
313. Segmentation metrics are declared.
314. Event classification metrics are distinct.
315. Lifecycle metrics are distinct.
316. Temporal relation metrics are distinct.
317. Situation-state accuracy is evaluated.
318. Process conformance metrics are distinct.
319. Calibration is evaluated.
320. Abstention quality is evaluated.
321. Temporal holdouts are used where required.
322. Sequence leakage is checked.
323. Event identity leakage is checked.
324. Annotation uncertainty is recorded.
325. Domain coverage is declared.
326. Rare event classes are evaluated separately.
327. Concurrent event cases are evaluated separately.
328. Long-duration cases are evaluated separately.
329. Missing-log cases are evaluated separately.
330. Resource use is bounded.
331. Event history growth is managed.
332. Situation update cost is measured.
333. Deadline behavior is explicit.
334. Resource exhaustion behavior is explicit.
335. Incremental recomputation tracks dependencies.
336. Stale situation components are detectable.
337. Model update differs from runtime inference.
338. Learned schemas are versioned candidates.
339. No autonomous skill promotion occurs.
340. No autonomous runtime activation occurs.
341. Implementation status differs from specification status.
342. Fixture status differs from test status.
343. Test status differs from CI status.
344. CI is not invoked without authorization.
345. Real-time guarantees require measurement.
346. Physical experiments require approval.
347. Human-subject research requires approval.
348. Privacy constraints apply.
349. Algorithms declare applicability.
350. Thresholds have version and rationale.
351. Event schemas have owners.
352. Situation schemas have owners.
353. Process templates have owners.
354. Conflicting schemas remain detectable.
355. Schema migration preserves lineage.
356. No universal event definition is imposed.
357. Domain semantics are preserved.
358. Event segmentation can abstain.
359. Situation modeling can abstain.
360. Unresolved hypotheses remain first-class outputs.

## 4. Acceptance criteria

- Continuous input yields versioned event-boundary hypotheses with uncertainty.
- Event markers and event processes are distinct.
- Event instances carry participants, roles, phases, temporal bounds and provenance.
- Lifecycle distinguishes start, active, suspend, resume, completion, abort, cancel and failure.
- Completion is distinct from verified success.
- Temporal interval relations and partial order are preserved.
- Nested, concurrent and overlapping events are representable.
- Situation models persist across local event boundaries and update incrementally.
- Process conformance distinguishes deviation, insufficient logging and legitimate variants.
- Prediction error does not force semantic boundary.
- Temporal succession does not force causality.
- Memory and canonical world updates remain governed.
- Replay is read-only and version-preserving.
- No autonomous sensor activation, machine actuation, process execution or canonical promotion.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 360 specified |
| Event marker/boundary engine | NOT_IMPLEMENTED |
| Event instance/lifecycle model | NOT_IMPLEMENTED |
| Temporal relation engine | NOT_IMPLEMENTED |
| Hierarchical event composition | NOT_IMPLEMENTED |
| Situation model updater | NOT_IMPLEMENTED |
| Process conformance evaluator | NOT_IMPLEMENTED |
| Provenance/memory integration | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
