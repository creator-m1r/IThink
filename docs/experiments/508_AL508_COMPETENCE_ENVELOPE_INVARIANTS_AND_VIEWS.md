# AL-508 — Инварианты и read-only представления

**Статус:** L1; документальные контракты. **Правило:** не упрощать и не терять provenance.  
**Нумерация:** INV508-001–INV508-120.

## 1. Инварианты

1. **INV508-001 — Identity and provenance.** Every claim is bound to an immutable owner revision and provenance reference.

2. **INV508-002 — Identity and provenance.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

3. **INV508-003 — Identity and provenance.** The claim scope is limited to the exact task family, conditions and evaluator contract.

4. **INV508-004 — Identity and provenance.** A self-reported result cannot independently establish the competence it reports.

5. **INV508-005 — Identity and provenance.** Repeated or dependent observations do not inflate effective sample size.

6. **INV508-006 — Identity and provenance.** A status transition requires a recorded reason, evidence and authorized owner.

7. **INV508-007 — Target definition.** Every claim is bound to an immutable owner revision and provenance reference.

8. **INV508-008 — Target definition.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

9. **INV508-009 — Target definition.** The claim scope is limited to the exact task family, conditions and evaluator contract.

10. **INV508-010 — Target definition.** A self-reported result cannot independently establish the competence it reports.

11. **INV508-011 — Target definition.** Repeated or dependent observations do not inflate effective sample size.

12. **INV508-012 — Target definition.** A status transition requires a recorded reason, evidence and authorized owner.

13. **INV508-013 — Evidence quality.** Every claim is bound to an immutable owner revision and provenance reference.

14. **INV508-014 — Evidence quality.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

15. **INV508-015 — Evidence quality.** The claim scope is limited to the exact task family, conditions and evaluator contract.

16. **INV508-016 — Evidence quality.** A self-reported result cannot independently establish the competence it reports.

17. **INV508-017 — Evidence quality.** Repeated or dependent observations do not inflate effective sample size.

18. **INV508-018 — Evidence quality.** A status transition requires a recorded reason, evidence and authorized owner.

19. **INV508-019 — Evaluator independence.** Every claim is bound to an immutable owner revision and provenance reference.

20. **INV508-020 — Evaluator independence.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

21. **INV508-021 — Evaluator independence.** The claim scope is limited to the exact task family, conditions and evaluator contract.

22. **INV508-022 — Evaluator independence.** A self-reported result cannot independently establish the competence it reports.

23. **INV508-023 — Evaluator independence.** Repeated or dependent observations do not inflate effective sample size.

24. **INV508-024 — Evaluator independence.** A status transition requires a recorded reason, evidence and authorized owner.

25. **INV508-025 — Sampling integrity.** Every claim is bound to an immutable owner revision and provenance reference.

26. **INV508-026 — Sampling integrity.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

27. **INV508-027 — Sampling integrity.** The claim scope is limited to the exact task family, conditions and evaluator contract.

28. **INV508-028 — Sampling integrity.** A self-reported result cannot independently establish the competence it reports.

29. **INV508-029 — Sampling integrity.** Repeated or dependent observations do not inflate effective sample size.

30. **INV508-030 — Sampling integrity.** A status transition requires a recorded reason, evidence and authorized owner.

31. **INV508-031 — Negative evidence.** Every claim is bound to an immutable owner revision and provenance reference.

32. **INV508-032 — Negative evidence.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

33. **INV508-033 — Negative evidence.** The claim scope is limited to the exact task family, conditions and evaluator contract.

34. **INV508-034 — Negative evidence.** A self-reported result cannot independently establish the competence it reports.

35. **INV508-035 — Negative evidence.** Repeated or dependent observations do not inflate effective sample size.

36. **INV508-036 — Negative evidence.** A status transition requires a recorded reason, evidence and authorized owner.

37. **INV508-037 — Competence atom.** Every claim is bound to an immutable owner revision and provenance reference.

38. **INV508-038 — Competence atom.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

39. **INV508-039 — Competence atom.** The claim scope is limited to the exact task family, conditions and evaluator contract.

40. **INV508-040 — Competence atom.** A self-reported result cannot independently establish the competence it reports.

41. **INV508-041 — Competence atom.** Repeated or dependent observations do not inflate effective sample size.

42. **INV508-042 — Competence atom.** A status transition requires a recorded reason, evidence and authorized owner.

43. **INV508-043 — Skill graph.** Every claim is bound to an immutable owner revision and provenance reference.

44. **INV508-044 — Skill graph.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

45. **INV508-045 — Skill graph.** The claim scope is limited to the exact task family, conditions and evaluator contract.

46. **INV508-046 — Skill graph.** A self-reported result cannot independently establish the competence it reports.

47. **INV508-047 — Skill graph.** Repeated or dependent observations do not inflate effective sample size.

48. **INV508-048 — Skill graph.** A status transition requires a recorded reason, evidence and authorized owner.

49. **INV508-049 — Performance dimensions.** Every claim is bound to an immutable owner revision and provenance reference.

50. **INV508-050 — Performance dimensions.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

51. **INV508-051 — Performance dimensions.** The claim scope is limited to the exact task family, conditions and evaluator contract.

52. **INV508-052 — Performance dimensions.** A self-reported result cannot independently establish the competence it reports.

53. **INV508-053 — Performance dimensions.** Repeated or dependent observations do not inflate effective sample size.

54. **INV508-054 — Performance dimensions.** A status transition requires a recorded reason, evidence and authorized owner.

55. **INV508-055 — Support level.** Every claim is bound to an immutable owner revision and provenance reference.

56. **INV508-056 — Support level.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

57. **INV508-057 — Support level.** The claim scope is limited to the exact task family, conditions and evaluator contract.

58. **INV508-058 — Support level.** A self-reported result cannot independently establish the competence it reports.

59. **INV508-059 — Support level.** Repeated or dependent observations do not inflate effective sample size.

60. **INV508-060 — Support level.** A status transition requires a recorded reason, evidence and authorized owner.

61. **INV508-061 — Prerequisite closure.** Every claim is bound to an immutable owner revision and provenance reference.

62. **INV508-062 — Prerequisite closure.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

63. **INV508-063 — Prerequisite closure.** The claim scope is limited to the exact task family, conditions and evaluator contract.

64. **INV508-064 — Prerequisite closure.** A self-reported result cannot independently establish the competence it reports.

65. **INV508-065 — Prerequisite closure.** Repeated or dependent observations do not inflate effective sample size.

66. **INV508-066 — Prerequisite closure.** A status transition requires a recorded reason, evidence and authorized owner.

67. **INV508-067 — Envelope boundaries.** Every claim is bound to an immutable owner revision and provenance reference.

68. **INV508-068 — Envelope boundaries.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

69. **INV508-069 — Envelope boundaries.** The claim scope is limited to the exact task family, conditions and evaluator contract.

70. **INV508-070 — Envelope boundaries.** A self-reported result cannot independently establish the competence it reports.

71. **INV508-071 — Envelope boundaries.** Repeated or dependent observations do not inflate effective sample size.

72. **INV508-072 — Envelope boundaries.** A status transition requires a recorded reason, evidence and authorized owner.

73. **INV508-073 — Uncertainty and calibration.** Every claim is bound to an immutable owner revision and provenance reference.

74. **INV508-074 — Uncertainty and calibration.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

75. **INV508-075 — Uncertainty and calibration.** The claim scope is limited to the exact task family, conditions and evaluator contract.

76. **INV508-076 — Uncertainty and calibration.** A self-reported result cannot independently establish the competence it reports.

77. **INV508-077 — Uncertainty and calibration.** Repeated or dependent observations do not inflate effective sample size.

78. **INV508-078 — Uncertainty and calibration.** A status transition requires a recorded reason, evidence and authorized owner.

79. **INV508-079 — Temporal validity.** Every claim is bound to an immutable owner revision and provenance reference.

80. **INV508-080 — Temporal validity.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

81. **INV508-081 — Temporal validity.** The claim scope is limited to the exact task family, conditions and evaluator contract.

82. **INV508-082 — Temporal validity.** A self-reported result cannot independently establish the competence it reports.

83. **INV508-083 — Temporal validity.** Repeated or dependent observations do not inflate effective sample size.

84. **INV508-084 — Temporal validity.** A status transition requires a recorded reason, evidence and authorized owner.

85. **INV508-085 — Conflict preservation.** Every claim is bound to an immutable owner revision and provenance reference.

86. **INV508-086 — Conflict preservation.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

87. **INV508-087 — Conflict preservation.** The claim scope is limited to the exact task family, conditions and evaluator contract.

88. **INV508-088 — Conflict preservation.** A self-reported result cannot independently establish the competence it reports.

89. **INV508-089 — Conflict preservation.** Repeated or dependent observations do not inflate effective sample size.

90. **INV508-090 — Conflict preservation.** A status transition requires a recorded reason, evidence and authorized owner.

91. **INV508-091 — Transfer hypothesis.** Every claim is bound to an immutable owner revision and provenance reference.

92. **INV508-092 — Transfer hypothesis.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

93. **INV508-093 — Transfer hypothesis.** The claim scope is limited to the exact task family, conditions and evaluator contract.

94. **INV508-094 — Transfer hypothesis.** A self-reported result cannot independently establish the competence it reports.

95. **INV508-095 — Transfer hypothesis.** Repeated or dependent observations do not inflate effective sample size.

96. **INV508-096 — Transfer hypothesis.** A status transition requires a recorded reason, evidence and authorized owner.

97. **INV508-097 — Transfer validation.** Every claim is bound to an immutable owner revision and provenance reference.

98. **INV508-098 — Transfer validation.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

99. **INV508-099 — Transfer validation.** The claim scope is limited to the exact task family, conditions and evaluator contract.

100. **INV508-100 — Transfer validation.** A self-reported result cannot independently establish the competence it reports.

101. **INV508-101 — Transfer validation.** Repeated or dependent observations do not inflate effective sample size.

102. **INV508-102 — Transfer validation.** A status transition requires a recorded reason, evidence and authorized owner.

103. **INV508-103 — Readiness and authorization.** Every claim is bound to an immutable owner revision and provenance reference.

104. **INV508-104 — Readiness and authorization.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

105. **INV508-105 — Readiness and authorization.** The claim scope is limited to the exact task family, conditions and evaluator contract.

106. **INV508-106 — Readiness and authorization.** A self-reported result cannot independently establish the competence it reports.

107. **INV508-107 — Readiness and authorization.** Repeated or dependent observations do not inflate effective sample size.

108. **INV508-108 — Readiness and authorization.** A status transition requires a recorded reason, evidence and authorized owner.

109. **INV508-109 — Governance and update.** Every claim is bound to an immutable owner revision and provenance reference.

110. **INV508-110 — Governance and update.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

111. **INV508-111 — Governance and update.** The claim scope is limited to the exact task family, conditions and evaluator contract.

112. **INV508-112 — Governance and update.** A self-reported result cannot independently establish the competence it reports.

113. **INV508-113 — Governance and update.** Repeated or dependent observations do not inflate effective sample size.

114. **INV508-114 — Governance and update.** A status transition requires a recorded reason, evidence and authorized owner.

115. **INV508-115 — Audit and lifecycle.** Every claim is bound to an immutable owner revision and provenance reference.

116. **INV508-116 — Audit and lifecycle.** Missing or unknown evidence is never silently converted into success, failure, zero or neutral.

117. **INV508-117 — Audit and lifecycle.** The claim scope is limited to the exact task family, conditions and evaluator contract.

118. **INV508-118 — Audit and lifecycle.** A self-reported result cannot independently establish the competence it reports.

119. **INV508-119 — Audit and lifecycle.** Repeated or dependent observations do not inflate effective sample size.

120. **INV508-120 — Audit and lifecycle.** A status transition requires a recorded reason, evidence and authorized owner.

## 2. Read-only views

### EV508-V01 — Competence map
Current competence atoms and scoped states with evidence counts and owner revisions.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V02 — Evidence ledger
Immutable positive, negative, partial, censored and conflicting evidence references.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V03 — Applicability envelope
In-scope, qualified, extrapolation and out-of-scope conditions.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V04 — Prerequisite closure
Prerequisite graph, satisfied/unsatisfied/unknown nodes and dependency cycles.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V05 — Performance profile
Separate correctness, completeness, robustness, explanation, verification, retention and fluency dimensions.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V06 — Transfer ledger
Source/target domains, transfer class, structural mapping, hypothesis and falsification criteria.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V07 — Probe results
Pre-registered target probes, controls, evaluator, outcomes and uncertainty.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V08 — Calibration alignment
Confidence calibration evidence joined to performance evidence without conflating them.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V09 — Readiness report
Scoped capability response, constraints, missing prerequisites and required checks.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

### EV508-V10 — Lifecycle audit
Revision history, owner receipts, expiry, reopen triggers and unresolved obligations.

**Ограничения:** view не является write authority; отображает source revision, freshness, permissions, uncertainty, missingness и конфликтующие evidence. Недоступные записи не трактуются как отсутствующие.

## 3. Общие правила представлений

1. Все строки ссылаются на канонический owner record и immutable revision.
2. Derived aggregates воспроизводимы и раскрывают формулу, знаменатель и exclusions.
3. Permission filtering не раскрывает restricted evidence; inaccessible не означает absent.
4. Snapshot фиксирует event time и ingestion time отдельно.
5. Любая read model помечает provisional/verified/contested/expired state.
6. View не меняет competence state, readiness, authorization или learning trajectory.


## AL508-CSEA-001 — Compositional Skill Evidence Assurance

Adds **108 normative invariants across nine groups** and **18 read-only projections**. These projections are assessment-local views over canonical AL-508 competence dossiers, AL-588 skill versions, AL-630 formal contract evidence, AL-423 directional interface findings and other owner-native records; they do not create a second skill registry or composition engine.

- **CSEA-V01: CompositionAssessmentScope.**
- **CSEA-V02: PinnedComponentSkillContractInventory.**
- **CSEA-V03: ComponentCompetenceEvidenceMap.**
- **CSEA-V04: TypedSkillCompositionTopology.**
- **CSEA-V05: PreconditionPostconditionContinuity.**
- **CSEA-V06: DirectionalHandoffCompatibilityMatrix.**
- **CSEA-V07: InvariantAndGuaranteeCoverage.**
- **CSEA-V08: CompositeResourceAndTemporalEnvelope.**
- **CSEA-V09: CompositeEffectsAndPermissionMatrix.**
- **CSEA-V10: FailurePropagationAndSafeStopMap.**
- **CSEA-V11: ConcurrencyAndInterferenceAssessment.**
- **CSEA-V12: CompositeEvaluationDesignAndResults.**
- **CSEA-V13: ComponentAndCompositeRegressionMatrix.**
- **CSEA-V14: TransferAndApplicabilityEnvelope.**
- **CSEA-V15: CompositeCompetenceReadinessAssessment.**
- **CSEA-V16: UnresolvedAssumptionsAndProofObligations.**
- **CSEA-V17: OwnerHandoffAndGovernanceReceipts.**
- **CSEA-V18: CompositionalSkillEvidenceDossier.**

The full invariant set is in `docs/architecture/00AR-04_AL-AR04-508_COMPOSITIONAL_SKILL_EVIDENCE_ASSURANCE.md`; 81 prospective scenarios CSEA-001…CSEA-081 are in `docs/experiments/508_AL508_COMPOSITIONAL_SKILL_EVIDENCE_VALIDATION_PLAN.md`, all NOT_STARTED.
