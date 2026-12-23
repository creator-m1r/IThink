-- Языкознание, задача 660: связи и причины.
-- Метка строк — source = 'world:linguistics/660'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/660';
DELETE FROM rita_essence WHERE source = 'world:linguistics/660';
DELETE FROM rita_event WHERE source = 'world:linguistics/660';
DELETE FROM rita_causal WHERE source = 'world:linguistics/660';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'has_part', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:grammar', 'has_part', 'obj:morphology', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:grammar', 'has_part', 'obj:syntax', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:morphology', 'has_part', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:syntax', 'has_part', 'obj:clause_linguistic', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:word', 'has_part', 'obj:syllable_linguistic', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:word', 'has_part', 'obj:stress_linguistic', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_change', 'has_part', 'obj:language_contact_linguistic', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_change', 'has_part', 'obj:grammaticalization', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_contact_linguistic', 'has_part', 'obj:borrowing_linguistic', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:code_switching', 'part_of', 'obj:speech', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:semantic_shift_linguistic', 'part_of', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_documentation', 'part_of', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:dialectology_linguistic', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:pragmatics_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
   ('obj:language_contact_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:code_switching', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language', 'used_for', 'act:write', NULL, 3, 'kb', 'world:linguistics/660', 'kb'),
  ('obj:language', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_contact_linguistic', 660, 'fact', 'fact', '', 'Языковой контакт возникает при устойчивом взаимодействии носителей разных языков.', 'world:linguistics/660'),
  ('obj:borrowing_linguistic', 660, 'fact', 'fact', '', 'Языковое заимствование переносит единицу или модель из одного языка в другой.', 'world:linguistics/660'),
  ('obj:semantic_shift_linguistic', 660, 'fact', 'fact', '', 'Семантическое изменение возникает, когда языковая единица получает новое значение.', 'world:linguistics/660'),
  ('obj:grammaticalization', 660, 'fact', 'fact', '', 'Грамматикализация превращает самостоятельную единицу в средство выражения грамматической функции.', 'world:linguistics/660'),
  ('obj:code_switching', 660, 'fact', 'fact', '', 'Кодовое переключение происходит при переходе говорящего между языками или языковыми вариантами.', 'world:linguistics/660'),
  ('obj:language_documentation', 660, 'fact', 'fact', '', 'Языковое документирование сохраняет записи речи, расшифровки и описания языка.', 'world:linguistics/660'),
  ('obj:endangered_language', 660, 'fact', 'fact', '', 'Исчезающий язык теряет устойчивую передачу новым поколениям.', 'world:linguistics/660'),
  ('obj:linguistic_typology', 660, 'fact', 'fact', '', 'Лингвистическая типология сравнивает языки по структурным свойствам независимо от родства.', 'world:linguistics/660'),
  ('obj:grammar', 660, 'fact', 'fact', '', 'Грамматика описывает правила образования и сочетания языковых форм.', 'world:linguistics/660'),
  ('obj:lexicon', 660, 'fact', 'fact', '', 'Лексикон содержит словарный состав языка.', 'world:linguistics/660');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling660_contact', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', 'между носитель:ins_pl', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_speakers_interact', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', 'при взаимодействие:prep_sg', 0, NULL, 'world:linguistics/660'),
   ('ev:ling660_borrowing', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'из язык:gen_sg в язык:acc_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_lexicon_changes', 'obj:lexicon', 'sg', 'изменяться/измениться', 'после заимствование:gen_sg', 0, NULL, 'world:linguistics/660'),
   ('ev:ling660_meaning_shifts', 'obj:semantic_shift_linguistic', 'sg', 'изменять/изменить', 'значение:acc_sg языковой единица:gen_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_grammar_changes', 'obj:grammar', 'sg', 'изменяться/измениться', 'в язык:prep_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_grammaticalization', 'obj:grammaticalization', 'sg', 'происходить/произойти', 'в язык:prep_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_codes_switch', 'obj:code_switching', 'sg', 'происходить/произойти', 'в речь:prep_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_documentation', 'obj:language_documentation', 'sg', 'начинаться/начаться', 'для язык:gen_sg', 0, NULL, 'world:linguistics/660'),
  ('ev:ling660_knowledge_preserved', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/660');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
   ('ev:ling660_speakers_interact', 'ev:ling660_contact', 0, 'world:linguistics/660'),
   ('ev:ling660_borrowing', 'ev:ling660_lexicon_changes', 1, 'world:linguistics/660'),
   ('ev:ling660_speakers_interact', 'ev:ling660_meaning_shifts', 2, 'world:linguistics/660'),
   ('ev:ling660_borrowing', 'ev:ling660_grammaticalization', 3, 'world:linguistics/660'),
   ('ev:ling660_speakers_interact', 'ev:ling660_codes_switch', 4, 'world:linguistics/660'),
   ('ev:ling660_documentation', 'ev:ling660_knowledge_preserved', 5, 'world:linguistics/660'),
   ('ev:ling660_codes_switch', 'ev:ling660_grammar_changes', 6, 'world:linguistics/660'),
   ('ev:ling660_grammaticalization', 'ev:ling660_grammar_changes', 7, 'world:linguistics/660'),
   ('ev:ling660_knowledge_preserved', 'ev:ling660_documentation', 8, 'world:linguistics/660'),
   ('ev:ling660_documentation', 'ev:ling660_grammar_changes', 9, 'world:linguistics/660'),
   ('ev:ling660_speakers_interact', 'ev:ling660_grammar_changes', 10, 'world:linguistics/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:grammar', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:lexicon', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:morphology', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:syntax', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:morpheme', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:clause_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:word', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:syllable_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:stress_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:grammaticalization', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:code_switching', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:dialectology_linguistic', 'world:linguistics/660'),
  ('dom:science.linguistics', 'obj:pragmatics_linguistic', 'world:linguistics/660');
