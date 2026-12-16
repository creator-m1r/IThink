# Карта модулей AGI-runtime (IThink Unified Brain)

**Версия:** 0.3  
**Дата обновления:** 2026-12-15 (разделы 8–22: модули 61–105)  
**Статус:** спецификация переноса  
**Связь:** `00BA` · рецепты `07`–`26`, `27`–`105` (полнота покрытия — §7a) · такт `15` · `00T-14` (A291–A310)  
**Предыдущая шапка (сохранена для истории):** версия 0.2, дата 2026-12-10, связь «07–26, 61–64». Она не отражала фактический охват документа и заменена по результатам аудита v2.0 (N-05).

---

## 1. Назначение

Каркас runtime: бумага (L0) → помощник (L1) → автономия (L3) → мультиагент (L4), **без ломки контракта алгоритмов**.

---

## 2. Принципы

1. Единица времени — **такт** (`15`).  
2. Глобальная витрина — **Workspace** (`12`).  
3. Легальный выход — **Broadcast**.  
4. Полный след — **Episodic**.  
5. **Hard preferences** не нарушаются молча (`17`).  
6. Действие заземлено **эффектами** (`23`).  
7. Субстрат сменяем.

---

## 3. Модули

### Core loop
Ticker `15` · GoalStack `18` · Workspace/Attention `12``16``09` · Router/ActionSelector `13` · Broadcast `04`

### Inference
Sense/Parse `01``21` · SituationModel/Events `26` · Model/Alt `07` · PredictiveLoop `11` · Verify · Decide `04`

### Value & exploration
Preferences `17` · Curiosity `22` · DualControl MB/MF `25` · ConflictControl `24`

### Social
OtherModels `19` · Language `21`

### Memory & meta
Episodic/Structured `14` · SelfModel/Meta `20` · Policy

### Adapters
HumanPaper · Tools · MultiAgentBus

---

## 4. Шина (кратко)

```text
Sense → Event/Situation update → Attention → Workspace
  → Router → Processor → ActionSelector (MB/MF arbitrate)
  → Act (grounded effects) → Compare/Error
  → Conflict? → Control
  → Broadcast → Episodic + Policy + maybe Structured
  → Meta → next tick
```

---

## 5. Инварианты (расширенные)

1. Episode на каждый такт.  
2. Predict до outcome (или ретро-метка).  
3. Alternatives для сильных гипотез.  
4. Capacity-bounded workspace.  
5. Hard P + audit.  
6. Confidence от evidence.  
7. Other-beliefs ≠ world.  
8. Meta stop/handoff.  
9. **Expected effects** у автономного Act.  
10. **Open conflicts** объявляются в Broadcast.  
11. **control_mode** MB/MF/hybrid явен.  
12. Ситуация/event_id текущие.

---

## 6. Уровни L0–L4

Как в v0.1: от бумажного такта до мультиагента.  
Документация рецептов поддерживает L0–L1 сейчас; L2+ — по этой карте.

---

## 7. Главная формула

**Событие держит контекст.  
Такт двигает агента.  
MB/MF делят скорость и гибкость.  
Контракт один — среда исполнения разная.**

---

## 7a. Полнота покрытия runtime (расширение 2026-12-15, N-06)

Аудит v2.0 установил: разделы 8–22 описывают модули для 61–105, но 29 рецептов диапазона 27–60 не имеют ни модуля, ни явно объявленного исключения. Ниже — фактическая карта. Она не добавляет новых модулей; она фиксирует, что покрыто, а что нет.

| Диапазон | Покрытие в этом документе | Статус |
|---|---|---|
| 07–26 | §3, группы Core loop / Inference / Value / Social / Memory & meta | покрыто |
| 27–39 | — | **не внесено** |
| 40 | §22, как handoff-получатель | упомянуто, не модуль |
| 41–42 | — | **не внесено** |
| 43 | §22, как handoff-получатель | упомянуто, не модуль |
| 44–54 | — | **не внесено** |
| 55–57 | §22, как профильные handoff | упомянуто, не модуль |
| 58–60 | — | **не внесено** |
| 61–88 | §8–§15 | покрыто |
| 89–96 | §15–§16 | покрыто |
| 97–100 | §17 | покрыто |
| 101–105 | §18–§22 | покрыто |

**Точный список не внесённых:** 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 41, 42, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 58, 59, 60.

**Что это означает.** Отсутствие модуля не означает, что рецепт признан ненужным для runtime: причина отсутствия нигде не объявлена. Это незакрытый пробел трассируемости по `AGENTS.md` §4 п.7 и §6, а не решение об исключении.

**Правило.** Пока пробел не закрыт, рецепты 27–60 доступны как библиотека процедур, но не как модули runtime. Исполнитель не вправе считать их «необязательными»; он обязан зафиксировать, что для нужной операции модуль отсутствует, и либо использовать рецепт напрямую, либо поднять вопрос о внесении модуля. Закрытие пробела внесено в `docs/experiments/22_EXTENSION_CLOSURE_LOG.md` как открытый пункт.

**Связь с 00T-14.** Временное назначение причинного вклада при отсроченных последствиях (A291–A310) описано в `00T-14_TEMPORAL_CREDIT_ASSIGNMENT_AND_DELAYED_OUTCOMES.md`. Оно относится к §14 (диагностика ошибки прогноза) и §15 (ревизия модели), но отдельного модуля в этой карте пока не имеет; статус — исследовательская спецификация, не runtime-модуль.

---
---

## 8. Расширение runtime: доступ, агентность, метаконтроль и переносимость

Новые процедурные контракты:
- `61_CONSCIOUS_ACCESS_AND_GLOBAL_INFORMATION_AVAILABILITY`: локальная обработка → кандидат → доступность в Workspace → глобальная маршрутизация; доступность не трактуется как истинность или субъективное переживание.
- `62_AGENCY_ATTRIBUTION_AND_ACTION_OUTCOME_COMPARISON`: прогноз до действия → команда → подтверждение исполнения → наблюдение → причинная атрибуция → коррекция.
- `63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL`: декомпозиция неопределённости → оценка компетенции → калибровка → решение VERIFY/DEFER/ABSTAIN/ESCALATE.
- `64_SUBSTRATE_INDEPENDENT_COGNITIVE_EXECUTION_AND_RESOURCE_ADAPTATION`: обнаружение среды → восстановление единого состояния → ресурсный план → исполнение → проверка контракта → миграция и восстановление.

Все четыре рецепта используют одну Cognitive Identity, единый Working State и общую Long-Term Memory. Параллельные backend-ы и устройства — вычислительные носители, а не самостоятельные субъекты. Результаты возвращаются в общий runtime только с provenance, версиями и статусом проверки.

Рецепт 64 расширяет 00AA и не заменяет его: 00AA описывает общую экономику ресурсов, 64 — конкретную процедуру сохранения алгоритмического контракта при смене устройства и backend-а. Рецепт 61 дополняет 12, но не заменяет его протокол Broadcast.


---

## 9. Runtime: Integrated State, World Simulation and Research Loop

- **65 Integrated State:** единственный версионируемый снимок текущей ситуации, целей, сущностей, наблюдений, claims, памяти, конфликтов, неопределённости и самомодели.
- **66 World Model:** изолированное исполнение прогнозных и контрфактических сценариев на копии baseline; simulated events никогда не смешиваются с реальными эпизодами.
- **67 Research Agenda:** генерация вопросов из пробелов, конфликтов, prediction errors и границ компетенции; вопросы проходят проверку тестируемости, ценности, стоимости и риска.
- **68 Experimental Learning:** регистрация гипотез и прогнозов до эксперимента, контролируемый сбор данных, анализ, независимое воспроизведение и versioned knowledge revision.

Новый логический цикл:

`Integrated State → Goal/Question → Hypotheses → World Simulation → Experiment Design → Authorized Action/Observation → Evidence Evaluation → State Revision → Next Tick`

Этот цикл расширяет, но не заменяет 15. 65 — интеграционный контракт; 66 — изолированный симулятор; 67 — постановка исследования; 68 — экспериментальная проверка. Все используют одну Cognitive Identity и общий журнал. Ни один внутренний сценарий не становится фактом без наблюдения, а ни одно изменение кода/полномочий не производится автоматически.

Документы 65–68 имеют статус L1. EXP-65–68 не выполнены; уровни L2+ не заявляются.


---

## 10. Runtime: Temporal Continuity, Internal Dialogue, Abstraction and Discovery

- **69 Cognitive Continuity:** восстановление одного Cognitive Identity из проверенного snapshot и журнала; пропуски, реконструкции и конфликты остаются явными.
- **70 Perspective Coordination:** временные режимы анализа формируют и проверяют альтернативные позиции в общем контексте; нет независимых внутренних субъектов или раздельной памяти.
- **71 Concept Hierarchy:** уровни понятий связаны с конкретными примерами, типизированными отношениями, границами применимости и версиями.
- **72 Algorithm Discovery:** обнаружение пробела → сбор трасс → пространство кандидатов → формальный контракт → validation/holdout → governance gate → допуск в каталог.

Дополнение к общему циклу:

`Integrated State → Continuity Check → Goal/Question → Perspective Generation → Evidence/Critique → Concept Abstraction → Candidate Procedure Synthesis → Validation → Governed State/Catalog Revision → Next Tick`

Цикл расширяет 15 и рецепты 65–68, не заменяя их. Все позиции, понятия, кандидаты алгоритмов и результаты принадлежат одной Cognitive Identity. Сценарий не становится фактом без наблюдения; синтезированный алгоритм не получает права исполнения и изменения собственных полномочий автоматически.

Рецепт 70 — внутренний процедурный диалог, а не мультиагентная онтология. Параллельные backend-ы могут ускорять вычисление, но не создают отдельных внутренних субъектов. Рецепт 72 не отменяет catalog gate и запрет упрощения из AGENTS.md.

Документы 69–72 имеют статус L1. EXP-69–72 не выполнены; уровни L2+ не заявляются.


---

## 11. Runtime: Functional Coverage, Contracts, Lineage and Governed Repair

Добавляется контрольный слой поверх существующего когнитивного цикла:

1. **73 Gap Monitor** строит coverage map требований и отмечает неподтверждённые переходы.
2. **74 Contract Checker** проверяет структурную, временную, семантическую и полномочную совместимость соседних операций.
3. **75 Lineage Recorder** связывает source artifacts, transformations, assumptions, derived claims и decisions.
4. **76 Repair Gate** оценивает варианты закрытия подтверждённого пробела в изолированной среде и требует регрессионной проверки, rollback и отдельного утверждения.

Поток:
`Requirement → Graph Coverage → Contract Compatibility → Data Lineage/Loss Audit → Repair Candidate → Isolated Tests → Regression/Holdout → Approval → Versioned Runtime Update`

Этот слой не должен запускать постоянный полный аудит на каждом такте без оценки стоимости. Runtime может использовать инкрементальные проверки при изменении графа/контракта, а полную проверку — по расписанию или при критическом изменении. Любой пропуск проверки должен быть отражён в статусе покрытия, а не скрыт ради скорости.

Ни один candidate repair не меняет production runtime, каталог, цели или полномочия без отдельного разрешения. L1; EXP-73–76 не выполнены.


---

## 12. Runtime: Process Progress, Cycle Control, Resource Metareasoning and Completion Gate

Добавляется отдельный метаконтрольный слой, связанный с общей Cognitive Identity и единым Working State:

1. **ProgressLedger (77):** сравнение snapshots состояния задачи и критериев; evidence delta; regression delta; неопределённость измерения.
2. **CycleMonitor (78):** поиск повторяющихся состояний/операций и циклов; классификация legitimate/suspected/unproductive/unknown; контроль идемпотентности внешних эффектов.
3. **ResourceController (79):** учёт hard/soft budgets, safety reserve, VOC и альтернативных вычислений; checkpoint, pause и handoff.
4. **CompletionGate (80):** проверка исходного контракта, evidence bundle, независимости проверки, остаточных проблем и ограниченной формулировки результата.

Событийная последовательность:
`Baseline → Execute → Record Trace → Measure Delta → Detect Cycle/Retry → Allocate Next Computation → Verify Evidence → Completion Verdict`.

Контрольные правила:
- мониторинг не должен поглощать ресурсы, необходимые для предметного вычисления и безопасного завершения;
- отсутствие активности не является ни прогрессом, ни завершением;
- UNKNOWN остаётся отдельным verdict при неполной трассе или недостаточном evidence;
- ресурсная остановка прекращает вычисление, но не присваивает задаче COMPLETE;
- автоматическое подавление повторов не должно удалять историю или блокировать легитимные итерации;
- CompletionGate не принимает вывод самого исполнителя как независимое доказательство;
- safety reserve, rollback и handoff остаются доступны при остановке.

Рецепты 77–80 имеют L1; EXP-77–80 не выполнены. Runtime-реализация, доказательство оптимальности и независимая валидация не заявляются.


---

## 13. Runtime: Error Episodes, Lesson Candidates and Generalization Guard

Вводится слой обучения на опыте ошибок, который пишет в единый Working State и Long-Term Memory только версионированные записи с provenance:

1. **ErrorEpisodeStore (81):** сохраняет исходные traces, baseline, prediction, outcome, measurement quality, contract/environment versions, first observed divergence, stage tags и конкурирующие cause hypotheses.
2. **LessonCandidateBuilder (82):** сравнивает независимые episodes, строит dependence graph, включает successful/negative cases, формирует falsifiable conditions и preventive action candidate.
3. **PriorCaseRetriever (83):** индексирует эпизоды и уроки; возвращает многомерную similarity, mechanism compatibility, context shifts, negative analogues и предупреждения о retrieval bias.
4. **GeneralizationGuard (84):** выполняет boundary/out-of-envelope evaluation, holdout isolation, negative-transfer analysis, regression checks, shadow mode и rollback recommendation.

Поток:
Current Trace → Error Episode → Attribution/Provenance → Historical Case Retrieval → Lesson Candidate → Applicability Envelope → Holdout/Negative/Regression Tests → Approval → Versioned Knowledge Update.

Обязательные runtime-ограничения:
- ошибка, failure, near miss, внешняя неисправность и дефект спецификации остаются разными статусами;
- retrieved episode не подменяет текущие наблюдения;
- один первоисточник не считается несколькими независимыми подтверждениями;
- candidate lesson не меняет policy, код, цели или полномочия;
- активное применение ограничено утверждённой Applicability Envelope;
- UNKNOWN/out-of-envelope вызывает abstention или ручную проверку;
- новые версии не стирают прежние episodes, правила, контрпримеры и rollback trail;
- 84 может рекомендовать REJECT/RESTRICT/SHADOW/LIMITED_ADMISSION/RETEST/RETIRE, но governance approval остаётся отдельным действием.

Рецепты 81–84 имеют L1; EXP-81–84 не выполнены. Runtime-реализация и эффективность не заявляются.


---

## 14. Runtime: Forecast Ledger, Causal Diagnosis and Model Change Control

Новые runtime-компоненты работают поверх общей версионированной памяти и не обходят контракты 73–76:

1. **ForecastLedger (85):** immutable pre-action forecast records, targets, horizons, model version, baseline, uncertainty, outcome protocol and provenance. Outcome join разрешён только при совпадении target/units/context/horizon и подтверждённом execution status.
2. **ForecastErrorDiagnoser (86):** residual profiles, first-divergence intervals, scenario/execution/measurement/model error decomposition, competing-cause hypotheses, identifiability status and diagnostic test plan.
3. **CounterfactualEvaluationGate (87):** estimand contract, treatment-version consistency, positivity/overlap, exchangeability assumptions, missingness/selection diagnostics, sensitivity and transportability checks. При NOT_IDENTIFIED численная контрфактическая претензия блокируется.
4. **CausalModelChangeController (88):** evidence bundle, model delta, dependence audit, split isolation, replay, shadow mode, regression, applicability envelope, separate approval, versioned admission and rollback.

Data flow:
`Forecast → Execution ACK → Outcome Observation → Evaluation → Error Diagnosis → Identification Gate → Candidate Model Delta → Independent Validation → Approval → Admission/Rollback`.

Runtime-ограничения:
- Forecast Record фиксируется до действия; ретроспективный прогноз маркируется отдельно;
- factual observations, model predictions, simulations и hypotheses имеют разные типы данных;
- отсутствие фактического контрфактического исхода не заполняется генерацией модели;
- calibration не объявляется по единичному случаю и не переносится между средами без проверки;
- scenario deviation не смешивается с model miscalibration;
- одинаковая первичная запись не учитывается несколько раз после преобразования/копирования;
- candidate model работает в shadow mode до отдельного approval;
- hard constraints имеют veto; рост среднего score не отменяет safety constraints;
- rollback восстанавливает parent version, сохраняя provenance и regression evidence.

Все рецепты 85–88 имеют L1; EXP-85–88 не выполнены. Runtime-реализация не заявляется.


---

## 15. Runtime: Latent Candidate Registry, Equivalence Class and Sequential Experiment Control

Новый слой работает внутри одного runtime и общей Cognitive Identity. Он не создаёт независимых внутренних агентов, отдельной долговременной памяти или самостоятельных полномочий.

1. **ResidualStructureAnalyzer (89):** сохраняет model version, target, residual formula, baseline, quality checks, split lineage, measurement/source-dependence diagnostics и candidate signatures. Генерирует несколько LFC, а не утверждает скрытую причину.
2. **CausalStructureSpace (90):** хранит graph formalism, Assumption Set, candidate structures, equivalence relation, invariant features, partial orientations, bounds и search completeness. Неполный поиск не маркируется как полный.
3. **DiscriminatingDesignSelector (91):** строит registry наблюдений/измерений/вмешательств, прогнозы для каждой гипотезы, target-specific discrimination, VOI, cost/risk, sensitivity и safety/authority verdict. Выход — protocol draft, не команда исполнения.
4. **SequentialEvidenceController (92):** хранит round ledger, protocol versions, assignment, provenance, sequential method, repeated looks, stopping boundaries, amendments и verdict. Передаёт результат в CompletionGate (80) и candidate revision (42/88).

Data flow:
`Residual Audit → LFC Register → Model Equivalence Space → Target Query → Candidate Designs → Safety/Authority Gate → Preregistered Campaign → Sequential Evidence Ledger → Stop/Continue Decision → Independent Completion Review → Governed Revision`.

Runtime-ограничения:
- фактические наблюдения, модельные predictions, simulations и latent hypotheses имеют разные типы;
- latent factor candidate не является observed node;
- graph equivalence всегда относится к конкретным data regimes и assumptions;
- candidate set может быть incomplete, и это отражается в provenance;
- target query не меняется задним числом;
- измерение не маркируется вмешательством без изменения исследуемой системы;
- safety/legal/consent/authority hard gates имеют veto;
- experiment selection не запускает действие;
- repeated looks требуют подходящей sequential inference method;
- fixed-sample significance не объявляется anytime-valid после произвольного peeking;
- structural NOT_IDENTIFIED не исправляется одним увеличением выборки;
- STOP_FOR_RESOURCE и STOP_FOR_SAFETY не означают COMPLETE;
- никакая модель/политика/цель/полномочие не меняется без общего approval, versioning и rollback.

Все рецепты 89–92 имеют L1; EXP-89–92 не выполнены. Runtime-реализация не заявляется.


---

## 16. Runtime: Measurement Comparability, Shift Diagnosis, HTE and Target Transport (93–96)

Модули работают в едином runtime и общей Cognitive Identity. Они не создают независимые долговременные памяти, отдельные цели или дополнительные полномочия.

1. **MeasurementComparabilityRegistry (93):** хранит construct/indicator definitions, measurement models, calibration, uncertainty budget, anchor candidates, partial invariance, forbidden comparisons и provenance.
2. **ShiftDiagnosisEngine (94):** хранит source-target environment pairs, shift signatures, support diagnostics, measurement/selection/policy/temporal hypotheses, decomposition assumptions, remainder и unresolved causes.
3. **HeterogeneousEffectEvaluator (95):** хранит estimand, scale, prespecified modifiers, interaction estimates, multiplicity family, shrinkage, power, sensitivity, replication status и use restrictions.
4. **TargetTransportEstimator (96):** хранит source/target populations, selection diagram, adjustment set, positivity diagnostics, estimator, weights, ESS, identified set, uncertainty и sensitivity.

Data flow:
`Environment Registry → Measurement Gate → Shift Diagnosis → Causal Identification/Mechanism Validity → HTE Evidence → Target Transport Estimate → Independent Review → Governed Decision`.

Runtime contracts:
- source и target environments имеют immutable IDs и definitions;
- construct labels не подменяют semantic equivalence;
- raw observations не перезаписываются при harmonization;
- measurement invariance scope-specific;
- shift classification связан с factorization/assumptions;
- domain classifier не считается causal diagnosis;
- decomposition сохраняет order, interaction и remainder;
- effect heterogeneity хранит scale и multiplicity family;
- post-treatment variables не назначаются baseline modifiers автоматически;
- subgroup discovery и confirmation имеют разные statuses;
- target transport хранит selection diagram и sufficient adjustment set;
- positivity, overlap, ESS и extreme weights обязательны;
- doubly robust не считается защитой от unmeasured bias;
- несколько допустимых DAG дают identified set или sensitivity envelope;
- никакая оценка не запускает deployment/action без authority, safety, utility, fairness, independent validation и rollback review.

Все рецепты 93–96 имеют L1; EXP-93–96 не выполнены. Runtime-реализация не заявляется.


---

## 17. Runtime: Decision Tradeoffs, Ambiguity, Commitment and Delegation (97–100)

Модули принадлежат единому runtime и одной Cognitive Identity. Они не создают независимых долгосрочных целей, владельцев полномочий или отдельных persistent memories.

1. **DecisionTradeoffRegistry (97):** Decision Contract, alternatives, hard constraints, criteria, units, preference IDs, dominance graph, Pareto set, tradeoff assumptions, sensitivity and unresolved conflicts.
2. **AmbiguityDecisionEvaluator (98):** model-family registry, ambiguity-set provenance, nominal/best/worst outcomes, regret, robustness frontier, tail risks and model-sensitive choices.
3. **CommitmentGateController (99):** stages, checkpoint conditions, option-preservation graph, rollback envelope, sunk/future cost ledger, stop conditions and irreversible-action approvals.
4. **HumanAIDelegationController (100):** authority matrix, competence envelope, selective-risk/coverage evidence, autonomy scope, abstention/defer rules, handoff packet, acknowledgement, override and reliance audit.

Runtime contracts:
- Goal and preference IDs remain externally traceable and cannot be silently rewritten.
- Hard constraints are non-compensatory.
- Weights and utility functions require source and explicit scope.
- Pareto set and ranking sensitivity are retained.
- Robustness certificates refer to a versioned ambiguity set and loss function.
- Worst-case and nominal decisions remain distinguishable.
- Rollback claims require an actual recovery test and residual-loss report.
- Stage transitions require fresh evidence gates.
- Human handoff is incomplete until receiver acknowledgement.
- Confidence does not grant authority.
- Abstention is monitored for downstream omission, delay and false reassurance.
- Autonomy scope is immutable during an active decision unless a governed update is approved.
- Every decision stores input snapshot, model versions, evidence, assumptions, alternatives, selected mode, authority and outcome.
- No autonomous modification of mission, preferences, safety constraints or authority.

All recipes 97–100 remain L1; EXP-97–100 are planned, not executed. Runtime code and practical effectiveness are not claimed.


---

## 18. Runtime: мониторинг незапланированных последствий (101)

**UnplannedConsequenceMonitor** — специализированный модуль наблюдения после действия. Он расширяет мониторинг за пределы заранее зарегистрированных прогнозных переменных, не заменяя 85/86 и причинные алгоритмы.

Обязательные записи:
- immutable action/plan/forecast versions;
- forecast coverage and detection coverage;
- baseline and follow-up observations;
- source and measurement quality;
- affected units and stakeholder groups;
- UCC register and candidate mechanisms;
- causal status, estimand, assumptions and identification limits;
- severity, distribution, delay and reversibility;
- authorized escalation and acknowledgement;
- residual unknowns and closure criteria.

Контракты runtime:
- мониторинг ведётся в рамках одной Cognitive Identity и общего Working State;
- неизвестные группы/домены отражаются как coverage gaps;
- новые сигналы не перезаписывают исходный forecast;
- причинная атрибуция отделена от регистрации сигнала;
- причинные методы выбираются и проверяются специализированными модулями;
- поиск по множеству метрик сохраняет процедуру контроля ложных открытий;
- положительные и отрицательные эффекты по разным группам сохраняются раздельно;
- safety escalation исполняется только уполномоченным механизмом;
- 101 не меняет цели, предпочтения, полномочия, runtime policy или код;
- закрытие записи не объявляется доказательством отсутствия иных последствий.

Статус: L1; EXP-101-01–12 не выполнены; программная реализация не заявляется.


---

## 19. Runtime: локально-системная согласованность (102)

**LocalSystemAlignmentAuditor** выполняет cross-level audit между целями системы и локальными целями подсистем в рамках одного Cognitive Identity.

Обязательные записи:
- versioned system boundary and goal hierarchy;
- local objective and metric registry;
- proxy validity envelope and proxy-gap evidence;
- interdependency graph and typed flow edges;
- cost/risk/workload displacement ledger;
- aggregation rules and assumptions;
- local/system alignment relations;
- counterexamples and model alternatives;
- warrant-debt register;
- handoff owner, authorization and closure evidence.

Контракты:
- локальные метрики не подменяют системные цели;
- границы и исключённые участники видимы;
- неизвестные потоки сохраняются как UNKNOWN;
- сумма локальных оптимумов не объявляется глобальным оптимумом;
- изменения KPI и стимулов требуют версии и повторной проверки;
- причинность не выводится из корреляции;
- нормативные конфликты передаются владельцу цели;
- 102 не изменяет runtime policy, бюджет, распределение ресурсов и права;
- 101 получает ссылки на фактически обнаруженные unintended outcomes;
- 97/98 получают формализованные альтернативы и модельные неопределённости.

Статус: L1; EXP-102-01–12 не выполнены; программная реализация не заявляется.


---

## 20. Runtime: диагностика и локализация эпистемических противоречий (103)

**ContradictionLocalizer** принимает конфликтующие Claim Records и создаёт версионируемый Contradiction Case.

Обязательные записи: исходные claims; provenance; context alignment; formalization/assumptions; minimal conflict sets; source localization; competing explanations; impact map; discriminating tests; authority and handoff status.

Контракты:
- различает реальное противоречие, кажущееся расхождение и UNKNOWN;
- не смешивает время события и время получения свидетельства;
- не считает копии независимыми источниками;
- сохраняет поддержку и опровержение как отдельные записи;
- локализует конфликт и не аннулирует всю модель;
- не выводит произвольные заключения из P и not-P;
- не использует coherence/majority/recency как автоматическое правило истины;
- не меняет модель мира: revision/admission остаётся в 42/88 с отдельным approval;
- единая Cognitive Identity и общий Working State сохраняют весь audit trail.

Статус: L1; EXP-103-01–12 не выполнены; программная реализация не заявляется.


---

## 21. Runtime: аудит возможностей наблюдения и отрицательного свидетельства (104)

**NonObservationAuditor** создаёт NOA Case и Absence Warrant Record. Он не выводит глобальное отсутствие из отсутствия записи.

Обязательные записи: Target Proposition; scope; Observation Opportunity Ledger; Detection Capability Profile; Observation Coverage Matrix; Missingness/Censoring Record; Search Completeness; Negative Evidence Assessment; Absence Warrant; next observation request.

Контракты:
- сначала проверяется возможность наблюдения, затем сила отрицательного результата;
- канал должен быть активен, релевантен и валидирован для целевого явления;
- отсутствие регистрации, отрицательный тест, ниже предела обнаружения и структурный ноль — разные состояния;
- denominator возможностей наблюдения обязателен для количественных утверждений о coverage;
- зависимые отрицательные каналы не суммируются как независимые;
- неполнота корпуса ограничивает вывод корпусом и версией;
- пропуски/цензурирование не превращаются в ноль;
- вывод об отсутствии ограничен областью и предпосылками;
- единая Cognitive Identity и общий Working State сохраняют весь audit trail.

Статус: L1; EXP-104-01–12 не выполнены; программная реализация не заявляется.


---

## 22. InformationReachabilityMapper (105)

**Роль:** внутренний модуль единого когнитивного runtime для построения карты информационной достижимости и границ наблюдаемости внешней/моделируемой системы.

**Не является:** самостоятельным агентом, отдельным разумом, selector следующего действия, экспериментальным исполнителем или источником автоматического разрешения на изменение оборудования/доступа.

**Поток:**
`Working State → Map Boundary → Target Quantity Registry → Channel Inventory → Observation Transformation Chain → Geometry/Topology + Temporal Coverage → Model Observability → Practical Measurement Capability → Limitation Classification → Conditional Reachability Graph → Independent Validation → Versioned IRM → Working State`.

**Профильные handoff:** 40 — ценность познавательного действия; 43 — кандидаты скрытых переменных; 68 — управляемая проверка гипотезы; 91 — выбор различающего измерения/вмешательства; 94 — диагностика сдвига среды; 104 — обоснование конкретного вывода об отсутствии; 55 — зависимость каналов; 56–57/93 — преобразования, recoverability и сопоставимость измерений.

**Обязательные поля сообщения:** map_version, target_quantity_id, scope, configuration, status, assumptions, provenance, uncertainty, limitations, validation_level, stale_conditions, unresolved_questions.

**Запреты:** не превращать непокрытую область в утверждение об отсутствии; не выводить невозможность из отсутствия ресурсов/доступа; не считать модельную observability проверенной; не считать несколько зависимых каналов независимыми; не выполнять физическое действие без отдельного authority/safety gate.

**Состояние:** спецификация L1; EXP-105-01–12 не выполнены; модуль не реализован как runtime-код.


---

## 23. Runtime: связывание эпизодов и непрерывность модели ситуации (107)

**SituationContinuityGraphBuilder** связывает локальные Episode/Situation Models в более протяжённую модель ситуации, сохраняя различие между непрерывностью ситуации, связью между отдельными ситуациями и технической преемственностью Cognitive Identity.

**Поток:**

`Episode A/B → Provenance Audit → Transition Type → Context/Entity/Relation/Goal Comparison → Gap & Coverage Audit → Competing Continuity Hypotheses → Temporal/Causal Compatibility → Memory Source Attribution → Component-wise Evidence → Scoped Continuity Decision → Versioned Situation Continuity Graph → Consumer Handoff`.

**Входные контракты:** 26/36 предоставляют сегментированные эпизоды и основания границ; 30 — кандидаты идентичности сущностей; 32 — извлечённые воспоминания с источниками; 104/105 — пробелы и возможности наблюдения; 106 — временные интервалы и частичный порядок; 103 — конфликтующие claims и минимальные конфликтные наборы.

**Выходные статусы:** CONTINUOUS, CONTINUOUS_WITH_CHANGE, RELATED_BUT_SEPARATE, NEW_SITUATION, DISCONTINUOUS, UNRESOLVED, INSUFFICIENT_EVIDENCE.

**Обязательные поля:** episode_pair, transition_type, context_comparison, entity_and_relation_evidence, goal_continuity, gap_coverage, memory_source_attribution, competing_hypotheses, temporal_constraints, causal_status, provenance, uncertainty, decision_scope, bridge_version, stale_conditions, downstream_restrictions.

**Запреты:** не склеивать эпизоды только по сходству контекста, общей цели или повторной идентификации объекта; не трактовать отсутствие наблюдения как неизменность состояния; не смешивать воспоминание и наблюдение; не считать временную смежность причинностью; не превращать UNRESOLVED в CONTINUOUS в downstream-модуле; не считать ситуацию, Cognitive Identity и субъективный опыт одним понятием.

**Состояние:** спецификация L1; EXP-107-01–16 не выполнены; программная реализация не заявляется.


---

## 24. Runtime: версионируемая модель мира и непрерывное прогнозирование состояния (108)

**PersistentWorldStateManager** поддерживает версионируемое состояние моделируемого мира, раздельные модели переходов и наблюдаемых исходов, а также журнал прогнозов на нескольких временных горизонтах. Он не является источником истины и не заменяет локальные event/situation models.

**Поток:**

`Evidence + Prior World State → Provenance/Time Audit → Entity & Relation Resolution → State Delta → Unknown/Conflict Preservation → Versioned World State → Transition Model → Outcome Model → Multi-horizon Forecast Ledger → Alternative Trajectories → Constraint & Applicability Audit → Observation Discrimination → Forecast/Outcome Matching → Error Diagnosis → Shadow Model Revision → Version Admission/Rollback → Working State`.

**Входные контракты:** 11 — локальный prediction loop; 23/26/107 — действия, события и непрерывность ситуации; 30 — entity correspondence; 43 — latent candidates; 56 — uncertainty propagation; 64/79 — portable execution and resource budgets; 66 — scenario simulation; 85/86 — forecast/outcome comparison and error diagnosis; 88 — governed causal-model revision; 103–106 — contradiction, non-observation, reachability and temporal alignment.

**Обязательные записи:** World State Record (scope, version, parent, valid_time, recorded_time, entities, attributes, relations, processes, constraints, latent_candidates, unknowns, evidence_refs, uncertainty, assumptions, applicability, stale_conditions); separate Transition Model and Outcome Model; immutable Forecast Ledger; Model Delta; validation and rollback records.

**Контракты:**
- OBSERVED, MEASURED, DERIVED, INFERRED, HYPOTHESIS, PREDICTED, RECALLED, CONFLICTED, UNKNOWN, NOT_APPLICABLE и STALE не взаимозаменяемы;
- transition dynamics и predicted outcomes хранятся раздельно;
- прогнозы регистрируются до результата и не переписываются задним числом;
- несколько совместимых состояний и неизвестные переменные сохраняются;
- отсутствие наблюдения не трактуется как отсутствие изменения;
- симуляция 66 не становится эпизодической памятью о реальном событии;
- причинные изменения проходят change-control 88;
- при нехватке ресурсов ветви получают NOT_EVALUATED, а не молча удаляются;
- все обновления версионируются, предыдущая версия доступна для аудита и rollback;
- модель ограничена scope, временным горизонтом и applicability envelope;
- прогноз не выдаёт разрешение на действие; физическое исполнение требует отдельного authority/safety gate.

**Статус:** спецификация L1; EXP-108-01–18 не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 25. Runtime: адаптивное внимание и планировщик вычислительных ресурсов (109)

**AdaptiveAttentionComputeScheduler** превращает кандидатов внимания из AL-16 и заявки модулей в проверяемое распределение вычислительных/сенсорных ресурсов. Он не выбирает цели и не отменяет ограничения AL-79; он планирует операции внутри утверждённых квот.

**Поток:**

`Attention Candidates + Work Items → Protected Obligations → Work/Compute Decomposition → MVC & VOI Estimation → Multi-Resource Costing → Safety/Deadline/Dependency Gates → Budget-Constrained Allocation → Aging/Anti-Starvation → Checkpoint & Execution → Actual Marginal Gain → Miss/Starvation Audit → Monitoring Cadence Update → Allocation Trace`.

**Входные контракты:** 09 — working-memory load; 12/13/15 — Workspace, routing and cycle; 16 — attention candidates; 17–18 — goals/value; 40/68/91 — information-seeking and experiment requests; 56 — uncertainty; 64 — portable execution; 79 — hard budgets and degradation; 85–87/92 — forecasts, errors and evidence stopping; 103–105 — conflicts, non-observation and reachability; 108 — world-state components, staleness and forecast ledger.

**Обязательные записи:** Work Item; Compute Action; Resource Vector; structured priority vector; MVC estimate and calibration; VOI per Target Query; protected reserves; Allocation Record; Deferred Work Item; checkpoint state; actual cost and marginal gain; starvation/deadline/missed-event audit.

**Контракты:**
- MVC и VOI различаются; оценка относится к конкретному следующему действию и текущему бюджету;
- приоритет не равен квоте, а исходные компоненты приоритета не сводятся безвозвратно к одному score;
- CPU, RAM, energy, latency, I/O и sensor duty-cycle имеют независимые ограничения;
- safety, authority, privacy, hard limits и protected reserves не обходятся планировщиком;
- каждая отложенная задача сохраняет причину и условие повторного рассмотрения;
- aging предотвращает starvation; switching cost и checkpoint учитываются;
- фактическая предельная польза сравнивается с предварительным прогнозом, прошлые записи не переписываются;
- редкий мониторинг не понижается только из-за отсутствия наблюдавшихся событий;
- при нехватке бюджета ветви остаются в очереди/NOT_EVALUATED, а не удаляются;
- AL-109 не создаёт вторую Cognitive Identity и не объявляется механизмом субъективного сознания.

**Статус:** спецификация L1; EXP-109-01–20 не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 26. Runtime: глобальная координация когнитивных процессов и параллельный Workspace (110)

**GlobalCognitiveCoordinator** управляет Task Contracts, неизменяемыми Workspace Snapshots, локальными Proposals, причинным контекстом сообщений, конфликтными наборами и транзакционным commit. Локальные процессы не записывают напрямую в authoritative Workspace.

**Поток:**

`Goal + Workspace Snapshot → Task Contracts → Dependency Graph → Resource Grant (109) → Parallel Local Execution → Provenance/Causal Message Bus → Snapshot Freshness Check → Conflict Detection → Conflict Set & Arbitration (103/24) → Proposal Validation → Transactional Commit → Invalidation Broadcast → Global Consistency Audit → Checkpoint/Recovery → Cycle Report`.

**Входные контракты:** 12 — ограниченный Workspace и Broadcast; 13/15 — маршрутизация и когнитивный такт; 16/109 — внимание и вычислительные квоты; 24/103 — содержательные конфликты; 56 — неопределённость; 64/79 — переносимость и ограничения ресурсов; 85–88/92 — проверка и ревизия моделей; 100 — human handoff/abstention; 106 — причинно-временной порядок; 107/108 — непрерывность ситуации и модель мира.

**Обязательные записи:** Task Contract; Workspace Snapshot; Claim; Proposal; Dependency Edge; Causal Event ID/Context; Conflict Set; read-set/write-set; Commit Record; Arbitration Record; idempotency key; Recovery Checkpoint; invalidation event.

**Контракты:**
- локальный результат не является глобально принятым до явного commit/broadcast;
- authoritative Workspace изменяет только Commit Coordinator;
- каждый процесс привязан к snapshot version и Task Contract;
- причинный порядок берётся из causal context, а независимые сообщения могут оставаться concurrent;
- stale proposals, lost updates, duplicate delivery и partial commits обнаруживаются и обрабатываются явно;
- конфликтующие claims не усредняются и не разрешаются голосованием без свидетельств;
- отсутствие ответа не считается согласием;
- provenance, uncertainty, альтернативы и незавершённые ветви сохраняются;
- resource allocation выполняется AL-109, hard limits и safety gates остаются вне обхода;
- восстановление после сбоя проверяет версии, идемпотентность и открытые конфликты;
- глобальная согласованность не объявляется доказательством истинности или субъективного сознания.

**Статус:** спецификация L1; EXP-110-01–22 не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 27. Runtime: наблюдаемость когнитивного процесса и аудит собственного мышления (111)

**CognitiveProcessObservabilityMonitor** регистрирует проверяемые события исполнения, строит Process Trace, сопоставляет трассу с Execution Contract, оценивает покрытие наблюдения, обнаруживает отклонения и готовит предложения корректировки. Модуль не является предметным исполнителем и не получает полномочий менять действующие алгоритмы.

**Поток:**

`Goal + Execution Contract + Versioned Workspace → Process Boundary → CPE Instrumentation → Causal Trace Assembly → Coverage & Integrity Audit → Contract Deviation Register → Progress/Regression Audit → Competing Process Hypotheses → Discriminating Test Request → Self-Audit Record → Governed Control Proposal → Shadow Evaluation → Approved Intervention / Abstention → New Process Segment`.

**Входные контракты:** 15 — когнитивный цикл; 20/63 — самомодель и метакогнитивная оценка; 39/81 — диагностика трасс и Error Episode; 68 — экспериментальный цикл; 69 — версии состояния; 77/78 — прогресс и циклы; 100 — handoff/abstention; 103 — конфликт; 106 — причинное время; 109 — фактические ресурсы; 110 — параллельные процессы, causal context и Workspace snapshots.

**Обязательные записи:** Cognitive Process Event (CPE); Execution Contract; Process Trace; Process Coverage Map; Contract Deviation Register; Process Hypothesis Set; Self-Audit Record; Control Proposal; Intervention Record; Recovery Record. События неизменяемы; исправления добавляются новыми версиями/событиями.

**Контракты:**
- мониторинг отделён от предметного исполнения и от полномочий контроля;
- event_time отделён от recorded_time; причинный порядок не выводится только из часов;
- отсутствие события не означает отсутствия действия; coverage указывается по классам операций;
- самоотчёт исполнителя не заменяет инструментальную проверку;
- отклонение от плана не считается автоматически ошибкой или root cause;
- повторы проверяются в контексте цели и прогресса; итерационные циклы не блокируются только за повторяемость;
- альтернативные объяснения и неизвестные сохраняются до различающего теста;
- уверенность не выводится из длины трассы или количества событий;
- несанкционированное изменение алгоритмов, целей и safety policy запрещено;
- исправления проходят governance, shadow evaluation, regression checks и rollback;
- приватность, access scope и overhead инструментирования являются частью аудита;
- Process Trace не доказывает истинность вывода, субъективное переживание или сознание.

**Статус:** спецификация L1; EXP-111-01–22 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 28. Runtime: самомодель системы и реестр возможностей (112)

**SelfModelCapabilityRegistry** строит версионируемое описание конкретного System Instance: компонентный граф, Capability Claims, evidence, области применимости, Resource Envelope, Authority Envelope, неизвестные и устаревшие зависимости. Он предоставляет другим модулям фактические границы доступных операций, но не исполняет предметные действия и не выдаёт себе полномочия.

**Поток:**

`System Instance → Inventory Probes → Component/Dependency Graph → Atomic Capability Claims → Contract & Evidence Audit → Capability Envelope → Resource/Authority Boundary → Self-Model Snapshot → Task Requirement Matching → Predicted Self-State → Execution (111) → Outcome Comparison → Claim Revision → Revalidation → Publish/Invalidate`.

**Входные контракты:** 20 — базовая самомодель; 63 — confidence/calibration; 64 — переносимое исполнение; 69 — идентичность/continuity reference; 72 — кандидаты алгоритмов; 76/80/84 — repair, completion и generalization gates; 79/109 — ресурсы и квоты; 81/82 — эпизоды ошибок и уроки; 100 — handoff/abstention; 103 — конфликт свидетельств; 108 — внешняя модель мира; 110 — versioned workspace; 111 — process traces и self-audit.

**Обязательные записи:** System Instance; Self-Model Snapshot; Component Record; Dependency Graph; Capability Claim; Evidence Record; Capability Envelope; Competence Boundary; Resource Envelope; Authority Envelope; Predicted Self-State; Unknown/Unavailable/Degraded Register; Revalidation Record; Self-Model Audit Report.

**Контракты:**
- модель относится к конкретному экземпляру, версии и конфигурации;
- заявленная, реализованная, доступная, проверенная и калиброванная функция — разные статусы;
- каждое capability claim атомарно, имеет входной/средовой envelope, зависимости, метрики, контрсвидетельства и дату проверки;
- отсутствие evidence не доказывает отсутствия способности; отсутствие устройства/разрешения/ресурса отражается отдельно;
- техническая способность не означает полномочие на действие;
- наличие API не доказывает физическую доступность устройства или подтверждённое исполнение;
- композиция способностей ограничена самым слабым критическим звеном;
- самоотчёт не заменяет тест/feedback; единичный тест не доказывает общую компетенцию;
- изменение кода, конфигурации, оборудования, зависимости или среды инвалидирует затронутые claims;
- повышение статуса проходит заданные тесты, отрицательные случаи и при необходимости независимую проверку;
- старые snapshots и прогнозы неизменяемы; исправления добавляются новой версией;
- authority/safety policy и необратимые действия требуют отдельного governance;
- самомодель не является доказательством субъективного самосознания.

**Статус:** спецификация L1; EXP-112-01–22 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 29. Runtime: иерархическая атрибуция авторства и соответствие результата цели (113)

**HierarchicalAgencyAttributor** строит отдельный профиль авторства по уровням: происхождение цели, выбор плана, формирование команды, отправка, исполнение, причинный вклад, достижение цели и фактический контроль. Он независимо сравнивает фактическую обратную связь с Goal Snapshot и с предварительным прогнозом AL-85. Модуль не выполняет действия, не меняет цели и не присваивает полномочия.

**Поток:**

`Goal Snapshot + Selection Trace + Command Record + Prediction Ledger → Agency Layer Decomposition → Execution Evidence (62/111) → Observed Outcome → Goal Match (per criterion) + Prediction Match (per feature) → Causal Contribution Audit → Control Envelope → Agency Profile L0–L7 → Competing Model Evidence → Discriminating Experiment Request / Human Review → Governed Learning Proposal`.

**Входные контракты:** 17–18 — цели и критерии; 20 — базовая самомодель; 23 — action-effect grounding; 37/45/87/90 — причинные механизмы, вклады и идентифицируемость; 51/52 — выбор и проверка плана; 62 — исполнение и базовая атрибуция; 68/91/92 — эксперимент и stopping rules; 85/86 — неизменяемый прогноз и prediction error; 100 — полномочия и human handoff; 106 — причинно-временной порядок; 110 — совместные/параллельные процессы; 111 — process trace; 112 — System Instance, Capability Envelope и Authority Envelope.

**Обязательные записи:** Goal Snapshot; Action Selection Record; Command Record; Execution Evidence; Prediction Match Record; Goal Match Record; Causal Contribution Record; Control Envelope Record; Agency Layer Status L0–L7; Alternative Attribution Set; Discrepancy Register; Agency Profile; Discriminating Experiment Request; Human Review Request.

**Контракты:**
- цель и прогноз хранятся раздельно и неизменно после начала исполнения;
- прогноз результата не является оценкой желательности результата;
- достижение цели не доказывает причинный вклад системы; исполнение команды не доказывает достижение цели;
- L0–L7 оцениваются отдельно; уровень не повышается автоматически из-за положительного статуса предыдущего;
- отправка, ACK, выполнение, наблюдаемый эффект и причинный вклад — разные события;
- Goal Match и Prediction Match рассчитываются независимо и по отдельным критериям/признакам;
- причинная атрибуция проверяет альтернативы, общие причины, совместное управление и зависимость источников;
- Comparator, Goal-feedback/ideomotor и cue-integration evidence сохраняются раздельно; ни одна теория не объявляется универсальной;
- неисполненные контрфактические исходы не записываются как факты;
- неизвестное наблюдение, неизвестное исполнение и неизвестная причинность не заменяются догадкой;
- система не присваивает себе выбор параметров, заданных извне, и не превышает реальный Control/Authority Envelope;
- противоречия и неопределённость передаются на различающий эксперимент или human review;
- learning proposal не изменяет автоматически цель, код, навык, модель причинности или safety policy;
- Agency Profile является операционным отчётом и не доказывает субъективное чувство авторства или сознание.

**Статус:** спецификация L1; EXP-113-01–18 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 30. Runtime: проспективная память и управление намерениями во времени (114)

**PersistentIntentionManager** хранит версионируемые Intention Records между когнитивными тактами и runtime-перезапусками, индексирует event/time/condition triggers, обнаруживает подходящие сигналы, восстанавливает контекст и направляет намерение на повторную проверку актуальности. Модуль не исполняет предметные действия и не выдаёт полномочия.

**Поток:**

`Goal/Plan → Intention Record → Trigger Contract → Authority/Capability/Resource Validation → Persistent Intention Store → Monitoring Strategy (Event/Time/Condition) → Trigger Candidate → Provenance/Time/Deduplication Audit → Context Resume (107) → Relevance & Expiration Check → Fresh Safety/Authority Gate → Action Dispatch (62/113) → Outcome Verification → Complete / Suspend / Resume / Cancel / Expire → Intention Debt & Monitoring Audit`.

**Входные контракты:** 15 — когнитивный такт; 17–18 — цели и приоритеты; 20/69 — Cognitive Identity и continuity reference; 51/52 — план и предусловия; 62/113 — действие, outcome и авторство; 68/91/92 — эксперимент и различающее наблюдение; 79/109 — вычислительный бюджет и мониторинг; 85/86 — прогноз и ошибка; 99 — обратимость и staged commitment; 100 — полномочия/handoff/abstention; 106 — время и порядок событий; 107 — восстановление контекста; 110/111 — параллельное исполнение и process trace; 112 — возможности, доступность и Authority Envelope.

**Обязательные записи:** Intention Record + version lineage; Trigger Contract; Action Contract; Retention/Expiration Policy; Monitoring Coverage; Trigger Evidence; Activation Record; Resume Point; Suspension/Cancel/Expire Record; Reminder Delivery/Acknowledgement; Action Link; Outcome Evidence; Intention Debt Report; Intention Process Trace.

**Контракты:**
- сохранённое намерение не является разрешением на исполнение;
- цель, trigger, action, deadline и completion criteria хранятся раздельно;
- trigger activation ведёт к review, не напрямую к EXECUTING;
- event/time/condition triggers имеют разные требования к provenance, clock quality и coverage;
- внешнее напоминание не является authoritative record и не считается доставленным без подтверждения;
- актуальность, полномочия, ресурсы, безопасность и capability перепроверяются непосредственно перед dispatch;
- отмена, supersession и expiration распространяются на все активные копии/планировщики;
- неизвестное состояние после restart/migration остаётся UNKNOWN до сверки;
- Resume Point основан на подтверждённом checkpoint и актуальном внешнем состоянии;
- неизвестный статус необратимого действия блокирует автоматический повтор;
- мониторинг имеет измеряемую стоимость и распределяется через AL-109;
- пропущенный триггер оценивается только с учётом monitoring coverage;
- intention debt и просроченные намерения подлежат аудиту, а не массовому запуску;
- непрерывность записи не объявляется субъективным переживанием непрерывности или доказательством сознания.

**Статус:** спецификация L1; EXP-114-01–26 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 31. Runtime: оркестрация временных сценариев и ветвей будущего (115)

**TemporalScenarioPortfolioManager** управляет портфелем сценарных ветвей и их жизненным циклом. Модуль не строит базовое состояние мира, не заменяет симулятор и не объявляет сценарии фактами. Он связывает baseline, branch points, сценарные допущения, версии моделей, бюджеты, checkpoints и последующую оценку фактических исходов.

**Поток:**

`World State Snapshot + TM/OM (108) + Forecast Commitment (85) → Forecast Episode → Scenario Questions → Scenario Contracts → Branch Points/Common Prefix → Branch Graph → Identification Gate (87) → Uncertainty & Validity Audit → Compute Budget (109) → Simulation Dispatch (66) → Trajectory/Constraint Review → Forecast Commitment & Outcome Monitoring → Scenario Deviation vs Model Error (86) → Portfolio Revision/Governed Model Admission (88) → Audit → 108/85/86/87/88/114`.

**Входные контракты:** 37 — causal intervention hypotheses; 56 — uncertainty propagation; 63/64 — execution/transfer constraints; 66 — scenario generation and simulation; 68 — experiment loop; 79/109 — compute budgets and attention allocation; 81/85 — forecast registration and horizon calibration; 84 — generalization boundary; 86 — prediction-error diagnosis; 87 — counterfactual identification gates; 88 — governed causal-model revision; 91–93 — experiment, reliability and applicability; 103–107 — contradictions, observability, reachability, time and situation continuity; 108 — World State/TM/OM/Forecast Ledger; 111 — process trace; 114 — future intention, trigger and review timing.

**Обязательные записи:** Forecast Episode; Baseline Snapshot Reference; Scenario Portfolio; Scenario Contract; Branch Record; Branch Point; Common Prefix Reference; Branch Dependency Graph; Assumption Register; Uncertainty Ledger; Model/Simulator Manifest; Compute Budget Allocation; Pruning/Checkpoint/Resume Record; Simulation Result; Forecast Commitment; Observation Match; Scenario Deviation; Model Error Handoff; Portfolio Audit; Version Lineage.

**Контракты:**
- сценарии и симуляции остаются отдельными от фактической эпизодической памяти;
- AL-108 остаётся источником версионируемого состояния мира, TM и OM;
- AL-66 остаётся источником сценарной генерации/симуляции;
- AL-87 проверяет идентифицируемость counterfactual estimand; при неидентифицируемости точный альтернативный исход не утверждается;
- каждый branch фиксирует baseline, branch point, common prefix, assumptions, horizon и версии моделей;
- последующая фактическая информация не выдаётся за информацию, доступную на branch point;
- общие префиксы объединяются только при совместимости условий, времени, версий и неопределённости;
- вероятности и интервалы сохраняют семантику и метод калибровки; неподтверждённая численная точность не создаётся;
- scenario deviation отделяется от model error;
- pruning сохраняет branch record, provenance, причину и восстановительный checkpoint;
- compute budget не исключает обязательные риск-сценарии без аудируемого основания;
- simulated events не попадают в REAL_EPISODE;
- forecast commitment фиксируется до наступления проверяемого исхода;
- ветви не выдают полномочия на действия и не заменяют AL-100;
- ревизия причинной модели проходит governance AL-88;
- MATCHED ограничен заданными условиями, горизонтом и scope и не означает универсальную истинность сценария.

**Статус:** спецификация L1; EXP-115-01–22 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 32. Runtime: обнаружение новизны и управляемое расширение модели мира (116)

**NoveltyDiscoveryManager** принимает наблюдения, прогнозные остатки, противоречия и незапланированные последствия; формирует типизированный Novelty Candidate, проверяет источник/сенсор/время/идентичность, сравнивает с текущими категориями и моделями, управляет конкурирующими гипотезами и готовит Model Extension Proposal. Он не утверждает абсолютное обнаружение неизвестного и не изменяет каноническую модель без governance.

**Поток:**

`Raw Observation / Forecast Residual / Conflict / Unplanned Outcome → Candidate Registration → Provenance & Sensor Integrity (29/30/54/55/75/106/107) → Model Snapshot & Validity Envelope (108/112) → Known-Model Comparison → Anomaly/OOD/Drift/Category/Relation/Mechanism Typing → Replication & Temporal Stability → Competing Explanations → Discriminating Experiment Proposal (40/68) → Evidence Review → Model Extension Proposal → Governance (88/100/112) → Versioned Model Admission/Rollback → Regression & Drift Monitoring → Audit (111)`.

**Входные контракты:** 24 — conflict monitoring; 29/30 — multisensory/source/entity binding; 37 — causal hypotheses/interventions; 41/84 — knowledge and generalization boundaries; 43–49 — latent variables, structures, relations and sequences; 54–58 — evidence reliability/dependence/uncertainty; 66 — scenario simulation; 68 — experiment loop; 86 — prediction-error diagnosis; 88 — governed causal-model revision; 101 — unplanned consequence discovery; 103–105 — contradiction, non-observation and observability boundaries; 106/107 — temporal alignment and episode continuity; 108 — World State and model snapshot; 111 — process trace; 112 — capability/authority envelope; 114 — future research intentions; 115 — alternative future scenarios.

**Обязательные записи:** Novelty Candidate Record; Evidence Bundle; Sensor/Source Integrity Record; Model Snapshot and Validity Envelope; Novelty Type Assignment; Competing Explanation Records; Replication Record; Distribution/Concept Drift Record; Unknown Category/Relation Proposal; Experiment Proposal; Experiment Result; Model Extension Proposal; Governance Decision; Version Lineage; Regression Audit; Novelty Process Trace.

**Контракты:**
- surprise/anomaly/OOD/novelty/concept drift/unknown category/new relation/mechanism hypothesis являются разными типами;
- сначала проверяются сенсор, provenance, время, единицы и идентичность источника;
- covariate shift не считается доказательством concept drift;
- novelty score не считается доказательством новой сущности;
- единичный outlier не создаёт канонический класс;
- зависимые источники не считаются независимой репликацией;
- каждая гипотеза имеет альтернативы и различающее предсказание либо статус NOT_TESTABLE;
- симуляции и синтетические данные остаются отделёнными от фактических эпизодов;
- отрицательные результаты, контрпримеры и неудачные репликации сохраняются;
- scope и validity envelope указываются для каждого вывода;
- описательная модель и причинный механизм ревизуются раздельно;
- каноническая модель изменяется только после governance approval;
- расширение имеет version lineage, regression test и rollback path;
- измеряемая новизна ограничена доступными каналами наблюдения; абсолютное неизвестное не объявляется обнаруженным;
- система может завершить проверку статусом UNRESOLVED или NOT_TESTABLE без принудительного объяснения.

**Статус:** спецификация L1; EXP-116-01–30 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 33. Runtime: двунаправленное заземление символов и понятий (117)

**SymbolConceptGroundingManager** поддерживает версионируемые связи между формами знаков, смыслами, понятиями, контекстами и свидетельствами. Он обслуживает два направления: bottom-up (опыт/категория → понятие → обозначение) и top-down (символ/выражение → кандидат смысла → grounding через примеры, отношения, операции и проверяемые следствия). Модуль не сводит значение к токену, embedding, словарной записи или одному референту.

**Поток:**

`Symbol/Expression + Context OR Concept/Category + Evidence → Symbol Record → Sense Candidate Retrieval → Context/Domain Resolution → Bottom-up/Top-down Grounding → Semantic Composition → Competence Tests (recognition/definition/application/contrast/transfer) → Evidence & Provenance Audit → Versioned Sense/Concept Link → Governance → Regression → Process Trace (111)`.

**Входные контракты:** 28/34 — schemas, typed slots and constraints; 29/30 — multisensory/source/entity binding; 41/84 — scope and generalization boundaries; 42 — versioned concept revision; 43–49 — structures and relations; 54–58 — evidence reliability and uncertainty; 65–68 — integration and experiments; 71 — hierarchical abstraction/concept formation; 98/116 — category and novelty discovery; 103–108 — conflict, observability, temporal and world-state context; 111 — process trace; AL-AR04-115–121 — source binding, entity persistence, associations, partial retrieval, chunks, typed parameterization and skill composition.

**Обязательные записи:** Symbol Record; Concept Record; Sense Record; Context Record; Semantic Relation; Grounding Evidence; Competing Sense Candidates; Semantic Test Record; Semantic Change Proposal; Version Lineage; Ambiguity Record; Regression Test Set; Process Trace.

**Контракты:**
- Symbol, Sense и Concept имеют разные стабильные идентификаторы;
- bottom-up и top-down — самостоятельные маршруты; оба могут быть неполными;
- наличие формы/определения не доказывает применение или перенос;
- прямой сенсорный референт не обязателен для абстрактного понятия, но требуются релевантные проверяемые связи;
- омонимия, полисемия, синонимия, перевод и предметные отношения не смешиваются;
- значения всегда имеют context, language/domain scope и provenance;
- неоднозначность сохраняется до получения различающих свидетельств;
- неизвестный смысл не заменяется автоматически ближайшим известным;
- embedding similarity и частотность не являются достаточным доказательством эквивалентности;
- композиция проверяется по синтаксическим/формальным контрактам и новым сочетаниям;
- текстовое определение, операциональное grounding и мультимодальное grounding — разные статусы;
- изменение словоупотребления и изменение самого понятия — разные виды ревизии;
- новые смыслы версионируются; прежние записи и тесты не удаляются;
- каноническое изменение проходит governance и регрессионную проверку;
- UNKNOWN/ABSTAIN является допустимым результатом;
- алгоритм не доказывает субъективное понимание или сознание.

**Статус:** спецификация L1; EXP-117-01–26 запланированы и не выполнены; runtime-реализация и независимая валидация не заявляются.


---

## 34. Runtime: типизированная сеть отношений и вывод с сохранением ограничений (118)

**TypedRelationReasoningManager** управляет версионируемыми Entity/Concept/Predicate/Claim/Rule/Evidence/Proof/Conflict записями. Он строит сеть утверждений, проверяет типы и семантические свойства предикатов, запускает только разрешённые правила вывода и сохраняет полную трассу происхождения каждого производного утверждения.

**Поток:**

`Entity/Concept/Symbol + Predicate Schema + Evidence → Typed Claim → Signature/Scope/Time Validation → Local Graph Constraints → Rule Registry → Premise Matching → Derived Candidate + Proof Trace → Conflict Detection → Causal/Statistical Guardrails → Independent Query/Counterexample Tests → Governance → Versioned Knowledge Network → Process Trace (111)`.

**Входные контракты:** AL-71 — понятия и абстракции; AL-117 (human-thought-algorithms/117) — Symbol/Sense/Concept grounding; AL-AR04-117 — ассоциативные кандидаты; AL-37/81/94/95 — причинные гипотезы и проверка; AL-34/120 — типы, инварианты и слоты; AL-42/50/74 — ревизии, evidence governance и provenance graph; AL-103 — диагностика противоречий; AL-111 — process trace; AL-AR04-121 — композиция навыков (отдельный контракт исполнимых процедур).

**Обязательные записи:** Entity/Concept Registry; Predicate Registry; Claim Store; Evidence Store; Rule Registry; Proof/Derivation Store; Conflict Store; Version Lineage; Query/Test Set; Process Trace.

**Контракты:**
- Claim не равен голой тройке: полярность, модальность, время действия, время записи, контекст, scope, provenance и статус сохраняются отдельно;
- каждый Predicate имеет сигнатуру domain/range, арность и объявленные свойства; типы проверяются до добавления Claim;
- симметрия, инверсия, транзитивность, рефлексивность и допустимость циклов задаются для конкретного предиката, а не для графа целиком;
- отсутствующее ребро не означает отрицание; open-world — режим по умолчанию;
- транзитивное замыкание применяется только к отношениям с подтверждённым контрактом;
- разные временные/контекстные scopes не склеиваются в один путь без проверки;
- каждый DERIVED_CANDIDATE сохраняет все посылки, rule ID/version, substitutions, порядок и промежуточные шаги;
- повторное использование одного источника через несколько путей не создаёт независимых подтверждений;
- association, prediction, temporal precedence и causation — разные предикаты;
- причинное направление не выводится только из наблюдательной ассоциации; при неидентифицируемости сохраняются альтернативные/частичные графы;
- логическая выводимость не подтверждает истинность исходных посылок;
- противоречия сохраняются, локализуются и передаются в AL-103/42, а не устраняются голосованием;
- изменение онтологии/правила создаёт новую версию и маркирует зависимые derivations как stale;
- отсутствие достаточных данных приводит к UNKNOWN/ABSTAIN/NOT_IDENTIFIABLE;
- каноническое обновление требует governance, regression и rollback;
- рост количества рёбер не считается показателем качества сам по себе.

**Статус:** спецификация L1; EXP-118-01–32 запланированы и не выполнены; runtime-реализация, формальная верификация и независимая валидация не заявляются.


---

## 35. Runtime: индуктивное обнаружение правил и контрпримерно-управляемый допуск (119)

**InductiveRuleDiscoveryManager** управляет задачей индукции из типизированных наблюдений и фоновых знаний. Он не принимает неизвестные случаи за отрицательные, фиксирует декларативный язык гипотез, строит множество кандидатных правил, оценивает покрытие и сложность, ищет контрпримеры, проверяет независимый перенос и формирует заявку на отдельное governance-решение.

**Поток:**

`Induction Task → Data Snapshot/Lineage → Train/Validation/Holdout Split → Typed Background Knowledge + Declarative Bias → Candidate Rule Search → Coverage/Complexity/Uncertainty Evaluation → Counterexample-Guided Refinement → Applicability Envelope → Pre-registered Predictions → Independent Tests → Conflict/Provenance Audit → Governance → Versioned Rule Registry`.

**Входные контракты:** AL-31/33/50 — повторяющиеся отношения, последовательности и процедуры; AL-37/43–48/87–95 — причинные гипотезы и gates; AL-54–58 — качество, зависимость и достаточность свидетельств; AL-68/85/86/91/92 — эксперимент, прогноз, диагностика и различающие наблюдения; AL-72 — отдельный контракт синтеза исполняемых алгоритмов; AL-82/84 — уроки ошибок и границы обобщения; AL-103/118 — конфликты, типы, правила и proof traces; AL-111/112 — аудит процесса и границы возможностей; AL-116 — кандидаты новизны.

**Обязательные записи:** InductionTask; DataSnapshot; SourceDependenceGraph; SplitManifest; HypothesisLanguage/DeclarativeBias; CandidateRuleRegistry; CoverageAndComplexityReport; CounterexampleStore; ApplicabilityEnvelope; Prediction/Test Ledger; Conflict/Dependency Graph; Governance Record; Version Lineage; Process Trace.

**Контракты:**
- индукция формирует гипотезы, а не доказанные универсальные факты;
- B/E+/E−/U/M фиксируются раздельно; U не превращается в E− при open-world семантике;
- все правила проходят проверку сигнатур, типов, контекста, времени и допустимой композиции до вычисления;
- независимая единица поддержки определяется по provenance, а дубли и производные пути не увеличивают число независимых наблюдений;
- train/validation/holdout разделяются до поиска; holdout закрыт до фиксации кандидата;
- будущая информация не используется в прогнозах прошлого;
- Declarative Bias, бюджет и полнота поиска записываются; ограниченный поиск маркируется SEARCH_INCOMPLETE;
- coverage, precision, recall, support, complexity, robustness, transportability и uncertainty сохраняются раздельно с определениями знаменателей;
- MDL/вероятностный score — критерий сравнения кандидатов при явных предположениях, а не доказательство истинности или причинности;
- контрпример хранится с минимальной failing trace; refinement создаёт новую версию кандидата;
- конкурирующие гипотезы сохраняются, если доступные данные их не различают;
- Applicability Envelope обязательна; за её пределами результат UNKNOWN/OUT_OF_SCOPE/ABSTAIN;
- причинные claims проходят отдельные gates AL-37/87–95; association/prediction не преобразуются в CAUSES;
- конфликт с существующим Claim передаётся в AL-103/118; голосование и частота не удаляют конфликт;
- Candidate Rule не меняет код, policy, цели, каноническую память или полномочия;
- SHADOW/limited admission, независимый review, governance approval и rollback являются отдельными обязательными стадиями.

**Статус:** спецификация L1; EXP-119-01–28 запланированы и не выполнены; runtime-реализация, независимая валидация и автономный допуск правил не заявляются.


---

## 36. Runtime: метаобобщение и индукция метаправил (120)

**MetaRuleDiscoveryManager** исследует истории построения и изменения объектных правил, обнаруживает повторяющиеся операции, формирует метаправила и типизированные метаоператоры, проверяет их projectability и перенос на независимые задачи. Модуль не выполняет автономное изменение объектного Rule Registry и не подменяет AL-72.

**Поток:**

`Object Rule Registry + Version Histories + Evidence/Counterexamples → MetaHistorySnapshot → Typed Meta-Representation → Cross-Rule Pattern Search → Candidate Meta-Rules/Operators → Projectability Audit → Independent Task Evaluation → Counterexample/Transfer Tests → Prediction Ledger → Governance → Versioned MetaRule Registry`.

**Входные контракты:** AL-118/119 — типизированные object claims, rule candidates, provenance и counterexamples; AL-38/50 — реконструированные программы и повторяющиеся процедуры; AL-71/117 — абстракции, понятия и семантика; AL-72 — синтез исполняемого алгоритма по отдельному допуску; AL-AR04-120 — проверенная параметризация инвариантов; AL-AR04-121 — композиция навыков; AL-40/68/91 — эксперимент и прогноз; AL-103/111/112 — конфликтный аудит, process trace и границы возможностей.

**Обязательные записи:** MetaInductionTask; MetaHistorySnapshot; RuleTransformationTrace; TypedMetaRepresentation; MetaPatternCandidateSet; MetaRuleRegistry; MetaOperatorSpec; ProjectabilityRecord; MetaEvaluation; Counterexample/Transfer Report; ApplicabilityEnvelope; Prediction/Test Ledger; Dependency/Impact Graph; Governance Record; Version Lineage.

**Контракты:**
- Object Rule, Meta-Rule и Meta-Operator — разные типы и пространства ID;
- история успешных и неуспешных преобразований сохраняется; исходные правила не заменяются метаописанием;
- семантическая общность проверяется по типам, scope, времени, контексту, модальности и provenance, не только по тексту;
- классификация методов должна иметь эмпирическое основание; альтернативные классификации сохраняются;
- общие источники, дубли и связанные версии не увеличивают независимую поддержку;
- projectability проверяется отдельно от fit на исторических случаях;
- метаоператор имеет сигнатуру, предусловия, постусловия, допустимые и запрещённые изменения, стоимость, ошибки и trace;
- метаправило выбора стратегии не использует постфактум признаки;
- качество, стоимость, полнота поиска, объяснимость и устойчивость измеряются раздельно и сравниваются с baseline;
- независимые задачи/семейства исключаются из поиска и настройки;
- контрпример может сузить envelope или отозвать допуск;
- за пределами envelope результат UNKNOWN/OUT_OF_SCOPE/ABSTAIN;
- метаиндукция не превращает ассоциацию или эффективность поиска в причинный закон;
- AL-120 может предложить AL-72 синтезировать исполняемую процедуру, но не утверждает, что процедура реализована или проверена;
- никакого автоматического изменения кода, целей, policy, онтологии, canonical memory или полномочий;
- глубина метауровня ограничена задачей и бюджетом; следующий уровень требует отдельной задачи и governance.

**Статус:** спецификация L1; EXP-120-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и автономное изменение объектных правил не заявляются.

---

## 37. Runtime: обнаружение и проверка новых представлений (AL-121)

**RepresentationDiscoveryManager** исследует границы выразительности текущей схемы задачи, строит конкурирующие варианты представления и формирует проверяемое предложение о версионированном переходе. Он не принимает новую онтологию автоматически и не заменяет AL-43, AL-58, AL-71, AL-93 или AL-120.

**Поток:**

\`RepresentationDiscoveryTask + SchemaSnapshot + Evidence/Residuals → ExpressivityGapAudit → AlternativeGapExplanations → CandidateRepresentationGeneration → TypedSchema/SemanticCommitments → Explicit S0↔S1 Mappings + ResidualObjects → Novelty/Equivalence/Identifiability Audit → Preregistered Predictions → Independent/Transfer/Regression Tests → ApplicabilityEnvelope → Governance → Shadow Deployment → Versioned Representation Regime + Rollback Manifest\`.

**Входные контракты:** AL-26/36/39/81 — события и диагностика расхождений; AL-40/91 — различающие наблюдения; AL-41/84 — границы применимости; AL-42/88 — контролируемая ревизия; AL-43/89/90 — скрытые структуры и эквивалентные модели; AL-54–58 — качество свидетельств, provenance, неопределённость, восстановимость и достаточность; AL-68/92 — эксперимент и последовательная проверка; AL-71/98/116 — понятия, категории и новизна; AL-72 — отдельный синтез исполняемых преобразователей; AL-75/111 — lineage и process trace; AL-93 — сопоставимость измерений; AL-103/118 — конфликты, типы и доказательные трассы; AL-119 — индукция правил в допущенной схеме; AL-120 — анализ истории преобразований как метауровень.

**Обязательные записи:** RepresentationDiscoveryTask; RepresentationSchemaSnapshot; RepresentationInstanceSnapshot; ExpressivityGapRecord; RepresentationDebtLedger; AlternativeGapExplanationSet; CandidateGenerationManifest; RepresentationCandidate; SchemaSpecification; SemanticCommitmentSet; OperationalizationRecord; RepresentationMapping; ResidualObjectRegistry; EquivalenceAndIdentifiabilityReport; CandidatePredictionLedger; SplitManifest; ValidationAndCounterexampleReport; ApplicabilityEnvelope; RegressionReport; RepresentationRevisionProposal; GovernanceRecord; VersionLineage; RollbackManifest; ProcessTrace.

**Контракты:**
- expressivity gap подтверждается конкретными примерами и альтернативными объяснениями; ошибка данных/измерения/кода не лечится сменой схемы;
- расширение схемы, семантическая ревизия и простая перекодировка — разные типы изменений;
- новая схема имеет SchemaID/VersionID, типы, сигнатуры, единицы, scope, operationalization и явные semantic commitments;
- все отображения S0→S1 и S1→S0 явные; частичность и потери информации фиксируются;
- остаточные объекты не маскируются искусственным заполнением старой схемы;
- изоморфные/обратимые перекодировки не объявляются новой онтологией;
- несколько неразличимых представлений сохраняются как класс эквивалентности;
- holdout закрыт до генерации/выбора кандидата; новые следствия регистрируются заранее;
- качество прогноза, объяснение, сложность, стоимость, перенос, устойчивость и регрессия оцениваются раздельно;
- причинная интерпретация проходит отдельные gates AL-37/87–95; латентная координата не объявляется физической переменной без операционализации;
- область применимости обязательна; за её пределами UNKNOWN/OUT_OF_SCOPE/ABSTAIN;
- прежние задачи проходят regression; зависимые знания маркируются VALID/NEEDS_REVALIDATION/STALE/INVALIDATED;
- schema revision не переписывает исходные данные и старые версии; rollback обязателен;
- допуск в канонический реестр требует независимого review, governance и shadow deployment;
- AL-121 не доказывает субъективное понимание, сознание или достижение AGI.

**Статус:** спецификация L1; EXP-121-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и автоматический допуск новых схем не заявляются.

---

## 38. Runtime: обнаружение и проверка новых операций мышления (AL-122)

**OperatorDiscoveryManager** — изолированный модуль proposal-only. Он исследует operator gaps, проверяет существующие операции и ограниченные композиции, генерирует типизированные кандидаты, формализует их контракты и подготавливает предложение о допуске. Генератор не может утверждать собственный результат.

**Поток:**

\`OperatorDiscoveryCase + CatalogSnapshot + Traces → OperatorGapAudit → ExistingOperator/BoundedCompositionSearch → CandidateGeneration → TypedOperatorContract → Equivalence/NoveltyAudit → PreregisteredTests → Contract/Effect/Termination/Transfer/RegressionValidation → ApplicabilityEnvelope → IndependentReview → Governance → Shadow/IsolatedExecution → VersionedCatalogAdmission + Rollback\`.

**Входные контракты:** AL-15 — цикл; AL-38–43 — гипотезы и структуры; AL-54–58 — provenance/uncertainty/recovery; AL-68/92 — экспериментальная проверка; AL-71/98 — понятия; AL-72 — отдельная реализация; AL-81–84/88–93 — диагностика и перенос; AL-103/118 — типы, конфликты и доказательные трассы; AL-111/112 — process trace; AL-119 — индукция правил; AL-120 — метаобобщение историй построения; AL-121 (human-thought) — схемы данных; AL-AR04-121 — композиция навыков и контрактов.

**Обязательные записи:** OperatorDiscoveryCase; OperatorCatalogSnapshot; OperatorGapRecord; CompositionSearchReport; CandidateGenerationManifest; CandidateOperator; CandidateDerivationTrace; OperatorContract; SemanticDefinition; EffectAndResourceSignature; TestSuiteManifest; SplitManifest; EquivalenceAndNoveltyReport; CounterexampleRegistry; VerificationReport; ApplicabilityEnvelope; RegressionAndTransferReport; AdmissionProposal; GovernanceRecord; OperatorVersionLineage; RollbackRecord; ProcessTrace.

**Контракты:**
- нужный эффект определён наблюдаемыми постусловиями до генерации;
- существующие операторы и ограниченные композиции проверяются; bounded search не доказывает невозможность;
- макрос, специализация, синтаксический сахар и новый примитив классифицируются отдельно;
- каждый оператор имеет типизированную сигнатуру, предусловия, постусловия, frame condition, effect signature, ошибки и termination condition;
- UNKNOWN/NULL/conflict не превращаются в фиктивный результат;
- незаявленные внешние эффекты запрещены; права операции ограничены effect signature;
- композиция требует семантической совместимости контрактов, а не только совпадения типов/имён;
- эквивалентность всегда ограничена явно заданной моделью и областью доказательства;
- holdout закрыт до генерации/настройки; тесты и контрпримеры сохраняются с версиями;
- польза сравнивается с лучшей известной композицией при равных ресурсных бюджетах;
- перенос ограничен ApplicabilityEnvelope; зависимые процедуры повторно проверяются после изменения контракта;
- генератор только формирует AdmissionProposal; самостоятельный допуск в канонический каталог запрещён;
- продуктивное исполнение незарегистрированного оператора запрещено; сначала изолированная/shadow-проверка;
- версионирование и rollback обязательны;
- AL-122 не доказывает сознание, понимание или достижение AGI.

**Статус:** спецификация L1; EXP-122-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и автоматический допуск не заявляются.

---

## 39. Runtime: компиляция причинного вопроса и целевой величины (AL-123)

**CausalQueryCompiler** — входной модуль причинного исследования. Он преобразует исходную формулировку в версионированный CausalQuerySpec и EstimandSpec, сохраняет альтернативные трактовки, проверяет полноту операционализации и передаёт спецификацию специализированным алгоритмам. Модуль не оценивает эффект, не строит причинный граф автоматически и не разрешает вмешательства.

**Поток:**

`OriginalQuestion → Intent/Type Classification → Ambiguity Registry → Unit/Population → Treatment/Comparator/Outcome/Time → Estimand Compilation → Identification Assumption Audit → Data Requirement Map → Preregistration Draft → Specialized Algorithm Handoff → Estimand Drift Audit`

**Входные контракты:** AL-15 — единый когнитивный цикл; AL-23/62 — действие и эффект; AL-37 — проверка причинных гипотез; AL-43–49 — скрытая структура, механизмы, динамика и реконструкция; AL-54–58 — качество свидетельств, зависимости и неопределённость; AL-68 — экспериментальный цикл; AL-87 — идентифицируемость контрфактической величины; AL-88 — контролируемая ревизия модели; AL-91/92 — различающий эксперимент и последовательная проверка; AL-93–96 — сопоставимость, сдвиг, неоднородность и перенос; AL-100 — делегирование; AL-103/104 — конфликт и ненаблюдение; AL-111/112 — трасса и границы возможностей.

**Обязательные записи:** OriginalQuestionRecord; QuestionInterpretationSet; AmbiguityRegistry; QueryIntentRecord; UnitAndPopulationSpec; TreatmentSpecSet; ComparatorSpecSet; OutcomeOperationalizationSet; TimeWindowSpec; EstimandSpecSet; IntercurrentEventPolicy; InterferenceAndDependenceAudit; IdentificationAssumptionLedger; DataRequirementMap; QueryCompilationTrace; AnalysisPlanDraft; HandoffRecord; EstimandDriftRecord; QueryCompilationReport.

**Контракты:**
- исходная формулировка сохраняется дословно; интерпретации не заменяют оригинал;
- descriptive, associational, predictive, causal, mechanism, counterfactual и decision queries не смешиваются;
- слово «почему» не является доказательством причинности;
- Unit, Target Population, Study Population, Observed Sample и Analysis Set разделяются;
- treatment, comparator, versions, assignment, exposure и adherence имеют отдельные определения;
- Outcome имеет измерительную процедуру, единицы, горизонт и оценку ошибок;
- estimand определяется до анализа результатов; несколько правдоподобных estimands сохраняются как альтернативы;
- consistency, exchangeability, positivity, interference, selection, missingness, censoring и measurement error рассматриваются явно;
- идентификационные предпосылки не выдаются за доказанные факты; непроверяемые предположения маркируются;
- отсутствие overlap не исправляется незаявленной экстраполяцией;
- UNKNOWN, NOT_IDENTIFIED, OUT_OF_SUPPORT и NEEDS_CLARIFICATION — допустимые исходы;
- индивидуальные контрфактические исходы не объявляются наблюдаемыми фактами;
- holdout не используется для подгонки вопроса или estimand;
- изменение estimand после начала анализа порождает EstimandDriftRecord;
- handoff не разрешает физическое действие; safety, consent, legal и authority gates выполняются отдельно;
- AL-123 не доказывает причинность, сознание, понимание или достижение AGI.

**Статус:** спецификация L1; EXP-123-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и фактическое причинное исследование не заявляются.

---

## 40. Runtime: приобретение навыков из опыта и управление жизненным циклом (AL-124)

**ExperienceToSkillManager** принимает версионированные эпизоды, трассы действий, критерии результата и обратную связь; формирует кандидаты навыков, задаёт контракты, проверяет независимую воспроизводимость и перенос, измеряет интерференцию/регрессию и подготавливает предложение о допуске. Модуль не обучает базовую модель автоматически, не меняет канонические алгоритмы и не утверждает собственный кандидат.

**Поток:**

`ExperienceEpisode → Provenance/Quality Audit → Outcome/Attribution Hypotheses → Existing Skill/Rule/Operator Lookup → Skill Candidate → Typed Contract + Applicability Envelope → Independent Validation → Near/Far Transfer Tests → Old-Skill Regression + Interference Audit → Independent Governance → Shadow/Pilot → Admission → Monitoring/Revalidation/Retirement`

**Входные контракты:** AL-15 — общий цикл; AL-23 — действие и результат; AL-31–39 — обработка опыта, целей и гипотез; AL-54–58 — provenance, качество свидетельств, неопределённость и восстановление; AL-62–68 — проверка и экспериментальный цикл; AL-71–84 — понятия, правила, уроки и границы обобщения; AL-87–96 — контрфактическая проверка, доказательства и перенос; AL-100 — делегирование; AL-103–112 — конфликты, трасса и самомодель; AL-119 — объектные правила; AL-120 — метаправила; AL-122 — новые операции; AL-123 — причинный estimand.

**Обязательные записи:** ExperienceRecord; EpisodeQualityReport; GoalAndOutcomeSpec; ActionSequenceTrace; AttributionHypothesisSet; AlternativeExplanationRegistry; LearningSignalLedger; SkillCandidate; SkillContract; TriggerCondition; ApplicabilityEnvelope; SkillPolicy; ResourceAndRiskEnvelope; ReplaySelectionManifest; TransferTestPlan; RetentionAndInterferenceReport; RegressionReport; SkillAdmissionProposal; SkillLineage; SkillMonitoringPlan; SkillRetirementProposal; CompleteLearningTrace.

**Контракты:**
- опыт, цель, действия, измерения, обратная связь и версии среды регистрируются до обобщения;
- наблюдение, самоотчёт, экспертное суждение и вывод исполнителя разделяются;
- единичный успех не создаёт универсального навыка; успешные и неуспешные эпизоды сохраняются;
- причинная атрибуция не выводится из временного следования; неразрешённая атрибуция остаётся UNKNOWN/UNRESOLVED;
- существующие навыки, правила и операции проверяются до создания нового кандидата;
- SkillCandidate не равен SkillContracted, Validated или Admitted;
- контракт включает предусловия, постусловия, инварианты, ошибки, завершение, ресурсы, побочные эффекты и полномочия;
- ApplicabilityEnvelope содержит проверенные условия, границы и контрпримеры;
- validation и holdout отделены от данных формирования/настройки; загрязнение holdout аннулирует соответствующую проверку;
- near transfer, far transfer, retention, forward/backward transfer проверяются раздельно;
- negative transfer, interference, forgetting и loss of plasticity не сводятся к одной метрике;
- baseline старых навыков фиксируется до допуска нового и повторно проверяется после него;
- средняя метрика не может скрывать критический регресс или нарушение контракта;
- replay и любая стратегия сохранения опыта подлежат отдельному сравнению по качеству, стоимости и памяти;
- генератор только создаёт SkillAdmissionProposal; независимый governance обязателен;
- непроверенный кандидат не получает полномочий продуктивного исполнения;
- изменение среды, контракта, зависимости, распределения входов или конфигурации запускает revalidation;
- rollback и сохранение lineage обязательны; retirement не уничтожает историю;
- AL-124 не доказывает сознание, понимание или достижение AGI.

**Статус:** спецификация L1; EXP-124-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация, автоматическое обучение базовой модели и допуск навыков не заявляются.

---

## 41. Runtime: аудит функциональной достаточности модели мира (AL-125)

**WorldModelSufficiencyAuditor** оценивает claims о конкретной версии модели мира из AL-108. Он не хранит вторую копию состояния и не обучает/переписывает модель. Его задача — раздельно проверить функциональные обязательства prediction, control, intervention и идентифицируемости представления; локализовать state/action/transition bottlenecks; сформировать ClaimEnvelope, ModelDebt и предложение о capability certificate.

**Поток:**

`WorldModelVersion(AL-108) → Consumer/Claim Registry → State Representation Audit → Action Mapping Audit → Transition/Observation Contract Audit → Prediction Tests → Control Tests → Intervention Tests(AL-123) → Identifiability Audit → Transfer/Robustness → Claim-Specific Status → Evidence Bundle → Independent Governance → Certificate Proposal → Monitoring/Revalidation`

**Входные контракты:** AL-108 — версия мира/состояния/переходов; AL-11 — prediction-error cycle; AL-85/86 — прогноз и диагностика; AL-115 — сценарии и горизонты; AL-116 — новизна/расширение модели; AL-118 — типизированные отношения/ограничения; AL-123 — причинный estimand; AL-124 — навык/потребитель; AL-37, AL-43–49, AL-54–58, AL-62–68, AL-84–88, AL-93–96, AL-103–107, AL-111–112.

**Обязательные записи:** WorldModelVersionRef; ModelConsumerRegistry; FunctionalClaimSet; StateRepresentationContract; ActionRepresentationContract; TransitionModelContract; ObservationModelContract; PredictionSufficiencyReport; ControlSufficiencyReport; InterventionSufficiencyReport; IdentifiabilityAndResolutionReport; StateAliasingLedger; ActionAliasingLedger; TransitionFailureLedger; ConstraintViolationReport; RolloutStabilityReport; UncertaintyCalibrationReport; ModelExploitationReport; ResourceAndLatencyReport; DomainShiftAndTransferReport; ModelDebtRegistry; ClaimEnvelope; EvidenceBundle; CapabilityCertificateProposal; RevalidationImpactRecord.

**Контракты:**
- AL-108 остаётся единственным владельцем рабочей версионируемой модели состояния мира; AL-125 хранит ссылки, claims и evidence, а не дублирует world state;
- неопределённое «понимание мира» компилируется в отдельные проверяемые claims либо получает UNSPECIFIED;
- prediction, control, intervention и identifiability имеют отдельные критерии и статусы;
- state, action, transition и observation проверяются по отдельности и на интерфейсах между ними;
- state/action aliasing и потеря decision-relevant переменных фиксируются явно;
- action text/latent code не считается исполнимым вмешательством без проверенного mapping;
- одношаговая точность не заменяет многошаговый rollout; multimodality и неопределённость не скрываются усреднением;
- control claim требует policy/action class, utility, constraints, baseline и сравнения imagined vs realized outcome;
- intervention claim требует AL-123, операционализированного вмешательства и identification assumptions;
- NOT_IDENTIFIED, OUT_OF_SUPPORT, NOT_TESTED и INCONCLUSIVE — допустимые исходы;
- holdout закрыт для настройки; все отрицательные тесты и контрпримеры сохраняются;
- capability certificate ограничен конкретной WorldModelVersion, consumer и ClaimEnvelope;
- генератор/обучатель модели не утверждает собственный certificate; независимый governance обязателен;
- изменение версии модели, сенсора, action mapping, среды или consumer требует impact analysis и revalidation;
- AL-125 не доказывает сознание, понимание или достижение AGI.

**Статус:** спецификация L1; EXP-125-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и capability certificate не заявляются.

---

## 42. Runtime: пространственно-временное представление мира (AL-126)

**SpatialRepresentationManager** формирует и проверяет spatial/temporal records, передавая их в AL-108. Он не создаёт вторую модель мира, не выполняет повторную identity matching и не пересогласует часы. Его зона ответственности — типизированные системы координат, transform lineage, геометрия, топология, пространственные отношения, траектории, motion models и пространственная неопределённость.

**Поток:**

`Sensor/CAD/Map/Simulation → AL-AR04-115 Source Binding → AL-106 Time Alignment → AL-AR04-116 Entity Correspondence → AL-126 Frame/Geometry/Trajectory/Relations → AL-108 World State → AL-125 Functional Claims → Planning/Reasoning Consumers`

**Предлагаемые компоненты:** `CoordinateFrameRegistry`; `FrameTransformGraph`; `CalibrationLineageManager`; `GeometryRepresentationAdapter`; `SpatialRelationEvaluator`; `TrajectoryRepresentationManager`; `MotionModelSelector`; `SpatialUncertaintyPropagator`; `SpatialEvidenceBuilder`.

**Обязательные записи:** SpatialEntityStateRecord; CoordinateFrameRegistry; FrameGraphVersion; TransformRecord; TransformLineage; CalibrationRecord; GeometryRecord; PoseRecord; SpatialRelationRecord; TopologyRecord; VisibilityAndOcclusionMap; Occupancy/UnknownSpaceMap; TrajectoryRecord; MotionStateRecord; DeformationRecord; ContactHypothesisSet; KinematicConstraintSet; SpatialUncertaintyReport; TemporalSupportRecord; SpatialAliasingLedger; GeometricConstraintViolationReport; SpatialCapabilityEnvelope; SpatialEvidenceBundle.

**Контракты:**
- каждая пространственная величина имеет frame ID, units, axis convention, handedness и temporal support;
- transform хранит направление, validity interval, calibration version, uncertainty и lineage;
- Frame Graph проверяет циклы и composition residuals; несогласованность не исправляется молча;
- наблюдаемая, реконструированная, CAD, симуляционная и неизвестная геометрия разделены;
- point cloud, mesh, occupancy и SDF сохраняют свои conventions, resolution и ограничения;
- rigid, articulated и deformable models выбираются по характеру объекта и не смешиваются без обоснования;
- движение камеры отделяется от движения сущности; identity matching остаётся у AL-AR04-116;
- AL-106 остаётся владельцем синхронизации временных шкал; AL-107 — связности ситуаций/эпизодов;
- sampled observations отделены от interpolation, extrapolation и forecast;
- uncertainty распространяется через transforms и geometry operations; неизвестные области не заполняются выдуманными данными;
- метрические, топологические и семантические отношения имеют разные типы и критерии;
- геометрическое касание не автоматически считается физическим контактом;
- resource-aware levels of detail сохраняют ссылки на исходные данные, неопределённость и отброшенные свойства;
- передача состояния идёт в AL-108; проверка функциональных claims — в AL-125; типизированные отношения — в AL-118;
- изменения сенсора, калибровки, frame graph, среды, геометрии или consumer требуют impact analysis и revalidation;
- AL-126 не доказывает сознание, субъективный опыт или достижение AGI.

**Статус:** спецификация L1; EXP-126-01–24 запланированы и не выполнены; runtime-реализация, независимая валидация и spatial capability certificate не заявляются.

---

## 43. Runtime: агентно-относительные возможности действия (AL-127)

**AffordanceAssessmentManager** строит проверяемые claims о возможности действия для конкретной версии агента/embodiment, объекта, инструмента, среды, задачи и временного интервала. Он потребляет геометрию и траектории AL-126, типизированные отношения AL-118 и состояние мира AL-108; не создаёт вторую модель мира, не выдаёт физические команды и не заменяет планировщик, permission gate или safety gate.

**Поток:**

`Goal/TaskStage → ContextSnapshot → Agent/Tool/Object/Environment Profiles → Action Candidates → Geometry/Kinematics/Collision (AL-126) → Dynamics/Contact → Observability → Permission/Safety References → Future-Option Audit → Evidence/Uncertainty → Affordance Decision → AL-51/52 Planner → Separate Authorization/Execution → AL-23/62 Outcome Verification → AL-68/124 Governed Learning`

**Предлагаемые компоненты:** `AgentCapabilityRegistry`; `ToolCapabilityRegistry`; `ObjectFunctionPropertyAdapter`; `AffordanceCandidateGenerator`; `AffordanceContextBuilder`; `GeometricCompatibilityChecker`; `KinematicReachabilityChecker`; `CollisionFeasibilityChecker`; `DynamicContactFeasibilityChecker`; `AffordanceUncertaintyManager`; `PermissionAndSafetyGate`; `FutureOptionEvaluator`; `AffordanceEvidenceBuilder`; `AffordanceDecisionManager`; `AffordanceRevalidationManager`; `AffordanceTraceRecorder`.

**Обязательные записи:** AgentCapabilityProfile; EmbodimentVersion; ToolCapabilityProfile; ObjectFunctionalPropertyRecord; EnvironmentConditionRecord; ActionSchemaRef; AffordanceContextSnapshot; AffordanceCandidate; AffordanceHypothesis; AffordanceDimensionStatus; ContactModeRecord; GeometricCompatibilityReport; KinematicReachabilityReport; CollisionFeasibilityReport; DynamicFeasibilityReport; MaterialContactCompatibilityReport; ObservabilityReport; PermissionDecisionRef; SafetyAssessmentRef; FutureOptionPreservationReport; PredictedEffectSet; FailureModeSet; ApplicabilityEnvelope; CounterexampleRecord; AffordanceEvidenceBundle; AffordanceDecisionRecord; ExecutionAuthorizationRef; ExecutionTraceRef; PostconditionVerificationReport; AffordanceRevisionRecord; RevalidationImpactRecord; CompleteAffordanceTrace.

**Контракты:**
- affordance всегда привязана к Agent/Embodiment + Object/Region + Tool + Environment + Action + Task + time + versions;
- geometric compatibility, kinematic reachability, collision feasibility, dynamic/contact feasibility, observability, permission, safety, utility и predicted success — отдельные измерения;
- UNKNOWN не преобразуется в TRUE/FALSE без evidence; отсутствие capability profile не заполняется типовыми предположениями;
- семантическая метка объекта не доказывает его физическую функцию;
- геометрические/временные данные берутся из AL-126; typed relations и proof lineage — из AL-118; состояние мира остаётся в AL-108;
- возможность не равна разрешению, безопасности, желательности или подтверждённому успеху;
- жёсткие veto и permission/safety checks выполняются до ранжирования полезности;
- AL-127 не выдаёт команд и не имеет прямого доступа к приводам/исполнительному устройству;
- локальная affordance chain проверяет Post/Pre, ресурсы, побочные эффекты и сохранение будущей достижимости; глобальная проверка плана остаётся у AL-52/53;
- любые изменения агента, инструмента, объекта, среды, калибровки, policy или task stage могут требовать revalidation;
- положительные и отрицательные результаты, контрпримеры, неизвестные данные, provenance и applicability envelope сохраняются;
- исполнение, постусловия и атрибуция результата подтверждаются внешним исполнительным контуром и AL-23/62;
- EXP-127-01–36 запланированы, не выполнены; runtime-реализация, независимая валидация и capability certificate не заявляются;
- AL-127 не доказывает сознание, субъектность или достижение AGI.

**Статус:** спецификация L1; 52 процедурных шага, 36 инвариантов, 36 запланированных экспериментов; runtime-компоненты предложены, но не реализованы/не проверены.

---

## 44. Runtime: прогнозирование последствий действий и переходов состояния мира (AL-128)

**ActionConsequencePredictionManager** формирует проверяемые прогнозы изменений состояния мира при заданном действии, вмешательстве, исходном snapshot, модели перехода, граничных условиях и временном горизонте. AL-108 остаётся единственным владельцем world state и transition model versions; AL-128 не создаёт второе хранилище состояния, не выдаёт команды и не исполняет действия.

**Поток:**

`AL-108 WorldStateSnapshot → AL-23 Action/ExpectedEffects + AL-127 Affordance Envelope + AL-123 Estimand → Context/Boundary Conditions → Model/Mechanism Selection → Regime Analysis → Transition Branches → Constraint/Uncertainty/Rollout Checks → Outcome Predictions + Verification Plan → AL-115 Scenario Portfolio / AL-125 Claim Audit → Separate Authorized Execution → Observed State → Residual Analysis(AL-86) + Unplanned Effects(AL-101) → Governed Model Revision(AL-108/116/124)`

**Предлагаемые компоненты:** `TransitionQueryCompiler`; `WorldStateSnapshotAdapter`; `ActionInterventionAdapter`; `TransitionModelRegistry`; `MechanismDependencyResolver`; `RegimeAndEventDetector`; `TransitionBranchBuilder`; `DynamicsModelAdapter`; `ConstraintAndConservationChecker`; `TransitionUncertaintyPropagator`; `RolloutStabilityEvaluator`; `CounterfactualComparisonEngine`; `OutcomeObservabilityPlanner`; `TransitionResidualAnalyzer`; `TransitionEvidenceRecorder`; `TransitionGovernanceBridge`.

**Обязательные записи:** TransitionQuery; WorldStateSnapshotRef; ActionInterventionRecord; DisturbanceRecord; BoundaryConditionSet; TransitionModelVersion; MechanismReference; DynamicRegimeRecord; TransitionBranch; IntermediateStatePrediction; PredictedStateDelta; PredictedEvent; DirectEffectRecord; IndirectEffectRecord; SideEffectSet; FailureModeSet; ConstraintCheckReport; ConservationBalanceReport; TransitionUncertaintyReport; RolloutStabilityReport; CounterfactualAssumptionSet; OutcomeObservabilityPlan; TransitionResidualExpectation; TransitionPredictionBundle; ObservedOutcomeRecord; TransitionResidualRecord; UnmodeledEffectRecord; TransitionRevisionProposal; CompleteTransitionTrace.

**Контракты:**
- AL-108 — единственный владелец постоянного состояния мира и версий переходов; AL-128 хранит прогнозы, branches, traces и evidence;
- прогноз привязан к точной версии исходного состояния, action schema/mapping, transition model, параметров, контекста и времени;
- predicted, simulated, observed, inferred, counterfactual, unknown и invalid states — разные типы;
- action mapping и intervention semantics явны; текстовая инструкция сама по себе не является исполненным вмешательством;
- прямые, косвенные, побочные эффекты, внешние возмущения и изменения состояния агента разделены;
- одношаговый и многошаговый прогноз оцениваются отдельно; rollout error, regime switches и horizon degradation сохраняются;
- мультимодальные исходы не усредняются в физически невозможное состояние;
- физические законы и conservation constraints применяются только в своей области применимости и с учётом потоков через границы;
- causal/counterfactual claims используют estimand и assumptions AL-123; correlation не считается причинным механизмом;
- unknown variables, correlated uncertainty, conflicting models и out-of-envelope states сохраняются; допустимы NOT_IDENTIFIED, MODEL_DISAGREEMENT, OUT_OF_ENVELOPE и ABSTAIN;
- каждый важный predicted effect имеет отдельный план наблюдения и проверки;
- после действия команда accepted, executed, interrupted и postcondition verified — разные статусы;
- residuals передаются в AL-86; незапланированные эффекты — в AL-101; ревизия модели проходит governance, не принимается автоматически;
- AL-128 не выдаёт физические команды и не имеет прямого доступа к исполнительным устройствам;
- EXP-128-01–36 запланированы, не выполнены; runtime-реализация, независимая валидация и capability certificate не заявляются;
- AL-128 не доказывает сознание, субъектность, понимание или достижение AGI.

**Статус:** спецификация L1; 58 процедурных шагов, 40 инвариантов, 36 запланированных экспериментов; runtime-компоненты предложены, но не реализованы/не проверены.

---

## 45. Runtime: обучение моделей на ошибках прогноза и проверяемое изменение знаний (AL-129)

**PredictionErrorLearningManager** организует цикл от неизменяемой пары предварительного прогноза и наблюдаемого результата через получение диагностического отчёта, формирование конкурирующих Learning Candidates, replay, holdout, counterexample search, regression, prospective evaluation и передачу кандидатов соответствующему governance-владельцу. AL-129 не повторяет диагностику AL-86 и не принимает изменения самостоятельно.

**Поток:**

`AL-85 Forecast Ledger + Observed Outcome + AL-81 Error Episode → Comparability Gate → AL-86 Diagnostic Report → Evidence/Dependence Audit → Candidate Generation → Model Delta → Replay + Holdout + Counterexamples + Regression → AL-82 Lesson / AL-84 Applicability / AL-89 Latent Candidate / AL-116 Novelty → Evidence Bundle → Governance Handoff(AL-88/42/108/116/124) → Admission/Restriction/Shadow/Reject → Prospective Monitoring → AL-85/108/128`

**Предлагаемые компоненты:** `LearningEpisodeAssembler`; `ForecastOutcomeComparabilityGate`; `DiagnosticReportAdapter`; `EvidenceDependenceAuditor`; `LearningTriggerRouter`; `LearningCandidateGenerator`; `ModelDeltaBuilder`; `CandidateHypothesisRegistry`; `CounterexampleSearchManager`; `ImmutableReplayRunner`; `HoldoutEvaluationManager`; `ProspectiveEvaluationPlanner`; `RegressionSuiteRunner`; `ApplicabilityEnvelopeBuilder`; `NegativeTransferAuditor`; `LearningDebtLedger`; `LearningEvidenceBundleBuilder`; `GovernanceHandoffManager`; `ProspectiveDriftMonitor`; `LearningTraceRecorder`.

**Обязательные записи:** LearningTrigger; LearningEpisode; ForecastOutcomePair; NonComparableEpisode; ResidualPatternRef; DiagnosticHypothesisRef; EvidenceDependenceReport; LearningCandidate; CandidateHypothesis; ModelDelta; CandidateAssumptionSet; CandidateFalsificationSet; CandidateComparisonMatrix; ImmutableReplayReport; HoldoutEvaluationReport; ProspectiveEvaluationPlan; CounterexampleSet; RegressionSuiteReport; ApplicabilityEnvelopeProposal; NegativeTransferReport; LearningDebtRecord; LearningEvidenceBundle; AdmissionProposal; GovernanceDecisionRef; ModelVersionAdmissionRef; RollbackRecord; ProspectiveMonitoringRecord; CompleteLearningTrace.

**Контракты:**
- immutable forecast, observed outcome и provenance не переписываются;
- ретроспективная реконструкция не называется prospective forecast;
- несопоставимые target, units, context или horizon блокируют оценку;
- AL-86 остаётся владельцем диагностики причин; AL-129 получает его report и не дублирует decomposition;
- measurement, scenario, execution, parameter, structural, representation, regime, rule и skill changes — разные типы кандидатов;
- candidate содержит точный Model Delta, assumptions, evidence, counterevidence и falsification conditions;
- baseline, replay, holdout, prospective evaluation и regression suite разделены;
- duplicate/dependent evidence не усиливает поддержку как независимые подтверждения;
- counterexamples, negative transfer, unknowns, conflicting hypotheses и learning debt сохраняются;
- улучшение predictive fit не компенсирует нарушение hard constraints, calibration, regression или safety gates;
- applicability envelope строится по реально проверенным условиям; ограниченный admission не расширяется автоматически;
- AL-82 формирует lessons; AL-84 проверяет границы обобщения; AL-89/116 исследуют скрытые факторы и новизну;
- AL-88/42/108/116/124 владеют соответствующими governance/admission изменениями; AL-129 не меняет active model;
- candidate не утверждает сам себя; его симуляция не является независимым свидетельством;
- после допуска выполняется prospective monitoring и доступен governed rollback;
- EXP-129-01–40 запланированы, не выполнены; runtime-реализация и независимая валидация не заявляются;
- AL-129 не доказывает сознание, субъектность, понимание или достижение AGI.

**Статус:** спецификация L1; 60 процедурных шагов, 40 инвариантов, 40 запланированных экспериментов; runtime-компоненты предложены, но не реализованы/не проверены.

---

## 46. Исполняемая reference fixture AL-129: прогноз → ошибка → кандидат → governance

**Реализованный тестовый target:** `al129_vertical_slice` в `cpp/experiments/al129_vertical_slice/`.

**Проверяемый поток:** `Versioned Baseline Model → Immutable ForecastRecord → Synthetic ObservedOutcome → Residual → Parameter Candidate → Locked Holdout → Governance Gate → Active Model`.

**Связанные контракты:** AL-74 (типизированные операции), AL-75 (provenance requirements), AL-85 (forecast record), AL-86 (diagnostic boundary), AL-108 (active model ownership), AL-128 (transition prediction), AL-129 (candidate evaluation and governance handoff).

**Реализованные элементы:**
- C++20 model/state/action/forecast/outcome/residual/candidate records;
- immutable forecast fields enforced through const members and compile-time assertion;
- separate predictor and synthetic-plant code paths;
- least-squares estimation of a preselected viscous damping parameter;
- train/holdout episode-ID disjointness check;
- holdout MAE comparison;
- candidate parent-version check;
- pending/denied/approved governance states;
- nine deterministic contract, leakage and governance checks;
- CMake/CTest target, included in repository CI.

**Локальный результат 2026-12-16:** GCC 14.2.0, Clang 17.0.0, CMake 3.31.6; root CMake configuration and both targets compiled; CTest 1/1 passed; internal fixture checks 9/9 passed; direct Clang build with AddressSanitizer and UndefinedBehaviorSanitizer completed without diagnostics. Baseline holdout velocity MAE = 0.218750 m/s; candidate = 0.000000 m/s; estimated damping = 0.500000 N·s/m. Governance state in the experiment is PENDING and active model remains `baseline-v1`.

**Ограничения:** synthetic deterministic plant only; no physical sensor or actuator; no persistent model registry; no production AL-15 integration; no cryptographic provenance DAG; no uncertainty/noise study; no general structural mechanism discovery; no cross-device test. The synthetic plant follows the same declared discrete equations through a separate implementation, so zero holdout error is expected for this constructed case and is not evidence of real-world generalization.

**Подробный протокол:** [20_AL129_EXECUTABLE_VERTICAL_SLICE_2026-12-16.md](../experiments/20_AL129_EXECUTABLE_VERTICAL_SLICE_2026-12-16.md).

**CI:** GitHub Actions run 767 для commit `f5e98b7` прошёл structural validation, CMake configure/build и CTest: [run 767](https://github.com/creator-m1r/IThink/actions/runs/49726484309).

**Зрелость:** executable reference fixture for one synthetic scenario. AL-129 specification remains L1; production runtime integration and independent physical validation are not claimed.


---

## 47. Исполняемая fixture AL-129: конкурирующие механизмы и различающие вмешательства

**Тестовый target:** `al129_hypothesis_discrimination` в `cpp/experiments/al129_hypothesis_discrimination/`.

**Поток:** `CandidateHypothesisSet → CandidateActionSet → PredictedOutcomeMatrix → DiscriminatingAction → RegisteredObservation → ResidualProfile → CompatibleHypothesisSet → NextActionOrModelDiscrepancy`.

**Реализованные элементы:**
- конечный реестр пяти заданных гипотез: отсутствие сопротивления, вязкое сопротивление, постоянное смещение силы, ошибка массы, смещение датчика;
- отдельные реализации предсказателя и синтетического тестового процесса;
- сравнение профилей ошибок по последовательности воздействий;
- сохранение неоднозначности, если первое наблюдение совместимо с несколькими гипотезами;
- выбор действия по среднему попарному расхождению прогнозов среди доступных действий;
- отказ, если ни одно действие не даёт ненулевого попарного расхождения;
- проверка соответствия ID действия и наблюдения и допустимого источника;
- шесть детерминированных проверок, CMake/CTest target.

**Граница метода:** среднее попарное расхождение — простая эвристика, а не универсальная оптимизация эксперимента. Не учитываются шум, вероятности, цена, безопасность, стоимость времени, неравная важность гипотез и многомерные наблюдения. Конечный набор задан вручную; истинная гипотеза заранее присутствует. Если ни одна гипотеза не подходит, будущая версия должна возвращать MODEL_SET_INADEQUATE / MODEL_DISCREPANCY, а не выбирать наименее плохую как истинную.

**Связанные алгоритмы:** AL-37, AL-40, AL-43–48, AL-57, AL-58, AL-85/86/128/129. Fixture соединяет их на одном synthetic case, но не заменяет их отдельные обязанности.

**Протокол:** [21_AL129_COMPETING_HYPOTHESES_AND_DISCRIMINATING_INTERVENTIONS.md](../experiments/21_AL129_COMPETING_HYPOTHESES_AND_DISCRIMINATING_INTERVENTIONS.md).

**Зрелость:** C++20 reference fixture for a finite synthetic hypothesis set; спецификации остаются L1. Физическая проверка, независимое воспроизведение и production runtime integration не заявляются.


---

## 48. AL-129: обнаружение недостаточности реестра гипотез

**Target:** `al129_hypothesis_discrimination`.

**Расширенный поток:** `CandidateHypothesisSet → RegisteredActionsAndObservations → ResidualProfileForEveryCandidate → CompatibilityGate → MODEL_SET_COMPATIBLE | MODEL_SET_INADEQUATE → DiagnosticDiscrepancyRecord → NewEvidenceOrHypothesisProposal → GovernanceHandoff`.

**Реализованные элементы:**
- оценка совместимости каждого кандидата по RMSE на одной и той же последовательности зарегистрированных действий;
- заранее заданный предел совместимости и отказ от постфактум подбора допуска;
- статус `MODEL_SET_INADEQUATE`, если ни один кандидат не проходит предел или реестр пуст;
- сохранение всех оценок, включая лучший по RMSE вариант, исключительно как диагностического кандидата;
- запрет преобразовывать относительное ранжирование несовместимых кандидатов в выбор истины;
- проверки конечности наблюдения и допустимости tolerance;
- 11 внутренних детерминированных проверок второго target.

**Диагностическая граница:** `MODEL_SET_INADEQUATE` не означает автоматически «найден новый механизм». Это сигнал, что текущий реестр не объясняет наблюдения в пределах объявленной метрики и допуска. Перед добавлением механизма должны быть проверены измерительный тракт, единицы, временная привязка, action mapping, начальное состояние, возмущения, режим системы и дефекты реализации.

**Протокол:** [22_AL129_MODEL_SET_INADEQUACY_AND_MODEL_DISCREPANCY.md](../experiments/22_AL129_MODEL_SET_INADEQUACY_AND_MODEL_DISCREPANCY.md).

**Зрелость:** C++20 synthetic reference fixture; AL-129 остаётся L1. Детерминированные perturbation checks не являются статистической шумовой моделью. Независимая физическая валидация и production runtime integration не заявляются.



---

## 49. AL-130: структурированная диагностика расхождений

**DiscrepancyDiagnosisManager** принимает сопоставимую пару прогноза и результата, provenance, residual profile, версии модели/датчика/action schema и диагностические результаты AL-86/129. Его задача — различить классы возможных причин расхождения, не объявляя автоматически структурную ошибку модели.

**Поток:**

`Immutable Forecast/Outcome → Comparability Gate → Measurement/Action Pipeline Integrity → Structured Residual Profile → Fault Hypothesis Matrix → Identifiability Check → Pre-registered Discriminating Test Plan → Evidence Update → Governance Handoff`

**Классы причин:** measurement noise; sensor bias/drift; measurement pipeline fault; action realization/mapping fault; initial-state mismatch; exogenous disturbance; regime change; parameter mismatch; structural model mismatch; implementation/numerical fault; compound/unresolved fault.

**Компоненты:** `DiscrepancyEpisodeAssembler`; `ComparabilityGate`; `MeasurementPipelineAuditor`; `ActionRealizationAuditor`; `ResidualFeatureExtractor`; `ResidualDependenceAnalyzer`; `RegimeBoundarySegmenter`; `FaultHypothesisBuilder`; `FaultSignatureMatcher`; `IdentifiabilityAnalyzer`; `DiscriminatingTestPlanner`; `DiagnosticEvidenceLedger`; `DiagnosticReportBuilder`; `GovernanceHandoffAdapter`.

**Обязательные контракты:**
- исходные прогнозы/наблюдения immutable; derived features сохраняют формулу, окно, units, параметры и lineage;
- несопоставимость target, units, coordinate frame, timebase, horizon или action semantics блокирует численную диагностику;
- commanded action и realized action; sensor reading и inferred world state — разные типы;
- RMSE не заменяет signed/time/channel residual profile;
- autocorrelation, heteroscedasticity, cross-channel dependence, missingness, clipping и saturation не скрываются агрегацией;
- независимость каналов подтверждается устройством измерительного тракта, а не предположением;
- шумовые модели имеют maturity level; bounded perturbations не называются вероятностной моделью;
- parameter mismatch, structural mismatch, regime change и external disturbance не смешиваются;
- каждая fault hypothesis имеет assumptions, predicted consequences, evidence-for/evidence-against и falsification conditions;
- observationally equivalent hypotheses возвращают `NOT_IDENTIFIABLE`, а не искусственный рейтинг;
- compound faults разрешены; если все кандидаты опровергнуты, возвращается `DIAGNOSTIC_SET_INADEQUATE`;
- план различающего теста фиксируется до результата; физическое вмешательство требует отдельной авторизации;
- AL-130 не меняет active model, calibration, controller или actuator settings; он передаёт evidence bundle владельцам governance;
- AL-86 сохраняет владение общей диагностикой residuals; AL-130 специализируется на структурированном разделении measurement/action/environment/regime/model fault families;
- EXP-130-01–14 запланированы, не выполнены; reference implementation и независимая физическая валидация не заявляются;
- AL-130 не доказывает сознание, субъектность, понимание или достижение AGI.

**Протокол:** [23_AL130_STRUCTURED_DISCREPANCY_DIAGNOSIS.md](../experiments/23_AL130_STRUCTURED_DISCREPANCY_DIAGNOSIS.md).

**Зрелость:** L1 specification; 50 процедурных этапов, 26 инвариантов, 14 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 50. AL-131: синтез и фальсификация новых объясняющих гипотез

**HypothesisSynthesisManager** получает подтверждённое необъяснённое явление от AL-130, ограничения и версии моделей от владельцев соответствующих данных, формирует типизированные структурные/режимные/причинные/измерительные/композиционные кандидаты, выводит их проверяемые следствия и контрпримеры и передаёт evidence bundle на независимую проверку и governance. AL-131 не объявляет истинность кандидата и не меняет active model.

**Поток:**

`UnexplainedPhenomenon(AL-130) → Evidence/Assumption Separation → Constraint & Known-Explanation Coverage → Bounded Search-Space Partition → Typed Variable/Relation/Transition Synthesis → Formal Validation → Consequence Derivation → Counterexample/Falsification Search → Holdout/Identifiability/Complexity Audit → Discriminating Test Plan → Immutable New Evidence → Evidence Bundle → Governance Handoff`

**Предлагаемые компоненты:** `UnexplainedPhenomenonAssembler`; `EvidenceAndAssumptionTypeChecker`; `ConstraintAndUnitResolver`; `KnownExplanationCoverageAnalyzer`; `SearchSpacePartitioner`; `LatentVariableProposalBuilder`; `TypedRelationProposalBuilder`; `TransitionRuleSynthesizer`; `RegimeConditionalRuleBuilder`; `MechanismCompositionEngine`; `AnalogyTransferAuditor`; `HypothesisDerivationRecorder`; `CandidateFormalValidator`; `ConsequenceDeriver`; `CounterexampleSearchManager`; `ApplicabilityBoundaryTester`; `EvidenceDependenceAuditor`; `HoldoutLeakageGuard`; `CandidateComparisonPortfolio`; `IdentifiabilityAnalyzer`; `DiscriminatingPredictionBuilder`; `ExperimentProtocolFreezer`; `ResourceBoundSearchController`; `HypothesisEvidenceBundleBuilder`; `GovernanceHandoffAdapter`; `ProspectiveMonitoringPlanner`.

**Обязательные контракты:**
- исходные evidence records immutable; каждая операция синтеза имеет derivation trace и версии premises/rules;
- observations, derived features, assumptions, analogies, simulations, counterfactuals и inferences — разные типы;
- каждый latent variable имеет operational definition или явно обозначен как неоперационализированный;
- units, coordinate frame, timebase и typed relations проверяются до численного/логического исполнения;
- causal relation не выводится из корреляции или временного предшествования без отдельного causal basis;
- parameter, structural, measurement, action, regime и compound hypotheses разделяются;
- каждый candidate имеет predicted observations, predicted non-observations, assumptions, applicability envelope и falsification conditions;
- fit, explanatory coverage, complexity, identifiability, constraint consistency и evidence independence оцениваются раздельно;
- holdout не используется для настройки после вскрытия; зависимые свидетельства не считаются независимыми;
- observational equivalence сохраняется как NOT_IDENTIFIABLE; отсутствие контрпримера не доказывает универсальность;
- аналогия создаёт проверяемый candidate, но не evidence о механизме;
- candidate не подтверждает себя собственной симуляцией; требуется независимый oracle для соответствующих fixtures;
- resource exhaustion создаёт checkpoint/RESOURCE_LIMIT, а не ложное завершение;
- экспериментальный протокол и критерии фиксируются до получения новых данных; физическое вмешательство требует отдельной авторизации;
- governance handoff не равен admission; active model меняется только через отдельное контролируемое решение с rollback и prospective monitoring;
- AL-72 сохраняет общий discovery/admission contract; AL-130 — discrepancy diagnosis; AL-129 — learning candidate/governance flow; AL-108 — active state/model ownership; AL-123 — causal estimand ownership; AL-68 — experimental learning;
- EXP-131-01–18 запланированы, не выполнены; runtime implementation и независимая валидация не заявляются;
- AL-131 не доказывает сознание, субъектность, понимание или достижение AGI.

**Протокол:** [24_AL131_HYPOTHESIS_SYNTHESIS_AND_FALSIFICATION.md](../experiments/24_AL131_HYPOTHESIS_SYNTHESIS_AND_FALSIFICATION.md).

**Зрелость:** L1 specification; 95 процедурных этапов, 30 инвариантов, 18 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 51. AL-132: открытие абстрактных понятий и перенос структур между доменами

**ConceptAbstractionManager** извлекает типизированные структуры из наблюдений и проверенных гипотез, формирует ConceptCandidate и DomainMapping, определяет семейство преобразований для каждого InvarianceClaim, строит проверяемые следствия переноса и сохраняет контрпримеры/границы применимости. AL-132 не объявляет причинность по структурному сходству и не изменяет Conceptual Hierarchy без governance admission.

**Поток:**

`Task/Scope Definition → DomainContext & Evidence Assembly → Typed Entity/Relation Graphs → Repeated Structure Mining → Transformation/Invariant Candidate → Concept Candidate & Contrastive Examples → Cross-Domain Role/Relation Mapping → Ambiguity/Identifiability Analysis → Transfer Predictions → Frozen Transfer Tests → Counterexamples & Scope Evaluation → Concept Evidence Bundle → Knowledge Governance → Prospective Drift Monitoring`

**Предлагаемые компоненты:** `DomainContextRegistry`; `EntityStructureExtractor`; `TypedRelationGraphBuilder`; `StructuralFragmentMiner`; `GraphRoleMatcher`; `PartialMappingEnumerator`; `MappingAmbiguityAnalyzer`; `TransformationFamilyRegistry`; `InvariantCandidateMiner`; `CovarianceInvariantClassifier`; `MeasurementConfoundingAuditor`; `DimensionalConsistencyChecker`; `TemporalStructureComparator`; `ConceptCandidateAssembler`; `ConceptIntensionExtensionLedger`; `ContrastiveExampleBuilder`; `BoundaryAndCounterexampleSearch`; `ConceptDeduplicationManager`; `ConceptConflictDetector`; `SubtypeContractChecker`; `MultipleInheritanceConsistencyChecker`; `DomainTransferPredictionBuilder`; `TransferProtocolFreezer`; `IndependentDomainEvaluator`; `ConceptEvidenceBundleBuilder`; `KnowledgeGovernanceAdapter`; `ProspectiveConceptMonitor`; `ResourceBoundMappingSearch`.

**Обязательные контракты:**
- понятие имеет versioned canonical/operational definition либо явный пробел; экземпляры и определения имеют provenance;
- observed, inferred, latent, simulated и assumed attributes — разные типы;
- structural similarity, statistical invariance, functional equivalence, mechanism invariance и causal relation не смешиваются;
- каждый InvarianceClaim определяет transformation family, conditions, scope и counterexamples;
- common measurement pipeline и preprocessing artifacts проверяются как возможные источники ложной инвариантности;
- одного принципа invariance недостаточно для идентификации latent causal variables; assumptions и equivalence classes сохраняются;
- DomainMapping указывает сохранённые, потерянные, неопределённые и неотображённые свойства; обратимость не предполагается;
- graph mapping учитывает роли, типы отношений, направление, арность, ограничения, temporal semantics и units;
- текстовая близость, одинаковые названия и поверхностное сходство не достаточны для concept match;
- каждый ConceptCandidate имеет positive, near-miss, negative, boundary и unknown examples с отдельным основанием;
- unknown не трактуется как negative; subtype обязан соблюдать parent contracts;
- понятия могут образовывать граф с множественным наследованием; циклы и конфликтующие ограничения выявляются явно;
- concept utility, structural preservation, predictive transfer, complexity, information loss и evidence quality оцениваются раздельно;
- baseline, independent target domains, holdout и prospective cases задаются до раскрытия результата;
- причинный перенос требует causal assumptions/intervention semantics и принадлежит владельцу AL-123;
- неидентифицируемые mappings сохраняются как MAPPING_NOT_IDENTIFIABLE;
- admission выполняет отдельный knowledge governance; версии и прежние контрпримеры не удаляются;
- AL-26 предоставляет события; AL-71/Conceptual Hierarchy хранит допущенные понятия; AL-131 синтезирует локальные гипотезы; AL-132 проверяет абстракции/перенос; AL-68 сохраняет экспериментальный цикл;
- EXP-132-01–20 запланированы, не выполнены; runtime implementation и независимые междоменные проверки не заявляются;
- AL-132 не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания, ограничения и протокол:** [25_AL132_CONCEPT_ABSTRACTION_AND_STRUCTURAL_TRANSFER.md](../experiments/25_AL132_CONCEPT_ABSTRACTION_AND_STRUCTURAL_TRANSFER.md).

**Зрелость:** L1 specification; 98 процедурных этапов, 32 инварианта, 20 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 52. AL-133: рекурсивное метаабстрагирование и индуктивное открытие семейств алгоритмов

**AlgorithmMetaAbstractionManager** анализирует versioned алгоритмы и их типизированные control-flow/data-flow/effect graphs, выделяет повторяющиеся вычислительные структуры и точки вариации, строит MetaAbstractionCandidate с контрактами параметров, изобретает higher-order operators, исследует композиции абстракций нескольких уровней и синтезирует новые алгоритмы в ограниченной grammar/DSL/IR. Все кандидаты проходят независимые проверки, контрпримерно-управляемое уточнение, resource accounting и отдельный governance admission.

**Поток:**

`Task/Contract Freeze → Algorithm Artifact & Provenance → Source/AST/CFG/IR Mapping → Typed Operation/Effect Extraction → Control/Data/Effect Graphs → Repeated Subgraph Mining → Semantic Alignment → Variation-Point Recovery → Meta-Abstraction Candidate → Higher-Order Operator Invention → Recursive Meta-Abstraction → Typed-Hole Program Synthesis → Abstract Interpretation & Search Control → Sound/Heuristic Pruning Ledger → Independent Oracle/Counterexample Refinement → Family/Transfer Evaluation → Evidence Bundle → Governance/Permission Gate → Prospective Regression & Rollback`

**Предлагаемые компоненты:** `AlgorithmArtifactRegistry`; `AlgorithmRepresentationLoader`; `SourceToIRMapper`; `ContractExtractor`; `OperationSemanticsRegistry`; `EffectAndStateAnalyzer`; `ControlFlowGraphBuilder`; `DataFlowGraphBuilder`; `TypedAlgorithmGraphBuilder`; `RepeatedSubgraphMiner`; `SemanticAlignmentChecker`; `VariationPointDetector`; `MetaAbstractionAssembler`; `CallableSlotTypeChecker`; `HigherOrderOperatorInventor`; `ContractTransformer`; `MetaAbstractionComposer`; `RecursiveAbstractionAnalyzer`; `AbstractionUtilityEvaluator`; `SynthesisGrammarRegistry`; `TypedHoleGenerator`; `PartialProgramAnalyzer`; `AbstractInterpretationEngine`; `SearchOrderPlanner`; `SoundPruningVerifier`; `HeuristicPruningLedger`; `CandidateEnumerator`; `CounterexampleGuidedRefiner`; `TerminationObligationChecker`; `IndependentOracleRunner`; `NovelCompositionEvaluator`; `AlgorithmFamilyRegistry`; `AlgorithmEvidenceBundleBuilder`; `GovernanceAdmissionAdapter`; `RuntimePermissionGate`; `RegressionAndRollbackMonitor`; `ResourceBoundSearchController`.

**Обязательные контракты:**
- единая Cognitive Identity, единые цели, Workspace и долговременная память сохраняются; workers не образуют независимые разумы или конкурирующие памяти;
- source artifact/hash/version и source mapping сохраняются; source, AST, CFG, IR и execution trace — разные типы представления;
- control-flow, data-flow, effect-order и call relations не сливаются без явной семантики;
- структурное совпадение не считается behavioral equivalence; behavior сравнивается только в заданном scope входов, сред и наблюдаемых эффектов;
- каждая meta-abstraction имеет typed slots, slot contracts, fixed structure, variation points, effects, applicability и derivation trace;
- исходные экземпляры должны восстанавливаться допустимыми подстановками либо mismatch фиксируется;
- unknown/opaque semantics не заполняется догадкой; критическая неизвестная семантика блокирует вывод эквивалентности;
- higher-order callable имеет тип, контракт, effect/exception semantics и permission boundary;
- contract transformer и композиция должны иметь доказанные правила или явно оставаться conjectures;
- рекурсивное описание не разрешает бесконечную runtime recursion; termination obligations фиксируются отдельно;
- новый уровень метаабстракции должен добавлять проверяемую выразительную/синтезирующую способность, а не только новый уровень названия;
- синтез идёт в versioned grammar/DSL/IR; все candidates и derivation traces сохраняются;
- sound pruning отделяется от heuristic pruning; причины всех отсечений журналируются;
- неполный поиск не объявляется полным; resource exhaustion сохраняет frontier/checkpoint;
- примеры не заменяют контракты; oracle по возможности независим от synthesis engine;
- counterexample-guided refinement создаёт новую версию constraints, не переписывает исходный тест;
- holdout не используется для настройки после раскрытия; композиционное обобщение проверяется на новых комбинациях;
- correctness, termination, completeness scope, transferability, resource cost и maintainability оцениваются раздельно;
- синтезированный алгоритм не запускается с неизвестными/неразрешёнными effects; runtime admission требует permission gate, monitoring и rollback;
- AL-132 предоставляет понятия/структурные переносы; AL-133 абстрагирует сами алгоритмы и синтезирует семейства процедур;
- EXP-133-01–24 запланированы, не выполнены; reference implementation и независимые тестовые результаты не заявляются;
- AL-133 не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания и полный протокол:** [26_AL133_RECURSIVE_META_ABSTRACTION_AND_ALGORITHM_INDUCTION.md](../experiments/26_AL133_RECURSIVE_META_ABSTRACTION_AND_ALGORITHM_INDUCTION.md).

**Зрелость:** L1 specification; 125 процедурных этапов, 38 инвариантов, 24 запланированных эксперимента. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 53. AL-134: открытие вычислительных принципов, законов преобразования и границ алгоритмического поиска

**ComputationalPrincipleDiscoveryManager** исследует типизированные вычислительные модели, операции и алгоритмические семейства; формирует кандидаты законов преобразования, инвариантов, симметрий, декомпозиций, верхних/нижних оценок и сертификатов. Каждый принцип имеет scope, assumptions, доказательные обязательства, контрпримеры и независимую проверку. Lower bounds не переносятся между моделями без доказательства; finite examples не считаются универсальными законами.

**Поток:**

`Problem/Model/Cost Semantics Freeze → Typed Operations & Contracts → Law/Transformation Candidates → Invariant & Symmetry Analysis → Decomposition/Composition Obligations → Upper-Bound Construction → Model-Scoped Lower-Bound Reasoning → Certificate Production → Independent Verification → Counterexample/Boundary Refinement → Complexity/Pareto Evaluation → Principle Evidence Bundle → Novelty Audit → Governance Admission → Prospective Monitoring`

**Предлагаемые компоненты:** `ComputationalProblemRegistry`; `ComputationalModelRegistry`; `PrimitiveOperationCostRegistry`; `SemanticLawCandidateMiner`; `AlgebraicLawVerifier`; `ProgramTransformationAnalyzer`; `ObservationalEquivalenceChecker`; `StateTransitionInvariantMiner`; `InductiveInvariantVerifier`; `SymmetryGroupAnalyzer`; `SymmetryBreakingDetector`; `SafeStateSpaceReducer`; `DependencyPartitionAnalyzer`; `DecompositionContractChecker`; `CompositionTheoremBuilder`; `RecurrenceAnalyzer`; `UpperBoundProofBuilder`; `LowerBoundMethodSelector`; `AdversarialInstanceGenerator`; `ReductionVerifier`; `ComplexityQuantifierAuditor`; `CertificateProducerAdapter`; `IndependentCertificateVerifier`; `CertificateVersionChecker`; `CounterexampleMinimizer`; `ScopeBoundaryAnalyzer`; `ParetoResourceEvaluator`; `NoveltyAndRediscoveryAuditor`; `ComputationalPrincipleRegistry`; `EvidenceGraphBuilder`; `GovernanceAdmissionAdapter`; `ProspectivePrincipleMonitor`; `ResourceBoundDiscoveryController`.

**Обязательные контракты:**
- единая Cognitive Identity и общий evidence/knowledge store сохраняются;
- каждый закон, инвариант и bound привязан к типам, assumptions, версии модели, input-size definition и scope;
- computational model перечисляет primitive operations и cost semantics;
- upper bound требует конструктивного алгоритма и доказанного анализа; finite benchmarks не заменяют theorem;
- lower bound имеет точные кванторы, adversary/reduction/proof method и область класса алгоритмов;
- deterministic/randomized, uniform/non-uniform, worst-case/average-case, exact/approximation не смешиваются;
- time, space, communication, memory, energy и verification cost учитываются раздельно;
- observational equivalence ограничена указанным scope и набором наблюдаемых эффектов;
- алгебраические законы проверяются для конкретных типов и семантики; effects, exceptions, mutation и floating-point rounding не игнорируются;
- инвариант требует base case и preservation proof; симметрия — доказанного сохранения задачи и objective;
- decomposition требует корректного composition theorem; локальная оптимальность не считается глобальной автоматически;
- certificate producer отделён от независимого verifier; сертификат привязан к точным hashes/spec/model versions;
- theorem, machine-checked theorem, empirical regularity, conjecture, heuristic, refuted и unknown — разные статусы;
- counterexamples, negative results и границы применимости сохраняются в version history;
- novelty/rediscovery status не смешивается с корректностью и полезностью;
- Pareto trade-offs не сводятся к единому score; preprocessing/verification overhead учитывается;
- AL-132 предоставляет структурные понятия; AL-133 — алгоритмические семейства; AL-134 исследует математические принципы, корректность, стоимость и пределы вычислений;
- EXP-134-01–26 запланированы, не выполнены; runtime implementation и независимые verification results не заявляются;
- AL-134 не решает P vs NP и не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания и полный протокол:** [27_AL134_COMPUTATIONAL_PRINCIPLES_AND_CERTIFIED_BOUNDS.md](../experiments/27_AL134_COMPUTATIONAL_PRINCIPLES_AND_CERTIFIED_BOUNDS.md).

**Зрелость:** L1 specification; 128 процедурных этапов, 40 инвариантов, 26 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 54. AL-135: автономное формирование исследовательских задач и замкнутый цикл экспериментального открытия

**AutonomousResearchCycleManager** связывает выявление пробелов знаний, формирование вопросов, построение конкурирующих гипотез, вывод различающих предсказаний, проектирование экспериментов, разрешённое исполнение, независимый анализ и версионируемое обновление общего knowledge/evidence graph. AL-135 — исследовательская функция единой Cognitive Identity, а не отдельный автономный субъект.

**Поток:**

`Knowledge Snapshot → Gap Detection & Provenance Audit → Question Operationalization → Prior-Art Review → Competing Hypothesis Space → Pre-registered Predictions → Discriminating Experiment Design → Feasibility/Safety/Permission Gate → Authorized Execution → Immutable Observations → Independent Analysis → Replication/Sensitivity Review → Scoped Conclusion → Governance Knowledge Update → Next-Question Prioritization → Full Cycle Audit`

**Предлагаемые компоненты:** `KnowledgeGapDetector`; `KnowledgeCoverageAuditor`; `SearchCompletenessAuditor`; `ContradictionAndScopeMapper`; `ResearchQuestionGenerator`; `QuestionOperationalizationChecker`; `PriorArtAndNoveltyAuditor`; `ResearchDependencyGraph`; `HypothesisSpaceBuilder`; `AlternativeExplanationGenerator`; `NullHypothesisBuilder`; `HypothesisConsistencyChecker`; `PredictionDerivationEngine`; `PredictionPreRegistrationStore`; `DiscriminatingConditionFinder`; `ObservationalIndistinguishabilityChecker`; `ExperimentDesignGenerator`; `BayesianInformationGainEstimator`; `RobustExperimentDesignEvaluator`; `PowerAndSampleSizeAnalyzer`; `ConfounderAndNuisanceAuditor`; `ExperimentFeasibilityChecker`; `ResearchSafetyAndPermissionGate`; `ProtocolVersionController`; `ExperimentExecutionAdapter`; `ImmutableObservationStore`; `DataLineageTracker`; `IndependentAnalysisRunner`; `ReplicationAndReproducibilityChecker`; `HypothesisUpdateEngine`; `ResearchConclusionBuilder`; `NegativeResultRegistry`; `ResearchPriorityParetoPlanner`; `ResearchCycleAuditor`; `KnowledgeGovernanceAdapter`; `NextQuestionScheduler`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются; исследовательские роли — компетенции единого runtime;
- gap detection отличает epistemic gap от search/index/access failure;
- idea, research question, hypothesis, prediction, observation и conclusion — разные типы данных;
- operationalized question имеет scope, observable/formal criterion, success/disconfirmation criteria и feasible test path;
- prior-art review и novelty status фиксируются отдельно от truth claim;
- hypothesis set сохраняет конкурирующие объяснения, null/measurement-error alternatives и derivation traces;
- prediction и analysis plan фиксируются до раскрытия test data; post hoc changes версионируются;
- эксперимент должен различать predictions в рамках доступного измерительного разрешения; observational indistinguishability явно фиксируется;
- expected information gain — один из критериев, а не единственная мера ценности; assumptions prior/likelihood сохраняются;
- confounders, nuisance variables, power, randomization, replication и measurement uncertainty учитываются или явно остаются unknown;
- raw observations неизменяемы; производные данные имеют provenance/lineage;
- simulation, synthetic data и real-world observations типизированы раздельно;
- отрицательные, нулевые, неудачные, прерванные и невоспроизводимые результаты сохраняются;
- отсутствие статистической значимости не доказывает нулевой эффект; статистическая значимость не доказывает причинность;
- inconclusive/underpowered/confounded не переводятся в supported;
- producer и independent verifier разделены; повторный анализ и replication учитываются отдельно;
- physical/external experiments требуют permission gate, safety review, stop/abort rules и human oversight по risk class;
- высокая ожидаемая информация не отменяет безопасность, законность, этику и права людей;
- conclusion ограничен данными, моделью и scope; knowledge update проходит governance;
- приоритизация хранит Pareto trade-offs и rationale, защищается от metric gaming;
- полный lineage от gap до conclusion и следующего вопроса обязателен;
- EXP-135-01–28 запланированы, не выполнены; runtime implementation и реальное автоматическое исследование не заявляются;
- AL-135 не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания и полный протокол:** [28_AL135_AUTONOMOUS_RESEARCH_QUESTION_FORMATION_AND_CLOSED_LOOP_DISCOVERY.md](../experiments/28_AL135_AUTONOMOUS_RESEARCH_QUESTION_FORMATION_AND_CLOSED_LOOP_DISCOVERY.md).

**Зрелость:** L1 specification; 147 процедурных этапов, 44 инварианта, 28 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 55. AL-136: многоуровневая причинно-следственная модель мира и предсказательное моделирование состояний

**MultilevelCausalWorldModelManager** связывает сущности, состояния, процессы, события, измерения, ограничения и причинные механизмы в версионируемую динамическую модель. Поддерживает прогноз траекторий, оценку скрытых состояний, наблюдательные/интервенционные/контрфактические запросы, многоуровневые связи и диагностику расхождений. Модельный вывод не приравнивается к факту внешнего мира.

**Поток:**

`Entity/Observation Typing → State & Event Reconstruction → Process/Mechanism Modeling → Causal Candidate Graphs → Confounder/Equivalence Analysis → Dynamic State-Transition Model → Multilevel Mapping → State Estimation → Forecast Trajectory → Intervention/Counterfactual Query → Identifiability/Sensitivity Checks → Independent Validation → Forecast-vs-Observation Diagnosis (AL-130) → Versioned Model Update → Governance`

**Предлагаемые компоненты:** `WorldEntityRegistry`; `EntityIdentityResolver`; `StateSnapshotStore`; `StateVariableTypeRegistry`; `ProcessMechanismRegistry`; `EventTimelineBuilder`; `ObservationModelRegistry`; `MeasurementQualityAuditor`; `CausalRelationEvidenceClassifier`; `CausalGraphCandidateBuilder`; `ConfounderAndMediatorAnalyzer`; `MarkovEquivalenceAnalyzer`; `DynamicCausalModelBuilder`; `FeedbackLoopSemanticsEngine`; `TimeIndexAndLagResolver`; `StateTransitionEngine`; `ConstraintAndConservationChecker`; `MultilevelMappingRegistry`; `MicroMacroAggregationAnalyzer`; `StateEstimator`; `UncertaintyPropagationEngine`; `TrajectoryPredictor`; `ForecastValidityMonitor`; `InterventionSemanticsEngine`; `CounterfactualAbductionEngine`; `CounterfactualScenarioBuilder`; `CausalIdentifiabilityChecker`; `SensitivityAndRobustnessAnalyzer`; `ForecastObservationComparator`; `CausalModelValidationRunner`; `CausalModelVersionController`; `CausalEvidenceLineageBuilder`; `CausalModelGovernanceAdapter`; `WorldModelAuditReporter`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются;
- entity identity отделена от state; observed, estimated, latent, simulated и predicted values имеют разные типы/provenance;
- process/mechanism не сводится к корреляции или направленной дуге без объяснения;
- temporal precedence, association, prediction и causal effect — разные evidential statuses;
- каждый causal edge имеет assumptions, evidence class, scope и validity domain;
- несколько observationally equivalent causal graphs сохраняются при недостаточной идентификации;
- DAG, time-unrolled DAG, dynamic graph и feedback system используют разные формальные semantics;
- observation model отделена от state-transition model; sensor drift/failure не приравнивается к изменению физического состояния;
- time, lag, update order, units, initial/boundary conditions и constraints задаются явно;
- uncertainty процесса, измерения, параметров и model form учитывается раздельно;
- многоуровневые micro/macro mappings и aggregation error задаются явно; перенос причин между уровнями без доказательства запрещён;
- observational, interventional и counterfactual queries разделены; counterfactual требует factual context, model assumptions и явных changed/held-fixed variables;
- неидентифицируемый эффект возвращается как not_identified/partially_identified, а не как установленный факт;
- прогноз ограничен horizon и validity domain; out-of-domain условия вызывают warning/abstention;
- simulation-only и model-derived counterfactual evidence не выдаются за реальные наблюдения;
- frozen forecasts сохраняются до поступления будущих observations;
- discrepancy классифицируется до state/parameter/observation/structure update;
- все обновления версионируются и проходят governance;
- EXP-136-01–30 запланированы, не выполнены; runtime implementation и реальная causal validation не заявляются;
- AL-136 не предоставляет разрешения на физические вмешательства и не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания и полный протокол:** [29_AL136_MULTILEVEL_CAUSAL_WORLD_MODEL_AND_COUNTERFACTUAL_STATE_PREDICTION.md](../experiments/29_AL136_MULTILEVEL_CAUSAL_WORLD_MODEL_AND_COUNTERFACTUAL_STATE_PREDICTION.md).

**Зрелость:** L1 specification; 144 процедурных этапа, 46 инвариантов, 30 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 56. AL-137: пространственно-временная модель мира — топология, геометрия, движение и взаимодействия

**SpatiotemporalWorldModelManager** добавляет пространственную и временную семантику к сущностям, процессам, событиям, состояниям и причинно-динамическим моделям. Представляет объекты и области через отдельные геометрические, топологические, метрические, семантические и событийные слои; связывает их с координатными системами, часами, позами, траекториями и пространственными взаимодействиями.

**Поток:**

`Task/Scale Definition → Spatial Entity Typing → Geometry Reconstruction → Topology Reconstruction → Coordinate Frames/Transforms → Clock Synchronization → Pose/Trajectory Estimation → Event/Interaction Modeling → Spatiotemporal Reasoning → Motion/Collision/Reachability Prediction → Observation Comparison → Versioned Map Update → Governance`

**Предлагаемые компоненты:** `SpatialEntityRegistry`; `SpatialIdentityResolver`; `GeometryTypeRegistry`; `GeometryReconstructionEngine`; `GeometryApproximationAuditor`; `TopologyRelationEngine`; `SpatialConstraintRegistry`; `CoordinateFrameRegistry`; `FrameGraphResolver`; `TransformCompositionEngine`; `TransformCycleConsistencyChecker`; `CalibrationVersionRegistry`; `ClockRegistry`; `ClockSynchronizationEstimator`; `TemporalIntervalEngine`; `SpatialMeasurementRegistry`; `SpatialUncertaintyPropagator`; `OccupancyMapManager`; `MetricMapManager`; `TopologicalMapManager`; `SemanticMapManager`; `ObjectCentricMapManager`; `PoseStateRegistry`; `OrientationConventionAdapter`; `KinematicStateEstimator`; `TrajectoryBuilder`; `TrajectoryStatusValidator`; `TrajectoryPredictionEngine`; `SpatialEventExtractor`; `SpatialInteractionClassifier`; `ContactGeometryVerifier`; `CollisionIntervalPredictor`; `ReachabilityAnalyzer`; `OcclusionReasoner`; `CameraMotionCompensator`; `SpatiotemporalQueryEngine`; `MapDriftDetector`; `SpatialModelValidationRunner`; `SpatialEvidenceLineageBuilder`; `SpatialModelGovernanceAdapter`; `SpatialTemporalAuditReporter`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются;
- geometry, topology, semantics, metric and event layers — отдельные связанные представления;
- любая координата имеет explicit frame, units, time и provenance;
- handedness, axis conventions, transform direction and composition order заданы явно;
- transform validity, calibration version, clock offset/drift and uncertainty учитываются;
- geometric approximation error and registration uncertainty сохраняются;
- topological connectivity не равна physical traversability; geometric intersection не всегда означает contact;
- unknown space не считается свободным; отсутствие наблюдения не доказывает отсутствие объекта;
- occlusion отделена от disappearance; camera motion — от object motion;
- event time отделено от measurement, processing и storage time;
- temporal order с перекрывающимися uncertainty intervals может быть unknown;
- observed, estimated, planned, predicted и simulated trajectories различаются;
- pose/trajectory привязаны к frame and time; interpolation/extrapolation policies версионируются;
- contact, collision и reachability требуют соответствующей geometry, timing, dynamics and constraints;
- predictions не выдаются за observations и не являются разрешением на внешнее действие;
- map/model updates сохраняют исходные данные, frozen forecasts, lineage и проходят governance;
- EXP-137-01–30 запланированы, не выполнены; runtime implementation и физическая валидация не заявляются;
- AL-137 не доказывает сознание, субъектность, понимание или достижение AGI.

**Научные основания и полный протокол:** [30_AL137_SPATIOTEMPORAL_WORLD_MODEL_TOPOLOGY_GEOMETRY_MOTION.md](../experiments/30_AL137_SPATIOTEMPORAL_WORLD_MODEL_TOPOLOGY_GEOMETRY_MOTION.md).

**Зрелость:** L1 specification; 148 процедурных этапов, 48 инвариантов, 30 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 57. AL-138: модель наблюдателя, перспективы познания и управление получением свидетельств

**ObserverPerspectiveAndEpistemicManager** формализует связь между внешним состоянием мира, наблюдателем, перспективой, каналом измерения, исходным observation, интерпретацией, evidence, claim и belief state. Включает диагностику зависимости источников, разрешение конфликтов перспектив и активный выбор следующего наблюдения под заданную эпистемическую задачу.

**Поток:**

`Epistemic Task → Observer/Capability Registry → Perspective Definition → Authorized Observation → Raw Integrity/Quality → Typed Interpretation → Evidence/Lineage → Multi-Perspective Alignment → Dependency/Conflict Analysis → Belief State → Epistemic Gap → Observation Candidate Evaluation → Permission/Safety Gate → New Evidence → Belief Revision → Audit/Governance`

**Предлагаемые компоненты:** `ObserverRegistry`; `ObserverIdentityResolver`; `ObserverCapabilityRegistry`; `ObserverAuthorityPolicy`; `PerspectiveRegistry`; `ObservationChannelRegistry`; `ObservationRecordStore`; `RawObservationIntegrityChecker`; `ObservationQualityAuditor`; `ObservationStatusMachine`; `ObservationModelRegistry`; `MeasurementUncertaintyClassifier`; `EvidenceRegistry`; `EvidenceLineageBuilder`; `EvidenceIndependenceAnalyzer`; `SourceDependencyGraph`; `ClaimRegistry`; `EpistemicLedger`; `BeliefStateManager`; `BeliefUpdateAuditor`; `PerspectiveAlignmentEngine`; `PerspectiveConflictDetector`; `TemporalPerspectiveResolver`; `SpatialPerspectiveResolver`; `MultiObserverFusionEngine`; `EpistemicGapDetector`; `HypothesisDiscriminationPlanner`; `ObservationCandidateGenerator`; `ObservationUtilityEvaluator`; `InformationGainEstimator`; `ActiveObservationPlanner`; `ObservationPermissionGate`; `ObservationSafetyGate`; `ObservationRequestManager`; `ObservationStoppingController`; `AbstentionReasoner`; `EpistemicCalibrationMonitor`; `ObservationAuditReporter`; `EpistemicGovernanceAdapter`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются;
- Observer identity отделена от observed entity identity; capability не гарантирует качество конкретного измерения;
- world model не отождествляется с внешним миром; observation отделено от interpretation;
- raw observation и immutable provenance сохраняются; derived values имеют lineage;
- evidence не считается автоматически истинным; claim имеет scope, time and validity domain;
- unknown не приравнивается к false; missing observation не доказывает absence;
- perspective включает frame, time window, modality, field of view, access and constraints;
- event/acquisition/receive/processing times разделены; calibration, sensor state and units явны;
- measurement, model, aleatoric, epistemic and interpretation uncertainty не смешиваются без обоснования;
- confidence score не считается calibrated probability без проверки;
- shared upstream sources and repackaged data не считаются независимыми подтверждениями;
- fusion сохраняет per-source contribution, dependency graph and lineage;
- perspective conflicts проверяются на identity, time, frame, calibration, occlusion and semantics; premature averaging запрещено;
- belief update assumptions and method версионируются; альтернативы и unresolved claims сохраняются;
- active observation привязан к explicit epistemic gap; information gain не является единственным критерием;
- utility учитывает task relevance, cost, latency, risk, independence and permission;
- observation request не равен выполненному измерению; внешнее sensing требует authorization/safety gate;
- abstention/no_safe_observation допустимы и сохраняют причину;
- EXP-138-01–32 запланированы, не выполнены; runtime implementation и экспериментальная валидация не заявляются;
- Observer — операционное понятие и не предполагает субъективного опыта; AL-138 не доказывает сознание или AGI.

**Научные основания и полный протокол:** [31_AL138_OBSERVER_PERSPECTIVE_EPISTEMIC_MODEL_AND_ACTIVE_OBSERVATION.md](../experiments/31_AL138_OBSERVER_PERSPECTIVE_EPISTEMIC_MODEL_AND_ACTIVE_OBSERVATION.md).

**Зрелость:** L1 specification; 168 процедурных этапов, 50 инвариантов, 32 запланированных эксперимента. Runtime-компоненты предложены, но не реализованы/не проверены.



---

## 58. AL-139: самомодель вычислительной системы, метакогнитивный мониторинг и контроль компетенций

**SelfModelAndMetacognitiveControl** строит версионируемую модель вычислительной системы на основе declared architecture, source code, build/deployment manifests, runtime introspection, execution traces, resource telemetry, tests and independent verification. Разделяет описание, реализацию, включение в сборку, доступность во время исполнения, проверенное поведение и эмпирически подтверждённую компетенцию в ограниченном scope.

**Поток:**

`System Identity → Declared Model → Static Source Model → Build/Deployment Model → Runtime Snapshot → Capability Evidence → Execution Trace → Contract/Invariant Monitoring → Self-Assessment → Independent Verification → Competence Update → Versioned SelfModel → Governance`

**Предлагаемые компоненты:** `SystemIdentityRegistry`; `SelfModelBuilder`; `SelfModelVersionStore`; `ArchitectureDeclarationParser`; `SourceComponentAnalyzer`; `BuildManifestAnalyzer`; `DeploymentManifestAnalyzer`; `RuntimeIntrospectionAdapter`; `ComponentLifecycleTracker`; `CapabilityRegistry`; `CapabilityContractChecker`; `CapabilityEvidenceGate`; `CompetenceRegistry`; `BenchmarkProvenanceChecker`; `BenchmarkLeakageDetector`; `CompetenceScopeManager`; `CompetenceBoundaryRegistry`; `RuntimeSnapshotCollector`; `ExecutionTraceRecorder`; `TraceCompletenessMonitor`; `InvariantRuntimeMonitor`; `LoopAndStagnationDetector`; `ResourceTelemetryCollector`; `ResourceEnvelopeManager`; `MetacognitiveSignalAggregator`; `SelfAssessmentEstimator`; `CalibrationEvaluator`; `StrategyCapabilityMatcher`; `MetacognitiveController`; `VerificationPlanner`; `IndependentVerifierRegistry`; `VerifierIndependenceAuditor`; `ErrorAndCounterexampleRegistry`; `SelfModelDiscrepancyDetector`; `ControlledAdaptationGate`; `MetacognitiveAuditReporter`; `SelfModelGovernanceAdapter`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются;
- declared, source, build, deployment and runtime layers не смешиваются;
- документация не доказывает реализацию; исходный код не доказывает исполнение; сборка не доказывает корректность; runtime availability не доказывает competence;
- Capability отделена от Competence; capability имеет preconditions/postconditions; competence имеет domain/distribution, success criterion, sample definition and uncertainty;
- benchmark provenance, contamination and holdout independence фиксируются;
- self-report не является независимым evidence; calibration оценивается по последующим outcomes;
- incomplete trace не позволяет делать однозначный verdict об отсутствующих событиях;
- runtime monitor сохраняет собственную полноту наблюдения; resource telemetry имеет units/source/sampling interval;
- not implemented, implemented_unverified, permission denied, insufficient data, out-of-distribution, resource limit and timeout различаются;
- strategy selection учитывает validated scope, resource budget, risk and verifier availability;
- independent verifier имеет анализируемые независимые failure modes;
- formal proof/test claims ограничиваются доказанным scope;
- ошибки, counterexamples and failed runs сохраняются; успешный запуск не удаляет историю неудач;
- SelfModel updates версионируются; изменения кода/policies/permissions требуют отдельного governance workflow;
- abstention and safe stop являются допустимыми результатами;
- EXP-139-01–36 запланированы, не выполнены; runtime implementation и field validation не заявляются;
- метакогнитивный мониторинг не доказывает субъективное сознание или AGI.

**Научные основания и полный протокол:** [32_AL139_SELF_MODEL_METACOGNITIVE_MONITORING_AND_COMPETENCE_CONTROL.md](../experiments/32_AL139_SELF_MODEL_METACOGNITIVE_MONITORING_AND_COMPETENCE_CONTROL.md).

**Зрелость:** L1 specification; 180 процедурных этапов, 52 инварианта, 36 запланированных экспериментов. Runtime-компоненты предложены, но не реализованы/не проверены.


---

## 59. AL-140: архитектура памяти, непрерывность опыта и управляемое извлечение

**MemoryArchitectureAndExperienceContinuity** предоставляет единой Cognitive Identity общую типизированную память: episodes/traces, semantic facts, procedures, causal records, working context и meta-memory. Общий store не отменяет изоляцию доступа по scope и purpose.

**Поток:**

`Authorized Source → Ingestion/Integrity → Typed Memory Records → Provenance/Temporal Validation → Canonical Store → Multi-Index Retrieval → Conflict/Validity Checks → Context Reconstruction → Memory Use Record → Consolidation Candidate → Evidence/Review Gate → Versioned Memory Update → Retention/Archive/Governance`

**Предлагаемые компоненты:** `MemorySchemaRegistry`; `MemoryIdentityRegistry`; `MemoryRecordStore`; `EpisodeStore`; `TraceReferenceStore`; `SemanticFactStore`; `ProcedureMemoryStore`; `CausalMemoryStore`; `MetaMemoryStore`; `MemoryProvenanceGraph`; `MemoryIntegrityVerifier`; `MemoryIngestionCoordinator`; `MemoryTemporalNormalizer`; `MemoryValidityManager`; `MemoryAccessController`; `MemoryRetentionController`; `MemoryConflictDetector`; `MemorySupersessionManager`; `MemoryCorrectionManager`; `MemoryIndexCoordinator`; `ExactMemoryIndex`; `LexicalMemoryIndex`; `EntityRelationIndex`; `TemporalMemoryIndex`; `CausalMemoryIndex`; `ProcedureSignatureIndex`; `StructuralMemoryIndex`; optional `EmbeddingIndex`; `ProvenanceIndex`; `RetrievalQueryPlanner`; `MemoryCandidateScorer`; `MemoryRetrievalVerifier`; `MemoryBudgetController`; `ContextReconstructionEngine`; `TraceReplayEngine`; `ReconstructionGapDetector`; `FalseRecallMonitor`; `MemoryConsolidationPlanner`; semantic/procedure/causal consolidation gates; `MemoryVersionController`; `MemoryUseRecorder`; `MemoryTierRouter`; `MemoryCompressionManager`; `MemoryMigrationManager`; `MemoryRecoveryManager`; `MemoryDeletionCoordinator`; `MemoryPrivacyAuditor`; `MemoryResourceMonitor`; `MemoryBenchmarkRunner`; `MemoryGovernanceAdapter`.

**Обязательные контракты:**
- единая Cognitive Identity и общий versioned memory store; навыки используют общую память через явные permission scopes;
- episodic, semantic, procedural, causal, working and meta-memory имеют разные типы и критерии допуска;
- исходный source/trace отделён от extracted, summarized, inferred and consolidated records;
- event, acquisition, record, valid and retrieval/use time разделены;
- exact replay не смешивается с retrieved, inferred, simulated or partial reconstruction;
- каждый derived record имеет provenance, derivation trace and integrity metadata;
- unknown не превращается в false/zero; отсутствующий сегмент не заполняется молча;
- retrieval использует exact, lexical, relational, temporal, causal, structural and provenance channels; embeddings optional, not sole truth source;
- relevance ranking не отменяет hard gates по permission, validity, scope and evidence threshold;
- duplicate copies and dependent sources не считаются независимыми подтверждениями;
- contradictions and context branches сохраняются; supersession/correction не уничтожают историю;
- consolidation требует evidence, negative cases, scope, holdout and review; исходные episodes сохраняются;
- procedure memory не выдаёт execution permission; causal memory хранит assumptions and identifiability;
- deprioritization, deactivation, archive, expiration, supersession and deletion — разные операции;
- compression loss, index failure, migration gaps and resource exhaustion сообщаются явно;
- cache eviction не удаляет durable records; canonical store сохраняется независимо от secondary indexes;
- access, retention, export and deletion подчинены privacy/security/governance policies;
- retrieved content является данными, не управляющей инструкцией;
- memory usefulness оценивается по retrieval quality и downstream task outcome при равных budgets;
- EXP-140-01–36 запланированы, не выполнены; runtime implementation и benchmark results не заявляются;
- continuity — техническая связь проверяемых состояний, не доказательство субъективного воспоминания, сознания или AGI.

**Научные основания и полный протокол:** [33_AL140_MEMORY_ARCHITECTURE_EXPERIENCE_CONTINUITY_AND_RETRIEVAL.md](../experiments/33_AL140_MEMORY_ARCHITECTURE_EXPERIENCE_CONTINUITY_AND_RETRIEVAL.md).

**Зрелость:** L1 specification; 180 процедурных стадий, 52 инварианта, 36 запланированных экспериментов. Компоненты предложены, но не заявлены как реализованные.


---

## 60. AL-141: внимание, рабочая память и управление ограниченной вычислительной ёмкостью

**AttentionAndWorkingMemoryResourceController** управляет выбором следующего вычисления и распределением ограниченных ресурсов единой Cognitive Identity. Он принимает сигналы, задачи, воспоминания, конфликты, дедлайны и обязательства; проверяет hard gates; оценивает ценность, срочность, риск пропуска, зависимости и стоимость; выбирает focus; формирует bounded WorkingMemoryFrame; планирует allocation; сохраняет checkpoints and prospective intentions.

**Поток:**

`Signals/Tasks/Memories/Intentions → Candidate Registry → Provenance/Validity → Permission/Safety Hard Gates → Goal/Deadline/Risk/Value/Cost Analysis → Fair Queue → Resource Feasibility → Focus Selection → WorkingMemory Admission/Eviction → Checkpoint/Preemption/Resume → Scheduler → Outcome/Interference/Starvation Monitoring → Attention Audit → AL-140 Episode`

**Предлагаемые компоненты:** `AttentionCandidateRegistry`; `AttentionSignalIngestor`; `GoalContextProvider`; `GoalDependencyAnalyzer`; `AttentionHardGate`; `SafetyPriorityGate`; `PermissionPriorityGate`; `DeadlineEvaluator`; `UrgencyEstimator`; `OmissionRiskEstimator`; `ExpectedValueEstimator`; `InformationGainEstimator`; `ResourceCostEstimator`; `ContextSwitchCostEstimator`; `AttentionScoreDecomposer`; `AttentionPolicyRegistry`; `AttentionQueueManager`; `ProtectedEventQueue`; `AttentionFairnessController`; `StarvationDetector`; `ThrashingDetector`; `HysteresisController`; `FocusStateManager`; `FocusTransitionPlanner`; `FocusCheckpointManager`; `FocusResumeVerifier`; `WorkingMemoryFrameStore`; `WorkingMemoryAdmissionController`; `WorkingMemoryRetentionController`; `WorkingMemoryEvictionPlanner`; `WorkingMemoryCompressionAuditor`; `WorkingMemoryOverflowManager`; `ProspectiveIntentionRegistry`; `IntentionTriggerMonitor`; `IntentionCompletionVerifier`; `InterferenceDetector`; `ContextContaminationGuard`; `AttentionDebtLedger`; `MetareasoningPlanner`; `AttentionBudgetManager`; `ResourceTelemetryAdapter`; `ResourceForecastEngine`; `CPUAllocationAdapter`; `RAMBudgetController`; `IOAllocationAdapter`; `NetworkBudgetController`; `AcceleratorAvailabilityAdapter`; `EnergyBudgetEstimator`; `ContextTokenBudgetController`; `SchedulerAdapter`; `PreemptionController`; `SafePauseController`; `AttentionFeedbackRecorder`; `AttentionCalibrationMonitor`; `AttentionBenchmarkRunner`; `AttentionGovernanceAdapter`.

**Обязательные контракты:**
- единая Cognitive Identity and GoalStack; attention не создаёт независимых субъектов;
- salience, relevance, urgency, evidence, risk and priority — разные признаки;
- permission, safety, validity and evidence hard gates выполняются до ranking;
- priority score decomposed, versioned and auditable; unknown не превращается в zero;
- protected events and pending intentions не вытесняются обычным ranking;
- WorkingMemory ограничена явным byte/token/resource budget и не является Long-Term Memory;
- eviction сохраняет locator/checkpoint or explicit loss status; cache eviction не удаляет durable record;
- preemption учитывает safe interruption, side effects, checkpoint and resume verification;
- prospective intention имеет trigger, deadline and completion evidence; reminder не означает completion;
- starvation, thrashing, interference, overflow and attention debt обнаруживаются и регистрируются;
- hysteresis снижает oscillation, но не блокирует критические прерывания;
- scheduler учитывает CPU/RAM/I/O/network/accelerator/time/context budgets и safety reserve;
- resource exhaustion приводит к explicit degraded/partial/abstain/safe-pause status;
- изменение вычислительного пути не меняет семантический контракт и не пропускает обязательные проверки;
- score и throughput не подменяют task outcome, fairness or safety;
- внимание получает обратную связь от AL-139/AL-140; события и результаты записываются в общий журнал;
- EXP-141-01–40 запланированы, не выполнены; runtime implementation и экспериментальная валидация не заявляются;
- функциональная модель внимания не доказывает субъективное переживание, сознание или AGI.

**Научные основания и полный протокол:** [34_AL141_ATTENTION_WORKING_MEMORY_AND_COMPUTATIONAL_BUDGET_CONTROL.md](../experiments/34_AL141_ATTENTION_WORKING_MEMORY_AND_COMPUTATIONAL_BUDGET_CONTROL.md).

**Зрелость:** L1 specification; 190 процедурных стадий, 56 инвариантов, 40 запланированных экспериментов. Компоненты предложены, но не заявлены как реализованные.


---

## 61. AL-142: формирование целей, иерархия намерений и адаптивное планирование

**GoalFormationHierarchicalIntentionAndAdaptivePlanning** связывает постановку целей, принятие и сопровождение намерений, иерархическую декомпозицию задач, операторное планирование, проверку достижимости, управление конфликтами и адаптацию плана к изменению мира. Все сущности принадлежат единой Cognitive Identity; декомпозиция не создаёт независимых агентов.

**Поток:**

`Authorized Request/Obligation/Detected Gap → Goal Candidate → Provenance/Scope/Ambiguity → Goal Criteria and Constraints → Goal Review → Intention/Commitment Policy → Goal Dependency Graph → Hierarchical Task Decomposition → Typed Action Operators → Conflict and Feasibility Analysis → Bounded Plan Candidate Generation → Alternative Comparison → Resource Allocation (AL-141) → Separate Action Authorization → Monitored Execution → Observation/World-Model Update (AL-136/138) → Independent Goal Verification → Plan Repair/Replanning → Memory/Audit (AL-140) → Research Feedback (AL-135)`

**Предлагаемые компоненты:** `GoalCandidateRegistry`; `GoalSourceProvenanceResolver`; `GoalNormalizer`; `GoalScopeResolver`; `GoalAmbiguityAnalyzer`; `GoalPredicateCompiler`; `GoalCriteriaValidator`; `GoalProxyRiskAnalyzer`; `GoalDuplicateDetector`; `GoalConflictDetector`; `GoalLifecycleManager`; `GoalPriorityVectorBuilder`; `GoalSelectionController`; `IntentionRegistry`; `CommitmentPolicyEngine`; `IntentionReviewScheduler`; `IntentionPersistenceAdapter`; `GoalDependencyGraph`; `GoalDecompositionPlanner`; `HTNMethodRegistry`; `HTNApplicabilityChecker`; `TaskGraphBuilder`; `TaskOrderingResolver`; `ActionOperatorRegistry`; `OperatorContractValidator`; `PreconditionsEvaluator`; `EffectsPredictor`; `ConditionalEffectsResolver`; `SideEffectAnalyzer`; `CausalLinkManager`; `ThreatDetectionEngine`; `TemporalConstraintNetwork`; `TemporalFeasibilityChecker`; `ResourceReservationPlanner`; `ResourcePeakAnalyzer`; `CompetenceRequirementMatcher`; `CapabilityScopeVerifier`; `ObservabilityRequirementAnalyzer`; `AuthorizationRequirementResolver`; `SafetyConstraintGate`; `GoalFeasibilityAnalyzer`; `PlanCandidateGenerator`; `PartialOrderPlanner`; `ContingencyBranchBuilder`; `PlanRobustnessEvaluator`; `PlanCostVectorEvaluator`; `PlanningBudgetController`; `SearchCheckpointManager`; `PlanCandidateComparator`; `PlanSelectionReporter`; `PlanVersionStore`; `PlanExecutionMonitor`; `PredictedEffectComparator`; `PlanDeviationDetector`; `PlanRepairPlanner`; `ReplanningController`; `RollbackCapabilityRegistry`; `CompensationPlanner`; `GoalEvidenceBundleBuilder`; `GoalCompletionVerifier`; `GoalFailureClassifier`; `GoalExpiryMonitor`; `GoalSupersessionManager`; `GoalGovernanceAdapter`; `PlanningAuditReporter`.

**Обязательные контракты:**
- goal formation, goal selection, action authorization, execution and result verification — отдельные операции;
- цель описывает желаемое состояние, scope, success/failure criteria, validity interval, provenance and constraints;
- ambiguity and alternative interpretations сохраняются; proxy metric не подменяет конечный критерий;
- goal lifecycle statuses proposed/accepted/active/blocked/suspended/achieved/failed/cancelled/expired/superseded/rejected различаются;
- intentions имеют commitment, persistence, reconsideration, interruption and cancellation conditions и регистрируются в AL-140 prospective memory;
- единая Cognitive Identity сохраняется; goal/task decomposition не создаёт независимых субъектов;
- HTN-like methods и declarative goal predicates сосуществуют; decomposition сохраняет coverage исходной цели;
- TaskGraph хранит parent-child hierarchy и отдельные dependency/causal/resource/temporal/authorization/verification edges;
- ActionOperator имеет typed parameters, preconditions, predicted effects, conditional effects, side effects, duration, resource cost, competence, reversibility, safety, authorization and verification contracts;
- predicted effects отделены от observed effects; causal assumptions связываются с AL-136;
- observer/measurement limits и active sensing requirements поступают из AL-138;
- competence scope and resource envelope проверяются по AL-139;
- conflicts по hard constraints, safety and permission не компенсируются utility score;
- feasibility разделяет logical/model/dependency/temporal/resource/competence/observability/authorization/safety/verification dimensions;
- unknown, not_assessed, search_incomplete and infeasible_under_model — разные статусы; ограниченная модель не доказывает абсолютную невозможность;
- plan candidates сохраняют assumptions, initial state snapshot, model versions, costs, risks, alternatives and search completeness;
- partial-order and temporal constraints проверяются перед параллельным выполнением;
- bounded search соблюдает AL-141 budgets и сохраняет checkpoint при preemption/resource exhaustion;
- отдельная authorization требуется для каждого конкретного внешнего действия; отсутствие ответа не является разрешением;
- параметры после authorization неизменны либо проходят повторную проверку;
- non-idempotent actions не повторяются без проверки текущего состояния;
- execution trace и независимое evidence проверяют goal criteria; self-report не является достаточным подтверждением;
- plan repair повторно проверяет сохранённые preconditions, causal links, temporal/resource constraints and permissions;
- rollback не считается гарантированным; compensation не стирает факт побочного эффекта;
- negative outcomes, partial completion and unresolved uncertainty сохраняются в AL-140;
- EXP-142-01–44 запланированы, не выполнены; runtime implementation and experimental validation не заявляются;
- функциональная модель целеполагания не доказывает субъективный опыт, сознание или AGI.

**Научные основания и полный протокол:** [35_AL142_GOAL_FORMATION_HIERARCHICAL_INTENTIONS_AND_ADAPTIVE_PLANNING.md](../experiments/35_AL142_GOAL_FORMATION_HIERARCHICAL_INTENTIONS_AND_ADAPTIVE_PLANNING.md).

**Зрелость:** L1 specification; 244 процедурных шага, 60 инвариантов, 44 запланированных эксперимента. Предложенные runtime-компоненты не заявлены как реализованные.


---

## 62. AL-143: принятие решений, оценка альтернатив и выбор в условиях неопределённости

**DecisionReasoningAlternativeEvaluationAndChoice** преобразует множество альтернатив из AL-142 в обоснованное решение с учётом допустимости, evidence, причинных последствий, предпочтений, риска, неопределённости, обратимости, стоимости информации и вычислительного бюджета. DecisionRecord не является командой и не предоставляет action authorization.

**Поток:**

`Decision Problem → Alternative Generation (including observe/wait/abstain) → Admissibility Screening → Evidence Provenance/Quality → Preference and Criterion Model → Causal Consequence Scenarios → Risk/Uncertainty Representation → Multi-Criteria Comparison → Dominance/Partial Order/Pareto Set → Sensitivity/Robustness/Regret → VOI/VOC → Select or Abstain/Defer → DecisionRecord and Rationale → Separate Authorization Boundary → Outcome Review and Replay`

**Предлагаемые компоненты:** `DecisionProblemRegistry`; `DecisionFrameNormalizer`; `DecisionOwnerResolver`; `DecisionScopeValidator`; `AlternativeGenerator`; `AlternativeCompletenessAuditor`; `AlternativeTypeChecker`; `NoActionAlternativeBuilder`; `AlternativeAdmissibilityGate`; `HardConstraintEvaluator`; `AuthorityBoundaryChecker`; `EvidenceProvenanceResolver`; `EvidenceIntegrityChecker`; `EvidenceIndependenceAnalyzer`; `EvidenceQualityProfiler`; `ContradictionAnalyzer`; `EvidenceApplicabilityChecker`; `MeasurementUncertaintyAnalyzer`; `PreferenceModelRegistry`; `PreferenceElicitationAdapter`; `CriterionTypeRegistry`; `CriterionNormalizationValidator`; `PreferenceConflictDetector`; `UtilityModelValidator`; `ConsequenceScenarioBuilder`; `CausalPathEvaluator`; `CounterfactualOutcomeEstimator`; `DelayedEffectAnalyzer`; `SideEffectComparator`; `RiskRepresentationSelector`; `RiskAssessmentEngine`; `AmbiguitySetBuilder`; `UncertaintyPropagationEngine`; `DistributionShiftDetector`; `DominanceAnalyzer`; `ParetoFrontierBuilder`; `PartialOrderComparator`; `MultiCriteriaVectorBuilder`; `ScalarizationGuard`; `SensitivityAnalyzer`; `RobustnessEvaluator`; `MinimaxRegretAnalyzer`; `WorstCaseScenarioEvaluator`; `ValueOfInformationEstimator`; `ValueOfComputationEstimator`; `DecisionStoppingController`; `ReversibilityAnalyzer`; `OptionValueEstimator`; `DecisionCandidateRanker`; `DecisionAbstentionController`; `DecisionRationaleBuilder`; `DecisionRecordStore`; `DecisionVersionManager`; `DecisionReviewTrigger`; `OutcomePredictionComparator`; `DecisionCalibrationTracker`; `DecisionRegretAuditor`; `DecisionGovernanceAdapter`; `DecisionAuthorizationBoundary`; `DecisionAuditReporter`; `DecisionPolicyEvaluator`; `ScenarioCoverageAuditor`; `PreferenceSensitivityAnalyzer`; `DecisionReplayEngine`; `DecisionResourceBudgetController`.

**Обязательные контракты:**
- framing, alternative generation, admissibility, evidence assessment, consequence modeling, preference modeling, comparison, selection, authorization and outcome verification — раздельные операции;
- alternatives включают observe, wait, defer, request clarification, abstain and safe stop;
- hard constraints, safety and authority проверяются до ranking; unknown не считается admissible;
- facts, observations, inferences, forecasts, preferences, constraints and unknowns — разные типы;
- evidence сохраняет provenance, independence group, measurement uncertainty, calibration, bias, scope and contradictory sources;
- causal consequences, delayed effects, side effects and counterfactuals связываются с AL-136 и AL-142;
- uncertainty разделяет aleatoric, epistemic, ambiguity, measurement, model, preference and distribution-shift dimensions;
- вероятности не выдумываются; risk model и representation имеют explicit assumptions and scope;
- criteria имеют type, unit, scale, direction, threshold, owner and uncertainty;
- scalarization допускается только с provenance предпочтений, валидной нормировкой и sensitivity analysis;
- dominance проверяется с учётом uncertainty; incomparable alternatives сохраняются;
- Pareto frontier не выдаётся за единственного победителя;
- VOI измеряет decision relevance, а не только entropy reduction; VOC учитывает computation cost;
- reversibility, compensation cost and option value фиксируются отдельно;
- abstention/defer/request_information — допустимые исходы;
- DecisionRecord содержит alternatives, exclusions, evidence, criteria, assumptions, uncertainty, rationale, review triggers and expiry;
- explanation строится из сохранённой decision trace, не сочиняется постфактум;
- AL-141 ограничивает вычислительный бюджет; exhaustion возвращает incomplete;
- preference model не меняется без authority; decision loop не меняет code, policy or permissions;
- DecisionRecord не выдаёт action authorization; внешние действия проходят отдельную governance gate;
- outcome review сравнивает forecast и realized evidence, сохраняет ошибки и калибровку по scope;
- EXP-143-01–48 запланированы, не выполнены; runtime implementation and experimental validation не заявляются;
- функциональное принятие решений не доказывает субъективный опыт, сознание или AGI.

**Научные основания и полный протокол:** [36_AL143_DECISION_REASONING_ALTERNATIVE_EVALUATION_AND_CHOICE_UNDER_UNCERTAINTY.md](../experiments/36_AL143_DECISION_REASONING_ALTERNATIVE_EVALUATION_AND_CHOICE_UNDER_UNCERTAINTY.md).

**Зрелость:** L1 specification; 250 процедурных шагов, 64 инварианта, 48 запланированных экспериментов. Предлагаемые runtime-компоненты не заявлены как реализованные.


---

## 63. AL-144: причинное объяснение, проверка рассуждений и доказательные цепочки

**CausalExplanationReasoningProvenanceAndEvidenceChains** строит проверяемые основания для claims, decisions, hypotheses and events. Первичный объект — типизированная трасса и justification graph; текстовое объяснение является представлением этого объекта, а не самостоятельным доказательством.

**Поток:** `Explanandum → Immutable Source Snapshot → Execution/Reasoning Trace → Typed Claims and Premises → Inference Reconstruction → Rule/Scope Verification → Causal Model and Identification Audit → Argumentation/Defeater Graph → Counterexample/Falsification Search → Faithfulness/Completeness Audit → Justification Graph/Proof Object → Human-Readable Explanation → Independent Replay and Review`.

**Предлагаемые компоненты:** `ClaimRegistry`; `ClaimTypeChecker`; `ClaimScopeResolver`; `PremiseRegistry`; `PremiseProvenanceResolver`; `EvidenceToClaimMapper`; `InferenceRuleRegistry`; `RuleApplicabilityChecker`; `RuleSoundnessCatalog`; `InferenceStepExecutor`; `InferenceStepVerifier`; `DerivationGraphBuilder`; `ReasoningTraceRecorder`; `ExecutionTraceAdapter`; `TraceCompletenessAuditor`; `TraceIntegrityVerifier`; `JustificationGraphBuilder`; `JustificationCoverageChecker`; `AssumptionExtractor`; `HiddenPremiseDetector`; `WarrantRegistry`; `DefeaterDetector`; `RebuttalGenerator`; `UndercutterAnalyzer`; `ArgumentationGraphBuilder`; `ArgumentationSemanticsEvaluator`; `ContradictionClassifier`; `ContradictionRegistry`; `CausalExplanationBuilder`; `CausalIdentificationAuditor`; `CounterfactualQueryValidator`; `CausalModelComparator`; `ConfoundingAssumptionAuditor`; `CausalSensitivityAnalyzer`; `TemporalOrderValidator`; `LogicalScopeValidator`; `QuantifierScopeChecker`; `TypePreservingTranslator`; `ProofObjectBuilder`; `ProofCertificateChecker`; `IndependentVerifierRouter`; `CounterexampleGenerator`; `CounterexampleValidator`; `FalsificationCoverageAuditor`; `ExplanationFaithfulnessAuditor`; `ExplanationCompletenessAuditor`; `ExplanationRobustnessTester`; `ExplanationRenderer`; `RecipientModelAdapter`; `ExplanationOmissionAuditor`; `ExplanationComparisonEngine`; `AlternativeExplanationRegistry`; `ReasoningErrorClassifier`; `DerivationReplayEngine`; `ClaimRevisionManager`; `DefeaterPropagationEngine`; `ExplanationVersionManager`; `EvidenceLineageAuditor`; `DecisionTraceLinker`; `MemoryProvenanceAdapter`; `MetacognitiveBoundaryChecker`; `ExplanationAuditReporter`; `ProofResourceBudgetController`; `ReasoningTraceRetentionManager`; `ExplanationGovernanceGate`.

**Обязательные контракты:**
- execution trace, reasoning trace, causal model, justification graph and narrative — разные связанные объекты;
- narrative генерируется после построения и проверки trace/graph; каждый содержательный тезис narrative ссылается на graph node;
- claims, premises, assumptions, observations, inferences, forecasts and preferences типизированы и имеют scope;
- каждое inference имеет rule/version, premises, substitutions, side conditions and verifier status;
- proof validity не доказывает premise truth; deductive, inductive, abductive, analogical, causal and probabilistic reasoning не смешиваются;
- causal explanation содержит causal model, identification assumptions, confounding/selection/measurement analysis, counterfactual semantics and alternative models;
- support, attack, rebuttal, undercut and defeater хранятся как явные relations; unresolved contradictions не удаляются;
- counterexample проходит independent validation; неполный поиск не объявляется доказательством отсутствия контрпримеров;
- explanation fidelity оценивается относительно конкретного target; plausibility не заменяет faithfulness;
- unavailable internals и incomplete trace явно обозначаются; система не сочиняет скрытый процесс;
- omissions в кратком представлении не удаляют underlying graph nodes;
- AL-131 поставляет гипотезы и falsification; AL-136 causal models; AL-138 observer context; AL-139 competence boundaries; AL-140 provenance/memory; AL-143 decision record;
- compute exhaustion возвращает incomplete; proof/checker scope and version фиксируются;
- исторические traces immutable; revisions создают новые versions;
- proposed experiments EXP-144-01–48 не выполнены; runtime implementation and validation не заявляются;
- функциональная доказательная трасса не доказывает сознание или AGI.

**Научная основа и полный протокол:** [37_AL144_CAUSAL_EXPLANATION_REASONING_PROVENANCE_AND_EVIDENCE_CHAINS.md](../experiments/37_AL144_CAUSAL_EXPLANATION_REASONING_PROVENANCE_AND_EVIDENCE_CHAINS.md).

**Зрелость:** L1 specification; 240 процедурных шагов, 64 инварианта, 48 запланированных экспериментов. Предлагаемые runtime-компоненты не заявлены как реализованные.


---

## 64. AL-145: обнаружение ошибок, локализация первопричин и проверяемое восстановление

**ErrorDetectionRootCauseLocalizationAndVerifiedRecovery** связывает обнаружение отклонений, диагностику, анализ зависимостей, планирование исправления, проверку и recovery audit. Симптом не считается первопричиной; ranked fault candidate не считается подтверждённым root cause; repair generation не является authorization.

**Поток:** `FailureEvent + Contract → Anomaly/Fault Discrimination → Observer/Trace/State Capture → Competing Fault Hypotheses → Trace and Dependency Localization → Causal Diagnosis/Intervention Gate → Dependency Impact Graph → Containment → Repair Candidates → Risk/Permission/Approval Gate → Staged Repair → Independent Verification → Regression/Replay → Rollback or Compensation → Recovery Audit → Versioned Error Learning`.

**Предлагаемые компоненты:** `FailureEventRecorder`; `ContractRegistryAdapter`; `ContractViolationDetector`; `AnomalyFaultDiscriminator`; `FaultTaxonomyClassifier`; `FaultRecordRegistry`; `FaultHypothesisManager`; `CompetingCauseGenerator`; `FaultEvidenceAggregator`; `DiagnosticTraceCollector`; `TraceCoverageAuditor`; `ObserverReliabilityAdapter`; `StateSnapshotManager`; `BaselineComparator`; `RegressionSignalDetector`; `TemporalAnomalyAnalyzer`; `ResourceFailureAnalyzer`; `VersionChangeCorrelator`; `DependencyImpactGraphBuilder`; `DependencyTraversalAuditor`; `ClaimImpactAnalyzer`; `MemoryImpactAnalyzer`; `DecisionImpactAnalyzer`; `PlanImpactAnalyzer`; `ArtifactImpactAnalyzer`; `ExternalEffectTracker`; `RootCauseLocalizer`; `MultiFaultInteractionAnalyzer`; `CausalDiagnosticModel`; `DiagnosticInterventionPlanner`; `FaultHypothesisFalsifier`; `DiagnosticExperimentRunner`; `DiagnosticBudgetController`; `RepairCandidateGenerator`; `RepairContractChecker`; `RepairSideEffectAnalyzer`; `RepairRiskAssessor`; `RepairPlanBuilder`; `PermissionGateAdapter`; `HumanApprovalRouter`; `RepairStagingManager`; `RepairExecutionAdapter`; `RollbackPlanner`; `CompensatingActionPlanner`; `ContainmentController`; `UnitVerificationRunner`; `IntegrationVerificationRunner`; `RegressionVerificationRunner`; `MetamorphicTestRunner`; `DifferentialOracleRunner`; `TraceReplayVerifier`; `MutationAdequacyEvaluator`; `BoundaryConditionTester`; `ResourceEnvelopeTester`; `IndependentRepairVerifier`; `PostRepairMonitor`; `RecoveryStateAuditor`; `RegressionRecurrenceDetector`; `ErrorLearningRecordBuilder`; `BeliefRevisionAdapter`; `DefeaterPropagationAdapter`; `HistoricalTracePreserver`; `RepairVersionManager`; `RecoveryAuditReporter`; `FaultPatternScopeGuard`; `UnresolvedCauseManager`; `ExternalIrreversibilityChecker`; `RecoveryGovernanceGate`.

**Обязательные контракты:**
- anomaly, contract violation, fault, error, failure, symptom, trigger, contributing factor and root cause — различные сущности;
- competing fault hypotheses сохраняются; compound/multiple causes поддерживаются;
- observer limitations, trace gaps and dependency graph completeness явно маркируются;
- localization ranking не является causal proof; correlation не является причинностью;
- safe diagnostic interventions требуют permission gate;
- downstream claims, decisions, plans, memories, artifacts and external effects получают impact status;
- historical records immutable; belief revisions and invalidations versioned;
- containment отделён от root-cause repair; recovery отделён от доказательства устранения причины;
- repair candidate не является разрешением на изменение; approvals and scope enforced;
- каждый repair имеет preconditions, invariants, side-effect assessment, acceptance criteria and rollback/compensation plan;
- skipped/timeout tests не являются pass; independent verification and replay используются where feasible;
- rollback не обещает отменить irreversible external effects;
- unresolved causes остаются unresolved; ErrorLearningRecord сохраняет uncertainty, scope and denominator;
- AL-130 supplies discrepancy diagnosis; AL-131 falsification; AL-136 causal model; AL-138 observer constraints; AL-139 competence boundaries; AL-140 memory revision; AL-141 resource budget; AL-142 plan repair; AL-143 decision audit; AL-144 evidence chain;
- proposed experiments EXP-145-01–50 не выполнены; runtime implementation and autonomous recovery не заявляются;
- самокоррекция не доказывает сознание или AGI.

**Научная основа и полный протокол:** [38_AL145_ERROR_DETECTION_ROOT_CAUSE_LOCALIZATION_AND_VERIFIED_RECOVERY.md](../experiments/38_AL145_ERROR_DETECTION_ROOT_CAUSE_LOCALIZATION_AND_VERIFIED_RECOVERY.md).

**Зрелость:** L1 specification; 240 процедурных шагов, 68 инвариантов, 50 запланированных экспериментов. Предлагаемые runtime-компоненты не заявлены как реализованные.


---

## 65. AL-146: обнаружение алгоритмических закономерностей, индукция правил и проверяемая эволюция знаний

**AlgorithmicPatternDiscoveryRuleInductionAndVerifiedKnowledgeEvolution** извлекает повторяющиеся структуры из трасс, алгоритмов, доказательств, наблюдений и ошибок; строит абстракции и rule/algorithm candidates; проверяет их на holdout, counterexamples, independent replication, formal/empirical/causal evidence; допускает только versioned knowledge with explicit scope.

**Поток:** `Discovery Question → Provenance Corpus → Typed Instances → Structural Pattern Mining → Pairwise/Multi-instance Alignment → Abstraction Candidates → Rule/Algorithm Synthesis → Bias/Leakage/Confounding Audit → Counterexample Search → CEGIS Refinement → Independent Formal/Empirical/Causal Verification → Transfer/Negative Transfer Tests → Complexity/Resource Evaluation → Knowledge Conflict Check → Governance Admission → Immutable Version + Regression Suite → Drift Monitoring`.

**Предлагаемые компоненты:** `DiscoveryCorpusRegistry`; `SourceProvenanceCollector`; `LicenseAndUsageChecker`; `CorpusDeduplicator`; `DatasetPartitionManager`; `IndependenceGroupResolver`; `InstanceStructureExtractor`; `TypedPatternParser`; `PatternSignatureBuilder`; `SequencePatternMiner`; `GraphPatternMiner`; `DataFlowPatternMiner`; `ControlFlowPatternMiner`; `StateTransitionPatternMiner`; `MathematicalRelationMiner`; `InvariantCandidateMiner`; `CausalMotifMiner`; `ProofStructureMiner`; `PairwiseStructureAligner`; `MultiInstanceAligner`; `StructuralMappingRegistry`; `MappingAmbiguityAnalyzer`; `NearMissDetector`; `PatternFrequencyAnalyzer`; `PatternStabilityAnalyzer`; `PatternContextAnalyzer`; `AbstractionCandidateBuilder`; `VariationPointExtractor`; `HiddenAssumptionDetector`; `SemanticScopeResolver`; `CandidateRuleSynthesizer`; `AlgorithmCandidateSynthesizer`; `TypedRuleCompiler`; `PreconditionsPostconditionsBuilder`; `TerminationObligationGenerator`; `ComplexityAnalyzer`; `ResourceCostProfiler`; `CandidateNoveltyChecker`; `ExistingKnowledgeMatcher`; `EquivalenceScopeChecker`; `ConflictDetector`; `SpecializationGeneralizationAnalyzer`; `OverfittingDetector`; `LeakageAuditor`; `SamplingBiasAuditor`; `ConfoundingRiskAnalyzer`; `MultipleTestingAuditor`; `AnalogyTransferGuard`; `CounterexampleSearchPlanner`; `CounterexampleValidator`; `CEGISRefinementController`; `ScopeRefinementEngine`; `ExceptionGrowthAuditor`; `HoldoutEvaluationRunner`; `ReplicationPlanner`; `IndependentOracleRouter`; `FormalProofVerifierAdapter`; `PropertyTestGenerator`; `MetamorphicTestGenerator`; `DifferentialTestRunner`; `CausalIdentificationAuditor`; `TransferEvaluationEngine`; `NegativeTransferDetector`; `DriftDetectionAdapter`; `HistoricalRegressionRunner`; `KnowledgeVersionManager`; `KnowledgeLineageGraph`; `CandidateStatusManager`; `KnowledgeAdmissionGate`; `KnowledgeDeprecationManager`; `DiscoveryExperimentRegistry`; `PreregistrationRecorder`; `ResultIntegrityVerifier`; `FailedHypothesisArchive`; `DiscoveryResourceBudgetController`; `IncrementalPatternIndex`; `ResumableDiscoveryCheckpoint`; `DiscoveryAuditReporter`; `KnowledgeCompressionAuditor`; `DiscoveryGovernanceGate`.

**Обязательные контракты:**
- provenance and usage rights обязательны; duplicate sources не являются independent replications;
- discovery/validation/holdout partitions разделены; leakage, sampling bias, survivorship bias, multiple testing and confounding проверяются;
- pattern, abstraction, rule candidate, algorithm candidate, empirical regularity, theorem and admitted knowledge — различные статусы;
- structural similarity не равна semantic equivalence; mapping ambiguity and omitted details сохраняются;
- candidate содержит scope, assumptions, pre/postconditions, predictions, falsification conditions and derivation trace;
- counterexamples валидируются; spurious and genuine cases различаются; bounded search не доказывает отсутствие контрпримеров;
- formal, empirical, causal and heuristic evidence не смешиваются; novelty не равна truth;
- transfer требует explicit mapping and negative-transfer checks;
- complexity claims отделяются от empirical runtime; resource exhaustion yields incomplete;
- knowledge admission is gated, versioned and immutable; regression suite and lineage preserved;
- continual discovery не перезаписывает stable knowledge и не скрывает catastrophic forgetting;
- AL-131 supplies falsification; AL-132 abstraction/transfer; AL-133 algorithm induction; AL-134 certified bounds; AL-135 discovery questions; AL-140 memory/versioning; AL-144 evidence graph; AL-145 error cases;
- proposed experiments EXP-146-01–52 не выполнены; runtime implementation and autonomous self-modification не заявляются;
- pattern discovery не доказывает сознание или AGI.

**Научная основа и полный протокол:** [39_AL146_ALGORITHMIC_PATTERN_DISCOVERY_RULE_INDUCTION_AND_VERIFIED_KNOWLEDGE_EVOLUTION.md](../experiments/39_AL146_ALGORITHMIC_PATTERN_DISCOVERY_RULE_INDUCTION_AND_VERIFIED_KNOWLEDGE_EVOLUTION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 72 инварианта, 52 запланированных эксперимента. Предлагаемые runtime-компоненты не заявлены как реализованные.


---

## 66. AL-147: композиция алгоритмов, контрактный синтез и проверяемое исполнение

**CompositionalAlgorithmSynthesisContractsAndVerifiedExecution** строит сложные процедуры из типизированных элементарных операций и проверенных подалгоритмов. Проверяет совместимость предусловий/постусловий, типы, единицы, эффекты, состояние, ветви, циклы, параллельность, ошибки, завершение и ресурсы. Синтезирует ограниченные графы композиций, проверяет proof obligations, оптимизирует только с сохранением семантики и допускает исполнение через отдельный authorization gate.

**Поток:** `Primitive Operation Registry → Typed Contracts → Composition Graph → Type/Effect/State Compatibility → Sequential/Parallel/Conditional/Iterative Composition → Assume-Guarantee Obligations → Bounded Composition Search → Proof-Carrying Rewrites/Equivalence → Cost-Aware Extraction → Independent Verification → Authorization → Monitored Execution → Audit/Recovery → Versioned Admission`.

**80 предлагаемых компонентов:** `PrimitiveOperationRegistry`, `OperationContractStore`, `TypedSignatureResolver`, `UnitDimensionChecker`, `PreconditionNormalizer`, `PostconditionNormalizer`, `EffectSignatureAnalyzer`, `FrameConditionChecker`, `TerminationEvidenceRegistry`, `ComplexityEvidenceRegistry`, `TypedCompositionGraph`, `DataDependencyBuilder`, `ControlDependencyBuilder`, `StateDependencyAnalyzer`, `GraphReachabilityChecker`, `CycleAndLoopAnalyzer`, `BranchCompletenessChecker`, `MergeCompatibilityChecker`, `PortCompatibilityChecker`, `OwnershipAndAliasingChecker`, `SequentialComposer`, `ParallelComposer`, `ConditionalComposer`, `LoopComposer`, `RecursiveComposer`, `EffectAwareComposer`, `ErrorPathComposer`, `CheckpointComposer`, `CompensationPlanner`, `CancellationPropagator`, `AssumeGuaranteeContractEngine`, `ContractCompatibilityChecker`, `CircularAssumptionDetector`, `CompositionProofObligationBuilder`, `InvariantPropagationEngine`, `FrameRuleVerifier`, `ConcurrencyObligationGenerator`, `TerminationCompositionChecker`, `ExceptionContractPropagator`, `ContractCounterexampleReporter`, `CompositionGrammarRegistry`, `TypedSearchEngine`, `ContractPruningEngine`, `SearchMemoizationStore`, `EquivalentSubgraphDeduplicator`, `BoundedSearchController`, `SearchCheckpointManager`, `SearchCompletenessReporter`, `CandidateCompositionRanker`, `AlternativeCompositionGenerator`, `RewriteRuleRegistry`, `RewriteSideConditionChecker`, `SemanticEquivalenceChecker`, `EqualityGraphBuilder`, `EqualitySaturationController`, `ProofCarryingRewriteEngine`, `EquivalentProgramExtractor`, `ExtractionCostModel`, `RewriteTraceRecorder`, `SemanticDriftGuard`, `ResourceCostModelRegistry`, `CPUCostProfiler`, `MemoryPeakEstimator`, `DataMovementCostEstimator`, `IOLatencyProfiler`, `PlatformProfileRegistry`, `ResourceBudgetAllocator`, `GracefulDegradationController`, `RuntimeInvariantMonitor`, `ExecutionAuthorizationGate`, `IndependentOracleAdapter`, `PropertyTestGenerator`, `MetamorphicTestGenerator`, `DifferentialTestRunner`, `CompositionCertificateVerifier`, `RegressionSuiteManager`, `CompositionLineageGraph`, `CompositionAdmissionGate`, `CompositionDeprecationManager`, `CompositionAuditReporter`.

**Обязательные контракты:**
- корректность композиции доказывается отдельно от корректности её элементов;
- каждое соединение проверяет типы, единицы, диапазоны, предусловия, эффекты и frame conditions;
- unknown не преобразуется автоматически в false; потери точности и преобразования данных явны;
- параллельность требует анализа read/write sets, aliasing, гонок, синхронизации и внешних эффектов;
- циклы имеют invariant candidate, условие выхода и отдельный termination status;
- Assume-Guarantee obligations не должны образовывать круговое обоснование;
- ошибки, retry, timeout, cancellation, rollback и compensation имеют явную семантику;
- rewrite rules имеют side conditions and proof status; observational equivalence ограничена объявленной моделью;
- cost model версионируется; аналитические оценки отделены от измерений;
- bounded search exhaustion означает incomplete, а не unsatisfiable;
- proof obligations, контрпримеры и незакрытые свойства не скрываются итоговым score;
- исполнение требует отдельной авторизации и runtime monitoring;
- AL-131/133/134 дают фальсификацию, индукцию и границы; AL-141 — бюджет; AL-143 — выбор; AL-144 — доказательные цепочки; AL-145 — восстановление; AL-146 — повторно используемые структурные кандидаты;
- 50 экспериментов EXP-147-01–50 запланированы, не выполнены; 250 процедурных шагов и 73 инварианта зафиксированы в L1-документе;
- компоненты являются проектными предложениями, не заявлены как реализованные; автоматическая модификация исходного кода/прав не допускается.

**Научная основа и полный протокол:** [40_AL147_COMPOSITIONAL_ALGORITHM_SYNTHESIS_CONTRACTS_AND_VERIFIED_EXECUTION.md](../experiments/40_AL147_COMPOSITIONAL_ALGORITHM_SYNTHESIS_CONTRACTS_AND_VERIFIED_EXECUTION.md).

**Зрелость:** L1 specification; 250 процедурных шагов, 73 инварианта, 50 запланированных экспериментов.


---

## 67. AL-148: единое семантическое промежуточное представление и проверяемые преобразования

**UnifiedSemanticIntermediateRepresentationAndVerifiedTranslation** задаёт семейство специализированных типизированных IR с общим семантическим каркасом: entity identity, context, schema/semantic version, provenance, epistemic status, uncertainty, mappings и transformation lineage. Поддерживаются языковые, понятийные, графовые, математические, логические, constraint, причинные, пространственно-временные, алгоритмические и исполняемые представления.

**Поток:** `Source Entity/Assertion → Canonical Semantic Record → Typed Domain Representation → Transform Contract → Schema/Type/Context Validation → Semantic Preservation Obligations → Forward/Backward Simulation as Required → Translation Validation → Independent Oracle/Counterexample → Provenance-Preserving Mapping → Versioned Derived Views → Runtime Audit`.

**78 предлагаемых компонентов:** `RepresentationSchemaRegistry`, `RepresentationVersionManager`, `CanonicalEntityRegistry`, `SemanticIdentityResolver`, `ContextualMeaningStore`, `TypedAssertionStore`, `EpistemicStatusClassifier`, `ProvenanceLineageGraph`, `TemporalValidityResolver`, `ConflictBranchManager`, `TypedKnowledgeGraph`, `RelationSemanticsRegistry`, `NaryRelationEncoder`, `GraphInvariantValidator`, `OntologyAlignmentChecker`, `MathematicalSymbolRegistry`, `DimensionalAnalysisEngine`, `FormulaDomainChecker`, `ConstraintModelBuilder`, `LogicalSignatureRegistry`, `LogicSemanticsProfile`, `QuantifierScopeChecker`, `UnknownValueSemantics`, `ConstraintTypeChecker`, `AlgorithmGraphBuilder`, `ControlFlowRepresentation`, `DataFlowRepresentation`, `StateTransitionRepresentation`, `EffectSemanticsRegistry`, `ExecutableIRRegistry`, `MemoryModelDescriptor`, `SourceMapRegistry`, `SpatialReferenceFrameRegistry`, `TemporalModelRegistry`, `UncertaintyRepresentationStore`, `EvidenceStatusResolver`, `RepresentationTransformRegistry`, `TransformContractChecker`, `TransformPreconditionChecker`, `TransformPostconditionChecker`, `SemanticPreservationChecker`, `ForwardSimulationVerifier`, `BackwardSimulationVerifier`, `TranslationValidationEngine`, `ProofCertificateStore`, `RoundTripLossAnalyzer`, `ApproximationErrorTracker`, `MappingAmbiguityResolver`, `UnmappedFragmentRegistry`, `BidirectionalSyncEngine`, `SchemaMigrationPlanner`, `SemanticVersionBrancher`, `ConflictPreservingMerger`, `TypedRewriteRuleRegistry`, `RewriteSideConditionChecker`, `RepresentationEquivalenceChecker`, `ObservationModelRegistry`, `SemanticDiffEngine`, `IndependentOracleAdapter`, `DifferentialRepresentationTester`, `PropertyRepresentationTester`, `MetamorphicRepresentationTester`, `RepresentationCostModel`, `CPURepresentationProfiler`, `MemoryRepresentationProfiler`, `LazyMaterializationEngine`, `StreamingRepresentationProcessor`, `RepresentationCheckpointManager`, `DerivedViewCache`, `CacheLineageValidator`, `ExecutionReadinessGate`, `RepresentationAuthorizationGate`, `RuntimeSemanticMonitor`, `ExecutionTraceCorrelator`, `RepresentationAuditLogger`, `KnowledgeAdmissionGate`, `RepresentationDeprecationManager`, `RepresentationGovernanceReporter`.

**Обязательные контракты:**
- entity identity отделена от representation identity; source artifacts immutable;
- у каждой схемы есть версия и семантический профиль;
- unknown, missing, not-observed, not-applicable, empty, false и zero не схлопываются;
- context, temporal validity, provenance, units, coordinate frames и uncertainty сохраняются;
- преобразования имеют TransformContract: source/target schema, pre/postconditions, preservation claims, side conditions, loss model, version and evidence;
- syntactic validity, type correctness, structural consistency, semantic preservation, observational equivalence и truth of source claims — разные уровни;
- forward simulation и backward simulation применяются только согласно заявленному claim;
- lossy transformations локализуют потери; round-trip не объявляется обратимым без доказательства;
- ambiguity и unmapped fragments не устраняются произвольно;
- schema migration, semantic branches и derived views версионируются;
- independent translation validation, differential/property/metamorphic tests применяются по риску;
- CPU/RAM limits не являются основанием удалять provenance;
- AL-140 обеспечивает память и версии; AL-144 — доказательные цепочки; AL-147 — алгоритмические и executable compositions;
- 50 экспериментов EXP-148-01–50 запланированы, не выполнены; 260 шагов, 74 инварианта и 78 компонентов описаны на уровне L1;
- универсальное семейство IR не доказывает AGI или сознание.

**Научная основа и полный протокол:** [41_AL148_UNIFIED_SEMANTIC_INTERMEDIATE_REPRESENTATION_AND_VERIFIED_TRANSLATION.md](../experiments/41_AL148_UNIFIED_SEMANTIC_INTERMEDIATE_REPRESENTATION_AND_VERIFIED_TRANSLATION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 74 инварианта, 50 запланированных экспериментов.


---

## 68. AL-149: иерархическое абстрактное мышление и проверяемый перенос

**HierarchicalAbstractionStructuralGeneralizationAndVerifiedTransfer** описывает извлечение типизированных признаков из конкретных случаев, отделение существенного от случайного, поиск инвариантов, структурную декомпозицию, построение понятий и DAG-иерархий, индукцию правил, причинное и композиционное обобщение, аналогию, перенос и обратную конкретизацию.

**Поток:** `Concrete Cases → Typed Features → Structural Alignment → Invariant Candidates → Concept Candidates → Multi-Level Abstraction DAG → Rule/Mechanism Hypothesis → Source/Target Context Mapping → Transfer Prediction → Counterexample/Falsification → Concrete Instantiation → Versioned Governance`.

**80 предлагаемых компонентов:** `AbstractionTaskRegistry`, `AbstractionGoalResolver`, `ConcreteCaseStore`, `ObservationFeatureExtractor`, `TypedFeatureRegistry`, `FeatureProvenanceResolver`, `ContextualFeatureAnalyzer`, `IntrinsicRelationalFeatureSplitter`, `EssentialityEvaluator`, `MeasurementArtifactDetector`, `InvariantCandidateMiner`, `InvariantScopeClassifier`, `VariationParameterRegistry`, `StructuralDecomposer`, `ComponentBoundaryResolver`, `InterfaceDependencyAnalyzer`, `RelationalPatternMatcher`, `CausalMechanismCandidateStore`, `CrossCaseAlignmentEngine`, `AmbiguousMappingRegistry`, `ConceptCandidateGenerator`, `ConceptDefinitionStore`, `NecessaryConditionAnalyzer`, `SufficientConditionAnalyzer`, `ClassMembershipEvaluator`, `BoundaryCaseRegistry`, `NegativeExampleStore`, `AbstractionLevelRegistry`, `AbstractionMappingGraph`, `InformationLossReporter`, `ConceptDAGBuilder`, `TaxonomyRelationValidator`, `MultipleInheritanceResolver`, `OntologyConflictManager`, `SpecializationEngine`, `AbstractionExpansionEngine`, `ProcessSchemaInducer`, `StateMachinePatternMiner`, `CausalInvariantChecker`, `MathematicalGeneralizationEngine`, `DimensionalGeneralizationChecker`, `LimitCaseAnalyzer`, `AnalogySourceContext`, `AnalogyTargetContext`, `ReasoningContextUpdater`, `RelationalRoleMapper`, `TransferHypothesisBuilder`, `TransferApplicabilityChecker`, `NegativeTransferDetector`, `ContextualAnalogyAuditor`, `CompositionalModuleRegistry`, `ModuleInterfaceChecker`, `CompositionInteractionVerifier`, `EmergentConstraintDetector`, `RuleCandidateInducer`, `RulePreconditionRegistry`, `RulePostconditionRegistry`, `RuleCounterexampleMiner`, `RuleMinimalityComparator`, `FalsificationCoordinator`, `ConcreteInstantiationEngine`, `AbstractionLevelController`, `MetaAbstractionMonitor`, `EpistemicStatusTracker`, `EvidenceIndependenceChecker`, `OODTransferBenchmark`, `NearFarTransferEvaluator`, `AbstractionTraceRecorder`, `DerivedRuleInvalidator`, `ConceptVersionGovernance`, `RuleAdmissionGate`, `RuleRevocationManager`, `CPUAbstractionProfiler`, `MemoryAbstractionProfiler`, `HierarchyCycleGuard`, `AbstractionAuditLogger`, `AbstractionRegressionSuite`, `KnowledgeTransferSandbox`, `AbstractionExplainabilityReporter`, `AbstractionResourceBudget`.

**Обязательные свойства:**
- abstraction goal, observation model и context заданы явно;
- типизированные признаки имеют provenance; инварианты имеют область применимости;
- признаки и отношения разделены; причинность не выводится из корреляции;
- классы содержат условия принадлежности, исключения и отрицательные примеры;
- DAG поддерживает множественные классификации; is-a, part-of, instance-of и role-of не смешиваются;
- каждый переход между уровнями сохраняет mapping и loss report;
- source, target и reasoning contexts хранятся отдельно;
- аналогия остаётся гипотезой до проверки; negative transfer измеряется отдельно;
- композиция проверяет взаимодействие модулей, а не только их индивидуальную корректность;
- обратная конкретизация порождает проверяемые прогнозы, сохранённые до сравнения с наблюдениями;
- правила проходят контрпримерную проверку, версионирование, admission и revocation;
- CPU/RAM limits и глубина иерархии контролируются явно;
- 50 экспериментов EXP-149-01–50 запланированы, не выполнены; 260 шагов, 78 инвариантов и 80 проектных компонентов находятся на уровне L1.

**Научная основа и полный протокол:** [42_AL149_HIERARCHICAL_ABSTRACTION_STRUCTURAL_GENERALIZATION_AND_VERIFIED_TRANSFER.md](../experiments/42_AL149_HIERARCHICAL_ABSTRACTION_STRUCTURAL_GENERALIZATION_AND_VERIFIED_TRANSFER.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 78 инвариантов, 50 запланированных экспериментов.


---

## 69. AL-150: контрфактическое моделирование и проверяемое предсказание

**CounterfactualSimulationMentalExperimentsAndVerifiedPrediction** описывает создание неизменяемого исходного Snapshot, построение изолированных factual/counterfactual ветвей, типизированные вмешательства, исполнение модельных переходов, проверку ограничений, оценку прогнозов и неопределённости, сравнение сценариев, выбор безопасных экспериментов и последующую сверку с реальными наблюдениями.

**Поток:** `Goal → Snapshot → Model Applicability Check → Factual Branch → Counterfactual Branches → Intervention Validation → Isolated Rollouts → Constraint Checks → Predictive Distributions → Scenario Comparison → Safe Experiment Selection → Human Authorization (if external action) → Real Observation → Forecast/Outcome Comparison → Error Decomposition → Versioned Model Review`.

**80 предлагаемых компонентов:** `SimulationTaskRegistry`, `SimulationGoalResolver`, `SimulationBoundaryManager`, `SimulationSnapshotStore`, `ImmutableObservationLedger`, `ObservationStatusClassifier`, `StateSchemaRegistry`, `StateConsistencyValidator`, `UnitDimensionValidator`, `CoordinateFrameResolver`, `TemporalAlignmentEngine`, `ContextVersionRegistry`, `ModelMechanismRegistry`, `TransitionFunctionRegistry`, `CausalDependencyGraph`, `ExogenousVariableRegistry`, `ActionVariableRegistry`, `DisturbanceModelRegistry`, `MeasurementNoiseModel`, `ParameterUncertaintyStore`, `StructuralUncertaintyRegistry`, `ModelApplicabilityDomain`, `ModelCompletenessAuditor`, `PhysicalInvariantChecker`, `LogicalConstraintChecker`, `SimulationWorldFactory`, `SimulationBranchManager`, `FactualBranchBuilder`, `CounterfactualBranchBuilder`, `BranchIsolationGuard`, `InterventionSchemaRegistry`, `DoOperatorResolver`, `InterventionSupportChecker`, `CounterfactualAssumptionAuditor`, `SharedNoiseCoordinator`, `ScenarioCheckpointStore`, `DeterministicSeedManager`, `TransitionExecutionEngine`, `SimulationStepValidator`, `SimulationBudgetController`, `BranchPruningController`, `PartialTrajectoryStore`, `SimulationTraceRecorder`, `PredictionHorizonController`, `PredictiveDistributionBuilder`, `UncertaintyPropagationEngine`, `EpistemicUncertaintyEstimator`, `AleatoricUncertaintyEstimator`, `OODRegimeDetector`, `ParameterSensitivityAnalyzer`, `IdentifiabilityAnalyzer`, `PredictionIntervalCalibrator`, `ScenarioComparator`, `CounterfactualEffectEstimator`, `MultiObjectiveEvaluator`, `TailRiskAnalyzer`, `ConstraintViolationMonitor`, `RobustnessAnalyzer`, `ExperimentCandidateGenerator`, `InformationGainEstimator`, `ExperimentCostEvaluator`, `ExperimentRiskAssessor`, `SafeExperimentPlanner`, `HumanAuthorizationGate`, `IndependentOracleAdapter`, `SimulationVerificationSuite`, `RealWorldValidationRegistry`, `ForecastFreezeLedger`, `RealityGapAnalyzer`, `PredictionErrorDecomposer`, `BacktestingEngine`, `DriftDetectionEngine`, `ModelVersionBrancher`, `ModelRegressionSuite`, `KnowledgeAdmissionGate`, `SimulationAuditReporter`, `CPUExecutionProfiler`, `MemoryExecutionProfiler`, `SimulationCacheLineageValidator`, `ReproducibilityPackageBuilder`.

**Обязательные контракты:**
- исходный Snapshot и реестр наблюдений неизменяемы; симуляционные ветви изолированы;
- observed, inferred, unknown, missing, simulated и validated не смешиваются;
- вмешательство отличается от наблюдения и изменяет только заявленную переменную напрямую;
- причинное распространение выполняется по версионированным механизмам; корреляция не доказывает причинность;
- factual/counterfactual сравнение сохраняет сопоставимость исходных условий;
- unsupported intervention, OOD, неидентифицируемость и неполное вычисление маркируются явно;
- неопределённость входа, параметров и структуры раскрывается; прогноз не сводится к неподтверждённой точке;
- verification симулятора отделена от validation модели на реальном объекте;
- прогноз фиксируется до получения исхода; reality gap и ошибки сохраняются;
- синтетические данные не подтверждают собственную модель;
- физическое воздействие требует отдельной человеческой авторизации и внешнего защитного контура;
- CPU/RAM limits не являются основанием удалять provenance;
- 50 экспериментов EXP-150-01–50 запланированы, не выполнены; 260 шагов, 87 инвариантов и 85 проектных компонентов описаны на уровне L1;
- AL-150 не доказывает AGI или сознание и не исполняет физические действия.

**Научная основа и полный протокол:** [43_AL150_COUNTERFACTUAL_SIMULATION_MENTAL_EXPERIMENTS_AND_VERIFIED_PREDICTION.md](../experiments/43_AL150_COUNTERFACTUAL_SIMULATION_MENTAL_EXPERIMENTS_AND_VERIFIED_PREDICTION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 87 инвариантов, 50 запланированных экспериментов.


---

## 70. AL-151: обучение на опыте, ревизия знаний и непрерывная проверка

**ExperienceBasedKnowledgeRevisionAndContinualVerification** связывает зафиксированные прогнозы с последующими наблюдениями, измеряет ошибки, диагностирует причины расхождений, формирует опровержимые гипотезы и предлагает изолированные кандидаты изменения знаний. Активная база знаний не изменяется до прохождения независимого допуска.

**Поток:** `ExperienceEvent → Provenance/Integrity Check → Frozen Forecast Match → Comparability Gate → Error Decomposition → Competing Explanations → Falsifiable Hypotheses → Independent Test Design → Knowledge Candidate/Diff → Quarantine → Regression + New-Context Validation → Independent Review → Accept/Reject/Defer → Versioned Knowledge → Shadow Evaluation → Monitored Activation/Rollback`.

**80 предлагаемых компонентов:** `ExperienceEventRegistry`, `ImmutableExperienceLedger`, `ExperienceSourceVerifier`, `ExperienceContextResolver`, `ObservationNormalizer`, `RawObservationVault`, `PredictionOutcomeMatcher`, `ForecastFreezeRegistry`, `OutcomeDelayTracker`, `MeasurementUncertaintyAdapter`, `ExperienceDeduplicator`, `ExperienceProvenanceGraph`, `ExperienceIngestionQueue`, `ExperienceIntegrityAuditor`, `PredictionErrorMetricRegistry`, `ErrorDecompositionEngine`, `ForecastCalibrationMonitor`, `TemporalBacktestingEngine`, `TailErrorAnalyzer`, `BaselineModelRegistry`, `DistributionShiftDetector`, `CovariateShiftAnalyzer`, `ConceptShiftAnalyzer`, `MechanismChangeDetector`, `ContextDriftAnalyzer`, `ConfoundingRiskAuditor`, `InvariantRelationMonitor`, `ExperienceHypothesisRegistry`, `CompetingExplanationGenerator`, `HypothesisFalsificationPlanner`, `CounterexampleRepository`, `IndependentEvidenceResolver`, `IdentifiabilityGate`, `ExperimentValueEstimator`, `ExperimentSafetyGate`, `ExperienceTestProtocolRegistry`, `KnowledgeCandidateBuilder`, `KnowledgeDiffEngine`, `RuleRevisionManager`, `ParameterRevisionManager`, `CausalStructureRevisionManager`, `ApplicabilityDomainUpdater`, `ContradictionRegistry`, `KnowledgeQuarantine`, `KnowledgeAdmissionGate`, `IndependentReviewQueue`, `VersionedKnowledgeStore`, `KnowledgeRollbackManager`, `KnowledgeRevocationLedger`, `RegressionCaseRegistry`, `ExperienceReplaySelector`, `ForgettingMetricEngine`, `NegativeTransferDetector`, `OldTaskPreservationSuite`, `NewContextValidationSuite`, `TransferEvidenceAuditor`, `CalibrationVersionRegistry`, `AbstentionPolicyEngine`, `OODExperienceGuard`, `DataPoisoningDetector`, `UntrustedExperienceSandbox`, `AccessPolicyEnforcer`, `HumanApprovalGate`, `AlgorithmDependencyGraph`, `AlgorithmContractRegression`, `IRCompatibilityValidator`, `ShadowEvaluationRunner`, `CanaryActivationController`, `ReleaseRollbackController`, `LearningResourceBudget`, `MemoryCompactionAuditor`, `TransactionalExperienceProcessor`, `IdempotentReplayGuard`, `LearningTraceRecorder`, `KnowledgeExplanationBuilder`, `ExperienceAuditReporter`, `ReproducibilityBundleBuilder`, `LearningCycleOrchestrator`, `KnowledgeConflictResolver`, `ExperienceRetentionPolicy`.

**Обязательные контракты:**
- исходное событие, первичное наблюдение, прогноз и исторические версии неизменяемы;
- прогноз фиксируется до получения исхода; поздняя информация не переписывает прошлое;
- сопоставление требует совместимого объекта, контекста, переменных и горизонта;
- ошибка данных, измерения, модели, контекста и причинной структуры диагностируются раздельно;
- гипотезы имеют проверяемые условия опровержения и конкурирующие объяснения;
- кандидат изменения изолирован в карантине; действующая версия не изменяется до admission;
- старые задачи, контрпримеры и редкие режимы сохраняются в регрессионном наборе;
- forgetting, отрицательный перенос, калибровка и OOD оцениваются отдельно;
- принятое знание имеет версию, provenance, область применимости и rollback;
- недоверенный опыт проверяется на целостность, разрешения и отравление;
- обучение не повышает полномочия и не исполняет внешние действия;
- CPU/RAM ограничения сохраняют исходное событие и маркируют неполное вычисление;
- 50 экспериментов EXP-151-01–50 запланированы, не выполнены; 260 шагов, 87 инвариантов и 85 проектных компонентов описаны на уровне L1;
- AL-151 не доказывает AGI, сознание или универсальное самообучение.

**Научная основа и полный протокол:** [44_AL151_EXPERIENCE_BASED_KNOWLEDGE_REVISION_AND_CONTINUAL_VERIFICATION.md](../experiments/44_AL151_EXPERIENCE_BASED_KNOWLEDGE_REVISION_AND_CONTINUAL_VERIFICATION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 80 инвариантов, 50 запланированных экспериментов.


---

## 71. AL-152: иерархическая семантическая память и контекстная интеграция знаний

**HierarchicalSemanticMemoryAndContextualKnowledgeIntegration** организует сущности, понятия, классы, экземпляры, свойства, значения, отношения, события и процессы в типизированной версионируемой структуре. Контекст, время, происхождение и доказательства являются частью семантики, а не необязательными метаданными.

**Поток:** `Source → Immutable Evidence → Claim Segmentation → Typed Nodes/Relations → Contextual Sense Resolution → Entity Candidate Alignment → Hierarchy/Temporal Validation → Conflict Registry → Typed Graph Reasoning → Evidence Path → Contextual Retrieval/Unknown → Versioned Knowledge Candidate → Regression/Admission → Snapshot/Rollback`.

**85 предлагаемых компонентов:** `SemanticMemoryKernel`, `KnowledgeNodeRegistry`, `KnowledgeEdgeRegistry`, `TypedNodeSchema`, `TypedRelationSchema`, `ConceptIdentityRegistry`, `EntityCandidateRegistry`, `EntityResolutionEngine`, `EntityMatchEvidenceStore`, `EntityMergeQuarantine`, `EntitySplitManager`, `AliasRegistry`, `ContextRegistry`, `ContextScopeResolver`, `SenseInventory`, `PolysemyResolver`, `DomainOntologyRegistry`, `OntologyVersionStore`, `SchemaAlignmentEngine`, `SchemaMappingRegistry`, `ClassHierarchyManager`, `InstanceTypeValidator`, `SubclassReasoner`, `PartWholeRelationManager`, `MereologyValidator`, `PropertyDefinitionRegistry`, `PropertyValueStore`, `MeasurementSemanticsAdapter`, `UnitDimensionValidator`, `StateTransitionRegistry`, `EventModelRegistry`, `ProcessModelRegistry`, `TemporalFactStore`, `ValidTimeResolver`, `TransactionTimeResolver`, `SpatialContextAdapter`, `SituationContextResolver`, `RelationDomainRangeValidator`, `RelationInverseRegistry`, `RelationCompositionEngine`, `SemanticRoleRegistry`, `ProvenanceGraph`, `EvidenceIndependenceAnalyzer`, `SourceVersionRegistry`, `TrustAssessmentLedger`, `ContradictionRegistry`, `InconsistencyClassifier`, `ContextualConflictResolver`, `OpenWorldUnknownManager`, `NegativeAssertionRegistry`, `SemanticQueryParser`, `ContextualRetrievalEngine`, `TypedGraphTraversal`, `PathConstraintEvaluator`, `EvidencePathBuilder`, `SemanticCandidateRanker`, `AmbiguityDisclosureController`, `UnknownAnswerGate`, `InferenceRuleRegistry`, `TypedInferenceEngine`, `InferenceTraceStore`, `CycleDetectionService`, `RuleApplicabilityChecker`, `CounterexampleMatcher`, `KnowledgeConsolidationPlanner`, `DuplicateAssertionAnalyzer`, `MemoryCompressionAuditor`, `ImmutableEvidenceVault`, `KnowledgeSnapshotManager`, `KnowledgeDiffEngine`, `KnowledgeVersionRegistry`, `KnowledgeAdmissionGate`, `KnowledgeRollbackManager`, `KnowledgeRevocationLedger`, `SemanticAccessController`, `UntrustedSourceSandbox`, `PromptInjectionContentGuard`, `ResourceBudgetController`, `SQLGraphPersistenceAdapter`, `IndexRebuildService`, `TransactionRecoveryManager`, `SemanticBenchmarkRunner`, `GraphIntegrityAuditor`, `ExplanationTraceBuilder`, `ReproducibilityPackageBuilder`.

**Обязательные контракты:**
- entity ID не равен имени; совпадение строк не доказывает тождество;
- class/instance, subclass/part-of, property/value, event/process — разные типы;
- полисемия хранится как отдельные смыслы, связанные с контекстом;
- временная версия факта не перезаписывает историю;
- valid time, transaction time, observation time и event time разделены;
- неизвестное, отсутствующее, нулевое и неприменимое значения различаются;
- каждое утверждение и вывод имеют provenance; вывод содержит полный доказательный путь;
- противоречия сохраняются, локализуются и не разрешаются молчаливым выбором;
- эквивалентность, сходство и отображение схем имеют разные статусы;
- слияние сущностей обратимо и проверяется на независимых признаках;
- семантический поиск ограничен контекстом, типами, временем и правами доступа;
- неподтверждённый результат возвращает unknown или явно помеченную гипотезу;
- SQL/CPU-only исполнение является допустимым базовым профилем; incomplete не маскируется;
- 50 экспериментов EXP-152-01–50 запланированы, не выполнены; 260 шагов, 80 инвариантов и 80 компонентов описаны на уровне L1;
- AL-152 не доказывает AGI или сознание и не активирует изменения знаний самостоятельно.

**Научная основа и полный протокол:** [45_AL152_HIERARCHICAL_SEMANTIC_MEMORY_AND_CONTEXTUAL_KNOWLEDGE_INTEGRATION.md](../experiments/45_AL152_HIERARCHICAL_SEMANTIC_MEMORY_AND_CONTEXTUAL_KNOWLEDGE_INTEGRATION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 87 инвариантов, 50 запланированных экспериментов.


---

## 72. AL-153: семантическое планирование запросов и доказательные маршруты

**SemanticQueryPlanningAndEvidenceRouteConstruction** преобразует запрос в проверяемую цель, подцели и proof obligations; строит альтернативные маршруты поиска, сравнивает их по доказательному покрытию, независимости источников, риску и стоимости; выполняет атомарные шаги и проверяет каждый переход. Результат может быть SUFFICIENT, PARTIAL, CONFLICTING, INSUFFICIENT, INCOMPLETE или CLARIFICATION_REQUIRED.

**Поток:** Query → Semantic Interpretation → Goal Contract → Unknowns → Proof Obligations → Candidate Routes → Dependency Plan → Cost/Information/Risk Evaluation → Deterministic Selection → Atomic Execution → Evidence Paths → Path Validation → Sufficiency Gate → Independent Verification → Answer/Partial/Unknown/Clarification → Immutable Audit Snapshot.

**88 предлагаемых компонентов:** QueryIntakeRegistry, QueryNormalizationEngine, QueryIntentParser, QueryAmbiguityRegistry, TaskTypeClassifier, GoalContractBuilder, GoalDecomposer, SubgoalDependencyGraph, UnknownVariableRegistry, KnowledgeGapAnalyzer, ProofObligationRegistry, EvidenceRequirementResolver, SourcePolicyResolver, SourceAccessVerifier, SourceFreshnessEstimator, SourceIndependenceAnalyzer, ResourceCatalog, QueryPlanRegistry, CandidateRouteGenerator, RoutePreconditionChecker, RouteConstraintValidator, PlanDependencyScheduler, ConditionalBranchManager, PlanCycleDetector, RouteCostEstimator, CPUCostEstimator, MemoryCostEstimator, LatencyEstimator, InformationGainEstimator, EvidenceCoverageEstimator, RouteRiskEstimator, RouteUtilityComparator, DeterministicRouteSelector, PlanExecutionLedger, AtomicStepExecutor, StepPreconditionGate, StepPostconditionVerifier, TypedResultValidator, ProvenanceCaptureAdapter, GraphAnchorResolver, TypedGraphPathSearch, ContextualEdgeFilter, TemporalEdgeFilter, AccessScopedGraphTraversal, PathCycleGuard, AlternativePathRegistry, DocumentEvidenceRetriever, StructuredFactRetriever, EvidenceFragmentStore, EvidenceDeduplicationAnalyzer, SourceLineageResolver, ProofPathBuilder, ProofPathValidator, InferenceRuleExecutor, RuleVersionResolver, ProofObligationMatcher, EvidenceSufficiencyEvaluator, CounterexampleSearchEngine, ConflictPathDetector, CompetingHypothesisRegistry, UncertaintyDecomposer, UncertaintyImpactAnalyzer, ClarificationGate, PartialAnswerController, SearchExpansionPlanner, ConstraintRelaxationController, SearchIterationBudget, IndependentVerificationPlanner, CrossSourceVerifier, IndependentComputationVerifier, SourceOverlapAnalyzer, StopConditionEvaluator, SearchValueDecayMonitor, AnswerSynthesisEngine, ClaimEvidenceBinder, AnswerScopeValidator, ExplanationTraceBuilder, RejectedRouteAuditor, QueryReplayEngine, PlanSnapshotStore, PlanCheckpointManager, PlanResumeController, QueryAuditReporter, ResourceUsageLedger, SafeExternalActionGate, HumanApprovalGate, QueryPolicyEnforcer, ReproducibilityBundleBuilder.

**Обязательные контракты:**
- исходный запрос отделён от интерпретации; неоднозначность сохраняется;
- цель формализуется проверяемыми условиями и proof obligations;
- каждый шаг имеет предусловия, постусловия, тип результата и provenance;
- ограничения доступа и безопасности проверяются до ранжирования маршрутов;
- маршрут не является доказательством до проверки каждого перехода;
- тип, контекст, время и права проверяются для каждого ребра;
- прямые факты, выводы и гипотезы различаются;
- зависимые источники не считаются независимыми подтверждениями;
- частичное покрытие и исчерпание бюджета не объявляются достаточностью;
- план имеет альтернативы, детерминированный выбор, контрольные точки и аудит;
- новые наблюдения передаются AL-151 как опыт, не как автоматически принятое знание;
- CPU/RAM ограничения сохраняют provenance и маркируют incomplete;
- 50 экспериментов EXP-153-01–50 запланированы, не выполнены; 260 шагов, 95 инвариантов и 88 проектных компонентов описаны на уровне L1;
- AL-153 не доказывает AGI или сознание и не разрешает внешние действия самостоятельно.

**Научная основа и полный протокол:** [46_AL153_SEMANTIC_QUERY_PLANNING_AND_EVIDENCE_ROUTE_CONSTRUCTION.md](../experiments/46_AL153_SEMANTIC_QUERY_PLANNING_AND_EVIDENCE_ROUTE_CONSTRUCTION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 95 инвариантов, 50 запланированных экспериментов, 88 проектных компонентов.


---

## 73. AL-154: фальсификация, контрпримеры и конкурирующие доказательства

**FalsificationAndAdversarialEvidenceAdjudication** дополняет прямое покрытие доказательств AL-153 обратной реконструкцией скрытых предпосылок, точными условиями опровержения, генерацией и проверкой контрпримеров, конкурирующими гипотезами и графом поддержки/атаки/подрыва аргументов.

**Поток:** Claim → Atomic Claims → Testability → Backward Premise Reconstruction → Evidence Demand Tree → Negation & Falsification Conditions → Competing Hypotheses → Evidence-Bearing Attacks → Counterexample Search → Source/Measurement/Logic/Scope Audit → Argument Graph → Independent Adjudication → Scoped Claim Status → Versioned Revision Proposal → Immutable Audit.

**93 предлагаемых компонентов:** ClaimAtomizer, ClaimVersionRegistry, ClaimTypeClassifier, ClaimScopeResolver, TestabilityAnalyzer, OperationalDefinitionRegistry, HiddenPremiseReconstructor, NecessaryConditionAnalyzer, SufficientConditionAnalyzer, EvidenceDemandTreeBuilder, NegationCompiler, CounterexampleConditionGenerator, CompetingHypothesisRegistry, NullHypothesisGenerator, AlternativeExplanationEngine, AttackOperatorRegistry, EvidenceAttackGenerator, ProvenanceAttackGenerator, LogicAttackGenerator, BoundaryAttackGenerator, HiddenPremiseAttackGenerator, CompetingHypothesisAttackGenerator, DefeaterClassifier, RebuttingDefeaterResolver, UndercuttingDefeaterResolver, CounterexampleQueryPlanner, CounterexampleRetriever, NegativeResultRetriever, RetractionAndCorrectionIndex, CounterexampleValidator, EvidenceLineageGraph, SourceDependencyAnalyzer, DatasetOverlapAnalyzer, MethodDependenceAnalyzer, EvidenceIndependenceEstimator, LogicalInferenceAuditor, QuantifierScopeChecker, CircularReasoningDetector, CausalLeapDetector, SemanticDriftDetector, DataIntegrityAuditor, MeasurementUncertaintyAnalyzer, SamplingBiasDetector, TemporalApplicabilityChecker, ContextTransferChecker, MeasurementModelRegistry, DistinguishingTestDesigner, PreregisteredTestContract, SequentialTestController, MultipleTestingController, StatisticalPowerAnalyzer, ArgumentGraphStore, SupportRelationResolver, AttackRelationResolver, DefeatSemanticsEngine, ConflictSetAnalyzer, PreferredExtensionEnumerator, RulePriorityResolver, DefeasibleExceptionRegistry, ExplanatoryCoverageComparator, HypothesisParsimonyAuditor, PredictiveConsequenceComparator, AdaptiveAttackScheduler, AttackDiversityController, AttackBudgetManager, AttackDefenseTraceStore, AttackValidityVerifier, CounterexampleScopeValidator, ClaimStatusAdjudicator, ContextBoundConclusionManager, EpistemicUncertaintyRegistry, CalibrationMonitor, DistributionShiftDetector, RobustnessTestRunner, KnowledgeRevisionProposal, DependencyImpactAnalyzer, RetractionPropagationEngine, VersionedBeliefStore, RollbackAndRevocationManager, IndependentAdjudicationGate, EvidenceBearingAttackValidator, SourceTrustBoundary, ExperimentSafetyGate, PrivacyLeakageGuard, HumanAuthorizationGate, VerificationSnapshotStore, ReproducibilityBundleBuilder, VerificationAuditReporter, CPUCostEstimator, MemoryBudgetController, DeterministicAttackScheduler, UnknownAndAbstentionController, ClaimEvidenceBinder.

**Обязательные контракты:**
- исходное утверждение и все версии сохраняются неизменяемо;
- скрытые предпосылки, необходимые условия и пробелы доказательств явны;
- rebutting и undercutting defeaters различаются;
- отсутствие опровержения не означает доказанную истинность;
- атака обязана иметь проверяемую мишень и основание;
- конкурирующие гипотезы оцениваются по различающим следствиям;
- зависимые источники не считаются независимыми;
- контрпример проверяется по области, времени и контексту;
- логический статус отделён от вероятностной оценки;
- несколько допустимых аргументных расширений могут сохранять конфликт;
- неполный бюджет не выдаётся за высокую устойчивость;
- пересмотр проходит AL-151, исходные свидетельства не переписываются;
- 50 экспериментов EXP-154-01–50 запланированы, не выполнены; 260 шагов, 103 инвариантов и 93 проектных компонентов описаны на уровне L1;
- AL-154 не доказывает AGI или сознание и не разрешает опасные действия.

**Научная основа и полный протокол:** [47_AL154_FALSIFICATION_COUNTEREXAMPLES_AND_COMPETING_EVIDENCE.md](../experiments/47_AL154_FALSIFICATION_COUNTEREXAMPLES_AND_COMPETING_EVIDENCE.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 103 инвариантов, 50 запланированных экспериментов, 93 проектных компонентов.


---

## 74. AL-155: причинное моделирование, идентификация механизмов и проверка вмешательств

**CausalMechanismModelingAndInterventionReasoning** формализует причинный вопрос, графы и структурные уравнения, предпосылки идентификации, интервенции do(X=x), потенциальные исходы, контрфактуалы и проверку механизмов. Корреляция, временное предшествование, предсказательная точность и инвариантность не считаются самостоятельным доказательством причинности.

**Поток:** Causal Question → Estimand → Variable & Context Registry → Alternative DAG/SCM → Confounding & Identification Audit → Intervention Semantics → Counterfactual Scenarios → Mechanism Decomposition → Falsification Tests → Transportability & Invariance Checks → Causal Status → Versioned Revision.

**88 предлагаемых компонентов:** CausalQuestionParser, CausalEstimandRegistry, VariableOntologyBinder, VariableRoleClassifier, TemporalVariableIndexer, CausalGraphStore, AlternativeGraphRegistry, EdgeEvidenceBinder, StructuralEquationRegistry, ExogenousFactorRegistry, DynamicCausalGraphCompiler, FeedbackLoopUnroller, ConfounderCandidateFinder, ColliderDetector, MediatorDetector, SelectionBiasAnalyzer, BackdoorPathAnalyzer, FrontdoorCriterionChecker, AdjustmentSetEnumerator, CausalIdentificationChecker, PotentialOutcomeRegistry, CounterfactualContrastBuilder, TreatmentEffectTypeResolver, PopulationScopeRegistry, InterventionOperatorCompiler, DoOperatorExecutor, InterventionFeasibilityChecker, JointInterventionPlanner, CounterfactualWorldBuilder, StructuralEquationSolver, MechanismPathDecomposer, MediatorPathAnalyzer, NecessaryConditionChecker, SufficientConditionChecker, INUSConditionAnalyzer, CausalDiscoveryMethodSelector, ConditionalIndependenceTester, MarkovEquivalenceResolver, PartialGraphPreserver, GraphStabilityAnalyzer, RandomizedExperimentDesigner, QuasiExperimentAssumptionChecker, InstrumentalVariableAuditor, DifferenceInDifferencesAuditor, RegressionDiscontinuityAuditor, NegativeControlPlanner, PlaceboTestGenerator, CausalEffectEstimator, EffectHeterogeneityAnalyzer, MissingnessMechanismAuditor, UnmeasuredConfoundingSensitivity, CausalUncertaintyRegistry, MechanismFalsificationPlanner, AlternativeMechanismComparator, CausalInvariantTester, EnvironmentShiftDetector, MechanismChangeDetector, TransportabilityAnalyzer, TargetPopulationMapper, DynamicSystemCausalModel, LagStructureAnalyzer, NonlinearMechanismRegistry, PhysicalConstraintChecker, DimensionalConsistencyChecker, CausalRootCauseLocalizer, ModelResidualAnalyzer, InterventionOutcomeSimulator, ActionConstraintEvaluator, ReversibilityAnalyzer, SideEffectImpactAnalyzer, HumanInterventionApprovalGate, ExperimentSafetyGate, PrivacyBoundaryChecker, CausalProvenanceGraph, VersionedCausalModelStore, CausalRevisionProposal, DependentPredictionInvalidator, CausalReportBuilder, SparseCausalGraphIndex, CounterfactualBranchBudgeter, DeterministicGraphScheduler, CPUCostEstimator, MemoryBudgetController, UnknownCauseRegistry, NonIdentifiabilityReporter, CausalScopeLimiter, MechanismTraceRecorder, CausalClaimStatusAdjudicator.

**Обязательные контракты:**
- наблюдение и do-интервенция семантически различаются;
- идентификация отделена от оценивания;
- все предпосылки и неизмеренное смешение явны;
- статические DAG ацикличны, обратная связь индексируется по времени;
- Markov-equivalent и частично ориентированные графы сохраняются;
- контрфактуал маркируется как гипотетический, не как наблюдаемый факт;
- инвариантность не объявляется доказательством причинности;
- реальные действия требуют отдельного человеческого допуска;
- 50 экспериментов EXP-155-01–50 запланированы, не выполнены; 260 шагов, 109 инвариантов и 88 проектных компонентов описаны на уровне L1;
- AL-155 не доказывает AGI или сознание.

**Научная основа и полный протокол:** [48_AL155_CAUSAL_MECHANISM_MODELING_AND_INTERVENTION_REASONING.md](../experiments/48_AL155_CAUSAL_MECHANISM_MODELING_AND_INTERVENTION_REASONING.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 109 инвариантов, 50 запланированных экспериментов, 88 проектных компонентов.


---

## 75. AL-156: обнаружение инвариантов и прогрессивное выведение проверяемых закономерностей

**InvariantDiscoveryAndProgressiveLawInduction** формализует поиск повторяющихся закономерностей и математических выражений, их типизацию, размерностную и физическую проверку, прогрессивную композицию промежуточных закономерностей, анализ инвариантности между средами, поиск контрпримеров и регистрацию ограниченных по области действия результатов.

**Поток:** Observations → Semantic Variables → Regime Partitioning → Typed Symbolic Candidates → Dimensional/Physical Constraints → Progressive Knowledge Chain → Independent Evaluation → Causal/Intervention Checks → Invariance & Shift Tests → Counterexample Search → Replication → Versioned Knowledge.

**90 предлагаемых компонентов:** LawDiscoveryQuestionParser, ScientificVariableRegistry, MeasurementProvenanceBinder, DatasetVersionRegistry, DomainContextPartitioner, RegimeBoundaryDetector, SemanticUnitResolver, UnitConversionTrace, DimensionalVectorEngine, DimensionalConstraintSolver, BuckinghamPiGroupBuilder, PhysicalConstraintRegistry, ConservationLawValidator, SymmetryConstraintChecker, SymbolicGrammarRegistry, TypedExpressionAST, ExpressionCanonicalizer, ExpressionEquivalenceChecker, ASTComplexityMeter, SymbolicCandidateGenerator, SymbolicEnumerationScheduler, ParallelSearchMerger, CandidateDeduplicationIndex, ProgressiveKnowledgeChain, IntermediateLawRegistry, FormulaCompositionEngine, FunctionalFormClassifier, PiecewiseModelBuilder, ScalingLawCandidateBuilder, RecurrenceCandidateBuilder, SparseEquationSearchAdapter, SymbolicRegressionAdapter, ParameterEstimator, ResidualAnalyzer, NoiseModelRegistry, TrainValidationTestPartitioner, CrossEnvironmentEvaluator, ModelComplexityScorer, ParetoCandidateRanker, ModelEnsembleRegistry, StructuralUncertaintyEstimator, ParameterUncertaintyEstimator, RobustnessPerturbationRunner, InvarianceHypothesisRegistry, InvarianceTestRunner, MechanismShiftDetector, DistributionShiftAnalyzer, RegimeChangeAnalyzer, HysteresisDetector, BoundaryConditionRegistry, CausalLawLinker, InterventionPredictionGenerator, CounterexampleSearchPlanner, FalsificationEvidenceBinder, ExperimentDiscriminator, ExperimentProtocolRegistry, MeasurementFeasibilityChecker, ExperimentalSafetyGate, TransferabilityAuditor, DomainCompatibilityChecker, ExtrapolationRiskEstimator, LawScopeRegistry, CandidateStatusAdjudicator, LawKnowledgeRegistry, LawVersionGraph, EvidenceDependencyAnalyzer, SourceIndependenceChecker, ProvenanceTraceBuilder, RevisionProposalBuilder, DependentModelInvalidator, NegativeResultRegistry, ReproducibilityManifestBuilder, SearchBudgetController, ASTDepthLimiter, CPUCostEstimator, MemoryBudgetController, DeterministicEnumerationEngine, SearchCheckpointStore, ScientificReportBuilder, HumanApprovalGate, PrivacyBoundaryChecker, SyntheticDataLabeler, SimulationEvidenceLabeler, UnknownRegionRegistry, CompetingLawComparator, EquationDimensionalAuditor, ConservationResidualAuditor, CausalMechanismConsistencyChecker, ClaimScopeValidator, EvidenceSufficiencyEvaluator.

**Обязательные контракты:**
- эмпирическая аппроксимация не объявляется универсальным законом;
- размерностная корректность не доказывает истинность;
- инвариантность не считается самостоятельным доказательством причинности;
- каждая промежуточная формула имеет отдельную трассу доказательств;
- круговое обоснование и зависимые источники не увеличивают подтверждение;
- конкурирующие кандидаты и отрицательные результаты сохраняются;
- контрпримеры связаны с AL-154, причинные утверждения проверяются через AL-155;
- 50 экспериментов EXP-156-01–50 запланированы, не выполнены; 260 шагов, 113 инвариантов и 90 проектных компонентов описаны на уровне L1;
- универсальность, AGI или сознание не заявляются.

**Научная основа и полный протокол:** [49_AL156_INVARIANT_DISCOVERY_AND_LAW_INDUCTION.md](../experiments/49_AL156_INVARIANT_DISCOVERY_AND_LAW_INDUCTION.md).

**Зрелость:** L1 specification; 260 процедурных шагов, 113 инвариантов, 50 запланированных экспериментов, 90 проектных компонентов.


---

## 76. AL-157: формирование понятий, композиционная абстракция и создание новых смысловых структур

**CompositionalConceptFormationAndAbstraction** формализует преобразование экземпляров, событий, отношений и процедур в новые версионируемые понятия с определениями, типами, ограничениями, примерами, контрпримерами, операциями композиции и проверяемыми следствиями.

**Поток:** Instances → Semantic Decomposition → Common Structure → Typed Concept Definition → Boundary & Counterexample Tests → Composition → Formalization → Novel Combinations → Derived Consequences → Independent Validation → Versioned Concept.

**90 предлагаемых компонентов:** AbstractionTaskParser, ConceptCandidateRegistry, ExampleSetRegistry, CounterexampleSetRegistry, InstanceProvenanceBinder, SemanticDecomposer, EntityPropertyExtractor, RelationStructureExtractor, TemporalRelationExtractor, SpatialRelationExtractor, CausalRelationQualifier, FeatureRoleClassifier, CommonSubstructureMatcher, StructuralSimilarityEngine, ConceptCoreBuilder, IntensionExtensionBuilder, NecessaryPropertyAnalyzer, TypicalPropertyAnalyzer, ConceptBoundaryTester, ContextualConceptRegistry, TypedConceptSchema, ConceptArgumentTypeChecker, ConceptConstraintEngine, ConceptInstanceValidator, ConceptCompositionGrammar, ConceptCompositionEngine, CompositionTreeBuilder, RelationAlgebraRegistry, PartialOrderValidator, ConceptLatticeBuilder, TaxonomyConflictDetector, ConceptVersionGraph, PolysemyContextResolver, ContextBranchSelector, DefinitionConflictRegistry, ProcedureContractAbstractor, AlgorithmSchemaGeneralizer, MathematicalConceptCompiler, TypedRelationIR, AlgebraicStructureValidator, DimensionalConceptChecker, TransformationDiscoveryEngine, TransformationDomainChecker, InvariantPropertyAnalyzer, SymmetryAxiomValidator, ConceptConsequenceDeriver, FormalDerivationTrace, EmpiricalPredictionExporter, ConceptFalsificationPlanner, MinimalCounterexampleSearch, BoundaryCaseGenerator, AbstractionComparator, InformationLossAuditor, TaskUtilityEvaluator, CompositionalGeneralizationSuite, NovelCombinationGenerator, CrossDomainConceptMapper, DomainTransferAuditor, ConceptKnowledgeRegistry, ConceptApprovalWorkflow, ConceptEvidenceGraph, ConceptProvenanceGraph, ConceptDeduplicationIndex, StructuralHashEngine, IncrementalConceptUpdater, ContextVersionedCache, ConceptSearchIndex, ConceptGraphSerializer, ConceptReportBuilder, ConceptExplainabilityTrace, UncertaintyLabeler, AmbiguityPreserver, PrivacyBoundaryChecker, HumanReviewGate, RevisionProposalBuilder, CPUCostEstimator, MemoryBudgetController, CompositionDepthLimiter, BranchingBudgetController, IncompleteSearchRecorder, ConceptRegressionTestRunner, ConceptContractTestRunner, ConceptIntegrationAdapter, KnowledgeRevisionLinker, ConceptStatusAdjudicator, NegativeExampleAuditor, SemanticDriftDetector, DefinitionScopeValidator, ConceptUsefulnessBenchmark, EvidenceIndependenceChecker.

**Контракты:** исходные экземпляры сохраняются; сходство не означает тождество; необходимые свойства отделяются от типичных; таксономия отделена от причинности; композиция проверяется на новых комбинациях; математические структуры принимаются после проверки аксиом; контрпримеры и контекстные ветви сохраняются; машинное предложение не становится утверждённым знанием автоматически.

**Связи:** AL-152 (семантика), AL-156 (закономерности), AL-155 (причинные механизмы), AL-154 (фальсификация), AL-153 (доказательства), AL-147 (композиция), AL-148 (типизированный IR), AL-149 (перенос), AL-151 (ревизия).

**Зрелость:** L1 specification; 260 процедурных шагов, 107 инвариантов, 50 запланированных экспериментов, 90 проектных компонентов. Реализация и выполнение экспериментов не заявлены.

**Полный протокол:** [50_AL157_COMPOSITIONAL_CONCEPT_FORMATION_AND_ABSTRACTION.md](../experiments/50_AL157_COMPOSITIONAL_CONCEPT_FORMATION_AND_ABSTRACTION.md).


---

## 77. AL-158: выведение операций из отношений и синтез структурных преобразований

**RelationalOperatorInductionAndStructuralTransformation** формализует переход от типизированных отношений к проверяемым операциям: сигнатурам, предусловиям, постусловиям, эффектам, обратимости, композиции и графовым переписываниям. Из совместимых операторов строятся ограниченные алгоритмические планы с трассировкой, статической проверкой и независимыми контрпримерами.

**Поток:** Typed Concepts → Relations → Operator Candidates → Signatures & Contracts → Preconditions/Postconditions → Composition → Rewriting Strategies → Algorithm Plans → Static Verification → Sandboxed Tests → Versioned Knowledge.

**100 предлагаемых компонентов:** RelationalCandidateParser, RelationTypingEngine, OperatorCandidateRegistry, OperatorSignatureBuilder, DomainPredicateCompiler, CodomainCompatibilityChecker, RelationFunctionalityAnalyzer, MultivaluedRelationHandler, OperatorDirectionAnalyzer, RelationPropertyAnalyzer, OperatorContractBuilder, PreconditionsRegistry, PostconditionsRegistry, FrameConditionAnalyzer, WeakestPreconditionEngine, HoareTripleValidator, ContractCompositionChecker, TypedCompositionPlanner, IdentityOperatorRegistry, AssociativityVerifier, CommutativityVerifier, IdempotenceVerifier, MonotonicityAnalyzer, PartialOrderCompatibilityChecker, InverseOperatorAnalyzer, LeftInverseVerifier, RightInverseVerifier, InformationLossAnalyzer, ConditionalInverseBuilder, PartialOperatorDomainRegistry, UndefinednessStatusResolver, EffectTypeRegistry, EffectCompatibilityChecker, StateReadWriteAnalyzer, PureOperatorAuditor, SideEffectBoundaryChecker, RollbackSemanticsRegistry, RewriteRuleParser, GraphPatternMatcher, GraphRewriteExecutor, RewriteConditionValidator, RewritePreservationChecker, CriticalPairAnalyzer, RewriteConfluenceChecker, RewriteTerminationAnalyzer, StrategySemanticsRegistry, NondeterministicBranchRegistry, BacktrackingController, DivergenceDetector, RankingFunctionRegistry, TerminationProofChecker, OperatorInvariantRegistry, InvariantPreservationChecker, CounterexampleGenerator, MinimalCounterexampleReducer, BoundaryConditionGenerator, OperatorFalsificationPlanner, BehavioralEquivalenceChecker, ObservationalSemanticsComparator, RefinementRelationChecker, DomainTransferMapper, UnitMappingValidator, ContextCompatibilityChecker, AlgorithmPlanBuilder, DependencyGraphPlanner, TypedDataflowValidator, BranchConditionCompiler, LoopContractBuilder, ErrorPathAnalyzer, AlgorithmTerminationAuditor, StaticPlanVerifier, SandboxExecutionAdapter, ExecutionTraceRecorder, DeterministicReplayController, ResourceBudgetController, CPUCostEstimator, MemoryCostEstimator, SearchBranchLimiter, CompositionDepthLimiter, CandidateDeduplicationIndex, ContractConflictResolver, EvidenceDependencyGraph, CircularEvidenceDetector, ProvenanceTraceBuilder, OperatorVersionStore, AlgorithmVersionStore, DependentClaimInvalidator, NegativeResultRegistry, HumanApprovalGate, OperatorStatusAdjudicator, AlgorithmReportBuilder, IntegrationRegressionRunner, SemanticDriftMonitor, IncompleteSearchRecorder, SafeExecutionPermissionGate, EffectTraceValidator, ResourceBoundProofChecker, RewriteStrategyScheduler, OperatorMigrationAuditor, CandidateReplayVerifier.

**Обязательные контракты:** отношение не считается функцией без доказательства; наблюдение не считается причинностью; композиция проверяет промежуточные типы и предусловия; обратимость проверяется раздельно; эффекты перечислены; графовые переписывания учитывают конфликты и порядок; терминация не заявляется без доказательства; исчерпание бюджета даёт INCOMPLETE; контрпримеры и отрицательные результаты сохраняются; внешние действия требуют отдельного допуска.

**Связи:** AL-157 (понятия и отношения), AL-156 (закономерности), AL-155 (причинные механизмы), AL-154 (фальсификация), AL-153 (доказательные маршруты), AL-147 (композиционный синтез), AL-148 (типизированный IR), AL-149 (перенос), AL-151 (пересмотр), AL-152 (контекстная память).

**Зрелость:** L1 specification; 260 процедурных шагов, 110 инвариантов, 50 запланированных экспериментов, 100 проектных компонентов. Реализация и выполнение экспериментов не заявлены.

**Полный протокол:** [51_AL158_RELATIONAL_OPERATORS_AND_STRUCTURAL_TRANSFORMATIONS.md](../experiments/51_AL158_RELATIONAL_OPERATORS_AND_STRUCTURAL_TRANSFORMATIONS.md).


---

## 78. AL-159: эквивалентные преобразования и проверяемая оптимизация алгоритмов

**EquivalencePreservingAlgorithmOptimization** формализует поиск альтернативных реализаций с сохранением наблюдаемой семантики: исходный контракт → типизированный IR → доказанные rewrite rules → пространство эквивалентных форм → извлечение кандидатов → translation validation → измерение стоимости → версионирование.

**Поток:** Algorithm & Contract → Semantic Model → Sound Rewrites → Equality Saturation → Candidate Extraction → Equivalence/Refinement Validation → Cost Modeling → Benchmarking → Pareto Selection → Versioned Algorithm.

**100 предлагаемых компонентов:** OptimizationTaskParser, BaselineAlgorithmRegistry, ContractSnapshotStore, ObservableBehaviorModel, TraceSemanticsBuilder, EquivalenceRelationRegistry, RefinementRelationChecker, SemanticDomainResolver, IRNormalizationPipeline, TypedIRValidator, EffectSequenceAnalyzer, StateTransitionComparator, RewriteRuleRegistry, RewriteRuleProofChecker, RewritePreconditionSolver, RewriteCounterexampleStore, RewriteRuleVersionGraph, EqualitySaturationEngine, EGraphNodeStore, EClassUnionFind, EMatchingIndex, CongruenceClosureEngine, SaturationBudgetController, EGraphGrowthMonitor, EGraphConsistencyChecker, EquivalentFormExtractor, GlobalCostModel, CostModelVersionStore, CostFeatureRegistry, ParetoFrontierBuilder, MultiObjectiveSelector, TargetHardwareProfile, CPUInstructionCostEstimator, MemoryTrafficEstimator, CacheBehaviorEstimator, BranchPredictionCostEstimator, AllocationCostEstimator, CodeSizeEstimator, EnergyMeasurementAdapter, BenchmarkEnvironmentRecorder, IntegerSemanticsAuditor, FloatingPointSemanticsAuditor, UndefinedBehaviorGuard, OverflowAnalyzer, RoundingModeTracker, AliasAnalysisAdapter, MemoryEffectAnalyzer, LifetimeSafetyChecker, AtomicOrderValidator, LoopDependenceAnalyzer, LoopInvariantProofChecker, LoopTransformationValidator, LoopUnrollingPlanner, LoopFusionValidator, LoopTilingPlanner, ControlFlowEquivalenceChecker, TerminationPreservationChecker, ConcurrencySemanticsAuditor, HappensBeforeValidator, SIMDLegalityChecker, DataLayoutCompatibilityChecker, GraphFusionAnalyzer, BufferEliminationValidator, CommonSubexpressionAuditor, DeadComputationEliminator, AlgorithmClassComparator, WorstCaseComplexityAnalyzer, AmortizedCostAnalyzer, TranslationValidationAdapter, SymbolicExecutionAdapter, SMTProofAdapter, BoundedVerificationController, ProofObligationRegistry, ProofArtifactStore, CounterexampleMinimizer, DifferentialTestRunner, ExhaustiveFiniteDomainChecker, ApproximateEquivalencePolicy, NumericalErrorBoundAnalyzer, BenchmarkHarness, WarmupController, LatencyDistributionAnalyzer, ThroughputMeasurementEngine, PeakMemoryProfiler, RegressionBenchmarkRegistry, HardwarePortabilityAuditor, TargetSpecificVariantRegistry, CandidateSelectionPolicy, DeterministicOptimizationScheduler, OptimizationReplayController, ResourceBudgetController, SearchCompletenessAdjudicator, OptimizationProvenanceGraph, DependentProofInvalidator, RollbackVersionRegistry, HumanApprovalGate, OptimizationStatusAdjudicator, OptimizationReportBuilder, ProofStatusAuditor, CostModelCalibrationEngine.

**Обязательные контракты:** эквивалентность отделена от refinement; неподтверждённые правила не объединяют классы; bounded validation не называется полным доказательством; числовая, память, concurrency и control-flow семантика проверяются отдельно; saturation ограничено бюджетом; модель стоимости отделена от измерений; контрпримеры сохраняются; исходный алгоритм не перезаписывается.

**Связи:** AL-158 (операции и планы), AL-157 (понятия), AL-156/155 (закономерности и причинные ограничения), AL-154 (фальсификация), AL-153 (доказательные маршруты), AL-147/148 (композиция и IR), AL-149 (перенос), AL-151/152 (ревизия и память).

**Зрелость:** L1 specification; 260 процедурных шагов, 110 инвариантов, 50 запланированных экспериментов, 100 проектных компонентов. Реализация и выполнение экспериментов не заявлены.

**Полный протокол:** [52_AL159_EQUIVALENCE_PRESERVING_ALGORITHM_OPTIMIZATION.md](../experiments/52_AL159_EQUIVALENCE_PRESERVING_ALGORITHM_OPTIMIZATION.md).


---

## 79. AL-160: индуктивное открытие вычислительных принципов

**InductiveDiscoveryOfComputationalPrinciples** формирует цикл открытия общих вычислительных закономерностей из типизированных алгоритмов, контрактов, инвариантов и трасс: снимок свидетельств → структурные признаки → конкурирующие гипотезы → формализация → синтез оператора → независимая проверка → контрпримерное уточнение → перенос → оценка новизны и полезности → предложение интеграции.

**100 предлагаемых компонентов:** InductionTaskRegistry, EvidenceSnapshotBuilder, AlgorithmCorpusAdapter, TraceEvidenceAdapter, TypedIRFeatureExtractor, StructuralPatternIndex, SemanticSimilarityGuard, AbstractionLatticeBuilder, CandidatePrincipleGenerator, HypothesisAlternativeStore, PrincipleSignatureRegistry, PrincipleDomainModel, PreconditionsComposer, PostconditionsComposer, InvariantCandidateGenerator, MechanismGraphBuilder, CausalInterventionPlanner, InductionRuleRegistry, GeneralizationBoundaryChecker, TypeGeneralizationChecker, DimensionalAnalysisAdapter, NumericSemanticsAuditor, EffectSemanticsAuditor, StateTransitionModelBuilder, RecurrenceCandidateFinder, BaseCaseValidator, InductiveStepValidator, LoopInvariantSynthesizer, RecursionSchemaExtractor, AlgorithmSketchBuilder, OperatorSchemaCompiler, TypedOperatorContractChecker, CandidateProgramSynthesizer, ExampleConstraintStore, CEGISLoopController, TheorySolverAdapter, SMTConstraintBridge, CounterexampleOracle, CounterexampleFeasibilityChecker, CounterexampleMinimizer, CandidateRefinementEngine, HypothesisVersionGraph, ProofObligationGenerator, ProofStatusRegistry, BoundedModelChecker, SymbolicVerifierAdapter, ExhaustiveDomainChecker, TerminationProofAdapter, ProofArtifactStore, ProofScopeAuditor, CrossDomainTransferMapper, DomainAssumptionComparator, ContextTransferValidator, NegativeTransferRegistry, CausalModelComparator, InterventionResultRecorder, ConfounderChecklist, ComplexityBoundAnalyzer, OperationCounter, MemoryBoundEstimator, ResourceBudgetController, SearchCompletenessAdjudicator, ReproducibilityManifestBuilder, DeterministicReplayRunner, EnvironmentFingerprintStore, NoveltySearchIndex, LiteratureEvidenceRegistry, PrincipleEquivalenceComparator, ClaimPriorityGuard, ExplanationGraphBuilder, PredictivePowerEvaluator, ApplicabilityEvaluator, UtilityCostComparator, ContradictionCoreExtractor, HypothesisBranchManager, EvidenceConflictResolver, KnowledgeStatusAdjudicator, ProvenanceGraphBuilder, PrincipleVersionStore, DependentClaimInvalidator, NegativeResultRegistry, IntegrationProposalBuilder, HumanApprovalGate, SafeSandboxExecutor, RegressionSuitePlanner, RuntimeCompatibilityAuditor, PrincipleReportBuilder, OpenQuestionRegistry, DiscoveryAuditLogger, KnowledgeExportPackager, PrincipleLifecycleController, IncompleteSearchRecorder, AlgorithmCorpusDeduplicator, CandidateConfidenceLedger, AssumptionDependencyGraph, FormalizationCompletenessChecker, EvidenceIndependenceAuditor, PrincipleMigrationPlanner, RollbackController, DiscoveryReplayController.

**Обязательные контракты:** повторяемость не доказывает универсальность; синтаксическое сходство не доказывает семантическое; примеры не заменяют универсальную проверку; CEGIS не гарантирует завершение для произвольного бесконечного пространства; bounded verification имеет точные границы; перенос требует отображения типов и допущений; корреляция не считается причинностью; исчерпание ресурсов возвращает INCOMPLETE; статусы корректности, эмпирической поддержки и полезности независимы; гипотезы, контрпримеры и отрицательные результаты сохраняются; интеграция требует человеческого допуска.

**Связи:** AL-146 (индукция закономерностей), AL-147/148 (композиция и типизированный IR), AL-149 (перенос абстракций), AL-151/152 (опыт и контекстная память), AL-154 (фальсификация), AL-155/156 (причинные механизмы и законы), AL-157/158 (понятия и отношения), AL-159 (эквивалентные формы).

**Зрелость:** L1 specification; 260 процедурных действий, 110 инвариантов, 50 запланированных экспериментов, 100 проектных компонентов. Реализация и выполнение экспериментов не заявлены.

**Полный протокол:** [53_AL160_INDUCTIVE_DISCOVERY_OF_COMPUTATIONAL_PRINCIPLES.md](../experiments/53_AL160_INDUCTIVE_DISCOVERY_OF_COMPUTATIONAL_PRINCIPLES.md).


---

## 80. AL-161: синтез алгоритмов на основе вычислительных принципов

**PrincipleDrivenAlgorithmSynthesis** строит алгоритм из формальной спецификации, применимых принципов AL-160, типизированных операторов AL-158 и доказательных модулей AL-147/148. Поток: Task & Contract → Principle Eligibility → Goal/Proof Graph → Bounded Typed Grammar → Deductive/Inductive/CEGIS Synthesis → Composition Validation → Independent Verification → Resource Evaluation → Explanation & Provenance → Integration Proposal.

**100 предлагаемых компонентов:** SynthesisTaskRegistry, SpecificationNormalizer, RequirementConsistencyChecker, PreconditionExtractor, PostconditionDecomposer, ErrorContractBuilder, EffectContractBuilder, PrincipleEligibilityChecker, PrincipleVersionResolver, PrincipleApplicabilityChecker, ProofBoundaryChecker, PrincipleDependencyGraph, SynthesisGoalGraph, SubgoalPlanner, LemmaObligationRegistry, OperatorLibraryAdapter, TypedOperatorSelector, OperatorContractComposer, CompositionGraphBuilder, CompositionTypeChecker, EffectOrderPlanner, ControlFlowSynthesizer, BranchConditionDeriver, LoopSchemaBuilder, RecursionSchemaBuilder, TerminationConditionSynthesizer, StateModelBuilder, InvariantCandidateDeriver, InvariantInitializationChecker, InvariantPreservationChecker, DataStructureSelector, DataStructureContractRegistry, AlgorithmGrammarRegistry, GrammarScopeController, CandidateSpaceEstimator, CandidateEnumerator, CandidateRanker, MultiCandidateStore, ConstraintEncoder, SMTBackendAdapter, ModelExtractor, DeductiveDerivationEngine, ConstructiveProofExtractor, ProofCarryingProgramBuilder, InductiveSynthesisEngine, CEGISController, CounterexampleValidator, CounterexampleMinimizer, CandidateRefinementEngine, SearchBudgetController, SearchCompletenessAdjudicator, ProgramSketchBuilder, AlgorithmPlanCompiler, TypedIRGenerator, ControlFlowGraphGenerator, DataFlowGraphGenerator, ExceptionPathGenerator, EffectTraceBuilder, MemoryOwnershipAuditor, NumericSemanticsChecker, DimensionalTypeChecker, ComplexityContractBuilder, ResourceBoundChecker, TerminationProofAdapter, PartialCorrectnessVerifier, TotalCorrectnessVerifier, EquivalenceVerifier, RefinementVerifier, TranslationValidationAdapter, IndependentParser, IndependentTypeChecker, ProofKernelAdapter, DifferentialTestRunner, BoundaryCaseGenerator, PropertyTestAdapter, DeterministicReplayEngine, BackendSelector, BackendCompatibilityChecker, PlatformSemanticsRegistry, CPUCostEstimator, MemoryCostEstimator, BenchmarkHarness, ParetoCandidateSelector, OptimizationRuleAdapter, RewriteValidationGate, ExplanationTreeBuilder, PrincipleTraceLinker, RejectedCandidateRegistry, SynthesisProvenanceGraph, ImmutableArtifactStore, SynthesisVersionManager, RollbackManager, SafeSandboxExecutor, ExternalEffectGate, HumanApprovalGate, RegressionSuiteBuilder, IntegrationProposalBuilder, SynthesisStatusAdjudicator, ProofScopeReporter, IncompleteSynthesisRecorder.

**Обязательные контракты:** принцип применяется только в доказанной области и при выполнении предпосылок; композиция проверяет промежуточные типы, предусловия, постусловия и эффекты; примеры не заменяют доказательство; синтезатор отделён от независимого верификатора; частичная корректность отделена от полной; терминация доказывается отдельно; UNKNOWN и исчерпание бюджета не трактуются как успех; оптимизация выполняется только после проверки корректности; ресурсные оценки отделены от измерений; каждый шаг имеет происхождение; внешнее исполнение и интеграция требуют отдельного допуска.

**Связи:** AL-147 (композиционный синтез), AL-148 (типизированный IR), AL-149 (перенос абстракций), AL-154 (контрпримеры), AL-157/158 (понятия и операторы), AL-159 (эквивалентные преобразования), AL-160 (индуктивное открытие принципов).

**Зрелость:** L1 specification; 260 процедурных действий, 110 инвариантов, 50 запланированных экспериментов, 100 проектных компонентов. Реализация и эксперименты не заявлены.

**Полный протокол:** [54_AL161_PRINCIPLE_DRIVEN_ALGORITHM_SYNTHESIS.md](../experiments/54_AL161_PRINCIPLE_DRIVEN_ALGORITHM_SYNTHESIS.md).


---

## 81. AL-162: иерархическое доказательное планирование вычислений

**HierarchicalProofAwareComputationPlanning** строит версионированный граф от формальной цели к примитивным типизированным операциям. Каждый узел связан с требованиями, предусловиями, постусловиями, эффектами и доказательными обязательствами; граф учитывает причинные связи, частичный порядок, время и ресурсы. Синтез и независимая проверка разделены. Изменения состояния и контрпримеры запускают локальное перепланирование с инвалидированием зависимых артефактов и сохранением истории.

**Поток:** Goal & Contract → State Snapshot → Hierarchical Decomposition → Typed Operators → Dependency/Causal Graph → Partial Order → Proof Obligations → Resource/Temporal Constraints → Independent Verification → Safe Proposal → Monitoring → Incremental Replanning.

**100 предлагаемых компонентов:** PlanningTaskRegistry, GoalContractNormalizer, GoalConsistencyChecker, GoalDependencyExtractor, GoalDecomposer, HierarchyMethodRegistry, MethodApplicabilityChecker, TaskNetworkBuilder, PrimitiveTaskRegistry, CompoundTaskRegistry, TaskRefinementEngine, RefinementTraceRecorder, PartialOrderConstraintStore, CausalLinkBuilder, ThreatDetectionEngine, ThreatResolutionPlanner, PreconditionsRegistry, EffectsRegistry, StateTransitionSimulator, StateSnapshotStore, ProofObligationRegistry, ProofDependencyGraph, ProofReuseValidator, ProofScopeChecker, ProofArtifactResolver, ContractCompositionVerifier, InvariantPropagationEngine, WeakestPreconditionPlanner, StrongestPostconditionPlanner, ResourceProfileRegistry, ResourceDemandEstimator, CPUBudgetAllocator, MemoryBudgetAllocator, StorageBudgetAllocator, TimeBudgetAllocator, ResourceConflictDetector, CapacityConstraintSolver, TemporalConstraintNetwork, TemporalConsistencyChecker, CriticalPathAnalyzer, ConcurrencySafetyChecker, ParallelismEligibilityChecker, PlanCostModel, CostModelCalibrationStore, MultiObjectivePlanRanker, FeasibilityFirstSelector, SearchFrontier, DeterministicExpansionScheduler, BranchBudgetController, DepthLimitController, CycleDetector, RecursiveDecompositionGuard, DeadEndAnalyzer, UnsatisfiedPreconditionExplainer, PlanCandidateStore, PlanVersionGraph, PlanDiffEngine, IncrementalReplanner, DependencyInvalidationEngine, CounterexampleToPlanMapper, FailureLocalizationEngine, RecoveryOptionGenerator, RollbackFeasibilityChecker, ReversibilityRegistry, IrreversibleActionGate, ExternalEffectPermissionGate, HumanApprovalGate, ExecutionReadinessChecker, PlanSimulationAdapter, SandboxedPlanRunner, StepResultValidator, RuntimeObservationAdapter, StateDriftDetector, PlanMonitor, DeviationClassifier, ReplanningTriggerController, CheckpointManager, DeterministicReplayController, EvidenceProvenanceGraph, AssumptionLedger, UnknownStatusRegistry, SearchCompletenessAdjudicator, PlanCorrectnessAdjudicator, TerminationStatusChecker, ResourceBoundAuditor, PlanExplanationBuilder, AlternativeComparisonReporter, RejectedPlanRegistry, NegativeResultStore, ImmutablePlanArchive, PlanningAuditLogger, RegressionScenarioBuilder, PlanBenchmarkHarness, HardwareCapabilityAdapter, LowMemoryPlanningMode, CPUOnlyPlanningMode, SafePlanImportValidator, PlanExportPackager, PlanningIntegrationProposal, PlanLifecycleController.

**Обязательные контракты:** AND/OR-декомпозиция сохраняет покрытие требований; метод применим только в доказанной области; UNKNOWN не трактуется как TRUE; каждый лист связан с типизированным оператором или незавершённым статусом; частичный порядок не означает автоматическую безопасность параллельности; causal links защищены от угроз; доказательства привязаны к версиям предпосылок; ресурсные оценки отделены от измерений; исчерпание бюджета возвращает INCOMPLETE; независимый валидатор отделён от планировщика; симуляция не производит внешних эффектов; необратимые действия требуют допуска; перепланирование сохраняет предыдущую версию.

**Связи:** AL-142/143 (цели и выбор), AL-144/145 (объяснение и восстановление), AL-147/148 (композиция и IR), AL-153/154 (доказательства и контрпримеры), AL-158/159 (операторы и оптимизация), AL-160/161 (принципы и синтез).

**Зрелость:** L1 specification; 260 процедурных шагов, 110 инвариантов, 50 запланированных экспериментов, 100 проектных компонентов. Реализация и выполнение экспериментов не заявлены.

**Полный протокол:** [55_AL162_HIERARCHICAL_PROOF_AWARE_COMPUTATION_PLANNING.md](../experiments/55_AL162_HIERARCHICAL_PROOF_AWARE_COMPUTATION_PLANNING.md).


---

## 82. AL-163: структурная аналогия, причинное отображение и управляемый междоменный перенос

**StructuralAnalogyAndGovernedCrossDomainTransfer** реализует специализированный процесс аналогического переноса между source и target domain: поиск исходного случая → независимое построение доменных моделей → сопоставление ролей сущностей и отношений → глобально согласованное отображение → оценка систематичности → проверка типов, размерностей и инвариантов → карта несовпадений → причинное сопоставление → генерация целевых выводов → анализ отрицательного переноса → целевые предусловия → различающие тесты → независимая проверка → регистрация границ применимости → управляемое предложение интеграции.

**20 алгоритмов:** AL163-01 формулирование целевого пробела; AL163-02 retrieval исходных доменов; AL163-03 восстановление source model; AL163-04 независимое построение target model; AL163-05 сопоставление сущностей; AL163-06 сопоставление отношений; AL163-07 глобально согласованное отображение; AL163-08 оценка систематичности; AL163-09 проверка типов/размерностей/инвариантов; AL163-10 карта несовпадений; AL163-11 причинное сопоставление; AL163-12 генерация target inference; AL163-13 анализ negative transfer; AL163-14 целевые предусловия; AL163-15 различающий тест; AL163-16 независимая проверка; AL163-17 разделение analogy и statistical transfer learning; AL163-18 память аналогий; AL163-19 сравнение альтернативных аналогий; AL163-20 governance интеграции.

**Обязательные контракты:** сходство терминов не доказывает тождество ролей; систематичность не доказывает истинность; структурное отображение не доказывает причинность; source и target модели строятся раздельно; несовпадения и непокрытые элементы сохраняются; типы, размерности, инварианты и предпосылки проверяются повторно; альтернативные отображения и причинные модели сохраняются; отрицательный перенос регистрируется; аналогическое отображение отделено от статистического transfer learning; успешность оценивается на независимых target tests и относительно baseline; интеграция требует governance gate.

**Связи:** AL-149 (общие границы переноса), AL-154 (фальсификация), AL-155/156 (причинные модели), AL-160 (индуктивное открытие принципов), AL-161 (синтез), AL-162 (доказательное планирование), AL-132/133/134 (понятия и абстракции), AL-157/158 (отношения и операторы).

**Зрелость:** L1 specification; 20 алгоритмов, 52 инварианта, 40 запланированных экспериментов. Реализация и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-163_STRUCTURAL_ANALOGY_CAUSAL_MAPPING_AND_GOVERNED_CROSS_DOMAIN_TRANSFER.md](00AR-04_AL-AR04-163_STRUCTURAL_ANALOGY_CAUSAL_MAPPING_AND_GOVERNED_CROSS_DOMAIN_TRANSFER.md).


---

## 83. AL-164: восстановление скрытых состояний, оценивание латентной динамики и контроль наблюдаемости

**ObservabilityAwareLatentStateReconstructionAndDynamicEstimation** — специализированный estimator layer для восстановления латентных траекторий по частичным, шумным, нерегулярным и зависимым наблюдениям. Он получает зарегистрированные state/parameter candidates и versioned models, проверяет structural observability, structural identifiability и practical estimability раздельно, сохраняет неразличимые классы, выбирает подходящий estimator, оценивает posterior/interval/feasible set, распространяет неопределённость и передаёт версионируемую оценку AL-136.

**20 алгоритмов:** AL164-01 контракт задачи; AL164-02 фиксация версий; AL164-03 целостность наблюдений; AL164-04 временное покрытие/пропуски; AL164-05 типизация ролей переменных; AL164-06 аудит observation model; AL164-07 структурная наблюдаемость; AL164-08 структурная идентифицируемость; AL164-09 практическая оценимость; AL164-10 классы эквивалентности состояний; AL164-11 выбор оценивателя; AL164-12 реконструкция траектории; AL164-13 мультимодальность; AL164-14 неизвестные воздействия/смена режимов; AL164-15 распространение неопределённости; AL164-16 диагностика несогласованности; AL164-17 предсказательная достаточность; AL164-18 калибровка и независимая оценка; AL164-19 предложение дополнительного наблюдения; AL164-20 передача оценки в world model.

**Граница ответственности:** AL-089/090 анализируют остатки и эквивалентные структуры; AL-091/092 планируют различающие измерения и последовательное evidence; AL-105 описывает информационную достижимость; AL-131 синтезирует гипотезы; AL-136 владеет общей моделью мира. AL-164 не дублирует их: он оценивает состояния по заданным observation/transition contracts и сохраняет границы того, что можно восстановить.

**Ключевые ограничения:** structural observability ≠ practical estimability; local identifiability ≠ global identifiability; filtering ≠ smoothing; posterior estimate ≠ direct observation; predictive sufficiency ≠ физическая интерпретация latent coordinates. Неидентифицируемые состояния сохраняются как equivalence class/feasible set; неизвестные воздействия не поглощаются скрытым состоянием без проверки; оценки имеют provenance, uncertainty, temporal scope и model version.

**Связи:** AL-043–049, AL-055–058, AL-068, AL-089–092, AL-093–096, AL-105, AL-131, AL-136, AL-138, AL-154/155, AL-163.

**Зрелость:** L1 specification; 20 алгоритмов, 57 инвариантов, 40 запланированных экспериментов. Реализация и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-164_OBSERVABILITY_AWARE_LATENT_STATE_RECONSTRUCTION_AND_DYNAMIC_ESTIMATION.md](00AR-04_AL-AR04-164_OBSERVABILITY_AWARE_LATENT_STATE_RECONSTRUCTION_AND_DYNAMIC_ESTIMATION.md).


---

## 84. AL-165: декомпозиция причинной системы на автономные механизмы и проверка их инвариантности между средами

**CausalMechanismModularityAutonomyAndEnvironmentalInvariance** — специализированный mechanism-centric слой. Получает versioned causal graph/SCM и environment registry, декомпозирует модель на типизированные локальные mechanism contracts, разделяет сдвиг распределения причин и сдвиг условного механизма, проверяет локальную инвариантность и автономность, выявляет candidate sparse mechanism shifts, анализирует measurement/selection shifts и сохраняет эквивалентные декомпозиции.

**20 алгоритмов:** AL165-01 постановка задачи; AL165-02 регистрация сред; AL165-03 аудит causal sufficiency и latent confounding; AL165-04 декомпозиция SCM; AL165-05 границы и уровень механизма; AL165-06 разделение cause distribution и mechanism shift; AL165-07 представление механизма; AL165-08 локальная инвариантность; AL165-09 автономность при вмешательстве; AL165-10 анализ ICM; AL165-11 sparse mechanism shifts; AL165-12 parameter vs structural change; AL165-13 режимно-зависимые механизмы; AL165-14 межмеханизменные зависимости; AL165-15 локальная заменяемость; AL165-16 measurement/selection artifacts; AL165-17 environment-level holdout; AL165-18 эквивалентные декомпозиции; AL165-19 различающие испытания; AL165-20 versioned handoff/governance.

**Граница ответственности:** AL-155 остаётся владельцем causal graph, SCM, estimands и intervention semantics; AL-156 — общих закономерностей и инвариантов; AL-136 — общей world model. AL-165 не повторяет causal discovery и не объявляет ICM универсальным законом: он исследует локальную автономность/инвариантность механизмов в явно заданных средах и контрактах.

**Ключевые ограничения:** cause distribution shift ≠ mechanism shift; стабильный conditional predictor ≠ доказанный полный causal graph; неотвержение инвариантности ≠ её доказательство; local intervention может иметь off-target effects; causal sufficiency не предполагается по умолчанию; sparse mechanism shift — гипотеза, не универсальный факт; эквивалентные декомпозиции сохраняются.

**Связи:** AL-089/090, AL-091/092, AL-105, AL-131, AL-136, AL-138, AL-154/155/156, AL-163/164.

**Зрелость:** L1 specification; 20 алгоритмов, 59 инвариантов, 40 запланированных экспериментов. Реализация и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-165_CAUSAL_MECHANISM_MODULARITY_AUTONOMY_AND_ENVIRONMENTAL_INVARIANCE.md](00AR-04_AL-AR04-165_CAUSAL_MECHANISM_MODULARITY_AUTONOMY_AND_ENVIRONMENTAL_INVARIANCE.md).

---

## 85. AL-166: многошкальное временное причинное восстановление и идентификация с учётом дискретизации

**MultiscaleTemporalCausalReconstructionAndSamplingAwareIdentification** — специализированный temporal measurement layer. Он не дублирует алгоритм 47 по восстановлению feedback loops, AL-155 по SCM/causal discovery, AL-164 по latent-state estimation и AL-165 по mechanism invariance. AL-166 устанавливает, какие временные утверждения вообще разрешимы при фактической схеме регистрации: clocks, offsets/drift, process/observation/ingestion time, sensor/transport/filter latency, точечные и интервальные измерения, sampling rate, aliasing, temporal aggregation, multi-rate alignment, irregular/event-triggered sampling, time-scale separation и temporal identifiability.

**20 алгоритмов:** AL166-01 постановка задачи временной причинной разрешимости; AL166-02 реестр каналов и часов; AL166-03 разделение времени процесса/наблюдения/доставки; AL166-04 оценка смещения и дрейфа часов; AL166-05 декомпозиция измерительной задержки; AL166-06 классификация семантики временного измерения; AL166-07 обнаружение алиасинга и недостаточной частоты; AL166-08 аудит временной агрегации; AL166-09 разрешимость причинного порядка; AL166-10 сопоставление многочастотных рядов; AL166-11 анализ нерегулярной/событийной выборки; AL166-12 разделение временных масштабов; AL166-13 выявление смешения режимов; AL166-14 чувствительность к временной сетке; AL166-15 временная идентифицируемость; AL166-16 ограниченная проверка predictive direction; AL166-17 проектирование различающего измерения; AL166-18 временная сопоставимость сред; AL166-19 сборка TemporalCausalModelManifest; AL166-20 управляемая передача и запрет ложной причинной уверенности.

**Обязательные контракты:** исходные временные метки неизменяемы; process-time, observation-time и ingestion-time разделены; clock offset/drift и задержки измерительного тракта разделены; агрегат не считается точечным измерением; upsampling не создаёт информацию; downsampling/aggregation требуют аудита потерь; multi-rate alignment сохраняет lineage; aliasing и недостаточная частота могут сделать причинный порядок неразрешимым; temporal precedence и predictive direction не равны causal effect; Granger-подобный результат не является универсальным causal oracle; UNKNOWN/UNRESOLVED не превращаются в FALSE; equivalence classes сохраняются; temporal holdout защищён от leakage; предложения дополнительных измерений не запускают оборудование.

**Связи:** алгоритм 47; AL-135, AL-140, AL-141, AL-149, AL-155, AL-164, AL-165; AL-091/092 (различающие измерения), AL-128 (ресурсный бюджет), AL-130/111 (provenance/replay), AL-136 (world model).

**Зрелость:** L1 specification; 20 алгоритмов, 55 инвариантов, 40 запланированных экспериментов. Реализация и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-166_MULTISCALE_TEMPORAL_CAUSAL_RECONSTRUCTION_AND_SAMPLING_AWARE_IDENTIFICATION.md](00AR-04_AL-AR04-166_MULTISCALE_TEMPORAL_CAUSAL_RECONSTRUCTION_AND_SAMPLING_AWARE_IDENTIFICATION.md).

---

## 86. AL-167: многоуровневая причинная эмерджентность и проверка межмасштабных механизмов

**MultilevelCausalEmergenceAndCrossScaleMechanismValidation** строит и сравнивает причинные описания одной системы на микро-, мезо-, макро- и системном уровнях. Он исследует coarse-graining mappings, индуцированную макродинамику, predictive/mechanistic/causal closure, распределение причинного вклада между масштабами, bottom-up и top-down механизмы, межуровневое посредничество, ограничения, перенос и различающие вмешательства. Не предполагает привилегии ни микро-, ни макроуровня.

**20 алгоритмов:** AL167-01 межуровневый причинный вопрос; AL167-02 реестр уровней и границ системы; AL167-03 межуровневые переменные и онтологические соответствия; AL167-04 mapping микро- в макросостояния; AL167-05 альтернативные разбиения и иерархии; AL167-06 композиционная согласованность mappings; AL167-07 микроуровневая причинная модель; AL167-08 индуцированная макродинамика; AL167-09 аудит замыкания и достаточности; AL167-10 сравнение микро/мезо/макромоделей; AL167-11 причинная эффективность по уровням; AL167-12 распределение причинного вклада; AL167-13 межуровневые посредники и ограничения; AL167-14 проверка нисходящего влияния; AL167-15 проверка восходящего формирования макросвойства; AL167-16 взаимодействие и конфликт уровней; AL167-17 инвариантность и перенос; AL167-18 минимальное достаточное многоуровневое описание; AL167-19 различающие эксперименты; AL167-20 dossier и управляемая передача.

**Граница ответственности:** AL-155 владеет общей SCM/intervention semantics; AL-156 — инвариантами и законами; AL-157 — понятиями и абстракцией; AL-163 — аналогией и междоменным переносом; AL-164 — латентными состояниями; AL-165 — локальной автономностью механизмов; AL-166 — временной разрешимостью. AL-167 специализируется на причинной семантике переходов между масштабами. AL-136 получает versioned dossier, а не автоматическое изменение world model.

**Обязательные контракты:** уровень относителен к задаче и границам системы; part-of не означает cause-of; mapping версионируется; потери coarse-graining перечисляются; predictive closure ≠ mechanistic/causal closure; induced macro dynamics проверяется на memory/Markov property; causal metrics имеют явное intervention distribution; EI не является универсальной мерой; причинный вклад оценивается по всему проверенному scale path, а не только по одному максимуму; top-down influence имеет операциональную реализацию; один физический акт не учитывается повторно на разных уровнях; неопределённые mappings сохраняются как equivalence classes; сложность и энтропия не доказывают эмерджентность; поиск ограничен CPU/RAM budget; реальные вмешательства требуют отдельного human approval.

**Зрелость:** L1 specification; 20 алгоритмов, 62 инварианта, 40 запланированных экспериментов. Реализация и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-167_MULTILEVEL_CAUSAL_EMERGENCE_AND_CROSS_SCALE_MECHANISM_VALIDATION.md](00AR-04_AL-AR04-167_MULTILEVEL_CAUSAL_EMERGENCE_AND_CROSS_SCALE_MECHANISM_VALIDATION.md).


---

## 87. AL-168: причинно-композиционный перенос знаний и проверка аналогий

**CausalCompositionalTransferAndAnalogyValidation** принимает mappings структурной аналогии, типизированные понятия, проверенные локальные механизмы и межуровневые ограничения, после чего строит и проверяет композиции механизмов для целевого домена. Его предмет — не поиск поверхностного сходства, а проверка совместимости механизмных контрактов, предусловий/постусловий, порядка операций, взаимодействий, отрицательного переноса и holdout-композиций.

**18 процедур:** AL168-01 постановка задачи переноса; AL168-02 разложение ситуаций; AL168-03 пространство аналогических соответствий; AL168-04 инварианты и контекстные свойства; AL168-05 нормализация механизма в контракт; AL168-06 совместимость интерфейсов; AL168-07 граф композиции; AL168-08 некоммутативность и порядок; AL168-09 взаимодействия механизмов; AL168-10 синтез композиции; AL168-11 различающие предсказания; AL168-12 контрпримеры и отрицательный перенос; AL168-13 holdout-композиции; AL168-14 проверка переноса; AL168-15 границы применимости; AL168-16 калибровка уверенности; AL168-17 регистрация и обновление библиотеки; AL168-18 безопасное применение и governance handoff.

**Граница ответственности:** AL-157 владеет понятийной и композиционной абстракцией; AL-163 — структурной аналогией и междоменным mapping; AL-165 — проверкой инвариантности локальных механизмов; AL-167 — причинной семантикой между масштабами. AL-168 не заменяет эти алгоритмы: он соединяет их выходы в типизированную причинную композицию и проверяет её собственными holdout-тестами. Исходные механизмы не изменяются; композиция регистрируется как отдельная версионируемая сущность.

**Обязательные контракты:** сходство не равно причинному соответствию; unknown не равно invariant; каждый механизм имеет входы, предусловия, эффекты, постусловия, побочные эффекты и failure modes; интерфейсы проверяются по типам, единицам и временным/пространственным системам; порядок операций не переставляется без проверки; композиция получает собственный evidence status; negative transfer сохраняется; holdout-композиции защищаются от leakage; неподтверждённая область не считается подтверждённой; изменение зависимости требует повторной валидации; внешнее действие требует отдельного governance gate.

**Зрелость:** L1 specification; 18 процедур, 22 инварианта, 24 запланированных эксперимента. Реализация, выполнение экспериментов и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-168_CAUSAL_COMPOSITIONAL_TRANSFER_AND_ANALOGY_VALIDATION.md](00AR-04_AL-AR04-168_CAUSAL_COMPOSITIONAL_TRANSFER_AND_ANALOGY_VALIDATION.md).


---

## 88. AL-169: реконструкция опыта, контролируемое воспроизведение и обнаружение процедур

**ExperienceReconstructionReplayAndProcedureDiscovery** принимает неизменяемые эпизодические записи, строит трассы событий, создаёт реконструкции с явной неопределённостью, воспроизводит эпизоды на зафиксированных версиях алгоритмов и моделей, исследует контрфактические ветви и извлекает кандидатов повторяющихся процедур.

**22 процедуры:** AL169-01 приём и фиксация эпизода; AL169-02 сегментация потока; AL169-03 построение трассы; AL169-04 разделение наблюдения/вывода/неизвестного; AL169-05 восстановление пропусков; AL169-06 реконструкция эпизода; AL169-07 exact replay; AL169-08 replay на модели мира; AL169-09 значимые фрагменты опыта; AL169-10 приоритизированное планирование replay; AL169-11 повторяющиеся процедурные фрагменты; AL169-12 извлечение предусловий/постусловий; AL169-13 контрфактическое ветвление; AL169-14 генеративное воспроизведение; AL169-15 сравнение реконструкций; AL169-16 ошибки предсказания; AL169-17 схемы опыта; AL169-18 обнаружение процедур; AL169-19 консолидация производных знаний; AL169-20 управление памятью; AL169-21 защита оценки от утечек; AL169-22 безопасность симуляции и применение.

**Граница ответственности:** AL-169 владеет трассировкой, реконструкцией и воспроизведением эпизодов, а также извлечением процедурных кандидатов. Причинную идентификацию передаёт AL-155, механизмную проверку — AL-149, понятия — AL-157, аналогии — AL-163, инвариантность — AL-165, межуровневые связи — AL-167, композиционный перенос — AL-168. Исходные эпизоды неизменяемы; производные реконструкции и симуляции версионируются отдельно.

**Обязательные контракты:** наблюдаемое не смешивается с выведенным; неизвестное не подменяется догадкой; временной порядок не доказывает причинность; альтернативные реконструкции сохраняются; counterfactual branches не меняют фактическую историю; generated replay маркируется SIMULATED; симуляция не подтверждает собственную модель; кандидаты процедур требуют независимых holdout-тестов; отрицательные эпизоды и provenance сохраняются; реальные действия проходят отдельный governance gate.

**Зрелость:** L1 specification; 22 процедуры, 26 инвариантов, 25 запланированных экспериментов. Реализация, выполнение экспериментов и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-169_EXPERIENCE_RECONSTRUCTION_REPLAY_AND_PROCEDURE_DISCOVERY.md](00AR-04_AL-AR04-169_EXPERIENCE_RECONSTRUCTION_REPLAY_AND_PROCEDURE_DISCOVERY.md).


---

## 89. AL-170: самостоятельное формирование понятий и открытие структур знаний

**AutonomousConceptFormationAndKnowledgeStructureDiscovery** принимает типизированные свидетельства, эпизоды, процедуры, причинные модели и существующие понятия; обнаруживает повторяющиеся конфигурации и отношения; формирует конкурирующие определения; проверяет функции, границы, контрпримеры, иерархии, разделения/слияния и перенос; передаёт версионируемые понятия в общий runtime только с provenance и областью применимости.

**28 процедур:** AL170-01 постановка задачи образования понятия; AL170-02 сбор и фиксация свидетельств; AL170-03 пространство наблюдаемых различий; AL170-04 обнаружение повторяющихся конфигураций; AL170-05 разделение существенных, переменных и случайных признаков; AL170-06 функциональная проверка категории; AL170-07 отношения как основа понятия; AL170-08 обнаружение функциональных ролей; AL170-09 прототипы и распределённые категории; AL170-10 конкурирующие определения; AL170-11 границы и контрпримеры; AL170-12 разделение и слияние понятий; AL170-13 иерархии и альтернативные разбиения; AL170-14 обнаружение новых отношений; AL170-15 контекстные и динамические понятия; AL170-16 композиционное образование понятий; AL170-17 проверка причинной содержательности; AL170-18 композиционная и междоменная устойчивость; AL170-19 количественная оценка качества; AL170-20 независимая валидация и защита от утечки; AL170-21 регистрация и обновление библиотеки; AL170-22 мониторинг дрейфа и откат; AL170-23 управление конфликтами; AL170-24 формирование новых измеряемых величин; AL170-25 поиск понятийных пробелов и запрос данных; AL170-26 передача понятий в рассуждение и планирование; AL170-27 ресурсно-ограниченный поиск; AL170-28 аудит, объяснение и воспроизводимость.

**Граница ответственности:** AL-157 владеет базовой абстракцией и существующим реестром понятий; AL-170 отвечает за открытие кандидатов и проверку новых понятийных структур. AL-169 поставляет эпизоды и процедурные следы; AL-163 — аналогии; AL-155/149 — причинные модели и механизмы; AL-165 — инвариантность; AL-168 — причинно-композиционный перенос; AL-137 — различающие научные эксперименты; AL-136 получает reviewable change set, а не автоматическое изменение модели мира. AL-170 не заменяет перечисленные модули и не образует отдельный разум.

**Обязательные контракты:** кластер не равен понятию; сходство не равно тождеству; корреляция не равна причинности; неизвестное не равно отсутствующему; типичность не равна обязательности; функция не тождественна физическому носителю; контекст входит в определение, если меняет принадлежность; конкурирующие определения сохраняются; split/merge версионируются; контрпримеры не удаляются; holdout защищается от утечки; синтетические данные не подтверждают эмпирическое существование; причинные утверждения проверяются отдельно; композиция и перенос получают собственные тесты; понятия передаются с областью применимости, статусом, provenance и запрещёнными выводами.

**Зрелость:** L1 specification; 28 процедур, 40 инвариантов, 28 запланированных экспериментов. Реализация, выполнение экспериментов и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-170_AUTONOMOUS_CONCEPT_FORMATION_AND_KNOWLEDGE_STRUCTURE_DISCOVERY.md](00AR-04_AL-AR04-170_AUTONOMOUS_CONCEPT_FORMATION_AND_KNOWLEDGE_STRUCTURE_DISCOVERY.md).


---

## 90. AL-171: заземление символов, привязка к референтам и согласование языка с моделью мира

**SymbolGroundingReferentBindingAndWorldAlignment** принимает конкретные употребления слов, формальных обозначений, изображений, жестов, сигналов и команд; разрешает смысл в контексте; связывает его с версией понятия, типизированным референтом и соответствующими перцептивными, измерительными, действенными, документальными или формальными свидетельствами. Проверяет identity resolution, временную/пространственную привязку, межмодальное и межъязыковое согласование, цепочки grounding, контрпримеры и условия отказа.

**28 процедур:** AL171-01 постановка задачи заземления; AL171-02 извлечение исходной символической формы; AL171-03 выделение конкретного употребления; AL171-04 генерация кандидатов смысла; AL171-05 определение семантического типа референта; AL171-06 построение контекстного окна; AL171-07 идентификация конкретного референта; AL171-08 различение идентичности и сходства экземпляров; AL171-09 пространственная и временная привязка; AL171-10 приём мультимодального свидетельства; AL171-11 калибровка и валидность измерительного пути; AL171-12 межмодальное выравнивание; AL171-13 привязка свойств и отношений; AL171-14 привязка событий, действий и процессов; AL171-15 языковые варианты, синонимы и полисемия; AL171-16 указательные и анафорические выражения; AL171-17 метафоры, аналогии и вымышленные объекты; AL171-18 заземление абстрактных и формальных символов; AL171-19 аудит grounding chains; AL171-20 независимость свидетельств; AL171-21 дискриминационные и контрастивные тесты; AL171-22 проверка описания, идентификации и обратной коммуникации; AL171-23 проверка действия и функциональной применимости; AL171-24 калибровка неопределённости и abstention; AL171-25 обнаружение дрейфа значения; AL171-26 разрешение конфликтов; AL171-27 регистрация и интеграция в World Model; AL171-28 ресурсы, аудит и воспроизводимость.

**Граница ответственности:** AL-157 владеет реестром и формированием понятий, включая предусмотренные им PolysemyContextResolver, ContextBranchSelector, ConceptEvidenceGraph и ConceptProvenanceGraph; AL-170 открывает новые понятия и структуры; AL-171 формализует сквозную привязку конкретного употребления к смыслу, версии понятия, референту и grounding evidence. AL-169 поставляет эпизоды; AL-111/130 — provenance; AL-136 получает reviewable change set, а не бесконтрольное обновление World Model. Указанные AL-157 компоненты требуют code audit: наличие в спецификации не доказывает реализацию.

**Обязательные контракты:** symbol form ≠ occurrence ≠ sense ≠ concept ≠ referent ≠ representation ≠ observation ≠ indicator ≠ measurement result; каждый семантический переход имеет тип; одна строка допускает разные senses; разные строки могут относиться к одному референту; сходство не доказывает идентичность; измерение отделено от свойства; модель не тождественна объекту; команда не тождественна выполнению; изображение не тождественно объекту; grounding chain не может подтверждаться циклом символических ссылок; симуляция помечается SIMULATED; provenance не доказывает истинность; неизвестное не подменяется вероятным ответом; неопределённость раскладывается по причинам; статусы и области применимости сохраняются; физическое действие требует отдельного governance approval; при отсутствии сенсорного доступа система не заявляет прямое наблюдение.

**Зрелость:** L1 specification; 28 процедур, 52 инварианта, 32 запланированных эксперимента. Реализация, выполнение экспериментов и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-171_SYMBOL_GROUNDING_REFERENT_BINDING_AND_WORLD_ALIGNMENT.md](00AR-04_AL-AR04-171_SYMBOL_GROUNDING_REFERENT_BINDING_AND_WORLD_ALIGNMENT.md).


---

## 91. AL-172: активное восприятие, запрос информации и управляемое исследование среды

**ActivePerceptionInformationSeekingAndEnvironmentInquiry** принимает конкретный information need из общего Working State, находит недостающие свидетельства, формирует допустимые варианты их получения, прогнозирует результаты, оценивает EIG и VOI, стоимость, риск и learning progress, выбирает и выполняет разрешённое действие, проверяет фактическое наблюдение и аудитирует различие ожидаемой и реализованной пользы.

**32 процедуры:** AL172-01 регистрация информационной потребности; AL172-02 сбор текущего состояния знания; AL172-03 декомпозиция информационного пробела; AL172-04 определение класса требуемого свидетельства; AL172-05 генерация acquisition actions; AL172-06 проверка доступности и полномочий; AL172-07 прогноз возможных наблюдений; AL172-08 оценка expected information gain; AL172-09 оценка decision value; AL172-10 learning progress и исследовательская ценность; AL172-11 стоимость, риск и обратимость; AL172-12 набор допустимых действий; AL172-13 выбор действия по ценности и ограничениям; AL172-14 последовательность наблюдений; AL172-15 baseline и проверка качества плана; AL172-16 утверждение и выполнение запроса; AL172-17 приём и проверка наблюдения; AL172-18 обновление belief state; AL172-19 realized information gain и prediction error; AL172-20 обучение модели выбора действий; AL172-21 активное разрешение grounding gap; AL172-22 исследование геометрии и физического объекта; AL172-23 активная проверка документов/цифровых источников; AL172-24 получение экспертного/пользовательского уточнения; AL172-25 повторное и независимое наблюдение; AL172-26 отрицательные и неожиданные наблюдения; AL172-27 повторные запросы и saturation; AL172-28 отложенное, пассивное и непрерывное наблюдение; AL172-29 работа при ограниченном бюджете; AL172-30 безопасность и governance gate; AL172-31 передача свидетельств и обновление памяти; AL172-32 аудит ценности и завершение.

**Граница ответственности:** AL-172 управляет приобретением новых свидетельств; AL-171 проверяет смысл/референт и grounding, AL-169 хранит эпизоды и trace, AL-137 управляет научным экспериментальным протоколом, AL-155/149 — причинной проверкой, AL-128 — ресурсным бюджетом, AL-136 получает versioned change proposal. AL-172 не заменяет эти модули и не создаёт отдельную когнитивную идентичность.

**Обязательные контракты:** информационная потребность относится к задаче или разрешённой цели обучения; EIG ≠ VOI; novelty ≠ usefulness; surprise ≠ learning; predicted gain ≠ realized gain; стоимость и риск оцениваются до действия и проверяются после; недопустимое действие блокируется независимо от ценности; активный выбор меняет последующее свидетельство и сравнивается с passive/random/simple baselines; источники группируются по происхождению; коррелированные наблюдения не считаются независимыми; команда не равна выполнению; отсутствие наблюдения не равно наблюдению отсутствия; action outcome сохраняется неизменно; бюджетное завершение даёт INCOMPLETE, не REJECTED; запросы к человеку не обходят согласие/отказ; физические и цифровые действия проходят governance; EIG estimates калибруются по фактическим результатам; незакрытые пробелы остаются видимыми.

**Зрелость:** L1 specification; 32 процедуры, 62 инварианта, 32 запланированных эксперимента. Реализация, выполнение экспериментов и независимая валидация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-172_ACTIVE_PERCEPTION_INFORMATION_SEEKING_AND_ENVIRONMENT_INQUIRY.md](00AR-04_AL-AR04-172_ACTIVE_PERCEPTION_INFORMATION_SEEKING_AND_ENVIRONMENT_INQUIRY.md).


---

## 92. AL-173: идентификация и калибровка воплощения, сенсомоторных отображений и инструментальных цепочек

**EmbodimentSensorimotorMappingIdentificationAndCalibration** создаёт и поддерживает версионируемую модель конкретного носителя, его датчиков, приводов, звеньев, передач и инструментов. Идентифицирует и калибрует связи между command schema, фактически принятым управляющим сигналом, исполнительным трактом, состоянием тела/инструмента и возвращаемыми сенсорными данными. Формирует forward/inverse mapping candidates, validity envelopes, sensorimotor residuals и предложения управляемого пересмотра конфигурации.

**35 процедур:** AL173-01 регистрация экземпляра воплощения; AL173-02 инвентаризация звеньев, соединений и степеней свободы; AL173-03 инвентаризация исполнительных каналов; AL173-04 инвентаризация сенсорных каналов и измеряемых величин; AL173-05 сопоставление команд, датчиков, приводов и звеньев; AL173-06 проверка физической сборки и крепления; AL173-07 проверка систем координат и преобразований; AL173-08 проверка качества и калибровки сенсоров; AL173-09 проверка семантики команд; AL173-10 геометрическая и статическая калибровка; AL173-11 диагностика исполнительной характеристики без движения; AL173-12 безопасное возбуждение для system identification; AL173-13 статическая характеристика привода и передачи; AL173-14 динамическая идентификация исполнительного тракта; AL173-15 люфт, гистерезис, упругость и трение; AL173-16 нагрузочная и тепловая зависимость; AL173-17 разделение проприоцептивных и экстероцептивных каналов; AL173-18 модель состояния носителя; AL173-19 forward sensorimotor mapping; AL173-20 inverse sensorimotor mapping; AL173-21 тактильные, силовые и контактные отображения; AL173-22 включение инструмента в модель воплощения; AL173-23 обновление mapping по prediction residuals; AL173-24 разделение коррекции, адаптации и повторной калибровки; AL173-25 обнаружение дрейфа; AL173-26 инвалидизация после смены конфигурации; AL173-27 перенос mapping между носителями; AL173-28 сопоставление симуляционного и физического воплощения; AL173-29 observability/identifiability audit; AL173-30 межканальные конфликты и причинная локализация; AL173-31 readiness audit для потребителей; AL173-32 безопасность calibration campaigns; AL173-33 ресурсно-ограниченная калибровка; AL173-34 versioning и governed update; AL173-35 полный аудит и воспроизводимость.

**Граница ответственности:** AL-173 не дублирует 00Q/00V и AL-141 (движение, регуляторы, execution/feedback), AL-127 (affordances), AL-128 (внешние переходы и последствия), AL-126/139 (пространственные модели) и AL-142 (обучение из опыта). AL-173 владеет калибровкой и идентификацией локальных соответствий в цепочке «команда → исполнительный тракт → тело/инструмент → физическое состояние → сенсорный отклик». Потребители получают versioned mapping/evidence; команды и физическое исполнение остаются у AL-141 и исполнительного контура. AL-108/136 остаётся владельцем World State.

**Обязательные контракты:** номинальные характеристики ≠ measured calibration; command ≠ accepted signal ≠ realized actuation ≠ physical outcome; sensor value ≠ ground truth; proprioceptive, exteroceptive, tactile, derived and predicted channels не смешиваются; frames/units/time references проверяются; геометрическая, статическая и динамическая калибровка раздельны; calibration ≠ controller tuning ≠ adaptation ≠ learning; forward/inverse mapping имеют собственные типы и могут быть неединственными; validity envelope обязателен; backlash, hysteresis, friction, compliance, saturation, delay и load dependence не скрываются средним параметром; сенсор/привод/инструмент/прошивка/монтаж имеют версии; смена конфигурации запускает impact analysis и revalidation; безопасное возбуждение имеет отдельные approval/safety gates; неизвестное/неидентифицируемое остаётся UNKNOWN/NOT_IDENTIFIABLE; симуляционные параметры не сертифицируют физическую систему; перенос между носителями не копирует actuator-space команды; успешная калибровка одного канала не сертифицирует всё воплощение; AL-173 не выдаёт команды и не меняет полномочия.

**Зрелость:** L1 specification; 35 процедур, 60 инвариантов, 35 запланированных экспериментов, 31 выходной артефакт. Реализация, физическая калибровка, независимая репликация и capability certification не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-173_EMBODIMENT_SENSORIMOTOR_MAPPING_IDENTIFICATION_AND_CALIBRATION.md](00AR-04_AL-AR04-173_EMBODIMENT_SENSORIMOTOR_MAPPING_IDENTIFICATION_AND_CALIBRATION.md).


---

## 93. AL-174: тактильное/гаптическое восприятие, контактные состояния и вывод физических свойств объектов

**TactileHapticContactStateAndObjectPropertyInference** преобразует откалиброванные тактильные, силовые, контактные и вибрационные наблюдения в проверяемые ContactState records, contact patches и ObjectProperty hypotheses. Различает контактные режимы, micro-/gross-slip, rolling, impact and intermittent contact; реконструирует локальную геометрию контакта; исследует texture, roughness, friction regime, effective stiffness/compliance, viscoelasticity, load distribution, mass/inertia hypotheses, thermal response and internal-structure hypotheses. Формирует tactile-specific active exploration candidates, но передаёт их AL-172 для выбора/оценки/разрешения, а исполнение остаётся у AL-141/00Q.

**32 процедуры:** AL174-01 постановка задачи контактного восприятия; AL174-02 готовность сенсоров и калибровок; AL174-03 контактное окно и временная сегментация; AL174-04 контактный patch и топология; AL174-05 сила и contact wrench; AL174-06 касание против устойчивого контакта; AL174-07 идентификация контактного режима; AL174-08 onset микро- и макроскольжения; AL174-09 устойчивость сцепления и friction hypothesis; AL174-10 динамические вибрационные сигнатуры; AL174-11 текстура и направленность; AL174-12 ребро, угол и кривизна; AL174-13 эффективная жёсткость и податливость; AL174-14 вязкоупругость, релаксация и damping; AL174-15 распределение нагрузки и центр массы; AL174-16 масса и инерция; AL174-17 температурный и тепловой отклик; AL174-18 материальная категория; AL174-19 внутренняя структура/содержимое; AL174-20 тактильная реконструкция локальной геометрии; AL174-21 активные тактильные примитивы; AL174-22 различающее исследование; AL174-23 мультимодальное сопоставление; AL174-24 анизотропия и направленность; AL174-25 неоднородность и границы материалов; AL174-26 деформация, повреждение и изменение состояния; AL174-27 стимул против сенсорной адаптации; AL174-28 uncertainty/abstention; AL174-29 перенос между сенсорами и носителями; AL174-30 качество данных и защита от корреляционных ошибок; AL174-31 передача знаний потребителям; AL174-32 ресурсы, аудит и воспроизводимость.

**Граница ответственности:** AL-114 предоставляет базовые тактильные признаки/сенсорную трансдукцию; AL-173 — калибровку sensor/actuator channels; AL-174 — inference contact modes and object properties. 00Q/AL-141 управляют контактом и исполнением; AL-127 проверяет affordance and safety; AL-128 моделирует внешние последствия; AL-172 выбирает следующий общий information-acquisition action; AL-126/139 владеют пространственной геометрией; AL-136 остаётся владельцем World State. AL-174 не дублирует эти функции и не выдаёт команды.

**Обязательные контракты:** raw signal ≠ contact state ≠ object property; contact patch ≠ полная поверхность; no detected slip ≠ доказательство отсутствия slip вне detection limits; normal/shear forces имеют отдельные frames/units; texture descriptor ≠ метрологический Ra/Rz; friction coefficient зависит от пары поверхностей и режима; effective stiffness ≠ intrinsic material modulus; mass ≠ weight ≠ inertia; temperature ≠ thermal conductivity; vibration signature не доказывает конкретную внутреннюю структуру; material hypothesis ≠ химический анализ; sensor/calibration/force/speed/angle/load/time/context сохраняются; активное касание проходит AL-172/127/141/governance; повреждение объекта и изменения контакта фиксируются; UNKNOWN/NOT_IDENTIFIABLE/OPEN_SET/ABSTAIN — допустимые результаты; физические свойства и контактные гипотезы имеют applicability envelope.

**Зрелость:** L1 specification; 32 процедуры, 60 инвариантов, 36 запланированных экспериментов, 33 выходных артефакта. Реализация, испытания, capability certification and independent replication не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-174_TACTILE_HAPTIC_CONTACT_STATE_AND_OBJECT_PROPERTY_INFERENCE.md](00AR-04_AL-AR04-174_TACTILE_HAPTIC_CONTACT_STATE_AND_OBJECT_PROPERTY_INFERENCE.md).


---

## 94. AL-175: контактно-опосредованные переходы состояний объектов и атрибуция результатов взаимодействия

**ContactMediatedObjectStateTransitionsAndInteractionAttribution** строит объектно-центрированный временной граф взаимодействия: конкретные объекты/части/инструменты, их версии состояния, контактные пары, контактные события, контактную топологию, state deltas и потенциальные прямые/опосредованные пути изменения. Связывает граф с физическими моделями AL-140, тактильными свидетельствами AL-174, calibration dependencies AL-173, action traces AL-141/00Q и опытными эпизодами AL-169/142. Не реализует второй physical solver, не управляет приводами и не объявляет причинность только по последовательности контактов.

**32 процедуры:** AL175-01 постановка задачи взаимодействия; AL175-02 регистрация объектов и идентичности; AL175-03 исходные объектные состояния; AL175-04 командная и исполнительная история; AL175-05 синхронизация наблюдений; AL175-06 контактные пары; AL175-07 сегментация контактных событий; AL175-08 Contact Topology snapshots; AL175-09 временной граф событий; AL175-10 object state deltas; AL175-11 отделение движения объекта от наблюдателя; AL175-12 прямые/опосредованные/параллельные эффекты; AL175-13 одновременные многосторонние контакты; AL175-14 физический перенос величин и объектные изменения; AL175-15 цепочки передачи воздействия; AL175-16 контактно-индуцированные изменения; AL175-17 Interaction Closure and Settling; AL175-18 сверка физической модели и графа; AL175-19 сборка CM-OSTG; AL175-20 прогноз графа; AL175-21 проверка по фактическому исходу; AL175-22 неполные графы и отсутствующие взаимодействия; AL175-23 атрибуция смешанных причин; AL175-24 объектно-центрированные переходные закономерности; AL175-25 композиция цепей и сложных взаимодействий; AL175-26 перенос на другой объект/инструмент/носитель; AL175-27 деформируемые и составные объекты; AL175-28 внешние возмущения; AL175-29 физическая правдоподобность и целостность графа; AL175-30 governed graph update; AL175-31 ресурсно-ограниченная инкрементальная сборка; AL175-32 аудит и воспроизводимость.

**Граница ответственности:** AL-140/136 владеют физическими законами, contact solvers, моделями динамики и идентификацией физических параметров; AL-174 — тактильными признаками и гипотезами свойств объекта; AL-173 — калибровкой сенсомоторных цепей; AL-141/00Q — движением, исполнением и feedback; AL-172 — выбором дополнительного наблюдения; AL-142/169 — learning from experience and episode storage; AL-135/149/155 — составной и причинной идентификацией. AL-175 создаёт специализированный граф, связывающий контактные события с переходами состояния конкретных объектов и атрибуцией результата. Он не заменяет владельцев этих функций.

**Обязательные контракты:** object identity ≠ object state; команда ≠ исполнение ≠ контакт; близость ≠ контакт; контакт ≠ причинная роль; temporal order ≠ causal identification; contact topology is time-varying; overlapping events сохраняют частичный порядок; direct/mediated effects разделяются; наблюдатель отделяется от объекта; state deltas требуют согласованных fields/frames/units/timebases; missing ≠ zero; measured/estimated/derived/predicted/simulated типы не смешиваются; физические балансы проверяются AL-140; graph cannot repair physical inconsistencies; неизвестные/неидентифицируемые пути сохраняются; конечное состояние не подтверждает промежуточную последовательность; причинная атрибуция требует отдельного основания; перенос требует target validation; симуляция не становится наблюдением; граф версионируется и обновляется по governance.

**Зрелость:** L1 specification; 32 процедуры, 60 инвариантов, 37 запланированных экспериментов, 30 выходных артефактов. Реализация, испытания и независимая репликация не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-175_CONTACT_MEDIATED_OBJECT_STATE_TRANSITIONS_AND_INTERACTION_ATTRIBUTION.md](00AR-04_AL-AR04-175_CONTACT_MEDIATED_OBJECT_STATE_TRANSITIONS_AND_INTERACTION_ATTRIBUTION.md).


## 95. AL-176: online Bayesian change-point detection и posterior run-length

**BayesianOnlineChangePointDetectionRunLengthBeliefAndRegimeTransitionMonitoring** обрабатывает последовательный поток наблюдений и поддерживает posterior distribution по возможной длине текущего статистического режима. Для каждого наблюдения обновляет predictive likelihood каждой run-length гипотезы, учитывает hazard, разделяет reset и growth transitions, нормирует состояние и возвращает current-boundary probability, recent-change probability, MAP run length, entropy и predictive log evidence. Результат — CandidateRegimeChange, а не причинное или семантическое объяснение.

**62 процедурных шага:** регистрация потока; temporal/schema validation; выбор observation model; регистрация hazard; prior duration assumptions; инициализация первого sample; predictive likelihood по run hypotheses; reset predictive likelihood нового сегмента; reset transition; growth transition; отдельные sufficient statistics; log-domain normalization; posterior integrity; current-boundary probability; recent-change posterior; MAP run length; posterior entropy; predictive evidence; missingness handling; out-of-order handling; calibration status; candidate generation; false-alarm policy; sequential multiple-testing boundary; outlier/contamination warning; model adequacy status; deterministic replay; typed handoff; остановка и unresolved states. Полный процесс и все ветви заданы в протоколе.

**Граница ответственности:** AL-130 диагностирует причины расхождения и хранит trace; AL-146 владеет uncertainty/calibration/drift monitoring; AL-149 — temporal semantics и event identity; AL-150 — semantic event segmentation; AL-164 — latent-state reconstruction; AL-166 — sampling/clock/latency/aliasing/time identifiability; AL-123 — model adequacy and misspecification. AL-176 не заменяет эти контуры, не идентифицирует causal mechanism, не подтверждает semantic event и не разрешает внешнее действие.

**Ключевые ограничения:** hazard — prior о длительности сегмента и должен быть обоснован; likelihood имеет явные within-segment assumptions; Gaussian reference model не является robust heavy-tailed или multivariate detector; posterior probability не равна p-value/FDR guarantee; change point ≠ causal change ≠ semantic event boundary; run-length pruning требует учёта отброшенной posterior mass; unpruned reference имеет O(T²) total cost and O(T) state.

**Зрелость:** L1 specification + C++20 reference implementation. 62 процедурных шага, 60 инвариантов, 35 запланированных экспериментов, 10 встроенных проверок. Локальная строгая компиляция и 10/10 внутренних проверок пройдены. GitHub Actions run #1060 собрал AL-176 и выполнил её как четвёртую CTest-цель; все 4/4 CTest targets прошли. Run #1066 после обновления документации также завершился success. Multivariate/robust implementation, production integration, independent replication и реальная калибровка не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-176_BAYESIAN_ONLINE_CHANGE_POINT_DETECTION_RUN_LENGTH_POSTERIOR_AND_REGIME_CHANGE_MONITORING.md](00AR-04_AL-AR04-176_BAYESIAN_ONLINE_CHANGE_POINT_DETECTION_RUN_LENGTH_POSTERIOR_AND_REGIME_CHANGE_MONITORING.md).

**Reference experiment:** [59_AL176_BAYESIAN_ONLINE_CHANGE_POINT_REFERENCE_EXPERIMENT.md](../experiments/59_AL176_BAYESIAN_ONLINE_CHANGE_POINT_REFERENCE_EXPERIMENT.md).




## 96. AL-177: многомерная локализация изменений и анализ зависимостей каналов

**MultivariateChangeLocalizationAndDependencyAwareShiftAttribution** принимает версионированные многоканальные наблюдения и candidate change evidence от AL-176 либо другого явно указанного детектора. Разделяет marginal shifts отдельных каналов, joint-distribution changes, covariance/dependency changes, lagged relationships, measurement-regime changes и shared-source effects. Формирует LocalizationReport с оценкой статистического вклада каналов и групп, неопределённостью, альтернативами, multiplicity policy, provenance audit и unresolved states.

**35 процедур:** AL177-01 регистрация задачи; AL177-02 привязка detector evidence; AL177-03 идентичность потока; AL177-04 временные базы; AL177-05 channel contracts; AL177-06 missingness/quality; AL177-07 derived-feature lineage; AL177-08 measurement-regime audit; AL177-09 baseline window; AL177-10 transition window; AL177-11 post-change window; AL177-12 effective sample support; AL177-13 comparability; AL177-14 freeze analysis plan; AL177-15 marginal baseline summaries; AL177-16 comparison summaries; AL177-17 location changes; AL177-18 scale/shape changes; AL177-19 channel uncertainty; AL177-20 estimator adequacy; AL177-21 valid channel groups; AL177-22 joint-distribution change; AL177-23 covariance/correlation change; AL177-24 conditional dependence; AL177-25 lagged dependence; AL177-26 separation of marginal and dependency evidence; AL177-27 sparse versus distributed localization; AL177-28 shared-source effects; AL177-29 statistical contribution hypotheses; AL177-30 contribution-versus-cause distinction; AL177-31 multiplicity control; AL177-32 localization stability; AL177-33 competing measurement explanations; AL177-34 holdout/replay validation; AL177-35 typed handoff and closure.

**Граница ответственности:** AL-176 обнаруживает candidate change и владеет posterior run-length; AL-177 локализует статистические свидетельства по каналам и зависимостям. AL-130 владеет root-cause diagnosis; AL-146 — uncertainty/calibration/drift monitoring; AL-166/173 — временной и сенсорной метрологией/калибровкой; AL-149/150 — event identity и semantic segmentation; AL-175 — contact-mediated object-state attribution; AL-136/108 остаются владельцами World State. AL-177 не устанавливает причинность по корреляции, не меняет World State и не разрешает внешнее действие.

**Ключевые контракты:** marginal ≠ joint ≠ dependency change; correlation ≠ causation; channel contribution ≠ causal responsibility; missing ≠ zero; measured ≠ derived; shared provenance ≠ independent replication; statistical boundary ≠ semantic event boundary; sensor/calibration/clock/preprocessing change — competing explanation; online report не использует future observations; retrospective revision не переписывает online history; insufficient evidence и unidentifiable — допустимые результаты; multiple testing и post-selection bias явно учитываются; все альтернативы, estimator assumptions и rank instability сохраняются.

**Зрелость:** L1 specification; 35 процедур, 60 инвариантов, 35 запланированных экспериментов. Реализация, испытания, empirical validation и independent replication не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-177_MULTIVARIATE_CHANGE_LOCALIZATION_AND_DEPENDENCY_AWARE_SHIFT_ATTRIBUTION.md](00AR-04_AL-AR04-177_MULTIVARIATE_CHANGE_LOCALIZATION_AND_DEPENDENCY_AWARE_SHIFT_ATTRIBUTION.md).



## 97. AL-200: memory-grounded teaching knowledge retrieval and curriculum assembly

**MemoryGroundedTeachingKnowledgeRetrievalAndCurriculumAssembly** связывает единую Long-Term Memory с педагогическим контуром AL-104. При запросе на обучение формирует типизированный план поиска по memory stores и knowledge graph; извлекает канонические записи, определения, алгоритмы, процедуры, доказательства, источники, примеры, контрпримеры, ограничения и открытые вопросы; проверяет provenance, evidence status, applicability, freshness, permissions, licensing и privacy; сохраняет противоречия и пробелы; строит проверяемый граф понятий и prerequisite relations; собирает TeachingKnowledgePacket и CurriculumProposal с полными canonical references и дополнительными learner-facing representations.

**37 процедур:** AL200-01 регистрация запроса; AL200-02 разрешения и идентичность ученика; AL200-03 цель обучения; AL200-04 разрешённый learner context; AL200-05 глубина и fidelity; AL200-06 scope; AL200-07 memory stores; AL200-08 multi-route query plan; AL200-09 терминология и aliases; AL200-10 retrieval; AL200-11 prerequisites; AL200-12 examples/counterexamples; AL200-13 sources/evidence; AL200-14 retrieval gaps; AL200-15 integrity; AL200-16 provenance; AL200-17 evidence status; AL200-18 applicability через AL-038; AL200-19 freshness через AL-058; AL200-20 permissions/license; AL200-21 contradictions через AL-051; AL200-22 completeness/consistency; AL200-23 concept graph; AL200-24 prerequisite classification; AL200-25 cycles/missing foundations; AL200-26 curriculum route; AL200-27 canonical knowledge layers; AL200-28 learner-facing representations; AL200-29 assessment alignment; AL200-30 packet assembly; AL200-31 independent packet verification; AL200-32 handoff to AL-104; AL200-33 source invalidation; AL200-34 learner evidence ingestion; AL200-35 gap-driven retrieval replanning; AL200-36 curriculum effectiveness/version review; AL200-37 close/archive.

**Контракт владения:** AL-200 не заменяет AL-104. AL-200 готовит memory-grounded knowledge packet и curriculum proposal; AL-104 владеет teaching episode, learner model, explanation, scaffolding, feedback, assessment, autonomy and teaching safety; AL-019 владеет skill/competence acquisition and evidence. AL-074 владеет memory transactions; AL-043/056 retrieval/evidence/graph query; AL-038 applicability; AL-051 conflict mediation; AL-058 freshness. Никакой retrieval rank не доказывает истинность; model recall без provenance остаётся гипотезой; canonical knowledge не заменяется learner-facing summary; missing knowledge остаётся gap; contradiction не скрывается; пакет не доказывает, что человек выучил материал.

**Зрелость:** L1 research-to-engineering specification; 37 процедур, 60 инвариантов, 35 запланированных экспериментов. Реализация, production integration и empirical learning outcomes не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-200_MEMORY_GROUNDED_TEACHING_KNOWLEDGE_RETRIEVAL_AND_CURRICULUM_ASSEMBLY.md](00AR-04_AL-AR04-200_MEMORY_GROUNDED_TEACHING_KNOWLEDGE_RETRIEVAL_AND_CURRICULUM_ASSEMBLY.md).



## 98. AL-201: диагностика ментальной модели ученика и восстановление знаний

**LearnerMentalModelDiagnosisConceptualConflictAndKnowledgeRepair** принимает наблюдения учебного эпизода и строит проверяемые, локальные гипотезы о том, какое представление, отношение, предпосылка, процедура или boundary condition могло породить ответ. Различает случайную ошибку, неверное чтение, терминологическую путаницу, prerequisite gap, процедурную ошибку, неверную причинную модель, категориальную ошибку, чрезмерное обобщение и дефект самого задания. Сохраняет конкурирующие объяснения, подтверждающие и опровергающие свидетельства, зависимость evidence, неопределённость и unresolved states. Выбирает различающий диагностический вопрос; собирает версионируемую карту ментальной модели; предлагает адресную коррекцию; проверяет независимое применение, отложенное удержание, ближний/дальний перенос и границы применимости.

**37 процедур:** AL201-01 регистрация события; AL201-02 provenance/integrity; AL201-03 валидность задания; AL201-04 декомпозиция предметного требования; AL201-05 сопоставление ответа с обязательствами; AL201-06 дерево ошибок; AL201-07 конкурирующие гипотезы; AL201-08 supporting/disconfirming evidence; AL201-09 зависимость свидетельств; AL201-10 неопределённость диагноза; AL201-11 различающий вопрос; AL201-12 ответ без подсказки; AL201-13 контрастное задание; AL201-14 перекрёстная проверка представлений; AL201-15 проверка предпосылок; AL201-16 область применимости; AL201-17 причинная модель; AL201-18 уверенность и калибровка; AL201-19 карта ментальной модели; AL201-20 выбор коррекции; AL201-21 контрастное объяснение; AL201-22 управляемый когнитивный конфликт; AL201-23 обучение на ошибке; AL201-24 самопояснение с опорами; AL201-25 исправленная модель; AL201-26 немедленная проверка; AL201-27 отложенное удержание; AL201-28 ближний/дальний перенос; AL201-29 контрпримеры и границы; AL201-30 обновление гипотез; AL201-31 handoff AL-104; AL201-32 evidence handoff AL-019; AL201-33 learner memory transaction AL-074; AL201-34 рецидив и повторная диагностика; AL201-35 мониторинг побочных эффектов; AL201-36 версионирование/audit; AL201-37 закрытие эпизода.

**Граница ответственности:** AL-200 предоставляет проверенный TeachingKnowledgePacket и prerequisite graph; AL-201 диагностирует локальную модель понимания и обосновывает возможную коррекцию; AL-104 владеет педагогическим эпизодом и принимает решение о teaching action; AL-019 оценивает формирование навыка и компетентности; AL-074 сохраняет learner evidence транзакционно. AL-201 не диагностирует личность, интеллект или медицинские/психологические состояния; единичная ошибка не доказывает misconception; правильный ответ не доказывает устойчивое понимание; немедленная коррекция не доказывает удержание и перенос.

**Ключевые ограничения:** невалидность задания проверяется до диагноза; отсутствие свидетельства ≠ свидетельство отсутствия знания; повторные зависимые ответы не считаются независимой репликацией; learner model локальна, версионируема и оспорима; когнитивный конфликт доброволен и не является универсальной стратегией; ошибочные примеры маркируются; неопределённость и границы подтверждения сохраняются; learner consent, privacy и stop controls обязательны.

**Зрелость:** L1 research-to-engineering specification; 37 процедур, 50 инвариантов, 20 failure/recovery cases, 35 запланированных экспериментов. Реализация, production integration, empirical learning outcomes и independent replication не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-201_LEARNER_MENTAL_MODEL_DIAGNOSIS_CONCEPTUAL_CONFLICT_AND_KNOWLEDGE_REPAIR.md](00AR-04_AL-AR04-201_LEARNER_MENTAL_MODEL_DIAGNOSIS_CONCEPTUAL_CONFLICT_AND_KNOWLEDGE_REPAIR.md).

**Аудит идентификаторов:** в `docs/architecture` обнаружены два файла с идентификатором AL-AR04-200: teaching knowledge retrieval/curriculum assembly и multi-fidelity simulation/active experiment selection. AL-201 не перенумеровывает их автоматически. Конфликт AL-200 требует отдельного согласованного исправления ссылок, истории и карты модулей.



## 99. AL-214: целевое адаптивное планирование учебной траектории и пересмотр маршрута

**TargetConstrainedAdaptiveLearningTrajectoryPlanningAndReplanning** строит версионируемые маршруты от операционализированной цели обучения к проверяемому целевому состоянию. Использует TeachingKnowledgePacket и prerequisite graph из AL-200; learner-state evidence и локальные диагнозы AL-201; teaching episode governance AL-104; competence evidence AL-019; retrieval/forgetting obligations AL-023. Генерирует допустимые route candidates, проверяет prerequisites, ресурсы, доступность, риски, оценивание, retention и transfer; применяет hard constraints до многокритериального сравнения; сохраняет Pareto trade-offs, объяснение выбора, отклонённые альтернативы и условия пересмотра. После каждого учебного события пересчитывает затронутую часть маршрута, сохраняя completed effects и историю версий.

**37 процедур:** AL214-01 регистрация цели; AL214-02 допустимость; AL214-03 критерии; AL214-04 canonical packet; AL214-05 target graph; AL214-06 prerequisite graph; AL214-07 проверка графа; AL214-08 learner snapshot; AL214-09 качество evidence; AL214-10 сверка диагноза; AL214-11 competence evidence; AL214-12 retrieval/forgetting; AL214-13 ограничения ученика; AL214-14 границы планирования; AL214-15 prerequisite closure; AL214-16 альтернативные маршруты; AL214-17 feasibility; AL214-18 учебный риск; AL214-19 ожидаемое свидетельство; AL214-20 диагностическая точка; AL214-21 retrieval/spacing; AL214-22 практика/вариативность; AL214-23 интеграция/проекты; AL214-24 когнитивная и ресурсная нагрузка; AL214-25 route candidates; AL214-26 hard filtering; AL214-27 многокритериальное сравнение; AL214-28 DecisionTrace; AL214-29 согласие ученика; AL214-30 next action; AL214-31 приём результата; AL214-32 residual route; AL214-33 управление отклонениями; AL214-34 изменение цели/условий; AL214-35 retention/transfer; AL214-36 завершение; AL214-37 audit/archive.

**Граница ответственности:** AL-200 владеет извлечением canonical knowledge и curriculum proposal; AL-201 — локальной диагностикой ментальной модели; AL-214 — целевой маршрутизацией и replanning; AL-104 — педагогическим эпизодом и learner-facing teaching decision; AL-019 — подтверждением competence; AL-023 — memory retrieval/spacing; AL-079 — общим планированием и residual-plan mechanics; AL-033 — governance адаптации policy. AL-214 не превращает прогноз ответа в доказательство знания и не использует скрытый scalar reward как единственное основание выбора.

**Ключевые ограничения:** prerequisites и safety являются hard constraints; learner state имеет provenance, scope и uncertainty; отсутствие evidence не равно отсутствию знания; альтернативные маршруты сравниваются многокритериально; learner approval/change/decline обязательны; расписание и интервалы не универсальны; route changes сохраняют завершённые эффекты; mastery/retention/transfer подтверждаются отдельно и только в проверенной области.

**Зрелость:** L1 research-to-engineering specification; 37 процедур, 55 инвариантов, 24 failure/recovery cases, 35 запланированных экспериментов. Реализация и измеренная эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-214_TARGET_CONSTRAINED_ADAPTIVE_LEARNING_TRAJECTORY_PLANNING_AND_REPLANNING.md](00AR-04_AL-AR04-214_TARGET_CONSTRAINED_ADAPTIVE_LEARNING_TRAJECTORY_PLANNING_AND_REPLANNING.md).


**Аудит идентификаторов (2026-12-16):** номер AL-211 уже занят документом `AL-AR04-211_INTERACTION_STRUCTURE_DISCOVERY_ADDITIVITY_SYNERGY_AND_HIGHER_ORDER_REDUCIBILITY.md`. Поэтому спецификация адаптивной учебной траектории перенесена на AL-214; прежний дублирующий файл с номером AL-211 удалён. Номера AL-200 и AL-201 также имеют конкурирующие документы; их переименование и перенаправление ссылок требуют отдельного согласованного аудита.

## 100. AL-215: развитие самостоятельной регуляции обучения и передача управления ученику

**SelfRegulatedLearningAgencyScaffoldingAndControlTransfer** проектирует педагогический процесс, в котором ученик постепенно осваивает постановку целей, анализ задачи, выбор стратегии, learner-authored planning, самонаблюдение, обнаружение отклонений, корректирующие действия, уместный запрос помощи, независимую оценку и перенос регуляторных стратегий в новые задачи. Ключевой результат — не зависимость от постоянных подсказок и не искусственное отсутствие помощи, а подтверждённая способность ученика самостоятельно регулировать собственное обучение в явно указанной области.

**35 процедур:** AL215-01 цель регуляторной компетентности; AL215-02 разделение предметного и регуляторного результата; AL215-03 согласие и полномочия; AL215-04 анализ задачи; AL215-05 исходная проба планирования; AL215-06 регистрация стратегии; AL215-07 проверка применимости; AL215-08 learner-authored plan; AL215-09 предварительный прогноз; AL215-10 минимально достаточная подсказка; AL215-11 запуск и намерение; AL215-12 самонаблюдение; AL215-13 сравнение прогресса; AL215-14 диагностика регуляторного разрыва; AL215-15 различающий вопрос; AL215-16 корректирующее действие; AL215-17 help-seeking; AL215-18 обнаружение неэффективной стратегии; AL215-19 сравнение стратегий; AL215-20 самооценка до feedback; AL215-21 независимая проверка; AL215-22 рефлексия; AL215-23 настройка следующего цикла; AL215-24 снятие scaffolding; AL215-25 возврат поддержки; AL215-26 проверка без prompts; AL215-27 перенос стратегии; AL215-28 границы переноса; AL215-29 зависимость от помощи; AL215-30 нагрузка и неблагоприятные эффекты; AL215-31 совместная регуляция; AL215-32 версия LearnerAgencyProfile; AL215-33 передача evidence; AL215-34 пересмотр scaffolding policy; AL215-35 закрытие цикла.

**Граница ответственности:** AL-104 владеет teaching episode, объяснением, педагогической безопасностью и автономией; AL-105 — общей метакогницией и мониторингом IThink; AL-200 — извлечением canonical knowledge; AL-201 — локальной диагностикой ментальной модели; AL-214 — предметной учебной траекторией; AL-019 — competence evidence; AL-016 — калибровкой уверенности; AL-033 — governance адаптации policy; AL-074 — долговременной памятью и audit. AL-215 владеет именно постепенной передачей регуляторных операций ученику и проверкой самостоятельности/переноса.

**Ключевые ограничения:** предметный и регуляторный результаты раздельны; learner-authored, co-regulated и teacher-authored планы не смешиваются; поддержка выбирается по отдельным операциям; её снятие требует повторных независимых свидетельств и обратимо; запрос помощи не считается провалом; confidence не равна правильности; перенос и границы переноса проверяются отдельно; профиль ученика ограничен доменом/контекстом и не является диагнозом; согласие, privacy, accessibility, право остановки и human override обязательны.

**35 инвариантов, 20 failure/recovery cases, 25 запланированных экспериментов.** Метрики раздельно учитывают качество планирования, мониторинг, коррекцию, help-seeking, предметный результат, отсроченное удержание, перенос, объём подсказок и неблагоприятные эффекты. Положительные эффекты исследований не объявляются гарантией для каждого ученика.

**Зрелость:** L1 research-to-engineering specification. Прототип, controlled evaluation, production integration и измеренная эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-215_SELF_REGULATED_LEARNING_AGENCY_SCAFFOLDING_AND_CONTROL_TRANSFER.md](00AR-04_AL-AR04-215_SELF_REGULATED_LEARNING_AGENCY_SCAFFOLDING_AND_CONTROL_TRANSFER.md).

**Аудит идентификаторов:** в docs/architecture остаются известные коллизии AL-200 и AL-201; AL-215 не перенумеровывает конкурирующие документы и не утверждает, что эти конфликты устранены.


## 101. AL-216: извлечение знаний учеником из памяти, генеративное самопояснение и проверка понимания

**LearnerRetrievalPracticeAndGenerativeSelfExplanation** организует учебный цикл самостоятельного извлечения ранее изученного знания, восстановления понятийных и причинных связей, самопояснения, проверки утверждений по canonical knowledge, корректирующей обратной связи, повторной реконструкции, применения, отсроченного retrieval и проверки переноса/границ применимости. Разделяет canonical knowledge (AL-200), исходную и исправленную learner reconstruction, а также learning evidence. Не считает узнавание, fluent response, confidence или повторение текста доказательством понимания.

**35 процедур:** AL216-01 цель извлечения; AL216-02 проверка canonical packet; AL216-03 типизация знания; AL216-04 критерии реконструкции; AL216-05 проверка предварительного обучения; AL216-06 cue strength; AL216-07 response mode; AL216-08 предварительная уверенность; AL216-09 независимое извлечение; AL216-10 разбор структуры; AL216-11 claim-to-source alignment; AL216-12 проверка отношений и причинности; AL216-13 пропуски и ложные завершения; AL216-14 диагностический self-explanation prompt; AL216-15 поддержанное самопояснение; AL216-16 качество объяснения; AL216-17 альтернативная формулировка; AL216-18 локальный feedback; AL216-19 повторная реконструкция; AL216-20 контрпример; AL216-21 изменение условия; AL216-22 перестройка схемы; AL216-23 новое применение; AL216-24 перенос между представлениями; AL216-25 negative/boundary knowledge; AL216-26 планирование отсроченного retrieval; AL216-27 отсроченная независимая реконструкция; AL216-28 interleaving; AL216-29 калибровка уверенности; AL216-30 handoff AL-201; AL216-31 evidence handoff AL-019; AL216-32 versioning через AL-074; AL216-33 контроль нагрузки/риска; AL216-34 анализ retrieval design; AL216-35 закрытие эпизода.

**35 инвариантов, 20 failure/recovery cases, 25 запланированных экспериментов.** Метрики разделяют recall, relation coverage, causal validity, unsupported claims, cue dependence, correction uptake, explanation quality, confidence calibration, delayed retention, near/far transfer и boundary recognition.

**Граница ответственности:** AL-104 владеет teaching episode; AL-200 — canonical knowledge packet; AL-201 — локальной диагностикой ментальной модели; AL-214 — учебной траекторией; AL-215 — самостоятельной регуляцией обучения; AL-016/105 — confidence/metacognition; AL-019 — competence evidence; AL-023 — внутренней памятью IThink и spacing primitives; AL-074 — versioned memory/audit; AL-118 — внутренним partial-cue retrieval. AL-216 не объявляет педагогическое извлечение из человеческой памяти эквивалентом внутреннего retrieval IThink.

**Ключевые ограничения:** independent и assisted reconstruction различаются; cue strength фиксируется; первоначальная и исправленная версии не смешиваются; factual correctness не доказывает causal understanding; самопояснение требует проверки и может быть неэффективным в отдельных условиях; интервалы и prompts контекстны; immediate performance, delayed retention и transfer измеряются раздельно; неизвестное не превращается в отрицательный факт.

**Зрелость:** L1 research-to-engineering specification. Прототип, controlled evaluation, production integration и измеренная эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-216_LEARNER_RETRIEVAL_PRACTICE_AND_GENERATIVE_SELF_EXPLANATION.md](00AR-04_AL-AR04-216_LEARNER_RETRIEVAL_PRACTICE_AND_GENERATIVE_SELF_EXPLANATION.md).

**Аудит идентификаторов:** AL-216 выбран после проверки текущего каталога docs/architecture; известных файлов с идентификатором AL-216 на момент добавления не обнаружено. Известные коллизии AL-200 и AL-201 остаются отдельной задачей согласованного аудита.


## 102. AL-217: построение учеником карт знаний, реляционных графов и проверка структуры

**LearnerConstructedKnowledgeMapsRelationalGraphBuildingAndValidation** обучает человека самостоятельно строить и проверять внешние структуры знаний: concept maps, taxonomy/hierarchy, part-whole graphs, causal graphs, argument maps, process/dependency maps, temporal maps, mathematical dependency graphs, spatial/topological maps и multi-layer representations. Владеет педагогическим протоколом, а не canonical ontology или универсальным graph engine IThink.

**40 процедур:** AL217-01 вопрос карты; AL217-02 готовность и prerequisites; AL217-03 выбор типа; AL217-04 обучение нотации; AL217-05 scope и assumptions; AL217-06 извлечение понятий; AL217-07 term/concept/entity separation; AL217-08 определение узла; AL217-09 кластеры; AL217-10 тип отношения; AL217-11 proposition edge; AL217-12 направление; AL217-13 иерархия; AL217-14 уровни абстракции; AL217-15 causal map; AL217-16 argument map; AL217-17 process/dependency map; AL217-18 evidence; AL217-19 статусы и уверенность; AL217-20 пропущенные узлы; AL217-21 пропущенные отношения; AL217-22 противоречия; AL217-23 циклы; AL217-24 транзитивность; AL217-25 симметрия/обратимость; AL217-26 контрпримеры; AL217-27 изменение условий; AL217-28 сравнение с canonical map; AL217-29 альтернативные карты; AL217-30 перегрузка; AL217-31 объяснение без визуального интерфейса; AL217-32 междоменный перенос; AL217-33 collaborative mapping и dissent; AL217-34 отсроченная реконструкция; AL217-35 handoff AL-201; AL217-36 handoff AL-019/214; AL217-37 versioning AL-074; AL217-38 проверка задания/рубрики; AL217-39 регулирование поддержки; AL217-40 закрытие эпизода.

**40 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Метрики разделяют node validity, relation type/direction, proposition validity, scope, evidence traceability, causal overclaim, hierarchy consistency, cycles, transitivity, counterexample robustness, alternative models, revision quality, transfer, cognitive load и accessibility.

**Граница ответственности:** AL-104 владеет teaching episode; AL-200 — canonical teaching packet; AL-055 — semantic ontology and mappings; AL-056 — graph query/retrieval; AL-068 — argument/evidence disagreement graphs; AL-065 — validity dependency; AL-170 — autonomous concept discovery самой системы; AL-201 — learner mental-model diagnosis; AL-214 — траектория; AL-215 — self-regulation; AL-216 — retrieval/self-explanation; AL-019 — competence evidence; AL-074 — versioning/audit. AL-217 не заменяет эти модули и не принимает learner map за истинную модель мира.

**Ключевые ограничения:** карта начинается с вопроса и scope; каждый существенный edge типизирован, направлен и выражен проверяемым proposition; CAUSES не выводится из correlation или temporal precedence; IS_A не смешивается с PART_OF; транзитивность/обратимость не предполагаются; циклы проверяются семантически; evidence и uncertainty сохраняются; альтернативные карты допускаются; визуальная эстетика и количество узлов не доказывают понимание; самостоятельная и assisted работа различаются.

**Зрелость:** L1 research-to-engineering specification. Реализация, production integration и измеренная эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-217_LEARNER_CONSTRUCTED_KNOWLEDGE_MAPS_RELATIONAL_GRAPH_BUILDING_AND_VALIDATION.md](00AR-04_AL-AR04-217_LEARNER_CONSTRUCTED_KNOWLEDGE_MAPS_RELATIONAL_GRAPH_BUILDING_AND_VALIDATION.md).

**Аудит идентификаторов:** AL-217 выбран после проверки текущего каталога docs/architecture; файла с этим идентификатором на момент добавления не обнаружено. Известные коллизии AL-200 и AL-201 остаются отдельной задачей согласованного аудита.


## 103. AL-218: формирование учеником гипотез, прогнозирование, экспериментальное исследование и пересмотр знаний

**LearnerHypothesisFormationPredictionExperimentalInquiryAndEvidenceBasedRevision** обучает человека исследовательскому циклу: формулировать вопрос, извлекать исходную модель, строить конкурирующие гипотезы, выводить различающие прогнозы, проектировать проверку, оценивать измерения и данные, анализировать результат, сохранять альтернативы, ограничивать вывод, пересматривать модель и переносить метод. Владеет педагогическим inquiry episode, а не автономным исследовательским исполнением IThink.

**40 процедур:** AL218-01 ориентация; AL218-02 исходная модель; AL218-03 исследовательский вопрос; AL218-04 feasibility; AL218-05 тип вопроса; AL218-06 конкурирующие гипотезы; AL218-07 уточнение гипотез; AL218-08 falsifiers; AL218-09 различающие прогнозы; AL218-10 preregistration прогноза; AL218-11 переменные; AL218-12 метод evidence; AL218-13 минимально достаточный тест; AL218-14 comparator/control; AL218-15 confounders; AL218-16 повторения/выборка; AL218-17 измерительная система; AL218-18 safety/consent/authority; AL218-19 протокол; AL218-20 симуляция; AL218-21 безопасная критика дизайна; AL218-22 разрешённое наблюдение/эксперимент; AL218-23 raw observations; AL218-24 data quality; AL218-25 анализ; AL218-26 prediction/outcome comparison; AL218-27 observation/interpretation separation; AL218-28 классификация результата; AL218-29 альтернативные объяснения; AL218-30 ограниченный вывод; AL218-31 ревизия гипотезы; AL218-32 ревизия learner map; AL218-33 следующий различающий тест; AL218-34 replication/robustness; AL218-35 перенос; AL218-36 delayed reconstruction; AL218-37 confidence calibration; AL218-38 handoff AL-201; AL218-39 handoff AL-019; AL218-40 закрытие и аудит.

**40 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Метрики разделяют question specificity, hypothesis testability, alternative coverage, prediction precision, prediction timestamp integrity, discrimination, variable/control validity, confounder detection, measurement/data quality, inference calibration, revision, replication, safety gates, retention и transfer.

**Граница ответственности:** AL-104 владеет teaching episode; AL-200 (TeachingKnowledgePacket) — canonical предметным пакетом; AL-201 — learner mental-model diagnosis; AL-214 — учебной траекторией; AL-215 — self-regulation; AL-216 — retrieval/self-explanation; AL-217 — learner-constructed knowledge maps; AL-019 — competence evidence; AL-031 — causal reasoning; AL-036 — авторизацией и orchestration реальных экспериментов; AL-037/053 — научной оценкой evidence; AL-040/069 — active experiment design/evidence acquisition; AL-074 — versioned memory/audit; AL-137 — научным открытием самой системы. AL-218 не запускает эксперименты, не выдаёт разрешения и не обновляет canonical knowledge одним учебным результатом.

**Ключевые ограничения:** исходные гипотезы и predictions неизменяемо фиксируются до наблюдения; альтернативы сохраняются; тест должен различать гипотезы; simulation output не равен физическому доказательству; raw/derived data имеют lineage; missingness, uncertainty и negative/null results сохраняются; причинные выводы требуют подходящего дизайна; вывод ограничен scope; revision версионируется; намеренные ошибки допустимы только в безопасной учебной модели; неизвестные safety/consent/authority статусы блокируют реальный run.

**Зрелость:** L1 research-to-engineering specification. Реализация, production integration и измеренная эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-218_LEARNER_HYPOTHESIS_FORMATION_PREDICTION_EXPERIMENTAL_INQUIRY_AND_EVIDENCE_BASED_REVISION.md](00AR-04_AL-AR04-218_LEARNER_HYPOTHESIS_FORMATION_PREDICTION_EXPERIMENTAL_INQUIRY_AND_EVIDENCE_BASED_REVISION.md).

**Аудит идентификаторов:** AL-218 выбран после проверки текущего каталога docs/architecture; файла с этим идентификатором на момент добавления не обнаружено. Каталог содержит отдельную известную коллизию AL-200 (TeachingKnowledgePacket и multi-fidelity simulation/active experiment selection) и AL-201 (cross-world invariance и learner mental-model diagnosis); эти коллизии не разрешаются данным изменением и требуют отдельного согласованного аудита.

## 104. AL-219: самостоятельное математическое моделирование, формулирование закономерностей и проверка области применимости

**LearnerMathematicalModellingPatternFormulationModelValidationAndScopeAwareGeneralization** обучает человека полному циклу математического моделирования: определить цель и границу системы; выделить сущности, наблюдения, переменные и параметры; исследовать данные и альтернативные закономерности; выбрать математическое представление; явно сформулировать допущения; вывести модель; проверить типы, размерности, область определения и предельные случаи; отделить калибровку от независимой валидации; выявить переобучение, leakage и неидентифицируемость; сравнить baseline и альтернативы; найти контрпримеры; установить validity domain; различать интерполяцию, экстраполяцию и перенос; ограничить вывод и версионировать пересмотр. Это учебный навык человека, а не автономное открытие уравнений системой.

**40 процедур:** AL219-01 регистрация задачи; AL219-02 понимание формулировки; AL219-03 операционализация цели; AL219-04 граница системы; AL219-05 карта величин и сущностей; AL219-06 семантика переменных; AL219-07 единицы и размерности; AL219-08 качество данных; AL219-09 таблица; AL219-10 график; AL219-11 поиск регулярности; AL219-12 конкурирующие закономерности; AL219-13 конечная выборка и контрмодель; AL219-14 выбор представления; AL219-15 допущения; AL219-16 вывод структуры; AL219-17 альтернативная формулировка; AL219-18 предельные случаи; AL219-19 размерностная согласованность; AL219-20 знаки и диапазоны; AL219-21 структура и параметры; AL219-22 калибровка; AL219-23 переобучение; AL219-24 анализ остатков; AL219-25 baseline; AL219-26 альтернативные модели; AL219-27 контрпримеры; AL219-28 границы модели; AL219-29 interpolation/extrapolation; AL219-30 перенос; AL219-31 ограниченный вывод; AL219-32 объяснение; AL219-33 самостоятельная реконструкция; AL219-34 версионированный пересмотр; AL219-35 диагностика AL-201; AL219-36 competence evidence AL-019; AL219-37 карта знаний AL-217; AL219-38 планирование AL-214/215; AL219-39 аудит AL-074; AL219-40 отложенная проверка.

**35 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Метрики разделяют постановку цели, границы, семантику переменных, единицы, качество данных, альтернативность закономерностей, вывод, размерностную корректность, калибровку, независимость validation, leakage, overfitting, residuals, baseline, идентифицируемость, контрпримеры, scope, interpolation/extrapolation, transfer, самостоятельность, retention и accessibility.

**Граница ответственности:** AL-202 выполняет вычислительное восстановление уравнений-кандидатов самой системой; AL-219 учит человека строить и критиковать математические модели. AL-218 владеет исследовательским циклом вопроса/гипотезы/эксперимента; AL-219 — математическим представлением, допущениями, размерностями, калибровкой, валидацией и scope. AL-138 владеет формальным математическим рассуждением и доказательствами; AL-133/194 — системным абстрагированием и композиционным обобщением; AL-190 — моделями переходов и предсказанием состояний; AL-104 — учебным эпизодом; AL-200 — canonical TeachingKnowledgePacket; AL-201 — диагностикой ментальной модели; AL-214/215/216/217 — траекторией, саморегуляцией, retrieval/self-explanation и learner maps; AL-019 — competence evidence; AL-074 — версионированием и аудитом.

**Ключевые ограничения:** конечная выборка не доказывает единственность закономерности; альтернативные модели сохраняются; корреляция не становится причинностью; допущения отделены от фактов; подгонка не равна независимой валидации; структура и параметры проверяются раздельно; leakage и overfitting не скрываются; неидентифицируемость сохраняется; математическая корректность не доказывает эмпирическую адекватность; контрпримеры и отрицательные результаты не удаляются; validity domain подтверждается отдельно; interpolation, extrapolation и transfer не смешиваются; реальные эксперименты и действия AL-219 не запускает; самостоятельность подтверждается отложенными независимыми задачами.

**Зрелость:** L1 research-to-engineering specification. Реализация, controlled evaluation, production integration и измеренная педагогическая эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-219_LEARNER_MATHEMATICAL_MODELLING_PATTERN_FORMULATION_MODEL_VALIDATION_AND_SCOPE_AWARE_GENERALIZATION.md](00AR-04_AL-AR04-219_LEARNER_MATHEMATICAL_MODELLING_PATTERN_FORMULATION_MODEL_VALIDATION_AND_SCOPE_AWARE_GENERALIZATION.md).

**Аудит идентификаторов:** AL-219 выбран после проверки текущего каталога docs/architecture; файла с этим идентификатором до добавления не обнаружено. Известные коллизии AL-200 и AL-201 остаются отдельной задачей согласованного аудита.

## 105. AL-220: обучение системному мышлению, объяснению динамического поведения и построению моделей накоплений и потоков

**LearnerSystemsThinkingDynamicBehaviorAndStockFlowModelConstruction** обучает человека системному мышлению: задавать цель и границу; выделять компоненты и подсистемы; различать состояния, накопления, потоки, вспомогательные переменные, параметры и внешние входы; строить типизированные причинные отношения; интерпретировать обратные связи и задержки; переходить от качественной карты к stock-flow структуре; формировать ментальные прогнозы; формализовать балансы; исследовать нелинейности, режимы, сценарии и системные последствия; проверять модель и ограничивать вывод. Это педагогическая компетенция человека, а не вычислительный движок системной динамики IThink.

**40 процедур:** AL220-01 регистрация задачи; AL220-02 фиксация исходного объяснения; AL220-03 операционализация цели; AL220-04 граница системы; AL220-05 уровень агрегации; AL220-06 декомпозиция подсистем; AL220-07 инвентаризация компонентов; AL220-08 типизация переменных; AL220-09 семантика накопления; AL220-10 семантика потоков; AL220-11 балансовое уравнение; AL220-12 типизация причинных отношений; AL220-13 причинная карта; AL220-14 обратные связи; AL220-15 полярность петель; AL220-16 задержки; AL220-17 нелинейности и ограничения; AL220-18 внешние и эндогенные переменные; AL220-19 качественная динамическая гипотеза; AL220-20 поведение во времени; AL220-21 ментальная симуляция; AL220-22 переход causal map → stock-flow; AL220-23 функции потоков; AL220-24 начальные/граничные условия; AL220-25 размерности и балансы; AL220-26 временной шаг; AL220-27 учебная симуляция; AL220-28 сравнение прогноза и траектории; AL220-29 анализ режимов; AL220-30 структурная адекватность; AL220-31 чувствительность и неопределённость; AL220-32 контрфактические сценарии; AL220-33 побочные и отложенные последствия; AL220-34 контрпримеры и альтернативные структуры; AL220-35 независимая эмпирическая проверка; AL220-36 scope вывода; AL220-37 межпредставленческое объяснение; AL220-38 межмодульная интеграция; AL220-39 версионирование и аудит; AL220-40 отсроченная реконструкция и перенос.

**35 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Метрики разделяют границы и агрегацию, stock/flow classification, полноту баланса, единицы, типы отношений, причинную обоснованность, петли, задержки, нелинейности, ментальную симуляцию, временную устойчивость, структурные ошибки, сценарии, побочные последствия, независимую валидацию, scope, delayed retention и transfer.

**Граница ответственности:** AL-135 владеет вычислительной межуровневой сборкой динамических причинных моделей; AL-140 — физическими моделями и физической динамикой; AL-212 — обнаружением и анализом причинных петель; AL-219 — общим математическим моделированием; AL-218 — исследовательским циклом; AL-220 учит человека строить и критиковать системные и stock-flow модели. AL-141 владеет управлением и регуляторами; AL-220 не запускает реальные действия. AL-201 диагностирует ментальную модель; AL-217 — ученические карты знаний; AL-214/215/216 — траекторию, саморегуляцию и retrieval; AL-019 — evidence компетенции; AL-074 — аудит и версии.

**Ключевые ограничения:** stock и flow не смешиваются; изменение запаса определяется чистым потоком; причинная стрелка типизируется; корреляция не становится причинностью; знак петли не предсказывает траекторию автоматически; задержки и нелинейности не опускаются без обоснования; диаграмма не считается симуляционной моделью; симуляция не подтверждает реальность; альтернативы и контрпримеры сохраняются; сценарий не называется прогнозом без обоснования; последствия анализируются по подсистемам и горизонтам; вывод ограничен scope; самостоятельность подтверждается отсроченным переносом.

**Зрелость:** L1 research-to-engineering specification. Реализация, production integration, controlled evaluation и измеренная педагогическая эффективность не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-220_LEARNER_SYSTEMS_THINKING_DYNAMIC_BEHAVIOR_AND_STOCK_FLOW_MODEL_CONSTRUCTION.md](00AR-04_AL-AR04-220_LEARNER_SYSTEMS_THINKING_DYNAMIC_BEHAVIOR_AND_STOCK_FLOW_MODEL_CONSTRUCTION.md).

**Аудит идентификаторов:** AL-220 выбран после проверки текущего каталога docs/architecture; одноимённого файла AL-220 до добавления не обнаружено. Пересечения по предметной области с AL-135, AL-140 и AL-212 ограничены педагогическим scope AL-220 и явно разведены в полной спецификации.



## 106. AL-221: обучение агентному моделированию, локальным правилам, эмерджентности и коллективному поведению

**LearnerAgentBasedModellingLocalRulesEmergenceAndCollectiveBehavior** обучает человека читать, декодировать, строить и критиковать агентные модели сложных систем. Учебный цикл связывает схему состояния агента, доступную ему локальную информацию, правила перехода, топологию взаимодействий, среду, порядок обновления, микросостояния, макропеременные, baseline и коллективную динамику. Ученик вручную прослеживает малые примеры, сопоставляет код с предметным механизмом, фиксирует предсказания до запуска, сравнивает взаимодействующие и не взаимодействующие ансамбли, исследует стохастичность, параметры, альтернативные правила, контрфактуалы, артефакты и независимые данные. Обязательный результат — ограниченное механистическое объяснение с provenance, альтернативами, uncertainty и областью применимости. AL-221 — педагогический слой; он не является ABM runtime и не заменяет вычислительный анализ AL-205 или межмасштабную причинную проверку AL-167.

**40 процедур:** AL221-01 постановка вопроса о коллективном явлении; AL221-02 операциональное определение наблюдаемого явления; AL221-03 границы системы и среды; AL221-04 типы компонентов; AL221-05 единица агента; AL221-06 схема состояния; AL221-07 состояние/наблюдение/память; AL221-08 реконструкция локального правила из текста; AL221-09 декодирование программного правила; AL221-10 ручное исполнение агента; AL221-11 локальная информация и окрестность; AL221-12 топология взаимодействий; AL221-13 семантика обновления; AL221-14 стохастичность и воспроизводимость; AL221-15 микроскопический сценарий; AL221-16 индивидуальное и коллективное поведение; AL221-17 baseline изолированных компонентов; AL221-18 baseline не взаимодействующего ансамбля; AL221-19 макропеременные; AL221-20 связь локального правила и макрорезультата; AL221-21 сборка ABM; AL221-22 предсказание до запуска; AL221-23 трасса исполнения; AL221-24 параметрические исследования; AL221-25 репликация по seed; AL221-26 самоорганизация vs централизованное управление; AL221-27 взаимодействие vs агрегация; AL221-28 альтернативные правила; AL221-29 контрфактическое отключение; AL221-30 чувствительность к топологии и границам; AL221-31 переходные режимы и временные масштабы; AL221-32 артефакты реализации; AL221-33 функциональная новизна; AL221-34 декодирование и критика чужой модели; AL221-35 независимые данные; AL221-36 симуляционное vs реальное evidence; AL221-37 ограниченное механистическое объяснение; AL221-38 независимая реконструкция; AL221-39 перенос; AL221-40 версионирование и аудит.

**35 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Учебные метрики охватывают корректность схемы агента, доступность информации, декодирование локального правила и кода, ручное исполнение, топологию, update semantics, отделение внешнего драйвера, baseline, микромакро связь, стохастическую вариативность, различение самоорганизации и централизованного контроля, артефакты, альтернативные механизмы, holdout, ограничение scope, отсроченную реконструкцию и перенос.

**Граница ответственности:** AL-205 выполняет вычислительное обнаружение самоорганизации, макропаттернов и коллективных функций; AL-167 проверяет причинные mappings и механизмы между масштабами; AL-203 владеет multiscale model coupling; AL-204 — бифуркациями и критическими переходами; AL-220 учит stock-flow и системной динамике; AL-219 — математическому моделированию; AL-218 — общему исследовательскому циклу; AL-221 учит человека строить и критиковать именно агентные представления и декодировать исполняемые локальные правила. AL-221 не запускает реальные вмешательства и не превращает симуляцию в эмпирическое доказательство.

**Ключевые ограничения:** локальность и доступность информации формализуются; порядок обновления входит в модель; общий внешний драйвер и централизованное управление являются альтернативами; паттерн не доказывает самоорганизацию; синхронизация не доказывает коммуникацию; взаимодействие сравнивается с индивидуальным и не взаимодействующим baseline; стохастическая модель требует повторных запусков; код сопоставляется с предметным механизмом; визуальное сходство не доказывает причинную идентичность; настройка отделена от независимой валидации; unresolved alternatives сохраняются; вывод ограничен проверенной областью; симуляционный результат не становится фактом о природе.

**Научные основания:** Langbeheim & Bielik (2025), systematic review of 53 studies on student construction of computational models, DOI 10.1080/03057267.2025.2576997; Lee et al. (2026), decoding agent-based models and mechanistic/causal reasoning, *International Journal of STEM Education* 13:12, DOI 10.1186/s40594-026-00601-6; Sun & Ren (2025), K-16 computational modelling meta-analysis, 25 studies/62 effect sizes, DOI 10.1002/tea.70028; Eidin et al. (2024), system dynamics modelling opportunities and limitations, DOI 10.1007/s10956-023-10047-y; Öncü (2026), complexity science in education scoping review, DOI 10.1111/bjet.70040. Эти источники обосновывают проектные решения, но не доказывают эффективность конкретной реализации AL-221.

**Зрелость:** L1 research-to-engineering specification. Runtime, controlled pedagogical evaluation, independent replication и production integration не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-221_LEARNER_AGENT_BASED_MODELLING_LOCAL_RULES_EMERGENCE_AND_COLLECTIVE_BEHAVIOR.md](00AR-04_AL-AR04-221_LEARNER_AGENT_BASED_MODELLING_LOCAL_RULES_EMERGENCE_AND_COLLECTIVE_BEHAVIOR.md).

**Аудит идентификаторов:** AL-221 проверен по текущему каталогу docs/architecture; одноимённого файла до создания не обнаружено. Существующие AL-167 и AL-205 предметно близки, но имеют вычислительную/межмасштабную ответственность; AL-221 явно ограничен педагогическим обучением человека агентному моделированию. Известные коллизии AL-200 и AL-201 остаются отдельным долгом и не разрешаются этой записью.


## 107. AL-222: обучение статистическому мышлению, вариативности, выборочному выводу и интерпретации доказательств

**LearnerStatisticalReasoningVariabilitySamplingAndEvidenceInterpretation** обучает человека читать, анализировать и критически интерпретировать статистические данные: восстанавливать целевую популяцию и механизм выборки; определять независимые единицы; проверять происхождение и качество данных; строить распределения; различать центр, разброс, стандартное отклонение и стандартную ошибку; понимать выборочную вариативность; интерпретировать доверительные интервалы, p-value, мощность, размер эффекта и базовые частоты; различать статистическую и практическую значимость; выявлять множественные сравнения, аналитическую гибкость, пропуски, смещение отбора, псевдорепликацию и причинные ограничения; формулировать выводы с явным scope и неопределённостью. Учебный цикл заканчивается самостоятельной коммуникацией, отсроченной реконструкцией и переносом на новую область.

**40 процедур:** AL222-01 преобразование утверждения в статистический вопрос; AL222-02 определение целевой популяции; AL222-03 популяция/выборка/рамка отбора; AL222-04 единица наблюдения и независимая единица; AL222-05 словарь переменных; AL222-06 происхождение и генерация данных; AL222-07 аудит качества данных; AL222-08 типы данных и допустимые операции; AL222-09 распределение; AL222-10 центр; AL222-11 разброс и форма; AL222-12 выбросы без автоматического удаления; AL222-13 сравнение распределений групп; AL222-14 внутригрупповая и межгрупповая вариативность; AL222-15 моделирование выборочной вариативности; AL222-16 SD vs SE; AL222-17 выборочное распределение; AL222-18 доверительный интервал; AL222-19 p-value и нулевая гипотеза; AL222-20 статистическая vs практическая значимость; AL222-21 размер эффекта и исходный масштаб; AL222-22 мощность и минимально обнаруживаемый эффект; AL222-23 отсутствие свидетельства vs свидетельство отсутствия; AL222-24 множественные сравнения и аналитическая гибкость; AL222-25 базовые частоты и условные вероятности; AL222-26 байесовское обновление; AL222-27 пропущенные данные; AL222-28 смещение отбора и выживших; AL222-29 независимость и кластеризация; AL222-30 ассоциация vs причинный эффект; AL222-31 устойчивость статистического вывода; AL222-32 критическое чтение графиков; AL222-33 критика публикационного/медийного утверждения; AL222-34 ограниченное заключение; AL222-35 коммуникация результата; AL222-36 конкурирующие статистические объяснения; AL222-37 прогноз vs результат; AL222-38 независимая реконструкция; AL222-39 перенос; AL222-40 версионирование и аудит.

**35 инвариантов, 25 failure/recovery cases, 25 запланированных экспериментов.** Девять типизированных артефактов: StatisticalQuestion, DataGenerationContract, VariableDictionary, DistributionProfile, SamplingPlan, StatisticalAnalysisPlan, StatisticalResultRecord, LearnerStatisticalExplanation, StatisticalCompetenceEvidence.

**Граница ответственности:** AL-218 задаёт исследовательский вопрос, гипотезу, прогноз, план выборки и измерения; AL-219 обучает математическому моделированию, калибровке, валидации и scope; AL-222 обучает статистической интерпретации данных и выборочного вывода. AL-016/146 отвечают за внутреннюю неопределённость и калибровку IThink; AL-053/070 — за внутреннюю оценку evidence и допустимость применения. AL-222 не является статистическим runtime и не принимает статусных решений о каноническом знании.

**Ключевые ограничения:** размер выборки не равен репрезентативности; число строк не равно независимым единицам; SD не равно SE; p-value не является вероятностью гипотезы; доверительный интервал не является posterior probability; статистическая значимость не равна размеру эффекта или практической ценности; незначимость не доказывает нулевой эффект; мощность не является вероятностью гипотезы; множественность и analytic flexibility раскрываются; пропуски и отбор анализируются; ассоциация не становится причинностью; prior и likelihood документируются; исходный прогноз не переписывается; вывод ограничен популяцией, дизайном, измерением и предпосылками.

**Научные основания:** Lytsy et al. (2026), systematic review of 55 studies and >15,000 participants on p-values/significance/confidence intervals, *PLOS ONE* 21(11):e0362071, DOI 10.1371/journal.pone.0362071; Friedrich et al. (2024), systematic review of 83 empirical K-12 STEM statistical/data literacy studies, *International Journal of STEM Education* 11:58, DOI 10.1186/s40594-024-00517-z; Kang et al. (2026), review of 42 empirical K-16 science data literacy studies, *Instructional Science* 54:50, DOI 10.1007/s11251-026-09803-5; *Assessment of sampling variation applets during development* (2026), DOI 10.1002/test.70035; De Olivera Lamas et al. (2025), systematic review of informal statistical inference in teacher training, DOI 10.12802/relime.2025.28.e787. Источники обосновывают проектные решения, но не доказывают эффективность будущей реализации AL-222.

**Зрелость:** L1 research-to-engineering specification. Runtime, controlled pedagogical evaluation, independent replication и production integration не заявлены.

**Полный протокол:** [00AR-04_AL-AR04-222_LEARNER_STATISTICAL_REASONING_VARIABILITY_SAMPLING_AND_EVIDENCE_INTERPRETATION.md](00AR-04_AL-AR04-222_LEARNER_STATISTICAL_REASONING_VARIABILITY_SAMPLING_AND_EVIDENCE_INTERPRETATION.md).

**Аудит идентификаторов:** AL-222 проверен по текущему каталогу docs/architecture; файла с этим идентификатором до создания не обнаружено. AL-016/146, AL-053/070 и AL-218/219 имеют внутреннюю/исследовательскую/математическую ответственность; AL-222 ограничен педагогическим обучением человека статистическому мышлению. Известные коллизии AL-200 и AL-201 и ошибки структурного валидатора остаются отдельным долгом.


## 108. AL-223: обучение информационной грамотности, оценке источников и восстановлению происхождения утверждений

**LearnerInformationLiteracySourceEvaluationAndClaimProvenance** обучает человека исследовать информационную среду и проверять конкретные утверждения: декомпозировать сообщение на claims; формализовать условия, модальность, время и scope; различать идентичность/компетенцию источника и истинность claim; выполнять lateral reading; находить и сверять первоисточник; восстанавливать цепочки цитирования и преобразований; обнаруживать зависимые публикации; искать подтверждающие и опровергающие свидетельства; проверять метод, контекст, временную актуальность и независимость; сохранять противоречия; формулировать ограниченный вывод; обновлять его без стирания истории; повторно проверять навык с задержкой и переносить его на новый домен.

**40 процедур:** AL223-01 принятие информационной задачи; AL223-02 декомпозиция сообщения; AL223-03 формализация claim; AL223-04 определение проверяемости; AL223-05 определение риска и глубины проверки; AL223-06 инвентаризация источников; AL223-07 идентификация автора и организации; AL223-08 оценка предметной компетенции; AL223-09 проверка интересов и стимулов; AL223-10 анализ типа и функции источника; AL223-11 lateral reading; AL223-12 поиск первоисточника; AL223-13 проверка точного содержания первоисточника; AL223-14 восстановление цепочки цитирования; AL223-15 проверка независимости подтверждений; AL223-16 поиск подтверждающих данных; AL223-17 активный поиск опровержений; AL223-18 сопоставление claim и evidence; AL223-19 проверка качества метода и измерения; AL223-20 временная проверка; AL223-21 географический и институциональный контекст; AL223-22 проверка визуальных и мультимодальных материалов; AL223-23 анализ поисковой и платформенной среды; AL223-24 анализ языка и риторики; AL223-25 анализ противоречащих источников; AL223-26 построение карты claims и источников; AL223-27 формирование ограниченного заключения; AL223-28 калибровка уверенности и отказ от вывода; AL223-29 выбор следующего ценного шага; AL223-30 объяснение процедуры; AL223-31 исправление и обновление заключения; AL223-32 обнаружение ошибок собственной проверки; AL223-33 отсроченная повторная проверка; AL223-34 перенос на новый домен; AL223-35 независимая реконструкция; AL223-36 защита от цинизма и чрезмерного недоверия; AL223-37 этическая и приватная проверка; AL223-38 проверка авторских прав и условий доступа; AL223-39 аудит полноты учебного цикла; AL223-40 версионирование, аудит и передача в общую память.

**35 инвариантов, 25 failure/recovery cases, 20 запланированных экспериментов.** Семь типизированных артефактов: ClaimRecord, SourceRecord, EvidenceLink, ProvenancePath, VerificationSession, ClaimAssessment, LearnerInformationLiteracyEvidence. Раздельно оцениваются source identity/integrity, предметная компетенция и стимулы, поддержка конкретного claim, качество/независимость evidence и контекстный статус claim.

**Граница ответственности:** AL-030 отвечает за внутреннее происхождение распределённых знаний; AL-037 — за внутренний синтез evidence и валидацию научных claims; AL-053/070 — за внутреннюю оценку evidence и причинную/репликационную пригодность; AL-051 — за provenance ответа; AL-074 — за долговременную память и provenance; AL-218 — за гипотезы и исследовательский цикл; AL-222 — за статистическую интерпретацию. AL-223 учит человека информационной грамотности и не дублирует эти runtime-механизмы, не является автоматическим fact-checker и не повышает claims до канонического знания.

**Научные основания:** Fendt, Muth & Edelsbrunner (2025), meta-analysis of 64 controlled experiments, source credibility interventions, mean g=0.42, DOI 10.1016/j.lindif.2025.102782; Rau & Premo (2025), systematic review of 107 educational misinformation intervention articles, DOI 10.1007/s10648-025-10012-8; McGrew (2024), lateral-reading intervention review, DOI 10.1016/j.copsyc.2023.101737; McGrew & Reynolds (2026), source credibility and claim corroboration as distinct reasoning processes, DOI 10.3102/00028312261426323; Oswald et al. (2026), randomized study of 2,666 adults in Germany, small effects and no statistically distinguishable intervention-control differences at two-week follow-up, DOI 10.1177/09567976261453813; Lodhi et al. (2025), N=483, preference for lateral reading did not always translate into observed use, DOI 10.23860/JMLE-2025-17-1-1; Goodsett & Gagich (2025), mixed results and warning about excessive cynicism, *Communications in Information Literacy* 19(1), 69–92. Эти исследования обосновывают проектные решения и ограничения, но не доказывают эффективность будущей реализации AL-223.

**Зрелость:** L1 research-to-engineering specification. Runtime, controlled pedagogical evaluation, independent replication и production integration не заявляются.

**Полный протокол:** [00AR-04_AL-AR04-223_LEARNER_INFORMATION_LITERACY_SOURCE_EVALUATION_AND_CLAIM_PROVENANCE.md](00AR-04_AL-AR04-223_LEARNER_INFORMATION_LITERACY_SOURCE_EVALUATION_AND_CLAIM_PROVENANCE.md).

**Аудит идентификаторов:** AL-223 проверен по текущему каталогу docs/architecture; одноимённого файла до создания не обнаружено. AL-030/037/051/053/070/074 имеют внутреннюю вычислительную ответственность; AL-223 ограничен обучением человека. Известные коллизии AL-200 и AL-201 не разрешаются этой записью.


## 109. AL-224: обучение логическому мышлению, анализу аргументов и проверке выводов

**LearnerLogicalReasoningArgumentEvaluationAndInferenceValidation** обучает человека восстанавливать и проверять аргумент: выделять тезис и посылки; отделять данные, примеры, определения, допущения и риторику; восстанавливать скрытые предпосылки; проверять семантическую стабильность, кванторы, условия и модальность; определять тип вывода; отдельно оценивать истинность посылок и валидность перехода; строить контрпримеры; сравнивать индуктивные/абдуктивные/аналогические объяснения; обнаруживать логические ошибки в контексте; искать defeaters и исключения; формулировать сильнейшую версию возражения; исправлять аргумент; ограничивать заключение; сохранять историю пересмотра; повторно проверять навык с задержкой и переносить его на новый домен.

**40 процедур:** AL224-01 принятие задачи и фиксация контекста; AL224-02 сохранение исходной формулировки; AL224-03 выделение тезиса и заключения; AL224-04 декомпозиция на propositions; AL224-05 разделение посылок, примеров и иллюстраций; AL224-06 нормализация без усиления смысла; AL224-07 выявление скрытых предпосылок; AL224-08 различение определения и фактического утверждения; AL224-09 проверка терминов и семантической стабильности; AL224-10 проверка кванторов и условий; AL224-11 определение типа вывода; AL224-12 проверка дедуктивной формы; AL224-13 разделение валидности и истинности посылок; AL224-14 проверка необходимых и достаточных условий; AL224-15 проверка индуктивного обобщения; AL224-16 конструирование контрпримеров; AL224-17 проверка абдуктивного объяснения; AL224-18 проверка аналогии; AL224-19 проверка вероятностного и статистического перехода; AL224-20 проверка причинного перехода; AL224-21 проверка нормативного моста; AL224-22 поиск логических ошибок в контексте; AL224-23 различение логической ошибки и слабого свидетельства; AL224-24 проверка релевантности оснований; AL224-25 поиск defeaters и исключений; AL224-26 построение сильнейшей версии альтернативного аргумента; AL224-27 построение ответа и локализация разногласия; AL224-28 сравнение конкурирующих аргументов; AL224-29 проверка силы заключения; AL224-30 построение исправленной версии аргумента; AL224-31 анализ устойчивости аргумента; AL224-32 объяснение аргумента; AL224-33 исправление после контрпримера или новой посылки; AL224-34 отсроченное извлечение; AL224-35 перенос на новый предметный домен; AL224-36 самостоятельная реконструкция; AL224-37 защита от мотивационного и социального смещения; AL224-38 этическое применение; AL224-39 аудит полноты; AL224-40 версионирование и интеграция учебного результата.

**35 инвариантов, 25 failure/recovery cases, 20 запланированных экспериментов.** Семь типизированных артефактов: ArgumentRecord, PropositionRecord, InferenceStep, AssumptionRecord, CounterargumentRecord, ReasoningRevision, LearnerReasoningEvidence. Раздельно рассматриваются clarity, premise status, inferential connection, defeaters/alternatives и scope/strength. Различаются дедукция, индукция, абдукция, аналогия, вероятностный, причинный, нормативный и практический выводы.

**Граница ответственности:** AL-138 отвечает за математическую формализацию и проверку доказательств; AL-031 — за причинные модели и контрфактическую идентификацию; AL-040 — за проектирование различающих исследовательских действий; AL-105 — за общий метакогнитивный контроль; AL-217 — за построение карт знаний; AL-218 — за научное исследование; AL-222 — за статистическое мышление; AL-223 — за информационную грамотность и provenance claims. AL-224 обучает человека проверять структуру аргумента и не дублирует эти механизмы.

**Научные основания:** Zhou & Sun (2026), meta-analysis of 98 studies and 13,538 K–12 students, Hedges' g=0.784, high heterogeneity I²≈76%, DOI 10.1177/21582440261500334; Bubikova-Moan et al. (2026), systematic review of 208 studies on critical thinking conceptualization, DOI 10.3102/00346543261438479; Bremnes, Bétrancourt & Sander (2026), 12-week intervention with 92 fifth-grade learners, significant gains in 14/16 tests, DOI 10.1007/s10212-026-01145-7; Nesbit & Liu (2025), systematic review of 124 argument-mapping studies, DOI 10.1111/hequ.70063; Lei, Ding & Chiu (2026), meta-analysis of 66 studies / 4,824 learners / 72 effects, graphic organizers g=0.778 with outcome-specific heterogeneity, DOI 10.1016/j.edurev.2026.100822; Ríos-Cuesta & Ospina-Marulanda (2026), systematic review of 12 mathematical-argumentation studies, DOI 10.1007/s44217-026-02056-x; 2025 science-argumentation meta-analysis of 17 experimental datasets / 879 participants, ES=0.704, DOI 10.1080/02635143.2025.2527603. Эти результаты обосновывают учебные гипотезы и ограничения, но не доказывают эффективность будущей реализации AL-224.

**Зрелость:** L1 research-to-engineering specification. Runtime, controlled pedagogical evaluation, independent replication и production integration не заявляются.

**Полный протокол:** [00AR-04_AL-AR04-224_LEARNER_LOGICAL_REASONING_ARGUMENT_EVALUATION_AND_INFERENCE_VALIDATION.md](00AR-04_AL-AR04-224_LEARNER_LOGICAL_REASONING_ARGUMENT_EVALUATION_AND_INFERENCE_VALIDATION.md).

**Аудит идентификаторов:** AL-224 проверен по текущему каталогу docs/architecture; одноимённого файла до создания не обнаружено. Учебная ответственность отделена от AL-031/040/105/138/217/218/222/223. Известные коллизии AL-200 и AL-201 не разрешаются этой записью.


## 110. AL-225: обучение творческому мышлению, генерации идей и преобразованию представлений

**LearnerCreativeThinkingIdeaGenerationRepresentationTransformationAndEvaluation** обучает человека систематически создавать, преобразовывать и проверять идеи: разделять цель и привычное решение; уточнять задачу и ограничения; строить альтернативные представления; генерировать разные семейства решений; выполнять декомпозицию, инверсию, рекомбинацию, структурную аналогию, масштабирование и замену принципа; проводить управляемую инкубацию; оценивать новизну относительно явной базы сравнения, полезность, реализуемость, стоимость, безопасность и обратимость; создавать прототипы, получать обратную связь, ветвить и пересматривать идеи с сохранением provenance, авторства и истории.

**40 процедур:** AL225-01 принятие задачи и фиксация контекста; AL225-02 разделение результата и способа; AL225-03 карта заинтересованных сторон; AL225-04 жёсткие ограничения и предпочтения; AL225-05 база сравнения новизны; AL225-06 функциональное представление; AL225-07 альтернативные представления; AL225-08 семантическая сохранность; AL225-09 декомпозиция; AL225-10 инверсия; AL225-11 независимые семейства идей; AL225-12 комбинирование; AL225-13 аналогический поиск; AL225-14 проверка аналогии; AL225-15 масштабирование и смена режима; AL225-16 замена принципа; AL225-17 крайние случаи; AL225-18 рекомбинация ограничений; AL225-19 скрытые функции и возможности; AL225-20 управляемая инкубация; AL225-21 кластеризация по принципу; AL225-22 зависимости и конфликты; AL225-23 оценка новизны; AL225-24 оценка полезности; AL225-25 реализуемость и ресурсы; AL225-26 безопасность, этика и обратимость; AL225-27 многокритериальное сравнение; AL225-28 выбор информативной проверки; AL225-29 прототип минимальной достаточной точности; AL225-30 обратная связь; AL225-31 пересмотр и ветвление; AL225-32 преобразование в проверяемую гипотезу; AL225-33 объяснение пути решения; AL225-34 отсроченное воспроизведение; AL225-35 перенос домена; AL225-36 индивидуальная и совместная генерация; AL225-37 защита от фиксации и смещений; AL225-38 авторство и права; AL225-39 аудит полноты; AL225-40 версионирование и передача.

**35 инвариантов, 25 failure/recovery cases, 20 запланированных экспериментов.** Семь артефактов: CreativeProblemFrame, RepresentationVariant, IdeaCandidate, TransformationTrace, CreativeEvaluationRecord, PrototypeAndFeedbackRecord, CreativeLearningEvidence. Новизна, полезность, реализуемость, безопасность и стоимость оцениваются раздельно; генерация не доказывает истинность, ценность или допустимость идеи.

**Граница ответственности:** AL-132 формирует понятия; AL-133 отвечает за абстракцию и инварианты; AL-136 проверяет междисциплинарные физические модели и структурные аналогии; AL-137 управляет научным открытием и экспериментальной проверкой; AL-035 отвечает за capability diagnostics и исследовательские предложения. AL-225 ограничен обучением человека творческому процессу и не реализует автономный научный или производственный контур.

**Научные основания:** Sio & Lortie-Forgues (2024), метаанализ 169 исследований; скорректированный с учётом публикационного смещения эффект порядка 0.29–0.32 SD, DOI 10.1037/bul0000432; Muneer et al. (2025/2026), 18 STEM-исследований, более 1 600 учащихся, d=0.876, DOI 10.1007/s10798-025-10005-2; метаанализ 29 исследований студентов университетов (2025), Hedges' g=0.628, DOI 10.1016/j.tsc.2025.101779; Yu et al. (2024), метаанализ 25 работ по Design Thinking, r=0.436 для учебных результатов, DOI 10.1057/s41599-024-03237-5. Эффекты неоднородны и не подтверждают универсальную эффективность всех процедур AL-225.

**Зрелость:** L1 research-to-engineering specification. Runtime, контролируемая оценка, независимая репликация и production integration не заявляются.

**Полный протокол:** [00AR-04_AL-AR04-225_LEARNER_CREATIVE_THINKING_IDEA_GENERATION_AND_EVALUATION.md](00AR-04_AL-AR04-225_LEARNER_CREATIVE_THINKING_IDEA_GENERATION_AND_EVALUATION.md).

**Аудит идентификаторов:** AL-225 проверен по текущему каталогу docs/architecture; одноимённого файла до создания не обнаружено. Учебная ответственность отделена от AL-035/132/133/136/137. Известные коллизии AL-200 и AL-201 не разрешаются этой записью.


## 111. AL-226: контрфактическое воображение, возможные миры и управляемая симуляция

**CounterfactualImaginationPossibleWorldsAndControlledWorldSimulation** задаёт способность единого когнитивного runtime создавать изолированные альтернативные миры, менять их параметры, начальные условия, структуру и правила, разворачивать сценарии и сравнивать последствия. Базовая модель реального мира не изменяется. Параметрическое вмешательство (например, изменение коэффициента гравитации или температуры в отдельной симуляции) строго отделено от изменения закона, а оба варианта остаются локальными для отдельной гипотетической ветви. Каждый мир имеет parent, версию, scope, provenance, uncertainty manifest и hash.

**40 процедур:** AL226-01 регистрация вопроса воображения; AL226-02 эпистемический режим; AL226-03 выбор базовой модели; AL226-04 пригодность базовой модели; AL226-05 граница возможного мира; AL226-06 исходное состояние; AL226-07 реестр законов и констант; AL226-08 типизация параметров/состояний/законов; AL226-09 изолированная ветвь; AL226-10 изменение одного параметра; AL226-11 многопараметрическое вмешательство; AL226-12 изменение законов в гипотетическом мире; AL226-13 начальные и граничные условия; AL226-14 структурное изменение; AL226-15 дерево сценариев; AL226-16 контрфактическое вмешательство; AL226-17 контроль «при прочих равных»; AL226-18 качественная симуляция; AL226-19 аналитическое продвижение; AL226-20 дискретная/событийная симуляция; AL226-21 численная динамика; AL226-22 вероятностная симуляция; AL226-23 гибридная симуляция; AL226-24 уровень детализации; AL226-25 вычислительный бюджет; AL226-26 проверка противоречий; AL226-27 чувствительность; AL226-28 сравнение миров; AL226-29 неожиданные режимы; AL226-30 разделение физики и рендера; AL226-31 объяснение механики; AL226-32 сравнение с наблюдаемой реальностью; AL226-33 проверяемое предсказание; AL226-34 минимальный различающий тест; AL226-35 сохранение и возврат ветви; AL226-36 сжатие и восстановление истории; AL226-37 пределы модели; AL226-38 перенос между мирами; AL226-39 аудит provenance и статуса; AL226-40 передача единому когнитивному контуру.

**40 инвариантов, 25 отказов/восстановлений, 20 запланированных испытаний.** Десять типизированных артефактов: WorldModelReference, WorldParameterDefinition, WorldRuleSet, PossibleWorldDefinition, InterventionRecord, SimulationRunRecord, ScenarioOutcome, WorldComparisonRecord, ImaginationTrace, RealityValidationLink. Уровни симуляции L0–L6 — от словесного и символического до вероятностного и высокодетального; обязательны бюджеты CPU/RAM/time, replay и явная маркировка simulated.

**Граница ответственности:** AL-031 выполняет причинную оценку; AL-040 проектирует различающие эксперименты; AL-135 — многоуровневые причинные механизмы; AL-136 — междисциплинарное физическое моделирование; AL-137 — научное открытие и проверка; AL-139 — геометрия; AL-140 — физическая динамика; AL-142 — обновление модели мира по опыту; AL-146 — неопределённость; AL-147 — belief state; AL-148 — иерархические модели; AL-149 — временная непрерывность; AL-225 — творческая генерация. AL-226 отвечает за создание и контролируемое исследование возможных миров и не подменяет профильные движки, причинную идентификацию или разрешение на реальное действие.

**Научные основания:** Gerstenberg (2024), контрфактическая симуляция как генеративная модель + вмешательство + симуляция последствий, DOI 10.1016/j.tics.2024.04.012; Balaban & Ullman (2025), различие физики и графики в когнитивной симуляции, DOI 10.1016/j.tics.2025.05.003; Wang & Ullman (2025), ресурсные ограничения мысленной симуляции, DOI 10.1037/xge0001792; Sosa et al. (2025), сочетание симуляции и абстракции, DOI 10.1016/j.cognition.2024.105995; Zhao et al. (2025), benchmark ограничений физических world models, DOI 10.1016/j.eswa.2025.126548; Stockner et al. (2025), неоднородность процессов, называемых mental simulation, DOI 10.1016/j.bandc.2025.106335.

**Зрелость:** L1 — архитектурная спецификация. Реализация runtime, предметная валидация и production readiness не заявляются.

**Полный протокол:** [00AR-04_AL-AR04-226_COUNTERFACTUAL_IMAGINATION_POSSIBLE_WORLDS_AND_CONTROLLED_WORLD_SIMULATION.md](00AR-04_AL-AR04-226_COUNTERFACTUAL_IMAGINATION_POSSIBLE_WORLDS_AND_CONTROLLED_WORLD_SIMULATION.md).

**Аудит идентификатора:** каталог docs/architecture проверен перед созданием; файл AL-226 отсутствовал. Существующие AL-140/142/147/148/149 и AL-031/040/135/136/137/139 не дублируются; границы и интерфейсы закреплены в полной спецификации.
