-- Языкознание, задача 80: связи между разделами языка и причинные цепочки речи,
-- письма, чтения, толкования и перевода. Новых понятий нет: используются владельцы
-- предыдущих задач ветви. Метка строк — source = 'world:linguistics/80'.
-- Сведения: Большая российская энциклопедия, статьи «Языкознание», «Грамматика»,
-- «Фонетика», «Морфология», «Синтаксис», «Семантика», «Лексикология», «Перевод»;
-- учебник русского языка для средней школы.

DELETE FROM rita_relation WHERE source = 'world:linguistics/80';
DELETE FROM rita_event WHERE source = 'world:linguistics/80';
DELETE FROM rita_causal WHERE source = 'world:linguistics/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:linguistics', 'has_part', 'obj:phonetics', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:morphology', NULL, 2, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:syntax', NULL, 3, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:semantics', NULL, 4, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:lexicology', NULL, 5, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:etymology', NULL, 6, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:linguistics', 'has_part', 'obj:word_formation', NULL, 7, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:phonetics', 'has_part', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:morphology', 'has_part', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:syntax', 'has_part', 'obj:phrase', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:syntax', 'has_part', 'obj:sentence', NULL, 2, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:syntax', 'has_part', 'obj:sentence_member', NULL, 3, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:sentence', 'has_part', 'obj:subject', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:sentence', 'has_part', 'obj:predicate', NULL, 2, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:dictionary', 'has_part', 'obj:homonym', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:dictionary', 'has_part', 'obj:synonym', NULL, 2, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:dictionary', 'has_part', 'obj:antonym', NULL, 3, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:literary_language', 'has_part', 'obj:linguistic_norm', NULL, 1, 'kb', 'world:linguistics/80', 'kb'),
  ('obj:translation', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:linguistics/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:people_study_language_80', 'obj:human', 'pl', 'изучать/изучить', 'язык:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:people_speak_language_80', 'obj:human', 'pl', 'говорить/сказать', 'на язык:prep_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:phonemes_distinguish_words_80', 'obj:phoneme', 'pl', 'различать/различить', 'слово:acc_pl', 0, NULL, 'world:linguistics/80'),
  ('ev:words_form_sentences_80', 'obj:word', 'pl', 'складываться', 'в предложение:acc_pl', 0, NULL, 'world:linguistics/80'),
  ('ev:sentences_form_text_80', 'obj:sentence', 'pl', 'соединяться/соединиться', 'в текст:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:people_write_text_80', 'obj:human', 'pl', 'писать/написать', 'текст:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:people_read_text_80', 'obj:human', 'pl', 'читать/прочитать', 'текст:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:dictionary_explains_meaning_80', 'obj:dictionary', 'sg', 'объяснять/объяснить', 'значение:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:translation_transfers_content_80', 'obj:translation', 'sg', 'передавать/передать', 'содержание:acc_sg', 0, NULL, 'world:linguistics/80'),
  ('ev:knowledge_spreads_translation_80', 'obj:knowledge', 'sg', 'распространяться', '', 0, NULL, 'world:linguistics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:people_study_language_80', 'ev:people_speak_language_80', 1, 'world:linguistics/80'),
  ('ev:people_speak_language_80', 'ev:phonemes_distinguish_words_80', 2, 'world:linguistics/80'),
  ('ev:phonemes_distinguish_words_80', 'ev:words_form_sentences_80', 3, 'world:linguistics/80'),
  ('ev:words_form_sentences_80', 'ev:sentences_form_text_80', 4, 'world:linguistics/80'),
  ('ev:sentences_form_text_80', 'ev:people_write_text_80', 5, 'world:linguistics/80'),
  ('ev:people_write_text_80', 'ev:people_read_text_80', 6, 'world:linguistics/80'),
  ('ev:dictionary_explains_meaning_80', 'ev:people_read_text_80', 7, 'world:linguistics/80'),
  ('ev:people_write_text_80', 'ev:translation_transfers_content_80', 8, 'world:linguistics/80'),
  ('ev:translation_transfers_content_80', 'ev:knowledge_spreads_translation_80', 9, 'world:linguistics/80'),
  ('ev:dictionary_explains_meaning_80', 'ev:translation_transfers_content_80', 10, 'world:linguistics/80');
