-- Математический анализ: связи понятий и причинные цепочки задачи 170.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Источники: учебник математического анализа; Большая российская энциклопедия,
-- статьи «Предел», «Производная», «Интеграл», «Ряд» и «Дифференциальное уравнение».
-- Метка строк — source = 'world:calculus/170'.

DELETE FROM rita_relation WHERE source = 'world:calculus/170';
DELETE FROM rita_event WHERE source = 'world:calculus/170';
DELETE FROM rita_causal WHERE source = 'world:calculus/170';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'has_part', 'obj:limit', NULL, 77, 'kb', 'world:calculus/170', 'kb'),
  ('obj:calculus', 'has_part', 'obj:derivative', NULL, 78, 'kb', 'world:calculus/170', 'kb'),
  ('obj:calculus', 'has_part', 'obj:integral', NULL, 79, 'kb', 'world:calculus/170', 'kb'),
  ('obj:calculus', 'has_part', 'obj:series', NULL, 80, 'kb', 'world:calculus/170', 'kb'),
  ('obj:limit', 'has_quality', 'obj:convergence', NULL, 5, 'kb', 'world:calculus/170', 'kb'),
  ('obj:derivative', 'has_quality', 'obj:rate_of_change', NULL, 3, 'kb', 'world:calculus/170', 'kb'),
  ('obj:integral', 'has_part', 'obj:riemann_sum', NULL, 8, 'kb', 'world:calculus/170', 'kb'),
  ('obj:series', 'has_part', 'obj:sequence', NULL, 6, 'kb', 'world:calculus/170', 'kb'),
  ('obj:series', 'has_part', 'obj:partial_sum', NULL, 7, 'kb', 'world:calculus/170', 'kb'),
  ('obj:series', 'has_quality', 'obj:convergence', NULL, 8, 'kb', 'world:calculus/170', 'kb'),
  ('obj:function', 'has_quality', 'obj:continuity', NULL, 8, 'kb', 'world:calculus/170', 'kb'),
  ('obj:function', 'has_quality', 'obj:differentiability', NULL, 9, 'kb', 'world:calculus/170', 'kb'),
  ('obj:function', 'has_quality', 'obj:dependence', NULL, 10, 'kb', 'world:calculus/170', 'kb'),
  ('obj:function_graph', 'has_part', 'obj:curve_tangent', NULL, 3, 'kb', 'world:calculus/170', 'kb'),
  ('obj:function_graph', 'has_part', 'obj:area_under_graph', NULL, 4, 'kb', 'world:calculus/170', 'kb'),
  ('obj:derivative', 'used_for', 'act:solve_tasks', NULL, 4, 'kb', 'world:calculus/170', 'kb'),
  ('obj:sequence', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/170', 'kb'),
  ('obj:series', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:calculus/170', 'kb'),
  ('obj:differential_equation', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:calculus/170', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:calculus_function_continuity_170', 'obj:function', 'sg', 'сохранять/сохранить', 'непрерывность:acc_sg', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_limit_sequence_170', 'obj:sequence_limit', 'sg', 'находить/найти', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_derivative_sign_170', 'obj:derivative', 'sg', 'определять/определить', 'знак:acc_sg', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_function_monotonic_170', 'obj:function', 'sg', 'расти', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_critical_point_170', 'obj:critical_point', 'sg', 'находить/найти', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_extremum_170', 'obj:local_extremum', 'sg', 'определять/определить', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_riemann_sum_170', 'obj:riemann_sum', 'sg', 'сходиться/сойтись', 'к интеграл:dat_sg', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_integral_170', 'obj:definite_integral', 'sg', 'вычислять/вычислить', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_series_170', 'obj:series', 'sg', 'сходиться/сойтись', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_taylor_170', 'obj:taylor_polynomial', 'sg', 'приближать/приблизить', 'функция:acc_sg', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_equation_170', 'obj:differential_equation', 'sg', 'решать/решить', '', 0, NULL, 'world:calculus/170'),
  ('ev:calculus_pde_170', 'obj:partial_differential_equation', 'sg', 'описывать/описать', 'процесс:acc_sg', 0, NULL, 'world:calculus/170');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:calculus_function_continuity_170', 'ev:calculus_limit_sequence_170', 1, 'world:calculus/170'),
  ('ev:calculus_limit_sequence_170', 'ev:calculus_derivative_sign_170', 1, 'world:calculus/170'),
  ('ev:calculus_derivative_sign_170', 'ev:calculus_function_monotonic_170', 1, 'world:calculus/170'),
  ('ev:calculus_derivative_sign_170', 'ev:calculus_critical_point_170', 2, 'world:calculus/170'),
  ('ev:calculus_critical_point_170', 'ev:calculus_extremum_170', 1, 'world:calculus/170'),
  ('ev:calculus_riemann_sum_170', 'ev:calculus_integral_170', 1, 'world:calculus/170'),
  ('ev:calculus_integral_170', 'ev:calculus_taylor_170', 1, 'world:calculus/170'),
  ('ev:calculus_series_170', 'ev:calculus_taylor_170', 1, 'world:calculus/170'),
  ('ev:calculus_derivative_sign_170', 'ev:calculus_taylor_170', 2, 'world:calculus/170'),
  ('ev:calculus_taylor_170', 'ev:calculus_equation_170', 1, 'world:calculus/170'),
  ('ev:calculus_equation_170', 'ev:calculus_pde_170', 1, 'world:calculus/170'),
  ('ev:calculus_series_170', 'ev:calculus_integral_170', 2, 'world:calculus/170'),
  ('ev:calculus_function_continuity_170', 'ev:calculus_derivative_sign_170', 2, 'world:calculus/170'),
  ('ev:calculus_riemann_sum_170', 'ev:calculus_series_170', 3, 'world:calculus/170'),
  ('ev:calculus_pde_170', 'ev:calculus_equation_170', 2, 'world:calculus/170');
