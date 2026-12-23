-- Дизайн: дополнительные связи проектной задачи и причинная цепочка принятия решения.
-- Метка строк — source = 'world:design/170'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_relation WHERE source = 'world:design/170';
DELETE FROM rita_event WHERE source = 'world:design/170';
DELETE FROM rita_causal WHERE source = 'world:design/170';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design_problem', 'has_part', 'obj:design_audience', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_problem', 'has_part', 'obj:design_context', NULL, 2, 'kb', 'world:design/170', 'kb'),
  ('obj:design_problem', 'has_part', 'obj:design_need', NULL, 3, 'kb', 'world:design/170', 'kb'),
  ('obj:design_goal', 'has_part', 'obj:design_function', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_goal', 'used_for', 'act:design', NULL, 2, 'kb', 'world:design/170', 'kb'),
  ('obj:design_audience', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_context', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_need', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_function', 'part_of', 'obj:design_goal', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_variant', 'part_of', 'obj:design_concept', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_variant', 'has_quality', 'obj:design_quality', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_hierarchy', NULL, 5, 'kb', 'world:design/170', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_balance', NULL, 6, 'kb', 'world:design/170', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_scale', NULL, 7, 'kb', 'world:design/170', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:design_texture', NULL, 8, 'kb', 'world:design/170', 'kb'),
  ('obj:design_concept', 'has_part', 'obj:color_palette', NULL, 9, 'kb', 'world:design/170', 'kb'),
  ('obj:design_mockup', 'used_for', 'act:design', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_mockup', 'has_quality', 'obj:design_quality', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_prototype', 'has_part', 'obj:design_model', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_prototype', 'used_for', 'act:check', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_prototype', 'has_quality', 'obj:design_sustainability', NULL, 2, 'kb', 'world:design/170', 'kb'),
  ('obj:design_material_sample', 'part_of', 'obj:design_prototype', NULL, 2, 'kb', 'world:design/170', 'kb'),
  ('obj:design_evaluation', 'has_part', 'obj:design_criterion', NULL, 1, 'kb', 'world:design/170', 'kb'),
  ('obj:design_evaluation', 'has_part', 'obj:design_feedback', NULL, 2, 'kb', 'world:design/170', 'kb'),
  ('obj:design_evaluation', 'used_for', 'act:check', NULL, 1, 'kb', 'world:design/170', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:design170_problem_described', 'obj:design_problem', 'sg', 'описывать/описать', 'условие:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_audience_identified', 'obj:design_audience', 'sg', 'определять/определить', 'потребность:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_goal_formulated', 'obj:design_goal', 'sg', 'формулировать/сформулировать', 'результат:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_function_selected', 'obj:design_function', 'sg', 'выбирать/выбрать', 'действие:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_variant_created', 'obj:design_variant', 'sg', 'создавать/создать', 'решение:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_mockup_shows', 'obj:design_mockup', 'sg', 'показывать/показать', 'вид:acc_sg решение:gen_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_prototype_tests', 'obj:design_prototype', 'sg', 'проверять/проверить', 'функция:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_evaluation_finds', 'obj:design_evaluation', 'sg', 'обнаруживать/обнаружить', 'недостаток:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_feedback_changes', 'obj:design_feedback', 'sg', 'изменять/изменить', 'вариант:acc_sg', 0, NULL, 'world:design/170'),
  ('ev:design170_variant_improves', 'obj:design_variant', 'sg', 'улучшать/улучшить', 'решение:acc_sg', 0, NULL, 'world:design/170');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:design170_problem_described', 'ev:design170_audience_identified', 1, 'world:design/170'),
  ('ev:design170_audience_identified', 'ev:design170_goal_formulated', 1, 'world:design/170'),
  ('ev:design170_goal_formulated', 'ev:design170_function_selected', 1, 'world:design/170'),
  ('ev:design170_function_selected', 'ev:design170_variant_created', 1, 'world:design/170'),
  ('ev:design170_variant_created', 'ev:design170_mockup_shows', 1, 'world:design/170'),
  ('ev:design170_mockup_shows', 'ev:design170_prototype_tests', 1, 'world:design/170'),
  ('ev:design170_prototype_tests', 'ev:design170_evaluation_finds', 1, 'world:design/170'),
  ('ev:design170_evaluation_finds', 'ev:design170_feedback_changes', 1, 'world:design/170'),
  ('ev:design170_feedback_changes', 'ev:design170_variant_improves', 1, 'world:design/170'),
  ('ev:design170_variant_improves', 'ev:design170_prototype_tests', 2, 'world:design/170');
