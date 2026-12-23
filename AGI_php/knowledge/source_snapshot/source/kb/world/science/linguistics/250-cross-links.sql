-- Языкознание, задача 250: перекрёстные связи с существующими понятиями картины мира.
-- Метка строк — source = 'world:linguistics/250'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/250';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:culture', 'has_part', 'obj:language', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:language', 'part_of', 'obj:society', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:writing', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:culture', 'has_part', 'obj:writing', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:speech', 'is_a', 'obj:communication', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:discourse', 'is_a', 'obj:communication', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:speech_sound', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:vowel_sound', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:consonant_sound', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:vowel', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:consonant', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:text', 'is_a', 'obj:information', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:text', 'is_a', 'obj:message', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:book', 'has_part', 'obj:text', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:literary_text', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:literary_text', 'part_of', 'obj:literature', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:literature', 'has_part', 'obj:literary_text', NULL, 1, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:programming_language', 'is_a', 'obj:language', NULL, 2, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:language', 'used_for', 'act:talk', NULL, 3, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:speech', 'used_for', 'act:talk', NULL, 4, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:text', 'used_for', 'act:read', NULL, 3, 'kb', 'world:linguistics/250', 'kb'),
  ('obj:writing', 'used_for', 'act:write', NULL, 3, 'kb', 'world:linguistics/250', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:culture', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:society', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:writing', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:communication', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:discourse', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:vowel_sound', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:consonant_sound', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:vowel', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:consonant', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:text', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:information', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:message', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:literary_text', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:programming_language', 'world:linguistics/250'),
  ('dom:science.linguistics', 'obj:computer', 'world:linguistics/250');
