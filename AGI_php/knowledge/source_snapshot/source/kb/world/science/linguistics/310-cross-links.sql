-- Языкознание, задача 310: перекрёстные связи с картиной мира.
-- Метка строк — source = 'world:linguistics/310'. Сведения: Большая российская энциклопедия,
-- статьи «Язык», «Текст», «Фонетика», «Социолингвистика» и «Корпусная лингвистика».

DELETE FROM rita_relation WHERE source = 'world:linguistics/310';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/310';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:speech_sound', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:vowel', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:consonant', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:phoneme', 'part_of', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:intonation_linguistic', 'part_of', 'obj:sound', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:stress_linguistic', 'part_of', 'obj:sound', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:grapheme_linguistic', 'part_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:word', 'part_of', 'obj:text', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:sentence', 'part_of', 'obj:text', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:transcription_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:phonetic_transcription_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:discourse', 'part_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:linguistic_meaning', 'part_of', 'obj:information', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:term', 'part_of', 'obj:knowledge', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:sociolect_linguistic', 'part_of', 'obj:society', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language_contact_linguistic', 'part_of', 'obj:society', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:idiolect_linguistic', 'part_of', 'obj:human', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language_model', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:natural_language_processing', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language_documentation', 'part_of', 'obj:book', NULL, 2, 'kb', 'world:linguistics/310', 'kb'),
  ('obj:language', 'part_of', 'obj:humanity', NULL, 2, 'kb', 'world:linguistics/310', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:text', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:information', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:knowledge', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:society', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:human', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:computer', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/310'),
  ('dom:science.linguistics', 'obj:humanity', 'world:linguistics/310');
