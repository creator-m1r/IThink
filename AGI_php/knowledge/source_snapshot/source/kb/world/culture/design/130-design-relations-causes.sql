-- Дизайн: связи процесса и причинная цепочка от задачи к улучшенному решению.
-- Метка строк — source = 'world:design/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_relation WHERE source = 'world:design/130';
DELETE FROM rita_event WHERE source = 'world:design/130';
DELETE FROM rita_causal WHERE source = 'world:design/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design_process', 'has_part', 'obj:design_brief', NULL, 7, 'kb', 'world:design/130', 'kb'),
  ('obj:design_process', 'has_part', 'obj:design_strategy', NULL, 8, 'kb', 'world:design/130', 'kb'),
  ('obj:design_process', 'has_part', 'obj:design_review', NULL, 9, 'kb', 'world:design/130', 'kb'),
  ('obj:design_task', 'has_part', 'obj:design_brief', NULL, 3, 'kb', 'world:design/130', 'kb'),
  ('obj:design_task', 'has_part', 'obj:design_criterion', NULL, 4, 'kb', 'world:design/130', 'kb'),
  ('obj:user_research', 'has_part', 'obj:user_persona', NULL, 5, 'kb', 'world:design/130', 'kb'),
  ('obj:user_research', 'has_part', 'obj:user_scenario', NULL, 6, 'kb', 'world:design/130', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:visual_metaphor', NULL, 4, 'kb', 'world:design/130', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:color_harmony', NULL, 5, 'kb', 'world:design/130', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_strategy', NULL, 6, 'kb', 'world:design/130', 'kb'),
  ('obj:design_iteration', 'has_part', 'obj:design_visualization', NULL, 4, 'kb', 'world:design/130', 'kb'),
  ('obj:design_iteration', 'has_part', 'obj:design_review', NULL, 5, 'kb', 'world:design/130', 'kb'),
  ('obj:design_review', 'has_part', 'obj:design_criterion', NULL, 2, 'kb', 'world:design/130', 'kb'),
  ('obj:design_review', 'has_part', 'obj:design_feedback', NULL, 3, 'kb', 'world:design/130', 'kb'),
  ('obj:design_strategy', 'has_part', 'obj:design_principle', NULL, 2, 'kb', 'world:design/130', 'kb'),
  ('obj:design_strategy', 'has_part', 'obj:design_ethics', NULL, 3, 'kb', 'world:design/130', 'kb'),
  ('obj:design_guideline', 'has_part', 'obj:design_principle', NULL, 2, 'kb', 'world:design/130', 'kb'),
  ('obj:design_guideline', 'has_part', 'obj:design_token', NULL, 3, 'kb', 'world:design/130', 'kb'),
  ('obj:design_guideline', 'has_part', 'obj:design_component', NULL, 4, 'kb', 'world:design/130', 'kb'),
  ('obj:design_system', 'has_part', 'obj:design_guideline', NULL, 3, 'kb', 'world:design/130', 'kb'),
  ('obj:design_system', 'has_part', 'obj:design_component', NULL, 4, 'kb', 'world:design/130', 'kb'),
  ('obj:design_system', 'has_part', 'obj:design_token', NULL, 5, 'kb', 'world:design/130', 'kb'),
  ('obj:design_accessibility', 'has_quality', 'obj:usability', NULL, 2, 'kb', 'world:design/130', 'kb'),
  ('obj:design_ethics', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/130', 'kb'),
  ('obj:design_review', 'used_for', 'act:check', NULL, 2, 'kb', 'world:design/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:design130_brief_agreed', 'obj:design_brief', 'sg', 'согласовывать/согласовать', 'цель:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_research_compares', 'obj:user_research', 'sg', 'сравнивать/сравнить', 'опыт:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_persona_describes', 'obj:user_persona', 'sg', 'описывать/описать', 'пользователь:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_scenario_orders', 'obj:user_scenario', 'sg', 'описывать/описать', 'действие:acc_pl', 0, NULL, 'world:design/130'),
  ('ev:design130_strategy_selects', 'obj:design_strategy', 'sg', 'определять/определить', 'направление:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_concept_explains', 'obj:design_concept', 'sg', 'объяснять/объяснить', 'идея:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_visualization_shows', 'obj:design_visualization', 'sg', 'показывать/показать', 'решение:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_prototype_tests', 'obj:prototype_design', 'sg', 'проверять/проверить', 'решение:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_review_finds', 'obj:design_review', 'sg', 'обнаруживать/обнаружить', 'недостаток:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_feedback_changes', 'obj:design_feedback', 'sg', 'изменять/изменить', 'решение:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_iteration_improves', 'obj:design_iteration', 'sg', 'улучшать/улучшить', 'решение:acc_sg', 0, NULL, 'world:design/130'),
  ('ev:design130_guideline_unifies', 'obj:design_guideline', 'sg', 'объединять/объединить', 'оформление:acc_sg', 0, NULL, 'world:design/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:design130_brief_agreed', 'ev:design130_research_compares', 1, 'world:design/130'),
  ('ev:design130_research_compares', 'ev:design130_persona_describes', 1, 'world:design/130'),
  ('ev:design130_persona_describes', 'ev:design130_scenario_orders', 1, 'world:design/130'),
  ('ev:design130_scenario_orders', 'ev:design130_strategy_selects', 1, 'world:design/130'),
  ('ev:design130_strategy_selects', 'ev:design130_concept_explains', 1, 'world:design/130'),
  ('ev:design130_concept_explains', 'ev:design130_visualization_shows', 1, 'world:design/130'),
  ('ev:design130_visualization_shows', 'ev:design130_prototype_tests', 1, 'world:design/130'),
  ('ev:design130_prototype_tests', 'ev:design130_review_finds', 1, 'world:design/130'),
  ('ev:design130_review_finds', 'ev:design130_feedback_changes', 1, 'world:design/130'),
  ('ev:design130_feedback_changes', 'ev:design130_iteration_improves', 1, 'world:design/130'),
  ('ev:design130_iteration_improves', 'ev:design130_prototype_tests', 2, 'world:design/130'),
  ('ev:design130_guideline_unifies', 'ev:design130_iteration_improves', 2, 'world:design/130');
