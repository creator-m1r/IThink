# AL-509 — Инварианты и read-only диагностические представления

**Статус:** L1. Все 100 инвариантов — нормативные требования к будущей реализации, не результаты runtime-проверки.

## 1. Инварианты INV509-001–INV509-100

1. **INV509-001 — Case identity and lineage.** Every diagnostic conclusion references the immutable originating episode and source revision.

2. **INV509-002 — Case identity and lineage.** An unknown field remains unknown and cannot be silently replaced with a default success value.

3. **INV509-003 — Case identity and lineage.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

4. **INV509-004 — Case identity and lineage.** Observation time, event time, ingestion time and decision time remain distinct.

5. **INV509-005 — Case identity and lineage.** A symptom is not promoted to a cause without a declared inference path.

6. **INV509-006 — Criterion validity.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

7. **INV509-007 — Criterion validity.** Every diagnostic conclusion references the immutable originating episode and source revision.

8. **INV509-008 — Criterion validity.** An unknown field remains unknown and cannot be silently replaced with a default success value.

9. **INV509-009 — Criterion validity.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

10. **INV509-010 — Criterion validity.** Observation time, event time, ingestion time and decision time remain distinct.

11. **INV509-011 — Observation integrity.** A symptom is not promoted to a cause without a declared inference path.

12. **INV509-012 — Observation integrity.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

13. **INV509-013 — Observation integrity.** Every diagnostic conclusion references the immutable originating episode and source revision.

14. **INV509-014 — Observation integrity.** An unknown field remains unknown and cannot be silently replaced with a default success value.

15. **INV509-015 — Observation integrity.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

16. **INV509-016 — Temporal order.** Observation time, event time, ingestion time and decision time remain distinct.

17. **INV509-017 — Temporal order.** A symptom is not promoted to a cause without a declared inference path.

18. **INV509-018 — Temporal order.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

19. **INV509-019 — Temporal order.** Every diagnostic conclusion references the immutable originating episode and source revision.

20. **INV509-020 — Temporal order.** An unknown field remains unknown and cannot be silently replaced with a default success value.

21. **INV509-021 — Context completeness.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

22. **INV509-022 — Context completeness.** Observation time, event time, ingestion time and decision time remain distinct.

23. **INV509-023 — Context completeness.** A symptom is not promoted to a cause without a declared inference path.

24. **INV509-024 — Context completeness.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

25. **INV509-025 — Context completeness.** Every diagnostic conclusion references the immutable originating episode and source revision.

26. **INV509-026 — Symptom/cause separation.** An unknown field remains unknown and cannot be silently replaced with a default success value.

27. **INV509-027 — Symptom/cause separation.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

28. **INV509-028 — Symptom/cause separation.** Observation time, event time, ingestion time and decision time remain distinct.

29. **INV509-029 — Symptom/cause separation.** A symptom is not promoted to a cause without a declared inference path.

30. **INV509-030 — Symptom/cause separation.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

31. **INV509-031 — Hypothesis diversity.** Every diagnostic conclusion references the immutable originating episode and source revision.

32. **INV509-032 — Hypothesis diversity.** An unknown field remains unknown and cannot be silently replaced with a default success value.

33. **INV509-033 — Hypothesis diversity.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

34. **INV509-034 — Hypothesis diversity.** Observation time, event time, ingestion time and decision time remain distinct.

35. **INV509-035 — Hypothesis diversity.** A symptom is not promoted to a cause without a declared inference path.

36. **INV509-036 — Causal identifiability.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

37. **INV509-037 — Causal identifiability.** Every diagnostic conclusion references the immutable originating episode and source revision.

38. **INV509-038 — Causal identifiability.** An unknown field remains unknown and cannot be silently replaced with a default success value.

39. **INV509-039 — Causal identifiability.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

40. **INV509-040 — Causal identifiability.** Observation time, event time, ingestion time and decision time remain distinct.

41. **INV509-041 — Multi-cause preservation.** A symptom is not promoted to a cause without a declared inference path.

42. **INV509-042 — Multi-cause preservation.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

43. **INV509-043 — Multi-cause preservation.** Every diagnostic conclusion references the immutable originating episode and source revision.

44. **INV509-044 — Multi-cause preservation.** An unknown field remains unknown and cannot be silently replaced with a default success value.

45. **INV509-045 — Multi-cause preservation.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

46. **INV509-046 — Test design.** Observation time, event time, ingestion time and decision time remain distinct.

47. **INV509-047 — Test design.** A symptom is not promoted to a cause without a declared inference path.

48. **INV509-048 — Test design.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

49. **INV509-049 — Test design.** Every diagnostic conclusion references the immutable originating episode and source revision.

50. **INV509-050 — Test design.** An unknown field remains unknown and cannot be silently replaced with a default success value.

51. **INV509-051 — Intervention authorization.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

52. **INV509-052 — Intervention authorization.** Observation time, event time, ingestion time and decision time remain distinct.

53. **INV509-053 — Intervention authorization.** A symptom is not promoted to a cause without a declared inference path.

54. **INV509-054 — Intervention authorization.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

55. **INV509-055 — Intervention authorization.** Every diagnostic conclusion references the immutable originating episode and source revision.

56. **INV509-056 — Evidence independence.** An unknown field remains unknown and cannot be silently replaced with a default success value.

57. **INV509-057 — Evidence independence.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

58. **INV509-058 — Evidence independence.** Observation time, event time, ingestion time and decision time remain distinct.

59. **INV509-059 — Evidence independence.** A symptom is not promoted to a cause without a declared inference path.

60. **INV509-060 — Evidence independence.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

61. **INV509-061 — Owner routing.** Every diagnostic conclusion references the immutable originating episode and source revision.

62. **INV509-062 — Owner routing.** An unknown field remains unknown and cannot be silently replaced with a default success value.

63. **INV509-063 — Owner routing.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

64. **INV509-064 — Owner routing.** Observation time, event time, ingestion time and decision time remain distinct.

65. **INV509-065 — Owner routing.** A symptom is not promoted to a cause without a declared inference path.

66. **INV509-066 — Correction scope.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

67. **INV509-067 — Correction scope.** Every diagnostic conclusion references the immutable originating episode and source revision.

68. **INV509-068 — Correction scope.** An unknown field remains unknown and cannot be silently replaced with a default success value.

69. **INV509-069 — Correction scope.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

70. **INV509-070 — Correction scope.** Observation time, event time, ingestion time and decision time remain distinct.

71. **INV509-071 — Rollback obligations.** A symptom is not promoted to a cause without a declared inference path.

72. **INV509-072 — Rollback obligations.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

73. **INV509-073 — Rollback obligations.** Every diagnostic conclusion references the immutable originating episode and source revision.

74. **INV509-074 — Rollback obligations.** An unknown field remains unknown and cannot be silently replaced with a default success value.

75. **INV509-075 — Rollback obligations.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

76. **INV509-076 — Verification independence.** Observation time, event time, ingestion time and decision time remain distinct.

77. **INV509-077 — Verification independence.** A symptom is not promoted to a cause without a declared inference path.

78. **INV509-078 — Verification independence.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

79. **INV509-079 — Verification independence.** Every diagnostic conclusion references the immutable originating episode and source revision.

80. **INV509-080 — Verification independence.** An unknown field remains unknown and cannot be silently replaced with a default success value.

81. **INV509-081 — Regression coverage.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

82. **INV509-082 — Regression coverage.** Observation time, event time, ingestion time and decision time remain distinct.

83. **INV509-083 — Regression coverage.** A symptom is not promoted to a cause without a declared inference path.

84. **INV509-084 — Regression coverage.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

85. **INV509-085 — Regression coverage.** Every diagnostic conclusion references the immutable originating episode and source revision.

86. **INV509-086 — Residual risk.** An unknown field remains unknown and cannot be silently replaced with a default success value.

87. **INV509-087 — Residual risk.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

88. **INV509-088 — Residual risk.** Observation time, event time, ingestion time and decision time remain distinct.

89. **INV509-089 — Residual risk.** A symptom is not promoted to a cause without a declared inference path.

90. **INV509-090 — Residual risk.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

91. **INV509-091 — Lifecycle transitions.** Every diagnostic conclusion references the immutable originating episode and source revision.

92. **INV509-092 — Lifecycle transitions.** An unknown field remains unknown and cannot be silently replaced with a default success value.

93. **INV509-093 — Lifecycle transitions.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

94. **INV509-094 — Lifecycle transitions.** Observation time, event time, ingestion time and decision time remain distinct.

95. **INV509-095 — Lifecycle transitions.** A symptom is not promoted to a cause without a declared inference path.

96. **INV509-096 — Audit reproducibility.** At least one plausible alternative is retained unless evidence rules it out with a recorded test.

97. **INV509-097 — Audit reproducibility.** Every diagnostic conclusion references the immutable originating episode and source revision.

98. **INV509-098 — Audit reproducibility.** An unknown field remains unknown and cannot be silently replaced with a default success value.

99. **INV509-099 — Audit reproducibility.** Post-outcome criteria are exploratory and cannot retroactively certify a forecast or task.

100. **INV509-100 — Audit reproducibility.** Observation time, event time, ingestion time and decision time remain distinct.

## 2. Read-only views

### EV509-V01 — Diagnostic case register
Parent cases, source episodes, current states and canonical owner receipts.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V02 — Evidence and provenance ledger
Immutable observations, source lineage, quality flags, missing intervals and evaluator revisions.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V03 — Symptom-to-cause graph
Observed symptoms, candidate fault locations, propagation edges and causal status; hypotheses remain distinct.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V04 — Hypothesis comparison matrix
Supporting/contradicting evidence, predictions, falsifiers, confounders and uncertainty.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V05 — Diagnostic test ledger
Pre-registered probes, controls, risk/authorization, expected discrimination and observed outcomes.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V06 — Correction routing queue
Owner-specific requests, approvals, rejection/defer reasons, rollback and acceptance obligations.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V07 — Effectiveness and regression report
Original criteria, post-correction checks, recurrence, side effects, regression and residual risk.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

### EV509-V08 — Unresolved obligations audit
Missing evidence, unknown causes, overdue reviews, reopen triggers and blocked governance decisions.

**Обязательные поля:** source owner, revision, timestamps, evidence quality, uncertainty, access state, missingness and lifecycle status. **Запрет:** представление не меняет owner records, hypothesis state, approval, correction или case closure.

## 3. Общие правила

1. Все projections строятся из owner records и immutable lineage.
2. Inaccessible и missing evidence различаются.
3. Derived values раскрывают метод, denominator, exclusions и uncertainty.
4. Один incident может иметь несколько owner-specific obligations, но один parent case.
5. Views являются read-only и не становятся новой write authority.
6. Любой агрегат сохраняет rejected, contradicted, inconclusive и unresolved records.
