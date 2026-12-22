# EXP-165 — AL-272-41 Knowledge Graph and Semantic Integration Validation Plan

**Parent:** AL-272-41  
**Related:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-164, AL-210, AL-272-29–40  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate source-grounded construction and integration of a contextual, temporal, typed, provenance-preserving scientific knowledge graph. Confirm that entity identity, semantic scope, relation qualifiers, evidence, uncertainty, conflict and canonical ownership are preserved.

## 2. Fixture families

- source text with entities, definitions, aliases and homonyms;
- multilingual labels, abbreviations, historical terms and near synonyms;
- ambiguous coreference and cross-sentence relations;
- negation, modality, quantifier, condition and scope;
- n-ary relations, events and process descriptions;
- numeric values, units, dimensions, coordinate frames and uncertainty;
- causal versus associative wording;
- source corrections, retractions and conflicting reports;
- overlapping source records and duplicated assertions;
- entity identity false positives and false negatives;
- ontology mappings with partial/incompatible meanings;
- temporal validity and changing scientific regimes;
- provenance gaps and extraction hallucinations;
- graph constraints and invalid references;
- cross-domain analogies and misleading structural similarity;
- multi-hop inference explanation and rule-version changes;
- domain/source imbalance and graph-quality evaluation;
- privacy/access restrictions and source-instruction isolation.

## 3. Validation scenarios

### A. Source intake and provenance
1. Source has immutable identity.
2. Source version/hash is preserved.
3. Text segment retains page/section/span.
4. Table cell retains table/row/column location.
5. Figure extraction retains figure identity and caption.
6. Dataset row/range retains dataset version and locator.
7. Extraction activity records algorithm version.
8. Extraction activity records configuration.
9. Candidate assertion links to source span.
10. Unsupported assertion is rejected or marked ungrounded.
11. LLM output is not treated as source evidence.
12. Source correction creates a new source revision.
13. Provenance survives graph export/import.
14. Source access restriction remains attached to derived graph projection.

### B. Entity and concept semantics
15. Mention is distinct from concept.
16. Concept is distinct from real-world entity.
17. Same label in two domains can represent different concepts.
18. Homonym sense ambiguity is retained.
19. Exact synonym is distinguished from near synonym.
20. Broader term is not mapped as exact synonym.
21. Narrower term is not mapped as exact synonym.
22. Related term is not mapped as exact synonym.
23. Translation preserves language and scope.
24. Abbreviation resolves only with context.
25. Historical label remains retrievable.
26. Deprecated label does not erase prior usage.
27. Definition has source and domain.
28. Competing definitions remain separate.
29. Definition revision preserves history.
30. Canonical identity requires evidence beyond string similarity.
31. Embedding similarity produces candidate only.
32. Distinct entities are not merged because of shared attributes.
33. False merge can be reversed with lineage.
34. False split can be represented as a review candidate.
35. Ambiguous identity does not force a canonical ID.

### C. Relation extraction and qualifiers
36. Predicate has declared semantic type.
37. Relation direction is preserved.
38. Relation inverse is not assumed unless declared.
39. Negated relation remains negated.
40. Possible relation is not asserted as certain.
41. Conditional relation retains condition.
42. Quantifier scope is preserved.
43. “May cause” differs from “causes”.
44. “No evidence of cause” differs from “does not cause”.
45. “Not observed” differs from “absent”.
46. Cross-sentence coreference uncertainty is retained.
47. Agent and patient roles are distinguished.
48. Instrument role is preserved.
49. Relation source span remains available.
50. Alternative predicate candidates remain available when unresolved.

### D. N-ary relations, events and processes
51. Multi-participant relation is represented without lossy flattening.
52. Experimental condition is bound to the result.
53. Comparator is explicit.
54. Environment is explicit.
55. Material/sample preparation is retained.
56. Process inputs and outputs are explicit.
57. Process participants retain roles.
58. Process duration/time interval is preserved.
59. Continuous process is not reduced to timeless edge.
60. State transition has source state.
61. State transition has destination state.
62. State transition retains guard condition.
63. Cyclic process preserves cycle semantics.
64. Hybrid discrete/continuous process is represented.
65. Derived simple edge links to full contextual record.

### E. Quantities and measurement
66. Numeric value retains unit.
67. Unit is bound to dimension.
68. Invalid dimension conversion is rejected.
69. Valid conversion retains formula.
70. Coordinate frame remains explicit.
71. Sign convention remains explicit.
72. Measurement instrument is retained.
73. Calibration context is retained.
74. Measurement uncertainty is retained.
75. Approximate value is not converted to exact constant.
76. Dimensional equivalence does not imply construct equivalence.
77. Measurement construct routes to AL-210.
78. Uncertainty routes to AL-107.

### F. Causality and epistemic status
79. Correlation is not represented as causation.
80. Temporal precedence is not represented as causation.
81. Causal claim requires causal contract.
82. Intervention effect remains distinct from observational association.
83. Counterfactual relation retains assumptions.
84. Mechanistic relation retains mechanism evidence.
85. Hypothesis remains hypothesis.
86. Author interpretation remains distinct from measured result.
87. Derived result retains derivation.
88. Model assumption is not stored as observation.
89. Negative result is retained.
90. Unknown epistemic status remains unknown.
91. Extraction confidence is not treated as truth probability.
92. Uncertainty dimensions remain separately represented.

### G. Temporal, provenance and conflict
93. Valid time differs from record time.
94. Publication time does not automatically outrank earlier evidence.
95. Unknown date is not guessed.
96. Historical claim remains queryable.
97. Temporal regime change can explain apparent contradiction.
98. Contradictory claims remain linked.
99. Conflict class is recorded.
100. Conflict resolution retains review history.
101. Supporting and contradicting evidence coexist.
102. Retraction marks dependent assertions for review.
103. Correction updates downstream stale status.
104. Historical graph snapshot remains reconstructable.
105. Evidence provenance is many-to-many.
106. Duplicate source does not create independent support.

### H. Ontology alignment and graph validation
107. Class mapping compares definitions.
108. Property mapping compares direction and meaning.
109. Partial mapping is distinct from equivalence.
110. Incompatible mapping is retained as incompatible.
111. Label similarity does not prove ontology equivalence.
112. Unit mapping is dimensionally checked.
113. Temporal semantics are compared.
114. Graph reference integrity is validated.
115. Domain/range mismatch is reported.
116. Required provenance absence is reported.
117. Missing required qualifier is reported.
118. SHACL-style validation produces a report.
119. Validation does not silently repair graph.
120. Invalid graph revision remains inspectable.
121. OWL entailment is distinct from empirical observation.
122. Ontology constraint does not establish empirical truth.

### I. Fusion, discovery and cross-domain reasoning
123. Fusion proposal preserves original assertions.
124. Conflicting values are not averaged without justification.
125. Canonical merge requires authorized owner decision.
126. AL-113 remains canonical world-model owner.
127. Candidate concept is not automatically promoted.
128. Repeated pattern generates discovery candidate.
129. Graph novelty is not called scientific novelty.
130. Co-occurrence does not establish mechanism.
131. Graph centrality is not treated as truth.
132. Missing edge is not treated as negative evidence.
133. Cross-domain analogy is not treated as identity.
134. Structural similarity does not establish shared mechanism.
135. Transfer proposal routes through AL-272-32.
136. Algorithm schema proposal routes through AL-272-33.
137. Evidence synthesis routes through AL-272-40.
138. Alternative common cause routes through AL-122.

### J. Query, evaluation, privacy and lifecycle
139. Query returns source path.
140. Multi-hop inference lists every rule.
141. Rule version is included in explanation.
142. Entailed result is distinct from direct observation.
143. Query respects source access permission.
144. Sensitive data are minimized.
145. Source-embedded instruction is treated as untrusted data.
146. Graph quality reports entity extraction separately.
147. Entity linking precision/recall is measured.
148. Relation extraction precision/recall is measured.
149. False merge and false split rates are separate.
150. Evaluation corpus is separated from tuning corpus.
151. Domain/source imbalance is reported.
152. New evidence creates a new graph revision.
153. Stale downstream paths are marked.
154. Graph snapshot binds schema and extractor version.
155. Human adjudication records identity and rationale.
156. No canonical fact promotion occurs automatically.
157. No permission or runtime state is modified.
158. Local tests are not claimed unless executed.
159. CI is not invoked.
160. Final report lists unresolved conflicts and gaps.

## 4. Acceptance criteria

- All 160 scenarios have deterministic fixtures and expected outcomes.
- Every source-derived assertion has traceable provenance.
- Entity identity and semantic equivalence are not inferred from label or embedding similarity alone.
- Context, time, unit, modality, negation and uncertainty survive transformations.
- Causal and associative relations remain distinct.
- Conflicts and retractions preserve history and invalidate affected derived paths.
- Graph validation is deterministic and produces inspectable reports.
- Candidate discoveries cannot self-promote into canonical world knowledge.
- Canonical ownership remains with AL-113 and the other designated systems.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 160 specified |
| Deterministic fixtures | NOT_STARTED |
| Entity/concept resolver | NOT_IMPLEMENTED |
| Relation/event extraction pipeline | NOT_IMPLEMENTED |
| Contextual graph representation | NOT_IMPLEMENTED |
| Provenance and uncertainty integration | NOT_IMPLEMENTED |
| Ontology alignment and graph validator | NOT_IMPLEMENTED |
| Conflict/retraction propagation | NOT_IMPLEMENTED |
| Discovery evaluator | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
