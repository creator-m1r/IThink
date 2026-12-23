-- Педагогика: связи учебного процесса и события, показывающие причины его результатов.
-- Понятия созданы в 10-concepts.sql и других ветвях; этот файл добавляет только связи, события и причины.
-- Метка строк — source = 'world:pedagogy/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Обучение», «Метод обучения», «Оценка»;
-- учебник педагогики для средней школы.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/30';
DELETE FROM rita_event WHERE source = 'world:pedagogy/30';
DELETE FROM rita_causal WHERE source = 'world:pedagogy/30';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:teacher', 'can', 'act:explain', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:teacher', 'can', 'act:check', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:teacher', 'can', 'act:plan', NULL, 3, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:pupil', 'can', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:pupil', 'can', 'act:solve_tasks', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:school', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:school', 'has_part', 'obj:lesson', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:lesson', 'has_part', 'obj:explanation', NULL, 4, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:lesson', 'has_part', 'obj:practice', NULL, 5, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:lesson', 'has_part', 'obj:feedback', NULL, 6, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:textbook', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:exam', 'used_for', 'act:check', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:homework', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:homework', 'part_of', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:repetition', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:attention', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:skill', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:ability', 'used_for', 'act:solve_tasks', NULL, 4, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:knowledge_check', 'has_part', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:evaluation', 'part_of', 'obj:learning_result', NULL, 1, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:feedback', 'part_of', 'obj:learning', NULL, 2, 'kb', 'world:pedagogy/30', 'kb'),
  ('obj:teaching_method', 'used_for', 'act:teach_people', NULL, 2, 'kb', 'world:pedagogy/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ped30_teacher_explains', 'obj:teacher', 'sg', 'объяснять/объяснить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_teacher_checks', 'obj:teacher', 'sg', 'проверять/проверить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_pupil_learns', 'obj:pupil', 'sg', 'учиться', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_pupil_solves', 'obj:pupil', 'sg', 'решать/решить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_pupil_repeats', 'obj:pupil', 'sg', 'повторять/повторить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_attention_focus', 'obj:attention', 'sg', 'сосредотачиваться/сосредоточиться', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_memory_keeps', 'obj:memory', 'sg', 'сохранять/сохранить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_skill_forms', 'obj:skill', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_homework_done', 'obj:pupil', 'sg', 'выполнять/выполнить', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_feedback_improves', 'obj:feedback', 'sg', 'помогать', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_evaluation_shows', 'obj:evaluation', 'sg', 'показывать/показать', '', 0, NULL, 'world:pedagogy/30'),
  ('ev:ped30_exam_finishes', 'obj:exam', 'sg', 'завершаться/завершиться', '', 0, NULL, 'world:pedagogy/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ped30_teacher_explains', 'ev:ped30_pupil_learns', 1, 'world:pedagogy/30'),
  ('ev:ped30_attention_focus', 'ev:ped30_pupil_learns', 2, 'world:pedagogy/30'),
  ('ev:ped30_pupil_learns', 'ev:ped30_memory_keeps', 1, 'world:pedagogy/30'),
  ('ev:ped30_pupil_repeats', 'ev:ped30_memory_keeps', 2, 'world:pedagogy/30'),
  ('ev:ped30_memory_keeps', 'ev:ped30_skill_forms', 1, 'world:pedagogy/30'),
  ('ev:ped30_pupil_repeats', 'ev:ped30_skill_forms', 2, 'world:pedagogy/30'),
  ('ev:ped30_skill_forms', 'ev:ped30_pupil_solves', 1, 'world:pedagogy/30'),
  ('ev:ped30_homework_done', 'ev:ped30_skill_forms', 3, 'world:pedagogy/30'),
  ('ev:ped30_teacher_checks', 'ev:ped30_evaluation_shows', 1, 'world:pedagogy/30'),
  ('ev:ped30_evaluation_shows', 'ev:ped30_feedback_improves', 1, 'world:pedagogy/30'),
  ('ev:ped30_feedback_improves', 'ev:ped30_pupil_solves', 2, 'world:pedagogy/30'),
  ('ev:ped30_teacher_explains', 'ev:ped30_attention_focus', 1, 'world:pedagogy/30'),
  ('ev:ped30_exam_finishes', 'ev:ped30_evaluation_shows', 2, 'world:pedagogy/30'),
  ('ev:ped30_pupil_solves', 'ev:ped30_memory_keeps', 3, 'world:pedagogy/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:knowledge_check', 'world:pedagogy/30'),
  ('dom:science.pedagogy', 'obj:evaluation', 'world:pedagogy/30');
