# EXP-177 — AL-272-53 Object Permanence, Identity Continuity and Occlusion Reasoning Validation Plan

**Parent:** AL-272-53  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate whether an implementation can preserve object-instance hypotheses and temporal continuity through missing observations, occlusion, containment, camera handoff, interactions, transformations and ambiguous re-identification without confusing track identity with canonical entity identity.

The plan explicitly tests abstention, uncertainty calibration, false merges/splits, identity switches and provenance preservation.

## 2. Fixture families

- single object visible/partially visible/fully occluded;
- object behind static and moving occluders;
- nested occlusion and nested containers;
- object inside opaque, transparent and moving containers;
- object leaves field of view and reappears;
- sensor disconnects while object remains stationary;
- camera moves while object is stationary;
- multiple visually similar objects cross paths;
- two objects exchange positions;
- object changes pose, lighting, texture or visible side;
- object is grasped, handed off, inserted, released or transported;
- object is assembled, disassembled, split, merged or transformed;
- object is removed or destroyed with and without positive evidence;
- multiple cameras with overlap, no overlap, clock drift and calibration error;
- duplicate detections, missed detections, false positives and delayed detections;
- track fragmentation, track merge and identity switch;
- conflicting barcode/RFID/visual/process-log evidence;
- long gaps with several feasible trajectories;
- synthetic and real sequences with identity-disjoint evaluation splits;
- replay under old and new model versions;
- privacy-denied active observation proposals.

## 3. Validation scenarios

### A. Ontology and identity semantics
1. Category is distinct from instance.
2. Instance is distinct from detection.
3. Detection is distinct from observation.
4. Observation is distinct from track.
5. Track is distinct from canonical entity.
6. Similar category does not prove identity.
7. Similar appearance does not prove identity.
8. Detection ID is local to source/model output.
9. Track ID is scoped and versioned.
10. Track ID cannot be reused ambiguously.
11. One instance may create multiple detections.
12. One instance may have multiple track fragments.
13. One track may contain an accidental identity switch.
14. Track retirement does not imply destruction.
15. Track fragmentation does not imply entity duplication.
16. Track merge does not automatically merge entities.
17. Track split does not automatically split entity.
18. Provisional identity token is not canonical ID.
19. Canonical identity is owned by AL-113.
20. Identity proposal binds exact observations.
21. Identity proposal binds method/version.
22. Identity proposal retains supporting evidence.
23. Identity proposal retains contradictions.
24. Identity proposal retains alternatives.
25. Identity may remain ambiguous.
26. Unmatched detection is allowed.
27. Unmatched track is allowed.
28. Forced complete assignment is not required.
29. Association score is not a truth value.
30. Detection confidence differs from identity confidence.
31. Identity confidence differs from existence certainty.
32. Identity confidence differs from location certainty.
33. Identity decision has temporal scope.
34. Identity decision has applicability scope.
35. Historical decision is immutable.
36. Correction appends a new record.
37. Canonical merge requires AL-113 governance.
38. Canonical split requires AL-113 governance.
39. Duplicate candidates do not auto-merge.
40. Identity switch remains separately diagnosable.

### B. Persistence and visibility
41. Non-detection is not non-existence.
42. Missing detection is not automatically negative evidence.
43. Visibility differs from physical existence.
44. Observability differs from existence.
45. Sensor failure differs from disappearance.
46. Sensor unavailable differs from object absent.
47. Field-of-view exit differs from world exit.
48. Occlusion differs from containment.
49. Containment differs from removal.
50. Track loss does not prove destruction.
51. Persistence hypothesis has assumptions.
52. Persistence hypothesis has time bounds.
53. Persistence hypothesis has applicability scope.
54. Persistence hypothesis has termination conditions.
55. No universal persistence timeout is used.
56. Long non-observation increases uncertainty unless constrained.
57. Predicted hidden location is not measured location.
58. Hidden state remains a hypothesis.
59. Reappearance does not automatically restore prior identity.
60. Reappearance may be a new instance.
61. Object may change appearance and retain identity.
62. Object may change pose and retain identity.
63. Object may transform and require domain-specific identity rule.
64. Destruction requires evidence.
65. Removal requires evidence.
66. Unknown existence remains representable.
67. Unknown visibility remains representable.
68. Visibility is time-bound.
69. State dimensions have separate freshness.
70. Visibility classification binds sensor coverage.
71. Visibility classification binds sensor health.
72. Visibility classification binds viewpoint.
73. Visibility classification binds timestamp.
74. Visibility classification preserves alternatives.
75. Non-detection is interpreted under declared sensor sensitivity.

### C. Occlusion and containment
76. Occlusion binds target candidate.
77. Occlusion binds occluder candidate.
78. Occlusion binds viewpoint.
79. Occlusion binds time interval.
80. Occlusion binds evidence.
81. Partial and full occlusion are distinct.
82. Static and moving occlusion are distinct.
83. Nested occlusion is explicit.
84. Missing detection alone does not prove occlusion.
85. Plausible obstruction evidence is required.
86. Occluder motion is represented.
87. Target motion is represented separately.
88. Relative motion is evaluated.
89. Occlusion start may be uncertain.
90. Occlusion end may be uncertain.
91. Visible fraction is represented where measurable.
92. Depth evidence binds provenance.
93. Predicted exit region is not observed exit.
94. Containment binds container identity candidate.
95. Containment binds contained object candidate.
96. Containment does not imply invisibility.
97. Transparent container may allow observation.
98. Container movement differs from internal object movement.
99. Nested containers remain separate.
100. Opening/closing is an event hypothesis.
101. Capacity constraint is domain-specific.
102. Capacity conflict triggers diagnosis.
103. Occlusion chain preserves intermediate identities.
104. Hidden region is bounded by evidence.
105. Unsupported precise point estimate is rejected.
106. Occlusion duration is explicit.
107. Occlusion uncertainty propagates.
108. Alternative exits are considered where relevant.
109. Unobserved interaction remains a rival explanation.
110. Occlusion re-evaluation creates a new revision.

### D. Motion and temporal reasoning
111. Capture time differs from event time.
112. Event time differs from ingestion time.
113. Ingestion time differs from processing time.
114. Processing time differs from decision time.
115. Temporal validity is explicit.
116. Clock identity is retained.
117. Timestamp uncertainty is retained.
118. Partial event order is preserved.
119. Total order is not forced without evidence.
120. Out-of-order observation retains capture time.
121. Motion model is versioned.
122. Motion model declares units.
123. Motion model declares frame.
124. Motion model declares assumptions.
125. Motion model declares uncertainty.
126. Motion model declares applicability.
127. Motion model declares failure modes.
128. Constant velocity is not universal.
129. Model selection is task-specific.
130. Event-conditioned motion update is explicit.
131. Grasp is a hypothesis until supported.
132. Release is a hypothesis until supported.
133. Transfer is a hypothesis until supported.
134. Collision is a hypothesis until supported.
135. Insertion is a hypothesis until supported.
136. Dynamics may change after interaction.
137. Trajectory binds observation history.
138. Trajectory binds model revision.
139. Trajectory preserves uncertainty.
140. Correlated uncertainty is not discarded.
141. Missing observations do not create certainty.
142. Predicted trajectory differs from measured trajectory.
143. Interpolated path is marked.
144. Reconstructed path marks inferred segments.
145. Future prediction differs from historical reconstruction.
146. Motion constraints are domain-specific.
147. Constraint violation triggers model-error analysis.
148. Constraint relaxation is recorded.
149. Time since last observation affects uncertainty.
150. No hidden-state prediction is promoted to observation.

### E. Association and re-identification
151. Candidate generation differs from final association.
152. Appearance and geometry cues are separate.
153. Motion and interaction cues are separate.
154. Identifier cue is separate from visual similarity.
155. Cue-specific evidence is retained.
156. Cue correlation is considered.
157. Correlated cues are not independent witnesses.
158. Candidate binds temporal compatibility.
159. Candidate binds spatial compatibility.
160. Candidate binds calibration.
161. Candidate binds camera identity.
162. Candidate binds motion assumptions.
163. Candidate preserves contradictions.
164. Candidate preserves unmatched options.
165. Mutual exclusion applies only when justified.
166. Simultaneous distinct objects may not share identity.
167. Same-instance impossibility is grounded in declared constraints.
168. Constraint source is recorded.
169. Constraint version is recorded.
170. Long-gap profile is distinct.
171. Long-gap uncertainty is explicit.
172. Appearance change is considered.
173. Deformation is considered.
174. Lighting change is considered.
175. Viewpoint change is considered.
176. Occluder interaction is considered.
177. Re-identification may abstain.
178. Re-identification score is not truth.
179. Ambiguous match remains ambiguous.
180. Identity switch has time interval.
181. Identity switch preserves prior history.
182. Correction binds exact track segments.
183. Correction preserves alternative mappings.
184. Fragmentation differs from identity switch.
185. Fragment link is a hypothesis.
186. Track merge differs from entity merge.
187. Track split differs from entity split.
188. Duplicate detection is not automatic merge.
189. False re-identification is testable.
190. Missed re-identification is testable.

### F. Multi-camera and multimodal continuity
191. Camera identity is explicit.
192. Calibration revision is explicit.
193. Camera pose is explicit where available.
194. Field of view is explicit.
195. Camera clock is explicit.
196. Coordinate transform is versioned.
197. Cross-camera association uses geometry where available.
198. Camera overlap is not assumed.
199. Time overlap alone does not prove handoff.
200. Camera motion differs from object motion.
201. Ego-motion compensation is versioned.
202. Ego-motion uncertainty is preserved.
203. Entry/exit regions are explicit where used.
204. Travel-time constraints are domain-specific.
205. Handoff may remain ambiguous.
206. Identifier source binds provenance.
207. Identifier duplication is considered.
208. RFID/barcode reads are not infallible.
209. Human report is not automatically verified.
210. Process log is not automatically synchronized.
211. Cross-modal contradiction is preserved.
212. No modality is universally privileged.
213. Source health is considered.
214. Source calibration is considered.
215. Cross-modal proposal routes to AL-113.
216. Privacy-sensitive identity evidence needs authority.
217. Biometric identity is not inferred by default.
218. Sensor access routes through AL-272-52.
219. Sensor activation is not authorized here.
220. Camera event history preserves source timestamps.

### G. Interaction and lifecycle
221. Interaction event has immutable identity.
222. Interaction event binds participants.
223. Interaction event binds time interval.
224. Interaction event binds observations.
225. Interaction event binds method.
226. Grasp differs from carrier relation.
227. Handoff may preserve object identity.
228. Carrier identity differs from object identity.
229. Support relation differs from object identity.
230. Attachment is time-bound.
231. Detachment is time-bound.
232. Insertion differs from containment.
233. Assembly identity differs from component identities.
234. Disassembly preserves component history.
235. Split preserves parent/child lineage.
236. Split does not assume one fragment remains original.
237. Merge preserves component lineage.
238. Merge does not erase component identity.
239. Transformation semantics are domain-specific.
240. Appearance change does not automatically create new identity.
241. Material transformation may create new identity under domain rules.
242. Destruction requires positive evidence or attributable assertion.
243. Removal requires positive evidence or attributable assertion.
244. Track loss is insufficient evidence of destruction.
245. Lifecycle state is a hypothesis until supported.
246. Lifecycle transition binds evidence.
247. Lifecycle transition binds temporal interval.
248. Lifecycle transition preserves alternatives.
249. Contradictory lifecycle events remain visible.
250. Event extraction does not mutate canonical entity records.

### H. Provenance, memory and governance
251. Detection binds source observation.
252. Track state binds evidence history.
253. Association binds method/version.
254. Predicted state binds model/version.
255. Re-identification binds candidate set.
256. Correction preserves prior decision.
257. Derived claim is traceable.
258. Provenance routes through AL-050.
259. Uncertainty routes through AL-107.
260. Spatial relations route through AL-272-51.
261. Sensor observations route through AL-272-52.
262. Episodes route through AL-272-50.
263. Canonical identity routes through AL-113.
264. Knowledge graph projection routes through AL-272-41.
265. Diagnosis routes through AL-130.
266. Prediction evaluation routes through AL-272-37.
267. Causal interpretation routes through AL-272-38.
268. Hypothesis lifecycle routes through AL-131.
269. Planning routes through AL-272-34.
270. Information acquisition routes through AL-272-49.
271. No parallel entity registry is created.
272. No parallel provenance store is created.
273. No parallel episodic store is created.
274. No automatic canonical merge occurs.
275. No automatic canonical split occurs.
276. No automatic destruction fact is promoted.
277. Historical replay is read-only.
278. Replay does not access live sensors.
279. Replay does not dispatch actions.
280. New-model replay creates a new derived result.
281. Original model version is retained.
282. Original decision is retained.
283. Privacy/retention policy is preserved.
284. Sensitive identity evidence access is governed.
285. Data minimization is applied where appropriate.
286. Active observation is a proposal.
287. Active observation declares purpose.
288. Active observation declares scope.
289. Active observation has privacy constraints.
290. Active observation has resource limits.
291. Active observation routes through AL-272-52.
292. Active observation does not activate hardware by itself.
293. Human confirmation is attributable.
294. Human confirmation is not sensor evidence.
295. Silence is not approval.
296. Identity merge approval is scope-bound.
297. Identity correction is auditable.
298. Every abstention has reason.
299. Every unresolved conflict remains visible.
300. Unknown remains distinct from false.

### I. Evaluation and implementation boundaries
301. Tracking metrics are declared.
302. Detection metrics differ from association metrics.
303. Identity metrics differ from localization metrics.
304. Occlusion subsets are evaluated separately.
305. Long-gap subsets are evaluated separately.
306. Camera handoff subsets are evaluated separately.
307. Identity switches are measured.
308. Fragmentation is measured.
309. False merges are measured.
310. False splits are measured.
311. Association confidence calibration is evaluated.
312. Abstention quality is evaluated.
313. Performance is stratified by object/scenario class.
314. Benchmark domain limits are declared.
315. Annotation uncertainty is considered.
316. Synthetic-to-real gap is evaluated.
317. Sequence/identity data leakage is checked.
318. Training/evaluation identities are separated where required.
319. Aggregate score cannot hide critical failure classes.
320. Resource use is bounded.
321. Memory growth is managed.
322. Track retention policy is explicit.
323. Stale track is not silently deleted.
324. Track expiry differs from entity destruction.
325. Real-time guarantees require measurement.
326. Deadline miss behavior is explicit.
327. Resource exhaustion causes defined degradation/abstention.
328. Attention prioritization is declared.
329. Safety monitoring cannot be starved.
330. Model update is separate from runtime tracking.
331. Online adaptation is governed.
332. Embedding model is versioned.
333. Embedding is not canonical identity.
334. Model changes face regression evaluation.
335. Counterexamples are retained.
336. Negative examples are retained.
337. Failed re-identification is retained.
338. No autonomous skill promotion occurs.
339. No autonomous runtime activation occurs.
340. No physical search/manipulation is authorized.
341. No camera/sensor is activated by this specification.
342. No external identity database is queried without authority.
343. No object is declared destroyed from absence alone.
344. No object is declared identical from similarity alone.
345. Simulated trajectory is not reported as observed.
346. Inferred hidden location is not reported as measured.
347. Every model has applicability envelope.
348. Every threshold has version and justification.
349. Decisions are reproducible from preserved inputs where deterministic.
350. Implementation, fixtures, tests, review and CI status are reported separately.

## 4. Acceptance criteria

- Distinct semantics for category, instance, observation, detection, track and canonical entity.
- Non-detection never silently becomes non-existence.
- Occlusion and containment are explicit time-bound relations.
- Hidden-state predictions preserve uncertainty and provenance.
- Re-identification uses multiple evidence dimensions and can abstain.
- Identity switches, fragmentation, false merges and false splits are separate outcomes.
- Multi-camera handoff accounts for clocks, calibration, geometry and viewpoint.
- Interactions and transformations preserve lineage.
- Canonical identity changes remain under AL-113 governance.
- Replay is read-only.
- No autonomous sensor activation or physical manipulation.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 350 specified |
| Instance/track data model | NOT_IMPLEMENTED |
| Temporal association engine | NOT_IMPLEMENTED |
| Occlusion/containment reasoning | NOT_IMPLEMENTED |
| Hidden-state predictor | NOT_IMPLEMENTED |
| Re-identification and ambiguity engine | NOT_IMPLEMENTED |
| Multi-camera handoff | NOT_IMPLEMENTED |
| Interaction/split/merge lineage | NOT_IMPLEMENTED |
| AL-113 identity-resolution integration | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
