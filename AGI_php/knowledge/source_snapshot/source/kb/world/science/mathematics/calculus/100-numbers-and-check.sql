-- Математический анализ, задача 100: числовые примеры и связи для проверки ученика.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:calculus/100'. Источники — учебник математики для 10–11 классов.

DELETE FROM rita_relation WHERE source = 'world:calculus/100';
DELETE FROM rita_essence WHERE source = 'world:calculus/100';
DELETE FROM rita_measure WHERE source = 'world:calculus/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'has_part', 'obj:partial_derivative', NULL, 36, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:multivariable_function', NULL, 37, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:taylor_series', NULL, 38, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:fourier_series', NULL, 39, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:differential_equation', NULL, 40, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:gradient', NULL, 41, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:stationary_point', NULL, 42, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:global_extremum', NULL, 43, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:trapezoidal_rule', NULL, 44, 'kb', 'world:calculus/100', 'kb'),
  ('obj:calculus', 'has_part', 'obj:simpson_rule', NULL, 45, 'kb', 'world:calculus/100', 'kb'),
  ('obj:partial_derivative', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/100', 'kb'),
  ('obj:taylor_series', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/100', 'kb'),
  ('obj:differential_equation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/100', 'kb'),
  ('obj:gradient', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/100', 'kb'),
  ('obj:global_extremum', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:derivative', 20, 'fact', 'fact', '', 'Производная функции x в любой точке равна единице.', 'world:calculus/100'),
  ('obj:derivative', 21, 'fact', 'fact', '', 'Производная функции x в квадрате в точке x = 1 равна двум.', 'world:calculus/100'),
  ('obj:integral', 20, 'fact', 'fact', '', 'Интеграл функции 2x от 0 до 3 равен девяти.', 'world:calculus/100'),
  ('obj:integral', 21, 'fact', 'fact', '', 'Интеграл функции 3x в квадрате от 0 до 2 равен восьми.', 'world:calculus/100'),
  ('obj:limit', 20, 'fact', 'fact', '', 'Предел выражения (2n + 1) разделить на n при неограниченном росте n равен двум.', 'world:calculus/100'),
  ('obj:series', 20, 'fact', 'fact', '', 'Сумма бесконечного геометрического ряда с первым членом 1 и знаменателем 1/3 равна трём вторым.', 'world:calculus/100'),
  ('obj:maximum', 20, 'fact', 'fact', '', 'Максимальное значение функции x в квадрате минус 2x на отрезке от 0 до 2 равно нулю.', 'world:calculus/100'),
  ('obj:minimum', 20, 'fact', 'fact', '', 'Минимальное значение функции x в квадрате минус 2x на отрезке от 0 до 2 равно минус единице.', 'world:calculus/100'),
  ('obj:sequence', 20, 'fact', 'fact', '', 'Последовательность 1 разделить на n начинается с единицы и стремится к нулю.', 'world:calculus/100'),
  ('obj:gradient', 20, 'fact', 'fact', '', 'Градиент функции x в квадрате плюс y в квадрате в точке (1, 2) равен вектору (2, 4).', 'world:calculus/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:derivative', 'x_at_0', 'производная x в точке 0', 1, 1, '—', 'для функции f(x) = x', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:derivative', 'x_squared_at_1', 'производная x² в точке 1', 2, 1, '—', 'для функции f(x) = x²', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:derivative', 'x_fourth_at_1', 'производная x⁴ в точке 1', 4, 1, '—', 'для функции f(x) = x⁴', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:derivative', 'x_fifth_at_2', 'производная x⁵ в точке 2', 80, 1, '—', 'для функции f(x) = x⁵', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:integral', 'two_x_zero_three', 'интеграл 2x от 0 до 3', 9, 1, '—', 'для функции f(x) = 2x на отрезке [0; 3]', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Первообразная и интеграл»'),
  ('obj:integral', 'three_x_squared_zero_two', 'интеграл 3x² от 0 до 2', 8, 1, '—', 'для функции f(x) = 3x² на отрезке [0; 2]', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Первообразная и интеграл»'),
  ('obj:limit', 'two_n_plus_one_over_n', 'предел (2n + 1)/n', 2, 1, '—', 'при n, стремящемся к бесконечности', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Предел последовательности»'),
  ('obj:series', 'geometric_ratio_third', 'сумма ряда со знаменателем 1/3', 3, 2, '—', 'для ряда 1 + 1/3 + 1/9 + …', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Сумма бесконечной геометрической прогрессии»'),
  ('obj:maximum', 'quadratic_zero_two', 'максимум x² − 2x на [0; 2]', 0, 1, '—', 'для функции f(x) = x² − 2x на отрезке [0; 2]', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»'),
  ('obj:minimum', 'quadratic_zero_two', 'минимум x² − 2x на [0; 2]', -1, 1, '—', 'для функции f(x) = x² − 2x на отрезке [0; 2]', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»'),
  ('obj:sequence', 'one_over_n_start', 'первый член последовательности 1/n', 1, 1, '—', 'при n = 1', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Числовые последовательности»'),
  ('obj:gradient', 'quadratic_gradient_x', 'первая координата градиента x² + y² в (1, 2)', 2, 1, '—', 'для функции f(x,y) = x² + y² в точке (1, 2)', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная функции нескольких переменных»'),
  ('obj:gradient', 'quadratic_gradient_y', 'вторая координата градиента x² + y² в (1, 2)', 4, 1, '—', 'для функции f(x,y) = x² + y² в точке (1, 2)', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Производная функции нескольких переменных»'),
  ('obj:stationary_point', 'quadratic_stationary_x', 'абсцисса стационарной точки x² − 2x', 1, 1, '—', 'для функции f(x) = x² − 2x', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Исследование функции»'),
  ('obj:global_extremum', 'quadratic_range', 'разность максимума и минимума x² − 2x на [0; 2]', 1, 1, '—', 'для функции f(x) = x² − 2x на отрезке [0; 2]', 'kb', 'world:calculus/100 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»');
