# AL-472 — Инварианты и read-only проекции

**Связанный документ:** [AL-AR04-472](../architecture/00AR-04_AL-AR04-472_NEUROBIOLOGY_BODY_SPATIAL_SENSORIMOTOR_MODEL.md).  
**Статус:** documentary L1; implementation absent.

## Назначение

Закрепить 76 архитектурных и эпистемических инвариантов телесного, пространственного и сенсомоторного представления. Проекции являются read-only аналитическими представлениями, не новыми подсистемами.

## Восемьдесят семь инвариантов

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

## Десять read-only проекций

### IM472-P01 — Body representation construct matrix

Body schema/image/ownership/awareness, operational definition, task, measure, timescale, evidence and dissociations.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P02 — Multisensory observation ledger

Vision, proprioception, vestibular, touch, audition and interoception with source, timestamp, latency, calibration, reliability and missingness.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P03 — Coordinate-frame transformation ledger

Named reference frames, transformation chain, units, calibration, uncertainty and reversibility.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P04 — Body and peripersonal space map

Personal/peripersonal/extrapersonal distinctions, body-part anchoring, task, posture, tool, defensive/exploratory function and temporal dynamics.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P05 — Predicted/observed sensorimotor state

AL-247 model revision, predicted effects, observed effects, residuals, delay, uncertainty and model revision provenance.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P06 — Reachability and affordance map

Agent/limb/tool configuration, object geometry, obstacles, swept volume, collision margins, force and task constraints.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P07 — Plasticity and adaptation evidence

Baseline, perturbation, adaptation, strategy, aftereffect, retention, transfer and recovery measures.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P08 — Neural evidence atlas

Somatosensory, parietal, premotor, vestibular, cerebellar and hippocampal findings with method, task and causal strength.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P09 — Sensor conflict and uncertainty register

Temporal/spatial mismatch, noise, drift, occlusion, dropout, calibration failure, alternative source hypotheses and unresolved conflicts.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

### IM472-P10 — Canonical architecture handoff

Read-only evidence proposals to AL-423/247/441/214/435/417/028/182/183 with owner, scope, maturity and prohibited duplication.

Read-only: не меняет canonical World Model, memory, goals, policy, action state, learning trajectory or authorization.

## Структурные проверки

1. Ровно 36 алгоритмов AL472.01–AL472.36.
2. Ровно 87 инвариантов.
3. Ровно 10 проекций IM472-P01–P10.
4. Ровно 96 уникальных сценариев T385-001–T385-096, восемь групп по 12.
5. Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
6. Сохранены владельцы AL-423/247/441/214/435/417/028/420/182/183/073.
7. Не создаётся второй World Model, body/spatial model, forward model, sensor fusion engine, planner, motor controller or executor.
