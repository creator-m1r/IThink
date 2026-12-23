# Thalamus — реестр и маршрутизация внутренних процедур

**Функция:** единый реестр возможностей (`ProcedureRegistry`), обёртка процедур (`CallbackProcedure`) и каталог встроенных внутренних процедур (`InternalProcedureCatalog`). Регистрация возможности не означает её проверенности или полномочия действовать.

## Код

- [`ProcedureRegistry.php`](../../../AGI_php/src/Brain/Thalamus/ProcedureRegistry.php)
- [`CallbackProcedure.php`](../../../AGI_php/src/Brain/Thalamus/CallbackProcedure.php)
- [`InternalProcedureCatalog.php`](../../../AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php)

## Процедуры

`core.interpret`, `analysis.operations_research`, `knowledge.essence_classify`, `knowledge.graph_rings`, `learning.corpus_partition`, `knowledge.candidate_package_validate`, `knowledge.sql_snapshot_scan`, `knowledge.sql_snapshot_stage`, `temporal.event_envelope`, `temporal.order_resolve`, `temporal.gap_conflict_analyze`, `temporal.state_hypotheses`, `temporal.compare_hypotheses`, `planning.knowledge_gap_questions`, `executive.depth_budget`, `memory.shelf_classify`, `values.evaluate_rules`, `temporal.knowledge_infer`, `frontal.purpose_roles`, `cerebellum.expression_eval`, `frontal.dynamics_scene`, `frontal.abduction`, `frontal.reflect_lines`, `memory.teacher_self_check`, `frontal.hypothesis_loop`, `frontal.counterfactual_experiment`, `frontal.self_model`, `frontal.global_workspace`, `cerebellum.experiment_design`, `temporal.snapshot_reason`, `temporal.resolve_ambiguity`, `temporal.symbolic_dialogue`, `cerebellum.quantity_extract`, `cerebellum.method_library`, `cerebellum.method_determinize`, `cerebellum.section_properties`, `cerebellum.spring_solver`, `cerebellum.bearing_life`, `cerebellum.thermal_stress`, `cerebellum.buckling_solver`, `cerebellum.fatigue_solver`, `cerebellum.beam_mode`, `cerebellum.weld_joint`, `cerebellum.key_joint`, `cerebellum.isolation_solver`, `cerebellum.bolt_joint`, `cerebellum.gear_solver`, `cerebellum.contact_stress`, `cerebellum.profile_picker`, `cerebellum.stress_concentration`, `cerebellum.elastic_foundation_beam`, `cerebellum.dense_matrix`, `cerebellum.robustness_sweep`, `cerebellum.tolerance_chain`, `cerebellum.dimensions_check`, `cerebellum.dimensions_audit`.

Общая спецификация: [UNIFIED_BRAIN_CAPABILITY_RUNTIME.md](../Brainstem/UNIFIED_BRAIN_CAPABILITY_RUNTIME.md).

## Связанные базовые файлы ядра

- [Router.php](../../../AGI_php/src/Router.php), [ProcessorExecution.php](../../../AGI_php/src/ProcessorExecution.php), [Workspace.php](../../../AGI_php/src/Workspace.php).
