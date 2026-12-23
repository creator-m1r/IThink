# AL-AR04-509 — Протокол разрешения когнитивных неудач и маршрутизация корректирующих действий

**Версия:** 1.0. **Статус:** L1 — архитектурная спецификация и план документальной проверки; не реализация.  
**База:** AL-AR04-508, ветка `al-ar04-508-competence-envelope-transfer-readiness`.  
**Правило полноты:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурное решение:** AL-509 — координационный контракт диагностики и handoff. Он не дублирует причинные диагностические алгоритмы AL-145, outcome attribution AL-081/507, prediction-error decomposition AL-095, epistemic audit AL-131 или capability diagnostics AL-035.

## 1. Назначение

Единый цифровой мозг должен не только обнаруживать, что результат оказался неправильным, неполным, небезопасным или неожиданным. Он должен организовать доказательный путь от зарегистрированного отклонения к ограниченному, проверяемому корректирующему действию — и установить, действительно ли это действие устранило исходную причину, не создав более серьёзных последствий.

AL-509 отвечает на архитектурный вопрос: **как разные диагностические подсистемы передают результаты друг другу, как сохраняются конкурирующие объяснения, кто вправе принять решение об исправлении и по каким критериям можно считать инцидент разрешённым?**

AL-509 не является ещё одним fault-localization engine. Он координирует диагностические записи, определяет полноту межмодульной передачи, разрешает canonical owner, отслеживает обязательства проверки и возвращает результат в существующие контуры обучения и памяти через их владельцев.

## 2. Главная граница ответственности

| Существующий владелец | Каноническая функция | Что делает AL-509 |
|---|---|---|
| AL-035 | самонаблюдение, capability diagnostics, диагностические исследования и предложения | принимает зарегистрированные диагностические эпизоды; возвращает unresolved obligations и evidence gaps |
| AL-081 | интеграция когнитивного outcome, error attribution, causal learning и controlled adaptation | использует его outcome/cause records; не повторяет цикл обучения и адаптации |
| AL-095 | prediction error, surprise, regime change и model revision evidence | использует классифицированные discrepancy records; не становится вторым detector |
| AL-131 | knowledge claim audit, contradiction/error localization и governed belief revision | направляет knowledge-level correction request; не переписывает claims |
| AL-145 | причинная локализация fault, contribution analysis, repair proposal и repair verification | использует его causal diagnosis/repair record; не создаёт альтернативный fault-localization algorithm |
| AL-507 | matched forecast/outcome, attribution and calibration evidence | использует только квалифицированные пары и их ограничения |
| AL-508 | competence dossiers, prerequisite gaps, performance/applicability envelope and transfer readiness | получает/передаёт scoped competence evidence и не меняет его статус |
| AL-034 | continual learning, candidate model update, validation, approval, deployment, monitoring, rollback | принимает model/skill correction proposals и единолично управляет update lifecycle |
| AL-105 | confidence calibration and metacognitive control | получает diagnostic mismatch evidence; сохраняет calibration authority |
| AL-214 | learner state, learning trajectory, mastery/progression | принимает learning gap handoff; сохраняет учебную траекторию |
| AL-033 | policy governance and policy changes | принимает policy-related requests; AL-509 не изменяет policy |
| AL-073 | runtime execution and Cognitive Identity | принимает runtime-level defects через свои contracts; AL-509 не выполняет runtime actions |
| AL-046 / AL-434 | resource portfolio and physical capacity/telemetry | поставляют resource evidence; не заменяются диагностическим предположением |

Если существующий документ уже определяет алгоритм, объект, статус, метрику или write authority, AL-509 обязан ссылаться на него. Новая проекция не создаёт вторую каноническую запись. Ссылка не означает, что соответствующая ветка уже слита.

## 3. Терминология

- **Failure:** наблюдаемое несоответствие фактического результата действительному критерию.
- **Deviation:** расхождение, которое ещё не обязательно является failure.
- **Symptom:** наблюдаемый признак; не обязательно место возникновения дефекта.
- **Fault/defect:** локализованное состояние или механизм, способный вызвать failure.
- **Trigger:** условие, запускающее проявление дефекта.
- **Proximate cause:** ближайший причинный механизм, непосредственно связанный с исходом.
- **Contributing condition:** условие, изменяющее вероятность или тяжесть failure.
- **Latent systemic condition:** скрытая системная предпосылка, которая могла существовать до конкретного эпизода.
- **Propagation path:** причинная последовательность от источника до наблюдаемого симптома.
- **Detection failure:** причина, по которой дефект не был замечен раньше или был неверно классифицирован.
- **Diagnostic hypothesis:** проверяемое объяснение с predicted observations и falsification conditions.
- **Diagnostic sufficiency:** достаточность свидетельств для конкретного решения, не равная абсолютной истинности.
- **Correction request:** пакет требований, передаваемый каноническому владельцу.
- **Corrective action:** действие, разрешённое и выполненное владельцем.
- **Effectiveness verification:** независимая проверка достижения исходного критерия после коррекции.
- **Residual risk:** риск, остающийся после исправления.
- **Recurrence:** повторное проявление того же или причинно связанного отказа.
- **Unresolved obligation:** вопрос, проверка или ограничение, которые остаются открытыми.

Нельзя отождествлять: симптом и причину; место обнаружения и место возникновения; корреляцию и причинность; fault и failure; исправление и обучение; изменение метрики и устранение дефекта; завершение команды и достижение цели; успешный тест и отсутствие регрессии; root cause и единственную причину; закрытие тикета и доказанную эффективность исправления.

## 4. Диагностический пакет

Каждый пакет должен включать:

1. immutable `diagnostic_case_id`, исходный `episode_id`, parent/related case refs;
2. source owner, source record revision, event time, observation time, ingestion time и diagnosis time;
3. первоначальный criterion, его версию, происхождение и условия применимости;
4. expected state, observed state, deviation vector, tolerance и measurement units;
5. трассу, execution steps, context snapshot, missing intervals и reconstruction markers;
6. model/runtime/tool/data/evaluator/rubric versions;
7. environment, resource envelope, autonomy, external dependencies и policy context;
8. provenance, source independence, integrity checks, permissions и evidence transformations;
9. symptom list и first observed deviation;
10. конкурирующие causal hypotheses с predicted observations, falsifiers и uncertainty;
11. contribution structure: necessary, sufficient, jointly sufficient, facilitating, inhibiting, unknown;
12. known-good, known-bad, control, negative, counterexample and near-miss references;
13. diagnostic tests, expected information gain, cost, risk, actual outcome и evaluator;
14. causal identifiability state и residual uncertainty;
15. canonical owner, correction request, approval state и rollback obligations;
16. original acceptance criteria, regression suite, post-correction evidence;
17. recurrence triggers, unresolved obligations, reviewer receipts и audit lineage.

Пакет — агрегированная read/coordination record. Источники остаются каноническими у своих владельцев; первичные события не переписываются.

## 5. Причинная дисциплина

### 5.1. Причинные уровни

Диагностический процесс обязан различать:
- initiating trigger;
- local fault/mechanism;
- enabling condition;
- contributing factor;
- propagation edge;
- system-level latent condition;
- observation/measurement artifact;
- failure to detect or contain;
- downstream consequence.

Эти уровни могут быть распределены между несколькими компонентами и временными интервалами.

### 5.2. Конкурирующие гипотезы

Гипотеза не может быть единственным вариантом только потому, что она появилась первой. Для каждой гипотезы фиксируются: scope, prior basis, supporting evidence, contradicting evidence, predicted observations, falsification test, confounders, causal assumptions, confidence/uncertainty owner и decision relevance.

### 5.3. Множественные причины

Модель допускает:
- одну необходимую причину;
- несколько совместно необходимых причин;
- независимые альтернативные причины;
- усиливающие факторы;
- цепочку propagation;
- несколько независимых дефектов;
- общую скрытую причину для нескольких симптомов;
- несколько симптомов от одного дефекта;
- неопределённую причинную структуру.

Нельзя навязывать single-root-cause объяснение, если наблюдения допускают множественные причины.

### 5.4. Доказательность

Временное предшествование и корреляция — полезные ограничения, но не достаточное доказательство причинности. Feature importance, attention weights, verbal self-explanation и post-hoc rationale не считаются сами по себе причинной интервенцией. Симуляция, replay, ablation, sandbox experiment и реальное вмешательство имеют разные evidential status; они не взаимозаменяемы.

## 6. Модель диагностических состояний

- `RECEIVED` — пакет получен.
- `INTEGRITY_CHECK_PENDING` — проверка происхождения/целостности не завершена.
- `CONTEXT_INCOMPLETE` — критический контекст отсутствует.
- `CLASSIFICATION_PENDING` — домен/тип отклонения не разрешён.
- `HYPOTHESES_OPEN` — конкурирующие гипотезы сформированы.
- `EVIDENCE_COLLECTION` — собираются различающие свидетельства.
- `CAUSALITY_UNIDENTIFIABLE` — доступные данные не позволяют различить причины.
- `DIAGNOSTICALLY_SUFFICIENT` — достаточно оснований для конкретного scoped handoff.
- `OWNER_ROUTING_PENDING` — canonical owner не подтверждён.
- `CORRECTION_REQUESTED` — передан correction request.
- `OWNER_ACTION_PENDING` — ожидается решение/действие владельца.
- `VERIFICATION_PENDING` — исходная проверка после действия не завершена.
- `VERIFIED_RESOLVED` — критерии закрытия доказательно выполнены в declared scope.
- `PARTIALLY_RESOLVED` — часть обязательств закрыта, часть остаётся открытой.
- `UNRESOLVED` — причина или исправление не подтверждены.
- `REOPENED` — поступило новое противоречие, повторный отказ или late evidence.
- `BLOCKED_BY_GOVERNANCE` — требуется approval/authorization.
- `CLOSED_WITH_RESIDUAL_RISK` — закрытие допустимо только при явном принятии остаточного риска уполномоченным владельцем.

Состояния не являются линейной лестницей. Каждое изменение сопровождается actor/owner, timestamp, reason, evidence refs и previous state. Закрытие не стирает историю.

## 7. Протокол диагностического разрешения

1. Получить исходный эпизод и зафиксировать immutable reference.
2. Проверить критерий, по которому результат признан отклонением.
3. Разделить symptom, detection point, candidate fault location и causal claim.
4. Проверить качество наблюдений, временную последовательность и provenance.
5. Сформировать context snapshot и отметить missing data.
6. Сопоставить existing owner records и не запускать дублирующие диагностики.
7. Построить список competing hypotheses и их falsification conditions.
8. Проверить alternative causes, confounders и multi-cause structure.
9. Определить causal identifiability и диагностическую достаточность для конкретного решения.
10. Выбрать минимальный различающий тест с учётом VOI, EVC, затрат, риска и полномочий.
11. Провести только разрешённую проверку; сохранить test design до результата.
12. Сопоставить predicted observations с actual observations.
13. Обновить статусы гипотез, сохранив отвергнутые версии и причины.
14. Выбрать canonical owner по природе корректируемого объекта.
15. Передать scoped correction request и acceptance/rollback obligations.
16. Дождаться owner receipt и результата управляемого действия.
17. Проверить исходный criterion, regression suite, side effects и residual risk.
18. Закрыть только доказательно выполненные obligations; иначе оставить partial/unresolved/reopen state.
19. Передать outcome и diagnostic learning evidence существующим владельцам AL-081/095/131/145/034/508.
20. Сохранить полный audit trail для повторного воспроизведения.

## 8. Процедурный каталог AL509.01–AL509.32

### AL509.01 — Приём диагностического события — Intake
Принимает ссылку на failure/deviation episode от AL-035, AL-081, AL-095, AL-131 или AL-145. Первичный владелец и исходный episode_id сохраняются.

### AL509.02 — Проверка критерия отказа — Intake
Проверяет, существовал ли до результата проверяемый success criterion, acceptance threshold, invariant или obligation. Постфактум придуманный критерий маркируется как exploratory.

### AL509.03 — Разделение симптома и дефекта — Intake
Фиксирует наблюдаемый симптом отдельно от предполагаемого места возникновения и причинного механизма.

### AL509.04 — Проверка временной последовательности — Intake
Сопоставляет event time, observation time, ingestion time и diagnosis time; позднее свидетельство не переписывает состояние знания в прошлом.

### AL509.05 — Проверка целостности трассы — Intake
Определяет completeness, missing intervals, sampling, clock uncertainty, dropped events, truncation и reconstruction flags.

### AL509.06 — Проверка provenance и доверия — Intake
Проверяет source identity, transformation lineage, evaluator, permissions, integrity и зависимости источников.

### AL509.07 — Нормализация диагностического контекста — Intake
Формирует context snapshot: task, goal, constraints, tools, versions, model, memory, resource budget, autonomy, environment и policy.

### AL509.08 — Дедупликация инцидентов — Intake
Связывает повторные наблюдения одного инцидента, но не сливает разные эпизоды без явной причинной связи.

### AL509.09 — Классификация области дефекта — Classification
Маршрутизирует в knowledge, representation, inference, planning, attention, memory, tool, execution, measurement, evaluator, environment, resource или governance domain.

### AL509.10 — Разделение ошибки модели и ошибки измерения — Classification
Проверяет, не создан ли apparent failure дефектным сенсором, evaluator, rubric, parser, timestamp, logging или selection process.

### AL509.11 — Проверка корректности задачи — Classification
Проверяет ambiguity, conflicting requirements, invalid premises, underspecification, changed criteria и невозможные ограничения.

### AL509.12 — Разделение локального и системного масштаба — Classification
Оценивает, относится ли дефект к одному шагу, компоненту, цепочке, классу задач или распределению; масштаб остаётся provisional.

### AL509.13 — Формирование конкурирующих гипотез — Hypotheses
Создаёт набор mutually distinguishable cause hypotheses с predicted observations, scope и explicit falsifiers.

### AL509.14 — Разделение причинных уровней — Hypotheses
Различает trigger, proximate cause, contributing condition, latent systemic condition, propagation mechanism и detection failure.

### AL509.15 — Модель вклада нескольких причин — Hypotheses
Допускает несколько совместно необходимых, достаточных или усиливающих причин; запрещает навязывать единственную причину.

### AL509.16 — Проверка альтернативных объяснений — Hypotheses
Ищет confounders, common causes, selection bias, reverse causality, coincidence и unobserved variables.

### AL509.17 — Градация диагностического статуса — Hypotheses
Различает observed, supported, probable, plausible, contradicted, falsified и unresolved; статус связан с критериями и evidence.

### AL509.18 — Проверка причинной идентифицируемости — Hypotheses
Указывает, позволяют ли наблюдения отличить гипотезы; correlation, temporal precedence и feature attribution сами по себе не доказывают cause.

### AL509.19 — Выбор различающего теста — Tests
Выбирает тест с наибольшей ожидаемой диагностической ценностью при допустимых затратах и риске; приоритет у тестов, различающих конкурирующие гипотезы.

### AL509.20 — Контрфактическая проверка — Tests
Формулирует what-if prediction и необходимые предпосылки; симуляционный контрфакт не маркируется как фактическая интервенция.

### AL509.21 — Безопасная интервенция — Tests
Передаёт потенциальную интервенцию соответствующему authorization owner; без разрешения допускаются только offline analysis или sandbox.

### AL509.22 — Контрольные и отрицательные случаи — Tests
Включает successful controls, failure controls, near misses, counterexamples и adversarial cases; не выбирает только подтверждающие примеры.

### AL509.23 — Остановка диагностики — Tests
Останавливает дальнейший поиск при достаточном различении для текущего решения, отрицательном EVC, исчерпании бюджета или запрете; сохраняет unresolved causes.

### AL509.24 — Разрешение канонического владельца — Routing
Маршрутизирует исправление в уже существующий owner: knowledge revision, competence, learning, model, tool, runtime, policy, environment или measurement.

### AL509.25 — Формирование correction request — Routing
Передаёт owner scoped problem statement, evidence, causal graph, uncertainty, proposed options, expected side effects, acceptance tests и rollback conditions.

### AL509.26 — Разделение исправления и обучения — Routing
Определяет, требуется ли исправить единичный дефект, изменить knowledge claim, обучить навык, обновить модель, улучшить инструмент или изменить внешнюю среду.

### AL509.27 — Запрет самовольного исправления — Routing
AL-509 не редактирует активные знания, модель, политику, runtime, инструменты или внешние системы; он создаёт диагностический пакет и handoff.

### AL509.28 — Проверка исходного критерия — Verification
После owner action повторно применяет исходный заранее зафиксированный критерий, не заменяя его более удобным.

### AL509.29 — Регрессионная проверка — Verification
Проверяет known-good cases, adjacent cases, edge cases, invariants, safety properties и исходный competence envelope.

### AL509.30 — Проверка причинного эффекта исправления — Verification
Разделяет корреляцию после исправления и причинное подтверждение; учитывает concurrent changes, regression, delayed effects и альтернативные объяснения.

### AL509.31 — Закрытие или повторное открытие — Verification
Закрывает только подтверждённые обязательства; reopen при recurrence, new counterexample, changed environment, late evidence или failed regression.

### AL509.32 — Аудит диагностического решения — Governance
Сохраняет версии, доказательства, гипотезы, тесты, owner receipt, rejected options, uncertainty, unresolved obligations и human approvals.

## 9. Canonical owner routing matrix

| Диагностический результат | Канонический получатель | AL-509 передаёт |
|---|---|---|
| неверное/противоречивое знание | AL-131; интеграция self-model через AL-435 | claim refs, contradiction, source lineage, revision proposal |
| ошибка прогноза/неожиданность | AL-095 + evidence from AL-507 | matched forecast/outcome, horizon, discrepancy class candidate |
| fault в цепочке исполнения/инструменте | AL-145; runtime/tool owner | trace, first divergence, competing causes, reproducible test |
| ошибка когнитивного outcome/адаптации | AL-081 | episode, causal evidence, learning/behavioral outcome |
| компетентность не подтверждена | AL-508 | competence atom, scope, negative evidence, missing prerequisites |
| пробел требует обучения | AL-214 | learning gap, baseline, prerequisite evidence, assessment request |
| изменение модели/навыка | AL-034 | candidate dossier, holdout, regression, rollback and provenance |
| неверная confidence/calibration | AL-105 | proposition-bound mismatch evidence and cohort context |
| ресурсная недостаточность | AL-046 / AL-434 / AL-045 | measured capacity, requested budget, shortfall and uncertainty |
| policy/permission violation | AL-033 / authorized governance owner | policy ref, attempted operation, effect and containment status |
| ошибка измерения/evaluator | canonical measurement/evaluator owner | raw observations, rubric version, calibration and independence checks |
| environmental shift | environment/domain owner + AL-095/508 as relevant | context delta, shift evidence, applicability boundary |

Если случай затрагивает несколько owners, создаётся один parent case с отдельными owner-specific child obligations. Каждый owner меняет только собственную каноническую область.

## 10. Correction request contract

Correction request включает: case ID; target owner; exact object/claim/component/version; problem statement; source evidence; competing hypotheses; diagnostic sufficiency; proposed correction options; prohibited side effects; required approvals; original acceptance criterion; regression and holdout suite; rollback/restore condition; monitoring window; unresolved uncertainty; owner receipt.

Request не является командой на выполнение. Получатель вправе reject, defer, request more evidence или propose alternative correction. Rejection сохраняется с основанием; AL-509 не обходит owner decision.

## 11. Проверка эффективности

Исправление считается `VERIFIED_RESOLVED` только если:
- исходный критерий зафиксирован до correction и повторно применён без подмены;
- проверка проведена на заявленном scope;
- подтверждена целостность evaluator и evidence lineage;
- исходный дефект не воспроизводится в предусмотренных контрольных условиях;
- регрессии и побочные эффекты проверены;
- исходная компетентность/поведение не деградировали за пределами допустимых границ;
- известные альтернативные причины и residual risks отражены;
- независимость проверки достаточна для risk class;
- owner receipt и required approvals присутствуют;
- все незакрытые обязательства явно сохранены.

Единичный успешный повтор не доказывает устойчивость. Отсутствие повторения в коротком окне не доказывает, что латентная причина устранена. Для редких/дорогих событий применяются заранее определённые simulation, replay, stress, invariant и monitoring obligations; их доказательная сила указывается отдельно.

## 12. Защита от диагностического metric gaming

1. Не оптимизировать только число закрытых случаев.
2. Не считать уменьшение числа сообщений об ошибках уменьшением числа ошибок.
3. Не вознаграждать преждевременное присвоение root cause.
4. Не выбирать гипотезу по удобству исправления или доступности владельца.
5. Не удалять неудачные тесты, inconclusive outcomes и rejected hypotheses.
6. Не менять acceptance criteria после коррекции.
7. Не считать self-evaluation независимой верификацией.
8. Не считать regression suite успешным, если она не покрывает исходный failure mechanism.
9. Не превращать один локальный успех в универсальное исправление.
10. Не скрывать residual risk за статусом CLOSED.
11. Не считать отсутствие telemetry доказательством отсутствия дефекта.
12. Не допускать confirmation bias при выборе диагностических probes.

## 13. Метрики и оценка

Метрики раздельны: diagnostic localization accuracy; causal hypothesis calibration; false-root-cause rate; unresolved-case rate; multi-cause recall; time-to-diagnostic-sufficiency; test discrimination value; cost/risk per diagnostic step; correction acceptance/rejection; recurrence rate; regression rate; side-effect rate; independent verification coverage; reopened-case rate; evidence completeness; owner-routing accuracy.

Ни одна агрегированная метрика не компенсирует критическое нарушение safety, provenance, authorization или regression constraints. Метрики не являются reward target без anti-gaming review.

## 14. Зрелость

L0 — концепция. L1 — спецификации и ручной review. L2 — реализованные schemas/validators с тестами. L3 — независимая оценка на известных failure datasets и controlled fault injection. L4 — проверка на разных задачах, инструментах, версиях, нескольких и распределённых причинах. L5 — длительное мониторируемое использование с recurrence analysis, incident review, rollback и governance. Наличие документов не повышает зрелость автоматически.

## 15. Non-goals и запреты

AL-509 не создаёт новый fault-localization engine, causal graph authority, learning engine, self-model, skill registry, confidence estimator, policy engine, scheduler, runtime identity или repair executor. Не запускает внешние, физические, медицинские, инженерные или пользовательские действия. Не меняет знания, модели, политики, код или инструменты самостоятельно. Не добавляет SQL/runtime/CI/GitHub Actions. Не заявляет, что IThink уже диагностирует реальные причины, исправляет себя, обладает сознанием или достиг общечеловеческой компетентности.

**End of AL-AR04-509.**
