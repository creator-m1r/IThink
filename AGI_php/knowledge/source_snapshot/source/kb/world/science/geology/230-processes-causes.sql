-- Геология: связи и причинные цепочки геологических процессов.
-- Источник: учебные материалы по общей геологии и Большая российская энциклопедия.

DELETE FROM rita_relation WHERE source = 'world:geology/230';
DELETE FROM rita_essence WHERE source = 'world:geology/230';
DELETE FROM rita_domain_member WHERE source = 'world:geology/230';
DELETE FROM rita_event WHERE source = 'world:geology/230';
DELETE FROM rita_causal WHERE source = 'world:geology/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:subduction_zone', 'has_part', 'obj:tectonic_plate', 2, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:subduction_zone', 'part_of', 'obj:lithosphere', NULL, 2, 'kb', 'world:geology/230', 'kb'),
  ('obj:tectonic_plate', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:magma_chamber', 'has_part', 'obj:magma', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:magma_chamber', 'part_of', 'obj:volcano', NULL, 2, 'kb', 'world:geology/230', 'kb'),
  ('obj:volcano', 'has_part', 'obj:lava', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:magma', 'part_of', 'obj:earth_mantle', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:lava', 'is_a', 'obj:magma', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:magma', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:lava', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:geology/230', 'kb'),
  ('obj:igneous_rock', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:sedimentary_rock', 'has_part', 'obj:fossil', 2, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:metamorphic_rock', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:weathering', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:rock_cycle', 'has_part', 'obj:metamorphism', NULL, 2, 'kb', 'world:geology/230', 'kb'),
  ('obj:landslide', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:geology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:seismometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:geological_petrology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:volcanic_ash', 'part_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:delta_landform', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/230', 'kb'),
  ('obj:alluvial_plain', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:subduction_zone', 2, 'fact', 'fact', '', 'Зона субдукции погружает одну тектоническую плиту под другую.', 'world:geology/230'),
  ('obj:magma_chamber', 3, 'fact', 'fact', '', 'Магматический очаг накапливает магму перед её подъёмом к поверхности.', 'world:geology/230'),
  ('obj:igneous_rock', 3, 'fact', 'fact', '', 'Магматическая порода образуется при застывании магмы или лавы.', 'world:geology/230'),
  ('obj:sedimentary_rock', 3, 'fact', 'fact', '', 'Осадочная порода образуется при накоплении и уплотнении осадка.', 'world:geology/230'),
  ('obj:metamorphic_rock', 3, 'fact', 'fact', '', 'Метаморфическая порода изменяется под действием температуры и давления в твёрдом состоянии.', 'world:geology/230'),
  ('obj:landslide', 3, 'fact', 'fact', '', 'Оползень может начаться после насыщения склона водой или землетрясения.', 'world:geology/230'),
  ('obj:rock_cycle', 4, 'fact', 'fact', '', 'В круговороте горных пород одна порода может превращаться в другую.', 'world:geology/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:subduction_zone', 'world:geology/230'),
  ('dom:science.geology', 'obj:tectonic_plate', 'world:geology/230'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/230'),
  ('dom:science.geology', 'obj:magma_chamber', 'world:geology/230'),
  ('dom:science.geology', 'obj:magma', 'world:geology/230'),
  ('dom:science.geology', 'obj:lava', 'world:geology/230'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/230'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/230'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/230'),
  ('dom:science.geology', 'obj:metamorphic_rock', 'world:geology/230'),
  ('dom:science.geology', 'obj:rock_cycle', 'world:geology/230'),
  ('dom:science.geology', 'obj:landslide', 'world:geology/230');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology230_plate_subducts', 'obj:tectonic_plate', 'sg', 'погружаться/погрузиться', 'плита:acc_sg', 0, NULL, 'world:geology/230'),
  ('ev:geology230_slab_heats', 'obj:tectonic_plate', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_magma_forms', 'obj:magma', 'sg', 'образоваться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_magma_rises', 'obj:magma', 'sg', 'подниматься/подняться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_volcano_erupts', 'obj:volcano', 'sg', 'извергаться/извергнуться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_lava_cools', 'obj:lava', 'sg', 'застывать/застыть', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_igneous_forms', 'obj:igneous_rock', 'sg', 'образоваться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_rock_weathers', 'obj:rock', 'sg', 'выветриваться/выветриться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_sediment_deposits', 'obj:sediment', 'sg', 'откладываться/отложиться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_sediment_compacts', 'obj:sediment', 'sg', 'уплотняться/уплотниться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_sedimentary_forms', 'obj:sedimentary_rock', 'sg', 'образоваться', '', 0, NULL, 'world:geology/230'),
  ('ev:geology230_rock_metamorphoses', 'obj:rock', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:geology/230');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology230_plate_subducts', 'ev:geology230_slab_heats', 1, 'world:geology/230'),
  ('ev:geology230_slab_heats', 'ev:geology230_magma_forms', 1, 'world:geology/230'),
  ('ev:geology230_magma_forms', 'ev:geology230_magma_rises', 1, 'world:geology/230'),
  ('ev:geology230_magma_rises', 'ev:geology230_volcano_erupts', 1, 'world:geology/230'),
  ('ev:geology230_volcano_erupts', 'ev:geology230_lava_cools', 1, 'world:geology/230'),
  ('ev:geology230_lava_cools', 'ev:geology230_igneous_forms', 1, 'world:geology/230'),
  ('ev:geology230_rock_weathers', 'ev:geology230_sediment_deposits', 1, 'world:geology/230'),
  ('ev:geology230_sediment_deposits', 'ev:geology230_sediment_compacts', 1, 'world:geology/230'),
  ('ev:geology230_sediment_compacts', 'ev:geology230_sedimentary_forms', 1, 'world:geology/230'),
  ('ev:geology230_plate_subducts', 'ev:geology230_rock_metamorphoses', 2, 'world:geology/230'),
  ('ev:geology230_slab_heats', 'ev:geology230_rock_metamorphoses', 2, 'world:geology/230'),
  ('ev:geology230_rock_metamorphoses', 'ev:geology230_igneous_forms', 2, 'world:geology/230');
