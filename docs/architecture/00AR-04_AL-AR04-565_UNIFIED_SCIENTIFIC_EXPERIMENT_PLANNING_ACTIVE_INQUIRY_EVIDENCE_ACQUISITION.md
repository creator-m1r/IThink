# AL-AR04-565 — Unified Scientific Experiment Planning, Active Inquiry and Evidence Acquisition

**Статус:** L1 — архитектурная спецификация. **Зависимость:** AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Назначение:** формализовать выбор и планирование научных исследований, активный поиск свидетельств, получение данных и оценку достаточности доказательств. **Правило:** сокращать и упрощать запрещено.

## 1. Назначение этапа

AL-565 превращает выявленное AL-564 незнание в конкретную, ограниченную и проверяемую программу получения свидетельств. Единый разум должен определять не только «чего мы не знаем», но и «какое наблюдение или исследование лучше всего различит допустимые объяснения», «какие ресурсы и риски оно требует», «что именно будет считаться достаточным результатом» и «когда следует остановиться».

Планирование исследования — не максимизация одного числа информационной выгоды. Научная полезность, идентифицируемость, безопасность, этика, стоимость, воспроизводимость, возможность получить данные, последствия ошибочного вывода и ценность результата для последующего решения образуют разные критерии. Их нельзя сводить к произвольному единому баллу без сохранения исходных измерений и весов.

AL-565 формирует планы и рекомендации. Она не запускает реальные эксперименты, не заказывает материалы, не воздействует на людей, животных, оборудование или окружающую среду и не получает полномочий от одной лишь вычисленной полезности. Любое реальное действие требует отдельного разрешения, процедур безопасности и ответственного владельца.

## 2. Архитектурные принципы

1. **Question before experiment:** исследование начинается с точного вопроса, целевого утверждения, популяции, контекста и требуемого уровня доказательности.
2. **Gap is typed:** незнание классифицируется как отсутствие наблюдений, недостаточная точность, неоднозначность модели, неидентифицируемость, противоречие, непроверенный механизм, неизвестная граница применимости или неопределённость измерения.
3. **Hypotheses remain plural:** альтернативные объяснения и нулевая гипотеза сохраняются; пространство гипотез не объявляется исчерпывающим без обоснования.
4. **Discrimination before convenience:** ценность эксперимента определяется тем, какие конкурирующие гипотезы и параметры он способен различить, а не тем, насколько легко получить ожидаемый результат.
5. **Information gain is conditional:** ожидаемая информационная выгода зависит от модели, априорных распределений, пространства дизайнов и предсказательных предположений; все они фиксируются.
6. **Information is not decision value:** уменьшение неопределённости не всегда улучшает решение; expected utility, regret and value of information рассчитываются отдельно.
7. **Hard constraints precede ranking:** безопасность, законность, согласие, доступ, ресурсные пределы и полномочия — фильтры допустимости, а не штрафы, которые можно компенсировать высоким баллом.
8. **No hidden objective weights:** многокритериальное ранжирование раскрывает компоненты, единицы, веса, пороги и чувствительность.
9. **Adaptive does not mean uncontrolled:** адаптивный план задаёт допустимые изменения, моменты пересмотра, правила распределения выборки и статистические последствия адаптации.
10. **Preregistration separates intentions from discoveries:** подтверждающие гипотезы, первичные исходы и план анализа фиксируются до просмотра результатов; последующие изменения маркируются как exploratory.
11. **Controls answer specific threats:** контроль выбирается для конкретной альтернативы, смещения или артефакта, а не добавляется формально.
12. **Replication has levels:** повторное измерение, повтор опыта тем же исполнителем, независимая репликация и внешняя проверка не смешиваются.
13. **Negative evidence is retained:** нулевые, отрицательные, неудачные и неблагоприятные результаты являются частью истории исследования.
14. **Raw evidence is immutable:** исходные данные, калибровки, протоколы и chain of custody сохраняются; обработанные представления не подменяют оригиналы.
15. **Stopping is a scientific decision:** остановка определяется заранее установленными критериями достаточности, риска, ресурса, бесперспективности или необходимости эскалации.
16. **Model uncertainty remains visible:** расчёт ожидаемой полезности не маскирует неизвестность самого пространства моделей и ошибочность предпосылок.
17. **Human authority is explicit:** система может рекомендовать, но не может самостоятельно санкционировать вмешательство или подтверждать исследование за ответственного человека.
18. **No automatic knowledge promotion:** полученные данные становятся evidence candidates; канонические изменения проходят владельцев AL-564, AL-562, AL-554 и соответствующих хранилищ.

## 3. Модель InquiryCase

Каждое исследование представляется неизменяемой цепочкой ревизий InquiryCase:
- inquiry_id, revision_id, parent_revision_id, created_at, recorded_at, owner_id;
- initiating_question, target_claim_ids, target_decision, intended_use, context, population, domain, jurisdiction;
- gap_type, uncertainty_components, current_evidence_state, sufficiency_standard;
- hypothesis_set, null_hypothesis, rival_models, model_space_completeness_status;
- discriminating_predictions, target_estimands, parameters_of_interest, nuisance_parameters;
- candidate_designs, design_space, design_constraints, permitted_action_classes;
- expected_information_gain, expected_utility, expected_regret_reduction, value_of_information;
- cost_vector, resource_availability, schedule, dependencies, opportunity_cost;
- hazard_register, ethics_review, consent_requirements, authorization_state;
- protocol_version, preregistration_record, primary_outcomes, exclusion_rules, analysis_plan;
- sampling_plan, randomization, blocking, controls, instrumentation, calibration;
- data_management_plan, privacy, licensing, retention, integrity and chain-of-custody requirements;
- stopping_rules, adaptation_policy, interim_analysis_policy, escalation_conditions;
- result_records, deviations, negative_results, replication_status, audit lineage;
- owner decisions, reviewer identity, acceptance/rejection rationale and canonical handoff.

Отсутствующее поле не заполняется догадкой. Используются явные состояния UNKNOWN, NOT_APPLICABLE, NOT_YET_ASSESSED, BLOCKED и NOT_IDENTIFIABLE.

## 4. Классификация исследовательского пробела

GAP-01 NO_OBSERVATION; GAP-02 LOW_PRECISION; GAP-03 MEASUREMENT_UNCERTAINTY; GAP-04 MODEL_AMBIGUITY; GAP-05 CAUSAL_NON_IDENTIFIABILITY; GAP-06 MECHANISM_GAP; GAP-07 SCOPE_BOUNDARY_UNKNOWN; GAP-08 CONFLICTING_EVIDENCE; GAP-09 REPLICATION_GAP; GAP-10 OUT_OF_DISTRIBUTION; GAP-11 HYPOTHESIS_DISCRIMINATION; GAP-12 PARAMETER_UNCERTAINTY; GAP-13 DATA_PROVENANCE_GAP; GAP-14 SAFETY_OR_FEASIBILITY_UNKNOWN; GAP-15 DECISION_RELEVANCE_UNKNOWN. Несколько типов могут сосуществовать, но каждый имеет собственное доказательство и план закрытия.

## 5. Цели и критерии выбора исследования

Для каждой допустимой стратегии (d) система хранит вектор критериев, а не только общий рейтинг:

- ожидаемая информация о гипотезах, параметрах, графовой структуре или механизме;
- ожидаемое изменение posterior uncertainty при объявленной модели;
- вероятность различить конкурирующие гипотезы;
- ожидаемая полезность решения и уменьшение ожидаемого сожаления;
- стоимость, длительность, вычислительная нагрузка, энергия, расход материалов и труд;
- риск, тяжесть возможного вреда, обратимость и остаточный риск;
- воспроизводимость, независимость, качество измерений и внешняя применимость;
- вероятность фактического получения пригодных данных;
- возможность адаптации и риск смещения вследствие адаптации;
- вклад в несколько зависимых исследовательских задач.

Если используется ожидаемая информационная выгода, записываются пространство гипотез/параметров, predictive model, prior, likelihood, utility functional, численный метод, число симуляций/приближений и оценка вычислительной ошибки. Для не-байесовских критериев аналогично сохраняется точная математическая цель и её предпосылки. При неизвестной модели рейтинг маркируется как модельно-условный.

## 6. Алгоритм активного научного исследования

1. Принять пробел знаний от AL-564, AL-562, модели мира или владельца научной задачи.
2. Проверить происхождение утверждения, его ревизию, область действия, противоречия и фактическую неопределённость.
3. Определить тип пробела и критерий достаточности доказательств.
4. Построить гипотезы, альтернативные модели, нулевые варианты и возможную неполноту пространства гипотез.
5. Извлечь проверяемые предсказания, в особенности те, по которым гипотезы дают разные результаты.
6. Сформировать пространство допустимых действий: наблюдение, архивный поиск, измерение, повтор, симуляция, лабораторное исследование, полевое исследование или контролируемый эксперимент.
7. Применить жёсткие фильтры безопасности, этики, права, согласия, ресурсов и полномочий.
8. Построить дизайн каждого допустимого кандидата: факторы, уровни, единицы анализа, исходы, контроль, рандомизация, блокирование, выборка и измерения.
9. Рассчитать информационные и decision-theoretic критерии отдельно; оценить неопределённость расчёта.
10. Провести робастный анализ по конкурирующим моделям, priors, средам и сценариям misspecification.
11. Сформировать Pareto-набор и объяснить компромиссы; не скрывать проигравшие критерии.
12. Проверить мощность, точность, множественные сравнения, optional stopping, смещение отбора и возможность утечки данных.
13. Составить preregistration, protocol freeze и план управления данными.
14. Передать план ответственному владельцу; ожидать отдельного разрешения на реальное исследование.
15. После получения результатов зафиксировать отклонения, обновить доказательства, проверить предсказания и выполнить анализ чувствительности.
16. Принять одно из решений: CONTINUE, ADAPT_WITHIN_PROTOCOL, REPLICATE, REDESIGN, STOP_SUFFICIENT, STOP_FUTILITY, STOP_SAFETY, DEFER или ESCALATE.
17. Подготовить evidence package и передать его каноническим владельцам. Не повышать статус знания автоматически.

## 7. Конструирование дизайна

Экспериментальный дизайн включает факторы, уровни, контролируемые и наблюдаемые переменные, experimental unit, allocation unit, единицу рандомизации, единицу анализа, повторные измерения, блоки, страты, последовательность, carryover, washout, interference, primary/secondary outcomes, критерии исключения, пропуски и план обработки.

Факторный дизайн, дробный факторный, блочный, парный, перекрёстный, последовательный, адаптивный, кластерный, наблюдательный и квазиэкспериментальный планы выбираются под вопрос и предпосылки. Нельзя объявлять один дизайн универсально лучшим. Система должна сообщать алиасинг факторов, смешение эффектов, ограничения мощности и потери идентифицируемости.

## 8. Активный выбор наблюдений и экспериментов

Кандидатный дизайн оценивается по предсказательному распределению результатов и ожидаемому изменению интересующего состояния знаний. При сравнении гипотез важна вероятность исхода, при котором их предсказания расходятся; при оценке параметров — точность параметра; при выборе решения — ожидаемая полезность. Эти задачи могут требовать разных дизайнов.

Последовательная политика обязана хранить: исходное пространство действий, правило выбора следующего действия, критерии обновления, допустимые адаптации, историю всех рассмотренных кандидатов и причины выбора/отказа. Нельзя подменять зарегистрированный дизайн задним числом новым без новой ревизии и объяснения.

## 9. Контроли и воспроизводимость

Каждый контроль имеет назначение: отрицательный контроль для выявления смещения/артефакта, положительный контроль для проверки работоспособности процедуры, placebo/sham для отделения специфического эффекта, baseline/reference для сравнения, active control для сопоставления с альтернативой. Отсутствие подходящего контроля фиксируется как ограничение.

Технические повторы не являются независимыми репликациями. Система сохраняет уровни повторения, независимость лаборатории/оператора/партии/оборудования, изменения протокола и исходный анализ. Независимая репликация может не воспроизвести результат и всё равно является значимым свидетельством, а не «неправильной» копией.

## 10. Предварительная регистрация и аналитическая дисциплина

До просмотра результатов фиксируются вопрос, confirmatory hypotheses, primary outcome, estimand, sample-size rationale, stopping rules, randomization, exclusions, missing-data policy, multiplicity control и analysis plan. Отклонения от протокола записываются с временем, автором, причиной и тем, были ли результаты уже просмотрены. Exploratory анализ не запрещается, но не переименовывается в confirmatory.

## 11. Остановка, продолжение и достаточность

Статусы: NOT_STARTED, DESIGNING, FEASIBILITY_PENDING, BLOCKED_SAFETY, BLOCKED_AUTHORIZATION, PREREGISTERED, READY_FOR_APPROVAL, APPROVED, RUNNING, PAUSED, ANALYSIS_PENDING, INCONCLUSIVE, REPLICATION_REQUIRED, SUFFICIENT_FOR_CLAIM_SCOPE, STOPPED_SAFETY, STOPPED_RESOURCE_LIMIT, STOPPED_FUTILITY, COMPLETED_WITH_LIMITATIONS, CANCELLED. APPROVED не означает фактического запуска; COMPLETED не означает истинности гипотезы.

Критерии остановки могут включать достижение precision target, достаточную вероятность различения гипотез, исчерпание допустимого ресурса, недопустимый риск, бесперспективность дополнительной информации, нарушение протокола, независимую репликацию или изменение вопроса. Любая остановка сопровождается основанием и последствиями для выводов.

## 12. Безопасность, этика и полномочия

План может быть информационно оптимальным, но недопустимым. Риск, согласие, право, защита данных, воздействие на людей/животных/экосистемы, физическая безопасность, кибербезопасность и обратимость проходят независимые проверки. Неизвестный риск не равен нулевому. Для реального воздействия обязательны ответственный человек, подтверждённое разрешение, безопасные пределы, мониторинг, аварийная остановка и план восстановления. AL-565 не выполняет действие и не трактует одобрение одного исследования как разрешение на другое.

## 13. Управление ресурсами и портфелем

Ресурсный план учитывает стоимость, сроки, энергию, вычислительные часы, память, расходные материалы, калибровку, персонал, доступность приборов и конкурирующие задачи. Ограничения не должны скрыто снижать минимальную мощность, точность или безопасность. При нехватке ресурса результат — DEFERRED/REDESIGN/NOT_FEASIBLE, а не молчаливое ухудшение качества.

## 14. Интеграция с архитектурой

- AL-564: причинные гипотезы, графы, механизмы, идентифицируемость и фальсифицируемые предсказания.
- AL-563: понятия, онтологии, границы классов и контекст мира.
- AL-562: противоречия, ревизии, конкурирующие утверждения и эпистемическая согласованность.
- AL-561/560: циклы мышления, коррекция и планирование когнитивных операций.
- AL-554: научная методология, репликация, дизайн исследований и качество свидетельств.
- AL-538: происхождение, история наблюдений, версии и хранение эпизодов.
- AL-548: полномочия, канонические владельцы, согласования и аудит.
- AL-550: обновление модели мира только через утверждённые записи.
- AL-552/553: формализация понятий, доказательные обязательства и проверка ограничений.

## 15. Сорок процедур AL565.01–AL565.40

### AL565.01 — Knowledge-gap registration

Register each unresolved question with source claims, uncertainty type, consequence of ignorance, decision relevance, owner, context and required resolution standard.

### AL565.02 — Inquiry objective classification

Classify objective as discrimination between hypotheses, parameter estimation, mechanism validation, boundary discovery, anomaly investigation, replication, measurement calibration, prevalence estimation or decision support.

### AL565.03 — Evidence sufficiency diagnosis

Compare available evidence with the exact claim and decision threshold; distinguish missing data, weak design, unresolved confounding, measurement uncertainty and conceptual ambiguity.

### AL565.04 — Competing hypothesis set construction

Construct mutually distinguishable where possible, explicitly scoped hypotheses; include null, alternative, nuisance and model-misspecification hypotheses without forcing false exhaustiveness.

### AL565.05 — Discriminating prediction extraction

Derive predictions each hypothesis makes under candidate observations or interventions; identify where predictions overlap and where they diverge.

### AL565.06 — Inquiry action-space construction

Enumerate permitted observation, measurement, archival retrieval, simulation, bench test, field study, controlled experiment and replication actions with constraints.

### AL565.07 — Feasibility and authorization screening

Screen candidate actions for legal, ethical, safety, consent, access, equipment, personnel, environmental and institutional constraints before ranking.

### AL565.08 — Experimental design representation

Represent design variables, factors, levels, randomization, blocking, units, sampling, timing, controls, outcomes, protocols and analysis plan.

### AL565.09 — Expected information gain estimation

Estimate expected information gain under explicit prior/model assumptions and predictive distributions; report approximation method and numerical error.

### AL565.10 — Decision value and regret analysis

Evaluate expected decision improvement, expected regret reduction and downstream utility separately from information gain.

### AL565.11 — Cost and resource accounting

Estimate monetary, time, compute, energy, material, personnel, opportunity and maintenance costs with uncertainty and resource provenance.

### AL565.12 — Risk and harm assessment

Identify hazards, severity, likelihood, exposure, affected entities, reversibility, mitigation, residual risk and stop criteria.

### AL565.13 — Candidate experiment ranking

Rank only candidates satisfying hard constraints; expose objective vector, trade-offs, uncertainty and sensitivity to weights.

### AL565.14 — Robust and minimax design selection

Evaluate performance across plausible models, priors, environments and misspecification scenarios; preserve robust alternatives.

### AL565.15 — Sequential inquiry policy

Choose next observation or experiment after receiving prior results, with explicit update points, stopping rules and policy versioning.

### AL565.16 — Adaptive allocation and sampling

Allocate samples or measurement effort adaptively only under declared adaptation rules, preserving selection and optional-stopping implications.

### AL565.17 — Control and comparison design

Specify positive, negative, placebo, sham, baseline, reference and active controls according to the causal question and ethical feasibility.

### AL565.18 — Randomization and blocking plan

Define allocation units, sequence generation, concealment, blocking factors, stratification and reproducibility controls.

### AL565.19 — Sample-size and precision planning

Determine sample size or measurement count from target precision, power, minimum relevant effect, multiplicity, attrition and resource limits.

### AL565.20 — Measurement and instrument plan

Specify instrument, calibration, resolution, range, detection limit, sampling frequency, operator, protocol, error model and traceability.

### AL565.21 — Preregistration and protocol freeze

Record confirmatory hypotheses, primary outcomes, exclusions, sample-size rationale and analysis decisions before outcome inspection; retain exploratory analyses separately.

### AL565.22 — Data acquisition and chain of custody

Plan acquisition, timestamps, identifiers, consent, access controls, integrity hashes, storage, provenance and immutable raw-data preservation.

### AL565.23 — Replication and independent confirmation

Distinguish technical repeats, biological/experimental replicates, analytical reruns, independent replications and external validation.

### AL565.24 — Anomaly-triggered inquiry

Detect surprising, contradictory or out-of-domain observations; preserve raw evidence and initiate a bounded diagnostic inquiry without automatic theory replacement.

### AL565.25 — Evidence update and likelihood assessment

Update claim support under declared models and likelihood assumptions; preserve prior state, data lineage, sensitivity and model uncertainty.

### AL565.26 — Stopping and sufficiency decision

Stop, continue, replicate, redesign or escalate using preregistered thresholds, precision, risk, resource ceilings and value-of-information criteria.

### AL565.27 — Negative-result and publication handling

Record null, failed, inconclusive and adverse outcomes with protocol fidelity, uncertainty and power; prevent selective omission.

### AL565.28 — Inquiry portfolio scheduling

Coordinate multiple research questions by dependencies, deadlines, shared instruments, resource conflicts, expected value and risk.

### AL565.29 — Human review and authorization handoff

Route proposals, protocol changes, high-risk work and evidence acceptance to accountable reviewers; distinguish recommendation from approval.

### AL565.30 — Knowledge integration and closure

Deliver reproducible evidence package to AL-564/562/554/538 and canonical owners; preserve unresolved questions and prohibit automatic promotion.

### AL565.31 — Sequential decision-state management

Maintain explicit state transitions for each inquiry action, including planned, eligible, authorized, executed, paused, invalidated and closed states; preserve actor and timestamp.

### AL565.32 — Protocol deviation impact analysis

Classify deviations by timing, scope, outcome visibility, affected estimand, safety implications and whether they invalidate confirmatory interpretation.

### AL565.33 — Measurement-system qualification

Assess repeatability, reproducibility, bias, linearity, range, stability, resolution and traceability of a measurement system before relying on its outputs.

### AL565.34 — Blinding and information leakage control

Specify who is blinded to allocation or outcomes, what information each role can access, when unblinding is allowed and how accidental disclosure is audited.

### AL565.35 — Multiplicity and research-family control

Define the family of hypotheses/outcomes, error-control objective, hierarchical testing or false-discovery policy and interpretation limits.

### AL565.36 — Missing-data and attrition strategy

Specify anticipated missingness, censoring, dropout, sensitivity models, follow-up recovery and how missingness affects estimands and identification.

### AL565.37 — External validity and transport planning

Define source and target environments, effect modifiers, contextual differences, sampling requirements and evidence needed before transporting conclusions.

### AL565.38 — Independent protocol and analysis review

Route design, safety, statistical analysis and data governance to distinct qualified reviewers where required; preserve conflicts of interest and review outcomes.

### AL565.39 — Research artifact preservation

Package protocols, raw data references, code, environment, instrument metadata, decisions, negative results and licenses for durable reproducibility.

### AL565.40 — Post-study learning and inquiry portfolio update

Compare predicted and actual information value, resource use and outcomes; update future inquiry estimates without retroactively changing the preregistered study.

## 16. Обязательный выходной пакет

InquiryPlanPackage содержит исходный вопрос, gap diagnosis, hypothesis set, predictions, candidate designs, constraint-screening results, multi-criteria utility vector, expected-information-gain calculation, cost/risk/resource ledger, protocol, preregistration, sampling/randomization/control plan, instrumentation/calibration, data governance, stopping/adaptation rules, review/authorization state, provenance manifest, result schema, deviation log, negative-result policy and owner handoff. Каждый элемент имеет revision и status; отсутствие не маскируется.

## 17. Критерии архитектурной завершённости

AL-565 завершён как спецификация, когда исследовательский пробел можно классифицировать; альтернативы и различающие предсказания сохраняются; дизайн оценивается по нескольким несводимым критериям; hard constraints не компенсируются utility; адаптивные изменения имеют историю; preregistration отделена от exploratory анализа; отрицательные результаты сохраняются; stopping criteria заданы; реальные действия заблокированы без полномочий; evidence package воспроизводим; канонические знания меняются только через владельцев.

## 18. Граница реализации

Это L1 documentary specification. Документы не утверждают наличие работающего оптимизатора экспериментов, Bayesian inference engine, планировщика лаборатории, SQL-миграций, автоматического сбора данных, проведённых исследований или исполненных тестов. Все сценарии проверки остаются NOT_STARTED до реальной реализации и исполнения. CI workflow не добавляется.
