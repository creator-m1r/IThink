# AL-471 — Инварианты и read-only проекции

**Связанный документ:** [AL-AR04-471](../architecture/00AR-04_AL-AR04-471_NEUROBIOLOGY_SENSE_OF_AGENCY_ACTION_OUTCOME_MONITORING.md).  
**Статус:** documentary L1; implementation absent.

## Назначение

Закрепить 72 архитектурных и эпистемических инварианта. Десять проекций — аналитические read-only представления, не новые подсистемы.

## Семьдесят шесть инвариантов

1. AL-471 является исследовательским и документальным дополнением; runtime реализации нет.
2. AL-073 остаётся единственным владельцем Cognitive Identity/runtime.
3. AL-423 остаётся единственной канонической World Model.
4. AL-247 остаётся владельцем internal models, forward prediction, prediction error and counterfactual reasoning.
5. AL-095/100 сохраняют владельцев causal-model and prediction-error revision.
6. AL-441 сохраняет владельца executive control, goal maintenance, monitoring and recovery.
7. AL-427 сохраняет владельца strategic valuation, action choice and trade-offs.
8. AL-417 сохраняет единственную авторизацию внешних и consequential actions.
9. AL-028/420 сохраняют orchestration, dispatch, retry, cancellation and execution workflow.
10. AL-435 сохраняет integrated epistemic self-model and metacognitive self-assessment.
11. AL-105 сохраняет confidence and metacognitive monitoring interfaces.
12. AL-107 сохраняет uncertainty taxonomy, ignorance map and epistemic risk.
13. AL-214 сохраняет learning trajectory and skill acquisition process.
14. AL-182/183 and canonical provenance services сохраняют event/action provenance.
15. AL-471 не создаёт второй agency model, action controller, planner, causal engine, forward model, executor или self-model.
16. Sense of agency — субъективное чувство контроля; оно не тождественно фактическому контролю.
17. Action ownership не тождественна causal responsibility.
18. Causal responsibility не тождественна моральной или юридической ответственности.
19. Намерение, выбор, разрешение, dispatch, execution и outcome являются разными событиями.
20. Событие после действия не становится причинённым этим действием только из-за временной последовательности.
21. Action ID и event provenance обязательны для атрибуции действия.
22. Каждое звено tool chain имеет отдельный источник, полномочия, входы, выходы и возможные отказы.
23. Предсказанный outcome и наблюдаемый outcome сохраняются раздельно.
24. Forward-model prediction — гипотеза внутренней модели, а не факт среды.
25. Efference copy/corollary discharge в биологии не приравнивается автоматически к программному журналу команд.
26. Comparator model — влиятельная, но не единственная модель agency.
27. Goal-based/ideomotor account должен анализироваться наряду с comparator account.
28. Сопоставление goal и outcome не эквивалентно сопоставлению predicted sensory feedback и actual feedback.
29. Различные модели могут объяснять разные уровни и задачи agency.
30. Нельзя объявлять спор моделей окончательно решённым одним экспериментом.
31. Temporal contingency сама по себе не доказывает causal agency.
32. Пространственная/кинематическая congruence требует корректных координат, единиц и калибровки.
33. Sensory attenuation — один из исследуемых признаков, не универсальный критерий agency.
34. Intentional binding — proxy; он не является прямым измерением субъективного чувства авторства.
35. Implicit and explicit agency measures могут расходиться.
36. Самоотчёт об авторстве не доказывает фактическое причинное участие.
37. Отсутствие самоотчёта не доказывает отсутствия внутреннего monitoring.
38. Freely chosen, instructed, coerced, habitual and externally triggered actions различаются.
39. Внешнее вмешательство должно сохраняться как отдельное событие.
40. Self, other, automation, environment, coincidence and unknown source не сводятся к бинарному выбору без оснований.
41. Shared agency допускает распределённый вклад нескольких участников и систем.
42. У каждого участника совместного действия фиксируются область контроля и возможность остановки.
43. Успех и неудача могут смещать self-attribution; валентность outcome обязательна для интерпретации.
44. Positive outcome не доказывает авторство; negative outcome не опровергает его.
45. Feedback delay, noise, gain, remapping and missing data должны быть описаны.
46. Измерительная ошибка отделяется от ошибки действия.
47. Prediction error отделяется от causal-model error и external intervention.
48. Ошибку исполнения нельзя автоматически считать ошибкой намерения.
49. Команда stop, отмена dispatch и фактическая остановка процесса — разные состояния.
50. Отмена программной задачи не доказывает прекращения физического движения или внешнего эффекта.
51. Наблюдаемость состояния не означает управляемость состояния.
52. Controllability, latency, actuator limits and safety constraints должны быть явными.
53. Tool-mediated agency требует разложения по всем звеньям исполнения.
54. Human-machine joint control не должно маскировать вклад человека и автоматизации.
55. Повышение мастерства не означает автоматического роста agency measure.
56. Practice может изменять implicit agency signatures независимо от точности навыка.
57. Action-outcome learning принадлежит AL-214/247; AL-471 не обновляет модели самостоятельно.
58. Uncertainty type сохраняется через AL-107, не заменяется общей оценкой.
59. Confidence in authorship не заменяет causal evidence.
60. TPJ activity не является специфическим доказательством agency.
61. Premotor/SMA/pre-SMA activity не является единственным neural source of agency.
62. Cerebellar prediction contribution не равна полному self-attribution.
63. Neural activation не доказывает субъективное чувство авторства.
64. fMRI/EEG association не равна causal mechanism.
65. Lesion/stimulation evidence ограничено областью вмешательства, выборкой и задачей.
66. Cross-species agency requires task-equivalence analysis.
67. Motor agency findings не переносятся автоматически на abstract reasoning или software tool use.
68. Negative, ambiguous, shared and unknown attributions должны сохраняться.
69. Read-only projections не меняют action state, World Model, memory, goals or authorization.
70. AL-471 не выдаёт permission и не обходит AL-417.
71. AL-471 не dispatch-ит, не отменяет и не исполняет действия вместо AL-028.
72. AL-471 не меняет goal hierarchy или sequence AL-441/427.
73. Все сценарии EXP-384 начинаются NOT_STARTED.
74. Документальная проверка не доказывает нейронную причинность или субъективный опыт.
75. AL-471 не заявляет consciousness, free will, complete agency attribution or AGI.
76. Все выводы сохраняют источник, популяцию, задачу, метод, альтернативы и неопределённость.

## Десять read-only проекций

### IM471-P01 — Action/event provenance ledger

Action IDs, initiator, intent revision, authorization, executor, tool chain, interventions, timestamps and immutable event lineage.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P02 — Intention and goal snapshot

Goal state, selected option, alternatives, constraints, confidence, intention timing and subsequent goal changes.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P03 — Predicted/observed outcome comparison

AL-247 model revision, predicted effects, observed effects, modalities, units, time, tolerances and missing observations.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P04 — Agency attribution hypotheses

Self, other, automation, environment, coincidence, shared and unknown causal hypotheses with evidence and uncertainty.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P05 — Implicit/explicit agency measures

Intentional binding, sensory attenuation, explicit report, task design, baseline and known measurement limitations.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P06 — Control and intervention map

Control authority, controllable variables, human override, safety interlock, external disturbances, stopping latency and recoverability.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P07 — Shared and tool-mediated agency map

Human, model, orchestrator, connector, API, device and environment contributions with authority and failure boundaries.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P08 — Error and causal discrepancy map

Prediction mismatch, sensor error, execution error, external intervention, causal-model error and unresolved alternatives.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P09 — Neural evidence atlas

Brain region/signal, task, method, contrast, population, causal strength, alternative function and replication limits.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P10 — Architecture handoff and evidence maturity

Traceability to AL-247/441/417/028/423/435/214, evidence maturity, open questions and prohibited ownership duplication.

Read-only: не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.

## Структурные проверки

1. Ровно 36 алгоритмов AL471.01–AL471.36.
2. Ровно 76 инвариантов.
3. Ровно 10 проекций IM471-P01–P10.
4. Ровно 96 уникальных сценариев T384-001–T384-096, восемь групп по 12.
5. Каждый сценарий остаётся NOT_STARTED до фактического выполнения.
6. Сохранены владельцы AL-247/095/100/441/427/417/028/420/423/435/214/182/183/073.
7. Не создаётся второй forward model, action executor, agency controller, self-model, provenance graph или World Model.
