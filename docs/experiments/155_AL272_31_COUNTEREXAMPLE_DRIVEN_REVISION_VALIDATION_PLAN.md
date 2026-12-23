# EXP-155 — AL-272-31 Counterexample-Driven Revision Validation Plan

**Parent:** AL-272-31; related: AL-272-29, AL-272-30, EXP-153, EXP-154, EXP-98  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate the governed path from confirmed failure witness to diagnosis, competing causal hypotheses, candidate repair, semantic/contract preservation, regression selection, overfitting challenge, regression memory update and scoped resolution assessment.

EXP-155 supplements EXP-154; it does not mark its scenarios executed.

## 2. Required fixture families

Create pinned fixtures for:
- same symptom caused by distinct root causes;
- one root cause producing multiple symptoms;
- confirmed and unconfirmed counterexamples;
- misleading fault-localization rankings;
- competing hypotheses with discriminating observations;
- patches that fix one witness but overfit it;
- patches that delete or disable required behavior;
- weakened assertions/oracles and unreachable preconditions;
- patches that pass original test but fail neighboring boundary inputs;
- semantic drift in quantifiers, negation, exception or units;
- shared and independent code/tool/source lineages;
- regression impact graphs with missing dependencies;
- negative knowledge and context-limited repair patterns;
- family split/merge and recurrence with changed cause;
- hash-bound approvals invalidated by artifact changes;
- resource-limited, interrupted and inconclusive validation.

Every fixture pins baseline candidate, witness, property, assumptions, expected diagnosis/repair classification and adjudication rationale.

## 3. Validation scenarios

### A. Intake, identity and witness
1. Missing candidate revision is rejected.
2. Missing violated property is rejected or marked incomplete.
3. Confirmed witness is accepted with AL-272-30 evidence reference.
4. Unconfirmed witness remains provisional.
5. Counterexample from stale candidate revision is not attached to current revision.
6. Replay evidence includes semantic model and assumptions.
7. Original trace is immutable.
8. Reduced trace retains parent witness link.
9. Missing source/semantic lineage is explicitly marked.
10. Intake cannot infer a root cause from exception message alone.
11. Multiple witnesses remain separate defect cases.
12. External defect report requires review before confirmed classification.

### B. Normalization and failure families
13. Normalized signature preserves raw input and units.
14. Normalization transformation version is recorded.
15. Normalization can be reversed or original witness remains accessible.
16. Same symptom, distinct causes are not automatically merged.
17. Same cause, distinct symptoms can be linked without erasing cases.
18. Similarity score is not treated as causal proof.
19. Family assignment includes supporting and contrary evidence.
20. Family split creates lineage rather than rewriting history.
21. Family merge preserves old family identities.
22. Case membership history remains queryable.
23. Correlated/duplicate witnesses are not counted as independent confirmations.
24. Ambiguous family assignment remains unassigned/review-required.

### C. Fault localization and causal diagnosis
25. Suspiciousness ranking is labeled diagnostic, not causal.
26. Static slice and dynamic trace retain separate provenance.
27. Control and data dependencies are distinguishable.
28. Missing trace coverage is reported.
29. Multiple causal hypotheses can coexist.
30. Every hypothesis includes predicted observations.
31. Every hypothesis includes possible disconfirming observations.
32. Contradictory evidence is retained.
33. A discriminating test targets differences between hypotheses.
34. Repeating the same witness is not misrepresented as independent discrimination.
35. No safe discriminating experiment produces ABSTAINED/review-required.
36. Root-cause claim is bounded to observed scope.
37. Intervention changes predicted outcome under controlled conditions.
38. Intervention that changes multiple variables is not treated as isolated causal evidence.
39. Alternative explanations are recorded.
40. Unresolved root cause remains unresolved despite a passing patch.

### D. Repair contract and candidate generation
41. Repair scope is pinned before generation.
42. Preserved contracts and invariants are enumerated.
43. Forbidden edits are enforced.
44. Candidate generation has resource/time budget.
45. Candidate count and stopping rule are recorded.
46. Multiple candidate patches retain separate identities.
47. Patch references exact parent candidate revision.
48. Structured graph diff is preserved.
49. Generator/model/rule version and seed are recorded.
50. Candidate with no rationale remains proposal, not validated repair.
51. Patch changing an out-of-scope requirement is rejected.
52. Ambiguous requirement conflict blocks generation.
53. Minimal textual diff is not automatically preferred.
54. Candidate that changes behavior intentionally declares changed property scope.
55. Candidate generation cannot edit canonical source.

### E. Semantic and contract preservation
56. Original source lineage remains linked.
57. Changed quantifier is detected.
58. Changed negation is detected.
59. Removed exception path is detected.
60. Changed unit conversion is detected.
61. Weakened precondition is detected.
62. Strengthened precondition that excludes valid cases is detected.
63. Postcondition weakening is detected.
64. Loop invariant deletion is detected.
65. Composition contract mismatch is detected.
66. Operation identity change is recorded.
67. Unknown semantic effect yields INCONCLUSIVE.
68. Approved behavior change is explicit and scoped.
69. Source ambiguity triggers review rather than invented intent.
70. Semantic preservation report is versioned.

### F. Regression memory and retrieval
71. Confirmed witness is indexed with evidence reference.
72. Unconfirmed witness is not promoted to confirmed memory.
73. Causal mechanism requires review.
74. Repair pattern requires validation beyond original witness.
75. Negative knowledge records why a repair failed.
76. Failed repair context is retained.
77. Repair pattern has applicability predicates.
78. Out-of-scope retrieval is rejected for direct reuse.
79. Similarity retrieval only proposes a candidate.
80. Memory item links canonical owner and version.
81. Memory update uses canonical storage, not a parallel registry.
82. Superseded memory item remains historically retrievable.
83. Retrieval explains why an item matched.
84. Correlated sources are not treated as independent evidence.
85. Negative knowledge is not globally generalized beyond its recorded domain.

### G. Regression selection and overfitting
86. Original witness is mandatory T0.
87. Target property is mandatory T0.
88. Directly affected contracts/invariants are mandatory.
89. Dependency closure includes reachable dependent operations.
90. Missing dependency edge marks impact analysis incomplete.
91. Unknown graph completeness triggers conservative regression or incomplete status.
92. Excluded tests have explicit reasons.
93. Test selection records impact graph version.
94. Matching failure-family tests are selected when applicability holds.
95. Out-of-domain family tests are not silently treated as applicable.
96. Boundary-neighbor tests challenge modified guards.
97. Numeric boundaries derive from contract/domain evidence.
98. Holdout data is not used to synthesize patch.
99. Holdout failure rejects or weakens patch claim.
100. Exact-input memorization is detected by variation around witness.
101. Deleting required operation is detected.
102. Broad exception suppression is detected.
103. Weakening test oracle is detected.
104. Making precondition unreachable is detected.
105. Changing failure classification without fixing behavior is detected.
106. Returning success without required operation is detected.
107. Mutation challenge detects a meaningful faulty variant.
108. Random seed/environment dependence is investigated.
109. Patch that passes original witness but no broader tests remains PLAUSIBLE_PATCH_ONLY.
110. Passing finite suite is not universal correctness proof.

### H. Validation, review and resolution
111. Original witness replay uses pinned semantics.
112. Baseline replay failure invalidates candidate comparison.
113. Target property is rechecked through AL-272-30.
114. Historical regression results are not overwritten.
115. Independent reconstruction records dependency overlap.
116. Agreement from shared implementation is not independent confirmation.
117. Dissent remains visible.
118. Candidate comparison uses multiple dimensions.
119. Critical failure cannot be hidden by aggregate score.
120. Pareto-incomparable candidates remain available for review.
121. Reviewer sees exact candidate hash.
122. Approval is bound to candidate hash and scope.
123. Any patch change invalidates prior approval binding.
124. Canonical update requires authorized owner action.
125. Runtime activation is not implied by approval.
126. Skill/competency promotion is not implied by repair validation.
127. Physical/industrial algorithm change requires separate safety review.
128. Resource exhaustion produces BLOCKED/INCONCLUSIVE.
129. Interrupted run preserves checkpoint and prior evidence.
130. Resolution names exact candidate revision.
131. Resolution names properties and domains checked.
132. Resolution states unresolved limitations.
133. Recurrence with different mechanism is diagnosed anew.
134. Post-approval regression targets exact approved hash.
135. All 135 scenarios have fixture mappings and expected outcomes before execution.

## 4. Acceptance criteria

- Every scenario has a pinned fixture and expected classification.
- Witness and candidate identities are immutable and linked.
- Family formation does not erase individual cases.
- Causal hypotheses include falsifiable predictions and alternatives.
- Candidate generation is bounded by an explicit repair contract.
- Semantic and contract preservation are rechecked.
- Regression selection exposes dependency incompleteness.
- Overfitting and negative-space behaviors are challenged.
- Regression memory preserves negative evidence and applicability limits.
- Human approval is hash-bound and separate from implementation/activation.
- Evidence is append-only and canonical owners remain unchanged.
- No CI is invoked as part of this plan.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 135 specified |
| Fixture corpus | NOT_STARTED |
| Repair candidate generator | NOT_IMPLEMENTED |
| Regression memory integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Human/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Canonical algorithm mutation | NOT AUTHORIZED |
| Runtime deployment | NOT AUTHORIZED |
