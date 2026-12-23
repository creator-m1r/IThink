-- Питатель: поток материала, бункер, дозирование, привод, защита от зависания
-- и обслуживание; общий узел для области feeder и нормативных связей.
-- Метка строк — source = 'world:eqp1/100'. Источники: ГОСТ 12.2.003-91,
-- ГОСТ 12.2.022-80, Спиваковский, «Транспортирующие машины».

DELETE FROM rita_concept WHERE source = 'world:eqp1/100';
DELETE FROM rita_relation WHERE source = 'world:eqp1/100';
DELETE FROM rita_essence WHERE source = 'world:eqp1/100';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:feeder', 'object', 'питатель', '', '', 'm', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_material_flow', 'object', 'поток', '', 'материал:gen_sg', 'm', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_hopper', 'object', 'бункер', 'питательный', '', 'm', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_dosing', 'object', 'дозирование', 'питательный', '', 'n', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_drive', 'object', 'привод', 'питательный', '', 'm', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_anti_bridging', 'object', 'защита', '', 'от:prep зависание:gen_sg', 'f', 'kb', 'world:eqp1/100', 'kb', NULL),
  ('obj:feeder_maintenance', 'object', 'обслуживание', '', 'питатель:gen_sg', 'n', 'kb', 'world:eqp1/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:feeder', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_material_flow', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_hopper', 'is_a', 'obj:hopper', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_dosing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_drive', 'is_a', 'obj:equipment_drive', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_anti_bridging', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_maintenance', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_hopper', 1, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'has_part', 'obj:working_body', 1, 2, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_drive', 1, 3, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_anti_bridging', NULL, 4, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'used_for', 'act:process', NULL, 2, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_material_flow', 'part_of', 'obj:feeder', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_dosing', 'part_of', 'obj:feeder', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder_maintenance', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'needs', 'obj:equipment_safety_standard', NULL, 2, 'kb', 'world:eqp1/100', 'kb'),
  ('obj:feeder', 'needs', 'obj:equipment_conveyor_standard', NULL, 3, 'kb', 'world:eqp1/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:feeder', 1, 'essential', 'is_a', 'obj:process_equipment', 'питатель — технологическое оборудование для регулируемой подачи материала из накопительной ёмкости к следующей операции', 'world:eqp1/100 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_material_flow', 1, 'essential', 'is_a', 'obj:process', 'поток материала — направленное перемещение материала через питатель между загрузкой и выгрузкой', 'world:eqp1/100 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_hopper', 1, 'essential', 'is_a', 'obj:hopper', 'питательный бункер — бункер, который накапливает материал перед регулируемой подачей в рабочий орган питателя', 'world:eqp1/100 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_dosing', 1, 'essential', 'is_a', 'obj:process', 'питательное дозирование — отмеривание и подача заданного количества материала за установленное время или цикл', 'world:eqp1/100 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_drive', 1, 'essential', 'is_a', 'obj:equipment_drive', 'питательный привод — привод, который сообщает рабочему органу питателя движение с требуемой скоростью и моментом', 'world:eqp1/100 — ГОСТ 12.2.003-91'),
  ('obj:feeder_anti_bridging', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'защита от зависания — требование и средство, предотвращающие образование устойчивого свода материала и нарушение подачи из бункера', 'world:eqp1/100 — инженерная практика; специальную норму требуется подтвердить'),
  ('obj:feeder_maintenance', 1, 'essential', 'is_a', 'obj:process', 'обслуживание питателя — осмотр, очистка, регулирование и ремонт питателя при безопасно изолированной энергии', 'world:eqp1/100 — ГОСТ 12.2.003-91'),
  ('obj:feeder', 4, 'fact', 'fact', '', 'Питатель в области feeder объединяет бункер, рабочий орган, привод и регулирование потока материала; его конструкцию и безопасность проверяют по требованиям оборудования и применимым нормам конвейеров.', 'world:eqp1/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:feeder', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_material_flow', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_hopper', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_dosing', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_drive', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_anti_bridging', 'world:eqp1/100'),
  ('dom:technology.equipment', 'obj:feeder_maintenance', 'world:eqp1/100');
