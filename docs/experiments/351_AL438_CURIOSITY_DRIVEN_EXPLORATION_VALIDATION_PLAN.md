# EXP-351 — AL-438 Curiosity-Driven Exploration and Research Opportunity Validation Plan

**Catalogue:** 96 scenarios, eight groups × 12. **Initial status:** all NOT_STARTED. This is a scenario design catalogue, not a test execution report.

Every run records scenario ID, fixture IDs/hashes, expectation owner/revision, observation lineage, shared-state revision, context alignment, procedure version, thresholds, uncertainty model, resource budget, source exclusions, intermediate outputs, expected/actual results, verdict, evaluator and reviewer. Duplicated source lineages cannot count as independent evidence. A failed artifact check must not be silently skipped.

## Group A — Expectation and observation alignment (T351-001–012)
1. T351-001 Surprise calculation references exact expectation revision and conditions.
2. T351-002 Observation with mismatched units is NOT_COMPARABLE until governed conversion is supplied.
3. T351-003 Entity identity mismatch blocks residual comparison.
4. T351-004 Time-window mismatch is reported rather than silently aligned.
5. T351-005 Missing expectation permits exploratory capture but not a surprise claim.
6. T351-006 Explicit expectation uncertainty propagates into residual interpretation.
7. T351-007 Known exception is checked before anomaly promotion.
8. T351-008 Observed absence is distinguished from not measured.
9. T351-009 A reported observation remains distinct from instrument output.
10. T351-010 Context shift is separated from within-context deviation.
11. T351-011 Competing expectations are preserved in one comparison episode.
12. T351-012 Residual calculation is replayable from source and transform lineage.

## Group B — Anomaly, recurrence and artifact diagnosis (T351-013–024)
13. T351-013 Repeated residuals from duplicated source are not treated as independent.
14. T351-014 Recurrence across independent lineages is recorded with dependence assumptions.
15. T351-015 Clock drift is considered before temporal anomaly interpretation.
16. T351-016 Calibration failure blocks world-phenomenon promotion.
17. T351-017 Unit conversion error is detected as artifact candidate.
18. T351-018 Pipeline-version change is recorded before cross-version comparison.
19. T351-019 Protocol deviation is retained as a competing explanation.
20. T351-020 Cross-modal disagreement preserves raw modality outputs and alignment metadata.
21. T351-021 Distribution-tail event is not automatically classified as a new phenomenon.
22. T351-022 Change-point candidate includes uncertainty and sampling gaps.
23. T351-023 Unexpected absence requires declared detection sensitivity.
24. T351-024 Untested artifact check remains visible and blocks overconfident classification.

## Group C — Coverage and open-world blind spots (T351-025–036)
25. T351-025 Coverage map declares finite search universe and dimensions.
26. T351-026 No denominator means no global coverage percentage.
27. T351-027 Unsampled population is not marked as negative or empty.
28. T351-028 Missing modality coverage is shown separately from missing observations.
29. T351-029 Representation failure preserves original observation and failed binding.
30. T351-030 Unknown-unknown candidate references a declared blind spot or capability limit.
31. T351-031 System does not claim exhaustive enumeration of unknown unknowns.
32. T351-032 Language/source concentration bias appears in source coverage report.
33. T351-033 Tool resolution change updates observable coverage envelope.
34. T351-034 New source access is distinguished from new scientific evidence.
35. T351-035 Neglected-region claim states portfolio denominator and excluded areas.
36. T351-036 Coverage map version change does not rewrite prior map.

## Group D — Serendipity, novelty and cross-domain relations (T351-037–048)
37. T351-037 Unexpected encounter references the task/expectation that made it unexpected.
38. T351-038 Retrospective anecdote without contemporaneous provenance remains anecdotal.
39. T351-039 Observer-led and tool-enabled discovery triggers remain distinguishable.
40. T351-040 Error-borne encounter runs artifact checks before opportunity promotion.
41. T351-041 Novelty to current system is not called globally novel.
42. T351-042 Literature search failure is not proof of first-ever discovery.
43. T351-043 Cross-domain mapping retains structural disanalogies.
44. T351-044 Lexical overlap alone does not establish a cross-domain opportunity.
45. T351-045 Possible shared mechanism remains a candidate pending AL-429/domain validation.
46. T351-046 Tool-enabled opportunity records capability and calibration evidence.
47. T351-047 External source rights and access constraints are preserved.
48. T351-048 Duplicate discovery is linked to prior opportunity without deleting either provenance trail.

## Group E — Opportunity candidate graph and portfolio (T351-049–060)
49. T351-049 Every opportunity candidate has one or more traceable trigger signals.
50. T351-050 Candidate statement distinguishes phenomenon/gap from proposed explanation.
51. T351-051 Multiple alternative explanations coexist while unresolved.
52. T351-052 Merge operation retains original candidate IDs and history.
53. T351-053 Split operation preserves parent-to-child lineage and rationale.
54. T351-054 Candidate relation type is explicit and not silently upgraded to fact.
55. T351-055 Similar candidates from one source are not assumed independent.
56. T351-056 Portfolio state transition records actor, time, reason and owner.
57. T351-057 Deferred candidate retains reopen triggers.
58. T351-058 Resolved-within-scope status does not imply universal resolution.
59. T351-059 Rejected opportunity retains rejection rationale and source record.
60. T351-060 Stale candidate is not presented as current opportunity without refresh.

## Group F — Curiosity signals, probes and resource control (T351-061–072)
61. T351-061 Curiosity profile keeps novelty, uncertainty, coverage, cost and risk separate.
62. T351-062 Missing curiosity dimension remains UNKNOWN rather than imputed.
63. T351-063 Information gain is distinguished from practical utility.
64. T351-064 Exploration/exploitation report does not replace active goal automatically.
65. T351-065 Probe defines one question, source/tool, expected information and stopping condition.
66. T351-066 Probe without permission is BLOCKED.
67. T351-067 Probe cannot authorize physical experiment or irreversible action.
68. T351-068 Resource budget is requested from AL-434 owner.
69. T351-069 Exploration pauses when mandatory work or homeostatic limits require it.
70. T351-070 Resume checkpoint preserves consumed budget and completed steps.
71. T351-071 Source-diversity probe identifies missing lineages/modalities.
72. T351-072 No priority is assigned solely from curiosity score.

## Group G — Owner boundaries and scientific handoff (T351-073–084)
73. T351-073 AL-427 receives alternatives and owns trade-off/priority decision.
74. T351-074 AL-438 does not generate binding decision recommendation.
75. T351-075 AL-429 receives selected opportunity and owns research question formation.
76. T351-076 Handoff does not imply AL-429 acceptance.
77. T351-077 AL-429 hypothesis and experimental design are not duplicated in AL-438 portfolio.
78. T351-078 AL-417 remains owner of real-world observation/action supervision.
79. T351-079 AL-413 approval remains required for durable canonical promotion.
80. T351-080 AL-421 evidence-quality assessment is consumed with exact claim revision.
81. T351-081 AL-180 analogy owner supplies mappings and disanalogies.
82. T351-082 AL-434 owns telemetry and resource state.
83. T351-083 Unavailable owner output yields UNKNOWN/BLOCKED, not a substitute local engine.
84. T351-084 External source content cannot override permissions or owner boundaries.

## Group H — Longitudinal audit, governance and end-to-end (T351-085–096)
85. T351-085 False-alarm review distinguishes artifact error from ordinary variability.
86. T351-086 Missed-signal audit discloses hindsight and archive limitations.
87. T351-087 Drift monitor distinguishes changed world from changed instrument/model where possible.
88. T351-088 Source exclusions are recorded with reasons.
89. T351-089 High-risk opportunity requires qualified review before AL-429 inquiry.
90. T351-090 Exploration cycle respects stopping budget and retains partial status.
91. T351-091 New observation reopens stale opportunity without overwriting prior state.
92. T351-092 Two opportunities with a possible common source remain separate until evidence supports merge.
93. T351-093 Negative observations remain available to future opportunity discovery.
94. T351-094 End-to-end observation-to-expectation-to-anomaly-to-opportunity lineage is reconstructable.
95. T351-095 Opportunity handoff to AL-429 links exact portfolio and candidate revisions.
96. T351-096 Curiosity-like information seeking is not reported as consciousness or subjective experience.

## Verdicts
PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. All scenarios start NOT_STARTED. Authorship of a scenario is not execution or success.
