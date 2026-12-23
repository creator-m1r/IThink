-- Гидравлика, задача 540: дополнительные значения и связи для компонентов и явлений.
-- Источники: ISO 4413, ISO 1219-1, Parker Hydraulic Technology Handbook.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/540';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/540';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_filter_housing', 'has_part', 'obj:hydraulic_filter_element', 1, 1, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_filter_housing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_suction_strainer', 'has_part', 'obj:hydraulic_filter_element', 1, 3, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_servo_valve', 'has_quality', 'obj:pressure', NULL, 4, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_linear_actuator', 'has_quality', 'obj:force', NULL, 6, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_linear_actuator', 'has_part', 'obj:hydraulic_cylinder', 1, 7, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_shock_absorber', 'has_quality', 'obj:temperature', NULL, 8, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_flow_control_block', 'has_part', 'obj:valve', 1, 10, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_oil_cooler', 'has_quality', 'obj:temperature', NULL, 11, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_oil_cooler', 'used_for', 'act:process', NULL, 12, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_fluid_heater', 'has_quality', 'obj:temperature', NULL, 13, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_fluid_heater', 'used_for', 'act:process', NULL, 14, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_deaeration', 'used_for', 'act:clean', NULL, 15, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_fluid_foaming', 'has_quality', 'obj:pressure', NULL, 16, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_water_contamination', 'has_quality', 'obj:density', NULL, 17, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_pressure_spike', 'has_quality', 'obj:pressure', NULL, 18, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_flow_pulsation', 'has_quality', 'obj:pressure', NULL, 19, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:hydraulic_pressure_switching', 'used_for', 'act:control', NULL, 20, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:device', 'disjoint', 'obj:phenomenon', NULL, 21, 'kb', 'world:hydraulics/540', 'kb'),
  ('obj:part', 'disjoint', 'obj:phenomenon', NULL, 22, 'kb', 'world:hydraulics/540', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_filter_housing', 3, 'fact', 'fact', '', 'Корпус фильтра соединяет входной и выходной каналы вокруг фильтрующего элемента.', 'world:hydraulics/540'),
  ('obj:hydraulic_suction_strainer', 3, 'fact', 'fact', '', 'Всасывающий фильтр устанавливают перед входом насоса.', 'world:hydraulics/540'),
  ('obj:hydraulic_filter_bypass_valve', 3, 'fact', 'fact', '', 'Перепускной клапан открывает обходной путь при большом сопротивлении фильтра.', 'world:hydraulics/540'),
  ('obj:hydraulic_servo_valve', 3, 'fact', 'fact', '', 'Сервоклапан регулирует расход рабочей жидкости управляющим сигналом.', 'world:hydraulics/540'),
  ('obj:hydraulic_linear_actuator', 3, 'fact', 'fact', '', 'Линейный исполнитель преобразует энергию давления в прямолинейное движение.', 'world:hydraulics/540'),
  ('obj:hydraulic_shock_absorber', 3, 'fact', 'fact', '', 'Гидравлический амортизатор замедляет движение сопротивлением потоку жидкости.', 'world:hydraulics/540'),
  ('obj:hydraulic_flow_control_block', 3, 'fact', 'fact', '', 'Блок управления потоком изменяет расход в гидравлическом контуре.', 'world:hydraulics/540'),
  ('obj:hydraulic_oil_cooler', 3, 'fact', 'fact', '', 'Охладитель масла передаёт тепло от рабочей жидкости окружающей среде.', 'world:hydraulics/540'),
  ('obj:hydraulic_fluid_heater', 3, 'fact', 'fact', '', 'Нагреватель жидкости передаёт тепло рабочей жидкости.', 'world:hydraulics/540'),
  ('obj:hydraulic_deaeration', 3, 'fact', 'fact', '', 'Деаэрация удаляет растворённый и захваченный воздух из рабочей жидкости.', 'world:hydraulics/540'),
  ('obj:hydraulic_fluid_foaming', 3, 'fact', 'fact', '', 'Вспенивание образует пузырьки газа в рабочей жидкости.', 'world:hydraulics/540'),
  ('obj:hydraulic_water_contamination', 3, 'fact', 'fact', '', 'Вода в рабочей жидкости ускоряет коррозию металлических деталей.', 'world:hydraulics/540'),
  ('obj:hydraulic_pressure_spike', 3, 'fact', 'fact', '', 'Скачок давления кратковременно повышает нагрузку на детали гидросистемы.', 'world:hydraulics/540'),
  ('obj:hydraulic_flow_pulsation', 3, 'fact', 'fact', '', 'Пульсация потока вызывает периодические изменения давления.', 'world:hydraulics/540'),
  ('obj:hydraulic_pressure_switching', 3, 'fact', 'fact', '', 'Переключение давления переводит поток между гидравлическими контурами.', 'world:hydraulics/540');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_element', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:pressure', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:force', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:density', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:device', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:phenomenon', 'world:hydraulics/540'),
  ('dom:technology.hydraulics', 'obj:part', 'world:hydraulics/540');
