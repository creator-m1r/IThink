-- Математический анализ: дополнительные связи и причинные цепочки задачи 80.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Сведения: учебник математики для 10–11 классов; Большая российская энциклопедия,
-- статьи «Математический анализ», «Производная», «Интеграл» и «Дифференциальное уравнение».
-- Метка строк — source = 'world:calculus/80'.

DELETE FROM rita_relation WHERE source = 'world:calculus/80';
DELETE FROM rita_event WHERE source = 'world:calculus/80';
DELETE FROM rita_causal WHERE source = 'world:calculus/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'has_part', 'obj:differential', NULL, 36, 'kb', 'world:calculus/80', 'kb'),
  ('obj:calculus', 'has_part', 'obj:differential_equation', NULL, 37, 'kb', 'world:calculus/80', 'kb'),
  ('obj:calculus', 'has_part', 'obj:taylor_series', NULL, 38, 'kb', 'world:calculus/80', 'kb'),
  ('obj:calculus', 'has_part', 'obj:fourier_series', NULL, 39, 'kb', 'world:calculus/80', 'kb'),
  ('obj:function', 'has_part', 'obj:function_domain', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:function', 'has_quality', 'obj:continuity', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:function', 'has_quality', 'obj:convexity', NULL, 3, 'kb', 'world:calculus/80', 'kb'),
  ('obj:function', 'has_quality', 'obj:concavity', NULL, 4, 'kb', 'world:calculus/80', 'kb'),
  ('obj:function', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:calculus/80', 'kb'),
  ('obj:multivariable_function', 'has_part', 'obj:partial_derivative', NULL, 1, 'kb', 'world:calculus/80', 'kb'),
  ('obj:multivariable_function', 'has_part', 'obj:gradient', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:partial_derivative', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:gradient', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:derivative', 'has_quality', 'obj:higher_derivative', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:derivative', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:calculus/80', 'kb'),
  ('obj:integral', 'has_quality', 'obj:integrability', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:series', 'has_quality', 'obj:convergence', NULL, 3, 'kb', 'world:calculus/80', 'kb'),
  ('obj:sequence', 'has_quality', 'obj:convergence', NULL, 3, 'kb', 'world:calculus/80', 'kb'),
  ('obj:differential_equation', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:taylor_series', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:fourier_series', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/80', 'kb'),
  ('obj:newton_method', 'has_part', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/80', 'kb'),
  ('obj:newton_method', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:calculus_function_domain_selected', 'obj:function_domain', 'sg', 'задавать/задать', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_function_continuous', 'obj:function', 'sg', 'сохранять/сохранить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_limit_defined', 'obj:limit', 'sg', 'определять/определить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_derivative_from_limit', 'obj:derivative', 'sg', 'получать/получить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_function_increases_80', 'obj:function', 'sg', 'расти', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_critical_point_found_80', 'obj:critical_point', 'sg', 'находить/найти', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_extremum_found_80', 'obj:local_extremum', 'sg', 'находить/найти', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_integral_defined_80', 'obj:definite_integral', 'sg', 'определять/определить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_area_obtained_80', 'obj:area_under_graph', 'sg', 'получать/получить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_series_converges_80', 'obj:series', 'sg', 'сходиться/сойтись', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_equation_solved_80', 'obj:differential_equation', 'sg', 'решать/решить', '', 0, NULL, 'world:calculus/80'),
  ('ev:calculus_newton_approximates_80', 'obj:newton_method', 'sg', 'приближать/приблизить', '', 0, NULL, 'world:calculus/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:calculus_function_domain_selected', 'ev:calculus_function_continuous', 1, 'world:calculus/80'),
  ('ev:calculus_function_continuous', 'ev:calculus_limit_defined', 1, 'world:calculus/80'),
  ('ev:calculus_limit_defined', 'ev:calculus_derivative_from_limit', 1, 'world:calculus/80'),
  ('ev:calculus_derivative_from_limit', 'ev:calculus_function_increases_80', 1, 'world:calculus/80'),
  ('ev:calculus_derivative_from_limit', 'ev:calculus_critical_point_found_80', 2, 'world:calculus/80'),
  ('ev:calculus_critical_point_found_80', 'ev:calculus_extremum_found_80', 1, 'world:calculus/80'),
  ('ev:calculus_integral_defined_80', 'ev:calculus_area_obtained_80', 1, 'world:calculus/80'),
  ('ev:calculus_series_converges_80', 'ev:calculus_area_obtained_80', 2, 'world:calculus/80'),
  ('ev:calculus_derivative_from_limit', 'ev:calculus_newton_approximates_80', 3, 'world:calculus/80'),
  ('ev:calculus_newton_approximates_80', 'ev:calculus_equation_solved_80', 1, 'world:calculus/80');
