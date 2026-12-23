# AL-AR04-561 — Unified Cognitive Development, Recursive Reasoning and Self-Correction

**Статус:** L1 — архитектурная спецификация; runtime-реализация не заявляется. **Зависимость:** AL-560; stacked PR после AL-560. **Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и границы

AL-561 описывает, как единый разум IThink контролируемо обнаруживает недостаточность собственного рассуждения, локализует ошибку, возвращается к ошибочной предпосылке или преобразованию, реконструирует цепочку зависимостей, строит конкурирующие исправления, проверяет их независимыми методами и принимает обоснованное решение о продолжении, остановке, отсрочке или эскалации. Это функция единого когнитивного процесса внутри цикла AL-560, а не второй разум, отдельный агент-критик, новая память, новый владелец целей или независимый центр истины.

Самокоррекция не гарантирует истинность результата. Обнаружение ошибки не доказывает правильность диагноза; локальное исправление не доказывает корректность всех зависимых выводов; внутренняя согласованность не доказывает соответствие внешней реальности. Архитектура должна уметь честно сохранять UNKNOWN, INCONCLUSIVE и PARTIAL.

Каноническое владение не меняется: AL-538 — долговременная память; AL-548/549 — цели, полномочия, решения и планирование; AL-550 — модель мира; AL-552 — семантика; AL-553 — формальные методы, алгоритмы и математика; AL-554 — научный поиск; AL-556 — рассуждение; AL-557 — опыт и обучение; AL-558 — непрерывность состояния; AL-559 — внимание, рабочий контекст и ресурсы; AL-560 — сквозной когнитивный цикл. AL-561 хранит ссылки, версии трасс, correction cases, статусы и evidence bundles, но не присваивает себе содержимое канонических владельцев.

## 2. Нормативные положения

1. Исправление начинается с зарегистрированного основания: противоречия, контрпримера, проваленной проверки, ошибки прогноза, нарушения ограничения, устаревшего входа или обнаруженной логической/вычислительной ошибки.
2. Error signal не тождественен подтверждённой ошибке; сигнал, локализация, диагноз, исправление и проверка — разные стадии.
3. Исходная версия вывода и трассы неизменяема. Исправление создаёт новую связанную версию; история не перезаписывается.
4. Пересмотр минимален только в пределах доказанного воздействия. Если дефект затрагивает общий корень зависимостей, пересматриваются все зависимые выводы.
5. Каждая изменённая предпосылка, процедура, метод или представление имеет явную причину, provenance и критерий проверки.
6. Альтернативные диагнозы сохраняются до получения различающего свидетельства; обязательно рассматривается ошибка измерения/верификатора и вариант отсутствия ошибки, если это правдоподобно.
7. Каждая альтернатива получает проверяемые предсказания и условия опровержения до оценки тестовых результатов.
8. Независимость верификаторов — свойство происхождения данных, кода, моделей и допущений, а не различие формулировок.
9. Уверенность в существовании ошибки, локализации, диагнозе, исправлении, независимости проверки и переносимости оценивается отдельно.
10. Отрицательные результаты, контрпримеры и отвергнутые альтернативы сохраняются.
11. Продолжение требует ожидаемой ценности дополнительной информации/вычисления, ресурсов и безопасных условий. Остановка, отсрочка и эскалация — штатные исходы.
12. Обучение оформляется предложением каноническому владельцу. Автоматическое изменение знаний, кода, алгоритмов, политик или архитектуры запрещено.

## 3. Термины и статусы

**ReasoningTraceVersion** — неизменяемая версия цепочки: cycle_id, goal, контекст, предпосылки, правила вывода, промежуточные значения, методы, источники, ограничения, проверки, вывод, время и provenance.

**ClaimNode** — типизированное утверждение с содержанием, областью действия, временной областью, эпистемическим статусом, provenance, версией и отношениями поддержки/опровержения.

**AssumptionRecord** — явное допущение с источником, областью, основанием, способом проверки, зависимыми узлами и условиями опровержения.

**ErrorSignal** — сигнал возможного сбоя: тип, время, источник, затронутый объект, ожидаемое условие, серьёзность, достоверность и статус расследования.

**ErrorDiagnosis** — проверяемое объяснение механизма ошибки; не тождественно симптому и остаётся гипотезой до проверки.

**RevisionCandidate** — альтернативная реконструкция предпосылки, правила, метода, модели или представления с прогнозами, критериями, затратами и обратимостью.

**CorrectionCase** — пакет исходной трассы, сигналов, диагнозов, альтернатив, проверок, возражений, handoff и closure.

**NegativeResult** — результат, не подтвердивший гипотезу, вместе с протоколом, причинами неинформативности и пределами интерпретации.

**StoppingRecord** — основание остановки/отсрочки/эскалации, ожидаемая ценность информации, затраты, риск, остаточная неопределённость и условия возобновления.

**LearningProposal** — предложение изменения, а не само изменение.

Эпистемические статусы: OBSERVED, REPORTED, DERIVED, INFERRED, HYPOTHESIZED, PREDICTED, SIMULATED, INSTRUCTED, UNKNOWN, DISPUTED, EXPIRED, REFUTED, SUPERSEDED. Статусы correction case: DETECTED, TRIAGED, LOCALIZED, DIAGNOSED, CANDIDATES_READY, VERIFYING, ACCEPTED, REJECTED, INCONCLUSIVE, DEFERRED, ESCALATED, CLOSED. Статус исправления не заменяет эпистемический статус утверждения.

## 4. Объекты и контракты данных

### 4.1 ReasoningTraceVersion
`trace_id`, `trace_version_id`, `cycle_id`, `parent_trace_version_id`, `goal_ref`, `scope_ref`, `context_snapshot_ref`, `premise_refs[]`, `inference_step_refs[]`, `method_refs[]`, `intermediate_result_refs[]`, `conclusion_ref`, `verification_refs[]`, `uncertainty_profile_ref`, `created_at`, `valid_time`, `recorded_time`, `content_digest`, `provenance_ref`.

### 4.2 ErrorSignal
`signal_id`, `cycle_id`, `trace_version_id`, `signal_type`, `source_ref`, `detected_at`, `affected_node_refs[]`, `observed_symptom`, `expected_condition`, `severity`, `signal_reliability`, `measurement_quality_ref`, `status`, `privacy_label`.

### 4.3 ErrorDiagnosis
`diagnosis_id`, `signal_id`, `candidate_cause_type`, `cause_node_refs[]`, `causal_chain_ref`, `supporting_evidence_refs[]`, `contradicting_evidence_refs[]`, `alternative_diagnoses[]`, `confidence_method_ref`, `confidence_value`, `known_unknowns[]`, `diagnosed_by_process_ref`, `review_status`.

### 4.4 RevisionCandidate
`candidate_id`, `correction_case_id`, `revision_scope`, `changed_assumption_refs[]`, `changed_method_ref`, `changed_representation_ref`, `preserved_node_refs[]`, `affected_descendant_refs[]`, `predictions[]`, `falsification_criteria[]`, `test_plan_ref`, `resource_estimate_ref`, `reversibility`, `provenance_ref`.

### 4.5 CorrectionDecision and StoppingRecord
CorrectionDecision содержит исход, точную версию candidate, evidence bundle, полномочие/владельца, критерии, время и scope. StoppingRecord содержит открытые вопросы, ожидаемую ценность информации, затраты, риск, дедлайн, marginal progress, unresolved uncertainty, правило остановки, handoff и restart conditions.

Все записи сохраняют исходные входы, нормализованные формы, версии методов, timestamps, privacy/licence labels, provenance и integrity metadata. Отсутствующее значение обозначается UNKNOWN/NOT_AVAILABLE, а не заполняется догадкой.

## 5. Таксономия ошибок

Различать как минимум: provenance/source error (ложная атрибуция, устаревший источник, дубликат, мнимая независимость); perception/measurement error (сенсор, транскрипция, калибровка, выборка, пропуск); semantic error (неоднозначность, collision сущностей, scope drift, category mismatch); premise error (ложное, устаревшее, скрытое или чрезмерно обобщённое допущение); logical error (невалидная импликация, кванторы, противоречие, пропущенный случай); mathematical/computational error (арифметика, знак, размерность, точность, overflow, сложность, расхождение алгоритма и реализации); causal error (confounding, reverse causality, selection bias, post-treatment conditioning); model error (структура, параметры, domain shift, boundary conditions); temporal error (порядок, интервалы, stale state, timezone); procedural error (пропущенная предпосылка метода, неверный протокол); coordination error (устаревший контекст, потерянная передача, неверный владелец); evaluation error (неподходящая метрика, leakage, зависимый тест); explanation error (вывод сильнее доказательств, пропущены ограничения).

Один симптом может иметь несколько причин; одна причина — затронуть много потомков. Диагноз остаётся множеством кандидатов, пока различающее свидетельство не оправдает сужение.

## 6. Рекурсивный протокол самокоррекции

1. **Capture:** зафиксировать ссылки на исходную трассу, входной snapshot, методы и outputs.
2. **Detect:** зарегистрировать ErrorSignal, не утверждая причину.
3. **Triage:** оценить последствия, срочность, scope, safety и downstream exposure.
4. **Localize:** пройти dependency graph от неуспешного вывода назад к минимальному обоснованному подграфу.
5. **Replay:** воспроизвести исходное рассуждение с исходными inputs и versioned methods, отдельно отметить изменения среды.
6. **Diagnose:** перечислить правдоподобные причины, альтернативные диагнозы и недостающие наблюдения.
7. **Generate:** сформировать несколько RevisionCandidate, включая null/no-change при необходимости.
8. **Predict:** получить ожидаемые следствия каждого кандидата и различающие наблюдения.
9. **Verify:** выбрать независимые проверки по типу утверждения и риску; сохранить неудачные попытки.
10. **Compare:** сравнить evidence fit, validity, coverage, complexity, robustness, reversibility, cost, risk и provenance без сокрытия trade-offs в одном числе.
11. **Decide:** принять, отклонить, отложить, эскалировать или признать inconclusive в рамках полномочий.
12. **Propagate:** классифицировать потомков как current, stale, invalidated, unknown-impact или requiring revalidation.
13. **Calibrate:** сравнить предсказания проверок с исходами; подготовить калибровочные данные.
14. **Learn by proposal:** направить повторно используемый урок каноническому владельцу.
15. **Close:** записать residual uncertainty, stop reason, restart conditions и сохранить артефакты.

Рекурсивная глубина ограничивается бюджетом цикла, дедлайном, максимальной глубиной revision, safety policy и diminishing expected value. Достижение лимита даёт PARTIAL/INCONCLUSIVE, а не фиктивную окончательность.

## 7. Граф зависимостей и семантика инвалидации

Для каждой версии трассы строится направленный граф. Узлы: premises, definitions, transformations, methods, intermediate claims, computations, evidence, conclusions. Рёбра: SUPPORTS, DERIVED_FROM, USES_METHOD, ASSUMES, CONTRADICTS, TESTS, REPLACES, SUPERSEDES, DEPENDS_ON, REQUIRES_REVALIDATION.

Потомки изменённого узла классифицируются:
- UNAFFECTED — пути зависимости нет;
- AFFECTED_REQUIRES_RECHECK — путь есть, но валидность ещё может сохраниться;
- INVALIDATED — обязательная предпосылка/метод доказанно недействительны;
- UNKNOWN_IMPACT — граф зависимостей неполон;
- REVALIDATED — потомок прошёл собственные критерии на новой lineage.

Вывод не может оставаться текущим VERIFIED, если upstream premise признана недействительной. Историческая проверка сохраняется как утверждение о прежнем наборе входов, а текущая валидность пересчитывается отдельно.

## 8. Альтернативы и критерии сравнения

Кандидаты могут изменять по одному допущению, методу, представлению, boundary condition или causal structure; многокомпонентные изменения допустимы при явном описании interaction effects. Null candidate обязателен к рассмотрению, если ошибка измерения, контекста или самого verifier правдоподобна. Для каждого кандидата заранее фиксируются предпосылки, predictions, falsification criteria, test data, resource cost, reversibility и область применимости.

Сравниваются раздельно: evidence fit, логическая валидность, эмпирическое предсказание, explanatory coverage, complexity, число допущений, устойчивость к perturbation, переносимость, обратимость, стоимость, риск и provenance quality. Веса/пороги объявляются до проверки, когда это возможно. Произвольная confidence или непрозрачный aggregate score не допускаются.

## 9. Независимая проверка

Методы: formal proof/checking, независимый арифметический пересчёт, dimensional analysis, alternative algorithm, независимая реализация, held-out test data, source-document inspection, controlled experiment, replication, expert review, adversarial counterexample search. Выбор зависит от claim type и consequence of error.

Независимость — provenance property. Фиксируются общие модели, генераторы, код, датасеты, авторы, допущения, training corpora, измерительные приборы и upstream sources. Проверка может быть независимой по реализации, но зависимой по данным; измерения независимости указываются отдельно. Разные формулировки не являются независимой проверкой.

## 10. Метар рассуждение, уверенность и калибровка

Раздельно оцениваются: вероятность наличия ошибки; точность локализации; правильность диагноза; правильность candidate; независимость проверки; переносимость. Уверенность должна ссылаться на метод, домен/популяцию калибровки, размер выборки и ограничения. Self-reported confidence не является ground truth.

В зависимости от задачи применяются reliability diagrams, Brier score, log score, calibration slope/intercept, selective risk/coverage, false discovery rate или предметные error rates. Метрики не считаются взаимозаменяемыми. Малые выборки и distribution shift требуют интервалов неопределённости и caveats. Данные для настройки не объявляются независимой валидацией без разделения.

## 11. Обучение и каноническое владение

Correction case может породить: эпизодический урок → AL-557; долговременное утверждение/источник → AL-538; поправку модели мира → AL-550; семантическое различие → AL-552; формальный метод/алгоритм → AL-553; научные данные/метод → AL-554; урок внимания/ресурсов → AL-559. Пакет содержит исходную и исправленную трассы, provenance, контрпримеры, отрицательные результаты, scope, failure modes, независимую проверку, калибровку, proposed change, owner, acceptance tests и rollback plan. Владелец может принять, отклонить, запросить доказательства или отложить. Молчание не означает принятие.

## 12. Продолжение, остановка, отсрочка и эскалация

Продолжать можно, если существует различающий тест, ожидаемая ценность информации превышает стоимость, бюджет/дедлайн позволяют, а риск контролируется. Остановить, если критерии выполнены; нет полезного различающего действия; marginal value неположительна; достигнут лимит; повторные итерации не дают измеримого прогресса; либо safety/policy блокирует продолжение. Отложить — если ожидается недостающий вход. Эскалировать — если полномочия, доменная экспертиза, последствия или интерпретация политики выходят за границы процесса.

Остановка не означает уверенность. Closure указывает residual uncertainty, альтернативы, непроверенные утверждения и условия повторного открытия. Новое свидетельство создаёт связанную новую case/trace version, а не переписывает закрытую запись.

## 13. Безопасность и отказоустойчивость

Провалившийся candidate изолируется от канонической памяти и состояния реального мира. Симуляции остаются SIMULATED. Предложения не исполняются автоматически. Внешние действия, управление устройствами, финансовые операции, удаление данных, изменение прав и кода требуют отдельного владельца полномочий и explicit execution contract. После interruption восстановление допускается только после проверки lineage, freshness, policy version, authority, resource budget и integrity.

## 14. Сорок процедур

**AL561.01 — Trace capture.** Зафиксировать точную трассу, входы, контекст, outputs, версии методов и content digest; не восстанавливать отсутствующую историю как наблюдение.

**AL561.02 — Error signal registration.** Зарегистрировать типизированный сигнал с trigger, source, timestamp, affected claim и expected condition; отделить надёжность сигнала от уверенности диагноза.

**AL561.03 — Error triage.** Оценить последствия, срочность, scope, downstream exposure, reversibility и safety; при необходимости приостановить опасное повторное использование.

**AL561.04 — Error taxonomy assignment.** Назначить один или несколько классов ошибок, сохранив конкурирующие классификации.

**AL561.05 — Dependency graph extraction.** Построить граф зависимостей от предпосылок до вывода; неполные рёбра отметить явно.

**AL561.06 — Backward localization.** Идти от неуспешного вывода к upstream узлам, исследуя минимальный подграф без преждевременного выбора причины.

**AL561.07 — Forward impact analysis.** Перечислить потомков и внешние артефакты, классифицировать их текущую валидность.

**AL561.08 — Original derivation replay.** Повторить исходный вывод с теми же входами и версией метода; отличить сбой воспроизведения от изменения среды.

**AL561.09 — Premise audit.** Проверить истинностный статус, provenance, временную область, определения, скрытые допущения, выборку и применимость.

**AL561.10 — Assumption disclosure.** Преобразовать неявные допущения в типизированные записи с областью, основанием, зависимостями и условиями опровержения.

**AL561.11 — Semantic and scope audit.** Проверить смысл терминов, идентичность сущностей, кванторы, единицы, категории, контекст и scope drift.

**AL561.12 — Logical validity audit.** Восстановить правила вывода, кванторные переходы, полноту случаев и обработку противоречий.

**AL561.13 — Mathematical and dimensional audit.** Независимо пересчитать значения; проверить единицы, знаки, границы, точность, overflow и предпосылки алгоритма.

**AL561.14 — Causal diagnosis audit.** Проверить confounding, reverse causality, selection, временной порядок, интервенции и альтернативные causal graphs.

**AL561.15 — Model adequacy audit.** Проверить структурные допущения, неопределённость параметров, boundary conditions, domain shift и соответствие домену.

**AL561.16 — Measurement and source audit.** Проверить калибровку, пропуски, транскрипцию, provenance, зависимость источников, актуальность и data leakage.

**AL561.17 — Diagnosis branching.** Сохранять несколько диагнозов, включая verifier failure и measurement artifact, пока не появится различающее свидетельство.

**AL561.18 — Counterexample construction.** Искать boundary cases, adversarial inputs, контрпримеры и минимальные failing examples.

**AL561.19 — Revision scope selection.** Выбрать минимальный оправданный scope и расширить его при обнаружении более широкого воздействия.

**AL561.20 — Candidate generation.** Создать альтернативные исправления предпосылок, методов, представлений или causal structure; включить null candidate.

**AL561.21 — Candidate prediction.** До тестов вывести проверяемые предсказания и ожидаемые наблюдения каждого кандидата.

**AL561.22 — Falsification criterion design.** Определить условия отклонения каждого кандидата; исключить post-hoc изменение критериев.

**AL561.23 — Verification method selection.** Выбрать формальную, вычислительную, эмпирическую, документальную, размерностную, репликационную или экспертную проверку.

**AL561.24 — Verification independence audit.** Сопоставить общие данные, код, модели, допущения, авторов и upstream sources; указывать частичную независимость.

**AL561.25 — Independent recomputation.** Пересчитать результат и сравнить промежуточные значения, а не только финальный ответ.

**AL561.26 — Adversarial review.** Пытаться опровергнуть лучший candidate контрпримерами, границами и альтернативными объяснениями.

**AL561.27 — Candidate comparison.** Сравнить evidence fit, validity, coverage, robustness, complexity, cost, reversibility и risk раздельно.

**AL561.28 — Correction decision gate.** Принять, отклонить, отложить, эскалировать или признать inconclusive по объявленным критериям и полномочиям.

**AL561.29 — Descendant invalidation.** Пометить потомков current, recheck-required, invalidated, unknown-impact или revalidated; не обновлять молча.

**AL561.30 — Recursive depth control.** Ограничить глубину, время, ресурсы и safety; при достижении лимита вернуть partial state.

**AL561.31 — Confidence decomposition.** Оценивать error existence, localization, diagnosis, candidate validity, independence и transferability отдельно.

**AL561.32 — Calibration evaluation.** Сопоставить прежнюю уверенность с outcomes на подходящих held-out данных; указать выборку и domain shift.

**AL561.33 — Negative-result preservation.** Сохранять неудачные тесты, отвергнутые кандидаты и inconclusive outcomes с протоколом и provenance.

**AL561.34 — Learning proposal assembly.** Сформировать evidence bundle: урок, контрпримеры, revised trace, tests, scope и rollback conditions.

**AL561.35 — Canonical owner routing.** Направить предложение владельцу и записать receipt, decision, rejection или запрос доказательств.

**AL561.36 — Stop/continue value assessment.** Оценить value of information, marginal progress, cost, deadline и risk; выбрать continue/stop/defer/escalate.

**AL561.37 — Escalation and human review.** Эскалировать high-consequence, authority-bound, unresolved или expertise-limited cases с evidence bundle.

**AL561.38 — Checkpoint and recovery.** Сохранить checkpoint; при resume проверить lineage, policy, context freshness, authority и integrity.

**AL561.39 — Correction case closure.** Закрыть с указанием accepted scope, rejected alternatives, unresolved issues, residual risk и reopening conditions.

**AL561.40 — Meta-quality audit.** Проверить, не внесла ли сама процедура коррекции ошибки detection, localization, diagnosis, verification, calibration или stopping.

## 15. Ключевые инварианты

- Исходная трасса неизменяема; коррекция создаёт связанную версию.
- Сигнал не равен диагнозу; диагноз не равен исправлению; исправление не является разрешением.
- Каждый изменённый узел имеет provenance и причину изменения.
- Все зависимые выводы получают явный статус валидности.
- Candidate не проверяет сам себя через собственный генератор или общие скрытые допущения.
- Симуляция и counterfactual не становятся реальным наблюдением.
- Confidence имеет метод и калибровочный контекст.
- Отрицательные результаты и отвергнутые варианты остаются доступны.
- Остановка фиксирует остаточную неопределённость и условия reopening.
- Канонические владельцы сохраняют право записи в своих областях.
- L1-спецификация не означает runtime implementation или выполненные тесты.

## 16. Пятнадцать read-only views

1. **V561_TRACE_LINEAGE** — версии трасс, parentage, digests и provenance.
2. **V561_ERROR_SIGNAL_QUEUE** — сигналы по severity, reliability, status и affected cycle.
3. **V561_DEPENDENCY_IMPACT** — затронутые узлы, потомки и validity classification.
4. **V561_DIAGNOSIS_ALTERNATIVES** — конкурирующие причины и supporting/contradicting evidence.
5. **V561_ASSUMPTION_REGISTER** — допущения, scope, falsifiers и dependent claims.
6. **V561_REVISION_CANDIDATES** — версии candidates, changed/preserved nodes и test criteria.
7. **V561_VERIFICATION_MATRIX** — методы, независимость, outcomes и evidence.
8. **V561_COUNTEREXAMPLE_LEDGER** — контрпримеры, минимальные failing cases и boundary conditions.
9. **V561_NEGATIVE_RESULTS** — rejected, failed и inconclusive tests с provenance.
10. **V561_CONFIDENCE_CALIBRATION** — confidence dimensions, outcomes, sample sizes и calibration measures.
11. **V561_RECURSION_BUDGET** — revision depth, elapsed effort, resource budget и marginal progress.
12. **V561_STOPPING_DECISIONS** — stop/continue/defer/escalate, rationale и restart conditions.
13. **V561_CANONICAL_HANDOFFS** — learning proposals, owner receipts и dispositions.
14. **V561_INVALIDATION_PROPAGATION** — stale, invalidated и revalidated descendants.
15. **V561_CORRECTION_CASE_AUDIT** — completeness, unresolved objections, residual risk и closure state.

Все представления read-only. Они не изменяют canonical records, не разрешают действия, не подавляют противоречия и не повышают гипотезы до фактов.

## 17. Критерии приёмки и метрики качества

Correction case принимается только если исходное свидетельство сохранено; signal отделён от diagnosis; dependency impact перечислен; alternatives и falsifiers явны; provenance и независимость verification описаны; неудачные попытки сохранены; decision authority валиден; downstream claims помечены; residual uncertainty и stopping rationale видимы. Числовой score не заменяет эти условия.

Потенциальные метрики: detection precision/recall при наличии размеченных случаев; localization accuracy; diagnosis top-k coverage; correction success и regression rate; time/resource cost; independent-verification coverage; calibration error; unresolved contradiction rate; false invalidation rate; stale-descendant exposure; stopping-decision regret. Для каждой метрики обязательны denominator, sampling frame и evaluation split. До исполнения измерения не заявляются.

## 18. Граница верификации и non-goals

L1 documentary architecture only. Не заявляются исполняемый recursive reasoning engine, runtime self-awareness, сознание, субъективный опыт, автономное самоулучшение, автоматическая запись памяти, SQL migration, benchmark или CI workflow. EXP-561 содержит 120 сценариев NOT_STARTED. GitHub Actions workflow не добавляется. Симуляции изолированы; внешние действия остаются под AL-548 и explicit authorization. Это спецификация для проверяемых человеческих процедур и будущей реализации, а не доказательство, что они уже работают.

## 19. Интеграция и зависимости

AL-560 владеет сквозным циклом; AL-561 открывает correction cases внутри него и возвращает статусы, evidence и resource consumption. AL-556 предоставляет reasoning traces и inference semantics; AL-553 — формальные/математические методы; AL-550 — world-model revisions; AL-538/557 — память и опыт; AL-559 — attention/context/resources; AL-548 — authority. Отсутствующий upstream contract регистрируется как dependency gap, а не создаётся заново внутри AL-561.

## 20. Нормативное заключение

Единый разум пересматривает выводы, предпосылки и методы только через traceable, bounded, falsifiable и reviewable correction cases. Он сохраняет историю прежнего вывода, причины его получения, противоречия, проверенные альтернативы, неизвестное и владельца предлагаемого изменения. Способность сказать «пока неизвестно, почему это не сработало» и «доказательства не оправдывают ещё одну итерацию» — обязательное качество архитектуры.
