-- Дизайн: связи рабочего процесса и события с причинами — от задачи и исследования
-- к концепции, прототипу, проверке и улучшению решения.
-- Метка строк — source = 'world:design/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник пользовательского дизайна, учебник проектирования, учебник графического дизайна.

DELETE FROM rita_relation WHERE source = 'world:design/80';
DELETE FROM rita_event WHERE source = 'world:design/80';
DELETE FROM rita_causal WHERE source = 'world:design/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design_process', 'has_part', 'obj:design_task', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_process', 'has_part', 'obj:user_research', NULL, 3, 'kb', 'world:design/80', 'kb'),
  ('obj:design_process', 'has_part', 'obj:design_concept', NULL, 4, 'kb', 'world:design/80', 'kb'),
  ('obj:design_process', 'has_part', 'obj:design_iteration', NULL, 5, 'kb', 'world:design/80', 'kb'),
  ('obj:design_process', 'has_part', 'obj:design_testing', NULL, 6, 'kb', 'world:design/80', 'kb'),
  ('obj:design_task', 'has_part', 'obj:design_requirement', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:user_research', 'has_part', 'obj:design_observation', NULL, 3, 'kb', 'world:design/80', 'kb'),
  ('obj:user_research', 'has_part', 'obj:design_interview', NULL, 4, 'kb', 'world:design/80', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:user_scenario', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_visualization', NULL, 3, 'kb', 'world:design/80', 'kb'),
  ('obj:design_concept', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:user_scenario', 'part_of', 'obj:design_concept', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_requirement', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_iteration', 'has_part', 'obj:design_testing', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_iteration', 'has_part', 'obj:prototype_design', NULL, 3, 'kb', 'world:design/80', 'kb'),
  ('obj:design_testing', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_testing', 'used_for', 'act:check', NULL, 1, 'kb', 'world:design/80', 'kb'),
  ('obj:prototype_design', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_criterion', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_accessibility', 'has_quality', 'obj:usability', NULL, 1, 'kb', 'world:design/80', 'kb'),
  ('obj:interface_wireframe', 'part_of', 'obj:interface_design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:interface_wireframe', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_proportion', 'part_of', 'obj:composition', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:design_symmetry', 'part_of', 'obj:composition', NULL, 2, 'kb', 'world:design/80', 'kb'),
  ('obj:color_palette', 'part_of', 'obj:composition', NULL, 2, 'kb', 'world:design/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:design_task_defined', 'word:дизайнер', 'sg', 'определять/определить', 'задача:acc_sg', 0, NULL, 'world:design/80'),
  ('ev:design_research_collects', 'obj:user_research', 'sg', 'собирать/собрать', 'данные:acc_pl', 0, NULL, 'world:design/80'),
  ('ev:design_requirements_formulated', 'obj:design_task', 'sg', 'формулировать/сформулировать', 'требование:acc_pl', 0, NULL, 'world:design/80'),
  ('ev:design_concept_proposed', 'word:дизайнер', 'sg', 'предлагать/предложить', 'концепция:acc_sg', 0, NULL, 'world:design/80'),
  ('ev:design_wireframe_shows', 'obj:interface_wireframe', 'sg', 'показывать/показать', 'расположение:acc_sg элемент:gen_pl', 0, NULL, 'world:design/80'),
  ('ev:design_prototype_created', 'word:дизайнер', 'sg', 'создавать/создать', 'прототип:acc_sg', 0, NULL, 'world:design/80'),
  ('ev:design_testing_finds', 'obj:design_testing', 'sg', 'обнаруживать/обнаружить', 'недостаток:acc_pl', 0, NULL, 'world:design/80'),
  ('ev:design_iteration_improves', 'obj:design_iteration', 'sg', 'улучшать/улучшить', 'решение:acc_sg', 0, NULL, 'world:design/80'),
  ('ev:design_accessibility_increases', 'obj:design_accessibility', 'sg', 'расширять/расширить', 'круг:acc_sg человек:gen_pl', 0, NULL, 'world:design/80'),
  ('ev:design_grid_aligns', 'obj:grid_design', 'sg', 'выравнивать/выровнять', 'элемент:acc_pl', 0, NULL, 'world:design/80'),
  ('ev:design_proportion_balances', 'obj:design_proportion', 'sg', 'соотносить/соотнести', 'размер:acc_pl часть:gen_pl', 0, NULL, 'world:design/80'),
  ('ev:design_scenario_guides', 'obj:user_scenario', 'sg', 'описывать/описать', 'действие:acc_pl человек:gen_sg', 0, NULL, 'world:design/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:design_task_defined', 'ev:design_research_collects', 1, 'world:design/80'),
  ('ev:design_research_collects', 'ev:design_requirements_formulated', 1, 'world:design/80'),
  ('ev:design_requirements_formulated', 'ev:design_concept_proposed', 1, 'world:design/80'),
  ('ev:design_concept_proposed', 'ev:design_wireframe_shows', 1, 'world:design/80'),
  ('ev:design_wireframe_shows', 'ev:design_prototype_created', 1, 'world:design/80'),
  ('ev:design_prototype_created', 'ev:design_testing_finds', 1, 'world:design/80'),
  ('ev:design_testing_finds', 'ev:design_iteration_improves', 1, 'world:design/80'),
  ('ev:design_iteration_improves', 'ev:design_prototype_created', 2, 'world:design/80'),
  ('ev:design_scenario_guides', 'ev:design_wireframe_shows', 2, 'world:design/80'),
  ('ev:design_grid_aligns', 'ev:design_wireframe_shows', 3, 'world:design/80'),
  ('ev:design_proportion_balances', 'ev:design_iteration_improves', 2, 'world:design/80'),
  ('ev:design_accessibility_increases', 'ev:design_iteration_improves', 3, 'world:design/80');
