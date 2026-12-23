-- Математический анализ: задача 150 — основные типы функций и характеристики.
-- Источники: учебник математики для 10–11 классов; Большая российская энциклопедия,
-- статьи «Функция», «Многочлен», «Показательная функция» и «Логарифмическая функция».
-- Метка строк — source = 'world:calculus/150'.

DELETE FROM rita_concept WHERE source = 'world:calculus/150';
DELETE FROM rita_relation WHERE source = 'world:calculus/150';
DELETE FROM rita_essence WHERE source = 'world:calculus/150';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/150';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:polynomial_function', 'object', 'функция', 'многочленный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:rational_function', 'object', 'функция', 'рациональный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:linear_function', 'object', 'функция', 'линейный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:quadratic_function', 'object', 'функция', 'квадратичный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:exponential_function', 'object', 'функция', 'показательный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:logarithmic_function', 'object', 'функция', 'логарифмический', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:piecewise_function', 'object', 'функция', 'кусочно заданный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:parametric_function', 'object', 'функция', 'параметрический', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:periodic_function', 'object', 'функция', 'периодический', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:even_function', 'object', 'функция', 'чётный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:odd_function', 'object', 'функция', 'нечётный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:elementary_function', 'object', 'функция', 'элементарный', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:function_zero', 'object', 'нуль', '', 'функция:gen_sg', 'm', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:function_range', 'object', 'область', '', 'значение:gen_pl функция:gen_sg', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:lipschitz_function', 'object', 'функция', 'липшицев', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:convex_function', 'object', 'функция', 'выпуклый', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:concave_function', 'object', 'функция', 'вогнутый', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:singularity', 'object', 'особенность', '', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL),
  ('obj:removable_singularity', 'object', 'особенность', 'устранимый', '', 'f', 'kb', 'world:calculus/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:polynomial_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:rational_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:linear_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:quadratic_function', 'is_a', 'obj:polynomial_function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:exponential_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:logarithmic_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:piecewise_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:parametric_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:periodic_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:even_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:odd_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:elementary_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:function_zero', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:function_range', 'is_a', 'obj:set', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:lipschitz_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:convex_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:concave_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:singularity', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:removable_singularity', 'is_a', 'obj:singularity', NULL, 1, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:polynomial_function', NULL, 63, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:rational_function', NULL, 64, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:exponential_function', NULL, 65, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:logarithmic_function', NULL, 66, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:periodic_function', NULL, 67, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:function_zero', NULL, 68, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:function_range', NULL, 69, 'kb', 'world:calculus/150', 'kb'),
  ('obj:calculus', 'has_part', 'obj:singularity', NULL, 70, 'kb', 'world:calculus/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:polynomial_function', 1, 'essential', 'is_a', 'obj:function', 'многочленная функция — функция, заданная многочленом от аргумента', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Многочлены»'),
  ('obj:polynomial_function', 2, 'fact', 'fact', '', 'Степень многочленной функции равна наибольшей степени аргумента с ненулевым коэффициентом.', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Многочлены»'),
  ('obj:rational_function', 1, 'essential', 'is_a', 'obj:function', 'рациональная функция — функция, равная отношению двух многочленов там, где знаменатель не равен нулю', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Рациональные функции»'),
  ('obj:linear_function', 1, 'essential', 'is_a', 'obj:function', 'линейная функция — функция, заданная выражением, в котором аргумент умножается на постоянный коэффициент и к результату прибавляется постоянное число', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Линейная функция»'),
  ('obj:quadratic_function', 1, 'essential', 'is_a', 'obj:polynomial_function', 'квадратичная функция — многочленная функция второй степени', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Квадратичная функция»'),
  ('obj:exponential_function', 1, 'essential', 'is_a', 'obj:function', 'показательная функция — функция, у которой постоянное положительное основание возводится в переменную степень', 'world:calculus/150 — Большая российская энциклопедия, статья «Показательная функция»'),
  ('obj:logarithmic_function', 1, 'essential', 'is_a', 'obj:function', 'логарифмическая функция — функция, обратная показательной функции с тем же основанием', 'world:calculus/150 — Большая российская энциклопедия, статья «Логарифмическая функция»'),
  ('obj:piecewise_function', 1, 'essential', 'is_a', 'obj:function', 'кусочно заданная функция — функция, определённая разными формулами на разных частях области определения', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Функции»'),
  ('obj:parametric_function', 1, 'essential', 'is_a', 'obj:function', 'параметрическая функция — функция, значения которой задаются через вспомогательный параметр', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Параметрические уравнения»'),
  ('obj:periodic_function', 1, 'essential', 'is_a', 'obj:function', 'периодическая функция — функция, значения которой повторяются через некоторый ненулевой период', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Тригонометрические функции»'),
  ('obj:even_function', 1, 'essential', 'is_a', 'obj:function', 'чётная функция — функция, значения которой одинаковы для противоположных аргументов из области определения', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Чётность функции»'),
  ('obj:odd_function', 1, 'essential', 'is_a', 'obj:function', 'нечётная функция — функция, значения которой для противоположных аргументов противоположны', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Чётность функции»'),
  ('obj:elementary_function', 1, 'essential', 'is_a', 'obj:function', 'элементарная функция — функция, полученная из основных элементарных функций конечным числом алгебраических операций и композиции', 'world:calculus/150 — Большая российская энциклопедия, статья «Элементарные функции»'),
  ('obj:function_zero', 1, 'essential', 'is_a', 'obj:quantity', 'нуль функции — значение аргумента, при котором значение функции равно нулю', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Нули функции»'),
  ('obj:function_range', 1, 'essential', 'is_a', 'obj:set', 'область значений функции — множество всех значений, которые принимает функция на своей области определения', 'world:calculus/150 — учебник математики для 10–11 классов, раздел «Функции»'),
  ('obj:lipschitz_function', 1, 'essential', 'is_a', 'obj:function', 'липшицева функция — функция, для которой изменение значения ограничено постоянной величиной, умноженной на изменение аргумента', 'world:calculus/150 — Л. А. Люстерник, В. И. Соболев, «Элементы функционального анализа»'),
  ('obj:convex_function', 1, 'essential', 'is_a', 'obj:function', 'выпуклая функция — функция, график которой на отрезке лежит не выше хорды между концами отрезка', 'world:calculus/150 — Большая российская энциклопедия, статья «Выпуклая функция»'),
  ('obj:concave_function', 1, 'essential', 'is_a', 'obj:function', 'вогнутая функция — функция, график которой на отрезке лежит не ниже хорды между концами отрезка', 'world:calculus/150 — Большая российская энциклопедия, статья «Выпуклая функция»'),
  ('obj:singularity', 1, 'essential', 'is_a', 'obj:concept', 'особенность — точка, в которой функция или другое математическое выражение теряет обычное свойство регулярности', 'world:calculus/150 — Большая российская энциклопедия, статья «Особая точка»'),
  ('obj:removable_singularity', 1, 'essential', 'is_a', 'obj:singularity', 'устранимая особенность — особенность, после устранения которой функцию можно сделать непрерывной в данной точке', 'world:calculus/150 — Большая российская энциклопедия, статья «Особая точка»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:polynomial_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:rational_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:linear_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:quadratic_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:exponential_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:logarithmic_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:piecewise_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:parametric_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:periodic_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:even_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:odd_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:elementary_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:function_zero', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:function_range', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:lipschitz_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:convex_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:concave_function', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:singularity', 'world:calculus/150'),
  ('dom:science.mathematics.calculus', 'obj:removable_singularity', 'world:calculus/150');
