# AL-AR04-472 — Нейробиология телесного представления, пространственной ориентации и сенсомоторной интеграции

**Версия:** 1.0. **Статус:** исследовательское дополнение L1; документальная спецификация, не реализация.  
**Предпосылки:** AL-AR04-471; AL-423 (единственная World Model); AL-247 (internal models, forward prediction and prediction error); AL-441 (executive control); AL-214 (learning trajectory); AL-435 (epistemic self-model); AL-417 (authorization); AL-028/420 (execution); AL-182/183 (provenance).  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-472 исследует, как биологические когнитивные системы представляют собственное тело, положение его частей, окружающее пространство, доступные взаимодействия и последствия движения. Это необходимо IThink не для создания отдельного «телесного мозга», а для развития единой модели мира, которая может различать:
- тело/эффектор/инструмент и внешний объект;
- наблюдаемое положение и прогнозируемое положение;
- координатную систему и преобразование между системами;
- геометрическую близость, физическую достижимость и возможность безопасного действия;
- body schema, body image, body ownership and body awareness;
- personal, peripersonal and extrapersonal space;
- сенсорный факт, сенсорную гипотезу, конфликт и отсутствующее наблюдение;
- физическую кинематику, динамику, контакт и причинное взаимодействие.

AL-472 — evidence supplement. Каноническое хранение пространственных отношений остаётся в AL-423, внутренние предсказания — в AL-247, обучение — в AL-214, контроль — в AL-441, внешняя авторизация — в AL-417.

## 2. Архитектурная конституция

| Владелец | Каноническая ответственность | Граница AL-472 |
|---|---|---|
| AL-073 | Cognitive Identity/runtime | не создаёт второго субъекта |
| AL-423 | единственная canonical World Model | не создаёт отдельную spatial/body world model |
| AL-247 | internal models, forward prediction, prediction error, counterfactual reasoning | не создаёт второй forward model |
| AL-441 | executive control, attention-to-action coordination, goal maintenance, monitoring | не создаёт motor controller |
| AL-214 | learning trajectory, adaptation and skill acquisition | не обновляет обучение самостоятельно |
| AL-435 | integrated epistemic self-model and metacognitive assessment | не создаёт вторую self-model |
| AL-417 | единственная authorization authority for external actions | не выдаёт permission |
| AL-028/420 | orchestration, dispatch, retry, cancellation, execution | не исполняет действия |
| AL-182/183 | provenance and event lineage | не создаёт второй provenance graph |

### Принцип пространственного представления

`Observation → Source/Modality → Coordinate Frame → Spatial Relation → Uncertainty → World Model Update Proposal`

Это схема аналитической трассировки, а не обязательный последовательный runtime pipeline. Исходные наблюдения и конфликты должны сохраняться; их объединение допускается только при наличии обоснованной модели общности источника и согласованности.

## 3. Операциональные определения

- **Body representation:** совокупность представлений тела, используемых для восприятия, действия, локализации и самосоотнесения.
- **Body schema:** динамическое, преимущественно action-oriented представление конфигурации тела и его возможностей, используемое при движении и взаимодействии.
- **Body image:** перцептивные, концептуальные и оценочные представления собственного тела; не сводится к моторному управлению.
- **Body ownership:** переживание того, что тело/его часть принадлежит собственному телу.
- **Body awareness:** осознание/доступность информации о теле, зависящая от задачи и типа сигнала.
- **Personal space:** пространство поверхности/области самого тела.
- **Peripersonal space (PPS):** динамическая область непосредственного взаимодействия тела и близких внешних стимулов.
- **Extrapersonal space:** пространство за пределами непосредственной телесной зоны взаимодействия.
- **Reaching space:** область, доступная для достижения определённой конечностью при конкретной позе, ограничениях и условиях.
- **Defensive PPS:** аспекты близкого пространства, связанные с защитными реакциями.
- **Exploratory/action PPS:** аспекты близкого пространства, связанные с исследованием и манипуляцией объектами.
- **Proprioception:** информация о положении и движении частей тела, поступающая из внутренних сенсомоторных источников.
- **Vestibular information:** сигналы, связанные с ориентацией головы, угловыми/линейными ускорениями и гравитационной референцией.
- **Interoception:** информация о внутреннем физиологическом состоянии.
- **Multisensory integration:** объединение/сопоставление информации разных модальностей с учётом времени, пространства, надёжности и вероятного общего источника.
- **Coordinate frame:** система отсчёта, в которой заданы положение, ориентация и движение.
- **Affordance:** возможность действия, возникающая из отношения агента, объекта, задачи и контекста.
- **Sensorimotor adaptation:** изменение сенсомоторного соответствия под влиянием опыта/возмущения; отдельно от стратегии, retention and transfer.
- **Cognitive map:** гибкое представление пространственных/отношенческих/целевых структур, поддерживающее память и навигацию; не обязательно буквальная геометрическая карта.

## 4. Сенсорные каналы и мультисенсорная интеграция

Каждое наблюдение должно сохранять modality, source, timestamp, latency, coordinate frame, calibration, reliability, resolution, uncertainty and missingness.

| Канал | Информация | Типичные ограничения |
|---|---|---|
| Vision | форма, положение, движение, landmarks, optic flow | occlusion, lighting, viewpoint, camera motion |
| Proprioception | положение/движение частей тела | drift, noise, adaptation, joint limits |
| Vestibular | ориентация головы, ускорение, гравитационная референция | ambiguity, motion-specific constraints |
| Touch | контакт, давление, текстура, скольжение, температура | sparse coverage, saturation, latency |
| Audition | источник/направление звука, временные cues | reverberation, source ambiguity |
| Interoception | внутреннее состояние | indirectness, noise, context dependence |

Мультисенсорное объединение должно учитывать временную и пространственную согласованность, надёжность каждого канала и гипотезу общего источника. Конфликт сигналов может быть информативным; его нельзя скрывать усреднением без фиксации исходных наблюдений. В 2024 году экспериментальная работа Frisco et al. показала, что visuo-tactile conflict в изученных условиях влиял одновременно на body ownership, body schema и reaching space. Это демонстрирует взаимодействие, но не делает конструкты тождественными. <https://doi.org/10.1038/s41598-024-66724-4>

## 5. Координатные системы и пространственные отношения

Минимально различать:
- eye-/retinal-centered;
- head-centered;
- trunk-centered;
- limb-/effector-centered;
- body-centered;
- world-/environment-centered;
- tool-centered;
- robot-base, joint and end-effector frames для инженерных систем.

Любое преобразование должно хранить исходную и целевую системы, матрицу/параметры преобразования, единицы, handedness, calibration version, timestamp and uncertainty. Нельзя сравнивать координаты разных frame без преобразования.

Положение, ориентация, скорость, ускорение, сила, момент, масса и инерция — различные переменные. Геометрическая близость не доказывает достижимость; достижимость не доказывает безопасную траекторию; безопасная траектория не является разрешением на действие.

## 6. PPS, reaching space and tool use

PPS — не универсальная сфера фиксированного радиуса. Она зависит от позы, конечности, задачи, движения объекта, сенсорных каналов, угрозы, внимания, социальных условий и инструмента. Современный обзор вычислительных моделей 2025 года предлагает рассматривать PPS как spatiotemporal regularity of body-environment interaction, то есть с учётом не только расстояния, но и временной динамики взаимодействия. <https://doi.org/10.1016/j.plrev.2025.07.002>

Инструмент может расширять функциональную область действия и менять multisensory representation. Но длина инструмента, возможность им управлять, его включение в body representation и субъективное чувство ownership — разные вопросы.

## 7. Body schema, body image and plasticity

Body schema и body image взаимодействуют, но не должны сливаться. Body schema может адаптироваться под задачу и движение; body image включает иные перцептивные/концептуальные компоненты. Систематический обзор 2025 года по пластичности arm body schema классифицирует разнообразные методы и задачи; поэтому каждое утверждение о пластичности должно указывать конкретную методику и измеряемый аспект. <https://doi.org/10.3389/fpsyg.2025.1458409>

Для анализа пластичности отдельно фиксировать baseline, intervention, adaptation, strategy, aftereffect, retention, transfer and recovery. Кратковременная перестройка оценки не доказывает устойчивого изменения всей телесной модели.

## 8. Пространственная память и cognitive maps

Гиппокампальные place cells, grid-like codes и другие пространственные/контекстные сигналы важны для изучения навигации и памяти, но их нельзя трактовать как буквальные GPS координаты. Современные обзоры подчёркивают mixed selectivity, контекстную регистрацию разных пространств и мозаику взаимодействующих кодов. <https://doi.org/10.1038/s41583-024-00817-x>

AL-423 должна представлять пространственные отношения в единой модели мира: объекты, поверхности, координатные системы, области, траектории, относительные положения, доступность, препятствия, источники наблюдений и неопределённость. Нейронные метафоры не диктуют схему хранения.

## 9. Тридцать шесть алгоритмов анализа доказательств

Каждый алгоритм — процедура анализа научных работ и архитектурных предложений, а не новый runtime-компонент.

### AL472.01 — Разделить виды телесного представления

Операционально различить body schema, body image, body ownership, body model, body representation, body awareness and motor body representation. Для каждого указать задачу, уровень сознательности, временную устойчивость и измерение; не сводить термины к одному объекту.

### AL472.02 — Разделить personal, peripersonal and extrapersonal space

Определить пространство тела, непосредственного взаимодействия и удалённого окружения; описать функциональные границы и контекстную изменчивость, не задавая универсальные фиксированные радиусы.

### AL472.03 — Построить сенсорную карту источников

Для каждого сигнала указать modality/source, coordinate frame, timestamp, latency, confidence, calibration, spatial resolution and missingness. Разделить exteroception, proprioception, vestibular and interoceptive information.

### AL472.04 — Сопоставить проприоцептивные и визуальные оценки

Оценить согласование положения конечности по proprioception и vision с учётом задержки, точности, надёжности и контекста. Не считать визуальный сигнал всегда приоритетным.

### AL472.05 — Интегрировать мультисенсорные сигналы

Сопоставить temporal/spatial congruence, reliability, common-cause hypothesis and task relevance. Сохранять отдельные исходные наблюдения и альтернативу независимых источников; не сливать конфликтующие сигналы в ложную точность.

### AL472.06 — Оценить временную синхронность

Измерить onset, offset, latency, jitter and temporal window for each modality. Проверить влияние синхронности на body ownership и sensorimotor estimates без универсального порога.

### AL472.07 — Оценить пространственную конгруэнтность

Сравнить координаты, направление, масштаб, ориентацию и точку происхождения сигналов. Сохранять преобразования координат и погрешность калибровки.

### AL472.08 — Разделить координатные системы

Различать retinal/visual, head-centered, eye-centered, trunk-centered, limb-centered, body-centered and world-centered frames. Преобразования должны быть явными, обратимыми где возможно и снабжены неопределённостью.

### AL472.09 — Обновлять положение тела при движении

Связать proprioceptive, vestibular, visual and motor information с временной последовательностью движения; разделить prediction, observation and corrected estimate. Направлять prediction error AL-247.

### AL472.10 — Анализировать вестибулярные сигналы

Описать head orientation, angular/linear acceleration, gravity reference and vestibulo-ocular/vestibulospinal contributions; не выводить абсолютную ориентацию из одного канала.

### AL472.11 — Разделить телесную локализацию и ownership

Определить где воспринимается конечность/тело и воспринимается ли оно как собственное. Возможны dissociations; не использовать одну метрику как замену другой.

### AL472.12 — Анализировать rubber hand и body ownership paradigms

Сохранить синхронность/асинхронность, видимость, анатомическую правдоподобность, положение руки, контрольные условия и субъективные/поведенческие показатели. Не считать иллюзию доказательством полного изменения body schema.

### AL472.13 — Анализировать disownership and body mismatch

Разделить изменение ownership, локализации, размеров, формы, моторной доступности и эмоциональной оценки. Не интерпретировать отдельный эффект как полную потерю телесной модели.

### AL472.14 — Представлять reaching space

Оценить доступность объектов для конкретной конечности, позы, инструмента, ограничений и траектории. Пространство досягаемости — функция тела и задачи, а не только геометрическое расстояние.

### AL472.15 — Представлять defensive peripersonal space

Исследовать близость и приближение потенциально опасных стимулов, сенсорные каналы, скорость и возможность защитного действия. Не смешивать защитную и исследовательскую функции.

### AL472.16 — Представлять exploratory/action peripersonal space

Оценить область доступных манипуляций, инструментов и взаимодействий. Отделить возможность действия от намерения и разрешения действовать.

### AL472.17 — Анализировать динамику peripersonal space

Проверить изменения PPS при позе, внимании, движении, угрозе, социальной ситуации, инструменте и обучении. Не считать PPS жёсткой сферой вокруг тела.

### AL472.18 — Учитывать инструментальное расширение действия

Разделить физическую длину инструмента, моторное управление, сенсорную обратную связь, выученные эффекты и субъективное включение инструмента в body representation. Не приписывать инструменту биологическое ownership автоматически.

### AL472.19 — Анализировать body schema plasticity

Сопоставить baseline, воздействие, период адаптации, transfer, retention and recovery. Указывать метод оценки и альтернативы; краткосрочная адаптация не равна постоянному изменению.

### AL472.20 — Разделить перцептивный и action-oriented body model

Проверить различия представлений, используемых для осознания/описания тела и для управления действием. Учитывать данные о вентральных/дорсальных и соматосенсорных потоках без жёсткой дихотомии.

### AL472.21 — Анализировать моторные внутренние модели

Сопоставить motor command, predicted sensory consequence, actual feedback and adaptation. Канонический владелец внутренних моделей и prediction error — AL-247; AL-472 не создаёт собственную forward model.

### AL472.22 — Сопоставить body state и World Model

Представлять телесные и пространственные наблюдения как факты/гипотезы в единой AL-423 с источником, координатами, временем и неопределённостью. Не вводить отдельную модель мира тела.

### AL472.23 — Разделить геометрию, кинематику и динамику

Различать position/orientation, velocity/acceleration and forces/torques/mass/inertia. Не выводить физическую возможность из одной геометрической близости.

### AL472.24 — Оценить физическую достижимость и affordances

Описать доступные действия относительно агента/тела/инструмента, позы, ресурсов, ограничений и риска. Affordance — relation among actor, object and context, не внутреннее свойство объекта само по себе.

### AL472.25 — Представить препятствия и свободное пространство

Оценить объём объектов, препятствия, зазоры, collision margins, uncertainty and swept volume. Учитывать размер и форму инструмента/эффектора, а не только точку-цель.

### AL472.26 — Оценить траектории и координацию конечностей

Сопоставить start/goal, path, joint configuration, balance, timing, coordination and collision risk. Отделить оценку траектории от выбора/авторизации действия.

### AL472.27 — Анализировать постуральную устойчивость

Сопоставить центр масс, базу опоры, внешние возмущения, динамическую устойчивость и доступную обратную связь. Не использовать статическую геометрию как полную модель равновесия.

### AL472.28 — Анализировать сенсомоторную адаптацию

Разделить recalibration, adaptation, strategy, aftereffect, retention and transfer. Учитывать обучение и контекст; не считать любое улучшение точности доказательством изменения внутренней модели.

### AL472.29 — Разделить онлайн-контроль и офлайн-планирование движения

Сопоставить anticipatory planning, feedback corrections, reflexive responses and post-action evaluation. Не сводить непрерывный контроль к последовательности дискретных команд.

### AL472.30 — Интегрировать осязание и контакт

Сохранять contact location, pressure/force, texture, slip, temperature and sensor reliability. Разделить контакт обнаруженный сенсором и физически подтверждённый контакт.

### AL472.31 — Интегрировать зрение и движение

Сопоставить optic flow, landmarks, object motion, self-motion and camera motion. Учитывать неоднозначность движения наблюдателя и движения объекта.

### AL472.32 — Интегрировать слуховые пространственные сигналы

Учитывать interaural time/level differences, reverberation, head movement and source ambiguity. Не приписывать точную локализацию при недостаточной акустической информации.

### AL472.33 — Разделить внутреннее и внешнее состояние тела

Различить interoceptive signals, proprioception and exteroception; сохранить отдельные оценки физиологического состояния, положения тела и внешней сцены. Не выводить внутреннее состояние из одного внешнего признака.

### AL472.34 — Оценить сенсорную неопределённость и пропуски

Классифицировать noise, occlusion, drift, latency, dropout, saturation, calibration failure and contradictory observations. Не заменять отсутствующий сигнал нулём или уверенным предположением.

### AL472.35 — Проверить перенос body/spatial models на роботов и инструменты

Сопоставить биологические constructs с робототехническими состояниями: joints, links, end effectors, force/torque, cameras, IMU, tactile arrays and coordinate transforms. Явно отметить, где аналогия функциональная, а где отсутствует эквивалент.

### AL472.36 — Синтезировать доказательства и архитектурную передачу

Свести конструкты, методы, выборки, модальности, coordinate frames, задачи, причинную силу, контрпримеры и ограничения; передать предложения AL-423/247/441/214/435/417/028. Не создавать отдельную телесную подсистему или runtime owner.

## 10. Передача в существующую архитектуру

| Владелец | Передаваемые evidence proposals | Запрещённое действие AL-472 |
|---|---|---|
| AL-423 | spatial relations, body/environment observations, coordinate transforms and uncertainty | не создаёт second World Model |
| AL-247 | sensorimotor prediction, mismatch and internal-model evidence | не создаёт forward model |
| AL-441 | posture/action monitoring and coordination constraints | не создаёт controller |
| AL-214 | adaptation, retention, transfer and skill evidence | не меняет learning state |
| AL-435 | limits of body self-assessment and source uncertainty | не создаёт second self-model |
| AL-417 | safety and authorization boundary evidence | не выдаёт permission |
| AL-028/420 | execution provenance and tool-chain observations | не dispatch/execute/cancel |
| AL-182/183 | sensor/action provenance requirements | не создаёт provenance graph |

## 11. Восемьдесят семь инвариантов

1. AL-472 является документальным исследовательским дополнением L1; runtime реализация отсутствует.
2. AL-073 остаётся единственным владельцем Cognitive Identity/runtime.
3. AL-423 остаётся единственной канонической World Model.
4. AL-247 остаётся владельцем internal models, forward prediction, prediction error and counterfactual reasoning.
5. AL-441 сохраняет владельца executive control, attention-to-action coordination, goal maintenance and monitoring.
6. AL-214 сохраняет владельца learning trajectory, adaptation and skill acquisition.
7. AL-435 сохраняет integrated epistemic self-model and metacognitive self-assessment.
8. AL-417 остаётся единственной authorization authority для внешних и consequential actions.
9. AL-028/420 сохраняют orchestration, dispatch, retry, cancellation and execution workflow.
10. AL-182/183 сохраняют provenance and event lineage.
11. AL-472 не создаёт вторую World Model, body model, spatial map, forward model, sensor fusion engine, planner, motor controller or executor.
12. Body schema, body image, body ownership and body awareness — связанные, но не взаимозаменяемые конструкты.
13. Body schema может быть динамической и task-dependent.
14. Body image может включать осознанные представления и оценки тела; не сводится к моторной карте.
15. Body ownership — переживание принадлежности тела; оно не доказывает физическую принадлежность или причинное управление.
16. Personal, peripersonal and extrapersonal space различаются функционально.
17. Peripersonal space не задаётся одним универсальным фиксированным радиусом.
18. Защитное и исследовательское PPS могут иметь разные задачи и параметры.
19. Reaching space зависит от позы, конечности, инструмента, препятствий и контекста.
20. Сенсорные каналы сохраняют индивидуальные источники и provenance до обоснованного объединения.
21. Vision, proprioception, vestibular, touch, audition and interoception не взаимозаменяемы.
22. Сенсорная надёжность зависит от условий и задачи.
23. Мультисенсорная интеграция должна учитывать temporal and spatial congruence.
24. Несинхронные сигналы не должны автоматически сливаться в единую уверенную оценку.
25. Common-cause inference отличается от предположения о независимых источниках.
26. Отсутствующее наблюдение не равно нулевому сигналу.
27. Противоречащие наблюдения сохраняются до разрешения конфликта.
28. Все координатные системы должны быть явно названы.
29. Преобразование координат сохраняет матрицу/параметры, порядок преобразований и погрешность.
30. Head-centered, eye-centered, trunk-centered, limb-centered and world-centered frames не смешиваются без преобразования.
31. Положение, ориентация, скорость и ускорение — разные переменные.
32. Геометрическая близость не доказывает физическую достижимость.
33. Кинематика не заменяет динамику и контактные силы.
34. Affordance является отношением агента, объекта, задачи и контекста.
35. Предсказание движения отделено от наблюдаемого движения.
36. Self-motion и object-motion различаются и могут быть неоднозначны.
37. Optic flow требует учёта движения камеры/наблюдателя.
38. Проприоцептивная оценка не заменяется визуальной без анализа надёжности.
39. Вестибулярные данные требуют учета гравитации, линейного и углового ускорения.
40. Осязание сохраняет pressure, contact, slip, texture and thermal dimensions отдельно.
41. Сенсорная калибровка и сенсорная точность являются разными характеристиками.
42. Latency, jitter, drift, occlusion, saturation and dropout явно фиксируются.
43. Нельзя трактовать измерительную ошибку как движение тела.
44. Нельзя трактовать движение камеры как движение наблюдаемого объекта без проверки.
45. Body ownership и body schema могут изменяться неодинаково.
46. Rubber hand illusion не доказывает полную перестройку body schema.
47. Субъективный отчёт, поведенческий показатель и нейронная корреляция остаются отдельными типами данных.
48. Синхронность и асинхронность стимуляции должны быть описаны по реальным временным параметрам.
49. Body schema plasticity требует baseline, intervention, retention and transfer distinction.
50. Кратковременная адаптация не доказывает постоянного изменения представления.
51. Tool use может менять reaching/peripersonal representation, но не делает инструмент биологической частью тела автоматически.
52. Физическая длина инструмента и выученная возможность управления им — разные свойства.
53. Моторная команда и сенсорное следствие сохраняются отдельно.
54. Forward model и prediction error принадлежат AL-247.
55. AL-472 не пересчитывает и не переписывает внутренние модели AL-247.
56. Сенсорная обратная связь может корректировать оценку тела, но не заменяет независимую проверку.
57. Поза, суставные ограничения, диапазон движения и кинематическая цепь должны быть явными.
58. Collision margin учитывает размер тела/эффектора/инструмента и неопределённость.
59. Swept volume важен для движущегося тела/инструмента, не только конечная точка.
60. Постуральная устойчивость зависит от динамики и внешних возмущений.
61. Центр масс и база опоры не исчерпывают динамическую устойчивость.
62. Онлайн feedback control отделён от предварительного планирования.
63. Рефлекторные/автоматические коррекции не равны осознанному плану.
64. Сенсомоторная адаптация, стратегия, aftereffect, retention and transfer различаются.
65. Улучшение результата не доказывает единственный механизм обучения.
66. Новые сенсомоторные навыки передаются владельцу AL-214 как evidence proposal.
67. Пространственные факты и оценки записываются в единую AL-423 с координатами, временем, источником и неопределённостью.
68. AL-472 не создаёт отдельную карту пространства или телесный world model.
69. Положение тела в AL-423 не должно смешиваться с предположением о субъективном ownership.
70. Интероцептивные оценки не выводятся из внешнего вида тела.
71. Перцептивная модель тела и action-oriented representation могут быть функционально различны.
72. Вентральные/дорсальные и соматосенсорные потоки не трактуются как абсолютно независимые изолированные каналы.
73. Нейроанатомическая активность не доказывает специфическую функцию без task/contrast analysis.
74. Париетальные, премоторные, соматосенсорные, вестибулярные и гиппокампальные данные рассматриваются как распределённые сети.
75. Place cells не трактуются как буквальные GPS координаты или исчерпывающая карта пространства.
76. Grid-like codes не доказывают, что вся абстрактная мысль реализуется в одной решётчатой системе.
77. Когнитивные карты могут включать смешанные, контекстные и goal-referenced переменные.
78. Перемещение/изменение среды может вызывать remapping, но его механизм и интерпретация остаются предметом исследования.
79. Результаты животных и людей не переносятся без анализа task equivalence.
80. Биологические сенсорные сигналы не отождествляются с программными датчиками без функциональной проверки.
81. Робототехнические аналоги требуют явных joints, links, end-effector, calibration and coordinate frames.
82. Никакая телесная оценка не выдаёт разрешение на внешнее действие; это исключительно AL-417.
83. Никакая read-only проекция не меняет World Model, memory, goals, policy, action state or authorization.
84. Все сценарии EXP-385 изначально имеют статус NOT_STARTED.
85. Документальная проверка не доказывает нейронную причинность, субъективный опыт или биологическую полноту модели.
86. AL-472 не заявляет искусственное сознание, телесное переживание или AGI.
87. Все выводы сохраняют источник, популяцию, задачу, modality, метод, альтернативы и неопределённость.

## 12. Десять read-only проекций

### IM472-P01 — Body representation construct matrix

Body schema/image/ownership/awareness, operational definition, task, measure, timescale, evidence and dissociations.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P02 — Multisensory observation ledger

Vision, proprioception, vestibular, touch, audition and interoception with source, timestamp, latency, calibration, reliability and missingness.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P03 — Coordinate-frame transformation ledger

Named reference frames, transformation chain, units, calibration, uncertainty and reversibility.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P04 — Body and peripersonal space map

Personal/peripersonal/extrapersonal distinctions, body-part anchoring, task, posture, tool, defensive/exploratory function and temporal dynamics.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P05 — Predicted/observed sensorimotor state

AL-247 model revision, predicted effects, observed effects, residuals, delay, uncertainty and model revision provenance.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P06 — Reachability and affordance map

Agent/limb/tool configuration, object geometry, obstacles, swept volume, collision margins, force and task constraints.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P07 — Plasticity and adaptation evidence

Baseline, perturbation, adaptation, strategy, aftereffect, retention, transfer and recovery measures.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P08 — Neural evidence atlas

Somatosensory, parietal, premotor, vestibular, cerebellar and hippocampal findings with method, task and causal strength.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P09 — Sensor conflict and uncertainty register

Temporal/spatial mismatch, noise, drift, occlusion, dropout, calibration failure, alternative source hypotheses and unresolved conflicts.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P10 — Canonical architecture handoff

Read-only evidence proposals to AL-423/247/441/214/435/417/028/182/183 with owner, scope, maturity and prohibited duplication.

**Режим:** read-only evidence view. Не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

## 13. Критерии документальной зрелости L1

- 36 алгоритмов AL472.01–AL472.36.
- 87 инвариантов.
- 10 read-only projections IM472-P01–P10.
- EXP-385: 96 уникальных сценариев T385-001–T385-096, восемь групп по 12, все NOT_STARTED.
- Research 60: 12 библиографических записей и 3 синтезирующие записи.
- Разделены body schema/image/ownership/awareness, PPS/reaching space, sensorimotor prediction and spatial memory.
- Все координатные системы, сенсорные модальности, погрешности и преобразования явно прослеживаются.
- Нет нового runtime, SQL, World Model, body model owner, spatial map owner, sensor fusion engine, planner, motor controller or executor.
- Не заявляются эксперименты, клинические процедуры, neural recordings/stimulation, independent replications, benchmarks, CI or GitHub Actions.
- Структурные проверки не доказывают нейронную причинность, субъективное телесное переживание или AGI.
