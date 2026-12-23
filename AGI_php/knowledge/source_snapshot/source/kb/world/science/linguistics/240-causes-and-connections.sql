-- Языкознание, задача 240: связи языковых уровней и причины языковых процессов.
-- Метка строк — source = 'world:linguistics/240'. Сведения: Большая российская энциклопедия,
-- статьи «Язык», «Языковые контакты», «Заимствование», «Языковая норма», «Сравнительно-историческое языкознание».

DELETE FROM rita_relation WHERE source = 'world:linguistics/240';
DELETE FROM rita_event WHERE source = 'world:linguistics/240';
DELETE FROM rita_causal WHERE source = 'world:linguistics/240';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language_change', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:semantic_shift_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language', 'has_part', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language', 'has_part', 'obj:morpheme', NULL, 2, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language', 'has_part', 'obj:syntax', NULL, 3, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language', 'has_part', 'obj:semantics', NULL, 4, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 5, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:phoneme', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:morpheme', 'part_of', 'obj:language', NULL, 2, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:syntax', 'has_part', 'obj:clause_linguistic', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:phrase_linguistic', 'part_of', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:word', 'has_part', 'obj:syllable_linguistic', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:word', 'has_part', 'obj:stress_linguistic', NULL, 2, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language_contact_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:borrowing_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:borrowing_linguistic', 'part_of', 'obj:language_contact_linguistic', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:semantic_shift_linguistic', 'part_of', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:language_contact_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:borrowing_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:linguistic_norm', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:linguistics/240', 'kb'),
  ('obj:comparative_method_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/240', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling240_contact_occurs', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_speakers_interact', 'obj:language_contact_linguistic', 'sg', 'взаимодействовать/взаимодействовать', 'с носитель:ins_pl', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_words_borrowed', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'в язык:acc_sg', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_lexicon_changes', 'obj:lexicon', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_meaning_shifts', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_language_changes', 'obj:language', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_norm_spreads', 'obj:linguistic_norm', 'sg', 'распространяться/распространиться', 'в речь:prep_sg', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_corpus_records_use', 'obj:corpus_linguistic', 'sg', 'фиксировать/зафиксировать', 'употребление:acc_sg', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_researchers_compare', 'obj:comparative_method_linguistic', 'sg', 'сопоставлять/сопоставить', 'язык:acc_pl', 0, NULL, 'world:linguistics/240'),
  ('ev:ling240_history_reconstructed', 'obj:language', 'sg', 'восстанавливаться/восстановиться', 'в исследование:prep_sg', 0, NULL, 'world:linguistics/240');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling240_contact_occurs', 'ev:ling240_speakers_interact', 1, 'world:linguistics/240'),
  ('ev:ling240_speakers_interact', 'ev:ling240_words_borrowed', 2, 'world:linguistics/240'),
  ('ev:ling240_words_borrowed', 'ev:ling240_lexicon_changes', 3, 'world:linguistics/240'),
  ('ev:ling240_speakers_interact', 'ev:ling240_meaning_shifts', 4, 'world:linguistics/240'),
  ('ev:ling240_meaning_shifts', 'ev:ling240_language_changes', 5, 'world:linguistics/240'),
  ('ev:ling240_lexicon_changes', 'ev:ling240_language_changes', 6, 'world:linguistics/240'),
  ('ev:ling240_corpus_records_use', 'ev:ling240_norm_spreads', 7, 'world:linguistics/240'),
  ('ev:ling240_researchers_compare', 'ev:ling240_history_reconstructed', 8, 'world:linguistics/240'),
  ('ev:ling240_history_reconstructed', 'ev:ling240_language_changes', 9, 'world:linguistics/240'),
  ('ev:ling240_norm_spreads', 'ev:ling240_language_changes', 10, 'world:linguistics/240');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:phoneme', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:morpheme', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:syntax', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:semantics', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:lexicon', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:clause_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:sentence', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:phrase_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:word', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:syllable_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:stress_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:linguistic_norm', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:corpus_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/240'),
  ('dom:science.linguistics', 'obj:phenomenon', 'world:linguistics/240');
