-- Геология Луны: перекрёстные связи с астрономией, материалами и приборами.
-- Источник: NASA Lunar Reconnaissance Orbiter, USGS Astrogeology и справочные материалы по геологии Луны.

DELETE FROM rita_relation WHERE source = 'world:geology/480';
DELETE FROM rita_domain_member WHERE source = 'world:geology/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_surface', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_highland', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_crust', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_mantle', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_core', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_basalt', 'is_a', 'obj:igneous_rock', NULL, 2, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_lander', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_lander', 'has_part', 'obj:sensor', 1, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_albedo', 'has_quality', 'obj:light', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:moonquake', 'is_a', 'obj:natural_phenomenon', NULL, 2, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_gravity', 'is_a', 'obj:gravity', NULL, 2, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_volcanism', 'is_a', 'obj:natural_phenomenon', NULL, 2, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_tectonics', 'is_a', 'obj:natural_phenomenon', NULL, 2, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_rille', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_lava_tube', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_mountain', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:crater', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:regolith', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:lunar_sample', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:geology/480', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/480', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:lunar_surface', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_highland', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_crust', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_mantle', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_core', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_basalt', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_lander', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_albedo', 'world:geology/480'),
  ('dom:science.geology', 'obj:moonquake', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_gravity', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_volcanism', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_tectonics', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_rille', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_lava_tube', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_mountain', 'world:geology/480'),
  ('dom:science.geology', 'obj:crater', 'world:geology/480'),
  ('dom:science.geology', 'obj:regolith', 'world:geology/480'),
  ('dom:science.geology', 'obj:lunar_sample', 'world:geology/480'),
  ('dom:science.geology', 'obj:volatile_deposit', 'world:geology/480'),
  ('dom:science.geology', 'obj:moon', 'world:geology/480'),
  ('dom:science.geology', 'obj:rock', 'world:geology/480'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/480'),
  ('dom:science.geology', 'obj:metal', 'world:geology/480'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/480'),
  ('dom:science.geology', 'obj:sensor', 'world:geology/480'),
  ('dom:science.geology', 'obj:light', 'world:geology/480'),
  ('dom:science.geology', 'obj:natural_phenomenon', 'world:geology/480'),
  ('dom:science.geology', 'obj:gravity', 'world:geology/480'),
  ('dom:science.geology', 'obj:material', 'world:geology/480');
