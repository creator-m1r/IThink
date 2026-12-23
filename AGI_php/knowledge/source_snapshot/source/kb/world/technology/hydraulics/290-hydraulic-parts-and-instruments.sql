-- Гидравлика, задача 290: дополнительные виды, части и приборы.
-- Метка строк — source = 'world:hydraulics/290'.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/290';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/290';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/290';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/290';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_cylinder_piston', 'object', 'поршень', 'цилиндровый гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_motor_shaft', 'object', 'вал', 'моторный гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_valve_body', 'object', 'корпус', 'клапанный гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_pump_body', 'object', 'корпус', 'насосный гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_reservoir_cover', 'object', 'крышка', 'резервуарный гидравлический', '', 'f', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_fluid_level_sensor', 'object', 'датчик', 'гидравлический уровня', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_fluid_level_indicator', 'object', 'указатель', 'гидравлический уровня', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_fluid_temperature_sensor', 'object', 'датчик', 'гидравлический температуры', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_line_fitting', 'object', 'соединение', 'гидравлическое трубопроводное', '', 'n', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_hose_fitting', 'object', 'наконечник', 'гидравлический шланговый', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_accumulator_shell', 'object', 'оболочка', 'гидроаккумуляторная', '', 'f', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_accumulator_gas_valve', 'object', 'клапан', 'газовый гидроаккумуляторный', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_cylinder_guide', 'object', 'деталь', 'гидроцилиндровая направляющая', '', 'f', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_pump_bearing', 'object', 'подшипник', 'насосный гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL),
  ('obj:hydraulic_motor_bearing', 'object', 'подшипник', 'моторный гидравлический', '', 'm', 'kb', 'world:hydraulics/290', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_cylinder_piston', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_motor_shaft', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_valve_body', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_pump_body', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_reservoir_cover', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_level_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_level_indicator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_temperature_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_line_fitting', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_hose_fitting', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_accumulator_shell', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_accumulator_gas_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_cylinder_guide', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_pump_bearing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_motor_bearing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_cylinder_piston', 'part_of', 'obj:hydraulic_cylinder', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_motor_shaft', 'part_of', 'obj:hydraulic_motor', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_valve_body', 'part_of', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_pump_body', 'part_of', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_reservoir_cover', 'part_of', 'obj:hydraulic_reservoir', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_level_sensor', 'part_of', 'obj:hydraulic_reservoir', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_level_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_level_indicator', 'part_of', 'obj:hydraulic_reservoir', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_fluid_temperature_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_line_fitting', 'part_of', 'obj:hydraulic_line', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_hose_fitting', 'part_of', 'obj:hose', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_accumulator_shell', 'part_of', 'obj:hydraulic_accumulator', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_accumulator_gas_valve', 'part_of', 'obj:hydraulic_accumulator', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_cylinder_guide', 'part_of', 'obj:hydraulic_cylinder_head', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_pump_bearing', 'part_of', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/290', 'kb'),
  ('obj:hydraulic_motor_bearing', 'part_of', 'obj:hydraulic_motor', NULL, 1, 'kb', 'world:hydraulics/290', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_cylinder_piston', 1, 'essential', 'is_a', 'obj:part', 'цилиндровый гидравлический поршень — деталь, которая разделяет полости цилиндра и воспринимает давление жидкости', 'world:hydraulics/290'),
  ('obj:hydraulic_motor_shaft', 1, 'essential', 'is_a', 'obj:part', 'моторный гидравлический вал — деталь, которая передаёт вращение от рабочего органа гидромотора', 'world:hydraulics/290'),
  ('obj:hydraulic_valve_body', 1, 'essential', 'is_a', 'obj:part', 'клапанный гидравлический корпус — деталь с каналами и посадочными местами клапана', 'world:hydraulics/290'),
  ('obj:hydraulic_pump_body', 1, 'essential', 'is_a', 'obj:part', 'насосный гидравлический корпус — деталь, которая содержит рабочие полости и каналы насоса', 'world:hydraulics/290'),
  ('obj:hydraulic_reservoir_cover', 1, 'essential', 'is_a', 'obj:part', 'резервуарная гидравлическая крышка — деталь, которая закрывает бак рабочей жидкости', 'world:hydraulics/290'),
  ('obj:hydraulic_fluid_level_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'гидравлический уровня датчик жидкости — датчик, который определяет высоту рабочей жидкости в баке', 'world:hydraulics/290'),
  ('obj:hydraulic_fluid_level_indicator', 1, 'essential', 'is_a', 'obj:device', 'гидравлический уровня указатель жидкости — устройство, которое показывает высоту рабочей жидкости в баке', 'world:hydraulics/290'),
  ('obj:hydraulic_fluid_temperature_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'гидравлический температуры датчик жидкости — датчик, который измеряет температуру рабочей жидкости', 'world:hydraulics/290'),
  ('obj:hydraulic_line_fitting', 1, 'essential', 'is_a', 'obj:part', 'гидравлическое трубопроводное соединение — деталь, которая соединяет участки гидролинии', 'world:hydraulics/290'),
  ('obj:hydraulic_hose_fitting', 1, 'essential', 'is_a', 'obj:part', 'гидравлический шланговый наконечник — деталь, которая присоединяет шланг к аппарату или трубопроводу', 'world:hydraulics/290'),
  ('obj:hydraulic_accumulator_shell', 1, 'essential', 'is_a', 'obj:part', 'гидроаккумуляторная оболочка — прочная деталь, которая удерживает жидкость и газ под давлением', 'world:hydraulics/290'),
  ('obj:hydraulic_accumulator_gas_valve', 1, 'essential', 'is_a', 'obj:valve', 'газовый гидроаккумуляторный клапан — клапан, который запирает газовую полость аккумулятора', 'world:hydraulics/290'),
  ('obj:hydraulic_cylinder_guide', 1, 'essential', 'is_a', 'obj:part', 'гидроцилиндровая направляющая деталь — деталь, которая направляет шток при движении', 'world:hydraulics/290'),
  ('obj:hydraulic_pump_bearing', 1, 'essential', 'is_a', 'obj:part', 'насосный гидравлический подшипник — деталь, которая поддерживает вращающийся вал насоса', 'world:hydraulics/290'),
  ('obj:hydraulic_motor_bearing', 1, 'essential', 'is_a', 'obj:part', 'моторный гидравлический подшипник — деталь, которая поддерживает вращающийся вал гидромотора', 'world:hydraulics/290');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_piston', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_shaft', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_body', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_body', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir_cover', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_level_sensor', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_level_indicator', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_temperature_sensor', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line_fitting', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_hose_fitting', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator_shell', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator_gas_valve', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_guide', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_bearing', 'world:hydraulics/290'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_bearing', 'world:hydraulics/290');
