-- Теория вероятностей: задача 290 — связи и причины вероятностного вывода.
-- Источник: учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/290';
DELETE FROM rita_event WHERE source = 'world:probability/290';
DELETE FROM rita_causal WHERE source = 'world:probability/290';
DELETE FROM rita_domain_member WHERE source = 'world:probability/290';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:conditional_probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:conditional_probability', 'has_quality', 'obj:joint_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:dependent_events', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:independent_events', 'disjoint', 'obj:dependent_events', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:independent_events', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:probability/290', 'kb'),
  ('obj:mutually_exclusive_events', 'disjoint', 'obj:event_intersection', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:event_union', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:event_intersection', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:event_complement', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:event_complement', 'has_quality', 'obj:probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:total_probability_theorem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:total_probability_theorem', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:joint_probability', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:posterior_probability', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:prior_probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:posterior_distribution', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:prior_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:joint_distribution', 'has_part', 'obj:marginal_distribution', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:marginal_distribution', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:random_variable', 'has_quality', 'obj:probability_mass_function', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:continuous_random_variable', 'has_quality', 'obj:probability_density', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:probability_mass_function', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:probability_density', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:sample', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/290', 'kb'),
  ('obj:empirical_probability', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/290', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:prob290_experiment_performed', 'obj:experiment', 'sg', 'проводиться/провести', 'по провод:dat_pl', 0, NULL, 'world:probability/290'),
  ('ev:prob290_outcome_observed', 'obj:outcome', 'sg', 'наблюдаться/наблюдаться', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_sample_collected', 'obj:sample', 'sg', 'собираться/собраться', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_distribution_estimated', 'obj:distribution', 'sg', 'оцениваться/оценить', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_condition_fixed', 'obj:conditional_probability', 'sg', 'уточняться/уточниться', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_joint_probability_calculated', 'obj:joint_probability', 'sg', 'вычисляться/вычислить', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_posterior_updated', 'obj:posterior_probability', 'sg', 'обновляться/обновить', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_complement_formed', 'obj:event_complement', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_total_probability_applied', 'obj:total_probability_theorem', 'sg', 'применяться/применить', '', 0, NULL, 'world:probability/290'),
  ('ev:prob290_marginal_distribution_derived', 'obj:marginal_distribution', 'sg', 'получаться/получить', '', 0, NULL, 'world:probability/290');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:prob290_experiment_performed', 'ev:prob290_outcome_observed', 1, 'world:probability/290'),
  ('ev:prob290_outcome_observed', 'ev:prob290_sample_collected', 1, 'world:probability/290'),
  ('ev:prob290_sample_collected', 'ev:prob290_distribution_estimated', 1, 'world:probability/290'),
  ('ev:prob290_outcome_observed', 'ev:prob290_condition_fixed', 2, 'world:probability/290'),
  ('ev:prob290_condition_fixed', 'ev:prob290_joint_probability_calculated', 1, 'world:probability/290'),
  ('ev:prob290_joint_probability_calculated', 'ev:prob290_posterior_updated', 1, 'world:probability/290'),
  ('ev:prob290_outcome_observed', 'ev:prob290_complement_formed', 3, 'world:probability/290'),
  ('ev:prob290_condition_fixed', 'ev:prob290_total_probability_applied', 2, 'world:probability/290'),
  ('ev:prob290_joint_probability_calculated', 'ev:prob290_marginal_distribution_derived', 2, 'world:probability/290');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:conditional_probability', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:joint_probability', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:dependent_events', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:independent_events', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:mutually_exclusive_events', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:event_union', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:event_intersection', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:event_complement', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:total_probability_theorem', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:posterior_probability', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:prior_probability', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:posterior_distribution', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:prior_distribution', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:joint_distribution', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:marginal_distribution', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:random_variable', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:continuous_random_variable', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:probability_mass_function', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:probability_density', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:sample', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:distribution', 'world:probability/290'),
  ('dom:science.mathematics.probability', 'obj:empirical_probability', 'world:probability/290');
