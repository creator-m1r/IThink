-- Строительство и архитектура, задача 3 раунда 21: связи элементов и причины строительных процессов.
-- Метка строк — source = 'world:construction/360'. Понятия уже созданы в предыдущих задачах.
-- Сведения: Большая российская энциклопедия, статьи «Строительство», «Фундамент», «Каркас здания»,
-- «Кровля», «Теплоизоляция»; СП 22.13330.2016, СП 63.13330.2018 и СП 70.13330.2012.

DELETE FROM rita_relation WHERE source = 'world:construction/360';
DELETE FROM rita_event WHERE source = 'world:construction/360';
DELETE FROM rita_causal WHERE source = 'world:construction/360';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_load_bearing_wall', 'has_part', 'obj:window_opening', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_load_bearing_wall', 'has_part', 'obj:door_opening', NULL, 2, 'kb', 'world:construction/360', 'kb'),
  ('obj:window_opening', 'has_part', 'obj:lintel', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:door_opening', 'has_part', 'obj:lintel', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_roof_structure', 'has_part', 'obj:building_truss', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_roof_structure', 'has_part', 'obj:rafter', NULL, 2, 'kb', 'world:construction/360', 'kb'),
  ('obj:roofing', 'part_of', 'obj:construction_roof_structure', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:roofing', 'has_part', 'obj:construction_roof_ridge', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_site', 'has_part', 'obj:construction_excavation', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_site', 'has_part', 'obj:construction_trench', NULL, 2, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_site', 'has_part', 'obj:construction_fence', NULL, 3, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_site', 'has_part', 'obj:drainage_system', NULL, 4, 'kb', 'world:construction/360', 'kb'),
  ('obj:strip_foundation', 'made_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:slab_foundation', 'made_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:reinforced_concrete', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:reinforced_concrete', 'made_of', 'obj:rebar', NULL, 2, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_insulation_layer', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:waterproof_membrane', 'part_of', 'obj:strip_foundation', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:drainage_system', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_site_plan', 'used_for', 'act:design', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_concrete_mixer', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_vibrator', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:building_beam', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/360', 'kb'),
  ('obj:construction_load_bearing_wall', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/360', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con360_site_prepared', 'obj:construction_site', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_excavation_prepared', 'obj:construction_excavation', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_soil_compaction_done', 'obj:soil_compaction', 'sg', 'происходить/произойти', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_foundation_laid', 'obj:foundation', 'sg', 'закладываться/заложиться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_formwork_installed', 'obj:formwork', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_concrete_poured', 'word:кто-то', 'sg', 'заливать/залить', 'бетон:acc_sg', 0, NULL, 'world:construction/360'),
  ('ev:con360_concrete_hardens', 'obj:concrete', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:construction/360'),
  ('ev:con360_floor_slab_installed', 'obj:construction_floor_slab', 'sg', 'монтироваться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_roof_structure_assembled', 'obj:construction_roof_structure', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_roofing_installed', 'obj:roofing', 'sg', 'монтироваться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_insulation_installed', 'obj:construction_insulation_layer', 'sg', 'укладываться/уложиться', '', 0, NULL, 'world:construction/360'),
  ('ev:con360_building_completed', 'obj:building', 'sg', 'завершаться/завершиться', '', 0, NULL, 'world:construction/360');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con360_site_prepared', 'ev:con360_excavation_prepared', 1, 'world:construction/360'),
  ('ev:con360_excavation_prepared', 'ev:con360_soil_compaction_done', 2, 'world:construction/360'),
  ('ev:con360_soil_compaction_done', 'ev:con360_foundation_laid', 3, 'world:construction/360'),
  ('ev:con360_foundation_laid', 'ev:con360_formwork_installed', 4, 'world:construction/360'),
  ('ev:con360_formwork_installed', 'ev:con360_concrete_poured', 5, 'world:construction/360'),
  ('ev:con360_concrete_poured', 'ev:con360_concrete_hardens', 6, 'world:construction/360'),
  ('ev:con360_concrete_hardens', 'ev:con360_floor_slab_installed', 7, 'world:construction/360'),
  ('ev:con360_floor_slab_installed', 'ev:con360_roof_structure_assembled', 8, 'world:construction/360'),
  ('ev:con360_roof_structure_assembled', 'ev:con360_roofing_installed', 9, 'world:construction/360'),
  ('ev:con360_roofing_installed', 'ev:con360_insulation_installed', 10, 'world:construction/360'),
  ('ev:con360_insulation_installed', 'ev:con360_building_completed', 11, 'world:construction/360');
