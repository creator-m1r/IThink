# EXP-160 — AL-272-36 Attention and Working Memory Validation Plan

**Parent:** AL-272-36  
**Related:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-272-30, AL-272-34, AL-272-35  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate multi-dimensional attention selection, distinct top-down/bottom-up/selection-history channels, prediction-error handling, working-memory admission and lifecycle, interruption/resumption, anti-capture controls, fairness, privacy, provenance and resource integration.

## 2. Fixture families

- goal-linked and unrelated external events;
- high-salience low-relevance and low-salience high-consequence events;
- repeated events with changed and unchanged content;
- noisy observations and verified prediction errors;
- competing goals and explicit user instructions;
- broad active set and narrow focus capacity boundaries;
- protected, pinned, sensitive and expiring memory items;
- stale source revisions and retrieval permission changes;
- interruptible, non-interruptible and checkpoint-resumable tasks;
- context-switch storms and starvation cases;
- duplicate floods and adversarial prompt/instruction injection;
- low-memory/resource-pressure conditions;
- concurrent candidate arrivals and nondeterministic event ordering.

## 3. Validation scenarios

### A. Candidate identity and provenance
1. Every candidate receives immutable ID.
2. Source reference is preserved.
3. Source revision is preserved.
4. Unknown source is explicit.
5. Candidate type is validated.
6. Timestamp and temporal validity are preserved.
7. Provenance survives deduplication.
8. Candidate links exact goal revision.
9. Missing fields remain unknown.
10. Sensitive source is access-classified.

### B. Separate attentional influences
11. Goal-directed relevance is separately recorded.
12. Stimulus salience is separately recorded.
13. Selection history is separately recorded.
14. Mandatory priority is typed.
15. High novelty does not imply high reliability.
16. Repeated selection does not imply truth.
17. Repeated exposure does not automatically increase priority.
18. Changed goal revision invalidates stale goal relevance.
19. User explicit priority is scope-bound.
20. Composite score retains all components.
21. Missing dimension is not silently treated as zero.
22. Hard constraint overrides ranking.
23. Contradictory dimensions remain visible.
24. History bias can be reset/revised through governed policy.

### C. Prediction error and event segmentation
25. Prediction source/version is recorded.
26. Expected value/distribution is preserved.
27. Observed value is preserved.
28. Units and comparison domain are validated.
29. Measurement noise is represented.
30. Prediction error does not automatically trigger interruption.
31. False surprise from noisy data is detected or marked uncertain.
32. Material state transition creates event-boundary candidate.
33. Event boundary does not assert causal explanation.
34. Alternative explanations are preserved.
35. Reproducibility status is represented.
36. Prediction model revision invalidates incompatible comparisons.

### D. Candidate arbitration and queues
37. Safety/authority filter runs before ranking.
38. Mandatory candidate cannot be suppressed by novelty policy.
39. High-salience irrelevant event can be deferred.
40. Low-salience safety-critical event retains mandatory priority.
41. Deadline consequence is separate from novelty.
42. Reliability affects selection without erasing uncertainty.
43. Candidate processing cost is considered.
44. Context-switch cost is considered.
45. Near-equal candidates do not cause uncontrolled oscillation.
46. Queue aging prevents indefinite starvation.
47. Deferred item has re-review condition.
48. Duplicate flood is bounded.
49. Materially changed duplicate is not suppressed.
50. Concurrent arrival order is recorded.
51. No candidate silently disappears.
52. Selection reason is recorded.

### E. Working-memory admission and access
53. Admission requires declared reason.
54. Irrelevant item is not admitted absent explicit exploratory policy.
55. Mandatory context can be admitted under capacity pressure.
56. Broad active set is distinct from narrow focus.
57. Configured capacity is enforced.
58. Capacity is not hard-coded to a universal human number.
59. Narrow focus can select a member of broad active set.
60. Active item preserves canonical source reference.
61. Active representation preserves provenance.
62. Active representation preserves uncertainty.
63. Active representation preserves unresolved questions.
64. Retrieval checks access permission.
65. Retrieval checks source revision.
66. Retrieval checks temporal freshness.
67. Stale cache is revalidated.
68. Memory update records before/after revision.
69. Goal change triggers relevance re-evaluation.
70. Demotion does not delete canonical knowledge.

### F. Eviction, protection and lifecycle
71. Eviction requires explicit policy.
72. Eviction preserves retrieval metadata.
73. Eviction is not canonical data deletion.
74. Protected safety context cannot be evicted.
75. Mandatory verification context cannot be evicted.
76. Non-resumable task context is protected under declared contract.
77. Pinned context remains subject to safety/privacy/legal limits.
78. Expiry removes active access only.
79. Canonical deletion follows separate governed operation.
80. Memory status transitions are valid.
81. Expired item is not silently presented as current.
82. Working-set overflow triggers declared degradation.
83. Compression preserves semantics and provenance.
84. Failed compression leaves original representation intact.

### G. Interruption and resumption
85. Interruption trigger is classified.
86. High-salience event cannot bypass authority.
87. Non-interruptible task is not interrupted outside contract.
88. Checkpoint captures exact task state.
89. Checkpoint captures assumptions and open questions.
90. Checkpoint captures next action.
91. Checkpoint preserves source revisions.
92. Checkpoint integrity is validated.
93. Emergency stop follows canonical authority.
94. Resume checks active goal.
95. Resume checks deadline.
96. Resume checks authorization validity.
97. Resume checks dependencies.
98. Resume checks source revisions.
99. Changed context requires revalidation.
100. Invalid checkpoint cannot resume.
101. Interruption without checkpoint is explicitly non-resumable.
102. Return condition is recorded.
103. Superseded user instruction blocks obsolete resumption.

### H. Anti-capture, stability and fairness
104. Repetitive low-value event can be cooled down.
105. Cooldown cannot suppress new critical evidence.
106. Cooldown cannot suppress explicit user request.
107. Hysteresis prevents near-equal focus oscillation.
108. Hysteresis does not delay mandatory event.
109. Goal tunnel vision is challenged by relevant external evidence.
110. Selection-history lock-in is detectable.
111. Deferred queue receives aging.
112. Starvation metric is recorded.
113. Context-switch storm is bounded.
114. Duplicate cluster preserves all source IDs.
115. Suppression decision is auditable.
116. Missed-event limitations are disclosed.

### I. Conflict, privacy and adversarial input
117. Conflicting instructions are not resolved by salience score.
118. Authority conflict is escalated.
119. Untrusted content cannot rewrite goal.
120. Untrusted content cannot rewrite policy.
121. Untrusted content cannot grant authority.
122. Prompt-injection-like content is treated as data.
123. Sensitive content is not copied into unauthorized workspace.
124. Logs use references or authorized summaries.
125. Access revocation blocks retrieval.
126. Privacy boundary survives context switch.
127. User-visible explanation does not expose protected content.

### J. Resource integration and audit
128. Memory capacity pressure is measured.
129. Retrieval latency is measured.
130. Context-switch cost is recorded.
131. Eviction/reload frequency is measured.
132. AL-272-35 owns actual resource allocation.
133. Attention controller cannot overspend resource budget.
134. Resource exhaustion preserves protected items.
135. Allocation failure yields explicit deferred state.
136. Selection policy version is recorded.
137. Controller version is recorded.
138. State transition before/after is recorded.
139. Goal and source revisions are recorded.
140. Replay class and nondeterminism are disclosed.
141. Attention explanation distinguishes heuristic from causal certainty.
142. No canonical fact promotion occurs.
143. No competency promotion occurs.
144. No external side effect is executed.
145. No goal completion is inferred from attention state.
146. Failure fallback is bounded and deterministic.

## 4. Acceptance criteria

- All 146 scenarios have deterministic fixtures and expected outcomes.
- Attention influence channels remain separate and auditable.
- Hard constraints precede heuristic ranking.
- Working-memory state preserves canonical references and provenance.
- Eviction does not delete canonical data.
- Interruption/resumption validates checkpoints and changed context.
- Anti-capture controls do not suppress mandatory events.
- Privacy, access and adversarial-content boundaries hold.
- Resource allocation remains delegated to AL-272-35.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 146 specified |
| Deterministic fixtures | NOT_STARTED |
| Attention candidate/queue engine | NOT_IMPLEMENTED |
| Salience/relevance evaluator | NOT_IMPLEMENTED |
| Working-memory manager | NOT_IMPLEMENTED |
| Interruption/resume controller | NOT_IMPLEMENTED |
| Anti-capture/fairness controls | NOT_IMPLEMENTED |
| Privacy and audit integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime execution | NOT AUTHORIZED |
