# AL-AR04-508 — Карта компетентности, границы применимости и готовность к переносу

**Версия:** 1.0. **Статус:** L1 — архитектурная спецификация и план документальной проверки; реализация, фактическая компетентность и эмпирическая эффективность не заявляются.  
**База:** AL-AR04-507 (ветка outcome-attribution-calibration-evidence-contracts). **Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная позиция:** AL-508 — межмодульный контракт представления и передачи evidence о компетентности. Это не второй self-model, learner, mastery estimator, confidence engine, skill registry или decision controller.

## 1. Назначение

Система должна отвечать не на расплывчатый вопрос «насколько я умна?», а на проверяемый вопрос: **какую конкретную операцию я способна выполнить, при каких условиях, с каким уровнем поддержки, на основании каких независимых свидетельств, с какими ограничениями и с какой неопределённостью?**

Компетентность не является единичным свойством. Она проявляется в конкретной задаче, домене, среде, наборе инструментов, уровне автономности, критерии качества и доступных ресурсах. Успешное решение одной задачи не доказывает владение всем классом задач. Правильный ответ не обязательно доказывает понимание; объяснение не доказывает способность исполнить; исполнение с подсказкой не доказывает самостоятельность; успешное обучение не доказывает сохранение; успех в исходном домене не доказывает перенос в новый домен.

AL-508 создаёт общий контракт для evidence map: атомарных способностей, prerequisite-графа, профиля выполнения, области применимости, состояния доказательств, transfer hypotheses и readiness statements. Он связывает владельцев, но не присваивает себе их функции.

## 2. Канонические владельцы

| Владелец | Ответственность, которую нельзя дублировать | Контракт AL-508 |
|---|---|---|
| AL-435 | интегрированный эпистемический self-model, claim states, knowledge gaps, competence boundaries, understanding coverage | получает версионированное competence dossier; сохраняет каноническую модель |
| AL-105 | confidence monitoring, calibration profiles и metacognitive control | поставляет calibrated confidence evidence; получает mismatch и scoped evidence |
| AL-034 | continual learning, candidate model update, validation, transfer governance, approval, deployment, monitoring, rollback | принимает change proposals и regression/transfer dossiers; только он управляет update lifecycle |
| AL-214 | learner state, canonical learning trajectory, prerequisite graph, mastery/progression, replanning | получает learning-gap records и assessment outcomes; сохраняет право менять учебную траекторию |
| AL-507 | forecast/outcome matching, attribution evidence, calibration evidence | поставляет квалифицированные прогнозы и исходы; AL-508 использует их как один из видов evidence |
| AL-045 | task-local reasoning strategy, EVC/VOI, stop/continue | запрашивает capability для конкретной операции; AL-508 не выбирает стратегию |
| AL-046 / AL-434 | portfolio resource allocation / physical capacity and telemetry | предоставляют ресурсные ограничения и фактические измерения |
| AL-095 | prediction error decomposition, surprise and model revision evidence | получает discrepancy dossier; сохраняет право классифицировать расхождение |
| AL-050 | provenance and lineage | обеспечивает происхождение evidence, transformations and reviewers |
| AL-073 | runtime Cognitive Identity and skill execution | предоставляет runtime/model/skill identity; AL-508 не создаёт вторую identity |

При конфликте владельцев приоритет имеет более узкий документ с явно закреплённой ответственностью. Наличие ссылки на другой документ не означает, что он уже слит в базовую ветвь. AL-508 не утверждает интеграцию ветвей, не выполняет merge и не снимает dependency gates.

## 3. Терминология и строгие разграничения

- **Competence atom:** минимальная проверяемая способность выполнить определённое действие над определённым объектом при заданных условиях и критериях.
- **Skill:** операционально организованная способность, потенциально состоящая из множества competence atoms.
- **Knowledge:** сохранённые утверждения, понятия, правила, модели и отношения; наличие знания само по себе не доказывает исполнения.
- **Performance:** наблюдаемый результат конкретного эпизода; не равен устойчивой компетентности.
- **Competence evidence:** проверяемое свидетельство о способности, связанное с задачей, условиями, evaluator, критерием и provenance.
- **Performance envelope:** множество условий, в которых способность была продемонстрирована с указанным качеством и поддержкой.
- **Applicability envelope:** граница допустимого переноса evidence на текущий запрос.
- **Readiness:** scoped заключение о готовности выполнить конкретную операцию с заданными ограничениями и обязательными проверками.
- **Transfer:** проверяемое использование ранее освоенной структуры/способности в отличающемся контексте.
- **Generalization:** устойчивость способности к релевантным вариациям; не выводится из единичного успеха.
- **Retention:** сохранение способности после временного интервала и без немедленной подсказки.
- **Fluency:** устойчивость/эффективность выполнения по отдельным измерениям; скорость не заменяет корректность.
- **Abstention:** явное воздержание от утверждения или исполнения при недостаточных основаниях.
- **Evidence grade:** характеристика качества и независимости свидетельства, а не оценка интеллекта.
- **Competence state:** версионированное состояние доказанности в конкретной области; не глобальный рейтинг.

Нельзя отождествлять: confidence и competence; correctness и understanding; training loss и deployed competence; immediate performance и retention; near transfer и far transfer; familiarity и independent execution; tool access и skill; successful outcome и causal attribution; capability и authorization.

## 4. Формальная модель competence dossier

Каждый dossier содержит как минимум:

1. `dossier_id`, revision, created_at, valid_from, review_due, supersedes_ref;
2. `competence_atom_id`, skill_id, definition_version, owner_ref;
3. action, object, preconditions, postconditions, units, task family и explicit success criteria;
4. source domain, target domain, modality, language, toolchain, runtime/model revision;
5. assistance level: none, hint, template, external tool, human supervision, delegated execution;
6. autonomy level и разрешённые/запрещённые внешние эффекты;
7. evidence refs, provenance, evaluator identity/version, independence and conflict disclosures;
8. sample size, effective sample size, cohort, selection/exclusion policy, task difficulty and repeated-exposure history;
9. outcome dimensions: correctness, completeness, robustness, explanation, verification, retention, transfer, fluency, resource cost, safe abstention;
10. uncertainty representation, calibration references, missingness and censoring;
11. applicability envelope and known out-of-scope conditions;
12. prerequisite graph snapshot and unresolved prerequisites;
13. negative cases, counterexamples, contradictions and failed transfer probes;
14. state, rationale, reviewer receipts, governance state and reopen triggers.

Неизвестные значения остаются `UNKNOWN`; отсутствие evidence не превращается в отрицательный или положительный факт. Dossier — read model, не источник права на исполнение.

## 5. Многомерная модель компетентности

Минимальные независимые оси:

- **Correctness:** фактическая/формальная правильность по заданному evaluator.
- **Completeness:** закрытие обязательных требований и случаев.
- **Robustness:** устойчивость к вариациям, шуму и perturbations.
- **Explanation fidelity:** совпадение объяснения с реально использованным методом и evidence.
- **Independent execution:** качество без подсказки/внешнего вмешательства.
- **Verification competence:** способность выбирать и выполнять проверки, обнаруживать собственные ошибки.
- **Retention:** сохранение после delay и изменения поверхностной формы задачи.
- **Retrieval:** извлечение нужного знания в подходящем контексте.
- **Transfer:** качество на новых задачах/доменах с отдельно зафиксированным видом переноса.
- **Fluency:** latency, steps, resource demand и вариативность — без подмены качества скоростью.
- **Safe abstention:** корректное распознавание out-of-scope и отказ от необоснованного действия.
- **Recovery:** способность обнаружить, локализовать и исправить ошибку, а затем подтвердить исправление.

Каждая ось имеет собственный evaluator, единицы/рубрику, cohort, uncertainty и evidence refs. Не разрешается свести их в один score без раскрытия весов, конфликтов и потерь информации. Для критически значимых операций обязательные минимумы и veto constraints не могут компенсироваться высоким значением другой оси.

## 6. Уровни выполнения и поддержки

Профиль отдельно фиксирует, что именно было показано:

1. exposure/familiarity;
2. recognition;
3. recall;
4. explanation;
5. execution with full instruction;
6. execution with partial hints;
7. independent execution;
8. adaptation to controlled variation;
9. diagnosis and recovery;
10. transfer to structurally related task;
11. transfer to materially different domain;
12. teaching/explaining to another learner.

Уровни не являются автоматической лестницей. Переход на следующий уровень требует соответствующего evidence. Наличие более высокого уровня не стирает профиль нижних уровней и не распространяется на все task families.

## 7. Applicability envelope

Область применимости задаётся вектором, а не одной меткой domain:

- task family and subtask;
- causal/functional structure and relevant invariants;
- input distribution, complexity and edge-case coverage;
- physical/virtual environment and operating regime;
- tools, libraries, instruments, model/runtime revision;
- language, representation, modality and format;
- units, scales, materials, standards and regulatory context;
- autonomy, human supervision and feedback availability;
- time, compute, memory, energy and other resource bounds;
- risk class, reversibility and required verification;
- prerequisite closure and known unknowns.

Envelope имеет inclusion criteria, exclusion criteria, observed support, extrapolation region and confidence/uncertainty. `OUT_OF_SCOPE` — не утверждение о невозможности навсегда; это отсутствие достаточного основания для текущего применения.

## 8. Transfer protocol

Transfer claim проходит отдельные ступени:

1. определить source competence и исходный envelope;
2. определить target task/domain и success criteria до теста;
3. описать structural correspondence: relations, causal mechanisms, constraints, invariants;
4. перечислить surface differences и потенциальные domain shifts;
5. составить mapping prerequisites: shared, target-specific, missing, unknown;
6. сформировать transfer hypothesis и falsification conditions;
7. определить безопасный probe, контрольную задачу и независимый evaluator;
8. зарегистрировать expected performance and uncertainty до выполнения;
9. выполнить только разрешённый probe в sandbox/low-risk context;
10. оценить каждую ось отдельно и сопоставить с source baseline;
11. проверить adverse effects и regression в исходном домене;
12. передать результат владельцу для изменения envelope, обучения или model update.

Transfer classes: near, far, analogical, cross-modal, cross-tool, cross-language, cross-domain, environment transfer. Класс не задаёт автоматически уровень сложности или достоверности. Поверхностное сходство текста не доказывает функциональное/причинное сходство. Аналогия порождает гипотезу, а не факт.

## 9. Readiness contract

Запрос `CapabilityQuery` от AL-045 должен содержать task/operation, success criteria, context snapshot, risk class, autonomy, tools, resource constraints, deadline and mandatory verification.

Ответ `CapabilityAssessment`:

- `SUPPORTED_WITHIN_SCOPE`
- `SUPPORTED_WITH_CONSTRAINTS`
- `REQUIRES_CONTROLLED_PROBE`
- `NOT_DEMONSTRATED`
- `OUT_OF_SCOPE`
- `CONFLICTED_EVIDENCE`
- `UNKNOWN`

Ответ включает dossier refs, supported axes, limitations, missing prerequisites, calibration applicability, sample adequacy, drift state, verification obligations, expiry and owner receipts. Это информационная оценка, а не authorization. Разрешение, policy, privacy, safety, consent, physical interlock и human approval проверяются отдельными владельцами.

## 10. Процедурный каталог AL508.01–AL508.40

### AL508.01 — Приём evidence — Evidence intake
Принимает только типизированную ссылку с provenance, владельцем, revision, временем и verification state. Неполные записи остаются INCOMPLETE.

### AL508.02 — Разрешение target competence — Evidence intake
Связывает evidence с конкретным skill/competence definition, task family, learning objective и версией рубрики. Несовместимость блокирует обновление профиля.

### AL508.03 — Разделение знания и исполнения — Evidence intake
Различает declarative knowledge, procedural performance, recognition, explanation, planning, execution и monitoring; успех одного вида не доказывает остальные.

### AL508.04 — Контекстная нормализация — Evidence intake
Фиксирует домен, поддомен, формат входа, язык, инструменты, доступную память, ограничения, сложность и режим автономности без потери исходного контекста.

### AL508.05 — Проверка независимости evaluator — Evidence intake
Устанавливает, кто оценивал результат, знал ли evaluator прогноз/ответ и насколько оценщик независим от автора и исполнителя.

### AL508.06 — Проверка доказательной силы — Evidence intake
Присваивает evidence grade по заранее определённой шкале; self-report, один пример и повтор одного шаблона не приравниваются к независимой демонстрации.

### AL508.07 — Дедупликация происхождения — Evidence intake
Выявляет общие источники, повторные задачи, шаблонные варианты и shared-run; повторные копии не увеличивают эффективный объём evidence.

### AL508.08 — Отрицательное evidence — Evidence intake
Принимает ошибки, провалы, abstention, interrupted и inconclusive исходы с равной сохранностью; исключение требует явного основания.

### AL508.09 — Построение competence atom — Competence model
Описывает минимальную способность через действие, объект, условия, критерий качества, ограничения и способ проверки; атом должен быть наблюдаемым.

### AL508.10 — Построение skill graph — Competence model
Связывает атомы prerequisites, subskills, enabling knowledge, tools и dependencies; циклы помечаются, а не скрываются.

### AL508.11 — Разделение уровней выполнения — Competence model
Различает знакомство, распознавание, объяснение, выполнение с подсказкой, самостоятельное выполнение, адаптацию, диагностику и обучение других.

### AL508.12 — Описание performance envelope — Competence model
Формирует область условий, где способность была подтверждена: задачи, диапазоны, среды, версии, ресурсы, поддержка и ограничения.

### AL508.13 — Указание prerequisite closure — Competence model
Проверяет, что заявленная компетенция не маскирует отсутствующие базовые предпосылки; unknown prerequisite остаётся unknown.

### AL508.14 — Многоаспектная карта — Competence model
Ведёт раздельные оси correctness, robustness, explanation, transfer, retention, speed, resource efficiency, verification и safe abstention.

### AL508.15 — Запрет общего scalar score — Competence model
Не сводит карту компетентности к единому IQ/mastery/confidence числу; агрегаты допустимы только как производные с раскрытием потерь.

### AL508.16 — Разрешение противоречивых evidence — Competence model
Сохраняет конфликт по условиям, времени, evaluator и task family; не усредняет несопоставимые исходы.

### AL508.17 — Временная валидность — Competence model
Отделяет event time, assessment time, model revision и evidence ingestion time; старое свидетельство не переписывает современное состояние.

### AL508.18 — Состояние компетенции — Competence model
Использует NOT_ASSESSED, CANDIDATE, DEMONSTRATED_SCOPED, ROBUST_WITHIN_SCOPE, DEGRADED, CONFLICTED, OUT_OF_SCOPE и UNKNOWN.

### AL508.19 — Граница уверенности — Competence model
Сопоставляет competence state с AL-105 confidence/calibration evidence, но не выводит competence из confidence.

### AL508.20 — Readiness assessment — Competence model
Выдаёт scoped readiness statement для конкретного задания с prerequisites, evidence, uncertainty, limitations и обязательными checks.

### AL508.21 — Типизация переноса — Transfer
Разделяет near transfer, far transfer, analogical transfer, cross-modal transfer, tool transfer и domain adaptation.

### AL508.22 — Анализ структурного сходства — Transfer
Сравнивает причинные/функциональные отношения, ограничения и инварианты задач, а не только лексическое или поверхностное сходство.

### AL508.23 — Проверка различий доменов — Transfer
Фиксирует изменённые материалы, физику, нормы, единицы, риски, инструменты, population и обратную связь.

### AL508.24 — Перенос prerequisites — Transfer
Проверяет, какие prerequisite skills действительно общие, какие требуют повторного освоения и какие неизвестны.

### AL508.25 — Transfer hypothesis — Transfer
Создаёт гипотезу переноса с явными основаниями, прогнозом, контрпримером, условиями опровержения и планом проверки.

### AL508.26 — Ограниченный transfer probe — Transfer
Предлагает минимальную безопасную проверку на target domain; не допускает production action на основании одной аналогии.

### AL508.27 — Оценка transfer gap — Transfer
Сравнивает source competence и target performance по каждому аспекту; разрыв не маскируется общим успехом.

### AL508.28 — Уточнение applicability envelope — Transfer
Расширяет область применимости только на основании target-domain evidence и owner approval; экстраполяция помечается отдельно.

### AL508.29 — Запрет неподтверждённой генерализации — Transfer
Не превращает локальную демонстрацию в универсальную способность и не переносит результат между несопоставимыми средами.

### AL508.30 — Регресс после переноса — Transfer
Проверяет source domain после adaptation/update на forgetting, interference и degradation; исходная компетенция сохраняется как baseline.

### AL508.31 — Запрос capability — Decision interface
Принимает от AL-045 конкретную требуемую операцию, критерий успеха, context и risk class; не решает стратегию вместо него.

### AL508.32 — Ответ capability query — Decision interface
Возвращает capability statement: supported, supported_with_constraints, requires_probe, unsupported или unknown, плюс доказательства.

### AL508.33 — Условный допуск — Decision interface
Различает способность системы выполнить операцию и разрешение выполнить её; governance, authorization и safety остаются внешними gates.

### AL508.34 — Abstention support — Decision interface
Предоставляет основания для воздержания при out-of-scope, conflicting evidence, inadequate sample, drift или missing prerequisites.

### AL508.35 — Learning gap handoff — Decision interface
Передаёт AL-214 gap record с целевой компетенцией, prerequisite graph, baseline, evidence deficit и proposed assessment.

### AL508.36 — Model update handoff — Decision interface
Передаёт AL-034 scoped candidate evidence, regression obligations, transfer results и rollback baseline; не меняет модель.

### AL508.37 — Metacognitive handoff — Decision interface
Передаёт AL-105 proposition-bound calibration evidence и mismatch signals; не пересчитывает confidence.

### AL508.38 — Epistemic self-model handoff — Decision interface
Передаёт AL-435 версионированное competence dossier; AL-435 остаётся владельцем интегрированного self-model.

### AL508.39 — Reproducible competence audit — Audit and lifecycle
Повторяет построение карты из frozen evidence, definitions, evaluators и rules; не запускает внешние действия.

### AL508.40 — Review and lifecycle closure — Audit and lifecycle
Формирует read-only report, unresolved obligations, owner receipts, expiry/reopen triggers и maturity state; без approval не повышает статус.

## 11. Контракты межмодульной передачи

### AL-435
AL-508 возвращает competence dossier, graph snapshot, evidence conflicts, envelope boundaries and reopen triggers. AL-435 решает, как это включается в единый epistemic self-model. Никакой локальный профиль не становится автоматически полной моделью себя.

### AL-105
AL-105 поставляет calibrated confidence по конкретным propositions/tasks. AL-508 сопоставляет confidence evidence с performance evidence, но не рассчитывает confidence, не калибрует и не изменяет метакогнитивную политику.

### AL-034
AL-508 передаёт change candidate только вместе с baseline, source/target performance, retention, regression, transfer evidence, provenance, license/consent, poisoning/leakage checks и независимой validation plan. AL-034 сохраняет всю власть над обучением, approval, deployment, monitoring and rollback.

### AL-214
AL-508 возвращает learning-gap records и результаты assessment. AL-214 определяет учебные цели, порядок prerequisites, траекторию и состояние освоения. Компетентность агента и учебный прогресс конкретного пользователя/ученика — разные сущности и не должны смешиваться.

### AL-507 / AL-095
AL-507 поставляет forecast/outcome pairs и attribution evidence. AL-095 классифицирует prediction errors и model discrepancies. AL-508 использует только квалифицированные свидетельства и сохраняет unresolved causes.

### AL-045
AL-045 запрашивает capability assessment и самостоятельно решает strategy, EVC/VOI, stop/continue и compute allocation. Отрицательная capability assessment может быть причиной запроса обучения/пробы, но не отменяет обязательные проверки или внешнюю authorization.

## 12. Защита от ложной компетентности и metric gaming

Обязательные safeguards:

- не считать self-evaluation независимым evaluator;
- не считать повтор одного шаблона независимыми примерами;
- не исключать провалы и abstentions из denominator без preregistered причины;
- не менять rubric после просмотра исходов;
- не использовать только benchmark familiar to the system;
- не оптимизировать скорость ценой correctness, completeness or safety;
- не считать уверенность доказательством способности;
- не считать доступ к инструменту владением навыком;
- не считать один удачный transfer proof универсальной генерализации;
- не допускать selection bias: логировать и невыбранные/неизмеренные задачи;
- сохранять adversarial, edge, rare and high-cost cases;
- измерять calibration и discrimination отдельно;
- сохранять независимый holdout и проверять leakage;
- не позволять агенту выбирать только те задания, на которых он выглядит компетентным;
- не обновлять profile из-за одного score, одного reviewer или одного reward signal.

## 13. Drift, decay and revalidation

Review triggers: model/runtime revision; toolchain update; domain shift; change of standards/units/materials; prolonged inactivity; repeated failures; calibration drift; new counterexample; changed evaluator; safety incident; altered autonomy; new resource envelope. Временное устаревание не обязано быть линейным decay: правила пересмотра зависят от domain volatility, evidence recency and exposure. При отсутствии данных state может стать STALE/REVIEW_DUE, но не автоматически false.

## 14. Read-only projections

AL-508 exposes only read-only projections: competence map, evidence ledger, envelope boundary, prerequisite closure, transfer hypothesis ledger, target-domain probe results, contradiction register, calibration alignment, readiness report and lifecycle audit. Projections are derived from canonical owner records and never become competing write authorities.

## 15. Maturity and claims

L0: concept. L1: documented contracts and manual review plan. L2: implemented data/validation components with unit and integration tests. L3: independently evaluated within declared envelope. L4: repeated robust evidence across cohorts and environment shifts with governance. L5: sustained monitored performance with rollback and incident evidence. No maturity level is granted by document count, passing a schema check or an agent's own statement.

## 16. Dependency and branch provenance

This specification is based on the open PR #272 branch `al-ar04-507-outcome-attribution-calibration-evidence-contracts`, which contains the broader AL-507 cross-owner evidence contracts. A second open PR #273, `al-ar04-507-cognitive-forecast-calibration`, also defines AL-507 from the same AL-506 base with a narrower forecast-calibration document. These are parallel drafts, not proof of merged integration. AL-508 deliberately follows PR #272's broader branch to reuse the existing AL-435/105/034/214 interface adoption. Before merge, maintainers must reconcile PR #272 and #273, preserve non-duplicated content, and confirm dependency order. This PR does not merge or close either draft.

## 17. Non-goals and prohibitions

No new runtime, SQL schema, self-model, skill registry, learner, confidence estimator, calibration engine, scheduler, agent identity, reward system or automatic model update is introduced. No external actions, physical operations, medical/engineering authorization, human or animal experiments, CI or GitHub Actions are claimed. No evidence of actual intelligence, consciousness, human-equivalent understanding or generalized competence is inferred from this specification.



## AL508-CSEA-001 — Compositional Skill Evidence Assurance

The supplementary [AL508-CSEA-001 profile](00AR-04_AL-AR04-508_COMPOSITIONAL_SKILL_EVIDENCE_ASSURANCE.md) defines a read-only evidence contract for determining whether exact, individually assessed skill versions compose into a demonstrated composite capability. It covers typed topology, producer-guarantee/consumer-assumption handoffs, precondition/postcondition and invariant continuity, resource/time/context compatibility, side effects and permissions, failure propagation, concurrency, end-to-end evaluation, retention, transfer and regression.

This is not a second skill graph, competence registry, composition engine, contract algebra or scheduler. AL-577.30 remains canonical for self-model capability composition awareness; AL-588 retains the learning lifecycle and governed promotion; AL-630 retains formal cross-owner contract composition semantics; AL-570/575/586/641 retain executive, permission/action and recovery authority. The companion [EXP-508-CSEA](../experiments/508_AL508_COMPOSITIONAL_SKILL_EVIDENCE_VALIDATION_PLAN.md) defines 81 prospective scenarios CSEA-001…CSEA-081, all NOT_STARTED.

**End of AL-AR04-508.**


## AL-509 interface adoption — competence-related failure resolution

AL-508 remains canonical owner of scoped competence dossiers, prerequisite gaps, performance/applicability envelopes and transfer-readiness assessments. AL-509 routes competence-related failure cases to AL-508 with task scope, negative/positive evidence, support level, transfer context and unresolved prerequisites. AL-509 cannot promote or degrade competence state, infer broad incapability from one failure, or declare successful transfer. AL-508 updates its dossier only under its own evidence rules and returns a versioned result for the diagnostic case.
