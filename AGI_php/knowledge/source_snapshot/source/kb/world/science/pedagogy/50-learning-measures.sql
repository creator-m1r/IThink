-- Педагогика: численные параметры обучения и связи для проверки учебного результата.
-- Метка строк — source = 'world:pedagogy/50'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия уже созданы в предыдущих файлах или принадлежат смежным ветвям; этот файл не создаёт дубликаты.
-- Источники: Федеральный закон «Об образовании в Российской Федерации»;
-- учебник педагогики для средней школы; Hermann Ebbinghaus, «Über das Gedächtnis», 1885;
-- учебники общей и возрастной психологии.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/50';
DELETE FROM rita_measure WHERE source = 'world:pedagogy/50';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:teacher', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:pupil', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:school', 'has_part', 'obj:lesson', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:school', 'has_part', 'obj:study_group', NULL, 2, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:lesson', 'has_part', 'obj:learning_task', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:lesson', 'has_part', 'obj:knowledge_check', NULL, 2, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:textbook', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:exam', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:homework', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:repetition', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:attention', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:skill', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:ability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:evaluation', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/50', 'kb'),
  ('obj:knowledge_check', 'has_part', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:lesson', 'duration', 'продолжительность урока', 45, 1, 'мин', 'обычная продолжительность урока в общеобразовательной школе; для первых классов и отдельных занятий возможна меньшая продолжительность', 'kb', 'world:pedagogy/50 — учебник педагогики для средней школы'),
  ('obj:school', 'schooling_years', 'продолжительность общего образования в школе', 11, 1, 'год', 'полное общее образование включает начальное, основное и среднее общее образование; конкретная организация обучения определяется программой', 'kb', 'world:pedagogy/50 — Федеральный закон «Об образовании в Российской Федерации», статья 10'),
  ('obj:education', 'primary_duration', 'продолжительность начального общего образования', 4, 1, 'год', 'нормативная продолжительность освоения программы начального общего образования', 'kb', 'world:pedagogy/50 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:education', 'basic_duration', 'продолжительность основного общего образования', 5, 1, 'год', 'нормативная продолжительность освоения программы основного общего образования', 'kb', 'world:pedagogy/50 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:education', 'secondary_duration', 'продолжительность среднего общего образования', 2, 1, 'год', 'нормативная продолжительность освоения программы среднего общего образования', 'kb', 'world:pedagogy/50 — Федеральный закон «Об образовании в Российской Федерации», статья 66'),
  ('obj:education', 'school_stages', 'число ступеней общего образования', 3, 1, 'ступень', 'начальное, основное и среднее общее образование', 'kb', 'world:pedagogy/50 — Федеральный закон «Об образовании в Российской Федерации», статья 10'),
  ('obj:evaluation', 'traditional_scale', 'число баллов традиционной школьной шкалы', 5, 1, 'балл', 'традиционная учебная шкала включает отметки от одного до пяти; правила конкретной системы оценивания могут отличаться', 'kb', 'world:pedagogy/50 — учебник педагогики для средней школы'),
  ('obj:learning', 'retention_after_20_minutes', 'доля сохранённых сведений через двадцать минут', 58, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза; осмысленный материал запоминается иначе', 'kb', 'world:pedagogy/50 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:learning', 'retention_after_hour', 'доля сохранённых сведений через час', 44, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза', 'kb', 'world:pedagogy/50 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:learning', 'retention_after_day', 'доля сохранённых сведений через сутки', 33, 100, '%', 'приближённое значение для бессмысленного материала без повторения в опытах Эббингауза; для осмысленного материала доля выше', 'kb', 'world:pedagogy/50 — Hermann Ebbinghaus, «Über das Gedächtnis», 1885'),
  ('obj:repetition', 'first_review_interval', 'рекомендуемый интервал до первого повторения', 1, 1, 'сутки', 'примерный учебный интервал для первого повторения после изучения; интервал подбирают по сложности материала и результату воспроизведения', 'kb', 'world:pedagogy/50 — учебник педагогики для средней школы'),
  ('obj:repetition', 'second_review_interval', 'рекомендуемый интервал до второго повторения', 7, 1, 'сутки', 'примерный интервал интервального повторения после первого повторения; универсального расписания для всех учеников нет', 'kb', 'world:pedagogy/50 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:teacher', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:pupil', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:school', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:lesson', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:exam', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:evaluation', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:repetition', 'world:pedagogy/50'),
  ('dom:science.pedagogy', 'obj:learning', 'world:pedagogy/50');
