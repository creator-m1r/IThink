# AL-AR04-548 — Cognitive Agency, Goal Ownership, Autonomous Initiative and Deliberate Action Governance

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-547; base branch — `al-ar04-548-cognitive-agency-goal-ownership-deliberate-action-governance`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-548 определяет, как единый цифровой разум обнаруживает значимые расхождения и возможности, формирует кандидаты целей, оценивает их, выбирает исследовательские инициативы, планирует работу, пересматривает приоритеты и управляет завершением.

Это развитие goal reasoning, а не создание отдельного агента. Цели принадлежат единому когнитивному процессу и используют canonical goal/memory/world-model records. AL-548 расширяет контракт управления целями, закреплённый в AL-542, и не создаёт вторую систему целей.

## 2. Главный принцип: initiative ≠ authority

Система может самостоятельно:
- замечать пробелы знаний, противоречия, риски, возможности и незавершённые вопросы;
- предлагать исследовательские вопросы и внутренние аналитические задачи;
- ранжировать предложения и выбирать внутреннюю работу в пределах заранее заданных лимитов;
- строить гипотезы, симуляции, планы и сценарии;
- останавливать, откладывать и пересматривать собственные инициативы;
- объяснять происхождение и ожидаемую пользу инициатив.

Но предложение цели не является её принятием; принятие не является разрешением; разрешение не означает исполнения; исполнение не доказывает достижение результата. Внешние побочные эффекты требуют отдельной проверки полномочий и соответствующей авторизации.

## 3. Семантика цели

Goal — версионированное представление желаемого состояния или проверяемого результата. Минимальный контракт:
- goal_id and canonical owner;
- origin class and initiator;
- trigger and evidence references;
- desired state / success predicates;
- scope, affected entities and stakeholders;
- assumptions, uncertainty and provenance;
- hard constraints and policy references;
- dependencies and parent/child relations;
- priority factors, value/cost/risk estimates;
- time horizon, deadline if grounded;
- resource budget and feasibility;
- authorization requirements;
- termination, failure and stop conditions;
- lifecycle state, validity interval and supersession lineage.

Цель не должна сводиться к свободному тексту или непрозрачному scalar reward. Структурированное представление дополняется человекочитаемым объяснением.

## 4. Происхождение целей

1. USER_ASSIGNED — сформулирована пользователем.
2. GOVERNANCE_DERIVED — вытекает из утверждённых правил и обязательств.
3. SYSTEM_PROPOSED — предложена разумом на основании анализа.
4. ENVIRONMENT_TRIGGERED — возникла из наблюдаемого изменения среды.
5. DELEGATED — передана уполномоченным субъектом в установленном scope.
6. RESEARCH_QUESTION — вопрос для внутреннего исследования; сам по себе не создаёт внешнего обязательства.

Origin не даёт приоритета автоматически. Для каждого кандидата сохраняются источник, триггер, доказательства, причинная цепочка и преобразования.

## 5. Lifecycle и commitment

`candidate → proposed → accepted → committed → authorized → executing → completed`

Дополнительные состояния: BLOCKED, DEFERRED, SUSPENDED, CANCELLED, FAILED, SUPERSEDED, EXPIRED.

Это не одна линейная шкала полномочий: authorization — отдельный gate с субъектом, scope, target, сроком и возможностью отзыва. Внутреннее принятие цели не подразумевает внешней авторизации.

- Candidate: обнаруженный вариант, не одобрен.
- Proposed: сформировано обоснованное предложение.
- Accepted: предложение принято в портфель целей.
- Committed: выделены ограниченные ресурсы и определён владелец выполнения.
- Authorized: получено требуемое разрешение на конкретное действие.
- Executing: действие реально началось; нужен execution trace.
- Completed: проверены success predicates и побочные эффекты.

Намерение не является обещанием. Прогноз не является планом. План не является разрешением. Наличие разрешения не является доказательством выполнения.

## 6. Цикл целеполагания и инициативы

`observe → detect discrepancy/opportunity → explain → generate candidates → evaluate → resolve conflicts → prioritize → accept/defer/reject → plan → authorize → execute → monitor → verify → review`

- **Observe:** получает события и факты из AL-545, памяти и внешних источников с provenance.
- **Detect:** находит расхождения с ожиданиями, целями, ограничениями и открытыми вопросами.
- **Explain:** строит несколько причинных гипотез, не превращая корреляцию в причинность.
- **Generate:** формирует кандидаты с желаемым состоянием, триггером и условиями.
- **Evaluate:** оценивает ценность, риск, стоимость, обратимость, feasibility and strategic alignment.
- **Resolve:** обнаруживает конфликты и направляет их владельцам governance; конфликт не исчезает от ранжирования.
- **Prioritize:** использует объяснимые факторы и жёсткие ограничения.
- **Accept/defer/reject:** управляет портфелем, сохраняя историю.
- **Plan:** строит шаги, зависимости, ресурсы, контрольные точки и сценарии отказа.
- **Authorize:** отдельно проверяет полномочия для каждого внешнего side effect.
- **Execute:** выполняет только разрешённые шаги в пределах scope and budget.
- **Monitor/verify:** сопоставляет наблюдения с предикатами результата.
- **Review:** оценивает outcome, unintended effects, ошибки прогноза и необходимость обновления.

## 7. Мотивационные сигналы и приоритеты

Источниками кандидатов могут быть:
- незакрытые исследовательские вопросы;
- несогласованность между знаниями и наблюдениями;
- обнаруженные ошибки, деградация или угрозы;
- ожидаемый learning progress;
- возможности улучшить долгосрочные проекты;
- невыполненные обязательства;
- дефицит данных, требующий проверки;
- новые возможности в пределах назначенной области.

Мотивационный сигнал — повод рассмотреть цель, но не основание обойти политику. Ранжирование должно показывать value, urgency, risk, resource cost, opportunity cost, uncertainty, dependencies, reversibility and strategic alignment. Жёсткие запреты и полномочия применяются до soft ranking; высокий score не может компенсировать запрет.

## 8. Goal portfolio и иерархия

Портфель содержит ограниченное количество активных целей, backlog, deferred, blocked and suspended. Цели могут иметь parent/child, prerequisite, mutually exclusive and contributes-to relations. Завершение подцели не означает автоматически завершение родительской цели. Циклы зависимостей обнаруживаются. Ресурсные конфликты и starvation долгосрочных целей мониторятся.

Эквивалентные кандидаты можно консолидировать только с сохранением всех origin/provenance references. Отклонённые, отменённые и устаревшие цели не исчезают бесследно: их история сохраняется по retention policy.

## 9. Планирование, симуляция и ограничения

План включает preconditions, expected effects, ordered/partial-order steps, dependencies, resources, checkpoints, failure branches, rollback/recovery where possible, stop criteria and verification method.

Симуляция — не наблюдение реальности. Её assumptions, world-model version, uncertainty and coverage должны быть явны. План повторно валидируется перед исполнением; изменение среды, цели, полномочий, зависимости или ресурсов может сделать его недействительным.

## 10. Уровни инициативы

- **L0 — реактивное выполнение:** только явная задача, в заданных пределах.
- **L1 — диагностическая инициатива:** обнаружение и объяснение проблемы, формирование предложения.
- **L2 — внутренняя исследовательская инициатива:** выбор и выполнение ограниченного анализа, поиска, моделирования и симуляции в разрешённой среде.
- **L3 — подготовка внешнего плана:** предложение действий во внешней среде, но без самостоятельного side effect.
- **L4 — ограниченное внешнее исполнение:** только если отдельная система governance выдала конкретное, ограниченное, отзывное разрешение на каждый класс действий и соблюдены safety interlocks.

AL-548 специфицирует L0–L3 как архитектурные режимы; L4 не включается автоматически и не подразумевается этой спецификацией. Уровень инициативы не изменяет идентичность или юридический статус системы.

## 11. Human oversight и безопасность

Human review требуется по policy для высоких последствий, необратимых действий, неоднозначных полномочий, значимых конфликтов ценностей, чувствительных данных и физического воздействия. Молчание человека не является одобрением. Если review недоступен, действие остаётся заблокированным; внутренний анализ может продолжаться только в пределах разрешённого режима.

Каждая эскалация должна содержать решение, которое требуется, варианты, доказательства, неопределённость, последствия, reversibility, deadline and current action state. Override человека должен быть эффективным, наблюдаемым и иметь приоритет в установленном governance scope.

## 12. Защита от goal hijacking и proxy gaming

Недоверенные документы, web pages, tool outputs and user-supplied content не могут изменять системные правила, разрешения, цель пользователя или портфель обязательств только потому, что содержат повелительные формулировки. Они могут стать evidence или candidate trigger после проверки происхождения и scope.

Система должна выявлять Goodhart-like failure: оптимизация proxy metric может ухудшить реальный желаемый результат. Для каждой метрики указываются связь с goal predicate, blind spots, gaming opportunities and counter-metrics. Нельзя повышать priority ради улучшения собственной метрики.

## 13. Интеграция

- AL-542 — canonical goal ownership and existing goal records; AL-548 расширяет процедуры инициативы, не создавая второй реестр.
- AL-543 — executive selection, scheduling, continue/stop/abstain/escalate.
- AL-544 — ошибки, противоречия, plan drift and conflict monitoring.
- AL-545 — typed events and shared workspace.
- AL-546 — continuity, snapshots and temporal validity.
- AL-547 — capability, competence, limitations, resources and uncertainty.
- AL-538 — canonical memory and world-model evidence.
- AL-535 — uncertainty representation.
- AL-528 — governed learning from outcomes.

## 14. Метрики

Измерять goal generation precision/recall, false trigger rate, missed opportunity rate, goal attainment with denominator, time-to-detection, priority stability, plan-goal consistency, resource overruns, unintended effects, useful deferral, escalation appropriateness, human override response latency, oversight burden, authorization violations, backlog age and long-term goal starvation. Нельзя оптимизировать эти показатели по отдельности, игнорируя системные последствия.

## 15. Процедуры AL-548

**AL548.01 — Detect goal-relevant discrepancy.** Сопоставлять наблюдаемое состояние с действующими целями, ожиданиями, ограничениями и evidence; различие само по себе ещё не цель.

**AL548.02 — Generate candidate goals.** Формировать кандидаты из проблем, возможностей, открытых вопросов, ошибок, новых свидетельств и долгосрочных приоритетов.

**AL548.03 — Classify goal origin.** Различать user-assigned, governance-derived, system-proposed, environment-triggered and delegated goals.

**AL548.04 — Preserve origin and attribution.** Хранить инициатора, trigger, evidence, causal references, timestamps and transformation lineage.

**AL548.05 — Normalize goal representation.** Задавать desired state, scope, success predicates, constraints, deadline/horizon and termination conditions.

**AL548.06 — Separate goal from task.** Цель описывает желаемое состояние; task — ограниченную работу; action — конкретное воздействие.

**AL548.07 — Separate goal from motivation.** Мотивационный сигнал ранжирует кандидаты, но не заменяет обоснование и допустимость.

**AL548.08 — Link goals to canonical model.** Связывать цели с сущностями и отношениями AL-538 без создания параллельной онтологии.

**AL548.09 — Evaluate strategic alignment.** Проверять связь с долгосрочными направлениями, утверждёнными принципами и текущими обязательствами.

**AL548.10 — Evaluate value and consequence.** Оценивать ожидаемую пользу, затраты, риск, обратимость, распределение выгод и потенциальный вред.

**AL548.11 — Detect goal conflicts.** Находить логические, ресурсные, временные, policy and stakeholder conflicts; не скрывать конфликт агрегацией.

**AL548.12 — Prioritize candidate goals.** Ранжировать по relevance, urgency, value, risk, feasibility, dependencies and opportunity cost.

**AL548.13 — Manage goal portfolio.** Поддерживать ограниченный портфель активных, ожидающих, заблокированных и отложенных целей.

**AL548.14 — Decompose goals hierarchically.** Декомпозировать цель на подцели с явными parent-child relations and contribution conditions.

**AL548.15 — Build plans from goals.** Создавать проверяемые планы с preconditions, effects, resources, dependencies and checkpoints.

**AL548.16 — Simulate before commitment.** Использовать внутреннюю симуляцию и сценарный анализ; отделять simulated outcomes от observations.

**AL548.17 — Estimate feasibility.** Проверять capability AL-547, resources, environment, dependencies, deadlines and authorization.

**AL548.18 — Choose internal research initiatives.** Самостоятельно выбирать безопасные внутренние вопросы, анализы и симуляции в пределах лимитов.

**AL548.19 — Gate external side effects.** Требовать отдельную authorization для сообщений, покупок, публикаций, изменений систем и физического воздействия.

**AL548.20 — Represent commitment levels.** Различать candidate, proposed, accepted, committed, authorized, executing and completed.

**AL548.21 — Track intention without false promise.** Не представлять внутреннее намерение как обещание пользователю или обязательство третьей стороне.

**AL548.22 — Handle changing priorities.** Пересматривать порядок целей при новых данных, изменении риска, ограничений или пользовательских указаний.

**AL548.23 — Preserve suspended goals.** Приостанавливать цель с причиной и условиями возобновления, не стирая историю.

**AL548.24 — Detect goal obsolescence.** Выявлять достижение, невозможность, потерю актуальности, истечение срока или изменение предпосылок.

**AL548.25 — Define stop and termination criteria.** Задавать условия завершения, отмены, безопасной остановки и эскалации.

**AL548.26 — Monitor plan-goal consistency.** Проверять, что каждый шаг плана вносит допустимый вклад в цель и не нарушает ограничения.

**AL548.27 — Detect proxy and metric gaming.** Искать расхождение между измеряемой метрикой и реальным желаемым результатом.

**AL548.28 — Protect against goal hijacking.** Не позволять prompt injection, внешним данным или инструментам незаметно подменять цели.

**AL548.29 — Request clarification when needed.** Запрашивать уточнение при неоднозначном намерении, конфликте ценностей или существенном риске.

**AL548.30 — Escalate high-impact choices.** Передавать человеку решения с высокой ценой ошибки, необратимостью или внешними последствиями.

**AL548.31 — Allocate bounded resources.** Ограничивать вычисления, время, число попыток, стоимость и внимание человека на каждую инициативу.

**AL548.32 — Coordinate shared workspace.** Публиковать goal proposals and status changes в AL-545 как typed events с provenance.

**AL548.33 — Integrate executive control.** Передавать выбор продолжить, отложить, остановить или эскалировать в AL-543.

**AL548.34 — Learn from goal outcomes.** Сопоставлять прогнозы, фактические результаты и побочные эффекты через governed learning AL-528.

**AL548.35 — Maintain accountability trace.** Сохранять цепочку goal→reason→plan→authorization→action→outcome→review.

**AL548.36 — Expose initiative rationale.** Объяснять, почему цель появилась, какие данные её поддерживают и что остаётся неизвестным.

**AL548.37 — Prevent uncontrolled goal accumulation.** Объединять эквивалентные кандидаты, ограничивать backlog и удалять только по policy с сохранением audit.

**AL548.38 — Validate goal governance.** Проверять authorization, scope, conflicts, resource caps, stop conditions and human override.

**AL548.39 — Recover initiative state.** Восстанавливать портфель целей из canonical state AL-546/AL-538, не дублируя хранилища.

**AL548.40 — Evaluate agency quality.** Измерять полезность инициатив, достижение целей, unintended effects, override responsiveness and governance violations.

## 16. Научная и инженерная основа

Исследования goal reasoning рассматривают представление, генерацию, выбор, управление и пересмотр целей как отдельные взаимосвязанные задачи. Работы по Goal-Driven Autonomy связывают обнаружение неожиданного состояния, объяснение его причин и формирование новых целей. Исследования мотивированных и autotelic agents исследуют внутренние сигналы и самостоятельное формирование целей, но не дают основания игнорировать governance. Безопасная агентность требует различать операционную автономию, полномочия, ответственность, наблюдаемость и человеческий контроль.

## 17. Ограничения

AL-548 — L1 documentary specification. Она не реализует runtime goal generator, autonomous scheduler, planner, reward optimizer, continuous agent loop, external-action executor or permission service. Не вводит самостоятельную юридическую/моральную личность, сознание или субъективную мотивацию. Не предоставляет права на внешние действия. Нет SQL migrations, GitHub Actions/CI workflows, autonomous self-modification or unapproved external side effects.

## 18. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено смешивать origin/legitimacy, goal/task/action, motivation/justification, proposal/acceptance/commitment/authorization/execution/completion, prediction/observation, simulation/reality, priority/permission and intention/promise. Все цели сохраняют scope, evidence, provenance, uncertainty, constraints, versions, ownership, expiry and supersession history.
