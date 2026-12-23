# AL-478 — Evidence invariants and read-only views

**Связанный пакет:** [AL-AR04-478](../architecture/00AR-04_AL-AR04-478_NEUROBIOLOGY_EXPERIMENTAL_REASONING_ACTIVE_SCIENCE.md).  
**Статус:** documentary L1; no new runtime owner.

## 88 invariants

1. AL-478 является documentary evidence supplement; он не создаёт новый runtime owner.
2. AL-073 остаётся владельцем единой Cognitive Identity/runtime.
3. AL-423 остаётся единственной canonical World Model.
4. AL-248/249/250 сохраняют владельцев экспериментального дизайна, причинных вмешательств и переносимости механизмов.
5. AL-468 сохраняет curiosity и information-seeking.
6. AL-441 сохраняет executive control, goal maintenance and monitoring.
7. AL-435 сохраняет confidence calibration and epistemic self-assessment.
8. AL-247 сохраняет predictive models and counterfactual simulation.
9. AL-095/100 сохраняют causal models and prediction-error revision.
10. AL-427 сохраняет decision selection.
11. AL-417 сохраняет real-world action authorization.
12. AL-420/028 сохраняют execution, dispatch, retry and cancellation.
13. AL-182/183 сохраняют provenance and event lineage.
14. AL-214 сохраняет learning and transfer.
15. AL-246/439/440 сохраняют attention, allocation and working memory.
16. AL-478 не создаёт second experimental planner, active-learning engine, scheduler or scientific agent.
17. Эксперимент должен начинаться с явно указанной научной цели.
18. Model discrimination, parameter estimation, prediction and mechanism testing — различные цели дизайна.
19. Expected information gain является критерием, а не универсальной целью любого эксперимента.
20. Снижение энтропии не гарантирует практическую или научную полезность информации.
21. Информация оценивается относительно конкретного explanandum и решений.
22. Дизайн должен учитывать стоимость, безопасность, этику и выполнимость.
23. Максимальная ожидаемая информация не оправдывает запрещённое вмешательство.
24. Допустимые дизайны образуют ограниченное множество; невозможные и неэтичные варианты исключаются.
25. Идентифицируемость проверяется до интерпретации оценённых параметров.
26. Модели с одинаковыми прогнозами в данном дизайне не различаются этим экспериментом.
27. Эксперимент должен стремиться к различающим прогнозам конкурирующих моделей.
28. Положительный результат не считается автоматическим подтверждением теории.
29. Отрицательный результат не считается автоматическим опровержением без проверки мощности и качества измерения.
30. Нулевой результат может быть информативным, если модели предсказывают разные вероятности нуля.
31. Контроль выбирается исходя из причинного вопроса.
32. Sham, negative, positive, baseline and active controls не взаимозаменяемы.
33. Манипуляция отделяется от измерения.
34. Побочные эффекты вмешательства учитываются как альтернативные причинные пути.
35. Confounders и selection effects должны быть представлены явно.
36. Единица анализа указывается и не подменяется количеством записей.
37. Технические повторы не являются независимыми биологическими/поведенческими наблюдениями.
38. Размер выборки и статистическая мощность обосновываются.
39. Остановка сбора данных задаётся заранее или корректно учитывается в последовательной схеме.
40. Множественные исходы и аналитические степени свободы документируются.
41. Exploratory и confirmatory analyses маркируются раздельно.
42. Гипотезы, сформулированные после просмотра результата, не выдаются за preregistered predictions.
43. Preregistration повышает прозрачность, но не гарантирует истинность гипотезы или корректность дизайна.
44. План исследования фиксирует исходы, исключения, методы и stopping rules до анализа.
45. Отклонения от протокола сохраняются с объяснением и временем.
46. Пилотный тест установки проверяет техническую работоспособность, а не подтверждает гипотезу.
47. Калибровка и синхронизация являются частью качества данных.
48. Дрейф, задержки и артефакты измерительной системы могут имитировать эффект.
49. Измерительный инструмент должен соответствовать операциональному определению конструкта.
50. Наблюдательное исследование не приравнивается к рандомизированному вмешательству.
51. Естественный эксперимент требует проверки предпосылок причинной идентификации.
52. Ecological validity и internal validity — разные измерения качества.
53. Лабораторный контроль может ограничивать переносимость в реальную среду.
54. Полевые данные могут включать неконтролируемые множественные причины.
55. Дизайн должен явно указывать trade-off между контролем и реализмом.
56. Adaptive design зависит от предыдущих результатов и требует моделирования этой зависимости.
57. Последовательный выбор данных не освобождает от контроля ошибки и stopping bias.
58. Active sampling отличается от открытого information search.
59. Curiosity-driven search может не совпадать с текущей инструментальной целью.
60. Information-seeking neuroscience остаётся неоднородной и развивающейся областью.
61. Нейронные сигналы информационной ценности не считаются универсальным алгоритмом выбора эксперимента.
62. Expected utility зависит от выбранной функции ценности и её допущений.
63. Оценка value of information должна учитывать цену получения и последствия ошибки.
64. Более дорогой эксперимент не обязательно более информативен.
65. Небольшое число тщательно выбранных наблюдений может быть полезнее большого нерелевантного массива.
66. Дизайн должен проверяться на чувствительность к prior и модельному misspecification.
67. Неверная модель генерации данных способна сделать расчёт EIG вводящим в заблуждение.
68. Model-disagreement stimuli могут повышать discriminability, но должны оставаться валидными для исследуемого домена.
69. Out-of-distribution тесты являются стресс-тестом обобщения, а не автоматически репрезентативной выборкой.
70. Выборка стимулов должна учитывать ecological prior и научную цель.
71. Каждый значимый возможный исход должен иметь заранее продуманную интерпретацию.
72. Нельзя выбирать только те результаты, которые благоприятны предпочитаемой гипотезе.
73. Отрицательные и неоднозначные результаты сохраняются.
74. Независимая репликация отличается от повторного анализа того же набора данных.
75. Репликация может не совпасть из-за контекста, популяции, инструмента или протокола; различия анализируются, а не скрываются.
76. Экспериментальный протокол должен быть воспроизводимым и достаточно полным.
77. Сырые данные, преобразования, код, версии инструментов и provenance должны быть связаны.
78. Изменение протокола создаёт новую версию, не переписывая историческую запись.
79. Обновление World Model производится только через AL-423 после проверки данных.
80. Confidence обновляется AL-435 на основании качества и диагностичности evidence.
81. Причинные выводы передаются AL-095/100 и AL-248/249/250 в рамках их полномочий.
82. Выбор следующего исследования не тождественен разрешению на его проведение.
83. AL-417 остаётся единственным владельцем разрешения реального действия.
84. Реальное выполнение не обходится через экспериментальный план или симуляцию.
85. Все исследования с людьми/животными/клиническими вмешательствами требуют отдельного этического разрешения.
86. Если допустимый дизайн отсутствует, система должна остановиться и сообщить ограничение.
87. Симуляция не подменяет эмпирическое подтверждение.
88. Структурная проверка документов не подтверждает нейробиологическую гипотезу.
89. Сценарии обзора остаются NOT_STARTED до фактического выполнения.
90. Read-only evidence views не меняют World Model, память, цели, confidence или action permissions.
91. Никакие внешние эксперименты не проводятся этим этапом.
92. Не запускать CI/GitHub Actions в рамках AL-478.
93. Ни один экспериментальный score не должен скрывать компромиссы между пользой, риском, затратой и качеством данных.

## 10 read-only evidence views

### EV478-V01 — Scientific objective

Research question, target phenomenon, goal class: model discrimination, parameter estimation, prediction, mechanism or discovery.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V02 — Hypothesis and model disagreement

Competing models, prior assumptions, predicted outcomes, discriminatory conditions and model overlap.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V03 — Information value and uncertainty

Expected information gain, decision relevance, uncertainty reduction, value of information, cost and sensitivity.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V04 — Design space and causal controls

Manipulations, measurements, controls, confounders, mediators, units of analysis and causal identifiability.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V05 — Measurement and apparatus validity

Calibration, reliability, resolution, drift, synchronization, pilot tests, artifacts and protocol deviations.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V06 — Sampling and statistical integrity

Population, sampling, power, repetitions, stopping rules, multiplicity, missingness and selection bias.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V07 — Adaptive and active sampling

Sequential selection, exploration vs task-relevant sampling, curiosity, history dependence and adaptive-design assumptions.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V08 — Ethics, safety and ecological validity

Permitted design space, risk, human/animal ethics, laboratory-field trade-offs and non-invasive alternatives.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V09 — Outcomes, replication and update

Outcome interpretation, null results, preregistration, exploratory/confirmatory separation, replication and provenance.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

### EV478-V10 — Canonical owner audit

Read-only mapping to AL-248/249/250/468/441/435/247/095/100/423/427/417/420/182/183/073.

Read-only evidence review; no canonical state mutation and no independent runtime registry.

## Structural checks

1. 36 unique sequential algorithms AL478.01–AL478.36.
2. 88 numbered invariants.
3. 10 unique evidence-view IDs EV478-V01–V10.
4. 96 unique review scenarios T391-001–T391-096, 8 groups × 12.
5. Every scenario remains NOT_STARTED until actually performed.
6. Existing owners AL-073/248/249/250/468/441/435/247/095/100/423/427/417/420/028/182/183 remain unchanged.
7. No second experimental planner, active-learning engine, scheduler or research agent.
