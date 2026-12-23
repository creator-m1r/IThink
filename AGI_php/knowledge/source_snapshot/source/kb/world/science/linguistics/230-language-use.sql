-- Языкознание, задача 230: значения и связи языковых понятий.
-- Метка строк — source = 'world:linguistics/230'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/230';
DELETE FROM rita_essence WHERE source = 'world:linguistics/230';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dialect_linguistic', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:idiolect_linguistic', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:sociolect_linguistic', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:register_linguistic', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:grapheme_linguistic', 'part_of', 'obj:writing', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:syllable_linguistic', 'part_of', 'obj:word', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:stress_linguistic', 'part_of', 'obj:word', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:intonation_linguistic', 'part_of', 'obj:speech', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:phrase_linguistic', 'part_of', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:transcription_linguistic', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:language_contact_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:borrowing_linguistic', 'can', 'act:talk', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:transcription_linguistic', 'disjoint', 'obj:transliteration_linguistic', NULL, 1, 'kb', 'world:linguistics/230', 'kb'),
  ('obj:semantic_shift_linguistic', 'disjoint', 'obj:borrowing_linguistic', NULL, 1, 'kb', 'world:linguistics/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dialect_linguistic', 2, 'fact', 'fact', '', 'Диалект может отличаться от литературного языка произношением и словарём.', 'world:linguistics/230'),
  ('obj:idiolect_linguistic', 2, 'fact', 'fact', '', 'Идиолект отражает индивидуальные особенности речи человека.', 'world:linguistics/230'),
  ('obj:sociolect_linguistic', 2, 'fact', 'fact', '', 'Социолект связан с социальной группой носителей языка.', 'world:linguistics/230'),
  ('obj:register_linguistic', 2, 'fact', 'fact', '', 'Речевой стиль меняется в зависимости от ситуации общения.', 'world:linguistics/230'),
  ('obj:grapheme_linguistic', 2, 'fact', 'fact', '', 'Графема относится к письменной системе языка.', 'world:linguistics/230'),
  ('obj:syllable_linguistic', 2, 'fact', 'fact', '', 'Слог обычно объединяется вокруг гласного звука.', 'world:linguistics/230'),
  ('obj:stress_linguistic', 2, 'fact', 'fact', '', 'Ударение выделяет один слог в слове.', 'world:linguistics/230'),
  ('obj:intonation_linguistic', 2, 'fact', 'fact', '', 'Интонация помогает организовать звучащую речь.', 'world:linguistics/230'),
  ('obj:clause_linguistic', 2, 'fact', 'fact', '', 'Предикативная часть предложения имеет грамматическую основу.', 'world:linguistics/230'),
  ('obj:phrase_linguistic', 2, 'fact', 'fact', '', 'Словесное сочетание состоит из связанных по смыслу слов.', 'world:linguistics/230'),
  ('obj:field_linguistics', 2, 'fact', 'fact', '', 'Полевой метод использует данные, полученные от носителей языка.', 'world:linguistics/230'),
  ('obj:comparative_method_linguistic', 2, 'fact', 'fact', '', 'Сравнительный метод выявляет соответствия между языками.', 'world:linguistics/230'),
  ('obj:corpus_linguistic', 2, 'fact', 'fact', '', 'Языковой корпус содержит отобранные и размеченные тексты.', 'world:linguistics/230'),
  ('obj:transcription_linguistic', 2, 'fact', 'fact', '', 'Фонетическая запись передаёт звучание речи специальными знаками.', 'world:linguistics/230'),
  ('obj:transliteration_linguistic', 2, 'fact', 'fact', '', 'Буквенная передача заменяет буквы одного письма буквами другого.', 'world:linguistics/230'),
  ('obj:language_contact_linguistic', 2, 'fact', 'fact', '', 'Языковой контакт может приводить к взаимному влиянию языков.', 'world:linguistics/230'),
  ('obj:borrowing_linguistic', 2, 'fact', 'fact', '', 'Заимствование переносит языковую единицу или модель в другой язык.', 'world:linguistics/230'),
  ('obj:semantic_shift_linguistic', 2, 'fact', 'fact', '', 'Семантическое изменение меняет значение языковой единицы.', 'world:linguistics/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:dialect_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:idiolect_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:sociolect_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:register_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:grapheme_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:syllable_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:stress_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:intonation_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:clause_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:phrase_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:field_linguistics', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:corpus_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:transcription_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:transliteration_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/230'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/230');
