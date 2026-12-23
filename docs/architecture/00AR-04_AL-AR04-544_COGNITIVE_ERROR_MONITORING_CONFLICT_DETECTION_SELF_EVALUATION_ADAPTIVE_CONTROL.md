# AL-AR04-544 — Cognitive Error Monitoring, Conflict Detection, Self-Evaluation and Adaptive Control

**Статус:** L1 — архитектурная спецификация; runtime-реализация не заявляется.  
**Зависимость:** AL-AR04-543; base branch — `al-ar04-544-cognitive-error-monitoring-conflict-detection-adaptive-control`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-544 определяет, как единый цифровой мозг контролирует соответствие между намерением, ожидаемым состоянием, фактическим результатом и долгосрочной целью; обнаруживает ошибки и конфликты; локализует возможные причины; выбирает диагностические проверки; предлагает ограниченные исправления; подтверждает результат и адаптирует будущую стратегию.

Этап продолжает исполнительный контроль AL-543. AL-543 управляет фокусом и переключением задач; AL-544 добавляет обратную связь о корректности хода и результата мышления. Мониторинг не является независимым разумом, не создаёт вторую онтологию и не заменяет canonical owners.

## 2. Основное архитектурное разделение

Четыре операции не должны сливаться:
1. **Detection** — обнаружить наблюдаемое отклонение или конфликт.
2. **Diagnosis** — сформировать и проверить гипотезы о причинах.
3. **Correction** — предложить и, при наличии полномочий, выполнить ограниченное изменение.
4. **Verification** — независимо проверить, что исправление достигло критерия и не создало регрессий.

Обнаружение не доказывает причину. Объяснение причины не доказывает исправление. Исправление не доказывает отсутствие регрессий. Успешный тест не доказывает универсальную корректность.

## 3. Научная рамка

Исследования performance monitoring рассматривают расхождения между ожидаемым и фактическим ответом, конфликт конкурирующих тенденций, контекстные сигналы и результаты действия как разные источники обратной связи. Конфликт может предшествовать явной ошибке; ошибка может быть обнаружена без немедленного внешнего feedback. Однако нейрофизиологические сигналы, включая ERN, имеют несколько интерпретаций и не являются универсальным детектором истины. <Cite refs={["turn109123search0","turn109123search1","turn109123search3","turn109123search11"]}/>

Метакогнитивная уверенность должна оцениваться относительно результатов и подходящего набора задач. Субъективная уверенность не является независимым доказательством. Калибровка зависит от домена, распределения и качества меток; перенос калибровки между областями требует отдельной проверки. <Cite refs={["turn109123search6","turn109123search0"]}/>

Эти исследования служат функциональной основой для инженерных контрактов, но не доказывают биологическую эквивалентность программной архитектуры.

## 4. Канонические владельцы

- AL-512/513 — evidence provenance, validation и качество источников.
- AL-528 — learning candidates и правила обучения.
- AL-535 — uncertainty, confidence, abstention и метакогнитивные оценки.
- AL-538 — canonical memory lifecycle и пересмотр знаний.
- AL-540 — reasoning, inference и synthesis.
- AL-541 — inquiry, experiment design и information gain.
- AL-542 — цели, приоритеты и long-horizon plans.
- AL-543 — исполнительный контроль, focus, interruption и task switching.

AL-544 хранит finding lifecycle и audit references, но не дублирует evidence store, reasoning graph, goal registry, task manager или canonical memory. Новая ошибка — это finding с provenance и связями, а не новый факт мира автоматически.

## 5. Контракт ожидаемого и наблюдаемого состояния

Каждая контролируемая операция по возможности задаёт:
- operation/task ID и версию;
- исходную цель и canonical owner;
- expected preconditions;
- ожидаемый переход или результат;
- postconditions и acceptance criteria;
- допустимые tolerances и правила сравнения;
- inputs, units, timestamps и versions;
- oracle/evaluator и его ограничения;
- environment/tool versions;
- наблюдаемый результат и способ получения;
- side effects, partial outcomes и неизвестные состояния.

Сравнение допустимо только при совместимых типах, единицах, временных интервалах и scope. Отсутствие наблюдения не является доказательством отсутствия события. Неизвестный результат не равен провалу или успеху.

## 6. Таксономия отклонений

Finding может классифицироваться как factual mismatch, logical contradiction, evidence disagreement, constraint violation, procedural deviation, performance deviation, missing output, partial completion, stale assumption, evaluator defect или unknown outcome.

Нужно различать:
- ошибку и неопределённость;
- конфликт и недостаток данных;
- фактическое расхождение и разницу scope;
- ошибку результата и нарушение процесса;
- severity и confidence;
- симптом и причинный механизм.

Неожиданность, новизна, высокая уверенность, низкая скорость или disagreement сами по себе не доказывают ошибку.

## 7. Conflict graph

Каждый конфликт связывает две или более несовместимые записи с указанием:
- точного утверждения или ограничения;
- контекста и области применимости;
- происхождения и времени;
- evidence references и качества измерения;
- логического отношения (contradiction, incompatibility, tension, underspecification);
- версии определений и допущений;
- возможных способов разрешения;
- unresolved status и условий пересмотра.

Конфликт источников не разрешается простым голосованием. Проверяются независимость источников, методы, временная актуальность, выборка, scope и альтернативные объяснения. Несовместимые контексты не объединяются механически.

## 8. Severity и triage

Severity — многомерная оценка impact, reversibility, propagation potential, exposure, detectability, safety/privacy implications и uncertainty. Нельзя скрывать критическое измерение одним средним баллом.

Тriage определяет owner, допустимую задержку, нужный уровень проверки, необходимость human review и правила accepted risk. Принятие риска требует rationale, owner, остаточного риска и review trigger. Оно не означает, что finding исчез или был исправлен.

## 9. Диагностика и причинные гипотезы

Диагностика строит набор candidate causes для input, source, interpretation, inference, tool, environment, execution, specification или evaluator. Каждая гипотеза включает evidence, assumptions, scope, confidence limits, альтернативы и диагностический тест.

Корреляция, временная последовательность и правдоподобный рассказ не доказывают причинность. Локализация fault должна указывать непроверенные участки и ограничения покрытия. Downstream dependency tracing выявляет выводы, документы, задачи и решения, которые опираются на потенциально ошибочный узел.

## 10. Диагностические проверки

Проверка выбирается по достаточности различения гипотез, стоимости, риску, обратимости, воспроизводимости и полномочиям. Для controlled reproduction фиксируются inputs, environment, versions, seeds (если применимо), expected output, evaluator и protocol.

Evaluator сам подлежит контролю: его версия, oracle, тестовые данные, покрытие, независимость, ограничения и возможная утечка должны быть видимы. Тот же непроверенный вывод не может быть единственным источником собственного подтверждения.

## 11. Исправление и проверка

Correction proposal содержит scope, rationale, expected effect, affected artifacts, risk, approval requirements, rollback strategy и verification plan. Предложение, approval, mutation, execution и observed outcome — разные события.

Исправление сохраняет исходный snapshot. После изменения повторяется исходный triggering test и выполняются regression tests по затронутым инвариантам. Неуспешная проверка не закрывает finding. Неизвестный side-effect status блокирует небезопасный повтор. Residual risk остаётся видимым даже после успешной проверки.

## 12. Метакогнитивная оценка и калибровка

Confidence относится к конкретному утверждению, прогнозу или решению и имеет явно определённую интерпретацию. Если число не калибровано как вероятность, оно не представляется вероятностью.

Калибровка проверяет соответствие confidence фактическим исходам с указанием домена, выборки, sample size, label quality, temporal split, uncertainty и coverage. Отдельно отслеживаются overconfidence, underconfidence, selective prediction, abstention и calibration drift. Калибровка в одном домене не переносится автоматически на другой.

Self-evaluation — вычислительная процедура, а не утверждение о субъективном самосознании или прямом интроспективном доступе к скрытым процессам.

## 13. Адаптивное управление

По подтверждённым findings система может изменить метод поиска, уровень проверки, порядок рассуждений, необходимость независимого источника, способ измерения или план эксперимента. Адаптация обязана иметь причину, scope, baseline, ожидаемый эффект, метрику, stop conditions и проверку побочных эффектов.

Повторная ошибка может повысить интенсивность проверки. Но post-error caution не должна превращаться в бесконечный retry loop, чрезмерную задержку или отказ от любой задачи. Любое ослабление контроля требует доказательств стабильности и не может менять hard safety constraints.

Learning candidate направляется AL-528; canonical memory revision — AL-538. Finding сам по себе не становится постоянным правилом или фактом.

## 14. Защита от самоподтверждения и metric gaming

Запрещено использовать один и тот же непроверенный механизм как единственный генератор вывода, oracle и verifier. При необходимости независимости фиксируется, в чём именно она состоит: источник, метод, реализация, данные, reviewer или контрольный протокол.

Контролируется reward/metric gaming: рост proxy metric при ухудшении исходного результата, обход acceptance criteria, benchmark leakage, подгонка тестов под известный ответ, исключение неудобных случаев и изменение знаменателя метрики.

## 15. Жизненный цикл finding

Состояния: detected → triaged → diagnosed → correction_proposed → approved → corrected → verified → closed. Альтернативные состояния: unresolved, accepted_risk, rejected, reopened, blocked. Переходы имеют явные условия; закрытие не удаляет историю. Новые данные, invalidated assumptions, changed dependencies и regression могут открыть finding повторно.

## 16. Процедуры AL-544

**AL544.01 — Define expected-state contracts.** Для каждой проверяемой операции определить ожидаемые предусловия, переходы, постусловия, tolerances и источники oracle.

**AL544.02 — Capture actual outcomes.** Собирать фактический результат, execution trace, версии входов, среду, side effects и ограничения наблюдаемости.

**AL544.03 — Compare expectation with observation.** Сопоставлять expected и observed state по типизированным полям, единицам, времени и контексту.

**AL544.04 — Classify deviations.** Различать factual mismatch, logical contradiction, procedural violation, performance deviation, missing output и unknown outcome.

**AL544.05 — Detect internal reasoning conflict.** Выявлять несовместимые утверждения, правила, цели, ограничения и выводы, сохраняя их контексты и происхождение.

**AL544.06 — Detect evidence conflict.** Обнаруживать расхождение источников с учётом независимости, даты, метода, scope и качества измерения.

**AL544.07 — Detect constraint violation.** Проверять hard constraints, authorization, safety, privacy, resource budgets и declared user requirements.

**AL544.08 — Detect process anomalies.** Сравнивать текущую последовательность операций с разрешённым протоколом и зафиксированными инвариантами.

**AL544.09 — Estimate error severity.** Оценивать impact, reversibility, propagation potential, detectability, exposure и uncertainty.

**AL544.10 — Estimate detection confidence.** Оценивать поддержку сигнала обнаружения независимо от уверенности исходного reasoning result.

**AL544.11 — Separate error from uncertainty.** Не объявлять ошибкой корректный результат с недостаточной определённостью; не объявлять неопределённость оправданием нарушения.

**AL544.12 — Localize fault candidates.** Формировать множество возможных мест возникновения отклонения: input, source, interpretation, inference, tool, environment, execution, evaluation.

**AL544.13 — Construct causal hypotheses.** Строить проверяемые гипотезы причин с evidence links, alternative explanations и confidence limits.

**AL544.14 — Trace dependency propagation.** Определять downstream conclusions, artifacts, tasks and commitments, которые зависят от ошибочного узла.

**AL544.15 — Preserve pre-correction snapshot.** Сохранять исходный вывод, данные, код, trace и критерии до исправления.

**AL544.16 — Select diagnostic test.** Выбирать минимально достаточную проверку с учётом information value, cost, risk and authorization.

**AL544.17 — Request independent verification.** Запрашивать независимый источник, oracle, reviewer или повторный эксперимент, когда это необходимо.

**AL544.18 — Design controlled reproduction.** Формировать воспроизводимый case с фиксированными inputs, versions, environment and expected result.

**AL544.19 — Apply bounded correction.** Предлагать минимальное исправление с явным scope, rationale, risk, rollback и affected references.

**AL544.20 — Separate proposal from mutation.** Различать correction proposal, approval, authorized mutation, execution и observed outcome.

**AL544.21 — Verify correction.** Повторять исходный тест и релевантные regression tests; сравнивать фактический результат с oracle.

**AL544.22 — Detect regression.** Проверять, не исправило ли изменение один случай ценой нарушения ранее корректных случаев или инвариантов.

**AL544.23 — Update confidence calibration.** Сопоставлять заявленную уверенность с наблюдаемой точностью на подходящих наборах задач.

**AL544.24 — Monitor calibration drift.** Выявлять систематическое изменение overconfidence, underconfidence, selective prediction и error awareness.

**AL544.25 — Adapt reasoning strategy.** Изменять метод, глубину проверки, поиск evidence или порядок вывода по установленной причине ошибки.

**AL544.26 — Adapt control intensity.** Увеличивать контроль при росте риска, повторных ошибках или конфликте; снижать только при подтверждённой стабильности.

**AL544.27 — Learn from error evidence.** Формировать learning candidate с provenance, scope, counterexamples and validation status; canonical learning остаётся у AL-528/538.

**AL544.28 — Handle recurring error patterns.** Группировать повторяющиеся ошибки по причинному механизму, не смешивая лишь внешне похожие симптомы.

**AL544.29 — Detect evaluator failure.** Проверять корректность теста, oracle, критериев и измерителя; не считать evaluator безошибочным.

**AL544.30 — Detect specification ambiguity.** Выявлять неоднозначные или противоречивые требования и запрашивать разрешение до необратимого выбора.

**AL544.31 — Manage unresolved conflicts.** Хранить конкурирующие версии, контексты, evidence и unresolved status без преждевременного синтеза.

**AL544.32 — Escalate high-impact uncertainty.** Передавать на человеческую проверку случаи с высоким impact, low reversibility или недостаточным evidence.

**AL544.33 — Record error lifecycle.** Вести состояния detected, triaged, diagnosed, correction_proposed, approved, corrected, verified, unresolved, accepted_risk и closed.

**AL544.34 — Audit every correction.** Связывать обнаружение, диагностику, решение, approval, изменение, тесты, результаты и residual risk.

**AL544.35 — Prevent self-validation loops.** Не позволять тому же непроверенному механизму одновременно создавать вывод, oracle и подтверждение без независимого контроля.

**AL544.36 — Detect reward and metric gaming.** Искать случаи, когда оптимизация proxy metric ухудшает исходную цель, качество или ограничения.

**AL544.37 — Maintain post-error stability.** После ошибки усиливать проверку пропорционально риску, не входя в бесконечный цикл повторных проверок.

**AL544.38 — Reopen closed findings.** Возобновлять finding при новых данных, изменении assumptions, обнаружении regression или invalidation.

**AL544.39 — Integrate canonical owners.** Маршрутизировать evidence к AL-512/513, reasoning к AL-540, inquiry к AL-541, goals к AL-542, executive control к AL-543, learning к AL-528 и memory lifecycle к AL-538.

## 17. Метрики и наблюдаемость

Отдельно измерять detection precision/recall, false positive/negative, time-to-detect, severity calibration, diagnostic coverage, hypothesis discrimination, reproduction rate, correction success, regression rate, residual risk, evaluator defect rate, confidence calibration, Brier/log scores (только при корректной вероятностной интерпретации), selective coverage, abstention quality, drift detection delay, repeated error recurrence, retry-loop incidence и authorization violations.

Метрики сопровождаются выборкой, baseline, uncertainty, scope и limitations. Улучшение detection rate не должно скрывать рост false positives; повышение confidence не означает повышение accuracy; снижение числа findings не означает снижение ошибок.

## 18. Ограничения и интеграция

AL-544 не реализует runtime error monitor, causal discovery engine, evaluator framework, automatic patcher, confidence calibration service, background supervisor или self-modifying loop. Никакое исправление не выполняется без отдельной авторизации. Нет SQL migrations, GitHub Actions/CI workflows, самостоятельного агента, второй памяти или второго World Model.

## 19. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено терять исходный вывод, доказательства, scope, assumptions, альтернативные причины, конфликтующие источники, версии evaluator, исходный snapshot, approvals, correction trace, regression results и residual risk. Сжатое представление обязано ссылаться на полный контекст и его версию.

**AL544.40 — Review monitoring coverage and blind spots.** Сопоставлять критичные цели, операции и выводы с реально действующими проверками; явно регистрировать непокрытые области, невидимые состояния, невалидированные evaluator paths и пределы наблюдаемости.
