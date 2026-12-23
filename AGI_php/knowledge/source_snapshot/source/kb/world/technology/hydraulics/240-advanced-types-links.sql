-- Гидравлика, задача 240: части, свойства и назначения дополнительных типов.
-- Метка строк — source = 'world:hydraulics/240'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/240';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_priority_valve', 'has_part', 'obj:spool', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_priority_valve', 'has_part', 'obj:spring', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_priority_valve', 'has_quality', 'obj:pressure', NULL, 5, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_shuttle_valve', 'has_part', 'obj:ball', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_shuttle_valve', 'has_part', 'obj:spring', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_pilot_check_valve', 'has_part', 'obj:check_valve', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_pilot_check_valve', 'has_part', 'obj:hydraulic_line', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_cartridge_valve', 'has_part', 'obj:part', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_cartridge_valve', 'part_of', 'obj:hydraulic_manifold', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_telescopic_cylinder', 'has_part', 'obj:piston', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_telescopic_cylinder', 'has_part', 'obj:seal', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_telescopic_cylinder', 'has_quality', 'obj:force', NULL, 5, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_rodless_cylinder', 'has_part', 'obj:piston', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_rodless_cylinder', 'has_part', 'obj:carriage', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_radial_piston_motor', 'has_part', 'obj:piston', 3, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_radial_piston_motor', 'has_quality', 'obj:torque', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_bent_axis_motor', 'has_part', 'obj:piston', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_bent_axis_pump', 'has_part', 'obj:piston', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_bent_axis_pump', 'has_quality', 'obj:liquid_flow', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_air_cooler', 'has_part', 'obj:fan', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_air_cooler', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_water_cooler', 'has_part', 'obj:heat_exchanger', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_water_cooler', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_air_cooler', 'disjoint', 'obj:hydraulic_water_cooler', NULL, 5, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_accumulator_safety_block', 'has_part', 'obj:valve', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_accumulator_safety_block', 'has_part', 'obj:relief_valve', 1, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_vacuum_gauge', 'has_part', 'obj:part', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_vacuum_gauge', 'has_quality', 'obj:pressure', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_level_switch', 'has_part', 'obj:part', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_level_switch', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_oil_deaerator', 'has_part', 'obj:filter', 1, 3, 'kb', 'world:hydraulics/240', 'kb'),
  ('obj:hydraulic_oil_deaerator', 'has_quality', 'obj:liquid_flow', NULL, 4, 'kb', 'world:hydraulics/240', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_priority_valve', 3, 'fact', 'fact', '', 'Гидравлический приоритетный клапан поддерживает подачу в приоритетной линии при ограниченном расходе.', 'world:hydraulics/240'),
  ('obj:hydraulic_shuttle_valve', 3, 'fact', 'fact', '', 'Гидравлический челночный клапан выбирает управляющий сигнал с большим давлением.', 'world:hydraulics/240'),
  ('obj:hydraulic_pilot_check_valve', 3, 'fact', 'fact', '', 'Гидравлический пилотный обратный клапан открывается под действием управляющего давления.', 'world:hydraulics/240'),
  ('obj:hydraulic_cartridge_valve', 3, 'fact', 'fact', '', 'Гидравлический картриджный клапан устанавливают в расточку гидравлического блока.', 'world:hydraulics/240'),
  ('obj:hydraulic_telescopic_cylinder', 3, 'fact', 'fact', '', 'Гидравлический телескопический цилиндр складывает секции одна в другую.', 'world:hydraulics/240'),
  ('obj:hydraulic_rodless_cylinder', 3, 'fact', 'fact', '', 'Гидравлический бесштоковый цилиндр перемещает каретку вдоль гильзы.', 'world:hydraulics/240'),
  ('obj:hydraulic_radial_piston_motor', 3, 'fact', 'fact', '', 'Радиально-поршневой гидромотор создаёт вращающий момент давлением рабочей жидкости.', 'world:hydraulics/240'),
  ('obj:hydraulic_bent_axis_motor', 3, 'fact', 'fact', '', 'Косоосный гидромотор преобразует энергию рабочей жидкости во вращение вала.', 'world:hydraulics/240'),
  ('obj:hydraulic_bent_axis_pump', 3, 'fact', 'fact', '', 'Косоосный гидронасос создаёт поток рабочей жидкости вращением вала.', 'world:hydraulics/240'),
  ('obj:hydraulic_air_cooler', 3, 'fact', 'fact', '', 'Гидравлический воздушный охладитель отводит тепло от масла к воздуху.', 'world:hydraulics/240'),
  ('obj:hydraulic_water_cooler', 3, 'fact', 'fact', '', 'Гидравлический водяной охладитель отводит тепло от масла к воде.', 'world:hydraulics/240'),
  ('obj:hydraulic_accumulator_safety_block', 3, 'fact', 'fact', '', 'Гидравлический предохранительный блок аккумулятора позволяет изолировать аккумулятор от системы.', 'world:hydraulics/240'),
  ('obj:hydraulic_vacuum_gauge', 3, 'fact', 'fact', '', 'Гидравлический вакуумметр показывает давление ниже атмосферного.', 'world:hydraulics/240'),
  ('obj:hydraulic_level_switch', 3, 'fact', 'fact', '', 'Гидравлический переключатель уровня меняет состояние при достижении заданного уровня жидкости.', 'world:hydraulics/240'),
  ('obj:hydraulic_oil_deaerator', 3, 'fact', 'fact', '', 'Гидравлический деаэратор масла отделяет воздух от рабочей жидкости.', 'world:hydraulics/240');
