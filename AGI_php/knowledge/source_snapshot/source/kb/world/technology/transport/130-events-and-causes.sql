-- Транспорт, задача 130: события полёта и плавания и их причины. Новых понятий нет: все понятия созданы в файлах
-- 110 и 120. Цепочки причин: воздух обтекает крыло → появляется подъёмная сила → крыло опирается на воздух
-- (ev:wing_lifts из картины мира) → самолёт летит; элерон поворачивается → самолёт кренится; закрылки
-- выпускаются → подъёмная сила увеличивается, а скорость посадки снижается; двигатель создаёт тягу → самолёт
-- разгоняется → воздух быстрее обтекает крыло. Для судов: балласт принимается → подводная лодка погружается;
-- якорь цепляется за дно → судно стоит на месте; гребной винт отбрасывает воду → судно двигается; руль
-- поворачивается → судно поворачивается; корпус вытесняет воду → вода выталкивает корабль (ev:water_pushes из
-- картины мира) → корабль держится на воде; ветер наполняет парус → парусник плывёт. Метка строк — source =
-- 'world:transport/130'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Сведения: Большая российская энциклопедия, статьи
-- «Аэродинамика», «Подъёмная сила», «Элерон», «Закрылок», «Воздушный винт», «Реактивный двигатель», «Балласт»,
-- «Якорь», «Гребной винт», «Руль», «Парусное судно»; школьные учебники физики.

DELETE FROM rita_event WHERE source = 'world:transport/130';
DELETE FROM rita_causal WHERE source = 'world:transport/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:air_flows_wing', 'word:воздух', 'sg', 'обтекать', 'крыло:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:lift_appears', 'obj:lift_force', 'sg', 'появляться', '', 1, NULL, 'world:transport/130'),
  ('ev:lift_grows', 'obj:lift_force', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:transport/130'),
  ('ev:aileron_turns', 'obj:aileron', 'sg', 'поворачиваться', '', 0, NULL, 'world:transport/130'),
  ('ev:airplane_banks', 'obj:airplane', 'sg', 'крениться', '', 0, 'наклонённый', 'world:transport/130'),
  ('ev:flaps_extend', 'obj:flap', 'pl', 'выпускаться', '', 0, 'выпущенный', 'world:transport/130'),
  ('ev:landing_speed_lowers', 'obj:speed', 'sg', 'снижаться', 'при посадка:prep_sg', 0, 'низкий', 'world:transport/130'),
  ('ev:jet_engine_creates_thrust', 'obj:jet_engine', 'sg', 'давать/дать', 'тяга:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:propeller_creates_thrust', 'obj:propeller', 'sg', 'давать/дать', 'тяга:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:airplane_accelerates', 'obj:airplane', 'sg', 'разгоняться', '', 0, 'быстрый', 'world:transport/130'),
  ('ev:ballast_taken', 'obj:submarine', 'sg', 'принимать', 'балласт:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:submarine_dives', 'obj:submarine', 'sg', 'погружаться', '', 0, NULL, 'world:transport/130'),
  ('ev:anchor_hooks_bottom', 'obj:anchor', 'sg', 'цепляться', 'за дно:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:ship_stays', 'obj:ship', 'sg', 'стоять', 'на место:prep_sg', 0, 'неподвижный', 'world:transport/130'),
  ('ev:ship_propeller_pushes_water', 'obj:ship_propeller', 'sg', 'отбрасывать', 'вода:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:ship_moves', 'obj:ship', 'sg', 'двигаться', '', 0, NULL, 'world:transport/130'),
  ('ev:rudder_turns', 'obj:rudder', 'sg', 'поворачиваться', '', 0, NULL, 'world:transport/130'),
  ('ev:ship_turns', 'obj:ship', 'sg', 'поворачиваться', '', 0, NULL, 'world:transport/130'),
  ('ev:hull_displaces_water', 'obj:hull', 'sg', 'вытеснять', 'вода:acc_sg', 0, NULL, 'world:transport/130'),
  ('ev:sail_fills', 'obj:sail', 'sg', 'наполняться', '', 0, 'полный', 'world:transport/130'),
  ('ev:sailboat_moves', 'obj:sailboat', 'sg', 'двигаться', '', 0, NULL, 'world:transport/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:air_flows_wing', 'ev:lift_appears', 1, 'world:transport/130'),
  ('ev:lift_appears', 'ev:wing_lifts', 2, 'world:transport/130'),
  ('ev:aileron_turns', 'ev:airplane_banks', 3, 'world:transport/130'),
  ('ev:flaps_extend', 'ev:lift_grows', 4, 'world:transport/130'),
  ('ev:flaps_extend', 'ev:landing_speed_lowers', 5, 'world:transport/130'),
  ('ev:jet_engine_creates_thrust', 'ev:airplane_accelerates', 6, 'world:transport/130'),
  ('ev:propeller_creates_thrust', 'ev:airplane_accelerates', 7, 'world:transport/130'),
  ('ev:airplane_accelerates', 'ev:air_flows_wing', 8, 'world:transport/130'),
  ('ev:ballast_taken', 'ev:submarine_dives', 9, 'world:transport/130'),
  ('ev:anchor_hooks_bottom', 'ev:ship_stays', 10, 'world:transport/130'),
  ('ev:ship_propeller_pushes_water', 'ev:ship_moves', 11, 'world:transport/130'),
  ('ev:rudder_turns', 'ev:ship_turns', 12, 'world:transport/130'),
  ('ev:wind_blows', 'ev:sail_fills', 13, 'world:transport/130'),
  ('ev:sail_fills', 'ev:sailboat_moves', 14, 'world:transport/130'),
  ('ev:hull_displaces_water', 'ev:water_pushes', 15, 'world:transport/130');
