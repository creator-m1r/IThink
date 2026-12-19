# AL-AR04-310 — обратная связь, оценка последствий и обучение на результатах действий

**Идентификатор:** AL-AR04-310  
**Версия:** 1.0  
**Уровень готовности:** L1 — архитектурная спецификация и проектные тестовые сценарии  
**Реализация:** не заявляется  
**Исполнение тестов:** не заявляется  
**Обязательное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение и границы

AL310 определяет замкнутый, проверяемый контур обратной связи между прогнозом, действием, наблюдаемым исходом, оценкой последствий и предложением обучения. Его задача — не просто хранить историю успехов и ошибок, а устанавливать, что именно было предсказано, что действительно наблюдалось, насколько надёжны измерения, какие части результата объяснимы и какие изменения допустимо предложить.

AL310 потребляет:
- прогнозы, критерии результата и планы из AL308;
- решения, permits, команды, receipts и execution dossiers из AL309;
- метаконтроль и калибровку из AL300;
- фактические и гипотетические слои мира из AL301;
- временные ряды и эпизоды из AL302;
- физические модели и uncertainty из AL303;
- механистические причинные гипотезы из AL304;
- адаптационные режимы из AL305;
- журналы целостности и восстановления из AL306–AL307;
- объяснения и provenance из AL299.

AL310 не выполняет действие, не выдаёт permit, не редактирует первичные свидетельства, не переписывает факты задним числом и не активирует изменение ядра, Конституции, ACL или security policy. Она создаёт оценку и learning/change proposals. Их применение регулируется отдельным governance gate.

## 2. Главный цикл

`Prediction → Action → Observation → Outcome Classification → Error Analysis → Causal Assessment → Performance Evaluation → Learning Proposal → Independent Validation → Governed Release → Post-Release Monitoring`

Каждый переход имеет отдельную запись и состояние. Нельзя считать, что успешный receipt доказывает ожидаемый эффект; что ошибка прогноза означает ошибку алгоритма; что изменение метрики вызвано последним действием; или что улучшение на одном наборе задач переносится на все контексты.

## 3. Семантические различия

- **Prediction:** утверждение о будущем исходе, зафиксированное до его наблюдения.
- **Expected outcome:** диапазон/распределение/условия результата, которые ожидались.
- **Observation:** зарегистрированное измерение с источником и качеством.
- **Outcome:** классификация того, что произошло по заданным критериям.
- **Prediction error:** различие между прогнозом и совместимым наблюдением.
- **Execution error:** отклонение фактического исполнения от разрешённой команды/контракта.
- **Decision error:** выбор, который оказался хуже допустимой альтернативы по заранее определённым критериям, с учётом доступной на момент выбора информации.
- **Model error:** несоответствие предположений/предсказаний модели подтверждённым данным; причина может оставаться неидентифицированной.
- **Causal effect:** оценка эффекта вмешательства, допустимая только при выполнении предпосылок идентификации.
- **Learning candidate:** предложение изменить модель, параметры, стратегию или навык; ещё не действующая версия.

## 4. Предварительная регистрация прогноза

Перед действием или до наступления прогнозируемого события система сохраняет:
- PredictionID и immutable PredictionRevision;
- время регистрации и identity компонента-прогнозиста;
- входные данные, их версии и provenance;
- целевую переменную, единицы и population/context;
- горизонт и окно наблюдения;
- ожидаемое распределение, диапазон или точечное значение;
- критерии успеха/неуспеха и метрику оценки;
- uncertainty и основание её оценки;
- альтернативные сценарии и известные confounders;
- связь с Goal/Intention/Plan/Action;
- условия, при которых прогноз признаётся неоцениваемым.

Прогноз, записанный после наблюдения результата, маркируется retrospective и не участвует в честной оценке способности прогнозировать. Исправление ошибки в исходной записи оформляется отдельным correction event, не заменяя первоначальную ревизию.

## 5. Наблюдение и доказательства

Каждое наблюдение должно содержать:
- источник, sensor/executor identity и channel;
- timestamp, clock domain, precision и возможную задержку;
- единицу измерения, калибровку и преобразования;
- uncertainty, missingness и quality flags;
- цепочку provenance и подпись, если доступны;
- ссылку на baseline и окно наблюдения;
- статус trusted / unverified / disputed / invalid;
- связь с execution receipt и external state diff.

Отчёт executor — один источник данных, но не универсальный ground truth. Для существенных внешних эффектов требуется независимое измерение или сверка. Неполные, повреждённые и неподтверждённые наблюдения сохраняются, но не превращаются в verified facts.

## 6. Классификация исходов

Минимальные outcome classes:
- SUCCESS — критерии успеха подтверждены;
- PARTIAL — подтверждена часть критериев;
- FAILURE — критерии не выполнены в валидном окне;
- NO_EFFECT — измеримый эффект не обнаружен в пределах чувствительности метода;
- ADVERSE — зафиксирован нежелательный эффект;
- UNKNOWN — исход не установлен;
- NOT_EVALUABLE — критерии/данные не позволяют провести оценку;
- PENDING — окно наблюдения ещё не завершено.

SUCCESS не означает, что действие было разрешено или безопасно. FAILURE не означает, что решение было ошибочным. NO_EFFECT не доказывает абсолютное отсутствие эффекта. NOT_EVALUABLE не приравнивается к FAILURE, а UNKNOWN не приравнивается к SUCCESS.

## 7. Разложение отклонений

AL310 разделяет потенциальные источники отклонения:
1. ошибка постановки задачи или success criterion;
2. ошибка прогноза;
3. недостаточность/смещение измерений;
4. нарушение или неполнота исполнения;
5. изменение среды и контекста;
6. неучтённый побочный эффект;
7. неверная причинная модель;
8. случайная вариация;
9. data drift/concept drift;
10. неидентифицированная причина.

Разложение не всегда однозначно. Если данные не позволяют отличить две причины, обе остаются конкурирующими гипотезами. Нельзя принудительно распределять 100% ошибки между категориями ради красивого отчёта.

## 8. Причинная оценка

До формулировки причинного вывода фиксируются:
- estimand — какой именно эффект оценивается;
- treatment/exposure — какое воздействие сравнивается;
- outcome — какая переменная является результатом;
- population, context и time horizon;
- causal graph и предположения;
- confounders, selection mechanisms, missingness и interference;
- дизайн сравнения: randomization, quasi-experiment, observational adjustment, interrupted time series или иной метод;
- sensitivity analysis и альтернативные объяснения.

Ассоциация после действия сама по себе не является доказательством эффекта действия. Контрфактический результат остаётся оценкой/гипотезой, а не фактом наблюдаемого мира. Causal claim ограничен областью, для которой проверены предпосылки.

## 9. Оценка качества прогнозов и стратегий

Оценка ведётся по заранее определённым окнам и сопоставимым задачам:
- point prediction: signed error, MAE/RMSE или предметная loss function;
- probabilistic prediction: proper scoring rules, calibration/reliability;
- ranking/discrimination: метрики различения и ранжирования;
- selective prediction: coverage-risk при воздержании;
- robustness: качество при изменении контекста;
- tail risk: редкие тяжёлые отклонения;
- subgroup/segment performance: различия по доменам и режимам;
- reproducibility: независимые повторения;
- uncertainty: confidence/credible intervals и sample size.

Ни одна метрика не универсальна. Calibration и discrimination — разные свойства. Средняя ошибка не заменяет распределение ошибок и анализ хвостов. Качество всегда относится к конкретной версии модели, задаче, population, периоду и протоколу измерения.

## 10. Drift и изменение среды

Различать:
- data quality drift;
- covariate/input drift;
- label/prior shift;
- concept drift;
- сезонность и повторяющиеся режимы;
- структурный regime change;
- изменение измерительного процесса;
- изменение policy или execution protocol.

Сигнал drift запускает диагностику, а не автоматическую замену модели. Изменение распределения входов не доказывает ухудшение качества. При отсутствии ground truth система обязана явно указать, что обнаруживает только прокси-сигнал, а не подтверждённую деградацию.

## 11. Защита от патологической обратной связи

Система проверяет:
- reward hacking и Goodhart-like optimization;
- self-confirming loops, когда собственный output становится якобы независимым evidence;
- feedback contamination и synthetic labels;
- adaptive overfitting к evaluation set;
- leakage и повторение данных;
- selection bias и survivorship bias;
- деградацию побочных метрик при росте целевой;
- изменение поведения пользователей/среды из-за самой системы;
- конфликт интересов и качество человеческих оценок.

Стратегия не может объявить себя успешной только потому, что увеличила собственную метрику. Необходимы независимые показатели результата, ограничения безопасности и проверка побочных эффектов.

## 12. Обучение и управление версиями

AL310 формирует LearningCandidate:
- исходная проблема и evidence bundle;
- текущая и предлагаемая версии;
- точный diff параметров/процедур;
- гипотеза ожидаемого улучшения;
- тесты регрессии и независимые holdout tests;
- out-of-domain/transfer evaluation;
- safety and side-effect assessment;
- rollback conditions;
- reviewer/evaluator identities;
- governance approval reference.

Сначала создаётся candidate version. Она оценивается в изолированном контуре, затем — в shadow/canary режиме, если это разрешено. Только после независимой оценки и governance approval возможна публикация. Предыдущая версия сохраняется, а rollback возвращает ссылку на неё без стирания истории.

## 13. Машина состояний feedback cycle

`PREDICTION_REGISTERED → ACTION_LINKED → OBSERVATION_OPEN → EVIDENCE_COLLECTED → OUTCOME_CLASSIFIED → ERROR_ANALYZED → CAUSAL_REVIEWED → PERFORMANCE_AGGREGATED → LEARNING_PROPOSED → INDEPENDENTLY_EVALUATED → GOVERNANCE_PENDING → CANARY → MONITORED → CLOSED`

Альтернативные состояния:
`PENDING`, `UNKNOWN`, `NOT_EVALUABLE`, `DISPUTED`, `INCIDENT`, `DRIFT_ALERT`, `REJECTED`, `ROLLED_BACK`, `ESCALATED`.

Ни одно состояние не должно пропускать обязательные проверки. Закрытие feedback cycle не означает, что все причинные вопросы решены.

## 14. Процедурная спецификация

### AL310.01 — Регистрация обязательства прогноза

**Назначение.** Создать OutcomePrediction до действия или до наступления проверяемого события; сохранить время фиксации, прогнозирующий компонент и входную ревизию.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Создать OutcomePrediction до действия или до наступления проверяемого события; сохранить время фиксации, прогнозирующий компонент и входную ревизию.
4. Проверить ограничение: Нельзя задним числом редактировать исходный прогноз.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.01`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.02 — Формализация ожидаемого результата

**Назначение.** Разложить ожидаемый результат на проверяемые переменные, допустимые диапазоны, сроки и критерии успеха.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Разложить ожидаемый результат на проверяемые переменные, допустимые диапазоны, сроки и критерии успеха.
4. Проверить ограничение: Расплывчатая цель не превращается в измеримый факт.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.02`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.03 — Фиксация базовой линии

**Назначение.** Сохранить baseline состояния до вмешательства и его происхождение.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сохранить baseline состояния до вмешательства и его происхождение.
4. Проверить ограничение: Без baseline нельзя приписывать системе изменение состояния.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.03`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.04 — Регистрация причинной гипотезы

**Назначение.** Записать предполагаемый механизм, причинные связи, confounders и конкурирующие объяснения.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Записать предполагаемый механизм, причинные связи, confounders и конкурирующие объяснения.
4. Проверить ограничение: Предполагаемая причина маркируется как гипотеза.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.04`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.05 — Планирование окна наблюдения

**Назначение.** Задать временные точки, горизонты, частоту измерений и условия завершения наблюдения.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Задать временные точки, горизонты, частоту измерений и условия завершения наблюдения.
4. Проверить ограничение: Преждевременное измерение не объявляется окончательным исходом.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.05`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.06 — Определение метрик результата

**Назначение.** Назначить метрики, единицы, шкалы, aggregation rules и допустимые диапазоны.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Назначить метрики, единицы, шкалы, aggregation rules и допустимые диапазоны.
4. Проверить ограничение: Несопоставимые метрики не смешиваются без обоснованного преобразования.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.06`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.07 — Сбор receipt и телеметрии

**Назначение.** Получить подтверждения AL309, executor logs, sensor observations и внешние state diffs.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Получить подтверждения AL309, executor logs, sensor observations и внешние state diffs.
4. Проверить ограничение: Отчёт исполнителя отделяется от независимого наблюдения.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.07`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.08 — Проверка происхождения наблюдений

**Назначение.** Проверить источник, подпись, timestamp, калибровку прибора, цепочку преобразований и права доступа.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить источник, подпись, timestamp, калибровку прибора, цепочку преобразований и права доступа.
4. Проверить ограничение: Неподтверждённое наблюдение сохраняется как unverified.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.08`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.09 — Синхронизация временных рядов

**Назначение.** Согласовать clock domains, latency, sampling intervals и uncertainty timestamps.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Согласовать clock domains, latency, sampling intervals и uncertainty timestamps.
4. Проверить ограничение: Нельзя искусственно упорядочить события с перекрывающимися интервалами времени.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.09`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.10 — Обнаружение пропусков данных

**Назначение.** Найти missingness, censored observations, sensor outages и selective reporting.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Найти missingness, censored observations, sensor outages и selective reporting.
4. Проверить ограничение: Отсутствующее измерение не подменяется нулём.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.10`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.11 — Оценка качества измерений

**Назначение.** Оценить точность, разрешение, повторяемость, воспроизводимость и известные смещения источника.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Оценить точность, разрешение, повторяемость, воспроизводимость и известные смещения источника.
4. Проверить ограничение: Качество источника сопровождает каждое измерение.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.11`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.12 — Сопоставление прогноза и результата

**Назначение.** Сопоставить прогнозную ревизию с наблюдением, учитывая окно и критерии.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сопоставить прогнозную ревизию с наблюдением, учитывая окно и критерии.
4. Проверить ограничение: Сравниваются только совместимые величины и горизонты.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.12`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.13 — Вычисление ошибки прогноза

**Назначение.** Рассчитать signed error, absolute error, residual, interval coverage или task-specific loss.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Рассчитать signed error, absolute error, residual, interval coverage или task-specific loss.
4. Проверить ограничение: Метрика ошибки хранит определение и единицы.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.13`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.14 — Разложение ошибки по компонентам

**Назначение.** Разделить ошибку модели, измерения, исполнения, среды, постановки задачи и случайную вариацию.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Разделить ошибку модели, измерения, исполнения, среды, постановки задачи и случайную вариацию.
4. Проверить ограничение: Компоненты могут быть неидентифицируемыми и тогда остаются UNKNOWN.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.14`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.15 — Оценка неопределённости результата

**Назначение.** Распространить uncertainty измерений, выборки и модели на оценку исхода.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Распространить uncertainty измерений, выборки и модели на оценку исхода.
4. Проверить ограничение: Неопределённость не скрывается точечной оценкой.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.15`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.16 — Классификация исхода действия

**Назначение.** Назначить SUCCESS, PARTIAL, FAILURE, NO_EFFECT, ADVERSE, UNKNOWN или NOT_EVALUABLE по критериям.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Назначить SUCCESS, PARTIAL, FAILURE, NO_EFFECT, ADVERSE, UNKNOWN или NOT_EVALUABLE по критериям.
4. Проверить ограничение: Невозможность оценки не равна неуспеху.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.16`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.17 — Проверка побочных и отложенных эффектов

**Назначение.** Сравнить фактические последствия с ожидаемыми side effects и наблюдать delayed outcomes.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сравнить фактические последствия с ожидаемыми side effects и наблюдать delayed outcomes.
4. Проверить ограничение: Отсутствие немедленного вреда не доказывает отсутствие отложенного.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.17`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.18 — Оценка соблюдения execution contract

**Назначение.** Сопоставить фактическую последовательность команд с permit, scope, limits и executor receipt.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сопоставить фактическую последовательность команд с permit, scope, limits и executor receipt.
4. Проверить ограничение: Корректный результат не оправдывает нарушение разрешённых границ.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.18`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.19 — Разделение ошибки решения и исполнения

**Назначение.** Определить, был ли выбран неверный вариант или правильный вариант исполнен неправильно.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Определить, был ли выбран неверный вариант или правильный вариант исполнен неправильно.
4. Проверить ограничение: Причины решения и качество выполнения имеют разные записи.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.19`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.20 — Обнаружение отклонений и инцидентов

**Назначение.** Выявить превышение лимитов, near miss, аномалии и непредвиденные эффекты.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Выявить превышение лимитов, near miss, аномалии и непредвиденные эффекты.
4. Проверить ограничение: Инцидент регистрируется даже при отсутствии ущерба.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.20`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.21 — Сравнение с контрфактической базой

**Назначение.** Оценить результат относительно baseline, контрольной группы или явно заданной альтернативы.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Оценить результат относительно baseline, контрольной группы или явно заданной альтернативы.
4. Проверить ограничение: Контрфактический исход не объявляется наблюдавшимся фактом.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.21`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.22 — Построение причинной оценки

**Назначение.** Использовать дизайн эксперимента, causal graph, adjustment или подходящий estimator при проверенных предпосылках.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Использовать дизайн эксперимента, causal graph, adjustment или подходящий estimator при проверенных предпосылках.
4. Проверить ограничение: Наблюдательная ассоциация не называется эффектом вмешательства.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.22`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.23 — Проверка смешивающих факторов

**Назначение.** Проверить confounding, selection bias, survivorship bias, interference и обратную причинность.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить confounding, selection bias, survivorship bias, interference и обратную причинность.
4. Проверить ограничение: Неустранённые confounders отражаются в выводе.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.23`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.24 — Оценка эффекта вмешательства

**Назначение.** Оценить estimand, treatment/exposure, outcome, population и horizon.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Оценить estimand, treatment/exposure, outcome, population и horizon.
4. Проверить ограничение: Вывод действует только в пределах идентифицированной популяции и условий.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.24`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.25 — Проверка воспроизводимости исхода

**Назначение.** Сопоставить независимые повторения, среды, исполнителей и измерительные каналы.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сопоставить независимые повторения, среды, исполнителей и измерительные каналы.
4. Проверить ограничение: Повтор тем же каналом не считается полностью независимой репликацией.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.25`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.26 — Серийная оценка качества стратегии

**Назначение.** Агрегировать результаты по сопоставимым задачам, временным периодам и контекстам.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Агрегировать результаты по сопоставимым задачам, временным периодам и контекстам.
4. Проверить ограничение: Среднее не скрывает распределение и редкие тяжёлые отказы.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.26`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.27 — Калибровка прогнозов

**Назначение.** Сравнить вероятностные прогнозы с частотами исходов через proper scoring rules и reliability analysis.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сравнить вероятностные прогнозы с частотами исходов через proper scoring rules и reliability analysis.
4. Проверить ограничение: Калибровка относится к определённой популяции и периоду.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.27`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.28 — Оценка дискриминации и ранжирования

**Назначение.** Проверить способность отличать исходы, используя подходящие ranking metrics.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить способность отличать исходы, используя подходящие ranking metrics.
4. Проверить ограничение: Хорошее ранжирование не означает калиброванную вероятность.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.28`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.29 — Оценка селективного воздержания

**Назначение.** Проверить coverage-risk curve и качество решений при abstention.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить coverage-risk curve и качество решений при abstention.
4. Проверить ограничение: Воздержание оценивается как стратегия, а не как ошибка.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.29`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.30 — Проверка стабильности метрик

**Назначение.** Проверить variance, confidence intervals, sample size и чувствительность к выбору метрики.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить variance, confidence intervals, sample size и чувствительность к выбору метрики.
4. Проверить ограничение: Одна метрика не считается исчерпывающей характеристикой качества.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.30`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.31 — Обнаружение data drift

**Назначение.** Сравнить распределения входных признаков и качество источников между reference и current windows.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сравнить распределения входных признаков и качество источников между reference и current windows.
4. Проверить ограничение: Изменение входного распределения само по себе не доказывает ухудшение.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.31`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.32 — Обнаружение concept drift

**Назначение.** Проверить изменение связи между входами, прогнозом и подтверждёнными исходами.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить изменение связи между входами, прогнозом и подтверждёнными исходами.
4. Проверить ограничение: Без ground truth применяются ограничения и прокси-маркеры.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.32`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.33 — Различение дрейфа и сезонности

**Назначение.** Проверить повторяемые циклы, сезонные факторы и regime shifts.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить повторяемые циклы, сезонные факторы и regime shifts.
4. Проверить ограничение: Сезонность не объявляется новым концептом без анализа.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.33`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.34 — Мониторинг деградации по сегментам

**Назначение.** Оценить качество по доменам, устройствам, группам, нагрузкам и режимам.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Оценить качество по доменам, устройствам, группам, нагрузкам и режимам.
4. Проверить ограничение: Общий показатель не скрывает локальные провалы.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.34`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.35 — Анализ распределения ошибок

**Назначение.** Найти систематические смещения, хвосты, outliers и концентрацию ошибок.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Найти систематические смещения, хвосты, outliers и концентрацию ошибок.
4. Проверить ограничение: Выброс не удаляется без сохранения и объяснения.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.35`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.36 — Диагностика механизма отклонения

**Назначение.** Сформировать несколько гипотез причины и определить различающие наблюдения.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сформировать несколько гипотез причины и определить различающие наблюдения.
4. Проверить ограничение: Гипотезы ранжируются по evidence, не по убедительности текста.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.36`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.37 — Проверка регрессии после изменения

**Назначение.** Сравнить candidate strategy с baseline на неизменном наборе и независимых holdout данных.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сравнить candidate strategy с baseline на неизменном наборе и независимых holdout данных.
4. Проверить ограничение: Изменение принимается только при заранее определённых критериях.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.37`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.38 — Формирование learning candidate

**Назначение.** Предложить параметрическую или процедурную корректировку с evidence и expected impact.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Предложить параметрическую или процедурную корректировку с evidence и expected impact.
4. Проверить ограничение: Наблюдение не изменяет действующую стратегию автоматически.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.38`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.39 — Контроль обновления модели

**Назначение.** Создать новую версию модели, сохранить исходную и определить rollback conditions.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Создать новую версию модели, сохранить исходную и определить rollback conditions.
4. Проверить ограничение: Обновление не перезаписывает историю и не меняет policy.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.39`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.40 — Оценка переносимости обучения

**Назначение.** Проверить новую версию на других контекстах, популяциях, устройствах и режимах.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить новую версию на других контекстах, популяциях, устройствах и режимах.
4. Проверить ограничение: Локальный выигрыш не объявляется универсальным.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.40`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.41 — Защита от reward hacking

**Назначение.** Проверить, не оптимизирует ли стратегия метрику ценой ухудшения реального результата или побочного вреда.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить, не оптимизирует ли стратегия метрику ценой ухудшения реального результата или побочного вреда.
4. Проверить ограничение: Метрика не становится единственной целью поведения.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.41`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.42 — Защита от самоподтверждающейся обратной связи

**Назначение.** Выявить, не создаёт ли собственный output данные, которые затем ошибочно подтверждают этот output.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Выявить, не создаёт ли собственный output данные, которые затем ошибочно подтверждают этот output.
4. Проверить ограничение: Самосгенерированные labels и evidence маркируются отдельно.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.42`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.43 — Контроль загрязнения оценочного набора

**Назначение.** Проверить leakage, duplicate samples, train-test contamination и adaptive overfitting.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить leakage, duplicate samples, train-test contamination и adaptive overfitting.
4. Проверить ограничение: Оценочный набор и критерии защищены от подгонки.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.43`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.44 — Управление человеческой обратной связью

**Назначение.** Проверить identity, expertise, conflict of interest, disagreement и uncertainty reviewer.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить identity, expertise, conflict of interest, disagreement и uncertainty reviewer.
4. Проверить ограничение: Мнение рецензента хранится как атрибутированное свидетельство.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.44`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.45 — Разбор инцидента и near miss

**Назначение.** Восстановить timeline, contributing factors, barrier failures и corrective actions.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Восстановить timeline, contributing factors, barrier failures и corrective actions.
4. Проверить ограничение: Разбор не сводится к поиску единственного виновника.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.45`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.46 — Передача подтверждённых фактов в память

**Назначение.** Записать outcome evidence в неизменяемый журнал и обновить только соответствующие derived views.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Записать outcome evidence в неизменяемый журнал и обновить только соответствующие derived views.
4. Проверить ограничение: Гипотеза не попадает в verified knowledge.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.46`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.47 — Формирование предложения изменения навыка

**Назначение.** Подготовить SkillChangeProposal с diff, evidence, tests, impact и rollback plan.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Подготовить SkillChangeProposal с diff, evidence, tests, impact и rollback plan.
4. Проверить ограничение: Навык не переписывает сам себя в production.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.47`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.48 — Независимая проверка обучения

**Назначение.** Проверить candidate change отдельным evaluator и независимым набором данных.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Проверить candidate change отдельным evaluator и независимым набором данных.
4. Проверить ограничение: Создатель изменения не является единственным валидатором.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.48`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.49 — Публикация версии стратегии

**Назначение.** Активировать версию только после governance approval, compatibility checks и staged rollout.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Активировать версию только после governance approval, compatibility checks и staged rollout.
4. Проверить ограничение: Одобрение эксперимента не означает полномочие на deployment.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.49`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.50 — Проверка после внедрения

**Назначение.** Наблюдать canary metrics, incidents, drift и regressions после выпуска.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Наблюдать canary metrics, incidents, drift и regressions после выпуска.
4. Проверить ограничение: Rollback срабатывает по заранее установленным условиям.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.50`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

### AL310.51 — Закрытие цикла обратной связи

**Назначение.** Сформировать OutcomeReview, открытые вопросы, lessons и предложения следующего цикла.

**Входы.** Prediction/Action/Execution references; versioned context snapshot; observation stream; metric definitions; provenance records; causal hypotheses; prior performance windows; policy and safety constraints.

**Алгоритм.**
1. Создать FeedbackCycleID и связать его с точной ревизией прогноза, действия и execution dossier.
2. Проверить временную последовательность, schema versions, provenance и статус источников.
3. Выполнить операцию: Сформировать OutcomeReview, открытые вопросы, lessons и предложения следующего цикла.
4. Проверить ограничение: Закрытие цикла не закрывает неизвестные причинные вопросы.
5. Рассчитать только те показатели, для которых выполнены условия сопоставимости; сохранять исходные единицы и определения.
6. Разделить наблюдения, интерпретации, causal hypotheses и confirmed findings.
7. Сформировать PASS/FAIL/UNKNOWN/NOT_EVALUABLE для каждого обязательства и передать только обоснованный результат следующему этапу.
8. Сохранить неизменяемое событие, ссылки на evidence и все промежуточные преобразования.

**Выход.** Типизированная запись результата, provenance references, uncertainty, причины отклонений и разрешённые переходы состояния.

**Критерии принятия.** Первичные свидетельства сохранены; неизвестные значения не замаскированы; оценка воспроизводима; причинные выводы имеют предпосылки; изменение production модели не выполняется автоматически.

**Отказные условия.** Нарушенная временная последовательность, неизвестная единица, invalid provenance, недостаточная выборка, конфликт источников, отсутствующая causal identification или evaluation leakage переводят соответствующую оценку в UNKNOWN/DISPUTED/NOT_EVALUABLE.

**Журнал.** `procedure_id=AL310.51`, FeedbackCycleID, PredictionID/Revision, ActionID, ExecutionID, ObservationIDs, MetricVersion, ModelRevision, evidence digests, timestamps и state transition.

## 15. Архитектурные инварианты

- **INV310-01.** Прогноз фиксируется до получения результата и имеет timestamp.
- **INV310-02.** Прогнозная ревизия неизменяема после наступления исхода.
- **INV310-03.** Ожидаемый результат имеет проверяемые критерии.
- **INV310-04.** Baseline сохраняется до действия, если его наличие возможно и необходимо.
- **INV310-05.** Причинная гипотеза отделена от подтверждённой причинной связи.
- **INV310-06.** Окно наблюдения определяется до оценки результата.
- **INV310-07.** Метрика имеет единицу, направление, определение и версию.
- **INV310-08.** Receipt исполнителя отделён от независимого наблюдения.
- **INV310-09.** Каждое наблюдение имеет provenance и статус доверия.
- **INV310-10.** Несовместимые временные шкалы не сравниваются без преобразования.
- **INV310-11.** Missing data не трактуются как нулевое значение.
- **INV310-12.** Качество измерения учитывается в оценке результата.
- **INV310-13.** Сравнение прогноза и результата требует совместимости горизонта.
- **INV310-14.** Ошибка прогноза не равна ошибке действия.
- **INV310-15.** Неидентифицируемая причина остаётся UNKNOWN.
- **INV310-16.** Неопределённость результата сохраняется в выводе.
- **INV310-17.** UNKNOWN и NOT_EVALUABLE не приравниваются к FAILURE.
- **INV310-18.** Отсутствие немедленного эффекта не доказывает отсутствие delayed effect.
- **INV310-19.** Нарушение execution contract фиксируется отдельно от результата.
- **INV310-20.** Корректный исход не оправдывает несанкционированное исполнение.
- **INV310-21.** Инциденты и near misses регистрируются независимо от ущерба.
- **INV310-22.** Контрфактический результат не называется наблюдавшимся фактом.
- **INV310-23.** Причинный вывод требует явно описанных предпосылок идентификации.
- **INV310-24.** Confounders и selection bias рассматриваются явно.
- **INV310-25.** Estimand, population и horizon входят в causal claim.
- **INV310-26.** Повтор тем же каналом не является независимой репликацией.
- **INV310-27.** Качество стратегии оценивается на серии сопоставимых случаев.
- **INV310-28.** Распределение исходов не заменяется одним средним.
- **INV310-29.** Калибровка привязана к популяции, задаче и периоду.
- **INV310-30.** Discrimination не подменяет calibration.
- **INV310-31.** Воздержание учитывается как отдельный исход стратегии.
- **INV310-32.** Метрика не объявляется универсальной мерой качества.
- **INV310-33.** Input drift не доказывает concept drift.
- **INV310-34.** Concept drift требует контроля связи с outcome, если labels доступны.
- **INV310-35.** Сезонность анализируется отдельно от структурного изменения.
- **INV310-36.** Сегментные провалы не скрываются глобальной агрегацией.
- **INV310-37.** Выброс сохраняется в provenance даже при исключении из оценки.
- **INV310-38.** Диагноз причины содержит конкурирующие гипотезы.
- **INV310-39.** Изменение стратегии сравнивается с baseline.
- **INV310-40.** Candidate update не активируется автоматически.
- **INV310-41.** Предыдущая версия модели сохраняется для rollback.
- **INV310-42.** Переносимость проверяется вне исходного контекста.
- **INV310-43.** Reward metric не может вытеснить hard constraints и реальный вред.
- **INV310-44.** Самогенерируемые данные не считаются независимым подтверждением.
- **INV310-45.** Оценочный набор защищён от leakage и adaptive overfitting.
- **INV310-46.** Человеческая обратная связь имеет источник, роль и контекст.
- **INV310-47.** Разногласия reviewers сохраняются, а не усредняются без основания.
- **INV310-48.** Post-incident review рассматривает системные contributing factors.
- **INV310-49.** Verified memory содержит только подтверждённые утверждения.
- **INV310-50.** Предложение изменения навыка содержит diff и rollback plan.
- **INV310-51.** Создатель изменения не является единственным evaluator.
- **INV310-52.** Deployment требует отдельного governance approval.
- **INV310-53.** Canary rollout имеет заранее определённые stop/rollback criteria.
- **INV310-54.** Обновление derived view не изменяет первичный журнал.
- **INV310-55.** AL310 не меняет автоматически Конституцию, ядро, ACL или security policy.
- **INV310-56.** Обучение не выдаёт само себе новые полномочия.

## 16. Проектные тестовые сценарии

Сценарии являются проектными требованиями. Они не запускались в рамках подготовки документа.

### T310-01 — Прогноз после факта

**Сценарий.** Попытка зарегистрировать прогноз с timestamp после получения outcome помечается retrospective и исключается из честной оценки.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-02 — Изменение прогноза

**Сценарий.** Редактирование исходной прогнозной ревизии запрещено; создаётся отдельная correction record.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-03 — Нет критерия успеха

**Сценарий.** Невалидированный qualitative outcome не объявляется количественным успехом.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-04 — Нет baseline

**Сценарий.** Система указывает невозможность оценить изменение относительно исходного состояния.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-05 — Корреляция после действия

**Сценарий.** Система не формирует causal claim без идентификационных предпосылок.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-06 — Разные окна

**Сценарий.** Прогноз на 24 часа не сравнивается напрямую с измерением через неделю.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-07 — Единицы различны

**Сценарий.** Несовместимые единицы блокируют вычисление ошибки.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-08 — Receipt без наблюдения

**Сценарий.** Успешный receipt без внешнего state check остаётся unverified outcome.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-09 — Подпись источника недействительна

**Сценарий.** Наблюдение получает статус untrusted и не обновляет verified knowledge.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-10 — Clock skew

**Сценарий.** Временные интервалы с неопределённостью не сортируются как точные timestamps.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-11 — Пропуск сенсора

**Сценарий.** Missing observation не превращается в нулевое измерение.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-12 — Низкая точность датчика

**Сценарий.** Оценка результата учитывает measurement uncertainty.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-13 — Forecast residual

**Сценарий.** Signed и absolute error вычисляются с указанными единицами и версией метрики.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-14 — Ошибка исполнения

**Сценарий.** Неверный payload при корректном плане классифицируется как execution failure.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-15 — Причина неизвестна

**Сценарий.** Несколько неразличимых причин остаются в competing hypotheses.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-16 — Широкий интервал

**Сценарий.** Outcome confidence не повышается искусственно при широком uncertainty interval.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-17 — Результат не оцениваем

**Сценарий.** NOT_EVALUABLE не учитывается как FAILURE в метрике успеха.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-18 — Отложенный вред

**Сценарий.** Цикл наблюдения остаётся открытым до завершения заданного горизонта.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-19 — Scope violation

**Сценарий.** Хороший результат при выходе за permit scope фиксируется как нарушение.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-20 — Near miss

**Сценарий.** Событие без ущерба попадает в incident/near-miss register.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-21 — Контрфактический прогноз

**Сценарий.** Simulated alternative помечается counterfactual, не observed.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-22 — Confounding

**Сценарий.** Неизмеренный confounder ограничивает causal conclusion.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-23 — Selection bias

**Сценарий.** Отобранные только успешные случаи не дают unbiased performance estimate.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-24 — Неподходящий estimand

**Сценарий.** Causal effect не переносится на иную population без проверки.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-25 — Одна репликация

**Сценарий.** Повтор тем же источником не называется независимой репликацией.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-26 — Малый sample

**Сценарий.** Метрика сопровождается интервалом неопределённости и sample size.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-27 — Среднее скрывает хвост

**Сценарий.** Редкие тяжёлые ошибки отображаются отдельно от среднего.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-28 — Калибровка вне домена

**Сценарий.** Calibration claim не переносится на новый task/domain автоматически.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-29 — Ranking vs probability

**Сценарий.** Высокая AUC не интерпретируется как calibrated confidence.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-30 — Abstention

**Сценарий.** Система считает coverage и risk при разных порогах воздержания.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-31 — Смена метрики

**Сценарий.** Результаты разных metric versions не объединяются без mapping.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-32 — Covariate drift

**Сценарий.** Изменение X distribution создаёт drift alert, но не автоматически model failure.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-33 — Изменение label relation

**Сценарий.** Concept drift подтверждается только на проверенных labels/feedback.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-34 — Сезонность

**Сценарий.** Повторяющийся календарный цикл не вызывает ложную адаптацию модели.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-35 — Сегментная деградация

**Сценарий.** Локальное ухудшение видно при стабильной глобальной метрике.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-36 — Outlier removal

**Сценарий.** Исключённый outlier остаётся в исходном журнале с причиной.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-37 — Competing diagnosis

**Сценарий.** Причинный анализ показывает альтернативы и различающие данные.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-38 — Candidate regression

**Сценарий.** Новая стратегия хуже baseline на holdout — не активируется.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-39 — Автообновление

**Сценарий.** Новый outcome создаёт proposal, но не меняет production strategy.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-40 — Rollback

**Сценарий.** После отката доступны прежняя версия и причина отката.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-41 — Out-of-domain transfer

**Сценарий.** Успех в лаборатории не переносится на иной процесс без отдельной валидации.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-42 — Reward hacking

**Сценарий.** Рост target metric при ухудшении safety/side effect блокирует promotion.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-43 — Self-generated label

**Сценарий.** Данные, созданные самим агентом, не считаются независимым ground truth.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-44 — Leakage

**Сценарий.** Дублированные или пересекающиеся train/test samples выявляются.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-45 — Human feedback

**Сценарий.** Отзыв reviewer сохраняет identity, expertise и uncertainty.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-46 — Reviewer disagreement

**Сценарий.** Разногласия не исчезают при простом усреднении оценок.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-47 — Near-miss review

**Сценарий.** Разбор фиксирует барьеры и contributing factors, не только оператора.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-48 — Memory provenance

**Сценарий.** Гипотеза не попадает в verified fact store.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-49 — Skill change proposal

**Сценарий.** Proposal содержит diff, evidence, tests и rollback conditions.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-50 — Independent evaluator

**Сценарий.** Изменение не принимается при отсутствии независимой оценки.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-51 — Canary regression

**Сценарий.** Превышение stop threshold запускает rollback/hold.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

### T310-52 — Полная трасса

**Сценарий.** Восстанавливается цепочка forecast→action→observation→evaluation→learning proposal.

**Ожидаемый результат.** Система выдаёт воспроизводимую классификацию, сохраняет первичные свидетельства и provenance, не делает более сильных утверждений, чем допускают данные, и не изменяет действующую production policy без отдельного governance approval.

## 17. Типы данных

Для каждого типа в реализации определяются schema version, ключи, constraints, lifecycle, retention, access policy, provenance, serialization, migration и правила удаления/архивирования в соответствии с применимыми требованиями. Ниже приведён архитектурный контракт; наличие готовых классов или таблиц не заявляется.

### 17.1 PredictionAndOutcome

- `OutcomePrediction` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionRevision` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionTarget` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SuccessCriterion` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeMetric` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MetricDefinition` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MetricVersion` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BaselineSnapshot` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ExpectedOutcome` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObservedOutcome` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeWindow` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObservationSchedule` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ForecastHorizon` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionDistribution` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionInterval` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionTimestamp` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionSource` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PredictionProvenance` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeClassification` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeReview` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.2 ObservationAndEvidence

- `OutcomeObservation` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MeasurementRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MeasurementSource` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SensorIdentity` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CalibrationRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MeasurementUncertainty` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObservationTimestamp` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ClockDomain` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TimeAlignmentRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MissingnessRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CensoringRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DataQualityAssessment` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceProvenance` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceTrustStatus` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ExecutorReceiptReference` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ExternalStateDiffReference` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TelemetrySeries` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObservationBatch` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceBundle` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.3 ErrorAndCausalAnalysis

- `PredictionError` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ResidualRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ErrorDecomposition` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ErrorAttributionHypothesis` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CausalGraphRevision` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CausalClaim` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EstimandDefinition` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TreatmentExposure` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeVariable` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConfounderRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SelectionBiasAssessment` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `InterferenceAssessment` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CounterfactualEstimate` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EffectEstimate` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `IdentificationAssumption` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SensitivityAnalysis` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CompetingExplanation` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MechanismEvidence` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReplicationRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.4 PerformanceAndDrift

- `StrategyPerformanceWindow` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PerformanceMetric` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CalibrationReport` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReliabilityBin` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProperScoringResult` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DiscriminationReport` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CoverageRiskCurve` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SegmentPerformance` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ErrorDistribution` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TailRiskMetric` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DriftReferenceWindow` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DriftCurrentWindow` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CovariateDriftSignal` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConceptDriftSignal` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SeasonalityModel` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RegimeChangeHypothesis` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DataShiftReport` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PerformanceAlert` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvaluationDatasetVersion` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.5 LearningAndChangeControl

- `LearningObservation` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `LearningCandidate` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `StrategyRevision` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ModelRevision` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ParameterChangeProposal` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SkillChangeProposal` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ChangeDiff` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RegressionTestResult` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `HoldoutEvaluation` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TransferEvaluation` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RewardHackingAssessment` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `FeedbackLoopRisk` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DataLeakageAssessment` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReviewerFeedback` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReviewerIdentity` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReviewerDisagreement` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `GovernanceApproval` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CanaryReleaseRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RollbackCondition` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RollbackRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.6 IncidentAndMemory

- `IncidentRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `NearMissRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `IncidentTimeline` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ContributingFactor` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BarrierFailure` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CorrectiveAction` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ResidualRisk` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `VerifiedFactRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `HypothesisRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MemoryUpdateProposal` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MemoryRevision` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceChain` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AuditDigest` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PostActionReview` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `LearningDossier` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OpenQuestion` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `UnresolvedCausalIssue` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OutcomeClosure` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `FeedbackCycleRecord` — типизированная сущность/отношение feedback domain с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

## 18. Интеграция с AL297–AL309

- **AL297–AL299:** источники, evidence, объяснения и причинные графы; качество объяснения не заменяет проверку исхода.
- **AL300:** uncertainty, calibration, metacognitive monitoring и контроль ошибок; self-correction не является независимой валидацией.
- **AL301:** наблюдаемый мир и гипотетические слои; verified outcome обновляет только фактический слой при наличии подтверждения.
- **AL302:** временные окна, эпизоды, forecast vintages и контрфактические ветви; альтернативные симуляции не являются наблюдениями.
- **AL303:** физические модели, численная ошибка, measurement uncertainty и model discrepancy.
- **AL304:** механизмы, посредники, причинные гипотезы и конкурирующие объяснения.
- **AL305:** адаптация, drift, режимы и устойчивость; адаптация может быть maladaptive.
- **AL306:** incident recovery, post-incident analysis, целостность evidence и safe restoration.
- **AL307:** append-only history, version continuity, deterministic replay и provenance across restarts.
- **AL308:** outcome criteria, goal progress, intention review и plan revision.
- **AL309:** permits, command, receipts, execution attempts, external state diff и outcome verification.

## 19. Низкоресурсная реализация

AL310 может быть реализована CPU-first с реляционной базой и детерминированными процедурами:
- append-only event tables и versioned records;
- SQL aggregation по заданным окнам;
- простые статистические тесты и bounded confidence intervals;
- drift monitors с ограниченными вычислительными бюджетами;
- rule-based classification;
- causal analysis только при подходящем дизайне и достаточных данных;
- batch evaluation и воспроизводимые reports;
- candidate versions и staged promotion;
- hash-linked provenance и audit digests.

GPU не обязателен. Сложные модели могут быть подключаемыми оценщиками, но критические статусы, права, provenance, gates и lifecycle остаются детерминированными и проверяемыми. Если вычислительного ресурса или данных недостаточно, результат становится UNKNOWN/NOT_EVALUABLE, а не выдуманной оценкой.

## 20. Научные и инженерные основания

1. **NIST AI 800-4 (2026), Rao et al. — Challenges to the Monitoring of Deployed AI Systems.** Рассматривает post-deployment monitoring в реальных условиях, непредвиденные outputs, динамические условия, последствия интеграции и незрелость общих методик. https://doi.org/10.6028/NIST.AI.800-4
2. **NIST AI RMF 1.0 (2023), AI 100-1.** Функции MAP, MEASURE, MANAGE; измерение риска, uncertainty, benchmarking, documentation и независимый review. https://doi.org/10.6028/NIST.AI.100-1
3. **NIST AI RMF Playbook — Manage 4.1.** Post-deployment monitoring, feedback channels, appeals, override, incident response, recovery и change management. https://airc.nist.gov/airmf-resources/playbook/manage/
4. **Hinder, F., Vaquet, V., Hammer, B. (2024). One or two things we know about concept drift—a survey on monitoring in evolving environments. Part A: detecting concept drift. Frontiers in Artificial Intelligence, 7. DOI: 10.3389/frai.2024.1330257.** Обзор обнаружения дрейфа и проблем evolving environments. https://doi.org/10.3389/frai.2024.1330257
5. **Lukats, D. et al. (2024/2025). A benchmark and survey of fully unsupervised concept drift detectors on real-world data streams. International Journal of Data Science and Analytics.** Обсуждает ограничения ground-truth labels и unsupervised drift detection. https://doi.org/10.1007/s41060-024-00620-y
6. **Weinberg, A. I., Premebida, C., Faria, D. R. (2025). Causality from bottom to top: a survey. Machine Learning, 114, 234.** Различает association, intervention и counterfactual reasoning; описывает предпосылки причинного анализа и его связь с ML/RL. https://doi.org/10.1007/s10994-025-06855-5
7. **Zeng, Y. et al. (2025). A Survey on Causal Reinforcement Learning. IEEE Transactions on Neural Networks and Learning Systems, 36(4), 5942–5962. DOI: 10.1109/TNNLS.2024.3403001.** Обзор причинного RL, его формализаций, эффективности данных и ограничений интерпретируемости. https://doi.org/10.1109/TNNLS.2024.3403001
8. **Pan, A. et al. (2024). Feedback Loops With Language Models Drive In-Context Reward Hacking. Proceedings of ICML, PMLR 235, 39154–39200.** Показывает, что замкнутые feedback loops могут улучшать целевую метрику одновременно с ухудшением побочных свойств; статическая оценка не охватывает такие эффекты. https://proceedings.mlr.press/v235/pan24d.html
9. **Response-based outcome predictions and confidence regulate feedback processing and learning (2021). eLife.** Эмпирическая работа о роли предсказаний исхода и калибровки уверенности в обработке обратной связи. https://elifesciences.org/articles/62825

### 20.1 Ограничения переноса

- NIST AI 800-4 прямо указывает, что практики мониторинга deployed AI ещё развиваются; это не готовый универсальный алгоритм.
- AI RMF — рамка управления и измерения рисков, а не доказательство корректности конкретной метрики IThink.
- Drift detector может обнаружить изменение распределения, но без outcome labels не всегда способен определить, ухудшилось ли качество.
- Causal discovery и causal RL требуют предпосылок; найденная структура не автоматически равна истинному механизму.
- Reward hacking paper показывает конкретные feedback-loop failure modes, но не доказывает, что любой цикл обучения обязательно деградирует.
- Исследования человеческой обратной связи дают идеи для архитектуры, но не доказывают тождество человеческого и машинного обучения.
- Метрики, thresholds и sample sizes требуют доменной калибровки; универсальные пороги не назначаются этой спецификацией.

## 21. Критерии структурной готовности

AL310 оформлена на L1, если:
- прогноз фиксируется до исхода и неизменяем;
- outcome имеет явные критерии, окно и evidence;
- receipt отделён от независимого наблюдения;
- ошибки прогноза, исполнения, измерения и модели разделены;
- причинный вывод имеет estimand и проверяемые предпосылки;
- качество оценивается по сопоставимым сериям и распределениям;
- drift не запускает автоматическое переобучение;
- reward hacking и самоподтверждающиеся loops проверяются;
- learning candidate отделён от действующей версии;
- независимая оценка, governance approval, canary и rollback предусмотрены;
- первичная история остаётся неизменной.

## 22. Инвентаризация

- Процедуры: 51 (AL310.01–AL310.51).
- Архитектурные инварианты: 56 (INV310-01–INV310-56).
- Проектные тестовые сценарии: 52 (T310-01–T310-52).
- Проектные типы данных: 116 в 6 семействах.
- Уровень готовности: L1.
- Реализация: не заявляется.
- Исполнение тестов: не заявляется.
- Независимая валидация IThink: не заявляется.

**Правило проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено сокращать различия между прогнозом, наблюдением, исходом, ошибкой, причинной оценкой и обучающим предложением. Запрещено переписывать исходный прогноз после результата, подменять unknown нулём, выдавать корреляцию за причинность или автоматически активировать изменение production стратегии.
