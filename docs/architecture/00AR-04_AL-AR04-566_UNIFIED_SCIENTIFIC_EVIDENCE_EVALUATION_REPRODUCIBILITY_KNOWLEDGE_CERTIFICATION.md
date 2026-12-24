# AL-AR04-566 — Unified Scientific Evidence Evaluation, Replication, Reproducibility and Knowledge Certification

**Статус:** L1 — архитектурная спецификация. **Зависимость:** AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Правило:** сокращать и упрощать запрещено.

## 1. Назначение

AL-566 определяет, как единый цифровой мозг оценивает свидетельства после их получения, проверяет независимость источников, исследует воспроизводимость и репликацию, синтезирует результаты, анализирует противоречия и формирует ограниченные по области действия заключения о степени подтверждения утверждений.

Объект оценки — не публикация сама по себе, а связь между конкретным утверждением, результатом/исходом, оцениваемой величиной, популяцией, контекстом, временным горизонтом и совокупностью доступных свидетельств. Надёжность одного исследования и уверенность в совокупном выводе — разные уровни.

Воспроизводимость вычисления, эмпирическая репликация, независимое подтверждение, устойчивость вывода, переносимость на другую популяцию и сертификация знания — отдельные свойства. Они не взаимозаменяемы. Национальные академии наук отдельно подчёркивают, что воспроизводимость и репликация важны, но не исчерпывают пути научного подтверждения; несколько независимых линий исследования могут укреплять вывод, а для уникальных событий прямое повторение иногда невозможно. [Research 154, refs 1–4]

## 2. Принципы

1. **Claim-first:** оценка всегда привязана к конкретному утверждению и его точной области действия.
2. **Evidence-body first:** степень подтверждения выводится из совокупности независимых линий свидетельств, а не количества публикаций.
3. **Provenance before authority:** источник сначала идентифицируется и связывается с первичными данными; репутация не заменяет проверку метода.
4. **Independence is explicit:** повторное цитирование, повторный анализ тех же данных и независимая репликация различаются.
5. **Bias is domain-specific:** смещения оцениваются по механизмам и доменам, релевантным конкретному дизайну.
6. **Uncertainty is decomposed:** sampling, measurement, computational, model, prior, selection, missingness and transport uncertainty остаются различимыми.
7. **Statistical significance is not certification:** p-value, пересечение нуля и порог статистической значимости не являются самостоятельным доказательством истинности или ложности.
8. **Null is not zero:** отсутствие статистической значимости не доказывает отсутствия эффекта; вывод об эквивалентности требует заранее заданных границ.
9. **Replication is graded:** близость оценок рассматривается вместе с неопределённостью, мощностью, сходством методов и независимостью.
10. **Reproducibility is not replication:** повторный анализ тех же данных и новое эмпирическое исследование хранятся раздельно.
11. **Triangulation preserves differences:** разные методы могут дополнять друг друга, но их предпосылки и ошибки не исчезают при объединении.
12. **Contradiction is data:** противоречащие результаты сохраняются, а не усредняются до искусственного согласия.
13. **Scope cannot silently expand:** подтверждение для одной популяции/условия не распространяется автоматически на другие.
14. **Certainty is claim- and outcome-specific:** оценка относится к конкретному исходу и вопросу; один рейтинг на всю публикацию недопустим.
15. **Frameworks are not universal truth machines:** GRADE и аналогичные схемы — дисциплинированные методы структурирования суждений, а не универсальная шкала для всех наук.
16. **Certificates are conditional:** сертификат фиксирует область, доказательства, дату среза, ограничения и триггеры пересмотра.
17. **Retractions propagate:** исправления, отзывы и новые данные инициируют анализ зависимых утверждений.
18. **Human accountability:** высокозначимые и доменно-специфические решения требуют квалифицированного независимого review.
19. **No canonical writes:** оценщик готовит доказательную рекомендацию; канонические владельцы отдельно принимают решение.
20. **Abstention is valid:** система обязана иметь право ответить INSUFFICIENT, NOT_ASSESSABLE или UNRESOLVED.

## 3. Модель EvidenceAssessmentCase

Каждый кейс оценки содержит:
- assessment_id, revision_id, parent_revision_id, created_at, assessor_id, method_version;
- claim_id, claim_revision, outcome_id, estimand_id, target_population, context, time_horizon;
- target_scope, decision_use, evidence_cutoff, sufficiency_standard;
- evidence_objects[], source_versions[], primary_secondary_relations[];
- study_designs[], protocols[], preregistration_refs[], deviations[];
- data_origin_graph, dataset_fingerprints, cohort_overlap, author/site/instrument dependencies;
- appraisal_tool, appraisal_version, bias_domains[], assessor_rationale[];
- effect_estimates[], intervals[], likelihoods[], posterior_assumptions[], prediction_intervals[];
- measurement_uncertainty[], model_uncertainty[], sampling_uncertainty[], computational_uncertainty[];
- replication_cases[], reproducibility_cases[], independent_confirmation_cases[];
- synthesis_protocol, search_log, inclusion_exclusion_log, extraction_records;
- heterogeneity_assessment, publication_bias_assessment, sensitivity_analyses[];
- contradiction_records[], transportability_assumptions[], falsification_attempts[];
- certainty_by_outcome[], decision_thresholds[], evidence_gaps[];
- certificate_state, certificate_scope, limitations, review_triggers, expiry_policy;
- reviewer_decisions[], disagreement_records[], owner_handoff, canonical_decision.

Отсутствующее значение представляется UNKNOWN, NOT_REPORTED, NOT_ASSESSED, NOT_APPLICABLE, INACCESSIBLE или CONFLICTING. Эти состояния нельзя взаимозаменять.

## 4. Типы свидетельств и отношения

EvidenceKind: DIRECT_OBSERVATION, MEASUREMENT, CONTROLLED_EXPERIMENT, QUASI_EXPERIMENT, OBSERVATIONAL_STUDY, COMPUTATIONAL_RESULT, REPLICATION, SYSTEMATIC_REVIEW, META_ANALYSIS, MODEL_PREDICTION, SIMULATION, EXPERT_ASSESSMENT, HISTORICAL_RECORD, TECHNICAL_STANDARD, DERIVED_SUMMARY.

EvidenceRelation: SUPPORTS, CHALLENGES, QUALIFIES, CONTEXTUALIZES, DERIVES_FROM, REANALYZES, REPLICATES, REPRODUCES, SHARES_DATA_WITH, SHARES_COHORT_WITH, SUPERSEDES, RETRACTS, CORRECTS, CONTRADICTS, TRANSPORTS_TO.

Наличие SUPPORTS не означает автоматического подтверждения. Сила и область связи определяются appraisal и claim scope. DERIVES_FROM и SHARES_DATA_WITH предотвращают двойной подсчёт зависимых свидетельств.

## 5. Независимость источников

Строится Evidence Independence Graph. Узлы — исследования, датасеты, когорты, лаборатории, исследовательские группы, приборы, аналитические конвейеры, протоколы и публикации. Рёбра описывают общий источник данных, участников, метод, команду, прибор, финансирование, программный код, вторичную публикацию или повторный анализ.

Независимость не является бинарным свойством «да/нет». Система фиксирует измерения/основания зависимости, известные общие причины, частичную независимость и UNKNOWN. Разные публикации одного исследования не создают несколько независимых подтверждений. Несколько методов на одних и тех же объектах могут давать независимые измерительные ошибки, но не обязательно независимую выборку.

## 6. Оценка качества и риска смещения

Оценка начинается с выбора инструмента, подходящего дизайну и вопросу. Проверяются: формирование выборки, конфаундинг, назначение воздействия, отклонения от протокола, ослепление, измерение исхода, пропуски, исключения, выбор аналитической модели, множественные сравнения и выборочное представление результатов.

Каждый домен получает judgment, evidence basis, rationale, reviewer, timestamp и confidence-in-judgment. Итоговое суждение не может скрыть критический риск в одном домене усреднённым баллом. Непроверенный домен остаётся UNKNOWN, а не LOW_RISK.

## 7. Статистическая и измерительная интерпретация

Система рассматривает оценку эффекта, доверительные/credible интервалы, предсказательные интервалы, распределение результатов, размер эффекта, минимально значимый эффект, эквивалентностные границы, мощность, пропуски, множественные проверки, чувствительность к модели и измерительную неопределённость.

P-value не есть вероятность истинности гипотезы. Статистически незначимый результат не доказывает нулевой эффект. Интервал, широкий относительно практического порога, означает низкую точность, даже если его центр близок к нулю. Практическая значимость и статистическая совместимость оцениваются отдельно.

## 8. Репликация и вычислительная воспроизводимость

**Computational reproducibility:** получение согласованных вычислительных результатов при тех же исходных данных, вычислительных шагах, методах, коде и условиях анализа (терминология National Academies 2019). Фиксируются окружение, версии зависимостей, исходный код, данные/хэши, seeds, параметры, аппаратная платформа и численная точность.

**Empirical replicability:** новое исследование, проверяющее исходный результат или вывод. Сопоставляются дизайн, протокол, популяция, приборы, estimand, исходы, распределения и неопределённость. Простое совпадение двух p-value не является критерием репликации. Большие интервалы не превращают слабые исследования в сильное подтверждение.

Прямое повторение уникального события может быть невозможно. Тогда оцениваются независимые линии свидетельств, качество исторических записей, предсказания моделей, измерительная неопределённость, независимые методы и согласованность причинной структуры. Невозможность репликации не означает автоматического опровержения.

## 9. Синтез и метаанализ

Синтез задаёт вопрос, критерии включения, поисковую стратегию, дату поиска, скрининг, извлечение данных, группировку исходов, модель объединения, гетерогенность и политику обновления. Проверяются зависимость оценок, различия популяций, несовместимость estimands, influential studies, publication bias и чувствительность к исключениям.

Пуллинг не применяется автоматически. Если исследования не сопоставимы, допустим вывод «не объединять количественно» с объяснением. Общая оценка не стирает разницу контекстов и не доказывает переносимость на каждую подгруппу.

## 10. Противоречия и устойчивость

Каждое противоречие получает тип: SAMPLING_VARIATION, DESIGN_DIFFERENCE, POPULATION_EFFECT_MODIFICATION, CONTEXT_SHIFT, MEASUREMENT_ARTIFACT, DATA_DEPENDENCE, MODEL_MISSPECIFICATION, ANALYSIS_FLEXIBILITY, SELECTIVE_REPORTING, TEMPORAL_DRIFT или UNRESOLVED.

Sensitivity analysis задаёт изменяемые предпосылки и диапазоны. Система проверяет альтернативные priors, estimators, inclusion rules, measurement models, missing-data assumptions, influential observations, causal structures и target populations. Устойчивость означает сохранение вывода при объявленном наборе альтернатив, а не при всех мыслимых мирах.

## 11. Уровни уверенности и сертификат знания

CertaintyState: VERY_HIGH, HIGH, MODERATE, LOW, VERY_LOW, UNRESOLVED, NOT_ASSESSABLE. Эти уровни не означают математически точные вероятности и не должны выдаваться за универсальные классы для любой дисциплины. Метод оценки и домены обоснования обязательны. Для инженерного, исторического, математического или биологического утверждения схема должна учитывать природу доказательства.

ClaimLifecycle: PROPOSED, SUPPORTED, CORROBORATED, ROBUSTLY_SUPPORTED, CONDITIONALLY_SUPPORTED, CONTESTED, WEAKENED, REFUTED_WITHIN_SCOPE, INSUFFICIENT, NOT_ASSESSABLE, SUPERSEDED, OBSOLETE.

KnowledgeCertificate включает точный текст утверждения, формализацию, scope, outcome, certainty, evidence graph snapshot, included/excluded evidence, bias appraisal, replication/reproducibility results, synthesis, limitations, assumptions, evidence cutoff, reviewers, owner decision, review triggers, revision и status.

Сертификат — не вечная истина и не разрешение на действие. Он может быть ACTIVE, CONDITIONAL, CONTESTED, SUSPENDED, SUPERSEDED или REVOKED. Новое исследование, retraction, correction, смена среды, неудачная репликация или истечение review date могут потребовать пересмотра.

## 12. Алгоритм оценки свидетельств

1. Получить точное утверждение и ревизию от канонического владельца.
2. Зафиксировать область, исход, estimand, популяцию, контекст и intended use.
3. Собрать доступные EvidenceObjects с provenance и версиями.
4. Разделить первичные, вторичные, производные, симулированные и экспертные материалы.
5. Построить граф зависимостей и независимости источников.
6. Проверить соответствие каждого исследования claim scope.
7. Оценить методологию и риск смещения по доменам.
8. Проверить измерения, статистические методы и неопределённость.
9. Оценить computational reproducibility и empirical replicability отдельно.
10. Синтезировать свидетельства, сохранив гетерогенность и зависимости.
11. Найти противоречия, отрицательные результаты и потенциальные фальсификаторы.
12. Выполнить sensitivity и transportability analysis.
13. Определить certainty по каждому исходу и точному утверждению.
14. Сравнить с заранее заданным sufficiency standard.
15. Сформировать сертификат с ограничениями, датой среза и review triggers.
16. Передать на независимую проверку, если того требуют риск, область или политика.
17. Передать evidence package каноническому владельцу.
18. Сохранить owner decision; не записывать knowledge status самостоятельно.

## 13. Сорок процедур AL566.01–AL566.40

### AL566.01 — Evidence object normalization

Represent every observation, measurement, dataset, publication, analysis, expert report, replication and derived claim as a typed evidence object with immutable identity and revision lineage.

### AL566.02 — Source identity and provenance validation

Resolve source identity, authorship, institution, publication state, version, timestamps, access path, licensing and provenance without treating prestige as validity.

### AL566.03 — Claim-to-evidence linkage

Link each evidence object to exact claim, outcome, estimand, population, context, time horizon and scope it can support or challenge.

### AL566.04 — Evidence role classification

Classify evidence as direct observation, measurement, experiment, replication, synthesis, model output, simulation, expert interpretation or contextual record.

### AL566.05 — Primary and secondary source distinction

Distinguish original evidence from reviews, summaries, citations and derivative reports; prevent repeated citation of one dataset from appearing as independent corroboration.

### AL566.06 — Study design and method appraisal

Assess design suitability, execution fidelity, sampling, controls, randomization, blinding, measurement and analysis relative to the specific claim.

### AL566.07 — Risk-of-bias domain assessment

Evaluate confounding, selection, classification, deviations, missing data, outcome measurement, selective reporting and other domain-specific bias mechanisms.

### AL566.08 — Evidence independence graph

Build a provenance graph linking shared cohorts, datasets, authorship, instruments, laboratories, funding, analytic pipelines and copied sources.

### AL566.09 — Measurement uncertainty evaluation

Propagate calibration, resolution, repeatability, operator, environmental, sampling and model uncertainties into the result interpretation.

### AL566.10 — Statistical result interpretation

Interpret estimates, intervals, likelihoods, posterior distributions, prediction intervals, power and decision thresholds without reducing evidence to p-value significance.

### AL566.11 — Effect magnitude and practical relevance

Separate statistical compatibility, magnitude, precision, practical importance, clinical/engineering relevance and decision-specific thresholds.

### AL566.12 — Replication similarity assessment

Compare methods, populations, instruments, protocols, estimands, outcomes, distributions and uncertainty between original and replication studies.

### AL566.13 — Computational reproducibility verification

Specify environment, dependencies, source revision, input data, seeds, configuration, numerical precision and executable provenance needed to reproduce analysis.

### AL566.14 — Independent replication assessment

Assess whether a result was tested by genuinely independent teams, data, sites, instruments or methods; record residual dependencies.

### AL566.15 — Cross-method triangulation

Combine distinct measurement methods, study designs, mechanisms and data streams while preserving their different assumptions and failure modes.

### AL566.16 — Systematic review and evidence synthesis

Define question, eligibility, search, screening, extraction, study grouping, synthesis model, heterogeneity and update policy for a body of evidence.

### AL566.17 — Meta-analysis assumptions audit

Check comparability, dependence, heterogeneity, model choice, small-study effects, influential studies and sensitivity of pooled estimates.

### AL566.18 — Publication and reporting bias assessment

Investigate missing studies, selective outcomes, time-lag, language, sponsorship, analytic flexibility and availability of negative results.

### AL566.19 — Contradiction and inconsistency analysis

Classify disagreement as sampling variation, methodological difference, population/context effect, measurement artifact, model conflict or unresolved contradiction.

### AL566.20 — External validity and transportability assessment

Evaluate whether population, context, mechanisms, treatment versions, instruments and environmental conditions justify applying a result elsewhere.

### AL566.21 — Evidence certainty calibration

Assign outcome- and claim-specific certainty judgments with explicit domains, rationale, downgrade/upgrade considerations and method limits.

### AL566.22 — Robustness and sensitivity analysis

Recompute conclusions under plausible alternative assumptions, exclusions, priors, models, measurements and influential-data scenarios.

### AL566.23 — Evidence threshold and sufficiency determination

Compare the evidence body against a claim-specific sufficiency standard and decision threshold; allow unresolved or insufficient outcomes.

### AL566.24 — Falsification and disconfirmation review

Search for observations and tests that could weaken the claim; preserve failed predictions and adverse evidence rather than explaining them away.

### AL566.25 — Scientific claim certification

Issue a scoped, versioned certification record describing support level, evidence basis, assumptions, limitations, confidence and expiration/review triggers.

### AL566.26 — Knowledge status and lifecycle assignment

Assign states such as proposed, supported, corroborated, robustly_supported, contested, weakened, refuted_within_scope, insufficient and obsolete.

### AL566.27 — Evidence drift and re-evaluation triggers

Detect new data, revised methods, retractions, corrections, changed standards, population shifts and failed replications that require reassessment.

### AL566.28 — Expert review and adjudication workflow

Route high-impact, conflicting, uncertain or domain-specific assessments to qualified human reviewers with transparent rationale and disagreement records.

### AL566.29 — Canonical knowledge handoff

Prepare evidence-backed updates for AL-562, AL-564, AL-550 and canonical owners without direct mutation or automatic promotion.

### AL566.30 — Audit, explanation and certificate revocation

Generate a reconstructable decision trace and support correction, supersession, suspension or revocation of a certificate when evidence changes.

### AL566.31 — Source correction and retraction propagation

Monitor correction, retraction, expression-of-concern and version notices; resolve affected evidence objects and initiate dependent-claim reassessment without erasing prior assessments.

### AL566.32 — Evidence search completeness audit

Assess search coverage, databases, date bounds, languages, grey literature, unpublished results, citation chaining and reproducible search logs.

### AL566.33 — Evidence extraction and adjudication

Extract outcomes, estimands, populations, methods and effect estimates with dual-review or adjudication rules; preserve disagreements and extraction provenance.

### AL566.34 — Domain-specific appraisal framework registry

Select and version appraisal frameworks appropriate to randomized, observational, diagnostic, qualitative, systematic-review, computational and engineering evidence.

### AL566.35 — Qualitative and mechanistic evidence assessment

Evaluate traceability, sampling, triangulation, negative cases, analytic reflexivity, mechanism plausibility and explanatory adequacy without forcing inappropriate numeric scoring.

### AL566.36 — Diagnostic and measurement validation assessment

Evaluate reference standards, sensitivity, specificity, calibration, repeatability, reproducibility, agreement and operating characteristics for measurement claims.

### AL566.37 — Evidence freshness and temporal validity

Determine whether evidence remains current under changes in technology, environment, population, standards, instruments and underlying processes.

### AL566.38 — Certificate scope negotiation and communication

Generate human-readable statements that expose what is supported, what is not, for whom, under which conditions and with what uncertainty.

### AL566.39 — Independent assessor agreement analysis

Measure agreement between assessors, distinguish disagreement in evidence extraction from disagreement in value judgments, and preserve adjudication rationale.

### AL566.40 — Assessment method validation and calibration

Validate the evaluator's own extraction, bias judgments, certainty calibration and certificate decisions against independent reviewed cases.

## 14. Выходные артефакты

EvidenceAssessmentPackage, EvidenceIndependenceGraph, RiskOfBiasReport, MeasurementUncertaintyReport, ReproducibilityRecord, ReplicationAssessment, SynthesisReport, ContradictionRegister, RobustnessReport, TransportabilityAssessment, CertaintyProfile, KnowledgeCertificate, ReviewerDissentRecord, CanonicalOwnerHandoff.

Каждый артефакт версионируется и содержит provenance, scope, method version, author/assessor, timestamps, limitations и status.

## 15. Критерии завершённости

AL-566 считается спецификационно полным, когда система умеет различать источник и свидетельство, независимые и зависимые исследования, воспроизводимость и репликацию, точность и смещение, статистическую и практическую значимость, отсутствие эффекта и недостаток мощности, синтез и простое суммирование, противоречие и контекстную неоднородность, условное подтверждение и абсолютную истину. Система обязана сохранять неопределённость и иметь право воздержаться от вывода.

## 16. Граница реализации

L1 documentary specification only. Документы не заявляют работающий движок оценки, автоматический GRADE, meta-analysis engine, проверку репликации, исполнение внешнего кода, SQL migrations или проведённые аудиты. Сценарии остаются NOT_STARTED до реализации и фактического исполнения. Никаких CI workflows не добавлять.


## AL-152 interface — formal/empirical law claim status separation

AL-566 remains the canonical owner of evidence appraisal, source/study independence, replication, synthesis and scientific knowledge certification. AL-152 consumes exact AL-566 assessment receipts and checks their correspondence to the exact law claim, scope, model, observable mapping and preregistered analysis. Repeated analyses of one dataset cannot be treated as independent replication. AL-152 does not issue evidence certificates or collapse formal proof and empirical support into one score.
