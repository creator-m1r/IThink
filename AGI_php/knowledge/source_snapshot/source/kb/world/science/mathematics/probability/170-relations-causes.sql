-- Теория вероятностей и статистика: задача 170 — связи статистического
-- исследования и причинные цепочки от выборки к выводу.
-- Новых понятий, шагов истории и параметров нет: используются понятия задач 10–160.
-- Метка строк — source = 'world:probability/170'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/170';
DELETE FROM rita_event WHERE source = 'world:probability/170';
DELETE FROM rita_causal WHERE source = 'world:probability/170';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:statistical_population', 'has_part', 'obj:observation', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:random_sample', 'has_part', 'obj:observation', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:dataset', 'has_part', 'obj:observation', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:dataset', 'has_quality', 'obj:qualitative_variable', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:dataset', 'has_quality', 'obj:quantitative_variable', NULL, 2, 'kb', 'world:probability/170', 'kb'),
  ('obj:random_sample', 'has_quality', 'obj:sample_mean', NULL, 2, 'kb', 'world:probability/170', 'kb'),
  ('obj:random_sample', 'has_quality', 'obj:sample_variance', NULL, 3, 'kb', 'world:probability/170', 'kb'),
  ('obj:sample_mean', 'has_quality', 'obj:sample_variance', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:sample_mean', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:sample_variance', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:empirical_distribution', 'has_quality', 'obj:relative_frequency', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:joint_distribution', 'has_part', 'obj:marginal_distribution', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:conditional_distribution', 'has_quality', 'obj:conditional_expectation', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:discrete_random_variable', 'has_quality', 'obj:frequency_distribution', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:statistical_model', 'has_part', 'obj:random_variable', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:statistical_model', 'has_part', 'obj:distribution', NULL, 2, 'kb', 'world:probability/170', 'kb'),
  ('obj:statistical_model', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:point_estimate', 'has_quality', 'obj:population_parameter', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:interval_estimate', 'has_quality', 'obj:confidence_level', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:statistical_hypothesis', 'has_quality', 'obj:significance_level', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:test_statistic', 'has_quality', 'obj:p_value', NULL, 1, 'kb', 'world:probability/170', 'kb'),
  ('obj:test_statistic', 'has_quality', 'obj:critical_value', NULL, 2, 'kb', 'world:probability/170', 'kb'),
  ('obj:randomized_experiment', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/170', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:prob170_sample_drawn', 'obj:random_sample', 'sg', 'выбираться/выбраться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_observations_recorded', 'obj:observation', 'pl', 'записываться/записаться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_dataset_formed', 'obj:dataset', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_mean_calculated', 'obj:sample_mean', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_variance_calculated', 'obj:sample_variance', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_distribution_constructed', 'obj:empirical_distribution', 'sg', 'строиться/построиться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_hypothesis_formulated', 'obj:statistical_hypothesis', 'sg', 'появляться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_test_statistic_calculated', 'obj:test_statistic', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_p_value_calculated', 'obj:p_value', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_hypothesis_decided', 'obj:statistical_hypothesis', 'sg', 'проверяться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_interval_estimated', 'obj:interval_estimate', 'sg', 'оцениваться', '', 0, NULL, 'world:probability/170'),
  ('ev:prob170_result_generalized', 'obj:statistics', 'sg', 'обобщаться/обобщиться', '', 0, NULL, 'world:probability/170');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:prob170_sample_drawn', 'ev:prob170_observations_recorded', 1, 'world:probability/170'),
  ('ev:prob170_observations_recorded', 'ev:prob170_dataset_formed', 1, 'world:probability/170'),
  ('ev:prob170_dataset_formed', 'ev:prob170_mean_calculated', 1, 'world:probability/170'),
  ('ev:prob170_dataset_formed', 'ev:prob170_variance_calculated', 2, 'world:probability/170'),
  ('ev:prob170_dataset_formed', 'ev:prob170_distribution_constructed', 3, 'world:probability/170'),
  ('ev:prob170_observations_recorded', 'ev:prob170_hypothesis_formulated', 2, 'world:probability/170'),
  ('ev:prob170_hypothesis_formulated', 'ev:prob170_test_statistic_calculated', 1, 'world:probability/170'),
  ('ev:prob170_test_statistic_calculated', 'ev:prob170_p_value_calculated', 1, 'world:probability/170'),
  ('ev:prob170_p_value_calculated', 'ev:prob170_hypothesis_decided', 1, 'world:probability/170'),
  ('ev:prob170_mean_calculated', 'ev:prob170_interval_estimated', 1, 'world:probability/170'),
  ('ev:prob170_variance_calculated', 'ev:prob170_interval_estimated', 2, 'world:probability/170'),
  ('ev:prob170_interval_estimated', 'ev:prob170_result_generalized', 1, 'world:probability/170'),
  ('ev:prob170_hypothesis_decided', 'ev:prob170_result_generalized', 2, 'world:probability/170');
