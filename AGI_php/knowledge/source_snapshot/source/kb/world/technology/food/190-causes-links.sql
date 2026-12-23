-- Причины и связи пищевой технологии: охлаждение, нагрев, упаковка и контроль.
-- Метка строк — source = 'world:food/190'.
-- Источники: FAO и WHO, Codex Alimentarius; учебные руководства по пищевой технологии.

DELETE FROM rita_relation WHERE source = 'world:food/190';
DELETE FROM rita_event WHERE source = 'world:food/190';
DELETE FROM rita_causal WHERE source = 'world:food/190';
DELETE FROM rita_essence WHERE source = 'world:food/190';
DELETE FROM rita_domain_member WHERE source = 'world:food/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_process', 'has_part', 'obj:food_maturation', NULL, 27, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_marination', NULL, 28, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_smoking', NULL, 29, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_lyophilization', NULL, 30, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_centrifugation', NULL, 31, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_evaporation', NULL, 32, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_crystallization', NULL, 33, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_inoculation', NULL, 34, 'kb', 'world:food/190', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_membrane_filtration', NULL, 35, 'kb', 'world:food/190', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 5, 'kb', 'world:food/190', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 6, 'kb', 'world:food/190', 'kb'),
  ('obj:food_control_point', 'part_of', 'obj:food_process', NULL, 24, 'kb', 'world:food/190', 'kb'),
  ('obj:food_traceability', 'part_of', 'obj:food_supply_chain', NULL, 3, 'kb', 'world:food/190', 'kb'),
  ('obj:food_packaging_material', 'part_of', 'obj:food_supply_chain', NULL, 4, 'kb', 'world:food/190', 'kb'),
  ('obj:food_microbiology', 'used_for', 'act:process', NULL, 6, 'kb', 'world:food/190', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/190', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 8, 'kb', 'world:food/190', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:process', NULL, 9, 'kb', 'world:food/190', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 3, 'kb', 'world:food/190', 'kb'),
  ('obj:food_moisture', 'measured_in', 'obj:percent', NULL, 4, 'kb', 'world:food/190', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food190_product_cooled', 'obj:food_refrigeration', 'sg', 'охлаждать/охладить', 'продукт:acc_sg', 0, NULL, 'world:food/190'),
  ('ev:food190_bacteria_slow', 'obj:bacteria', 'pl', 'размножаться', 'медленно', 0, NULL, 'world:food/190'),
  ('ev:food190_hazard_decreases', 'obj:food_hazard', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:food/190'),
  ('ev:food190_product_heated', 'obj:pasteurization', 'sg', 'нагревать/нагреть', 'молоко:acc_sg', 0, NULL, 'world:food/190'),
  ('ev:food190_bacteria_die', 'obj:bacteria', 'pl', 'гибнуть/погибнуть', '', 0, NULL, 'world:food/190'),
  ('ev:food190_product_keeps', 'obj:food_product', 'sg', 'храниться', 'дольше', 0, NULL, 'world:food/190'),
  ('ev:food190_package_protects', 'obj:food_packaging_material', 'sg', 'защищать/защитить', 'продукт:acc_sg', 0, NULL, 'world:food/190'),
  ('ev:food190_product_fresh', 'obj:food_product', 'sg', 'оставаться/остаться', '', 0, 'свежий', 'world:food/190'),
  ('ev:food190_product_traced', 'obj:food_traceability', 'sg', 'отслеживать/отследить', 'продукт:acc_sg', 0, NULL, 'world:food/190'),
  ('ev:food190_hazard_detected', 'obj:food_control_point', 'sg', 'выявлять/выявить', 'опасность:acc_sg', 0, NULL, 'world:food/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food190_product_cooled', 'ev:food190_bacteria_slow', 1, 'world:food/190'),
  ('ev:food190_bacteria_slow', 'ev:food190_hazard_decreases', 1, 'world:food/190'),
  ('ev:food190_product_heated', 'ev:food190_bacteria_die', 1, 'world:food/190'),
  ('ev:food190_bacteria_die', 'ev:food190_product_keeps', 1, 'world:food/190'),
  ('ev:food190_package_protects', 'ev:food190_product_fresh', 1, 'world:food/190'),
  ('ev:food190_product_traced', 'ev:food190_hazard_detected', 1, 'world:food/190'),
  ('ev:food190_hazard_detected', 'ev:food190_hazard_decreases', 2, 'world:food/190');

DELETE FROM rita_essence
WHERE n = 1 AND concept IN (
  'obj:food150_haccp_plan', 'obj:food150_hazard_analysis',
  'obj:food150_corrective_action', 'obj:food150_traceability_record',
  'obj:food_scale'
);

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food150_haccp_plan', 1, 'essential', 'is_a', 'obj:notion', 'план системы анализа опасностей и критических контрольных точек — документированный порядок управления опасностями пищевого производства', 'world:food/190'),
  ('obj:food150_hazard_analysis', 1, 'essential', 'is_a', 'obj:activity', 'пищевой анализ опасности — выявление опасного фактора и оценка вероятности его появления и тяжести вреда', 'world:food/190'),
  ('obj:food150_corrective_action', 1, 'essential', 'is_a', 'act:action', 'корректирующее пищевое действие — мера для устранения причины отклонения и предотвращения выпуска небезопасного продукта', 'world:food/190'),
  ('obj:food150_traceability_record', 1, 'essential', 'is_a', 'obj:food_record', 'прослеживаемая пищевая запись — запись, связывающая партию продукта с сырьём, операциями и направлением поставки', 'world:food/190'),
  ('obj:food_scale', 1, 'essential', 'is_a', 'obj:device', 'пищевой весы — прибор для измерения массы сырья, продукта или упаковки', 'world:food/190'),
  ('obj:food_refrigeration', 4, 'fact', 'fact', '', 'Охлаждение пищевого продукта обычно замедляет размножение многих микроорганизмов.', 'world:food/190'),
  ('obj:food_thermal_process', 4, 'fact', 'fact', '', 'Тепловой процесс изменяет температуру продукта и может снизить количество жизнеспособных микроорганизмов.', 'world:food/190'),
  ('obj:food_packaging_material', 4, 'fact', 'fact', '', 'Упаковочный материал отделяет продукт от внешней среды и помогает сохранять его свойства.', 'world:food/190'),
  ('obj:food_traceability', 4, 'fact', 'fact', '', 'Прослеживаемость связывает продукт с его сырьём, операциями и направлением поставки.', 'world:food/190'),
  ('obj:food_control_point', 4, 'fact', 'fact', '', 'Контрольная точка позволяет наблюдать за параметром процесса и выявлять отклонение.', 'world:food/190'),
  ('obj:food_water_activity', 4, 'fact', 'fact', '', 'Активность воды влияет на скорость размножения микроорганизмов в продукте.', 'world:food/190'),
  ('obj:food_microbiology', 4, 'fact', 'fact', '', 'Пищевая микробиология изучает микроорганизмы, связанные с сырьём, процессом и продуктом.', 'world:food/190');

DELETE FROM rita_sense WHERE source = 'world:food/190';
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('эмульсия', 1, 'obj:food_emulsion', 'object', 'common', 'kb', 'world:food/190', NULL),
  ('рецептура', 1, 'obj:food_recipe', 'object', 'common', 'kb', 'world:food/190', NULL);

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/190'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/190'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/190'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/190'),
  ('dom:technology.food', 'obj:food_packaging_material', 'world:food/190'),
  ('dom:technology.food', 'obj:food_microbiology', 'world:food/190'),
  ('dom:technology.food', 'obj:food_process', 'world:food/190'),
  ('dom:technology.food', 'obj:food_maturation', 'world:food/190'),
  ('dom:technology.food', 'obj:food_marination', 'world:food/190'),
  ('dom:technology.food', 'obj:food_smoking', 'world:food/190'),
  ('dom:technology.food', 'obj:food_lyophilization', 'world:food/190'),
  ('dom:technology.food', 'obj:food_centrifugation', 'world:food/190'),
  ('dom:technology.food', 'obj:food_evaporation', 'world:food/190'),
  ('dom:technology.food', 'obj:food_crystallization', 'world:food/190'),
  ('dom:technology.food', 'obj:food_inoculation', 'world:food/190'),
  ('dom:technology.food', 'obj:food_membrane_filtration', 'world:food/190'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/190'),
  ('dom:technology.food', 'obj:food_moisture', 'world:food/190'),
  ('dom:technology.food', 'obj:food_hazard', 'world:food/190'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/190'),
  ('dom:technology.food', 'obj:food_product', 'world:food/190');
