# AL-AR04-564 — Unified Causal Discovery, Mechanism Formation and Scientific Principle Induction

**Статус:** L1 — архитектурная спецификация. **Зависимости:** AL-563 → AL-562 → AL-561 → AL-560. **Назначение:** формализовать обнаружение, представление, проверку и пересмотр причинных структур, механизмов и научных принципов в едином когнитивном процессе. **Правило:** сокращать и упрощать запрещено.

## 1. Архитектурная задача

AL-564 переводит сформированные понятия и модель мира AL-563 на уровень причинного объяснения. Архитектура должна уметь задавать вопрос «почему и посредством какого механизма возникает явление?», строить конкурирующие причинные гипотезы, определять условия их проверяемости, планировать безопасные различающие исследования и ограничивать выводы тем, что действительно следует из данных и предпосылок.

Причинное знание не выводится из корреляции, последовательности во времени, высокой предсказательной точности, языковой убедительности, совпадения с ожидаемой теорией или результата симуляции по отдельности. Наблюдательные данные, эксперименты, естественные эксперименты, экспертные утверждения, математические модели и симуляции имеют различные доказательные статусы. Каждый переход между ними фиксируется.

AL-564 не является автономным экспериментатором и не получает полномочий менять физический мир. Реальные вмешательства требуют отдельной авторизации, оценки риска, этической и правовой допустимости, плана остановки и человеческого надзора. Симуляция и контрфактический расчёт не являются наблюдением реальности.

## 2. Основные архитектурные положения

1. **Causal question before method:** сначала формулируется причинный вопрос, целевая величина, популяция, временной горизонт и область применимости; затем выбирается метод.
2. **Correlation is not causation:** ассоциация не становится причинным ребром без обоснования направления и причинной структуры.
3. **Observation differs from intervention:** пассивное наблюдение, контролируемое воздействие, естественный эксперимент и симуляция — разные типы свидетельств.
4. **Mechanisms are explicit:** объяснение раскрывает компоненты, действия, промежуточные состояния, условия, ограничения и потоки взаимодействия, а не только стрелку на графе.
5. **Assumptions are first-class data:** причинные предпосылки сохраняются отдельно от наблюдений и выводов, имеют версии и проверяемые последствия.
6. **Identifiability precedes estimation:** если целевой эффект не идентифицируем из имеющихся данных и предпосылок, система сообщает это, а не подставляет удобную оценку.
7. **Competing graphs coexist:** наблюдательно эквивалентные или неразличимые структуры не сводятся к одной без различающего свидетельства.
8. **Interventions are typed:** hard/soft, randomized, natural, policy and other intervention classes сохраняют разные механизмы назначения воздействия.
9. **Counterfactuals are scoped:** контрфактический вывод всегда привязан к фактическому контексту, вмешательству, модели и предпосылкам.
10. **Feedback is not erased:** циклическая причинность представляется временно-развёрнутыми, динамическими или явно циклическими моделями, а не маскируется некорректным DAG.
11. **Latent causes remain possible:** отсутствие измеренной переменной не доказывает отсутствия соответствующего фактора.
12. **Prediction is not explanation:** качество предсказания, причинная идентификация и верность механизма оцениваются раздельно.
13. **Simulation is not evidence of occurrence:** симулированный результат подтверждает только следствие заданной модели и параметров.
14. **Null results require power analysis:** статистически незначимый результат сам по себе не доказывает нулевой эффект.
15. **Principles retain exceptions:** обобщённый закон или принцип хранит контрпримеры, область действия и условия нарушения.
16. **No automatic canonical promotion:** причинные гипотезы, механизмы и принципы остаются кандидатами до проверки и одобрения владельца знаний.
17. **Safety before experimentation:** исследовательская полезность не отменяет ограничений безопасности, согласия, законности и обратимости.
18. **Full lineage:** исходные данные, трансформации, графы, уравнения, параметры, решения и отвергнутые альтернативы должны быть восстановимы.

## 3. Типы причинных утверждений и статусы

Причинный артефакт обязан иметь тип: ASSOCIATION, TEMPORAL_PRECEDENCE, CAUSAL_HYPOTHESIS, IDENTIFIED_CAUSAL_EFFECT, MECHANISM_HYPOTHESIS, VALIDATED_MECHANISM, COUNTERFACTUAL_CLAIM, STRUCTURAL_EQUATION, SCIENTIFIC_REGULARITY, PRINCIPLE_CANDIDATE, EMPIRICAL_LAW_CANDIDATE, NORMATIVE_RULE либо SIMULATION_RESULT. Эти типы не взаимозаменяемы.

Эпистемические статусы: PROPOSED, OBSERVATIONAL_SUPPORT, INTERVENTIONAL_SUPPORT, IDENTIFIED_UNDER_ASSUMPTIONS, MECHANISTICALLY_SUPPORTED, REPLICATED, ROBUST_WITHIN_SCOPE, CONTRADICTED, NOT_IDENTIFIABLE, UNDERDETERMINED, OUT_OF_SCOPE, SIMULATED_ONLY, DEFERRED, RETIRED. Статус указывает характер основания, а не абсолютную истинность.

## 4. Каноническая структура CausalClaim

Каждый причинный артефакт содержит:
- immutable causal_claim_id, revision_id, parent_revision_id, created_at, recorded_at;
- question, target_outcome, candidate_exposure_or_cause, target_population, context, time_horizon;
- claim_type, epistemic_status, scope, jurisdiction/domain, scale and granularity;
- variable definitions, operationalizations, units, measurement instruments and missingness;
- causal graph representation, graph class, edge semantics and graph equivalence class;
- structural assignments, endogenous/exogenous variables, disturbance assumptions and parameterization;
- mechanism components, activities, interfaces, intermediate states, boundary conditions and omitted factors;
- evidence records, study design, sample selection, intervention assignment, treatment versions and provenance;
- assumptions ledger, identifiability result, estimand, estimator and uncertainty decomposition;
- alternative graphs, rival mechanisms, counterexamples and rejected explanations;
- simulation configuration and output labels, when applicable;
- safety/ethics review and intervention authorization references;
- validity domain, transportability limits, exceptions and falsification conditions;
- canonical owner, review state, license/privacy labels, content digest and audit lineage.

## 5. Причинные представления

### 5.1 Графы

Поддерживаются DAG, CPDAG/PAG и иные представления частично ориентированных структур, ADMG при латентных общих причинах, временные графы, развёрнутые динамические графы и доменно-специфические модели. Ребро хранит тип связи, направление или неопределённость направления, временную задержку, знак/форму эффекта при наличии основания, контекст, доказательство и предпосылки. Неориентированное ребро не превращается в ориентированное по удобству отображения.

### 5.2 Структурные причинные модели

Для эндогенной переменной (X_i) структурное присваивание задаёт (X_i := f_i(PA_i,U_i)), где (PA_i) — заявленные непосредственные причины, (U_i) — экзогенные факторы. Хранятся функциональная форма, единицы, область параметров, независимость/зависимость ошибок, ограничения, остатки и версия. Уравнение — формальная гипотеза о механизме, а не автоматическое доказательство его физической реализации.

### 5.3 Механизмы

Механизм моделируется как структура: компоненты → организация → активности → взаимодействия → промежуточные состояния → наблюдаемые эффекты. Отдельно описываются входы, выходы, потоки вещества/энергии/информации, ограничения, обратные связи, граничные условия, масштаб и режимы отказа. Если часть цепи неизвестна, она обозначается как неизвестный участок, а не заполняется вымышленным звеном.

## 6. Алгоритм причинного исследования

1. Зарегистрировать причинный вопрос и определить, какое решение или объяснение он должен поддерживать.
2. Зафиксировать целевой эффект, популяцию, единицы анализа, время, контекст и альтернативные определения исхода.
3. Инвентаризировать измеренные переменные, прокси, пропуски, ошибки измерения и потенциально скрытые факторы.
4. Разделить наблюдательные, интервенционные, симуляционные и экспертные данные.
5. Построить несколько допустимых причинных графов с явным перечнем предпосылок.
6. Проверить временную структуру, обратную причинность, смешение, селекцию и коллайдерные смещения.
7. Сопоставить графы с механизмами предметной области и независимыми источниками.
8. Определить идентифицируемость целевого эффекта для каждого графа и дизайна.
9. Выбрать метод открытия/оценки структуры, соответствующий данным и предпосылкам.
10. Если необходимо, предложить различающее исследование; указать его ожидаемую информативность, стоимость и риск.
11. До реального вмешательства пройти авторизацию и оценку безопасности; при отсутствии разрешения ограничиться проектом или симуляцией.
12. Выполнить анализ устойчивости, отрицательные контроли, альтернативные спецификации и проверку чувствительности.
13. Проверить механизм на независимых предсказаниях и контрпримерах.
14. Ограничить область действия; не переносить результат на новые популяции/режимы без обоснования.
15. Передать кандидат на ревизию знаний AL-562 и владельцам научного свидетельства, формальных методов и модели мира.

## 7. Интервенции и контрфактические запросы

Интервенция описывается целевой переменной, типом воздействия, способом назначения, уровнем/дозой, временем, длительностью, соблюдением протокола, сопутствующими воздействиями и возможными побочными эффектами. Hard intervention заменяет обычное уравнение назначения переменной; soft intervention меняет механизм или распределение, сохраняя часть обычных причинных влияний. Эти типы нельзя смешивать в метаданных.

Контрфактический запрос обязан указывать: конкретный или целевой объект анализа, наблюдавшийся контекст, фактическое состояние, альтернативное воздействие, причинную модель, допущения о неизменных факторах и искомую величину. Ответ может быть NOT_IDENTIFIABLE, а не числом. Индивидуальный контрфактический вывод нельзя выдавать за средний эффект популяции.

## 8. Научные принципы и перенос механизмов

Кандидат принципа возникает, когда регулярность воспроизводится в нескольких наборах свидетельств или выводится из механизма с явно указанными предпосылками. Хранятся: формулировка, формальная запись, область применимости, единицы, масштаб, условия, исключения, независимые подтверждения, потенциальные опровержения и история изменений. Различаются эмпирический закон, математическая теорема, инженерное правило, нормативное требование и эвристика.

Аналогия между доменами создаёт гипотезу о переносе структуры, но не подтверждает её. Для source и target доменов фиксируются отображение сущностей/отношений, сохраняемые свойства, несовпадения, скрытые предпосылки, проверяемые следствия и контрпримеры.

## 9. Уверенность и неопределённость

Неопределённость разлагается как минимум на sampling uncertainty, measurement uncertainty, parameter uncertainty, structural uncertainty, model-class uncertainty, latent-confounding uncertainty, transportability uncertainty и uncertainty of assumptions. Один агрегированный confidence score не заменяет эти компоненты. Система сообщает, какая неопределённость влияет на вывод и какие новые данные способны её уменьшить.

## 10. Безопасность и управление

AL-564 может предложить план эксперимента, но не запускает физическое воздействие. План включает риск, затронутые лица/системы, согласие, правовые/этические ограничения, диапазон воздействия, контрольную группу, аварийную остановку, мониторинг и восстановление. При неясном риске или полномочиях статус — BLOCKED_PENDING_AUTHORIZATION. Нельзя скрывать риск ради достижения ожидаемого результата.

## 11. Взаимодействие с остальной архитектурой

- AL-538: хранение происхождения, эпизодов, наблюдений и версий без прямой записи владельцем AL-564.
- AL-550/563: передача причинных кандидатов в модель мира с явным статусом и границами.
- AL-552: семантика переменных, предикатов, временных и модальных квалификаторов.
- AL-553: формальная проверка графов, уравнений, идентифицируемости и доказательных обязательств.
- AL-554: научные дизайны, свидетельства, репликации, отрицательные результаты и методология.
- AL-559/560/561: контекст, когнитивный цикл, рекурсивная коррекция.
- AL-562: противоречия, ревизия, конкурирующие утверждения и эпистемическая согласованность.
- AL-563: понятия, онтологии, иерархии и междоменная абстракция.
- AL-548: полномочия, владельцы и канонические решения.

## 12. Сорок процедур AL564.01–AL564.40

### AL564.01 — Causal question registration

Register a causal question with outcome, candidate causes, population, context, temporal horizon, target estimand and intended decision use. Reject vague formulations that conflate prediction, explanation and control.

### AL564.02 — Observation/intervention separation

Classify each record as passive observation, randomized intervention, controlled intervention, natural experiment, quasi-experiment, simulation, counterfactual query or expert assertion; preserve design metadata.

### AL564.03 — Variable and event operationalization

Define variables, units, measurement procedures, temporal resolution, missingness, aggregation and operational proxies; keep latent constructs distinct from their indicators.

### AL564.04 — Temporal precedence analysis

Establish event ordering with clock uncertainty, delayed effects, feedback and sampling limits; precedence alone never proves causation.

### AL564.05 — Candidate causal factor extraction

Generate candidate factors from observations, domain knowledge, mechanisms, temporal structure and interventions; attach provenance and generation rationale.

### AL564.06 — Confounder and common-cause search

Search for common causes, selection mechanisms, collider structures, latent factors and environmental drivers; maintain competing causal graphs.

### AL564.07 — Causal graph construction

Represent variables/events and typed directed relations in DAGs, cyclic graphs, time-unrolled graphs or other declared formalisms; record graph semantics and assumptions.

### AL564.08 — Structural equation construction

Represent each endogenous variable with a structural assignment, parent set, exogenous disturbances, units, functional form and validity domain.

### AL564.09 — Mechanism decomposition

Decompose causal claims into entities, activities, organization, enabling conditions, constraints, intermediate states and energy/material/information flows where applicable.

### AL564.10 — Mechanism boundary identification

Identify system boundary, inputs, outputs, interfaces, operating regime, scale, environmental conditions and omitted external influences.

### AL564.11 — Causal direction adjudication

Compare temporal, mechanistic, intervention and invariance evidence; do not infer direction from correlation or graph layout.

### AL564.12 — Confounding diagnosis

Evaluate backdoor paths, common causes, selection bias, measurement bias and unobserved confounding; state what remains unidentified.

### AL564.13 — Mediation and pathway analysis

Distinguish total, direct, indirect and path-specific effects; specify assumptions and avoid interpreting mediator associations as causal decomposition without identification.

### AL564.14 — Effect modification analysis

Search for context-dependent and subgroup-specific causal effects; preserve population definitions and interaction scale.

### AL564.15 — Nonlinearity and threshold analysis

Test nonlinear response, saturation, thresholds, discontinuities, hysteresis and regime changes against simpler alternatives.

### AL564.16 — Feedback and cyclic mechanism modeling

Represent reciprocal causation using time-indexed or equilibrium models; do not force feedback into an acyclic graph without an explicit transformation.

### AL564.17 — Latent variable and hidden mechanism handling

Represent unobserved causes and constructs explicitly as latent/unknown; distinguish measured absence from ontological absence.

### AL564.18 — Intervention design

Choose hard, soft, stochastic, natural or policy interventions according to feasibility, ethics, identifiability and information gain; document treatment versions.

### AL564.19 — Intervention safety and authorization

Require human/organizational authorization, risk assessment, reversibility and bounded exposure before real-world intervention; simulation never grants permission.

### AL564.20 — Counterfactual query formulation

Specify unit/population, factual evidence, intervention, background context and target contrast; label individual counterfactuals separately from population effects.

### AL564.21 — Identifiability analysis

Determine whether the target causal quantity follows from graph, design and assumptions; return NOT_IDENTIFIABLE with missing assumptions when it does not.

### AL564.22 — Causal discovery method selection

Select constraint-based, score-based, functional, temporal, invariant-prediction or hybrid discovery methods according to data regime and assumptions.

### AL564.23 — Assumption ledger

Make causal sufficiency, faithfulness, acyclicity, stationarity, consistency, positivity, measurement and sampling assumptions explicit and versioned.

### AL564.24 — Model equivalence and ambiguity

Preserve Markov-equivalent or otherwise observationally indistinguishable graphs; distinguish identified features from unresolved orientation.

### AL564.25 — Invariant causal prediction

Test whether candidate mechanisms or conditional relations remain stable across environments; treat instability as evidence of omitted context or mechanism change.

### AL564.26 — Mechanism simulation

Execute explicit, bounded models under declared initial conditions, parameter ranges, numerical methods and uncertainty; label all outputs SIMULATED.

### AL564.27 — Prediction versus explanation evaluation

Evaluate predictive accuracy separately from causal adequacy, mechanism fidelity, intervention response and counterfactual calibration.

### AL564.28 — Falsification and discriminating experiment

Generate observations or interventions that distinguish competing mechanisms; prioritize predictions on which hypotheses disagree.

### AL564.29 — Negative result and null effect interpretation

Record power, precision, treatment fidelity, measurement limits and equivalence bounds; absence of significance is not proof of no effect.

### AL564.30 — Causal claim calibration

Assign epistemic status based on design, assumptions, replication, robustness and independent evidence; never convert model confidence into truth.

### AL564.31 — Scientific principle candidate induction

Induce candidate regularities from validated mechanisms across domains while retaining scope, exceptions, derivation and evidence chain.

### AL564.32 — Law, principle, mechanism and model distinction

Classify explanatory artifacts without conflating descriptive regularity, normative rule, mathematical identity, mechanism, empirical law and approximation.

### AL564.33 — Scope and boundary-of-validity estimation

Specify population, environment, scale, time, parameter regime, measurement range and known failure regions for every model and principle.

### AL564.34 — Cross-domain mechanism analogy

Transfer a mechanism as a hypothesis with explicit source/target mapping and disanalogy register; require target-domain evidence before acceptance.

### AL564.35 — Causal contradiction reconciliation

Route conflicting causal claims through AL-562 with context, design, population, time and model assumptions preserved.

### AL564.36 — Causal model revision and lineage

Version graph, equations, parameters, assumptions, evidence and rejected alternatives; preserve supersession and rollback lineage.

### AL564.37 — Uncertainty decomposition

Separate sampling, measurement, parameter, structural, model-class, latent-confounding and transport uncertainty.

### AL564.38 — Owner handoff and canonical governance

Publish read-only candidates to scientific evidence, world model, formal methods and knowledge owners; canonical writes require owner approval.

### AL564.39 — Resource-aware research planning

Estimate data, computation, experiment cost, risk, expected information gain and stopping criteria; do not optimize away essential validation.

### AL564.40 — Scientific explanation and audit report

Produce a human-readable causal account with claim scope, graph, equations, evidence, assumptions, alternatives, limitations and reproducible audit trace.

## 13. Обязательные выходы

Каждый запуск создаёт исследовательский пакет: causal question record, variable dictionary, evidence ledger, assumptions ledger, candidate graph set, mechanism descriptions, identifiability report, analysis plan, intervention authorization status, counterfactual specification if requested, sensitivity analysis, falsification plan, validity domain, uncertainty decomposition, revision lineage and human-readable explanation. Не все поля могут быть заполнены; отсутствующие данные явно маркируются.

## 14. Критерии завершения

Этап считается архитектурно завершённым, когда каждое причинное утверждение отделено от ассоциации, каждый вывод привязан к предпосылкам и дизайну, неидентифицируемость может быть честно возвращена, альтернативные модели сохранены, механизм имеет границы, симуляция не смешана с наблюдением, вмешательства заблокированы без разрешения, а все переходы к каноническим знаниям проходят владельцев и аудит.

## 15. Ограничение реализации

Документ описывает L1 архитектуру. Он не утверждает наличие исполняемого причинного движка, автоматического экспериментатора, SQL-схемы, обученной модели, статистической валидации или фактически проведённых испытаний. Ни один CI workflow не добавляется.
