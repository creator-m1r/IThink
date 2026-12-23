-- Теория вероятностей: задача 240 — перекрёстные связи с данными, вычислениями и испытаниями.
-- Источники: учебник «Теория вероятностей и математическая статистика»; школьный учебник информатики.

DELETE FROM rita_relation WHERE source = 'world:probability/240';
DELETE FROM rita_domain_member WHERE source = 'world:probability/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:statistical_model', 'is_a', 'obj:mathematical_model', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:statistical_population', 'is_a', 'obj:population', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:dataset', 'is_a', 'obj:data', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:randomized_experiment', 'is_a', 'obj:test', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:random_sample', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:stratified_sample', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:cluster_sample', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:systematic_sample', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:statistics', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:statistics', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:probability/240', 'kb'),
  ('obj:monte_carlo_method', 'used_for', 'act:count', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:monte_carlo_method', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:probability/240', 'kb'),
  ('obj:distribution', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:confidence_interval', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:bayes_theorem', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:random_variable', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:dataset', 'used_for', 'act:count', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:dataset', 'used_for', 'act:compare', NULL, 3, 'kb', 'world:probability/240', 'kb'),
  ('obj:statistical_model', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:probability/240', 'kb'),
  ('obj:randomized_experiment', 'used_for', 'act:test', NULL, 3, 'kb', 'world:probability/240', 'kb'),
  ('obj:probability_theory', 'used_for', 'act:solve_tasks', NULL, 4, 'kb', 'world:probability/240', 'kb'),
  ('obj:sample', 'used_for', 'act:count', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:experiment', 'used_for', 'act:test', NULL, 2, 'kb', 'world:probability/240', 'kb'),
  ('obj:observation', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:probability/240', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:mathematical_model', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:population', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:data', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:test', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:measurement', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:computer', 'world:probability/240'),
  ('dom:science.mathematics.probability', 'obj:program', 'world:probability/240');
