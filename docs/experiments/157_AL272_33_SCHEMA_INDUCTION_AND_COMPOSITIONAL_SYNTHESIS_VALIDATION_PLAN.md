# EXP-157 — AL-272-33 Schema Induction and Compositional Synthesis Validation Plan

**Parent:** AL-272-33  
**Related:** AL-050, AL-071, AL-073, AL-113, AL-121, AL-272-26–32  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate the complete path from qualified algorithm instances to a bounded schema hypothesis, typed specialization, composition candidate, end-to-end obligations and independently reviewable result.

The plan must test overgeneralization and composition failures, not only successful synthesis examples.

## 2. Required fixture families

- multiple implementations of one abstract operation;
- near-identical algorithms with semantically different preconditions;
- different surface syntax with equivalent typed role graphs;
- repeated examples sharing one derivation/source;
- positive and negative schema instances;
- rare but safety-critical exceptions;
- typed holes with valid/invalid fillings;
- sequential, conditional, parallel, iterative, feedback, pipeline, map/reduce, recovery and human-gate compositions;
- components individually valid but composition-invalid;
- semantic mismatch despite type match;
- resource, termination, interference and exception failures;
- holdout leakage and fixture overfitting;
- counterexample-driven schema refinement;
- schema revision invalidation and historical replay.

## 3. Validation scenarios

### A. Input qualification and cohort integrity
1. Every instance is pinned to exact immutable revision.
2. Missing revision blocks qualification.
3. Evidence status is distinguished from implementation status.
4. Example-only instance cannot support correctness claim.
5. Counterexample-bearing instance is isolated or explicitly modeled.
6. Source/target applicability is retained.
7. Shared author/code/source/data/solver dependencies are recorded.
8. Correlated copies do not count as independent instances.
9. Cohort inclusion criteria are explicit.
10. Cohort exclusion criteria are explicit.
11. Cohort abstraction level is declared.
12. Positive and negative cases are distinguished.
13. Holdout is reserved before induction.
14. Holdout leakage is detected.
15. Cohort selection bias is documented.

### B. Semantic normalization
16. Alpha-renaming preserves binding identity.
17. Type normalization preserves semantic type.
18. Operation decomposition preserves pre/postconditions.
19. Control-flow dependencies are preserved.
20. Data-flow dependencies are preserved.
21. Causal relation direction is preserved.
22. Units/dimensions are retained.
23. Exception branches are retained.
24. Negation and quantifier scope are retained.
25. Modal/conditional force is retained.
26. Resource and termination conditions are retained.
27. Source spans and transformation ledger are preserved.
28. Non-equivalent operations are not merged by name.
29. Uncertainty survives normalization.
30. Failed normalization remains reviewable.

### C. Role alignment and schema induction
31. Equivalent roles with different labels can be aligned.
32. Same labels with different semantic roles are not merged.
33. Ambiguous alignments remain alternatives.
34. Unmatched nodes remain explicit.
35. Unmatched edges remain explicit.
36. Role mapping has typed constraints.
37. Frequency alone does not establish essentiality.
38. Rare safety-critical operation is preserved.
39. Implementation accident is not generalized as required structure.
40. Parameterized variation becomes a typed hole.
41. Unknown role is not silently discarded.
42. Contradictory instances block or restrict schema.
43. Schema retains exact source instance lineage.
44. Schema candidate has immutable revision and hash.
45. Schema scope and generalization boundary are explicit.
46. Schema does not claim universality from finite examples.
47. Schema family does not collapse different applicability envelopes.
48. Negative instances contribute explicit constraints.

### D. Hole and contract inference
49. Every hole has stable identity.
50. Every hole has a semantic type.
51. Every hole has admissible constraints.
52. Invalid hole filling is rejected.
53. Unfilled critical hole blocks executable readiness.
54. Hole defaults are not invented.
55. Preconditions are explicit.
56. Guarantees are explicit or marked unknown.
57. Invariants retain scope and exceptions.
58. Termination claim is distinct from partial correctness.
59. Resource constraints are represented.
60. Side effects and state ownership are represented.
61. Exception behavior is represented.
62. Authority requirements are represented.
63. Contract weakening is detected.
64. Schema contract is linked to evidence.

### E. Composition operators and witnesses
65. Sequential composition checks output/input compatibility.
66. Conditional composition checks guard coverage.
67. Conditional branches preserve mutually exclusive/exhaustive claims only when proved.
68. Parallel independent composition checks shared-state interference.
69. Parallel synchronized composition checks synchronization assumptions.
70. Iterative composition requires invariant obligations.
71. Iterative termination requires ranking/termination evidence.
72. Feedback composition checks polarity/delay/stability assumptions.
73. Pipeline checks buffering and backpressure.
74. Map-over-collection preserves collection semantics.
75. Reduce checks order/associativity/identity where claimed.
76. Recovery path has explicit trigger and safe-state obligations.
77. Human-review gate cannot be bypassed by composition.
78. Abstain operator is preserved in downstream graph.
79. Every edge has exact port identities.
80. Every edge has semantic mapping.
81. Type match alone does not certify edge.
82. Upstream guarantee entails downstream assumption or edge is blocked.
83. Unit conversion is explicit and verified.
84. Data freshness and timing are checked.
85. Unknown/error propagation is checked.
86. Resource and authority compatibility are checked.

### F. Search and synthesis
87. Target task is decomposed into operation identities.
88. Allowed schema set is pinned.
89. Grammar/operator set is pinned.
90. Forbidden operations are enforced.
91. Search graph retains unresolved holes.
92. Constraint propagation is reproducible.
93. Sound pruning is distinguished from heuristic pruning.
94. Heuristic pruning is not proof of no solution.
95. Search timeout yields SEARCH_INCOMPLETE.
96. Finite-space exhaustion states exact grammar and bounds.
97. Alternative candidates remain visible.
98. Candidate ranking exposes criteria and trade-offs.
99. Opaque scalar score cannot override critical constraint.
100. Candidate has immutable component lineage.
101. Candidate has end-to-end target specification.
102. Composition witnesses are complete before verification.

### G. Compositional verification and counterexamples
103. Individual component passes do not imply composition pass.
104. End-to-end postcondition is checked.
105. Composition-boundary invariants are checked.
106. Exception propagation is checked.
107. Shared state interference is checked.
108. Concurrent resource contention is checked.
109. Termination/liveness is checked where claimed.
110. Resource bounds are composed.
111. Counterexample binds exact candidate hash.
112. Counterexample is replayed and confirmed.
113. Counterexample classification distinguishes schema, specialization, composition and harness.
114. Schema refinement creates new immutable revision.
115. Historical counterexamples are replayed.
116. Failed obligation is not deleted to obtain pass.
117. Alternative refinement hypotheses are retained.
118. Refuted schema is not promoted.
119. Regression obligations are linked to AL-272-31.
120. Unconfirmed counterexample is not treated as confirmed failure.

### H. Overfitting and independent challenge
121. Fixture constants are not memorized as logic.
122. Branches keyed to fixture IDs are detected.
123. Data-order dependence is challenged.
124. Training/holdout leakage is challenged.
125. Shared provenance is not called independent evidence.
126. Alternate implementation is used where available.
127. Mutation challenge is recorded.
128. Boundary values are included.
129. Rare exceptions are included.
130. Negative instances are included.
131. Oracle/test coupling is examined.
132. Resource measurement scope is complete.
133. Overly specialized schema is identified.
134. Overly abstract schema that erases correctness conditions is identified.
135. Independent reconstruction records shared assumptions/tools.
136. Complexity/description-length metric is diagnostic, not proof.

### I. Versioning, applicability and governance
137. Schema revisions are immutable.
138. Revision records parent and change rationale.
139. Changed contract invalidates dependent composition where relevant.
140. Changed applicability envelope triggers reassessment.
141. Deprecated schema remains available for historical replay.
142. Approval binds exact schema/component/composition/target hashes.
143. Changed artifact invalidates approval.
144. AL-073 promotion requires authorized owner.
145. Safety-critical use requires domain review.
146. No canonical algorithm mutation occurs automatically.
147. No runtime execution/deployment is authorized by synthesis.
148. Unknown critical condition leads to block/abstain.
149. Human explanation includes rejected alternatives and uncertainty.
150. All expected outcomes are defined before execution.

## 4. Acceptance criteria

- All 150 scenarios have deterministic fixtures and expected outcomes.
- Cohort independence and holdout integrity are auditable.
- Schema roles, holes, constraints and contracts are explicit.
- Every composition edge has a semantic witness.
- Compositional correctness is evaluated end-to-end.
- Search completeness claims are bounded by grammar and resources.
- Counterexamples create new revisions and regression obligations.
- Overfitting and leakage are challenged.
- Applicability and authority remain explicit.
- Canonical ownership is respected.
- No CI is invoked by this plan.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 150 specified |
| Deterministic fixtures | NOT_STARTED |
| Schema induction implementation | NOT_IMPLEMENTED |
| Composition engine | NOT_IMPLEMENTED |
| Contract compatibility checker | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Canonical promotion | NOT AUTHORIZED |
| Runtime deployment | NOT AUTHORIZED |
