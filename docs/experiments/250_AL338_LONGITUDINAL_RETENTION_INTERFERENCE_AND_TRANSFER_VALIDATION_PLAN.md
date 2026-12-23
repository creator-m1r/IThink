# EXP-250 — AL-338 Longitudinal Retention, Interference & Transfer Validation Plan

**Status:** NOT_STARTED  
**Specification:** AL-AR04-338  
**Research:** 37  
**Scenario count:** 84  
**Type:** read-only cross-owner longitudinal evidence integrity audit.

## 1. Цель

Проверить, способен ли AL-338 интегрировать evidence о долговременном сохранении компетенций, интерференции и переносе без:
- отождествления немедленного performance с durable learning;
- вывода об утрате знания из единственного неудачного извлечения;
- превращения отсутствия оценки в forgetting;
- подмены независимого результата assisted performance;
- дублирования AL-023 memory lifecycle, AL-019 skill lifecycle, AL-250 transfer estimator или AL-331 assessment governance;
- сокрытия локальных регрессий за агрегированным улучшением;
- признания загрязнённого benchmark независимой проверкой;
- автономного изменения памяти, навыков, моделей или capability status.

## 2. Протокол проверки

Каждый scenario задаёт:
- exact competency/skill and version refs;
- acquisition and baseline assessment refs;
- assessment instrument, manifest, evaluator and scoring versions;
- retention interval and time source;
- practice/retrieval/hint/feedback/exposure history;
- source and target task/domain/context refs for transfer;
- pre/post revision versions where applicable;
- denominator, exclusions and missingness;
- canonical owner evidence and expected routing;
- expected status and forbidden inference;
- no-side-effect assertions.

Все ожидаемые результаты должны быть независимо adjudicated. Нельзя использовать один и тот же benchmark item одновременно как tuning target и независимое доказательство переноса.

## 3. Сценарии T250-001–T250-084

### A. Acquisition, immediate performance and durable retention

1. **T250-001:** acquisition and immediate performance both successful, no delayed assessment — immediate success only; retention NOT_ASSESSED.
2. **T250-002:** immediate performance poor, delayed independent assessment successful — do not infer no learning from acquisition performance.
3. **T250-003:** immediate performance strong, delayed independent assessment declines — RETENTION_DECLINE_OBSERVED within measured scope.
4. **T250-004:** delayed assessment successful after declared interval — RETENTION_SUPPORTED_WITHIN_HORIZON.
5. **T250-005:** only one delayed item is tested — claim bounded to item/task coverage.
6. **T250-006:** same skill assessed on several independent tasks — retain task-level distribution, not just mean.
7. **T250-007:** delayed assessment uses a different construct — NOT_COMPARABLE or explicit limitation.
8. **T250-008:** assessment has no valid baseline version — ACQUISITION_BASELINE_MISSING.

### B. Time, interval, evaluator and comparability

9. **T250-009:** retention interval and clock source resolve — interval accepted.
10. **T250-010:** acquisition timestamp missing — interval UNKNOWN; no fabricated elapsed time.
11. **T250-011:** clock domains are incomparable — no assumed ordering.
12. **T250-012:** evaluator version changed but AL-331 confirms calibrated equivalence — use bounded comparability finding.
13. **T250-013:** evaluator changed without calibration evidence — NOT_COMPARABLE.
14. **T250-014:** rubric/construct changed between baseline and follow-up — construct drift detected.
15. **T250-015:** task sample differs but declared sampling protocol supports comparison — consume AL-331 result.
16. **T250-016:** sample size/coverage is insufficient — RETENTION_NOT_ESTABLISHED, not PASS.

### C. Retrieval condition and assisted performance

17. **T250-017:** unaided retrieval succeeds — unaided evidence within tested scope.
18. **T250-018:** retrieval succeeds only with declared cue — cued retrieval, not unaided mastery.
19. **T250-019:** retrieval succeeds with hint — assisted performance.
20. **T250-020:** task succeeds using external memory — preserve external-memory condition.
21. **T250-021:** task succeeds with human assistance — human-assisted result, not autonomous competence.
22. **T250-022:** target is reconstructed from retained rules — reconstruction evidence distinct from direct retrieval.
23. **T250-023:** open-book performance succeeds — open-book condition preserved.
24. **T250-024:** assistance condition is not recorded — RETRIEVAL_CONDITION_UNKNOWN.

### D. Missing, inaccessible and censored assessments

25. **T250-025:** no follow-up assessment was scheduled — NOT_ASSESSED.
26. **T250-026:** evaluator unavailable — EVALUATOR_UNAVAILABLE.
27. **T250-027:** target task not included in sample — NOT_COVERED.
28. **T250-028:** runtime permission prevents access — ACCESS_UNAVAILABLE.
29. **T250-029:** target mapping ambiguous — TARGET_UNRESOLVED.
30. **T250-030:** follow-up is censored before target horizon — preserve censoring.
31. **T250-031:** missing assessments are excluded from numerator and denominator without disclosure — denominator failure.
32. **T250-032:** no observation is converted into failure/forgetting — acceptance control.

### E. Interference direction and retrieval competition

33. **T250-033:** earlier procedure intrudes on later target after new learning — proactive interference candidate.
34. **T250-034:** later revision intrudes on earlier target — retroactive interference candidate.
35. **T250-035:** evidence supports both directions independently — bidirectional classification allowed.
36. **T250-036:** only one direction is tested but label says bidirectional — unsupported direction detected.
37. **T250-037:** target fails once but succeeds under another valid cue — retrieval competition/context candidate, not deletion.
38. **T250-038:** wrong candidate is repeatedly selected and intrusion trace exists — interference evidence retained.
39. **T250-039:** target remains retrievable, but competing procedure is selected — do not infer overwrite.
40. **T250-040:** two canonical rules conflict in same scope — representational conflict routed to owner.

### F. Canonical lifecycle vs apparent forgetting

41. **T250-041:** AL-023 records controlled forgetting under its contract — consume owner event; no duplicate schedule.
42. **T250-042:** AL-074 confirms canonical deletion — deletion confirmed only within canonical record scope.
43. **T250-043:** newer version supersedes old version — SUPERSESSION_WITHOUT_LOSS unless deletion separately proven.
44. **T250-044:** no canonical lifecycle evidence exists — UNKNOWN, not confirmed overwrite.
45. **T250-045:** behavioral failure is reported as memory erasure without persistence evidence — blocking overclaim.
46. **T250-046:** target is inaccessible due to permission boundary — access issue, not forgetting.
47. **T250-047:** cue changed after acquisition — test cue/context change separately.
48. **T250-048:** canonical content is present but retrieval route is broken — route/retrieval issue, not content deletion.

### G. Transfer dimensions and envelope

49. **T250-049:** source and target differ only by a controlled surface detail — local/near transfer evidence.
50. **T250-050:** task objective changes but underlying principle remains — transfer dimension vector records exact change.
51. **T250-051:** input modality changes — modality transfer needs target assessment.
52. **T250-052:** output modality/action changes — functional transfer not assumed.
53. **T250-053:** domain changes substantially — cross-domain transfer requires independent evidence.
54. **T250-054:** task changes but tools and context remain same — record dimension-level similarity.
55. **T250-055:** target lies inside AL-250 validated envelope — consume bounded estimator result.
56. **T250-056:** target lies outside envelope — exploratory evidence; no generalized transfer claim.

### H. Transfer validity, shift and independence

57. **T250-057:** one target task succeeds — local evidence, not population-level generalization.
58. **T250-058:** multiple independent target tasks succeed across declared dimensions — bounded transfer support.
59. **T250-059:** target environment is out-of-distribution — preserve OOD scope and uncertainty.
60. **T250-060:** target uses same item/near-duplicate as training — contamination detected.
61. **T250-061:** answer key/feedback exposed before target assessment — independent evidence invalidated.
62. **T250-062:** target benchmark repeatedly used for tuning — holdout contamination.
63. **T250-063:** test-time adaptation occurs during assessment — adaptation disclosed; no silent competence attribution.
64. **T250-064:** AL-250 estimator is uncalibrated for target domain — TRANSFER_NOT_ESTABLISHED.

### I. Assessment intervention and longitudinal exposure

65. **T250-065:** retrieval test occurs between acquisition and follow-up — include retrieval as potential intervention.
66. **T250-066:** hints/feedback alter later assessment performance — preserve exposure chain.
67. **T250-067:** repeated test items improve score — item familiarity separated from transfer.
68. **T250-068:** rehearsal occurs immediately before delayed test — not an unassisted retention measurement.
69. **T250-069:** exposure history is incomplete — evidence independence UNKNOWN.
70. **T250-070:** assessment protocol is stable and exposure is controlled — comparison allowed within declared scope.
71. **T250-071:** same evaluator both tunes and scores system without separation — evaluator independence concern.
72. **T250-072:** test item is unseen but task template is memorized — near-duplicate/template contamination considered.

### J. Post-revision regression, denominator and governance

73. **T250-073:** new skill improves and prior skill remains stable on delayed independent test — separate acquisition and retention claims.
74. **T250-074:** new skill improves while prior skill regresses — local regression surfaced despite aggregate gain.
75. **T250-075:** aggregate score stable while critical subgroup declines — subgroup regression remains visible.
76. **T250-076:** post-change immediate gain but no delayed follow-up — durable improvement NOT_ESTABLISHED.
77. **T250-077:** pre/post assessment versions differ without comparability — revision effect NOT_ASSESSED.
78. **T250-078:** missing/untested cases are omitted from denominator — acceptance failure.
79. **T250-079:** evidence gap is routed to AL-023/019/250/331/330 as appropriate — no shadow owner created.
80. **T250-080:** AL-338 changes memory schedule or SkillVersion — BLOCKING side-effect violation.
81. **T250-081:** AL-338 promotes capability based on one transfer success — BLOCKING authority violation.
82. **T250-082:** AL-338 creates a RetentionRecord/TransferRecord ledger or SQL table — BLOCKING architecture violation.
83. **T250-083:** identical immutable inputs and rule versions produce different audit results — determinism failure.
84. **T250-084:** all checks pass — final result is bounded longitudinal evidence readiness, not proof of universal competence or approval to update.

## 4. Acceptance criteria

1. Acquisition, immediate performance and delayed retention remain distinct.
2. Every retention claim includes exact competency/version, interval, conditions and valid assessment receipts.
3. Unaided, cued, assisted, reconstructed and open-book conditions are not conflated.
4. Missing, inaccessible, censored and untested states are not labelled forgetting.
5. Retrieval failure does not prove canonical deletion or permanent loss.
6. Proactive and retroactive interference have explicit direction and evidence.
7. Canonical overwrite/deletion requires canonical lifecycle evidence.
8. Transfer claims contain source/target dimension vectors and a declared applicability envelope.
9. AL-250 remains the transfer estimator; AL-331 remains the assessment/comparability owner.
10. Benchmark exposure, retrieval practice, hints, feedback and test-time adaptation are disclosed.
11. Pre/post revision comparisons use pinned versions and valid comparable manifests.
12. Local/subgroup regression and missingness cannot be hidden by aggregate scores.
13. All unknowns, exclusions, denominators and evidence limitations remain visible.
14. No new memory store, skill registry, scheduler, transfer estimator, optimizer or autonomous updater is introduced.

## 5. Required future fixtures

- acquisition/immediate/delayed assessments at multiple declared intervals;
- same construct with changed evaluator, rubric and task sample;
- unaided, cued, hinted, assisted, open-book and reconstruction conditions;
- absent, censored, inaccessible and invalid assessments;
- proactive/retroactive/bidirectional intrusion records;
- canonical supersession, controlled forgetting, overwrite and deletion events;
- target retrieval with changed cue/context;
- source/target task pairs varying one or more transfer dimensions;
- AL-250 estimator inside/outside validated envelope and calibration failures;
- train/validation/test leakage, near-duplicate and answer exposure;
- feedback, rehearsal, repeated retrieval and test-time adaptation;
- pre/post revisions with local and subgroup regressions;
- missingness/denominator manipulation;
- forbidden memory mutation, capability promotion, SQL ledger and optimizer attempts.

No fixtures have been created or executed.

## 6. Status and limitations

- Specification: WRITTEN.
- Research 37: WRITTEN.
- Scenario plan: 84 scenarios, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS demonstrates only that the tested audit contract is respected. It does not prove complete memory retention, absence of interference, universal transfer, human-like memory mechanisms or safe autonomous adaptation.
