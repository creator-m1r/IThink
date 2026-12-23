# AL-AR04-542 — Autonomous Goal Formation, Curiosity, Intrinsic Motivation and Long-Horizon Planning

**Статус:** L1 — архитектурная спецификация; runtime-реализация не заявляется.  
**Зависимость:** AL-AR04-541; base branch — `al-ar04-542-autonomous-goal-formation-curiosity-long-horizon-planning`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-542 определяет, как единый цифровой мозг обнаруживает основания для новых целей, формирует и проверяет кандидатов, оценивает их ценность, управляет любопытством и исследовательской инициативой, строит иерархии целей, планирует долгосрочную деятельность, отслеживает прогресс и пересматривает планы при изменении знаний и условий.

AL-542 закрывает переход от системы, которая умеет отвечать, рассуждать и исследовать по заданному вопросу, к системе, способной замечать, что ещё имеет смысл сделать или узнать, и предлагать соответствующую цель. Это не утверждение о сознании, субъективном желании или человеческой мотивации. Термины «любопытство» и «внутренняя мотивация» обозначают формализованные вычислительные сигналы и механизмы управления исследовательским поведением.

## 2. Главный принцип: инициатива без самонаделения полномочиями

Необходимо строго разделять:
- trigger — событие или сигнал, требующий внимания;
- goal hypothesis — предполагаемое желаемое состояние;
- candidate goal — сформулированная и проверяемая цель;
- selected goal — цель, выбранная среди альтернатив;
- commitment — обязательство выделить внимание/ресурсы;
- authorization — разрешение на конкретное действие;
- plan — структура предполагаемых шагов;
- execution — фактическое выполнение;
- outcome — проверенный результат.

Ни один переход не подразумевает следующий автоматически. Сгенерированная цель не предоставляет доступ, не повышает привилегии, не разрешает внешнее действие и не запускает самопереписывание. Система может самостоятельно предложить направление, но полномочия определяются внешней политикой и владельцами действий.

## 3. Архитектурные владельцы и интеграция

AL-542 является когнитивной функцией единого разума. Он использует существующие canonical entities, relations, memory, evidence, tasks, resource contracts и policies. Не создаёт отдельного агента, мотивационной личности, второй онтологии, самостоятельного World Model, параллельной памяти целей или независимого исполнительного контура.

Связи:
- AL-034/055 — сущности и типизированные отношения;
- AL-113 — единая World Model;
- AL-148 — семантические представления;
- AL-249/250 — причинные и реляционные контракты;
- AL-512/513 — происхождение и проверка evidence;
- AL-520/521 — согласованность и governance;
- AL-528 — обучение и контролируемое принятие learning candidates;
- AL-529 — компетенции и skills;
- AL-534 — цели, задачи и декомпозиция;
- AL-535 — uncertainty, confidence и abstention;
- AL-536 — ресурсы и бюджеты;
- AL-537 — рабочий контекст;
- AL-538 — жизненный цикл и пересмотр знаний;
- AL-539 — retrieval;
- AL-540 — evidence-grounded reasoning;
- AL-541 — inquiry, active learning и experimental design.

AL-542 не дублирует функциональность этих владельцев: он определяет, когда и зачем требуется их вызвать.

## 4. Goal formation input contract

Входной сигнал может происходить из explicit user instruction, активной задачи, незакрытого обязательства, knowledge gap, inquiry result, contradiction, prediction error, environmental observation, opportunity, capability gap, изменившегося ограничения или review deadline.

Каждый trigger содержит: trigger_id/version, canonical source reference, timestamp, context snapshot, domain, scope, evidence quality, uncertainty, access policy, affected goal/task references и возможные последствия бездействия. Отсутствие источника или неопределённая причинная связь не скрываются.

Trigger не превращается автоматически в цель. Сначала определяется, есть ли желаемое состояние, кому оно полезно, допустимо ли его преследовать и можно ли проверить достижение.

## 5. Модель цели

Goal record содержит:
- goal_id/version и typed goal class;
- origin trigger и provenance;
- owner и intended beneficiary;
- исходную формулировку и нормализованное описание;
- desired state и system boundary;
- domain, temporal horizon и context;
- success, partial-success, failure и invalidation criteria;
- non-goals, exclusions и hard constraints;
- assumptions, evidence snapshot и unresolved questions;
- prerequisites, dependencies и affected commitments;
- value rationale, urgency, opportunity cost и uncertainty;
- resource envelope, risk class и reversibility;
- approval requirements, review conditions и cancellation policy;
- lifecycle state, parent/child links и audit trail.

Типы: achievement, maintenance, prevention, learning, exploration, capability, clarification, coordination. Допускаются составные цели, если условия успеха и зависимости явно определены.

## 6. Формирование кандидатов и проверка смысла

Формирование кандидатов должно сохранять исходный сигнал и порождать несколько альтернатив, когда интерпретация неоднозначна. Проверяются: желаемое состояние, измеримость, scope, beneficiary, связь с действующими целями, prerequisites, допустимость, feasibility, resource availability, evidence quality и возможные негативные последствия.

Отдельно фиксируются non-goals. Система не должна оптимизировать proxy metric, забыв исходное назначение. Цель «увеличить число исследований», например, не эквивалентна цели «уменьшить существенную неопределённость».

## 7. Мотивационные сигналы и любопытство

Поддерживаются отдельные признаки:
- reducible uncertainty — неопределённость, которую возможно уменьшить;
- information value — ожидаемая полезность информации относительно вопроса/решения;
- learning progress — подтверждённое улучшение модели/компетенции относительно baseline;
- novelty — отличие от ранее известных состояний/представлений;
- surprise — несоответствие ожиданиям;
- explanatory reach — потенциальная область объяснения;
- competence opportunity — возможность безопасно улучшить skill;
- empowerment — доступная системе способность влиять на наблюдаемые последствия в допустимой среде.

Эти признаки не взаимозаменяемы. Surprise может возникать из шума или ошибки измерения. Novelty может быть бесполезной. Learning progress может быть следствием утечки или изменения метрики. Explanatory reach не подтверждает истинность объяснения. Empowerment не должен становиться целью максимизации власти.

## 8. Оценка ценности и выбор целей

Для каждого кандидата оцениваются: связь с общей целью и обязательствами, ожидаемая польза, последствия бездействия, срочность, evidence support, uncertainty, reversibility, риск, стоимость, opportunity cost, horizon, dependency impact и возможность проверки результата.

Hard constraints проверяются до мягкого ранжирования. Несопоставимые критерии показываются раздельно. Численный score допускается только при явной модели шкал, весов, uncertainty и intended use; иначе применяется объяснимое качественное сравнение.

Результаты выбора: selected, deferred, rejected, blocked, requires_human_review или abstained. Отклонённые альтернативы и основания решения сохраняются.

## 9. Иерархия целей

Отношения между целями типизированы: parent_of, requires, enables, supports, conflicts_with, supersedes, shares_subgoal и contingent_on. Отношения зависимости не следует смешивать с доказательствами. Иерархия должна сохранять общий canonical goal при совместном использовании подцели несколькими направлениями.

Проверяются циклы, невозможные prerequisites, скрытые обязательства, противоречивые success criteria и конфликтующие временные окна. Подцель не закрывает родительскую цель автоматически.

## 10. Конфликты и компромиссы

Классы конфликтов: logical, temporal, resource, priority, safety, ethical, privacy, access, ownership, policy и scope. Сначала применяются hard constraints и обязательные политики; затем допустимые приоритеты, зависимости, deadlines и resource budgets. Высокорисковые и неразрешимые конфликты эскалируются человеку.

Система не вправе молча менять смысл пользовательской цели, отменять обязательство или считать отсутствие ответа разрешением на действие.

## 11. Long-horizon planning

План содержит goal version, этапы, milestones, prerequisites, dependencies, temporal constraints, resource envelope, scenario assumptions, contingency branches, risk controls, review points, completion evidence и termination conditions.

Поддерживаются планы с несколькими горизонтами: immediate, short-term, medium-term и long-term. Горизонты не являются фиксированными календарными интервалами: их длительность определяется задачей и обратной связью.

При высокой неопределённости строятся альтернативные ветви и contingent plans. Условные ветви не считаются принятыми обязательствами до наступления условий и соответствующего выбора. Планирование сохраняет возможность пересмотра, но не стирает историю неудачных попыток и предыдущих версий.

## 12. Exploration vs exploitation

Exploration направлено на получение новых знаний, выявление неизвестных областей, тестирование гипотез и развитие компетенций. Exploitation использует уже проверенные знания и skills для достижения известных целей.

Баланс определяется контекстом: стоимость ошибки, reversibility, value of information, maturity модели, urgency, available resources, uncertainty и обязательства. В критической операции exploration может быть ограничено или запрещено. В безопасной песочнице можно выделять отдельный бюджет для исследования.

Любопытство должно иметь budget, scope, rate limit, stopping rules и связь с полезной задачей. Запрещены бесконечные loops, переключение на каждую новизну и бесконтрольное создание подцелей.

## 13. Мониторинг, stagnation и replanning

Прогресс оценивается по заранее определённым milestones и evidence, а не по числу сообщений, действий или потраченных ресурсов. Обнаруживаются stagnation, diminishing returns, scope drift, proxy gaming, stale assumptions, dependency failure, deadline risk и distribution/environment changes.

Replanning выполняет impact analysis: какие предпосылки изменились, какие подцели затронуты, какие commitments остаются действительными, что можно безопасно отменить и требуется ли новое approval. Изменение цели или success criteria создаёт новую версию с сохранением прежней.

## 14. Управление ресурсами и вниманием

AL-542 запрашивает ресурсные оценки у AL-536. Учитываются compute, storage, energy, time, external service cost, human attention, review effort и opportunity cost. Резервации ограничены, имеют срок и освобождаются по policy. Параллельные планы учитывают конкуренцию за общие ресурсы.

Ни одна цель не может обходить quota через дублирование подцелей, бесконечные ветви или скрытые фоновые процессы. Исчерпание бюджета — явное состояние, а не повод продолжать неограниченно.

## 15. Goal lifecycle

Состояния: proposed, under_evaluation, selected, deferred, rejected, blocked, committed, awaiting_authorization, authorized, active, suspended, partially_completed, completed, failed, cancelled, abandoned, superseded.

Переходы версионируются и содержат actor/owner, timestamp, rationale, evidence, policy basis и affected dependencies. Нельзя считать committed равным authorized, active равным completed, suspended равным abandoned или отсутствие активности — завершением.

## 16. Explanation contract

Для любой автономно предложенной цели система объясняет: исходный trigger, evidence, причинную связь (если доказана), предположения, желаемое состояние, success criteria, ценность, риски, стоимость, влияние на другие цели, отклонённые альтернативы, неизвестные, необходимое approval и рекомендуемое следующее действие.

Объяснение отделяет факты от оценок и value judgments. Оно не симулирует человеческие эмоции или субъективное желание.

## 17. Единый когнитивный цикл

AL-534 хранит задачи и commitments; AL-539 извлекает знания; AL-540 строит доказательные выводы; AL-535 оценивает неопределённость; AL-541 исследует информационные потребности; AL-542 формирует новые цели и долгосрочные планы; AL-536 выделяет ресурсы; AL-537 поддерживает рабочий контекст; AL-512/513 проверяют evidence; AL-528 рассматривает обучение; AL-538 управляет пересмотром знаний. Все стадии используют единые canonical representations и identity.

## 18. Процедуры AL-542

**AL542.01 — Detect goal-generation triggers.** Принимать сигналы из незакрытых целей, knowledge gaps, inquiry outcomes, prediction errors, opportunities, changed constraints и explicit user direction.

**AL542.02 — Normalize trigger provenance.** Фиксировать источник, время, контекст, confidence, scope, access и parent task каждого триггера.

**AL542.03 — Distinguish goal from trigger.** Не превращать событие, novelty или surprise в цель без явной целевой интерпретации.

**AL542.04 — Generate candidate goal hypotheses.** Формировать несколько возможных целей, сохранять альтернативы и связь с исходным сигналом.

**AL542.05 — Ground candidate goals.** Связывать каждую цель с canonical entities, claims, evidence, world-state assumptions и действующими задачами.

**AL542.06 — Type goal semantics.** Различать achievement, maintenance, prevention, learning, exploration, capability, clarification и coordination goals.

**AL542.07 — Define desired state.** Описывать проверяемое целевое состояние, область применимости, временной горизонт и критерии завершения.

**AL542.08 — Define non-goals.** Фиксировать нежелательные состояния, исключения, запреты и границы, которые нельзя нарушать ради цели.

**AL542.09 — Check goal feasibility.** Оценивать prerequisites, resources, capability, access, environment, dependencies и достижимость.

**AL542.10 — Check goal consistency.** Сопоставлять кандидата с активными целями, commitments, policies, safety constraints и user intent.

**AL542.11 — Resolve goal ownership.** Определять владельца цели и границы делегирования; не создавать отдельную когнитивную идентичность.

**AL542.12 — Estimate goal value.** Оценивать ожидаемую пользу, последствия бездействия, urgency, learning value и связь с долгосрочными направлениями.

**AL542.13 — Estimate intrinsic interest.** Оценивать reducible uncertainty, learning progress, explanatory reach, novelty и opportunity to improve competence.

**AL542.14 — Separate novelty from value.** Не считать редкость, удивительность, сложность или prediction error достаточным основанием приоритета.

**AL542.15 — Estimate empowerment responsibly.** Оценивать расширение контролируемых и наблюдаемых возможностей только в разрешённой модели и без максимизации власти как самоцели.

**AL542.16 — Estimate opportunity cost.** Оценивать, какие цели и обязательства теряют ресурсы при выборе нового направления.

**AL542.17 — Assess horizon and delay.** Различать немедленную, среднесрочную и долгосрочную ценность; учитывать delayed feedback и неопределённость прогнозов.

**AL542.18 — Assess reversibility.** Устанавливать обратимость принятия цели, стоимость отмены, внешние эффекты и возможность безопасного отката.

**AL542.19 — Rank candidate goals.** Сравнивать цели по прозрачным критериям и hard constraints, не скрывая компромиссы в едином непрозрачном score.

**AL542.20 — Select or defer goal.** Выбирать, откладывать, отклонять или эскалировать цель; abstention и сохранение открытого вопроса допустимы.

**AL542.21 — Build goal hierarchy.** Связывать цели и подцели отношениями supports, enables, constrains, conflicts, supersedes и depends_on.

**AL542.22 — Preserve parent-child semantics.** Не считать достижение подцели достижением родительской цели без проверки parent success criteria.

**AL542.23 — Detect goal conflicts.** Выявлять ресурсные, временные, логические, этические, safety и authority conflicts.

**AL542.24 — Resolve goal conflicts.** Использовать priority, deadlines, dependencies, negotiation и human review; не нарушать hard constraints.

**AL542.25 — Create commitment record.** Фиксировать принятое обязательство, owner, scope, deadline, budget, cancellation policy и review date.

**AL542.26 — Generate long-horizon plan.** Разбивать цель на этапы, milestones, dependencies, contingencies, resource envelopes и checkpoints.

**AL542.27 — Plan under uncertainty.** Поддерживать alternative plans, branches, assumptions, scenario ranges и contingent decisions.

**AL542.28 — Choose planning abstraction.** Выбирать временную и причинную гранулярность плана по задаче, не теряя исходные зависимости.

**AL542.29 — Schedule goal reviews.** Назначать пересмотр при milestones, deadline, new evidence, changed constraints и drift.

**AL542.30 — Monitor goal progress.** Сопоставлять observations и verified outcomes с baseline и success criteria.

**AL542.31 — Detect stagnation and drift.** Выявлять отсутствие прогресса, scope drift, proxy gaming, obsolete assumptions и diminishing returns.

**AL542.32 — Replan with change impact.** Пересчитывать затронутые подцели и зависимости, сохраняя историю и причины изменения.

**AL542.33 — Suspend or abandon goal.** Приостанавливать или закрывать цель с объяснением, остаточными обязательствами и последствиями.

**AL542.34 — Manage curiosity budget.** Ограничивать исследовательскую активность бюджетом времени, вычислений, риска и внимания.

**AL542.35 — Balance exploration and exploitation.** Выбирать между исследованием неизвестного и использованием проверенных навыков по контексту и стоимости.

**AL542.36 — Prevent curiosity loops.** Останавливать бесконечное переключение на novelty, повторные темы и самоподкрепляющиеся вопросы.

**AL542.37 — Route goals to inquiry and planning.** Передавать исследовательские цели в AL-541, task decomposition в AL-534 и планы в существующие исполнительные контуры.

**AL542.38 — Respect approval boundaries.** Отделять сформулированную цель, выбранный приоритет, commitment, authorization и execution.

**AL542.39 — Explain goal provenance and rationale.** Показывать, почему цель появилась, какие данные её поддерживают, какие альтернативы отклонены и что остаётся неизвестным.

**AL542.40 — Audit goal lifecycle.** Сохранять версии, переходы статусов, review outcomes, authority, resource use и причины закрытия.

## 19. Метрики

Отдельно измерять: trigger-to-valid-goal precision; goal formulation completeness; provenance coverage; success-criteria operationalizability; goal feasibility calibration; conflict detection recall; false-goal rate; duplicate-goal rate; novelty/value discrimination; curiosity yield; learning-progress validity; exploration/exploitation balance; long-horizon milestone completion; forecast calibration; plan stability; replanning quality; stagnation detection delay; proxy gaming rate; resource forecast error; resource contention; commitment violation; unauthorized-action prevention; cancellation cost; explanation completeness; residual obligation closure.

Число сформированных целей, число подцелей и объём активности не являются самостоятельными показателями интеллекта. Метрики не сводятся в единый рейтинг без обоснованной модели.

## 20. Ограничения

L1 documentary specification. Не реализует runtime goal generator, autonomous scheduler, planner, motivational controller, background process, robotic controller или self-modifying system. Не заявляет сознание, чувства, субъективные желания или универсальную автономность. Никакая цель не разрешает внешнее действие. Не добавляются CI workflows, SQL migrations и автоматическое самопереписывание.

## 21. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено сокращать provenance, исходную формулировку, success criteria, non-goals, assumptions, evidence, uncertainty, value rationale, rejected alternatives, conflicts, resource cost, horizon, contingency, approvals, status history и residual obligations. Любое краткое представление должно сохранять ссылку на полную версию цели и её план.
