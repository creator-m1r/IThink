# AL-AR04-272-56 — Self-Modeling, Metacognition, Self-Knowledge and Internal State Monitoring

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Purpose

Define a deterministic, auditable capability through which IThink maintains and evaluates an explicit model of its own architecture, knowledge, algorithms, memory access, capabilities, execution state, resources, limitations, errors, learning history and verification status.

The self-model is not a declaration of consciousness, subjective experience or unrestricted introspective access. It is an evidence-backed engineering model built from canonical registries, source records, runtime telemetry, execution traces, test results and externally verifiable outcomes.

The central distinction is between:
- **specified** — a requirement or algorithm is documented;
- **implemented** — corresponding code exists;
- **built** — a defined build completed;
- **tested** — defined tests were executed;
- **verified** — results satisfy explicit criteria with retained evidence;
- **integrated** — dependencies and runtime contracts are connected;
- **deployed** — a particular environment runs a particular version;
- **available** — the current context can actually access the capability;
- **authorized** — the current operation is permitted;
- **successful** — the requested outcome was observed and checked.

No one status implies the next.

## 2. Research basis and engineering interpretation

### 2.1 Metacognitive monitoring and control
Rhodes (2019), *Metacognition*, describes metacognition as monitoring ongoing cognition to regulate behavior and reviews accuracy and measurement.
https://doi.org/10.1177/0098628319834381

Design implication: separate monitoring (estimating current state and reliability) from control (selecting a strategy, allocating resources, stopping or asking for help). Monitoring estimates can themselves be wrong and must be evaluated.

### 2.2 Computational metacognitive architectures
Nolte et al. (2025 preprint; systematic scoping review published 2026) examine how computational metacognitive architectures store and process episodic introspective data. The review identifies 101 reports and 35 distinct architectures, including symbolic traces and other forms of metacognitive experience.
https://link.springer.com/article/10.1007/s10462-026-11669-5
https://arxiv.org/abs/2503.13467

Design implication: IThink should preserve structured cognitive episodes and their provenance so prior failures, strategy choices and outcomes can inform later diagnosis and learning. The field's fragmented terminology and limited shared benchmarks mean our schemas and evaluation criteria must be explicit.

### 2.3 Confidence, error monitoring and calibration
Research distinguishes metacognitive bias, sensitivity/resolution and efficiency; confidence is an imperfect indicator of correctness.
https://www.frontiersin.org/journals/human-neuroscience/articles/10.3389/fnhum.2014.00443/full
Error monitoring also has graded dimensions such as direction and magnitude, not merely a binary correct/incorrect label.
https://doi.org/10.1111/ejn.16182

Design implication: store confidence separately from evidence quality, source reliability, capability status and observed performance. Evaluate calibration by task domain and preserve the underlying outcomes.

### 2.4 LLM metacognition limitations
Steyvers and Peters (2025) review metacognition and uncertainty communication in humans and LLMs, emphasizing similarities and important differences.
https://doi.org/10.1177/09637214251391158

Ackerman (2025) proposes behavioral tests of LLM metacognition and reports limited-resolution, context-dependent performance rather than unrestricted introspection.
https://arxiv.org/abs/2509.21545

Design implication: do not treat a model's verbal self-report as privileged access to its internal mechanisms. Evaluate strategic use of uncertainty and self-knowledge through externally scored behavior and runtime-grounded telemetry.

### 2.5 Continuous and extended tasks
Research on confidence and error monitoring notes that simple post-decision ratings do not fully capture extended actions with continuous micro-decisions.
https://pmc.ncbi.nlm.nih.gov/articles/PMC3318764/

Design implication: monitoring must support ongoing processes, changing context, partial progress and delayed outcomes, not only one final confidence value per answer.

## 3. Scope and non-goals

### In scope
- versioned self-model and capability inventory;
- specification/implementation/build/test/verification/deployment state reconciliation;
- algorithm, knowledge and memory-access inventories;
- runtime and resource monitoring;
- structured cognitive-episode traces;
- confidence calibration and uncertainty tracking;
- knowledge and capability boundary detection;
- error detection, localization and discrepancy management;
- strategy monitoring and switching;
- bounded metacognitive resource allocation;
- stop, defer, abstain and human-escalation decisions;
- self-explanation and self-claim validation;
- learning-outcome and transfer assessment;
- error-memory consolidation;
- governed self-model revision proposals;
- reproducible read-only replay and independent verification.

### Out of scope
- claims of consciousness, sentience or subjective experience;
- unrestricted access to hidden model activations or private internal states;
- autonomous code modification or self-rewriting;
- autonomous policy, permission or authority changes;
- self-approval of changes;
- replacing canonical registries or memory systems;
- replacing AL-272-35 metareasoning/resource allocation;
- replacing AL-107 uncertainty or AL-050 provenance;
- covert human monitoring or sensitive personal inference;
- autonomous physical actuation, production control or external intervention.

## 4. Canonical ownership and integration

| Concern | Canonical owner |
|---|---|
| Algorithm ownership and routing | AL-272 |
| World model and canonical entities | AL-113 |
| Evidence and provenance | AL-050 |
| Uncertainty | AL-107 |
| Hypothesis lifecycle | AL-131 |
| Planning and goal decomposition | AL-272-34 |
| Metareasoning and resource allocation | AL-272-35 |
| Attention and working context | AL-272-36 |
| Prediction and prediction error | AL-272-37 |
| Causal reasoning | AL-272-38 |
| Scientific validation | AL-272-39 |
| Information theory and acquisition | AL-272-49 |
| Episodic/semantic/procedural memory | AL-272-50 |
| Sensorimotor evidence | AL-272-52 |
| Event history | AL-272-54 |
| Action/goal models | AL-272-55 |
| Runtime orchestration | AL-028 |
| Safe-stop/emergency authority | AL-089 |

AL-272-56 owns the self-model schema, self-claim validation, metacognitive monitoring contracts, cognitive-episode record requirements and discrepancy reporting. It does not own the canonical data it observes and cannot mutate those systems.

## 5. Self-model structure

A self-model snapshot contains:

1. identity and version;
2. declared architecture and component inventory;
3. algorithm inventory with canonical owner;
4. knowledge inventory references;
5. memory stores and current access status;
6. tool/connector availability and permissions;
7. capability records and applicability envelopes;
8. implementation/build/test/verification/deployment states;
9. runtime process state;
10. resource telemetry and sampling metadata;
11. active goals and tasks as references, not duplicate ownership;
12. cognitive episode references;
13. calibration profiles;
14. known limitations and failure modes;
15. unresolved discrepancies;
16. last verified time and evidence coverage;
17. proposed changes awaiting human governance.

Every field has a status: OBSERVED, DECLARED, INFERRED, DERIVED, STALE, UNAVAILABLE, UNKNOWN or NOT_APPLICABLE. The field's status must not be hidden by a narrative summary.

## 6. Capability evidence ladder

A capability record must keep the following states separate:

- REQUIREMENT_SPECIFIED;
- ALGORITHM_SPECIFIED;
- CODE_PRESENT;
- BUILD_VERIFIED;
- UNIT_TESTED;
- INTEGRATION_TESTED;
- DOMAIN_VALIDATED;
- INDEPENDENTLY_VERIFIED;
- DEPLOYED_IN_ENVIRONMENT;
- AVAILABLE_IN_CURRENT_CONTEXT;
- AUTHORIZED_FOR_OPERATION;
- OUTCOME_VERIFIED.

Transitions require evidence appropriate to each state. A README entry, source file, passing unit test or model self-report cannot by itself establish all later states.

A capability claim includes inputs, outputs, preconditions, postconditions, dependencies, domain, resource envelope, failure modes, tests, known counterexamples, version and verification date.

## 7. Cognitive episode model

A cognitive episode is an immutable record or append-only event sequence containing:
- episode ID and parent task;
- task objective and acceptance criteria;
- context and accessible evidence references;
- self-model version at start;
- selected algorithm/strategy and version;
- candidate hypotheses and decisions;
- uncertainty and confidence estimates;
- resource budget and observed consumption;
- tool invocations and their actual results;
- intermediate outputs or immutable references;
- errors, contradictions and strategy changes;
- verification procedure and independent result;
- outcome classification;
- unresolved questions;
- self-model discrepancies discovered.

A generated explanation is not a substitute for the episode trace. Missing trace segments are marked unavailable; they are never reconstructed as if observed.

## 8. Monitoring and control loop

1. **Snapshot:** read canonical self-model projections and authorized runtime telemetry.
2. **Scope:** bind the current task, domain, version and resource budget.
3. **Observe:** collect evidence about knowledge, access, algorithm status, execution and resources.
4. **Compare:** compare expected state with observed state.
5. **Estimate:** compute task-specific uncertainty and calibrated performance estimates.
6. **Diagnose:** classify gaps, errors, stale data and model mismatch.
7. **Choose:** continue, verify, search, change strategy, defer, abstain or request human input.
8. **Execute within authority:** perform only permitted cognitive/tool operations.
9. **Verify:** compare result with predeclared acceptance criteria.
10. **Record:** append the episode outcome and evidence.
11. **Propose:** create a self-model revision proposal if warranted.
12. **Govern:** require the canonical owner or authorized human to approve changes.

Monitoring does not itself grant authority to execute a plan, call a tool or change system configuration.

## 9. Confidence and calibration

Confidence is a task- and domain-scoped estimate. It is not a universal scalar describing the system.

Each estimate records:
- target proposition or predicted outcome;
- task class and domain;
- estimation method and version;
- evidence available at estimate time;
- calibration dataset and date;
- sample count;
- confidence value or interval;
- known distribution shift;
- outcome when later verified.

Evaluate at least:
- calibration bias (systematic over/underconfidence);
- resolution/sensitivity (distinguishing likely-correct from likely-incorrect cases);
- discrimination;
- selective risk under abstention;
- calibration drift;
- performance by task class and difficulty;
- sensitivity to missing or unreliable evidence.

Do not update calibration from unverified self-grading. Prefer held-out outcomes and independent scoring. Do not transfer a calibration profile blindly between domains or model versions.

## 10. Knowledge and capability boundary detection

Before making a claim or initiating a procedure, verify:
- whether the required knowledge record exists and is accessible;
- whether it is current and applicable;
- whether the required algorithm is specified and implemented;
- whether dependencies are available;
- whether permissions are present;
- whether the current environment satisfies preconditions;
- whether resource limits are sufficient;
- whether the requested outcome has a validation method.

Return typed results such as KNOWLEDGE_MISSING, KNOWLEDGE_STALE, MEMORY_UNAVAILABLE, ALGORITHM_UNSPECIFIED, CODE_ABSENT, NOT_BUILT, NOT_TESTED, DOMAIN_UNVALIDATED, DEPENDENCY_UNAVAILABLE, PERMISSION_DENIED, RESOURCE_INSUFFICIENT, ENVIRONMENT_MISMATCH, VERIFICATION_UNAVAILABLE or UNKNOWN.

## 11. Error monitoring and discrepancy handling

Compare:
- declared self-model vs canonical registry;
- canonical registry vs repository contents;
- repository contents vs build/test evidence;
- expected runtime state vs observed telemetry;
- predicted result vs observed result;
- self-reported capability vs independent evaluation;
- previous calibration vs new verified outcomes.

A discrepancy record includes both values, source references, timestamps, scope, possible causes, impact, confidence, counterevidence and routing owner. Do not overwrite the old value or choose a root cause prematurely.

Failure categories include input, evidence, algorithm, implementation, dependency, build, test, integration, environment, resource, permission, runtime, evaluator, calibration and unknown.

## 12. Strategy control and resource governance

Strategy monitoring observes progress against explicit acceptance criteria. Strategy switching is allowed only within the task's authority and resource budget.

Candidate control actions:
- continue current procedure;
- run an additional check;
- request missing evidence;
- retrieve an authorized knowledge source;
- switch to a different verified algorithm;
- reduce scope with explicit user approval where needed;
- pause or defer;
- abstain;
- escalate to a human reviewer.

AL-272-35 owns resource allocation. AL-272-56 supplies estimates and discrepancy evidence. Repeated reflection must have bounded time, memory and compute budgets. High confidence never overrides safety or permission requirements.

## 13. Learning and competence assessment

Distinguish:
- exposure to information;
- successful retrieval;
- guided practice;
- independent practice;
- retention after delay;
- transfer to a new example;
- transfer to a new domain;
- robust competence under adversarial or boundary cases.

A capability is not learned merely because an explanation was generated or code was written. Competence requires predefined tasks, scoring criteria, held-out examples, retained outcomes and declared applicability limits.

Learning updates must preserve source material, algorithm version, assessment protocol and prior performance. Generalization routes through AL-272-32; algorithm synthesis through AL-272-33; memory consolidation through AL-272-50.

## 14. Self-model revision governance

The system may generate a proposal containing:
- current record and proposed replacement;
- reason for change;
- supporting evidence;
- counterevidence;
- affected dependencies;
- expected consequences;
- tests required;
- rollback plan;
- canonical owner;
- human approval requirement.

The proposal cannot modify the canonical record, executable code, policies, permissions or safety controls. Approval is external, attributable and scope-bound. Rejected proposals remain in the audit history.

## 15. Safety, privacy and authority

- Self-monitoring is not unrestricted introspection.
- Self-report is not privileged evidence.
- Self-model cannot authorize itself.
- Self-model cannot rewrite code or policy.
- Self-model cannot bypass AL-089.
- No autonomous external intervention is authorized.
- No covert human surveillance is authorized.
- No sensitive personal attribute inference is authorized.
- Access to logs and memory is purpose-limited and permission-bound.
- Retention and deletion follow canonical data ownership.
- Human approval is required for governed self-model changes.
- Silence is not approval.
- A monitoring failure must not disable independent safety controls.

## 16. Procedures

### AL272-56-01 — SELF-MODEL INITIALIZATION
Create a versioned self-model with explicit scope, sources, validity and unknown fields.

### AL272-56-02 — CAPABILITY INVENTORY
Collect declared capabilities from canonical specifications and implementation registries without upgrading their status.

### AL272-56-03 — IMPLEMENTATION-STATUS RECONCILIATION
Reconcile specification, code, build, test, integration and deployment evidence as distinct states.

### AL272-56-04 — ALGORITHM INVENTORY
Index algorithms by owner, inputs, outputs, preconditions, postconditions, dependencies and verification state.

### AL272-56-05 — KNOWLEDGE INVENTORY
Project available knowledge records with provenance, version, confidence and temporal validity.

### AL272-56-06 — MEMORY-ACCESS MONITORING
Determine which memory stores and records are actually accessible in the current execution context.

### AL272-56-07 — RESOURCE-STATE MONITORING
Observe CPU, memory, storage, accelerator, network and budget state through authorized telemetry.

### AL272-56-08 — EXECUTION-STATE MONITORING
Track active, queued, blocked, failed, suspended and completed operations from runtime evidence.

### AL272-56-09 — COGNITIVE-EPISODE RECORDING
Record task, evidence, strategy, decisions, uncertainty, resource use, outputs and outcome.

### AL272-56-10 — PROCESS-TRACE RECONSTRUCTION
Reconstruct reasoning and operation traces from provenance-linked events without inventing hidden steps.

### AL272-56-11 — CONFIDENCE ESTIMATION
Estimate task-specific confidence from calibrated evidence and known performance, not linguistic fluency.

### AL272-56-12 — CALIBRATION UPDATE
Compare confidence estimates with verified outcomes and update calibration by domain and task class.

### AL272-56-13 — KNOWLEDGE-BOUNDARY DETECTION
Detect whether required facts, algorithms, access rights or data are absent, stale or unverified.

### AL272-56-14 — CAPABILITY-BOUNDARY DETECTION
Detect whether a requested operation exceeds verified capabilities, resource limits or authorization.

### AL272-56-15 — ERROR SELF-DETECTION
Detect contradictions, failed assertions, invalid outputs, exceptions and mismatches against expected results.

### AL272-56-16 — ERROR LOCALIZATION
Localize likely fault to input, evidence, model, algorithm, dependency, execution, environment or evaluator.

### AL272-56-17 — FAILURE-MODE CLASSIFICATION
Classify failure with typed causes, impact, reproducibility and unresolved alternatives.

### AL272-56-18 — SELF-DISCREPANCY MANAGEMENT
Compare declared self-model, observed runtime state and independently verified outcomes.

### AL272-56-19 — STRATEGY MONITORING
Track selected reasoning/learning strategy and measure its progress against explicit criteria.

### AL272-56-20 — STRATEGY SWITCHING
Select an alternative strategy when monitored criteria show stagnation, mismatch or excessive cost.

### AL272-56-21 — METACOGNITIVE RESOURCE ALLOCATION
Allocate bounded computation to verification, search, reflection or task execution under AL-272-35.

### AL272-56-22 — STOP AND ABSTAIN CONTROL
Stop, defer or abstain when evidence, calibration, authority or resources are insufficient.

### AL272-56-23 — SELF-EXPLANATION CONSTRUCTION
Explain a result using source-linked evidence, algorithms, assumptions, checks and unresolved uncertainty.

### AL272-56-24 — SELF-CLAIM VALIDATION
Validate each statement about own knowledge, capability, progress or execution against canonical evidence.

### AL272-56-25 — LEARNING-OUTCOME ASSESSMENT
Distinguish exposure, practice, retention, transfer and independently verified competence.

### AL272-56-26 — ERROR-MEMORY CONSOLIDATION
Store verified error patterns and corrective evidence through canonical memory ownership.

### AL272-56-27 — SELF-MODEL REVISION PROPOSAL
Propose changes to the self-model while preserving prior versions and requiring governed approval.

### AL272-56-28 — COUNTERFACTUAL SELF-EVALUATION
Compare observed performance with declared alternatives without claiming unobserved counterfactuals as facts.

### AL272-56-29 — CAPABILITY TRANSFER EVALUATION
Test whether a verified capability generalizes to a new domain, distribution or environment.

### AL272-56-30 — DEPENDENCY AND ACCESS AUDIT
Check tool, connector, file, model and permission availability before claiming operational ability.

### AL272-56-31 — INTERNAL CONSISTENCY AUDIT
Check self-model records for contradictory statuses, impossible dependencies and temporal inconsistencies.

### AL272-56-32 — INDEPENDENT VERIFICATION ROUTING
Route claims to tests, external evidence, human review or an independent verifier appropriate to risk.

### AL272-56-33 — METACOGNITIVE HISTORY REPLAY
Replay recorded cognitive episodes read-only to reconstruct decisions and identify divergence.

### AL272-56-34 — PRIVACY AND RETENTION CONTROL
Apply purpose limitation, access controls, retention and deletion policies to self-monitoring records.

### AL272-56-35 — SAFE SELF-REGULATION
Ensure self-monitoring can recommend pauses and strategy changes but cannot bypass runtime safety authority.

### AL272-56-36 — SELF-MODEL GOVERNANCE
Version, review and audit self-model changes, evidence lineage, approvals and rollback.

## 17. Invariants

The following 300 invariants are mandatory architecture constraints.

### Identity and scope
1. Self-model has a stable identifier.
2. Self-model is versioned.
3. Self-model declares its scope.
4. Self-model declares its owner.
5. Self-model distinguishes system identity from model identity.
6. Self-description is not proof of capability.
7. Self-model records creation provenance.
8. Self-model records update provenance.
9. Self-model has temporal validity.
10. Self-model preserves prior versions.
11. Self-model supports unknown fields.
12. Unknown is not false.
13. Missing is not zero.
14. Unobserved is not unavailable.
15. Unavailable is not nonexistent.
16. Self-model cannot rewrite canonical ownership.
17. Self-model cannot grant permissions.
18. Self-model cannot grant execution authority.
19. Self-model cannot assert consciousness.
20. Self-model cannot assert subjective experience.
21. Self-model distinguishes configured from active components.
22. Self-model distinguishes local from remote dependencies.
23. Self-model distinguishes current from historical state.
24. Self-model declares observation coverage.
25. Self-model declares blind spots.
26. Self-model declares model limitations.
27. Self-model supports partial snapshots.
28. Self-model records snapshot time.
29. Self-model records source clock.
30. Self-model reconciliation is reproducible.

### Capability and implementation state
31. Specification existence is not implementation.
32. Implementation existence is not successful build.
33. Build success is not test success.
34. Test success is not deployment.
35. Deployment is not universal availability.
36. A code file is not a verified capability.
37. A declared algorithm is not an executable algorithm.
38. An executable algorithm may be untested.
39. A passing test is scoped to its fixture.
40. A fixture is not a real-world guarantee.
41. A benchmark result is domain-bound.
42. A capability has explicit inputs.
43. A capability has explicit outputs.
44. A capability has preconditions.
45. A capability has postconditions.
46. A capability has dependencies.
47. A capability has resource bounds.
48. A capability has authorization requirements.
49. A capability has failure modes.
50. A capability has verification evidence.
51. A capability has applicability limits.
52. A capability can be partially implemented.
53. Partial capability is represented explicitly.
54. Capability status cannot be upgraded by self-report.
55. Status changes require evidence.
56. Status history is immutable.
57. External service access is verified at runtime.
58. Tool availability is distinct from tool permission.
59. Permission is distinct from successful invocation.
60. Invocation is distinct from verified outcome.

### Knowledge and memory boundaries
61. Knowledge records retain provenance.
62. Knowledge records retain version.
63. Knowledge records retain temporal validity.
64. Knowledge records distinguish source from inference.
65. Knowledge records distinguish fact from hypothesis.
66. Knowledge records distinguish quoted from paraphrased content.
67. Knowledge records preserve conflicting sources.
68. Knowledge records preserve uncertainty.
69. Knowledge retrieval is distinct from knowledge possession.
70. Retrieval failure is not proof of absence.
71. Memory index is distinct from stored content.
72. Memory access is checked in current context.
73. Unavailable memory is not silently fabricated.
74. Stale knowledge is marked stale.
75. Knowledge applicability is domain-scoped.
76. Knowledge transfer requires validation.
77. Memory summaries do not replace originals.
78. Memory consolidation preserves source links.
79. Memory updates follow canonical memory owner.
80. Self-model does not duplicate canonical memory.
81. Private data access is purpose-limited.
82. Sensitive attributes are not inferred.
83. Retention follows canonical policy.
84. Deletion claims require verified deletion evidence.
85. Access denial is recorded distinctly.
86. External connector state is not assumed.
87. Network availability is observed, not presumed.
88. Cached data has freshness metadata.
89. Knowledge gaps can be explicit.
90. Uncertainty is routed to AL-107.

### Monitoring and runtime state
91. Runtime state comes from runtime evidence.
92. Declared state is distinct from observed state.
93. Queued work is distinct from running work.
94. Running is distinct from completed.
95. Completed is distinct from successful.
96. Successful is distinct from independently verified.
97. Failure is distinct from cancellation.
98. Suspension preserves context.
99. Timeout is not proof of impossibility.
100. Resource telemetry has timestamp.
101. Resource telemetry has source.
102. Resource units are explicit.
103. Sampling gaps are recorded.
104. CPU availability is not inferred from processor model alone.
105. Memory availability is not inferred from installed capacity alone.
106. Storage capacity differs from free storage.
107. Network configured differs from connected.
108. Accelerator installed differs from usable.
109. Tool listed differs from callable.
110. Tool callable differs from authorized.
111. Tool authorized differs from successful.
112. Execution trace records operation identity.
113. Execution trace records inputs or input references.
114. Execution trace records outputs or output references.
115. Execution trace records errors.
116. Execution trace records resource use where available.
117. Clock domains are preserved.
118. Concurrent operations are represented.
119. Monitoring failure is itself observable.
120. No hidden runtime state is invented.

### Metacognitive monitoring and calibration
121. Monitoring and control are distinct functions.
122. Confidence is task-specific.
123. Confidence is not truth.
124. Confidence is not source reliability.
125. Confidence is not capability status.
126. Confidence estimate has method provenance.
127. Confidence estimate has calibration domain.
128. Confidence estimate has time scope.
129. Calibration uses verified outcomes.
130. Calibration sample size is recorded.
131. Calibration is stratified by task class where needed.
132. Calibration is evaluated on held-out data.
133. Calibration drift is monitored.
134. Overconfidence is representable.
135. Underconfidence is representable.
136. Uncertainty is not collapsed into confidence alone.
137. Resolution is evaluated separately from bias.
138. Sensitivity is evaluated separately from efficiency.
139. Self-report is not a performance metric.
140. Fluency is not evidence of correctness.
141. Familiarity is not evidence of correctness.
142. Confidence may be unavailable.
143. Abstention is an allowed output.
144. Calibration is not transferred blindly across domains.
145. Calibration update preserves prior state.
146. Calibration changes are auditable.
147. Metacognitive monitoring can be wrong.
148. Monitoring errors are measured.
149. Monitoring can operate during extended tasks.
150. Monitoring latency is measured.

### Error and discrepancy reasoning
151. Expected output is explicit before verification.
152. Observed output is preserved.
153. Mismatch is recorded before repair.
154. Error detector has known scope.
155. Error detector false positives are measured.
156. Error detector false negatives are measured.
157. Error localization preserves alternatives.
158. Root cause is not guessed from symptom alone.
159. Failure cause may remain unknown.
160. Multiple faults may coexist.
161. Transient fault differs from persistent fault.
162. Input error differs from algorithm error.
163. Algorithm error differs from execution error.
164. Execution error differs from environment error.
165. Model mismatch is representable.
166. Dependency failure is representable.
167. Resource exhaustion is representable.
168. Permission failure is representable.
169. Timeout is representable.
170. Contradiction is preserved as evidence.
171. Repair proposal is distinct from applied repair.
172. Applied repair requires authority.
173. Regression test is required for accepted repair.
174. Error memory stores reproducible context.
175. Error recurrence is tracked.
176. Counterexample links to failed claim.
177. No silent deletion of failed attempts.
178. Self-discrepancy triggers review.
179. Self-correction does not bypass approval.
180. Failure report states what was not checked.

### Strategy and resource control
181. Strategy has explicit objective.
182. Strategy has entry criteria.
183. Strategy has exit criteria.
184. Strategy progress is measurable.
185. Strategy switch has a recorded reason.
186. Strategy switch preserves prior trace.
187. Strategy choice considers uncertainty.
188. Strategy choice considers resource budget.
189. Strategy choice considers risk.
190. Verification effort is budgeted.
191. Search effort is budgeted.
192. Reflection effort is budgeted.
193. Resource allocation routes through AL-272-35.
194. Attention allocation routes through AL-272-36.
195. Planning routes through AL-272-34.
196. Information acquisition routes through AL-272-49.
197. Stop conditions are explicit.
198. Abstention conditions are explicit.
199. Low confidence alone does not always force stop.
200. High confidence alone does not authorize action.
201. Safety threshold is externally governed.
202. Resource exhaustion triggers safe degradation.
203. No infinite reflection loop is permitted.
204. Repeated checks have bounded budget.
205. Time budget is explicit.
206. Memory budget is explicit.
207. Compute budget is explicit.
208. Strategy outcome is measured.
209. Ineffective strategy is not repeated indefinitely.
210. Human escalation is available.

### Learning and transfer
211. Exposure is distinct from practice.
212. Practice is distinct from retention.
213. Retention is distinct from transfer.
214. Transfer is distinct from verified competence.
215. Learning objective is explicit.
216. Learning evidence is retained.
217. Assessment criteria are defined before evaluation.
218. Training data is distinct from evaluation data.
219. Evaluation leakage is checked.
220. Repeated examples are not assumed independent.
221. Competence is task-scoped.
222. Competence is domain-scoped.
223. Competence has difficulty range.
224. Competence has known failure modes.
225. Competence is time-sensitive where relevant.
226. Learning claim requires performance evidence.
227. Self-report cannot certify mastery.
228. Human teaching is attributable.
229. External feedback is provenance-linked.
230. Correction is not accepted without validation.
231. Error memory is linked to algorithm owner.
232. Knowledge consolidation routes through AL-272-50.
233. Generalization routes through AL-272-32.
234. Algorithm synthesis routes through AL-272-33.
235. Scientific validation routes through AL-272-39.
236. Learning history is immutable.
237. Model updates are versioned.
238. Capability regression is monitored.
239. New environment requires revalidation.
240. Transfer failure is retained.

### Governance, safety and privacy
241. Self-model is read-only with respect to canonical registries.
242. Self-model cannot edit its own executable code.
243. Self-model cannot modify policy.
244. Self-model cannot change permissions.
245. Self-model cannot approve its own changes.
246. Proposals are distinct from approvals.
247. Approval is attributable to a human authority.
248. Silence is not approval.
249. Approval is scope-bound.
250. Approval has expiry where applicable.
251. Approval cannot be inferred from prior approval.
252. Rollback path is defined.
253. Change history is immutable.
254. Audit events are source-linked.
255. Privacy purpose is declared.
256. Data access is authorized.
257. Data minimization is applied.
258. Sensitive personal inference is out of scope.
259. Monitoring is not covert surveillance authorization.
260. Retention period is explicit.
261. Deletion is verified by owning system.
262. Security boundaries are preserved.
263. External tools are not invoked without permission.
264. Physical actuation is out of scope.
265. Production control is out of scope.
266. Safety authority remains external.
267. Emergency stop authority cannot be overridden.
268. Self-monitoring failure cannot disable safety controls.
269. Risk level determines verification depth.
270. High-impact claims require independent review.

### Explanation and reproducibility
271. Self-explanation cites evidence.
272. Self-explanation identifies algorithm version.
273. Self-explanation identifies model version.
274. Self-explanation identifies input scope.
275. Self-explanation identifies assumptions.
276. Self-explanation identifies uncertainty.
277. Self-explanation identifies counterevidence.
278. Self-explanation identifies unverified steps.
279. Self-explanation distinguishes observed from inferred.
280. Self-explanation distinguishes proposed from executed.
281. Reconstruction uses immutable event references.
282. Replay is read-only.
283. Replay preserves event ordering.
284. Replay preserves clock provenance.
285. Replay records missing trace segments.
286. Reproducibility binds code version.
287. Reproducibility binds configuration.
288. Reproducibility binds data version.
289. Reproducibility binds environment where available.
290. Reproducibility binds random seeds where applicable.
291. Reproducibility records nondeterminism.
292. Independent verifier identity is recorded.
293. Verifier independence is assessed.
294. Test result includes fixture identity.
295. Test result includes expected outcome.
296. Test result includes observed outcome.
297. Test result includes failure details.
298. CI state is reported accurately.
299. Untested behavior is labelled untested.
300. No success claim exceeds its evidence.

## 18. Acceptance criteria

- Self-model is versioned, scoped and evidence-backed.
- Capability states are never collapsed into one boolean.
- Knowledge availability and memory access are checked in the current context.
- Runtime state comes from actual telemetry or is marked unavailable.
- Cognitive episodes preserve provenance and missing trace segments.
- Confidence is calibrated against verified outcomes and stratified by domain.
- Monitoring and control are distinct.
- Error localization preserves alternatives and unknown causes.
- Strategy switching is bounded by resource and authority limits.
- Learning claims distinguish exposure, practice, retention, transfer and competence.
- Self-model revisions are proposals requiring governance.
- No self-modification, self-approval, policy bypass or autonomous external action is authorized.

## 19. Open implementation questions

1. Which existing SQL tables are canonical for algorithm, capability, verification and execution status?
2. Which current registry exposes specification-to-implementation traceability?
3. Which runtime events can be captured without invasive instrumentation?
4. How should cognitive episodes reference large outputs without duplicating artifacts?
5. Which calibration protocol is feasible for deterministic symbolic tasks?
6. How will calibration be stratified across task types and difficulty?
7. How will independent verification be represented when no external oracle exists?
8. Which resource telemetry is available across macOS, Linux and CPU-only systems?
9. How should unavailable connectors and permissions be represented?
10. Which memory APIs expose actual retrieval/access evidence?
11. How will model-version changes invalidate or preserve prior calibration?
12. How will strategy switching be bounded to avoid reflection loops?
13. Which self-model fields may be updated automatically as read-only projections?
14. Which changes require human approval and canonical-owner review?
15. What is the smallest synthetic benchmark for end-to-end metacognitive monitoring?

The first implementation slice should be a deterministic offline capability ledger and self-model reconciler over synthetic records: specification, code, build, tests, verification, deployment and availability are separate evidence states. No live self-modification or external actuation.

## 20. References

- Rhodes (2019), *Metacognition*. https://doi.org/10.1177/0098628319834381
- Nolte et al., *How metacognitive architectures remember their own thoughts: a systematic scoping review*. https://link.springer.com/article/10.1007/s10462-026-11669-5
- Fleming (2026), *Towards an integrative neuroscience of metacognition*. https://www.nature.com/articles/s41583-026-01081-x
- Steyvers & Peters (2025), *Metacognition and Uncertainty Communication in Humans and Large Language Models*. https://doi.org/10.1177/09637214251391158
- Ackerman (2025), *Evidence for Limited Metacognition in LLMs*. https://arxiv.org/abs/2509.21545
- Fleming & Lau (2014), *How to measure metacognition*. https://doi.org/10.3389/fnhum.2014.00443
- *Metric error monitoring as a component of metacognitive processing* (2023). https://doi.org/10.1111/ejn.16182
- *Metacognition in human decision-making: Confidence and error monitoring*. https://pmc.ncbi.nlm.nih.gov/articles/PMC3318764/

Research findings motivate testable design choices; they do not prove that an engineered self-model has consciousness, subjective experience or complete access to internal computation.
