# AL-AR04-507 — Калибровка когнитивных прогнозов и оценка эффективности рассуждения

**Версия:** 1.0. **Статус:** L1 — архитектурная спецификация и план документальной проверки; реализация, runtime-калибровка и эмпирическая эффективность не заявляются.  
**База:** AL-AR04-506. **Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная позиция:** AL-507 — специализированный контур калибровочных свидетельств для прогнозов когнитивных операций. Он не создаёт второй learner, метарассуждатель, оценщик качества ответа, диспетчер или механизм обновления моделей.

## 1. Назначение и точная проблема

Единый разум принимает решения о том, какую мыслительную операцию выполнить, сколько ресурсов запросить, какую точность ожидать, когда проверить промежуточный результат и когда остановиться. Эти решения зависят от прогнозов: ожидаемое улучшение ответа, вероятность обнаружить ошибку, длительность, вычислительная стоимость, вероятность завершения, риск задержки, полнота проверки и вероятность того, что новая операция изменит решение.

Сам факт наличия прогноза не означает, что он откалиброван. Формула EVC/VOI может быть логически корректной, но её входные оценки могут систематически завышать пользу, недооценивать стоимость, плохо переноситься между классами задач или перестать соответствовать изменившемуся оборудованию, стратегии, данным и версии модели. AL-507 делает соответствие между прогнозом и наблюдаемым исходом измеримым, контекстным, воспроизводимым и пригодным для управляемого пересмотра.

**Ключевой вопрос:** когда IThink говорит «эта операция, вероятно, улучшит решение на такую-то величину при таких-то затратах», насколько надёжно это утверждение для данного класса задач, контекста, стратегии, версии и горизонта?

AL-507 калибрует прогнозы, а не объявляет истинность мыслей. Он оценивает соответствие прогноза наблюдаемому результату, различает измеримые типы расхождений, выявляет границы применимости и передаёт свидетельства владельцам обучения. Он не превращает точность прогноза в истинность исходного знания, полезность цели, моральную ценность решения или разрешение на действие.

## 2. Канонические владельцы и границы

| Владелец | Каноническая ответственность | Что AL-507 получает / возвращает |
|---|---|---|
| AL-045 | стратегия рассуждения, EVC/VOI, локальный бюджет, проверочный резерв, продолжение/остановка | получает прогнозные/фактические записи; возвращает калибровочные свидетельства и applicability warnings |
| AL-046 | межзадачный портфель, резервирование и распределение ресурсов | получает подтверждённые allocations и displaced-work context; возвращает диагностику ошибки прогноза спроса, не меняя allocation |
| AL-434 | телеметрия, физическая ёмкость и hard grants | получает измерения и конфигурацию среды; возвращает отклонения стоимости/ёмкости, не выдаёт grant |
| AL-506 | межмодульные handoffs и трассируемость | использует trace_id и owner revisions для реконструкции цепочки |
| AL-310 | общий цикл обратной связи, оценка последствий, причинная диагностика, learning candidates, governance, validation, canary и rollback | AL-507 передаёт калибровочные evidence packages и proposals; AL-310 остаётся владельцем общего цикла обучения |
| AL-113 | каноническая модель мира и версионируемые представления | поставляет контекстные состояния/снимки и допустимые ссылки |
| AL-130 / AL-131 | диагностика расхождений и жизненный цикл гипотез | принимают конкурирующие объяснения и статус гипотез; AL-507 не продвигает гипотезу |
| AL-050 | provenance и lineage | предоставляет происхождение forecast, observation, transformation и reviewer |
| AL-073 | единая Cognitive Identity, runtime и навыки | обеспечивает идентичность задачи/операции/навыка и версию runtime; AL-507 не создаёт отдельную личность |
| AL-439 | внимание и обработка запросов внимания | поставляет фактический контекст фокуса, переключения и прерываний; AL-507 не выбирает внимание |
| AL-420 / AL-441 | workflow dispatch и когнитивная последовательность | поставляют dispatch/execution timestamps и статусы; AL-507 не планирует |
| AL-417 | авторизация внешнего действия и проверка эффекта | поставляет отдельно подтверждённые внешние outcomes; прогноз не является разрешением |

Если в репозитории обнаруживается более узкий документ-владелец, он имеет приоритет над широким описанием. AL-507 добавляет только отсутствующий контракт калибровочного evidence и не переносит каноническую ответственность.

## 3. Термины, которые нельзя смешивать

1. **Forecast** — неизменяемое предварительное утверждение о будущем наблюдаемом событии, значении или распределении результатов.
2. **Confidence** — субъективная или модельная степень уверенности в отдельном утверждении; не тождественна вероятности успешного исполнения.
3. **Calibration** — статистическое соответствие прогнозируемых вероятностей/интервалов наблюдаемым частотам/значениям в определённой популяции и контексте.
4. **Discrimination / resolution** — способность различать случаи с разными исходами; хорошая калибровка сама по себе не гарантирует полезного ранжирования.
5. **Accuracy** — близость прогноза к конкретному исходу по выбранной функции потерь; не эквивалентна калибровке.
6. **EVC / VOC** — ожидаемая ценность дополнительного вычисления в рамках decision frame; AL-045 остаётся владельцем расчёта и решения.
7. **VOI** — ценность информации относительно решения, которое она может изменить; AL-032/427 и AL-045 сохраняют свои границы.
8. **Observed outcome** — исход, полученный и проверенный по соответствующему измерительному контракту; receipt или самосообщение исполнителя не всегда достаточно.
9. **Forecast error** — разница между forecast и outcome; сама по себе не устанавливает причину.
10. **Calibration evidence** — агрегированное свидетельство с выборкой, метрикой, интервалом неопределённости, контекстом, ограничениями и происхождением.
11. **Applicability envelope** — область условий, в которой калибровочное свидетельство допускает использование.
12. **Drift** — свидетельство изменения распределения, связи или измерительной среды; не автоматическое разрешение на переобучение.
13. **Learning proposal** — кандидат изменения модели, правила или диапазона применимости, который ещё не утверждён.
14. **Reward hacking / metric gaming** — изменение поведения ради улучшения измерителя без соответствующего улучшения целевого результата.
15. **Selective prediction / abstention** — явное воздержание от численного прогноза, когда качество/область применимости недостаточны.

## 4. Объект калибровки: typed forecast record

Каждая запись прогноза должна содержать:

- immutable forecast_id, run_id, task_id, operation_id, skill_id, trace_id;
- identity/version владельца прогноза и версии использованной модели/правила;
- forecast_kind и target_definition с единицами, типом исхода и горизонтом;
- прогнозируемое значение или полное распределение/интервал, а не только scalar confidence;
- baseline, assumptions, conditioning context, applicable population и decision frame reference;
- prediction timestamp, event-time window, expected observation time и expiry;
- resource vector по отдельным измерениям (CPU time, wall time, RAM, GPU, energy, monetary cost, human effort, queue delay), если применимо;
- expected benefit, expected cost, expected error reduction, probability of verification success и unresolved obligations — как раздельные targets;
- forecast method, calibration family, sample/measurement plan и uncertainty representation;
- provenance refs, dependency refs, known exclusions, missingness policy и reviewer status.

Запрещено подменять отсутствие прогноза нулём, неизвестную стоимость бесплатностью, неуказанную вероятность значением 0.5 или отсутствие outcome успешным исходом.

## 5. Таксономия целей прогнозирования

Калибровка ведётся раздельно минимум для следующих классов:

- **Outcome probability:** вероятность достижения заранее определённого критерия качества/завершения.
- **Answer/solution quality:** ожидаемое качество по заранее определённой независимой рубрике или формальному свойству.
- **Error discovery:** вероятность обнаружения существующей ошибки; отдельно от вероятности исправления.
- **Marginal benefit:** ожидаемое изменение качества/решения после следующей операции.
- **EVC/VOC inputs:** прогнозируемые распределения benefit и computation cost; AL-045 владеет их соединением в EVC/VOC.
- **VOI inputs:** вероятность изменения конкретного решения и последствия; AL-032/427/045 сохраняют decision-value ownership.
- **Resource demand:** вектор ресурсов и временная задержка.
- **Duration / completion time:** распределение времени завершения с учётом прерываний и очередей.
- **Verification:** вероятность успешного прохождения определённой проверки и ожидаемая стоимость проверки.
- **Coverage / completeness:** вероятность закрытия заданного множества обязательств; coverage не равна истинности.
- **Recovery / resume:** вероятность безопасного возобновления и прогноз стоимости восстановления.
- **Epistemic status transition:** прогнозируемая вероятность того, что evidence позволит изменить статус утверждения; не автоматическое повышение статуса.

Одна общая «уверенность мозга» не допускается. Для каждой цели задаются единицы, событие, горизонт, loss function, missing-data policy и критерий независимого наблюдения.

## 6. Протокол жизненного цикла

### 6.1 До вычисления

1. Получить из AL-045 идентификатор операции, стратегию-кандидат, decision frame, критерии остановки и минимальные обязательные проверки.
2. Получить из AL-506 trace и версии всех владельцев.
3. Определить прогнозируемые targets, единицы, временной горизонт, population/task class и применимость.
4. Сохранить forecast до начала исполнения; после старта он неизменяем.
5. Записать baseline и альтернативы: без дополнительной операции, с альтернативной стратегией, с обязательной проверкой.
6. Разделить прогноз пользы, прогноз затрат, прогноз качества и прогноз времени; не объединять их в один score.
7. Указать uncertainty, интервалы и причины воздержания.
8. Зарегистрировать потенциальные confounders: задача, сложность, стратегия, версия модели, оборудование, нагрузка, очередь, внешние источники, вмешательство человека, прерывания и изменение требований.

### 6.2 Во время и после исполнения

1. Получить execution facts из AL-420/441/073, resource facts из AL-434/046 и timing provenance из AL-505.
2. Сопоставить прогноз и наблюдение только при совместимых target definition, единицах, горизонте и версии контекста.
3. Сохранить partial, censored, interrupted, unknown, failed measurement и not evaluated как разные состояния.
4. Проверить качество наблюдения, независимость подтверждения и пропуски.
5. Вычислить метрики, подходящие именно этому типу прогноза; приложить uncertainty intervals и размер выборки.
6. Диагностировать расхождения по таксономии AL-310/130, не делать причинный вывод только по residual.
7. Проверить selection bias, leakage, survivorship bias, repeated-task dependence, source dependence и benchmark contamination.
8. Сформировать calibration dossier с applicability envelope и отрицательными результатами.
9. Передать dossier в AL-310; предложения по обновлению направить в соответствующий governance lifecycle.
10. Не менять production model, EVC policy, attention policy, resource budget или stop rule автоматически.

## 7. Метрики и статистические контракты

### 7.1 Вероятностные прогнозы

Для бинарного события Brier score может использоваться как средняя квадратичная ошибка вероятностного прогноза; logarithmic score — как строго proper scoring rule при корректной обработке нулевых вероятностей. Выбор метрики должен быть предварительно зафиксирован и соответствовать событию и последствиям. Proper scoring rule стимулирует честное представление вероятностей в рамках принятой модели, но не гарантирует, что событие измерено правильно, выборка репрезентативна или сама целевая функция соответствует человеческим ценностям.

Reliability diagrams и calibration curves используются вместе с bin counts и uncertainty intervals. Expected Calibration Error (ECE) может зависеть от binning, числа наблюдений и распределения confidence; он не должен быть единственным acceptance metric. Отдельно оцениваются calibration-in-the-large, calibration slope, discrimination/resolution и sharpness.

### 7.2 Непрерывные величины и интервалы

Для длительности, затрат и качества использовать метрики, соответствующие шкале и распределению: MAE/RMSE при явно заданных последствиях, quantile/pinball loss для квантилей, interval coverage и interval width для предиктивных интервалов, proper scoring rules для полных распределений. Средняя ошибка не заменяет проверку хвостовых рисков и систематических недооценок.

### 7.3 Ресурсные прогнозы

CPU, wall time, RAM, GPU, энергия, деньги и человеческое время хранятся отдельными величинами с единицами и источником измерения. Векторная ошибка может оцениваться покомпонентно. Скаляризация допустима только при уже существующей версионированной valuation model и полном decision frame; AL-507 не создаёт такой модели.

### 7.4 Качество и полезность результата

Качество ответа, фактическое изменение решения, последующая полезность, удовлетворение требований, отсутствие дефекта и безопасность — разные targets. Не следует считать ответ успешным только из-за пользовательского одобрения, длины текста, скорости, числа закрытых задач или внутреннего score. Для сложных задач нужны заранее зарегистрированные рубрики, независимые reviewers, blind evaluation и проверка на реальных последствиях, когда это безопасно и разрешено.

## 8. Диагностика ошибок и альтернативные объяснения

AL-507 классифицирует наблюдаемое расхождение, но не присваивает причину без достаточного дизайна:

- forecast specification error — цель или событие сформулированы неоднозначно;
- measurement error — исход измерен ненадёжно;
- execution variance — операция исполнена не по плану;
- cost-model error — цена ресурса оценена неверно;
- context mismatch — условия применения не совпали;
- task-mix / selection bias — выборка исходов смещена;
- strategy interaction — эффект зависит от комбинации операций;
- model misspecification — структура прогноза не соответствует задаче;
- parameter/calibration error — параметры или вероятности смещены;
- distribution drift — изменились данные/условия/оборудование;
- censoring / missingness — исход не наблюдался полностью;
- evaluator bias — независимая оценка сама имеет ограничения;
- metric gaming — система улучшила proxy, не улучшив целевой результат;
- irreducible uncertainty — наблюдаемая вариативность не устраняется доступными данными.

Для каждого расхождения сохраняются несколько конкурирующих гипотез, подтверждающие/опровергающие свидетельства, различающие прогнозы и статус UNKNOWN, если причины неразличимы.

## 9. Защита от Goodhart, reward hacking и самообмана

1. Нельзя оптимизировать только ECE, Brier, число закрытых задач, скорость, стоимость, удовлетворённость или иной единичный proxy.
2. Целевой критерий, primary metrics, secondary metrics, safety constraints и holdout set фиксируются до оценки.
3. Нельзя менять критерии после просмотра исходов без новой версии протокола и отдельного обоснования.
4. Нельзя обучаться и оцениваться на одном и том же наборе без явной маркировки exploratory reuse.
5. Нельзя считать self-generated outcome независимым подтверждением собственного прогноза.
6. Нельзя удалять сложные, неудачные, прерванные, отрицательные и неудобные случаи из отчёта.
7. Нельзя улучшать калибровку путём тривиального постоянного прогноза, если при этом теряются discrimination, utility или обязательные ограничения.
8. Нельзя повышать заявленную уверенность после успешного исхода без учёта selection bias и базовой частоты.
9. Нельзя понижать заявленную уверенность только ради снижения штрафа, если прогноз становится бесполезным; sharpness и resolution учитываются отдельно.
10. Нельзя превращать внутреннюю награду в определение истины, понимания или ценности.
11. Обязательные проверки, права, безопасность и человеческие разрешения не могут быть компенсированы высокой ожидаемой пользой.
12. При неизвестной области применимости система воздерживается от переноса калибровки и сообщает причину.

## 10. Разделение калибровки, обучения и утверждения

AL-507 производит **evidence**, а не самовольное изменение. Переходы:

`FORECAST_RECORDED → OUTCOME_ELIGIBLE → OUTCOME_VERIFIED → CALIBRATION_EVALUATED → EVIDENCE_REVIEWED → LEARNING_PROPOSAL`

Каждый переход может завершиться отдельными состояниями `UNKNOWN`, `INCOMPLETE`, `NOT_APPLICABLE`, `CONFLICTED`, `BLOCKED` или `REJECTED`. Статус `LEARNING_PROPOSAL` не означает принятие или deployment.

AL-310 принимает dossier, управляет общей причинной диагностикой и жизненным циклом learning candidate, независимой проверкой, governance, canary и rollback. AL-113/130/131 и соответствующие владельцы определяют допустимость изменения модели мира, параметров или гипотез. Авторитет на утверждение остаётся у существующего governance-владельца и человека, если это предусмотрено областью изменения.

Изменение должно быть versioned, reversible, scope-bound, hash-bound к reviewed evidence, сравнимо с baseline, проверено на holdout и отрицательных сценариях. При провале — rollback к предыдущей утверждённой версии; исходные forecast/outcome записи не переписываются.

## 11. Контракты данных

### CognitiveForecast
`forecast_id, run_id, task_id, operation_id, skill_id, trace_id, target_id, target_type, target_definition_version, forecast_kind, distribution_or_value, interval, confidence, baseline_ref, decision_frame_ref, strategy_ref, model_revision, owner_revision, context_snapshot_ref, resource_vector, horizon, event_time_window, created_at, expiry, assumptions, applicability, provenance_refs, immutable_hash`.

### CognitiveOutcome
`outcome_id, forecast_id, observed_value_or_event, outcome_state, measurement_method, measurement_revision, observed_at, event_time, verification_level, independent_evidence_refs, censoring, missingness_reason, context_snapshot_ref, execution_trace_ref, resource_telemetry_ref, provenance_refs, immutable_hash`.

### CalibrationEvaluation
`evaluation_id, target_id, cohort_definition, population_scope, time_window, sample_count, effective_sample_size, dependence_structure, metric_set, metric_values, uncertainty_intervals, baseline_comparison, calibration_curve_ref, discrimination_ref, sharpness_ref, drift_status, limitations, evaluator_revision, reproducibility_manifest_ref`.

### CalibrationEvidencePackage
`package_id, forecast_refs, outcome_refs, evaluation_ref, discrepancy_hypotheses, applicability_envelope, excluded_cases, missing_cases, leakage_audit, selection_bias_audit, negative_results, reviewer_status, AL310_handoff_ref, created_at`.

### CalibrationChangeProposal
`proposal_id, target_model_or_rule_ref, current_revision, proposed_revision_ref, evidence_package_ref, expected_effects, adverse_effects, holdout_plan, rollback_plan, scope, approval_state, approving_authority, decision_timestamp`.

## 12. Failure handling and recovery

- Missing outcome: retain forecast, mark outcome unavailable; do not score as failure or success.
- Delayed outcome: preserve event-time and processing-time; do not shift forecast horizon.
- Partial execution: score only targets whose semantics permit partial observation; retain obligations.
- Conflicting evaluators: preserve both evaluations and escalate; do not average without a justified model.
- Changed task requirements: mark target incomparable or create a new forecast version; do not silently relabel old forecast.
- Hardware/runtime change: invalidate cost model applicability until re-evaluated.
- Low sample count: report uncertainty and abstain from global calibration claims.
- Drift: quarantine or narrow applicability; do not auto-retrain.
- Corrupted provenance: block evaluation and preserve raw records.
- Duplicate/dependent outcomes: deduplicate by identity and model dependence; do not inflate effective sample size.
- Interrupted/resumed computation: join through run lineage while preserving cumulative costs and interruption history.
- Reviewer disagreement: record rationale and authority; no silent majority vote.
- Failed candidate update: rollback under AL-310 and preserve both candidate and failure evidence.

## 13. Acceptance criteria for L1 documentary specification

1. No duplicate learner, metareasoner, decision engine, scheduler, resource allocator or runtime is introduced.
2. Forecasts are immutable and precede the operation they predict.
3. Targets, units, horizons, baselines, context, versions and provenance are explicit.
4. Probabilistic and continuous targets use suitable metrics with uncertainty and sample limitations.
5. Calibration is distinguished from accuracy, discrimination, confidence and utility.
6. Missing, censored, partial, conflicting and unverified outcomes remain distinct.
7. Selection bias, dependence, leakage, drift and evaluator limits are addressed.
8. Forecast and outcome discrepancies do not automatically imply a causal explanation.
9. Reward hacking and proxy optimization protections are explicit.
10. AL-310 owns general learning lifecycle and governance; AL-507 only supplies specialized calibration evidence.
11. No automatic production update, deployment, external action or physical operation is authorized.
12. EXP-421 scenarios remain NOT_STARTED until actually executed.

## 14. Ограничения научного переноса

Proper scoring rules оценивают прогнозы относительно заданных исходов и протокола; они не устанавливают, что сам target является правильной целью. Метрики calibration чувствительны к популяции, базовым частотам, размеру выборки, binning, зависимости примеров и сдвигу распределения. Calibration не заменяет discrimination, decision utility, causal identification или safety. Модели uncertainty под distribution shift требуют отдельной оценки; calibration на in-distribution данных не доказывает переносимость.

Рациональное метарассуждение формализует выбор вычислений как задачу с ожидаемыми выгодами и затратами, однако точный оптимальный контроль часто вычислительно дорог. Изученные методы learning-to-select-computations демонстрируют исследовательские подходы, а не универсальное решение для IThink. Нейробиологические измерения метакогниции могут подсказать гипотезы о confidence/error monitoring, но не доказывают эквивалентность программной реализации или сознание.

**Статус:** L1. Реализация, фактическая калибровка IThink, независимое подтверждение прогнозной точности, улучшение решений и автономное обучение не заявляются.


## 15. Каталог процедур AL507.01–AL507.40

Каждая процедура ниже является самостоятельным контрактом с явными входами, действиями, выходами, проверками, отказами и владельцем. Каталог не означает, что процедуры реализованы.

### Intake, target definition and preregistration

**AL507.01 — Приём прогноза.** Вход: forecast от AL-045 или другого владельца. Проверить идентичность задачи/операции, revision, provenance, время создания и неизменяемый hash. Выход: ACCEPTED, INCOMPLETE или BLOCKED. Неизвестные поля сохраняются как UNKNOWN.

**AL507.02 — Разрешение target semantics.** Связать forecast с версионированным определением события/величины, единицами, горизонтом и способом наблюдения. При несовместимости запретить scoring.

**AL507.03 — Определение cohort.** Зафиксировать population, task class, environment, inclusion/exclusion rules, временное окно и зависимости до просмотра outcomes.

**AL507.04 — Регистрация baseline.** Сохранить простую базовую модель, prior/base rate, no-computation baseline и альтернативные стратегии, если применимо. Baseline не подменяет целевой результат.

**AL507.05 — Регистрация uncertainty.** Проверить распределение, интервалы, confidence semantics, uncertainty decomposition и ограничения модели. При отсутствии валидного uncertainty representation не придумывать его.

**AL507.06 — Preregistration metric contract.** Зафиксировать primary/secondary metrics, loss functions, aggregation, bins, confidence intervals, missingness, holdout и критерии принятия до раскрытия исходов.

### Outcome acquisition and pairing

**AL507.07 — Получение outcome reference.** Получить outcome refs от владельца исполнения/измерения; не создавать outcome на основании ожидания или текста forecast.

**AL507.08 — Проверка outcome eligibility.** Проверить завершённость, качество измерения, verification level, censoring, missingness и temporal compatibility.

**AL507.09 — Pairing forecast/outcome.** Сопоставить только совместимые target definition, context, units, population и horizon. Неоднозначные пары переводить в CONFLICTED/NOT_EVALUABLE.

**AL507.10 — Обработка partial execution.** Определить, какие targets допускают частичное наблюдение. Не закрывать непроверенные обязательства и не маркировать partial как complete.

**AL507.11 — Обработка delayed outcome.** Сохранить event time, processing time, forecast horizon и задержку. Не перемещать прогнозное окно задним числом.

**AL507.12 — Обработка missing/censored outcome.** Сохранить причину отсутствия и правила цензурирования. Не импутировать ноль или успех без заранее обоснованной статистической модели.

### Metric computation

**AL507.13 — Brier evaluation.** Рассчитать Brier только для заранее определённых вероятностных событий с проверенным бинарным/мультиклассовым исходом; сохранить coding, cohort и metric version.

**AL507.14 — Log-score evaluation.** Применить log score с заранее определённой обработкой нулевых вероятностей и численной стабильности; не выбирать clipping после просмотра результата.

**AL507.15 — Reliability analysis.** Построить reliability bins/curve с количеством наблюдений, uncertainty intervals и binning metadata.

**AL507.16 — Calibration decomposition.** Разделить calibration, discrimination/resolution и uncertainty/base-rate effects там, где метод корректно применим.

**AL507.17 — Regression forecast evaluation.** Рассчитать подходящие point forecast losses (например MAE/RMSE) с единицами, baseline и оценкой неопределённости; не трактовать единственную метрику как универсальную.

**AL507.18 — Interval/quantile evaluation.** Проверить coverage, interval width, quantile loss и хвостовые ошибки совместно; обнаружить чрезмерно широкие интервалы и ложную точность.

**AL507.19 — Resource-vector evaluation.** Сопоставить прогноз и telemetry отдельно для каждой размерности ресурсов; сохранить units, hardware/load context и missing dimensions.

**AL507.20 — Completion and verification forecast evaluation.** Раздельно оценить вероятность завершения, прохождения проверки, обнаружения ошибки и исправления; не сводить их к одному success flag.

### Cohort integrity and diagnostics

**AL507.21 — Dependence audit.** Выявить repeated tasks, shared source/model, common run, correlated outcomes и зависимость выборки; оценить effective sample size.

**AL507.22 — Selection audit.** Проверить, какие задачи не попали в лог/когорту, кто инициировал выбор, какие исходы чаще измеряются и как это влияет на вывод.

**AL507.23 — Leakage and holdout audit.** Проверить train/evaluation/holdout separation, benchmark reuse, temporal leakage и доступ к исходам до preregistration.

**AL507.24 — Residual decomposition.** Построить error dossier по target-level residuals, bias, variance, outliers, subgroup performance и uncertainty; не назначать причину автоматически.

**AL507.25 — Competing explanation analysis.** Сформировать альтернативные объяснения расхождения и различающие предсказания; направить причинные вопросы владельцам AL-130/131.

**AL507.26 — Applicability envelope assessment.** Сравнить текущие условия с областью калибровки; вывести IN_SCOPE, QUALIFIED, OUT_OF_SCOPE или UNKNOWN с доказательствами.

**AL507.27 — Drift assessment.** Отдельно проверять covariate, label/base-rate, concept, measurement, hardware и runtime drift; сигнал drift не меняет policy.

**AL507.28 — Abstention decision support.** Выдать evidence о недостаточности выборки/изменении условий для решения владельцем; AL-507 не переопределяет решение AL-045.

### Anti-gaming, governance and handoff

**AL507.29 — Proxy integrity review.** Сопоставить primary target, proxy metrics, constraints и adverse outcomes; обнаружить ситуации, когда proxy улучшается при ухудшении целевого результата.

**AL507.30 — Negative-case preservation.** Проверить наличие failed, interrupted, inconclusive, adverse и excluded cases; неполная выборка блокирует confirmatory claim.

**AL507.31 — Metric sensitivity analysis.** Проверить чувствительность к binning, threshold, loss, aggregation, subgroup и time window; представить все заранее разрешённые варианты.

**AL507.32 — Calibration evidence packaging.** Собрать forecast/outcome refs, metric definitions, uncertainty, cohort, limitations, negative results, provenance и reproducibility manifest.

**AL507.33 — AL-310 handoff.** Передать dossier в общий learning lifecycle AL-310; получить receipt/acknowledgement; при отсутствии подтверждения сохранить HANDOFF_UNKNOWN.

**AL507.34 — Learning proposal assessment.** Проверить, что proposal ссылается на evidence, target model/rule, revision, expected/adverse effects, holdout, rollback и scope. Не утверждать proposal.

**AL507.35 — Independent validation request.** Передать candidate независимому reviewer/test harness, не контролируемому автором forecast; сохранить конфликт интересов и ограничения независимости.

**AL507.36 — Governance state reconciliation.** Отразить APPROVED, REJECTED, DEFERRED, BLOCKED или UNKNOWN от AL-310/authorized owner; не выводить approval из отсутствия ответа.

### Recovery, audit and lifecycle

**AL507.37 — Rollback evidence verification.** Проверить наличие baseline revision, hash, recovery plan и условий rollback; выполнение rollback остаётся у владельца deployment/governance.

**AL507.38 — Forecast lifecycle closure.** Закрыть evaluation только при явном исходе всех обязательных targets; unresolved obligations сохраняются с reopen triggers.

**AL507.39 — Reproducible audit replay.** Воспроизвести вычисление метрик из frozen forecast/outcome refs и versioned evaluator; replay не повторяет внешние эффекты.

**AL507.40 — Calibration report publication.** Опубликовать read-only report с cohort, sample count, metrics, uncertainty, applicability, missingness, limitations, review state и точным maturity status. Не заявлять runtime improvement без независимого evidence.


## 16. Dependency availability and merge-order constraint

The canonical AL-AR04-310 specification is discoverable at `docs/architecture/AL-AR04-310/00AR-04_AL-AR04-310_FEEDBACK_OUTCOME_EVALUATION_AND_LEARNING.md` on the separate branch associated with open PR #1 (`codex/ithink-al237-al241-opportunity-composition`). It is **not present in the AL-AR04-506 base branch** used by this draft PR. Therefore AL-507 treats AL-310 as the intended general learning/governance owner in the wider architecture, but does not claim that the AL-310 document is already integrated into this branch.

Before merging AL-507, maintainers must reconcile the AL-310 dependency: either integrate the relevant AL-310 specification through its own reviewed merge path, or explicitly retarget the dependency to the canonical feedback/learning owner that exists in the resulting base. A branch reference is not a substitute for a merged dependency. Until that reconciliation and owner review occur, the AL-310 handoff is an architectural dependency proposal and remains BLOCKED for implementation.

No content from PR #1 has been copied into this branch. This note preserves branch provenance and prevents the PR from overstating dependency availability.
