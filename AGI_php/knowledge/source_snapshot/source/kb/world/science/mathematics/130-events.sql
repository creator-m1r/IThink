-- Математика, задача 130: события решения задач и причинные связи.
-- Метка строк — source = 'world:mathematics/130'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики (5–9 классы), «Математический энциклопедический словарь».

DELETE FROM rita_event WHERE source = 'world:mathematics/130';
DELETE FROM rita_causal WHERE source = 'world:mathematics/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:math130_proportion_data_given', 'obj:proportion', 'sg', 'задаваться/задаться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_two_ratios_known', 'obj:ratio', 'pl', 'быть/быть', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_third_value_found', 'obj:unknown', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_proportion_solved', 'obj:proportion', 'sg', 'решаться/решиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_solution_substituted', 'obj:checking', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_solution_checked', 'obj:checking', 'sg', 'проверяться/провериться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_error_seen', 'obj:calculation_error', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_speed_increases', 'obj:speed', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_travel_time_decreases', 'obj:time', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_distance_calculated', 'word:расстояние', 'sg', 'получаться/получиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_scale_reduced', 'obj:scale', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_drawing_reduced', 'word:чертёж', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_mean_calculated', 'obj:arithmetic_mean', 'sg', 'получаться/получиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_rounding_applied', 'obj:rounding', 'sg', 'применяться/примениться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_data_collected', 'obj:data', 'pl', 'собираться/собраться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_diagram_built', 'obj:diagram', 'sg', 'строиться/построиться', '', 0, NULL, 'world:mathematics/130'),
  ('ev:math130_graph_built', 'obj:graph', 'sg', 'строиться/построиться', '', 0, NULL, 'world:mathematics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:math130_proportion_data_given', 'ev:math130_two_ratios_known', 1, 'world:mathematics/130'),
  ('ev:math130_two_ratios_known', 'ev:math130_third_value_found', 1, 'world:mathematics/130'),
  ('ev:math130_third_value_found', 'ev:math130_proportion_solved', 1, 'world:mathematics/130'),
  ('ev:math130_proportion_solved', 'ev:math130_solution_substituted', 1, 'world:mathematics/130'),
  ('ev:math130_solution_substituted', 'ev:math130_solution_checked', 1, 'world:mathematics/130'),
  ('ev:math130_solution_checked', 'ev:math130_error_seen', 1, 'world:mathematics/130'),
  ('ev:math130_speed_increases', 'ev:math130_travel_time_decreases', 1, 'world:mathematics/130'),
  ('ev:math130_distance_calculated', 'ev:math130_travel_time_decreases', 2, 'world:mathematics/130'),
  ('ev:math130_scale_reduced', 'ev:math130_drawing_reduced', 1, 'world:mathematics/130'),
  ('ev:math130_mean_calculated', 'ev:math130_rounding_applied', 1, 'world:mathematics/130'),
  ('ev:math130_data_collected', 'ev:math130_diagram_built', 1, 'world:mathematics/130'),
  ('ev:math130_data_collected', 'ev:math130_graph_built', 2, 'world:mathematics/130'),
  ('ev:math130_two_ratios_known', 'ev:math130_mean_calculated', 2, 'world:mathematics/130');
