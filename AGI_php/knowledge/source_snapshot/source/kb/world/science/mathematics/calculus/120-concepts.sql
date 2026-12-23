-- Математический анализ: задача 120 — новые понятия функций, рядов,
-- методов интегрирования и дифференциальных задач.
-- Источники: учебник математики для 10–11 классов; Большая российская
-- энциклопедия, статьи «Теорема Ролля», «Ряд Тейлора», «Дифференциальное уравнение».
-- Метка строк — source = 'world:calculus/120'.

DELETE FROM rita_concept WHERE source = 'world:calculus/120';
DELETE FROM rita_relation WHERE source = 'world:calculus/120';
DELETE FROM rita_essence WHERE source = 'world:calculus/120';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:rolle_theorem', 'object', 'теорема', '', 'Ролля:gen_sg', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:taylor_polynomial', 'object', 'полином', '', 'Тейлора', 'm', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:absolute_convergence', 'object', 'сходимость', 'абсолютный', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:sequence_limit', 'object', 'предел', '', 'последовательность:gen_sg', 'm', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:monotonic_function', 'object', 'функция', 'монотонный', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:bounded_function', 'object', 'функция', 'ограниченный', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:inverse_function', 'object', 'функция', 'обратный', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:composite_function', 'object', 'функция', 'составной', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:implicit_differentiation', 'object', 'дифференцирование', 'неявный', '', 'n', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:integration_by_parts', 'object', 'интегрирование', '', 'по часть:dat_pl', 'n', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:substitution_integration', 'object', 'интегрирование', '', 'заменой переменной', 'n', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:separable_differential_equation', 'object', 'уравнение', 'дифференциальный', 'с разделяющимися переменными', 'n', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:initial_value_problem', 'object', 'задача', 'начальный', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:ordinary_differential_equation', 'object', 'уравнение', 'обыкновенный дифференциальный', '', 'n', 'kb', 'world:calculus/120', 'kb', NULL),
  ('obj:boundary_value_problem', 'object', 'задача', 'краевой', '', 'f', 'kb', 'world:calculus/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rolle_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:taylor_polynomial', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:absolute_convergence', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:sequence_limit', 'is_a', 'obj:limit', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:monotonic_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:bounded_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:inverse_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:composite_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:implicit_differentiation', 'is_a', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:integration_by_parts', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:substitution_integration', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:separable_differential_equation', 'is_a', 'obj:differential_equation', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:initial_value_problem', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:ordinary_differential_equation', 'is_a', 'obj:differential_equation', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:boundary_value_problem', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:rolle_theorem', NULL, 52, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:taylor_polynomial', NULL, 53, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:absolute_convergence', NULL, 54, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:implicit_differentiation', NULL, 55, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:integration_by_parts', NULL, 56, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:initial_value_problem', NULL, 57, 'kb', 'world:calculus/120', 'kb'),
  ('obj:calculus', 'has_part', 'obj:boundary_value_problem', NULL, 58, 'kb', 'world:calculus/120', 'kb'),
  ('obj:rolle_theorem', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:integration_by_parts', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:substitution_integration', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:implicit_differentiation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:initial_value_problem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/120', 'kb'),
  ('obj:boundary_value_problem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:rolle_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'теорема Ролля — утверждение о существовании точки с нулевой производной у дифференцируемой функции, имеющей равные значения на концах отрезка', 'world:calculus/120 — Большая российская энциклопедия, статья «Теорема Ролля»'),
  ('obj:rolle_theorem', 2, 'fact', 'fact', '', 'Теорема Ролля является частным случаем теоремы о среднем.', 'world:calculus/120 — Большая российская энциклопедия, статья «Теорема Ролля»'),
  ('obj:taylor_polynomial', 1, 'essential', 'is_a', 'obj:concept', 'полином Тейлора — конечная сумма степеней приращения с коэффициентами из производных функции в одной точке', 'world:calculus/120 — Большая российская энциклопедия, статья «Ряд Тейлора»'),
  ('obj:taylor_polynomial', 2, 'fact', 'fact', '', 'Полином Тейлора приближает функцию около точки разложения.', 'world:calculus/120 — Большая российская энциклопедия, статья «Ряд Тейлора»'),
  ('obj:absolute_convergence', 1, 'essential', 'is_a', 'prop:property', 'абсолютная сходимость — свойство ряда сходиться после замены всех его членов их абсолютными значениями', 'world:calculus/120 — Большая российская энциклопедия, статья «Ряд»'),
  ('obj:absolute_convergence', 2, 'fact', 'fact', '', 'Из абсолютной сходимости ряда следует его обычная сходимость.', 'world:calculus/120 — Большая российская энциклопедия, статья «Ряд»'),
  ('obj:sequence_limit', 1, 'essential', 'is_a', 'obj:limit', 'предел последовательности — число, к которому приближаются её члены при увеличении их номеров', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Предел последовательности»'),
  ('obj:sequence_limit', 2, 'fact', 'fact', '', 'Последовательность может иметь не более одного конечного предела.', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Предел последовательности»'),
  ('obj:monotonic_function', 1, 'essential', 'is_a', 'obj:function', 'монотонная функция — функция, которая на промежутке только возрастает или только убывает', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Исследование функций»'),
  ('obj:bounded_function', 1, 'essential', 'is_a', 'obj:function', 'ограниченная функция — функция, значения которой на области не выходят за некоторую верхнюю и нижнюю границы', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Функции»'),
  ('obj:inverse_function', 1, 'essential', 'is_a', 'obj:function', 'обратная функция — функция, возвращающая аргумент исходной функции по её значению, если такое соответствие однозначно', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Обратная функция»'),
  ('obj:composite_function', 1, 'essential', 'is_a', 'obj:function', 'составная функция — функция, полученная последовательным применением одной функции к результату другой', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Сложная функция»'),
  ('obj:implicit_differentiation', 1, 'essential', 'is_a', 'obj:derivative', 'неявное дифференцирование — способ находить производную из уравнения, связывающего переменные', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Производная неявной функции»'),
  ('obj:integration_by_parts', 1, 'essential', 'is_a', 'obj:integral', 'интегрирование по частям — метод вычисления интеграла через производную произведения двух функций', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Интегрирование по частям»'),
  ('obj:substitution_integration', 1, 'essential', 'is_a', 'obj:integral', 'интегрирование заменой переменной — метод преобразования интеграла с введением нового аргумента', 'world:calculus/120 — учебник математики для 10–11 классов, раздел «Замена переменной в интеграле»'),
  ('obj:separable_differential_equation', 1, 'essential', 'is_a', 'obj:differential_equation', 'дифференциальное уравнение с разделяющимися переменными — уравнение, в котором переменные можно разделить по разные стороны равенства', 'world:calculus/120 — Большая российская энциклопедия, статья «Дифференциальное уравнение»'),
  ('obj:initial_value_problem', 1, 'essential', 'is_a', 'obj:task', 'задача с начальным условием — задача поиска решения дифференциального уравнения, удовлетворяющего заданному значению в начальной точке', 'world:calculus/120 — Большая российская энциклопедия, статья «Дифференциальное уравнение»'),
  ('obj:ordinary_differential_equation', 1, 'essential', 'is_a', 'obj:differential_equation', 'обыкновенное дифференциальное уравнение — дифференциальное уравнение с одной независимой переменной', 'world:calculus/120 — Большая российская энциклопедия, статья «Дифференциальное уравнение»'),
  ('obj:boundary_value_problem', 1, 'essential', 'is_a', 'obj:task', 'краевая задача — задача поиска решения дифференциального уравнения с условиями на границе области', 'world:calculus/120 — Большая российская энциклопедия, статья «Дифференциальное уравнение»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:rolle_theorem', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:taylor_polynomial', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:absolute_convergence', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:sequence_limit', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:monotonic_function', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:bounded_function', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:inverse_function', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:composite_function', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:implicit_differentiation', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:integration_by_parts', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:substitution_integration', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:separable_differential_equation', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:initial_value_problem', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:ordinary_differential_equation', 'world:calculus/120'),
  ('dom:science.mathematics.calculus', 'obj:boundary_value_problem', 'world:calculus/120');
