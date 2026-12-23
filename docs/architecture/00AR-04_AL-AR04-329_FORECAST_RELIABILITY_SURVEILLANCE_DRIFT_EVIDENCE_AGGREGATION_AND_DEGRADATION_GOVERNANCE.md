# AL-AR04-329 — Forecast Reliability Surveillance, Drift Evidence Aggregation & Degradation Governance

**Идентификатор:** AL-AR04-329  
**Версия:** 1.0  
**Зрелость:** L1 — архитектурная спецификация и план проверки. Исполняемая реализация не заявляется.  
**База:** AL-AR04-328 — Forecast Integration, Dependence-Aware Combination & Coherence Reconciliation.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная константа:** IThink — один когнитивный runtime, одна Cognitive Identity, единый Working State, одна долговременная память и единая World Model. Мониторы, модели и диагностические процедуры — внутренние компетенции, не автономные личности.

## 1. Назначение

AL-329 задаёт межмодельный и межгоризонтный контур наблюдения за надёжностью прогнозной системы после регистрации прогнозов. Он отвечает не за генерацию прогнозов и не за повторную реализацию алгоритмов change-point detection, а за согласованное управление свидетельствами о деградации.

AL-329 должен:
1. Собирать типизированные мониторинговые записи от AL-247, AL-328 и специализированных процедур.
2. Следить за качеством прогнозов по model/version, target, horizon, regime, population, context, subgroup and time.
3. Различать качество прогноза, качество калибровки, coverage prediction intervals, data/input drift, forecast error drift, dependence drift, lineage failure and missing outcomes.
4. Объединять сигналы из нескольких детекторов, сохраняя зависимости, общие исходные данные, окно наблюдения и диагностическую неопределённость.
5. Управлять бюджетом ложных тревог, повторными проверками, множественными сравнениями и коррелированными сигналами.
6. Отслеживать задержку получения outcome, правки фактов, censoring, пропуски и изменение процесса измерения.
7. Определять масштаб деградации: единичная модель, семейство моделей, отдельный target, горизонт, subgroup, режим, источник данных или весь forecast pipeline.
8. Сопоставлять ранние признаки distribution shift с фактическим ухудшением forecast quality, не приравнивая одно к другому.
9. Назначать состояние мониторинга и область допустимого использования, включая degraded, watch, restricted, abstain recommendation and recovery candidate.
10. Передавать диагностические пакеты владельцам AL-86/AL-130, AL-270, AL-272-37, AL-247, AL-328, AL-250 и каноническим владельцам данных.
11. Сохранять историю сигналов, решений, подтверждений, ложных тревог, отмен и восстановления.
12. Предотвращать автоматическую замену модели, обновление весов ансамбля, изменение World Model или самостоятельное изменение политики безопасности.

**Основная идея:** единичный детектор сообщает о наблюдаемом сигнале; AL-329 определяет, как этот сигнал соотносится с другими свидетельствами, какие части прогнозной системы затронуты, насколько обоснована тревога и кому передать диагностику.

## 2. Строгие границы ответственности и повторное использование

### 2.1. AL-329 владеет
1. Реестром мониторинговых задач и coverage obligations.
2. Межмодельным, межгоризонтным и междоменным представлением reliability telemetry.
3. Агрегацией детекторных сигналов с учётом их зависимости и lineage.
4. Sequential alert policy, false-alarm budget, alert deduplication and escalation.
5. Сегментацией масштаба наблюдаемой деградации.
6. Сопоставлением data/input shift, prediction-error shift, calibration degradation and outcome delay.
7. Обнаружением пробелов мониторингового покрытия и недостаточности данных для вывода.
8. Управляемым lifecycle alert, recovery watch and post-incident review.
9. Созданием неизменяемого ReliabilityIncidentArtifact и typed handoff.
10. Контролем того, что status recommendation не превращается в автоматическую смену статуса модели.

### 2.2. AL-329 не переизобретает существующие алгоритмы

- **AL-247** — генерация, регистрация, сопоставление forecast с outcome и жизненный цикл прогноза.
- **AL-328** — комбинация прогнозов, зависимость ошибок компонент, coherence and ensemble evaluation.
- **AL-272-37** — prediction lifecycle, prediction-error learning, calibration, change-point/regime-shift candidate detection and governed model-update proposals.
- **AL-270** — проверка model-envelope adequacy и обнаружение coverage gaps при open-world assumptions.
- **AL-86 / AL-130** — диагностика причин discrepancy и prediction-error decomposition.
- **AL-129** — gated candidate model changes, independent holdout validation, regression checks, counterexample search and governance.
- **AL-250** — meta-evaluation and calibration of transferability estimators.
- **AL-107** — canonical uncertainty semantics.
- **AL-050 / AL-129 / AL-130 / AL-182** — evidence, provenance, reconciliation and event ledger по установленным контрактам.
- **AL-149/150/166/207** — temporal identity, events, temporal grid and alignment.
- **AL-243** — admission in canonical World Model.
- **AL-321/322** — shared workspace and resource dispatch.

AL-329 не копирует detector implementation. Он принимает typed outputs, проверяет их совместимость, provenance, coverage, dependence and decision context. Если конкретный detector отсутствует, AL-329 регистрирует monitoring gap; он не создаёт скрытую альтернативную реализацию под другим именем.

### 2.3. Отличие от AL-272-37

AL-272-37 владеет базовым prediction lifecycle и отдельными процедурами сравнения прогноза с наблюдением, calibration, discrepancy diagnosis and change-point candidates.

AL-329 владеет поперечным уровнем:
- сопоставляет telemetry нескольких model versions and forecast families;
- следит за распределением качества по множеству targets, horizons, regimes and subgroups;
- обнаруживает связанные тревоги, общие причины и coverage gaps;
- ведёт lifecycle operational reliability incident;
- регулирует escalation and monitoring policy;
- формирует межсистемный отчёт о затронутых областях.

AL-329 не присваивает себе право менять calibration, detector thresholds or model parameters, которыми владеют другие процедуры.

### 2.4. Отличие от AL-328

AL-328 оценивает комбинацию и reconciliation как forecast artifact. AL-329 наблюдает последующее поведение исходных и комбинированных прогнозов в потоке времени. Он может выявить, что комбинация стала ненадёжной, но не меняет веса AL-328 самостоятельно.

### 2.5. Единая когнитивная система

Ни один мониторинговый поток не является отдельным агентом. Мониторинговые процедуры не имеют собственных долговременных целей, независимой памяти, автономного права отключать модели или изменять канонические знания. Их результаты входят в единый Working State и проходят общие правила evidence governance.

## 3. Научные основания и ограничения переноса

### 3.1. Monitoring forecast errors

Grundy, Killick & Svetunkov (2025) исследуют online detection of forecast model inadequacies using sequential changepoint techniques on forecast errors. В статье показано, что некоторые изменения процесса проявляются в forecast errors и могут обнаруживаться через мониторинг ошибок, в том числе на примерах объёмов почтовых отправлений и обращений в NHS.

**Перенос:** error telemetry — важный мониторинговый канал, но он не заменяет проверку качества измерений, полноты outcome, horizon alignment и иных альтернативных причин.

### 3.2. Drift detection is not a single universal detector

Обзоры Hinder и соавторов (2024) подчёркивают различие задач обнаружения, локализации и объяснения concept drift, а также зависимость качества detector от структуры данных, локальности drift, окон, размерности и стоимости ложных тревог.

**Перенос:** хранить тип detector signal, affected features/targets, temporal window, scope, assumptions and uncertainty; не считать любой статистический сдвиг ухудшением прогноза.

### 3.3. Online prediction under arbitrary shifts

Gibbs & Candès (2024) развивают online conformal inference при произвольных изменениях распределения, вводя адаптацию скорости обновления для контроля regret на локальных временных интервалах.

**Перенос:** мониторинг должен учитывать недавнюю историю и адаптивность во времени. Однако результаты конкретной процедуры не означают универсальную гарантию покрытия при любом зависимом потоке и любом изменении.

### 3.4. Calibration under covariate shift

Yang, Kuchibhotla & Tchetgen Tchetgen (2024) исследуют doubly robust calibration of prediction sets under covariate shift при явно сформулированных предположениях.

**Перенос:** calibration status должен быть привязан к типу shift, target population, assumptions and scope; перенос покрытия без проверки условий запрещён.

### 3.5. Predictive uncertainty as structured object

Tyralis & Papacharalampous (2024) систематизируют predictive uncertainty estimation and proper scoring functions.

**Перенос:** наблюдение надёжности не должно сводиться к point error. Необходимо хранить representation, interval/quantile coverage, distributional score, calibration and uncertainty metadata отдельно.

### 3.6. Ограничения

- Distribution drift не обязательно означает predictive degradation.
- Prediction error deterioration может быть вызвано measurement defect, data pipeline change, missing outcome, temporal misalignment, execution deviation, changed population or model inadequacy.
- Хорошее среднее качество может скрывать катастрофическое ухудшение subgroup, horizon or tail event.
- Отсутствие тревоги не доказывает отсутствие drift, особенно при недостаточной мощности мониторинга.
- Detector outputs могут быть зависимыми, использовать общие окна и один и тот же feature source.
- Online calibration guarantees требуют условий конкретной процедуры; нельзя переносить их на произвольные зависимые данные.
- Любой threshold зависит от домена, цены false positive/false negative, latency and sample size.
- Сигнал не доказывает причинный механизм деградации.
- Ни одна публикация не доказывает биологическую эквивалентность IThink, сознание или достижение AGI.

## 4. Термины и различения

- **Reliability telemetry:** наблюдаемые записи о прогнозе, outcome, качестве, calibration, input/data condition and detector output.
- **Monitoring obligation:** явное обязательство наблюдать конкретную модель/target/horizon/subgroup/режим по заданному протоколу.
- **Reliability scope:** область, для которой накоплены валидные сведения о надёжности.
- **Detector signal:** результат специализированной процедуры, а не окончательный диагноз.
- **Data drift:** изменение распределения входных данных.
- **Covariate shift:** изменение marginal distribution of inputs при сохранении условного механизма outcome при соответствующих предположениях.
- **Concept/conditional shift:** изменение условной связи inputs/outcomes или иной целевой зависимости.
- **Error drift:** изменение распределения forecast errors.
- **Calibration drift:** ухудшение согласования заявленной вероятности/неопределённости с наблюдаемыми исходами.
- **Coverage drift:** изменение эмпирического покрытия prediction intervals/sets.
- **Dependence drift:** изменение совместной структуры ошибок или зависимости constituent forecasts.
- **Pipeline drift:** изменение upstream source, feature transform, unit, schema, ingestion or execution behavior.
- **Outcome delay:** задержка между forecast origin и моментом, когда outcome становится наблюдаемым.
- **Censoring:** исход не наблюдаем полностью по причинам, отличным от обычной задержки.
- **False alarm:** сигнал, не подтверждённый заранее заданным review protocol; отсутствие обнаруженного изменения не означает доказанного отсутствия изменения.
- **Missed detection:** изменение, которое мониторинг не выявил в заданном горизонте/условиях.
- **Alert family:** несколько связанных сигналов, потенциально обусловленных одним event/source/window.
- **Reliability incident:** версионируемая запись подозрения или подтверждённой деградации с evidence and scope.
- **Recovery watch:** период наблюдения после разрешённого вмешательства/обновления, не означающий автоматического восстановления статуса.
- **Monitoring blind spot:** target/horizon/regime/subgroup, по которому нет достаточных или валидных сигналов.

## 5. Monitoring contract

Каждая MonitoringTask до начала наблюдения задаёт:
1. model_id, model_version, producer owner and artifact lineage;
2. target/estimand/population/context and applicability scope;
3. horizon, forecast origin semantics and temporal grid;
4. forecast representation and evaluation metrics;
5. outcome matching and outcome-delay model;
6. subgroup/regime partitions, if any;
7. detector references and detector assumptions;
8. windowing policy and minimum evidence conditions;
9. false-alarm budget and escalation cost;
10. multiplicity/dependence policy;
11. expected monitoring latency and compute budget;
12. status transition authority and human review requirement;
13. missing-data, censoring and delayed-revision policy;
14. recovery criteria and post-incident observation period.

Без контракта допускается только exploratory monitoring с явно ограниченным статусом; operational reliability claim не выдаётся.

## 6. Логические структуры данных

Физические таблицы и канонические хранилища остаются у Memory Core и существующих owners. Ниже — логические контракты, не требование создавать новую базу данных.

### 6.1 MonitoringTask
- monitoring_task_id/version;
- model_refs[], forecast_family_ref;
- target/estimand/population/context refs;
- horizon and temporal grid;
- applicability_scope_ref;
- metric_contract_refs[], detector_refs[];
- outcome_matching_contract_ref;
- window_policy_ref, false_alarm_budget_ref;
- subgroup/regime partition refs;
- latency/resource budget;
- status_authority_ref, review_policy_ref.

### 6.2 ReliabilityObservation
- observation_id, prediction_record_ref;
- forecast_vintage, model_version, target/horizon;
- matched_outcome_ref or missing/delayed/censored status;
- metric_values[], calibration/coverage records;
- input_quality_ref, measurement_quality_ref;
- data_pipeline_version, lineage_ref;
- observed_at, outcome_available_at, revision_vintage;
- subgroup/regime/context refs.

### 6.3 DetectorSignalEnvelope
- signal_id, detector_ref/version;
- signal_family, statistic, direction, threshold;
- evidence_window, reference_window;
- input_observation_refs[];
- null/alternative assumptions;
- p/e-value/posterior/score as typed method-specific values;
- dependence_group_ref, multiplicity_group_ref;
- latency, missingness and limitations;
- status and uncertainty.

### 6.4 ReliabilitySlice
- slice_id, model/target/horizon/subgroup/regime;
- time_window and sample/effective_sample size;
- baseline/current metrics;
- uncertainty intervals;
- outcome completeness and censoring;
- detector coverage and missing channels;
- drift status, degradation status, scope.

### 6.5 AlertDependencyGraph
- alert_group_id;
- signal_refs[], shared_window_refs[];
- common_data_lineage[], common_features[], shared_detector_inputs[];
- dependence assumptions and uncertainty;
- duplicate/correlated/independent/unknown relationships;
- merge/split history.

### 6.6 ReliabilityIncidentArtifact
- incident_id/version, affected scopes[];
- first_signal_at, detected_at, evidence_cutoff;
- initial hypotheses and alternative explanations;
- signals and reliability slices;
- severity rationale and false-alarm budget consumption;
- confirmed/unconfirmed/indeterminate status;
- routed owners, acknowledgements and decisions;
- model status recommendation (not mutation);
- review and rollback receipts.

### 6.7 MonitoringCoverageMap
- coverage_id/version;
- monitored model/target/horizon/regime/subgroup matrix;
- metric and detector coverage;
- outcome availability and lag profile;
- unmonitored or underpowered cells;
- expected vs actual monitoring cadence;
- blind spots, exclusions and reasons.

### 6.8 AlertPolicyVersion
- policy_id/version;
- sequential thresholds and error budget;
- family-wise/online multiplicity method;
- aggregation and cooldown rules;
- escalation levels and recipient owners;
- domain costs and review requirements;
- effective_from/to and approval receipt.

### 6.9 RecoveryWatchRecord
- recovery_id, incident_ref;
- intervention/change proposal refs and owner approval;
- before/after model versions;
- locked validation protocol;
- recovery window and evidence requirements;
- recurrence signals and rollback criteria;
- outcome: recovered/partial/recurrence/unknown.

### 6.10 MonitoringAuditRecord
- audit_id, task_ref;
- input/output digests;
- source and detector versions;
- decisions, excluded records and reasons;
- false-positive/false-negative review;
- resource consumption and latency;
- replay and reviewer receipts.

## 7. Алгоритмы AL329.01–AL329.36

### AL329.01 — Регистрация monitoring obligation
**Вход:** model/forecast family and requested operational scope.  
**Действия:** создать MonitoringTask; определить model versions, targets, horizons, subgroups, regime, metrics, detector refs, outcome protocol and authority.  
**Выход:** versioned monitoring obligation.  
**Проверка:** scope and ownership explicit.  
**Отказ:** отсутствует target or authority — NEEDS_MONITORING_SPECIFICATION.

### AL329.02 — Проверка owner and detector contracts
**Вход:** MonitoringTask and detector references.  
**Действия:** проверить canonical owner, version, assumptions, input schema, output semantics and status; не копировать detector logic.  
**Выход:** verified detector registry.  
**Проверка:** detector output is typed and reproducible.  
**Отказ:** unknown detector semantics — SIGNAL_UNTRUSTED.

### AL329.03 — Подписка на immutable forecast/outcome records
**Вход:** AL-247/AL-328 forecast records and matched outcomes.  
**Действия:** получать references, not mutable copies; сохранить forecast vintage, model version, target, origin, horizon and outcome availability.  
**Выход:** telemetry stream references.  
**Проверка:** прогноз был зарегистрирован до outcome.  
**Отказ:** retrospective record — EXCLUDE_FROM_OPERATIONAL_MONITORING.

### AL329.04 — Контроль outcome maturity and delay
**Вход:** expected outcome schedule and observed availability.  
**Действия:** оценить типичную задержку, incomplete outcomes, censoring and late revisions; не трактовать ещё не наступивший outcome как ошибку.  
**Выход:** outcome maturity state.  
**Проверка:** right-censoring/delay separated from failure.  
**Отказ:** matching semantics unknown — OUTCOME_UNRESOLVED.

### AL329.05 — Проверка temporal alignment and vintage
**Вход:** forecast origin, event time, processing time and outcome timestamps.  
**Действия:** применить canonical temporal contracts; выявить timezone, aggregation, late-arrival and revision mismatch.  
**Выход:** aligned monitoring cohort.  
**Проверка:** comparison uses same temporal semantics.  
**Отказ:** invalid alignment — TEMPORAL_COMPARISON_BLOCKED.

### AL329.06 — Проверка data pipeline integrity
**Вход:** schema, units, transforms, ingestion and source lineage.  
**Действия:** сравнить versions and checksums; выявить schema drift, unit changes, missing features, duplicate records, stale sources and broken transforms.  
**Выход:** pipeline integrity report.  
**Проверка:** pipeline defect не переименован в model drift.  
**Отказ:** lineage gap — PIPELINE_STATUS_UNKNOWN.

### AL329.07 — Сбор metric telemetry
**Вход:** AL-247 outcome comparisons, AL-328 ensemble evaluation and typed metric records.  
**Действия:** агрегировать metric values только при одинаковом target, horizon, scale, evaluation protocol and outcome maturity; сохранять raw records.  
**Выход:** ReliabilityObservation set.  
**Проверка:** metric semantic compatibility.  
**Отказ:** incomparable metrics — separate slices.

### AL329.08 — Мониторинг point forecast performance
**Вход:** matched point forecasts and outcomes.  
**Действия:** наблюдать заранее заданные loss/bias metrics; сравнивать current and reference windows; учитывать uncertainty, sample size and dependence.  
**Выход:** point reliability slice.  
**Проверка:** aggregate score accompanied by subgroup/horizon breakdown.  
**Отказ:** insufficient mature outcomes — LOW_EVIDENCE.

### AL329.09 — Мониторинг probabilistic calibration
**Вход:** probability/distribution forecasts and mature outcomes.  
**Действия:** принять calibration reports from canonical procedures; следить за reliability curves, score decomposition, interval/quantile coverage and sample sufficiency; не считать one global coverage sufficient.  
**Выход:** calibration reliability slice.  
**Проверка:** calibration claim scoped to target, horizon, population and regime.  
**Отказ:** unsupported exchangeability/shift assumptions — GUARANTEE_NOT_AVAILABLE.

### AL329.10 — Мониторинг interval/quantile coverage
**Вход:** prediction intervals/sets or quantile forecasts.  
**Действия:** проверить empirical coverage, width, conditional slices and quantile crossing; учесть delayed outcomes and multiple horizons.  
**Выход:** coverage degradation signal/report.  
**Проверка:** coverage and sharpness not conflated.  
**Отказ:** incomplete outcomes — provisional status only.

### AL329.11 — Приём input/data drift signals
**Вход:** detector outputs from authorized data monitoring procedures.  
**Действия:** типизировать covariate, schema, missingness, feature, joint-distribution and source drift; сохранить detector assumptions.  
**Выход:** input drift signal envelopes.  
**Проверка:** data drift is not automatically predictive degradation.  
**Отказ:** signal has no baseline or scope — EXPLORATORY_ONLY.

### AL329.12 — Приём forecast-error drift signals
**Вход:** AL-272-37 or authorized sequential error detector output.  
**Действия:** сохранить detector, window, error type, reference distribution, false-alarm semantics and uncertainty; не запускать дубликат detector.  
**Выход:** error drift signal envelope.  
**Проверка:** forecast error was computed after valid outcome matching.  
**Отказ:** outcome/measurement uncertain — signal quarantined.

### AL329.13 — Приём dependence and ensemble drift signals
**Вход:** AL-328 dependence profiles and subsequent monitoring reports.  
**Действия:** сравнить correlation/covariance, effective contributor count, weight concentration and common-mode behavior over valid cohorts.  
**Выход:** dependence drift report.  
**Проверка:** dependence estimates use comparable out-of-sample cohorts.  
**Отказ:** insufficient paired observations — DEPENDENCE_UNKNOWN.

### AL329.14 — Проверка model-envelope coverage
**Вход:** AL-270 typed adequacy results.  
**Действия:** принять open-world coverage gaps and scope mismatch; различать uncovered observation, confirmed degradation and unresolved alternative hypothesis.  
**Выход:** model adequacy signal reference.  
**Проверка:** gap does not prove all current hypotheses false.  
**Отказ:** incompatible measurement contract — COVERAGE_SIGNAL_UNRESOLVED.

### AL329.15 — Построение multi-dimensional reliability cube
**Вход:** reliability observations and signals.  
**Действия:** организовать slices по model/version × target × horizon × regime × subgroup × time × data source; сохранять sparse/missing cells.  
**Выход:** versioned reliability cube.  
**Проверка:** missing cell is not silently treated as healthy.  
**Отказ:** dimensions conflict — split monitoring tasks.

### AL329.16 — Выявление degradation locality
**Вход:** reliability cube and detector signals.  
**Действия:** определить затронутый scope: model-only, target-only, horizon-only, subgroup, regime, source, ensemble or pipeline-wide; вычислить smallest supported affected set.  
**Выход:** degradation locality map.  
**Проверка:** scope not broader than evidence supports.  
**Отказ:** evidence sparse — LOCALITY_UNKNOWN.

### AL329.17 — Построение alert dependency graph
**Вход:** signal lineage, windows, detector inputs and shared features.  
**Действия:** связать сигналы с общими источниками, окнами, детекторами, targets and upstream transformations; различить duplicate, correlated, independent and unknown.  
**Выход:** AlertDependencyGraph.  
**Проверка:** correlated alerts are not counted as independent confirmations.  
**Отказ:** dependence unknown — conservative aggregation.

### AL329.18 — Дедупликация and clustering alerts
**Вход:** AlertDependencyGraph and active alerts.  
**Действия:** объединять повторные/зависимые сигналы в incident group без удаления исходных событий; сохранять merge/split history and per-signal severity.  
**Выход:** grouped alert set.  
**Проверка:** source events remain immutable and retrievable.  
**Отказ:** ambiguous cluster — retain separate linked alerts.

### AL329.19 — Управление multiplicity and false-alarm budget
**Вход:** monitoring task family, number of tests, sequential protocol and error costs.  
**Действия:** применить заранее заданный multiplicity/online error control; учитывать число одновременно проверяемых targets, horizons and subgroups; вести cumulative false-alarm budget.  
**Выход:** alert significance and budget record.  
**Проверка:** thresholds were not chosen after seeing current alarm.  
**Отказ:** no approved policy — advisory-only signal.

### AL329.20 — Sequential evidence accumulation
**Вход:** time-ordered valid detector signals.  
**Действия:** обновлять evidence according to detector's documented sequential semantics; учитывать stopping rules, optional stopping and dependence; не перемножать зависимые p-values or arbitrary confidence scores.  
**Выход:** sequential evidence record.  
**Проверка:** evidence update is valid for detector assumptions.  
**Отказ:** unsupported dependence — keep evidence as uncombined signals.

### AL329.21 — Разделение drift и degradation
**Вход:** input drift, error drift, calibration, coverage and outcome quality.  
**Действия:** формировать отдельные hypotheses: distribution changed; forecast quality worsened; calibration worsened; pipeline changed; outcome process changed; drift without measurable harm; degradation without detected input drift.  
**Выход:** typed reliability diagnosis hypotheses.  
**Проверка:** drift signal never automatically equals degradation.  
**Отказ:** insufficient evidence — INDETERMINATE.

### AL329.22 — Проверка альтернативных причин
**Вход:** candidate incident and evidence graph.  
**Действия:** проверить measurement defect, data outage, label delay, unit/schema change, temporal mismatch, execution deviation, selection bias, censoring and population change; route causal attribution to AL-86/130.  
**Выход:** alternative cause checklist and owner handoff.  
**Проверка:** non-model explanations remain first-class hypotheses.  
**Отказ:** cause not identifiable — retain equivalence set.

### AL329.23 — Cross-model common-mode analysis
**Вход:** incidents across model families and shared lineage.  
**Действия:** искать общий data source, feature pipeline, target definition, regime, causal assumption or shared upstream model; отделять общий дефект от независимых failures.  
**Выход:** common-mode incident hypotheses.  
**Проверка:** synchronized alarms do not alone prove shared cause.  
**Отказ:** lineage incomplete — COMMON_CAUSE_UNKNOWN.

### AL329.24 — Проверка horizon and lead-time profile
**Вход:** multi-horizon reliability slices.  
**Действия:** сравнивать degradation onset and magnitude across forecast horizons; выявлять, где именно теряется predictive skill; сохранять различия между horizon-specific and origin-specific failures.  
**Выход:** horizon degradation profile.  
**Проверка:** horizons use comparable outcome cohorts.  
**Отказ:** unequal cohort maturity — defer comparison.

### AL329.25 — Subgroup and tail-risk surveillance
**Вход:** subgroup, rare-event and tail metrics.  
**Действия:** проверять worst-slice performance, tail coverage, rare-event recall/precision and distributional score; применять minimum sample and uncertainty conditions; не маскировать локальный ущерб общим средним.  
**Выход:** subgroup/tail reliability report.  
**Проверка:** small samples are marked low power, not healthy.  
**Отказ:** insufficient subgroup outcomes — MONITORING_BLIND_SPOT.

### AL329.26 — Проверка monitor coverage and blind spots
**Вход:** MonitoringCoverageMap and current monitoring obligations.  
**Действия:** сопоставить expected vs actual cadence, missing detector families, delayed outcomes, unsupported subgroups and resource gaps.  
**Выход:** coverage gap report.  
**Проверка:** no signal is not interpreted as no risk when coverage is absent.  
**Отказ:** coverage inventory incomplete — COVERAGE_UNKNOWN.

### AL329.27 — Расчёт incident severity with cost context
**Вход:** affected scope, evidence, uncertainty, downstream decision impact and false-alarm budget.  
**Действия:** определить severity from declared impact model; отдельно указывать confidence in incident existence, breadth and cause; учитывать reversibility and exposure.  
**Выход:** severity assessment.  
**Проверка:** severity is not a raw p-value ranking.  
**Отказ:** impact model missing — severity UNASSESSED.

### AL329.28 — Alert state machine and escalation
**Вход:** grouped signals, evidence and policy.  
**Действия:** переходить между WATCH, SUSPECTED, CONFIRMED, INDETERMINATE, RESTRICTED_RECOMMENDATION, RECOVERY_WATCH and CLOSED only under declared gates; preserve transitions and acknowledgements.  
**Выход:** incident state.  
**Проверка:** every transition has evidence and authority.  
**Отказ:** no authority — BLOCKED_FOR_REVIEW.

### AL329.29 — Ограничение exposure recommendation
**Вход:** confirmed degradation and current deployment context.  
**Действия:** подготовить рекомендацию ограничить use, horizon or subgroup; предложить fallback/abstention through existing policy owner; never disable or replace a model autonomously.  
**Выход:** bounded exposure recommendation.  
**Проверка:** recommendation distinct from applied action.  
**Отказ:** no owner approval — recommendation remains pending.

### AL329.30 — Routing diagnostic packets
**Вход:** ReliabilityIncidentArtifact and evidence.  
**Действия:** отправить typed packet: discrepancy diagnosis to AL-86/130; envelope coverage to AL-270; prediction lifecycle to AL-272-37; model adequacy/revision to AL-247/AL-129; combination/dependence to AL-328; transfer estimator calibration to AL-250; pipeline issues to data owners.  
**Выход:** owner-specific handoff receipts.  
**Проверка:** no duplicate implementation ownership.  
**Отказ:** no receiving owner — UNROUTED_BLOCKER.

### AL329.31 — Recovery watch and re-entry evaluation
**Вход:** owner-approved change/retraining/replacement and locked validation plan.  
**Действия:** открыть recovery watch; compare pre/post versions on independent temporal cohorts; monitor recurrence, calibration, tail and subgroup regressions; require owner approval for return to broader scope.  
**Выход:** RecoveryWatchRecord.  
**Проверка:** recovery is not inferred from short-term metric rebound.  
**Отказ:** no independent validation — RECOVERY_UNVERIFIED.

### AL329.32 — Post-incident review and false-alarm accounting
**Вход:** closed or matured incident.  
**Действия:** оценить true/false/indeterminate alarm under predeclared review protocol; измерить detection delay, missed scope, false escalation and cost; update policy only through approved versioning.  
**Выход:** post-incident review record.  
**Проверка:** detector threshold not retroactively tuned to erase prior false alarms.  
**Отказ:** outcome unresolved — keep incident provisional.

### AL329.33 — Immutable incident record and replay
**Вход:** all task, signals, slices, decisions and handoffs.  
**Действия:** register immutable artifact with input digests, detector versions, policy version, chronology, exclusions, uncertainty and review receipts; enable deterministic replay where sources support it.  
**Выход:** ReliabilityIncidentArtifact and audit trail.  
**Проверка:** source evidence and original alerts preserved.  
**Отказ:** incomplete provenance — STAGED, not confirmed.

### AL329.34 — Resource-aware monitoring scheduling
**Вход:** task priority, event rate, latency requirement, CPU/RAM/storage budget and monitoring coverage.  
**Действия:** schedule checks by risk and expected value; batch compatible reads; do not silently drop high-risk scopes; record sampling and skipped intervals.  
**Выход:** monitoring schedule and resource receipt.  
**Проверка:** monitoring gaps visible to coverage map.  
**Отказ:** budget conflict — owner escalation, not hidden degradation of coverage.

### AL329.35 — Cross-system reliability summary
**Вход:** all active incidents and reliability slices.  
**Действия:** prepare one coherent summary for unified Working State: what is healthy, degraded, unknown, unmonitored, pending outcomes and awaiting review; link underlying artifacts.  
**Выход:** typed reliability situation report.  
**Проверка:** no summary status overrides detailed source evidence.  
**Отказ:** inconsistent versions — mark summary stale.

### AL329.36 — Governance boundary and safe closure
**Вход:** incident state, owner receipts, recovery evidence and canonical policy.  
**Действия:** close, supersede or retain incident; ensure any model update, ensemble weight change, world-model update or deployment restriction was performed by its authorized owner; preserve dissent and unresolved alternatives.  
**Выход:** governed closure record.  
**Проверка:** AL-329 has no direct write authority to model parameters, ensemble weights, canonical memory or operational safety controls.  
**Отказ:** missing owner receipt — incident remains OPEN/BLOCKED.

## 8. Жизненный цикл и статусы

REGISTERED → CONTRACT_VALIDATION → TELEMETRY_COLLECTION → OUTCOME_MATURITY_CHECK → SLICE_UPDATE → SIGNAL_INGESTION → DEPENDENCE_AND_MULTIPLICITY_AUDIT → ALERT_GROUPING → ALTERNATIVE_CAUSE_REVIEW → LOCALITY_AND_SEVERITY → OWNER_ROUTING → HUMAN/OWNER_REVIEW → RESTRICTED_OR_WATCH_RECOMMENDATION → RECOVERY_WATCH → POST_INCIDENT_REVIEW → CLOSED/SUPERSEDED.

Статусы:
- REGISTERED;
- NEEDS_MONITORING_SPECIFICATION;
- EXPLORATORY_ONLY;
- COVERAGE_UNKNOWN;
- MONITORING_BLIND_SPOT;
- LOW_EVIDENCE;
- OUTCOME_UNRESOLVED;
- SIGNAL_UNTRUSTED;
- WATCH;
- SUSPECTED;
- CONFIRMED;
- INDETERMINATE;
- DEGRADED;
- RESTRICTED_RECOMMENDATION;
- BLOCKED_FOR_REVIEW;
- OWNER_ACKNOWLEDGED;
- RECOVERY_WATCH;
- RECOVERY_UNVERIFIED;
- RECOVERED_FOR_SCOPE;
- RECURRENCE;
- CLOSED;
- SUPERSEDED.

CONFIRMED applies to a defined incident hypothesis under a declared review protocol, not to an unbounded claim that a model is universally unreliable. RECOVERED_FOR_SCOPE is always scope-bound.

## 9. Инварианты INV329-01–INV329-42

- **INV329-01:** every operational monitoring obligation has a versioned contract.
- **INV329-02:** detector implementation remains with its canonical owner.
- **INV329-03:** forecast records remain immutable.
- **INV329-04:** only mature, correctly matched outcomes contribute to error claims.
- **INV329-05:** delayed and censored outcomes are not forecast failures.
- **INV329-06:** event time, processing time and forecast origin remain distinct.
- **INV329-07:** model version and source lineage are preserved.
- **INV329-08:** metric aggregation requires semantic comparability.
- **INV329-09:** point error, calibration, coverage and distributional quality remain distinct.
- **INV329-10:** aggregate performance cannot hide subgroup/horizon/tail failures.
- **INV329-11:** data drift is not equivalent to predictive degradation.
- **INV329-12:** error drift requires valid outcome matching.
- **INV329-13:** calibration guarantees retain their assumptions and scope.
- **INV329-14:** detector signal is not a final causal diagnosis.
- **INV329-15:** detector dependence and common inputs are recorded.
- **INV329-16:** correlated alerts are not counted as independent confirmations.
- **INV329-17:** alert grouping never deletes original signals.
- **INV329-18:** multiplicity policy is versioned before monitoring.
- **INV329-19:** sequential evidence respects the detector's mathematical assumptions.
- **INV329-20:** arbitrary confidence scores are never multiplied as probabilities.
- **INV329-21:** false-alarm budget is explicit.
- **INV329-22:** missing monitoring coverage is not healthy status.
- **INV329-23:** unknown sample adequacy remains UNKNOWN/LOW_EVIDENCE.
- **INV329-24:** degradation locality is no broader than evidence supports.
- **INV329-25:** cross-model synchronization does not prove common cause.
- **INV329-26:** alternative data, measurement and execution causes remain represented.
- **INV329-27:** cause may remain non-identifiable.
- **INV329-28:** severity includes decision impact and uncertainty, not only statistical significance.
- **INV329-29:** alert transition requires declared policy and authority.
- **INV329-30:** recommendation is distinct from applied restriction.
- **INV329-31:** AL-329 cannot autonomously disable, replace or retrain models.
- **INV329-32:** AL-329 cannot update AL-328 ensemble weights.
- **INV329-33:** AL-329 cannot write canonical World Model facts.
- **INV329-34:** model changes pass existing owner and holdout governance.
- **INV329-35:** recovery requires independent evidence and scoped criteria.
- **INV329-36:** old incident evidence is never overwritten by later revisions.
- **INV329-37:** monitoring schedule gaps are recorded.
- **INV329-38:** resource constraints cannot silently erase required coverage.
- **INV329-39:** replay and audit preserve policy/detector versions.
- **INV329-40:** incident closure preserves unresolved alternatives and dissent.
- **INV329-41:** all monitoring procedures are competencies of one Unified Mind, not independent agents.
- **INV329-42:** no claim of biological equivalence, consciousness or AGI achievement follows from this architecture.

## 10. Метрики и отчётность

### 10.1 Monitoring coverage
- obligation coverage ratio by model/target/horizon/regime/subgroup;
- outcome maturity and delay distribution;
- telemetry completeness;
- detector coverage and missing channel count;
- blind-spot inventory and age;
- skipped monitoring intervals and reasons.

### 10.2 Reliability
- point loss/bias by horizon and subgroup;
- proper scores for distributional forecasts;
- calibration error and interval/quantile coverage;
- sharpness and tail coverage;
- forecast skill vs fixed baseline;
- dependence/correlation drift;
- performance variability and worst-slice metrics.

### 10.3 Detection
- false alarm rate and false discovery accounting under declared protocol;
- detection delay and missed detection rate on validated fixtures;
- alert deduplication ratio;
- evidence uncertainty and effective sample size;
- alert dependence uncertainty;
- sequential error-budget consumption.

### 10.4 Governance
- owner acknowledgement latency;
- time to diagnosis and closure;
- restriction recommendation vs applied decision;
- recovery success by validated scope;
- recurrence rate;
- independent review completion;
- provenance completeness and replay reproducibility.

### 10.5 Resources
- CPU/RAM/storage/network use;
- per-monitor cost and scheduling latency;
- monitoring throughput and backlog;
- cost of false alarms and missed degradation.

No universal numeric threshold is imposed. Thresholds, windows, false-alarm costs and recovery conditions require domain-specific evidence and explicit approval.

## 11. Проектные сценарии EXP-240

Полный набор из 78 сценариев T240-001–T240-078 находится в EXP-240. Все сценарии NOT_STARTED. Сценарии покрывают outcome delay, temporal alignment, data pipeline drift, metric/calibration degradation, correlated detectors, multiplicity, alert grouping, locality, subgroup/tail risks, monitoring blind spots, routing, recovery and governance.

## 12. Уровни зрелости

- **L1:** architecture, source review and validation plan.
- **L2:** deterministic fixtures for telemetry contracts, outcome maturity, slicing, alert grouping and policy replay.
- **L3:** sequential monitoring integration with existing detectors, multiplicity control, cross-model locality and owner routing; independent validation.
- **L4:** multi-domain monitoring, calibrated false-alarm budgets, validated recovery watches and operational stress testing.
- **L5:** governed production surveillance with explicit coverage guarantees, safe abstention, owner approval, audit and rollback.

L1 does not mean monitoring has been implemented or that deployed models are currently monitored.

## 13. Правило внедрения

1. Инвентаризировать existing ForecastLedger, PredictionRecord, model registry, AL-182 event ledger, monitoring tables and SQL schema. Do not create a duplicate event ledger or second memory.
2. First implement read-only ingestion and MonitoringTask contract validation.
3. Reuse AL-247/AL-328/AL-272-37/AL-270/AL-250 telemetry and canonical detector outputs.
4. Implement reliability slices and monitoring coverage map before alert automation.
5. Add alert dependency graph and multiplicity policy only after detector lineage is available.
6. Keep recommendation and action separate; all restrictions/retraining/weight changes require authorized owner.
7. Build deterministic fixtures for delayed labels, censoring, revisions, correlated detectors, missing subgroups and regime changes.
8. Preserve all raw signals, false alarms, missed detections, unresolved causes and negative results.
9. Use SQL as the durable knowledge substrate under existing Memory Core ownership; architecture document defines logical contracts only.
10. Do not run GitHub Actions/CI without explicit direct owner permission.
11. ITHINK_NO_SIMPLIFICATION = TRUE. Do not omit any branch, failure mode, assumption, counterexample, provenance or governance condition.
