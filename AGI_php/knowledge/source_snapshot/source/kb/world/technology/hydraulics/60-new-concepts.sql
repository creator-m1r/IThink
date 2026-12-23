-- Гидравлика, задача 60: новые понятия — накопитель, арматура, измеритель,
-- гидравлические узлы и основные типы насосов и моторов.
-- Метка строк — source = 'world:hydraulics/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гидроаккумулятор», «Гидравлический клапан»,
-- «Гидравлический привод»; учебник «Гидравлика и гидропривод», разделы о насосах и гидроаппаратуре.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/60';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/60';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/60';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_accumulator', 'object', 'аккумулятор', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:relief_valve', 'object', 'клапан', 'предохранительный', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:servo_valve', 'object', 'сервоклапан', '', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:flow_meter', 'object', 'расходомер', '', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_manifold', 'object', 'коллектор', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:spool', 'object', 'золотник', '', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_tank', 'object', 'бак', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_station', 'object', 'станция', 'гидравлический', '', 'f', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_circuit', 'object', 'контур', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:gear_pump', 'object', 'насос', 'шестерённый', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:axial_piston_pump', 'object', 'насос', 'аксиально-поршневой', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:vane_pump', 'object', 'насос', 'пластинчатый', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:gear_motor', 'object', 'мотор', 'шестерённый', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:orbital_motor', 'object', 'мотор', 'орбитальный', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_lock', 'object', 'замок', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_damper', 'object', 'демпфер', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL),
  ('obj:hydraulic_amplifier', 'object', 'усилитель', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_accumulator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:relief_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:servo_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:flow_meter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_manifold', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:spool', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_tank', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_station', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_circuit', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:gear_pump', 'is_a', 'obj:pump', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:axial_piston_pump', 'is_a', 'obj:pump', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:vane_pump', 'is_a', 'obj:pump', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:gear_motor', 'is_a', 'obj:hydraulic_motor', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:orbital_motor', 'is_a', 'obj:hydraulic_motor', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_lock', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_damper', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_amplifier', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_accumulator', 'has_part', 'obj:tank', 1, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_pump', 1, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_tank', 1, 2, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:valve', 1, 3, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_line', 1, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:valve', 1, 2, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_manifold', 'has_part', 'obj:valve', 2, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:servo_valve', 'has_part', 'obj:spool', 1, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:process', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:flow_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:work', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_station', 'used_for', 'act:work', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:hydraulic_circuit', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:gear_pump', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:axial_piston_pump', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:vane_pump', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:gear_motor', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb'),
  ('obj:orbital_motor', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_accumulator', 1, 'essential', 'is_a', 'obj:device', 'гидравлический аккумулятор — устройство, которое накапливает энергию рабочей жидкости под давлением и отдаёт её системе', 'world:hydraulics/60'),
  ('obj:relief_valve', 1, 'essential', 'is_a', 'obj:valve', 'предохранительный клапан — клапан, который выпускает часть жидкости при превышении заданного давления', 'world:hydraulics/60'),
  ('obj:servo_valve', 1, 'essential', 'is_a', 'obj:valve', 'сервоклапан — клапан, который точно регулирует поток жидкости управляющим сигналом', 'world:hydraulics/60'),
  ('obj:flow_meter', 1, 'essential', 'is_a', 'obj:device', 'расходомер — устройство, которое измеряет расход жидкости или газа в потоке', 'world:hydraulics/60'),
  ('obj:hydraulic_manifold', 1, 'essential', 'is_a', 'obj:part', 'гидравлический коллектор — деталь с каналами, которая распределяет рабочую жидкость между линиями', 'world:hydraulics/60'),
  ('obj:spool', 1, 'essential', 'is_a', 'obj:part', 'золотник — подвижная деталь гидрораспределителя, которая открывает и закрывает каналы потока', 'world:hydraulics/60'),
  ('obj:hydraulic_tank', 1, 'essential', 'is_a', 'obj:device', 'гидравлический бак — устройство, в котором хранится запас рабочей жидкости гидросистемы', 'world:hydraulics/60'),
  ('obj:hydraulic_station', 1, 'essential', 'is_a', 'obj:machine', 'гидравлическая станция — машина, которая подаёт рабочую жидкость под давлением к гидроприводу', 'world:hydraulics/60'),
  ('obj:hydraulic_circuit', 1, 'essential', 'is_a', 'obj:device', 'гидравлический контур — устройство, в котором рабочая жидкость движется по замкнутому пути между узлами системы', 'world:hydraulics/60'),
  ('obj:gear_pump', 1, 'essential', 'is_a', 'obj:pump', 'шестерённый насос — насос, который перемещает жидкость зацеплением вращающихся шестерён', 'world:hydraulics/60'),
  ('obj:axial_piston_pump', 1, 'essential', 'is_a', 'obj:pump', 'аксиально-поршневой насос — насос, в котором поршни движутся параллельно оси вращения блока', 'world:hydraulics/60'),
  ('obj:vane_pump', 1, 'essential', 'is_a', 'obj:pump', 'пластинчатый насос — насос, в котором выдвижные пластины ротора перемещают жидкость', 'world:hydraulics/60'),
  ('obj:gear_motor', 1, 'essential', 'is_a', 'obj:hydraulic_motor', 'шестерённый мотор — гидромотор, в котором давление жидкости вращает шестерни и вал', 'world:hydraulics/60'),
  ('obj:orbital_motor', 1, 'essential', 'is_a', 'obj:hydraulic_motor', 'орбитальный мотор — гидромотор, в котором рабочий ротор движется по орбитальной траектории и вращает вал', 'world:hydraulics/60'),
  ('obj:hydraulic_lock', 1, 'essential', 'is_a', 'obj:device', 'гидравлический замок — устройство, которое запирает жидкость и удерживает исполнительный орган в заданном положении', 'world:hydraulics/60'),
  ('obj:hydraulic_damper', 1, 'essential', 'is_a', 'obj:device', 'гидравлический демпфер — устройство, которое уменьшает колебания за счёт сопротивления потоку жидкости', 'world:hydraulics/60'),
  ('obj:hydraulic_amplifier', 1, 'essential', 'is_a', 'obj:device', 'гидравлический усилитель — устройство, которое малым управляющим воздействием регулирует больший поток или усилие', 'world:hydraulics/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:servo_valve', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:flow_meter', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_manifold', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:spool', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_tank', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_station', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_circuit', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:gear_pump', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:axial_piston_pump', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:vane_pump', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:gear_motor', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:orbital_motor', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_lock', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_damper', 'world:hydraulics/60'),
  ('dom:technology.hydraulics', 'obj:hydraulic_amplifier', 'world:hydraulics/60');
