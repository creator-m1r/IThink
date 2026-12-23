-- Социология и политология: связи понятий, события и причины социальной и политической жизни.
-- Понятия созданы в 10-concepts.sql и 20-concepts.sql; здесь только связи и события.
-- Метка строк — source = 'world:sociology/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Общество», «Население», «Выборы», «Парламент», «Государство»;
-- обществознание, 8–9 классы; демографические определения ООН.

DELETE FROM rita_relation WHERE source = 'world:sociology/30';
DELETE FROM rita_event WHERE source = 'world:sociology/30';
DELETE FROM rita_causal WHERE source = 'world:sociology/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sociology', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:political_science', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:social_group', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:population', NULL, 2, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:family', NULL, 3, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:state', NULL, 4, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:city', NULL, 5, 'kb', 'world:sociology/30', 'kb'),
  ('obj:society', 'has_part', 'obj:political_party', NULL, 6, 'kb', 'world:sociology/30', 'kb'),
  ('obj:social_group', 'has_part', 'obj:citizen', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:state', 'has_part', 'obj:political_power', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:state', 'has_part', 'obj:government', NULL, 2, 'kb', 'world:sociology/30', 'kb'),
  ('obj:state', 'has_part', 'obj:parliament', NULL, 3, 'kb', 'world:sociology/30', 'kb'),
  ('obj:state', 'has_part', 'obj:president', NULL, 4, 'kb', 'world:sociology/30', 'kb'),
  ('obj:political_power', 'part_of', 'obj:state', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:government', 'part_of', 'obj:state', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:parliament', 'part_of', 'obj:state', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:president', 'part_of', 'obj:state', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:election', 'has_part', 'obj:voter', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:election', 'has_part', 'obj:candidate', NULL, 2, 'kb', 'world:sociology/30', 'kb'),
  ('obj:political_party', 'has_part', 'obj:citizen', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:democracy', 'has_part', 'obj:election', NULL, 1, 'kb', 'world:sociology/30', 'kb'),
  ('obj:republic', 'is_a', 'obj:political_regime', NULL, 2, 'kb', 'world:sociology/30', 'kb'),
  ('obj:monarchy', 'is_a', 'obj:political_regime', NULL, 2, 'kb', 'world:sociology/30', 'kb'),
  ('obj:census', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc30_population_grows', 'obj:population', 'sg', 'расти', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_population_declines', 'obj:population', 'sg', 'сокращаться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_census_conducted', 'obj:census', 'sg', 'проводиться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_citizens_vote', 'obj:citizen', 'pl', 'голосовать', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_election_held', 'obj:election', 'sg', 'проходить', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_parties_compete', 'obj:political_party', 'pl', 'участвовать', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_parliament_forms', 'obj:parliament', 'sg', 'формироваться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_government_forms', 'obj:government', 'sg', 'формироваться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_government_acts', 'obj:government', 'sg', 'действовать', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_power_decides', 'obj:political_power', 'sg', 'принимать', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_city_grows', 'obj:city', 'sg', 'расти', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_people_migrate', 'obj:population', 'sg', 'переселяться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_births_increase', 'obj:population', 'sg', 'увеличиваться', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_civic_participation_grows', 'obj:citizen', 'sg', 'участвовать', '', 0, NULL, 'world:sociology/30'),
  ('ev:soc30_social_relations_change', 'obj:social_relation', 'pl', 'изменяться', '', 0, NULL, 'world:sociology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc30_births_increase', 'ev:soc30_population_grows', 1, 'world:sociology/30'),
  ('ev:soc30_people_migrate', 'ev:soc30_population_grows', 2, 'world:sociology/30'),
  ('ev:soc30_population_grows', 'ev:soc30_city_grows', 3, 'world:sociology/30'),
  ('ev:soc30_population_declines', 'ev:soc30_city_grows', 4, 'world:sociology/30'),
  ('ev:soc30_census_conducted', 'ev:soc30_social_relations_change', 5, 'world:sociology/30'),
  ('ev:soc30_citizens_vote', 'ev:soc30_election_held', 6, 'world:sociology/30'),
  ('ev:soc30_parties_compete', 'ev:soc30_election_held', 7, 'world:sociology/30'),
  ('ev:soc30_election_held', 'ev:soc30_parliament_forms', 8, 'world:sociology/30'),
  ('ev:soc30_election_held', 'ev:soc30_government_forms', 9, 'world:sociology/30'),
  ('ev:soc30_parliament_forms', 'ev:soc30_civic_participation_grows', 10, 'world:sociology/30'),
  ('ev:soc30_government_forms', 'ev:soc30_government_acts', 11, 'world:sociology/30'),
  ('ev:soc30_power_decides', 'ev:soc30_government_acts', 12, 'world:sociology/30'),
  ('ev:soc30_civic_participation_grows', 'ev:soc30_social_relations_change', 13, 'world:sociology/30'),
  ('ev:soc30_social_relations_change', 'ev:soc30_population_grows', 14, 'world:sociology/30'),
  ('ev:soc30_election_held', 'ev:soc30_civic_participation_grows', 15, 'world:sociology/30');
