-- Насосная установка: состав, потоки, арматура, безопасность и связи с моделями САПР.
-- Метка строк — source = 'world:eqp1/60'. Источники: ГОСТ 6134-2007,
-- ГОСТ 32569-2013, ГОСТ 12.2.003-91, ISO 5199; Анурьев, «Справочник
-- конструктора-машиностроителя».

DELETE FROM rita_concept WHERE source = 'world:eqp1/60';
DELETE FROM rita_relation WHERE source = 'world:eqp1/60';
DELETE FROM rita_essence WHERE source = 'world:eqp1/60';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pump_unit', 'object', 'установка', 'насосный', '', 'f', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_motor', 'object', 'двигатель', 'насосный', '', 'm', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_coupling', 'object', 'муфта', 'насосный', '', 'f', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_base', 'object', 'основание', 'насосный', '', 'n', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_pipeline', 'object', 'трубопровод', 'насосный', '', 'm', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_fitting', 'object', 'арматура', 'насосный', '', 'f', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_suction_line', 'object', 'трубопровод', 'всасывающий насосный', '', 'm', 'kb', 'world:eqp1/60', 'kb', NULL),
  ('obj:pump_discharge_line', 'object', 'трубопровод', 'нагнетательный насосный', '', 'm', 'kb', 'world:eqp1/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pump_unit', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_motor', 'is_a', 'obj:engine', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_coupling', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_base', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_pipeline', 'is_a', 'obj:pipeline', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_fitting', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_suction_line', 'is_a', 'obj:pump_pipeline', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_discharge_line', 'is_a', 'obj:pump_pipeline', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump', 1, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_motor', 1, 2, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_coupling', 1, 3, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_base', 1, 4, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_suction_line', 1, 5, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_discharge_line', 1, 6, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_fitting', NULL, 7, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:seal_device', NULL, 8, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_suction_line', 'has_part', 'obj:pump_fitting', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_discharge_line', 'has_part', 'obj:pump_fitting', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:equipment_safety_standard', NULL, 2, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:equipment_entanglement_hazard', NULL, 3, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:equipment_overpressure_hazard', NULL, 4, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_unit', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_suction_line', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/60', 'kb'),
  ('obj:pump_discharge_line', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pump_unit', 1, 'essential', 'is_a', 'obj:machine', 'насосная установка — машина, объединяющая насос, двигатель, муфту, основание и трубопровод для перемещения рабочей среды', 'world:eqp1/60 — ГОСТ 6134-2007; ISO 5199'),
  ('obj:pump_motor', 1, 'essential', 'is_a', 'obj:engine', 'насосный двигатель — двигатель, который приводит насос во вращение через соединительный узел', 'world:eqp1/60 — ISO 5199'),
  ('obj:pump_coupling', 1, 'essential', 'is_a', 'obj:part', 'насосная муфта — деталь, которая соединяет валы двигателя и насоса и передаёт крутящий момент', 'world:eqp1/60 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:pump_base', 1, 'essential', 'is_a', 'obj:part', 'насосное основание — несущая часть установки, на которой закрепляют насос и двигатель и которая передаёт нагрузку на опору', 'world:eqp1/60 — ISO 5199'),
  ('obj:pump_pipeline', 1, 'essential', 'is_a', 'obj:pipeline', 'насосный трубопровод — система труб, соединяющая насос с источником и приёмником рабочей среды', 'world:eqp1/60 — ГОСТ 32569-2013'),
  ('obj:pump_fitting', 1, 'essential', 'is_a', 'obj:device', 'насосная арматура — устройства трубопровода для перекрытия, регулирования и защиты потока рабочей среды', 'world:eqp1/60 — ГОСТ 32569-2013'),
  ('obj:pump_suction_line', 1, 'essential', 'is_a', 'obj:pump_pipeline', 'всасывающий насосный трубопровод — участок трубопровода, по которому рабочая среда поступает к входу насоса', 'world:eqp1/60 — ГОСТ 32569-2013'),
  ('obj:pump_discharge_line', 1, 'essential', 'is_a', 'obj:pump_pipeline', 'нагнетательный насосный трубопровод — участок трубопровода, по которому рабочая среда отводится от выхода насоса', 'world:eqp1/60 — ГОСТ 32569-2013'),
  ('obj:pump_unit', 2, 'fact', 'fact', '', 'Насосная установка связана в расчётной модели САПР с pump_unit, а её приводной узел учитывает motor_reducer.', 'world:eqp1/60'),
  ('obj:pump_unit', 3, 'fact', 'fact', '', 'Насосная установка требует защиты от захватывания и избыточного давления, а её обслуживание выполняют по требованиям безопасности оборудования.', 'world:eqp1/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:pump_unit', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_motor', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_coupling', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_base', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_pipeline', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_fitting', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_suction_line', 'world:eqp1/60'),
  ('dom:technology.equipment', 'obj:pump_discharge_line', 'world:eqp1/60');
