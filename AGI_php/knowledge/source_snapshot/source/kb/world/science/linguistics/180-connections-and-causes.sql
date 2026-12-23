-- Языкознание, задача 80: связи частей языка и причинная цепочка языковых процессов.
-- Новых понятий нет: используются владельцы задач 10, 30, 60 и 70.
-- Метка строк — source = 'world:linguistics/180'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Фонетика», «Морфология», «Синтаксис», «Семантика»,
-- «Лексика», «Язык», «Речь», «Текст»; учебник русского языка для средней школы.

DELETE FROM rita_relation WHERE source = 'world:linguistics/180';
DELETE FROM rita_event WHERE source = 'world:linguistics/180';
DELETE FROM rita_causal WHERE source = 'world:linguistics/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:phonetics', 'has_part', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:phonetics', 'has_part', 'obj:intonation', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:phoneme', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:morphology', 'has_part', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:morphology', 'has_part', 'obj:noun', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:morphology', 'has_part', 'obj:verb', NULL, 3, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:morphology', 'has_part', 'obj:adjective', NULL, 4, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:syntax', 'has_part', 'obj:subject_term', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:syntax', 'has_part', 'obj:predicate_term', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:syntax', 'has_part', 'obj:compound_sentence', NULL, 3, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:syntax', 'has_part', 'obj:complex_sentence', NULL, 4, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:semantics', 'has_part', 'obj:linguistic_meaning', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:lexicon', 'has_part', 'obj:lexeme', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:lexicon', 'has_part', 'obj:phraseologism', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:lexicon', 'has_part', 'obj:term', NULL, 3, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:lexeme', 'has_quality', 'obj:linguistic_meaning', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:synonym', 'part_of', 'obj:lexicon', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:antonym', 'part_of', 'obj:lexicon', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:homonym', 'part_of', 'obj:lexicon', NULL, 3, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:corpus_linguistics', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:comparative_linguistics', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/180', 'kb'),
  ('obj:word_formation', 'has_part', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:language_changes', 'obj:language', 'sg', 'изменяться', '', 0, NULL, 'world:linguistics/180'),
  ('ev:language_develops', 'obj:language', 'sg', 'развиваться', '', 0, NULL, 'world:linguistics/180'),
  ('ev:speech_uses_language', 'obj:speech', 'sg', 'использовать', 'язык:acc_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:words_receive_meaning', 'obj:word', 'pl', 'получать', 'значение:acc_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:meaning_forms_sentence', 'obj:linguistic_meaning', 'sg', 'выражаться', 'в предложение:prep_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:sentence_forms_text', 'obj:sentence', 'sg', 'входить', 'в текст:acc_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:language_differs', 'obj:dialect', 'sg', 'отличаться', 'от литературный язык:gen_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:norm_regulates_speech', 'obj:linguistic_norm', 'sg', 'регулировать', 'речь:acc_sg', 0, NULL, 'world:linguistics/180'),
  ('ev:dictionary_records_lexemes', 'obj:dictionary', 'sg', 'содержать', 'лексема:acc_pl', 0, NULL, 'world:linguistics/180'),
  ('ev:corpus_collects_texts', 'obj:corpus_linguistics', 'sg', 'анализировать', 'текст:acc_pl', 0, NULL, 'world:linguistics/180'),
  ('ev:languages_compare', 'obj:comparative_linguistics', 'sg', 'сопоставлять', 'язык:acc_pl', 0, NULL, 'world:linguistics/180'),
  ('ev:person_understands_text', 'word:человек', 'sg', 'понимать', 'текст:acc_sg', 0, NULL, 'world:linguistics/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:language_changes', 'ev:language_develops', 1, 'world:linguistics/180'),
  ('ev:language_develops', 'ev:speech_uses_language', 2, 'world:linguistics/180'),
  ('ev:speech_uses_language', 'ev:words_receive_meaning', 3, 'world:linguistics/180'),
  ('ev:words_receive_meaning', 'ev:meaning_forms_sentence', 4, 'world:linguistics/180'),
  ('ev:meaning_forms_sentence', 'ev:sentence_forms_text', 5, 'world:linguistics/180'),
  ('ev:sentence_forms_text', 'ev:person_understands_text', 6, 'world:linguistics/180'),
  ('ev:language_develops', 'ev:language_differs', 7, 'world:linguistics/180'),
  ('ev:norm_regulates_speech', 'ev:person_understands_text', 8, 'world:linguistics/180'),
  ('ev:dictionary_records_lexemes', 'ev:person_understands_text', 9, 'world:linguistics/180'),
  ('ev:corpus_collects_texts', 'ev:language_develops', 10, 'world:linguistics/180'),
  ('ev:languages_compare', 'ev:language_develops', 11, 'world:linguistics/180');
