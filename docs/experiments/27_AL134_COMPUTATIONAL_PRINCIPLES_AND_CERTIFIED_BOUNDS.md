# AL-134 — Открытие вычислительных принципов, законов преобразования и границ алгоритмического поиска

**Идентификатор:** AL-134  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — процедурная спецификация; реализация и эксперименты не заявлены.  
**Связи:** AL-07, AL-11, AL-22, AL-23, AL-26, AL-37, AL-40, AL-57–58, AL-67–76, AL-81–86, AL-108, AL-115–116, AL-123, AL-129–133.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Назначение:** исследовать пространство вычислительных процедур и открывать проверяемые общие принципы: законы композиции и преобразования, симметрии, инварианты, декомпозиции, эквивалентности, вычислительные верхние/нижние оценки и ограничения поиска. Формировать сертификаты, позволяющие независимо проверить найденные алгоритмы и границы.

## 1. Исследовательская постановка

AL-133 обнаруживает общие структуры алгоритмов и строит семейства процедур. AL-134 поднимает вопрос на следующий уровень: какие общие математические и вычислительные принципы объясняют, почему целые классы алгоритмов работают, когда преобразование сохраняет результат, когда задачу можно декомпозировать, как меняется стоимость вычисления и какие ограничения невозможно обойти в заданной модели.

Цель — не каталог эвристик, а versioned библиотека принципов с явной семантикой, предпосылками, доказательными обязательствами и границами применимости.

Система должна исследовать:
- законы композиции, ассоциативности, коммутативности, идемпотентности и дистрибутивности там, где они имеют точную семантику;
- симметрии входов, состояний, графов и операций;
- инварианты при последовательностях преобразований;
- допустимые декомпозиции задач и условия объединения локальных решений;
- эквивалентные преобразования программ и вычислительных представлений;
- преобразования, сохраняющие наблюдаемый результат, но меняющие стоимость;
- верхние оценки сложности, построенные конструктивным алгоритмом;
- нижние оценки, выведенные из модели вычислений, редукций, adversary arguments, counting или других допустимых методов;
- сертификаты корректности, оптимальности, приближённости или невозможности улучшения;
- ограничения самого пространства поиска: грамматики, моделей стоимости, доказательных систем, вычислительных ресурсов;
- различие между неизвестным алгоритмом, отсутствующим алгоритмом в заданной грамматике и доказанной невозможностью алгоритма в формальной модели.

**Вычислительный принцип** — формальное утверждение о классе объектов, процедур или преобразований, снабжённое областью применимости, предпосылками, семантикой, выводом/доказательством либо честно обозначенным эмпирическим статусом.

**Закон преобразования** — утверждение, что операция или последовательность операций сохраняет заданное свойство/наблюдаемое поведение при перечисленных условиях.

**Граница вычислимости/сложности** — доказанная оценка относительно определённой модели вычислений, входного размера, ресурсов, uniformity и допустимых операций. Она не переносится автоматически на другую модель.

**Сертификат** — артефакт, который проверяющая сторона может проверить по явно заданной процедуре; сертификат не сильнее soundness и предпосылок своего verifier.

AL-134 не обещает открыть универсальные законы всего вычисления, решить P vs NP, доказать абсолютную оптимальность или установить невозможность за пределами формально заданной модели.

## 2. Научные основания и исследовательские источники

### 2.1 Точное открытие символических уравнений

Gec, Džeroski и Todorovski, *Discovery of Exact Equations via Computing the Gröbner Basis*, Machine Learning (2026), формулируют открытие точных уравнений через вычисление vanishing ideal наблюдаемых данных и Gröbner bases; работа сообщает эксперименты на более чем 30 000 целочисленных последовательностей OEIS. Это мотивирует AL-134 отделять точные символьные закономерности от приближённых регрессий, фиксировать домен коэффициентов и требовать независимой проверки найденного равенства.

Источник: https://link.springer.com/article/10.1007/s10994-026-07112-z

### 2.2 Сертифицированное открытие алгоритмов

Работа 2026 года *From P ≟ NP to Practice: Description Complexity and Certificate-First Algorithm Discovery for Hard Problems* предлагает certificate-first perspective: кандидаты для сложных задач должны сопровождаться независимо проверяемыми доказательствами, например proof logs для SAT и dual bounds для оптимизации. Это позиционная/обзорная работа, а не доказательство универсального метода открытия алгоритмов. Для AL-134 она мотивирует разделение discovery engine и verifier.

Источник: https://www.mdpi.com/2227-7390/14/1/41

### 2.3 Эквивалентность программ с контрпримерным уточнением

Работа FMCAD 2026 *Synthesis with Counterexample Guided Observational Equivalence Graphs* описывает ObsEGraphs и CoGS: группировку программ по наблюдательной эквивалентности с последующим уточнением наблюдениями и bounded sound/complete search в заданном ограничении размера. Это мотивирует хранить классы эквивалентности как scope-bounded, а не объявлять глобальную эквивалентность по конечному набору примеров.

Источник: https://steuwer.info/files/publications/2026/FMCAD-2026.pdf

### 2.4 Алгоритмическая информация и пределы поиска

Результаты по Kolmogorov complexity напоминают, что кратчайшая программа в общем случае не вычислима; практический поиск всегда зависит от представления, языка программ, бюджета и критериев оценки. Работа *Algebraic Barriers to Halving Algorithmic Information Quantities in Correlated Strings* демонстрирует конкретные невозможностные результаты для заявленной постановки. Для AL-134 это основание не считать структурную компрессию универсальной операцией и явно хранить условия theorem scope.

Источник: https://drops.dagstuhl.de/entities/document/10.4230/LIPIcs.MFCS.2025.84

### 2.5 Новые lower bounds в ограниченных моделях

ECCC Report 311 (2026) исследует верхние и нижние оценки сложности sigmoid neural networks для Boolean functions при конкретных ограничениях на глубину и веса. Это пример корректного способа формулировать lower bounds: указать модель, параметры, функцию и асимптотические условия, а не говорить «алгоритм невозможен вообще».

Источник: https://eccc.weizmann.ac.il/report/2026/311/download/

### 2.6 Ограничения переноса

Научные публикации подтверждают существование методов символьного открытия, program synthesis, certificate checking и lower-bound reasoning. Они не подтверждают реализацию AL-134 и не дают основания переносить доказательства между моделями без отдельной формализации.

## 3. Архитектурное положение

AL-134 — функция единого IThink runtime. Он использует:
- AL-132 для понятий, типизированных структур и междоменных отображений;
- AL-133 для алгоритмических семейств и метаопераций;
- AL-123 для причинных утверждений и intervention semantics;
- AL-130/131 для диагностики расхождений и фальсификации гипотез;
- AL-68 для управления экспериментами;
- AL-71/72 и governance для версионирования и admission;
- общий workspace, knowledge store, provenance, resource budget и audit trail.

Ни один исследовательский worker не обладает отдельной памятью, целями или правом менять активные алгоритмы. Результаты всех workers объединяются в общий evidence graph.

## 4. Объекты и типизированные данные

### 4.1 ComputationalProblem

Поля:
- problem_id/version;
- input_domain;
- output_domain;
- relation_or_objective;
- valid_input_constraints;
- correctness_condition;
- optimization_objective;
- resource_metric;
- input_size_definition;
- model_id;
- environment;
- oracle_id/provenance;
- known_bounds;
- unresolved_assumptions.

### 4.2 ComputationalModel

Обязательные поля:
- model_id/version;
- primitive_operations;
- operation_costs;
- memory_model;
- parallelism_model;
- precision/numeric semantics;
- input/output representation;
- uniformity assumptions;
- randomization assumptions;
- communication/storage assumptions;
- allowed side effects;
- observability;
- model scope.

Модель не является «реальным компьютером вообще». Каждое утверждение о сложности привязано к этой модели и её cost semantics.

### 4.3 TransformationLawCandidate

Поля:
- law_id/version;
- left_expression/right_expression;
- domain and types;
- preconditions;
- preserved_observables;
- state/effect conditions;
- proof sketch/formal proof;
- counterexamples;
- source derivation;
- verifier;
- evidence class;
- applicability scope;
- status.

### 4.4 InvariantCandidate

Поля:
- invariant_id;
- state/property predicate;
- transition relation;
- initialization condition;
- preservation obligation;
- domain restrictions;
- proof/evidence;
- counterexample;
- dependency laws.

### 4.5 ComplexityBoundCandidate

Поля:
- problem_id;
- model_id;
- input_size_definition;
- bound_kind: upper, lower, tight, approximation, parameterized;
- asymptotic expression;
- constants/thresholds;
- assumptions;
- algorithm or adversary/construction;
- proof method;
- proof artifact;
- independent verifier;
- theorem scope;
- open gaps.

### 4.6 AlgorithmicPrincipleCandidate

Содержит canonical definition, operational interpretation, affected problem classes, prerequisites, derived laws, counterexamples, algorithm families, complexity consequences, proof/evidence links, unresolved questions, version lineage и admission status.

### 4.7 CertificateRecord

Содержит certificate_kind, problem/model/spec versions, artifact hash, producer, verifier identity/version, verifier input, verification result, assumptions, resource usage, failure diagnostics и reproducibility metadata.

Статусы сертификата:
- `CERTIFICATE_MISSING`;
- `CERTIFICATE_UNCHECKED`;
- `CERTIFICATE_REJECTED`;
- `CERTIFICATE_VERIFIED_WITHIN_MODEL`;
- `VERIFIER_ASSUMPTIONS_OPEN`;
- `CERTIFICATE_SCOPE_MISMATCH`.

## 5. Процедура AL-134

### Этап A. Фиксация задачи и модели

1. Получить ComputationalProblem или явно сформулированную задачу открытия принципа.
2. Определить, ищется ли закон преобразования, инвариант, симметрия, декомпозиция, алгоритм, верхняя оценка, нижняя оценка или сертификат.
3. Разделить discovery, verification, optimization и impossibility claims.
4. Зафиксировать входной домен, выходной домен и допустимые входы.
5. Определить наблюдаемый результат и семантику эквивалентности.
6. Выбрать ComputationalModel и перечислить primitive operations.
7. Зафиксировать cost model: время, память, коммуникации, число операций, точность, энергозатраты или иной ресурс.
8. Уточнить, какие ресурсы считаются одновременно и какие исключаются.
9. Определить входной параметр размера и способ его измерения.
10. Зафиксировать assumptions и неизвестные.
11. Определить baseline algorithm и доказанные/измеренные bounds.
12. Установить критерии принятия кандидата до просмотра holdout.
13. Зафиксировать seed, версии грамматики, solver, verifier и среды.
14. Если модель недостаточно определена, вернуть MODEL_UNDERSPECIFIED и не формулировать bound.

### Этап B. Анализ операций и законов

15. Получить typed operation catalog из AL-133 и внешних спецификаций.
16. Проверить семантику каждой операции и единицы стоимости.
17. Извлечь композиционные схемы и правила подстановки.
18. Сформировать кандидаты associativity, commutativity, idempotence, distributivity и identity только для подходящих типов операций.
19. Не переносить алгебраический закон между операциями с различной семантикой.
20. Проверить влияние побочных эффектов, порядка вычислений, округления и исключений.
21. Сформировать transformation candidates: fusion, deforestation, decomposition, memoization, batching, symmetry reduction, common-subexpression elimination и другие — без предположения об их универсальной полезности.
22. Для каждого преобразования задать точную область допустимых входов.
23. Определить множество наблюдаемых величин: результат, trace, exceptions, state, resource profile.
24. Определить, какая эквивалентность требуется: extensional, observational, trace, cost-preserving или refinement.
25. Создать различающие примеры, на которых конкурирующие семантики расходятся.
26. Проверить кандидат на исходных алгоритмах и отрицательных случаях.
27. Сформировать proof obligations для каждого закона.
28. Сохранить закон как candidate до независимой проверки.

### Этап C. Обнаружение инвариантов и симметрий

29. Определить состояние системы и transition relation.
30. Выделить предполагаемое свойство P(state).
31. Проверить P на допустимых начальных состояниях.
32. Сформулировать preservation obligation: P(s) и T(s,s') влекут P(s').
33. Проверить все переходы, включая error/exception transitions, если они входят в scope.
34. Для конечных пространств выполнить исчерпывающую проверку, если она действительно полна.
35. Для бесконечных пространств потребовать индуктивное доказательство или обозначить эмпирический статус.
36. Найти симметрии через группу преобразований либо явно заданное отношение эквивалентности.
37. Проверить, сохраняют ли преобразования задачу, ограничения, objective и наблюдаемый результат.
38. Не считать permutation symmetry доказанной по нескольким случайным перестановкам.
39. Выявить symmetry breaking: ограничения, границы, порядок, внешние эффекты.
40. Сформировать quotient/reduced state space только при доказанном сохранении интересующего свойства.
41. Оценить стоимость построения quotient и проверки representative states.
42. Сохранить counterexamples и точные условия отказа.

### Этап D. Декомпозиция и композиция задач

43. Выявить candidate partition входа, состояния или графа зависимостей.
44. Построить dependency graph между частями.
45. Определить независимые, слабо связанные и глобально связанные компоненты.
46. Сформулировать локальные задачи и интерфейсы.
47. Определить условия, при которых локальные результаты достаточны для глобального решения.
48. Проверить boundary conditions между компонентами.
49. Определить, требуется ли обмен состоянием, сообщениями, границами или сертификатами.
50. Сформулировать composition theorem candidate.
51. Проверить, что локальная оптимальность не подменяет глобальную оптимальность без доказательства.
52. Выявить задачи, где взаимодействие частей делает декомпозицию некорректной или неэффективной.
53. Сравнить стоимость решения частей плюс стоимость объединения с baseline.
54. Проверить параллельную декомпозицию отдельно от логической независимости.
55. Сохранить случаи negative decomposition и условия их возникновения.

### Этап E. Открытие верхних оценок

56. Получить конструктивный алгоритм A для задачи.
57. Доказать, что A возвращает допустимый результат на всех входах scope.
58. Вывести recurrence/operation count по input size.
59. Проверить базовые случаи и индукционный переход.
60. Учесть стоимость всех операций по выбранной модели.
61. Учесть память, коммуникацию, precision и initialization, если входят в ресурс.
62. Получить upper bound из доказанного анализа, а не только benchmark timings.
63. Отдельно выполнить эмпирическое измерение и оценить соответствие модели.
64. Сохранить constants, thresholds, asymptotic conditions и скрытые предположения.
65. Проверить граничные размеры и adversarial inputs.
66. Создать machine-checkable proof artifact, когда поддерживается выбранной системой доказательств.

### Этап F. Открытие нижних оценок и ограничений

67. Зафиксировать точную ComputationalModel и семейство допустимых алгоритмов.
68. Определить, что считается ресурсом и как он измеряется.
69. Выбрать применимый proof method: counting, adversary, information/communication arguments, reductions, indistinguishability, circuit arguments, algebraic methods или иное.
70. Проверить, что метод действительно применим к выбранной модели.
71. Сформулировать lower-bound theorem candidate с кванторами и параметрами.
72. Проверить, не исключает ли модель алгоритмы, которые пользователь намеревался учитывать.
73. Построить hard instances или adversarial family.
74. Доказать, что каждый допустимый алгоритм в модели обязан расходовать заявленный ресурс.
75. Проверить uniformity/non-uniformity distinctions.
76. Проверить randomized/deterministic distinctions и вероятность ошибки.
77. Проверить влияние advice, preprocessing, data structures, parallelism и memory.
78. Проверить reduction correctness и преобразование размеров.
79. Сохранить proof gaps и не завершённые аргументы.
80. Если доказательства нет, сформировать conjecture или empirical lower-bound evidence, а не impossibility theorem.
81. Указать, что нижняя оценка ограничена выбранной моделью, а не всеми мыслимыми вычислительными системами.

### Этап G. Сертификаты и независимая проверка

82. Определить вид сертификата, соответствующий задаче: witness, proof log, dual solution, invariant proof, equivalence proof, approximation ratio certificate или иной.
83. Отделить producer от verifier.
84. Проверить, что verifier не повторяет ту же потенциально ошибочную логику producer.
85. Зафиксировать формат сертификата и canonical serialization.
86. Проверить hash и provenance всех входных артефактов.
87. Проверить, что сертификат относится к точной версии problem/model/spec.
88. Запустить verifier на независимом окружении.
89. Зафиксировать verifier version, runtime, result и diagnostics.
90. Проверить негативные/повреждённые сертификаты.
91. Проверить, что verifier отвергает сертификат с изменённым входом.
92. Проверить resource bounds самого verifier.
93. Не считать сертификат доказательством за пределами его checker и assumptions.
94. Сформировать CertificateRecord и привязать его к evidence graph.

### Этап H. Контрпримерное уточнение и исследование границ

95. Получить counterexamples от verifier, tests, solver или adversarial search.
96. Минимизировать контрпример с сохранением причины нарушения.
97. Определить, опровергает ли он law, implementation, scope или только конкретную conjecture.
98. Обновить версию кандидата и applicability boundary.
99. Сохранить предыдущую формулировку и все результаты.
100. Проверить альтернативные законы, совместимые с наблюдениями.
101. Искать boundary cases на границах параметров.
102. Разделять counterexample, unknown case и unsupported domain.
103. Проверять, не был ли контрпример порождён ошибкой измерения или oracle.
104. Не удалять неудобные результаты как outliers без отдельного основания.
105. При отсутствии контрпримеров не утверждать доказанность.

### Этап I. Оценка стоимости и поиск улучшений

106. Сравнить candidate и baseline в одинаковой ComputationalModel.
107. Разделить asymptotic complexity, constant factors и measured runtime.
108. Учесть стоимость preprocessing и amortization.
109. Учесть память, I/O, communication, parallel coordination и verification overhead.
110. Проверить, не улучшает ли candidate один ресурс ценой ухудшения другого.
111. Вывести Pareto frontier, если ресурсы конфликтуют.
112. Оценить approximation quality и гарантии, если точное решение недоступно.
113. Не смешивать heuristic score и proven approximation ratio.
114. Проверить, можно ли использовать invariant/symmetry/decomposition для сокращения поиска.
115. Оценить overhead самого discovery pipeline.
116. Сохранить отрицательные результаты и случаи, где baseline лучше.

### Этап J. Формирование вычислительного принципа

117. Сформировать canonical definition.
118. Указать точные типы объектов и операций.
119. Перечислить предпосылки и условия применимости.
120. Сформулировать theorem/law/conjecture в явной форме.
121. Привязать доказательство, certificate или empirical evidence.
122. Привязать контрпримеры и неразрешённые вопросы.
123. Указать следствия для алгоритмов и семейств из AL-133.
124. Указать известные алгоритмы, которые используют этот принцип.
125. Проверить, не является ли он переименованием уже известного закона.
126. Указать novelty status: known rediscovery, reformulation, extension, conjecture, independently verified new result или unknown.
127. Передать на независимый review и governance.
128. При admission создать новую versioned запись и мониторить будущие опровержения.

## 6. Формальная модель закона преобразования

Пусть (D) — домен входов, (A) и (B) — программы/преобразования, а (Obs) — функция наблюдений в заданной модели.

Наблюдательная эквивалентность на scope (S subseteq D):

[
A equiv_{Obs,S} B
iff
orall xin S, Obs(A,x)=Obs(B,x)
]

Это не означает эквивалентности вне S, для иных сред, эффектов или cost observations.

Закон преобразования:

[
Pre(x) land ModelAssumptions
Rightarrow
Obs(A,x)=Obs(B,x)
]

Если требуется сохранить стоимость, cost equality/inequality задаётся отдельным условием; равенство результата не доказывает равенство времени/памяти.

## 7. Формальная модель инварианта

Для transition system (T=(S,Init,ightarrow)) и предиката (P):

[
orall sin Init, P(s)
]

[
orall s,s', P(s)land(sightarrow s')Rightarrow P(s')
]

При выполнении base case и inductive step P сохраняется для достижимых состояний в заданной transition semantics. Если переходы/состояния неполны, доказательство имеет соответствующее ограничение.

## 8. Верхние и нижние оценки

### 8.1 Upper bound

Для алгоритма A и модели M утверждение (T_A(n)in O(f(n))) требует доказать существование констант (c,n_0), для которых (T_A(n)le c f(n)) при всех (nge n_0) в scope M. Benchmark на конечном наборе размеров сам по себе такого доказательства не даёт.

### 8.2 Lower bound

Нижняя оценка должна иметь форму: для всякого алгоритма A из точно заданного класса (mathcal A(M)) существует/для всех допустимых входов соответствующего семейства ресурсная стоимость не меньше (g(n)), согласно выбранной кванторной формулировке.

Необходимо явно отличать:
- worst-case от average-case;
- deterministic от randomized;
- uniform от non-uniform;
- exact от approximation;
- time от space/communication/query complexity;
- lower bound для конкретного класса алгоритмов от lower bound для всей модели.

### 8.3 Оптимальность

Алгоритм может быть оптимальным только относительно заданного objective, model, input scope и доказанного lower bound. Если верхняя и нижняя оценки не совпадают, оптимальность остаётся неустановленной.

## 9. Инварианты AL-134

1. Единая Cognitive Identity и единые цели сохраняются.
2. Каждый принцип имеет versioned definition и provenance.
3. Каждый bound привязан к конкретной ComputationalModel.
4. Модель содержит primitive operations и cost semantics.
5. Input size определён явно.
6. Upper bound отделён от empirical timing.
7. Lower bound имеет точные кванторы, scope и assumptions.
8. Невозможность в одной модели не объявляется невозможностью во всех моделях.
9. Uniform и non-uniform модели не смешиваются.
10. Deterministic и randomized классы не смешиваются.
11. Exact и approximate задачи не смешиваются.
12. Time, space, communication и energy не сводятся к одной неразмеченной метрике.
13. Structural pattern не считается законом без семантики.
14. Закон имеет domain, types, preconditions и preserved observables.
15. Effects, exceptions, mutation и numeric precision учитываются.
16. Наблюдательная эквивалентность scope-bounded.
17. Конечный набор примеров не доказывает универсальное тождество.
18. Инвариант имеет base case и preservation obligation.
19. Симметрия требует доказанного действия/отношения, сохраняющего задачу.
20. Symmetry reduction не удаляет решения без доказанного соответствия.
21. Декомпозиция требует доказанных условий композиции локальных результатов.
22. Локальная оптимальность не считается глобальной автоматически.
23. Сертификат проверяется независимым verifier.
24. Producer не считается собственным независимым oracle.
25. Сертификат привязан к точным версиям задачи, модели и входов.
26. Verifier assumptions явно сохраняются.
27. Counterexample не удаляется и не переписывает прошлую версию закона.
28. Unknown, unsupported и false — разные статусы.
29. Эмпирическая закономерность не объявляется theorem.
30. Heuristic pruning не выдаётся за sound pruning.
31. Исчерпывающий поиск заявляется только при доказанной полноте пространства.
32. Поиск имеет resource budget и checkpoint.
33. Novelty claim отделён от корректности и полезности.
34. Известный закон, независимо переоткрытый алгоритмом, маркируется rediscovery.
35. Pareto trade-offs сохраняются, а не скрываются одним score.
36. Стоимость preprocessing и verification учитывается.
37. Admission не даёт автоматического права на физическое действие.
38. Новые принципы версионируются; прежние версии не стираются.
39. AL-134 не доказывает решение открытых задач теории сложности.
40. AL-134 не доказывает сознание, субъектность, понимание или достижение AGI.

## 10. Экспериментальная программа

Все эксперименты ниже **запланированы, не выполнены**.

- **EXP-134-01 — Algebraic law discovery:** обнаружить associativity/identity в конечной алгебре; сравнить с независимым исчерпывающим oracle.
- **EXP-134-02 — False commutativity:** операции с эффектами/порядком; проверить отказ от ложной коммутативности.
- **EXP-134-03 — Floating-point semantics:** сравнить real arithmetic и IEEE floating point; выявить условия нарушения алгебраических законов.
- **EXP-134-04 — Transformation equivalence:** fusion/deforestation candidate; проверить extensional equivalence и effect preservation.
- **EXP-134-05 — Scope-bounded equivalence:** программы совпадают на train examples, но расходятся за пределами; проверить scope restriction.
- **EXP-134-06 — Invariant base case:** кандидат верен на переходах, но нарушает initialization; verifier должен отвергнуть.
- **EXP-134-07 — Inductive preservation:** проверить base case и transition preservation на конечной модели.
- **EXP-134-08 — Symmetry group:** перестановочная симметрия графовой задачи; проверить group action и objective preservation.
- **EXP-134-09 — Broken symmetry:** добавить boundary constraint; проверить обнаружение symmetry breaking.
- **EXP-134-10 — Safe quotient reduction:** сравнить reduced search с exhaustive enumeration на конечном пространстве.
- **EXP-134-11 — Invalid decomposition:** локальные оптимумы не образуют глобальный оптимум; проверить отрицательный результат.
- **EXP-134-12 — Valid decomposition:** separable objective с доказанным interface; проверить composition theorem.
- **EXP-134-13 — Upper-bound proof:** алгоритм с известной recurrence; проверить символическое доказательство верхней оценки.
- **EXP-134-14 — Benchmark/proof distinction:** показать, что конечные измерения не создают theorem status.
- **EXP-134-15 — Lower-bound model scope:** доказанная оценка для ограниченной модели; проверить запрет переноса на более сильную модель.
- **EXP-134-16 — Quantifier correctness:** различить worst-case/average-case lower-bound statements.
- **EXP-134-17 — Randomization distinction:** сравнить deterministic и randomized claims.
- **EXP-134-18 — Certificate verifier:** принять корректный proof/certificate и отвергнуть повреждённый.
- **EXP-134-19 — Verifier independence:** producer и verifier используют разные реализации.
- **EXP-134-20 — Certificate version mismatch:** изменить вход/spec hash; verifier должен отклонить certificate.
- **EXP-134-21 — Exact equation discovery:** восстановить точные целочисленные/рациональные отношения на синтетических noise-free данных.
- **EXP-134-22 — Noisy data guard:** подать шумные данные; система не должна выдавать approximate fit за exact law.
- **EXP-134-23 — Search frontier:** остановить discovery по resource budget; сохранить checkpoint и незавершённые ветви.
- **EXP-134-24 — Novelty audit:** известный закон должен быть помечен rediscovery, а не новым открытием.
- **EXP-134-25 — Pareto trade-off:** алгоритм быстрее, но требует больше памяти; вывести frontier вместо единственного победителя.
- **EXP-134-26 — End-to-end principle lifecycle:** discovery → formalization → independent verification → governance → prospective monitoring.

Каждый эксперимент должен иметь fixed fixtures, seed, oracle provenance, model definition, verifier, resource budget и machine-readable report.

## 11. Предлагаемые программные компоненты

- `ComputationalProblemRegistry`;
- `ComputationalModelRegistry`;
- `PrimitiveOperationCostRegistry`;
- `SemanticLawCandidateMiner`;
- `AlgebraicLawVerifier`;
- `ProgramTransformationAnalyzer`;
- `ObservationalEquivalenceChecker`;
- `StateTransitionInvariantMiner`;
- `InductiveInvariantVerifier`;
- `SymmetryGroupAnalyzer`;
- `SymmetryBreakingDetector`;
- `SafeStateSpaceReducer`;
- `DependencyPartitionAnalyzer`;
- `DecompositionContractChecker`;
- `CompositionTheoremBuilder`;
- `RecurrenceAnalyzer`;
- `UpperBoundProofBuilder`;
- `LowerBoundMethodSelector`;
- `AdversarialInstanceGenerator`;
- `ReductionVerifier`;
- `ComplexityQuantifierAuditor`;
- `CertificateProducerAdapter`;
- `IndependentCertificateVerifier`;
- `CertificateVersionChecker`;
- `CounterexampleMinimizer`;
- `ScopeBoundaryAnalyzer`;
- `ParetoResourceEvaluator`;
- `NoveltyAndRediscoveryAuditor`;
- `ComputationalPrincipleRegistry`;
- `EvidenceGraphBuilder`;
- `GovernanceAdmissionAdapter`;
- `ProspectivePrincipleMonitor`;
- `ResourceBoundDiscoveryController`.

Перечень является проектным предложением, а не описанием уже реализованных классов.

## 12. Зрелость

- **L1:** спецификация понятий, моделей, законов, доказательств, сертификатов, процедур, инвариантов и экспериментов — текущий статус.
- **L2:** reference implementation на конечных DSL/моделях, независимые verifiers и воспроизводимые synthetic fixtures.
- **L3:** независимые эксперименты на нескольких семействах задач; доказанные bounds в конкретных моделях; отчёты по false-law rate и cost overhead.
- **L4:** ограниченное использование принципов в общем runtime с versioning, governance, permission gates, monitoring и rollback.

## 13. Открытые вопросы

1. Как автоматически выбирать наиболее подходящую модель вычислений для новой задачи?
2. Как измерять информативность закона без подмены доказательства эвристическим score?
3. Как обнаруживать скрытые предпосылки в трансформациях, особенно при эффектах и численной арифметике?
4. Как строить независимые сертификаты для новых классов алгоритмов?
5. Как искать нижние оценки без ошибочного расширения доказанного scope?
6. Как оценивать стоимость самого discovery и verification pipeline?
7. Как различать новый вычислительный принцип, переоткрытие известного закона и композицию известных законов?
8. Как хранить несовместимые модели стоимости и разные Pareto-optimal алгоритмы?
9. Как интегрировать символьные доказательства с трассами исполнения без смешения theorem и observation?
10. Как переносить закон между языками и аппаратными архитектурами при различных memory/effect/numeric semantics?
11. Как обнаруживать границы применимости, если входное пространство бесконечно?
12. Какие классы сертификатов можно проверять существенно дешевле, чем искать решение?
13. Как сохранять доказательные трассы при многошаговых редукциях?
14. Как не допустить, чтобы поиск красивого закона подавлял данные, противоречащие ему?

## 14. Связь с предыдущими алгоритмами

- AL-130 диагностирует структурированные расхождения.
- AL-131 синтезирует и фальсифицирует объясняющие гипотезы.
- AL-132 формирует понятия и проверяет структурные переносы между доменами.
- AL-133 обнаруживает общие структуры алгоритмов и синтезирует семейства процедур.
- AL-134 исследует принципы, по которым алгоритмы и вычислительные модели преобразуются, композиционируются, ограничиваются и доказываются.

Ключевое различие: AL-133 ищет «какие алгоритмы имеют общую структуру и как синтезировать новые члены семейства?». AL-134 ищет «какие общие математические законы объясняют допустимость, корректность, стоимость и пределы таких алгоритмов?».

## 15. Ограничения и честность утверждений

AL-134 — L1 спецификация. Реализация, reference verifiers, независимые тестовые запуски и реальные открытия не заявляются. Исследовательские источники дают основания изучать exact equation discovery, certificate-first verification, observational equivalence и lower bounds, но не подтверждают конкретную реализацию IThink.

Любой закон должен быть отнесён к одному из статусов: formal theorem within model, machine-checked theorem, empirically supported regularity, conjecture, heuristic, refuted или unknown. Никакая эвристика, симуляция, конечный тест или сгенерированный сертификат не повышает статус без соответствующей процедуры проверки.

AL-134 не решает P vs NP, не доказывает универсальную оптимальность алгоритмов, не гарантирует обнаружение всех вычислительных принципов и не доказывает сознание, субъектность, понимание или достижение AGI.
