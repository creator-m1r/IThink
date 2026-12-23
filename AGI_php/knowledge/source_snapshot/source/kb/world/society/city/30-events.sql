-- Город, задача 30: события и связи — сигналы светофора и переход, уборка снега и гололёд, час пик и пробки,
-- шум и загрязнение воздуха, деревья парка и чистый воздух, работа магазина и рынка, прогулки и детские игры,
-- движение автобуса и посадка пассажиров, вызов скорой помощи. Новых понятий нет: все участники уже созданы
-- в 10-concepts.sql, 20-services.sql и других ветвях. Метка строк — source = 'world:city/30'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Правила дорожного движения Российской Федерации; Большая российская энциклопедия (статьи «Светофор»,
-- «Городской транспорт», «Благоустройство», «Загрязнение окружающей среды»); СП 42.13330.2016
-- «Градостроительство. Планировка и застройка городских и сельских поселений».

DELETE FROM rita_relation WHERE source = 'world:city/30';
DELETE FROM rita_event WHERE source = 'world:city/30';
DELETE FROM rita_causal WHERE source = 'world:city/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_square', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/30', 'kb'),
  ('obj:district', 'has_part', 'obj:park', NULL, 2, 'kb', 'world:city/30', 'kb'),
  ('obj:district', 'has_part', 'obj:apartment_building', NULL, 3, 'kb', 'world:city/30', 'kb'),
  ('obj:bus_stop', 'part_of', 'obj:street', NULL, 1, 'kb', 'world:city/30', 'kb'),
  ('obj:traffic_light', 'part_of', 'obj:intersection', NULL, 1, 'kb', 'world:city/30', 'kb'),
  ('obj:playground', 'part_of', 'obj:yard', NULL, 1, 'kb', 'world:city/30', 'kb'),
  ('obj:public_garden', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city30_green_signal_shines', 'obj:traffic_light', 'sg', 'гореть', 'зелёный:ins_sg_m', 0, 'зелёный', 'world:city/30'),
  ('ev:city30_pedestrians_cross', 'obj:human', 'pl', 'переходить/перейти', 'дорога:acc_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_cars_wait', 'obj:car', 'pl', 'стоять', 'у перекрёсток:gen_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_snow_cleared', 'word:дворник', 'sg', 'убирать/убрать', 'снег:acc_sg с улица:gen_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_sidewalk_slippery', 'obj:sidewalk', 'sg', 'становиться/стать', 'скользкий:ins_sg_m', 0, 'скользкий', 'world:city/30'),
  ('ev:city30_people_fall', 'word:пешеход', 'sg', 'падать/упасть', 'на тротуар:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_people_go_to_work', 'obj:human', 'pl', 'ехать', 'на работа:acc_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_traffic_jam', 'word:пробка', 'sg', 'появляться/появиться', 'на улица:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_cars_stand', 'obj:car', 'pl', 'стоять', 'в пробка:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_noise_appears', 'obj:noise', 'sg', 'появляться/появиться', 'на улица:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_trees_purify_air', 'obj:tree', 'pl', 'очищать/очистить', 'воздух:acc_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_shop_opens', 'obj:shop', 'sg', 'открываться/открыться', '', 0, NULL, 'world:city/30'),
  ('ev:city30_market_trades', 'obj:market', 'sg', 'торговать', 'товар:ins_pl', 0, NULL, 'world:city/30'),
  ('ev:city30_people_rest_in_park', 'obj:human', 'pl', 'отдыхать/отдохнуть', 'в парк:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_children_play', 'obj:child', 'pl', 'играть', 'на площадка:prep_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_bus_arrives', 'obj:bus', 'sg', 'прибывать/прибыть', 'на остановка:acc_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_passengers_board', 'obj:human', 'pl', 'садиться/сесть', 'в автобус:acc_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_bus_goes', 'obj:bus', 'sg', 'ехать', 'по маршрут:dat_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_ambulance_arrives', 'obj:ambulance', 'sg', 'прибывать/прибыть', 'по вызов:dat_sg', 0, NULL, 'world:city/30'),
  ('ev:city30_doctor_helps', 'obj:doctor', 'sg', 'помогать/помочь', 'человек:dat_sg', 0, NULL, 'world:city/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city30_green_signal_shines', 'ev:city30_pedestrians_cross', 1, 'world:city/30'),
  ('ev:city30_green_signal_shines', 'ev:city30_cars_wait', 2, 'world:city/30'),
  ('ev:snow_falls', 'ev:city30_snow_cleared', 3, 'world:city/30'),
  ('ev:ice_appears', 'ev:city30_sidewalk_slippery', 4, 'world:city/30'),
  ('ev:city30_sidewalk_slippery', 'ev:city30_people_fall', 5, 'world:city/30'),
  ('ev:morning_comes', 'ev:city30_people_go_to_work', 6, 'world:city/30'),
  ('ev:city30_people_go_to_work', 'ev:city30_traffic_jam', 7, 'world:city/30'),
  ('ev:city30_traffic_jam', 'ev:city30_cars_stand', 8, 'world:city/30'),
  ('ev:city30_cars_stand', 'ev:city30_noise_appears', 9, 'world:city/30'),
  ('ev:city30_cars_stand', 'ev:eco_air_dirty', 10, 'world:city/30'),
  ('ev:city30_trees_purify_air', 'ev:eco_air_clean', 11, 'world:city/30'),
  ('ev:city30_shop_opens', 'ev:human_buys_food', 12, 'world:city/30'),
  ('ev:city30_market_trades', 'ev:human_buys_food', 13, 'world:city/30'),
  ('ev:city30_people_rest_in_park', 'ev:human_glad', 14, 'world:city/30'),
  ('ev:city30_children_play', 'ev:joy_appears', 15, 'world:city/30'),
  ('ev:city30_bus_arrives', 'ev:city30_passengers_board', 16, 'world:city/30'),
  ('ev:city30_passengers_board', 'ev:city30_bus_goes', 17, 'world:city/30'),
  ('ev:city30_ambulance_arrives', 'ev:city30_doctor_helps', 18, 'world:city/30'),
  ('ev:human_sick', 'ev:city30_ambulance_arrives', 19, 'world:city/30');
