-- Геология Луны: перекрёстные связи с астрономией, физикой и химией.
-- Источник: NASA, USGS Astrogeology и справочные материалы по геологии Луны.

DELETE FROM rita_relation WHERE source = 'world:geology/420';
DELETE FROM rita_domain_member WHERE source = 'world:geology/420';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_surface', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_highland', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_rille', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_lava_tube', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_mountain', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:crater', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:rayed_crater', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:crater_chain', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_swirl', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:pyroclastic_deposit', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 2, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:regolith', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_sample', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:anorthosite', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:geology/420', 'kb'),
  ('obj:mascon', 'has_quality', 'obj:gravity', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:impact_melt', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:meteorite', 'is_a', 'obj:celestial_body', NULL, 2, 'kb', 'world:geology/420', 'kb'),
  ('obj:moon', 'is_a', 'obj:satellite', NULL, 2, 'kb', 'world:geology/420', 'kb'),
  ('obj:moon', 'part_of', 'obj:space', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:lunar_sample', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/420', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:moon', 'world:geology/420'),
  ('dom:science.geology', 'obj:satellite', 'world:geology/420'),
  ('dom:science.geology', 'obj:space', 'world:geology/420'),
  ('dom:science.geology', 'obj:ice', 'world:geology/420'),
  ('dom:science.geology', 'obj:material', 'world:geology/420'),
  ('dom:science.geology', 'obj:gravity', 'world:geology/420'),
  ('dom:science.geology', 'obj:temperature', 'world:geology/420'),
  ('dom:science.geology', 'obj:celestial_body', 'world:geology/420');
