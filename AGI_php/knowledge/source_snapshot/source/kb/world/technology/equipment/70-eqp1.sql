-- Линия из машин: потоки, порядок оборудования, буфер, интерфейсы,
-- синхронизация, аварийная зона и общий привод.
-- Метка строк — source = 'world:eqp1/70'. Источники: ГОСТ 12.2.003-91,
-- ГОСТ 12.3.002-75, ISO 12100; справочник по автоматическим линиям.

DELETE FROM rita_concept WHERE source = 'world:eqp1/70';
DELETE FROM rita_relation WHERE source = 'world:eqp1/70';
DELETE FROM rita_essence WHERE source = 'world:eqp1/70';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:production_line', 'object', 'линия', 'технологический', '', 'f', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:production_line_input', 'object', 'вход', 'технологический', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:production_line_output', 'object', 'выход', 'технологический', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:equipment_sequence', 'object', 'последовательность', '', 'оборудование:gen_sg', 'f', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:line_buffer', 'object', 'буфер', 'технологический', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:machine_interface', 'object', 'интерфейс', 'межмашинный', '', 'm', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:line_synchronization', 'object', 'синхронизация', 'технологический', 'линия:gen_sg', 'f', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:line_emergency_zone', 'object', 'зона', 'аварийный', 'линия:gen_sg', 'f', 'kb', 'world:eqp1/70', 'kb', NULL),
  ('obj:line_common_drive', 'object', 'привод', 'общий технологический', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:production_line', 'is_a', 'obj:system', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line_input', 'is_a', 'obj:technical_interface', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line_output', 'is_a', 'obj:technical_interface', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:equipment_sequence', 'is_a', 'obj:sequence', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_buffer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:machine_interface', 'is_a', 'obj:technical_interface', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_synchronization', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_emergency_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_common_drive', 'is_a', 'obj:equipment_drive', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:production_line_input', 1, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:equipment_sequence', 1, 2, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_buffer', NULL, 3, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:production_line_output', 1, 4, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:machine_interface', NULL, 5, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_synchronization', 1, 6, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_emergency_zone', NULL, 7, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_common_drive', NULL, 8, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:equipment_sequence', 'has_part', 'obj:machine', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line_input', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:production_line_output', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_buffer', 'used_for', 'act:store', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_synchronization', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_common_drive', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/70', 'kb'),
  ('obj:line_emergency_zone', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:production_line', 1, 'essential', 'is_a', 'obj:system', 'технологическая линия — система машин и устройств, которые последовательно выполняют операции над потоком материала или изделий', 'world:eqp1/70 — ГОСТ 12.3.002-75; справочник по автоматическим линиям'),
  ('obj:production_line_input', 1, 'essential', 'is_a', 'obj:technical_interface', 'технологический вход линии — интерфейс, через который материал или изделие поступает в технологическую линию', 'world:eqp1/70 — ГОСТ 12.3.002-75'),
  ('obj:production_line_output', 1, 'essential', 'is_a', 'obj:technical_interface', 'технологический выход линии — интерфейс, через который материал или изделие покидает технологическую линию', 'world:eqp1/70 — ГОСТ 12.3.002-75'),
  ('obj:equipment_sequence', 1, 'essential', 'is_a', 'obj:sequence', 'последовательность оборудования — порядок машин и аппаратов, в котором они выполняют операции технологического процесса', 'world:eqp1/70 — справочник по автоматическим линиям'),
  ('obj:line_buffer', 1, 'essential', 'is_a', 'obj:device', 'технологический буфер линии — устройство или ёмкость, временно накапливающие поток между машинами', 'world:eqp1/70 — ГОСТ 12.3.002-75'),
  ('obj:machine_interface', 1, 'essential', 'is_a', 'obj:technical_interface', 'межмашинный интерфейс — граница и набор правил передачи материала, энергии или сигналов между машинами', 'world:eqp1/70 — ISO 12100'),
  ('obj:line_synchronization', 1, 'essential', 'is_a', 'obj:process', 'технологическая синхронизация линии — согласование циклов и потоков машин для совместной работы линии', 'world:eqp1/70 — справочник по автоматическим линиям'),
  ('obj:line_emergency_zone', 1, 'essential', 'is_a', 'obj:place', 'аварийная зона линии — выделенная часть линии, в которой локализуют опасное состояние и выполняют аварийную остановку', 'world:eqp1/70 — ГОСТ 12.2.003-91; ISO 12100'),
  ('obj:line_common_drive', 1, 'essential', 'is_a', 'obj:equipment_drive', 'общий привод линии — технологический привод, который передаёт энергию нескольким машинам или рабочим органам линии', 'world:eqp1/70 — справочник по автоматическим линиям'),
  ('obj:production_line', 2, 'fact', 'fact', '', 'Технологическая линия связывает вход, последовательность оборудования, межмашинные интерфейсы, буфер и выход в одну систему.', 'world:eqp1/70'),
  ('obj:production_line', 3, 'fact', 'fact', '', 'Технологическая линия относится к области технологического оборудования и может включать машины, конвейеры, питатели и насосные установки.', 'world:eqp1/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:production_line', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:production_line_input', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:production_line_output', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:equipment_sequence', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:line_buffer', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:machine_interface', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:line_synchronization', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:line_emergency_zone', 'world:eqp1/70'),
  ('dom:technology.equipment', 'obj:line_common_drive', 'world:eqp1/70');
