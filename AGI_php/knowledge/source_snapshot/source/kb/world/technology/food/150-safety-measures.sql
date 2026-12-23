-- Пищевое производство: планирование контроля безопасности и числовые ориентиры для проверки ученика.
-- Метка строк — source = 'world:food/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: FAO и WHO, Codex Alimentarius CXC 1-1969; ISO 22000:2018;
-- учебник «Технология пищевых производств».

DELETE FROM rita_concept WHERE source = 'world:food/150';
DELETE FROM rita_relation WHERE source = 'world:food/150';
DELETE FROM rita_essence WHERE source = 'world:food/150';
DELETE FROM rita_domain_member WHERE source = 'world:food/150';
DELETE FROM rita_measure WHERE source LIKE 'world:food/150%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food150_haccp_plan', 'object', 'план', '', 'системы анализа опасностей и критических контрольных точек', 'm', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_hazard_analysis', 'object', 'анализ', 'пищевой', 'опасности:gen_pl', 'm', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_critical_point', 'object', 'точка', 'критический контрольный', '', 'f', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_critical_limit', 'object', 'предел', 'критический', '', 'm', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_monitoring', 'object', 'мониторинг', 'пищевой', '', 'm', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_corrective_action', 'object', 'действие', 'корректирующий пищевой', '', 'n', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_verification', 'object', 'проверка', 'проверочный пищевой', '', 'f', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_sanitation', 'object', 'санитария', 'производственный пищевой', '', 'f', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_allergen_control', 'object', 'контроль', 'пищевой аллерген', '', 'm', 'kb', 'world:food/150', 'kb', NULL),
  ('obj:food150_traceability_record', 'object', 'запись', 'прослеживаемый пищевой', '', 'f', 'kb', 'world:food/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food150_haccp_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_hazard_analysis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_point', 'is_a', 'obj:food_control_point', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_limit', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_monitoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_corrective_action', 'is_a', 'act:action', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_verification', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_sanitation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_allergen_control', 'is_a', 'obj:food_inspection', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_traceability_record', 'is_a', 'obj:food_record', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_haccp_plan', 'has_part', 'obj:food150_hazard_analysis', 1, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_haccp_plan', 'has_part', 'obj:food150_critical_point', NULL, 2, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_point', 'has_part', 'obj:food150_critical_limit', 1, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_point', 'has_part', 'obj:food150_monitoring', 1, 2, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_monitoring', 'has_part', 'obj:food150_verification', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_hazard_analysis', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_point', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_critical_limit', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_monitoring', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_corrective_action', 'used_for', 'act:process', NULL, 5, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_verification', 'used_for', 'act:process', NULL, 6, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_sanitation', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_allergen_control', 'used_for', 'act:process', NULL, 8, 'kb', 'world:food/150', 'kb'),
  ('obj:food150_traceability_record', 'used_for', 'act:process', NULL, 9, 'kb', 'world:food/150', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food150_sanitation', NULL, 24, 'kb', 'world:food/150', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food150_allergen_control', NULL, 25, 'kb', 'world:food/150', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food150_traceability_record', NULL, 26, 'kb', 'world:food/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food150_haccp_plan', 1, 'essential', 'is_a', 'obj:notion', 'система анализа опасностей и критических контрольных точек план — документированный порядок управления опасностями пищевого производства', 'world:food/150'),
  ('obj:food150_haccp_plan', 2, 'fact', 'fact', '', 'План системы анализа опасностей и критических контрольных точек определяет опасности, контрольные точки, пределы, мониторинг и действия при отклонении.', 'world:food/150'),
  ('obj:food150_hazard_analysis', 1, 'essential', 'is_a', 'obj:activity', 'пищевая опасность анализ — выявление опасного фактора и оценка вероятности его появления и тяжести вреда', 'world:food/150'),
  ('obj:food150_critical_point', 1, 'essential', 'is_a', 'obj:food_control_point', 'критическая контрольная точка — этап, на котором контроль необходим для предупреждения опасности или снижения её до приемлемого уровня', 'world:food/150'),
  ('obj:food150_critical_limit', 1, 'essential', 'is_a', 'obj:physical_quantity', 'критический предел — измеряемое значение, отделяющее приемлемое состояние процесса от неприемлемого', 'world:food/150'),
  ('obj:food150_monitoring', 1, 'essential', 'is_a', 'obj:activity', 'пищевой мониторинг — плановое наблюдение или измерение показателя в процессе производства', 'world:food/150'),
  ('obj:food150_corrective_action', 1, 'essential', 'is_a', 'act:action', 'корректирующий пищевое действие — мера для устранения причины отклонения и предотвращения выпуска небезопасного продукта', 'world:food/150'),
  ('obj:food150_verification', 1, 'essential', 'is_a', 'obj:activity', 'проверочная пищевая проверка — получение подтверждения того, что установленная система контроля работает результативно', 'world:food/150'),
  ('obj:food150_sanitation', 1, 'essential', 'is_a', 'obj:activity', 'производственная пищевая санитария — очистка и дезинфекция оборудования, помещений и инвентаря по установленной процедуре', 'world:food/150'),
  ('obj:food150_allergen_control', 1, 'essential', 'is_a', 'obj:food_inspection', 'пищевой аллерген контроль — предотвращение непреднамеренного попадания аллергена в продукт и проверка маркировки', 'world:food/150'),
  ('obj:food150_traceability_record', 1, 'essential', 'is_a', 'obj:food_record', 'прослеживаемый пищевая запись — запись, связывающая партию продукта с сырьём, операциями и направлением поставки', 'world:food/150');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:food150_haccp_plan', 'principles', 'число принципов системы анализа опасностей и критических контрольных точек', 7, 1, 'шт', 'принципы системы HACCP в международных руководствах', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CXC 1-1969, приложение «Система HACCP и руководство по её применению»'),
  ('obj:food150_haccp_plan', 'steps', 'число предварительных шагов подготовки системы анализа опасностей и критических контрольных точек', 5, 1, 'шт', 'последовательность подготовительных шагов до применения семи принципов', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CXC 1-1969, приложение «Система HACCP и руководство по её применению»'),
  ('obj:food150_hazard_analysis', 'hazard_types', 'число основных типов пищевых опасностей', 3, 1, 'шт', 'биологические, химические и физические опасности', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CXC 1-1969, раздел «Анализ опасностей»'),
  ('obj:food150_critical_point', 'decision_tree_questions', 'число вопросов типового дерева решений для критической контрольной точки', 4, 1, 'шт', 'учебная форма дерева решений для определения критических точек', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CXC 1-1969, приложение «Дерево решений»'),
  ('obj:food150_monitoring', 'records_per_shift', 'минимальное учебное число записей мониторинга за смену', 3, 1, 'шт', 'пример для учебной проверки повторяющегося параметра в течение смены', 'kb', 'world:food/150 — учебник «Технология пищевых производств», раздел «Производственный контроль»'),
  ('obj:food150_critical_limit', 'pasteurization_temp', 'критический предел температуры пастеризации молока', 72, 1, '°C', 'пример кратковременной пастеризации с выдержкой около пятнадцати секунд', 'kb', 'world:food/150 — учебник «Технология молока и молочных продуктов», раздел «Пастеризация молока»'),
  ('obj:food150_critical_limit', 'pasteurization_hold', 'критический предел времени выдержки при пастеризации молока', 15, 1, 'с', 'пример режима при температуре около семидесяти двух градусов Цельсия', 'kb', 'world:food/150 — учебник «Технология молока и молочных продуктов», раздел «Пастеризация молока»'),
  ('obj:food150_critical_limit', 'freezing_temp', 'критический предел температуры хранения замороженного продукта', -18, 1, '°C', 'типичный режим хранения замороженной продукции', 'kb', 'world:food/150 — Codex Alimentarius CXC 1-1969, общие принципы гигиены пищевых продуктов'),
  ('obj:food150_sanitation', 'contact_time', 'время контакта дезинфицирующего средства с поверхностью', 10, 1, 'мин', 'пример учебного режима; фактическое значение зависит от средства и инструкции', 'kb', 'world:food/150 — учебник «Технология пищевых производств», раздел «Санитарная обработка»'),
  ('obj:food150_sanitation', 'water_temp', 'температура горячей воды для санитарной обработки', 80, 1, '°C', 'пример режима мойки оборудования горячей водой', 'kb', 'world:food/150 — учебник «Технология пищевых производств», раздел «Санитарная обработка»'),
  ('obj:food150_traceability_record', 'retention_period', 'срок хранения записи о прослеживаемости партии', 1, 1, 'год', 'минимальный учебный срок для записи о движении партии', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CAC/GL 60-2006, Principles for Traceability/Product Tracing'),
  ('obj:food150_allergen_control', 'allergen_groups', 'число групп аллергенов в учебном перечне маркировки', 14, 1, 'шт', 'перечень основных аллергенов в стандарте Codex для маркировки упакованных продуктов', 'kb', 'world:food/150 — FAO и WHO, Codex Alimentarius CXS 1-1985, General Standard for the Labelling of Prepackaged Foods');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food150_haccp_plan', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_hazard_analysis', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_critical_point', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_critical_limit', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_monitoring', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_corrective_action', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_verification', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_sanitation', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_allergen_control', 'world:food/150'),
  ('dom:technology.food', 'obj:food150_traceability_record', 'world:food/150');
