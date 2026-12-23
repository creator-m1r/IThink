-- Транспорт, задача 80: события и причины работы автомобиля. Новых понятий нет: цилиндр, поршень, коленчатый
-- вал, коробка передач, сцепление, тормоз, подвеска, амортизатор, шина, аккумулятор, фара, глушитель, электромобиль,
-- ремень и подушка безопасности, правила дорожного движения и пешеходный переход уже созданы в файлах 60 и 70,
-- двигатель внутреннего сгорания — в ветви вычислительной техники. Здесь только цепочки причин: топливо сгорает в
-- цилиндре → поршень движется → коленчатый вал вращается → коробка передач передаёт вращение → колёса крутятся;
-- водитель нажимает на тормоз → колодки трутся о диск → автомобиль замедляется и останавливается; мокрая дорога и
-- износ шины ухудшают сцепление и удлиняют тормозной путь. Метка строк — source = 'world:transport/80'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Сведения: школьные учебники физики и технологии;
-- Большая российская энциклопедия, статьи «Двигатель внутреннего сгорания», «Тормоз», «Тормозной путь», «Шина»,
-- «Подвеска», «Амортизатор», «Аккумулятор», «Ремень безопасности», «Подушка безопасности», «Правила дорожного
-- движения».

DELETE FROM rita_event WHERE source = 'world:transport/80';
DELETE FROM rita_causal WHERE source = 'world:transport/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:fuel_burns_cylinder', 'word:бензин', 'sg', 'сгорать', 'в цилиндр:prep_sg', 0, NULL, 'world:transport/80'),
  ('ev:piston_moves_80', 'obj:piston', 'sg', 'двигаться', '', 0, NULL, 'world:transport/80'),
  ('ev:crankshaft_turns', 'obj:crankshaft', 'sg', 'вращаться', '', 0, NULL, 'world:transport/80'),
  ('ev:gearbox_transmits', 'obj:gearbox', 'sg', 'передавать', 'вращение:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:clutch_connects', 'obj:clutch', 'sg', 'соединять', 'двигатель:acc_sg с коробка:ins_sg передача:gen_pl', 0, NULL, 'world:transport/80'),
  ('ev:driver_presses_brake', 'word:водитель', 'sg', 'нажимать/нажать', 'на педаль:acc_sg тормоз:gen_sg', 0, NULL, 'world:transport/80'),
  ('ev:brake_pads_rub', 'obj:brake_pad', 'pl', 'тереться', 'о диск:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:car_slows', 'obj:car', 'sg', 'замедляться', '', 0, NULL, 'world:transport/80'),
  ('ev:road_wet', 'obj:road', 'sg', 'становиться', 'мокрый:ins_sg_f', 0, 'мокрый', 'world:transport/80'),
  ('ev:braking_distance_grows', 'obj:braking_distance', 'sg', 'расти', '', 0, 'длинный', 'world:transport/80'),
  ('ev:tire_wears', 'obj:tire', 'sg', 'изнашиваться', '', 0, 'изношенный', 'world:transport/80'),
  ('ev:grip_worsens', 'word:сцепление', 'sg', 'ухудшаться', 'с дорога:ins_sg', 0, NULL, 'world:transport/80'),
  ('ev:wheel_hits_bump', 'obj:wheel', 'sg', 'попадать/попасть', 'в яма:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:suspension_smooths', 'obj:suspension', 'sg', 'смягчать', 'толчок:acc_pl', 0, NULL, 'world:transport/80'),
  ('ev:shock_absorber_damps', 'obj:shock_absorber', 'sg', 'гасить', 'колебание:acc_pl', 0, NULL, 'world:transport/80'),
  ('ev:driver_switches_headlight', 'word:водитель', 'sg', 'включать/включить', 'фара:acc_pl', 0, NULL, 'world:transport/80'),
  ('ev:headlight_lights_road', 'obj:headlight', 'sg', 'освещать', 'дорога:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:driver_sees_road', 'word:водитель', 'sg', 'видеть', 'дорога:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:muffler_reduces_noise', 'obj:muffler', 'sg', 'снижать', 'шум:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:car_runs_quiet', 'obj:car', 'sg', 'работать', 'тихо', 0, 'тихий', 'world:transport/80'),
  ('ev:battery_supplies_current', 'obj:car_battery', 'sg', 'давать/дать', 'ток:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:engine_starts_80', 'obj:engine', 'sg', 'запускаться', '', 0, NULL, 'world:transport/80'),
  ('ev:electric_motor_turns', 'obj:electric_motor', 'sg', 'вращаться', '', 0, NULL, 'world:transport/80'),
  ('ev:electric_car_moves', 'obj:electric_car', 'sg', 'ехать', '', 0, NULL, 'world:transport/80'),
  ('ev:pedestrian_crosses', 'word:пешеход', 'sg', 'переходить', 'дорога:acc_sg', 0, NULL, 'world:transport/80'),
  ('ev:driver_yields', 'word:водитель', 'sg', 'уступать', 'пешеход:dat_sg', 0, NULL, 'world:transport/80'),
  ('ev:car_collides', 'obj:car', 'sg', 'сталкиваться', 'с препятствие:ins_sg', 0, NULL, 'world:transport/80'),
  ('ev:airbag_inflates', 'obj:airbag', 'sg', 'наполняться', 'газ:ins_sg', 0, NULL, 'world:transport/80'),
  ('ev:seat_belt_holds', 'obj:seat_belt', 'sg', 'удерживать', 'человек:acc_sg', 0, NULL, 'world:transport/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:fuel_burns', 'ev:fuel_burns_cylinder', 1, 'world:transport/80'),
  ('ev:fuel_burns_cylinder', 'ev:piston_moves_80', 2, 'world:transport/80'),
  ('ev:piston_moves_80', 'ev:crankshaft_turns', 3, 'world:transport/80'),
  ('ev:crankshaft_turns', 'ev:gearbox_transmits', 4, 'world:transport/80'),
  ('ev:clutch_connects', 'ev:gearbox_transmits', 5, 'world:transport/80'),
  ('ev:gearbox_transmits', 'ev:wheels_turn', 6, 'world:transport/80'),
  ('ev:driver_presses_brake', 'ev:brake_pads_rub', 7, 'world:transport/80'),
  ('ev:brake_pads_rub', 'ev:car_slows', 8, 'world:transport/80'),
  ('ev:car_slows', 'ev:cars_stop', 9, 'world:transport/80'),
  ('ev:rain_falls', 'ev:road_wet', 10, 'world:transport/80'),
  ('ev:road_wet', 'ev:braking_distance_grows', 11, 'world:transport/80'),
  ('ev:road_wet', 'ev:grip_worsens', 12, 'world:transport/80'),
  ('ev:tire_wears', 'ev:grip_worsens', 13, 'world:transport/80'),
  ('ev:grip_worsens', 'ev:braking_distance_grows', 14, 'world:transport/80'),
  ('ev:road_wet', 'ev:car_slides', 15, 'world:transport/80'),
  ('ev:wheel_hits_bump', 'ev:suspension_smooths', 16, 'world:transport/80'),
  ('ev:wheel_hits_bump', 'ev:shock_absorber_damps', 17, 'world:transport/80'),
  ('ev:driver_switches_headlight', 'ev:headlight_lights_road', 18, 'world:transport/80'),
  ('ev:headlight_lights_road', 'ev:driver_sees_road', 19, 'world:transport/80'),
  ('ev:muffler_reduces_noise', 'ev:car_runs_quiet', 20, 'world:transport/80'),
  ('ev:battery_supplies_current', 'ev:engine_starts_80', 21, 'world:transport/80'),
  ('ev:engine_starts_80', 'ev:engine_works', 22, 'world:transport/80'),
  ('ev:battery_discharges', 'ev:electric_motor_turns', 23, 'world:transport/80'),
  ('ev:electric_motor_turns', 'ev:wheels_turn', 24, 'world:transport/80'),
  ('ev:electric_motor_turns', 'ev:electric_car_moves', 25, 'world:transport/80'),
  ('ev:pedestrian_crosses', 'ev:driver_yields', 26, 'world:transport/80'),
  ('ev:car_collides', 'ev:airbag_inflates', 27, 'world:transport/80'),
  ('ev:car_collides', 'ev:seat_belt_holds', 28, 'world:transport/80');
