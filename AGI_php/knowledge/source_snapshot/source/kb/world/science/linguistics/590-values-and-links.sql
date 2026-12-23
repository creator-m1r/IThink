-- Языкознание, задача 590: дополнительные значения и связи понятий.
-- Метка строк — source = 'world:linguistics/590'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/590';
DELETE FROM rita_essence WHERE source = 'world:linguistics/590';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/590';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_linguistics', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:descriptive_linguistics', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:theoretical_linguistics', 'can', 'act:compare', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:applied_linguistics', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:computational_linguistics', 'can', 'act:read', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:language_acquisition', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:bilingualism', 'has_part', 'obj:language', 2, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:multilingualism', 'has_part', 'obj:language', 3, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:linguistic_universal', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:language_standardization', 'used_for', 'act:write', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:language_maintenance', 'can', 'act:learn', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:linguistic_reconstruction', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:dialect_continuum', 'has_part', 'obj:dialect', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:language_ideology', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:language_attrition', 'disjoint', 'obj:language_maintenance', NULL, 2, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:method', 'disjoint', 'obj:text', NULL, 1, 'kb', 'world:linguistics/590', 'kb'),
  ('obj:science', 'disjoint', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:language_standardization', 3, 'fact', 'fact', '', 'Языковая стандартизация обычно опирается на словари, грамматики и образцы употребления.', 'world:linguistics/590'),
  ('obj:language_maintenance', 3, 'fact', 'fact', '', 'Языковое поддержание сохраняет регулярную передачу языка между поколениями.', 'world:linguistics/590'),
  ('obj:language_attrition', 3, 'fact', 'fact', '', 'Языковая утрата может затрагивать словарь, грамматику и беглость речи.', 'world:linguistics/590'),
  ('obj:linguistic_reconstruction', 3, 'fact', 'fact', '', 'Лингвистическая реконструкция не наблюдает непосредственно исчезнувший язык, а выводит его свойства из сравнительных данных.', 'world:linguistics/590'),
  ('obj:dialect_continuum', 3, 'fact', 'fact', '', 'Диалектный континуум может пересекать государственные границы.', 'world:linguistics/590'),
  ('obj:language_ideology', 3, 'fact', 'fact', '', 'Языковая идеология может поддерживать один вариант речи и осуждать другой.', 'world:linguistics/590'),
  ('obj:bilingualism', 3, 'fact', 'fact', '', 'Двуязычие не означает одинаково высокого владения обоими языками.', 'world:linguistics/590'),
  ('obj:multilingualism', 3, 'fact', 'fact', '', 'Многоязычие может распределять языки по разным ситуациям общения.', 'world:linguistics/590'),
  ('obj:historical_linguistics', 3, 'fact', 'fact', '', 'Историческое языкознание использует письменные памятники и сравнительные данные.', 'world:linguistics/590'),
  ('obj:descriptive_linguistics', 3, 'fact', 'fact', '', 'Описательное языкознание различает наблюдение языковой нормы и описание реального употребления.', 'world:linguistics/590');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:historical_linguistics', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:descriptive_linguistics', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:theoretical_linguistics', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:applied_linguistics', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:computational_linguistics', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:language_acquisition', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:bilingualism', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:multilingualism', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:linguistic_universal', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:language_standardization', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:language_maintenance', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:language_attrition', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:linguistic_reconstruction', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:dialect_continuum', 'world:linguistics/590'),
  ('dom:science.linguistics', 'obj:language_ideology', 'world:linguistics/590');
