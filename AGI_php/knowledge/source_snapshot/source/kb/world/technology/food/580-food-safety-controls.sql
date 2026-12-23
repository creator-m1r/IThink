-- Новые понятия управления безопасностью пищевого производства.
-- Метка строк — source = 'world:food/580'.

DELETE FROM rita_concept WHERE source = 'world:food/580';
DELETE FROM rita_relation WHERE source = 'world:food/580';
DELETE FROM rita_essence WHERE source = 'world:food/580';
DELETE FROM rita_domain_member WHERE source = 'world:food/580';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_contamination', 'object', 'загрязнение', 'пищевой', '', 'n', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_microbiological_hazard', 'object', 'опасность', 'микробиологический пищевой', '', 'f', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_allergenic_hazard', 'object', 'опасность', 'аллергенный пищевой', '', 'f', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_cross_contamination', 'object', 'загрязнение', 'перекрёстный пищевой', '', 'n', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_foreign_body', 'object', 'тело', 'посторонний пищевой', '', 'n', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_haccp', 'object', 'система', 'анализа опасностей пищевая', '', 'f', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_critical_limit', 'object', 'предел', 'критический пищевой', '', 'm', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_monitoring', 'object', 'мониторинг', 'пищевой', '', 'm', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_corrective_action', 'object', 'действие', 'корректирующий пищевой', '', 'n', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_sanitation', 'object', 'санитария', 'пищевая', '', 'f', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_pest_control', 'object', 'контроль', 'вредитель пищевой', '', 'm', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_temperature_control', 'object', 'контроль', 'температурный пищевой', '', 'm', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_product_specification', 'object', 'спецификация', 'продуктовый пищевой', '', 'f', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_supplier_approval', 'object', 'одобрение', 'поставочный пищевой', '', 'n', 'kb', 'world:food/580', 'kb', NULL),
  ('obj:food_batch_record', 'object', 'запись', 'партийный пищевой', '', 'f', 'kb', 'world:food/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_contamination', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_microbiological_hazard', 'is_a', 'obj:food_hazard', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_allergenic_hazard', 'is_a', 'obj:food_hazard', NULL, 2, 'kb', 'world:food/580', 'kb'),
  ('obj:food_cross_contamination', 'is_a', 'obj:food_contamination', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_foreign_body', 'is_a', 'obj:food_hazard', NULL, 3, 'kb', 'world:food/580', 'kb'),
  ('obj:food_haccp', 'is_a', 'obj:system', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_critical_limit', 'is_a', 'obj:limit', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_monitoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_corrective_action', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:food/580', 'kb'),
  ('obj:food_sanitation', 'is_a', 'obj:hygiene', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_pest_control', 'is_a', 'obj:activity', NULL, 3, 'kb', 'world:food/580', 'kb'),
  ('obj:food_temperature_control', 'is_a', 'obj:activity', NULL, 4, 'kb', 'world:food/580', 'kb'),
  ('obj:food_product_specification', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_supplier_approval', 'is_a', 'obj:activity', NULL, 5, 'kb', 'world:food/580', 'kb'),
  ('obj:food_batch_record', 'is_a', 'obj:document', NULL, 2, 'kb', 'world:food/580', 'kb'),
  ('obj:food_haccp', 'has_part', 'obj:food_critical_limit', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_haccp', 'has_part', 'obj:food_monitoring', NULL, 2, 'kb', 'world:food/580', 'kb'),
  ('obj:food_monitoring', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_temperature_control', 'used_for', 'act:control', NULL, 1, 'kb', 'world:food/580', 'kb'),
  ('obj:food_sanitation', 'used_for', 'act:clean', NULL, 1, 'kb', 'world:food/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_contamination', 1, 'essential', 'is_a', 'obj:food', 'пищевое загрязнение — пища с нежелательным веществом, микроорганизмом или посторонним предметом', 'world:food/580'),
  ('obj:food_microbiological_hazard', 1, 'essential', 'is_a', 'obj:food_hazard', 'микробиологическая пищевая опасность — опасность, связанная с болезнетворным или портящим микроорганизмом', 'world:food/580'),
  ('obj:food_allergenic_hazard', 1, 'essential', 'is_a', 'obj:food_hazard', 'аллергенная пищевая опасность — опасность, связанная с присутствием аллергена в продукте', 'world:food/580'),
  ('obj:food_cross_contamination', 1, 'essential', 'is_a', 'obj:food_contamination', 'перекрёстное пищевое загрязнение — перенос опасного вещества или микроорганизма с одного объекта на другой', 'world:food/580'),
  ('obj:food_foreign_body', 1, 'essential', 'is_a', 'obj:food_hazard', 'постороннее пищевое тело — твёрдый предмет в продукте, не предусмотренный его составом', 'world:food/580'),
  ('obj:food_haccp', 1, 'essential', 'is_a', 'obj:system', 'анализа опасностей пищевая система — система предупреждения опасностей через контроль важных этапов производства', 'world:food/580'),
  ('obj:food_critical_limit', 1, 'essential', 'is_a', 'obj:limit', 'критический пищевой предел — измеряемое значение, отделяющее приемлемое состояние процесса от неприемлемого', 'world:food/580'),
  ('obj:food_monitoring', 1, 'essential', 'is_a', 'obj:activity', 'пищевой мониторинг — регулярное наблюдение и измерение показателя процесса или продукта', 'world:food/580'),
  ('obj:food_corrective_action', 1, 'essential', 'is_a', 'obj:activity', 'корректирующее пищевое действие — действие по устранению причины отклонения и его последствий', 'world:food/580'),
  ('obj:food_sanitation', 1, 'essential', 'is_a', 'obj:hygiene', 'пищевая санитария — совокупность условий и действий, поддерживающих гигиену пищевого производства', 'world:food/580'),
  ('obj:food_pest_control', 1, 'essential', 'is_a', 'obj:activity', 'вредитель пищевой контроль — действия по предупреждению и устранению присутствия вредителей на производстве', 'world:food/580'),
  ('obj:food_temperature_control', 1, 'essential', 'is_a', 'obj:activity', 'температурный пищевой контроль — измерение и поддержание температуры продукта в установленном диапазоне', 'world:food/580'),
  ('obj:food_product_specification', 1, 'essential', 'is_a', 'obj:document', 'продуктовая пищевая спецификация — документ с требованиями к составу, свойствам и безопасности продукта', 'world:food/580'),
  ('obj:food_supplier_approval', 1, 'essential', 'is_a', 'obj:activity', 'поставочное пищевое одобрение — оценка и разрешение поставщика сырья по установленным требованиям', 'world:food/580'),
  ('obj:food_batch_record', 1, 'essential', 'is_a', 'obj:document', 'партийная пищевая запись — документ с данными о выпуске и обработке отдельной партии продукта', 'world:food/580'),
  ('obj:food_contamination', 2, 'fact', 'fact', '', 'Пищевое загрязнение бывает биологическим, химическим или физическим.', 'world:food/580'),
  ('obj:food_microbiological_hazard', 2, 'fact', 'fact', '', 'Микробиологическую опасность снижают санитарией, контролем процесса и подходящим хранением.', 'world:food/580'),
  ('obj:food_allergenic_hazard', 2, 'fact', 'fact', '', 'Аллергенная опасность может возникнуть из-за ингредиента или перекрёстного контакта.', 'world:food/580'),
  ('obj:food_cross_contamination', 2, 'fact', 'fact', '', 'Перекрёстное загрязнение возможно при контакте сырья, оборудования, рук или инвентаря.', 'world:food/580'),
  ('obj:food_foreign_body', 2, 'fact', 'fact', '', 'Постороннее тело может повредить потребителю или сделать продукт неприемлемым.', 'world:food/580'),
  ('obj:food_haccp', 2, 'fact', 'fact', '', 'Система анализа опасностей требует определить опасности и контролируемые этапы процесса.', 'world:food/580'),
  ('obj:food_critical_limit', 2, 'fact', 'fact', '', 'Критический предел должен быть измеримым и связанным с контролируемой опасностью.', 'world:food/580'),
  ('obj:food_monitoring', 2, 'fact', 'fact', '', 'Результаты мониторинга записывают, чтобы обнаруживать отклонения процесса.', 'world:food/580'),
  ('obj:food_corrective_action', 2, 'fact', 'fact', '', 'Корректирующее действие выполняют после обнаружения нарушения критического предела.', 'world:food/580'),
  ('obj:food_sanitation', 2, 'fact', 'fact', '', 'Санитария включает очистку, дезинфекцию и поддержание гигиенических условий.', 'world:food/580'),
  ('obj:food_pest_control', 2, 'fact', 'fact', '', 'Контроль вредителей предотвращает попадание насекомых и грызунов в пищевую зону.', 'world:food/580'),
  ('obj:food_temperature_control', 2, 'fact', 'fact', '', 'Температурный контроль помогает ограничивать рост многих микроорганизмов.', 'world:food/580'),
  ('obj:food_product_specification', 2, 'fact', 'fact', '', 'Спецификация помогает сравнивать результаты контроля с требованиями к продукту.', 'world:food/580'),
  ('obj:food_supplier_approval', 2, 'fact', 'fact', '', 'Одобрение поставщика учитывает его способность стабильно выполнять требования к сырью.', 'world:food/580'),
  ('obj:food_batch_record', 2, 'fact', 'fact', '', 'Партийная запись поддерживает прослеживаемость сырья и операций производства.', 'world:food/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_contamination', 'world:food/580'),
  ('dom:technology.food', 'obj:food_microbiological_hazard', 'world:food/580'),
  ('dom:technology.food', 'obj:food_allergenic_hazard', 'world:food/580'),
  ('dom:technology.food', 'obj:food_cross_contamination', 'world:food/580'),
  ('dom:technology.food', 'obj:food_foreign_body', 'world:food/580'),
  ('dom:technology.food', 'obj:food_haccp', 'world:food/580'),
  ('dom:technology.food', 'obj:food_critical_limit', 'world:food/580'),
  ('dom:technology.food', 'obj:food_monitoring', 'world:food/580'),
  ('dom:technology.food', 'obj:food_corrective_action', 'world:food/580'),
  ('dom:technology.food', 'obj:food_sanitation', 'world:food/580'),
  ('dom:technology.food', 'obj:food_pest_control', 'world:food/580'),
  ('dom:technology.food', 'obj:food_temperature_control', 'world:food/580'),
  ('dom:technology.food', 'obj:food_product_specification', 'world:food/580'),
  ('dom:technology.food', 'obj:food_supplier_approval', 'world:food/580'),
  ('dom:technology.food', 'obj:food_batch_record', 'world:food/580');
