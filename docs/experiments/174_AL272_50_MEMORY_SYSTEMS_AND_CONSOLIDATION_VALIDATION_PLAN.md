# EXP-174 — AL-272-50 Memory Systems and Consolidation Validation Plan

**Parent:** AL-272-50  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate typed episodic, semantic, procedural, working-context, system-history, reconstruction and consolidation contracts. Verify immutable lineage, source monitoring, temporal semantics, retrieval correctness, abstraction safeguards, procedural applicability, retention distinctions, privacy and cross-owner governance.

## 2. Fixture families

- immutable event records with distinct event/observation/ingestion times;
- partial-order and conflicting-timestamp timelines;
- direct observations, user statements, external claims, inferences and hypotheses;
- reconstructed episodes with missing events and alternative timelines;
- repeated episodes with shared upstream sources;
- semantically similar but distinct entities and contexts;
- semantic claims with support, contradiction, retraction and supersession;
- successful and failed procedural traces;
- procedures with narrow and broad applicability envelopes;
- held-out episodes and counterexamples;
- working-context eviction and checkpoint/resume;
- system-history events for proposed, approved, executed and failed actions;
- retrieval with stale, retracted, conflicting and unauthorized records;
- lossy summaries with known omissions;
- tenant-isolation and privacy boundary cases;
- archival, expiry, deletion and retention-blocked cases.

## 3. Validation scenarios

### A. Object typing and identity
1. Episodic trace has stable identity.
2. Semantic claim has stable identity.
3. Procedural record has stable identity.
4. Reconstruction has stable identity.
5. Consolidation candidate has stable identity.
6. Object type cannot be silently changed.
7. Revisions are explicit.
8. Derived object links to source revisions.
9. Similar objects remain separately addressable.
10. Cross-type references are typed.
11. Working context is not canonical memory.
12. System-history projection is not a separate source of truth.
13. Imported memory is untrusted until validated.
14. Unknown object type is rejected or quarantined.
15. Object schema version is recorded.
16. Unsupported schema version is explicit.
17. Missing identity is not fabricated.
18. Duplicate identity conflict is detected.
19. Object lineage is traversable.
20. Object owner is explicit.

### B. Event and temporal integrity
21. Event time is distinct from ingestion time.
22. Observation time is distinct from event time.
23. Processing time is distinct from ingestion time.
24. Decision time is distinct from execution time.
25. Publication time is distinct from validity interval.
26. Timezone is preserved.
27. Clock source is preserved.
28. Clock precision is preserved.
29. Clock synchronization status is preserved.
30. Unknown timestamp remains unknown.
31. Coarse timestamp remains coarse.
32. Conflicting timestamps remain conflicting.
33. Partial order is represented.
34. Unknown order is not forced into total order.
35. Overlapping intervals are represented.
36. Recurring events retain occurrence lineage.
37. Timezone conversion is reproducible.
38. Daylight-saving boundary is tested.
39. Clock drift is represented.
40. Event sequence reconstruction exposes assumptions.
41. Causal order is not inferred from chronology alone.
42. Missing event is not fabricated.
43. Event duration uncertainty is preserved.
44. Out-of-order ingestion is supported.
45. Event corrections create linked amendments.
46. Original event revision remains inspectable.
47. Event source is preserved.
48. Event context is preserved.
49. Environment revision is preserved.
50. Task identity is preserved.

### C. Source monitoring and epistemic provenance
51. Direct user statement has distinct label.
52. Direct system observation has distinct label.
53. External source assertion has distinct label.
54. Measured result has distinct label.
55. Verified execution result has distinct label.
56. Canonical fact reference has distinct label.
57. Derived inference has distinct label.
58. Hypothesis has distinct label.
59. Assumption has distinct label.
60. Reconstruction has distinct label.
61. Summary has distinct label.
62. Model output has distinct label.
63. Unknown origin remains unknown.
64. Label survives summary generation.
65. Label survives retrieval ranking.
66. Label survives export/import.
67. Model output is not treated as evidence.
68. Inference is not reported as direct observation.
69. Source attribution is exact where available.
70. Missing source is reported.
71. Source span is preserved.
72. Source revision is preserved.
73. Hash mismatch is detected.
74. Corrupted payload is quarantined.
75. Partial source remains partial.
76. External source authority is not inferred from fluency.
77. Independent corroboration requires source independence analysis.
78. Copied claim is not counted as independent source.
79. Shared upstream evidence is detected.
80. Source retraction propagates to dependent projections.

### D. Semantic abstraction and consolidation
81. Consolidation source set is explicit.
82. Source inclusion rationale is recorded.
83. Source exclusion rationale is recorded.
84. Transformation algorithm is versioned.
85. Semantic normalization preserves meaning.
86. Lossy normalization is labeled.
87. Entity alignment uses canonical identity contract.
88. Similar labels do not prove identity.
89. Relation roles are preserved.
90. Context qualifiers are preserved.
91. Temporal scope is preserved.
92. Negation is preserved.
93. Modality is preserved.
94. Quantifiers are preserved.
95. Causal semantics are preserved.
96. Counterexamples are retained.
97. Exceptions are retained.
98. Negative evidence is retained.
99. Shared-source bias is assessed.
100. Selection bias is considered.
101. Repetition is not treated as truth.
102. Frequency does not imply generality.
103. Held-out episodes are evaluated.
104. Alternative explanations are retained.
105. Candidate abstraction has uncertainty.
106. Candidate abstraction is not canonical fact.
107. Canonical owner is explicit.
108. Owner review is required for promotion.
109. Approval binds exact revision.
110. Rejected candidate retains rationale.
111. Conflicted candidate remains conflicted.
112. Insufficient evidence remains pending.
113. Consolidation does not delete episodic sources.
114. Consolidation is replayable from manifest.
115. Semantic diff is available.
116. Retraction propagates to candidate descendants.
117. Supersession preserves history.
118. Candidate lineage is complete.
119. No duplicate knowledge graph is created.
120. No duplicate entity registry is created.

### E. Procedural memory and competence governance
121. Observed action sequence is not automatically procedure.
122. Procedure identity is stable.
123. Procedure revision is explicit.
124. Input types are declared.
125. Output types are declared.
126. Preconditions are explicit.
127. Postconditions are explicit.
128. Invariants are explicit.
129. Side effects are explicit.
130. Resource constraints are explicit.
131. Termination conditions are explicit.
132. Failure modes are explicit.
133. Recovery behavior is explicit.
134. Applicability envelope is explicit.
135. Version constraints are explicit.
136. Authority constraints are explicit.
137. Dependencies are explicit.
138. Successful run does not prove universal validity.
139. Repeated successful runs do not prove safety.
140. Counterexample evidence is linked.
141. Independent verification is distinguished from self-check.
142. Regression evidence is linked.
143. Test definition is distinct from test execution.
144. Implementation is distinct from specification.
145. Approval is distinct from runtime activation.
146. AL-073 remains skill registry owner.
147. Unverified procedure is not shown as approved skill.
148. Narrow applicability is preserved.
149. Domain transfer requires AL-272-32.
150. Composition requires AL-272-33.
151. No automatic skill promotion occurs.
152. No runtime permission is granted.

### F. Working context and system history
153. Working context is task-scoped.
154. Working context has declared size/budget.
155. Working context references canonical records.
156. Eviction does not delete source records.
157. Eviction does not reduce truth status.
158. Checkpoint binds task and state revision.
159. Resume validates checkpoint revision.
160. Stale checkpoint is rejected or reviewed.
161. Interruption state is preserved where supported.
162. Attention owner remains AL-272-36.
163. System-history projection derives from event records.
164. Proposed action is distinct from approved action.
165. Approved action is distinct from executed action.
166. Tool request is distinct from tool result.
167. Failed action remains recorded as failed.
168. Approval binds exact action revision.
169. User action is distinct from system action.
170. System-history view is auditable.
171. System-history view makes no consciousness claim.
172. Missing history interval is disclosed.
173. Duplicate history projection does not duplicate source event.
174. History reconstruction preserves partial ordering.
175. Sensitive history is access-controlled.

### G. Retrieval, reconstruction and interference
176. Retrieval intent is parsed.
177. Retrieval target type is explicit.
178. Access check precedes content exposure.
179. Privacy filtering precedes result rendering.
180. Tenant boundary applies to candidate generation.
181. Tenant boundary applies to ranking.
182. Tenant boundary applies to final output.
183. Lexical retrieval is candidate generation only.
184. Semantic similarity is candidate generation only.
185. Entity resolution follows canonical owner.
186. Retrieval ranking criteria are declared.
187. Retrieval score is not truth confidence.
188. Retrieval trace is preserved.
189. Source record can be opened from derived output.
190. Stale record is labeled.
191. Superseded record is labeled.
192. Retracted record is labeled.
193. Conflicted record is labeled.
194. Unauthorized record is not exposed.
195. Multiple competing records may be returned.
196. Incomparable candidates remain incomparable.
197. Missing evidence is reported.
198. Reconstruction binds source set.
199. Reconstruction binds assumptions.
200. Reconstruction binds omitted sources.
201. Reconstruction binds ordering confidence.
202. Reconstruction preserves gaps.
203. Reconstruction preserves contradictions.
204. Reconstruction preserves alternative timelines.
205. Reconstruction is labeled not directly observed.
206. Reconstruction is not re-ingested as source event.
207. Unsupported details are not inserted.
208. Similar episodes with different context remain distinct.
209. Alias collision is detected.
210. Context contamination is tested.
211. Version mismatch is detected.
212. Schema-driven distortion is tested.
213. Retrieval-induced updates create linked revisions.
214. Old source representation remains auditable.
215. Recall fluency is not treated as confidence.

### H. Summary, retention, privacy and lifecycle
216. Summary binds source IDs.
217. Summary binds source revisions.
218. Summary scope is explicit.
219. Omitted categories are declared.
220. Lossy summary is labeled.
221. Summary transformation is versioned.
222. Summary uncertainty is preserved.
223. Summary refresh time is recorded.
224. Summary completeness criterion is explicit.
225. Known omission is detected.
226. Summary does not replace source.
227. Cache expiry is distinct from deletion.
228. Working-memory eviction is distinct from archival.
229. Retrieval demotion is distinct from forgetting.
230. Archival is distinct from deletion.
231. Semantic supersession is distinct from source retraction.
232. Retraction is distinct from legal deletion.
233. Retention expiry is policy-bound.
234. User deletion follows applicable controls.
235. Legal retention obligation is checked.
236. Historical validity is distinct from current validity.
237. Staleness is domain-specific.
238. Memory age alone does not imply falsity.
239. No universal decay reduces truth confidence.
240. Privacy purpose is explicit.
241. Data minimization is enforced.
242. Credentials are excluded from ordinary memory.
243. Raw media retention is bounded by policy.
244. External disclosure requires authority.
245. Cross-tenant retrieval is blocked.
246. Cross-user leakage test is present.
247. Access logs follow policy.
248. Imported data is quarantined until validation.
249. Deletion action is auditable where lawful.
250. No automatic deletion or promotion occurs.

## 4. Acceptance criteria

- All memory classes have distinct typed contracts and owner routing.
- Source-monitoring labels survive encoding, consolidation, retrieval and summarization.
- Temporal uncertainty and partial ordering remain explicit.
- Consolidation preserves counterexamples, provenance and source traces.
- Procedural promotion requires verification and owner approval.
- Retrieval and reconstruction do not invent missing events.
- Working-context eviction does not mutate canonical memory.
- Privacy and tenant boundaries are tested end to end.
- Retention, archival, supersession, retraction and deletion are separate lifecycle states.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 250 specified |
| Episodic event store integration | NOT_IMPLEMENTED |
| Semantic consolidation pipeline | NOT_IMPLEMENTED |
| Procedural memory integration | NOT_IMPLEMENTED |
| Source-monitoring/reconstruction engine | NOT_IMPLEMENTED |
| Retrieval and temporal index integration | NOT_IMPLEMENTED |
| Summary lineage/coverage evaluator | NOT_IMPLEMENTED |
| Privacy and tenant-isolation tests | NOT_STARTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Scientific/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
