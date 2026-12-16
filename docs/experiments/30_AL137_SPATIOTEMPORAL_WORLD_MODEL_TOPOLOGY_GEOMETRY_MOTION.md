# AL-137 — Пространственно-временная модель мира: топология, геометрия, движение и взаимодействие объектов

**Идентификатор:** AL-137  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — процедурная спецификация; реализация и эксперименты не заявлены.  
**Связи:** AL-07, AL-11, AL-22, AL-23, AL-37, AL-40, AL-57–58, AL-67–76, AL-81–86, AL-108, AL-115–116, AL-123, AL-129–136.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-137 задаёт типизированное пространственно-временное представление объектов, мест, областей, геометрических форм, систем координат, временных интервалов, траекторий, контактов и взаимодействий. Его задача — предоставить единой Cognitive Identity IThink формальную основу для рассуждения о том:
- где находится сущность и относительно какой системы отсчёта;
- какова её форма, ориентация, протяжённость и топологическое положение;
- какие области пространства она занимает или может занимать;
- как её положение и конфигурация меняются во времени;
- какие объекты связаны отношениями близости, включения, пересечения, контакта, видимости или достижимости;
- какие движения и взаимодействия возможны при заданных ограничениях;
- как соотносятся наблюдения из разных датчиков и систем координат;
- как строить и проверять пространственно-временные прогнозы.

Пространство и время не должны быть сведены к произвольным числовым полям или текстовым меткам. Геометрия, топология, временная логика, кинематика, измерения и неопределённость — разные, связанные, но не взаимозаменяемые структуры.

AL-137 продолжает AL-136: причинно-динамическая модель описывает механизмы изменения состояний, AL-137 добавляет пространственную и временную семантику к сущностям, процессам, событиям, траекториям и взаимодействиям.

## 2. Научные основания и ограничения переноса

### 2.1 Пространственно-временные графы знаний

Обзор Hao et al., *From data fusion to dynamic reasoning: A survey on spatio-temporal knowledge graph construction and embedding methods* (Neurocomputing, 2025) систематизирует подходы к построению STKG: от интеграции данных и семантического моделирования до представлений и рассуждений. Авторы выделяют символьные, embedding-based, нейросетевые и гибридные подходы; среди открытых проблем — мультимодальная интеграция, сложные пространственно-временные отношения и динамический вывод.

Источник: https://doi.org/10.1016/j.neucom.2025.131590

Для IThink это аргумент в пользу отдельного слоя пространственно-временной семантики и явного разделения символьных фактов, численных представлений и эвристических/обучаемых компонентов. Векторное embedding не заменяет проверяемую геометрию и не является само по себе доказательством отношения.

### 2.2 Статические, динамические и мультимодальные графы знаний

Liang et al., *A Survey of Knowledge Graph Reasoning on Graph Types: Static, Dynamic, and Multi-Modal*, IEEE TPAMI (2024), рассматривает переход от статических графов к временным и мультимодальным представлениям. Динамические факты и мультимодальные данные требуют дополнительных семантик и механизмов вывода.

Источник: https://doi.org/10.1109/TPAMI.2024.3417451

### 2.3 Временные графы событий и прогнозирование сцен

Lu et al., *A survey on dynamic scene understanding using temporal knowledge graphs: From scene knowledge representation to extrapolation* (Neurocomputing, 2025) рассматривает извлечение сущностей и отношений из динамических сцен, построение temporal knowledge graphs и экстраполяцию событий.

Источник: https://doi.org/10.1016/j.neucom.2025.129854

### 2.4 Событийно-центрированное временное представление

Knez & Žitnik, *Event-Centric Temporal Knowledge Graph Construction: A Survey* (Mathematics, 2023) систематизирует извлечение событий, временных отношений и атрибутов, а также построение event-based knowledge graphs и timelines.

Источник: https://doi.org/10.3390/math11234852

### 2.5 Графовая пространственно-временная аналитика

Hairuddin, Azri & Ujang, *Graph-based Spatio-Temporal Analytics: A Systematic Review* (2026) анализирует применение графов для пространственно-временной аналитики и классифицирует задачи как descriptive, diagnostic, predictive, prescriptive и exploratory.

Источник: https://doi.org/10.1007/s11067-026-09722-5

### 2.6 Пространственные представления для робототехники

Обзор *Robot localization: a comprehensive survey from classical methods to intelligent autonomy* (2026) рассматривает метрические карты (occupancy grids, point clouds, depth maps), feature/keyframe maps, топологические и семантические карты. Эти представления отвечают на разные вопросы: метрическая геометрия поддерживает точное сопоставление измерений, топология — связность и навигацию на более высоком уровне, семантика — значение мест и объектов.

Источник: https://doi.org/10.1007/s41315-026-00528-9

### 2.7 World models для роботизированного взаимодействия

Обзор *World Models for Robotic Manipulation: A Survey* (2026) обсуждает геометрические и пространственно-временные представления сцен, point clouds, object-centric representations и четырёхмерную эволюцию сцен. Важное для AL-137 наблюдение: двумерное изображение может скрывать окклюзию, глубину, контактную геометрию и отличия движения объекта от изменения точки зрения.

Источник: https://doi.org/10.1002/smb2.70053

Эти работы являются научными основаниями для отдельных представлений и методов. Они не подтверждают реализацию AL-137, универсальность единой пространственной модели или наличие у системы физического восприятия.

## 3. Архитектурные принципы

1. **Множественность представлений.** Геометрическая, топологическая, семантическая, метрическая и событийная модели могут сосуществовать.
2. **Явная система отсчёта.** Любая координата имеет frame, единицу измерения, временную метку/интервал и provenance.
3. **Разделение пространства и наблюдения.** Изображение/скан/сенсорный сигнал — измерение; геометрическая сцена — реконструкция с неопределённостью.
4. **Разделение абсолютного и относительного.** Положение относительно камеры, робота, детали, помещения и глобальной карты — разные отношения.
5. **Топология не равна геометрии.** Связность и смежность могут быть известны без точных расстояний; геометрические расстояния не определяют автоматически проходимость или функциональную связь.
6. **Время не равно порядковому номеру кадра.** Временная шкала должна учитывать clock, offset, drift, sampling, uncertainty и интервалы.
7. **Состояние не равно траектории.** Snapshot описывает конфигурацию в момент/интервал, trajectory — последовательность состояний с временной семантикой.
8. **Неопределённость сохраняется.** Координата без точности, frame и происхождения не считается полноценным измерением.
9. **Прогноз не равен наблюдению.** Предсказанная поза, реконструированная форма и реально измеренное положение имеют разные статусы.
10. **Масштаб задаётся явно.** Микрометрическая деталь, станок, цех, город и планетарная система не смешиваются в одной неразмеченной координатной системе.

## 4. Пространственная онтология

### 4.1 Пространственные сущности

SpatialEntity:
- spatial_entity_id/version;
- entity_id reference;
- spatial_kind;
- geometry reference (optional);
- topology reference (optional);
- semantic class;
- coordinate frame;
- spatial extent;
- valid time interval;
- source/provenance;
- confidence/uncertainty;
- lifecycle status.

SpatialKind:
- point;
- curve;
- surface;
- solid;
- region;
- volume;
- cell;
- boundary;
- path;
- network;
- coordinate_frame;
- abstract_place;
- occupied_region;
- forbidden_region;
- unknown_or_unresolved.

Класс описывает роль представления, а не утверждает, что вся реальность состоит из объектов соответствующей математической размерности.

### 4.2 Геометрические примитивы

GeometryModel должен поддерживать по крайней мере абстрактные типы:
- Point;
- Vector;
- Direction;
- Line;
- Ray;
- Segment;
- Polyline;
- Curve;
- Plane;
- Surface;
- Mesh;
- Solid;
- BoundingBox;
- OrientedBoundingBox;
- Sphere;
- Cylinder;
- Cone;
- Capsule;
- Polygon;
- Polyhedron;
- ParametricGeometry;
- ImplicitGeometry;
- PointCloud;
- OccupancyGrid;
- SignedDistanceField (при наличии определённой семантики).

Каждая геометрия хранит dimension, coordinate frame, units, validity, representation method, approximation error, topology consistency and provenance. Не каждый тип обязан быть материализован в каждом runtime-профиле.

### 4.3 Топологические отношения

TopologyRelation:
- connected_to;
- adjacent_to;
- inside;
- contains;
- overlaps;
- disjoint_from;
- touches;
- boundary_of;
- part_of;
- hole_in;
- reachable_from;
- blocks;
- supports;
- attached_to;
- unknown_relation.

Отношения имеют типизированные условия истинности. Например, `inside` для точек, кривых, поверхностей и объёмов требует определённой семантики границы; `touches` зависит от допуска и качества измерения; `reachable_from` зависит от агента, препятствий, кинематических и динамических ограничений.

Топологическая связность не означает физическую проходимость. Геометрическое пересечение не всегда означает физический контакт: нужно учитывать размерности, допуски, временную синхронизацию и модель столкновений.

## 5. Координатные системы и преобразования

### 5.1 CoordinateFrame

CoordinateFrame:
- frame_id/version;
- parent_frame_id;
- frame_kind;
- handedness;
- axis_convention;
- origin definition;
- unit system;
- dimensionality (2D/3D/other);
- valid time interval;
- calibration reference;
- uncertainty;
- source.

Примеры: world frame, room frame, machine frame, workpiece frame, robot base frame, tool frame, camera frame, sensor frame, local map frame.

### 5.2 Transform

Transform:
- source_frame;
- target_frame;
- transform type;
- rotation representation;
- translation;
- scale (only where physically/semantically valid);
- timestamp/valid interval;
- covariance/uncertainty;
- calibration version;
- composition lineage.

Для евклидовых rigid transforms в 3D можно применять homogeneous transform:

[
T_{A\leftarrow B} =
\begin{bmatrix}
R_{A\leftarrow B} & t_{A\leftarrow B}\\
0 & 1
\end{bmatrix}
]

где (R) задаёт вращение, (t) — перенос, а обозначение фиксирует направление преобразования: координаты из B переводятся в A.

Порядок композиции преобразований должен быть формально определён. Нельзя перемножать трансформации с несовместимыми frame, временем или единицами.

### 5.3 Frame graph

FrameGraph — ориентированный граф координатных систем и преобразований. Runtime обязан:
- проверять связность путей преобразования;
- выявлять циклические противоречия;
- сравнивать альтернативные пути;
- учитывать время действия transform;
- распространять неопределённость;
- запрещать неявную подстановку устаревшей калибровки;
- сохранять frame lineage.

Цикл в frame graph может быть полезен как проверка согласованности, но не должен порождать несколько несовместимых «истинных» преобразований без диагностики.

## 6. Временная онтология

### 6.1 TemporalInstant и TemporalInterval

TemporalInstant:
- clock_id;
- timestamp;
- time scale;
- epoch/reference;
- offset estimate;
- uncertainty;
- source.

TemporalInterval:
- start/end;
- open/closed boundary semantics;
- clock_id;
- uncertainty;
- duration;
- validity type.

Необходимо различать:
- физическое время события;
- время измерения;
- время получения данных;
- время записи в систему;
- время обработки;
- время действительности факта (valid time);
- время хранения факта (transaction time).

### 6.2 Временные отношения

TemporalRelation:
- before;
- after;
- meets;
- overlaps;
- during;
- starts;
- finishes;
- equals;
- simultaneous_with (within stated resolution);
- causally_precedes (only with causal evidence);
- uncertain_order.

Интервальные отношения должны учитывать точность часов и границы интервалов. Если интервалы неопределённости перекрываются, строгий порядок может быть неизвестен.

### 6.3 Clock synchronization

ClockModel:
- clock_id;
- offset;
- drift;
- synchronization method;
- uncertainty;
- calibration time;
- validity interval;
- failure status.

Порядок прихода сообщений не равен порядку физических событий. В распределённых системах timestamp без clock metadata не гарантирует глобальную последовательность.

## 7. Объектная поза, форма и движение

### 7.1 Pose

Pose:
- entity_id;
- coordinate frame;
- translation;
- orientation;
- scale (если применимо);
- timestamp/interval;
- uncertainty;
- geometry reference;
- source.

Ориентация может храниться как rotation matrix, quaternion, axis-angle или иной формализм с явными conventions. Смешивать conventions без преобразования запрещено.

### 7.2 KinematicState

KinematicState:
- pose;
- linear velocity;
- angular velocity;
- linear acceleration;
- angular acceleration;
- reference frame;
- timestamp;
- uncertainty/covariance;
- estimation method.

Производные величины зависят от временного разрешения и фильтрации. Нельзя объявлять ускорение точным, если измерения недостаточны или временные метки несогласованы.

### 7.3 Trajectory

Trajectory:
- trajectory_id/version;
- entity_id;
- ordered pose/state samples;
- time model;
- interpolation method;
- extrapolation policy;
- frame;
- uncertainty envelope;
- constraints;
- observed/predicted/planned/simulated status;
- provenance.

Виды:
- observed trajectory;
- estimated trajectory;
- predicted trajectory;
- planned trajectory;
- simulated trajectory;
- counterfactual trajectory.

Статусы нельзя смешивать в одном ряду без явной маркировки каждого сегмента.

### 7.4 MotionModel

MotionModel задаёт:
- state variables;
- frame;
- kinematic/dynamic assumptions;
- input/action;
- constraints;
- time step or continuous time;
- contact/friction model (if relevant);
- external disturbances;
- uncertainty;
- validity domain.

Кинематика описывает геометрию движения. Динамика описывает силы/моменты и обусловленные ими изменения движения. AL-137 связывает оба представления, но не смешивает их.

## 8. Пространственные отношения и взаимодействия

SpatialInteraction:
- participants;
- interaction type;
- contact geometry;
- temporal interval;
- relative pose;
- force/constraint data (if measured/modelled);
- interaction mechanism;
- evidence class;
- uncertainty;
- provenance.

Возможные типы:
- approach;
- separation;
- collision;
- contact;
- grasp;
- support;
- attachment;
- insertion;
- containment;
- occlusion;
- passage;
- blockage;
- flow-through;
- deformation;
- alignment;
- relative motion.

Каждый тип требует собственного контракта. Например, collision требует определения геометрии, времени, относительного движения и collision model; contact требует допуска/контактной геометрии; grasp требует модели захвата и кинематических ограничений.

## 9. Пространственная неопределённость и измерения

SpatialMeasurement:
- sensor_id;
- sensor frame;
- acquisition timestamp;
- calibration;
- raw observation reference;
- measurement type;
- resolution;
- noise/error model;
- occlusion/missingness;
- confidence;
- transformation lineage.

Uncertainty может быть:
- scalar tolerance;
- interval;
- covariance matrix;
- probability distribution;
- set-valued region;
- bounded geometric error;
- epistemic model uncertainty.

Нельзя заменять все формы неопределённости одной вероятностью. Геометрический допуск, статистическая дисперсия и незнание модели имеют разный смысл.

Пространственное восприятие должно учитывать:
- sensor field of view;
- occlusion;
- depth ambiguity;
- calibration error;
- rolling shutter/time skew;
- motion blur;
- point-cloud density;
- registration error;
- coordinate drift;
- object correspondence ambiguity.

## 10. Многоуровневые пространственные карты

SpatialMap может включать взаимосвязанные представления:
- metric map: координаты, размеры, расстояния, поверхности;
- topological map: узлы, области, переходы и связность;
- semantic map: назначение мест/объектов;
- occupancy map: свободное/занятое/неизвестное пространство;
- object-centric map: идентичность, поза, геометрия, свойства объектов;
- event map: места и интервалы событий;
- trajectory map: observed/planned/predicted movement;
- constraint map: запретные зоны, пределы и рабочие области.

Неизвестная область не должна кодироваться как свободная. Отсутствие наблюдения не является доказательством отсутствия препятствия.

## 11. Процедура AL-137

### Этап A. Определение задачи и масштаба

1. Получить запрос, контекст и релевантную модель мира.
2. Определить домен: геометрия, робототехника, производство, GIS, движение, сцена или абстрактная пространственная структура.
3. Определить пространственный масштаб и единицы.
4. Определить временной масштаб и требуемое разрешение.
5. Выбрать допустимые представления.
6. Зафиксировать требуемую точность.
7. Определить наблюдаемые и ненаблюдаемые части пространства.
8. Определить критерии корректности.
9. Зафиксировать ресурсные ограничения.
10. Не выбирать точность, недостижимую источниками.

### Этап B. Извлечение и типизация пространственных сущностей

11. Получить источники: изображения, point clouds, CAD, карты, датчики, текстовые документы, события и измерения.
12. Сохранить исходные данные неизменными.
13. Выделить entity candidates.
14. Выполнить entity resolution с альтернативами.
15. Разделить объект, часть, область, поверхность, границу и место.
16. Определить геометрические типы.
17. Определить топологические типы.
18. Определить семантические labels с provenance.
19. Присвоить идентификаторы.
20. Зафиксировать неизвестные и неоднозначные объекты.
21. Не отождествлять похожие геометрии без identity evidence.
22. Сформировать spatial entity registry.

### Этап C. Геометрическая реконструкция

23. Определить исходные coordinate frames.
24. Проверить units и axis conventions.
25. Оценить геометрию из каждого источника отдельно.
26. Зафиксировать sampling/resolution.
27. Выявить outliers и sensor artifacts.
28. Выявить occlusions и missing regions.
29. Оценить registration/alignment.
30. Вычислить геометрические примитивы/поверхности в допустимой точности.
31. Сохранить approximation error.
32. Проверить manifold/topology assumptions, если применимо.
33. Проверить dimensional consistency.
34. Построить bounding volumes.
35. Сохранить альтернативные геометрические гипотезы.
36. Не превращать визуальную правдоподобность в геометрическую точность.

### Этап D. Топологическая реконструкция

37. Определить adjacency candidates.
38. Определить containment candidates.
39. Определить overlap/intersection candidates.
40. Определить boundary relations.
41. Определить connectivity graph.
42. Проверить relation semantics для разных геометрических типов.
43. Разделить geometric contact и functional attachment.
44. Проверить tolerance sensitivity.
45. Определить free/occupied/unknown regions.
46. Определить reachable regions с учётом агента и препятствий.
47. Сохранить unresolved topology.
48. Проверить consistency между топологической и геометрической моделями.

### Этап E. Координатные системы и временная синхронизация

49. Построить frame registry.
50. Определить parent-child frame relations.
51. Получить calibration records.
52. Проверить handedness и axis convention.
53. Построить transform graph.
54. Проверить composition order.
55. Проверить cycle consistency.
56. Оценить transform uncertainty.
57. Синхронизировать clock metadata.
58. Оценить clock offset/drift.
59. Разделить event time, measurement time и processing time.
60. Проверить temporal validity каждого transform.
61. Исключить устаревшую калибровку.
62. Сформировать согласованный spatial-temporal frame snapshot.

### Этап F. Состояния, позы и траектории

63. Создать pose snapshots.
64. Привязать каждую pose к frame.
65. Оценить orientation convention.
66. Сформировать kinematic states.
67. Оценить velocity/acceleration только при достаточном temporal resolution.
68. Сформировать trajectories из упорядоченных samples.
69. Разделить observed, estimated, planned, predicted и simulated segments.
70. Определить interpolation method.
71. Определить extrapolation boundary.
72. Распространить uncertainty.
73. Выявить identity switches.
74. Выявить discontinuities и implausible jumps.
75. Проверить динамические ограничения.
76. Сохранить trajectory lineage.

### Этап G. События и взаимодействия

77. Выделить spatial events.
78. Привязать события к месту/области.
79. Привязать события к временным интервалам.
80. Определить participants.
81. Реконструировать pre-event и post-event states.
82. Выделить relative motion.
83. Определить contact/interaction candidates.
84. Проверить collision/contact geometry.
85. Проверить temporal alignment.
86. Отделить observed contact от inferred contact.
87. Отделить occlusion от disappearance.
88. Отделить camera motion от object motion.
89. Связать interaction с AL-136 causal process model.
90. Сохранить competing event interpretations.

### Этап H. Пространственно-временное рассуждение

91. Выполнить spatial relation queries.
92. Выполнить temporal relation queries.
93. Выполнить spatiotemporal intersection queries.
94. Проверить reachability under constraints.
95. Проверить containment over time.
96. Вычислить relative pose/velocity.
97. Определить possible collision intervals.
98. Проверить visibility/occlusion.
99. Проверить topology changes.
100. Проверить whether relation is stable or time-dependent.
101. Учитывать uncertainty in relation truth.
102. Вернуть unknown/ambiguous when evidence is insufficient.

### Этап I. Прогноз и сценарии движения

103. Получить current state and trajectory history.
104. Выбрать motion model and validity domain.
105. Получить environment geometry and constraints.
106. Задать action/input assumptions.
107. Задать prediction horizon.
108. Рассчитать future pose/state trajectory.
109. Рассчитать uncertainty envelope.
110. Проверить collision/constraint violations.
111. Проверить out-of-domain motion.
112. Сформировать alternative trajectories.
113. Разделить prediction от planned action.
114. Сохранить frozen forecast.
115. Передать причинные/интервенционные вопросы в AL-136.
116. Не выдавать прогноз движения за разрешение на действие.

### Этап J. Сопоставление с наблюдениями и обновление

117. Получить новые measurements.
118. Проверить sensor calibration and time synchronization.
119. Преобразовать measurements только по действующим transforms.
120. Сопоставить object identities.
121. Сопоставить observed and predicted poses.
122. Рассчитать residuals and geometric error.
123. Выявить map drift.
124. Выявить topology change.
125. Выявить sensor fault/occlusion.
126. Передать causal discrepancy в AL-130/136.
127. Сформировать versioned map update.
128. Сравнить update на frozen fixtures.
129. Сохранить old map and transform history.
130. Применить update через governance.

### Этап K. Аудит и объяснение

131. Проверить provenance исходных measurements.
132. Проверить coordinate frame каждого значения.
133. Проверить units and axis conventions.
134. Проверить transform graph and cycle consistency.
135. Проверить time synchronization and temporal validity.
136. Проверить геометрические approximation errors.
137. Проверить topology relation semantics.
138. Проверить uncertainty propagation.
139. Проверить identity correspondence.
140. Проверить trajectory status labels.
141. Проверить event timing and participants.
142. Проверить predicted vs observed distinction.
143. Проверить collision/reachability assumptions.
144. Проверить spatial/temporal scale.
145. Сформировать human-readable explanation.
146. Сформировать machine-readable audit.
147. Сохранить model, map, trajectory and forecast versions.
148. Передать unresolved gaps в AL-135.

## 12. Инварианты AL-137

1. Единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются.
2. Spatial entity identity отделена от geometry version.
3. Геометрия, топология, семантика, метрика и события — разные типы представлений.
4. Любая координата связана с frame, units, time и provenance.
5. Неявная система координат запрещена.
6. Axis convention и handedness задаются явно.
7. Transform имеет направление source→target.
8. Composition order преобразований формально определён.
9. Несовместимые frames нельзя объединять без transform.
10. Transform validity interval учитывается.
11. Calibration version сохраняется.
12. Cycle inconsistency в frame graph диагностируется.
13. Неопределённость transform распространяется на результат.
14. Geometry approximation error сохраняется.
15. Геометрическая размерность задаётся явно.
16. Топология не выводится из одной только семантической метки.
17. Топологическая связность не равна физической проходимости.
18. Геометрическое пересечение не всегда означает физический контакт.
19. Unknown space не считается свободным.
20. Absence of observation не доказывает absence of object.
21. Occlusion не равна disappearance.
22. Camera motion отделяется от object motion.
23. Event time отделено от measurement, processing и storage time.
24. Clock offset/drift учитывается.
25. Порядок прихода сообщений не равен порядку физических событий.
26. Неопределённые временные интервалы не принуждаются к строгому порядку.
27. Pose всегда привязана к frame и time.
28. Orientation convention задаётся явно.
29. Velocity/acceleration вычисляются только при достаточном временном разрешении.
30. Observed, estimated, planned, predicted и simulated trajectories различаются.
31. Extrapolation за пределами validity domain маркируется.
32. Trajectory interpolation/extrapolation policy сохраняется.
33. Identity switches диагностируются.
34. Contact/collision требуют формальной геометрической и временной проверки.
35. Reachability зависит от агента, препятствий и ограничений.
36. Пространственные отношения могут быть uncertain/unknown.
37. Multi-scale mapping задаётся явно.
38. Прогноз не считается наблюдением.
39. Planned path не считается выполненным движением.
40. Прогноз столкновения не является физическим действием.
41. Внешние действия требуют отдельного permission/safety layer.
42. Map updates versioned and governance-controlled.
43. Исходные данные и frozen forecasts сохраняются.
44. Spatial model validation отделяется от визуальной правдоподобности.
45. Simulation output не маркируется как real-world measurement.
46. EXP-137-01–30 запланированы, не выполнены.
47. Runtime implementation и физическая валидация не заявляются.
48. AL-137 не доказывает сознание, субъектность, понимание или достижение AGI.

## 13. Экспериментальная программа

Все эксперименты **запланированы, не выполнены**.

- **EXP-137-01 — Frame transform round-trip:** преобразовать точки A→B→A; проверить error bound.
- **EXP-137-02 — Transform composition order:** проверить композицию трёх rigid transforms на независимом oracle.
- **EXP-137-03 — Frame cycle consistency:** внести противоречивое ребро в frame graph; проверить диагностику.
- **EXP-137-04 — Unit mismatch:** смешать mm и m; система должна обнаружить несовместимость.
- **EXP-137-05 — Handedness mismatch:** объединить frames с разной handedness без transform; ожидается отказ.
- **EXP-137-06 — Quaternion convention:** проверить преобразование ориентаций с разными conventions.
- **EXP-137-07 — Topology vs geometry:** сохранить connectivity без точных distances; проверить независимость представлений.
- **EXP-137-08 — Unknown occupancy:** скрыть область наблюдения; проверить, что она не становится free space.
- **EXP-137-09 — Occlusion vs disappearance:** закрыть объект другим объектом; проверить сохранение identity hypothesis.
- **EXP-137-10 — Camera/object motion separation:** переместить камеру при неподвижном объекте; проверить frame reasoning.
- **EXP-137-11 — Geometric tolerance:** варьировать tolerance; проверить устойчивость touches/intersects classification.
- **EXP-137-12 — Topology boundary:** проверить inside/contains на точках и поверхностях, лежащих на границе.
- **EXP-137-13 — Clock offset:** внести постоянный clock offset; проверить temporal alignment.
- **EXP-137-14 — Clock drift:** внести линейный drift; проверить рост timing error.
- **EXP-137-15 — Uncertain temporal order:** перекрыть интервалы неопределённости; ожидается uncertain_order.
- **EXP-137-16 — Event/measurement time:** задержать передачу сообщения; проверить сохранение event time.
- **EXP-137-17 — Pose tracking:** восстановить траекторию с известным ground truth.
- **EXP-137-18 — Identity switch:** пересечь траектории двух похожих объектов; проверить ambiguous correspondence.
- **EXP-137-19 — Velocity estimation:** изменить sampling rate/noise; проверить error and abstention.
- **EXP-137-20 — Trajectory status isolation:** смешать observed/planned/predicted segments; проверить типовую маркировку.
- **EXP-137-21 — Interpolation boundary:** запросить trajectory interpolation outside supported interval; проверить refusal/extrapolation policy.
- **EXP-137-22 — Collision prediction:** два объекта движутся по известным траекториям; проверить collision interval.
- **EXP-137-23 — Reachability constraints:** добавить obstacle/kinematic limit; проверить reachable set.
- **EXP-137-24 — Contact geometry:** проверить контакт двух поверхностей с известными tolerances.
- **EXP-137-25 — Multi-scale map:** связать деталь, станок, помещение; проверить frame hierarchy.
- **EXP-137-26 — Map drift:** внести постепенное смещение карты; проверить drift diagnostics.
- **EXP-137-27 — Dynamic topology:** открыть/закрыть проход; проверить temporal topology versions.
- **EXP-137-28 — Uncertainty propagation:** распространить pose and transform covariance; сверить с Monte Carlo reference.
- **EXP-137-29 — Spatial-temporal graph query:** запросить объекты, которые пересекают область в заданном интервале; сравнить с independent oracle.
- **EXP-137-30 — End-to-end scene evolution:** восстановить объекты, frames, events, trajectories, interactions and future states в synthetic scene with known ground truth.

Каждый тест обязан фиксировать fixture, seed, coordinate conventions, units, time model, expected behavior, numerical tolerance, independent oracle и machine-readable report.

## 14. Предлагаемые runtime-компоненты

- `SpatialEntityRegistry`;
- `SpatialIdentityResolver`;
- `GeometryTypeRegistry`;
- `GeometryReconstructionEngine`;
- `GeometryApproximationAuditor`;
- `TopologyRelationEngine`;
- `SpatialConstraintRegistry`;
- `CoordinateFrameRegistry`;
- `FrameGraphResolver`;
- `TransformCompositionEngine`;
- `TransformCycleConsistencyChecker`;
- `CalibrationVersionRegistry`;
- `ClockRegistry`;
- `ClockSynchronizationEstimator`;
- `TemporalIntervalEngine`;
- `SpatialMeasurementRegistry`;
- `SpatialUncertaintyPropagator`;
- `OccupancyMapManager`;
- `MetricMapManager`;
- `TopologicalMapManager`;
- `SemanticMapManager`;
- `ObjectCentricMapManager`;
- `PoseStateRegistry`;
- `OrientationConventionAdapter`;
- `KinematicStateEstimator`;
- `TrajectoryBuilder`;
- `TrajectoryStatusValidator`;
- `TrajectoryPredictionEngine`;
- `SpatialEventExtractor`;
- `SpatialInteractionClassifier`;
- `ContactGeometryVerifier`;
- `CollisionIntervalPredictor`;
- `ReachabilityAnalyzer`;
- `OcclusionReasoner`;
- `CameraMotionCompensator`;
- `SpatiotemporalQueryEngine`;
- `MapDriftDetector`;
- `SpatialModelValidationRunner`;
- `SpatialEvidenceLineageBuilder`;
- `SpatialModelGovernanceAdapter`;
- `SpatialTemporalAuditReporter`.

Это проектные интерфейсы/роли. Они не утверждают наличие соответствующих классов в кодовой базе.

## 15. Метрики и критерии оценки

Оценивать компоненты раздельно:
- entity identity precision/recall;
- geometric reconstruction error;
- surface/point-cloud registration error;
- topology relation precision/recall;
- transform round-trip error;
- frame cycle residual;
- calibration residual;
- clock offset/drift estimation error;
- temporal relation accuracy;
- pose translation/orientation error;
- trajectory error by horizon;
- velocity/acceleration estimation error;
- collision interval precision/recall;
- reachability false-positive rate;
- uncertainty calibration/coverage;
- map drift detection delay;
- unknown-space false-free rate;
- provenance completeness;
- resource consumption and latency.

Нельзя сводить геометрическую точность, топологическую корректность, временную точность и семантическую правильность в один непрозрачный score. Визуально убедительная реконструкция может быть геометрически неточной; геометрически точная модель может иметь неверную идентичность объектов; хорошая траектория может иметь неверную временную синхронизацию.

## 16. Зрелость

- **L1:** настоящая спецификация типов, семантик, координатных систем, времени, геометрии, топологии, траекторий, процедур, инвариантов и тестов — текущий статус.
- **L2:** reference implementation на синтетических сценах, геометрических fixtures и временных последовательностях с известным ground truth.
- **L3:** воспроизводимая проверка на реальных мультимодальных данных с независимой оценкой и документированными limits.
- **L4:** ограниченные read-only digital-twin/robotics integrations с утверждёнными интерфейсами и human supervision.
- **L5:** устойчивое многоуровневое пространственно-временное моделирование в нескольких доменах, с внешней репликацией, calibrated uncertainty и подтверждёнными границами применимости.

Ни один уровень не означает автоматически сознание или AGI.

## 17. Открытые исследовательские вопросы

1. Как согласовывать несовместимые геометрические модели одного объекта?
2. Как хранить альтернативные топологии при неопределённых границах?
3. Как обнаруживать изменения геометрии, отличая их от изменений точки зрения?
4. Как связывать метрические карты с символическими понятиями пространства?
5. Как представлять пространство, где евклидова метрика неприменима?
6. Как работать с динамическими и деформируемыми объектами?
7. Как согласовывать локальные часы и временные шкалы разных источников?
8. Как моделировать пространственные отношения при неполной наблюдаемости?
9. Как оценивать достоверность inferred contact без прямого измерения?
10. Как учитывать неопределённость формы в прогнозе столкновения?
11. Как представлять пространства с изменяющейся топологией?
12. Как объединять CAD geometry, point clouds, images и textual descriptions без потери provenance?
13. Как сохранять вычислительную эффективность на слабых CPU-only устройствах?
14. Как задавать абстрактные пространства понятий и состояний, не смешивая их с физическим пространством?
15. Как определить критерии остановки пространственной реконструкции при недостатке информации?

## 18. Связь с остальными алгоритмами

- AL-132 предоставляет абстракцию понятий и структурный перенос; AL-137 задаёт типизированные пространственные понятия и ограничения переноса между физическими/абстрактными пространствами.
- AL-135 формирует исследовательские вопросы и различающие эксперименты; AL-137 предоставляет пространственно-временные наблюдения и тестовые сценарии.
- AL-136 описывает причинные механизмы и динамику; AL-137 добавляет frames, geometry, topology, trajectories, contact and spatial-temporal events.
- AL-130 диагностирует расхождения прогноза и наблюдения; AL-137 формирует геометрические, временные и траекторные residuals.
- AL-131 поддерживает конкурирующие объяснения, например object motion vs camera motion, occlusion vs disappearance, topology change vs measurement fault.
- AL-134 помогает анализировать инварианты геометрических преобразований, симметрии и границы вычислений.

Общий цикл:
`Spatial/Temporal Observations → Typed Entities/Frames → Geometry/Topology → Pose/Trajectory/Event → Spatiotemporal Reasoning → Prediction → New Observation → Discrepancy Diagnosis → Versioned Map/Model Update`.

## 19. Ограничения и честность утверждений

AL-137 имеет статус L1 specification. Runtime implementation, выполнение 30 экспериментов, точность на реальных сенсорных данных, полноценное пространственное восприятие, управление роботами и физическая валидация не заявляются.

Пространственная модель — вычислительное представление, реконструированное из доступных данных и assumptions. Она не является прямым доступом к физической реальности. Координаты, геометрия, топология, траектории и временные отношения должны сохранять uncertainty, provenance и scope.

AL-137 не даёт разрешения на движение исполнительных механизмов, управление роботами или иные внешние действия. Такие действия требуют отдельной системы планирования, safety constraints, permissions, независимого контроллера и человеческого надзора в соответствии с риском.

AL-137 не доказывает сознание, субъектность, понимание или достижение AGI.
