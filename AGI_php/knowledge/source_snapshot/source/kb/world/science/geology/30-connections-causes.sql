-- Геология: дополнительные связи состава и причинные цепочки геологических процессов.
-- Понятия уже созданы в geography/10, chemistry/20 и geology/10-20; этот файл не дублирует владельцев.
-- Метка строк — source = 'world:geology/30'. Источники: Большая российская энциклопедия,
-- статьи «Тектоника плит», «Горные породы», «Выветривание», «Осадочные породы»;
-- школьный учебник географии, разделы «Строение Земли» и «Горные породы».

DELETE FROM rita_relation WHERE source = 'world:geology/30';
DELETE FROM rita_domain_member WHERE source = 'world:geology/30';
DELETE FROM rita_event WHERE source = 'world:geology/30';
DELETE FROM rita_causal WHERE source = 'world:geology/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:earth_mantle', 'part_of', 'obj:earth_core', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:magma', 'part_of', 'obj:earth_mantle', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:lava', 'is_a', 'obj:magma', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:tectonic_plate', 'part_of', 'obj:earth_crust', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:earth_crust', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:earth_mantle', 'made_of', 'obj:mineral', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:granite', 'made_of', 'obj:quartz', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:granite', 'made_of', 'obj:feldspar', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:basalt', 'made_of', 'obj:feldspar', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:limestone', 'made_of', 'obj:mineral', NULL, 3, 'kb', 'world:geology/30', 'kb'),
  ('obj:sandstone', 'made_of', 'obj:quartz', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:sedimentary_rock', 'has_part', 'obj:fossil', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:fossil', 'part_of', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:volcano', 'has_part', 'obj:lava', NULL, 1, 'kb', 'world:geology/30', 'kb'),
  ('obj:rock', 'used_for', 'act:design', NULL, 5, 'kb', 'world:geology/30', 'kb'),
  ('obj:mineral', 'used_for', 'act:design', NULL, 6, 'kb', 'world:geology/30', 'kb'),
  ('obj:fossil', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/30', 'kb'),
  ('obj:geology', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/30', 'kb'),
  ('obj:quartz', 'part_of', 'obj:sandstone', NULL, 3, 'kb', 'world:geology/30', 'kb'),
  ('obj:feldspar', 'part_of', 'obj:granite', NULL, 5, 'kb', 'world:geology/30', 'kb'),
  ('obj:basalt', 'part_of', 'obj:earth_crust', NULL, 3, 'kb', 'world:geology/30', 'kb'),
  ('obj:granite', 'part_of', 'obj:earth_crust', NULL, 4, 'kb', 'world:geology/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology_plate_converges', 'obj:tectonic_plate', 'sg', 'сходиться/сойтись', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_plate_diverges', 'obj:tectonic_plate', 'sg', 'расходиться/разойтись', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_crust_deforms', 'obj:earth_crust', 'sg', 'деформироваться/деформироваться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_earthquake_waves', 'word:толчок', 'sg', 'распространяться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_magma_rises', 'obj:magma', 'sg', 'подниматься', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_volcano_erupts', 'obj:volcano', 'sg', 'извергаться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_lava_cools', 'obj:lava', 'sg', 'застывать/застыть', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_basalt_forms', 'obj:basalt', 'sg', 'образоваться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_wind_breaks_rock', 'obj:wind', 'sg', 'разрушать', 'порода:acc_sg', 0, NULL, 'world:geology/30'),
  ('ev:geology_water_breaks_rock', 'obj:water', 'sg', 'разрушать', 'порода:acc_sg', 0, NULL, 'world:geology/30'),
  ('ev:geology_sediment_accumulates', 'word:осадок', 'sg', 'накапливаться/накопиться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_sedimentary_rock_forms', 'obj:sedimentary_rock', 'sg', 'образоваться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_fossil_buried', 'obj:fossil', 'sg', 'погружаться/погрузиться', '', 0, NULL, 'world:geology/30'),
  ('ev:geology_fossil_preserved', 'obj:fossil', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:geology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology_plate_converges', 'ev:geology_crust_deforms', 1, 'world:geology/30'),
  ('ev:geology_crust_deforms', 'ev:geology_earthquake_waves', 2, 'world:geology/30'),
  ('ev:geology_plate_diverges', 'ev:geology_magma_rises', 1, 'world:geology/30'),
  ('ev:geology_magma_rises', 'ev:geology_volcano_erupts', 2, 'world:geology/30'),
  ('ev:geology_volcano_erupts', 'ev:geology_lava_cools', 1, 'world:geology/30'),
  ('ev:geology_lava_cools', 'ev:geology_basalt_forms', 1, 'world:geology/30'),
  ('ev:wind_blows', 'ev:geology_wind_breaks_rock', 10, 'world:geology/30'),
  ('ev:rain_falls', 'ev:geology_water_breaks_rock', 11, 'world:geology/30'),
  ('ev:geology_wind_breaks_rock', 'ev:geology_sediment_accumulates', 1, 'world:geology/30'),
  ('ev:geology_water_breaks_rock', 'ev:geology_sediment_accumulates', 2, 'world:geology/30'),
  ('ev:geology_sediment_accumulates', 'ev:geology_sedimentary_rock_forms', 1, 'world:geology/30'),
  ('ev:plants_die', 'ev:geology_fossil_buried', 1, 'world:geology/30'),
  ('ev:geology_fossil_buried', 'ev:geology_fossil_preserved', 1, 'world:geology/30'),
  ('ev:geology_sedimentary_rock_forms', 'ev:geology_fossil_preserved', 2, 'world:geology/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:geology', 'world:geology/30'),
  ('dom:science.geology', 'obj:rock', 'world:geology/30'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/30'),
  ('dom:science.geology', 'obj:crystal', 'world:geology/30'),
  ('dom:science.geology', 'obj:magma', 'world:geology/30'),
  ('dom:science.geology', 'obj:lava', 'world:geology/30'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/30'),
  ('dom:science.geology', 'obj:earthquake', 'world:geology/30'),
  ('dom:science.geology', 'obj:tectonic_plate', 'world:geology/30'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/30'),
  ('dom:science.geology', 'obj:earth_mantle', 'world:geology/30'),
  ('dom:science.geology', 'obj:earth_core', 'world:geology/30'),
  ('dom:science.geology', 'obj:granite', 'world:geology/30'),
  ('dom:science.geology', 'obj:basalt', 'world:geology/30'),
  ('dom:science.geology', 'obj:limestone', 'world:geology/30'),
  ('dom:science.geology', 'obj:sandstone', 'world:geology/30'),
  ('dom:science.geology', 'obj:quartz', 'world:geology/30'),
  ('dom:science.geology', 'obj:feldspar', 'world:geology/30'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/30'),
  ('dom:science.geology', 'obj:fossil', 'world:geology/30'),
  ('dom:science.geology', 'obj:mineral_resources', 'world:geology/30');
