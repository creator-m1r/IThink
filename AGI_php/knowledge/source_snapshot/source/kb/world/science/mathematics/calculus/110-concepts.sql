-- Математический анализ: задача 110 — фундаментальные понятия пределов,
-- дифференцируемости, интегрирования, теорем и функциональных рядов.
-- Источники: учебник математики для 10–11 классов; Большая российская
-- энциклопедия, статьи «Предел», «Производная», «Интеграл», «Ряд».
-- Метка строк — source = 'world:calculus/110'.

DELETE FROM rita_concept WHERE source = 'world:calculus/110';
DELETE FROM rita_relation WHERE source = 'world:calculus/110';
DELETE FROM rita_essence WHERE source = 'world:calculus/110';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:one_sided_limit', 'object', 'предел', 'односторонний', '', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:infinite_limit', 'object', 'предел', 'бесконечный', '', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:epsilon_delta_definition', 'object', 'определение', 'эпсилон дельта', '', 'n', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:differentiability', 'object', 'дифференцируемость', '', '', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:indefinite_integral', 'object', 'интеграл', 'неопределённый', '', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:riemann_sum', 'object', 'сумма', '', 'Римана', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:fundamental_theorem_calculus', 'object', 'теорема', 'основной', 'математического анализа:gen_sg', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:lhopital_theorem', 'object', 'теорема', '', 'Лопиталя', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:bolzano_theorem', 'object', 'теорема', '', 'Больцано', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:weierstrass_theorem', 'object', 'теорема', '', 'Вейерштрасса', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:fermat_theorem', 'object', 'теорема', '', 'Ферма', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:maclaurin_series', 'object', 'ряд', '', 'Маклорена', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:radius_convergence', 'object', 'радиус', '', 'сходимость:gen_sg', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:uniform_convergence', 'object', 'сходимость', 'равномерный', '', 'f', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:cauchy_criterion', 'object', 'критерий', '', 'Коши', 'm', 'kb', 'world:calculus/110', 'kb', NULL),
  ('obj:remainder_term', 'object', 'член', 'остаточный', '', 'm', 'kb', 'world:calculus/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:one_sided_limit', 'is_a', 'obj:limit', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:infinite_limit', 'is_a', 'obj:limit', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:epsilon_delta_definition', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:differentiability', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:indefinite_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:riemann_sum', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:fundamental_theorem_calculus', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:lhopital_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:bolzano_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:weierstrass_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:fermat_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:maclaurin_series', 'is_a', 'obj:series', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:radius_convergence', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:uniform_convergence', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:cauchy_criterion', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:remainder_term', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:one_sided_limit', NULL, 46, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:infinite_limit', NULL, 47, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:differentiability', NULL, 48, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:indefinite_integral', NULL, 49, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:fundamental_theorem_calculus', NULL, 50, 'kb', 'world:calculus/110', 'kb'),
  ('obj:calculus', 'has_part', 'obj:maclaurin_series', NULL, 51, 'kb', 'world:calculus/110', 'kb'),
  ('obj:one_sided_limit', 'part_of', 'obj:calculus', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:indefinite_integral', 'part_of', 'obj:calculus', NULL, 1, 'kb', 'world:calculus/110', 'kb'),
  ('obj:maclaurin_series', 'part_of', 'obj:calculus', NULL, 1, 'kb', 'world:calculus/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:one_sided_limit', 1, 'essential', 'is_a', 'obj:limit', 'односторонний предел — предел функции при приближении аргумента к точке только справа или только слева', 'world:calculus/110'),
  ('obj:one_sided_limit', 2, 'fact', 'fact', '', 'Двусторонний предел существует, когда левый и правый односторонние пределы совпадают.', 'world:calculus/110'),
  ('obj:infinite_limit', 1, 'essential', 'is_a', 'obj:limit', 'бесконечный предел — предел, при котором значение функции неограниченно возрастает по модулю', 'world:calculus/110'),
  ('obj:infinite_limit', 2, 'fact', 'fact', '', 'Бесконечный предел описывает не конечное число, а неограниченное поведение функции.', 'world:calculus/110'),
  ('obj:epsilon_delta_definition', 1, 'essential', 'is_a', 'obj:concept', 'определение эпсилон дельта — точная формулировка предела через произвольно малую точность и достаточно близкое приближение аргумента', 'world:calculus/110'),
  ('obj:differentiability', 1, 'essential', 'is_a', 'prop:property', 'дифференцируемость — свойство функции иметь производную в рассматриваемой точке или на промежутке', 'world:calculus/110'),
  ('obj:differentiability', 2, 'fact', 'fact', '', 'Дифференцируемость функции в точке влечёт её непрерывность в этой точке.', 'world:calculus/110'),
  ('obj:indefinite_integral', 1, 'essential', 'is_a', 'obj:integral', 'неопределённый интеграл — множество всех первообразных данной функции', 'world:calculus/110'),
  ('obj:indefinite_integral', 2, 'fact', 'fact', '', 'Две первообразные одной функции отличаются на постоянную величину.', 'world:calculus/110'),
  ('obj:riemann_sum', 1, 'essential', 'is_a', 'obj:quantity', 'сумма Римана — сумма произведений значений функции на длины малых частей отрезка', 'world:calculus/110'),
  ('obj:fundamental_theorem_calculus', 1, 'essential', 'is_a', 'obj:theorem', 'основная теорема математического анализа — утверждение, связывающее производную и определённый интеграл', 'world:calculus/110'),
  ('obj:fundamental_theorem_calculus', 2, 'fact', 'fact', '', 'Основная теорема математического анализа позволяет вычислять определённый интеграл через первообразную.', 'world:calculus/110'),
  ('obj:lhopital_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'теорема Лопиталя — правило вычисления предела отношения через отношение производных при неопределённости ноль на ноль или бесконечность на бесконечность', 'world:calculus/110'),
  ('obj:bolzano_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'теорема Больцано — утверждение о нуле непрерывной функции, значения которой на концах отрезка имеют разные знаки', 'world:calculus/110'),
  ('obj:weierstrass_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'теорема Вейерштрасса — утверждение о достижении непрерывной функцией максимума и минимума на отрезке', 'world:calculus/110'),
  ('obj:fermat_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'теорема Ферма — утверждение о нулевой производной в точке локального экстремума при дифференцируемости функции', 'world:calculus/110'),
  ('obj:maclaurin_series', 1, 'essential', 'is_a', 'obj:series', 'ряд Маклорена — ряд Тейлора функции в точке ноль', 'world:calculus/110'),
  ('obj:maclaurin_series', 2, 'fact', 'fact', '', 'Ряд Маклорена представляет функцию степенями аргумента около нулевой точки при выполнении условий сходимости.', 'world:calculus/110'),
  ('obj:radius_convergence', 1, 'essential', 'is_a', 'obj:quantity', 'радиус сходимости — расстояние от центра степенного ряда до границы круга его сходимости', 'world:calculus/110'),
  ('obj:uniform_convergence', 1, 'essential', 'is_a', 'prop:property', 'равномерная сходимость — свойство последовательности функций приближаться к пределу с одной точностью на всей области', 'world:calculus/110'),
  ('obj:cauchy_criterion', 1, 'essential', 'is_a', 'obj:concept', 'критерий Коши — условие сходимости через произвольно малое расстояние между достаточно поздними членами последовательности или ряда', 'world:calculus/110'),
  ('obj:remainder_term', 1, 'essential', 'is_a', 'obj:quantity', 'остаточный член — разность между точным значением функции и её приближением конечной частью ряда', 'world:calculus/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:one_sided_limit', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:infinite_limit', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:epsilon_delta_definition', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:differentiability', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:indefinite_integral', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:riemann_sum', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:fundamental_theorem_calculus', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:lhopital_theorem', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:bolzano_theorem', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:weierstrass_theorem', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:fermat_theorem', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:maclaurin_series', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:radius_convergence', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:uniform_convergence', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:cauchy_criterion', 'world:calculus/110'),
  ('dom:science.mathematics.calculus', 'obj:remainder_term', 'world:calculus/110');
