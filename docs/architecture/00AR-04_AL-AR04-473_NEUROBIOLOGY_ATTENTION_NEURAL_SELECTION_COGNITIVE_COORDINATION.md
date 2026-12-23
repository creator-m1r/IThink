# AL-AR04-473 — Нейробиология внимания, нейронные механизмы отбора и когнитивная координация

**Версия:** 1.0. **Статус:** documentary evidence supplement L1; без runtime implementation.  
**Назначение:** углублённое научное основание для уже существующей архитектуры внимания AL-246/439, рабочей памяти AL-440 и исполнительного контроля AL-441.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Критически важная архитектурная проверка

В IThink уже существуют:
- **AL-246** — система внимания, приоритетного отбора и управления когнитивными ресурсами;
- **AL-439** — когнитивное внимание, обнаружение значимости сигналов и динамическое распределение ресурсов мышления;
- **AL-440** — рабочая память, активное ментальное состояние и непрерывность контекста;
- **AL-441** — исполнительный когнитивный контроль, поддержание целей и координация рассуждений;
- **AL-434** — аппаратные бюджеты, телеметрия и homeostatic resource control.

Поэтому AL-473 **не учреждает ещё одну систему внимания**. Это научный пакет, углубляющий evidence base, проверяющий нейронные механизмы и уточняющий границы применимости существующих спецификаций. Ни одна нейронная сеть мозга не превращается в отдельного внутреннего агента IThink.

## 2. Назначение исследования

Исследовать, как биологические системы:
1. выделяют часть входящего потока для углублённой обработки;
2. совмещают текущие цели, сенсорную заметность и историю предыдущего отбора;
3. поддерживают фокус и переориентируются на значимые события;
4. координируют модальности и семантические ожидания;
5. регулируют готовность, arousal and gain;
6. взаимодействуют с рабочей памятью, executive control, learning and motivation;
7. допускают ошибки, пропуски, capture, фиксацию и восстановление.

Главный вопрос: какие выводы могут уточнить контракты AL-246/439/440/441, а какие остаются только биологическими описаниями?

## 3. Архитектурная конституция и границы владельцев

| Владелец | Каноническая ответственность | Граница AL-473 |
|---|---|---|
| AL-073 | единая Cognitive Identity/runtime | не создаёт второй субъект |
| AL-246 | интегральная архитектура внимания и распределения ресурсов | не создаёт второй attention system |
| AL-439 | attentional selection, salience/relevance/history and access allocation | не дублирует priority ledger |
| AL-440 | active working state, maintenance, binding and continuity | не создаёт вторую working memory |
| AL-441 | executive control, goal maintenance, coordination and monitoring | не создаёт второй executive controller |
| AL-434 | hardware telemetry, CPU/RAM/I/O/time budgets and grants | не становится scheduler |
| AL-427 | strategic value evaluation and decision choice | внимание не принимает стратегические решения |
| AL-438 | curiosity, discovery, anomaly and research opportunity | не создаёт второй discovery engine |
| AL-436 | semantic integration and meaning construction | выбор сигнала не объявляет его значение |
| AL-214 | learning trajectory and skill acquisition | не создаёт второй learner |
| AL-00L/469 | motivation, needs, interest and self-regulation | arousal не подменяет мотивацию |
| AL-423 | sole canonical World Model | не создаёт второй world model |
| AL-417 | sole external/consequential action authorization | внимание не выдаёт permission |
| AL-420 | workflow orchestration, dispatch, retry, cancellation | не создаёт scheduler/workflow |
| AL-182/183 | provenance and event lineage | не создаёт второй provenance graph |

## 4. Операциональные различия

- **Alerting:** готовность обнаруживать вход и реагировать на него.
- **Orienting:** направление обработки на место, признак, объект или канал.
- **Selective attention:** преимущественная обработка части доступной информации.
- **Sustained attention:** поддержание релевантной обработки во времени.
- **Divided attention:** распределение обработки между несколькими требованиями; не обязательно означает независимую параллельную обработку.
- **Internal attention:** выбор содержимого памяти, мыслей, образов и гипотез.
- **Top-down influence:** влияние целей, ожиданий, правил и task set.
- **Bottom-up influence:** влияние характеристик входного сигнала и неожиданных событий.
- **Selection history:** влияние прошлого отбора и обучения на текущую селекцию.
- **Salience:** заметность/выраженность стимула относительно окружения и задачи.
- **Behavioral relevance:** отношение события к текущей цели, задаче или ожидаемому действию.
- **Attentional capture:** захват приоритета стимулом, который может не соответствовать текущей цели.
- **Reorienting:** перенаправление внимания на другой объект/канал/задачу.
- **Arousal:** состояние общей готовности/активации, не тождественное селективному вниманию.
- **Gain modulation:** изменение усиления/селективности обработки, не эквивалентное семантической значимости.
- **Task-set stability:** поддержание текущих правил и фокуса.
- **Switch readiness:** готовность переключиться при изменении условий.
- **Working-memory access:** доступ к активным временным представлениям; хранение и поддержание принадлежат AL-440.

## 5. Научные основания и ограничения

### 5.1 Три влияния: цель, стимул и история отбора

Обзор Theeuwes (2025) рассматривает взаимодействие top-down, bottom-up и selection-history факторов. Захват внимания заметным стимулом может происходить даже при несовпадении с текущей целью; контроль захвата зависит от условий и не является абсолютным. <Cite refs={["turn476220search1","turn476220search2"]}/>

Архитектурное следствие: эти влияния нужно сохранять раздельно в анализе и аудите AL-439. Нельзя объединять их в одну непрозрачную величину или считать, что одна политика полностью исключит capture.

### 5.2 Распределённые нейронные механизмы

Обзор 2024 года описывает как общие, так и различные механизмы селективного внимания, включая причинно значимые вклады superior colliculus и parietal cortex в stimulus-driven visual attention, а также взаимодействие motor-related signals с goal-directed attention. <Cite refs={["turn476220search3"]}/>

Обзоры DAN/VAN описывают не только различия сетей, но и их динамическое взаимодействие при ориентировании и переориентации. VAN нельзя упрощённо считать детектором новизны; важна поведенческая релевантность обнаруженного события. <Cite refs={["turn518782search3","turn518782search14"]}/>

### 5.3 LC–NE, arousal and gain

Обзор 2025 года описывает tonic/phasic dynamics LC–NE, влияние на arousal, приоритизацию и cognitive flexibility. Экспериментальная работа 2024 года обнаружила селективное усиление perceptual sensitivity в конкретной visual-spatial задаче, причём этот эффект отличался от общего arousal. <Cite refs={["turn476220search4","turn476220search8"]}/>

Следствие: нельзя использовать один «уровень возбуждения» как эквивалент внимания. Pupil diameter и иные периферические маркеры являются косвенными индикаторами, а не прямым чтением когнитивного состояния.

### 5.4 Внутренние и внешние сигналы, межмодальная семантика

Концептуальная модель attention as multilevel weights and balances рассматривает конкуренцию внешних и внутренних сигналов на нескольких уровнях. Обзор crossmodal semantic guidance указывает на важность семантической информации, поступающей через разные органы чувств, в реальных средах. <Cite refs={["turn476220search9","turn518782search7"]}/>

Следствие: внимание должно рассматриваться и для внешних стимулов, и для внутренних воспоминаний/гипотез. Межмодальное влияние не должно уничтожать provenance каждого источника.

### 5.5 Устойчивость и переключение

Egner различает cognitive stability — поддержание фокуса и защиту от отвлечения — и cognitive flexibility — готовность переключиться при изменении требований. Это разные, хотя и координируемые функции. <Cite refs={["turn476220search0","turn476220search7"]}/>

Следствие: бесконечная готовность переключаться не является оптимумом. Важны стоимость прерывания, сохранение контекста и корректное восстановление через AL-440.

### 5.6 Рабочая память и ограниченность ресурсов

Стратегическая приоритизация элементов рабочей памяти может улучшить запоминание приоритетных элементов, но не обязательно улучшает общую производительность задачи. <Cite refs={["turn476220search15"]}/>

Следствие: измерять отдельно доступ, maintenance, storage, retrieval, task performance и hardware usage. Нельзя переносить человеческие оценки capacity непосредственно в лимиты CPU/RAM цифровой системы.

## 6. Уровни доказательности

Для каждого тезиса фиксировать:
1. первичное экспериментальное наблюдение;
2. метод и временную/пространственную разрешающую способность;
3. population/species and task;
4. корреляционную или причинную силу;
5. обзорную интерпретацию;
6. конкурирующие модели;
7. инженерную гипотезу;
8. измеренный результат IThink (только после реального теста).

fMRI activation, EEG/MEG correlations, lesion evidence, stimulation, pharmacology and behavioral performance не взаимозаменяемы. Нейронная корреляция сама по себе не доказывает причинную необходимость, достаточность или единственность функции.

## 7. Тридцать шесть алгоритмов анализа доказательств

Каждый алгоритм является процедурой анализа публикаций и архитектурных предложений, а не отдельной runtime-функцией.

### AL473.01 — Разделить виды внимания

Различать alerting, orienting, selective, sustained, divided, feature-based, object-based, spatial, internal and executive attention. Для каждого конструкта фиксировать задачу, стимул, меру и ограничения; не объявлять их единым механизмом.

### AL473.02 — Разделить top-down, bottom-up и selection history

Оценивать goal/template influence, stimulus-driven salience and learned selection history раздельно. Фиксировать случаи конфликта и совместного влияния; не сводить их к одной причине.

### AL473.03 — Исследовать priority coding

Сопоставить пространственные, объектные и feature-based приоритеты, поведенческую релевантность и сенсорную заметность. Проверять, является ли нейронный сигнал причиной, коррелятом или downstream отражением выбора.

### AL473.04 — Различать salience и significance

Операционально разделить физическую выраженность сигнала, task relevance, urgency, risk, novelty, expected value and truth status. Сильный стимул не становится автоматически важным или достоверным.

### AL473.05 — Исследовать DAN/VAN взаимодействие

Сопоставить поддержание/ориентирование и переориентацию в контексте поведения. Не трактовать сети как независимые агенты или универсальную двухмодульную архитектуру.

### AL473.06 — Исследовать subcortical contributions

Учитывать superior colliculus, pulvinar, thalamus, basal ganglia and brainstem contributions при конкретных задачах и методах; избегать единственного «центра внимания».

### AL473.07 — Исследовать LC–NE tonic/phasic dynamics

Различать tonic activity, phasic responses, arousal, gain, salience and task engagement. Сравнивать adaptive-gain, network-reset and GANE accounts как конкурирующие/частично совместимые теории.

### AL473.08 — Разделять arousal и selective attention

Проверять, объясняет ли изменение производительности общий уровень бодрствования или селективное усиление конкретного сигнала. Не использовать pupil/arousal proxy как прямое измерение внимания.

### AL473.09 — Анализировать theta/rhythmic coordination

Исследовать временные ритмы и фазовую координацию в контексте задачи, области мозга и измерения. Не переносить один частотный диапазон в универсальный программный clock.

### AL473.10 — Сопоставлять neural evidence levels

Различать lesion, stimulation, electrophysiology, fMRI, EEG/MEG, pharmacology, behavior and computational modeling. Отмечать причинную силу и ограничения каждого метода.

### AL473.11 — Исследовать modality-specific attention

Сравнивать зрительное, слуховое, тактильное, обонятельное и интероцептивное внимание. Не считать выводы визуальных задач универсальными для всех модальностей.

### AL473.12 — Исследовать crossmodal semantic guidance

Оценивать, как смысл одного канала направляет отбор в другом, например звук/слово направляет визуальный поиск. Сохранять семантическую связь и временную согласованность.

### AL473.13 — Анализировать multisensory competition

Различать конкуренцию сигналов, совместное усиление, разделение каналов и конфликт. Фиксировать качество каждого канала, timing and common-cause assumptions.

### AL473.14 — Различать spatial, feature, object and category selection

Проверять, что именно выбирается: место, признак, целый объект, категория или relation. Не сводить выбор признака к выбору объекта.

### AL473.15 — Исследовать attentional capture

Измерять непроизвольное захватывание, время обнаружения, отвлечение и последующее восстановление. Различать capture occurrence и возможности последующего контроля.

### AL473.16 — Исследовать proactive and reactive control

Разделять подготовительное смещение внимания на ожидаемую цель и реактивную переориентацию после неожиданного события. Проверять стоимость постоянной готовности.

### AL473.17 — Исследовать distractor suppression

Различать подавление обработки, отвод внимания, фильтрацию входа и позднее игнорирование. Не считать отсутствие ответа доказательством отсутствия обработки.

### AL473.18 — Исследовать task-set stability

Оценивать сохранение правил и фокуса против нерелевантных стимулов; измерять ошибки вторжения, drift and context contamination. Канонический контроль остаётся AL-441.

### AL473.19 — Исследовать task-switch readiness

Оценивать готовность переключиться, switch cost, mixing cost, resumption lag and switch benefit. Не считать максимальную готовность постоянным оптимумом.

### AL473.20 — Анализировать interruption and recovery

Разделить interrupt detection, authorization, checkpoint, displacement, resumption and validation. Учитывать стоимость прерывания и потерю контекста.

### AL473.21 — Исследовать internal attention

Изучать отбор мыслей, воспоминаний, образов, гипотез и содержимого рабочей памяти. Сохранять происхождение внутреннего материала и его эпистемический статус.

### AL473.22 — Исследовать working-memory prioritization

Разделить selection/access, active maintenance, storage capacity, binding and retrieval. AL-439 управляет доступом, AL-440 — временным состоянием; не создавать новую память.

### AL473.23 — Исследовать capacity and resource limits

Различать когнитивную ёмкость, пропускную способность канала, CPU/RAM/time budget и число параллельно исполняемых операций. Не переносить человеческие capacity estimates в цифровые лимиты.

### AL473.24 — Исследовать divided attention and multitasking

Проверять реальные параллельные операции, переключение с временным разделением и shared-resource interference. Не называть concurrent queue одновременным независимым мышлением.

### AL473.25 — Исследовать local processing and global integration

Оценивать пользу локальной фильтрации, потери контекста, coverage, provenance and uncertainty. Не создавать дополнительные агенты или локальные автономные разумы.

### AL473.26 — Исследовать attention and semantic cognition

Проверять, как смысл, ожидания и контекст направляют внимание, и как выбранный материал передаётся AL-436. Внимание не объявляет значение установленным.

### AL473.27 — Исследовать attention and curiosity

Различать информационный дефицит, эпистемическую ценность и простую новизну; передавать исследовательские возможности AL-438, не создавая curiosity engine.

### AL473.28 — Исследовать attention and motivation

Сопоставлять goal value, intrinsic interest, effort and persistence; AL-00L/469 сохраняют мотивационные функции. Не выводить значимость только из эмоциональной интенсивности.

### AL473.29 — Исследовать omission and inattentional blindness

Различать сигнал не зарегистрирован, зарегистрирован но не приоритизирован, обработан частично, подавлен, пропущен ответом или утрачен при логировании. Не делать вывод о невосприятии без подходящего измерения.

### AL473.30 — Исследовать attentional lapses and mind wandering

Различать task-unrelated thought, spontaneous/intentional mind wandering, fatigue and disengagement. Не превращать экспериментальные категории в диагнозы.

### AL473.31 — Исследовать individual/context variability

Сопоставлять возраст, обучение, сенсорные условия, задачу, контекст, стресс/возбуждение и индивидуальные различия. Не экстраполировать средние групповые эффекты на всех.

### AL473.32 — Сравнить competing theories

Сопоставить priority maps, biased competition, normalization, network interaction, adaptive gain and multilevel weighting. Явно отмечать подтверждающие и противоречащие данные.

### AL473.33 — Перевести доказательства в архитектурные ограничения

Каждый результат сопоставить с существующими владельцами AL-246/439/440/441/434/427/438/436/214/00L/423/417. Предложение — только изменение контракта/критерия после review, без нового owner.

### AL473.34 — Спроектировать falsifiable comparison

Определить baseline, dataset/task, budgets, outcome metrics, false positives/negatives, starvation, interruption, context loss and reproducibility. Не выдавать гипотезу за результат.

### AL473.35 — Аудировать перенос между видами и задачами

Сопоставлять species, sensory ecology, task, apparatus, timescale and behavioral measure. Не считать нейронную аналогию межвидовым доказательством.

### AL473.36 — Синтезировать evidence and uncertainty

Сформировать trace от первичного источника к тезису, методу, ограничениям, алгоритму, owner proposal and unresolved question; сохранить отрицательные и нулевые результаты.

## 8. Передача результатов существующим владельцам

| Владелец | Допустимая передача |
|---|---|
| AL-246 | научные уточнения интегральной архитектуры внимания, baseline и критериев resource coordination |
| AL-439 | уточнения capture, salience, selection history, crossmodal selection and attention allocation |
| AL-440 | взаимодействие attention access с maintenance, binding and resumption |
| AL-441 | stability/flexibility, goal maintenance, performance monitoring and recovery |
| AL-434 | измерения фактических CPU/RAM/I/O/time budgets и allocation grants |
| AL-427 | отдельные факторы для стратегического trade-off, без передачи внимания полномочий выбора |
| AL-438 | evidence о discovery/opportunity signals |
| AL-436 | отобранные semantic inputs с сохранением provenance |
| AL-214 | обучение, selection history, transfer and calibration evidence |
| AL-00L/469 | мотивационные и state-regulation различия |
| AL-423/417/420/182/183/073 | World Model, authorization, orchestration, provenance and unified identity boundaries |

## 9. Семьдесят два инварианта

1. AL-473 является документальным evidence supplement, а не новым runtime owner.
2. AL-246 сохраняет системную архитектуру внимания и когнитивного распределения ресурсов.
3. AL-439 остаётся единственным владельцем когнитивного attentional selection и allocation policy.
4. AL-440 остаётся владельцем active working state, maintenance, binding and continuity.
5. AL-441 сохраняет executive control, goal maintenance, task coordination and performance monitoring.
6. AL-434 сохраняет физические resource budgets, telemetry, grants and homeostatic throttling.
7. AL-427 сохраняет стратегическую оценку ценности и выбор решений.
8. AL-438 сохраняет discovery, anomaly and research-opportunity portfolio.
9. AL-436 сохраняет semantic integration and meaning construction.
10. AL-214 сохраняет learning trajectory, adaptation and skill acquisition.
11. AL-00L/469 сохраняют motivation, needs, interest and self-regulation.
12. AL-423 остаётся единственной canonical World Model.
13. AL-417 сохраняет единственную authorization authority for consequential external actions.
14. AL-420 сохраняет workflow orchestration, dispatch, retry and cancellation.
15. AL-182/183 сохраняют provenance and event lineage.
16. AL-073 сохраняет единую Cognitive Identity/runtime.
17. AL-473 не создаёт вторую attention system, priority ledger, scheduler, working memory, planner or executive controller.
18. AL-473 не создаёт отдельные автономные агенты для DAN, VAN, LC–NE or sensory modalities.
19. Attention is a family of task-dependent selection/control functions, not one universally agreed construct.
20. Alerting, orienting, selective, sustained, divided, internal and executive attention are not interchangeable.
21. Top-down goal influence is distinct from bottom-up stimulus-driven salience.
22. Selection history is distinct from current salience and current goal relevance.
23. Salience is not equivalent to importance, urgency, truth, value or risk.
24. Priority maps are theoretical/neural constructs, not literal database tables.
25. Neural priority coding may be distributed and feature/task dependent.
26. DAN/VAN labels do not imply isolated, independent or exhaustive brain modules.
27. Reorienting to a stimulus does not prove that the stimulus is relevant to the active goal.
28. Novelty alone does not justify interrupting a task.
29. Attentional capture occurrence and subsequent control over capture are separate outcomes.
30. Absence of response does not prove absence of sensory processing.
31. Suppression, filtering, disengagement and failure to register are different possibilities.
32. Alertness/arousal is not identical to selective attention.
33. Pupil diameter is an indirect proxy, not a direct readout of attention or LC activity.
34. Tonic and phasic LC–NE dynamics must not be collapsed into one scalar.
35. Adaptive Gain, Network Reset and GANE remain distinguishable theoretical accounts.
36. Neural oscillation findings are task-, region-, method- and state-dependent.
37. No single frequency band is asserted as a universal attentional clock.
38. Superior colliculus, pulvinar, thalamus, parietal and cortical contributions are considered in task context.
39. Neural activation alone does not establish causal necessity or sufficiency.
40. Lesion, stimulation, electrophysiology, imaging, behavior and computational models have different inferential strength.
41. Cross-species findings require analysis of ecological and task equivalence.
42. Visual attention findings do not automatically generalize to auditory, tactile, olfactory or interoceptive attention.
43. Crossmodal semantic guidance must preserve the source modality and temporal context.
44. Multisensory conflict must not be erased by averaging incompatible observations.
45. Spatial, feature-based, object-based and category-based selection are separately evaluated.
46. Proactive control and reactive reorientation are distinct control demands.
47. Task-set stability and switch readiness are separable dimensions.
48. Task switching has costs, including switch cost, mixing cost and resumption lag.
49. Interruption detection does not itself authorize preemption.
50. Non-urgent interruption must respect checkpoint and resumption contracts.
51. Internal targets retain origin, epistemic status and provenance.
52. Attention selection does not promote a hypothesis into a fact.
53. AL-439 controls attentional access; AL-440 controls temporary maintenance and bindings.
54. Working-memory storage capacity is not the same as computational CPU/RAM budget.
55. Improved retention of prioritized items does not prove improved overall task performance.
56. Divided attention must be distinguished from rapid serial task switching.
57. Multiple queued tasks do not prove independent parallel cognitive processing.
58. Local filtering must preserve provenance, coverage, uncertainty and links to raw input.
59. Semantic interpretation remains with AL-436, not the attention evidence supplement.
60. Curiosity and information-seeking remain with AL-438.
61. Motivation and sustained interest remain with AL-00L/469.
62. Goal and executive monitoring remain with AL-441.
63. Strategic choice remains with AL-427.
64. Hardware allocation remains with AL-434 and actual scheduler/runtime grants.
65. Attentional selection cannot issue external action permission.
66. Every proposed allocation policy requires baselines and resource measurements before engineering admission.
67. FIFO, round-robin, fixed-priority and deadline-based scheduling remain comparison baselines where applicable.
68. Evaluation records false captures, missed relevant signals, starvation, interruption cost and context loss.
69. Metrics must distinguish detection sensitivity, selection accuracy, processing depth and task performance.
70. Unknown priority dimensions remain UNKNOWN, not zero.
71. Conflicting theories and negative findings remain visible in the evidence record.
72. Research summaries preserve population, task, modality, method, sample and limitation where available.

## 10. Десять read-only evidence views

Это исследовательские представления над источниками и существующими артефактами AL-246/439/440/441. Они не являются новыми runtime-проекциями AL-439 и не создают собственные канонические реестры.

### EV473-V01 — Construct and task taxonomy

Attention constructs, operational task, modality, measure, species/population and excluded interpretations.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V02 — Control-influence decomposition

Top-down goals, bottom-up salience, selection history and their interactions, conflicts and uncertainty.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V03 — Neural evidence and method matrix

Region/network, method, species, task, temporal resolution, causal strength and alternative explanations.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V04 — Arousal and neuromodulation evidence

Tonic/phasic LC–NE, pupil proxies, arousal, gain and theoretical account; never a direct runtime state.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V05 — Crossmodal selection evidence

Sensory modality, semantic relation, temporal alignment, reliability, common-cause assumptions and missed-channel risk.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V06 — Capture, suppression and omission audit

Capture event, suppression hypothesis, detection evidence, response, false capture, missed signal and observability limits.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V07 — Stability, switching and interruption evidence

Task set, switch readiness, switch cost, interruption, checkpoint, resumption lag and context continuity.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V08 — Working-memory interaction evidence

Selection/access vs maintenance, binding, storage, retrieval and performance outcome; AL-439/440 boundary.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V09 — Theory comparison and falsifiable hypotheses

Priority map, biased competition, normalization, network interaction, adaptive gain and alternative predictions.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

### EV473-V10 — Canonical owner handoff

Read-only evidence-to-owner mapping for AL-246/439/440/441/434/427/438/436/214/00L/423/417/420/182/183/073.

**Режим:** read-only evidence review; не меняет goals, attention state, working memory, hardware allocation, policy, World Model or authorization.

## 11. Критерии документальной зрелости L1

- 36 алгоритмов AL473.01–AL473.36.
- 72 инварианта.
- 10 read-only evidence views.
- EXP-386: 96 уникальных сценариев T386-001–T386-096, восемь групп по 12; все NOT_STARTED.
- Research 61: 14 библиографических источников и 3 синтезирующие записи.
- Существующие владельцы AL-246/439/440/441/434/427/438/436/214/00L/469/423/417/420/182/183/073 явно сохранены.
- Не создаётся второй attention system, priority ledger, scheduler, working memory, planner or executive controller.
- Нет runtime, SQL, эмпирических экспериментов, клинических процедур, neural recordings/stimulation, CI or GitHub Actions.
- Структурные проверки не доказывают биологическую причинность или эффективность реализации IThink.
