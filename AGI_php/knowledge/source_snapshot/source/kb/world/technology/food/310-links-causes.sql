-- Связи и причинные цепочки пищевой технологии.
-- Метка строк — source = 'world:food/310'.

DELETE FROM rita_relation WHERE source = 'world:food/310';
DELETE FROM rita_essence WHERE source = 'world:food/310';
DELETE FROM rita_domain_member WHERE source = 'world:food/310';
DELETE FROM rita_event WHERE source = 'world:food/310';
DELETE FROM rita_causal WHERE source = 'world:food/310';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_refrigeration', 'can', 'act:process', NULL, 1, 'kb', 'world:food/310', 'kb'),
  ('obj:food_thermal_process', 'can', 'act:process', NULL, 2, 'kb', 'world:food/310', 'kb'),
  ('obj:food_maturation', 'part_of', 'obj:food_process', NULL, 3, 'kb', 'world:food/310', 'kb'),
  ('obj:food_marination', 'part_of', 'obj:food_process', NULL, 4, 'kb', 'world:food/310', 'kb'),
  ('obj:food_smoking', 'part_of', 'obj:food_process', NULL, 5, 'kb', 'world:food/310', 'kb'),
  ('obj:food_lyophilization', 'part_of', 'obj:food_process', NULL, 6, 'kb', 'world:food/310', 'kb'),
  ('obj:food_centrifugation', 'part_of', 'obj:food_process', NULL, 7, 'kb', 'world:food/310', 'kb'),
  ('obj:food_evaporation', 'part_of', 'obj:food_process', NULL, 8, 'kb', 'world:food/310', 'kb'),
  ('obj:food_crystallization', 'part_of', 'obj:food_process', NULL, 9, 'kb', 'world:food/310', 'kb'),
  ('obj:food_inoculation', 'part_of', 'obj:food_process', NULL, 10, 'kb', 'world:food/310', 'kb'),
  ('obj:food_membrane_filtration', 'part_of', 'obj:food_process', NULL, 11, 'kb', 'world:food/310', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 12, 'kb', 'world:food/310', 'kb'),
  ('obj:food_moisture', 'measured_in', 'obj:percent', NULL, 13, 'kb', 'world:food/310', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 14, 'kb', 'world:food/310', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 15, 'kb', 'world:food/310', 'kb'),
  ('obj:food_maturation', 'used_for', 'act:process', NULL, 16, 'kb', 'world:food/310', 'kb'),
  ('obj:food_marination', 'used_for', 'act:process', NULL, 17, 'kb', 'world:food/310', 'kb'),
  ('obj:food_smoking', 'used_for', 'act:process', NULL, 18, 'kb', 'world:food/310', 'kb'),
  ('obj:food_lyophilization', 'used_for', 'act:process', NULL, 19, 'kb', 'world:food/310', 'kb'),
  ('obj:food_centrifugation', 'used_for', 'act:process', NULL, 20, 'kb', 'world:food/310', 'kb'),
  ('obj:food_evaporation', 'used_for', 'act:process', NULL, 21, 'kb', 'world:food/310', 'kb'),
  ('obj:food_crystallization', 'used_for', 'act:process', NULL, 22, 'kb', 'world:food/310', 'kb'),
  ('obj:food_inoculation', 'used_for', 'act:process', NULL, 23, 'kb', 'world:food/310', 'kb'),
  ('obj:food_membrane_filtration', 'used_for', 'act:process', NULL, 24, 'kb', 'world:food/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_refrigeration', 5, 'fact', 'fact', '', 'Пищевое охлаждение снижает температуру продукта, не превращая всю содержащуюся в нём воду в лёд.', 'world:food/310'),
  ('obj:food_thermal_process', 5, 'fact', 'fact', '', 'Тепловой пищевой процесс изменяет температуру продукта для его обработки или сохранения.', 'world:food/310'),
  ('obj:food_maturation', 5, 'fact', 'fact', '', 'Созревание пищевого продукта изменяет его свойства под действием времени и происходящих в нём процессов.', 'world:food/310'),
  ('obj:food_marination', 5, 'fact', 'fact', '', 'Маринование изменяет свойства продукта при выдерживании его в растворе с солью, кислотой или пряностями.', 'world:food/310'),
  ('obj:food_smoking', 5, 'fact', 'fact', '', 'Копчение обрабатывает продукт дымом для изменения вкуса, запаха и сохранности.', 'world:food/310'),
  ('obj:food_lyophilization', 5, 'fact', 'fact', '', 'Лиофилизация удаляет воду из замороженного продукта при пониженном давлении.', 'world:food/310'),
  ('obj:food_centrifugation', 5, 'fact', 'fact', '', 'Центрифугирование разделяет компоненты смеси вращением и действием центробежной силы.', 'world:food/310'),
  ('obj:food_evaporation', 5, 'fact', 'fact', '', 'Пищевое выпаривание удаляет часть воды из продукта переходом жидкости в пар.', 'world:food/310'),
  ('obj:food_crystallization', 5, 'fact', 'fact', '', 'Пищевая кристаллизация образует кристаллы из раствора или расплава при изменении условий.', 'world:food/310'),
  ('obj:food_inoculation', 5, 'fact', 'fact', '', 'Инокуляция вводит в пищевую среду выбранную культуру микроорганизмов.', 'world:food/310'),
  ('obj:food_membrane_filtration', 5, 'fact', 'fact', '', 'Мембранное фильтрование разделяет компоненты продукта через полупроницаемую мембрану.', 'world:food/310'),
  ('obj:food_water_activity', 5, 'fact', 'fact', '', 'Активность воды показывает, насколько вода в продукте доступна для химических и биологических процессов.', 'world:food/310'),
  ('obj:food_moisture', 5, 'fact', 'fact', '', 'Влажность продукта описывает содержание воды в его массе.', 'world:food/310');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food310_product_cooled', 'obj:food_refrigeration', 'sg', 'охлаждать/охладить', 'продукт:acc_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_microbes_slow', 'obj:food_product', 'pl', 'замедляться/замедлиться', '', 0, NULL, 'world:food/310'),
  ('ev:food310_product_frozen', 'obj:food_freezing', 'sg', 'замораживать/заморозить', 'продукт:acc_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_water_removed', 'obj:food_lyophilization', 'sg', 'удалять/удалить', 'вода:acc_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_product_dried', 'obj:food_dehydration', 'sg', 'высушивать/высушить', 'продукт:acc_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_components_separated', 'obj:food_centrifugation', 'pl', 'разделяться/разделиться', '', 0, NULL, 'world:food/310'),
  ('ev:food310_water_evaporated', 'obj:food_evaporation', 'sg', 'испаряться/испариться', '', 0, NULL, 'world:food/310'),
  ('ev:food310_crystals_formed', 'obj:food_crystallization', 'pl', 'образовываться/образоваться', '', 0, NULL, 'world:food/310'),
  ('ev:food310_culture_added', 'obj:food_inoculation', 'sg', 'вводить/ввести', 'продукт:acc_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_product_fermented', 'obj:food_maturation', 'sg', 'созревать/созреть', 'продукт:nom_sg', 0, NULL, 'world:food/310'),
  ('ev:food310_particles_retained', 'obj:food_membrane_filtration', 'pl', 'задерживаться/задержаться', '', 0, NULL, 'world:food/310'),
  ('ev:food310_product_smoked', 'obj:food_smoking', 'sg', 'коптить/закоптить', 'продукт:acc_sg', 0, NULL, 'world:food/310');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food310_product_cooled', 'ev:food310_microbes_slow', 1, 'world:food/310'),
  ('ev:food310_product_frozen', 'ev:food310_microbes_slow', 2, 'world:food/310'),
  ('ev:food310_product_frozen', 'ev:food310_water_removed', 3, 'world:food/310'),
  ('ev:food310_water_removed', 'ev:food310_product_dried', 4, 'world:food/310'),
  ('ev:food310_water_evaporated', 'ev:food310_product_dried', 5, 'world:food/310'),
  ('ev:food310_components_separated', 'ev:food310_crystals_formed', 6, 'world:food/310'),
  ('ev:food310_culture_added', 'ev:food310_product_fermented', 7, 'world:food/310'),
  ('ev:food310_product_fermented', 'ev:food310_product_smoked', 8, 'world:food/310'),
  ('ev:food310_particles_retained', 'ev:food310_product_dried', 9, 'world:food/310'),
  ('ev:food310_water_evaporated', 'ev:food310_crystals_formed', 10, 'world:food/310'),
  ('ev:food310_product_cooled', 'ev:food310_product_frozen', 11, 'world:food/310'),
  ('ev:food310_culture_added', 'ev:food310_components_separated', 12, 'world:food/310');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/310'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/310'),
  ('dom:technology.food', 'obj:food_maturation', 'world:food/310'),
  ('dom:technology.food', 'obj:food_marination', 'world:food/310'),
  ('dom:technology.food', 'obj:food_smoking', 'world:food/310'),
  ('dom:technology.food', 'obj:food_lyophilization', 'world:food/310'),
  ('dom:technology.food', 'obj:food_centrifugation', 'world:food/310'),
  ('dom:technology.food', 'obj:food_evaporation', 'world:food/310'),
  ('dom:technology.food', 'obj:food_crystallization', 'world:food/310'),
  ('dom:technology.food', 'obj:food_inoculation', 'world:food/310'),
  ('dom:technology.food', 'obj:food_membrane_filtration', 'world:food/310'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/310'),
  ('dom:technology.food', 'obj:food_moisture', 'world:food/310');
