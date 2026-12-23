# AL-AR04-549 — Hierarchical Planning, Counterfactual Simulation and Adaptive Plan Repair

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-548; base branch — `al-ar04-549-hierarchical-planning-counterfactual-simulation-adaptive-plan-repair`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и границы

AL-549 определяет полный контур планирования единого цифрового мозга: построение контекста, иерархическую декомпозицию, причинное связывание шагов, генерацию альтернатив, контрфактическое моделирование, прогнозирование, проверку устойчивости, мониторинг исполнения, локальный ремонт плана и полное перепланирование.

Это не отдельный агент и не второй центр принятия решений. AL-549 предоставляет планирующие представления и процедуры когнитивной архитектуре; выбор продолжить, остановить, отложить или эскалировать остаётся в AL-543. Владение целями остаётся в AL-542/548, памятью и моделью мира — в AL-538.

Планирование не предоставляет полномочий. Внешнее действие остаётся под контролем AL-548 и соответствующих authorization gates.

## 2. Главная модель

План — версионированная, проверяемая структура возможных переходов от известного состояния к предикатам цели. План не равен списку текстовых инструкций.

Минимальная структура:
- plan_id, version, owner, lifecycle and lineage;
- exact goal_id and goal_version;
- planning context snapshot and world-model version;
- assumptions, evidence, unknowns and uncertainty;
- abstract tasks, primitive tasks and decomposition methods;
- preconditions, expected effects and side effects;
- causal links and ordering constraints;
- temporal, resource, policy and authorization constraints;
- checkpoints, contingencies, failure branches and stop conditions;
- prediction horizon and verification predicates;
- validity interval, invalidation triggers and recovery metadata.

## 3. Иерархия планирования

Уровни абстракции:
1. **Стратегический:** какие состояния и результаты должны быть достигнуты в долгосрочном горизонте.
2. **Тактический:** какие направления и подцели обеспечивают стратегический результат.
3. **Операционный:** какие процессы, этапы, ресурсы и зависимости нужны.
4. **Исполнительный:** какие конкретные операции допустимы в текущем состоянии.

Абстрактная задача не исполняется напрямую. Она уточняется через методы декомпозиции до примитивных операций. Каждый метод имеет область применимости, предусловия, эффекты, источник и версию. Не все операции обязаны быть полностью упорядочены: частичный порядок сохраняет параллельность, если она допустима, а ограничения ресурсов, причинности и безопасности задают необходимые зависимости.

Иерархия не должна превращаться в жёсткую догму: если новый факт делает метод неприменимым, система обязана остановить соответствующую ветвь и выбрать repair/replan.

## 4. Формальная семантика шага

Для шага задаются:
- Preconditions — что должно быть истинно до начала.
- Expected effects — какие изменения ожидаются после действия.
- Negative/side effects — какие изменения могут ухудшить состояние.
- Resources — что требуется и в каком количестве.
- Constraints — время, порядок, политика, безопасность и область полномочий.
- Verification — какими наблюдениями подтверждается результат.

Формальная модель ожидаемого перехода не считается гарантией реального эффекта. После исполнения проверяются постусловия по наблюдениям; при недостаточном evidence результат остаётся UNKNOWN/UNVERIFIED.

## 5. Контрфактическое моделирование

Контрфактический сценарий отвечает на вопрос: «Как могло бы измениться состояние, если бы при тех же базовых условиях было выбрано другое вмешательство?»

Каждая ветвь обязана иметь:
- baseline snapshot;
- intervention / alternative action;
- model version and provenance;
- assumptions and boundary conditions;
- time horizon;
- uncertainty and omitted mechanisms;
- predicted outcomes and side effects;
- applicability domain and expiry.

Базовая наблюдаемая история неизменна. Ветви хранятся как гипотетические сценарии; их результат не переносится в factual memory как реальное событие. Контрфактическое сравнение само по себе не доказывает причинность: вывод зависит от идентифицируемости причинной модели и корректности допущений.

## 6. Прогнозы и неопределённость

Прогноз всегда относится к конкретному предикату/переменной, горизонту, snapshot и модели. Указываются диапазон/распределение, если они обоснованы, а также confidence, coverage, calibration and known limitations.

Точность, калибровка и устойчивость — разные свойства. Точная модель в среднем может быть некалиброванной; хорошо откалиброванная модель может иметь низкую полезность в конкретном домене. Высокая уверенность не является разрешением на действие.

## 7. Сравнение планов

Альтернативы сравниваются по:
- достижению целевых предикатов;
- выполнимости и полноте;
- времени, стоимости и ресурсам;
- риску, обратимости и тяжести последствий;
- robustness under perturbations;
- uncertainty and evidence quality;
- opportunity cost and dependencies;
- unintended effects;
- восстановлению после отказа.

Жёсткие ограничения применяются до soft ranking. Один scalar score не должен скрывать критические риски, конфликтующие критерии и неопределённость.

## 8. Устойчивость плана

Следует различать:
- **valid plan:** корректен при заданной модели и идеальных предпосылках;
- **executable plan:** шаги применимы в конкретном текущем состоянии;
- **robust plan:** сохраняет приемлемую достижимость при определённом наборе perturbations.

Robustness всегда задаётся относительно конкретной perturbation set, допустимой области результата и порога. Универсальная устойчивость не заявляется.

Проверяются шум датчиков, задержки, изменение ресурсов, отказ зависимостей, отклонение параметров, изменение состояния среды и ошибки модели. Для критических шагов выделяются single points of failure и safe stopping points.

## 9. Execution monitoring

После каждого значимого шага сравниваются:
- ожидаемые предусловия и фактическое состояние перед действием;
- фактический trace действия;
- ожидаемые эффекты;
- наблюдаемые постусловия;
- побочные эффекты;
- остаточные ресурсы;
- валидность следующих шагов.

Классификация расхождений: EXPECTED_VARIATION, MEASUREMENT_NOISE, PRECONDITION_VIOLATION, ACTION_FAILURE, MODEL_MISMATCH, RESOURCE_DEVIATION, UNKNOWN. Неизвестное не принуждается к удобной категории.

## 10. Repair versus replanning

**Plan repair** изменяет минимальную часть будущего плана, если сохраняются исходная цель, большая часть иерархии, уже выполненные шаги и действующие обязательства.

**Replanning** строит новый план, когда исходная структура потеряла применимость, изменилась цель, изменились критические ограничения или локальный repair не может восстановить выполнимость.

Ни один режим не переписывает фактическую историю. Завершённые шаги остаются в execution trace; неопределённый статус внешнего действия требует reconciliation до повторения.

Repair/replan pipeline:
`observe → compare → classify deviation → assess impact → choose repair or replan → generate candidate → validate → authorization recheck → resume or escalate`

## 11. Версионность и инвалидирование

План становится stale при изменении:
- версии цели или success predicates;
- критического факта в world model;
- политики или полномочий;
- capability/availability;
- ресурсов или внешней зависимости;
- условий среды, существенных для preconditions;
- модели прогноза, если она критична для решения.

Каждый repair/replan сохраняет lineage, diff, rationale, evidence and validation outcome. Старые версии не удаляются как будто их никогда не было.

## 12. Ограничения вычислений

Планирование имеет budgets: wall-clock, CPU/GPU, memory, search depth, branching factor, number of scenarios, simulation horizon, retries and external cost. При исчерпании бюджета система должна возвращать частичный результат с явным статусом, а не изображать оптимальность.

Эвристика может ускорить поиск, но не должна незаметно нарушать hard constraints. Любое приближение, pruning и ограничение поиска фиксируется как характеристика полученного плана.

## 13. Интеграция

- AL-542/548 — цели, происхождение, commitment and governance.
- AL-543 — исполнительный контроль, выбор continue/pause/repair/replan/stop/escalate.
- AL-544 — конфликты, ошибки, отклонения и мониторинг.
- AL-545 — общая среда и typed events.
- AL-546 — snapshots, temporal continuity and recovery.
- AL-547 — capabilities, limitations and feasibility.
- AL-538 — canonical world model, entities, facts and memory.
- AL-535 — uncertainty contracts.
- AL-528 — governed learning from prediction errors and outcomes.

AL-549 не заводит отдельную память мира, отдельный goal registry, автономную личность или независимый decision center.

## 14. Метрики

Измерять goal achievement, plan validity, execution feasibility, robustness under declared perturbations, prediction calibration, coverage, plan fragility, critical dependency count, repair success, repair cost, replanning frequency, unnecessary replans, execution divergence, resource overrun, recovery time, unintended effects and human escalation quality.

У каждой метрики есть знаменатель, domain, evaluation horizon and known limitations. Метрики не оптимизируются изолированно.

## 15. Процедуры AL-549

**AL549.01 — Bind plan to goal version.** Каждый план ссылается на точную версию цели AL-542/548 и проверяемые success predicates.

**AL549.02 — Construct planning context.** Формировать snapshot состояния, допущений, evidence, uncertainty, constraints and capability limits.

**AL549.03 — Select planning abstraction.** Выбирать стратегический, тактический, операционный или исполнительный уровень по горизонту и требуемой точности.

**AL549.04 — Decompose hierarchical tasks.** Разлагать абстрактные задачи на подзадачи и примитивные операции с сохранением причинных связей.

**AL549.05 — Preserve refinement provenance.** Фиксировать метод декомпозиции, источник метода, применённые условия и отвергнутые альтернативы.

**AL549.06 — Represent partial-order constraints.** Задавать обязательный порядок только там, где он обоснован зависимостями или безопасностью.

**AL549.07 — Model action preconditions.** Формализовать условия применимости действия, требуемые ресурсы, capability и authorization.

**AL549.08 — Model action effects.** Описывать ожидаемые положительные, отрицательные, побочные и неопределённые эффекты.

**AL549.09 — Track causal dependencies.** Связывать эффекты шагов с условиями последующих шагов и целевыми предикатами.

**AL549.10 — Allocate temporal resources.** Планировать время, вычисления, оборудование, бюджет, внимание и внешние зависимости.

**AL549.11 — Generate alternative plans.** Строить несколько допустимых вариантов, когда различия меняют риск, стоимость или обратимость.

**AL549.12 — Build counterfactual branches.** Моделировать альтернативные действия и сценарии «что если» без подмены наблюдаемой истории.

**AL549.13 — Maintain world-model snapshots.** Каждый прогноз привязывать к версии модели мира, времени, источникам и границам применимости.

**AL549.14 — Propagate uncertainty.** Распространять неопределённость исходных данных, причинных связей и параметров через прогноз.

**AL549.15 — Represent scenario assumptions.** Явно перечислять assumptions, boundary conditions, unknowns and omitted mechanisms.

**AL549.16 — Compare predicted outcomes.** Сопоставлять варианты по достижению цели, риску, ресурсам, устойчивости и побочным эффектам.

**AL549.17 — Assess plan robustness.** Проверять сохранение достижимости цели при perturbations, noise, delays and resource variation.

**AL549.18 — Identify critical dependencies.** Находить шаги и предпосылки, отказ которых обрушивает весь план.

**AL549.19 — Detect plan fragility.** Выявлять узкие места, хрупкие допущения, single points of failure и чрезмерную связанность.

**AL549.20 — Define execution checkpoints.** Назначать контрольные точки с наблюдаемыми пред- и постусловиями.

**AL549.21 — Monitor execution divergence.** Сравнивать наблюдаемое состояние с ожидаемым после каждого значимого шага.

**AL549.22 — Classify plan deviation.** Различать ожидаемое отклонение, шум измерения, нарушение предпосылки, ошибку действия и неизвестную причину.

**AL549.23 — Repair minimal plan segment.** Изменять минимально необходимую часть плана, сохраняя уже достигнутые результаты и обязательства.

**AL549.24 — Replan when repair is invalid.** Запускать новый поиск плана, если исходная структура стала непригодной или цель/модель существенно изменились.

**AL549.25 — Preserve completed action history.** Не переписывать уже выполненные шаги; отделять исторический trace от будущего плана.

**AL549.26 — Invalidate stale plans.** Аннулировать план при изменении goal version, world model, policy, authority or critical resources.

**AL549.27 — Verify repaired plan.** Проверять preconditions, causal links, constraints, goal contribution and authorization после ремонта.

**AL549.28 — Manage contingency plans.** Готовить ограниченные безопасные альтернативы и условия их активации.

**AL549.29 — Coordinate with executive control.** Передавать continue, pause, repair, replan, stop and escalate decisions в AL-543.

**AL549.30 — Respect action governance.** Исполнение внешних шагов подчиняется отдельным authorization gates AL-548.

**AL549.31 — Learn from prediction error.** Сопоставлять прогноз и результат, классифицировать ошибку и направлять выводы в AL-528.

**AL549.32 — Calibrate predictive models.** Оценивать calibration, coverage, error distribution and domain-specific drift.

**AL549.33 — Explain planning rationale.** Показывать структуру решения, зависимости, альтернативы, неопределённость и причины выбора.

**AL549.34 — Bound search computation.** Ограничивать глубину, ширину, число ветвей, память, время и стоимость планирования.

**AL549.35 — Prevent simulation leakage.** Не смешивать контрфактические ветви с canonical observed history or factual memory.

**AL549.36 — Recover interrupted planning.** Восстанавливать snapshot, plan version, completed steps and unresolved execution status.

**AL549.37 — Audit model discrepancy.** Сохранять расхождения между моделью и средой как отдельные evidence records.

**AL549.38 — Evaluate planning quality.** Оценивать success, robustness, repair cost, resource use, calibration and unintended consequences.

**AL549.39 — Maintain plan lineage.** Связывать original, refined, repaired, superseded and replanned versions без потери истории.

**AL549.40 — Validate end-to-end coherence.** Проверять путь от стратегической цели до конкретного разрешённого действия и обратно к доказательству результата.

## 16. Научная и инженерная основа

Иерархическое планирование HTN описывает декомпозицию составных задач на примитивные операции с методами и ограничениями порядка. Model-based planning использует причинные модели для прогнозирования переходов. Исследования plan repair подчёркивают разницу между локальным восстановлением исходного плана и полным перепланированием; в иерархических планах важно сохранять уже выполненные действия и структурные обязательства. Работы по robustness формализуют устойчивость относительно заданных возмущений, а не как абсолютное свойство.

## 17. Ограничения и статус проверки

AL-549 — L1 documentary specification. Она не реализует planner runtime, causal simulator, world model, execution monitor, repair solver or autonomous executor. Сценарии ниже — планы будущей проверки и все имеют NOT_STARTED. Не заявляется фактическое тестирование, оптимальность планов, причинная достоверность симуляций или безопасность реального исполнения.

Нет SQL migrations, GitHub Actions/CI workflows, autonomous self-modification or unapproved external side effects.

## 18. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено смешивать abstract task и primitive action, predicted и observed effect, valid и robust plan, simulation и factual history, repair и replanning, uncertainty и confidence, feasibility и authorization. Любая декомпозиция, гипотеза, ветвь сценария, прогноз, repair and replan должны сохранять provenance, version, scope, assumptions and verification status.
