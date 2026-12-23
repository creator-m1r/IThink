-- Гидравлика, задача 180: дополнительные значения и связи компонентов системы.
-- Метка строк — source = 'world:hydraulics/180'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/180';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/180';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_reservoir', 'has_part', 'obj:hydraulic_breather', 1, 4, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_reservoir', 'has_part', 'obj:hydraulic_return_filter', 1, 5, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 4, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_return_filter', 1, 5, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_pressure_reducer', 'used_for', 'act:control', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_pilot_valve', 'used_for', 'act:control', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_pump_controller', 'used_for', 'act:control', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_pressure_compensator', 'used_for', 'act:control', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_load_sensing', 'used_for', 'act:control', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_cylinder_cushion', 'part_of', 'obj:hydraulic_cylinder', NULL, 2, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:valve', 'disjoint', 'obj:hydraulic_line', NULL, 1, 'kb', 'world:hydraulics/180', 'kb'),
  ('obj:hydraulic_decompression', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_reservoir', 3, 'fact', 'fact', '', 'Гидравлический резервуар отделяет пузырьки воздуха и загрязнения от основного потока жидкости.', 'world:hydraulics/180'),
  ('obj:hydraulic_power_unit', 3, 'fact', 'fact', '', 'Гидравлическая силовая станция подаёт рабочую жидкость к исполнительным устройствам.', 'world:hydraulics/180'),
  ('obj:hydraulic_pressure_reducer', 3, 'fact', 'fact', '', 'Понижающий гидравлический регулятор поддерживает заданное давление на выходе.', 'world:hydraulics/180'),
  ('obj:hydraulic_sequence_valve', 3, 'fact', 'fact', '', 'Гидравлический последовательный клапан открывает следующий контур после достижения настроенного давления.', 'world:hydraulics/180'),
  ('obj:hydraulic_counterbalance_valve', 3, 'fact', 'fact', '', 'Гидравлический уравновешивающий клапан удерживает нагрузку при разрыве напорной линии.', 'world:hydraulics/180'),
  ('obj:hydraulic_pilot_valve', 3, 'fact', 'fact', '', 'Гидравлический пилотный клапан получает управляющий сигнал от малого потока.', 'world:hydraulics/180'),
  ('obj:hydraulic_proportional_valve', 3, 'fact', 'fact', '', 'Гидравлический пропорциональный клапан изменяет поток без резкого перехода между положениями.', 'world:hydraulics/180'),
  ('obj:hydraulic_cylinder_cushion', 3, 'fact', 'fact', '', 'Амортизирующее устройство гидроцилиндра замедляет поршень перед концом хода.', 'world:hydraulics/180'),
  ('obj:hydraulic_pump_controller', 3, 'fact', 'fact', '', 'Регулятор гидронасоса изменяет подачу насоса в соответствии с режимом привода.', 'world:hydraulics/180'),
  ('obj:hydraulic_pressure_compensator', 3, 'fact', 'fact', '', 'Гидравлический компенсатор давления согласует подачу насоса с давлением нагрузки.', 'world:hydraulics/180'),
  ('obj:hydraulic_load_sensing', 3, 'fact', 'fact', '', 'Нагрузкозависимое гидравлическое управление использует давление нагрузки для регулирования подачи насоса.', 'world:hydraulics/180'),
  ('obj:hydraulic_contamination', 3, 'fact', 'fact', '', 'Гидравлическое загрязнение ухудшает работу прецизионных пар и клапанов.', 'world:hydraulics/180'),
  ('obj:hydraulic_fluid_temperature', 3, 'fact', 'fact', '', 'Температура рабочей жидкости изменяется при преобразовании механической энергии в теплоту.', 'world:hydraulics/180'),
  ('obj:hydraulic_decompression', 3, 'fact', 'fact', '', 'Гидравлическая разгрузка переводит насос на режим с малым сопротивлением потоку.', 'world:hydraulics/180'),
  ('obj:hydraulic_energy_efficiency', 3, 'fact', 'fact', '', 'Гидравлическая энергетическая эффективность показывает долю энергии, дошедшую до полезной нагрузки.', 'world:hydraulics/180');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_breather', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_return_filter', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_reducer', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pilot_valve', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_controller', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_compensator', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_load_sensing', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:valve', 'world:hydraulics/180'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/180');
