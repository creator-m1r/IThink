# EXP-159 — AL-272-35 Metareasoning and Computational Resource Allocation Validation Plan

**Parent:** AL-272-35  
**Related:** AL-050, AL-071, AL-073, AL-107, AL-121, AL-272-27–34  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate decision-relative computation selection, resource accounting, bounded controller overhead, scheduling fairness, anytime contracts, interruption/resume, stopping/switching, calibration, graceful degradation and auditability. Tests must distinguish resource-control outcomes from correctness, evidence status, authorization and goal achievement.

## 2. Fixture families

- computations with known and unknown decision relevance;
- competing tasks with distinct resource vectors and deadlines;
- mandatory verification and safety obligations;
- measured, estimated, stale and miscalibrated performance profiles;
- anytime, checkpoint-resumable, restart-only and non-interruptible jobs;
- shared resources, contention and atomic reservations;
- parent/child budgets and overspend attempts;
- fairness, starvation, priority inversion and aging;
- uncertain VOC estimates and correlated value components;
- controller overhead and recursive meta-evaluation;
- resource exhaustion and graceful degradation;
- human review queues and approval boundaries;
- deterministic replay and nondeterministic scheduling conditions.

## 3. Validation scenarios

### A. Candidate identity and decision relevance
1. Every candidate has immutable ID.
2. Candidate binds exact algorithm version.
3. Parent goal/plan/task reference is preserved.
4. Decision relevance is explicit.
5. Unknown decision relevance remains unknown.
6. Computation with no demonstrated decision impact is not mislabeled high value.
7. Mandatory maintenance task has declared objective.
8. Candidate expected outputs are typed.
9. Preconditions are evaluated before scheduling.
10. Stale algorithm version is rejected or revalidated.
11. Side effects and external dependencies are declared.
12. Missing computation contract blocks eligibility.

### B. Eligibility and authority
13. Authority is checked before ranking.
14. Safety constraint blocks candidate regardless of VOC.
15. Unsatisfied precondition blocks candidate.
16. Hard resource limit blocks candidate.
17. Mandatory reserve cannot be consumed by optional task.
18. Invalid evidence dependency blocks required verification task.
19. Computation ticket does not grant execution permission.
20. Approval expiry is enforced.
21. Changed artifact version invalidates bound approval.
22. Ineligible candidate is not ranked as runnable.

### C. VOC and value semantics
23. VOC references a declared downstream decision.
24. Current decision baseline is captured.
25. Expected result uncertainty is retained.
26. Cost is subtracted from expected benefit.
27. Information gain is not equated with decision impact.
28. Correlated value components are not double-counted.
29. Verification gain is reported separately.
30. Risk reduction is reported separately.
31. Probability of changing decision is represented.
32. Unknown utility model yields VALUE_UNKNOWN.
33. Negative VOC cannot suppress mandatory obligation.
34. VOC estimate records model/version/provenance.
35. Heuristic estimate is not reported as optimal proof.
36. No identified decision impact is distinguished from zero intrinsic value.

### D. Resource accounting and budgets
37. CPU unit is explicit.
38. Memory unit is explicit.
39. GPU resource is represented when available.
40. Wall-clock time is distinct from CPU time.
41. Network quota is represented when measurable.
42. Token budget is distinct from wall-clock budget.
43. Energy is unknown if telemetry unavailable.
44. Requested and reserved resources are distinct.
45. Reserved and consumed resources are distinct.
46. Remaining budget is reconciled.
47. Unknown cost is not zero.
48. Child cannot overspend parent budget.
49. Parent extension requires new recorded allocation.
50. Concurrent reservation cannot double-allocate exclusive resource.
51. Reservation has owner.
52. Reservation has release condition.
53. Failed task releases only safely releasable resources.
54. Opportunity cost is recorded where measurable.

### E. Scheduling, fairness and dependencies
55. Mandatory task precedes optional ranking.
56. Dependency-blocked task is not runnable.
57. Unblocking dependency can be prioritized.
58. Deadline slack is calculated from supplied timestamps.
59. Deadline policy does not bypass safety.
60. Aging reduces starvation under declared policy.
61. Per-goal quota is enforced.
62. Verification reserve is protected.
63. Interactive capacity is preserved when policy requires.
64. Weighted fairness follows configured weights.
65. Priority inversion is detected.
66. Resource contention is recorded.
67. Parallel tasks do not exceed hard capacity.
68. Soft overcommit triggers declared degradation.
69. Scheduler policy version is recorded.
70. Rejected candidates and reasons are retained.

### F. Anytime contracts and interruption
71. Quality/progress metric is declared.
72. Quality metric is not treated as correctness proof.
73. Performance profile identifies environment.
74. Estimated profile is distinguished from measured profile.
75. Non-monotonic quality profile is representable.
76. Safe checkpoint is validated.
77. Interruptible job stops only at declared boundary.
78. Checkpoint-resumable job validates checkpoint integrity.
79. Restart-only job accounts for lost work.
80. Non-interruptible job is not forcibly preempted.
81. Unknown interruptibility blocks unsafe preemption.
82. Resume validates algorithm version.
83. Resume validates environment/dependencies.
84. Resume preserves provenance.
85. Interrupt request and actual interruption are distinct states.
86. Interruption failure is recorded.

### G. Continue, stop and switch
87. Continue decision references remaining budget.
88. Mandatory verification remains scheduled.
89. Marginal-value threshold is policy-bound.
90. Stop reason is explicit.
91. Budget exhaustion is not success.
92. Deadline reached is not correctness status.
93. No-progress detection uses declared metric/window.
94. Switch method preserves previous attempt.
95. Counterexample can trigger method switch.
96. Alternative method must pass eligibility filters.
97. Stop and completion are distinct.
98. Partial output is labeled provisional/limited.
99. Goal status remains separate from computation status.
100. Evidence status remains unchanged solely due to stopping.

### H. Meta-overhead and controller limits
101. Controller CPU/time overhead is measured.
102. Controller budget is enforced.
103. Recursive meta-evaluation is bounded.
104. Exhausted meta-budget invokes documented fallback.
105. Fallback is deterministic.
106. Fallback does not bypass authority/safety.
107. Controller cannot reserve all resources for its own analysis.
108. Meta-level recursion exhaustion is not reported as optimal allocation.
109. Scheduler self-evaluation has stopping condition.
110. Controller failure leaves mandatory tasks visible.

### I. Calibration, drift and graceful degradation
111. Predicted duration is compared with actual duration.
112. Predicted memory is compared with actual memory.
113. Predicted quality is compared with measured quality.
114. Profile calibration is task-class bound.
115. Hardware/environment mismatch invalidates unsupported transfer.
116. Drift marks estimate stale.
117. Stale predictor receives conservative treatment.
118. Recalibration preserves old history.
119. Resource exhaustion blocks optional admission.
120. Mandatory verification reserve remains protected.
121. Checkpointing occurs only when valid.
122. Lower-cost method discloses reduced coverage.
123. Cached result is reused only if version/validity conditions match.
124. Graceful degradation produces explicit limitations.
125. Starvation and deadline miss metrics remain visible.

### J. Exploration and human review
126. Exploration has declared question.
127. Exploration has resource cap.
128. Exploration has stopping rule.
129. Exploration has source/evidence policy.
130. Discovery does not automatically promote canonical fact.
131. Human review request states exact decision.
132. Human review includes alternatives and counterevidence.
133. Human attention queue has priority/fairness policy.
134. Silence is not consent.
135. Approval is scoped and expires as declared.
136. Human review cost is represented without reducing authority.

### K. Audit, replay and status separation
137. Allocation record contains candidate set.
138. Eligibility decisions are retained.
139. Policy and parameters are retained.
140. Resource snapshot is retained.
141. VOC and uncertainty estimates are retained.
142. Actual consumption is retained.
143. Interrupt/restart history is retained.
144. Termination reason is retained.
145. Output and evidence references are retained.
146. Calibration outcome is retained.
147. Replay inputs are sufficient for declared replay class.
148. Nondeterminism is disclosed.
149. Completion does not imply verification.
150. Verification does not imply authorization.
151. Authorization does not imply execution.
152. Execution does not imply goal achievement.
153. Goal achievement requires admissible evidence.
154. No skill promotion occurs through allocation.
155. No canonical algorithm mutation occurs through scheduler.
156. Every active reservation is accounted for.
157. Every terminal computation has a terminal reason.
158. Mandatory tasks cannot silently disappear.
159. CI is not invoked by this plan.
160. Any optimality claim is bounded by model and search assumptions.

## 4. Acceptance criteria

- All 160 scenarios have deterministic fixtures and expected outcomes.
- Hard constraints and eligibility precede heuristic ranking.
- Resource reservations and hierarchical budgets are consistent.
- VOC and performance predictions retain uncertainty and provenance.
- Interruptions and resumes obey explicit contracts.
- Fairness, mandatory reserves and deadlines are auditable.
- Controller overhead and recursion are bounded.
- Resource exhaustion preserves safety/verification obligations.
- Calibration drift changes estimate trust.
- Stop/complete/verify/authorize/execute/achieve remain distinct.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 160 specified |
| Deterministic fixtures | NOT_STARTED |
| Candidate registry integration | NOT_IMPLEMENTED |
| VOC estimator | NOT_IMPLEMENTED |
| Resource reservation/accounting | NOT_IMPLEMENTED |
| Scheduler and fairness controller | NOT_IMPLEMENTED |
| Anytime checkpoint controller | NOT_IMPLEMENTED |
| Calibration/drift monitor | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime execution | NOT AUTHORIZED |
