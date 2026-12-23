# EXP-158 — AL-272-34 Recursive Decomposition and Goal-Directed Planning Validation Plan

**Parent:** AL-272-34  
**Related:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-164, AL-272-27–33  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate goal intake, recursive decomposition, AND/OR task networks, partial ordering, state/causal constraints, capability-gap routing, plan alternatives, verification, monitoring and selective replanning. Validation must distinguish a well-formed plan from a feasible plan, an authorized plan and an executed/achieved goal.

## 2. Fixture families

- clear, ambiguous, conflicting and underspecified goals;
- goal scope/non-goal and optional subgoal boundaries;
- observed, inferred, assumed, unknown, stale and contradictory state;
- compound and primitive tasks;
- applicable and inapplicable decomposition methods;
- AND/OR networks and partial-order constraints;
- shared subproblems and duplicate-looking non-equivalent tasks;
- causal support threats and state-changing side effects;
- missing skills, algorithms, resources, permissions and evidence;
- cycles, recursive expansion and no-progress refinements;
- alternative plans with different risk/resource/reversibility profiles;
- plan verification failures and bounded search exhaustion;
- state drift, failed effects and selective replanning;
- changed goals, approval invalidation and achievement evidence.

## 3. Validation scenarios

### A. Goal intake and semantic integrity
1. Original goal source and span are preserved.
2. Goal author/authority is captured.
3. Goal revision is immutable.
4. Desired outcome is represented as explicit acceptance predicates.
5. Scope is explicit.
6. Non-goals are explicit.
7. Optional improvement is not treated as required.
8. Ambiguous critical term triggers clarification.
9. Noncritical missing parameter remains explicitly unresolved.
10. Conflicting goal predicates trigger conflict review.
11. User revision creates a new goal revision.
12. Knowledge goal is not silently converted into action goal.
13. Optimization goal retains multiple constraints.
14. Negative goal retains avoidance semantics.
15. Hidden planner-generated objective is rejected.
16. Goal type classification is auditable.
17. Goal readiness state is bounded by missing information.
18. Material scope expansion requires approval.

### B. State and belief snapshot
19. Direct observation is distinguished from inference.
20. Assumption is distinguished from observed fact.
21. Unknown is not treated as false.
22. Stale observation fails freshness-sensitive precondition.
23. Conflicting observations remain visible.
24. Observation source and timestamp are preserved.
25. Validity interval is checked.
26. Inferred state retains derivation lineage.
27. State snapshot is pinned to plan revision.
28. New observation does not silently rewrite historical snapshot.

### C. Decomposition and task semantics
29. Abstract task is not treated as primitive action.
30. Primitive task requires operation binding or explicit unknown.
31. Method applicability conditions are checked.
32. Inapplicable method cannot refine task.
33. Parent task identity remains in lineage after refinement.
34. Child tasks inherit necessary constraints.
35. AND decomposition requires every required child.
36. OR decomposition preserves alternatives.
37. Empty decomposition is rejected unless explicitly valid.
38. Shared subproblem identity is reused only when semantics match.
39. Context-dependent duplicate task gets separate identity.
40. Every child has a parent link.
41. Decomposition preserves parent acceptance conditions.
42. Optional subtask is labeled optional.
43. A missing method creates a gap, not invented action.
44. Knowledge task is distinct from execution task.
45. Human-review task cannot be silently converted to automated task.
46. Abstention task remains explicit in plan.

### D. Partial order and dependency semantics
47. Necessary precedence is represented.
48. Independent tasks are not unnecessarily serialized.
49. Precedence cycle is detected.
50. Iterative cycle has explicit loop semantics.
51. Before-condition is enforced.
52. Between-condition is enforced.
53. Mutual exclusion is enforced.
54. Resource exclusion is enforced.
55. Human approval-before constraint is enforced.
56. Causal dependency is distinguished from temporal order.
57. Shared dependency is not duplicated as separate fact.
58. Partial-order linearization satisfies all constraints.
59. Alternative valid linearizations remain possible where allowed.
60. Ordering inherited through refinement is preserved.

### E. Preconditions, effects and threats
61. Primitive preconditions are checked against state snapshot.
62. Negative precondition is not lost.
63. Positive and negative effects are distinguished.
64. Side effect is represented.
65. State read/write sets are represented.
66. Causal support link is explicit.
67. Intervening task that invalidates support is detected.
68. Protection ordering is introduced only with justification.
69. Re-observation can resolve uncertain state.
70. Predicted effect is not recorded as observed fact.
71. Effect confirmation task is generated when required.
72. Compensation/recovery semantics are explicit.
73. Idempotency is checked before retry.
74. Retry budget is enforced.

### F. Capability gaps and recursion control
75. Missing fact is classified as knowledge gap.
76. Missing algorithm is classified separately.
77. Missing skill is classified separately.
78. Missing resource is classified separately.
79. Missing permission is classified separately.
80. Missing observation is classified separately.
81. Missing domain model is classified separately.
82. Gap routes to AL-272-27 coverage.
83. Acquisition plan routes to AL-272-28.
84. Candidate schema synthesis routes to AL-272-33 where appropriate.
85. Transfer candidate routes through AL-272-32.
86. Acquisition does not imply skill promotion.
87. No suitable method preserves blocked task.
88. Recursion depth limit produces PLAN_INCOMPLETE.
89. Repeated state/subproblem is detected.
90. No-progress decomposition is detected.
91. Expansion budget is enforced.
92. Search timeout is not reported as infeasibility.
93. Alternative path not requiring blocked skill is preserved.
94. Critical gap triggers abstention or human review.

### G. Plan alternatives and evaluation
95. Distinct methods produce distinct plan candidates.
96. Alternatives preserve different assumptions.
97. Resource requirements are separately reported.
98. Risk is separately reported.
99. Reversibility is separately reported.
100. Evidence strength is separately reported.
101. Uncertainty is separately reported.
102. Observability is separately reported.
103. Hard authority constraints cannot be traded away.
104. Hard safety constraints cannot be traded away.
105. Opaque scalar ranking is not authoritative.
106. User priority is not replaced by inferred preference.
107. Trade-offs are explained.
108. Candidate plan has immutable identity and hash.
109. Plan links to exact schema/skill/operation revisions.
110. Search completeness is bounded by model and search limits.

### H. Plan verification and result classification
111. Every required goal has acceptance predicate.
112. Every abstract task is refined or disclosed unresolved.
113. Every primitive action has applicable preconditions.
114. Ordering graph is consistent.
115. Causal links are protected.
116. Resource bounds are checked.
117. Exception paths are covered.
118. Termination/loop conditions are explicit.
119. End-to-end goal reachability is checked.
120. Structural well-formedness is not labeled execution feasibility.
121. Verification is not labeled authorization.
122. Authorization is not labeled execution.
123. Verification failure retains counterexample.
124. Unknown proof obligation produces conditional/unknown status.
125. Infeasibility claim identifies model/search bounds.

### I. Monitoring, replanning and goal reconsideration
126. Expected state is compared with new observation.
127. Failed expected effect triggers review/replanning.
128. Stale upcoming precondition triggers revalidation.
129. New evidence invalidates affected assumptions.
130. Only affected plan region is regenerated when safe.
131. Unaffected subplan is retained only if assumptions remain valid.
132. Replan creates new immutable plan revision.
133. Old plan and failure history remain accessible.
134. Changed plan hash invalidates bound approval.
135. Risk/authority change triggers renewed gate.
136. Goal achievement by unexpected route is evaluated against same predicates.
137. Goal no longer relevant is proposed, not silently deleted.
138. Goal priority conflict is sent for decision.
139. Explicit user goal revision supersedes prior revision with lineage.
140. Replanning does not authorize execution.

### J. Governance, explanation and achievement
141. Plan explanation matches actual plan graph.
142. Selected method rationale is traceable.
143. Rejected alternatives are retained.
144. Unknown assumptions are disclosed.
145. Human approval binds exact scope and artifacts.
146. Approval cannot be reused after material artifact change.
147. No permission change occurs through planning.
148. No physical/production action is executed by planner.
149. Goal achievement requires admissible evidence.
150. Partial achievement is not labeled complete.
151. Unverified achievement remains unknown.
152. Independent reconstruction records shared assumptions.
153. High-risk plan is routed to domain review.
154. No canonical algorithm/skill mutation occurs automatically.
155. Abstention is accepted as valid outcome.
156. All statuses distinguish plan proposal, verified plan, authorization, execution and achieved result.

## 4. Acceptance criteria

- All 156 scenarios have deterministic fixtures and expected outcomes.
- Goal interpretation and subgoal lineage are reconstructible.
- Partial-order/AND-OR semantics are preserved.
- State freshness, preconditions and causal threats are checked.
- Missing capabilities route to canonical processes.
- Recursion and search limits are explicit.
- Alternatives and multidimensional trade-offs remain visible.
- Replanning preserves immutable history and approval integrity.
- Goal achievement requires admissible evidence.
- No execution or permission change is implied.
- CI is not invoked by this plan.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 156 specified |
| Deterministic fixtures | NOT_STARTED |
| Goal parser / semantic intake | NOT_IMPLEMENTED |
| Task-network planner | NOT_IMPLEMENTED |
| Decomposition-method evaluator | NOT_IMPLEMENTED |
| Partial-order constraint engine | NOT_IMPLEMENTED |
| Replanning engine | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime execution | NOT AUTHORIZED |
