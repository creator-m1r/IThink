# AL-AR04-272-57 — Attention, Working Memory, Cognitive Workspace and Dynamic Information Integration

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Purpose

Define an auditable cognitive workspace that selects and maintains task-relevant information under explicit resource constraints; binds information to canonical entities, events, goals and contexts; protects critical constraints; handles contradictions; supports task interruption and resumption; and integrates distributed knowledge without duplicating canonical ownership.

The workspace is a temporary, task-scoped coordination layer. It is not a replacement for long-term memory, the world model, task planner, event store, knowledge graph, provenance system or safety authority.

**Core invariant:** removing an item from active attention is deactivation, not deletion. An item can be out of focus while remaining recoverable through a durable reference and checkpoint.

## 2. Research basis and engineering interpretation

### 2.1 Cognitive stability and flexibility
Egner (2023), *Principles of cognitive control over task focus and task switching*, distinguishes cognitive stability (protecting task focus from distraction) and flexibility (readiness to switch). The paper proposes separate mechanisms whose regulation can be shaped by recent task demands and episodic reinstatement.
https://doi.org/10.1038/s44159-023-00234-4

Badre (2025), *Cognitive Control*, reviews context-sensitive behavior selection and monitoring of ongoing behavior within a control-systems framework.
https://pmc.ncbi.nlm.nih.gov/articles/PMC12203801/

**Engineering interpretation:** represent focus stability and switch readiness as separate state variables. Do not treat every new input as a task switch; do not make focus immovable when a critical interrupt arrives.

### 2.2 Working-memory gating and updating
Kessler & Verschooren (2025), *Working memory updating for free items and for item-to-context bindings: When attention is enough and when gating is needed*, examines when attentional selection suffices and when gating is needed to update working-memory content and bindings.
https://doi.org/10.3758/s13421-025-01728-7

Van Dooren, Jongkees & Sellaro (2025), *Self-prioritization in working memory gating*, describes input gating as regulating what enters working memory and what remains outside it.
https://doi.org/10.3758/s13414-024-02869-8

**Engineering interpretation:** implement an explicit admission gate, update policy and binding integrity checks. An update to an item must not accidentally replace its task, entity or context association.

### 2.3 Context-dependent reactivation
Özdemir et al. (2024), *Effects of Context Changes on Memory Reactivation*, reports that context changes can trigger reactivation of long-term memory during working-memory tasks.
https://pmc.ncbi.nlm.nih.gov/articles/PMC11376331/

**Engineering interpretation:** context cues may help restore prior task state, but restoration is a hypothesis-driven retrieval process. Revalidate freshness, permissions, task status and changed constraints before reinstatement.

### 2.4 Strategic prioritization and prospective monitoring
Allen, Atkinson & Hitch (2024), *Getting value out of working memory through strategic prioritisation*, reviews selective prioritization of high-value items in a capacity-limited system.
https://doi.org/10.1177/17470218241258102

Peper & Ball (2023), *Strategic monitoring improves prospective memory: A meta-analysis*, finds context specification can improve prospective remembering in anticipated contexts while reducing ongoing-task monitoring costs when targets are not anticipated.
https://doi.org/10.1177/17470218231161015

**Engineering interpretation:** prioritize according to explicit task value and obligations; monitor future cues selectively under a budget rather than continuously scanning every possible event.

### 2.5 Pointer-based working-memory representations
Awh & Vogel (2025), *Working memory needs pointers*, argues that working-memory accounts should include pointers tracking entities across time and space and binding them to context.
https://doi.org/10.1016/j.tics.2024.12.006

**Engineering interpretation:** use typed references to canonical entities and source records where practical, with compact task-local descriptors. A pointer must retain identity, version, provenance and access checks; a pointer is not a substitute for source content.

These findings are research inputs, not proof that a software workspace is biologically equivalent to human working memory.

## 3. Design principles

1. **Task-scoped:** every workspace is tied to a task or explicitly declared system context.
2. **Bounded:** memory, compute, latency and monitoring costs are explicit.
3. **Selective:** admission is governed by task relevance, urgency, dependencies, impact, uncertainty and policy.
4. **Recoverable:** deactivation preserves references and checkpoints.
5. **Relational:** items retain entity, event, temporal, spatial, causal and task bindings.
6. **Provenance-preserving:** source and derivation links survive normalization, compression and switching.
7. **Conflict-preserving:** contradictions remain visible until resolved by the appropriate owner.
8. **Interruptible:** stability does not prevent critical interrupts or explicit user-directed switching.
9. **Fair:** deferred tasks cannot starve indefinitely.
10. **Non-authoritative:** workspace priority is not truth, consent, permission or execution authority.

## 4. Scope and non-goals

### In scope
- workspace lifecycle and snapshots;
- candidate intake and normalization;
- relevance, urgency and uncertainty-aware prioritization;
- attention gating;
- bounded working-set allocation;
- pointer/reference-based representation;
- entity/context/temporal/spatial binding;
- relationship and dependency preservation;
- goal, constraint and intermediate-result maintenance;
- contradiction detection and routing;
- update, expiry, protection and eviction;
- checkpointing, task switching and context restoration;
- prospective cues and bounded monitoring;
- multi-task fairness;
- stability/flexibility regulation;
- dynamic integration and traceable compression;
- consistency audits, replay, explanation and resource governance.

### Out of scope
- canonical long-term memory storage;
- canonical entity or world-state ownership;
- canonical planning and goal decomposition;
- event segmentation or event lifecycle ownership;
- autonomous external action or physical actuation;
- replacing the attention owner AL-272-36;
- replacing metareasoning/resource allocation AL-272-35;
- fixed biological capacity assumptions such as a universal item count;
- treating salience, novelty, frequency or recency as truth;
- destructive forgetting or deletion of canonical information.

## 5. Canonical ownership and integration

| Concern | Canonical owner | Workspace role |
|---|---|---|
| World model/entities | AL-113 | task-local references |
| Provenance | AL-050 | retain source lineage |
| Uncertainty | AL-107 | consume and preserve uncertainty |
| Hypothesis lifecycle | AL-131 | expose competing hypotheses |
| Planning and decomposition | AL-272-34 | hold active goal/plan references |
| Resource/metareasoning | AL-272-35 | receive budgets and report costs |
| Attention allocation | AL-272-36 | coordinate active focus policy |
| Prediction | AL-272-37 | retain prediction/error references |
| Causal reasoning | AL-272-38 | preserve causal claims and caveats |
| Information acquisition | AL-272-49 | retrieve relevant evidence |
| Episodic/semantic/procedural memory | AL-272-50 | request and reactivate memory |
| Spatial model | AL-272-51 | bind spatial references |
| Sensorimotor integration | AL-272-52 | accept grounded observations |
| Object identity/tracking | AL-272-53 | preserve object pointers |
| Event/situation model | AL-272-54 | preserve event references |
| Action/goal understanding | AL-272-55 | preserve agent/goal hypotheses |
| Self-model and metacognition | AL-272-56 | expose current capability/uncertainty state |
| Runtime orchestration | AL-028 | schedule workspace operations |
| Safe-stop/emergency authority | AL-089 | retain critical safety constraints |

AL-272-57 owns task-scoped workspace lifecycle, gating, active-set maintenance, context switching, reinstatement and integrated-view contracts. It does not own the canonical information it references.

## 6. Workspace data model

### 6.1 Workspace
- workspace_id;
- schema_version;
- task_id or system_context_id;
- lifecycle_state;
- creation/update timestamps and clock provenance;
- owner and access policy;
- resource budget and current usage;
- focus state and switch-readiness state;
- active item references;
- deferred candidate references;
- protected constraints and obligations;
- pending contradictions;
- checkpoint references;
- prospective cue references;
- policy version;
- snapshot integrity metadata.

### 6.2 Workspace item
- item_id and item_version;
- item_type;
- source_ref and canonical_owner;
- source_version and provenance_ref;
- payload_ref or bounded task-local descriptor;
- entity/event/task/context bindings;
- temporal validity and freshness state;
- relevance, urgency, impact and uncertainty features;
- dependency and relation references;
- protection class;
- active/deferred/deactivated state;
- admission and eviction decision records;
- restoration metadata.

### 6.3 Item states
CANDIDATE → ADMITTED → ACTIVE → DEACTIVATION_PENDING → DEACTIVATED → RESTORATION_PENDING → ACTIVE.
Other terminal or exceptional states include REJECTED, EXPIRED, SOURCE_UNAVAILABLE, ACCESS_DENIED, CONFLICTED and CORRUPT.

State transitions are versioned and auditable. DEACTIVATED is not DELETED.

## 7. Priority model

Do not define one universal salience score and pretend it is objective truth. Maintain a feature vector:

- task relevance;
- goal/dependency criticality;
- deadline and time sensitivity;
- consequence of omission;
- evidence quality;
- uncertainty and need for verification;
- freshness and expiry;
- user-declared priority;
- safety/protection class;
- restoration cost;
- resource cost;
- interruption cost;
- starvation/aging factor.

A policy may compute a ranking from these features, but:
- weights and thresholds are versioned;
- hard protection rules are applied before ordinary ranking;
- uncertainty is not silently converted to truth probability;
- unknown features remain unknown;
- ranking ties have deterministic resolution;
- the explanation exposes contributing factors;
- priority never authorizes action or overrides access restrictions.

## 8. Admission, maintenance and eviction

1. Validate candidate identity, source and access.
2. Normalize metadata without rewriting source content.
3. Resolve canonical references and freshness.
4. Compute task relevance and obligations.
5. Apply hard protection and safety rules.
6. Estimate incremental resource cost.
7. Evaluate active-set capacity.
8. Admit, defer or reject with an auditable reason.
9. Bind item to entity, event, task and context references.
10. Preserve dependencies and unresolved conflicts.
11. Recompute priority when task state changes.
12. If capacity pressure occurs, select only eligible eviction candidates.
13. Checkpoint before deactivation.
14. Preserve durable references and restoration metadata.
15. Revalidate source and policy on restoration.

Capacity is not a fixed count of items. A single complex engineering model can cost more than many small facts. Budgeting must account for representation size, relation count, active computation and access latency.

## 9. Focus stability and flexibility

Maintain at least two separate control variables:
- **focus stability:** resistance to low-value distraction while executing the current task;
- **switch readiness:** ability to react to task changes, critical interrupts and explicit user direction.

The controller may adapt both using recent task demands, switch outcomes, context volatility and explicit priorities. It must not infer that a new message always cancels the previous task. Critical safety signals and explicit user commands are handled according to authority and policy.

## 10. Interruption and context restoration

Before switching:
- capture current execution point;
- checkpoint active goals and constraints;
- retain intermediate results and unresolved hypotheses;
- preserve pending verification and external dependencies;
- record interruption source and return conditions.

On return:
- identify the task through stable IDs and context cues;
- retrieve the latest checkpoint;
- check task status, user cancellation and deadlines;
- revalidate source versions, permissions and constraints;
- surface changes that occurred during interruption;
- restore only the needed active set;
- preserve the old episode as history.

Context similarity is a retrieval cue, not proof that the old state is still valid.

## 11. Prospective cue monitoring

A prospective cue is an explicit trigger for reconsidering a deferred task or memory. It must include trigger semantics, owner, expiry, monitoring scope, resource budget and authorization.

Examples:
- a deadline approaches;
- a specified file changes;
- an external task reports completion;
- a user returns to a named project;
- a sensor reports a declared condition.

Do not continuously monitor all sources. Use context-gated monitoring and explicit budgets. A cue match triggers re-evaluation; it does not prove task completion or authorize an action.

## 12. Dynamic information integration

The integrated view is a derived, task-local projection. It combines source references and relationships while retaining:
- original claim boundaries;
- fact/inference distinction;
- provenance;
- uncertainty;
- temporal validity;
- contradictory evidence;
- units and coordinate frames;
- entity identity uncertainty;
- missing or unavailable sources;
- unresolved questions.

Compression must be reversible through source references or explicitly declare information loss. Negation, exceptions, numerical units, causal caveats, alternative hypotheses and safety constraints must not disappear from a summary.

## 13. Procedures

### AL272-57-01 — WORKSPACE INITIALIZATION
Create a versioned workspace for a bounded task context, with explicit owner, scope, budget, lifecycle and evidence policy.

### AL272-57-02 — TASK CONTEXT REGISTRATION
Register task identity, active goals, acceptance criteria, constraints, deadline and canonical references without copying their ownership.

### AL272-57-03 — INFORMATION CANDIDATE INTAKE
Accept candidate items from perception, memory, planning, event, action, tool and user-input channels with provenance.

### AL272-57-04 — CANDIDATE NORMALIZATION
Normalize metadata and reference structure while preserving original content, source identity and modality.

### AL272-57-05 — RELEVANCE ESTIMATION
Estimate task relevance from explicit goal links, preconditions, dependencies and expected utility; do not equate novelty with relevance.

### AL272-57-06 — URGENCY AND DEADLINE ESTIMATION
Estimate time sensitivity, expiry and consequence of delay independently from general relevance.

### AL272-57-07 — UNCERTAINTY-AWARE PRIORITIZATION
Prioritize candidates using evidence quality, uncertainty, decision impact and verification need without converting uncertainty into truth.

### AL272-57-08 — ATTENTION GATING
Admit, defer or reject workspace candidates through a governed gate with a recorded reason.

### AL272-57-09 — WORKING-SET ALLOCATION
Allocate bounded active slots or resource units according to task demands, item complexity and available compute/memory.

### AL272-57-10 — POINTER-BASED REPRESENTATION
Represent large or canonical objects through stable typed references and compact task-local descriptors rather than uncontrolled copies.

### AL272-57-11 — ENTITY AND CONTEXT BINDING
Bind items to canonical entity, event, temporal, spatial, agent and task-context identifiers.

### AL272-57-12 — RELATIONSHIP PRESERVATION
Preserve dependency, causal, temporal, spatial, contradiction, support and derivation links between active items.

### AL272-57-13 — GOAL-AND-CONSTRAINT MAINTENANCE
Keep active goals, subgoals, constraints, prohibitions and acceptance criteria addressable during reasoning.

### AL272-57-14 — INTERMEDIATE-RESULT MAINTENANCE
Retain intermediate calculations, assumptions, partial conclusions and pending verification as typed workspace items.

### AL272-57-15 — CONTRADICTION DETECTION
Detect incompatible claims, values, temporal scopes or assumptions without silently choosing one.

### AL272-57-16 — CONFLICT RESOLUTION ROUTING
Route unresolved conflicts to evidence, uncertainty, hypothesis, causal or human-review owners; preserve alternatives.

### AL272-57-17 — WORKSPACE UPDATE AND REPLACEMENT
Update active representations through explicit versioned transitions, retaining prior values and reasons.

### AL272-57-18 — DECAY AND EXPIRY EVALUATION
Evaluate freshness, task relevance and expiry without treating age alone as evidence of irrelevance.

### AL272-57-19 — PROTECTED-ITEM MANAGEMENT
Protect safety constraints, user requirements, critical dependencies and unresolved high-impact warnings from ordinary eviction.

### AL272-57-20 — CAPACITY PRESSURE DETECTION
Detect workspace capacity pressure and predict the cost of admitting additional items.

### AL272-57-21 — EVICTION CANDIDATE SELECTION
Select items for deactivation using explicit utility, dependency, protection, recoverability and fairness criteria.

### AL272-57-22 — DEACTIVATION AND CHECKPOINTING
Move items out of active focus while preserving durable references, state, links and restoration metadata.

### AL272-57-23 — CONTEXT RESTORATION
Restore a paused task from its checkpoint, revalidate freshness and rebuild only the required working set.

### AL272-57-24 — TASK SWITCH READINESS
Maintain switch readiness separately from current task focus, using declared task demand and recent switching evidence.

### AL272-57-25 — INTERRUPTION CAPTURE
Capture interruption source, urgency, current execution point, unsaved state and return conditions.

### AL272-57-26 — TASK SWITCH EXECUTION
Switch workspace focus transactionally, checkpointing the outgoing task and activating the incoming task context.

### AL272-57-27 — CONTEXT REINSTATEMENT
Recognize returning task contexts and reactivate relevant prior episodic state with freshness and conflict checks.

### AL272-57-28 — PROSPECTIVE CUE REGISTRATION
Register explicit future triggers, deadlines and conditions that should reactivate deferred tasks or memories.

### AL272-57-29 — PROSPECTIVE CUE MONITORING
Monitor only authorized, relevant cues within a declared resource budget; disengage monitoring when conditions do not warrant it.

### AL272-57-30 — MULTI-TASK FAIRNESS
Prevent starvation of deferred tasks through bounded aging, deadlines and explicit priority policies.

### AL272-57-31 — FOCUS STABILITY CONTROL
Protect the current task from low-value distraction while preserving interruptibility for critical signals.

### AL272-57-32 — FOCUS FLEXIBILITY CONTROL
Adjust readiness to switch when task demand, environmental volatility or explicit user direction changes.

### AL272-57-33 — DYNAMIC INFORMATION INTEGRATION
Compose a task-local coherent view from references while preserving source-level distinctions and temporal validity.

### AL272-57-34 — INFORMATION COMPRESSION WITH TRACEABILITY
Create bounded summaries or abstractions that preserve critical relations, provenance, uncertainty and links to originals.

### AL272-57-35 — WORKSPACE CONSISTENCY AUDIT
Check active items for dangling references, stale values, invalid bindings, contradictory versions and missing dependencies.

### AL272-57-36 — WORKSPACE SNAPSHOT AND REPLAY
Capture immutable snapshots and support read-only reconstruction of active workspace state.

### AL272-57-37 — ATTENTION EXPLANATION
Explain why an item was admitted, prioritized, protected, deferred, evicted or restored using auditable factors.

### AL272-57-38 — WORKSPACE RESOURCE GOVERNANCE
Coordinate memory, compute, latency and monitoring budgets with AL-272-35 without exceeding policy.

### AL272-57-39 — SAFE DEGRADATION AND RECOVERY
On storage, memory, context or retrieval failure, preserve critical constraints, checkpoint and enter a declared degraded mode.

### AL272-57-40 — WORKSPACE GOVERNANCE AND VERSIONING
Version policies and workspace schemas; require governed approval for policy changes and preserve rollback history.

## 14. Invariants

The following 397 invariants are mandatory architecture constraints.

### Workspace identity and lifecycle
1. Every workspace has a stable identifier.
2. Every workspace has a schema version.
3. Every workspace has an owning task or explicit system scope.
4. Every workspace has a creation timestamp.
5. Every workspace records its current lifecycle state.
6. Every workspace declares its resource budget.
7. Every workspace declares its retention policy.
8. Every workspace declares its access policy.
9. Every workspace snapshot is versioned.
10. Workspace history is append-only.
11. Workspace state is reconstructible from retained events.
12. A workspace is not the canonical memory store.
13. A workspace is not the canonical world model.
14. A workspace is not the canonical task planner.
15. Workspace references preserve canonical ownership.
16. A task-local descriptor does not replace its source object.
17. A workspace may be partial.
18. Partial workspace state is explicitly marked.
19. Unknown workspace fields remain unknown.
20. Missing fields are not silently defaulted to factual values.
21. Closed workspaces are not silently reactivated.
22. Expired workspaces retain audit references under policy.
23. Workspace identity is not reused for a different task.
24. Concurrent workspaces have distinct identities.
25. Parent-child workspace links are explicit.
26. Workspace migration preserves item identity.
27. Schema migration is versioned.
28. Migration failure preserves the previous snapshot.
29. Workspace deletion follows retention policy.
30. Workspace access is authorized.
31. Workspace changes record actor or system process.
32. Workspace changes record reason.
33. Workspace time fields retain clock provenance.
34. Workspace supports deterministic ordering of recorded events.
35. Workspace supports read-only inspection.
36. Workspace replay cannot mutate source memory.
37. Workspace snapshots identify incomplete capture.
38. Workspace state cannot grant permissions.
39. Workspace policy cannot self-modify without approval.
40. Workspace lifecycle transitions are validated.

### Candidate intake and provenance
41. Every candidate has a stable candidate identifier.
42. Every candidate has a source reference or explicit synthetic origin.
43. Every candidate records observation or creation time.
44. Every candidate records ingestion time separately where available.
45. Every candidate preserves source version.
46. Every candidate preserves source modality.
47. Every candidate preserves source confidence as supplied.
48. Source confidence is not replaced by workspace priority.
49. Candidate content is not silently rewritten during normalization.
50. Normalization is reversible or retains the original.
51. Candidate identity differs from canonical entity identity.
52. Duplicate candidates can reference one canonical entity.
53. Conflicting candidates are not deduplicated as identical facts.
54. A candidate may be a fact, hypothesis, instruction, constraint, event or result.
55. Candidate type is explicit.
56. Candidate validity interval is preserved.
57. Candidate access restrictions are preserved.
58. Candidate sensitivity labels are preserved.
59. Unavailable source content is not fabricated.
60. Retrieval failure is recorded distinctly.
61. Candidate admission records the gate decision.
62. Candidate rejection records a reason.
63. Deferred candidates remain discoverable under policy.
64. Candidate references are checked before use.
65. Broken references are marked broken.
66. External data freshness is evaluated.
67. Stale data is not presented as current.
68. Candidate lineage survives summarization.
69. Candidate lineage survives task switching.
70. User constraints remain attributable to user input.
71. Safety constraints retain their authority source.
72. Tool outputs retain actual tool provenance.
73. Derived candidates identify derivation procedure.
74. Inference candidates remain distinct from observations.
75. Candidate uncertainty is retained.
76. Candidate conflict metadata is retained.
77. Candidate scope is explicit.
78. Candidate access is permission-checked.
79. Candidate intake is bounded by resource limits.
80. Candidate intake failures are auditable.

### Attention selection and gating
81. Attention priority is not treated as truth probability.
82. Relevance is evaluated against explicit task goals.
83. Relevance can be unknown.
84. Novelty alone does not determine relevance.
85. Urgency is separate from relevance.
86. Deadline is separate from importance.
87. Decision impact is recorded where estimable.
88. Evidence quality is separate from salience.
89. Uncertainty is preserved in priority calculations.
90. High uncertainty does not automatically imply high priority.
91. Low confidence does not automatically imply irrelevance.
92. Safety-critical items receive protected treatment.
93. Explicit user constraints are not silently evicted.
94. Active prohibitions remain addressable.
95. Critical unresolved contradictions remain visible.
96. Dependencies of active operations are retained.
97. Required preconditions remain active until resolved.
98. Verification obligations remain addressable.
99. Priority policy is versioned.
100. Priority inputs are auditable.
101. Priority ties have deterministic handling.
102. Priority updates are timestamped.
103. Attention gate has admit, defer and reject outcomes.
104. Gate rejection does not delete source information.
105. Gate decisions can be reconsidered.
106. Gate decisions record policy version.
107. Gate decisions record evidence state.
108. Gate decisions are scoped to a task.
109. Gate does not authorize external action.
110. Gate cannot override access restrictions.
111. Gate does not equate repeated exposure with importance.
112. Gate monitors distraction cost.
113. Gate can admit a low-salience critical cue.
114. Gate can defer a high-volume low-value stream.
115. Gate supports user-directed focus.
116. Gate supports interruptible focus.
117. Gate does not silently change task objectives.
118. Gate has bounded computation.
119. Gate decisions are testable.

### Working-set representation and binding
120. Every active item has a typed representation.
121. Every active item has a stable item identifier.
122. Large source objects use references where practical.
123. References resolve to canonical owners.
124. Reference resolution checks access rights.
125. Reference resolution checks freshness.
126. Reference resolution checks version.
127. Pointer failure is explicit.
128. A pointer is not treated as the full content.
129. Cached excerpts identify source ranges.
130. Copied content preserves source provenance.
131. Entity bindings use canonical entity identifiers.
132. Event bindings use canonical event identifiers.
133. Task bindings use canonical task identifiers.
134. Temporal bindings preserve interval semantics.
135. Spatial bindings preserve coordinate frame.
136. Agent bindings preserve identity uncertainty.
137. Relations have explicit types.
138. Causal relations are not inferred from temporal order alone.
139. Temporal relations preserve uncertainty.
140. Contradiction relations preserve both claims.
141. Support relations preserve evidence direction.
142. Derived relations identify derivation method.
143. Bindings cannot collapse distinct entities without evidence.
144. Entity identity uncertainty is preserved.
145. Occlusion does not imply object deletion.
146. Workspace item version is explicit.
147. Updated items preserve prior version reference.
148. Active item dependencies are explicit.
149. Dangling dependencies are detected.
150. Cycles are allowed only where relation semantics permit.
151. Relation direction is explicit where applicable.
152. Units and coordinate systems are preserved.
153. Language and encoding metadata are preserved where relevant.
154. Multimodal references preserve modality metadata.
155. Missing modalities are not hallucinated.
156. Binding changes are auditable.
157. Binding resolution is bounded.
158. Binding failures do not corrupt unrelated items.
159. Workspace representation is serializable.

### Maintenance, updating and capacity
160. Working-set capacity is explicitly bounded.
161. Capacity units are declared.
162. Capacity is not assumed to be a fixed human item count.
163. Capacity depends on representation size and resource envelope.
164. Admission estimates incremental cost.
165. Update cost is measured or estimated.
166. Maintenance cost is accounted for.
167. Capacity pressure is observable.
168. Capacity pressure does not trigger silent data deletion.
169. Protected items are excluded from ordinary eviction.
170. Eviction candidates are ranked by declared policy.
171. Eviction considers dependency centrality.
172. Eviction considers recoverability.
173. Eviction considers future obligations.
174. Eviction considers expiry.
175. Eviction considers user priority.
176. Eviction considers task continuity.
177. Eviction considers fairness.
178. Eviction reason is recorded.
179. Eviction does not erase canonical source data.
180. Deactivation differs from deletion.
181. Checkpoint precedes destructive replacement.
182. Checkpoint failure blocks unsafe eviction.
183. Eviction preserves restoration pointer.
184. Restoration validates current source version.
185. Restoration rechecks permissions.
186. Restoration rechecks task relevance.
187. Restoration rechecks unresolved conflicts.
188. Stale items are not silently refreshed without provenance.
189. Item decay is not a universal exponential timer.
190. Age alone does not establish irrelevance.
191. Priority changes are auditable.
192. Capacity policy has deterministic tie-breaking.
193. Resource pressure can trigger degraded mode.
194. Degraded mode preserves critical constraints.
195. Repeated admission/eviction thrashing is detected.
196. Workspace compaction preserves key relations.
197. Compression preserves links to originals.
198. Compaction loss is measurable.

### Focus stability, flexibility and switching
199. Current focus is explicitly identified.
200. Focus state is separate from switch readiness.
201. Stability and flexibility are separately represented.
202. Task switch is triggered by explicit cue or policy.
203. Low-value distraction does not automatically switch focus.
204. Critical interrupt can preempt ordinary focus.
205. User-directed switch is recognized.
206. Outgoing task state is checkpointed.
207. Checkpoint contains current step.
208. Checkpoint contains pending obligations.
209. Checkpoint contains active constraints.
210. Checkpoint contains unresolved hypotheses.
211. Checkpoint contains important intermediate results.
212. Checkpoint contains required source references.
213. Checkpoint contains return conditions.
214. Checkpoint records interruption cause.
215. Checkpoint records timestamp and clock source.
216. Switch is transactional or recoverable.
217. Incoming task context is validated.
218. Incoming task has explicit priority basis.
219. Task switching does not merge unrelated contexts.
220. Task switching does not leak private data across tasks.
221. Task switching preserves workspace identity.
222. Switch cost is recorded where measurable.
223. Repeated switching is detected.
224. Switch readiness adapts to task demand evidence.
225. Switch readiness does not infer user intent without evidence.
226. Context reinstatement uses matching cues.
227. Context reinstatement checks context similarity.
228. Context reinstatement checks time validity.
229. Context reinstatement preserves original episode.
230. Restored context is not assumed unchanged.
231. Task return can surface stale dependencies.
232. Task return can surface changed constraints.
233. Deferred task can be resumed deterministically.
234. Task cancellation differs from suspension.
235. Task completion differs from deactivation.
236. Starvation is monitored.
237. Switch decisions are explainable.
238. Focus control is bounded by policy.

### Prospective cues and monitoring
239. Every prospective cue has a defined trigger.
240. Every cue has a source or owner.
241. Every cue has an expiry or review policy.
242. Every cue has a monitoring scope.
243. Cue monitoring has a resource budget.
244. Cue monitoring is authorized.
245. Unbounded polling is prohibited.
246. Monitoring frequency is policy-bound.
247. Monitoring cost is measured where possible.
248. Cue matching has explicit criteria.
249. False positive cue matches are recorded.
250. False negative cue matches are evaluated where possible.
251. A cue match does not prove task completion.
252. A cue match does not authorize action.
253. A deadline cue is distinct from an event cue.
254. A condition cue is distinct from a schedule.
255. A scheduled time is not proof of an event.
256. Monitoring may be context-gated.
257. Context gating preserves critical obligations.
258. Monitoring can be disengaged when no longer useful.
259. Reactivation records matched cue.
260. Reactivation records cue version.
261. Reactivation checks task status.
262. Reactivation checks user cancellation.
263. Reactivation checks access permissions.
264. Expired cues do not reactivate tasks.
265. Duplicate cues are reconciled without losing provenance.
266. Cue conflicts remain visible.
267. Cue evaluation is deterministic for fixed inputs.
268. Cue evaluation supports partial observations.
269. Missing observation is not cue absence.
270. Monitoring gaps are recorded.
271. Monitoring failure is surfaced.
272. High-risk cues have escalation policy.
273. Cue monitoring does not bypass safety owner.
274. Prospective memory links to canonical task references.
275. Cue changes are versioned.
276. Cue history is auditable.
277. Cue retention follows policy.
278. Cue evaluation has test fixtures.

### Integration, compression and consistency
279. Integrated workspace views identify source references.
280. Integrated views preserve original claim boundaries.
281. Integrated views preserve uncertainty.
282. Integrated views preserve temporal validity.
283. Integrated views preserve contradictory evidence.
284. Integrated views distinguish fact and inference.
285. Integrated views distinguish plan and execution.
286. Integrated views distinguish event and interpretation.
287. Integrated views distinguish action and intention.
288. Integrated views distinguish goal and constraint.
289. Integrated views do not merge incompatible units.
290. Integrated views do not merge coordinate frames.
291. Integrated views do not erase entity identity uncertainty.
292. Integrated views expose missing dependencies.
293. Integrated views expose stale sources.
294. Integrated views expose unavailable sources.
295. Compression has a declared objective.
296. Compression has a declared size budget.
297. Compression has a declared loss policy.
298. Compression preserves critical constraints.
299. Compression preserves provenance links.
300. Compression preserves uncertainty markers.
301. Compression preserves negation and exceptions.
302. Compression preserves numerical units.
303. Compression preserves causal caveats.
304. Compression preserves alternative hypotheses.
305. Compression preserves unresolved questions.
306. Compression can be expanded from source references.
307. Compression loss is measured against source.
308. Compression cannot replace canonical evidence.
309. Summary is marked as derived.
310. Summary version is recorded.
311. Workspace consistency audit checks dangling references.
312. Workspace consistency audit checks contradictory versions.
313. Workspace consistency audit checks stale bindings.
314. Workspace consistency audit checks missing obligations.
315. Consistency failure is reported without silent repair.
316. Consistency repair is versioned.
317. Integrated view is reproducible.
318. Integration policy is auditable.

### Resources, reliability and failure handling
319. Workspace memory use is measured or bounded.
320. Workspace CPU cost is measured or bounded.
321. Workspace latency is measured or bounded.
322. Resource estimates state their uncertainty.
323. Resource budgets are inherited from authorized controller.
324. AL-272-35 remains canonical for metareasoning allocation.
325. AL-272-36 remains canonical for attention policy ownership.
326. Resource exhaustion is detected.
327. Resource exhaustion does not silently drop protected items.
328. Resource exhaustion triggers declared degradation.
329. Degradation preserves checkpoint integrity.
330. Storage failure is handled explicitly.
331. Reference service failure is handled explicitly.
332. Serialization failure is handled explicitly.
333. Concurrent update conflict is detected.
334. Partial write is detected.
335. Recovery is idempotent where required.
336. Snapshot checksum is verified where supported.
337. Corrupt snapshot is quarantined.
338. Previous valid snapshot remains available under policy.
339. Recovery reports missing information.
340. Recovery does not fabricate missing state.
341. Clock drift is handled explicitly.
342. Ordering ambiguity is preserved.
343. Concurrent events are not forced into false total order.
344. Duplicate events are idempotently reconciled.
345. Retry policy is bounded.
346. Backoff policy is explicit where used.
347. Repeated failure triggers escalation.
348. Failure cause may remain unknown.
349. Failure report identifies untested paths.
350. Monitoring overhead is evaluated.
351. Resource telemetry includes provenance.
352. Low-resource mode is testable.
353. Low-resource mode preserves user constraints.
354. Workspace shutdown is orderly.
355. Crash recovery is testable.
356. No external action is authorized by workspace recovery.
357. Reliability claims are scoped to tests.

### Governance, security and audit
358. Workspace access is role- and purpose-bound.
359. Workspace data is minimized.
360. Private task contexts remain isolated.
361. Cross-task references are permission-checked.
362. Sensitive data is not copied without need.
363. User instructions retain attribution.
364. User instructions are not silently reinterpreted.
365. Safety constraints retain canonical authority.
366. Workspace cannot alter policy.
367. Workspace cannot alter permissions.
368. Workspace cannot authorize tools.
369. Workspace cannot authorize physical actuation.
370. Workspace cannot authorize production control.
371. Workspace cannot override emergency stop.
372. Workspace cannot approve its own policy changes.
373. Policy change requires human governance.
374. Policy version is recorded per decision.
375. Audit logs are append-only.
376. Audit events identify operation and actor.
377. Audit events include timestamps.
378. Audit events include source references.
379. Audit events record rejected operations.
380. Audit events record failed operations.
381. Audit events record recovery operations.
382. Retention is declared.
383. Deletion follows canonical owner.
384. Deletion is not claimed without evidence.
385. Replay is read-only.
386. Export respects access control.
387. Export preserves provenance.
388. Export identifies redactions.
389. Workspace snapshot integrity is checked.
390. No hidden cross-session persistence is assumed.
391. No unapproved telemetry collection is assumed.
392. No covert surveillance is enabled.
393. No user data is used for unrelated tasks.
394. External monitoring is permission-bound.
395. Human escalation is available.
396. Governance failures block unsafe state transitions.
397. Auditability is a release criterion.

## 15. Acceptance criteria

- Workspace is task-scoped, versioned and bounded.
- Candidate intake preserves provenance and access restrictions.
- Admission and prioritization are explainable and deterministic for fixed inputs/policy.
- Relevance, urgency, uncertainty and safety protection remain distinct.
- Canonical entities/events/goals are referenced, not duplicated as owned records.
- Contradictions and unresolved alternatives remain visible.
- Deactivation preserves recoverable references and checkpoints.
- Task switching preserves outgoing context and validates incoming context.
- Restoration checks freshness, permissions and changed constraints.
- Focus stability and switch readiness are separately represented.
- Prospective monitoring is bounded and context-gated.
- Compression preserves provenance, uncertainty, exceptions and source links.
- Resource failure enters declared degraded mode without dropping protected constraints.
- No external action or policy mutation is authorized by workspace state.

## 16. Open implementation questions

1. Which SQL tables currently own task, goal, entity, event and memory references?
2. Which canonical attention API exists under AL-272-36?
3. Which resource-budget contract is exposed by AL-272-35?
4. What stable reference format is shared across SQL records and file artifacts?
5. How should large CAD models, code trees and scientific datasets be represented as workspace pointers?
6. Which task-local payloads may be cached, and for how long?
7. How are concurrent updates reconciled without losing provenance?
8. Which deterministic priority policy is suitable for the first offline prototype?
9. How should user priority interact with safety-critical protected items?
10. Which interruption classes require immediate checkpointing?
11. How are prospective cues subscribed to without continuous polling?
12. How are cross-task privacy boundaries enforced?
13. Which compression quality metrics detect loss of negation, exception and relation structure?
14. How should workspace snapshots be migrated across schema versions?
15. What minimum benchmark demonstrates restoration after a long interruption?

The first implementation slice should be an offline deterministic workspace ledger using synthetic tasks, items, typed references, priorities, checkpoints and task switches. It must prove deactivation/restoration and provenance preservation before connecting live memory or runtime services.

## 17. References

- Egner (2023), *Principles of cognitive control over task focus and task switching*. https://doi.org/10.1038/s44159-023-00234-4
- Badre (2025), *Cognitive Control*. https://pmc.ncbi.nlm.nih.gov/articles/PMC12203801/
- Kessler & Verschooren (2025), *Working memory updating for free items and for item-to-context bindings*. https://doi.org/10.3758/s13421-025-01728-7
- van Dooren, Jongkees & Sellaro (2025), *Self-prioritization in working memory gating*. https://doi.org/10.3758/s13414-024-02869-8
- Özdemir et al. (2024), *Effects of Context Changes on Memory Reactivation*. https://pmc.ncbi.nlm.nih.gov/articles/PMC11376331/
- Allen, Atkinson & Hitch (2024), *Getting value out of working memory through strategic prioritisation*. https://doi.org/10.1177/17470218241258102
- Peper & Ball (2023), *Strategic monitoring improves prospective memory: A meta-analysis*. https://doi.org/10.1177/17470218231161015
- Awh & Vogel (2025), *Working memory needs pointers*. https://doi.org/10.1016/j.tics.2024.12.006

The research motivates engineering hypotheses and benchmark design; it does not establish that a software workspace is identical to biological working memory.
