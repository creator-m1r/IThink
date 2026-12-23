-- Строительство, задача lw-construction-47: перекрёстные связи с картиной мира.
-- Метка строк — source = 'world:construction/850'.
-- Источники: СП 63.13330.2018, СП 22.13330.2016 и общие сведения о строительных материалах.

DELETE FROM rita_relation WHERE source = 'world:construction/850';
DELETE FROM rita_essence WHERE source = 'world:construction/850';
DELETE FROM rita_domain_member WHERE source = 'world:construction/850';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_rebar', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_beam', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_column', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:formwork', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:rafter', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_sand_cushion', 'made_of', 'obj:sand', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_shotcrete', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_sheet_pile', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_crane', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_concrete_mixer', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_crane', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_vibrator', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:construction/850', 'kb'),
  ('obj:building', 'has_part', 'obj:window', NULL, 7, 'kb', 'world:construction/850', 'kb'),
  ('obj:building', 'has_part', 'obj:door', NULL, 8, 'kb', 'world:construction/850', 'kb'),
  ('obj:building', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_site', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_diaphragm_wall', 'has_quality', 'obj:stability', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_wind_bracing', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_insulation', 'has_quality', 'obj:thermal_conductivity', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_rebar', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_survey_benchmark', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_concrete_mixer', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_vibrator', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/850', 'kb'),
  ('obj:construction_waterproofing', 'part_of', 'obj:building', NULL, 9, 'kb', 'world:construction/850', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_rebar', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_beam', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_column', 'world:construction/850'),
  ('dom:technology.construction', 'obj:formwork', 'world:construction/850'),
  ('dom:technology.construction', 'obj:rafter', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_sand_cushion', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_shotcrete', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_sheet_pile', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_crane', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_concrete_mixer', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_vibrator', 'world:construction/850'),
  ('dom:technology.construction', 'obj:building', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_diaphragm_wall', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_wind_bracing', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_insulation', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_survey_benchmark', 'world:construction/850'),
  ('dom:technology.construction', 'obj:construction_waterproofing', 'world:construction/850'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/850'),
  ('dom:technology.construction', 'obj:wood', 'world:construction/850'),
  ('dom:technology.construction', 'obj:sand', 'world:construction/850'),
  ('dom:technology.construction', 'obj:concrete', 'world:construction/850'),
  ('dom:technology.construction', 'obj:machine', 'world:construction/850'),
  ('dom:technology.construction', 'obj:tool', 'world:construction/850'),
  ('dom:technology.construction', 'obj:window', 'world:construction/850'),
  ('dom:technology.construction', 'obj:door', 'world:construction/850'),
  ('dom:technology.construction', 'obj:city', 'world:construction/850'),
  ('dom:technology.construction', 'obj:stability', 'world:construction/850'),
  ('dom:technology.construction', 'obj:strength', 'world:construction/850'),
  ('dom:technology.construction', 'obj:thermal_conductivity', 'world:construction/850');
