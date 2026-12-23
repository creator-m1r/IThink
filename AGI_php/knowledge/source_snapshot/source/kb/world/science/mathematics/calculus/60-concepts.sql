-- Математический анализ: новые основные понятия задачи 60.
-- Метка строк — source = 'world:calculus/60'. Сведения: учебник математики для 10–11 классов;
-- Большая российская энциклопедия, статьи «Математический анализ», «Дифференциал», «Ряд».

DELETE FROM rita_concept WHERE source = 'world:calculus/60';
DELETE FROM rita_relation WHERE source = 'world:calculus/60';
DELETE FROM rita_essence WHERE source = 'world:calculus/60';
DELETE FROM rita_domain_member WHERE source = 'world:calculus/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:differential', 'object', 'дифференциал', '', '', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:higher_derivative', 'object', 'производная', 'высший порядок', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:partial_derivative', 'object', 'производная', 'частный', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:multivariable_function', 'object', 'функция', 'многопеременный', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:implicit_function', 'object', 'функция', 'неявный', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:parameter_calculus', 'object', 'параметр', '', '', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:asymptote', 'object', 'асимптота', '', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:convexity', 'object', 'выпуклость', '', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:concavity', 'object', 'вогнутость', '', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:uniform_continuity', 'object', 'непрерывность', 'равномерный', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:integrability', 'object', 'интегрируемость', '', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:improper_integral', 'object', 'интеграл', 'несобственный', '', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:power_series', 'object', 'ряд', 'степенной', '', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:taylor_series', 'object', 'ряд', '', 'Тейлора', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:fourier_series', 'object', 'ряд', '', 'Фурье', 'm', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:differential_equation', 'object', 'уравнение', 'дифференциальный', '', 'n', 'kb', 'world:calculus/60', 'kb', NULL),
  ('obj:vector_function', 'object', 'функция', 'векторный', '', 'f', 'kb', 'world:calculus/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:differential', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:higher_derivative', 'is_a', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:partial_derivative', 'is_a', 'obj:derivative', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:multivariable_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:implicit_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:parameter_calculus', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:asymptote', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:convexity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:concavity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:uniform_continuity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:integrability', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:improper_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:power_series', 'is_a', 'obj:series', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:taylor_series', 'is_a', 'obj:series', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:fourier_series', 'is_a', 'obj:series', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:differential_equation', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:vector_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:calculus/60', 'kb'),
  ('obj:calculus', 'has_part', 'obj:differential', NULL, 24, 'kb', 'world:calculus/60', 'kb'),
  ('obj:calculus', 'has_part', 'obj:asymptote', NULL, 25, 'kb', 'world:calculus/60', 'kb'),
  ('obj:calculus', 'has_part', 'obj:improper_integral', NULL, 26, 'kb', 'world:calculus/60', 'kb'),
  ('obj:calculus', 'has_part', 'obj:power_series', NULL, 27, 'kb', 'world:calculus/60', 'kb'),
  ('obj:calculus', 'has_part', 'obj:differential_equation', NULL, 28, 'kb', 'world:calculus/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:differential', 1, 'essential', 'is_a', 'obj:quantity', 'дифференциал — главная линейная часть приращения функции при малом приращении аргумента', 'world:calculus/60'),
  ('obj:differential', 2, 'fact', 'fact', '', 'Дифференциал функции равен произведению её производной на дифференциал аргумента.', 'world:calculus/60'),
  ('obj:higher_derivative', 1, 'essential', 'is_a', 'obj:derivative', 'производная высшего порядка — производная, полученная повторным дифференцированием функции', 'world:calculus/60'),
  ('obj:higher_derivative', 2, 'fact', 'fact', '', 'Вторая производная показывает изменение первой производной.', 'world:calculus/60'),
  ('obj:partial_derivative', 1, 'essential', 'is_a', 'obj:derivative', 'частная производная — производная функции нескольких переменных по одной переменной при фиксированных остальных', 'world:calculus/60'),
  ('obj:partial_derivative', 2, 'fact', 'fact', '', 'Частные производные используют при исследовании функций нескольких переменных.', 'world:calculus/60'),
  ('obj:multivariable_function', 1, 'essential', 'is_a', 'obj:function', 'многопеременная функция — функция, зависящая от двух или более аргументов', 'world:calculus/60'),
  ('obj:implicit_function', 1, 'essential', 'is_a', 'obj:function', 'неявная функция — функция, заданная уравнением, связывающим аргумент и значение без явного выражения одного через другое', 'world:calculus/60'),
  ('obj:parameter_calculus', 1, 'essential', 'is_a', 'obj:quantity', 'параметр — величина, постоянная в одной задаче и определяющая вид или свойства функции', 'world:calculus/60'),
  ('obj:asymptote', 1, 'essential', 'is_a', 'obj:line', 'асимптота — прямая, к которой приближается график функции при стремлении аргумента или функции к предельному значению', 'world:calculus/60'),
  ('obj:asymptote', 2, 'fact', 'fact', '', 'Асимптота бывает вертикальной, горизонтальной или наклонной.', 'world:calculus/60'),
  ('obj:convexity', 1, 'essential', 'is_a', 'prop:property', 'выпуклость — свойство графика функции лежать не ниже хорды между любыми двумя его точками', 'world:calculus/60'),
  ('obj:concavity', 1, 'essential', 'is_a', 'prop:property', 'вогнутость — свойство графика функции лежать не выше хорды между любыми двумя его точками', 'world:calculus/60'),
  ('obj:uniform_continuity', 1, 'essential', 'is_a', 'prop:property', 'равномерная непрерывность — свойство функции сохранять один и тот же контроль изменения на всей области определения', 'world:calculus/60'),
  ('obj:integrability', 1, 'essential', 'is_a', 'prop:property', 'интегрируемость — свойство функции иметь определённый интеграл на заданном промежутке', 'world:calculus/60'),
  ('obj:improper_integral', 1, 'essential', 'is_a', 'obj:integral', 'несобственный интеграл — интеграл на неограниченном промежутке или от неограниченной функции', 'world:calculus/60'),
  ('obj:power_series', 1, 'essential', 'is_a', 'obj:series', 'степенной ряд — ряд из степеней переменной с числовыми коэффициентами', 'world:calculus/60'),
  ('obj:taylor_series', 1, 'essential', 'is_a', 'obj:series', 'ряд Тейлора — степенной ряд из производных функции в одной точке', 'world:calculus/60'),
  ('obj:fourier_series', 1, 'essential', 'is_a', 'obj:series', 'ряд Фурье — ряд из синусов и косинусов, представляющий периодическую функцию', 'world:calculus/60'),
  ('obj:differential_equation', 1, 'essential', 'is_a', 'obj:concept', 'дифференциальное уравнение — уравнение, содержащее неизвестную функцию и её производные', 'world:calculus/60'),
  ('obj:differential_equation', 2, 'fact', 'fact', '', 'Решением дифференциального уравнения является функция, которая удовлетворяет этому уравнению.', 'world:calculus/60'),
  ('obj:vector_function', 1, 'essential', 'is_a', 'obj:function', 'векторная функция — функция, значениями которой являются векторы', 'world:calculus/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.calculus', 'obj:differential', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:higher_derivative', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:partial_derivative', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:multivariable_function', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:implicit_function', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:parameter_calculus', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:asymptote', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:convexity', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:concavity', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:uniform_continuity', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:integrability', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:improper_integral', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:power_series', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:taylor_series', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:fourier_series', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:differential_equation', 'world:calculus/60'),
  ('dom:science.mathematics.calculus', 'obj:vector_function', 'world:calculus/60');
