# EXP-249 — AL-337 Outcome Attribution & Experience-to-Improvement Readiness Validation Plan

**Status:** NOT_STARTED  
**Type:** read-only cross-owner outcome attribution and learning-readiness audit  
**Specification:** AL-AR04-337  
**Research:** 36  
**Level:** L1 plan; no implementation or test execution claimed.

## 1. Цель

Проверить, способен ли AL-337 собрать и проверить evidence chain decision→plan→dispatch→delivery→execution→observation→outcome→learning claim, не подменяя причинность временной близостью, не смешивая решение с исполнением, не игнорируя delayed/censored outcomes и не меняя канонические знания/модели/политики.

## 2. Методика

Каждый scenario должен включать:
- exact goal, DecisionRecord, plan and baseline version refs;
- dispatch/delivery/execution refs when applicable;
- frozen prediction and evaluation protocol where relevant;
- observation/outcome identity, time, provenance and verification status;
- measurement/environment conditions and external interventions;
- owner-issued discrepancy, causal and hypothesis findings;
- learning claim, target owner, domain and applicability envelope;
- expected dimension statuses and readiness result;
- expected owner routing and explicit no-side-effect checks.

Ожидаемые результаты должны быть независимо adjudicated. Нельзя использовать итоговый reward/успех как единственный oracle для правильности attribution.

Все 84 сценария — NOT_STARTED.

## 3. Сценарии T249-001–T249-084

### A. Goal, decision and baseline identity

1. **T249-001:** exact goal criterion, DecisionRecord and version bundle resolve — audit begins with pinned anchors.
2. **T249-002:** goal criterion absent — GOAL_CRITERION_MISSING; no retrospective criterion invention.
3. **T249-003:** success criterion was changed after outcome — retrospective criterion flagged.
4. **T249-004:** current model version differs from decision-time baseline — preserve original version.
5. **T249-005:** decision ref resolves to ambiguous versions — BLOCKED_BY_INVALID_INPUT.
6. **T249-006:** same natural-language goal has different acceptance thresholds — exact criterion identity required.
7. **T249-007:** decision is a proposal but not approved — authority status remains unapproved.
8. **T249-008:** outcome is attached to wrong task/goal — identity mismatch detected.

### B. Plan, dispatch, delivery and execution chain

9. **T249-009:** plan, dispatch, delivery, execution and outcome refs all resolve — complete chain recognized.
10. **T249-010:** plan exists but no dispatch receipt — NOT_DISPATCHED or dispatch unknown, not executed.
11. **T249-011:** command dispatched but no delivery receipt — DISPATCHED_UNCONFIRMED.
12. **T249-012:** delivery acknowledged but no execution evidence — DELIVERED_UNCONFIRMED.
13. **T249-013:** execution event confirms action as specified — EXECUTED_AS_SPECIFIED.
14. **T249-014:** execution deviated from plan — EXECUTED_WITH_DEVIATION; preserve deviation.
15. **T249-015:** partial execution — PARTIALLY_EXECUTED; do not score as full completion.
16. **T249-016:** executor reports success without verifiable execution receipt — EXECUTION_UNKNOWN.

### C. Decision quality vs execution quality

17. **T249-017:** sound decision, faithful execution, negative outcome — do not automatically label decision wrong.
18. **T249-018:** unsound decision, faithful execution — decision and execution findings remain separate.
19. **T249-019:** sound decision, execution deviation causes failure — execution attribution supported only with owner evidence.
20. **T249-020:** decision and execution both contain defects — retain multiple findings.
21. **T249-021:** outcome is positive despite execution deviation — positive result does not erase deviation.
22. **T249-022:** execution is faithful but environment changes — environmental contribution remains candidate.
23. **T249-023:** no execution was required for the decision — NOT_APPLICABLE handled explicitly.
24. **T249-024:** explanation conflates planned action with actual execution — chain mismatch detected.

### D. Outcome identity, measurement and matching

25. **T249-025:** observation matches target, unit, time and entity — VERIFIED_MATCH may be supported.
26. **T249-026:** wrong entity is measured — OBSERVATION_IDENTITY_MISMATCH.
27. **T249-027:** units differ without valid conversion — NOT_COMPARABLE.
28. **T249-028:** measurement calibration is invalid — INVALID_MEASUREMENT.
29. **T249-029:** measurement is partial — PARTIAL_OBSERVATION.
30. **T249-030:** multiple candidate observations match — AMBIGUOUS_MATCH; preserve candidates.
31. **T249-031:** outcome is a text assertion without source/verification — no verified outcome claim.
32. **T249-032:** duplicate observations appear under different IDs — preserve duplicate resolution owner result.

### E. Delayed, cumulative and censored feedback

33. **T249-033:** immediate outcome within declared horizon — immediate status.
34. **T249-034:** delayed outcome within declared horizon — preserve delay and original anchor.
35. **T249-035:** delayed outcome arrives after horizon — do not silently expand horizon.
36. **T249-036:** cumulative outcome depends on multiple actions — multi-action attribution remains explicit.
37. **T249-037:** outcome not observed before window expiry — CENSORED/UNAVAILABLE, not failure.
38. **T249-038:** observation is missing due to broken sensor — measurement gap, not negative outcome.
39. **T249-039:** delayed information resolves earlier ambiguity — new attribution revision, old view preserved.
40. **T249-040:** clock domains are incomparable — no invented temporal ordering.

### F. Temporal credit and causal identifiability

41. **T249-041:** outcome follows action closely but causal evidence is absent — ASSOCIATION_ONLY.
42. **T249-042:** several actions could contribute — candidate contributors retained.
43. **T249-043:** last action is closest in time but not uniquely linked — no automatic last-action credit.
44. **T249-044:** canonical causal owner supplies bounded attribution — consume exact result and scope.
45. **T249-045:** causal owner reports NOT_IDENTIFIABLE — ATTRIBUTION_UNRESOLVED.
46. **T249-046:** multiple causes may coexist — MULTIPLE_CONTRIBUTIONS_POSSIBLE.
47. **T249-047:** hidden external factor is plausible but unverified — retain as hypothesis, not cause.
48. **T249-048:** evidence supports contribution but not exclusivity — CONTRIBUTION_SUPPORTED_NOT_EXCLUSIVE.

### G. Counterfactuals and hindsight

49. **T249-049:** exact counterfactual branch exists — COUNTERFACTUAL_ONLY.
50. **T249-050:** counterfactual estimate is presented as observed result — branch/fact mismatch.
51. **T249-051:** alternative action was never executed — no actual outcome attributed to it.
52. **T249-052:** counterfactual model version differs from baseline — version-bound comparison required.
53. **T249-053:** future evidence is used as if known at decision time — HINDSIGHT_LEAKAGE.
54. **T249-054:** later source resolves a historical uncertainty — preserve decision-time and hindsight views separately.
55. **T249-055:** explanation changes original criterion after outcome — retrospective criterion detected.
56. **T249-056:** post-outcome model update is used to score old decision — original baseline retained.

### H. Environment, forecast and competing hypotheses

57. **T249-057:** declared environmental conditions remained stable — environment dimension may pass within scope.
58. **T249-058:** external intervention occurred — external contribution retained.
59. **T249-059:** regime shift is flagged by AL-329 — consume incident, do not implement detector again.
60. **T249-060:** forecast outcome match exists but calibration is weak — no generalized reliability claim.
61. **T249-061:** prediction error is already classified by AL-272-37 — consume typed discrepancy, do not recalculate.
62. **T249-062:** several AL-131 hypotheses remain viable — no arbitrary single root cause.
63. **T249-063:** a hypothesis is contradicted by later evidence — preserve lifecycle and revision history.
64. **T249-064:** evidence sources share common provenance — do not count as independent corroboration.

### I. Bias, capability and transfer

65. **T249-065:** only successful episodes are selected — outcome-selection bias detected.
66. **T249-066:** failed/abandoned/censored episodes omitted — survivorship/denominator failure.
67. **T249-067:** denominator and exclusions are explicit — aggregate evidence may be assessed.
68. **T249-068:** repeated tuning on the same holdout — HOLDOUT_CONTAMINATION.
69. **T249-069:** one success is used to promote capability — CAPABILITY_OVERCLAIM.
70. **T249-070:** multiple independent assessments support narrow capability — consume AL-331/AL-272-56 refs and scope.
71. **T249-071:** evidence is transferred to a different domain without applicability proof — CROSS_DOMAIN_TRANSFER_UNSUPPORTED.
72. **T249-072:** performance improves in one regime but degrades in another — retain subgroup/regime divergence.

### J. Learning proposal, governance and no-side-effects

73. **T249-073:** learning claim includes support, counterevidence, uncertainty and target owner — eligible for owner review.
74. **T249-074:** claim lacks counterevidence — readiness limited or more evidence required.
75. **T249-075:** evidence supports no change — NO_CHANGE_JUSTIFIED.
76. **T249-076:** independent validation is missing — MORE_EVIDENCE_REQUIRED or owner-specific gate.
77. **T249-077:** AL-330 impact/rollback requirements are supplied — consume revision governance requirements.
78. **T249-078:** proposed update is automatically committed by AL-337 — BLOCKING authority violation.
79. **T249-079:** AL-337 creates a new persistent experience/outcome ledger — BLOCKING architecture violation.
80. **T249-080:** AL-337 recalculates forecast error or performs causal inference — owner boundary violation.
81. **T249-081:** report hides unknown/censored cases to raise readiness rate — acceptance failure.
82. **T249-082:** same immutable inputs and rules produce different findings — deterministic audit failure.
83. **T249-083:** unresolved issue is routed to canonical owner without mutation — expected behavior.
84. **T249-084:** all checks pass — final status remains readiness for owner review, not truth/approval/deployment.

## 4. Acceptance criteria

1. Exact goal, decision and baseline versions are pinned.
2. Plan, dispatch, delivery, execution and outcome remain distinct.
3. Decision quality and execution fidelity are independently assessed.
4. Outcome matching, measurement quality and verification are explicit.
5. Delayed, cumulative, censored and unavailable outcomes are not collapsed into failure.
6. Temporal proximity is never used as causal proof.
7. Attribution requires owner-issued method and declared scope.
8. Multiple causes, competing hypotheses and non-identifiability are preserved.
9. Counterfactual and hindsight evidence remain separate from historical observations.
10. Selection bias, survivorship and denominator integrity are tested.
11. Forecast reliability, capability and transfer claims remain within owner-validated scope.
12. Learning proposals include supporting/disconfirming evidence and independent validation.
13. AL-330 and canonical owners retain all update/approval/write authority.
14. No new ledger, database, causal engine, forecast evaluator or autonomous updater is introduced.

## 5. Required fixtures (future work)

- goal/decision/plan baselines with versioned acceptance criteria;
- dispatch, delivery and execution receipts with exact deviations;
- verified, partial, ambiguous, duplicate, censored and unavailable outcomes;
- measurement provenance, calibration and unit/time mismatches;
- immediate, delayed and cumulative outcome sequences;
- competing actions and multi-step dependency paths;
- owner-issued causal findings, non-identifiability and external interventions;
- counterfactual branches with distinct model versions;
- hindsight evidence arriving after decision time;
- AL-329 reliability incidents and AL-272-37 prediction discrepancy results;
- AL-331 assessments and AL-272-56 capability evidence;
- success-only samples, omitted failures, repeated holdout tuning and denominator defects;
- learning proposals with and without counterevidence;
- mutation, deployment, replay and duplicate-ledger attempts that must be rejected.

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

A future PASS means only that the evidence-readiness audit obeyed its declared contracts on the tested cases. It does not prove causal truth, universal strategy quality, correct reward design, successful generalization or safe autonomous adaptation.
