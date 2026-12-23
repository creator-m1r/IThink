-- Языкознание, задача 610: перекрёстные связи с существующими понятиями картины мира.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics.

DELETE FROM rita_relation WHERE source = 'world:linguistics/610';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'part_of', 'obj:society', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'made_of', 'obj:sign', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:speech', 'has_part', 'obj:sound', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:text', 'part_of', 'obj:book', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:dictionary', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language_documentation', 'part_of', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:paper', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'used_for', 'act:write', NULL, 3, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:language', 'used_for', 'act:think', NULL, 5, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:speech', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:writing', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:text', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:text', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:linguistic_atlas', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:linguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:phonetics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:semantics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/610', 'kb'),
  ('obj:sociolinguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/610', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:culture', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:society', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:sign', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:document', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:paper', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/610'),
  ('dom:science.linguistics', 'obj:science', 'world:linguistics/610');

-- Самопроверка законами логики (D-627m): «текст — вид документа» убрано — верно обратное («документ — вид текста»).
DELETE FROM rita_relation WHERE subj = 'obj:text' AND rel = 'is_a' AND obj = 'obj:document';
