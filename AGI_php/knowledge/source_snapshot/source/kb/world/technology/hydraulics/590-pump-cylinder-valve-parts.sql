-- Гидравлика, задача 590: дополнительные части насосов, цилиндров, клапанов и линий.
-- Метка строк — source = 'world:hydraulics/590'.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/590';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/590';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/590';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/590';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_pump_port_plate', 'object', 'плита', 'насосная распределительная', '', 'f', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_pump_swash_plate', 'object', 'диск', 'насосный наклонный', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_cylinder_tie_rod', 'object', 'шпилька', 'стяжная гидроцилиндра', '', 'f', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_cylinder_stop_tube', 'object', 'трубка', 'ограничительная гидроцилиндра', '', 'f', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_cylinder_cushion_orifice', 'object', 'отверстие', 'амортизирующее гидроцилиндра', '', 'n', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_valve_spring', 'object', 'пружина', 'клапанная гидравлическая', '', 'f', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_valve_seat', 'object', 'седло', 'клапанное гидравлическое', '', 'n', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_manifold_port', 'object', 'порт', 'коллекторный гидравлический', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_accumulator_valve', 'object', 'клапан', 'гидроаккумуляторный запорный', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_gas_charging_valve', 'object', 'клапан', 'газозарядный гидроаккумуляторный', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_pressure_relief_cartridge', 'object', 'картридж', 'предохранительный гидравлический', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_line_connector', 'object', 'соединитель', 'гидравлический линейный', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_reservoir_drain_plug', 'object', 'пробка', 'сливная гидравлического резервуара', '', 'f', 'kb', 'world:hydraulics/590', 'kb', NULL),
  ('obj:hydraulic_fluid_level_switch', 'object', 'выключатель', 'уровневый гидравлический', '', 'm', 'kb', 'world:hydraulics/590', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_pump_port_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_pump_port_plate', 'part_of', 'obj:hydraulic_pump', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_pump_swash_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_pump_swash_plate', 'part_of', 'obj:hydraulic_pump', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_tie_rod', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_tie_rod', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_stop_tube', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_stop_tube', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_cushion_orifice', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_cylinder_cushion_orifice', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_valve_spring', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_valve_spring', 'part_of', 'obj:valve', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_valve_seat', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_valve_seat', 'part_of', 'obj:valve', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_manifold_port', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_manifold_port', 'part_of', 'obj:hydraulic_manifold', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_accumulator_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_accumulator_valve', 'part_of', 'obj:hydraulic_accumulator', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_gas_charging_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_gas_charging_valve', 'part_of', 'obj:hydraulic_accumulator', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_pressure_relief_cartridge', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_pressure_relief_cartridge', 'part_of', 'obj:valve', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_line_connector', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_line_connector', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_reservoir_drain_plug', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_reservoir_drain_plug', 'part_of', 'obj:hydraulic_reservoir', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_fluid_level_switch', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_fluid_level_switch', 'part_of', 'obj:hydraulic_reservoir', NULL, 2, 'kb', 'world:hydraulics/590', 'kb'),
  ('obj:hydraulic_fluid_level_switch', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_pump_port_plate', 1, 'essential', 'is_a', 'obj:part', 'насосная распределительная плита — деталь насоса, которая направляет жидкость между рабочими камерами и каналами', 'world:hydraulics/590'),
  ('obj:hydraulic_pump_swash_plate', 1, 'essential', 'is_a', 'obj:part', 'насосный наклонный диск — деталь аксиально-поршневого насоса, которая преобразует вращение в возвратно-поступательное движение поршней', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_tie_rod', 1, 'essential', 'is_a', 'obj:part', 'стяжная гидроцилиндра шпилька — деталь, которая соединяет крышки и гильзу цилиндра', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_stop_tube', 1, 'essential', 'is_a', 'obj:part', 'ограничительная гидроцилиндра трубка — деталь, которая ограничивает положение поршня или длину хода', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_cushion_orifice', 1, 'essential', 'is_a', 'obj:part', 'амортизирующее гидроцилиндра отверстие — узкий проход, который замедляет поршень в конце хода', 'world:hydraulics/590'),
  ('obj:hydraulic_valve_spring', 1, 'essential', 'is_a', 'obj:part', 'клапанная гидравлическая пружина — упругая деталь, которая возвращает затвор или золотник в заданное положение', 'world:hydraulics/590'),
  ('obj:hydraulic_valve_seat', 1, 'essential', 'is_a', 'obj:part', 'клапанное гидравлическое седло — деталь, с которой затвор образует перекрывающий проход контакт', 'world:hydraulics/590'),
  ('obj:hydraulic_manifold_port', 1, 'essential', 'is_a', 'obj:part', 'коллекторный гидравлический порт — присоединительный канал коллектора для соединения с линией', 'world:hydraulics/590'),
  ('obj:hydraulic_accumulator_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидроаккумуляторный запорный клапан — клапан, который отделяет аккумулятор от гидросистемы', 'world:hydraulics/590'),
  ('obj:hydraulic_gas_charging_valve', 1, 'essential', 'is_a', 'obj:valve', 'газозарядный гидроаккумуляторный клапан — клапан, через который заряжают газовую полость аккумулятора', 'world:hydraulics/590'),
  ('obj:hydraulic_pressure_relief_cartridge', 1, 'essential', 'is_a', 'obj:part', 'предохранительный гидравлический картридж — сменная деталь клапана, которая ограничивает давление открытием прохода', 'world:hydraulics/590'),
  ('obj:hydraulic_line_connector', 1, 'essential', 'is_a', 'obj:part', 'гидравлический линейный соединитель — деталь, которая герметично соединяет участки гидролинии', 'world:hydraulics/590'),
  ('obj:hydraulic_reservoir_drain_plug', 1, 'essential', 'is_a', 'obj:part', 'сливная гидравлического резервуара пробка — деталь, которая закрывает отверстие для слива рабочей жидкости', 'world:hydraulics/590'),
  ('obj:hydraulic_fluid_level_switch', 1, 'essential', 'is_a', 'obj:device', 'уровневый гидравлический выключатель — устройство, которое переключает электрический сигнал при достижении заданного уровня жидкости', 'world:hydraulics/590');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_pump_port_plate', 2, 'fact', 'fact', '', 'Распределительная плита насоса отделяет зоны всасывания и нагнетания.', 'world:hydraulics/590'),
  ('obj:hydraulic_pump_swash_plate', 2, 'fact', 'fact', '', 'Наклон диска насоса влияет на ход поршней и подачу.', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_tie_rod', 2, 'fact', 'fact', '', 'Стяжные шпильки удерживают крышки гидроцилиндра под нагрузкой.', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_stop_tube', 2, 'fact', 'fact', '', 'Ограничительная трубка предотвращает чрезмерное перемещение поршня.', 'world:hydraulics/590'),
  ('obj:hydraulic_cylinder_cushion_orifice', 2, 'fact', 'fact', '', 'Амортизирующее отверстие уменьшает скорость поршня перед концом хода.', 'world:hydraulics/590'),
  ('obj:hydraulic_valve_spring', 2, 'fact', 'fact', '', 'Клапанная пружина создаёт усилие закрытия клапана.', 'world:hydraulics/590'),
  ('obj:hydraulic_valve_seat', 2, 'fact', 'fact', '', 'Клапанное седло участвует в герметичном перекрытии потока.', 'world:hydraulics/590'),
  ('obj:hydraulic_manifold_port', 2, 'fact', 'fact', '', 'Порт коллектора соединяют с трубой, рукавом или аппаратом.', 'world:hydraulics/590'),
  ('obj:hydraulic_accumulator_valve', 2, 'fact', 'fact', '', 'Запорный клапан позволяет отсоединить гидроаккумулятор для обслуживания.', 'world:hydraulics/590'),
  ('obj:hydraulic_gas_charging_valve', 2, 'fact', 'fact', '', 'Газозарядный клапан удерживает газ в аккумуляторе после зарядки.', 'world:hydraulics/590'),
  ('obj:hydraulic_pressure_relief_cartridge', 2, 'fact', 'fact', '', 'Предохранительный картридж открывает путь жидкости при чрезмерном давлении.', 'world:hydraulics/590'),
  ('obj:hydraulic_line_connector', 2, 'fact', 'fact', '', 'Линейный соединитель уменьшает утечку в месте стыка гидролинии.', 'world:hydraulics/590'),
  ('obj:hydraulic_reservoir_drain_plug', 2, 'fact', 'fact', '', 'Сливную пробку снимают для удаления рабочей жидкости из резервуара.', 'world:hydraulics/590'),
  ('obj:hydraulic_fluid_level_switch', 2, 'fact', 'fact', '', 'Уровневой выключатель подаёт сигнал при недостаточном уровне рабочей жидкости.', 'world:hydraulics/590');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_port_plate', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_swash_plate', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_tie_rod', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_stop_tube', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_cushion_orifice', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_spring', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_seat', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_manifold_port', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator_valve', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_gas_charging_valve', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_relief_cartridge', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line_connector', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir_drain_plug', 'world:hydraulics/590'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_level_switch', 'world:hydraulics/590');
