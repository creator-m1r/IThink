# AL-AR04-213 — Перенос причинных эффектов между популяциями и средами, selection diagrams и объединение источников данных

**Идентификатор:** AL-AR04-213  
**Раздел:** 00AR-04 — алгоритмы обработки информации и причинного мышления  
**Версия:** 1.0  
**Статус зрелости:** L1 — архитектурная спецификация. Реализация, benchmark IThink и независимая эмпирическая валидация не заявляются.  
**Правило полноты:** ITHINK_NO_SIMPLIFICATION = TRUE. Запрещено сокращать определения, предпосылки, контрпримеры, тестовые сценарии, ограничения, источники и трассировку ради компактности.

---

## 1. Назначение

AL-213 определяет алгоритмический контур, который оценивает, можно ли перенести причинный эффект, установленный в одной популяции, организации, среде, временном периоде или предметном домене, на другую целевую популяцию/среду, и если можно — каким образом, с какими данными, предпосылками, поправками, неопределённостью и границами применимости.

Центральная проблема: причинный эффект, идентифицированный в источнике, не становится автоматически истинным для целевой среды. Популяции могут различаться по распределению модификаторов эффекта, структуре причинных механизмов, способу назначения воздействия, измерительным процедурам, доступу к ресурсам, внешним условиям и правилам отбора наблюдений. Даже если отдельные механизмы сохраняются, средний эффект может измениться из-за другого состава популяции.

AL-213 должен ответить:

1. Как точно определить source population, target population и исследуемый причинный estimand?
2. Какие различия между популяциями являются только различиями распределений, а какие указывают на изменение причинных механизмов?
3. Какие переменные модифицируют причинный эффект и какие из них распределены по-разному в source и target?
4. Можно ли представить различия через selection diagram и получить transport formula?
5. Какие данные доступны в источнике и целевой популяции: индивидуальные, агрегированные, частичные, только внешние распределения или вообще отсутствуют?
6. Достаточны ли overlap/positivity, условная обменимость по selection, корректность исходного причинного эффекта и сопоставимость измерений?
7. Когда применимы standardization, inverse odds of sampling weights, inverse probability weighting, outcome modeling, doubly robust estimators, data fusion или иные формализмы?
8. Как меняется результат при переносе условного и маргинального эффекта, на разных шкалах эффекта и при non-collapsibility?
9. Когда корректный ответ — NOT_TRANSPORTABLE_UNDER_ASSUMPTIONS, PARTIALLY_IDENTIFIED, INSUFFICIENT_TARGET_DATA или UNRESOLVED?
10. Какие дополнительные данные или различающий дизайн нужны, чтобы снять неопределённость?
11. Как предотвратить перенос результата за пределы исходного estimand, вмешательства, популяции и контракта измерения?
12. Как хранить отрицательные результаты, чувствительность к предпосылкам и доказательства того, что эффект не переносится?

AL-213 — модуль причинной внешней валидности и переноса эффекта. Он не должен путать перенос причинного эффекта с переносом корреляции, предсказательной модели, понятия, алгоритма или физического закона.

## 2. Границы ответственности и отличие от существующих документов

Аудит архитектуры обнаружил близкие, но не тождественные задачи:

- **AL-165 — причинная модульность и инвариантность механизмов:** исследует, сохраняются ли локальные причинные механизмы в разных средах. AL-213 использует этот результат как свидетельство, но дополнительно отвечает на вопрос, как перенести конкретный причинный estimand при изменении состава популяции, отбора и доступности данных.
- **AL-201 — межмировые инварианты и перенос закономерностей:** исследует инвариантность и симметрии моделей в семействе миров. AL-213 не ищет общий закон, а оценивает идентифицируемость конкретного причинного эффекта в заданной target population.
- **AL-163 — структурная аналогия и междоменный перенос:** проверяет соответствие структур и границы аналогии. AL-213 не переносит алгоритм или структуру по аналогии; он использует формальную причинную диаграмму, target estimand и статистические/каузальные предпосылки.
- **AL-122 — скрытые причины, измерительные артефакты и selection bias:** диагностирует источники смещения. AL-213 моделирует именно различия между источником и целевой популяцией, включая selection nodes, и решает, можно ли восстановить целевой причинный эффект.
- **AL-053 / AL-070 — доказательства и причинная идентификация:** обеспечивают общий контроль качества. AL-213 не отменяет их требования к внутренней валидности исходного эффекта.
- **AL-200 — выбор экспериментов и калибровка доказательств:** помогает выбирать дополнительные данные и исследования. AL-213 формирует конкретные пробелы, estimands и различающие данные для AL-200.
- **AL-135 — многоуровневая причинная динамика:** предоставляет причинные модели механизмов и взаимодействий. AL-213 может работать с динамическими причинными эффектами только если temporal estimand и временная структура заданы явно; основной базовый контракт AL-213 — перенос эффекта между популяциями/средами.
- **AL-210 — латентные конструкты и валидность измерений:** обеспечивает проверку сопоставимости измерений и измерительной инвариантности.
- **AL-193 — семейства причинных моделей:** принимает конкурирующие selection diagrams и альтернативные causal models.

**Новая ответственность AL-213:** формализовать перенос причинного эффекта из source в target; строить и проверять selection diagrams; выводить transport formula или фиксировать невозможность её получить; объединять источниковые и целевые данные; оценивать overlap, effect modification, измерительную сопоставимость и чувствительность к предпосылкам; выпускать Transportability Dossier.

## 3. Термины и обязательные различения

### 3.1. Source, study и target

- **Source population:** популяция, в которой получено исходное свидетельство или оценка причинного эффекта.
- **Study population:** фактическая выборка/совокупность единиц, включённых в исследование; она может быть лишь подмножеством source population.
- **Target population:** популяция, для которой требуется причинный вывод или оценка эффекта.
- **Target setting:** среда/условия, в которых должен применяться вывод; может включать организационные, технологические, временные, географические и институциональные характеристики.
- **Transport domain:** формально заданное отношение между source и target, включая переменные отбора и предположения о сохраняющихся механизмах.

Source population и study sample не следует автоматически отождествлять. Target population не следует определять задним числом по доступным данным.

### 3.2. Transportability, generalizability и external validity

- **Generalizability:** перенос вывода из выборки на более широкую популяцию, из которой выборка была получена, при соответствующих условиях.
- **Transportability:** перенос причинного вывода из одной популяции/среды в отличающуюся целевую популяцию/среду.
- **External validity:** более широкая категория внешней применимости; включает разные проблемы generalizability и transportability.

Эти термины нельзя использовать как синонимы без указания конкретного source-target отношения и estimand.

### 3.3. Причинный estimand и estimator

**Estimand** — целевая причинная величина, определённая до выбора статистического метода. Он включает популяцию, вмешательство/сравнение, исход, временной горизонт, правила учёта интеркуррентных событий и сводную меру.

**Estimator** — статистическая процедура, используемая для оценки estimand по конечной выборке. Совпадение названий estimand не означает, что два estimator оценивают одинаковую величину.

Для AL-213 обязательно различать:
- source sample average treatment effect (SATE);
- source population average treatment effect (SPATE);
- target population average treatment effect (TATE/PATE);
- conditional average treatment effect;
- effect in a target subgroup;
- effect on additive, multiplicative или иной заранее определённой шкале;
- краткосрочный и долгосрочный эффект.

### 3.4. Selection diagram и selection variable

Selection diagram расширяет причинную диаграмму узлом/узлами S, обозначающими различия между source и target. Рёбра от S к переменным указывают, какие распределения или механизмы могут различаться между популяциями. Отсутствие ребра кодирует предположение о соответствующей инвариантности в выбранной модели, а не наблюдённый универсальный факт.

Selection node не является обычной причинной переменной внутри одной популяции и не должен автоматически интерпретироваться как физический фактор.

### 3.5. S-admissibility и модификаторы эффекта

Условная обменимость по selection (часто выражаемая через S-admissibility) требует, чтобы после учёта подходящих переменных причинный механизм/исходная зависимость, необходимая для переноса, не менялась между source и target. Набор достаточных переменных зависит от причинной диаграммы и estimand.

Не всякая переменная, различающая популяции, является модификатором эффекта. И не всякий модификатор эффекта обязательно измерен. AL-213 не должен автоматически корректировать все доступные ковариаты: включение переменных может увеличить дисперсию, открыть смещённые пути или нарушить интерпретацию.

### 3.6. Positivity и overlap

Для переноса требуется, чтобы целевые сочетания релевантных модификаторов эффекта были представлены в source data или были покрыты обоснованной моделью. Нарушение positivity/overlap означает, что оценка требует экстраполяции за пределы наблюдаемой поддержки; экстраполяция должна быть явно обозначена и не маскироваться как эмпирически поддержанный перенос.

### 3.7. Внутренняя и внешняя валидность

Перенос не исправляет ошибочную внутреннюю причинную идентификацию. Если source effect confounded, неправильно измерен, основан на нарушенном протоколе или неидентифицирован, его нельзя «починить» только reweighting-ом или target covariate adjustment.

## 4. Формальная модель и условия переноса

### 4.1. Два домена

Пусть S=1 обозначает source/study domain, S=0 — target domain. A — вмешательство, Y — исход, X — набор переменных, которые могут различаться между популяциями или модифицировать эффект.

Целевая величина, например:

TATE = E[Y(1) - Y(0) | S=0]

Формула является иллюстрацией для бинарного вмешательства и аддитивной шкалы. Для других типов исходов, воздействий и estimands определение меняется.

### 4.2. Потенциальные исходы

Y(a) обозначает потенциальный исход при вмешательстве A=a. В source и target требуется сопоставимая семантика вмешательства и исхода. Если «одно и то же» воздействие имеет разную интенсивность, реализацию, adherence, сопутствующие действия или измерение, consistency может быть нарушена.

### 4.3. Условия допустимого переноса

Конкретный набор предпосылок зависит от дизайна, но типовая проверка включает:

1. внутреннюю валидность source causal effect;
2. consistency и однозначную семантику intervention;
3. корректную спецификацию target estimand;
4. условную обменимость по selection для достаточного набора переменных;
5. positivity/overlap источника относительно target;
6. сопоставимость определения и измерения исхода;
7. отсутствие недопустимой интерференции между source и target единицами/средами либо явную модель такой интерференции;
8. достаточность target data для выбранной формулы;
9. согласованность effect scale и параметризации;
10. отсутствие неучтённых различий, которые меняют нужные механизмы, или явное моделирование этих различий.

Невозможность проверить предпосылку не означает, что она выполнена. Статус должен быть ASSUMED_UNVERIFIED или UNRESOLVED, а не VERIFIED.

### 4.4. Идентификация против оценки

AL-213 сначала решает, идентифицируется ли target estimand в принципе из заданных source/target данных и предпосылок. Только затем выбирает estimator. Нельзя использовать низкую стандартную ошибку, высокий ESS или хорошую predictive fit как замену доказательству идентифицируемости.

### 4.5. Selection diagrams и transport formula

Selection diagram задаёт различия между доменами. При подходящих графических условиях AL-213 может вывести формулу, которая выражает целевую интервенционную величину через доступные распределения источника и target. Формула должна сохранять явную привязку к графу, набору предпосылок, estimand и данным.

Если вывод невозможен, алгоритм возвращает:
- NOT_TRANSPORTABLE_UNDER_SPECIFIED_GRAPH;
- NOT_IDENTIFIABLE_FROM_AVAILABLE_DATA;
- PARTIALLY_IDENTIFIED;
- NEEDS_ADDITIONAL_TARGET_MEASUREMENT;
- NEEDS_SOURCE_EXPERIMENT;
- UNRESOLVED_ALTERNATIVE_SELECTION_MODELS.

### 4.6. Reweighting и outcome modeling

Для определённых задач применимы:
- standardization / g-computation;
- inverse probability of sampling weighting;
- inverse odds of sampling weights;
- outcome regression;
- doubly robust estimators;
- augmented inverse probability weighting;
- targeted learning или иные методы, если контракт и условия метода выполнены.

Методы не являются взаимозаменяемыми. Веса могут быть нестабильными при слабом overlap; outcome models могут экстраполировать; doubly robust свойства действуют только при соответствующих условиях и не устраняют нарушения идентификации, positivity или measurement validity.

### 4.7. Шкала эффекта и non-collapsibility

Перенос risk difference, risk ratio, odds ratio, hazard ratio и условного/маргинального эффекта требует различной интерпретации. Изменение состава популяции может менять маргинальную меру даже при стабильных условных механизмах. Для non-collapsible measures набор переменных и форма агрегации могут влиять на target estimand; нельзя считать условный и маргинальный эффекты одинаковыми.

## 5. Архитектурный контур

1. **TransportabilityTaskContract Registry** — source, study и target популяции, target setting, intervention, outcome, estimand, горизонт и требования.
2. **Population Definition Registry** — формальные критерии включения/исключения, время, география, среда, единица анализа и версии.
3. **Causal Estimand Builder** — фиксирует target quantity до выбора метода.
4. **Source Evidence Auditor** — проверяет внутреннюю валидность исходного эффекта и его причинный статус через AL-053/070.
5. **Selection Diagram Builder** — строит конкурирующие диаграммы различий source/target с provenance и основаниями каждого selection edge.
6. **Effect Modifier Registry** — описывает кандидаты модификаторов эффекта, измерение, scale-specific status и evidence.
7. **Mechanism Invariance Adapter** — получает результаты AL-165/201, не превращая их в автоматическое доказательство transportability.
8. **Overlap and Positivity Auditor** — проверяет поддержку данных, экстремальные веса и область экстраполяции.
9. **Transport Formula Deriver** — выводит формулу в допустимом графическом/математическом классе.
10. **Data Fusion Adapter** — объединяет source effect data, target covariate data, target outcome data и внешние агрегаты с явным описанием совместимости.
11. **Transport Estimator Registry** — выбирает estimator только после идентификационного аудита.
12. **Sensitivity and Partial Identification Engine** — оценивает чувствительность к непроверяемым предпосылкам и строит границы.
13. **Measurement Comparability Auditor** — проверяет соответствие intervention, outcome, units, instruments, coding and ascertainment.
14. **Transportability Dossier Registry** — сохраняет полный отчёт, формулу, estimand, данные, допущения, альтернативы и результаты.
15. **Governed Knowledge Promotion Adapter** — разрешает ограниченное продвижение результата только для конкретного target scope.

## 6. Модели данных

### 6.1. PopulationDefinition
Поля: population_id, inclusion_criteria, exclusion_criteria, unit_of_analysis, geography, time_window, environment, institutional_context, sampling_frame, size_or_distribution_summary, measurement_protocol, data_sources[], version.

### 6.2. TransportabilityTaskContract
Поля: task_id, source_population_id, study_population_id, target_population_id, target_setting_id, intervention_definition, comparator_definition, outcome_definition, followup_horizon, estimand_id, effect_scale, allowed_data_types[], target_decision_context, resource_budget, version.

### 6.3. CausalEstimand
Поля: estimand_id, target_population, treatment_strategy, comparator_strategy, outcome, time_horizon, intercurrent_event_strategy, summary_measure, conditioning_variables[], intervention_consistency_contract, identification_assumptions[], version.

### 6.4. SelectionDiagram
Поля: diagram_id, causal_nodes[], causal_edges[], selection_nodes[], selection_edges[], domain_labels[], invariant_mechanism_claims[], uncertain_edges[], graph_equivalence_class, evidence_ids[], assumptions[], version.

### 6.5. PopulationDifferenceRecord
Поля: difference_id, source_variable, target_variable, difference_type (DISTRIBUTION, MECHANISM, MEASUREMENT, SELECTION, INTERVENTION, OUTCOME_DEFINITION, CONTEXT, UNKNOWN), magnitude_or_interval, method, data_basis, uncertainty, effect_modification_relevance, status.

### 6.6. EffectModifierRecord
Поля: modifier_id, variable_id, effect_scale, effect_modification_evidence, source_distribution, target_distribution, measured_in_source, measured_in_target, measurement_equivalence, overlap_status, provenance[], uncertainty.

### 6.7. TransportFormula
Поля: formula_id, estimand_id, selection_diagram_id, derivation_method, symbolic_expression, source_data_requirements[], target_data_requirements[], assumptions[], proof_trace[], identification_status, validity_scope.

### 6.8. OverlapAssessment
Поля: overlap_id, covariate_set[], source_support, target_support, density_ratio_summary, propensity_range, effective_sample_size, extrapolation_regions[], positivity_violations[], diagnostic_method, sensitivity_to_trimming, status.

### 6.9. TransportEstimatorRecord
Поля: estimator_id, estimator_family, formula_id, nuisance_models[], fitting_protocol, cross_fitting_policy, weight_definition, truncation_policy, variance_method, diagnostics[], assumptions[], software_version, random_seed, reproducibility_record.

### 6.10. TransportEstimate
Поля: estimate_id, estimand_id, point_estimate, interval_estimate, effect_scale, target_population_id, estimator_id, sample_size_source, sample_size_target, effective_sample_size, uncertainty_components[], calibration_status, extrapolation_share, robustness_status.

### 6.11. TransportSensitivityRecord
Поля: sensitivity_id, violated_or_unverified_assumption, sensitivity_parameter, parameter_range, bias_function, partial_identification_bounds, tipping_point, scenario_results[], interpretation, limitations.

### 6.12. TransportabilityDossier
Поля: dossier_id, task_id, estimand_id, source_evidence_id, selection_diagram_ids[], selected_formula_id, overlap_assessment_id, estimator_ids[], estimate_ids[], sensitivity_records[], negative_controls[], measurement_audit, alternative_models[], transport_status, scope, limitations[], next_data_request, promotion_status, audit_trail[], version.

## 7. Жизненный цикл переноса

1. TASK_REGISTERED — цель и target scope зафиксированы.
2. POPULATIONS_DEFINED — source, study и target популяции определены независимо.
3. ESTIMAND_LOCKED — target estimand и effect scale зарегистрированы.
4. SOURCE_EFFECT_AUDITED — проверена внутренняя валидность исходного эффекта.
5. DATA_AVAILABILITY_MAPPED — определены доступные source/target данные.
6. POPULATION_DIFFERENCES_REGISTERED — описаны различия между доменами.
7. SELECTION_DIAGRAMS_BUILT — сформированы конкурирующие selection diagrams.
8. EFFECT_MODIFIERS_AUDITED — оценены модификаторы эффекта и измеримость.
9. MEASUREMENT_COMPARABILITY_AUDITED — проверены intervention/outcome semantics.
10. IDENTIFICATION_ANALYZED — определено, идентифицируется ли estimand.
11. TRANSPORT_FORMULA_DERIVED — формула выведена, если возможно.
12. OVERLAP_ASSESSED — проверена positivity и область поддержки.
13. ESTIMATOR_SELECTED — estimator выбран по формуле и данным.
14. TRANSPORT_ESTIMATED — получена оценка.
15. SENSITIVITY_ANALYZED — проведены анализы чувствительности и частичной идентификации.
16. HOLDOUT_OR_EXTERNAL_VALIDATION — проверка на независимых данных/целевой подвыборке, если доступна.
17. REPLICATED — независимое подтверждение, если доступно.
18. APPROVED_FOR_TARGET_SCOPE — результат допускается только для конкретного target scope.
19. PARTIALLY_IDENTIFIED — получены границы или семейство совместимых значений.
20. NOT_TRANSPORTABLE_UNDER_ASSUMPTIONS — перенос не следует из заданной модели.
21. INSUFFICIENT_DATA / NO_OVERLAP / MEASUREMENT_MISMATCH / UNRESOLVED — соответствующие причины отказа.
22. SUSPENDED / QUARANTINED / REFUTED_IN_SCOPE / RETIRED — при нарушении предпосылок, новых данных или потере применимости.

Статус APPROVED_FOR_TARGET_SCOPE не означает универсальную переносимость и не даёт разрешения применять результат к другим популяциям или решениям.

## 8. Библиотека алгоритмов AL-213-A01 — AL-213-A40

### AL-213-A01. Постановка задачи переноса
Создать TransportabilityTaskContract, зафиксировать, какой причинный вывод должен быть перенесён, из какого source в какой target, зачем и для какого решения. Не принимать расплывчатую формулировку «подходит ли исследование всем».

### AL-213-A02. Раздельная регистрация source, study и target
Описать исходную популяцию, фактическую выборку и целевую популяцию отдельными PopulationDefinition. Сохранить критерии включения, временные окна, среду, единицы анализа и источники данных.

### AL-213-A03. Фиксация причинного estimand
Определить intervention, comparator, outcome, горизонт, intercurrent events, target population и effect scale до выбора статистического метода. Изменение estimand создаёт новую версию задачи.

### AL-213-A04. Аудит внутренней валидности source effect
Проверить рандомизацию/дизайн, confounding, selection bias, missingness, adherence, consistency, outcome ascertainment, positivity treatment assignment и корректность анализа. Неподтверждённый source effect нельзя считать готовым к переносу.

### AL-213-A05. Инвентаризация доступных данных
Разделить source individual-level data, source summary estimates, target covariate data, target outcome data, target treatment data, external registries, metadata и экспертные предпосылки. Для каждого элемента указать доступность, качество, лицензию, privacy constraints и provenance.

### AL-213-A06. Построение реестра различий популяций
Выявить различия распределений, механизмов, вмешательств, измерений, среды, времени, отбора и институционального контекста. Не объединять все различия в один domain-shift score.

### AL-213-A07. Генерация конкурирующих selection diagrams
Построить несколько диаграмм, соответствующих конкурирующим обоснованным предположениям о различиях source/target. Каждый selection edge снабдить источником основания или пометкой ASSUMED_UNVERIFIED.

### AL-213-A08. Проверка причинной семантики selection nodes
Убедиться, что selection node обозначает различие доменов/отбор, а не ошибочно трактуется как физическое вмешательство внутри одной популяции. Различать selection into study и transport between populations.

### AL-213-A09. Поиск кандидатов effect modifiers
Собрать переменные, для которых причинный эффект может различаться по значениям. Использовать предметные знания, causal graph, результаты исследований и заранее зарегистрированные гипотезы; не выбирать модификаторы только по статистической значимости после просмотра результатов.

### AL-213-A10. Проверка распределительных различий модификаторов
Сравнить source и target distributions каждого релевантного модификатора. Отдельно указать разницу распределений, различие механизма и uncertainty; отсутствие target microdata не заменять выдуманным распределением.

### AL-213-A11. Проверка S-admissibility
Для заданной selection diagram определить, блокируются ли необходимые пути от selection nodes к target outcome после учёта допустимого набора переменных в соответствующем causal/interventional graph. Сохранить графический proof trace и все предпосылки.

### AL-213-A12. Вывод transport formula
Если идентификационные условия выполнены, вывести формулу для target estimand через доступные source и target distributions. Формула должна быть машинно-проверяемой или иметь полный symbolic derivation trace; не создавать формулу по аналогии без доказательства.

### AL-213-A13. Проверка достаточности target data
Определить, какие переменные нужны из target population и доступны ли они. Если отсутствует ключевой модификатор, оценить возможность bounds или запросить дополнительное измерение.

### AL-213-A14. Проверка positivity и overlap
Оценить support source и target по релевантным covariates, propensity of study participation, density ratios и extrapolation regions. Вернуть NO_OVERLAP или LIMITED_OVERLAP, если целевые сочетания не покрываются.

### AL-213-A15. Диагностика экстремальных весов
Для weighting estimators проверить распределение весов, effective sample size, leverage, influence и чувствительность к truncation. Не скрывать смещение, внесённое trimming или truncation; публиковать результаты до и после допустимых вариантов.

### AL-213-A16. Выбор стандартизации
Применять outcome standardization/g-computation, если target covariate distribution и достаточная outcome model доступны. Проверить model specification, support и extrapolation; отделить модельную экстраполяцию от наблюдаемой поддержки.

### AL-213-A17. Выбор inverse odds of sampling weights
Использовать inverse odds of sampling weighting только при соответствующем sampling/selection design, корректной модели включения и positivity. Проверять калибровку selection model и весовые диагностики.

### AL-213-A18. Выбор doubly robust estimator
Выбирать doubly robust методы при наличии корректных nuisance-model contracts и условий их теоретических свойств. Указать, какие именно модели должны быть корректны и какие нарушения не покрываются robustness claim.

### AL-213-A19. Data fusion нескольких источников
Объединять источниковые данные и target data только после согласования переменных, единиц, кодирования, времени, протокола измерения и estimand. Не соединять записи по сходству названий без доказательства semantic equivalence.

### AL-213-A20. Проверка измерительной сопоставимости
Проверить, означает ли intervention одно и то же действие, а outcome — одну и ту же величину в обеих популяциях. Учитывать смену прибора, шкалы, coding, диагностических критериев, частоты наблюдений и режима сбора данных; при необходимости интегрировать AL-210.

### AL-213-A21. Проверка effect scale и non-collapsibility
Сравнить conditional и marginal estimands, additive и multiplicative scales, collapsible и non-collapsible measures. Не переносить коэффициент условной модели как маргинальный эффект без корректного преобразования.

### AL-213-A22. Проверка изменения treatment versions
Выявить, одинаковы ли intervention versions, дозировка/интенсивность, доступность, соблюдение, сопутствующие процедуры и контекст исполнения. Если treatment consistency не выполняется, уточнить estimand или моделировать версии вмешательства отдельно.

### AL-213-A23. Проверка интерференции между единицами и доменами
Оценить, влияют ли единицы друг на друга, различаются ли network exposure и spillovers, есть ли взаимодействие source/target систем. Не применять SUTVA как неявную универсальную аксиому.

### AL-213-A24. Проверка временного переноса
Если source и target относятся к разным периодам, оценить secular trends, treatment versions, changes in measurement, policy and background mechanisms. Интегрировать AL-166/207 и не смешивать transport across populations с temporal extrapolation.

### AL-213-A25. Сравнение механистических инвариантов
Получить результаты AL-165/201 и проверить, какие механизмы имеют независимые свидетельства устойчивости. Сохранить различие между стабильностью механизма и стабильностью среднего эффекта популяции.

### AL-213-A26. Обнаружение effect modification, скрытой в агрегатах
Проверить, не скрывают ли агрегированные средние противоположные эффекты подгрупп, Simpson's paradox или изменение состава. При отсутствии индивидуальных данных сохранять границы идентификации, а не реконструировать несуществующие микроданные.

### AL-213-A27. Сравнение конкурирующих selection diagrams
Оценить, как target estimand и транспортная формула меняются при альтернативных допустимых selection diagrams. Если вывод чувствителен к неразрешённому выбору диаграммы, результат должен быть CONDITIONAL_ON_DIAGRAM или PARTIALLY_IDENTIFIED.

### AL-213-A28. Анализ непроверяемых предпосылок
Для каждого ключевого предположения указать, можно ли проверить его данными, поддержать предметными основаниями или только принять. Непроверяемые предположения остаются явно помеченными и входят в sensitivity analysis.

### AL-213-A29. Частичная идентификация и границы эффекта
Если точечный target effect не идентифицируется, определить, возможно ли получить корректные upper/lower bounds при слабее заданных предпосылках. Не выдавать midpoint bounds за точечную оценку.

### AL-213-A30. Sensitivity analysis к неизмеренному effect modification
Ввести интерпретируемые параметры для силы неизмеренного модификатора/различия механизма, задать диапазоны и оценить tipping points. Диапазон параметров должен быть обоснован или обозначен как сценарное допущение.

### AL-213-A31. Sensitivity analysis к positivity violations
Проверить, насколько оценка зависит от экстремальных весов, truncation, ограничений support и экстраполяции. Отдельно показывать изменение estimand при ограничении target scope до области overlap.

### AL-213-A32. Negative controls и falsification tests
Использовать отрицательные контрольные исходы/экспозиции или контрольные популяции, когда их causal semantics обоснована. Провал negative control инициирует пересмотр selection diagram и source validity.

### AL-213-A33. Проверка target outcome при частичной доступности
Если target outcomes доступны лишь для подвыборки, описать sampling process и механизм отсутствия данных. Не считать complete-case sample репрезентативным без проверки.

### AL-213-A34. Сравнение estimator families
Сравнить weighting, outcome modeling, standardization и doubly robust методы на одном estimand и одинаковом наборе предпосылок. Различия оценок — диагностический сигнал, а не голосование за «истинный» estimator.

### AL-213-A35. Оценка неопределённости переноса
Разделить sampling uncertainty, source causal uncertainty, target distribution uncertainty, model uncertainty, selection-diagram uncertainty, measurement uncertainty и sensitivity-parameter uncertainty. Не сводить их в один confidence interval без корректного метода.

### AL-213-A36. Выбор дополнительного исследования
Определить, какие target measurements, validation samples, source experiments или subgroup studies наиболее эффективно уменьшают неопределённость. Передать запрос AL-200 с ожидаемой информативностью, стоимостью и этическими/правовыми ограничениями.

### AL-213-A37. Формирование Transportability Dossier
Собрать estimand, populations, source evidence, selection diagrams, transport formula, assumptions, overlap, estimator, estimates, sensitivity, counterevidence, limitations and provenance.

### AL-213-A38. Проверка на независимом target sample
Если доступен независимый target sample, сравнить переносимую оценку с подходящим локальным causal estimate или preregistered validation target. Различие не автоматически опровергает формулу: сначала проверить estimand, uncertainty, selection and measurement contracts.

### AL-213-A39. Управляемое обновление области применимости
Расширять или сужать approved target scope только после нового evidence, revalidation и сохранения предыдущих версий. Не распространять одобрение на новые популяции по близости названия или географии.

### AL-213-A40. Рекурсивное расширение библиотеки переносимости
Использовать подтверждённые кейсы для генерации новых кандидатов transport formula и estimator, но каждую новую задачу проверять с нуля по estimand, causal graph, target data, overlap и assumptions. Успешный перенос в одном домене не доказывает универсальную переносимость.

## 9. Экспериментальная программа и тестовые сценарии

Первый benchmark — синтетические source/target populations с известными механизмами и эффектами. Затем публичные наборы, где права, переменные и sampling design документированы. Реальные прикладные выводы рассматриваются отдельно от синтетической точности.

1. **T01 — identical source and target:** перенос совпадает с исходным target estimand при одинаковом распределении и механизмах.
2. **T02 — covariate shift without effect modification:** изменение распределения прогностической переменной не должно искусственно менять условный эффект.
3. **T03 — measured effect modifier shift:** корректная стандартизация восстанавливает target marginal effect.
4. **T04 — unmeasured effect modifier:** точечный перенос не должен получать статус идентифицированного без дополнительных предпосылок.
5. **T05 — mechanism change:** selection diagram фиксирует изменение outcome mechanism; перенос блокируется или требует новых данных.
6. **T06 — source study selection:** study sample отличается от source population; generalizability и transportability анализируются раздельно.
7. **T07 — target sample only covariates:** оценить допустимый weighting/standardization при наличии target covariate distribution.
8. **T08 — target sample without key modifier:** вернуть INSUFFICIENT_TARGET_DATA или partial identification.
9. **T09 — positivity satisfied:** восстановить target estimand в области общего support.
10. **T10 — partial overlap:** показать ограничение области и чувствительность к trimming.
11. **T11 — no overlap:** не выдавать модельную экстраполяцию за эмпирический перенос.
12. **T12 — extreme sampling weights:** выявить нестабильность, ESS collapse и влияние truncation.
13. **T13 — outcome model misspecification:** сравнить estimator bias и не полагаться на один fit statistic.
14. **T14 — selection model misspecification:** выявить деградацию weighting estimator.
15. **T15 — doubly robust one-model-correct:** проверить свойства в условиях, предусмотренных теорией estimator.
16. **T16 — both nuisance models misspecified:** не заявлять robustness.
17. **T17 — effect scale change:** показать различие risk difference, risk ratio и odds ratio.
18. **T18 — non-collapsible measure:** не отождествлять conditional и marginal estimands.
19. **T19 — treatment version differs:** обнаружить нарушение consistency.
20. **T20 — outcome instrument differs:** measurement comparability audit должен блокировать безусловный перенос.
21. **T21 — coding drift:** обнаружить различие кодирования исхода.
22. **T22 — target selection depends on outcome:** проверить selection bias and identification failure.
23. **T23 — collider introduced by selection:** не корректировать автоматически collider.
24. **T24 — target population partially observed:** учитывать sampling and missingness mechanism.
25. **T25 — aggregate-only target data:** не генерировать фиктивные индивидуальные наблюдения.
26. **T26 — multiple source studies:** объединить только совместимые estimands, designs and measurement contracts.
27. **T27 — randomized source plus observational target:** проверить, какие target data нужны и какие confounding assumptions остаются.
28. **T28 — source observational estimate invalid:** перенос не должен повышать причинный статус исходного результата.
29. **T29 — temporal shift:** отделить временную нестационарность от популяционного transport.
30. **T30 — environmental mechanism shift:** сравнить с AL-165 mechanism invariance evidence.
31. **T31 — alternative selection diagrams:** сохранить несколько допустимых формул/статусов.
32. **T32 — sensitivity tipping point:** корректно найти параметр, при котором target effect меняет знак/порог.
33. **T33 — partial identification:** вернуть границы вместо ложной точечной оценки.
34. **T34 — negative control failure:** понизить статус переноса и запустить аудит.
35. **T35 — external target validation:** оценить перенос на независимом target sample без leakage.
36. **T36 — multiple estimators disagree:** сохранить разногласие и выяснить, отличаются ли estimands/assumptions.
37. **T37 — subgroup effect heterogeneity:** не переносить средний эффект на неподтверждённую подгруппу.
38. **T38 — interference differs:** обнаружить нарушение SUTVA или требование network estimand.
39. **T39 — data provenance and license:** отклонить неразрешённое или непроверяемое слияние данных.
40. **T40 — CPU/RAM budget:** обеспечить детерминированное завершение, честный статус BUDGET_EXHAUSTED и воспроизводимый audit trace.

## 10. Метрики

Метрики не объединяются в один непрозрачный score. Для каждой указываются estimand, population, scale, denominator, uncertainty, sample and scope.

### 10.1. Идентификация и диаграммы
- Selection Diagram Edge Precision / Recall;
- Selection Mechanism Classification Accuracy;
- S-admissibility Decision Accuracy;
- Transport Formula Derivation Correctness;
- Identification Status Accuracy;
- False Transportability Claim Rate;
- Partial Identification Coverage;
- Assumption Trace Completeness.

### 10.2. Оценка эффекта
- Target Estimand Bias;
- Absolute / Relative Transport Error;
- Interval Coverage;
- Calibration of transported estimates;
- Target subgroup error;
- Effect-scale consistency;
- Estimator agreement under shared assumptions;
- Source-to-target degradation.

### 10.3. Overlap и веса
- Common Support Coverage;
- Target Mass Outside Source Support;
- Effective Sample Size;
- Weight Tail Index / Maximum Weight;
- Weight Variance;
- Trimming Sensitivity;
- Extrapolation Share;
- Positivity Violation Detection.

### 10.4. Устойчивость и качество доказательств
- Sensitivity to Selection Diagram;
- Sensitivity to Unmeasured Effect Modification;
- Tipping Point Stability;
- Negative Control Failure Rate;
- Measurement Comparability Accuracy;
- Treatment Consistency Violation Detection;
- Independent Target Validation Error;
- Replication Rate;
- Provenance Completeness.

### 10.5. Вычислительная эффективность
- CPU Time;
- Peak RAM;
- Model Fit Count;
- Data Fusion Cost;
- Bootstrap / Cross-Fit Cost;
- Deterministic Replay Success;
- Budget Exhaustion Rate.

## 11. Архитектурные инварианты и запреты

1. Source effect не переносится автоматически на target.
2. Transportability не равна generalizability; конкретный source-target relation должен быть зафиксирован.
3. Target estimand определяется до выбора estimator.
4. Source population и study sample не отождествляются автоматически.
5. Внутренняя валидность source effect проверяется до переноса.
6. Перенос не исправляет неизмеренное confounding в исходном исследовании.
7. Selection diagram отражает предположения о различиях доменов; она не является наблюдаемой картой реальности.
8. Отсутствие selection edge — предположение об инвариантности, требующее основания.
9. S-admissibility не объявляется выполненной только потому, что модель дала хороший fit.
10. Все ключевые effect modifiers должны быть рассмотрены, включая потенциально неизмеренные.
11. Различие распределений covariates не тождественно различию causal mechanisms.
12. Стабильность локального механизма не гарантирует стабильность маргинального эффекта.
13. Механистическая инвариантность AL-165/201 не заменяет estimand-specific transportability analysis.
14. Positivity/overlap проверяются явно.
15. Экстраполяция за пределы support маркируется отдельно и не выдаётся за наблюдательную поддержку.
16. Extreme weights и ESS collapse нельзя скрывать усреднённой метрикой.
17. Trimming меняет target population/estimand и должен быть описан.
18. Outcome modeling не устраняет автоматически отсутствие overlap.
19. Doubly robust свойства действуют только при определённых условиях и не защищают от всех нарушений.
20. Data fusion требует семантической и измерительной совместимости переменных.
21. Названия одинаковых переменных не доказывают идентичность их операционализаций.
22. Intervention versions должны быть сопоставимы либо моделироваться отдельно.
23. Outcome definition, measurement, coding and ascertainment должны быть сопоставимы.
24. Conditional и marginal effects не отождествляются.
25. Non-collapsibility учитывается при выборе effect scale.
26. Selection into study и transport between populations моделируются раздельно.
27. Target data absence не заполняется фиктивными индивидуальными наблюдениями.
28. Aggregate target statistics не восстанавливают микроданные без дополнительных предпосылок.
29. Unmeasured effect modification ведёт к sensitivity analysis, bounds или unresolved status.
30. Непроверяемые предпосылки маркируются ASSUMED_UNVERIFIED.
31. Alternative selection diagrams и отрицательные результаты сохраняются.
32. Различие estimator outputs не решается голосованием и требует аудита estimand/assumptions.
33. Predictive performance не доказывает causal transportability.
34. Перенос на новый период не равен переносу на новую популяцию; временной drift оценивается отдельно.
35. Interference и spillovers требуют явного estimand и модели.
36. Approval ограничен конкретной популяцией, средой, вмешательством, исходом, горизонтом и effect scale.
37. Любое расширение target scope требует повторной проверки и новой версии dossier.
38. Данные используются только при законном основании, соответствующих лицензиях и privacy safeguards.
39. Непроверенный transported estimate не управляет реальным оборудованием, медицинскими, финансовыми или иными критическими решениями.
40. Все результаты, assumptions, code versions, seeds and provenance должны быть воспроизводимы.
41. Одна Cognitive Identity сохраняется; популяционные модели и source domains не становятся отдельными агентами.
42. Автономный цикл не меняет доверенное ядро, safety policy, полномочия или production runtime.
43. ITHINK_NO_SIMPLIFICATION = TRUE: сохранять полный контекст, ограничения, отрицательные результаты и историю изменения scope.

## 12. CPU-first вычислительная стратегия

### M0 — контракты и схемы
Реализовать PopulationDefinition, TransportabilityTaskContract, CausalEstimand, SelectionDiagram, EffectModifierRecord и TransportabilityDossier. Добавить schema/type validation и provenance.

### M1 — синтетические source/target generators
Генерировать известные causal mechanisms, разные covariate distributions, effect modifiers, selection processes, treatment versions и measurement shifts. Эталонный target estimand рассчитывать из известной генеративной модели.

### M2 — selection diagram и идентификация
Реализовать ограниченный набор графических правил и формул с проверяемыми proof traces. Не пытаться сразу поддерживать произвольный do-calculus.

### M3 — overlap diagnostics
Добавить common support, density ratios, selection propensity, ESS, weight tails и extrapolation maps.

### M4 — baseline estimators
Реализовать standardization, outcome modeling и inverse odds of sampling weights для ограниченных поддерживаемых контрактов.

### M5 — doubly robust estimators
Добавить cross-fitting, nuisance-model validation, variance estimation и тесты сценариев, где корректна одна/обе nuisance models.

### M6 — measurement and intervention compatibility
Добавить проверку treatment versions, outcome coding, scale, units, measurement protocol, missingness and interference.

### M7 — sensitivity and partial identification
Добавить сценарии неизмеренного effect modification, непроверяемых selection assumptions и bounds.

### M8 — data fusion
Добавить совместное использование источниковых и target data с явной схемой согласования и журналом происхождения.

### M9 — external validation and dossier
Добавить независимый target validation, negative controls, репликацию, отчёты и версионирование scope.

### M10 — governed research use
Разрешать только ограниченное аналитическое использование. Результаты для критических решений требуют независимого экспертного review, доменной валидации и соответствующей регуляторной оценки.

## 13. Интеграция в IThink

- **AL-031 / AL-100:** причинные гипотезы, estimands и counterfactual reasoning.
- **AL-053 / AL-070:** source validity, evidence grade, replication and promotion gates.
- **AL-122:** hidden confounding, measurement artifacts, selection bias and missingness.
- **AL-135:** causal mechanism models and multilevel dynamics.
- **AL-155 / AL-166:** temporal causal structure, sampling and time-varying populations.
- **AL-163:** structural analogy; используется только как supporting structural mapping, не как доказательство causal effect transport.
- **AL-165:** mechanism invariance evidence.
- **AL-193:** competing causal and selection diagrams.
- **AL-200:** выбор дополнительных target measurements and validation studies.
- **AL-201:** invariant and validity boundary evidence.
- **AL-210:** measurement validity and construct equivalence.
- **AL-211:** interactions and effect heterogeneity when multiple variables jointly modify effects.
- **AL-212:** cyclic causal models where target effect depends on feedback structure; transport requires compatible dynamic estimands and assumptions.

Передача между модулями выполняется через typed records с estimand, population IDs, causal graph version, evidence, uncertainty, scope and provenance. Нельзя передать одно число эффекта без его target estimand и условий.

## 14. Ограничения и нерешённые вопросы

1. Transportability зависит от непроверяемых или частично проверяемых предпосылок; статистическая диагностика не может подтвердить все причинные предположения.
2. Если ключевой effect modifier не измерен в source или target, точечный перенос может быть неидентифицируем.
3. Отсутствие overlap ограничивает перенос и может потребовать сужения target population.
4. Даже при общих механизмax маргинальный эффект может отличаться из-за различия распределений.
5. Смена intervention version может сделать исходный и целевой estimands несопоставимыми.
6. Measurement non-equivalence способна создать видимую гетерогенность эффекта или скрыть настоящую.
7. В разных популяциях могут отличаться фоновые вмешательства, adherence, доступность, spillovers и treatment pathways.
8. Target data могут быть агрегированными или неполными; идентификация зависит от точного набора доступных распределений.
9. Выбор effect scale влияет на интерпретацию и набор нужных модификаторов.
10. Selection diagrams могут быть неоднозначны; альтернативы должны сохраняться.
11. Reweighting может иметь высокую дисперсию, а outcome modeling — смещение при misspecification.
12. Doubly robust estimator не является универсальной страховкой от плохого дизайна и отсутствия support.
13. Объединение нескольких исследований требует согласования estimands и дизайнов, а не только метааналитического усреднения.
14. Сравнение transported estimate с локальным target estimate может быть затруднено различиями sampling, estimand и uncertainty.
15. AL-213 не устанавливает универсальную переносимость научных законов, навыков или программных алгоритмов; это отдельные задачи AL-165/201/163.
16. Спецификация не доказывает AGI, сознание или универсальное причинное понимание.

## 15. Научные основания и источники

1. **Manke-Reimers, F., Brugger, V., Bärnighausen, T., & Kohler, S. (2025). “When, why and how are estimated effects transported between populations? A scoping review of studies applying transportability methods.” European Journal of Epidemiology 40, 255–273. DOI: 10.1007/s10654-025-01217-w.** Обзор 64 применений/методологических работ показывает разнообразие source/target data, важность выбора effect modifiers и estimator, а также ограниченное число прикладных реализаций. https://doi.org/10.1007/s10654-025-01217-w

2. **Webster-Clark, M., Breskin, A., Duchesneau, E. D., et al. (2025). “Transporting: What Is It and How Do You Do It?” Current Epidemiology Reports 12, article 19. DOI: 10.1007/s40471-025-00374-6.** Открытый обзор с tutorial по target population, assumptions, sufficient adjustment sets и estimator families. https://doi.org/10.1007/s40471-025-00374-6

3. **Pearl, J., & Bareinboim, E. (2014). “External validity: From do-calculus to transportability across populations.” Statistical Science 29(4), 579–595. DOI: 10.1214/14-STS486.** Основная формальная база selection diagrams и transportability formulas; выводы зависят от заданной causal graph и предпосылок. https://doi.org/10.1214/14-STS486

4. **“Transporting results in an observational epidemiology setting: purposes, methods, and applied example.” Frontiers in Epidemiology (2024). DOI: 10.3389/fepid.2024.1335241.** Практическое обсуждение selection diagrams, source/target различий и причинной структуры; подчёркивает, что стандартная DAG без selection information недостаточна для внешней валидности. https://doi.org/10.3389/fepid.2024.1335241

5. **“Causal Inference Methods for Combining Randomized Trials and Observational Studies: A Review.” (2025).** Обзор объединения RCT и observational evidence, различий selection diagrams и причинных предпосылок data fusion. https://pmc.ncbi.nlm.nih.gov/articles/PMC12499922/

6. **“Transportability Analyses in Comparative Effectiveness Research: A Conceptual Framework and Methodological Principles Endorsed by the International Society for Pharmacoepidemiology.” Pharmacoepidemiology and Drug Safety (2026). DOI: 10.1002/pds.70396.** Формализует ключевые предпосылки: внутренняя валидность, conditional exchangeability over selection, positivity of selection и корректность сопоставления единиц/исходов; обсуждает estimand и effect scale. https://doi.org/10.1002/pds.70396

7. **“Generalizing Causal Effects to a Target Population Without Individual-Level Data from the Target Population.” (2026). DOI: 10.1080/00273171.2026.2683348.** Исследует условия generalization/transport при отсутствии индивидуальных target data; подчёркивает роль selection diagrams, inclusion positivity и точного target definition. https://doi.org/10.1080/00273171.2026.2683348

8. **“Scoping review of methodology for aiding generalisability and transportability of clinical prediction models.” (2026).** Обзор методов для clinical prediction models; использовать только как смежный источник, не смешивать prediction-model transport с causal-effect transport. https://doi.org/10.1186/s41512-026-00237-8

## 16. Критерии готовности

### Спецификация L1
- определены source, study и target populations;
- estimand отделён от estimator;
- определены selection diagrams и transport formula;
- описаны overlap, positivity, effect modification, measurement comparability and data fusion;
- заданы 40 процедур, lifecycle, тесты, метрики, инварианты и ограничения;
- научные источники связаны с конкретными предпосылками и границами;
- интеграционные контракты и CPU-first этапы определены.

### Реализация M0–M3
- типы данных валидируются;
- synthetic source-target generators имеют известные causal effects;
- selection diagram proof trace воспроизводим;
- overlap и positivity diagnostics проходят эталонные тесты;
- неизвестные предпосылки не получают статуса VERIFIED.

### Реализация M4–M7
- поддерживаемые estimators возвращают оценки на одном estimand;
- misspecification и positivity violations обнаруживаются;
- sensitivity analysis и partial identification воспроизводимы;
- measurement mismatch блокирует необоснованный перенос.

### Реализация M8–M10
- data fusion сохраняет provenance;
- независимая target validation отделена от разработки;
- Transportability Dossier содержит полный audit trail;
- promotion scope ограничен конкретной задачей и требует независимой проверки.

**Текущий статус:** L1 — архитектурная спецификация. Код, benchmark, реальная оценка причинных эффектов и независимая валидация не заявляются.

## 17. Первый инженерный шаг

Начать с M0–M2 и не начинать с сложных estimator-ов:

1. Реализовать PopulationDefinition, CausalEstimand и SelectionDiagram.
2. Создать синтетический генератор source/target populations с известными эффектами и модификаторами.
3. Реализовать три минимальных случая: одинаковые популяции; измеренный effect modifier с изменённым распределением; неизмеренный effect modifier с неидентифицируемым target effect.
4. Проверить вывод target estimand, positivity, selection assumptions и корректный отказ при недостатке данных.
5. Только после этого добавлять weighting, outcome modeling и doubly robust estimators.

**Главный принцип AL-213:** причинный эффект не путешествует вместе с названием исследования. Перенос требует точно заданного estimand, причинной модели различий source и target, достаточных данных, overlap и явных предпосылок. Если условия не выполнены, честный результат — границы, дополнительный запрос данных или отказ от точечного переноса, а не уверенная экстраполяция.
