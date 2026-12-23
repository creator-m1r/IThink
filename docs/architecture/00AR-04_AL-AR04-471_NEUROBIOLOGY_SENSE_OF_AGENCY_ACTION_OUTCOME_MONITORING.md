# AL-AR04-471 — Нейробиология чувства авторства действий и мониторинга результатов

**Версия:** 1.0. **Статус:** исследовательское дополнение L1; документальная спецификация, не реализация.  
**Предпосылки:** AL-AR04-470; AL-247 (internal models, forward prediction, prediction error and counterfactual reasoning); AL-441 (executive control); AL-417 (action authorization); AL-028/420 (execution/orchestration); AL-423 (World Model); AL-435 (epistemic self-model); AL-214 (learning trajectory).  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-471 исследует, как биологические когнитивные системы связывают намерение, выбранное действие, моторные команды, прогнозируемые последствия, реальные сенсорные изменения и чувство контроля над результатом. Для IThink это важно не как создание отдельного «чувства авторства», а как точное различение:
- что субъект намеревался сделать;
- что он выбрал и что было разрешено;
- что реально отправлено на исполнение;
- кто/что исполнило операцию;
- какие внешние вмешательства произошли;
- что было предсказано;
- что действительно наблюдалось;
- какие причины могут объяснять outcome;
- какая часть причинного вклада и контроля подтверждена.

**Ключевое ограничение:** чувство авторства (*sense of agency*) не равно фактической причинности, полному контролю, моральной ответственности или юридической ответственности. AL-471 — evidence supplement, не новый владелец действия, причинности, планирования, self-model или исполнения.

## 2. Архитектурная конституция и владельцы

IThink остаётся одним когнитивным субъектом с одной Cognitive Identity, единой World Model, общей долговременной памятью и общим контекстом. AL-471 не вводит второй агент, параллельный планировщик, независимый action monitor или отдельный causal brain.

| Владелец | Каноническая ответственность | Граница AL-471 |
|---|---|---|
| AL-073 | Cognitive Identity/runtime | не создаёт второго субъекта |
| AL-247 | internal models, forward prediction, prediction error, counterfactual reasoning | не создаёт второй forward model |
| AL-095/100 | causal-model and prediction-error revision | не меняет причинную модель |
| AL-441 | executive control, goal maintenance, monitoring, recovery | не планирует и не управляет действиями |
| AL-427 | strategic valuation, trade-offs and choice | не выбирает действия |
| AL-417 | единственная authorization authority for external/consequential actions | agency score не выдаёт разрешение |
| AL-028/420 | orchestration, dispatch, retry, cancellation, execution workflow | не выполняет и не отменяет команды |
| AL-423 | единственная canonical World Model | не создаёт вторую модель мира |
| AL-435 | integrated epistemic self-model, understanding, competence and self-assessment | не создаёт второй self-model |
| AL-105/107 | confidence/metacognitive signals and uncertainty taxonomy | не создаёт второй confidence/uncertainty engine |
| AL-214 | learning trajectory and skill acquisition | не обновляет навыки самостоятельно |
| AL-182/183 | provenance and event lineage | не создаёт второй provenance graph |

### Принцип разложения действия

`Intent → Selection → Authorization → Dispatch → Execution → Observation → Attribution → Learning proposal`

Это схема различения событий, а не обязательный последовательный runtime pipeline. Отдельные стадии могут отсутствовать, повторяться, выполняться внешней системой или прерываться. Каждый переход требует собственного provenance. Ни намерение, ни dispatch, ни наблюдение результата сами по себе не доказывают, что система контролировала результат.

## 3. Операциональные определения

- **Sense of agency (SoA):** субъективное чувство, что субъект управляет собственным действием и/или внешним событием через действие.
- **Action ownership:** отнесение действия к субъекту как инициатору/исполнителю; требует точного определения, что именно считается действием.
- **Authorship:** приписывание формирования/инициации действия определённому источнику; не равнозначно причинному контролю всего результата.
- **Intention:** представление о желаемом действии или результате в определённый момент времени.
- **Goal:** целевое состояние, относительно которого оценивается результат.
- **Volition:** степень, в которой действие выбрано субъектом, а не только вызвано инструкцией, принуждением, автоматизмом или внешним триггером.
- **Efference copy/corollary discharge:** биологические сигналы, связанные с копией моторной команды и прогнозом сенсорных последствий; программный журнал команд не становится таким сигналом по аналогии без отдельного обоснования.
- **Forward model:** модель, предсказывающая последствия команды/действия для сенсорного или внешнего состояния.
- **Comparator account:** объяснение, где предсказанные последствия сопоставляются с фактической обратной связью.
- **Goal-based/ideomotor account:** объяснение, где agency зависит от соответствия наблюдаемого результата представленной цели/эффекту действия.
- **Sensory attenuation:** изменение обработки/восприятия ожидаемых self-generated sensory effects; исследовательский proxy, не универсальный индикатор agency.
- **Intentional binding:** субъективное временное сближение добровольного действия и связанного исхода; косвенная мера, чувствительная к дизайну задачи.
- **Implicit agency measure:** поведенческая/перцептивная мера, не требующая прямого вербального заявления «я контролировал».
- **Explicit agency judgment:** прямой отчёт или оценка степени авторства/контроля.
- **Action-outcome contingency:** статистическая и причинная связь между действием и результатом с учётом базовой частоты и альтернативных причин.
- **External intervention:** изменение действия/результата человеком, автоматикой, инструментом, сетью, средой или иным внешним механизмом.
- **Shared agency:** распределённый контроль/вклад нескольких участников или систем в совместное действие.
- **Causal contribution:** фактический вклад действия/события в результат; не тождественен чувству авторства.
- **Controllability:** реальная возможность изменять определённые переменные в допустимом диапазоне при данных ограничениях и задержках.
- **Recoverability:** возможность безопасно остановить, отменить или компенсировать последствия операции.
- **Action provenance:** проверяемая цепочка источника, разрешения, исполнения, вмешательств и наблюдаемого результата.

## 4. Конкурирующие модели чувства авторства

### 4.1 Comparator / predictive account

Классическая схема: намерение и моторная команда сопровождаются предсказанием последствий; наблюдаемая обратная связь сопоставляется с прогнозом; mismatch может влиять на оценку авторства. Эта рамка имеет экспериментальные основания и остаётся важной для моторного контроля. <https://doi.org/10.1038/nrn.2017.14>

### 4.2 Goal-based / ideomotor account

Исследование Schreiner et al. (2025) показало в двух задачах управления курсором, что чувство agency лучше объяснялось соответствием perceptual feedback поставленной цели, а не соответствием predicted и actual feedback в классическом comparator варианте. Это серьёзное уточнение, но не доказательство отсутствия predictive mechanisms во всех других задачах. <https://doi.org/10.1016/j.isci.2025.112583>

### 4.3 Retrospective causal inference

Человек может выводить авторство постфактум по временной близости мысли/намерения, соответствию действия и отсутствию очевидной альтернативной причины. Поэтому сильное чувство авторства иногда возникает при ошибочной атрибуции. Необходимо хранить фактическую цепочку событий отдельно от субъективной оценки.

### 4.4 Cue integration and contextual models

Agency может зависеть от нескольких сигналов: volition, temporal/spatial congruence, sensory prediction, goal match, feedback reliability, outcome valence, social context and alternative causes. Вес cues зависит от задачи и условий. Нельзя заранее зафиксировать универсальную формулу или постоянные веса.

## 5. Измерения и ограничения

| Метод/показатель | Что может показать | Чего не доказывает |
|---|---|---|
| Explicit agency report | субъективная оценка контроля/авторства | фактическую причинность |
| Intentional binding | временное восприятие связи action-outcome | прямое измерение феноменального agency |
| Sensory attenuation | особенности обработки ожидаемого self-generated feedback | единственный neural marker agency |
| Action-outcome contingency | статистическую связь действия и исхода | отсутствие скрытой третьей причины |
| Prediction-feedback mismatch | расхождение модели и наблюдения | что причиной расхождения было действие |
| Goal-feedback congruence | соответствие результата цели | точность моторного прогноза |
| Neural activation | участие сети/области в задаче | уникальный «центр авторства» или субъективный опыт |
| Human/tool provenance | подтверждённые этапы исполнения | полный контроль над внешней средой |

Implicit and explicit measures могут расходиться. Intentional binding зависит от baseline, temporal estimation, task design and outcome context. Метаанализы 2025 года указывают, что свободный выбор и валентность результата влияют на implicit agency; положительные результаты могут усиливать self-attribution, но морально/физически значимые отрицательные исходы способны менять этот паттерн. <https://doi.org/10.1016/j.neubiorev.2025.106443>

## 6. Нейробиологические системы: распределённые, не локалистские объяснения

| Сеть/область | Исследовательские функции | Ограничение |
|---|---|---|
| Premotor cortex, SMA, pre-SMA | intention, action preparation, motor selection and monitoring | активация не доказывает сознательное намерение |
| Parietal cortex | sensorimotor integration, action effects, spatial/temporal correspondence | функции зависят от подregion and task |
| Temporoparietal junction (TPJ) | self/other attribution, multisensory and contextual integration | не специфический «центр agency» |
| Cerebellum | forward prediction, timing, sensorimotor adaptation and error processing | вклад в prediction не равен полному self-attribution |
| Insula and cingulate systems | salience, interoception, conflict, outcome monitoring | неспецифичность; нельзя приписывать одну функцию по активации |
| Fronto-parietal networks | integration of intention, action and observed consequences | сеть распределена и зависит от измеряемого аспекта agency |

Метаанализ нейровизуализации 2020 года выявлял bilateral TPJ clusters при decreased agency, но не специфический кластер для normal agency в использованном анализе. Это подчёркивает методологическую асимметрию: нейронные корреляты нарушения/снижения не дают автоматически карты нормального чувства авторства. <https://pubmed.ncbi.nlm.nih.gov/32502189/>

## 7. Тридцать шесть алгоритмов анализа доказательств

Каждый алгоритм — процедура чтения и критического анализа исследований, а не runtime компонент мозга. Все отсутствующие данные сохраняются как UNKNOWN/UNASSESSED; алгоритм не заполняет пробелы выдуманными событиями.

### AL471.01 — Decompose agency constructs

Разделить sense of agency, action ownership, motor control, intention, authorship, causal responsibility, outcome control, self-recognition and explicit agency judgment. Для каждого указать operational definition, observable measure and excluded meanings. Не объединять субъективное чувство контроля с фактической причинной ответственностью.

### AL471.02 — Bind action identity and provenance

Связать анализируемое действие с уникальными action/event IDs, initiating request, goal revision, authorization, executor, tool/device, parameters, timestamps and provenance. Не приписывать субъекту событие лишь потому, что оно произошло после его запроса.

### AL471.03 — Reconstruct intention and goal state

Зафиксировать намерение и целевое состояние на момент решения, включая альтернативы, неопределённость, приоритеты и возможные изменения цели. Не реконструировать прошлое намерение только из результата.

### AL471.04 — Separate action selection from execution

Разделить выбор действия, разрешение, dispatch, physical/software execution, completion, cancellation and external intervention. Сопоставлять каждый этап с AL-427, AL-417 и AL-028; не приписывать системе неисполненную или неразрешённую операцию.

### AL471.05 — Represent efference-copy evidence

В исследованиях моторного контроля определить, какие сигналы являются efference copy/corollary discharge, как они измеряются и какой уровень вывода допустим. Не переносить физиологический термин буквально на программный лог без обоснованной функциональной аналогии.

### AL471.06 — Assess forward-model prediction

Связать предсказанный сенсорный/средовой результат с конкретной версией внутренней модели AL-247, временем и доступной информацией. Сохранять распределение альтернатив и uncertainty; не подменять прогноз фактическим результатом.

### AL471.07 — Compare predicted and observed outcomes

Сопоставить прогноз и наблюдение по modality, coordinate frame, units, timing, latency, tolerance and context. Отдельно записать совпадение, расхождение, отсутствующее наблюдение и невалидный датчик.

### AL471.08 — Separate goal match from sensory prediction match

Сравнить comparator account (predicted sensory feedback vs actual feedback) с ideomotor/goal-based account (goal vs perceptual feedback). Учитывать Schreiner et al. 2025; не считать одну модель окончательно установленной.

### AL471.09 — Estimate temporal contingency

Оценить временную близость, причинную задержку, базовую частоту исхода, action-outcome contingency and competing events. Не считать простую последовательность во времени доказательством причинности.

### AL471.10 — Estimate spatial and kinematic congruence

Проверить соответствие направления, амплитуды, траектории, скорости, положения и кинематического профиля ожидаемому результату. Отделить sensor calibration error от action error.

### AL471.11 — Analyze sensory attenuation

Определить стимул, modality, action contingency, baseline and measurement method при изучении attenuation of self-generated sensory effects. Не трактовать attenuation как единственный или обязательный маркер agency.

### AL471.12 — Analyze intentional binding

Разделить action binding, outcome binding, interval estimation, clock task, baseline correction and explicit agency report. Рассматривать intentional binding как proxy, а не прямое чтение чувства авторства.

### AL471.13 — Distinguish implicit and explicit agency

Сопоставить implicit behavioral signatures, explicit judgments and subjective reports. Учитывать возможную диссоциацию; ни один тип измерения не является автоматически gold standard.

### AL471.14 — Assess volition and action choice

Разделить freely chosen, instructed, coerced, habitual, externally triggered and automatic actions. Учитывать возможность выбора и знание о причинных связях; не выводить свободу воли из одного поведенческого показателя.

### AL471.15 — Detect external intervention

Учитывать human override, tool intervention, safety interlock, scheduler, network response, actuator controller and environmental disturbance. Записывать вмешательство как отдельное причинное событие, не маскируя его под собственное действие.

### AL471.16 — Model partial and shared agency

Разделить индивидуальный вклад, совместное управление, делегированное выполнение, автоматизацию и распределённую причинность. Указывать, какие компоненты контролировал каждый участник и кто имел возможность остановки.

### AL471.17 — Attribute action source probabilistically

Оценивать гипотезы self, other agent, automation, environment, coincidence and unknown source по отдельности. Учитывать prior, evidence reliability, causal alternatives and provenance; не принуждать к бинарной self/other метке.

### AL471.18 — Separate authorship from responsibility

Различать фактическое причинное участие, намерение, предсказуемость, контроль, знание, нормативную ответственность и юридическую ответственность. Последние требуют отдельной нормативной рамки и не выводятся из neural agency measures.

### AL471.19 — Analyze outcome valence and self-serving bias

Учитывать позитивность/негативность исхода, мотивационную значимость, социальную и моральную значимость. Проверять, меняется ли self-attribution при успехе/неудаче; не считать attribution объективным только потому, что он субъективно силён.

### AL471.20 — Detect agency under altered feedback

Классифицировать задержку, шум, gain, spatial offset, visual remapping, auditory mismatch and missing feedback. Сохранять фактическую манипуляцию и её контроль; не смешивать экспериментальную аномалию с естественной ошибкой.

### AL471.21 — Distinguish prediction error from causal error

Разделить mismatch модели и наблюдения, ошибку измерения, внешнее вмешательство, неверную причинную модель, stochastic outcome and action execution failure. Направлять модельную ревизию AL-247/095/100.

### AL471.22 — Analyze action stopping and cancellation

Разделить stop intention, authorization revocation, command cancellation, physical stopping latency and residual effects. Отсутствие нового dispatch не доказывает прекращение уже запущенного физического процесса.

### AL471.23 — Evaluate controllability and recoverability

Определить, какие переменные реально доступны для управления, диапазон воздействия, задержку, наблюдаемость, ограничения и безопасное восстановление. Не отождествлять наблюдение с контролем.

### AL471.24 — Assess agency in tool-mediated action

Разложить tool chain: user/system intent, orchestrator, model, connector, API, external service, device and environment. Каждое звено получает собственные inputs/outputs, authority and failure modes.

### AL471.25 — Analyze human-machine joint control

Разделить human command, system suggestion, shared control, automatic correction, human override and final outcome. Учитывать распределение контроля и прозрачность автоматизации.

### AL471.26 — Analyze agency during learning and practice

Сопоставить изменение motor/task skill, prediction accuracy, agency measures and strategy. Учитывать Dempsey-Jones et al. 2023: implicit signatures могут меняться при практике; не предполагать линейный рост agency вместе с мастерством.

### AL471.27 — Evaluate action-outcome learning

Определить, как outcome feedback изменяет модель связи action→effect, с учётом delay, reliability, causal attribution and alternative causes. Передавать learning updates владельцам AL-214/247; не менять модель самостоятельно.

### AL471.28 — Analyze agency under uncertainty

Оценивать как неопределённость намерения, эффекта, сенсорного наблюдения, causal model and source attribution меняет agency judgment. Сохранять тип неопределённости через AL-107.

### AL471.29 — Assess neural network evidence

Классифицировать premotor/SMA/pre-SMA, parietal, TPJ, insula, cerebellar and subcortical findings по задаче, методу, контрасту и причинной силе. Не создавать карту «центров авторства».

### AL471.30 — Assess temporoparietal evidence

Проверить, связано ли TPJ activity с нарушением self-other attribution, multisensory integration, perspective or attentional reorienting. Не считать активацию TPJ специфичной для agency.

### AL471.31 — Assess cerebellar predictive contributions

Оценить evidence по сенсомоторному prediction, timing, adaptation and error correction в cerebellum. Не отождествлять contribution к прогнозу с полным чувством авторства.

### AL471.32 — Classify causal strength of agency evidence

Разделить correlational fMRI/EEG, behavioral manipulation, lesion, stimulation and computational modeling. Указать causal scope, sample, controls and alternative explanations.

### AL471.33 — Audit cross-species and non-motor transfer

Разделить motor agency, cognitive agency, speech, tool use, animal action monitoring and artificial tool orchestration. Не переносить выводы между видами/доменами без функционально эквивалентной задачи.

### AL471.34 — Preserve negative and ambiguous agency cases

Сохранять no-agency, ambiguous, shared, externally caused, unobserved and conflicting attributions. Не преобразовывать неопределённость в искусственно уверенную историю.

### AL471.35 — Synthesize evidence and route proposals

Свести findings по конструкту, задаче, измерению, population, neural method, causal strength and limitations; передать соответствующим владельцам AL-247/441/417/028/423/435/214. Не создавать новый runtime owner.

### AL471.36 — Research synthesis, confidence limits and architecture handoff

Сопоставить результаты comparator, goal-based/ideomotor, retrospective inference and cue-integration accounts по конкретным задачам и измерениям; сформировать матрицу «claim → source → sample/task → measure → result → causal strength → alternative explanation → limitation → owner». Отдельно указать, какие выводы поддерживаются независимыми линиями данных, какие остаются спорными и какие являются только функциональной аналогией. Передать proposals AL-247/095/100/441/417/028/423/435/214/182/183. Запретить универсальные веса cue integration, автоматическую причинную атрибуцию и утверждения о субъективном опыте ИИ. Output: versioned evidence synthesis with unresolved questions; no runtime mutation.

## 8. Передача в существующую архитектуру

| Владелец | Evidence handoff | Запрещённое действие AL-471 |
|---|---|---|
| AL-247 | forward predictions, prediction/observation mismatch, counterfactual alternatives | не строит второй forward model |
| AL-095/100 | causal alternatives and model-revision evidence | не меняет causal model |
| AL-441 | monitoring, goal continuity, stop/recovery evidence | не управляет исполнительным контролем |
| AL-427 | choice/volition distinctions and trade-off evidence | не выбирает действие |
| AL-417 | evidence boundaries around authorization and intervention | не выдаёт permission |
| AL-028/420 | event lifecycle and execution provenance requirements | не dispatch/cancel/execute |
| AL-423 | validated external-state observations and uncertainty | не создаёт second World Model |
| AL-435 | epistemic self-attribution, confidence limits, unresolved source | не создаёт second self-model |
| AL-214 | learning evidence and skill/agency dissociation | не меняет learning trajectory |
| AL-182/183 | event/action lineage requirements | не создаёт provenance graph |

Передача — read-only evidence proposal. Канонический владелец самостоятельно оценивает возможность включения. Никакая agency assessment не заменяет action authorization, safety constraints, tool permission or real-world verification.

## 9. Семьдесят шесть инвариантов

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

## 10. Десять read-only проекций

### IM471-P01 — Action/event provenance ledger

Action IDs, initiator, intent revision, authorization, executor, tool chain, interventions, timestamps and immutable event lineage.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P02 — Intention and goal snapshot

Goal state, selected option, alternatives, constraints, confidence, intention timing and subsequent goal changes.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P03 — Predicted/observed outcome comparison

AL-247 model revision, predicted effects, observed effects, modalities, units, time, tolerances and missing observations.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P04 — Agency attribution hypotheses

Self, other, automation, environment, coincidence, shared and unknown causal hypotheses with evidence and uncertainty.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P05 — Implicit/explicit agency measures

Intentional binding, sensory attenuation, explicit report, task design, baseline and known measurement limitations.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P06 — Control and intervention map

Control authority, controllable variables, human override, safety interlock, external disturbances, stopping latency and recoverability.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P07 — Shared and tool-mediated agency map

Human, model, orchestrator, connector, API, device and environment contributions with authority and failure boundaries.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P08 — Error and causal discrepancy map

Prediction mismatch, sensor error, execution error, external intervention, causal-model error and unresolved alternatives.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P09 — Neural evidence atlas

Brain region/signal, task, method, contrast, population, causal strength, alternative function and replication limits.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.
### IM471-P10 — Architecture handoff and evidence maturity

Traceability to AL-247/441/417/028/423/435/214, evidence maturity, open questions and prohibited ownership duplication.

**Режим:** read-only evidence view. Не меняет action state, event provenance, World Model, memory, goal, policy, learning trajectory or authorization.

## 11. Критерии документальной зрелости L1

- 36 алгоритмов AL471.01–AL471.36.
- 76 инвариантов.
- 10 read-only projections IM471-P01–P10.
- EXP-384: 96 уникальных сценариев T384-001–T384-096, восемь групп по 12, все NOT_STARTED.
- Research 59: 12 библиографических источников и 3 синтезирующие записи.
- Все competing models (comparator, goal-based/ideomotor, retrospective inference, cue integration) представлены без преждевременного выбора одной универсальной модели.
- Сохранено разложение intent/selection/authorization/dispatch/execution/observation/attribution/learning.
- Нет нового runtime, SQL, executor, planner, forward model, agency controller, self-model or World Model.
- Не заявляются эксперименты, клинические процедуры, нейрозаписи/стимуляции, независимые репликации, benchmark, CI или GitHub Actions.
- Структурные проверки документов не доказывают нейронную причинность, субъективный опыт, свободу воли или AGI.
