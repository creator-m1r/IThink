-- Педагогика: связи этапов учебного процесса и причинные цепочки учебного результата.
-- Новых понятий нет: файл использует понятия предыдущих задач ветви.
-- Метка строк — source = 'world:pedagogy/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Обучение», «Педагогический процесс»;
-- учебник педагогики для средней школы.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/130';
DELETE FROM rita_event WHERE source = 'world:pedagogy/130';
DELETE FROM rita_causal WHERE source = 'world:pedagogy/130';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pedagogical_process', 'has_part', 'obj:pedagogical_communication', NULL, 3, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_process', 'has_part', 'obj:educational_content', NULL, 4, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_process', 'has_part', 'obj:learning_activity', NULL, 5, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_process', 'has_part', 'obj:learning_result', NULL, 6, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_activity', 'has_part', 'obj:independent_work', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_activity', 'has_part', 'obj:group_work', NULL, 3, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_activity', 'has_part', 'obj:cognitive_activity', NULL, 4, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:group_work', 'has_part', 'obj:communication', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:group_work', 'has_part', 'obj:learning_task', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_communication', 'has_part', 'obj:feedback', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_communication', 'has_part', 'obj:explanation', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:pedagogical_communication', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:educational_content', 'part_of', 'obj:educational_program', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:educational_content', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:independent_work', 'has_part', 'obj:learning_task', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:independent_work', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_strategy', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_strategy', 'used_for', 'act:check', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:educational_technology', 'has_part', 'obj:educational_resource', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:educational_technology', 'has_part', 'obj:knowledge_check', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_difficulty', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:learning_difficulty', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:feedback', 'part_of', 'obj:pedagogical_communication', NULL, 2, 'kb', 'world:pedagogy/130', 'kb'),
  ('obj:feedback', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:pedagogy/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ped130_teacher_explains_content', 'obj:teacher', 'sg', 'объяснять/объяснить', 'содержание:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_teacher_explains_goal', 'obj:teacher', 'sg', 'объяснять/объяснить', 'цель:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_pupil_learns', 'obj:pupil', 'sg', 'учиться', '', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_pupil_solves_task', 'obj:pupil', 'sg', 'решать/решить', 'задача:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_pupil_repeats_material', 'obj:pupil', 'sg', 'повторять/повторить', 'материал:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_teacher_checks_result', 'obj:teacher', 'sg', 'проверять/проверить', 'результат:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_feedback_helps', 'obj:feedback', 'sg', 'помогать', 'ученик:dat_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_evaluation_shows', 'obj:evaluation', 'sg', 'показывать/показать', 'результат:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_pupil_asks', 'obj:pupil', 'sg', 'спрашивать/спросить', 'учитель:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_pupil_reflects', 'obj:pupil', 'sg', 'осмысливать/осмыслить', 'результат:acc_sg', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_skill_forms', 'obj:skill', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:pedagogy/130'),
  ('ev:ped130_result_forms', 'obj:learning_result', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:pedagogy/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ped130_teacher_explains_goal', 'ev:ped130_pupil_learns', 1, 'world:pedagogy/130'),
  ('ev:ped130_teacher_explains_content', 'ev:ped130_pupil_learns', 2, 'world:pedagogy/130'),
  ('ev:ped130_pupil_asks', 'ev:ped130_teacher_explains_content', 1, 'world:pedagogy/130'),
  ('ev:ped130_pupil_learns', 'ev:ped130_pupil_solves_task', 1, 'world:pedagogy/130'),
  ('ev:ped130_pupil_solves_task', 'ev:ped130_pupil_repeats_material', 1, 'world:pedagogy/130'),
  ('ev:ped130_pupil_repeats_material', 'ev:ped130_skill_forms', 1, 'world:pedagogy/130'),
  ('ev:ped130_teacher_checks_result', 'ev:ped130_evaluation_shows', 1, 'world:pedagogy/130'),
  ('ev:ped130_evaluation_shows', 'ev:ped130_feedback_helps', 1, 'world:pedagogy/130'),
  ('ev:ped130_feedback_helps', 'ev:ped130_pupil_reflects', 1, 'world:pedagogy/130'),
  ('ev:ped130_pupil_reflects', 'ev:ped130_pupil_solves_task', 2, 'world:pedagogy/130'),
  ('ev:ped130_skill_forms', 'ev:ped130_result_forms', 1, 'world:pedagogy/130'),
  ('ev:ped130_teacher_checks_result', 'ev:ped130_result_forms', 2, 'world:pedagogy/130'),
  ('ev:ped130_pupil_asks', 'ev:ped130_pupil_learns', 2, 'world:pedagogy/130'),
  ('ev:ped130_pupil_repeats_material', 'ev:ped130_result_forms', 3, 'world:pedagogy/130');
