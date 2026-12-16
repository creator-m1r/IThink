# AL-145 — Обнаружение ошибок, локализация первопричин и проверяемое восстановление рассуждений

**Идентификатор:** AL-145  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-130 (диагностика расхождений), AL-131 (гипотезы и фальсификация), AL-135 (исследовательский цикл), AL-136 (причинная модель), AL-138 (наблюдатель и качество наблюдений), AL-139 (самомодель и компетенции), AL-140 (память и происхождение), AL-141 (внимание и бюджет), AL-142 (цели и планирование), AL-143 (решения), AL-144 (доказательные цепочки).  
**Зрелость:** L1 specification. 240 процедурных шагов, 68 инвариантов, 50 запланированных экспериментов. Эксперименты не выполнены. Компоненты ниже — проектные контракты, не утверждение об их реализации.

---

## 1. Назначение

AL-145 определяет замкнутый, проверяемый цикл обнаружения и исправления ошибок в информационных, логических, причинных, вычислительных и исполнительных процессах единой системы IThink.

Система должна:
- обнаруживать отклонение от явного контракта, ожидаемого свойства, проверенного baseline или согласованного состояния;
- отличать ошибку от неопределённости, допустимой вариативности, отсутствия данных и изменения внешней среды;
- локализовать дефект с указанием уровня, компонента, события, входа, состояния и версии;
- реконструировать причинные зависимости, не подменяя причинность корреляцией;
- оценивать все downstream claims, decisions, plans and memories, которые могли зависеть от дефектного узла;
- сохранять исходные данные, трассы, выводы и историю решений;
- строить несколько repair candidates и оценивать их побочные эффекты;
- выбирать исправление только в пределах разрешённых полномочий;
- проверять исправление независимыми средствами и регрессионными тестами;
- откатывать неуспешное изменение и сохранять диагностические результаты;
- обновлять память о дефекте с provenance и scope;
- не объявлять проблему устранённой до выполнения критериев приёмки.

AL-145 не означает, что система получает право самостоятельно переписывать исходный код, менять модель, политику, доступы, физическое оборудование или собственные ограничения. Диагностика, предложение исправления, разрешение на действие, исполнение и подтверждение результата — отдельные состояния.

## 2. Главный принцип: ошибка должна быть локализована до исправления

Наличие симптома не доказывает конкретную первопричину. Сбой на выходе может быть вызван:
- неверным входом;
- ошибкой наблюдения или калибровки;
- устаревшей записью памяти;
- неверной семантической интерпретацией;
- ошибкой правила вывода;
- некорректной причинной моделью;
- неправильным планом;
- дефектом реализации;
- ошибкой среды исполнения;
- внешним воздействием;
- сочетанием нескольких причин.

Поэтому AL-145 запрещает прямой переход «симптом → патч». Между ними обязательны: воспроизводимое описание симптома, локализация, гипотезы причин, оценка доказательств, зависимостей, риск- и permission-gate, repair plan, проверка и post-repair audit.

## 3. Место AL-145 в архитектуре IThink

- AL-130 предоставляет диагностику структурированных расхождений и классы возможных причин.
- AL-131 формирует конкурирующие гипотезы и условия их опровержения.
- AL-136 предоставляет причинную модель мира и контрфактический анализ.
- AL-138 сообщает, что наблюдатель мог и не мог измерить.
- AL-139 ограничивает claims о собственной компетенции и runtime-возможностях.
- AL-140 хранит версии знаний, эпизодов, процедур и provenance.
- AL-141 распределяет ограниченные вычислительные ресурсы диагностики.
- AL-142 управляет целями, планами, зависимостями и восстановлением.
- AL-143 хранит решение и альтернативы.
- AL-144 строит проверяемые основания, доказательные цепочки и объяснения.
- AL-145 связывает эти механизмы в цикл диагностики, коррекции, проверки и обучения на ошибках.

AL-145 не заменяет перечисленные модули и не дублирует их данные. Он использует их записи через версионированные ссылки и создаёт собственные DiagnosisRecord, FaultHypothesis, ImpactAssessment, RepairPlan, VerificationRecord and RecoveryAudit.

## 4. Терминология

**Symptom** — наблюдаемое отклонение или нежелательный результат. Сам по себе не указывает причину.

**Fault** — дефект состояния, данных, правила, компонента или конфигурации, который нарушает контракт или создаёт некорректное поведение.

**Error** — неправильное внутреннее состояние или значение, возникшее вследствие fault либо ошибочного воздействия.

**Failure** — проявление некорректного поведения на границе компонента или системы.

**Root cause** — причинный фактор, устранение или контроль которого предотвращает определённый класс повторения failure в заданном scope. Root cause может быть множественным и зависеть от модели.

**Contributing factor** — фактор, повышающий вероятность или тяжесть failure, но не являющийся единственной причиной.

**Trigger** — событие или условие, запускающее проявление latent fault.

**Propagation** — распространение ошибочного состояния по зависимостям.

**Fault localization** — сужение множества возможных мест дефекта до проверяемого набора кандидатов.

**Repair candidate** — предлагаемое изменение, которое потенциально устраняет fault.

**Recovery** — возвращение системы к допустимому состоянию после failure; не обязательно означает устранение первопричины.

**Rollback** — возврат к сохранённой предыдущей версии или состоянию с проверкой последствий.

**Regression** — повторное возникновение ранее устранённого дефекта либо появление нового нарушения после изменения.

**Containment** — ограничение последствий при неизвестной или ещё не устранённой причине.

**Belief revision** — версионированное обновление claims и зависимых выводов при появлении defeater или новых данных.

**Repair verification** — проверка того, что предложенное изменение действительно удовлетворяет заданным контрактам.

**Recovery verification** — проверка того, что система вернулась в допустимое состояние после восстановления.

## 5. Классификация ошибок

### 5.1. По уровню

1. Input acquisition fault — получение или передача входных данных.
2. Observation fault — измерение, датчик, калибровка, временная метка.
3. Data integrity fault — повреждение, потеря, дублирование, неверная кодировка.
4. Semantic fault — неверное значение, неоднозначность, смешение понятий.
5. Knowledge fault — устаревшее, неподтверждённое или противоречивое знание.
6. Inference fault — неверное правило, предпосылка, подстановка или scope.
7. Causal-model fault — ошибочная структура причинных зависимостей.
8. Planning fault — неверная цель, декомпозиция, зависимость или ограничение.
9. Decision fault — ошибочная оценка альтернатив, предпочтений или риска.
10. Memory fault — неверная индексация, retrieval, consolidation, versioning.
11. Algorithm fault — дефект процедуры, структуры данных или алгоритмического инварианта.
12. Implementation fault — расхождение реализации и спецификации.
13. Configuration fault — неверная конфигурация, параметры, режим.
14. Resource fault — исчерпание CPU/RAM/storage/time/energy budget.
15. Runtime/environment fault — ОС, библиотека, сеть, файловая система, внешняя служба.
16. Interaction fault — ошибочное сопряжение компонентов или протоколов.
17. Governance fault — нарушение доступа, полномочий, обязательных approvals.
18. External disturbance — воздействие вне контролируемой системы.
19. Compound fault — комбинация нескольких причин.
20. Unknown/unclassified — недостаточно оснований для классификации.

### 5.2. По времени и состоянию

- latent fault;
- intermittent fault;
- transient fault;
- persistent fault;
- recurrent fault;
- newly introduced regression;
- environment-dependent fault;
- distribution-shift-associated failure;
- stale-state failure;
- race/order-dependent failure.

### 5.3. По эпистемическому статусу

- observed symptom;
- detected anomaly;
- suspected fault;
- localized candidate;
- supported root-cause hypothesis;
- independently confirmed cause;
- unresolved;
- disproven hypothesis.

Статусы не должны перескакивать автоматически. «Наиболее вероятный кандидат» не равен «подтверждённая первопричина».

## 6. Канонические структуры данных

### 6.1. FailureEvent

- failure_id, version;
- system/component identity;
- observed symptom;
- boundary and contract;
- input/state snapshot refs;
- expected vs actual;
- timestamp and clock basis;
- environment/configuration;
- severity and scope;
- observer/sensor provenance;
- reproducibility status;
- containment status;
- linked trace IDs.

### 6.2. FaultRecord

- fault_id, version;
- fault class and level;
- affected component/state;
- violated invariant/contract;
- introduction interval if known;
- detection interval;
- latent/active status;
- evidence refs;
- confidence representation;
- affected versions;
- known manifestations;
- owner/governance status.

### 6.3. FaultHypothesis

- hypothesis_id;
- candidate cause;
- causal mechanism;
- supporting evidence;
- contradicting evidence;
- assumptions;
- expected observations;
- falsification conditions;
- alternative hypotheses;
- identifiability status;
- confidence/calibration representation;
- source and model versions;
- status.

### 6.4. DiagnosticTrace

- diagnostic_id;
- failure refs;
- telemetry/log/trace snapshots;
- events and ordering;
- instrumentation coverage;
- missing data;
- observer model;
- candidate localization path;
- diagnostic actions;
- interventions;
- resource budget and consumed resources;
- reproducibility;
- integrity metadata.

### 6.5. DependencyImpactGraph

- graph_id/version;
- source fault candidate;
- nodes: claims, memories, decisions, plans, artifacts, components, external effects;
- typed edges: depends_on, derived_from, consumed_by, executed_by, published_as, copied_to, invalidates;
- temporal validity;
- propagation state;
- uncertain edges;
- traversal completeness;
- containment boundaries.

### 6.6. ImpactAssessment

- impact_id;
- affected entities and versions;
- direct/transitive impact;
- external consumers;
- safety/security/privacy impact;
- reversibility;
- uncertainty and unknown branches;
- containment requirements;
- recovery priority;
- approval requirements.

### 6.7. RepairCandidate and RepairPlan

- repair_id/version;
- target fault and hypothesis;
- proposed changes;
- preconditions;
- expected effects;
- invariants to preserve;
- side-effect model;
- migration requirements;
- resource cost;
- permissions;
- rollback strategy;
- verification plan;
- rejected alternatives and reasons.

### 6.8. VerificationRecord

- verification_id;
- repair ref;
- test/contract/checker IDs and versions;
- test fixtures and environment;
- oracle provenance;
- pre/post state;
- results;
- failures and omissions;
- independent verification status;
- scope;
- limitations;
- reproducibility.

### 6.9. RecoveryRecord

- recovery_id;
- initial failure;
- containment actions;
- selected repair/rollback;
- approvals;
- execution trace;
- post-recovery state;
- service/knowledge integrity;
- regression status;
- unresolved residual risk;
- final status.

### 6.10. ErrorLearningRecord

- error pattern;
- validated scope;
- triggering conditions;
- causal evidence;
- recurrence count with denominator and exposure window;
- prevention/detection procedure;
- false-positive/false-negative costs;
- confidence;
- review date;
- prohibited generalizations;
- links to historical failures and repairs.

## 7. Модель диагностики: от симптома к причинной гипотезе

### 7.1. Сначала контракт

Диагностика начинается с ответа на вопрос: какое именно проверяемое ожидание нарушено? Контракт должен содержать входные условия, выходные свойства, допустимые диапазоны, temporal constraints, invariants, error behavior and scope.

Если контракт не определён, система регистрирует anomaly or unexpected observation, но не объявляет fault только на основании субъективного ожидания.

### 7.2. Затем наблюдаемость

Для каждого симптома AL-138 задаёт observer/sensor model:
- доступные каналы;
- resolution and sampling;
- calibration;
- latency and clock;
- blind spots;
- missing data;
- measurement noise;
- access restrictions.

Ненаблюдаемое состояние не объявляется исправным или неисправным.

### 7.3. Конкурирующие гипотезы

Диагностика должна удерживать несколько FaultHypothesis, если данные допускают несколько причин. Для каждой фиксируются:
- механизм;
- необходимые условия;
- ожидаемые следствия;
- свидетельства за и против;
- distinguishing test;
- falsification condition;
- стоимость проверки;
- последствия ошибочного принятия.

### 7.4. Root cause не всегда единственная

Система поддерживает:
- single-cause hypothesis;
- multiple sufficient causes;
- conjunctive causes;
- contributing factors;
- trigger + latent fault;
- interaction fault;
- unresolved causal set.

Нельзя искусственно выбирать одну причину, если failure возник из комбинации факторов.

## 8. Локализация по трассам и зависимостям

Fault localization использует несколько независимых представлений:
- execution traces;
- event logs;
- state snapshots;
- invariant violations;
- dependency graph;
- data lineage;
- test outcomes;
- resource telemetry;
- version/configuration history.

Ранжирование подозрительных узлов — инструмент поиска, а не доказательство виновности. Для каждого кандидата сохраняются объяснимые основания: какие тесты он нарушает, какие трассы проходят через него, какие изменения коррелируют с появлением симптома и какие альтернативы остаются.

Если ground truth неоднозначен, оценка локализации должна учитывать множество эквивалентных или совместно причинных дефектов. Нельзя оценивать алгоритм исключительно против одного произвольно назначенного «единственного правильного» fault.

## 9. Распространение влияния и пересмотр знаний

После локализации система строит DependencyImpactGraph.

Потенциально зависимые объекты:
- промежуточные claims;
- derived conclusions;
- causal models;
- plans and decisions;
- memories and summaries;
- generated documents;
- software artifacts;
- external publications;
- actions already executed;
- downstream systems.

Для каждого объекта вычисляется статус:
- unaffected_by_evidence;
- directly_dependent;
- transitively_dependent;
- possibly_affected;
- impact_unknown;
- invalidated;
- requires_reverification;
- externally_irreversible.

Отсутствие ребра в неполном графе не доказывает отсутствие зависимости. Система должна отражать completeness of dependency traversal.

AL-140 получает versioned belief-revision events. AL-144 получает invalidated claim refs and defeaters. AL-143 получает уведомление, если decision rationale зависело от дефектного claim. AL-142 получает задачу replan where needed.

## 10. Repair planning and governance

Исправление начинается с множества кандидатов, а не с первого сгенерированного patch.

Для каждого repair candidate:
1. указать target fault;
2. определить ожидаемый механизм устранения;
3. указать, какие invariants могут быть затронуты;
4. построить dependency impact;
5. оценить побочные эффекты;
6. проверить совместимость с версиями и форматами;
7. определить rollback;
8. определить тесты и независимый oracle;
9. оценить compute/time budget;
10. определить необходимые полномочия.

Действия разделяются:
- diagnose;
- recommend;
- approve;
- stage;
- execute;
- verify;
- release;
- monitor;
- rollback.

Генерация patch не означает разрешение на его применение. Для изменения кода, данных, модели, прав доступа, политики или внешнего оборудования действуют отдельные permission gates and human approvals, если они требуются политикой.

## 11. Проверка исправления

Проверка должна включать несколько уровней:

- **Unit/property tests:** локальный контракт компонента.
- **Integration tests:** взаимодействие компонентов.
- **Regression tests:** ранее известные случаи.
- **Metamorphic tests:** ожидаемые отношения при преобразовании входов.
- **Differential tests:** сравнение независимых реализаций/оракулов.
- **Replay tests:** воспроизведение исходной трассы.
- **Mutation tests:** проверка способности тестов обнаруживать внесённый дефект.
- **Boundary tests:** границы диапазонов и режимов.
- **Resource tests:** поведение при ограниченных ресурсах.
- **Operational monitoring:** отсутствие повторного симптома в определённом временном окне.

Ни один тип теста не доказывает все свойства. Acceptance criteria должны быть заданы до применения repair candidate.

## 12. Recovery, rollback and containment

Если причина не установлена или исправление рискованно, система может выбрать containment:
- отключить конкретный путь;
- изолировать повреждённую запись;
- пометить claim as disputed/invalidated;
- остановить зависимую операцию;
- переключиться на безопасный режим;
- вернуть предыдущую версию;
- запросить внешнюю проверку.

Rollback не всегда возвращает внешний мир к исходному состоянию. Уже отправленное сообщение, опубликованный документ, физическое действие или внешняя транзакция могут быть необратимы. В таких случаях требуется compensating action, а не заявление о полном откате.

## 13. Обучение на ошибках без самоподтверждения

ErrorLearningRecord создаётся только после классификации качества evidence:
- подтверждённая причина;
- вероятная причина;
- unresolved;
- disproven hypothesis.

Система сохраняет как успешные, так и неуспешные repairs, false positives, false negatives, failed rollbacks and regressions.

Повторяемость дефекта оценивается с указанием denominator, exposure window, environment and version. Несколько похожих случаев не дают права на универсальное правило без анализа distribution and selection bias.

Новая prevention rule проходит:
- provenance review;
- counterexample search;
- regression tests;
- scope definition;
- independent review;
- governance approval.

Ошибка не становится «уроком», если причина не установлена. В таком случае сохраняется unresolved case.

## 14. Предлагаемые runtime-компоненты

Все компоненты ниже — проектные предложения, не реализованные модули:

1. FailureEventRecorder
2. ContractRegistryAdapter
3. ContractViolationDetector
4. AnomalyFaultDiscriminator
5. FaultTaxonomyClassifier
6. FaultRecordRegistry
7. FaultHypothesisManager
8. CompetingCauseGenerator
9. FaultEvidenceAggregator
10. DiagnosticTraceCollector
11. TraceCoverageAuditor
12. ObserverReliabilityAdapter
13. StateSnapshotManager
14. BaselineComparator
15. RegressionSignalDetector
16. TemporalAnomalyAnalyzer
17. ResourceFailureAnalyzer
18. VersionChangeCorrelator
19. DependencyImpactGraphBuilder
20. DependencyTraversalAuditor
21. ClaimImpactAnalyzer
22. MemoryImpactAnalyzer
23. DecisionImpactAnalyzer
24. PlanImpactAnalyzer
25. ArtifactImpactAnalyzer
26. ExternalEffectTracker
27. RootCauseLocalizer
28. MultiFaultInteractionAnalyzer
29. CausalDiagnosticModel
30. DiagnosticInterventionPlanner
31. FaultHypothesisFalsifier
32. DiagnosticExperimentRunner
33. DiagnosticBudgetController
34. RepairCandidateGenerator
35. RepairContractChecker
36. RepairSideEffectAnalyzer
37. RepairRiskAssessor
38. RepairPlanBuilder
39. PermissionGateAdapter
40. HumanApprovalRouter
41. RepairStagingManager
42. RepairExecutionAdapter
43. RollbackPlanner
44. CompensatingActionPlanner
45. ContainmentController
46. UnitVerificationRunner
47. IntegrationVerificationRunner
48. RegressionVerificationRunner
49. MetamorphicTestRunner
50. DifferentialOracleRunner
51. TraceReplayVerifier
52. MutationAdequacyEvaluator
53. BoundaryConditionTester
54. ResourceEnvelopeTester
55. IndependentRepairVerifier
56. PostRepairMonitor
57. RecoveryStateAuditor
58. RegressionRecurrenceDetector
59. ErrorLearningRecordBuilder
60. BeliefRevisionAdapter
61. DefeaterPropagationAdapter
62. HistoricalTracePreserver
63. RepairVersionManager
64. RecoveryAuditReporter
65. FaultPatternScopeGuard
66. UnresolvedCauseManager
67. ExternalIrreversibilityChecker
68. RecoveryGovernanceGate

## 15. Процедурный алгоритм

### A. Регистрация симптома и контракта

1. Получить FailureEvent или unexpected observation.
2. Создать уникальный failure ID.
3. Зафиксировать инициатора обнаружения.
4. Зафиксировать affected system and component.
5. Сохранить исходное сообщение/сигнал.
6. Получить contract version.
7. Проверить, что contract применим к данной версии.
8. Определить ожидаемое поведение.
9. Получить фактическое поведение.
10. Сохранить входной snapshot.
11. Сохранить state snapshot.
12. Сохранить environment and configuration.
13. Зафиксировать timestamp and clock basis.
14. Зафиксировать observer and instrumentation.
15. Определить severity.
16. Определить scope and exposure.
17. Проверить дублирование существующего FailureEvent.
18. Связать повторные события, не удаляя оригиналы.
19. Проверить integrity of collected records.
20. Если contract отсутствует, зарегистрировать anomaly without confirmed fault.
21. Если данные неполны, отметить incompleteness.
22. Создать initial diagnostic task.
23. Передать urgency to AL-141.
24. Сохранить immutable event snapshot.

### B. Подтверждение и классификация отклонения

25. Сравнить actual and expected.
26. Проверить допустимые tolerance bands.
27. Проверить known nondeterminism.
28. Проверить environmental regime.
29. Проверить whether expected property is observable.
30. Проверить measurement quality.
31. Проверить sensor calibration.
32. Проверить data integrity.
33. Проверить timestamp consistency.
34. Проверить stale input/state.
35. Проверить version mismatch.
36. Проверить resource exhaustion.
37. Проверить timeout and cancellation separately.
38. Проверить permission denial separately.
39. Проверить external disturbance.
40. Отличить anomaly from contract violation.
41. Присвоить preliminary fault class.
42. Сохранить alternative classifications.
43. Зафиксировать classification rationale.
44. Не объявлять root cause на этой стадии.

### C. Сбор диагностических данных

45. Получить execution trace.
46. Получить reasoning trace.
47. Получить logs and metrics.
48. Получить relevant state snapshots.
49. Получить data lineage.
50. Получить component dependency map.
51. Получить source/build/deployment versions.
52. Получить configuration history.
53. Получить recent change history.
54. Получить prior failures with matching signatures.
55. Получить successful control cases.
56. Проверить trace completeness.
57. Проверить missing telemetry.
58. Проверить instrumentation bias.
59. Проверить observer blind spots.
60. Проверить data retention gaps.
61. Проверить source independence.
62. Сформировать DiagnosticTrace.
63. Зафиксировать collection cost.
64. Сохранить immutable diagnostic snapshot.

### D. Генерация конкурирующих гипотез

65. Создать initial fault hypothesis set.
66. Включить input/data fault candidate.
67. Включить observation/measurement fault candidate.
68. Включить semantic/knowledge fault candidate.
69. Включить inference/algorithm fault candidate.
70. Включить planning/decision fault candidate.
71. Включить memory/retrieval fault candidate.
72. Включить implementation/configuration fault candidate.
73. Включить runtime/environment fault candidate.
74. Включить resource/interference fault candidate.
75. Включить interaction/compound fault candidate.
76. Включить external disturbance candidate.
77. Включить unknown cause candidate.
78. Для каждого кандидата задать causal mechanism.
79. Определить required conditions.
80. Определить predicted observations.
81. Определить contradicting observations.
82. Определить distinguishing test.
83. Определить falsification condition.
84. Указать alternative explanations.
85. Оценить identifiability.
86. Не создавать численные вероятности без модели и данных.
87. Сформировать FaultHypothesis records.
88. Передать гипотезы в AL-131 for falsification planning.

### E. Локализация первопричины

89. Построить component dependency graph.
90. Построить data-flow graph.
91. Построить reasoning derivation graph.
92. Построить temporal event graph.
93. Связать симптом с последним известным корректным состоянием.
94. Определить earliest known divergence.
95. Выделить candidate fault locations.
96. Вычислить trace intersection.
97. Сравнить passing and failing traces.
98. Выполнить backward slicing.
99. Выполнить forward dependency traversal.
100. Проверить configuration deltas.
101. Проверить recent code/data/model changes.
102. Проверить version-specific behavior.
103. Проверить environment-specific behavior.
104. Проверить resource telemetry.
105. Проверить concurrent/interleaving events.
106. Проверить multi-fault interactions.
107. Отделить symptom location from fault location.
108. Отделить trigger from latent fault.
109. Отделить contributing factor from necessary cause.
110. Сформировать ranked candidates with evidence.
111. Проверить localization ambiguity.
112. Не объявлять single root cause при compound evidence.
113. Сохранить unresolved candidates.

### F. Причинная проверка

114. Получить causal model from AL-136.
115. Определить explanandum.
116. Проверить temporal ordering.
117. Проверить confounders.
118. Проверить mediators and colliders.
119. Проверить selection bias.
120. Проверить measurement process.
121. Проверить feedback loops.
122. Определить assumptions for causal identification.
123. Различить observational association and intervention.
124. Спланировать safe diagnostic intervention.
125. Проверить intervention authorization.
126. Определить control/baseline group where applicable.
127. Определить expected outcomes before intervention.
128. Зафиксировать test protocol.
129. Выполнить intervention only if authorized.
130. Сохранить raw observations.
131. Сравнить predictions with results.
132. Проверить alternative causal models.
133. Выполнить sensitivity analysis.
134. Определить causal identification status.
135. Передать evidence and counterexamples to AL-144.
136. Присвоить cause status: suspected, supported, confirmed, disproven, unresolved.
137. Не повышать статус без новых evidence.
138. Сформировать RootCauseAssessment.

### G. Анализ влияния

139. Зафиксировать fault candidate as graph origin.
140. Найти direct dependents.
141. Найти transitive dependents.
142. Проверить dependency graph completeness.
143. Найти derived claims.
144. Найти decisions using affected claims.
145. Найти plans using affected decisions.
146. Найти memories derived from affected records.
147. Найти generated artifacts.
148. Найти published or externally shared outputs.
149. Найти external systems consuming artifacts.
150. Найти actions already executed.
151. Проверить reversibility of external effects.
152. Проверить time interval of exposure.
153. Разделить direct and possible impact.
154. Сохранить uncertain dependency edges.
155. Рассчитать impact severity.
156. Определить containment requirements.
157. Определить required revalidation.
158. Создать DependencyImpactGraph.
159. Создать ImpactAssessment.
160. Уведомить AL-140, AL-143, AL-142 and AL-144 as applicable.

### H. Containment and repair planning

161. Определить whether immediate containment is needed.
162. Проверить safety/security/privacy constraints.
163. Выбрать минимально рискованную containment option.
164. Проверить permissions.
165. Запросить approval if required.
166. Выполнить authorized containment.
167. Проверить containment effect.
168. Сформировать multiple repair candidates.
169. Связать каждый candidate с fault hypothesis.
170. Описать expected causal mechanism.
171. Определить preconditions.
172. Определить invariants to preserve.
173. Определить affected interfaces and data schemas.
174. Определить migration requirements.
175. Оценить side effects.
176. Оценить reversibility.
177. Определить rollback/compensation.
178. Определить test suite.
179. Определить independent oracle.
180. Определить compute/resource budget.
181. Сравнить repair candidates.
182. Зафиксировать rejected alternatives.
183. Построить RepairPlan.
184. Передать plan through governance gate.

### I. Исполнение и проверка исправления

185. Проверить approval and authorization.
186. Проверить target version.
187. Сохранить pre-repair snapshot.
188. Сохранить repair artifact/hash.
189. Выполнить staging validation.
190. Проверить local contract.
191. Выполнить repair only within authorized scope.
192. Сохранить execution trace.
193. Проверить build/configuration integrity.
194. Выполнить unit/property tests.
195. Выполнить integration tests.
196. Выполнить regression tests.
197. Выполнить boundary tests.
198. Выполнить metamorphic tests where applicable.
199. Выполнить differential verification where oracle exists.
200. Replay original failing trace.
201. Replay known passing traces.
202. Выполнить mutation adequacy check where feasible.
203. Проверить resource envelope.
204. Проверить no forbidden side effects.
205. Проверить external contracts.
206. Выполнить independent verification.
207. Сравнить results against predeclared acceptance criteria.
208. Сохранить failures and partial results.
209. Не считать timeout as pass.
210. Не считать skipped test as pass.
211. Создать VerificationRecord.
212. Присвоить repair verification status.
213. Если проверка неуспешна, перейти к rollback/recovery path.

### J. Recovery, rollback and learning

214. Проверить whether current state is safe.
215. Если repair failed, выполнить approved rollback.
216. Проверить restored version/state.
217. Если rollback impossible, выбрать compensating action.
218. Сохранить irreversibility boundaries.
219. Проверить recovery state.
220. Проверить unresolved residual risks.
221. Запустить post-repair monitoring.
222. Определить observation window.
223. Проверить recurrence.
224. Проверить new regressions.
225. Обновить affected claims through AL-144.
226. Создать belief revision events in AL-140.
227. Повторно проверить dependent decisions in AL-143.
228. Пересмотреть plans in AL-142.
229. Создать ErrorLearningRecord only with justified status.
230. Сохранить failed repair candidates.
231. Сохранить false-positive/false-negative diagnosis outcomes.
232. Сформировать RecoveryRecord.
233. Провести independent recovery audit.
234. Проверить immutable historical records.
235. Опубликовать status with scope and limitations.
236. Установить recurrence monitoring.
237. Закрыть failure only if acceptance criteria pass.
238. Иначе оставить unresolved/open.
239. Сохранить complete diagnostic lineage.
240. Завершить цикл без автоматического изменения governance policy.

## 16. Инварианты

1. Симптом не равен первопричине.
2. Anomaly не равна подтверждённому fault.
3. Fault classification имеет scope and evidence.
4. Root cause может быть множественной.
5. Trigger отделён от latent fault.
6. Contributing factor не объявляется единственной причиной.
7. Контракт и версия контракта фиксируются.
8. Отсутствие контракта не компенсируется субъективным ожиданием.
9. Observer limitations учитываются.
10. Неизвестное состояние не считается исправным.
11. Неполная telemetry явно обозначается.
12. Исходные данные не переписываются.
13. Diagnostic trace имеет provenance.
14. Версии code/build/configuration фиксируются.
15. Passing traces сохраняются для сравнения.
16. Failing traces сохраняются без потери исходного содержания.
17. Localization ranking не является доказательством виновности.
18. Несколько fault candidates сохраняются при неоднозначности.
19. Корреляция изменения и симптома не доказывает причинность.
20. Causal claim указывает model and assumptions.
21. Intervention требует safety and permission gate.
22. Нельзя проводить опасный тест только ради диагностики.
23. Earliest divergence не обязательно является root cause.
24. Symptom location не обязательно fault location.
25. Dependency graph имеет completeness status.
26. Отсутствие dependency edge в неполном графе не доказывает отсутствие влияния.
27. Downstream claims проверяются по lineage.
28. Historical decisions не переписываются.
29. Belief revision создаёт новую версию.
30. External irreversible effects учитываются отдельно.
31. Containment не объявляется root-cause repair.
32. Repair generation не является authorization.
33. Repair candidate имеет explicit target and mechanism.
34. Каждый repair plan имеет preconditions.
35. Каждый repair plan имеет invariants to preserve.
36. Каждый repair plan имеет rollback/compensation strategy.
37. Permission denial не обходится.
38. Code/data/model/policy/access changes имеют отдельные gates.
39. Acceptance criteria фиксируются до применения repair.
40. Tests have explicit scope and version.
41. Skipped tests не считаются passed.
42. Timeout не считается passed.
43. Test suite не доказывает свойства за пределами её coverage.
44. Independent verifier имеет собственную provenance.
45. Два verifier с общей реализацией не считаются полностью независимыми.
46. Replay использует исходные snapshots.
47. Regression tests сохраняются после repair.
48. Repair может создать новый fault.
49. Rollback не гарантирует отмену внешнего эффекта.
50. Compensating action не называется exact rollback.
51. Recovery state проверяется отдельно от patch correctness.
52. Post-repair monitoring имеет observation window.
53. Отсутствие повторения в коротком окне не доказывает невозможность recurrence.
54. Error learning record хранит scope and denominator.
55. Неподтверждённая причина не становится универсальным правилом.
56. Failed repairs сохраняются.
57. False positives and false negatives сохраняются.
58. Resource exhaustion возвращает incomplete status.
59. Historical traces immutable.
60. Diagnostic and repair operations are auditable.
61. AL-145 не повышает собственные permissions.
62. AL-145 не меняет policy автоматически.
63. Safety/security/privacy constraints имеют приоритет над repair objective.
64. Unresolved cause остаётся unresolved.
65. Closure требует заранее заданных acceptance criteria.
66. Любое verified состояние ограничено scope проверки.
67. Самоотчёт о восстановлении не является независимым доказательством.
68. Функция самокоррекции не доказывает сознание или AGI.

## 17. Запланированные эксперименты

Все эксперименты **запланированы, не выполнены**.

- EXP-145-01: anomaly vs contract violation.
- EXP-145-02: missing contract handling.
- EXP-145-03: observer blind spot representation.
- EXP-145-04: sensor drift vs process fault.
- EXP-145-05: stale input detection.
- EXP-145-06: timestamp/clock skew diagnosis.
- EXP-145-07: resource exhaustion vs algorithm defect.
- EXP-145-08: timeout vs permission denial classification.
- EXP-145-09: transient vs persistent fault.
- EXP-145-10: intermittent fault reproducibility.
- EXP-145-11: compound fault generation and localization.
- EXP-145-12: trigger vs latent cause distinction.
- EXP-145-13: passing/failing trace comparison.
- EXP-145-14: earliest divergence localization.
- EXP-145-15: symptom location vs root-cause location.
- EXP-145-16: backward slicing coverage.
- EXP-145-17: forward dependency impact coverage.
- EXP-145-18: incomplete dependency graph behavior.
- EXP-145-19: multiple equivalent root causes.
- EXP-145-20: causal hypothesis falsification.
- EXP-145-21: observational correlation false attribution.
- EXP-145-22: safe diagnostic intervention gate.
- EXP-145-23: confounder and selection bias in diagnosis.
- EXP-145-24: alternative causal model preservation.
- EXP-145-25: fault localization calibration.
- EXP-145-26: localization under instrumentation gaps.
- EXP-145-27: version/configuration change attribution.
- EXP-145-28: concurrent event ordering fault.
- EXP-145-29: memory provenance impact propagation.
- EXP-145-30: invalidated claim propagation to decision.
- EXP-145-31: plan invalidation and replan handoff.
- EXP-145-32: external artifact impact discovery.
- EXP-145-33: irreversible external action handling.
- EXP-145-34: multiple repair candidate generation.
- EXP-145-35: repair side-effect analysis.
- EXP-145-36: permission gate enforcement.
- EXP-145-37: human approval requirement.
- EXP-145-38: rollback after failed repair.
- EXP-145-39: compensation when rollback impossible.
- EXP-145-40: unit/integration/regression verification.
- EXP-145-41: differential oracle independence.
- EXP-145-42: mutation testing adequacy.
- EXP-145-43: replay of original failing trace.
- EXP-145-44: repair-induced regression detection.
- EXP-145-45: resource-bounded incomplete verification.
- EXP-145-46: post-repair recurrence monitoring.
- EXP-145-47: error-learning scope and denominator.
- EXP-145-48: false-positive and false-negative diagnosis retention.
- EXP-145-49: immutable history under belief revision.
- EXP-145-50: end-to-end AL-130 → AL-144 → AL-145 recovery workflow.

## 18. Метрики и критерии приёмки

### 18.1. Detection and classification
- detection precision/recall;
- false-positive and false-negative rates;
- anomaly/fault discrimination;
- classification calibration;
- detection latency;
- missed-event rate under telemetry loss.

### 18.2. Localization
- top-k localization accuracy;
- candidate set coverage;
- multiple-fault recall;
- localization granularity;
- time-to-localization;
- calibration of ranked candidates;
- robustness under instrumentation gaps.

Single ground-truth scoring must not hide equivalent fixes or multiple valid causal explanations. Benchmark protocol must document ground-truth ambiguity.

### 18.3. Causal diagnosis
- causal attribution precision;
- intervention validity;
- alternative model coverage;
- confounding sensitivity;
- false causal claim rate;
- identifiability-status accuracy.

### 18.4. Impact analysis
- direct dependency recall;
- transitive impact recall;
- graph traversal completeness;
- false invalidation rate;
- missed affected downstream claims;
- external irreversibility detection.

### 18.5. Repair and recovery
- repair success within declared scope;
- regression introduction rate;
- rollback success;
- compensation correctness;
- independent verifier disagreement;
- time/resource cost;
- recurrence rate within declared observation window;
- unauthorized change rate (target: 0).

### 18.6. Acceptance criteria
1. Every failure record references an explicit contract or is marked anomaly-only.
2. Every root-cause claim has evidence, assumptions and falsification status.
3. Multiple plausible causes remain represented.
4. Impact traversal reports completeness and unknown edges.
5. Affected decisions/plans/memories are versioned, not overwritten.
6. Repair cannot execute without applicable permission.
7. Every repair has predeclared acceptance criteria and rollback/compensation plan.
8. Failed and skipped tests cannot yield verified status.
9. At least one independent verification path exists for high-impact repairs.
10. Original failing trace is replayed where replay is technically valid.
11. Post-repair regressions are checked.
12. Recovery and root-cause elimination are separate statuses.
13. External irreversible effects are not reported as rolled back.
14. Error learning preserves uncertainty and denominator.
15. All 50 experiments have reproducible fixtures before maturity promotion.
16. CPU-only reference path is measured with explicit time/RAM budgets.
17. Governance and historical audit remain intact through the full workflow.

## 19. Ограничения

- Fault localization is often ranking under uncertainty, not deterministic identification.
- Multiple faults can interact and mask one another.
- Incomplete telemetry creates observational blind spots.
- Causal diagnosis depends on structural assumptions and intervention feasibility.
- Instrumentation can change timing or behavior.
- Root-cause labels in datasets may be incomplete or non-unique.
- Equivalent repairs may exist for one observed failure.
- Passing tests do not prove absence of all defects.
- Repair may create new defects or alter behavior outside tested scope.
- Rollback cannot reverse all external actions.
- A system may detect failure without having authority to repair it.
- Error recurrence requires a defined observation window and exposure.
- L1 specification does not demonstrate implementation quality or autonomous recovery capability.

## 20. Научные основания

Источники дают исследовательскую основу для отдельных механизмов; они не доказывают корректность AL-145.

1. Zhang et al. **Failure Diagnosis in Microservice Systems: A Comprehensive Survey and Analysis.** ACM Transactions on Software Engineering and Methodology, 2026. Систематизирует root-cause localization and failure classification, мультимодальные данные logs/metrics/traces, гранулярность и ограничения диагностики.  
   https://doi.org/10.1145/3715005

2. Li et al. **Research, application, and challenges of causal inference in industrial fault diagnosis: A survey.** Engineering Applications of Artificial Intelligence, 2025, 158B, 111376. Обзор causal inference for industrial fault diagnosis, методов, требований к данным и проблем generalization.  
   https://doi.org/10.1016/j.engappai.2025.111376

3. Dikici & Bilgin. **Advancements in automated program repair: a comprehensive review.** Knowledge and Information Systems, 2025, 67, 4737–4783. Обзор automated program repair approaches and evaluation challenges.  
   https://doi.org/10.1007/s10115-025-02383-9

4. Nguyen et al. **A Systematic Survey on Debugging Techniques for Machine Learning Systems.** arXiv:2503.03158, 2025. Таксономия debugging ML systems, faults, test and diagnosis methods; preprint status retained.  
   https://arxiv.org/abs/2503.03158

5. Humbatova et al. **An empirical study of fault localisation techniques for deep neural networks.** Empirical Software Engineering, 2025, 30:124. Эмпирически сравнивает fault-localization techniques и показывает зависимость результатов от неоднозначности ground truth и альтернативных корректных patches.  
   https://doi.org/10.1007/s10664-025-10657-7

6. Dapaah & Grabowski. **From diagnosis to repair: A model-driven framework for root cause analysis of machine learning pipelines.** Innovations in Systems and Software Engineering, 2026, 22:17. Связывает модельно-ориентированную диагностику pipeline с оценкой interventions and repair.  
   https://doi.org/10.1007/s11334-026-00642-8

7. Yao, Tian & Hu. **NetChecker: enabling real-time and error-locatable runtime verification for programmable networks.** Journal of King Saud University Computer and Information Sciences, 2025, 37:65. Пример runtime verification with error localization under explicit specification.  
   https://doi.org/10.1007/s44443-025-00083-6

8. **A Survey for LLM Agent Trajectory Analysis: From Failure Attribution to Enhancement.** arXiv:2612.05702, 2026. Обзор анализа траекторий LLM agents, attribution failures, causal methods and limitations of step-level attribution; preprint status retained.  
   https://arxiv.org/abs/2612.05702

9. **Runtime verification of cause–effect latency in black-box systems.** Information and Software Technology, 2026, 196, 108172. Рассматривает runtime verification cause-effect chains при ограниченной наблюдаемости black-box systems.  
   https://doi.org/10.1016/j.infsof.2026.108172

## 21. Зрелость и границы утверждений

**Уровень:** L1 — проектная спецификация.

**Состав:** 240 процедурных шагов, 68 инвариантов, 50 запланированных экспериментов, 68 предлагаемых runtime-компонентов.

Не утверждается:
- что компоненты реализованы;
- что локализация всегда определяет единственную первопричину;
- что causal attribution возможно без assumptions;
- что система может самостоятельно менять код, политику, доступы или оборудование;
- что rollback отменяет необратимые внешние действия;
- что все 50 экспериментов выполнены;
- что AL-145 доказывает сознание или AGI.

Переход к L2 требует вертикального среза: FailureEvent → contract violation → trace capture → competing fault hypotheses → dependency impact graph → repair plan → permission gate → staged repair → independent verification → rollback/recovery audit.

Переход к L3 требует benchmark-оценки detection, classification, localization, causal attribution, impact propagation, repair correctness, regression rate, recovery reliability, false diagnosis cost and resource envelope.

**Главный принцип AL-145:** система не должна исправлять то, чего она ещё не поняла. Она обязана отделить симптом от причины, причину от корреляции, предложение исправления от разрешения на действие, а успешное выполнение изменения — от доказанного восстановления. Ошибка становится полезным опытом только тогда, когда её происхождение, последствия, исправление и границы обобщения сохранены и проверяемы.
