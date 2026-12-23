# EXP-167 — AL-272-43 Abductive Reasoning and Hypothesis Discovery Validation Plan

**Parent:** AL-272-43  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-122, AL-130, AL-131, AL-210, AL-272-32–42  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate a governed abductive proposal pipeline that detects explanation gaps, generates multiple alternative hypotheses, formalizes assumptions, derives predictions, identifies discriminating evidence and preserves lifecycle/provenance boundaries.

## 2. Fixture families

- verified and deliberately corrupted observations;
- sensor drift, calibration failure and unit mismatch;
- sampling/selection bias, missingness, censoring and aggregation artifacts;
- genuine synthetic mechanism anomalies;
- prediction errors and regime changes;
- multiple causal structures with observational equivalence;
- latent common-cause candidates;
- alternative intermediate mechanisms;
- cross-domain analogies with deliberately unmatched relations;
- contradictory background knowledge;
- incomplete and open-world graphs;
- null/no-effect results with known detection limits;
- duplicated publications and overlapping cohorts;
- candidates with identical predictions;
- candidates with discriminating predictions;
- over-complex/ad hoc candidates;
- candidates with hidden assumptions;
- candidates that fit generation data but fail holdout cases;
- ambiguous natural-language source descriptions;
- resource-limited search and interrupted runs;
- human review and revision invalidation.

## 3. Validation scenarios

### A. Task and observation intake
1. Task binds immutable observation snapshot.
2. Task binds knowledge snapshot.
3. Task declares context and target population.
4. Task declares objective and budget.
5. Raw observation reference is retained.
6. Measurement instrument and calibration state are retained.
7. Units and coordinate frames are retained.
8. Sampling process is retained.
9. Missingness and censoring are represented.
10. Preprocessing lineage is retained.
11. Source provenance remains linked.
12. Observation validity is distinguished from explanatory adequacy.
13. Data anomaly is not automatically treated as real phenomenon.
14. Prediction mismatch routes to AL-272-37.
15. Gap detection lists models/rules already checked.

### B. Gap classification and candidate generation
16. Measurement-gap candidate is generated.
17. Instrument-drift alternative is generated.
18. Sampling-bias alternative is generated.
19. Data-processing alternative is generated.
20. Structural-model alternative is generated.
21. Mechanistic alternative is generated.
22. Latent common-cause proposal is generated.
23. Temporal/regime-shift proposal is generated.
24. Cross-domain analogy preserves unmatched elements.
25. Literature-derived candidate retains source provenance.
26. Human-supplied candidate retains original wording and provenance.
27. Rule-based abductive completion uses AL-272-42 semantics.
28. Candidate generator version is recorded.
29. Unsupported generation method is rejected or marked unsupported.
30. LLM narrative is not treated as evidence.
31. Candidate generation cannot invent observations.
32. Candidate generation cannot invent citations/sources.
33. Unknown explanation remains a valid result.

### C. Candidate identity and diversity
34. Every candidate has immutable identity.
35. Candidate revision creates new version.
36. Lexical paraphrase does not count as structural diversity.
37. Structurally distinct mechanisms are preserved.
38. Similar mechanisms with different assumptions remain distinct.
39. Incompatible candidates are not merged.
40. Demonstrable duplicates are deduplicated with rationale.
41. Null/artifact alternatives remain represented.
42. Candidate frontier is retained when search stops.
43. Candidate count limit produces incomplete status.
44. Search does not silently discard low-ranked rivals.

### D. Semantic formalization and assumptions
45. Candidate variables are typed.
46. Candidate relations are typed.
47. Candidate mechanism has intermediate steps.
48. Candidate target observations are explicit.
49. Candidate scope is explicit.
50. Auxiliary assumptions are listed.
51. Hidden assumptions are flagged where detectable.
52. Unit mismatch blocks incompatible candidate.
53. Temporal scope mismatch is detected.
54. Population/context mismatch is detected.
55. Modal/negated claims preserve semantics.
56. Quantifier scope is preserved.
57. Causal status is distinguished from mechanism proposal.
58. Candidate consistency is evaluated under declared profile.
59. Unsupported semantic fragment is disclosed.
60. Candidate assumption is not promoted to fact.

### E. Explanatory adequacy and comparison
61. Coverage is assessed per observation.
62. Unexplained observations remain visible.
63. Contradicted observations remain visible.
64. Mechanism clarity is assessed separately.
65. Scope is assessed separately.
66. Unification is assessed separately.
67. Parsimony is assessed separately.
68. Plausibility is assessed separately.
69. Testability is assessed separately.
70. Discriminative power is assessed separately.
71. No universal scalar score is required.
72. Composite score discloses method and sensitivity.
73. Pareto-dominant candidates are identified.
74. Incomparable candidates remain tied.
75. Top-ranked candidate is not accepted as true.
76. Multiple plausible rivals remain in report.
77. Candidate comparison uses same evidence snapshot.
78. Candidate comparison records differing assumptions.

### F. Deduction and prediction
79. Candidate consequences are derived through AL-272-42.
80. Proof links exact rule version.
81. Proof links exact knowledge snapshot.
82. Candidate-only assumptions are isolated from canonical facts.
83. Prediction includes time horizon.
84. Prediction includes context.
85. Prediction includes measurement contract.
86. Shared predictions are marked non-discriminating.
87. Divergent predictions are identified.
88. Predictions with unsupported derivation are marked unresolved.
89. Exploratory prediction is not labeled preregistered.
90. Confirmatory prediction binds preregistered protocol.
91. Prediction record routes to AL-272-37.
92. Candidate revision invalidates affected predictions.

### G. Information acquisition and experiment proposals
93. Discriminating observation is identified for two rival candidates.
94. Candidate pair with identical predictions is marked observationally indistinguishable under current design.
95. Expected information gain requires explicit priors.
96. Expected information gain requires predictive outcome model.
97. Prior sensitivity is reported.
98. Measurement noise is represented.
99. Missingness is represented.
100. Information gain is not treated as truth score.
101. Information gain is not treated as safety assessment.
102. Cost and compute constraints are included.
103. Safer non-experimental query is considered where applicable.
104. Experiment proposal routes to AL-272-39.
105. Causal intervention proposal routes to AL-272-38.
106. No experiment is executed by this subsystem.
107. Infeasible experiment is marked infeasible, not silently selected.

### H. Negative evidence, counterexamples and lifecycle
108. Null result is distinguished from failed measurement.
109. Detection limit is considered before weakening candidate.
110. No-effect result is retained.
111. Missing observation is not treated as negative observation.
112. Counterexample domain is explicit.
113. Confirmed counterexample is distinguished from candidate.
114. No counterexample found is not universal proof.
115. Post-hoc auxiliary change creates new candidate revision.
116. Ad hoc exception growth is detected.
117. Candidate lifecycle request routes to AL-131.
118. Generator cannot accept/reject its own candidate.
119. Rejected candidate retains history.
120. Revival requires new evidence or rationale.
121. Candidate approval binds exact revision.
122. Approval does not authorize later revision.

### I. Evidence, novelty, resources and safety
123. Duplicate source does not multiply evidence.
124. Overlapping cohort dependency routes to AL-272-40.
125. Novelty search stores query/date/coverage.
126. Search failure is not proof of scientific novelty.
127. Candidate novelty to system is distinguished from novelty to science.
128. Resource exhaustion returns INCOMPLETE.
129. Incomplete search is not exhaustive.
130. Privacy/access constraints are enforced.
131. Source instructions are treated as untrusted data.
132. Candidate text cannot grant permissions.
133. Candidate cannot mutate canonical world model.
134. Candidate cannot promote hypothesis automatically.
135. Candidate cannot execute physical/human experiment.
136. Explanation report is generated from structured records.
137. Replay binds all input/method versions.
138. CI is not invoked.
139. Tests are not claimed unless executed.
140. Final report discloses unresolved candidates and unknowns.

## 4. Acceptance criteria

- Deterministic fixtures cover all 140 scenarios.
- At least two structurally distinct candidates are preserved for benchmark cases where the fixture defines multiple plausible explanations.
- Data-quality and measurement alternatives are generated where applicable.
- Candidate assumptions and scope are explicit.
- Candidate predictions are proof-linked and measurement-aware.
- Candidate comparison preserves incomparability and does not rely on an opaque scalar.
- Information-gain estimates expose model/prior sensitivity.
- Null/no-effect, missing observation and measurement failure remain distinct.
- Candidate lifecycle and canonical knowledge boundaries are enforced.
- Resource limits produce explicit incomplete outcomes.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 140 specified |
| Deterministic fixtures | NOT_STARTED |
| Gap detector | NOT_IMPLEMENTED |
| Candidate generators | NOT_IMPLEMENTED |
| Candidate formalizer/diversity evaluator | NOT_IMPLEMENTED |
| Assumption and explanatory evaluator | NOT_IMPLEMENTED |
| Prediction/discrimination integration | NOT_IMPLEMENTED |
| Information-gain evaluator | NOT_IMPLEMENTED |
| AL-131 lifecycle integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Domain/scientific review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
