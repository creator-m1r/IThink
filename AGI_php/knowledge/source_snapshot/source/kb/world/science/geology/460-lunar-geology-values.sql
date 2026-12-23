-- Геология: дополнительные значения и связи для ранее введённых геологических понятий.
-- Источник: USGS и учебные материалы по геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/460';
DELETE FROM rita_essence WHERE source = 'world:geology/460';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rhyolite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:andesite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:pillow_lava', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:pillow_lava', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:tephra', 'has_part', 'obj:rock', 1, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:tephra', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:fjord', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:fjord', 'has_part', 'obj:shore', 2, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:butte', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:butte', 'has_quality', 'obj:height', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:mesa', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:mesa', 'has_part', 'obj:rock', 1, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:kame', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:kame', 'made_of', 'obj:sediment', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:monzonite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:monzonite', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:diabase', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:diabase', 'has_part', 'obj:feldspar', 1, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:amphibolite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:amphibolite', 'made_of', 'obj:feldspar', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:chert', 'made_of', 'obj:quartz', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:oil_shale', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:oil_shale', 'has_part', 'obj:sediment', 1, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:glacial_till', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:glacial_till', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:drainage_basin', 'has_part', 'obj:river', 1, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:drainage_basin', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:shear_zone', 'has_part', 'obj:rock', 1, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:shear_zone', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:georadar', 'can', 'act:measure', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:georadar', 'has_part', 'obj:antenna', 1, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:landform', 'disjoint', 'obj:device', NULL, 1, 'kb', 'world:geology/460', 'kb'),
  ('obj:igneous_rock', 'disjoint', 'obj:device', NULL, 2, 'kb', 'world:geology/460', 'kb'),
  ('obj:sediment', 'disjoint', 'obj:device', NULL, 3, 'kb', 'world:geology/460', 'kb');
