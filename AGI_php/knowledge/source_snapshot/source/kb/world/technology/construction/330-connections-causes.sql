-- Строительство и архитектура, задача 3: связи элементов и причинная цепочка возведения здания.
-- Метка строк — source = 'world:construction/330'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Строительство», «Фундамент», «Каркас здания»,
-- «Кладка», «Кровля», «Теплоизоляция»; СП 22.13330.2016, СП 63.13330.2018.

DELETE FROM rita_relation WHERE source = 'world:construction/330';
DELETE FROM rita_event WHERE source = 'world:construction/330';
DELETE FROM rita_causal WHERE source = 'world:construction/330';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:architectural_design', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:construction_work', 'has_part', 'obj:architectural_design', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:construction_site', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:construction_fence', 'part_of', 'obj:construction_site', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:drainage_system', 'part_of', 'obj:construction_site', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:strip_foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:slab_foundation', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:waterproof_membrane', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:retaining_wall', 'part_of', 'obj:construction_site', NULL, 3, 'kb', 'world:construction/330', 'kb'),
  ('obj:facade_building', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:roofing', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:parapet', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:fire_escape', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:stairwell', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:construction/330', 'kb'),
  ('obj:window_opening', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:door_opening', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:lintel', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:reinforced_concrete', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:formwork', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:building_truss', 'part_of', 'obj:roof', NULL, 1, 'kb', 'world:construction/330', 'kb'),
  ('obj:rafter', 'part_of', 'obj:roof', NULL, 2, 'kb', 'world:construction/330', 'kb'),
  ('obj:thermal_bridge', 'part_of', 'obj:building', NULL, 4, 'kb', 'world:construction/330', 'kb'),
  ('obj:soil_compaction', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/330', 'kb'),
  ('obj:laser_level', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:construction/330', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con_design_prepared_330', 'obj:architectural_design', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_site_prepared_330', 'obj:construction_site', 'sg', 'готовиться/подготовиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_foundation_laid_330', 'obj:foundation', 'sg', 'закладываться/заложиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_formwork_installed_330', 'obj:formwork', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_concrete_poured_330', 'word:кто-то', 'sg', 'заливать/залить', 'бетон:acc_sg', 0, NULL, 'world:construction/330'),
  ('ev:con_concrete_hardens_330', 'obj:concrete', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:construction/330'),
  ('ev:con_frame_assembled_330', 'obj:frame', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_masonry_built_330', 'obj:masonry', 'sg', 'укладываться/уложиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_roofing_installed_330', 'obj:roofing', 'sg', 'монтироваться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_insulation_installed_330', 'obj:insulation', 'sg', 'укладываться/уложиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_waterproofing_installed_330', 'obj:waterproofing', 'sg', 'укладываться/уложиться', '', 0, NULL, 'world:construction/330'),
  ('ev:con_building_completed_330', 'obj:building', 'sg', 'завершаться/завершиться', '', 0, NULL, 'world:construction/330');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con_design_prepared_330', 'ev:con_site_prepared_330', 1, 'world:construction/330'),
  ('ev:con_site_prepared_330', 'ev:con_foundation_laid_330', 2, 'world:construction/330'),
  ('ev:con_foundation_laid_330', 'ev:con_formwork_installed_330', 3, 'world:construction/330'),
  ('ev:con_formwork_installed_330', 'ev:con_concrete_poured_330', 4, 'world:construction/330'),
  ('ev:con_concrete_poured_330', 'ev:con_concrete_hardens_330', 5, 'world:construction/330'),
  ('ev:con_concrete_hardens_330', 'ev:con_frame_assembled_330', 6, 'world:construction/330'),
  ('ev:con_frame_assembled_330', 'ev:con_masonry_built_330', 7, 'world:construction/330'),
  ('ev:con_masonry_built_330', 'ev:con_roofing_installed_330', 8, 'world:construction/330'),
  ('ev:con_roofing_installed_330', 'ev:con_insulation_installed_330', 9, 'world:construction/330'),
  ('ev:con_insulation_installed_330', 'ev:con_waterproofing_installed_330', 10, 'world:construction/330'),
  ('ev:con_waterproofing_installed_330', 'ev:con_building_completed_330', 11, 'world:construction/330');
