-- Педагогика: дополнительные связи и причины учебного результата.
-- Понятия уже созданы в предыдущих файлах; этот файл добавляет только связи, события и причины.
-- Метка строк — source = 'world:pedagogy/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Обучение», «Мотивация», «Оценивание»;
-- учебник педагогики для средней школы.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/80';
DELETE FROM rita_event WHERE source = 'world:pedagogy/80';
DELETE FROM rita_causal WHERE source = 'world:pedagogy/80';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:teacher', 'can', 'act:observe', NULL, 4, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:teacher', 'can', 'act:compare', NULL, 5, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:teacher', 'can', 'act:prove', NULL, 6, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pupil', 'can', 'act:reason', NULL, 3, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pupil', 'can', 'act:talk', NULL, 4, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:lesson', 'has_part', 'obj:learning_goal', NULL, 1, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:lesson', 'has_part', 'obj:learning_material', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:lesson', 'has_part', 'obj:learning_task', NULL, 3, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:lesson', 'has_part', 'obj:knowledge_check', NULL, 7, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:learning_goal', 'part_of', 'obj:educational_program', NULL, 4, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:learning_material', 'part_of', 'obj:educational_program', NULL, 5, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:learning_result', 'part_of', 'obj:educational_program', NULL, 6, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:formative_assessment', 'part_of', 'obj:learning', NULL, 3, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:summative_assessment', 'part_of', 'obj:learning', NULL, 4, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pedagogical_diagnostics', 'used_for', 'act:observe', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pedagogical_diagnostics', 'used_for', 'act:compare', NULL, 3, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pedagogical_reflection', 'part_of', 'obj:learning', NULL, 5, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:feedback', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:learning_motivation', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:cooperative_learning', 'has_part', 'obj:communication', NULL, 1, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:cooperative_learning', 'has_part', 'obj:learning_task', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:project_method', 'has_part', 'obj:learning_result', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:project_method', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:pedagogical_reflection', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:pedagogy/80', 'kb'),
  ('obj:mastery_learning', 'used_for', 'act:check', NULL, 2, 'kb', 'world:pedagogy/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ped80_teacher_observes', 'obj:teacher', 'sg', 'наблюдать/понаблюдать', 'за ученик:ins_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_motivation_appears', 'obj:learning_motivation', 'sg', 'появляться', 'у ученик:gen_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_teacher_explains_goal', 'obj:teacher', 'sg', 'объяснять/объяснить', 'цель:acc_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_pupil_focuses', 'obj:pupil', 'sg', 'сосредотачиваться/сосредоточиться', 'на задача:prep_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_pupil_practices', 'obj:pupil', 'sg', 'учиться', '', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_pupil_asks', 'obj:pupil', 'sg', 'спрашивать/спросить', 'учитель:acc_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_teacher_checks', 'obj:teacher', 'sg', 'проверять/проверить', 'знание:acc_pl', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_feedback_given', 'obj:feedback', 'sg', 'появляться', 'после проверка:gen_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_pupil_reflects', 'obj:pupil', 'sg', 'осмысливать/осмыслить', 'результат:acc_sg', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_material_remembered', 'obj:learning_material', 'sg', 'запоминаться/запомниться', '', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_skill_improves', 'obj:skill', 'sg', 'совершенствоваться/усовершенствоваться', '', 0, NULL, 'world:pedagogy/80'),
  ('ev:ped80_result_reached', 'obj:learning_result', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:pedagogy/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ped80_motivation_appears', 'ev:ped80_pupil_focuses', 1, 'world:pedagogy/80'),
  ('ev:ped80_teacher_explains_goal', 'ev:ped80_pupil_focuses', 2, 'world:pedagogy/80'),
  ('ev:ped80_pupil_focuses', 'ev:ped80_pupil_practices', 1, 'world:pedagogy/80'),
  ('ev:ped80_pupil_practices', 'ev:ped80_material_remembered', 1, 'world:pedagogy/80'),
  ('ev:ped80_pupil_practices', 'ev:ped80_skill_improves', 1, 'world:pedagogy/80'),
  ('ev:ped80_pupil_asks', 'ev:ped80_teacher_explains_goal', 3, 'world:pedagogy/80'),
  ('ev:ped80_teacher_observes', 'ev:ped80_teacher_checks', 1, 'world:pedagogy/80'),
  ('ev:ped80_teacher_checks', 'ev:ped80_feedback_given', 1, 'world:pedagogy/80'),
  ('ev:ped80_feedback_given', 'ev:ped80_pupil_reflects', 1, 'world:pedagogy/80'),
  ('ev:ped80_pupil_reflects', 'ev:ped80_pupil_practices', 2, 'world:pedagogy/80'),
  ('ev:ped80_material_remembered', 'ev:ped80_result_reached', 1, 'world:pedagogy/80'),
  ('ev:ped80_skill_improves', 'ev:ped80_result_reached', 2, 'world:pedagogy/80'),
  ('ev:ped80_feedback_given', 'ev:ped80_skill_improves', 2, 'world:pedagogy/80'),
  ('ev:ped80_teacher_checks', 'ev:ped80_result_reached', 3, 'world:pedagogy/80');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:lesson', 'world:pedagogy/80'),
  ('dom:science.pedagogy', 'obj:feedback', 'world:pedagogy/80'),
  ('dom:science.pedagogy', 'obj:learning_result', 'world:pedagogy/80'),
  ('dom:science.pedagogy', 'obj:learning_motivation', 'world:pedagogy/80'),
  ('dom:science.pedagogy', 'obj:pedagogical_reflection', 'world:pedagogy/80');
