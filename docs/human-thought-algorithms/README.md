# Алгоритмы человеческого мышления

**Статус:** v1.6-draft  
**Назначение:** проверяемое мышление + функциональные алгоритмы единого мозга (бумага → ЭВМ → AGI-каркас).  
**Расширение 2026-12-15:** каталог доведён до 105 рецептов; введены правила каталога (шаблон разделов, поле статуса, схема EXP-ID) и маршрутизация из ядра пути. Трассируемость: `docs/experiments/22_EXTENSION_CLOSURE_LOG.md`.

## Центр

[15 Cycle](15_UNIFIED_COGNITIVE_CYCLE.md) · [00BB Runtime](../architecture/00BB_AGI_RUNTIME_MODULE_MAP.md) · [00BA Theory](../architecture/00BA_FUNCTIONAL_UNIFIED_BRAIN_ALGORITHMS.md) · [00T-14 Temporal Credit](../architecture/00T-14_TEMPORAL_CREDIT_ASSIGNMENT_AND_DELAYED_OUTCOMES.md)

## Рецепты единого мозга (07–186)

| # | Файл | Зерно |
|---|------|-------|
| 07 | [Альтернативы](07_ALTERNATIVE_MODELS_AND_COUNTEREXAMPLES.md) | Mental models |
| 09–10 | [Нагрузка](09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md) · [Примитивы](10_COGNITIVE_PRIMITIVES.md) | WM / ops |
| 11–13 | [Predict](11_PREDICTIVE_LOOP.md) · [Workspace](12_WORKSPACE_BROADCAST.md) · [Router](13_MODULAR_ROUTING_AND_ACTION_SELECTION.md) | PP / GWT / select |
| 14–16 | [Memory](14_COMPLEMENTARY_MEMORY_AND_LEARNING.md) · [Cycle](15_UNIFIED_COGNITIVE_CYCLE.md) · [Attention](16_ATTENTION_AS_SELECTION.md) | CLS / tick |
| 17–18 | [Value](17_VALUE_AND_PREFERENCE.md) · [Goals](18_HIERARCHICAL_GOALS_AND_OPTIONS.md) | P / stack |
| 19–21 | [ToM](19_OTHER_MODEL_TOM.md) · [Meta](20_SELF_MODEL_AND_METACOGNITION.md) · [Language](21_COMMUNICATION_AND_LANGUAGE.md) | Social |
| 22–24 | [Curiosity](22_CURIOSITY_AND_EPISTEMIC_DRIVE.md) · [Action–Effect](23_ACTION_EFFECT_GROUNDING.md) · [Conflict](24_CONFLICT_MONITORING_AND_CONTROL.md) | Explore / ground |
| 25–26 | [Dual Control](25_DUAL_CONTROL_HABIT_AND_GOAL.md) · [Events](26_EVENT_SEGMENTATION_AND_SITUATION_MODEL.md) | MB–MF / EST |
| 27–28 | [Needs / Allostasis](27_HOMEOSTASIS_AND_NEEDS.md) · [Schemas / Scripts](28_SCHEMAS_AND_SCRIPTS.md) | Control / schema |
| 29 | [Связывание сигналов и разделение источников](29_MULTISENSORY_BINDING_AND_SOURCE_SEPARATION.md) | Multisensory causal binding |
| 30 | [Сохранение идентичности сущности через пропуски наблюдения](30_PERSISTENT_ENTITY_IDENTITY_ACROSS_OCCLUSION_AND_GAPS.md) | Entity correspondence / re-identification |
| 31 | [Обнаружение ассоциаций по повторяющемуся опыту](31_ASSOCIATIVE_LINK_DISCOVERY_FROM_REPEATED_EXPERIENCE.md) | Statistical learning / temporal contingency |
| 32 | [Восстановление сохранённого воспоминания по частичному сигналу](32_PARTIAL_CUE_MEMORY_RETRIEVAL_AND_VERIFIED_COMPLETION.md) | Partial-cue retrieval / pattern completion |
| 33 | [Обнаружение повторяющихся последовательностей и составных структур](33_REPEATED_SEQUENCE_DISCOVERY_AND_CHUNK_FORMATION.md) | Sequence learning / chunk formation |
| 34 | [Параметризация инвариантов и заполнение типизированных слотов](34_VALIDATED_INVARIANT_PARAMETERIZATION_AND_SCHEMA_BINDING.md) | Parameterized schemas / constraint-preserving binding |
| 35 | [Составление навыков и проверка контрактов составной процедуры](35_COMPOSITIONAL_SKILL_CONTRACT_VERIFICATION.md) | Compositional skills / assume-guarantee / runtime verification |
| 36 | [Обнаружение границ событий по ошибке предсказания и неопределённости](36_DUAL_SIGNAL_EVENT_BOUNDARY_AND_MODEL_REVISION.md) | Dual-signal event segmentation / PE + PU |
| 37 | [Разделение ассоциации, предсказания и причинного влияния через проверяемые вмешательства](37_CAUSAL_HYPOTHESIS_TESTING_WITH_INTERVENTIONS.md) | Causal discovery / interventions / invariance |
| 38 | [Извлечение иерархии навыков и логических программ из трасс опыта](38_HIERARCHICAL_SKILL_AND_PROGRAM_INDUCTION_FROM_TRACES.md) | Unsupervised skill discovery / grammar induction / program synthesis |
| 39 | [Диагностика расхождений и проверяемое восстановление алгоритма по трассам исполнения](39_TRACE_BASED_DIAGNOSIS_AND_COUNTEREXAMPLE_GUIDED_REPAIR.md) | Trace diagnosis / fault localization / counterexample-guided repair |
| 40 | [Выбор следующего познавательного действия по ожидаемой ценности информации](40_INFORMATION_VALUE_GUIDED_EPISTEMIC_ACTION_SELECTION.md) | Bayesian experimental design / value of information / epistemic action selection |
| 41 | [Проверка границ применимости, покрытия и устойчивости сформированного знания](41_KNOWLEDGE_VALIDITY_ENVELOPE_AND_APPLICABILITY_BOUNDARIES.md) | Knowledge validation / conformal prediction / OOD / selective prediction |
| 42 | [Пересмотр понятий и моделей знаний при изменении среды и накоплении противоречащего опыта](42_VERSIONED_CONCEPT_AND_KNOWLEDGE_MODEL_REVISION.md) | Continual learning / concept drift / model revision / stability–plasticity |
| 43 | [Обнаружение скрытых переменных и восстановление структуры наблюдаемой системы](43_HIDDEN_VARIABLE_AND_LATENT_STRUCTURE_DISCOVERY.md) | Latent state learning / system identification / observability / identifiability / causal representation |
| 44 | [Обнаружение, проверка и композиция причинных механизмов](44_DISCOVERY_AND_COMPOSITION_OF_CAUSAL_MECHANISMS.md) | Causal mechanism discovery / invariant mechanisms / symbolic regression / compositional causal models / counterfactuals |
| 45 | [Разложение причинного вклада и атрибуция взаимодействующих механизмов](45_CAUSAL_CONTRIBUTION_DECOMPOSITION_AND_ATTRIBUTION.md) | Causal mediation / direct and indirect effects / multiple mediators / interactions / counterfactual attribution |
| 46 | [Проверка причинной инвариантности и переносимости механизмов между средами](46_CAUSAL_MECHANISM_INVARIANCE_AND_TRANSPORTABILITY.md) | Invariant causal prediction / domain shift / transportability / mechanism stability |
| 47 | [Обнаружение обратных связей, циклических причинных зависимостей и динамических режимов системы](47_FEEDBACK_LOOPS_CYCLIC_CAUSALITY_AND_DYNAMIC_REGIMES.md) | Feedback loops / cyclic causal graphs / time delays / dynamic regimes / stability |
| 48 | [Обнаружение причинных событий, переключений режимов и критических переходов в динамических системах](48_CAUSAL_EVENTS_REGIME_SWITCHES_AND_CRITICAL_TRANSITIONS.md) | Change points / regime shifts / early warning signals / tipping points / causal event graphs / cascades |
| 49 | [Восстановление последовательностей состояний, событий и действий по наблюдаемым следам](49_RECONSTRUCTION_OF_STATE_EVENT_AND_ACTION_SEQUENCES.md) | Process mining / event logs / partial-order traces / hidden transitions / state reconstruction / action attribution |
| 50 | [Выделение повторяющихся структур поведения и формирование обобщённых процедур](50_RECURRING_BEHAVIOR_PATTERNS_AND_GENERALIZED_PROCEDURES.md) | Sequential pattern mining / episode mining / anti-unification / process generalization / program synthesis |
| 51 | [Контекстный выбор процедур, проверка условий применимости и безопасная маршрутизация](51_CONTEXTUAL_PROCEDURE_SELECTION_AND_SAFE_ROUTING.md) | Contextual policy selection / hierarchical options / hard constraints / abstention / safe routing |
| 52 | [Независимая проверка выполнимости многошагового плана и обнаружение конфликтов до исполнения](52_INDEPENDENT_PLAN_FEASIBILITY_AND_CONFLICT_VERIFICATION.md) | Plan verification / causal links / temporal constraints / resource feasibility / task-and-motion planning / counterexamples |

| 53 | [Локализация причин невыполнимости плана и построение проверяемых вариантов исправления](53_LOCALIZATION_OF_PLAN_INFEASIBILITY_AND_CONSTRAINT_PRESERVING_REPAIR.md) | Plan diagnosis / model repair / conflict sets / hitting sets / counterexamples / invariant-preserving repair |

| 54 | [Проверка устойчивости вывода к составу, порядку и группировке свидетельств](54_EVIDENCE_COMPOSITION_ORDER_AND_GROUPING_ROBUSTNESS.md) | Evidence robustness / flip rate / order sensitivity / grouping / duplicate amplification / lineage |

| 55 | [Обнаружение динамической зависимости источников и частичной независимости свидетельств](55_DYNAMIC_SOURCE_DEPENDENCE_AND_PARTIAL_INDEPENDENCE_DISCOVERY.md) | Dynamic source dependence / partial independence / temporal dependency graph / common-cause alternatives |

| 56 | [Прослеживание и распространение неопределённости и ошибок через преобразования информации](56_UNCERTAINTY_AND_ERROR_PROPAGATION_THROUGH_INFORMATION_TRANSFORMATIONS.md) | Uncertainty propagation / correlated inputs / transformation error / information loss / Monte Carlo |
| 57 | [Обнаружение потерянной информации и проверяемое восстановление исходного представления](57_LOST_INFORMATION_RECONSTRUCTION_AND_RECOVERABILITY.md) | Inverse problems / preimage sets / identifiability / recoverability / set-valued reconstruction |
| 58 | [Определение достаточного представления и минимально необходимого набора информации для класса задач](58_TASK_SUFFICIENT_MINIMAL_INFORMATION_REPRESENTATION.md) | Task sufficiency / Bayes quotient / minimal representation / information bottleneck / rate–distortion / task expansion |
| 59 | [Долгосрочное получение предпочтений и контекстных параметров с оценкой будущей полезности и временной проверкой](59_LONGITUDINAL_PREFERENCE_ACQUISITION_AND_TEMPORAL_VALIDATION.md) | Active preference acquisition / prospective personalization value / preference drift / consent-aware memory / longitudinal validation |
| 60 | [Извлечение минимальных конфликтных наборов ограничений и построение пошагового доказательства несовместимости](60_MINIMAL_CONFLICT_SET_EXTRACTION_AND_STEPWISE_EXPLANATION.md) | MUS/MCS/MSS / SAT-SMT-CSP / proof-based explanation / conflict diagnosis |
| 61 | [Осознанный доступ и глобальная доступность информации](61_CONSCIOUS_ACCESS_AND_GLOBAL_INFORMATION_AVAILABILITY.md) | Conscious access / global availability / workspace admission / recurrent processing |
| 62 | [Атрибуция действия и сравнение ожидаемого и фактического эффекта](62_AGENCY_ATTRIBUTION_AND_ACTION_OUTCOME_COMPARISON.md) | Sense of agency / forward models / self-monitoring / causal attribution |
| 63 | [Метакогнитивная оценка и управление уверенностью](63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL.md) | Metacognition / confidence calibration / competence model / selective abstention |
| 64 | [Субстратно-независимое исполнение когнитивных алгоритмов и адаптация ресурсов](64_SUBSTRATE_INDEPENDENT_COGNITIVE_EXECUTION_AND_RESOURCE_ADAPTATION.md) | Portable runtime / resource adaptation / state migration / semantic conformance |
| 65 | [Интеграция сознательного состояния и непрерывная модель ситуации](65_INTEGRATED_CONSCIOUS_STATE_AND_CONTINUOUS_SITUATION_MODEL.md) | Integrated state / global availability / situation model / metacognition |
| 66 | [Генеративная модель мира и симуляция контрфактических сценариев](66_GENERATIVE_WORLD_MODEL_AND_COUNTERFACTUAL_SCENARIO_SIMULATION.md) | Generative world model / episodic recombination / counterfactual simulation |
| 67 | [Самостоятельное порождение вопросов и исследовательской повестки](67_SELF_GENERATED_QUESTIONS_AND_RESEARCH_AGENDA.md) | Curiosity / learning progress / question generation / research backlog |
| 68 | [Проверка гипотез и экспериментальный цикл обучения](68_HYPOTHESIS_TESTING_AND_EXPERIMENTAL_LEARNING_LOOP.md) | Preregistration / experimentation / independent replication / governed revision |
| 69 | [Непрерывность когнитивной идентичности и состояния во времени](69_COGNITIVE_IDENTITY_AND_TEMPORAL_CONTINUITY.md) | Cognitive identity / temporal continuity / state recovery / provenance |
| 70 | [Внутренний диалог и согласование когнитивных позиций](70_INTERNAL_DIALOGUE_AND_PERSPECTIVE_COORDINATION.md) | Inner speech / perspective coordination / argument audit / abstention |
| 71 | [Иерархическое абстрагирование и формирование понятий](71_HIERARCHICAL_ABSTRACTION_AND_CONCEPT_FORMATION.md) | Concept formation / abstraction hierarchy / compositionality / transfer |
| 72 | [Открытие, синтез и проверка новых алгоритмов](72_DISCOVERY_SYNTHESIS_AND_VALIDATION_OF_NEW_ALGORITHMS.md) | Program synthesis / trace induction / counterexamples / governed admission |
| 73 | [Обнаружение функциональных пробелов в графе алгоритмов](73_FUNCTIONAL_GAP_DETECTION_IN_ALGORITHM_GRAPHS.md) | Functional coverage / graph reachability / gap hypotheses |
| 74 | [Типизированные контракты операций и совместимость интерфейсов](74_TYPED_OPERATION_CONTRACTS_AND_INTERFACE_COMPATIBILITY.md) | Preconditions / postconditions / semantic compatibility |
| 75 | [Трассировка преобразований информации и потерь](75_INFORMATION_TRANSFORMATION_AND_LOSS_PROVENANCE.md) | Data lineage / transformation ledger / information loss |
| 76 | [Выбор способа закрытия пробела и регрессионная проверка](76_GAP_REPAIR_COMPOSITION_AND_REGRESSION_VERIFICATION.md) | Repair selection / regression / rollback / governance |
| 77 | [Мониторинг продвижения и изменение состояния задачи](77_PROGRESS_MONITORING_AND_STATE_DELTA.md) | Progress ledger / evidence delta / regression |
| 78 | [Обнаружение циклов и непродуктивных действий](78_CYCLE_DETECTION_AND_UNPRODUCTIVE_ACTION_CONTROL.md) | Cycle signatures / livelock / safe retry |
| 79 | [Распределение вычислительных ресурсов и продолжение](79_COMPUTATIONAL_RESOURCE_ALLOCATION_AND_CONTINUATION_POLICY.md) | VOC / budgets / safety reserve |
| 80 | [Проверка завершения и достаточности результата](80_COMPLETION_VERIFICATION_AND_RESULT_SUFFICIENCY.md) | Completion contract / independent check / residual risks |
| 81 | [Нормализация эпизода ошибки и атрибуция этапа возникновения](81_ERROR_EPISODE_NORMALIZATION_AND_STAGE_ATTRIBUTION.md) | Error episode / stage attribution / provenance |
| 82 | [Извлечение проверяемого урока из серии эпизодов ошибок](82_VERIFIED_LESSON_EXTRACTION_FROM_ERROR_EPISODES.md) | Lesson candidate / dependence audit / counterexamples |
| 83 | [Извлечение релевантного опыта ошибок и сопоставление случаев](83_PRIOR_ERROR_EXPERIENCE_RETRIEVAL_AND_CASE_MATCHING.md) | Case retrieval / mechanism match / anti-anchoring |
| 84 | [Проверка границ обобщения урока и защита от регрессии](84_LESSON_GENERALIZATION_BOUNDARY_AND_REGRESSION_GUARD.md) | Applicability envelope / negative transfer / regression |
| 85 | [Предварительная фиксация прогноза последствий действия и калибровка по горизонтам](85_ACTION_CONSEQUENCE_FORECAST_AND_HORIZON_CALIBRATION.md) | Forecast ledger / outcome matching / horizon calibration |
| 86 | [Разложение ошибки прогноза последствий и диагностика причин расхождения](86_CAUSAL_PREDICTION_ERROR_DECOMPOSITION_AND_DIAGNOSIS.md) | Residual decomposition / scenario deviation / competing causes |
| 87 | [Оценка контрфактической модели и контроль идентифицируемости](87_COUNTERFACTUAL_MODEL_EVALUATION_AND_IDENTIFIABILITY_GATES.md) | Estimand / positivity / exchangeability / sensitivity |
| 88 | [Ревизия причинной модели мира и контролируемый допуск изменений](88_CAUSAL_WORLD_MODEL_REVISION_AND_GOVERNED_ADMISSION.md) | Model delta / shadow evaluation / admission / rollback |
| 89 | [Обнаружение кандидатов скрытых факторов по необъяснённым остаткам](89_LATENT_FACTOR_CANDIDATE_DISCOVERY_FROM_UNEXPLAINED_RESIDUALS.md) | Residual structure / latent factor candidates / alternative explanations |
| 90 | [Множество совместимых причинных структур и частичная идентифицируемость](90_CAUSAL_STRUCTURE_EQUIVALENCE_AND_PARTIAL_IDENTIFICATION.md) | Latent confounding / selection / equivalence classes / partial identification |
| 91 | [Выбор различающего наблюдения, измерения или вмешательства](91_DISCRIMINATING_OBSERVATION_AND_INTERVENTION_SELECTION.md) | Targeted experiment design / value of information / safety gates |
| 92 | [Последовательное накопление свидетельств и контроль остановки](92_SEQUENTIAL_EVIDENCE_ACCUMULATION_AND_STOPPING_CONTROL.md) | Adaptive design / anytime-valid inference / stopping rules |
| 93 | [Проверка причинной сопоставимости измерений между средами](93_CAUSAL_MEASUREMENT_COMPARABILITY_ACROSS_ENVIRONMENTS.md) | Measurement invariance / construct comparability / calibration |
| 94 | [Диагностика типа сдвига среды и локализация изменившегося механизма](94_ENVIRONMENT_SHIFT_TYPE_DIAGNOSIS_AND_LOCALIZATION.md) | Dataset shift / measurement / selection / policy / mechanism |
| 95 | [Обнаружение и проверка неоднородности причинных эффектов](95_HETEROGENEOUS_CAUSAL_EFFECT_DISCOVERY_AND_VALIDATION.md) | HTE / effect modification / multiplicity / replication |
| 96 | [Перенос причинной оценки в целевую популяцию](96_TARGET_POPULATION_CAUSAL_EFFECT_TRANSPORT_ESTIMATION.md) | Transportability / target estimand / selection diagrams / weighting |
| 97 | [Многокритериальная модель решения и аудит компромиссов](97_MULTI_CRITERIA_DECISION_MODEL_AND_TRADEOFF_AUDIT.md) | MCDA / Pareto / sensitivity / value tradeoffs |
| 98 | [Устойчивый выбор при неопределённости распределения и модели](98_DISTRIBUTIONALLY_ROBUST_DECISION_UNDER_MODEL_AMBIGUITY.md) | Distributionally robust optimization / ambiguity sets / regret |
| 99 | [Поэтапное обязательство, обратимость и ценность сохранения вариантов](99_STAGED_COMMITMENT_REVERSIBILITY_AND_OPTION_VALUE.md) | Real options / irreversible decisions / staged commitment |
| 100 | [Делегирование решений между ИИ и человеком и обоснованный отказ](100_HUMAN_AI_DECISION_DELEGATION_AND_ABSTENTION.md) | Human-AI collaboration / selective prediction / handoff / reliance |
| 101 | [Обнаружение и проверка незапланированных последствий действий и вмешательств](101_UNPLANNED_CONSEQUENCE_DISCOVERY_AND_VERIFICATION.md) | Unplanned effects / monitoring coverage / causal-status discipline |
| 102 | [Проверка согласованности локальных показателей с системными целями](102_LOCAL_SYSTEM_OBJECTIVE_ALIGNMENT_AND_SUBOPTIMIZATION_AUDIT.md) | Local vs system objectives / proxy gap / cost displacement / suboptimization |
| 103 | [Диагностика противоречий и локализация эпистемического источника несогласованности](103_CONTRADICTION_DIAGNOSIS_AND_EPISTEMIC_SOURCE_LOCALIZATION.md) | Contradiction diagnosis / context alignment / minimal conflict sets / provenance |
| 104 | [Аудит ненаблюдения и обоснованного вывода об отсутствии](104_NON_OBSERVATION_AND_JUSTIFIED_ABSENCE_AUDIT.md) | Non-observation / detection capability / missingness / justified absence |
| 105 | [Карта информационной достижимости и границ наблюдаемости](105_INFORMATION_REACHABILITY_AND_OBSERVABILITY_BOUNDARY_MAP.md) | Information reachability / observability / sensor coverage / conditional access |
| 106 | [Согласование временных шкал и восстановление порядка событий в асинхронных потоках](106_ASYNCHRONOUS_TIME_ALIGNMENT_AND_EVENT_ORDER_RECONSTRUCTION.md) | Clock skew / drift / logical clocks / event ordering / epochs |
| 107 | [Связывание эпизодов в непрерывную модель ситуации через границы и разрывы наблюдения](107_EPISODE_LINKING_AND_SITUATION_CONTINUITY_ACROSS_GAPS.md) | Episode linking / situation continuity / gap handling / correspondence |
| 108 | [Поддержание внутренней модели мира и непрерывное прогнозирование изменений состояния](108_PERSISTENT_WORLD_STATE_MODEL_AND_CONTINUOUS_STATE_FORECASTING.md) | Persistent world state / continuous forecasting / state maintenance |
| 109 | [Адаптивное внимание и распределение вычислительных ресурсов между конкурирующими задачами](109_ADAPTIVE_ATTENTION_AND_COMPUTE_BUDGET_ALLOCATION.md) | Adaptive attention / compute budget / task prioritization / queueing |
| 110 | [Глобальная координация когнитивных процессов и согласование параллельных потоков мышления](110_GLOBAL_COGNITIVE_COORDINATION_AND_PARALLEL_WORKSPACE.md) | Global coordination / parallel workspace / synchronization / handoff |
| 111 | [Наблюдаемость когнитивного процесса и аудит собственного мышления](111_METACOGNITIVE_PROCESS_OBSERVABILITY_AND_SELF_AUDIT.md) | Process observability / self-audit / trace / introspection |
| 112 | [Самомодель системы, реестр возможностей и границы собственной компетенции](112_SELF_MODEL_CAPABILITY_REGISTRY_AND_SYSTEM_BOUNDARIES.md) | Self-model / capability registry / competence boundaries |
| 113 | [Иерархическая атрибуция авторства и сопоставление результата с целью](113_HIERARCHICAL_AGENCY_AND_GOAL_FEEDBACK_ATTRIBUTION.md) | Hierarchical agency / attribution / goal-feedback alignment |
| 114 | [Сохранение намерений, проспективная память и управление деятельностью во времени](114_PERSISTENT_INTENTION_AND_TEMPORAL_ACTIVITY_CONTROL.md) | Prospective memory / persistent intentions / implementation intentions |
| 115 | [Оркестрация временных сценариев, управление ветвями будущего и проверка предсказаний](115_TEMPORAL_SCENARIO_BRANCH_ORCHESTRATION_AND_FUTURE_EVALUATION.md) | Scenario branching / future evaluation / prediction checking |
| 116 | [Обнаружение новизны, исследование неизвестных явлений и управляемое расширение модели мира](116_NOVELTY_DISCOVERY_AND_MODEL_EXTENSION_GOVERNANCE.md) | Novelty detection / exploration / model extension governance |
| 117 | [Двунаправленное заземление символов и понятий, проверка значения и семантическая композиция](117_BIDIRECTIONAL_SYMBOL_CONCEPT_GROUNDING_AND_SEMANTIC_VALIDATION.md) | Symbol grounding / concept validation / semantic composition |
| 118 | [Типизированные сети отношений, вывод с сохранением ограничений и согласованность знаний](118_TYPED_RELATION_NETWORKS_CONSTRAINT_PRESERVING_INFERENCE_AND_KNOWLEDGE_CONSISTENCY.md) | Typed relations / constraint-preserving inference / consistency |
| 119 | [Индуктивное обнаружение правил, контрпримерно-управляемая проверка и управляемый допуск закономерностей](119_INDUCTIVE_RULE_DISCOVERY_COUNTEREXAMPLE_GUIDED_VALIDATION_AND_GOVERNED_ADMISSION.md) | Rule induction / counterexample validation / governed admission |
| 120 | [Метаобобщение: обнаружение метаправил, обучение операторам преобразования знаний и проверка переноса](120_META_RULE_DISCOVERY_METAPROGRAM_INDUCTION_AND_PROJECTABILITY_VALIDATION.md) | Meta-rules / metaprogram induction / projectability validation |
| 121 | [Изобретение новых представлений и проверка смены схемы описания](121_NEW_REPRESENTATION_DISCOVERY_AND_VALIDATION.md) | Representation discovery / schema change / validation |
| 122 | [Обнаружение, формализация и проверка новых операций мышления](122_DISCOVERY_AND_VALIDATION_OF_NEW_THINKING_OPERATORS.md) | Operator discovery / formalization / validation |
| 123 | [Операционализация причинного вопроса и компиляция целевой причинной величины](123_CAUSAL_QUESTION_OPERATIONALIZATION_AND_ESTIMAND_COMPILATION.md) | Causal question / estimand compilation / operationalization |
| 124 | [Приобретение навыков из опыта, проверка переноса и управление жизненным циклом](124_EXPERIENCE_DRIVEN_SKILL_ACQUISITION_AND_LIFECYCLE_VALIDATION.md) | Skill acquisition / transfer validation / lifecycle |
| 125 | [Проверка функциональной достаточности модели мира: состояние, действие и переход](125_WORLD_MODEL_FUNCTIONAL_SUFFICIENCY_AND_STATE_ACTION_TRANSITION_AUDIT.md) | World-model sufficiency / state-action-transition audit |
| 126 | [Пространственно-временное представление мира: геометрия, движение и непрерывность](126_SPATIOTEMPORAL_WORLD_REPRESENTATION_GEOMETRY_MOTION_AND_CONTINUITY.md) | Spatiotemporal representation / geometry / motion / continuity |
| 127 | [Моделирование и проверка возможностей действия относительно агента, объекта и ситуации](127_AGENT_RELATIVE_AFFORDANCE_MODELING_AND_VALIDATION.md) | Affordances / agent-relative capability / validation |
| 128 | [Прогнозирование последствий действий и переходов состояния мира](128_ACTION_CONSEQUENCE_PREDICTION_AND_WORLD_STATE_TRANSITIONS.md) | Action consequences / state transitions / prediction |
| 129 | [Обучение моделей на ошибках прогноза и проверяемое изменение знаний](129_PREDICTION_ERROR_DRIVEN_MODEL_LEARNING_AND_VALIDATION.md) | Prediction-error learning / model revision / validation |
| 163 | [Разделение чувствительности и критерия при обнаружении сигнала в шуме](163_SIGNAL_DETECTION_SENSITIVITY_AND_CRITERION_CONTROL.md) | Signal detection theory / d′ / criterion / ROC / calibration |
| 164 | [Обновление убеждений по свидетельствам с дисциплиной приоров и зависимостей](164_BAYESIAN_BELIEF_UPDATING_WITH_PRIOR_AND_DEPENDENCE_DISCIPLINE.md) | Bayesian updating / likelihood ratio / priors / evidence dependence |
| 165 | [Устойчивость к дезинформации: исправление, повторное воздействие и инокуляция](165_MISINFORMATION_RESISTANCE_CORRECTION_REPEATED_EXPOSURE_AND_INOCULATION.md) | Misinformation / continued influence / illusory truth / inoculation |
| 166 | [Планирование удержания знаний: извлечение, распределение практики и чередование](166_RETENTION_PLANNING_RETRIEVAL_SPACING_AND_INTERLEAVING.md) | Testing effect / spaced repetition / interleaving / retention |
| 167 | [Протоколы ослабления смещений: противоположное рассмотрение, pre-mortem, красная команда и ACH](167_DEBIASING_PROTOCOLS_OPPOSITE_CASE_PREMORTEM_RED_TEAM_AND_ACH.md) | Debiasing / consider-the-opposite / premortem / red team / ACH |
| 168 | [Статистическая гигиена анализа: множественные сравнения, подгонка, HARKing и регрессия к среднему](168_STATISTICAL_HIGIENE_MULTIPLE_COMPARISONS_P_HACKING_HARKING_AND_REGRESSION_TO_MEAN.md) | Multiple comparisons / p-hacking / HARKing / regression to the mean / preregistration |
| 169 | [Экспертное распознавание ситуаций: RPD-цикл, условия достоверности интуиции и её проверка](169_EXPERT_INTUITION_RECOGNITION_PRIMED_DECISION_AND_VALIDITY_CONDITIONS.md) | Recognition-primed decision / intuition validity / feedback / calibration |
| 170 | [Пороговый последовательный выбор: накопление доказательств, границы решений и скорость-точность](170_THRESHOLD_DECISION_ACCUMULATION_SPEED_ACCURACY_AND_BOUNDARY_CONTROL.md) | Drift-diffusion / boundaries / speed-accuracy trade-off / RT / threshold |
| 171 | [Когнитивная разгрузка и трансактивная память: внешнее хранение, доступность и восстанавливаемость](171_COGNITIVE_OFFLOADING_TRANSACTIVE_MEMORY_AND_EXTERNAL_STORAGE_GOVERNANCE.md) | Cognitive offloading / transactive memory / availability / recoverability |
| 172 | [Разделение надёжности и валидности измерения: повторяемость, конструкт и чувствительность](172_RELIABILITY_VERSUS_VALIDITY_MEASUREMENT_QUALITY_CONSTRUCT_AND_SENSITIVITY.md) | Reliability / validity / construct / sensitivity / error budget |
| 173 | [Дросселирование информационного потока: backpressure, нагрузка внимания и управление прерываниями](173_BACKPRESSURE_THROTTLING_ATTENTIONAL_LOAD_AND_INTERRUPTION_CONTROL.md) | Backpressure / throttling / load levels / interruptions / recovery |
| 174 | [Метрологическая прослеживаемость: цепочка сопоставлений, калибровка и происхождение чисел](174_METROLOGICAL_TRACEABILITY_CHAIN_COMPARISONS_CALIBRATION_AND_PROVENANCE.md) | Traceability / calibration chain / uncertainty / reference hierarchy |
| 175 | [Информационная релевантность: меры, информационный след и выборка в информационном поиске](175_INFORMATION_RELEVANCE_MEASURES_INFORMATION_SCENT_AND_SEARCH_SAMPLING.md) | Relevance / information scent / precision-recall / coverage / stopping |
| 177 | [Контекстуальная реконструкция эпизодической памяти и навигация по понятиям, событиям и контекстам](177_CONTEXTUAL_EPISODIC_MEMORY_RECONSTRUCTION_AND_CONCEPT_EVENT_CONTEXT_NAVIGATION.md) | Contextual episodic memory / concepts–events–contexts / source-grounded reconstruction |
| 178 | [Консолидация памяти, обнаружение повторяющихся структур и образование проверяемых понятий](178_MEMORY_CONSOLIDATION_RECURRING_STRUCTURE_DISCOVERY_AND_VERIFIABLE_CONCEPT_FORMATION.md) | Memory consolidation / replay / recurrence / exemplars / prototypes / rules / exceptions |
| 179 | [Иерархическое построение понятий, категорий и структур знаний](179_HIERARCHICAL_CONCEPT_CATEGORY_AND_KNOWLEDGE_STRUCTURE_BUILDING.md) | Concept formation / hierarchical categories / typed relations / compositional knowledge / structural analogy |
| 180 | [Структурное сопоставление аналогий и контролируемый перенос отношений](180_STRUCTURAL_ANALOGY_MAPPING_AND_CONTROLLED_RELATION_TRANSFER.md) | Structure mapping / relational correspondence / disanalogy / transfer candidates / scientific analogy |
| 181 | [Аудит проверяемости гипотезы и готовности экспериментального протокола](181_EXPERIMENT_PROTOCOL_FALSIFIABILITY_AND_READINESS_AUDIT.md) | Falsifiability / protocol audit / preregistration integrity / measurable predictions / human review gate |
| 182 | [Неизменяемая история эксперимента и происхождение данных](182_APPEND_ONLY_EXPERIMENTAL_EVENT_HISTORY_AND_EVIDENCE_LINEAGE.md) | Append-only event history / raw artifact provenance / deviations / corrections / hash-chain integrity / dependent-knowledge review |
| 183 | [Конечный автомат экспериментального процесса и проверка последовательности событий](183_EXPERIMENTAL_LIFECYCLE_STATE_MACHINE_AND_EVENT_SEQUENCE_VALIDATION.md) | Deterministic replay / protocol freeze / scoped authorization evidence / run lifecycle / analysis and review prerequisites / structured violations |
| 184 | [Проверка байтовой целостности и происхождения экспериментальных артефактов](184_ARTIFACT_BYTE_INTEGRITY_AND_PROVENANCE_VERIFICATION.md) | Confined local locator resolution / streaming SHA-256 and byte-length verification / raw capture context / derived artifact lineage / AL-195-A41 graph reuse |
| 185 | [Формирование переносимого исследовательского объекта и пакета воспроизводимости](185_PORTABLE_RESEARCH_OBJECT_PACKAGING_AND_REPRODUCIBILITY_BUNDLE.md) | BagIt 1.0 / RO-Crate 1.2 / pinned event head / portable evidence bundle / standalone package fixity / explicit completeness status |
| 186 | [Фиксация вычислительной среды и независимое воспроизведение](186_COMPUTATIONAL_ENVIRONMENT_CAPTURE_AND_INDEPENDENT_REPRODUCTION.md) | environment manifests / workflow & execution provenance / replay plans / independence assessment / uncertainty-aware comparison |
| 187 | [Сравнительная нейрофункциональная архитектура: распределённые контуры и координация единого разума](../architecture/00AR-04_AL-AR04-244_COMPARATIVE_NEUROFUNCTIONAL_ARCHITECTURE_DISTRIBUTED_CIRCUITS_AND_GLOBAL_COORDINATION.md) | distributed circuits / local autonomy with central coordination / hippocampal context / insect vector navigation / corvid cognition / global workspace |

## Базовый контур

[00 MVP](00_MVP_CYCLE.md) · [01 Леммы](01_INPUT_AND_LEMMAS.md) · [03 Pipeline](03_REASONING_PIPELINE.md) · [04 Решение](04_DECISION_AND_OUTPUT.md) · [08 Антипаттерны](08_ANTIPATTERNS.md)

Архитектурные спецификации:
- [AL-AR04-115 — мультимодальная привязка и разделение источников](../architecture/00AR-04_AL-AR04-115_UNIFIED_MULTISENSORY_CAUSAL_BINDING_RELIABILITY_WEIGHTED_INTEGRATION_AND_SOURCE_SEGREGATION_GOVERNANCE.md).
- [AL-AR04-116 — идентичность сущности через окклюзию и временные разрывы](../architecture/00AR-04_AL-AR04-116_PERSISTENT_ENTITY_CORRESPONDENCE_ACROSS_PERCEPTUAL_GAPS_OCCLUSION_AND_REAPPEARANCE.md).
- [AL-AR04-117 — обнаружение ассоциативных связей и оценка временной contingency](../architecture/00AR-04_AL-AR04-117_EXPERIENCE_BASED_ASSOCIATIVE_LINK_DISCOVERY_AND_TEMPORAL_CONTINGENCY_ESTIMATION.md).
- [AL-AR04-118 — извлечение памяти по частичному ключу и проверенное восстановление](../architecture/00AR-04_AL-AR04-118_PARTIAL_CUE_RETRIEVAL_PATTERN_COMPLETION_AND_MEMORY_CANDIDATE_VERIFICATION.md).
- [AL-AR04-119 — обнаружение повторяющихся последовательностей и формирование chunks](../architecture/00AR-04_AL-AR04-119_REPEATED_SEQUENCE_DISCOVERY_BOUNDARY_EVALUATION_AND_HIERARCHICAL_CHUNK_FORMATION.md).
- [AL-AR04-120 — параметризация инвариантов, типизированные слоты и проверенная конкретизация](../architecture/00AR-04_AL-AR04-120_VALIDATED_INVARIANT_PARAMETERIZATION_TYPED_SLOT_BINDING_AND_CONSTRAINT_PRESERVING_INSTANTIATION.md).
- [AL-AR04-121 — композиция навыков и проверка контрактов](../architecture/00AR-04_AL-AR04-121_COMPOSITIONAL_SKILL_EXECUTION_CONTRACT_VERIFICATION_GOVERNANCE.md).

Аудит каталога и AL-AR04-121: [2026-12-15](../architecture/00AR-04_ALGORITHM_CATALOG_AUDIT_2026-12-15.md).

Наука: [sources/04](../sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md) · [ключевые научные источники](../sources/01_KEY_SCIENTIFIC_SOURCES.md)

---

## Правила каталога (расширение 2026-12-15)

Аудит v2.0 зафиксировал три системных расхождения в оформлении (N-10, N-11, N-09). Ниже — правила, которые применяются к новым рецептам и не требуют переписывания существующих. Существующие файлы сохраняются; при следующей содержательной правке они приводятся к правилам.

### Шаблон разделов рецепта

Обязательный минимум для нового рецепта:

1. Заголовок и метаданные: версия, статус зрелости, дата, основание.
2. Назначение и граница ответственности (чем рецепт не является).
3. Входы: предусловия, обязательные и необязательные данные.
4. Выходы: структуры и поля записи.
5. Пошаговый алгоритм с проверяемыми действиями.
6. Ошибки, ограничения, условия отказа.
7. Связи: какие рецепты вызывает и кто вызывает его.
8. Уровень зрелости и что не проверено.

Допустимые синонимы заголовков: «Входные данные» = «Входы»; «Алгоритм исполнения» = «Последовательность выполнения» = «Пошаговый алгоритм». Различие формулировок не является дефектом, если все восемь блоков присутствуют. Отсутствие блока — дефект.

### Поле статуса

Каноническая формулировка — **«Статус зрелости»**. Форма «Статус» в рецептах 89–100 и 105 считается эквивалентной и не переименовывается задним числом. Значение уровня (L0–L4) указывается явно; отсутствие уровня равно L0 («описание, не исполнялось»).

### Схема EXP-ID

Действует с 2026-12-15:

| Тип программы | Схема | Пример |
|---|---|---|
| Практический рецепт `NN` | `EXP-P-NN-KK` | `EXP-P-103-01` |
| Архитектурная спецификация `AL-AR04-NNN` | `EXP-AR04-NNN-KK` | `EXP-AR04-103-01` |
| Историческая программа без префикса | `EXP-NN-KK` + обязательная обратная ссылка на файл | `EXP-103-01` (только внутри своего документа) |

Причина: 130 идентификаторов `EXP-*` используются более чем в одном файле, поэтому `EXP-103-01` неоднозначен. Новые идентификаторы назначаются только по новой схеме. Массовое переименование существующих 130 ID не выполнялось — это отдельное решение владельца, зафиксированное как открытое в `22_EXTENSION_CLOSURE_LOG.md`.

### Маршрутизация

Из ядра пути к рецептам ведут:

- `00_MVP_CYCLE.md` — таблица шагов MVP → рецепты, шаг 6a;
- `03_REASONING_PIPELINE.md` — таблица этапов → рецепты;
- `15_UNIFIED_COGNITIVE_CYCLE.md` — таблица фаз такта → рецепты;
- `13_MODULAR_ROUTING_AND_ACTION_SELECTION.md` §2a — единый реестр процессоров.

Рецепт без входящей ссылки из этих четырёх мест считается недостижимым из исполнения, даже если он присутствует в каталоге.

