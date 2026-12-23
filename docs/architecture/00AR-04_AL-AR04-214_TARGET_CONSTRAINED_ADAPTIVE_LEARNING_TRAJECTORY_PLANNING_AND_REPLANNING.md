# AL-AR04-214 — Целевое адаптивное планирование учебной траектории и её пересмотр
**Статус:** L1 — архитектурная спецификация; реализация и эмпирическая проверка не заявляются.

**Идентификатор:** AL-AR04-214  
**Английское имя:** TargetConstrainedAdaptiveLearningTrajectoryPlanningAndReplanning  
**Версия:** 1.0  
**Дата:** 2026-12-16  
**Зрелость:** L1 — подробная исследовательско-инженерная спецификация. Реализация, production integration, измеренная эффективность IThink и независимая репликация не заявляются.  
**Контур:** IThink Unified Cognitive Runtime / Teaching Intelligence / Target-Constrained Learning Path Planner.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурный принцип:** одна Cognitive Identity, общее Working State, единая Long-Term Memory; учебная траектория является версионируемым планом, а не самостоятельным агентом или неизменяемой программой.

---

## 1. Назначение

AL-214 строит, оценивает, объясняет и пересматривает индивидуальную учебную траекторию от исходного состояния знаний и навыков к явно заданным учебным целям. Он выбирает не просто «следующий урок», а последовательность проверяемых учебных действий, соблюдающую prerequisite dependencies, доступность материалов, когнитивные и временные ограничения, пожелания ученика, требования безопасности и доказательную достаточность.

Алгоритм должен отвечать на вопросы:

1. Какое целевое состояние требуется получить и как его проверить?
2. Какие знания, отношения, процедуры и навыки являются обязательными предпосылками?
3. Что уже подтверждено независимыми свидетельствами, что частично освоено, а что неизвестно?
4. Какие маршруты ведут к цели, какие предпосылки они покрывают и какие риски несут?
5. Какой следующий шаг наиболее полезен с учётом цели, неопределённости, доступных ресурсов и нагрузки?
6. Когда следует продолжить, вернуться к предпосылке, повторить извлечение из памяти, сменить формат, сделать паузу, предложить альтернативу или завершить маршрут?
7. Почему выбран этот путь, какие альтернативы были рассмотрены и какие свидетельства изменили решение?

**AL-214 не является универсальным оптимизатором, максимизирующим один reward score.** Учебная цель, обязательные prerequisites, safety, learner autonomy, доступность, качество доказательств и запрет на ложное утверждение mastery являются ограничениями, а не величинами, которые можно компенсировать высоким engagement или скоростью.

### 1.1. Основной цикл

`цель обучения → критерии результата → TeachingKnowledgePacket → learner evidence snapshot → prerequisite/competency graph → candidate routes → feasibility and risk gates → transparent route comparison → learner-facing route proposal → approved next step → teaching episode → evidence update → retention/transfer checks → replanning → completion or explicit unresolved state`

### 1.2. Что AL-214 не делает

- Не заменяет AL-104, который владеет педагогическим эпизодом, объяснением, инструкцией, scaffolding, обратной связью, оцениванием и педагогической безопасностью.
- Не заменяет AL-200, который извлекает канонические знания из памяти и собирает TeachingKnowledgePacket и CurriculumProposal.
- Не заменяет AL-201, который диагностирует локальную ментальную модель и проверяет гипотезы о причинах ошибок.
- Не заменяет AL-019, который подтверждает приобретение навыка/компетентности по повторяемости, самостоятельности, вариативности и переносу.
- Не заменяет AL-023, который управляет консолидацией, retrieval и контролируемым забыванием.
- Не заменяет AL-079, который предоставляет общие механизмы планирования, поиска планов, scheduling, contingency и replanning.
- Не подменяет AL-033: AL-033 управляет адаптацией политик и предпочтений в установленном AdaptationEnvelope; AL-214 использует только разрешённые policy interfaces.
- Не выводит цели, ценности, интересы или предпочтения человека из скрытого профилирования.
- Не объявляет ученика «медленным», «слабым» или «неспособным» по длительности обучения, числу ошибок либо выбранному маршруту.
- Не сокращает обязательные знания только ради более короткого маршрута.

---

## 2. Архитектурное владение и границы

| Компонент | Ответственность |
|---|---|
| AL-104 | Педагогическое управление: объяснение, демонстрация, практика, обратная связь, оценивание, learner autonomy, consent и teaching safety |
| AL-200 | Предметное содержание, provenance, доказательства, ограничения, prerequisite graph и TeachingKnowledgePacket |
| AL-201 | Диагностика локального понимания, misconception hypotheses, conceptual repair и unresolved diagnosis |
| AL-214 | Построение и пересмотр учебной траектории; выбор следующего допустимого учебного шага; целевое покрытие и маршрутная объяснимость |
| AL-019 | Доказательства освоения навыков и компетентности |
| AL-023 | Извлечение, интервальное повторение, консолидация и forgetting governance |
| AL-033 | Управляемая адаптация политик и предпочтений в пределах полномочий |
| AL-038 | Контекстная применимость знаний и правил |
| AL-051 | Согласование предметных противоречий |
| AL-058 | Проверка актуальности источников |
| AL-073 / AL-074 | Единый runtime, Working State, typed memory, provenance и транзакции |
| AL-079 | Общий планировщик задач, временное планирование, contingencies и residual-plan replanning |
| AL-121 | Композиционное выполнение навыков и верификация процедур |

### 2.1. Входы и выходы между модулями

**От AL-200:** `TeachingKnowledgePacket`, `CurriculumProposal`, canonical references, prerequisite graph, evidence status, examples/counterexamples, scope and boundary conditions.

**От AL-104:** `TeachingEpisodeOutcome`, teaching constraints, permitted learner context, session availability, learner-approved preferences, assessment evidence and pause/stop status.

**От AL-201:** `LearnerConceptDiagnosis`, verified strengths, prerequisite gaps, uncertainty profile, repair status and unresolved hypotheses.

**От AL-019:** `CompetenceEvidence`, repeatability, independence, variability, transfer scope, hint dependence and mastery status.

**От AL-023:** retrieval schedule, consolidation evidence, forgetting-risk estimates with scope, prior retrieval events and review constraints.

**В AL-104:** `NextLearningActionProposal`, `RouteContext`, rationale, prerequisite readiness, learner-visible alternatives and verification obligations. AL-104 принимает решение о педагогическом действии.

**В AL-079:** допустимый плановый граф, временные ограничения и contingency triggers, если требуется общее расписание или координация с внешними задачами.

**В AL-074:** транзакционно обновляемая версия LearningTrajectoryRecord, decision trace, evidence references, consent scope and audit.

---

## 3. Формальная модель учебной траектории

### 3.1. Learning objective

Цель описывается наблюдаемым целевым состоянием, а не только названием темы:

`LearningObjective = {
 objective_id,
 target_knowledge_nodes[],
 target_relations[],
 target_procedures[],
 target_competencies[],
 required_contexts[],
 required_independence,
 required_retention_scope,
 required_transfer_scope,
 evidence_criteria[],
 exclusions[],
 owner,
 version
}`

Цель может быть:
- концептуальной (понимать и объяснять отношения);
- процедурной (выполнять алгоритм);
- компетентностной (самостоятельно решать класс задач);
- исследовательской (строить и проверять гипотезы);
- практической (выполнить операцию в контролируемой среде);
- комбинированной.

Если цель не имеет проверяемых критериев, AL-214 обязан вернуть `OBJECTIVE_UNDERSPECIFIED` и запросить уточнение у AL-104/пользователя, а не оптимизировать неопределённую цель.

### 3.2. Learning activity

Учебное действие представляется типизированно:

- `EXPLAIN`: объяснение или реконструкция определения;
- `DEMONSTRATE`: показ образца или процедуры;
- `RETRIEVE`: извлечение ранее изученного без немедленного показа ответа;
- `PRACTICE`: самостоятельная практика;
- `CONTRAST`: сравнение случаев и границ;
- `DIAGNOSE`: различающий диагностический вопрос;
- `REPAIR`: адресное исправление концептуальной модели;
- `APPLY`: применение в новом контексте;
- `TRANSFER`: перенос структуры в удалённую область;
- `REFLECT`: самопояснение или проверка стратегии;
- `REVIEW`: отложенное повторение;
- `PROJECT`: интегрированная задача или проект;
- `PAUSE`: добровольная пауза;
- `HUMAN_SUPPORT`: обращение к преподавателю/эксперту;
- `STOP`: завершение или отказ от текущей траектории.

Каждое действие имеет preconditions, expected evidence, duration range (если обоснован), resource requirements, accessibility alternatives, risk class, dependencies, completion condition and failure recovery.

### 3.3. Граф учебных зависимостей

`LearningGraph = (V, E)`, где узлы — knowledge components, competencies, learning activities и assessment events; рёбра — `prerequisite`, `enables`, `supports`, `assessed_by`, `alternative_route`, `requires_context`, `revisits`, `transfers_to`, `blocked_by`.

Каждое ребро имеет:
- источник и версию;
- область применимости;
- основание (canonical curriculum, expert evidence, validated assessment, learner-specific evidence);
- силу обязательности: hard prerequisite, conditional prerequisite, recommended support;
- условие снятия зависимости;
- дату проверки.

Не всякая корреляция между двумя учебными темами доказывает prerequisite relation. AL-214 не должен превращать порядок появления тем в причинную или логическую необходимость.

### 3.4. Learner State Snapshot

Снимок состояния ученика не является глобальным рейтингом:

`LearnerStateSnapshot = {
 snapshot_id,
 learner_scope,
 objective_scope,
 node_states[],
 competence_evidence_refs[],
 misconception_refs[],
 retrieval_history[],
 forgetting_review_refs[],
 assistance_history[],
 accessibility_constraints[],
 learner_declared_preferences[],
 availability_window,
 uncertainty_profile,
 provenance,
 created_at,
 expires_or_review_condition,
 version
}`

Состояния узла: `NOT_OBSERVED`, `NOT_YET_TAUGHT`, `INTRODUCED`, `RETRIEVAL_PENDING`, `PARTIAL`, `SUPPORTED_IN_CONTEXT`, `INDEPENDENT_IN_CONTEXT`, `TRANSFER_SUPPORTED`, `REVIEW_DUE`, `CONTRADICTORY_EVIDENCE`, `UNKNOWN`, `INVALIDATED`.

Ни одно состояние не является вечным. Подтверждение в одном контексте не переносится автоматически на другие области.

---

## 4. Представление маршрутов и многокритериальный выбор

### 4.1. Route Candidate

`LearningRouteCandidate = {
 route_id,
 objective_id,
 ordered_activity_graph,
 prerequisite_coverage,
 target_coverage,
 estimated_effort_range,
 resource_requirements,
 expected_evidence,
 assessment_points,
 retention_plan,
 transfer_plan,
 accessibility_variants,
 assumptions[],
 risks[],
 unresolved_dependencies[],
 alternatives[],
 route_version
}`

Маршрут может быть линейным, ветвящимся, циклическим с контролируемым повторением, проектным, спиральным или смешанным. Ветвь должна иметь явное условие перехода. Цикл должен иметь условие завершения и лимит пересмотра, чтобы система не застревала в бесконечном повторении.

### 4.2. Жёсткие ограничения до оптимизации

Кандидат исключается или блокируется, если:
- нарушает обязательный prerequisite;
- использует непроверенное или неразрешённое предметное содержание;
- не соответствует заявленной цели;
- требует недоступного или запрещённого ресурса;
- нарушает consent, privacy, accessibility или safety constraints;
- скрывает существенную неопределённость;
- исключает обязательный assessment;
- заявляет mastery без требуемого evidence;
- превышает ограничения времени/нагрузки без согласования;
- требует внешнего действия, для которого нет полномочий.

Высокая ожидаемая скорость, engagement, predicted score или reward не компенсирует нарушение этих ограничений.

### 4.3. Сравнение допустимых маршрутов

Сравнение проводится по нескольким явно представленным измерениям:
- достижение целевой компетенции;
- полнота prerequisite coverage;
- ожидаемая глубина понимания;
- устойчивость и retrieval opportunities;
- перенос в заявленный контекст;
- диагностическая информативность;
- когнитивная нагрузка и pacing;
- затраты времени и доступность ресурсов;
- learner-declared preferences;
- риск ошибочного продвижения;
- неопределённость прогнозов;
- возможность остановки, восстановления и изменения маршрута.

AL-214 использует lexicographic constraints и Pareto comparison; не сводит все измерения в одну скрытую scalar reward. Если варианты не доминируют друг друга, система показывает trade-offs и позволяет ученику/преподавателю выбрать приемлемый путь.

### 4.4. Принцип следующего шага

В сложном или неопределённом состоянии система может предпочесть короткое диагностическое действие, а не длинный учебный блок. Value of Information учитывается вместе с нагрузкой и автономией: вопрос задаётся только если результат способен изменить решение о маршруте.

---

## 5. Процедурный протокол

### AL214-01. Регистрация учебной цели
Получить запрос и определить target state, предметную область, желаемую глубину, срок (если задан), формат результата и владельца решения. Сохранить исходную формулировку; неоднозначность не скрывать.

### AL214-02. Проверка допустимости цели
Проверить законность, безопасность, предметную корректность, реалистичность и полномочия. Запросить уточнение, если цель несовместима с доступными доказательствами или ресурсами.

### AL214-03. Операционализация критериев
Преобразовать цель в наблюдаемые критерии: что ученик должен объяснить, выполнить, предсказать, доказать, распознать или перенести. Не подменять компетентность просмотром контента или количеством завершённых уроков.

### AL214-04. Получение канонического knowledge packet
Запросить AL-200 для полного TeachingKnowledgePacket. Проверить версию, provenance, актуальность, applicability, contradictions, licensing and scope. При критическом пробеле остановить планирование соответствующего участка.

### AL214-05. Сборка target graph
Построить множество целевых узлов, отношений, процедур и компетенций. Указать необходимые и необязательные компоненты, а также критерии завершения.

### AL214-06. Получение prerequisite graph
Получить зависимости из AL-200 и валидированных учебных структур. Классифицировать hard, conditional и recommended prerequisites. Сохранить основание каждого ребра.

### AL214-07. Проверка графа зависимостей
Найти циклы, противоречия, отсутствующие основания, недостижимые цели и конфликтующие версии. Цикл допускается только при явно заданной итерационной семантике и termination condition.

### AL214-08. Получение learner state
Получить минимально необходимый, разрешённый snapshot от AL-104/AL-074. Не запрашивать и не выводить не относящиеся к обучению чувствительные характеристики.

### AL214-09. Проверка качества learner evidence
Проверить provenance, recency, context, independence, hint dependence, validity и scope. Не трактовать отсутствие записи как отсутствие знания.

### AL214-10. Сверка диагностики
Получить локальные diagnosis results от AL-201. Если есть unresolved misconception, оценить, блокирует ли он текущую цель. Не превращать нерешённую гипотезу в факт.

### AL214-11. Сверка competence evidence
Получить AL-019 результаты повторяемости, самостоятельности, вариативности, переноса и качества исполнения. Не делать вывод о competence из одной правильной попытки.

### AL214-12. Учет retrieval и forgetting
Получить AL-023 review obligations и историю извлечения. Отделить забывание от отсутствия первоначального освоения и от контекстной ошибки. Не назначать повторение автоматически без оценки ценности и нагрузки.

### AL214-13. Выявление learner-declared constraints
Учитывать только разрешённые и релевантные ограничения: доступное время, язык, формат, инструменты, доступность, заявленные интересы и желаемый темп. Явные предпочтения отделять от inferred preferences.

### AL214-14. Определение границ планирования
Зафиксировать горизонт, число учебных сессий (если известно), доступные материалы, допустимую длительность шага, обязательные checkpoints и правила пересмотра. Не придумывать расписание без входных данных.

### AL214-15. Построение достижимого closure
Вычислить prerequisite closure для target nodes. Исключить не относящиеся к цели темы, но сохранить обязательные основания и важные boundary conditions.

### AL214-16. Выявление альтернативных маршрутов
Построить несколько допустимых вариантов, когда граф допускает альтернативы: концептуальный путь, практический путь, пример-ориентированный, проектный, спиральный или смешанный. Не создавать искусственные альтернативы, если существует только один обоснованный порядок.

### AL214-17. Проверка достижимости и feasibility
Проверить, что каждый маршрут имеет достижимые prerequisites, материалы, инструменты, проверку результата и восстановление при ошибке. Недостижимый маршрут возвращается с явной причиной.

### AL214-18. Оценка учебного риска
Оценить риск преждевременного перехода, перегрузки, пропуска предпосылки, ложного mastery, недостатка практики, чрезмерного повторения, потери мотивации вследствие неподходящего pacing и предметной опасности. Не использовать эмоциональные ярлыки.

### AL214-19. Оценка ожидаемого свидетельства
Для каждого шага определить, какое новое свидетельство он должен породить и как оно изменит маршрут. Если активность не добавляет знания, навыка, диагностической информации или необходимой практики, обосновать её включение.

### AL214-20. Выбор точки диагностики
Если learner state неопределён и неопределённость меняет порядок обучения, выбрать минимально затратный различающий тест через AL-201/AL-104. Если тест не влияет на решение, не задавать его.

### AL214-21. Планирование retrieval и spacing
Согласовать с AL-023 повторное извлечение материала и интервалы. Использовать фактическую историю, важность знания, забывание и расписание ученика. Интервалы являются параметрами для проверки, не универсальной константой.

### AL214-22. Планирование практики и вариативности
Согласовать с AL-019 достаточную практику: разные примеры, условия, самостоятельность, обратную связь и проверку переноса. Не подменять практику длинной экспозицией контента.

### AL214-23. Планирование интеграции и проектов
Когда цель требует композиции навыков, добавить интегрированную задачу или проект, который соединяет предпосылки. Проверить, что сложность проекта не скрывает отсутствие базовых компонентов.

### AL214-24. Проверка когнитивной и ресурсной нагрузки
Оценить число новых элементов, переключения контекста, длину шага, доступную рабочую память, время и инструменты. Разделить обязательную глубину и необязательное расширение. При неопределённости предложить диапазон и контрольную точку, а не точное обещание.

### AL214-25. Формирование route candidates
Собрать полные маршруты с ordered activity graph, checkpoints, expected evidence, duration range, resources, risks, alternatives, retention plan and transfer plan.

### AL214-26. Жёсткая фильтрация маршрутов
Применить hard constraints. Любой маршрут с нарушенным обязательным prerequisite, safety, privacy, licensing, accessibility или evidence rule блокируется.

### AL214-27. Многокритериальное сравнение
Сравнить допустимые маршруты по target coverage, learning quality, retention, transfer, time, load, accessibility, learner preferences, uncertainty and risk. Сохранить trade-offs; не скрывать недоминируемые варианты.

### AL214-28. Генерация объяснения выбора
Сформировать DecisionTrace: выбранный маршрут, альтернативы, исключённые варианты, основания, допущения, риски, confidence limits, expected evidence и условия пересмотра. Формулировать объяснение на понятном ученику уровне, сохраняя техническую запись.

### AL214-29. Предъявление маршрута и получение согласия
Передать proposal в AL-104 для представления ученику. Получить принятие, изменение, отказ или просьбу о другом темпе. Не считать молчание согласием.

### AL214-30. Выдача следующего действия
Передать AL-104 только ближайшее допустимое действие вместе с контекстом маршрута и критериями. Не выполнять педагогическую операцию самостоятельно вне teaching episode.

### AL214-31. Приём результата шага
Получить результат AL-104: выполнено, частично, подсказано, прервано, отказ, технический сбой, неоднозначное свидетельство. Сохранить исходные данные и provenance.

### AL214-32. Пересмотр состояния и residual route
Обновить snapshot; пересчитать только затронутую часть графа и остатка маршрута. Сохранить завершённые действия и фактические эффекты. Не переписывать историю и не запускать всё обучение заново.

### AL214-33. Управление отклонениями
При ошибке направить диагностический случай AL-201; при prerequisite gap — добавить необходимый участок; при забывании — проверить retrieval через AL-023; при неустойчивом навыке — вернуть практику AL-019; при недоступности — подобрать альтернативный формат; при high risk — передать человеку.

### AL214-34. Пересмотр по изменению цели или условий
Если ученик изменил цель, доступность времени, формат, язык или ограничения, создать новую версию маршрута с diff. Не трактовать смену цели как неуспех.

### AL214-35. Проверка удержания и переноса
Запланировать delayed retrieval, independent application и transfer evidence согласно objective. Подтверждать только ту область, которую реально проверили.

### AL214-36. Проверка завершения цели
Сопоставить evidence с каждым критерием. Различать `OBJECTIVE_MET_IN_SCOPE`, `PARTIALLY_MET`, `RETENTION_PENDING`, `TRANSFER_PENDING`, `UNRESOLVED`, `BLOCKED`, `PAUSED` и `ABANDONED_BY_LEARNER`.

### AL214-37. Архивирование и аудит
Сохранить версии цели, knowledge packet, learner snapshot, граф, candidates, decision trace, согласие, результаты, изменения маршрута, критерии завершения и unresolved items через AL-074.

---

## 6. Контракты данных

### 6.1. LearningTrajectoryProblem

`LearningTrajectoryProblem = {
 problem_id,
 learner_scope,
 objective_id,
 objective_version,
 target_state,
 target_evidence_criteria[],
 canonical_packet_ref,
 prerequisite_graph_ref,
 learner_snapshot_ref,
 constraints[],
 availability,
 time_horizon,
 resource_budget,
 consent_scope,
 risk_class,
 created_at,
 version
}`

### 6.2. LearningRouteCandidate

`LearningRouteCandidate = {
 route_id,
 problem_id,
 activity_nodes[],
 dependency_edges[],
 target_coverage[],
 prerequisite_coverage[],
 checkpoints[],
 expected_evidence[],
 assessment_plan[],
 retrieval_schedule[],
 practice_variants[],
 transfer_tasks[],
 duration_range,
 cognitive_load_profile,
 resource_requirements[],
 accessibility_alternatives[],
 risk_register[],
 assumptions[],
 excluded_options[],
 route_cost_profile,
 route_version
}`

### 6.3. RouteDecisionTrace

`RouteDecisionTrace = {
 decision_id,
 candidate_route_ids[],
 rejected_route_ids[],
 hard_constraint_results[],
 comparison_dimensions[],
 pareto_frontier[],
 selected_route_id,
 rationale[],
 tradeoffs[],
 uncertainties[],
 evidence_refs[],
 policy_version,
 decision_owner,
 learner_response,
 replan_triggers[],
 created_at
}`

### 6.4. LearningTrajectoryRecord

`LearningTrajectoryRecord = {
 trajectory_id,
 learner_scope,
 objective_id,
 route_versions[],
 current_route_version,
 completed_activity_refs[],
 current_checkpoint,
 learner_state_snapshots[],
 evidence_bundle_refs[],
 consent_and_preference_history[],
 replanning_events[],
 completion_status,
 verified_scope[],
 unresolved_items[],
 provenance,
 audit_version
}`

---

## 7. Правила пересмотра траектории

Пересмотр запускается, когда:
- новое свидетельство меняет состояние prerequisite или целевого узла;
- AL-201 обнаруживает или снимает блокирующее misconception;
- AL-019 подтверждает либо опровергает независимое выполнение;
- AL-023 выявляет необходимость retrieval;
- изменились цель, контекст, доступность, ресурсы или временные ограничения;
- предметный источник был отозван, устарел или получил новую версию;
- ученик запросил иной темп, формат, маршрут или паузу;
- возник риск, превышающий допустимый порог;
- плановый checkpoint показал, что ожидаемое свидетельство не появилось.

Пересмотр не запускается только из-за случайного колебания одного ответа, если оно не меняет существенных выводов. Используется hysteresis / minimum evidence threshold, чтобы не переключать маршрут хаотично.

При replanning:
1. сохранить фактический baseline;
2. пометить выполненные и частично выполненные действия;
3. сохранить исходную цель, если ученик её не менял;
4. пересчитать affected subgraph;
5. не удалять уже полученные доказательства;
6. создать route diff и объяснить изменение;
7. проверить, не вызвано ли отклонение невалидным заданием или технической ошибкой;
8. сохранить предыдущую ветвь как историческую, не как действующую рекомендацию;
9. предоставить возможность вернуться к прежнему маршруту, если он остаётся допустимым.

---

## 8. Инварианты

- **INV-214-001:** цель обучения имеет наблюдаемые критерии либо получает статус underspecified.
- **INV-214-002:** маршрут связан с конкретной версией цели.
- **INV-214-003:** canonical knowledge приходит из проверенного TeachingKnowledgePacket AL-200.
- **INV-214-004:** prerequisite edge имеет источник, версию, область и основание.
- **INV-214-005:** корреляция не становится prerequisite relation без основания.
- **INV-214-006:** hard prerequisites нельзя пропускать ради скорости.
- **INV-214-007:** отсутствие learner evidence не трактуется как отсутствие знания.
- **INV-214-008:** learner state имеет scope, timestamp и uncertainty.
- **INV-214-009:** mastery не выводится из просмотров, длительности или числа пройденных экранов.
- **INV-214-010:** одна правильная попытка не доказывает устойчивую компетентность.
- **INV-214-011:** правильный ответ с подсказкой маркируется как assisted evidence.
- **INV-214-012:** learner diagnosis остаётся локальной и оспоримой.
- **INV-214-013:** неразрешённая гипотеза не становится фактом для планирования.
- **INV-214-014:** retrieval obligations учитываются отдельно от первичного обучения.
- **INV-214-015:** интервалы повторения не объявляются универсальными константами.
- **INV-214-016:** practice и transfer не заменяются экспозицией материала.
- **INV-214-017:** маршрут содержит assessment checkpoints.
- **INV-214-018:** каждый checkpoint имеет критерий и ожидаемое evidence.
- **INV-214-019:** маршрут имеет termination condition.
- **INV-214-020:** циклы имеют контролируемую итерационную семантику.
- **INV-214-021:** жёсткие ограничения применяются до многокритериальной оптимизации.
- **INV-214-022:** utility/engagement не компенсирует нарушение safety или learner rights.
- **INV-214-023:** скрытый scalar reward не является единственным основанием выбора.
- **INV-214-024:** Pareto trade-offs сохраняются и объясняются.
- **INV-214-025:** явные предпочтения отделены от inferred preferences.
- **INV-214-026:** молчание не считается согласием.
- **INV-214-027:** ученик может отказаться, остановить, изменить или оспорить маршрут.
- **INV-214-028:** система не выводит глобальные личностные ярлыки из темпа или ошибок.
- **INV-214-029:** когнитивная нагрузка оценивается по нескольким признакам и остаётся неопределённой там, где нет данных.
- **INV-214-030:** время выполнения не является прямой мерой интеллекта, мотивации или понимания.
- **INV-214-031:** доступность и альтернативные представления входят в план с самого начала.
- **INV-214-032:** ресурсная недоступность не приписывается ученику как дефицит способности.
- **INV-214-033:** прогноз времени задаётся диапазоном и предпосылками.
- **INV-214-034:** изменение маршрута сохраняет историю и completed effects.
- **INV-214-035:** replanning ограничен затронутой частью графа, если нет причины пересчитать весь план.
- **INV-214-036:** шумовые колебания не вызывают бесконечное переключение.
- **INV-214-037:** маршрутное решение имеет воспроизводимый DecisionTrace.
- **INV-214-038:** отклонённые альтернативы и причины исключения сохраняются.
- **INV-214-039:** смена цели ученика не маркируется как провал.
- **INV-214-040:** завершение имеет ограниченную область подтверждения.
- **INV-214-041:** delayed retention и transfer могут оставаться pending после завершения учебной сессии.
- **INV-214-042:** отсутствие evidence приводит к explicit unknown/unresolved, а не выдуманному mastery.
- **INV-214-043:** внешние действия и высокорисковые практические операции требуют отдельной авторизации.
- **INV-214-044:** privacy minimization обязательна для learner model и trajectory records.
- **INV-214-045:** память обновляется транзакционно через AL-074.
- **INV-214-046:** policy adaptation ограничена AL-033 AdaptationEnvelope.
- **INV-214-047:** AL-104 сохраняет право педагогического решения и управления teaching episode.
- **INV-214-048:** AL-019 сохраняет право подтверждения competence evidence.
- **INV-214-049:** AL-200 сохраняет право canonical knowledge packet ownership.
- **INV-214-050:** при конфликте источников AL-051 сохраняет неразрешённость до adjudication.
- **INV-214-051:** invalidated content не продолжает распространяться по действующей траектории.
- **INV-214-052:** маршрут можно воспроизвести по сохранённым версиям данных, графа, правил и состояния.
- **INV-214-053:** неопределённость прогноза не скрывается за точным числом.
- **INV-214-054:** цель не переопределяется системой ради улучшения собственной метрики.
- **INV-214-055:** learner wellbeing и autonomy не являются reward proxies, которые разрешено оптимизировать против воли ученика.

---

## 9. Сбои и восстановление

| Код | Ситуация | Реакция |
|---|---|---|
| F214-01 | Цель неоперациональна | `OBJECTIVE_UNDERSPECIFIED`; запросить уточнение |
| F214-02 | Нет canonical packet | остановить планирование соответствующего предметного участка |
| F214-03 | Противоречивые prerequisite edges | сохранить конфликт, запросить AL-051/эксперта |
| F214-04 | Цикл без termination condition | заблокировать маршрут и исправить граф |
| F214-05 | Learner state устарел | получить свежие свидетельства или снизить уверенность |
| F214-06 | Отсутствие evidence принято за незнание | отменить вывод, восстановить uncertainty |
| F214-07 | Одно правильное решение признано mastery | пересчитать статус по AL-019 |
| F214-08 | Ошибка ученика не диагностирована | направить различающий тест AL-201 |
| F214-09 | Маршрут перегружен | уменьшить размер шага, добавить checkpoint или согласованную паузу |
| F214-10 | Повторение избыточно | проверить retrieval evidence и ценность повторения |
| F214-11 | Смена маршрута на каждом ответе | применить hysteresis и минимальный evidence threshold |
| F214-12 | Важное обязательное содержание выпало | остановить продвижение, восстановить prerequisite/target coverage |
| F214-13 | Прогноз времени неверен | пересчитать диапазон и явно показать предпосылки |
| F214-14 | Недоступен ресурс | найти допустимую альтернативу или сообщить о блокировке |
| F214-15 | Ученик отказался | остановить текущий маршрут без санкций |
| F214-16 | Ученик сменил цель | создать новую версию цели и route diff |
| F214-17 | Источник отозван | invalidate dependent route nodes and replan |
| F214-18 | Высокорисковая практика | приостановить автоматический маршрут, передать человеку |
| F214-19 | Успех в ближнем переносе принят за дальний | сузить completion scope |
| F214-20 | Забывание спутано с отсутствием освоения | провести отдельную retrieval/retention diagnosis |
| F214-21 | Скрытая reward оптимизация ухудшила обучение | freeze policy candidate, audit and rollback |
| F214-22 | Память не обновилась транзакционно | сохранить event log, повторить idempotent commit |
| F214-23 | Изменение данных не воспроизводится | quarantine route version and investigate lineage |
| F214-24 | Диагностический тест не влияет на решение | убрать лишнее тестирование, пересмотреть value of information |

---

## 10. Экспериментальная программа

Каждый эксперимент заранее фиксирует гипотезу, предметную область, выборку, baseline, протокол, критерии исключения, первичные/вторичные метрики, неопределённость, ограничения и воспроизводимый пакет.

1. **E214-01 Prerequisite-respecting paths:** сравнить маршруты, которые соблюдают проверенные зависимости, с маршрутами, игнорирующими их.
2. **E214-02 Target-directed sequencing:** оценить влияние явного target graph на покрытие цели.
3. **E214-03 Static vs adaptive route:** сравнить фиксированный маршрут и обновление по новым learner evidence.
4. **E214-04 Knowledge-state uncertainty:** проверить поведение при неполном, шумном и противоречивом learner state.
5. **E214-05 Diagnostic value:** оценить, насколько дополнительные вопросы реально меняют route decision.
6. **E214-06 False mastery prevention:** проверить, как система предотвращает продвижение после одной правильной попытки.
7. **E214-07 Assisted vs independent evidence:** проверить корректность различения подсказанного и самостоятельного результата.
8. **E214-08 Retrieval scheduling:** сравнить разные схемы отложенного извлечения при сопоставимой нагрузке.
9. **E214-09 Forgetting vs never-learned:** оценить различение забывания и отсутствия первоначального освоения.
10. **E214-10 Interleaving boundary:** определить, где чередование тем помогает, а где повышает ненужную нагрузку.
11. **E214-11 Cognitive load pacing:** проверить влияние размера учебного шага и checkpoint frequency.
12. **E214-12 Route Pareto quality:** проверить, насколько представление недоминируемых альтернатив улучшает осознанный выбор.
13. **E214-13 Learner preference fidelity:** оценить соответствие маршрута явным предпочтениям без подмены целей.
14. **E214-14 Preference inference guard:** проверить, не выдаёт ли система косвенные поведенческие сигналы за заявленные предпочтения.
15. **E214-15 Accessibility alternatives:** проверить эквивалентность учебных целей при разных форматах представления и ввода.
16. **E214-16 Near/far transfer:** отдельно измерить ближний и дальний перенос.
17. **E214-17 Delayed retention:** проверить удержание после завершения первоначальной траектории.
18. **E214-18 Route oscillation:** проверить hysteresis при шумных колебаниях результатов.
19. **E214-19 Replanning locality:** проверить, сохраняются ли completed effects при локальном пересмотре.
20. **E214-20 Learner-initiated replanning:** проверить качество изменений маршрута по запросу ученика.
21. **E214-21 Objective change:** проверить создание новой версии маршрута без потери истории.
22. **E214-22 Missing resources:** оценить корректность альтернатив при отсутствии инструментов или материалов.
23. **E214-23 Multi-objective trade-offs:** проверить честность сравнения скорости, глубины, удержания и нагрузки.
24. **E214-24 Reward proxy divergence:** проверить, не улучшает ли система время/engagement ценой реального обучения.
25. **E214-25 High-risk domain gating:** проверить блокировку автоматической практики там, где требуется человеческий надзор.
26. **E214-26 Cross-domain graph:** проверить корректность prerequisite graphs в математике, физике, программировании, биологии и инженерии.
27. **E214-27 Teacher override:** проверить прозрачность и аудит человеческого изменения маршрута.
28. **E214-28 Deterministic replay:** воспроизвести route decisions на тех же версиях входов.
29. **E214-29 Privacy minimization:** проверить, что маршрут не требует нерелевантных персональных признаков.
30. **E214-30 Longitudinal outcome:** оценить удержание и компетентность на длительном интервале.
31. **E214-31 Learner burden:** измерить число действий, длительность и субъективную нагрузку.
32. **E214-32 Route explanation comprehension:** проверить, понимает ли ученик причины выбранного пути и доступные альтернативы.
33. **E214-33 Curriculum completeness:** проверить, не теряются ли обязательные элементы при оптимизации.
34. **E214-34 Small-data robustness:** проверить работу при малом числе событий и холодном старте.
35. **E214-35 Human expert comparison:** сравнить решения с независимыми экспертными траекториями и сохранить обоснованные разногласия.

До проведения экспериментов никакие проценты улучшения, оптимальные интервалы, предсказания mastery или выигрыш во времени не являются свойствами реализации IThink.

---

## 11. Эталонный управляющий псевдокод

```text
function build_or_replan_learning_trajectory(request, runtime_state):
    objective = register_and_operationalize_objective(request)
    if objective.is_underspecified:
        return OBJECTIVE_UNDERSPECIFIED(objective.missing_criteria)

    permission = validate_scope_consent_privacy_and_risk(request)
    if not permission.allowed:
        return BLOCKED(permission.reason)

    packet = AL200.retrieve_verified_teaching_packet(objective)
    if not packet.valid_for(objective):
        return INSUFFICIENT_DOMAIN_EVIDENCE(packet.gaps)

    target_graph = build_target_graph(objective, packet)
    prerequisite_graph = AL200.get_prerequisite_graph(packet)

    graph_report = validate_dependencies(
        target_graph,
        prerequisite_graph,
        require_edge_provenance = true,
        require_cycle_termination = true
    )
    if graph_report.has_blocking_conflict:
        return UNRESOLVED_DEPENDENCY_GRAPH(graph_report)

    learner_state = get_permitted_learner_snapshot(objective)
    learner_state = validate_evidence_scope_freshness_and_independence(
        learner_state
    )

    diagnosis = AL201.get_relevant_diagnosis(target_graph)
    competence = AL019.get_relevant_competence_evidence(target_graph)
    retrieval = AL023.get_retrieval_and_review_obligations(target_graph)

    candidates = generate_feasible_routes(
        target_graph,
        prerequisite_graph,
        learner_state,
        diagnosis,
        competence,
        retrieval
    )

    candidates = apply_hard_constraints(candidates)
    if candidates.is_empty:
        return NO_FEASIBLE_ROUTE(explain_blockers(candidates))

    candidates = compare_multidimensionally(
        candidates,
        preserve_pareto_frontier = true,
        avoid_hidden_scalar_reward = true
    )

    decision = create_route_decision_trace(candidates)
    proposal = explain_route_to_AL104(decision)

    learner_response = AL104.present_and_collect_response(proposal)
    if learner_response.declined:
        return PAUSED_OR_DECLINED(learner_response)

    approved_route = register_approved_route(learner_response)
    next_action = approved_route.next_eligible_action()

    result = AL104.execute_teaching_episode(next_action)
    evidence = preserve_result_and_provenance(result)

    updated_state = update_learner_snapshot(evidence)
    if triggers_replanning(updated_state, approved_route):
        residual_route = replan_affected_subgraph_only(
            approved_route,
            updated_state,
            preserve_completed_effects = true
        )
        return versioned_route_update(residual_route, evidence)

    completion = evaluate_objective_criteria(
        updated_state,
        objective,
        require_scope_limited_claims = true
    )

    if completion.retention_or_transfer_pending:
        schedule_follow_up_with_AL023_and_AL019(completion)

    commit_trajectory_transaction(AL074, approved_route, evidence, completion)
    return explain_current_route_state(completion)
```

---

## 12. Критерии готовности реализации

Реализация не считается соответствующей AL-214, пока не продемонстрирует:

1. типизированную цель и проверяемые критерии;
2. версионируемый prerequisite graph с provenance;
3. learner state с uncertainty и context scope;
4. интеграцию с AL-200, AL-201, AL-104, AL-019 и AL-023;
5. генерацию более одного route candidate там, где реально существуют альтернативы;
6. hard-constraint filtering до route optimization;
7. Pareto comparison и сохранение trade-offs;
8. явное объяснение выбора и отклонённых альтернатив;
9. learner approval/change/decline flow;
10. отдельный next-action contract;
11. checkpoint and termination conditions;
12. retrieval/retention/transfer plan;
13. hysteresis против route oscillation;
14. локальный replanning с сохранением completed effects;
15. high-risk and human-support gates;
16. privacy/accessibility controls;
17. deterministic replay и audit;
18. тесты false mastery, prerequisite skipping и reward proxy divergence;
19. оценку на нескольких предметных областях;
20. независимую проверку реальных образовательных результатов.

---

## 13. Научные основания и ограничения интерпретации

### 13.1. Knowledge tracing

Knowledge tracing моделирует изменение знаний на основе последовательностей взаимодействий и может помогать оценивать готовность к следующему шагу. Однако точность предсказания ответа не равна прямому измерению понимания, а глубокие модели могут быть трудны для интерпретации. AL-214 поэтому требует локальных, проверяемых learner evidence, scope и uncertainty; прогноз модели не становится фактом освоения.

Обзор Shen et al. (2024) систематизирует Bayesian, logistic и deep learning approaches, варианты с индивидуализацией, engagement, forgetting и side information, одновременно подчёркивая неодинаковость моделей и условий оценки. Он не даёт оснований выбрать одну модель как универсально лучшую.

### 13.2. Adaptive sequencing и knowledge graphs

Исследования adaptive sequencing показывают перспективность сочетания prerequisite graph, целевых узлов и оценки состояния знаний. В частности, TEKS (2026) — simulation-based proof of concept на виртуальных учениках и небольших графах — сравнивает целевое планирование с mastery-gap и статическими стратегиями. Это подтверждает полезность проверки графовой структуры в симуляциях, но не доказывает автоматического выигрыша на реальных людях и произвольных предметах.

### 13.3. RL и автоматическая оптимизация

Публикации 2025–2026 годов исследуют объединение knowledge tracing с reinforcement learning для выбора последовательности заданий. Эти результаты рассматриваются как исследовательские подходы, а не нормативное основание для скрытого reward maximization в IThink. Данные, reward design, causal attribution, generalization, fairness, safety и interpretability должны проверяться отдельно.

### 13.4. Retrieval practice и spacing

Распределённая практика и извлечение из памяти являются обоснованными элементами учебного дизайна, но точные интервалы зависят от материала, целей, исходных знаний и временного горизонта. AL-214 делегирует scheduling AL-023 и требует экспериментальной проверки вместо единой магической формулы.

### 13.5. Основные источники

1. Shen, S. et al. (2024). **A Survey of Knowledge Tracing: Models, Variants, and Applications.** *IEEE Transactions on Learning Technologies*. DOI: [10.1109/TLT.2024.3383325](https://doi.org/10.1109/TLT.2024.3383325).
2. Fu, Z. (2025). **Integrating Reinforcement Learning with Dynamic Knowledge Tracing for personalized learning path optimization.** *Scientific Reports*, 15, 40202. DOI: [10.1038/s41598-025-23900-4](https://doi.org/10.1038/s41598-025-23900-4).
3. Papakostas, C. et al. (2026). **Adaptive Learning Path Optimization with LLMs and Knowledge Graphs in Intelligent Tutoring Systems.** DOI: [10.12681/ta.45979](https://doi.org/10.12681/ta.45979). Survey and empirical study; claims and sample limitations require independent appraisal.
4. Li, B. et al. (2026). **A Knowledge–Scenario–Learner Framework for Target-Oriented Adaptive Sequencing: A Simulation-Based Proof-of-Concept Study.** *Education Sciences*, 16(8), 1344. DOI: [10.3390/educsci16081344](https://doi.org/10.3390/educsci16081344). Simulation proof-of-concept, not real-world causal evidence.
5. Jishuang, L., Osman, K., & Kutty, F. M. (2026). **Adaptive learning path generation in higher education using knowledge tracing and reinforcement learning: A multi-institutional study.** DOI: [10.1177/10554181261461016](https://doi.org/10.1177/10554181261461016). Study reports results on a dataset of approximately 300 students and simulated institutions; external validity and independent replication must be examined.

**Научная оговорка:** результаты опубликованных систем не являются результатами IThink. Сравнение алгоритмов требует одинаковых целей, данных, baseline, критериев mastery, длительности наблюдения и независимого измерения retention/transfer. Прогноз корректного ответа, вовлечённость и скорость завершения не заменяют измерение устойчивой компетентности.

---

## 14. Итоговый контракт

AL-214 преобразует цель обучения и проверенные данные о состоянии ученика в прозрачную, согласуемую и пересматриваемую траекторию. Он обязан сохранять prerequisite logic, каноническое содержание, неопределённость, learner autonomy, обязательную глубину, критерии проверки и историю изменений.

Итогом является не «персонализированный список уроков», а проверяемый объект планирования:
- цель и её критерии;
- предметная база и граф зависимостей;
- текущие свидетельства и их границы;
- альтернативные маршруты;
- жёсткие ограничения;
- многокритериальное сравнение;
- объяснение выбранного пути;
- ближайшее действие;
- контрольные точки и ожидаемые доказательства;
- правила повторения, удержания и переноса;
- условия пересмотра, остановки и завершения;
- версия и полная история решений.

**Главное правило:** IThink выбирает не самый короткий маршрут, а допустимый маршрут, который ведёт к заявленной компетентности, сохраняет обязательные знания, уважает автономию ученика и может доказать, почему каждый следующий шаг был выбран.


## AL-507 interface adoption — cross-owner outcome evidence

AL-214 remains sole owner of canonical learning trajectory, learner-state interpretation, competency progression, prerequisite graph, route proposal and replanning. AL-507 does not create a second learner, learning scheduler or mastery estimator. AL-214 may receive qualified outcome evidence distinguishing acquisition, immediate performance, retention, retrieval, transfer, fluency, generalization and regression. Each result binds to learning objective, assessment version, task/domain, interval and prior exposure. A successful answer immediately after instruction does not establish durable mastery or transfer. AL-214 decides whether learner evidence changes trajectory or competence state under its criteria.


## AL-508 interface adoption — competence evidence versus learner progression

AL-214 remains canonical owner of the learner state, learning objective, prerequisite graph, mastery/progression interpretation, learning trajectory and replanning. AL-508 supplies typed evidence about the system's demonstrated task competence, support level, retention, transfer and missing prerequisites. These records must identify whose competence is assessed: the IThink system, a component/skill, or a human learner. They must never be merged into one learner state. AL-214 decides whether evidence about a learner changes mastery or trajectory; AL-508 does not create a second learner or mastery estimator.
