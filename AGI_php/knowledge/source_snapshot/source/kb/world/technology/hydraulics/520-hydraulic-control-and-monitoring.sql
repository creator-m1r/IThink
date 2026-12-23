-- Гидравлика, задача 520: управление, диагностика и испытания гидросистем.
-- Источники: ISO 4413, ISO 1219-1, ISO 10770-1.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/520';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/520';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/520';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_pressure_compensated_pump', 'object', 'насос', 'гидравлический компенсируемый давлением', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_pressure_compensated_flow_valve', 'object', 'клапан', 'гидравлический дроссельный компенсируемый давлением', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_pilot_operated_relief_valve', 'object', 'клапан', 'гидравлический предохранительный пилотный', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_load_holding_valve', 'object', 'клапан', 'гидравлический удерживающий нагрузку', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_brake_valve', 'object', 'клапан', 'гидравлический тормозной', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_motor_controller', 'object', 'регулятор', 'гидравлический гидромотора', 'гидромотор:gen_sg', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_cylinder_position_sensor', 'object', 'датчик', 'гидравлический положения цилиндра', 'положение:gen_sg', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_oil_temperature_controller', 'object', 'регулятор', 'гидравлический температуры масла', 'температура:gen_sg', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_fluid_condition_monitor', 'object', 'монитор', 'гидравлический состояния жидкости', 'жидкость:gen_sg', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_energy_recovery_unit', 'object', 'установка', 'гидравлическая рекуперационная', '', 'f', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_line_accumulator', 'object', 'аккумулятор', 'гидравлический линейный', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_pressure_test_bench', 'object', 'стенд', 'гидравлический испытательный', '', 'm', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_flow_metering', 'object', 'измерение', 'гидравлическое расхода', 'расход:gen_sg', 'n', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_actuator_feedback', 'object', 'связь', 'гидравлический исполнительный обратный', 'исполнитель:gen_sg', 'f', 'kb', 'world:hydraulics/520', 'kb', NULL),
  ('obj:hydraulic_system_simulation', 'object', 'моделирование', 'гидравлическое системы', 'система:gen_sg', 'n', 'kb', 'world:hydraulics/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_pressure_compensated_pump', 'is_a', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_pressure_compensated_flow_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_pilot_operated_relief_valve', 'is_a', 'obj:relief_valve', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_load_holding_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_brake_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_motor_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_cylinder_position_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_oil_temperature_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_fluid_condition_monitor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_energy_recovery_unit', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_line_accumulator', 'is_a', 'obj:hydraulic_accumulator', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_pressure_test_bench', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_flow_metering', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_actuator_feedback', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/520', 'kb'),
  ('obj:hydraulic_system_simulation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_pressure_compensated_pump', 1, 'essential', 'is_a', 'obj:hydraulic_pump', 'гидравлический компенсируемый давлением насос — объёмная машина, поддерживающая заданную подачу при изменении давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_pressure_compensated_flow_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический дроссельный компенсируемый давлением клапан — устройство, поддерживающее расход при изменении нагрузки и давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_pilot_operated_relief_valve', 1, 'essential', 'is_a', 'obj:relief_valve', 'гидравлический предохранительный пилотный клапан — устройство, управляемое малым пилотным потоком для ограничения давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_load_holding_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический удерживающий нагрузку клапан — устройство, удерживающее нагрузку при исчезновении управляющего давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_brake_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический тормозной клапан — устройство, регулирующее поток жидкости при гидравлическом торможении.', 'world:hydraulics/520'),
  ('obj:hydraulic_motor_controller', 1, 'essential', 'is_a', 'obj:device', 'гидравлический гидромотора регулятор гидромотора — устройство, изменяющее режим работы гидромотора.', 'world:hydraulics/520'),
  ('obj:hydraulic_cylinder_position_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'гидравлический положения цилиндра датчик положения — устройство, определяющее положение штока или поршня гидроцилиндра.', 'world:hydraulics/520'),
  ('obj:hydraulic_oil_temperature_controller', 1, 'essential', 'is_a', 'obj:device', 'гидравлический температуры масла регулятор температуры — устройство, поддерживающее температуру гидравлического масла в заданном диапазоне.', 'world:hydraulics/520'),
  ('obj:hydraulic_fluid_condition_monitor', 1, 'essential', 'is_a', 'obj:device', 'гидравлический состояния жидкости монитор жидкости — устройство, оценивающее состояние рабочей жидкости по измеряемым параметрам.', 'world:hydraulics/520'),
  ('obj:hydraulic_energy_recovery_unit', 1, 'essential', 'is_a', 'obj:machine', 'гидравлическая рекуперационная установка — часть гидропривода, возвращающая часть энергии потока в систему.', 'world:hydraulics/520'),
  ('obj:hydraulic_line_accumulator', 1, 'essential', 'is_a', 'obj:hydraulic_accumulator', 'гидравлический линейный аккумулятор — устройство, установленное в гидролинии для накопления жидкости под давлением и сглаживания пульсаций.', 'world:hydraulics/520'),
  ('obj:hydraulic_pressure_test_bench', 1, 'essential', 'is_a', 'obj:machine', 'гидравлический испытательный стенд — установка для проверки компонентов и систем при заданном давлении.', 'world:hydraulics/520'),
  ('obj:hydraulic_flow_metering', 1, 'essential', 'is_a', 'obj:notion', 'гидравлическое расхода измерение расхода — определение расхода жидкости в гидросистеме.', 'world:hydraulics/520'),
  ('obj:hydraulic_actuator_feedback', 1, 'essential', 'is_a', 'obj:notion', 'гидравлическая исполнительная обратная связь исполнителя — передача сведений о положении или движении исполнительного устройства в систему управления.', 'world:hydraulics/520'),
  ('obj:hydraulic_system_simulation', 1, 'essential', 'is_a', 'obj:notion', 'гидравлическое системы моделирование системы — исследование поведения гидросистемы с помощью математической или компьютерной модели.', 'world:hydraulics/520'),
  ('obj:hydraulic_pressure_compensated_pump', 2, 'fact', 'fact', '', 'Компенсируемый насос уменьшает подачу при достижении заданного давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_pressure_compensated_flow_valve', 2, 'fact', 'fact', '', 'Компенсируемый клапан уменьшает влияние изменения нагрузки на расход.', 'world:hydraulics/520'),
  ('obj:hydraulic_pilot_operated_relief_valve', 2, 'fact', 'fact', '', 'Пилотный предохранительный клапан отводит жидкость при превышении установленного давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_load_holding_valve', 2, 'fact', 'fact', '', 'Удерживающий клапан предотвращает самопроизвольное опускание нагрузки.', 'world:hydraulics/520'),
  ('obj:hydraulic_brake_valve', 2, 'fact', 'fact', '', 'Тормозной клапан создаёт противодавление при замедлении гидромотора.', 'world:hydraulics/520'),
  ('obj:hydraulic_motor_controller', 2, 'fact', 'fact', '', 'Регулятор гидромотора может изменять его частоту вращения.', 'world:hydraulics/520'),
  ('obj:hydraulic_cylinder_position_sensor', 2, 'fact', 'fact', '', 'Датчик положения передаёт системе управления сведения о перемещении штока.', 'world:hydraulics/520'),
  ('obj:hydraulic_oil_temperature_controller', 2, 'fact', 'fact', '', 'Регулятор температуры может включать охладитель при нагреве масла.', 'world:hydraulics/520'),
  ('obj:hydraulic_fluid_condition_monitor', 2, 'fact', 'fact', '', 'Монитор состояния помогает обнаруживать загрязнение или перегрев рабочей жидкости.', 'world:hydraulics/520'),
  ('obj:hydraulic_energy_recovery_unit', 2, 'fact', 'fact', '', 'Рекуперационная установка преобразует часть энергии потока в запасённую или полезную энергию.', 'world:hydraulics/520'),
  ('obj:hydraulic_line_accumulator', 2, 'fact', 'fact', '', 'Линейный аккумулятор сглаживает кратковременные изменения давления.', 'world:hydraulics/520'),
  ('obj:hydraulic_pressure_test_bench', 2, 'fact', 'fact', '', 'Испытательный стенд позволяет выявлять утечки при контролируемом давлении.', 'world:hydraulics/520'),
  ('obj:hydraulic_flow_metering', 2, 'fact', 'fact', '', 'Измерение расхода выполняют расходомером или другим прибором для измерения потока.', 'world:hydraulics/520'),
  ('obj:hydraulic_actuator_feedback', 2, 'fact', 'fact', '', 'Обратная связь исполнительного устройства используется для регулирования движения.', 'world:hydraulics/520'),
  ('obj:hydraulic_system_simulation', 2, 'fact', 'fact', '', 'Моделирование позволяет оценивать переходные процессы до изготовления системы.', 'world:hydraulics/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_compensated_pump', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_compensated_flow_valve', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pilot_operated_relief_valve', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_load_holding_valve', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_brake_valve', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_controller', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_position_sensor', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil_temperature_controller', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_condition_monitor', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_energy_recovery_unit', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line_accumulator', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_test_bench', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_metering', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_actuator_feedback', 'world:hydraulics/520'),
  ('dom:technology.hydraulics', 'obj:hydraulic_system_simulation', 'world:hydraulics/520');
