-- Языкознание, задача 530: значения и связи существующих понятий.
-- Метка строк — source = 'world:linguistics/530'.
-- Источники: Большая российская энциклопедия; Cambridge Dictionary of Linguistics; SIL Glossary of Linguistic Terms.

DELETE FROM rita_relation WHERE source = 'world:linguistics/530';
DELETE FROM rita_essence WHERE source = 'world:linguistics/530';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/530';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:allophone_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:phonotactics_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:clitic_linguistic', 'part_of', 'obj:word', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:compound_word_linguistic', 'has_part', 'obj:morpheme', 2, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:compound_word_linguistic', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:semantic_role_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:etymology_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:orthography_linguistic', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:morphological_analysis_linguistic', 'has_part', 'obj:morpheme', NULL, 2, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:morphological_analysis_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:syntactic_tree_linguistic', 'has_part', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:syntactic_tree_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:interlinear_gloss_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:language_survey_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:linguistic_atlas', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:speech_corpus_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:pragmatic_inference_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/530', 'kb'),
  ('obj:phonology', 'disjoint', 'obj:syntax', NULL, 1, 'kb', 'world:linguistics/530', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:allophone_linguistic', 3, 'fact', 'fact', '', 'Аллофон произносится в определённом фонетическом окружении.', 'world:linguistics/530'),
  ('obj:phonotactics_linguistic', 3, 'fact', 'fact', '', 'Фонотактика описывает допустимые последовательности звуков.', 'world:linguistics/530'),
  ('obj:clitic_linguistic', 3, 'fact', 'fact', '', 'Клитика зависит от соседнего слова в произношении и ударении.', 'world:linguistics/530'),
  ('obj:compound_word_linguistic', 3, 'fact', 'fact', '', 'Сложное слово может иметь несколько корней.', 'world:linguistics/530'),
  ('obj:semantic_role_linguistic', 3, 'fact', 'fact', '', 'Семантические роли описывают участников ситуации.', 'world:linguistics/530'),
  ('obj:etymology_linguistic', 3, 'fact', 'fact', '', 'Этимологию слова устанавливают по его историческим соответствиям.', 'world:linguistics/530'),
  ('obj:orthography_linguistic', 3, 'fact', 'fact', '', 'Орфографическое правило задаёт нормативное написание.', 'world:linguistics/530'),
  ('obj:morphological_analysis_linguistic', 3, 'fact', 'fact', '', 'Морфологический анализ выделяет морфемы и грамматические признаки.', 'world:linguistics/530'),
  ('obj:syntactic_tree_linguistic', 3, 'fact', 'fact', '', 'Синтаксическое дерево представляет отношения между частями предложения.', 'world:linguistics/530'),
  ('obj:interlinear_gloss_linguistic', 3, 'fact', 'fact', '', 'Межстрочная глосса располагает пояснение рядом с языковой формой.', 'world:linguistics/530'),
  ('obj:language_survey_linguistic', 3, 'fact', 'fact', '', 'Языковое обследование собирает сведения о речи носителей.', 'world:linguistics/530'),
  ('obj:language_family_linguistic', 3, 'fact', 'fact', '', 'Языки одной семьи имеют общего исторического предка.', 'world:linguistics/530'),
  ('obj:linguistic_atlas', 3, 'fact', 'fact', '', 'Лингвистический атлас показывает распределение признаков по территории.', 'world:linguistics/530'),
  ('obj:speech_corpus_linguistic', 3, 'fact', 'fact', '', 'Речевой корпус содержит записи естественной устной речи.', 'world:linguistics/530'),
  ('obj:pragmatic_inference_linguistic', 3, 'fact', 'fact', '', 'Прагматический вывод учитывает ситуацию общения.', 'world:linguistics/530');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:allophone_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:phonotactics_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:clitic_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:compound_word_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:semantic_role_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:etymology_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:orthography_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:morphological_analysis_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:syntactic_tree_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:interlinear_gloss_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:language_survey_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:language_family_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:linguistic_atlas', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:speech_corpus_linguistic', 'world:linguistics/530'),
  ('dom:science.linguistics', 'obj:pragmatic_inference_linguistic', 'world:linguistics/530');
