-- Языкознание, задача 370: перекрёстные связи с культурой, человеком, звуком и действиями.
-- Сведения: Большая российская энциклопедия, статьи «Язык», «Речь», «Письмо» и «Языкознание».
DELETE FROM rita_relation WHERE source = 'world:linguistics/370';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/370';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:speech', 'part_of', 'obj:culture', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:speech', 'has_part', 'obj:sound', NULL, 3, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language', 'used_for', 'act:write', NULL, 3, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:speech', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:writing', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:writing', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:comparative_method_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:phonological_rule', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_model', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_model', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:language_model', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/370', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/370', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:writing', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:phonological_rule', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:natural_language_processing', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:language_model', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:linguistic_norm', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:culture', 'world:linguistics/370'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/370'),
  ('dom:science.linguistics', 'act:talk', 'world:linguistics/370'),
  ('dom:science.linguistics', 'act:read', 'world:linguistics/370'),
  ('dom:science.linguistics', 'act:write', 'world:linguistics/370'),
  ('dom:science.linguistics', 'act:learn', 'world:linguistics/370');
