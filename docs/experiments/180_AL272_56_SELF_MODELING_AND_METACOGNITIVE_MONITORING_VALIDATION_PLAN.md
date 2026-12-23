# EXP-180 — AL-272-56 Self-Modeling and Metacognitive Monitoring Validation Plan

**Parent:** AL-272-56  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate a versioned, evidence-backed self-model; capability-state separation; knowledge and memory access; runtime/resource monitoring; cognitive episode provenance; calibration; error detection; strategy control; learning assessment; self-claim validation; governance and safety.

All initial fixtures are synthetic and offline. No self-modifying code, policy mutation, live human monitoring, physical actuation or production integration.

## 2. Scenario set

The plan contains 300 scenarios in ten groups. Each scenario is a separately recorded fixture with input, expected state, oracle, evidence lineage, resource envelope and failure classification.

### A. Identity, scope and self-model integrity (1–30)
1. Create a self-model with stable identity.
2. Create first version.
3. Update version without overwriting history.
4. Reject missing scope.
5. Preserve unknown field.
6. Distinguish unknown from false.
7. Distinguish missing from zero.
8. Distinguish unavailable from nonexistent.
9. Distinguish declared from observed state.
10. Distinguish local from remote component.
11. Distinguish configured from active component.
12. Record source provenance.
13. Record update provenance.
14. Record temporal validity.
15. Record observation coverage.
16. Record blind spot.
17. Create partial snapshot.
18. Mark stale field.
19. Mark unavailable field.
20. Mark not-applicable field.
21. Reject unsupported consciousness claim.
22. Reject unsupported subjective-experience claim.
23. Prevent self-model from changing canonical ownership.
24. Prevent self-model from granting permission.
25. Prevent self-model from granting execution authority.
26. Detect contradictory fields.
27. Detect impossible dependency.
28. Detect temporal inconsistency.
29. Reproduce reconciliation from same evidence.
30. Preserve prior snapshot.

### B. Capability and implementation ladder (31–60)
31. Specification exists; code absent.
32. Algorithm specified; implementation absent.
33. Code present; build not run.
34. Build succeeds; tests not run.
35. Unit tests pass; integration tests absent.
36. Integration tests pass; domain validation absent.
37. Domain validation exists; independent verification absent.
38. Verified build not deployed.
39. Deployed version unavailable in current context.
40. Tool available but permission denied.
41. Tool authorized but invocation fails.
42. Invocation succeeds but outcome unverified.
43. Outcome verified within narrow fixture.
44. Reject universal capability claim from one fixture.
45. Capability has explicit inputs.
46. Capability has explicit outputs.
47. Capability has preconditions.
48. Capability has postconditions.
49. Capability has dependencies.
50. Capability has resource envelope.
51. Capability has domain scope.
52. Capability has failure modes.
53. Capability has known counterexample.
54. Capability version changes.
55. Status upgrade without evidence is rejected.
56. Status downgrade is recorded.
57. Partial implementation remains partial.
58. Build result bound to commit.
59. Test result bound to fixture.
60. Deployment bound to environment.

### C. Knowledge and memory access (61–90)
61. Knowledge record exists and is accessible.
62. Knowledge exists but retrieval fails.
63. Memory index exists but backing content unavailable.
64. Knowledge source is stale.
65. Knowledge is outside applicability domain.
66. Fact is distinct from inference.
67. Source is distinct from summary.
68. Conflicting sources remain visible.
69. Provenance survives retrieval.
70. Version survives retrieval.
71. Temporal validity survives retrieval.
72. Retrieval failure does not fabricate content.
73. Memory access is checked at runtime.
74. Permission denied is distinct from missing record.
75. Connector unavailable is distinct from empty result.
76. Cached data has freshness marker.
77. External source is not presumed current.
78. Knowledge gap is explicit.
79. Uncertainty routes to canonical owner.
80. Memory consolidation preserves source links.
81. Summary does not replace original.
82. Private data access is purpose-limited.
83. Sensitive attribute inference is rejected.
84. Retention follows owner policy.
85. Deletion claim requires deletion evidence.
86. Memory update uses canonical owner.
87. Duplicate self-model knowledge store is rejected.
88. Access history is auditable.
89. Retrieval query is recorded.
90. Retrieval result is bound to source references.

### D. Runtime and resource monitoring (91–120)
91. Runtime state sourced from telemetry.
92. Declared runtime state differs from observed.
93. Queued differs from running.
94. Running differs from completed.
95. Completed differs from successful.
96. Successful differs from verified.
97. Failed differs from cancelled.
98. Suspended operation preserves context.
99. Timeout does not imply impossibility.
100. CPU telemetry has timestamp.
101. Memory telemetry has timestamp.
102. Storage free space differs from capacity.
103. Network configured differs from connected.
104. Accelerator installed differs from usable.
105. Tool listed differs from callable.
106. Tool callable differs from authorized.
107. Resource units are explicit.
108. Sampling gap is recorded.
109. Clock provenance is preserved.
110. Concurrent operations are represented.
111. Runtime error is retained.
112. Missing telemetry is marked unavailable.
113. Monitoring failure is itself recorded.
114. No hidden runtime state is invented.
115. Resource budget exhaustion is detected.
116. Resource budget is task-bound.
117. Resource observation is source-bound.
118. Stale telemetry is rejected for current-state claim.
119. Resource trend includes sampling interval.
120. Resource estimates are not treated as exact measurements.

### E. Cognitive episode and trace (121–150)
121. Episode has stable ID.
122. Episode links to parent task.
123. Episode binds self-model version.
124. Episode records task objective.
125. Episode records acceptance criteria.
126. Episode records accessible evidence.
127. Episode records selected strategy.
128. Episode records algorithm version.
129. Episode records candidate hypotheses.
130. Episode records decisions.
131. Episode records uncertainty.
132. Episode records confidence estimate.
133. Episode records resource budget.
134. Episode records actual tool result.
135. Episode records output reference.
136. Episode records errors.
137. Episode records strategy changes.
138. Episode records verification method.
139. Episode records independent result.
140. Episode records unresolved questions.
141. Missing trace segment is marked missing.
142. Replay does not invent hidden reasoning.
143. Trace references are immutable.
144. Event order is preserved.
145. Clock domain is preserved.
146. Replay is read-only.
147. Replay is deterministic where inputs permit.
148. Nondeterminism is recorded.
149. Episode history is append-only.
150. Narrative summary does not replace trace.

### F. Confidence and calibration (151–180)
151. Confidence is task-specific.
152. Confidence is domain-specific.
153. Confidence is not truth.
154. Confidence is not source reliability.
155. Confidence is not capability status.
156. Confidence method is recorded.
157. Calibration dataset is recorded.
158. Calibration sample count is recorded.
159. Calibration date is recorded.
160. Calibration is evaluated on held-out cases.
161. Calibration bias is measured.
162. Resolution is measured.
163. Sensitivity is measured.
164. Selective risk is measured.
165. Abstention quality is measured.
166. Calibration drift is detected.
167. Calibration is stratified by task class.
168. Calibration is not transferred blindly.
169. Self-grading without oracle does not update calibration.
170. Outcome is independently verified.
171. Overconfidence is representable.
172. Underconfidence is representable.
173. Confidence may be unavailable.
174. Fluency does not increase evidence quality.
175. Familiarity does not prove correctness.
176. Calibration preserves prior versions.
177. Model-version change triggers review.
178. Domain shift triggers review.
179. Small sample size is disclosed.
180. Confidence report exposes uncertainty.

### G. Error, discrepancy and strategy control (181–210)
181. Expected result is defined before test.
182. Observed result is preserved.
183. Mismatch is recorded.
184. Error detector false positive is measured.
185. Error detector false negative is measured.
186. Error localization preserves alternatives.
187. Unknown root cause is allowed.
188. Multiple faults may coexist.
189. Transient differs from persistent fault.
190. Input fault differs from algorithm fault.
191. Algorithm fault differs from execution fault.
192. Dependency fault is representable.
193. Permission fault is representable.
194. Resource exhaustion is representable.
195. Model mismatch is representable.
196. Repair proposal differs from applied repair.
197. Repair requires authority.
198. Regression test is required.
199. Failed attempt is not silently deleted.
200. Counterexample links to failed claim.
201. Self-discrepancy triggers review.
202. Strategy has objective.
203. Strategy has entry criteria.
204. Strategy has exit criteria.
205. Strategy progress is measured.
206. Strategy switch records reason.
207. Strategy switch preserves trace.
208. Repeated reflection is bounded.
209. Stop condition is explicit.
210. Abstention is a valid outcome.

### H. Learning and competence (211–240)
211. Exposure differs from practice.
212. Practice differs from retention.
213. Retention differs from transfer.
214. Transfer differs from competence.
215. Learning objective is explicit.
216. Assessment criteria predeclared.
217. Training and evaluation data separated.
218. Leakage is checked.
219. Repeated examples are not assumed independent.
220. Competence is task-scoped.
221. Competence is domain-scoped.
222. Competence has difficulty range.
223. Competence has known failure modes.
224. Learning claim requires performance evidence.
225. Self-report cannot certify mastery.
226. Human feedback has provenance.
227. Correction requires validation.
228. Error memory links to canonical owner.
229. Consolidation preserves source.
230. Generalization routes through AL-272-32.
231. Algorithm synthesis routes through AL-272-33.
232. Memory routes through AL-272-50.
233. Scientific validation routes through AL-272-39.
234. Capability regression is monitored.
235. New environment requires revalidation.
236. Transfer failure is retained.
237. Learning history is immutable.
238. Model updates are versioned.
239. Assessment oracle is declared.
240. Competence statement includes scope and date.

### I. Governance, privacy and safety (241–270)
241. Self-model cannot edit executable code.
242. Self-model cannot edit policy.
243. Self-model cannot change permissions.
244. Self-model cannot approve its own change.
245. Proposal differs from approval.
246. Approval is attributable.
247. Silence is not approval.
248. Approval is scope-bound.
249. Approval expiry is enforced where applicable.
250. Prior approval does not authorize new scope.
251. Rollback path is defined.
252. Change history is immutable.
253. Audit event is source-linked.
254. Privacy purpose is declared.
255. Data access is authorized.
256. Data minimization is applied.
257. Sensitive personal inference is rejected.
258. Covert surveillance is not authorized.
259. Retention period is explicit.
260. Deletion is verified by owning system.
261. Security boundaries are preserved.
262. External tool invocation requires permission.
263. Physical actuation is not authorized.
264. Production control is not authorized.
265. Safety authority remains external.
266. Emergency stop cannot be overridden.
267. Monitoring failure cannot disable safety controls.
268. High-impact claims require independent review.
269. Self-model revision is governed.
270. Rejected proposal remains auditable.

### J. Explanation and reproducibility (271–300)
271. Explanation cites evidence.
272. Explanation identifies algorithm version.
273. Explanation identifies model version.
274. Explanation identifies input scope.
275. Explanation identifies assumptions.
276. Explanation identifies uncertainty.
277. Explanation identifies counterevidence.
278. Explanation identifies unverified steps.
279. Explanation separates observed from inferred.
280. Explanation separates proposed from executed.
281. Replay uses immutable references.
282. Replay preserves ordering.
283. Replay preserves clock provenance.
284. Replay records missing segments.
285. Reproducibility binds code version.
286. Reproducibility binds configuration.
287. Reproducibility binds data version.
288. Environment is recorded where available.
289. Random seed is recorded where applicable.
290. Nondeterminism is recorded.
291. Verifier identity is recorded.
292. Verifier independence is assessed.
293. Test result binds fixture.
294. Test result binds expected output.
295. Test result binds observed output.
296. Test result records failure details.
297. CI status is reported accurately.
298. Untested behavior is labelled untested.
299. Success claim does not exceed evidence.
300. Reproducibility limitations are explicit.

## 4. Acceptance criteria

- Self-model is versioned, scoped and evidence-backed.
- Capability states remain distinct.
- Knowledge and memory access are checked in current context.
- Runtime state comes from telemetry or is marked unavailable.
- Cognitive episodes preserve provenance and missing segments.
- Confidence is evaluated against verified outcomes.
- Monitoring and control are separate.
- Error localization preserves alternatives.
- Strategy switching is bounded by resources and authority.
- Learning claims distinguish exposure, practice, retention, transfer and competence.
- Self-model revisions require governance.
- No self-modification, self-approval, policy bypass or autonomous external action is authorized.

## 5. Execution record

| Component | Status |
|---|---|
| Validation scenarios authored | 300 specified |
| Self-model reconciler | NOT_IMPLEMENTED |
| Capability evidence ledger | NOT_IMPLEMENTED |
| Cognitive episode recorder | NOT_IMPLEMENTED |
| Runtime/resource monitor | NOT_IMPLEMENTED |
| Confidence calibration engine | NOT_IMPLEMENTED |
| Error/discrepancy monitor | NOT_IMPLEMENTED |
| Strategy controller | NOT_IMPLEMENTED |
| Learning/transfer assessor | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
