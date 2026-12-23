-- Математический анализ: задача 160 — регулярность функций, обобщённые интегралы
-- и преобразования. Источники: Большая российская энциклопедия, статьи
-- «Интеграл Лебега», «Преобразование Фурье», «Дифференциальное уравнение»;
-- Л. Эванс, «Partial Differential Equations»; учебник математического анализа.
-- Метка строк — source = 'world:calculus/160'.

DELETE FROM rita_concept WHERE source = 'world:calculus/160';
DELETE FROM rita_relation WHERE source = 'world:calculus/160';
DELETE FROM rita_essence WHERE source = 'world:calculus/160';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:holder_continuity', 'object', 'непрерывность', 'гёльдеров', '', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:continuity_modulus', 'object', 'модуль', '', 'непрерывность:gen_sg', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:bounded_variation_function', 'object', 'функция', '', 'ограниченный:gen_sg_f вариация:gen_sg', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:measurable_function', 'object', 'функция', 'измеримый', '', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:lebesgue_integral', 'object', 'интеграл', '', 'Лебега', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:stieltjes_integral', 'object', 'интеграл', '', 'Стилтьеса', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:convolution', 'object', 'свёртка', '', '', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:fourier_transform', 'object', 'преобразование', '', 'Фурье', 'n', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:laplace_transform', 'object', 'преобразование', '', 'Лапласа', 'n', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:weak_derivative', 'object', 'производная', 'слабый', '', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:weak_solution', 'object', 'решение', 'слабый', '', 'n', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:partial_differential_equation', 'object', 'уравнение', 'дифференциальный', 'в частный:prep_pl производная:gen_pl', 'n', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:green_function', 'object', 'функция', '', 'Грина', 'f', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:curvilinear_integral', 'object', 'интеграл', 'криволинейный', '', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:surface_integral', 'object', 'интеграл', 'поверхностный', '', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:vector_integral', 'object', 'интеграл', 'векторный', '', 'm', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:sobolev_space', 'object', 'пространство', '', 'Соболева', 'n', 'kb', 'world:calculus/160', 'kb', NULL),
  ('obj:distribution_solution', 'object', 'решение', 'обобщённый', '', 'n', 'kb', 'world:calculus/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:holder_continuity', 'is_a', 'obj:continuity', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:continuity_modulus', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:bounded_variation_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:measurable_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:lebesgue_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:stieltjes_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:convolution', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:fourier_transform', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:laplace_transform', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:weak_derivative', 'is_a', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:weak_solution', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:partial_differential_equation', 'is_a', 'obj:differential_equation', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:green_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:curvilinear_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:surface_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:vector_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:sobolev_space', 'is_a', 'obj:set', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:distribution_solution', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:holder_continuity', NULL, 71, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:lebesgue_integral', NULL, 72, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:fourier_transform', NULL, 73, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:laplace_transform', NULL, 74, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:partial_differential_equation', NULL, 75, 'kb', 'world:calculus/160', 'kb'),
  ('obj:calculus', 'has_part', 'obj:surface_integral', NULL, 76, 'kb', 'world:calculus/160', 'kb'),
  ('obj:holder_continuity', 'part_of', 'obj:calculus', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:lebesgue_integral', 'part_of', 'obj:calculus', NULL, 2, 'kb', 'world:calculus/160', 'kb'),
  ('obj:partial_differential_equation', 'part_of', 'obj:calculus', NULL, 3, 'kb', 'world:calculus/160', 'kb'),
  ('obj:lebesgue_integral', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:fourier_transform', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:calculus/160', 'kb'),
  ('obj:laplace_transform', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:calculus/160', 'kb'),
  ('obj:partial_differential_equation', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:calculus/160', 'kb'),
  ('obj:curvilinear_integral', 'used_for', 'act:solve_tasks', NULL, 4, 'kb', 'world:calculus/160', 'kb'),
  ('obj:surface_integral', 'used_for', 'act:solve_tasks', NULL, 5, 'kb', 'world:calculus/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:holder_continuity', 1, 'essential', 'is_a', 'obj:continuity', 'непрерывность Гёльдера — свойство функции, при котором её изменение ограничено степенью расстояния между аргументами', 'world:calculus/160 — Большая российская энциклопедия, статья «Условия Гёльдера»'),
  ('obj:holder_continuity', 2, 'fact', 'fact', '', 'Липшицева непрерывность является частным случаем непрерывности Гёльдера.', 'world:calculus/160 — учебник математического анализа'),
  ('obj:continuity_modulus', 1, 'essential', 'is_a', 'obj:quantity', 'модуль непрерывности — величина, оценивающая наибольшее изменение функции при заданном расстоянии между аргументами', 'world:calculus/160 — учебник математического анализа'),
  ('obj:bounded_variation_function', 1, 'essential', 'is_a', 'obj:function', 'функция ограниченной вариации — функция, у которой суммарное изменение на отрезке имеет конечную верхнюю границу', 'world:calculus/160 — Большая российская энциклопедия, статья «Функция ограниченной вариации»'),
  ('obj:measurable_function', 1, 'essential', 'is_a', 'obj:function', 'измеримая функция — функция, прообраз каждого измеримого множества является измеримым множеством', 'world:calculus/160 — Большая российская энциклопедия, статья «Измеримая функция»'),
  ('obj:lebesgue_integral', 1, 'essential', 'is_a', 'obj:integral', 'интеграл Лебега — способ интегрирования измеримой функции по мере', 'world:calculus/160 — Большая российская энциклопедия, статья «Интеграл Лебега»'),
  ('obj:lebesgue_integral', 2, 'fact', 'fact', '', 'Интеграл Лебега обобщает интеграл Римана и позволяет интегрировать более широкий класс функций.', 'world:calculus/160 — учебник математического анализа'),
  ('obj:stieltjes_integral', 1, 'essential', 'is_a', 'obj:integral', 'интеграл Стилтьеса — интеграл, в котором приращения интегратора задают меру суммирования', 'world:calculus/160 — Большая российская энциклопедия, статья «Интеграл Стилтьеса»'),
  ('obj:convolution', 1, 'essential', 'is_a', 'obj:concept', 'свёртка — операция, объединяющая две функции интегрированием их произведения со сдвинутым аргументом', 'world:calculus/160 — Большая российская энциклопедия, статья «Свёртка»'),
  ('obj:fourier_transform', 1, 'essential', 'is_a', 'obj:concept', 'преобразование Фурье — представление функции через частотные составляющие с помощью интегрального преобразования', 'world:calculus/160 — Большая российская энциклопедия, статья «Фурье преобразование»'),
  ('obj:fourier_transform', 2, 'fact', 'fact', '', 'Преобразование Фурье переводит описание сигнала из временной области в частотную область.', 'world:calculus/160 — учебник математического анализа'),
  ('obj:laplace_transform', 1, 'essential', 'is_a', 'obj:concept', 'преобразование Лапласа — интегральное преобразование функции времени в функцию комплексного аргумента', 'world:calculus/160 — Большая российская энциклопедия, статья «Лапласа преобразование»'),
  ('obj:weak_derivative', 1, 'essential', 'is_a', 'obj:derivative', 'слабая производная — обобщённая производная, определённая через интегральное равенство с гладкими пробными функциями', 'world:calculus/160 — Л. Эванс, «Partial Differential Equations»'),
  ('obj:weak_solution', 1, 'essential', 'is_a', 'obj:concept', 'слабое решение — функция, удовлетворяющая дифференциальному уравнению в интегральном смысле', 'world:calculus/160 — Л. Эванс, «Partial Differential Equations»'),
  ('obj:partial_differential_equation', 1, 'essential', 'is_a', 'obj:differential_equation', 'уравнение в частных производных — дифференциальное уравнение с частными производными функции нескольких переменных', 'world:calculus/160 — Большая российская энциклопедия, статья «Дифференциальное уравнение»'),
  ('obj:green_function', 1, 'essential', 'is_a', 'obj:function', 'функция Грина — функция, с помощью которой строят решение линейной краевой задачи через её источник', 'world:calculus/160 — Л. Эванс, «Partial Differential Equations»'),
  ('obj:curvilinear_integral', 1, 'essential', 'is_a', 'obj:integral', 'криволинейный интеграл — интеграл функции вдоль заданной кривой', 'world:calculus/160 — учебник математического анализа'),
  ('obj:surface_integral', 1, 'essential', 'is_a', 'obj:integral', 'поверхностный интеграл — интеграл функции по заданной поверхности', 'world:calculus/160 — учебник математического анализа'),
  ('obj:vector_integral', 1, 'essential', 'is_a', 'obj:integral', 'векторный интеграл — интеграл, значение которого является вектором или получается из векторного поля', 'world:calculus/160 — учебник математического анализа'),
  ('obj:sobolev_space', 1, 'essential', 'is_a', 'obj:set', 'пространство Соболева — пространство функций, у которых сама функция и слабые производные имеют заданную интегрируемость', 'world:calculus/160 — Л. Эванс, «Partial Differential Equations»'),
  ('obj:distribution_solution', 1, 'essential', 'is_a', 'obj:concept', 'обобщённое решение — решение уравнения, понимаемое в смысле распределений и допускающее менее гладкие функции', 'world:calculus/160 — Л. Эванс, «Partial Differential Equations»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:holder_continuity', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:continuity_modulus', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:bounded_variation_function', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:measurable_function', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:lebesgue_integral', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:stieltjes_integral', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:convolution', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:fourier_transform', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:laplace_transform', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:weak_derivative', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:weak_solution', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:partial_differential_equation', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:green_function', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:curvilinear_integral', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:surface_integral', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:vector_integral', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:sobolev_space', 'world:calculus/160'),
  ('dom:science.mathematics.calculus', 'obj:distribution_solution', 'world:calculus/160');
