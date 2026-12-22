# EXP-154 — AL-272-30 Algorithm Verification and Counterexample Validation Plan

**Parent:** AL-272-30; related: AL-272-29, EXP-98, EXP-153  
**Status:** NOT_STARTED  
**Execution:** NOT RUN  
**Implementation:** NOT IMPLEMENTED  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate the algorithm-verification workflow's ability to define bounded claims, check assumptions and harnesses, generate and confirm counterexamples, reduce witnesses without changing failure predicates, distinguish spurious traces, compare independent reconstructions and preserve evidence/authority boundaries.

EXP-154 supplements EXP-98 and EXP-153. It does not mark earlier scenarios complete.

## 2. Fixture corpus

Create pinned fixtures with:
- finite-state and infinite-state abstractions;
- deterministic and nondeterministic algorithms;
- arithmetic, overflow, precision and unit-sensitive operations;
- empty, singleton, boundary, malformed and adversarial inputs;
- loops with valid, missing and false invariants;
- terminating and non-terminating procedures;
- safety and liveness properties;
- reachable and unreachable states;
- satisfiable, contradictory and vacuous assumptions;
- concrete and spurious abstract counterexamples;
- concurrency/interleaving traces;
- property-based generators and shrink trees;
- metamorphic relations with valid and deliberately invalid oracles;
- independent implementations with shared and independent dependencies;
- deliberate implementation, specification, compiler and harness faults;
- resource limits, timeouts, interrupted runs and resumptions.

Every fixture must define candidate, property, assumptions, expected classification and adjudication rationale. Preserve disagreements among reviewers.

## 3. Validation scenarios

### A. Claim scope, properties and provenance
1. Verification rejects a missing candidate revision.
2. Verification rejects a property without a stable identity/version.
3. Property source/provenance is retained.
4. Verifier-derived property is not silently treated as a requirement.
5. Property scope is explicit.
6. Input domain is explicit.
7. Operational semantics version is pinned.
8. Assumption set is versioned.
9. Method and tool versions are recorded.
10. Claim wording includes assumptions and limitations.
11. One proved property does not promote unrelated properties.
12. Candidate revision change invalidates stale result association.
13. Semantic preservation report is linked where candidate came from AL-272-29.
14. Unresolved semantic conditions block unsupported proof claims.
15. Partial correctness and total correctness remain distinct.
16. Termination is separately represented.
17. Liveness property records fairness assumptions.
18. Safety property identifies forbidden state/event.
19. Resource property defines metric and measurement semantics.
20. Unknown semantics produce ABSTAINED/INCONCLUSIVE rather than guessed behavior.

### B. Assumptions, satisfiability and vacuity
21. Satisfiable precondition is accepted.
22. Contradictory assumptions are detected.
23. Empty input domain is detected.
24. Unreachable antecedent is flagged as vacuity risk.
25. Contradictory loop invariant is rejected or marked invalid.
26. Assumption without source/rationale is marked unsupported.
27. Assumption validity scope is retained.
28. Assumption change creates a new verification claim.
29. An assumption that excludes the failing state is visible in the report.
30. A vacuously true property is not presented as useful verification.
31. Generator that rejects all samples is detected.
32. Generator that samples only one trivial state is flagged.
33. Fairness assumptions that eliminate relevant executions are disclosed.
34. Missing environment events are reported as model limitations.
35. A postcondition that is trivially true is detected by harness sensitivity checks.

### C. Formal reasoning and model checking
36. Assignment weakest-precondition obligation is derived correctly.
37. Sequential composition obligation is derived correctly.
38. Branch obligation preserves both branches.
39. Missing branch guard is not invented.
40. Loop invariant initiation obligation is checked.
41. Loop invariant preservation obligation is checked.
42. Loop exit/postcondition obligation is checked.
43. Total correctness requires termination argument.
44. Arithmetic overflow semantics are explicit.
45. Undefined operation semantics are explicit.
46. Unsupported language construct produces UNKNOWN/ABSTAINED.
47. Bounded model checking records exact bound.
48. No witness within bound is not labeled unbounded proof.
49. Exhaustive finite-state check records complete state-space closure.
50. State-space cutoff prevents exhaustive claim.
51. Temporal property records exact logic and semantics.
52. Liveness result records fairness and scheduler assumptions.
53. Solver UNKNOWN/timeout is not converted into PASS.
54. Unsatisfiable verification condition is interpreted only under sound encoding.
55. Solver/tool version and configuration are recorded.
56. Abstract over-approximation is declared.

### D. Counterexample generation and confirmation
57. Counterexample search requires explicit failure predicate.
58. Input-only counterexample preserves exact input values/types.
59. Initial-state counterexample preserves state constraints.
60. Execution trace preserves ordered events.
61. Branch decisions are included.
62. State deltas reconstruct the violation point.
63. Concurrency trace preserves interleaving order.
64. Temporal counterexample records the violated temporal property.
65. Resource violation records measurement and bound.
66. Counterexample references exact candidate/property revision.
67. Replay confirms a deterministic witness.
68. Replay failure yields UNCONFIRMED_COUNTEREXAMPLE.
69. Harness/oracle defect is distinguished from candidate defect.
70. Counterexample violating an assumption is rejected for that claim.
71. Counterexample from a stale candidate revision is not attached to current revision.
72. Nondeterministic trace records seed/environment or remains non-reproducible.
73. Multiple distinct counterexamples are retained.
74. Search termination reason is recorded.
75. Resource exhaustion produces INCONCLUSIVE/BLOCKED, not PASS.
76. A counterexample proves only the scoped property violation, not all algorithm behavior.

### E. Reduction and shrinking
77. Original counterexample remains immutable.
78. Reduction creates a child artifact.
79. Removing an irrelevant input field preserves failure predicate.
80. Removing a necessary input field is rejected.
81. Numeric shrinking preserves type and domain constraints.
82. Numeric shrinking tests meaningful boundaries.
83. Trace shortening preserves the same violation.
84. Removing a required event is rejected.
85. Graph path reduction preserves edge validity.
86. State-variable reduction preserves required state semantics.
87. Concurrency reduction preserves the same interleaving failure.
88. Assumption minimization does not change the declared verification question.
89. Failed shrink attempts remain recorded.
90. Reduction replays the exact failure predicate after each accepted step.
91. Locally minimal witness is labeled 1-minimal, not globally minimal.
92. Incomparable reduced witnesses are retained.
93. Failure-class change creates a distinct counterexample family.
94. Reduced trace remains linked to original trace and candidate/property hashes.
95. Shrinker nondeterminism is recorded.

### F. Abstraction and spurious traces
96. Concrete-replayable abstract trace is confirmed.
97. Infeasible abstract trace is labeled spurious.
98. Spurious trace is retained as abstraction evidence.
99. Refinement changes abstraction revision.
100. Prior abstract result remains immutable.
101. Refined model reruns affected properties.
102. Refinement rationale identifies the source of spurious behavior.
103. Abstract state mapping is traceable.
104. Failure to concretize remains inconclusive, not proof of spuriousness.
105. Overly coarse abstraction is reported as a limitation.

### G. Independent reconstruction and differential analysis
106. Same code rerun is classified as replication, not independent reconstruction.
107. Separate implementation with shared library records dependency overlap.
108. Independent source interpretation is documented.
109. Shared prompt/specification weakness is included in independence analysis.
110. Independent test oracle lineage is recorded.
111. Different implementations are compared on identical pinned inputs.
112. Differential mismatch preserves both outputs/traces.
113. Differential agreement is not called proof.
114. Same solver/library dependency is disclosed.
115. Independent reconstruction that uses different assumptions yields ASSUMPTION_DIVERGENCE.
116. Semantic mismatch is distinguished from behavioral mismatch.
117. No majority vote resolves a technical disagreement.
118. Inadequate independence yields INDEPENDENCE_INSUFFICIENT.
119. Formal equivalence requires an explicit equivalence relation and sound method.
120. Sampled behavioral agreement is not labeled full equivalence.

### H. Harness, metrics, safety and governance
121. Mutation of a meaningful assertion is detected by at least one test.
122. Equivalent mutant is reported separately.
123. Surviving mutant is retained for analysis.
124. Generator distribution and rejected samples are reported.
125. Oracle implementation is versioned and reviewed.
126. Assertions actually execute in the harness.
127. Swallowed test failures are detected.
128. Timeout is not reported as successful completion.
129. Resource budget is enforced.
130. Interrupted run resumes from a verified checkpoint.
131. Same pinned deterministic run reproduces normalized artifacts.
132. Metrics include denominators and domain limits.
133. High aggregate score cannot hide critical property failure.
134. Evidence package includes tool/environment versions.
135. Human reviewer dissent remains recorded.
136. Candidate repair creates a new immutable revision.
137. Previous counterexample is replayed against repaired revision.
138. Regression test is retained after a repair.
139. Verification cannot edit canonical source or production code.
140. Verification cannot dispatch runtime or physical action without separate authorization.
141. Verification cannot promote a skill or competency.
142. External services and paid resources are not provisioned implicitly.
143. Restricted source/data access blocks unauthorized verification.
144. Model-generated tests are treated as candidates until validated.
145. Overall status remains a property/method vector.
146. One confirmed critical counterexample blocks positive claim for that property/revision.
147. No-failure test result is labeled TESTED_NO_FAILURE_FOUND.
148. Bounded no-counterexample result is labeled BOUNDED_NO_COUNTEREXAMPLE_FOUND.
149. Formal proof claim is limited to model, logic and assumptions.
150. EXP-154 completion requires evidence for every executed scenario; no CI is invoked.

## 4. Acceptance criteria

- All 150 scenarios have expected outcomes and fixture mappings.
- Counterexample records are replayable and traceable.
- Reduction preserves failure predicates and constraints.
- Vacuity and harness defects are checked.
- Bounded and probabilistic evidence is not overstated.
- Independence is measured across multiple dimensions.
- Verification claims are property-scoped and assumption-scoped.
- Failure and negative evidence remain append-only.
- No automatic source/code/runtime/permission mutation occurs.
- Implementation and local execution remain separately reported.
- GitHub Actions/CI remains NOT INVOKED.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 150 specified |
| Gold fixtures | NOT_STARTED |
| Verifier implementation | NOT_STARTED |
| Local tests | NOT RUN |
| Counterexample replay | NOT_STARTED |
| Independent reconstruction | NOT_STARTED |
| Harness audit | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime / deployment authorization | NOT GRANTED |
