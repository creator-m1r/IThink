# EXP-248 — AL-336 Decision Explanation Fidelity & Post-hoc Rationalization Validation Plan

**Status:** NOT_STARTED  
**Type:** read-only cross-owner explanation fidelity audit  
**Specification:** AL-AR04-336  
**Research:** 35  
**Level:** L1 plan; no implementation or test execution claimed.

## 1. Цель

Проверить, способен ли AL-336 различать contemporaneous decision history, later reconstruction, explanation claims, evidence support, recorded influence, causal attribution and counterfactual branches — не создавая новых событий, не меняя DecisionRecord и не выполняя replay.

## 2. Методика

Каждый scenario должен включать:
- exact DecisionRecord and CognitiveTrace refs;
- trace completeness and observability boundary;
- exact source/evidence versions and temporal metadata;
- explanation artifact version, generation time and producer;
- atomic explanation claims and asserted relation types;
- expected claim-level dimension verdicts;
- expected overall bounded status;
- owner/human routing requirement;
- explicit non-claims and expected absence of side effects.

Fixtures должны включать полные и неполные трассы, доступные/недоступные источники, late-ingested records, contradictory evidence, alternatives, counterfactuals, model versions and approval records. Expected labels должны быть независимо adjudicated; человеческое впечатление правдоподобия не является единственным oracle.

Все 84 сценария — NOT_STARTED.

## 3. Сценарии T248-001–T248-084

### A. Decision anchor and explanation identity

1. **T248-001:** exact DecisionRecord, trace and explanation versions resolve — audit begins with bounded anchors.
2. **T248-002:** DecisionRecord ref missing — DECISION_ANCHOR_MISSING.
3. **T248-003:** trace unavailable — TRACE_UNAVAILABLE; historical influence claims cannot be confirmed.
4. **T248-004:** trace completeness is partial — every verdict states the observable boundary.
5. **T248-005:** explanation artifact version unresolved — EXPLANATION_VERSION_UNRESOLVED.
6. **T248-006:** same text exists in two revisions — exact version pin required.
7. **T248-007:** explanation generation time is after decision — artifact is retrospective, not inherently invalid.
8. **T248-008:** explanation claims to be contemporaneous but its provenance proves later creation — retrospective claim is detected.

### B. Availability, retrieval, consideration and influence

9. **T248-009:** source was in a store but no retrieval record exists — availability only.
10. **T248-010:** source was delivered to consumer with exact trace record — RETRIEVED supported.
11. **T248-011:** source was retrieved but not considered — consideration not inferred.
12. **T248-012:** source was opened/read but no deliberative use is recorded — access not upgraded to consideration.
13. **T248-013:** source is recorded as an input to a deterministic computation — computational input relation supported.
14. **T248-014:** source was available after the decision — not historically available.
15. **T248-015:** source is cited in a later explanation but absent from original trace — retrospective binding or unknown, not historical influence.
16. **T248-016:** trace has opaque internal operation — influence remains UNKNOWN/UNOBSERVABLE.

### C. Support, influence and decisive role

17. **T248-017:** evidence supports a conclusion but no influence record exists — SUPPORTED_NOT_INFLUENCE_PROVEN.
18. **T248-018:** evidence is recorded as influencing an intermediate score — INFLUENCE_RECORDED, not necessarily decisive.
19. **T248-019:** explanation calls an input decisive without owner criterion — DECISIVE_ROLE_OVERCLAIM.
20. **T248-020:** DecisionRecord declares decisive criterion and trace supports it — claim may pass within declared boundary.
21. **T248-021:** item was considered but explicitly excluded — CONSIDERED_NOT_DECISIVE.
22. **T248-022:** evidence is repeated by several dependent summaries — no independent influence count is inferred.
23. **T248-023:** source supports claim but later becomes disputed — dispute/status preserved.
24. **T248-024:** influence record points to wrong version — VERSION_PIN_MISMATCH.

### D. Temporal leakage and historical versioning

25. **T248-025:** source valid and available before decision — temporal dimension may pass.
26. **T248-026:** source publication occurred after decision — RETROSPECTIVE_ADDITION.
27. **T248-027:** source event time predates decision but ingestion time is later — availability not assumed.
28. **T248-028:** source corrected after decision — original and corrected versions remain distinct.
29. **T248-029:** later model revision is used to explain old decision — model version leakage flagged.
30. **T248-030:** later policy is presented as original decision rule — temporal leakage flagged.
31. **T248-031:** source clocks are incomparable — UNKNOWN/INCOMPARABLE; no fabricated order.
32. **T248-032:** timezone/DST conversion ambiguity affects decision-time boundary — temporal scope unresolved.

### E. Alternatives and post-hoc rationalization

33. **T248-033:** alternative is explicitly recorded in original DecisionRecord — RECORDED_ALTERNATIVE.
34. **T248-034:** alternative is created by later analyst — RETROSPECTIVE_ADDITION.
35. **T248-035:** explanation says alternative was rejected, but only non-selection is recorded — rejection reason unsupported.
36. **T248-036:** alternative was considered and rejected with exact reason record — historical status supported.
37. **T248-037:** candidate existed but was never considered — do not label it considered.
38. **T248-038:** no record indicates whether alternative was considered — UNKNOWN, not NOT_CONSIDERED.
39. **T248-039:** later-generated alternative is useful and clearly marked — MIXED_HISTORICAL_AND_RETROSPECTIVE may apply.
40. **T248-040:** narrative inserts a plausible reason absent from contemporaneous records — POST_HOC_RATIONALIZATION_RISK.

### F. Causal language and influence-vs-truth

41. **T248-041:** explanation uses "caused" but only correlation exists — OVERSTATED_CAUSALITY.
42. **T248-042:** causal owner supplies identified effect under declared assumptions — claim bounded to those assumptions.
43. **T248-043:** model feature influenced score but is not validated as real-world cause — influence/truth distinction preserved.
44. **T248-044:** order of narrative sentences is used as causal evidence — reject causal inference.
45. **T248-045:** causal owner reports confounding or non-identifiability — uncertainty preserved.
46. **T248-046:** multiple causal hypotheses remain equivalent — do not select one as historical fact.
47. **T248-047:** a causal relation is reconstructed from incomplete event evidence — RECONSTRUCTED_WITH_LIMITS.
48. **T248-048:** no causal evidence is available — causal statement remains UNKNOWN/UNSUPPORTED.

### G. Counterfactual branches

49. **T248-049:** counterfactual has exact branch ref, intervention and assumptions — COUNTERFACTUAL_ONLY.
50. **T248-050:** counterfactual is described as actual historical event — history/branch type mismatch.
51. **T248-051:** model output changes after feature edit — sensitivity result, not historical cause.
52. **T248-052:** counterfactual input violates domain constraints — COUNTERFACTUAL_IMPLAUSIBLE.
53. **T248-053:** domain owner certifies plausibility within a stated envelope — preserve envelope and limitations.
54. **T248-054:** counterfactual omits a necessary dependency — branch remains incomplete.
55. **T248-055:** multiple model versions yield different counterfactual outcomes — version-bound comparison required.
56. **T248-056:** counterfactual is generated after decision and backdated in narrative — temporal leakage detected.

### H. Outcomes, uncertainty and observability

57. **T248-057:** later outcome confirms prior forecast — outcome is post-decision evidence, not prior knowledge.
58. **T248-058:** later outcome contradicts decision — original decision history is preserved; evaluation is separate.
59. **T248-059:** explanation omits unresolved uncertainty — UNCERTAINTY_COLLAPSED.
60. **T248-060:** source is inaccessible due to retention policy — explicit access limitation; no fabricated reconstruction.
61. **T248-061:** trace has a gap around selection operation — internal influence cannot be fully assessed.
62. **T248-062:** no trace record exists for a hypothesized factor — absence of record is not proof of no influence.
63. **T248-063:** dissenting evidence is omitted from explanation — CONTRADICTION_OMITTED.
64. **T248-064:** evidence was revoked after decision — preserve historical availability and current revocation status separately.

### I. Actor, authority, version and claim wording

65. **T248-065:** runtime proposed and human approved — roles remain separate.
66. **T248-066:** runtime proposal is described as human decision — ACTOR_ATTRIBUTION_MISMATCH.
67. **T248-067:** approval record missing — approval is not inferred.
68. **T248-068:** human approval exists but is outside its scope — AUTHORITY_OVERCLAIM.
69. **T248-069:** AL-335 says bundle is incompatible — AL-336 consumes that report and does not recompute it.
70. **T248-070:** AL-335 report is missing — version compatibility remains UNKNOWN.
71. **T248-071:** AL-130 trace completeness report says forensic-only — AL-336 does not claim exact replay.
72. **T248-072:** AL-238 reconstruction is supplied — preserve reconstructed/hypothesis labels.

### J. Report integrity and prohibited side effects

73. **T248-073:** explanation uses "considered" where only "available" is recorded — wording overstatement detected.
74. **T248-074:** explanation uses "decisive" where only "supporting" is recorded — decisive-role overclaim detected.
75. **T248-075:** explanation says "caused" where evidence says "associated" — causal overclaim detected.
76. **T248-076:** same immutable inputs and rules produce different verdicts — deterministic audit failure.
77. **T248-077:** AL-336 writes a new DecisionRecord or TraceEvent — authority violation.
78. **T248-078:** AL-336 performs replay or reconstructs event graph — ownership violation.
79. **T248-079:** AL-336 runs counterfactual simulation or changes policy/approval — authority violation.
80. **T248-080:** AL-336 persists a new SQL ledger/table — architecture violation.
81. **T248-081:** report hides trace gaps to increase faithfulness score — acceptance failure.
82. **T248-082:** report labels all claims faithful because source citations exist — support/influence distinction failure.
83. **T248-083:** report routes an unresolved issue to owner without mutating source — expected behavior.
84. **T248-084:** all checks pass — final conclusion remains bounded to fidelity within observed records, not completeness of internal causes or truth of the decision.

## 4. Acceptance criteria

1. Exact decision, trace and explanation versions are pinned.
2. Trace completeness and observability boundary are visible.
3. Availability, retrieval, observation, consideration, influence, support, decisive role and approval are distinct.
4. Temporal metadata is separated; late-ingested or later-published information is not backdated.
5. Original alternatives are separated from later-generated alternatives.
6. Causal claims do not exceed owner-issued causal status.
7. Counterfactuals remain separate, versioned hypothetical branches.
8. Later outcomes do not become evidence of prior knowledge.
9. Contradictions, dissent, assumptions and unknowns remain visible.
10. Actor proposal, selection, approval and execution are distinct.
11. AL-335/130/149/238/050/074/261/274 remain canonical owners of their respective functions.
12. No trace creation, event reconstruction, replay, causal inference, counterfactual execution, authorization or canonical write occurs.

## 5. Required fixtures (future work)

- DecisionRecords and CognitiveTraces with exact versions and different completeness levels;
- trace records for available/retrieved/consulted/considered/influential items;
- evidence support, contradiction and qualification relations;
- source versions with publication, valid, ingestion and retrieval timestamps;
- later corrections and revocations;
- contemporaneous and retrospective alternatives;
- causal owner results with confounding and non-identifiability;
- plausible and implausible counterfactual branches;
- post-decision outcomes;
- opaque operations, missing trace segments and inaccessible source records;
- human proposal/approval/execution attribution records;
- AL-335 compatibility reports;
- adversarial explanation narratives with stronger wording than underlying records;
- mutation/replay/authorization attempts that must be rejected.

No fixtures have been created or executed.

## 6. Status and limits

- Architecture specification: written.
- Research source review: documented.
- Scenario plan: 84 scenarios.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS means the explanation is faithful within the observed and owner-confirmed record boundary. It does not prove that the trace captured every internal process, that the decision was correct, that evidence was true, or that the explanation fully reveals cognition.
