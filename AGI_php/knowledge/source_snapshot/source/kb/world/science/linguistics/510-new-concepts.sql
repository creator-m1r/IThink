-- Языкознание, задача 510: новые понятия и связи.
-- Метка строк — source = 'world:linguistics/510'.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; SIL Glossary of Linguistic Terms.

DELETE FROM rita_concept WHERE source = 'world:linguistics/510';
DELETE FROM rita_relation WHERE source = 'world:linguistics/510';
DELETE FROM rita_essence WHERE source = 'world:linguistics/510';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/510';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:phonological_process', 'object', 'процесс', 'фонологический', 'явление:gen_sg', 'm', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:phonotactic_constraint', 'object', 'ограничение', 'фонологический', 'правило:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:prosodic_word', 'object', 'слово', 'просодический', 'единица:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:grammatical_agreement', 'object', 'согласование', 'грамматический', 'процесс:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:valency_linguistic', 'object', 'валентность', 'глагольный', 'свойство:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:argument_structure_linguistic', 'object', 'структура', 'аргументная', 'модель:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:information_structure_linguistic', 'object', 'структура', 'информационная', 'модель:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:speech_community_linguistic', 'object', 'сообщество', 'речевое', 'группа:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:corpus_annotation_linguistic', 'object', 'разметка', 'корпусная', 'процесс:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:lemma_linguistic', 'object', 'лемма', '', 'единица:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:token_linguistic', 'object', 'словоупотребление', '', 'единица:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:linguistic_fieldwork', 'object', 'исследование', 'полевой лингвистический', 'метод:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:elicitation_linguistic', 'object', 'выявление', 'языковой', 'метод:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:language_revitalization_linguistic', 'object', 'возрождение', 'языковой', 'деятельность:gen_sg', 'n', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:linguistic_landscape', 'object', 'ландшафт', 'языковой', 'явление:gen_sg', 'm', 'kb', 'world:linguistics/510', 'kb', NULL),
  ('obj:linguistic_annotation', 'object', 'аннотация', 'лингвистический', 'описание:gen_sg', 'f', 'kb', 'world:linguistics/510', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:phonological_process', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:phonotactic_constraint', 'is_a', 'obj:phonological_rule', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:prosodic_word', 'is_a', 'obj:word', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:grammatical_agreement', 'is_a', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:valency_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:argument_structure_linguistic', 'is_a', 'obj:syntax', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:information_structure_linguistic', 'is_a', 'obj:syntax', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:speech_community_linguistic', 'is_a', 'obj:society', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:corpus_annotation_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:lemma_linguistic', 'is_a', 'obj:language_unit', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:token_linguistic', 'is_a', 'obj:language_unit', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:linguistic_fieldwork', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:elicitation_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:language_revitalization_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:linguistic_landscape', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/510', 'kb'),
  ('obj:linguistic_annotation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/510', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:phonological_process', 1, 'essential', 'is_a', 'obj:phenomenon', 'Фонологический процесс явления — языковое явление, систематически изменяющее звуки или фонемы в определённых условиях.', 'world:linguistics/510'),
  ('obj:phonotactic_constraint', 1, 'essential', 'is_a', 'obj:phonological_rule', 'Фонологическое ограничение правила — правило, определяющее допустимые сочетания звуков в языке.', 'world:linguistics/510'),
  ('obj:prosodic_word', 1, 'essential', 'is_a', 'obj:word', 'Просодическое слово единицы — единица речи, объединённая одним просодическим оформлением.', 'world:linguistics/510'),
  ('obj:grammatical_agreement', 1, 'essential', 'is_a', 'obj:grammar', 'Грамматическое согласование процесса — зависимость формы одного слова от грамматических признаков другого слова.', 'world:linguistics/510'),
  ('obj:valency_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'Глагольная валентность свойства — свойство глагола определять число и тип зависимых участников ситуации.', 'world:linguistics/510'),
  ('obj:argument_structure_linguistic', 1, 'essential', 'is_a', 'obj:syntax', 'Аргументная структура модели — модель участников, необходимых или допустимых для предиката.', 'world:linguistics/510'),
  ('obj:information_structure_linguistic', 1, 'essential', 'is_a', 'obj:syntax', 'Информационная структура модели — организация высказывания по известной и новой для собеседника информации.', 'world:linguistics/510'),
  ('obj:speech_community_linguistic', 1, 'essential', 'is_a', 'obj:society', 'Речевое сообщество группы — группа людей, объединённая общими нормами и практиками использования языка.', 'world:linguistics/510'),
  ('obj:corpus_annotation_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'Корпусная разметка процесса — нанесение на тексты корпуса сведений о языковых свойствах их частей.', 'world:linguistics/510'),
  ('obj:lemma_linguistic', 1, 'essential', 'is_a', 'obj:language_unit', 'Лемма единицы — словарная форма, представляющая набор форм одного слова.', 'world:linguistics/510'),
  ('obj:token_linguistic', 1, 'essential', 'is_a', 'obj:language_unit', 'Словоупотребление единицы — отдельное вхождение языковой единицы в конкретный текст.', 'world:linguistics/510'),
  ('obj:linguistic_fieldwork', 1, 'essential', 'is_a', 'obj:method', 'Полевое лингвистическое исследование метода — метод изучения языка по данным, собранным непосредственно у его носителей.', 'world:linguistics/510'),
  ('obj:elicitation_linguistic', 1, 'essential', 'is_a', 'obj:method', 'Языковое выявление метода — метод получения языковых данных через целенаправленные вопросы и задания носителю.', 'world:linguistics/510'),
  ('obj:language_revitalization_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'Языковое возрождение деятельности — деятельность по восстановлению передачи и использования языка.', 'world:linguistics/510'),
  ('obj:linguistic_landscape', 1, 'essential', 'is_a', 'obj:phenomenon', 'Языковой ландшафт явления — совокупность видимых языковых знаков в общественном пространстве.', 'world:linguistics/510'),
  ('obj:linguistic_annotation', 1, 'essential', 'is_a', 'obj:activity', 'Лингвистическая аннотация описания — описание языковых свойств текста или его фрагмента.', 'world:linguistics/510');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:phonological_process', 2, 'fact', 'fact', '', 'Фонологические процессы могут зависеть от соседних звуков и положения в слове.', 'world:linguistics/510'),
  ('obj:phonotactic_constraint', 2, 'fact', 'fact', '', 'Фонологические ограничения различаются между языками.', 'world:linguistics/510'),
  ('obj:prosodic_word', 2, 'fact', 'fact', '', 'Просодическое слово может включать несколько орфографических слов.', 'world:linguistics/510'),
  ('obj:grammatical_agreement', 2, 'fact', 'fact', '', 'Согласование может учитывать род, число, падеж или лицо.', 'world:linguistics/510'),
  ('obj:valency_linguistic', 2, 'fact', 'fact', '', 'Валентность бывает нулевой, одноактантной и многоактантной.', 'world:linguistics/510'),
  ('obj:argument_structure_linguistic', 2, 'fact', 'fact', '', 'Аргументная структура отличается от поверхностного порядка слов.', 'world:linguistics/510'),
  ('obj:information_structure_linguistic', 2, 'fact', 'fact', '', 'Информационная структура может выражаться порядком слов и интонацией.', 'world:linguistics/510'),
  ('obj:speech_community_linguistic', 2, 'fact', 'fact', '', 'Одно лицо может принадлежать нескольким речевым сообществам.', 'world:linguistics/510'),
  ('obj:corpus_annotation_linguistic', 2, 'fact', 'fact', '', 'Корпусная разметка бывает ручной, автоматической или смешанной.', 'world:linguistics/510'),
  ('obj:lemma_linguistic', 2, 'fact', 'fact', '', 'Лемма обычно служит ключом для группировки словоформ в словаре.', 'world:linguistics/510'),
  ('obj:token_linguistic', 2, 'fact', 'fact', '', 'Частотность словоупотреблений подсчитывают по конкретному корпусу.', 'world:linguistics/510'),
  ('obj:linguistic_fieldwork', 2, 'fact', 'fact', '', 'Полевое исследование может включать аудиозапись, транскрипцию и проверку данных.', 'world:linguistics/510'),
  ('obj:elicitation_linguistic', 2, 'fact', 'fact', '', 'Задания для выявления должны учитывать контекст употребления языковой формы.', 'world:linguistics/510'),
  ('obj:language_revitalization_linguistic', 2, 'fact', 'fact', '', 'Языковое возрождение поддерживает обучение языку и его использование в разных сферах.', 'world:linguistics/510'),
  ('obj:linguistic_landscape', 2, 'fact', 'fact', '', 'Языковой ландшафт отражает распределение языков и их общественную видимость.', 'world:linguistics/510'),
  ('obj:linguistic_annotation', 2, 'fact', 'fact', '', 'Лингвистическая аннотация может описывать морфологию, синтаксис или семантику.', 'world:linguistics/510');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:phonological_process', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:phonotactic_constraint', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:prosodic_word', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:grammatical_agreement', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:valency_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:argument_structure_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:information_structure_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:speech_community_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:corpus_annotation_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:lemma_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:token_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:linguistic_fieldwork', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:elicitation_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:language_revitalization_linguistic', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:linguistic_landscape', 'world:linguistics/510'),
  ('dom:science.linguistics', 'obj:linguistic_annotation', 'world:linguistics/510');
