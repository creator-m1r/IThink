# AL-AR04-251 — Интеграция AL-250 с существующей памятью и трассируемостью переносов

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** L1 — интеграционная спецификация на основании чтения текущего default branch. Кодовая интеграция и runtime tests не заявляются.

## 1. Назначение

AL-251 определяет, как AL-250 использует существующие структуры IThink, не создавая вторую память, второй transfer registry или второй event ledger.

Цель — построить воспроизводимую цепочку:

`source transfer → estimator prediction → frozen protocol → independent target outcome → comparison → meta-evaluation → versioned reliability profile → governed evidence handoff`

Основной источник хронологии evaluation run — существующий AL-182 experiment event ledger. Долговременные знания и доказательства остаются в SQL Memory Core и существующих versioned evidence structures.

## 2. Подтверждённые структуры репозитория

### 2.1. SQL Memory Core — migration 001

Файл: `database/schema/001_memory_core.sql`.

Подтверждены таблицы:
- `memory_namespaces`;
- `memory_sources`;
- `memory_records`;
- `memory_record_versions`;
- `memory_relations`;
- `memory_record_sources`;
- `memory_evidence`;
- `memory_episodes`;
- `memory_observations`;
- `memory_hypotheses`;
- `memory_events`;
- `memory_episode_sources`.

`memory_record_versions`, sources, evidence, episodes, events, relations, observations и связанные таблицы имеют append-only защиту в migration 001. `memory_records` содержит current_version/lifecycle head, а версии контента хранятся отдельно.

### 2.2. Hypothesis/evidence memory — migration 007

Файл: `database/schema/007_hypothesis_evidence_memory.sql`.

Подтверждены:
- `memory_hypothesis_heads`;
- `memory_hypothesis_versions`;
- `memory_hypothesis_evidence`;
- `memory_hypothesis_evidence_links`;
- `memory_hypothesis_matrix_snapshots`;
- `memory_hypothesis_matrix_cells`;
- `memory_hypothesis_events`.

Evidence link связывает evidence с точной версией гипотезы и отношением SUPPORTS/CONTRADICTS/NEUTRAL/UNKNOWN/NOT_APPLICABLE. Evidence имеет review status, observation state, source ref, source independence group и content hash.

### 2.3. Experiment event ledger — migration 009 / AL-182

Файл: `database/schema/009_experiment_event_ledger.sql`.

Подтверждены:
- `memory_experiment_event_heads` — mutable compare-and-swap head;
- `memory_experiment_events` — append-only события с sequence, previous_event_hash, event_hash и event_json.

PHP: `AGI_php/src/ExperimentEventLedger.php`.
- EVENT_TYPES — закрытый список допустимых типов;
- appendEvent требует expectedHeadHash;
- событие строится с canonical JSON и SHA-256 chain;
- head обновляется compare-and-swap;
- verifyIntegrity проверяет цепочку;
- hash chain не доказывает истинность измерения, подлинность источника или полноту архива.

Текущие event types включают EXPERIMENT_REGISTERED, PROTOCOL_FROZEN, ANALYSIS_EXECUTED, RESULT_CLASSIFIED, CORRECTION_APPENDED, REPLICATION_LINKED, DATA_WITHDRAWAL_RECORDED и REVIEW_DECISION_RECORDED. AL-251 должен сначала использовать эти типы; новый enum не требуется для L1.

### 2.4. ForecastLedger — AL-85

Файл: `AGI_php/src/ForecastLedger.php`.

Подтверждены:
- immutable ForecastRecord и fingerprint;
- регистрация прогноза до начала действия;
- RETROSPECTIVE_ONLY для позднего прогноза;
- matching по target, unit и stratum;
- CENSORED для отсутствующего исхода;
- UNKNOWN при неподтверждённом исполнении;
- NON_COMPARABLE при mismatch;
- INSUFFICIENT_SAMPLE ниже порога калибровки.

**Ограничение:** ForecastLedger держит records/evaluations/prospective в PHP arrays процесса. В текущем виде он не является долговременным SQL хранилищем. Его семантика полезна как reference behavior, но AL-250 должен сохранять прогнозы и исходы через существующий AL-182 event ledger и SQL Memory Core.

### 2.5. Владелец предметных сущностей

| Объект | Подтверждённый владелец | Результат аудита |
|---|---|---|
| InquiryEpisode / MetaExperience / TransferAssessment | AL-018 | Концептуальные сущности перечислены в архитектурном документе; отдельная SQL таблица с таким именем не обнаружена в просмотренных migrations |
| TransferReport | AL-034 | Артефакт определён в архитектуре; использовать существующий workflow/record refs |
| TransferValidationRecord | AL-163 | Выходной контракт описан; не найден отдельный SQL table с этим именем |
| HeldOutEnvironmentValidation | AL-165 | Выходной контракт описан; не найден отдельный SQL table с этим именем |
| Transfer Certificate | AL-249 | Логический versioned certificate; хранить через существующие record/version/evidence links |
| TransferEstimatorEvaluation / MetaProfile | AL-250 | Логические контракты; отдельные таблицы не требуются |

Наличие концептуального типа в документации не доказывает наличие одноимённого runtime класса или SQL таблицы.

## 3. Архитектурное решение

### 3.1. Каноническая хронология

Каждый AL-250 evaluation run получает собственный `experiment_id` в AL-182. В payload событий передаются типизированные AL-250 данные с `payload_schema` и `payload_version`.

Рекомендуемая последовательность:
1. EXPERIMENT_REGISTERED — ссылка на estimator evaluation task, hypothesis и protocol.
2. PROTOCOL_FROZEN — estimand, regime, baseline, cohort/split manifest, evidence cutoff, estimator version и analysis plan.
3. ANALYSIS_EXECUTED — immutable locked prediction, scores, uncertainty, feature lineage и artifact refs.
4. RESULT_CLASSIFIED — независимый outcome, censoring/matching state, baseline outcome, transfer gain/loss.
5. ANALYSIS_EXECUTED — derived calibration/ranking/abstention report с кодом и версиями метрик.
6. REVIEW_DECISION_RECORDED — только решение о статусе evaluation profile; не deployment approval.
7. CORRECTION_APPENDED — корректировка/уточнение, связанное с исходным событием; исходное событие не изменяется.
8. REPLICATION_LINKED — ссылка на независимый run/cohort.
9. DATA_WITHDRAWAL_RECORDED — событие withdrawal, сохраняющее исторический факт и причину.

Типы событий AL-182 остаются неизменными. Семантика AL-250 живёт в versioned payload schema.

### 3.2. SQL projections и их роли

| Задача | Существующий объект | Роль |
|---|---|---|
| Долговременная сущность / профиль | memory_records | Mutable current head |
| История профиля | memory_record_versions | Immutable snapshots |
| Источники | memory_sources | Source identity, locator, digest, metadata |
| Привязка источников | memory_record_sources | Record-source lineage |
| Доказательство для знания | memory_evidence | Evidence attached to record |
| Эпизод | memory_episodes | Contextual experience payload |
| Общая история изменений | memory_events | Cross-entity event references; не дублировать полную AL-182 chain |
| Гипотеза | memory_hypothesis_heads/versions | Versioned reliability claims |
| Свидетельство гипотезы | memory_hypothesis_evidence | Immutable evidence and independence group |
| Связь гипотезы и evidence | memory_hypothesis_evidence_links | Supports/contradicts/neutral etc. |
| Хронология evaluation run | memory_experiment_event_heads/events | Canonical hash-chained event stream |

AL-182 event stream является первичной хронологией одного evaluation run. SQL records/evidence и гипотезы — долговременные знания/проекции и ссылки на события. Полные event payloads не копируются в несколько таблиц без необходимости.

### 3.3. Минимальный logical mapping

- AL-018 TransferAssessment → существующий TransferAssessment/MetaExperience reference и source episode IDs; точная runtime serialization требует отдельной проверки.
- AL-018 OutcomeRecord → исходная outcome/evidence reference; не копировать в новую таблицу.
- AL-034 TransferReport → versioned report artifact reference; source/target/baseline/outcome остаются прослеживаемыми.
- AL-163 TransferValidationRecord → validation artifact reference + AL-182 run/events.
- AL-165 HeldOutEnvironmentValidation → holdout artifact reference + environment cohort manifest.
- AL-249 Transfer Certificate → `memory_records` + `memory_record_versions`, evidence links and lifecycle events.
- AL-250 TransferEstimatorEvaluation → AL-182 experiment event stream; derived report artifact/version.
- AL-250 EstimatorMetaProfile → versioned `memory_records` snapshot, supported/contradicted by evidence links.

### 3.4. Почему не расширять ForecastLedger напрямую

ForecastLedger AL-85 — полезный локальный пример для prospective registration, immutable fingerprint, matching, censoring and insufficient sample. Однако:
- он in-memory;
- его ForecastRecord ориентирован на числовой прогноз action consequence;
- AL-250 оценивает разные estimands: ranking, binary success probability, transfer gain, causal transportability and decision utility;
- его текущая MAE calibration не заменяет Brier/log loss, reliability, domain-level calibration, selective risk или ranking metrics.

Поэтому AL-250 использует принципы AL-85, но не переопределяет AL-85 и не объявляет ForecastLedger долговременным хранилищем.

## 4. Событийный контракт AL-250

Каждый payload должен содержать:
- `payload_schema = "AL250"`;
- `payload_version`;
- `evaluation_id`;
- `estimator_id`, `estimator_version`, configuration digest;
- `regime`, `estimand`, outcome definition/horizon;
- `source_domain_ref`, `target_domain_ref`, task family;
- `protocol_ref`, cohort manifest refs, split unit;
- `evidence_cutoff`, prediction timestamp;
- `baseline_refs`;
- `prediction_ref` or locked prediction body;
- `outcome_ref`, censoring/matching status;
- `artifact_refs`, provenance, actor and reason.

Поля специфического события:
- prediction: score/rank/probability, uncertainty, feature lineage, prediction hash;
- outcome: measured result, baseline result, measurement process, target support, censoring;
- analysis: metrics, confidence intervals, sample sizes, subgroup scope, software/version;
- review: decision, reviewer, rationale, applicability scope;
- correction: target event ID, corrected interpretation, reason; immutable original retained.

Не помещать секретные/лишние данные в event payload. Большие datasets and artifacts хранятся отдельно, event содержит stable refs and digests.

## 5. Алгоритмы AL-251

### AL251-01 — Обнаружение источника истины

**Вход:** AL-250 evaluation request, repository contracts.  
**Действия:** Для каждого поля установить канонический владеющий компонент: AL-018 episode/MetaExperience; AL-034 TransferReport; AL-163 TransferValidationRecord; AL-165 HeldOutEnvironmentValidation; AL-249 Transfer Certificate; AL-182 experiment event stream. Не копировать объект в новую сущность.  
**Выход:** CanonicalOwnershipMap.  
**Проверка:** У каждого факта один владелец и явная ссылка на него.

### AL251-02 — Разрешение ссылок и версий

**Вход:** versioned refs from existing records.  
**Действия:** Проверить существование entity ID, version, artifact digest и domain/task refs; разрешать только точные версии; устаревшие/неразрешимые ссылки сохранять как unresolved, не подменять текущей версией.  
**Выход:** ResolvedReferenceSet.  
**Проверка:** Ссылка не разрешается по одному совпадающему имени.

### AL251-03 — Классификация записи

**Вход:** logical record and lifecycle metadata.  
**Действия:** Отделить immutable event, versioned record, evidence, hypothesis evidence, derived projection и in-memory runtime object; запретить смешение статусов и жизненных циклов.  
**Выход:** StorageClassMap.  
**Проверка:** Класс хранения соответствует контракту источника.

### AL251-04 — Сопоставление TransferAssessment

**Вход:** AL-018 conceptual entities.  
**Действия:** Сопоставить TransferAssessment с versioned transfer assessment record или его существующей сериализованной формой; не создавать параллельный TransferAssessment и не считать название сущности доказательством реализации.  
**Выход:** AL018TransferAssessmentRef.  
**Проверка:** Реальная сериализация подтверждена отдельно от концептуального документа.

### AL251-05 — Сопоставление MetaExperience

**Вход:** AL-018 episode and outcome refs.  
**Действия:** Сопоставить MetaExperience с существующими episode/outcome/evidence refs; сохранять исходные эпизоды, стратегию, контекст, качество исхода и альтернативные объяснения; не агрегировать до потери lineage.  
**Выход:** MetaExperienceLineage.  
**Проверка:** Каждый meta-experience выводим к исходным эпизодам.

### AL251-06 — Сопоставление TransferReport

**Вход:** AL-034 report contract.  
**Действия:** Сопоставить source/target, baseline, target score, transfer gain/loss, risk, constraints, validation and decision; сохранить отчёт как артефакт/версию существующего record workflow, а не новую таблицу.  
**Выход:** AL034TransferReportRef.  
**Проверка:** Поля TransferReport имеют точные ссылки на первичные outcomes.

### AL251-07 — Сопоставление TransferValidationRecord

**Вход:** AL-163 validation output.  
**Действия:** Привязать независимый протокол, locked predictions, target observations, baseline, negative cases и validation status; не превращать mapping score в outcome.  
**Выход:** AL163ValidationRef.  
**Проверка:** Результат validation отделён от предположений mapping.

### AL251-08 — Сопоставление HeldOutEnvironmentValidation

**Вход:** AL-165 environment holdout output.  
**Действия:** Сохранить environment-level holdout identity, model/mechanism version, environment lineage, invariance tests, calibration and limitations; random row split не выдавать за environment holdout.  
**Выход:** AL165HoldoutRef.  
**Проверка:** Независимость определяется на уровне среды.

### AL251-09 — Сопоставление Transfer Certificate

**Вход:** AL-249 logical certificate.  
**Действия:** Сохранить certificate version, scope, shift profile, mapping, assumptions, locked predictions, validation, negative evidence and revocation state через versioned record и связанные события/свидетельства.  
**Выход:** AL249CertificateRef.  
**Проверка:** Сертификат не переписывается при новых исходах.

### AL251-10 — Проектирование AL-182 event envelope

**Вход:** ExperimentEventLedger contract.  
**Действия:** Использовать experiment_id как evaluation run ID; фиксировать estimator/version, regime, estimand, cohort manifest, protocol digest и evidence cutoff в frozen protocol payload.  
**Выход:** AL250EventEnvelope.  
**Проверка:** Каждая оценка имеет собственный воспроизводимый протокол.

### AL251-11 — Выбор разрешённого типа события

**Вход:** AL-182 EVENT_TYPES.  
**Действия:** Для жизненного цикла использовать существующие типы: EXPERIMENT_REGISTERED, PROTOCOL_FROZEN, ANALYSIS_EXECUTED, RESULT_CLASSIFIED, REVIEW_DECISION_RECORDED, CORRECTION_APPENDED, REPLICATION_LINKED, DATA_WITHDRAWAL_RECORDED. Не расширять enum без отдельной необходимости.  
**Выход:** AL182EventTypeMapping.  
**Проверка:** Все типы принимаются текущим валидатором.

### AL251-12 — Предварительная фиксация прогноза

**Вход:** AL-250 estimator output, AL-182 ledger.  
**Действия:** Записать estimator output, score/rank/probability, uncertainty, feature lineage, cutoff, target estimand и baseline до раскрытия исхода; получить event hash; последующие изменения оформлять correction event.  
**Выход:** LockedTransferPrediction.  
**Проверка:** Prediction immutable and prospective.

### AL251-13 — Регистрация исхода

**Вход:** AL-182 experiment events, target evidence.  
**Действия:** Добавлять outcome как отдельное событие с source refs, measurement context, horizon, censoring, target result and baseline result; не заменять prediction payload.  
**Выход:** TransferOutcomeEvent.  
**Проверка:** Исход связан с прогнозом по ID и не редактирует его.

### AL251-14 — Проверка сопоставимости исхода

**Вход:** prediction/outcome contracts.  
**Действия:** Проверить target, unit, horizon, environment, task family, protocol, estimator version, population, measurement process and execution status; при mismatch вернуть NON_COMPARABLE с причинами.  
**Выход:** OutcomeComparabilityDecision.  
**Проверка:** Несопоставимые значения не участвуют в метриках.

### AL251-15 — Проекция гипотезы надёжности

**Вход:** existing hypothesis evidence store.  
**Действия:** Если метаоценка относится к проверяемому утверждению о методе, связать evidence с точной hypothesis version и relation SUPPORTS/CONTRADICTS/NEUTRAL/UNKNOWN; не создавать новую гипотезу на каждый score.  
**Выход:** EstimatorReliabilityEvidenceLink.  
**Проверка:** Evidence относится к конкретной версии гипотезы.

### AL251-16 — Формирование versioned meta-profile

**Вход:** memory_records and memory_record_versions.  
**Действия:** Сформировать snapshot estimator reliability по scope/версии/когорте; новый профиль — новая версия record; старые версии сохраняются; ссылки на supporting/contradicting evidence обязательны.  
**Выход:** EstimatorMetaProfileVersion.  
**Проверка:** Профиль полностью реконструируется из первичных событий.

### AL251-17 — Проверка целостности и replay

**Вход:** AL-182 verifyIntegrity, exported history.  
**Действия:** Проверить хеш-цепочку и порядок событий; реконструировать прогноз, исход, оценки и profile snapshot из событий; отличать chain integrity от истинности измерений и полноты внешних источников.  
**Выход:** DeterministicEvaluationReplay.  
**Проверка:** Replay совпадает с зафиксированным derived report.

### AL251-18 — Управляемая передача между владельцами

**Вход:** AL-018/034/163/165/249.  
**Действия:** Передавать только versioned references and evidence events в существующие контуры; не активировать политики, не повышать статусы, не обновлять модель и не исполнять эксперименты.  
**Выход:** GovernedEvidenceHandoff.  
**Проверка:** Каждый получатель сохраняет собственный approval gate.

## 6. Архитектурные инварианты

1. AL-251 является интеграционным слоем единого IThink, а не отдельным агентом.
2. AL-251 не создаёт вторую SQL memory.
3. Новые SQL migrations в этом этапе запрещены.
4. Не создаётся параллельный TransferAssessment.
5. Не создаётся параллельный MetaExperience.
6. Не создаётся новый TransferReport registry.
7. Не создаётся второй experiment event ledger.
8. AL-182 остаётся владельцем hash-chained experiment events.
9. AL-018 остаётся владельцем inquiry episodes и meta-learning experience.
10. AL-034 остаётся владельцем continual-learning transfer governance.
11. AL-163 остаётся владельцем structural analogy validation.
12. AL-165 остаётся владельцем mechanism invariance and held-out environment validation.
13. AL-249 остаётся владельцем конкретного transfer certificate.
14. AL-250 остаётся владельцем meta-evaluation semantics and estimator reliability profile.
15. Conceptual entity in documentation is not proof of implemented PHP class.
16. Every entity reference includes exact version when versioned.
17. Unresolved references are not silently replaced by latest versions.
18. Primary experiment event stream is the canonical chronology for an evaluation run.
19. Event payloads carry schema/type identifiers and schema version.
20. Existing AL-182 event types are reused unless a reviewed extension is necessary.
21. AL-182 event rows remain append-only.
22. AL-182 hash-chain integrity is not evidence authenticity or scientific validity.
23. Event head compare-and-swap is required for concurrent append.
24. Prediction event precedes outcome disclosure.
25. Prediction payload cannot be edited after lock.
26. Corrections are appended as explicit correction events.
27. Retrospective forecasts are excluded from confirmatory prospective scoring.
28. Missing outcomes are CENSORED/UNKNOWN, never numeric zero.
29. Non-comparable outcomes are excluded from metrics with explicit reason.
30. Transfer outcome is compared with predeclared baseline.
31. Positive, negative, null and inconclusive transfer remain distinct.
32. Evidence links retain source and independence group.
33. One source lineage is not counted as independent replication.
34. Hypothesis evidence links target exact hypothesis version.
35. Meta-profile snapshots are versioned, never overwritten.
36. Derived projections can be rebuilt from canonical events.
37. Derived profile includes estimator version and evaluation scope.
38. AL-85 ForecastLedger is currently in-memory and is not the durable store.
39. AL-85 semantics may be reused only with transfer-specific estimand validation.
40. No automatic policy activation, knowledge promotion or model update occurs.
41. CI/GitHub Actions are not run without explicit owner approval.

## 7. Условия приёмки

- Mapping опирается на реально прочитанные migrations 001/007/009 и PHP-классы.
- AL-182 остаётся единственной канонической event chain для evaluation run.
- ForecastLedger обозначен как in-memory; не используется как durable store.
- Не создаются новые SQL migrations, таблицы и параллельные registries.
- Все прогнозы фиксируются до исходов.
- Outcomes имеют независимые refs и matching status.
- Versioned profiles реконструируются из event/evidence lineage.
- Hash integrity не трактуется как scientific truth.
- AL-018/034/163/165/249 сохраняют свои approval/gov boundaries.
- CI не запускается без отдельного разрешения.

## 8. Реальный статус

Этот документ — интеграционная спецификация по чтению репозитория. Он не утверждает, что AL-250 уже подключён к SQL или что runtime vertical slice прошёл тесты. Следующий этап AL-252 реализует read-only transfer replay поверх AL-182/AL-183; см. [AL-AR04-252](00AR-04_AL-AR04-252_DETERMINISTIC_TRANSFER_EVALUATION_REPLAY.md) и [EXP-128](../experiments/128_AL252_DETERMINISTIC_TRANSFER_REPLAY_VALIDATION_PLAN.md). Append-only writer остаётся отдельной последующей стадией и требует review.
