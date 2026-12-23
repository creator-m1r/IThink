-- Астрономия: перекрёстные связи Луны с веществами, измерениями и приборами. Метка world:astronomy/430.
-- Сведения: NASA Solar System Exploration; Большая российская энциклопедия, статьи «Луна» и «Лунная кора».

DELETE FROM rita_relation WHERE source = 'world:astronomy/430';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/430';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_crust', 'made_of', 'obj:rock', NULL, 3, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_mantle', 'made_of', 'obj:mineral', NULL, 3, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_core', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_inner_core', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_outer_core', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_basalt', 'is_a', 'obj:igneous_rock', NULL, 2, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_breccia', 'is_a', 'obj:breccia', NULL, 2, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_anorthosite', 'made_of', 'obj:mineral', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_impact_melt', 'is_a', 'obj:rock', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_regolith', 'is_a', 'obj:substance', NULL, 4, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_ice', 'made_of', 'obj:water', NULL, 5, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_surface', 'is_a', 'obj:surface', NULL, 2, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_retroreflector', 'made_of', 'obj:glass', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_seismic_network', 'has_part', 'obj:sensor', 1, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_lander', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_orbiter', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_hopper', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:moon', 'has_quality', 'obj:mass', NULL, 3, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_mascon', 'has_quality', 'obj:mass', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_scarp', 'has_quality', 'obj:height', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_laser_ranging', 'has_quality', 'obj:distance', NULL, 6, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_inner_core', 'has_quality', 'obj:temperature', NULL, 7, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_outer_core', 'has_quality', 'obj:temperature', NULL, 7, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_albedo', 'has_quality', 'obj:light', NULL, 3, 'kb', 'world:astronomy/430', 'kb'),
  ('obj:lunar_lander', 'has_part', 'obj:sensor', 1, 7, 'kb', 'world:astronomy/430', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:rock', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:mineral', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:metal', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:igneous_rock', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:breccia', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:substance', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:water', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:surface', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:glass', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:sensor', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:mass', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:height', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:distance', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:temperature', 'world:astronomy/430'),
  ('dom:science.astronomy', 'obj:light', 'world:astronomy/430');
