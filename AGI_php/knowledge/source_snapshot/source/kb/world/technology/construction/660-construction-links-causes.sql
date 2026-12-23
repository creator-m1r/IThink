-- Строительство, задача 660: связи конструкций и причины процессов.
-- Источники: Большая российская энциклопедия, статьи «Строительство», «Железобетон», «Фундамент»;
-- СП 22.13330.2016 и СП 63.13330.2018.

DELETE FROM rita_relation WHERE source = 'world:construction/660';
DELETE FROM rita_event WHERE source = 'world:construction/660';
DELETE FROM rita_causal WHERE source = 'world:construction/660';
DELETE FROM rita_domain_member WHERE source = 'world:construction/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:roofing', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/660', 'kb'),
  ('obj:building_beam', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 2, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_rebar_cage', 'part_of', 'obj:reinforced_concrete', NULL, 2, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_insulation_layer', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_fire_partition', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_seismic_joint', 'part_of', 'obj:building', NULL, 4, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_floor_slab', 'part_of', 'obj:building', NULL, 5, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_stair_flight', 'part_of', 'obj:stairwell', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:drainage_system', 'part_of', 'obj:construction_site', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_cold_joint', 'part_of', 'obj:reinforced_concrete', NULL, 3, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_shoring', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_concrete_mixer', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_vibrator', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_concrete_curing', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_surveying', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_site_plan', 'used_for', 'act:design', NULL, 1, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_pile_driver', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_anchor_bolt', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_geotextile', 'used_for', 'act:build_houses', NULL, 7, 'kb', 'world:construction/660', 'kb'),
  ('obj:construction_mortar', 'used_for', 'act:build_houses', NULL, 8, 'kb', 'world:construction/660', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con660_design_approved', 'obj:architectural_design', 'sg', 'утверждаться/утвердиться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_site_prepared', 'obj:construction_site', 'sg', 'подготавливаться/подготовиться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_soil_compacted', 'obj:soil_compaction', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_foundation_built', 'obj:foundation', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_rebar_installed', 'obj:construction_rebar_cage', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_concrete_cured', 'obj:construction_concrete_curing', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_concrete_hardened', 'obj:reinforced_concrete', 'sg', 'твердеть/затвердеть', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_frame_assembled', 'obj:frame', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_wall_built', 'obj:wall', 'sg', 'строиться/построиться', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_roof_protected', 'obj:roofing', 'sg', 'защищаться/защититься', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_drainage_operates', 'obj:drainage_system', 'sg', 'отводить/отвести', '', 0, NULL, 'world:construction/660'),
  ('ev:con660_settlement_occurs', 'obj:construction_settlement', 'sg', 'происходить/произойти', '', 0, NULL, 'world:construction/660');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con660_design_approved', 'ev:con660_site_prepared', 1, 'world:construction/660'),
  ('ev:con660_site_prepared', 'ev:con660_soil_compacted', 2, 'world:construction/660'),
  ('ev:con660_soil_compacted', 'ev:con660_foundation_built', 3, 'world:construction/660'),
  ('ev:con660_foundation_built', 'ev:con660_rebar_installed', 4, 'world:construction/660'),
  ('ev:con660_rebar_installed', 'ev:con660_concrete_cured', 5, 'world:construction/660'),
  ('ev:con660_concrete_cured', 'ev:con660_concrete_hardened', 6, 'world:construction/660'),
  ('ev:con660_concrete_hardened', 'ev:con660_frame_assembled', 7, 'world:construction/660'),
  ('ev:con660_frame_assembled', 'ev:con660_wall_built', 8, 'world:construction/660'),
  ('ev:con660_wall_built', 'ev:con660_roof_protected', 9, 'world:construction/660'),
  ('ev:con660_site_prepared', 'ev:con660_drainage_operates', 10, 'world:construction/660'),
  ('ev:con660_drainage_operates', 'ev:con660_settlement_occurs', 11, 'world:construction/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:foundation', 'world:construction/660'),
  ('dom:technology.construction', 'obj:building', 'world:construction/660'),
  ('dom:technology.construction', 'obj:roofing', 'world:construction/660'),
  ('dom:technology.construction', 'obj:building_beam', 'world:construction/660'),
  ('dom:technology.construction', 'obj:frame', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/660'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_rebar_cage', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_insulation_layer', 'world:construction/660'),
  ('dom:technology.construction', 'obj:wall', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_fire_partition', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_seismic_joint', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_floor_slab', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_stair_flight', 'world:construction/660'),
  ('dom:technology.construction', 'obj:stairwell', 'world:construction/660'),
  ('dom:technology.construction', 'obj:drainage_system', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_cold_joint', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_shoring', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_concrete_mixer', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_vibrator', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_concrete_curing', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_surveying', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_site_plan', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_pile_driver', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_anchor_bolt', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_geotextile', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_mortar', 'world:construction/660'),
  ('dom:technology.construction', 'obj:architectural_design', 'world:construction/660'),
  ('dom:technology.construction', 'obj:soil_compaction', 'world:construction/660'),
  ('dom:technology.construction', 'obj:construction_settlement', 'world:construction/660');
