-- Строительство, задача lw-construction-40: связи элементов и причины строительных процессов.
-- Источники: Большая российская энциклопедия, статьи «Строительство», «Фундамент», «Каркас здания», «Кровля»;
-- СП 22.13330.2016, СП 63.13330.2018 и СП 70.13330.2012.

DELETE FROM rita_relation WHERE source = 'world:construction/780';
DELETE FROM rita_event WHERE source = 'world:construction/780';
DELETE FROM rita_causal WHERE source = 'world:construction/780';
DELETE FROM rita_domain_member WHERE source = 'world:construction/780';
DELETE FROM rita_essence WHERE source = 'world:construction/780';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:foundation', 'part_of', 'obj:building', NULL, 10, 'kb', 'world:construction/780', 'kb'),
  ('obj:strip_foundation', 'part_of', 'obj:foundation', NULL, 4, 'kb', 'world:construction/780', 'kb'),
  ('obj:slab_foundation', 'part_of', 'obj:foundation', NULL, 5, 'kb', 'world:construction/780', 'kb'),
  ('obj:strip_foundation', 'made_of', 'obj:reinforced_concrete', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:slab_foundation', 'made_of', 'obj:reinforced_concrete', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 4, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_beam', 'part_of', 'obj:frame', NULL, 5, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_wind_bracing', 'part_of', 'obj:frame', NULL, 6, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_roof_structure', 'has_part', 'obj:building_truss', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_roof_structure', 'has_part', 'obj:rafter', NULL, 4, 'kb', 'world:construction/780', 'kb'),
  ('obj:roofing', 'part_of', 'obj:construction_roof_structure', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:building_truss', 'part_of', 'obj:roof', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_masonry', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_insulation', 'part_of', 'obj:wall', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_load_bearing_wall', 'has_part', 'obj:lintel', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_floor_slab', 'part_of', 'obj:building', NULL, 6, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_stair_flight', 'part_of', 'obj:stairwell', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_fire_door', 'part_of', 'obj:building', NULL, 7, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_fire_partition', 'part_of', 'obj:building', NULL, 8, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_expansion_joint', 'part_of', 'obj:building', NULL, 9, 'kb', 'world:construction/780', 'kb'),
  ('obj:waterproof_membrane', 'part_of', 'obj:construction_waterproofing', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:roof', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 3, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_concrete_mixer', 'used_for', 'act:build_houses', NULL, 9, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_vibrator', 'used_for', 'act:build_houses', NULL, 10, 'kb', 'world:construction/780', 'kb'),
  ('obj:laser_level', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_load_bearing_wall', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/780', 'kb'),
  ('obj:construction_insulation', 'has_quality', 'obj:thermal_conductivity', NULL, 2, 'kb', 'world:construction/780', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:foundation', 4, 'fact', 'fact', '', 'Фундамент передаёт нагрузку здания грунту.', 'world:construction/780'),
  ('obj:frame', 4, 'fact', 'fact', '', 'Каркас здания передаёт нагрузку на фундамент.', 'world:construction/780'),
  ('obj:construction_wind_bracing', 4, 'fact', 'fact', '', 'Связи каркаса воспринимают горизонтальные усилия.', 'world:construction/780'),
  ('obj:construction_insulation', 4, 'fact', 'fact', '', 'Теплоизоляция уменьшает передачу тепла через ограждение.', 'world:construction/780'),
  ('obj:construction_expansion_joint', 4, 'fact', 'fact', '', 'Деформационный шов разделяет части здания при изменении их размеров.', 'world:construction/780'),
  ('obj:construction_waterproofing', 4, 'fact', 'fact', '', 'Гидроизоляция ограничивает проникновение воды в конструкцию.', 'world:construction/780'),
  ('obj:construction_floor_slab', 4, 'fact', 'fact', '', 'Плита перекрытия передаёт нагрузку на несущие элементы здания.', 'world:construction/780'),
  ('obj:construction_rebar', 4, 'fact', 'fact', '', 'Арматура воспринимает растягивающие усилия в железобетоне.', 'world:construction/780');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con780_design_approved', 'obj:architectural_design', 'sg', 'утверждаться/утвердиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_site_prepared', 'obj:construction_site', 'sg', 'подготавливаться/подготовиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_excavation_prepared', 'obj:construction_excavation', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_soil_compacted', 'obj:soil_compaction', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_foundation_built', 'obj:foundation', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_formwork_installed', 'obj:formwork', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_concrete_poured', 'word:кто-то', 'sg', 'заливать/залить', 'бетон:acc_sg', 0, NULL, 'world:construction/780'),
  ('ev:con780_concrete_hardened', 'obj:concrete', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:construction/780'),
  ('ev:con780_frame_assembled', 'obj:frame', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_wall_built', 'obj:wall', 'sg', 'строиться/построиться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_roof_structure_assembled', 'obj:construction_roof_structure', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/780'),
  ('ev:con780_roof_waterproofed', 'obj:construction_waterproofing', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/780');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con780_design_approved', 'ev:con780_site_prepared', 1, 'world:construction/780'),
  ('ev:con780_site_prepared', 'ev:con780_excavation_prepared', 2, 'world:construction/780'),
  ('ev:con780_excavation_prepared', 'ev:con780_soil_compacted', 3, 'world:construction/780'),
  ('ev:con780_soil_compacted', 'ev:con780_foundation_built', 4, 'world:construction/780'),
  ('ev:con780_foundation_built', 'ev:con780_formwork_installed', 5, 'world:construction/780'),
  ('ev:con780_formwork_installed', 'ev:con780_concrete_poured', 6, 'world:construction/780'),
  ('ev:con780_concrete_poured', 'ev:con780_concrete_hardened', 7, 'world:construction/780'),
  ('ev:con780_concrete_hardened', 'ev:con780_frame_assembled', 8, 'world:construction/780'),
  ('ev:con780_frame_assembled', 'ev:con780_wall_built', 9, 'world:construction/780'),
  ('ev:con780_wall_built', 'ev:con780_roof_structure_assembled', 10, 'world:construction/780'),
  ('ev:con780_roof_structure_assembled', 'ev:con780_roof_waterproofed', 11, 'world:construction/780');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:architectural_design', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_excavation', 'world:construction/780'),
  ('dom:technology.construction', 'obj:soil_compaction', 'world:construction/780'),
  ('dom:technology.construction', 'obj:foundation', 'world:construction/780'),
  ('dom:technology.construction', 'obj:formwork', 'world:construction/780'),
  ('dom:technology.construction', 'obj:concrete', 'world:construction/780'),
  ('dom:technology.construction', 'obj:frame', 'world:construction/780'),
  ('dom:technology.construction', 'obj:wall', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_roof_structure', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_waterproofing', 'world:construction/780'),
  ('dom:technology.construction', 'obj:strip_foundation', 'world:construction/780'),
  ('dom:technology.construction', 'obj:slab_foundation', 'world:construction/780'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_beam', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_wind_bracing', 'world:construction/780'),
  ('dom:technology.construction', 'obj:building_truss', 'world:construction/780'),
  ('dom:technology.construction', 'obj:rafter', 'world:construction/780'),
  ('dom:technology.construction', 'obj:roofing', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_masonry', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_insulation', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_load_bearing_wall', 'world:construction/780'),
  ('dom:technology.construction', 'obj:lintel', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_floor_slab', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_stair_flight', 'world:construction/780'),
  ('dom:technology.construction', 'obj:stairwell', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_fire_door', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_fire_partition', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_expansion_joint', 'world:construction/780'),
  ('dom:technology.construction', 'obj:waterproof_membrane', 'world:construction/780'),
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/780');
