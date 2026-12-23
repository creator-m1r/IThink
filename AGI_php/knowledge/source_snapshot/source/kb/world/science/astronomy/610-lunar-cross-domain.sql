-- Луна: перекрёстные связи с веществами, техникой и действиями. Метка world:astronomy/610.
-- Источники: NASA Solar System Exploration; Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:astronomy/610';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:moon', 'is_a', 'obj:body', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:moon', 'part_of', 'obj:earth', NULL, 1, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:moon', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:moon', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_surface', 'is_a', 'obj:surface', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_surface', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_regolith', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_crater', 'made_of', 'obj:rock', NULL, 4, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_maria', 'made_of', 'obj:rock', NULL, 5, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_ice', 'made_of', 'obj:water', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_rover', 'is_a', 'obj:spacecraft', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_rover', 'is_a', 'obj:machine', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_rover', 'made_of', 'obj:metal', NULL, 6, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:measure', NULL, 7, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_probe', 'is_a', 'obj:spacecraft', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:observe', NULL, 8, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 9, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_lander', 'is_a', 'obj:machine', NULL, 4, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_lander', 'made_of', 'obj:metal', NULL, 7, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_orbiter', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_orbiter', 'made_of', 'obj:metal', NULL, 8, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_retroreflector', 'is_a', 'obj:device', NULL, 3, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_retroreflector', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_retroreflector', 'used_for', 'act:measure', NULL, 10, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_seismic_network', 'is_a', 'obj:device', NULL, 4, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_seismic_network', 'has_part', 'obj:sensor', 1, 2, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_seismometer', 'is_a', 'obj:device', NULL, 5, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:measure', NULL, 11, 'kb', 'world:astronomy/610', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:measure', NULL, 12, 'kb', 'world:astronomy/610', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:body', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/610'),
  ('dom:science.astronomy', 'act:observe', 'world:astronomy/610'),
  ('dom:science.astronomy', 'act:measure', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:surface', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:substance', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:rock', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:ice', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:water', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:spacecraft', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:machine', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:metal', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:device', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:glass', 'world:astronomy/610'),
  ('dom:science.astronomy', 'obj:sensor', 'world:astronomy/610');
