-- Инженерия: связи проектного цикла и причины результатов расчёта, испытания,
-- отказа и инженерного изменения. Все понятия созданы в предыдущих файлах ветви.
-- Метка строк — source = 'world:engineering/130'. Сведения: ГОСТ 15.016-2016,
-- ГОСТ Р 57193-2016, ISO/IEC/IEEE 15288:2015 и учебники по проектированию,
-- надёжности и испытаниям.

DELETE FROM rita_relation WHERE source = 'world:engineering/130';
DELETE FROM rita_event WHERE source = 'world:engineering/130';
DELETE FROM rita_causal WHERE source = 'world:engineering/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:technical_assignment', 'has_part', 'obj:engineering_requirement', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_assignment', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_requirement', 'part_of', 'obj:technical_specification', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_requirement', 'used_for', 'act:test', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_specification', 'part_of', 'obj:project', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:design_solution', 'part_of', 'obj:project', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:design_solution', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:design_alternative', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_system', 'has_part', 'obj:technical_subsystem', 1, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_system', 'has_part', 'obj:technical_interface', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_subsystem', 'part_of', 'obj:technical_system', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_interface', 'part_of', 'obj:technical_system', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_mockup', 'part_of', 'obj:product_life_cycle', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_mockup', 'used_for', 'act:test', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_simulation', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_verification', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_validation', 'used_for', 'act:test', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:acceptance_test', 'part_of', 'obj:product_life_cycle', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:qualification_test', 'part_of', 'obj:product_life_cycle', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_diagnostics', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:failure_mode', 'part_of', 'obj:technical_failure', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:risk_analysis_engineering', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:safety_requirement', 'part_of', 'obj:engineering_requirement', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:requirements_traceability', 'has_part', 'obj:engineering_requirement', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_iteration', 'used_for', 'act:design', NULL, 1, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_change', 'part_of', 'obj:product_life_cycle', NULL, 3, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_report', 'part_of', 'obj:project', NULL, 2, 'kb', 'world:engineering/130', 'kb'),
  ('obj:engineering_metric', 'used_for', 'act:compare', NULL, 3, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_system', 'has_quality', 'obj:technical_reliability', NULL, 5, 'kb', 'world:engineering/130', 'kb'),
  ('obj:technical_system', 'has_quality', 'obj:maintainability', NULL, 6, 'kb', 'world:engineering/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:engineering_requirements_defined', 'obj:engineering_requirement', 'pl', 'формулировать/сформулировать', '', 0, NULL, 'world:engineering/130'),
  ('ev:design_solution_selected', 'obj:design_solution', 'sg', 'выбираться/выбраться', '', 0, NULL, 'world:engineering/130'),
  ('ev:load_applied', 'obj:load', 'sg', 'прикладываться/приложиться', '', 0, NULL, 'world:engineering/130'),
  ('ev:mechanical_stress_increases', 'obj:stress_mech', 'sg', 'возрастать/возрасти', '', 0, NULL, 'world:engineering/130'),
  ('ev:deformation_occurs', 'obj:deformation', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:engineering/130'),
  ('ev:calculation_performed', 'obj:calculation', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:engineering/130'),
  ('ev:simulation_runs', 'obj:engineering_simulation', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:engineering/130'),
  ('ev:mockup_tested', 'obj:engineering_mockup', 'sg', 'проверяться', '', 0, NULL, 'world:engineering/130'),
  ('ev:failure_detected', 'obj:technical_failure', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:engineering/130'),
  ('ev:diagnostics_performed', 'obj:technical_diagnostics', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:engineering/130'),
  ('ev:engineering_change_made', 'obj:engineering_change', 'sg', 'вноситься/внести', '', 0, NULL, 'world:engineering/130'),
  ('ev:reliability_improves', 'obj:technical_reliability', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:engineering/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:engineering_requirements_defined', 'ev:design_solution_selected', 1, 'world:engineering/130'),
  ('ev:design_solution_selected', 'ev:calculation_performed', 1, 'world:engineering/130'),
  ('ev:design_solution_selected', 'ev:simulation_runs', 2, 'world:engineering/130'),
  ('ev:load_applied', 'ev:mechanical_stress_increases', 1, 'world:engineering/130'),
  ('ev:mechanical_stress_increases', 'ev:deformation_occurs', 1, 'world:engineering/130'),
  ('ev:calculation_performed', 'ev:mockup_tested', 1, 'world:engineering/130'),
  ('ev:simulation_runs', 'ev:mockup_tested', 2, 'world:engineering/130'),
  ('ev:mockup_tested', 'ev:failure_detected', 1, 'world:engineering/130'),
  ('ev:failure_detected', 'ev:diagnostics_performed', 1, 'world:engineering/130'),
  ('ev:diagnostics_performed', 'ev:engineering_change_made', 1, 'world:engineering/130'),
  ('ev:engineering_change_made', 'ev:calculation_performed', 2, 'world:engineering/130'),
  ('ev:engineering_change_made', 'ev:reliability_improves', 1, 'world:engineering/130');
