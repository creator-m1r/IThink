-- Гидравлика, задача 530: дополнительные виды, части и явления гидросистем.
-- Источники: ISO 4413, ISO 1219-1, Parker Hydraulic Technology Handbook.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/530';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/530';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/530';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/530';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_filter_housing', 'object', 'корпус', 'гидравлический фильтра', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_suction_strainer', 'object', 'фильтр', 'гидравлический всасывающий', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_filter_bypass_valve', 'object', 'клапан', 'гидравлический перепускной фильтра', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_servo_valve', 'object', 'клапан', 'гидравлический сервоклапан', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_linear_actuator', 'object', 'исполнитель', 'гидравлический линейный', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_shock_absorber', 'object', 'амортизатор', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_flow_control_block', 'object', 'блок', 'гидравлический управления потоком', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_oil_cooler', 'object', 'охладитель', 'гидравлический масла', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_fluid_heater', 'object', 'нагреватель', 'гидравлический жидкости', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_deaeration', 'object', 'деаэрация', 'гидравлическая жидкости', '', 'f', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_fluid_foaming', 'object', 'вспенивание', 'гидравлическое жидкости', '', 'n', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_water_contamination', 'object', 'загрязнение', 'гидравлическое водой', '', 'n', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_pressure_spike', 'object', 'скачок', 'гидравлический давления', '', 'm', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_flow_pulsation', 'object', 'пульсация', 'гидравлическая потока', '', 'f', 'kb', 'world:hydraulics/530', 'kb', NULL),
  ('obj:hydraulic_pressure_switching', 'object', 'переключение', 'гидравлическое давления', '', 'n', 'kb', 'world:hydraulics/530', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_filter_housing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_suction_strainer', 'is_a', 'obj:filter', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_filter_bypass_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_servo_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_linear_actuator', 'is_a', 'obj:hydraulic_actuator', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_shock_absorber', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_flow_control_block', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_oil_cooler', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_fluid_heater', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_deaeration', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_fluid_foaming', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_water_contamination', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_pressure_spike', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_flow_pulsation', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_pressure_switching', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_filter_housing', 'part_of', 'obj:hydraulic_filter', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_suction_strainer', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_filter_bypass_valve', 'part_of', 'obj:hydraulic_filter', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_servo_valve', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_linear_actuator', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_shock_absorber', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_flow_control_block', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_oil_cooler', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_fluid_heater', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_servo_valve', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_linear_actuator', 'used_for', 'act:move', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_flow_control_block', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_oil_cooler', 'used_for', 'act:process', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_fluid_heater', 'used_for', 'act:process', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_suction_strainer', 'used_for', 'act:process', NULL, 3, 'kb', 'world:hydraulics/530', 'kb'),
  ('obj:hydraulic_filter_bypass_valve', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/530', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_filter_housing', 1, 'essential', 'is_a', 'obj:part', 'гидравлический фильтра корпус — деталь, которая удерживает фильтрующий элемент и направляет поток жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_suction_strainer', 1, 'essential', 'is_a', 'obj:filter', 'гидравлический всасывающий фильтр — фильтр, который задерживает крупные частицы перед входом жидкости в насос.', 'world:hydraulics/530'),
  ('obj:hydraulic_filter_bypass_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический перепускной фильтра клапан — клапан, который открывает обход фильтра при чрезмерном сопротивлении.', 'world:hydraulics/530'),
  ('obj:hydraulic_servo_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический сервоклапан клапан — клапан, который точно регулирует поток по управляющему сигналу.', 'world:hydraulics/530'),
  ('obj:hydraulic_linear_actuator', 1, 'essential', 'is_a', 'obj:hydraulic_actuator', 'гидравлический линейный исполнитель — гидравлический исполнитель, создающий прямолинейное перемещение.', 'world:hydraulics/530'),
  ('obj:hydraulic_shock_absorber', 1, 'essential', 'is_a', 'obj:device', 'гидравлический амортизатор — устройство, которое уменьшает колебания сопротивлением потоку жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_flow_control_block', 1, 'essential', 'is_a', 'obj:device', 'гидравлический управления потоком блок — устройство, объединяющее элементы для регулирования потока жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_oil_cooler', 1, 'essential', 'is_a', 'obj:device', 'гидравлический масла охладитель — устройство, которое отводит тепло от рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_fluid_heater', 1, 'essential', 'is_a', 'obj:device', 'гидравлический жидкости нагреватель — устройство, которое передаёт тепло рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_deaeration', 1, 'essential', 'is_a', 'obj:phenomenon', 'гидравлическая жидкости деаэрация — явление удаления растворённого или захваченного воздуха из рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_fluid_foaming', 1, 'essential', 'is_a', 'obj:phenomenon', 'гидравлическое жидкости вспенивание — явление образования пузырьков газа в рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_water_contamination', 1, 'essential', 'is_a', 'obj:phenomenon', 'гидравлическое водой загрязнение — явление присутствия воды в рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_pressure_spike', 1, 'essential', 'is_a', 'obj:phenomenon', 'гидравлический давления скачок — явление быстрого кратковременного увеличения давления в гидросистеме.', 'world:hydraulics/530'),
  ('obj:hydraulic_flow_pulsation', 1, 'essential', 'is_a', 'obj:phenomenon', 'гидравлическая потока пульсация — явление периодического изменения расхода жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_pressure_switching', 1, 'essential', 'is_a', 'obj:notion', 'гидравлическое давления переключение — понятие об изменении направления или уровня давления между контурами.', 'world:hydraulics/530');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_filter_housing', 2, 'fact', 'fact', '', 'Корпус фильтра удерживает фильтрующий элемент под рабочим давлением.', 'world:hydraulics/530'),
  ('obj:hydraulic_suction_strainer', 2, 'fact', 'fact', '', 'Всасывающий фильтр защищает насос от крупных загрязнений.', 'world:hydraulics/530'),
  ('obj:hydraulic_filter_bypass_valve', 2, 'fact', 'fact', '', 'Перепускной клапан фильтра снижает перепад давления при засорении фильтра.', 'world:hydraulics/530'),
  ('obj:hydraulic_servo_valve', 2, 'fact', 'fact', '', 'Сервоклапан изменяет расход по управляющему сигналу.', 'world:hydraulics/530'),
  ('obj:hydraulic_linear_actuator', 2, 'fact', 'fact', '', 'Линейный исполнитель перемещает шток или рабочий орган по прямой линии.', 'world:hydraulics/530'),
  ('obj:hydraulic_shock_absorber', 2, 'fact', 'fact', '', 'Гидравлический амортизатор превращает часть энергии движения в тепло.', 'world:hydraulics/530'),
  ('obj:hydraulic_flow_control_block', 2, 'fact', 'fact', '', 'Блок управления потоком объединяет клапаны и каналы одного контура.', 'world:hydraulics/530'),
  ('obj:hydraulic_oil_cooler', 2, 'fact', 'fact', '', 'Охладитель масла уменьшает температуру рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_fluid_heater', 2, 'fact', 'fact', '', 'Нагреватель жидкости повышает температуру рабочей жидкости перед запуском системы.', 'world:hydraulics/530'),
  ('obj:hydraulic_deaeration', 2, 'fact', 'fact', '', 'Деаэрация уменьшает содержание воздуха в рабочей жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_fluid_foaming', 2, 'fact', 'fact', '', 'Вспенивание жидкости ухудшает передачу давления в гидросистеме.', 'world:hydraulics/530'),
  ('obj:hydraulic_water_contamination', 2, 'fact', 'fact', '', 'Вода в рабочей жидкости может вызывать коррозию и изменение свойств жидкости.', 'world:hydraulics/530'),
  ('obj:hydraulic_pressure_spike', 2, 'fact', 'fact', '', 'Скачок давления возникает при резком изменении скорости потока или закрытии клапана.', 'world:hydraulics/530'),
  ('obj:hydraulic_flow_pulsation', 2, 'fact', 'fact', '', 'Пульсация потока создаёт периодические колебания давления.', 'world:hydraulics/530'),
  ('obj:hydraulic_pressure_switching', 2, 'fact', 'fact', '', 'Переключение давления изменяет состояние гидравлического контура.', 'world:hydraulics/530');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_housing', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_suction_strainer', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_bypass_valve', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_servo_valve', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_linear_actuator', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_shock_absorber', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_control_block', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil_cooler', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_heater', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_deaeration', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_foaming', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_water_contamination', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_spike', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_pulsation', 'world:hydraulics/530'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_switching', 'world:hydraulics/530');
