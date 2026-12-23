# FrontalLobe — исполнительный контур

**Функция:** постановка вопросов по пробелам знания, планирование исследовательских запросов, распределение бюджета глубины, причинные и контрфактические рассуждения, ворота готовности прототипа и свёртка суперпозиции.

## Код

- [`KnowledgeGapQuestionPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/KnowledgeGapQuestionPlanner.php) — процедура `planning.knowledge_gap_questions`.
- [`AdaptiveDepthBudget.php`](../../../AGI_php/src/Brain/FrontalLobe/AdaptiveDepthBudget.php) — процедура `executive.depth_budget`.
- [`MechanismChainReasoner.php`](../../../AGI_php/src/Brain/FrontalLobe/MechanismChainReasoner.php) — процедура `frontal.mechanism_chain`.
- [`CounterfactualPartRemoval.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualPartRemoval.php) — процедура `frontal.counterfactual_removal`.
- [`PrototypeReadinessGate.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeReadinessGate.php) — процедура `frontal.proto_readiness`.
- [`SuperpositionCollapseEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SuperpositionCollapseEngine.php) — процедура `frontal.superposition_collapse`.
- [`PrototypeMutationOperator.php`](../../../AGI_php/src/Brain/FrontalLobe/PrototypeMutationOperator.php) — процедура `frontal.proto_mutate`.
- [`EpistemicCalibrationEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/EpistemicCalibrationEngine.php) — процедура `frontal.epistemic_calibrate`.
- [`DecisionAuthorityEvaluator.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionAuthorityEvaluator.php) — процедура `frontal.decision_authority`.
- [`WeaknessRemedyAnalyzer.php`](../../../AGI_php/src/Brain/FrontalLobe/WeaknessRemedyAnalyzer.php) — процедура `frontal.weakness_remedies`.
- [`HypothesisMetaReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisMetaReviewer.php) — процедура `frontal.hypothesis_meta_review`.
- [`TaskPlanParser.php`](../../../AGI_php/src/Brain/FrontalLobe/TaskPlanParser.php) — процедура `frontal.task_plan`.
- [`DecisionRevisionPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionRevisionPlanner.php) — процедура `frontal.decision_revision_plan`.
- [`CreativeTransformPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/CreativeTransformPlanner.php) — процедура `frontal.creative_transform`.
- [`InnerCouncilReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/InnerCouncilReviewer.php) — процедура `frontal.inner_council_review`.
- [`ImpasseResolutionEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ImpasseResolutionEngine.php) — процедура `frontal.impasse_resolve`.
- [`QuestionHintRanker.php`](../../../AGI_php/src/Brain/FrontalLobe/QuestionHintRanker.php) — процедура `frontal.intuition_rank`.
- [`AlgorithmChainEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/AlgorithmChainEngine.php) — процедура `frontal.algorithm_chain` (валидация/реестр), PHP-исполнение через `run()`.
- [`PurposeRoleMatcher.php`](../../../AGI_php/src/Brain/FrontalLobe/PurposeRoleMatcher.php) — процедура `frontal.purpose_roles`.
- [`DynamicsSceneSimulator.php`](../../../AGI_php/src/Brain/FrontalLobe/DynamicsSceneSimulator.php) — процедура `frontal.dynamics_scene`.
- [`AbductiveExplanationEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/AbductiveExplanationEngine.php) — процедура `frontal.abduction`.
- [`ReflectionLineEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ReflectionLineEngine.php) — процедура `frontal.reflect_lines`.
- [`HypothesisLoopEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/HypothesisLoopEngine.php) — процедура `frontal.hypothesis_loop`.
- [`CounterfactualExperimentEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/CounterfactualExperimentEngine.php) — процедура `frontal.counterfactual_experiment`.
- [`SelfModelEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/SelfModelEngine.php) — процедура `frontal.self_model`.
- [`GlobalWorkspaceAttention.php`](../../../AGI_php/src/Brain/FrontalLobe/GlobalWorkspaceAttention.php) — процедура `frontal.global_workspace`.

## Спецификации

- [Планирование вопросов по пробелам знания](KNOWLEDGE_GAP_QUESTION_PLANNING.md)
- [Адаптивный бюджет глубины](ADAPTIVE_DEPTH_BUDGET.md)
- [Цепь механизма](MECHANISM_CHAIN_REASONING.md)
- [Удаление части (контрфакт)](COUNTERFACTUAL_PART_REMOVAL.md)
- [Ворота готовности прототипа](PROTOTYPE_READINESS_GATE.md)
- [Свёртка суперпозиции прототипов](SUPERPOSITION_COLLAPSE.md)
- [Оператор мутации прототипов](PROTOTYPE_MUTATION_OPERATOR.md)
- [Эпистемическая калибровка](EPISTEMIC_CALIBRATION.md)
- [Полномочия решения](DECISION_AUTHORITY.md)
- [Слабые места и средства](WEAKNESS_REMEDY_ANALYSIS.md)
- [Метарассмотр гипотезы](HYPOTHESIS_META_REVIEW.md)
- [Разбор задачи в план](TASK_PLAN_PARSING.md)
- [Планирование пересмотра решений](DECISION_REVISION_PLANNING.md)
- [Творческий трансформ](CREATIVE_TRANSFORM.md)
- [Внутренний совет](INNER_COUNCIL_REVIEW.md)
- [Разрешение тупиков](IMPASSE_RESOLUTION.md)
- [Ранжирование догадки](INTUITION_RANKING.md)
- [Цепочка алгоритмов](ALGORITHM_CHAIN_ENGINE.md)
- [Сопоставление назначений по ролям](PURPOSE_ROLE_MATCHING.md)
- [Динамическая сцена](DYNAMICS_SCENE_SIMULATION.md)
- [Абдукция и различающая проверка](ABDUCTIVE_EXPLANATION.md)
- [Линии размышления](REFLECTION_LINES.md)
- [Свободный контур гипотез](HYPOTHESIS_LOOP.md)
- [Контрфактические опыты](COUNTERFACTUAL_EXPERIMENTS.md)
- [Самомодель по опыту и навыкам](SELF_MODEL.md)
- [Глобальное рабочее пространство](GLOBAL_WORKSPACE_ATTENTION.md)
- [EXP-112 — структурные и прототипные возможности](EXP-112_STRUCTURAL_AND_PROTOTYPE_VALIDATION.md)
- [EXP-113 — мутация, калибровка и полномочия решения](EXP-113_CALIBRATION_AND_DECISION_VALIDATION.md)
- [EXP-114 — аналогия, слабые места, метарассмотр и связывание слотов](EXP-114_ANALOGY_WEAKNESS_META_BIND_VALIDATION.md)
- [EXP-115 — планирование, мотивы, согласованность и пересмотр](EXP-115_PLANNING_MOTIVE_CONSISTENCY_REVISION_VALIDATION.md)
- [EXP-116 — восприятие, дроби и трансформ](EXP-116_PERCEPTION_FRACTION_TRANSFORM_VALIDATION.md)
- [EXP-117 — совет, сравнение отчётов, тупики и догадка](EXP-117_COUNCIL_QUALITY_IMPASSE_INTUITION_VALIDATION.md)
- [EXP-118 — контракты, согласие, ядро форм и цепочка](EXP-118_CONTRACT_CONSENT_SHAPECORE_CHAIN_VALIDATION.md)
- [EXP-119 — формулы, назначения, вывод знаний и динамика](EXP-119_EXPRESSION_PURPOSE_INFERENCE_DYNAMICS_VALIDATION.md)
- [EXP-120 — абдукция, размышление, самопроверка учителя и гипотезы](EXP-120_ABDUCTION_REFLECTION_TEACHER_HYPOTHESIS_VALIDATION.md)
- [EXP-121 — контрфактические опыты, самомодель, рабочее пространство и планирование опытов](EXP-121_COUNTERFACTUAL_SELFMODEL_WORKSPACE_DESIGN_VALIDATION.md)
- Тесты: `php AGI_php/tests/extended_brain_capabilities.php`, `php AGI_php/tests/structural_and_prototype_capabilities.php`, `php AGI_php/tests/calibration_and_decision_capabilities.php`, `php AGI_php/tests/analogy_weakness_review_bind_capabilities.php`, `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`, `php AGI_php/tests/perception_fraction_transform_capabilities.php`, `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`, `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`, `php AGI_php/tests/expression_purpose_inference_dynamics_capabilities.php`, `php AGI_php/tests/abduction_reflection_teacher_hypothesis_capabilities.php`, `php AGI_php/tests/counterfactual_selfmode_workspace_design_capabilities.php`

## Базовые спецификации IThink

- [04. Принятие решения и выдача результата](../../human-thought-algorithms/04_DECISION_AND_OUTPUT.md)
- [09. Рабочая память и когнитивная нагрузка](../../human-thought-algorithms/09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md)
- [13. Модульная маршрутизация и выбор действия](../../human-thought-algorithms/13_MODULAR_ROUTING_AND_ACTION_SELECTION.md)

## Связанные базовые файлы ядра

- [GoalStack.php](../../../AGI_php/src/GoalStack.php), [ConfidenceAssessor.php](../../../AGI_php/src/ConfidenceAssessor.php), [ConflictAnalyzer.php](../../../AGI_php/src/ConflictAnalyzer.php).
- [OperationsResearch.php](../../../AGI_php/src/OperationsResearch.php), [OperationsResearchHandler.php](../../../AGI_php/src/OperationsResearchHandler.php).
