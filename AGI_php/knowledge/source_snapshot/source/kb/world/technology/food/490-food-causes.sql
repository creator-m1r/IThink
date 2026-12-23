-- Связи и причины пищевых технологических процессов.
-- Метка строк — source = 'world:food/490'.

DELETE FROM rita_relation WHERE source = 'world:food/490';
DELETE FROM rita_essence WHERE source = 'world:food/490';
DELETE FROM rita_domain_member WHERE source = 'world:food/490';
DELETE FROM rita_event WHERE source = 'world:food/490';
DELETE FROM rita_causal WHERE source = 'world:food/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_refrigeration', 'is_a', 'obj:food_process', NULL, 1, 'kb', 'world:food/490', 'kb'),
  ('obj:food_thermal_process', 'is_a', 'obj:food_process', NULL, 2, 'kb', 'world:food/490', 'kb'),
  ('obj:food_maturation', 'is_a', 'obj:food_process', NULL, 3, 'kb', 'world:food/490', 'kb'),
  ('obj:food_marination', 'is_a', 'obj:food_process', NULL, 4, 'kb', 'world:food/490', 'kb'),
  ('obj:food_smoking', 'is_a', 'obj:food_process', NULL, 5, 'kb', 'world:food/490', 'kb'),
  ('obj:food_lyophilization', 'is_a', 'obj:food_process', NULL, 6, 'kb', 'world:food/490', 'kb'),
  ('obj:food_centrifugation', 'is_a', 'obj:food_process', NULL, 7, 'kb', 'world:food/490', 'kb'),
  ('obj:food_evaporation', 'is_a', 'obj:food_process', NULL, 8, 'kb', 'world:food/490', 'kb'),
  ('obj:food_crystallization', 'is_a', 'obj:food_process', NULL, 9, 'kb', 'world:food/490', 'kb'),
  ('obj:food_inoculation', 'is_a', 'obj:food_process', NULL, 10, 'kb', 'world:food/490', 'kb'),
  ('obj:food_membrane_filtration', 'is_a', 'obj:food_process', NULL, 11, 'kb', 'world:food/490', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 12, 'kb', 'world:food/490', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 13, 'kb', 'world:food/490', 'kb'),
  ('obj:food_maturation', 'used_for', 'act:process', NULL, 14, 'kb', 'world:food/490', 'kb'),
  ('obj:food_marination', 'used_for', 'act:process', NULL, 15, 'kb', 'world:food/490', 'kb'),
  ('obj:food_smoking', 'used_for', 'act:process', NULL, 16, 'kb', 'world:food/490', 'kb'),
  ('obj:food_lyophilization', 'used_for', 'act:process', NULL, 17, 'kb', 'world:food/490', 'kb'),
  ('obj:food_centrifugation', 'used_for', 'act:process', NULL, 18, 'kb', 'world:food/490', 'kb'),
  ('obj:food_evaporation', 'used_for', 'act:process', NULL, 19, 'kb', 'world:food/490', 'kb'),
  ('obj:food_crystallization', 'used_for', 'act:process', NULL, 20, 'kb', 'world:food/490', 'kb'),
  ('obj:food_inoculation', 'used_for', 'act:process', NULL, 21, 'kb', 'world:food/490', 'kb'),
  ('obj:food_membrane_filtration', 'used_for', 'act:process', NULL, 22, 'kb', 'world:food/490', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:food_water_activity', NULL, 23, 'kb', 'world:food/490', 'kb'),
  ('obj:food_product', 'has_quality', 'obj:food_moisture', NULL, 24, 'kb', 'world:food/490', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_refrigeration', 6, 'fact', 'fact', '', 'Пищевое охлаждение замедляет размножение многих бактерий в продукте.', 'world:food/490'),
  ('obj:food_thermal_process', 6, 'fact', 'fact', '', 'Тепловая обработка изменяет свойства продукта нагреванием.', 'world:food/490'),
  ('obj:food_maturation', 6, 'fact', 'fact', '', 'Созревание изменяет пищевой продукт под действием времени.', 'world:food/490'),
  ('obj:food_marination', 6, 'fact', 'fact', '', 'Маринование изменяет продукт выдерживанием в растворе с солью или кислотой.', 'world:food/490'),
  ('obj:food_smoking', 6, 'fact', 'fact', '', 'Копчение изменяет вкус и запах продукта действием дыма.', 'world:food/490'),
  ('obj:food_lyophilization', 6, 'fact', 'fact', '', 'Лиофилизация удаляет воду из замороженного продукта при пониженном давлении.', 'world:food/490'),
  ('obj:food_centrifugation', 6, 'fact', 'fact', '', 'Центрифугирование разделяет компоненты смеси вращением.', 'world:food/490'),
  ('obj:food_evaporation', 6, 'fact', 'fact', '', 'Выпаривание удаляет часть воды переходом жидкости в пар.', 'world:food/490'),
  ('obj:food_crystallization', 6, 'fact', 'fact', '', 'Кристаллизация образует кристаллы из раствора при изменении условий.', 'world:food/490'),
  ('obj:food_inoculation', 6, 'fact', 'fact', '', 'Инокуляция вводит выбранную культуру микроорганизмов в пищевую среду.', 'world:food/490'),
  ('obj:food_membrane_filtration', 6, 'fact', 'fact', '', 'Мембранное фильтрование разделяет компоненты через полупроницаемую мембрану.', 'world:food/490'),
  ('obj:food_water_activity', 6, 'fact', 'fact', '', 'Активность воды показывает доступность воды для биологических процессов.', 'world:food/490'),
  ('obj:food_moisture', 6, 'fact', 'fact', '', 'Влажность продукта описывает содержание воды в его массе.', 'world:food/490');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food490_product_cooled', 'obj:food_refrigeration', 'sg', 'охлаждать/охладить', 'продукт:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_microbes_slow', 'obj:food_product', 'pl', 'замедляться/замедлиться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_product_heated', 'obj:food_thermal_process', 'sg', 'нагревать/нагреть', 'продукт:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_microbes_die', 'obj:bacteria', 'pl', 'гибнуть/погибнуть', '', 0, NULL, 'world:food/490'),
  ('ev:food490_water_removed', 'obj:food_lyophilization', 'sg', 'удалять/удалить', 'вода:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_product_dries', 'obj:food_product', 'sg', 'высушиваться/высушиться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_components_separate', 'obj:food_centrifugation', 'pl', 'разделяться/разделиться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_water_evaporates', 'obj:food_evaporation', 'sg', 'испаряться/испариться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_crystals_form', 'obj:food_crystallization', 'pl', 'образовываться/образоваться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_culture_added', 'obj:food_inoculation', 'sg', 'вводить/ввести', 'культура:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_product_matures', 'obj:food_maturation', 'sg', 'созревать/созреть', 'продукт:nom_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_particles_retained', 'obj:food_membrane_filtration', 'pl', 'задерживаться/задержаться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_marinade_applied', 'obj:food_marination', 'sg', 'выдерживать/выдержать', 'продукт:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_product_marinated', 'obj:food_product', 'sg', 'пропитываться/пропитаться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_smoke_applied', 'obj:food_smoking', 'sg', 'обрабатывать/обработать', 'продукт:acc_sg дым:ins_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_product_smoked', 'obj:food_product', 'sg', 'коптиться/закоптиться', '', 0, NULL, 'world:food/490'),
  ('ev:food490_filtration_starts', 'obj:food_membrane_filtration', 'sg', 'пропускать/пропустить', 'продукт:acc_sg', 0, NULL, 'world:food/490'),
  ('ev:food490_separation_starts', 'obj:food_centrifugation', 'sg', 'вращаться/вращаться', '', 0, NULL, 'world:food/490');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food490_product_cooled', 'ev:food490_microbes_slow', 1, 'world:food/490'),
  ('ev:food490_product_heated', 'ev:food490_microbes_die', 2, 'world:food/490'),
  ('ev:food490_water_removed', 'ev:food490_product_dries', 3, 'world:food/490'),
  ('ev:food490_water_evaporates', 'ev:food490_product_dries', 4, 'world:food/490'),
  ('ev:food490_water_evaporates', 'ev:food490_crystals_form', 5, 'world:food/490'),
  ('ev:food490_culture_added', 'ev:food490_product_matures', 6, 'world:food/490'),
  ('ev:food490_product_heated', 'ev:food490_water_evaporates', 7, 'world:food/490'),
  ('ev:food490_marinade_applied', 'ev:food490_product_marinated', 8, 'world:food/490'),
  ('ev:food490_smoke_applied', 'ev:food490_product_smoked', 9, 'world:food/490'),
  ('ev:food490_filtration_starts', 'ev:food490_particles_retained', 10, 'world:food/490'),
  ('ev:food490_separation_starts', 'ev:food490_components_separate', 11, 'world:food/490');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_process', 'world:food/490'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/490'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/490'),
  ('dom:technology.food', 'obj:food_maturation', 'world:food/490'),
  ('dom:technology.food', 'obj:food_marination', 'world:food/490'),
  ('dom:technology.food', 'obj:food_smoking', 'world:food/490'),
  ('dom:technology.food', 'obj:food_lyophilization', 'world:food/490'),
  ('dom:technology.food', 'obj:food_centrifugation', 'world:food/490'),
  ('dom:technology.food', 'obj:food_evaporation', 'world:food/490'),
  ('dom:technology.food', 'obj:food_crystallization', 'world:food/490'),
  ('dom:technology.food', 'obj:food_inoculation', 'world:food/490'),
  ('dom:technology.food', 'obj:food_membrane_filtration', 'world:food/490'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/490'),
  ('dom:technology.food', 'obj:food_moisture', 'world:food/490'),
  ('dom:technology.food', 'obj:food_product', 'world:food/490'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/490'),
  ('dom:technology.food', 'obj:smoke', 'world:food/490');
