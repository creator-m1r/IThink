-- Математический анализ, задача 50: числовые примеры и связи для проверки ученика.
-- Новых понятий нет: используются понятия файлов 10, 20 и 30.
-- Метка строк — source = 'world:calculus/50'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник математики для 10–11 классов; Большая российская энциклопедия,
-- статьи «Математический анализ», «Производная», «Интеграл», «Число e».

DELETE FROM rita_relation WHERE source = 'world:calculus/50';
DELETE FROM rita_essence WHERE source = 'world:calculus/50';
DELETE FROM rita_measure WHERE source = 'world:calculus/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:limit', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:derivative', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:primitive', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:function', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:continuity', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/50', 'kb'),
  ('obj:curve_tangent', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:rate_of_change', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:extremum', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:maximum', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/50', 'kb'),
  ('obj:minimum', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/50', 'kb'),
  ('obj:series', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/50', 'kb'),
  ('obj:sequence', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:calculus/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:derivative', 10, 'fact', 'fact', '', 'Производная функции x² в точке x = 3 равна 6.', 'world:calculus/50'),
  ('obj:derivative', 11, 'fact', 'fact', '', 'Производная функции x³ в точке x = 2 равна 12.', 'world:calculus/50'),
  ('obj:integral', 10, 'fact', 'fact', '', 'Интеграл функции x от 0 до 1 равен одной второй.', 'world:calculus/50'),
  ('obj:integral', 11, 'fact', 'fact', '', 'Интеграл функции x² от 0 до 1 равен одной третьей.', 'world:calculus/50'),
  ('obj:limit', 10, 'fact', 'fact', '', 'Предел последовательности 1 разделить на n при неограниченном росте n равен нулю.', 'world:calculus/50'),
  ('obj:sequence', 10, 'fact', 'fact', '', 'Предел последовательности (1 + 1 разделить на n) в степени n равен числу e.', 'world:calculus/50'),
  ('obj:maximum', 10, 'fact', 'fact', '', 'Максимальное значение функции x² на отрезке от 0 до 2 равно 4.', 'world:calculus/50'),
  ('obj:minimum', 10, 'fact', 'fact', '', 'Минимальное значение функции x² на отрезке от 0 до 2 равно 0.', 'world:calculus/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:derivative', 'x_squared_at_3', 'производная x² в точке 3', 6, 1, '—', 'для функции f(x) = x²', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:derivative', 'x_cubed_at_2', 'производная x³ в точке 2', 12, 1, '—', 'для функции f(x) = x³', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Производная степенной функции»'),
  ('obj:derivative', 'sine_at_pi_over_2', 'производная синуса в точке π/2', 1, 1, '—', 'для функции sin x', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Производные тригонометрических функций»'),
  ('obj:function_value', 'x_squared_at_3', 'значение x² в точке 3', 9, 1, '—', 'для функции f(x) = x²', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Функция»'),
  ('obj:integral', 'x_zero_one', 'интеграл x от 0 до 1', 1, 2, '—', 'для функции f(x) = x на отрезке [0; 1]', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Первообразная и интеграл»'),
  ('obj:integral', 'x_squared_zero_one', 'интеграл x² от 0 до 1', 1, 3, '—', 'для функции f(x) = x² на отрезке [0; 1]', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Первообразная и интеграл»'),
  ('obj:sequence', 'e_limit', 'предел (1 + 1/n)^n', 2718281828, 1000000000, '—', 'приближённое значение предела при n, стремящемся к бесконечности', 'kb', 'world:calculus/50 — Большая российская энциклопедия, статья «Число e»'),
  ('obj:limit', 'one_over_n', 'предел 1/n', 0, 1, '—', 'при n, стремящемся к бесконечности', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Предел последовательности»'),
  ('obj:maximum', 'x_squared_zero_two', 'максимум x² на [0; 2]', 4, 1, '—', 'для функции f(x) = x² на отрезке [0; 2]', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»'),
  ('obj:minimum', 'x_squared_zero_two', 'минимум x² на [0; 2]', 0, 1, '—', 'для функции f(x) = x² на отрезке [0; 2]', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Наибольшее и наименьшее значения функции»'),
  ('obj:series', 'geometric_ratio', 'сумма геометрического ряда с первым членом 1 и знаменателем 1/2', 2, 1, '—', 'для бесконечного сходящегося геометрического ряда 1 + 1/2 + 1/4 + …', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Сумма бесконечной геометрической прогрессии»'),
  ('obj:sequence', 'first_term', 'первый член последовательности натуральных чисел', 1, 1, '—', 'последовательность начинается с единицы', 'kb', 'world:calculus/50 — учебник математики для 10–11 классов, раздел «Числовые последовательности»');
