-- Строительство, задача lw-construction-11: перекрёстные связи с картиной мира.
-- Источники: СП 20.13330.2016, СП 63.13330.2018 и учебные материалы по строительству.

DELETE FROM rita_relation WHERE source = 'world:construction/490';
DELETE FROM rita_essence WHERE source = 'world:construction/490';
DELETE FROM rita_domain_member WHERE source = 'world:construction/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_anchor_bolt', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_rebar_cage', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_mortar', 'made_of', 'obj:water', NULL, 3, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_brick', 'made_of', 'obj:clay', NULL, 4, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_glass_unit', 'made_of', 'obj:glass', NULL, 5, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_shoring', 'made_of', 'obj:steel', NULL, 6, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_geotextile', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_construction_lift', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_total_station', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_concrete_grade', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_dead_load', 'has_quality', 'obj:force', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_live_load', 'has_quality', 'obj:force', NULL, 3, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_cold_joint', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_arch', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_column', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_foundation_beam', 'part_of', 'obj:building', NULL, 4, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_drainage_layer', 'part_of', 'obj:building', NULL, 5, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_quality_control', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_masonry', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/490', 'kb'),
  ('obj:construction_400_concreting', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/490', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_anchor_bolt', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_rebar_cage', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_mortar', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_400_brick', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_400_glass_unit', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_shoring', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_geotextile', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_400_construction_lift', 'world:construction/490'),
  ('dom:technology.construction', 'obj:construction_400_total_station', 'world:construction/490'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/490'),
  ('dom:technology.construction', 'obj:water', 'world:construction/490'),
  ('dom:technology.construction', 'obj:clay', 'world:construction/490'),
  ('dom:technology.construction', 'obj:glass', 'world:construction/490'),
  ('dom:technology.construction', 'obj:material', 'world:construction/490'),
  ('dom:technology.construction', 'obj:machine', 'world:construction/490'),
  ('dom:technology.construction', 'obj:tool', 'world:construction/490'),
  ('dom:technology.construction', 'obj:strength', 'world:construction/490'),
  ('dom:technology.construction', 'obj:force', 'world:construction/490'),
  ('dom:technology.construction', 'obj:building', 'world:construction/490'),
  ('dom:technology.construction', 'act:measure', 'world:construction/490'),
  ('dom:technology.construction', 'act:build_houses', 'world:construction/490');
