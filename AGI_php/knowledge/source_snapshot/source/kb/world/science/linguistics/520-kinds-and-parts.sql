-- Языкознание, задача 520: виды и части.
-- Метка строк — source = 'world:linguistics/520'.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; SIL Glossary of Linguistic Terms.

DELETE FROM rita_concept WHERE source = 'world:linguistics/520';
DELETE FROM rita_relation WHERE source = 'world:linguistics/520';
DELETE FROM rita_essence WHERE source = 'world:linguistics/520';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:allophone_linguistic', 'object', 'вариант', 'позиционный звуковой', 'фонема:gen_sg', 'm', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:phonotactics_linguistic', 'object', 'фонология', 'сочетательная', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:clitic_linguistic', 'object', 'частица', 'клитическая', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:compound_word_linguistic', 'object', 'слово', 'сложное', '', 'n', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:semantic_role_linguistic', 'object', 'роль', 'семантическая', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:etymology_linguistic', 'object', 'этимология', '', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:orthography_linguistic', 'object', 'орфография', '', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:morphological_analysis_linguistic', 'object', 'анализ', 'морфологический', '', 'm', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:syntactic_tree_linguistic', 'object', 'дерево', 'синтаксический', '', 'n', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:interlinear_gloss_linguistic', 'object', 'глосса', 'межстрочная', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:language_survey_linguistic', 'object', 'обследование', 'языковое', '', 'n', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:language_family_linguistic', 'object', 'семья', 'языковая', '', 'f', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:linguistic_atlas', 'object', 'атлас', 'лингвистический', '', 'm', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:speech_corpus_linguistic', 'object', 'корпус', 'речевой', '', 'm', 'kb', 'world:linguistics/520', 'kb', NULL),
  ('obj:pragmatic_inference_linguistic', 'object', 'вывод', 'прагматический', '', 'm', 'kb', 'world:linguistics/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:allophone_linguistic', 'is_a', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:phonotactics_linguistic', 'is_a', 'obj:phonology', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:clitic_linguistic', 'is_a', 'obj:language_unit', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:compound_word_linguistic', 'is_a', 'obj:word', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:semantic_role_linguistic', 'is_a', 'obj:meaning', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:etymology_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:orthography_linguistic', 'is_a', 'obj:writing', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:morphological_analysis_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:syntactic_tree_linguistic', 'is_a', 'obj:syntax', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:interlinear_gloss_linguistic', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:language_survey_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:language_family_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:linguistic_atlas', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:speech_corpus_linguistic', 'is_a', 'obj:corpus_linguistic', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:pragmatic_inference_linguistic', 'is_a', 'obj:inference', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:word', 'has_part', 'obj:clitic_linguistic', NULL, 2, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:orthography_linguistic', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:morphological_analysis_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/520', 'kb'),
  ('obj:linguistic_atlas', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:allophone_linguistic', 1, 'essential', 'is_a', 'obj:phoneme', 'Позиционный звуковой вариант фонемы — вариант фонемы, зависящий от положения или звукового окружения.', 'world:linguistics/520'),
  ('obj:phonotactics_linguistic', 1, 'essential', 'is_a', 'obj:phonology', 'Сочетательная фонология — раздел фонологии, изучающий допустимые сочетания звуков в языке.', 'world:linguistics/520'),
  ('obj:clitic_linguistic', 1, 'essential', 'is_a', 'obj:language_unit', 'Клитическая частица — языковая единица, примыкающая к соседнему слову и не имеющая собственного ударения.', 'world:linguistics/520'),
  ('obj:compound_word_linguistic', 1, 'essential', 'is_a', 'obj:word', 'Сложное слово — слово, образованное соединением двух или более основ.', 'world:linguistics/520'),
  ('obj:semantic_role_linguistic', 1, 'essential', 'is_a', 'obj:meaning', 'Семантическая роль — значение, показывающее отношение участника к ситуации, обозначенной предикатом.', 'world:linguistics/520'),
  ('obj:etymology_linguistic', 1, 'essential', 'is_a', 'obj:method', 'Этимология — раздел языкознания, изучающий происхождение и историю слов.', 'world:linguistics/520'),
  ('obj:orthography_linguistic', 1, 'essential', 'is_a', 'obj:writing', 'Орфография — система правил написания языковых единиц.', 'world:linguistics/520'),
  ('obj:morphological_analysis_linguistic', 1, 'essential', 'is_a', 'obj:method', 'Морфологический анализ — метод определения грамматических свойств и состава словоформы.', 'world:linguistics/520'),
  ('obj:syntactic_tree_linguistic', 1, 'essential', 'is_a', 'obj:syntax', 'Синтаксическое дерево — схема, показывающая иерархическую структуру предложения.', 'world:linguistics/520'),
  ('obj:interlinear_gloss_linguistic', 1, 'essential', 'is_a', 'obj:text', 'Межстрочная глосса — пояснительная запись, расположенная рядом с исходной языковой формой.', 'world:linguistics/520'),
  ('obj:language_survey_linguistic', 1, 'essential', 'is_a', 'obj:method', 'Языковое обследование — метод систематического сбора сведений о языке и его носителях.', 'world:linguistics/520'),
  ('obj:language_family_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Языковая семья — группа языков, происходящих от общего предка.', 'world:linguistics/520'),
  ('obj:linguistic_atlas', 1, 'essential', 'is_a', 'obj:document', 'Лингвистический атлас — документ с картами распределения языковых признаков.', 'world:linguistics/520'),
  ('obj:speech_corpus_linguistic', 1, 'essential', 'is_a', 'obj:corpus_linguistic', 'Речевой корпус — корпус, содержащий записи и расшифровки звучащей речи.', 'world:linguistics/520'),
  ('obj:pragmatic_inference_linguistic', 1, 'essential', 'is_a', 'obj:inference', 'Прагматический вывод — вывод о смысле высказывания с учётом ситуации общения.', 'world:linguistics/520'),
  ('obj:allophone_linguistic', 2, 'fact', 'fact', '', 'Аллофоны одной фонемы не образуют отдельного смыслового противопоставления.', 'world:linguistics/520'),
  ('obj:phonotactics_linguistic', 2, 'fact', 'fact', '', 'Фонологические ограничения различаются между языками.', 'world:linguistics/520'),
  ('obj:clitic_linguistic', 2, 'fact', 'fact', '', 'Клитика может примыкать к слову слева или справа.', 'world:linguistics/520'),
  ('obj:compound_word_linguistic', 2, 'fact', 'fact', '', 'Сложные слова могут сохранять несколько корней.', 'world:linguistics/520'),
  ('obj:semantic_role_linguistic', 2, 'fact', 'fact', '', 'Семантическая роль не равна грамматическому падежу.', 'world:linguistics/520'),
  ('obj:etymology_linguistic', 2, 'fact', 'fact', '', 'Этимология использует сведения о родственных языках и исторических формах.', 'world:linguistics/520'),
  ('obj:orthography_linguistic', 2, 'fact', 'fact', '', 'Орфография может устанавливать написание, не совпадающее с произношением.', 'world:linguistics/520'),
  ('obj:morphological_analysis_linguistic', 2, 'fact', 'fact', '', 'Морфологический анализ может определять часть речи, грамматические признаки и морфемы.', 'world:linguistics/520'),
  ('obj:syntactic_tree_linguistic', 2, 'fact', 'fact', '', 'Синтаксическое дерево показывает зависимость частей предложения.', 'world:linguistics/520'),
  ('obj:interlinear_gloss_linguistic', 2, 'fact', 'fact', '', 'Межстрочная глосса помогает сопоставлять форму и значение языковых единиц.', 'world:linguistics/520'),
  ('obj:language_survey_linguistic', 2, 'fact', 'fact', '', 'Языковое обследование может включать опрос носителей и анализ текстов.', 'world:linguistics/520'),
  ('obj:language_family_linguistic', 2, 'fact', 'fact', '', 'Родство языков устанавливают по систематическим соответствиям.', 'world:linguistics/520'),
  ('obj:linguistic_atlas', 2, 'fact', 'fact', '', 'Лингвистический атлас может показывать диалектное распределение признака.', 'world:linguistics/520'),
  ('obj:speech_corpus_linguistic', 2, 'fact', 'fact', '', 'Речевой корпус может содержать сведения о говорящем и ситуации записи.', 'world:linguistics/520'),
  ('obj:pragmatic_inference_linguistic', 2, 'fact', 'fact', '', 'Прагматический вывод зависит от контекста и общих знаний участников общения.', 'world:linguistics/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:allophone_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:phonotactics_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:clitic_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:compound_word_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:semantic_role_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:etymology_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:orthography_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:morphological_analysis_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:syntactic_tree_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:interlinear_gloss_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:language_survey_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:language_family_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:linguistic_atlas', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:speech_corpus_linguistic', 'world:linguistics/520'),
  ('dom:science.linguistics', 'obj:pragmatic_inference_linguistic', 'world:linguistics/520');
