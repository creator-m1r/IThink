# AL-AR04-272-58 — Global Workspace Coordination, Information Broadcasting and Cross-Competency Integration

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Purpose

Define a governed coordination layer through which specialized competencies of one integrated IThink system can publish typed results, subscribe to relevant information, request bounded work, exchange evidence and contribute to a coherent task state.

This is not a design for a society of autonomous agents or a collection of independently self-directed minds. Competencies are specialized algorithmic capabilities within one system. They retain local processing and canonical ownership boundaries; the common coordination layer controls information flow, provenance, scheduling, integration and audit.

**Core rule:** information may be shared without transferring truth authority, canonical ownership, permission, consent or execution authority.

## 2. Research basis and engineering interpretation

### 2.1 Blackboard and publish/subscribe coordination
ETSI GS ENI 005 V4.1.1 (2026) describes blackboard repositories containing input data, partial, alternative and completed solutions, with a controller coordinating specialized contributors. It describes event-driven inference cycles and selective publication according to relevance and context. This is a standards-oriented architectural reference, not a cognitive proof.
https://www.etsi.org/deliver/etsi_gs/ENI/001_099/005/04.01.01_60/gs_ENI005v040101p.pdf

A software architecture text describes publish/subscribe as decoupling publishers and subscribers in space, time and synchronization, with topic-, content- and type-based filtering.
https://pure.tue.nl/ws/portalfiles/portal/3419324/735539.pdf

**Engineering interpretation:** use a shared, versioned information substrate plus selective subscriptions. The broker routes messages; it does not reinterpret their factual meaning or become the canonical owner of every payload.

### 2.2 Global workspace as functional coordination model
A 2025 review describes Global Workspace Theory as specialized processing modules connected to a workspace that can make selected information widely available; it also notes unresolved questions about what exactly constitutes a workspace and broadcast.
https://www.frontiersin.org/journals/science/articles/10.3389/fsci.2025.1546279/full

A 2024 embodied-agent study implements a selective workspace with a limited-capacity bottleneck, attention and feedback to processing modules. This is a concrete experimental architecture, not evidence that an implementation has consciousness.
https://pmc.ncbi.nlm.nih.gov/articles/PMC11211627/

A 2024 information-decomposition review distinguishes synergistic, unique and redundant information and discusses trade-offs between integration and robustness.
https://doi.org/10.1016/j.tics.2023.11.005

**Engineering interpretation:** distinguish selective access, integration, and broad distribution. More broadcast is not always better: redundant information may add robustness, while indiscriminate duplication consumes resources and can amplify correlated errors.

### 2.3 Limits and failure modes
A 2025 robotics-oriented analysis notes that formal selection criteria for global sharing remain insufficiently specified and that the content exchanged by a workspace needs clearer definition.
https://www.frontiersin.org/journals/robotics-and-ai/articles/10.3389/frobt.2025.1607190/full

A 2016 survey of self-aware computing architectures describes blackboard scaling difficulties involving synchronization, transactions, security and conflict resolution.
https://se.informatik.uni-wuerzburg.de/publications/?cHash=4e69aa88a0044465df9782d3953d2b43&tx_extbibsonomycsl_publicationlist%5Baction%5D=download&tx_extbibsonomycsl_publicationlist%5Bcontroller%5D=Document&tx_extbibsonomycsl_publicationlist%5BfileName%5D=GiVoDiGoBeGeKoBe2016-SelfawareComputing-StateoftheArt.pdf

**Engineering interpretation:** message fan-out, shared-state contention, cycle amplification, access control, semantic mismatch and dead-letter handling are first-class architectural requirements. A failed or non-terminating inference cycle can still be informative, but it must terminate safely and report incompleteness.

### 2.4 Important conceptual boundary
Global Workspace Theory and Global Neuronal Workspace Theory are related but not interchangeable. A 2026 commentary explicitly distinguishes the neural theory from a functionalist computational theory.
https://pubmed.ncbi.nlm.nih.gov/41927383/

IThink borrows testable software coordination patterns only. No consciousness, subjective experience or biological equivalence is inferred from message broadcasting or information integration.

## 3. Architectural principles

1. **One integrated system:** competencies are modules/capabilities, not autonomous persons or independent minds.
2. **Local specialization:** each competency processes within a declared scope and returns typed results.
3. **Selective sharing:** recipients are selected through subscriptions, semantics, task context and access policy.
4. **Typed communication:** messages distinguish observation, measurement, inference, hypothesis, plan, execution report and verified outcome.
5. **Canonical ownership:** source-of-truth records remain with their declared owners.
6. **Provenance continuity:** every derived result retains lineage to source messages and canonical evidence.
7. **Conflict preservation:** incompatible claims remain explicit branches; no silent majority vote.
8. **Bounded cycles:** every coordination run has iteration, time, resource and hop limits.
9. **Backpressure:** overload is managed explicitly; protected messages are not silently dropped.
10. **Governed authority:** message receipt, publication, consensus and integration do not authorize actions or policy changes.
11. **Inspectable incompleteness:** unavailable, unqueried, failed, declined and pending competencies are distinct.
12. **Offline-first:** first prototype uses local SQL/event records and bounded in-process dispatch; no mandatory cloud broker.

## 4. Scope and non-goals

### In scope
- competency registry resolution and contracts;
- message envelopes, identity, typing, schema validation and provenance;
- publication gates and subscription registry;
- topic/type/content-based routing;
- recipient eligibility and selective broadcast;
- delivery, acknowledgments, deduplication and idempotency;
- ordering and causal dependency;
- schema evolution and payload references;
- local competency processing and result publication;
- dependency graphs and workspace integration;
- semantic compatibility, contradiction handling and evidence reconciliation;
- domain-scoped consensus or abstention;
- feedback, loop detection, hop limits and iteration budgets;
- global read-only state projections;
- completeness and availability reporting;
- resource scheduling, privacy, safety, audit, replay and recovery.

### Out of scope
- creating autonomous agents with independent goals or policy authority;
- replacing the competency registry or canonical ownership graph;
- replacing AL-272-57 working workspace;
- replacing canonical provenance, uncertainty, hypotheses or world model;
- treating all competencies as equally reliable;
- treating broadcast count or agreement as truth;
- autonomous self-modification or competency promotion;
- automatic tool authorization, physical actuation or production control;
- claims of consciousness or subjective experience.

## 5. Canonical ownership and integration

| Concern | Canonical owner | Coordination role |
|---|---|---|
| Competency/skill ownership | AL-073 and AL-272 routing contracts | resolve and validate identity |
| Operation/competency routing | AL-272 / AL-272-25–27 | consume canonical scope |
| Provenance | AL-050 | retain lineage |
| Uncertainty | AL-107 | preserve confidence/unknowns |
| Hypotheses | AL-131 | route competing claims |
| World model/entities | AL-113 | reference canonical state |
| Planning | AL-272-34 | coordinate plan inputs/outputs |
| Resource allocation | AL-272-35 | allocate budgets |
| Attention | AL-272-36 | govern selection |
| Working workspace | AL-272-57 | receive task-local integration |
| Memory | AL-272-50 | retrieve/store through canonical owner |
| Scientific inquiry/evidence | AL-272-39/40 | preserve study/evidence semantics |
| Runtime orchestration | AL-028 | schedule authorized processing |
| Safety | AL-089 | retain safety authority |
| Self-model | AL-272-56 | report capability and availability state |

AL-272-58 owns message contracts, selective routing, delivery coordination, bounded feedback, cross-competency integration protocol and coordination audit. It does not own the factual content carried by messages.

## 6. Logical architecture

### 6.1 Components
1. **Competency contract registry adapter:** read-only projection of canonical competency registry.
2. **Message validator:** schema, identity, type, scope, provenance, size and access validation.
3. **Publication gate:** eligibility, privacy, sensitivity and status checks.
4. **Subscription registry:** versioned filters, purpose, scope, expiry and resource budget.
5. **Router/broker:** targeted recipient selection, queueing, scheduling, delivery and acknowledgment.
6. **Consumer adapter:** local competency invocation under its existing owner and runtime contract.
7. **Lineage ledger:** immutable message and derivation relationships.
8. **Integration coordinator:** semantic compatibility and task workspace integration.
9. **Conflict router:** contradiction branches and owner-directed resolution requests.
10. **Cycle controller:** hop, iteration, deadline, resource and progress budgets.
11. **Projection builder:** read-only global task-state projection with completeness metadata.
12. **Audit/recovery manager:** replay, quarantine, checkpoint and failure recovery.

### 6.2 Message envelope
Required logical fields:
- message_id;
- message_schema_version;
- message_type;
- producer_competency_id and version;
- task_id / workspace_id / coordination_run_id;
- created_at and clock provenance;
- payload_ref or bounded payload;
- payload_type and payload_schema_version;
- epistemic_status;
- provenance_ref and parent_message_ids;
- canonical_owner_ref;
- validity/freshness metadata;
- sensitivity/access/purpose labels;
- priority feature vector;
- idempotency_key;
- correlation_id / causation_id;
- expiry and retention policy;
- integrity metadata;
- processing and delivery status references.

A missing field remains missing or causes rejection according to schema policy; it is never fabricated.

### 6.3 Message epistemic types
At minimum:
- raw observation;
- measurement;
- external assertion;
- extracted source claim;
- inference;
- hypothesis;
- prediction;
- question/request;
- plan/proposal;
- execution report;
- verification result;
- correction/retraction;
- availability/status event;
- conflict/abstention notice.

Message type and epistemic status are separate dimensions. A verification-result message can itself be incomplete or disputed.

## 7. Selective routing model

Default routing is **targeted**, not global.

Recipient eligibility is evaluated using:
- subscribed message type and semantic filter;
- task/workspace scope;
- required input contract;
- canonical competency owner and version;
- access rights and purpose limitation;
- implementation/runtime availability;
- prerequisite readiness;
- resource load and budget;
- freshness and expiry;
- declared urgency and protected status.

A global broadcast is allowed only for explicitly classified system-wide events (for example, a global safety policy revision notification), with authorized audience and recorded justification. It does not mean every recipient must ingest or act on the message.

Routing decision output:
- eligible recipients;
- excluded recipients with reason;
- deferred recipients and retry condition;
- unavailable recipients;
- policy and subscription versions;
- resource estimate;
- routing explanation.

## 8. Processing and integration lifecycle

1. Competency emits candidate result.
2. Publisher attaches identity, type, provenance, scope, validity and canonical owner.
3. Publication gate validates contract, sensitivity and authority.
4. Message validator checks schema and integrity.
5. Broker resolves matching subscriptions.
6. Router checks recipient eligibility and resource budget.
7. Message is queued and delivered with explicit delivery semantics.
8. Consumer validates again and processes only within declared scope.
9. Consumer returns typed result, assumptions, limitations, missing inputs and lineage.
10. Result is independently gated for publication.
11. Integration coordinator checks semantic compatibility and canonical ownership.
12. AL-272-57 receives eligible task-scoped references and relationships.
13. Contradictions are preserved and routed to canonical owners.
14. Projection builder refreshes derived global task state.
15. Cycle controller evaluates progress, termination and remaining obligations.
16. Audit ledger records all decisions and outcomes.

Receipt is not processing; processing is not verification; integration is not consensus; consensus is not truth.

## 9. Conflict and evidence reconciliation

Claims may only be directly compared after compatibility checks for:
- entity identity;
- temporal validity;
- units and coordinate frame;
- population/system boundary;
- measurement method;
- assumptions and model scope;
- epistemic status;
- source dependence and shared provenance.

If claims conflict:
1. preserve both claim identities and source lineage;
2. determine whether apparent conflict is caused by scope, time, units or definition mismatch;
3. create explicit contradiction relation;
4. request discriminating evidence from the appropriate competency;
5. route domain-specific adjudication to the canonical owner;
6. preserve unresolved status and alternatives;
7. record any human resolution as a scoped, evidence-linked decision.

No global vote, frequency count, model confidence or competency rank may silently establish truth. Domain-specific consensus may be used only where its assumptions, independence and decision rule are explicit.

## 10. Feedback and cycle control

Every coordination run declares:
- maximum hops;
- maximum iterations;
- maximum elapsed time;
- CPU/memory/storage budget;
- queue/fan-out budget;
- progress criterion;
- stop/abstain conditions;
- escalation route.

Cycle detection must identify repeated message ancestry, self-triggering subscriptions, oscillating claims and no-progress loops. Duplicate events are idempotent. Independent evidence is not discarded merely because it resembles a prior message.

A stopped run reports whether it ended by completion, budget exhaustion, timeout, cancellation, deadlock suspicion, dependency unavailability, conflict or failure. Partial work remains partial.

## 11. Delivery and consistency semantics

The implementation must declare whether each channel uses at-most-once, at-least-once or transactional delivery. Exactly-once side effects must not be claimed without an explicit transactional boundary and evidence.

- Stable idempotency keys prevent duplicate state transitions.
- Consumer offsets/checkpoints support restart.
- Ordering is scoped to a stream or declared causal dependency.
- Concurrent independent events may remain partially ordered.
- Schema migration is versioned and tested.
- Dead-letter entries preserve full diagnostic lineage.
- Replay is read-only by default and cannot repeat external side effects.

## 12. Resource and privacy governance

Resource budgets are coordinated through AL-272-35; working-set integration through AL-272-57. Broker queues, payload size, fan-out, retries, monitoring, CPU, memory, latency and storage are bounded.

Privacy rules include least privilege, purpose limitation, compartment isolation, data minimization, access-checked references, explicit redaction and owner-authorized declassification. No unrelated task receives private content merely because it shares a topic.

Untrusted message payload is data, never policy. It cannot grant permissions, modify subscriptions, alter system instructions, authorize tools, bypass safety or promote its own claims.

## 13. Procedures

### AL272-58-01 — COMPETENCY REGISTRY RESOLUTION
Resolve a competency by stable identity, version, declared input/output contracts, canonical ownership, status and permission; never infer implementation or runtime availability from registration.

### AL272-58-02 — MESSAGE SCHEMA VALIDATION
Validate message envelope, payload type, schema version, required fields, provenance, scope, authority labels and resource limits before admission.

### AL272-58-03 — MESSAGE IDENTITY AND DEDUPLICATION
Assign immutable message/event identity and distinguish exact duplicate delivery, semantically similar claims and genuinely new observations.

### AL272-58-04 — PROVENANCE AND LINEAGE ATTACHMENT
Attach source, producer, derivation, parent-message, evidence and transformation references without replacing canonical provenance.

### AL272-58-05 — PUBLICATION ELIGIBILITY EVALUATION
Determine whether a result is publishable, private, provisional, rejected or requires review under source, quality, privacy and safety policy.

### AL272-58-06 — TOPIC AND SEMANTIC CLASSIFICATION
Classify messages by typed event, domain, task, entity, modality, lifecycle, uncertainty and declared semantic labels.

### AL272-58-07 — SUBSCRIPTION REGISTRATION
Register competency subscriptions with typed filters, owner, version, scope, purpose, expiry, budget and access restrictions.

### AL272-58-08 — SUBSCRIPTION VALIDATION
Reject subscriptions that exceed competency authority, privacy scope, resource budget or permitted data classes.

### AL272-58-09 — CONTENT-BASED ROUTING
Route only to subscribers whose declared filters match message semantics, task context, version and access rights.

### AL272-58-10 — RECIPIENT ELIGIBILITY CHECK
Check competency availability, implementation status, authorization, load, dependency readiness and compatibility before dispatch.

### AL272-58-11 — SELECTIVE BROADCAST PLANNING
Choose targeted recipients; permit global broadcast only for explicitly classified, justified and authorized system-wide events.

### AL272-58-12 — MESSAGE PRIORITY AND SCHEDULING
Schedule messages using task relevance, urgency, safety, dependency, freshness, resource cost and fairness without treating priority as truth.

### AL272-58-13 — DELIVERY AND ACKNOWLEDGMENT
Deliver with explicit delivery semantics and record accepted, rejected, deferred, duplicate, unavailable or failed outcomes.

### AL272-58-14 — IDEMPOTENT CONSUMPTION
Ensure duplicate delivery cannot silently duplicate state transitions or side effects; use stable idempotency keys and consumer checkpoints.

### AL272-58-15 — ORDERING AND CAUSAL DEPENDENCY
Preserve per-stream sequence and causal dependencies where required; do not invent a total order for concurrent independent messages.

### AL272-58-16 — MESSAGE VERSION AND SCHEMA EVOLUTION
Negotiate schema versions and perform governed transformations with explicit compatibility and semantic-loss reports.

### AL272-58-17 — PAYLOAD REFERENCE RESOLUTION
Resolve payload references to canonical owners with access, version, integrity and freshness checks; avoid unnecessary copying.

### AL272-58-18 — LOCAL COMPETENCY PROCESSING CONTRACT
Allow a specialized competency to process only within its declared scope and return typed outputs, assumptions, limits and provenance.

### AL272-58-19 — RESULT PUBLICATION AND CLAIM TYPING
Publish output as observation, measurement, inference, hypothesis, plan, recommendation, execution report or verified result with explicit status.

### AL272-58-20 — CROSS-COMPETENCY DEPENDENCY GRAPH
Maintain a versioned dependency graph of competency prerequisites, data dependencies, output contracts and cycle constraints.

### AL272-58-21 — COGNITIVE WORKSPACE INTEGRATION
Integrate eligible outputs into AL-272-57 task workspace while retaining source boundaries, versions, contradictions and canonical ownership.

### AL272-58-22 — CLAIM COMPATIBILITY EVALUATION
Compare claims only after checking entity identity, temporal scope, units, coordinate frame, population, assumptions and semantic type.

### AL272-58-23 — CONTRADICTION DETECTION AND BRANCHING
Detect incompatible claims and preserve each as a separately sourced branch until owner-routed resolution.

### AL272-58-24 — EVIDENCE AND SUPPORT RECONCILIATION
Link claims to supporting, weakening and disconfirming evidence; never resolve conflict by message count or producer popularity.

### AL272-58-25 — CONSENSUS AND QUORUM POLICY
Apply consensus only where a domain-specific justified policy exists; otherwise expose disagreement and abstain.

### AL272-58-26 — CONFLICT ESCALATION ROUTING
Route unresolved conflicts to canonical evidence, uncertainty, hypothesis, causal, domain-owner or human-review processes.

### AL272-58-27 — FEEDBACK MESSAGE GENERATION
Generate targeted requests for clarification, evidence, computation or verification with explicit purpose and bounded scope.

### AL272-58-28 — FEEDBACK LOOP DETECTION
Detect repeated message cycles, oscillating claims, self-triggering subscriptions and non-progressing feedback chains.

### AL272-58-29 — CYCLE AND ITERATION BUDGET ENFORCEMENT
Apply hop limits, iteration budgets, deadlines, idempotency and progress tests; stop safely when budgets expire.

### AL272-58-30 — EVENT CAUSALITY AND CORRELATION SEPARATION
Distinguish causal dependency, temporal ordering, correlation, shared source and mere co-occurrence in message graphs.

### AL272-58-31 — GLOBAL STATE PROJECTION
Build a derived read-only cognitive state projection from accepted messages and canonical references without creating duplicate canonical facts.

### AL272-58-32 — INTEGRATION COMPLETENESS ASSESSMENT
Report which competencies contributed, were unavailable, were not queried, declined, failed or remain pending; do not imply exhaustive coverage.

### AL272-58-33 — RESOURCE-AWARE COORDINATION
Coordinate queue, CPU, memory, latency and bandwidth budgets through AL-272-35 and workspace constraints through AL-272-57.

### AL272-58-34 — PRIVACY AND INFORMATION-FLOW CONTROL
Enforce purpose limitation, compartment boundaries, least privilege, data minimization and explicit declassification authority.

### AL272-58-35 — SAFETY AND AUTHORITY BOUNDARY ENFORCEMENT
Prevent message publication, consensus, integration or delivery from granting permission for external actions, physical actuation or policy changes.

### AL272-58-36 — AUDIT AND REPLAY
Record immutable message, routing, subscription, delivery, processing, conflict and integration events; support read-only deterministic replay.

### AL272-58-37 — FAULT DETECTION AND DEAD-LETTER HANDLING
Detect malformed, expired, unauthorized, poison, oversized and repeatedly failing messages; quarantine with diagnostic lineage.

### AL272-58-38 — BACKPRESSURE AND LOAD SHEDDING
Apply bounded queues, producer throttling, priority-aware load shedding and protected-message guarantees under overload.

### AL272-58-39 — SHUTDOWN, RECOVERY AND RECONCILIATION
Drain or checkpoint queues, recover consumer offsets, reconcile partial delivery and resume without inventing lost events.

### AL272-58-40 — GOVERNED EVOLUTION AND HUMAN REVIEW
Version routing policies, schemas, competency contracts and conflict rules; propose changes but require authorized human approval.

## 14. Invariants

The following 400 invariants are mandatory architecture constraints.

### Identity, contracts and message integrity
1. Every competency has a stable competency identifier.
2. Every competency version is explicit.
3. Competency display name is not an identity key.
4. Registration does not prove implementation.
5. Implementation does not prove runtime availability.
6. Runtime availability does not prove authorization.
7. Every competency declares input contracts.
8. Every competency declares output contracts.
9. Every competency declares canonical ownership boundaries.
10. Every competency declares permitted operations.
11. Every competency declares prohibited operations.
12. Every message has a stable message identifier.
13. Every message has an envelope schema version.
14. Every message has a typed payload descriptor.
15. Every message has a producer identity.
16. Every message has a producer version.
17. Every message has a creation timestamp.
18. Every message records clock provenance where available.
19. Every message declares task or system scope.
20. Every message declares a purpose.
21. Every message carries provenance or explicit unknown origin.
22. Every derived message identifies its parent inputs.
23. Every transformation identifies its procedure/version.
24. Every message declares epistemic status.
25. Every message distinguishes observation from inference.
26. Every message distinguishes hypothesis from fact.
27. Every message distinguishes plan from execution.
28. Every message distinguishes report from verified outcome.
29. Every message has integrity metadata where supported.
30. Every message has a payload size limit.
31. Every message has a retention classification.
32. Every message has an access classification.
33. Every message has a sensitivity classification.
34. Every message has a freshness or validity policy.
35. Every message has an explicit lifecycle status.
36. Malformed messages are rejected before processing.
37. Unknown schema versions are not guessed.
38. Unknown fields are preserved or explicitly rejected by policy.
39. Message identity is immutable.
40. Message content changes create a new version or message identity.

### Publication and subscriptions
41. Publication eligibility is evaluated before dispatch.
42. Publication decision records policy version.
43. Publication decision records reason.
44. Private results are not globally published by default.
45. Provisional claims remain labeled provisional.
46. Rejected results remain auditable.
47. Subscriptions have stable identifiers.
48. Subscriptions have owner identity.
49. Subscriptions have version.
50. Subscriptions declare typed filters.
51. Subscriptions declare task scope.
52. Subscriptions declare purpose.
53. Subscriptions declare expiry or renewal policy.
54. Subscriptions declare resource budget.
55. Subscriptions declare permitted data classes.
56. Subscriptions declare forbidden data classes.
57. Subscriptions are permission-checked.
58. Subscriptions are schema-validated.
59. Subscriptions cannot expand their own authority.
60. Subscriptions cannot subscribe to all data by default.
61. Subscriptions can be revoked by authorized owner.
62. Revocation prevents future dispatch.
63. Revocation does not erase prior audit history.
64. Subscription matching is deterministic for fixed policy.
65. Subscription matching records matched predicates.
66. Content filters are versioned.
67. Topic labels do not replace payload type checking.
68. Type filters do not replace access checks.
69. Semantic filters preserve uncertainty.
70. Subscription updates are append-only or versioned.
71. Expired subscriptions are inactive.
72. Unavailable subscriber is recorded.
73. Subscriber overload is recorded.
74. A failed subscription match is not a message deletion.
75. No subscriber is assumed to exist because it is registered.
76. Subscription fan-out is bounded.
77. Broad subscriptions require explicit justification.
78. Global broadcast requires explicit classification.
79. Sensitive messages require explicit audience authorization.

### Routing, delivery and scheduling
80. Routing evaluates task relevance.
81. Routing evaluates message type compatibility.
82. Routing evaluates subscriber contract compatibility.
83. Routing evaluates access rights.
84. Routing evaluates purpose limitation.
85. Routing evaluates competency availability.
86. Routing evaluates implementation status where known.
87. Routing evaluates dependency readiness.
88. Routing evaluates resource load.
89. Routing evaluates message freshness.
90. Routing records recipient set.
91. Routing records excluded recipients and reasons.
92. Routing policy is versioned.
93. Targeted routing is the default.
94. Global broadcast is exceptional.
95. Message priority is not truth probability.
96. Message priority is not evidence quality.
97. Message priority is not authorization.
98. Safety priority is explicit.
99. Deadline urgency is distinct from relevance.
100. Fairness prevents indefinite starvation.
101. Scheduling is deterministic for fixed inputs and policy.
102. Queue capacity is bounded.
103. Queue overflow is handled explicitly.
104. Delivery status is explicit.
105. Accepted delivery is not successful processing.
106. Acknowledgment identifies consumer and message.
107. Rejected delivery records reason.
108. Deferred delivery records retry condition.
109. Unavailable recipient is not silently omitted.
110. Delivery retries are bounded.
111. Retry preserves idempotency key.
112. Duplicate delivery is detectable.
113. Consumer checkpoint is versioned.
114. At-least-once delivery does not imply exactly-once side effects.
115. Exactly-once claims require explicit transactional evidence.
116. Message ordering scope is declared.
117. Independent concurrent messages need not be totally ordered.
118. Causal prerequisites are not dispatched as satisfied without evidence.

### Consumption, processing and result publication
119. Consumer validates envelope before payload use.
120. Consumer validates schema compatibility.
121. Consumer validates producer authority.
122. Consumer validates source access.
123. Consumer validates freshness.
124. Consumer validates task scope.
125. Consumer validates purpose.
126. Consumer records processing start.
127. Consumer records processing end or interruption.
128. Consumer records software/algorithm version.
129. Consumer records resource use where available.
130. Consumer records assumptions.
131. Consumer records limitations.
132. Consumer records missing inputs.
133. Consumer records abstention reason.
134. Consumer output matches declared type.
135. Consumer output identifies source message IDs.
136. Consumer output identifies canonical owner.
137. Consumer output preserves provenance.
138. Consumer output preserves uncertainty.
139. Consumer output preserves contradictions.
140. Consumer output preserves temporal validity.
141. Consumer output preserves units.
142. Consumer output preserves coordinate frame.
143. Consumer output preserves entity identity ambiguity.
144. Consumer cannot overwrite another owner's canonical record.
145. Consumer cannot promote hypothesis to fact without owner process.
146. Consumer cannot claim verification without evidence.
147. Consumer cannot claim completion from message receipt.
148. Consumer cannot authorize external action.
149. Consumer cannot modify policy through message content.
150. Consumer cannot execute instructions embedded in untrusted payload as system policy.
151. Consumer processing is resource-bounded.
152. Consumer failure is recorded.
153. Consumer partial result is labeled partial.
154. Consumer cancellation is recorded.
155. Consumer retry is idempotent.
156. Consumer result is linked to execution trace.
157. Consumer result is independently inspectable.
158. Consumer result publication is separately gated.

### Integration, semantic compatibility and conflict
159. Integration occurs through AL-272-57 workspace contracts.
160. Integration is task-scoped.
161. Integration is versioned.
162. Integration preserves source claim boundaries.
163. Integration preserves producer identity.
164. Integration preserves producer version.
165. Integration preserves provenance.
166. Integration preserves epistemic type.
167. Integration preserves uncertainty.
168. Integration preserves temporal scope.
169. Integration preserves entity identity uncertainty.
170. Integration preserves units.
171. Integration preserves coordinate frame.
172. Integration preserves population or system boundary.
173. Integration preserves assumptions.
174. Integration preserves exceptions.
175. Integration preserves negative evidence.
176. Integration preserves missing evidence.
177. Integration preserves unavailable competency status.
178. Integration preserves partial results.
179. Integration does not duplicate canonical ownership.
180. Integration uses typed references where practical.
181. Integration checks reference integrity.
182. Integration checks source freshness.
183. Integration checks access rights.
184. Integration checks task scope.
185. Claims are compared only when semantic dimensions are compatible.
186. Different time scopes are not treated as direct contradiction without qualification.
187. Different units are not compared before conversion validation.
188. Different coordinate frames are not compared without transform evidence.
189. Different populations are not silently pooled.
190. Different epistemic statuses are not flattened.
191. Contradictions remain explicit branches.
192. Conflict resolution records responsible owner.
193. Conflict resolution records evidence used.
194. Conflict resolution records policy used.
195. Message count is not a truth metric.
196. Producer popularity is not a truth metric.
197. Majority vote is not universal conflict resolution.
198. Consensus policy is domain-scoped.
199. Unresolved conflict remains unresolved.
200. Abstention is a valid outcome.

### Feedback, cycles and coordination stability
201. Feedback messages have explicit purpose.
202. Feedback messages identify target competency.
203. Feedback messages identify requested evidence or operation.
204. Feedback scope is bounded.
205. Feedback deadline is explicit where applicable.
206. Feedback request is not an execution authorization.
207. Feedback loop graph is inspectable.
208. Repeated message cycles are detectable.
209. Self-triggering subscriptions are detectable.
210. Oscillating claims are detectable.
211. Non-progressing loops are detectable.
212. Every coordination run has a run identifier.
213. Every run has a maximum hop or iteration budget.
214. Every run has a deadline or termination policy.
215. Every run has a resource budget.
216. Every run records progress criteria.
217. A new message does not automatically restart completed runs.
218. Duplicate triggers are idempotently handled.
219. Causal cycles are not assumed valid without declared semantics.
220. Feedback depth is bounded.
221. Feedback frequency is bounded.
222. Cycle detection has deterministic behavior for fixed graph.
223. Loop termination records reason.
224. Budget exhaustion records partial state.
225. Partial state is not labeled complete.
226. A stalled process can be escalated.
227. A stalled process can be safely suspended.
228. Suspension preserves pending messages.
229. Resume revalidates versions and permissions.
230. Run cancellation is distinct from successful completion.
231. No-progress status is distinct from failure.
232. Timeout is not proof of negative result.
233. Timeout is not proof of task completion.
234. Repeated failure triggers quarantine or escalation.
235. Loop suppression does not discard independent evidence.
236. Backpressure is propagated to producers.
237. Producer throttling is bounded.
238. Protected events survive ordinary load shedding.
239. Coordination stability is measurable.

### Dependency graph and global projection
240. Dependency graph has stable version.
241. Dependency nodes are typed.
242. Dependency edges are typed.
243. Dependency edges identify direction.
244. Dependency edges identify contract basis.
245. Dependency graph preserves optional dependencies.
246. Dependency graph preserves required dependencies.
247. Dependency graph preserves conditional dependencies.
248. Dependency graph preserves version constraints.
249. Dependency graph preserves authority boundaries.
250. Missing prerequisite is explicit.
251. Unavailable competency is explicit.
252. Dependency cycle is detected.
253. Allowed cycle semantics are declared.
254. Disallowed cycle blocks scheduling.
255. Graph changes are versioned.
256. Graph changes preserve prior graph snapshot.
257. Global projection is derived.
258. Global projection is read-only with respect to canonical owners.
259. Projection records contributing messages.
260. Projection records omitted messages.
261. Projection records unavailable competencies.
262. Projection records pending competencies.
263. Projection records failed competencies.
264. Projection records declined competencies.
265. Projection records not queried competencies.
266. Projection records source freshness.
267. Projection records conflicts.
268. Projection records unknowns.
269. Projection is task-scoped.
270. Projection has snapshot timestamp.
271. Projection has schema version.
272. Projection can be reconstructed.
273. Projection does not imply exhaustive coverage.
274. Projection does not imply consensus.
275. Projection does not imply truth.
276. Projection does not imply authorization.
277. Projection does not imply consciousness.
278. Projection can expose alternative branches.
279. Projection supports partial integration.
280. Projection reports coverage dimensions separately.

### Resources, delivery resilience and recovery
281. Broker queue capacity is bounded.
282. Per-subscriber queue capacity is bounded.
283. Message size is bounded.
284. Fan-out is bounded.
285. CPU budget is declared.
286. Memory budget is declared.
287. Latency budget is declared.
288. Storage budget is declared.
289. Network budget is declared where relevant.
290. Budget owner is explicit.
291. Resource allocation routes through AL-272-35.
292. Workspace allocation routes through AL-272-57.
293. Resource estimates carry uncertainty.
294. Overload is detected.
295. Backpressure policy is explicit.
296. Load shedding policy is versioned.
297. Protected messages are not silently dropped.
298. Dropped messages have audit records.
299. Expired messages are handled explicitly.
300. Dead-letter queue is bounded.
301. Dead-letter entries preserve provenance.
302. Poison message is quarantined.
303. Repeated delivery failure is bounded.
304. Retry backoff is bounded.
305. Consumer crash is recoverable.
306. Producer crash is recoverable.
307. Broker restart is recoverable.
308. Partial delivery is reconcilable.
309. Consumer offset is checkpointed.
310. Checkpoint is versioned.
311. Replay is read-only by default.
312. Replay does not repeat external side effects.
313. Duplicate replay is idempotent.
314. Corrupt message is quarantined.
315. Corrupt queue snapshot is detected.
316. Last valid checkpoint is retained under policy.
317. Recovery reports missing events.
318. Recovery does not fabricate lost messages.
319. Shutdown drains or checkpoints according to policy.
320. Recovery is tested under fault injection.

### Security, privacy, safety and governance
321. Message access is least-privilege.
322. Routing is purpose-limited.
323. Task compartments are isolated.
324. Cross-task delivery is permission-checked.
325. Sensitive payload is minimized.
326. Payload redaction is explicit.
327. Redaction is recorded in lineage.
328. Declassification requires authorized owner.
329. Untrusted payload is treated as data.
330. Payload cannot override system policy.
331. Payload cannot alter subscription authority.
332. Payload cannot create permissions.
333. Payload cannot authorize tool execution.
334. Payload cannot authorize physical actuation.
335. Payload cannot authorize production control.
336. Payload cannot bypass emergency stop.
337. Payload cannot approve its own publication.
338. Competency cannot self-certify its authority.
339. Competency cannot promote its own canonical claim.
340. Policy change requires human governance.
341. Schema changes are versioned.
342. Routing changes are versioned.
343. Subscription changes are auditable.
344. Audit log is append-only.
345. Audit records producer and consumer.
346. Audit records recipient selection.
347. Audit records delivery status.
348. Audit records processing status.
349. Audit records conflict decisions.
350. Audit records resource use where available.
351. Audit records rejection and quarantine.
352. Audit records human review.
353. Retention is declared.
354. Deletion is controlled by canonical owner.
355. Export respects permissions.
356. No hidden cross-session persistence is assumed.
357. No covert monitoring is enabled.
358. No unrelated task data reuse is permitted.
359. Human escalation remains available.
360. Governance failure blocks unsafe dispatch.

### Verification, observability and evolution
361. Message schema has positive fixtures.
362. Message schema has negative fixtures.
363. Routing policy has positive fixtures.
364. Routing policy has negative fixtures.
365. Subscription filter has boundary fixtures.
366. Access control has denial fixtures.
367. Deduplication has replay fixtures.
368. Ordering has concurrency fixtures.
369. Idempotency has duplicate-delivery fixtures.
370. Conflict handling has incompatible-claim fixtures.
371. Consensus policy has abstention fixtures.
372. Cycle detection has bounded-loop fixtures.
373. Resource overload has stress fixtures.
374. Backpressure has recovery fixtures.
375. Dead-letter path has poison-message fixtures.
376. Privacy has cross-compartment denial fixtures.
377. Safety has authority-escalation denial fixtures.
378. Projection completeness has unavailable-module fixtures.
379. Replay determinism is measured.
380. Routing decisions are explainable.
381. Recipient selection is explainable.
382. Conflict handling is explainable.
383. Uncertainty is inspectable.
384. Metrics distinguish throughput from correctness.
385. Metrics distinguish delivery from processing.
386. Metrics distinguish processing from verification.
387. Metrics distinguish integration from consensus.
388. Metrics distinguish consensus from truth.
389. Metrics distinguish registration from runtime availability.
390. Benchmark workload is versioned.
391. Benchmark seeds are recorded.
392. Benchmark hardware is recorded.
393. Benchmark resource limits are recorded.
394. Benchmark failure cases are preserved.
395. Policy update requires regression review.
396. Schema migration requires compatibility review.
397. Competency contract change requires owner approval.
398. No automatic self-modification is allowed.
399. No automatic competency promotion is allowed.
400. Release claims are limited to executed evidence.

## 15. Acceptance criteria

- Competencies are resolved through canonical identity/version and declared contracts.
- Every message is typed, scoped, provenance-linked and schema-validated.
- Selective routing is the default; global broadcast is exceptional and justified.
- Recipient eligibility includes access, purpose, availability, compatibility and resource checks.
- Delivery and processing outcomes are separately recorded.
- Duplicate delivery is idempotent.
- Ordering claims match declared causal semantics.
- Integration preserves canonical ownership, provenance, uncertainty and source boundaries.
- Semantic incompatibility is detected before claim comparison.
- Contradictions remain visible until owner-routed resolution.
- Consensus is domain-specific; abstention is supported.
- Feedback loops and fan-out are bounded.
- Global projections expose missing, failed, unavailable and unqueried competencies.
- Backpressure and recovery do not silently discard protected information.
- No message or consensus grants external action or policy authority.
- All coordination is auditable and replayable without side effects.

## 16. Open implementation questions

1. Which canonical competency registry read API should the adapter consume?
2. Which SQL tables currently store message/event records and provenance lineage?
3. Which existing event envelope and idempotency contracts can be reused?
4. Which message broker is justified for the first prototype: in-process queue, SQLite/SQL outbox, or an external broker?
5. What is the smallest useful typed ontology shared by competencies without duplicating AL-113?
6. How are subscriptions declared in competency metadata and reviewed?
7. How should schema compatibility be tested across independently versioned competencies?
8. Which conflict types can be resolved mechanically and which must always abstain?
9. How is independence of evidence sources represented to avoid false consensus?
10. Which coordination run budgets should be inherited from AL-272-35?
11. How should backpressure work on low-resource hardware?
12. How are privacy compartments represented in local SQL?
13. What is the minimal reproducible replay format?
14. How should the system represent a competency that is registered but unavailable?
15. How will multi-task concurrency be isolated while sharing a common broker?

The first implementation slice should be a local deterministic message ledger and in-process router with synthetic competencies. It must prove schema validation, selective subscription, provenance, idempotency, bounded cycles, conflict preservation and read-only replay before connecting real competencies.

## 17. References

- ETSI GS ENI 005 V4.1.1 (2026), blackboard repositories and event-driven coordination. https://www.etsi.org/deliver/etsi_gs/ENI/001_099/005/04.01.01_60/gs_ENI005v040101p.pdf
- Frontiers (2025), *Consciousness science: where are we, where are we going, and what if we get there?* https://www.frontiersin.org/journals/science/articles/10.3389/fsci.2025.1546279/full
- *Design and evaluation of a global workspace agent embodied in a realistic multimodal environment* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11211627/
- Luppi et al. (2024), *Information decomposition and the informational architecture of the brain*. https://doi.org/10.1016/j.tics.2023.11.005
- Frontiers (2025), *Hypothesis on the functional advantages of the selection-broadcast cycle structure*. https://www.frontiersin.org/journals/robotics-and-ai/articles/10.3389/frobt.2025.1607190/full
- *State of the Art in Architectures for Self-Aware Computing Systems* (2016). https://se.informatik.uni-wuerzburg.de/publications/
- Changeux & Farisco (2026), *The Global Neuronal Workspace as a multilevel model of conscious processing*. https://pubmed.ncbi.nlm.nih.gov/41927383/

These sources motivate testable software design hypotheses. They do not prove that message exchange creates consciousness or that software modules are biologically equivalent to brain regions.
