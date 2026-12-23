# AL-AR04-506 — Координация эпистемических усилий: межмодульные контракты ценности информации, внимания, метарассуждения и вычислительных ресурсов

**Версия:** 1.0. **Статус:** L1 — межмодульная спецификация интерфейсов; реализация, эффективность и эмпирическая калибровка не заявляются.  
**Зависимость:** AL-AR04-505. **Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-506 задаёт единый проверяемый протокол передачи эпистемической потребности через существующие владельцы архитектуры. Он связывает обнаруженный пробел или opportunity; evidence о ценности информации; стратегическую значимость; запрос внимания; план рассуждения; портфельное распределение ресурсов; физическое подтверждение ёмкости; исполнение; проверку; решение продолжить/остановить и сохранение незавершённых обязательств.

Проблема — не отсутствие отдельных механизмов, а риск потери смысла на их границах. «Интересная информация», «важная задача», «высокая неопределённость», «дорогое вычисление» и «срочная операция» — разные основания. Если они передаются одним числом или неразличимым приоритетом, система может дважды учитывать один эффект, считать любопытство обязательством, принимать запрос ресурса за грант, путать информационный выигрыш с улучшением решения или завершать размышление только потому, что закончился бюджет.

AL-506 не является новым cognitive engine. Он не обнаруживает возможности, не выбирает стратегию рассуждения, не выбирает фокус, не распределяет глобальные ресурсы, не измеряет физическую ёмкость, не получает внешние данные, не планирует workflow, не исполняет навыки и не принимает стратегические решения. Он задаёт типизированные handoffs, проверку совместимости, трассируемость и правила конфликтов между существующими владельцами.

## 2. Архитектурные владельцы и неизменяемые границы

| Владелец | Каноническая ответственность | Контракт AL-506 |
|---|---|---|
| AL-438 | обнаружение аномалий, неизвестного и исследовательских возможностей | opportunity signal |
| AL-468 | evidence о поиске и эпистемической ценности | epistemic-value evidence; не runtime policy |
| AL-427 / AL-032 | стратегическая ценность, цели, предпочтения, риск и выбор | decision frame and trade-off authority |
| AL-439 | attentional selection, salience, focus, depth and deferral | attention demand/acknowledgement |
| AL-045 | выбор reasoning strategy, EVC/VOI, within-task budget, stop/continue | deliberation request and stopping authority |
| AL-046 | cross-task resource portfolio, reservation and allocation | portfolio admission |
| AL-434 | физическая telemetry, hard capacity, homeostasis and grants | measured capacity and grant |
| AL-039 | retrieval/source/measurement acquisition | acquisition request |
| AL-441 | cognitive operation eligibility, sequencing, monitoring and recovery | operation eligibility and status |
| AL-420 | workflow lifecycle, queue and dispatch | workflow dispatch |
| AL-073 | single cognitive identity and skill runtime | execution |
| AL-440 / AL-418 / AL-245 | active state, checkpoints, memory and provenance | persistence and lineage |
| AL-505 | clocks, deadlines, temporal constraints and handoff timing | temporal validity |
| AL-417 | external action authorization and effect verification | independent authorization gate |
| AL-034 | governed learning and model/policy changes | calibration evidence only |

Ни один handoff не меняет владельца. AL-506 не может выдавать команды этим владельцам от их имени.

## 3. Ключевые различия

### 3.1 Information gain, VOI, EVC и learning progress

- **Information gain:** изменение неопределённости относительно явно заданной переменной/модели при выбранной мере. Не доказывает полезность для решения.
- **Value of Information (VOI/EVSI):** ожидаемое улучшение конкретного решения или его риска благодаря определённому наблюдению, относительно baseline без него. Требует decision frame, вероятностей, предпочтений и ограничений.
- **Expected Value of Computation (EVC):** ожидаемая полезность дополнительного внутреннего вычисления по сравнению с текущим результатом за вычетом его вычислительной и opportunity cost. Принадлежит AL-045.
- **Learning progress:** изменение способности предсказывать/объяснять/решать класс задач; не равно немедленной полезности и требует корректной оценки переноса.
- **Novelty/surprise/salience:** свойства сигнала или сравнения с ожиданием; не становятся ценностью автоматически.
- **Strategic value:** определяется целями, предпочтениями, последствиями и полномочиями AL-427/032.

Нельзя заменять одну величину другой. Уменьшение энтропии может быть бесполезным для текущего решения; малый информационный выигрыш может быть критичен, если он проверяет редкий, но тяжёлый failure mode.

### 3.2 Cost vector, not universal scalar

Каждый запрос хранит раздельно CPU, GPU, RAM, bandwidth, I/O, network, tool quota, token budget, wall time, compute time, energy, money, human effort, switching overhead и opportunity cost. Суммирование допустимо только при объявленной модели конверсии, единицах, горизонте и владельце предпочтений. Если конверсия не обоснована, значения сравниваются как вектор/partial order.

### 3.3 Request ≠ grant ≠ execution ≠ verification

ResourceDemand — оценка потребности. PortfolioAdmission — решение AL-046. PhysicalGrant — подтверждение AL-434. Dispatch — AL-420. Runtime — AL-073. Verification — соответствующий независимый владелец, включая AL-417 для внешних эффектов. Ни один этап не подразумевает следующий.

## 4. Канонический межмодульный цикл

1. AL-438 или другой владелец создаёт opportunity/gap; AL-468 может предоставить evidence о типах поиска и информационной ценности.
2. AL-427/032 предоставляет goal/decision frame, если имеется стратегическое решение.
3. AL-439 оценивает attentional treatment, сохраняя salience, relevance, urgency, uncertainty и value раздельно.
4. AL-045 формирует deliberation strategy, EVC/VOI, within-task budget, verification reserve и stop/continue policy.
5. AL-506 собирает ссылки и проверяет полноту межмодульного контракта, не пересчитывая владельческие оценки.
6. AL-046 рассматривает запрос в глобальном портфеле конкурирующих задач.
7. AL-434 подтверждает физическую ёмкость и выдаёт/не выдаёт grant.
8. AL-441 проверяет cognitive-operation eligibility; AL-420 управляет workflow/dispatch; AL-073 выполняет.
9. AL-045 оценивает предельную пользу следующего шага и принимает stop/continue decision; AL-439 меняет attentional allocation только в рамках своей политики.
10. AL-440/418/245 сохраняют результат, частичное состояние, provenance и незакрытые обязательства; AL-034 получает только governed calibration evidence.

Порядок может быть условным и итеративным. Любой пересмотр сохраняет предыдущие версии, owner revisions и причину изменения.

## 5. Канонические объекты и состояния

- **EpistemicWorkItem:** `work_item_id; source_owner; source_revision; gap_type; epistemic_status; claim_refs; provenance_refs; scope; intended_use; expiry; reopen_trigger; dependencies; status`.
- **EpistemicValueEvidence:** `value_evidence_id; AL468_profile_ref; AL438_opportunity_ref; uncertainty_decomposition_ref; information_gain; learning_progress; source_independence; controllability; estimate_uncertainty; evidence_strength; model_version`.
- **DecisionContext:** `decision_context_ref; AL427_goal_refs; beneficiary; horizon; preference_version; affected_decisions; risk_profile; reversibility; decision_sensitivity; unresolved_preferences`.
- **AttentionDemandRequest:** `attention_request_id; AL439_target_ref; relevance_vector; salience_vector; urgency_evidence; processing_depth; switch_cost; deferral_consequence; review_trigger; owner_ack`.
- **DeliberationRequest:** `deliberation_request_id; AL045_task_ref; reasoning_obligations; strategy_candidates_ref; EVC_ref; VOI_ref; verification_reserve; stop_conditions; budget_request_ref`.
- **CostVector/CapacityAssessment:** каждый ресурс с единицей, диапазоном, уверенностью оценки, версией модели и контекстом; capacity assessment содержит AL-434 telemetry, hard limits, uncertainty, lease interval и grant status.
- **EpistemicEffortRequest:** `request_id; work_item_ref; value_evidence_ref; decision_context_ref; attention_request_ref; deliberation_request_ref; temporal_constraint_ref; cost_vector_ref; minimum_effort; expected_effort; maximum_effort; verification_reserve_ref; recovery_reserve_ref; stop_conditions; owner_revisions`.
- **PortfolioAdmissionOutcome:** `admission_id; AL046_portfolio_ref; requested_dimensions; granted_dimensions; denied_dimensions; partial_grant; displaced_work_refs; fairness_debt; owner; reason; lease_validity`.
- **EpistemicEffortContract:** `trace_id; contract_version; request_ref; owner_revisions; acknowledgements; physical_grant_ref; admission_outcome_ref; execution_handoff_ref; verification_refs; expiry; state`.
- **MarginalBenefitObservation/StoppingHandoff:** predicted vs realized benefit/cost, obligation closure, uncertainty movement, coverage, decision sensitivity, remaining reserves and unresolved work. StoppingHandoff consumed by AL-045; AL-506 does not decide to stop.

## 6. Правила сравнения ценности и затрат

Для объявленного decision frame (D), VOI сравнивает ожидаемое качество решения с наблюдением и без него. Модель полезности, вероятности, горизонт и ограничения должны быть явными. Если они отсутствуют, VOI получает статус NOT_COMPUTABLE или качественную оценку, а не выдуманное число.

EVC сравнивает ожидаемое улучшение результата от вычисления с текущим лучшим результатом и учитывает его предельную стоимость и opportunity cost. AL-045 владеет оценкой и политикой. AL-506 только проверяет наличие ссылок на оценку, предпосылки, неопределённость и бюджет.

Information entropy, uncertainty reduction, decision utility и learning progress могут взаимодействовать нелинейно. Их вклады нельзя складывать как независимые выгоды, если зависимость не смоделирована. Совместная ценность уменьшения нескольких неопределённостей может отличаться от суммы изолированных значений.

Hard constraints применяются до soft optimization. Запрещённое или неавторизованное действие не становится допустимым из-за высокой информационной ценности, ожидаемой награды или срочности. Критический резерв проверки нельзя молча расходовать на улучшение первичного результата.

## 7. Конфликты и fallback

- Нет decision context: сохранять epistemic/long-horizon value; не придумывать decision utility.
- Неизвестны вероятности или utility: сохранять interval/qualitative/NOT_COMPUTABLE; направлять существенный конфликт AL-427/032.
- Неизвестна физическая ёмкость: запросить AL-434; не считать ресурс доступным.
- Конфликт внимания и ресурсов: AL-439 решает attentional policy; AL-046 — portfolio allocation; AL-427 — стратегический trade-off при необходимости.
- Бюджет частичный/отклонён: bounded result, defer или escalate; не заявлять полноту.
- Низкая EVC при обязательной проверке: обязательная проверка сохраняется.
- Высокий information gain без текущей decision relevance: может остаться learning opportunity под AL-438/468 и политикой портфеля, но не повышается автоматически.
- Высокая срочность без полномочий: срочность не выдаёт authorization.
- Устаревший checkpoint или owner revision: блокировать или перепланировать через AL-440/441/420.
- Нет acknowledgement: handoff остаётся UNKNOWN.
- Противоречивые оценки владельцев: сохранить обе и эскалировать; не усреднять.

## 8. Тридцать семь процедур координации

### AL506.01 — Establish identity and authority

Validate one Cognitive Identity, shared-state revision, requester, accountable decision owner, authorized goals, intended use and owner revisions. Missing authority or identity yields BLOCKED. Output EpistemicEffortContext.

### AL506.02 — Register epistemic work item

Accept an unresolved question, claim, contradiction, decision-relevant unknown, verification obligation or learning objective from its canonical owner. Preserve source, scope, status, provenance, dependencies and expiry. Registration does not promote a claim to fact. Output EpistemicWorkItem.

### AL506.03 — Type the knowledge gap

Distinguish missing observation/source, ambiguity, uncertain parameter, model uncertainty, causal gap, contradiction, incomplete proof, applicability gap and unresolved preference. Do not treat every unknown as an acquisition request. Output GapTypeProfile.

### AL506.04 — Decompose uncertainty

Consume AL-247/435/468 classifications. Preserve aleatoric, epistemic, measurement, model, computational, semantic, sampling and provenance uncertainty separately where justified. Unknown decomposition stays UNKNOWN. Output UncertaintyDecompositionRef.

### AL506.05 — Import epistemic-value evidence

Consume AL-468 evidence on information value, expected gain, controllability, search cost, risk, source independence and question saturation. AL-468 is an evidence owner, not a second search engine or executive chooser. Output EpistemicValueEvidenceRef.

### AL506.06 — Import discovery signal

Receive opportunity/anomaly candidates and portfolio state from AL-438. Preserve discovery owner, trigger, novelty, uncertainty and unresolved status. Do not redetect or promote solely because a candidate is novel or salient. Output OpportunitySignalRef.

### AL506.07 — Bind strategic decision context

Request authorized goals, affected decisions, preference provenance, risk posture, reversibility and acceptable uncertainty from AL-427/032. Separate decision relevance from intrinsic learning value. Without a downstream decision, mark epistemic/long-horizon value rather than inventing immediate utility. Output DecisionContextRef.

### AL506.08 — Construct attention demand

Translate work into typed target, relevance, urgency evidence, safety/dependency constraints, uncertainty-reduction potential, processing depth, switch cost, deferral consequence and review trigger. AL-439 alone chooses attentional treatment. Output AttentionDemandRequest.

### AL506.09 — Construct deliberation request

Describe reasoning obligations, intended use, candidate computation families, required outputs, verification needs, current best result, uncertainty and deadline. AL-045 selects strategy and within-task budget. Output DeliberationRequest.

### AL506.10 — Keep value dimensions distinct

Represent information gain, decision-dependent VOI, EVC, learning progress, task relevance, salience, urgency and novelty as separate typed fields. No value silently substitutes for another. Output TypedValueVector.

### AL506.11 — Detect double counting

Trace every value component to evidence and model. Detect duplicated novelty, uncertainty reduction, decision impact or expected reward; do not sum correlated estimates as independent benefits. Output ValueLineageAudit.

### AL506.12 — Declare valuation frame

Record goal owner, decision/learning context, beneficiary, horizon, affected parties, unit, baseline, uncertainty model and preference version. If a common utility scale is unjustified, retain vector/partial order. Output ValuationFrame.

### AL506.13 — Assess decision-dependent VOI

Route acquisition candidates to AL-045/032 and AL-039. Compare expected decision quality with and without a specified observation under declared probabilities, preferences and constraints. Information gain alone is not VOI. Output VOIEstimateRef or NOT_COMPUTABLE.

### AL506.14 — Assess internal EVC

Consume AL-045 EVC and its performance/cost assumptions. Distinguish another reasoning step from obtaining external evidence. Preserve uncertainty in predicted accuracy, time and compute demand; AL-506 does not recalculate EVC. Output EVCRef.

### AL506.15 — Represent multidimensional costs

Record CPU, GPU, RAM, bandwidth, I/O, network, tool quota, tokens, wall time, compute time, energy, money, human effort, switching overhead and opportunity cost separately. Convert units only under an explicit owner-approved model. Output CostVector.

### AL506.16 — Attach temporal semantics

Bind AL-505 clock domain, event/processing time, deadline class, validity window, slack and uncertainty. Distinguish hard deadline, soft target, review time and expected completion. A deadline never waives verification or authorization. Output TemporalConstraintRef.

### AL506.17 — Form task-local effort request

Combine work item, value evidence, decision frame, AL-439 attention demand, AL-045 deliberation request, AL-505 temporal constraints and costs. Include minimum/expected/maximum effort, verification reserve, recovery reserve and stop conditions. Output EpistemicEffortRequest.

### AL506.18 — Aggregate global portfolio demand

Send task-local requests to AL-046 for cross-task arbitration. Preserve task identity, owner, dependencies, fairness age, hard constraints and resource dimensions. AL-506 does not allocate or schedule globally. Output PortfolioAdmissionRequestRef.

### AL506.19 — Validate physical capacity

Require AL-434 telemetry, capacity, thermal/energy state, hard limits and grant. Estimated demand is not available capacity; request is not grant. Missing/stale telemetry yields UNKNOWN/BLOCKED. Output CapacityAssessmentRef.

### AL506.20 — Protect mandatory reserves

Identify verification, recovery, monitoring, communication, interruption and safe-stop reserves required by AL-045/046/111 and domain safety owners. Protected reserves require explicit authorized override and risk record to consume. Output ReserveComplianceRef.

### AL506.21 — Resolve hard conflicts first

Apply permissions, safety, hard resource limits, user instructions and mandatory obligations before soft utility comparisons. Incomparable consequences route to AL-427 or human review. No weighted score bypasses a hard gate. Output ConstraintResolutionRef.

### AL506.22 — Represent admission outcomes

Preserve granted, denied, partial, queued, deferred, blocked and unknown as distinct. Record unmet demand, owner, reason, retry/review trigger and completeness impact. Partial budget is never full allocation. Output AdmissionOutcome.

### AL506.23 — Check fairness and starvation

Consume AL-439 fairness/debt and AL-046 portfolio wait/resource history. Detect repeated displacement. Fairness remains subordinate to safety, explicit authority and mandatory obligations. Output FairnessAssessmentRef.

### AL506.24 — Issue versioned effort contract

Bind value, attention, deliberation, resource, temporal and verification refs to one trace ID and compatible revisions. Record owner acknowledgements and expiry. Missing acknowledgement means UNKNOWN. Output EpistemicEffortContract.

### AL506.25 — Handoff to canonical execution owners

After admission, send to AL-441 for cognitive operation eligibility and AL-420 for workflow dispatch; AL-073 executes the skill. AL-506 never dispatches, executes or authorizes external effects. Output ExecutionHandoffRef.

### AL506.26 — Reassess on intermediate evidence

Update only affected uncertainty, evidence, dependency, cost and timing fields. Recompute value through AL-045/032 and attention demand through AL-439; preserve prior assessments and reasons. Output IncrementalReassessmentRef.

### AL506.27 — Measure realized marginal benefit

Compare observed changes in obligations, uncertainty, decision stability, coverage, error and learning progress with predeclared expected contribution. Token count, elapsed time and number of steps are not benefit proxies. Output MarginalBenefitObservation.

### AL506.28 — Compare predicted and actual cost

Compare estimated and actual resource use by dimension, including queue, execution, retrieval, network and verification. Attribute deviations only where evidence supports model/workload/hardware/scheduling causes. Output CostCalibrationObservation.

### AL506.29 — Return stop/continue authority

Provide updated EVC, obligation closure, marginal benefit, remaining budget, reserve status, risk and deadline to AL-045. AL-045 owns stop/continue, bounded answer and escalation. Budget exhaustion is not success. Output StopContinueHandoff.

### AL506.30 — Preserve partial knowledge

On stop, preserve result refs, evidence coverage, assumptions, unknowns, rejected branches, outstanding verification, next useful step and reopen trigger through canonical memory owners. Stopping is not deletion or verification. Output PartialWorkRecordRef.

### AL506.31 — Escalate strategic trade-off

If effort allocation changes goal achievement, risk, opportunity cost, delay or irreversible consequences, route a decision brief to AL-427. AL-506 cannot change priorities or user preferences. Output StrategicTradeoffRef.

### AL506.32 — Request external acquisition

Pass typed query, expected decision impact, permitted sources, quality criteria, cost/risk, temporal constraints and stop conditions to AL-039. AL-506 does not acquire information. Output AcquisitionRequestRef.

### AL506.33 — Handle unknown or incomparable costs

If estimates are absent, stale, uncalibrated or incomparable, mark explicitly and request bounded measurement or owner-approved conservative fallback. Do not fabricate scalar or assume zero cost. Output CostUncertaintyDisposition.

### AL506.34 — Resume from checkpoint

Validate AL-440 checkpoint, AL-505 temporal validity, AL-439 context, AL-045 deliberation state, AL-046 lease and AL-434 grant. Reconcile UNKNOWN execution before retry. Output ResumeCompatibilityAssessment.

### AL506.35 — Feed governed calibration

Send provenance-preserving predicted/realized value and cost observations to AL-034/designated owners. Learning may propose estimates; it cannot mutate policy, preferences, safety gates or owner contracts automatically. Output CalibrationEvidenceRef.

### AL506.36 — Audit value-to-effort chain

Trace gap/opportunity to value evidence, attention, deliberation, portfolio admission, physical grant, execution, verification and outcome. Preserve missing segments and contradictory owner reports. Output EpistemicEffortAudit.

### AL506.37 — Close without erasing debt

Close only when handoffs have terminal or explicitly unknown states, leases are reconciled, reserves accounted for, unresolved obligations assigned and reopen conditions recorded. Output CLOSED, OPEN_WITH_DEBT or ESCALATED.

## 9. Acceptance criteria

- Нет дублирующих attention, curiosity, metareasoning, decision или resource-allocation engines.
- Информационный выигрыш, VOI, EVC, learning progress, salience и strategic utility не подменяют друг друга.
- Единицы ресурсов многомерны; физические grants подтверждены AL-434.
- Полномочия владельцев и acknowledgements сохраняются.
- Verification/recovery reserves защищены.
- Partial/denied/unknown outcomes и bounded-result semantics представлены явно.
- Stop/continue остаётся у AL-045; стратегические trade-offs — у AL-427/032.
- Cross-task admission остаётся у AL-046; physical limits — у AL-434.
- Полная трассировка от gap до outcome и governed calibration.
- Временные ссылки используют AL-505.
- Никаких runtime, biological, consciousness или optimality claims без evidence.

## 10. Зрелость и ограничения

AL-506 — документальная межмодульная спецификация L1. Она не доказывает, что runtime-владельцы реализуют интерфейсы, что EVC/VOI откалиброваны, что распределение внимания оптимально или что IThink обладает человеческой любознательностью/сознанием. Будущая проверка должна сравнивать прогнозируемую и реализованную ценность/стоимость, влияние на решения, пропуски, голодание задач, качество проверки и безопасность в нескольких доменах. Cross-domain utility conversion остаётся открытой исследовательской проблемой.

## 11. Трассировка владельцев

AL-438 discovery → AL-468 epistemic evidence → AL-427/032 decision frame → AL-439 attention policy → AL-045 within-task metareasoning → AL-046 cross-task allocation → AL-434 physical grant → AL-441 cognitive sequencing → AL-420 dispatch → AL-073 execution → verification and canonical memory/provenance owners. AL-039 acquires external information; AL-505 provides temporal contracts; AL-417 independently governs external effects. AL-506 validates the interface chain only.


## AL-507 interface adoption — cross-owner outcome evidence

AL-506 remains owner of cross-module epistemic-effort coordination. AL-507 returns only owner-qualified evidence about predicted versus realized information value, computation benefit, resource cost, outcome status and unresolved obligations. AL-506 may use this evidence in future effort coordination only after relevant owners acknowledge it; it cannot reinterpret raw outcomes as an autonomous policy update. A completed effort episode is not automatically a successful learning episode. AL-505 temporal lineage and canonical provenance remain mandatory for delayed outcomes, revisions and invalidation.
