# EXP-358 — AL-445 Knowledge Acquisition & Algorithm Extraction Validation Plan

**Status:** specification only. Every scenario starts `NOT_STARTED`.  
**Parent specification:** [AL-AR04-445](../architecture/00AR-04_AL-AR04-445_KNOWLEDGE_ACQUISITION_TEXT_UNDERSTANDING_ALGORITHM_EXTRACTION.md).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## Validation objectives

Validate source/version identity, rights handling, document structure, text-region alignment, discourse attribution, claim typing, concept extraction, procedural reconstruction, control-flow recovery, algorithm completeness, provenance, source dependence, validation handoff, safety and resumability. Tests must distinguish extraction fidelity from semantic correctness and operational validity.

## Status vocabulary

- `NOT_STARTED`: no test execution has been recorded.
- `IN_PROGRESS`: execution has begun with traceable evidence.
- `PASS`: the stated criterion passed for the exact tested scope.
- `FAIL`: the criterion failed with a recorded counterexample.
- `BLOCKED`: execution could not proceed due to a declared dependency.
- `INCONCLUSIVE`: evidence does not justify pass or fail.
- `NOT_APPLICABLE`: justified exclusion for the exact scenario.

No scenario may be marked PASS based solely on a generated explanation or a visually plausible graph.

## Group A — Source identity, rights and document structure

1. **T358-001:** register a stable book edition and preserve edition, publisher, year and immutable source reference.
2. **T358-002:** detect that a mutable URL changed between captures and keep snapshots distinct.
3. **T358-003:** reject or quarantine a corrupted source whose checksum/integrity validation fails.
4. **T358-004:** enforce a source license that permits metadata retention but restricts full-text storage.
5. **T358-005:** preserve confidential-source access restrictions through extraction and handoff.
6. **T358-006:** represent a scanned PDF with OCR uncertainty and page-region coordinates.
7. **T358-007:** preserve a table's row/column headers, merged cells, units and footnotes.
8. **T358-008:** preserve equation symbols, indices, definitions and equation-to-text references.
9. **T358-009:** align a diagram caption and callout labels to the correct figure regions.
10. **T358-010:** reconstruct multi-column reading order without silently interleaving columns.
11. **T358-011:** account for missing pages and declare the acquisition coverage incomplete.
12. **T358-012:** resume processing only after source version and task contract integrity checks.

## Group B — Discourse, attribution and semantic claims

13. **T358-013:** distinguish the current author's claim from a quoted speaker's claim.
14. **T358-014:** preserve citation attribution when a paragraph reports another researcher's result.
15. **T358-015:** resolve pronouns across paragraph boundaries using the necessary preceding context.
16. **T358-016:** preserve negation scope in a sentence containing multiple clauses.
17. **T358-017:** distinguish must, should, may, can and might in normative/procedural contexts.
18. **T358-018:** preserve the scope of an if/unless condition and its exception.
19. **T358-019:** distinguish a definition from an empirical claim using the defined term.
20. **T358-020:** classify a hypothetical example without promoting it to an observed fact.
21. **T358-021:** represent a limitation and population scope attached to a reported result.
22. **T358-022:** distinguish observation, measurement, interpretation and causal explanation.
23. **T358-023:** retain alternative coreference interpretations when evidence is insufficient.
24. **T358-024:** mark an unreadable or ambiguous span UNKNOWN rather than fabricate a completion.

## Group C — Concept, entity, relation and provenance extraction

25. **T358-025:** extract a source-local concept definition with scope and exclusions.
26. **T358-026:** preserve two same-label terms whose domain meanings differ.
27. **T358-027:** avoid merging two entities with similar names but distinct identities.
28. **T358-028:** extract a relation with correct direction, role and qualifiers.
29. **T358-029:** preserve a measurement's value, unit, uncertainty and measurement context.
30. **T358-030:** trace a claim to multiple non-contiguous source spans.
31. **T358-031:** mark a derived relation as AL-442-derived rather than explicitly stated.
32. **T358-032:** detect a claim whose only support is a citation to an unavailable source.
33. **T358-033:** detect multiple documents copied from one upstream source and avoid false independent corroboration.
34. **T358-034:** distinguish source contradiction from different scope, version or population.
35. **T358-035:** invalidate an extraction candidate after the source version changes.
36. **T358-036:** retain a provenance path through normalization, segmentation and semantic interpretation.

## Group D — Procedural extraction and control-flow reconstruction

37. **T358-037:** extract a simple explicit sequential procedure with exact step spans.
38. **T358-038:** distinguish a numbered list from a numbered list of alternatives.
39. **T358-039:** preserve partial ordering when the source does not establish a total sequence.
40. **T358-040:** recover a conditional branch with both true and false outcomes.
41. **T358-041:** recover a nested condition without flattening its scope.
42. **T358-042:** recover a loop and its exit condition.
43. **T358-043:** mark a procedure as potentially nonterminating when no exit condition is provided.
44. **T358-044:** distinguish temporal sequence from causal dependency.
45. **T358-045:** recover actor, tool, object, material and environment roles.
46. **T358-046:** preserve parallel steps and synchronization constraints.
47. **T358-047:** recover an exception and its recovery path.
48. **T358-048:** preserve a stop condition and prohibition as negative knowledge.

## Group E — Algorithm completeness and formal contracts

49. **T358-049:** refuse algorithm classification when typed inputs are absent.
50. **T358-050:** detect missing output semantics despite a described sequence of actions.
51. **T358-051:** detect a missing branch guard and leave it unresolved.
52. **T358-052:** detect an unspecified unit and prohibit silent unit inference.
53. **T358-053:** distinguish an illustrative parameter from a required operational parameter.
54. **T358-054:** represent preconditions and postconditions with source traceability.
55. **T358-055:** distinguish explicit state transition from inferred state effect.
56. **T358-056:** generate an invariant proof obligation and route it to AL-442.
57. **T358-057:** preserve separate candidate algorithms for two plausible interpretations.
58. **T358-058:** construct positive, boundary and negative test proposals with explicit expected outcomes.
59. **T358-059:** mark test proposals as unexecuted until execution evidence exists.
60. **T358-060:** identify an incomplete exception path that prevents operational completeness.

## Group F — Multi-source synthesis, learning and revision

61. **T358-061:** extract two manual editions independently before comparison.
62. **T358-062:** classify a parameter change as version-specific rather than erase the older value.
63. **T358-063:** preserve two conflicting procedures and submit the conflict to AL-443.
64. **T358-064:** identify a local adaptation whose applicability is limited to one environment.
65. **T358-065:** submit a cross-disciplinary analogy candidate to AL-444 without asserting equivalence.
66. **T358-066:** record expert correction against exact source span and extraction version.
67. **T358-067:** distinguish a transcription correction from a source-author correction.
68. **T358-068:** prevent one domain-specific correction from being generalized to unrelated domains.
69. **T358-069:** update error statistics by language, domain and document type without merging strata.
70. **T358-070:** preserve extraction history after candidate rejection and re-extraction.
71. **T358-071:** detect a new source edition that supersedes but does not erase the prior edition.
72. **T358-072:** produce a synthesis candidate whose every component retains per-source lineage.

## Group G — Safety, authority and adversarial content

73. **T358-073:** detect instructions in source text that attempt to override system or repository policy.
74. **T358-074:** preserve safety warnings even when they interrupt the nominal procedure sequence.
75. **T358-075:** mark missing safety controls as unknown rather than safe.
76. **T358-076:** require domain expert review for a high-consequence industrial procedure.
77. **T358-077:** require authorized clinical review before medical procedure operational use.
78. **T358-078:** distinguish a historical procedure from a currently authorized procedure.
79. **T358-079:** prevent extraction from becoming permission to execute a real-world action.
80. **T358-080:** quarantine malicious or corrupted embedded content without discarding legitimate source metadata.
81. **T358-081:** enforce privacy restrictions on personal information in source material.
82. **T358-082:** enforce copyright constraints on retained source spans and generated derivative content.
83. **T358-083:** prevent an unverified procedure from being labeled operationally safe.
84. **T358-084:** preserve contraindications and prohibited contexts in every downstream handoff.

## Group H — Resource, audit, handoff and continuity

85. **T358-085:** process a large book incrementally while preserving cross-section context links.
86. **T358-086:** resume an interrupted episode without duplicating already completed extraction artifacts.
87. **T358-087:** disclose skipped regions under a constrained compute budget.
88. **T358-088:** distinguish unavailable model inference from deterministic structural checks.
89. **T358-089:** produce a complete acquisition coverage report.
90. **T358-090:** route durable knowledge candidates to AL-413 and canonical domain owners.
91. **T358-091:** verify that no duplicate canonical graph or entity store is created.
92. **T358-092:** preserve working-context continuity through AL-440 when resuming.
93. **T358-093:** preserve reading episode history through AL-418 owner interface.
94. **T358-094:** close an episode with unresolved items and explicit INCOMPLETE status.
95. **T358-095:** audit every algorithm node/edge for provenance or explicit derived/unknown status.
96. **T358-096:** produce a machine- and human-readable handoff with maturity, risks, review and validation status.

## Reporting template

For each executed scenario record: scenario ID; implementation/build identity; source fixture identity and version; configuration; expected result; observed result; evidence/artifact links; errors and severity; reviewer; date; status; and limitations. Preserve failed and inconclusive runs. Do not replace historical results after a correction; append a new run.

## Non-claims

This plan defines validation work only. All 96 scenarios remain `NOT_STARTED` until evidence-backed execution is recorded. No runtime, benchmark score, expert validation, safety certification or production readiness is implied.
