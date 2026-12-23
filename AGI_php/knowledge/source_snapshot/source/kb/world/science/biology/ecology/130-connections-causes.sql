-- Экология, раунд 18, задача 3: дополнительные связи понятий и причинные цепочки.
-- Новых понятий файл не создаёт: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:ecology/130'.
-- Источники: Большая российская энциклопедия, статьи «Экосистема», «Пищевая цепь»,
-- «Популяция», «Биоразнообразие», «Инвазионные виды» и «Круговорот веществ»;
-- учебник биологии для 9 класса, разделы «Экосистемы» и «Сообщества».

DELETE FROM rita_relation WHERE source = 'world:ecology/130';
DELETE FROM rita_event WHERE source = 'world:ecology/130';
DELETE FROM rita_causal WHERE source = 'world:ecology/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem', 'has_quality', 'obj:ecosystem_stability', NULL, 5, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecosystem', 'has_quality', 'obj:biodiversity', NULL, 6, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_growth', NULL, 5, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_regulation', NULL, 6, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_population', 'has_quality', 'obj:population_density', NULL, 7, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_population', 'part_of', 'obj:ecological_community', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:food_web', 'has_part', 'obj:eco_producer', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:food_web', 'has_part', 'obj:eco_consumer', NULL, 3, 'kb', 'world:ecology/130', 'kb'),
  ('obj:food_web', 'has_part', 'obj:decomposer', NULL, 4, 'kb', 'world:ecology/130', 'kb'),
  ('obj:food_web', 'has_part', 'obj:trophic_level', NULL, 5, 'kb', 'world:ecology/130', 'kb'),
  ('obj:eco_producer', 'part_of', 'obj:food_web', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:eco_consumer', 'part_of', 'obj:food_web', NULL, 3, 'kb', 'world:ecology/130', 'kb'),
  ('obj:decomposer', 'part_of', 'obj:food_web', NULL, 4, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_niche', 'part_of', 'obj:ecosystem', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:habitat_connectivity', 'has_quality', 'obj:habitat_quality', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_monitoring', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_monitoring', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:bioindication', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_forecast', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_restoration', 'part_of', 'obj:nature_protection', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_restoration', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:ecology/130', 'kb'),
  ('obj:ecological_succession', 'part_of', 'obj:ecosystem', NULL, 3, 'kb', 'world:ecology/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:eco130_population_grows', 'obj:ecological_population', 'sg', 'расти', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_resources_limit', 'obj:ecological_population', 'sg', 'ограничиваться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_consumers_increase', 'obj:eco_consumer', 'pl', 'увеличиваться/увеличиться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_predator_hunts', 'obj:predator', 'sg', 'охотиться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_prey_declines', 'obj:animal', 'sg', 'сокращаться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_detritus_forms', 'obj:detritus', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_waste_decomposes', 'obj:eco_decomposer', 'pl', 'разлагать/разложить', 'детрит:acc_sg', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_mineralization_occurs', 'obj:mineralization', 'sg', 'происходить', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_producers_grow', 'obj:eco_producer', 'pl', 'расти', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_invasive_spreads', 'obj:invasive_species', 'sg', 'распространяться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_native_declines', 'obj:species', 'pl', 'сокращаться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_biodiversity_falls', 'obj:biodiversity', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_habitat_connects', 'obj:habitat_connectivity', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_species_returns', 'obj:species', 'pl', 'возвращаться/вернуться', '', 0, NULL, 'world:ecology/130'),
  ('ev:eco130_biodiversity_grows', 'obj:biodiversity', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:ecology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:eco130_population_grows', 'ev:eco130_resources_limit', 1, 'world:ecology/130'),
  ('ev:eco130_resources_limit', 'ev:eco130_consumers_increase', 1, 'world:ecology/130'),
  ('ev:eco130_consumers_increase', 'ev:eco130_predator_hunts', 1, 'world:ecology/130'),
  ('ev:eco130_predator_hunts', 'ev:eco130_prey_declines', 1, 'world:ecology/130'),
  ('ev:eco130_detritus_forms', 'ev:eco130_waste_decomposes', 1, 'world:ecology/130'),
  ('ev:eco130_waste_decomposes', 'ev:eco130_mineralization_occurs', 1, 'world:ecology/130'),
  ('ev:eco130_mineralization_occurs', 'ev:eco130_producers_grow', 1, 'world:ecology/130'),
  ('ev:eco130_invasive_spreads', 'ev:eco130_native_declines', 1, 'world:ecology/130'),
  ('ev:eco130_native_declines', 'ev:eco130_biodiversity_falls', 1, 'world:ecology/130'),
  ('ev:eco130_habitat_connects', 'ev:eco130_species_returns', 1, 'world:ecology/130'),
  ('ev:eco130_species_returns', 'ev:eco130_biodiversity_grows', 1, 'world:ecology/130');
