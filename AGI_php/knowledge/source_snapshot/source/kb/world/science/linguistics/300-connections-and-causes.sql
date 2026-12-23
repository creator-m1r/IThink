-- Языкознание, задача 300: связи понятий и причины языковых процессов.
-- Метка строк — source = 'world:linguistics/300'. Сведения: Большая российская энциклопедия,
-- статьи «Язык», «Языковые контакты», «Заимствование», «Сравнительно-историческое языкознание».

DELETE FROM rita_relation WHERE source = 'world:linguistics/300';
DELETE FROM rita_event WHERE source = 'world:linguistics/300';
DELETE FROM rita_causal WHERE source = 'world:linguistics/300';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:language_contact_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language_contact_linguistic', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:borrowing_linguistic', 'part_of', 'obj:language_contact_linguistic', NULL, 1, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:borrowing_linguistic', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:semantic_shift_linguistic', 'part_of', 'obj:language_change', NULL, 2, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:semantic_shift_linguistic', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:comparative_method_linguistic', 'used_for', 'act:learn', NULL, 5, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:linguistic_typology', 'used_for', 'act:learn', NULL, 6, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:code_switching', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:code_switching', 'can', 'act:talk', NULL, 3, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 6, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language', 'has_part', 'obj:syntax', NULL, 7, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language', 'has_part', 'obj:semantics', NULL, 8, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language_documentation', 'part_of', 'obj:linguistics', NULL, 1, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:comparative_method_linguistic', 'can', 'act:learn', NULL, 7, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:linguistic_typology', 'part_of', 'obj:linguistics', NULL, 2, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:language_documentation', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:read', NULL, 3, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:natural_language_processing', 'used_for', 'act:learn', NULL, 8, 'kb', 'world:linguistics/300', 'kb'),
  ('obj:discourse_marker', 'part_of', 'obj:language', NULL, 1, 'kb', 'world:linguistics/300', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ling300_contact_begins', 'obj:language_contact_linguistic', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_speakers_interact', 'obj:language_contact_linguistic', 'sg', 'взаимодействовать/взаимодействовать', 'с носитель:ins_pl', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_words_borrowed', 'obj:borrowing_linguistic', 'sg', 'переходить/перейти', 'в язык:acc_sg', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_meaning_shifts', 'obj:semantic_shift_linguistic', 'sg', 'изменяться/измениться', 'у слово:gen_sg', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_language_changes', 'obj:language', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_language_documented', 'obj:language_documentation', 'sg', 'сохранять/сохранить', 'сведения о язык:acc_sg', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_languages_compared', 'obj:comparative_method_linguistic', 'sg', 'сопоставлять/сопоставить', 'язык:acc_pl', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_history_reconstructed', 'obj:language', 'sg', 'восстанавливаться/восстановиться', 'в исследование:prep_sg', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_codes_switch', 'obj:code_switching', 'sg', 'происходить/произойти', 'в речь:prep_sg', 0, NULL, 'world:linguistics/300'),
  ('ev:ling300_transmission_declines', 'obj:endangered_language', 'sg', 'сокращаться/сократиться', 'между поколение:ins_pl', 0, NULL, 'world:linguistics/300');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ling300_contact_begins', 'ev:ling300_speakers_interact', 1, 'world:linguistics/300'),
  ('ev:ling300_speakers_interact', 'ev:ling300_words_borrowed', 2, 'world:linguistics/300'),
  ('ev:ling300_speakers_interact', 'ev:ling300_meaning_shifts', 3, 'world:linguistics/300'),
  ('ev:ling300_words_borrowed', 'ev:ling300_language_changes', 4, 'world:linguistics/300'),
  ('ev:ling300_meaning_shifts', 'ev:ling300_language_changes', 5, 'world:linguistics/300'),
  ('ev:ling300_language_documented', 'ev:ling300_history_reconstructed', 6, 'world:linguistics/300'),
  ('ev:ling300_languages_compared', 'ev:ling300_history_reconstructed', 7, 'world:linguistics/300'),
  ('ev:ling300_speakers_interact', 'ev:ling300_codes_switch', 8, 'world:linguistics/300'),
  ('ev:ling300_codes_switch', 'ev:ling300_language_changes', 9, 'world:linguistics/300'),
  ('ev:ling300_transmission_declines', 'ev:ling300_language_changes', 10, 'world:linguistics/300');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:code_switching', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:language_isolate', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:natural_language_processing', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/300'),
  ('dom:science.linguistics', 'obj:linguistics', 'world:linguistics/300');
