-- Гидравлика, задача 650: дополнительные виды и части гидросистем.
-- Метка строк — source = 'world:hydraulics/650'.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/650';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/650';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/650';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/650';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:hydraulics/650';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_cylinder_mount', 'object', 'крепление', 'цилиндровый гидравлический', '', 'n', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_cylinder_wiper', 'object', 'скребок', 'штоковый гидравлический', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_tank_baffle', 'object', 'перегородка', 'баковая гидравлическая', '', 'f', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_tank_drain', 'object', 'слив', 'баковый гидравлический', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_air_bleed_valve', 'object', 'клапан', 'воздушный гидравлический', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_pressure_test_adapter', 'object', 'адаптер', 'гидравлический контрольный', 'давления:gen_sg', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_flow_restrictor', 'object', 'ограничитель', 'гидравлический потоковый', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_pipe_bend', 'object', 'отвод', 'трубопроводный гидравлический', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_pump_coupling', 'object', 'муфта', 'насосная гидравлическая', '', 'f', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_motor_case_drain', 'object', 'дренаж', 'корпусной гидромоторный', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_valve_handle', 'object', 'рукоятка', 'клапанная гидравлическая', '', 'f', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_filter_clog_indicator', 'object', 'индикатор', 'гидравлический фильтровый', 'засорения:gen_sg', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_tank_temperature_sensor', 'object', 'датчик', 'гидравлический баковый температурный', '', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL),
  ('obj:hydraulic_line_pressure_switch', 'object', 'выключатель', 'гидравлический линейный', 'давления:gen_sg', 'm', 'kb', 'world:hydraulics/650', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_cylinder_mount', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_cylinder_mount', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_cylinder_mount', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_cylinder_wiper', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_cylinder_wiper', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_cylinder_wiper', 'made_of', 'obj:rubber', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_baffle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_baffle', 'part_of', 'obj:hydraulic_tank', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_drain', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_drain', 'part_of', 'obj:hydraulic_tank', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_air_bleed_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_air_bleed_valve', 'part_of', 'obj:hydraulic_system', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pressure_test_adapter', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pressure_test_adapter', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pressure_test_adapter', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_flow_restrictor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_flow_restrictor', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_flow_restrictor', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pipe_bend', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pipe_bend', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pump_coupling', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_pump_coupling', 'part_of', 'obj:hydraulic_pump', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_motor_case_drain', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_motor_case_drain', 'part_of', 'obj:hydraulic_motor', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_valve_handle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_valve_handle', 'part_of', 'obj:valve', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_filter_clog_indicator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_filter_clog_indicator', 'part_of', 'obj:hydraulic_filter', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_filter_clog_indicator', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_temperature_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_temperature_sensor', 'part_of', 'obj:hydraulic_tank', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_tank_temperature_sensor', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_line_pressure_switch', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_line_pressure_switch', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/650', 'kb'),
  ('obj:hydraulic_line_pressure_switch', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_cylinder_mount', 1, 'essential', 'is_a', 'obj:part', 'Цилиндровое гидравлическое крепление — деталь, которая присоединяет гидроцилиндр к конструкции.', 'world:hydraulics/650'),
  ('obj:hydraulic_cylinder_wiper', 1, 'essential', 'is_a', 'obj:part', 'Штоковый гидравлический скребок — деталь, которая снимает загрязнения со штока при его втягивании.', 'world:hydraulics/650'),
  ('obj:hydraulic_tank_baffle', 1, 'essential', 'is_a', 'obj:part', 'Баковая гидравлическая перегородка — деталь, которая разделяет зоны жидкости внутри бака.', 'world:hydraulics/650'),
  ('obj:hydraulic_tank_drain', 1, 'essential', 'is_a', 'obj:part', 'Баковый гидравлический слив — деталь, через которую удаляют рабочую жидкость из бака.', 'world:hydraulics/650'),
  ('obj:hydraulic_air_bleed_valve', 1, 'essential', 'is_a', 'obj:valve', 'Воздушный гидравлический клапан — клапан, который выпускает воздух из гидросистемы.', 'world:hydraulics/650'),
  ('obj:hydraulic_pressure_test_adapter', 1, 'essential', 'is_a', 'obj:part', 'Гидравлический контрольный адаптер давления — деталь, которая соединяет измерительный прибор с гидролинией.', 'world:hydraulics/650'),
  ('obj:hydraulic_flow_restrictor', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический потоковый ограничитель — устройство, которое уменьшает проходное сечение для ограничения расхода жидкости.', 'world:hydraulics/650'),
  ('obj:hydraulic_pipe_bend', 1, 'essential', 'is_a', 'obj:part', 'Трубопроводный гидравлический отвод — деталь, которая изменяет направление гидролинии.', 'world:hydraulics/650'),
  ('obj:hydraulic_pump_coupling', 1, 'essential', 'is_a', 'obj:device', 'Насосная гидравлическая муфта — устройство, которое передаёт вращение от привода к насосу.', 'world:hydraulics/650'),
  ('obj:hydraulic_motor_case_drain', 1, 'essential', 'is_a', 'obj:part', 'Корпусной гидромоторный дренаж — деталь, которая отводит утечки из корпуса гидромотора.', 'world:hydraulics/650'),
  ('obj:hydraulic_valve_handle', 1, 'essential', 'is_a', 'obj:part', 'Клапанная гидравлическая рукоятка — деталь, которой вручную изменяют положение клапана.', 'world:hydraulics/650'),
  ('obj:hydraulic_filter_clog_indicator', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический фильтровый индикатор засорения — устройство, которое показывает увеличение сопротивления фильтра.', 'world:hydraulics/650'),
  ('obj:hydraulic_tank_temperature_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'Гидравлический баковый температурный датчик — датчик, который измеряет температуру рабочей жидкости в баке.', 'world:hydraulics/650'),
  ('obj:hydraulic_line_pressure_switch', 1, 'essential', 'is_a', 'obj:device', 'Гидравлический линейный выключатель давления — устройство, которое переключает электрический сигнал при достижении заданного давления.', 'world:hydraulics/650');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_mount', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_wiper', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_tank_baffle', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_tank_drain', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_air_bleed_valve', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_test_adapter', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_restrictor', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pipe_bend', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_coupling', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_case_drain', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_handle', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_clog_indicator', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_tank_temperature_sensor', 'world:hydraulics/650'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line_pressure_switch', 'world:hydraulics/650');
