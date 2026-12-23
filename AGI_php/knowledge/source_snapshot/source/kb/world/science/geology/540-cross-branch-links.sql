-- Геология: перекрёстные связи пород, форм рельефа и геофона с общей картиной мира.
-- Источники: USGS, Encyclopaedia Britannica и справочные материалы по геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/540';
DELETE FROM rita_domain_member WHERE source = 'world:geology/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oolite', 'made_of', 'obj:water', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:siltstone', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:ironstone', 'made_of', 'obj:iron', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:hornfels', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:eclogite', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:granulite', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:soapstone', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:moulin', 'has_part', 'obj:ice', 1, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:moulin', 'has_part', 'obj:water', 1, 2, 'kb', 'world:geology/540', 'kb'),
  ('obj:nunatak', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:roche_moutonnee', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:pediment', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:playa', 'has_part', 'obj:salt', 1, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:playa', 'has_part', 'obj:water', 1, 2, 'kb', 'world:geology/540', 'kb'),
  ('obj:inselberg', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:badland', 'made_of', 'obj:soil', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:peneplain', 'part_of', 'obj:earth', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:guyot', 'part_of', 'obj:ocean', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:geophone', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/540', 'kb'),
  ('obj:geophone', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/540', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:water', 'world:geology/540'),
  ('dom:science.geology', 'obj:rock', 'world:geology/540'),
  ('dom:science.geology', 'obj:iron', 'world:geology/540'),
  ('dom:science.geology', 'obj:pressure', 'world:geology/540'),
  ('dom:science.geology', 'obj:temperature', 'world:geology/540'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/540'),
  ('dom:science.geology', 'obj:ice', 'world:geology/540'),
  ('dom:science.geology', 'obj:salt', 'world:geology/540'),
  ('dom:science.geology', 'obj:soil', 'world:geology/540'),
  ('dom:science.geology', 'obj:earth', 'world:geology/540'),
  ('dom:science.geology', 'obj:ocean', 'world:geology/540'),
  ('dom:science.geology', 'act:measure', 'world:geology/540'),
  ('dom:science.geology', 'act:learn', 'world:geology/540');
