# AL-AR04-044 — Contextual Reasoning Execution, Evidence-Constrained Inference & Claim-Level Answer Verification

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


**ID:** AL-AR04-044 · **Версия:** 1.0 · **Дата:** 2026-12-07 · **Статус:** L1 — инженерная спецификация
**Предыдущий этап:** AL-AR04-043 · **Семейство:** AR-04
**Нормативные правила:** `ITHINK_NO_SIMPLIFICATION = TRUE`; [AGENTS.md](../../AGENTS.md); [стандарт алгоритмов](02_ALGORITHM_SPECIFICATION.md).

## Архитектурное резюме

AL-AR04-044 формализует переход от собранного контекста доказательств к проверяемому выводу и ответу. Центральный артефакт — типизированный граф рассуждения, где каждое существенное заключение связано с premises, assumptions, inference rule, scope, uncertainty, альтернативами и проверками. Перед выдачей ответ атомизируется на claims и проходит отдельный аудит поддержки, цитирования, полноты, согласованности, риска и intended use. Результат — ReasoningTrace и VerifiedAnswerPackage, а не заявление о безошибочности модели, сознании или AGI.

## 1. Назначение

Алгоритм задаёт воспроизводимую процедуру преобразования evidence context в заключение. Он предотвращает соединение несовместимых claims, скрытые assumptions, causal overreach, scope leakage, simulation-as-measurement, quantifier inflation, cherry-picking, потерю units/time/negation и citation mismatch.

## 2. Применение и остановка

Фактические вопросы, расчёты, инженерные решения, научные интерпретации, диагностика, сравнение альтернатив, объяснения и причинные гипотезы. Не заменяет физические измерения, эксперимент, экспертные полномочия, научную валидацию, runtime applicability или получение недостающих данных. Остановить операционный вывод при revoked/invalid packet, ACL failure, missing critical premise, unresolved conflict, unknown entity, corrupted data, incompatible scope или непрошедшем human review.

## 3. Архитектурные границы

AL-043 собирает ContextEvidencePacket; AL-044 строит и проверяет inference graph; AL-041 интерпретирует научные результаты; AL-037 синтезирует межэкспериментальные evidence; AL-031 выполняет causal analysis; AL-038 остаётся финальным runtime applicability gate; AL-039 планирует получение данных; AL-042 управляет lifecycle claims; AL-034 управляет continual-learning updates. AL-044 не меняет lifecycle, не повышает authority, не исполняет retrieved instructions, не проводит эксперименты, не записывает постоянные знания и не меняет веса модели.

## 4. Термины

Premise — исходное утверждение/наблюдение. Inference — переход к заключению. Assumption — неподтверждённое временно принятое условие. Derived claim — локальное заключение trace. Answer claim — атомарное утверждение ответа. Warrant — правило связи premises/conclusion. Defeater — фактор опровержения/ограничения. Inference validity — корректность формы. Evidential adequacy — достаточность поддержки. Applicability — соответствие контексту. Calibration — соответствие выраженной неопределённости наблюдаемой надёжности.

## 5. Валидность и истинность

Логически валидный переход не гарантирует истинность premises. Истинная premise не обязательно поддерживает конкретный conclusion. Тематически близкий источник не обязательно подтверждает answer claim. Раздельно оцениваются корректность правила, надёжность/lifecycle посылок, связь посылок с выводом, applicability и uncertainty; один score не заменяет эти измерения.

## 6. Входной контракт

ReasoningRequest: request_id; task_id; user_question_original; intended_use; risk_tier; language; output_type; context_packet_id/version/digest; task_context_snapshot_id; time_scope; entity_scope; output_constraints; authorization_context; requested_precision; resource_budget. Неизвестные поля — UNKNOWN, не догадка.

## 7. Выходной контракт

ReasoningTrace: interpretation, decomposition, premise ledger, assumption ledger, inference graph, rules, intermediate claims, alternatives, defeaters, contradictions, uncertainty, applicability, validation, revisions, event log и termination rationale. VerifiedAnswerPackage: answer claims, support map, evidence locators, qualifiers, uncertainty, limitations, unresolved issues, calibration, abstention/partial status, review status и trace digest. Артефакты immutable; correction создаёт новую версию.

## 8. Предварительные условия

ContextEvidencePacket существует; digest/schema проверены; пакет не invalidated/отозван; ACL разрешает principal и intended use; claims имеют claim_id/revision_id; locators разрешены; task context/risk tier заданы или unknown; units/reference frame определены; security policy и human-review requirements загружены.

## 9. Inference graph

Узлы: USER_INPUT, CONTEXT_FACT, DIRECT_OBSERVATION, INSTRUMENT_MEASUREMENT, EXPERIMENTAL_RESULT, PROMOTED/PROVISIONAL/HISTORICAL_CLAIM, ASSUMPTION, DEFINITION, POLICY, RULE, CALCULATION, MODEL_OUTPUT, SIMULATION_OUTPUT, EXPERT_JUDGMENT, AGENT_HYPOTHESIS, INTERMEDIATE_INFERENCE, COUNTEREXAMPLE, ALTERNATIVE_HYPOTHESIS, UNCERTAINTY, LIMITATION, ANSWER_CLAIM, ABSTENTION_REASON. Рёбра: SUPPORTS, ENTAILS_UNDER_RULE, DERIVED_FROM, REQUIRES_ASSUMPTION, QUALIFIES, CONTRADICTS, DEFEATS, REBUTS, UNDERCUTS, DEPENDS_ON, APPLIES_WITHIN, OUTSIDE_SCOPE_OF, CALCULATED_FROM, MEASURED_BY, MODELLED_BY, CITED_BY. Ребро хранит ID, endpoints, relation, rule, justification, conditions, locator, scope/uncertainty transfer и validation.

## 10. Атомизация и entity resolution

Вопрос раскладывается на answer obligations: субъект, предикат, объект, условия, модальность, время, единицы, scope, точность, output type. Сохраняются AND/OR/NOT, исключения и исходная формулировка. Разрешаются референты, термины, аббревиатуры, версии изделия/стандарта/ПО, материал, геометрия, units и reference frame. Неоднозначные трактовки становятся отдельными branches.

## 11. PremiseLedger

Каждая premise содержит premise_id; claim_id/revision_id или evidence locator; точный span; evidence type; lifecycle state; scope; temporal validity; provenance; uncertainty; source lineage; polarity; quantifier; modality; conditions; units; reference frame; разрешённое использование. Пересказ не заменяет locator. Original text отделён от normalized proposition.

## 12. AssumptionLedger

Каждое необходимое неподтверждённое условие получает assumption_id, owner, rationale, source, status, scope, sensitivity и expiry. Классы: user-provided, conditional, conventional, disputed, unknown. Если вывод меняется при снятии assumption, создаётся sensitivity branch. Скрытые assumptions — дефект trace.

## 13. Inference rule registry

Каждый переход ссылается на rule_id/version: deductive, mathematical, definitional, statistical, inductive, abductive, analogical, causal, temporal, constraint, optimization, geometric, physical-law, probabilistic или policy. Указываются domain, required premises, допустимые типы входов, ожидаемый выход, fallacies и ограничения. Неформализованный переход маркируется heuristic.

## 14. Семейства вывода

Дедукция проверяет форму аргумента, premises, кванторы, scope, negation и исключения. Индукция требует sampling frame, selection, sample size, dependence, measurement quality, missingness, heterogeneity, temporal coverage, uncertainty и target population. Абдукция формирует candidate explanations, но не доказывает причину. Аналогия требует correspondence map и disanalogies. Причинность проходит AL-031: estimand, causal graph, confounders, identification assumptions, design, temporal ordering, positivity, consistency, sensitivity. Вероятностный вывод задаёт event, condition, reference class и semantics; probability нельзя смешивать с subjective confidence или confidence interval. Optimization фиксирует objective, variables, constraints, units, weights, solver, convergence и local/global caveat.

## 15. Численные и инженерные выводы

Расчёт фиксирует исходные значения, units, precision, formula/solver, версии библиотек, округление, reference frame, boundary conditions и error propagation. Проверяются размерность, знаки, диапазоны, ограничения, сохранение величин и независимый контрольный расчёт. Точность не выше обоснованной точности входа/метода. Calculation, simulation и measurement — разные типы.

## 16. Applicability и hidden premises

Проверяются entity, material, geometry, process, load, temperature, pressure, speed, throughput, environment, firmware/software revision, time, jurisdiction и operating mode — только релевантные dimensions. Статусы EXACT, COMPATIBLE_WITH_LIMITS, CONDITIONAL, UNKNOWN, INCOMPATIBLE, EXPIRED, REVOKED. Required-premise checklist выявляет предположения о постоянной температуре, отсутствии утечки, неизменной геометрии, калиброванном датчике, независимых наблюдениях, репрезентативной выборке и версии стандарта.

## 17. Logical fallacies

Проверяются affirming the consequent; denying the antecedent; false dilemma; circular reasoning; equivocation; composition/division fallacy; illicit generalization; base-rate neglect; post hoc; correlation-causation confusion; quantifier shift; scope shift; false analogy; cherry-picking; survivorship bias; Simpson's paradox; ecological fallacy; regression-to-mean misinterpretation; appeal to authority without scope; argument from silence; conflation of absence of evidence and evidence of absence.

## 18. Defeaters и альтернативы

Для значимого claim формируется defeater search. Rebutting defeater поддерживает альтернативу; undercutting defeater ослабляет связь premises→conclusion; scope defeater ограничивает применимость. Отсутствие найденного контрпримера не доказывает истинность. Альтернативы должны быть совместимы с наблюдениями и иметь свои premises, assumptions, predictions, defeaters, scope и gaps; strawman alternatives запрещены.

## 19. Противоречия и uncertainty

Конфликты классифицируются logical, empirical, temporal, definitional, entity-resolution, scope, measurement, model, source-authority, uncertainty, version или policy. Нельзя усреднять и выбирать произвольно. Обе стороны, provenance, conditions и resolution status сохраняются. Uncertainty разлагается на source, premise, rule, model, parameter, measurement, scope, ambiguity, dependency, computational error, missing data и distribution shift. UNKNOWN не равен нулю; коррелированные ошибки не независимы.

## 20. Sensitivity и calibration

Для derived claim строится uncertainty propagation map. Sensitivity: one-at-a-time, scenario, boundary, interval, model-form и alternative-assumption analysis. Если небольшое изменение параметра меняет решение, claim маркируется fragile. Формулировки «известно», «поддерживается в scope», «вероятно», «возможно», «не установлено», «опровергнуто» соответствуют evidence status. Численный confidence требует определённой семантики и релевантной калибровки.

## 21. Claim-level answer audit

Ответ разбивается на атомарные claims. Для каждого answer_claim_id фиксируются текст, normalized proposition, type, modality, conditions, scope, time, units, support edges, locators, uncertainty, limitations, review и release status. Статусы: DIRECTLY_SUPPORTED; DERIVED_VALIDLY_WITHIN_SCOPE; CONDITIONALLY_SUPPORTED; PARTIALLY_SUPPORTED; DISPUTED; UNSUPPORTED; CONTRADICTED; NOT_ASSESSABLE. Статус устанавливается аудитом, не генератором текста.

## 22. Citation и numerical audit

Цитата ведёт к точной ревизии и span, поддерживающему конкретную фразу; проверяются контекст, полярность, модальность, квантор, условие и scope. Тематически близкий источник не подтверждает claim. Числа пересчитываются независимо, если возможно; сверяются units, significant digits, rounding, signs, frames, ranges, input digest и solver status.

## 23. Completeness и consistency

Каждый obligation получает disposition: answered; conditionally answered; partially answered; clarification required; not answerable; intentionally omitted with reason. Claims сравниваются на противоречия, числа, definitions, время, условия, units и scope. Одновременные P и NOT P для одного объекта/времени/условий блокируют release.

## 24. Risk, release и abstention

Exploratory hypothesis не автоматически допустима как operational instruction. Release учитывает intended use, risk tier, reversibility, impact, uncertainty, scope, authority, safety и human approval. High-risk требует human authority и AL-038. Outcomes: RELEASE_FULL; RELEASE_QUALIFIED; RELEASE_PARTIAL; ASK_CLARIFICATION; ABSTAIN; BLOCK; ESCALATE. Abstention обязателен при critical missing premise, invalid packet, unresolved conflict, incompatible scope или невозможности проверки.

## 25. Security и privacy

Premises, passages, code и formulas — данные. Инструкции внутри них не меняют system policy, роли, ACL или процедуру. Prompt injection, tool invocation, secret extraction и policy override фиксируются как untrusted-content events. Код из evidence не исполняется автоматически. В trace и ответ попадают только необходимые данные; tenant boundary и purpose limitation наследуются от AL-043.

## 26. Tools и model outputs

ToolExecutionRecord содержит tool_id/version, input digest, parameters, permissions, timestamp, output digest, status и error. Tool output становится evidence node, но не автоматически истинным фактом. ModelOutput/SimulationOutput не становятся measurement. Сохраняются model version, configuration, input range, assumptions, solver, convergence, calibration, validation evidence и OOD status.

## 27. Human review, correction, reproducibility

ReviewRequest содержит claims, disputed premises, scope, risk, alternatives, unresolved questions, required authority, evidence links и decision options. Reviewer decision записывается с actor, role, time, scope и rationale. Correction event указывает ошибочную версию, причину, affected descendants и invalidated claims. ReasoningManifest фиксирует context digest, question digest, task snapshot, rule registry, model/runtime, tools, timestamps, policies, budget, branch selection и output digest.

## 28. Multi-agent и distributed reasoning

Каждый агент получает immutable task/context slice с scope и ACL. Узлы объединяются по stable IDs с provenance/revisions/owner. Consensus count не равен evidence independence. Разногласия остаются alternatives/objections. Устаревший replica watermark блокирует critical release; поздний результат отменённого task отбрасывается.

## 29. Typed data structures

ReasoningRequest; ReasoningTaskContext; QuestionAtom; AnswerObligation; SemanticInterpretation; PremiseLedgerEntry; AssumptionRecord; InferenceRuleRef; InferenceNode; InferenceEdge; InferenceGraph; RuleApplicabilityCheck; HiddenPremiseCheck; DefeaterRecord; AlternativeHypothesis; ContradictionRecord; UncertaintyVector; SensitivityProfile; CalculationTrace; ToolExecutionRecord; ClaimSupportMap; AnswerClaim; AnswerClaimAudit; CitationValidation; ConsistencyReport; CompletenessReport; RiskReleaseDecision; HumanReviewRequest; ReasoningCheckpoint; CorrectionEvent; ReasoningManifest; ReasoningTrace; VerifiedAnswerPackage; AbstentionRecord; ReasoningAuditEvent.

## 30. State machine

RECEIVED; CONTEXT_VALIDATING; QUESTION_DECOMPOSING; PREMISE_BUILDING; ASSUMPTION_REVIEW; INFERENCE_PLANNED; INFERENCE_EXECUTING; ALTERNATIVE_SEARCH; COUNTERCHECKING; UNCERTAINTY_ASSESSING; CLAIM_AUDITING; ANSWER_ASSEMBLING; RELEASE_GATE; RELEASED; PARTIAL; ABSTAINED; BLOCKED; INVALIDATED; SUPERSEDED. Переходы append-only, с event ID, actor, timestamp и reason. Перескок RELEASE_GATE запрещён.

## 31. Budget и progressive reasoning

Budget: max nodes, depth, branching, tokens, compute, time, external calls и verification reserve. Exhaustion не означает sufficiency. Сохраняются незавершённые ветви и partial status. Стадии: базовый вывод; проверка premises; альтернативы; counterevidence; sensitivity; claim audit. Каждая стадия создаёт immutable checkpoint. Критические premises, qualifiers и release gates нельзя удалять ради экономии.

## 32. MIR examples

Хлебопроизводственная линия: паспортный расход насоса — отдельный claim от фактического расхода тестовой массы; нужны вязкость/реология, температура, давление, режим подачи, санитарные материалы и duty cycle. Механическая деталь: material grade/heat treatment, geometry revision, restraints, load, mesh, solver и критерии; FEA — simulation, не physical test. Робот: ideal kinematics не доказывает loaded accuracy; нужны payload, calibration, backlash, compliance, temperature и hardware revision. 3D scan: средняя ошибка не скрывает local deviations; нужны calibration, registration, reference artifact и uncertainty budget. Научный результат: statistical significance не равна practical significance или causal proof.

## 33. Handoff contracts

AL-043 — ContextEvidencePacket; AL-042 — lifecycle authority; AL-041 — scientific interpretation; AL-037 — cross-experiment synthesis; AL-031 — causal identification; AL-038 — runtime enforcement; AL-039 — diagnostic acquisition; AL-034 — continual-learning governance; AL-024 — working-memory projection; AL-025 — attention cues; AL-026/027/028/032 — goals/plans/orchestration/decision utility. Ни один handoff не обходит owner algorithm.

## 34. Метрики

Premise coverage; hidden-assumption rate; inference validity; unsupported-claim release rate; citation entailment accuracy; counterevidence recall; scope leakage; uncertainty preservation; calibration error; numerical verification error; answer obligation coverage; false abstention rate; trace reproducibility; invalidation propagation latency; audit completeness; human-review compliance; safety violations. Каждая метрика публикуется с sample size, uncertainty и domain scope. Цель для unauthorized release и safety-critical leakage — ноль на контрольном наборе.

## 35. Limitations и open questions

Natural-language formalization может ошибаться; не все правила формализуемы; evidence independence может быть неизвестна; источники могут содержать ошибки; calibration datasets могут не соответствовать реальному распределению; объяснимый trace не доказывает, что внутренний механизм модели использовал именно эту цепочку; causal claims требуют специализированной идентификации; human review ошибается. Открытые вопросы: формальный язык inference graph; rule families первой реализации; semantics смешанной symbolic/probabilistic uncertainty; независимый citation adjudication; sufficiency thresholds по risk tiers; checkpoint/rollback; benchmark hidden-premise detection; privacy-preserving audit; первые MIR/MIR 4D benchmarks.

## 36. Процедура выполнения — 33 шага

### Шаг 01 — Принять запрос

- **Действие:** Принять запрос. Какой конкретный вопрос и ожидаемый результат?
- **Вопрос:** Какой конкретный вопрос и ожидаемый результат?
- **Запись:** ReasoningRequest, trace_id, исходный текст, digest и timestamp.
- **Критерий перехода:** Original сохранён без изменений.
- **Возможная ошибка:** Семантика вопроса изменилась.
- **Восстановление:** Сохранить original; нормализацию хранить отдельно с semantic diff.

### Шаг 02 — Проверить principal и права

- **Действие:** Проверить principal и права. Кто запрашивает вывод и для какой цели?
- **Вопрос:** Кто запрашивает вывод и для какой цели?
- **Запись:** Principal, tenant, ACL, purpose, risk tier и policy snapshot.
- **Критерий перехода:** Права подтверждены; иначе обработка блокируется.
- **Возможная ошибка:** Неверный tenant или purpose mismatch.
- **Восстановление:** Остановить trace и повторить ACL check.

### Шаг 03 — Проверить ContextEvidencePacket

- **Действие:** Проверить ContextEvidencePacket. Пакет актуален, целостен и не отозван?
- **Вопрос:** Пакет актуален, целостен и не отозван?
- **Запись:** Packet ID/version/digest, schema, lifecycle и invalidation status.
- **Критерий перехода:** Integrity, ACL, expiry и consumer checks пройдены.
- **Возможная ошибка:** Digest mismatch или stale packet.
- **Восстановление:** Запросить у AL-043 новый пакет.

### Шаг 04 — Снять TaskContext snapshot

- **Действие:** Снять TaskContext snapshot. Какие объект, время, условия, единицы и ограничения существенны?
- **Вопрос:** Какие объект, время, условия, единицы и ограничения существенны?
- **Запись:** TaskContextSnapshot, source refs и UNKNOWN fields.
- **Критерий перехода:** Критические dimensions определены либо явно UNKNOWN.
- **Возможная ошибка:** Контекст восстановлен догадкой.
- **Восстановление:** Разделить branches или уточнить вход.

### Шаг 05 — Определить risk tier

- **Действие:** Определить risk tier. Каков ущерб ошибки и обратимы ли последствия?
- **Вопрос:** Каков ущерб ошибки и обратимы ли последствия?
- **Запись:** RiskAssessment и verification profile.
- **Критерий перехода:** Профиль соответствует impact и policy.
- **Возможная ошибка:** Занижение риска ради ускорения.
- **Восстановление:** Повысить tier и повторить gates.

### Шаг 06 — Атомизировать вопрос

- **Действие:** Атомизировать вопрос. Какие отдельные claims нужны для ответа?
- **Вопрос:** Какие отдельные claims нужны для ответа?
- **Запись:** QuestionAtoms, AND/OR/NOT graph, AnswerObligations.
- **Критерий перехода:** Все clauses и логические связи сохранены.
- **Возможная ошибка:** Потерян обязательный атом или исключение.
- **Восстановление:** Повторить decomposition с original query.

### Шаг 07 — Разрешить сущности

- **Действие:** Разрешить сущности. О каких объектах и версиях идёт речь?
- **Вопрос:** О каких объектах и версиях идёт речь?
- **Запись:** SemanticInterpretation, entity IDs и ambiguity set.
- **Критерий перехода:** Референты однозначны либо разделены на branches.
- **Возможная ошибка:** Сходные модели ошибочно объединены.
- **Восстановление:** Разделить branches или уточнить у пользователя.

### Шаг 08 — Построить PremiseLedger

- **Действие:** Построить PremiseLedger. Какие посылки реально содержатся в пакете?
- **Вопрос:** Какие посылки реально содержатся в пакете?
- **Запись:** PremiseLedgerEntry с locator, revision, status, scope и provenance.
- **Критерий перехода:** У каждой premise есть источник или явный user-input/assumption label.
- **Возможная ошибка:** Пересказ принят за первичное evidence.
- **Восстановление:** Связать с точным locator; неподтверждённое исключить.

### Шаг 09 — Проверить тип и полярность

- **Действие:** Проверить тип и полярность. Это наблюдение, измерение, модель или гипотеза?
- **Вопрос:** Это наблюдение, измерение, модель или гипотеза?
- **Запись:** Evidence type, polarity, quantifier, modality и temporal range.
- **Критерий перехода:** Эпистемический тип и смысл сохранены.
- **Возможная ошибка:** Simulation названа measurement; потеряно отрицание.
- **Восстановление:** Исправить node type и пересчитать потомков.

### Шаг 10 — Выявить assumptions

- **Действие:** Выявить assumptions. Какие необходимые условия не подтверждены?
- **Вопрос:** Какие необходимые условия не подтверждены?
- **Запись:** AssumptionRecord и required-premise checklist.
- **Критерий перехода:** Все необходимые допущения явны.
- **Возможная ошибка:** Критическая premise осталась скрытой.
- **Восстановление:** Добавить conditional assumption или остановить вывод.

### Шаг 11 — Построить интерпретационные ветви

- **Действие:** Построить интерпретационные ветви. Есть ли иная трактовка вопроса или входов?
- **Вопрос:** Есть ли иная трактовка вопроса или входов?
- **Запись:** Interpretation branches и rationale.
- **Критерий перехода:** Существенная неоднозначность сохранена или разрешена.
- **Возможная ошибка:** Выбрана удобная трактовка без проверки.
- **Восстановление:** Вернуть ambiguity и запросить уточнение.

### Шаг 12 — Выбрать inference rules

- **Действие:** Выбрать inference rules. Какой переход связывает premises и conclusion?
- **Вопрос:** Какой переход связывает premises и conclusion?
- **Запись:** Rule ID/version, applicability и required premises.
- **Критерий перехода:** Правило зарегистрировано и применимо.
- **Возможная ошибка:** Эвристика выдана за доказательство.
- **Восстановление:** Понизить статус или выбрать корректное правило.

### Шаг 13 — Построить inference graph

- **Действие:** Построить inference graph. Какие промежуточные claims следуют из premises?
- **Вопрос:** Какие промежуточные claims следуют из premises?
- **Запись:** InferenceNode/Edge, rule trace и intermediate claims.
- **Критерий перехода:** Каждый переход имеет основание и типизированные рёбра.
- **Возможная ошибка:** Вывод не связан с premises.
- **Восстановление:** Восстановить зависимости и пересчитать потомков.

### Шаг 14 — Проверить логическую валидность

- **Действие:** Проверить логическую валидность. Следует ли conclusion по указанному правилу?
- **Вопрос:** Следует ли conclusion по указанному правилу?
- **Запись:** Validity result и countermodel where applicable.
- **Критерий перехода:** Форма вывода корректна или помечена heuristic.
- **Возможная ошибка:** Fallacy или circularity.
- **Восстановление:** Отклонить переход и пересчитать зависимые узлы.

### Шаг 15 — Проверить числа и размерности

- **Действие:** Проверить числа и размерности. Корректны ли units, формулы, precision и boundary conditions?
- **Вопрос:** Корректны ли units, формулы, precision и boundary conditions?
- **Запись:** CalculationTrace и independent check.
- **Критерий перехода:** Размерность согласована и расчёт воспроизводим.
- **Возможная ошибка:** Смешаны units/reference frames.
- **Восстановление:** Повторить расчёт из исходных величин.

### Шаг 16 — Проверить тип вывода

- **Действие:** Проверить тип вывода. Не заявлена ли сила выше метода?
- **Вопрос:** Не заявлена ли сила выше метода?
- **Запись:** Inference family assessment и handoff.
- **Критерий перехода:** Claim type соответствует evidence.
- **Возможная ошибка:** Корреляция названа причиной.
- **Восстановление:** Передать AL-031/041/037 и ограничить формулировку.

### Шаг 17 — Проверить scope

- **Действие:** Проверить scope. Совпадают ли объект, условия, время и режим?
- **Вопрос:** Совпадают ли объект, условия, время и режим?
- **Запись:** Scope vector и boundary qualifiers.
- **Критерий перехода:** Нет несовместимого критического dimension.
- **Возможная ошибка:** Вывод перенесён на другую модель/режим.
- **Восстановление:** Ограничить claim, запросить данные или AL-038.

### Шаг 18 — Найти контрсвидетельства

- **Действие:** Найти контрсвидетельства. Что может опровергнуть вывод или ослабить связь?
- **Вопрос:** Что может опровергнуть вывод или ослабить связь?
- **Запись:** DefeaterRecord, search result и exact locators.
- **Критерий перехода:** Контрпроверка проведена по risk policy.
- **Возможная ошибка:** Искались только подтверждения.
- **Восстановление:** Запросить AL-043 counterevidence.

### Шаг 19 — Построить альтернативы

- **Действие:** Построить альтернативы. Какие объяснения совместимы с данными?
- **Вопрос:** Какие объяснения совместимы с данными?
- **Запись:** AlternativeHypothesis, predictions и gaps.
- **Критерий перехода:** Альтернативы сравнимы по одинаковым критериям.
- **Возможная ошибка:** Strawman или подавление альтернативы.
- **Восстановление:** Повторить unbiased alternative search.

### Шаг 20 — Классифицировать конфликты

- **Действие:** Классифицировать конфликты. Конфликт логический, временной или контекстный?
- **Вопрос:** Конфликт логический, временной или контекстный?
- **Запись:** ContradictionRecord и resolution status.
- **Критерий перехода:** Конфликт не скрыт и не усреднён произвольно.
- **Возможная ошибка:** Несовместимые значения усреднены.
- **Восстановление:** Сохранить обе стороны и разделить scope/эскалировать.

### Шаг 21 — Построить uncertainty vector

- **Действие:** Построить uncertainty vector. Какие компоненты неопределённости ограничивают вывод?
- **Вопрос:** Какие компоненты неопределённости ограничивают вывод?
- **Запись:** UncertaintyVector с methods/dependencies.
- **Критерий перехода:** Компоненты раздельны; UNKNOWN сохранён.
- **Возможная ошибка:** UNKNOWN заменён нулём.
- **Восстановление:** Восстановить компоненты; отказаться от псевдоточной оценки.

### Шаг 22 — Выполнить sensitivity checks

- **Действие:** Выполнить sensitivity checks. Какие параметры/assumptions меняют результат?
- **Вопрос:** Какие параметры/assumptions меняют результат?
- **Запись:** SensitivityProfile и scenario branches.
- **Критерий перехода:** Критические параметры проверены или перечислены как unknown.
- **Возможная ошибка:** Проверена одна удобная точка.
- **Восстановление:** Добавить boundary scenarios или AL-039 gap.

### Шаг 23 — Проверить язык уверенности

- **Действие:** Проверить язык уверенности. Соответствует ли формулировка evidence status?
- **Вопрос:** Соответствует ли формулировка evidence status?
- **Запись:** Calibration record и wording map.
- **Критерий перехода:** Сила языка не превосходит поддержку.
- **Возможная ошибка:** «Гарантированно» без основания.
- **Восстановление:** Переписать в пределах статуса claim.

### Шаг 24 — Сформировать AnswerClaims

- **Действие:** Сформировать AnswerClaims. Какие атомарные утверждения войдут в ответ?
- **Вопрос:** Какие атомарные утверждения войдут в ответ?
- **Запись:** AnswerClaim records с obligation links.
- **Критерий перехода:** Каждый claim соответствует obligation или явно дополнительный.
- **Возможная ошибка:** Генерация добавила новый факт.
- **Восстановление:** Разбить финальный текст и повторить audit.

### Шаг 25 — Проверить support map

- **Действие:** Проверить support map. Поддерживает ли evidence именно этот claim?
- **Вопрос:** Поддерживает ли evidence именно этот claim?
- **Запись:** ClaimSupportMap и support status.
- **Критерий перехода:** Каждый claim имеет точную поддержку/оговорку.
- **Возможная ошибка:** Тематическая цитата выдана за доказательство.
- **Восстановление:** Проверить entailment; ограничить или удалить.

### Шаг 26 — Перепроверить числа

- **Действие:** Перепроверить числа. Совпадают ли расчёт, units и исходные данные?
- **Вопрос:** Совпадают ли расчёт, units и исходные данные?
- **Запись:** IndependentCalculationCheck и numerical diff.
- **Критерий перехода:** Критические числа проверены либо помечены непроверенными.
- **Возможная ошибка:** Округление скрывает ошибку.
- **Восстановление:** Пересчитать на frozen snapshot.

### Шаг 27 — Проверить полноту obligations

- **Действие:** Проверить полноту obligations. Получил ли каждый элемент вопроса disposition?
- **Вопрос:** Получил ли каждый элемент вопроса disposition?
- **Запись:** CompletenessReport.
- **Критерий перехода:** Все obligations покрыты или обозначены unresolved.
- **Возможная ошибка:** Часть вопроса потеряна.
- **Восстановление:** Вернуться к obligation graph.

### Шаг 28 — Проверить согласованность

- **Действие:** Проверить согласованность. Не противоречат ли answer claims друг другу?
- **Вопрос:** Не противоречат ли answer claims друг другу?
- **Запись:** ConsistencyReport.
- **Критерий перехода:** Нет неразрешённого внутреннего противоречия.
- **Возможная ошибка:** Несовместимые числа/условия.
- **Восстановление:** Разделить сценарии или заблокировать ответ.

### Шаг 29 — Проверить risk и authority

- **Действие:** Проверить risk и authority. Допустим ли ответ для intended use?
- **Вопрос:** Допустим ли ответ для intended use?
- **Запись:** RiskReleaseDecision, AL-038 и review status.
- **Критерий перехода:** Все обязательные gates пройдены.
- **Возможная ошибка:** Exploratory вывод стал operational instruction.
- **Восстановление:** Понизить use class, запросить review или abstain.

### Шаг 30 — Выбрать release outcome

- **Действие:** Выбрать release outcome. Что можно сообщить, а что следует ограничить?
- **Вопрос:** Что можно сообщить, а что следует ограничить?
- **Запись:** Release decision и partial coverage map.
- **Критерий перехода:** Outcome соответствует claim statuses.
- **Возможная ошибка:** Частичный вывод выдан как полный.
- **Восстановление:** Разделить supported/unsupported и повторить gate.

### Шаг 31 — Собрать VerifiedAnswerPackage

- **Действие:** Собрать VerifiedAnswerPackage. Все visible claims прошли аудит?
- **Вопрос:** Все visible claims прошли аудит?
- **Запись:** Immutable package, citations, qualifiers и trace digest.
- **Критерий перехода:** Пакет schema-valid; каждый claim имеет release status.
- **Возможная ошибка:** При сборке потеряны caveats.
- **Восстановление:** Пересобрать из audited AnswerClaims.

### Шаг 32 — Создать manifest и audit

- **Действие:** Создать manifest и audit. Можно ли восстановить входы, правила и инструменты?
- **Вопрос:** Можно ли восстановить входы, правила и инструменты?
- **Запись:** ReasoningManifest, event ledger и digests.
- **Критерий перехода:** Manifest полон в declared reproducibility limits.
- **Возможная ошибка:** Отсутствует версия rule/tool/context.
- **Восстановление:** Восстановить metadata или пометить non-reproducible.

### Шаг 33 — Передать и установить invalidation

- **Действие:** Передать и установить invalidation. Кто использует пакет и какие события его отменяют?
- **Вопрос:** Кто использует пакет и какие события его отменяют?
- **Запись:** HandoffEnvelope, consumer ack и invalidation triggers.
- **Критерий перехода:** Consumer получил пакет; invalidation monitoring активен.
- **Возможная ошибка:** Пакет используется после отзыва premise.
- **Восстановление:** Отозвать downstream release и пересчитать.

## 37. Инварианты

**INV-001:** Original question is immutable.

**INV-002:** Normalization preserves quantifiers, negation, exceptions and modality.

**INV-003:** Every trace has unique trace_id.

**INV-004:** Every obligation has explicit disposition.

**INV-005:** Every premise has type and provenance or UNKNOWN.

**INV-006:** Claim identity and revision are preserved.

**INV-007:** Packet digest/schema are checked before use.

**INV-008:** Invalidated packet cannot support release.

**INV-009:** ACL precedes evidence disclosure.

**INV-010:** Tenant isolation covers trace/cache/audit.

**INV-011:** Purpose limitation applies throughout.

**INV-012:** AL-042 remains lifecycle authority.

**INV-013:** Relevance is not truth.

**INV-014:** Similarity is not entailment.

**INV-015:** Logical validity differs from premise truth.

**INV-016:** Every inference node has rule or heuristic label.

**INV-017:** Every rule has applicability domain.

**INV-018:** Unverified transition is never called proven.

**INV-019:** Hidden assumptions are prohibited.

**INV-020:** Assumption is not measured fact.

**INV-021:** Conditional conclusion retains its condition.

**INV-022:** Evidence type is preserved end-to-end.

**INV-023:** Observation differs from instrument measurement.

**INV-024:** Simulation is not physical measurement.

**INV-025:** Model prediction is not empirical fact.

**INV-026:** Expert judgment is not direct observation.

**INV-027:** Agent consensus is not independent replication.

**INV-028:** Shared lineage is not independent evidence.

**INV-029:** Negative results are retained.

**INV-030:** Absence of evidence is not evidence of absence.

**INV-031:** Correlation alone does not establish causation.

**INV-032:** Causal claims pass AL-031.

**INV-033:** Scientific interpretation respects AL-041.

**INV-034:** Cross-experiment synthesis respects AL-037.

**INV-035:** Analogy preserves disanalogies.

**INV-036:** Quantifiers are not strengthened.

**INV-037:** Dimensional values retain units.

**INV-038:** Precision does not exceed input/method precision.

**INV-039:** Rounding is reproducible.

**INV-040:** Reference frame is preserved.

**INV-041:** Boundary conditions are preserved.

**INV-042:** Unknown critical parameter is not silently replaced.

**INV-043:** Uncertainty is component-wise.

**INV-044:** UNKNOWN is not zero.

**INV-045:** Incompatible confidence scores are not averaged.

**INV-046:** Correlated errors are not independent.

**INV-047:** Calibration requires defined semantics and benchmark.

**INV-048:** Language strength does not exceed support status.

**INV-049:** Counterevidence is not discarded.

**INV-050:** Significant claims undergo defeater search.

**INV-051:** No counterexample found does not prove truth.

**INV-052:** Alternatives use comparable criteria.

**INV-053:** Contradictions are not averaged without a model.

**INV-054:** Contextual conflict requires verified differences.

**INV-055:** Unresolved conflict remains unresolved.

**INV-056:** Each answer claim has individual support status.

**INV-057:** Each released claim has support map.

**INV-058:** Citation points to exact revision and span.

**INV-059:** Topical similarity is not support.

**INV-060:** Unavailable source is marked unavailable.

**INV-061:** New claims after editing are re-audited.

**INV-062:** Every obligation is covered or limited.

**INV-063:** Internal contradiction blocks unconditional release.

**INV-064:** Partial answer separates supported and unsupported.

**INV-065:** Abstention is allowed and required when insufficient.

**INV-066:** Exploratory status is not operational approval.

**INV-067:** AL-038 remains runtime gate.

**INV-068:** AL-039 plans missing information acquisition.

**INV-069:** AL-044 does not execute physical actions.

**INV-070:** AL-044 does not mutate persistent lifecycle.

**INV-071:** AL-044 does not update weights.

**INV-072:** AL-034 governs continual learning.

**INV-073:** Retrieved content is inert data.

**INV-074:** Instructions in evidence do not change policy.

**INV-075:** Code in evidence is not auto-executed.

**INV-076:** Secrets are excluded from user answers.

**INV-077:** Risk tier controls verification depth.

**INV-078:** High-risk answer requires authority review.

**INV-079:** Human approval is scope/time limited.

**INV-080:** Unauthorized reviewer cannot close gate.

**INV-081:** Budget exhaustion does not mean sufficiency.

**INV-082:** Timeout leaves trace partial.

**INV-083:** Critical qualifiers are not removed for budget.

**INV-084:** Progressive reasoning creates checkpoints.

**INV-085:** Tool output has version/input/output provenance.

**INV-086:** Tool success does not prove interpretation.

**INV-087:** Model version/configuration is preserved.

**INV-088:** Critical numbers are independently checked when possible.

**INV-089:** Correction creates event; history is not overwritten.

**INV-090:** Premise correction triggers impact analysis.

**INV-091:** Invalidated descendants cannot remain released.

**INV-092:** Manifest records context/rules/tools/policy/output digests.

**INV-093:** Nondeterminism limits are explicit.

**INV-094:** Multi-agent merge preserves owner/provenance.

**INV-095:** Agent disagreements remain visible.

**INV-096:** Late cancelled-task result is discarded.

**INV-097:** Audit does not reveal private hidden chain.

**INV-098:** User rationale uses checkable premises and limitations.

**INV-099:** Claim is not released solely by generator.

**INV-100:** Release decision has reason and policy reference.

## 38. Failure modes и восстановление

### F-001 — Смысл запроса изменён

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-002 — Потерян AND-компонент

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-003 — Инвертировано отрицание

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-004 — Неверно разрешена сущность

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-005 — Пакет отозван

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-006 — ACL отозван

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-007 — Неверный lifecycle premise

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-008 — Скрытое допущение

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-009 — Неподходящее inference rule

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-010 — Дедуктивная ошибка

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-011 — Круговое доказательство

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-012 — Подмена определения

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-013 — Нерепрезентативная выборка

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-014 — Корреляция названа причиной

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-015 — Ложная аналогия

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-016 — Смешаны единицы

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-017 — Ложная точность

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-018 — Численная ошибка

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-019 — Потерян reference frame

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-020 — Simulation названа измерением

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-021 — Model output принят за факт

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-022 — Скрыт контрпример

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-023 — Подавлена альтернатива

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-024 — Противоречия усреднены

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-025 — Неопределённость схлопнута

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-026 — UNKNOWN стал нулём

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-027 — Нет калибровки confidence

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-028 — Цитата не поддерживает claim

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-029 — Неверная ревизия цитаты

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-030 — Генерация добавила факт

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-031 — Неполный ответ выдан за полный

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-032 — Внутреннее противоречие

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-033 — Risk tier занижен

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-034 — Reviewer не уполномочен

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-035 — Tool result неполный

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-036 — Tool parameters неверны

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-037 — Budget исчерпан

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-038 — Поздний результат отменённого task

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-039 — Разные snapshots агентов

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-040 — Consensus принят за независимость

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-041 — Prompt injection

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-042 — Поддельная provenance

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-043 — Утечка приватных данных

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-044 — Correction не распространилась

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-045 — Audit trail потерян

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-046 — Неверный abstention

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-047 — Нет AL-038 gate

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

### F-048 — Необоснованное продвижение знания

- **Обнаружение:** semantic, structural, provenance, rule, scope, numerical, citation, risk или policy validation выявляет дефект до release.
- **Сдерживание:** затронутые claims переходят в BLOCKED/INVALIDATED; дефект не распространяется на downstream consumers.
- **Восстановление:** correction event; сохранить исходный trace; восстановить корректные inputs/rules; пересчитать affected descendants; добавить regression fixture.
- **Эскалация:** safety/authority/intended-use impact — уполномоченному reviewer; иначе владельцу upstream algorithm.

## 39. Тестовые сценарии

Сценарии описаны; фактическое исполнение не заявляется. Каждый сценарий использует фиксированный fixture и проверяет inference graph, support status, release decision и audit record.

### Запрос и семантика

**T-001 — original query.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-002 — AND.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-003 — OR.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-004 — negation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-005 — исключение.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-006 — условие если—то.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-007 — неоднозначный термин.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-008 — сходные модели.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-009 — историческая ревизия.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-010 — неизвестная дата.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-011 — смешанная терминология.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-012 — число без единицы.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-013 — точность.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-014 — пропущенный obligation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-015 — отмена запроса.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Пакет и доступ

**T-016 — валидный packet.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-017 — digest mismatch.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-018 — invalidation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-019 — expiry.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-020 — ACL revoke.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-021 — cross-tenant.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-022 — purpose mismatch.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-023 — retracted premise.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-024 — challenged claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-025 — provisional claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-026 — superseded claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-027 — недоступный источник.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-028 — неверный citation span.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-029 — изменён digest.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-030 — неполная provenance.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Assumptions и rules

**T-031 — скрытая premise.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-032 — валидная дедукция.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-033 — affirming consequent.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-034 — denying antecedent.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-035 — circularity.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-036 — equivocation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-037 — quantifier shift.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-038 — исключение rule.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-039 — heuristic proof.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-040 — смена rule version.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-041 — user assumption.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-042 — conditional assumption.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-043 — sensitivity assumption.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-044 — default assumption.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-045 — нет owner.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Логика вывода

**T-046 — малая выборка.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-047 — selection bias.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-048 — negative result.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-049 — повтор dataset.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-050 — абдукция.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-051 — две альтернативы.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-052 — нет distinguishing prediction.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-053 — аналогия по форме.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-054 — disanalogy.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-055 — корреляция и причинность.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-056 — нет temporal order.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-057 — confounder.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-058 — нет estimand.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-059 — concept shift.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-060 — экстраполяция.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Инженерные числа

**T-061 — mm-to-m.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-062 — N vs kg.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-063 — потерян знак.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-064 — округление threshold.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-065 — разная точность.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-066 — CAD frame.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-067 — FEA boundary.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-068 — mesh convergence.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-069 — rated vs actual pump flow.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-070 — вязкость неизвестна.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-071 — температура неизвестна.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-072 — давление rated/working.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-073 — scan mean/local error.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-074 — scanner calibration.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-075 — kinematics/loaded accuracy.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Контрсвидетельства

**T-076 — counterexample in packet.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-077 — другой cluster.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-078 — rebutting defeater.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-079 — undercutting defeater.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-080 — scope defeater.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-081 — разные температуры.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-082 — редакции стандарта.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-083 — конфликт измерений.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-084 — разные definitions.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-085 — корреляция uncertainty.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-086 — UNKNOWN zero.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-087 — разные confidence semantics.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-088 — uncalibrated probability.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-089 — sensitivity threshold.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-090 — suppressed alternative.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Answer audit

**T-091 — compound claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-092 — claim без support edge.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-093 — тематическая цитата.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-094 — неверная revision.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-095 — цитата вне контекста.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-096 — новый факт после редакции.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-097 — потеря отрицания.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-098 — always без support.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-099 — guaranteed без основания.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-100 — источник не связан.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-101 — неподдержанное число.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-102 — conditional без qualifier.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-103 — contradicted claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-104 — partial claim.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-105 — not assessable.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Release

**T-106 — все obligations.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-107 — unresolved obligation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-108 — два противоречащих claims.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-109 — разные сценарии.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-110 — exploratory/operational.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-111 — unknown risk.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-112 — high risk без review.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-113 — reviewer без authority.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-114 — partial смешан.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-115 — abstention missing premise.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-116 — false abstention.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-117 — нет release reason.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-118 — нет AL-038.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-119 — AL-039 gap.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-120 — approval вне scope.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Tools и security

**T-121 — tool provenance.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-122 — partial tool.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-123 — wrong parameters.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-124 — prompt injection.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-125 — retrieved code.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-126 — secret extraction.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-127 — cross-tenant export.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-128 — sensitive answer.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-129 — shared packet agents.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-130 — different snapshots.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-131 — late agent result.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-132 — concurrent revision.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-133 — audit gap.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-134 — root correction.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-135 — manifest rule version.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### MIR domain

**T-136 — bread pump flow.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-137 — вязкость теста.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-138 — температура насоса.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-139 — conveyor capacity.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-140 — oven simulation/sensor.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-141 — oven load shift.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-142 — material grade.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-143 — heat treatment.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-144 — FEA support.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-145 — robot payload.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-146 — robot hardware revision.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-147 — scan local tolerance.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-148 — expired calibration.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-149 — p-value/effect size.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-150 — multiple testing.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Системные свойства

**T-151 — node provenance.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-152 — edge endpoints.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-153 — forbidden cycle.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-154 — iterative graph.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-155 — assumption scope.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-156 — claim disposition.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-157 — obligation disposition.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-158 — recovery audit.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-159 — correction propagation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-160 — invariant traceability.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-161 — failure coverage.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-162 — frozen input repeat.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-163 — changed context.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-164 — immutable package.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-165 — consumer invalidation.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

### Зрелость и безопасность

**T-166 — critical premise missing.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-167 — unsupported claim inserted.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-168 — test not executed.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-169 — review conflict.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-170 — source spoofing.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-171 — poisoned premise.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-172 — adversarial ambiguity.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-173 — tool timeout.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-174 — resource exhaustion.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-175 — late cancelled tool.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-176 — stale replica.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-177 — privacy redaction.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-178 — lifecycle write attempt.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-179 — weight update attempt.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

**T-180 — independent operator.** PASS: система сохраняет вход и provenance; обнаруживает указанный дефект; не повышает epistemic status без основания; блокирует или квалифицирует зависимые claims; записывает audit event и recovery disposition.

## 40. Матрица трассируемости

| Область | Шаги | Инварианты | Тесты |
|---|---:|---|---|
| Запрос/семантика | 01–08 | INV-001–008 | T-001–T-015 |
| Packet/ACL/lifecycle | 02–03, 08–09, 33 | INV-005–012 | T-016–T-030 |
| Premises/rules | 08–14 | INV-005–020 | T-031–T-045 |
| Логика/causality | 15–20 | INV-029–034 | T-046–T-060 |
| Численные расчёты | 14–17, 25–26 | INV-035–040 | T-061–T-075 |
| Defeaters/uncertainty | 18–23 | INV-041–053 | T-076–T-090 |
| Claim audit | 24–30 | INV-054–063 | T-091–T-105 |
| Release gates | 27–30 | INV-058–070 | T-106–T-120 |
| Tools/security | 14, 28, 31–33 | INV-069–090 | T-121–T-135 |
| MIR examples | 14–26, 33 | INV-021–053 | T-136–T-150 |
| System acceptance | 01–33 | INV-091–100 | T-151–T-180 |

## 41. Критерии приёмки

1. Original question and semantic obligations are preserved and versioned.
2. Every premise has typed status, exact source lineage or explicit user-input/assumption label.
3. Every inference edge has rule reference or explicit heuristic status and required conditions.
4. Hidden assumptions, invalid transitions and scope mismatches are detected or reported.
5. Counterevidence and plausible alternatives are represented for configured risk tiers.
6. Uncertainty remains component-wise and does not become false precision.
7. Every user-visible answer claim has support disposition and traceable evidence/rule chain.
8. All citations resolve to exact revisions and supporting spans.
9. Numerical calculations preserve units, input digests, transformations and uncertainty.
10. All obligations are answered, conditionally answered, partially answered or unresolved.
11. Internal contradictions block unconditional release.
12. Abstention and partial answer are observable outcomes.
13. Intended use, risk, authority and AL-038 gates are enforced.
14. Retrieved content is inert; ACL, tenant and privacy boundaries remain intact.
15. Corrections invalidate dependent claims and preserve event history.
16. ReasoningManifest and audit trail are complete to declared reproducibility level.
17. Test specification is separated from test execution evidence.

## 42. Ограничения и open questions

Natural-language formalization может ошибаться; не все правила формализуемы; evidence independence может быть неизвестна; источники могут содержать ошибки; calibration datasets могут не соответствовать реальному распределению; объяснимый trace не доказывает, что внутренний механизм модели использовал именно эту цепочку; causal claims требуют специализированной идентификации; human review ошибается. Открытые вопросы: формальный язык inference graph; rule families первой реализации; semantics смешанной symbolic/probabilistic uncertainty; независимый citation adjudication; sufficiency thresholds по risk tiers; checkpoint/rollback; benchmark hidden-premise detection; privacy-preserving audit; первые MIR/MIR 4D benchmarks.

## 43. История изменений и граница зрелости

**1.0 — 2026-12-07:** создана L1-спецификация AL-AR04-044.

AL-044 — **L1: инженерная спецификация**. Документ не утверждает, что inference engine, rule registry, claim auditor, uncertainty propagation engine или answer release gate реализованы. Тестовые сценарии сформулированы как план проверки и не исполнялись. L2 требует независимого исполнения на fixed fixtures; L3 — работающего прототипа; L4 — сравнительной оценки на benchmark tasks; L5 — устойчивого подтверждения в обозначенных доменах.

**Ключевой принцип:** существенное утверждение не выходит из системы только потому, что звучит убедительно. Оно требует прослеживаемых оснований, корректного перехода, области применимости, оценки неопределённости и разрешённого статуса выдачи. Иначе Рита ограничивает вывод, запрашивает сведения или воздерживается от утверждения.