-- Гидравлика, задача 660: значения и связи для существующих компонентов.
-- Метка строк — source = 'world:hydraulics/660'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/660';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/660';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_return_line', 'used_for', 'act:flow', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_pressure_line', 'used_for', 'act:flow', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_filler_breather', 'used_for', 'act:control', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_reservoir_sight_glass', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_particle_counter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_filter_indicator', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_fluid_sampling', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_cylinder_rod', 'used_for', 'act:move', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_valve_spool_position_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_pump_suction_port', 'used_for', 'act:flow', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_motor_drain_line', 'used_for', 'act:flow', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_fluid_air_release', 'used_for', 'act:process', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_pump_port_plate', 'part_of', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_pump_swash_plate', 'part_of', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_filter', 'disjoint', 'obj:hydraulic_pump', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_return_line', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_pressure_line', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_hose_burst_guard', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_cylinder_rod', 'has_quality', 'obj:force', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_reservoir', 'has_part', 'obj:hydraulic_reservoir_baffle', 1, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_cylinder_rod', 'part_of', 'obj:hydraulic_cylinder', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_particle_counter', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/660', 'kb'),
  ('obj:hydraulic_filter_indicator', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:hydraulics/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_return_line', 4, 'fact', 'fact', '', 'Возвратная гидролиния отводит рабочую жидкость от аппарата к резервуару.', 'world:hydraulics/660'),
  ('obj:hydraulic_pressure_line', 4, 'fact', 'fact', '', 'Напорная гидролиния передаёт рабочую жидкость от насоса к потребителю.', 'world:hydraulics/660'),
  ('obj:hydraulic_filler_breather', 4, 'fact', 'fact', '', 'Заливной сапун пропускает воздух при изменении уровня жидкости в резервуаре.', 'world:hydraulics/660'),
  ('obj:hydraulic_reservoir_sight_glass', 4, 'fact', 'fact', '', 'Смотровое стекло резервуара позволяет наблюдать уровень рабочей жидкости.', 'world:hydraulics/660'),
  ('obj:hydraulic_particle_counter', 4, 'fact', 'fact', '', 'Счётчик частиц определяет количество загрязняющих частиц в пробе жидкости.', 'world:hydraulics/660'),
  ('obj:hydraulic_filter_indicator', 4, 'fact', 'fact', '', 'Индикатор фильтра показывает необходимость замены или очистки фильтрующего элемента.', 'world:hydraulics/660'),
  ('obj:hydraulic_fluid_sampling', 4, 'fact', 'fact', '', 'Отбор пробы рабочей жидкости нужен для проверки её состояния.', 'world:hydraulics/660'),
  ('obj:hydraulic_cylinder_rod', 4, 'fact', 'fact', '', 'Шток гидроцилиндра передаёт усилие от поршня к внешнему механизму.', 'world:hydraulics/660'),
  ('obj:hydraulic_valve_spool_position_sensor', 4, 'fact', 'fact', '', 'Датчик положения золотника определяет положение золотника в корпусе клапана.', 'world:hydraulics/660'),
  ('obj:hydraulic_pump_suction_port', 4, 'fact', 'fact', '', 'Всасывающий порт насоса соединяет насос с линией подачи рабочей жидкости.', 'world:hydraulics/660'),
  ('obj:hydraulic_motor_drain_line', 4, 'fact', 'fact', '', 'Дренажная линия гидромотора отводит утечки рабочей жидкости в резервуар.', 'world:hydraulics/660'),
  ('obj:hydraulic_fluid_air_release', 4, 'fact', 'fact', '', 'Удаление воздуха из рабочей жидкости уменьшает риск неустойчивой работы привода.', 'world:hydraulics/660'),
  ('obj:hydraulic_pump_port_plate', 4, 'fact', 'fact', '', 'Распределительная плита насоса направляет рабочую жидкость между каналами насоса.', 'world:hydraulics/660'),
  ('obj:hydraulic_pump_swash_plate', 4, 'fact', 'fact', '', 'Наклонная шайба регулируемого насоса изменяет рабочий объём за один оборот.', 'world:hydraulics/660'),
  ('obj:hydraulic_filter', 4, 'fact', 'fact', '', 'Гидравлический фильтр задерживает загрязняющие частицы в рабочей жидкости.', 'world:hydraulics/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_return_line', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_line', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filler_breather', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir_sight_glass', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_particle_counter', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_indicator', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_sampling', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_rod', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_spool_position_sensor', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_suction_port', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_drain_line', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_air_release', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_port_plate', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_swash_plate', 'world:hydraulics/660'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/660');
