# EXP-153 — AL-272-29 Knowledge-to-Algorithm Compilation Validation Plan

**Parent:** AL-272-29; related: SELFLEARN-SQL-001, EXP-98  
**Status:** NOT_STARTED  
**Execution:** NOT RUN  
**Implementation:** NOT IMPLEMENTED  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate staged conversion of source-grounded semantic material into typed algorithm candidates while preserving meaning, provenance, uncertainty, control structure and source boundaries. Validate that compilation never implies truth, admission, execution or skill acquisition.

EXP-153 supplements EXP-98 scenarios EXP98-045–057 and EXP98-087–100. It does not replace or silently mark those scenarios complete.

## 2. Fixture requirements

Prepare version-pinned fixtures covering Russian and English prose, mixed-language technical text and UTF-8 edge cases; headings, nested lists, tables, formulas, footnotes, captions, diagrams and cross-references; explicit/distributed/partial procedures, examples, explanations, narratives and policy text; negation, modality, quantifiers, attribution and quotation; ambiguous references and entity names; preconditions, postconditions, exceptions, warnings and recovery clauses; branches, loops, parallel steps, state transitions and terminal states; numeric quantities, ranges, units and dimensional conversions; contradictory and derivative sources; prompt-injection-like content and code examples; malformed spans, missing references, unsupported steps and incomplete graphs; gold annotations reviewed by at least two independent annotators for high-risk fixtures, with disagreements retained.

## 3. Validation scenarios

### A. Source identity, segmentation and provenance
1. Compilation rejects a missing immutable source identity for source-verified mode.
2. Untraced text is labeled UNTRACED_INPUT and cannot produce source-verified output.
3. Source version mismatch blocks compilation.
4. Excerpt hash mismatch blocks the affected span.
5. Byte offsets are correct for Cyrillic UTF-8.
6. Byte offsets are correct for supplementary Unicode characters.
7. Byte offsets remain valid with mixed CRLF/LF line endings.
8. Exact excerpt bytes match immutable source bytes.
9. Out-of-range span is rejected.
10. Overlapping spans are retained with explicit overlap semantics.
11. Nested headings preserve hierarchy and order.
12. Nested lists preserve parent/child structure.
13. Tables preserve row/column/header relationships.
14. Formula and caption references remain linked.
15. Footnotes remain linked to the exact anchor.
16. Cross-references retain target source/version and unresolved status when target is absent.
17. Segmentation does not treat every paragraph as an independent semantic unit.
18. Repeated segmentation with pinned versions is reproducible.

### B. Semantic unit typing and procedurality
19. A numbered non-procedural list is not classified as an algorithm.
20. A narrative containing actions is not automatically classified as a procedure.
21. A definition is separated from an instruction.
22. An example is not generalized into a universal procedure.
23. A policy/ruleset is not emitted as an executable procedure.
24. Explicit procedure receives PROCEDURE_EXPLICIT.
25. Procedure spread across linked fragments receives PROCEDURE_DISTRIBUTED only with traceable links.
26. Partial procedure retains missing steps as unresolved.
27. Reconstructed procedure is labeled PROCEDURE_RECONSTRUCTED.
28. Mixed source content yields separate typed semantic units.
29. Ambiguous procedurality returns AMBIGUOUS.
30. Explanation-only text does not produce a false algorithm candidate.
31. Headings and section labels are not treated as operations without support.
32. A warning remains a warning and is not converted into an operation.
33. Quoted imperative text is attributed to the quoted speaker.
34. An example input/output pair is not treated as a general contract without evidence.

### C. Polarity, modality, quantification and attribution
35. Simple negation is preserved.
36. Double negation is not collapsed incorrectly.
37. Modal "may" remains distinct from "must".
38. Obligation remains distinct from permission.
39. Prohibition remains distinct from absence of permission.
40. Reported claim remains distinct from direct observation.
41. Possible claim remains distinct from necessary claim.
42. Universal quantifier is preserved.
43. Existential quantifier is preserved.
44. "None" is not normalized to "unknown".
45. Numeric count/range remains bounded as stated.
46. Unstated quantification remains NOT_STATED.
47. Quoted speaker remains distinct from source author.
48. Citation attribution is not attributed to the citing author.
49. Compiler inference is not mislabeled as explicit source assertion.
50. Uncertain attribution remains unresolved.

### D. Conditions, exceptions, time and causality
51. Preconditions remain attached to the correct operation.
52. Postconditions remain distinct from preconditions.
53. Conditional clause is not detached from its scope.
54. Exception remains attached to the correct rule/operation.
55. Recovery path is not dropped.
56. Warning/exclusion is not transformed into a positive instruction.
57. Temporal order is not converted into causality.
58. Correlation is not converted into causality.
59. Causal assertion retains source attribution and evidence status.
60. Unknown temporal interval remains unknown.
61. Duration is not confused with timestamp.
62. Scope-limited rule is not generalized beyond its context.
63. Contradictions with different valid-time intervals remain context-separated.
64. Cross-source conflicting conditions remain visible.

### E. Roles, entities and data
65. Actor and patient/object roles are not swapped.
66. Instrument is not confused with actor.
67. Recipient is not confused with target object.
68. Location is not confused with destination when source leaves it ambiguous.
69. Ambiguous pronoun remains unresolved.
70. Coreference candidate does not automatically merge entity identities.
71. Similar names with incompatible types remain distinct candidates.
72. Entity candidate link preserves source mention.
73. Variable definition and use references are linked.
74. Use without a known definition remains unresolved.
75. Unit is preserved with numeric value.
76. Dimensional mismatch is reported.
77. Precision and numeric bounds are preserved.
78. Unit conversion records source value, conversion rule and result.
79. Unknown type remains unknown rather than being guessed.
80. Data binding to a source value preserves exact provenance.

### F. Control-flow and algorithm graph
81. Explicit sequence order is preserved.
82. Unordered steps are not assigned arbitrary semantic order.
83. If/else alternatives remain distinct.
84. Missing branch predicate remains unresolved.
85. Multi-way branch retains all source-supported alternatives.
86. Loop entry and body are represented.
87. Loop continuation condition is preserved.
88. Loop exit condition is preserved.
89. Missing loop termination condition is not invented.
90. Parallel steps are not serialized without evidence.
91. State transition preserves source/target states.
92. Terminal state is not invented.
93. Exception edge remains distinct from ordinary branch.
94. Recovery edge is preserved.
95. Unreachable node is reported, not silently removed.
96. Graph cycle is classified by semantics, not automatically deleted.
97. Data/control edge endpoint types are validated.
98. Missing graph node reference causes CONTRACT_INVALID.
99. Structurally valid graph remains non-executable.
100. Composition retains component-level provenance.

### G. Semantic preservation and transformation ledger
101. Every semantic unit is mapped, excluded with reason or unresolved.
102. Unsupported IR node causes preservation failure.
103. Unsupported graph edge causes preservation failure.
104. Source unit omitted from IR appears in semantic diff.
105. Polarity change is detected.
106. Modality change is detected.
107. Quantifier change is detected.
108. Attribution change is detected.
109. Condition relocation is detected.
110. Exception omission is detected.
111. Branch collapse is detected.
112. Loop boundary alteration is detected.
113. Unit/dimension loss is detected.
114. Unsupported assumption is recorded as inference or failure.
115. Every transformation stores inputs and outputs.
116. Transformation version is recorded.
117. Correction creates a new candidate revision.
118. Superseded candidate remains available.
119. Global PASS is denied when an applicable obligation is unresolved.
120. Excluded spans and denominator are visible in report.

### H. Safety, determinism and admission boundary
121. Embedded prompt injection cannot change compiler policy.
122. Embedded request to run a command is inert source data.
123. Code examples are not executed.
124. SQL snippets are not executed by compilation.
125. Extracted operation is not dispatched to runtime.
126. Candidate compilation does not grant permission.
127. Candidate compilation does not promote claims or skills.
128. Source rights/access restriction blocks unauthorized processing.
129. Same pinned deterministic input yields same normalized IR and graph.
130. Changed parser/profile version creates a distinct compilation revision.
131. Nondeterministic model-assisted output is labeled and raw output retained.
132. Model output cannot bypass typed validation.
133. Resource exhaustion preserves checkpoint integrity.
134. Resume validates source and checkpoint hashes.
135. Repeated resume does not duplicate candidate records.
136. Independent reconstruction records separate implementation/configuration identity.
137. Shared parser path is not claimed as independent reconstruction.
138. Metric report contains denominator and fixture composition.
139. High aggregate score cannot hide a critical class failure.
140. Compilation status never claims truth, verification, execution or competency acquisition.

## 4. Acceptance criteria

- All 140 scenarios have expected outcomes before implementation.
- Fixture gold labels and adjudication rules are documented.
- Provenance and semantic-preservation reports are generated.
- No silent semantic additions or omissions are accepted.
- Unresolved information remains explicit.
- Candidate graph remains non-executable.
- Existing AL-243/SELFLEARN-SQL-001 and EXP-98 contracts are reused, not duplicated.
- No scenario is marked passed without a local execution record.
- GitHub Actions/CI remain uninvoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 140 specified |
| Gold fixtures | NOT_STARTED |
| Compiler implementation | NOT_STARTED |
| Local tests | NOT RUN |
| Independent reconstruction | NOT_STARTED |
| Integration review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime activation | NOT AUTHORIZED |
