-- Трубопроводная обвязка оборудования: коллектор, арматура, соединения,
-- компенсация, дренаж, вентиляция и точки измерения.
-- Метка строк — source = 'world:eqp1/80'. Источники: ГОСТ 32569-2013,
-- ГОСТ 34233.1-2017, ГОСТ 12.2.003-91, ГОСТ 12815-80, ISO 4126.

DELETE FROM rita_concept WHERE source = 'world:eqp1/80';
DELETE FROM rita_relation WHERE source = 'world:eqp1/80';
DELETE FROM rita_essence WHERE source = 'world:eqp1/80';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/80';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:piping_arrangement', 'object', 'обвязка', 'трубопроводный', 'оборудование:gen_sg', 'f', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_manifold', 'object', 'коллектор', 'трубопроводный', '', 'm', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_shutoff_valve', 'object', 'арматура', 'запорный трубопроводный', '', 'f', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_expansion_joint', 'object', 'компенсатор', 'трубопроводный', '', 'm', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_drain', 'object', 'дренаж', 'трубопроводный', '', 'm', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_vent', 'object', 'вентиляция', 'трубопроводный', '', 'f', 'kb', 'world:eqp1/80', 'kb', NULL),
  ('obj:piping_measurement_point', 'object', 'точка', 'трубопроводный измерительный', '', 'f', 'kb', 'world:eqp1/80', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:piping_arrangement', 'is_a', 'obj:system', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_manifold', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_shutoff_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_expansion_joint', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_drain', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_vent', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_measurement_point', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_manifold', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_shutoff_valve', NULL, 2, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:control_valve', NULL, 3, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:equipment_flange', NULL, 4, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_expansion_joint', NULL, 5, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_drain', NULL, 6, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_vent', NULL, 7, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'has_part', 'obj:piping_measurement_point', NULL, 8, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'part_of', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_manifold', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_shutoff_valve', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_drain', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_vent', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_measurement_point', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/80', 'kb'),
  ('obj:piping_arrangement', 'needs', 'obj:equipment_safety_standard', NULL, 2, 'kb', 'world:eqp1/80', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:piping_arrangement', 1, 'essential', 'is_a', 'obj:system', 'трубопроводная обвязка оборудования — система трубопроводов, арматуры и присоединительных устройств, которая соединяет оборудование и обеспечивает подвод, отвод и контроль рабочей среды', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_manifold', 1, 'essential', 'is_a', 'obj:device', 'трубопроводный коллектор — устройство с общим каналом и присоединёнными ответвлениями для распределения или сбора рабочей среды', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_shutoff_valve', 1, 'essential', 'is_a', 'obj:valve', 'запорная трубопроводная арматура — клапан или другое устройство для полного перекрытия потока рабочей среды на участке трубопровода', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_expansion_joint', 1, 'essential', 'is_a', 'obj:device', 'трубопроводный компенсатор — устройство, которое воспринимает температурные и другие перемещения трубопровода и снижает передаваемые нагрузки', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_drain', 1, 'essential', 'is_a', 'obj:device', 'трубопроводный дренаж — устройство и участок трубопровода для удаления рабочей среды или конденсата из низких точек системы', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_vent', 1, 'essential', 'is_a', 'obj:device', 'трубопроводная вентиляция — устройство и участок трубопровода для выпуска воздуха или газа из высоких точек системы', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_measurement_point', 1, 'essential', 'is_a', 'obj:device', 'трубопроводная измерительная точка — место присоединения прибора для измерения давления, температуры, расхода или другого параметра рабочей среды', 'world:eqp1/80 — ГОСТ 32569-2013'),
  ('obj:piping_arrangement', 2, 'fact', 'fact', '', 'Трубопроводная обвязка связывает оборудование с насосной установкой и сосудом под давлением, а также предусматривает запор, регулирование, дренаж, вентиляцию и измерение.', 'world:eqp1/80'),
  ('obj:piping_arrangement', 3, 'fact', 'fact', '', 'В расчётной модели САПР трубопроводная обвязка связана с правилами rita_draw_rule и дочерними элементами rita_design_child; для насосной установки используется идентификатор pump_unit, а для сосуда под давлением — pressure_vessel.', 'world:eqp1/80');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:piping_arrangement', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_manifold', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_shutoff_valve', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_expansion_joint', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_drain', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_vent', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:piping_measurement_point', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:control_valve', 'world:eqp1/80'),
  ('dom:technology.equipment', 'obj:equipment_flange', 'world:eqp1/80');
