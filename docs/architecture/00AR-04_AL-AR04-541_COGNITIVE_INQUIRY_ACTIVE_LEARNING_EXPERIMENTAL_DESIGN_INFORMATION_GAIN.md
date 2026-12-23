# AL-AR04-541 — Cognitive Inquiry, Active Learning, Experimental Design and Information Gain

**Статус:** L1 — интеграционная архитектурная спецификация; runtime-реализация не заявляется.  
**Зависимость:** AL-AR04-540; base branch — `al-ar04-541-cognitive-inquiry-active-learning-experimental-design-information-gain`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-541 определяет способность единого цифрового мозга обнаруживать, какие сведения ему необходимы для решения задачи, выбирать наиболее информативные наблюдения и проверки, проектировать исследования, контролировать получение результатов и передавать подтверждённые данные в существующие контуры доказательств, обучения и памяти.

Система переходит от реактивного ответа к целенаправленному исследованию: не просто использует известное, а определяет границы известного, формирует вопросы, сравнивает возможные действия получения информации и учится на результатах. Inquiry — функция единого когнитивного цикла, а не новый независимый агент.

## 2. Главная архитектурная граница

Различать inquiry intention, question, information need, candidate action, experiment design, authorization, execution record, observation/result, interpretation, evidence, learning candidate и memory revision. План не равен выполнению; симуляция не равна реальности; отсутствие результата не равно отрицательному результату; отсутствие доступа не равно отсутствию явления.

AL-541 выбирает и обосновывает исследовательские действия, но не присваивает себе права на их исполнение. Реальные действия остаются за авторизованными владельцами.

## 3. Архитектурные владельцы

AL-541 интегрируется с AL-034/055 (entities), AL-113 (World Model), AL-148 (semantics), AL-249/250 (causal/relational contracts), AL-512/513 (evidence), AL-520/521 (consistency/governance), AL-528 (learning), AL-529 (skills), AL-534 (goals/tasks), AL-535 (uncertainty/abstention), AL-536 (resources), AL-537 (working context), AL-538 (lifecycle), AL-539 (retrieval) и AL-540 (reasoning).

Не создаются отдельная память исследовательских сессий, вторая онтология, параллельный реестр истины, автономный экспериментальный агент или отдельная World Model. Исследовательские артефакты — versioned task artifacts с canonical references.

## 4. Inquiry task contract

Вход: task_id; исходная цель и вопрос; критерии достаточности; domain и system boundary; temporal/spatial scope; допустимые/запрещённые действия; стоимость, время, ресурсы и бюджет; risk class, reversibility и impact; evidence snapshot и reasoning artifact; неизвестные, assumptions и competing hypotheses; допустимые источники/инструменты и access policy; stopping и escalation policy.

Исходный вопрос сохраняется без потери смысла. Декомпозиция на подвопросы — производное представление с обратной ссылкой на исходную формулировку.

## 5. Модель информационной потребности

Information need формируется из недостаточной поддержки premise, конфликтов evidence/моделей, конкурирующих гипотез, слабых измерений, неидентифицируемого причинного эффекта, неизвестных границ правила, непроверенных assumptions, устаревших сведений, недостаточной уверенности для требуемого риска, пробела в skill или неожиданной ошибки прогноза.

Каждая потребность содержит target question, linked claims/premises, uncertainty type, consequence if unresolved, desired resolution, required evidence class, urgency, risk и owner. Отсутствие записи в одном индексе не объявляется пробелом до предусмотренного retrieval AL-539.

## 6. Формирование исследовательских вопросов

Поддерживаются descriptive, diagnostic, predictive, causal, comparative, boundary, measurement, definitional, falsification, transfer и value-of-information questions. Каждый вопрос должен иметь операциональную интерпретацию: возможные наблюдаемые ответы, критерии различения, необходимые условия и явные неизвестные. Неоперационализируемый вопрос маркируется как таковой.

## 7. Каталог candidate information actions

Действия: новый retrieval; проверка первичного источника; запрос уточнения; измерение; наблюдение; контролируемый эксперимент; симуляция; программный тест; независимое сравнение наборов данных; поиск контрпримера; экспертная проверка; проверка версии стандарта; анализ чувствительности; дополнительная выборка; повторение опыта.

Для каждого действия задаются вопрос, гипотезы, предполагаемый результат, различающая способность, evidence type, стоимость, задержка, риск, обратимость, разрешения, зависимости, вероятность неудачи, побочные эффекты и ограничения доступа.

## 8. Expected information gain и value of information

Для корректной вероятностной модели ожидаемая редукция энтропии может быть задана как:
[
EIG(a)=H(\Theta\mid D)-\mathbb{E}_{y\sim p(y\mid a,D)}[H(\Theta\mid D,y,a)]
]
где \(\Theta\) — заданные гипотезы/параметры, D — текущие данные, a — действие, y — возможный результат. Формула применима только при корректно заданных prior, likelihood, observation model и probabilistic space.

Для decision-focused задачи оценивается expected value of sample information (EVSI): ожидаемое улучшение решения с учётом utility, losses, ограничений и стоимости. EIG и EVSI не взаимозаменяемы: уменьшение неопределённости параметра может не изменить практическое решение. Также predictive information gain может быть релевантнее parameter information gain, если цель — улучшение прогноза на целевом распределении.

Если вероятностная модель не обоснована, использовать ordinal/qualitative ranking с объяснением критериев, а не выдумывать точность. Учитывать стоимость, задержку, риск, обратимость, полномочия и возможность неинтерпретируемого результата. Не сводить несопоставимые критерии в непрозрачный scalar score.

## 9. Выбор следующего действия

1. Исключить запрещённые/неавторизуемые действия.
2. Проверить соответствие действию текущему вопросу.
3. Оценить различимость гипотез.
4. Оценить независимость и качество ожидаемого evidence.
5. Оценить EIG/EVSI при корректной модели либо качественную ценность.
6. Оценить стоимость, задержку, риск и обратимость.
7. Проверить наличие более безопасного и дешёвого способа.
8. Учесть budget AL-536.
9. Сохранить rationale и rejected alternatives.
10. Запросить разрешение, если оно необходимо.

Высокая информационная ценность не оправдывает запрещённый, опасный или непропорциональный эксперимент.

## 10. Экспериментальный дизайн

До выполнения задаются research question, estimand/observable, hypotheses и outcomes, independent/dependent/control variables, experimental unit и population, inclusion/exclusion, sampling/randomization/allocation, baseline/control, blinding, measurement instrument/calibration/resolution/error model, protocol/environment/boundary conditions, sample-size rationale/power analysis, stopping rule, missing/failed-run handling, analysis plan/multiplicity, safety/ethics/consent/privacy approvals, preregistered acceptance/falsification criteria, reproducibility package и responsible owner.

Не каждый inquiry обязан быть экспериментом. Наблюдательные исследования, аналитические проверки, запросы и формальные доказательства типизируются отдельно.

## 11. Контроль качества исследования

До исполнения проверить соответствие дизайна вопросу, construct/measurement validity, internal/external validity, confounding, selection, leakage, dependence, различающую способность, достаточность выборки, калибровку, negative/null/inconclusive outcomes, риск и полномочия.

После исполнения зарегистрировать протокол и deviations, сохранить raw observations или ссылки, проверить целостность/provenance/quality, отделить результат от интерпретации, передать evidence в AL-512/513, выводы в AL-540 и обновить uncertainty.

## 12. Active learning и выбор примеров

Для задач обучения поддерживаются uncertainty sampling, query-by-committee/disagreement, expected model change, diversity/coverage sampling, density-weighted selection, rare-event/boundary-case sampling, adversarial/counterexample sampling и cost-sensitive selection.

Методы не универсальны. Выбор зависит от модели, label quality, distribution shift, class imbalance, annotation cost и deployment loss. Active selection может создать selection bias: выбранные примеры не обязательно репрезентативны. Нужны независимые evaluation sets и отдельный protocol для unbiased performance estimates.

Active learning не даёт права автоматически менять параметры модели или каноническую память. Изменения проходят AL-528 governance.

## 13. Обучение на ошибках и неожиданностях

Prediction error регистрируется при наличии заранее зафиксированного prediction, условий и измеримого outcome. Различать model error, measurement error, protocol failure, environmental drift, incomplete observation, question misspecification, wrong assumption, stochastic variation, data leakage и labeling error.

Surprise не доказывает истинность нового объяснения. Оно инициирует проверку: повторное измерение, source check, обновление competing hypotheses, поиск distribution shift и оценку необходимости пересмотра модели. Автоматическое самопереписывание запрещено.

## 14. Безопасность, разрешения и обратимость

Классы воздействия: read-only, reversible low-impact, state-changing, externally visible, costly, safety-critical, privacy-sensitive, irreversible. Для каждого класса задать полномочия, approval, logging, rollback/compensation, scope и emergency stop.

Внешние действия не исполняются без разрешения. Физические действия требуют владельца и safety review. Исследования с людьми требуют применимых этических и правовых процедур. Закрытые данные не становятся общедоступными через производные артефакты. При неясной авторизации система abstains.

## 15. Stopping rules

Остановка/пауза при достижении критерия достаточности; отрицательной предельной ценности информации с учётом затрат/риска; отсутствии различающей способности; исчерпании бюджета; отсутствии законного/безопасного доступа; непредусмотренном риске; неинтерпретируемости результатов; необходимости экспертных полномочий; потере связи с исходной целью.

Stopping не означает, что истина установлена. Итоговые статусы: resolved, sufficiently supported for specified decision, unresolved, inconclusive, blocked, unsafe to proceed, budget exhausted.

## 16. Контракт результата

Inquiry artifact содержит inquiry_id/version/task_ref, исходную цель и вопросы, information needs, linked claims, evidence snapshot, candidate actions и rationale, EIG/EVSI assumptions или qualitative ranking, protocol versions, authorization, execution status/deviations, raw observation refs, quality assessment, reasoning refs, prediction error, unresolved questions, stopping reason, cost/time/risk/resource use, owner/audit/access metadata.

Execution states: proposed, awaiting_authorization, authorized, scheduled, running, completed, failed, cancelled, blocked, inconclusive. Planned не может быть представлен как completed.

## 17. Единый когнитивный цикл

AL-534 задаёт цель; AL-539 извлекает знания; AL-540 строит аргумент и выявляет неизвестное; AL-535 оценивает uncertainty/abstention; AL-541 формирует inquiry и выбирает действия; авторизованные исполнители проводят действия; AL-512/513 проверяют evidence; AL-540 обновляет вывод; AL-528 рассматривает learning candidates; AL-538 управляет revision; AL-536 регулирует ресурсы; AL-537 удерживает контекст. Все стадии — части одного когнитивного цикла.

## 18. Процедуры AL-541

**AL541.01 — Register inquiry intention.** Создать inquiry task с исходной целью, владельцем, ограничениями и intended use; не переписывать исходный смысл.

**AL541.02 — Resolve the target question.** Уточнить объект, domain, время, scope и критерий ответа; неоднозначность сохранить как варианты.

**AL541.03 — Load the evidence snapshot.** Получить ссылки на evidence и reasoning artifacts AL-539/540 с фиксацией версий.

**AL541.04 — Detect information needs.** Выявить критические пробелы, конфликты, непроверенные assumptions, устаревание и слабые измерения.

**AL541.05 — Classify uncertainty source.** Разделить data, measurement, model, parameter, causal, semantic, temporal, access и sampling uncertainty.

**AL541.06 — Prioritize unresolved questions.** Оценить последствия неразрешённого вопроса, срочность, риск и связь с целевым решением.

**AL541.07 — Generate operational questions.** Преобразовать потребность в descriptive, diagnostic, predictive, causal, comparative, boundary или falsification question.

**AL541.08 — Define observable outcomes.** Определить возможные наблюдаемые исходы, критерии различения и неинтерпретируемые состояния.

**AL541.09 — Enumerate candidate actions.** Сгенерировать retrieval, source check, measurement, observation, experiment, simulation, software test или expert review.

**AL541.10 — Type action and impact.** Классифицировать действие по evidence class, reversibility, impact, privacy, safety и external visibility.

**AL541.11 — Check authority and access.** Проверить полномочия, доступ, согласие, правовые/этические условия до выбора исполнения.

**AL541.12 — Estimate information gain.** Оценивать EIG только при обоснованной вероятностной модели; иначе использовать прозрачную качественную оценку.

**AL541.13 — Estimate decision value.** Оценивать EVSI/decision regret для задач с заданными utility, loss и decision context.

**AL541.14 — Estimate evidence independence.** Определить, принесёт ли действие независимое evidence или повторит существующую lineage.

**AL541.15 — Assess discriminative power.** Проверить, способны ли ожидаемые исходы различить конкурирующие гипотезы.

**AL541.16 — Estimate cost and delay.** Оценить вычислительную, денежную и временную стоимость, задержку и доступность ресурсов.

**AL541.17 — Assess risk and reversibility.** Оценить ущерб, побочные эффекты, обратимость, rollback и остаточный риск.

**AL541.18 — Rank candidate actions.** Сравнить допустимые действия по information value, evidence quality, decision relevance, cost, risk и time.

**AL541.19 — Preserve rejected alternatives.** Сохранить отвергнутые действия и rationale, чтобы исключить повторный перебор и скрытые предпочтения.

**AL541.20 — Select next inquiry action.** Выбрать действие в рамках policy и budget; допускается abstention.

**AL541.21 — Request authorization.** Передавать действие на approval, если требуется разрешение; не запускать до разрешения.

**AL541.22 — Design observational study.** Определить population, unit, variables, sampling, confounders, missingness и ограничения наблюдательного вывода.

**AL541.23 — Design controlled experiment.** Определить treatment/control, randomization, allocation, blinding, controls и protocol deviations, если применимо.

**AL541.24 — Define estimand and hypotheses.** Задать target estimand, competing hypotheses, primary/secondary outcomes и expected patterns.

**AL541.25 — Plan sample and power.** Обосновать sample size, power, precision или coverage там, где статистические предпосылки позволяют.

**AL541.26 — Validate measurement system.** Проверить instrument, calibration, resolution, traceability, repeatability и error model.

**AL541.27 — Pre-register analysis and stopping.** Зафиксировать analysis plan, exclusion, multiplicity, missing data, stopping rules и acceptance criteria.

**AL541.28 — Design simulation inquiry.** Зафиксировать model version, assumptions, boundary conditions, parameters, random seeds и gap to reality.

**AL541.29 — Design software verification.** Определить test oracle, fixtures, environment, dependencies, expected results и coverage.

**AL541.30 — Plan active-learning selection.** Выбрать uncertainty, disagreement, diversity, density, expected-change или cost-sensitive strategy.

**AL541.31 — Protect evaluation independence.** Отделить selection pool от evaluation set; исключить leakage и смещение оценки.

**AL541.32 — Choose informative samples.** Отбирать примеры с учетом coverage, rare cases, boundaries, label cost и distribution shift.

**AL541.33 — Record execution contract.** Сохранить protocol, owner, authorization, resources, environment, expected outcomes и execution state.

**AL541.34 — Monitor execution safely.** Контролировать только разрешённые действия; проверять limits, stop conditions, anomalies и emergency stop.

**AL541.35 — Record execution deviations.** Регистрировать отклонения, сбои, пропуски, отмены и фактические условия без ретроспективного исправления плана.

**AL541.36 — Capture raw observations.** Сохранять raw observations или canonical references, timestamp, instrument, operator и provenance.

**AL541.37 — Validate result integrity.** Проверять целостность, происхождение, calibration, missingness, anomalies, selection и quality.

**AL541.38 — Separate result and interpretation.** Не смешивать зарегистрированный результат с его смысловой интерпретацией или гипотезой.

**AL541.39 — Attribute prediction error.** Различать model error, measurement error, protocol failure, environment drift, bad question, noise и labeling error.

**AL541.40 — Update information needs.** После результата пересчитать открытые вопросы, неопределённость и очередность следующих проверок.

**AL541.41 — Route evidence and learning candidates.** Передать evidence в AL-512/513, выводы в AL-540, кандидаты на обучение — через AL-528 governance.

## 19. Метрики

Измерять отдельно: information-need detection precision/recall; question operationalizability; hypothesis discrimination; EIG/EVSI calibration; decision regret; evidence yield/independence; experiment design validity; power/sample adequacy; measurement validity; protocol deviation rate; reproducibility; active-learning label efficiency; selection bias; coverage/diversity; prediction-error attribution; false-surprise rate; unresolved-question reduction; unsafe-action prevention; authorization compliance; cost/time per resolved information need; stopping quality; downstream revision quality.

Метрика «число экспериментов» не является метрикой познания. Не сводить показатели в единый score без обоснованной модели и весов.

## 20. Ограничения

L1 documentary specification. Не реализует runtime planner, experimental controller, Bayesian optimizer, active-learning engine, robotics control или автоматическое изменение модели. Ни один эксперимент не считается выполненным без execution record соответствующего владельца. Нет автоматического доступа к приборам/внешним сервисам. Не вводятся CI workflows, SQL migrations или self-modification.

## 21. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено терять исходный вопрос, assumptions, evidence lineage, выборку, протокол, authorization, deviations, uncertainty, negative/null results, stopping reason, стоимость, риски, независимую оценку и нерешённые вопросы. Краткое представление ссылается на полный inquiry artifact.
