-- Математика, задача 120: строение текстовой задачи, вычисление и представление данных.
-- Метка строк — source = 'world:mathematics/120'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики (5–9 классы), «Математический энциклопедический словарь».

DELETE FROM rita_concept WHERE source = 'world:mathematics/120';
DELETE FROM rita_relation WHERE source = 'world:mathematics/120';
DELETE FROM rita_essence WHERE source = 'world:mathematics/120';
DELETE FROM rita_domain_member WHERE source = 'world:mathematics/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:word_problem', 'object', 'задача', 'текстовый', '', 'f', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:problem_condition', 'object', 'условие', 'задачный', '', 'n', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:problem_question', 'object', 'вопрос', 'задачный', '', 'm', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:problem_solution', 'object', 'решение', '', 'задача:gen_sg', 'n', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:given_data', 'object', 'данные', '', '', 'n', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:unit_conversion', 'object', 'перевод', '', 'единица:gen_pl', 'm', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:percentage_point', 'object', 'пункт', 'процентный', '', 'm', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:bar_diagram', 'object', 'диаграмма', 'столбчатый', '', 'f', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:circle_diagram', 'object', 'диаграмма', 'круговой', '', 'f', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:calculation_error', 'object', 'ошибка', 'вычислительный', '', 'f', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:result', 'object', 'результат', 'математический', '', 'm', 'kb', 'world:mathematics/120', 'kb', NULL),
  ('obj:solution_step', 'object', 'шаг', '', 'решение:gen_sg', 'm', 'kb', 'world:mathematics/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:word_problem', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_condition', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_question', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_solution', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:given_data', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:unit_conversion', 'is_a', 'obj:mathematical_operation', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:percentage_point', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:bar_diagram', 'is_a', 'obj:diagram', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:circle_diagram', 'is_a', 'obj:diagram', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:calculation_error', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:result', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:solution_step', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:word_problem', 'has_part', 'obj:problem_condition', 1, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:word_problem', 'has_part', 'obj:problem_question', 1, 2, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:word_problem', 'has_part', 'obj:problem_solution', 1, 3, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:word_problem', 'has_part', 'obj:answer_math', 1, 4, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_condition', 'has_part', 'obj:given_data', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:calculation', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:solution_step', NULL, 2, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:checking', NULL, 3, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:problem_solution', 'has_quality', 'obj:result', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:calculation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:unit_conversion', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:bar_diagram', 'is_a', 'obj:diagram', NULL, 1, 'kb', 'world:mathematics/120', 'kb'),
  ('obj:circle_diagram', 'is_a', 'obj:diagram', NULL, 1, 'kb', 'world:mathematics/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:word_problem', 1, 'essential', 'is_a', 'obj:task', 'текстовая задача — задача, условие которой описано словами и требует математического решения', 'world:mathematics/120'),
  ('obj:problem_condition', 1, 'essential', 'is_a', 'obj:concept', 'задачное условие — сведения и связи, заданные в текстовой задаче', 'world:mathematics/120'),
  ('obj:problem_question', 1, 'essential', 'is_a', 'obj:concept', 'задачный вопрос — указание на величину или утверждение, которое требуется получить в задаче', 'world:mathematics/120'),
  ('obj:problem_solution', 1, 'essential', 'is_a', 'obj:concept', 'решение задачи — последовательность рассуждений и действий, приводящая от условия к ответу', 'world:mathematics/120'),
  ('obj:given_data', 1, 'essential', 'is_a', 'obj:concept', 'данные — исходные известные значения и сведения, приведённые в условии задачи', 'world:mathematics/120'),
  ('obj:unit_conversion', 1, 'essential', 'is_a', 'obj:mathematical_operation', 'перевод единиц — представление одной и той же величины в другой единице измерения', 'world:mathematics/120'),
  ('obj:percentage_point', 1, 'essential', 'is_a', 'obj:quantity', 'процентный пункт — единица разности двух значений, выраженных в процентах', 'world:mathematics/120'),
  ('obj:bar_diagram', 1, 'essential', 'is_a', 'obj:diagram', 'столбчатая диаграмма — диаграмма, в которой значения сравнивают длиной или высотой столбцов', 'world:mathematics/120'),
  ('obj:circle_diagram', 1, 'essential', 'is_a', 'obj:diagram', 'круговая диаграмма — диаграмма, в которой части целого изображают секторами круга', 'world:mathematics/120'),
  ('obj:calculation_error', 1, 'essential', 'is_a', 'obj:concept', 'вычислительная ошибка — неверный результат математического действия или вычисления', 'world:mathematics/120'),
  ('obj:result', 1, 'essential', 'is_a', 'obj:concept', 'математический результат — значение или утверждение, полученное после выполнения рассуждений и действий', 'world:mathematics/120'),
  ('obj:solution_step', 1, 'essential', 'is_a', 'obj:concept', 'шаг решения — отдельное действие или рассуждение в последовательности решения задачи', 'world:mathematics/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:word_problem', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:problem_condition', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:problem_question', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:problem_solution', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:given_data', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:unit_conversion', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:percentage_point', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:bar_diagram', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:circle_diagram', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:calculation_error', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:result', 'world:mathematics/120'),
  ('dom:science.mathematics', 'obj:solution_step', 'world:mathematics/120');
