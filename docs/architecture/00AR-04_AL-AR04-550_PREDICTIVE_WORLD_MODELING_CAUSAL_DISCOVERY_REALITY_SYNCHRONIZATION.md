# AL-AR04-550 — Predictive World Modeling, Causal Discovery and Continuous Reality Synchronization

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-549; base branch — `al-ar04-550-predictive-world-modeling-causal-discovery-reality-synchronization`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-550 определяет непрерывный когнитивный контур, который поддерживает согласованную модель реальности на основе наблюдений, памяти, временных данных, причинных гипотез, динамических моделей и прогнозов. Контур должен отвечать на вопросы: что известно о мире сейчас; откуда это известно; когда это было истинно; насколько это надёжно; какие механизмы могут объяснить изменения; что ожидается далее; что изменилось после новых наблюдений.

AL-550 не является отдельным хранилищем, личностью или центром принятия решений. Каноническая память и модель мира остаются в AL-538. AL-550 специфицирует когнитивные процессы построения и синхронизации, используя общую семантику AL-545 и непрерывность AL-546.

## 2. Главный принцип: несколько типов достаточности

Термин «модель мира» не должен скрывать различные утверждения о возможностях модели. Необходимо независимо оценивать:
1. **Representational adequacy:** представлены ли нужные объекты, переменные, состояния и отношения.
2. **Predictive sufficiency:** достаточно ли модели для прогноза заданных наблюдений в заданном горизонте.
3. **Control sufficiency:** достаточно ли модели для выбора действий в конкретной задаче и среде.
4. **Interventional/causal sufficiency:** позволяет ли модель обоснованно предсказывать последствия вмешательств.
5. **Identifiability:** можно ли однозначно восстановить заявленные механизмы из имеющихся данных и допущений.

Эти свойства не являются ступенями одной шкалы. Хороший прогноз не доказывает понимания причин; полезность для управления не доказывает идентифицируемость причинных механизмов; причинная модель может быть пригодна для одного домена и неприменима в другом.

## 3. Каноническая граница владения

- AL-538: единственное каноническое владение долговременными фактами, сущностями, отношениями и памятью.
- AL-545: общая когнитивная среда, события и обмен представлениями.
- AL-546: временная непрерывность, snapshots и recovery.
- AL-535: типизированные контракты неопределённости.
- AL-547: возможности, ограничения и калибровка компетенций.
- AL-548: цели, инициативы, обязательства и разрешения.
- AL-549: планы, прогнозные ветви и мониторинг исполнения.
- AL-543: исполнительный контроль.
- AL-544: мониторинг конфликтов, аномалий и ошибок.
- AL-528: управляемое обучение и утверждение обновлений.

AL-550 не создаёт второй knowledge graph, отдельный belief database, независимую causal memory или скрытый исполнительный контур. Специализированные индексы/представления могут быть производными read-only проекциями канонической модели.

## 4. Observation envelope

Каждое наблюдение получает типизированную оболочку:
- observation_id, source_id, observed_entity_ref;
- event_time, measurement_time, publication_time, ingest_time, processing_time;
- payload type, units, coordinate/time reference;
- method, sensor/device/software version;
- quality, resolution, uncertainty and calibration status;
- source provenance, transformation lineage and integrity metadata;
- privacy classification, purpose limitation and retention policy.

Время события и время поступления не эквивалентны. Позднее наблюдение может изменить реконструированную оценку прошлого, но не удаляет факт того, что система получила его позднее. Первичное наблюдение сохраняется как свидетельство; исправление создаёт новую версию оценки.

## 5. Evidence fusion and belief state

Наблюдения объединяются только после проверки идентичности, временной совместимости, единиц, домена, источника и независимости. Десять перепечаток одного сообщения — не десять независимых подтверждений.

Belief state содержит:
- observed values;
- inferred values;
- latent-state hypotheses;
- unknown/unobserved variables;
- conflicting evidence;
- confidence/uncertainty representation;
- temporal validity and provenance.

Конфликт не устраняется искусственным усреднением. Система сохраняет альтернативные гипотезы, указывает, какие новые данные способны их различить, и при недостаточности evidence воздерживается от категоричного утверждения.

## 6. Temporal state and reality synchronization

Реальность меняется, а знания поступают с задержкой. Поэтому нужны event-time semantics, watermarks, late-arrival handling, versioned snapshots, replay/smoothing and idempotent processing.

Synchronization cycle:
`collect eligible observations → validate provenance → resolve identity/time/units → assess dependence/conflict → update belief state → propagate uncertainty → invalidate dependent inferences → compare forecasts with outcomes → publish versioned change events`

Нельзя скрывать реальные резкие изменения сглаживанием. Нельзя считать отсутствие нового события подтверждением, что состояние осталось неизменным, если наблюдаемость недостаточна.

## 7. Causal discovery discipline

Причинная структура — не просто граф корреляций. Для каждого causal claim указываются:
- causal question and estimand;
- variables and temporal ordering;
- assumed graph or structural causal model;
- confounders, selection mechanisms and measurement limitations;
- identifiability assumptions;
- observational/interventional evidence;
- target population and domain;
- alternative equivalent graphs;
- falsification conditions and uncertainty.

Если данные поддерживают только equivalence class, модель не должна выдумывать направление ребра. Если связь не идентифицируема, её статус остаётся unresolved. Наблюдательная предсказательная сила не превращает модель в валидную модель вмешательств.

## 8. Interventions and active sensing

Вмешательство отличается от наблюдения. Изменение значения переменной требует точного описания manipulator, target, timing, context, side effects and assumptions. Контрфактический сценарий не является реальным экспериментом.

Активный сбор информации может предложить измерение или эксперимент, различающий конкурирующие гипотезы. Но сбор данных подчиняется приватности, разрешениям, безопасности, минимизации данных и отдельному контролю AL-548. Информационная ценность не даёт полномочия вмешиваться в реальную систему.

## 9. Predictive dynamics

Переходная модель задаёт распределение возможных следующих состояний при конкретном контексте и действии. Прогноз привязан к:
- точной версии исходного snapshot;
- модели и версии;
- целевым переменным;
- горизонту;
- предположениям и режиму среды;
- uncertainty and applicability domain.

Каждый forecast сохраняется как vintage. Когда результат становится наблюдаемым, он сопоставляется с исходным прогнозом, но сам прогноз не переписывается. Это позволяет измерять калибровку и систематические ошибки.

## 10. Uncertainty, calibration and drift

Различать measurement uncertainty, identity uncertainty, state uncertainty, model uncertainty, causal uncertainty, aleatoric uncertainty and epistemic uncertainty. Не объединять их в один непрозрачный confidence score.

Калибровка оценивается по доменам, горизонтам и типам предсказаний; интервальное покрытие — на репрезентативных данных. При малой выборке вывод обозначается как недостаточно подтверждённый.

Drift разделяется на data drift, concept/mechanism drift, sensor fault, source change, regime change and ordinary anomaly. Сигнал drift запускает диагностику, а не автоматическое принятие новой модели. Promotion модели проходит governed update AL-528.

## 11. Invalidation and lineage

Если основание факта или гипотезы опровергнуто, все производные выводы должны получить статус invalidated, stale или needs_review в соответствии с зависимостями. Исторический факт «система считала X на момент T» сохраняется, даже если X позднее опровергнут.

Lineage: observation → normalized evidence → entity resolution → belief revision → causal/predictive model → prediction/claim → observed outcome → model evaluation → governed update.

## 12. Recovery and consistency

AL-546 snapshot содержит версии belief state, модели переходов, causal hypotheses, event watermarks, незавершённые синхронизации и ссылки на исходные события. Восстановление сверяет snapshot с журналом, выявляет пропущенные/дублированные события и повторно применяет операции идемпотентно.

Незавершённое обновление не должно оставлять половину зависимых сущностей в новой версии, а другую половину — в старой без явного состояния consistency boundary.

## 13. Метрики

Отдельно оценивать entity resolution precision/recall, evidence conflict rate, source dependence handling, state estimation error, temporal revision latency, late-event reconciliation, forecast accuracy, calibration, coverage, horizon degradation, drift detection delay, causal edge precision/recall under known ground truth, causal effect error under valid interventions, identifiability coverage, false causal assertion rate, invalidation propagation completeness, synchronization lag and recovery consistency.

Каждая метрика должна иметь denominator, domain, horizon, dataset provenance and confidence interval where appropriate. Синтетические benchmarks не заменяют реальные доменные испытания.

## 14. Процедуры AL-550

**AL550.01 — Define world-model contract.** Закрепить общую модель мира как каноническое представление состояния, объектов, отношений, процессов, ограничений и динамики; AL-550 не создаёт параллельный реестр.

**AL550.02 — Resolve entity identity.** Сопоставлять наблюдения с существующими entity IDs, сохраняя различия между совпадением, вероятным совпадением и неразрешённой идентичностью.

**AL550.03 — Normalize observation envelopes.** Приводить входы к типизированному конверту с источником, временем события, временем получения, единицами, контекстом и качеством.

**AL550.04 — Preserve raw observation provenance.** Сохранять ссылку на исходное наблюдение и преобразования; нормализация не уничтожает первичное свидетельство.

**AL550.05 — Separate event time and ingest time.** Разделять время события, измерения, публикации, получения и обработки, не подменяя одно другим.

**AL550.06 — Assess source reliability.** Оценивать источник по домену, истории ошибок, независимости, свежести, методике и возможному конфликту интересов.

**AL550.07 — Fuse corroborating observations.** Объединять совместимые независимые наблюдения с явным учётом зависимостей между источниками.

**AL550.08 — Retain conflicting evidence.** Сохранять несовместимые свидетельства как конфликт, а не усреднять до искусственного согласия.

**AL550.09 — Estimate current belief state.** Строить оценку текущего состояния с распределением неопределённости, диапазонами и альтернативными гипотезами.

**AL550.10 — Track latent state hypotheses.** Представлять ненаблюдаемые состояния как гипотезы с поддержкой, альтернативами и условиями различения.

**AL550.11 — Update temporal state.** Обновлять динамическую оценку состояния при поступлении новых наблюдений, учитывая задержку и пропуски.

**AL550.12 — Detect regime changes.** Выявлять структурные изменения динамики и отделять их от шума, выбросов и сезонных колебаний.

**AL550.13 — Detect stale knowledge.** Определять устаревшие факты относительно скорости изменений домена, времени и новых противоречий.

**AL550.14 — Represent state transitions.** Описывать переходы состояний с условиями, действующими механизмами, временем и наблюдаемыми последствиями.

**AL550.15 — Generate causal hypotheses.** Предлагать причинные структуры из наблюдений, временных зависимостей, знаний домена и допустимых предположений.

**AL550.16 — Evaluate causal identifiability.** Определять, какие причинные связи идентифицируемы при текущих данных и допущениях, а какие остаются неоднозначными.

**AL550.17 — Separate association and causation.** Не повышать корреляцию, временное предшествование или предсказательную полезность до причинного утверждения без обоснования.

**AL550.18 — Represent interventions.** Формализовать вмешательство, изменяемую переменную, механизм, контекст и ожидаемые побочные изменения.

**AL550.19 — Evaluate causal mechanisms.** Проверять инвариантность и переносимость механизмов между контекстами, не предполагая универсальность.

**AL550.20 — Construct causal graph candidates.** Создавать набор графов-кандидатов с указанием эквивалентных классов, ограничений и неидентифицируемых рёбер.

**AL550.21 — Test causal hypotheses.** Проверять гипотезы на независимых данных, естественных экспериментах, контролируемых вмешательствах или симуляторах.

**AL550.22 — Plan information-gathering actions.** Определять наблюдение или эксперимент, который лучше всего различит конкурирующие гипотезы.

**AL550.23 — Govern active sensing.** Согласовывать сбор новых данных с приватностью, полномочиями, безопасностью, стоимостью и минимизацией вмешательства.

**AL550.24 — Predict state trajectories.** Строить распределения возможных будущих состояний на нескольких временных горизонтах.

**AL550.25 — Update predictive dynamics.** Обновлять модели переходов по проверенным наблюдениям, сохраняя версионность и историю ошибок.

**AL550.26 — Synchronize model with reality.** Сопоставлять предсказанное состояние с поступившими наблюдениями и обновлять только подтверждённые компоненты.

**AL550.27 — Reconcile delayed observations.** Пересчитывать временную оценку при поздних событиях, не переписывая журнал исходных наблюдений.

**AL550.28 — Reconcile out-of-order events.** Обрабатывать события не по порядку, используя event-time semantics и явно версионируемые пересмотры.

**AL550.29 — Track uncertainty propagation.** Распространять неопределённость измерений, идентичности, скрытых переменных и переходов через выводы.

**AL550.30 — Calibrate belief and prediction.** Измерять калибровку вероятностей и покрытие интервалов по доменам, горизонтам и типам событий.

**AL550.31 — Detect model drift.** Выявлять ухудшение качества, сдвиг данных, изменение механизмов и несоответствие домена.

**AL550.32 — Localize model error.** Определять, какой компонент, переменная, механизм, источник или предположение объясняет расхождение.

**AL550.33 — Invalidate dependent inferences.** Помечать выводы и прогнозы, зависящие от опровергнутого или устаревшего основания.

**AL550.34 — Maintain causal and temporal lineage.** Связывать факты, гипотезы, механизмы, прогнозы, вмешательства и события через проверяемое происхождение.

**AL550.35 — Expose model confidence boundaries.** Показывать область применимости, ограничения, слепые зоны и основания отказа от уверенного ответа.

**AL550.36 — Publish world-model change events.** Передавать изменения и конфликты в общую когнитивную среду как версионированные события.

**AL550.37 — Integrate with planning and goals.** Обновлять AL-549 контекст планирования и AL-548 оценку целей при значимых изменениях мира.

**AL550.38 — Preserve memory ownership.** Передавать проверенные факты и эпизоды в AL-538; AL-550 не становится отдельным хранилищем памяти.

**AL550.39 — Recover coherent belief state.** Восстанавливать состояние модели по snapshot и журналу событий, выявляя пропуски и несогласованность.

**AL550.40 — Audit reality synchronization.** Проверять полный цикл observation → belief update → prediction → outcome → model revision с сохранением доказательств.

## 15. Ограничения

L1 documentary specification only. Не заявляются работающий world model, causal discovery runtime, sensor fusion service, event-time processor, autonomous data collector, simulator, external sensing or self-updating causal graph. Ни один источник сам по себе не доказывает универсальную причинную модель. AL-550 не доказывает сознание или полное понимание реальности.

## 16. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено смешивать observation и inference, prediction и fact, correlation и causation, predictive sufficiency и interventional sufficiency, confidence и calibration, anomaly и regime change, event time и ingest time, model update и historical rewrite. Каждое утверждение сохраняет provenance, time, scope, uncertainty, assumptions, model version and verification state.
