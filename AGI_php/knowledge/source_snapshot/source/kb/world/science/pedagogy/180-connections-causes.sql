-- Педагогика: связи целей, действий и результата обучения; причинные цепочки учебного процесса.
-- Новых понятий нет: файл использует понятия предыдущих задач ветви.
-- Метка строк — source = 'world:pedagogy/180'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Обучение», «Педагогический процесс»;
-- учебник педагогики для средней школы.

DELETE FROM rita_relation WHERE source = 'world:pedagogy/180';
DELETE FROM rita_event WHERE source = 'world:pedagogy/180';
DELETE FROM rita_causal WHERE source = 'world:pedagogy/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:learning_objective', 'part_of', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_objective', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_route', 'has_part', 'obj:instruction', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_route', 'has_part', 'obj:learning_task', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_route', 'has_part', 'obj:knowledge_check', NULL, 3, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_contract', 'has_part', 'obj:learning_objective', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_contract', 'has_part', 'obj:success_criterion', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:instruction', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_task', 'part_of', 'obj:learning_activity', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_task', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_activity', 'part_of', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_activity', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:teaching_practice', 'part_of', 'obj:pedagogical_process', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:teaching_practice', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:pedagogical_skill', 'used_for', 'act:plan', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:pedagogical_skill', 'used_for', 'act:check', NULL, 3, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:educational_assessment', 'part_of', 'obj:knowledge_check', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:educational_assessment', 'used_for', 'act:check', NULL, 2, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:assessment_scale', 'has_part', 'obj:success_criterion', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:feedback', 'part_of', 'obj:educational_assessment', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:feedback', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_barrier', 'part_of', 'obj:learning_difficulty', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:diagnostic_tool', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:pedagogy/180', 'kb'),
  ('obj:learning_log', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:pedagogy/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ped180_goal_set', 'obj:teacher', 'sg', 'определять/определить', 'цель:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_route_planned', 'obj:teacher', 'sg', 'планировать/спланировать', 'маршрут:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_instruction_given', 'obj:teacher', 'sg', 'давать/дать', 'инструкция:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_learner_acts', 'obj:learner', 'sg', 'выполнять/выполнить', 'задача:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_practice_repeated', 'obj:learner', 'sg', 'повторять/повторить', 'действие:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_skill_develops', 'obj:pedagogical_skill', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_result_assessed', 'obj:teacher', 'sg', 'оценивать/оценить', 'результат:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_feedback_given', 'obj:teacher', 'sg', 'давать/дать', 'связь:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_barrier_found', 'obj:diagnostic_tool', 'sg', 'выявлять/выявить', 'барьер:acc_sg', 0, NULL, 'world:pedagogy/180'),
  ('ev:ped180_route_adjusted', 'obj:teacher', 'sg', 'изменять/изменить', 'маршрут:acc_sg', 0, NULL, 'world:pedagogy/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ped180_goal_set', 'ev:ped180_route_planned', 1, 'world:pedagogy/180'),
  ('ev:ped180_route_planned', 'ev:ped180_instruction_given', 1, 'world:pedagogy/180'),
  ('ev:ped180_instruction_given', 'ev:ped180_learner_acts', 1, 'world:pedagogy/180'),
  ('ev:ped180_learner_acts', 'ev:ped180_practice_repeated', 1, 'world:pedagogy/180'),
  ('ev:ped180_practice_repeated', 'ev:ped180_skill_develops', 1, 'world:pedagogy/180'),
  ('ev:ped180_learner_acts', 'ev:ped180_result_assessed', 1, 'world:pedagogy/180'),
  ('ev:ped180_result_assessed', 'ev:ped180_feedback_given', 1, 'world:pedagogy/180'),
  ('ev:ped180_feedback_given', 'ev:ped180_route_adjusted', 1, 'world:pedagogy/180'),
  ('ev:ped180_barrier_found', 'ev:ped180_route_adjusted', 1, 'world:pedagogy/180'),
  ('ev:ped180_route_adjusted', 'ev:ped180_instruction_given', 2, 'world:pedagogy/180'),
  ('ev:ped180_feedback_given', 'ev:ped180_practice_repeated', 2, 'world:pedagogy/180');
