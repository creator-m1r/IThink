-- Языкознание, задача 540: значения, связи и причины языковых процессов.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; UNESCO.

DELETE FROM rita_relation WHERE source = 'world:linguistics/540';
DELETE FROM rita_essence WHERE source = 'world:linguistics/540';
DELETE FROM rita_event WHERE source = 'world:linguistics/540';
DELETE FROM rita_causal WHERE source = 'world:linguistics/540';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language_contact_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:borrowing_linguistic', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:semantic_shift_linguistic', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:grammaticalization', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:endangered_language', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:phoneme', NULL, 3, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:morpheme', NULL, 4, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:syntax', NULL, 5, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language', 'has_part', 'obj:semantics', NULL, 6, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:grammar', 'has_part', 'obj:morphology', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:grammar', 'has_part', 'obj:syntax', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:grammar', 'has_part', 'obj:semantics', NULL, 3, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:grammar', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:syntax', 'part_of', 'obj:language', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:semantics', 'part_of', 'obj:language', NULL, 3, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_contact_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_change', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:record', NULL, 2, 'kb', 'world:linguistics/540', 'kb'),
  ('obj:endangered_language', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/540', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_contact_linguistic', 30, 'fact', 'fact', '', 'Языковой контакт может вызывать заимствование языковых единиц.', 'world:linguistics/540'),
  ('obj:language_documentation', 30, 'fact', 'fact', '', 'Языковое документирование сохраняет записи речи и их расшифровки.', 'world:linguistics/540'),
  ('obj:endangered_language', 30, 'fact', 'fact', '', 'Исчезающий язык теряет устойчивую передачу детям.', 'world:linguistics/540');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling540_contact_begins', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', 'между носитель:ins_pl', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_speakers_interact', 'obj:language_contact_linguistic', 'sg', 'взаимодействовать/взаимодействовать', 'при общение:prep_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_word_borrowed', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'в язык:acc_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_meaning_shifts', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_unit_grammaticalizes', 'obj:grammaticalization', 'sg', 'приобретать/приобрести', 'грамматический функция:acc_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_documentation_starts', 'obj:language_documentation', 'sg', 'начинаться/начаться', 'для язык:gen_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_speech_recorded', 'obj:language_documentation', 'sg', 'записываться/записаться', 'в архив:prep_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_knowledge_preserved', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_transmission_weakens', 'obj:endangered_language', 'sg', 'сокращаться/сократиться', 'между поколение:ins_pl', 0, NULL, 'world:linguistics/540'),
  ('ev:ling540_language_lost', 'obj:endangered_language', 'sg', 'исчезать/исчезнуть', 'из употребление:gen_sg', 0, NULL, 'world:linguistics/540');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling540_contact_begins', 'ev:ling540_speakers_interact', 1, 'world:linguistics/540'),
  ('ev:ling540_speakers_interact', 'ev:ling540_word_borrowed', 2, 'world:linguistics/540'),
  ('ev:ling540_word_borrowed', 'ev:ling540_meaning_shifts', 3, 'world:linguistics/540'),
  ('ev:ling540_meaning_shifts', 'ev:ling540_unit_grammaticalizes', 4, 'world:linguistics/540'),
  ('ev:ling540_documentation_starts', 'ev:ling540_speech_recorded', 5, 'world:linguistics/540'),
  ('ev:ling540_speech_recorded', 'ev:ling540_knowledge_preserved', 6, 'world:linguistics/540'),
  ('ev:ling540_transmission_weakens', 'ev:ling540_documentation_starts', 7, 'world:linguistics/540'),
  ('ev:ling540_transmission_weakens', 'ev:ling540_language_lost', 8, 'world:linguistics/540'),
  ('ev:ling540_knowledge_preserved', 'ev:ling540_transmission_weakens', 9, 'world:linguistics/540'),
  ('ev:ling540_speakers_interact', 'ev:ling540_meaning_shifts', 10, 'world:linguistics/540');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:grammaticalization', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:phenomenon', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:text', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:record', 'world:linguistics/540'),
  ('dom:science.linguistics', 'obj:language_family_linguistic', 'world:linguistics/540');
