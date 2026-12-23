-- Теория вероятностей и статистика: задача 130 — связи статистического исследования и причинные цепочки.
-- Новых понятий нет: используются понятия задач 10–120.
-- Метка строк — source = 'world:probability/130'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Теория вероятностей и математическая статистика» и школьный курс математики.

DELETE FROM rita_relation WHERE source = 'world:probability/130';
DELETE FROM rita_event WHERE source = 'world:probability/130';
DELETE FROM rita_causal WHERE source = 'world:probability/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:statistical_population', 'has_part', 'obj:random_sample', NULL, 2, 'kb', 'world:probability/130', 'kb'),
  ('obj:random_sample', 'has_quality', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:random_sample', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:sample_statistic', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:sample_statistic', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:probability/130', 'kb'),
  ('obj:population_parameter', 'has_quality', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:point_estimate', 'has_quality', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:interval_estimate', 'has_quality', 'obj:confidence_level', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:interval_estimate', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:null_hypothesis', 'has_part', 'obj:test_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:alternative_hypothesis', 'has_part', 'obj:test_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:test_statistic', 'has_quality', 'obj:p_value', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:test_statistic', 'has_quality', 'obj:critical_value', NULL, 2, 'kb', 'world:probability/130', 'kb'),
  ('obj:rejection_region', 'has_quality', 'obj:significance_level', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:statistical_hypothesis', 'has_quality', 'obj:significance_level', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:test_power', 'has_quality', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:type_one_error', 'has_quality', 'obj:significance_level', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:prior_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:posterior_distribution', 'has_part', 'obj:prior_distribution', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:posterior_distribution', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:probability/130', 'kb'),
  ('obj:conditional_distribution', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:frequency_distribution', 'has_quality', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:outlier', 'has_quality', 'obj:interquartile_range', NULL, 1, 'kb', 'world:probability/130', 'kb'),
  ('obj:coefficient_of_variation', 'has_quality', 'obj:standard_deviation', NULL, 1, 'kb', 'world:probability/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:prob130_sample_selected', 'obj:random_sample', 'sg', 'выбираться/выбраться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_observations_recorded', 'obj:random_variable', 'sg', 'наблюдаться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_statistic_calculated', 'obj:sample_statistic', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_point_estimate_calculated', 'obj:point_estimate', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_interval_estimated', 'obj:interval_estimate', 'sg', 'оцениваться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_hypothesis_checked', 'obj:statistical_hypothesis', 'sg', 'проверяться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_test_statistic_calculated', 'obj:test_statistic', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_p_value_calculated', 'obj:p_value', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_hypothesis_rejected', 'obj:null_hypothesis', 'sg', 'отклоняться/отклониться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_prior_updated', 'obj:posterior_distribution', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_outlier_detected', 'obj:outlier', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:probability/130'),
  ('ev:prob130_result_generalized', 'obj:statistics', 'sg', 'обобщаться/обобщиться', '', 0, NULL, 'world:probability/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:prob130_sample_selected', 'ev:prob130_observations_recorded', 1, 'world:probability/130'),
  ('ev:prob130_observations_recorded', 'ev:prob130_statistic_calculated', 1, 'world:probability/130'),
  ('ev:prob130_statistic_calculated', 'ev:prob130_point_estimate_calculated', 1, 'world:probability/130'),
  ('ev:prob130_statistic_calculated', 'ev:prob130_interval_estimated', 2, 'world:probability/130'),
  ('ev:prob130_observations_recorded', 'ev:prob130_hypothesis_checked', 2, 'world:probability/130'),
  ('ev:prob130_hypothesis_checked', 'ev:prob130_test_statistic_calculated', 1, 'world:probability/130'),
  ('ev:prob130_test_statistic_calculated', 'ev:prob130_p_value_calculated', 1, 'world:probability/130'),
  ('ev:prob130_p_value_calculated', 'ev:prob130_hypothesis_rejected', 1, 'world:probability/130'),
  ('ev:prob130_observations_recorded', 'ev:prob130_prior_updated', 3, 'world:probability/130'),
  ('ev:prob130_observations_recorded', 'ev:prob130_outlier_detected', 4, 'world:probability/130'),
  ('ev:prob130_point_estimate_calculated', 'ev:prob130_result_generalized', 1, 'world:probability/130'),
  ('ev:prob130_interval_estimated', 'ev:prob130_result_generalized', 2, 'world:probability/130');
