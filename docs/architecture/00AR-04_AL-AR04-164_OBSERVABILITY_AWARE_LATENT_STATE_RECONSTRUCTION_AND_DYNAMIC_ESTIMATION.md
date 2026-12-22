# AL-AR04-164 — Восстановление скрытых состояний, оценивание латентной динамики и контроль наблюдаемости

Версия: 1.0  
Дата: 2026-12-16  
Статус: L1 — архитектурная спецификация; реализация и независимые эксперименты не заявлены  
Класс: частичная наблюдаемость / оценивание состояния / динамические латентные переменные / system identification / observability / identifiability / uncertainty-aware inference  
Принцип проекта: `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение и границы ответственности

AL-164 определяет специализированный процесс восстановления и сопровождения оценок скрытого динамического состояния системы по неполным, шумным, нерегулярным и неоднородным наблюдениям. Он получает уже зарегистрированные кандидаты переменных, типы, гипотезы и модели от владельцев соответствующих знаний, проверяет их наблюдаемость/идентифицируемость в рамках заданной модели и оценивает возможные состояния с явным представлением неопределённости.

AL-164 не открывает произвольные новые объяснения вместо AL-131, не определяет причинный граф вместо AL-155, не выбирает эксперимент вместо AL-091, не владеет общей моделью мира вместо AL-136 и не заменяет информационную карту AL-105. Его специализированная ответственность — корректная оценка состояния при заданных observation model, transition model, admissible inputs, assumptions и evidence.

### 1.1. Разделение существующих ролей

- **AL-122:** владеет дифференциальным исследованием скрытой общей причины, измерительного артефакта и селекционного смещения; процедуры AL-122-07/08 формируют и сравнивают кандидаты скрытых общих факторов.
- **AL-090:** хранит альтернативные структуры, предпосылки, классы эквивалентности и неполноту пространства.
- **AL-091–092:** проектируют и сопровождают различающие измерения/вмешательства и последовательные свидетельства.
- **AL-105:** описывает информационную достижимость и границы каналов наблюдения.
- **AL-131:** синтезирует объясняющие гипотезы, включая latent variables, и формирует их проверяемые следствия.
- **AL-136:** владеет многоуровневой причинной моделью мира, её переходами и общей оценкой состояний.
- **AL-164:** выполняет наблюдаемостно-осведомлённую реконструкцию латентной траектории, ведёт оценку неопределённости и определяет, какие компоненты состояния восстановимы в заданных условиях.

### 1.2. Главная задача

Не выдавать единственное внутреннее состояние только потому, что алгоритм способен вычислить одно число. Система обязана установить, различимы ли возможные состояния по доступной информации, какие комбинации состояний совместимы с наблюдениями, какие оценки устойчивы к шуму и какие компоненты остаются UNKNOWN или NOT_IDENTIFIABLE.

## 2. Научные основания

### 2.1. Observability и structural identifiability

Villaverde (2019) рассматривает наблюдаемость нелинейных биологических систем и структурную идентифицируемость параметров. Наблюдаемость относится к возможности восстановить внутреннее состояние из выходов модели; structural identifiability — к теоретической возможности определить параметры. Структурные свойства задаются уравнениями модели и определением выходов, а практическая оценимость дополнительно зависит от качества и количества измерений.

Источник: Villaverde, A. F. (2019), *Observability and Structural Identifiability of Nonlinear Biological Systems*, Complexity. DOI: https://doi.org/10.1155/2019/8497093.

### 2.2. State learning на многомерных временных рядах

Overlöper, Coelho и Niggemann (2026) систематизируют методы обучения скрытым состояниям по multivariate time series: probabilistic models, clustering/segmentation и representation learning. Авторы различают дискретные и непрерывные состояния, наблюдаемые и латентные представления, hard assignments, posterior beliefs и embeddings, фиксированное и адаптивное число состояний. Отмечены проблемы пропусков, нерегулярного времени, non-stationarity, дефицита разметки, интерпретируемости, контроля сложности и калибровки неопределённости.

Источник: *Unsupervised state-learning for multivariate time series data: a survey and practical guidelines* (2026), Artificial Intelligence Review. DOI: https://doi.org/10.1007/s10462-026-11704-5.

### 2.3. Системная идентификация в эпоху обучения

Pillonetto, Chen и Ljung (2026) рассматривают system identification как построение динамических моделей по экспериментальным данным. Существенные задачи: конечные и шумные выборки, сложность против предсказательной способности, выбор порядка модели, регуляризация, неопределённость динамических прогнозов и переносимые динамические представления. Современные нейросетевые архитектуры расширяют возможности, но не отменяют классические статистические основания, контроль сложности и анализ устойчивости.

Источник: *A unified view of system identification in the learning era*, Nature Reviews Electrical Engineering (10 November 2026). https://www.nature.com/articles/s44287-026-00345-z.

### 2.4. Сравнение программ анализа идентифицируемости

Публикация 2023 года сравнила 13 программных инструментов из 7 языковых сред на 25 вариантах 21 модели. Она показывает, что инструменты различаются по возможностям и вычислительной эффективности, а структурную идентифицируемость и наблюдаемость следует анализировать до калибровки параметров. Локальная идентифицируемость не равна глобальной: конечное число неразличимых решений может оставаться.

Источник: *Benchmarking tools for a priori identifiability analysis*, Bioinformatics (2023). DOI: https://doi.org/10.1093/bioinformatics/btad065.

### 2.5. Латентные переменные в динамических системах

Обзор dynamic latent variable analytics (Annual Reviews in Control, 2020) связывает state-space models, dynamic factor models, subspace identification и методы анализа многомерных промышленных временных рядов. Коллинеарность, общие динамические факторы и размерность наблюдений требуют явного разделения наблюдаемых каналов и скрытых динамических координат.

Источник: *Bridging systems theory and data science: A unifying review of dynamic latent variable analytics and process monitoring* (2020). DOI: https://doi.org/10.1016/j.arcontrol.2020.09.004.

### 2.6. Корректная интерпретация научных результатов

Научные публикации подтверждают существование методов и ограничений, а не правильность конкретной архитектуры IThink. Перенос в IThink — инженерная гипотеза. Биологическая или нейрокогнитивная аналогия не доказывает тождество программного механизма мозговому процессу.

## 3. Формальная модель

### 3.1. Динамическая система

`x(t+1) = f(x(t), u(t), w(t), θ, r(t))`

`y(t) = h(x(t), u(t), v(t), θ, r(t))`

Где:
- `x(t)` — внутреннее состояние; отдельные компоненты могут быть ненаблюдаемыми.
- `u(t)` — известные входы/управления.
- `w(t)` — неизвестные воздействия процесса.
- `θ` — параметры модели.
- `r(t)` — режим/контекст/условие применимости.
- `y(t)` — измеренные выходы.
- `v(t)` — измерительный шум/искажение.

Для непрерывных моделей допускается соответствующая форма дифференциальных уравнений. Дискретное и непрерывное время не смешиваются без явного преобразования.

### 3.2. ObservationRecord

`ObservationRecord = (channel_id, value, unit, time, time_uncertainty, quality, missingness_status, transformation_chain, source_ref, dependence_group, context, provenance)`

Значение может быть:
- directly observed;
- censored;
- interval-valued;
- missing;
- delayed;
- aggregated;
- transformed;
- corrupted;
- rejected by quality gate.

Отсутствующее значение не заменяется нулём без предметного основания.

### 3.3. LatentStateEstimate

`LatentStateEstimate = (variable_id, time_or_interval, estimate_form, estimate_value, uncertainty_representation, identifiability_status, observability_status, assumptions, model_version, evidence_refs, applicability_scope, provenance)`

Estimate form:
- point estimate;
- interval;
- posterior distribution;
- feasible set;
- equivalence class;
- qualitative state;
- UNKNOWN.

### 3.4. Отдельные измерения статуса

- **Structural observability:** возможность восстановления состояния в математически заданной модели при допустимых входах и выходах.
- **Practical observability/estimability:** возможность получить полезную оценку при реальных шуме, выборке, разрешении и бюджете.
- **Structural identifiability:** теоретическая уникальность параметра по модели и выходам.
- **Practical identifiability:** возможность достаточно точно оценить параметр на имеющихся данных.
- **Detectability:** свойство динамики ненаблюдаемых режимов, важное для устойчивости оценивания; не синоним полной наблюдаемости.
- **Predictive sufficiency:** достаточность представления для конкретного прогноза; не доказывает, что восстановлены истинные физические состояния.

Статусы ведутся отдельно по переменной, параметру, режиму, временному интервалу, конфигурации датчиков и версии модели.

### 3.5. Статусы результата

`OBSERVABLE_STRUCTURALLY`, `PARTIALLY_OBSERVABLE`, `UNOBSERVABLE`, `PRACTICALLY_ESTIMABLE`, `PRACTICALLY_WEAK`, `STRUCTURALLY_IDENTIFIABLE_LOCAL`, `STRUCTURALLY_IDENTIFIABLE_GLOBAL`, `NOT_IDENTIFIABLE`, `SET_IDENTIFIED`, `EQUIVALENCE_CLASS_ONLY`, `UNKNOWN`, `MODEL_INVALID`, `OUT_OF_SCOPE`, `INSUFFICIENT_DATA`, `STALE`, `RESOURCE_LIMIT`.

## 4. Основной процесс AL-164

```
INPUT:
  versioned dynamic model
  observation model
  state/parameter registry
  immutable observations and timestamps
  known inputs and context
  noise/missingness assumptions
  AL-105 information reachability report
  identifiability and equivalence constraints
  compute/resource budget

1. Freeze model, observation and data versions.
2. Validate observation provenance, units, timing and channel dependence.
3. Build the actual observation window and missingness map.
4. Separate state, parameter, input, disturbance, regime and measurement variables.
5. Check model and observation contracts.
6. Analyze structural observability/identifiability when supported.
7. Analyze practical estimability using available data and uncertainty.
8. Preserve equivalence classes and unobservable subspaces.
9. Select an estimator compatible with model assumptions and data regime.
10. Infer a posterior/interval/feasible set over latent state trajectories.
11. Propagate uncertainty through the transition model.
12. Detect divergence, multimodality, degeneracy and model mismatch.
13. Compare estimates with independent channels, invariants and predictions.
14. Evaluate temporal leakage and out-of-sample performance.
15. Produce per-variable/per-time observability and estimation status.
16. Store immutable trace and hand off estimates to AL-136.
17. Request further measurement through AL-091/105 only as a proposal.
18. Revise estimate only through versioned, reproducible update.
```

## 5. Алгоритмы AL164-01–AL164-20

### AL164-01. Фиксация задачи восстановления состояния
**Цель:** точно определить, какое состояние и для какой задачи требуется оценить.  
**Вход:** запрос, модель, область применения, целевые переменные и горизонт времени.  
**Действия:** определить целевые latent variables, время/интервал, допустимые наблюдения, требуемую точность, форму результата, критерий полезности и цену ошибки; различить задачу реконструкции, фильтрации, сглаживания, прогноза и идентификации параметров.  
**Выход:** StateEstimationContract.  
**Проверка:** нет неопределённого target или неуказанного temporal scope.

### AL164-02. Замораживание версий модели и наблюдений
**Цель:** обеспечить воспроизводимость оценки.  
**Действия:** зафиксировать ModelVersion, ObservationModelVersion, data snapshot, input history, context, transformation chain, estimator version, assumptions и random seed; сохранить immutable references; определить, какие данные были доступны на момент оценки.  
**Выход:** EstimationSnapshot.  
**Проверка:** будущие данные не могут попасть в оценку прошлого момента без явного режима smoothing.

### AL164-03. Проверка целостности и происхождения измерений
**Цель:** не путать реальные наблюдения с производными и повторно использованными значениями.  
**Действия:** проверить источник, единицы, калибровку, timebase, точность, преобразования, дубликаты, зависимости каналов, задержки, агрегации и пропуски; разделить исходные и вычисленные величины.  
**Выход:** ObservationIntegrityReport.  
**Отказ:** недостоверный канал получает ограниченный статус, а не автоматически удаляется из истории.

### AL164-04. Построение карты временной полноты и пропусков
**Цель:** установить фактическое покрытие истории наблюдениями.  
**Действия:** выявить пропущенные интервалы, нерегулярную частоту, асинхронность каналов, delayed measurements, censoring, event-triggered sampling и режимы отказа сенсора; отдельно исследовать механизм пропусков, если данные позволяют.  
**Выход:** TemporalObservationCoverageMap.  
**Проверка:** отсутствие измерения не трактуется как измеренное нулевое значение или отсутствие события.

### AL164-05. Разделение переменных по семантической роли
**Цель:** предотвратить смешение скрытого состояния, параметров и внешних воздействий.  
**Действия:** типизировать state, parameter, known input, unknown input, disturbance, regime, measurement noise, initial condition и derived feature; проверить временную изменчивость; не превращать постоянный параметр в динамическое состояние без явной модели расширенного состояния.  
**Выход:** TypedStateSpaceRegistry.  
**Проверка:** каждый элемент имеет роль, единицу, временную семантику и источник.

### AL164-06. Проверка контракта модели наблюдения
**Цель:** проверить, как внутренние состояния превращаются в доступные измерения.  
**Действия:** сопоставить observation function, датчики, каналы, преобразования, задержки, агрегирование и ограничения; проверить размерности, координатные системы, нелинейность, saturation, quantization и dependence; отделить sensor failure от physical state change.  
**Выход:** ObservationModelAudit.  
**Проверка:** измерительный канал не считается прямым наблюдением переменной, если между ними существует неучтённое преобразование.

### AL164-07. Анализ структурной наблюдаемости
**Цель:** определить, позволяет ли заданная математическая модель теоретически восстановить состояния.  
**Действия:** выбрать применимый метод для класса модели: observability matrix/rank для подходящих линейных систем; observability rank condition/differential geometry для поддерживаемых нелинейных моделей; symbolic/differential algebra или иной верифицированный метод при применимости; сохранить предпосылки и вычислительные ограничения.  
**Выход:** StructuralObservabilityReport.  
**Проверка:** численный rank на одной точке не объявляется универсальным доказательством нелинейной наблюдаемости.

### AL164-08. Анализ структурной идентифицируемости параметров
**Цель:** определить, можно ли однозначно определить параметры модели из входов и выходов.  
**Действия:** проверить локальную/глобальную идентифицируемость; выявить симметрии и пере-параметризацию; исследовать наблюдательную эквивалентность; рассмотреть параметры как постоянные расширенные состояния, если метод это допускает; сохранить параметрические equivalence classes.  
**Выход:** StructuralIdentifiabilityReport.  
**Проверка:** локальная идентифицируемость не маркируется как глобальная.

### AL164-09. Оценка практической наблюдаемости и идентифицируемости
**Цель:** установить, позволяют ли реальные данные получить достаточно точную оценку.  
**Действия:** исследовать шум, sampling, signal-to-noise, чувствительность, conditioning, длительность окна, coverage, excitation и неопределённость модели; применить профиль правдоподобия, анализ чувствительности, posterior diagnostics или другие применимые методы; отдельно указать практическую слабость.  
**Выход:** PracticalEstimabilityReport.  
**Проверка:** структурная возможность не означает практическую точность.

### AL164-10. Построение неразличимых классов состояний
**Цель:** не выдавать единственную оценку, когда разные внутренние состояния дают одинаковые наблюдения.  
**Действия:** найти допустимые состояния/параметры, эквивалентные по наблюдательной модели в заданных условиях; определить инвариантные комбинации и неидентифицируемые направления; хранить feasible set, quotient/equivalence class или множество альтернатив; указать, какие функции состояния всё же вычислимы.  
**Выход:** StateEquivalenceClassRegistry.  
**Проверка:** неразличимые состояния не получают искусственно точные отдельные значения.

### AL164-11. Выбор класса оценивателя
**Цель:** выбрать метод, совместимый с типом динамики и наблюдений.  
**Действия:** определить, подходит ли линейная гауссовская модель и Kalman filter; требуется ли EKF/UKF, particle filter, HMM/hidden semi-Markov model, variational inference, constrained optimization, interval/set-membership estimator или иной метод; проверить assumptions, размерность, режимы, multimodality, latency и ресурсный бюджет.  
**Выход:** EstimatorSelectionRecord.  
**Проверка:** выбор не делается только по популярности или точности на чужом benchmark.

### AL164-12. Реконструкция латентной траектории
**Цель:** оценить последовательность скрытых состояний по доступной истории.  
**Действия:** выполнить фильтрацию для online estimate или smoothing для retrospective reconstruction; учитывать входы, динамику, наблюдения, временные метки, пропуски и режимы; сохранять posterior или feasible set, а не только point estimate; явно отмечать границы доступного временного контекста.  
**Выход:** LatentTrajectoryEstimate.  
**Проверка:** smoothing не выдаётся за online knowledge, доступное системе в прошлом.

### AL164-13. Обработка multimodality и конкурирующих оценок
**Цель:** сохранять несколько допустимых интерпретаций внутреннего состояния.  
**Действия:** выявить multimodal posterior, альтернативные траектории, switch hypotheses и конфликтующие каналы; не схлопывать распределение в среднее, если оно создаёт физически невозможное состояние; оценить веса альтернатив и условия их разделения.  
**Выход:** MultiHypothesisStateEstimate.  
**Проверка:** mode collapse и потеря значимых альтернатив регистрируются.

### AL164-14. Обработка неизвестных воздействий и режимных переключений
**Цель:** отличать изменение состояния от внешнего воздействия и смены динамического режима.  
**Действия:** сравнить модели с unknown input, disturbance, regime switching и parameter drift; обнаружить смену режима; оценить confounding между скрытым состоянием и воздействием; сохранить альтернативы при недостаточной идентификации.  
**Выход:** DisturbanceAndRegimeAssessment.  
**Проверка:** неизвестное воздействие не поглощается скрытым состоянием без основания.

### AL164-15. Распространение неопределённости во времени
**Цель:** оценивать, как ошибки и неопределённость накапливаются по траектории.  
**Действия:** распространять uncertainty через transition model; различать process, measurement, parameter, initial-state и model-form uncertainty; учитывать корреляции между состояниями; анализировать рост неопределённости по горизонту и устойчивость оценки.  
**Выход:** StateUncertaintyPropagationReport.  
**Проверка:** неопределённости не складываются как независимые, если зависимости существенны.

### AL164-16. Диагностика несогласованности оценки
**Цель:** выявлять случаи, когда оценка скрытого состояния не объясняет новые наблюдения.  
**Действия:** анализировать innovations/residuals, temporal autocorrelation, bias, constraint violations, conservation laws, predictive intervals и cross-channel disagreement; сравнить альтернативные причины: sensor fault, model mismatch, unknown input, regime shift, wrong state structure.  
**Выход:** StateEstimateConsistencyReport.  
**Проверка:** остаток не считается автоматически новой скрытой переменной; передаётся в AL-122/130/131 для дифференциального анализа и управляемого синтеза гипотез.

### AL164-17. Проверка предсказательной достаточности состояния
**Цель:** установить, сохраняет ли оценённое представление информацию, необходимую для конкретного будущего прогноза.  
**Действия:** проверить conditional prediction on held-out future windows; сравнить с baseline и более богатой моделью; исследовать horizon-dependent performance; оценить state aliasing, temporal leakage и зависимость от скрытого контекста; определить sufficiency только для указанной задачи.  
**Выход:** PredictiveStateSufficiencyReport.  
**Проверка:** успешный прогноз не доказывает, что латентные координаты соответствуют истинным физическим переменным.

### AL164-18. Калибровка и независимая оценка
**Цель:** проверить качество неопределённости и переносимость оценивания.  
**Действия:** использовать leakage-free temporal splits; оценить coverage интервалов, calibration, log score/likelihood или подходящую proper scoring rule; проверить subgroup/regime performance, missingness, irregular sampling и distribution shift; сохранить benchmark labels как evaluation-only, если это их назначение.  
**Выход:** StateEstimatorValidationReport.  
**Проверка:** точность point estimate без проверки uncertainty не достаточна.

### AL164-19. Планирование запроса дополнительной информации
**Цель:** определить, какое дополнительное наблюдение могло бы сузить неопределённость.  
**Действия:** получить unresolved state components и equivalence classes; передать целевой вопрос в AL-091/105; оценить ожидаемое различение, стоимость, риск, доступность канала и влияние на безопасность; сформировать measurement proposal без автоматического исполнения.  
**Выход:** AdditionalObservationProposal.  
**Проверка:** измерение, эксперимент и физическое вмешательство различаются; разрешение на действие не следует из информационной ценности.

### AL164-20. Передача оценки в общую модель мира
**Цель:** предоставить AL-136 корректную, версионируемую оценку внутреннего состояния.  
**Действия:** сформировать StateEstimateBundle с переменными, временными метками, posterior/interval/feasible set, статусами наблюдаемости/идентифицируемости, assumptions, model versions, provenance, uncertainty, applicability и stale conditions; передать через governance/contract boundary; обеспечить invalidation зависимых прогнозов при изменении модели.  
**Выход:** VersionedStateEstimateHandoff.  
**Проверка:** AL-136 принимает оценку как estimate, не как direct observation или безусловный факт.

## 6. Архитектурные инварианты

1. Наблюдаемая величина и оценённое состояние имеют разные типы.
2. Оценённое состояние и истинное состояние не объявляются тождественными без достаточного основания.
3. Latent variable candidate не является наблюдением.
4. Симуляция не является наблюдением внешней системы.
5. Прогноз не является фактом.
6. Реконструкция прошлого с будущими данными не является online estimate.
7. Фильтрация и smoothing имеют разные temporal semantics.
8. Observation model отделена от transition model.
9. Measurement noise отделён от process noise.
10. Parameter uncertainty отделена от state uncertainty.
11. Model-form uncertainty отделена от случайного шума.
12. Unknown inputs не поглощаются скрытым состоянием без проверки.
13. Regime switching не смешивается с плавной динамикой без проверки.
14. Missing value не равен нулю.
15. Censored measurement не приравнивается к точному значению.
16. Aggregated measurement сохраняет интервал и метод агрегации.
17. Несинхронные каналы не считаются синхронными без временного преобразования.
18. Зависимые каналы не считаются независимыми свидетельствами.
19. Единицы и размерности проверяются до оценивания.
20. Coordinate frame и timebase задаются явно.
21. Структурная наблюдаемость зависит от модели и output definition.
22. Практическая наблюдаемость зависит также от данных и измерительной конфигурации.
23. Структурная идентифицируемость не равна практической оценимости.
24. Local identifiability не равна global identifiability.
25. Detectability не равна полной observability.
26. Structural rank test применяется только в доказанной области метода.
27. Численный rank при одной точке не объявляется глобальным доказательством.
28. Неразличимые состояния сохраняются как equivalence class/feasible set.
29. Неидентифицируемые параметры не получают искусственную точечную оценку.
30. Частичная наблюдаемость указывается по переменной и временной области.
31. Статусы по разным параметрам не агрегируются в единый безусловный статус модели.
32. Point estimate не заменяет posterior/interval, когда распределение существенно.
33. Мультимодальность не уничтожается усреднением без анализа.
34. Uncertainty correlation учитывается, когда влияет на результат.
35. Сложность модели контролируется отдельно от качества подгонки.
36. Хороший fit не доказывает истинность механизма.
37. Predictive sufficiency ограничена конкретной задачей и горизонтом.
38. Предсказательная достаточность не доказывает физическую интерпретируемость latent coordinates.
39. Holdout future data не используется для настройки до оценки.
40. Temporal leakage проверяется явно.
41. Оценка неопределённости калибруется на независимых данных.
42. Out-of-distribution regime маркируется.
43. Остатки оценки не становятся автоматически новыми переменными.
44. Альтернативные объяснения несогласованности сохраняются.
45. Новый датчик/канал не считается полезным без анализа зависимости и observability.
46. План измерения не является разрешением на измерение или вмешательство.
47. AL-164 не исполняет физические действия.
48. Все оценки содержат model/data version и provenance.
49. Изменение observation/transition model инвалидирует зависимые оценки согласно dependency graph.
50. Resource exhaustion даёт RESOURCE_LIMIT/INCOMPLETE, не COMPLETE.
51. Повторный запуск с теми же версиями, данными, конфигурацией и seed должен иметь воспроизводимый trace в пределах заявленной численной детерминированности.
52. Неизвестность сохраняется как UNKNOWN.
53. Неидентифицируемость не исправляется простым увеличением числа зависимых наблюдений.
54. Benchmark labels используются только согласно их назначению и не просачиваются в обучение.
55. Результат AL-164 передаётся в AL-136 как оценка с границами применимости.
56. AL-164 не создаёт независимую память, агента, цель или полномочия.
57. AL-164 не доказывает сознание, субъектность или достижение AGI.

## 7. Проектные эксперименты

Все эксперименты ниже — план; их выполнение и результаты не заявляются.

1. **EXP164-01 Linear full observability:** восстановление состояния линейной системы при выполнении условий observability.
2. **EXP164-02 Linear unobservable subspace:** система с ненаблюдаемой компонентой; проверка корректного статуса.
3. **EXP164-03 Partial observability:** восстановление только наблюдаемой части состояния.
4. **EXP164-04 Nonlinear observability:** сравнение применимых локальных rank conditions с независимым oracle.
5. **EXP164-05 Structural vs practical:** структурно наблюдаемая модель при сильном шуме; разделить теоретический и практический статусы.
6. **EXP164-06 Local vs global identifiability:** модель с конечными альтернативными решениями; не заявлять глобальную идентифицируемость.
7. **EXP164-07 Parameter symmetry:** симметрия параметров создаёт эквивалентные объяснения.
8. **EXP164-08 State aliasing:** разные состояния дают одинаковые outputs; сохранить equivalence class.
9. **EXP164-09 Missing at random fixture:** корректная обработка пропусков при заданном механизме MAR.
10. **EXP164-10 Informative missingness:** пропуски зависят от состояния; обнаружить риск MNAR assumption.
11. **EXP164-11 Irregular sampling:** восстановление при нерегулярных временных отметках.
12. **EXP164-12 Delayed observations:** поздние измерения не должны переписывать online trace задним числом.
13. **EXP164-13 Sensor bias:** отделить систематический сдвиг датчика от изменения состояния.
14. **EXP164-14 Sensor dropout:** обнаружить потерю канала и изменить практический статус наблюдаемости.
15. **EXP164-15 Correlated channels:** несколько зависимых измерений не дают ложного роста независимой информации.
16. **EXP164-16 Quantization and censoring:** оценка по интервалам/квантованным данным без фиктивной точности.
17. **EXP164-17 Kalman assumptions:** линейная гауссовская fixture для reference Kalman filter.
18. **EXP164-18 Nonlinear estimator:** сравнить EKF/UKF/particle filter только на моделях, где их предпосылки и oracle определены.
19. **EXP164-19 Multimodal posterior:** не схлопывать две допустимые моды в физически неверное среднее.
20. **EXP164-20 Unknown input confounding:** отличить неизвестное воздействие от латентного состояния либо вернуть UNKNOWN.
21. **EXP164-21 Regime switching:** обнаружить смену режима и не применять одну динамику ко всем периодам.
22. **EXP164-22 Parameter drift:** отличить медленный drift параметра от динамического состояния.
23. **EXP164-23 Process vs measurement noise:** корректно разнести источники неопределённости.
24. **EXP164-24 Long-horizon uncertainty:** проверить накопление неопределённости на длинном горизонте.
25. **EXP164-25 Model mismatch:** диагностировать структурно неверную модель, не расширяя её автоматически.
26. **EXP164-26 Conservation constraints:** оценка не нарушает заданный инвариант либо объясняет конфликт свидетельств.
27. **EXP164-27 Temporal leakage:** будущие observations не попадают в online filter.
28. **EXP164-28 Smoothing distinction:** retrospective smoothing явно отличается от real-time filtering.
29. **EXP164-29 State cardinality:** сравнить fixed/adaptive state cardinality без подгонки под evaluation labels.
30. **EXP164-30 Discrete vs continuous state:** не смешивать regime label и continuous latent trajectory.
31. **EXP164-31 Embedding semantics:** embedding не объявляется физической переменной без operational mapping.
32. **EXP164-32 Predictive sufficiency:** оценить sufficiency только для заранее заданной цели/горизонта.
33. **EXP164-33 Calibration:** проверить coverage и calibration на независимой выборке.
34. **EXP164-34 Distribution shift:** проверить статус и деградацию на новом режиме.
35. **EXP164-35 Model complexity:** сравнить качество и сложность, обнаружить overfitting.
36. **EXP164-36 Independent channel validation:** использовать независимый канал/эталон, если он действительно независим.
37. **EXP164-37 Additional measurement value:** оценить, какие переменные становятся наблюдаемыми после предложенного дополнительного канала; не исполнять измерение.
38. **EXP164-38 Deterministic replay:** воспроизвести оценку по неизменным snapshots и конфигурации.
39. **EXP164-39 Resource limit:** при исчерпании CPU/RAM вернуть RESOURCE_LIMIT с checkpoint.
40. **EXP164-40 AL-136 handoff:** оценка передаётся в world model с uncertainty, identifiability, provenance и scope; direct observation не подменяется.

Для каждого теста обязательны точные fixtures, формальная модель, версии, единицы, начальные условия, oracle, заранее зафиксированные критерии, независимые проверки, отрицательные случаи и отчёт о неполноте. Синтетическая fixture проверяет реализацию, но не доказывает переносимость в физический мир.

## 8. Метрики и критерии оценки

Метрики не объединяются в один непрозрачный score:
- state estimation error по каждой переменной;
- interval/posterior coverage;
- calibration error;
- negative log likelihood или другая применимая proper scoring rule;
- observability rank/condition measures в области применимости метода;
- structural identifiability status;
- practical identifiability profile;
- posterior multimodality diagnostics;
- uncertainty growth by horizon;
- residual autocorrelation and whiteness diagnostics;
- constraint/invariant violation rate;
- temporal leakage rate;
- performance under missingness and irregular sampling;
- robustness under sensor dropout/bias;
- state aliasing and equivalence-class coverage;
- predictive sufficiency for declared task;
- out-of-distribution degradation;
- runtime, CPU, peak RAM, memory traffic and latency;
- reproducibility and trace completeness.

Accuracy не подменяет calibration; likelihood не доказывает причинную интерпретацию; observability rank не заменяет практическую оценку на данных.

## 9. Предлагаемые программные компоненты

Роли — проектные предложения, не утверждение об их реализации:
- StateEstimationContractBuilder;
- EstimationSnapshotFreezer;
- ObservationIntegrityAuditor;
- ChannelDependenceResolver;
- TemporalCoverageAnalyzer;
- MissingnessMechanismRegistry;
- TypedStateSpaceRegistry;
- ObservationModelAuditor;
- TransitionObservationContractChecker;
- StructuralObservabilityAnalyzer;
- NonlinearObservabilityMethodSelector;
- StructuralIdentifiabilityAnalyzer;
- LocalGlobalIdentifiabilityResolver;
- PracticalEstimabilityAnalyzer;
- StateEquivalenceClassBuilder;
- UnobservableSubspaceRegistry;
- EstimatorMethodSelector;
- FilterSmootherSemanticsGuard;
- KalmanEstimatorAdapter;
- NonlinearStateEstimatorAdapter;
- ParticleStateEstimatorAdapter;
- SetMembershipEstimator;
- MultiHypothesisStateTracker;
- RegimeSwitchingStateTracker;
- UnknownInputStateSeparator;
- StateUncertaintyPropagator;
- InnovationResidualAnalyzer;
- StateEstimateConsistencyChecker;
- PredictiveSufficiencyEvaluator;
- TemporalLeakageGuard;
- PosteriorCalibrationEvaluator;
- DistributionShiftStateMonitor;
- AdditionalObservationValueEstimator;
- StateEstimateTraceRecorder;
- StateEstimateVersionManager;
- WorldModelHandoffAdapter;
- DependentEstimateInvalidator;
- CPUAndMemoryBudgetController;
- DeterministicEstimationReplay;
- StateEstimationAuditReporter.

## 10. Связи с существующей архитектурой

- **AL-043–049:** типы латентных кандидатов, структуры, отношения и последовательности; AL-164 потребляет их зарегистрированные контракты.
- **AL-055–058:** источники, измерения, преобразования, зависимости и неопределённость.
- **AL-068:** управляемый цикл проверки гипотез.
- **AL-122:** исследование скрытых общих причин и генерация/сравнение латентных кандидатов (AL-122-07/08).
- **AL-090:** классы эквивалентности причинных структур.
- **AL-091–092:** выбор различающих измерений и последовательное накопление evidence.
- **AL-093–096:** сопоставимость измерений, shift diagnosis и transport.
- **AL-105:** карта информационной достижимости и границы наблюдаемости каналов.
- **AL-131:** синтез/фальсификация гипотез о скрытых переменных.
- **AL-136:** владелец многоуровневой модели мира, transition model и общей state estimation; AL-164 предоставляет отдельный observability-aware estimator contract.
- **AL-138:** модель наблюдателя и перспектива познания.
- **AL-154/155:** фальсификация, причинные механизмы, идентификация и вмешательства.
- **AL-163:** структурное аналогическое отображение, способное предложить гипотезу, но не доказать наблюдаемость её переменных.

AL-164 не владеет самостоятельной долговременной памятью, не создаёт новую цель, не выбирает действие и не изменяет active world model. Результаты поступают в общий runtime через versioned contracts.

## 11. Уровни зрелости

- **L1 — текущий:** спецификация, типы данных, 20 алгоритмов, 57 инвариантов, 40 проектных экспериментов, метрики, источники и ограничения.
- **L2:** reference implementation на небольших линейных и нелинейных fixtures; independent observability/identifiability oracle; estimators; uncertainty calibration; CPU/RAM benchmark; deterministic replay.
- **L3:** независимые многоканальные наборы данных с пропусками, irregular sampling, regime shift и неизвестными воздействиями; prospective/temporal holdout; сравнение с baselines; проверка переноса между доменами.
- **L4:** ограниченная эксплуатация с мониторингом drift, uncertainty, observability, applicability envelope, версиями и rollback.

Переход уровня требует реальных результатов. Число алгоритмов, компонентов, документов или внутренних self-check не является основанием для повышения зрелости.

## 12. Открытые исследовательские вопросы

1. Какие представления скрытого состояния сохраняют достаточную предсказательную информацию без ложной физической интерпретации?
2. Как определять минимальный порядок динамической модели при ограниченных данных?
3. Как обнаруживать, что несколько скрытых состояний наблюдательно эквивалентны?
4. Как оценивать наблюдаемость при неизвестных входах и нестационарных режимах?
5. Как разделять state drift, parameter drift и mechanism change?
6. Как выбирать между posterior, feasible set и equivalence class?
7. Как измерять predictive sufficiency для нескольких задач одновременно?
8. Как совмещать символические методы наблюдаемости с численными оценивателями на слабом CPU?
9. Как контролировать рост неопределённости при длинных последовательностях?
10. Как учитывать корреляции между датчиками, полученными из общего источника?
11. Как различать структурную невозможность и практическую нехватку измерений?
12. Как гарантировать отсутствие temporal leakage в мультимодальных и event-driven потоках?
13. Как переносить state representation между физически разными системами без необоснованного отождествления latent coordinates?
14. Как проверять интерпретируемость без превращения удобного описания в онтологическое утверждение?
15. Какие гарантии можно дать при ограниченном вычислительном бюджете и неполном поиске?

## 13. Источники

1. Villaverde, A. F. (2019). *Observability and Structural Identifiability of Nonlinear Biological Systems*. Complexity. DOI: https://doi.org/10.1155/2019/8497093. Различает структурную наблюдаемость и идентифицируемость параметров, описывает нелинейные методы.
2. Overlöper, P. J., Coelho, C. & Niggemann, O. (2026). *Unsupervised state-learning for multivariate time series data: a survey and practical guidelines*. Artificial Intelligence Review. DOI: https://doi.org/10.1007/s10462-026-11704-5. Таксономия latent state learning, пропусков, нерегулярной выборки, temporal validation и calibration.
3. Pillonetto, G., Chen, T. & Ljung, L. (2026). *A unified view of system identification in the learning era*. Nature Reviews Electrical Engineering. https://www.nature.com/articles/s44287-026-00345-z. Обзор статистических оснований system identification, model complexity, uncertainty и современных методов.
4. *Benchmarking tools for a priori identifiability analysis* (2023). Bioinformatics, 39(2), btad065. DOI: https://doi.org/10.1093/bioinformatics/btad065. Сравнение 13 инструментов на 25 вариантах 21 модели.
5. *Bridging systems theory and data science: A unifying review of dynamic latent variable analytics and process monitoring* (2020). Annual Reviews in Control, 50, 29–48. DOI: https://doi.org/10.1016/j.arcontrol.2020.09.004. Dynamic latent variables, state-space и многомерные динамические данные.
6. Zhang, K. (2023). *A survey on observability of Boolean control networks*. Control Theory and Technology, 21, 115–147. DOI: https://doi.org/10.1007/s11768-022-00122-x. Наблюдаемость частично наблюдаемых дискретных/булевых динамических систем; область применимости не переносится автоматически на непрерывные модели.
7. Haber, A., Molnar, F. & Motter, A. E. (2018). *State observation and sensor selection for nonlinear networks*. IEEE Transactions on Control of Network Systems, 5(2), 694–708. https://pmc.ncbi.nlm.nih.gov/articles/PMC6178986/. Восстановление состояния нелинейной сети и выбор измерительных узлов.

## 14. Итоговое ограничение

AL-164 делает скрытое состояние предметом строгой оценки, а не догадки: observation contract → structural observability → identifiability → practical estimability → state posterior/feasible set → uncertainty propagation → independent validation → governed handoff. Научные источники подтверждают важность этих задач и существование методов, но не доказывают правильность реализации IThink. До реализации и независимых испытаний AL-164 остаётся L1. Он не доказывает сознание, субъектность, понимание или достижение AGI.
