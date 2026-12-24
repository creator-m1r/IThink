# AL-AR04-560 — Unified Cognitive Cycles, Global Integration and Coherent Thought Execution

**Статус:** L1 — архитектурная спецификация; runtime-реализация не заявляется. **Зависимость:** AL-559. **Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Назначение
AL-560 связывает существующие механизмы в сквозной цикл: события → свидетельства → внимание → временный контекст → цель/ограничения → модель мира → знания → гипотезы → рассуждение → проверка → решение → разрешённое действие или ответ → наблюдение результата → контролируемое обучение → закрытие. Это протокол координации, не новый агент и не независимый центр принятия решений. Допускаются ветвление гипотез, ограниченные параллельные вычисления, повторная проверка и возврат по стадиям, но все ветви сохраняют общий cycle_id, цель, ограничения, provenance и безопасность.

## 2. Каноническое владение
AL-538 — долговременная память; AL-547 — возможности; AL-548 — цели, полномочия и действия; AL-549 — планирование; AL-550 — модель мира; AL-551 — восприятие; AL-552 — семантика; AL-553 — алгоритмы и математика; AL-554 — научный поиск; AL-555 — междисциплинарная интеграция; AL-556 — рассуждение; AL-557 — опыт и обучение; AL-558 — непрерывность состояния; AL-559 — внимание и ресурсы; AL-560 — протокол сквозного цикла. AL-560 хранит идентификаторы, ссылки, трассы, временные проекции и статусы, но не присваивает себе содержимое канонических владельцев. Рабочий контекст принадлежит AL-559; разрешение действий — AL-548.

## 3. Объекты
**CognitiveCycle:** cycle_id, parent_cycle_id, cycle_type, initiating_event_id, goal_ref, scope, constraints, owner_ref, created_at, lifecycle_state, policy_versions, resource_budget_ref, completion_criteria, provenance_ref, current_stage, terminal_reason.

**CycleEvent:** event_id, cycle_id, event_type, source_ref, observed_at, received_at, processed_at, validity_interval, payload_ref, epistemic_status, trust_label, privacy_label, transformation_chain.

**EvidenceItem:** evidence_id, source_ref, claim_ref, evidence_kind, method, context, time_scope, quality_assessment, uncertainty, support_or_challenge_relation, independent_origin_group, license_and_access_constraints.

**HypothesisBranch:** branch_id, parent_cycle_id, hypothesis_ref, assumptions, predicted_observations, test_criteria, branch_status, simulation_only, evidence_links, comparison_baseline_ref. Контрфактическая ветвь не записывается как факт.

**ReasoningTrace:** trace_id, premises, inference_steps, method_refs, intermediate_results, verification_refs, unresolved_objections, confidence_record, replay_requirements. **DecisionRecord** отделяет рекомендацию от решения, разрешения и исполнения. **OutcomeRecord** связывает прогноз с наблюдаемым исходом, источником, временным окном и неопределённостью.

## 4. Эпистемические статусы и provenance
OBSERVED, REPORTED, DERIVED, INFERRED, HYPOTHESIZED, PREDICTED, SIMULATED, INSTRUCTED, UNKNOWN, DISPUTED, EXPIRED. Статус описывает способ получения, а не истинность. Достоверность источника, валидность метода, уверенность вывода и временная актуальность оцениваются отдельно. Каждый переход сохраняет входы и версии методов. Различие URL не доказывает независимость источников. Производное утверждение не представляется независимым наблюдением; отрицательные результаты и противоречия сохраняются.

## 5. Жизненный цикл
CREATED → INTAKE → QUALIFICATION → ATTENTION → CONTEXT_READY → INTERPRETATION → KNOWLEDGE_RETRIEVAL → HYPOTHESIS_FORMATION → REASONING → VERIFICATION → DECISION_GATE → ACTION_OR_RESPONSE → OUTCOME_RECONCILIATION → LEARNING_REVIEW → CLOSURE. Дополнительные состояния: WAITING_FOR_INPUT, RESEARCH_REQUIRED, INTERRUPTED, SUSPENDED, DEGRADED, BLOCKED, PARTIAL, FAILED, CANCELLED. Пропуск стадии требует причины; возврат допускается при новом свидетельстве, конфликте, ошибке, изменении цели или истечении входа.

## 6. Итерационный протокол
1. Проверить идентичность цикла, цель и ограничения.
2. Принять события и квалифицировать происхождение.
3. Пересчитать внимание и актуальность контекста.
4. Проверить достаточность свидетельств.
5. При необходимости получить знания, уточнить понятия, построить гипотезы или запросить наблюдения.
6. Провести рассуждение с сохранением шагов и альтернатив.
7. Выполнить предметную проверку.
8. Проверить полномочия до действия.
9. Сопоставить результат с прогнозом, если исход наблюдаем.
10. Передать предложения обучения каноническим владельцам и закрыть ресурсы.
Следующая итерация требует открытого вопроса, существенной неопределённости, невыполненного критерия, нового события или положительной ценности вычисления.

## 7. Межмеханизменный контракт
Запрос содержит correlation_id, cycle_id, owner_id, request_kind, input_refs, required_output_schema, deadline, authorization_context и policy_version. Ответ: COMPLETE, PARTIAL, REFUSED, NOT_APPLICABLE, UNKNOWN, FAILED или TIMEOUT. Пустой ответ не является подтверждением. Конфликт направляется владельцу факта/методологической проверке; неразрешённый конфликт сохраняется.

## 8. Временные масштабы
Реактивные, рабочие и исследовательские циклы — режимы единого процесса, не отдельные разумы. Каждый дочерний цикл имеет связь с целью, ограниченный бюджет и критерий передачи результата; координация приоритетов и ресурсов — AL-559.

## 9. Проверка и действия
Проверка выбирается по предмету: арифметическая, размерностная, логическая, программная, эмпирическая, документальная, причинная, экспертная или независимое воспроизведение. Согласие нескольких генеративных ответов не доказывает истинность. Решение проходит AL-548. AL-560 не предоставляет права на внешние действия, управление устройствами, финансовые операции или изменение данных. Исполнение фиксируется только по подтверждённому результату.

## 10. Обучение
Evidence bundle содержит цель, свидетельства, версии модели/метода, прогноз, исход, расхождение, анализ причин, ограничения, тип обновления и критерии приёмки. Эпизодический опыт направляется AL-557; канонические знания — AL-538; модель мира — AL-550; алгоритмы — AL-553; семантика — AL-552. Отказ владельца фиксируется. Автоматическое изменение кода, политик и архитектуры не допускается.

## 11. Процедуры
**AL560.01 — Cycle contract.** Определить цель, scope, владельца и критерии завершения цикла.

**AL560.02 — Event intake.** Принимать события как типизированные записи с источником и временем.

**AL560.03 — Event normalization.** Нормализовать время, единицы и типы с сохранением оригинала.

**AL560.04 — Evidence qualification.** Разделять наблюдения, утверждения, гипотезы, инструкции и прогнозы.

**AL560.05 — Attention arbitration.** Отбирать входы через AL-559, сохраняя отклонённые кандидаты.

**AL560.06 — Context assembly.** Формировать временный контекст из канонических ссылок и ограничений.

**AL560.07 — Goal binding.** Связывать цикл с целью AL-548/549 без нового владельца целей.

**AL560.08 — World-state interpretation.** Сопоставлять события с моделью мира AL-550.

**AL560.09 — Memory retrieval.** Извлекать знания и опыт через AL-538/557 с provenance.

**AL560.10 — Semantic resolution.** Уточнять понятия и сущности через AL-552.

**AL560.11 — Method selection.** Выбирать метод AL-553 с проверкой предпосылок.

**AL560.12 — Knowledge integration.** Интегрировать домены через AL-555 без скрытия конфликтов.

**AL560.13 — Hypothesis generation.** Строить конкурирующие гипотезы с критериями опровержения.

**AL560.14 — Causal analysis.** Проверять причинность, время и смешивающие факторы.

**AL560.15 — Counterfactual branching.** Изолировать контрфактические ветви от фактического состояния.

**AL560.16 — Uncertainty estimation.** Оценивать неопределённость источника, метода и вывода отдельно.

**AL560.17 — Conflict adjudication.** Регистрировать противоречия и направлять владельцам знаний.

**AL560.18 — Information-seeking decision.** Выбирать поиск, эксперимент, уточнение или остановку.

**AL560.19 — Experiment design.** Формировать контрольные условия и измеряемые критерии.

**AL560.20 — Reasoning execution.** Рассуждать с трассой предпосылок и промежуточных шагов.

**AL560.21 — Independent verification.** Назначать независимую проверку по типу вывода и риску.

**AL560.22 — Decision alternatives.** Формировать альтернативы с последствиями и обратимостью.

**AL560.23 — Authorization gate.** Проверять полномочия только через AL-548.

**AL560.24 — Action boundary.** Различать рекомендацию, план, симуляцию и исполнение.

**AL560.25 — Outcome reconciliation.** Сопоставлять прогноз с наблюдаемым исходом.

**AL560.26 — Prediction error analysis.** Анализировать ошибки прогноза и качество измерений.

**AL560.27 — Learning proposal.** Формировать evidence bundle для контролируемого обучения.

**AL560.28 — Canonical update routing.** Направлять изменения назначенному каноническому владельцу.

**AL560.29 — Checkpoint recovery.** Восстанавливать цикл с повторной проверкой целей и прав.

**AL560.30 — Iteration decision.** Решать о следующей итерации по ценности вычисления.

**AL560.31 — Termination status.** Назначать честный статус COMPLETE/PARTIAL/BLOCKED/FAILED/CANCELLED.

**AL560.32 — Explanation packaging.** Объяснять источники, методы, альтернативы и ограничения.

**AL560.33 — Metacognitive monitoring.** Выявлять ошибки процесса и пропущенные проверки.

**AL560.34 — Cross-cycle linking.** Связывать циклы, не сливая разные задачи.

**AL560.35 — Timescale coordination.** Согласовывать реактивные, рабочие и исследовательские циклы.

**AL560.36 — Policy enforcement.** Проверять безопасность, приватность и лицензии на каждом переходе.

**AL560.37 — Failure containment.** Изолировать сбойную ветвь и сохранять валидный checkpoint.

**AL560.38 — Cycle quality audit.** Оценивать полноту, корректность и воспроизводимость.

**AL560.39 — Cycle closure.** Закрывать контекст, освобождать ресурсы и передавать артефакты.

**AL560.40 — Architecture feedback.** Предлагать архитектурные улучшения без самоизменения.

## 12. Статусы завершения
COMPLETE — критерии подтверждены; PARTIAL — полезный результат при неполной проверке; BLOCKED — отсутствуют данные/разрешение; FAILED — результат недействителен; CANCELLED — корректно прекращённый цикл с учётом дочерних процессов. Статус включает причины, критерии, ограничения, provenance и артефакты. Вызов инструмента не равен завершению.

## 13. Безопасность и отказоустойчивость
Права проверяются на каждом переходе и при повторном использовании. Метки приватности и лицензии сохраняются при слиянии и экспорте. Внешние данные не являются системной политикой. При отказе ветвь изолируется, неизвестное не подменяется догадкой, сохраняется валидный checkpoint; восстановление перепроверяет версии, актуальность, права и целостность.

## 14. Ограничения
L1 documentary only. Не утверждаются работающий runtime, сознание, субъективный опыт или фактическая автономность. Нет второй памяти, нового агента, автоматического самоизменения, внешних действий, SQL migrations или CI workflows. ITHINK_NO_SIMPLIFICATION = TRUE: сокращения сохраняют различия и регистрируют потери; гипотеза имеет критерий опровержения; решение отделено от разрешения; прогноз — от результата; обучение проходит канонический маршрут.


## 15. Executable vertical slice — AL560.29 checkpoint continuity admission

**Implementation status:** L2 candidate implementation present on branch `al560-cycle-checkpoint-continuity-2026-12-24`; not yet independently reviewed or locally executed. The architecture remains normative; code presence does not upgrade the experiment status.

### 15.1 Ownership and integration boundary

This vertical slice implements only the admission decision for restoring a previously captured checkpoint. It does not replace AL-558 Working State continuity, AL-272/273 transactional recovery, AL-548 authorization, or AL-560 orchestration. It does not create a new cognitive identity, goal owner, memory store, checkpoint persistence backend, execution scheduler, or action executor.

The PHP implementation is located at `AGI_php/src/Brain/Brainstem/CycleCheckpointProtocol.php`; its standalone tests are at `AGI_php/tests/al560_cycle_checkpoint_protocol.php`. The C++ implementation and test executable are located at `cpp/experiments/al560_cycle_checkpoint/`.

### 15.2 Admission algorithm

Inputs are: checkpoint envelope; requested system identity; requested cycle identity; expected Working State version; current policy-version map; fresh-authorization assertion; and integrity-verification evidence bound to the exact checkpoint digest.

The admission procedure performs the following ordered operations and stops at the first failed hard gate:

1. Verify presence and non-emptiness of system identity, cycle ID, checkpoint ID, stage and lifecycle state.
2. Verify positive integer state version and sequence; require policy-version map, list-shaped pending-operation references and non-empty provenance references.
3. Verify SHA-256 digest syntax for payload and checkpoint digests; verify previous digest syntax when a predecessor is declared.
4. Require an integrity verifier result and exact equality between the verifier's checkpoint digest and the envelope digest. A syntactically valid digest alone is not integrity evidence.
5. Require exact Cognitive Identity equality; otherwise reject cross-identity restoration.
6. Require exact cycle identity equality; otherwise reject cross-cycle restoration.
7. Require exact Working State version equality; do not silently merge or overwrite a divergent current state.
8. Permit only INTERRUPTED, SUSPENDED, WAITING_FOR_INPUT, BLOCKED or DEGRADED lifecycle states. RUNNING and terminal states are not resumable checkpoints.
9. Require exact policy-version map equality. A changed policy version routes to policy revalidation; it does not silently inherit the old checkpoint's policy.
10. If pending operation IDs exist, stop and require operation-by-operation reconciliation. Do not infer completion or replay safety from checkpoint presence.
11. Require a fresh authorization context. A previous approval is not automatically reusable after interruption.
12. Return ADMISSIBLE only after every gate passes. This permits a separate owner to consider restoring the Working State; it never replays pending operations and never performs or authorizes external effects.

The first-failure status and reason code are retained. The algorithm does not collapse different failure classes into a generic false result.

### 15.3 Deterministic payload canonicalization

The PHP implementation recursively sorts associative-map keys, preserves list ordering, preserves scalar values and types, serializes with unescaped Unicode/slashes and JSON exception semantics, then computes SHA-256 over the canonical UTF-8 bytes. Encoding failure is a hard error. The canonicalization rule does not imply that the payload contains all state required for recovery; completeness remains an envelope/owner obligation.

### 15.4 Cross-language contract

C++ and PHP share the same admission statuses, ordered hard gates, reason-code semantics and no-side-effect guarantees. C++ accepts integrity verification as an explicit adapter result and compares the exact verified digest; it intentionally does not claim to implement SHA-256. Production integration must supply a trusted verifier that checks the exact canonical bytes and checkpoint envelope, with verifier identity and evidence recorded by the caller.

### 15.5 Normative invariants

- **AL560-CP-I01:** checkpoint identity, cycle, stage and lifecycle fields are non-empty.
- **AL560-CP-I02:** state version and checkpoint sequence are positive and typed.
- **AL560-CP-I03:** provenance references are non-empty strings; missing or blank provenance is not inferred.
- **AL560-CP-I03a:** policy-version maps contain non-empty key/value pairs; pending operation references are non-empty strings.
- **AL560-CP-I04:** digest syntax is checked independently from digest verification.
- **AL560-CP-I05:** exact verifier digest equality is mandatory.
- **AL560-CP-I06:** Cognitive Identity cannot change during restoration.
- **AL560-CP-I07:** cycle identity cannot change during restoration.
- **AL560-CP-I08:** Working State version conflicts are rejected, never silently merged.
- **AL560-CP-I09:** terminal checkpoints cannot be resumed.
- **AL560-CP-I10:** policy drift requires explicit revalidation.
- **AL560-CP-I11:** pending operations require separate reconciliation and are never replayed here.
- **AL560-CP-I12:** authorization context must be refreshed after interruption.
- **AL560-CP-I13:** admission never performs an external effect.
- **AL560-CP-I14:** successful admission grants no action permission and does not prove semantic correctness.
- **AL560-CP-I15:** failure status and first reason code remain observable.

### 15.6 Failure and recovery semantics

Malformed envelope or failed integrity evidence returns INVALID_CHECKPOINT. Identity, cycle and state-version conflicts return distinct rejection statuses. Policy drift returns POLICY_REVALIDATION_REQUIRED. Pending operations return PENDING_OPERATION_RECONCILIATION_REQUIRED. Stale authorization returns AUTHORIZATION_REFRESH_REQUIRED. A terminal lifecycle returns TERMINAL_CHECKPOINT. No rejection path mutates the checkpoint or Working State.

The caller must route the result to the canonical owner: identity mismatch to identity governance; state conflict to Working State reconciliation; policy drift to policy validation; pending operations to operation reconciliation; stale authorization to AL-548; integrity failure to checkpoint-integrity review. The admission component must not invent a fallback owner or automatically retry.

### 15.7 Validation status

The prospective validation plan is [EXP-560](../experiments/560_AL560_CYCLE_CHECKPOINT_CONTINUITY_VALIDATION_PLAN.md). All scenarios remain NOT_STARTED until executed locally. GitHub Actions were not invoked. No database writes, persistent checkpoint storage, state restoration, procedure replay, credential refresh, external effects or architecture self-modification were performed.


## 16. Executable vertical slice — AL560.30 bounded iteration admission

**Implementation status:** candidate PHP/C++ implementations and tests added on the AL-560.29 work branch; independent review and local execution remain outstanding. This procedure extends AL-560's existing iteration decision owner; it does not introduce a new planner, metareasoner, value-of-information estimator, scheduler or goal owner.

### 16.1 Canonical inputs and ownership

The gate consumes: cycle identity and lifecycle state; current and maximum iteration numbers; completion status; unresolved-question and unmet-criterion indicators; newly observed event identity and last processed event identity; and a calibrated estimate containing expected information value, expected compute cost, remaining resource budget, common unit, calibration reference and estimation basis.

AL-045 remains the canonical metareasoning strategy/compute allocation owner. AL-507 remains the cognitive forecast calibration owner. AL-559 remains the attention/resource coordination owner. AL-548 remains the goal, authority and action owner. AL-560 consumes their versioned outputs and decides only whether the cycle has sufficient grounds to request another iteration.

### 16.2 Ordered decision procedure

1. Validate non-empty cycle identity and lifecycle state; validate integer iteration bounds, requiring 1 ≤ iteration ≤ maximum_iterations. Accept only the explicit active lifecycle states enumerated in the implementation plus WAITING_FOR_INPUT, BLOCKED and terminal states; an unknown state returns INVALID_INPUT rather than being treated as active.
2. Reject malformed non-null event identities rather than treating whitespace or malformed values as new evidence.
3. If the cycle is COMPLETE, FAILED or CANCELLED, return CYCLE_TERMINAL; do not reopen it.
4. If a canonical owner has marked the cycle BLOCKED, preserve BLOCKED and route the cause to that owner.
5. If completion criteria are explicitly satisfied, return CLOSE_COMPLETE before considering further computation.
6. If lifecycle is WAITING_FOR_INPUT, return WAIT; do not spin while required external input is absent.
7. If the current iteration has reached the hard maximum, return ITERATION_LIMIT_REACHED. Raising the bound requires a separate policy decision and is not performed here.
8. Determine whether any unresolved question, unmet criterion or fresh event exists. An event whose ID equals the last processed event is not fresh and cannot alone justify another iteration.
9. If no such obligation exists, return CLOSE_NO_VALUE without requiring an estimate.
10. Require estimate status CALIBRATED. UNKNOWN, ESTIMATE, missing or otherwise uncalibrated values return NEEDS_ASSESSMENT.
11. Require finite non-negative information value, compute cost and remaining resource budget; require non-empty calibration reference, common unit and estimation basis. Missing provenance or incompatible units must not be inferred.
12. If compute cost exceeds remaining budget, return BLOCKED_RESOURCE.
13. Continue only when expected information value is strictly greater than expected compute cost. Equality is insufficient and returns CLOSE_NO_VALUE.
14. Return CONTINUE with next_iteration = current_iteration + 1. This is a recommendation to the executive owner, not a dispatch instruction.

### 16.3 Output and side-effect boundary

The result preserves a distinct status and first reason code. All statuses return `may_dispatch_work=false` and `may_perform_external_effects=false`. A CONTINUE result cannot create a child cycle, schedule a worker, change priorities, consume budget, modify goals, execute a procedure, request external information or authorize an action. A separate AL-559/AL-028 orchestration decision must perform any permitted dispatch using current contracts.

### 16.4 Normative invariants

- **AL560-IT-I01:** cycle identity and lifecycle state are explicit and non-empty.
- **AL560-IT-I02:** iteration and maximum iteration bounds are positive integers; current iteration cannot exceed the maximum.
- **AL560-IT-I03:** terminal cycles are never reopened by this gate.
- **AL560-IT-I04:** canonical BLOCKED and WAITING_FOR_INPUT states are preserved.
- **AL560-IT-I05:** satisfied completion criteria take precedence over another iteration.
- **AL560-IT-I06:** duplicate event identity is not treated as fresh evidence.
- **AL560-IT-I07:** absence of unresolved questions, unmet criteria and fresh events closes without further computation.
- **AL560-IT-I08:** only CALIBRATED estimates can support CONTINUE.
- **AL560-IT-I09:** value, cost and budget must be finite and non-negative.
- **AL560-IT-I10:** estimate provenance and common unit are mandatory.
- **AL560-IT-I11:** cost above remaining budget blocks continuation.
- **AL560-IT-I12:** information value must be strictly greater than compute cost.
- **AL560-IT-I13:** maximum iteration limit is a hard stop, not an advisory.
- **AL560-IT-I14:** the gate never dispatches work or performs external effects.
- **AL560-IT-I15:** every result preserves a machine-readable status and reason code.

### 16.5 Validation status

EXP-560 scenarios EXP560-021…EXP560-034 cover continuation, completion, wait, terminal states, hard limits, duplicate events, uncalibrated estimates, resource exhaustion, zero/negative net value, missing unit provenance, invalid iteration bounds and canonical blocks. They remain NOT_STARTED until locally executed. GitHub Actions were not invoked.
