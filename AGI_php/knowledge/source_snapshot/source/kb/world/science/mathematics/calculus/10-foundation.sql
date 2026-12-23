-- Математический анализ: область и основные понятия — предел, производная, интеграл,
-- первообразная, непрерывность, экстремумы, ряды и последовательности.
-- Метка строк — source = 'world:calculus/10'. Сведения: учебник математики для 10–11 классов;
-- Большая российская энциклопедия, статьи «Математический анализ», «Производная», «Интеграл».

DELETE FROM rita_concept WHERE source = 'world:calculus/10';
DELETE FROM rita_relation WHERE source = 'world:calculus/10';
DELETE FROM rita_essence WHERE source = 'world:calculus/10';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:calculus', 'object', 'анализ', 'математический', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:limit', 'object', 'предел', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:derivative', 'object', 'производная', '', '', 'f', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:integral', 'object', 'интеграл', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:primitive', 'object', 'функция', 'первообразный', '', 'f', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:continuity', 'object', 'непрерывность', '', '', 'f', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:rate_of_change', 'object', 'скорость', '', 'изменение:gen_sg', 'f', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:extremum', 'object', 'экстремум', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:maximum', 'object', 'максимум', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:minimum', 'object', 'минимум', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:series', 'object', 'ряд', '', '', 'm', 'kb', 'world:calculus/10', 'kb', NULL),
  ('obj:sequence', 'object', 'последовательность', '', '', 'f', 'kb', 'world:calculus/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:calculus', 'is_a', 'obj:mathematics', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:limit', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:derivative', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:integral', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:primitive', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:continuity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:rate_of_change', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:extremum', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:maximum', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:minimum', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:series', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:sequence', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:limit', NULL, 1, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:derivative', NULL, 2, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:integral', NULL, 3, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:primitive', NULL, 4, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:function', NULL, 5, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:graph', NULL, 6, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:continuity', NULL, 7, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:tangent', NULL, 8, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:rate_of_change', NULL, 9, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:extremum', NULL, 10, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:maximum', NULL, 11, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:minimum', NULL, 12, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:series', NULL, 13, 'kb', 'world:calculus/10', 'kb'),
  ('obj:calculus', 'has_part', 'obj:sequence', NULL, 14, 'kb', 'world:calculus/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:calculus', 1, 'essential', 'is_a', 'obj:mathematics', 'математический анализ — раздел математики о пределах, производных, интегралах и изменении функций', 'world:calculus/10'),
  ('obj:calculus', 2, 'fact', 'fact', '', 'Математический анализ применяют для изучения непрерывного изменения величин.', 'world:calculus/10'),
  ('obj:limit', 1, 'essential', 'is_a', 'obj:concept', 'предел — значение, к которому приближается величина или функция при заданном приближении', 'world:calculus/10'),
  ('obj:limit', 2, 'fact', 'fact', '', 'Предел описывает поведение функции около точки или при неограниченном росте аргумента.', 'world:calculus/10'),
  ('obj:derivative', 1, 'essential', 'is_a', 'obj:concept', 'производная — предел отношения изменения функции к изменению её аргумента', 'world:calculus/10'),
  ('obj:derivative', 2, 'fact', 'fact', '', 'Производная показывает мгновенную скорость изменения функции.', 'world:calculus/10'),
  ('obj:integral', 1, 'essential', 'is_a', 'obj:concept', 'интеграл — результат суммирования бесконечно малых величин по промежутку', 'world:calculus/10'),
  ('obj:integral', 2, 'fact', 'fact', '', 'Определённый интеграл функции на отрезке связан с площадью под её графиком.', 'world:calculus/10'),
  ('obj:primitive', 1, 'essential', 'is_a', 'obj:concept', 'первообразная функция — функция, производная которой равна данной функции', 'world:calculus/10'),
  ('obj:primitive', 2, 'fact', 'fact', '', 'Все первообразные одной функции отличаются на постоянное слагаемое.', 'world:calculus/10'),
  ('obj:function', 3, 'fact', 'fact', '', 'В математическом анализе функцию исследуют по её пределам, производным и интегралам.', 'world:calculus/10'),
  ('obj:graph', 3, 'fact', 'fact', '', 'По графику функции можно увидеть её рост, убывание и точки экстремума.', 'world:calculus/10'),
  ('obj:continuity', 1, 'essential', 'is_a', 'prop:property', 'непрерывность — свойство функции изменяться без скачка в рассматриваемой точке', 'world:calculus/10'),
  ('obj:continuity', 2, 'fact', 'fact', '', 'Непрерывность функции в точке означает, что её предел в этой точке равен значению функции.', 'world:calculus/10'),
  ('obj:tangent', 3, 'fact', 'fact', '', 'В математическом анализе касательная к графику функции показывает направление её изменения в точке.', 'world:calculus/10'),
  ('obj:rate_of_change', 1, 'essential', 'is_a', 'obj:quantity', 'скорость изменения — величина, показывающая, насколько изменяется одна величина при изменении другой', 'world:calculus/10'),
  ('obj:rate_of_change', 2, 'fact', 'fact', '', 'Производная функции является её мгновенной скоростью изменения.', 'world:calculus/10'),
  ('obj:extremum', 1, 'essential', 'is_a', 'obj:concept', 'экстремум — точка или значение, в котором функция имеет локальный максимум или минимум', 'world:calculus/10'),
  ('obj:extremum', 2, 'fact', 'fact', '', 'Экстремум функции может быть максимумом или минимумом.', 'world:calculus/10'),
  ('obj:maximum', 1, 'essential', 'is_a', 'obj:quantity', 'максимум — наибольшее значение функции на рассматриваемом множестве', 'world:calculus/10'),
  ('obj:maximum', 2, 'fact', 'fact', '', 'Максимум на отрезке сравнивают со значениями функции на его концах и внутри него.', 'world:calculus/10'),
  ('obj:minimum', 1, 'essential', 'is_a', 'obj:quantity', 'минимум — наименьшее значение функции на рассматриваемом множестве', 'world:calculus/10'),
  ('obj:minimum', 2, 'fact', 'fact', '', 'Минимум на отрезке сравнивают со значениями функции на его концах и внутри него.', 'world:calculus/10'),
  ('obj:series', 1, 'essential', 'is_a', 'obj:concept', 'ряд — выражение, составленное последовательным сложением членов бесконечной последовательности', 'world:calculus/10'),
  ('obj:series', 2, 'fact', 'fact', '', 'Ряд называют сходящимся, если последовательность его частичных сумм имеет конечный предел.', 'world:calculus/10'),
  ('obj:sequence', 1, 'essential', 'is_a', 'obj:concept', 'последовательность — функция, заданная на множестве натуральных номеров членов', 'world:calculus/10'),
  ('obj:sequence', 2, 'fact', 'fact', '', 'Члены последовательности нумеруют натуральными числами.', 'world:calculus/10');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('максимум', 'gen_sg', 'максимума', NULL),
  ('минимум', 'gen_sg', 'минимума', NULL);

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:calculus', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:limit', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:derivative', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:integral', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:primitive', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:function', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:graph', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:continuity', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:tangent', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:rate_of_change', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:extremum', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:maximum', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:minimum', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:series', 'world:calculus/10'),
  ('dom:science.mathematics.calculus', 'obj:sequence', 'world:calculus/10');
