-- Языкознание, задача 710: значения и связи существующих понятий.
-- Метка строк — source = 'world:linguistics/710'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/710';
DELETE FROM rita_essence WHERE source = 'world:linguistics/710';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:auditory_phonetics_linguistic', 'used_for', 'act:describe', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:experimental_phonetics_linguistic', 'used_for', 'act:describe', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:speech_perception_linguistic', 'can', 'act:learn', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:speech_production_linguistic', 'can', 'act:write', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:speech_production_linguistic', 'used_for', 'act:describe', NULL, 2, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:prosodic_phrase_linguistic', 'has_part', 'obj:syllable', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:phonetic_segment_linguistic', 'part_of', 'obj:speech', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:syllable_rime_linguistic', 'has_part', 'obj:syllable_nucleus_linguistic', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:syllable_rime_linguistic', 'has_part', 'obj:syllable_coda_linguistic', NULL, 2, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:derivational_process_linguistic', 'used_for', 'act:describe', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:inflectional_process_linguistic', 'used_for', 'act:describe', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:language_testing_linguistic', 'can', 'act:learn', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:acoustic_phonetics_linguistic', 'disjoint', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:articulatory_phonetics_linguistic', 'disjoint', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/710', 'kb'),
  ('obj:phonetics', 'disjoint', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/710', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:auditory_phonetics_linguistic', 2, 'fact', 'fact', '', 'Перцептивная фонетика исследует восприятие звуков речи слушателем.', 'world:linguistics/710'),
  ('obj:experimental_phonetics_linguistic', 2, 'fact', 'fact', '', 'Экспериментальная фонетика проверяет свойства речи инструментальными измерениями.', 'world:linguistics/710'),
  ('obj:speech_perception_linguistic', 2, 'fact', 'fact', '', 'Речевое восприятие включает распознавание и понимание звучащей речи.', 'world:linguistics/710'),
  ('obj:speech_production_linguistic', 2, 'fact', 'fact', '', 'Речевое порождение превращает замысел в устное или письменное высказывание.', 'world:linguistics/710'),
  ('obj:prosodic_phrase_linguistic', 2, 'fact', 'fact', '', 'Просодическая фраза объединяет слова общей интонацией и ритмом.', 'world:linguistics/710'),
  ('obj:phonetic_segment_linguistic', 2, 'fact', 'fact', '', 'Фонетический сегмент выделяют как отрезок речи для анализа.', 'world:linguistics/710'),
  ('obj:syllable_onset_linguistic', 2, 'fact', 'fact', '', 'Слоговая атака предшествует ядру слога.', 'world:linguistics/710'),
  ('obj:syllable_rime_linguistic', 2, 'fact', 'fact', '', 'Слоговая римма состоит из ядра и коды.', 'world:linguistics/710'),
  ('obj:derivational_process_linguistic', 2, 'fact', 'fact', '', 'Словообразовательный процесс создаёт новую лексему или новое лексическое значение.', 'world:linguistics/710'),
  ('obj:inflectional_process_linguistic', 2, 'fact', 'fact', '', 'Словоизменительный процесс образует грамматическую форму без создания новой лексемы.', 'world:linguistics/710'),
  ('obj:language_testing_linguistic', 2, 'fact', 'fact', '', 'Языковое тестирование оценивает знания и умения человека в языке.', 'world:linguistics/710'),
  ('obj:acoustic_phonetics_linguistic', 2, 'fact', 'fact', '', 'Акустическая фонетика измеряет частоту, длительность и интенсивность звуков речи.', 'world:linguistics/710'),
  ('obj:articulatory_phonetics_linguistic', 2, 'fact', 'fact', '', 'Артикуляционная фонетика описывает работу органов речи при произнесении звуков.', 'world:linguistics/710'),
  ('obj:syllable_nucleus_linguistic', 2, 'fact', 'fact', '', 'Слоговое ядро обычно представлено гласным звуком.', 'world:linguistics/710'),
  ('obj:syllable_coda_linguistic', 2, 'fact', 'fact', '', 'Слоговая кода следует за ядром слога, если она есть.', 'world:linguistics/710');
