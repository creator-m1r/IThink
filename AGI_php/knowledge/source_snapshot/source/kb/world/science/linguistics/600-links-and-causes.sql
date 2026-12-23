-- Языкознание, задача 600: связи и причины языковых изменений.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; UNESCO.

DELETE FROM rita_relation WHERE source = 'world:linguistics/600';
DELETE FROM rita_event WHERE source = 'world:linguistics/600';
DELETE FROM rita_causal WHERE source = 'world:linguistics/600';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language_contact_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:borrowing_linguistic', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:semantic_shift_linguistic', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:grammaticalization', 'is_a', 'obj:language_change', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:endangered_language', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 2, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:phoneme', NULL, 3, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:morpheme', NULL, 4, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:syntax', NULL, 5, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language', 'has_part', 'obj:semantics', NULL, 6, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:grammar', 'has_part', 'obj:morphology', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:grammar', 'has_part', 'obj:syntax', NULL, 2, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:grammar', 'has_part', 'obj:semantics', NULL, 3, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:grammar', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:syntax', 'part_of', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:semantics', 'part_of', 'obj:grammar', NULL, 2, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_contact_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:text', NULL, 1, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:language_documentation', 'made_of', 'obj:record', NULL, 2, 'kb', 'world:linguistics/600', 'kb'),
  ('obj:endangered_language', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/600', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling600_contact_forms', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', 'между носитель:ins_pl', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_speakers_meet', 'obj:language_contact_linguistic', 'sg', 'взаимодействовать/взаимодействовать', 'при общение:prep_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_word_borrowed', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'в язык:acc_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_meaning_changes', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_form_grammaticalizes', 'obj:grammaticalization', 'sg', 'приобретать/приобрести', 'грамматический функция:acc_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_documentation_starts', 'obj:language_documentation', 'sg', 'начинаться/начаться', 'для язык:gen_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_speech_recorded', 'obj:language_documentation', 'sg', 'записываться/записаться', 'в архив:prep_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_knowledge_preserved', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_transmission_weakens', 'obj:endangered_language', 'sg', 'сокращаться/сократиться', 'между поколение:ins_pl', 0, NULL, 'world:linguistics/600'),
  ('ev:ling600_language_lost', 'obj:endangered_language', 'sg', 'исчезать/исчезнуть', 'из употребление:gen_sg', 0, NULL, 'world:linguistics/600');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling600_contact_forms', 'ev:ling600_speakers_meet', 1, 'world:linguistics/600'),
  ('ev:ling600_speakers_meet', 'ev:ling600_word_borrowed', 2, 'world:linguistics/600'),
  ('ev:ling600_word_borrowed', 'ev:ling600_meaning_changes', 3, 'world:linguistics/600'),
  ('ev:ling600_meaning_changes', 'ev:ling600_form_grammaticalizes', 4, 'world:linguistics/600'),
  ('ev:ling600_documentation_starts', 'ev:ling600_speech_recorded', 5, 'world:linguistics/600'),
  ('ev:ling600_speech_recorded', 'ev:ling600_knowledge_preserved', 6, 'world:linguistics/600'),
  ('ev:ling600_transmission_weakens', 'ev:ling600_documentation_starts', 7, 'world:linguistics/600'),
  ('ev:ling600_transmission_weakens', 'ev:ling600_language_lost', 8, 'world:linguistics/600'),
  ('ev:ling600_knowledge_preserved', 'ev:ling600_transmission_weakens', 9, 'world:linguistics/600'),
  ('ev:ling600_speakers_meet', 'ev:ling600_meaning_changes', 10, 'world:linguistics/600');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:grammaticalization', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:phenomenon', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:grammar', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:text', 'world:linguistics/600'),
  ('dom:science.linguistics', 'obj:record', 'world:linguistics/600');
