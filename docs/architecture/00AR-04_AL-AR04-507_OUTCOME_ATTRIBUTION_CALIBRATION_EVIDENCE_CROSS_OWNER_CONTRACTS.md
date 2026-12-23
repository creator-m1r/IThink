# AL-AR04-507 — Контракты атрибуции исходов, калибровочных свидетельств и управляемой адаптации

**Контур:** AL-AR04 — прогнозирование, метапознание, обучение, оценка и управление изменениями.  
**Статус:** L1 documentary architecture/interface specification.  
**Зависимость:** AL-AR04-506 — epistemic effort coordination.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-507 определяет сквозной контракт, по которому единый цифровой мозг сопоставляет ранее зафиксированные прогнозы и оценки с наступившими исходами, классифицирует качество свидетельств, передаёт ошибку правильному владельцу, формирует типизированные калибровочные evidence-пакеты и предложения об изменениях. Цель — сделать обучение на собственном опыте проверяемым, не позволяя системе объявлять причинность по совпадению, подгонять оценки под использованный тест или менять собственные правила без governance.

AL-507 не является новым learner, prediction-error engine, confidence estimator, EVC calculator, causal reasoner, calibration model, evaluator, memory store, model updater или policy controller. Это межмодульный контракт и read-only аудит сквозной цепочки. Он не вычисляет production confidence и не принимает решение о promotion.

## 2. Главный цикл

`immutable forecast / estimate → registered execution episode → qualified observation → outcome binding → discrepancy and attribution handoff → owner-specific calibration evidence → governed change proposal → independent validation → owner approval / rejection → monitoring and rollback`

Каждая стрелка — отдельный переход со своим owner, предусловиями, версией, доказательствами и состоянием. Отсутствие результата не является отрицательным исходом; отрицательный исход не доказывает конкретную причину; калибровочное улучшение не тождественно улучшению решения; одобрение изменения не следует из самого факта обнаружения ошибки.

## 3. Архитектурные владельцы и границы

| Владелец | Каноническая ответственность | Контракт AL-507 |
|---|---|---|
| AL-095 | декомпозиция prediction error, режимы, модельная ревизия | получает matched forecast/outcome evidence и residual profile; сохраняет собственную диагностику и revision gate |
| AL-483 | исследовательская декомпозиция ошибки и feedback learning | evidence supplement; не production learner |
| AL-470 | научные данные о метапознании и мониторинге | evidence supplement; не confidence estimator |
| AL-105 | operational metacognition, confidence calibration and monitoring | получает proposition-bound calibration cohort and drift evidence |
| AL-435 | integrated epistemic self-model and learning-from-error records | получает verified lesson candidate, affected claims and unresolved gaps |
| AL-467 / AL-481 | learning/plasticity and continual-learning research | evidence only; no update authority |
| AL-214 | canonical learning trajectory and learner evidence | получает validated competence/learning outcomes; не заменяется AL-507 |
| AL-034 | continual model update, evaluation, approval, deployment and rollback | получает governed update evidence; сохраняет полный lifecycle authority |
| AL-045 | strategy selection, EVC, compute budget and strategy experience | получает strategy-specific forecast/outcome calibration evidence |
| AL-032 / AL-427 | utility, preference, risk and strategic choice | получает decision-value outcomes; AL-507 не изобретает utility |
| AL-100 / AL-031 | causal identification, counterfactuals and interventions | получает attribution questions; causal claims остаются у владельцев |
| AL-030 / AL-182 / AL-183 | provenance and immutable lineage | владеют источниками, событиями и происхождением; AL-507 хранит только ссылки |
| AL-044 | claim-level reasoning and answer verification | получает evidence/claim audit results; output is not automatically truth |
| AL-506 | epistemic effort coordination | получает updated calibration evidence only through owner acknowledgement |

Если существующий документ содержит общую формулировку об обучении или калибровке, она не создаёт второго владельца. AL-507 вводит cross-owner handoff, не меняя канонические права записи и управления.

## 4. Словарь и типизация

- **Forecast:** неизменяемое утверждение о будущем или ещё не наблюдавшемся исходе с target, horizon и условиями.
- **Estimate:** оценка величины, диапазона, вероятности, стоимости, полезности, длительности или качества стратегии.
- **Outcome:** наблюдение или квалифицированное заключение, соответствующее target; может быть delayed, partial, censored, disputed, unavailable или invalid.
- **Forecast error:** расхождение прогноза и соответствующего исхода; его форма зависит от target type.
- **Calibration:** согласованность прогнозируемых вероятностей/оценок с наблюдаемыми частотами или результатами на определённом наборе сопоставимых случаев. Не синоним accuracy.
- **Discrimination:** способность ранжировать случаи по вероятности/риску/исходу.
- **Resolution / refinement:** способность различать случаи с разными базовыми частотами/исходами; не подменяет calibration.
- **Sharpness:** концентрация вероятностного прогноза без учёта исхода; сама по себе не доказывает качество.
- **Attribution:** анализ возможных причин исхода с уровнем доказательности; не автоматическая причинная идентификация.
- **Calibration cohort:** определённая совокупность matched forecast/outcome pairs с общей семантикой target, scope, horizon, evaluator и context.
- **Calibration proposal:** версионируемое предложение владельцу изменить estimator/profile/strategy/model; не активное изменение.
- **Evaluation exposure:** использование набора, результатов или leaderboard-сигналов при выборе модели/параметров; может загрязнить независимость оценки.

Нельзя смешивать probability calibration, confidence calibration, point-estimate error, interval coverage, EVC calibration, VOI, cost estimation, task success, competence acquisition, retention и strategic utility. У каждого target type собственные semantics, scoring, units, baselines и owner.

## 5. Общий контракт данных

### 5.1 ForecastRecord (immutable)

`forecast_id; forecast_revision; run_id; cognitive_identity_ref; source_owner; owner_revision; target_type; target_ref; proposition_or_quantity; target_scope; population_or_object_scope; domain; conditions; unit; distribution_or_interval; point_estimate; probability; confidence; issue_time; event_time_basis; evaluation_horizon; outcome_definition; decision_context_ref; intended_use; risk_tier; model_strategy_tool_versions; assumptions; source_refs; provenance_refs; evaluator_ref; calibration_profile_ref; status; supersedes_ref`.

Не все поля обязательны для каждого типа прогноза. Неприменимые поля должны быть явно N/A, неизвестные — UNKNOWN, отсутствующие обязательные — INVALID/NOT_COMPUTABLE. Нельзя заполнять пропуски нулём или дефолтной вероятностью.

### 5.2 ExecutionEpisode

`episode_id; run_id; forecast_refs; strategy_ref; strategy_version; model_artifact_ref; prompt_or_policy_version; tool_versions; input_snapshot_ref; environment_snapshot_ref; resource_request_ref; resource_grant_refs; actual_resource_ledger_ref; start_event_ref; end_event_ref; execution_status; retries; partial_effects; cancellation_state; checkpoint_refs; owner_revisions`.

### 5.3 OutcomeRecord

`outcome_id; target_ref; forecast_refs; observed_value; observed_distribution; outcome_class; measurement_method; evaluator_ref; evaluator_version; observation_time; event_time; ingestion_time; completeness; censoring_reason; uncertainty; source_refs; provenance_refs; independence_assessment; scope_match; adjudication_status; contradictory_outcome_refs`.

### 5.4 AttributionAssessment

`attribution_id; episode_ref; outcome_ref; discrepancy_refs; candidate_causes; cause_class; temporal_order; evidence_for; evidence_against; confounders; selection_mechanism; measurement_quality; alternative_explanations; causal_identifiability; confidence_basis; owner_ref; status; review_requirements`.

Cause classes include: target/specification, data/source, measurement/evaluator, selection/strategy, execution/tool, resource/timing, model/representation, environment/regime, interaction, feedback delay, and unknown/unidentified. Multiple causes may coexist.

### 5.5 CalibrationEvidencePacket

`packet_id; packet_version; target_owner; target_type; cohort_ref; forecast_refs; outcome_refs; match_policy_version; evaluator_version; scoring_method; metric_values; baseline_metrics; uncertainty_intervals; sample_size; subgroup_slices; dependence_analysis; selection_bias_analysis; exposure_ledger; drift_status; missingness_profile; known_limitations; proposal_refs; provenance_digest; status; reviewer_refs`.

### 5.6 CalibrationChangeProposal

`proposal_id; target_owner; target_profile_ref; current_version; proposed_version; change_surface; motivation; supporting_packet_refs; expected_benefit; expected_regressions; independent_test_plan; retention_plan; rollback_ref; approval_state; approver; decision_event; expiry`.

## 6. Алгоритмы AL507.01–AL507.40

Каждый алгоритм является процедурой одного Cognitive Identity. Это не список независимых агентов. Все промежуточные записи сохраняют owner, version, provenance, scope, time basis, uncertainty и status.

### AL507.01 — Регистрация прогноза до исполнения
**Вход:** прогноз/оценка, задача, owner, контекст, intended use.  
**Процедура:** назначить stable ID; сохранить точную формулировку; определить target type, условия, единицы, горизонт и outcome definition; привязать версию модели/стратегии/инструмента; проверить обязательные поля; зафиксировать immutable snapshot до появления результата.  
**Выход:** ForecastRecord со статусом REGISTERED либо INVALID.  
**Проверка:** независимый читатель может восстановить, что именно было предсказано до результата.

### AL507.02 — Разложение составного прогноза
**Вход:** прогноз с несколькими исходами, claims или ресурсами.  
**Процедура:** выделить атомарные targets; сохранить зависимости и совместные условия; определить, какие исходы могут наступить независимо, а какие взаимоисключающие; не создавать искусственную независимость.  
**Выход:** набор связанных ForecastRecord.  
**Проверка:** все части исходного прогноза покрыты, а связь между ними не потеряна.

### AL507.03 — Типизация прогноза и шкалы
**Вход:** ForecastRecord.  
**Процедура:** определить probability, categorical, ordinal, point, interval, duration, cost-vector, confidence, EVC, VOI или competence outcome; проверить совместимость шкалы, единиц и метрики; назначить owner.  
**Выход:** TargetSemanticsRecord.  
**Проверка:** метрика не применяется к несовместимому типу.

### AL507.04 — Фиксация baseline и альтернатив
**Вход:** прогноз, доступные baseline и конкурирующие стратегии.  
**Процедура:** определить climatological/simple/previous-version/naive baseline, если применим; зафиксировать альтернативы и их версии; описать, почему baseline релевантен; запретить выбор baseline после просмотра результата без отдельной ревизии.  
**Выход:** BaselineManifest.  
**Проверка:** сравнение имеет воспроизводимую точку отсчёта.

### AL507.05 — Регистрация условий применимости
**Вход:** target, environment, assumptions, domain.  
**Процедура:** записать условия, границы применимости, population, operating regime, input range, prerequisites и исключения; различить known/unknown; связать с AL-423/AL-436 references.  
**Выход:** ApplicabilityManifest.  
**Проверка:** результат не переносится за пределы scope без новой оценки.

### AL507.06 — Привязка результата к прогнозу
**Вход:** OutcomeRecord и кандидаты ForecastRecord.  
**Процедура:** сравнить target identity, semantics, scope, horizon, units и outcome definition; оценить temporal validity; проверить источник и provenance; присвоить EXACT_MATCH, QUALIFIED_MATCH, PARTIAL_MATCH, NO_MATCH или DISPUTED.  
**Выход:** OutcomeBinding.  
**Проверка:** несовпадающий исход не используется как будто он подтверждает прогноз.

### AL507.07 — Обработка незавершённого горизонта
**Вход:** ForecastRecord, текущий time, доступные события.  
**Процедура:** проверить evaluation horizon; если событие ещё не наблюдаемо, сохранить PENDING; если срок истёк без наблюдения, определить censored/unknown согласно outcome definition; не считать отсутствие сообщения отрицательным исходом.  
**Выход:** OutcomeAvailabilityState.  
**Проверка:** временная цензура не превращается в false.

### AL507.08 — Проверка качества измерения
**Вход:** OutcomeRecord и метод измерения.  
**Процедура:** проверить калибровку измерителя, разрешение, пропуски, систематическую ошибку, повторяемость, observer bias, сенсорную/инструментальную версию и неопределённость; направить дефекты измерения AL-095/AL-483/AL-044.  
**Выход:** MeasurementValidityAssessment.  
**Проверка:** качество измерения не смешано с качеством прогнозной модели.

### AL507.09 — Проверка независимости источников исхода
**Вход:** источники OutcomeRecord.  
**Процедура:** построить source lineage references; обнаружить общий первоисточник, общую модель-судью, общие датчики и копирование; оценить независимость; сохранить неизвестность при неполном lineage.  
**Выход:** OutcomeIndependenceAssessment.  
**Проверка:** многократное повторение одного сообщения не считается несколькими независимыми подтверждениями.

### AL507.10 — Разделение факта, оценки и adjudication
**Вход:** исходы и экспертные оценки.  
**Процедура:** разнести direct observation, derived measurement, model judgment, human adjudication и inferred label; сохранить расхождения и правила разрешения; не повышать epistemic status только из-за числа оценщиков.  
**Выход:** OutcomeEvidenceStack.  
**Проверка:** происхождение каждого элемента различимо.

### AL507.11 — Классификация расхождения
**Вход:** matched ForecastRecord и OutcomeRecord.  
**Процедура:** вызвать каноническую декомпозицию AL-095; отразить signed/unsigned, magnitude, feature, existence, timing, context, transition, causal, calibration, scope и evaluator discrepancies; не заменять владельца собственным классификатором.  
**Выход:** DiscrepancyHandoff.  
**Проверка:** тип ошибки имеет owner acknowledgement и ссылку на исходное свидетельство.

### AL507.12 — Диагностика selection error
**Вход:** стратегия/варианты, preconditions, выбранная ветвь, outcome.  
**Процедура:** выяснить, были ли варианты представлены корректно; соответствовали ли условия выбора; не были ли альтернативы исключены из-за пропуска данных, неверной оценки или policy; передать AL-045 и AL-483.  
**Выход:** SelectionAttributionCandidate.  
**Проверка:** выбор стратегии отделён от её последующего исполнения.

### AL507.13 — Диагностика execution/tool error
**Вход:** execution trace, tool result, resource ledger, verification.  
**Процедура:** сопоставить plan и фактическую последовательность; проверить tool version, arguments, side effects, retries, cancellation, timeout, resource starvation и verification; UNKNOWN execution state остаётся UNKNOWN; передать AL-420/073/044 и владельцу инструмента.  
**Выход:** ExecutionAttributionCandidate.  
**Проверка:** неудача исполнения не записывается как ошибка предметного знания без основания.

### AL507.14 — Диагностика model/representation error
**Вход:** model revision, assumptions, prediction, evidence.  
**Процедура:** проверить неверную модель, неполное представление, скрытые предпосылки, stale state, entity resolution, scope leakage и OOD; сформировать alternatives; передать AL-095, AL-423/436 и AL-044.  
**Выход:** ModelAttributionCandidate.  
**Проверка:** модельная ошибка отделена от измерительной и execution error.

### AL507.15 — Диагностика environment/regime shift
**Вход:** временной ряд исходов, условия, исторический baseline.  
**Процедура:** проверить изменение среды, сезонность, volatility, change point, population mix, hardware/tool changes и input distribution; не интерпретировать каждое отклонение как model drift; передать AL-095/034.  
**Выход:** RegimeChangeAssessment.  
**Проверка:** drift claim указывает evidence, альтернативы и уровень уверенности.

### AL507.16 — Разложение смешанного исхода
**Вход:** outcome с несколькими возможными причинами.  
**Процедура:** построить candidate cause set; указать временной порядок, evidence for/against, confounders, interactions и missing variables; не усреднять конкурирующие причины; передать causal questions AL-100/031.  
**Выход:** MultiCauseAttributionPacket.  
**Проверка:** все неразрешённые альтернативы сохранены.

### AL507.17 — Учёт задержанного feedback
**Вход:** outcome, временная цепочка действий и предсказаний.  
**Процедура:** связать поздний результат с потенциальными предшествующими действиями; использовать temporal eligibility only as candidate association; учитывать intervening events и competing causes; передать credit assignment AL-467/483/214.  
**Выход:** DelayedFeedbackAttribution.  
**Проверка:** временная близость не представлена как доказанная причинность.

### AL507.18 — Проверка контрфактической атрибуции
**Вход:** кандидатное утверждение «если бы стратегия была иной, результат был бы лучше».  
**Процедура:** проверить наличие допустимого сравнения, assumptions, intervention, overlap/identifiability и confounders; передать AL-100/031; при невозможности идентификации пометить UNIDENTIFIED.  
**Выход:** CounterfactualAttributionStatus.  
**Проверка:** отсутствующий контрфактический исход не выдумывается.

### AL507.19 — Разделение прогноза и reward
**Вход:** прогноз исхода и оценка полезности.  
**Процедура:** хранить наблюдаемое событие отдельно от utility/reward; проверить, кто определил utility, preference version и risk frame; направить оценку AL-032/427; не выводить ценность из точности прогноза.  
**Выход:** OutcomeUtilitySeparation.  
**Проверка:** правильный прогноз плохого исхода не объявляется успехом задачи.

### AL507.20 — Калибровка вероятностных прогнозов
**Вход:** matched probability forecasts and binary/categorical outcomes.  
**Процедура:** проверить probability semantics и cohort; рассчитать применимые proper scores (например, Brier/log score); дополнительно оценить reliability/calibration, resolution/discrimination и base-rate uncertainty; сообщить sample size и uncertainty; не использовать одну метрику как универсальную.  
**Выход:** ProbabilisticCalibrationEvidence.  
**Проверка:** score интерпретируется относительно baseline и target type.

### AL507.21 — Калибровка interval/distribution forecasts
**Вход:** predictive intervals/distributions and realized values.  
**Процедура:** оценить coverage по заявленным уровням, ширину/ sharpness, proper distribution score и dependence; проверить систематическую асимметрию и regime slices; не сводить распределение к среднему.  
**Выход:** DistributionCalibrationEvidence.  
**Проверка:** покрытие и информативность представлены раздельно.

### AL507.22 — Калибровка point forecasts и длительности
**Вход:** point/duration predictions and observed outcomes.  
**Процедура:** выбрать scale-appropriate error, baseline и robust summary; разделить signed bias, absolute error и tail failures; учитывать censoring и task mix; для duration различать wall-clock, queue wait, compute time и human review.  
**Выход:** PointForecastCalibrationEvidence.  
**Проверка:** ошибки не сравниваются в несопоставимых единицах.

### AL507.23 — Калибровка confidence
**Вход:** proposition-bound confidence and adjudicated outcomes.  
**Процедура:** передать AL-105; сохранить distinction calibration/discrimination/sensitivity/criterion bias; разделить claim-, step-, task-, domain- and longitudinal-level; исключить unbound confidence.  
**Выход:** ConfidenceCalibrationHandoff.  
**Проверка:** AL-507 не вычисляет и не изменяет production confidence profile.

### AL507.24 — Калибровка EVC и стратегии рассуждения
**Вход:** прогноз marginal benefit/cost и actual episode outcome.  
**Процедура:** передать AL-045 пару predicted/realized computation value; учитывать alternative strategy, opportunity cost, interruption and deadline; отдельно оценить benefit forecast и cost forecast; не приписывать весь task success последнему шагу.  
**Выход:** EVCStrategyExperiencePacket.  
**Проверка:** EVC не подменяется конечной utility и не калибруется на незакрытых обязательствах.

### AL507.25 — Калибровка многомерных затрат
**Вход:** predicted and actual resource vectors.  
**Процедура:** сравнить CPU, GPU, RAM, I/O, network, token/tool quotas, wall time, compute time, money and human effort по отдельности; учесть hardware/runtime/version, load, queue and grant; направить AL-045/046/434.  
**Выход:** CostCalibrationEvidence.  
**Проверка:** ни одна dimension не скрыта агрегированным средним.

### AL507.26 — Оценка компетенции и learning outcomes
**Вход:** learning objectives, learner evidence, retention and transfer assessments.  
**Процедура:** получить canonical trajectory от AL-214; различить acquisition, performance, retention, retrieval, transfer, fluency and generalization; проверить assessment validity and exposure; передать learning outcomes AL-214/034.  
**Выход:** LearningOutcomeEvidence.  
**Проверка:** одна удачная демонстрация не означает mastery.

### AL507.27 — Разделение calibration и discrimination
**Вход:** cohort scores.  
**Процедура:** построить reliability analysis отдельно от ranking/discrimination; проверить threshold effects, prevalence and subgroup base rates; оценить proper score decomposition, если применимо; не улучшать calibration ценой скрытого ухудшения полезного ранжирования.  
**Выход:** CalibrationDiscriminationReport.  
**Проверка:** каждое качество имеет собственный вывод и uncertainty.

### AL507.28 — Проверка достаточности выборки
**Вход:** cohort, sample, subgroup slices.  
**Процедура:** оценить effective sample size, dependence, coverage, missingness, uncertainty intervals and power; заранее определить minimum evidence; small cohort остаётся provisional; не выводить высокую уверенность из нулевого количества ошибок на малой выборке.  
**Выход:** CohortAdequacyAssessment.  
**Проверка:** ограниченность данных явно отражена в статусе.

### AL507.29 — Формирование calibration cohort
**Вход:** matched records and cohort policy.  
**Процедура:** сгруппировать только сопоставимые target types, domains, horizons, evaluator versions, populations and contexts; отдельно хранить subgroup slices; записать exclusion reasons; сохранить cohort snapshot.  
**Выход:** CalibrationCohortManifest.  
**Проверка:** каждое включение/исключение воспроизводимо.

### AL507.30 — Проверка зависимых и повторных примеров
**Вход:** cohort records and provenance.  
**Процедура:** обнаружить duplicate, near-duplicate, repeated episode, shared source, shared environment and correlated outcomes; определить dependence groups; скорректировать uncertainty/effective sample size; не считать повторы независимыми.  
**Выход:** DependenceAudit.  
**Проверка:** cohort does not inflate evidence through duplication.

### AL507.31 — Защита holdout и evaluation exposure
**Вход:** dataset roles, benchmark results, model-selection history.  
**Процедура:** фиксировать каждое обращение к holdout и использование его результата; классифицировать exposure; при adaptive reuse снижать статус независимости; создать fresh independent evaluation plan; не раскрывать test labels.  
**Выход:** EvaluationExposureLedger.  
**Проверка:** «не видели тестовые примеры» не считается достаточным, если результаты теста многократно управляли выбором.

### AL507.32 — Разделение evaluator и target system
**Вход:** evaluator/rubric/model and evaluated system versions.  
**Процедура:** версионировать evaluator независимо; проверять judge bias, rubric validity, inter-rater agreement and criterion contamination; не позволять целевой системе обучаться на скрытой разметке evaluator; при смене evaluator создавать новую серию сравнения.  
**Выход:** EvaluatorValidityReport.  
**Проверка:** улучшение оценки не объясняется только изменением судьи.

### AL507.33 — Мониторинг distribution drift
**Вход:** recent cohort and historical baseline.  
**Процедура:** сравнить input, target, task mix, source, environment and outcome distributions; отличить covariate shift, label/target shift, concept drift и evaluator drift там, где их можно идентифицировать; не запускать автоматическую перекалибровку.  
**Выход:** DriftEvidencePacket.  
**Проверка:** каждый drift label имеет диагностическую основу и scope.

### AL507.34 — Создание owner-specific calibration packet
**Вход:** calibration cohort and metrics.  
**Процедура:** собрать forecasts, outcomes, scoring, baselines, sample size, uncertainty, slices, dependence, exposure, drift, known limitations and provenance; адресовать ровно одному каноническому владельцу на каждую proposal; сохранить совместные dependencies.  
**Выход:** CalibrationEvidencePacket.  
**Проверка:** пакет не смешивает owners и target semantics.

### AL507.35 — Формирование предложения об изменении
**Вход:** CalibrationEvidencePacket and owner feedback.  
**Процедура:** указать минимальную поверхность изменения, current/proposed version, expected benefit, regression hypotheses, independent test, retention suite, rollback and expiry; передать AL-105/045/095/034/214 согласно типу; не выполнять изменение.  
**Выход:** CalibrationChangeProposal.  
**Проверка:** предложение содержит фальсифицируемые критерии успеха и регрессии.

### AL507.36 — Проверка независимого обновления
**Вход:** owner-approved candidate and independent test plan.  
**Процедура:** проверить отсутствие train/calibration/test leakage; сохранить evaluator version; оценить old capabilities, rare critical cases, subgroup outcomes, cost and uncertainty; проверить candidate vs baseline paired where appropriate; передать AL-034/owner gate.  
**Выход:** IndependentUpdateEvidence.  
**Проверка:** кандидат не оценивается только на данных, использованных при его настройке.

### AL507.37 — Постобновленческий мониторинг и rollback evidence
**Вход:** approved/deployed artifact and live/operational outcomes.  
**Процедура:** сравнить post-deployment cohort с declared operating envelope; мониторить calibration drift, critical failures, cost and regression; связать alert with exact version; сформировать rollback evidence; deployment/rollback выполняет AL-034/authorized runtime only.  
**Выход:** PostUpdateMonitoringPacket.  
**Проверка:** наблюдение деградации не приводит к несанкционированному rollback или скрытой замене версии.

### AL507.38 — Обработка поздних и пересмотренных исходов
**Вход:** late outcome, revised measurement or adjudication.  
**Процедура:** создать новую outcome revision; сохранить исходное решение и его доступные на тот момент данные; пересчитать затронутые cohort views; связать invalidation events; не переписывать историю и не создавать hindsight leakage.  
**Выход:** OutcomeRevisionEvent.  
**Проверка:** audit trail показывает, что было известно на каждом моменте.

### AL507.39 — Сборка longitudinal strategy/self-model evidence
**Вход:** owner-approved outcomes across comparable episodes.  
**Процедура:** агрегировать только совместимые cohorts; отделить changing task mix, policy, environment and hardware; сохранить uncertainty, missingness and selection effects; направить AL-435/105/045/214/034; не объявлять глобальную способность по узкой серии.  
**Выход:** LongitudinalCapabilityEvidence.  
**Проверка:** вывод ограничен доменом, временем, задачами и объёмом evidence.

### AL507.40 — Закрытие цикла и аудит незавершённых обязательств
**Вход:** episode, forecast refs, outcomes, owner responses, proposals.  
**Процедура:** сверить все прогнозы и outcomes; проверить unresolved attribution, unclosed horizon, verification, pending approvals, calibration proposals and rollback; сформировать close/partial/blocked status; сохранить reopen triggers; передать follow-up AL-506.  
**Выход:** OutcomeCalibrationClosureRecord.  
**Проверка:** закрытие не скрывает незавершённые вопросы и не означает автоматически, что система обучилась.

## 7. Многомерная модель оценки

AL-507 запрещает универсальную метрику «насколько хорошо думал мозг». Оценка строится по независимым dimensions:

1. Forecast accuracy/error — соответствие значения или класса результата наблюдению.
2. Probability calibration — соответствие вероятностей эмпирическим частотам в заданном cohort.
3. Discrimination/resolution — способность различать случаи с различными исходами.
4. Interval coverage and sharpness — покрытие и информативность распределения.
5. Confidence calibration — соответствие confidence фактической правильности конкретных claims/tasks.
6. EVC calibration — соответствие ожидаемого marginal benefit дополнительного вычисления фактическому.
7. Cost calibration — соответствие ожидаемого и фактического потребления каждого ресурса.
8. Strategy effectiveness — результативность стратегии на сопоставимых задачах с учётом риска и opportunity cost.
9. Learning outcome — acquisition, retention, retrieval, transfer and generalization.
10. Decision utility — влияние на решение по authorized preference/risk frame.
11. Attribution quality — насколько корректно система оставляет причину UNKNOWN или поддерживает ограниченный причинный вывод.
12. Governance quality — полнота независимой проверки, approval, rollback and lineage.

Эти dimensions не суммируются без отдельной теории измерения, единиц, preference frame и authorization. Improvement in one dimension cannot compensate a critical regression in another.

## 8. Статусы и переходы

Forecast: DRAFT → REGISTERED → OUTCOME_PENDING → MATCHED / PARTIAL_MATCH / CENSORED / DISPUTED / INVALID → SCORED → OWNER_REVIEWED → CLOSED / REOPENED.

Attribution: UNASSESSED → CANDIDATES_FORMED → EVIDENCE_REVIEW → IDENTIFIED / PARTIALLY_IDENTIFIED / UNIDENTIFIED / DISPUTED → OWNER_ACCEPTED / OWNER_REJECTED.

Calibration packet: DRAFT → COHORT_QUALIFIED → METRICS_COMPUTED → INDEPENDENCE_REVIEW → OWNER_REVIEW → ACCEPTED_AS_EVIDENCE / REJECTED / INCONCLUSIVE / EXPIRED.

Change proposal: PROPOSED → OWNER_TRIAGE → APPROVED_FOR_TEST / REJECTED / DEFERRED → INDEPENDENTLY_VALIDATED / FAILED / INCONCLUSIVE → PROMOTED_BY_OWNER / ROLLED_BACK_BY_OWNER / CLOSED.

Каждый переход имеет actor authority, preconditions, timestamp provenance, immutable event and recovery path. AL-507 может читать и формировать proposals, но не переводит owner-controlled transition сам.

## 9. Метрики и acceptance evidence

- forecast-outcome match precision/recall;
- unmatched and censored outcome rate;
- calibration error by target type, horizon and cohort;
- proper scoring-rule value and baseline difference;
- discrimination/resolution and interval coverage/width;
- confidence calibration and metacognitive sensitivity (separate);
- EVC benefit prediction error and cost prediction error;
- per-resource cost calibration and tail underestimation;
- attribution unresolved rate and false-causal attribution rate;
- selection/execution/model/measurement/environment error confusion matrix;
- holdout exposure and evaluation reuse count;
- duplicate/dependent evidence rate;
- evaluator version drift and judge disagreement;
- sample adequacy and uncertainty interval width;
- subgroup/critical-slice regression;
- owner acknowledgement coverage and stale-revision rejection;
- independent validation pass/inconclusive/fail rates;
- post-update calibration drift and rollback latency;
- unresolved obligations at closure;
- evidence-to-approved-change trace completeness.

Критические нарушения — leakage, fabricated outcomes, unauthorized model promotion, lost provenance, false causal attribution, false calibration status, unreviewed safety regression — не компенсируются хорошим aggregate score.

## 10. Ограничения и критерий готовности

AL-507 — L1 architecture/interface contract. Наличие процедур и инвариантов не доказывает работающую систему, качество прогнозов, точность причинной атрибуции или фактическое улучшение обучения. Runtime implementation, SQL schema, benchmark execution, online data collection, model training, calibration fitting and deployment are outside this stage. Требуется отдельная owner review, согласование форматов и последующая независимая эмпирическая проверка.

Документ считается структурно полным, если независимый исполнитель может определить: какой прогноз был сделан; на каком основании; какой исход соответствует ему; почему исход квалифицирован; какие причины остаются гипотезами; какая метрика подходит; насколько независимы данные и evaluator; кто владеет изменением; как оно проверяется, одобряется, мониторится и откатывается; какие вопросы остались открытыми.


## AL-509 interface adoption — diagnostic case handoff from forecast/outcome evidence

AL-507 remains canonical owner of matched forecast/outcome attribution evidence, evaluator qualification, exposure lineage and calibration evidence. AL-509 consumes only the versioned evidence packages produced under AL-507 contracts and uses them as inputs to a broader diagnostic case when the discrepancy may involve multiple owners. AL-509 does not infer a cause from a forecast error alone, recompute calibration or modify forecast records. Unmatched, late, censored, dependent or evaluator-compromised evidence retains its AL-507 quality state and cannot silently become causal confirmation.
