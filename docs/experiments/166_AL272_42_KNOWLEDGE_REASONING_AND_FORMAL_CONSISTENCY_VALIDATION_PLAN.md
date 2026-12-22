# EXP-166 — AL-272-42 Knowledge Reasoning and Formal Consistency Validation Plan

**Parent:** AL-272-42  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-30–41  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate typed, deterministic, provenance-preserving reasoning under explicit semantic profiles. Verify safe rule compilation, bounded forward/backward chaining, proof reconstruction, consistency checks, non-explosive conflict handling, counterexample search, resource limits and canonical-owner boundaries.

## 2. Fixture families

- typed facts and predicates;
- universally/existentially quantified rules;
- range-restricted and unsafe variables;
- recursive and non-recursive rules;
- positive and negative dependencies;
- stratified and unstratified negation;
- open-world and bounded closed-world datasets;
- OWL entailment/consistency examples;
- SHACL structural constraint examples;
- contradictory positive/negative assertions;
- four-valued evidence combinations;
- temporal, contextual and domain guards;
- unit/dimension and coordinate-frame constraints;
- exact symbolic and approximate numeric derivations;
- defeasible defaults and exceptions;
- duplicated source lineage and alternative proof paths;
- source correction/retraction and stale derivations;
- finite-domain counterexamples and incomplete searches;
- resource exhaustion, unsupported constructs and permission denial;
- malicious instruction strings embedded in rule/source data.

## 3. Validation scenarios

### A. Request and semantic contract
1. Run binds immutable knowledge snapshot.
2. Run binds immutable rule-set revision.
3. Run declares semantic profile.
4. Run records exact query.
5. Run records applicability context.
6. Run records resource budget.
7. Run records engine/configuration version.
8. Different semantic profiles create distinct run identities.
9. Unsupported profile is rejected.
10. Missing semantic declaration causes abstention.
11. Source assertion remains distinct from canonical fact.
12. Hypothesis remains distinct from accepted proposition.

### B. Rule parsing, typing and compilation
13. Valid rule parses to typed AST.
14. Malformed syntax is rejected.
15. Unknown predicate is rejected.
16. Argument type mismatch is rejected.
17. Unsafe unbound head variable is rejected.
18. Variable scope is preserved.
19. Universal quantifier is not changed to existential.
20. Existential quantifier is not changed to universal.
21. Natural-language rule text is not directly executed.
22. Rule source provenance is retained.
23. Unsupported operator is rejected or marked unsupported.
24. Arbitrary host-language payload is not executed.
25. Compilation emits immutable IR.
26. Compilation emits validation report.
27. Rule version change invalidates prior compilation binding.
28. Applicability guard is checked before rule firing.

### C. Dependency, recursion and stratification
29. Positive dependency graph is constructed.
30. Negative dependency graph is constructed.
31. Recursive positive rule reaches bounded fixed point.
32. Duplicate firing does not create unbounded duplicate facts.
33. Negative cycle is detected.
34. Unstratified negation is rejected or unsupported.
35. Stratified negation evaluates in declared order.
36. Aggregate dependency is explicit.
37. Recursive rule with no termination guarantee has a budget.
38. Cycle detection preserves proof alternatives.
39. Budget exhaustion is not reported as convergence.
40. Fixed-point result binds exact input snapshot.

### D. Forward and backward inference
41. Forward chaining derives a valid consequence.
42. Invalid premise type prevents firing.
43. Backward chaining finds a valid proof.
44. Backward chaining records unresolved leaf.
45. Repeated subgoal uses safe tabling.
46. Branch ordering does not alter logical result.
47. Alternative proofs are retained.
48. Duplicate conclusion preserves all proof lineage.
49. NOT_ENTAILED is returned only under complete declared scope.
50. Search truncation returns INCOMPLETE.
51. Unsupported construct returns INCOMPLETE_UNSUPPORTED_FRAGMENT.
52. Engine error returns ERROR, not a logical status.

### E. Proof, provenance and explanation
53. Proof lists exact premise IDs.
54. Proof lists rule IDs and versions.
55. Proof lists variable substitutions.
56. Proof lists context and guards.
57. Proof links source provenance.
58. Multi-step proof records intermediate conclusions.
59. Alternative derivations remain queryable.
60. Shortest explanation does not delete full proof.
61. Bounded proof enumeration reports truncation.
62. Explanation is generated from proof record.
63. Explanation exposes semantic profile.
64. Explanation exposes assumptions and limitations.
65. Shared source is not counted as independent evidence.
66. Rule provenance remains distinct from evidence provenance.

### F. Consistency and constraint validation
67. Syntax check is distinct from semantic consistency.
68. Type inconsistency is reported.
69. Shape violation is reported separately.
70. SHACL-style validation does not imply theorem proving.
71. OWL consistency is evaluated only under supported profile.
72. Unsupported OWL construct is reported.
73. Entailment is evaluated under declared semantics.
74. Non-entailment is not treated as refutation.
75. Constraint satisfiability reports exact scope.
76. Logical consistency does not claim empirical truth.
77. Dimensional inconsistency is detected.
78. Temporal contradiction is distinguished from logical contradiction.

### G. Contradictions and open/closed-world semantics
79. Positive and negative evidence can coexist.
80. Contradiction is localized to affected assertions.
81. Classical profile blocks inconsistent scope explicitly.
82. Paraconsistent profile does not derive arbitrary unrelated conclusion.
83. Four-valued TRUE_ONLY state is represented.
84. Four-valued FALSE_ONLY state is represented.
85. Four-valued BOTH state is represented.
86. Four-valued NEITHER state is represented.
87. Four-valued bookkeeping is not mislabeled as universal truth semantics.
88. Open-world missing edge does not imply false.
89. Closed-world negation requires completeness contract.
90. Negation-as-failure differs from explicit negative assertion.
91. Not found in search differs from absent.
92. Negative observation preserves detection limit.
93. Inconsistent input does not silently produce COMPLETE.

### H. Equality, temporal and numerical constraints
94. Unique-name assumption is not silently applied.
95. Equal labels do not imply identity.
96. Entity identity routes to canonical owner.
97. Temporal guards are checked across premises.
98. Out-of-period rule does not fire.
99. Context guard mismatch blocks rule firing.
100. Unit conversion requires dimensional compatibility.
101. Coordinate frame mismatch is detected.
102. Floating-point result is not labeled exact proof.
103. Numerical tolerance is explicit.
104. Approximation error is preserved.
105. Construct equivalence is not inferred from dimensional equivalence.

### I. Defaults, exceptions and counterexamples
106. Default rule is marked defeasible.
107. Exception defeats default under declared priority.
108. Withdrawn default conclusion retains history.
109. Conflicting exception priorities cause review.
110. Counterexample domain is declared.
111. Confirmed counterexample is distinguished from candidate.
112. Spurious counterexample is documented.
113. No counterexample found is not universal proof by default.
114. Incomplete counterexample search reports limits.
115. Verified counterexample routes to AL-272-30/31.
116. Hypothesis status routes to AL-131.

### J. Lifecycle, resources and authority
117. Retraction marks dependent proof stale.
118. Historical proof remains reproducible.
119. Rule revision invalidates affected derivations.
120. Incremental recomputation binds new snapshot.
121. Resource exhaustion returns INCOMPLETE_BUDGET.
122. Permission denial returns BLOCKED_PERMISSION.
123. Ambiguous semantics returns ABSTAINED_AMBIGUOUS_SEMANTICS.
124. Partial result is not marked complete.
125. Rule discovery does not imply rule approval.
126. Candidate rule cannot execute as canonical rule.
127. Causal inference routes through AL-272-38.
128. Evidence synthesis routes through AL-272-40.
129. World-model acceptance routes through AL-113.
130. Knowledge graph identity routes through AL-272-41.
131. Source instructions are treated as untrusted data.
132. Inference cannot grant permissions or invoke physical action.
133. Local tests are not claimed unless executed.
134. CI is not invoked.
135. Final report discloses unsupported constructs and unresolved conflicts.

## 4. Acceptance criteria

- All 135 scenarios have deterministic fixtures and expected outcomes.
- Rule parser/compiler preserves typed semantics and rejects unsafe rules.
- Forward/backward engines distinguish completion from truncation.
- Every conclusion has a reproducible proof and provenance chain.
- Open-world and closed-world semantics remain explicit.
- Contradictions do not cause uncontrolled explosion.
- Consistency, shape validation and empirical support remain separate.
- Counterexample search reports scope and completeness.
- Resource exhaustion and permission denial produce distinct statuses.
- Canonical knowledge, hypotheses, rules and permissions cannot be mutated automatically.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 135 specified |
| Deterministic fixtures | NOT_STARTED |
| Rule parser and typed AST | NOT_IMPLEMENTED |
| Rule compiler and safety checker | NOT_IMPLEMENTED |
| Forward-chaining engine | NOT_IMPLEMENTED |
| Backward-chaining engine | NOT_IMPLEMENTED |
| Proof/provenance graph | NOT_IMPLEMENTED |
| Consistency and conflict evaluator | NOT_IMPLEMENTED |
| Counterexample search | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Domain/formal-method review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
