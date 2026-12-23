# AL-AR04-328 — Forecast Integration, Dependence-Aware Combination & Coherence Reconciliation

**Идентификатор:** AL-AR04-328  
**Версия:** 1.0  
**Зрелость:** L1 — архитектурная спецификация и план валидации. Исполняемая реализация и независимая валидация не заявляются.  
**База:** AL-AR04-327 — Causal World Model & Mechanism Discovery.  
**Архитектурная константа:** IThink — единый когнитивный runtime, одна Cognitive Identity, один общий Working State, одна долговременная память и единая World Model. Forecast producers — внутренние компетенции/процедуры или внешние модели, а не самостоятельные разумы.

## 1. Назначение

AL-328 определяет единый проверяемый процесс интеграции нескольких прогнозов, относящихся к одному и тому же будущему объекту, событию, переменной или системе. Он отвечает за то, чтобы IThink мог:
- принять несколько forecast artifacts от разных моделей, методов, компетенций, временных масштабов и информационных каналов;
- проверить, действительно ли прогнозы относятся к одному estimand, target, population, context, evidence cutoff and horizon;
- выявить зависимость между источниками и коррелированные ошибки, общие данные, общие предположения и общие blind spots;
- сопоставить простые и сложные способы комбинации без предположения, что ensemble всегда лучше отдельной модели;
- выбрать допустимый режим интеграции для point, interval, quantile, event-probability, distributional and trajectory forecasts;
- сохранить disagreement, multimodality, tail risk, asymmetry and rare-event alternatives;
- формировать coherent forecasts для иерархических, групповых, cross-temporal и линейно связанных величин;
- оценивать incremental value комбинации относительно каждого участника и простых baselines;
- ограничивать scope комбинированного прогноза по качеству исходных forecasts и условиям валидации;
- передавать объединённый прогноз в AL-247 как единый forecast artifact, сохраняя constituent forecasts и полный provenance;
- возвращать отчёты качества владельцам исходных моделей и AL-247/AL-250 по назначению.

Главная задача AL-328 — не выбрать «самую умную модель» и не провести голосование между внутренними исполнителями. Задача — построить математически и семантически допустимое объединение прогнозных свидетельств, если основания для объединения существуют.

## 2. Границы ответственности и повторное использование

### 2.1. AL-328 владеет
1. Сопоставлением прогнозных контрактов и проверкой совместимости.
2. Реестром конкретного набора constituent forecast artifacts в пределах одной операции интеграции.
3. Анализом зависимости, дублирования источников и корреляции ошибок.
4. Выбором и оценкой комбинационной схемы.
5. Расчётом комбинации point/interval/quantile/probabilistic forecasts.
6. Выявлением чрезмерной концентрации веса и деградации разнообразия.
7. Reconciliation прогнозов, связанных явными агрегатными/линейными ограничениями.
8. Проверкой coherent joint distributions и совместимости сценариев.
9. Сравнением ансамбля с constituent forecasts и naive baselines.
10. Формированием объяснимого ForecastIntegrationArtifact и handoff.

### 2.2. AL-328 не владеет
- генерацией исходных прогнозов и world-state rollouts — AL-247;
- причинным discovery, causal graph and mechanism identification — AL-327 и соответствующие существующие владельцы;
- восстановлением скрытого состояния — AL-164;
- временной онтологией, event identity, интервалами и временной сеткой — AL-149/166/207;
- сегментацией событий и построением эпизодов — AL-150;
- причинной атрибуцией отсроченных исходов — 00T-14;
- общим оцениванием переносимости знаний и calibration of transferability estimators — AL-250;
- admission и обновлением canonical World Model — AL-243;
- общей памятью, provenance, reconciliation и execution control — AL-129/130/321/322 по их контрактам.

AL-328 может использовать proper scoring rules, calibration reports, temporal holdout and drift diagnostics как методы оценки интеграции. Это не создаёт вторую систему общей калибровки и не передаёт AL-328 полномочия менять статусы AL-247/AL-250.

### 2.3. Принцип отсутствия независимых агентов

Forecast source может быть:
- отдельной моделью/версией внутри единого runtime;
- специализированной вычислительной процедурой;
- результатом симулятора AL-247;
- внешней моделью или источником, явно помеченным как внешний;
- экспертным прогнозом человека с provenance и scope.

Наличие нескольких источников не означает наличие нескольких личностей, автономных целей, собственных долговременных памятей или независимых центров принятия решений. AL-328 не проводит majority vote и не считает число согласных прогнозов доказательством истины.

## 3. Научные основания и ограничения переноса

### 3.1. Forecast combinations
Wang, Hyndman, Li & Kang (2023) систематически рассматривают более чем пятидесятилетнюю литературу по комбинации прогнозов: equal-weight combinations, estimated weights, time-varying weights, nonlinear combinations, correlation-aware methods, cross-learning, point and probabilistic forecast combinations. Обзор подчёркивает широкое использование комбинаций и разнообразие методов, но не гарантирует улучшение для любого набора прогнозов.

**Инженерный перенос:** сравнивать равные веса, простые baselines и более сложные схемы; учитывать корреляцию ошибок; не выбирать сложную комбинацию только по обучающему score.

### 3.2. Forecast reconciliation
Athanasopoulos, Hyndman, Kourentzes & Panagiotelis (2024) рассматривают согласование прогнозов для иерархических и сгруппированных временных рядов, где агрегированные величины должны удовлетворять известным ограничениям. Отдельные модели могут выдавать несогласованные прогнозы даже при корректных индивидуальных предсказаниях.

**Инженерный перенос:** отделить combination (объединение альтернативных прогнозов одного target) от reconciliation (обеспечение согласованности нескольких связанных targets). Сохранять матрицу/набор ограничений и происхождение корректировки.

### 3.3. Proper scoring rules
Gneiting & Raftery (2007) описывают proper и strictly proper scoring rules для оценки вероятностных прогнозов. Такие scoring rules оценивают прогнозное распределение вместе с реализовавшимся исходом; калибровка и sharpness — разные, но взаимосвязанные аспекты качества.

**Инженерный перенос:** оценивать вероятностную комбинацию подходящими scoring rules; не использовать произвольную метрику, поощряющую чрезмерно узкие интервалы или искусственную уверенность.

### 3.4. Multivariate scoring and aggregation
Работа 2025 года по multivariate proper scoring rules показывает, что propriety сама по себе не гарантирует полного и информативного описания качества; разные scoring rules могут отражать разные характеристики совместного распределения.

**Инженерный перенос:** не сводить качество многомерного ансамбля к одной метрике; дополнять общие scores проверкой маргиналий, зависимостей, ограничений и важных преобразований.

### 3.5. Ограничения
- Улучшение среднего score не гарантирует улучшения каждого target, horizon, regime, subgroup or tail event.
- Корреляция ошибок оценивается по доступным данным и может измениться при regime shift.
- Весовая схема, выбранная на тех же данных, на которых сообщается качество, подвержена selection bias.
- Согласованность ограничений не доказывает правильность прогноза.
- Несколько моделей могут разделять один и тот же источник ошибки.
- Прогнозные распределения не дают причинного объяснения; для этого нужен causal model и assumptions AL-327.
- Исследовательские результаты не доказывают биологическую эквивалентность архитектуры IThink, наличие сознания или достижение AGI.

## 4. Термины и типы прогнозов

- **Forecast artifact:** неизменяемая запись прогноза, зарегистрированная до получения outcome.
- **Constituent forecast:** исходный прогноз, являющийся участником интеграции.
- **Forecast target:** точно определённая величина, событие, траектория или функционал состояния.
- **Forecast contract:** target, population/system, units, context, evidence cutoff, origin time, horizon, event definition, conditioning information and acceptance semantics.
- **Combination:** построение нового прогноза для одного target из нескольких допустимых прогнозов того же target.
- **Reconciliation:** корректировка набора связанных прогнозов для выполнения известных математических/агрегатных ограничений.
- **Forecast dependence:** статистическая и информационная зависимость между прогнозами и/или их ошибками.
- **Error covariance:** совместная структура ошибок, оценённая на корректно выровненных out-of-sample outcomes.
- **Forecast diversity:** различие источников, методов, assumptions, features, regimes and failure modes; не просто различие чисел.
- **Linear pool:** взвешенная смесь вероятностных распределений.
- **Quantile pool:** объединение квантильных функций с проверкой монотонности и допустимости.
- **Stacking:** оценка комбинации на out-of-sample прогнозах, с отдельной защитой от leakage.
- **Coherence constraint:** математическое равенство/неравенство, связывающее несколько target series or forecast quantities.
- **Joint coherence:** совместное распределение удовлетворяет ограничениям почти наверное или в явно заданном смысле.
- **Disagreement:** несовпадение constituent forecasts, не обязательно являющееся ошибкой.
- **Ensemble collapse:** доминирование одного источника/семейства либо потеря полезного разнообразия.
- **Combination scope:** проверенные условия использования конкретной схемы интеграции.
- **Forecast vintage:** версия прогноза на конкретный origin time and information cutoff.
- **Outcome vintage:** версия фактического результата, доступная на момент проверки; поздние исправления не переписывают первоначальный результат.

## 5. Формальный контракт совместимости

До математической комбинации AL-328 обязан проверить:

1. **Target identity:** прогнозируется одна и та же переменная/событие либо существует явное отображение.
2. **Estimand identity:** совпадают определение результата, population/system, aggregation level and target semantics.
3. **Origin alignment:** прогнозы относятся к одному origin time либо к допустимым origin vintages с явно заданным преобразованием.
4. **Horizon alignment:** совпадают временной горизонт и временная семантика; различия не скрываются усреднением.
5. **Evidence cutoff:** ни один участник не использует сведения, появившиеся после общего cutoff, если это не отдельный nowcast/update task.
6. **Units and transformations:** единицы, шкалы, log/level, normalization, offsets and inverse transforms согласованы.
7. **Conditioning set:** условия, известные каждому прогнозу, перечислены; различия не маскируются как одинаковые информационные условия.
8. **Population and context:** домен, режим, контекст, subgroup and causal scope совместимы.
9. **Forecast type:** point, quantile, interval, marginal distribution, joint distribution, event probability or trajectory типизированы.
10. **Provenance and version:** source model, version, data lineage, training cutoff, code/config and prediction registration доступны.
11. **Independence/leakage audit:** общие train records, shared features, upstream model outputs, duplicated sources and target leakage описаны.
12. **Outcome matching:** правило будущего сопоставления с фактом задано до комбинации.

Если хотя бы одно обязательное условие не выполняется, участник исключается из конкретной комбинации с reason code либо создаётся отдельная комбинационная задача. Нельзя «привести к общему виду» семантически разные прогнозы без явно проверяемого transformation contract.

## 6. Логические структуры данных

Физические таблицы и долговременное хранение остаются у существующего Memory Core/owners. Ниже — логические контракты, а не требование создавать новую базу данных.

### 6.1 ForecastIntegrationTask
- integration_id, version, owner_ref;
- target_ref, estimand_ref, population_ref, context_ref;
- forecast_origin, common_evidence_cutoff, target_horizon;
- forecast_type, units, target_schema_ref;
- required_constraints_ref, risk_class;
- comparison_protocol_ref, status.

### 6.2 ConstituentForecastRef
- constituent_id, prediction_record_ref, model_id/version;
- producer_kind, producer_owner_ref, source_lineage_ref;
- target_contract_ref, origin, cutoff, horizon;
- forecast_representation, distribution_ref or values;
- assumptions_ref, scope_ref, uncertainty_ref;
- known_shared_inputs[], upstream_dependencies[];
- inclusion_status, exclusion_reason.

### 6.3 ForecastCompatibilityReport
- compatibility_id, integration_ref;
- checks[]: target, estimand, origin, horizon, units, population, context, cutoff, representation, lineage;
- transformation_refs[], unresolved_mismatches[];
- compatible_subset[], excluded_constituents[];
- reviewer/status.

### 6.4 ForecastDependenceProfile
- dependence_id, integration_ref, evaluation_cohort_ref;
- aligned_outcome_refs[], forecast_error_vectors[];
- error_covariance_ref, correlation_matrix_ref;
- common_data_overlap[], common_assumption_overlap[];
- residual_dependence_report, sample_size, effective_sample_size;
- estimation_method, uncertainty, regime_scope.

### 6.5 CombinationMethodCandidate
- method_id/version, method_family;
- eligible_forecast_types[], assumptions[];
- weight_constraints, regularization;
- training_protocol_ref, temporal_validation_protocol_ref;
- fallback_method_ref, compute_budget, limitations.

### 6.6 CombinationWeightRecord
- weight_record_id, integration_ref, method_ref;
- constituent_refs[], weights[], effective_weight_concentration;
- estimation_cohort_ref, evidence_cutoff;
- weight_uncertainty, stability_report;
- constraint_status, reviewer/status.

### 6.7 ForecastReconciliationContract
- reconciliation_id, target_refs[];
- aggregation_or_linear_constraint_matrix_ref;
- constraint_rhs_ref, units, temporal_alignment;
- hard_or_soft_constraint, tolerance;
- covariance_or_metric_ref, allowed_adjustment;
- infeasibility_policy, provenance_ref.

### 6.8 ForecastIntegrationArtifact
- artifact_id/version, integration_ref;
- constituent_forecast_refs[], method_ref, weights_ref;
- combined_point/quantile/distribution/trajectory_ref;
- reconciliation_ref, disagreement_ref;
- uncertainty_decomposition_ref, applicability_scope_ref;
- baseline_comparison_ref, evaluation_report_ref;
- immutable_digest, created_at, status.

### 6.9 ForecastDisagreementReport
- disagreement_id, constituent_refs[];
- aligned_residuals[], point_spread, distribution_distance;
- tail_disagreement, mode_disagreement, sign_conflict;
- likely_common_failure_modes[], unknowns[];
- actionability, escalation_ref.

### 6.10 CombinationEvaluationRecord
- evaluation_id, artifact_ref, locked_protocol_ref;
- rolling_origin_cohort_refs[], calibration_cohort_ref, holdout_ref;
- constituent_scores[], baseline_scores[], combined_scores[];
- proper_scoring_reports[], calibration_report_ref;
- coherence_metrics[], subgroup_and_horizon_slices[];
- uncertainty, compute_cost, failure_cases;
- promotion_recommendation, reviewer_receipt.

## 7. Алгоритмы AL328.01–AL328.34

### AL328.01 — Постановка задачи интеграции
**Вход:** request to combine forecasts and target definition.  
**Действия:** создать ForecastIntegrationTask; определить target, estimand, population, context, origin, horizon, units, type and constraints; закрепить evaluation protocol before seeing outcomes.  
**Выход:** versioned integration task.  
**Проверка:** задача не сводится к «усреднить числа».  
**Отказ:** неполный target contract — NEEDS_SPECIFICATION.

### AL328.02 — Сбор constituent forecast artifacts
**Вход:** registered predictions from AL-247/internal forecast procedures/external sources.  
**Действия:** получить immutable forecast refs; не пересчитывать и не переписывать исходные записи; сохранить model versions, cutoffs, assumptions and lineage.  
**Выход:** candidate constituent set.  
**Проверка:** каждый forecast существовал до outcome.  
**Отказ:** незарегистрированный/ретроспективный прогноз — INELIGIBLE.

### AL328.03 — Проверка target и estimand identity
**Вход:** task and constituent contracts.  
**Действия:** сравнить semantic target, population, outcome definition, aggregation level and estimand; при допустимости применить только versioned explicit mapping.  
**Выход:** target compatibility report.  
**Проверка:** совпадение имён не считается совпадением смысла.  
**Отказ:** неэквивалентные estimands — SEPARATE_TASKS.

### AL328.04 — Выравнивание origin и forecast vintage
**Вход:** origin timestamps and forecast vintages.  
**Действия:** определить общий origin; различать forecast, nowcast, update and retrospective reconstruction; учитывать event time/knowledge time по AL-149.  
**Выход:** origin alignment map.  
**Проверка:** позднее знание не протекает в более ранний прогноз.  
**Отказ:** origin cannot be aligned — NO_COMBINATION.

### AL328.05 — Выравнивание горизонта и temporal semantics
**Вход:** horizons, intervals, temporal grids from AL-166/207.  
**Действия:** привести прогнозы к общему horizon только через проверяемую aggregation/disaggregation rule; сохранять исходные resolution and uncertainty.  
**Выход:** horizon compatibility map.  
**Проверка:** агрегирование не скрывает пропущенные краткосрочные события.  
**Отказ:** недопустимое временное преобразование — HORIZON_MISMATCH.

### AL328.06 — Выравнивание единиц и преобразований
**Вход:** variable units, transforms and normalization metadata.  
**Действия:** проверить размерность; применять обратимые преобразования с сохранением parameter/version; отдельно учитывать нелинейные преобразования распределений.  
**Выход:** unit-compatible forecast set.  
**Проверка:** арифметика не выполняется над несовместимыми единицами.  
**Отказ:** неизвестное преобразование — UNIT_UNRESOLVED.

### AL328.07 — Проверка common evidence cutoff
**Вход:** training/evidence cutoff of each constituent.  
**Действия:** определить общий information cutoff; обнаружить forecasts, использующие будущие факты относительно origin; разделить nowcast with new data from forecast combination.  
**Выход:** cutoff audit.  
**Проверка:** ни один участник не получает несправедливого доступа к future information.  
**Отказ:** leakage — исключить участника и пометить contamination.

### AL328.08 — Аудит общего происхождения и дублирования
**Вход:** source lineage, upstream dependencies, data snapshots.  
**Действия:** выявить общие первичные данные, производные датасеты, shared embeddings/features, duplicated external sources and copied assumptions; построить dependency graph.  
**Выход:** lineage overlap report.  
**Проверка:** число моделей не трактуется как число независимых свидетельств.  
**Отказ:** lineage unknown — dependence status UNKNOWN.

### AL328.09 — Оценка зависимости ошибок
**Вход:** aligned historical forecasts and outcomes from rolling-origin evaluation.  
**Действия:** вычислить paired forecast errors; оценить covariance/correlation only on valid out-of-sample pairs; проверить sample adequacy, nonstationarity and regime scope; сохранить uncertainty of dependence estimates.  
**Выход:** ForecastDependenceProfile.  
**Проверка:** корреляция ошибок не оценивается на обучающих fitted residuals как будто это out-of-sample.  
**Отказ:** мало данных — use conservative fallback, no precise covariance claim.

### AL328.10 — Построение diversity profile
**Вход:** source lineage, model classes, assumptions, residual patterns and regimes.  
**Действия:** оценить различия источников информации, архитектур, feature sets, inductive assumptions, regimes and failure modes; отдельно отметить номинальное разнообразие без информационной независимости.  
**Выход:** forecast diversity report.  
**Проверка:** diversity not inferred from model count or branding.  
**Отказ:** evidence insufficient — diversity UNKNOWN.

### AL328.11 — Построение constituent baseline matrix
**Вход:** eligible forecasts and common evaluation cohorts.  
**Действия:** зафиксировать score each constituent, naive persistence/no-change, frequency, seasonal/simple transition and domain baseline; preserve identical split and target semantics.  
**Выход:** baseline matrix.  
**Проверка:** сравнение использует одинаковые forecast origins and outcomes.  
**Отказ:** non-comparable baseline — no superiority claim.

### AL328.12 — Выбор simplest valid combination
**Вход:** eligible set, baselines, risk and compute budget.  
**Действия:** начать с equal-weight/simple robust combination; complexity increases only when rolling-origin evidence demonstrates stable incremental value.  
**Выход:** candidate method order.  
**Проверка:** complexity premium is measured.  
**Отказ:** no evidence of improvement — retain best validated constituent or abstain.

### AL328.13 — Комбинация point forecasts
**Вход:** aligned scalar/vector point forecasts.  
**Действия:** compute simple mean, weighted mean, median or robust estimator as separately versioned candidates; account for scale and dependence; preserve constituent values.  
**Выход:** point combination candidates.  
**Проверка:** aggregation method and weights reproducible.  
**Отказ:** outlier handling changes semantics — require explicit policy.

### AL328.14 — Комбинация interval forecasts
**Вход:** compatible prediction intervals and nominal coverage levels.  
**Действия:** compare interval semantics; do not average lower/upper endpoints blindly if resulting coverage is unsupported; build calibrated candidate intervals from out-of-sample residuals or valid probabilistic distributions.  
**Выход:** interval combination candidates.  
**Проверка:** nominal coverage is not assumed to survive endpoint averaging.  
**Отказ:** coverage basis unknown — label UNCALIBRATED.

### AL328.15 — Комбинация quantile forecasts
**Вход:** quantile functions at stated probability levels.  
**Действия:** combine only compatible quantile targets; enforce monotonicity across quantile levels using a declared projection/rearrangement method; record adjustment magnitude and tail loss.  
**Выход:** monotone combined quantile function.  
**Проверка:** quantile crossing absent or explicitly unresolved.  
**Отказ:** quantile levels/semantics mismatch — QUANTILE_INCOMPATIBLE.

### AL328.16 — Линейный пул вероятностных распределений
**Вход:** compatible predictive distributions.  
**Действия:** construct mixture distribution with explicit nonnegative weights summing to one; preserve multimodality and component tails; distinguish mixture from averaging distribution parameters.  
**Выход:** linear-pool predictive distribution.  
**Проверка:** output is a valid probability distribution.  
**Отказ:** component support incompatible — transform with explicit contract or reject.

### AL328.17 — Альтернативные схемы probabilistic pooling
**Вход:** distributional forecasts and validation data.  
**Действия:** compare linear pool, logarithmic pool, quantile pool or other justified methods; record each method's assumptions, support behavior, sensitivity and proper-score performance.  
**Выход:** pooling candidate set.  
**Проверка:** no pooling method selected from in-sample fit alone.  
**Отказ:** mathematical conditions fail — method invalid.

### AL328.18 — Сохранение многомодальности и асимметрии
**Вход:** constituent distributions and scenarios.  
**Действия:** detect distinct modes, skew, heavy tails, discontinuities and rare-event mass; prevent collapse to a misleading mean or Gaussian approximation; preserve component/scenario references.  
**Выход:** multimodality and tail preservation report.  
**Проверка:** mean does not erase materially distinct futures.  
**Отказ:** representation cannot retain shape — emit bounded summary plus explicit loss report.

### AL328.19 — Оценка weight estimation protocol
**Вход:** historical out-of-sample constituent forecasts.  
**Действия:** estimate weights only on development/rolling-origin cohorts; use regularization, non-negativity or constraints only when declared; quantify parameter uncertainty; freeze weights before final holdout.  
**Выход:** versioned weight candidate.  
**Проверка:** holdout never tunes weights.  
**Отказ:** insufficient history — equal-weight/robust baseline or no combination.

### AL328.20 — Ограничение веса и защита от domination
**Вход:** estimated weights and source dependence.  
**Действия:** inspect weight concentration, effective number of contributors and sensitivity to individual constituents; apply predeclared caps/regularization where justified; never impose equal contribution as a universal truth.  
**Выход:** concentration and robustness report.  
**Проверка:** concentration is disclosed.  
**Отказ:** one source dominates without sufficient validation — DEGENERATE_COMBINATION.

### AL328.21 — Динамические веса и режимная обусловленность
**Вход:** time-indexed performance, regime labels and scope.  
**Действия:** test whether time-varying/context-conditioned weights add value under rolling-origin evaluation; bound adaptation rate; retain stable fallback; detect regime sample sparsity.  
**Выход:** dynamic weight policy candidate.  
**Проверка:** weight changes use only past-available evidence.  
**Отказ:** insufficient regime history — use static fallback or abstain.

### AL328.22 — Проверка stacking без leakage
**Вход:** base forecasts and stacking meta-features.  
**Действия:** create out-of-fold/rolling-origin base predictions for meta-learner; ensure each meta-training row was produced without access to its outcome; keep final test untouched.  
**Выход:** leakage-audited stacking candidate.  
**Проверка:** no in-sample base prediction leakage.  
**Отказ:** provenance unavailable — stacking prohibited.

### AL328.23 — Обнаружение forecast disagreement
**Вход:** aligned constituent forecasts.  
**Действия:** quantify point spread, sign conflicts, distribution distances, interval overlap, mode disagreement and tail disagreement; distinguish expected diversity from incompatible assumptions.  
**Выход:** ForecastDisagreementReport.  
**Проверка:** disagreement retained after aggregation.  
**Отказ:** no common target — compatibility failure, not disagreement.

### AL328.24 — Анализ common-mode failure
**Вход:** dependence graph, residual patterns, common assumptions.  
**Действия:** identify shared upstream data errors, common omitted variables, same model family bias, stale sources and correlated failure modes; construct stress cases where all constituents fail together.  
**Выход:** common-mode risk report.  
**Проверка:** ensemble size not treated as robustness guarantee.  
**Отказ:** common-mode exposure unknown — constrain claims.

### AL328.25 — Построение reconciliation contract
**Вход:** linked target forecasts and domain constraints.  
**Действия:** define aggregation matrix or explicit constraint system; identify hierarchy/grouping, cross-temporal and linear dependencies; set units, tolerance and hard/soft semantics; confirm constraints are valid in the target scope.  
**Выход:** ForecastReconciliationContract.  
**Проверка:** every constraint has owner and provenance.  
**Отказ:** uncertain constraint — do not impose as hard equality.

### AL328.26 — Point forecast reconciliation
**Вход:** base point forecasts and linear constraints.  
**Действия:** compute a declared constrained projection/reconciliation method; retain original base forecasts and adjustment vector; evaluate reconciliation error and forecast accuracy separately.  
**Выход:** coherent point forecast set.  
**Проверка:** constraints satisfied within declared tolerance.  
**Отказ:** infeasible constraints — INFEASIBLE_RECONCILIATION.

### AL328.27 — Probabilistic reconciliation
**Вход:** joint or sample-based probabilistic forecasts and constraints.  
**Действия:** reconcile joint samples/distributions while preserving dependence where method permits; do not reconstruct a joint distribution from marginals without dependence assumptions; report marginal and joint coherence.  
**Выход:** coherent probabilistic forecast candidate.  
**Проверка:** every sample/realization satisfies hard constraints where required.  
**Отказ:** only marginals available and dependence unidentified — no joint coherence claim.

### AL328.28 — Проверка nonlinear and inequality constraints
**Вход:** nonlinear constraints, physical bounds and feasible sets.  
**Действия:** distinguish exact algebraic constraints, approximate empirical relations and physical feasibility constraints; use suitable solver only with declared objective and tolerance; record projection distortion.  
**Выход:** constrained forecast artifact or infeasibility report.  
**Проверка:** numerical feasibility is distinct from physical validity.  
**Отказ:** unsupported solver/model — UNSOLVED_CONSTRAINT.

### AL328.29 — Проверка reconciliation distortion
**Вход:** base and reconciled forecasts.  
**Действия:** quantify changes in means, quantiles, variance, dependence, tail probabilities and subgroup behavior; inspect whether reconciliation worsens important targets or breaks calibration.  
**Выход:** reconciliation distortion report.  
**Проверка:** coherence gain and accuracy loss both reported.  
**Отказ:** critical distortion — reject candidate or limit scope.

### AL328.30 — Rolling-origin evaluation
**Вход:** frozen combination protocol and chronological data.  
**Действия:** evaluate across multiple forecast origins; respect temporal order, overlapping-horizon dependence, grouped entities and revisions; preserve forecast vintages and outcomes.  
**Выход:** rolling-origin evaluation record.  
**Проверка:** no random split that leaks future information into past forecast origins.  
**Отказ:** split provenance incomplete — evaluation invalid.

### AL328.31 — Proper-score and calibration assessment
**Вход:** locked combined forecasts and outcomes.  
**Действия:** choose suitable scores by forecast type (e.g. Brier/log score, CRPS, interval score, energy/variogram score where appropriate); report calibration, sharpness, discrimination and tail performance separately; use AL-247/AL-250-compatible protocols without claiming their ownership.  
**Выход:** combination quality report.  
**Проверка:** score is proper for the forecast representation and target; limitations of multivariate score disclosed.  
**Отказ:** score-target mismatch — no quality claim.

### AL328.32 — Проверка incremental value and skill
**Вход:** constituent, baseline and combined evaluation scores.  
**Действия:** paired comparison on identical outcomes; report distribution of per-origin differences, uncertainty and domain/horizon slices; compare with strongest constituent, not only weakest or average.  
**Выход:** incremental value report.  
**Проверка:** improvement claim is supported on locked evidence.  
**Отказ:** no reliable gain — keep combination experimental.

### AL328.33 — Scope, degradation and abstention
**Вход:** compatibility, dependence, evaluation and applicability reports.  
**Действия:** define validated target/horizon/regime/domain/scale; detect new regimes, missing constituents, stale weights and dependence shifts; choose fallback, request new forecasts or abstain.  
**Выход:** bounded integration scope and status.  
**Проверка:** scope cannot exceed the intersection of valid constituent scopes and tested combination scope.  
**Отказ:** out-of-scope — NO_COMBINED_FORECAST.

### AL328.34 — Immutable artifact, owner feedback and governance handoff
**Вход:** final candidate, constituents, reports and reviewer decisions.  
**Действия:** register combined forecast before outcome; store method, weights, constraints, uncertainty, source lineage and digest; hand off to AL-247 for prediction lifecycle and outcome comparison; route transfer-specific estimator evidence to AL-250; send source-model diagnostics to owners; do not change canonical models or memory directly.  
**Выход:** ForecastIntegrationArtifact and typed handoff receipts.  
**Проверка:** complete reproducibility manifest and reversible proposal.  
**Отказ:** incomplete lineage or review — STAGED/BLOCKED, never ACTIVE.

## 8. Жизненный цикл и статусы

RECEIVED → CONTRACT_VALIDATION → CONSTITUENT_COLLECTION → COMPATIBILITY_AUDIT → DEPENDENCE_AND_DIVERSITY_ANALYSIS → BASELINE_COMPARISON → METHOD_SELECTION → COMBINATION → OPTIONAL_RECONCILIATION → LOCKED_EVALUATION → SCOPE_ASSESSMENT → HUMAN/OWNER_REVIEW → REGISTERED_FORECAST → OUTCOME_MATCHING → REVISION_PROPOSAL.

Статусы:
- RECEIVED;
- NEEDS_SPECIFICATION;
- INCOMPATIBLE_TARGET;
- HORIZON_MISMATCH;
- CUTOFF_CONTAMINATED;
- LINEAGE_UNKNOWN;
- ELIGIBLE_FOR_COMBINATION;
- INSUFFICIENT_HISTORY;
- CANDIDATE_COMBINATION;
- EXPERIMENTAL_COMBINATION;
- COHERENT_WITHIN_TOLERANCE;
- INCOHERENT;
- INFEASIBLE_RECONCILIATION;
- UNCALIBRATED;
- VALIDATED_FOR_SCOPE;
- DEGRADED;
- OUT_OF_SCOPE;
- ABSTAIN;
- BLOCKED_FOR_REVIEW;
- REJECTED;
- SUPERSEDED.

COHERENT_WITHIN_TOLERANCE говорит только о соблюдении ограничений, а не о точности прогноза. VALIDATED_FOR_SCOPE ограничен target/horizon/domain/regime и evaluation protocol.

## 9. Инварианты INV328-01–INV328-40

- **INV328-01:** combination не создаёт и не переписывает constituent forecasts.
- **INV328-02:** каждый participant forecast зарегистрирован до outcome.
- **INV328-03:** target identity проверяется семантически.
- **INV328-04:** estimand/population identity обязательны.
- **INV328-05:** origin and horizon alignment явны.
- **INV328-06:** common evidence cutoff обязателен.
- **INV328-07:** единицы и transformations совместимы.
- **INV328-08:** forecast representation typed.
- **INV328-09:** lineage and model version preserved.
- **INV328-10:** shared data/dependencies are not counted as independent evidence.
- **INV328-11:** correlation estimates use valid out-of-sample aligned errors.
- **INV328-12:** unknown dependence remains UNKNOWN.
- **INV328-13:** model count does not imply diversity.
- **INV328-14:** ensemble is not presumed better than constituents.
- **INV328-15:** simplest valid baseline is evaluated first.
- **INV328-16:** combination method and weights are versioned.
- **INV328-17:** estimated weights never use final holdout outcomes.
- **INV328-18:** weight uncertainty and concentration are reported.
- **INV328-19:** dynamic weights use only past-available information.
- **INV328-20:** stacking uses out-of-fold/rolling-origin base predictions.
- **INV328-21:** point and probabilistic forecasts are not mixed implicitly.
- **INV328-22:** interval endpoints are not blindly averaged.
- **INV328-23:** quantile monotonicity is checked.
- **INV328-24:** distribution pooling preserves valid probability semantics.
- **INV328-25:** multimodality and tail disagreement are not silently erased.
- **INV328-26:** constituent disagreement remains inspectable.
- **INV328-27:** common-mode failure is explicitly assessed.
- **INV328-28:** combination and reconciliation are separate operations.
- **INV328-29:** every hard constraint has provenance and owner.
- **INV328-30:** point coherence does not imply probabilistic joint coherence.
- **INV328-31:** marginal distributions do not determine a joint distribution without dependence assumptions.
- **INV328-32:** nonlinear constraints require a declared solver/objective/tolerance.
- **INV328-33:** reconciliation distortion is measured.
- **INV328-34:** rolling-origin evaluation respects time and overlapping outcomes.
- **INV328-35:** proper scoring rule is matched to forecast type and target.
- **INV328-36:** aggregate score cannot hide subgroup/horizon failure.
- **INV328-37:** scope is bounded by validated constituents and combination evidence.
- **INV328-38:** abstention is a valid outcome.
- **INV328-39:** canonical World Model/model status changes require existing owner admission.
- **INV328-40:** AL-328 is an internal competency of one unified mind, not a committee of independent agents.

## 10. Метрики и отчётность

### 10.1 Compatibility
- target/estimand mismatch rate;
- origin/horizon alignment success;
- unit transformation audit;
- common-cutoff leakage rate;
- lineage completeness.

### 10.2 Dependence and diversity
- pairwise residual correlation/covariance with uncertainty;
- effective sample size for dependence estimation;
- shared-source overlap;
- effective number of contributors;
- weight concentration and weight stability;
- common-mode stress performance.

### 10.3 Forecast quality
- point: MAE/RMSE/MASE or domain-appropriate loss;
- event probabilities: Brier/log score and calibration;
- distributions: CRPS/log score when valid;
- intervals: coverage, width and interval score;
- multivariate: energy/variogram or other justified proper scores;
- tail and rare-event diagnostics;
- incremental paired skill vs strongest constituent and naive baselines.

### 10.4 Reconciliation
- hard-constraint residual;
- soft-constraint penalty;
- adjustment magnitude;
- marginal calibration change;
- joint coherence rate;
- feasibility and solver status.

### 10.5 Governance and resource
- abstention rate and selective risk;
- CPU/RAM/time/storage;
- provenance completeness;
- replay determinism;
- revision reversibility;
- domain/horizon/regime degradation.

No universal metric threshold or weight is fixed without independent domain calibration. A single scalar score must never hide critical failures.

## 11. Проектные сценарии EXP-239

Полный набор из 72 сценариев находится в EXP-239. Все сценарии NOT_STARTED. Валидация должна отдельно охватывать совместимость контрактов, leakage, зависимость ошибок, pooling, multimodality, constraints, rolling-origin evaluation, incremental value and governance.

## 12. Уровни зрелости

- **L1:** спецификация и сценарии проверки.
- **L2:** детерминированные fixtures для point/interval/quantile/distribution forecasts; compatibility audit; equal-weight baseline; constrained point reconciliation.
- **L3:** dependence-aware combination, leakage-audited stacking, probabilistic reconciliation, rolling-origin evaluation and independent replication.
- **L4:** multi-domain validation, stress testing, calibrated scope and independently reproduced incremental value.
- **L5:** governed production use with monitoring, safe abstention, owner approval and rollback.

Документ L1 не означает, что ensemble integration уже реализована.

## 13. Правило внедрения

1. Инвентаризировать existing ForecastRecord/PredictionRecord, model registries, world-model storage, score reports and SQL schemas; не создавать параллельные таблицы/реестры без аудита.
2. Сначала реализовать read-only ingestion and compatibility validation.
3. Следом — equal-weight/simple baseline and constituent comparison.
4. Только после этого вводить covariance-aware weights, stacking and dynamic policies.
5. Reconciliation реализовать отдельно от combination; hard constraints должны иметь владельца и доказанное происхождение.
6. Probabilistic reconciliation начинать только при наличии совместных samples/distributions или явно обоснованной зависимости.
7. Финальный holdout остаётся locked до выбора метода/весов.
8. Сохранять constituent outputs, ошибки, исключения, negative results and full provenance.
9. Все обновления исходных моделей проводить через их владельцев; AL-328 не пишет напрямую в canonical memory.
10. GitHub Actions/CI не запускать без отдельного прямого разрешения владельца.
11. ITHINK_NO_SIMPLIFICATION = TRUE: ни одна затронутая процедура, ветвь, ошибка или ограничение не сокращается при реализации.
