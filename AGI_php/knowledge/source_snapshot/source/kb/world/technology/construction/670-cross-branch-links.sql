-- Строительство, задача 670: перекрёстные связи с веществами, материалами и объектами других областей.
-- Источники: Большая российская энциклопедия, статьи «Строительство», «Железобетон», «Фундамент»;
-- СП 22.13330.2016 и СП 63.13330.2018.

DELETE FROM rita_relation WHERE source = 'world:construction/670';
DELETE FROM rita_domain_member WHERE source = 'world:construction/670';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_anchor_bolt', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_rebar', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_rebar_cage', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_mortar', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_400_brick', 'made_of', 'obj:clay', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_400_glass_unit', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_shoring', 'made_of', 'obj:steel', NULL, 3, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_geotextile', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_400_construction_lift', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_400_total_station', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_concrete_grade', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_dead_load', 'has_quality', 'obj:force', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_live_load', 'has_quality', 'obj:force', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:roofing', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:building_beam', 'part_of', 'obj:frame', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:frame', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_rebar', 'part_of', 'obj:reinforced_concrete', NULL, 2, 'kb', 'world:construction/670', 'kb'),
  ('obj:construction_insulation_layer', 'part_of', 'obj:wall', NULL, 1, 'kb', 'world:construction/670', 'kb'),
  ('obj:drainage_system', 'part_of', 'obj:construction_site', NULL, 1, 'kb', 'world:construction/670', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_anchor_bolt', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_rebar_cage', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_mortar', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_400_brick', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_400_glass_unit', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_shoring', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_geotextile', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_400_construction_lift', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_400_total_station', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_concrete_grade', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_dead_load', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_live_load', 'world:construction/670'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/670'),
  ('dom:technology.construction', 'obj:water', 'world:construction/670'),
  ('dom:technology.construction', 'obj:clay', 'world:construction/670'),
  ('dom:technology.construction', 'obj:glass', 'world:construction/670'),
  ('dom:technology.construction', 'obj:material', 'world:construction/670'),
  ('dom:technology.construction', 'obj:machine', 'world:construction/670'),
  ('dom:technology.construction', 'obj:tool', 'world:construction/670'),
  ('dom:technology.construction', 'obj:strength', 'world:construction/670'),
  ('dom:technology.construction', 'obj:force', 'world:construction/670'),
  ('dom:technology.construction', 'obj:building', 'world:construction/670'),
  ('dom:technology.construction', 'obj:frame', 'world:construction/670'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/670'),
  ('dom:technology.construction', 'obj:wall', 'world:construction/670'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/670');
