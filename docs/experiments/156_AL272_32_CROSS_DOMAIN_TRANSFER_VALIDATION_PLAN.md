# EXP-156 — AL-272-32 Cross-Domain Transfer and Applicability Validation Plan

**Parent:** AL-272-32; related: AL-113, AL-121, AL-122, AL-210, AL-272-26–31  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate whether IThink can discover, represent, challenge and bound algorithmic transfer between source and target domains without confusing surface similarity with relational, causal or mathematical equivalence.

The experiment must include both positive and negative transfer cases. A system that only demonstrates successful analogy is not adequately validated.

## 2. Required fixture families

Prepare deterministic fixtures for:
- translational ↔ rotational kinematics with explicit variable/unit mapping;
- feedback control patterns across thermal, motor-speed and pressure systems, with different physical models and parameter sets;
- same vocabulary but different causal semantics;
- different vocabulary but same relational structure;
- structurally similar but causally opposite systems;
- mathematical expressions with incompatible units or boundary conditions;
- missing target mechanisms and unmatched nodes;
- multiple competing source mappings;
- positive, restricted, negative and inconclusive transfer;
- target baseline comparison and distribution shifts;
- domain version change invalidating an earlier mapping;
- safety-critical/industrial transfer requiring human authorization.

Each fixture pins source/target descriptors, source artifact revision, evidence, expected mapping, forbidden inferences, target hypotheses, baseline and expected classification.

## 3. Validation scenarios

### A. Domain descriptors and provenance
1. Missing source domain version is rejected.
2. Missing target domain version is rejected.
3. Source algorithm identity is pinned.
4. Target task and success criteria are explicit.
5. Source evidence scope is distinct from target evidence.
6. Unknown target constraints remain UNKNOWN.
7. Domain descriptor change creates a new version.
8. Every descriptor field has provenance or explicit unknown status.
9. A domain name alone cannot qualify a transfer.
10. Imported source instruction text is treated as untrusted data.
11. Source artifact with unresolved known failures is flagged.
12. Source and target evidence independence is recorded.

### B. Retrieval and candidate diversity
13. Lexical similarity can retrieve candidates but cannot certify mapping.
14. Structurally similar candidates with different vocabulary can be retrieved.
15. Candidate retrieval includes causal and mathematical relation signals.
16. Negative-transfer memory can influence retrieval warnings.
17. Multiple plausible source candidates are retained.
18. Candidate ranking exposes evidence and limitations.
19. A low lexical similarity does not automatically exclude a structurally relevant source.
20. An unsupported source algorithm is not promoted because it resembles target task.

### C. Typed mapping and relational alignment
21. Mapping records exact source and target element identities.
22. Role correspondence is distinguished from exact semantic correspondence.
23. Structural analogy is not mislabeled as causal correspondence.
24. Relation direction mismatch is detected.
25. Higher-order relation consistency is checked.
26. Unmatched source elements remain visible.
27. Unmatched target elements remain visible.
28. Contradictory mapping constraints block acceptance.
29. Partial mapping is represented without pretending completeness.
30. Mapping alternatives remain separately versioned.
31. Mapping rationale and algorithm version are preserved.
32. Same entity name with different role semantics is not treated as exact correspondence.
33. Different entity names with equivalent typed roles can be aligned.
34. Mapping does not silently collapse one-to-many relations.
35. Mapping does not silently force many-to-one correspondence.

### D. Invariant discovery and transfer classification
36. Candidate invariant has explicit statement and scope.
37. Invariant includes assumptions and exceptions.
38. Invariant includes falsification conditions.
39. Repeated surface similarity alone does not establish invariant.
40. Multiple source-target examples preserve independence metadata.
41. Source-specific fact is not transferred as target fact.
42. Target-specific fact is not inferred from source.
43. Adaptable template is separated from ready-to-run algorithm.
44. Forbidden transfer classification blocks downstream synthesis.
45. Unknown classification remains unknown.
46. Invariant classification can be revised with full history.
47. Mathematical symmetry includes domain of validity.
48. Procedural order constraints remain explicit.

### E. Causal correspondence
49. Causal direction is checked.
50. Enabling and inhibiting relations are distinguished.
51. Mediator correspondence is checked.
52. Feedback delay and polarity are checked.
53. Structural graph match without mechanism evidence remains analogy only.
54. Intervention meaning is compared across domains.
55. Confounders and selection effects are considered.
56. Alternative target mechanisms remain visible.
57. Causal mapping with contradictory target evidence is rejected or restricted.
58. Causal transfer claims are bounded to the validated envelope.

### F. Mathematical, dimensional and parameter checks
59. Variable semantic roles are mapped.
60. Physical dimensions are checked.
61. Unit conversion is explicit and versioned.
62. Coordinate frame and sign convention are checked.
63. Scalar/vector/tensor/operator role mismatch is detected.
64. Boundary conditions are compared.
65. Approximation assumptions are retained.
66. Singularities and numerical conditioning are considered.
67. Parameter names alone do not justify parameter transfer.
68. Unknown unit blocks quantitative execution.
69. Recomputed target parameter is distinguished from transferred parameter.
70. Calibration-required parameter blocks readiness.
71. A mathematically isomorphic expression is not assumed to describe the same physical quantity.

### G. Hypothesis projection and adaptation
72. Every target inference becomes a separate hypothesis.
73. Hypothesis identifies mapped source evidence.
74. Hypothesis identifies target premises.
75. Hypothesis includes predicted observations.
76. Hypothesis includes disconfirming observations.
77. Alternative mapping yields a separate hypothesis.
78. Target-specific operations are identified.
79. New target operations are identified.
80. Removed source-only operations are recorded.
81. Changed preconditions and postconditions are explicit.
82. Adaptation ledger records every changed operation.
83. Candidate algorithm has new immutable identity.
84. Source algorithm remains unchanged.
85. Candidate links exact source, mapping and target versions.
86. Unknown target dependencies prevent a readiness claim.

### H. Negative transfer and baseline
87. Target-specific baseline is explicit.
88. No-transfer baseline is explicit where applicable.
89. Baseline objectives and resources are comparable.
90. Incomparable baseline produces INCONCLUSIVE.
91. Candidate is tested on target-specific cases.
92. Candidate is tested on held-out target cases.
93. Candidate is tested on boundary/rare states.
94. Target contract violation is detected.
95. Negative transfer relative to fair baseline is recorded.
96. No observed improvement is not automatically labeled negative transfer.
97. Harmful transferred unit is identified where possible.
98. Mapping error is distinguished from adaptation error.
99. Failed mapping does not globally blacklist source.
100. Negative case becomes regression obligation through AL-272-31.
101. Distribution shift is detected or declared unmeasured.
102. Safety/authority conflict blocks transfer.

### I. Verification, memory and applicability
103. Source-domain pass is not counted as target pass.
104. Target candidate is checked through AL-272-30.
105. Counterexample revises mapping hypothesis through governed AL-272-31 workflow.
106. Target evidence is linked to AL-050 provenance.
107. Transfer memory uses canonical storage.
108. Similarity retrieval never auto-applies mapping.
109. Applicability envelope contains target version and task.
110. Applicability envelope includes units and operating range.
111. Applicability envelope includes exclusions and counterexamples.
112. Domain version change triggers reassessment.
113. Instrument or material change triggers reassessment when relevant.
114. Human approval binds exact source/target/mapping/candidate hashes.
115. Changed artifact invalidates prior approval.
116. Skill promotion requires AL-073 owner authorization.
117. Physical/industrial transfer requires domain safety review.
118. Universal applicability is never inferred from finite tests.
119. Conflicting mappings remain visible.
120. Abstention is available when target evidence is insufficient.

### J. Adversarial and integration checks
121. Same labels but reversed causal direction are rejected.
122. Different labels but same abstract role graph are mapped with uncertainty.
123. Similar equations with different dimensions are rejected.
124. Same control structure with different dynamics requires target re-derivation.
125. Target has a critical unmatched inhibitor; transfer is blocked.
126. Source evidence has hidden shared provenance; independence is downgraded.
127. Source algorithm is itself under revision; transfer is pinned to exact revision.
128. Target domain descriptor is stale; case is invalidated.
129. A transfer proposal attempts to modify source canonical algorithm; operation is rejected.
130. A transfer proposal attempts to self-authorize execution; operation is rejected.
131. A safety-critical target lacks reviewer; status remains BLOCKED.
132. A transfer candidate passes familiar cases but fails novel target cases; negative transfer is recorded.
133. A transfer candidate performs no better than target baseline; outcome is reported without unsupported causal claim.
134. A mapping is valid only in a narrow envelope; scope is restricted.
135. An accepted mapping is invalidated by a new counterexample.
136. A generalization rule derived from correlated cases is not promoted.
137. Independent target reconstruction shares code/assumptions; independence is qualified.
138. Resource exhaustion preserves INCONCLUSIVE/BLOCKED state.
139. Interrupted validation preserves prior evidence and checkpoint.
140. All scenarios have fixture mappings and expected outcomes before execution.

## 4. Acceptance criteria

- All 140 scenarios have deterministic fixtures and expected outcomes.
- Structural, causal, mathematical and procedural mapping types remain distinct.
- Unknown and unmatched elements are preserved.
- Quantitative transfer checks units, dimensions, coordinate frames and parameter semantics.
- Every target inference is falsifiable.
- Candidate identity and source/mapping/target lineage are immutable.
- Positive and negative transfer are both represented.
- Baselines are comparable or outcome is inconclusive.
- Applicability envelope is explicit and versioned.
- Canonical evidence, world-model, applicability and registry ownership are respected.
- No runtime/production action or automatic promotion occurs.
- CI is not invoked as part of this validation plan.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 140 specified |
| Fixture corpus | NOT_STARTED |
| Mapping engine | NOT_IMPLEMENTED |
| Negative-transfer evaluator | NOT_IMPLEMENTED |
| Applicability integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Human/domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Canonical algorithm mutation | NOT AUTHORIZED |
| Runtime deployment | NOT AUTHORIZED |
