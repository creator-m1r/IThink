# AL-AR04-474 — Нейробиология временной организации событий и эпизодической непрерывности

**Версия:** 1.0. **Статус:** documentary neuroscience evidence supplement L1; без runtime implementation.  
**Назначение:** научное основание для уточнения существующих функций эпизодической памяти, пространственно-временного мышления, внутренних моделей и семантической интеграции.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Границы и запрет дублирования

В IThink уже существуют владельцы соответствующих функций:
- **AL-245** — иерархические представления эпизодов и обобщений, выборочная консолидация, реконструкция с provenance;
- **AL-177/178** — ранее определённые функции эпизодической памяти и консолидации;
- **AL-449** — пространственно-временное мышление, temporal relations, интервалы и динамические сцены;
- **AL-247** — внутренние модели, прогнозирование, rollouts and counterfactual simulation;
- **AL-436** — семантическая интеграция, event concepts and meaning construction;
- **AL-441** — последовательность когнитивных операций, цели, координация и мониторинг;
- **AL-214** — обучение и перенос;
- **AL-423** — единственная canonical World Model;
- **AL-182/183** — provenance and event lineage;
- **AL-435** — эпистемическое состояние и метакогнитивная оценка;
- **AL-073** — единая Cognitive Identity/runtime.

AL-474 не создаёт новую эпизодическую память, temporal memory, event store, temporal graph, time index, event segmentation runtime или World Model. Это пакет научного анализа: какие механизмы временного кодирования, границ событий, контекстной непрерывности и эпизодического извлечения обнаружены, насколько надёжны доказательства и какие вопросы следует передать существующим владельцам.

## 2. Главная исследовательская проблема

Человеческий опыт непрерывен, но воспоминания часто организованы как отдельные события. Необходимо объяснить, как мозг:
1. выделяет границы между событиями;
2. сохраняет внутреннюю последовательность событий;
3. поддерживает временной контекст;
4. связывает связанные события в обобщённое знание;
5. не смешивает разные эпизоды;
6. восстанавливает временной порядок при извлечении;
7. использует прошлый опыт для моделирования возможных будущих последовательностей.

Исследовательская проблема не сводится к хранению timestamp. Временная структура включает относительный порядок, длительность, интервалы, контекст, границы, причинные ожидания и неопределённость.

## 3. Операциональные различия

| Конструкт | Значение | Что нельзя с ним смешивать |
|---|---|---|
| Event | ограниченная задача/ситуация/изменение в потоке опыта | эпизод памяти или рассказ |
| Episode | единица сохранённого конкретного опыта | объективно полный протокол события |
| Situation model | представление текущей ситуации и её отношений | исходное наблюдение |
| Narrative | языковая реконструкция или изложение | доказательство фактической точности |
| Event boundary | переход между состояниями/моделями события | обязательно заметное физическое изменение |
| Temporal order | отношение раньше/позже/одновременно | точная календарная дата |
| Duration | протяжённость интервала | временная дистанция |
| Temporal context | меняющееся контекстное состояние опыта | часы или календарь |
| Replay | повторная нейронная/вычислительная активация последовательности | гарантированно точная копия прошлого |
| Reinstatement | повторная активация связанных представлений | исходная запись без реконструкции |
| Reconstruction | восстановление с использованием сохранённых деталей и выводов | прямое наблюдение |
| Prospective simulation | моделирование возможного будущего | воспоминание о произошедшем |

## 4. Научные основания

### 4.1 Сегментация непрерывного опыта

Обзор DuBrow (2024) описывает, как непрерывный опыт организуется в дискретные события через относительно устойчивые периоды предсказуемости и переходы между ними. Сегментация влияет на последующее эпизодическое извлечение. <Cite refs={["turn451082search0","turn451082search1"]}/>

Однако границы могут определяться не только изменениями внешней среды. Смена целей, аффективных и мотивационных состояний также рассматривается как потенциальный источник event boundaries. <Cite refs={["turn451082search11"]}/>

### 4.2 Ошибка предсказания и границы

Обзор Nolden et al. (2024) рассматривает пересечение prediction error и event segmentation в формировании эпизодической памяти, включая роль внимания и рабочей памяти. Это не означает, что любое нарушение прогноза автоматически создаёт новую границу события. <Cite refs={["turn451082search4","turn451082search10"]}/>

### 4.3 Гиппокампальные временные коды

Исследования time cells описывают последовательную активность нейронных популяций во временно структурированных задачах. У людей внутримозговые записи показали связь устойчивости временного сигнала с последующим восстановлением временного порядка. Это не доказывает наличие единого нейронного календаря или универсальных часов. <Cite refs={["turn451082search5","turn451082search17","turn451082search18"]}/>

### 4.4 Границы могут улучшать одну метрику и ухудшать другую

В исследовании нейронных реакций на когнитивные границы в человеческой медиальной височной доле state shifts после границ предсказывали последующее узнавание, но ухудшали память о порядке событий. Это показывает, почему память нужно оценивать по нескольким независимым критериям. <Cite refs={["turn451082search2"]}/>

Работы 2025 года также подчёркивают, что последствия границ различаются для item memory и source memory; эмоциональная память может реорганизовываться под влиянием сегментации. <Cite refs={["turn451082search3","turn451082search14"]}/>

### 4.5 Интеграция и разделение

Исследования обучения показывают, что гиппокампальные подсистемы могут участвовать в параллельном формировании контекста события и представлений его под-событий. Это важно для сочетания непрерывности и различимости, но не позволяет свести все операции к одной области или одному механизму. <Cite refs={["turn451082search9","turn451082search12"]}/>

Систематический обзор и мета-анализ пространственных и временных представлений эпизодической памяти подтверждает, что эта область требует анализа распределённых мозговых систем, а не только одной локализации. <Cite refs={["turn451082search8"]}/>

## 5. Уровни доказательности

Для каждого тезиса фиксировать:
1. первичное наблюдение;
2. population/species, task and timescale;
3. метод (behavior, EEG/MEG, fMRI, intracranial, single-unit, lesion, stimulation);
4. измеряемый конструкт и метрику;
5. причинную силу и альтернативы;
6. ограничения воспроизводимости;
7. отношение к существующему архитектурному владельцу;
8. открытый вопрос.

Не смешивать корреляцию, причинную необходимость, достаточность, вычислительную модель и инженерную гипотезу.

## 6. Тридцать шесть алгоритмов анализа доказательств

Каждый алгоритм — процедура анализа научных публикаций и архитектурных предложений, а не новый runtime механизм.

### AL474.01 — Разделить временные конструкты

Различать chronological timestamp, event order, elapsed duration, temporal distance, simultaneity, interval overlap, temporal context, sequence structure and subjective time. Для каждого указать задачу и метрику.

### AL474.02 — Различать event, episode, situation and narrative

Операционально отделять событие, эпизод памяти, модель ситуации и рассказ о событии. Нарративная связность не доказывает точность исходной памяти.

### AL474.03 — Исследовать event segmentation

Сопоставить внешние изменения, смену целей, участников, действий, причинной структуры и внутренних состояний как потенциальные boundary cues.

### AL474.04 — Анализировать boundary prediction

Проверять, предсказывается ли граница изменением текущей модели события, ошибкой предсказания или несколькими факторами. Не объявлять единый универсальный порог.

### AL474.05 — Разделять prediction error types

Различать сенсорную неожиданность, ошибку ожидаемого состояния, нарушение temporal order, causal prediction error и несоответствие goal state.

### AL474.06 — Исследовать hippocampal time cells

Фиксировать species, task, temporal window, neural method and behavioral relation. Не трактовать time cells как буквальные часы или универсальный timestamp encoder.

### AL474.07 — Исследовать temporal context codes

Сопоставлять дрейф контекста, популяционные коды последовательности, временную близость и контекстную зависимость извлечения.

### AL474.08 — Сопоставить hippocampal subfields

Рассматривать dentate gyrus, CA3, CA1, subiculum и entorhinal pathways в конкретных задачах; не назначать каждому универсальную функцию.

### AL474.09 — Исследовать event boundary responses

Различать boundary-responsive neurons, event-responsive cells, population state shifts and subsequent retrieval effects.

### AL474.10 — Изучить trade-off boundary

Проверять, как сегментация влияет отдельно на item memory, source memory, order memory, temporal binding and interference.

### AL474.11 — Исследовать event integration

Проверять, как связанные события соединяются через общие элементы, схемы и контекст, сохраняя различимость отдельных эпизодов.

### AL474.12 — Исследовать temporal order memory

Разделять absolute time, relative order, sequence position, before/after, adjacency and inferred order. Не выводить точные даты из порядка.

### AL474.13 — Исследовать duration coding

Различать субъективную длительность, объективную длительность, temporal estimation and interval timing; учитывать modality and task.

### AL474.14 — Исследовать temporal context drift

Анализировать изменение внутреннего контекста и влияние временной дистанции на вероятность совместного извлечения.

### AL474.15 — Исследовать sequence learning

Различать выученную последовательность, вероятностную структуру, грамматику событий, привычку и причинную зависимость.

### AL474.16 — Исследовать replay and reinstatement

Различать replay, reinstatement, reconstruction and prospective simulation; учитывать, что сходство активности не доказывает идентичность содержания.

### AL474.17 — Исследовать prospective temporal simulation

Изучать представление возможных будущих последовательностей, не смешивая их с воспоминанием или фактическим наблюдением.

### AL474.18 — Исследовать event model updating

Оценивать, когда новая информация обновляет текущую модель события, когда создаёт новую эпизодическую запись и когда требует нескольких альтернатив.

### AL474.19 — Исследовать event boundary internal states

Учитывать смену целей, мотивации, эмоций, ожиданий, когнитивной нагрузки и внимания как возможные внутренние boundary signals.

### AL474.20 — Исследовать event boundary external states

Учитывать изменения объектов, места, участников, действий, временных режимов, причинных связей и сенсорного потока.

### AL474.21 — Сопоставить short and long timescales

Различать миллисекундные интервалы, секунды, минуты, часы, дни и жизненные периоды; не переносить один нейронный механизм на все масштабы.

### AL474.22 — Исследовать temporal binding

Различать связывание элементов одного эпизода, связывание последовательных эпизодов и объединение удалённых воспоминаний.

### AL474.23 — Исследовать source and context memory

Отдельно оценивать что произошло, где/когда, откуда известно, кто наблюдал и было ли событие воспринято, рассказано или выведено.

### AL474.24 — Исследовать order reconstruction under gaps

Анализировать неполные последовательности, неизвестные интервалы, цензурирование, пропущенные события и альтернативные порядки.

### AL474.25 — Исследовать temporal ambiguity

Различать неопределённые временные метки, интервальные границы, несовместимые календари, часовые пояса, clocks drift and uncertain synchronization.

### AL474.26 — Исследовать event segmentation in language

Изучать глагольные аспекты, временные связки, нарративные переходы, дискурсивные границы и разницу между грамматическим временем и временем события.

### AL474.27 — Исследовать semantic event schemas

Проверять влияние типичных сценариев на сегментацию и реконструкцию; сохранять ожидаемые детали отдельно от подтверждённых.

### AL474.28 — Исследовать temporal causal relations

Разделять before/after, temporal precedence, correlation, causal direction and mechanism. Последовательность сама по себе не доказывает причинность.

### AL474.29 — Исследовать temporal prediction and surprise

Сопоставлять точность предсказания следующего события, temporal surprise, boundary detection and model updating.

### AL474.30 — Исследовать memory interference across boundaries

Проверять proactive/retroactive interference, context shift, event similarity and boundary-based separation.

### AL474.31 — Исследовать generalization across event structure

Проверять перенос порядка и структуры на новые эпизоды, задачи, источники и контексты; фиксировать negative transfer.

### AL474.32 — Исследовать individual and species differences

Сохранять population, age, species, expertise, task, sensory ecology and clinical exclusions; не обобщать единичную выборку.

### AL474.33 — Сравнить event cognition theories

Сопоставить event segmentation theory, event horizon models, temporal context models, predictive processing, relational/event conjunction and schema accounts.

### AL474.34 — Построить falsifiable evidence matrix

Для каждой модели записать предсказания, альтернативы, отрицательные результаты, task sensitivity, методологические confounds and disconfirming evidence.

### AL474.35 — Провести архитектурный ownership audit

Сопоставить выводы с AL-245, AL-449, AL-247, AL-436, AL-441, AL-214, AL-423, AL-182/183 and AL-073. Не создавать temporal memory owner.

### AL474.36 — Синтезировать evidence with uncertainty

Сформировать trace от первичного источника и метода к тезису, ограничениям, существующему owner, гипотезе уточнения и открытым вопросам.

## 7. Передача существующим владельцам

| Владелец | Что получает |
|---|---|
| AL-245 | доказательства о сегментации, границах, интеграции и разделении эпизодов, реконструкции и консолидации |
| AL-177/178 | уточнения механизмов эпизодической памяти и consolidation, без замены их процедур |
| AL-449 | evidence о временном порядке, интервалах, длительности и event dynamics |
| AL-247 | evidence о temporal prediction, replay/rollouts and prospective simulation |
| AL-436 | evidence о semantic event models and narrative/event meaning |
| AL-441 | evidence о sequence control, goal transitions and monitoring |
| AL-214 | evidence о learning-dependent temporal structure and transfer |
| AL-423 | только предложения по согласованному представлению мира; владелец остаётся единственным |
| AL-182/183 | provenance, timestamps, event lineage and ordering integrity |
| AL-435 | epistemic status of recalled, inferred and reconstructed content |

## 8. Семьдесят четыре инварианта

1. AL-474 является documentary neuroscience evidence supplement, не новым runtime owner.
2. AL-245 сохраняет управление иерархией эпизодов/обобщений, консолидацией и реконструкцией с provenance.
3. AL-177/178 сохраняют свои существующие функции эпизодической памяти и консолидации; AL-474 их не заменяет.
4. AL-449 остаётся владельцем общих пространственно-временных отношений, интервалов и динамических сцен.
5. AL-247 сохраняет внутренние модели, предсказания, rollouts and counterfactual simulation.
6. AL-436 сохраняет семантическую интеграцию и модели смысла/event concepts.
7. AL-441 сохраняет исполнительную координацию, поддержание целей и мониторинг последовательности когнитивных операций.
8. AL-214 сохраняет обучение и перенос навыков.
9. AL-423 остаётся единственной canonical World Model.
10. AL-182/183 сохраняют происхождение, event lineage and ordering provenance.
11. AL-073 сохраняет единую Cognitive Identity/runtime.
12. AL-435 сохраняет эпистемическое состояние, происхождение знания и метакогнитивную оценку.
13. AL-474 не создаёт вторую эпизодическую память, временную память, event store, temporal graph, time index or World Model.
14. AL-474 не создаёт самостоятельный механизм event segmentation в runtime.
15. Event segmentation, event boundary, episode, situation model and narrative are distinct constructs.
16. Event boundaries may be externally or internally driven.
17. Boundary detection is task-, context-, timescale- and observer-dependent.
18. Prediction error and event segmentation overlap conceptually but are not identical.
19. Not every prediction error produces a new event boundary.
20. Not every event boundary requires a large sensory change.
21. Goal, affective and motivational state changes may contribute to event boundaries.
22. Neural boundary response does not by itself establish conscious event recognition.
23. Hippocampal time cells are not literal clocks or a universal timestamp register.
24. Time-cell evidence must retain species, task, timescale and recording method.
25. Temporal order, duration, temporal distance and calendar time are not interchangeable.
26. Relative order does not determine exact timestamps.
27. Temporal precedence alone does not establish causality.
28. An event sequence can be reconstructed without proving its causal mechanism.
29. Event segmentation can improve some memory dimensions and impair others.
30. Item recognition, source memory, order memory and temporal binding must be measured separately.
31. Event integration must not erase the identity of constituent episodes.
32. Pattern separation and pattern completion are not interchangeable.
33. Reinstatement, replay, reconstruction and prospective simulation remain distinct.
34. Replay-like neural activity does not prove exact replay of a complete episode.
35. Prospective simulation is not an observation or a remembered fact.
36. Schema-consistent detail is not direct episodic evidence.
37. Unknown temporal intervals remain UNKNOWN, not inferred zero-duration gaps.
38. Missing events are distinct from events known not to have occurred.
39. Clock drift and synchronization error must remain explicit.
40. Timestamp precision must not exceed source precision.
41. Time zones and calendar systems must be normalized without discarding original values.
42. Source time, event time, recording time and processing time are distinct.
43. Language tense and aspect do not guarantee event-time truth.
44. Narrative coherence is not proof of factual accuracy.
45. Internal state boundaries and external environmental boundaries are separately recorded.
46. Event granularity is task-dependent; there is no universal optimal segmentation.
47. Boundary thresholds are empirical/model-specific, not fixed biological constants.
48. Short and long timescales may rely on partially distinct mechanisms.
49. Temporal context drift is not equivalent to elapsed wall-clock time.
50. Sequence learning does not automatically imply causal understanding.
51. Temporal association does not establish mechanism.
52. Source memory and temporal context memory require separate evidence.
53. Order reconstruction under missing data must preserve alternative orderings.
54. Conflicting source timelines must not be averaged into a fabricated exact time.
55. Event models may be updated, split, merged or left unresolved only with explicit provenance.
56. Merge operations must preserve prior episode identities and source lineage.
57. Segmentation must not delete continuity links between adjacent events.
58. Continuity must not force merging of distinct events.
59. Temporal relations are typed and may be partial, uncertain or overlapping.
60. Intervals may be open, closed, bounded, unbounded or uncertain according to evidence.
61. Neural evidence methods have different causal and temporal resolution.
62. fMRI, EEG/MEG, intracranial recordings, lesions, stimulation and behavior are not interchangeable.
63. Single-unit findings must not be generalized directly to all humans or all tasks.
64. Cross-species transfer requires ecological and task equivalence.
65. Clinical populations are not used to infer universal normative mechanisms.
66. Negative and null results remain visible.
67. Competing theoretical accounts remain separately represented.
68. Research review records preserve source, population, task, method and limitation.
69. AL-474 evidence views are read-only and do not mutate canonical memory or world state.
70. Any architecture change must be proposed to the existing owner and reviewed; no owner is created here.
71. Documentary scenario status NOT_STARTED remains until an actual review is performed.
72. No runtime implementation, SQL migration, human/animal experiment, neural recording/stimulation or clinical procedure is claimed.
73. No CI or GitHub Actions workflow is run.
74. Documentary consistency does not prove biological mechanism or IThink cognitive performance.

## 9. Десять read-only evidence views

Это представления научных доказательств и их связи с существующими спецификациями. Они не создают собственные канонические хранилища или runtime-состояния.

### EV474-V01 — Temporal construct taxonomy

Event, episode, situation, narrative, order, duration, temporal distance, temporal context and timestamp distinctions.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V02 — Event boundary evidence

External/internal boundary cues, segmentation task, event granularity, model shift, observer agreement and uncertainty.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V03 — Hippocampal temporal coding

Time cells, temporal context codes, hippocampal/entorhinal regions, species, tasks, recording methods and limits.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V04 — Boundary-memory trade-off

Separate item, source, order, temporal binding, recognition and interference outcomes around boundaries.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V05 — Integration and differentiation

Event conjunction, context overlap, pattern separation/completion, schema integration and episode identity preservation.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V06 — Temporal order and duration

Relative sequence, absolute timestamps, elapsed duration, interval estimation, temporal distance and clock uncertainty.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V07 — Replay, retrieval and prospective simulation

Replay, reinstatement, reconstruction, recall and imagined future sequence evidence kept distinct.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V08 — Internal/external state boundaries

Goal, affective, motivational, action and environmental changes as candidate event-boundary signals.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V09 — Theory comparison and falsifiable predictions

Event segmentation, event horizon, temporal context, prediction-error, event-conjunction and schema theories.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

### EV474-V10 — Canonical owner and provenance audit

Read-only evidence-to-owner mapping for AL-245/177/178/449/247/436/441/214/423/182/183/435/073.

**Режим:** read-only evidence review; не меняет эпизоды, временные отношения, World Model, цели или рабочее состояние.

## 10. Критерии документальной зрелости L1

- 36 алгоритмов AL474.01–AL474.36.
- 74 инварианта.
- 10 read-only evidence views.
- EXP-387: 96 уникальных сценариев T387-001–T387-096, восемь групп по 12; все NOT_STARTED.
- Research 62: 16 библиографических записей и 3 синтеза.
- Все канонические владельцы AL-245/177/178/449/247/436/441/214/423/182/183/435/073 явно сохранены.
- Не создаются новая память, temporal graph, event store, World Model или runtime event segmentation.
- Нет runtime, SQL, эмпирических экспериментов, клинических процедур, neural recordings/stimulation, CI or GitHub Actions.
- Структурные проверки не доказывают биологическую причинность или эффективность IThink.
