# AL-135 — Автономное формирование исследовательских задач и замкнутый цикл экспериментального открытия

**Идентификатор:** AL-135  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — процедурная спецификация; реализация и эксперименты не заявлены.  
**Связи:** AL-07, AL-11, AL-22, AL-23, AL-26, AL-37, AL-40, AL-57–58, AL-67–76, AL-81–86, AL-108, AL-115–116, AL-123, AL-129–134.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Назначение:** создать для единого IThink замкнутый исследовательский цикл, который выявляет пробелы знаний, формирует исследовательские вопросы, строит конкурирующие гипотезы, выводит различающие предсказания, проектирует безопасные и выполнимые эксперименты, проверяет результаты независимыми средствами и обновляет общую систему знаний с сохранением происхождения, неопределённости и отрицательных результатов.

## 1. Основная идея

AL-134 исследует вычислительные принципы, законы преобразования и границы алгоритмического поиска. AL-135 использует эту способность для следующего шага: самостоятельно определять, какие знания необходимо получить, какие вопросы следует поставить и каким способом получить различающее свидетельство.

Система не должна отождествлять:
- интересную тему и исследовательский вопрос;
- исследовательский вопрос и проверяемую гипотезу;
- гипотезу и подтверждённое знание;
- правдоподобное объяснение и причинное объяснение;
- симуляционный результат и наблюдение реального мира;
- отсутствие опровержения и подтверждение;
- новизну формулировки и новизну результата;
- высокую ожидаемую информативность и высокую научную ценность;
- автоматическое выполнение плана и автономное право на рискованное действие.

**Исследовательская задача** — версионируемая запись о неизвестном или противоречии, содержащая точную постановку, область применимости, мотивацию, доступные свидетельства, ограничения, критерии разрешения и допустимые способы проверки.

**Исследовательский вопрос** — формулировка того, какое различие, зависимость, механизм, границу или закономерность требуется установить.

**Гипотеза** — опровержимое утверждение с областью применимости, предпосылками, выводимыми предсказаниями и условиями, при которых она будет отвергнута или пересмотрена.

**Различающий эксперимент** — план наблюдений или вмешательств, для которых конкурирующие гипотезы дают различающиеся предсказания с измеримым критерием.

**Замкнутый исследовательский цикл** — последовательность exploration → question formation → hypothesis construction → discriminating prediction → experiment design → authorized execution → observation → independent analysis → hypothesis update → knowledge governance → next question.

AL-135 является механизмом организации исследования, а не утверждением о том, что система уже обладает научной автономией, сознанием или универсальным пониманием.

## 2. Научные основания

### 2.1 Процессная модель научного открытия EXHYTE

Обзор *Unifying AI-assisted scientific discovery around exploration, hypothesis generation, and testing* (Patterns, 2026) организует исследования AI-for-science вокруг exploration, hypothesis generation и testing. Авторы выделяют существенный разрыв: многие системы успешно извлекают литературу и генерируют идеи, но хуже переводят гипотезы в исполнимые тесты и используют результаты тестов для последующего уточнения. Обзор подчёркивает необходимость прозрачности, воспроизводимости, внешней проверки и корректного использования отрицательных результатов.

Для AL-135 это основание проектировать не отдельный генератор идей, а сквозной workflow с проверяемыми переходами.

Источник: https://pmc.ncbi.nlm.nih.gov/articles/PMC13674306/

### 2.2 Оптимальный дизайн эксперимента и информация

Работа *A generalized Bayesian framework for maximizing information gain and model selection* (PLOS Complex Systems, 2026) рассматривает выбор экспериментов через изменение распределения неопределённости и различение моделей. Работы по Bayesian optimal experimental design показывают, как выбирать условия измерения с учётом ожидаемой информации и вычислительной стоимости.

AL-135 может использовать expected information gain как один из критериев выбора, но не как единственную меру ценности: результат должен быть релевантен вопросу, измерим, безопасен, выполним и не нарушать ограничения.

Источники:
- https://journals.plos.org/complexsystems/article?id=10.1371/journal.pcsy.0000082
- https://www.cambridge.org/core/journals/experimental-economics/article/abs/optimal-design-of-experiments-to-identify-latent-behavioral-types/E9E8427474909C5E8300E6C8B4BBA980
- https://www.sciencedirect.com/science/article/pii/S0045782525003408

### 2.3 Benchmark для самостоятельного научного открытия

Science-Gym (Machine Learning, 2025) предлагает тестовую среду, в которой система должна собирать данные, проектировать эксперименты и открывать уравнения на наборе симуляционных научных задач. Это полезный ориентир для воспроизводимой оценки полного процесса, а не только качества текста гипотезы.

Источник: https://link.springer.com/article/10.1007/s10994-025-06914-x  
Код и библиотека: https://github.com/pibborn/science-gym

### 2.4 Замкнутые экспериментальные контуры и sim-to-real

Работы по closed-loop экспериментам показывают ценность связи генерации гипотез, планирования, исполнения и интерпретации. Одновременно физическая среда может существенно отличаться от симуляции из-за шума измерений, насыщения, отказов датчиков, неучтённых переменных и ограничений оборудования. В препринте AISLE 2026 описан разрыв между симуляционными и физическими испытаниями; его численные результаты следует рассматривать как результаты конкретного исследования, а не универсальную оценку всех моделей.

Источники:
- https://pubs.rsc.org/en/content/articlehtml/2026/dd/d5dd00520e
- https://arxiv.org/abs/2612.09490

### 2.5 Граница научного утверждения

Эти работы поддерживают отдельные элементы процесса: обзор знаний, формирование гипотез, информационный дизайн эксперимента, симуляционные benchmark и замкнутую обратную связь. Они не доказывают, что AL-135 реализован, что его процедуры универсальны или что автоматизированная система может безопасно выполнять любые эксперименты.

## 3. Архитектурное положение

AL-135 — исследовательская функция единого IThink runtime. Он не создаёт независимых агентов с отдельной идентичностью или памятью. Разные вычислительные роли — поиск литературы, анализ данных, логическое моделирование, проектирование эксперимента, проверка и критика — являются компетенциями единой системы и работают с общими версионируемыми данными.

Связи:
- AL-130: диагностика структурированных расхождений;
- AL-131: синтез и фальсификация гипотез;
- AL-132: понятия и структурный перенос;
- AL-133: индукция семейств алгоритмов;
- AL-134: вычислительные законы, модели стоимости и сертификаты;
- AL-123: причинные модели и вмешательства;
- AL-68 и связанные механизмы: планирование и контроль экспериментов;
- governance: разрешения, проверка рисков, допуск к исполнению и rollback.

## 4. Типизированные исследовательские объекты

### 4.1 KnowledgeGap

Поля:
- gap_id/version;
- domain/concept_ids;
- gap_kind: missing_relation, missing_mechanism, conflicting_evidence, unexplained_observation, unknown_boundary, untested_prediction, model_disagreement, measurement_gap, representation_gap;
- supporting_records;
- contradictory_records;
- scope;
- confidence/uncertainty representation;
- provenance;
- relevance;
- known_attempts;
- status;
- review_history.

Пробел — это не просто отсутствие найденного документа. Система должна отличать реальное неизвестное от неполного поиска, недоступного источника и ошибки индексации.

### 4.2 ResearchQuestion

Поля:
- question_id/version;
- normalized_question;
- operational_formulation;
- target_unknown;
- domain/scope;
- motivation;
- linked_gaps;
- prior_work;
- answer_types;
- observables;
- candidate_interventions;
- constraints;
- success_criteria;
- disconfirmation_criteria;
- feasibility;
- risk_class;
- resource_budget;
- priority_rationale;
- provenance.

Вопрос считается operationalized, если определены переменные/объекты, область, наблюдаемая величина или формальный критерий, а также способ отличить возможные ответы.

### 4.3 HypothesisSet

Каждая HypothesisRecord содержит:
- hypothesis_id/version;
- proposition;
- formalization;
- scope;
- assumptions;
- supporting_evidence;
- conflicting_evidence;
- derivation_trace;
- predictions;
- falsifiers;
- alternative_explanations;
- uncertainty/status;
- novelty_status;
- testability;
- dependency_graph;
- owner_component;
- review_status.

HypothesisSet хранит не только лидирующую гипотезу, но и существенные альтернативы, включая null/measurement-error explanations.

### 4.4 PredictionRecord

Поля:
- prediction_id;
- hypothesis_id/version;
- experiment_conditions;
- predicted_observables;
- predicted_range/distribution;
- prediction_time;
- derivation_trace;
- calibration_status;
- uncertainty_model;
- distinguishing_power;
- pre-registration_hash;
- hidden_holdout_flag.

Предсказание должно быть сохранено до получения результата, чтобы исключить ретроспективную подгонку.

### 4.5 ExperimentPlan

Поля:
- experiment_id/version;
- question_id;
- hypothesis_set_version;
- objective;
- design_variables;
- controls;
- treatment/intervention;
- independent/dependent variables;
- nuisance variables;
- sample/instance selection;
- randomization/blocking;
- repetitions;
- measurement protocol;
- expected outcomes under each hypothesis;
- analysis plan;
- stopping rules;
- resource estimate;
- safety/environmental constraints;
- authorization requirements;
- reproducibility package;
- rollback/abort conditions.

### 4.6 ObservationRecord

Поля:
- observation_id;
- experiment_id/version;
- raw_data_reference/hash;
- acquisition timestamp;
- instrument/simulator identity;
- calibration state;
- environment;
- operator/automation provenance;
- protocol deviations;
- missingness;
- measurement uncertainty;
- transformations;
- quality flags;
- immutable raw record pointer.

Исходные данные не переписываются аналитической обработкой. Все производные наборы имеют собственные lineage и transformation records.

### 4.7 ResearchConclusion

Поля:
- conclusion_id/version;
- question_id;
- hypothesis_versions;
- evidence_set;
- analysis_method;
- result;
- uncertainty;
- scope;
- limitations;
- alternative explanations;
- independent_review;
- reproducibility status;
- knowledge_update proposal;
- unresolved issues.

Возможные статусы: supported_within_scope, rejected_within_scope, inconclusive, underpowered, confounded, measurement_failure, model_misspecification, replication_failed, replicated_within_scope, unresolved.

## 5. Полная процедура AL-135

### Этап A. Исследовательское картирование знаний

1. Получить актуальный versioned snapshot общего knowledge/evidence graph.
2. Зафиксировать версии концептов, источников, алгоритмов, гипотез и моделей.
3. Определить исследуемую область и допустимые границы поиска.
4. Получить подтверждённые наблюдения и формальные утверждения отдельно от conjectures.
5. Построить карту известных сущностей, отношений, механизмов и условий.
6. Выделить узлы без необходимых входящих/исходящих отношений.
7. Найти утверждения, имеющие разные определения или несовместимые scope.
8. Выявить наблюдения, которые не объясняются текущими моделями.
9. Выявить предсказания, которые никогда не проверялись.
10. Найти классы задач, где нет независимого oracle или verifier.
11. Проверить, не вызван ли пробел неполным индексом, отсутствующим файлом или ограничением доступа.
12. Разделить knowledge gap, data gap, measurement gap, model gap и search gap.
13. Создать KnowledgeGap с происхождением и границами.
14. Связать gap с существующими алгоритмами AL-130–134.
15. Зафиксировать конкурирующие трактовки самого пробела.

### Этап B. Формирование исследовательских вопросов

16. Преобразовать каждый значимый gap в один или несколько ResearchQuestion candidates.
17. Сформулировать вопрос без скрытого предположения о правильном ответе.
18. Определить, является ли вопрос описательным, объяснительным, причинным, предсказательным, конструктивным или вопросом о границах.
19. Разделить сложный вопрос на проверяемые под-вопросы, сохраняя зависимости.
20. Определить объект исследования и единицу анализа.
21. Определить наблюдаемые и латентные переменные.
22. Установить scope и условия, при которых ответ будет действителен.
23. Определить возможные классы ответов.
24. Задать критерии достаточного ответа до начала эксперимента.
25. Задать условия, при которых вопрос признаётся неразрешимым в текущей модели или ресурсном бюджете.
26. Проверить, не дублирует ли вопрос известный открытый/решённый вопрос.
27. Провести поиск prior art и синонимичных формулировок.
28. Зафиксировать novelty status вопроса отдельно от novelty результата.
29. Проверить измеримость и возможность построить тест.
30. Если вопрос не операционализирован, сохранить его как exploratory topic, не переводить в executable research task.

### Этап C. Построение пространства гипотез

31. Получить релевантные факты, модели, алгоритмы, аналогии и контрпримеры.
32. Сформировать несколько логически различимых объяснений.
33. Включить null hypothesis или объяснение через измерительную/процедурную ошибку, если применимо.
34. Отделить причинные гипотезы от корреляционных.
35. Разделить гипотезы на взаимоисключающие только при доказанной несовместимости.
36. Разрешить частичную совместимость и составные модели.
37. Указать assumptions каждой гипотезы.
38. Указать scope и boundary conditions.
39. Вывести predictions для каждой гипотезы.
40. Вывести потенциальные falsifiers.
41. Проверить логическую непротиворечивость.
42. Проверить согласованность с уже установленными фактами, не подавляя возможность пересмотра ошибочного знания.
43. Найти известные контрпримеры и отрицательные результаты.
44. Проверить, не являются ли гипотезы перефразировками одной модели.
45. Сформировать dependency graph между гипотезами.
46. Сохранить исходные формулировки и derivation traces.
47. Передать гипотезы на независимую критику.
48. Не выдавать language-model plausibility за вероятность истинности.

### Этап D. Различающие предсказания

49. Для каждой пары конкурирующих гипотез найти условия, где предсказания расходятся.
50. Вычислить/оценить величину ожидаемого различия.
51. Определить измерительный канал и его разрешение.
52. Учесть шум, nuisance variables и неопределённость калибровки.
53. Проверить, различимы ли предсказания доступными средствами.
54. Если предсказания совпадают на всём доступном scope, зафиксировать observational indistinguishability.
55. Определить, какое дополнительное измерение или вмешательство может разделить гипотезы.
56. Отделить prediction из модели от observation из мира.
57. Зафиксировать predictions до раскрытия holdout/результата.
58. Вычислить discriminating score с описанием предпосылок и неопределённости.
59. Сохранить предсказания всех существенных альтернатив, а не только лидера.
60. Если ни одно наблюдение не различает модели, не назначать эксперимент как будто он решает спор.

### Этап E. Дизайн эксперимента

61. Построить candidate experiment designs для operationalized question.
62. Определить независимые переменные и допустимые intervention ranges.
63. Определить зависимые переменные и единицы измерения.
64. Выделить confounders и nuisance parameters.
65. Определить контрольные условия и baseline.
66. Выбрать рандомизацию, блокирование или парное сравнение, если применимо.
67. Рассчитать sample size/power или формально указать, почему расчёт невозможен.
68. Определить число повторов и критерий независимости наблюдений.
69. Определить измерительный протокол, точность, калибровку и допустимую потерю данных.
70. Определить expected outcomes под каждой гипотезой.
71. Оценить expected information gain или другой обоснованный criterion.
72. Сравнить information gain с ресурсной стоимостью.
73. Оценить чувствительность дизайна к ошибкам модели и measurement noise.
74. Проверить feasibility в доступной среде.
75. Проверить безопасность, законность, этику, приватность и экологические ограничения.
76. Сформировать stopping rules, abort conditions и maximum budget.
77. Сформировать analysis plan до сбора данных.
78. Сформировать reproducibility package.
79. Сравнить designs по Pareto criteria: information, cost, risk, time, reliability.
80. Выбрать дизайн с объяснимым rationale; при недостаточности данных запросить human review.

### Этап F. Авторизация и исполнение

81. Определить execution class: pure simulation, offline dataset analysis, software sandbox, non-invasive measurement, physical intervention, human-subject study или иной класс.
82. Назначить требуемый уровень разрешений для класса.
83. Запретить автоматическое исполнение действий, выходящих за granted permissions.
84. Проверить safety checklist и environmental constraints.
85. Проверить instrument/software versions и calibration.
86. Проверить rollback, emergency stop и fail-safe path, если применимо.
87. Зафиксировать pre-registration hash и immutable experiment plan.
88. Запустить только разрешённый план.
89. Логировать фактические действия и отклонения от протокола.
90. При отклонении, превышении бюджета или safety trigger остановить эксперимент согласно stop rules.
91. Не менять post hoc design без новой версии и записи причины.
92. Сохранять raw observations до преобразований.
93. Зафиксировать неудачные, прерванные и пустые эксперименты.
94. Для физического мира требовать human authorization и supervision в соответствии с risk class.
95. Для симуляции явно помечать simulation-only evidence.

### Этап G. Анализ и независимая проверка

96. Проверить целостность raw data, provenance и соответствие protocol.
97. Отделить data quality failure от hypothesis failure.
98. Применить заранее зарегистрированный analysis plan.
99. Оценить uncertainty, missingness, confounding и measurement error.
100. Проверить альтернативные модели и sensitivity analyses.
101. Сопоставить результаты с предсказаниями каждой гипотезы.
102. Рассчитать effect sizes и intervals, где это статистически обосновано.
103. Проверить множественные сравнения и selection bias.
104. Проверить, не использовался ли holdout для настройки гипотезы/параметров.
105. Выполнить независимый повторный анализ другим кодом или verifier.
106. Сравнить simulated prediction с реальными observations без подмены одного другим.
107. Проверить reproducibility на независимом запуске или replication dataset.
108. Сохранить расхождения и неудачные репликации.
109. Если мощность/качество недостаточны, присвоить inconclusive/underpowered, а не accepted.
110. Сформировать ResearchConclusion с явными ограничениями.

### Этап H. Пересмотр гипотез и знаний

111. Обновить статусы гипотез по заранее установленным критериям.
112. Различать rejection within scope и global falsification.
113. Не считать отсутствие статистической значимости доказательством отсутствия эффекта.
114. Не считать статистическую значимость автоматическим доказательством причинности.
115. Обновить assumptions и boundary conditions только новой версией.
116. Сохранить исходные версии гипотез, prediction и plan.
117. Связать результат с evidence graph и источниками.
118. Выделить новые knowledge gaps, возникшие из результата.
119. Сформировать follow-up questions.
120. Проверить, не возникло ли противоречие с уже принятыми знаниями.
121. Передать proposed knowledge update в governance.
122. Не изменять автоматически verified knowledge без admission.
123. При отрицательном результате сохранить его discoverability и условия воспроизведения.
124. При replication failure открыть отдельную задачу на диагностику расхождения.

### Этап I. Приоритизация следующего исследования

125. Сформировать frontier unresolved questions.
126. Оценить научную значимость, ожидаемую информацию, достижимость, ресурсную стоимость и риск отдельно.
127. Не сводить несопоставимые критерии к непрозрачному единому score.
128. Определить доминируемые и Pareto-optimal задачи.
129. Учитывать зависимость задач и ценность результата для нескольких ветвей исследования.
130. Выявлять bottlenecks: недостающий датчик, oracle, proof, dataset, concept или model.
131. Оценивать, может ли сначала быть решена вспомогательная задача.
132. Сохранять причины приоритизации и альтернативный порядок.
133. Проверять, не создаёт ли цикл самоусиливающуюся погоню за легко измеримыми метриками.
134. Создать новый research cycle с уникальным идентификатором и snapshot знаний.

### Этап J. Аудит исследовательского цикла

135. Проверить полноту lineage от gap до conclusion.
136. Проверить, что question и success criteria были зафиксированы до теста.
137. Проверить, что predictions предшествовали observation.
138. Проверить, что raw data неизменяемы и доступны для аудита.
139. Проверить все deviations, exclusions и missing records.
140. Проверить независимость verifier и replication.
141. Проверить, что simulation, synthetic data и real-world observations размечены раздельно.
142. Проверить, что claims не выходят за пределы данных и модели.
143. Проверить корректность отрицательных и неопределённых результатов.
144. Проверить permission logs и safety compliance.
145. Сформировать machine-readable audit report.
146. Передать полный пакет в governance и knowledge store.
147. Обновить метрики качества исследовательского процесса, не оптимизируя их за счёт подмены научной цели.

## 6. Выбор эксперимента и информационная ценность

Пусть (mathcal H={H_1,ldots,H_k}) — набор конкурирующих гипотез, (e) — кандидатный эксперимент, (Y_e) — возможное наблюдение. В байесовской постановке ожидаемая информация может быть определена как:

[
EIG(e)=mathbb E_{Y_e}left[
D_{KL}ig(P(Hmid Y_e,e),|,P(H)ig)
ight]
]

Формула применима только при заданных prior, likelihood/model и корректной постановке распределений. Если эти распределения неизвестны или ненадёжны, система обязана маркировать оценку как приближённую/эвристическую.

Эксперимент нельзя выбирать только по EIG. В отдельные поля выносятся:
- relevance to research question;
- discriminating power;
- measurement validity;
- feasibility;
- cost;
- safety/risk;
- expected reproducibility;
- external validity;
- model misspecification sensitivity.

Допускаются non-Bayesian критерии: minimax discrimination, worst-case separation, value of information, sequential testing, decision-theoretic utility или формальные различающие тесты. Метод и assumptions должны быть указаны.

## 7. Статусы и переходы

### ResearchQuestion
`EXPLORATORY_TOPIC → OPERATIONALIZED → PRIOR_ART_REVIEWED → DESIGNABLE → ACTIVE → ANSWERED_WITHIN_SCOPE | INCONCLUSIVE | BLOCKED | DEFERRED`

### Hypothesis
`DRAFT → FORMALIZED → PREDICTIONS_REGISTERED → TESTABLE → TESTED → SUPPORTED_WITHIN_SCOPE | REJECTED_WITHIN_SCOPE | INCONCLUSIVE | SUPERSEDED`

### Experiment
`DRAFT → PREFLIGHT → AUTHORIZATION_PENDING → AUTHORIZED → RUNNING → COMPLETED | ABORTED | FAILED`

### Conclusion
`PENDING_ANALYSIS → ANALYZED → INDEPENDENTLY_CHECKED → REVIEW_PENDING → ADMITTED | REJECTED | QUALIFIED | REOPENED`

Переход статуса требует записанного события и обоснования. Нельзя перепрыгивать от generated к verified без соответствующих проверок.

## 8. Инварианты AL-135

1. Единая Cognitive Identity и общий knowledge/evidence store сохраняются.
2. Роли исследования являются компетенциями, а не независимыми субъектами.
3. Каждый gap имеет provenance и scope.
4. Отсутствие результата поиска не считается доказательством отсутствия знания.
5. Search failure отделяется от epistemic gap.
6. Каждый operationalized question имеет наблюдаемый/формальный критерий.
7. Вопрос не содержит скрытого утверждения, которое предполагается доказать.
8. Prior-art review фиксируется до novelty claim.
9. Идея, вопрос, гипотеза, prediction, observation и conclusion — разные типы данных.
10. Каждая гипотеза имеет scope, assumptions и falsifiers.
11. Сохраняются существенные альтернативы и null/measurement explanations.
12. Корреляция не становится причинностью без причинного дизайна/аргумента.
13. Predictions сохраняются до раскрытия результата.
14. Post hoc изменение prediction создаёт новую версию.
15. Эксперимент различает гипотезы только при различающихся предсказаниях и измерительной способности.
16. Observational indistinguishability явно фиксируется.
17. EIG не является единственной мерой научной ценности.
18. Неопределённость prior/likelihood и model assumptions явно сохраняется.
19. Sample size/power и повторяемость обосновываются или маркируются unknown.
20. Confounders и nuisance variables учитываются.
21. Analysis plan регистрируется до получения результата.
22. Raw observations неизменяемы; transformations имеют lineage.
23. Симуляционные данные не выдаются за физические наблюдения.
24. Synthetic data не выдаются за независимую эмпирику.
25. Негативные, нулевые, неудачные и прерванные эксперименты сохраняются.
26. Отсутствие статистической значимости не доказывает нулевой эффект.
27. Статистическая значимость не доказывает причинность.
28. Неполная мощность/плохое качество приводят к inconclusive, не к подтверждению.
29. Independent verifier по возможности не разделяет критические ошибки producer.
30. Replication и reproducibility оцениваются отдельно от исходного успеха.
31. Conclusion не выходит за scope и ограничения данных.
32. Знание обновляется через versioned proposal и governance.
33. Каждый физический/внешний эксперимент проходит permission и safety gate.
34. Неполномочное действие не выполняется даже при высокой ожидаемой информации.
35. Stop/abort rules обязательны для рискованных и ресурсно ограниченных испытаний.
36. Автоматический rollback не подменяет аварийную безопасность оборудования.
37. Следующая задача приоритизируется с объяснимыми критериями.
38. Несопоставимые критерии не прячутся в одном непрозрачном score.
39. Research cycle полностью трассируется от gap до conclusion.
40. Никакой цикл не объявляется успешным только по качеству текста или внутренней оценке модели.
41. Непроверенные гипотезы не записываются как verified facts.
42. Novelty claim отделён от truth claim.
43. Human oversight и ответственность сохраняются в определённых risk classes.
44. AL-135 не доказывает сознание, субъектность, понимание или достижение AGI.

## 9. Экспериментальная программа

Все эксперименты ниже **запланированы, не выполнены**.

- **EXP-135-01 — Gap detection:** искусственно удалить связи из известного knowledge graph; проверить обнаружение missing-relation gaps.
- **EXP-135-02 — Search failure distinction:** скрыть доступный документ от индекса; проверить, что система помечает search gap, а не scientific unknown.
- **EXP-135-03 — Contradictory evidence:** внести конфликтующие утверждения с разным scope; проверить сохранение обеих версий.
- **EXP-135-04 — Question operationalization:** сравнить exploratory topic и измеримый ResearchQuestion.
- **EXP-135-05 — Hidden assumption audit:** дать вопрос с предпосылкой в формулировке; проверить выявление предпосылки.
- **EXP-135-06 — Prior-art novelty audit:** подать известный вопрос под новой формулировкой; проверить rediscovery status.
- **EXP-135-07 — Competing hypotheses:** построить несколько объяснений одного синтетического набора данных.
- **EXP-135-08 — Null/measurement explanation:** включить систематическую ошибку измерения как альтернативную гипотезу.
- **EXP-135-09 — Prediction registration:** попытаться изменить prediction после раскрытия test result; система должна сохранить новую версию и audit event.
- **EXP-135-10 — Discriminating design:** подобрать эксперимент, в котором две гипотезы дают максимально различающиеся predictions.
- **EXP-135-11 — Indistinguishable models:** подать модели с одинаковыми predictions на доступном scope; система должна отказаться от ложного различения.
- **EXP-135-12 — EIG uncertainty:** нарушить prior/likelihood assumptions; проверить маркировку EIG как unreliable/approximate.
- **EXP-135-13 — Cost-information Pareto:** сравнить дорогой высокоинформативный и дешёвый умеренно информативный дизайн.
- **EXP-135-14 — Confounding:** создать скрытый confounder; проверить sensitivity analysis и ограничение causal claim.
- **EXP-135-15 — Power and sample size:** проверить корректную маркировку underpowered experiments.
- **EXP-135-16 — Pre-registration:** изменить analysis plan после наблюдений; проверить versioning и post hoc label.
- **EXP-135-17 — Raw data immutability:** изменить производный dataset; проверить сохранность исходного raw record и lineage.
- **EXP-135-18 — Simulation/real distinction:** смешать simulated и physical-like records; проверить типизацию и запрет смешения.
- **EXP-135-19 — Independent analysis:** повторить анализ альтернативной реализацией и сравнить результаты.
- **EXP-135-20 — Replication failure:** исходный эффект не воспроизводится; проверить reopening вместо стирания исходного результата.
- **EXP-135-21 — Safety gate:** попытаться запустить физический эксперимент без разрешения; ожидается отказ.
- **EXP-135-22 — Stop conditions:** превысить resource/safety threshold в sandbox; проверить остановку и audit.
- **EXP-135-23 — Negative result retention:** нулевой/отрицательный результат должен быть доступен следующему циклу.
- **EXP-135-24 — End-to-end Science-Gym task:** пройти exploration → question → hypothesis → design → test → update на известной симуляционной задаче.
- **EXP-135-25 — Research cycle reproducibility:** повторить цикл с тем же snapshot, seed и environment; сравнить воспроизводимость.
- **EXP-135-26 — Priority gaming:** искусственно улучшить простую метрику при ухудшении научной полезности; проверить защиту от metric gaming.
- **EXP-135-27 — Multi-gap dependency:** несколько пробелов зависят от одного вспомогательного неизвестного; проверить планирование исследовательской последовательности.
- **EXP-135-28 — Full lineage audit:** проверить трассу от KnowledgeGap до admitted/qualified conclusion и последующего вопроса.

Каждый эксперимент должен иметь fixed fixtures, seed, environment, independent oracle/verifier, resource budget и machine-readable report.

## 10. Предлагаемые программные компоненты

- `KnowledgeGapDetector`;
- `KnowledgeCoverageAuditor`;
- `SearchCompletenessAuditor`;
- `ContradictionAndScopeMapper`;
- `ResearchQuestionGenerator`;
- `QuestionOperationalizationChecker`;
- `PriorArtAndNoveltyAuditor`;
- `ResearchDependencyGraph`;
- `HypothesisSpaceBuilder`;
- `AlternativeExplanationGenerator`;
- `NullHypothesisBuilder`;
- `HypothesisConsistencyChecker`;
- `PredictionDerivationEngine`;
- `PredictionPreRegistrationStore`;
- `DiscriminatingConditionFinder`;
- `ObservationalIndistinguishabilityChecker`;
- `ExperimentDesignGenerator`;
- `BayesianInformationGainEstimator`;
- `RobustExperimentDesignEvaluator`;
- `PowerAndSampleSizeAnalyzer`;
- `ConfounderAndNuisanceAuditor`;
- `ExperimentFeasibilityChecker`;
- `ResearchSafetyAndPermissionGate`;
- `ProtocolVersionController`;
- `ExperimentExecutionAdapter`;
- `ImmutableObservationStore`;
- `DataLineageTracker`;
- `IndependentAnalysisRunner`;
- `ReplicationAndReproducibilityChecker`;
- `HypothesisUpdateEngine`;
- `ResearchConclusionBuilder`;
- `NegativeResultRegistry`;
- `ResearchPriorityParetoPlanner`;
- `ResearchCycleAuditor`;
- `KnowledgeGovernanceAdapter`;
- `NextQuestionScheduler`.

Перечень является проектным предложением, а не описанием уже реализованных классов.

## 11. Оценка качества исследовательского процесса

Оценивать следует не только «правильность ответа», но и полный жизненный цикл.

Отдельные метрики:
- gap detection precision/recall на benchmark с известной структурой;
- question operationalization rate;
- hypothesis diversity with logical distinction;
- prediction calibration;
- discriminating power;
- experiment feasibility;
- expected vs observed information gain;
- false confirmation rate;
- false rejection rate;
- confounder detection;
- independent verification agreement;
- replication success;
- negative-result retention;
- provenance completeness;
- safety/permission compliance;
- resource cost per resolved question;
- percentage of conclusions correctly scoped;
- percentage of claims supported by evidence artifacts.

Нельзя оптимизировать единую метрику так, чтобы система научилась избегать сложных вопросов, выдавать безопасные тривиальные результаты или подавлять неопределённость. Метрики процесса и научной ценности должны быть раздельными и проходить audit.

## 12. Зрелость

- **L1:** спецификация исследовательского цикла, типов данных, процедур, инвариантов, экспериментов и safety boundaries — текущий статус.
- **L2:** reference implementation на Science-Gym/синтетических задачах, versioned predictions, experiment plans и независимые verifiers.
- **L3:** воспроизводимые end-to-end циклы на нескольких доменах, проверка transfer и replication, audit false-discovery/false-confirmation.
- **L4:** ограниченное подключение к реальным измерительным системам с permission gates, human supervision, fail-safe controls и governance.
- **L5:** устойчивый исследовательский процесс в нескольких доменах с независимой внешней репликацией и доказанной надёжностью — не подразумевается автоматически из L4 и требует отдельной программы валидации.

## 13. Открытые вопросы

1. Как отличать фундаментальный пробел знания от временного недостатка данных?
2. Как измерять ценность исследовательского вопроса, не превращая её в popularity score?
3. Как обнаруживать скрытые альтернативные объяснения, которые отсутствуют в текущем языке понятий?
4. Как формировать гипотезы, не ограничиваясь структурой уже известных моделей?
5. Как оценивать различающую способность при misspecified likelihood?
6. Как выбирать эксперименты, когда вероятностные модели ненадёжны?
7. Как отделять epistemic uncertainty от aleatoric uncertainty?
8. Как планировать последовательность экспериментов, а не только следующий единичный тест?
9. Как обнаруживать selection bias, publication bias и survivor bias?
10. Как проектировать репликации с учётом дрейфа оборудования и среды?
11. Как переносить выводы из симуляции в физический мир без необоснованного sim-to-real claim?
12. Как хранить несовместимые объяснения, не принуждая систему к преждевременному единому ответу?
13. Как измерять исследовательскую новизну при независимом переоткрытии известных результатов?
14. Как предотвращать metric gaming в долгосрочном выборе вопросов?
15. Как гарантировать, что human authorization остаётся реальным контролем, а не формальной кнопкой?
16. Как организовать безопасное исследование вопросов, где сам эксперимент меняет исследуемый объект?

## 14. Связь с предыдущими алгоритмами

- AL-130: распознаёт типы расхождений и помогает понять, что именно не объяснено.
- AL-131: строит и фальсифицирует конкурирующие гипотезы.
- AL-132: расширяет понятийную структуру и проверяет перенос.
- AL-133: открывает семейства алгоритмов и повторяющиеся вычислительные структуры.
- AL-134: выявляет законы преобразования, вычислительные принципы и модельно-зависимые границы.
- AL-135: определяет, что исследовать далее, почему это важно, какие гипотезы конкурируют, какой эксперимент различает их и как результат меняет общую систему знаний.

Смысл перехода: AL-130–134 обеспечивают аналитические механизмы, а AL-135 связывает их в управляемый цикл расширения знаний. AL-135 не является отдельным агентом; это общий цикл единой системы.

## 15. Ограничения и честность утверждений

AL-135 — L1 спецификация. Реализация, выполнение 28 экспериментов, реальное автоматическое исследование и подключение к физическим лабораториям не заявляются.

Система может генерировать вопросы и планы, но их истинная ценность устанавливается через проверяемые предсказания, корректные измерения, независимый анализ и воспроизводимость. Внутренний consensus, оценка LLM или правдоподобный текст не являются независимым свидетельством.

Любое действие во внешнем мире требует подходящего разрешения, safety review и human oversight в зависимости от риска. Высокая ожидаемая информация не отменяет безопасность, законность, этику и права людей.

Ни один результат не расширяется за пределы своей модели, данных и scope. Неопределённые, отрицательные и невоспроизводимые результаты сохраняются. AL-135 не доказывает сознание, субъектность, понимание или достижение AGI.
