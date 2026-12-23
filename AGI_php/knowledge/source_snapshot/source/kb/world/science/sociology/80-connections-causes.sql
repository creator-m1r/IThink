-- Социология: дополнительные связи понятий, события и причинные цепочки.
-- Понятия принадлежат предыдущим файлам ветви; этот файл новых владельцев не создаёт.
-- Метка строк — source = 'world:sociology/80'. Источники: Большая российская энциклопедия,
-- статьи «Социальная норма», «Социальный статус», «Социальная роль», «Социальная интеграция»,
-- «Социальная мобильность», «Социальный контроль»; учебник обществознания, 8–9 классы.

DELETE FROM rita_relation WHERE source = 'world:sociology/80';
DELETE FROM rita_event WHERE source = 'world:sociology/80';
DELETE FROM rita_causal WHERE source = 'world:sociology/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:social_norm', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_norm', 'has_part', 'obj:social_control', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_status', 'has_part', 'obj:social_role', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_role', 'part_of', 'obj:social_institution', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_institution', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_group', 'has_part', 'obj:social_status', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_group', 'has_part', 'obj:social_role', NULL, 2, 'kb', 'world:sociology/80', 'kb'),
  ('obj:community', 'has_part', 'obj:social_relation', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:community', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:family_structure', 'has_part', 'obj:social_role', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_stratification', 'has_part', 'obj:social_class', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_stratification', 'has_part', 'obj:social_stratum', NULL, 2, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_mobility', 'part_of', 'obj:social_stratification', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_mobility', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_control', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_deviance', 'part_of', 'obj:social_relation', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_integration', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_exclusion', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:social_segregation', 'part_of', 'obj:social_stratification', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:urbanization', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:population_migration', 'part_of', 'obj:population', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:population_migration', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:collective_action', 'has_part', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:collective_action', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:sociological_survey', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:sociological_interview', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:sociological_observation', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/80', 'kb'),
  ('obj:sociological_comparison', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:sociology/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc80_norms_spread', 'obj:social_norm', 'pl', 'распространяться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_norms_control', 'obj:social_control', 'sg', 'действовать', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_roles_form', 'obj:social_role', 'pl', 'формироваться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_status_changes', 'obj:social_status', 'pl', 'изменяться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_group_integrates', 'obj:social_group', 'sg', 'объединяться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_exclusion_grows', 'obj:social_exclusion', 'sg', 'усиливаться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_mobility_occurs', 'obj:social_mobility', 'sg', 'происходить', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_deviance_appears', 'obj:social_deviance', 'sg', 'появляться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_city_expands', 'obj:city', 'sg', 'расширяться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_people_move', 'obj:population', 'sg', 'переселяться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_survey_done', 'obj:sociological_survey', 'sg', 'проводиться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_interview_done', 'obj:sociological_interview', 'sg', 'проводиться', '', 0, NULL, 'world:sociology/80'),
  ('ev:soc80_collective_acts', 'obj:collective_action', 'sg', 'действовать', '', 0, NULL, 'world:sociology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc80_norms_spread', 'ev:soc80_norms_control', 1, 'world:sociology/80'),
  ('ev:soc80_norms_control', 'ev:soc80_roles_form', 2, 'world:sociology/80'),
  ('ev:soc80_roles_form', 'ev:soc80_status_changes', 3, 'world:sociology/80'),
  ('ev:soc80_group_integrates', 'ev:soc80_norms_spread', 4, 'world:sociology/80'),
  ('ev:soc80_status_changes', 'ev:soc80_mobility_occurs', 5, 'world:sociology/80'),
  ('ev:soc80_exclusion_grows', 'ev:soc80_group_integrates', 6, 'world:sociology/80'),
  ('ev:soc80_deviance_appears', 'ev:soc80_norms_control', 7, 'world:sociology/80'),
  ('ev:soc80_people_move', 'ev:soc80_city_expands', 8, 'world:sociology/80'),
  ('ev:soc80_city_expands', 'ev:soc80_group_integrates', 9, 'world:sociology/80'),
  ('ev:soc80_survey_done', 'ev:soc80_status_changes', 10, 'world:sociology/80'),
  ('ev:soc80_interview_done', 'ev:soc80_norms_spread', 11, 'world:sociology/80'),
  ('ev:soc80_collective_acts', 'ev:soc80_group_integrates', 12, 'world:sociology/80'),
  ('ev:soc80_group_integrates', 'ev:soc80_collective_acts', 13, 'world:sociology/80'),
  ('ev:soc80_mobility_occurs', 'ev:soc80_status_changes', 14, 'world:sociology/80');
