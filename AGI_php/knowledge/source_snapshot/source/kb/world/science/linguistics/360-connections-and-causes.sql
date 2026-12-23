-- Языкознание, задача 360: дополнительные связи и причины языковых процессов.
-- Сведения: Большая российская энциклопедия, статьи «Языковые контакты», «Языковые изменения»,
-- «Грамматикализация», «Языковое документирование» и «Лингвистическая типология».
DELETE FROM rita_relation WHERE source = 'world:linguistics/360';
DELETE FROM rita_essence WHERE source = 'world:linguistics/360';
DELETE FROM rita_event WHERE source = 'world:linguistics/360';
DELETE FROM rita_causal WHERE source = 'world:linguistics/360';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/360';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'has_part', 'obj:morpheme', NULL, 9, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:language', 'has_part', 'obj:phoneme', NULL, 10, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:morpheme', 'part_of', 'obj:word', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:word', 'has_part', 'obj:morpheme', NULL, 2, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:grammar', 'has_part', 'obj:syntax', NULL, 2, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:grammar', 'has_part', 'obj:semantics', NULL, 3, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:syntax', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:semantics', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:minimal_pair', 'has_part', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:phonological_rule', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
   ('obj:code_switching', 'part_of', 'obj:speech', NULL, 4, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:speech_act', 'part_of', 'obj:speech', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:deixis', 'part_of', 'obj:speech', NULL, 2, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:implicature', 'part_of', 'obj:speech', NULL, 3, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:discourse_marker', 'part_of', 'obj:discourse', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:language_model', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:language_model', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/360', 'kb'),
  ('obj:borrowing_linguistic', 'part_of', 'obj:language_change', NULL, 2, 'kb', 'world:linguistics/360', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language', 20, 'fact', 'fact', '', 'Язык изменяется под влиянием общения носителей, заимствований и изменения значений.', 'world:linguistics/360'),
  ('obj:language_contact_linguistic', 20, 'fact', 'fact', '', 'Языковой контакт может приводить к заимствованиям и переключению между языками.', 'world:linguistics/360'),
  ('obj:borrowing_linguistic', 20, 'fact', 'fact', '', 'Языковое заимствование переносит единицу или модель из одного языка в другой.', 'world:linguistics/360'),
  ('obj:semantic_shift_linguistic', 20, 'fact', 'fact', '', 'Семантическое изменение меняет значение языковой единицы в ходе развития языка.', 'world:linguistics/360'),
  ('obj:grammaticalization', 20, 'fact', 'fact', '', 'Грамматикализация превращает самостоятельную единицу в средство выражения грамматического значения.', 'world:linguistics/360'),
  ('obj:code_switching', 20, 'fact', 'fact', '', 'Кодовое переключение происходит при переходе говорящего между языками или языковыми вариантами.', 'world:linguistics/360'),
  ('obj:language_documentation', 20, 'fact', 'fact', '', 'Языковое документирование сохраняет записи речи, их расшифровки и описание языка.', 'world:linguistics/360'),
  ('obj:endangered_language', 20, 'fact', 'fact', '', 'Исчезающий язык теряет устойчивую передачу новым поколениям.', 'world:linguistics/360'),
  ('obj:linguistic_typology', 20, 'fact', 'fact', '', 'Лингвистическая типология сравнивает языки по структурным свойствам независимо от родства.', 'world:linguistics/360'),
  ('obj:language_model', 20, 'fact', 'fact', '', 'Языковая модель оценивает вероятности последовательностей языковых единиц.', 'world:linguistics/360');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling360_documentation_starts', 'obj:language_documentation', 'sg', 'начинаться/начаться', 'для язык:gen_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_speech_recorded', 'obj:language_documentation', 'sg', 'записываться/записаться', 'в архив:prep_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_words_borrowed', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'в язык:acc_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_meanings_shift', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_codes_switch', 'obj:code_switching', 'sg', 'происходить/произойти', 'в речь:prep_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_grammar_changes', 'obj:grammar', 'sg', 'изменяться/измениться', 'в язык:prep_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_unit_grammaticalizes', 'obj:grammaticalization', 'sg', 'происходить/произойти', 'в язык:prep_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_language_recorded', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_transmission_weakens', 'obj:endangered_language', 'sg', 'сокращаться/сократиться', 'между поколение:ins_pl', 0, NULL, 'world:linguistics/360'),
  ('ev:ling360_languages_compared', 'obj:linguistic_typology', 'sg', 'сопоставлять/сопоставить', 'язык:acc_pl', 0, NULL, 'world:linguistics/360');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling360_documentation_starts', 'ev:ling360_speech_recorded', 1, 'world:linguistics/360'),
  ('ev:ling360_speech_recorded', 'ev:ling360_language_recorded', 2, 'world:linguistics/360'),
  ('ev:ling360_words_borrowed', 'ev:ling360_meanings_shift', 3, 'world:linguistics/360'),
  ('ev:ling360_meanings_shift', 'ev:ling360_grammar_changes', 4, 'world:linguistics/360'),
  ('ev:ling360_unit_grammaticalizes', 'ev:ling360_grammar_changes', 5, 'world:linguistics/360'),
  ('ev:ling360_codes_switch', 'ev:ling360_grammar_changes', 6, 'world:linguistics/360'),
  ('ev:ling360_language_recorded', 'ev:ling360_languages_compared', 7, 'world:linguistics/360'),
  ('ev:ling360_transmission_weakens', 'ev:ling360_language_recorded', 8, 'world:linguistics/360'),
  ('ev:ling360_languages_compared', 'ev:ling360_meanings_shift', 9, 'world:linguistics/360'),
  ('ev:ling360_language_recorded', 'ev:ling360_transmission_weakens', 10, 'world:linguistics/360');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:morpheme', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:word', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:grammar', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:syntax', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:semantics', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:minimal_pair', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:phoneme', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:phonological_rule', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:grammaticalization', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:code_switching', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:speech_act', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:deixis', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:implicature', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:discourse_marker', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:discourse', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:language_model', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/360'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/360');
