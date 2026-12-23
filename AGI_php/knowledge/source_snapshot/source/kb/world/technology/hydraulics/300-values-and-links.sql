-- Гидравлика, задача 300: значения и связи для деталей приборов.
-- Метка строк — source = 'world:hydraulics/300'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/300';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_cylinder_piston', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_cylinder_piston', 'has_quality', 'obj:force', NULL, 2, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_motor_shaft', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_valve_body', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_pump_body', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_reservoir_cover', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_fluid_level_indicator', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_fluid_temperature_sensor', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_line_fitting', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_hose_fitting', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_accumulator_shell', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_accumulator_gas_valve', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_cylinder_guide', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_pump_bearing', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/300', 'kb'),
  ('obj:hydraulic_motor_bearing', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_cylinder_piston', 1, 'essential', 'is_a', 'obj:part', 'цилиндровый гидравлический поршень — деталь, которая разделяет рабочие полости цилиндра и воспринимает давление жидкости', 'world:hydraulics/300'),
  ('obj:hydraulic_cylinder_piston', 2, 'fact', 'fact', '', 'Поршень гидроцилиндра разделяет рабочие полости и воспринимает давление жидкости.', 'world:hydraulics/300'),
  ('obj:hydraulic_motor_shaft', 1, 'essential', 'is_a', 'obj:part', 'моторный гидравлический вал — деталь, которая передаёт вращение от рабочего органа к внешнему механизму', 'world:hydraulics/300'),
  ('obj:hydraulic_motor_shaft', 2, 'fact', 'fact', '', 'Вал гидромотора передаёт вращение от рабочего органа к внешнему механизму.', 'world:hydraulics/300'),
  ('obj:hydraulic_valve_body', 1, 'essential', 'is_a', 'obj:part', 'клапанный гидравлический корпус — деталь, которая содержит каналы и посадочные места клапана', 'world:hydraulics/300'),
  ('obj:hydraulic_valve_body', 2, 'fact', 'fact', '', 'Корпус гидравлического клапана содержит каналы и посадочные места деталей клапана.', 'world:hydraulics/300'),
  ('obj:hydraulic_pump_body', 1, 'essential', 'is_a', 'obj:part', 'насосный гидравлический корпус — деталь, которая содержит рабочие полости и каналы насоса', 'world:hydraulics/300'),
  ('obj:hydraulic_pump_body', 2, 'fact', 'fact', '', 'Корпус гидравлического насоса содержит рабочие полости и каналы насоса.', 'world:hydraulics/300'),
  ('obj:hydraulic_reservoir_cover', 1, 'essential', 'is_a', 'obj:part', 'резервуарная гидравлическая крышка — деталь, которая закрывает бак рабочей жидкости', 'world:hydraulics/300'),
  ('obj:hydraulic_reservoir_cover', 2, 'fact', 'fact', '', 'Крышка гидравлического резервуара закрывает бак и ограничивает загрязнение рабочей жидкости.', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_level_indicator', 1, 'essential', 'is_a', 'obj:device', 'гидравлический уровня указатель жидкости — устройство, которое показывает высоту жидкости в баке', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_level_indicator', 2, 'fact', 'fact', '', 'Указатель уровня рабочей жидкости показывает высоту жидкости в баке.', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_temperature_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'гидравлический температуры датчик жидкости — датчик, который измеряет температуру жидкости', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_temperature_sensor', 2, 'fact', 'fact', '', 'Датчик температуры рабочей жидкости измеряет её температуру.', 'world:hydraulics/300'),
  ('obj:hydraulic_line_fitting', 1, 'essential', 'is_a', 'obj:part', 'гидравлическое трубопроводное соединение — деталь, которая соединяет участки гидролинии', 'world:hydraulics/300'),
  ('obj:hydraulic_line_fitting', 2, 'fact', 'fact', '', 'Трубопроводное гидравлическое соединение соединяет участки гидролинии.', 'world:hydraulics/300'),
  ('obj:hydraulic_hose_fitting', 1, 'essential', 'is_a', 'obj:part', 'гидравлический шланговый наконечник — деталь, которая присоединяет шланг к аппарату или трубопроводу', 'world:hydraulics/300'),
  ('obj:hydraulic_hose_fitting', 2, 'fact', 'fact', '', 'Наконечник гидравлического шланга присоединяет шланг к аппарату или трубопроводу.', 'world:hydraulics/300'),
  ('obj:hydraulic_accumulator_shell', 1, 'essential', 'is_a', 'obj:part', 'гидроаккумуляторная оболочка — деталь, которая удерживает жидкость и газ под давлением', 'world:hydraulics/300'),
  ('obj:hydraulic_accumulator_shell', 2, 'fact', 'fact', '', 'Оболочка гидроаккумулятора удерживает жидкость и газ под давлением.', 'world:hydraulics/300'),
  ('obj:hydraulic_accumulator_gas_valve', 1, 'essential', 'is_a', 'obj:valve', 'газовый гидроаккумуляторный клапан — клапан, который запирает газовую полость аккумулятора', 'world:hydraulics/300'),
  ('obj:hydraulic_accumulator_gas_valve', 2, 'fact', 'fact', '', 'Газовый клапан гидроаккумулятора запирает газовую полость аккумулятора.', 'world:hydraulics/300'),
  ('obj:hydraulic_cylinder_guide', 1, 'essential', 'is_a', 'obj:part', 'гидроцилиндровая направляющая деталь — деталь, которая направляет шток при движении', 'world:hydraulics/300'),
  ('obj:hydraulic_cylinder_guide', 2, 'fact', 'fact', '', 'Направляющая гидроцилиндра направляет шток при движении.', 'world:hydraulics/300'),
  ('obj:hydraulic_pump_bearing', 1, 'essential', 'is_a', 'obj:part', 'насосный гидравлический подшипник — деталь, которая поддерживает вращающийся вал насоса', 'world:hydraulics/300'),
  ('obj:hydraulic_pump_bearing', 2, 'fact', 'fact', '', 'Подшипник гидравлического насоса поддерживает вращающийся вал насоса.', 'world:hydraulics/300'),
  ('obj:hydraulic_motor_bearing', 1, 'essential', 'is_a', 'obj:part', 'моторный гидравлический подшипник — деталь, которая поддерживает вращающийся вал гидромотора', 'world:hydraulics/300'),
  ('obj:hydraulic_motor_bearing', 2, 'fact', 'fact', '', 'Подшипник гидромотора поддерживает вращающийся вал гидромотора.', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_level_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'гидравлический уровня датчик жидкости — датчик, который определяет высоту жидкости в баке', 'world:hydraulics/300'),
  ('obj:hydraulic_fluid_level_sensor', 2, 'fact', 'fact', '', 'Датчик уровня рабочей жидкости определяет высоту жидкости в баке.', 'world:hydraulics/300');
