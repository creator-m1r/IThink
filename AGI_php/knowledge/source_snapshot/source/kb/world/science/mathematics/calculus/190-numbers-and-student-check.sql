-- Математический анализ: задача 190 — числа и проверка ученика.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Источники: учебник математики для 10–11 классов; учебник математического анализа.
-- Метка строк — source = 'world:calculus/190'.

DELETE FROM rita_relation WHERE source = 'world:calculus/190';
DELETE FROM rita_essence WHERE source = 'world:calculus/190';
DELETE FROM rita_measure WHERE source = 'world:calculus/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:function', 'used_for', 'act:solve_tasks', NULL, 5, 'kb', 'world:calculus/190', 'kb'),
  ('obj:limit', 'used_for', 'act:solve_tasks', NULL, 6, 'kb', 'world:calculus/190', 'kb'),
  ('obj:integral', 'used_for', 'act:solve_tasks', NULL, 7, 'kb', 'world:calculus/190', 'kb'),
  ('obj:function_graph', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:definite_integral', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:critical_point', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:local_extremum', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:infinite_series', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:function_domain', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb'),
  ('obj:function_value', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/190', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:function', 30, 'fact', 'fact', '', 'Значение линейной функции 2x + 1 при x = 2 равно пяти.', 'world:calculus/190'),
  ('obj:function', 31, 'fact', 'fact', '', 'Значение квадратичной функции x в квадрате при x = 3 равно девяти.', 'world:calculus/190'),
  ('obj:derivative', 30, 'fact', 'fact', '', 'Производная синуса в точке пи пополам равна нулю.', 'world:calculus/190'),
  ('obj:integral', 30, 'fact', 'fact', '', 'Интеграл функции x в квадрате от нуля до двух равен восьми третьим.', 'world:calculus/190'),
  ('obj:limit', 30, 'fact', 'fact', '', 'Предел выражения (n + 1) разделить на n при неограниченном росте n равен единице.', 'world:calculus/190'),
  ('obj:series', 30, 'fact', 'fact', '', 'Сумма бесконечного геометрического ряда с первым членом один и знаменателем одна вторая равна двум.', 'world:calculus/190'),
  ('obj:maximum', 30, 'fact', 'fact', '', 'Максимальное значение функции x умножить на (2 − x) на отрезке от нуля до двух равно единице.', 'world:calculus/190'),
  ('obj:minimum', 30, 'fact', 'fact', '', 'Минимальное значение функции x умножить на (2 − x) на отрезке от нуля до двух равно нулю.', 'world:calculus/190'),
  ('obj:sequence', 30, 'fact', 'fact', '', 'Первый член последовательности 2 разделить на n равен двум.', 'world:calculus/190'),
  ('obj:gradient', 30, 'fact', 'fact', '', 'Градиент функции x в квадрате плюс 3y в точке (1, 2) равен вектору (2, 3).', 'world:calculus/190'),
  ('obj:stationary_point', 30, 'fact', 'fact', '', 'Стационарная точка функции x в квадрате минус 4x имеет абсциссу два.', 'world:calculus/190'),
  ('obj:global_extremum', 30, 'fact', 'fact', '', 'Разность максимума и минимума функции x в квадрате на отрезке от нуля до двух равна четырём.', 'world:calculus/190');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:function', 'linear_at_two', 'значение 2x + 1 при x = 2', 5, 1, '—', 'для линейной функции f(x) = 2x + 1', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Линейная функция»'),
  ('obj:function', 'quadratic_at_three', 'значение x² при x = 3', 9, 1, '—', 'для функции f(x) = x²', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Степенная функция»'),
  ('obj:derivative', 'sine_at_half_pi', 'производная sin x в точке π/2', 0, 1, '—', 'для функции f(x) = sin x', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Производная тригонометрических функций»'),
  ('obj:integral', 'square_zero_two', 'интеграл x² от 0 до 2', 8, 3, '—', 'для функции f(x) = x² на отрезке [0; 2]', 'kb', 'world:calculus/190 — учебник математического анализа, раздел «Определённый интеграл»'),
  ('obj:limit', 'one_plus_one_over_n', 'предел (n + 1)/n', 1, 1, '—', 'при n, стремящемся к бесконечности', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Предел последовательности»'),
  ('obj:series', 'geometric_ratio_half', 'сумма ряда со знаменателем 1/2', 2, 1, '—', 'для ряда 1 + 1/2 + 1/4 + …', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Сумма бесконечной геометрической прогрессии»'),
  ('obj:maximum', 'product_zero_two', 'максимум x(2 − x) на [0; 2]', 1, 1, '—', 'для функции f(x) = x(2 − x) на отрезке [0; 2]', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Исследование функции»'),
  ('obj:minimum', 'product_zero_two', 'минимум x(2 − x) на [0; 2]', 0, 1, '—', 'для функции f(x) = x(2 − x) на отрезке [0; 2]', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»'),
  ('obj:sequence', 'two_over_n_start', 'первый член последовательности 2/n', 2, 1, '—', 'при n = 1', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Числовые последовательности»'),
  ('obj:gradient', 'quadratic_linear_x', 'первая координата градиента x² + 3y в (1, 2)', 2, 1, '—', 'для функции f(x,y) = x² + 3y в точке (1, 2)', 'kb', 'world:calculus/190 — учебник математического анализа, раздел «Производная функции нескольких переменных»'),
  ('obj:gradient', 'quadratic_linear_y', 'вторая координата градиента x² + 3y в (1, 2)', 3, 1, '—', 'для функции f(x,y) = x² + 3y в точке (1, 2)', 'kb', 'world:calculus/190 — учебник математического анализа, раздел «Производная функции нескольких переменных»'),
  ('obj:stationary_point', 'quadratic_stationary_two', 'абсцисса стационарной точки x² − 4x', 2, 1, '—', 'для функции f(x) = x² − 4x', 'kb', 'world:calculus/190 — учебник математики для 10–11 классов, раздел «Исследование функции»');
