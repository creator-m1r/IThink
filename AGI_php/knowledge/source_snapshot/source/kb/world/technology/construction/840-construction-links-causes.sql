-- Строительство, задача lw-construction-46: связи элементов и причины процессов.
-- Метка строк — source = 'world:construction/840'.
-- Источники: СП 22.13330.2016, СП 63.13330.2018, СП 70.13330.2012 и учебные материалы по строительству.

DELETE FROM rita_relation WHERE source = 'world:construction/840';
DELETE FROM rita_event WHERE source = 'world:construction/840';
DELETE FROM rita_causal WHERE source = 'world:construction/840';
DELETE FROM rita_domain_member WHERE source = 'world:construction/840';
DELETE FROM rita_essence WHERE source = 'world:construction/840';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:strip_foundation', 'is_a', 'obj:foundation', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:slab_foundation', 'is_a', 'obj:foundation', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_beam', 'part_of', 'obj:frame', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_wind_bracing', 'part_of', 'obj:frame', NULL, 3, 'kb', 'world:construction/840', 'kb'),
  ('obj:frame', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_load_bearing_wall', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_floor_slab', 'part_of', 'obj:building', NULL, 4, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_roof_structure', 'part_of', 'obj:building', NULL, 5, 'kb', 'world:construction/840', 'kb'),
  ('obj:building_truss', 'part_of', 'obj:construction_roof_structure', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:rafter', 'part_of', 'obj:construction_roof_structure', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:roofing', 'part_of', 'obj:roof', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:roof', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:waterproof_membrane', 'part_of', 'obj:construction_waterproofing', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_insulation', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_masonry', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_rebar', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_concrete_mixer', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_vibrator', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/840', 'kb'),
  ('obj:laser_level', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_wind_bracing', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_insulation', 'has_quality', 'obj:thermal_conductivity', NULL, 1, 'kb', 'world:construction/840', 'kb'),
  ('obj:construction_expansion_joint', 'part_of', 'obj:building', NULL, 6, 'kb', 'world:construction/840', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:foundation', 5, 'fact', 'fact', '', 'Фундамент передаёт нагрузку здания грунту.', 'world:construction/840'),
  ('obj:construction_rebar', 5, 'fact', 'fact', '', 'Арматура воспринимает растягивающие усилия в железобетоне.', 'world:construction/840'),
  ('obj:frame', 5, 'fact', 'fact', '', 'Каркас здания передаёт нагрузку на фундамент.', 'world:construction/840'),
  ('obj:construction_wind_bracing', 5, 'fact', 'fact', '', 'Связи каркаса воспринимают горизонтальные усилия.', 'world:construction/840'),
  ('obj:construction_insulation', 5, 'fact', 'fact', '', 'Теплоизоляция уменьшает передачу тепла через ограждение.', 'world:construction/840'),
  ('obj:construction_expansion_joint', 5, 'fact', 'fact', '', 'Деформационный шов разделяет части здания при изменении их размеров.', 'world:construction/840'),
  ('obj:construction_waterproofing', 5, 'fact', 'fact', '', 'Гидроизоляция ограничивает проникновение воды в конструкцию.', 'world:construction/840'),
  ('obj:construction_floor_slab', 5, 'fact', 'fact', '', 'Плита перекрытия передаёт нагрузку на несущие элементы здания.', 'world:construction/840'),
  ('obj:construction_roof_structure', 5, 'fact', 'fact', '', 'Конструкция крыши поддерживает кровлю здания.', 'world:construction/840'),
  ('obj:construction_load_bearing_wall', 5, 'fact', 'fact', '', 'Несущая стена воспринимает нагрузку от перекрытий и кровли.', 'world:construction/840');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con840_site_prepared', 'obj:construction_site', 'sg', 'подготавливаться/подготовиться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_excavation_prepared', 'obj:construction_excavation', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_soil_compacted', 'obj:soil_compaction', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_foundation_built', 'obj:foundation', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_formwork_installed', 'obj:formwork', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_concrete_poured', 'word:кто-то', 'sg', 'заливать/залить', 'бетон:acc_sg', 0, NULL, 'world:construction/840'),
  ('ev:con840_concrete_hardened', 'obj:concrete', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:construction/840'),
  ('ev:con840_frame_assembled', 'obj:frame', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_wall_built', 'obj:wall', 'sg', 'строиться/построиться', '', 0, NULL, 'world:construction/840'),
  ('ev:con840_roof_assembled', 'obj:construction_roof_structure', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/840');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con840_site_prepared', 'ev:con840_excavation_prepared', 1, 'world:construction/840'),
  ('ev:con840_excavation_prepared', 'ev:con840_soil_compacted', 2, 'world:construction/840'),
  ('ev:con840_soil_compacted', 'ev:con840_foundation_built', 3, 'world:construction/840'),
  ('ev:con840_foundation_built', 'ev:con840_formwork_installed', 4, 'world:construction/840'),
  ('ev:con840_formwork_installed', 'ev:con840_concrete_poured', 5, 'world:construction/840'),
  ('ev:con840_concrete_poured', 'ev:con840_concrete_hardened', 6, 'world:construction/840'),
  ('ev:con840_concrete_hardened', 'ev:con840_frame_assembled', 7, 'world:construction/840'),
  ('ev:con840_frame_assembled', 'ev:con840_wall_built', 8, 'world:construction/840'),
  ('ev:con840_wall_built', 'ev:con840_roof_assembled', 9, 'world:construction/840');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:foundation', 'world:construction/840'),
  ('dom:technology.construction', 'obj:strip_foundation', 'world:construction/840'),
  ('dom:technology.construction', 'obj:slab_foundation', 'world:construction/840'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/840'),
  ('dom:technology.construction', 'obj:frame', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_beam', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_wind_bracing', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_load_bearing_wall', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_floor_slab', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_roof_structure', 'world:construction/840'),
  ('dom:technology.construction', 'obj:building_truss', 'world:construction/840'),
  ('dom:technology.construction', 'obj:rafter', 'world:construction/840'),
  ('dom:technology.construction', 'obj:roofing', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_waterproofing', 'world:construction/840'),
  ('dom:technology.construction', 'obj:waterproof_membrane', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_insulation', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_masonry', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_expansion_joint', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/840'),
  ('dom:technology.construction', 'obj:construction_excavation', 'world:construction/840'),
  ('dom:technology.construction', 'obj:soil_compaction', 'world:construction/840'),
  ('dom:technology.construction', 'obj:formwork', 'world:construction/840'),
  ('dom:technology.construction', 'obj:concrete', 'world:construction/840'),
  ('dom:technology.construction', 'obj:wall', 'world:construction/840');
