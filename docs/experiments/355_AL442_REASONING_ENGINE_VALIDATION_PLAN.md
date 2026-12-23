# EXP-355 — AL-442 Reasoning Engine Validation Plan

**Catalogue:** 96 scenarios, eight groups × 12. **Initial status:** all NOT_STARTED. Scenario design is not test execution.

Each run records scenario ID, fixture IDs/hashes, cognitive identity, context, proposition identities, premise admission statuses, source/rule versions, inference mode, substitutions, derivation graph, side conditions, checker, counterexamples, defeaters, uncertainty, resource limits, expected/actual result, verdict and reviewer. Unknown inputs remain UNKNOWN. No CI is required.

## Group A — Proposition grounding and premise admission (T355-001–012)
1. T355-001 Same wording with different context is not silently same proposition.
2. T355-002 Semantically identical proposition preserves canonical identity.
3. T355-003 Type-incompatible predicate arguments are rejected.
4. T355-004 Unit mismatch blocks rule application.
5. T355-005 Temporal scopes are preserved.
6. T355-006 Quantifier scope is preserved.
7. T355-007 Negation polarity is not dropped.
8. T355-008 Ambiguous source meaning blocks or branches inference.
9. T355-009 Assumption is not admitted as observed fact.
10. T355-010 Derived premise retains derivation ancestry.
11. T355-011 Disputed premise remains visibly disputed.
12. T355-012 Premise admission records source and validity scope.

## Group B — Rule semantics and deduction (T355-013–024)
13. T355-013 Rule missing owner/version is not executable.
14. T355-014 Strict rule applies only under declared semantics.
15. T355-015 Invalid substitution is rejected.
16. T355-016 Side-condition failure blocks inference.
17. T355-017 Valid modus ponens-style step records exact premises.
18. T355-018 Multi-step chain preserves all intermediate nodes.
19. T355-019 Unification respects typed variable constraints.
20. T355-020 Occurs-check prevents invalid recursive binding.
21. T355-021 Quantifier transformation requires licensed rule.
22. T355-022 Deductive proof does not assert premise truth.
23. T355-023 Independent checker verifies claimed proof certificate.
24. T355-024 Failed bounded proof search returns INCOMPLETE, not REFUTED.

## Group C — Induction and generalization (T355-025–036)
25. T355-025 Finite examples do not prove universal claim.
26. T355-026 Sample selection assumptions are recorded.
27. T355-027 Counterexample in scope challenges general rule.
28. T355-028 Out-of-scope case is not misclassified as counterexample.
29. T355-029 Distribution shift weakens transfer of inductive support.
30. T355-030 Missing cases remain unknown, not negative.
31. T355-031 Generalization scope is explicit.
32. T355-032 Category promotion routes to AL-437/179.
33. T355-033 Correlated observations are not treated as independent samples.
34. T355-034 Alternative inductive explanations remain available.
35. T355-035 Inductive conclusion remains non-deductive.
36. T355-036 Failure to find counterexample is not proof.

## Group D — Abduction, analogy and causal boundaries (T355-037–048)
37. T355-037 Abduction returns multiple candidate explanations where warranted.
38. T355-038 Explanatory fit does not equal empirical confirmation.
39. T355-039 Minimal explanation is not automatically true.
40. T355-040 Candidate explanation preserves assumptions.
41. T355-041 Candidate causal explanation is not causal proof.
42. T355-042 Empirical hypothesis test routes to AL-429.
43. T355-043 Analogy requires source-target mapping.
44. T355-044 Structural mismatch blocks transfer of affected relation.
45. T355-045 Analogy result remains candidate without target evidence.
46. T355-046 Analogy mapping ownership routes to AL-180.
47. T355-047 Causal claim requires authorized causal model/assumptions.
48. T355-048 Correlation alone cannot establish causal effect.

## Group E — Defeasible reasoning and argumentation (T355-049–060)
49. T355-049 Defeasible rule preserves exception conditions.
50. T355-050 New exception retracts affected default conclusion.
51. T355-051 Rebutting defeater attacks conclusion.
52. T355-052 Undercutting defeater attacks support link.
53. T355-053 Undermining defeater challenges premise admission.
54. T355-054 Attack graph preserves provenance.
55. T355-055 Declared argumentation semantics yields reproducible extensions.
56. T355-056 Accepted argument is not equated with truth.
57. T355-057 Multiple extensions/undecided status are preserved.
58. T355-058 Rule priority is explicit, not insertion-order dependent.
59. T355-059 Contradictory evidence remains visible.
60. T355-060 Paraconsistent handling prevents unintended explosion.

## Group F — Probability, uncertainty and open-world reasoning (T355-061–072)
61. T355-061 Probability result records model and conditioning evidence.
62. T355-062 Probability is not rendered as logical entailment.
63. T355-063 Confidence is distinct from proof status.
64. T355-064 Calibration scope is recorded.
65. T355-065 Sensitivity to model assumptions is reported.
66. T355-066 Open-world absence is not false.
67. T355-067 Closed-world assumption requires completeness policy.
68. T355-068 Unknown and inaccessible data remain distinct.
69. T355-069 Uncertainty source is localized to affected step.
70. T355-070 Missing premise creates open obligation.
71. T355-071 Contradictory sources retain distinct lineage.
72. T355-072 Duplicate evidence is not double-counted.

## Group G — Provenance, counterexamples and revision (T355-073–084)
73. T355-073 Every conclusion traces to ultimate premises.
74. T355-074 Circular support is detected.
75. T355-075 Conclusion leakage into premise set is blocked.
76. T355-076 Shared source dependencies are identified across arguments.
77. T355-077 Counterexample records scope match and witness.
78. T355-078 Counterexample search records coverage.
79. T355-079 Premise revision invalidates dependent descendants.
80. T355-080 Rule revision triggers revalidation.
81. T355-081 Prior derivation remains preserved after revision.
82. T355-082 Alternative derivations retain separate provenance.
83. T355-083 Branch pruning records reason and retained alternatives.
84. T355-084 Sensitivity analysis does not claim proof of robustness.

## Group H — Explanation, orchestration and owner boundaries (T355-085–096)
85. T355-085 Natural-language explanation matches formal steps.
86. T355-086 Unsupported explanation step is detected.
87. T355-087 Executive sequencing remains AL-441-owned.
88. T355-088 Working-state storage remains AL-440-owned.
89. T355-089 Attention allocation remains AL-439-owned.
90. T355-090 Strategic value/choice remains AL-427-owned.
91. T355-091 Semantic integration remains AL-436-owned.
92. T355-092 Scientific evidence lifecycle remains AL-429-owned.
93. T355-093 Durable knowledge promotion remains AL-413-governed.
94. T355-094 Bounded resource exhaustion returns INCOMPLETE.
95. T355-095 UNKNOWN is a valid terminal inference result.
96. T355-096 Explicit inference is not represented as consciousness.

## Verdicts
PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. All scenarios start NOT_STARTED.
