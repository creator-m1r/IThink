-- Геология: связи лунных объектов с геологическими понятиями.
-- Источник: NASA Solar System Exploration и учебные материалы по геологии Луны.

DELETE FROM rita_relation WHERE source = 'world:geology/240';
DELETE FROM rita_domain_member WHERE source = 'world:geology/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_surface', 'part_of', 'obj:moon', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:regolith', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:impact_basin', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_rille', NULL, 3, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_highland', NULL, 4, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_lava_tube', NULL, 5, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_mountain', NULL, 6, 'kb', 'world:geology/240', 'kb'),
  ('obj:impact_basin', 'is_a', 'obj:crater', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:impact_basin', 'is_a', 'obj:landform', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_rille', 'is_a', 'obj:landform', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_highland', 'is_a', 'obj:landform', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_mountain', 'is_a', 'obj:mountain', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_lava_tube', 'made_of', 'obj:basalt', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_sample', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_sample', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/240', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:meteorite', 'made_of', 'obj:rock', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:meteorite', 'is_a', 'obj:celestial_body', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:crater', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:regolith', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:geology/240', 'kb'),
  ('obj:basalt', 'is_a', 'obj:igneous_rock', NULL, 2, 'kb', 'world:geology/240', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:lunar_surface', 'world:geology/240'),
  ('dom:science.geology', 'obj:moon', 'world:geology/240'),
  ('dom:science.geology', 'obj:regolith', 'world:geology/240'),
  ('dom:science.geology', 'obj:impact_basin', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_rille', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_highland', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_lava_tube', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_mountain', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_ice', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_sample', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_seismometer', 'world:geology/240'),
  ('dom:science.geology', 'obj:lunar_probe', 'world:geology/240'),
  ('dom:science.geology', 'obj:meteorite', 'world:geology/240'),
  ('dom:science.geology', 'obj:crater', 'world:geology/240'),
  ('dom:science.geology', 'obj:landform', 'world:geology/240'),
  ('dom:science.geology', 'obj:mountain', 'world:geology/240'),
  ('dom:science.geology', 'obj:basalt', 'world:geology/240'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/240'),
  ('dom:science.geology', 'obj:rock', 'world:geology/240'),
  ('dom:science.geology', 'obj:ice', 'world:geology/240'),
  ('dom:science.geology', 'obj:celestial_body', 'world:geology/240');
