-- Узлы обслуживания оборудования: доступ, ревизия, подъём, слив и изоляция энергии.
-- Метка строк — source = 'world:eqp1/90'. Источники: ГОСТ 12.2.003-91,
-- ISO 12100:2010, ISO 14120:2015, ГОСТ 23120-2016.

DELETE FROM rita_concept WHERE source = 'world:eqp1/90';
DELETE FROM rita_relation WHERE source = 'world:eqp1/90';
DELETE FROM rita_essence WHERE source = 'world:eqp1/90';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/90';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:equipment_service_platform', 'object', 'площадка', '', 'обслуживание:gen_sg оборудование:gen_sg', 'f', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_service_ladder', 'object', 'лестница', '', 'обслуживание:gen_sg оборудование:gen_sg', 'f', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_guardrail', 'object', 'ограждение', '', 'оборудование:gen_sg', 'n', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_inspection_hatch', 'object', 'люк', 'ревизионный', 'оборудование:gen_sg', 'm', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_lifting_point', 'object', 'точка', 'строповочный', 'оборудование:gen_sg', 'f', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_drain', 'object', 'слив', '', 'оборудование:gen_sg', 'm', 'kb', 'world:eqp1/90', 'kb', NULL),
  ('obj:equipment_energy_lockout', 'object', 'блокировка', '', 'энергия:gen_sg оборудование:gen_sg', 'f', 'kb', 'world:eqp1/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:equipment_service_platform', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_ladder', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_guardrail', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_inspection_hatch', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_lifting_point', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_drain', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_energy_lockout', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_platform', 'part_of', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_ladder', 'part_of', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_guardrail', 'part_of', 'obj:equipment_service_platform', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_inspection_hatch', 'part_of', 'obj:process_housing', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_lifting_point', 'part_of', 'obj:equipment_frame', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_drain', 'part_of', 'obj:process_housing', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_energy_lockout', 'part_of', 'obj:equipment_drive', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_platform', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_platform', 'used_for', 'act:clean', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_ladder', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_inspection_hatch', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_drain', 'used_for', 'act:clean', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_energy_lockout', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_platform', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_ladder', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_guardrail', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_inspection_hatch', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_lifting_point', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_drain', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_energy_lockout', 'needs', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_platform', 'used_for', 'act:design', NULL, 3, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_service_ladder', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_guardrail', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_inspection_hatch', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_lifting_point', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_drain', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb'),
  ('obj:equipment_energy_lockout', 'used_for', 'act:design', NULL, 2, 'kb', 'world:eqp1/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:equipment_service_platform', 1, 'essential', 'is_a', 'obj:part', 'площадка обслуживания оборудования — несущая площадка, с которой выполняют осмотр, очистку и ремонт доступных узлов оборудования', 'world:eqp1/90 — ГОСТ 12.2.003-91; ГОСТ 23120-2016'),
  ('obj:equipment_service_ladder', 1, 'essential', 'is_a', 'obj:part', 'лестница обслуживания оборудования — конструкция со ступенями для безопасного подъёма и спуска к узлам оборудования', 'world:eqp1/90 — ГОСТ 23120-2016'),
  ('obj:equipment_guardrail', 1, 'essential', 'is_a', 'obj:part', 'ограждение оборудования — конструкция по краю площадки, прохода или проёма, защищающая человека от падения', 'world:eqp1/90 — ГОСТ 23120-2016; ISO 14120:2015'),
  ('obj:equipment_inspection_hatch', 1, 'essential', 'is_a', 'obj:part', 'ревизионный люк оборудования — закрываемое отверстие для осмотра, очистки или ремонта внутреннего узла', 'world:eqp1/90 — ГОСТ 34347-2017'),
  ('obj:equipment_lifting_point', 1, 'essential', 'is_a', 'obj:part', 'строповочная точка оборудования — предусмотренное место для присоединения грузозахватного устройства при подъёме оборудования или его части', 'world:eqp1/90 — ГОСТ 12.2.003-91'),
  ('obj:equipment_drain', 1, 'essential', 'is_a', 'obj:device', 'слив оборудования — устройство для безопасного удаления рабочей среды, промывочной жидкости или конденсата перед обслуживанием', 'world:eqp1/90 — ГОСТ 32569-2013'),
  ('obj:equipment_energy_lockout', 1, 'essential', 'is_a', 'obj:device', 'блокировка энергии оборудования — устройство, удерживающее изолированное состояние источника энергии и предотвращающее самопроизвольное включение при обслуживании', 'world:eqp1/90 — ISO 12100:2010');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:equipment_service_platform', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_service_ladder', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_guardrail', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_inspection_hatch', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_lifting_point', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_drain', 'world:eqp1/90'),
  ('dom:technology.equipment', 'obj:equipment_energy_lockout', 'world:eqp1/90');
