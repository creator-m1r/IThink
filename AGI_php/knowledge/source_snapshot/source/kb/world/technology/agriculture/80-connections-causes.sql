-- Сельское хозяйство: дополнительные связи и причинные цепочки — устройство хозяйства,
-- назначение машин, путь от подготовки поля и воды к урожаю, уборке и хранению.
-- Метка строк — world:agriculture/80. Источники: Большая российская энциклопедия,
-- статьи «Сельское хозяйство», «Обработка почвы», «Урожай», «Зерноуборочный комбайн»,
-- «Элеватор»; учебник «Технология сельскохозяйственного производства».

DELETE FROM rita_relation WHERE source = 'world:agriculture/80';
DELETE FROM rita_event WHERE source = 'world:agriculture/80';
DELETE FROM rita_causal WHERE source = 'world:agriculture/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agriculture_ind', 'has_part', 'obj:field', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:agriculture_ind', 'has_part', 'obj:farm_agri', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:agriculture_ind', 'has_part', 'obj:agroecosystem', NULL, 3, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:greenhouse_complex', NULL, 3, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:elevator', NULL, 4, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:field', 'has_part', 'obj:seedlings', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:soil', 'part_of', 'obj:field', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:seedlings', 'part_of', 'obj:agroecosystem', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:crop_variety', 'has_part', 'obj:seed', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:crop_hybrid', 'has_part', 'obj:seed', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:agroecosystem', 'has_part', 'obj:water', NULL, 3, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:agroecosystem', 'has_part', 'obj:plant', NULL, 4, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:sowing', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:harvesting', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:crop_rotation', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:cultivator', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:agri_sprayer', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:grain_cleaner', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:grain_dryer', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:harvest', 'part_of', 'obj:agriculture_ind', NULL, 1, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:seed_production', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:greenhouse_complex', 'has_part', 'obj:greenhouse', NULL, 2, 'kb', 'world:agriculture/80', 'kb'),
  ('obj:elevator', 'used_for', 'act:store', NULL, 1, 'kb', 'world:agriculture/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:agri80_tractor_prepares_field', 'obj:tractor', 'sg', 'пахать/вспахать', 'поле:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_plough_turns_soil', 'obj:plough', 'sg', 'переворачивать/перевернуть', 'почва:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_harrow_loosens_soil', 'obj:harrow', 'sg', 'рыхлить/разрыхлить', 'почва:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_seeder_places_seed', 'obj:seeder', 'sg', 'высевать/высеять', 'семя:acc_pl в почва:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_irrigation_wets_soil', 'obj:irrigation', 'sg', 'орошать/оросить', 'поле:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_seedlings_emerge', 'obj:seedlings', 'pl', 'появляться/появиться', '', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_plants_grow', 'obj:plant', 'pl', 'расти', '', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_combine_harvests', 'obj:combine', 'sg', 'убирать/убрать', 'пшеница:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_tractor_carries_grain', 'obj:tractor', 'sg', 'везти/привезти', 'зерно:acc_sg на элеватор:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_elevator_receives_grain', 'obj:elevator', 'sg', 'принимать/принять', 'зерно:acc_sg', 0, NULL, 'world:agriculture/80'),
  ('ev:agri80_elevator_stores_grain', 'obj:elevator', 'sg', 'хранить/сохранить', 'зерно:acc_sg', 0, NULL, 'world:agriculture/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:agri80_tractor_prepares_field', 'ev:agri80_plough_turns_soil', 1, 'world:agriculture/80'),
  ('ev:agri80_plough_turns_soil', 'ev:agri80_harrow_loosens_soil', 1, 'world:agriculture/80'),
  ('ev:agri80_harrow_loosens_soil', 'ev:agri80_seeder_places_seed', 1, 'world:agriculture/80'),
  ('ev:agri80_seeder_places_seed', 'ev:agri80_seedlings_emerge', 1, 'world:agriculture/80'),
  ('ev:agri80_irrigation_wets_soil', 'ev:agri80_seedlings_emerge', 2, 'world:agriculture/80'),
  ('ev:agri80_seedlings_emerge', 'ev:agri80_plants_grow', 1, 'world:agriculture/80'),
  ('ev:grain_ripens', 'ev:agri80_combine_harvests', 1, 'world:agriculture/80'),
  ('ev:agri80_combine_harvests', 'ev:agri80_tractor_carries_grain', 1, 'world:agriculture/80'),
  ('ev:agri80_tractor_carries_grain', 'ev:agri80_elevator_receives_grain', 1, 'world:agriculture/80'),
  ('ev:agri80_elevator_receives_grain', 'ev:agri80_elevator_stores_grain', 1, 'world:agriculture/80'),
  ('ev:agri80_irrigation_wets_soil', 'ev:agri80_plants_grow', 2, 'world:agriculture/80'),
  ('ev:agri80_harrow_loosens_soil', 'ev:agri80_seedlings_emerge', 3, 'world:agriculture/80'),
  ('ev:agri80_tractor_prepares_field', 'ev:agri80_seedlings_emerge', 2, 'world:agriculture/80'),
  ('ev:agri80_combine_harvests', 'ev:agri80_elevator_stores_grain', 2, 'world:agriculture/80');
