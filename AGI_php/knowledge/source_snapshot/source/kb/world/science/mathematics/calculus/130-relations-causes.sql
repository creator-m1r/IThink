-- Математический анализ: связи понятий и причинные цепочки задачи 130.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Источники: учебник математики для 10–11 классов; Большая российская энциклопедия,
-- статьи «Математический анализ», «Производная», «Интеграл», «Ряд» и
-- «Дифференциальное уравнение». Метка строк — source = 'world:calculus/130'.

DELETE FROM rita_relation WHERE source = 'world:calculus/130';
DELETE FROM rita_event WHERE source = 'world:calculus/130';
DELETE FROM rita_causal WHERE source = 'world:calculus/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'has_part', 'obj:epsilon_delta_definition', NULL, 59, 'kb', 'world:calculus/130', 'kb'),
  ('obj:calculus', 'has_part', 'obj:riemann_sum', NULL, 60, 'kb', 'world:calculus/130', 'kb'),
  ('obj:calculus', 'has_part', 'obj:fundamental_theorem_calculus', NULL, 61, 'kb', 'world:calculus/130', 'kb'),
  ('obj:calculus', 'has_part', 'obj:cauchy_criterion', NULL, 62, 'kb', 'world:calculus/130', 'kb'),
  ('obj:integral', 'has_part', 'obj:riemann_sum', NULL, 4, 'kb', 'world:calculus/130', 'kb'),
  ('obj:series', 'has_quality', 'obj:absolute_convergence', NULL, 4, 'kb', 'world:calculus/130', 'kb'),
  ('obj:series', 'has_quality', 'obj:uniform_convergence', NULL, 5, 'kb', 'world:calculus/130', 'kb'),
  ('obj:function', 'has_quality', 'obj:differentiability', NULL, 5, 'kb', 'world:calculus/130', 'kb'),
  ('obj:function', 'has_quality', 'obj:continuity', NULL, 6, 'kb', 'world:calculus/130', 'kb'),
  ('obj:function', 'has_quality', 'obj:convexity', NULL, 7, 'kb', 'world:calculus/130', 'kb'),
  ('obj:differentiability', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/130', 'kb'),
  ('obj:fundamental_theorem_calculus', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/130', 'kb'),
  ('obj:riemann_sum', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/130', 'kb'),
  ('obj:cauchy_criterion', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/130', 'kb'),
  ('obj:radius_convergence', 'has_quality', 'obj:convergence', NULL, 1, 'kb', 'world:calculus/130', 'kb'),
  ('obj:taylor_polynomial', 'has_part', 'obj:remainder_term', NULL, 1, 'kb', 'world:calculus/130', 'kb'),
  ('obj:taylor_polynomial', 'used_for', 'act:understand_essence', NULL, 3, 'kb', 'world:calculus/130', 'kb'),
  ('obj:ordinary_differential_equation', 'is_a', 'obj:differential_equation', NULL, 2, 'kb', 'world:calculus/130', 'kb'),
  ('obj:separable_differential_equation', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:calculus_limit_defined_130', 'obj:limit', 'sg', 'определять/определить', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_sequence_limit_found_130', 'obj:sequence_limit', 'sg', 'находить/найти', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_derivative_from_limit_130', 'obj:derivative', 'sg', 'получать/получить', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_function_monotonic_130', 'obj:monotonic_function', 'sg', 'расти', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_riemann_sum_converges_130', 'obj:riemann_sum', 'sg', 'сходиться/сойтись', 'к интеграл:dat_sg', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_integral_computed_130', 'obj:integral', 'sg', 'вычислять/вычислить', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_theorem_links_130', 'obj:fundamental_theorem_calculus', 'sg', 'связывать/связать', 'производная:acc_sg интеграл:acc_sg', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_series_converges_130', 'obj:series', 'sg', 'сходиться/сойтись', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_taylor_approximates_130', 'obj:taylor_polynomial', 'sg', 'приближать/приблизить', 'функция:acc_sg', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_equation_separated_130', 'obj:separable_differential_equation', 'sg', 'решать/решить', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_initial_problem_solved_130', 'obj:initial_value_problem', 'sg', 'решать/решить', '', 0, NULL, 'world:calculus/130'),
  ('ev:calculus_boundary_problem_solved_130', 'obj:boundary_value_problem', 'sg', 'решать/решить', '', 0, NULL, 'world:calculus/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:calculus_limit_defined_130', 'ev:calculus_sequence_limit_found_130', 1, 'world:calculus/130'),
  ('ev:calculus_limit_defined_130', 'ev:calculus_derivative_from_limit_130', 2, 'world:calculus/130'),
  ('ev:calculus_derivative_from_limit_130', 'ev:calculus_function_monotonic_130', 1, 'world:calculus/130'),
  ('ev:calculus_riemann_sum_converges_130', 'ev:calculus_integral_computed_130', 1, 'world:calculus/130'),
  ('ev:calculus_derivative_from_limit_130', 'ev:calculus_theorem_links_130', 2, 'world:calculus/130'),
  ('ev:calculus_integral_computed_130', 'ev:calculus_theorem_links_130', 3, 'world:calculus/130'),
  ('ev:calculus_series_converges_130', 'ev:calculus_taylor_approximates_130', 1, 'world:calculus/130'),
  ('ev:calculus_taylor_approximates_130', 'ev:calculus_initial_problem_solved_130', 2, 'world:calculus/130'),
  ('ev:calculus_equation_separated_130', 'ev:calculus_initial_problem_solved_130', 1, 'world:calculus/130'),
  ('ev:calculus_initial_problem_solved_130', 'ev:calculus_boundary_problem_solved_130', 2, 'world:calculus/130'),
  ('ev:calculus_derivative_from_limit_130', 'ev:calculus_equation_separated_130', 3, 'world:calculus/130'),
  ('ev:calculus_series_converges_130', 'ev:calculus_integral_computed_130', 2, 'world:calculus/130');
