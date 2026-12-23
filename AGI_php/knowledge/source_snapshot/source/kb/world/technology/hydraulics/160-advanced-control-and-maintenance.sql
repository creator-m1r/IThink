-- Гидравлика, задача 160: аппараты управления, силовой модуль и обслуживание.
-- Новые понятия дисциплины; источник строк — world:hydraulics/160.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/160';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/160';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/160';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_reservoir', 'object', 'резервуар', 'гидравлический', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_power_unit', 'object', 'станция', 'силовая гидравлическая', '', 'f', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_pressure_reducer', 'object', 'регулятор', 'понижающий гидравлический', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_sequence_valve', 'object', 'клапан', 'гидравлический последовательный', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_counterbalance_valve', 'object', 'клапан', 'гидравлический уравновешивающий', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_pilot_valve', 'object', 'клапан', 'гидравлический пилотный', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_proportional_valve', 'object', 'клапан', 'гидравлический пропорциональный', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_cylinder_cushion', 'object', 'устройство', 'амортизирующее гидроцилиндра', 'гидроцилиндр:gen_sg', 'n', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_pump_controller', 'object', 'регулятор', 'гидравлический насоса', 'гидронасос:gen_sg', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_pressure_compensator', 'object', 'компенсатор', 'гидравлический давления', '', 'm', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_load_sensing', 'object', 'управление', 'гидравлическое нагрузочнозависимое', '', 'n', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_contamination', 'object', 'загрязнение', 'рабочей жидкости гидравлическое', '', 'n', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_fluid_temperature', 'object', 'температура', 'рабочей жидкости гидравлическая', '', 'f', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_decompression', 'object', 'разгрузка', 'гидравлическая', '', 'f', 'kb', 'world:hydraulics/160', 'kb', NULL),
  ('obj:hydraulic_energy_efficiency', 'object', 'эффективность', 'гидравлическая энергетическая', '', 'f', 'kb', 'world:hydraulics/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_reservoir', 'is_a', 'obj:tank', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_power_unit', 'is_a', 'obj:hydraulic_station', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_pressure_reducer', 'is_a', 'obj:pressure_regulator', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_sequence_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_counterbalance_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_pilot_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_proportional_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_cylinder_cushion', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_pump_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_pressure_compensator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_load_sensing', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_contamination', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_decompression', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_energy_efficiency', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_pump', 1, 2, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_reservoir', 1, 3, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_sequence_valve', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_counterbalance_valve', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_proportional_valve', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/160', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'measured_in', 'obj:temperature', NULL, 1, 'kb', 'world:hydraulics/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_reservoir', 1, 'essential', 'is_a', 'obj:tank', 'гидравлический резервуар — бак, который хранит запас рабочей жидкости и отделяет её от внешней среды', 'world:hydraulics/160'),
  ('obj:hydraulic_reservoir', 2, 'fact', 'fact', '', 'Гидравлический резервуар помогает жидкости отстояться и охладиться.', 'world:hydraulics/160'),
  ('obj:hydraulic_power_unit', 1, 'essential', 'is_a', 'obj:hydraulic_station', 'силовая гидравлическая станция — станция, которая создаёт и подаёт поток рабочей жидкости для гидропривода', 'world:hydraulics/160'),
  ('obj:hydraulic_power_unit', 2, 'fact', 'fact', '', 'Гидравлическая силовая станция обычно включает насос, резервуар и аппараты управления.', 'world:hydraulics/160'),
  ('obj:hydraulic_pressure_reducer', 1, 'essential', 'is_a', 'obj:pressure_regulator', 'понижающий гидравлический регулятор — регулятор, который поддерживает давление на выходе ниже давления на входе', 'world:hydraulics/160'),
  ('obj:hydraulic_pressure_reducer', 2, 'fact', 'fact', '', 'Гидравлический понижающий регулятор уменьшает давление в отдельной ветви системы.', 'world:hydraulics/160'),
  ('obj:hydraulic_sequence_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический последовательный клапан — клапан, который открывает поток после достижения заданного давления', 'world:hydraulics/160'),
  ('obj:hydraulic_sequence_valve', 2, 'fact', 'fact', '', 'Гидравлический последовательный клапан запускает исполнительные устройства в заданном порядке.', 'world:hydraulics/160'),
  ('obj:hydraulic_counterbalance_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический уравновешивающий клапан — клапан, который удерживает нагрузку и ограничивает её самопроизвольное движение', 'world:hydraulics/160'),
  ('obj:hydraulic_counterbalance_valve', 2, 'fact', 'fact', '', 'Гидравлический уравновешивающий клапан применяют в приводах с подвешенной или опускаемой нагрузкой.', 'world:hydraulics/160'),
  ('obj:hydraulic_pilot_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический пилотный клапан — клапан, который управляет другим аппаратом небольшим управляющим потоком', 'world:hydraulics/160'),
  ('obj:hydraulic_pilot_valve', 2, 'fact', 'fact', '', 'Гидравлический пилотный клапан позволяет управлять аппаратом без непосредственного перемещения его основного затвора.', 'world:hydraulics/160'),
  ('obj:hydraulic_proportional_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический пропорциональный клапан — клапан, который изменяет проходное сечение пропорционально управляющему сигналу', 'world:hydraulics/160'),
  ('obj:hydraulic_proportional_valve', 2, 'fact', 'fact', '', 'Гидравлический пропорциональный клапан позволяет плавно изменять расход или давление.', 'world:hydraulics/160'),
  ('obj:hydraulic_cylinder_cushion', 1, 'essential', 'is_a', 'obj:part', 'амортизирующее гидроцилиндра устройство гидроцилиндра — деталь, которая снижает скорость поршня перед концом хода', 'world:hydraulics/160'),
  ('obj:hydraulic_cylinder_cushion', 2, 'fact', 'fact', '', 'Амортизирующее устройство гидроцилиндра уменьшает удар поршня о крышку.', 'world:hydraulics/160'),
  ('obj:hydraulic_pump_controller', 1, 'essential', 'is_a', 'obj:device', 'гидравлический насоса регулятор гидронасоса — устройство, которое изменяет подачу насоса по управляющему воздействию', 'world:hydraulics/160'),
  ('obj:hydraulic_pump_controller', 2, 'fact', 'fact', '', 'Регулятор гидронасоса может изменять рабочий объём насоса или его частоту вращения.', 'world:hydraulics/160'),
  ('obj:hydraulic_pressure_compensator', 1, 'essential', 'is_a', 'obj:device', 'гидравлический давления компенсатор — устройство, которое изменяет подачу насоса при изменении давления нагрузки', 'world:hydraulics/160'),
  ('obj:hydraulic_pressure_compensator', 2, 'fact', 'fact', '', 'Гидравлический компенсатор давления уменьшает лишнюю подачу насоса при малой нагрузке.', 'world:hydraulics/160'),
  ('obj:hydraulic_load_sensing', 1, 'essential', 'is_a', 'obj:notion', 'гидравлическое нагрузочнозависимое управление — управление, при котором подача насоса согласуется с давлением нагрузки', 'world:hydraulics/160'),
  ('obj:hydraulic_load_sensing', 2, 'fact', 'fact', '', 'Нагрузкозависимое гидравлическое управление снижает потери мощности при частичной нагрузке.', 'world:hydraulics/160'),
  ('obj:hydraulic_contamination', 1, 'essential', 'is_a', 'obj:notion', 'рабочей жидкости гидравлическое загрязнение — наличие в рабочей жидкости твёрдых частиц, воды или газа, ухудшающих работу системы', 'world:hydraulics/160'),
  ('obj:hydraulic_contamination', 2, 'fact', 'fact', '', 'Гидравлическое загрязнение ускоряет износ насосов, клапанов и уплотнений.', 'world:hydraulics/160'),
  ('obj:hydraulic_fluid_temperature', 1, 'essential', 'is_a', 'obj:physical_quantity', 'рабочей жидкости гидравлическая температура — температура, которая характеризует тепловое состояние жидкости в гидросистеме', 'world:hydraulics/160'),
  ('obj:hydraulic_fluid_temperature', 2, 'fact', 'fact', '', 'Гидравлическая температура рабочей жидкости влияет на её вязкость и утечки.', 'world:hydraulics/160'),
  ('obj:hydraulic_decompression', 1, 'essential', 'is_a', 'obj:activity', 'гидравлическая разгрузка — действие, которое уменьшает давление в напорной линии при нерабочем режиме', 'world:hydraulics/160'),
  ('obj:hydraulic_decompression', 2, 'fact', 'fact', '', 'Гидравлическая разгрузка уменьшает мощность, потребляемую насосом на холостом ходу.', 'world:hydraulics/160'),
  ('obj:hydraulic_energy_efficiency', 1, 'essential', 'is_a', 'obj:physical_quantity', 'гидравлическая энергетическая эффективность — величина, которая показывает долю подведённой энергии, переданную полезной нагрузке', 'world:hydraulics/160'),
  ('obj:hydraulic_energy_efficiency', 2, 'fact', 'fact', '', 'Гидравлическая энергетическая эффективность снижается из-за утечек и сопротивления потоку.', 'world:hydraulics/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_power_unit', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_reducer', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_sequence_valve', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_counterbalance_valve', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pilot_valve', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_proportional_valve', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_cushion', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_controller', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_compensator', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_load_sensing', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_temperature', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_decompression', 'world:hydraulics/160'),
  ('dom:technology.hydraulics', 'obj:hydraulic_energy_efficiency', 'world:hydraulics/160');
