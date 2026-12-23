-- Быт: техника в доме — события и причины. Кнопка, кипение, микроволны, дым, вода, тепло и перегрузка розетки.
-- Метка строк — source = 'world:everyday/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Исполнитель дорожки «Быт», задача 3 (80-*). Новых понятий нет: участники событий заведены в world:everyday/60 и 70,
-- а общие события (кипение воды, нагрев провода, горение, ток) — в Rita/kb/89-brain-world-picture.sql и других ветвях.
-- Сведения: А. В. Перышкин, «Физика. 8 класс»; бытовые приборы и правила электробезопасности — общие сведения.

DELETE FROM rita_event WHERE source = 'world:everyday/80';
DELETE FROM rita_causal WHERE source = 'world:everyday/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:press_button', 'word:кто-то', 'sg', 'нажимать/нажать', 'кнопка:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:kettle_heats_water', 'obj:electric_kettle', 'sg', 'нагревать', 'вода:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:kettle_switches_off', 'obj:electric_kettle', 'sg', 'выключаться', '', 0, NULL, 'world:everyday/80'),
  ('ev:microwave_heats_food', 'obj:microwave_oven', 'sg', 'нагревать', 'еда:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:water_heats_in_food', 'obj:water', 'sg', 'нагреваться', 'в еда:prep_sg', 0, 'горячий', 'world:everyday/80'),
  ('ev:food_warms', 'obj:food', 'sg', 'нагреваться', '', 0, 'горячий', 'world:everyday/80'),
  ('ev:smoke_appears', 'word:дым', 'sg', 'появляться', '', 0, NULL, 'world:everyday/80'),
  ('ev:smoke_detector_beeps', 'obj:smoke_detector', 'sg', 'пищать', '', 0, NULL, 'world:everyday/80'),
  ('ev:open_tap', 'word:кто-то', 'sg', 'открывать/открыть', 'кран:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:water_flows', 'obj:water', 'sg', 'течь', 'из кран:gen_sg', 0, NULL, 'world:everyday/80'),
  ('ev:radiator_warm', 'obj:radiator', 'sg', 'становиться/стать', 'горячий:ins_sg_f', 0, 'горячий', 'world:everyday/80'),
  ('ev:room_warm', 'obj:room', 'sg', 'становиться/стать', 'тёплый:ins_sg_f', 0, 'тёплый', 'world:everyday/80'),
  ('ev:room_cold', 'obj:room', 'sg', 'становиться/стать', 'холодный:ins_sg_f', 0, 'холодный', 'world:everyday/80'),
  ('ev:many_appliances_one_socket', 'word:приборы', 'pl', 'включать/включить', 'вместе в розетка:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:extension_cord_overheats', 'obj:extension_cord', 'sg', 'перегреваться', '', 0, 'перегретый', 'world:everyday/80'),
  ('ev:remote_sends_command', 'obj:remote_control', 'sg', 'передавать/передать', 'команда:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:tv_shows', 'obj:television_set', 'sg', 'показывать/показать', 'изображение:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:fan_moves_air', 'obj:fan', 'sg', 'гнать', 'воздух:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:hair_dryer_dries', 'obj:hair_dryer', 'sg', 'высушивать/высушить', 'волос:acc_pl', 0, NULL, 'world:everyday/80'),
  ('ev:hair_dries', 'word:волосы', 'pl', 'высыхать', '', 0, 'сухой', 'world:everyday/80'),
  ('ev:ac_cools_room', 'obj:air_conditioner', 'sg', 'охлаждать', 'комната:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:heater_heats_room', 'obj:heater', 'sg', 'нагревать', 'комната:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:radio_plays', 'obj:radio_receiver', 'sg', 'звучать', '', 0, NULL, 'world:everyday/80'),
  ('ev:dishwasher_washes', 'obj:dishwasher', 'sg', 'мыть', 'посуда:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:water_supply_delivers', 'obj:water_supply', 'sg', 'подавать', 'вода:acc_sg в дом:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:press_switch', 'word:кто-то', 'sg', 'нажимать/нажать', 'выключатель:acc_sg', 0, NULL, 'world:everyday/80'),
  ('ev:incandescent_lamp_heats', 'obj:incandescent_lamp', 'sg', 'нагреваться', '', 0, 'горячий', 'world:everyday/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:press_button', 'ev:kettle_heats_water', 1, 'world:everyday/80'),
  ('ev:kettle_heats_water', 'ev:water_boils', 1, 'world:everyday/80'),
  ('ev:water_boils', 'ev:kettle_switches_off', 1, 'world:everyday/80'),
  ('ev:press_button', 'ev:radio_plays', 2, 'world:everyday/80'),
  ('ev:press_switch', 'ev:switch_on', 1, 'world:everyday/80'),
  ('ev:electricity_flows', 'ev:incandescent_lamp_heats', 4, 'world:everyday/80'),
  ('ev:microwave_heats_food', 'ev:water_heats_in_food', 1, 'world:everyday/80'),
  ('ev:water_heats_in_food', 'ev:food_warms', 1, 'world:everyday/80'),
  ('ev:smoke_appears', 'ev:smoke_detector_beeps', 1, 'world:everyday/80'),
  ('ev:open_tap', 'ev:water_flows', 1, 'world:everyday/80'),
  ('ev:water_supply_delivers', 'ev:water_flows', 2, 'world:everyday/80'),
  ('ev:radiator_warm', 'ev:room_warm', 1, 'world:everyday/80'),
  ('ev:heater_heats_room', 'ev:room_warm', 2, 'world:everyday/80'),
  ('ev:ac_cools_room', 'ev:room_cold', 1, 'world:everyday/80'),
  ('ev:room_cold', 'ev:human_cold', 3, 'world:everyday/80'),
  ('ev:many_appliances_one_socket', 'ev:wire_heats', 1, 'world:everyday/80'),
  ('ev:wire_heats', 'ev:extension_cord_overheats', 2, 'world:everyday/80'),
  ('ev:extension_cord_overheats', 'ev:fire_burns', 3, 'world:everyday/80'),
  ('ev:remote_sends_command', 'ev:tv_shows', 1, 'world:everyday/80'),
  ('ev:fan_moves_air', 'ev:air_moves', 1, 'world:everyday/80'),
  ('ev:hair_dryer_dries', 'ev:hair_dries', 1, 'world:everyday/80'),
  ('ev:dishwasher_washes', 'ev:dishes_washed', 1, 'world:everyday/80');
