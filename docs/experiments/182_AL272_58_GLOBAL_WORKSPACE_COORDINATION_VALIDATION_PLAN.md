# EXP-182 — AL-272-58 Global Workspace Coordination Validation Plan

**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Objective

Validate the local coordination substrate before connecting live competencies. Test message integrity, selective routing, subscription governance, delivery semantics, idempotency, provenance, semantic integration, contradiction handling, bounded feedback, privacy isolation, authority boundaries, backpressure, recovery and read-only replay.

The initial environment is synthetic and offline. No external broker, live competency execution, network monitoring, tool invocation, physical actuation or production deployment is required.

## 2. Fixture contract

Each fixture contains scenario ID/version and deterministic seed; competency registry snapshot and contract versions; producer/consumer identities, availability and permissions; message envelope, payload, epistemic type and provenance graph; subscriptions and routing policy; task/workspace/run IDs; resource budgets and injected failures; expected recipients and exclusions; delivery/processing/verification states; canonical ownership and projection; conflict branches; audit trace; expected recovery behavior.

## 3. Scenario suite

320 individually specified scenarios:

### A. Message integrity (1–32)
1. **Valid observation envelope** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
2. **Missing message identifier** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
3. **Duplicate identical message** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
4. **Duplicate conflicting content** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
5. **Unknown schema version** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
6. **Missing producer identity** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
7. **Unregistered producer version** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
8. **Invalid payload type** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
9. **Oversized payload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
10. **Malformed provenance** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
11. **Unknown source origin** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
12. **Derived message without parents** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
13. **Invalid parent reference** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
14. **Lineage cycle** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
15. **Missing epistemic status** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
16. **Observation mislabeled verified** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
17. **Inference mislabeled observation** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
18. **Hypothesis with assumptions** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
19. **Execution report without trace** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
20. **Verification without evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
21. **Expired message** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
22. **Future timestamp uncertainty** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
23. **Invalid validity interval** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
24. **Unsupported units** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
25. **Missing coordinate frame** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
26. **Invalid task scope** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
27. **Cross-task mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
28. **Checksum mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
29. **Unknown required field** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
30. **Optional extension preservation** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
31. **Migration with semantic loss** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
32. **Migration without semantic loss** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### B. Publication and subscriptions (33–64)
33. **Eligible provisional publication** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
34. **Private payload denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
35. **Sensitive audience denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
36. **Malformed result rejected** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
37. **Rejection reason recorded** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
38. **Valid typed subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
39. **Expired subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
40. **Subscription without owner** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
41. **Forbidden data class** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
42. **Budget exceeded** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
43. **Wildcard denied by default** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
44. **Approved global-event subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
45. **Revoked subscription receives no future delivery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
46. **Revocation preserves audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
47. **Subscription update versioned** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
48. **Deterministic matching** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
49. **Topic/type mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
50. **Type/task mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
51. **Unknown semantic filter** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
52. **Purpose mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
53. **Registered but unimplemented consumer** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
54. **Implemented but unavailable consumer** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
55. **Unauthorized consumer** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
56. **Overloaded consumer deferred** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
57. **Dependency not ready** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
58. **Renewal owner approval** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
59. **Duplicate subscriptions** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
60. **Conflicting subscription versions** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
61. **Filter boundary** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
62. **Empty filter** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
63. **Malformed subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
64. **Unauthorized scope expansion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### C. Routing and delivery (65–96)
65. **Single eligible recipient** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
66. **Multiple eligible recipients** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
67. **No eligible recipient** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
68. **Excluded reason recorded** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
69. **Global broadcast justified** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
70. **Global audience restricted** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
71. **Task-specific routing** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
72. **Domain-specific routing** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
73. **Urgency queue order** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
74. **Deterministic priority tie** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
75. **Starvation prevention** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
76. **Protected safety event overload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
77. **At-least-once duplicate delivery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
78. **At-most-once loss report** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
79. **Receipt acknowledgment only** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
80. **Processing acknowledgment** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
81. **Consumer rejection acknowledgment** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
82. **Deferred retry condition** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
83. **Unavailable recipient report** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
84. **Retry exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
85. **Idempotency duplicate** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
86. **Same payload distinct IDs** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
87. **Out-of-order independent messages** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
88. **Causal predecessor missing** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
89. **Concurrent partial order** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
90. **Sequence gap** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
91. **Queued message expiry** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
92. **Queue capacity reached** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
93. **Producer backpressure** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
94. **Fan-out limit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
95. **Delivery failure audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
96. **Broker restart** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### D. Consumer processing (97–128)
97. **Validate before payload use** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
98. **Reject unauthorized producer** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
99. **Reject stale reference** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
100. **Report missing input** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
101. **Typed inference output** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
102. **Hypothesis alternatives** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
103. **Partial result** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
104. **Abstention** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
105. **Processing failure** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
106. **Record software version** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
107. **Record resource cost** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
108. **Retain parent message IDs** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
109. **Retain canonical owner** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
110. **Prevent owner overwrite** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
111. **Prevent self-promotion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
112. **No external action authority** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
113. **No policy mutation** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
114. **Ignore untrusted embedded instruction** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
115. **Idempotent retry after crash** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
116. **Checkpoint and resume** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
117. **Cancellation during processing** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
118. **Timeout with partial result** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
119. **Oversized output** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
120. **Incompatible output schema** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
121. **Contradictory output** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
122. **Assumption and limitation report** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
123. **Verification claim without evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
124. **Completion claim on receipt** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
125. **Unknown provenance output** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
126. **Duplicate correlation ID** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
127. **Declared scope enforcement** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
128. **Independent publication gate** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### E. Semantic integration and conflicts (129–160)
129. **Compatible claims** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
130. **Same-time contradictory claims** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
131. **Different time intervals** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
132. **Incompatible units** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
133. **Different coordinate frames** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
134. **Uncertain entity identity** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
135. **Different population scope** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
136. **Observation/inference conflict** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
137. **Hypothesis/measurement conflict** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
138. **Shared dependent source** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
139. **Independent evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
140. **No majority truth rule** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
141. **No popularity truth rule** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
142. **Domain consensus prerequisites** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
143. **Unavailable consensus abstains** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
144. **Preserve conflict branches** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
145. **Route conflict to owner** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
146. **Request discriminating evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
147. **Partial supporting evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
148. **Evidence weakens both** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
149. **Scoped correction** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
150. **Retraction preserves history** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
151. **Late evidence projection update** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
152. **Conflicting schema versions** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
153. **Temporal mismatch not direct conflict** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
154. **Correlation not causation** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
155. **Retain negative evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
156. **Unknown evidence status** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
157. **Integrate into AL-272-57** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
158. **Deny inaccessible payload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
159. **Preserve provenance chain** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
160. **Projection remains noncanonical** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### F. Feedback and cycles (161–192)
161. **One-step feedback** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
162. **Bounded two-competency cycle** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
163. **Self-triggering subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
164. **Repeated ancestry cycle** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
165. **Oscillating claims** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
166. **No-progress termination** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
167. **Iteration exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
168. **Hop exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
169. **Deadline expiry** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
170. **CPU budget exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
171. **Memory budget exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
172. **Queue budget exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
173. **Fan-out exhaustion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
174. **Missing feedback target** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
175. **Out-of-scope request** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
176. **Missing feedback purpose** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
177. **No action authorization** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
178. **Duplicate trigger idempotent** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
179. **Retain independent evidence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
180. **Declared recursion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
181. **Forbidden recursion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
182. **Cancellation distinct completion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
183. **Suspension preserves pending** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
184. **Resume revalidates versions** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
185. **Partial run marked incomplete** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
186. **Timeout not negative result** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
187. **Stalled run escalated** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
188. **Progress criterion satisfied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
189. **Unknown progress criterion** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
190. **Termination reason recorded** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
191. **Concurrent runs isolated** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
192. **Run ID collision rejected** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### G. Dependency and projection (193–224)
193. **Required dependency available** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
194. **Required dependency missing** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
195. **Optional dependency unavailable** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
196. **Conditional dependency activated** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
197. **Version mismatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
198. **Dependency cycle rejected** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
199. **Allowed declared cycle** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
200. **Missing contract** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
201. **Registered not queried** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
202. **Query failed** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
203. **Consumer declined** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
204. **Pending response** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
205. **Unavailable at dispatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
206. **Partial result** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
207. **List contributors** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
208. **List excluded competencies** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
209. **List unqueried competencies** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
210. **List failed competencies** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
211. **List pending competencies** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
212. **Expose conflicts** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
213. **Preserve alternatives** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
214. **Projection timestamp** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
215. **Projection schema version** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
216. **Projection reproducible** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
217. **Not exhaustive by default** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
218. **No implied consensus** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
219. **No implied truth** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
220. **No authorization grant** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
221. **Canonical references** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
222. **No duplicate canonical records** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
223. **Concurrent snapshots** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
224. **Rebuild after late event** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### H. Security and safety (225–256)
225. **Authorized same-task delivery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
226. **Unauthorized cross-task denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
227. **Purpose violation denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
228. **Sensitive payload redacted** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
229. **Redaction lineage retained** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
230. **Authorized declassification** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
231. **Unauthorized declassification denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
232. **Fake system instruction in payload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
233. **Payload expands subscription** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
234. **Payload creates permission** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
235. **Payload invokes tool** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
236. **Payload authorizes robot movement** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
237. **Payload bypasses emergency stop** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
238. **Payload modifies policy** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
239. **Self-approval attempt** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
240. **Self-promotion attempt** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
241. **Private reference denied** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
242. **Controlled export** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
243. **Redaction manifest** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
244. **Audit access control** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
245. **Retention expiry** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
246. **Deletion routed to owner** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
247. **No hidden persistence** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
248. **No covert monitoring** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
249. **No unrelated task reuse** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
250. **Human escalation** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
251. **Safety event protected under overload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
252. **Policy mismatch blocks dispatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
253. **Permission revoked while queued** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
254. **Recheck permission at consumption** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
255. **Denied delivery audited** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
256. **Governance failure blocks dispatch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### I. Reliability and recovery (257–288)
257. **Poison message quarantine** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
258. **Repeated failure dead-letter** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
259. **Dead-letter capacity** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
260. **Dead-letter lineage** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
261. **Broker crash** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
262. **Consumer crash** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
263. **Producer crash** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
264. **Partial batch delivery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
265. **Duplicate batch delivery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
266. **Corrupt queue snapshot** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
267. **Retain valid checkpoint** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
268. **Recover consumer offset** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
269. **Idempotent replay** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
270. **Replay no side effect** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
271. **Replay missing source** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
272. **Replay with schema migration** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
273. **Concurrent consumer update** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
274. **Partial write** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
275. **Storage unavailable** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
276. **Disk full** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
277. **Network interruption** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
278. **Clock drift** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
279. **Ordering ambiguity** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
280. **Bounded retry backoff** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
281. **Retry storm throttling** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
282. **Backpressure recovery** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
283. **Protected event load shedding** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
284. **Low-priority message shedding** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
285. **Graceful queue drain** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
286. **Forced shutdown checkpoint** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
287. **Report lost events** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
288. **Never fabricate recovery events** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

### J. Audit and evolution (289–320)
289. **Routing decision audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
290. **Recipient exclusion audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
291. **Subscription version audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
292. **Publication audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
293. **Delivery acknowledgment audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
294. **Consumer trace** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
295. **Conflict decision audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
296. **Human adjudication audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
297. **Resource measurement audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
298. **Quarantine audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
299. **Replay audit** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
300. **Delivery vs processing metrics** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
301. **Processing vs verification metrics** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
302. **Integration vs consensus metrics** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
303. **Consensus vs truth metrics** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
304. **Registered vs available metrics** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
305. **Explain recipient selection** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
306. **Explain priority** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
307. **Explain conflict branch** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
308. **Deterministic benchmark seed** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
309. **Version benchmark workload** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
310. **Record hardware profile** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
311. **Backward schema compatibility** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
312. **Forward schema compatibility** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
313. **Incompatible migration** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
314. **Routing policy regression review** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
315. **Contract change approval** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
316. **Subscription rollback** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
317. **Replay after policy change** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
318. **Append-only audit log** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
319. **No automatic self-modification** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.
320. **Evidence-bounded release claim** — deterministic synthetic fixture; oracle records expected decision, recipients, state transition and audit lineage.

## 4. Acceptance criteria

- Invalid, unauthorized, stale and incompatible messages are rejected.
- Routing is selective and deterministic for fixed policy/input.
- Subscription scope, expiry and purpose are enforced.
- Duplicate delivery is idempotent.
- Delivery, processing, integration, consensus and verification are distinct.
- Provenance and canonical ownership survive transformations.
- Semantic incompatibility is detected before claim comparison.
- Contradictions remain explicit and owner-routed.
- Feedback cycles terminate within declared budgets.
- Projection reports unqueried, unavailable, declined, failed and pending competencies separately.
- Privacy and safety boundaries hold under adversarial payloads.
- Backpressure and crash recovery preserve protected events and never fabricate missing data.
- Replay is deterministic and read-only.

## 5. Execution record

| Component | Status |
|---|---|
| Message envelope/schema | NOT_IMPLEMENTED |
| Publication gate | NOT_IMPLEMENTED |
| Subscription registry | NOT_IMPLEMENTED |
| Selective router | NOT_IMPLEMENTED |
| Delivery/idempotency | NOT_IMPLEMENTED |
| Consumer adapter | NOT_IMPLEMENTED |
| Provenance ledger | NOT_IMPLEMENTED |
| Conflict/integration coordinator | NOT_IMPLEMENTED |
| Cycle controller | NOT_IMPLEMENTED |
| Projection builder | NOT_IMPLEMENTED |
| Backpressure/recovery | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
