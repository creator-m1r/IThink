-- Экология, задача 3: связи понятий и причинно-следственные цепочки экосистем.
-- Новых понятий файл не создаёт; все участники принадлежат картине мира или ветви экологии.
-- Метка строк — source = 'world:ecology/80'.
-- Источники: Большая российская энциклопедия, статьи «Экосистема», «Популяция»,
-- «Экологическая ниша», «Эвтрофикация», «Биоразнообразие», «Охрана природы»;
-- учебник биологии для 9 класса, разделы об экосистемах и популяциях.

DELETE FROM rita_relation WHERE source = 'world:ecology/80';
DELETE FROM rita_event WHERE source = 'world:ecology/80';
DELETE FROM rita_causal WHERE source = 'world:ecology/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem', 'has_part', 'obj:habitat', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecosystem', 'has_part', 'obj:biodiversity', NULL, 2, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecosystem', 'has_part', 'obj:ecological_population', NULL, 3, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecosystem', 'has_quality', 'obj:species_richness', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_density', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:carrying_capacity', NULL, 2, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_population', 'part_of', 'obj:ecosystem', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:keystone_species', 'part_of', 'obj:ecosystem', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:species_richness', 'part_of', 'obj:biodiversity', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:habitat_fragmentation', 'part_of', 'obj:environmental_impact', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:eutrophication', 'part_of', 'obj:environmental_impact', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:bioaccumulation', 'part_of', 'obj:environmental_impact', NULL, 2, 'kb', 'world:ecology/80', 'kb'),
  ('obj:carbon_footprint', 'part_of', 'obj:environmental_impact', NULL, 3, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_monitoring', 'has_part', 'obj:ecological_indicator', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_monitoring', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_indicator', 'part_of', 'obj:ecological_monitoring', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:bioindication', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_forecast', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_model', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_restoration', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:ecological_restoration', 'part_of', 'obj:nature_protection', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:carrying_capacity', 'has_quality', 'obj:population_density', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:environmental_impact', 'has_part', 'obj:habitat_fragmentation', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:environmental_impact', 'has_part', 'obj:eutrophication', NULL, 2, 'kb', 'world:ecology/80', 'kb'),
  ('obj:environmental_impact', 'has_part', 'obj:bioaccumulation', NULL, 3, 'kb', 'world:ecology/80', 'kb'),
  ('obj:biodiversity', 'has_quality', 'obj:species_richness', NULL, 1, 'kb', 'world:ecology/80', 'kb'),
  ('obj:habitat', 'has_quality', 'obj:ecological_indicator', NULL, 1, 'kb', 'world:ecology/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:eco80_population_grows', 'obj:ecological_population', 'sg', 'расти', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_resources_limit', 'obj:ecological_population', 'sg', 'ограничиваться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_population_declines', 'obj:ecological_population', 'sg', 'сокращаться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_habitat_fragments', 'obj:habitat', 'sg', 'разделяться/разделиться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_species_disappear', 'obj:species', 'pl', 'исчезать/исчезнуть', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_eutrophication_grows', 'obj:eutrophication', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_oxygen_decreases', 'obj:oxygen', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_predator_hunts', 'obj:predator', 'sg', 'охотиться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_prey_declines', 'obj:animal', 'sg', 'сокращаться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_monitoring_records', 'obj:ecological_monitoring', 'sg', 'обнаруживать/обнаружить', 'изменение:acc_sg', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_forecast_prepared', 'obj:ecological_forecast', 'sg', 'составляться/составиться', '', 0, NULL, 'world:ecology/80'),
  ('ev:eco80_ecosystem_recovers', 'obj:ecosystem', 'sg', 'восстанавливаться/восстановиться', '', 0, NULL, 'world:ecology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:eco80_population_grows', 'ev:eco80_resources_limit', 1, 'world:ecology/80'),
  ('ev:eco80_resources_limit', 'ev:eco80_population_declines', 1, 'world:ecology/80'),
  ('ev:eco80_habitat_fragments', 'ev:eco80_species_disappear', 1, 'world:ecology/80'),
  ('ev:eco80_species_disappear', 'ev:eco_biodiversity_falls', 3, 'world:ecology/80'),
  ('ev:eco80_eutrophication_grows', 'ev:eco80_oxygen_decreases', 1, 'world:ecology/80'),
  ('ev:eco80_oxygen_decreases', 'ev:eco80_population_declines', 2, 'world:ecology/80'),
  ('ev:eco80_predator_hunts', 'ev:eco80_prey_declines', 1, 'world:ecology/80'),
  ('ev:eco80_prey_declines', 'ev:eco_biodiversity_falls', 4, 'world:ecology/80'),
  ('ev:eco80_monitoring_records', 'ev:eco80_forecast_prepared', 1, 'world:ecology/80'),
  ('ev:eco80_forecast_prepared', 'ev:eco80_ecosystem_recovers', 1, 'world:ecology/80'),
  ('ev:eco_forest_restored', 'ev:eco80_ecosystem_recovers', 1, 'world:ecology/80'),
  ('ev:eco80_ecosystem_recovers', 'ev:eco_biodiversity_grows', 2, 'world:ecology/80');
