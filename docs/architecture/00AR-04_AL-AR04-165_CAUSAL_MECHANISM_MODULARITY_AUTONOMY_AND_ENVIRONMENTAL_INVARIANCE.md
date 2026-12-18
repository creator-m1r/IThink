# AL-AR04-165 — Декомпозиция причинной системы на автономные механизмы и проверка их инвариантности между средами

Версия: 1.0  
Дата: 2026-12-16  
Статус: L1 — архитектурная спецификация; реализация и независимые эксперименты не заявлены  
Класс: causal mechanism modularity / autonomy / independent causal mechanisms / environment invariance / mechanism shift / sparse mechanism change / causal system decomposition  
Принцип проекта: `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-165 определяет процесс разложения уже описанной причинной системы на локальные механизмы, соответствующие переменным или функциональным узлам, и проверки того, насколько эти механизмы автономны друг от друга и устойчивы при изменении среды, распределений причин, контекста и локальных вмешательств.

Модуль решает отдельную задачу: вместо повторного открытия полного причинного графа он исследует структуру его механизмов. Для каждой переменной/узла формируется кандидат механизма — например, структурное уравнение, условное распределение, таблица переходов, алгоритмическая процедура или физическое правило. Затем система проверяет, какие части механизма сохраняются между контекстами, какие изменяются, какие изменения локальны, какие связаны с изменениями других механизмов и какие выводы нельзя сделать из доступных данных.

AL-165 не утверждает, что реальные системы всегда состоят из независимых модулей. Независимость причинных механизмов (ICM), модульность и инвариантность выступают исследовательскими принципами и проверяемыми предположениями в конкретной модели, а не универсально доказанным свойством любой системы.

## 2. Граница ответственности относительно существующих алгоритмов

- **AL-155** владеет общим причинным моделированием, идентификацией причинных эффектов, графами, структурными уравнениями, вмешательствами, контрфактуалами и проверками механизмов.
- **AL-156** обнаруживает инварианты и закономерности, проверяет их размерностно/физически и ищет границы применимости.
- **AL-136** хранит многоуровневую причинную модель мира, механизмы, состояния и переходы.
- **AL-089/090** работают с необъяснёнными остатками, латентными факторами и классами эквивалентности структур.
- **AL-091/092** проектируют различающие измерения и последовательное накопление свидетельств.
- **AL-105** описывает информационную достижимость и наблюдаемость.
- **AL-131** синтезирует объясняющие гипотезы и механизмы, не объявляя их истинными.
- **AL-163** переносит структурные аналогии между доменами, не доказывая тождество механизмов.
- **AL-164** оценивает скрытые состояния и траектории, не определяя модульность причинной системы.

**Специализация AL-165:** механизм-центричная декомпозиция, локальные mechanism contracts, сравнение одного и того же механизма между средами, обнаружение sparse mechanism shifts, оценка автономности механизмов и регистрация условий, при которых локальное изменение допустимо моделировать без переписывания остальных структурных уравнений.

AL-165 не должен повторно выполнять полный causal discovery, estimand identification, state estimation или general invariant discovery. Он получает версии графов/SCM и данные о средах от владельцев этих процессов и возвращает mechanism decomposition report и versioned mechanism-change candidates.

## 3. Научные основания

### 3.1. Независимость причин и механизмов

Принцип Independence of Cause and Mechanism рассматривает распределение причины и механизм порождения следствия как разные компоненты описания. В простом случае X → Y обсуждается различие между P(X) и P(Y|X). Это не обычная независимость двух наблюдаемых случайных величин; математическая формализация независимости распределений и выбор меры зависимости требуют отдельных предположений.

Janzing, D. & Schölkopf, B. (2010), *Causal Inference Using the Algorithmic Markov Condition*, IEEE Transactions on Information Theory, 56(10), 5168–5194. DOI: https://doi.org/10.1109/TIT.2010.2060095.

Peters, J., Janzing, D. & Schölkopf, B. (2017), *Elements of Causal Inference: Foundations and Learning Algorithms*. MIT Press. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/. Книга формализует структурные причинные модели, причинное открытие и принцип независимости механизмов.

### 3.2. Инвариантное причинное предсказание

Peters, Bühlmann и Meinshausen исследуют идентификацию причинных предикторов через инвариантность условного распределения/предсказательного отношения при изменении среды и вмешательствах. Подход даёт множество допустимых причинных предикторов и confidence intervals при выполнении условий теоремы. Он не означает, что любое эмпирически стабильное отношение обязательно причинно.

Peters, J., Bühlmann, P. & Meinshausen, N. (2016), *Causal inference by using invariant prediction: identification and confidence intervals*, Journal of the Royal Statistical Society: Series B, 78(5), 947–1012. DOI: https://doi.org/10.1111/rssb.12167.

### 3.3. Групповые представления инвариантности

Besserve, Shajarisales, Schölkopf и Janzing рассматривают групповой теоретический взгляд на ICM: зависимость причины и механизма исследуется через преобразования/возмущения, позволяющие унифицировать разные варианты принципа. Это полезно для проектирования тестов преобразований, но конкретный выбор группы и допустимых преобразований должен быть обоснован для каждого домена.

Besserve, M., Shajarisales, N., Schölkopf, B. & Janzing, D. (2018), *Group Invariance Principles for Causal Generative Models*, AISTATS, PMLR 84, 557–565. https://proceedings.mlr.press/v84/besserve18a.html.

### 3.4. Сдвиги причинных механизмов и perturbation graphs

Работы по perturbation graphs и invariant causal prediction анализируют изменения причинных отношений при различных perturbations/environments. Они подчёркивают, что устойчивость условного механизма проверяется относительно того, какие переменные были затронуты и какие предпосылки сохраняются. Стабильность одного отношения в нескольких средах может сужать пространство причинных объяснений, но не гарантирует уникальность графа.

*Perturbation graphs, invariant causal prediction and causal relations in psychology* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11701423/.

### 3.5. Различие между принципом и наблюдаемым фактом

Обзор 2025 года по понятиям и методам изучения причинных механизмов различает контекстуальные, конститутивные и интервенционистские подходы. Это важно для IThink: «механизм» должен иметь operational definition, уровень описания, контекст и критерии проверки; нельзя подменять физический механизм удобной статистической декомпозицией.

Cornelissen, J. P. & Werner, M. (2025), *What Are Mechanisms? Ways of Conceptualizing and Studying Causal Mechanisms*. Organizational Research Methods. DOI: https://doi.org/10.1177/10944281251318727.

### 3.6. Латентные общие причины и неполная причинная достаточность

FCI и родственные методы позволяют представлять неопределённость причинной структуры при возможных скрытых общих причинах через частичные ancestral graph representations. AL-165 не должен объявлять два механизма независимыми, если между ними может существовать неучтённый общий фактор. При неполной причинной достаточности требуется сохранять альтернативные структуры и ограничения вывода.

Источники:
- *Comparison of strategies for scalable causal discovery of latent variable models from mixed data* (2018). https://pmc.ncbi.nlm.nih.gov/articles/PMC6096780/.
- Huber, M. (2024), *An introduction to causal discovery*. Swiss Journal of Economics and Statistics, 160, 14. https://doi.org/10.1186/s41937-024-00131-4.

## 4. Термины и формальная модель

### 4.1. Environment

`Environment = (environment_id, context, population_scope, measurement_process, intervention_history, operating_conditions, time_range, provenance)`

Environment может обозначать лабораторный режим, производственную линию, биологическое условие, социальный контекст, временной период, домен или экспериментальную установку. Различие environment должно быть описано операционно. Не следует смешивать environment с одним лишь случайным train/test split.

### 4.2. Causal mechanism

Для узла Y_i базовая форма:

`Y_i := f_i(PA_i, U_i; θ_i, c_i)`

или вероятностная форма:

`P(Y_i | PA_i, c_i; θ_i)`

Где:
- `PA_i` — предполагаемые прямые причины узла;
- `U_i` — экзогенные факторы/ошибка согласно выбранной SCM;
- `θ_i` — параметры локального механизма;
- `c_i` — явно заданный контекст;
- `f_i` — структурная функция или другой типизированный механизм.

Для дискретных систем допускаются таблицы переходов, конечные автоматы и булевы функции; для программных систем — исполняемые процедуры с входными контрактами; для физических систем — уравнения с единицами и ограничениями. Разные формы нельзя сравнивать как эквивалентные без определённого mapping.

### 4.3. MechanismContract

`MechanismContract = (mechanism_id, target, parent_set, input_types, output_type, units, functional_form, parameter_scope, context_scope, exogenous_assumptions, measurement_model_ref, validity_conditions, invariance_claim, evidence_refs, version)`

Контракт задаёт локальный механизм и его границы. Изменение parent_set, единиц, functional form, parameter scope или measurement process считается потенциальным изменением контракта, а не безобидной правкой коэффициента.

### 4.4. MechanismChange

`MechanismChange = (mechanism_id, change_type, affected_components, environments, detected_at, evidence, alternative_explanations, uncertainty, invariance_tests, scope, status)`

Типы изменений:
- input distribution shift;
- mechanism parameter shift;
- functional-form shift;
- parent-set/structure shift;
- context-dependent regime;
- measurement-process shift;
- selection/composition shift;
- unmodeled common cause;
- unresolved change.

### 4.5. Статусы автономности и инвариантности

- `SUPPORTED_INVARIANCE` — инвариантность поддерживается в заданном наборе сред и пределах чувствительности теста.
- `REJECTED_INVARIANCE` — наблюдения противоречат заданной инвариантности при объявленных предпосылках и критериях.
- `INCONCLUSIVE` — данных/мощности/покрытия недостаточно.
- `PARTIAL_INVARIANCE` — инвариантна только часть функциональной формы, параметров или области входов.
- `CONTEXT_CONDITIONAL` — инвариантность сохраняется только в зарегистрированном подмножестве контекстов.
- `NOT_IDENTIFIABLE` — доступные данные не позволяют различить альтернативы.
- `MODEL_MISMATCH` — наблюдаемое поведение не согласуется с контрактом.
- `OUT_OF_SCOPE` — среда находится за границами применимости.
- `NOT_TESTED` — тест не выполнялся.

Статус относится к конкретному mechanism contract, набору сред, окну времени, входному диапазону, measurement process и версии теста. Он не является глобальной характеристикой реального мира.

## 5. Процесс AL-165

```
INPUT:
  versioned causal graph / SCM from AL-155 or AL-136
  mechanism candidates and evidence
  environment registry and context definitions
  observation/measurement contracts
  intervention and perturbation history
  AL-164 state estimates where required
  uncertainty, provenance and resource budget

1. Freeze graph, SCM, mechanisms, observations and environment versions.
2. Build an explicit environment/context comparison design.
3. Check causal sufficiency assumptions and latent-confounder uncertainty.
4. Decompose the model into typed local mechanism contracts.
5. Preserve parent sets, exogenous assumptions and shared dependencies.
6. Establish baseline mechanism representations per environment.
7. Separate shifts in cause distributions from shifts in local mechanisms.
8. Test local mechanism invariance across admissible environments.
9. Test mechanism autonomy under permitted local perturbations/interventions.
10. Detect candidate sparse mechanism changes.
11. Compare stable, partially stable and changing mechanism partitions.
12. Test alternative explanations: measurement shift, selection, regime, hidden cause, model misspecification.
13. Check whether mechanisms can be recomposed without loss of declared predictions/constraints.
14. Validate on held-out environments and prospective perturbations.
15. Produce scoped mechanism decomposition and change report.
16. Send candidates to AL-155/156/136 for causal review, invariance registry and world-model governance.
```

## 6. Алгоритмы AL165-01–AL165-20

### AL165-01. Формирование задачи декомпозиции механизмов
Определить систему, причинную модель, целевые узлы, уровень описания, предполагаемые механизмы, environments, временные границы, типы perturbations и вопрос декомпозиции. Различать: «какие механизмы существуют в модели?», «какие механизмы автономны?», «какие сохраняются между средами?» и «какие изменились?». Выход: MechanismDecompositionContract. Не принимать неопределённую задачу «найти все причины» как валидный контракт.

### AL165-02. Регистрация и паспортизация сред
Построить EnvironmentRegistry с operational definitions, population, context, measurement setup, time period, operating conditions, interventions, inclusion/exclusion criteria и provenance. Разделить среду, экспериментальный режим, подгруппу, временной период и случайное разбиение данных. Выход: EnvironmentComparisonMatrix. Не считать две выборки разными средами только из-за разных файлов.

### AL165-03. Проверка причинной достаточности и скрытого смешения
Получить causal sufficiency assumptions от AL-155; проверить, допускает ли модель unmeasured common causes, selection bias, measurement-induced dependence и shared exogenous factors. При сомнении сохранить PAG/MAG или другие подходящие классы альтернативных структур; не строить вывод об автономности на недоказанном отсутствии общего фактора. Выход: CausalSufficiencyBoundaryReport.

### AL165-04. Декомпозиция SCM на локальные механизмы
Для каждого узла построить отдельный MechanismContract: target, parent set, structural function/conditional distribution, exogenous variables, parameterization, context scope, units, measurement model и validity envelope. Сохранить общие факторы и зависимости между ошибками. Выход: MechanismContractRegistry. Разложение графа на уравнения не доказывает статистическую или алгоритмическую независимость этих уравнений.

### AL165-05. Определение границ и уровня механизма
Определить, рассматривается ли механизм на уровне физического процесса, функционального блока, статистического условного распределения, программной процедуры или абстрактной переменной. Проверить, не смешаны ли уровни. Указать, какие внутренние состояния скрыты, какие переменные являются агрегатами и какие границы заданы только для удобства анализа. Выход: MechanismBoundaryMap.

### AL165-06. Разделение сдвига распределения причины и сдвига механизма
Сопоставить marginal/input distribution P(PA_i) отдельно от conditional mechanism P(Y_i|PA_i). Выявить случаи, когда изменилось распределение причин, но локальный механизм мог остаться тем же; случаи, когда изменился conditional relationship; и случаи, где оба изменения смешаны. Выход: CauseDistributionVsMechanismShiftReport. Нельзя называть любой distribution shift сменой причинного механизма.

### AL165-07. Построение представления механизма
Выбрать representation, соответствующий типу системы: структурное уравнение, условное распределение, дискретная таблица, переходная функция, булева процедура, symbolic expression или исполняемый контракт. Зафиксировать canonicalization, параметры, остатки, единицы, ограничения и approximation error. Выход: MechanismRepresentation. Embedding/latent code без интерпретируемого соответствия не становится физическим механизмом.

### AL165-08. Проверка локальной инвариантности между средами
Для каждого механизма сравнить условное поведение при допустимых изменениях среды. Предварительно определить invariant quantity: functional form, conditional distribution, parameter subset, rank/order relation, conservation constraint или predictive conditional. Учитывать тестовую мощность, multiplicity, domain overlap и measurement comparability. Выход: MechanismInvarianceReport со статусом, областью и чувствительностью. Непринятие нулевой гипотезы не является доказательством инвариантности.

### AL165-09. Проверка автономности при локальном вмешательстве
Для разрешённых вмешательств проверить, меняется ли целевой механизм и остаются ли прочие механизмы в пределах заявленной модели. Учитывать, что вмешательство может иметь побочные эффекты, нарушать среду или затрагивать несколько узлов. Выход: MechanismAutonomyReport. Без фактического/валидного вмешательства результат маркируется как observational-only.

### AL165-10. Анализ независимости причин и механизмов
Проверить выбранную формализацию ICM: статистическую, алгоритмическую, информационно-геометрическую или основанную на преобразованиях. Явно определить пространство объектов, меру зависимости, кодирование/representation и предположения. Не путать независимость случайных переменных X и Y с независимостью распределения причины и conditional mechanism. Выход: ICMAssessment. Отсутствие обнаруженной зависимости в конкретном тесте не доказывает универсальную независимость.

### AL165-11. Обнаружение локальных и разреженных изменений механизмов
Сравнить набор сред и найти минимальный/компактный набор механизмов, изменение которых объясняет наблюдаемое отличие при заданной модели и штрафе сложности. Сохранить альтернативы с несколькими изменившимися механизмами, взаимодействующими изменениями и скрытыми общими причинами. Выход: SparseMechanismShiftCandidates. Принцип sparse shifts является гипотезой поиска, а не обязательным свойством всех сред.

### AL165-12. Разделение параметрического и структурного изменения
Определить, изменились ли значения параметров при сохранении functional form; изменился ли сам функциональный вид; изменился ли parent set; или поменялся measurement model. Сравнить nested и non-nested alternatives, parameter identifiability и equivalence. Выход: MechanismChangeTypeReport. Не маскировать смену структуры обновлением одного коэффициента.

### AL165-13. Обнаружение режимно-зависимых механизмов
Проверить, описывается ли система одним механизмом с плавно меняющимися параметрами, несколькими дискретными режимами, hysteresis, threshold effects или context-specific functions. Зафиксировать критерии режимов и риск post-hoc partitioning. Выход: RegimeConditionedMechanismRegistry. Не создавать режимы только ради улучшения fit на тестовой выборке.

### AL165-14. Анализ межмеханизменных зависимостей
Проверить общие экзогенные причины, коррелированные шумы, общие параметры, ресурсные ограничения, обратные связи и физические связи между механизмами. Сформировать dependency graph между mechanism contracts. Выход: MechanismDependencyGraph. Отсутствие ребра в текущей модели не является доказательством отсутствия физической связи.

### AL165-15. Проверка композиции и локальной заменяемости
Проверить, можно ли заменить/обновить один механизм, оставив остальные уравнения неизменными, и сохраняется ли поведение модели в заявленной области. Проверить интерфейсы, типы, размерности, причинные связи, conservation constraints, feedback loops и устойчивость. Выход: LocalReplacementSafetyReport. Модульность модели — допущение/свойство представления, которое нужно проверять; это не автоматическое следствие разложения уравнений.

### AL165-16. Анализ измерительных и выборочных артефактов
Сопоставить calibration, sensor model, sampling, censoring, missingness, inclusion criteria, population composition, selection bias и preprocessing между средами. Проверить, не объясняется ли кажущийся mechanism shift изменением измерительной системы или состава выборки. Выход: MeasurementAndSelectionShiftAudit.

### AL165-17. Проверка инвариантности на независимых средах
Зарезервировать environment-level holdout, который не использовался при выборе механизмов и настройке гиперпараметров. Проверить conditional invariance, predictive performance, calibration, constraint satisfaction и контрпримеры. По возможности включить prospective environment/perturbation. Выход: HeldOutEnvironmentValidation. Случайное разделение строк из тех же сред не заменяет holdout по средам.

### AL165-18. Анализ неидентифицируемости и эквивалентных декомпозиций
Построить множество альтернативных mechanism partitions, которые дают одинаковые наблюдаемые распределения/предсказания при имеющихся данных. Указать, какие механизмы/границы/направления нельзя различить без новых наблюдений или интервенций. Выход: MechanismEquivalenceClass. Не выбирать единственную декомпозицию только потому, что она проще для хранения.

### AL165-19. План различающего испытания
Для альтернативных декомпозиций сформировать предложения наблюдений, сред или локальных perturbations, которые дают различные прогнозы. Оценить стоимость, безопасность, возможность вмешательства, ожидаемую информативность и ограничения. Передать предложения AL-091/092 и соответствующим владельцам безопасности. Выход: MechanismDiscriminationProposal. Сам модуль не исполняет вмешательства.

### AL165-20. Регистрация результата и управляемая передача
Создать immutable MechanismDecompositionBundle: contracts, environments, graph/SCM versions, tests, assumptions, alternatives, invariance scope, change candidates, negative results, provenance, resource budget и confidence by evidence type. Передать в AL-155 для causal review, AL-156 для реестра инвариантов, AL-136 для обновления world model и governance. Выход: VersionedMechanismDecomposition. Ни один кандидат не активируется автоматически.

## 7. Архитектурные инварианты

1. Причинный механизм имеет operational definition.
2. У каждого механизма указан уровень описания.
3. Механизм не тождественен произвольному feature или embedding.
4. Структурное уравнение — representation, а не само доказательство физического механизма.
5. Environment имеет операционное определение.
6. Разные файлы/батчи не обязательно являются разными средами.
7. Случайный train/test split не заменяет environment-level validation.
8. Причинный граф и mechanism contracts версионируются отдельно.
9. Parent set явно указывается.
10. Exogenous assumptions явно указываются.
11. Общие экзогенные причины не удаляются ради видимости независимости.
12. Коррелированные ошибки не объявляются независимыми без теста/основания.
13. Causal sufficiency не предполагается по умолчанию.
14. При возможных latent confounders сохраняются соответствующие альтернативы.
15. Неполная причинная структура не превращается в полный DAG без основания.
16. ICM — принцип/гипотеза, проверяемая в рамках конкретной формализации.
17. Независимость распределений не равна обычной независимости случайных величин.
18. Выбранная мера зависимости документируется.
19. Representation dependence не выдаётся за физическую причинную зависимость.
20. Сдвиг P(PA) отделён от сдвига P(Y|PA).
21. Любая инвариантность ограничена набором сред и диапазоном условий.
22. Непринятие нулевой гипотезы не доказывает инвариантность.
23. Недостаточная мощность теста даёт INCONCLUSIVE.
24. Изменение measurement process проверяется до вывода о смене механизма.
25. Изменение состава выборки проверяется до вывода о смене механизма.
26. Selection bias рассматривается отдельно от causal mechanism shift.
27. Локальное вмешательство может затрагивать побочные механизмы; это проверяется.
28. Модульность не предполагается только потому, что модель записана набором уравнений.
29. Локальная заменяемость проверяется на интерфейсах и ограничениях.
30. Изменение параметра отделено от изменения functional form.
31. Изменение parent set отделено от изменения parameter value.
32. Режимная зависимость не скрывается усреднением.
33. Post-hoc regime partitioning регистрируется как риск.
34. Sparse mechanism shift — поисковая гипотеза, не универсальный закон.
35. Стабильность прогноза не доказывает уникальность причинного механизма.
36. Инвариантный conditional predictor не доказывает полный причинный граф.
37. Результат ICM зависит от representation, transformations и выбранной меры.
38. Непроверенные преобразования не используются как свидетельство групповой инвариантности.
39. Независимые среды holdout фиксируются до настройки.
40. Никакая информация из holdout environments не используется для выбора механизма до финальной оценки.
41. Число протестированных механизмов и множественные сравнения учитываются.
42. Отрицательные результаты сохраняются.
43. Конкурирующие decompositions сохраняются при неидентифицируемости.
44. Equivalent mechanisms не принудительно сводятся к одной версии.
45. Каждая оценка имеет scope, time range и applicability envelope.
46. Параметры и механизмы не объявляются стабильными за пределами исследованных условий.
47. Изменение механизма не означает автоматически изменение причинного графа.
48. Изменение причинного графа не означает автоматически изменение всех механизмов.
49. Изменение распределения входа не считается автоматически изменением механизма.
50. Синтетическая проверка не заменяет проверку реальной системы.
51. Симуляция и фактическое вмешательство маркируются раздельно.
52. Дополнительное измерение не равно физическому вмешательству.
53. План испытания не является разрешением на действие.
54. Все версии, преобразования, источники и preprocessing сохраняются.
55. Resource limit и неполный поиск не возвращают статус COMPLETE.
56. Детерминированный replay использует фиксированные данные, версии и конфигурацию.
57. AL-165 не меняет active causal model без governance.
58. AL-165 не создаёт самостоятельные цели, память или полномочия.
59. AL-165 не доказывает сознание, субъектность или достижение AGI.

## 8. Проектные эксперименты

Все эксперименты ниже — плановые; их выполнение и результаты не заявляются.

1. **EXP165-01 Modular linear SCM:** синтетическая SCM с известными локальными механизмами; проверка корректного разделения contracts.
2. **EXP165-02 Cause distribution shift only:** меняется P(X), сохраняется P(Y|X); система не сообщает mechanism shift.
3. **EXP165-03 Conditional mechanism shift:** меняется P(Y|X); механизм помечается изменившимся при достаточной мощности.
4. **EXP165-04 Joint cause and mechanism shift:** меняются оба компонента; отчёт разделяет их.
5. **EXP165-05 Local intervention:** вмешательство на X меняет механизм X, но не другие механизмы в заданной SCM.
6. **EXP165-06 Off-target intervention:** вмешательство затрагивает несколько узлов; система не заявляет локальную автономность.
7. **EXP165-07 Hidden common cause:** два observed nodes имеют latent common cause; тест предотвращает ложный вывод о независимости.
8. **EXP165-08 Correlated exogenous noise:** общие ошибки создают зависимость; dependency graph сохраняет её.
9. **EXP165-09 Measurement calibration shift:** меняется сенсорная калибровка; не регистрировать автоматически physical mechanism shift.
10. **EXP165-10 Sampling composition shift:** меняется population mix; проверить composition confounding.
11. **EXP165-11 Selection bias:** разные критерии включения искажают условную связь; обнаружить ограничение.
12. **EXP165-12 Environment-level holdout:** тестовая среда полностью отложена; проверить отсутствие leakage.
13. **EXP165-13 Invariant conditional mechanism:** локальный механизм сохраняется при нескольких environment interventions.
14. **EXP165-14 False invariance due to low power:** малые выборки; статус INCONCLUSIVE, не SUPPORTED_INVARIANCE.
15. **EXP165-15 Multiple mechanism tests:** проверить контроль множественных сравнений.
16. **EXP165-16 Parameter drift:** изменяются коэффициенты при неизменной форме; классифицировать parameter shift.
17. **EXP165-17 Functional form change:** меняется структура функции; классифицировать structural/form shift.
18. **EXP165-18 Parent-set change:** добавляется/исчезает причина; отличить от parameter drift.
19. **EXP165-19 Regime switch:** два режима имеют разные conditional mechanisms; обнаружить режимную зависимость.
20. **EXP165-20 Smooth context dependence:** параметры плавно зависят от контекста; не навязывать дискретные режимы.
21. **EXP165-21 Sparse mechanism shift:** из множества узлов меняется малое подмножество; проверить recovery и false positives.
22. **EXP165-22 Dense mechanism shift:** меняется много узлов; алгоритм не навязывает sparse explanation.
23. **EXP165-23 Mechanism interaction:** изменение одного узла меняет область применимости другого; сохранить dependency.
24. **EXP165-24 Feedback system:** проверить contracts при feedback/cycles и корректный temporal semantics.
25. **EXP165-25 Discrete Boolean mechanisms:** булевы функции и таблицы переходов; проверить эквивалентность представлений.
26. **EXP165-26 Program mechanism:** процедура с типизированным входом/выходом; изменение интерфейса распознаётся как contract change.
27. **EXP165-27 Physical constraints:** локальная замена нарушает conservation law; safety report блокирует перенос.
28. **EXP165-28 ICM representation sensitivity:** результаты зависят от выбранного представления; это отражается в отчёте.
29. **EXP165-29 Group transformation test:** проверка инвариантности при заранее заданной допустимой группе преобразований.
30. **EXP165-30 Non-admissible transformation:** запрещённое преобразование не используется как доказательство.
31. **EXP165-31 Mechanism equivalence:** две декомпозиции наблюдательно эквивалентны; сохранить класс.
32. **EXP165-32 Invariant predictor but wrong graph:** стабильный предиктор не объявляет полный DAG восстановленным.
33. **EXP165-33 Model misspecification:** ни один механизм не объясняет среду; статус MODEL_MISMATCH.
34. **EXP165-34 Out-of-scope environment:** новый диапазон условий; результат OUT_OF_SCOPE.
35. **EXP165-35 Negative control:** отрицательный контроль выявляет ложную устойчивость/связь.
36. **EXP165-36 Prospective perturbation:** заранее зарегистрированное различающее испытание на новой среде.
37. **EXP165-37 AL-155 handoff:** механизмные выводы поступают в causal review с предпосылками.
38. **EXP165-38 AL-156 handoff:** поддержанные инварианты передаются с scope, а не как универсальные законы.
39. **EXP165-39 AL-136 world-model integration:** версия world model обновляется только после governance.
40. **EXP165-40 Deterministic replay and resource limit:** воспроизводимость и корректный INCOMPLETE/RESOURCE_LIMIT при исчерпании бюджета.

Для каждого эксперимента заранее фиксируются генератор данных или источник, SCM, среды, interventions, sample size, noise, measurement process, ground truth, baselines, критерии, multiplicity policy, holdout и отрицательные сценарии. Не допускается изменять критерии после просмотра holdout без создания новой версии протокола.

## 9. Метрики и отчётность

Метрики не схлопываются в единый непрозрачный score:
- mechanism contract reconstruction precision/recall;
- parent-set recovery, где ground truth известен;
- conditional mechanism prediction error по каждой среде;
- invariance test calibration/type-I error;
- power under declared alternatives;
- false invariance rate;
- false mechanism-shift rate;
- mechanism-shift localization precision/recall;
- sparse support recovery;
- parameter vs functional-form vs parent-set classification;
- environment-level generalization;
- intervention autonomy violation rate;
- sensitivity to latent confounding;
- sensitivity to measurement/selection shifts;
- equivalence-class coverage;
- model complexity and residual diagnostics;
- runtime, CPU, peak RAM, storage and deterministic replay;
- provenance completeness and auditability.

Каждая метрика публикуется с областью применимости, uncertainty, baseline и условиями теста. Высокая предсказательная точность не является доказательством ICM.

## 10. Предлагаемые программные компоненты

Роли — проектные предложения, не утверждение об их реализации:
- MechanismDecompositionContractBuilder;
- EnvironmentRegistry;
- EnvironmentComparisonMatrixBuilder;
- CausalSufficiencyBoundaryAuditor;
- LatentConfounderAlternativeBinder;
- MechanismContractRegistry;
- MechanismBoundaryMapper;
- StructuralEquationContractCompiler;
- ConditionalMechanismRepresentation;
- MechanismCanonicalizer;
- CauseDistributionShiftAnalyzer;
- ConditionalMechanismShiftAnalyzer;
- MechanismInvarianceTester;
- InvarianceAssumptionRegistry;
- InvarianceTestPowerAnalyzer;
- ICMRepresentationSelector;
- ICMDependenceMeasureRegistry;
- GroupTransformationRegistry;
- LocalInterventionAutonomyTester;
- OffTargetEffectAuditor;
- SparseMechanismShiftDetector;
- MechanismChangeTypeClassifier;
- RegimeConditionedMechanismRegistry;
- MechanismDependencyGraphBuilder;
- SharedExogenousFactorAnalyzer;
- MeasurementShiftAuditor;
- SelectionCompositionShiftAuditor;
- LocalReplacementSafetyChecker;
- MechanismEquivalenceClassBuilder;
- EnvironmentHoldoutFreezer;
- MultipleMechanismTestingController;
- ProspectivePerturbationPlanner;
- MechanismEvidenceBundleBuilder;
- NegativeMechanismResultRegistry;
- MechanismScopeAndValidityRegistry;
- MechanismVersionGraph;
- CausalReviewHandoffAdapter;
- InvarianceRegistryHandoffAdapter;
- WorldModelGovernanceAdapter;
- ResourceBudgetController;
- DeterministicMechanismReplay;
- MechanismDecompositionAuditReporter.

## 11. Связи с runtime

- **AL-089/090:** поставляют unexplained residuals, latent candidates и альтернативные causal structures; AL-165 не заменяет их поиск.
- **AL-091/092:** получают предложения различающих экспериментов/измерений.
- **AL-105:** предоставляет границы наблюдаемости каналов и информационной достижимости.
- **AL-131:** поставляет candidate mechanisms и alternative explanations.
- **AL-136:** предоставляет версионируемую causal world model и принимает scoped mechanism decomposition после governance.
- **AL-138:** помогает учитывать perspective/observer context при сравнении сред.
- **AL-154:** проверяет claims, hidden premises, counterexamples и evidence attacks.
- **AL-155:** остаётся владельцем causal graph, SCM, intervention semantics и causal identification; AL-165 возвращает механизмную декомпозицию для causal review.
- **AL-156:** остаётся владельцем общего обнаружения закономерностей и инвариантов; AL-165 предоставляет локальные mechanism invariance reports.
- **AL-163:** аналогия может сформировать mapping hypothesis, но не доказывает autonomy или invariance.
- **AL-164:** предоставляет latent state estimates с uncertainty, если сравнение механизмов зависит от скрытых состояний.

## 12. Уровни зрелости

- **L1 — текущий:** спецификация, 20 алгоритмов, 59 инвариантов, 40 плановых экспериментов, научные источники, метрики, интерфейсы и ограничения.
- **L2:** reference implementation на синтетических SCM; mechanism contracts; environment registry; known-shift and no-shift fixtures; baselines; независимый oracle; CPU/RAM benchmark.
- **L3:** независимые многосредовые данные и заранее зарегистрированные perturbations; environment-level holdout; hidden confounders; measurement/selection shifts; prospective validation; отрицательные результаты.
- **L4:** ограниченная эксплуатация с drift monitoring, versioning, scope boundaries, audit, rollback и governance.

Переход между уровнями требует реальных испытаний и независимой проверки. Количество алгоритмов, компонентов и документов не является доказательством зрелости или AGI.

## 13. Открытые вопросы

1. Какая формализация ICM наиболее пригодна для символических и детерминированных алгоритмов IThink?
2. Как измерять независимость двух механизмов без произвольного выбора кодирования?
3. Как отделять общие экзогенные причины от межмеханизменной зависимости?
4. Как проверять локальную автономность в системах с feedback?
5. Как отличать смену механизма от смены измерительного процесса при частичной наблюдаемости?
6. Как искать sparse mechanism shifts без навязывания предположения о разреженности?
7. Как обнаруживать скрытые зависимости между механизмами, если они меняются совместно?
8. Как переносить механизм между доменами при изменении масштаба, единиц и функционального уровня?
9. Как учитывать selection bias и изменение состава среды?
10. Как строить environment holdout при ограниченном количестве реальных сред?
11. Как объединять invariant prediction с partial ancestral graph при latent confounding?
12. Какие классы преобразований допустимы для групповой проверки ICM в конкретных предметных областях?
13. Как формально описывать mechanism contract для физического процесса и программного алгоритма в единой типизированной системе?
14. Как проверять, что локальная замена не нарушает глобальные ограничения?
15. Как сохранять эквивалентные декомпозиции, не теряя вычислительной управляемости?

## 14. Источники

1. Janzing, D. & Schölkopf, B. (2010). *Causal Inference Using the Algorithmic Markov Condition*. IEEE Transactions on Information Theory, 56(10), 5168–5194. DOI: https://doi.org/10.1109/TIT.2010.2060095. Алгоритмическое представление причинной структуры и независимости причины/механизма.
2. Peters, J., Bühlmann, P. & Meinshausen, N. (2016). *Causal inference by using invariant prediction: identification and confidence intervals*. JRSS B, 78(5), 947–1012. DOI: https://doi.org/10.1111/rssb.12167. Инвариантное причинное предсказание между средами и условия идентификации.
3. Peters, J., Janzing, D. & Schölkopf, B. (2017). *Elements of Causal Inference: Foundations and Learning Algorithms*. MIT Press. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/. Структурные причинные модели, causal discovery, независимость механизмов.
4. Besserve, M., Shajarisales, N., Schölkopf, B. & Janzing, D. (2018). *Group Invariance Principles for Causal Generative Models*. AISTATS, PMLR 84, 557–565. https://proceedings.mlr.press/v84/besserve18a.html. Групповой подход к инвариантности причинных генеративных механизмов.
5. *Perturbation graphs, invariant causal prediction and causal relations in psychology* (2024). https://pmc.ncbi.nlm.nih.gov/articles/PMC11701423/. Причинные perturbation graphs и invariant causal prediction.
6. Cornelissen, J. P. & Werner, M. (2025). *What Are Mechanisms? Ways of Conceptualizing and Studying Causal Mechanisms*. Organizational Research Methods. DOI: https://doi.org/10.1177/10944281251318727. Различные концептуализации и методологии исследования механизмов.
7. *Comparison of strategies for scalable causal discovery of latent variable models from mixed data* (2018). https://pmc.ncbi.nlm.nih.gov/articles/PMC6096780/. FCI, PAG и причинное открытие при скрытых переменных.
8. Huber, M. (2024). *An introduction to causal discovery*. Swiss Journal of Economics and Statistics, 160, 14. DOI: https://doi.org/10.1186/s41937-024-00131-4. Предпосылки причинного открытия, причинная достаточность и эквивалентные структуры.

## 15. Итоговое ограничение

AL-165 формализует не универсальную аксиому о том, что все механизмы мира независимы, а проверяемую архитектурную задачу: декомпозировать конкретную причинную модель, задать локальные mechanism contracts, исследовать инвариантность и автономность в определённых средах, обнаружить локальные изменения, сохранить альтернативы и проверить перенос на новых условиях. Инвариантность наблюдений не доказывает сама по себе истинность механизма; отсутствие обнаруженного изменения не доказывает неизменность; локальная модульность модели не гарантирует модульности реального объекта. AL-165 остаётся L1 до реализации и независимой проверки. Он не доказывает сознание, субъектность или достижение AGI.
