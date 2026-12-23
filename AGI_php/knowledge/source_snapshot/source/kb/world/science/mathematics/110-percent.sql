-- Математика, задача 110: отношения, доли, проценты и текстовые задачи.
-- Метка строк — source = 'world:mathematics/110'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики (5–9 классы), «Математический энциклопедический словарь».

DELETE FROM rita_concept WHERE source = 'world:mathematics/110';
DELETE FROM rita_relation WHERE source = 'world:mathematics/110';
DELETE FROM rita_essence WHERE source = 'world:mathematics/110';
DELETE FROM rita_domain_member WHERE source = 'world:mathematics/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ratio', 'object', 'отношение', 'числовой', '', 'n', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:arithmetic_mean', 'object', 'среднее', 'арифметический', '', 'n', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:rounding', 'object', 'округление', '', '', 'n', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:scale', 'object', 'масштаб', '', '', 'm', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:motion_problem', 'object', 'задача', 'движение', 'скорость:gen_sg время:gen_sg расстояние:gen_sg', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:unknown', 'object', 'величина', 'неизвестный', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:answer_math', 'object', 'ответ', 'математический', '', 'm', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:checking', 'object', 'проверка', '', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:diagram', 'object', 'диаграмма', '', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:share', 'object', 'доля', '', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:whole', 'object', 'целое', '', '', 'n', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:part_of_whole', 'object', 'часть', '', 'целое:gen_sg', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:percent_change', 'object', 'изменение', 'процентный', '', 'n', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:direct_proportion', 'object', 'пропорциональность', 'прямой', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL),
  ('obj:inverse_proportion', 'object', 'пропорциональность', 'обратный', '', 'f', 'kb', 'world:mathematics/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ratio', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:arithmetic_mean', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:rounding', 'is_a', 'obj:mathematical_operation', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:scale', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:motion_problem', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:unknown', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:answer_math', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:checking', 'is_a', 'obj:mathematical_operation', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:diagram', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:share', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:whole', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:part_of_whole', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:percent_change', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:direct_proportion', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:inverse_proportion', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:proportion', 'has_part', 'obj:ratio', 2, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:equation', 'has_part', 'obj:unknown', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:motion_problem', 'has_part', 'obj:speed', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:motion_problem', 'has_part', 'obj:time', NULL, 2, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:motion_problem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:checking', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:diagram', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:mathematics/110', 'kb'),
  ('obj:data_table', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ratio', 1, 'essential', 'is_a', 'obj:quantity', 'числовое отношение — частное от деления одного числа на другое ненулевое число', 'world:mathematics/110'),
  ('obj:ratio', 2, 'fact', 'fact', '', 'Отношение чисел не меняется, если оба числа умножить или разделить на одно и то же ненулевое число.', 'world:mathematics/110'),
  ('obj:arithmetic_mean', 1, 'essential', 'is_a', 'obj:quantity', 'арифметическое среднее — частное от деления суммы чисел на их количество', 'world:mathematics/110'),
  ('obj:arithmetic_mean', 2, 'fact', 'fact', '', 'Среднее арифметическое находится между наименьшим и наибольшим числами ряда.', 'world:mathematics/110'),
  ('obj:rounding', 1, 'essential', 'is_a', 'obj:mathematical_operation', 'округление — замена числа близким числом с меньшим количеством значащих цифр по установленному правилу', 'world:mathematics/110'),
  ('obj:rounding', 2, 'fact', 'fact', '', 'При округлении до разряда цифра следующего разряда определяет, увеличивать ли сохраняемую цифру.', 'world:mathematics/110'),
  ('obj:scale', 1, 'essential', 'is_a', 'obj:quantity', 'масштаб — отношение длины изображения к соответствующей длине изображаемого предмета', 'world:mathematics/110'),
  ('obj:scale', 2, 'fact', 'fact', '', 'Масштаб один к ста означает, что единица длины на изображении соответствует ста таким единицам на предмете.', 'world:mathematics/110'),
  ('obj:motion_problem', 1, 'essential', 'is_a', 'obj:task', 'движение задача скорости времени расстояния — математическая задача, в которой связывают скорость, время и расстояние', 'world:mathematics/110'),
  ('obj:motion_problem', 2, 'fact', 'fact', '', 'В задачах о равномерном движении расстояние равно произведению скорости на время.', 'world:mathematics/110'),
  ('obj:unknown', 1, 'essential', 'is_a', 'obj:quantity', 'неизвестная величина — величина, значение которой требуется найти в задаче или уравнении', 'world:mathematics/110'),
  ('obj:unknown', 2, 'fact', 'fact', '', 'Неизвестное обозначают буквой и находят по условию задачи или уравнению.', 'world:mathematics/110'),
  ('obj:answer_math', 1, 'essential', 'is_a', 'obj:concept', 'математический ответ — значение или утверждение, полученное после решения задачи', 'world:mathematics/110'),
  ('obj:answer_math', 2, 'fact', 'fact', '', 'Математический ответ должен соответствовать вопросу задачи и единице измерения величины.', 'world:mathematics/110'),
  ('obj:checking', 1, 'essential', 'is_a', 'obj:mathematical_operation', 'проверка решения — сопоставление результата с условием задачи или подстановка результата в исходное уравнение', 'world:mathematics/110'),
  ('obj:checking', 2, 'fact', 'fact', '', 'Проверка решения может выявить ошибку в вычислении или несоответствие ответа условию.', 'world:mathematics/110'),
  ('obj:diagram', 1, 'essential', 'is_a', 'obj:concept', 'диаграмма — графическое представление числовых данных с помощью геометрических образов', 'world:mathematics/110'),
  ('obj:diagram', 2, 'fact', 'fact', '', 'Столбчатая диаграмма сравнивает значения длинами или высотами столбцов.', 'world:mathematics/110'),
  ('obj:share', 1, 'essential', 'is_a', 'obj:quantity', 'доля — часть целого, выраженная отношением этой части к целому', 'world:mathematics/110'),
  ('obj:share', 2, 'fact', 'fact', '', 'Долю можно записать дробью, десятичным числом или процентом.', 'world:mathematics/110'),
  ('obj:whole', 1, 'essential', 'is_a', 'obj:quantity', 'целое — величина или совокупность, рассматриваемая полностью', 'world:mathematics/110'),
  ('obj:whole', 2, 'fact', 'fact', '', 'Целое принимают за сто процентов, когда его части выражают в процентах.', 'world:mathematics/110'),
  ('obj:part_of_whole', 1, 'essential', 'is_a', 'obj:quantity', 'часть целого — величина, входящая в состав целого и меньшая либо равная ему', 'world:mathematics/110'),
  ('obj:part_of_whole', 2, 'fact', 'fact', '', 'Отношение части целого к целому называют долей.', 'world:mathematics/110'),
  ('obj:percent_change', 1, 'essential', 'is_a', 'obj:quantity', 'процентное изменение — изменение величины, выраженное в процентах от исходного значения', 'world:mathematics/110'),
  ('obj:percent_change', 2, 'fact', 'fact', '', 'Процентное изменение вычисляют как отношение изменения к исходному значению, умноженное на сто процентов.', 'world:mathematics/110'),
  ('obj:direct_proportion', 1, 'essential', 'is_a', 'obj:concept', 'прямая пропорциональность — зависимость, при которой отношение соответствующих значений двух величин постоянно', 'world:mathematics/110'),
  ('obj:direct_proportion', 2, 'fact', 'fact', '', 'При прямой пропорциональности увеличение одной величины во столько же раз увеличивает другую.', 'world:mathematics/110'),
  ('obj:inverse_proportion', 1, 'essential', 'is_a', 'obj:concept', 'обратная пропорциональность — зависимость, при которой произведение соответствующих значений двух величин постоянно', 'world:mathematics/110'),
  ('obj:inverse_proportion', 2, 'fact', 'fact', '', 'При обратной пропорциональности увеличение одной величины во столько же раз уменьшает другую.', 'world:mathematics/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:ratio', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:arithmetic_mean', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:rounding', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:scale', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:motion_problem', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:unknown', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:answer_math', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:checking', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:diagram', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:share', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:whole', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:part_of_whole', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:percent_change', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:direct_proportion', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:inverse_proportion', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:task', 'world:mathematics/110'),
  ('dom:science.mathematics', 'obj:data_table', 'world:mathematics/110');
