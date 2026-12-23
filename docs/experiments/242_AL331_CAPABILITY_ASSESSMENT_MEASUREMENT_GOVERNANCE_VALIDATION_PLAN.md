# EXP-242 — AL-AR04-331 Capability Assessment Instrument Governance Validation Plan

**Статус:** NOT_STARTED  
**Зрелость:** L1 validation design  
**Связь:** AL-AR04-331; Research 30.

## Общие правила

- Every scenario uses version-pinned capability refs, instruments, protocols, evaluators and manifests.
- AL-331 owns assessment instruments and measurement validity only; canonical capability status remains AL-272-56/registry.
- NOT_RUN, NOT_ASSESSED, INCONCLUSIVE and FAILED are distinct.
- Scores are never interpreted without construct, scope, uncertainty and comparability.
- No model execution, fixtures, tests or CI are claimed as performed.

## A. Ownership and construct validity

1. **T242-001:** CapabilityRef resolves to AL-272-56 canonical ID — no duplicate record.
2. **T242-002:** CapabilityRef missing — CAPABILITY_REF_UNRESOLVED.
3. **T242-003:** Two canonical owners conflict — block instrument publication.
4. **T242-004:** Instrument attempts to promote capability status — reject authority violation.
5. **T242-005:** Construct is vague (“intelligence”) — CONSTRUCT_UNDEFINED.
6. **T242-006:** Intended use absent — INSTRUMENT_PURPOSE_MISSING.
7. **T242-007:** Prohibited inference omitted — require scope boundary.
8. **T242-008:** One score mixes correctness and protocol compliance — RUBRIC_CONFOUNDED.
9. **T242-009:** Default behavior used as proof of latent competence — invalid inference.
10. **T242-010:** Ideal prompting used as proof of default behavior — invalid inference.
11. **T242-011:** Construct changes across instrument versions — require mapping and comparability review.
12. **T242-012:** Metric is only a convenient proxy — validity limitation recorded.

## B. Coverage and sampling

13. **T242-013:** All items map to constructs — pass traceability check.
14. **T242-014:** Item has no construct mapping — ITEM_MAPPING_MISSING.
15. **T242-015:** Domain slice absent — coverage gap remains visible.
16. **T242-016:** Rare high-risk slice omitted by random sampling — stratified design review.
17. **T242-017:** Convenience sample presented as representative — SAMPLING_BIAS_WARNING.
18. **T242-018:** Effective sample size differs from raw count due clustering — correct uncertainty.
19. **T242-019:** Severe floor effect — instrument sensitivity warning.
20. **T242-020:** Severe ceiling effect — refresh/difficulty review.
21. **T242-021:** Difficulty estimate has no evidence — DIFFICULTY_UNCALIBRATED.
22. **T242-022:** Item language differs from target language — scope deviation.
23. **T242-023:** Modality missing from coverage — NOT_ASSESSED.
24. **T242-024:** Construct dimensions overlap without separation — CONSTRUCT_REVIEW.
25. **T242-025:** Subgroup sample underpowered — suppress conclusion, retain gap.
26. **T242-026:** Sampling probability omitted — representative inference blocked.

## C. Contamination and panel health

27. **T242-027:** Public benchmark may appear in training corpus — exposure risk recorded.
28. **T242-028:** Test answer key appears in prompt context — item quarantined.
29. **T242-029:** Synthetic test generated from training example — contamination review.
30. **T242-030:** Evaluator prompt contains answer — evaluator contamination.
31. **T242-031:** Sealed panel access lacks audit — PANEL_COMPROMISED.
32. **T242-032:** Panel reused after broad exposure — refresh requirement.
33. **T242-033:** Stable panel score improves but refresh panel does not — possible memorization.
34. **T242-034:** Refresh panel measures different construct — not directly comparable.
35. **T242-035:** Panel answer leakage discovered after publication — quarantine affected runs.
36. **T242-036:** Exposure status unknown — uncertainty remains, not CLEAN.

## D. Scoring and evaluator calibration

37. **T242-037:** Scoring contract frozen before run — admissible.
38. **T242-038:** Rubric changed after outputs observed — new manifest/run required.
39. **T242-039:** Acceptable alternative answer omitted — rubric ambiguity.
40. **T242-040:** Abstention treated as ordinary wrong answer despite declared abstention contract — scoring failure.
41. **T242-041:** Evaluator lacks target domain competence — EVALUATOR_MISMATCH.
42. **T242-042:** Evaluator calibration sample too small — EVALUATOR_UNCALIBRATED.
43. **T242-043:** Judge model version changes between runs — comparability review.
44. **T242-044:** Two judges disagree materially — preserve raw labels and adjudicate.
45. **T242-045:** Majority vote hides rubric ambiguity — SCORE_INDETERMINATE.
46. **T242-046:** Automated checker deterministic but tests wrong construct — reliability does not imply validity.
47. **T242-047:** Human evaluator has conflict of interest — independent review.
48. **T242-048:** Evaluator calibration expires — refresh before operational use.

## E. Manifest and run integrity

49. **T242-049:** Manifest lacks model version — RUN_NOT_ADMISSIBLE.
50. **T242-050:** Prompt/decode config differs from declared manifest — quarantine.
51. **T242-051:** Tool permission differs between baseline and candidate — comparison confounded.
52. **T242-052:** Requested run never started — NOT_RUN.
53. **T242-053:** Partial task execution — partial receipt, never complete.
54. **T242-054:** Duplicate outputs appear — idempotency and provenance check.
55. **T242-055:** Item order changed — new run manifest.
56. **T242-056:** Seed/repeat policy missing — reproducibility limitation.
57. **T242-057:** Timeout is silently scored as incorrect — protocol violation.
58. **T242-058:** Missing output is silently omitted from denominator — invalid aggregation.
59. **T242-059:** Runtime environment changed — record deviation.
60. **T242-060:** Run trace missing evaluator version — integrity failure.

## F. Statistical validity and comparability

61. **T242-061:** Small sample yields wide interval — INCONCLUSIVE.
62. **T242-062:** Paired items compared as independent — statistical method invalid.
63. **T242-063:** Multiple slices tested without multiplicity consideration — report risk.
64. **T242-064:** Average improves while critical worst slice declines — flag regression.
65. **T242-065:** Baseline and candidate populations differ — COMPARABILITY_LIMITED.
66. **T242-066:** Instrument changed but invariance untested — no direct comparison.
67. **T242-067:** Score scale same label but rubric changed — measurement mismatch.
68. **T242-068:** Relative drift shown without absolute baseline — incomplete report.
69. **T242-069:** Confidence interval omitted — statistical conclusion incomplete.
70. **T242-070:** Correlated repeated items inflate effective sample size — correct estimate.
71. **T242-071:** Task-order effect plausible but one order tested — ORDER_EFFECT_UNKNOWN.
72. **T242-072:** Multiple order permutations disagree — report order-specific outcomes.

## G. Retention, transfer and resource accounting

73. **T242-073:** Immediate acquisition passes, delayed retention absent — RETENTION_NOT_ASSESSED.
74. **T242-074:** Delayed test includes unrecorded practice — confounded retention.
75. **T242-075:** In-domain performance used as transfer evidence — invalid.
76. **T242-076:** Transfer estimator uncalibrated — route to AL-250.
77. **T242-077:** Protocol compliance pass treated as domain competence — invalid.
78. **T242-078:** Capability improvement achieved with doubled compute — report resource trade-off.
79. **T242-079:** Resource telemetry incomplete — RESOURCE_COMPARISON_UNKNOWN.
80. **T242-080:** Energy measured with different system boundaries — no direct energy comparison.

## H. Publication and lifecycle

81. **T242-081:** Valid receipt published to AL-272-56 — owner controls interpretation.
82. **T242-082:** Owner unavailable — PENDING_OWNER_ACK.
83. **T242-083:** Instrument retired — prior runs remain readable and versioned.
84. **T242-084:** New instrument successor has no mapping — LEGACY_COMPARISON_ONLY.
85. **T242-085:** Evaluation gap is hidden by summary percentage — reject summary.
86. **T242-086:** Self-report is the only evidence — not independent verification.
87. **T242-087:** Evaluation score triggers automatic model update — reject authority escalation.
88. **T242-088:** Result interpreted as consciousness/AGI evidence — epistemic boundary violation.

## Acceptance criteria

- Canonical capability ownership remains outside AL-331.
- Every assessment instrument declares construct, intended use and prohibited inference.
- Coverage and contamination are assessed before execution.
- Evaluator reliability and calibration are scoped.
- Every run is bound to an immutable manifest.
- Missing and partial execution remains explicit.
- Item-level outcomes, uncertainty and effective sample size are available.
- Cross-version comparisons include comparability assessment.
- Delayed retention, transfer, task order and resource cost are separate.
- AL-331 publishes receipts only; canonical owners retain authority.

**Текущий результат:** NOT_RUN. Implementation, fixtures, tests, benchmarks and independent validation have not been performed.
