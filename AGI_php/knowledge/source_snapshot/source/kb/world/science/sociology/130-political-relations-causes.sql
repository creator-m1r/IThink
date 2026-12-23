-- Политология: связи политических институтов, участников и решений, а также их причинные цепочки.
-- Новых владельцев понятий в файле нет; все ссылки относятся к понятиям предыдущих задач ветви.
-- Метка строк — source = 'world:sociology/130'. Источники: Большая российская энциклопедия,
-- статьи «Политическая система», «Политическое участие», «Политическое решение», «Политическая коммуникация»;
-- учебник обществознания, 9 класс.

DELETE FROM rita_relation WHERE source = 'world:sociology/130';
DELETE FROM rita_event WHERE source = 'world:sociology/130';
DELETE FROM rita_causal WHERE source = 'world:sociology/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electoral_district', 'part_of', 'obj:election', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:interest_group', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:interest_group', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:lobbying', 'part_of', 'obj:public_policy', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:lobbying', 'used_for', 'obj:political_representation', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:public_administration', 'part_of', 'obj:political_institution', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:public_administration', 'used_for', 'obj:political_decision', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_elite', 'part_of', 'obj:political_institution', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_recruitment', 'used_for', 'obj:political_representation', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:confederation', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_mobilization', 'used_for', 'obj:political_social_movement', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_mobilization', 'part_of', 'obj:political_participation', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_accountability', 'part_of', 'obj:public_administration', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_social_movement', 'used_for', 'obj:political_mobilization', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_social_movement', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_communication', 'part_of', 'obj:public_policy', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_communication', 'used_for', 'obj:political_representation', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_representation', 'part_of', 'obj:political_institution', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_representation', 'used_for', 'obj:political_decision', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_decision', 'part_of', 'obj:public_policy', NULL, 1, 'kb', 'world:sociology/130', 'kb'),
  ('obj:political_agenda', 'part_of', 'obj:public_policy', NULL, 1, 'kb', 'world:sociology/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc130_interest_group_acts', 'obj:interest_group', 'sg', 'действовать', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_lobbying_occurs', 'obj:lobbying', 'sg', 'осуществляться', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_communication_occurs', 'obj:political_communication', 'sg', 'происходить', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_agenda_changes', 'obj:political_agenda', 'sg', 'изменяться', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_election_held', 'obj:election', 'sg', 'проходить', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_representation_forms', 'obj:political_representation', 'sg', 'формироваться', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_decision_made', 'obj:political_decision', 'sg', 'приниматься', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_accountability_appears', 'obj:political_accountability', 'sg', 'возникать', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_mobilization_grows', 'obj:political_mobilization', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_movement_unites', 'obj:political_social_movement', 'sg', 'объединяться', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_administration_acts', 'obj:public_administration', 'sg', 'действовать', '', 0, NULL, 'world:sociology/130'),
  ('ev:soc130_elite_recruited', 'obj:political_elite', 'sg', 'формироваться', '', 0, NULL, 'world:sociology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc130_interest_group_acts', 'ev:soc130_lobbying_occurs', 1, 'world:sociology/130'),
  ('ev:soc130_lobbying_occurs', 'ev:soc130_communication_occurs', 2, 'world:sociology/130'),
  ('ev:soc130_communication_occurs', 'ev:soc130_agenda_changes', 3, 'world:sociology/130'),
  ('ev:soc130_agenda_changes', 'ev:soc130_decision_made', 4, 'world:sociology/130'),
  ('ev:soc130_election_held', 'ev:soc130_representation_forms', 5, 'world:sociology/130'),
  ('ev:soc130_representation_forms', 'ev:soc130_decision_made', 6, 'world:sociology/130'),
  ('ev:soc130_decision_made', 'ev:soc130_administration_acts', 7, 'world:sociology/130'),
  ('ev:soc130_administration_acts', 'ev:soc130_accountability_appears', 8, 'world:sociology/130'),
  ('ev:soc130_movement_unites', 'ev:soc130_mobilization_grows', 9, 'world:sociology/130'),
  ('ev:soc130_mobilization_grows', 'ev:soc130_election_held', 10, 'world:sociology/130'),
  ('ev:soc130_elite_recruited', 'ev:soc130_administration_acts', 11, 'world:sociology/130'),
  ('ev:soc130_communication_occurs', 'ev:soc130_accountability_appears', 12, 'world:sociology/130'),
  ('ev:soc130_election_held', 'ev:soc130_elite_recruited', 13, 'world:sociology/130'),
  ('ev:soc130_accountability_appears', 'ev:soc130_communication_occurs', 14, 'world:sociology/130');
