# EXP-181 — AL-272-57 Attention and Working Memory Validation Plan

**Parent:** AL-272-57  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Objective

Validate a deterministic, task-scoped cognitive workspace with bounded admission, reference-based representations, relationship preservation, contradiction handling, protected constraints, checkpointing, task switching, context reinstatement, prospective cue monitoring, compression and resource-safe recovery.

All initial scenarios use synthetic offline data. No live memory service, external monitoring, physical actuation or production integration is required.

## 2. Required fixture schema

Each fixture must contain:
- scenario_id and scenario_version;
- workspace snapshot and policy version;
- synthetic task/context identifiers;
- candidate items with types, provenance, timestamps and access labels;
- canonical entity/event/task references and synthetic reference resolver;
- resource budget and measured or simulated costs;
- expected admission/priority/state transition;
- expected preserved relations and constraints;
- expected checkpoint/restoration behavior;
- expected audit events;
- deterministic oracle and tolerance;
- failure injection parameters where applicable.

## 3. Validation scenarios

The plan contains 328 individually specified scenarios.

### A. Workspace identity, lifecycle and snapshots (1–31)
1. **Create workspace with stable identity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
2. **Reject workspace without task or declared system scope.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
3. **Create versioned workspace snapshot.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
4. **Preserve prior snapshot after update.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
5. **Reject invalid lifecycle transition.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
6. **Represent partial snapshot explicitly.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
7. **Represent unknown field explicitly.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
8. **Distinguish missing from zero.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
9. **Record clock provenance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
10. **Replay workspace event history deterministically.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
11. **Preserve concurrent workspace identities.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
12. **Reject reuse of workspace ID for unrelated task.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
13. **Migrate schema while preserving item IDs.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
14. **Detect migration failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
15. **Preserve last valid snapshot.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
16. **Record access policy.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
17. **Reject unauthorized workspace read.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
18. **Reject unauthorized workspace write.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
19. **Record workspace owner.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
20. **Record resource budget.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
21. **Record current resource usage.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
22. **Record lifecycle closure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
23. **Prevent silent reactivation of closed workspace.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
24. **Apply retention policy.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
25. **Verify snapshot integrity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
26. **Detect incomplete snapshot capture.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
27. **Keep workspace separate from canonical memory.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
28. **Keep workspace separate from world model.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
29. **Keep workspace separate from planner.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
30. **Reject workspace self-granted permissions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
31. **Record workspace policy version.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### B. Candidate intake, source and provenance (32–62)
32. **Admit candidate with valid source reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
33. **Reject candidate without source or synthetic origin.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
34. **Preserve source version.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
35. **Preserve source modality.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
36. **Preserve observation time.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
37. **Preserve ingestion time separately.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
38. **Preserve validity interval.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
39. **Preserve source confidence without replacing priority.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
40. **Normalize metadata without changing payload.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
41. **Retain original after normalization.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
42. **Distinguish candidate ID from entity ID.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
43. **Represent duplicate candidates referencing one entity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
44. **Preserve conflicting candidate claims.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
45. **Classify fact candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
46. **Classify hypothesis candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
47. **Classify instruction candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
48. **Classify constraint candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
49. **Classify event candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
50. **Classify intermediate-result candidate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
51. **Record provenance for derived item.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
52. **Reject inaccessible source.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
53. **Distinguish retrieval failure from absent source.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
54. **Mark stale external data.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
55. **Retain access restrictions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
56. **Retain sensitivity label.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
57. **Record gate decision.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
58. **Record rejection reason.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
59. **Keep deferred candidate discoverable.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
60. **Detect broken source reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
61. **Preserve user instruction attribution.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
62. **Preserve tool output provenance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### C. Attention selection and working-set allocation (63–93)
63. **Rank candidates by explicit goal relevance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
64. **Keep urgency separate from relevance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
65. **Keep deadline separate from importance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
66. **Keep novelty separate from priority.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
67. **Keep evidence quality separate from salience.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
68. **Keep uncertainty explicit.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
69. **Protect safety constraint.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
70. **Protect explicit user constraint.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
71. **Protect active prohibition.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
72. **Protect unresolved high-impact conflict.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
73. **Retain active operation dependencies.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
74. **Retain required preconditions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
75. **Retain verification obligation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
76. **Record priority policy version.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
77. **Record priority input features.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
78. **Resolve exact priority tie deterministically.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
79. **Admit candidate within budget.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
80. **Defer candidate when capacity insufficient.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
81. **Reject candidate with explicit reason.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
82. **Reconsider deferred candidate after task change.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
83. **Detect attention distraction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
84. **Allow low-salience critical cue admission.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
85. **Prevent repeated exposure from automatically increasing truth.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
86. **Prevent high priority from granting authority.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
87. **Bound priority computation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
88. **Measure admission latency.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
89. **Measure workspace memory cost.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
90. **Measure update cost.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
91. **Detect capacity pressure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
92. **Detect admission/eviction thrashing.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
93. **Support user-directed focus.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### D. Representation, pointers and bindings (94–124)
94. **Represent active item with stable ID.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
95. **Represent active item with explicit type.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
96. **Resolve canonical reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
97. **Reject pointer with wrong owner.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
98. **Detect pointer version mismatch.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
99. **Detect inaccessible pointer.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
100. **Mark pointer unavailable.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
101. **Distinguish pointer from full payload.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
102. **Preserve source range for excerpt.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
103. **Bind item to canonical entity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
104. **Bind item to event reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
105. **Bind item to task reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
106. **Bind item to temporal context.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
107. **Bind item to spatial context.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
108. **Preserve coordinate frame.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
109. **Preserve units.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
110. **Preserve identity uncertainty.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
111. **Preserve relation type.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
112. **Preserve relation direction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
113. **Preserve temporal interval semantics.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
114. **Do not infer causality from sequence alone.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
115. **Preserve contradiction relation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
116. **Preserve evidence support relation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
117. **Preserve derivation reference.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
118. **Detect dangling dependency.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
119. **Detect invalid entity merge.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
120. **Preserve old item version.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
121. **Record binding update.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
122. **Serialize workspace representation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
123. **Round-trip serialize/deserialize without semantic loss.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
124. **Preserve modality metadata.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### E. Maintenance, capacity, eviction and restoration (125–155)
125. **Enforce explicit workspace budget.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
126. **Estimate candidate incremental cost.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
127. **Account for relation count.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
128. **Account for payload size.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
129. **Detect capacity pressure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
130. **Protect critical items from ordinary eviction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
131. **Rank eligible eviction candidates.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
132. **Use deterministic eviction tie-break.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
133. **Record eviction reason.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
134. **Checkpoint before deactivation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
135. **Distinguish deactivation from deletion.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
136. **Preserve source record after deactivation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
137. **Preserve restoration pointer.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
138. **Preserve pending obligations.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
139. **Preserve unresolved hypotheses.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
140. **Detect checkpoint failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
141. **Block unsafe eviction after checkpoint failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
142. **Restore deactivated item.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
143. **Revalidate source version on restoration.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
144. **Revalidate permissions on restoration.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
145. **Revalidate task relevance on restoration.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
146. **Revalidate unresolved conflicts.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
147. **Detect stale item after pause.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
148. **Do not treat age alone as irrelevance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
149. **Detect repeated eviction/re-admission loop.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
150. **Preserve user priority through compaction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
151. **Preserve critical constraints in low-resource mode.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
152. **Measure compression loss.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
153. **Expand summary through source references.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
154. **Recover after interrupted write.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
155. **Restore last valid snapshot.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### F. Task switching, focus and context reinstatement (156–186)
156. **Represent current focus explicitly.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
157. **Represent switch readiness separately.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
158. **Keep stability and flexibility as separate variables.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
159. **Ignore low-value distractor under stable focus.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
160. **Allow critical interrupt.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
161. **Honor explicit user-directed task switch.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
162. **Checkpoint outgoing task before switch.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
163. **Capture execution point.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
164. **Capture pending verification.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
165. **Capture active constraints.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
166. **Capture intermediate results.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
167. **Capture unresolved hypotheses.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
168. **Capture return conditions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
169. **Record interruption cause.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
170. **Record interruption time.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
171. **Switch workspace transactionally.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
172. **Validate incoming task context.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
173. **Prevent unrelated context merge.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
174. **Prevent cross-task private-data leak.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
175. **Detect repeated task switching.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
176. **Record switch cost.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
177. **Restore task by stable ID.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
178. **Use context cue for retrieval only.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
179. **Revalidate restored context freshness.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
180. **Detect changed constraints while paused.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
181. **Detect task cancellation before restore.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
182. **Distinguish suspension from cancellation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
183. **Distinguish completion from deactivation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
184. **Prevent deferred task starvation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
185. **Resume deterministically from checkpoint.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
186. **Preserve original task episode.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### G. Prospective cue monitoring and fairness (187–217)
187. **Register explicit prospective cue.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
188. **Reject cue without trigger definition.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
189. **Bind cue to task owner.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
190. **Set cue expiry.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
191. **Set monitoring scope.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
192. **Set monitoring budget.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
193. **Reject unauthorized monitoring.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
194. **Bound polling frequency.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
195. **Record monitoring cost.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
196. **Match cue using explicit criteria.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
197. **Record false-positive cue match.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
198. **Evaluate false-negative where oracle exists.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
199. **Do not treat cue match as task completion.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
200. **Do not treat cue match as permission.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
201. **Distinguish schedule from observed event.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
202. **Distinguish deadline from condition cue.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
203. **Context-gate monitoring.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
204. **Preserve critical cue while disengaging low-value monitoring.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
205. **Disengage expired cue.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
206. **Check cancellation before reactivation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
207. **Record cue version on match.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
208. **Record cue provenance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
209. **Revalidate task on reactivation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
210. **Revalidate access permissions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
211. **Reconcile duplicate cues.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
212. **Preserve cue conflicts.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
213. **Support partial observation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
214. **Record monitoring gap.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
215. **Surface monitoring failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
216. **Prevent task starvation by aging.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
217. **Apply fairness policy deterministically.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### H. Integration, compression and consistency (218–257)
218. **Build integrated view from references.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
219. **Preserve source claim boundaries.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
220. **Preserve fact/inference distinction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
221. **Preserve uncertainty.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
222. **Preserve temporal validity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
223. **Preserve contradictory evidence.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
224. **Preserve plan/execution distinction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
225. **Preserve event/interpretation distinction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
226. **Preserve action/intention distinction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
227. **Preserve goal/constraint distinction.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
228. **Reject incompatible unit merge.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
229. **Reject incompatible coordinate-frame merge.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
230. **Preserve entity identity uncertainty.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
231. **Expose missing dependency.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
232. **Expose stale source.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
233. **Expose unavailable source.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
234. **Declare compression objective.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
235. **Enforce compression budget.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
236. **Declare compression loss policy.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
237. **Preserve critical constraints.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
238. **Preserve provenance links.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
239. **Preserve negation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
240. **Preserve exceptions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
241. **Preserve numerical units.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
242. **Preserve causal caveats.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
243. **Preserve alternative hypotheses.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
244. **Preserve unresolved questions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
245. **Expand compressed view to source.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
246. **Measure compression loss.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
247. **Mark summary as derived.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
248. **Version summary.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
249. **Detect dangling references.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
250. **Detect contradictory versions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
251. **Detect stale bindings.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
252. **Detect missing obligations.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
253. **Report consistency failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
254. **Version consistency repair.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
255. **Reproduce integrated view.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
256. **Audit integration policy.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
257. **Do not replace canonical evidence.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### I. Resources, reliability and governance (258–288)
258. **Bound workspace memory use.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
259. **Bound workspace CPU use.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
260. **Bound workspace latency.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
261. **Declare uncertainty of resource estimate.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
262. **Inherit budget from authorized controller.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
263. **Route resource allocation through AL-272-35.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
264. **Detect resource exhaustion.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
265. **Enter declared degraded mode.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
266. **Preserve protected items in degraded mode.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
267. **Preserve checkpoint integrity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
268. **Handle storage failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
269. **Handle reference service failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
270. **Handle serialization failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
271. **Detect concurrent update conflict.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
272. **Detect partial write.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
273. **Make recovery idempotent where required.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
274. **Verify snapshot checksum where supported.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
275. **Quarantine corrupt snapshot.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
276. **Preserve previous valid snapshot.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
277. **Report missing information after recovery.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
278. **Do not fabricate missing state.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
279. **Handle clock drift.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
280. **Preserve ordering ambiguity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
281. **Do not force false total order.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
282. **Reconcile duplicate events idempotently.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
283. **Bound retries.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
284. **Escalate repeated failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
285. **Measure monitoring overhead.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
286. **Preserve resource telemetry provenance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
287. **Isolate private task contexts.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
288. **Permission-check cross-task references.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

### J. Audit, security, explanation and release criteria (289–328)
289. **Enforce role-bound workspace access.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
290. **Enforce purpose limitation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
291. **Minimize copied private data.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
292. **Preserve user instruction attribution.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
293. **Preserve canonical safety authority.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
294. **Prevent workspace policy mutation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
295. **Prevent workspace permission mutation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
296. **Prevent workspace tool authorization.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
297. **Prevent physical actuation authorization.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
298. **Prevent production control authorization.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
299. **Prevent emergency-stop override.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
300. **Require human governance for policy change.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
301. **Version policy per decision.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
302. **Keep audit log append-only.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
303. **Record operation identity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
304. **Record actor identity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
305. **Record timestamps.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
306. **Record source references.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
307. **Record rejected operation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
308. **Record failed operation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
309. **Record recovery operation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
310. **Declare retention period.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
311. **Route deletion through canonical owner.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
312. **Do not claim deletion without evidence.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
313. **Make replay read-only.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
314. **Apply access control to export.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
315. **Preserve provenance in export.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
316. **Record redactions.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
317. **Verify snapshot integrity.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
318. **Do not assume hidden cross-session persistence.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
319. **Do not assume unapproved telemetry collection.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
320. **Do not enable covert surveillance.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
321. **Do not reuse task data for unrelated purpose.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
322. **Require permission for external monitoring.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
323. **Provide human escalation.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
324. **Block unsafe transition after governance failure.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
325. **Explain admission decision.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
326. **Explain eviction decision.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
327. **Explain restoration decision.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.
328. **Make auditability a release criterion.** — fixture: synthetic records; oracle: explicit expected state; record decision, provenance and resource cost.

## 4. Acceptance criteria

- Workspace identity, lifecycle and snapshots are reproducible.
- Intake preserves source provenance, type, access and temporal validity.
- Attention gating is explainable and deterministic for fixed inputs/policy.
- Relevance, urgency, uncertainty, safety and user priority remain distinct.
- Pointer bindings resolve to the correct canonical owner and version.
- Contradictions and unresolved hypotheses remain visible.
- Capacity pressure never silently deletes canonical data.
- Deactivation and restoration preserve provenance and obligations.
- Task switching checkpoints outgoing state and validates incoming state.
- Context reinstatement does not assume old context remains current.
- Prospective monitoring is bounded and context-gated.
- Compression preserves critical semantics and links to originals.
- Degraded operation preserves protected constraints.
- Audit and privacy rules hold under failure injection.

## 5. Execution record

| Component | Status |
|---|---|
| Validation scenarios authored | 328 specified |
| Workspace ledger | NOT_IMPLEMENTED |
| Candidate admission/gating | NOT_IMPLEMENTED |
| Pointer/reference resolver | NOT_IMPLEMENTED |
| Checkpoint and restoration | NOT_IMPLEMENTED |
| Task-switch controller | NOT_IMPLEMENTED |
| Prospective cue monitor | NOT_IMPLEMENTED |
| Compression/consistency audit | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
