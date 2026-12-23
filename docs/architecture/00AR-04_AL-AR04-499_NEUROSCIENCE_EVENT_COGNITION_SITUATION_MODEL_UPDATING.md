# AL-AR04-499 — Нейронаука событийного познания и обновления ситуационной модели

**Версия:** 1.0. **Статус:** L1 documentary neuroscience and architecture-mapping supplement. **Обязательное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Назначение

AL-499 исследует, как непрерывный поток наблюдений, действий, сообщений и внутренних изменений организуется в события и как из этих событий формируется, проверяется и обновляется связное понимание конкретной ситуации.

Это научный supplement и карта доказательств к уже существующим механизмам IThink. В репозитории уже есть:
- **AL-AR04-113** — каноническая спецификация единого когнитивного состояния, ситуационной осведомлённости, state estimation и синхронизации World Model;
- **алгоритм 26** — базовая сегментация событий и локальная Situation Model;
- **алгоритм 65** — Integrated State и непрерывная модель ситуации;
- **алгоритм 107** — связывание эпизодов и преемственность через границы и gaps;
- **AL-423** — единственная каноническая World Model;
- **AL-494** — причинно-механистическое моделирование;
- **AL-493** — понятия и абстракция;
- **AL-495/496** — проспекция и цели;
- **AL-245** — provenance.

AL-499 не создаёт вторую ситуацию-модель, вторую World Model, event graph, отдельный event store, сегментатор, память или новый cognitive state. Его задача — углубить научную основу и уточнить проверяемые контракты для уже существующих владельцев.

## 2. Главный вопрос

**Как система отличает поток отдельных сигналов от связного события и как определяет, продолжается ли прежняя ситуация, изменилась ли она или возникла новая?**

Понимание ситуации — не простое наличие связанных сущностей и не гладкий пересказ. Оно должно поддерживать независимые вопросы о времени, пространстве, участниках, действиях, причинных связях, целях, источниках, перспективах, неопределённости и изменениях.

## 3. Архитектурные границы и владельцы

| Владелец | Каноническая ответственность | Граница AL-499 |
|---|---|---|
| AL-113 | Ситуационная оценка, единое когнитивное состояние, синхронизация World Model | AL-499 не переопределяет SituationModel schema или цикл state estimation |
| AL-423 | Единственная World Model | Не создаёт параллельный мир или граф событий |
| Алгоритм 26 | Сегментация событий и локальная модель ситуации | AL-499 уточняет научные основания и критерии, не заменяет алгоритм |
| Алгоритм 65 | Интегрированное когнитивное состояние | Не создаёт второй интегратор |
| Алгоритм 107 | Преемственность эпизодов через gaps и границы | Не дублирует continuity graph |
| AL-494 | Причинные механизмы | Не создаёт causal reasoner |
| AL-493 / AL-436/437 | Понятия, категории, семантика | Не создаёт semantic engine |
| AL-245 | Происхождение данных и свидетельств | Не создаёт provenance graph |
| AL-440 / AL-441 | Рабочая память / исполнительный контроль | Не создаёт второй механизм удержания или контроля |
| AL-246 / AL-439 / AL-484 | Внимание, селекция и распределение ресурсов | Не создаёт attention controller, priority map или параллельный механизм селекции |
| AL-491 | Активное получение информации | Не создаёт новый information-seeking loop |
| AL-110 / AL-084 | Координация процессов / governance общего пространства | Не создаёт новый event bus, broker или coordinator |
| AL-495 / AL-496 | Будущее и цели | Не создаёт planner или goal manager |

## 4. Термины

- **Event:** ограниченный или продолжающийся процесс/изменение, выделяемое в потоке наблюдений.
- **Event model:** представление конкретного события, включающее участников, объекты, время, место, действия, состояния и отношения.
- **Situation model:** задача- и контекстно-ограниченное представление положения дел, связывающее несколько событий, состояний и отношений.
- **Event boundary:** предполагаемый переход, после которого прежняя модель хуже предсказывает поток или меняется контекст/цель.
- **Event index:** отдельное измерение, по которому связываются события: время, пространство, сущность/участник, причинность, цель/мотивация и источник.
- **Current event model:** активная версия модели события, используемая для интерпретации текущего потока.
- **Incremental update:** локальная замена/уточнение отдельных полей.
- **Global update:** построение новой версии или новой модели при структурном изменении.
- **Situation continuity:** проверяемая гипотеза о преемственности ситуации, а не автоматическое следствие повторного появления объекта.
- **Situation awareness:** операционная оценка значимых элементов и их отношений для задачи; не синоним сознания.
- **Perspective:** положение наблюдателя/источника, доступные ему сигналы и ограничения обзора.
- **Unknown / not observed / conflict:** разные состояния знания, которые нельзя схлопывать.

## 5. Научная основа

### 5.1 Event perception и event segmentation

Обзор Zacks (2020) описывает, как событийные представления структурируют восприятие, действие, язык и память; события имеют внутреннюю структуру и связываются с накопленным знанием. Event Segmentation Theory рассматривает границы как моменты, когда поток хуже предсказывается текущей моделью события и требуется обновление. Это объяснительная теория, а не универсальный алгоритм с фиксированным порогом. <Cite refs={["turn219909search3","turn484886search17"]}/>

Обзоры 2023–2024 годов подчёркивают, что на сегментацию могут влиять не только внешние изменения, но и внутренние состояния, цели и мотивация. Конкретный вклад этих факторов зависит от задачи и остаётся предметом исследования. <Cite refs={["turn484886search2","turn484886search3","turn484886search1"]}/>

### 5.2 Event models и ситуация

Event-indexing model связывает события по нескольким измерениям: времени, пространству, участникам/сущностям, причинности и мотивации/целям. Обзор Zwaan (2025) описывает развитие исследований situation models и их интеграцию с памятью и контекстом. Эти измерения полезны как аналитическая схема, но не являются исчерпывающей универсальной онтологией. <Cite refs={["turn219909search0","turn219909search6","turn484886search13"]}/>

### 5.3 Иерархия, обновление и память

Модели событий могут обновляться постепенно, изменяя часть признаков, или перестраиваться при крупном изменении структуры. Обзор событий в потоке поведения (2025) подчёркивает многомерность и разные временные масштабы событийных моделей. Исследования границ событий показывают одновременно преимущества и издержки для разных видов памяти; поэтому «граница всегда улучшает память» — неверное упрощение. <Cite refs={["turn219909search1","turn484886search4","turn484886search12"]}/>

### 5.4 Situation awareness

Модель Endsley различает восприятие значимых элементов, понимание их значения и проекцию будущего состояния относительно целей. Это полезная прикладная рамка для динамических задач, но не тождественна когнитивной теории всех аспектов понимания и не заменяет World Model. <Cite refs={["turn219909search2","turn219909search42"]}/>

### 5.5 Пределы переноса

Нейронные корреляты, поведенческие ошибки сегментации, отчёты участников, модели памяти и инженерные алгоритмы — разные уровни доказательств. Нельзя считать, что одна программная схема буквально воспроизводит нейронную архитектуру или создаёт субъективное переживание. Учитывать альтернативные модели, выборку, задачу, временное разрешение и ограничения измерения.

## 6. Уровни доказательности

Для каждого тезиса фиксировать:
1. **E0 — наблюдение:** сигнал, действие, ответ или зарегистрированное событие.
2. **E1 — эмпирическая закономерность:** повторяемый эффект в определённых условиях.
3. **E2 — причинное свидетельство:** вмешательство/поражение/стимуляция с оговорёнными ограничениями.
4. **E3 — теоретическая интерпретация:** Event Segmentation Theory, event-indexing model, situation awareness и альтернативы.
5. **E4 — вычислительная модель:** формальная процедура и область её воспроизводимости.
6. **E5 — инженерная гипотеза:** предложение для IThink.
7. **E6 — реализация и испытание:** конкретная реализация, реально проверенная по заранее заданным критериям.
8. **E7 — независимое воспроизведение:** независимое подтверждение.

## 7. Процедуры AL499.01–AL499.40

### AL499.01 — Определение границ текущей ситуации

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Определи конкретную задачу, временной горизонт, субъект/наблюдателя и границы среды; situation model является ограниченным представлением состояния дел, а не копией всей World Model.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.02 — Разделение события и состояния

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Различай событие как изменение/процесс, состояние как действительное положение дел в интервале и модель ситуации как контекстную организацию нескольких событий и состояний.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.03 — Формирование первичного event model

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сформируй начальную гипотезу события из наблюдаемых участников, объектов, действий, временного и пространственного контекста; каждое поле снабди provenance и статусом.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.04 — Индексация времени и временных интервалов

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Нормализуй время и интервалы с учетом источниковых часов, неопределённости, частичного порядка и неизвестных границ; используй владельца временной шкалы, не переопределяй его.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.05 — Индексация места и пространственного контекста

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Зафиксируй локацию, систему координат, область и переходы; не выводи тождество места только из похожего описания.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.06 — Индексация сущностей и участников

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Свяжи роли, объекты и участников с устойчивыми ID только через существующие механизмы разрешения сущностей; не сливай сущности по сходству.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.07 — Индексация причинных отношений

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Отдели наблюдаемую последовательность от причинной гипотезы; причинные объяснения передавай AL-494 и AL-423.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.08 — Индексация целей и намерений

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сопоставь наблюдаемые действия с заявленными/выведенными целями, сохрани альтернативы и не приписывай намерение без доказательств.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.09 — Индексация источников и перспектив

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Храни кто/что сообщил или наблюдал содержание, из какой перспективы и при каких условиях; один и тот же факт из разных источников не сливай в один без provenance.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.10 — Проверка непрерывности измерений ситуации

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сравни новые данные с текущей моделью по времени, месту, сущностям, причинности, целям и источникам; оцени преемственность каждого измерения отдельно.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.11 — Обнаружение границ событий

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Выявляй границу по устойчивому изменению предсказуемости, контекста, целей, среды или структуры; единичный шумовой всплеск не обязан открывать новое событие.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.12 — Оценка prediction error для границы

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сопоставляй предсказанное наблюдение с фактом, качество предсказания, альтернативные источники ошибки и временную задержку; не используй единый универсальный порог.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.13 — Обнаружение изменений внутреннего состояния

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Проверяй изменение цели, мотивации, аффективного/телесного состояния как возможный внутренний boundary cue, но не выводи его автоматически из внешнего поведения.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.14 — Разделение внешних и внутренних триггеров границы

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Различай смену среды, объекта, сенсора и внешнего события от смены цели, ожидания, состояния наблюдателя и внутренней задачи; взаимодействие факторов допускается.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.15 — Иерархическая сегментация событий

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Строй вложенные события: действие, эпизод, задача, проект, жизненный/операционный контекст; границы и масштабы должны быть явными и пересматриваемыми.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.16 — Инкрементальное обновление модели

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Обновляй только затронутые поля, если новая информация совместима с текущей структурой; сохраняй историю и зависимые выводы.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.17 — Полная перестройка модели ситуации

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Создавай новую версию или модель, если меняется основная причинная структура, контекст, участники либо гипотеза единства события; старую версию не переписывай.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.18 — Выбор масштаба обновления

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Выбирай локальное изменение, новую версию, разделение или объединение по характеру расхождения и стоимости ошибки; критерии должны быть проверяемыми.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.19 — Связывание событий в эпизод

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Связывай события по общим участникам, времени, месту, причинным связям, цели и источникам, но сохраняй раздельные индексы вместо непрозрачного score.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.20 — Разделение похожих, но разных событий

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Не объединяй повторяющиеся или похожие сцены, если нет достаточного доказательства общей ситуации; сохраняй RELATED_BUT_SEPARATE и UNRESOLVED.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.21 — Разрешение временных несовместимостей

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Разрешай противоречивые временные отметки через интервалы, качество часов, задержки и partial order; не подменяй неопределённость точным временем.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.22 — Разрешение пространственных несовместимостей

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сопоставляй системы координат и контексты наблюдателей; пространственная близость не доказывает принадлежность одному событию.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.23 — Сопоставление причинных объяснений

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Проверяй несколько причинных гипотез и условия их различения; причинный владелец остаётся AL-494/AL-423.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.24 — Сопоставление целей и мотиваций

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Разделяй наблюдаемую цель, заявленную цель, выведенное намерение и приписанную мотивацию; цели могут меняться в ходе эпизода.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.25 — Разделение факта и вывода о ситуации

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Каждое утверждение маркируй OBSERVATION, INFERENCE, HYPOTHESIS, MEMORY, TESTIMONY или SIMULATION; не превращай интерпретацию в факт.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.26 — Обработка отсутствующих измерений

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сохраняй UNKNOWN, NOT_OBSERVED и NOT_APPLICABLE отдельно; отсутствие записи не является доказательством отсутствия события.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.27 — Поддержание альтернативных ситуационных гипотез

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Создавай конкурирующие модели при недостатке данных; записывай различающие наблюдения и условия отказа каждой гипотезы.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.28 — Интеграция мультимодальных потоков

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сопоставляй синхронизированные сигналы разных модальностей с проверкой общей причины, задержек, частоты и пропусков; AL-113 остаётся владельцем сенсорной интеграции.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.29 — Разрешение межисточниковых расхождений

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** При расхождении источников сравни компетентность, доступ, временную область, независимость, прямоту и provenance; не усредняй несовместимые утверждения.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.30 — Сохранение перспектив наблюдателей

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сохраняй ego/allo perspectives, наблюдаемое и предполагаемое; не приписывай одной перспективе абсолютную истину.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.31 — Проверка согласованности с World Model

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сверяй контекстную модель с канонической World Model AL-423 и процедурами AL-113; расхождение создаёт proposal, а не вторую модель мира.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.32 — Проверка согласованности с памятью

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Сверяй ситуацию с эпизодической и семантической памятью через существующих владельцев; память помогает интерпретации, но не заменяет текущее наблюдение.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.33 — Выявление изменений релевантности

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Проверяй, изменились ли цели, ограничения, риск или вопрос пользователя так, что прежняя ситуация перестала быть релевантной.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.34 — Выделение критически важных неизвестных

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Определи неизвестные, которые могут изменить классификацию, причинное объяснение или решение; направь поиск через AL-491 и действующих владельцев.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.35 — Формирование ограниченного ситуационного отчёта

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Формируй отчёт с подтверждёнными фактами, выводами, альтернативами, неизвестными, временной областью и источниками; не выдавай полноту за абсолютную.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.36 — Обновление модели после нового свидетельства

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** При новом свидетельстве оцени локальное обновление, пересмотр версии, split/merge или invalidation; сохраняй trace и зависимые выводы.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.37 — Передача ситуации процессам-потребителям

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Передавай версионируемую ссылку на situation model релевантным потребителям через AL-110/AL-084; не создавай новый broadcast/event bus.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.38 — Измерение качества ситуационного понимания

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Оцени качество на задачах различения событий, вопросов о времени/месте/участниках/причинах/целях, предсказаниях и переносе; не оценивай только гладкость текста.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.39 — Аудит ошибок сегментации и обновления

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Размечай false boundary, missed boundary, premature merge, false split, source confusion, temporal drift, context leakage и stale update.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

### AL499.40 — Проверка границ и научной неопределённости

**Вход:** versioned event records, observations, source/provenance references, task and observer context, active goals, temporal/spatial constraints, existing situation/world-model references, uncertainty and conflict records.

**Процедура:** Отдели эмпирическое наблюдение, теоретическую интерпретацию, инженерную аналогию и непроверенную гипотезу; не заявляй о runtime или сознании.

**Выход:** traceable situation-model assessment or revision proposal, with affected dimensions, evidence, alternatives, unknowns, version and handoff target.

**Архитектурный запрет:** процедура не создаёт отдельную canonical situation model, event database, World Model, memory, segmentation engine, attention controller or planner.

## 8. Минимальный контракт ситуационной оценки

Контракт предназначен для уже существующего AL-113 и связанных владельцев. Он не вводит новую схему базы данных. Каждая ситуационная оценка должна ссылаться на:
- situation_ref, event_refs, state_version, parent_version;
- task_id, observer_id, scope, valid_time;
- entity_refs, action_refs, relation_refs;
- time_indices, space_indices, causal_refs, goal_refs;
- source_refs, perspective_refs, provenance_refs;
- observation_claims, inference_claims, hypotheses;
- unknowns, not_observed, conflicts, alternatives;
- boundary_events, update_type, update_reason;
- world_model_ref, memory_refs, consumer_refs;
- uncertainty, verification_status, audit_ref.

Каждое поле имеет временную область, происхождение, статус и версию. Схема AL-113 остаётся канонической; этот список является checklist полноты, а не новым storage schema.

## 9. Типы обновления

- **NO_CHANGE:** новые данные не меняют модель в пределах точности и задачи.
- **FIELD_UPDATE:** уточняется отдельное поле/отношение.
- **INCREMENTAL_EVENT_UPDATE:** текущая модель события расширяется без смены её основы.
- **NEW_EVENT:** начинается отдельное событие.
- **SPLIT:** ранее объединённое событие разделяется на несколько.
- **MERGE_PROPOSAL:** два представления предлагаются к объединению, но исходные записи сохраняются.
- **SITUATION_VERSION:** создаётся новая версия ситуации при существенном изменении условий.
- **REBUILD:** модель строится заново, когда прежняя структура более не объясняет данные.
- **UNRESOLVED:** доказательств недостаточно для выбора.

Ни один тип обновления не уничтожает исходные наблюдения или прежние версии. Позднее свидетельство может изменить реконструкцию, но не переписывает историю того, что система фактически наблюдала ранее.

## 10. Проверяемое ситуационное понимание

Оценка должна включать раздельные тесты:
- **Who/what:** какие сущности и участники присутствуют, какие роли подтверждены?
- **When:** когда происходили события, каковы интервалы и порядок, где неопределённость?
- **Where:** в каком месте/системе координат, из чьей перспективы?
- **What changed:** какие состояния и отношения изменились?
- **Why:** какие причинные гипотезы подтверждены, какие альтернативы остались?
- **For what purpose:** какие цели известны, заявлены или только выведены?
- **How do we know:** какие источники, provenance и независимые свидетельства?
- **What is missing:** какие критические неизвестные могут изменить вывод?
- **What changed our mind:** какое свидетельство вызвало обновление модели?
- **What remains unresolved:** какие конфликты и альтернативы сохранены?

Гладкий пересказ, уверенность модели или совпадение слов не являются достаточным доказательством понимания. Требуются ответы на независимые вопросы, перенос на новые примеры и корректное обновление при контрсвидетельстве.

## 11. Архитектурные правила

1. AL-113 остаётся канонической ситуационной оценкой и синхронизацией World Model.
2. AL-423 остаётся единственной World Model.
3. Алгоритмы 26/65/107 сохраняют собственные зоны ответственности.
4. AL-494 владеет причинно-механистическим рассуждением.
5. AL-245 владеет provenance.
6. AL-440/441 и AL-246/439/484 сохраняют рабочую память, контроль и внимание.
7. AL-110/084 обеспечивают координацию и governance.
8. AL-484 вместе с AL-246/439 сохраняет владение механизмами внимания и селекции. AL-499 не создаёт отдельный граф ситуаций, event store, сегментатор, вторую World Model или центральный «понимающий» модуль.

## 12. Критерии документальной полноты

- 40 процедур AL499.01–AL499.40.
- 120 уникальных инвариантов.
- 10 read-only evidence views.
- EXP-413: 96 уникальных сценариев, 8 групп × 12; все NOT_STARTED.
- Research 87: 16 источников, 16 уникальных URL, 3 синтеза.
- README и source catalog обновлены.
- Все 96 сценариев остаются планом, пока не выполнены отдельно.
- Документальная проверка не объявляется runtime или экспериментальной валидацией.
