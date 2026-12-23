-- Экология, раунд 23, задача 3: связи между уровнями экосистемы и причинные цепочки.
-- Новых понятий файл не создаёт: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:ecology/180'.
-- Источники: Большая российская энциклопедия, статьи «Экосистема», «Биоразнообразие»,
-- «Охрана природы», «Эвтрофикация»; учебник биологии для 9 класса, раздел «Экосистемы».

DELETE FROM rita_relation WHERE source = 'world:ecology/180';
DELETE FROM rita_event WHERE source = 'world:ecology/180';
DELETE FROM rita_causal WHERE source = 'world:ecology/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecological_community', 'has_part', 'obj:detritivore', NULL, 5, 'kb', 'world:ecology/180', 'kb'),
  ('obj:food_web', 'has_part', 'obj:detritivore', NULL, 6, 'kb', 'world:ecology/180', 'kb'),
  ('obj:detritivore', 'part_of', 'obj:food_web', NULL, 5, 'kb', 'world:ecology/180', 'kb'),
  ('obj:ecological_niche', 'has_quality', 'obj:habitat_quality', NULL, 3, 'kb', 'world:ecology/180', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:habitat_quality', NULL, 8, 'kb', 'world:ecology/180', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:limiting_factor', NULL, 9, 'kb', 'world:ecology/180', 'kb'),
  ('obj:invasive_species', 'has_quality', 'obj:invasion_pressure', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:invasive_species', 'part_of', 'obj:ecological_community', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:indicator_species', 'part_of', 'obj:ecological_community', NULL, 3, 'kb', 'world:ecology/180', 'kb'),
  ('obj:protected_area', 'has_part', 'obj:habitat', NULL, 1, 'kb', 'world:ecology/180', 'kb'),
  ('obj:protected_area', 'has_part', 'obj:ecosystem', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:protected_area', 'part_of', 'obj:nature_protection', NULL, 4, 'kb', 'world:ecology/180', 'kb'),
  ('obj:nature_protection', 'has_part', 'obj:protected_area', NULL, 3, 'kb', 'world:ecology/180', 'kb'),
  ('obj:carbon_sink', 'part_of', 'obj:ecosystem', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:ecosystem_approach', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:environmental_impact_assessment', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:ecology/180', 'kb'),
  ('obj:conservation_biology', 'used_for', 'act:understand_essence', NULL, 3, 'kb', 'world:ecology/180', 'kb'),
  ('obj:conservation_biology', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:ecology/180', 'kb'),
  ('obj:ecosystem_function', 'part_of', 'obj:ecosystem', NULL, 4, 'kb', 'world:ecology/180', 'kb'),
  ('obj:genetic_diversity', 'part_of', 'obj:biodiversity', NULL, 2, 'kb', 'world:ecology/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:eco180_deforestation_occurs', 'obj:deforestation', 'sg', 'происходить', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_habitat_loss_grows', 'obj:habitat_loss', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_population_declines', 'obj:ecological_population', 'sg', 'сокращаться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_biodiversity_falls', 'obj:biodiversity', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_invasive_spreads', 'obj:invasive_species', 'sg', 'распространяться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_invasion_pressure_grows', 'obj:invasion_pressure', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_eutrophication_grows', 'obj:eutrophication', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_oxygen_decreases', 'obj:oxygen', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_restoration_occurs', 'obj:ecological_restoration', 'sg', 'происходить', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_ecosystem_recovers', 'obj:ecosystem', 'sg', 'восстанавливаться/восстановиться', '', 0, NULL, 'world:ecology/180'),
  ('ev:eco180_biodiversity_grows', 'obj:biodiversity', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:ecology/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:eco180_deforestation_occurs', 'ev:eco180_habitat_loss_grows', 1, 'world:ecology/180'),
  ('ev:eco180_habitat_loss_grows', 'ev:eco180_population_declines', 1, 'world:ecology/180'),
  ('ev:eco180_population_declines', 'ev:eco180_biodiversity_falls', 1, 'world:ecology/180'),
  ('ev:eco180_invasive_spreads', 'ev:eco180_invasion_pressure_grows', 1, 'world:ecology/180'),
  ('ev:eco180_invasion_pressure_grows', 'ev:eco180_population_declines', 2, 'world:ecology/180'),
  ('ev:eco180_eutrophication_grows', 'ev:eco180_oxygen_decreases', 1, 'world:ecology/180'),
  ('ev:eco180_oxygen_decreases', 'ev:eco180_population_declines', 3, 'world:ecology/180'),
  ('ev:eco180_restoration_occurs', 'ev:eco180_ecosystem_recovers', 1, 'world:ecology/180'),
  ('ev:eco180_ecosystem_recovers', 'ev:eco180_biodiversity_grows', 1, 'world:ecology/180'),
  ('ev:eco180_biodiversity_grows', 'ev:eco180_ecosystem_recovers', 2, 'world:ecology/180');
