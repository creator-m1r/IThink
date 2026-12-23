-- Языкознание, задача 700: виды фонетики, языковые процессы и части структуры.
-- Метка строк — source = 'world:linguistics/700'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/700';
DELETE FROM rita_relation WHERE source = 'world:linguistics/700';
DELETE FROM rita_essence WHERE source = 'world:linguistics/700';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/700';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:linguistics/700';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:acoustic_phonetics_linguistic', 'object', 'фонетика', 'акустический', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:articulatory_phonetics_linguistic', 'object', 'фонетика', 'артикуляционный', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:auditory_phonetics_linguistic', 'object', 'фонетика', 'перцептивный', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:dialectometry_linguistic', 'object', 'метод', 'диалектометрический', '', 'm', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:experimental_phonetics_linguistic', 'object', 'фонетика', 'экспериментальный', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:neurolinguistics_linguistic', 'object', 'лингвистика', 'нейро', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:language_testing_linguistic', 'object', 'тестирование', 'языковое', '', 'n', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:speech_perception_linguistic', 'object', 'восприятие', 'речевое', '', 'n', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:speech_production_linguistic', 'object', 'порождение', 'речевое', '', 'n', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:prosodic_phrase_linguistic', 'object', 'фраза', 'просодический', '', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:phonetic_segment_linguistic', 'object', 'сегмент', 'фонетический', 'речь:gen_sg', 'm', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:syllable_onset_linguistic', 'object', 'атака', 'слоговая', 'слог:gen_sg', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:syllable_rime_linguistic', 'object', 'римма', 'слоговая', 'слог:gen_sg', 'f', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:derivational_process_linguistic', 'object', 'процесс', 'словообразовательный', '', 'm', 'kb', 'world:linguistics/700', 'kb', NULL),
  ('obj:inflectional_process_linguistic', 'object', 'процесс', 'словоизменительный', '', 'm', 'kb', 'world:linguistics/700', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:acoustic_phonetics_linguistic', 'is_a', 'obj:phonetics', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:articulatory_phonetics_linguistic', 'is_a', 'obj:phonetics', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:auditory_phonetics_linguistic', 'is_a', 'obj:phonetics', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:dialectometry_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:experimental_phonetics_linguistic', 'is_a', 'obj:phonetics', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:neurolinguistics_linguistic', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:language_testing_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:speech_perception_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:speech_production_linguistic', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:prosodic_phrase_linguistic', 'is_a', 'obj:phrase_linguistic', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:phonetic_segment_linguistic', 'is_a', 'obj:sound', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:syllable_onset_linguistic', 'is_a', 'obj:syllable', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:syllable_rime_linguistic', 'is_a', 'obj:syllable', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:derivational_process_linguistic', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:inflectional_process_linguistic', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:phonetic_segment_linguistic', 'part_of', 'obj:syllable', NULL, 3, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:prosodic_phrase_linguistic', 'has_part', 'obj:syllable', NULL, 4, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:language_testing_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/700', 'kb'),
  ('obj:derivational_process_linguistic', 'used_for', 'act:describe', NULL, 2, 'kb', 'world:linguistics/700', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:acoustic_phonetics_linguistic', 1, 'essential', 'is_a', 'obj:phonetics', 'Акустическая фонетика — раздел фонетики, изучающий физические свойства звуков речи.', 'world:linguistics/700'),
  ('obj:articulatory_phonetics_linguistic', 1, 'essential', 'is_a', 'obj:phonetics', 'Артикуляционная фонетика — раздел фонетики, изучающий образование звуков органами речи.', 'world:linguistics/700'),
  ('obj:auditory_phonetics_linguistic', 1, 'essential', 'is_a', 'obj:phonetics', 'Перцептивная фонетика — раздел фонетики, изучающий восприятие звуков речи слушателем.', 'world:linguistics/700'),
  ('obj:dialectometry_linguistic', 1, 'essential', 'is_a', 'obj:dialectology_linguistic', 'Диалектометрия — метод диалектологии, количественно сравнивающий различия между языковыми разновидностями.', 'world:linguistics/700'),
  ('obj:experimental_phonetics_linguistic', 1, 'essential', 'is_a', 'obj:phonetics', 'Экспериментальная фонетика — раздел фонетики, проверяющий свойства речи инструментальными измерениями.', 'world:linguistics/700'),
  ('obj:neurolinguistics_linguistic', 1, 'essential', 'is_a', 'obj:science', 'Нейролингвистика — раздел науки, изучающий связь языка с работой нервной системы.', 'world:linguistics/700'),
  ('obj:language_testing_linguistic', 1, 'essential', 'is_a', 'obj:method', 'Языковое тестирование — метод оценки знаний и умений человека в языке.', 'world:linguistics/700'),
  ('obj:speech_perception_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'Речевое восприятие — явление распознавания и понимания звучащей речи слушателем.', 'world:linguistics/700'),
  ('obj:speech_production_linguistic', 1, 'essential', 'is_a', 'obj:process', 'Речевое порождение — процесс планирования и выражения высказывания говорящим.', 'world:linguistics/700'),
  ('obj:prosodic_phrase_linguistic', 1, 'essential', 'is_a', 'obj:phrase_linguistic', 'Просодическая фраза — фраза, объединённая интонацией и ритмической организацией.', 'world:linguistics/700'),
  ('obj:phonetic_segment_linguistic', 1, 'essential', 'is_a', 'obj:sound', 'Фонетический сегмент — звук или отрезок речи, выделяемый для фонетического анализа.', 'world:linguistics/700'),
  ('obj:syllable_onset_linguistic', 1, 'essential', 'is_a', 'obj:syllable', 'Слоговая атака — начальная часть слога перед его ядром.', 'world:linguistics/700'),
  ('obj:syllable_rime_linguistic', 1, 'essential', 'is_a', 'obj:syllable', 'Слоговая римма — часть слога, включающая ядро и коду.', 'world:linguistics/700'),
  ('obj:derivational_process_linguistic', 1, 'essential', 'is_a', 'obj:process', 'Словообразовательный процесс — процесс создания нового слова или нового лексического значения.', 'world:linguistics/700'),
  ('obj:inflectional_process_linguistic', 1, 'essential', 'is_a', 'obj:process', 'Словоизменительный процесс — процесс образования грамматической формы слова без создания новой лексемы.', 'world:linguistics/700');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:acoustic_phonetics_linguistic', 2, 'fact', 'fact', '', 'Акустическая фонетика измеряет частоту, длительность и интенсивность звуков речи.', 'world:linguistics/700'),
  ('obj:articulatory_phonetics_linguistic', 2, 'fact', 'fact', '', 'Артикуляционная фонетика описывает работу органов речи при произнесении звуков.', 'world:linguistics/700'),
  ('obj:dialectometry_linguistic', 2, 'fact', 'fact', '', 'Диалектометрия использует количественные показатели сходства и различия.', 'world:linguistics/700'),
  ('obj:neurolinguistics_linguistic', 2, 'fact', 'fact', '', 'Нейролингвистика изучает языковые нарушения при поражении нервной системы.', 'world:linguistics/700'),
  ('obj:syllable_rime_linguistic', 2, 'fact', 'fact', '', 'Слоговая римма состоит из ядра и коды.', 'world:linguistics/700'),
  ('obj:derivational_process_linguistic', 2, 'fact', 'fact', '', 'Словообразовательный процесс может использовать аффиксацию или сложение основ.', 'world:linguistics/700');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:acoustic_phonetics_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:articulatory_phonetics_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:auditory_phonetics_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:dialectometry_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:experimental_phonetics_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:neurolinguistics_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:language_testing_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:speech_perception_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:speech_production_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:prosodic_phrase_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:phonetic_segment_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:syllable_onset_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:syllable_rime_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:derivational_process_linguistic', 'world:linguistics/700'),
  ('dom:science.linguistics', 'obj:inflectional_process_linguistic', 'world:linguistics/700');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('диалектометрия', 'nom_sg_f', 'диалектометрия', 'world:linguistics/700');
