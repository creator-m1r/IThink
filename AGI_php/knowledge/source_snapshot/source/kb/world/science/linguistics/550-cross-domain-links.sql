-- Языкознание, задача 550: перекрёстные связи с существующими понятиями картины мира.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; UNESCO.

DELETE FROM rita_relation WHERE source = 'world:linguistics/550';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/550';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:language', 'part_of', 'obj:society', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:speech', 'has_part', 'obj:sound', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:speech', 'part_of', 'obj:culture', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:text', 'part_of', 'obj:book', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:dictionary', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:dictionary', 'has_part', 'obj:text', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:language', 'made_of', 'obj:sign', NULL, 3, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:writing', 'made_of', 'obj:sign', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:linguistic_atlas', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:linguistic_atlas', 'part_of', 'obj:culture', NULL, 1, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:interlinear_gloss_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:language_survey_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:language_documentation', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:natural_language_processing', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:speech_act', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:linguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:phonetics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:semantics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/550', 'kb'),
  ('obj:sociolinguistics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/550', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:culture', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:society', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:document', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:sign', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/550'),
  ('dom:science.linguistics', 'obj:science', 'world:linguistics/550');

-- Самопроверка законами логики (D-627m): связи «род — вид», противоречащие антисимметричности рода или несовместимости
-- родов, убраны; удаление — и для уже развёрнутой памяти (развёртывание не стирает исчезнувшие строки).
DELETE FROM rita_relation WHERE subj = 'obj:text' AND rel = 'is_a' AND obj = 'obj:document' AND source = 'world:linguistics/550';
