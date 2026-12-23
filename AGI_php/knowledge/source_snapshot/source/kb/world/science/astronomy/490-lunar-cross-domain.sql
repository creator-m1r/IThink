-- Астрономия: перекрёстные связи лунных объектов с общей картиной мира. Метка world:astronomy/490.
-- Сведения: NASA Solar System Exploration, статьи «The Moon» и «Moon Facts».

DELETE FROM rita_relation WHERE source = 'world:astronomy/490';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:moon', 'is_a', 'obj:body', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_crust', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_mantle', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_core', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_inner_core', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_outer_core', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_anorthosite', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_regolith', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_ice', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_surface', 'is_a', 'obj:surface', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_retroreflector', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_retroreflector', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_seismic_network', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_seismic_network', 'has_part', 'obj:sensor', 1, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_lander', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_lander', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_lander', 'has_part', 'obj:sensor', 1, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_orbiter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_orbiter', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_hopper', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_hopper', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:astronomy/490', 'kb'),
  ('obj:earthshine', 'is_a', 'obj:natural_phenomenon', NULL, 2, 'kb', 'world:astronomy/490', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:body', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:rock', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:mineral', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:metal', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:substance', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:ice', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:water', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:surface', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:device', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:glass', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:sensor', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:machine', 'world:astronomy/490'),
  ('dom:science.astronomy', 'obj:natural_phenomenon', 'world:astronomy/490'),
  ('dom:science.astronomy', 'act:measure', 'world:astronomy/490');
