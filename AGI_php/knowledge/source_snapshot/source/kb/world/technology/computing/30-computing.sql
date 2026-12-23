-- Вычислительная техника и энергия: события и причинные связи третьего файла ветви — как получают ток, как он
-- течёт, как работает вычислительная машина и что бывает при перегреве и разрядке. Новых понятий нет: участники —
-- понятия ветви и картины мира. Метка строк — source = 'world:computing/30'. Договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гидроэлектростанция», «Генератор электрический»,
-- «Солнечная батарея», «Аккумулятор», «Компьютер», «Процессор»; школьные учебники физики и информатики.

DELETE FROM rita_event WHERE source = 'world:computing/30';
DELETE FROM rita_causal WHERE source = 'world:computing/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:water_turns_turbine', 'obj:water', 'sg', 'вращать', 'турбина:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:turbine_rotates', 'obj:turbine', 'sg', 'вращаться', '', 0, NULL, 'world:computing/30'),
  ('ev:turbine_turns_generator', 'obj:turbine', 'sg', 'вращать', 'генератор:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:generator_makes_current', 'obj:generator', 'sg', 'вырабатывать', 'ток:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:wind_turns_turbine', 'obj:wind', 'sg', 'вращать', 'лопасть:acc_pl', 0, NULL, 'world:computing/30'),
  ('ev:steam_turns_turbine', 'word:пар', 'sg', 'вращать', 'турбина:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:sun_illuminates_battery', 'obj:sun', 'sg', 'освещать', 'батарея:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:solar_battery_makes_current', 'obj:solar_battery', 'sg', 'вырабатывать', 'ток:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:current_charges_battery', 'obj:electric_current', 'sg', 'заряжать', 'аккумулятор:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:battery_discharges', 'obj:battery', 'sg', 'разряжаться', '', 0, NULL, 'world:computing/30'),
  ('ev:phone_turns_off', 'obj:phone', 'sg', 'выключаться', '', 0, NULL, 'world:computing/30'),
  ('ev:socket_gives_current', 'obj:socket', 'sg', 'подавать', 'ток:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:wire_heats', 'obj:wire', 'sg', 'нагреваться', '', 0, 'горячий', 'world:computing/30'),
  ('ev:processor_executes_program', 'obj:processor', 'sg', 'выполнять', 'программа:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:processor_heats', 'obj:processor', 'sg', 'разогреваться', '', 0, 'горячий', 'world:computing/30'),
  ('ev:computer_overheats', 'obj:computer', 'sg', 'перегреваться', '', 0, 'перегретый', 'world:computing/30'),
  ('ev:computer_slows', 'obj:computer', 'sg', 'тормозить', '', 0, 'медленный', 'world:computing/30'),
  ('ev:computer_turns_off', 'obj:computer', 'sg', 'выключаться', '', 0, NULL, 'world:computing/30'),
  ('ev:screen_shows_image', 'obj:screen', 'sg', 'показывать', 'изображение:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:keyboard_enters_text', 'obj:keyboard', 'sg', 'вводить', 'текст:acc_sg', 0, NULL, 'world:computing/30'),
  ('ev:website_loads', 'obj:website', 'sg', 'загружаться', '', 0, NULL, 'world:computing/30'),
  ('ev:network_connects_computers', 'obj:network', 'sg', 'соединять', 'компьютер:acc_pl', 0, NULL, 'world:computing/30'),
  ('ev:robot_moves', 'obj:robot', 'sg', 'двигаться', '', 0, NULL, 'world:computing/30'),
  ('ev:artificial_intelligence_solves', 'obj:artificial_intelligence', 'sg', 'решать', 'задача:acc_pl', 0, NULL, 'world:computing/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:wind_blows', 'ev:wind_turns_turbine', 1, 'world:computing/30'),
  ('ev:wind_turns_turbine', 'ev:turbine_rotates', 1, 'world:computing/30'),
  ('ev:water_turns_turbine', 'ev:turbine_rotates', 2, 'world:computing/30'),
  ('ev:steam_turns_turbine', 'ev:turbine_rotates', 3, 'world:computing/30'),
  ('ev:fuel_burns', 'ev:steam_turns_turbine', 1, 'world:computing/30'),
  ('ev:water_boils', 'ev:steam_turns_turbine', 2, 'world:computing/30'),
  ('ev:turbine_rotates', 'ev:turbine_turns_generator', 1, 'world:computing/30'),
  ('ev:turbine_turns_generator', 'ev:generator_makes_current', 1, 'world:computing/30'),
  ('ev:generator_makes_current', 'ev:current_charges_battery', 1, 'world:computing/30'),
  ('ev:electricity_flows', 'ev:current_charges_battery', 1, 'world:computing/30'),
  ('ev:electricity_flows', 'ev:wire_heats', 2, 'world:computing/30'),
  ('ev:sun_shines', 'ev:sun_illuminates_battery', 1, 'world:computing/30'),
  ('ev:sun_illuminates_battery', 'ev:solar_battery_makes_current', 1, 'world:computing/30'),
  ('ev:solar_battery_makes_current', 'ev:current_charges_battery', 2, 'world:computing/30'),
  ('ev:current_charges_battery', 'ev:phone_charges', 1, 'world:computing/30'),
  ('ev:socket_gives_current', 'ev:phone_charges', 2, 'world:computing/30'),
  ('ev:phone_talk', 'ev:battery_discharges', 1, 'world:computing/30'),
  ('ev:battery_discharges', 'ev:phone_turns_off', 2, 'world:computing/30'),
  ('ev:phone_discharges', 'ev:phone_turns_off', 1, 'world:computing/30'),
  ('ev:program_runs', 'ev:processor_executes_program', 1, 'world:computing/30'),
  ('ev:computer_works', 'ev:processor_executes_program', 2, 'world:computing/30'),
  ('ev:processor_executes_program', 'ev:processor_heats', 1, 'world:computing/30'),
  ('ev:processor_heats', 'ev:computer_overheats', 1, 'world:computing/30'),
  ('ev:computer_overheats', 'ev:computer_slows', 1, 'world:computing/30'),
  ('ev:computer_overheats', 'ev:computer_turns_off', 2, 'world:computing/30'),
  ('ev:computer_works', 'ev:screen_shows_image', 1, 'world:computing/30'),
  ('ev:human_works', 'ev:keyboard_enters_text', 1, 'world:computing/30'),
  ('ev:network_connects_computers', 'ev:website_loads', 1, 'world:computing/30'),
  ('ev:program_runs', 'ev:robot_moves', 1, 'world:computing/30'),
  ('ev:program_runs', 'ev:artificial_intelligence_solves', 2, 'world:computing/30'),
  ('ev:artificial_intelligence_solves', 'ev:tasks_solved', 1, 'world:computing/30');
