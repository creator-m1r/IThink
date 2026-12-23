-- Геология: дополнительные связи и причинные цепочки геологических процессов.
-- Новых понятий здесь нет: владельцы понятий находятся в предыдущих файлах ветви.
-- Метка строк — source = 'world:geology/80'. Сведения: Большая российская энциклопедия,
-- статьи «Вулканизм», «Землетрясение», «Выветривание», «Ледник», «Пещера»;
-- школьный учебник географии, разделы «Внутренние силы Земли» и «Внешние процессы».

DELETE FROM rita_relation WHERE source = 'world:geology/80';
DELETE FROM rita_event WHERE source = 'world:geology/80';
DELETE FROM rita_causal WHERE source = 'world:geology/80';
DELETE FROM rita_domain_member WHERE source = 'world:geology/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rock', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:mineral', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:igneous_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:sedimentary_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:metamorphic_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:volcano', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:earthquake', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:glacier', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:cave', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:mineral_resources', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:gneiss', 'is_a', 'obj:metamorphic_rock', NULL, 2, 'kb', 'world:geology/80', 'kb'),
  ('obj:slate', 'is_a', 'obj:metamorphic_rock', NULL, 2, 'kb', 'world:geology/80', 'kb'),
  ('obj:earth_crust', 'part_of', 'obj:earth', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:tectonic_plate', 'part_of', 'obj:earth_crust', NULL, 3, 'kb', 'world:geology/80', 'kb'),
  ('obj:volcano', 'has_part', 'obj:crater', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:volcano', 'has_part', 'obj:caldera', NULL, 2, 'kb', 'world:geology/80', 'kb'),
  ('obj:glacier', 'has_part', 'obj:moraine', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:granite', 'made_of', 'obj:feldspar', NULL, 3, 'kb', 'world:geology/80', 'kb'),
  ('obj:granite', 'made_of', 'obj:quartz', NULL, 4, 'kb', 'world:geology/80', 'kb'),
  ('obj:sedimentary_rock', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/80', 'kb'),
  ('obj:rock', 'used_for', 'act:design', NULL, 7, 'kb', 'world:geology/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology_earthquake_occurs', 'obj:earthquake', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_ground_shakes', 'obj:earthquake', 'sg', 'сотрясать', 'земля:acc_sg', 0, NULL, 'world:geology/80'),
  ('ev:geology_glacier_moves', 'obj:glacier', 'sg', 'двигаться/сдвинуться', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_moraine_forms', 'obj:moraine', 'sg', 'образоваться', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_glacier_melts', 'obj:glacier', 'sg', 'таять', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_river_erodes', 'obj:river', 'sg', 'размывать/размыть', 'берег:acc_sg', 0, NULL, 'world:geology/80'),
  ('ev:geology_mineral_dissolves', 'obj:mineral', 'sg', 'растворяться/раствориться', 'в вода:prep_sg', 0, NULL, 'world:geology/80'),
  ('ev:geology_sediment_deposits', 'obj:sediment', 'sg', 'откладываться/отложиться', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_cave_forms', 'obj:cave', 'sg', 'образоваться', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_stalactite_grows', 'obj:stalactite', 'sg', 'расти', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_dune_moves', 'obj:dune', 'sg', 'перемещаться/переместиться', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_ash_settles', 'obj:volcanic_ash', 'sg', 'оседать/осесть', '', 0, NULL, 'world:geology/80'),
  ('ev:geology_lava_solidifies', 'obj:lava', 'sg', 'застывать/застыть', '', 0, NULL, 'world:geology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology_earthquake_occurs', 'ev:geology_ground_shakes', 1, 'world:geology/80'),
  ('ev:geology_glacier_moves', 'ev:geology_moraine_forms', 1, 'world:geology/80'),
  ('ev:geology_glacier_melts', 'ev:snow_melts', 1, 'world:geology/80'),
  ('ev:air_warms', 'ev:geology_glacier_melts', 3, 'world:geology/80'),
  ('ev:rain_falls', 'ev:geology_river_erodes', 12, 'world:geology/80'),
  ('ev:geology_river_erodes', 'ev:geology_sediment_deposits', 1, 'world:geology/80'),
  ('ev:water_evaporates', 'ev:geology_mineral_dissolves', 2, 'world:geology/80'),
  ('ev:geology_mineral_dissolves', 'ev:geology_cave_forms', 1, 'world:geology/80'),
  ('ev:geology_cave_forms', 'ev:geology_stalactite_grows', 1, 'world:geology/80'),
  ('ev:wind_blows', 'ev:geology_dune_moves', 12, 'world:geology/80'),
  ('ev:geology_volcano_erupts', 'ev:geology_ash_settles', 1, 'world:geology/80'),
  ('ev:geology_volcano_erupts', 'ev:geology_lava_solidifies', 2, 'world:geology/80'),
  ('ev:geology_lava_solidifies', 'ev:geology_basalt_forms', 2, 'world:geology/80');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:earthquake', 'world:geology/80'),
  ('dom:science.geology', 'obj:glacier', 'world:geology/80'),
  ('dom:science.geology', 'obj:cave', 'world:geology/80'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/80'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/80'),
  ('dom:science.geology', 'obj:metamorphic_rock', 'world:geology/80');
