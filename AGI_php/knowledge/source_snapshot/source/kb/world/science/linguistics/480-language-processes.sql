-- Языкознание, задача 480: связи и причины языковых процессов.
-- Сведения: Большая российская энциклопедия, статьи «Языковые контакты», «Языковые изменения», «Языковое документирование» и «Лингвистическая типология».
DELETE FROM rita_relation WHERE source = 'world:linguistics/480';
DELETE FROM rita_essence WHERE source = 'world:linguistics/480';
DELETE FROM rita_event WHERE source = 'world:linguistics/480';
DELETE FROM rita_causal WHERE source = 'world:linguistics/480';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language', 'has_part', 'obj:grammar', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 21, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:grammar', 'part_of', 'obj:language', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:lexicon', 'part_of', 'obj:language', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:grammar', 'has_part', 'obj:morphology', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:morphology', 'part_of', 'obj:grammar', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_contact_linguistic', 'part_of', 'obj:language_change', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:borrowing_linguistic', 'part_of', 'obj:language_contact_linguistic', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:semantic_shift_linguistic', 'part_of', 'obj:language_change', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_contact_linguistic', 'used_for', 'act:learn', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 21, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 22, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:learn', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:check', NULL, 21, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_change', 'has_part', 'obj:semantic_shift_linguistic', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:language_change', 'has_part', 'obj:borrowing_linguistic', NULL, 21, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:speech', 'has_part', 'obj:code_switching', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:code_switching', 'part_of', 'obj:speech', NULL, 20, 'kb', 'world:linguistics/480', 'kb'),
  ('obj:comparative_method_linguistic', 'used_for', 'act:learn', NULL, 20, 'kb', 'world:linguistics/480', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_contact_linguistic', 20, 'fact', 'fact', '', 'Языковой контакт возникает при взаимодействии носителей разных языков и может менять каждый из них.', 'world:linguistics/480'),
  ('obj:borrowing_linguistic', 20, 'fact', 'fact', '', 'Языковое заимствование переносит единицу или модель из одного языка в другой.', 'world:linguistics/480'),
  ('obj:semantic_shift_linguistic', 20, 'fact', 'fact', '', 'Семантическое изменение меняет значение языковой единицы в ходе развития языка.', 'world:linguistics/480'),
  ('obj:code_switching', 20, 'fact', 'fact', '', 'Кодовое переключение означает переход говорящего между языками или языковыми вариантами.', 'world:linguistics/480'),
  ('obj:language_documentation', 20, 'fact', 'fact', '', 'Языковое документирование записывает, описывает и сохраняет сведения о языке.', 'world:linguistics/480'),
  ('obj:linguistic_typology', 20, 'fact', 'fact', '', 'Лингвистическая типология сравнивает языки по структурным свойствам независимо от родства.', 'world:linguistics/480'),
  ('obj:endangered_language', 20, 'fact', 'fact', '', 'Исчезающий язык теряет устойчивую передачу новым поколениям.', 'world:linguistics/480'),
  ('obj:language_change', 20, 'fact', 'fact', '', 'Языковое изменение преобразует состав или устройство языка во времени.', 'world:linguistics/480');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling480_contact_occurs', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', 'между носитель:ins_pl', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_borrowing_spreads', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'из язык:gen_sg в язык:acc_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_meaning_shifts', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_codes_switch', 'obj:code_switching', 'sg', 'происходить/произойти', 'в речь:prep_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_documentation_begins', 'obj:language_documentation', 'sg', 'начинаться/начаться', 'для язык:gen_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_speech_recorded', 'obj:language_documentation', 'sg', 'записываться/записаться', 'в архив:prep_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_knowledge_preserved', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_transmission_weakens', 'obj:endangered_language', 'sg', 'сокращаться/сократиться', 'между поколение:ins_pl', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_languages_compared', 'obj:linguistic_typology', 'sg', 'сопоставлять/сопоставить', 'язык:acc_pl', 0, NULL, 'world:linguistics/480'),
  ('ev:ling480_grammar_changes', 'obj:grammar', 'sg', 'изменяться/измениться', 'в язык:prep_sg', 0, NULL, 'world:linguistics/480');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling480_contact_occurs', 'ev:ling480_borrowing_spreads', 1, 'world:linguistics/480'),
  ('ev:ling480_borrowing_spreads', 'ev:ling480_meaning_shifts', 2, 'world:linguistics/480'),
  ('ev:ling480_contact_occurs', 'ev:ling480_codes_switch', 3, 'world:linguistics/480'),
  ('ev:ling480_documentation_begins', 'ev:ling480_speech_recorded', 4, 'world:linguistics/480'),
  ('ev:ling480_speech_recorded', 'ev:ling480_knowledge_preserved', 5, 'world:linguistics/480'),
  ('ev:ling480_transmission_weakens', 'ev:ling480_documentation_begins', 6, 'world:linguistics/480'),
  ('ev:ling480_knowledge_preserved', 'ev:ling480_languages_compared', 7, 'world:linguistics/480'),
  ('ev:ling480_languages_compared', 'ev:ling480_grammar_changes', 8, 'world:linguistics/480'),
  ('ev:ling480_meaning_shifts', 'ev:ling480_grammar_changes', 9, 'world:linguistics/480'),
  ('ev:ling480_codes_switch', 'ev:ling480_grammar_changes', 10, 'world:linguistics/480');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:grammar', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:lexicon', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:morphology', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:code_switching', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:dialect_linguistic', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:sociolect_linguistic', 'world:linguistics/480'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/480');
