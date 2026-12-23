-- Теория вероятностей и статистика: задача 80 — дополнительные связи и причинные цепочки.
-- Новых понятий нет: используются понятия задач 10–70.
-- Метка строк — source = 'world:probability/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Теория вероятностей и математическая статистика» и школьный курс математики.

DELETE FROM rita_relation WHERE source = 'world:probability/80';
DELETE FROM rita_event WHERE source = 'world:probability/80';
DELETE FROM rita_causal WHERE source = 'world:probability/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:random_variable', 'has_quality', 'obj:expected_value', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:random_variable', 'has_quality', 'obj:variance', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:variance', 'has_quality', 'obj:standard_deviation', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:experiment', 'has_part', 'obj:sample_space', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:sample_space', 'has_part', 'obj:outcome', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:bernoulli_trial', 'has_part', 'obj:outcome', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:binomial_distribution', 'has_part', 'obj:bernoulli_trial', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:conditional_probability', 'has_quality', 'obj:probability', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:dependent_events', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:independent_events', 'has_quality', 'obj:probability', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:statistical_population', 'has_part', 'obj:sample', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:random_sample', 'part_of', 'obj:statistical_population', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:stratified_sample', 'part_of', 'obj:statistical_population', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:sample', 'has_quality', 'obj:distribution', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:sample', 'has_quality', 'obj:average', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:sample', 'has_quality', 'obj:variance', NULL, 3, 'kb', 'world:probability/80', 'kb'),
  ('obj:correlation', 'has_quality', 'obj:covariance', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:confidence_interval', 'has_quality', 'obj:confidence_level', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:statistical_hypothesis', 'has_part', 'obj:test_statistic', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:statistical_hypothesis', 'has_quality', 'obj:significance_level', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:test_statistic', 'has_quality', 'obj:p_value', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:regression', 'has_quality', 'obj:correlation', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:normal_distribution', 'has_quality', 'obj:expected_value', NULL, 1, 'kb', 'world:probability/80', 'kb'),
  ('obj:normal_distribution', 'has_quality', 'obj:standard_deviation', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:statistics', 'used_for', 'act:understand_essence', NULL, 4, 'kb', 'world:probability/80', 'kb'),
  ('obj:conditional_probability', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:probability/80', 'kb'),
  ('obj:confidence_interval', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:probability/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:probability_sample_selected', 'obj:random_sample', 'sg', 'выбираться/выбраться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_variable_observed', 'obj:random_variable', 'sg', 'наблюдаться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_average_calculated_80', 'obj:average', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_variance_calculated_80', 'obj:variance', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_deviation_calculated', 'obj:standard_deviation', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_correlation_calculated', 'obj:correlation', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_hypothesis_checked', 'obj:statistical_hypothesis', 'sg', 'проверяться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_statistic_calculated', 'obj:test_statistic', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_p_value_calculated', 'obj:p_value', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_hypothesis_confirmed', 'obj:statistical_hypothesis', 'sg', 'подтверждаться/подтвердиться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_interval_estimated', 'obj:confidence_interval', 'sg', 'оцениваться', '', 0, NULL, 'world:probability/80'),
  ('ev:probability_result_generalized', 'obj:statistics', 'sg', 'обобщаться/обобщиться', '', 0, NULL, 'world:probability/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:probability_sample_selected', 'ev:probability_variable_observed', 1, 'world:probability/80'),
  ('ev:probability_variable_observed', 'ev:probability_average_calculated_80', 1, 'world:probability/80'),
  ('ev:probability_variable_observed', 'ev:probability_variance_calculated_80', 2, 'world:probability/80'),
  ('ev:probability_variance_calculated_80', 'ev:probability_deviation_calculated', 1, 'world:probability/80'),
  ('ev:probability_sample_selected', 'ev:probability_correlation_calculated', 2, 'world:probability/80'),
  ('ev:probability_hypothesis_checked', 'ev:probability_statistic_calculated', 1, 'world:probability/80'),
  ('ev:probability_statistic_calculated', 'ev:probability_p_value_calculated', 1, 'world:probability/80'),
  ('ev:probability_p_value_calculated', 'ev:probability_hypothesis_confirmed', 1, 'world:probability/80'),
  ('ev:probability_hypothesis_confirmed', 'ev:probability_interval_estimated', 1, 'world:probability/80'),
  ('ev:probability_average_calculated_80', 'ev:probability_interval_estimated', 2, 'world:probability/80'),
  ('ev:probability_deviation_calculated', 'ev:probability_interval_estimated', 3, 'world:probability/80'),
  ('ev:probability_interval_estimated', 'ev:probability_result_generalized', 1, 'world:probability/80'),
  ('ev:probability_correlation_calculated', 'ev:probability_result_generalized', 2, 'world:probability/80');
