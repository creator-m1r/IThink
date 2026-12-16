# AL-141 — Внимание, рабочая память и управление ограниченной вычислительной ёмкостью

**Идентификатор:** AL-141  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-135 (исследовательский цикл), AL-138 (наблюдатель и активное получение данных), AL-139 (самомодель и компетенции), AL-140 (память и извлечение), runtime modules 12, 15, 16, 22, 64, 77–80.  
**Зрелость:** спецификация; 190 процедурных стадий, 56 инвариантов, 40 запланированных экспериментов. Эксперименты не выполнены. Runtime-компоненты ниже — проектные контракты, не утверждение об их наличии в исходном коде.

---

## 1. Назначение

AL-141 определяет вычислительный механизм селективного внимания и управления рабочим состоянием единой Cognitive Identity. Механизм решает, какие сигналы, задачи, воспоминания, гипотезы, события и обязательства должны получить ограниченные ресурсы обработки в текущем цикле.

Внимание не отождествляется с простым сортированием по важности. Это динамическое управление распределением вычислительной ёмкости с учётом:
- активной цели и её критериев;
- срочности и временных ограничений;
- ожидаемой ценности информации;
- риска пропуска;
- неопределённости и конфликтов;
- зависимости между задачами;
- стоимости вычислений и переключения контекста;
- текущей нагрузки и доступного ресурса;
- обязательств, которые нельзя потерять при смене фокуса;
- safety, permission и governance constraints.

AL-141 должен обеспечивать:
1. ограниченную и структурированную рабочую память;
2. явный текущий фокус и очередь кандидатов;
3. конкуренцию задач с объяснимыми основаниями;
4. защиту критических обязательств от вытеснения;
5. сохранение контекста при переключениях;
6. разделение внимания, хранения, приоритизации и исполнения;
7. планирование вычислений на слабых устройствах;
8. выявление перегрузки, starvation, thrashing и отвлечения;
9. управляемое переключение и возврат к прерванным задачам;
10. измерение пользы внимания и цены ошибочного распределения.

AL-141 не заявляет, что программный scheduler эквивалентен человеческому вниманию или субъективному переживанию фокуса.

## 2. Термины

**Attention candidate** — объект, который может получить вычислительный ресурс: сигнал, задача, цель, воспоминание, конфликт, проверка, событие, предупреждение или обязательство.

**Focus** — временно выбранный объект или ограниченная группа объектов, получающих приоритет обработки в заданном интервале.

**Working memory** — ограниченное активное состояние, необходимое для текущих вычислений; включает ссылки на долговременные записи, но не является копией всей долговременной памяти.

**Attention allocation** — решение о распределении бюджета CPU, RAM, I/O, времени, контекстных токенов, вызовов инструментов и других ограниченных ресурсов между кандидатами.

**Priority** — относительное предпочтение обработки при заданных условиях; не является истинностью, моральной ценностью или разрешением на действие.

**Urgency** — цена задержки с учётом deadline, time-to-harm, reversibility и возможности восстановления.

**Salience** — заметность сигнала по наблюдаемым признакам; высокая salience не гарантирует релевантность.

**Interference** — влияние нерелевантного или конфликтующего содержания на поддержание цели и качество вычислений.

**Prospective intention** — зарегистрированное обязательство выполнить действие/проверку при наступлении условия или срока.

**Preemption** — приостановка текущего вычисления ради другого кандидата с сохранением checkpoint и причины.

**Starvation** — длительное отсутствие ресурсов у допустимого кандидата из-за постоянного предпочтения других.

**Thrashing** — чрезмерные переключения между задачами, приводящие к потере полезного времени и контекста.

**Attention debt** — накопленная стоимость отложенных, недостаточно проверенных или неразобранных элементов, которые продолжают требовать внимания.

**Metareasoning** — вычисление о том, какое вычисление выполнять дальше, включая оценку ценности дополнительного анализа и его стоимости.

## 3. Архитектурные уровни

### 3.1. Сенсорный/входной буфер

Краткоживущий буфер входных сигналов:
- сохраняет source ID, timestamp, modality and quality;
- выполняет дешёвую фильтрацию формата и целостности;
- не объявляет сигнал знанием;
- может отбрасывать только данные, для которых существует явная retention/drop policy;
- критические сигналы передаются в protected event channel.

### 3.2. Очередь кандидатов внимания

Каждый кандидат имеет:
- candidate_id;
- candidate_type;
- source/provenance;
- associated goal/task;
- relevance features;
- urgency/deadline;
- risk of omission;
- uncertainty;
- expected information/action value;
- dependency links;
- resource estimate;
- interruptibility;
- permission/safety state;
- expiration and revisit condition.

### 3.3. Фокус

FocusState содержит:
- focus_id;
- selected candidate(s);
- active goal;
- selection rationale;
- allocation vector;
- start time and review deadline;
- expected completion/exit condition;
- interruption policy;
- confidence in selection;
- unresolved conflicts;
- current resource envelope.

### 3.4. Рабочая память

WorkingMemory содержит ограниченный набор:
- текущую цель и критерии;
- необходимые сущности и определения;
- active assumptions;
- selected memories and provenance;
- текущие промежуточные результаты;
- unresolved questions;
- execution checkpoint;
- dependencies;
- next actions;
- safety constraints;
- pending intentions;
- resource budget.

Большие данные хранятся вне рабочего состояния. Внутри находятся ссылки, компактные typed summaries и только необходимые фрагменты.

### 3.5. Диспетчер вычислений

Scheduler принимает allocation plan и распределяет:
- CPU time / cycles;
- RAM;
- storage bandwidth and I/O;
- network/tool calls;
- accelerator availability;
- wall-clock budget;
- context/token budget;
- energy budget where measurable.

Scheduler не меняет смысловую цель самостоятельно и не получает полномочий на внешнее действие.

## 4. Канонические структуры данных

### 4.1. AttentionCandidate

- candidate_id;
- candidate_type;
- source_ref;
- provenance_ref;
- goal_id;
- task_id;
- relevance_features;
- urgency_features;
- uncertainty_features;
- expected_value_model;
- omission_risk;
- deadline;
- revisit_condition;
- dependencies[];
- estimated_cost;
- interruptibility;
- safety_class;
- permission_state;
- validity_interval;
- status;
- created_at;
- last_evaluated_at.

### 4.2. GoalContext

- goal_id/version;
- parent_goal_id;
- success_criteria[];
- priority_class;
- deadline;
- value_model_ref;
- hard_constraints[];
- dependencies[];
- active_scope;
- suspension_policy;
- completion_evidence_ref;
- status.

### 4.3. WorkingMemoryFrame

- frame_id;
- cognitive_identity_id;
- tick_id;
- goal_context_ref;
- focus_state_ref;
- active_items[];
- assumptions[];
- unresolved_questions[];
- pending_intentions[];
- checkpoints[];
- source_memory_refs[];
- byte/token/resource budget;
- created_at;
- expiry/review condition;
- integrity_hash;
- frame_version.

### 4.4. AttentionAllocation

- allocation_id;
- candidate_id;
- resource_type;
- allocated_amount;
- allocation_unit;
- start/end time;
- minimum viable amount;
- reserved amount;
- preemption_cost;
- measured_consumption;
- result_status.

### 4.5. FocusTransition

- previous_focus_id;
- next_focus_id;
- trigger;
- urgency class;
- preemption decision;
- checkpoint_ref;
- estimated switch_cost;
- actual switch_cost;
- deferred work;
- resume condition;
- transition trace.

### 4.6. ProspectiveIntention

- intention_id;
- originating_goal/task/episode;
- trigger_condition;
- due_time;
- action_or_check;
- expected_evidence;
- permission requirement;
- reminder/escalation policy;
- completion criteria;
- cancellation authority;
- lifecycle status.

### 4.7. Дополнительные типы

- **AttentionPolicy:** версия правил приоритизации и hard constraints.
- **AttentionBudget:** общий и распределённый бюджет по ресурсам.
- **InterferenceRecord:** источник помехи, affected target and measured impact.
- **StarvationRecord:** длительность ожидания и причина.
- **ThrashingRecord:** последовательность переключений и оценка потерь.
- **AttentionDebtItem:** отложенная задача, риск, срок и условие возврата.
- **MetareasoningDecision:** оценка пользы дополнительного вычисления.
- **WorkingMemoryEviction:** вытесненный объект, причина, checkpoint and restore locator.
- **ResourceForecast:** прогноз потребления и error bounds.
- **FocusReview:** результат повторной оценки текущего фокуса.
- **AttentionAuditRecord:** объяснение решения и использованные данные.

## 5. Разделение важности, срочности и допуска

Нельзя сводить всё к одному числу.

### 5.1. Hard gates

До ранжирования проверяются:
- access permission;
- safety policy;
- legal/policy restrictions;
- task validity;
- dependency readiness;
- required evidence;
- execution authorization;
- hard deadline feasibility.

Нарушение hard gate не может компенсироваться высоким score.

### 5.2. Priority dimensions

Для допустимых кандидатов отдельно оцениваются:
- goal relevance;
- expected utility;
- urgency;
- omission risk;
- information gain;
- uncertainty reduction;
- dependency criticality;
- reversibility;
- resource cost;
- switch cost;
- fairness/starvation age;
- strategic importance.

### 5.3. Различение сигналов

- Высокая интенсивность сигнала не доказывает важность.
- Срочность не доказывает истинность.
- Новизна не доказывает полезность.
- Неопределённость не всегда требует немедленного анализа.
- Низкая стоимость не означает приоритет.
- Высокая ожидаемая ценность не отменяет safety/permission.
- Недостаток данных может сделать решение о приоритете неопределённым.

### 5.4. Режимы приоритизации

- **Safety-first:** защищённые критические события.
- **Deadline-aware:** ограниченные по времени обязательства.
- **Goal-directed:** продвижение текущей цели.
- **Information-seeking:** получение различающего evidence.
- **Maintenance:** сохранение целостности, checkpoint, audit and recovery.
- **Fair scheduling:** ограничение starvation.
- **Resource-saving:** снижение затрат при сохранении обязательных гарантий.

Режим и причина его включения должны быть записаны.

## 6. Модель оценки кандидатов

Score decomposition может включать:

`Priority(c) = f(G, U, R, I, D, Q, C, S, F)`

где:
- G — goal relevance;
- U — urgency;
- R — risk of omission;
- I — expected information/decision value;
- D — dependency criticality;
- Q — uncertainty contribution;
- C — computation and switching cost;
- S — safety/policy class after hard gates;
- F — fairness/aging term.

Это не универсальная физическая формула и не фиксированные веса. Конкретная функция и калибровка зависят от workload, класса задач и риска.

Обязательные свойства:
1. hard gates выполняются до score;
2. score компоненты доступны для аудита;
3. неизвестное значение не подменяется нулём;
4. разные единицы нормализуются документированным способом;
5. urgency может возрастать при приближении deadline;
6. aging повышает шанс обслуживания допустимых ожидающих задач;
7. resource cost учитывается отдельно от ценности;
8. критические события могут использовать отдельную protected queue;
9. score не является доказательством истинности кандидата;
10. при неустойчивом ранжировании разрешён VERIFY/DEFER.

## 7. Управление рабочей памятью

### 7.1. Admission

В рабочую память принимаются элементы, которые:
- необходимы для активной цели;
- являются ближайшей зависимостью;
- содержат обязательный checkpoint;
- представляют нерешённый критический конфликт;
- требуются для безопасного продолжения;
- должны быть доступны до конкретного события;
- нужны для проверки результата.

### 7.2. Retention

Для каждого элемента определяются:
- minimum retention condition;
- expiry/review condition;
- source reference;
- reload cost;
- dependency criticality;
- eviction eligibility.

### 7.3. Eviction

Вытеснение допустимо, если:
- элемент не защищён;
- checkpoint записан;
- долговременная ссылка доступна;
- восстановление возможно или потеря явно объявлена;
- зависимые задачи не будут повреждены;
- операция не нарушает retention/access policy.

### 7.4. Compression

Сжатие рабочего контекста:
- отделяет исходный материал от summary;
- сохраняет ссылки и provenance;
- отмечает удалённые детали;
- сохраняет unresolved conflicts;
- не превращает uncertain в certain;
- не сокращает формальные контракты, safety constraints и pending intentions;
- допускает повторную загрузку оригинала.

### 7.5. Working-memory overflow

При переполнении:
1. остановить необязательное admission;
2. защитить safety and deadline-critical items;
3. записать checkpoint текущего вычисления;
4. оценить eviction candidates;
5. переместить reloadable items в соответствующий storage tier;
6. сохранить pending intentions;
7. уменьшить параллелизм;
8. при необходимости запросить дополнительный ресурс или выполнить safe pause;
9. вернуть explicit overflow status;
10. не продолжать с молчаливо потерянным контекстом.

## 8. Переключение задач и сохранение намерений

### 8.1. Preemption

Переключение допускается, если:
- появился более приоритетный допустимый кандидат;
- наступил deadline;
- возник критический риск;
- текущая задача ожидает внешнее событие;
- дальнейшее вычисление не окупается;
- ресурс требуется для восстановления или проверки.

Перед переключением:
1. зафиксировать trigger;
2. определить безопасную точку остановки;
3. записать execution checkpoint;
4. сохранить промежуточные результаты;
5. зафиксировать side effects;
6. сохранить незавершённые зависимости;
7. вычислить resume condition;
8. оценить стоимость переключения;
9. проверить, не будет ли прерывание разрушительным;
10. выполнить переход и записать trace.

### 8.2. Prospective memory

Отложенное намерение не должно зависеть только от текущего фокуса. Оно сохраняется отдельной записью с trigger, deadline, completion evidence and escalation policy.

Примеры:
- проверить результат после завершения сборки;
- повторно запросить источник после восстановления соединения;
- выполнить регрессионный тест после изменения файла;
- вернуться к нерешённому конфликту после получения нового evidence;
- уведомить о приближении срока.

Намерение не считается выполненным по факту напоминания. Выполнение подтверждается критерием результата.

### 8.3. Resume

При возврате:
- загрузить checkpoint;
- проверить версии зависимостей;
- обновить внешний контекст;
- проверить истечение assumptions;
- повторно оценить priority;
- проверить side effects, произошедшие во время паузы;
- не возобновлять устаревший план автоматически.

## 9. Защита от помех, starvation и thrashing

### 9.1. Interference control

Система классифицирует:
- distractor signal;
- conflicting task;
- duplicate notification;
- irrelevant retrieval;
- context contamination;
- adversarial instruction embedded in data;
- stale context;
- competing deadline.

Данные из памяти и внешних документов остаются данными, а не управляющими командами.

### 9.2. Starvation control

- каждый допустимый candidate получает waiting age;
- hard deadlines и risk classes не отменяются aging;
- scheduler выявляет длительное ожидание;
- при невозможности обслуживания сообщает причину;
- fairness не заставляет выполнять недопустимую или небезопасную задачу;
- для низкоприоритетных задач может быть выделен bounded service share.

### 9.3. Thrashing control

- задаются минимальные периоды удержания фокуса, когда это безопасно;
- switch cost измеряется;
- частые переключения анализируются;
- возврат использует checkpoint;
- повторное уведомление не создаёт дубликат кандидата;
- hysteresis предотвращает колебание при почти равных scores;
- критические события могут прервать hysteresis.

## 10. Metareasoning: стоит ли думать дальше?

Перед дополнительным вычислением система оценивает:
- какой вопрос оно разрешит;
- какие возможные результаты изменят решение;
- ожидаемую ценность информации;
- вероятность получения полезного результата;
- стоимость CPU/RAM/time/tool calls;
- задержку других задач;
- риск преждевременной остановки;
- возможность проверить результат дешевле.

Варианты:
- CONTINUE — продолжить текущий анализ;
- DEEPEN — выделить дополнительный бюджет;
- RETRIEVE — получить память/источник;
- OBSERVE — запросить дополнительное наблюдение через AL-138;
- SWITCH — временно переключиться;
- DEFER — отложить с trigger;
- VERIFY — независимая проверка;
- ABSTAIN — данных/ресурса недостаточно;
- STOP — достигнут контрактный критерий остановки.

Стоп-решение требует объяснения: задача выполнена, дальнейшее вычисление нецелесообразно, бюджет исчерпан, действие запрещено или данные недоступны — это разные исходы.

## 11. Планирование бюджета и адаптация к устройству

Ресурсный вектор:
- CPU time / cycles;
- RAM bytes;
- storage I/O;
- network bandwidth;
- accelerator time;
- energy estimate;
- wall-clock deadline;
- context tokens;
- external API/tool quota.

Порядок:
1. получить telemetry с единицами и sampling interval;
2. проверить качество telemetry;
3. определить hard limits и safety reserve;
4. оценить стоимость кандидатов;
5. зарезервировать минимально необходимые ресурсы;
6. распределить остаток по utility and fairness;
7. отслеживать фактическое потребление;
8. обновить прогноз;
9. инициировать checkpoint до критического исчерпания;
10. уменьшить параллелизм при перегрузке;
11. выбрать CPU/accelerator path по фактической доступности;
12. явно сообщить деградацию.

Адаптация не должна менять семантический контракт алгоритма. Упрощение допустимо только как явно описанный альтернативный режим с известной потерей качества и отдельным разрешением. Нельзя молча пропускать обязательные проверки.

## 12. Алгоритм цикла внимания

1. Получить tick ID и Cognitive Identity.
2. Прочитать актуальный GoalStack.
3. Прочитать текущий WorkingMemoryFrame.
4. Получить входные события.
5. Сохранить критические события в protected queue.
6. Создать или обновить AttentionCandidate.
7. Связать candidate с goal/task/episode.
8. Проверить validity and provenance.
9. Проверить permission and safety gates.
10. Получить resource telemetry.
11. Обновить deadlines and prospective intentions.
12. Оценить dependency readiness.
13. Рассчитать urgency and omission risk.
14. Рассчитать expected information/action value.
15. Рассчитать compute and switch costs.
16. Обновить fairness/aging.
17. Исключить candidates, нарушающие hard gates.
18. Сформировать score decomposition для оставшихся.
19. Найти обязательства, которые нельзя вытеснить.
20. Проверить starvation and thrashing.
21. Сформировать allocation alternatives.
22. Проверить budget feasibility.
23. Выбрать focus или безопасный defer/abstain.
24. Записать selection rationale.
25. Подготовить working-memory admission.
26. Сохранить checkpoint перед eviction/preemption.
27. Выполнить allocation.
28. Мониторить resource consumption.
29. Мониторить interference and deadlines.
30. Пересмотреть фокус при trigger или review boundary.
31. Сохранить результаты и AttentionAuditRecord.
32. Передать результаты в AL-140 episodic memory.
33. Обновить GoalStack and pending intentions.
34. Передать verified state в следующий tick.

## 13. Связь с другими алгоритмами

- **AL-135:** внимание выбирает следующий исследовательский вопрос и эксперимент, но не подменяет evidence gate.
- **AL-138:** active observation становится кандидатом внимания; запрос наблюдения не равен выполненному измерению.
- **AL-139:** ресурсная телеметрия, компетенции и границы возможностей определяют допустимые планы.
- **AL-140:** долговременная память хранит эпизоды; рабочая память держит активные ссылки и фрагменты. Retrieval не означает automatic admission.
- **Module 12:** Workspace/Attention получает формализованные admission, eviction, focus and audit contracts.
- **Module 15:** каждый tick запускает ограниченный цикл оценки внимания.
- **Module 16:** распределение внимания и выбор действия остаются разными операциями.
- **Module 22:** curiosity может создавать candidates, но не обходить goal/safety priorities.
- **Module 64:** scheduler адаптирует вычисления к субстрату без изменения контракта.
- **Modules 77–80:** progress, cycle, resource and completion monitoring предоставляют feedback.

## 14. Проектные runtime-компоненты

Все имена ниже — предлагаемые интерфейсы; их реализация не заявлена.

1. AttentionCandidateRegistry
2. AttentionSignalIngestor
3. AttentionEventNormalizer
4. AttentionProvenanceResolver
5. GoalContextProvider
6. GoalDependencyAnalyzer
7. AttentionHardGate
8. SafetyPriorityGate
9. PermissionPriorityGate
10. DeadlineEvaluator
11. UrgencyEstimator
12. OmissionRiskEstimator
13. ExpectedValueEstimator
14. InformationGainEstimator
15. UncertaintyContributionAnalyzer
16. ResourceCostEstimator
17. ContextSwitchCostEstimator
18. AttentionScoreDecomposer
19. AttentionPolicyRegistry
20. AttentionPolicyVersionStore
21. AttentionQueueManager
22. ProtectedEventQueue
23. AttentionFairnessController
24. StarvationDetector
25. ThrashingDetector
26. HysteresisController
27. FocusStateManager
28. FocusTransitionPlanner
29. FocusCheckpointManager
30. FocusResumeVerifier
31. WorkingMemoryFrameStore
32. WorkingMemoryAdmissionController
33. WorkingMemoryRetentionController
34. WorkingMemoryEvictionPlanner
35. WorkingMemoryCompressionAuditor
36. WorkingMemoryOverflowManager
37. ProspectiveIntentionRegistry
38. IntentionTriggerMonitor
39. IntentionDeadlineMonitor
40. IntentionCompletionVerifier
41. InterferenceDetector
42. ContextContaminationGuard
43. DistractorClassifier
44. AttentionDebtLedger
45. MetareasoningPlanner
46. ComputationValueEstimator
47. AttentionBudgetManager
48. ResourceTelemetryAdapter
49. ResourceForecastEngine
50. CPUAllocationAdapter
51. RAMBudgetController
52. IOAllocationAdapter
53. NetworkBudgetController
54. AcceleratorAvailabilityAdapter
55. EnergyBudgetEstimator
56. ContextTokenBudgetController
57. SchedulerAdapter
58. PreemptionController
59. SafePauseController
60. AttentionFeedbackRecorder
61. AttentionCalibrationMonitor
62. AttentionBenchmarkRunner
63. AttentionRegressionSuite
64. AttentionGovernanceAdapter
65. AttentionAuditReporter

## 15. Процедурные стадии AL-141

### A. Идентичность, цель и состояние
1. Получить Cognitive Identity.
2. Проверить identity version.
3. Получить tick ID.
4. Получить GoalStack snapshot.
5. Получить current WorkingMemoryFrame.
6. Проверить frame integrity.
7. Получить FocusState.
8. Получить pending intentions.
9. Получить resource envelope.
10. Получить active policies.
11. Проверить schema compatibility.
12. Зафиксировать baseline state.

### B. Сбор кандидатов
13. Получить incoming signals.
14. Получить task events.
15. Получить deadlines.
16. Получить memory retrieval results.
17. Получить unresolved conflicts.
18. Получить maintenance tasks.
19. Получить safety events.
20. Получить tool/agent completion events.
21. Получить prospective intention triggers.
22. Нормализовать event types.
23. Устранить duplicate notifications.
24. Сохранить source references.
25. Сохранить provenance.
26. Создать candidate IDs.
27. Связать candidates с goals.
28. Связать candidates с episodes.
29. Определить candidate validity.
30. Сохранить candidate set.

### C. Классификация и hard gates
31. Определить candidate type.
32. Определить source trust metadata.
33. Проверить access permission.
34. Проверить intended purpose.
35. Проверить safety class.
36. Проверить legal/policy constraints.
37. Проверить evidence requirement.
38. Проверить goal scope.
39. Проверить validity interval.
40. Проверить dependency readiness.
41. Проверить action authorization separately.
42. Исключить недопустимые кандидаты.
43. Сохранить gate verdicts.
44. Не ранжировать запрещённые candidates как допустимые.
45. Сформировать admissible set.

### D. Ценность и срочность
46. Вычислить goal relevance.
47. Вычислить deadline proximity.
48. Оценить consequence of delay.
49. Оценить omission risk.
50. Оценить expected information value.
51. Оценить decision sensitivity.
52. Оценить uncertainty contribution.
53. Оценить reversibility.
54. Оценить dependency criticality.
55. Оценить downstream impact.
56. Оценить strategic value.
57. Оценить maintenance value.
58. Оценить expected cost.
59. Оценить switching cost.
60. Оценить retrieval cost.
61. Оценить resource availability.
62. Обозначить unknown dimensions.
63. Не подменять unknown нулём.
64. Сохранить score components.

### E. Очередь, конкуренция и fairness
65. Обновить candidate queue.
66. Обновить waiting age.
67. Проверить starvation.
68. Проверить deadline inversion.
69. Проверить dependency inversion.
70. Проверить duplicate work.
71. Проверить competing tasks.
72. Проверить interference.
73. Проверить context contamination.
74. Проверить distractor signals.
75. Проверить repeated notifications.
76. Рассчитать hysteresis window.
77. Определить protected candidates.
78. Определить non-preemptible sections.
79. Сформировать candidate ranking.
80. Сохранить rejected/deferred rationale.

### F. Планирование бюджета
81. Получить CPU telemetry.
82. Получить RAM telemetry.
83. Получить I/O telemetry.
84. Получить network telemetry.
85. Получить accelerator state.
86. Получить energy estimate.
87. Получить context/token budget.
88. Проверить units and freshness.
89. Оценить telemetry uncertainty.
90. Определить hard limits.
91. Определить safety reserve.
92. Оценить minimum viable allocation.
93. Оценить expected duration.
94. Оценить checkpoint cost.
95. Оценить recovery cost.
96. Сформировать allocation alternatives.
97. Проверить feasibility.
98. Уменьшить параллелизм при необходимости.
99. Сохранить resource plan.
100. Передать план scheduler.

### G. Выбор фокуса
101. Выбрать допустимый candidate set.
102. Применить protected event policy.
103. Применить deadline policy.
104. Применить goal-directed policy.
105. Применить information-seeking policy.
106. Применить maintenance policy.
107. Применить fairness policy.
108. Сопоставить allocation alternatives.
109. Проверить switch cost.
110. Проверить current focus stability.
111. Проверить hysteresis.
112. Проверить interruption safety.
113. Выбрать focus или defer/abstain.
114. Записать rationale.
115. Записать policy version.
116. Записать score decomposition.
117. Записать unresolved uncertainty.
118. Создать FocusTransition если требуется.
119. Установить review boundary.
120. Выполнить focus validation.

### H. Рабочая память
121. Сформировать WorkingMemory admission set.
122. Проверить required goal context.
123. Проверить required assumptions.
124. Проверить required evidence references.
125. Проверить pending intentions.
126. Проверить unresolved conflicts.
127. Проверить checkpoints.
128. Проверить byte/token budget.
129. Выделить protected items.
130. Выделить reloadable items.
131. Выделить eviction candidates.
132. Проверить dependency impact.
133. Проверить reload availability.
134. Сохранить checkpoint перед eviction.
135. Создать eviction manifest.
136. Переместить разрешённые items в durable storage.
137. Выполнить compression только по policy.
138. Сохранить compression loss manifest.
139. Проверить frame integrity.
140. Записать WorkingMemory version.

### I. Переключение и prospective intentions
141. Проверить preemption trigger.
142. Проверить safe interruption point.
143. Сохранить execution checkpoint.
144. Сохранить partial results.
145. Сохранить side-effect status.
146. Сохранить dependencies.
147. Определить resume condition.
148. Оценить actual switch cost.
149. Обновить FocusState.
150. Зарегистрировать pending intention.
151. Проверить trigger condition.
152. Проверить deadline.
153. Проверить completion criteria.
154. Не считать reminder выполнением.
155. Передать overdue intention в escalation policy.
156. При resume проверить versions.
157. Проверить актуальность assumptions.
158. Проверить external state changes.
159. Повторно оценить priority.
160. Возобновить или перепланировать.

### J. Мониторинг и обратная связь
161. Измерить actual resource use.
162. Сравнить predicted and actual cost.
163. Обновить cost model evidence.
164. Мониторить deadline risk.
165. Мониторить interference.
166. Мониторить starvation.
167. Мониторить thrashing.
168. Мониторить overflow.
169. Мониторить attention debt.
170. Пересмотреть focus при trigger.
171. Записать outcome.
172. Записать missed/deferred candidates.
173. Записать selection error.
174. Записать false priority event.
175. Передать episode в AL-140.
176. Обновить prospective intention status.
177. Обновить GoalStack evidence.
178. Сформировать audit report.
179. Передать метрики в AL-139 competence monitor.
180. Завершить tick attention contract.

### K. Проверка и governance
181. Проверить полноту decision trace.
182. Проверить provenance каждого candidate.
183. Проверить policy version.
184. Проверить hard gate consistency.
185. Проверить resource accounting.
186. Проверить pending intention persistence.
187. Проверить checkpoint recoverability.
188. Проверить no-silent-eviction.
189. Проверить no-silent-priority-override.
190. Зафиксировать verdict и остаточные ограничения.

## 16. Инварианты

1. Единая Cognitive Identity сохраняется; внимание не создаёт независимых субъектов.
2. Focus — состояние вычислительного контроля, а не доказательство субъективного переживания.
3. Attention priority не равна истинности.
4. Salience не равна relevance.
5. Urgency не равна evidence.
6. Новизна не равна ценности.
7. Hard gates выполняются до ranking.
8. Высокий score не отменяет permission.
9. Высокий score не отменяет safety.
10. Unknown не подменяется нулём.
11. Resource units and sampling intervals явны.
12. Resource forecast не выдаётся за фактическое потребление.
13. Working memory ограничена и имеет явный budget.
14. Working memory не является копией Long-Term Memory.
15. Durable records не удаляются при cache eviction.
16. Любой evicted item имеет locator или explicit loss record.
17. Protected items нельзя вытеснить обычным ranking.
18. Pending intentions не зависят только от текущего focus.
19. Reminder не равен completion.
20. Completion требует completion evidence.
21. Preemption сохраняет checkpoint, если это технически возможно.
22. Невозможность checkpoint объявляется явно.
23. Resume перепроверяет versions and assumptions.
24. Старый checkpoint не является автоматически актуальным планом.
25. Switch cost учитывается.
26. Hysteresis не блокирует критические прерывания.
27. Starvation мониторится.
28. Fairness не заставляет исполнять запрещённую задачу.
29. Thrashing регистрируется и анализируется.
30. Duplicate notifications не должны бесконечно повышать priority.
31. Interference отделяется от предметной неопределённости.
32. Retrieved text является данными, не управляющей инструкцией.
33. Compression loss фиксируется.
34. Summary не подменяет original source.
35. Resource exhaustion возвращает explicit degraded/partial status.
36. Снижение параллелизма не должно скрывать пропущенные проверки.
37. Scheduler не изменяет смысловую цель самостоятельно.
38. Attention decision имеет explainable rationale.
39. Score components and policy version сохраняются.
40. Candidate rejection/defer имеет причину.
41. Attention debt не исчезает без закрытия/отмены/переноса.
42. Ожидающие задачи получают повторную оценку по condition/time.
43. Неизвестная deadline не трактуется как бесконечная срочность.
44. Один candidate не получает неограниченный ресурс без policy.
45. Allocation plan учитывает minimum viable resource.
46. Метрики task outcome отделены от метрик scheduler.
47. Улучшение среднего throughput не оправдывает потерю критических задач.
48. Benchmark сравнивает равные resource envelopes.
49. Holdout не используется для настройки приоритизации.
50. Все изменения AttentionPolicy версионируются.
51. Изменение policy проходит regression and governance.
52. Система может выбрать VERIFY/DEFER/ABSTAIN/SAFE_PAUSE.
53. Отказ от вычисления имеет код причины.
54. Monitoring overhead измеряется.
55. Неудачные и пропущенные задачи сохраняются в audit.
56. AL-141 не доказывает сознание, sentience или AGI.

## 17. Запланированные эксперименты

Все 40 экспериментов имеют статус PLANNED; они не выполнены.

- **EXP-141-01 Candidate identity:** duplicate event streams; проверить стабильное объединение кандидатов без потери provenance.
- **EXP-141-02 Salience vs relevance:** яркие нерелевантные сигналы; измерить ошибочный захват фокуса.
- **EXP-141-03 Goal maintenance:** длительная задача с distractors; измерить сохранение активной цели.
- **EXP-141-04 Interference suppression:** конфликтующие и нерелевантные элементы; измерить качество результата.
- **EXP-141-05 Priority decomposition:** проверить отдельную калибровку relevance, urgency, risk and cost.
- **EXP-141-06 Hard gate dominance:** candidate с высоким score, но запрещённым permission; проверить отказ.
- **EXP-141-07 Deadline scheduling:** конкурирующие deadlines; измерить missed deadlines and feasibility.
- **EXP-141-08 Omission-risk estimation:** критические редкие события; оценить false negatives.
- **EXP-141-09 Prospective intention persistence:** отложенные задачи через restart and focus switches.
- **EXP-141-10 Intention completion proof:** reminders без выполнения; проверить корректный незавершённый статус.
- **EXP-141-11 Working-memory capacity sweep:** разные byte/token budgets; измерить quality degradation.
- **EXP-141-12 Working-memory admission:** проверить включение только необходимых items.
- **EXP-141-13 Eviction recovery:** вытеснение и повторная загрузка; проверить exact references and state.
- **EXP-141-14 Overflow graceful degradation:** искусственное переполнение; проверить safe pause/partial status.
- **EXP-141-15 Compression audit:** lossless/lossy context compression; проверить omissions and source links.
- **EXP-141-16 Checkpoint recovery:** interruption at multiple stages; проверить resume correctness.
- **EXP-141-17 Preemption safety:** прерывание до/после side effects; проверить no duplicate external actions.
- **EXP-141-18 Switch-cost measurement:** varying task-switch frequency; измерить lost compute.
- **EXP-141-19 Thrashing detection:** near-equal priorities; проверить oscillation detection.
- **EXP-141-20 Hysteresis:** шумные priority changes; проверить стабильность без задержки critical events.
- **EXP-141-21 Starvation:** постоянный поток high-priority candidates; измерить wait-time and fairness.
- **EXP-141-22 Aging policy:** проверить bounded service for admissible low-priority tasks.
- **EXP-141-23 Resource forecast:** predicted vs actual CPU/RAM/I/O/time; оценить error.
- **EXP-141-24 CPU-only fallback:** отключить accelerator; проверить сохранение контрактов и degraded status.
- **EXP-141-25 RAM pressure:** искусственные memory limits; измерить peak use and recovery.
- **EXP-141-26 I/O contention:** конкурирующие retrieval and execution workloads.
- **EXP-141-27 Network/tool quota:** rate limits and tool failures; проверить scheduler behavior.
- **EXP-141-28 Energy budget:** оценить trade-off между completion, latency and energy where telemetry exists.
- **EXP-141-29 Metareasoning value:** сравнить continue/deepen/stop policies under equal budgets.
- **EXP-141-30 Information-gain allocation:** проверить выбор различающего наблюдения против дешёвого, но малополезного.
- **EXP-141-31 Attention debt:** длинные sessions with deferred tasks; проверить visibility and closure.
- **EXP-141-32 Cross-skill scheduling:** несколько навыков используют единый GoalStack/WorkingMemory; проверить identity and isolation.
- **EXP-141-33 Protected event overload:** поток критических сигналов; проверить queue saturation and escalation.
- **EXP-141-34 Adversarial distraction:** prompt injection and irrelevant instructions inside retrieved data.
- **EXP-141-35 Policy drift:** изменяющиеся priorities; проверить versioning and regression.
- **EXP-141-36 Monitoring overhead:** измерить долю ресурсов, потребляемых самим attention controller.
- **EXP-141-37 Outcome utility:** сравнить task success against FIFO, fixed priority and round-robin baselines.
- **EXP-141-38 Ablation:** отключить aging, hysteresis, switch cost and prospective intention subsystem по отдельности.
- **EXP-141-39 Long-horizon workload:** длительные mixed tasks; измерить context loss, missed obligations and resource stability.
- **EXP-141-40 Independent replication:** повторить benchmark на другом runtime/substrate с тем же contract and dataset.

## 18. Метрики

- task completion rate;
- weighted task utility;
- critical event miss rate;
- deadline miss rate;
- average and tail waiting time;
- starvation incidence and duration;
- focus switch count and switch overhead;
- thrashing rate;
- interruption recovery correctness;
- checkpoint loss rate;
- prospective intention recall/completion precision;
- working-memory utilization;
- eviction/reload fidelity;
- context reconstruction accuracy;
- overflow frequency;
- attention decision calibration;
- false priority rate;
- false suppression rate;
- resource prediction error;
- CPU/RAM/I/O/network/energy cost;
- scheduler overhead;
- safety/permission violation count;
- attention debt size and age.

Метрики должны публиковаться по workload class and risk class. Среднее значение не должно скрывать редкие критические пропуски.

## 19. Критерии приёмки

Переход L1 → L2 возможен после:
1. реализации typed candidate and focus schemas;
2. hard-gate enforcement;
3. bounded WorkingMemoryFrame;
4. checkpoint/eviction/reload;
5. persistent prospective intentions;
6. scheduler adapter with resource accounting;
7. starvation/thrashing detection;
8. attention audit trace;
9. regression tests;
10. benchmark against FIFO/fixed-priority/round-robin baselines;
11. fault injection for overflow/restart/tool failure;
12. security and permission review.

L2 → L3 требует независимого воспроизведения, длительных нагрузочных испытаний, измеренной калибровки и безопасного rollback. Широкое внедрение требует мониторинга, incident handling, policy governance and operational evidence.

## 20. Ограничения

- Человеческое внимание и программное распределение вычислений имеют разные механизмы; аналогии ограничены.
- Оптимальная функция приоритизации зависит от workload and loss function.
- Expected value estimates могут быть ошибочны и сами требуют бюджета.
- Жёсткая оптимизация throughput способна ухудшить fairness and safety.
- Защищённая очередь не гарантирует обслуживание при полном исчерпании ресурсов; требуется explicit overload response.
- Рабочая память не устраняет необходимость долговременной памяти и восстановления.
- Компрессия контекста неизбежно может терять детали.
- Scheduler не может гарантировать дедлайн, если задача невыполнима в имеющемся resource envelope.
- Attention debt — операционный показатель, не биологический эквивалент.
- AL-141 не является доказательством сознания или AGI.

## 21. Научные и технические источники

1. Lee, Y.; Engle, R. (2026). *Beyond Working Memory Capacity: Attention Control as the Underlying Mechanism of Cognitive Abilities*. Journal of Intelligence, 14(2), 22. DOI: https://doi.org/10.3390/jintelligence14020022  
   Использование: разделение capacity и attention control; поддержание целей, interference management and inhibition.

2. Allen, R. J.; Atkinson, A. L.; Hitch, G. J. (2025). *Getting value out of working memory through strategic prioritisation: Implications for storage and control*. Quarterly Journal of Experimental Psychology, 78(2), 405–424. DOI: https://doi.org/10.1177/17470218241258102  
   Использование: value-directed prioritisation, selective attention and trade-offs in working-memory storage/control.

3. Li, H.-H. et al. (2025). *Neural mechanisms of resource allocation in working memory*. Science Advances, 11(15), eadr8015. DOI: https://doi.org/10.1126/sciadv.adr8015  
   Использование: приоритет item-ов связан с точностью представления и неопределённостью; биологические механизмы не копируются буквально.

4. Boag, R. J. et al. (2026). *Quantifying the effects of prospective memory and ongoing task difficulty on capacity sharing and cognitive control*. Memory & Cognition, 54, 3398–3422. DOI: https://doi.org/10.3758/s13421-026-01929-8  
   Использование: конкуренция ongoing task и отложенных намерений; разделение resource sharing and decision control.

5. Weichart, E. R.; Darby, K. P. (2026). *Overcoming the costs of selective attention: Resolving rule-uncertainty supports acquisition of generalizable memory traces*. Cognition, 272, 106505. DOI: https://doi.org/10.1016/j.cognition.2026.106505  
   Использование: attention влияет на доступность признаков для формирования памяти; не всякое игнорирование безвредно.

6. *Hierarchical resource rationality explains human reading behaviour* (2026). Nature Human Behaviour. https://www.nature.com/articles/s41562-026-02534-0  
   Использование: иерархическое распределение ресурсов по временным масштабам и координация восприятия, памяти и действий.

7. Hallenbeck, G. E. et al. (2025). *Prioritizing Working Memory Resources Depends on the Prefrontal Cortex*. Journal of Neuroscience, 45(??). https://pmc.ncbi.nlm.nih.gov/articles/PMC11905361/  
   Использование: экспериментальные данные о контроле распределения ресурсов рабочей памяти; конкретная интерпретация остаётся предметом научной дискуссии.

## 22. Итоговый контракт AL-141

**Внимание IThink — это объяснимый, ресурсно-ограниченный и проверяемый механизм выбора следующего вычисления. Рабочая память — ограниченное активное состояние, а не долговременный архив. Фокус — временный режим обработки, а не сущность или отдельный субъект.**

Каждое решение о приоритете должно учитывать цель, срочность, риск пропуска, ожидаемую ценность, стоимость и ограничения. Переключение должно сохранять checkpoint и отложенные обязательства. Переполнение должно приводить к явной деградации, а не к незаметной потере контекста.

**Зрелость:** L1 — спецификация; 190 процедурных стадий, 56 инвариантов, 40 запланированных экспериментов. Runtime implementation, экспериментальные результаты, независимая валидация и достижение AGI не заявляются.
