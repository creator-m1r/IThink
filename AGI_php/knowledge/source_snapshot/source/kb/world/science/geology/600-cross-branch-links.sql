-- Геология Луны: перекрёстные связи с веществами, физическими величинами и электроникой.
-- Источники: NASA, USGS Astrogeology, Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:geology/600';
DELETE FROM rita_domain_member WHERE source = 'world:geology/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 2, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_ice', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:regolith', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:regolith', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_crust', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_mantle', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_core', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_lander', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_lander', 'has_part', 'obj:sensor', 1, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_albedo', 'has_quality', 'obj:light', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:mascon', 'has_quality', 'obj:gravity', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:impact_melt', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:eclogite', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_sample', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:anorthosite', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:geology/600', 'kb'),
  ('obj:meteorite', 'is_a', 'obj:celestial_body', NULL, 2, 'kb', 'world:geology/600', 'kb'),
  ('obj:moon', 'is_a', 'obj:satellite', NULL, 2, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_surface', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_highland', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:crater', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_rille', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_lava_tube', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:lunar_mountain', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/600', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:ice', 'world:geology/600'),
  ('dom:science.geology', 'obj:water', 'world:geology/600'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/600'),
  ('dom:science.geology', 'obj:material', 'world:geology/600'),
  ('dom:science.geology', 'obj:rock', 'world:geology/600'),
  ('dom:science.geology', 'obj:metal', 'world:geology/600'),
  ('dom:science.geology', 'obj:sensor', 'world:geology/600'),
  ('dom:science.geology', 'obj:light', 'world:geology/600'),
  ('dom:science.geology', 'obj:gravity', 'world:geology/600'),
  ('dom:science.geology', 'obj:temperature', 'world:geology/600'),
  ('dom:science.geology', 'obj:pressure', 'world:geology/600'),
  ('dom:science.geology', 'obj:celestial_body', 'world:geology/600'),
  ('dom:science.geology', 'obj:satellite', 'world:geology/600'),
  ('dom:science.geology', 'obj:moon', 'world:geology/600');
