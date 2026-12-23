-- Математический анализ: дополнительные связи понятий и события с причинными цепочками.
-- Метка строк — source = 'world:calculus/30'. Сведения: учебник математики для 10–11 классов;
-- Большая российская энциклопедия, статьи «Производная», «Интеграл», «Ряд».

DELETE FROM rita_relation WHERE source = 'world:calculus/30';
DELETE FROM rita_event WHERE source = 'world:calculus/30';
DELETE FROM rita_causal WHERE source = 'world:calculus/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:limit', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:limit', 'has_quality', 'obj:function_value', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:derivative', 'has_quality', 'obj:rate_of_change', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:derivative', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:integral', 'has_part', 'obj:integrand', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:integral', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:primitive', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:primitive', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function', 'has_part', 'obj:variable', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function', 'has_quality', 'obj:dependence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function_graph', 'has_part', 'obj:curve_tangent', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function_graph', 'has_part', 'obj:area_under_graph', NULL, 2, 'kb', 'world:calculus/30', 'kb'),
  ('obj:function_graph', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:curve_tangent', 'has_quality', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:curve_tangent', 'has_quality', 'obj:rate_of_change', NULL, 2, 'kb', 'world:calculus/30', 'kb'),
  ('obj:definite_integral', 'has_part', 'obj:integrand', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:definite_integral', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:critical_point', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:local_extremum', 'is_a', 'obj:extremum', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:series', 'has_part', 'obj:sequence', NULL, 1, 'kb', 'world:calculus/30', 'kb'),
  ('obj:series', 'has_part', 'obj:partial_sum', NULL, 2, 'kb', 'world:calculus/30', 'kb'),
  ('obj:sequence', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:calculus_limit_approaches', 'obj:limit', 'sg', 'приближаться/приблизиться', 'к значение:dat_sg', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_derivative_computed', 'obj:derivative', 'sg', 'вычислять/вычислить', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_function_increases', 'obj:function', 'sg', 'расти', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_function_decreases', 'obj:function', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_critical_point_appears', 'obj:critical_point', 'sg', 'появляться/появиться', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_extremum_appears', 'obj:local_extremum', 'sg', 'появляться/появиться', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_integral_accumulates', 'obj:integral', 'sg', 'накапливать/накопить', 'величина:acc_sg', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_area_computed', 'obj:area_under_graph', 'sg', 'вычислять/вычислить', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_primitive_found', 'obj:primitive', 'sg', 'находиться/найтись', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_series_sums', 'obj:series', 'sg', 'сходиться/сойтись', '', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_partial_sum_approaches', 'obj:partial_sum', 'sg', 'приближаться/приблизиться', 'к предел:dat_sg', 0, NULL, 'world:calculus/30'),
  ('ev:calculus_tangent_shows_change', 'obj:curve_tangent', 'sg', 'показывать/показать', 'скорость:acc_sg изменение:gen_sg', 0, NULL, 'world:calculus/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:calculus_limit_approaches', 'ev:calculus_derivative_computed', 1, 'world:calculus/30'),
  ('ev:calculus_derivative_computed', 'ev:calculus_function_increases', 1, 'world:calculus/30'),
  ('ev:calculus_derivative_computed', 'ev:calculus_function_decreases', 2, 'world:calculus/30'),
  ('ev:calculus_derivative_computed', 'ev:calculus_critical_point_appears', 3, 'world:calculus/30'),
  ('ev:calculus_critical_point_appears', 'ev:calculus_extremum_appears', 1, 'world:calculus/30'),
  ('ev:calculus_integral_accumulates', 'ev:calculus_area_computed', 1, 'world:calculus/30'),
  ('ev:calculus_derivative_computed', 'ev:calculus_primitive_found', 4, 'world:calculus/30'),
  ('ev:calculus_partial_sum_approaches', 'ev:calculus_series_sums', 1, 'world:calculus/30'),
  ('ev:calculus_series_sums', 'ev:calculus_area_computed', 2, 'world:calculus/30'),
  ('ev:calculus_tangent_shows_change', 'ev:calculus_function_increases', 2, 'world:calculus/30');
