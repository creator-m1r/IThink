-- Политология: связи политических понятий и причинные цепочки политической динамики.
-- Новых владельцев понятий в файле нет; используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:sociology/180'. Источники: Большая российская энциклопедия,
-- статьи «Политическая система», «Политический конфликт», «Политическое участие»;
-- учебник обществознания, 9 класс.

DELETE FROM rita_relation WHERE source = 'world:sociology/180';
DELETE FROM rita_event WHERE source = 'world:sociology/180';
DELETE FROM rita_causal WHERE source = 'world:sociology/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:political_public_sphere', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_pluralism', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_ideology', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_agitation', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_protest', 'part_of', 'obj:social_movement', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:civil_disobedience', 'part_of', 'obj:political_protest', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_polarization', 'part_of', 'obj:social_conflict', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_consensus', 'used_for', 'obj:political_decision', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_compromise', 'used_for', 'obj:political_decision', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_crisis', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_revolution', 'part_of', 'obj:social_change', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_violence', 'part_of', 'obj:social_conflict', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_patronage', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_corruption', 'part_of', 'obj:public_administration', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_sanction', 'used_for', 'obj:social_control', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_cohesion', 'used_for', 'obj:social_organization', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_capital', 'part_of', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_problem', 'part_of', 'obj:political_agenda', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_movement', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:social_organization', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/180', 'kb'),
  ('obj:political_public_sphere', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc180_public_discussion', 'obj:political_public_sphere', 'sg', 'обсуждаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_interests_expressed', 'obj:political_pluralism', 'sg', 'проявляться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_agitation_spreads', 'obj:political_agitation', 'sg', 'распространяться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_protest_grows', 'obj:political_protest', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_polarization_grows', 'obj:political_polarization', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_consensus_reached', 'obj:political_consensus', 'sg', 'достигаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_compromise_reached', 'obj:political_compromise', 'sg', 'достигаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_crisis_deepens', 'obj:political_crisis', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_decision_made', 'obj:political_decision', 'sg', 'приниматься', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_cohesion_grows', 'obj:social_cohesion', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_movement_unites', 'obj:social_movement', 'sg', 'объединяться', '', 0, NULL, 'world:sociology/180'),
  ('ev:soc180_social_change_occurs', 'obj:social_change', 'sg', 'происходить', '', 0, NULL, 'world:sociology/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc180_public_discussion', 'ev:soc180_interests_expressed', 1, 'world:sociology/180'),
  ('ev:soc180_interests_expressed', 'ev:soc180_agitation_spreads', 2, 'world:sociology/180'),
  ('ev:soc180_agitation_spreads', 'ev:soc180_protest_grows', 3, 'world:sociology/180'),
  ('ev:soc180_protest_grows', 'ev:soc180_movement_unites', 4, 'world:sociology/180'),
  ('ev:soc180_movement_unites', 'ev:soc180_social_change_occurs', 5, 'world:sociology/180'),
  ('ev:soc180_polarization_grows', 'ev:soc180_crisis_deepens', 6, 'world:sociology/180'),
  ('ev:soc180_crisis_deepens', 'ev:soc180_public_discussion', 7, 'world:sociology/180'),
  ('ev:soc180_public_discussion', 'ev:soc180_consensus_reached', 8, 'world:sociology/180'),
  ('ev:soc180_public_discussion', 'ev:soc180_compromise_reached', 9, 'world:sociology/180'),
  ('ev:soc180_consensus_reached', 'ev:soc180_decision_made', 10, 'world:sociology/180'),
  ('ev:soc180_compromise_reached', 'ev:soc180_decision_made', 11, 'world:sociology/180'),
  ('ev:soc180_decision_made', 'ev:soc180_cohesion_grows', 12, 'world:sociology/180'),
  ('ev:soc180_cohesion_grows', 'ev:soc180_movement_unites', 13, 'world:sociology/180'),
  ('ev:soc180_protest_grows', 'ev:soc180_polarization_grows', 14, 'world:sociology/180'),
  ('ev:soc180_cohesion_grows', 'ev:soc180_consensus_reached', 15, 'world:sociology/180'),
  ('ev:soc180_social_change_occurs', 'ev:soc180_public_discussion', 16, 'world:sociology/180');
