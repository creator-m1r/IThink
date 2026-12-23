-- Языкознание, задача 290: дополнительные значения и связи типов языковых единиц.
-- Метка строк — source = 'world:linguistics/290'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/290';
DELETE FROM rita_essence WHERE source = 'world:linguistics/290';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/290';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:allomorph_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:free_morpheme_linguistic', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:bound_morpheme_linguistic', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:derivational_affix_linguistic', 'used_for', 'act:write', NULL, 3, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:inflectional_affix_linguistic', 'used_for', 'act:write', NULL, 4, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:labial_consonant_linguistic', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:alveolar_consonant_linguistic', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:voiced_consonant_linguistic', 'used_for', 'act:learn', NULL, 5, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:voiceless_consonant_linguistic', 'used_for', 'act:learn', NULL, 6, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:front_vowel_linguistic', 'used_for', 'act:learn', NULL, 7, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:back_vowel_linguistic', 'used_for', 'act:learn', NULL, 8, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:relative_clause_linguistic', 'used_for', 'act:write', NULL, 5, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:interrogative_sentence_linguistic', 'used_for', 'act:talk', NULL, 6, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:imperative_sentence_linguistic', 'used_for', 'act:talk', NULL, 7, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:declarative_sentence_linguistic', 'used_for', 'act:write', NULL, 8, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:coordination_linguistic', 'used_for', 'act:write', NULL, 9, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:subordination_linguistic', 'used_for', 'act:write', NULL, 10, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:phonetic_transcription_linguistic', 'used_for', 'act:learn', NULL, 9, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:word', 'made_of', 'obj:morpheme', NULL, 3, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:sentence', 'made_of', 'obj:word', NULL, 4, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:phonetic_transcription_linguistic', 'made_of', 'obj:sign', NULL, 1, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:derivational_affix_linguistic', 'disjoint', 'obj:inflectional_affix_linguistic', NULL, 1, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:voiced_consonant_linguistic', 'disjoint', 'obj:voiceless_consonant_linguistic', NULL, 1, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:front_vowel_linguistic', 'disjoint', 'obj:back_vowel_linguistic', NULL, 1, 'kb', 'world:linguistics/290', 'kb'),
  ('obj:coordination_linguistic', 'disjoint', 'obj:subordination_linguistic', NULL, 1, 'kb', 'world:linguistics/290', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:allomorph_linguistic', 2, 'fact', 'fact', '', 'Алломорфы одной морфемы имеют разные формы и сходную грамматическую или лексическую функцию.', 'world:linguistics/290'),
  ('obj:labial_consonant_linguistic', 2, 'fact', 'fact', '', 'Губной согласный образуется при сближении или смыкании губ.', 'world:linguistics/290'),
  ('obj:alveolar_consonant_linguistic', 2, 'fact', 'fact', '', 'Альвеолярный согласный образуется при участии области альвеол.', 'world:linguistics/290'),
  ('obj:front_vowel_linguistic', 2, 'fact', 'fact', '', 'Передний гласный произносится при продвижении языка вперёд.', 'world:linguistics/290'),
  ('obj:back_vowel_linguistic', 2, 'fact', 'fact', '', 'Задний гласный произносится при продвижении языка назад.', 'world:linguistics/290'),
  ('obj:declarative_sentence_linguistic', 2, 'fact', 'fact', '', 'Повествовательное предложение обычно сообщает о событии, предмете или признаке.', 'world:linguistics/290'),
  ('obj:phonetic_transcription_linguistic', 3, 'fact', 'fact', '', 'Фонетическая запись может передавать звуки и ударение произнесённого слова.', 'world:linguistics/290'),
  ('obj:relative_clause_linguistic', 3, 'fact', 'fact', '', 'Относительная часть предложения обычно относится к существительному или местоимению.', 'world:linguistics/290'),
  ('obj:interrogative_sentence_linguistic', 3, 'fact', 'fact', '', 'Вопросительное предложение может иметь вопросительную интонацию или вопросительное слово.', 'world:linguistics/290'),
  ('obj:imperative_sentence_linguistic', 3, 'fact', 'fact', '', 'Побудительное предложение направлено на изменение поведения адресата.', 'world:linguistics/290'),
  ('obj:voiced_consonant_linguistic', 3, 'fact', 'fact', '', 'Звонкость согласного связана с вибрацией голосовых складок.', 'world:linguistics/290'),
  ('obj:voiceless_consonant_linguistic', 3, 'fact', 'fact', '', 'Глухой согласный произносится без вибрации голосовых складок.', 'world:linguistics/290');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:allomorph_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:free_morpheme_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:bound_morpheme_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:derivational_affix_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:inflectional_affix_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:labial_consonant_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:alveolar_consonant_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:front_vowel_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:back_vowel_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:declarative_sentence_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:coordination_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:subordination_linguistic', 'world:linguistics/290'),
  ('dom:science.linguistics', 'obj:phonetic_transcription_linguistic', 'world:linguistics/290');
