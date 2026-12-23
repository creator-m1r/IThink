# AL-AR04-327 — Causal World Model, Mechanism Discovery & Counterfactual Governance

**Идентификатор:** AL-AR04-327  
**Версия:** 1.0  
**Статус:** L1 — архитектурная спецификация и план валидации. Реализация и эмпирические результаты не заявляются.  
**Предшественники:** AL-AR04-326 abstraction governance; AL-AR04-325 associative retrieval; AL-AR04-324 experience replay.  
**Смежные владельцы:** AL-243 — source claims, verification and world-model admission; AL-247 — simulation; AL-248 — experiment design and active experimentation; AL-250 — transfer evaluation; AL-129 — conflict reconciliation; AL-130 — provenance/replay; AL-321/322 — shared cognitive workspace and control/resource scheduling.

## 1. Архитектурная граница

AL-327 задаёт **слой представления, сравнения и проверки причинных моделей**, а не универсальный автоматический доказатель причинности. Он преобразует проверенные/кандидатные знания и наблюдения в формализованные причинные гипотезы, модели механизмов, наборы альтернатив, идентификационные условия и проверяемые контрфактические запросы.

AL-327 не:
1. Извлекает первичные утверждения и сущности из источников (AL-243).
2. Создаёт категории и общие абстракции (AL-179/326).
3. Выполняет аналогическое отображение (AL-180).
4. Владеет физической симуляцией/исполнением моделей (AL-247).
5. Самостоятельно планирует/исполняет физические или организационные эксперименты (AL-248).
6. Владеет общей оценкой переноса (AL-250).
7. Записывает причинные гипотезы как установленные факты в canonical World Model без owner admission.
8. Даёт разрешение на реальное вмешательство в людей, животных, оборудование, производственные процессы или внешние системы.
9. Сводит все причинные вопросы к DAG: обратные связи, динамические системы, циклические зависимости и временные процессы требуют соответствующих формализмов.
10. Делает вывод о причинности только из корреляции, временного предшествования, предсказательной точности или результата одной симуляции.

AL-327 — общая компетенция единого когнитивного runtime с единой Cognitive Identity и World Model. Он не отдельный агент, не самостоятельная память и не новый центр принятия решений.

## 2. Назначение

Система должна:
- Различать наблюдение, ассоциацию, предсказание, причинную гипотезу, идентифицированный эффект и подтверждённый механизм.
- Формализовать причинный вопрос: population/system, treatment/intervention, outcome, contrast, time horizon, context and target estimand.
- Строить несколько конкурирующих причинных графов/моделей, совместимых с доступными данными.
- Явно хранить предположения: causal sufficiency, faithfulness, consistency, positivity/overlap, temporal ordering, measurement validity, intervention semantics и отсутствие/наличие selection bias.
- Выявлять confounders, mediators, colliders, proxies, selection variables, latent variables и measurement processes.
- Различать total, direct, indirect, mediated, moderated и time-varying effects.
- Отделять причинный механизм от статистического предсказателя.
- Определять, идентифицируется ли интересующий эффект из текущих данных и предположений.
- Представлять Markov-equivalent/observationally indistinguishable alternatives без искусственного выбора одного DAG.
- Поддерживать структурные причинные модели (SCM), графические представления, potential outcomes и временные/динамические модели, не объявляя их контрфактические значения автоматически эквивалентными.
- Формировать контрфактические запросы с явным world state, intervention, background conditions, unit/population и uncertainty.
- Сравнивать альтернативы по различающим наблюдениям и допустимым экспериментам.
- Передавать дизайн эксперимента AL-248, исполнение симуляции AL-247 и admission в World Model AL-243.
- Учитывать off-target, partial, stochastic, bundled and failed interventions.
- Сохранять отрицательные результаты, null effects, heterogeneous effects and model failures.
- Работать на CPU/RAM-ограниченных устройствах, используя прозрачные символьные структуры как первичный слой.
- Сохранять полный provenance и воспроизводимость.

## 3. Научные основания и ограничения

### 3.1 Causal discovery и наблюдательная эквивалентность
Huber (2024) описывает causal discovery как задачу выявления причинных связей в системе переменных и рассматривает d-separation, faithfulness, Markov equivalence и критерии идентификации. Наблюдательные данные без дополнительных предпосылок могут оставлять несколько причинных графов совместимыми с распределением.

**Инженерный вывод:** хранить equivalence class / candidate set и идентификационные условия; не выбирать единственную ориентацию ребра без основания.

### 3.2 Идентифицируемость латентных причинных представлений
Morioka & Hyvärinen (ICML 2024) исследуют условия идентифицируемости причинных латентных переменных через группировку наблюдаемых переменных и подчёркивают сложность задачи causal representation learning.

**Инженерный вывод:** латентные переменные должны иметь описание предпосылок, observable mapping, ambiguity set и идентификационный статус. Не объявлять скрытую переменную обнаруженной только потому, что она удобна для объяснения.

### 3.3 Интервенции и off-target эффекты
Choo, Shiragur & Uhler (AISTATS 2024) рассматривают стохастические интервенции, при которых попытка вмешательства может затронуть случайное подмножество переменных. Это важно для реальных систем, где воздействие редко бывает идеально изолированным.

**Инженерный вывод:** intent-to-intervene, actual intervention, compliance, side effects and off-target variables должны фиксироваться раздельно.

### 3.4 Адаптивный дизайн экспериментов
Elahi et al. (ICML 2024) предлагают адаптивный выбор интервенций для causal discovery, учитывающий историю выборок и условие остановки при достижении заданной уверенности.

**Инженерный вывод:** AL-327 передаёт AL-248 различающие вопросы и ожидаемую ценность информации; выбор/исполнение эксперимента остаётся у AL-248 и требует отдельного разрешения.

### 3.5 Контрфактические формализмы не всегда взаимозаменяемы
De Lara (2025) анализирует условия связи между structural causal models и potential-outcome models и показывает, что совместимость с одними наблюдениями не гарантирует совпадения контрфактических результатов двух формализмов.

**Инженерный вывод:** контрфактический результат всегда несёт тип формализма, assumptions и model version; нельзя безусловно смешивать SCM-do и potential outcome values.

### 3.6 Причинная идентификация требует явно заданного вопроса
Методологические обзоры по causal diagrams и causal estimands подчёркивают, что причинный эффект определяется относительно конкретной популяции, воздействия, результата, контраста и временного горизонта. Графические предположения нужны для проверки того, можно ли идентифицировать искомый контраст.

**Инженерный вывод:** вопрос «A вызывает B?» недостаточен для количественного эффекта; требуется causal query contract.

### 3.7 Границы аналогии
Ни одна из перечисленных работ не доказывает, что реализация AL-327 воспроизводит человеческий мозг, обеспечивает сознание или гарантирует истинное причинное знание. Результаты исследований служат основанием для проверяемых инженерных требований, а не для заявлений о биологической эквивалентности.

## 4. Термины и уровни утверждений

- **Observation:** зарегистрированное измерение/событие без причинной интерпретации.
- **Association:** статистическая/структурная зависимость, установленная в заданных данных.
- **Predictive relation:** зависимость, полезная для предсказания при обозначенных условиях.
- **Causal hypothesis:** предполагаемое направленное влияние с формулировкой механизма/модели и assumptions.
- **Identified causal estimand:** причинный контраст, который следует из модели и assumptions при наличии достаточных данных.
- **Mechanism candidate:** набор структурных уравнений/процессов, предлагающий способ генерации наблюдений.
- **Counterfactual query:** вопрос о результате в альтернативном состоянии мира для заданного объекта/популяции и background facts.
- **Intervention intent:** планируемое воздействие.
- **Realized intervention:** фактически выполненное воздействие, включая off-target and compliance.
- **Identifiability:** свойство вопроса/модели/набора предположений, а не субъективная уверенность.
- **Equivalence class:** несколько структур, неразличимых при доступных наблюдениях и предположениях.
- **Causal scope:** условия, population, domain, time and scale, к которым применим вывод.
- **Mechanism invariance:** сохранение механистической структуры при определённых изменениях среды; не универсальная гарантия переноса.
- **Model disagreement:** различие предсказаний/контрфактических выводов конкурирующих моделей.
- **Intervention fidelity:** степень соответствия фактического воздействия задуманному.

## 5. Логические структуры данных

Физическое хранение остаётся в существующем SQL Memory Core и у владельцев World Model. AL-327 задаёт логические контракты, не создавая вторую базу знаний.

### 5.1 CausalQuestion
- question_id, question_version, owner_ref;
- target_population_or_system, target_domain;
- exposure_or_intervention, comparator;
- outcome_variable, outcome_definition;
- estimand_kind, time_horizon, context;
- target_unit_or_population, assumptions_requested;
- decision_context, risk_class.

### 5.2 CausalVariable
- variable_id, semantic_entity_ref, variable_version;
- operational_definition, measurement_method;
- unit, temporal_resolution, spatial_scale;
- observed_or_latent, proxy_refs[];
- missingness_profile, measurement_error_model_ref;
- owner_ref, source_lineage_ref.

### 5.3 CausalModelCandidate
- model_id, model_version, formalism_type;
- variable_refs[], directed_edges[], structural_equations[];
- exogenous_variable_refs[], latent_variable_refs[];
- temporal_semantics, feedback_semantics;
- assumptions[], exclusions[], causal_scope;
- evidence_manifest_ref, owner_ref, model_status.

### 5.4 CausalEdgeHypothesis
- edge_id, source_variable, target_variable;
- relation_kind: DIRECT_CAUSE | INDIRECT_CAUSE | ASSOCIATION | TEMPORAL_PRECEDENCE | UNKNOWN_DIRECTION;
- mechanism_ref, sign_or_functional_form;
- context_conditions[], evidence_links[];
- alternative_edge_states[], status.

### 5.5 IdentificationRecord
- identification_id, question_ref, model_ref;
- target_estimand, identification_status;
- required_assumptions[], satisfied_assumptions[];
- violated_or_unknown_assumptions[];
- adjustment_set_ref, frontdoor_or_other_strategy;
- positivity_overlap_report, sensitivity_requirements;
- proof_or_derivation_ref, reviewer_receipt.

### 5.6 InterventionRecord
- intervention_id, intended_target, intended_value_or_policy;
- assignment_mechanism, authorization_ref;
- realized_targets[], off_target_effects[];
- compliance_state, intervention_fidelity;
- time_window, dosage_or_intensity;
- observed_side_effects[], provenance_ref.

### 5.7 CounterfactualQuery
- counterfactual_id, formalism_type;
- unit_or_population_ref, factual_world_state_ref;
- intervention_world_spec, background_conditions;
- outcome_query, time_horizon;
- model_version, assumptions, uncertainty_report;
- answer_status, model_disagreement_refs[].

### 5.8 MechanismEvidence
- evidence_id, model_ref, evidence_kind;
- supports_or_contradicts, evidence_source_ref;
- observational_or_interventional, data_partition;
- measurement_quality, alternative_explanations[];
- source_lineage, temporal_context, limitations.

### 5.9 ModelComparison
- comparison_id, model_refs[], causal_question_ref;
- shared_observational_implications[];
- distinguishing_predictions[], intervention_candidates[];
- fit_and_residual_reports, complexity_notes;
- non_identifiability_reasons[], comparison_status.

### 5.10 CausalRevisionProposal
- proposal_id, model_ref, base_version;
- trigger_evidence[], proposed_graph_or_equation_diff;
- scope_change, alternative_models[];
- expected_consequences[], validation_plan_ref;
- approval_state, decision_receipt.

## 6. Алгоритмы AL327.01–AL327.36

### AL327.01 — Приём причинного вопроса
**Вход:** natural-language query or typed causal question.  
**Действия:** преобразовать в CausalQuestion; зафиксировать population/system, exposure, comparator, outcome, time horizon and context; неизвестные поля оставить UNKNOWN.  
**Выход:** validated causal question or clarification request.  
**Проверка:** вопрос не подменён общим запросом на корреляцию.  
**Отказ:** без operational outcome — NEEDS_SPECIFICATION.

### AL327.02 — Типизация утверждений
**Вход:** claims, observations, predictions, causal statements.  
**Действия:** маркировать каждый элемент OBSERVATION, ASSOCIATION, PREDICTION, CAUSAL_HYPOTHESIS, IDENTIFIED_EFFECT или MECHANISM_CANDIDATE; сохранить исходную формулировку и provenance.  
**Выход:** typed causal evidence bundle.  
**Проверка:** уровень утверждения не повышается без отдельного основания.  
**Отказ:** неоднозначная фраза — AMBIGUOUS_CLAIM.

### AL327.03 — Операционализация переменных
**Вход:** causal question and source variables.  
**Действия:** определить сущность, измеряемый признак, единицы, процедуру, частоту, область наблюдения и ошибки измерения; отделить переменную от способа её измерения.  
**Выход:** CausalVariable set.  
**Проверка:** разные operational definitions не объединяются автоматически.  
**Отказ:** неоперационализируемая переменная — UNDEFINED_VARIABLE.

### AL327.04 — Построение causal query contract
**Вход:** question and variables.  
**Действия:** сформулировать estimand: target population, intervention/treatment, comparator, outcome, contrast, horizon and scale; определить, спрашивается ли total/direct/indirect/heterogeneous effect или counterfactual.  
**Выход:** causal query contract.  
**Проверка:** каждая оценка относится к конкретному estimand.  
**Отказ:** неоднозначность цели — NEEDS_CLARIFICATION.

### AL327.05 — Формирование начального причинного графа
**Вход:** variables, temporal constraints, existing claims and domain knowledge.  
**Действия:** создать набор candidate graphs; типизировать directed/undirected/unknown edges; фиксировать источник каждого ребра; не выводить направление из одной корреляции.  
**Выход:** initial CausalModelCandidate set.  
**Проверка:** каждое ребро имеет evidence or assumption.  
**Отказ:** неподдержанные связи остаются candidate.

### AL327.06 — Построение эквивалентного множества
**Вход:** observational data summary and graph assumptions.  
**Действия:** выявить структуры, совместимые с наблюдательными ограничениями; сохранить Markov-equivalent alternatives, если доступные данные не различают направления/структуры; не делать произвольный tie-break.  
**Выход:** model equivalence set.  
**Проверка:** неоднозначность явно отображена.  
**Отказ:** предпосылки алгоритма не соблюдены — IDENTIFICATION_UNRESOLVED.

### AL327.07 — Проверка временного порядка
**Вход:** event timestamps, sampling intervals, proposed causal edges.  
**Действия:** проверять временную совместимость; учитывать задержки, скрытые интервалы, синхронные события и обратную связь; temporal precedence использовать как ограничение, не как доказательство причинности.  
**Выход:** temporal constraint report.  
**Проверка:** timestamps quality and clock alignment recorded.  
**Отказ:** неопределённое время — TEMPORAL_ORDER_UNKNOWN.

### AL327.08 — Поиск общих причин и confounding
**Вход:** candidate graph, covariates, domain knowledge.  
**Действия:** искать общие причины exposure/outcome, latent confounders and proxies; строить alternative confounding structures; оценить, какие confounders измерены, отсутствуют или неизвестны.  
**Выход:** confounding assessment.  
**Проверка:** отсутствие измеренного confounder не считается отсутствием confounding.  
**Отказ:** вероятное unmeasured confounding — ограничить causal claim.

### AL327.09 — Обнаружение mediators и colliders
**Вход:** candidate graph and causal query.  
**Действия:** определить переменные-посредники и collider candidates; проверить, какие adjustment sets блокируют или открывают пути; запретить автоматическое включение всех covariates в adjustment set.  
**Выход:** path-role classification and adjustment warnings.  
**Проверка:** adjustment обоснован графом и estimand.  
**Отказ:** неопределённая структура — не выдавать definitive adjustment set.

### AL327.10 — Обнаружение selection bias
**Вход:** data collection process, inclusion/exclusion rules, missingness and outcome availability.  
**Действия:** моделировать механизмы попадания в выборку; проверить conditioning on selection/collider variables; отделить target population от observed sample.  
**Выход:** selection bias report.  
**Проверка:** selection process включён в causal assumptions.  
**Отказ:** unknown selection mechanism — ограничить generalizability.

### AL327.11 — Проверка измерительных ошибок
**Вход:** variable definitions and measurement records.  
**Действия:** проверить reliability, validity, calibration, proxy mismatch, common-method bias, temporal aggregation and missingness; построить альтернативные measurement models.  
**Выход:** measurement validity report.  
**Проверка:** latent construct не отождествлён с proxy.  
**Отказ:** критическая ошибка измерения — causal estimate blocked or sensitivity-only.

### AL327.12 — Выявление латентных переменных
**Вход:** residual dependencies, grouped observables and candidate mechanisms.  
**Действия:** предложить latent-variable candidates; записать их observable implications and identifiability assumptions; сравнить с моделями без latent variable; не объявлять латентный фактор обнаруженным без различающих оснований.  
**Выход:** latent-variable hypothesis set.  
**Проверка:** альтернативные observable explanations сохранены.  
**Отказ:** неидентифицируемый latent factor — HYPOTHETICAL_ONLY.

### AL327.13 — Проверка causal sufficiency and faithfulness assumptions
**Вход:** candidate graph and data assumptions.  
**Действия:** проверить, какие алгоритмы требуют отсутствия скрытых общих причин, faithfulness, acyclicity or independent noise; пометить подтверждённые, нарушенные и неизвестные предпосылки.  
**Выход:** assumption ledger.  
**Проверка:** алгоритмические гарантии применяются только при соблюдении своих предпосылок.  
**Отказ:** нарушенная предпосылка блокирует соответствующий вывод.

### AL327.14 — Оценка идентифицируемости estimand
**Вход:** causal question, graph candidates and assumption ledger.  
**Действия:** определить, следует ли estimand из observed/interventional distribution при данном графе; различать point-identification, partial-identification, sensitivity-only and non-identification.  
**Выход:** IdentificationRecord.  
**Проверка:** identification status не смешан с estimation precision.  
**Отказ:** отсутствие доказательства идентифицируемости — NON_IDENTIFIED/UNKNOWN.

### AL327.15 — Проверка positivity/overlap
**Вход:** treatment/exposure and covariate distributions.  
**Действия:** проверить наличие сопоставимых состояний для target population; выявить structural zeros, sparse strata and extrapolation; отделить lack of overlap от нулевого causal effect.  
**Выход:** overlap report.  
**Проверка:** оценки вне support не маркируются как data-supported.  
**Отказ:** нарушение positivity — ограничить target population или report partial identification.

### AL327.16 — Построение structural equations
**Вход:** candidate graph, variables, mechanisms and assumptions.  
**Действия:** описать каждую endogenous variable как функцию прямых причин и exogenous terms; указать functional form, domain, units, noise and residual assumptions; сохранять альтернативные формы.  
**Выход:** SCM candidate.  
**Проверка:** уравнения согласованы с graph and units.  
**Отказ:** недоопределённая функция остаётся symbolic/unknown.

### AL327.17 — Отделение механизма от предиктора
**Вход:** predictive model, candidate causal model and evidence.  
**Действия:** сравнить predictive dependence with intervention semantics; проверить stability under interventions and distribution shifts; определить, отражает ли predictor mechanism or merely proxy/correlation.  
**Выход:** predictive-vs-causal classification.  
**Проверка:** высокая точность прогноза не повышает causal status.  
**Отказ:** mechanism unsupported — PREDICTIVE_ONLY.

### AL327.18 — Проверка механистической устойчивости
**Вход:** environments, model versions and context-specific evidence.  
**Действия:** сравнить structural relations across environments; проверить invariant mechanisms and changing mechanisms; использовать AL-326 applicability envelope; учитывать смену measurement system and selection.  
**Выход:** mechanism invariance report.  
**Проверка:** устойчивость указана только для протестированных сред.  
**Отказ:** insufficient environments — UNKNOWN_STABILITY.

### AL327.19 — Различение прямого и опосредованного эффекта
**Вход:** causal graph and estimand.  
**Действия:** отделить direct path from mediated paths; указать mediator assumptions and temporal order; оценить, допускают ли данные идентификацию выбранного direct/indirect effect.  
**Выход:** effect decomposition report.  
**Проверка:** decomposition соответствует определению estimand.  
**Отказ:** mediator assumptions не подтверждены — NO_IDENTIFIED_DECOMPOSITION.

### AL327.20 — Представление эффектов взаимодействия и неоднородности
**Вход:** causal query, effect modifiers and population strata.  
**Действия:** проверить effect modification, interactions and subgroup heterogeneity; отделить истинную неоднородность от различий измерения/selection; не обобщать средний эффект на каждого индивида.  
**Выход:** heterogeneous effect profile.  
**Проверка:** target subgroup and scale of interaction specified.  
**Отказ:** малые/смещённые strata — exploratory only.

### AL327.21 — Моделирование обратной связи и циклов
**Вход:** time-indexed variables and feedback hypotheses.  
**Действия:** если процессы циклические, применять dynamic SCM, state-space or time-unrolled graph; разделять feedback across time from instantaneous cyclic equations; фиксировать stability assumptions.  
**Выход:** dynamic causal model candidate.  
**Проверка:** временные индексы и задержки явны.  
**Отказ:** неразрешённая simultaneous feedback — CYCLIC_MODEL_UNRESOLVED.

### AL327.22 — Проверка вмешательства и его семантики
**Вход:** intervention intent and model.  
**Действия:** определить, что именно фиксируется/меняется; различать observation/conditioning from do-intervention; описать target, value, policy, timing, dose and co-interventions.  
**Выход:** intervention specification.  
**Проверка:** вмешательство соответствует causal query.  
**Отказ:** неопределённое воздействие — INTERVENTION_UNSPECIFIED.

### AL327.23 — Учёт off-target и stochastic interventions
**Вход:** intervention specification and realized intervention evidence.  
**Действия:** сравнить intended and realized targets; зафиксировать spillovers, side effects, imperfect compliance, bundled actions and stochastic targeting; оценить contamination of control/comparison groups.  
**Выход:** intervention fidelity report.  
**Проверка:** попытка вмешательства не считается точным вмешательством автоматически.  
**Отказ:** actual intervention unknown — EFFECT_UNCERTAIN.

### AL327.24 — Формирование контрфактического запроса
**Вход:** factual world state, unit/population, intervention and outcome.  
**Действия:** выбрать формализм (SCM, potential outcomes, dynamic model); определить background conditions and time horizon; закрепить model version and assumptions.  
**Выход:** CounterfactualQuery.  
**Проверка:** фактический и альтернативный миры различимы.  
**Отказ:** нет валидного factual baseline — COUNTERFACTUAL_UNDEFINED.

### AL327.25 — Расчёт контрфактического вывода
**Вход:** typed counterfactual query and identified model.  
**Действия:** делегировать вычисление AL-247; получить model run trace, uncertainty and assumptions; сохранить formalism-specific result; не смешивать results разных формализмов без compatibility proof.  
**Выход:** counterfactual result artifact.  
**Проверка:** симуляция не подменяет identification.  
**Отказ:** модель не идентифицирована/не исполнима — NO_VALID_COUNTERFACTUAL_RESULT.

### AL327.26 — Сравнение контрфактических альтернатив
**Вход:** counterfactual outputs from candidate models.  
**Действия:** сравнить predictions under same query; найти исходы, по которым модели расходятся; отделить disagreement from numerical noise; определить, какие assumptions вызывают расхождение.  
**Выход:** counterfactual disagreement map.  
**Проверка:** сравниваются одинаковые population, horizon and intervention.  
**Отказ:** несопоставимые модели не ранжируются.

### AL327.27 — Выбор различающего наблюдения
**Вход:** competing causal models and feasible observations.  
**Действия:** найти наблюдаемые переменные/временные окна, где модели дают разные прогнозы; оценить confounding, measurement and selection risks; сформировать measurement proposal.  
**Выход:** discriminating observation plan.  
**Проверка:** observation способен различить конкретные гипотезы.  
**Отказ:** observational equivalence сохраняется — предложить intervention or report unresolved.

### AL327.28 — Передача проекта интервенции AL-248
**Вход:** model disagreement, candidate interventions and constraints.  
**Действия:** сформировать objective, candidate intervention set, expected information gain, side-effect risk, stopping conditions and required authorization; передать AL-248.  
**Выход:** typed experiment-design request.  
**Проверка:** AL-327 не исполняет физический эксперимент.  
**Отказ:** риск/разрешение не определены — BLOCKED_FOR_REVIEW.

### AL327.29 — Проверка фактически выполненного эксперимента
**Вход:** experiment receipt from AL-248 and measured outcomes.  
**Действия:** проверить protocol deviation, compliance, randomization, missingness, off-target and sample lineage; сравнить intention-to-treat and treatment-received interpretations, если применимо.  
**Выход:** experiment evidence validation.  
**Проверка:** actual protocol and raw data traceable.  
**Отказ:** существенное нарушение протокола — INVALID_OR_LIMITED.

### AL327.30 — Слияние observational and interventional evidence
**Вход:** observational datasets, RCT/experimental datasets and study contexts.  
**Действия:** проверить target population, representativeness, transportability, confounding and measurement compatibility; объединять только при явных assumptions; сохранять estimates by source.  
**Выход:** multi-source causal evidence synthesis.  
**Проверка:** экспериментальные и наблюдательные доказательства не считаются взаимозаменяемыми.  
**Отказ:** incompatibility — separate evidence streams.

### AL327.31 — Sensitivity analysis и альтернативные предположения
**Вход:** identified/partially identified estimand and plausible assumption violations.  
**Действия:** варьировать unmeasured confounding, measurement error, selection, model form and positivity assumptions; определить, какие нарушения меняют знак/величину/вывод; сохранять диапазон и threshold.  
**Выход:** sensitivity profile.  
**Проверка:** базовые assumptions и tested deviations перечислены.  
**Отказ:** отсутствует sensitivity method — state NOT_ASSESSED.

### AL327.32 — Обнаружение model misspecification
**Вход:** residuals, predictions, interventions and new evidence.  
**Действия:** искать систематические остатки, missing variables, wrong functional form, time lag mismatch, hidden feedback and regime shifts; создавать revision proposal, не переписывая прошлые модели.  
**Выход:** model misspecification report.  
**Проверка:** residual pattern связан с конкретным диагностическим тестом.  
**Отказ:** слабый сигнал — WATCH.

### AL327.33 — Ранжирование моделей без ложной определённости
**Вход:** candidate models and diagnostics.  
**Действия:** сравнить fit, identifiability, intervention predictions, complexity, assumptions, robustness and evidence lineage; сохранить Pareto alternatives; не превращать arbitrary score в вероятность истинности.  
**Выход:** model comparison report.  
**Проверка:** score decomposition and limits visible.  
**Отказ:** модели неразличимы — retain equivalence set.

### AL327.34 — Пересмотр causal model
**Вход:** new evidence, counterexamples and diagnostic reports.  
**Действия:** предложить add/remove/reorient edge, add latent factor, change mechanism, split context, update scope or retain; сохранить diff and prior version; отправить владельцу AL-243/AL-129.  
**Выход:** CausalRevisionProposal.  
**Проверка:** revision обратима и provenance-preserving.  
**Отказ:** без owner approval active canonical model unchanged.

### AL327.35 — Формирование причинного объяснения
**Вход:** causal query, selected model set, evidence and identification status.  
**Действия:** объяснить proposed mechanism, alternatives, assumptions, confounders, scope, identification status, counterfactual limits, uncertainty and unresolved questions; отделить факты от гипотез.  
**Выход:** human-readable causal explanation.  
**Проверка:** каждое causal statement typed and traceable.  
**Отказ:** неполное основание маркируется clearly as provisional.

### AL327.36 — Воспроизводимость и контроль передачи
**Вход:** complete causal workflow.  
**Действия:** закрепить evidence snapshot, model versions, assumptions, query, formalism, software/algorithm versions, random seeds where relevant, experiment receipts and owner decisions; route simulation to AL-247, experiment design to AL-248, transfer to AL-250, world-model admission to AL-243, conflicts to AL-129 and provenance to AL-130.  
**Выход:** immutable causal analysis artifact and typed handoff receipts.  
**Проверка:** повтор на pinned snapshot воспроизводим; resource truncation visible.  
**Отказ:** неполный manifest — NON_REPRODUCIBLE.

## 7. Конечный автомат

RECEIVED → QUESTION_SPECIFICATION → VARIABLE_OPERATIONALIZATION → EVIDENCE_TYPING → MODEL_CANDIDATE_GENERATION → EQUIVALENCE_AND_ASSUMPTION_CHECK → IDENTIFICATION_ASSESSMENT → MECHANISM_EVALUATION → COUNTERFACTUAL_QUERY → SIMULATION_OR_EXPERIMENT_HANDOFF → EVIDENCE_RECONCILIATION → EXPLANATION → OWNER_ADMISSION.

Статусы:
- OBSERVATIONAL_ONLY;
- ASSOCIATIONAL_ONLY;
- PREDICTIVE_ONLY;
- CAUSAL_HYPOTHESIS;
- PARTIALLY_IDENTIFIED;
- IDENTIFIED_UNDER_ASSUMPTIONS;
- NON_IDENTIFIED;
- EQUIVALENCE_CLASS_RETAINED;
- INTERVENTION_PENDING;
- EXPERIMENT_INVALID_OR_LIMITED;
- MODEL_MISSPECIFIED;
- REVISION_PROPOSED;
- STAGED;
- BLOCKED_FOR_REVIEW;
- PARTIAL;
- NON_REPRODUCIBLE.

IDENTIFIED_UNDER_ASSUMPTIONS не означает абсолютную истинность или universal mechanism; все assumptions and scope remain attached.

## 8. Межсистемные контракты

### 8.1 AL-243 — источник и World Model
AL-243 владеет извлечением/проверкой claims, entities, relations and canonical admission. AL-327 возвращает causal hypotheses, identification records, model evidence and revision proposals; не выполняет прямую запись в canonical memory.

### 8.2 AL-326 — applicability envelope
AL-326 владеет абстракциями, invariant candidates and applicability envelopes. AL-327 использует их как scope constraints и возвращает causal mechanism applicability evidence; не переписывает abstraction definitions.

### 8.3 AL-247 — симуляция
AL-247 исполняет модели и возвращает run traces. AL-327 формирует typed causal/counterfactual requests и проверяет, соответствует ли модель query; симуляция сама по себе не доказывает истинность механизма.

### 8.4 AL-248 — эксперименты
AL-248 владеет experiment design and execution workflow. AL-327 предлагает discriminating interventions and expected outcomes; любой реальный эксперимент требует safety review, полномочий и человеческого разрешения. AL-327 не вызывает физические действия.

### 8.5 AL-250 — перенос
AL-250 оценивает transfer/generalization. AL-327 предоставляет causal model, invariance hypotheses and source/target scopes; не подменяет transfer evaluation.

### 8.6 AL-129/130, AL-321/322
Конфликты — AL-129; provenance/replay — AL-130; shared workspace — AL-321; dispatch/resource control — AL-322. Ни одна подсистема не становится независимым разумом.

## 9. Инварианты INV327-01–INV327-40

- **INV327-01:** observation не равна association.
- **INV327-02:** association не равна causal relation.
- **INV327-03:** prediction accuracy не подтверждает causal mechanism.
- **INV327-04:** temporal precedence не доказывает причинность.
- **INV327-05:** каждый causal query имеет target population/system.
- **INV327-06:** exposure/intervention operationally defined.
- **INV327-07:** outcome operationally defined.
- **INV327-08:** time horizon and context are explicit.
- **INV327-09:** variable identity is distinct from measurement procedure.
- **INV327-10:** latent variables remain hypotheses until supported.
- **INV327-11:** confounders are explicitly considered.
- **INV327-12:** mediators and colliders are not treated as generic covariates.
- **INV327-13:** selection process is represented when relevant.
- **INV327-14:** measurement error and proxy limitations are recorded.
- **INV327-15:** assumptions are versioned and visible.
- **INV327-16:** causal sufficiency is never silently assumed.
- **INV327-17:** faithfulness and acyclicity assumptions are method-specific.
- **INV327-18:** observationally equivalent models remain alternatives.
- **INV327-19:** unknown edge direction is not forced into a directed edge.
- **INV327-20:** identification is distinct from estimation precision.
- **INV327-21:** point identification is not claimed without sufficient assumptions.
- **INV327-22:** positivity/overlap violations are disclosed.
- **INV327-23:** direct and indirect effects are separately defined.
- **INV327-24:** heterogeneous effects are not collapsed into universal individual effects.
- **INV327-25:** dynamic feedback is not forced into an acyclic static DAG.
- **INV327-26:** intervention intent is distinct from realized intervention.
- **INV327-27:** off-target effects and imperfect compliance are recorded.
- **INV327-28:** conditioning is not confused with intervention.
- **INV327-29:** counterfactual formalism is explicit.
- **INV327-30:** SCM and potential-outcome results are not merged without compatibility conditions.
- **INV327-31:** simulation output is not causal proof.
- **INV327-32:** experiment selection/ execution belongs to AL-248.
- **INV327-33:** physical interventions require independent authorization and human approval.
- **INV327-34:** negative and null results are preserved.
- **INV327-35:** model alternatives and sensitivity analyses remain accessible.
- **INV327-36:** causal scope is bounded by evidence and AL-326 envelope.
- **INV327-37:** every model revision is versioned and reversible.
- **INV327-38:** AL-327 has no direct canonical-memory write authority.
- **INV327-39:** provenance and reproducibility manifest are mandatory.
- **INV327-40:** biological analogy does not establish consciousness or brain equivalence.

## 10. Метрики и validation dimensions

- causal query completeness;
- variable operationalization consistency;
- edge orientation accuracy where ground truth exists;
- equivalence-class coverage;
- confounder/mediator/collider classification;
- selection and measurement-bias detection;
- assumption ledger completeness;
- identification-status correctness;
- positivity/overlap detection;
- mechanism-vs-predictor discrimination;
- intervention fidelity and off-target accounting;
- counterfactual formalism consistency;
- counterfactual calibration and uncertainty;
- model disagreement detection;
- experiment information efficiency;
- sensitivity robustness;
- model revision reversibility;
- explanation traceability;
- lineage leakage;
- deterministic reproducibility;
- CPU/RAM/time budget.

Не задавать универсальные пороги и веса без независимой калибровки. Метрики сообщать вместе с областью применимости и отрицательными результатами.

## 11. Уровни зрелости

- **L1:** спецификация и validation plan.
- **L2:** typed causal question, variable/evidence contracts, candidate graph and assumption ledger на локальных fixtures.
- **L3:** identification assessment, counterfactual request, integration with AL-247/248/243/326.
- **L4:** независимая оценка на синтетических и реальных доменах, с проверяемыми intervention records and held-out environments.
- **L5:** ограниченное применение после safety, governance, reliability, human review and owner admission.

Документ L1 не означает, что причинное рассуждение уже реализовано.

## 12. Правило внедрения

1. Сначала inventory существующих causal/experiment/simulation schemas и SQL tables; не создавать дублирующее хранилище.
2. Начать с read-only causal query contract, typed evidence, model candidates and assumption ledger.
3. Реализовать эквивалентные множества и non-identification handling раньше автоматического выбора графа.
4. Реализовать simulation handoff только через AL-247; экспериментальный workflow — только через AL-248.
5. Все реальные воздействия блокировать до human approval, safety checks and explicit authorization.
6. Canonical World Model changes проводить через AL-243 admission and provenance.
7. Сохранять полные детали, альтернативы, отрицательные результаты и источники. Запрет на упрощение/сокращение действует.
8. GitHub Actions/CI не запускать на промежуточных шагах.
