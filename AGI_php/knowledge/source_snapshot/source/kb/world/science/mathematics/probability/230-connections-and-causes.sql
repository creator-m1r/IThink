-- Теория вероятностей: задача 230 — связи понятий и причинные цепочки.
-- Источник: учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/230';
DELETE FROM rita_event WHERE source = 'world:probability/230';
DELETE FROM rita_causal WHERE source = 'world:probability/230';
DELETE FROM rita_domain_member WHERE source = 'world:probability/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:conditional_probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:conditional_probability', 'has_quality', 'obj:joint_probability', NULL, 2, 'kb', 'world:probability/230', 'kb'),
  ('obj:independent_events', 'disjoint', 'obj:dependent_events', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:independent_events', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:probability/230', 'kb'),
  ('obj:dependent_events', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:mutually_exclusive_events', 'disjoint', 'obj:event_intersection', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:mutually_exclusive_events', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:probability/230', 'kb'),
  ('obj:event_union', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:event_intersection', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:event_complement', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:event_complement', 'has_quality', 'obj:probability', NULL, 2, 'kb', 'world:probability/230', 'kb'),
  ('obj:total_probability_theorem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:total_probability_theorem', 'has_quality', 'obj:conditional_probability', NULL, 2, 'kb', 'world:probability/230', 'kb'),
  ('obj:joint_probability', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:random_variable', 'has_quality', 'obj:probability_mass_function', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:continuous_random_variable', 'has_quality', 'obj:probability_density', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:probability_mass_function', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:probability_density', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:poisson_distribution', 'is_a', 'obj:distribution', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:binomial_distribution', 'is_a', 'obj:distribution', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:random_process', 'has_part', 'obj:random_variable', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:markov_chain', 'is_a', 'obj:random_process', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:posterior_distribution', 'has_quality', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/230', 'kb'),
  ('obj:prior_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/230', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:prob230_experiment_performed', 'obj:experiment', 'sg', 'проводиться/провести', 'по провод:dat_pl', 0, NULL, 'world:probability/230'),
  ('ev:prob230_outcome_observed', 'obj:outcome', 'sg', 'наблюдаться/наблюдаться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_event_probability_assigned', 'obj:probability', 'sg', 'назначаться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_condition_fixed', 'obj:conditional_probability', 'sg', 'уточняться/уточниться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_conditional_probability_calculated', 'obj:conditional_probability', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_independence_detected', 'obj:independent_events', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_joint_probability_calculated', 'obj:joint_probability', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_union_formed', 'obj:event_union', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_complement_formed', 'obj:event_complement', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:probability/230'),
  ('ev:prob230_total_probability_applied', 'obj:total_probability_theorem', 'sg', 'применяться/примениться', '', 0, NULL, 'world:probability/230');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:prob230_experiment_performed', 'ev:prob230_outcome_observed', 1, 'world:probability/230'),
  ('ev:prob230_outcome_observed', 'ev:prob230_event_probability_assigned', 1, 'world:probability/230'),
  ('ev:prob230_event_probability_assigned', 'ev:prob230_condition_fixed', 1, 'world:probability/230'),
  ('ev:prob230_condition_fixed', 'ev:prob230_conditional_probability_calculated', 1, 'world:probability/230'),
  ('ev:prob230_outcome_observed', 'ev:prob230_independence_detected', 2, 'world:probability/230'),
  ('ev:prob230_independence_detected', 'ev:prob230_joint_probability_calculated', 1, 'world:probability/230'),
  ('ev:prob230_event_probability_assigned', 'ev:prob230_union_formed', 2, 'world:probability/230'),
  ('ev:prob230_event_probability_assigned', 'ev:prob230_complement_formed', 3, 'world:probability/230'),
  ('ev:prob230_condition_fixed', 'ev:prob230_total_probability_applied', 2, 'world:probability/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:conditional_probability', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:independent_events', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:dependent_events', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:mutually_exclusive_events', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:event_union', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:event_intersection', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:event_complement', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:total_probability_theorem', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:joint_probability', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:random_variable', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:continuous_random_variable', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:probability_mass_function', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:probability_density', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:poisson_distribution', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:binomial_distribution', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:random_process', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:markov_chain', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:posterior_distribution', 'world:probability/230'),
  ('dom:science.mathematics.probability', 'obj:prior_distribution', 'world:probability/230');
