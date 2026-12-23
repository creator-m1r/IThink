-- Внутренний мир, задача 70: числа обучения и проверка усвоения.
-- Новых понятий нет: используются понятия ветвей inner, pedagogy, psychology и ideas.
-- Метка строк — source = 'world:inner/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник педагогики для средней школы; ФИПИ, спецификации ЕГЭ;
-- Nelson Cowan, «The magical number 4 in short-term memory», 2001;
-- Alan Baddeley, «Working Memory», 1986; учебник общей психологии.

DELETE FROM rita_relation WHERE source = 'world:inner/70';
DELETE FROM rita_essence WHERE source = 'world:inner/70';
DELETE FROM rita_domain_member WHERE source = 'world:inner/70';
DELETE FROM rita_measure WHERE source = 'world:inner/70';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mind', 'has_part', 'obj:inner_question', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:mind', 'has_part', 'obj:inner_answer', NULL, 4, 'kb', 'world:inner/70', 'kb'),
  ('obj:thought', 'has_part', 'obj:inner_example', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_question', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_answer', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_idea', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_decision', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:intention', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_deed', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_example', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_truth', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_path', 'has_part', 'obj:inner_question', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:inner_path', 'has_part', 'obj:inner_answer', NULL, 4, 'kb', 'world:inner/70', 'kb'),
  ('obj:learning', 'has_part', 'obj:lesson', NULL, 1, 'kb', 'world:inner/70', 'kb'),
  ('obj:learning', 'has_part', 'obj:evaluation', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:learning', 'has_part', 'obj:repetition', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:lesson', 'has_part', 'obj:inner_question', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:lesson', 'has_part', 'obj:inner_example', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:exam', 'has_part', 'obj:inner_question', NULL, 1, 'kb', 'world:inner/70', 'kb'),
  ('obj:exam', 'has_part', 'obj:evaluation', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:evaluation', 'has_part', 'obj:criterion', NULL, 1, 'kb', 'world:inner/70', 'kb'),
  ('obj:evaluation', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:inner/70', 'kb'),
  ('obj:memory', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:attention', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:inner/70', 'kb'),
  ('obj:skill', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:inner/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:learning', 10, 'fact', 'fact', '', 'Обучение проверяют вопросами, заданиями и разбором ответа ученика.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:lesson', 10, 'fact', 'fact', '', 'Урок обычно включает объяснение, пример, самостоятельное задание и проверку понимания.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:exam', 10, 'fact', 'fact', '', 'Экзамен проверяет знания и умения по заранее объявленным вопросам и заданиям.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:evaluation', 10, 'fact', 'fact', '', 'Оценка ученика должна опираться на заранее объявленные критерии.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:inner_answer', 10, 'fact', 'fact', '', 'Ответ ученика сопоставляют с условием задания и правильным способом решения.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:inner_example', 10, 'fact', 'fact', '', 'Пример решения показывает порядок действий, по которому можно проверить ответ.', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:memory', 10, 'fact', 'fact', '', 'Повторение через интервалы помогает дольше сохранять изученный материал в памяти.', 'world:inner/70 — учебник общей психологии'),
  ('obj:attention', 10, 'fact', 'fact', '', 'Внимание помогает удерживать условие задачи и последовательность действий при проверке.', 'world:inner/70 — учебник общей психологии');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:memory', 'working_memory_capacity', 'объём рабочей памяти', 4, 1, 'шт', 'около четырёх смысловых блоков одновременно; индивидуальные различия возможны', 'kb', 'world:inner/70 — Nelson Cowan, «The magical number 4 in short-term memory», 2001'),
  ('obj:memory', 'phonological_loop_seconds', 'длительность удержания звукового следа', 2, 1, 'с', 'примерная длительность без повторения в модели рабочей памяти', 'kb', 'world:inner/70 — Alan Baddeley, «Working Memory», 1986'),
  ('obj:attention', 'focused_work_interval', 'примерный интервал устойчивого сосредоточения', 20, 1, 'мин', 'ориентир для учебного занятия; зависит от возраста, состояния и сложности материала', 'kb', 'world:inner/70 — учебник общей психологии'),
  ('obj:lesson', 'typical_duration', 'типичная продолжительность урока', 45, 1, 'мин', 'распространённый формат школьного урока; конкретная продолжительность устанавливается расписанием', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:lesson', 'lesson_stages', 'число основных этапов урока', 4, 1, 'шт', 'объяснение, пример, самостоятельная работа и проверка; этапы могут объединяться', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:exam', 'maximum_duration_ege', 'максимальная продолжительность экзамена', 235, 1, 'мин', 'максимум для отдельных предметов единого государственного экзамена', 'kb', 'world:inner/70 — ФИПИ, спецификации ЕГЭ'),
  ('obj:evaluation', 'school_scale_maximum', 'верхняя граница пятибалльной шкалы', 5, 1, 'балл', 'традиционная отметка «отлично»', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:evaluation', 'school_scale_minimum', 'нижняя граница пятибалльной шкалы', 2, 1, 'балл', 'традиционная школьная отметка «неудовлетворительно»', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:evaluation', 'school_pass_mark', 'проходная отметка пятибалльной шкалы', 3, 1, 'балл', 'отметка «удовлетворительно»; правила конкретной проверки могут отличаться', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:learning', 'learning_cycle_stages', 'число основных элементов учебного цикла', 4, 1, 'шт', 'объяснение, упражнение, проверка и обратная связь в описании учебного процесса', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:repetition', 'first_review_interval', 'интервал до первого повторения', 1, 1, 'день', 'ориентир интервального повторения; точный интервал зависит от материала и ученика', 'kb', 'world:inner/70 — учебник общей психологии'),
  ('obj:inner_path', 'minimum_reasoning_steps', 'минимальное число шагов рассуждения', 2, 1, 'шт', 'для простой проверки: сформулировать ответ и сопоставить его с условием', 'kb', 'world:inner/70 — учебник педагогики для средней школы'),
  ('obj:inner_answer', 'answer_check_steps', 'число шагов проверки ответа', 3, 1, 'шт', 'сопоставить ответ с условием, проверить способ и сформулировать вывод', 'kb', 'world:inner/70 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:inner', 'obj:learning', 'world:inner/70'),
  ('dom:inner', 'obj:lesson', 'world:inner/70'),
  ('dom:inner', 'obj:exam', 'world:inner/70'),
  ('dom:inner', 'obj:evaluation', 'world:inner/70'),
  ('dom:inner', 'obj:repetition', 'world:inner/70'),
  ('dom:inner', 'obj:memory', 'world:inner/70'),
  ('dom:inner', 'obj:attention', 'world:inner/70'),
  ('dom:inner', 'obj:skill', 'world:inner/70'),
  ('dom:inner', 'obj:criterion', 'world:inner/70'),
  ('dom:inner', 'obj:pupil', 'world:inner/70');
