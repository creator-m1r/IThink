# AL-AR04-337 — Outcome Attribution & Experience-to-Improvement Readiness Governance

**ID:** AL-AR04-337  
**Статус:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Уровень:** L1 — architecture specification  
**Research:** 36  
**Validation plan:** EXP-249  
**Base dependency:** AL-AR04-336  
**Domain:** read-only cross-owner coordination and audit of evidence needed to learn from decision outcomes without confusing decision quality, execution quality, environmental effects, measurement defects, luck and hindsight reconstruction.

---

## 1. Назначение

AL-337 формализует переход от накопленного опыта к обоснованному предложению об улучшении единого цифрового мозга.

Цель не в том, чтобы автоматически вознаграждать удачные решения и наказывать неудачные. Цель — установить, что именно произошло после решения, какие результаты действительно связаны с ним, какие факторы могли повлиять на результат, какие части процесса были контролируемы, какие выводы допустимы и достаточно ли доказательств для передачи предложения на изменение.

AL-337 отвечает на вопрос:

> Какие проверенные сведения об исходе конкретного решения и его исполнении позволяют сделать ограниченный вывод о качестве решения, стратегии, прогноза или алгоритма — и какие дополнительные проверки необходимы до изменения будущего поведения системы?

Это cross-owner governance/audit layer. AL-337 не создаёт собственную теорию причинности, не вычисляет prediction error заново, не исполняет counterfactual simulation, не оценивает заново прогнозные метрики и не изменяет policy/model/knowledge.

### 1.1. Основной архитектурный риск

Один и тот же наблюдаемый outcome может быть следствием разных комбинаций:
- корректного или ошибочного выбора;
- корректного или ошибочного исполнения;
- изменения внешней среды;
- неполных или ошибочных исходных данных;
- случайной вариативности;
- вмешательства другого участника/системы;
- изменения условий после решения;
- несовпадения критерия результата и фактически измеряемого показателя;
- задержки, цензурирования или неполноты наблюдения;
- ошибочной привязки результата к исходному решению.

Поэтому AL-337 запрещает простую схему «успех = хорошее решение; неудача = плохое решение». Один outcome может подтверждать один компонент и опровергать другой. Причина может оставаться неизвестной, множественной или неидентифицируемой.

### 1.2. Основной результат

AL-337 формирует **Outcome Learning Readiness Audit** — request-scoped read-only отчёт, который:
- связывает exact decision, plan, execution, prediction and outcome refs;
- проверяет сопоставимость цели и фактического результата;
- проверяет временную связь и задержку обратной связи;
- различает решение, исполнение, среду, измерение и случайность;
- потребляет owner-issued discrepancy, causal and hypothesis findings;
- сохраняет альтернативные объяснения и неопределённость;
- проверяет, не подменяется ли фактическая история hindsight knowledge;
- оценивает полноту evidence для каждого proposed learning claim;
- определяет, какой canonical owner должен получить материал;
- формирует условия, которые необходимо выполнить до governed revision.

Отчёт не является доказательством причинности и не даёт разрешения на изменение системы.

## 2. Архитектурная граница и защита от дублирования

### 2.1. Canonical owners

| Owner | Каноническая ответственность | Использование в AL-337 |
|---|---|---|
| AL-073 | CognitiveTask and shared WorkingState | Получает task/goal context refs; не создаёт копию task |
| AL-028 | Runtime dispatch, execution packet, execution event, delivery, retry, pause/resume, cancellation and compensation | Использует execution receipts/events to distinguish intended action from actual execution; не управляет runtime |
| AL-130 | CognitiveTrace, DecisionRecord, discrepancy diagnosis, forensic trace and replay | Использует exact decision/trace/discrepancy findings; не диагностирует повторно и не выполняет replay |
| AL-131 | Hypothesis lifecycle | Использует registered competing hypotheses and their lifecycle; не создаёт отдельный hypothesis registry |
| AL-050 | Evidence/provenance lifecycle | Использует source lineage, evidence quality and status; не ведёт provenance |
| AL-074 / Memory Core | Canonical persistence, event/episode persistence, snapshots and transactions | Читает immutable refs; не создаёт outcome ledger or SQL schema |
| AL-107 | Uncertainty representation | Использует typed uncertainty; не создаёт универсальный confidence score |
| AL-113 / AL-247 | Canonical World Model, prediction and counterfactual simulation | Использует model/prediction/rollout/outcome refs; не строит модель и не запускает симуляцию |
| AL-272-37 | Prediction lifecycle, observation matching, prediction error, discrepancy classification, calibration and governed model-update proposals | Канонический владелец prediction-error learning; AL-337 не пересчитывает forecast errors и не создаёт конкурирующий learning loop |
| AL-272-56 | Self-model, capability interpretation, metacognitive monitoring, cognitive episodes and learning-outcome interpretation | Использует capability/episode/self-model refs; не меняет self-model или capability status |
| AL-230 | Civilian strategic analysis, situation snapshots, source assessment, competing hypotheses, indicators, scenarios and AnalysisDecisionLog | Использует analytical decision/outcome context where relevant; не дублирует стратегический анализ |
| AL-329 | Forecast reliability surveillance, drift, coverage, dependence, outcome delay and degradation governance | Использует reliability incidents and monitoring coverage; не копирует detector logic |
| AL-330 | Governed knowledge/model revision lifecycle, impact, approval, rollback and post-change verification | Получает evidence dossier as a candidate input; AL-337 не создаёт change case и не commits changes |
| AL-336 | Evidence-bound decision explanation fidelity and post-hoc rationalization audit | Использует fidelity findings to prevent hindsight claims being presented as original knowledge |
| AL-331 | Assessment instruments, protocols, manifests and evaluation receipts | Использует valid evaluation receipts; не переоценивает instrument or result |
| AL-333 | Event assertion semantics and temporal/causal claim conformance | Использует typed event and causal assertion semantics |
| AL-334 | Cross-owner state-transition contract completeness audit | Использует relevant owner-authored transition evidence; не повторяет transition audit |

### 2.2. AL-337 owns

1. Read-only integration contract for cross-domain decision-to-outcome learning evidence.
2. Exact linking of decision, goal, plan, execution, forecast, observation and outcome refs.
3. Completeness checks for the outcome-to-decision evidence chain.
4. Distinction between intended action, dispatched action, delivered action, executed action and verified outcome.
5. Distinction between decision-quality evidence and execution-quality evidence.
6. Cross-owner reconciliation of attribution scope, time horizon and outcome definition.
7. Detection of temporal proximity being incorrectly presented as causal attribution.
8. Detection of hindsight leakage, outcome-selection bias and survivorship bias in a proposed learning claim.
9. Preservation of competing explanations, non-identifiability and missing evidence.
10. Verification that a learning proposal cites appropriate owner-issued evidence and validation receipts.
11. Routing of evidence gaps and proposed improvement dossiers to existing canonical owners.
12. Deterministic readiness audit without canonical mutation.

### 2.3. AL-337 does NOT own

- creation of DecisionRecord, CognitiveTrace, ExecutionEvent, PredictionRecord, ObservationRecord or OutcomeRecord;
- canonical outcome matching, forecast evaluation, prediction-error calculation or calibration;
- causal identification, counterfactual estimation, simulation or event reconstruction;
- hypothesis registry or scientific claim assessment;
- strategy selection, action planning, dispatch, retry, cancellation or execution;
- capability scoring or self-model mutation;
- policy learning, reward-function definition, weight updates, parameter updates, fine-tuning or model editing;
- autonomous change approval, deployment, rollback or memory write;
- a new persistent LearningEpisode, ExperienceRecord, OutcomeLedger, attribution database or SQL table.

AL-337 does not own the learning algorithm itself. It checks whether the evidence required by existing learning/update owners is present, compatible, traceable and honestly qualified.

## 3. Термины и обязательные различения

- **Goal criterion:** заранее установленное условие, по которому определяется достижение цели.
- **Decision:** выбор/утверждение варианта в пределах полномочий.
- **Plan:** спецификация предполагаемой последовательности действий.
- **Dispatch:** передача команды исполнительной системе.
- **Delivery:** подтверждение доставки команды/пакета.
- **Execution:** фактическое выполнение действия с execution evidence.
- **Execution fidelity:** соответствие выполнения плану/контракту.
- **Outcome:** наблюдённое состояние/событие, связанное с целью по declared matching contract.
- **Outcome verification:** проверка достоверности и применимости результата.
- **Decision quality:** качество выбора относительно доступных на тот момент знаний, альтернатив, критериев и ограничений.
- **Execution quality:** соответствие фактического выполнения требуемому действию.
- **Attribution:** оценка вклада конкретного фактора/действия в outcome по явному методу и evidence.
- **Temporal credit:** ограниченная оценка связи между действиями и отложенными результатами с учётом временного горизонта.
- **Hindsight evidence:** сведения, появившиеся или ставшие доступными после исходного решения.
- **Luck/exogenous variation:** вариативность, не контролируемая рассматриваемым decision/action в пределах модели.
- **Counterfactual estimate:** гипотетический результат отдельной альтернативной ветви, не являющийся наблюдённым фактом.
- **Learning claim:** утверждение о том, что именно следует изменить или сохранить на основании опыта.
- **Learning readiness:** достаточность доказательств для передачи learning claim на проверку canonical owner; не разрешение на изменение.
- **Not identifiable:** имеющиеся данные не позволяют надёжно отделить вклады/причины.
- **No outcome:** требуемое наблюдение не получено; это не равнозначно отрицательному outcome.

## 4. Outcome-to-learning input contract

### 4.1. Required request anchors

- exact CognitiveTask/goal ref and goal version;
- decision ref/version and decision timestamp;
- plan/action candidate refs and versions;
- runtime execution refs, where action was dispatched;
- original prediction/forecast refs and frozen evaluation protocol, where applicable;
- observation/outcome refs and their verification status;
- relevant AL-130 discrepancy/causal diagnosis refs;
- relevant AL-131 competing hypothesis refs;
- AL-335/AL-336 reports where version or historical explanation integrity matters;
- relevant AL-329 reliability/coverage status for forecast-driven decisions;
- evaluation protocol and success/failure/constraint criteria;
- scope, domain, time horizon and applicability envelope;
- actor/authority and human approval refs where relevant.

Missing anchors do not get synthesized. The report can be PARTIAL, UNKNOWN or NOT_ASSESSABLE.

### 4.2. Outcome evidence binding types

- GOAL_CRITERION_REF;
- DECISION_RECORD_REF;
- PLAN_VERSION_REF;
- EXECUTION_PACKET_REF;
- DISPATCH_RECEIPT_REF;
- DELIVERY_RECEIPT_REF;
- EXECUTION_EVENT_REF;
- EXECUTION_DEVIATION_REF;
- PREDICTION_RECORD_REF;
- OBSERVATION_MATCH_REF;
- VERIFIED_OUTCOME_REF;
- MEASUREMENT_QUALITY_REF;
- ENVIRONMENT_CHANGE_REF;
- EXTERNAL_INTERVENTION_REF;
- CAUSAL_DIAGNOSIS_REF;
- COMPETING_HYPOTHESIS_REF;
- COUNTERFACTUAL_BRANCH_REF;
- CAPABILITY_ASSESSMENT_REF;
- RELIABILITY_INCIDENT_REF;
- POST_CHANGE_VERIFICATION_REF;
- HUMAN_REVIEW_REF;
- OWNER_UNAVAILABLE;
- NO_BINDING.

The binding describes an existing relation. AL-337 may not upgrade an execution event into a verified outcome, a prediction match into causal proof or a human review request into approval.

### 4.3. Learning claim projection

A proposed learning claim must expose:
- exact claim ID and text;
- target owner and target object/component;
- claim class: preserve, correct, narrow applicability, expand applicability, add dependency, change procedure, change measurement, investigate, collect more evidence, no change;
- supporting evidence refs;
- contradictory and disconfirming refs;
- method of attribution, if any;
- target time horizon and domain;
- assumptions and uncertainty;
- expected discriminating observations;
- proposed validation protocol;
- rollback/reversal and safety constraints;
- required human/owner approval.

## 5. Attribution dimensions

Each case is assessed on independent dimensions; no one dimension substitutes for another.

1. **Goal validity:** was the criterion explicit, measurable and authorized?
2. **Decision-context validity:** were decision-time facts, assumptions, constraints and versions valid?
3. **Plan validity:** did the plan represent the selected option and its declared conditions?
4. **Dispatch fidelity:** was the intended instruction actually dispatched?
5. **Delivery fidelity:** was it delivered to the intended executor?
6. **Execution fidelity:** did the executor perform the intended action within tolerances?
7. **Observation validity:** does the measurement refer to the correct entity, variable, units, time and method?
8. **Outcome validity:** does the observed result satisfy the declared matching and verification contract?
9. **Temporal attribution:** is the result inside the declared attribution horizon and temporal scope?
10. **Environmental stability:** did relevant external conditions remain within the declared envelope?
11. **Causal attribution:** is there owner-issued causal evidence, or is contribution non-identifiable?
12. **Forecast consistency:** was the original prediction frozen and evaluated under its original protocol?
13. **Alternative explanation coverage:** are plausible competing explanations preserved and tested?
14. **Learning transfer validity:** does evidence support the proposed target domain, or only the original case?
15. **Revision readiness:** have independent validation, risk review and owner approval requirements been identified?

No global scalar score is produced. Each dimension carries its own evidence, status and limitation.

## 6. Outcome and attribution classifications

### 6.1. Outcome observation status

- VERIFIED_MATCH;
- VERIFIED_MISMATCH;
- PARTIAL_OBSERVATION;
- AMBIGUOUS_MATCH;
- CENSORED;
- DELAYED;
- UNAVAILABLE;
- INVALID_MEASUREMENT;
- NOT_COMPARABLE;
- NOT_ASSESSED.

### 6.2. Execution status

- NOT_DISPATCHED;
- DISPATCHED_UNCONFIRMED;
- DELIVERED_UNCONFIRMED;
- EXECUTED_AS_SPECIFIED;
- EXECUTED_WITH_DEVIATION;
- PARTIALLY_EXECUTED;
- EXECUTION_FAILED;
- EXECUTION_UNKNOWN;
- NOT_APPLICABLE.

### 6.3. Attribution status

- ATTRIBUTION_SUPPORTED_WITHIN_SCOPE;
- CONTRIBUTION_SUPPORTED_NOT_EXCLUSIVE;
- DECISION_CONTRIBUTION_NOT_IDENTIFIED;
- EXECUTION_DEVIATION_SUPPORTED;
- ENVIRONMENTAL_CONTRIBUTION_SUPPORTED;
- MEASUREMENT_DEFECT_SUPPORTED;
- MULTIPLE_CONTRIBUTIONS_POSSIBLE;
- COUNTERFACTUAL_ONLY;
- ASSOCIATION_ONLY;
- UNKNOWN;
- NOT_ASSESSED.

These are audit classifications, not canonical causal conclusions. Any causal finding must be issued by the relevant causal owner.

### 6.4. Learning readiness

- **READY_FOR_OWNER_REVIEW:** required evidence is bound and no blocking gap is known; no update authority.
- **READY_WITH_LIMITATIONS:** evidence is sufficient for a narrow proposal with explicit limitations.
- **MORE_EVIDENCE_REQUIRED:** a discriminating observation, test or owner response is missing.
- **ATTRIBUTION_UNRESOLVED:** causal contribution cannot be identified under current evidence.
- **BLOCKED_BY_INVALID_INPUT:** identity, time, measurement or version contract is invalid.
- **NO_CHANGE_JUSTIFIED:** evidence does not justify a change; preserve current baseline.
- **NOT_ASSESSED:** audit not performed.

A readiness status never means that a proposed change is true, safe, approved or ready to deploy.

## 7. Temporal credit and delayed outcomes

1. The attribution horizon is declared before outcome inspection whenever the domain permits.
2. Immediate, delayed and cumulative outcomes remain distinct.
3. A delayed outcome must retain the chain of intermediate decisions and executions.
4. The system must not assign the whole outcome to the most recent action solely because it is temporally closest.
5. When several decisions/actions could contribute, retain the candidate set and evidence for each.
6. When the relevant time window expires without observable outcome, classify as CENSORED/UNAVAILABLE/EXPIRED under the source owner contract, not automatically failure.
7. When new information resolves earlier ambiguity, update attribution as a new version while preserving the original decision-time knowledge boundary.
8. If temporal order is incomparable, do not manufacture a total order.
9. Attribution across transposed/repeated states requires exact episode and state identity; similar states are not identical states.
10. Outcome delay and censoring are not silently converted to negative reward.

## 8. Decision, execution, environment and measurement decomposition

For each case, construct a typed evidence matrix:

| Component | Questions | Evidence owner |
|---|---|---|
| Decision | Was the choice justified by the information and criteria available then? | AL-130, AL-230, AL-336, relevant decision owner |
| Plan | Did the plan encode the selected choice and constraints? | planning/plan owner |
| Dispatch/delivery | Was the intended command sent and received? | AL-028 |
| Execution | Was the action performed as specified? | AL-028 and domain executor |
| Measurement | Was the outcome measured correctly? | observation/measurement owner |
| Environment | Did relevant conditions change? | World Model/domain owners |
| Forecast | Was the expected result registered and evaluated correctly? | AL-247, AL-272-37, AL-329 |
| Causal contribution | Which factors plausibly contributed under a declared method? | AL-130 and causal owners |
| Capability | Was the task inside demonstrated capability and applicability bounds? | AL-272-56, AL-331 |
| Revision | What changes are justified and authorized? | AL-330 and canonical target owner |

A case may contain multiple simultaneous defects. For example, an incorrect decision and an execution deviation can coexist; identifying one does not erase the other.

## 9. Competing explanations and counterfactual discipline

AL-337 consumes, but does not generate, causal explanations.

For each material outcome discrepancy:
- preserve all owner-issued competing hypotheses;
- distinguish confirmed, supported, contradicted, speculative and unresolved;
- bind each hypothesis to evidence and its declared scope;
- record what observation would discriminate between hypotheses;
- preserve failed tests and null results;
- identify shared evidence/dependency so correlated hypotheses are not counted as independent;
- distinguish counterfactual model output from observed outcome;
- distinguish retrospective inference from contemporaneous knowledge.

Counterfactual estimates may be used only when their owner provides exact branch identity, intervention, fixed variables, model version, assumptions and evaluation limits. A counterfactual estimate does not establish that the alternative action would actually have produced that result.

## 10. Experience-to-improvement readiness

### 10.1. Permitted learning claim classes

- PRESERVE_CURRENT_RULE: evidence supports retaining current behavior within scope.
- NARROW_APPLICABILITY: evidence suggests the rule/model is unreliable in a bounded context.
- EXPAND_APPLICABILITY_CANDIDATE: evidence supports a proposed wider domain, subject to independent validation.
- CORRECT_KNOWLEDGE_CANDIDATE: evidence suggests a factual/relational correction.
- REVISE_ALGORITHM_CANDIDATE: evidence suggests a procedural defect.
- REVISE_MEASUREMENT_CANDIDATE: evidence suggests a measurement or matching defect.
- REVISE_EXECUTION_CONTRACT_CANDIDATE: evidence suggests a dispatch/delivery/execution contract issue.
- ADD_DEPENDENCY_CANDIDATE: a missing precondition/dependency is indicated.
- NEW_EXPERIMENT_REQUIRED: current evidence cannot discriminate among hypotheses.
- NO_CHANGE: no justified update.
- DEFERRED: evidence or authority is insufficient.

### 10.2. Required dossier

Every improvement proposal passed to an owner includes:
- baseline object and exact version;
- decision, plan, execution, prediction and outcome refs;
- outcome verification and measurement quality;
- attribution method and limitations;
- competing hypotheses and counterevidence;
- scope/applicability boundary;
- expected discriminating predictions;
- independent holdout/replication plan;
- regression and retention tests;
- safety, privacy and policy impact;
- rollback/reversal requirement;
- canonical target owner and approval route.

### 10.3. No autonomous update

AL-337 cannot:
- alter a rule because it was rewarded;
- alter a goal or reward definition;
- change a model parameter or weight;
- promote a capability;
- merge a new fact into canonical World Model;
- change an algorithm's routing or ownership;
- approve or deploy a revision.

It may only return a structured evidence-readiness report to the canonical owner. AL-330 coordinates governed revision cases; the relevant canonical owner performs the authorized change.

## 11. Ten transient read-only projections

These are request-scoped projections, not persistent entities, tables or ledgers.

### 11.1. GoalAndDecisionAnchorProjection
Exact goal criterion, DecisionRecord, decision time, task and authority refs.

### 11.2. PlanExecutionChainProjection
Plan version, dispatch, delivery, execution, deviations, completion and compensation refs.

### 11.3. PredictionOutcomeProjection
Frozen prediction, original evaluation protocol, observation match, outcome verification and horizon refs.

### 11.4. TemporalCreditWindowProjection
Attribution horizon, delay, intermediate episodes, repeated states, censoring and temporal-order constraints.

### 11.5. MeasurementAndEnvironmentProjection
Measurement quality, source changes, units, conditions, external interventions and environmental envelope.

### 11.6. CompetingAttributionProjection
Owner-issued causal diagnoses, alternative hypotheses, counterevidence, uncertainty and identifiability.

### 11.7. DecisionExecutionQualityProjection
Independent decision-quality and execution-fidelity evidence, without collapsing them into one score.

### 11.8. HindsightAndSelectionBiasProjection
Post-decision evidence, outcome-dependent sample selection, survivorship, omitted failures and changed evaluation criteria.

### 11.9. LearningClaimReadinessProjection
Candidate learning claims, exact baseline, target owner, evidence closure, independent validation and approval requirements.

### 11.10. OutcomeLearningReadinessAudit
Dimension-level findings, missing evidence, status, owner routing, audit rule version and explicit non-claims.

## 12. Алгоритмы AL337.01–AL337.36

### AL337.01 — Разрешить канонические anchors
Получить exact goal, DecisionRecord, task and authority refs. Отсутствующие ID не создавать.

### AL337.02 — Зафиксировать исходный baseline
Разрешить exact plan, algorithm, model, policy and version bundle, действовавшие на момент решения. Не заменять их текущими версиями.

### AL337.03 — Разрешить критерий результата
Получить заранее объявленные goal criteria, tolerances, units, measurement method and acceptance rules. Если критерий выбран после outcome, пометить retrospective criterion.

### AL337.04 — Собрать execution chain
Связать plan → dispatch → delivery → execution → completion/compensation refs из AL-028. Не считать dispatch доказательством исполнения.

### AL337.05 — Проверить идентичность действия
Сопоставить intended action, command payload, executor and actual operation. Несовпадение сохранять как execution deviation.

### AL337.06 — Проверить execution fidelity
Потребить owner-issued execution status and tolerances. Не выводить качество исполнения только из успеха/неудачи.

### AL337.07 — Разрешить исходный прогноз
Получить frozen PredictionRecord and evaluation protocol из AL-247/AL-272-37, если прогноз был частью решения.

### AL337.08 — Разрешить outcome
Потребить exact observation/outcome refs and verification status. Не создавать фактическое событие по текстовому отчёту.

### AL337.09 — Проверить matching contract
Проверить entity identity, variable semantics, units, coordinate/time frame, conditions and horizon через canonical matching owner.

### AL337.10 — Проверить measurement quality
Потребить measurement provenance, calibration, missingness, censoring and quality flags. Invalid measurement не считать доказательством ошибочного решения.

### AL337.11 — Проверить temporal attribution window
Сопоставить decision time, execution time, observation time, ingestion time and declared horizon. Несопоставимые clock domains сохранять.

### AL337.12 — Обработать delayed feedback
Классифицировать immediate, delayed, cumulative, censored and unavailable outcomes. Не конвертировать отсутствие результата в negative reward.

### AL337.13 — Построить candidate dependency path
Использовать существующие task/plan/world-model/causal refs, чтобы перечислить возможные промежуточные зависимости. Не создавать causal graph.

### AL337.14 — Проверить decision-time information boundary
Получить AL-336 fidelity result and exact decision-time evidence. Не использовать hindsight knowledge как первоначальную предпосылку.

### AL337.15 — Разделить decision and execution quality
Сопоставить качество решения с исполнением по отдельным evidence dimensions. Не наказывать стратегию за доказанную исполнительную ошибку.

### AL337.16 — Проверить environmental changes
Потребить owner-issued records о вмешательствах, regime changes, внешних событиях и нарушении assumptions. Не приписывать их решению.

### AL337.17 — Потребить discrepancy diagnosis
Получить AL-130/AL-272-37 typed discrepancy findings and provenance. Не повторять диагностику.

### AL337.18 — Потребить competing hypotheses
Получить AL-131 hypothesis refs, evidence, status, falsifiers and unresolved alternatives. Не выбирать фаворита самостоятельно.

### AL337.19 — Проверить attribution method
Убедиться, что метод, scope, assumptions, horizon, variables and uncertainty объявлены canonical causal owner. Без метода attribution остаётся UNKNOWN/ASSOCIATION_ONLY.

### AL337.20 — Проверить temporal credit allocation
Проверить, не приписан ли весь outcome последнему действию или всей цепочке без основания. Сохранить распределённый/неидентифицируемый вклад.

### AL337.21 — Проверить counterfactual references
Разрешить exact counterfactual branch refs, interventions, fixed variables and model versions. Не запускать simulation.

### AL337.22 — Проверить skill/luck separation
Потребить owner-issued assessment контролируемого вклада, execution fidelity and external variability. Не выдумывать количественное разделение.

### AL337.23 — Проверить causal vs correlational claims
Сопоставить формулировку learning claim с causal status. Association and temporal sequence не повышать до causation.

### AL337.24 — Проверить outcome-selection bias
Найти, не отобраны ли только успешные/неуспешные эпизоды, исключены ли censored cases, changed criteria or missing failures.

### AL337.25 — Проверить survivorship and denominator
Убедиться, что отчёт содержит denominator, excluded episodes, unresolved cases and selection rule. Нельзя считать только дошедшие до результата случаи всей популяцией.

### AL337.26 — Проверить calibration and reliability context
Потребить AL-329 reliability, coverage, dependence and outcome-delay status; не считать один результат доказательством устойчивого качества.

### AL337.27 — Проверить capability applicability
Потребить AL-272-56 self-model and AL-331 assessment evidence. Не выводить capability promotion из одного успеха.

### AL337.28 — Проверить cross-domain transfer
Проверить, совпадают ли target domain, conditions, scale, task distribution and invariants. Transfer claim вне validated envelope блокируется/сужается.

### AL337.29 — Сохранить negative and null outcomes
Проверить включение неудачных гипотез, нулевых результатов, регрессий, censored and ambiguous episodes. Не удалять неудобные наблюдения.

### AL337.30 — Сформировать learning claim candidates
Собрать claims только из owner-issued findings. Каждый claim содержит baseline, target, evidence, counterevidence, scope, uncertainty and expected discriminating result.

### AL337.31 — Проверить независимость валидации
Проверить holdout/replication separation, temporal leakage, repeated tuning and data reuse. Один и тот же sample не объявлять независимым подтверждением.

### AL337.32 — Проверить revision risk and reversibility
Потребить AL-330 change-impact, rollback and approval requirements. Не создавать и не исполнять change transaction.

### AL337.33 — Определить readiness dimension statuses
Для каждой dimension вернуть supported, limited, unresolved, blocked or not assessed. Не сводить несопоставимые измерения к единому score.

### AL337.34 — Маршрутизировать evidence gaps
Назначить canonical owner для missing matching, measurement, execution, causal, capability, forecast or policy evidence. Не выполнять чужую процедуру.

### AL337.35 — Выпустить learning readiness dossier
Сформировать детерминированный read-only пакет с exact refs, rule versions, assumptions, exclusions, owner requests and approval requirements.

### AL337.36 — Проверить отсутствие побочных эффектов
Убедиться, что AL-337 не изменил goal, DecisionRecord, policy, model, algorithm, capability, World Model, memory, execution state or approval. При обнаружении попытки выдать BLOCKING architecture violation.

## 13. Инварианты INV337-01–INV337-44

1. **INV337-01:** AL-337 is a read-only cross-owner evidence-readiness audit.
2. **INV337-02:** AL-337 creates no canonical decision, execution, prediction, observation or outcome record.
3. **INV337-03:** every case is pinned to exact task, goal and decision versions.
4. **INV337-04:** original decision-time baseline is immutable within the audit.
5. **INV337-05:** goal criteria cannot be silently selected or changed after outcome observation.
6. **INV337-06:** plan, dispatch, delivery, execution and verified outcome are distinct.
7. **INV337-07:** dispatch does not prove delivery.
8. **INV337-08:** delivery does not prove execution.
9. **INV337-09:** execution does not prove goal achievement.
10. **INV337-10:** outcome requires canonical observation/matching/verification evidence.
11. **INV337-11:** decision quality and execution fidelity are independent dimensions.
12. **INV337-12:** execution failure does not automatically invalidate decision quality.
13. **INV337-13:** decision failure does not automatically imply execution failure.
14. **INV337-14:** temporal proximity does not establish causality.
15. **INV337-15:** attribution requires declared method, scope, horizon and assumptions.
16. **INV337-16:** multiple contributing causes may coexist.
17. **INV337-17:** non-identifiable attribution remains UNKNOWN/NOT_IDENTIFIABLE.
18. **INV337-18:** delayed outcome remains bound to its original attribution window.
19. **INV337-19:** censored/unavailable outcome is not a negative outcome.
20. **INV337-20:** late-ingested evidence is not assumed available at decision time.
21. **INV337-21:** hindsight knowledge does not rewrite original context.
22. **INV337-22:** counterfactual outcomes never replace observed outcomes.
23. **INV337-23:** AL-337 performs no causal identification or counterfactual simulation.
24. **INV337-24:** AL-130/AL-131 remain owners of discrepancy diagnosis and hypothesis lifecycle.
25. **INV337-25:** AL-247/AL-272-37 remain owners of prediction lifecycle and prediction-error learning.
26. **INV337-26:** AL-028 remains owner of runtime execution lifecycle.
27. **INV337-27:** AL-050/AL-074 remain owners of evidence/provenance and canonical persistence.
28. **INV337-28:** AL-272-56/AL-331 remain owners of capability/self-model interpretation and assessment evidence.
29. **INV337-29:** AL-329 remains owner of forecast reliability surveillance.
30. **INV337-30:** AL-330 remains owner of governed knowledge/model revision.
31. **INV337-31:** AL-336 remains owner of retrospective explanation fidelity audit.
32. **INV337-32:** negative, null, ambiguous and censored cases are retained.
33. **INV337-33:** outcome-selection and survivorship rules are explicit.
34. **INV337-34:** denominator and excluded-case counts accompany aggregate evidence.
35. **INV337-35:** cross-domain transfer requires explicit applicability evidence.
36. **INV337-36:** one successful episode does not establish capability or generalization.
37. **INV337-37:** one failed episode does not establish universal incompetence or model invalidity.
38. **INV337-38:** calibration does not establish causal correctness.
39. **INV337-39:** a proposed learning claim includes supporting and disconfirming evidence.
40. **INV337-40:** independent validation is distinct from training/diagnostic data reuse.
41. **INV337-41:** readiness is not truth, approval, deployment authorization or canonical update.
42. **INV337-42:** no goal, reward, policy, model, algorithm, capability or World Model mutation is permitted.
43. **INV337-43:** no new persistent experience/outcome/attribution ledger or SQL table is introduced.
44. **INV337-44:** same immutable inputs and audit rule versions produce deterministic readiness findings.

## 14. Failure taxonomy

- GOAL_CRITERION_MISSING
- DECISION_ANCHOR_UNRESOLVED
- BASELINE_VERSION_MISMATCH
- PLAN_REF_MISSING
- EXECUTION_CHAIN_INCOMPLETE
- DISPATCH_UNCONFIRMED
- DELIVERY_UNCONFIRMED
- EXECUTION_STATUS_UNKNOWN
- EXECUTION_DEVIATION_UNRESOLVED
- OUTCOME_UNAVAILABLE
- OUTCOME_MATCH_AMBIGUOUS
- MEASUREMENT_INVALID
- TEMPORAL_WINDOW_UNDECLARED
- OUTCOME_DELAY_UNRESOLVED
- CENSORING_NOT_HANDLED
- HINDSIGHT_LEAKAGE
- CAUSAL_METHOD_MISSING
- ATTRIBUTION_NOT_IDENTIFIABLE
- COMPETING_HYPOTHESES_OMITTED
- COUNTERFACTUAL_AS_OBSERVED
- DECISION_EXECUTION_COLLAPSED
- ENVIRONMENT_CHANGE_UNCHECKED
- OUTCOME_SELECTION_BIAS
- SURVIVORSHIP_BIAS
- DENOMINATOR_MISSING
- CROSS_DOMAIN_TRANSFER_UNSUPPORTED
- CALIBRATION_CONTEXT_MISSING
- CAPABILITY_OVERCLAIM
- HOLDOUT_CONTAMINATION
- OWNER_BOUNDARY_VIOLATION
- AUTONOMOUS_UPDATE_ATTEMPT
- CANONICAL_WRITE_ATTEMPT

Severity: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes impact on the declared learning claim, not the probability that a decision was good or bad.

## 15. Метрики

- proportion of cases with complete decision→plan→execution→outcome chain;
- proportion of outcomes independently verified;
- decision/execution separation accuracy;
- temporal-window compliance;
- delayed/censored outcome handling accuracy;
- attribution identifiability coverage;
- unsupported causal-attribution rate;
- competing-hypothesis retention rate;
- hindsight leakage rate;
- measurement mismatch detection rate;
- outcome-selection/survivorship bias detection;
- denominator completeness;
- cross-domain transfer claim precision;
- independent validation coverage;
- learning claims routed to correct canonical owner;
- false-ready rate under independently adjudicated fixtures;
- no-side-effect compliance.

Every metric requires domain, task class, sample denominator, exclusions, horizon, owner method and confidence/uncertainty. A high readiness rate obtained by dropping unknown or censored cases is prohibited.

## 16. EXP-249 validation plan

EXP-249 contains 84 scenarios T249-001–T249-084:
- goal criteria and baseline versions;
- decision/plan/dispatch/delivery/execution chain;
- measurement validity and outcome matching;
- immediate, delayed, cumulative, censored and missing outcomes;
- decision vs execution error separation;
- environmental changes and external interventions;
- temporal credit and multi-step attribution;
- causal identifiability and competing explanations;
- counterfactual and hindsight boundaries;
- selection/survivorship bias and denominator integrity;
- forecast reliability and capability applicability;
- cross-domain transfer and independent validation;
- revision readiness and owner routing;
- prohibited side effects and deterministic audit.

All scenarios are NOT_STARTED. No implementation or test execution is claimed.

## 17. Реализация и maturity

- **L1:** specification, Research 36 and EXP-249 written.
- **L2:** not implemented. No new attribution engine, learning store, reward function, optimizer, policy updater or SQL schema is claimed.
- **L3:** not independently validated.
- **L4:** not reached.

Future implementation should be a pure/read-only integration adapter over existing canonical owner APIs. API/schema confirmation is mandatory before implementation. Missing owner interfaces must produce an explicit integration gap, not a parallel shadow implementation.

No runtime inspection, SQL inspection, fixtures, tests, benchmarks, independent validation or GitHub Actions/CI execution is claimed.

## 18. Интеграционный маршрут

1. AL-073 supplies task and goal context.
2. Decision owner/AL-130 supplies exact DecisionRecord and trace/discrepancy evidence.
3. Planning owner supplies exact plan and selected action refs.
4. AL-028 supplies dispatch, delivery and execution evidence.
5. AL-247/AL-272-37 supply frozen prediction, observation match, prediction error and forecast learning evidence.
6. AL-050/AL-074 supply evidence provenance and immutable canonical refs.
7. AL-131 supplies competing hypothesis lifecycle and status.
8. AL-107 supplies typed uncertainty.
9. AL-230 supplies strategic-analysis snapshot, assumptions, alternatives and AnalysisDecisionLog when relevant.
10. AL-329 supplies reliability, drift, coverage and delayed-outcome monitoring.
11. AL-272-56/AL-331 supply capability interpretation and independently assessed performance evidence.
12. AL-336 supplies retrospective explanation fidelity findings.
13. AL-333 supplies event assertion and temporal/causal semantic conformance.
14. AL-330 receives a qualified evidence dossier if a governed knowledge/model revision is warranted.
15. The target canonical owner and authorized human perform any approved change; AL-337 remains read-only.

**Итог:** AL-337 превращает разрозненные последствия действий в проверяемый пакет опыта, не подменяя причинность временной близостью, качество решения качеством исполнения, гипотезу фактом или предложение автономным самоизменением. Единый разум сможет учиться на опыте только настолько, насколько это позволяют реальные свидетельства, проверенные владельцами процедур и независимая валидация.
