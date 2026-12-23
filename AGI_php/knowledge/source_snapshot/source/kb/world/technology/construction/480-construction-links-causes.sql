-- Строительство, задача 10: связи элементов и причинная цепочка работ.
-- Источники: Большая российская энциклопедия, статьи «Строительство», «Фундамент»,
-- «Железобетон», «Теплоизоляция», «Гидроизоляция»; СП 48.13330.2019.

DELETE FROM rita_relation WHERE source = 'world:construction/480';
DELETE FROM rita_event WHERE source = 'world:construction/480';
DELETE FROM rita_causal WHERE source = 'world:construction/480';
DELETE FROM rita_domain_member WHERE source = 'world:construction/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:architectural_design', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_site', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:foundation', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/480', 'kb'),
  ('obj:soil_compaction', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:reinforced_concrete', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:concrete_pump', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_beam', 'part_of', 'obj:frame', NULL, 2, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_masonry', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_insulation', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:roof', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:waterproof_membrane', 'part_of', 'obj:construction_waterproofing', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:building_truss', 'part_of', 'obj:roof', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:rafter', 'part_of', 'obj:building_truss', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:formwork', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_crane', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/480', 'kb'),
  ('obj:drainage_system', 'part_of', 'obj:construction_site', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_expansion_joint', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_wind_bracing', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/480', 'kb'),
  ('obj:construction_fire_door', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/480', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con480_design_approved', 'obj:architectural_design', 'sg', 'утверждаться/утвердиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_site_prepared', 'obj:construction_site', 'sg', 'подготавливаться/подготовиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_soil_compacted', 'obj:soil_compaction', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_foundation_built', 'obj:foundation', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_rebar_installed', 'obj:construction_rebar', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_concrete_hardens', 'obj:reinforced_concrete', 'sg', 'твердеть/затвердеть', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_frame_assembled', 'obj:frame', 'sg', 'собираться/собраться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_wall_built', 'obj:wall', 'sg', 'строиться/построиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_insulation_installed', 'obj:construction_insulation', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:construction/480'),
  ('ev:con480_roof_waterproofed', 'obj:construction_waterproofing', 'sg', 'устраиваться/устроиться', '', 0, NULL, 'world:construction/480');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con480_design_approved', 'ev:con480_site_prepared', 1, 'world:construction/480'),
  ('ev:con480_site_prepared', 'ev:con480_soil_compacted', 2, 'world:construction/480'),
  ('ev:con480_soil_compacted', 'ev:con480_foundation_built', 3, 'world:construction/480'),
  ('ev:con480_foundation_built', 'ev:con480_rebar_installed', 4, 'world:construction/480'),
  ('ev:con480_rebar_installed', 'ev:con480_concrete_hardens', 5, 'world:construction/480'),
  ('ev:con480_concrete_hardens', 'ev:con480_frame_assembled', 6, 'world:construction/480'),
  ('ev:con480_frame_assembled', 'ev:con480_wall_built', 7, 'world:construction/480'),
  ('ev:con480_wall_built', 'ev:con480_insulation_installed', 8, 'world:construction/480'),
  ('ev:con480_insulation_installed', 'ev:con480_roof_waterproofed', 9, 'world:construction/480'),
  ('ev:con480_foundation_built', 'ev:con480_frame_assembled', 10, 'world:construction/480');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:architectural_design', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/480'),
  ('dom:technology.construction', 'obj:foundation', 'world:construction/480'),
  ('dom:technology.construction', 'obj:soil_compaction', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/480'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_beam', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_masonry', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_insulation', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_waterproofing', 'world:construction/480'),
  ('dom:technology.construction', 'obj:waterproof_membrane', 'world:construction/480'),
  ('dom:technology.construction', 'obj:building_truss', 'world:construction/480'),
  ('dom:technology.construction', 'obj:rafter', 'world:construction/480'),
  ('dom:technology.construction', 'obj:formwork', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_crane', 'world:construction/480'),
  ('dom:technology.construction', 'obj:drainage_system', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_expansion_joint', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_wind_bracing', 'world:construction/480'),
  ('dom:technology.construction', 'obj:construction_fire_door', 'world:construction/480');
