-- Строительство, задача lw-construction-35: перекрёстные связи с общей картиной мира.
-- Источник: Большая российская энциклопедия; учебные материалы по строительству.

DELETE FROM rita_relation WHERE source = 'world:construction/730';
DELETE FROM rita_domain_member WHERE source = 'world:construction/730';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_crane', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_concrete_mixer', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_vibrator', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_pile_driver', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_anchor_bolt', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_survey_benchmark', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_site', 'is_a', 'obj:place', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_geotextile', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_expansion_joint', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_fire_door', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_column', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_beam', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_masonry', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_insulation', 'part_of', 'obj:wall', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:roof', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_rebar', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_rebar_cage', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_anchor_bolt', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_wind_bracing', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_sheet_pile', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_shotcrete', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_sand_cushion', 'made_of', 'obj:sand', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_mortar', 'made_of', 'obj:water', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_geotextile', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_concrete_mixer', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_crane', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb'),
  ('obj:construction_pile_driver', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/730', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:machine', 'world:construction/730'),
  ('dom:technology.construction', 'obj:artifact', 'world:construction/730'),
  ('dom:technology.construction', 'obj:place', 'world:construction/730'),
  ('dom:technology.construction', 'obj:material', 'world:construction/730'),
  ('dom:technology.construction', 'obj:building', 'world:construction/730'),
  ('dom:technology.construction', 'obj:wall', 'world:construction/730'),
  ('dom:technology.construction', 'obj:roof', 'world:construction/730'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/730'),
  ('dom:technology.construction', 'obj:concrete', 'world:construction/730'),
  ('dom:technology.construction', 'obj:sand', 'world:construction/730'),
  ('dom:technology.construction', 'obj:water', 'world:construction/730');
