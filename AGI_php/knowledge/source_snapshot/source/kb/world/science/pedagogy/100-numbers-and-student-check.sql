-- Педагогика: числа учебного процесса и проверка ответа ученика.
-- Метка строк — source = 'world:pedagogy/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник педагогики для средней школы; Hermann Ebbinghaus, «Über das Gedächtnis», 1885;
-- Федеральный закон «Об образовании в Российской Федерации», статьи 10 и 66.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/100';
DELETE FROM rita_measure WHERE source = 'world:pedagogy/100';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:teacher', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:pupil', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:school', 'has_part', 'obj:lesson', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:lesson', 'has_part', 'obj:learning_task', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:lesson', 'has_part', 'obj:knowledge_check', NULL, 2, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:textbook', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:exam', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:homework', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:repetition', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:attention', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:skill', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:evaluation', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/100', 'kb'),
  ('obj:knowledge_check', 'has_part', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:lesson', 'lesson_period_minutes', 'продолжительность обычного урока', 45, 1, 'мин', 'распространённый формат урока в общеобразовательной школе; отдельные занятия могут быть короче или длиннее', 'kb', 'world:pedagogy/100 — учебник педагогики для средней школы'),
  ('obj:lesson', 'lesson_core_stages', 'число основных частей учебного занятия', 4, 1, 'шт', 'объяснение, пример, самостоятельная работа и проверка; конкретный урок может иметь другую структуру', 'kb', 'world:pedagogy/100 — учебник педагогики для средней школы'),
  ('obj:school', 'general_education_stages', 'число ступеней общего образования', 3, 1, 'ступень', 'начальное, основное и среднее общее образование', 'kb', 'world:pedagogy/100 — Федеральный закон «Об образовании в Российской Федерации», статья 10'),
  ('obj:education', 'school_years_total', 'продолжительность общего образования в школе', 11, 1, 'год', 'полное общее образование включает начальное, основное и среднее общее образование', 'kb', 'world:pedagogy/100 — Федеральный закон «Об образовании в Российской Федерации», статьи 10 и 66'),
  ('obj:education', 'primary_school_years', 'продолжительность начального общего образования', 4, 1, 'год', 'нормативная продолжительность освоения программы начального общего образования', 'kb', 'world:pedagogy/100 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:education', 'basic_school_years', 'продолжительность основного общего образования', 5, 1, 'год', 'нормативная продолжительность освоения программы основного общего образования', 'kb', 'world:pedagogy/100 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:education', 'secondary_school_years', 'продолжительность среднего общего образования', 2, 1, 'год', 'нормативная продолжительность освоения программы среднего общего образования', 'kb', 'world:pedagogy/100 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:evaluation', 'traditional_mark_levels', 'число уровней традиционной школьной шкалы', 5, 1, 'балл', 'в традиционной шкале используют отметки от одного до пяти; конкретная система оценивания может отличаться', 'kb', 'world:pedagogy/100 — учебник педагогики для средней школы'),
  ('obj:learning', 'forgetting_after_20_minutes', 'доля забытых сведений через двадцать минут', 42, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза; осмысленный материал запоминается иначе', 'kb', 'world:pedagogy/100 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:learning', 'forgetting_after_hour', 'доля забытых сведений через час', 56, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза', 'kb', 'world:pedagogy/100 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:learning', 'forgetting_after_day', 'доля забытых сведений через сутки', 67, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза; осмысленный материал забывается иначе', 'kb', 'world:pedagogy/100 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:knowledge_check', 'answer_check_steps', 'число основных шагов проверки ответа', 3, 1, 'шт', 'сопоставить ответ с условием, проверить способ и сформулировать вывод', 'kb', 'world:pedagogy/100 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:teacher', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:pupil', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:school', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:lesson', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:textbook', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:exam', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:homework', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:repetition', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:attention', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:skill', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:evaluation', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:knowledge_check', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:learning', 'world:pedagogy/100'),
  ('dom:science.pedagogy', 'obj:education', 'world:pedagogy/100');
