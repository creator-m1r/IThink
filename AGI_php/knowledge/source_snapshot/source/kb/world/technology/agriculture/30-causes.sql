-- Сельское хозяйство: события и причины — обработка почвы и посев, появление всходов, орошение и полив, защита
-- растений теплицей, засуха и снижение урожая, удобрение и рост урожая, уборка пшеницы комбайном и путь зерна
-- на элеватор и мельницу, содержание коров и птицы, севооборот и рост растений. Засуха записана словом
-- (word:засуха): своего понятия у ветви нет. Звенья прорастания, увядания, созревания зерна и помола связывают
-- ветвь с ботаникой (ev:seed_sprouts, ev:seed_gets_water, ev:grain_ripens, ev:seedling_grows, ev:plant_lacks_water,
-- ev:plant_withers, ev:plants_grow) и с пищевым производством (ev:food_mill_grinds).
-- Метка строк — source = 'world:agriculture/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Вспашка», «Боронование», «Посев», «Орошение»,
-- «Засуха», «Удобрение», «Уборка урожая», «Зерноуборочный комбайн», «Элеватор», «Севооборот», «Коровник»,
-- «Птицефабрика»; учебник «Технология сельскохозяйственного производства», разделы об обработке почвы, посеве,
-- уходе за посевами, уборке и хранении урожая.

DELETE FROM rita_event WHERE source = 'world:agriculture/30';
DELETE FROM rita_causal WHERE source = 'world:agriculture/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:agri_tractor_ploughs', 'obj:tractor', 'sg', 'пахать/вспахать', 'поле:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_plough_turns', 'obj:plough', 'sg', 'переворачивать/перевернуть', 'почва:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_soil_loose', 'obj:soil', 'sg', 'становиться/стать', 'рыхлый:ins_sg_f', 0, 'рыхлый', 'world:agriculture/30'),
  ('ev:agri_harrow_loosens', 'obj:harrow', 'sg', 'рыхлить/разрыхлить', 'почва:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_seeder_sows', 'obj:seeder', 'sg', 'высевать/высеять', 'семя:acc_pl в почва:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_seedlings_emerge', 'obj:seedlings', 'pl', 'появляться/появиться', '', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_irrigation_waters', 'obj:irrigation', 'sg', 'орошать/оросить', 'поле:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_watering_waters', 'obj:watering', 'sg', 'поливать/полить', 'растение:acc_pl', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_soil_moist', 'obj:soil', 'sg', 'становиться/стать', 'влажный:ins_sg_f', 0, 'влажный', 'world:agriculture/30'),
  ('ev:agri_greenhouse_protects', 'obj:greenhouse', 'sg', 'защищать/защитить', 'растение:acc_pl от холод:gen_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_drought_comes', 'word:засуха', 'sg', 'наступать/наступить', '', 1, NULL, 'world:agriculture/30'),
  ('ev:agri_soil_dries', 'obj:soil', 'sg', 'пересыхать/пересохнуть', '', 0, 'сухой', 'world:agriculture/30'),
  ('ev:agri_harvest_small', 'obj:harvest', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_fertilizer_feeds', 'obj:fertilizer', 'sg', 'питать/напитать', 'растение:acc_pl', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_harvest_big', 'obj:harvest', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_combine_harvests', 'obj:combine', 'sg', 'убирать/убрать', 'пшеница:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_tractor_carries_grain', 'obj:tractor', 'sg', 'везти/привезти', 'зерно:acc_sg на элеватор:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_elevator_receives', 'obj:elevator', 'sg', 'принимать/принять', 'зерно:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_elevator_stores', 'obj:elevator', 'sg', 'хранить/сохранить', 'зерно:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_tractor_carries_to_mill', 'obj:tractor', 'sg', 'везти/привезти', 'зерно:acc_sg на мельница:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_cowshed_shelters', 'obj:cowshed', 'sg', 'защищать/защитить', 'корова:acc_sg от холод:gen_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_cow_rests', 'obj:cow', 'sg', 'отдыхать/отдохнуть', '', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_crop_rotation_enriches', 'obj:crop_rotation', 'sg', 'обогащать/обогатить', 'почва:acc_sg', 0, NULL, 'world:agriculture/30'),
  ('ev:agri_farm_grows', 'obj:farm_agri', 'sg', 'выращивать/вырастить', 'растение:acc_pl', 0, NULL, 'world:agriculture/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:agri_tractor_ploughs', 'ev:agri_plough_turns', 1, 'world:agriculture/30'),
  ('ev:agri_plough_turns', 'ev:agri_soil_loose', 1, 'world:agriculture/30'),
  ('ev:agri_harrow_loosens', 'ev:agri_soil_loose', 2, 'world:agriculture/30'),
  ('ev:agri_soil_loose', 'ev:agri_seedlings_emerge', 1, 'world:agriculture/30'),
  ('ev:agri_seeder_sows', 'ev:agri_seedlings_emerge', 2, 'world:agriculture/30'),
  ('ev:agri_seedlings_emerge', 'ev:seedling_grows', 3, 'world:agriculture/30'),
  ('ev:agri_irrigation_waters', 'ev:agri_soil_moist', 1, 'world:agriculture/30'),
  ('ev:agri_watering_waters', 'ev:agri_soil_moist', 2, 'world:agriculture/30'),
  ('ev:agri_soil_moist', 'ev:seed_gets_water', 1, 'world:agriculture/30'),
  ('ev:agri_greenhouse_protects', 'ev:plants_grow', 7, 'world:agriculture/30'),
  ('ev:agri_drought_comes', 'ev:agri_soil_dries', 1, 'world:agriculture/30'),
  ('ev:agri_soil_dries', 'ev:plant_lacks_water', 1, 'world:agriculture/30'),
  ('ev:plant_withers', 'ev:agri_harvest_small', 1, 'world:agriculture/30'),
  ('ev:agri_fertilizer_feeds', 'ev:plants_grow', 8, 'world:agriculture/30'),
  ('ev:agri_fertilizer_feeds', 'ev:agri_harvest_big', 1, 'world:agriculture/30'),
  ('ev:grain_ripens', 'ev:agri_combine_harvests', 2, 'world:agriculture/30'),
  ('ev:agri_combine_harvests', 'ev:agri_tractor_carries_grain', 1, 'world:agriculture/30'),
  ('ev:agri_tractor_carries_grain', 'ev:agri_elevator_receives', 1, 'world:agriculture/30'),
  ('ev:agri_elevator_receives', 'ev:agri_elevator_stores', 1, 'world:agriculture/30'),
  ('ev:agri_elevator_stores', 'ev:agri_tractor_carries_to_mill', 1, 'world:agriculture/30'),
  ('ev:agri_tractor_carries_to_mill', 'ev:food_mill_grinds', 1, 'world:agriculture/30'),
  ('ev:agri_cowshed_shelters', 'ev:agri_cow_rests', 1, 'world:agriculture/30'),
  ('ev:agri_crop_rotation_enriches', 'ev:plants_grow', 9, 'world:agriculture/30'),
  ('ev:agri_farm_grows', 'ev:agri_harvest_big', 2, 'world:agriculture/30');
