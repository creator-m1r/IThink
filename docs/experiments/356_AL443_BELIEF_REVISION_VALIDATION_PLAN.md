# EXP-356 — AL-443 Belief Revision and Knowledge-State Coherence Validation Plan

**Catalogue:** 96 scenarios, eight groups × 12. **Initial status:** all NOT_STARTED. Scenario design is not test execution.

Each run records scenario ID, fixture IDs/hashes, cognitive identity, baseline state version, revision event, context/time scope, policy/version, conflict diagnosis, candidate states, priority relations, dependency closure, authorization, commit/abort result, downstream acknowledgements, coherence report, resource bounds, expected/actual result and reviewer. No CI is required.

## Group A — Revision operations and policy (T356-001–012)
1. T356-001 Expansion adds new scoped input without overwriting existing commitment.
2. T356-002 Expansion detects conflict and preserves both records.
3. T356-003 Contraction withdraws target while retaining historical record.
4. T356-004 Revision incorporates input under explicit policy.
5. T356-005 Revision policy missing logic semantics is rejected.
6. T356-006 Base revision is distinguished from closed belief-set revision.
7. T356-007 Consolidation reconsiders earlier withdrawals.
8. T356-008 Restoration creates a new event, not history erasure.
9. T356-009 No-op revision records processed event and reason.
10. T356-010 Incomparable entrenchment priorities preserve multiple candidates.
11. T356-011 Hidden scalar priority is rejected.
12. T356-012 Resource-bounded policy reports bounded scope.

## Group B — Conflict classification and diagnosis (T356-013–024)
13. T356-013 Direct contradiction requires same semantics and scope.
14. T356-014 Temporal mismatch is not mislabeled logical contradiction.
15. T356-015 Context/jurisdiction mismatch is isolated.
16. T356-016 Semantic-definition mismatch is surfaced.
17. T356-017 Entity identity merge error is diagnosed.
18. T356-018 Unit/method mismatch is diagnosed.
19. T356-019 Source disagreement preserves both lineages.
20. T356-020 Rule priority conflict is distinct from proposition conflict.
21. T356-021 Provenance gap is reported.
22. T356-022 Status conflict within same version is detected.
23. T356-023 Minimal inconsistent subset is validated under declared logic.
24. T356-024 Bounded diagnosis reports incomplete coverage.

## Group C — Dependency and propagation (T356-025–036)
25. T356-025 Direct dependent conclusion is identified.
26. T356-026 Transitive dependency closure includes distant descendants.
27. T356-027 Independent alternative derivation preserves conclusion support.
28. T356-028 Shared source across two derivations is not independent support.
29. T356-029 Lost support invalidates affected proof certificate.
30. T356-030 Invalidated proof is not treated as proposition refutation.
31. T356-031 Dependent explanation is marked for regeneration.
32. T356-032 Dependent decision is sent to owner review.
33. T356-033 Owner acknowledgements are tracked.
34. T356-034 Partial propagation is not reported complete.
35. T356-035 Cyclic dependency is detected and bounded.
36. T356-036 Historical-only descendants remain inspectable but not current support.

## Group D — Entrenchment, candidates and paraconsistency (T356-037–048)
37. T356-037 Explicit priority relation is applied as specified.
38. T356-038 Incomparable commitments are not arbitrarily ordered.
39. T356-039 Protected commitment requires authority and rationale.
40. T356-040 Multiple admissible successor states are preserved.
41. T356-041 Minimal-change dimensions are separately reported.
42. T356-042 Paraconsistent state retains conflicting claims.
43. T356-043 Conflicted claims do not trigger unrestricted explosion.
44. T356-044 Unresolved conflict cannot support unqualified conclusion.
45. T356-045 Local coherent context coexists with global conflict.
46. T356-046 Branch-local assumptions do not leak across contexts.
47. T356-047 Candidate comparison exposes unresolved tie.
48. T356-048 Policy change triggers re-evaluation of candidate selection.

## Group E — Temporal, source and model revision (T356-049–060)
49. T356-049 World-time and epistemic-time are distinct.
50. T356-050 Supersession preserves earlier valid-time claim.
51. T356-051 Late-arriving observation is handled by event time.
52. T356-052 Source correction preserves original citation and snapshot.
53. T356-053 Source retraction triggers dependent review.
54. T356-054 Correction to one source claim does not invalidate unrelated claims automatically.
55. T356-055 Rule version change triggers AL-442 recomputation.
56. T356-056 Ontology/type change triggers owner validation.
57. T356-057 Causal-model update is routed to canonical owner.
58. T356-058 Scientific theory change routes to AL-429.
59. T356-059 Semantic reinterpretation routes to AL-103/436.
60. T356-060 Physical observation history is not rewritten.

## Group F — Restoration, consolidation and branches (T356-061–072)
61. T356-061 Defeat-condition removal makes restoration eligible.
62. T356-062 Restoration blocked when independent defeater remains.
63. T356-063 Restoration uses current policy and current support.
64. T356-064 Consolidation identifies operation-order artifacts.
65. T356-065 Consolidation does not erase revision events.
66. T356-066 Branch divergence records common ancestor.
67. T356-067 Branch merge requires explicit policy.
68. T356-068 Shared evidence is deduplicated without deleting provenance.
69. T356-069 Unmergeable branches remain separate.
70. T356-070 Counterfactual branch does not mutate canonical world state.
71. T356-071 Branch-specific source interpretation remains scoped.
72. T356-072 Merge candidate retains unresolved conflict.

## Group G — Transaction, governance and reversibility (T356-073–084)
73. T356-073 Baseline version vector is captured.
74. T356-074 Concurrent update aborts or rebases transaction.
75. T356-075 Partial commit cannot appear atomic.
76. T356-076 Approval is required for governed canonical mutation.
77. T356-077 Approval scope mismatch blocks commit.
78. T356-078 Idempotent retry does not duplicate revision event.
79. T356-079 Abort preserves baseline and candidate audit.
80. T356-080 Committed revision emits version-bound notifications.
81. T356-081 Prior state is reconstructable within retention policy.
82. T356-082 Revision certificate detects tampering/missing links.
83. T356-083 Unauthorized owner mutation is rejected.
84. T356-084 Canonical stores are not duplicated by AL-443.

## Group H — Coherence, explanation and resource boundaries (T356-085–096)
85. T356-085 Coherence report declares scope and version.
86. T356-086 Local coherence is not claimed as global consistency.
87. T356-087 Revision explanation matches actual event and policy.
88. T356-088 Explanation includes retained and withdrawn commitments.
89. T356-089 Revision debt reports separate dimensions.
90. T356-090 Resource exhaustion returns PARTIAL/INCOMPLETE.
91. T356-091 Interrupted revision resumes from checkpoint.
92. T356-092 Resume revalidates baseline version.
93. T356-093 Executive sequencing remains AL-441-owned.
94. T356-094 Working-state storage remains AL-440-owned.
95. T356-095 Durable knowledge governance remains AL-413-owned.
96. T356-096 Belief revision is not represented as consciousness.

## Verdicts
PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. All scenarios start NOT_STARTED.


## Supplementary diagnostic localization and correction assurance scenarios

The 64 cross-owner scenarios DLCA-001…DLCA-064 are maintained in [EXP-443-DLCA](443_AL443_DIAGNOSTIC_LOCALIZATION_VALIDATION_PLAN.md). They test the composition of detection opportunity, first-observed divergence, competing diagnoses, causal/dependency evidence, identifiability, affected-footprint closure and correction/verification boundaries. They supplement T356-001…096; all DLCA scenarios remain NOT_STARTED.
