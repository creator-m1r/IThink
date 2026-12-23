-- Языкознание, задача 490: перекрёстные связи с картиной мира.
-- Сведения: Большая российская энциклопедия, статьи «Язык», «Речь», «Письмо» и «Языкознание».
DELETE FROM rita_relation WHERE source = 'world:linguistics/490';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'part_of', 'obj:culture', NULL, 490, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:speech', 'part_of', 'obj:culture', NULL, 491, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:speech', 'has_part', 'obj:sound', NULL, 492, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:text', 'part_of', 'obj:book', NULL, 493, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:dictionary', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:language_documentation', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:natural_language_processing', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:speech_act', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:code_switching', 'is_a', 'obj:phenomenon', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:linguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:phonetics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:semantics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:sociolinguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:language', 'used_for', 'act:talk', NULL, 490, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:language', 'used_for', 'act:read', NULL, 491, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:speech', 'used_for', 'act:talk', NULL, 493, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:writing', 'used_for', 'act:write', NULL, 494, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:text', 'used_for', 'act:read', NULL, 495, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:dictionary', 'used_for', 'act:read', NULL, 496, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 497, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 498, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:learn', NULL, 499, 'kb', 'world:linguistics/490', 'kb'),
  ('obj:translation', 'used_for', 'act:talk', NULL, 500, 'kb', 'world:linguistics/490', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:culture', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:document', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:phenomenon', 'world:linguistics/490'),
  ('dom:science.linguistics', 'obj:science', 'world:linguistics/490');

-- Самопроверка законами логики (D-627m): связи «род — вид», противоречащие антисимметричности рода или несовместимости
-- родов, убраны; удаление — и для уже развёрнутой памяти (развёртывание не стирает исчезнувшие строки).
DELETE FROM rita_relation WHERE subj = 'obj:text' AND rel = 'is_a' AND obj = 'obj:document' AND source = 'world:linguistics/490';
