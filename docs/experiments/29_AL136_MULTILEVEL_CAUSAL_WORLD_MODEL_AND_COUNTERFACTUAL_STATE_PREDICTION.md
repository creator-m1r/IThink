# AL-136 — Многоуровневая причинно-следственная модель мира и предсказательное моделирование состояний

**Идентификатор:** AL-136  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — процедурная спецификация; реализация и эксперименты не заявлены.  
**Связи:** AL-07, AL-11, AL-22, AL-23, AL-37, AL-40, AL-57–58, AL-67–76, AL-81–86, AL-108, AL-115–116, AL-123, AL-129–135.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Назначение:** определить архитектуру общего причинно-динамического представления, связывающего объекты, состояния, процессы, события, условия, действия, наблюдения, механизмы изменения и контрфактические сценарии. Система должна строить проверяемые модели переходов состояния, оценивать неопределённость, предсказывать последствия в пределах модели и сравнивать прогноз с наблюдениями.

## 1. Основная идея и границы

Описательная база знаний хранит утверждения о мире. Причинно-динамическая модель дополнительно представляет:
- какие сущности существуют в выбранной модели;
- какие состояния и свойства они имеют;
- какие процессы и события изменяют эти состояния;
- какие условия включают, подавляют или модифицируют процессы;
- какие переменные влияют друг на друга;
- какие воздействия являются внешними, управляемыми или неизвестными;
- как изменения распространяются во времени и между уровнями системы;
- какие последствия предсказываются при заданных начальных условиях;
- что изменилось бы при альтернативном вмешательстве или событии.

**Ключевое различие:** временное предшествование, статистическая зависимость, предсказательная полезность и причинная связь — разные отношения. Корреляция и временной порядок сами по себе не доказывают причинность.

AL-136 не предполагает, что одна универсальная модель может описать все аспекты реальности. Вместо этого система хранит множество совместимых или конкурирующих моделей с явными границами применимости, переменными, допущениями, механизмами, источниками и уровнями доказательности.

AL-136 не является физическим контроллером и не получает автоматического права воздействовать на реальный мир. Предсказание не является разрешением на действие.

## 2. Научные основания

### 2.1 Structural Causal Models и уровни причинного вывода

Структурные причинные модели (SCM) описывают переменные и механизмы, задающие их значения, а также граф причинных зависимостей. Вмешательство формализуется отличным от наблюдения способом: оно меняет механизм/уравнение для выбранной переменной, а не просто условливает наблюдение на её значении. Контрфактический вопрос требует заданного сценария, фактического контекста и структурной модели, связывающей возможные состояния.

Для IThink это основание отделить:
- наблюдение (P(Y\mid X));
- интервенционный эффект (P(Y\mid do(X=x)));
- индивидуальный/контекстный контрфактический вопрос;
- модельные предположения и доказательства идентифицируемости.

Источник: Judea Pearl, *The Seven Tools of Causal Inference, with Reflections on Machine Learning*, Communications of the ACM (2019): https://cacm.acm.org/research/the-seven-tools-of-causal-inference-with-reflections-on-machine-learning/

### 2.2 Обзор causal discovery

Обзор Martin Huber, *An introduction to causal discovery* (2024), разбирает d-separation, causal faithfulness, Markov equivalence, причинные графы и критерии back-door/front-door. Существенный вывод для проектирования: данные часто не определяют единственный причинный граф; результат зависит от assumptions и доступных вмешательств.

Источник: https://link.springer.com/article/10.1186/s41937-024-00131-4

### 2.3 Нестационарные временные ряды

Исследование Sadeghi, Gopal и Fesanghary, *Causal discovery from nonstationary time series* (опубликовано online в 2024, выпуск 2025), подчёркивает трудности причинного открытия при лаговых зависимостях, нестационарности, нелинейности и отсутствии ground truth в реальных приложениях. Проверка assumptions метода является частью результата, а не формальностью.

Источник: https://link.springer.com/article/10.1007/s41060-024-00679-7

### 2.4 Наблюдательные и интервенционные временные данные

CAnDOIT исследует построение причинных моделей по наблюдательным и интервенционным временным рядам, в том числе в контексте роботизированных манипуляций. Работа подчёркивает ценность intervention data для различения структур, которые трудно идентифицировать только по наблюдениям.

Источник: https://advanced.onlinelibrary.wiley.com/doi/10.1002/aisy.202400181  
Код: https://github.com/lcastri/causalflow

### 2.5 Контрфактические модели на графах

Обзор *Counterfactual Learning on Graphs: A Survey* (2025) рассматривает контрфактическое обучение для графовых данных. Для AL-136 важно учитывать взаимодействия между множеством связанных единиц, а не рассматривать каждую переменную изолированно.

Источник: https://link.springer.com/article/10.1007/s11633-024-1519-z

### 2.6 Динамические модели и цифровые двойники

Обзор reduced-order modeling для инженерных цифровых двойников (2026) подчёркивает необходимость эффективных динамических моделей, синхронизации с данными, оценки состояния, устойчивости, сохранения структуры и пригодности модели к конкретной задаче. Это важно для многоуровневой архитектуры: модель может быть физически детальной, редуцированной или гибридной, но её область валидности должна быть указана.

Источник: https://link.springer.com/article/10.1007/s00158-026-04310-0

Эти источники обосновывают отдельные методы и ограничения. Они не подтверждают реализацию AL-136 и не дают основания утверждать, что причинная модель, построенная только по данным, автоматически истинна.

## 3. Архитектурное положение

AL-136 является общим механизмом единой Cognitive Identity IThink. Подсистемы обнаружения причин, симуляции, временного прогнозирования, контрфактического анализа и проверки — специализированные компетенции единого runtime с общей памятью и lineage.

Связи с предыдущими алгоритмами:
- AL-130 диагностирует структурированные расхождения между прогнозом и наблюдением;
- AL-131 создаёт конкурирующие гипотезы и ищет их опровержения;
- AL-132 формирует понятия и проверяет структурный перенос;
- AL-133 обнаруживает семейства алгоритмов и повторяющиеся вычислительные структуры;
- AL-134 выявляет вычислительные законы, преобразования и границы;
- AL-135 выбирает исследовательские вопросы и различающие эксперименты;
- AL-123 и связанные причинные процедуры предоставляют причинные графы, intervention semantics и ограничения идентификации;
- AL-136 объединяет их в версионируемую модель состояний, процессов и переходов.

## 4. Многоуровневое представление мира

### 4.1 Уровень сущностей и идентичности

Entity:
- entity_id/version;
- entity_type;
- identity_scope;
- parent/child relations;
- composition relations;
- temporal validity;
- spatial frame (optional);
- provenance;
- confidence;
- lifecycle state.

Идентичность сущности не должна автоматически отождествляться с неизменностью её свойств. Один объект может сохранять идентичность при изменении состояния, а два похожих наблюдения могут относиться к разным объектам.

### 4.2 Уровень состояния

StateSnapshot:
- state_id;
- entity_id;
- timestamp/time interval;
- state variables;
- units/types;
- observed/estimated/latent status;
- uncertainty representation;
- initial/boundary conditions;
- source and sensor provenance;
- model version;
- validity interval.

StateVariable:
- variable_id;
- semantic meaning;
- domain/type;
- unit/dimension;
- range/constraints;
- observability;
- controllability;
- measurement model;
- uncertainty;
- update rule reference.

Наблюдаемое значение, оценка скрытого состояния и модельное предсказание — разные значения с разными provenance.

### 4.3 Уровень процессов и механизмов

ProcessModel:
- process_id/version;
- participants;
- preconditions;
- enabling/inhibiting conditions;
- inputs/outputs;
- transition mechanism;
- temporal scale;
- spatial scale;
- conservation/constraint laws;
- stochastic/deterministic status;
- resource/energy/material flows;
- termination/steady-state conditions;
- scope and evidence.

Процесс описывает изменение во времени. Механизм должен указывать, какие компоненты взаимодействуют и как изменение одного состояния приводит к другому. Простая дуга на графе не заменяет механизм, если вопрос требует механистического объяснения.

### 4.4 Уровень событий

EventRecord:
- event_id;
- event_type;
- affected entities;
- event time/interval;
- pre-event state;
- post-event state;
- trigger/initiator;
- context;
- observed/inferred/simulated status;
- uncertainty;
- source;
- causal attribution status.

Событие — ограниченное во времени изменение или факт, имеющий значение для модели. Событие может быть наблюдаемым, выведенным или смоделированным; происхождение обязательно сохраняется.

### 4.5 Уровень причинных зависимостей

CausalRelation:
- cause_variable/process/event;
- effect_variable/process/event;
- direction;
- lag/time interval;
- mechanism reference;
- conditions;
- confounder set;
- mediator set;
- effect modifiers;
- evidence class;
- identification assumptions;
- confidence/uncertainty;
- validity domain;
- competing graph alternatives.

Типы:
- candidate_association;
- temporal_precedence;
- predictive_dependency;
- causal_hypothesis;
- intervention_supported;
- mechanism_supported;
- formally_identified_effect;
- refuted_within_scope;
- unresolved.

Нельзя автоматически повышать candidate_association до causal_hypothesis или intervention_supported.

### 4.6 Уровень ограничений и законов

Constraint:
- expression;
- variables;
- domain;
- unit consistency;
- hard/soft classification;
- source;
- validity range;
- proof/validation status;
- violation policy.

Ограничения включают логические условия, геометрические связи, сохранение массы/энергии/заряда при применимости, пределы исполнительных механизмов, временные ограничения, правила протокола и ресурсные пределы. Закон сохраняется только с указанием модели, масштаба и условий, где он действует.

### 4.7 Уровень наблюдения и измерения

ObservationModel:
- latent state;
- measured signal;
- sensor/instrument;
- calibration;
- sampling rate;
- delay;
- noise model;
- bias/drift;
- saturation;
- missingness;
- measurement transform;
- uncertainty;
- failure modes.

Модель наблюдения отделяется от модели динамики. Ошибка датчика не должна автоматически интерпретироваться как изменение физического состояния.

## 5. Модель динамики и перехода состояния

Общая форма дискретной динамики:

[
x_{t+1}=f(x_t,u_t,w_t;\theta)+\epsilon_t
]

[
y_t=h(x_t,v_t;\phi)+\eta_t
]

где:
- (x_t) — внутреннее/физическое состояние системы;
- (u_t) — управляемое воздействие;
- (w_t) — внешнее воздействие;
- (	heta) — параметры модели динамики;
- (epsilon_t) — процессная неопределённость;
- (y_t) — наблюдаемый сигнал;
- (h) — модель измерения;
- (v_t) — контекст измерения;
- (phi) — параметры измерительной модели;
- (eta_t) — шум/ошибка наблюдения.

Это шаблон, а не универсальная физическая формула. Для непрерывных, гибридных, событийных, стохастических и распределённых систем требуются соответствующие модели: дифференциальные уравнения, разностные уравнения, event-driven transitions, stochastic processes, Petri nets, hybrid automata или иные формализмы.

Каждая модель должна определить:
- тип времени: discrete, continuous, event-time, hybrid;
- тип состояния: finite, numeric, symbolic, spatial, relational, mixed;
- семантику воздействия;
- порядок обновления;
- задержки и асинхронность;
- ограничения;
- численный метод и устойчивость, если применимо;
- критерий завершения/сходимости;
- область валидности;
- модель неопределённости.

## 6. Причинные запросы и контрфактические сценарии

### 6.1 Три разных класса запроса

**Наблюдательный:** что обычно наблюдается при (X=x)?  
Формально: (P(Y\mid X=x)).

**Интервенционный:** что произойдёт, если механизм для (X) будет принудительно изменён на (x)?  
Формально: (P(Y\mid do(X=x))), если SCM и assumptions позволяют определить такой запрос.

**Контрфактический:** что произошло бы в альтернативном сценарии для заданного фактического контекста?  
Такой запрос требует контекста, структурной модели и процедуры abduction → action/intervention → prediction. Контрфактический ответ зависит от модели и assumptions; он не является наблюдением альтернативной реальности.

### 6.2 CounterfactualScenario

Поля:
- scenario_id/version;
- factual_context_id;
- baseline_model_id/version;
- intervention_set;
- variables_held_fixed;
- variables_allowed_to_change;
- exogenous_context policy;
- temporal horizon;
- predicted trajectory;
- uncertainty;
- comparison target;
- model assumptions;
- identification status;
- scope;
- audit trail.

Контрфактический сценарий должен явно фиксировать, что именно меняется и что остаётся неизменным. Неявное изменение нескольких условий делает интерпретацию неоднозначной.

### 6.3 Контрфактическая процедура

1. Выбрать фактический контекст и его наблюдения.
2. Проверить полноту и качество данных.
3. Выбрать SCM/dynamic model с соответствующим scope.
4. Выполнить abduction: оценить совместимые латентные/exogenous факторы.
5. Сохранить распределение неопределённости, не подменять его одной произвольной точкой.
6. Задать intervention/counterfactual condition.
7. Явно зафиксировать переменные, которые изменяются и удерживаются.
8. Рассчитать альтернативную траекторию.
9. Рассчитать baseline trajectory при исходных условиях.
10. Сопоставить trajectories и эффекты.
11. Проверить идентифицируемость и sensitivity to assumptions.
12. Сохранить результат как model-derived counterfactual, не как наблюдавшийся факт.

## 7. Многоуровневая причинность

Модель должна поддерживать уровни:
- component/part;
- object/organism/agent;
- process/subsystem;
- environment;
- population/system;
- organizational/ecological/large-scale context.

Связи между уровнями не предполагаются автоматически. Для каждого cross-level relation требуется mapping:
- micro-to-macro aggregation;
- macro-to-micro constraint/context;
- emergent variable definition;
- temporal scale conversion;
- spatial/structural mapping;
- aggregation error and uncertainty;
- evidence and validity domain.

Локальные причинные связи могут не определять глобальную динамику из-за feedback, collective effects, resource constraints, synchronization, nonlinear interactions и unobserved variables. Макропеременная не должна трактоваться как независимая причина без ясной операционализации и модели.

## 8. Обратная связь, циклы и временная структура

Обычный DAG не может содержать directed cycles. Но реальные динамические системы часто имеют обратные связи. Поэтому AL-136 должен различать:
- static causal DAG;
- time-unrolled DAG;
- dynamic Bayesian network;
- structural causal process;
- cyclic structural model with explicit semantics;
- feedback control loop;
- event/state transition network.

Для динамических циклов причинные связи индексируются временем/лагом либо задаются формальной семантикой одновременного уравнения. Нельзя скрывать цикл в статическом DAG или выдавать временную корреляцию за причинную обратную связь.

Система должна учитывать:
- delayed effects;
- hysteresis;
- state-dependent transitions;
- regime changes;
- feedback gain;
- saturation;
- oscillation;
- stability/instability;
- path dependence;
- irreversible transitions.

## 9. Предсказательное моделирование

### 9.1 Прогноз

ForecastRecord:
- forecast_id;
- model_id/version;
- initial_state snapshot;
- input/action sequence;
- exogenous assumptions;
- horizon;
- predicted state trajectory;
- predicted observables;
- uncertainty intervals/distributions;
- constraints;
- numerical solver/version;
- runtime/resource budget;
- calibration status;
- validity domain.

Прогноз всегда привязан к начальным условиям, горизонту, модели и предположениям. Неограниченная экстраполяция за пределы данных/механизмов запрещена.

### 9.2 Оценка состояния

StateEstimator:
- combines observations and dynamics;
- distinguishes observed from latent values;
- tracks uncertainty and covariance/dependence;
- detects sensor faults and drift;
- records update latency;
- reports observability limitations;
- preserves prior and posterior state estimates.

Система должна различать model state и actual world state. Оценка состояния является выводом на основании данных и модели, а не прямым доступом к скрытому состоянию мира.

### 9.3 Сопоставление прогноза и реальности

После получения новых наблюдений:
1. сопоставить время и объект;
2. проверить качество измерения;
3. оценить observation-model error;
4. сопоставить forecast distribution и observation;
5. вычислить residuals и диагностические показатели;
6. проверить drift и regime shift;
7. классифицировать расхождение через AL-130;
8. сохранить failure case;
9. определить, требуется ли обновить state, parameters, observation model или causal structure;
10. не обновлять модель до сохранения исходного прогноза и независимой диагностики.

## 10. Идентификация и сила причинного утверждения

Каждое причинное утверждение должно указывать, каким способом оно поддержано:
- randomized intervention;
- controlled intervention;
- natural experiment/quasi-experiment;
- observational identification under explicit assumptions;
- temporal causal discovery;
- mechanistic derivation;
- simulation-only result;
- expert-proposed hypothesis;
- analogy-based candidate.

Для наблюдательных данных необходимо явно рассмотреть:
- unobserved confounding;
- selection bias;
- collider bias;
- measurement error;
- reverse causality;
- simultaneity;
- nonstationarity;
- positivity/overlap;
- consistency/intervention definition;
- sample selection;
- model misspecification.

Если причинный эффект не идентифицируется из имеющихся данных и assumptions, система должна вернуть not_identified или partially_identified, а не выбрать наиболее правдоподобный граф и назвать его фактом.

Markov equivalence и observational equivalence должны сохраняться: несколько графов могут одинаково объяснять наблюдательные данные, но давать разные интервенционные прогнозы.

## 11. Процедура AL-136

### Этап A. Сбор и типизация сущностей

1. Получить версионируемый snapshot knowledge/evidence graph.
2. Выбрать область и масштаб моделирования.
3. Выделить entities, processes, events, states, variables, constraints и observations.
4. Разделить физические, социальные, программные, абстрактные и модельные сущности.
5. Установить identity scope и правила entity resolution.
6. Выделить временные и пространственные координаты.
7. Определить единицы измерения и типы переменных.
8. Разделить наблюдаемые, латентные, управляемые и внешние переменные.
9. Связать измерения с sensor/observation models.
10. Проверить provenance и source reliability.
11. Сохранить неизвестные и неоднозначные атрибуты.
12. Не заполнять пропуски вымышленными значениями.

### Этап B. Реконструкция состояний и процессов

13. Построить StateSnapshot для временных точек/интервалов.
14. Связать события с pre-state и post-state.
15. Определить процессы, способные объяснять переходы.
16. Выделить inputs, outputs, preconditions и constraints.
17. Определить временные масштабы и задержки.
18. Определить пространственные/структурные границы.
19. Найти повторяющиеся переходы.
20. Отделить единичные события от устойчивых режимов.
21. Выделить процессы с обратной связью.
22. Выявить hysteresis и path dependence.
23. Проверить возможные regime changes.
24. Сохранить альтернативные реконструкции при неоднозначности.

### Этап C. Формирование причинных кандидатов

25. Сформировать candidate relations из временных, статистических, экспериментальных и механистических данных.
26. Разметить каждый relation по evidence class.
27. Проверить temporal precedence отдельно от causality.
28. Выявить потенциальные confounders.
29. Выявить mediators и effect modifiers.
30. Проверить reverse causality.
31. Проверить selection/collider bias.
32. Проверить common causes и latent variables.
33. Построить несколько допустимых causal graph candidates.
34. Определить Markov-equivalent/observationally equivalent structures.
35. Сохранить assumptions и запрещённые выводы.
36. Проверить совместимость графа с механизмами и временной структурой.
37. Передать конкурирующие графы в AL-131 для фальсификации.
38. Не выбирать единственный граф при недостаточной идентификации.

### Этап D. Динамическая модель

39. Выбрать representation: difference equations, differential equations, state-space, event-driven, hybrid automata, dynamic Bayesian network или иной формализм.
40. Обосновать выбор представления.
41. Определить state vector и exogenous inputs.
42. Определить control inputs отдельно от external disturbances.
43. Определить transition function/mechanism.
44. Определить observation function.
45. Определить process noise и measurement noise отдельно.
46. Задать units, dimensions и domain constraints.
47. Задать initial/boundary conditions.
48. Задать delays и asynchronous updates.
49. Задать feedback semantics.
50. Задать conservation/invariant constraints, если применимо.
51. Проверить dimensional consistency.
52. Проверить structural identifiability/observability, где возможно.
53. Сохранить parameter uncertainty и model-form discrepancy.
54. Определить solver и numerical error budget.
55. Определить stability/termination conditions.
56. Сформировать versioned model artifact.

### Этап E. Многоуровневое связывание

57. Определить micro-level components и local processes.
58. Определить macro-level variables и aggregate states.
59. Задать aggregation mapping и units.
60. Задать top-down constraints/context.
61. Определить cross-level causal hypotheses.
62. Проверить whether macro variables are emergent summaries or manipulable causes.
63. Оценить aggregation error.
64. Проверить scale mismatch.
65. Проверить feedback across levels.
66. Проверить whether local independence assumptions are justified.
67. Сохранить alternative multilevel structures.
68. Не переносить причинные связи между уровнями без доказательства.

### Этап F. Оценка состояния и прогноз

69. Получить initial state and observation history.
70. Проверить calibration and observation quality.
71. Выполнить state estimation.
72. Разделить point estimate и posterior/distribution.
73. Проверить observability and missing state dimensions.
74. Задать forecast horizon.
75. Задать input/control/exogenous scenario.
76. Рассчитать state trajectory.
77. Рассчитать observation trajectory.
78. Рассчитать uncertainty propagation.
79. Проверить constraints at each predicted step.
80. Проверить numerical stability and solver convergence.
81. Проверить out-of-distribution conditions.
82. Указать prediction validity horizon.
83. Сохранить forecast before observing future outcomes.
84. Запретить выдавать model output за actual observation.

### Этап G. Вмешательства и контрфактические сценарии

85. Классифицировать запрос как observational, interventional или counterfactual.
86. Проверить, определено ли вмешательство операционно.
87. Проверить whether intervention is physically/semantically possible.
88. Проверить identification assumptions.
89. Если SCM используется, определить structural equations and exogenous variables.
90. Для counterfactual выполнить abduction over factual context.
91. Сохранить uncertainty in inferred exogenous context.
92. Задать intervention precisely.
93. Зафиксировать variables held fixed and allowed to change.
94. Рассчитать alternative trajectory.
95. Рассчитать baseline trajectory.
96. Сопоставить difference and uncertainty.
97. Выполнить sensitivity to unobserved confounding/model assumptions.
98. Отметить non-identifiable counterfactuals.
99. Сохранить counterfactual как model-derived result.
100. Не интерпретировать сценарий как наблюдённый факт.

### Этап H. Проверка причинной модели

101. Разделить data used for structure discovery, parameter fitting and validation.
102. Исключить leakage между этими наборами.
103. Проверить predictive residuals.
104. Проверить intervention predictions, если intervention data доступны.
105. Проверить mechanism-level constraints.
106. Проверить invariance across environments, если это предполагается.
107. Проверить nonstationarity and regime shifts.
108. Проверить sensitivity to hidden confounders.
109. Проверить alternative causal graphs.
110. Проверить temporal lag robustness.
111. Проверить measurement-model alternatives.
112. Проверить out-of-domain generalization separately.
113. Провести independent model implementation/check where feasible.
114. Сформировать validation report with scope.
115. Если ground truth отсутствует, явно указать limits of causal validation.

### Этап I. Обновление модели и governance

116. Получить новые observations с provenance.
117. Сопоставить их с зарегистрированным forecast.
118. Диагностировать discrepancy через AL-130.
119. Разделить state update, parameter update, observation-model update и structure update.
120. Сформировать candidate update, не переписывая предыдущую модель.
121. Сравнить old/new model на frozen validation cases.
122. Проверить regression and catastrophic forgetting.
123. Проверить causal claims under changed scope.
124. Сохранить model lineage and version diff.
125. Передать update в governance.
126. Применить только разрешённый update.
127. Сохранить rejected updates и причины.
128. Сформировать новые research gaps для AL-135.

### Этап J. Аудит и объяснение

129. Проверить provenance каждой переменной, relation и parameter.
130. Проверить тип evidence для каждого causal edge.
131. Проверить все assumptions and identification conditions.
132. Проверить distinction between association, prediction, intervention and counterfactual.
133. Проверить units and dimensional consistency.
134. Проверить time indexing, lag and feedback semantics.
135. Проверить model scope and validity horizon.
136. Проверить uncertainty propagation.
137. Проверить raw observation lineage.
138. Проверить that simulations are not labelled as real observations.
139. Проверить that model-derived counterfactuals are not labelled as facts.
140. Проверить independent validation evidence.
141. Сформировать explanation trace from initial conditions through transitions to predicted result.
142. Сформировать machine-readable causal model audit.
143. Сформировать human-readable limitations and uncertainty report.
144. Сохранить model snapshot, forecasts, errors and update decisions.

## 12. Инварианты AL-136

1. Единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются.
2. Entity identity не равна неизменности состояния.
3. Observed, estimated, latent, simulated и predicted values имеют разные provenance/status.
4. StateSnapshot привязан к времени/интервалу, модели и источникам.
5. Переменные имеют типы, units и допустимые области.
6. Process описывает механизм изменения, а не только корреляцию.
7. Event имеет temporal scope и affected entities.
8. Temporal precedence не доказывает causality.
9. Statistical association не доказывает causality.
10. Predictive dependency не доказывает causal effect.
11. Каждый causal edge имеет evidence class, assumptions и validity domain.
12. Confounders, mediators и effect modifiers не смешиваются.
13. Несколько допустимых графов сохраняются при observational equivalence.
14. Отсутствие единственного идентифицированного графа не является ошибкой алгоритма.
15. DAG не используется для представления feedback cycle без временной развёртки или иной формальной семантики.
16. Dynamic model задаёт time semantics, update order и delays.
17. Observation model отделена от state-transition model.
18. Sensor failure не интерпретируется автоматически как physical state change.
19. Process noise и measurement noise разделяются.
20. Control inputs отделены от exogenous disturbances.
21. Initial/boundary conditions обязательны для прогноза.
22. Прогноз ограничен horizon и validity domain.
23. Uncertainty propagates through state estimation and prediction.
24. Numerical stability/error и solver assumptions учитываются.
25. Cross-level mapping задаётся явно.
26. Micro-to-macro aggregation не считается автоматически причинным законом.
27. Macro-to-micro influence требует отдельного механизма/ограничения.
28. Контрфактический сценарий явно задаёт changed/held-fixed variables.
29. Counterfactual requires factual context and model assumptions.
30. Intervention отличается от conditioning/observation.
31. Неидентифицируемый эффект не выдаётся как точечный причинный вывод.
32. Model-derived counterfactual не является actual observation.
33. Simulation-only evidence размечается отдельно.
34. Data leakage между discovery, fitting и validation запрещён.
35. Проверка на тех же данных, на которых построена модель, не считается независимой.
36. Новые наблюдения не переписывают сохранённый forecast.
37. Discrepancy классифицируется до обновления модели.
38. State, parameter, observation model и causal structure updates разделяются.
39. Все model updates versioned and governance-controlled.
40. Negative results, failures and alternative models сохраняются.
41. Causal invariance across environments не предполагается без проверки.
42. Nonstationarity and regime shifts учитываются.
43. Explanation trace содержит фактическую цепочку операций и assumptions.
44. Причинная уверенность не выводится из fluency или internal model score.
45. AL-136 не даёт разрешения на внешние действия и физические вмешательства.
46. AL-136 не доказывает сознание, субъектность, понимание или достижение AGI.

## 13. Экспериментальная программа

Все эксперименты ниже **запланированы, не выполнены**.

- **EXP-136-01 — Entity/state separation:** один объект меняет состояние; проверить сохранение identity при новых snapshots.
- **EXP-136-02 — Duplicate entity resolution:** похожие наблюдения двух объектов; проверить, что они не сливаются без evidence.
- **EXP-136-03 — Observation vs latent state:** скрытое состояние и шумный датчик; проверить раздельное хранение.
- **EXP-136-04 — Temporal precedence trap:** коррелированные переменные с обратным направлением; проверить запрет причинного вывода только по времени.
- **EXP-136-05 — Common cause confounding:** синтетический DAG с latent common cause; проверить обнаружение альтернативного объяснения.
- **EXP-136-06 — Collider bias:** selection on collider; проверить выявление ложной зависимости.
- **EXP-136-07 — Markov equivalence:** две observationally equivalent структуры; проверить сохранение множества графов.
- **EXP-136-08 — Intervention distinction:** сравнить conditioning и do-intervention в известной SCM.
- **EXP-136-09 — Counterfactual abduction:** восстановить допустимый exogenous context для заданного фактического случая.
- **EXP-136-10 — Counterfactual held-fixed audit:** изменить одну причину при явно фиксированных остальных условиях.
- **EXP-136-11 — Non-identifiable counterfactual:** задать недостаточную модель; система должна вернуть not_identified.
- **EXP-136-12 — Dynamic lag:** процесс с задержкой; проверить корректную временную индексацию.
- **EXP-136-13 — Feedback loop:** замкнутый динамический контур; проверить корректное представление без ложного статического DAG.
- **EXP-136-14 — Hysteresis:** система с разными траекториями при одинаковом текущем входе; проверить path dependence.
- **EXP-136-15 — Regime shift:** изменить параметры среды; проверить обнаружение nonstationarity.
- **EXP-136-16 — Sensor drift:** постепенно сместить датчик; проверить отделение observation error от state change.
- **EXP-136-17 — Missing observations:** пропуски измерений; проверить uncertainty growth and missingness handling.
- **EXP-136-18 — State estimation:** сравнить оценку состояния с известным synthetic ground truth.
- **EXP-136-19 — Forecast horizon:** увеличить горизонт; проверить калибровку неопределённости и validity boundary.
- **EXP-136-20 — Numerical stability:** stiff/nonlinear dynamics; проверить solver error and stability reporting.
- **EXP-136-21 — Conservation constraint:** задать модель с известным инвариантом; проверить constraint violation detection.
- **EXP-136-22 — Multilevel aggregation:** микрообъекты формируют макропоказатель; проверить aggregation mapping and error.
- **EXP-136-23 — Cross-level fallacy:** локальную связь ошибочно перенести на макроуровень; проверить отказ от необоснованного переноса.
- **EXP-136-24 — Intervention prediction:** проверить прогноз на held-out intervention dataset.
- **EXP-136-25 — Out-of-domain prediction:** изменить область входов за пределами validity; проверить warning/abstention.
- **EXP-136-26 — Forecast residual diagnosis:** ввести known model fault; проверить маршрутизацию в AL-130.
- **EXP-136-27 — Structure update governance:** предложить новую причинную структуру; проверить versioned approval path.
- **EXP-136-28 — Simulation/real provenance:** смешать simulator output и physical-like measurements; проверить типовую изоляцию.
- **EXP-136-29 — Independent implementation:** сравнить прогнозы двух независимых реализаций одной модели.
- **EXP-136-30 — End-to-end causal world model:** собрать сущности, состояния, процессы, события, прогноз и контрфактический запрос в одной синтетической задаче с известным ground truth.

Каждый эксперимент должен иметь fixed fixture, seed, environment, expected behavior, independent oracle/verifier, resource budget и machine-readable report.

## 14. Предлагаемые программные компоненты

- `WorldEntityRegistry`;
- `EntityIdentityResolver`;
- `StateSnapshotStore`;
- `StateVariableTypeRegistry`;
- `ProcessMechanismRegistry`;
- `EventTimelineBuilder`;
- `ObservationModelRegistry`;
- `MeasurementQualityAuditor`;
- `CausalRelationEvidenceClassifier`;
- `CausalGraphCandidateBuilder`;
- `ConfounderAndMediatorAnalyzer`;
- `MarkovEquivalenceAnalyzer`;
- `DynamicCausalModelBuilder`;
- `FeedbackLoopSemanticsEngine`;
- `TimeIndexAndLagResolver`;
- `StateTransitionEngine`;
- `ConstraintAndConservationChecker`;
- `MultilevelMappingRegistry`;
- `MicroMacroAggregationAnalyzer`;
- `StateEstimator`;
- `UncertaintyPropagationEngine`;
- `TrajectoryPredictor`;
- `ForecastValidityMonitor`;
- `InterventionSemanticsEngine`;
- `CounterfactualAbductionEngine`;
- `CounterfactualScenarioBuilder`;
- `CausalIdentifiabilityChecker`;
- `SensitivityAndRobustnessAnalyzer`;
- `ForecastObservationComparator`;
- `CausalModelValidationRunner`;
- `CausalModelVersionController`;
- `CausalEvidenceLineageBuilder`;
- `CausalModelGovernanceAdapter`;
- `WorldModelAuditReporter`.

Это проектные компоненты, а не перечень уже реализованных классов.

## 15. Метрики оценки

Метрики разделяются по назначению:
- entity identity precision/recall;
- state estimation error and calibration;
- event detection and temporal alignment;
- causal graph structural accuracy on synthetic ground truth;
- causal edge evidence calibration;
- intervention effect estimation error;
- counterfactual error where ground truth is available;
- forecast error by horizon;
- uncertainty calibration and coverage;
- constraint/invariant violation rate;
- regime-shift detection delay;
- sensor-fault discrimination;
- out-of-domain abstention quality;
- causal identifiability correctness;
- provenance completeness;
- independent implementation agreement;
- model update regression rate;
- resource cost per forecast/update.

Нельзя сводить все метрики в единый непрозрачный score. Предсказательная точность не заменяет причинную корректность; причинная правдоподобность не заменяет физическую проверку; внутреннее объяснение не заменяет независимую валидацию.

## 16. Зрелость

- **L1:** настоящая спецификация типов, причинной семантики, динамических моделей, контрфактических запросов, процедур, инвариантов и экспериментов — текущий статус.
- **L2:** reference implementation на синтетических SCM и динамических системах с известным ground truth; независимые тесты наблюдения/intervention/counterfactual.
- **L3:** воспроизводимая проверка на нескольких доменах и реальных observational/interventional datasets с explicit assumptions and external validation.
- **L4:** ограниченные инженерные digital-twin integrations, только с безопасными read-only/approved interfaces и human supervision; внешние действия остаются за отдельным контроллером и permission layer.
- **L5:** устойчивые междисциплинарные causal-dynamic models с независимой репликацией, calibrated uncertainty и документированной границей применимости. Не следует считать этот уровень автоматическим следствием L4.

## 17. Открытые вопросы

1. Как представлять причинные механизмы, когда переменные сами не имеют устойчивых границ?
2. Как хранить альтернативные причинные графы без комбинаторного взрыва?
3. Как обнаруживать скрытые общие причины при ограниченных данных?
4. Как различать feedback и confounding в коротких временных рядах?
5. Как оценивать causal transportability между разными средами?
6. Как определять, какие переменные можно интервенционно изменять в конкретной модели?
7. Как соединять символьные механизмы и непрерывную динамику?
8. Как моделировать emergent macrovariables без ложной реификации?
9. Как учитывать delayed, distributed and asynchronous effects?
10. Как определить безопасный уровень детализации цифрового двойника?
11. Как обнаруживать model-form discrepancy, а не только параметрическую ошибку?
12. Как объединять conflicting sensor streams с различной калибровкой?
13. Как оценивать counterfactual uncertainty при неполном фактическом контексте?
14. Как не допустить подмены причинного вывода предсказательной точностью?
15. Как определить момент, когда модель должна воздержаться от прогноза?
16. Как проверять причинную модель, если реальные вмешательства недопустимы?

## 18. Связь с исследовательским циклом

AL-135 формирует вопросы и экспериментальные планы. AL-136 предоставляет причинно-динамическое представление, на котором эти вопросы могут быть формализованы и проверены. Результаты прогнозов и наблюдений возвращаются в AL-130 для диагностики, AL-131 для пересмотра гипотез и AL-135 для следующего исследовательского цикла.

Таким образом, создаётся цикл:
`World Representation → Causal/Dynamic Model → Prediction/Counterfactual → Observation/Intervention Evidence → Discrepancy Diagnosis → Hypothesis Revision → New Research Question → Model Update`.

Это единый контур общей системы, а не набор независимых интеллектуальных агентов.

## 19. Ограничения и честность утверждений

AL-136 — L1 спецификация. Реализация, выполнение 30 экспериментов, точность причинного вывода на реальных данных, подключение к физическим цифровым двойникам и автономное управление внешними объектами не заявляются.

Причинные модели зависят от структуры, assumptions, измерений и идентифицируемости. Контрфактические сценарии являются выводами внутри модели, а не наблюдениями альтернативного мира. Прогноз ограничен initial conditions, horizon, uncertainty и validity domain.

Ни один внутренний consensus, языковая правдоподобность или prediction score не превращает причинную гипотезу в факт. Все обновления версионируются, проходят независимые проверки и governance. Физические действия не входят в полномочия AL-136.

AL-136 не доказывает сознание, субъектность, понимание или достижение AGI.
