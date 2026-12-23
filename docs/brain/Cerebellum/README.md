# Cerebellum — точное процедурное исполнение

**Функция:** пассивный скан SQL-снимка, детерминированное построение конвертов кандидатов строк/операций без исполнения SQL, калибровка надёжности процедур по явным счётчикам опыта, точные вычисления и самостоятельные инженерные решатели механики. Эти компоненты обеспечивают точность и повторяемость процедурных шагов; они не владеют памятью.

## Код

- [`SqlKnowledgeScanner.php`](../../../AGI_php/src/Brain/Cerebellum/SqlKnowledgeScanner.php) — процедуры `knowledge.sql_snapshot_scan`, `knowledge.sql_snapshot_stage`.
- [`SqlRowCandidateFactory.php`](../../../AGI_php/src/Brain/Cerebellum/SqlRowCandidateFactory.php)
- [`SqlOperationCandidateFactory.php`](../../../AGI_php/src/Brain/Cerebellum/SqlOperationCandidateFactory.php)
- [`SelfReliabilityCalibrator.php`](../../../AGI_php/src/Brain/Cerebellum/SelfReliabilityCalibrator.php) — процедура `cerebellum.self_reliability`.
- [`ExactFractionCalculator.php`](../../../AGI_php/src/Brain/Cerebellum/ExactFractionCalculator.php) — процедура `cerebellum.exact_fraction`.
- [`EvaluationRunComparator.php`](../../../AGI_php/src/Brain/Cerebellum/EvaluationRunComparator.php) — процедура `cerebellum.quality_compare`.
- [`ContractShapeValidator.php`](../../../AGI_php/src/Brain/Cerebellum/ContractShapeValidator.php) — процедура `cerebellum.contract_validate`.
- [`ExpressionEvaluator.php`](../../../AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php) — процедура `cerebellum.expression_eval`.
- [`ExperimentDesignEngine.php`](../../../AGI_php/src/Brain/Cerebellum/ExperimentDesignEngine.php) — процедура `cerebellum.experiment_design`.
- [`QuantityExtractor.php`](../../../AGI_php/src/Brain/Cerebellum/QuantityExtractor.php) — процедура `cerebellum.quantity_extract`.
- [`EngineeringMethodLibrary.php`](../../../AGI_php/src/Brain/Cerebellum/EngineeringMethodLibrary.php) — процедура `cerebellum.method_library`.
- [`EngineeringMethodDeterminizer.php`](../../../AGI_php/src/Brain/Cerebellum/EngineeringMethodDeterminizer.php) — процедура `cerebellum.method_determinize`.
- [`SectionPropertiesSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SectionPropertiesSolver.php) — процедура `cerebellum.section_properties`.
- [`SpringSolver.php`](../../../AGI_php/src/Brain/Cerebellum/SpringSolver.php) — процедура `cerebellum.spring_solver`.
- [`BearingLifeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BearingLifeSolver.php) — процедура `cerebellum.bearing_life`.
- [`ThermalStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ThermalStressSolver.php) — процедура `cerebellum.thermal_stress`.
- [`BucklingSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BucklingSolver.php) — процедура `cerebellum.buckling_solver`.
- [`FatigueSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FatigueSolver.php) — процедура `cerebellum.fatigue_solver`.
- [`BeamModeSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BeamModeSolver.php) — процедура `cerebellum.beam_mode`.
- [`WeldJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/WeldJointSolver.php) — процедура `cerebellum.weld_joint`.
- [`KeyJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/KeyJointSolver.php) — процедура `cerebellum.key_joint`.
- [`IsolationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/IsolationSolver.php) — процедура `cerebellum.isolation_solver`.
- [`BoltJointSolver.php`](../../../AGI_php/src/Brain/Cerebellum/BoltJointSolver.php) — процедура `cerebellum.bolt_joint`.
- [`GearSolver.php`](../../../AGI_php/src/Brain/Cerebellum/GearSolver.php) — процедура `cerebellum.gear_solver`.
- [`ContactStressSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ContactStressSolver.php) — процедура `cerebellum.contact_stress`.
- [`ProfilePickerSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ProfilePickerSolver.php) — процедура `cerebellum.profile_picker`.
- [`StressConcentrationSolver.php`](../../../AGI_php/src/Brain/Cerebellum/StressConcentrationSolver.php) — процедура `cerebellum.stress_concentration`.
- [`ElasticFoundationBeamSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ElasticFoundationBeamSolver.php) — процедура `cerebellum.elastic_foundation_beam`.
- [`DenseMatrix.php`](../../../AGI_php/src/Brain/Cerebellum/DenseMatrix.php) — процедура `cerebellum.dense_matrix`.
- [`RobustSensitivitySweep.php`](../../../AGI_php/src/Brain/Cerebellum/RobustSensitivitySweep.php) — процедура `cerebellum.robustness_sweep`.
- [`ToleranceChainSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ToleranceChainSolver.php) — процедура `cerebellum.tolerance_chain`.
- [`DimensionsSolver.php`](../../../AGI_php/src/Brain/Cerebellum/DimensionsSolver.php) — процедура `cerebellum.dimensions_check`.
- [`FullDimensionsSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FullDimensionsSolver.php) — процедура `cerebellum.dimensions_audit`.
- [`GmpRational.php`](../../../AGI_php/src/Brain/Cerebellum/GmpRational.php), [`SymbolicPolynomial.php`](../../../AGI_php/src/Brain/Cerebellum/SymbolicPolynomial.php), [`ExactExpressionAlgebra.php`](../../../AGI_php/src/Brain/Cerebellum/ExactExpressionAlgebra.php) — процедура `cerebellum.symbolic_algebra`.
- [`PropositionalLogicSolver.php`](../../../AGI_php/src/Brain/Cerebellum/PropositionalLogicSolver.php) — процедура `cerebellum.propositional_logic`.
- [`ExactLinearAlgebraSolver.php`](../../../AGI_php/src/Brain/Cerebellum/ExactLinearAlgebraSolver.php) — процедура `cerebellum.exact_linear_algebra`.
- [`FormalConjectureSolver.php`](../../../AGI_php/src/Brain/Cerebellum/FormalConjectureSolver.php) — процедура `cerebellum.formal_conjecture`.
- [`FormulaAlgebra.php`](../../../AGI_php/src/Brain/Cerebellum/FormulaAlgebra.php) — процедура `cerebellum.formula_algebra`.

## Спецификации и проверка

- [Ручной и PHP-алгоритм SQL-снимков](../Hippocampus/RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md)
- [Спецификация SQL-адаптера](../Hippocampus/MIR_WEB_SQL_SNAPSHOT_ADAPTER_SPEC.md)
- [Калибровка надёжности по опыту](SELF_RELIABILITY_CALIBRATION.md)
- [Точная рациональная арифметика](EXACT_FRACTION_ARITHMETIC.md)
- [Сравнение отчётов проверки](EVALUATION_RUN_COMPARISON.md)
- [Проверка контракта данных](CONTRACT_SHAPE_VALIDATION.md)
- [Безопасное вычисление арифметических формул](EXPRESSION_EVALUATION.md)
- [Планирование опытов и анализ измерений](EXPERIMENT_DESIGN.md)
- [Извлечение величин и проверка единиц](QUANTITY_EXTRACTION.md)
- [Библиотека инженерных методов](ENGINEERING_METHOD_LIBRARY.md)
- [Детерминирование метода и размерность](METHOD_DETERMINIZATION.md)
- [EXP-123 — проверка извлечения величин, методов и детерминирования](EXP-123_QUANTITY_METHOD_DETERMINIZE_VALIDATION.md)
- [Геометрические характеристики сечений](SECTION_PROPERTIES.md)
- [Винтовая пружина](SPRING_SOLVER.md)
- [Подшипник качения](BEARING_LIFE.md)
- [Температурные напряжения стержня](THERMAL_STRESS.md)
- [Устойчивость одиночного стержня](BUCKLING_SOLVER.md)
- [Усталость вала](FATIGUE_SOLVER.md)
- [Первая частота изгибных колебаний балки](BEAM_MODE.md)
- [Сварной угловой шов](WELD_JOINT.md)
- [Шпоночное соединение](KEY_JOINT.md)
- [Виброизоляция машины](ISOLATION_SOLVER.md)
- [Болтовое соединение](BOLT_JOINT.md)
- [Прямозубая цилиндрическая передача](GEAR_SOLVER.md)
- [Контактные напряжения Герца](CONTACT_STRESS.md)
- [EXP-124 — проверка инженерных решателей механики](EXP-124_ENGINEERING_SOLVERS_VALIDATION.md)
- [Выбор сортаментного профиля](PROFILE_PICKER.md)
- [Концентраторы напряжений и запас усталости по ГОСТ 25.504](STRESS_CONCENTRATION.md)
- [Балка на упругом основании](ELASTIC_FOUNDATION_BEAM.md)
- [Плотная матрица: Холецкий, QR, первая частота](DENSE_MATRIX.md)
- [Чувствительность и запас устойчивости](ROBUSTNESS_SWEEP.md)
- [EXP-125 — проверка инженерного ядра](EXP-125_ENGINEERING_CORE_VALIDATION.md)
- [Размерная цепь 1D, извлечение цепей сборки и подбор посадок](TOLERANCE_CHAIN.md)
- [EXP-126 — проверка размерной цепи и подбора посадок](EXP-126_TOLERANCE_CHAIN_VALIDATION.md)
- [Базовая проверка размерностей выражений](DIMENSIONS.md)
- [Полный SI-размерный анализ и аудит доменов](FULL_DIMENSIONS.md)
- [EXP-127 — проверка размерного анализа](EXP-127_DIMENSIONS_VALIDATION.md)
- [Логика высказываний: разбор, таблицы истинности и следование](PROPOSITIONAL_LOGIC.md)
- [Точная рациональная арифметика, многочлены и символическая алгебра](EXACT_SYMBOLIC_ALGEBRA.md)
- [Точная линейная алгебра над рациональными дробями](EXACT_LINEAR_ALGEBRA.md)
- [Проверка математических утверждений: proved / refuted / open](FORMAL_CONJECTURE.md)
- [EXP-128 — проверка формальной математики](EXP-128_FORMAL_MATH_VALIDATION.md)
- [Алгебраические формулы: дерево, запись, вывод неизвестного, MathML и многочлены](FORMULA_ALGEBRA.md)
- [EXP-129 — проверка алгебры формул](EXP-129_FORMULA_ALGEBRA_VALIDATION.md)
- CLI: [`AGI_php/bin/sql-knowledge-scan.php`](../../../AGI_php/bin/sql-knowledge-scan.php), [`AGI_php/bin/sql-knowledge-import.php`](../../../AGI_php/bin/sql-knowledge-import.php)
- Тесты: `sql_statement_lexer.php`, `sql_create_table_parser.php`, `sql_insert_parser.php`, `sql_update_parser.php`, `sql_row_candidate_factory.php`, `sql_operation_candidate_factory.php`, `calibration_and_decision_capabilities.php`, `perception_fraction_transform_capabilities.php`, `council_quality_impasse_intuition_capabilities.php`, `contract_consent_shapecore_chain_capabilities.php`, `expression_purpose_inference_dynamics_capabilities.php`, `counterfactual_selfmode_workspace_design_capabilities.php`, `engineering_methods_capabilities.php`, `engineering_mechanics_capabilities.php`, `engineering_core_capabilities.php`, `tolerance_chain_capabilities.php`, `dimensions_capabilities.php`, `formal_mathematics_capabilities.php`, `formula_algebra_capabilities.php`

## Связанные базовые файлы ядра

- [ProcessorExecution.php](../../../AGI_php/src/ProcessorExecution.php), [OperationsResearch.php](../../../AGI_php/src/OperationsResearch.php), [RcpspScheduleVerifier.php](../../../AGI_php/src/RcpspScheduleVerifier.php).
