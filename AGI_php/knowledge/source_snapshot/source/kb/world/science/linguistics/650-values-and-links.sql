-- Языкознание, задача 650: значения и связи существующих понятий.
-- Метка строк — source = 'world:linguistics/650'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/650';
DELETE FROM rita_essence WHERE source = 'world:linguistics/650';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/650';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:morphosyntax', 'has_part', 'obj:morphology', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:morphosyntax', 'has_part', 'obj:syntax', NULL, 2, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:lexical_semantics', 'has_part', 'obj:word', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:morphological_typology', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:syntactic_typology', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:language_documentation_method_linguistic', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:language_documentation_method_linguistic', 'used_for', 'act:read', NULL, 2, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:dictionary_linguistic', 'has_part', 'obj:word', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:dictionary_linguistic', 'has_part', 'obj:example', NULL, 2, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:terminology_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:discourse_linguistic', 'has_part', 'obj:conversation_linguistic', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:conversation_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:language_production_linguistic', 'can', 'act:write', NULL, 1, 'kb', 'world:linguistics/650', 'kb'),
  ('obj:language_comprehension_linguistic', 'can', 'act:read', NULL, 1, 'kb', 'world:linguistics/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:morphosyntax', 3, 'fact', 'fact', '', 'Морфосинтаксис сопоставляет форму слова с его синтаксической функцией.', 'world:linguistics/650'),
  ('obj:lexical_semantics', 3, 'fact', 'fact', '', 'Лексическая семантика рассматривает значение слова и его отношения с другими словами.', 'world:linguistics/650'),
  ('obj:markedness_linguistic', 3, 'fact', 'fact', '', 'Маркированность может выражать дополнительное значение по сравнению с нейтральной формой.', 'world:linguistics/650'),
  ('obj:morphological_typology', 3, 'fact', 'fact', '', 'Морфологическая типология сравнивает языки по строению слова.', 'world:linguistics/650'),
  ('obj:syntactic_typology', 3, 'fact', 'fact', '', 'Синтаксическая типология сравнивает способы построения предложений.', 'world:linguistics/650'),
  ('obj:phonetic_variation', 3, 'fact', 'fact', '', 'Фонетическая вариативность зависит от говорящего, стиля и позиции звука.', 'world:linguistics/650'),
  ('obj:language_proficiency', 3, 'fact', 'fact', '', 'Языковое владение включает понимание, говорение, чтение и письмо.', 'world:linguistics/650'),
  ('obj:language_documentation_method_linguistic', 3, 'fact', 'fact', '', 'Языковое документирование сохраняет записи речи, расшифровки и описания.', 'world:linguistics/650'),
  ('obj:terminology_linguistic', 3, 'fact', 'fact', '', 'Отраслевая терминология связывает специальные термины с понятиями области.', 'world:linguistics/650'),
  ('obj:dictionary_linguistic', 3, 'fact', 'fact', '', 'Лингвистический словарь описывает значения слов и их грамматические свойства.', 'world:linguistics/650'),
  ('obj:personal_name_linguistic', 3, 'fact', 'fact', '', 'Личное имя обозначает отдельного человека в сообществе.', 'world:linguistics/650'),
  ('obj:place_name_linguistic', 3, 'fact', 'fact', '', 'Географическое название обозначает отдельный географический объект.', 'world:linguistics/650'),
  ('obj:phonological_process_linguistic', 3, 'fact', 'fact', '', 'Фонологический процесс изменяет звуки в определённых позициях.', 'world:linguistics/650'),
  ('obj:semantic_change_linguistic', 3, 'fact', 'fact', '', 'Семантическое изменение меняет значение языковой единицы со временем.', 'world:linguistics/650'),
  ('obj:discourse_linguistic', 3, 'fact', 'fact', '', 'Языковой дискурс объединяет высказывания и условия их создания.', 'world:linguistics/650'),
  ('obj:conversation_linguistic', 3, 'fact', 'fact', '', 'Устный разговор строится из сменяющих друг друга реплик.', 'world:linguistics/650'),
  ('obj:language_production_linguistic', 3, 'fact', 'fact', '', 'Речевое порождение превращает замысел в устное или письменное высказывание.', 'world:linguistics/650'),
  ('obj:language_comprehension_linguistic', 3, 'fact', 'fact', '', 'Речевое понимание извлекает смысл из высказывания с учётом контекста.', 'world:linguistics/650');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:morphosyntax', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:lexical_semantics', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:markedness_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:morphological_typology', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:syntactic_typology', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:phonetic_variation', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:language_proficiency', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:language_documentation_method_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:terminology_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:dictionary_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:personal_name_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:place_name_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:phonological_process_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:semantic_change_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:discourse_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:conversation_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:language_production_linguistic', 'world:linguistics/650'),
  ('dom:science.linguistics', 'obj:language_comprehension_linguistic', 'world:linguistics/650');
